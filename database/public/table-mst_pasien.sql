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

-- Dumping structure for table public.mst_pasien
CREATE TABLE IF NOT EXISTS "mst_pasien" (
	"mpas_norm" VARCHAR(10) NOT NULL,
	"mpas_tgldaftar" TIMESTAMP NULL DEFAULT NULL,
	"mpas_nama" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mpas_tmp_lhr" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mpas_tgl_lhr" TIMESTAMP NULL DEFAULT NULL,
	"mpas_gender" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpas_notelp" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mpas_noident" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mpas_status_wni" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpas_alamat" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"mpas_rt" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"mpas_rw" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"mpas_kodepos" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mpas_nama_sutri" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"mpas_nama_ayah" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"mpas_nama_ibu" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"mpas_foto" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"mpas_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mpas_userupdate" BIGINT NULL DEFAULT NULL,
	"ref_suku_rsuku_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_bahasa_rbhs_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_title_rttl_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_marital_rma_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_agama_rag_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_goldar_rgd_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_negara_rne_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_propinsi_rpr_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"ref_kotakab_rko_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"ref_kecamatan_rkc_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"ref_kelurahan_rkl_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"ref_pekerjaan_rpk_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_pendidikan_rpe_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_pekerjaan_rpk_kode_sutri" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_pendidikan_rpe_kode_sutri" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_pekerjaan_rpk_kode_ayah" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_pendidikan_rpe_kode_ayah" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_pekerjaan_rpk_kode_ibu" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_pendidikan_rpe_kode_ibu" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mpas_kodebayi" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpas_norm_ibu" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mpas_umur_perkiraan" BIGINT NULL DEFAULT NULL,
	"mpas_is_sistem" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpas_norm_lain" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mpas_deposit" NUMERIC(17,2) NOT NULL,
	"mpas_userdaftar" BIGINT NULL DEFAULT NULL,
	"mpas_status_rm_pasien" CHAR(1) NOT NULL,
	"mpas_is_meninggal" CHAR(1) NOT NULL,
	"mpas_tgl_meninggal" TIMESTAMP NULL DEFAULT NULL,
	"mpas_rhesus" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpas_finger" VARCHAR(4000) NULL DEFAULT NULL::character varying,
	"mpas_email" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mpas_alamat_ktp" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"mpas_rt_ktp" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mpas_rw_ktp" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"ref_propinsi_rpr_kode_ktp" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"ref_kotakab_rko_kode_ktp" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"ref_kecamatan_rkc_kode_ktp" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"ref_kelurahan_rkl_kode_ktp" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mpas_kodepos_ktp" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mpas_notelp_keluarga" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mpas_is_hambatan_komunikasi" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpas_nama_hambatan" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mpas_id_ihs" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"set_file_shar_serv_sfsserv_kod" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mpas_no_registry_tb" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"mpas_no_rm_berlaku" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mpas_noident_2" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mpas_pasphrase" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mpas_finger_2" VARCHAR(4000) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("mpas_norm"),
	CONSTRAINT "MST_PASIEN_R01" FOREIGN KEY ("ref_propinsi_rpr_kode") REFERENCES "ref_propinsi" ("rpr_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_PASIEN_R02" FOREIGN KEY ("ref_kotakab_rko_kode") REFERENCES "ref_kotakab" ("rko_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_PASIEN_R04" FOREIGN KEY ("ref_kelurahan_rkl_kode") REFERENCES "ref_kelurahan" ("rkl_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_PASIEN_R05" FOREIGN KEY ("ref_propinsi_rpr_kode_ktp") REFERENCES "ref_propinsi" ("rpr_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_PASIEN_R06" FOREIGN KEY ("ref_kotakab_rko_kode_ktp") REFERENCES "ref_kotakab" ("rko_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_PASIEN_R08" FOREIGN KEY ("ref_kelurahan_rkl_kode_ktp") REFERENCES "ref_kelurahan" ("rkl_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_PASIEN_REF_AGAMA_FK" FOREIGN KEY ("ref_agama_rag_kode") REFERENCES "ref_agama" ("rag_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_PASIEN_REF_GOLDAR_FK" FOREIGN KEY ("ref_goldar_rgd_kode") REFERENCES "ref_goldar" ("rgd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_PASIEN_REF_NEGARA_FK" FOREIGN KEY ("ref_negara_rne_kode") REFERENCES "ref_negara" ("rne_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_PASIEN_REF_PEKERJAAN_FK" FOREIGN KEY ("ref_pekerjaan_rpk_kode") REFERENCES "ref_pekerjaan" ("rpk_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_PASIEN_REF_PEKERJAAN_FKV1" FOREIGN KEY ("ref_pekerjaan_rpk_kode_sutri") REFERENCES "ref_pekerjaan" ("rpk_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_PASIEN_REF_PEKERJAAN_FKV2" FOREIGN KEY ("ref_pekerjaan_rpk_kode_ayah") REFERENCES "ref_pekerjaan" ("rpk_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_PASIEN_REF_PEKERJAAN_FKV3" FOREIGN KEY ("ref_pekerjaan_rpk_kode_ibu") REFERENCES "ref_pekerjaan" ("rpk_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "MPAS_NOIDENT_IDX" ON "mst_pasien" ("mpas_noident");
CREATE INDEX "MPAS_NORM_IBU" ON "mst_pasien" ("mpas_norm_ibu");
CREATE INDEX "MPAS_RAG_KODE" ON "mst_pasien" ("ref_agama_rag_kode");
CREATE INDEX "MPAS_RGD_KODE" ON "mst_pasien" ("ref_goldar_rgd_kode");
CREATE INDEX "MPAS_RKC_KODE" ON "mst_pasien" ("ref_kecamatan_rkc_kode");
CREATE INDEX "MPAS_RKL_KODE" ON "mst_pasien" ("ref_kelurahan_rkl_kode");
CREATE INDEX "MPAS_RKO_KODE" ON "mst_pasien" ("ref_kotakab_rko_kode");
CREATE INDEX "MPAS_RMA_KODE" ON "mst_pasien" ("ref_marital_rma_kode");
CREATE INDEX "MPAS_RNE_KODE" ON "mst_pasien" ("ref_negara_rne_kode");
CREATE INDEX "MPAS_RPE_KODE1" ON "mst_pasien" ("ref_pendidikan_rpe_kode");
CREATE INDEX "MPAS_RPK_KODE1" ON "mst_pasien" ("ref_pekerjaan_rpk_kode");
CREATE INDEX "MPAS_RPR_KODE" ON "mst_pasien" ("ref_propinsi_rpr_kode");
CREATE INDEX "MPAS_RSUKU_KODE" ON "mst_pasien" ("ref_suku_rsuku_kode");
CREATE INDEX "NAMA_PAS_IDX" ON "mst_pasien" ("mpas_nama");
CREATE INDEX "TGL_LHR_IDX" ON "mst_pasien" ("mpas_tgl_lhr");

-- Dumping data for table public.mst_pasien: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
