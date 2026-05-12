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

-- Dumping structure for table public.trans_mr_vital_sign
CREATE TABLE IF NOT EXISTS "trans_mr_vital_sign" (
	"tmrvs_id" BIGINT NOT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NOT NULL,
	"tmrvs_noreg" VARCHAR(21) NOT NULL,
	"tmrvs_nomr" VARCHAR(15) NOT NULL,
	"tmrvs_tgl" TIMESTAMP NOT NULL,
	"tmrvs_sistole" NUMERIC(5,2) NULL DEFAULT NULL::numeric,
	"tmrvs_diastole" NUMERIC(5,2) NULL DEFAULT NULL::numeric,
	"tmrvs_suhu" NUMERIC(5,2) NULL DEFAULT NULL::numeric,
	"tmrvs_nadi" NUMERIC(5,0) NULL DEFAULT NULL::numeric,
	"tmrvs_respirasi" BIGINT NULL DEFAULT NULL,
	"tmrvs_is_nyeri" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tmrvs_skor_nyeri" BIGINT NULL DEFAULT NULL,
	"tmrvs_skor_malnutrisi_gizi" BIGINT NULL DEFAULT NULL,
	"ref_mtd_pnlaian_nyeri_rmpn_kd" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"tmrvs_insertdate" TIMESTAMP NOT NULL,
	"tmrvs_userinsert" BIGINT NOT NULL,
	"tmrvs_lastupdate" TIMESTAMP NOT NULL,
	"tmrvs_userupdate" BIGINT NOT NULL,
	"trans_wo_operasi_twopr_id" BIGINT NULL DEFAULT NULL,
	"tmrvs_isi" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tmrvs_tegangan" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tmrvs_irama" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tmrvs_respirasi_tipe" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tmrvs_respirasi_irama" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tmrvs_is_td_tak_terukur" CHAR(1) NOT NULL,
	"tmrvs_status_nadi" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tmrvs_spo2" BIGINT NULL DEFAULT NULL,
	"trans_monitor_tind_hd_tmthd_id" BIGINT NULL DEFAULT NULL,
	"det_tr_mon_tind_hd_dtmthd_id" BIGINT NULL DEFAULT NULL,
	"trans_transfusi_uptd_ttu_id" BIGINT NULL DEFAULT NULL,
	"tmrvs_tahapan_transfusi" BIGINT NULL DEFAULT NULL,
	"trans_mon_tind_kemo_tmtk_id" BIGINT NULL DEFAULT NULL,
	"tmrvs_kesadaran_pas_inap" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tmrvs_is_pakai_o2" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tmrvs_persen_o2" NUMERIC(5,2) NULL DEFAULT NULL::numeric,
	"tmrvs_gds" BIGINT NULL DEFAULT NULL,
	"tmrvs_output_urin" BIGINT NULL DEFAULT NULL,
	"trans_emr_transfer_pas_tetp_id" CHAR(32) NULL DEFAULT NULL::bpchar,
	"tmrvs_gcs_eye" BIGINT NULL DEFAULT NULL,
	"tmrvs_gcs_motorik" BIGINT NULL DEFAULT NULL,
	"tmrvs_gcs_verbal" BIGINT NULL DEFAULT NULL,
	"tmrvs_skor_gcs" BIGINT NULL DEFAULT NULL,
	"tmrvs_discharge" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tmrvs_proteinura" BIGINT NULL DEFAULT NULL,
	"tmrvs_sianosis" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tmrvs_kapiler" BIGINT NULL DEFAULT NULL,
	"tmrvs_retraksi" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tmrvs_skor_ews" BIGINT NULL DEFAULT NULL,
	"tmrvs_jenis_ews" CHAR(1) NOT NULL,
	"tmrvs_is_henti_jantung" CHAR(1) NOT NULL,
	"tmrvs_is_pakai_nebulizer" CHAR(1) NOT NULL,
	"tmrvs_is_muntah" CHAR(1) NOT NULL,
	"tmrvs_suhu_ruang" NUMERIC(5,2) NULL DEFAULT NULL::numeric,
	"tmrvs_is_kmc" CHAR(1) NOT NULL,
	"tmrvs_bb" NUMERIC(7,3) NULL DEFAULT NULL::numeric,
	PRIMARY KEY ("tmrvs_id"),
	CONSTRAINT "TRANS_MR_VITAL_SIGN_R07" FOREIGN KEY ("trans_transfusi_uptd_ttu_id") REFERENCES "trans_transfusi_uptd" ("ttu_id") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "TMRVS_UPTD_TTU_ID" ON "trans_mr_vital_sign" ("trans_transfusi_uptd_ttu_id");
CREATE INDEX "TMRVS_TKPAS_ID" ON "trans_mr_vital_sign" ("trans_kunj_pasien_tkpas_id");
CREATE INDEX "TMRVS_TMTK_ID" ON "trans_mr_vital_sign" ("trans_mon_tind_kemo_tmtk_id");
CREATE INDEX "TMRVS_NOMR" ON "trans_mr_vital_sign" ("tmrvs_nomr");

-- Dumping data for table public.trans_mr_vital_sign: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
