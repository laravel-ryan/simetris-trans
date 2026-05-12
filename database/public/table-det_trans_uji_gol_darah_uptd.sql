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

-- Dumping structure for table public.det_trans_uji_gol_darah_uptd
CREATE TABLE IF NOT EXISTS "det_trans_uji_gol_darah_uptd" (
	"dtugdu_id" BIGINT NOT NULL,
	"tr_uji_gol_darah_uptd_tugdu_id" BIGINT NOT NULL,
	"dtugdu_jenis_baca" CHAR(1) NOT NULL,
	"dtugdu_status_baca" CHAR(1) NULL DEFAULT NULL::bpchar,
	"ref_grade_uji_goldar_rgugd_kd" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"dtugdu_insertdate" TIMESTAMP NOT NULL,
	"dtugdu_userinsert" BIGINT NOT NULL,
	"dtugdu_lastupdate" TIMESTAMP NOT NULL,
	"dtugdu_userupdate" BIGINT NOT NULL,
	"ref_uji_gol_dar_rugdu_kode" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"dtugdu_kode_labu" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"dtugdu_urutan" BIGINT NOT NULL,
	"dtugdu_id_sample" VARCHAR(20) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("dtugdu_id"),
	CONSTRAINT "DET_TRANS_UJI_GOL_DARAH_UP_R01" FOREIGN KEY ("tr_uji_gol_darah_uptd_tugdu_id") REFERENCES "trans_uji_golongan_darah_uptd" ("tugdu_id") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "DET_TRANS_UJI_GOL_DARAH_UP_R02" FOREIGN KEY ("ref_grade_uji_goldar_rgugd_kd") REFERENCES "ref_grade_uji_golongan_darah" ("rgugd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "DET_TRANS_UJI_GOL_DARAH_UP_R03" FOREIGN KEY ("ref_uji_gol_dar_rugdu_kode") REFERENCES "ref_uji_golongan_darah_uptd" ("rugdu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "DTUGDU_TUGDU_ID" ON "det_trans_uji_gol_darah_uptd" ("tr_uji_gol_darah_uptd_tugdu_id");
CREATE INDEX "DTUGDU_ID_SAMPLE" ON "det_trans_uji_gol_darah_uptd" ("dtugdu_id_sample");
CREATE INDEX "DTUGDU_KODE_LABU" ON "det_trans_uji_gol_darah_uptd" ("dtugdu_kode_labu");

-- Dumping data for table public.det_trans_uji_gol_darah_uptd: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
