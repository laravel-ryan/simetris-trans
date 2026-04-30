<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once FCPATH . '/application/libraries/Rest.php';

class Keycloak_oidc {

	private $base_url;
	private $realm;
	private $client_id;
	private $client_secret;
	private $scopes;
	private $enabled;
	private $timeout;

	// OIDC endpoints
	private $auth_endpoint;
	private $token_endpoint;
	private $userinfo_endpoint;
	private $logout_endpoint;

	// Admin API
	private $admin_client_id;
	private $admin_client_secret;
	private $admin_token_endpoint;
	private $admin_users_endpoint;

	// External employee API
	private $ext_api_url;
	private $ext_api_password;
	private $ext_api_timeout;

	// Default group for auto-provisioned users
	private $default_group_id;

	private $CI;

	function __construct() {
		Requests::register_autoloader();

		$this->CI =& get_instance();
		$this->CI->config->load('keycloak', TRUE);

		$this->base_url      = $this->CI->config->item('keycloak_base_url', 'keycloak');
		$this->realm          = $this->CI->config->item('keycloak_realm', 'keycloak');
		$this->client_id      = $this->CI->config->item('keycloak_client_id', 'keycloak');
		$this->client_secret  = $this->CI->config->item('keycloak_client_secret', 'keycloak');
		$this->scopes         = $this->CI->config->item('keycloak_scopes', 'keycloak');
		$this->enabled        = $this->CI->config->item('keycloak_enabled', 'keycloak');
		$this->timeout        = $this->CI->config->item('keycloak_http_timeout', 'keycloak');

		$realm_url = $this->base_url . '/realms/' . $this->realm;
		$this->auth_endpoint     = $realm_url . '/protocol/openid-connect/auth';
		$this->token_endpoint    = $realm_url . '/protocol/openid-connect/token';
		$this->userinfo_endpoint = $realm_url . '/protocol/openid-connect/userinfo';
		$this->logout_endpoint   = $realm_url . '/protocol/openid-connect/logout';

		// Admin API endpoints
		$this->admin_client_id     = $this->CI->config->item('keycloak_admin_client_id', 'keycloak');
		$this->admin_client_secret = $this->CI->config->item('keycloak_admin_client_secret', 'keycloak');
		$this->admin_token_endpoint = $this->base_url . '/realms/' . $this->realm . '/protocol/openid-connect/token';
		$this->admin_users_endpoint = $this->base_url . '/admin/realms/' . $this->realm . '/users';

		// External employee API
		$this->ext_api_url      = $this->CI->config->item('keycloak_ext_api_url', 'keycloak');
		$this->ext_api_password = $this->CI->config->item('keycloak_ext_api_password', 'keycloak');
		$this->ext_api_timeout  = $this->CI->config->item('keycloak_ext_api_timeout', 'keycloak');

		// Default group
		$this->default_group_id = $this->CI->config->item('keycloak_default_group_id', 'keycloak');
	}

	/**
	 * Check if Keycloak SSO is enabled
	 */
	public function is_enabled() {
		return $this->enabled === TRUE;
	}

	/**
	 * Generate Keycloak authorization URL and store state in session
	 */
	public function get_auth_url($redirect_uri) {
		$state = bin2hex(random_bytes(16));
		$nonce = bin2hex(random_bytes(16));

		$this->CI->session->set_userdata('keycloak_state', $state);
		$this->CI->session->set_userdata('keycloak_nonce', $nonce);

		$params = array(
			'response_type' => 'code',
			'client_id'     => $this->client_id,
			'redirect_uri'  => $redirect_uri,
			'scope'         => $this->scopes,
			'state'         => $state,
			'nonce'         => $nonce
		);

		return $this->auth_endpoint . '?' . http_build_query($params);
	}

	/**
	 * Validate state parameter from callback (CSRF protection)
	 */
	public function validate_state($state) {
		$stored_state = $this->CI->session->userdata('keycloak_state');
		$this->CI->session->unset_userdata('keycloak_state');
		$this->CI->session->unset_userdata('keycloak_nonce');

		if (empty($stored_state) || empty($state)) {
			return FALSE;
		}

		return hash_equals($stored_state, $state);
	}

