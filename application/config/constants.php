<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Display Debug backtrace
|--------------------------------------------------------------------------
|
| If set to TRUE, a backtrace will be displayed along with php errors. If
| error_reporting is disabled, the backtrace will not display, regardless
| of this setting
|
*/
defined('SHOW_DEBUG_BACKTRACE') OR define('SHOW_DEBUG_BACKTRACE', TRUE);

/*
|--------------------------------------------------------------------------
| File and Directory Modes
|--------------------------------------------------------------------------
|
| These prefs are used when checking and setting modes when working
| with the file system.  The defaults are fine on servers with proper
| security, but you may wish (or even need) to change the values in
| certain environments (Apache running a separate process for each
| user, PHP under CGI with Apache suEXEC, etc.).  Octal values should
| always be used to set the mode correctly.
|
*/
defined('FILE_READ_MODE')  OR define('FILE_READ_MODE', 0644);
defined('FILE_WRITE_MODE') OR define('FILE_WRITE_MODE', 0666);
defined('DIR_READ_MODE')   OR define('DIR_READ_MODE', 0755);
defined('DIR_WRITE_MODE')  OR define('DIR_WRITE_MODE', 0755);
/*
|--------------------------------------------------------------------------
| File Stream Modes
|--------------------------------------------------------------------------
|
| These modes are used when working with fopen()/popen()
|
*/
defined('FOPEN_READ')                           OR define('FOPEN_READ', 'rb');
defined('FOPEN_READ_WRITE')                     OR define('FOPEN_READ_WRITE', 'r+b');
defined('FOPEN_WRITE_CREATE_DESTRUCTIVE')       OR define('FOPEN_WRITE_CREATE_DESTRUCTIVE', 'wb'); // truncates existing file data, use with care
defined('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE')  OR define('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE', 'w+b'); // truncates existing file data, use with care
defined('FOPEN_WRITE_CREATE')                   OR define('FOPEN_WRITE_CREATE', 'ab');
defined('FOPEN_READ_WRITE_CREATE')              OR define('FOPEN_READ_WRITE_CREATE', 'a+b');
defined('FOPEN_WRITE_CREATE_STRICT')            OR define('FOPEN_WRITE_CREATE_STRICT', 'xb');
defined('FOPEN_READ_WRITE_CREATE_STRICT')       OR define('FOPEN_READ_WRITE_CREATE_STRICT', 'x+b');

/*
|--------------------------------------------------------------------------
| Exit Status Codes
|--------------------------------------------------------------------------
|
| Used to indicate the conditions under which the script is exit()ing.
| While there is no universal standard for error codes, there are some
| broad conventions.  Three such conventions are mentioned below, for
| those who wish to make use of them.  The CodeIgniter defaults were
| chosen for the least overlap with these conventions, while still
| leaving room for others to be defined in future versions and user
| applications.
|
*/

// define('NAVBAR_DEFAULT_COLOR', 'ffffff|0089D6|9BF7FF'); // 2014 black
// define('NAVBAR_DEFAULT_COLOR', 'ffffff|9D0808|5A0D0D'); // 2015 red
// define('NAVBAR_DEFAULT_COLOR', '372C12|A08E43|E6C554|987C33'); // 2016 gold
define('NAVBAR_DEFAULT_COLOR', '372C12|c2ce23'); // 2017 greenery

define('MA_ID_EWATCH', '23'); // tergantung database

// Keterangan Aplikasi SIMRS
define('START_YEAR', '2014');
define('APP_HEADER', 'SIMETRISS TRANS');
define('APP_HEADER_ACCENT', '');
define('APP_HEADER_SUB', 'Kementerian Kesehatan RI');
define('APP_HEADER_LOGO', 'RIGHT'); // LEFT|RIGHT|BOTH
define('APP_NAME', 'SIMETRISS');
define('APP_NAME_LONG', 'Sistem Informasi Pelayanan Labu Darah');
define('APP_AUTHOR', 'ISIMRS');
define('APP_HOMEPAGE', '');
define('APP_SERVER_OS', 'WINDOWS'); // WINDOW|LINUX
define('APP_THEME', '2024'); // css/global/theme_<value>.css
define('APP_FAVICON', 'favicon.ico'); // inside img folder
define('APP_LOGO', 'logo_rs.png'); // inside img folder | logo utama
define('APP_LOGO2', 'themes/2024/logo-main.png'); // inside img folder | logo sekunder
define('APP_LOGO_QRCODE', 'qrcode-logo.png'); // inside img folder | logo sekunder
define('APP_LOGO_HEADER_ALT', 'logo-kemenkes-small.png'); // inside img folder | logo sekunder
define('APP_LOGO_BSRE', true); 
define('APP_LOGO_KARS', true); 
define('WALLPAPER_IMG', 'themes/2024/wallpaper.jpg');
define('TOP_BANNER', '');

define('MRS_ID', '1'); // default: 1, untuk mengambil data di MST_RS
define('NAMA_RS', '');
define('RS_SINGKATAN', 'RSS');
define('RS_INSTITUSI', 'Kementerian Kesehatan');
define('RS_UNIT_ORG', 'Direktorat Jenderal Kesehatan Lanjutan');
define('RS_NAMA', 'RSUP Dr. Sardjito');
define('RS_NAMA_UPF', 'Hortus Medicus');
define('RS_NAMA_EN', 'Dr. Sardjito General Hospital');
define('RS_NAMA_CAPS', '');
define('RS_NAMA_CAPS_UPF', 'HORTUS MEDICUS');
define('RS_NAMA_LONG', 'Rumah Sakit Umum Pusat Dr Sardjito');
define('RS_KOTA', 'Yogyakarta');
define('RS_ALAMAT', 'Jl. Kesehatan No. 1 Sekip Yogyakarta');
define('RS_ALAMAT_UPF', 'Jl. Raya Lawu No. 11, Tawangmangu, Kalisoro, Karanganyar, Kab. Karanganyar, Jawa Tengah 57792');
define('RS_TELP', '0274 - 587333');
define('RS_TELP_UPF', '(0271) 697010');
define('RS_TELP_INTERNASIONAL', '+62 1500 705');
define('RS_FAX', '0274 - 565369');
define('RS_TELP_EXT_FARMASI', '519/444');
define('RS_WEBSITE', '');
define('RS_EMAIL', 'humas@sardjitohospital.co.id');
define('RS_TEXT_ADMISI', 'Unit Admisi (0274) 549517');
define('RS_KODE_PROPINSI','34');
define('RS_KODE_KABUPATEN','3404');
define('RS_KODE_KECAMATAN','3404060');
define('RS_KODE_KELURAHAN','3404060005');
define('URL_CEKRESEP', '');
define('URL_CEKRESERVASI', '');
define('URL_JADWAL_DOKTER', '');
define('NAMA_APLIKASI_MOBILE', 'Klik Sardjito Aja');
define('LINK_APLIKASI_MOBILE', '');

define('RS_VISI','Rumah sakit bertaraf level Asia yang memiliki pelayanan unggulan dengan pertumbuhan berkelanjutan');
define('RS_MISI',array(
	'Memperbaiki pengalaman pasien melalui perbaikan kualitas pelayanan dan fasilitas pendukung',
	'Meningkatkan kualitas pemberi layanan melalui peningkatan produktivitas kerja',
	'Meningkatkan mutu layanan klinis melalui standarisasi pelayanan',
	'Meningkatkan tata kelola rumah sakit melalui digitalisasi layanan',
	'Memberikan pengampuan untuk meningkatkan kapabilitas jaringan rumah sakit di regional pengampuan',
	'Menyelenggarakan pendidikan, pelatihan, dan penelitian yang berkualitas, inovatif, dan implikatif',
));

/*SETTING DIGITAL SIGN*/
define('URL_DIGITAL_SIGN', '');
define('ESIGN_UNSIGNED_PATH', FCPATH . '/tmp_mount/unsigned');
define('ESIGN_URL_DOC_PUBLIC', URL_DIGITAL_SIGN . '/download/');
define('ESIGN_URL_DOC_PRIVATE', URL_DIGITAL_SIGN . '/verif/');
define('RKDD_KODE_RESUME_MEDIS', '102'); //RINGKASAN PASIEN KELUAR DARI RUMAH SAKIT
define('RKDD_KODE_BLANGKO_RAJAL', '103'); //BLANGKO MONITORING KEGIATAN RAWAT JALAN
define('RKDD_KODE_SKDP', '104'); //SURAT KETERANGAN DALAM PERAWATAN
define('RKDD_KODE_SURAT_KONSULTASI', '105'); //SURAT KONSULTASI
define('RKDD_KODE_SPPR', '106'); //SURAT SURAT PENGANTAR PERMINTAAN RAWAT(SPPR)
define('RKDD_KODE_PRI', '107'); //PENGANTAR RAWAT INAP
define('RKDD_KODE_SPPJRI', '108'); //SURAT PENGANTAR PEMBUAT JAMINAN RAWAT INAP
define('RKDD_KODE_LAPORAN_OPERASI', '109'); //LAPORAN OPERASI/TINDAKAN
define('RKDD_KODE_LAPORAN_TINDAKAN', '126'); //LAPORAN TINDAKAN
define('RKDD_KODE_ASS_AWAL', '110'); //ASSESMENT AWAL
define('RKDD_KODE_SURAT_KEMATIAN', '111'); //SURAT KEMATIAN
define('RKDD_KODE_RIWAYAT_MASUK_KELUAR', '114'); //SURAT RIWAYAT MASUK KELUAR
define('RKDD_KODE_SURAT_KET_SEHAT', '115'); //SURAT KETERANGAN KESEHATAN
define('RKDD_KODE_SURAT_KET_SAKIT', '116'); //SURAT KETERANGAN SAKIT
define('RKDD_KODE_CUTI', '120'); // SURAT PENGAJUAN CUTI
define('RKDD_KODE_LAPORAN_KEMATIAN', '121'); //SURAT LAPORAN KEMATIAN
define('RKDD_KODE_KET_SEBAB_KEMATIAN', '122'); //SURAT KET SEBAB KEMATIAN
define('RKDD_KODE_RESUME_TRIASE', '125'); //SURAT KET TRIASE
define('RKDD_KODE_SURAT_RUJUKAN', '127'); //SURAT RUJUKAN
define('RKDD_KODE_JAWABAN_KONSULTASI', '128'); //JAWABAN KONSULTASI
define('RKDD_KODE_KWITANSI_BANGKOM', '132'); //KWITANSI BANGKOM
define('RKDD_KODE_SURAT_KELAHIRAN', '136'); //KWITANSI BANGKOM
define('RKDD_KODE_USULAN_KEBUTUHAN', '137'); //USULAN KEBUTUHAN
define('RKDD_KODE_USULAN_KEBUTUHAN_DIR_TEKNIS', '138'); //USULAN KEBUTUHAN DIR TEKNIS
define('RKDD_KODE_PPK_HPS', '139'); //PPK HPS
define('RKDD_KODE_TELAAH_DIR_TEKNIS', '140'); //TELAAH DIR TEKNIS
define('RKDD_KODE_TELAAH_DIR_UTAMA', '141'); //TELAAH DIR UTAMA
define('RKDD_KODE_TELAAH_DIR_PSL', '142'); //TELAAH DIR UTAMA
define('RKDD_KODE_REKAP_SPA', '143'); //REKAP SPA
define('RKDD_KODE_SURAT_PENGAWETAN_JENAZAH', '144'); //REKAP SPA

if ($_SERVER['HTTP_HOST'] == 'simetris.my.id') {
	define('PRIMARY_SITE_URL', '');
} else {
	define('PRIMARY_SITE_URL', '');
}


define('FTP_IP', '');
define('FTP_USERNAME', '');
define('FTP_PASSWORD', '');

define('WS_LOGBOOK', '');

define('KODE_PROP', '34'); // digunakan untuk menampilkan dashboard demografi di propinsi tertentu (RS terletak)
define('KODE_AREA_TLP', '0274');
define('KODE_POS', '55284');

define('LABEL_NIP', 'NIP');

define('JNS_PLY_JALAN', '01');
define('JNS_PLY_INAP', '02');
define('JNS_PLY_DARURAT', '03');
define('JNS_PLY_PENUNJANG', '04');
define('JNS_PLY_HOMECARE', '05');
define('JNS_PLY_KONSUL_ONLINE', '06');
define('JNS_TINDAKAN_ELEKTIF_KODE', '2'); //'"1"= Emergency, "2"= Elektif, "3"= Poliklinik, "4"=ODC';
define('JNS_TINDAKAN_ELEKTIF_NAME', 'Elektif'); //'"1"= Emergency, "2"= Elektif, "3"= Poliklinik, "4"=ODC';
define('JNS_OPERASI_BERSIH_KODE', '2'); //'"1"= Emergency, "2"= Elektif, "3"= Poliklinik, "4"=ODC';
define('JNS_OPERASI_BERSIH_NAME', 'Bersih terkontaminasi'); //'"1"= Emergency, "2"= Elektif, "3"= Poliklinik, "4"=ODC';

// FEATURES
define('FITUR_SEARCH_APP', 'ADMIN_ONLY'); // ALL|ADMIN_ONLY|DISABLED
define('FITUR_NOTIF_ON_HEADER', TRUE);

// ukuran foto pegawai rasio 3:4
define('FOTO_WIDTH', 1200);
define('FOTO_HEIGHT', 1600);

// Pembayaran & Keuangan
define('STATUS_PASIEN_BLM_BAYAR', '08');
define('STATUS_PASIEN_UANG_MUKA', '09');
define('STATUS_PASIEN_LUNAS', '10');
define('STATUS_PASIEN_TRANSFER', '18');
define('STATUS_PASIEN_TIDAK_KERINGANAN', '11');
define('STATUS_PASIEN_KERINGANAN', '12');
define('STATUS_PASIEN_TIDAK_PIUTANG', '13');
define('STATUS_PASIEN_PIUTANG', '14');
define('STATUS_PASIEN_CICILAN_PIUTANG', '15');
define('STATUS_PASIEN_PELUNASAN_PIUTANG', '16');

define('OBAT_PENJ_LANGSUNG', '01');
define('OBAT_PLY_PASIEN', '02');
define('OBAT_RESEP', '03');
define('OBAT_RETUR', '07');
define('STAT_EPRES_RESEP', '1');
define('STAT_EPRES_ASKEP', '2');

define('JENIS_BAYAR_UANG_MUKA', '1');
define('JENIS_BAYAR_LUNAS', '2');
define('JENIS_BAYAR_RETUR', '3');
define('JENIS_BAYAR_ALL', '4');

define('TIPE_BAYAR_TUNAI', '1');
define('TIPE_BAYAR_NONTUNAI', '2');
define('TIPE_BAYAR_DEPOSIT', '3');
define('TIPE_BAYAR_ALL', '4');
define('TIPE_BAYAR_TRANSFER', '5');

define('STATUS_REK_PENAMPUNGAN', '1');
define('STATUS_REK_UANGMUKA', '2');
define('STATUS_REK_PENERIMAAN', '3');
define('STATUS_REK_ALL', '4');
define('STATUS_REK_PENGELUARAN', '5');

define('JENIS_REK_TUNAI', '1');
define('JENIS_REK_NONTUNAI', '2');
define('JENIS_REK_ALL', '3');

define('JENIS_RETUR_LANGSUNG', '1');
define('JENIS_RETUR_MD', '2');
define('JENIS_RETUR_TRANSFER', '3');
define('JENIS_RETUR_PEND_LAIN', '4');
define('CARA_BAYAR_KLB', '06.22.01');

define('CARA_BAYAR_PIUT_CICILAN', '1');
define('CARA_BAYAR_PIUT_LUNAS', '2');
define('CARA_BAYAR_PIUT_BEBAS', '3');
define('CARA_BAYAR_PIUT_HAPUS', '4');
define('CARA_BAYAR_PIUT_CRASH', '5');
define('JENIS_BAYAR_PIUT_PASIEN', '1');
define('JENIS_BAYAR_PIUT_KPKNL', '2');
define('JENIS_BAYAR_PIUT_KOREKSI', '3');
define('JENIS_BAYAR_PIUT_RETUR', '4');
define('TIPE_BAYAR_PIUT_TUNAI', '1');
define('TIPE_BAYAR_PIUT_NONTUNAI', '2');
define('TIPE_BAYAR_PIUT_TRANSFER', '3');
define('TIPE_BAYAR_PIUT_KOR_TAMBAH', '4');
define('TIPE_BAYAR_PIUT_KOR_KURANG', '5');
define('TIPE_BAYAR_PIUT_KERINGANAN', '6');
define('JENIS_CICILAN_PIUT_LUNAS', '1');
define('JENIS_CICILAN_PIUT_ANGSUR', '2');
define('STAT_PIUT_BLM_LUNAS', '1');
define('STAT_PIUT_LUNAS', '2');
define('STAT_PIUT_LUNAS_KPKNL', '3');
define('STAT_PIUT_BEBAS', '4');
define('STAT_PIUT_HAPUS', '5');
define('JAM_PLY_RS', '07.30 s/d 14.00 WIB');
define('DOK_PIUT_TTD', '1');
define('DOK_PIUT_KONFIRMASI', '2');
define('BUKTI_TRANSFER_PIUT_FAX', '1');
define('BUKTI_TRANSFER_PIUT_WA', '2');
define('KODE_REKENING_PENERIMAAN', '0115');
define('CETAK_KEU_FONT_FAM', 'arialce');
define('CETAK_KEU_FONT_SIZE_0', '8');
define('CETAK_KEU_FONT_SIZE_1', '9');
define('CETAK_KEU_FONT_SIZE_2', '11');
define('CETAK_KEU_FONT_SIZE_3', '12');
define('CETAK_KEU_FONT_SIZE_4', '10');
define('TAHAP_KPKNL_SP3N', '1');
define('TAHAP_KPKNL_PSBDT', '2');
define('TAHAP_KPKNL_SP2NL', '3');
define('TAHAP_KPKNL_HAPUS_SYARAT', '4');
define('TAHAP_KPKNL_HAPUS_MUTLAK', '5');
define('KANWIL_KPKNL_DEFAULT', '046');
define("UANG_MUKA_KRGN", '1');
define('JENIS_DEPOSIT_BAYAR', '1');
define('JENIS_DEPOSIT_AMBIL', '2');
define('PIUT_HARI_CEK_SP1', '12'); //10 hari kerja
define('PIUT_BLN_CEK_SP2', '1');
define('PIUT_BLN_CEK_SP3', '2');
define('PIUT_BLN_CEK_KPKNL', '3');
define('TIPE_KARTU_DEBIT', '1');
define('TIPE_KARTU_KREDIT', '2');
define('ADMIN_KPKNL_MIN', '1');
define('ADMIN_KPKNL_MAX', '10');
define('BATAS_HITUNG_MAX_JMN', '10');
define('USER_SISTEM', '1');
define('STAT_CETAK_PAKET_NAMA', '1');
define('STAT_CETAK_PAKET_DET', '2');
define('STAT_CETAK_PAKET_ALL', 'A');
define('JAMIN_UMUM', '0');
define('JAMIN_SESUAI_TARIF', '1');
define('JAMIN_DIJAMIN', '2');
define('JAMIN_PAKET_NONJMN', '3');
define('JAMIN_NONPAKET_NONJMN', '4');
define('JENIS_LIMPAH_KPKNL', '1');
define('JENIS_LIMPAH_KEMKES', '2');

