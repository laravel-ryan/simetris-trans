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

-- Dumping structure for function public.lap_b2_donor
CREATE OR REPLACE FUNCTION "lap_b2_donor"(tglreg1 TEXT, tglreg2 TEXT) RETURNS TABLE("USIA" text, "TOTALDONOR" bigint, "OPOSBARU" bigint, "ONEGBARU" bigint, "APOSBARU" bigint, "ANEGBARU" bigint, "BPOSBARU" bigint, "BNEGBARU" bigint, "ABPOSBARU" bigint, "ABNEGBARU" bigint, "TDKTAHUPOSBARU" bigint, "TDKTAHUNEGBARU" bigint, "OPOS" bigint, "ONEG" bigint, "APOS" bigint, "ANEG" bigint, "BPOS" bigint, "BNEG" bigint, "ABPOS" bigint, "ABNEG" bigint, "TDKTAHUPOS" bigint, "TDKTAHUNEG" bigint) AS $$ 
    SELECT
        xxx."USIA",
        COUNT(xxx.mpd_no_kartu) AS "TOTALDONOR",
        SUM(xxx."OPOSBARU") AS "OPOSBARU",
        SUM(xxx."ONEGBARU") AS "ONEGBARU",
        SUM(xxx."APOSBARU") AS "APOSBARU",
        SUM(xxx."ANEGBARU") AS "ANEGBARU",
        SUM(xxx."BPOSBARU") AS "BPOSBARU",
        SUM(xxx."BNEGBARU") AS "BNEGBARU",
        SUM(xxx."ABPOSBARU") AS "ABPOSBARU",
        SUM(xxx."ABNEGBARU") AS "ABNEGBARU",
        SUM(xxx."TDKTAHUPOSBARU") AS "TDKTAHUPOSBARU",
        SUM(xxx."TDKTAHUNEGBARU") AS "TDKTAHUNEGBARU",
        SUM(xxx."OPOS") AS "OPOS",
        SUM(xxx."ONEG") AS "ONEG",
        SUM(xxx."APOS") AS "APOS",
        SUM(xxx."ANEG") AS "ANEG",
        SUM(xxx."BPOS") AS "BPOS",
        SUM(xxx."BNEG") AS "BNEG",
        SUM(xxx."ABPOS") AS "ABPOS",
        SUM(xxx."ABNEG") AS "ABNEG",
        SUM(xxx."TDKTAHUPOS") AS "TDKTAHUPOS",
        SUM(xxx."TDKTAHUNEG") AS "TDKTAHUNEG"
    FROM
    (
        SELECT DISTINCT
            mpd.mpd_no_kartu,
            date_trunc('day', tmcp.tmcp_tgl_registrasi) AS tgl_reg,
            CASE
                WHEN EXTRACT(YEAR FROM age(current_date, mpd.mpd_tgl_lhr)) < 18 THEN '18THN'
                WHEN EXTRACT(YEAR FROM age(current_date, mpd.mpd_tgl_lhr)) BETWEEN 18 AND 24 THEN '18_24THN'
                WHEN EXTRACT(YEAR FROM age(current_date, mpd.mpd_tgl_lhr)) BETWEEN 25 AND 44 THEN '25_44THN'
                WHEN EXTRACT(YEAR FROM age(current_date, mpd.mpd_tgl_lhr)) BETWEEN 45 AND 59 THEN '45_59THN'
                WHEN EXTRACT(YEAR FROM age(current_date, mpd.mpd_tgl_lhr)) >= 60 THEN '60THN'
            END AS "USIA",
            CASE WHEN tmcp.tmcp_tgl_registrasi BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                  AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '1'
                      AND tmcp.ref_goldar_rgd_kode = '4' THEN 1 ELSE 0 END AS "OPOSBARU",
            CASE WHEN tmcp.tmcp_tgl_registrasi BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                  AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '2'
                      AND tmcp.ref_goldar_rgd_kode = '4' THEN 1 ELSE 0 END AS "ONEGBARU",
            CASE WHEN tmcp.tmcp_tgl_registrasi BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                  AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '1'
                      AND tmcp.ref_goldar_rgd_kode = '1' THEN 1 ELSE 0 END AS "APOSBARU",
            CASE WHEN tmcp.tmcp_tgl_registrasi BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                  AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '2'
                      AND tmcp.ref_goldar_rgd_kode = '1' THEN 1 ELSE 0 END AS "ANEGBARU",
            CASE WHEN tmcp.tmcp_tgl_registrasi BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                  AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '1'
                      AND tmcp.ref_goldar_rgd_kode = '2' THEN 1 ELSE 0 END AS "BPOSBARU",
            CASE WHEN tmcp.tmcp_tgl_registrasi BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                  AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '2'
                      AND tmcp.ref_goldar_rgd_kode = '2' THEN 1 ELSE 0 END AS "BNEGBARU",
            CASE WHEN tmcp.tmcp_tgl_registrasi BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                  AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '1'
                      AND tmcp.ref_goldar_rgd_kode = '3' THEN 1 ELSE 0 END AS "ABPOSBARU",
            CASE WHEN tmcp.tmcp_tgl_registrasi BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                  AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '2'
                      AND tmcp.ref_goldar_rgd_kode = '3' THEN 1 ELSE 0 END AS "ABNEGBARU",
            CASE WHEN tmcp.tmcp_tgl_registrasi BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                  AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '1'
                      AND tmcp.ref_goldar_rgd_kode = '5' THEN 1 ELSE 0 END AS "TDKTAHUPOSBARU",
            CASE WHEN tmcp.tmcp_tgl_registrasi BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                  AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '2'
                      AND tmcp.ref_goldar_rgd_kode = '5' THEN 1 ELSE 0 END AS "TDKTAHUNEGBARU",
            CASE WHEN tmcp.tmcp_tgl_registrasi NOT BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                      AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '1'
                      AND tmcp.ref_goldar_rgd_kode = '4' THEN 1 ELSE 0 END AS "OPOS",
            CASE WHEN tmcp.tmcp_tgl_registrasi NOT BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                      AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '2'
                      AND tmcp.ref_goldar_rgd_kode = '4' THEN 1 ELSE 0 END AS "ONEG",
            CASE WHEN tmcp.tmcp_tgl_registrasi NOT BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                      AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '1'
                      AND tmcp.ref_goldar_rgd_kode = '1' THEN 1 ELSE 0 END AS "APOS",
            CASE WHEN tmcp.tmcp_tgl_registrasi NOT BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                      AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '2'
                      AND tmcp.ref_goldar_rgd_kode = '1' THEN 1 ELSE 0 END AS "ANEG",
            CASE WHEN tmcp.tmcp_tgl_registrasi NOT BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                      AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '1'
                      AND tmcp.ref_goldar_rgd_kode = '2' THEN 1 ELSE 0 END AS "BPOS",
            CASE WHEN tmcp.tmcp_tgl_registrasi NOT BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                      AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '2'
                      AND tmcp.ref_goldar_rgd_kode = '2' THEN 1 ELSE 0 END AS "BNEG",
            CASE WHEN tmcp.tmcp_tgl_registrasi NOT BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                      AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '1'
                      AND tmcp.ref_goldar_rgd_kode = '3' THEN 1 ELSE 0 END AS "ABPOS",
            CASE WHEN tmcp.tmcp_tgl_registrasi NOT BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                      AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '2'
                      AND tmcp.ref_goldar_rgd_kode = '3' THEN 1 ELSE 0 END AS "ABNEG",
            CASE WHEN tmcp.tmcp_tgl_registrasi NOT BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                      AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '1'
                      AND tmcp.ref_goldar_rgd_kode = '5' THEN 1 ELSE 0 END AS "TDKTAHUPOS",
            CASE WHEN tmcp.tmcp_tgl_registrasi NOT BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                      AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '2'
                      AND tmcp.ref_goldar_rgd_kode = '5' THEN 1 ELSE 0 END AS "TDKTAHUNEG",
            ROW_NUMBER() OVER (
                PARTITION BY mpd.mpd_no_kartu
                ORDER BY tmcp.tmcp_tgl_registrasi ASC
            ) AS ordernumber
        FROM mst_pendonor_darah mpd
        JOIN trans_med_check_pendonor tmcp
          ON tmcp.mst_pend_drh_mpd_no_kartu = mpd.mpd_no_kartu
        WHERE tmcp.tmcp_tgl_registrasi BETWEEN
              to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
          AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
          AND COALESCE(tmcp.tmcp_isbatal, '0') = '0'
        GROUP BY
            mpd.mpd_no_kartu,
            mpd.mpd_tgl_lhr,
            tmcp.tmcp_tgl_registrasi,
            tmcp.tmcp_rhesus,
            tmcp.ref_goldar_rgd_kode,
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
