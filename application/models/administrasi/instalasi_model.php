<?php

class instalasi_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    public function getAll() {
		$this->db->select('MINS_KODE, MINS_NAMA');
		$this->db->from('MST_UNIT_INSTALASI');
		$this->db->where('MINS_ISAKTIF', '1'); 
		$qry = $this->db->get();
        return $qry;
    }

}

?>