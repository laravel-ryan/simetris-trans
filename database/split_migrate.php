#!/usr/bin/env php
<?php
/**
 * SIMETRISS TRANS - Database Migration Splitter
 *
 * Membaca file SQL existing di database/public/ dan memisahkannya menjadi:
 *   1. v2/tables/     — CREATE TABLE IF NOT EXISTS (DDL murni, tanpa FK constraint)
 *   2. v2/constraints/ — ALTER TABLE ADD CONSTRAINT (FK constraints)
 *   3. v2/seeds/      — INSERT ... ON CONFLICT ... DO UPDATE (upsert)
 *
 * File v1/v2/functions/*.sql hanya di-copy (sudah pakai CREATE OR REPLACE).
 * File sequence/sec.sql di-copy ke v2/sequences/.
 *
 * Penggunaan:
 *   php split_migrate.php
 *   php split_migrate.php --dry-run     (hanya tampilkan apa yang akan dilakukan)
 */

$dryRun = in_array('--dry-run', $argv);

$sourceDir = __DIR__ . DIRECTORY_SEPARATOR . 'public';
$v2Dir     = $sourceDir . DIRECTORY_SEPARATOR . 'v2';

// ---------------------------------------------------------------------------
// Nomor prefix per file (berdasarkan topological order dari migrate.php)
// Ini memastikan urutan eksekusi yang benar untuk fase seeds
// ---------------------------------------------------------------------------
function getPrefixOrder(): array
{
    return [
        // Level 0 — Root/reference tables (prefix 001-099)
        'table-cache'                        => '001',
        'table-ci_sessions7'                 => '002',
        'table-mst_application'              => '003',
        'table-mst_barang'                   => '004',
        'table-mst_group'                    => '005',
        'table-mst_group_user'               => '006',
        'table-mst_isian'                    => '007',
        'table-mst_kategori_emr'             => '008',
        'table-mst_kriteria_jawaban'         => '009',
        'table-mst_kuisioner_uptd'           => '010',
        'table-mst_modul'                    => '011',
        'table-mst_pabrik'                   => '012',
        'table-mst_pegawai'                  => '013',
        'table-mst_penerima_donor_uptd'      => '014',
        'table-mst_ppkrs'                    => '015',
        'table-mst_privileges'               => '016',
        'table-mst_produk'                   => '017',
        'table-mst_rs'                       => '018',
        'table-mst_setting_general'          => '019',
        'table-mst_tab_utama'                => '020',
        'table-mst_unit'                     => '021',
        'table-mst_user'                     => '022',
        'table-ref_agama'                    => '023',
        'table-ref_alasan'                   => '024',
        'table-ref_alasan_cekal_donor_darah' => '025',
        'table-ref_alat_uptd'                => '026',
        'table-ref_antikogulan_labu_darah'   => '027',
        'table-ref_bahasa'                   => '028',
        'table-ref_cara_bayar'               => '029',
        'table-ref_cetak_dok'                => '030',
        'table-ref_formasi_tindakan'         => '031',
        'table-ref_goldar'                   => '032',
        'table-ref_grade_uji_golongan_darah' => '033',
        'table-ref_grade_uji_serasi'         => '034',
        'table-ref_jenis_darah'              => '035',
        'table-ref_jenis_indikasi_transfusi' => '036',
        'table-ref_jenis_kamar_kemkes'       => '037',
        'table-ref_jenis_kantong_uptd'       => '038',
        'table-ref_jenis_ketenagakerjaan'    => '039',
        'table-ref_jenis_rs'                 => '040',
        'table-ref_kategori_berita_rs'       => '041',
        'table-ref_kategori_uji_sample_uptd' => '042',
        'table-ref_kelas'                    => '043',
        'table-ref_kelurahan'                => '044',
        'table-ref_kesadaran'                => '045',
        'table-ref_klasifikasi_rs'           => '046',
        'table-ref_kotakab'                  => '047',
        'table-ref_lokasi_proses_uptd'       => '048',
        'table-ref_marital'                  => '049',
        'table-ref_negara'                   => '050',
        'table-ref_pekerjaan'                => '051',
        'table-ref_penangguhan_donor'        => '052',
        'table-ref_pendidikan'               => '053',
        'table-ref_printer'                  => '054',
        'table-ref_propinsi'                 => '055',
        'table-ref_reagan_skrining_darah'    => '056',
        'table-ref_reaksi_transfusi_darah'   => '057',
        'table-ref_skrining_tes_darah'       => '058',
        'table-ref_status_kunj_pasien'       => '059',
        'table-ref_status_pegawai'           => '060',
        'table-ref_suku'                     => '061',
        'table-ref_tekanan_darah_basal'      => '062',
        'table-ref_tipe_transfusi_thalass'   => '063',
        'table-ref_volume_labu_darah'        => '064',
        'table-hist_ubah_password_user'      => '065',
        'table-map_formasi_dkt'              => '066',
        'table-map_isian_jawaban'            => '067',
        'table-map_isian_kategori'           => '068',
        'table-set_file_sharing_server'      => '069',
        'table-set_konstanta_tabel'          => '070',
        'table-trans_action'                 => '071',
        'table-trans_berita_rs'              => '072',
        'table-trans_hist_ubah_labu_darah'   => '073',
        'table-trans_isian_pasien'           => '074',
        'table-trans_kegiatan_uptd'          => '075',
        'table-trans_ketenagakerjaan'        => '076',
        'table-trans_kirim_labu_darah_uptd'  => '077',
        'table-trans_konfirm_darah_antibodi' => '078',
        'table-trans_med_check_pendonor'     => '079',
        'table-trans_mr_pj_dokter_ply'       => '080',
        'table-trans_pci_ambil_darah'        => '081',
        'table-trans_penerimaan_labu_darah'  => '082',
        'table-trans_pengumuman_rs'          => '083',
        'table-trans_privileges'             => '084',
        'table-trans_reaksi_transfusi'       => '085',
        'table-trans_request_donor'          => '086',
        'table-trans_status_kunj_pasien'     => '087',
        'table-trans_terima_labu_darah_uptd' => '088',
        'table-trans_transfusi_pas_thalass'  => '089',
        'table-trans_ubah_labu_darah'        => '090',
        'table-trans_uji_cocok_serasi_uptd'  => '091',
        'table-det_trans_konfirm_darah'      => '092',
        // Orphan files (exist on disk but not in original array)
        'table-trans_notifikasi_sistem'      => '093',
        'table-trans_det_notifikasi_sistem'  => '094',
        'table-trans_unit_pegawai'           => '095',
        'table-ref_kategori_ply'             => '096',

        // Level 1 (prefix 100-129)
        'table-ref_kecamatan'                => '100',
        'table-ref_uji_golongan_darah_uptd'  => '101',
        'table-ref_status_labu_uptd'         => '102',
        'table-set_printer_komp'             => '103',
        'table-set_printer_unit'             => '104',
        'table-hist_ubah_mst_unit'           => '105',
        'table-mst_ruang_rs'                 => '106',
        'table-mst_smf'                      => '107',
        'table-mst_unit_instalasi'           => '108',
        'table-mst_produk_labu_darah'        => '109',
        'table-mst_tempat_cooler_barang_rs'  => '110',
        'table-mst_kantong_labu_darah'       => '111',
        'table-mst_kelompok_donor_darah'     => '112',
        'table-mst_uptd'                     => '113',
        'table-mst_instansi_luar'            => '114',
        'table-mst_pasien'                   => '115',
        'table-mst_pendonor_darah'           => '116',
        'table-trans_uji_golongan_darah_uptd'=> '117',
        'table-trans_registrasi_keluar'      => '118',
        'table-trans_skrining_labu_darah'    => '119',
        'table-trans_isian_uptd'             => '120',

        // Level 2 (prefix 130-149)
        'table-map_dokter_unit_instalasi'    => '130',
        'table-mst_ruang'                    => '131',
        'table-ref_kode_kunj_berulang'       => '132',
        'table-set_default_ruang_karantina'  => '133',
        'table-det_mst_kantong_labu_darah'   => '134',
        'table-trans_kirim_labu_darah_ekst'  => '135',
        'table-trans_agenda_uptd_mobile'     => '136',
        'table-det_tr_kirim_labu_darah_uptd' => '137',
        'table-det_tr_kirim_sample_uptd'     => '138',
        'table-det_tr_uji_cocok_serasi_uptd' => '139',
        'table-det_trans_uji_gol_darah_uptd' => '140',
        'table-trans_dist_labu_darah_ekst'   => '141',

        // Level 3 (prefix 150-159)
        'table-mst_kamar_rawat'              => '150',
        'table-trans_kunj_pasien'            => '151',
        'table-trans_request_donor_darah'    => '152',
        'table-det_trans_dist_labu_darah_ekst'=> '153',

        // Level 4 (prefix 160-169)
        'table-trans_ruang_rawat'            => '160',
        'table-trans_cara_bayar'             => '161',
        'table-trans_pelayanan_pasien'       => '162',
        'table-trans_stop_hari_rawat'        => '163',
        'table-trans_penerimaan_darah_luar_rs'=> '164',
        'table-trans_transfusi_uptd'         => '165',
        'table-hist_trans_mutasi_labu_darah' => '166',

        // Level 5 (prefix 170-179)
        'table-trans_distribusi_labu_darah'  => '170',
        'table-trans_labu_darah'             => '171',
        'table-trans_mr_vital_sign'          => '172',
        'table-det_trans_transfusi_uptd'     => '173',

        // Level 6 (prefix 180-189)
        'table-trans_sample_pasien_labu_darah'=> '180',
        'table-trans_ambil_wo_labu_darah'    => '181',
        'table-det_trans_labu_darah'         => '182',

        // Level 7 (prefix 190-199)
        'table-trans_crossmatch_uptd'        => '190',
    ];
}