	/**
	 * Exchange authorization code for tokens
	 * Returns associative array with access_token, id_token, refresh_token, etc.
	 */
	public function exchange_code($code, $redirect_uri) {
		$data = array(
			'grant_type'    => 'authorization_code',
			'code'          => $code,
			'redirect_uri'  => $redirect_uri,
			'client_id'     => $this->client_id,
			'client_secret' => $this->client_secret
		);

		$headers = array(
			'Content-Type' => 'application/x-www-form-urlencoded'
		);

		$options = array('timeout' => $this->timeout);

		$response = Requests::post($this->token_endpoint, $headers, $data, $options);

		if ($response->status_code !== 200) {
			log_message('error', 'Keycloak token exchange failed: HTTP ' . $response->status_code . ' - ' . $response->body);
			return FALSE;
		}

		$result = json_decode($response->body, TRUE);
		if (empty($result) || !isset($result['access_token'])) {
			log_message('error', 'Keycloak token exchange: invalid response body');
			return FALSE;
		}

		return $result;
	}

	/**
	 * Get user info from Keycloak userinfo endpoint
	 * Returns associative array with email, sub, name, etc.
	 */
	public function get_userinfo($access_token) {
		$headers = array(
			'Authorization' => 'Bearer ' . $access_token
		);

		$options = array('timeout' => $this->timeout);

		$response = Requests::get($this->userinfo_endpoint, $headers, $options);

		if ($response->status_code !== 200) {
			log_message('error', 'Keycloak userinfo failed: HTTP ' . $response->status_code . ' - ' . $response->body);
			return FALSE;
		}

		$result = json_decode($response->body, TRUE);
		if (empty($result)) {
			log_message('error', 'Keycloak userinfo: invalid response body');
			return FALSE;
		}

		return $result;
	}

	/**
	 * Decode ID token JWT payload (base64 decode, no signature verification)
	 * Used as fallback when userinfo endpoint fails
	 */
	public function decode_id_token($id_token) {
		$parts = explode('.', $id_token);
		if (count($parts) !== 3) {
			return FALSE;
		}

		$payload = base64_decode(strtr($parts[1], '-_', '+/'));
		if ($payload === FALSE) {
			return FALSE;
		}

		$claims = json_decode($payload, TRUE);
		return $claims;
	}

	/**
	 * Build Keycloak end-session (logout) URL
	 */
	public function get_logout_url($post_logout_redirect_uri) {
		$params = array(
			'client_id'                => $this->client_id,
			'post_logout_redirect_uri' => $post_logout_redirect_uri
		);

		return $this->logout_endpoint . '?' . http_build_query($params);
	}

	// -------------------------------------------------------------------------
	// Admin API helpers
	// -------------------------------------------------------------------------

	/**
	 * Dapatkan access token untuk Keycloak Admin API via client_credentials grant.
	 * Membutuhkan service-account client dengan role manage-users di realm.
	 * Return string token atau FALSE jika gagal.
	 */
	public function admin_get_access_token() {
		if (empty($this->admin_client_id) || empty($this->admin_client_secret)) {
			log_message('error', 'Keycloak Admin API: admin_client_id / admin_client_secret belum dikonfigurasi.');
			return FALSE;
		}

		$data = array(
			'grant_type'    => 'client_credentials',
			'client_id'     => $this->admin_client_id,
			'client_secret' => $this->admin_client_secret,
		);

		$headers = array('Content-Type' => 'application/x-www-form-urlencoded');
		$options = array('timeout' => $this->timeout);

		try {
			$response = Requests::post($this->admin_token_endpoint, $headers, $data, $options);
		} catch (Exception $e) {
			log_message('error', 'Keycloak admin token exception: ' . $e->getMessage());
			return FALSE;
		}

		if ($response->status_code !== 200) {
			log_message('error', 'Keycloak admin token failed: HTTP ' . $response->status_code . ' - ' . $response->body);
			return FALSE;
		}

		$result = json_decode($response->body, TRUE);
		if (empty($result['access_token'])) {
			log_message('error', 'Keycloak admin token: access_token tidak ada di response.');
			return FALSE;
		}

		return $result['access_token'];
	}

	/**
	 * Update atribut user di Keycloak via Admin API (PATCH representation).
	 * Dipakai setelah provisioning akun lokal untuk menyimpan app_local_user_id
	 * sebagai atribut user di Keycloak agar lookup selanjutnya lebih cepat.
	 *
	 * @param string $keycloak_sub  sub/UUID user di Keycloak (dari userinfo)
	 * @param array  $attributes    key ? array of string values, mis. ['app_local_user_id' => ['42']]
	 * @return bool
	 */
	public function admin_update_user_attributes($keycloak_sub, array $attributes) {
		$admin_token = $this->admin_get_access_token();
		if ($admin_token === FALSE) {
			return FALSE;
		}

		$url = $this->admin_users_endpoint . '/' . urlencode($keycloak_sub);

		$body = json_encode(array('attributes' => $attributes));

		$headers = array(
			'Authorization' => 'Bearer ' . $admin_token,
			'Content-Type'  => 'application/json',
		);

		$options = array('timeout' => $this->timeout);

		try {
			$response = Requests::put($url, $headers, $body, $options);
		} catch (Exception $e) {
			log_message('error', 'Keycloak admin update user exception: ' . $e->getMessage());
			return FALSE;
		}

		if ($response->status_code === 204 || $response->status_code === 200) {
			return TRUE;
		}

		log_message('error', 'Keycloak admin update user failed: HTTP ' . $response->status_code . ' - ' . $response->body);
		return FALSE;
	}

