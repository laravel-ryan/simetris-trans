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

-- Dumping structure for table public.ref_antikogulan_labu_darah
CREATE TABLE IF NOT EXISTS "ref_antikogulan_labu_darah" (
	"rald_kode" VARCHAR(2) NOT NULL,
	"rald_nama" VARCHAR(100) NOT NULL,
	"rald_isaktif" CHAR(1) NOT NULL,
	"rald_lastupdate" TIMESTAMP NOT NULL,
	"rald_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("rald_kode")
);

-- Dumping data for table public.ref_antikogulan_labu_darah: -1 rows
INSERT INTO ref_antikogulan_labu_darah (
	rald_kode
	,rald_nama
	,rald_isaktif
	,rald_lastupdate
	,rald_userupdate
	)
VALUES (
	'1'
	,'CPDA-1'
	,'1'
	,TO_TIMESTAMP('2025-04-25 08:55:13', 'YYYY-MM-DD HH24:MI:SS')
	,1
	);

INSERT INTO ref_antikogulan_labu_darah (
	rald_kode
	,rald_nama
	,rald_isaktif
	,rald_lastupdate
	,rald_userupdate
	)
VALUES (
	'2'
	,'ACD-A'
	,'1'
	,TO_TIMESTAMP('2025-04-25 08:55:13', 'YYYY-MM-DD HH24:MI:SS')
	,1
	);

INSERT INTO ref_antikogulan_labu_darah (
	rald_kode
	,rald_nama
	,rald_isaktif
	,rald_lastupdate
	,rald_userupdate
	)
VALUES (
	'3'
	,'CPD'
	,'1'
	,TO_TIMESTAMP('2025-04-25 08:55:13', 'YYYY-MM-DD HH24:MI:SS')
	,1
	);

INSERT INTO ref_antikogulan_labu_darah (
	rald_kode
	,rald_nama
	,rald_isaktif
	,rald_lastupdate
	,rald_userupdate
	)
VALUES (
	'4'
	,'CP2D'
	,'1'
	,TO_TIMESTAMP('2025-04-25 08:55:13', 'YYYY-MM-DD HH24:MI:SS')
	,1
	);

INSERT INTO ref_antikogulan_labu_darah (
	rald_kode
	,rald_nama
	,rald_isaktif
	,rald_lastupdate
	,rald_userupdate
	)
VALUES (
	'5'
	,'Sodium Citrate (4%)'
	,'1'
	,TO_TIMESTAMP('2025-04-25 08:55:13', 'YYYY-MM-DD HH24:MI:SS')
	,1
	);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
