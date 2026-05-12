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

-- Dumping structure for table public.mst_produk_labu_darah
CREATE TABLE IF NOT EXISTS "mst_produk_labu_darah" (
	"mplabu_mpro_kode" VARCHAR(10) NOT NULL,
	"mplabu_is_detail" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mplabu_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mplabu_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mplabu_userupdate" BIGINT NULL DEFAULT NULL,
	"mplabu_nourut" BIGINT NULL DEFAULT NULL,
	"ref_jenis_darah_rjdrh_kode" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("mplabu_mpro_kode"),
	CONSTRAINT "MST_PRODUK_LABU_DARAH_FK2" FOREIGN KEY ("mplabu_mpro_kode") REFERENCES "mst_produk" ("mpro_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);

-- Dumping data for table public.mst_produk_labu_darah: -1 rows
INSERT INTO "mst_produk_labu_darah" ("mplabu_mpro_kode", "mplabu_is_detail", "mplabu_isaktif", "mplabu_lastupdate", "mplabu_userupdate", "mplabu_nourut", "ref_jenis_darah_rjdrh_kode") VALUES
	('01.17', '0', '0', '2013-12-13 16:39:14', 42, NULL, NULL),
	('01.17.001', '1', '1', '2013-12-13 16:39:14', 42, 1, '0'),
	('01.17.002', '1', '1', '2013-12-13 16:39:14', 42, 3, '2'),
	('01.17.003', '1', '1', '2013-12-13 16:39:14', 42, 5, '5'),
	('01.17.004', '1', '1', '2013-12-13 16:39:14', 42, 7, NULL),
	('01.17.005', '1', '1', '2013-12-13 16:39:14', 42, 8, NULL),
	('01.17.006', '1', '1', '2013-12-13 16:39:14', 42, 9, NULL),
	('01.17.007', '0', '1', '2013-12-13 16:39:14', 42, 10, NULL),
	('01.17.008', '0', '1', '2013-12-13 16:39:14', 42, 11, NULL),
	('01.17.009', '1', '1', '2013-12-13 16:39:14', 42, 12, NULL),
	('01.17.010', '0', '1', '2013-12-13 16:39:14', 42, 13, NULL),
	('01.17.011', '1', '1', '2013-12-13 16:39:14', 42, 14, '6'),
	('01.17.012', '0', '1', '2013-12-13 16:39:14', 42, 15, NULL),
	('01.17.013', '0', '1', '2013-12-13 16:39:14', 42, 16, NULL),
	('01.17.014', '1', '1', '2013-12-13 16:39:14', 42, 17, NULL),
	('01.17.015', '1', '1', '2013-12-13 16:39:14', 42, 2, '1'),
	('01.17.016', '1', '1', '2013-12-13 16:39:14', 42, 4, '3'),
	('01.17.017', '1', '1', '2013-12-13 16:39:14', 42, 6, '4'),
	('01.17.018', '1', '1', '2013-12-13 16:39:14', 42, 18, NULL),
	('01.17.019', '1', '1', '2013-12-13 16:39:14', 42, 19, NULL),
	('01.17.020', '1', '1', '2019-07-01 16:39:14', 42, 20, '9'),
	('01.17.021', '1', '1', '2019-07-01 16:39:14', 42, 21, NULL),
	('01.17.022', '0', '1', '2019-07-01 16:39:14', 42, 22, '8'),
	('01.17.023', '0', '1', '2019-07-01 16:39:14', 42, 23, NULL),
	('01.17.024', '0', '1', '2019-07-01 16:39:14', 42, 24, NULL),
	('01.17.027', '0', '1', '2019-07-01 16:39:14', 42, 25, NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
