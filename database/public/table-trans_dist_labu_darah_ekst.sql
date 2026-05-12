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

-- Dumping structure for table public.trans_dist_labu_darah_ekst
CREATE TABLE IF NOT EXISTS "trans_dist_labu_darah_ekst" (
	"tdlde_id" CHAR(32) NOT NULL,
	"tdlde_no_transaksi" VARCHAR(21) NOT NULL,
	"tdlde_tanggal" TIMESTAMP NOT NULL,
	"mst_pegawai_mpg_kode" VARCHAR(5) NOT NULL,
	"mst_tmp_cool_brg_rs_mtcbrs_kd" VARCHAR(5) NOT NULL,
	"tdlde_norak" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"tdlde_no_baris" BIGINT NULL DEFAULT NULL,
	"tdlde_is_batal" CHAR(1) NOT NULL,
	"tdlde_ket_batal" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tdlde_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tdlde_userbatal" BIGINT NULL DEFAULT NULL,
	"tdlde_insertdate" TIMESTAMP NOT NULL,
	"tdlde_userinsert" BIGINT NOT NULL,
	"tdlde_lastupdate" TIMESTAMP NOT NULL,
	"tdlde_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("tdlde_id"),
	CONSTRAINT "TRANS_DIST_LABU_DARAH_EKST_R02" FOREIGN KEY ("mst_tmp_cool_brg_rs_mtcbrs_kd") REFERENCES "mst_tempat_cooler_barang_rs" ("mtcbrs_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);

-- Dumping data for table public.trans_dist_labu_darah_ekst: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
