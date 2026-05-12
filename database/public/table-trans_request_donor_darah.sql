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

-- Dumping structure for table public.trans_request_donor_darah
CREATE TABLE IF NOT EXISTS "trans_request_donor_darah" (
	"trdd_id" CHAR(32) NOT NULL,
	"trdd_tgl_request" TIMESTAMP NOT NULL,
	"trdd_status_pendonor" CHAR(1) NOT NULL,
	"trdd_no_ident" VARCHAR(30) NOT NULL,
	"trdd_nama" VARCHAR(100) NOT NULL,
	"trdd_gender" CHAR(1) NOT NULL,
	"trdd_tempat_lahir" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"trdd_tanggal_lahir" TIMESTAMP NOT NULL,
	"ref_agama_rag_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"trdd_nama_alamat" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"trdd_rt" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"trdd_rw" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"ref_propinsi_rpr_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"ref_kotakab_rko_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"ref_kecamatan_rkc_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"ref_kelurahan_rkl_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"trdd_bb" BIGINT NULL DEFAULT NULL,
	"trdd_tb" BIGINT NULL DEFAULT NULL,
	"trdd_tgl_donor_terakhir" TIMESTAMP NULL DEFAULT NULL,
	"trdd_tempat_donor_terakhir" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"trdd_donor_ke" BIGINT NULL DEFAULT NULL,
	"trdd_no_kartu_donor" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"ref_pekerjaan_rpk_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"trdd_telp" VARCHAR(15) NOT NULL,
	"ref_goldar_rgd_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"trdd_insertdate" TIMESTAMP NOT NULL,
	"trdd_userinsert" BIGINT NOT NULL,
	"trdd_lastupdate" TIMESTAMP NOT NULL,
	"trdd_userupdate" BIGINT NOT NULL,
	"trdd_tanggal_rencana" TIMESTAMP NULL DEFAULT NULL,
	"trans_kegiatan_uptd_tku_id" BIGINT NULL DEFAULT NULL,
	"trdd_no_antrian_kegiatan" VARCHAR(4) NULL DEFAULT NULL::character varying,
	"trans_agenda_uptd_taum_id" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("trdd_id"),
	CONSTRAINT "SYS_C0033534" FOREIGN KEY ("trans_kegiatan_uptd_tku_id") REFERENCES "trans_kegiatan_uptd" ("tku_id") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_REQUEST_DONOR_DARAH_R01" FOREIGN KEY ("ref_agama_rag_kode") REFERENCES "ref_agama" ("rag_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_REQUEST_DONOR_DARAH_R02" FOREIGN KEY ("ref_propinsi_rpr_kode") REFERENCES "ref_propinsi" ("rpr_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_REQUEST_DONOR_DARAH_R03" FOREIGN KEY ("ref_kotakab_rko_kode") REFERENCES "ref_kotakab" ("rko_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_REQUEST_DONOR_DARAH_R04" FOREIGN KEY ("ref_kecamatan_rkc_kode") REFERENCES "ref_kecamatan" ("rkc_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_REQUEST_DONOR_DARAH_R05" FOREIGN KEY ("ref_kelurahan_rkl_kode") REFERENCES "ref_kelurahan" ("rkl_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_REQUEST_DONOR_DARAH_R06" FOREIGN KEY ("ref_pekerjaan_rpk_kode") REFERENCES "ref_pekerjaan" ("rpk_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_REQUEST_DONOR_DARAH_R07" FOREIGN KEY ("ref_goldar_rgd_kode") REFERENCES "ref_goldar" ("rgd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_REQUEST_DONOR_DARAH_R08" FOREIGN KEY ("trans_agenda_uptd_taum_id") REFERENCES "trans_agenda_uptd_mobile" ("taum_id") ON UPDATE NO ACTION ON DELETE NO ACTION
);

-- Dumping data for table public.trans_request_donor_darah: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
