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

-- Dumping structure for table public.trans_kirim_labu_darah_ekst
CREATE TABLE IF NOT EXISTS "trans_kirim_labu_darah_ekst" (
	"tklde_id" CHAR(32) NOT NULL,
	"tklde_no_transaksi" VARCHAR(30) NOT NULL,
	"tklde_tanggal" TIMESTAMP NOT NULL,
	"mst_pegawai_mpg_kode" VARCHAR(5) NOT NULL,
	"mst_inst_luar_mil_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tklde_nama_instansi" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"ref_cara_bayar_rcb_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"tklde_nomor_bol" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"tklde_nomor_barcode" VARCHAR(25) NOT NULL,
	"tklde_is_batal" CHAR(1) NOT NULL,
	"tklde_ket_batal" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tklde_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tklde_userbatal" BIGINT NULL DEFAULT NULL,
	"tklde_insertdate" TIMESTAMP NOT NULL,
	"tklde_userinsert" BIGINT NOT NULL,
	"tklde_lastupdate" TIMESTAMP NOT NULL,
	"tklde_userupdate" BIGINT NOT NULL,
	"tklde_catatan" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tklde_is_kirim" CHAR(1) NOT NULL,
	"tklde_tgl_kirim" TIMESTAMP NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_kirim" VARCHAR(5) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("tklde_id"),
	CONSTRAINT "TRANS_KIRIM_LABU_DARAH_EKSTR02" FOREIGN KEY ("mst_inst_luar_mil_kode") REFERENCES "mst_instansi_luar" ("mil_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_KIRIM_LABU_DARAH_EKSTR03" FOREIGN KEY ("ref_cara_bayar_rcb_kode") REFERENCES "ref_cara_bayar" ("rcb_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);

-- Dumping data for table public.trans_kirim_labu_darah_ekst: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
