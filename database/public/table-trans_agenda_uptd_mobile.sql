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

-- Dumping structure for table public.trans_agenda_uptd_mobile
CREATE TABLE IF NOT EXISTS "trans_agenda_uptd_mobile" (
	"taum_id" BIGINT NOT NULL,
	"taum_jenis_agenda" CHAR(1) NOT NULL,
	"mst_kel_donor_drh_mkdd_kd" VARCHAR(5) NOT NULL,
	"taum_tgl_rencana_awal" TIMESTAMP NOT NULL,
	"taum_tgl_rencana_akhir" TIMESTAMP NOT NULL,
	"taum_jam_awal" TIMESTAMP NULL DEFAULT NULL,
	"taum_jam_akhir" TIMESTAMP NULL DEFAULT NULL,
	"taum_lokasi" VARCHAR(1000) NOT NULL,
	"taum_nama_agenda" VARCHAR(1000) NOT NULL,
	"taum_tgl_realisasi_awal" TIMESTAMP NULL DEFAULT NULL,
	"taum_tgl_realisasi_akhir" TIMESTAMP NULL DEFAULT NULL,
	"taum_is_batal" CHAR(1) NOT NULL,
	"taum_ket_batal" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"taum_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"taum_userbatal" BIGINT NULL DEFAULT NULL,
	"taum_insertdate" TIMESTAMP NOT NULL,
	"taum_userinsert" BIGINT NOT NULL,
	"taum_lastupdate" TIMESTAMP NOT NULL,
	"taum_userupdate" BIGINT NOT NULL,
	"mst_pegawai_mpg_kode_pic" VARCHAR(5) NOT NULL,
	PRIMARY KEY ("taum_id"),
	CONSTRAINT "TRANS_AGENDA_UPTD_MOBILE_R01" FOREIGN KEY ("mst_kel_donor_drh_mkdd_kd") REFERENCES "mst_kelompok_donor_darah" ("mkdd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "TAUM_MPG_KODE_PIC" ON "trans_agenda_uptd_mobile" ("mst_pegawai_mpg_kode_pic");

-- Dumping data for table public.trans_agenda_uptd_mobile: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
