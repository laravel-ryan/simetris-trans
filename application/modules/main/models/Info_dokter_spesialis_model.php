<?php

class info_dokter_spesialis_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    public function loadAllSmf() {
        $query = $this->db->query("   
            SELECT MSMF_KODE, MSMF_NAMA FROM MST_SMF WHERE MSMF_ISAKTIF = '1' ORDER BY MSMF_NAMA ASC
        ");
        return $query;
    }

    public function loadInfoDokterSpesialis($cari) {
        $where = '';
        if (!empty($cari['kodeSmf'])) {
            $where .= " WHERE TIDS.MST_SMF_MSMF_KODE = '" . $cari['kodeSmf'] . "'";
            if (!empty($cari['namaDokter'])) {
                $where .= " AND LOWER(TIDS.TIDRSP_NAMA_DOKTER) LIKE LOWER( '%" . $cari['namaDokter'] . "%') ";
            }
        } else {
            $where .= " WHERE LOWER(TIDS.TIDRSP_NAMA_DOKTER) LIKE LOWER( '%" . $cari['namaDokter'] . "%') ";
        }
        $query = $this->db->query("
            SELECT  TIDS.TIDRSP_ID,
		MS.MSMF_NAMA,
		TIDS.TIDRSP_NAMA_DOKTER,
		TIDS.TIDRSP_NOTELP,
		TIDS.TIDRSP_NOHP,
		TIDS.TIDRSP_ALAMAT,
		TIDS.TIDRSP_TEMPAT_TUGAS
            FROM TMP_INFO_DR_SPESIALIS TIDS
            LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = TIDS.MST_SMF_MSMF_KODE
            " . $where . "
            ORDER BY TIDS.TIDRSP_NAMA_DOKTER ASC  
        ");
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

}