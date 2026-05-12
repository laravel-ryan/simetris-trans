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

-- Dumping structure for table public.mst_instansi_luar
CREATE TABLE IF NOT EXISTS "mst_instansi_luar" (
	"mil_kode" VARCHAR(5) NOT NULL,
	"mil_nama" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mil_alamat" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"mst_application_ma_id" BIGINT NULL DEFAULT NULL,
	"mil_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mil_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mil_userupdate" BIGINT NULL DEFAULT NULL,
	"mil_alamat_surat" VARCHAR(256) NULL DEFAULT NULL::character varying,
	"mil_kodepos" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mil_notelp" VARCHAR(50) NULL DEFAULT NULL::character varying,
	"mil_fax" VARCHAR(50) NULL DEFAULT NULL::character varying,
	"mil_nonpwp" VARCHAR(50) NULL DEFAULT NULL::character varying,
	"ref_propinsi_rpr_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_kotakab_rko_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mil_cp" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mil_jenis_instansi" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mil_kode_intraco" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"mil_nama_e1" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"ref_negara_rne_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("mil_kode"),
	CONSTRAINT "MST_INSTANSI_LUAR_R01" FOREIGN KEY ("ref_propinsi_rpr_kode") REFERENCES "ref_propinsi" ("rpr_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_INSTANSI_LUAR_R02" FOREIGN KEY ("ref_kotakab_rko_kode") REFERENCES "ref_kotakab" ("rko_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_INSTANSI_LUAR_R03" FOREIGN KEY ("ref_negara_rne_kode") REFERENCES "ref_negara" ("rne_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "MIL_MA_ID" ON "mst_instansi_luar" ("mst_application_ma_id");
CREATE INDEX "MIL_RKO_KODE" ON "mst_instansi_luar" ("ref_kotakab_rko_kode");
CREATE INDEX "MIL_RPR_KODE" ON "mst_instansi_luar" ("ref_propinsi_rpr_kode");

-- Dumping data for table public.mst_instansi_luar: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
