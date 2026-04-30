<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class laporan_pegawai_lapor_spt_model extends MY_Model {

	public function __construct() {
		parent::__construct();

		$this->db = $this->load->database('sdm', true);
	}
    function dbGetDataLaporan($params){
        $where_tufp = " WHERE REF_JNS_FILE_UPL_PEG_RJFUP_KOD = '44' ";
        $where_tufp .=" AND TUFP_TGL_UPLOAD >= TO_DATE('".$params['tanggalAwal']."', 'DD-MM-YYYY') AND TUFP_TGL_UPLOAD <= TO_DATE('".$params['tanggalAkhir']."', 'DD-MM-YYYY')+1";
        $where = '';
        if($params['satuanKerja']){
            $where .= " AND MU.MSU_KODE IN ('" 
            . implode("','", $params['satuanKerja']) 
            . "') ";
        }

        // AND MU.MSU_KODE IN ()
        // AND TUFP.TUFP_TGL_UPLOAD >= TGL_MULAI AND TUFP.TUFP_TGL_UPLOAD <= TGL_SELESAI

        $sql ="SELECT 
        MP.MPG_KODE AS KODE_PEGAWAI,
        TRIM(MP.MPG_GELAR_DEPAN||' '||MP.MPG_NAMA||' '||MP.MPG_GELAR_BELAKANG) AS NAMA,
        MP.MPG_NIP AS NIP,
        MU.MSU_NAMA AS SATKER,
        MU.MSU_KODE AS SATKER_KODE,
        TO_CHAR(TUFP_TGL_UPLOAD, 'DD-MM-YYYY') AS TGL_LAPOR,
        TO_CHAR(TUFP_TGL_UPLOAD, 'YYYYMMDD') AS TGL_LAPOR_ORDER,
        TUFP.TUFP_ID AS ID_FILE
        FROM (
            SELECT TUFP_ID, MST_PEGAWAI_MPG_KODE, REF_JNS_FILE_UPL_PEG_RJFUP_KOD, TUFP_TGL_UPLOAD, 
            row_number() OVER (
                        PARTITION BY MST_PEGAWAI_MPG_KODE ORDER BY TUFP_TGL_UPLOAD DESC
                        ) RN
            FROM TRANS_UPLOAD_FILE_PEGAWAI $where_tufp)TUFP
        JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TUFP.MST_PEGAWAI_MPG_KODE
        JOIN (
                        SELECT
                            SUB_TUP.MST_PEGAWAI_MPG_KODE MPG_KODE,
                            SUB_TUP.MST_UNIT_MSU_KODE MSU_KODE,
                            row_number() over (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) RN
                        FROM TRANS_UNIT_PEGAWAI SUB_TUP
                        WHERE SUB_TUP.TUP_ISAKTIF = '1'
                            --AND (SUB_TUP.TUP_TGL_SKMULAI >= TO_DATE('".$params['tanggalAwal']."', 'DD-MM-YYYY') AND SUB_TUP.TUP_TGL_SKMULAI <= TO_DATE('".$params['tanggalAkhir']."', 'DD-MM-YYYY'))
                            AND (SUB_TUP.TUP_TGL_SKAKHIR >= TO_DATE('".$params['tanggalAwal']."', 'DD-MM-YYYY') OR SUB_TUP.TUP_TGL_SKAKHIR IS NULL)
                    ) TUP ON TUP.MPG_KODE = MP.MPG_KODE AND TUP.RN = 1
        JOIN MST_UNIT MU ON MU.MSU_KODE = TUP.MSU_KODE
        WHERE TUFP.RN = 1
        $where
        ";
// echo '<pre>';var_dump($sql);echo '<pre>';die();
        $query = $this->db->query($sql);
        return $query->result_array();
    }

    function getNamaFile($id){
        $this->db->select("TUFP.TUFP_LOKASI_FILE AS LOKASI");
        $this->db->select("TUFP.TUFP_NAMA_FILE AS NAMA");
        $this->db->select("MP.MPG_NIP AS NIP");
        $this->db->select("MP.MPG_NAMA AS NAMA_PEGAWAI");
        $this->db->where("TUFP.TUFP_ID", $id);
        $this->db->join('MST_PEGAWAI MP', 'TUFP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE', 'LEFT');
        $query = $this->db->get('TRANS_UPLOAD_FILE_PEGAWAI TUFP');
        $result = $query->row_array();
        return $result;
    }
}