// ---------------------------------------------------------------------------
// Ekstrak nama tabel dari CREATE TABLE statement
// ---------------------------------------------------------------------------
function extractTableName(string $ddl): ?string
{
    // CREATE TABLE IF NOT EXISTS "table_name" ( ... )
    if (preg_match('/CREATE\s+TABLE\s+IF\s+NOT\s+EXISTS\s+"([^"]+)"/i', $ddl, $m)) {
        return $m[1];
    }
    // CREATE TABLE IF NOT EXISTS table_name ( ... ) — tanpa quotes
    if (preg_match('/CREATE\s+TABLE\s+IF\s+NOT\s+EXISTS\s+(\w[\w.]*)\s*\(/i', $ddl, $m)) {
        return $m[1];
    }
    return null;
}

// ---------------------------------------------------------------------------
// Ekstrak PRIMARY KEY column(s) dari CREATE TABLE
// ---------------------------------------------------------------------------
function extractPrimaryKey(string $ddl): array
{
    $pks = [];

    // PRIMARY KEY di definisi kolom: "col_name" ... PRIMARY KEY
    if (preg_match_all('/"([^"]+)"\s+[^,)]*PRIMARY\s+KEY/i', $ddl, $m)) {
        $pks = array_merge($pks, $m[1]);
    }

    // PRIMARY KEY sebagai constraint: PRIMARY KEY ("col1", "col2")
    if (preg_match('/PRIMARY\s+KEY\s*\(([^)]+)\)/i', $ddl, $m)) {
        $cols = str_getcsv($m[1], ',', '"');
        foreach ($cols as $col) {
            $col = trim($col, ' "');
            if ($col !== '') {
                $pks[] = $col;
            }
        }
    }

    return array_unique($pks);
}

