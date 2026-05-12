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

-- Dumping structure for table public.mst_group_user
CREATE TABLE IF NOT EXISTS "mst_group_user" (
	"mst_grup_mg_id" BIGINT NOT NULL,
	"mst_user_mu_id" BIGINT NOT NULL,
	"mgu_isaktif" CHAR(1) NOT NULL,
	"mgu_lastupdate" TIMESTAMP NOT NULL,
	"mgu_userupdate" BIGINT NOT NULL,
	"mgu_is_default" CHAR(1) NULL DEFAULT NULL::bpchar,
	PRIMARY KEY ("mst_grup_mg_id", "mst_user_mu_id")
);

-- Dumping data for table public.mst_group_user: 3 rows
INSERT INTO "mst_group_user" ("mst_grup_mg_id", "mst_user_mu_id", "mgu_isaktif", "mgu_lastupdate", "mgu_userupdate", "mgu_is_default") VALUES
	(116, 1, '1', '2019-06-12 09:02:21', 740, '1'),
	(116, 6, '1', '2026-05-11 14:39:08.3102', 1, '1');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
