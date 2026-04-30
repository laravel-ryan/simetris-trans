<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Base URL of Keycloak server (no trailing slash)
$config['keycloak_base_url'] = 'http://172.16.7.120:8080';

// Keycloak realm name
$config['keycloak_realm'] = 'rscm-internal-app-realm';

// Client credentials (from Keycloak admin > Clients > Credentials tab)
$config['keycloak_client_id'] = 'app-simuptd';
$config['keycloak_client_secret'] = 'hXjQnGsM8QUnDrdNYTjfcVPR0NYuDLUI';

// OIDC scopes
$config['keycloak_scopes'] = 'openid email profile';

// Feature toggle
$config['keycloak_enabled'] = FALSE;

// HTTP timeout for Keycloak requests (seconds)
$config['keycloak_http_timeout'] = 10;

// --- Keycloak Admin API ----------------------------------------------------
// Service-account client yang punya role realm-management ? manage-users
// Buat di Keycloak Admin: Clients ? admin-cli (atau client baru) ? Service Accounts Enabled
$config['keycloak_admin_client_id']     = 'app-simuptd';
$config['keycloak_admin_client_secret'] = 'hXjQnGsM8QUnDrdNYTjfcVPR0NYuDLUI';

// --- External API (direktori pegawai / HRIS) ------------------------------
// Dipanggil saat user tidak ditemukan di DB lokal.
// Endpoint: POST {url}  body: {"userName": "...", "password": "..."}
// Response: {"status":"OK","data":{"user":{...}},"errors":null}
$config['keycloak_ext_api_url']      = 'http://172.16.5.22:3005/signin-sso'; // full URL endpoint
$config['keycloak_ext_api_password'] = '';   // service password untuk autentikasi ke external API
$config['keycloak_ext_api_timeout']  = 10;

// --- Default group untuk user SSO yang baru di-provisioning --------------
// mg_id dari tabel mst_group yang akan dipakai saat insert mst_user baru
$config['keycloak_default_group_id'] = 1;