define('STAT_KURANG_PAKET_SAMA', '1');
define('STAT_KURANG_PAKET_CEK_TAG', '2');
define('STAT_LEBIH_PAKET_SAMA', '1');
define('STAT_LEBIH_PAKET_LUAR_TAG', '2');
define('JENIS_KOMP_PAKET_TIND', '1');
define('JENIS_KOMP_PAKET_AKO', '2');
define('JENIS_KOMP_PAKET_LAB', '3');
define('JENIS_KOMP_PAKET_RAD', '4');
define('JENIS_KOMP_PAKET_PENJ_LAIN', '5');
define('JENIS_KOMP_PAKET_PROMO', '6');
define('JENIS_KOMP_PAKET_OBAT', '7');
define('JENIS_KOMP_PAKET_TIND_LAIN', '8');
define('TIPE_PAKET_TARIF', '1');
define('TIPE_PAKET_HARI', '2');
define('TIPE_PAKET_NOMINAL', '3');
define('TIPE_PAKET_SISA', '4');
define('TIPE_PAKET_LUAR', '5');

//Integrasi SNAP BTN
// define('SNAP_CLIENT_ID', '662023b851ce4675885a1aad0377254e');
// define('SNAP_PRIVATE_KEY', 'Q7JQIFuaGQAQfTGaC/xNGSVv4XjUxYCSXDIIJXLLmTw=');
// define('SNAP_OAUTH_BEARER', '7e0d9b4635a444398ecc4ab7cf6fd49f');
// define('SNAP_APIKEY_ID', '67641e63b92541a5a36e8b013258f3ef');

//Integrasi SNAP BTN
define('SNAP_BTN_URL', '');
define('SNAP_BTN_PARTNER_SERVICE_ID', '');
define('SNAP_BTN_APIKEY_ID', '');//X-PARTNER-ID
define('SNAP_BTN_CLIENT_ID', '');//X-CLIENT-KEY
define('SNAP_BTN_API_KEY_SECRET', '');
define('SNAP_BTN_PUBLIC_RSA_FILE_NAME', '');

define('SNAP_BTN_PRIVATE_KEY', '');
define('SNAP_BTN_OAUTH_BEARER', '');
// define('SNAP_BTN_PARTNER_SERVICE_ID', '98042');


//Integrasi SNAP BRI
define('SNAP_BRI_URL', '1');
define('SNAP_BRI_PARTNER_SERVICE_ID', '13966');
define('SNAP_BRI_APIKEY_ID', '');//X-PARTNER-ID
define('SNAP_BRI_CLIENT_ID', '');//X-CLIENT-KEY
define('SNAP_BRI_API_KEY_SECRET', '');//
define('SNAP_BRI_PUBLIC_RSA_FILE_NAME', '');



//integrasi Bank Mandiri
define('KODE_VA_BANK', '881400');
define('KODE_VA_TRANS', '0');
define('KODE_VA_CURR', 'IDR');
define('KODE_VA_SUBBIL', '01\open\open\10');
define('NOREK_UANG_MUKA', '1370010836001');
define('NOREK_PELUNASAN', '1370092000807');
define('NAMA_REK_VA', 'RPL 030 RSUP Dr. Sardjito Utk Operasional BLU');
define('KODE_TVA_ID', NULL);
define('STAT_TRX_VA_TAGIH', 'TAGIH');
define('STAT_TRX_VA_BAYAR', 'BAYAR');
define('STAT_TRX_VA_BATAL', 'BATAL');
define('STAT_TRX_VA_KPKNL', 'KPKNL');
define('STAT_MST_VA_PENDING', 'PENDING');
define('STAT_MST_VA_FAILED', 'FAILED');
define('STAT_MST_VA_SUCCESS', 'SUCCESS');
define('STAT_MST_VA_CANCEL', 'CANCELED');
define('JNS_TRX_VA_BAYAR', 'B');
define('JNS_TRX_VA_TAGIH', 'T');
define('TRX_VA_ORANG', '0');
define('TRX_VA_IKS', '1');
define('JNS_VA_PIUT_PASIEN', '00');
define('JNS_VA_PIUT_PRSH', '01');

define('TIPE_JAMINAN_UMUM', '0');
define('TIPE_JAMINAN_PAKET', '1');
define('TIPE_JAMINAN_RS', '2');
define('TIPE_JAMINAN_MAX', '3');
define('TIPE_JAMINAN_KLB', '4');
define('GROUP_CARA_BAYAR_UMUM', '1');
define('GROUP_CARA_BAYAR_FASILITAS', '2');
define('GROUP_CARA_BAYAR_JAMINAN', '3');

define('STAT_KLAIM_BLM_KLAIM', '0');
define('STAT_KLAIM_SUDAH_KLAIM', '1');
define('STAT_KLAIM_SUSULAN', '2');
define('STAT_BAYAR_KLAIM_BLM_FINAL', '0');
define('STAT_BAYAR_KLAIM_FINAL', '1');
define('STAT_MON_KLAIM_BLM_KLAIM', '1');
define('STAT_MON_KLAIM_VERIF', '2');
define('STAT_MON_KLAIM_SUDAH_KLAIM', '3');
define('STAT_MON_KLAIM_CICIL', '4');
define('STAT_MON_KLAIM_LUNAS', '5');
define('STAT_VERIF_BLM', '0');
define('STAT_VERIF_SUDAH', '1');
define('STAT_VERIF_BATAL', '2');
define('STAT_VERIF_KLAIM_BLM', '0');
define('STAT_VERIF_KLAIM_SUDAH', '1');
define('STAT_BERKAS_VERIF_KLAIM_LENGKAP', '1');
define('STAT_BERKAS_VERIF_KLAIM_BELUM', '2');
define('JENIS_KLAIM_MEDIS', '1');
define('JENIS_KLAIM_PENJ_LSG', '2');
define('STAT_MAP_CARABYR_BANK_REK', '1');
define('STAT_MAP_CARABYR_BANK_VA', '2');
define('JENIS_TRANS_BAYAR', '06');
define('JENIS_TRANS_CLOSE_BAYAR', '19');
define('STAT_PIUT_KLAIM_SUDAH', '1');
define('STAT_PIUT_KLAIM_TEMPO', '2');
define('STAT_PIUT_KLAIM_CICIL', '3');
define('STAT_PIUT_KLAIM_LUNAS', '4');

define('STAT_TRANS_BAV_VALID', '1');
define('STAT_TRANS_BAV_INVALID', '2');

//remunerasi
define('JENIS_TRANSFER_JASA', '1');
define('JENIS_TRANSFER_REMUN', '2');
define('JENIS_TRANSFER_GAJI', '3');
define('JENIS_TRANSFER_LP', '4');
define('STATUS_REKAP_BARU', '1');
define('STATUS_REKAP_TRANSFER', '2');
define('STATUS_REKAP_DISTRIBUSI', '3');
define('JENIS_REKAP_MEDIS', '1');
define('JENIS_REKAP_MEDISLAIN', '2');
define('JENIS_REKAP_NONMEDIS', '3');
define('KATEG_REKAP_GAJI', '1');
define('KATEG_REKAP_REMUN', '2');
define('KATEG_REKAP_LP', '3');
define('KATEG_REKAP_LAIN', '4');
define('KATEG_REKAP_TAMBAHAN', '5');
define('TAHUN_MULAI_LAP_PPH', '2015');
define('JENIS_CORP_GRADE_MEDIS', '1');
define('JENIS_CORP_GRADE_MEDISLAIN', '2');
define('JENIS_CORP_GRADE_NONMEDIS', '3');
define('KATEGORI_IKI_KUANTITAS', '1');
define('KATEGORI_IKI_KUALITAS', '2');
define('KATEGORI_IKI_PERILAKU', '3');
define('KATEGORI_IKI_LAIN', '4');
define('JENIS_REKAP_REGULER', '01');
define('JENIS_REKAP_SUSULAN', '02');
define('JENIS_REKAP_REMUN13_1', '03');
define('JENIS_REKAP_REMUN13_2', '04');
define('JENIS_REKAP_TPP', '07');
define('JENIS_REKAP_RAPEL', '09');
define('JENIS_REKAP_GAJI13', '10');
define('JENIS_REKAP_GAJI14', '11');
define('JENIS_REKAP_FEE', '16');
define('JENIS_REKAP_FAST', '19');
define('JENIS_REKAP_LJK', '40');
define('JENIS_REKAP_TASPEN', '42');
define('JENIS_REKAP_PAKET', '66');
define('JENIS_REKAP_JKN', '69');
define('JENIS_REKAP_NONJKN_REG', '70');
define('JENIS_REKAP_NONJKN_EKS', '71');
define('TIPE_PEG_MEDIS', '1');
define('TIPE_PEG_NONMEDIS', '2');
define('TIPE_PEG_KSM', '3');
define('BULAN_AWAL_THN_REKAP', '01');
define('BULAN_AKHIR_THN_REKAP', '12');
define('BULAN_CEK_LEBIH_PAJAK', '10');
define('PAJAK_REMUN_NOL', '0');
define('PAJAK_REMUN_FINAL', '1');
define('PAJAK_REMUN_PROG', '2');
define('PAJAK_REMUN_NORMAL', '3');
define('PAJAK_REMUN_TAK_FINAL', '4');
define('KODE_STAT_PEG_PNS', '3');
define('KODE_STAT_PEG_DEF', '2'); //BLU TIDAK TETAP
define('KODE_STAT_PEG_BKO', '9');
define('KODE_STAT_PEG_BKO_GIGI', '10');
define('KODE_STAT_PEG_P3K', '29');
define('KODE_STAT_PEG_CPNS', '25');
define('KODE_STAT_LAIN_PEG_PNS', '3');
define('KODE_STAT_LAIN_PEG_BKO', '6');
define('KODE_STAT_LAIN_PEG_BKO_GIGI', '7');
define('KODE_STAT_LAIN_PEG_BLU_TETAP', '20');
define('KODE_STAT_LAIN_PEG_BLU_TIDAK', '22');
define('KODE_STAT_LAIN_PEG_DTT', 'dtt');
define('JENIS_REMUN_PEG_MEDIS', '1');
define('JENIS_REMUN_PEG_NONMEDIS', '2');
define('JENIS_REMUN_PEG_MEDIS_STRUK', '3');
define('JENIS_REMUN_PEG_DEWAS', '4');
define('JENIS_REMUN_PEG_DIREKSI', '5');
define('PIHAK_RS', '1');
define('PIHAK_KPPN', '2');
define('FORM_SPT_A1', '1');
define('FORM_SPT_A2', '2');
define('FORM_SPT_FINAL', '3');
define('FORM_SPT_TAKFINAL', '4');
define('FORM_SPT_REKAP_TAKFINAL', '5');
define('FORM_SPT_DEWAS', '6');
define('FORM_SPT_REV', '7');
define('FILTER_TANPA', '0');
define('FILTER_TAHUN', '1');
define('FILTER_BULAN', '2');
define('JENIS_MED_PLY', '1');
define('JENIS_MED_PROG', '2');
define('EMAIL_PBMD', 'bagpbmd.pb2@gmail.com');
define('JENIS_PAJAK_PROG_MURNI', '1');
define('JENIS_PAJAK_PROG_TAKFINAL', '2');
define('JENIS_PAJAK_PROG_PPH21', '3');
define('JENIS_PENGENAAN_PAJAK_PEMERINTAH', '1');
define('JENIS_PENGENAAN_PAJAK_INSTANSI', '2');
define('JENIS_PENGENAAN_PAJAK_PRIBADI', '3');
define('STAT_PENGENAAN_PAJAK_DGN_NPWP', '1');
define('STAT_PENGENAAN_PAJAK_TANPA_NPWP', '2');
define('SELISIH_REMUN_LEBIH', '1');
define('SELISIH_REMUN_KURANG', '2');
define('SELISIH_REMUN_KEMBALI', '3');
define('KATEGORI_SELISIH_GAJI', '1');
define('KATEGORI_SELISIH_P1', '2');
define('KATEGORI_SELISIH_P2', '3');
define('KATEGORI_SELISIH_LP', '4');
define('KATEGORI_SELISIH_PAJAK', '5');
define('STATUS_KOREKSI_THP', '1');
define('STATUS_KOREKSI_PENERIMAAN', '2');
define('STATUS_HITUNG_TIDAK', '0');
define('STATUS_HITUNG_FIX', '1');
define('STATUS_HITUNG_RUMUS_DASAR', '2');
define('STATUS_HITUNG_RUMUS_KHUSUS', '3');
define('JENIS_IKI_MEDIS', '1');
define('JENIS_IKI_MEDLAIN', '2');
define('JENIS_IKI_NONMED', '3');
define('JENIS_IKI_PRWT', '4');
define('PERSENTASE_P1', '30');
define('JENIS_DOKTER_OP', '1');
define('JENIS_DOKTER_NON_OP', '2');
define('STAT_AKTIF_AKTIF', '1');
define('STAT_AKTIF_TB', '2');
define('STAT_AKTIF_IB', '3');
define('STAT_DTP_TIDAK', '0');
define('STAT_DTP_YA', '1');
define('STAT_DTP_NPWP_KOSONG', '2');
define('STAT_DTP_NPWP_SALAH', '3');
define('STAT_DTP_NIK_KOSONG', '4');
define('STAT_DTP_GUGUR', '5');
define('STAT_DTP_BLM_ADA', '-');
define('STAT_DTP_REV', 'R');
define('STAT_PAJAK_NONREMUN_TIDAK', '0');
define('STAT_PAJAK_NONREMUN_YA', '1');
define('STAT_PAJAK_NONREMUN_KHUSUS', '2');
define('JENIS_SETTING_IKI_PEG', '1');
define('JENIS_SETTING_IKI_SATKER', '2');
define('JENIS_SETTING_IKI_NAKER', '3');
define('SRC_REMUN_UPLOAD', '0');
define('SRC_REMUN_TEMPLATE', '1');
define('SRC_REMUN_DB', '2');
define('SRC_REMUN_HITUNG', '3');
define('BULAN_GAJI_13', '13');
define('BULAN_GAJI_14', '14');
define('BULAN_GAJI_SUSULAN', '19');
define('BULAN_GAJI_RAPEL', '20');
define('STAT_HITUNG_UPLOAD', '1');
define('STAT_HITUNG_OTO', '2');
define('HITUNG_MASA_KERJA_LANJUT', '1');
define('HITUNG_MASA_KERJA_STOP', '2');
define('JENIS_KEG_PELATIHAN', '1');
define('JENIS_KEG_PENELITIAN', '2');
define('JENIS_KEG_INJOB', '3');
define('JENIS_KEG_ADHOC', '4');
define('JENIS_KEG_ONJOB', '7');
define('STATUS_PELATIHAN_DIKLIT', '1');
define('STATUS_PELATIHAN_BANGKOM', '2');
define('HITUNG_P1', 'P1');
define('HITUNG_P2', 'P2');
define('HITUNG_P3', 'P3');
define('HITUNG_P2_LUAR', 'P2L');
define('HITUNG_P1_SUSUL', 'P1S');
define('HITUNG_P2_SUSUL', 'P2S');
define('HITUNG_HONOR', 'H');
define('UNIT_DOKTER_UMUM', '0353');

// Lap Covid
define('STAT_COV_NON_ODP_PDP', '1');
define('STAT_COV_ODP', '2');
define('STAT_COV_PDP_RINGAN', '3');
define('STAT_COV_PDP_BERAT', '4');
define('STAT_COV_PROBABLE', '5');
define('STAT_COV_KONFIRMASI', '6');
define('STAT_COV_OTG', '7');
define('STAT_COV_SUSPEK', '9');
define('STAT_COV_KONF_SIMT', '10');
define('STAT_COV_KONF_ASIMT', '11');
define('FUNGSI_RUANG_RAWAT', '1');
define('FUNGSI_RUANG_INTENSIF', '2');
define('FUNGSI_RUANG_OPERASI', '4');
define('FUNGSI_RUANG_CATHLAB', '6');

// Anggaran
define('JENIS_KLASIFIKASI_BARANG', '1');
define('JENIS_KLASIFIKASI_NONBARANG', '2');
define('JENIS_PENGADAAN_SWAKELOLA', '1');
define('JENIS_PENGADAAN_LELANG', '2');
define('KLASIFIKASI_BARANG_PERSEDIAAN', '1');
define('KLASIFIKASI_BARANG_ASET', '2');
define('KLASIFIKASI_BARANG_JASA', '3');
define('PERUNTUKAN_ASET_GANTI', '1');
define('PERUNTUKAN_ASET_TAMBAH', '2');
define('PERUNTUKAN_ASET_RUTIN', '3');
define('PERIODE_AMBIL_BARANG_TAHUN', '1');
define('PERIODE_AMBIL_BARANG_BULAN', '2');
define('PERIODE_AMBIL_BARANG_TRIWULAN', '3');
define('PERIODE_AMBIL_BARANG_SEMESTER', '4');
define('PERIODE_AMBIL_BARANG_HARIAN', '5');
define('PASS_ADK_SAKTI', '');
define('TTD_USULAN_KA_SATKER', 1);
define('TTD_USULAN_DIREKTUR', 2);
define('TTD_VERIF_JANGSAR', 3);
define('TTD_TELAAH_DIREKTUR', 4);
define('TTD_TELAAH_DIREKTUR_UTAMA', 5);
define('TTD_TELAAH_DIREKTUR_PSL', 6);
define('TTD_SPA_PA', 7);
define('TTD_SPA_DIREKTUR_PSL', 8);
define('TTD_SPA_DIREKTUR_UTAMA', 9);
define('TTD_SPA_PPK', 10);
define('TTD_HPS_PPK', 11);
define('TTD_SPA_DIREKTUR_KEUANGAN', 12);
define('TTD_VERIF_FINAL_JANGSAR', 13);
define('TTD_MANAGER_PEA', 14);
define('TTD_KETUA_PPK', 15);
define('NAMA_FILE_ANGGARAN_TEST', 'testing_');
define('ID_PEGAWAI_BYPASS_TTD_ANGGARAN', array('22254', '2006', '2151'));
define('UNIT_PEA', '1803');
define('UNIT_SPI', '10');


