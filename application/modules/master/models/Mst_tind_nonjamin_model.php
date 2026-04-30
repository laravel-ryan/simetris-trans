<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_tind_nonjamin_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
	function get_tindnonjamin() {
		$this->db->select('MTNJMN_KODE, MTNJMN_TGL_AWAL, MTNJMN_TGL_AKHIR, MTNJMN_LASTUPDATE, MTNJMN_USERUPDATE, MST_PRODUK_MPRO_KODE,MPRO_NAMA, REF_CARA_BAYAR_RCB_KODE, RCB_NAMA, MTNJMN_PERSEN_SUBSIDI, MTNJMN_NOMINAL_SUBSIDI, MTNJMN_KETERANGAN ');
		$this->db->from('MST_TIND_NONJAMIN');
		$this->db->join('MST_PRODUK', 'MST_TIND_NONJAMIN.MST_PRODUK_MPRO_KODE = MST_PRODUK.MPRO_KODE', 'left');
		$this->db->join('REF_CARA_BAYAR', 'MST_TIND_NONJAMIN.REF_CARA_BAYAR_RCB_KODE = REF_CARA_BAYAR.RCB_KODE', 'left'); 
		$qry = $this->db->get();
        return $qry;
    }
	
	function get_tindnonjamin_by_id($id) {
		$this->db->select('MTNJMN_KODE, MTNJMN_TGL_AWAL, MTNJMN_TGL_AKHIR, MTNJMN_LASTUPDATE, MTNJMN_USERUPDATE, MST_PRODUK_MPRO_KODE,MPRO_NAMA, REF_CARA_BAYAR_RCB_KODE, RCB_NAMA, MTNJMN_PERSEN_SUBSIDI, MTNJMN_NOMINAL_SUBSIDI, MTNJMN_KETERANGAN ');
		$this->db->from('MST_TIND_NONJAMIN');
		$this->db->join('MST_PRODUK', 'MST_TIND_NONJAMIN.MST_PRODUK_MPRO_KODE = MST_PRODUK.MPRO_KODE', 'left');
		$this->db->join('REF_CARA_BAYAR', 'MST_TIND_NONJAMIN.REF_CARA_BAYAR_RCB_KODE = REF_CARA_BAYAR.RCB_KODE', 'left'); 
		$this->db->where('MST_TIND_NONJAMIN.MTNJMN_KODE', $id); 
		$qry = $this->db->get();
        return $qry;
    }

	function get_tindnonjamin_by_name($key) {
		$this->db->select('MTNJMN_KODE, MTNJMN_TGL_AWAL, MTNJMN_TGL_AKHIR, MTNJMN_LASTUPDATE, MTNJMN_USERUPDATE, MST_PRODUK_MPRO_KODE,MPRO_NAMA, REF_CARA_BAYAR_RCB_KODE, RCB_NAMA, MTNJMN_PERSEN_SUBSIDI, MTNJMN_NOMINAL_SUBSIDI, MTNJMN_KETERANGAN ');
		$this->db->from('MST_TIND_NONJAMIN');
		$this->db->join('MST_PRODUK', 'MST_TIND_NONJAMIN.MST_PRODUK_MPRO_KODE = MST_PRODUK.MPRO_KODE', 'left');
		$this->db->join('REF_CARA_BAYAR', 'MST_TIND_NONJAMIN.REF_CARA_BAYAR_RCB_KODE = REF_CARA_BAYAR.RCB_KODE', 'left'); 
		$this->db->like('lower(MST_TIND_NONJAMIN.MTNJMN_NAMA_TUJUAN)', strtolower($key)); 
		$qry = $this->db->get();
        return $qry;
    }

	public function getAllProduct(){
		$this->db->select('MPRO_KODE, MPRO_NAMA');
		$this->db->from('MST_PRODUK');
		$this->db->where('MPRO_ISAKTIF', '1');
		$this->db->order_by("MPRO_NAMA", "asc"); 
		$qry = $this->db->get();
        return $qry;
	}
	public function getAllProductByNama($nama){
		$this->db->select('MPRO_KODE, MPRO_NAMA');
		$this->db->from('MST_PRODUK');
		$this->db->like('MPRO_NAMA', $nama); 
		$this->db->order_by("MPRO_NAMA", "asc"); 
		$qry = $this->db->get();
        return $qry;
	}

	public function getAllCaraBayar(){
		$this->db->select('RCB_KODE, RCB_NAMA');
		$this->db->from('REF_CARA_BAYAR'); 
		$this->db->where(array('RCB_ISAKTIF'=> '1','RCB_LEVEL'=>'3')); 
		$this->db->order_by("RCB_NAMA", "asc"); 
		$qry = $this->db->get();
		return $qry;
	} 
	
 
	
    function getLastCode(){	
		$this->db->select('CAST(MAX(CAST(MTNJMN_KODE AS INTEGER))+1 AS VARCHAR(10)) AS KODE ');
		$this->db->from('MST_TIND_NONJAMIN');  
		$this->db->where("REGEXP_LIKE (MTNJMN_KODE, '^[0-9]+$')"); 
		$qry = $this->db->get();
		$ret = $qry->row()->KODE;
		return $ret; 
	}
    function insert($data) {  
		$this->db->set('MTNJMN_LASTUPDATE', 'SYSDATE', FALSE);
		$qry = $this->db->insert('MST_TIND_NONJAMIN', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->set('MTNJMN_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->where('MTNJMN_KODE', $id);
		$qry = $this->db->update('MST_TIND_NONJAMIN', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_TIND_NONJAMIN', array('MTNJMN_KODE' => $id)); 
		return "1";
    }
	
}



