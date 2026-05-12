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

-- Dumping structure for table public.ref_cara_bayar
CREATE TABLE IF NOT EXISTS "ref_cara_bayar" (
	"rcb_kode" VARCHAR(10) NOT NULL,
	"rcb_nama" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"rcb_group" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rcb_parent" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"rcb_level" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rcb_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rcb_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rcb_userupdate" BIGINT NULL DEFAULT NULL,
	"rcb_allow_titip" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rcb_rsr_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"rcb_status_diakui" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rcb_status_hitung" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rcb_tipe_jaminan" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rcb_maks_titip" BIGINT NULL DEFAULT NULL,
	"rcb_transfer_bayi" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rcb_no_urut" BIGINT NULL DEFAULT NULL,
	"rcb_is_gabung_tag" CHAR(1) NOT NULL,
	"rcb_kode_mapping" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"rcb_is_tampil_apm" CHAR(1) NOT NULL,
	"rcb_status_jenis_pembayaran" CHAR(1) NOT NULL,
	"rcb_nama_en" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"rcb_jenis_reservasi" CHAR(1) NOT NULL,
	"rcb_is_allow_reservasi" CHAR(1) NOT NULL,
	"rcb_tgl_awal" TIMESTAMP NULL DEFAULT NULL,
	"rcb_tgl_akhir" TIMESTAMP NULL DEFAULT NULL,
	"rcb_jenis_penjamin" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"rcb_penjamin" CHAR(1) NULL DEFAULT NULL::bpchar,
	PRIMARY KEY ("rcb_kode")
);

-- Dumping data for table public.ref_cara_bayar: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
