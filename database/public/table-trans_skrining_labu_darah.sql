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

-- Dumping structure for table public.trans_skrining_labu_darah
CREATE TABLE IF NOT EXISTS "trans_skrining_labu_darah" (
	"tsld_id" BIGINT NOT NULL,
	"ref_skrin_tes_drh_rstd_kode" VARCHAR(2) NOT NULL,
	"tsld_kode_labu" VARCHAR(30) NOT NULL,
	"tsld_tanggal" TIMESTAMP NOT NULL,
	"tsld_hasil" CHAR(1) NOT NULL,
	"tsld_insertdate" TIMESTAMP NOT NULL,
	"tsld_userinsert" BIGINT NOT NULL,
	"tsld_lastupdate" TIMESTAMP NOT NULL,
	"tsld_userupdate" BIGINT NOT NULL,
	"tsld_nilai" NUMERIC(6,2) NULL DEFAULT NULL::numeric,
	"tsld_is_cekal" CHAR(1) NOT NULL,
	"tsld_alasan_cekal" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tsld_urutan" BIGINT NOT NULL,
	"ref_reag_skrin_drh_rrsd_kode" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"tsld_nilai2" NUMERIC(6,2) NULL DEFAULT NULL::numeric,
	"tsld_nilai3" NUMERIC(6,2) NULL DEFAULT NULL::numeric,
	"tsld_nilai4" NUMERIC(6,2) NULL DEFAULT NULL::numeric,
	"tsld_nilai1" NUMERIC(6,2) NULL DEFAULT NULL::numeric,
	"ref_alat_uptd_rau_kode" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"tsld_no_lot_reagent" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"tsld_ed_reagent" TIMESTAMP NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_periksa" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mst_pegawai_mpg_kode_cek" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_penangguhan_donor_rpd_kd" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"ref_als_cekal_dnr_drh_racdd_kd" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"tsld_is_cekal_permanen" CHAR(1) NOT NULL,
	"tsld_jml_hari_cekal" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("tsld_id"),
	CONSTRAINT "TRANS_SKRINING_LABU_DARAH_R01" FOREIGN KEY ("ref_skrin_tes_drh_rstd_kode") REFERENCES "ref_skrining_tes_darah" ("rstd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_SKRINING_LABU_DARAH_R02" FOREIGN KEY ("ref_reag_skrin_drh_rrsd_kode") REFERENCES "ref_reagan_skrining_darah" ("rrsd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_SKRINING_LABU_DARAH_R03" FOREIGN KEY ("ref_alat_uptd_rau_kode") REFERENCES "ref_alat_uptd" ("rau_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_SKRINING_LABU_DARAH_R04" FOREIGN KEY ("ref_penangguhan_donor_rpd_kd") REFERENCES "ref_penangguhan_donor" ("rpd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_SKRINING_LABU_DARAH_R05" FOREIGN KEY ("ref_als_cekal_dnr_drh_racdd_kd") REFERENCES "ref_alasan_cekal_donor_darah" ("racdd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "TSLD_KODE_LABU" ON "trans_skrining_labu_darah" ("tsld_kode_labu");

-- Dumping data for table public.trans_skrining_labu_darah: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
