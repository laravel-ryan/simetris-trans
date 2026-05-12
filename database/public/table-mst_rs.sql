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

-- Dumping structure for table public.mst_rs
CREATE TABLE IF NOT EXISTS "mst_rs" (
	"mrs_id" BIGINT NOT NULL,
	"mrs_kode" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mrs_nama" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"mrs_alamat" VARCHAR(256) NULL DEFAULT NULL::character varying,
	"ref_kelurahan_rkl_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mrs_telp1" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mrs_telp2" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mrs_fax1" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mrs_fax2" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mrs_email" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mrs_website" VARCHAR(50) NULL DEFAULT NULL::character varying,
	"mrs_sk_rs" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mrs_tgl_skrs" TIMESTAMP NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mrs_sk_dir" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mrs_tgl_skdir" TIMESTAMP NULL DEFAULT NULL,
	"ref_jenis_rs_rjrs_kode" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"ref_kelas_rs_rkrs_kode" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mrs_jmlbed_vvip" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mrs_jmlbed_vip" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mrs_jmlbed_utama" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mrs_jmlbed_i" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mrs_jmlbed_ii" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mrs_jmlbed_iii" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mrs_jml_smf" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mrs_jml_instalasi" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mrs_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mrs_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mrs_userupdate" BIGINT NULL DEFAULT NULL,
	"mrs_kota" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mrs_kota_lain" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mrs_file_logo" VARCHAR(256) NULL DEFAULT NULL::character varying,
	"mrs_kode_anggaran" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mrs_kode_unit_org" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mrs_nama_unit_org" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mrs_kode_institusi" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mrs_nama_institusi" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mrs_kode_lokasi_angg" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mrs_npwp" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"mrs_kode_wilayah" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mrs_status_pengelolaan_aset" CHAR(1) NOT NULL,
	"mrs_kode_unit_aset" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mrs_kode_tarif_inacbg" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mrs_kode_surat" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mrs_label_rs" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mrs_nama_npwp" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mrs_jmlbed_igd" BIGINT NULL DEFAULT NULL,
	"ref_propinsi_rpr_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_kotakab_rko_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mrs_telp_humas" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mrs_sk_oleh" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mrs_sk_sifat" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mrs_sk_masa_berlaku" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mrs_nama_penyelenggara_rs" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mrs_luas_tanah" NUMERIC(10,2) NULL DEFAULT NULL::numeric,
	"mrs_luas_bangunan" NUMERIC(10,2) NULL DEFAULT NULL::numeric,
	"mrs_jmlbed_igd_cov" BIGINT NULL DEFAULT NULL,
	"mrs_id_induk" BIGINT NULL DEFAULT NULL,
	"mrs_is_id_rs_default" CHAR(1) NULL DEFAULT NULL::bpchar,
	PRIMARY KEY ("mrs_id")
);
CREATE INDEX IF NOT EXISTS "MRS_MPG_KODE" ON "mst_rs" ("mst_pegawai_mpg_kode");
CREATE INDEX "MRS_RJRS_KODE" ON "mst_rs" ("ref_jenis_rs_rjrs_kode");
CREATE INDEX "MRS_RKL_KODE" ON "mst_rs" ("ref_kelurahan_rkl_kode");
CREATE INDEX "MRS_RKRS_KODE" ON "mst_rs" ("ref_kelas_rs_rkrs_kode");

-- Dumping data for table public.mst_rs: -1 rows
INSERT INTO "mst_rs" ("mrs_id", "mrs_kode", "mrs_nama", "mrs_alamat", "ref_kelurahan_rkl_kode", "mrs_telp1", "mrs_telp2", "mrs_fax1", "mrs_fax2", "mrs_email", "mrs_website", "mrs_sk_rs", "mrs_tgl_skrs", "mst_pegawai_mpg_kode", "mrs_sk_dir", "mrs_tgl_skdir", "ref_jenis_rs_rjrs_kode", "ref_kelas_rs_rkrs_kode", "mrs_jmlbed_vvip", "mrs_jmlbed_vip", "mrs_jmlbed_utama", "mrs_jmlbed_i", "mrs_jmlbed_ii", "mrs_jmlbed_iii", "mrs_jml_smf", "mrs_jml_instalasi", "mrs_isaktif", "mrs_lastupdate", "mrs_userupdate", "mrs_kota", "mrs_kota_lain", "mrs_file_logo", "mrs_kode_anggaran", "mrs_kode_unit_org", "mrs_nama_unit_org", "mrs_kode_institusi", "mrs_nama_institusi", "mrs_kode_lokasi_angg", "mrs_npwp", "mrs_kode_wilayah", "mrs_status_pengelolaan_aset", "mrs_kode_unit_aset", "mrs_kode_tarif_inacbg", "mrs_kode_surat", "mrs_label_rs", "mrs_nama_npwp", "mrs_jmlbed_igd", "ref_propinsi_rpr_kode", "ref_kotakab_rko_kode", "mrs_telp_humas", "mrs_sk_oleh", "mrs_sk_sifat", "mrs_sk_masa_berlaku", "mrs_nama_penyelenggara_rs", "mrs_luas_tanah", "mrs_luas_bangunan", "mrs_jmlbed_igd_cov", "mrs_id_induk", "mrs_is_id_rs_default") VALUES
	(1, '1202R001', 'RSUP Dr Sardjito', 'Jl. Kesehatan No. 1 Sekip Yogyakarta', '3404060005', '+62-274-587333', '42', '+62-274-565639', '42', 'admin@sardjitohospital.co.id', 'http://www.sardjito.co.id', 'SK MenKes RS no. 126/Ka/B.VII/74', '1974-06-13 00:00:00', '25398', 'KP.03.03/MENKES/4833/2021', '2021-07-12 00:00:00', '002', NULL, '33', '76', '6', '75', '261', '250', '22', '52', '1', NULL, NULL, 'Yogyakarta', '3404015', 'logo_rs.png', '415582', '04', 'DIREKTORAT JENDERAL PELAYANAN KESEHATAN', '024', 'KEMENTERIAN KESEHATAN REPUBLIK INDONESIA', '04.02', '00.144.760.6.542.000', '0400', '1', '000', 'AP', 'D.XI', 'RUMAH SAKIT UMUM PUSAT Dr. SARDJITO', 'RUMAH SAKIT UMUM DR SARDJITO YOGYAKARTA DITJEN PELAYANAN KESEHATAN KEMENTRIAN KESEHATAN', 26, '34', '3404', '52', '52', '52', '52', NULL, 22.00, 22.00, 20, NULL, NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
