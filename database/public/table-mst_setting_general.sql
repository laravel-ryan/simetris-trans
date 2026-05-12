-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               PostgreSQL 18.3 on x86_64-windows, compiled by msvc-19.44.35223, 64-bit
-- Server OS:                    
-- HeidiSQL Version:             12.17.0.7270
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES  */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table public.mst_setting_general
CREATE TABLE IF NOT EXISTS "mst_setting_general" (
	"msg_id" BIGINT NOT NULL,
	"msg_nama" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"msg_value" VARCHAR(4000) NULL DEFAULT NULL::character varying,
	"msg_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"msg_userupdate" BIGINT NULL DEFAULT NULL,
	"msg_keterangan" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"mst_rs_mrs_id" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("msg_id")
);

-- Dumping data for table public.mst_setting_general: 168 rows
INSERT INTO "mst_setting_general" ("msg_id", "msg_nama", "msg_value", "msg_lastupdate", "msg_userupdate", "msg_keterangan", "mst_rs_mrs_id") VALUES
	(1, 'pembayaran_pelayanan_irj', 'diakhir', '2013-06-20 18:19:22', 42, NULL, NULL),
	(2, 'input_diagnosa_akhir', 'ya', '2013-06-20 18:19:22', 42, NULL, NULL),
	(3, 'default_paging_master', '50', '2013-06-20 18:19:22', 42, NULL, NULL),
	(4, 'default_paging_transaksi', '20', '2013-06-20 18:19:22', 42, NULL, NULL),
	(5, 'bayar_gabung', '2', '2013-12-04 13:13:07', 42, NULL, NULL),
	(7, 'pembayaran_pelayanan_penunjang', 'diakhir', '2013-07-11 10:06:30', 42, NULL, NULL),
	(8, 'pembayaran_pelayanan_ird', 'diakhir', '2013-07-11 10:07:10', 42, NULL, NULL),
	(9, 'umur_bayi', '28', '2013-08-28 09:08:48', 42, NULL, NULL),
	(10, 'range_tahun_berlaku_tarif', '5', '2013-08-23 09:05:25', 42, NULL, NULL),
	(11, 'pasien_rujukan_belum_lunas', 'ya', '2013-08-28 09:07:57', 42, NULL, NULL),
	(12, 'verifikasi_tagihan_irj', 'tidak', '2013-09-27 13:17:51', 42, NULL, NULL),
	(13, 'verifikasi_tagihan_ird', 'tidak', '2013-09-27 13:18:10', 42, NULL, NULL),
	(14, 'verifikasi_tagihan_irna', 'tidak', '2013-09-27 13:18:58', 42, NULL, NULL),
	(15, 'verifikasi_tagihan_penunjang', 'tidak', '2013-09-27 13:19:14', 42, NULL, NULL),
	(16, 'auto_charge_pemeriksaan', 'ya', '2013-09-27 13:14:16', 42, NULL, NULL),
	(17, 'reg_irna_langsung', 'tidak', '2013-10-04 15:27:02', 42, NULL, NULL),
	(18, 'input_pemeriksaan_awal_irj', 'tidak', '2013-10-31 11:14:04', 42, NULL, NULL),
	(19, 'input_pemeriksaan_awal_igd', 'ya', '2013-10-31 11:14:28', 42, NULL, NULL),
	(20, 'input_pemeriksaan_awal_irna', 'ya', '2013-10-31 11:14:54', 42, NULL, NULL),
	(21, 'input_mr_pasien_baru', 'tidak', '2013-11-07 13:43:34', 42, NULL, NULL),
	(22, 'input_mr_bayi', 'tidak', '2013-11-07 13:45:20', 42, NULL, NULL),
	(23, 'input_ply_byadmin_irj', 'ya', '2013-12-29 17:41:32', 42, NULL, NULL),
	(24, 'input_dkt_pemeriksa', 'residen', '2013-12-29 17:41:32', 42, NULL, NULL),
	(25, 'input_wo_operasi', '1', '2013-12-29 17:41:32', 42, NULL, NULL),
	(26, 'fasilitas_tambahan', '1', '2014-03-14 14:31:29', 42, NULL, NULL),
	(27, 'pembayaran', 'diakhir', '2013-06-20 18:19:22', 42, NULL, NULL),
	(28, 'ruang_kosong_jika_di_rr', '0', '2014-03-14 14:31:29', 42, NULL, NULL),
	(29, 'exclude_modul', NULL, '2014-06-10 09:17:32', 42, NULL, NULL),
	(30, 'server_aktif', '4', '2016-04-27 08:04:22', 768, NULL, NULL),
	(31, 'server_aktif_backup', '3', '2016-04-27 08:04:22', 768, NULL, NULL),
	(32, 'status_final_kirim_inacbg', '1', '2014-08-13 08:59:24', 42, NULL, NULL),
	(33, 'status_boleh_kirim_ulang_sesuai_hak', '1', '2014-08-13 10:21:54', 42, NULL, NULL),
	(35, 'iki_manual', '1', '2014-10-29 09:58:38', 42, NULL, NULL),
	(36, 'input_registrasi_irna', 'admisi', '2014-12-05 13:50:56', 42, NULL, NULL),
	(37, 'status_all_talikasih', '1', '2014-12-10 08:40:31', 42, NULL, NULL),
	(38, 'status_on_off_cetak_tracer', '1', '2014-12-10 08:40:31', 42, NULL, NULL),
	(39, 'status_strick_input_tind', '0', '2015-02-25 09:03:45', 42, NULL, NULL),
	(40, 'auto_min_max_backdate', '0', '2015-03-13 10:41:19', 42, NULL, NULL),
	(41, 'ignore_tmp_norm_bayi', '0', NULL, NULL, NULL, NULL),
	(42, 'max_time_wo_operasi', '23:59:59', '2015-06-19 08:04:50', 42, NULL, NULL),
	(43, 'max_time_wo_cathlab', '21:00:00', '2015-06-30 14:08:22', 42, NULL, NULL),
	(44, 'poli_tanpa_tracer', '0121|0122|0124|0218|0134|0136|0137|0138|0139|0140|0141|0142|0143|0146|0128', '2015-07-31 14:31:38', 42, NULL, NULL),
	(45, 'jenis_input_hasil_patologi_klinik', '3', '2015-09-01 13:21:00', 42, NULL, NULL),
	(46, 'start_off_work_hours_admisi', '21:0:0', '2015-10-01 16:32:23', 42, NULL, NULL),
	(47, 'end_off_work_hours_admisi', '30:0:0', '2015-10-01 16:32:23', 42, NULL, NULL),
	(48, 'strict_reservasi', '0', '2015-11-09 08:01:27', 42, NULL, NULL),
	(49, 'end_weekend_off_work_hours_admisi', '30:0:0', '2015-11-09 09:56:48', 42, NULL, NULL),
	(50, 'start_weekend_off_work_hours_admisi', '16:0:0', '2015-11-09 09:56:48', 42, NULL, NULL),
	(51, 'validasi_no_sep_reg_penunjang', '1', '2016-05-16 14:44:28', 42, NULL, NULL),
	(52, 'is_barang_inventaris', '1', '2016-05-30 10:45:56', 42, NULL, NULL),
	(53, 'is_cek_tanggal_berlaku_mou_rs', '0', '2016-06-02 09:24:51', 42, NULL, NULL),
	(54, 'is_aktif_usulan_inventaris', '1', '2016-08-19 14:30:29', 42, NULL, NULL),
	(55, 'status_boleh_kirim_ulang_naik_kelas', '1', '2016-09-27 15:21:22', 42, NULL, NULL),
	(56, 'jml_max_input_presensi_manual', '3', '2016-11-23 13:41:48', 42, NULL, NULL),
	(57, 'pajak_remun_gabung', '0', '2016-12-08 07:58:24', 42, NULL, NULL),
	(58, 'pegawai_input_manual_presensi_unlimited', '3810', '2017-02-01 11:08:06', 42, NULL, NULL),
	(59, 'allow_edit_kode_simak', '1', '2017-02-09 09:02:15', 42, NULL, NULL),
	(60, 'no_sp_anggaran', 'BN.01.04/III.1|BN.01.05/III.1|BN.01.06/III.1|BN.01.07/III.1', '2017-02-14 10:40:10', 42, NULL, NULL),
	(61, 'send_sms_maintenance_alat', '0', '2017-02-28 07:52:32', 42, NULL, NULL),
	(62, 'jumlah_cetak_label_kecil_labu_darah_aftap', '2', '2017-03-29 11:32:44', 42, NULL, NULL),
	(63, 'rentang_hari_ganti_password', '90', '2017-09-06 14:21:06', 42, NULL, NULL),
	(64, 'interval_notifikasi_reservasi_igd', '5000', '2017-09-18 14:34:03', 42, NULL, NULL),
	(65, 'is_cetak_ttd_digital_hasil_lab', '0', '2017-10-17 09:03:57', 42, NULL, NULL),
	(66, 'unit_open_input_presensi_manual', '020902', '2017-11-08 08:37:59', 42, NULL, NULL),
	(67, 'allow_fasttrack', '1', '2018-03-15 08:52:50', 42, 'RESERVASI RAWAT INAP - Untuk menampilkan perlu data fast track apa tidak', NULL),
	(68, 'min_time_wo_fasttrack', '06:00:00', '2018-05-14 10:03:21', 42, NULL, NULL),
	(69, 'interval_absensi', '720', '2018-03-16 07:54:51', 42, NULL, NULL),
	(70, 'res_max_jam_kemo', '13:00:00', '2018-05-21 08:45:01', 42, NULL, NULL),
	(71, 'reg_start_reg_irj_pagi', '04:00:00', '2018-06-07 11:40:58', 42, 'JAM MULAI APM UMUM DAN BPJS', NULL),
	(72, 'reg_end_reg_irj_pagi', '17:00:00', '2018-06-07 11:40:58', 42, 'reguler 16.00 ramadan 13.00', NULL),
	(73, 'reg_start_reg_irj_sore', '05:00:00', '2018-06-07 11:40:58', 42, NULL, NULL),
	(74, 'reg_end_reg_irj_sore', '16:30:00', '2018-06-07 11:40:59', 42, 'reguler 15.30 ramadan 15.00', NULL),
	(75, 'res_start_allow_igd_verif_reserv_irna', '06:00:00', '2018-06-26 10:40:39', 42, NULL, NULL),
	(76, 'res_end_allow_igd_verif_reserv_irna', '05:59:59', '2018-06-26 10:43:24', 42, NULL, NULL),
	(77, 'askep_batas_usia_maks_anak', '16', '2018-07-27 09:02:15', 42, NULL, NULL),
	(78, 'start_view_info_status_resep', '06:00:00', '2018-06-07 11:40:58', 42, NULL, NULL),
	(79, 'end_view_info_status_resep', '21:00:00', '2018-06-07 11:40:58', 42, NULL, NULL),
	(80, 'group_direksi', '2', '2018-05-14 10:03:21', 42, NULL, NULL),
	(81, 'is_allow_rss_when_connection_down', '1', '2019-01-28 12:35:38', 42, NULL, NULL),
	(82, 'reg_domain_check_rsvp_irna', 'www.sardjito.co.id/cekreservasi', '2019-01-30 08:39:57', 42, 'RESERVASI RAWAT INAP - Cetakan bukti reservasi', NULL),
	(83, 'reg_no_telp_unit_admisi', NULL, '2019-01-30 08:41:12', 42, 'RESERVASI RAWAT INAP - Cetakan bukti reservasi', NULL),
	(84, 'reg_no_wa_unit_admisi', '081392931919', '2019-02-12 10:13:38', 42, 'RESERVASI RAWAT INAP - Cetakan bukti reservasi', NULL),
	(85, 'reg_ket_cetak_rsvp_inap_unit_admisi', 'Senin s/d Jumat, pukul 08.00 s/d 15.30 WIB.', '2019-02-12 10:17:48', 42, 'RESERVASI RAWAT INAP - Cetakan bukti reservasi, Keterangan Info Cetak', NULL),
	(86, 'akt_bank_penerima_penjualan_langsung', 'kode bank', '2019-03-12 14:52:57', 42, 'JURNAL MUTASI REKENING - Mapping Penjualan Langsung Non Tunai', NULL),
	(87, 'res_start_allow_igd_verif_reserv_irna_hari_libur', '06:00:00', '2018-06-26 10:43:24', 42, 'RESERVASI RANAP IGD - Setting Jam Awal hari berikutnya utk Verifikasi', NULL),
	(88, 'res_end_allow_igd_verif_reserv_irna_hari_libur', '05:59:59', '2018-06-26 10:43:24', 42, 'RESERVASI RANAP IGD - Setting Jam Akhir hari berikutnya utk Verifikasi', NULL),
	(89, 'pembayaran_list_noreg_transfer', '1', '2019-07-18 14:13:22', 42, 'Tidak ditampilkan:0, Ditampilkan:1', NULL),
	(90, 'min_hadir_kerja_iki', '7', '2019-08-05 10:03:36', 42, 'jumlah minimal hadir kerja agar bisa input IKI', NULL),
	(91, 'keu_klaim_inacbg_otomatis_feedback', '0', '2019-08-05 10:03:36', 42, 'Klaim Jaminan INACBG - Otomatis Feedback', NULL),
	(92, 'poli_cek_verif_expert', '0407|0404', '2019-09-23 10:39:33', 42, 'Poliklinik cek verifikasi expertise', NULL),
	(93, 'is_jadwal_dokter', '0', '2019-11-29 08:35:08', 42, 'Setting Aplikasi Membaca Jadwal Dokter', NULL),
	(94, 'medrec_id_setting_upload_klaim', 'upload_file_klaim', '2019-11-29 08:40:40', 42, 'FTP Setting upload berkas klaim', NULL),
	(95, 'nama_rekening_bank_rs', 'RPL 030 RSUP DR Sardjito UTK-Operasional BLU', '2020-01-23 10:22:41', 42, 'Nama Akun Bank RS', NULL),
	(96, 'email_keuangan_rs', 'penerimaanrss@gmail.com', '2020-01-23 11:32:43', 42, NULL, NULL),
	(97, 'keu_feedback_bypass_bpjs', '1', '2020-01-23 11:32:43', 42, NULL, NULL),
	(98, 'view_others_profil_pegawai_sdm_simon', '3381|2712|15494|3379|15544|18682|22251|2159', '2020-12-01 10:05:34', 4322, 'profil pegawai simon bisa lihat pegawai lain', NULL),
	(99, 'list_bank_pembayaran_pno_diklit', '01|03', '2020-12-16 10:24:02', 42, 'List kode bank yg digunakan untuk pembayaran PNO', NULL),
	(100, 'kode_produk_skaling', '01.20.069|01.20.153|01.20.068|01.20.154|01.20.067|01.20.249', '2020-12-16 10:21:29', 42, 'List kode produk Kontrol Skaling', NULL),
	(101, 'template_info_reservasi_dokter', 'Ada *{JML_PASIEN}* pasien reservasi pada *{TGL_RENCANA}* di poli *{NAMA_POLI}* untuk {NAMA_DOKTER}. Mohon kehadirannya', '2020-12-16 10:21:29', 42, 'Template Info Resevasi Dokter. Variable yg digunakan TGL_RENCANA, NAMA_DOKTER, NAMA_POLI, JML_PASIEN', NULL),
	(102, 'kode_pegawai_koordinator_diklit', '12362', '2020-12-16 10:24:02', 42, 'Kode Pegawai Koordinator Pendidikan dan pelatihan ', NULL),
	(103, 'no_hape_testing_whatsapp', '6285228170020', '2020-12-16 10:24:02', 42, 'Default no hape untuk testing kirim whatsapp', NULL),
	(104, 'bios_username', 'drsardjito@bios-dashboard.id', '2020-12-16 10:24:02', 42, 'Params API BIOS Kemenkeu', NULL),
	(105, 'bios_password', 'drsardjito_112%', '2020-12-16 10:24:02', 42, 'Params API BIOS Kemenkeu', NULL),
	(106, 'bios_base_url', 'https://apidata.bios-dashboard.id', '2020-12-16 10:24:02', 42, 'Params API BIOS Kemenkeu', NULL),
	(108, 'template_wa_konfirmasi_radiotherapy', '
Selamat Siang Yth Bpk/Ibu/Sdr 
{NAMA}

Kami dari Radioterapi RSUP dr. Sardjito, menginformasikan untuk jadwal pemeriksaan {TINDAKAN}.

Mohon agar dapat hadir pada :
Hari : {HARI}.
Tempat :  Gedung ICC, Lantai 3, Ruang Pemeriksaan {TINDAKAN}.

Syarat Pendaftaran :
1. FC rujukan yg masih berlaku.
2. FC SKD yang masih berlaku.
3. FC Kartu CT Scan Simulator.
4. Hasil Laboratorium (Maks. 1 Minggu Terakhir)

Atas Perhatiannya kami ucapkan terima kasih.

TTD
Staf Radioterapi RSUP Dr. Sardjito Yogyakarta

_Dikirim secara otomatis dari Sistem SIMETRIS RSUP Dr. Sardjito Yogyakarta_ 
', '2021-12-23 09:58:28', 42, NULL, NULL),
	(109, 'template_wa_konfirmasi_sinar', '
Anda telah terdaftar sebagai pasien {CARA_BAYAR} atas nama {NAMA} di poliklinik Kanker Terpadu pada hari {HARI}

Mohon lakukan konfirmasi kehadiran di aplikasi "Klik Sardjito Aja" pilih menu Radioterapi lalu klik jadwal Radioterapi selanjutnya klik konfirmasi pada tanggal kedatangan.


Untuk kelancaran pelayanan silahkan download aplikasi "KLIK SARDJITO Aja" pada tautan https://s.id/kliksardjitoaja
Terimakasih atas kepercayaan Anda untuk memilih kami sebagai mitra untuk Kesehatan Anda.
RSUP Dr. Sardjito
Mitra Terpercaya Menuju Sehat
Mohon tidak membalas pesan ini', '2021-12-23 09:58:31', 42, NULL, NULL),
	(110, 'spare_nomor_efs', '10', '2022-01-03 16:35:25', 1499, 'NOTA DINAS NOMOR : AR.01.01/5.2/856/2023 Permohonan penambahan slot back date 10 per hari', NULL),
	(111, 'max_time_wo_sedasi', '18:00:00', '2022-03-09 09:08:05', 42, NULL, NULL),
	(112, 'reg_end_reg_irj_pagi_tulip', '15:00:00', '2022-04-04 00:30:39', 42, 'reguler 16.00 ramadan 13.00', NULL),
	(113, 'userid_allow_unlimited_input_manual', '4718|7713', '2022-04-22 10:50:12', 823, 'diisi user id. jika lebih dari satu dipisahkan dengan tanda pipa ''|''', NULL),
	(114, 'divisi_radiotherapy', '01280107', '2022-06-03 09:46:04', 6732, 'Divisi radiotherapy yang digunakan di modul radiotherapy', NULL),
	(115, 'kode_radiotherapy', '012801', '2022-06-03 09:46:04', 6732, 'Kode radiotherapy yang digunakan di modul radiotherapy', NULL),
	(116, 'list_prosentase_pajak_bukti_utang', '11,22,3,5,6,12,13,14,15,16,17,18,19,20,21', '2022-06-03 09:46:04', 1268, 'Pajak pada Bukti Utang Supplier', NULL),
	(117, 'support_double_ppn_pajak_bukti_utang', '1', '2022-06-03 09:46:04', 1268, 'Pajak pada Bukti Utang Supplier', NULL),
	(118, 'default_raber_gizi', '20821|1985|2535', NULL, NULL, NULL, NULL),
	(119, 'link_registrasi_online', 'https://pendaftaran.sardjito.co.id', '2022-06-03 09:46:04', 1268, 'Alamat Pendaftaran Online', NULL),
	(120, 'aplikasi_portal_pasien', 'Klik Sardjito Aja', '2022-06-03 09:46:04', 1268, 'Aplikasi Portal Pasien', NULL),
	(121, 'cetak_bukti_registrasi_apm', '0', '2022-06-03 09:46:04', 42, 'APM UMUM - IKS | Setting Cetak Bukti Registrasi', NULL),
	(122, 'kirim_bukti_registrasi_apm', '1', '2022-06-03 09:46:04', 42, 'APM UMUM - IKS | Setting Kirim WA Bukti Registrasi', NULL),
	(123, 'kirim_tracer_registrasi_apm', '0', '2022-06-03 09:46:04', 42, 'APM UMUM - IKS | Setting Kirim Tracer Bukti Registrasi APM Umum', NULL),
	(124, 'subject_email_user_penelitian', '0', '2023-06-08 09:01:20', 42, 'Subject Untuk Kirim Email User dan Password Penelitian', NULL),
	(125, 'content_email_user_penelitian', '0', '2023-06-08 09:01:20', 42, 'Content Untuk Kirim Email User dan Password Penelitian', NULL),
	(126, 'jumlah_spare_nomor_antrian_registrasi', '2', '2023-06-26 14:52:44', 42, 'Nomor antrian dokter di registrasi akan lompat dimulai dari value ini+1', NULL),
	(127, 'rujukan_swab_admisi', 'Poliklinik ILT', '2019-01-30 08:39:57', 42, 'RESERVASI RAWAT INAP - Cetak Pengantar Swab', NULL),
	(128, 'reg_end_reg_online_hari_h', '15:00:00', '2023-08-03 14:55:02', 42, 'reguler 15.00 ramadan 13.00', NULL),
	(129, 'template_notif_wa_penelitian_lolos_verif', 'Yth {nama_peneliti} kami informasikan bahwa pengajuan penelitian anda dengan nomor {no_penelitian} tanggal {tanggal_insert} dengan judul penelitian *{judul_penelitian}* telah melalui verifikasi dan data/berkas telah dinyatakan *lengkap*. Mohon menunggu proses perijinan internal kami. \n Terima kasih', '2023-08-04 13:37:08', 42, 'Format WhatsApp ketika status verifikasi penelitian berubah', NULL),
	(130, 'template_notif_wa_penelitian_selesai', 'Yth {nama_peneliti} kami informasikan bahwa pengajuan penelitian anda dengan nomor {no_penelitian} tanggal {tanggal_insert} dengan judul penelitian *{judul_penelitian}* telah *diterima*.< \n Proses perijinan telah selesai, silahkan  menghubungi petugas pelayanan penelitian bagian Diklit untuk proses tindak lanjut pada pesawat *(0274) 518669* atau *(0274) 587333 Ext.1426* \n( akan diberikan Ijin Penelitian dan Pengantar Pengambilan data serta Virtual Account untuk proses administrasi)', '2023-08-04 15:40:52', 42, 'Format WhatsApp ketika status verifikasi penelitian berubah', NULL),
	(131, 'template_notif_wa_penelitian_ditolak', 'Yth {nama_peneliti} kami informasikan bahwa pengajuan penelitian anda dengan nomor {no_penelitian} tanggal {tanggal_insert} dengan judul penelitian *{judul_penelitian}* untuk saat ini belum bisa kami fasilitasi dengan alasan {alasan}. Terima Kasih', '2023-08-04 15:41:07', 42, 'Format WhatsApp ketika status verifikasi penelitian berubah', NULL),
	(132, 'laporan_rl_1_2', 'tahun%5B%5D=2023&bor%5B%5D=81.88+%25&los%5B%5D=5.75+hari&bto%5B%5D=51.45+kali&toi%5B%5D=1.28+hari&ndr%5B%5D=60+%E2%80%B0&gdr%5B%5D=83+%E2%80%B0&avg%5B%5D=488+', '2023-09-14 13:59:42', 42, NULL, NULL),
	(133, 'counter_resep_dpho_general', '00012', '2023-11-20 10:08:00', 42, 'COUNTER NO RESEP BRIDGING APOTEK BPJS GENERAL', NULL),
	(134, 'counter_resep_dpho_onkologi_rjtl', 'S2180', '2023-10-26 09:25:33', 42, 'COUNTER NO RESEP BRIDGING APOTEK BPJS ONKOLOGI RAWAT JALAN', NULL),
	(135, 'counter_resep_dpho_onkologi_ritl', 'C0000', '2023-10-26 09:25:33', 42, 'COUNTER NO RESEP BRIDGING APOTEK BPJS ONKOLOGI RAWAT INAP', NULL),
	(136, 'counter_resep_dpho_test', 'T0002', '2024-01-05 12:37:00', 42, 'COUNTER NO RESEP BRIDGING APOTEK BPJS TEST', NULL),
	(137, 'reg_end_reg_irj_sore_tulip', '16:00:00', '2024-01-05 11:29:52', 42, 'reguler 17.00 ramadan 15.00', NULL),
	(138, 'reg_end_loket_bpjs', '15:00:00', '2024-03-14 14:09:52', 42, 'JAM SELESAI http://simetris.rss/antrean_bpjs_center reguler 15:30 ramadan 14:30', NULL),
	(139, 'max_hari_ubah_assessment_awal', '3', '2024-04-18 10:08:23', 358, NULL, NULL),
	(140, 'unit_exclude_cek_hari_libur_layanan', '014301', NULL, NULL, NULL, NULL),
	(141, 'jabatan_user_penilaian_akhlak', '2214|2044|2189|942|398|2187|1803|2154|2181|2118|2184|2185|2156|281|2250|2273', '2024-08-11 14:29:23', 4322, NULL, NULL),
	(142, 'ip_db_mmpi', '10.17.2.128|10.17.2.92|10.17.2.93|10.23.1.23|10.17.2.101|10.17.2.103|10.17.2.104', '2019-01-30 08:39:57', 42, 'IP DB MMPI contoh input apabila banyak IP =  xx.xx.xx.10|xx.xx.xx.20|xx.xx.xx.30', NULL),
	(143, 'cetak_bukti_reservasi_tindakan', '2', '2019-01-30 08:39:57', 42, 'RESERVASI JADWAL TINDAKAN - Cetakan (0: Tidak diperlukan, 1: Cetak, 2: Kirim WA)', NULL),
	(144, 'hierarki_file_klaim', '1', '2019-01-30 08:39:57', 42, 'VERIFIKASI BERKAS KLAIM - Hierarki (0: Master sesuai Portal, 1: Klaim-Bulan-Jenis-Date in Single file, 2: Klaim-Bulan-Jenis_date in Multiple Files)', NULL),
	(145, 'registrasi_tanpa_reservasi', '0', '2024-12-24 16:32:45', 42, 'List Ambil Reservasi di registrasi IRNA, 1 = munculkan list kunjungan rujukan, 0 = hanya list reservasi ', NULL),
	(146, 'max_rekap_grouping_sep', '200', '2024-12-24 16:32:45', 42, 'Maksimal jumlah SEP per Rekap, NULL atau 0 = unlimited, ', NULL),
	(147, 'bangsal_maternal', '020802,020803,020805,020217,020218', '2025-01-17 14:53:12', 358, 'List bangsal maternal, di cek untuk EWS', NULL),
	(148, 'bangsal_neonatus', '020801,021003,020219', '2025-01-17 14:53:12', 358, 'List bangsal neonatus, di cek untuk isian vital sign BBLR', NULL),
	(149, 'berkas_hasil_gabung_klaim', '99', '2025-01-17 14:53:12', 358, 'Jenis Berkas Hasil Penggabungan Dokumen Klaim', NULL),
	(150, 'akun_bank_akuntansi', '1101020101|1101020107|1101020102|1101020106|1101020103|1101020105|1101020104', '2019-01-30 08:39:57', 42, 'Akuntansi Keuangan - Akun-akun bank', NULL),
	(151, 'akun_bank_penerimaan', '1101020100', '2019-01-30 08:39:57', 42, 'Akuntansi Keuangan - Akun-akun penerimaan bank', NULL),
	(152, 'reg_end_reg_irj_pagi_sabtu', '11:30:00', '2025-03-01 12:37:48', 42, 'reguler 14.00 ramadan 11.30', NULL),
	(153, 'tgl_cut_off_pencatatan_eksternal_uptd', NULL, '2026-01-29 10:25:47.258524', 6742, NULL, NULL),
	(154, 'vol_min_cut_off_pencatatan_eksternal_uptd', NULL, '2026-01-29 10:25:47.258524', 6742, NULL, NULL),
	(155, 'vol_max_cut_off_pencatatan_eksternal_uptd', NULL, '2026-01-29 10:25:47.258524', 6742, NULL, NULL),
	(156, 'jns_drh_cut_off_pencatatan_eksternal_uptd', '', '2026-01-29 10:25:47.258524', 6742, NULL, NULL),
	(157, 'is_nat_cut_off_pencatatan_eksternal_uptd', '0', '2026-01-29 10:25:47.258524', 6742, NULL, NULL),
	(158, 'is_not_expired_cut_off_pencatatan_eksternal_uptd', '0', '2026-01-29 10:25:47.258524', 6742, NULL, NULL),
	(159, 'tgl_cut_off_packing_eksternal_uptd', NULL, '2026-01-29 00:00:00', 6742, NULL, NULL),
	(160, 'vol_min_cut_off_packing_eksternal_uptd', NULL, '2026-01-29 00:00:00', 6742, NULL, NULL),
	(161, 'vol_max_cut_off_packing_eksternal_uptd', NULL, '2026-01-29 00:00:00', 6742, NULL, NULL),
	(162, 'jns_drh_cut_off_packing_eksternal_uptd', '', '2026-01-29 00:00:00', 6742, NULL, NULL),
	(163, 'is_nat_cut_off_packing_eksternal_uptd', '0', '2026-01-29 00:00:00', 6742, NULL, NULL),
	(164, 'is_not_expired_cut_off_packing_eksternal_uptd', '0', '2026-01-29 00:00:00', 6742, NULL, NULL),
	(165, 'default_kode_binatu', '0420', '2025-05-27 14:01:11', 6735, NULL, NULL),
	(166, 'allow_notifikasi_wa_rajal', '0', '2025-05-27 14:01:11', 6735, NULL, NULL),
	(167, 'is_validasi_input_jam_monitoring_operasi', '1', '2025-07-16 09:00:32', 6735, NULL, NULL),
	(168, 'kamar_exclude_validasi_jam_signin', '04210401', '2025-07-31 13:52:05', 358, NULL, NULL),
	(169, 'kode_rehab_medik', '014401|014402', NULL, NULL, NULL, NULL),
	(170, 'tindakan_rohaniawan', '01.09.029|01.23.034|01.22.1078|01.22.1079|01.22.1080', NULL, NULL, NULL, NULL),
	(171, 'res_allow_rsvp_via_igd', '1', '2025-10-06 09:08:02', 42, 'RESERVASI RANAP IGD - Buka fitur Reservasi via IGD', NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
