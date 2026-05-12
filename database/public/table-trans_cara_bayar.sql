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

-- Dumping structure for table public.trans_cara_bayar
CREATE TABLE IF NOT EXISTS "trans_cara_bayar" (
	"tcbyr_id" BIGINT NOT NULL,
	"tcbyr_tgl_awal" TIMESTAMP NULL DEFAULT NULL,
	"tcbyr_tgl_akhir" TIMESTAMP NULL DEFAULT NULL,
	"tcbyr_no_urut" BIGINT NOT NULL,
	"tcbyr_noreg" VARCHAR(25) NOT NULL,
	"tcbyr_nomr" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"tcbyr_jns_bayar" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"tcbyr_nosjp" VARCHAR(50) NULL DEFAULT NULL::character varying,
	"tcbyr_nopst" VARCHAR(50) NULL DEFAULT NULL::character varying,
	"tcbyr_maks_jam" BIGINT NULL DEFAULT NULL,
	"tcbyr_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tcbyr_userupdate" BIGINT NULL DEFAULT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NULL DEFAULT NULL,
	"ref_cr_byr_rcb_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mst_peg_mpg_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_hub_peserta_rhpst_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_gol_peserta_rgp_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_kelas_rkls_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_jns_peg_rjpg_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_jns_jab_fung_rjjabf_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_jns_jab_str_rjjabs_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_gol_peg_rgpg_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tcbyr_mpiks_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"tcbyr_nama_peg" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tcbyr_genderpst" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tcbyr_namapst" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tcbyr_tgl_lahir_pst" TIMESTAMP NULL DEFAULT NULL,
	"tcbyr_catatan" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"tcbyr_tgl_jaminan" TIMESTAMP NULL DEFAULT NULL,
	"tcbyr_nama_jns_peserta" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tcbyr_kode_ppk_i" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"tcbyr_nama_ppk_i" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tcbyr_is_bridging" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tcbyr_tgl_jaminan_lama" TIMESTAMP NULL DEFAULT NULL,
	"tcbyr_no_jaminan_lama" VARCHAR(50) NULL DEFAULT NULL::character varying,
	"tcbyr_is_generate_sistem" CHAR(1) NOT NULL,
	"tcbyr_tgl_generate" TIMESTAMP NULL DEFAULT NULL,
	"tcbyr_user_generate" BIGINT NULL DEFAULT NULL,
	"tcbyr_ket_generate" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tcbyr_status_generate" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tcbyr_is_via_anjungan" CHAR(1) NOT NULL,
	"tcbyr_kode_spesialisasi_bpjs" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"tcbyr_kode_dokter_bpjs" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"ref_kelas_rkls_kode_hak" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tcbyr_no_surat_skdp_bpjs" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"tcbyr_is_allow_reservasi" CHAR(1) NOT NULL,
	PRIMARY KEY ("tcbyr_id"),
	CONSTRAINT "TRANS_CARA_BAYAR_R01" FOREIGN KEY ("trans_kunj_pasien_tkpas_id") REFERENCES "trans_kunj_pasien" ("tkpas_id") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_CARA_BAYAR_R02" FOREIGN KEY ("ref_kelas_rkls_kode_hak") REFERENCES "ref_kelas" ("rkls_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_CR_BYR_REF_CR_BYR_FK" FOREIGN KEY ("ref_cr_byr_rcb_kode") REFERENCES "ref_cara_bayar" ("rcb_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_CR_BYR_REF_KLS_FK" FOREIGN KEY ("ref_kelas_rkls_kode") REFERENCES "ref_kelas" ("rkls_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "NOPST_IDX" ON "trans_cara_bayar" ("tcbyr_nopst");
CREATE INDEX "TCBYR_NOMR" ON "trans_cara_bayar" ("tcbyr_nomr");
CREATE INDEX "TCBYR_NOREG_IDX" ON "trans_cara_bayar" ("tcbyr_noreg");
CREATE INDEX "TCBYR_NOSJP" ON "trans_cara_bayar" ("tcbyr_nosjp");
CREATE INDEX "TCBYR_RCB_KODE" ON "trans_cara_bayar" ("ref_cr_byr_rcb_kode");
CREATE INDEX "TCBYR_RGP_KODE" ON "trans_cara_bayar" ("ref_gol_peserta_rgp_kode");
CREATE INDEX "TCBYR_RHPST_KODE" ON "trans_cara_bayar" ("ref_hub_peserta_rhpst_kode");
CREATE INDEX "TCBYR_RKLS_KODE" ON "trans_cara_bayar" ("ref_kelas_rkls_kode");
CREATE INDEX "TCBYR_TGL_AKHIR" ON "trans_cara_bayar" ("tcbyr_tgl_akhir");
CREATE INDEX "TCBYR_TGL_AWAL" ON "trans_cara_bayar" ("tcbyr_tgl_awal");
CREATE INDEX "TCBYR_TKPAS_ID" ON "trans_cara_bayar" ("trans_kunj_pasien_tkpas_id");

-- Dumping data for table public.trans_cara_bayar: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
