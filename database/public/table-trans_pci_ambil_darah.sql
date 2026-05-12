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

-- Dumping structure for table public.trans_pci_ambil_darah
CREATE TABLE IF NOT EXISTS "trans_pci_ambil_darah" (
	"tpciad_id" BIGINT NOT NULL,
	"tpciad_tanggal_priksa" TIMESTAMP NOT NULL,
	"tpciad_tanggal_opr" TIMESTAMP NOT NULL,
	"trans_kunj_pas_tkpas_id" BIGINT NOT NULL,
	"tpciad_noreg" VARCHAR(21) NOT NULL,
	"tpciad_nomr" VARCHAR(15) NOT NULL,
	"mst_peg_mpg_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mst_peg_res_mpres_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"tpciad_nama_dokter" VARCHAR(100) NOT NULL,
	"tpciad_is_pesan_darah" CHAR(1) NOT NULL,
	"tpciad_is_digunakan" CHAR(1) NOT NULL,
	"tpciad_insertdate" TIMESTAMP NOT NULL,
	"tpciad_userinsert" BIGINT NOT NULL,
	"tpciad_lastupdate" TIMESTAMP NOT NULL,
	"tpciad_userupdate" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("tpciad_id")
);
CREATE INDEX IF NOT EXISTS "TPCIAD_MPG_KODE" ON "trans_pci_ambil_darah" ("mst_peg_mpg_kode");
CREATE INDEX "TPCIAD_MPRES_KODE" ON "trans_pci_ambil_darah" ("mst_peg_res_mpres_kode");
CREATE INDEX "TPCIAD_NOMR" ON "trans_pci_ambil_darah" ("tpciad_nomr");
CREATE INDEX "TPCIAD_NOREG" ON "trans_pci_ambil_darah" ("tpciad_noreg");
CREATE INDEX "TPCIAD_TKPAS_ID" ON "trans_pci_ambil_darah" ("trans_kunj_pas_tkpas_id");

-- Dumping data for table public.trans_pci_ambil_darah: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
