CREATE OR REPLACE FUNCTION f_get_no_dist_labu_darah()
RETURNS VARCHAR
LANGUAGE plpgsql
AS $$
DECLARE
    no_distribusi VARCHAR(15);
BEGIN
    SELECT (SUBSTRING(MAX(tdld.tdld_no), LENGTH(MAX(tdld.tdld_no)) - 3, 4)::INTEGER + 1)::TEXT
    INTO no_distribusi
    FROM trans_distribusi_labu_darah tdld
    WHERE TO_CHAR(tdld.tdld_tgl_distribusi, 'YYYYMM') = TO_CHAR(CURRENT_DATE, 'YYYYMM');

    IF no_distribusi IS NULL THEN
        no_distribusi := '1';
    END IF;

    RETURN 'D'
           || TO_CHAR(CURRENT_DATE, 'YYYYMM')
           || LPAD(no_distribusi, 4, '0');
END;
$$;