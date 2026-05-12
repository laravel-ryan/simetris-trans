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

-- Dumping structure for table public.mst_pabrik
CREATE TABLE IF NOT EXISTS "mst_pabrik" (
	"mpbrk_kode" VARCHAR(5) NOT NULL,
	"mpbrk_nama" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mpbrk_alamat" VARCHAR(200) NULL DEFAULT NULL::character varying,
	"mpbrk_alamat_surat" VARCHAR(200) NULL DEFAULT NULL::character varying,
	"mpbrk_kodepos" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"mpbrk_notelp" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"mpbrk_fax" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mpbrk_nonpwp" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mpbrk_cp" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mpbrk_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpbrk_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mpbrk_userupdate" BIGINT NULL DEFAULT NULL,
	"ref_kotakab_rko_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"ref_propinsi_rpr_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mpbrk_ma_id" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("mpbrk_kode")
);
CREATE INDEX IF NOT EXISTS "MST_PABRIK_IDX1" ON "mst_pabrik" ("ref_kotakab_rko_kode");
CREATE INDEX "MST_PABRIK_IDX2" ON "mst_pabrik" ("ref_propinsi_rpr_kode");

-- Dumping data for table public.mst_pabrik: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