// Anggaran cetak PDF
define('LOGO_BAKTI', 'baktihusada.jpg');
define('LOGO_RS', 'logokemenkes.jpg');

define('REF_JENIS_DIAGNOSA_MASUK', '01');
define('REF_JENIS_DIAGNOSA_UTAMA', '02');

define('MPG_TIPE_DOKTER', '1');
define('MPG_TIPE_SMF', '3');

/* Persediaan */
define('GROUP_ADMIN_PENGADAAN', '874'); // tergantung database
define('SEDIA_GUDANG_FARMASI', '00004'); // tergantung database
define('ENABLE_ROW_PENYESUAIAN_ONTHEFLY', 0); // Penambahan baris di buku persediaan jika ada selisih stok fisik dengan stok sistem
define('ENABLE_LAPORAN_PAGING', true); // Olah laporan persediaan dengan paging
define('SEDIA_KODE_UNIT_INTERNAL_MIN_LEN', 2); // AND LENGTH(MSU_KODE) >= x
define('SEDIA_USE_HARGA_SO_FIFO', true); 

/* Farmasi */
define('GROUP_ADMIN_FARMASI', '393'); // tergantung database
define('MUI_FARMASI', '0411');
define('FARMASI_KODE_UNIT_GUDANG', 'IFB');
define('FARMASI_KODE_UNIT_GUDANG_UPF', 'UPFG');
define('FARMASI_MINS_KODE_GUDANG', '041101');
define('KODE_UNIT_PRODUKSI', array('IFP','FCS'));
define('RJTF_SITOSTATIKA', '35');
define('RJTF_INVOICE_KF', '53');
define('RJTF_TF_KONSINYASI_OUT', '54');
define('RJTF_TF_KONSINYASI_IN', '55');
define('RJTF_DIST_KONSINYASI_OUT', '56');
define('RJTF_DIST_KONSINYASI_IN', '57');
define('KODE_CETAK_ERESEP', 'E_RESEP');
define('KODE_CETAK_ANTRIAN_ERESEP', 'ANTRIAN_E_RESEP');
define('KODE_CETAK_BUKTI_ERESEP', 'BUKTI_E_RESEP');
define('PENYEDIA_BRG_FARMASI', 'H');
define('JENIS_BARANG_ALKES', 'AT');
define('JENIS_BARANG_OBAT', 'OB');
define('JENIS_BARANG_BANTUAN', 'BT');
define('JENIS_BARANG_BHP', 'BH');
define('KEL_BARANG_INFUS', 'IN');
define('KEL_BARANG_ORAL', 'TK');
define('KA_INS_FARMASI_NAMA', '');
define('KA_INS_FARMASI_NIP', '');
define('KA_INS_FARMASI_UPF_NAMA', '');
define('KA_INS_FARMASI_UPF_NIP', '');
define('CETAK_NAMA_DIREKTUR_DI_PESANAN_BARANG', ''); /* variable ini jika ada isinya, akan mencetak nama direktur di cetakan besar pesanan barang*/
define('ALLOW_INPUT_MANUAL_PERMINTAAN_REGULER', FALSE); /* variable ini SETING UNTUK PERMINTAAN JENIS REGULER, Jika TRUE MAKA DIPERBOLEHKAN PILIH BARANG MANUAL, FALSE= HARUS INPUT DARI SERAPAN.*/
/*Pengaturan transisi (TRUE) ka farmasi digunakan untuk menampilkan dua jenis cetakan pada transaksi pesanan. User dapat memilih mencetak menggunakan nama kepala yang lama atau yang baru.*/
define('TRANSISI_KA_FARMASI', TRUE);
define('KA_INS_FARMASI_NAMA_LAMA', '');
define('KA_INS_FARMASI_NIP_LAMA', '');
define('NO_WA_KURIR_ANTAR_OBAT', '');
define('NO_WA_KURIR_ANTAR_OBAT_CC', '');

define('GROUP_SUPERVISOR_FARMASI', '628');
define('FARMASI_CEK_STOK', TRUE); // TRUE|FALSE
define('FARMASI_ALLOW_STOK_MINUS_CARABAYAR', array('01','02','03','05','06')); // FALSE|array kode carabayar yang diperbolehkan stok minus
define('FARMASI_AUTO_NAMA_DAGANG', TRUE); // TRUE|FALSE
define('FARMASI_USE_NAMA_DAGANG', FALSE); // TRUE|FALSE
define('STR_INFO_RESEP_TA', 'UNTUK INFORMASI DAPAT MENGHUBUNGI APOTEK FARMASI RAWAT JALAN');
define('FARMASI_RESTRICT_CARA_BAYAR_OBAT', TRUE); // (TRUE)|FALSE
define('FARMASI_EMR_RESEP_VALIDASI_ANTIBIOTIK', FALSE); // (TRUE)|FALSE /* Jika bernilai TRUE maka saat simpan akan ada validasi terapi antibiotik*/
define('FARMASI_PPN_JUAL_BRG_MEDIS', FALSE); // (TRUE)|FALSE, jika TRUE maka harga dasar belum termasuk PPN dan harus ditambahkan PPN di perhitungan master harga barang
define('FARMASI_RESTRICT_MASTER_TARIF_OBAT', TRUE); // (TRUE)|FALSE, jika true, maka user biasa tidak akan bisa ubah/input tarif, hanya ADMIN yang bisa
define('AKTIF_FITUR_SET_TARIF_DARI_PENERIMAAN_BARANG', TRUE); // (TRUE)|FALSE /* Jika bernilai TRUE maka fungsi set dari penerimaan barang akan diaktifkan, disesuaikan dengan constant di bawah.*/
define('SET_TARIF_TRANSAKSI_PENERIMAAN_BARANG', FALSE); // (TRUE)|FALSE /* Jika bernilai TRUE maka saat penerimaan barang medis akan otomatis melakukan set tarif barang medis*/
define('SET_TARIF_HITUNG_RERATA_STOK', FALSE); // (TRUE)|FALSE /* Jika bernilai TRUE maka nilai harga dasar penerimaan akan dihitung terlebih dahulu untuk menjadi harga tarif baru. */
define('SET_TARIF_TANPA_DISKON', FALSE); // (TRUE)|FALSE /* Jika bernilai TRUE maka saat set tarif barang medis diskon akan diabaikan*/
define('STATUS_BRIDGING_KIMIA_FARMA', FALSE); // (TRUE)|FALSE /* Jika bernilai true, maka proses simpan pesanan kf akan melakukan bridging terlebih dahulu.*/
define('PARTNER_ID_KF', '1'); /* Adalah kode partner id untuk bridging KF*/
define('BASE_URL_END_POINT_KF', ''); /* Adalah kode partner id untuk bridging KF*/
define('SUPPLIER_KODE_KIMIA_FARMA_BRIDGING', '00058'); /* Adalah kode supplier yang digunakan saat transaksi pesanan barang*/
define('GROUP_USER_VERIFIKATOR_KF', '773'); /* Adalah GROUP USER yang diperbolehkan untuk melakukan kirim ke supplier KF dari pesanan barang*/
// define('STATUS_BRIDGING_KIMIA_FARMA', FALSE); // (TRUE)|FALSE /* Jika bernilai true, maka proses simpan pesanan kf akan melakukan bridging terlebih dahulu.*/
// define('PARTNER_ID_KF', '1'); /* Adalah kode partner id untuk bridging KF*/
// define('BASE_URL_END_POINT_KF', '');
// define('SUPPLIER_KODE_KIMIA_FARMA_BRIDGING', '00058'); /* Adalah kode supplier yang digunakan saat transaksi pesanan barang*/
// define('GROUP_USER_VERIFIKATOR_KF', '773'); /* Adalah GROUP USER yang diperbolehkan untuk melakukan kirim ke supplier KF dari pesanan barang*/
define('FARMASI_HITUNG_DOSIS_RACIKAN', FALSE); // (TRUE)|FALSE /* Jika bernilai TRUE maka saat ada perhitungan kemasan racikan berdasar dosis */
define('FARMASI_ENABLE_KONSINYASI', TRUE); // (TRUE)|FALSE
define('FARMASI_KONSINYASI_STOK_GUDANG', TRUE); // (TRUE)|FALSE /* jika true maka stok yang ditampilkan di pencarian barang adalah stok Gudang Induk Konsinyasi */
define('FARMASI_JUMLAH_HARI_SERAPAN_BARANG', 90); // Jumlah hari yang digunakan dalam rumus perhitungan sMin dan sMax master barang farmasi. defaultnya adalah 90
define('FARMASI_LOKET_ANTRIAN_IRJ', array(1,2,3,4,5,6,7)); // Opsi loket antrian farmasi IRJ
define('FARMASI_AKTIF_FITUR_STEP_BY_STEP_PENGELUARAN_BARANG', TRUE); // Jika statusnya TRUE, maka proses pengeluaran barang akan dilakukan step by step: cetak picking sleep, update picking slip, pengeluaran
define('FARMASI_ENABLE_EMBALASE', TRUE); // Jika statusnya TRUE, maka penambahan baris embalase akan aktif
define('FARMASI_NOL_RUPIAH_BARANG_BANTUAN', TRUE); // Jika statusnya TRUE, barang bantuan akan dihargai 0 dan lolos validasi
define('FARMASI_RESEP_DB_VERSION', 1); // 1: metode penyimpanan yang lama, menggunakan package, 2: metode baru mengunakan model, support multiple penjualan
define('FARMASI_MULTIPLE_PENYEDIA_JENIS_PELAYANAN', array('01')); // FALSE|TRUE|ARRAY (kode jenis pelayanan) setingan jenis pelayanan yang memakai FARMASI_RESTRICT_CARA_BAYAR_OBAT
define('FARMASI_MULTIPLE_PENYEDIA_KLAIM_RS', TRUE); // FALSE|TRUE tambahan opsi penanda penyedia klaim ke RS
define('FARMASI_LEGENDA_NAMA_PENYEDIA_LAIN', ''); // 
define('FARMASI_RESEP_DEFAULT_WO_ALL', TRUE); // FALSE|TRUE centang WO resep default all resep
define('FARMASI_RESEP_FILTER_WO', TRUE); // FALSE|TRUE mengaktifkan fitur filter by nama mematikan fitur jumlah terresep
define('FARMASI_PELAYANAN_TELAAH_RESEP', FALSE); // FALSE|TRUE mengaktifkan fitur telaah resep di Pelayanan Obat Pasien, jika false, akan menampilkan Praescribing Phase
define('FARMASI_KIPO_USE_DILAYANI', TRUE); // FALSE|TRUE mengaktifkan fitur kipo menggunakan qty_dilayani
define('FARMASI_KIPO_SET_TANGGAL', 'PER_RESEP'); // HARIAN|PER_RESEP pilihan kolom tanggal permintaan harian atau per resep
define('FARMASI_RETUR_INCLUDE_TUSLAG', FALSE); // FALSE|TRUE mengaktifkan fitur yang diretur termasuk tuslag
define('FARMASI_PELAYANAN_SHOW_STOK', FALSE); // FALSE|TRUE|array() mengaktifkan fitur stok di baris detil pelayanan obat pasien
define('FARMASI_STOCKART_HOST', ''); 
define('FARMASI_STOCKART_KODE_VENDOR', '11'); 
define('FARMASI_STOCKART_ENABLE_ORDER', false); 
define('FARMASI_STOCKART_ENABLE_CREATE_TAKE_TRANS', true); 
define('FARMASI_ENABLE_SPLIT_RESEP_ANTIBIOTIKA', true); 

/* ---------------------------------------------------------------- */

// SDM
define('GROUP_ADMIN_SDM', '409'); // tergantung database
define('GROUP_SUPERVISOR_SDM', '388'); // tergantung database
define('GROUP_SUPERVISOR_INDEKS_KINERJA', '480'); // tergantung database
define('GROUP_INPUT_PRESENSI_MANUAL', '411'); // tergantung database
define('RSA_ON_CALL', '22'); // tergantung database
define('RSA_LIBUR', '07');
define('REF_LEVEL_KESULITAN_SEDANG', '3');
define('REF_LEVEL_PRIORITAS_NORMAL', '3');
define('RSA_CUTI_TAHUNAN', '03');
define('RSA_CUTI_ALASAN_PENTING', '24');
define('RSA_CUTI_BERSAMA', '25');
define('RSA_CUTI_BESAR', '26');
define('RSA_CUTI_SAKIT', '27');
define('RSA_CUTI_LUAR_TN', '29');
define('RSA_CUTI_SAKIT_COVID', '34');
define('RSA_DINAS_LUAR_KOTA', '02');
define('RSA_DINAS_DALAM_KOTA', '15');
define('REF_JENIS_JAB_STRUKTURAL_DIRUT', '01');
define('REF_JENIS_JAB_STRUKTURAL_SDM', '416');
define('JENIS_CUTI_TAHUNAN', '1');
define('JENIS_CUTI_BERSAMA', '2');
define('FILE_SHARING_SERVER_SIP_DOKTER', 'upload_sip_dokter');
define('FILE_SHARING_SERVER_SPK_DOKTER', 'upload_spk_dokter');
define('REF_JENIS_CUTI_TAHUNAN', '01');
define('REF_JENIS_CUTI_BERSAMA', '06');
define('GROUP_SUPERVISOR_CUTI', '615');
define('GROUP_PELAKSANA_PRESENSI', '375');
define('FILE_SHARING_SERVER_LAMPIRAN_CUTI', 'upload_cuti');
define('USER_SUPERVISOR_CUTI', '4719'); // jika lebih dari satu dipisahkan dengan karakter | (pipe)
define('USER_BYPASS_ATURAN_CUTI', '7713'); // jika lebih dari satu dipisahkan dengan karakter | (pipe)
define('BYPASS_VERIF_CUTI_ESIGN', FALSE);
define('NAMA_MENKES', '');
define('PERSON_MENKES', array('nama' => '', 'nip' => ''));
define('CONS_PELATIHAN_SURTUG', 'surtug');
define('CONS_PELATIHAN_DIKLIT', 'pelatihan');
define('CONS_PELATIHAN_NON_RS', 'eksternal');
define('STATUS_CPNS', '25');
define('STATUS_PNS', '3');
define('STATUS_P3K', '29');
define('STATUS_PKWT', '21');
define('FILE_SHARING_SERVER_EPRENS', 'upload_eprens');
define('KATEGORI_JAB_STRUK_DIRUT', '1');
define('KATEGORI_JAB_STRUK_DIREKTUR', '2');
define('KELOMPOK_JAB_FUNG_AHLI_UTAMA', '1');
define('ARR_CUTI_TANPA_ESIGN', array(RSA_CUTI_ALASAN_PENTING, RSA_CUTI_BESAR, RSA_CUTI_LUAR_TN));
define('LIST_AREA_MESIN', array(1 => 'Lingkungan RSUP', 2 => 'Lingkungan', 3 => 'RS'));
define('PEJABAT_BERWENANG_PEMBERI_CUTI', array('nama' => '', 'nip' => '')); 
define('KA_BIRO_ORG_SDM', array('nama' => '', 'nip' => '', 'jabatan' => 'Plt. Kepala Biro Organisasi dan SDM'));
define('API_ROPEG_CUTI_URL_LOGIN', '');
define('API_ROPEG_CUTI_URL_GET_DATA', '');
define('API_ROPEG_CUTI_USERNAME', '');
define('API_ROPEG_CUTI_PASSWORD', '');
define('JENIS_HITUNG_PAK_KONVERSI', '04');


// Checkout IRNA
define('GROUP_CHECKOUT_IRNA', '116,291,352'); // tergantung database , ADMINISTRATOR, Forensik, Supervisor Rekam Medis

//variable konstanta koneksi inacbg 4.0 atau 4.1
define('KONEKSI_INACBG', 'koneksi_inacbg_test_41');
define('KONEKSI_INACBG_TEST', 'koneksi_inacbg_test_41');
define('KIRIM_INACBG', 'testInacbg41');
define('KIRIM_INACBG_TEST', 'testInacbg41');
define('CETAK_INACBG', 'cetakInacbg41');

/* koneksi inacbg versi 5 */
define('KONEKSI_INACBG_5', 'koneksi_inacbg_5_test');
define('KIRIM_INACBG_5', 'kirimInacbg5Test');
define('CETAK_INACBG_5', 'cetakInacbg5Test');

define('KONEKSI_INACBG_5_FEB', 'koneksi_inacbg_5_test');
define('KIRIM_INACBG_5_FEB', 'kirimInacbg5Test');
define('CETAK_INACBG_5_FEB', 'cetakInacbg5Test');

define('KONEKSI_INACBG_5_NONJKN', 'koneksi_inacbg_5_test');
define('KIRIM_INACBG_5_NONJKN', 'kirimInacbg5Test');
define('CETAK_INACBG_5_NONJKN', 'cetakInacbg5Test');

define('KONEKSI_INACBG_5_TEST', 'koneksi_inacbg_5_test');
define('KIRIM_INACBG_5_TEST', 'kirimInacbg5Test');
define('CETAK_INACBG_5_TEST', 'cetakInacbg5Test');

define('EKLAIM_CODE_ERROR', '36');
define('SETTING_TARIF_INACBG', 'local');//online, local

