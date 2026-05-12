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

-- Dumping structure for table public.trans_pelayanan_pasien
CREATE TABLE IF NOT EXISTS "trans_pelayanan_pasien" (
	"tppas_id" BIGINT NOT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NOT NULL,
	"tppas_noreg" VARCHAR(25) NOT NULL,
	"tppas_nomr" VARCHAR(25) NOT NULL,
	"mst_paket_tarif_mpt_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mst_produk_mpro_kode" VARCHAR(10) NOT NULL,
	"tppas_qty" VARCHAR(3) NOT NULL,
	"tppas_tgl_ply" TIMESTAMP NOT NULL,
	"tppas_is_cito" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tppas_harga" BIGINT NULL DEFAULT NULL,
	"mst_unit_instalasi_mins_kode" VARCHAR(6) NULL DEFAULT NULL::character varying,
	"trans_ruang_rawat_trrwt_id" BIGINT NULL DEFAULT NULL,
	"tppas_status_batal" CHAR(1) NULL DEFAULT NULL::bpchar,
	"ref_alasan_rals_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tppas_ket_batal" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"tppas_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tppas_userupdate" BIGINT NULL DEFAULT NULL,
	"tppas_insertdate" TIMESTAMP NULL DEFAULT NULL,
	"tppas_userinsert" BIGINT NULL DEFAULT NULL,
	"tppas_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tppas_userbatal" BIGINT NULL DEFAULT NULL,
	"tr_opclose_shift_ttockrs_id" BIGINT NULL DEFAULT NULL,
	"tppas_is_autocharge" CHAR(1) NOT NULL,
	"tppas_keterangan" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"mst_icd9cm_micd9cm_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"tppas_is_rujuk_luar_rs" CHAR(1) NOT NULL,
	"tppas_status_pelayanan" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"mst_tind_idi_mtidi_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mst_pkt_prod_mppro_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tppas_nominal_overhead" NUMERIC(17,2) NULL DEFAULT NULL::numeric,
	"tppas_nominal_total_overhead" NUMERIC(17,2) NULL DEFAULT NULL::numeric,
	"tppas_nominal_unit_cost" NUMERIC(17,2) NULL DEFAULT NULL::numeric,
	"tppas_nominal_total_unit_cost" NUMERIC(17,2) NULL DEFAULT NULL::numeric,
	"tppas_nominal_bov_gaji" NUMERIC(17,2) NULL DEFAULT NULL::numeric,
	"tppas_nominal_bov_rutin" NUMERIC(17,2) NULL DEFAULT NULL::numeric,
	"tppas_nominal_bov_penyusutan" NUMERIC(17,2) NULL DEFAULT NULL::numeric,
	"mst_rs_mrs_id" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("tppas_id"),
	CONSTRAINT "TRANS_PELAYANAN_PASIEN_R02" FOREIGN KEY ("trans_kunj_pasien_tkpas_id") REFERENCES "trans_kunj_pasien" ("tkpas_id") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRNS_PLYN_PSIEN_MST_PROD_FK" FOREIGN KEY ("mst_produk_mpro_kode") REFERENCES "mst_produk" ("mpro_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRNS_PLYN_PSIEN_REF_ALSN_FK" FOREIGN KEY ("ref_alasan_rals_kode") REFERENCES "ref_alasan" ("rals_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRNS_PLYN_PSIN_MST_UNT_INST_FK" FOREIGN KEY ("mst_unit_instalasi_mins_kode") REFERENCES "mst_unit_instalasi" ("mins_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "TPPAS_TKPAS_ID" ON "trans_pelayanan_pasien" ("trans_kunj_pasien_tkpas_id");
CREATE INDEX "NOREG_TR_PLY_PAS_IDX" ON "trans_pelayanan_pasien" ("tppas_noreg");
CREATE INDEX "TPPAS_MINS_KODE" ON "trans_pelayanan_pasien" ("mst_unit_instalasi_mins_kode");
CREATE INDEX "TPPAS_MPRO_KODE" ON "trans_pelayanan_pasien" ("mst_produk_mpro_kode");
CREATE INDEX "TPPAS_NOMR" ON "trans_pelayanan_pasien" ("tppas_nomr");
CREATE INDEX "TPPAS_RALS_KODE" ON "trans_pelayanan_pasien" ("ref_alasan_rals_kode");
CREATE INDEX "TPPAS_STATUS_BATAL" ON "trans_pelayanan_pasien" ("tppas_status_batal");
CREATE INDEX "TPPAS_TGL_PLY_NATIVE" ON "trans_pelayanan_pasien" ("tppas_tgl_ply");
CREATE INDEX "TPPAS_TRRWT_ID" ON "trans_pelayanan_pasien" ("trans_ruang_rawat_trrwt_id");

-- Dumping data for table public.trans_pelayanan_pasien: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