// ---------------------------------------------------------------------------
// Parse CREATE TABLE: ekstrak DDL murni (tanpa FK constraint, tanpa -- comment)
// ---------------------------------------------------------------------------
function extractPureDDL(string $sql): ?string
{
    // Ambil blok CREATE TABLE IF NOT EXISTS ... ;
    if (!preg_match('/(CREATE\s+TABLE\s+IF\s+NOT\s+EXISTS\s+["\w]+\s*\(.*?\)\s*;)/si', $sql, $m)) {
        return null;
    }

    $ddl = $m[1];

    // Hapus baris CONSTRAINT yang mengandung FOREIGN KEY
    // Hapus juga baris yang hanya berupa -- comment
    $lines = explode("\n", $ddl);
    $clean = [];
    foreach ($lines as $line) {
        $trimmed = trim($line);
        // Skip jika ini CONSTRAINT dengan FOREIGN KEY
        if (preg_match('/^\s*CONSTRAINT\s+"[^"]*"\s+FOREIGN\s+KEY/i', $line)) {
            continue;
        }
        // Skip jika ini hanya -- comment line
        if (preg_match('/^\s*--/', $line) && !preg_match('/^\s*--\s*(Table:|Source:|Auto-generated)/', $line)) {
            continue;
        }
        $clean[] = $line;
    }

    $result = implode("\n", $clean);

    // Bersihkan trailing comma sebelum ) — multi-pass untuk nested cases
    $prev = '';
    while ($prev !== $result) {
        $prev = $result;
        $result = preg_replace('/,\s*\)/', "\n)", $result);
    }
    // Bersihkan multiple consecutive newlines
    $result = preg_replace("/\n{3,}/", "\n\n", $result);

    return $result;
}