define('OPTIONS_DIALIZER_INACBG', array('' => '', '1' => "Single Use","0" => "Multiple Use"));
define('DEFAULT_DIALIZER_INACBG', "1");

define('PREFIK_SEP', '1202R');
define('IS_INPUT_IM', '1');/*1, 0*/

//server antrian aplikasi java
define('SERVER_ANTRIAN_JAVA', '');
define('SERVER_ANTRIAN_JAVA_3', '');
define('SERVER_ANTRIAN_JAVA_LOCAL', '');
define('SERVER_ANTRIAN_PHP', '');
define('PROXY_SERVER_HOST', '');

// reg kanker
define('MODUL_ID_REG_KANKER', '1203');
define('TAB_UTAMA_REG_KANKER', '00015');

// askep
define('MODUL_ID_ASKEP', '2002');
define('MODUL_ID_ASKEP_RAJAL', '2006');
define('MODUL_ID_ASKEP_TRIAGE', '9803');
define('RJKTK_KODE_PERAWAT', '31');
define('RJKTK_KODE_PENATA_ANESTESI', '174');
define('RJKTK_KODE_RESIDEN', '32');
define('RJKTK_KODE_BIDAN', '35');
define('RJKTK_KEL_KETENAGAKERJAAN_PERAWAT', '3');
define('MEPRS_ID_EDUKASI_LANJUTAN_RUMAH', '40');
define('FORM_TYPE_ASKEP_RAWAT_JALAN', 'ASKEP_RAWAT_JALAN');
define('FORM_TYPE_ASKEP_RAWAT_INAP', 'ASKEP_RAWAT_INAP');
define('FORM_TYPE_ASKEP_RAWAT_DARURAT', 'ASKEP_RAWAT_DARURAT');
define('KODE_POLI_TAB_KUNJ_ULANG_ASKEP', array('014401', '014402'));

// sdm
define('RKPPA_KODE_DOKTER', '2');

//penunjang
define('VENDOR_ROCHE', '01');
define('VENDOR_SUMMIT', '02');
define('VENDOR_PACS', '03');
define('VENDOR_PRAMITA', '04');
define('VENDOR_CITO', '05');
define('VENDOR_FKUGM', '06');
define('VENDOR_NOVANET', '07');
define('VENDOR_ISTAT', '08');
define('VENDOR_MANUAL', '99');
define('VENDOR_SIMLIS', '09');
define('VENDOR_MANUAL_MIKRO', '98');

define('IS_VERIF_EXPERTISE_PA', '1');
define('IS_BRIDGING_PACS', '1');
define('IS_BRIDGING_LIS', '1');
define('IS_BRIDGING_MUTU_RAD', '1');
define('IS_BRIDGING_SIMLIS', '1');

define('PACS_KODE_CT', '70');

define('WS_SIMPLIS', 'i');

define('IS_SIMLIS_ONLY', '0');
define('PACS_TYPE', 'dcm');//tipe dcm= hasil foto pacs mandiri; link = hasil foto by link ke vendor
define('PACS_LINK_VENDOR', '');//diisi lint url viewer foto radiologi
define('PACS_VERSION', 'arc'); //v2; arc

define('URL_TRIGER_DCM4CHEE', '');
define('IS_RESINEN_RADIOLOGI', '1');
define('IS_RESINEN_PA', '1');
define('IS_VERIFIKATOR_LAB', '1');

define('WS_WADO', '');
define('WS_OVIYAM', '');
define('SERVER_PACS', 'live');//{test, live} default live
define('IS_VALIDASI_FOTO_RAD', '0');

define('WS_HASIL_PENUNJANG_ONLINE', '');
define('WS_LINK_QR_PENUNJANG_ONLINE', '');

define('INSTALASI_PENUNJANG_LAB', '0403');
define('INSTALASI_PENUNJANG_RAD', '0407');
define('INSTALASI_PENUNJANG_PA', '0404');
define('INSTALASI_PENUNJANG_FORENSIK', '0409');
define('INSTALASI_RAJAL_JANTUNG_ICU', '0418');
define('INSTALASI_ELEKTROMEDIK', '0416');
define('IS_NOTIF_WO_CITO', '1');
define('INSTALASI_PENUNJANG_RAD_RADIODIAGNOSTIK', '040701');
define('INSTALASI_PENUNJANG_PA_PATOLOGIANATOMI', '040401');
define('INSTALASI_PENUNJANG_LAB_PATOLOGIKLINIK', '040301');
define('INSTALASI_RAJAL_JANTUNG_ICCU', '041801');
define('AWAL_JAM_LAYANAN_PENUNJANG', '08:00'); //untuk menentukan jam pada kuota per jam 


//JENIS_FORM_KHUSUS
define('FORM_KHUSUS_RAD', '2');
define('FORM_KHUSUS_USG', '3');
define('FORM_KHUSUS_MIKRO', '4');
define('FORM_KHUSUS_PA', '5');
define('FORM_KHUSUS_JANTUNG', '7');
//password ganti server aktif BPJS
define('SERVER_BPJS_AKTIF_PASS', '');

//webservice JasaRaharja
define('JASARAHARJA_WEBSERVICE_SERVER', '');
define('JASARAHARJA_WEBSERVICE_LOCAL_SERVER', '');
define('JASARAHARJA_WEBSERVICE_ONLINE_SERVER', '');
define('JASARAHARJA_NO_TELP', '');

//webservice BPJS VClaim
define('DISABLE_CREATE_SEP_VCLAIM', true); /* true untuk server dev agar tidak tercreate SEP */
define('VCLAIM_USE_CDN', true);
if ($_SERVER['SERVER_NAME'] == 'simetris.my.id') {
	define('VCLAIM_FORCE_RSS', true); /* true berarti terbitkan SEP RSS */
} else {
	define('VCLAIM_FORCE_RSS', true); /* true berarti terbitkan SEP RSS */
}

define('VCLAIM_BPJS_VERSION', '2'); /* currently active */
if (VCLAIM_FORCE_RSS) {
	define('VCLAIM_BPJS_API_V2', ''); /*PROD v2*/
	define('VCLAIM_BPJS_API', ''); /*PROD v2*/
} else {
	if (VCLAIM_USE_CDN) {
		define('VCLAIM_BPJS_API_V2', ''); /*PROD v2*/
		define('VCLAIM_BPJS_API', ''); /*PROD v2*/
	} else {
		define('VCLAIM_BPJS_API_V2', ''); /*PROD v2*/
		define('VCLAIM_BPJS_API', ''); /*PROD v2*/
	}
}
define('VCLAIM_BPJS_CUST_KEY', ''); /* key for prod */
define('VCLAIM_BPJS_CUST_ID', '');
define('APP_FINGER_JKN_USERNAME', '');
define('APP_FINGER_JKN_PASSWORD', '');
define('VCLAIM_BPJS_USER_KEY', '');/*userkey vclaim v2 prod*/
define('MODULE_YG_SUDAH_VCLAIM_V2', array('IGD','IRNA','IRJ_LOKET','IRJ_APM','RESERVASI_ONLINE', 'SEP_MANUAL')); /* modul yang kini aktif menggunakan versi 2 */



//webservice BPJS WS
define('WS_BPJS_TIMEOUT', 60);/*userkey ws v2 prod*/
define('WS_BPJS_ANTRIAN', 'testing'); // off|development|testing|production
define('WS_BPJS_CUST_ID', '7189');
if (WS_BPJS_ANTRIAN == 'production') {
	if (VCLAIM_USE_CDN) {
		define('WS_BPJS_API', ''); /*PROD v2*/
	} else {
		define('WS_BPJS_API', ''); /*PROD v2*/
	}
	define('WS_BPJS_CUST_KEY', ''); /* key for prod */
	define('WS_BPJS_USER_KEY', '');/*userkey ws v2 prod*/
} else {
	define('WS_BPJS_API', '/'); /*DEV v2*/
	define('WS_BPJS_CUST_KEY', ''); /* key for dev */
	define('WS_BPJS_USER_KEY', '');/*userkey ws v2 prod*/
}

//webservice BPJS WS Apotek Online
define('WS_BPJS_APOTEK', 'testing'); // off|development|testing|production
define('WS_BPJS_APOTEK_KODE_PPK', '');
define('WS_BPJS_APOTEK_NAMA_PPK', 'IF RSUP');
if (WS_BPJS_APOTEK == 'production') {
	define('WS_BPJS_APOTEK_CUST_ID', '');
	define('WS_BPJS_APOTEK_URL', ''); /*PROD*/
	define('WS_BPJS_APOTEK_CUST_KEY', ''); /* key for prod */
	define('WS_BPJS_APOTEK_USER_KEY', '');/*userkey ws v2 prod*/
} else {
	define('WS_BPJS_APOTEK_CUST_ID', '');
	define('WS_BPJS_APOTEK_URL', ''); /*DEV*/
	define('WS_BPJS_APOTEK_CUST_KEY', ''); /* key for dev */
	define('WS_BPJS_APOTEK_USER_KEY', '');/*userkey ws v2 prod*/
}

//webservice BPJS WS History Pasien
define('WS_BPJS_HISTORY_PASIEN', ''); // off|development|testing|production
define('WS_BPJS_HISTORY_PASIEN_ID', '');
if (WS_BPJS_HISTORY_PASIEN == 'production') {
	if (VCLAIM_USE_CDN) {
		define('WS_BPJS_HISPAS_URL', ''); /*PROD v2*/
	} else {
		define('WS_BPJS_HISPAS_URL', ''); /*prod*/
	}
	define('WS_BPJS_HISPAS_CUST_KEY', ''); /* key for prod */
	define('WS_BPJS_HISPAS_USER_KEY', '');/*userkey for prod*/
} else {
	define('WS_BPJS_HISPAS_URL', ''); /*dev*/
	define('WS_BPJS_HISPAS_CUST_KEY', ''); /* key for dev */
	define('WS_BPJS_HISPAS_USER_KEY', '');/*userkey for dev*/
}

define('INHEALTH_API_DEMO', '');
define('INHEALTH_TOKEN_DEMO', '');
define('INHEALTH_API', '');
define('INHEALTH_TOKEN', '');
// define('INHEALTH_TOKEN', 'inh_0b400ac28004bcccb10c71a2e5a9919c');
define('INHEALTH_KODEPROVIDER', '');
// websocket push notification
define('WEBSOCKET_SERVER', ''); # kosong = non-aktif
define('WEBSOCKET_SERVER_API', '');
define('ALLOW_HTTPS_OPEN_WEB_SOCKET', FALSE);

/** BIOS */
define('KEMENKEU_WS_BIOS', '');
define('KEMENKEU_KEY', '');
define('BIOS_URL_WS_ENDGAME', '');
define('BIOS_KEY_WS_ENDGAME', '');
define('BIOS_SATKER_WS_ENDGAME', '');

//pelayanan
define('STATUS_REG_KELUAR', '03');
define('STATUS_RUANG_OPERASI', '4');
define('CARA_BAYAR_ASKES_WAJIB', '03.01.01');
define('KODE_DIAGNOSA_MASUK', '01');
define('STATUS_CARA_LAHIR_NORMAL', '1');
define('KODE_RCK_MENINGGAL', '05');
define('KODE_UNIT_PK', '040301');
define('STAT_INPUT_TIDAK', '0');
define('STAT_INPUT_REG', '1');
define('STAT_INPUT_REG_HASIL', '2');
define('JENIS_DOKTER_PELAKSANA', '1');
define('JENIS_DOKTER_SUPERVISI', '2');
define('TIPE_TIND_OPERATIF', '1');
define('TIPE_TIND_VISITE', '3');
define('TIPE_TIND_ANEST', '11');
define('JAM_REGULER_AWAL', '07.30');
define('JAM_REGULER_AKHIR', '16:00');
define('KELAS_PLY_SEMUA', '00');
define('KELAS_PLY_2', '04');
define('JENIS_BATCH_REGULER', '1');
define('JENIS_BATCH_SUSULAN', '2');
define('JENIS_BATCH_FEE4SRV', '3');
define('JENIS_BATCH_PAKET', '4');
define('KELAS_PLY_VIP', '18');
define('BATCH_ULANG_VERIF', FALSE);
define('STAT_SKOR_NORMAL', '0');
define('STAT_SKOR_JAM_KERJA', '1');
define('STAT_SKOR_LUAR_JAM', '2');
define('STAT_SKOR_24JAM', '3');
define('STAT_SKOR_CITO', '4');
define('STAT_SKOR_VIS0', '5');
define('STAT_SKOR_VIS_LIBUR', '6');
define('STAT_SKOR_VIS1', '7');
define('STAT_SKOR_VIS2', '8');
define('STAT_SKOR_VIS3', '9');
define('STAT_SKOR_FAST', 'A');
define('STAT_SKOR_MOBILE', 'B');
define('STAT_VISITE_NON', '0');
define('STAT_VISITE_1', '1');
define('STAT_VISITE_2', '2');
define('STAT_VISITE_3', '3');
define('STAT_VISITE_LUAR', '4');
define('STAT_VISITE_NON_DALAM', '5');
define('STAT_VISITE_NON_LUAR', '6');
define('POLI_CEK_VERIF_EXPERT', '0407');
define('STAT_CEK_PRESENSI_TIDAK', '0');
define('STAT_CEK_PRESENSI_HADIR', '1');
define('STAT_CEK_PRESENSI_KURANG24', '2');
define('STAT_CEK_PRESENSI_LEBIH24', '3');
define('STAT_VERIF_SKOR_BLM', '0');
define('STAT_VERIF_SKOR_SETUJU', '1');
define('STAT_VERIF_SKOR_TOLAK', '2');
define('JNS_CITO_PRIVILEGE', '2');
define('MSG_JASA_DISKON', 'Insentif jasa tidak diberikan karena ada diskon pelayanan');
define('MAX_TIND_OPERATIF', '3');
define('PLY_CEK_TUBEL', '1');
define('PLY_TUBEL_CEK_JAMKERJA', '1');
define('STAT_PEND_TUBEL', '2');

define('JENIS_POLI_PAGI', '1');
define('JENIS_POLI_SORE', '2');
define('FORM_TIND_DOKTER_OPER', '01');
define('FORM_TIND_DOKTER_ANES', '02');
define('FORM_TIND_DOKTER_RES', '09');
define('FORM_TIND_DOKTER_JAGA', '11');
define('FORM_TIND_DOKTER_UMUM', 'DU');
define('FORM_TIND_PERAWAT', '03');
define('STAT_TIND_BLM', '0');
define('STAT_TIND_REGULER', '1');
define('STAT_TIND_FAST', '2');
define('STAT_TIND_CITO', '3');
define('STAT_TIND_PRIV', '4');
define('STAT_TIND_REM_REG', '1');
define('STAT_TIND_REM_LJK', '2');
define('STAT_TIND_REM_FAST', '3');
define('STAT_TIND_REM_FEE', '4');
define('STAT_TIND_REM_SUS', '5');
define('STAT_TIND_REM_PAKET', '6');
define('STAT_TIND_REM_JKN', '7');
define('STAT_TIND_REM_NONREG', '8');
define('STAT_TIND_REM_NONEKS', '9');
define('STAT_BATCH_ESTIMASI', '0');
define('STAT_BATCH_VERIF', '1');
define('STAT_BATCH_REKAP', '2');
define('UNIT_VIP', '0154');
define('KELAS_JASA_VIP', '1');
define('KELAS_JASA_NONVIP', '2');
define('ASAL_JASA_TARIF', '1');
define('ASAL_JASA_JP', '2');
define('JENIS_JASA_JKN', '1');
define('JENIS_JASA_NONREG', '2');
define('JENIS_JASA_NONEKS', '3');
define('KSM_ANES', '12');
define('KSM_PK', '11');
define('KSM_UMUM', '24');

//Nanank
// define('KODE_UNIT_PERAWAT_TEAM_OPERASI', '0328');
define('KODE_UNIT_PERAWAT_TEAM_OPERASI', '0328|0318|031801|031802|037013');


/*
  |--------------------------------------------------------------------------
  | AKUNTANSI
  |--------------------------------------------------------------------------
  |
  | These modes are used by accounting module.
  |
 */

define("__EPSILON", 0.01);
define("KODE_GROUP_ADMINISTRATOR", 116);

/** Transaksi Akuntasi. Sesuai table REF_JENIS_TRANS_AKT. */
define("__PENERIMAAN_BARANG_SUPPLIER", '01001');
define("__RETUR_BARANG_SUPPLIER", '01002');
define("__PEMBAYARAN_SUPPLIER", '01003');
define("__PENJUALAN_LANGSUNG", '01004');
define("__RETUR_PENJUALAN_LANGSUNG", '01005');
define("__PEMBELIAN_LANGSUNG", '01006');
define("__TRANSAKSI_LANGSUNG", '01007');
define("__TAGIHAN_PEMBAYARAN_PASIEN", '02001');
define("__GROUPING_TAGIHAN_PEMBAYARAN_PASIEN", '020010'); // untuk pengecekan batal grouping di Global_Akt.
define("__VALIDASI_BANK", '02002');
define("__PEMBERIAN_PIUTANG_PERORANGAN", '03001');
define("__PEMBAYARAN_PIUTANG_PERORANGAN_KPKNL", '03002');
define("__PEMBAYARAN_KLAIM_JAMINAN", '03003');
define("__PIUTANG_PNO", '04001');
define("__JURNAL_MANUAL", '99001');
define("__PEMBAYARAN_PNO", '04002');
define("__MUTASI_REKENING", '02003');
define("__GROUPING_PENDAPATAN_PELAYANAN", '02004');
define("__PENGAJUAN_KLAIM_JAMINAN", '03004');
define("__PEMBAYARAN_REKAP_KLAIM_JAMINAN", '03005');
define("__PENGAKUAN_KLAIM_BPJS", '03006');
define("__DEPOSIT_HOMECARE", '02005');
define("__VIRTUAL_ACCOUNT", '02006');