	/**
	 * Return default group id untuk auto-provisioning
	 */
	public function get_default_group_id() {
		return $this->default_group_id;
	}

	/**
	 * Buat user baru di Keycloak via Admin API.
	 * Dipanggil saat user belum ada di Keycloak (pertama kali aktivasi SSO).
	 *
	 * @param  array  $ext_user  Data dari get_user_from_external_api()
	 *   username, email, nama_lengkap, employee_ext_id, ...
	 * @param  string $password  Password user (plain text) untuk di-set di Keycloak
	 * @return string|false      Keycloak user UUID (sub) atau FALSE jika gagal
	 */
	public function admin_create_user(array $ext_user, $password) {
		$admin_token = $this->admin_get_access_token();
		if ($admin_token === FALSE) {
			return FALSE;
		}

		// Split nama jadi firstName + lastName (pisah di spasi pertama)
		$full_name  = trim($ext_user['nama_lengkap'] ?? $ext_user['username']);
		$name_parts = explode(' ', $full_name, 2);
		$first_name = $name_parts[0];
		$last_name  = $name_parts[1] ?? '';

		$body = json_encode(array(
			'username'      => $ext_user['username'],
			'email'         => $ext_user['email'],
			'firstName'     => $first_name,
			'lastName'      => $last_name,
			'enabled'       => TRUE,
			'emailVerified' => TRUE,
			'credentials'   => array(
				array(
					'type'      => 'password',
					'value'     => $password,
					'temporary' => FALSE,
				),
			),
			'attributes'    => array(
				'employee_ext_id' => array($ext_user['employee_ext_id'] ?? ''),
			),
		));

		$headers = array(
			'Authorization' => 'Bearer ' . $admin_token,
			'Content-Type'  => 'application/json',
		);

		$options = array('timeout' => $this->timeout);

		try {
			$response = Requests::post($this->admin_users_endpoint, $headers, $body, $options);
		} catch (Exception $e) {
			log_message('error', 'Keycloak admin_create_user exception: ' . $e->getMessage());
			return FALSE;
		}

		// 201 Created = berhasil; Location header berisi URL user baru
		if ($response->status_code === 201) {
			$location = $response->headers['location'] ?? '';
			if (!empty($location)) {
				// Ambil UUID dari akhir URL: .../users/{uuid}
				$uuid = basename(parse_url($location, PHP_URL_PATH));
				log_message('info', 'Keycloak admin_create_user: user ' . $ext_user['username'] . ' dibuat, UUID=' . $uuid);
				return $uuid;
			}
			// Jika Location tidak ada, query user by username untuk dapat UUID
			return $this->admin_get_user_id_by_username($ext_user['username'], $admin_token);
		}

		// 409 Conflict = user sudah ada di Keycloak
		if ($response->status_code === 409) {
			log_message('info', 'Keycloak admin_create_user: user ' . $ext_user['username'] . ' sudah ada di Keycloak (409).');
			return $this->admin_get_user_id_by_username($ext_user['username'], $admin_token);
		}

		log_message('error', 'Keycloak admin_create_user gagal: HTTP ' . $response->status_code . ' - ' . $response->body);
		return FALSE;
	}

	/**
	 * Cari Keycloak user UUID berdasarkan username (helper untuk admin_create_user).
	 *
	 * @param  string $username
	 * @param  string $admin_token  Token yang sudah ada (agar tidak double request)
	 * @return string|false
	 */
	private function admin_get_user_id_by_username($username, $admin_token) {
		$url     = $this->admin_users_endpoint . '?' . http_build_query(array('username' => $username, 'exact' => 'true'));
		$headers = array('Authorization' => 'Bearer ' . $admin_token);
		$options = array('timeout' => $this->timeout);

		try {
			$response = Requests::get($url, $headers, $options);
		} catch (Exception $e) {
			log_message('error', 'admin_get_user_id_by_username exception: ' . $e->getMessage());
			return FALSE;
		}

		if ($response->status_code !== 200) {
			return FALSE;
		}

		$users = json_decode($response->body, TRUE);
		if (!empty($users[0]['id'])) {
			return $users[0]['id'];
		}

		return FALSE;
	}

