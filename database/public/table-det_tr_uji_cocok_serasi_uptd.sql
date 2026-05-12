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

-- Dumping structure for table public.det_tr_uji_cocok_serasi_uptd
CREATE TABLE IF NOT EXISTS "det_tr_uji_cocok_serasi_uptd" (
	"dtucru_id" BIGINT NOT NULL,
	"tr_uji_cocok_serasi_tucru_id" BIGINT NOT NULL,
	"dtucru_jenis_baca" CHAR(1) NOT NULL,
	"ref_uji_gol_dar_rugdu_kode" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"dtucru_kode_labu" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"dtucru_urutan" BIGINT NOT NULL,
	"dtucru_status_baca" CHAR(1) NULL DEFAULT NULL::bpchar,
	"ref_grade_uji_serasi_rgus_kd" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"dtucru_insertdate" TIMESTAMP NOT NULL,
	"dtucru_userinsert" BIGINT NOT NULL,
	"dtucru_lastupdate" TIMESTAMP NOT NULL,
	"dtucru_userupdate" BIGINT NOT NULL,
	"dtucru_id_sample" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"dtucru_id_reagen" VARCHAR(20) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("dtucru_id"),
	CONSTRAINT "DET_TR_UJI_COCOK_SERASI_UP_R01" FOREIGN KEY ("tr_uji_cocok_serasi_tucru_id") REFERENCES "trans_uji_cocok_serasi_uptd" ("tucru_id") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "DET_TR_UJI_COCOK_SERASI_UP_R02" FOREIGN KEY ("ref_uji_gol_dar_rugdu_kode") REFERENCES "ref_uji_golongan_darah_uptd" ("rugdu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "DET_TR_UJI_COCOK_SERASI_UP_R03" FOREIGN KEY ("ref_grade_uji_serasi_rgus_kd") REFERENCES "ref_grade_uji_serasi" ("rgus_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "DTUCRU_TUCRU_ID" ON "det_tr_uji_cocok_serasi_uptd" ("tr_uji_cocok_serasi_tucru_id");
CREATE INDEX "DTUCRU_ID_SAMPLE" ON "det_tr_uji_cocok_serasi_uptd" ("dtucru_id_sample");
CREATE INDEX "DTUCRU_KODE_LABU" ON "det_tr_uji_cocok_serasi_uptd" ("dtucru_kode_labu");

-- Dumping data for table public.det_tr_uji_cocok_serasi_uptd: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