/** Jenis Jurnal. */
define("__JURNAL_TAGIHAN_DAN_PEMBAYARAN_PASIEN", '00001');
define("__JURNAL_PENERIMAAN_BARANG_SUPPLIER", '00002');
define("__JURNAL_RETUR_BARANG_SUPPLIER", '00003');
define("__JURNAL_PEMBAYARAN_SUPPLIER", '00004');
define("__JURNAL_PENJUALAN_LANGSUNG", '00005');
define("__JURNAL_PELAYANAN_OBAT_PASIEN", '00006');
define("__JURNAL_RETUR_PENJUALAN_LANGSUNG", '00007');
define("__JURNAL_PEMBAYARAN_PNO", '00008');
define("__JURNAL_PEMBAYARAN_PIUTANG_PASIEN_DAN_KPKNL", '00009');
define("__JURNAL_VALIDASI_BANK", '00010');
define("__JURNAL_JURNAL_MANUAL", '00011');
define("__JURNAL_PEMBELIAN_LANGSUNG", '00012');
define("__JURNAL_PEMBAYARAN_KLAIM_JAMINAN", '00013');
define("__JURNAL_MUTASI_REKENING", '00014');
define("__JURNAL_GROUPING_PENDAPATAN_PELAYANAN", '00015');
define("__JURNAL_PENGAJUAN_KLAIM_JAMINAN", '00016');
define("__JURNAL_PEMBAYARAN_REKAP_KLAIM_JAMINAN", '00017');
define("__JURNAL_PENGAKUAN_KLAIM_BPJS", '00019');
define("__JURNAL_DEPOSIT_HOMECARE", '00020');
define("__JURNAL_VIRTUAL_ACCOUNT", '00021');



/** Label Jenis Transaksi. */
define("__LABEL_TAGIHAN_DAN_PEMBAYARAN_PASIEN", 'Pendapatan Pelayanan');
define("__LABEL_PENERIMAAN_BARANG_SUPPLIER", 'Penerimaan Barang Supplier');
define("__LABEL_RETUR_BARANG_SUPPLIER", 'Retur Barang Supplier');
define("__LABEL_PEMBAYARAN_SUPPLIER", 'Pembayaran Supplier');
define("__LABEL_PENJUALAN_LANGSUNG", 'Penjualan Langsung');
define("__LABEL_PELAYANAN_OBAT_PASIEN", 'Pelayanan Obat Pasien');
define("__LABEL_RETUR_PENJUALAN_LANGSUNG", 'Retur Penjualan Langsung');
define("__LABEL_PEMBAYARAN_PNO", 'Pembayaran PNO');
define("__LABEL_PEMBAYARAN_PIUTANG_PASIEN_DAN_KPKNL", 'Pembayaran Piutang Pasien');
define("__LABEL_VALIDASI_BANK", 'Validasi Bank');
define("__LABEL_JURNAL_MANUAL", 'Jurnal Manual');
define("__LABEL_PEMBELIAN_LANGSUNG", 'Pembelian Langsung');
define("__LABEL_PEMBAYARAN_KLAIM_JAMINAN", 'Pembayaran Klaim Jaminan');
define("__LABEL_MUTASI_REKENING", 'Mutasi Rekening');
define("__LABEL_GROUPING_PENDAPATAN_PELAYANAN", 'Grouping Pendapatan Pelayanan');
define("__LABEL_PENGALIHAN_UANG_MUKA", 'Pengalihan Uang Muka');
define("__LABEL_PENGAJUAN_KLAIM_JAMINAN", 'Pengajuan Klaim Jaminan');
define("__LABEL_PEMBAYARAN_REKAP_KLAIM_JAMINAN", 'Pembayaran Rekap Klaim Jaminan');
define("__LABEL_PENGAKUAN_KLAIM_BPJS", 'Pengakuan Klaim BPJS');
define("__LABEL_DEPOSIT_HOMECARE", 'Deposit Homecare');
define("__LABEL_VIRTUAL_ACCOUNT", 'Virtual Account');

/** Label Jenis Jurnal. */
define("__LABEL_JURNAL_TAGIHAN_DAN_PEMBAYARAN_PASIEN", 'Jurnal Pendapatan Pelayanan');
define("__LABEL_JURNAL_PENERIMAAN_BARANG_SUPPLIER", 'Jurnal Penerimaan Barang Supplier');
define("__LABEL_JURNAL_RETUR_BARANG_SUPPLIER", 'Jurnal Retur Barang Supplier');
define("__LABEL_JURNAL_PEMBAYARAN_SUPPLIER", 'Jurnal Pembayaran Supplier');
define("__LABEL_JURNAL_PENJUALAN_LANGSUNG", 'Jurnal Penjualan Langsung');
define("__LABEL_JURNAL_PELAYANAN_OBAT_PASIEN", 'Jurnal Pelayanan Obat Pasien');
define("__LABEL_JURNAL_RETUR_PENJUALAN_LANGSUNG", 'Jurnal Retur Penjualan Langsung');
define("__LABEL_JURNAL_PEMBAYARAN_PNO", 'Jurnal Pembayaran PNO');
define("__LABEL_JURNAL_PEMBAYARAN_PIUTANG_PASIEN_DAN_KPKNL", 'Jurnal Pembayaran Piutang Pasien');
define("__LABEL_JURNAL_VALIDASI_BANK", 'Jurnal Validasi Bank');
define("__LABEL_JURNAL_JURNAL_MANUAL", 'Jurnal Manual');
define("__LABEL_JURNAL_PEMBELIAN_LANGSUNG", 'Jurnal Pembelian Langsung');
define("__LABEL_JURNAL_PEMBAYARAN_KLAIM_JAMINAN", 'Jurnal Pembayaran Klaim Jaminan');
define("__LABEL_JURNAL_MUTASI_REKENING", 'Jurnal Mutasi Rekening');
define("__LABEL_JURNAL_GROUPING_PENDAPATAN_PELAYANAN", 'Jurnal Grouping Pendapatan Pelayanan');
define("__LABEL_JURNAL_PENGAJUAN_KLAIM_JAMINAN", 'Jurnal Pengajuan Klaim Jaminan');
define("__LABEL_JURNAL_PEMBAYARAN_REKAP_KLAIM_JAMINAN", 'Jurnal Pembayaran Rekap Klaim Jaminan');
define("__LABEL_JURNAL_PENGAKUAN_KLAIM_BPJS", 'Jurnal Pengakuan Klaim BPJS');
define("__LABEL_JURNAL_DEPOSIT_HOMECARE", 'Jurnal Deposit Homecare');
define("__LABEL_JURNAL_VIRTUAL_ACCOUNT", 'Jurnal Virtual Account');

/** Status History Jurnal. */
define("__TRANS_HISTORY_ADD_JURNAL", '0');
define("__TRANS_HISTORY_UPDATE_JURNAL", '1');
define("__TRANS_HISTORY_DELETE_JURNAL", '2');
define("__TRANS_HISTORY_POSTING", '3');
define("__TRANS_HISTORY_BATAL_POST", '4');

/** Jenis Tambah Kurang. */
define("__TARIF", '0');
define("__JAMINAN", '1');
define("__SUBSIDI_FASILITAS", '2');
define("__SUBSIDI_JAMINAN", '3');
define("__DISKON", '4');
define("__KERINGANAN", '5');
define("__PIUTANG", '6');
define("__COST_SHARING", '7');
define("__TUSLAH", '8');
define("__PPN", '9');
define("__PENOLAKAN_KLAIM", '10');
define("__BEA_ADMINISTRASI", '11');
define("__PAJAK", '12');
define("__PENDAPATAN_LAIN_LAIN", '13');
define("__HPP_OBAT", '14');
define("__HPP_OBAT_BHP", '15');
define("__PEMBULATAN_PEMBAYARAN", '16');

/** Kategori Pelayanan. */
define("__SEMUA",'0');
define("__TINDAKAN",'1');
define("__AKOMODASI",'2');
define("__OBAT",'3');
define("__LABU_DARAH",'4');
define("__GAS_MEDIS",'5');
define("__AMBULANCE",'6');
define("__TELEPON",'7');
define("__LAUNDRY",'8');
define("__KARTU",'9');
define("__PENDAFTARAN",'10');
define("__ADMINISTRASI",'11');
define("__PEMBULATAN",'12');

/** Jenis Pembayaran. */
define("__JENIS_BAYAR_UANG_MUKA",'1');
define("__JENIS_BAYAR_PELUNASAN",'2');
define("__JENIS_RETUR_UANG_MUKA",'3');
define("__JENIS_PIUTANG_PEMBAYARAN",'4');
define("__JENIS_BAYAR_UANG_MUKA_DARI_UBAH_PELUNASAN",'5');

/** Jenis Transaksi Farmasi. */
define("__FARMASI_PENJUALAN_LANGSUNG",'01');
define("__FARMASI_PELAYANAN_OBAT_PASIEN",'02');
define("__FARMASI_RESEP_OBAT",'03');
define("__FARMASI_PEMESANAN_BARANG_SPK",'04');
define("__FARMASI_PEMESANAN_BARANG_UYHD",'05');
define("__FARMASI_PEMESANAN_BARANG_KONSINYASI",'06');
define("__FARMASI_RETUR_PENJUALAN",'07');
define("__FARMASI_PENERIMAAN_BARANG_SPK",'08');
define("__FARMASI_PENERIMAAN_BARANG_UYHD",'09');
define("__FARMASI_PENERIMAAN_BARANG_KONSINYASI",'10');
define("__FARMASI_PENERIMAAN_BARANG_BANTUAN",'11');
define("__FARMASI_PENERIMAAN_BARANG_KLB",'12');
define("__FARMASI_PERMINTAAN_BARANG_FLOOR_STOCK",'13');
define("__FARMASI_PERMINTAAN_BARANG_KE_INSTALASI_FARMASI_SATELIT",'14');
define("__FARMASI_PENGELUARAN_BARANG_MEDIS",'15');
define("__FARMASI_PENERIMAAN_DISTRIBUSI_BARANG_MEDIS",'16');
define("__FARMASI_PENGELUARAN_BARANG_PRODUKSI",'17');
define("__FARMASI_PENERIMAAN_BARANG_PRODUKSI",'18');
define("__FARMASI_PENGELUARAN_KE_UNIT_RS_FLOOR_STOCK",'20');
define("__FARMASI_PENGELUARAN_BARANG_RUSAK",'21');
define("__FARMASI_PENCATATAN_BARANG_HILANG",'22');
define("__FARMASI_PENGELUARAN_BARANG_UNTUK_OPLOS_OBAT",'23');
define("__FARMASI_PENCATATAN_TIDAK_TERTAGIH_PASIEN_PULANG",'24');
define("__FARMASI_PENERIMAAN_SISA_RESIDU",'25');
define("__FARMASI_MONITORING_PELAYANAN_OBAT",'26');
define("__FARMASI_REKAP_FAKTUR",'27');
define("__FARMASI_PEMESANAN_BARANG_GUDANG_SUPPLIER",'28');
define("__FARMASI_PENERIMAAN_BARANG_GUDANG_SUPPLIER",'29');
define("__FARMASI_PENGELUARAN_EKSTERNAL",'30');
define("__FARMASI_PENERIMAAN_EKSTERNAL",'31');
define("__FARMASI_RETUR_BEBAS",'32');
define("__FARMASI_RETUR_SUPPLIER",'33');
define("__FARMASI_PEMBELIAN_LANGSUNG",'34');
define("__FARMASI_OBAT_SITOTASTIKA",'35');
define("__FARMASI_PENERIMAAN_BARANG_BONUS",'36');
define("__FARMASI_RETUR_GUDANG",'37');
define("__FARMASI_TERIMA_RETUR_GUDANG",'38');

/** Jenis Barang Medis Farmasi. */
define("__JENIS_BRG_ALAT_KESEHATAN",'AT');
define("__JENIS_BRG_BAHAN_BAKU",'BB');
define("__JENIS_BRG_OBAT",'OB');
define("__JENIS_BRG_BANTUAN",'BT');

/** Jenis Cara Bayar. */
define("__CARA_BAYAR_UMUM",'01.01.01');
define("__PARENT_CARA_BAYAR_UMUM",'01');
define("__PARENT_CARA_BAYAR_JKN",'04');
define("__PARENT_CARA_BAYAR_IKS",'05');

/** Report. */
define("__REPORT_LABA_RUGI",'00001');
define("__REPORT_NERACA",'00002');
define("__REPORT_ARUS_KAS",'00003');
define("__REPORT_RASIO",'00004');
define("__REPORT_RASIO_DETAIL",'00005');
define("__REPORT_PERUBAHAN_EKUITAS",'00006');
define("__REPORT_CALK",'00007'); // Catatan Atas Laporan Keuangan.
define("__REPORT_REKAP_KONTRIBUSI_PENERIMAAN",'00008');
define("__REPORT_PENERIMAAN_PER_BANK",'00009');
define("__REPORT_KONTRIBUSI_PENERIMAAN",'00010');
define("__REPORT_KELUAR_MASUK_UANG_MUKA",'00011');
define("__REPORT_PIUTANG_PERUSAHAAN",'00012');
define("__REPORT_REKAP_FAKTUR_BELUM_VOUCHER",'00013');

/** Jenis Saldo Normal. */
define("__SALDO_NORMAL_DEBET",'D');
define("__SALDO_NORMAL_KREDIT",'K');

/** Posisi Saldo. */
define("__POSISI_DEBET",'D');
define("__POSISI_KREDIT",'K');

/** Tipe Laporan. */
define("__TIPE_REPORT_KEUANGAN",'1');
define("__TIPE_REPORT_AKUNTANSI",'2');

/** Periode Laporan. */
define("__PERIODE_HARIAN",'1');
define("__PERIODE_BULANAN",'2');
define("__PERIODE_TRIWULAN",'3');
define("__PERIODE_SEMESTER",'4');
define("__PERIODE_TAHUNAN",'5');

/** Field Formating Laporan. */
define("__TEXT_JUDUL",'1');
define("__TEXT_KALKULASI",'2');
define("__TEXT_BARIS_KOSONG",'3');
define("__TEXT_KOMPONEN_COA",'4');
define("__TEXT_DATA",'5');

/** Jenis Mapping Kas & Bank. */
define("__MAPPING_KAS", '1');
define("__MAPPING_BANK", '2');
define("__MAPPING_UANG_MUKA_KAS", '3');
define("__MAPPING_UANG_MUKA_KAS_PEMBALIK", '4');
define("__MAPPING_KAS_RETUR", '5');
define("__MAPPING_REKENING", '6');
define("__MAPPING_REKENING_PEMBALIK", '7');

/** Tipe Laporan. */
define("__GROUP_UMUM",'1');
define("__GROUP_JAMINAN",'2');
define("__GROUP_FASILITAS",'3');

/** Tipe Process Jurnal. */
define("__MANUAL_PROCESS",'0');
define("__BATCH_PROCESS",'1');

/** Jenis Validasi Bank. */
define("__VALIDASI_TAGIHAN_DAN_PEMBAYARAN_PASIEN", '1');
define("__VALIDASI_PENERIMAAN_BARANG_SUPPLIER", '2');
define("__VALIDASI_RETUR_BARANG_SUPPLIER", '3');
define("__VALIDASI_PEMBAYARAN_SUPPLIER", '4');
define("__VALIDASI_PENJUALAN_LANGSUNG", '5');
define("__VALIDASI_PELAYANAN_OBAT_PASIEN", '6');
define("__VALIDASI_RETUR_PENJUALAN_LANGSUNG", '7');
define("__VALIDASI_PEMBAYARAN_PNO", '8');
define("__VALIDASI_PEMBAYARAN_PIUTANG_PASIEN_DAN_KPKNL", '9');
define("__VALIDASI_VALIDASI_BANK", '10');
define("__VALIDASI_JURNAL_MANUAL", '11');
define("__VALIDASI_PEMBELIAN_LANGSUNG", '12');
define("__VALIDASI_PEMBAYARAN_KLAIM_JAMINAN", '13');
define("__VALIDASI_PENGALIHAN_UANG_MUKA", '14');
define("__VALIDASI_PENGAKUAN_KLAIM_BPJS", '15');
define("__VALIDASI_DEPOSIT_HOMECARE", '16');

/** Jenis Virtual Account. */
define("__JENIS_VA_PIUTANG_PASIEN", '00');
define("__JENIS_VA_PIUTANG_PERUSAHAAN", '01');
define("__JENIS_VA_DIKLAT", '02');
define("__JENIS_VA_TAGIHAN_LISTRIK", '03');
define("__JENIS_VA_PIUTANG_PEGAWAI", '04');
define("__JENIS_VA_PENERIMAAN_LAINNYA", '05');
define("__JENIS_VA_DIKLIT", '06');
define("__JENIS_VA_TELEMEDICINE", '07');
define("__JENIS_VA_KATERING_ONLINE", '08');
define("__JENIS_VA_RESERVASI_ONLINE", '09');
define("__JENIS_VA_TAGIHAN_PASIEN", '10');


/** Jenis Pembayaran Piutang. */
define("__CICILAN_PIUTANG",'1');
define("__PELUNASAN_PIUTANG",'2');
define("__PEMBEBASAN_PIUTANG",'3');

/** Jenis Pembayaran Klaim Jaminan. */
define("__CICILAN_KLAIM",'0');
define("__PELUNASAN_KLAIM",'1');
define("__PEMBEBASAN_KLAIM",'2');

/** Tipe Pembayaran. */
define("__TUNAI",'1');
define("__NON_TUNAI",'2');
define("__TRANSFER",'3');

/** Jenis Kelas Jaminan. */
define("__JAMINAN_TURUN_KELAS",-1);
define("__JAMINAN_SESUAI_HAK_KELAS",0);
define("__JAMINAN_NAIK_KELAS",1);

define("__BANK_MANDIRI",'01');
define("__BANK_BRI",'02');
define("__BANK_BNI",'03');
define("__BANK_BCA",'04');
define("__BANK_BUKOPIN",'05');
define("__BANK_BPD",'06');
define("__BANK_NIAGA",'07');
define("__BANK_BTN",'18');

define("__AKUN_BANK_MANDIRI",'1101020101');
define("__AKUN_BANK_BRI",'1101020107');
define("__AKUN_BANK_BNI",'1101020102');
define("__AKUN_BANK_BCA",'1101020106');
define("__AKUN_BANK_BUKOPIN",'1101020103');
define("__AKUN_BANK_BPD",'1101020105');
define("__AKUN_BANK_NIAGA",'1101020104');
define("__AKUN_BANK_BTN",'1101020108');

