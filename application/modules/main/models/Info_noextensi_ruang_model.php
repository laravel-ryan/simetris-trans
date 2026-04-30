<?php

class info_noextensi_ruang_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
     * @global info_noextensi_ruang
     * @internal load data notelp extensi ruangan hierarchical
     * @since 3/27/2014
     * @return type
     */
    public function loadNoExtensiRuangan($cari) {
        $case = "";
        $where = "";
        $order = "";

        if (!empty($cari['namaSatuan'])) {
            $where .= "  AND LOWER(MINR.MINOER_NAMA_JABSAT) LIKE LOWER('%" . $cari['namaSatuan'] . "%')  ";
            $case = "  ,CASE WHEN INSTR(LOWER('_' || REPLACE(MINOER_NAMA_JABSAT, ' ', '_')), LOWER('_" . $cari['namaSatuan'] . "')) > 0
                                    THEN INSTR(LOWER('_' || REPLACE(MINOER_NAMA_JABSAT, ' ', '_')), LOWER('_" . $cari['namaSatuan'] . "'))
                            ELSE 999
                            END AS URUTAN";
            $order = "  ORDER BY URUTAN
                        ,INSTR(LOWER(MINOER_NAMA_JABSAT), LOWER('" . $cari['namaSatuan'] . "'))
                        ,REPLACE(LOWER(MINOER_NAMA_JABSAT), LOWER('" . $cari['namaSatuan'] . "'))";
        }

        if (!empty($cari['kodeUnit'])) {
            $where .= "  AND MINR.MST_UNIT_MSU_KODE LIKE '" . $cari['kodeUnit'] . "%'  ";
        }

        $query = $this->db->query("
            SELECT *
                FROM (
                        SELECT DISTINCT (MINOER_ID) MINOER_ID
                                ,MU.MSU_KODE
                                ,'- ' || INITCAP(MU.MSU_NAMA) AS MSU_NAMA
                                ,'- ' || INITCAP(MINR.MINOER_NAMA_JABSAT) AS MINOER_NAMA_JABSAT
                                ,LENGTH(MU.MSU_KODE) AS KODE_LEVEL
                                ,MINOER_NOEXT
                                ,MINOER_NOTELP
                                ,CASE 
                                        WHEN MINR.MINOER_ISAKTIF = '1'
                                                THEN 'Aktif'
                                        ELSE 'Tidak Aktif'
                                        END STATUS_AKTIF
                                ,MINR.MINOER_ISAKTIF
                                " . $case . "
                        FROM MST_UNIT MU
                        INNER JOIN MST_INFO_NOEXT_RUANG MINR ON MINR.MST_UNIT_MSU_KODE = MU.MSU_KODE
                        WHERE MU.MSU_ISAKTIF = '1'
                        " . $where . " CONNECT BY PRIOR MU.MSU_KODE = MU.MSU_PARENT
                        ORDER SIBLINGS BY MU.MSU_KODE
                        ) EXTENSI " . $order . "
               
        ");
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

}