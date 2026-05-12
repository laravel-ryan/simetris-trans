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

-- Dumping structure for table public.ref_printer
CREATE TABLE IF NOT EXISTS "ref_printer" (
	"rprint_kode" VARCHAR(15) NOT NULL,
	"rprint_nama" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"rprint_ipaddr" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"rprint_port" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"rprint_noinvent" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"rprint_jns" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"rprint_desc" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"rprint_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rprint_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rprint_userupdate" BIGINT NULL DEFAULT NULL,
	"rprint_nama_komp" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"rprint_username" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"rprint_password" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"rprint_peruntukan" VARCHAR(2) NOT NULL,
	PRIMARY KEY ("rprint_kode"),
	UNIQUE ("rprint_kode", "rprint_ipaddr")
);

-- Dumping data for table public.ref_printer: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