	// -------------------------------------------------------------------------
	// External Employee API
	// -------------------------------------------------------------------------

	/**
	 * Cari user di External API (POST /signin-sso).
	 *
	 * Request:
	 *   POST {ext_api_url}
	 *   Content-Type: application/json
	 *   Body: {"userName": "{preferred_username}", "password": "{keycloak_ext_api_password}"}
	 *
	 * Response 200 (ditemukan):
	 * {
	 *   "status": "OK",
	 *   "info": "Login Success",
	 *   "data": {
	 *     "user": {
	 *       "user_id":         15948,
	 *       "pwd0":            "246932b5...",
	 *       "status_cd":       "active",
	 *       "telecom":         "||081321003603|rizky@gmail.com",
	 *       "email":           "rizky@gmail.com",
	 *       "employee_id":     14698,
	 *       "employee_ext_id": "NPS146602",
	 *       "person_nm":       "Rizky Radityo Putra, ST"
	 *     }
	 *   },
	 *   "errors": null
	 * }
	 *
	 * @param  string $username  preferred_username dari Keycloak userinfo
	 * @param  string $email     email dari Keycloak userinfo (untuk cross-check)
	 * @return array|false       array user data (field dari response.data.user) atau FALSE
	 */
	/**
	 * @param string      $username  preferred_username / input dari user
	 * @param string      $email     email fallback
	 * @param string|null $password  Jika NULL pakai keycloak_ext_api_password (service call).
	 *                               Isi dengan password user untuk activation flow.
	 */
	public function get_user_from_external_api($username, $email, $password = NULL) {
		if (empty($this->ext_api_url)) {
			log_message('error', 'Keycloak ext API: keycloak_ext_api_url belum dikonfigurasi.');
			return FALSE;
		}

		$pwd  = ($password !== NULL) ? $password : $this->ext_api_password;

		$body = json_encode(array(
			'userName' => $username,
			'password' => $pwd,
		));

		$headers = array('Content-Type' => 'application/json');
		$options  = array('timeout' => $this->ext_api_timeout ?: 10);

		try {
			$response = Requests::post($this->ext_api_url, $headers, $body, $options);
		} catch (Exception $e) {
			log_message('error', 'Keycloak ext API exception: ' . $e->getMessage());
			return FALSE;
		}

		if ($response->status_code !== 200) {
			log_message('info', 'Keycloak ext API: user ' . $username . ' tidak ditemukan atau gagal (HTTP ' . $response->status_code . ').');
			return FALSE;
		}

		$result = json_decode($response->body, TRUE);

		if (empty($result) || ($result['status'] ?? '') !== 'OK' || empty($result['data']['user'])) {
			log_message('info', 'Keycloak ext API: response tidak valid untuk user ' . $username . '. Body: ' . $response->body);
			return FALSE;
		}

		$user = $result['data']['user'];

		// Normalisasi ke format yang dipakai insert_sso_user()
		return array(
			'username'        => $username,
			'email'           => !empty($user['email']) ? $user['email'] : $email,
			'nama_lengkap'    => $user['person_nm'] ?? '',
			'pwd0'            => $user['pwd0'] ?? '',
			'status_cd'       => $user['status_cd'] ?? 'active',
			'employee_id'     => $user['employee_id'] ?? '',
			'employee_ext_id' => $user['employee_ext_id'] ?? '',
			'is_aktif'        => (($user['status_cd'] ?? '') === 'active') ? '1' : '0',
		);
	}

	/**
	 * Logout dari Keycloak via server-side API (tanpa redirect ke Keycloak)
	 */
	public function server_logout($refresh_token) {
		if (empty($refresh_token)) {
			return FALSE;
		}

		$data = array(
			'client_id'     => $this->client_id,
			'client_secret' => $this->client_secret,
			'refresh_token' => $refresh_token
		);

		$headers = array(
			'Content-Type' => 'application/x-www-form-urlencoded'
		);

		$options = array('timeout' => $this->timeout);

		try {
			$response = Requests::post($this->logout_endpoint, $headers, $data, $options);
			if ($response->status_code === 204 || $response->status_code === 200) {
				return TRUE;
			}
			log_message('error', 'Keycloak server logout failed: HTTP ' . $response->status_code . ' - ' . $response->body);
			return FALSE;
		} catch (Exception $e) {
			log_message('error', 'Keycloak server logout exception: ' . $e->getMessage());
			return FALSE;
		}
	}
}
