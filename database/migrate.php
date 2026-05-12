#!/usr/bin/env php
<?php
/**
 * SIMETRISS TRANS - Database Migration Script
 *
 * Mengimpor semua tabel ke database PostgreSQL dalam urutan yang benar
 * berdasarkan dependensi foreign key.
 *
 * Penggunaan:
 *   php migrate.php
 *   php migrate.php --host=localhost --port=5432 --database=sim_uptd --user=postgres
 *   php migrate.php --host=localhost --port=5432 --database=sim_uptd --user=postgres --password=secret
 *
 * Prasyarat: psql harus tersedia di PATH
 */

// ---------------------------------------------------------------------------
// Parse argumen CLI
// ---------------------------------------------------------------------------
$opts     = getopt('', ['host::', 'port::', 'database::', 'user::', 'password::']);
$dbHost   = $opts['host']     ?? 'localhost';
$port     = $opts['port']     ?? '5432';
$database = $opts['database'] ?? 'sim_uptd';
$user     = $opts['user']     ?? 'postgres';
$password = $opts['password'] ?? '';

$sqlDir = __DIR__ . DIRECTORY_SEPARATOR . 'public';

if ($password !== '') {
    putenv("PGPASSWORD=$password");
}

// ---------------------------------------------------------------------------
// Fungsi eksekusi satu file SQL via psql
// ---------------------------------------------------------------------------
function runSql(string $file, string $label): bool
{
    global $sqlDir, $dbHost, $port, $user, $database;

    $filePath = $sqlDir . DIRECTORY_SEPARATOR . $file;
    if (!file_exists($filePath)) {
        echo "  [SKIP] File tidak ditemukan: $file\n";
        return true;
    }

    echo "  [RUN]  $label";

    $cmd = sprintf(
        'psql -h %s -p %s -U %s -d %s -q -f %s',
        escapeshellarg($dbHost),
        escapeshellarg($port),
        escapeshellarg($user),
        escapeshellarg($database),
        escapeshellarg($filePath)
    );

    $descriptors = [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ];

    $proc = proc_open($cmd, $descriptors, $pipes);
    if (!is_resource($proc)) {
        echo " -- GAGAL (tidak dapat menjalankan psql)\n";
        return false;
    }

    fclose($pipes[0]);
    stream_get_contents($pipes[1]); // stdout (diabaikan)
    $stderr = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    proc_close($proc);

    $stderrLines = explode("\n", str_replace("\r\n", "\n", $stderr));

    $fatalLines = array_filter($stderrLines, function ($line) {
        return strpos($line, 'ERROR:') !== false
            && strpos($line, 'already exists') === false
            && strpos($line, 'duplicate key value') === false;
    });

    if (!empty($fatalLines)) {
        echo " -- GAGAL\n";
        foreach ($fatalLines as $line) {
            echo "    $line\n";
        }
        return false;
    }

    $skipCount = count(array_filter($stderrLines, function ($line) {
        return strpos($line, 'already exists') !== false
            || strpos($line, 'duplicate key value') !== false;
    }));

    if ($skipCount > 0) {
        echo " -- OK (skip: $skipCount)\n";
    } else {
        echo " -- OK\n";
    }

    return true;
}

