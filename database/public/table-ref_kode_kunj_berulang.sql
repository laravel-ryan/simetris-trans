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

-- Dumping structure for table public.ref_kode_kunj_berulang
CREATE TABLE IF NOT EXISTS "ref_kode_kunj_berulang" (
	"rkkber_kode" VARCHAR(5) NOT NULL,
	"rkkber_nama" VARCHAR(4000) NULL DEFAULT NULL::character varying,
	"rkkber_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rkkber_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rkkber_userupdate" BIGINT NULL DEFAULT NULL,
	"mst_instalasi_mins_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"rkkber_is_default" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rkkber_isi_pesan" VARCHAR(4000) NULL DEFAULT NULL::character varying,
	"rkkber_is_tracer" CHAR(1) NOT NULL,
	"rkkber_kuota" BIGINT NULL DEFAULT NULL,
	"rkkber_grup" BIGINT NULL DEFAULT NULL,
	"rkkber_is_input_kunj_berulang" CHAR(1) NOT NULL,
	"rkkber_is_rencana_tindakan" CHAR(1) NOT NULL,
	"rkkber_kat_kode_kunj_ulang" CHAR(1) NULL DEFAULT NULL::bpchar,
	"ref_jns_tind_rs_jdw_rjtrst_kod" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"rkkber_is_akses_tertentu" CHAR(1) NOT NULL,
	"rkkber_kode_tind_lain" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"rkkber_is_jenis_regio" CHAR(1) NOT NULL,
	"ref_jenis_detail_inst_rjdi_kod" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"ref_frm_tnd_rftind_kd_plks" VARCHAR(100) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("rkkber_kode"),
	CONSTRAINT "REF_KODE_KUNJ_BERULANG_R01" FOREIGN KEY ("mst_instalasi_mins_kode") REFERENCES "mst_unit_instalasi" ("mins_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);

-- Dumping data for table public.ref_kode_kunj_berulang: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
