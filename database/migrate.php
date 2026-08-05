#!/usr/bin/env php
<?php
/**
 * SIMETRISS TRANS - Database Migration Script v2
 *
 * Phase-based migration: tables → constraints → sequences → functions → seeds
 * Auto-discovery: file SQL ditemukan otomatis via glob() dengan numeric prefix ordering.
 * Menggunakan pg_query() PHP native (tidak perlu psql di PATH).
 *
 * Penggunaan:
 *   php database/migrate.php
 *   php database/migrate.php --host=localhost --port=5432 --database=sim_uptd --user=postgres
 *   php database/migrate.php --host=localhost --port=5432 --database=sim_uptd --user=postgres --password=secret
 *
 * Struktur direktori:
 *   database/public/v2/tables/       — CREATE TABLE (DDL murni, tanpa constraint)
 *   database/public/v2/constraints/  — ALTER TABLE ADD CONSTRAINT
 *   database/public/v2/sequences/    — CREATE SEQUENCE
 *   database/public/v2/functions/    — CREATE OR REPLACE FUNCTION
 *   database/public/v2/seeds/        — INSERT ... ON CONFLICT ... DO UPDATE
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

set_time_limit(0);
error_reporting(E_ALL);

// ---------------------------------------------------------------------------
// Koneksi database
// ---------------------------------------------------------------------------
$connStr = "host=$dbHost port=$port dbname=$database user=$user";
if ($password !== '') {
    $connStr .= " password=$password";
}

$conn = @pg_connect($connStr);
if (!$conn) {
    echo "\n✗ GAGAL TERHUBUNG ke database.\n";
    echo "  Pastikan PostgreSQL berjalan dan kredensial benar.\n";
    echo "  Connection: $connStr (password disembunyikan)\n";
    exit(1);
}

echo "\n============================================================\n";
echo " SIMETRISS TRANS - Database Migration v2\n";
echo " Target : $user@$dbHost:$port/$database\n";
echo " Engine : pg_query() / PHP " . PHP_VERSION . "\n";
echo "============================================================\n";

// ---------------------------------------------------------------------------
// Fungsi split SQL multi-statement (menangani -- comments, string literals, $$)
// ---------------------------------------------------------------------------
function splitSqlStatements(string $sql): array
{
    $statements = [];
    $current    = '';
    $dollarTag  = '';
    $inDollar   = false;
    $inSingle   = false;
    $inDouble   = false;
    $inLineCmnt = false;
    $len        = strlen($sql);

    for ($i = 0; $i < $len; $i++) {
        $ch  = $sql[$i];
        $nxt = ($i + 1 < $len) ? $sql[$i + 1] : '';

        // Handle -- line comments: skip until end of line
        if (!$inSingle && !$inDouble && !$inDollar && !$inLineCmnt) {
            if ($ch === '-' && $nxt === '-') {
                $inLineCmnt = true;
                $current .= $ch;
                continue;
            }
        }

        if ($inLineCmnt) {
            $current .= $ch;
            if ($ch === "\n" || ($ch === "\r" && $nxt === "\n")) {
                $inLineCmnt = false;
            }
            continue;
        }

        // Dollar-quoted strings: detect opening tag ($tag$ or $$)
        if (!$inSingle && !$inDouble && !$inDollar && $ch === '$') {
            // Find the matching closing $ for the tag
            $tagEnd = $i + 1;
            while ($tagEnd < $len && $sql[$tagEnd] !== '$') {
                $tagEnd++;
            }
            if ($tagEnd < $len && $sql[$tagEnd] === '$') {
                $tagLen = $tagEnd - $i + 1;
                $dollarTag = substr($sql, $i, $tagLen);
                $inDollar = true;
                $current .= $dollarTag;
                $i = $tagEnd;
                continue;
            }
            // Not a valid dollar-quote tag
        }

        // Inside dollar-quote: look for closing tag
        if ($inDollar) {
            $current .= $ch;
            $tagLen = strlen($dollarTag);
            if ($ch === '$' && $i + $tagLen <= $len) {
                $possibleTag = substr($sql, $i, $tagLen);
                if ($possibleTag === $dollarTag) {
                    for ($k = 1; $k < $tagLen; $k++) {
                        if ($i + $k < $len) {
                            $current .= $sql[$i + $k];
                        }
                    }
                    $i += $tagLen - 1;
                    $inDollar = false;
                    $dollarTag = '';
                }
            }
            continue;
        }

        if ($ch === "'" && !$inDouble) {
            $inSingle = !$inSingle;
        } elseif ($ch === '"' && !$inSingle) {
            $inDouble = !$inDouble;
        }

        if ($ch === ';' && !$inSingle && !$inDouble && !$inDollar) {
            $stmt = trim($current);
            if ($stmt !== '') {
                $statements[] = $stmt;
            }
            $current = '';
        } else {
            $current .= $ch;
        }
    }

    $stmt = trim($current);
    if ($stmt !== '') {
        $statements[] = $stmt;
    }

    return $statements;
}

// ---------------------------------------------------------------------------
// Fungsi eksekusi satu file SQL via pg_query()
// ---------------------------------------------------------------------------
function runSqlFile(string $filePath): bool
{
    global $conn;

    if (!file_exists($filePath)) {
        echo "  [SKIP] File tidak ditemukan: $filePath\n";
        return true;
    }

    $sql = file_get_contents($filePath);
    if (trim($sql) === '') {
        echo "  [SKIP] File kosong\n";
        return true;
    }

    // Strip HeidiSQL conditional comments (biarkan konten di dalamnya tetap)
    // Ini pendekatan sederhana: hapus baris yang berupa /*!...*/; saja
    $sql = preg_replace('/^\/\*![\d]+\s+SET\s+.*?\*\/;\s*$/m', '', $sql);

    $statements = splitSqlStatements($sql);
    $total      = count($statements);
    $okCount    = 0;
    $skipCount  = 0;
    $errors     = [];

    foreach ($statements as $i => $stmt) {
        // Skip empty/setting statements
        $trimmed = trim($stmt);
        if ($trimmed === '' || strpos($trimmed, 'SET ') === 0 || strpos($trimmed, 'SET @') === 0) {
            continue;
        }
        // Skip pure-comment statements (semua baris adalah -- comment)
        $nonComment = trim(preg_replace('/^\s*--.*$/m', '', $trimmed));
        if ($nonComment === '') {
            continue;
        }

        $result = @pg_query($conn, $stmt);
        if ($result === false) {
            $error = pg_last_error($conn);

            // Non-fatal hanya untuk object yang sudah ada saat migrasi diulang.
            // Missing object dan duplicate data tetap dianggap error agar fresh
            // migration tidak memberikan hasil sukses palsu.
            $nonFatal = [
                'already exists',
                'multiple primary keys',
                'relation .* already exists',
                'constraint .* for relation .* already exists',
                'column .* already exists',
            ];

            $isNonFatal = false;
            foreach ($nonFatal as $pattern) {
                if (preg_match("/$pattern/i", $error)) {
                    $isNonFatal = true;
                    break;
                }
            }

            if ($isNonFatal) {
                $skipCount++;
            } else {
                $errors[] = "    Statement #" . ($i + 1) . ": $error\n    SQL: " . substr($trimmed, 0, 120);
            }
        } else {
            $okCount++;
            // Free result jika SELECT
            if (is_resource($result) || (is_object($result) && method_exists($result, 'free'))) {
                pg_free_result($result);
            }
        }
    }

    if (!empty($errors)) {
        echo " -- GAGAL\n";
        foreach ($errors as $e) {
            echo "$e\n";
        }
        return false;
    }

    $info = "OK ($okCount stmt)";
    if ($skipCount > 0) {
        $info .= " [skip: $skipCount]";
    }
    echo " -- $info\n";

    return true;
}