// ---------------------------------------------------------------------------
// URUTAN EKSEKUSI (topological sort berdasarkan foreign key constraints)
// ---------------------------------------------------------------------------
$files = [

    // -----------------------------------------------------------------------
    // LEVEL 0 — Tabel tanpa foreign key (root tables / reference tables)
    // -----------------------------------------------------------------------
    ['file' => 'table-cache.sql',                        'label' => 'cache'],
    ['file' => 'table-ci_sessions7.sql',                 'label' => 'ci_sessions7'],
    ['file' => 'table-mst_application.sql',              'label' => 'mst_application'],
    ['file' => 'table-mst_barang.sql',                   'label' => 'mst_barang'],
    ['file' => 'table-mst_group.sql',                    'label' => 'mst_group'],
    ['file' => 'table-mst_group_user.sql',               'label' => 'mst_group_user'],
    ['file' => 'table-mst_isian.sql',                    'label' => 'mst_isian'],
    ['file' => 'table-mst_kategori_emr.sql',             'label' => 'mst_kategori_emr'],
    ['file' => 'table-mst_kriteria_jawaban.sql',         'label' => 'mst_kriteria_jawaban'],
    ['file' => 'table-mst_kuisioner_uptd.sql',           'label' => 'mst_kuisioner_uptd'],
    ['file' => 'table-mst_modul.sql',                    'label' => 'mst_modul'],
    ['file' => 'table-mst_pabrik.sql',                   'label' => 'mst_pabrik'],
    ['file' => 'table-mst_pegawai.sql',                  'label' => 'mst_pegawai'],
    ['file' => 'table-mst_penerima_donor_uptd.sql',      'label' => 'mst_penerima_donor_uptd'],
    ['file' => 'table-mst_ppkrs.sql',                    'label' => 'mst_ppkrs'],
    ['file' => 'table-mst_privileges.sql',               'label' => 'mst_privileges'],
    ['file' => 'table-mst_produk.sql',                   'label' => 'mst_produk'],
    ['file' => 'table-mst_rs.sql',                       'label' => 'mst_rs'],
    ['file' => 'table-mst_setting_general.sql',          'label' => 'mst_setting_general'],
    ['file' => 'table-mst_tab_utama.sql',                'label' => 'mst_tab_utama'],
    ['file' => 'table-mst_unit.sql',                     'label' => 'mst_unit'],
    ['file' => 'table-mst_user.sql',                     'label' => 'mst_user'],

    // Reference tables (no deps)
    ['file' => 'table-ref_agama.sql',                    'label' => 'ref_agama'],
    ['file' => 'table-ref_alasan.sql',                   'label' => 'ref_alasan'],
    ['file' => 'table-ref_alasan_cekal_donor_darah.sql', 'label' => 'ref_alasan_cekal_donor_darah'],
    ['file' => 'table-ref_alat_uptd.sql',                'label' => 'ref_alat_uptd'],
    ['file' => 'table-ref_antikogulan_labu_darah.sql',   'label' => 'ref_antikogulan_labu_darah'],
    ['file' => 'table-ref_bahasa.sql',                   'label' => 'ref_bahasa'],
    ['file' => 'table-ref_cara_bayar.sql',               'label' => 'ref_cara_bayar'],
    ['file' => 'table-ref_cetak_dok.sql',                'label' => 'ref_cetak_dok'],
    ['file' => 'table-ref_formasi_tindakan.sql',         'label' => 'ref_formasi_tindakan'],
    ['file' => 'table-ref_goldar.sql',                   'label' => 'ref_goldar'],
    ['file' => 'table-ref_grade_uji_golongan_darah.sql', 'label' => 'ref_grade_uji_golongan_darah'],
    ['file' => 'table-ref_grade_uji_serasi.sql',         'label' => 'ref_grade_uji_serasi'],
    ['file' => 'table-ref_jenis_darah.sql',              'label' => 'ref_jenis_darah'],
    ['file' => 'table-ref_jenis_indikasi_transfusi.sql', 'label' => 'ref_jenis_indikasi_transfusi'],
    ['file' => 'table-ref_jenis_kamar_kemkes.sql',       'label' => 'ref_jenis_kamar_kemkes'],
    ['file' => 'table-ref_jenis_kantong_uptd.sql',       'label' => 'ref_jenis_kantong_uptd'],
    ['file' => 'table-ref_jenis_ketenagakerjaan.sql',    'label' => 'ref_jenis_ketenagakerjaan'],
    ['file' => 'table-ref_jenis_rs.sql',                 'label' => 'ref_jenis_rs'],
    ['file' => 'table-ref_kategori_berita_rs.sql',       'label' => 'ref_kategori_berita_rs'],
    ['file' => 'table-ref_kategori_uji_sample_uptd.sql', 'label' => 'ref_kategori_uji_sample_uptd'],
    ['file' => 'table-ref_kelas.sql',                    'label' => 'ref_kelas'],
    ['file' => 'table-ref_kelurahan.sql',                'label' => 'ref_kelurahan'],
    ['file' => 'table-ref_kesadaran.sql',                'label' => 'ref_kesadaran'],
    ['file' => 'table-ref_klasifikasi_rs.sql',           'label' => 'ref_klasifikasi_rs'],
    ['file' => 'table-ref_kotakab.sql',                  'label' => 'ref_kotakab'],
    ['file' => 'table-ref_lokasi_proses_uptd.sql',       'label' => 'ref_lokasi_proses_uptd'],
    ['file' => 'table-ref_marital.sql',                  'label' => 'ref_marital'],
    ['file' => 'table-ref_negara.sql',                   'label' => 'ref_negara'],
    ['file' => 'table-ref_pekerjaan.sql',                'label' => 'ref_pekerjaan'],
    ['file' => 'table-ref_penangguhan_donor.sql',        'label' => 'ref_penangguhan_donor'],
    ['file' => 'table-ref_pendidikan.sql',               'label' => 'ref_pendidikan'],
    ['file' => 'table-ref_printer.sql',                  'label' => 'ref_printer'],
    ['file' => 'table-ref_propinsi.sql',                 'label' => 'ref_propinsi'],
    ['file' => 'table-ref_reagan_skrining_darah.sql',    'label' => 'ref_reagan_skrining_darah'],
    ['file' => 'table-ref_reaksi_transfusi_darah.sql',   'label' => 'ref_reaksi_transfusi_darah'],
    ['file' => 'table-ref_skrining_tes_darah.sql',       'label' => 'ref_skrining_tes_darah'],
    ['file' => 'table-ref_status_kunj_pasien.sql',       'label' => 'ref_status_kunj_pasien'],
    ['file' => 'table-ref_status_pegawai.sql',           'label' => 'ref_status_pegawai'],
    ['file' => 'table-ref_suku.sql',                     'label' => 'ref_suku'],
    ['file' => 'table-ref_tekanan_darah_basal.sql',      'label' => 'ref_tekanan_darah_basal'],
    ['file' => 'table-ref_tipe_transfusi_thalass.sql',   'label' => 'ref_tipe_transfusi_thalass'],
    ['file' => 'table-ref_volume_labu_darah.sql',        'label' => 'ref_volume_labu_darah'],

    // Histori / setting / trans tanpa FK
    ['file' => 'table-hist_ubah_password_user.sql',      'label' => 'hist_ubah_password_user'],
    ['file' => 'table-map_formasi_dkt.sql',              'label' => 'map_formasi_dkt'],
    ['file' => 'table-map_isian_jawaban.sql',            'label' => 'map_isian_jawaban'],
    ['file' => 'table-map_isian_kategori.sql',           'label' => 'map_isian_kategori'],
    ['file' => 'table-set_file_sharing_server.sql',      'label' => 'set_file_sharing_server'],
    ['file' => 'table-set_konstanta_tabel.sql',          'label' => 'set_konstanta_tabel'],
    ['file' => 'table-trans_action.sql',                 'label' => 'trans_action'],
    ['file' => 'table-trans_berita_rs.sql',              'label' => 'trans_berita_rs'],
    //['file' => 'table-trans_det_notifikasi_sistem.sql',  'label' => 'trans_det_notifikasi_sistem'],
    ['file' => 'table-trans_hist_ubah_labu_darah.sql',   'label' => 'trans_hist_ubah_labu_darah'],
    ['file' => 'table-trans_isian_pasien.sql',           'label' => 'trans_isian_pasien'],
    ['file' => 'table-trans_kegiatan_uptd.sql',          'label' => 'trans_kegiatan_uptd'],
    ['file' => 'table-trans_ketenagakerjaan.sql',        'label' => 'trans_ketenagakerjaan'],
    ['file' => 'table-trans_kirim_labu_darah_uptd.sql',  'label' => 'trans_kirim_labu_darah_uptd'],
    ['file' => 'table-trans_konfirm_darah_antibodi.sql', 'label' => 'trans_konfirm_darah_antibodi'],
    ['file' => 'table-trans_med_check_pendonor.sql',     'label' => 'trans_med_check_pendonor'],
    ['file' => 'table-trans_mr_pj_dokter_ply.sql',       'label' => 'trans_mr_pj_dokter_ply'],
    //['file' => 'table-trans_notifikasi_sistem.sql',      'label' => 'trans_notifikasi_sistem'],
    ['file' => 'table-trans_pci_ambil_darah.sql',        'label' => 'trans_pci_ambil_darah'],
    ['file' => 'table-trans_penerimaan_labu_darah.sql',  'label' => 'trans_penerimaan_labu_darah'],
    ['file' => 'table-trans_pengumuman_rs.sql',          'label' => 'trans_pengumuman_rs'],
    ['file' => 'table-trans_privileges.sql',             'label' => 'trans_privileges'],
    ['file' => 'table-trans_reaksi_transfusi.sql',       'label' => 'trans_reaksi_transfusi'],
    ['file' => 'table-trans_request_donor.sql',          'label' => 'trans_request_donor'],
    ['file' => 'table-trans_status_kunj_pasien.sql',     'label' => 'trans_status_kunj_pasien'],
    ['file' => 'table-trans_terima_labu_darah_uptd.sql', 'label' => 'trans_terima_labu_darah_uptd'],
    ['file' => 'table-trans_transfusi_pas_thalass.sql',  'label' => 'trans_transfusi_pas_thalass'],
    ['file' => 'table-trans_ubah_labu_darah.sql',        'label' => 'trans_ubah_labu_darah'],
    ['file' => 'table-trans_uji_cocok_serasi_uptd.sql',  'label' => 'trans_uji_cocok_serasi_uptd'],
    ['file' => 'table-det_trans_konfirm_darah.sql',      'label' => 'det_trans_konfirm_darah'],

    // -----------------------------------------------------------------------
    // LEVEL 1 — Bergantung hanya pada Level 0
    // -----------------------------------------------------------------------
    ['file' => 'table-ref_kecamatan.sql',                'label' => 'ref_kecamatan  (-> ref_kotakab)'],
    ['file' => 'table-ref_uji_golongan_darah_uptd.sql',  'label' => 'ref_uji_golongan_darah_uptd  (-> ref_kategori_uji_sample_uptd)'],
    ['file' => 'table-ref_status_labu_uptd.sql',         'label' => 'ref_status_labu_uptd  (-> mst_user)'],
    ['file' => 'table-set_printer_komp.sql',             'label' => 'set_printer_komp  (-> ref_printer)'],
    ['file' => 'table-set_printer_unit.sql',             'label' => 'set_printer_unit  (-> ref_printer)'],
    ['file' => 'table-hist_ubah_mst_unit.sql',           'label' => 'hist_ubah_mst_unit  (-> mst_unit)'],
    ['file' => 'table-mst_ruang_rs.sql',                 'label' => 'mst_ruang_rs  (-> mst_unit)'],
    ['file' => 'table-mst_smf.sql',                      'label' => 'mst_smf  (-> mst_unit)'],
    ['file' => 'table-mst_unit_instalasi.sql',           'label' => 'mst_unit_instalasi  (-> mst_unit)'],
    ['file' => 'table-mst_produk_labu_darah.sql',        'label' => 'mst_produk_labu_darah  (-> mst_produk)'],
    ['file' => 'table-mst_tempat_cooler_barang_rs.sql',  'label' => 'mst_tempat_cooler_barang_rs  (-> mst_barang)'],
    ['file' => 'table-mst_kantong_labu_darah.sql',       'label' => 'mst_kantong_labu_darah  (-> mst_barang, ref_antikogulan_labu_darah, ref_jenis_kantong_uptd)'],
    ['file' => 'table-mst_kelompok_donor_darah.sql',     'label' => 'mst_kelompok_donor_darah  (-> ref_propinsi, ref_kotakab)'],
    ['file' => 'table-mst_uptd.sql',                     'label' => 'mst_uptd  (-> ref_propinsi, ref_kotakab)'],
    ['file' => 'table-mst_instansi_luar.sql',            'label' => 'mst_instansi_luar  (-> ref_propinsi, ref_kotakab, ref_negara)'],
    ['file' => 'table-mst_pasien.sql',                   'label' => 'mst_pasien  (-> ref_propinsi, ref_kotakab, ref_kelurahan, ref_agama, ref_goldar, ref_negara, ref_pekerjaan)'],
    ['file' => 'table-mst_pendonor_darah.sql',           'label' => 'mst_pendonor_darah  (-> ref_goldar, ref_negara, ref_propinsi, ref_kotakab, ref_kelurahan, ref_pekerjaan, ref_agama, ref_alasan_cekal_donor_darah)'],
    ['file' => 'table-trans_uji_golongan_darah_uptd.sql','label' => 'trans_uji_golongan_darah_uptd  (-> ref_goldar)'],
    ['file' => 'table-trans_registrasi_keluar.sql',      'label' => 'trans_registrasi_keluar  (-> ref_alasan)'],
    ['file' => 'table-trans_skrining_labu_darah.sql',    'label' => 'trans_skrining_labu_darah  (-> ref_skrining_tes_darah, ref_reagan_skrining_darah, ref_alat_uptd, ref_penangguhan_donor, ref_alasan_cekal_donor_darah)'],
    ['file' => 'table-trans_isian_uptd.sql',             'label' => 'trans_isian_uptd  (-> mst_kuisioner_uptd)'],

    // -----------------------------------------------------------------------
    // LEVEL 2 — Bergantung pada Level 0 & 1
    // -----------------------------------------------------------------------
    ['file' => 'table-map_dokter_unit_instalasi.sql',    'label' => 'map_dokter_unit_instalasi  (-> mst_unit_instalasi)'],
    ['file' => 'table-mst_ruang.sql',                    'label' => 'mst_ruang  (-> mst_smf, mst_unit, mst_unit_instalasi)'],
    ['file' => 'table-ref_kode_kunj_berulang.sql',       'label' => 'ref_kode_kunj_berulang  (-> mst_unit_instalasi)'],
    ['file' => 'table-set_default_ruang_karantina.sql',  'label' => 'set_default_ruang_karantina  (-> mst_ruang_rs)'],
    ['file' => 'table-det_mst_kantong_labu_darah.sql',   'label' => 'det_mst_kantong_labu_darah  (-> mst_kantong_labu_darah)'],
    ['file' => 'table-trans_kirim_labu_darah_ekst.sql',  'label' => 'trans_kirim_labu_darah_ekst  (-> mst_instansi_luar, ref_cara_bayar)'],
    ['file' => 'table-trans_agenda_uptd_mobile.sql',     'label' => 'trans_agenda_uptd_mobile  (-> mst_kelompok_donor_darah)'],
    ['file' => 'table-det_tr_kirim_labu_darah_uptd.sql', 'label' => 'det_tr_kirim_labu_darah_uptd  (-> trans_kirim_labu_darah_uptd, ref_goldar, ref_volume_labu_darah, ref_jenis_kantong_uptd, trans_terima_labu_darah_uptd, ref_lokasi_proses_uptd)'],
    ['file' => 'table-det_tr_kirim_sample_uptd.sql',     'label' => 'det_tr_kirim_sample_uptd  (-> trans_kirim_labu_darah_uptd, trans_terima_labu_darah_uptd, ref_lokasi_proses_uptd)'],
    ['file' => 'table-det_tr_uji_cocok_serasi_uptd.sql', 'label' => 'det_tr_uji_cocok_serasi_uptd  (-> trans_uji_cocok_serasi_uptd, ref_uji_golongan_darah_uptd, ref_grade_uji_serasi)'],
    ['file' => 'table-det_trans_uji_gol_darah_uptd.sql', 'label' => 'det_trans_uji_gol_darah_uptd  (-> trans_uji_golongan_darah_uptd, ref_grade_uji_golongan_darah, ref_uji_golongan_darah_uptd)'],
    ['file' => 'table-trans_dist_labu_darah_ekst.sql',   'label' => 'trans_dist_labu_darah_ekst  (-> mst_tempat_cooler_barang_rs)'],

    // -----------------------------------------------------------------------
    // LEVEL 3 — Bergantung pada Level 0, 1, 2
    // -----------------------------------------------------------------------
    ['file' => 'table-mst_kamar_rawat.sql',              'label' => 'mst_kamar_rawat  (-> ref_kelas, mst_ruang)'],
    ['file' => 'table-trans_kunj_pasien.sql',            'label' => 'trans_kunj_pasien  (-> ref_alasan, mst_smf, mst_unit_instalasi, ref_kelas) [self-ref OK]'],
    ['file' => 'table-trans_request_donor_darah.sql',    'label' => 'trans_request_donor_darah  (-> trans_kegiatan_uptd, ref_kecamatan, ref_goldar, trans_agenda_uptd_mobile, ...)'],
    ['file' => 'table-det_trans_dist_labu_darah_ekst.sql','label' => 'det_trans_dist_labu_darah_ekst  (-> trans_dist_labu_darah_ekst, trans_kirim_labu_darah_ekst)'],

    // -----------------------------------------------------------------------
    // LEVEL 4 — Bergantung pada Level 3
    // -----------------------------------------------------------------------
    ['file' => 'table-trans_ruang_rawat.sql',            'label' => 'trans_ruang_rawat  (-> ref_kelas, mst_kamar_rawat, mst_ruang, mst_smf, ref_alasan) [self-ref OK]'],
    ['file' => 'table-trans_cara_bayar.sql',             'label' => 'trans_cara_bayar  (-> trans_kunj_pasien, ref_kelas, ref_cara_bayar)'],
    ['file' => 'table-trans_pelayanan_pasien.sql',       'label' => 'trans_pelayanan_pasien  (-> trans_kunj_pasien, mst_produk, ref_alasan, mst_unit_instalasi)'],
    ['file' => 'table-trans_stop_hari_rawat.sql',        'label' => 'trans_stop_hari_rawat  (-> trans_kunj_pasien)'],
    ['file' => 'table-trans_penerimaan_darah_luar_rs.sql','label' => 'trans_penerimaan_darah_luar_rs  (-> trans_kunj_pasien, ref_alasan)'],
    ['file' => 'table-trans_transfusi_uptd.sql',         'label' => 'trans_transfusi_uptd  (-> trans_kunj_pasien, mst_pasien, ref_reaksi_transfusi_darah)'],
    ['file' => 'table-hist_trans_mutasi_labu_darah.sql', 'label' => 'hist_trans_mutasi_labu_darah  (-> trans_kunj_pasien, mst_ruang_rs, ref_volume_labu_darah)'],

    // -----------------------------------------------------------------------
    // LEVEL 5 — Bergantung pada Level 4
    // -----------------------------------------------------------------------
    ['file' => 'table-trans_distribusi_labu_darah.sql',  'label' => 'trans_distribusi_labu_darah  (-> ref_alasan, trans_ruang_rawat, ref_reaksi_transfusi_darah, mst_unit_instalasi)'],
    ['file' => 'table-trans_labu_darah.sql',             'label' => 'trans_labu_darah  (-> mst_produk, mst_penerima_donor_uptd, trans_kunj_pasien, trans_pelayanan_pasien, ref_goldar, trans_ruang_rawat, ...)'],
    ['file' => 'table-trans_mr_vital_sign.sql',          'label' => 'trans_mr_vital_sign  (-> trans_transfusi_uptd)'],
    ['file' => 'table-det_trans_transfusi_uptd.sql',     'label' => 'det_trans_transfusi_uptd  (-> trans_transfusi_uptd)'],

    // -----------------------------------------------------------------------
    // LEVEL 6 — Bergantung pada Level 5
    // -----------------------------------------------------------------------
    ['file' => 'table-trans_sample_pasien_labu_darah.sql','label' => 'trans_sample_pasien_labu_darah  (-> trans_labu_darah)'],
    ['file' => 'table-trans_ambil_wo_labu_darah.sql',    'label' => 'trans_ambil_wo_labu_darah  (-> trans_labu_darah)'],
    ['file' => 'table-det_trans_labu_darah.sql',         'label' => 'det_trans_labu_darah  (-> trans_labu_darah, trans_distribusi_labu_darah, trans_pelayanan_pasien)'],

    // -----------------------------------------------------------------------
    // LEVEL 7 — Bergantung pada Level 6
    // -----------------------------------------------------------------------
    ['file' => 'table-trans_crossmatch_uptd.sql',        'label' => 'trans_crossmatch_uptd  (-> mst_penerima_donor_uptd, trans_labu_darah, trans_kunj_pasien, trans_sample_pasien_labu_darah)'],

    // -----------------------------------------------------------------------
    // FUNCTIONS — Dijalankan terakhir (PL/pgSQL lazy-compiled)
    // -----------------------------------------------------------------------
    ['file' => 'function-nvl.sql',                       'label' => 'function: nvl'],
    ['file' => 'function-add_months.sql',                'label' => 'function: add_months'],
    ['file' => 'function-months_between.sql',            'label' => 'function: months_between'],
    ['file' => 'function-f_cek_hak_akses_unit.sql',      'label' => 'function: f_cek_hak_akses_unit'],
    ['file' => 'function-f_get_noreg_dist_eks_uptd.sql', 'label' => 'function: f_get_noreg_dist_eks_uptd'],
    ['file' => 'function-f_get_noreg_pencatatan_uptd.sql','label' => 'function: f_get_noreg_pencatatan_uptd'],
    ['file' => 'function-f_get_no_box_barcode_uptd.sql', 'label' => 'function: f_get_no_box_barcode_uptd'],
    ['file' => 'function-f_get_no_kartu_donor.sql',      'label' => 'function: f_get_no_kartu_donor'],
    ['file' => 'function-f_get_no_labu_darah.sql',       'label' => 'function: f_get_no_labu_darah'],
    ['file' => 'function-f_get_no_wo_labu.sql',          'label' => 'function: f_get_no_wo_labu'],
    ['file' => 'function-lap_b1_donor.sql',              'label' => 'function: lap_b1_donor'],
    ['file' => 'function-lap_b2_donor.sql',              'label' => 'function: lap_b2_donor'],
];

