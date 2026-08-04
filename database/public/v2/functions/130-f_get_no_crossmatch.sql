CREATE OR REPLACE FUNCTION f_get_no_crossmatch()
RETURNS BIGINT
LANGUAGE plpgsql
AS $$
DECLARE
    seq INTEGER;
BEGIN
    SELECT COUNT(tcu.tcu_id) + 1
    INTO seq
    FROM trans_crossmatch_uptd tcu
    WHERE tcu.tcu_tgl_crossmatch::date = CURRENT_DATE;

    RETURN (
        TO_CHAR(CURRENT_DATE, 'YYYYMMDD') ||
        LPAD(seq::TEXT, 3, '0')
    )::BIGINT;
END;
$$;