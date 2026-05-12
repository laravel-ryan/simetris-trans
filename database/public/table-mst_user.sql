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

-- Dumping structure for table public.mst_user
CREATE TABLE IF NOT EXISTS "mst_user" (
	"mu_userid" BIGINT NOT NULL,
	"mu_username" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mu_password" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"mu_namalengkap" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mst_group_mg_id" BIGINT NULL DEFAULT NULL,
	"mu_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mu_islogin" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mu_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mu_userupdate" BIGINT NULL DEFAULT NULL,
	"mu_email" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"mst_unit_msu_kode" VARCHAR(4000) NULL DEFAULT NULL::character varying,
	"mst_peg_mpg_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mu_confirm" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mst_peg_res_mpres_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mu_is_resident" CHAR(1) NOT NULL,
	"mu_lastlogin" TIMESTAMP NULL DEFAULT NULL,
	"mu_lastactivity" TIMESTAMP NULL DEFAULT NULL,
	"mu_ip_login" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"mu_is_allow_akses_luar" CHAR(1) NOT NULL DEFAULT '0',
	"mu_new_password" CHAR(60) NULL DEFAULT NULL::bpchar,
	"mu_lastupdate_password" TIMESTAMP NULL DEFAULT NULL,
	"mu_is_peneliti" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mu_no_identitas_peneliti" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mst_peg_mpg_kode_dpjp" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mst_ruang_periksa_mrp_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("mu_userid"),
	UNIQUE ("mu_userid"),
	UNIQUE ("mu_username")
);

-- Dumping data for table public.mst_user: 1 rows
INSERT INTO "mst_user" ("mu_userid", "mu_username", "mu_password", "mu_namalengkap", "mst_group_mg_id", "mu_isaktif", "mu_islogin", "mu_lastupdate", "mu_userupdate", "mu_email", "mst_unit_msu_kode", "mst_peg_mpg_kode", "mu_confirm", "mst_peg_res_mpres_kode", "mu_is_resident", "mu_lastlogin", "mu_lastactivity", "mu_ip_login", "mu_is_allow_akses_luar", "mu_new_password", "mu_lastupdate_password", "mu_is_peneliti", "mu_no_identitas_peneliti", "mst_peg_mpg_kode_dpjp", "mst_ruang_periksa_mrp_kode") VALUES
	(1, 'sistem', '7c222fb2927d828af22f592134e8932480637c0d', 'Sistem', 116, '1', '1', '2019-06-12 09:02:21', 740, NULL, NULL, NULL, '0', NULL, '0', '2026-05-11 15:58:35.539132', '2020-07-13 11:11:47', '127.0.0.1', '0', '$2y$13$.YGPlqx0bJnoZ0wpcT3Nr.5eXEWRFZ9AxT3CDqG2uRcfnBWHRsbXa', '2023-08-16 14:32:56', NULL, NULL, NULL, NULL),
	(6, 'nanank', 'c2b6a38b8a1a0e0db300bad5c666fdd481803291', 'Nanang', 116, '1', '1', '2026-05-11 14:39:08.3102', 1, 'nanang@email.com', '', NULL, NULL, NULL, '0', NULL, NULL, NULL, '0', '$2y$13$c885aBYrhBIKBNXwa1EwhOPhQqKNAqlmrOcPfJiHHYziWiRZZlVbi', '2026-05-11 14:39:08.3102', NULL, NULL, NULL, NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