define("__AKUN_UTANG_KPKNL",'2106050000');
define("__AKUN_PIUTANG_PASIEN_UMUM",'1103010000');

/** Jenis Jurnal Klaim Jaminan. */
define("__JENIS_JURNAL_KLAIM_PENGAJUAN",'1');
define("__JENIS_JURNAL_KLAIM_PEMBAYARAN",'2');

/** Status Klaim Jaminan. */
define("__STATUS_BELUM_KLAIM",'0');
define("__STATUS_SUDAH_KLAIM",'1');
define("__STATUS_SUSULAN_KLAIM",'2');

/** Jenis Pajak. */
define("__KODE_PAJAK_PPN",'01');
define("__KODE_PAJAK_PPN11",'07');
define("__KODE_PAJAK_PPN12",'08');
define("__KODE_PAJAK_PPH22",'03');
define("__KODE_PAJAK_PPH23",'05');
define("__KODE_PAJAK_PPH_PASAL_4_AYAT_2",'06');

/** Label Jenis Pajak. */
define("__LABEL_PAJAK_PPN",'PPN');
define("__LABEL_PAJAK_PPN11",'PPN 11');
define("__LABEL_PAJAK_PPH22",'PPH 22');
define("__LABEL_PAJAK_PPH23",'PPH 23');
define("__LABEL_PAJAK_PPH_PASAL_4_AYAT_2",'PPH Psl 4 Ayat 2');

define("__VALUE_PAJAK_DEFAULT", 10);
define("__VALUE_PAJAK_PPN", 10);
define("__VALUE_PAJAK_PPN11", 11);
define("__VALUE_PAJAK_PPH22", 1.5);
define("__VALUE_PAJAK_PPH23", 2);

define("__SPK_NON_FARMASI", '1');
define("__SPK_FARMASI", '2');
define("__SPK_NON_BARANG", '3');

/** Label Status Syarat. */
define("__STATUS_SYARAT_BELUM_ADA", '0');
define("__STATUS_SYARAT_REVISI", '1');
define("__STATUS_SYARAT_KURANG_TANDATANGAN", '2');
define("__STATUS_SYARAT_KURANG_STEMPEL", '3');
define("__STATUS_SYARAT_LENGKAP", '4');
define("__STATUS_SYARAT_TIDAK_PERLU", '5');
define("__STATUS_SYARAT_DOKUMEN_KURANG", '6');

/** Label Jenis Dokumen. */
define("__DOKUMEN_APBN", '01');
define("__DOKUMEN_PNBP", '02');

/** Label Jenis Pelayanan. */
define("__JENIS_PELAYANAN_IRJ", '01');
define("__JENIS_PELAYANAN_IRNA", '02');
define("__JENIS_PELAYANAN_IGD", '03');
define("__JENIS_PELAYANAN_PENUNJANG", '04');
define("__JENIS_PELAYANAN_HOMECARE", '05');

/* SISRUTE */
define('SISRUTE_WS', '');
define('SISRUTE_WS_DEMO', '');
define('SISRUTE_USER', '@rujukan.web.id');
define('SISRUTE_PASS', '');
define('SISRUTE_USER_APP', 'resume.android');
define('SISRUTE_PASS_APP', '');

/* digital signature */
define('WS_DIGITAL_SIGNATURE', '');

define('WS_SIGN_KEMKES_URL_SIMETRIS', '');
define('WS_SIGN_KEMKES_USER_SIMETRIS', '');
define('WS_SIGN_KEMKES_PASSWORD_SIMETRIS', '');

define('WS_SIGN_KEMKES_URL_DIGISIGN', '');
define('WS_SIGN_KEMKES_USER_DIGISIGN', '');
define('WS_SIGN_KEMKES_PASSWORD_DIGISIGN', '');

define('WS_SIGN_KEMKES_URL_EFS', '');
define('WS_SIGN_KEMKES_USER_EFS', '');
define('WS_SIGN_KEMKES_PASSWORD_EFS', '');


/* SIRS */
define('SIRS_USER', '');
define('SIRS_PASS', '');
define('SIRS_PASS_V3', '');

define('SIRS_URL_V3', '');

/* REF_FORMASI_TINDAKAN */
define("RFTIND_KODE_OPERATOR", '01');
define("RFTIND_KODE_ANESTESI", '02');
define("RFTIND_KODE_RESIDEN", '09');
define("RFTIND_KODE_PERAWAT", '03');
define("RFTIND_KODE_PERAWAT_OPR", '13');
define("RFTIND_KODE_PERAWAT_ANS", '14');
define("RFTIND_KODE_PERAWAT_SIRKULER", '21');
define("RFTIND_KODE_PERAWAT_PERFUSIONIS", '22');
define("RFTIND_KODE_PERAWAT_RR", '23');
define("RFTIND_KODE_TERAPIS", '27');

/* REF_TEMPLATE_EMR_DOKTER */
define('RTED_KODE_ALASAN_RAWAT', '01');
define('RTED_KODE_KELUHAN_UTAMA', '02');
define('RTED_KODE_RIWAYAT_SAKIT', '03');

/*REF_CARA_RESERVASI*/
define('RCR_KODE_INTERNAL', '03');

/*REF_KODE_KUNJ_BERULANG*/
define('RKKBER_KODE_KTRL_LANJUTAN', '1');
define('RKKBER_KODE_TINDAKAN', '10');
define('RKKBER_KODE_HEMODIALISA', '14');
define('RKKBER_KODE_RADIOTERAPI', '12');
define('RKKBER_KODE_KEMO_DEWASA', '2');
define('RKKBER_KODE_KEMO_ANAK', '4');
define('RKKBER_KODE_KEMO', '2,4');
define('RKKBER_KODE_OPERASI', '8');
define('RKKBER_KODE_CATHLAB', '9');
define('RKKBER_KODE_TRANSFUSI', '25');
define('RKKBER_KODE_ENDOSCOPY', '32');
define('RKKBER_KODE_RADIODIAGNOSTIK', '33');

define('RKKBER_KODE_REHAB_MEDIK', '36');
// // define('RKKBER_KODE_REHAB_MEDIK', '35');

/* MST_RUANG */
define('MSR_KODE_IBS', '0401');
define('MSR_KODE_OKA', '0415');
define('MSR_KODE_OKA_PJT', '0421');
define('MSR_KODE_MATERNAL_DEWASA', array('020802', '020803', '020805'));
define('MSR_KODE_NEONATUS', array('021001', '021003'));

/* REF_CARA_MASUK */
define('RCM_KODE_KEPENTINGAN_MEDIS', '12');
define('RCM_KODE_GCU_MOBILE', '16');
define('RCM_KODE_DATANG_SENDIRI', '01');
define('RCM_KODE_RS_NON_PEMERINTAH', '09');

/* REF_PROSEDUR_MASUK */
define('RPM_KODE_MELALUI_IRNA', '04');
define('RPM_KODE_MELALUI_IRJ', '02');
define('RPM_KODE_LANGSUNG', '01');

/* MST_UNIT_INSTALASI */
define('MINS_KODE_IBS_JALAN', '014701');
define('MINS_KODE_POLI24', '030201');
define('MINS_KODE_GCU', '010901');
define('MINS_KODE_IGD', '041102');
define('MINS_KODE_HD', '014301');
define('MINS_KODE_KANKER_TERPADU', '012801');
define('MINS_KODE_PREOP', '015101');
define('MINS_KODE_REHAB_MEDIK', '0144');
define('MINS_KODE_REHAB_MEDIK_6', '014401');
define('MINS_KODE_KESEHATAN_ANAK', '013201');
define('MINS_KODE_PICU', '021001');

/* MST_UNIT */
define('MSU_INSTALASI_REHAB_MEDIK', '0320');
define('MSU_KSM_REHAB_MEDIK', '0346');


define('RKK_KODE_SEMBUH', '01'); // 01	Sembuh
define('RKK_KODE_BELUM_SEMBUH', '02'); // 02	Belum Sembuh 
define('RKK_KODE_MENINGGAL_KRG_48', '03'); //Meninggal < 48 Jam
define('RKK_KODE_MENINGGAL_LBH_48', '04'); //Meninggal >= 48 Jam
define('RKK_KODE_MEMBAIK', '05'); // 05	Membaik
define('RKK_KODE_KEMBALI_HASIL', '06'); // 06	Kembali Hasil
define('RKK_KODE_SEHAT', '07'); // 07	Sehat
define('RKK_KODE_CEK_LAB_RADIOLOGI', '08'); 
define('RKK_KODE_SELESAI', '09');

/*REF_RENCANA_TIND_KUNJ_ULANG*/ 
define('RCTKU_KODE_EVALUASI_TERAPI', '37');
define('REF_JNS_TIND_RS_JDW_RJTRST_KOD_EVALUASI_TERAPI', '72');
define('REF_KEGIATAN_REHAB_MEDIK_EVALUASI_TERAPI', '41');

define('MAXIMAL_TINDAKAN_REHAM_MEDIK_PER_BULAN', 9);
 
/* MST_MODUL */
define('MM_MODULID_EMR', '1202');

/* REF_TRANSAKSI_EMR */
define('RTE_KODE_RESUME_MEDIS', '29');
define('MPAS_NOTELP', '081332111593');
define('RTE_KODE_PERIKSA_AWAL', '1');
define('RTE_KODE_SUBYEKTIF', '2');
define('RTE_KODE_ASESSMENT_COVID', '38');
define('RTE_KODE_OFTALMOLOGIS', '40');
define('RTE_KODE_SURAT_KEMATIAN', '35');
define('RTE_KODE_STATUS_NUTRISI', '58');
define('RTE_KODE_OBYEKTIF', '3');
define('RTE_EDUKASI_PASIEN', '21');

/* REF_JENIS_DIAGNOSA */
define('RJDIAG_KODE_KEMATIAN', '35');
define('RJDIAG_KODE_NAMA_KEMATIAN', 'Diagnosa Penyebab Kematian Langsung (1a)');
define('RJDIAG_KODE_MASUK', '01');

/* MST_PPKRS */
define('MPPKRS_KODE', '1202R001');
define('MPPKRS_NAMA', 'RSUP.DR.SARDJITO');
define('MINS_KODE_EDELWEIS', '010401');
define('MPI_KATEGORI_IMUNISASI_COVID19', '3');

/* REF_CARA_KELUAR */
define('RCK_KODE_RUJUK_PULANG_KONTROL', '01');
define('RCK_KODE_RUJUK_RANAP', '02');
define('RCK_KODE_RUJUK_MENINGGAL', '05');
define('RCK_KODE_RUJUK_RS_ASAL', '09');
define('RCK_KODE_RUJUK_PENUNJANG', '11');
define('RCK_KODE_RUJUK_PULANG', '13');
define('RCK_KODE_KEMBALI_IRNA', '15');

/* SETTING APLIKASI */
define('IS_KOP_SURAT', '1');
define('IS_ASKEP_RANAP', TRUE);
define('IS_START_ABSEN', '11-03-2019');
define('IS_PRESENSI_DOKTER', FALSE);
define('IP_SERVER_ABS', '10.1.1.99');
define('PORT_SERVER_ABS', '8000');
define('IS_SMS_GATEWAY', '1');
define('ENABLE_SERVICE_WORKER', FALSE);
define('WEBHOOK_SEND_WA_URL', '');
define('_ENABLE_WA', FALSE); // BOOLEAN 
define('TESTING_WA', FALSE); // BOOLEAN for developer only untuk mengetes WA silahkan set TRUE
define('MRS_NICK_NAME', 'RSDS'); /*RSDS, RSCH*/
define('SFSSERV_NAMA_FUNGSI_SCAN_BERKAS_RM', 'upload_scan_berkas_rm'); 
define('SFSSERV_NAMA_FUNGSI_SCAN_RADIOTHERAPHY', 'upload_scan_berkas_radiotherapy_test'); 
define('SFSSERV_NAMA_FUNGSI_DOCUMENT_BRACHY', 'upload_dokumen_brachy'); 
define('WEBSERVER_IPS', array(
	// 'simrs7.local',
	'10.100.254.153',
	'10.100.254.80',
	'10.100.254.81',
	'10.100.254.82',
	'10.100.254.83',
	'10.100.254.84',
	'10.100.254.85',
	'10.100.254.86',
	'10.100.254.87',
	'10.100.254.88',
	'10.100.254.89',
	'10.100.254.180',
	'10.100.254.181',
	'10.100.254.182',
	'10.100.254.183',
	'10.100.254.184',
	'10.100.254.185',
	'10.100.254.92',
	'10.100.254.93',
	'10.100.254.94',
	'10.100.254.95',
	'10.100.254.190',
	'10.100.254.191',
	'10.100.254.192',
	'10.100.254.193',
	'10.100.254.19',
	'10.100.254.142',
));
define('WEBSERVER_ASIMETRIS', array(
	'10.100.254.19',
	'10.100.254.142',
));
define('ENABLE_KALENDER_NASIONAL', TRUE); // BOOLEAN untuk menampilkan kalender nasional
define('ENABLE_CHAT_SUPPORT', 'simrs7.local'); // FALSE|TRUE|<nama_domain> untuk mengaktidkan fitur chat support mibew bisa untuk semua domain, atau domain tertentu saja

define('MIN_DAY_WO_OPERASI', '1');
define('SETTING_DB_LAPORAN', 'config'); // database|config, jika database akan mengambil dari SET_OTHER_SERVER_DB, jika config, akan mengambil dari config/database.php
define('ACTIVITY_LOG', FALSE); // mencatat aktivitas user tertentu dalam menggunakan aplikasi
define('ACTIVITY_LOG_USERS', array()); // id user yang akan dicatat aktivitasnya
define('ACTIVITY_LOG_CLIENT', FALSE); // mencatat aktivitas DOM
define('ACTIVITY_LOG_DB', FALSE); // mencatat aktivitas sistem ke activity log
define('ACTIVITY_LOG_DB_ACTIONS_FORCED', array(
	'simpan emr cppt',
	'simpan emr gambar',
	'auto cetak eresep tracer',
)); // mencatat aktivitas sistem ke activity log hanya untuk aksi tertentu saja, akan berlaku jika ACTIVITY_LOG_DB == FALSE, isi dalam lowercase
define('SESSION_UNLOCK_ON_AJAX_MODUL_PREFIX', array('LAPORAN','MONITORING')); // session lock otomatis reset saat terjadi ajax call untuk modul dengan prefik terdefinisi
define('SESSION_UNLOCK_ON_AJAX_MODUL_ID', array()); // session lock otomatis reset saat terjadi ajax call untuk modul id terdefinisi
define('ENABLE_MAINTENANCE_MESSAGE', FALSE); // menampilkan mode maintenance di halaman error, setingan $db['maintenance'] mysql harus valid

define("__DISPOSISI_PELUNASAN_JADI_UANG_MUKA", '1');

/** Label Status Dokumen Bukti Utang. */
define("__STATUS_DOKUMEN_ASLI", '1');
define("__STATUS_DOKUMEN_FOTOKOPI", '2');
define("__STATUS_DOKUMEN_SALINAN_RESMI", '3');

/** Jenis Data. */
define("__DATA_DRAFT", '0');
define("__DATA_VERIFIED", '1');


/*
  |--------------------------------------------------------------------------
  | REGISTRASI
  |--------------------------------------------------------------------------
  |
  | These modes are used by Registration module.
  |
 */
define("__KODE_CARA_BAYAR_JKN", '04.06');
define("__KODE_CARA_BAYAR_JKN_PBI", '04.06.01');
define("__KODE_CARA_BAYAR_JKN_NON_PBI", '04.06.02');
define("__KODE_CARA_BAYAR_INHEALTH", '05.86');
define("__KODE_CARA_BAYAR_INHEALTH_COB", '05.86.01');
define("__KODE_CARA_BAYAR_INHEALTH_INDEMNITY", '05.86.02');
define("__KODE_CARA_BAYAR_KLB", '06.22');

define("__IS_BRIDGING_INHEALTH_COB", FALSE); //kode INHEALTH COB ada diatas

/** Status Reservasi. */
define("__RESERVASI", '0');
define("__VERIFIKASI", '1');
define("__REGISTRASI", '2');
define("__REGISTRASI_TANPA_RESERVASI", '3');
define("__RELEASE_RESERVASI", '4'); // Status Hapus Reg Tanpa Reservasi
define("__PASIEN_BARU", '5');
define("__RUJUKAN_BATAL", '6');
define("__NON_AKTIF_RESERVASI", '7'); // Status Non Aktif Reservasi.
define("__BATAL_RESERVASI", '9');

// Cara Reservasi
define("__CARA_RESERVASI_TELEPON", '01');
define("__CARA_RESERVASI_RS_LAIN", '02');
define("__CARA_RESERVASI_RUJUKAN_INTERNAL", '03');
define("__CARA_RESERVASI_ONLINE", '04');
define("__CARA_RESERVASI_SMS", '05');
define("__CARA_RESERVASI_WA", '06');
define("__CARA_RESERVASI_MOBILE_JKN", '07');

// Jenis Tindakan (Reservasi Jenis Tindakan)
define("__JENIS_TINDAKAN_TINDAKAN", '1');
define("__JENIS_TINDAKAN_OPERASI", '2');
define("__JENIS_TINDAKAN_KONTROL", '3');

// Kode Jenis Tindakan (Reservasi Jenis Tindakan)
define("__KODE_TINDAKAN_OPERASI", '03');
define("__KODE_TINDAKAN_KONTROL", '06');


// Group Jurnal 
define("__GROUP_JURNAL_PENDAPATAN_PELAYANAN", '01');
define("__GROUP_JURNAL_KLAIM", '02');
define("__GROUP_JURNAL_SUPPLIER", '03');
define("__GROUP_JURNAL_UNIT_COST", '04');
define("__GROUP_JURNAL_MUTASI", '05');
define("__GROUP_JURNAL_PAJAK", '06');
define("__GROUP_JURNAL_BKU", '07');
define("__GROUP_JURNAL_NON_OPERASIONAL", '08');
define("ENABLE_TEKON_VERIF_RESERVASI", TRUE);
define("KODE_JENIS_PST_JKN_PBI", array('21'));

/*
  |--------------------------------------------------------------------------
  | REKAM MEDIS
  |--------------------------------------------------------------------------
  |
  | These modes are used by REKAM MEDIS module.
  |
 */