// ---------------------------------------------------------------------------
// Ekstrak FK constraints dari CREATE TABLE
// ---------------------------------------------------------------------------
function extractFKConstraints(string $sql, string $tableName): array
{
    $constraints = [];

    if (!preg_match('/(CREATE\s+TABLE\s+IF\s+NOT\s+EXISTS\s+["\w]+\s*\(.*?\)\s*;)/si', $sql, $m)) {
        return $constraints;
    }

    $ddl = $m[1];
    $lines = explode("\n", $ddl);

    foreach ($lines as $line) {
        if (preg_match('/^\s*CONSTRAINT\s+("[^"]*")\s+FOREIGN\s+KEY\s*(\([^)]+\))\s+REFERENCES\s+("[^"]+")\s*(\([^)]+\))(.*)/i', $line, $m2)) {
            $constraintName = $m2[1];
            $fkCols         = $m2[2];
            $refTable       = $m2[3];
            $refCols        = $m2[4];
            $onClauses      = trim($m2[5]);

            // Bersihkan trailing comma dan whitespace dari onClauses
            $onClauses = trim($onClauses);
            $onClauses = rtrim($onClauses, ', ');
            $onClauses = trim($onClauses);

            $alter = sprintf(
                'ALTER TABLE "%s" ADD CONSTRAINT %s FOREIGN KEY %s REFERENCES %s %s%s;',
                $tableName,
                $constraintName,
                $fkCols,
                $refTable,
                $refCols,
                $onClauses !== '' ? ' ' . $onClauses : ''
            );

            // Clean up whitespace
            $alter = preg_replace('/\s+/', ' ', $alter);
            $constraints[] = $alter;
        }
    }

    return $constraints;
}

