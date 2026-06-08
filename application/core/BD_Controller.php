<?php defined('BASEPATH') OR exit('No direct script access allowed');

// This can be removed if you use __autoload() in config.php OR use Modular Extensions
/** @noinspection PhpIncludeInspection */
require_once APPPATH . '/libraries/REST_Controller.php';
require_once APPPATH . '/libraries/php-jwt/JWT.php';
require_once APPPATH . '/libraries/php-jwt/BeforeValidException.php';
require_once APPPATH . '/libraries/php-jwt/ExpiredException.php';
require_once APPPATH . '/libraries/php-jwt/SignatureInvalidException.php';
use \Firebase\JWT\JWT;

class BD_Controller extends REST_Controller
{

    public function __construct() {
        parent::__construct();
        // Load sensitive values from config
        $this->jwt_key = config_item('jwt_key') ?: 'JORksTpZVUJxCzs7dw4Zk1vhK6P1aqSSkYIXekmW7ma80eK6GwJlL';
        $this->username_RestApi = config_item('api_username') ?: 'userapi';
        $this->password_RestApi = config_item('api_password') ?: 's1metr1str4nsap1';
    }

	private $user_credential;
    function getRequestHeaders() {
        $headers = array();
        foreach($_SERVER as $key => $value) {
            if (substr($key, 0, 5) <> 'HTTP_') {
                continue;
            }
            $header = str_replace(' ', '-', str_replace('_', ' ', strtolower(substr($key, 5))));
            $headers[$header] = $value;
        }
        return $headers;
    }
    public function auth(){
        $headers = $this->getRequestHeaders();

        // Prefer Authorization: Bearer <token>
        $authHeader = !empty($headers['authorization']) ? $headers['authorization'] : '';
        $token = '';
        if ($authHeader && stripos($authHeader, 'bearer ') === 0) {
            $token = trim(substr($authHeader, 7));
        }

        // Fallback to legacy x-token header
        if (!$token && !empty($headers['x-token'])) {
            $token = $headers['x-token'];
        }

        if (!empty($token)) {
            try {
                $decoded = JWT::decode($token, $this->jwt_key, array('HS256'));
                $now = time();

                // New-style token: exp/sub with optional iss/aud
                if (isset($decoded->exp) || isset($decoded->sub)) {
                    $exp = isset($decoded->exp) ? (int)$decoded->exp : 0;
                    if ($exp > 0 && $now >= $exp) {
                        return $this->response(['message' => 'Token expired', 'code' => 401], 401);
                    }

                    // Validate issuer/audience if present
                    $expectedIss = config_item('jwt_issuer') ?: base_url();
                    $expectedAud = config_item('jwt_audience') ?: base_url();
                    if (isset($decoded->iss) && $decoded->iss !== $expectedIss) {
                        return $this->response(['message' => 'Invalid token issuer', 'code' => 401], 401);
                    }
                    if (isset($decoded->aud) && $decoded->aud !== $expectedAud) {
                        return $this->response(['message' => 'Invalid token audience', 'code' => 401], 401);
                    }

                    $sub = isset($decoded->sub) ? $decoded->sub : '';
                    if ($sub === $this->username_RestApi) {
                        return true;
                    }
                    return $this->response(['message' => 'Invalid token subject', 'code' => 401], 401);
                }

                // Legacy token: username/password/lastrequest within 180s
                $username = !empty($decoded->username) ? $decoded->username : '';
                $password = !empty($decoded->password) ? $decoded->password : '';
                $lastrequest = !empty($decoded->lastrequest) ? (int)$decoded->lastrequest : 0;
                $fresh = ($now - $lastrequest) < 180; // 3 minutes
                if ($username === $this->username_RestApi && $password === $this->password_RestApi && $fresh) {
                    return true;
                }
                return $this->response(['message' => 'Invalid credentials or token expired', 'code' => 401], 401);
            } catch (Exception $err) {
                $invalid = ['message' => 'Invalid Token Access', 'code' => 401]; 
                $this->response($invalid, 401);
            }
        } else {
            $invalid = ['message' => 'Access Denied', 'code' => 403]; 
            $this->response($invalid, 403);
        }
    }

    protected function generateToken() {
        $key = $this->jwt_key;
        $payload = [
            "sub" => "userapi",
            "exp" => 1790332800,
            "iss" => site_url(),
            "aud" => site_url()
        ];
        $jwt = JWT::encode($payload, $key);
        echo $jwt;
    }
 
}
