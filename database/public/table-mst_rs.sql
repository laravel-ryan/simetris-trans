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

-- Dumping structure for table public.mst_rs
CREATE TABLE IF NOT EXISTS "mst_rs" (
	"mrs_id" BIGINT NOT NULL,
	"mrs_kode" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mrs_nama" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"mrs_alamat" VARCHAR(256) NULL DEFAULT NULL::character varying,	
	"mrs_telp1" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mrs_telp2" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mrs_fax1" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mrs_fax2" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mrs_email" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mrs_website" VARCHAR(50) NULL DEFAULT NULL::character varying,
	"mrs_sk_rs" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mrs_tgl_skrs" TIMESTAMP NULL DEFAULT NULL,
	"mrs_nama_direktur" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"ref_jenis_rs_rjrs_kode" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"ref_kelas_rs_rkrs_kode" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mrs_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mrs_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mrs_userupdate" BIGINT NULL DEFAULT NULL,
	"mrs_kota" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mrs_kota_lain" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mrs_file_logo" VARCHAR(256) NULL DEFAULT NULL::character varying,
	"ref_propinsi_rpr_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_kotakab_rko_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"ref_kelurahan_rkl_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mrs_kode_institusi " VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mrs_nama_institusi" VARCHAR(100) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("mrs_id")
);
CREATE INDEX IF NOT EXISTS "MRS_MPG_KODE" ON "mst_rs" ("mst_pegawai_mpg_kode");
CREATE INDEX "MRS_RJRS_KODE" ON "mst_rs" ("ref_jenis_rs_rjrs_kode");
CREATE INDEX "MRS_RKL_KODE" ON "mst_rs" ("ref_kelurahan_rkl_kode");
CREATE INDEX "MRS_RKRS_KODE" ON "mst_rs" ("ref_kelas_rs_rkrs_kode");

-- Dumping data for table public.mst_rs: -1 rows
INSERT INTO "mst_rs" ("mrs_id", "mrs_kode", "mrs_nama", "mrs_alamat", "mrs_telp1", "mrs_telp2", "mrs_fax1", "mrs_fax2", "mrs_email", "mrs_website", "mrs_sk_rs", "mrs_tgl_skrs", "mrs_nama_direktur", "ref_jenis_rs_rjrs_kode", "ref_kelas_rs_rkrs_kode", "mrs_isaktif", "mrs_lastupdate", "mrs_userupdate", "mrs_kota", "mrs_kota_lain", "mrs_file_logo", "ref_propinsi_rpr_kode", "ref_kotakab_rko_kode", "ref_kelurahan_rkl_kode") VALUES
	(1, '1202R001', 'RSUP Dr Sardjito', 'Jl. Kesehatan No. 1 Sekip Yogyakarta', '+62-274-587333', '42', '+62-274-565639', '42', 'admin@sardjitohospital.co.id', 'http://www.sardjito.co.id', 'SK MenKes RS no. 126/Ka/B.VII/74', '1974-06-13 00:00:00', NULL, '002', NULL, '1', NULL, NULL, 'Yogyakarta', '3404015', 'logo_rs.png', '34', '3404', '3404060005');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
