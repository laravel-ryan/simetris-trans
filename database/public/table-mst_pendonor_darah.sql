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

-- Dumping structure for table public.mst_pendonor_darah
CREATE TABLE IF NOT EXISTS "mst_pendonor_darah" (
	"mpd_no_kartu" VARCHAR(15) NOT NULL,
	"mpd_nama_pendonor" VARCHAR(100) NOT NULL,
	"mpd_tgldaftar" TIMESTAMP NOT NULL,
	"mpd_userdaftar" BIGINT NOT NULL,
	"mpd_tmp_lhr" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mpd_tgl_lhr" TIMESTAMP NULL DEFAULT NULL,
	"mpd_gender" CHAR(1) NOT NULL,
	"mpd_notelp" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mpd_noident" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mpd_status_wni" CHAR(1) NOT NULL,
	"mpd_alamat" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mpd_rt" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mpd_rw" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mpd_kodepos" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"ref_goldar_rgd_kode" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"ref_negara_rne_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_propinsi_rpr_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_kotakab_rko_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"ref_kecamatan_rkc_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"ref_kelurahan_rkl_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"ref_pekerjaan_rpk_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mpd_lastupdate" TIMESTAMP NOT NULL,
	"mpd_userupdate" BIGINT NOT NULL,
	"mpd_is_pegawai_rs" CHAR(1) NOT NULL,
	"mst_pegawai_mpg_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_agama_rag_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mpd_catatan" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"mpd_file_photo" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mst_pegawai_mpg_kode_petugas" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mpd_rhesus" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpd_is_cekal_permanen" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpd_alasan_cekal_permanen" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"ref_als_cekal_dnr_drh_racdd_kd" VARCHAR(3) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("mpd_no_kartu"),
	CONSTRAINT "MST_PENDONOR_DARAH_R01" FOREIGN KEY ("ref_goldar_rgd_kode") REFERENCES "ref_goldar" ("rgd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_PENDONOR_DARAH_R02" FOREIGN KEY ("ref_negara_rne_kode") REFERENCES "ref_negara" ("rne_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_PENDONOR_DARAH_R03" FOREIGN KEY ("ref_propinsi_rpr_kode") REFERENCES "ref_propinsi" ("rpr_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_PENDONOR_DARAH_R04" FOREIGN KEY ("ref_kotakab_rko_kode") REFERENCES "ref_kotakab" ("rko_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_PENDONOR_DARAH_R06" FOREIGN KEY ("ref_kelurahan_rkl_kode") REFERENCES "ref_kelurahan" ("rkl_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_PENDONOR_DARAH_R07" FOREIGN KEY ("ref_pekerjaan_rpk_kode") REFERENCES "ref_pekerjaan" ("rpk_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_PENDONOR_DARAH_R08" FOREIGN KEY ("ref_agama_rag_kode") REFERENCES "ref_agama" ("rag_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_PENDONOR_DARAH_R10" FOREIGN KEY ("ref_als_cekal_dnr_drh_racdd_kd") REFERENCES "ref_alasan_cekal_donor_darah" ("racdd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "mst_pendonor_darah_mpd_noident_idx" ON "mst_pendonor_darah" ("mpd_noident");

-- Dumping data for table public.mst_pendonor_darah: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
