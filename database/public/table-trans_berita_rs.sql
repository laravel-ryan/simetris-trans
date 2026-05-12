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

-- Dumping structure for table public.trans_berita_rs
CREATE TABLE IF NOT EXISTS "trans_berita_rs" (
	"tbrs_id" BIGINT NOT NULL,
	"tbrs_judul_berita" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"tbrs_ringkasan" VARCHAR(500) NULL DEFAULT NULL::character varying,
	"tbrs_mu_id" BIGINT NULL DEFAULT NULL,
	"tbrs_image_header" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"tbrs_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tbrs_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tbrs_userupdate" BIGINT NULL DEFAULT NULL,
	"tbrs_link" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"tbrs_is_pinned" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tbrs_is_allow_download" CHAR(1) NOT NULL,
	"tbrs_isi_berita" VARCHAR(4000) NULL DEFAULT NULL::character varying,
	"tbrs_status_tampil" CHAR(1) NOT NULL,
	"tbrs_status_akses_berita" CHAR(1) NOT NULL,
	"mst_unit_msu_kode" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"ref_kat_berita_rs_rkbrs_kode" VARCHAR(2) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("tbrs_id")
);

-- Dumping data for table public.trans_berita_rs: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
