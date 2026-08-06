-- Table: trans_notifikasi_sistem
-- Added because the notification model and trans_det_notifikasi_sistem FK
-- require this parent table, but it was missing from the v2 database split.

CREATE TABLE IF NOT EXISTS "trans_notifikasi_sistem" (
    "tns_id" BIGINT NOT NULL,
    "tns_nama_notifikasi" VARCHAR(255) NULL,
    "tns_ringkasan_notifikasi" TEXT NULL,
    "tns_jns_formula" CHAR(1) NULL,
    "tns_formula" TEXT NULL,
    "tns_isi_notifikasi" TEXT NULL,
    "mst_modul_mm_id" BIGINT NULL,
    "mst_group_mg_id" BIGINT NULL,
    "tns_is_pelayanan" CHAR(1) NOT NULL DEFAULT '0',
    "mst_unit_instalasi_mins_kode" VARCHAR(6) NULL,
    "mst_unit_msu_kode" VARCHAR(10) NULL,
    "tns_status_tampil" CHAR(1) NOT NULL DEFAULT '1',
    "tns_is_aktif" CHAR(1) NOT NULL DEFAULT '1',
    "tns_var_name" VARCHAR(255) NULL,
    "tns_header" TEXT NULL,
    "tns_ip_komputer" VARCHAR(45) NULL,
    "tns_lastupdate" TIMESTAMP NULL,
    "tns_userupdate" BIGINT NULL,
    PRIMARY KEY ("tns_id")
);