// ---------------------------------------------------------------------------
// Ekstrak INSERT statements dan konversi ke upsert
// ---------------------------------------------------------------------------
function extractUpsertInserts(string $sql, string $tableName, array $pkColumns): array
{
    $inserts = [];

    // Cari semua INSERT INTO untuk tabel ini
    // Pattern: INSERT INTO ["table"] (...) VALUES (...);
    // Atau: INSERT INTO "table" (...) VALUES (...), (...), ...;

    $quotedTable = preg_quote($tableName, '/');
    $pattern = '/INSERT\s+INTO\s+(?:"' . $quotedTable . '"|' . $quotedTable . ')\s*\(([^)]+)\)\s*VALUES\s*\(([^;]+)\)\s*;/si';

    if (!preg_match_all($pattern, $sql, $matches, PREG_SET_ORDER)) {
        // Coba pattern multi-row: VALUES (...), (...), ...
        $pattern2 = '/INSERT\s+INTO\s+(?:"' . $quotedTable . '"|' . $quotedTable . ')\s*\(([^)]+)\)\s*VALUES\s*(.+?)\s*;/si';
        if (preg_match_all($pattern2, $sql, $matches2, PREG_SET_ORDER)) {
            foreach ($matches2 as $m2) {
                $columns   = $m2[1];
                $valuesRaw = $m2[2];

                // Parse multi-row values: (...), (...), ...
                if (preg_match_all('/\(([^)]+)\)/', $valuesRaw, $valMatches)) {
                    foreach ($valMatches[1] as $singleValues) {
                        $inserts[] = buildUpsert($tableName, $columns, $singleValues, $pkColumns);
                    }
                }
            }
        }
        return $inserts;
    }

    foreach ($matches as $m) {
        $columns = $m[1];
        $values  = $m[2];
        $inserts[] = buildUpsert($tableName, $columns, $values, $pkColumns);
    }

    return $inserts;
}

// ---------------------------------------------------------------------------
// Build INSERT ... ON CONFLICT ... DO UPDATE statement
// ---------------------------------------------------------------------------
function buildUpsert(string $tableName, string $columns, string $values, array $pkColumns): string
{
    $colsList    = trim($columns);
    $valsList    = trim($values);

    $insert = sprintf(
        'INSERT INTO "%s" (%s) VALUES (%s)',
        $tableName,
        $colsList,
        $valsList
    );

    if (empty($pkColumns)) {
        // Tidak ada PK → ON CONFLICT DO NOTHING
        return $insert . ' ON CONFLICT DO NOTHING;';
    }

    // Build ON CONFLICT (pk1, pk2) DO UPDATE SET col = EXCLUDED.col
    $pkList = '"' . implode('", "', $pkColumns) . '"';

    // Ambil daftar kolom (tanpa quotes)
    $colNames = array_map(function ($c) {
        return trim($c, " \t\n\r\"");
    }, explode(',', $colsList));

    $updateSetParts = [];
    foreach ($colNames as $col) {
        $updateSetParts[] = sprintf('"%s" = EXCLUDED."%s"', $col, $col);
    }
    $updateSet = implode(', ', $updateSetParts);

    return $insert . ' ON CONFLICT (' . $pkList . ') DO UPDATE SET ' . $updateSet . ';';
}

// ---------------------------------------------------------------------------
// Bersihkan konten dari HeidiSQL header/footer
// ---------------------------------------------------------------------------
function stripHeidiSQL(string $sql): string
{
    // Hapus header comment block
    $sql = preg_replace('/^--\s+-+\s*$/m', '', $sql);
    $sql = preg_replace('/^--\s+Host:.*$/m', '', $sql);
    $sql = preg_replace('/^--\s+Server version:.*$/m', '', $sql);
    $sql = preg_replace('/^--\s+Server OS:.*$/m', '', $sql);
    $sql = preg_replace('/^--\s+HeidiSQL Version:.*$/m', '', $sql);

    // Hapus comment "Dumping structure/data for table"
    $sql = preg_replace('/^--\s+Dumping\s+(structure|data)\s+for\s+table.*$/mi', '', $sql);

    // Hapus SET statements (HeidiSQL conditional comments)
    $sql = preg_replace('/^\/\*![\d]+\s+SET\s+.*?\*\/;\s*$/m', '', $sql);

    // Clean up excessive blank lines
    $sql = preg_replace("/\n{3,}/", "\n\n", $sql);

    return trim($sql);
}

