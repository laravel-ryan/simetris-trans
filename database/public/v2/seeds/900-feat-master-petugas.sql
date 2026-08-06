-- ============================================================
-- FEATURE SEED: MASTER PETUGAS (UPTD)
-- ------------------------------------------------------------
-- Mendaftarkan modul CRUD "MASTER PETUGAS" di bawah menu MASTER DAN SETTING
-- UPTD (mm_parent=4801, aplikasi UPTD mm_ma_id=31), berikut 7 privileges
-- (A/E/D/V/P/O/N) dan grant untuk grup ADMINISTRATOR (mg_id=116).
--
-- Controller : application/modules/uptd/controllers/Mst_petugas.php  (/uptd/mst_petugas)
-- Data       : tabel mst_pegawai (mst_smf_msmf_kode NULL) -> sumber dropdown "Nama Petugas".
--
-- Idempoten: aman dijalankan berulang (pakai WHERE NOT EXISTS).
-- Prefix 900 agar dijalankan setelah seed dasar mst_modul/mst_privileges/trans_action.
-- mm_urutan=1 karena saat ini merupakan item pertama pada master UPTD.
-- ============================================================

-- 1) MENU -----------------------------------------------------
INSERT INTO "mst_modul"
    ("mm_modulid", "mm_nama", "mm_label", "mm_keterangan", "mm_parent", "mm_ma_id",
     "mm_isaktif", "mm_lastupdate", "mm_userupdate", "mm_action", "mm_jenis_aplikasi",
     "mm_urutan", "mm_isallow_online", "mm_file_manual_aplikasi")
SELECT 200002, 'MASTER PETUGAS', 'MASTER PETUGAS', 'MASTER PETUGAS UPTD (Dokter/Non-Dokter)',
       4801, 31, '1', '2026-08-06 09:29:00', 1, '/uptd/mst_petugas', '1', 1, '0', NULL
WHERE NOT EXISTS (
    SELECT 1 FROM "mst_modul" WHERE "mm_modulid" = 200002
);

-- Koreksi instalasi yang sudah menjalankan versi seed dengan parent/aplikasi lama.
UPDATE "mst_modul"
SET "mm_parent" = 4801,
    "mm_ma_id" = 31,
    "mm_isaktif" = '1',
    "mm_urutan" = 1
WHERE "mm_modulid" = 200002;

-- Parent master UPTD pada seed lama masih nonaktif sehingga seluruh child tersembunyi.
UPDATE "mst_modul"
SET "mm_isaktif" = '1'
WHERE "mm_modulid" = 4801;

-- 2) PRIVILEGES ----------------------------------------------
INSERT INTO "mst_privileges" ("mp_id", "mp_nama", "mst_modul_mm_id")
SELECT v.mp_id, v.mp_nama, 200002
FROM (VALUES
    (625285, 'A MASTER PETUGAS-200002'),
    (625286, 'E MASTER PETUGAS-200002'),
    (625287, 'D MASTER PETUGAS-200002'),
    (625288, 'V MASTER PETUGAS-200002'),
    (625289, 'P MASTER PETUGAS-200002'),
    (625290, 'O MASTER PETUGAS-200002'),
    (625291, 'N MASTER PETUGAS-200002')
) AS v(mp_id, mp_nama)
WHERE NOT EXISTS (
    SELECT 1 FROM "mst_privileges" p WHERE p.mp_id = v.mp_id
);

-- 3) GRANT ke grup ADMINISTRATOR (116) ------------------------
INSERT INTO "trans_action" ("mst_group_mg_id", "mst_privileges_mp_id")
SELECT 116, v.mp_id
FROM (VALUES
    (625285), (625286), (625287), (625288), (625289), (625290), (625291)
) AS v(mp_id)
WHERE NOT EXISTS (
    SELECT 1 FROM "trans_action" ta
    WHERE ta.mst_group_mg_id = 116 AND ta.mst_privileges_mp_id = v.mp_id
);
