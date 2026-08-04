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

-- Dumping structure for function public.f_get_no_labu_darah
CREATE OR REPLACE FUNCTION "f_get_no_labu_darah"(prefjenisdarahkode VARCHAR, pparentbarcode VARCHAR, pparentistambahkantong VARCHAR) RETURNS VARCHAR AS $$ 
DECLARE
    noKunj INTEGER;
    refJenisDarahKode VARCHAR(2);
    noBarcodeFinal VARCHAR(10);
BEGIN
    IF prefjenisdarahkode IS NOT NULL THEN
        refJenisDarahKode := RPAD(prefjenisdarahkode, 2, '0');
    ELSE
        refJenisDarahKode := '00';
    END IF;

    IF pparentbarcode IS NOT NULL THEN
        IF pparentistambahkantong = '1' THEN
            SELECT
                SUBSTR(barcodeHead, 1, 9) ||
                (CAST(SUBSTR(barcodeHead, 10, 1) AS INTEGER) + 1)::TEXT
            INTO noBarcodeFinal
            FROM (
                SELECT MAX(tpld.tpld_kode_labu) AS barcodeHead
                FROM trans_penerimaan_labu_darah tpld
                WHERE tpld.tpld_status_labu IN ('1', '7')
                  AND tpld.tpld_kode_labu LIKE '%' || SUBSTR(pparentbarcode, 1, 9) || '%'
            ) q;
        ELSE
            SELECT SUBSTR(pparentbarcode, 1, 8) || refJenisDarahKode
            INTO noBarcodeFinal;
        END IF;
    ELSE
        SELECT
            CAST(
                SUBSTR(
                    COALESCE(barcodeHead, TO_CHAR(CURRENT_DATE, 'YYMM') || '0000'),
                    1, 8
                ) AS INTEGER
            ) + 1
        INTO noKunj
        FROM (
            SELECT MAX(tpld.tpld_kode_labu) AS barcodeHead
            FROM trans_penerimaan_labu_darah tpld
            WHERE tpld.tpld_kode_labu LIKE TO_CHAR(CURRENT_DATE, 'YYMM') || '%'
        ) q;

        SELECT noKunj::TEXT || refJenisDarahKode
        INTO noBarcodeFinal;
    END IF;

    RETURN noBarcodeFinal;
END;
 $$ LANGUAGE plpgsql;

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
