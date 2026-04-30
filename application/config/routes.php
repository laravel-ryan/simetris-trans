<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'main/login';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// APM Informasi Status Resep
$route['apm_status_resep'] = "anjungan/anjungan_status_resep";
// APM Registrasi Umum
$route['apm_registrasi_umum'] = "registrasi/reg_rawat_jalan_onsite_umum";
// APM Registrasi BPJS
$route['apm_registrasi_bpjs'] = "registrasi/registrasi_onsite";
$route['apm_registrasi_bpjs_langsung'] = "registrasi/registrasi_onsite_jkn_tanpa_reservasi";
$route['apm_bpjs_finger'] = "registrasi/registrasi_onsite/index/finger";
//landing apm registrasi rawat jalan
$route['apm'] = "registrasi/reg_rawat_jalan/landing";
$route['apm_umum'] = "registrasi/reg_rawat_jalan_onsite_umum/index/v2";
$route['apm_bpjs'] = "registrasi/registrasi_onsite/index/v2";
$route['apm_bpjs_langsung'] = "registrasi/registrasi_onsite_jkn_tanpa_reservasi/index/v2";

$route['antrian_dokter_divisi'] = "main/dashboard/antrian_dokter_divisi";
$route['antrian_dokter_divisi/(.+)'] = "main/dashboard/antrian_dokter_divisi/$1";
$route['antrian_dokter_divisi_recap'] = "main/dashboard/antrian_dokter_divisi_recap";
$route['antrian_dokter_divisi_recap/(.+)'] = "main/dashboard/antrian_dokter_divisi_recap/$1";
$route['antrian_dokter_divisi_flat'] = "main/dashboard/antrian_dokter_divisi_flat";
$route['antrian_dokter_divisi_flat/(.+)'] = "main/dashboard/antrian_dokter_divisi_flat/$1";
$route['antrean_bpjs_admisi'] = "administrasi/antrian/v3/035801";
$route['antrean_bpjs_center'] = "administrasi/antrian/antrean_bpjs_center";
$route['antrean_herbal_tawangmangu'] = "administrasi/antrian/herbal_tawangmangu";
$route['antrean_kiat'] = "administrasi/antrian/kiat";
$route['antrean_resep_kiat'] = "administrasi/antrian/resep_kiat";
$route['jadwal_beririsan/(.+)'] = "registrasi/jadwal_praktek_dokter/cek_jadwal_irisan/$1";
$route['jadwal_dokter/(.+)/(.+)'] = "registrasi/jadwal_praktek_dokter/cek_jadwal_dokter_total/$1/$2";
$route['batch_antrol/(.+)'] = "main/bridging_open/kodebooking_antrol/$1";
$route['batch_antrol'] = "main/bridging_open/kodebooking_antrol";

$route['jamserver'] = "main/dashboard/jam_server";
$route['serverstats'] = "main/dashboard/status_server";
$route['userdb'] = "main/dashboard/user_db";

