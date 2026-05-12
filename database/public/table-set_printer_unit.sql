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

-- Dumping structure for table public.set_printer_unit
CREATE TABLE IF NOT EXISTS "set_printer_unit" (
	"spu_kode" VARCHAR(5) NOT NULL,
	"mst_unit_instalasi_mins_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mst_unit_msu_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"ref_printer_rprint_kode" VARCHAR(15) NOT NULL,
	"ref_ctk_dok_rcdok_kode" VARCHAR(50) NOT NULL,
	"spu_isaktif" CHAR(1) NOT NULL,
	"spu_lastupdate" TIMESTAMP NOT NULL,
	"spu_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("spu_kode"),
	CONSTRAINT "SET_PRINTER_UNIT_R03" FOREIGN KEY ("ref_printer_rprint_kode") REFERENCES "ref_printer" ("rprint_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "SPU_MINS_KODE" ON "set_printer_unit" ("mst_unit_instalasi_mins_kode");
CREATE INDEX "SPU_MSU_KODE" ON "set_printer_unit" ("mst_unit_msu_kode");
CREATE INDEX "SPU_RCDOK_KODE" ON "set_printer_unit" ("ref_ctk_dok_rcdok_kode");
CREATE INDEX "SPU_RPRINT_KODE" ON "set_printer_unit" ("ref_printer_rprint_kode");

-- Dumping data for table public.set_printer_unit: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
