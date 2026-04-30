<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_jenis_terapi_antibiotik extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_data_ref_jenis_terapi_antibiotik($like="") {
		$this->db->select('*');
        $this->db->where('RJTA_ISAKTIF', '1');
        $this->db->order_by('RJTA_NAMA', 'ASC');
        if($like){
            $this->db->like('lower(RJTA_NAMA)', strtolower($like));
        }
		$qry = $this->db->get('REF_JENIS_TERAPI_ANTIBIOTIK');
        return $qry;
    }
    
    function get_mst_terapi_antibiotik_by_kode($kode=""){
        $this->db->select('MST_TERAPI_BARANG_MEDIS.*');
        $this->db->select("REF_JENIS_TERAPI_ANTIBIOTIK.RJTA_NAMA || ' | '|| REF_JENIS_TERAPI_ANTIBIOTIK.RJTA_KODE AS REF_JNS_TRP_ANTBTK_RJTA_KODE ");
        $this->db->select("TO_CHAR(MTBM_TGL_AWAL, 'DD/MM/YYYY') AS MTBM_TGL_AWAL");
        $this->db->select("TO_CHAR(MTBM_TGL_AKHIR, 'DD/MM/YYYY') AS MTBM_TGL_AKHIR");
        $this->db->where('MST_BARANG_MEDIS_MBMDS_KODE', $kode);
        $this->db->join("REF_JENIS_TERAPI_ANTIBIOTIK","REF_JENIS_TERAPI_ANTIBIOTIK.RJTA_KODE = MST_TERAPI_BARANG_MEDIS.REF_JNS_TRP_ANTBTK_RJTA_KODE");
        $qry = $this->db->get('MST_TERAPI_BARANG_MEDIS');
        return $qry->result_array();
    }

	
	
}