// ---------------------------------------------------------------------------
// MAIN: Proses semua file table-*.sql
// ---------------------------------------------------------------------------
$prefixOrder = getPrefixOrder();
$tableFiles  = glob($sourceDir . DIRECTORY_SEPARATOR . 'table-*.sql');
sort($tableFiles);

$stats = [
    'tables'      => 0,
    'constraints' => 0,
    'seeds'       => 0,
    'skipped'     => 0,
];

echo "============================================================\n";
echo " SIMETRISS TRANS - Migration Splitter\n";
echo " Sumber: " . $sourceDir . "\n";
echo " Target: " . $v2Dir . "\n";
echo " Mode  : " . ($dryRun ? "DRY RUN (tidak menulis file)" : "WRITE") . "\n";
echo "============================================================\n\n";

foreach ($tableFiles as $filePath) {
    $fileName = basename($filePath, '.sql');
    $prefix   = $prefixOrder[$fileName] ?? null;

    if ($prefix === null) {
        echo "[SKIP]  $fileName — tidak ada dalam prefix order (file orphan baru?)\n";
        $stats['skipped']++;
        continue;
    }

    $sql = file_get_contents($filePath);
    $sql = stripHeidiSQL($sql);

    if (trim($sql) === '') {
        echo "[SKIP]  $fileName — kosong setelah strip\n";
        $stats['skipped']++;
        continue;
    }

    // 1. Ekstrak DDL murni (tanpa FK)
    $ddl = extractPureDDL($sql);
    if ($ddl) {
        $tableName = extractTableName($ddl);
        if (!$tableName) {
            echo "[WARN]  $fileName — tidak bisa ekstrak nama tabel\n";
            $stats['skipped']++;
            continue;
        }

        $ddlFile = $v2Dir . DIRECTORY_SEPARATOR . 'tables' . DIRECTORY_SEPARATOR . $prefix . '-' . $tableName . '.sql';
        $header = "-- Table: $tableName\n-- Auto-generated by split_migrate.php\n-- Source: $fileName.sql\n\n";
        if (!$dryRun) {
            file_put_contents($ddlFile, $header . $ddl . "\n");
        }
        echo "[TABLE] $prefix-$tableName.sql";
        if ($dryRun) echo " (dry-run)";
        echo "\n";
        $stats['tables']++;
    }

    // 2. Ekstrak FK constraints
    $tableName = extractTableName($sql);
    if ($tableName) {
        $fks = extractFKConstraints($sql, $tableName);
        if (!empty($fks)) {
            $fkFile = $v2Dir . DIRECTORY_SEPARATOR . 'constraints' . DIRECTORY_SEPARATOR . $prefix . '-' . $tableName . '.sql';
            $header = "-- Constraints: $tableName\n-- Auto-generated by split_migrate.php\n-- Source: $fileName.sql\n\n";
            if (!$dryRun) {
                file_put_contents($fkFile, $header . implode("\n", $fks) . "\n");
            }
            echo "  [FK]  $prefix-$tableName.sql (" . count($fks) . " constraint)";
            if ($dryRun) echo " (dry-run)";
            echo "\n";
            $stats['constraints']++;
        }
    }

    // 3. Ekstrak INSERT → upsert
    if ($tableName) {
        $pkColumns = $ddl ? extractPrimaryKey($ddl) : [];
        $upserts   = extractUpsertInserts($sql, $tableName, $pkColumns);

        if (!empty($upserts)) {
            $seedFile = $v2Dir . DIRECTORY_SEPARATOR . 'seeds' . DIRECTORY_SEPARATOR . $prefix . '-' . $tableName . '.sql';
            $pkInfo = !empty($pkColumns) ? 'PK: ' . implode(', ', $pkColumns) : 'NO PK';
            $header = "-- Seeds: $tableName ($pkInfo)\n-- Auto-generated by split_migrate.php\n-- Source: $fileName.sql\n\n";
            if (!$dryRun) {
                file_put_contents($seedFile, $header . implode("\n", $upserts) . "\n");
            }
            echo "  [SEED] $prefix-$tableName.sql (" . count($upserts) . " rows)";
            if ($dryRun) echo " (dry-run)";
            echo "\n";
            $stats['seeds']++;
        }
    }
}

