-- Migrations Example: Tambah kolom baru
-- Format: ALTER TABLE ... ADD COLUMN IF NOT EXISTS
-- PostgreSQL 9.6+ mendukung IF NOT EXISTS pada ADD COLUMN

-- Contoh 1: Tambah kolom VARCHAR
-- ALTER TABLE "mst_pasien" ADD COLUMN IF NOT EXISTS "mpas_nik" VARCHAR(20);

-- Contoh 2: Tambah kolom dengan default
-- ALTER TABLE "mst_user" ADD COLUMN IF NOT EXISTS "mu_is_verified" CHAR(1) DEFAULT '0';

-- Contoh 3: Tambah kolom TIMESTAMP
-- ALTER TABLE "trans_labu_darah" ADD COLUMN IF NOT EXISTS "tlabudrh_verified_at" TIMESTAMP;

-- Contoh 4: Ubah tipe data kolom
-- ALTER TABLE "mst_pasien" ALTER COLUMN "mpas_nama" TYPE VARCHAR(200);

-- ============================================================
-- CARA MENAMBAHKAN MIGRASI BARU:
-- 1. Buat file baru dengan prefix nomor lebih tinggi
--    Contoh: 001-add-kolom-verifikasi.sql
-- 2. Tulis statement ALTER TABLE dengan IF NOT EXISTS
-- 3. Jalankan: php migrate_v2.php
-- 4. File ini akan otomatis ditemukan dan dijalankan
--    pada fase MIGRATIONS (setelah constraints, sebelum seeds)
-- ============================================================
