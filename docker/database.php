<?php
defined('BASEPATH') or exit('No direct script access allowed');

$active_group = 'postgre';
$active_record = TRUE;
$query_builder = TRUE;

$db['postgre'] = array(
    'dsn'          => '',
    'hostname'     => getenv('DB_HOST') ?: 'db',
    'username'     => getenv('DB_USERNAME') ?: 'postgres',
    'password'     => getenv('DB_PASSWORD') ?: 'postgres',
    'database'     => getenv('DB_DATABASE') ?: 'uptd_kemenkes',
    'dbdriver'     => 'postgre',
    'port'         => getenv('DB_PORT') ?: 5432,
    'dbprefix'     => '',
    'pconnect'     => FALSE,
    'db_debug'     => (ENVIRONMENT !== 'production'),
    'cache_on'     => FALSE,
    'cachedir'     => '',
    'char_set'     => 'utf8',
    'dbcollat'     => 'utf8_general_ci',
    'swap_pre'     => '',
    'encrypt'      => FALSE,
    'compress'     => FALSE,
    'stricton'     => FALSE,
    'failover'     => array(),
    'save_queries' => TRUE,
);

// Project memakai beberapa connection group untuk memisahkan modul secara
// logis. Pada instalasi UPTD Docker seluruh group tersebut menggunakan satu
// database PostgreSQL yang sama, mengikuti database.example.php.
$sharedDatabaseGroups = array(
    'default',
    'uptd',
    'rekam_medik',
    'farmasi',
    'penunjang',
    'homecare',
    'gizi',
    'sdm',
    'pelayanan',
    'pembayaran',
    'keuangan',
    'akuntansi',
    'emr',
    'monitoring',
    'db_laporan',
    'maintenance',
    'registrasi',
);

foreach ($sharedDatabaseGroups as $group) {
    $db[$group] = $db['postgre'];
}