// ---------------------------------------------------------------------------
// Proses function-*.sql → v2/functions/
// ---------------------------------------------------------------------------
$funcFiles = glob($sourceDir . DIRECTORY_SEPARATOR . 'function-*.sql');
$funcOrder = [
    'function-nvl'                       => '010',
    'function-add_months'                => '020',
    'function-months_between'            => '030',
    'function-f_cek_hak_akses_unit'      => '040',
    'function-f_get_noreg_dist_eks_uptd' => '050',
    'function-f_get_noreg_pencatatan_uptd'=> '060',
    'function-f_get_no_box_barcode_uptd' => '070',
    'function-f_get_no_kartu_donor'      => '080',
    'function-f_get_no_labu_darah'       => '090',
    'function-f_get_no_wo_labu'          => '100',
    'function-lap_b1_donor'              => '110',
    'function-lap_b2_donor'              => '120',
    // Orphan functions
    'function-f_get_no_crossmatch'       => '130',
    'function-f_get_no_dist_labu_darah'  => '140',
];

echo "\n--- Functions ---\n";
foreach ($funcFiles as $filePath) {
    $fileName = basename($filePath, '.sql');
    $prefix   = $funcOrder[$fileName] ?? '999';
    $funcName = str_replace('function-', '', $fileName);

    $targetFile = $v2Dir . DIRECTORY_SEPARATOR . 'functions' . DIRECTORY_SEPARATOR . $prefix . '-' . $funcName . '.sql';
    if (!$dryRun) {
        copy($filePath, $targetFile);
    }
    echo "[FUNC] $prefix-$funcName.sql";
    if ($dryRun) echo " (dry-run)";
    echo "\n";
}

// ---------------------------------------------------------------------------
// Proses sequence/sec.sql → v2/sequences/
// ---------------------------------------------------------------------------
$seqFile = __DIR__ . DIRECTORY_SEPARATOR . 'sequence' . DIRECTORY_SEPARATOR . 'sec.sql';
if (file_exists($seqFile)) {
    $targetSeq = $v2Dir . DIRECTORY_SEPARATOR . 'sequences' . DIRECTORY_SEPARATOR . '001-sequences.sql';
    if (!$dryRun) {
        copy($seqFile, $targetSeq);
    }
    echo "\n[SEQ]  001-sequences.sql";
    if ($dryRun) echo " (dry-run)";
    echo "\n";
} else {
    echo "\n[SEQ]  File sequence/sec.sql tidak ditemukan.\n";
}

// ---------------------------------------------------------------------------
// Summary
// ---------------------------------------------------------------------------
echo "\n============================================================\n";
echo " SPLIT SUMMARY\n";
echo "============================================================\n";
echo " Tables  : " . $stats['tables'] . "\n";
echo " FK Cons : " . $stats['constraints'] . "\n";
echo " Seeds   : " . $stats['seeds'] . "\n";
echo " Skipped : " . $stats['skipped'] . "\n";
echo " Funcs   : " . count($funcFiles) . "\n";
echo " Seq     : " . (file_exists($seqFile) ? 1 : 0) . "\n";

if ($dryRun) {
    echo "\n** DRY RUN — tidak ada file yang ditulis. **\n";
    echo "   Jalankan tanpa --dry-run untuk menulis file.\n";
} else {
    echo "\nFile telah ditulis ke: $v2Dir\n";
}
echo "============================================================\n";
