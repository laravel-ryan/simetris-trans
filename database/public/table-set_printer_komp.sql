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

-- Dumping structure for table public.set_printer_komp
CREATE TABLE IF NOT EXISTS "set_printer_komp" (
	"sprinta_id" BIGINT NOT NULL,
	"sprinta_ipuser" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"sprinta_gender" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"sprinta_usia" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"sprinta_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"sprinta_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"sprinta_userupdate" BIGINT NULL DEFAULT NULL,
	"ref_printer_rprint_kode" VARCHAR(50) NULL DEFAULT NULL::character varying,
	"sprinta_is_auto" CHAR(1) NULL DEFAULT NULL::bpchar,
	"sprinta_mins_kode_ex" VARCHAR(4000) NULL DEFAULT NULL::character varying,
	"ref_cetak_dok_rcdok_kode" VARCHAR(50) NULL DEFAULT NULL::character varying,
	"sprinta_mins_kode" VARCHAR(4000) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("sprinta_id"),
	CONSTRAINT "SET_PRTR_ATO_RF_PRTR_FK" FOREIGN KEY ("ref_printer_rprint_kode") REFERENCES "ref_printer" ("rprint_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "SPRINTA_IDX" ON "set_printer_komp" ("sprinta_ipuser", "sprinta_gender", "sprinta_usia", "ref_cetak_dok_rcdok_kode");

-- Dumping data for table public.set_printer_komp: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
