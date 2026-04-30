<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Test_postgre_model extends MY_Model {

	public function __construct() {
		parent::__construct();
    }

    function get(){
        $sql='SELECT "DMKLD_KODE", "MST_KANT_LABU_DARAH_MKLD_KD", "DMKLD_NO_LOT", "DMKLD_TGL_ED", "DMKLD_IS_AKTIF", "DMKLD_INSERTDATE", "DMKLD_USERINSERT", "DMKLD_LASTUPDATE", "DMKLD_USERUPDATE", "DMKLD_IS_BATAL", "DMKLD_KET_BATAL", "DMKLD_BATALDATE", "DMKLD_USERBATAL"
	FROM public."DET_MST_KANTONG_LABU_DARAH"';
        $query= $this->db->query($sql);
        $result = $query->result_array();
        return $result;
    }

    function getdettrkirim(){
        $sql="SELECT * FROM det_tr_kirim_labu_darah_uptd LIMIT 100 offset 0";
        $query= $this->db->query($sql);
        $result = $query->result_array();
        return $result;
    }
}