// Kode Stsu by INASIS
define("__STATUS_KLAIM_BARU", '00');
define("__STATUS_KLAIM_TERIMA_CBG", '10');
define("__STATUS_KLAIM_LAYAK", '21');
define("__STATUS_KLAIM_TIDAK_LAYAK", '22');
define("__STATUS_KLAIM_PENDING", '23');
define("__STATUS_KLAIM_TERVERIFIKASI", '30');
define("__STATUS_KLAIM_PROSES_CABANG", '40');
define("__STATUS_KLAIM_DATA_TIDAK_ADA", '99');
define("__STATUS_KLAIM_GAGAL_PURIF", '98');

// Kode Purifikasi by Simetris
define('KODE_STATUS_PURIF_LAYAK', '01');
define('KODE_STATUS_PURIF_TIDAK_LAYAK', '02');
define('KODE_STATUS_PURIF_PENDING', '03');
define('KODE_STATUS_PURIF_DISPUTE', '04');
define('KODE_STATUS_PURIF_DATA_TIDAK_ADA', '05');
define('KODE_STATUS_PURIF_GAGAL_PURIFIKASI', '06');
define('KODE_STATUS_PURIF_LAIN_LAIN', '07');
define('KODE_STATUS_PURIF_BELUM_PROSES', '99');

// REKAM MEDIS
define('DIRECT_IP_ACCESS', ''); // Isi dengan alamat HaProxy
define('KODE_MAP_PEMERIKSAAN_PRODUK_TANPA_PERIKSA', '4');
define('KODE_SETTING_FILE_SERVER_KLAIM', '54');
define('KODE_SETTING_FILE_UPLOAD_VERIF_BERKAS_KLAIM', '161');
define('KODE_SETTING_FILE_BERKAS_KLAIM_IKS', '163');
define('NAMA_SETTING_FILE_SERVER_KLAIM', 'medrec_id_setting_upload_klaim');
define('KODE_BERKAS_GABUNG', '99');
define('HIERARKI_FILE_KLAIM', '2'); // 1: gabung, 2: detail
define('SLRM_ICD10', '01');
define('SLRM_ICD9', '02');
define('SLRM_MORFOLOGI', '06');
define('SLRM_ANAMNESES', '08');
define("MSU_KODE_ICM", "('1708')");

/*
  |--------------------------------------------------------------------------
  | UPTD
  |--------------------------------------------------------------------------
  |
  | These modes are used by UPTD module.
  |
 */


// UPTD
define("MSU_KODE_UPTD", "('0359','036507','03650701','0365070101','0365070102','0350')");
define("MINS_KODE_UPTD", "('040501')");
define('STAT_VERIF_LABU_WO', '0');
define('STAT_VERIF_LABU_PROC', '1');
define('STAT_VERIF_LABU_TOLAK', '2');
define('STAT_VERIF_LABU_SELESAI', '3');
define('HASIL_PROSES', '0');
define('HASIL_COMP', '1');
define('HASIL_INCOMP', '2');
define('STATUS_LABU_DIST', '3');
define('LOKASI_LABU_DIST', '5');
define('JENIS_TRANSAKSI_LABU_DARAH', '15');
define('JENIS_TRANSAKSI_PENGOLAHAN_KE_PR', '20');
define('JENIS_TRANSAKSI_PRODUCT_RELEASE', '21');
define('JENIS_DARAH_WB', '0');
define('JENIS_KANTONG_DARAH_SINGLE', '001');
define('INTERVAL_HARI_DONOR', '60');
define('INTERVAL_HARI_DONOR_APHERESIS', '14');
define('MODUL_ID_DONOR_DARAH_ONLINE', '4922');
define('TAB_UTAMA_DONOR_DARAH_ONLINE', '00063');
define('LIST_PEMERIKSAAN_WO_LABU_DARAH', array(1 => 'Coombtest', 2 => 'Pemeriksaan Rhesus', 3 => 'Titip Sampel'));
define('BATAS_MIN_UJI_IMLTD', '0.8');
define("DEFAULT_KODE_DOKTER_UPTD","1529");
define('KODE_JENIS_DONOR_APHERESIS', '3');

//TRANSFER PASIEN
define('TAB_TRANSFER_PASIEN', '00065');

/*
  |--------------------------------------------------------------------------
  | GROUP ANTRIAN SAMPLE PATOLOGI KLINIK UNTUK DRAGABLE TOMBOL ANTRIAN B
  |--------------------------------------------------------------------------
 */
define('_GROUP_ANTRIAN_SAMPLE', '601');
define('_IP_GROUP_ANTRIAN_SAMPLE', '');


/*
  |--------------------------------------------------------------------------
  | EMR
  |--------------------------------------------------------------------------
 */
define('KODE_CETAK_BUKTI_EMR_WO', '');
define('ADM_EMR_PASS', '');
define('SWITCH_FORM_OPTION', false);
define('CALL_ANTRIAN_DOKTER_DIVISI', false); // true jika ada mesin pemanggil antrian
define('_EMR_LOCK_PASIEN_GROUPID', 820); // ID Group yang bisa lock/unlock pasien di EMR
define('_EMR_MAX_LAST_DAYS_FILTER', 180); //jumlah hari maksimum di filter pencarian registrasi pasien
define('_EMR_COPY_RESEP', true); // true(default)|false, disable/enable fitur copy resep di EMR
define('_EMR_RESEP_JKN_FORNAS', 'warning'); // allow(default)|warning|restrict, disable/enable fitur pilih obat fornas untuk pasien JKN di EMR
define('_EMR_RESEP_JKN_FORNAS_RESTRICT', array('01')); // array('01','02','03')|all: ref jenis pelayangan yang direstrict fornas
define('_EMR_RESEP_JKN_FORMULARIUM', 'warning'); // allow(default)|warning|restrict, disable/enable fitur pilih obat formularium untuk pasien JKN di EMR
define('_EMR_RESEP_JKN_FORMULARIUM_RESTRICT', array('01')); // array('01','02','03')|all: ref jenis pelayangan yang direstrict formularium 
define('_EMR_RESEP_OBAT_DILAYANI_RESTRICT', false); // 006963: validasi resep emr jika perawat belum memberikan obat ke pasien
define('_EMR_RESEP_DUPLIKAT_OBAT_HARI_INI', 'warning'); // restrict|warning|false
define('_EMR_RESEP_VALID_STOK', false); // true|false
define('_EMR_RESEP_NOREG_RESTRICT', true); // 0007911: validasi resep emr jika kunjungan rawat jalan yang dipilih tidak sesuai
define('_EMR_CPPT_COPY_SUBOBJ', false); // enable disable copy subyektif dan obyektif dan planning di CPPT
define('_EMR_CPPT_COPY_INSTRUKSI', false); // enable disable copy instruksi dan planning di CPPT
define('_EMR_KONDISI_AKHIR_RUJUK_PENUNJANG', false); // enable disable rujuk ke penunjang di kondisi akhir
define('_EMR_WO_PENUNJANG_SATU_PER_HARI', true); // enable disable validasi penunjang hanya bisa satu penunjang di satu hari
define('_EMR_KONSUL_POLI_SATU_PER_HARI', true); // enable disable validasi hanya boleh konsul ke satu poli lain untuk pasien IRJ JKN
define('_EMR_BOTTOM_NAVIGATION', true); // enable disable bottom navigation
define('_EMR_ARR_KONSUL_POLI_LEBIH_DARI_SATU', array('')); // daftar noreg yang diperbolehkan konsul poli lebih dari 1 per hari
define('_EMR_RTE_PERMANENT_FAVORITES', array('1','2','3','13','32','43')); // daftar RTE Kode yang permanen ada di menu favorit dokter
define('_EMR_PERMANENT_FAVORITES', array(
	array(
		'tipe' => 'permanent', // permanent|favorite
		'rte_kode' => '',
		'nama' => 'Ringkasan Pasien',
		'url' => '/emr/form/ringkasan_pasien_keluar',
	),
)); // daftar url menu EMR yang permanen ada di menu favorit dokter
define('_EMR_GROUP_RESUME_ONLY', array('736','739')); // group id yang hanya diperbolehkan view only untuk penelitian
define('_EMR_MAX_DAYS_OUT_RESTRICTION_IRJ', 2); // jumlah hari maksimal pasien rawat jalan boleh diakses, set ke 0 untuk mendisable fungsi retriksi
define('_EMR_MAX_DAYS_OUT_RESTRICTION_IRNA', 3); // jumlah hari maksimal pasien rawat inap boleh diakses, set ke 0 untuk mendisable fungsi retriksi
define('_EMR_ADMIN_GROUP_ID', 820); // ID Group Admin EMR
define('_EMR_VALIDATE_UNVERIFIED_CPPT', TRUE); // set TRUE untuk mengaktifkan validasi CPPT baru harus sudah diverif sebelumnya 


// URLs
define('URL_RADIO_STREAMING', '');

/*
|--------------------------------------------------------------------------
| KONSTANTA WEB SERVICES
|--------------------------------------------------------------------------
|
|
*/
define('WS_DOMAIN', '');
// define('WS_DOMAIN', '');
define('WS_USER', '');
define('WS_PASSWORD', '');

// SMS GATEWAY VARIABLE NAME: TO SELECT DATA FROM SET_SMS_GATEWAY
define('SMSGW_VAR_NAME', 'unlimited');

//define('WS_DOMAIN_SCAN', '');
define('WS_DOMAIN_SCAN', '');
define('METODE_SCAN_FILE', 'push'); //request|push

define('WS_TELEGRAM', '');
define('WS_TELEGRAM_MEDIS', '');

//MST_RS
define('KODE_RS', '1202R001'); //MRS_KODE
// PNO
// Default bridging virtual account adalah Bank BNI. Pisahkan dengan tanda pipe "|" untuk menambahkan kode bank
define('KODE_BANK_PEMBAYARAN_PNO', '03');
define('BANK_BNI_CLIENT_ID', 997);
define('BANK_BNI_SECRET_KEY', '');
define('BRIDGING_VIRTUAL_ACCOUNT_ENVIRONTMENT', 'dev');
define('URL_CREATE_VIRTUAL_ACCOUNT', WS_DOMAIN . 'virtual_account/create_virtual_account');
define('URL_UPDATE_VIRTUAL_ACCOUNT', WS_DOMAIN . 'virtual_account/update_virtual_account');
define('URL_GET_VIRTUAL_ACCOUNT', WS_DOMAIN . 'virtual_account/get_virtual_account');

define('URL_API_VIRTUAL_ACCOUNT','');
define('MAX_EXPIRED_VIRTUAL_ACCOUNT', 5); // BY TAHUN
define('DEFAULT_MVA_NAMA_ACCOUNT_MANDIRI', 'RPL 030 BLU RSUP Dr. SARDJITO Untuk OPS P');

//STATUS SERVER TRAINING /DEV
define('IS_SERVER_TRAINING', '0');


//Maintenance Alat
define('TEKNIK_GROUP_ID', '586');

//Binatu
define('BINATU_PREFIX_KODE_PERIODE_STOCK_OPNAME', 'BIN');

//CSSD
define('CSSD_PREFIX_KODE_PERIODE_STOCK_OPNAME', 'CSSD');

//Gizi
define('BATAS_JAM_DPM', '09:30:00');
define('GIZI_ETIKET_KAMARBED', '0'); //'0 tidak tampil; 1 tampil'
define('GIZI_ETIKET_MENU', '0'); //'0 tidak tampil; 1 tampil'

define('GIZI_JAM_KONSUMSI_PAGI', '09.00');
define('GIZI_JAM_KONSUMSI_SIANG', '14.00');
define('GIZI_JAM_KONSUMSI_SORE', '19.00');

define('RJDWM_MAKAN_PAGI', '001');
define('RJDWM_SNACK_PAGI', '002');
define('RJDWM_MAKAN_SIANG', '003');
define('RJDWM_SNACK_SIANG', '004');
define('RJDWM_MAKAN_SORE', '005');


//Mutu
define('IKT_LAP_VISITE_PER_RUANG', '2677');
define('IKT_LAP_REKAP_MUTU_DOKTER', '2680');
define('MSMF_KODE_JIWA', 8);

// EMR
define('REF_EMR_DIAGNOSA', '13');

// NEWS
define('REF_PARENT_BERITA_SNARS', '04');

//absen qrcode
define('IS_ABSEN_QRCODE', '1');
define('QRCODE_TYPE_LOAD', 'js');/*json,src,js*/
//JWT machine instance
define ("MACHINE", serialize (array (
	 array('name' => 'info.simetris.net',
        'pass' => ''),
     array('name' => '',
        'pass' => '')))); 

//cetak direct pdf
define('URL_DIRECT_PRINTER_PDF', '');
// define('URL_DIRECT_PRINTER_PDF', '');
define('TIPE_PRINTER_KARTU', '2'); /*1 = sceduler; 2 = direct*/
define('FORMAT_PRINTER_KARTU', '1'); /*1 = normal; 2 = kanan kiri*/

define('ENABLE_WEBSERVICE_PRINTER_PUSAT', false);
define('URL_WEBSERVICE_PRINTER_PUSAT', '');

define('ENABLE_WEBSERVICE_PRINTER_UPF', true);
define('SEGMEN_IP_PRINTER_UPF', '10.30.'); // harus diakhiri titik pemisah ip
define('URL_WEBSERVICE_PRINTER_UPF', '');


//PAYMENT GATEWAY DOKU
define('PAYMENT_DOMAIN_DOKU_DEV', '');
define('PAYMENT_CLIENT_ID_DOKU_DEV', '');
define('PAYMENT_SECRET_KEY_DOKU_DEV', '');

define('PAYMENT_DOMAIN_DOKU_PROD', '');
define('PAYMENT_CLIENT_ID_DOKU_PROD', '');
define('PAYMENT_SECRET_KEY_DOKU_PROD', '');

//PAYMENT DOKU QRIS
define('QRIS_CLIENT_ID','3242');
define('QRIS_CLIENT_SECRET','');
define('QRIS_SHARED_KEY','');

//CONSTANS SIMETRISS ONLINE BERADA DI FILE INDEX

//LAPORAN KEMATIAN
define('PENYEBAB_1A', '35');
define('PENYEBAB_1B', '40');
define('PENYEBAB_1C', '41');
define('PENYEBAB_1D', '42');
define('PENYEBAB_2A', '43');
define('PENYEBAB_2B', '44');
define('PENYEBAB_2C', '45');
define('PENYEBAB_2D', '46');
define('FINAL_UCOD', '47');

/* floating news */
define('DISPLAY_FLOATING_SNARS', FALSE);
define('DISPLAY_FLOATING_COVID', FALSE);
define('DISPLAY_FLOATING_NEWS', FALSE);

define('LOG_SCHEMA', '');

// define('URL_PENDAFTARAN_ONLINE', '');
define('URL_ANTREAN_ONLINE_SIMETRISS', '');
define('ARRAY_KODE_POLIKLINIK_TANPA_VERIF_FINGER_BPJS', array('013202','013203','013204','013210','013206','014801','013209','013201','013208','014402','013207','013205'));
define('NAMA_APLIKASI_ANDROID','Klik Aja');
define('PEMERIKSAAN_IRJ_BACA_JADWAL_DOKTER', FALSE);
define('LONGITUDE_IRJ', '');
define('LATITUDE_IRJ', '');
define('ENABLE_UBAH_JADWAL_DOKTER_HARIAN', '1');

/* FOOTER PESAN PENDAFTARAN */
define('FOOTER_PESAN_PENDAFTARAN', "");

define('WS_FHIR', 'on');

// define('WS_FHIR_API', "');
// define('WS_FHIR_AUTH_API', "');
// define('WS_FHIR_ORGANIZATION_ID', '10000113'); //dev 10000218
// define('WS_FHIR_CUST_ID', "1vMqHbfK57oXt9cjPBi9mq4EB8DeJHY1CuSL5AszaP1rfKdW"); //dev
// define('WS_FHIR_CUST_KEY', "LzyyqDGtACCr5gjH8Nsn6d35JAr5rPpK40wbf0BGEQlNlGFg0HJljAEhwtb9EbFi"); //dev

define('WS_FHIR_API', ""); //stag
define('WS_FHIR_AUTH_API', ""); //stag
define('WS_FHIR_ORGANIZATION_ID', ''); //stag
define('WS_FHIR_CUST_ID', ""); //stag
define('WS_FHIR_CUST_KEY', ""); //stag

define('WS_FHIR_DICOM_WADO', "");
define('WS_FHIR_DICOM_PATH', "tmp_mount/tmp_dicom");
define('WS_FHIR_DCMTK', FCPATH."plugins\dcmtk\bin\storescu.exe");//windows/local
define('WS_FHIR_DICOM_ROUTER', WS_FHIR_DCMTK." --call DCMROUTER -xv 10.100.254.30 11112 ");


define('WS_KFA', 'on');


define('ID_RS_YANKES', '');
define('WS_PASS_YANKES', '');
define('WS_URL_ANTREAN_YANKES', '');

define('_KODE_DOKTER_GIZI', array('2535','20821','1985'));

define('URL_WS_MMPI2', '');

define('MMPI_KEMKES_SALT_LENGTH', 16);
define('MMPI_KEMKES_IV_LENGTH', 12);
define('MMPI_KEMKES_TAG_LENGTH', 16);
define('MMPI_KEMKES_ITERATION_COUNT', 65535);
define('MMPI_KEMKES_KEY_LENGTH', 32);
define('MMPI_KEMKES_URL_WS', '');
define('MMPI_KEMKES_USERNAME_WS', '');
define('MMPI_KEMKES_PASSWORD_WS', '');
define('MMPI_KEMKES_PASSWORD_DECRYPT', '');


/* RADIOTHERAPY */
define("RADIOTHERAPY_SINAR", "01");
define("RADIOTHERAPY_SINAR_TEXT", "Radiotherapy Eksternal");

define("RADIOTHERAPY_CT", "'02','07','15','43'");
define("RADIOTHERAPY_BRACHY", "09");
define("RADIOTHERAPY_ALL", "'01','02','07','09','15','43'");
define("RADIOTHERAPY_ALL_WITHOUT_BRACHY", "'01','02','07','15','43'");
define("RADIOTHERAPY_BRACHY_MINS_KODE", "0128|0154|02|03");
define("RADIOTHERAPY_ALAT_SINAR_CT_DEFAULT", "1,2,3,4,5");
define("RADIOTHERAPY_ALAT_CT_DEFAULT", "5");
define("DEFAULT_JML_TINDAKAN_SINAR", 10);


