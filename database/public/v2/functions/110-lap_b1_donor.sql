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

-- Dumping structure for function public.lap_b1_donor
CREATE OR REPLACE FUNCTION "lap_b1_donor"(tglreg1 TEXT, tglreg2 TEXT) RETURNS TABLE("USIA" text, "TOTALDONOR" bigint, "LAKI" bigint, "PEREMPUAN" bigint, "LAIN" bigint, "SUKARELA" bigint, "PENGGANTI" bigint, "SUKARELACEKALPERMANEN" bigint, "PENGGANTICEKALPERMANEN" bigint, "SUKARELACEKALSEMENTARA" bigint, "PENGGANTICEKALSEMENTARA" bigint) AS $$ 
    SELECT
        xxx."USIA",
        COUNT(xxx.mpd_no_kartu) AS "TOTALDONOR",
        SUM(xxx."LAKI") AS "LAKI",
        SUM(xxx."PEREMPUAN") AS "PEREMPUAN",
        SUM(xxx."LAIN") AS "LAIN",
        SUM(xxx."SUKARELA") AS "SUKARELA",
        SUM(xxx."PENGGANTI") AS "PENGGANTI",
        SUM(xxx."SUKARELACEKALPERMANEN") AS "SUKARELACEKALPERMANEN",
        SUM(xxx."PENGGANTICEKALPERMANEN") AS "PENGGANTICEKALPERMANEN",
        SUM(xxx."SUKARELACEKALSEMENTARA") AS "SUKARELACEKALSEMENTARA",
        SUM(xxx."PENGGANTICEKALSEMENTARA") AS "PENGGANTICEKALSEMENTARA"
    FROM
    (
        SELECT
            mpd.mpd_no_kartu,
            CASE
                WHEN EXTRACT(YEAR FROM age(current_date, mpd.mpd_tgl_lhr)) < 18 THEN '18THN'
                WHEN EXTRACT(YEAR FROM age(current_date, mpd.mpd_tgl_lhr)) BETWEEN 18 AND 24 THEN '18_24THN'
                WHEN EXTRACT(YEAR FROM age(current_date, mpd.mpd_tgl_lhr)) BETWEEN 25 AND 44 THEN '25_44THN'
                WHEN EXTRACT(YEAR FROM age(current_date, mpd.mpd_tgl_lhr)) BETWEEN 45 AND 59 THEN '45_59THN'
                WHEN EXTRACT(YEAR FROM age(current_date, mpd.mpd_tgl_lhr)) >= 60 THEN '60THN'
            END AS "USIA",
            CASE WHEN mpd.mpd_gender = 'L' THEN 1 ELSE 0 END AS "LAKI",
            CASE WHEN mpd.mpd_gender = 'P' THEN 1 ELSE 0 END AS "PEREMPUAN",
            CASE WHEN mpd.mpd_gender NOT IN ('L', 'P') THEN 1 ELSE 0 END AS "LAIN",
            CASE
                WHEN ('-' || STRING_AGG(tmcp.tmcp_jenis_donor::text, '-' ORDER BY tmcp.tmcp_jenis_donor)) LIKE '%1%' THEN 1
                ELSE 0
            END AS "SUKARELA",
            CASE
                WHEN ('-' || STRING_AGG(tmcp.tmcp_jenis_donor::text, '-' ORDER BY tmcp.tmcp_jenis_donor)) NOT LIKE '%1%' THEN 1
                ELSE 0
            END AS "PENGGANTI",
            CASE
                WHEN ('-' || STRING_AGG(tmcp.tmcp_jenis_donor::text, '-' ORDER BY tmcp.tmcp_jenis_donor)) LIKE '%1%'
                     AND SUM(COALESCE(tsld.tsld_hasil::integer, 0)) > 0 THEN 1
                ELSE 0
            END AS "SUKARELACEKALPERMANEN",
            CASE
                WHEN ('-' || STRING_AGG(tmcp.tmcp_jenis_donor::text, '-' ORDER BY tmcp.tmcp_jenis_donor)) NOT LIKE '%1%'
                     AND SUM(COALESCE(tsld.tsld_hasil::integer, 0)) > 0 THEN 1
                ELSE 0
            END AS "PENGGANTICEKALPERMANEN",
            CASE
                WHEN ('-' || STRING_AGG(tmcp.tmcp_jenis_donor::text, '-' ORDER BY tmcp.tmcp_jenis_donor)) LIKE '%1%'
                     AND tmcp.tmcp_status_diterima = '0' THEN 1
                ELSE 0
            END AS "SUKARELACEKALSEMENTARA",
            CASE
                WHEN ('-' || STRING_AGG(tmcp.tmcp_jenis_donor::text, '-' ORDER BY tmcp.tmcp_jenis_donor)) NOT LIKE '%1%'
                     AND tmcp.tmcp_status_diterima = '0' THEN 1
                ELSE 0
            END AS "PENGGANTICEKALSEMENTARA",
            ROW_NUMBER() OVER (
                PARTITION BY mpd.mpd_no_kartu
                ORDER BY tmcp.tmcp_tgl_registrasi DESC
            ) AS ordernumber
        FROM mst_pendonor_darah mpd
        JOIN trans_med_check_pendonor tmcp
          ON tmcp.mst_pend_drh_mpd_no_kartu = mpd.mpd_no_kartu
         AND COALESCE(tmcp.tmcp_isbatal, '0') = '0'
        LEFT JOIN trans_penerimaan_labu_darah tpld
          ON tpld.trans_med_checkup_tmcp_id = tmcp.tmcp_id
         AND COALESCE(tpld.tpld_is_batal, '0') = '0'
        LEFT JOIN trans_skrining_labu_darah tsld
          ON tsld.tsld_kode_labu = tpld.tpld_kode_labu
        LEFT JOIN ref_jenis_darah rjd
          ON rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
        WHERE tmcp.tmcp_tgl_registrasi BETWEEN
              to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
          AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
        GROUP BY
            mpd.mpd_no_kartu,
            mpd.mpd_tgl_lhr,
            mpd.mpd_gender,
            tmcp.tmcp_jenis_donor,
            tmcp.tmcp_status_diterima,
            tmcp.tmcp_tgl_registrasi
    ) AS xxx
    WHERE xxx.ordernumber = 1
    GROUP BY xxx."USIA"
    ORDER BY xxx."USIA";
 $$ LANGUAGE sql ROWS 1000;

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
