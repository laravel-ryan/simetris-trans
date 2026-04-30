<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_ply_dijamin_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_mst_ply_dijamin() {
		$this->db->select('MPLYD_KODE,0 AS IS_NEW,RCB_KODE,RCB_NAMA, MINS_KODE, MINS_NAMA, RKPL_NAMA, MPLYD_TGL_AWAL, MPLYD_TGL_AKHIR, MPLYD_PERSEN_DIJAMIN, MPLYD_NOMINAL_DIJAMIN, MPLYD_PERSEN_CS, MPLYD_NOMINAL_CS, MPLYD_PERSEN_SUBSIDI, MPLYD_NOMINAL_SUBSIDI, MPLYD_NOMINAL_JSRS, MPLYD_NOMINAL_JSBHP, MPLYD_NOMINAL_JSALAT, MPLYD_NOMINAL_JPOPERATOR, MPLYD_NOMINAL_JPANESTHESI, MPLYD_NOMINAL_JPPARAMEDIK, MPLYD_STATUS_JAMIN',false);
		$this->db->join ('REF_CARA_BAYAR', 'REF_CARA_BAYAR.RCB_KODE = MST_PLYRWT_DIJAMIN.REF_CARA_BAYAR_RCB_KODE');
		$this->db->join ('MST_UNIT_INSTALASI', 'MST_UNIT_INSTALASI.MINS_KODE = MST_PLYRWT_DIJAMIN.MST_UNIT_INSTALASI_MINS_KODE');
		$this->db->join ('REF_KATEGORI_PLY', 'REF_KATEGORI_PLY.RKPL_KODE = MST_PLYRWT_DIJAMIN.REF_KATEGORI_PLY_RKPL_KODE');
		$this->db->order_by('RCB_KODE, MINS_KODE, RKPL_KODE','asc');
		$qry = $this->db->get_where('MST_PLYRWT_DIJAMIN','MPLYD_ISPERAWATAN = 0');
        return $qry;
    }
	
	function get_mst_ply_dijamin_by_name($name)
	{
		$this->db->select('MPLYD_KODE,0 AS IS_NEW,RCB_NAMA,RCB_KODE,MINS_KODE, MINS_NAMA, RKPL_NAMA, MPLYD_TGL_AWAL, MPLYD_TGL_AKHIR, MPLYD_PERSEN_DIJAMIN, MPLYD_NOMINAL_DIJAMIN, MPLYD_PERSEN_CS, MPLYD_NOMINAL_CS, MPLYD_PERSEN_SUBSIDI, MPLYD_NOMINAL_SUBSIDI, MPLYD_NOMINAL_JSRS, MPLYD_NOMINAL_JSBHP, MPLYD_NOMINAL_JSALAT, MPLYD_NOMINAL_JPOPERATOR, MPLYD_NOMINAL_JPANESTHESI, MPLYD_NOMINAL_JPPARAMEDIK, MPLYD_STATUS_JAMIN', false);
		$this->db->join ('REF_CARA_BAYAR', 'REF_CARA_BAYAR.RCB_KODE = MST_PLYRWT_DIJAMIN.REF_CARA_BAYAR_RCB_KODE');
		$this->db->join ('MST_UNIT_INSTALASI', 'MST_UNIT_INSTALASI.MINS_KODE = MST_PLYRWT_DIJAMIN.MST_UNIT_INSTALASI_MINS_KODE');
		$this->db->join ('REF_KATEGORI_PLY', 'REF_KATEGORI_PLY.RKPL_KODE = MST_PLYRWT_DIJAMIN.REF_KATEGORI_PLY_RKPL_KODE');
		$this->db->like ('lower(RCB_NAMA)', strtolower($name));
		$this->db->order_by('RCB_KODE, MINS_KODE, RKPL_KODE','asc');
		$qry = $this->db->get_where('MST_PLYRWT_DIJAMIN','MPLYD_ISPERAWATAN = 0');
        return $qry;
	}

	function get_num_rows( $search = null)
	{
		if( $search ){
			$this->db->like ('lower(RCB_NAMA)', strtolower($search));
		}
		$this->db->where('MPLYD_ISPERAWATAN',0);
		$count = $this->db->count_all_results('MST_PLYRWT_DIJAMIN');
		return $count;
	}
    
	function get_kode_kategori_pelayanan() {
		$this->db->select('RKPL_KODE, RKPL_NAMA');
		$qry = $this->db->get('REF_KATEGORI_PLY');
        return $qry;
	}
	    
	function get_kode_cara_bayar() {
		$this->db->select('RCB_KODE, RCB_NAMA');
		$this->db->order_by('RCB_KODE','asc');
		$qry = $this->db->get('REF_CARA_BAYAR');
        return $qry;
	}
	
	function get_kode_unit_instalasi() {
		$this->db->select('MINS_KODE, MINS_NAMA');
		$this->db->where('MINS_LEVEL',1);
		$qry = $this->db->get('MST_UNIT_INSTALASI');
        return $qry;
	}

	function update_ply_dijamin( $arr, $id ){
		if( $arr )
		{
			$r_field = array('MPLYD_TGL_AWAL','MPLYD_TGL_AKHIR','REF_CARA_BAYAR_RCB_KODE','MST_UNIT_INSTALASI_MINS_KODE','REF_KATEGORI_PLY_RKPL_KODE');
			$bool = TRUE;
			foreach((array)$arr as $field=>$data){
				if( in_array($field, $r_field) ){
					$bool = FALSE;
				}
				$this->db->set($field,$data,$bool);
			}

			$this->db->where("MPLYD_KODE", $id);
			$upd = $this->db->update("MST_PLYRWT_DIJAMIN");
			return $upd;
		}
	}

	function create_ply_dijamin($arr)
	{
		if( $arr )
		{
			$r_field = array('MPLYD_TGL_AWAL','MPLYD_TGL_AKHIR','REF_CARA_BAYAR_RCB_KODE','MST_UNIT_INSTALASI_MINS_KODE','REF_KATEGORI_PLY_RKPL_KODE');
			$bool = TRUE;
			foreach((array)$arr as $field=>$data){
				if( in_array($field, $r_field) ){
					$bool = FALSE;
				}
				$this->db->set($field,$data,$bool);
			}

			$this->db->set('MPLYD_KODE','SC_MST_PLYRWT_DIJAMIN.nextval',FALSE);
			$insert = $this->db->insert('MST_PLYRWT_DIJAMIN');
			return $insert;
		}
	}	
}