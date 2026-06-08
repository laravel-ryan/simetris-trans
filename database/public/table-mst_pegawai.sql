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

/*
	Tipe Pegawai:
	1. Dokter
	2. Perawat
	3. Petugas Penunjang Medis
	4. Pegawai Non Medis
*/

-- Dumping structure for table public.mst_pegawai
CREATE TABLE IF NOT EXISTS "mst_pegawai" (
	"mpg_kode" VARCHAR(5) NOT NULL,
	"mpg_tipe_pegawai" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpg_handkey" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"mpg_gelar_depan" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"mpg_gelar_belakang" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"mpg_nama" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mpg_nick" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mpg_nip" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mpg_noktp" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mpg_noaskes" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mpg_alamat" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"mpg_kodepos" VARCHAR(6) NULL DEFAULT NULL::character varying,
	"mpg_jk" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpg_tinggi" BIGINT NULL DEFAULT NULL,
	"mpg_berat" BIGINT NULL DEFAULT NULL,
	"mpg_no_telp" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mpg_hp" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mpg_hp2" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mpg_email" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mpg_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpg_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mpg_userupdate" BIGINT NULL DEFAULT NULL,
	"ref_kelurahan_rkl_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"ref_agama_rag_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_marital_rma_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_goldar_rgd_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mst_smf_msmf_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mpg_is_verif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"ref_jenis_pegawai_rjpg_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mpg_tmp_lahir" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mpg_tgl_lahir" TIMESTAMP NULL DEFAULT NULL,
	"mps_is_wna" CHAR(1) NULL DEFAULT NULL::bpchar,
	"ref_negara_rne_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mpg_rt" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mpg_rw" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_propinsi_rpr_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"ref_kotakab_rko_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"ref_kecamatan_rkc_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mpg_hobi" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"mpg_ciri_khusus" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"mpg_cacat_tubuh" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"mpg_keterangan" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"ref_status_peg_rspg_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mpg_inisial" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mpg_no_npwp" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mpg_is_meninggal" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpg_ttd" BYTEA NULL DEFAULT NULL,
	"mpg_foto" BYTEA NULL DEFAULT NULL,
	"mpg_status_pelayanan" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpg_uid_kartu" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mpg_is_pensiun" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpg_profil_singkat" VARCHAR(4000) NULL DEFAULT NULL::character varying,
	"mpg_foto_publish" VARCHAR(50) NULL DEFAULT NULL::character varying,
	"mpg_email_instansi" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mpg_is_allow_wfh" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpg_insertdate" TIMESTAMP NULL DEFAULT NULL,
	"mpg_userinsert" BIGINT NULL DEFAULT NULL
);

COMMENT ON COLUMN mst_pegawai.mpg_tipe_pegawai IS '1=Dokter, 2=Perawat, 3=Petugas Penunjang Medis, 4=Pegawai Non Medis';

-- Dumping data for table public.mst_pegawai: -1 rows
INSERT INTO "mst_pegawai" ("mpg_kode") VALUES
	('1','4',NULL,NULL,NULL,'Sistem Administrator','Admin');


/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;