define("UTILISASI_ALAT_MEDIS_CHATLAB", "1");
define("UTILISASI_ALAT_MEDIS_RADIOTHERAPY", "2");
define("UTILISASI_ALAT_MEDIS_RADIOTHERAPY_KHUSUS", "3");
 
define('FORM_TIND_PERAWAT_ANES', '14');
define('FORM_TIND_RADIOGRAFER', '05');
define('MSU_KODE_RADIOLOGI', '0323');
define('MSU_KODE_RADIOLOGI_NUKLIR', '0372'); 

// FORM_TIND_DOKTER_ANES RFTIND_KODE_RESIDEN 


/* status cache form isian*/
define("IS_CACHE_FORM_ISIAN", FALSE);
define('ARRAY_MODUL_EXCLUDE_CACHE_FORM_ISIAN', array('2006','1'));

/* smf dokter */
define('SMF_DOKTER_TRIASE', '24');
define('SMF_REHAB_MEDIK', '20');

/* REF_JENIS_DETAIL_INSTRUKSI */
define('RJDI_KODE_HEMODIALISA', '1');
define('RJDI_KODE_KEMOTERAPI', '2');

define('URL_PENDAFTARAN_ONLINE', '');

/* REF_JENIS_KETENAGAKERJAAN */
define('RJKTK_DOKTER', array('01', '02', '04', '23', '32'));
define('RJKTK_PRAMU_HUSADA_IN', "'18','43'");
define('KODE_SUB_TIPE_PEGAWAI_DOKTER', '1.1');
define('KODE_SUB_TIPE_PEGAWAI_PERAWAT_BIDAN', '1.2');
define('KODE_SUB_TIPE_PEGAWAI_NAKES_LAIN', '1.3');
define('KODE_SUB_TIPE_PEGAWAI_PENUNJANG_MEDIS', '1.4');
define('KODE_SUB_TIPE_PEGAWAI_NON_MEDIS', '2.1');
define('RJKTK_TIPE_DOKTER', '1');
define('RJKTK_TIPE_PERAWAT_BIDAN', '3');
define('RJKTK_TIPE_NAKES_LAIN', '4');
define('RJKTK_TIPE_NON_MEDIS', '2');

/* REF_JENIS_TIND_RESERVASI */
define('RJTR_RADIOTHERAPY', '6');
define('RJTR_CHATLAB', '9');

/* REF_JENIS_TIND_RS_TERJADWAL */
define('RJTRST_CHATLAB', array('59', '60', '61', '62', '63'));

/* SET_TINDAKAN_RS_TERJADWAL */
define('STRST_ANAK', '66');

/* MST_UNIT_INS_MINS_KODE */
define('MDPLY_RADIOTHERAPY', '01280107');

/*Masa Berlaku Nomor Rujukan JKN*/
define('MASA_BERLAKU_RUJUKAN_JKN', 90);

/*Ref metode penilaian nyeri*/
define('RMPN_WONG_BAKER_FACE', '4');

/* General cetak pdf setting */
define('SHOW_POST_EL', TRUE);
define('SHOW_WEBSITE_RS', TRUE);

/*Status monitoring alat invasive*/
define('DTPAI_STATUS_BAIK', '1');
define('DTPAI_STATUS_GANTI', '2');
define('DTPAI_STATUS_STOP', '3');

/* API JNE */
define('JNE_USERNAME_DEV', '');
define('JNE_API_KEY_DEV', '');
define('JNE_USERNAME_PROD', '');
define('JNE_API_KEY_PROD', '');
define('JNE_BRANCH', 'JOG000');
define('JNE_SARDJITO', 'JOG10000');
define('URL_CEK_TARIF_JNE_DEV', '');
define('URL_CEK_TRACKING_JNE_DEV', '');
define('URL_CEK_REGISTER_JNE_DEV', '');
define('URL_CEK_TARIF_JNE_PROD', '');
define('URL_CEK_TRACKING_JNE_PROD', '');
define('URL_CEK_REGISTER_JNE_PROD', '');

// surat kontrol emr
define('ENABLE_PEMBUATAN_SURAT_KONTROL', TRUE);
// define('LIST_INSTALASI_SURAT_KONTROL', array('011301', '011201'));
define('LIST_INSTALASI_SURAT_KONTROL', array());
define('VERIF_RESERVASI_GET_SURKON_FROM_WS', TRUE);

/*Ref alat invasif */
define('RAMI_ARTERI_LINE', '3');
define('RAMI_SHEATH_TPM', '6');

/* API Email by Nanda */
define('_EMAIL_TESTING', FALSE); // enable testing
define('_EMAIL_METHOD', 'KIRIMEMAIL'); // KIRIMEMAIL|LOCALHOST
define('_EMAIL_KIRIMEMAIL_URL', ''); // ');
define('_EMAIL_KIRIMEMAIL_API', ''); // ');
define('_EMAIL_KIRIMEMAIL_DOMAIN', ''); // ');
define('_EMAIL_KIRIMEMAIL_FROM', 'noreply@'); // harus satu domain dengan setting di atas
define('_EMAIL_KIRIMEMAIL_FROM_NAME', 'RSUP');


defined('DEMO_SITE')or define('DEMO_SITE', array('',''));
if (in_array($_SERVER['SERVER_ADDR'],DEMO_SITE)) { 
	defined('RESTRICTED_DOMAIN')or define('RESTRICTED_DOMAIN', FALSE); //true / false
}else{
	defined('RESTRICTED_DOMAIN')or define('RESTRICTED_DOMAIN', FALSE); //true / false
}
defined('LIST_IP_DEV')or define('LIST_IP_DEV', array('127.0.0', '', ''));
defined('LIST_DOMAIN_SIMETRIS')or define('LIST_DOMAIN_SIMETRIS', array());
defined('REDIRECT_DEFAULT_DOMAIN')or define('REDIRECT_DEFAULT_DOMAIN', '');

/** log request ws */
define('LOG_REQUEST_REST', FALSE); //true / false

/* Lembar Konsul Divisi & Poli */
define('MAX_KONSUL_JKN', 1);
define('MAX_KONSUL_JKN_PREOP', 2);
define('MAX_KONSUL_POLI', 1);
define('MAX_KONSUL_DIVISI', 1);
define('MINS_KODE_MCU', '010901');
define('MINS_KODE_AMARTA', '015401');
define('MINS_KODE_AMARTA_JKN', '015402');
define('MDP_AMARTA_JANTUNG', '01540260');
define('MDP_AMARTA_ANESTESI', '01540259');
define('MDP_PREOP_JANTUNG', '01510101');
define('MDP_PREOP_ANESTESI', '01510102');
define('MDP_KIAT_JANTUNG', '01320106');

/* WO Operasi */
define('JENIS_WO_OPERASI', '1');
define('JENIS_WO_CATHLAB', '2');
define('JENIS_WO_TINDAKAN', '3');

define('JENIS_OP_EMERGENSI', '1');
define('JENIS_OP_RESUSITASI', '2');
define('JENIS_OP_URGENSI', '3');
define('JENIS_OP_SEMI_URGENSI', '4');
define('JENIS_OP_ELEKTIF', '0');

define('MAX_JAM_ISIAN_EMR', 24);
define('MAX_JAM_ISIAN_EMR_HOMECARE', 72);
define('MAX_HARI_UBAH_ASSESSMENT_AWAL', 9);
define('MAX_HARI_TGL_RENCANA_PULANG', 14);
define('LIST_RUANG_CATHLAB_KONTAP', array('042104', '041901', '040106'));

/* SATU SEHAT TERM_HL7_V3_ACTCODE */
define('TERM_HL7_OBSERVATION_CATEGORY', '');
define('TERM_HL7_CONDITION_CLINICAL', '');
define('TERM_HL7_CONDITION_CATEGORY', '');

define('TERM_HL7_ALLERGYINTOLERANCE_CLINICAL', '');
define('TERM_HL7_ALLERGYINTOLERANCE_VERIFICATION', '');
define('TERM_HL7_CONDITION_VER_STATUS', '');
define('TERM_HL7_V3_ACTCODE', '');
define('TERM_HL7_V3_PARTICIPATIONTYPE', '');
define('TERM_HL7_DIAGNOSIS_ROLE', '');
define('TERM_HL7_DISCHARGE_DISPOSITION', '');
define('TERM_HL7_V2_0116', '');

define('TERM_ICD_10', '');
define('TERM_ICD_9', '');
define('TERM_UNITSOFMEASURE', '');

// define('TERM_KEMKES_STRUCTUREDEFINITION_MEDICATION', '');
define('TERM_KEMKES_STRUCTUREDEFINITION_MEDICATION_TYPE', '');
define('TERM_KEMKES_QUESTIONNAIRE_Q0008', '');
define('TERM_KEMKES_STRUCTUREDEFINITION_MEDICATION', '');

define('HTTP_KEMKES', '');
define('TERM_KEMKES_MEDICATION_FORM', '');
define('TERM_KEMKES_MEDICATION_TYPE', '');
define('TERM_KEMKES_LOCATIONSERVICECLASS_OUTPATIENT', '');
define('TERM_KEMKES_LOCATIONUPGRADECLASS_SERVICECLASS', '');
define('TERM_KEMKES_MEDICATION_CANCER_T_CATEGORY', '');
define('TERM_KEMKES_MEDICATION_CANCER_N_CATEGORY', '');
define('TERM_KEMKES_MEDICATION_CANCER_M_CATEGORY', '');

define('TERM_KEMKES_ICDO_TOPOGRAPHY', '');
define('TERM_KEMKES_ICDO_MORPOLOGY', '');

define('TERM_KEMKES_EPISODEOFCARE_TYPE', '');

define('TERM_HTTP_KEMKES', '');

define('TERM_LOINC', '');
define('TERM_SNOMED', '');
define('TERM_KEMKES', '');
define('TERM_KFA', '');
 
define('MODUL_ID_PELAYANAN_IRNA', 853);

/**
 * firebase
 * 
 * */
define('EPRENS_APP_CODE', "101");
define('EPRENS_FCM_NOTIF_URL', '');
define('EPRENS_FCM_NOTIF_AUTH', "");

define('KLIKRS_APP_CODE', "102");
define('KLIKRS_FCM_NOTIF_URL', "");
define('KLIKRS_FCM_NOTIF_AUTH', "");

define('WS_PUSH_NOTIF_FCM', '');

define("VALIDATION_MODE_LAPORAN_OP", "low"); //low, mid, high
define("ENABLE_KIRIM_WA_SURAT_KONTROL", FALSE); //true: kirim dokumen, false: tidak kirim dokumen

define('JENIS_PRESENSI_MANUAL', '1');
define('JENIS_PRESENSI_QRCODE', '2');
define('JENIS_PRESENSI_MOBILE', '3');
define('JENIS_PRESENSI_RFID', '4');
define('JENIS_PRESENSI_PHOTO', '5');
define('JENIS_PRESENSI_FINGERPRINT', '6');

define("LIST_KODE_KOMPONEN_SHK", "'169','969','970'");
define("KODE_KOMPONEN_SHK", '169');
define("KODE_KOMPONEN_SHAK", '969');
define("KODE_KOMPONEN_G6PD", '970');

/* DASHBOARD / ANTRIAN */
define("ANTRIAN_DIVISI_DOKTER_SHIFT", true); // Jika true akan mengaktifkan shift dokter di dashboard antrian divisi


# n_n
define('KODE_TTD_KEPALA_DIKLIT',1890);
define('KODE_TTD_KEPALA_KUNJUNGAN',27034);
define('KODE_TTD_KEPALA_PRAKTEK',27034);

//define('SIPAJERO_DOMAIN','');
define('SIPAJERO_DOMAIN','');
define('SIPAJERO_TOKEN', '');

//setting header pdf
define('HEADER_FONT_UTAMA', 'vag_rounded_b'); //example: vag_rounded_b -> style kemenkes, times
define('HEADER_FONT_SEKUNDER', 'segoe_ui'); //example: segoe_ui -> style kemenkes, times
define('HEADER_FONT_SEKUNDER_B', 'segoe_ui_b');

define('HEADER_ICON_ADDRESS', '<img src="'. FCPATH . '/assets/img/map-location-dot-solid.png" height="10">');
define('HEADER_ICON_PHONE', '<img src="'. FCPATH . '/assets/img/phone-volume-solid.png" height="10">');
define('HEADER_ICON_WEB', '<img src="'. FCPATH . '/assets/img/globe-solid.png" height="10">');
define('HEADER_ICON_FAX', '<img src="'. FCPATH . '/assets/img/fax-solid.png" height="10">');
define('HEADER_ICON_MAIL', '<img src="'. FCPATH . '/assets/img/envelope-open-text-solid.png" height="10">');

define('HEADER_NAMA_INSTITUSI', '<h3>' . RS_INSTITUSI . '</h3>');
define('HEADER_UNIT_ORGANISASI', '<h3>' . RS_UNIT_ORG . '</h3>');
define('HEADER_SATUAN_KERJA', RS_NAMA . ' ' . RS_KOTA);
define('HEADER_LINE_ONE', '<td style="width: 5%;">'. HEADER_ICON_ADDRESS .'</td><td style="width: 95%;">'. RS_ALAMAT .'</td>');
define('HEADER_LINE_TWO', '<td style="width: 5%;">'. HEADER_ICON_PHONE .'</td><td style="width: 45%; vertical-align: middle;">'.
	RS_TELP .'</td><td style="width: 5%;">'. HEADER_ICON_FAX .'</td><td style="width: 45%; vertical-align: middle;">'. RS_FAX .'</td>');
define('HEADER_LINE_THREE', '<td style="width: 5%;">'. HEADER_ICON_WEB .'</td><td style="width: 45%; vertical-align: middle;">'.
	RS_WEBSITE .'</td><td style="width: 5%;">'. HEADER_ICON_MAIL .'</td><td style="width: 45%; vertical-align: middle;">'. RS_EMAIL .'</td>');

define('HEADER_UTAMA_UPPER_LEFT_CORNER_X', 20); //nilai upper left corner x pada header utama file Pdf_with_header.php
define('HEADER_SEKUNDER_UPPER_LEFT_CORNER_X', 100); //nilai upper left corner x pada header sekunder file Pdf_with_header.php

//api timbulan limbah
define('BASE_URL_API_LIMBAH', '');

define('SEND_TELEGRAM_CHANNEL_CODESTROKE', true); // true: send message, false: not send message
define('SEND_TELEGRAM_CHANNEL_MEDIS', true); // true: send message, false: not send message

//setting Checkin APM, Web, Android
define('KODE_DURASI_CHECKIN_SEBELUM_JAM_PERIKSA','-2 hours');
define('TEXT_DURASI_CHECKIN_SEBELUM_JAM_PERIKSA','2 jam');
define('KODE_DURASI_CHECKIN_SEBELUM_JAM_PERIKSA_BERAKHIR','-1 hours');
define('TEXT_DURASI_CHECKIN_SEBELUM_JAM_PERIKSA_BERAKHIR','1 jam');
define('DEFAULT_TIMEZONE','Asia/Jakarta');
define('DEFAULT_TIMEZONE_CODE','WIB');
define('DEFAULT_SMF_REGISTRASI_IGD','27');
define('DEFAULT_DOKTER_REGISTRASI_IGD','');
define('DEFAULT_SUKU_REGISTRASI_IGD','20');

// define('DEFAULT_JML_TINDAKAN_SINAR',10);

define('JENIS_RPPT', 'SDKI'); //SDKI //NANDA
define('MAX_PERAWAT_BEDAH', 2);
define('MAX_PERAWAT_ANESTESI', 1);
define('MAX_PERAWAT_SIRKULER', 1);
define('MAX_PERAWAT_PERFUSIONIS', 2);
define('MAX_PERAWAT_RR', 1);
define('MAX_PERAWAT_OPERASI', (MAX_PERAWAT_BEDAH + MAX_PERAWAT_ANESTESI + MAX_PERAWAT_PERFUSIONIS + MAX_PERAWAT_SIRKULER + MAX_PERAWAT_RR));

define("VERIF_KARTU_KENDALI_CEK_PRESENSI", TRUE);

define("PENUNJANG_MAX_LAMA_ORDER",'3');
define("PENUNJANG_MAX_LAMA_RENCANA_SETELAH",'3');
define("PENUNJANG_LAMA_RENCANA_SETELAH",'-3');
define("PENUNJANG_WO_RUJUKAN_BAKU_TEMPEL",'-1');

define("REGEX_ALLOWED_CHAR_NAMA_PASIEN", "/[^a-zA-Z0-9'\/ ]+/" );
define("FORMAT_DROPDOWN_LIST_NAMA_PRODUK","nama"); // kode_nama|nama_kode|nama

/* SETING & GROUP USER KYC VERIFIKATOR */
define('GROUP_USER_KYC_VERIFIKATOR','375'); /* 375 adalah group pelaksana presensi*/

/* REF JENIS PEKERJAAN PASIEN DAN KELUARGA */
define('PEGAWAI_KEMENKES', '5');

define('PPK_PNS_TRIWULAN', '04');
define('PPK_PNS_TAHUNAN', '05');
define('PPK_PNS_KONTRAK_KINERJA', '06');

/* REF_JENIS_CAIRAN_HITUNG */
define('IWL', '72');
define('URINE', '73');

define('JENIS_DARAH_DEFAULT_AFTAP', '0');

/* Jenis Prosedur Askep */
define('JENIS_PROSEDUR_IRJ', 'PROSEDUR'); // PROSEDUR_ICD9, PROSEDUR
define('URL_CARI_DATA_PASIEN', 'http://10.100.254.153/api/document/cari_data_pasien');

define('KIRIM_DRH_EXTERNAL_FROM', 'sardjito hospital blood establishment');
define('KIRIM_DRH_EXTERNAL_ADDRESS', 'kesehatan street no. 1, sinduadi, mlati, sleman, daerah istimewa yogyakarta, 55281, indonesia');

/* End of file constants.php */
/* Location: ./application/config/constants.php */