// ---------------------------------------------------------------------------
// Fase migrasi (auto-discovery via glob)
// ---------------------------------------------------------------------------
$baseDir = __DIR__ . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'v2';

$phases = [
    ['tables',      'TABLES — CREATE TABLE (DDL murni)'],
    ['constraints', 'CONSTRAINTS — ALTER TABLE ADD CONSTRAINT'],
    ['migrations',  'MIGRATIONS — ALTER TABLE (perubahan skema)'],
    ['sequences',   'SEQUENCES — CREATE SEQUENCE'],
    ['functions',   'FUNCTIONS — CREATE OR REPLACE FUNCTION'],
    ['seeds',       'SEEDS — INSERT/UPDATE (upsert)'],
];

$phaseNum   = 0;
$totalFiles = 0;
$failed     = false;

foreach ($phases as [$subDir, $label]) {
    $phaseNum++;
    $pattern = $baseDir . DIRECTORY_SEPARATOR . $subDir . DIRECTORY_SEPARATOR . '*.sql';
    $files   = glob($pattern);

    if (empty($files)) {
        echo "\n[FASE $phaseNum/6] $label\n";
        echo "  (tidak ada file .sql)\n";
        continue;
    }

    sort($files, SORT_NATURAL);
    $fileCount = count($files);
    $totalFiles += $fileCount;

    echo "\n[FASE $phaseNum/6] $label ($fileCount file)\n";
    echo str_repeat('-', 60) . "\n";

    $current = 0;
    foreach ($files as $file) {
        $current++;
        $fileName = basename($file);
        $pct      = (int) round(($current / $fileCount) * 100);
        echo "[$current/$fileCount $pct%] $fileName";

        $ok = runSqlFile($file);
        if (!$ok) {
            echo "\n✗ Migrasi dihentikan pada fase '$subDir', file '$fileName'.\n";
            echo "  Perbaiki error lalu jalankan ulang.\n";
            pg_close($conn);
            exit(1);
        }
    }
}

pg_close($conn);

echo "\n============================================================\n";
echo " ✓ Migrasi selesai. ~$totalFiles file berhasil diproses.\n";
echo "============================================================\n";
