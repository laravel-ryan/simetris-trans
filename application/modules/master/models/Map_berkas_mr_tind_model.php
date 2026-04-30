<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Map_berkas_mr_tind_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
	function get_berkasmrtind() {
		$this->db->select('MBMRT_KODE, MST_BERKAS_MR_MBMR_KODE, MBMR_NAMA, MST_PRODUK_MPRO_KODE, MPRO_NAMA, MBMRT_ISAKTIF, MBMRT_LASTUPDATE, MBMRT_USERUPDATE');
		$this->db->from('MAP_BERKAS_MR_TIND A');
		$this->db->join('MST_BERKAS_MR B', 'A.MST_BERKAS_MR_MBMR_KODE = B.MBMR_KODE', 'left');
		$this->db->join('MST_PRODUK C', 'A.MST_PRODUK_MPRO_KODE = C.MPRO_KODE', 'left'); 
		$qry = $this->db->get();
        return $qry;
    } 
	function get_berkasmrtind_by_id($id) {
		$this->db->select('MBMRT_KODE, MST_BERKAS_MR_MBMR_KODE, MBMR_NAMA, MST_PRODUK_MPRO_KODE, MPRO_NAMA, MBMRT_ISAKTIF, MBMRT_LASTUPDATE, MBMRT_USERUPDATE');
		$this->db->from('MAP_BERKAS_MR_TIND A');
		$this->db->join('MST_BERKAS_MR B', 'A.MST_BERKAS_MR_MBMR_KODE = B.MBMR_KODE', 'left');
		$this->db->join('MST_PRODUK C', 'A.MST_PRODUK_MPRO_KODE = C.MPRO_KODE', 'left'); 
		$this->db->where('A.MBMRT_KODE', $id); 
		$qry = $this->db->get();
        return $qry;
    }

	function get_berkasmrtind_by_name($name) {
		$this->db->select('MBMRT_KODE, MST_BERKAS_MR_MBMR_KODE, MBMR_NAMA, MST_PRODUK_MPRO_KODE, MPRO_NAMA, MBMRT_ISAKTIF, MBMRT_LASTUPDATE, MBMRT_USERUPDATE');
		$this->db->from('MAP_BERKAS_MR_TIND A');
		$this->db->join('MST_BERKAS_MR B', 'A.MST_BERKAS_MR_MBMR_KODE = B.MBMR_KODE', 'left');
		$this->db->join('MST_PRODUK C', 'A.MST_PRODUK_MPRO_KODE = C.MPRO_KODE', 'left'); 
		$this->db->like('lower(A.MBMRT_NAMA_TUJUAN)', strtolower($name)); 
		$qry = $this->db->get();
        return $qry;
    }

	public function getAllBerkasMr(){
		$this->db->select('MBMR_KODE, MBMR_NAMA');
		$this->db->from('MST_BERKAS_MR');
		$this->db->where('MBMR_ISAKTIF', '1');
		$this->db->order_by("MBMR_NAMA", "asc"); 
		$qry = $this->db->get();
        return $qry;
	}

	public function getAllProduk(){
		$this->db->select('MPRO_KODE, MPRO_NAMA');
		$this->db->from('MST_PRODUK'); 
		$this->db->where('MPRO_ISAKTIF', '1');
		$this->db->order_by("MPRO_NAMA", "asc"); 
		$qry = $this->db->get();
		return $qry;
	} 
	
 
    function getLastCode(){	
		$this->db->select('CAST(MAX(CAST(MBMRT_KODE AS INTEGER))+1 AS VARCHAR(10)) AS KODE ');
		$this->db->from('MAP_BERKAS_MR_TIND');  
		$this->db->where("REGEXP_LIKE (MBMRT_KODE, '^[0-9]+$')"); 
		$qry = $this->db->get();
		$ret = $qry->row()->KODE;
		return $ret; 
	}

	
    function insert($data) {


		$this->db->set('MBMRT_LASTUPDATE', 'SYSDATE', FALSE);
		$qry = $this->db->insert('MAP_BERKAS_MR_TIND', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->set('MBMRT_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->where('MBMRT_KODE', $id);
		$qry = $this->db->update('MAP_BERKAS_MR_TIND', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MAP_BERKAS_MR_TIND', array('MBMRT_KODE' => $id)); 
		return "1";
    }
	
}



