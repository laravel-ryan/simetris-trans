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

-- Dumping structure for table public.trans_privileges
CREATE TABLE IF NOT EXISTS "trans_privileges" (
	"mst_group_mg_id" BIGINT NOT NULL,
	"mst_application_ma_id" BIGINT NOT NULL,
	PRIMARY KEY ("mst_group_mg_id", "mst_application_ma_id")
);

-- Dumping data for table public.trans_privileges: -1 rows
INSERT INTO "trans_privileges" ("mst_group_mg_id", "mst_application_ma_id") VALUES
	(116, 1),
	(116, 2),
	(116, 3),
	(116, 4),
	(116, 5),
	(116, 6),
	(116, 7),
	(116, 8),
	(116, 9),
	(116, 10),
	(116, 11),
	(116, 12),
	(116, 13),
	(116, 14),
	(116, 15),
	(116, 16),
	(116, 17),
	(116, 18),
	(116, 19),
	(116, 20),
	(116, 21),
	(116, 22),
	(116, 24),
	(116, 25),
	(116, 26),
	(116, 27),
	(116, 28),
	(116, 29),
	(116, 30),
	(116, 31),
	(116, 34),
	(116, 36),
	(116, 37),
	(116, 38),
	(116, 39),
	(116, 40),
	(116, 41),
	(116, 42);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
