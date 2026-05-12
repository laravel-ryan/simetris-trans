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

-- Dumping structure for table public.ref_formasi_tindakan
CREATE TABLE IF NOT EXISTS "ref_formasi_tindakan" (
	"rftind_kode" VARCHAR(15) NOT NULL,
	"rftind_nama" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"rftind_jasa" BIGINT NULL DEFAULT NULL,
	"rftind_is_ply" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rftind_jenis_ply" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"rftind_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rftind_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rftind_userupdate" BIGINT NULL DEFAULT NULL,
	"rftind_bagian" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rftind_is_dokter" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rftind_is_residen" CHAR(1) NULL DEFAULT NULL::bpchar,
	"ref_jns_tngkrj_rjktk_kode" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"rftind_is_billing" CHAR(1) NOT NULL,
	"rftind_is_supervisi_dokter" CHAR(1) NOT NULL,
	"rftind_is_tim_operasi" CHAR(1) NOT NULL,
	"rftind_status_assign_emr_cppt" CHAR(1) NOT NULL,
	PRIMARY KEY ("rftind_kode")
);
CREATE INDEX IF NOT EXISTS "REF_FORMASI_TINDAKAN2" ON "ref_formasi_tindakan" ("rftind_bagian");

-- Dumping data for table public.ref_formasi_tindakan: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
