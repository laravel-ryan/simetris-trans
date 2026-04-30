<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';

class Auth extends BD_Controller {

    public function __construct() {
        parent::__construct();
        // No auth guard here – this endpoint issues tokens
    }

    // Issue JWT token
    public function token_post() {
        $username = $this->post('username');
        $password = $this->post('password');
        $ttl      = (int) $this->post('ttl'); // seconds, optional

        if (empty($username) || empty($password)) {
            return $this->response(['message' => 'username and password required'], 400);
        }

        // Validate against BD_Controller defaults
        if ($username !== $this->username_RestApi || $password !== $this->password_RestApi) {
            return $this->response(['message' => 'Invalid credentials'], 401);
        }

        // Defaults to 30 minutes; cap max to 24 hours
        $now = time();
        if ($ttl <= 0) { $ttl = 1800; }
        if ($ttl > 86400) { $ttl = 86400; }
        $exp = $now + $ttl;

        $issuer   = config_item('jwt_issuer') ?: base_url();
        $audience = config_item('jwt_audience') ?: base_url();
        $jti      = bin2hex(function_exists('openssl_random_pseudo_bytes') ? openssl_random_pseudo_bytes(16) : random_bytes(16));

        // Secure payload: no password in token
        $payload = [
            'iss' => $issuer,
            'aud' => $audience,
            'iat' => $now,
            'nbf' => $now - 5,
            'exp' => $exp,
            'sub' => $username,
            'jti' => $jti,
        ];

        // Use Firebase\JWT to encode via BD_Controller imports
        $token = \Firebase\JWT\JWT::encode($payload, $this->jwt_key, 'HS256');

        return $this->response([
            'status' => 'success',
            'data' => [
                'token' => $token,
                'expires_in' => $exp - $now
            ]
        ], 200);
    }
}