// ---------------------------------------------------------------------------
// EKSEKUSI
// ---------------------------------------------------------------------------
$total   = count($files);
$current = 0;

echo "\n";
echo "============================================================\n";
echo " SIMETRISS TRANS - Database Migration\n";
echo " Target : $user@$dbHost:$port/$database\n";
echo " Files  : $total\n";
echo "============================================================\n\n";

foreach ($files as $item) {
    $current++;
    $pct = (int) round(($current / $total) * 100);
    echo "[$current/$total $pct%]";

    $ok = runSql($item['file'], $item['label']);

    if (!$ok) {
        echo "\nMigrasi dihentikan karena error. Perbaiki file '{$item['file']}' lalu jalankan ulang.\n";
        exit(1);
    }
}

echo "\n============================================================\n";
echo " Migrasi selesai. $total file berhasil dijalankan.\n";
echo "============================================================\n";

// ---------------------------------------------------------------------------
// SEQUENCE — Jalankan sequence/sec.sql setelah semua tabel selesai
// ---------------------------------------------------------------------------
echo "\n============================================================\n";
echo " Menjalankan sequence...\n";
echo "============================================================\n\n";

$seqFile = __DIR__ . DIRECTORY_SEPARATOR . 'sequence' . DIRECTORY_SEPARATOR . 'sec.sql';
if (!file_exists($seqFile)) {
    echo "  [SKIP] File sequence tidak ditemukan: sequence/sec.sql\n";
} else {
    echo "  [RUN]  sequence/sec.sql";

    $cmd = sprintf(
        'psql -h %s -p %s -U %s -d %s -q -f %s',
        escapeshellarg($dbHost),
        escapeshellarg($port),
        escapeshellarg($user),
        escapeshellarg($database),
        escapeshellarg($seqFile)
    );

    $descriptors = [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ];

    $proc = proc_open($cmd, $descriptors, $pipes);
    if (!is_resource($proc)) {
        echo " -- GAGAL (tidak dapat menjalankan psql)\n";
        exit(1);
    }

    fclose($pipes[0]);
    stream_get_contents($pipes[1]);
    $stderr = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    proc_close($proc);

    $stderrLines = explode("\n", str_replace("\r\n", "\n", $stderr));

    $fatalLines = array_filter($stderrLines, function ($line) {
        return strpos($line, 'ERROR:') !== false
            && strpos($line, 'already exists') === false
            && strpos($line, 'duplicate key value') === false;
    });

    if (!empty($fatalLines)) {
        echo " -- GAGAL\n";
        foreach ($fatalLines as $line) {
            echo "    $line\n";
        }
        echo "\nGagal menjalankan sequence/sec.sql\n";
        exit(1);
    }

    $skipCount = count(array_filter($stderrLines, function ($line) {
        return strpos($line, 'already exists') !== false
            || strpos($line, 'duplicate key value') !== false;
    }));

    if ($skipCount > 0) {
        echo " -- OK (skip: $skipCount)\n";
    } else {
        echo " -- OK\n";
    }
}

echo "\n============================================================\n";
echo " Semua proses migrasi selesai.\n";
echo "============================================================\n";
