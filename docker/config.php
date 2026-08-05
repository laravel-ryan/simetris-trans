<?php
defined('BASEPATH') or exit('No direct script access allowed');

// APP_URL menjadi sumber URL utama saat aplikasi berada di balik reverse
// proxy. Jika tidak diisi, config utama tetap mendeteksi URL dari request.
$appUrl = trim((string) getenv('APP_URL'));
if ($appUrl !== '') {
    $config['base_url'] = rtrim($appUrl, '/') . '/';
}

// Gunakan segment URI agar site_url() menghasilkan /controller/method.
$config['enable_query_strings'] = FALSE;

// Cookie session harus berlaku untuk seluruh route aplikasi. Tanpa Path=/,
// browser hanya mengirim cookie login ke /main dan protected route akan
// berulang kali diarahkan kembali ke halaman login.
$config['sess_cookie_name'] = 'uptd_kemenkes_session';
$config['cookie_path'] = '/';
$config['cookie_domain'] = '';
$config['cookie_secure'] = FALSE;
