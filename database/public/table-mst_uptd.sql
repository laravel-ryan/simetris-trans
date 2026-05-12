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

-- Dumping structure for table public.mst_uptd
CREATE TABLE IF NOT EXISTS "mst_uptd" (
	"muptd_kode" VARCHAR(10) NOT NULL,
	"muptd_nama" VARCHAR(100) NOT NULL,
	"muptd_alamat" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"muptd_notelp" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"muptd_cp" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"muptd_isaktif" CHAR(1) NOT NULL,
	"ref_propinsi_rpr_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_kotakab_rko_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"muptd_lastupdate" TIMESTAMP NOT NULL,
	"muptd_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("muptd_kode"),
	CONSTRAINT "MST_UPTD_R01" FOREIGN KEY ("ref_propinsi_rpr_kode") REFERENCES "ref_propinsi" ("rpr_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_UPTD_R02" FOREIGN KEY ("ref_kotakab_rko_kode") REFERENCES "ref_kotakab" ("rko_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "MUPTD_RKO_KODE" ON "mst_uptd" ("ref_kotakab_rko_kode");
CREATE INDEX "MUPTD_RPR_KODE" ON "mst_uptd" ("ref_propinsi_rpr_kode");

-- Dumping data for table public.mst_uptd: -1 rows
INSERT INTO "mst_uptd" ("muptd_kode", "muptd_nama", "muptd_alamat", "muptd_notelp", "muptd_cp", "muptd_isaktif", "ref_propinsi_rpr_kode", "ref_kotakab_rko_kode", "muptd_lastupdate", "muptd_userupdate") VALUES
	('1', 'UTD RSUP Dr. Sardjito', 'Jl. Kesehatan No. 1 Sekip', NULL, NULL, '1', '34', '3404', '2016-05-17 09:36:26', 823);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
