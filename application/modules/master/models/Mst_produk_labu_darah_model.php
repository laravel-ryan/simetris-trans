<?php
 /*
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 *   -01-2021  Devita S         Initial
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_produk_labu_darah_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

     function get_produklabudarah() {
        $this->db->select('MPLABU_MPRO_KODE
                            ,MPRO_NAMA
                            ,MPLABU_IS_DETAIL
                            ,MPLABU_ISAKTIF
                            ,MPLABU_NOURUT
                            ,REF_JENIS_DARAH_RJDRH_KODE
                            ,RJDRH_NAMA');
        $this->db->from('MST_PRODUK_LABU_DARAH');
        $this->db->join('MST_PRODUK', 'MST_PRODUK_LABU_DARAH.MPLABU_MPRO_KODE =MST_PRODUK.MPRO_KODE ', 'left');
        $this->db->join('REF_JENIS_DARAH', 'MST_PRODUK_LABU_DARAH.REF_JENIS_DARAH_RJDRH_KODE =REF_JENIS_DARAH.RJDRH_KODE ', 'left');
        $this->db->order_by("MPLABU_NOURUT", "asc");
        $qry = $this->db->get();
        return $qry;
    }
	
    function get_produklabudarah_by_id($id) {
        $this->db->select('MPLABU_MPRO_KODE
                            ,MPRO_NAMA
                            ,MPLABU_IS_DETAIL
                            ,MPLABU_ISAKTIF
                            ,MPLABU_NOURUT
                            ,REF_JENIS_DARAH_RJDRH_KODE
                            ,RJDRH_NAMA');
        $this->db->from('MST_PRODUK_LABU_DARAH');
        $this->db->join('MST_PRODUK', 'MST_PRODUK_LABU_DARAH.MPLABU_MPRO_KODE =MST_PRODUK.MPRO_KODE ', 'left');
        $this->db->join('REF_JENIS_DARAH', 'MST_PRODUK_LABU_DARAH.REF_JENIS_DARAH_RJDRH_KODE =REF_JENIS_DARAH.RJDRH_KODE ', 'left');
        $this->db->where('MPLABU_MPRO_KODE', $id); 
        $qry = $this->db->get();
        return $qry;

    }

    public function getAllProduk($kode_nama_produk){
        $where = "";

        $query = $this->db->query("
            SELECT MPRO_KODE
                    ,MPRO_NAMA
            FROM MST_PRODUK
            WHERE  LOWER(MPRO_KODE) LIKE LOWER('%" . $kode_nama_produk . "%') 
                    OR LOWER(MPRO_NAMA) LIKE LOWER('%" . $kode_nama_produk . "%') " . $where . "        
        ");
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return NULL;
        }
    }

    function getAllRefJenisDarah() {
        $this->db->select('RJDRH_KODE
                            ,RJDRH_NAMA');
        $this->db->from('REF_JENIS_DARAH');
        $this->db->order_by("RJDRH_KODE", "asc");
        $qry = $this->db->get();
        return $qry;
    }
	
    function insert($data) {
		$this->db->set('MPLABU_LASTUPDATE', 'SYSDATE', FALSE);
		$qry = $this->db->insert('MST_PRODUK_LABU_DARAH', $data);
		return "1";
    }
    
    function update($data, $id) {
		$this->db->set('MPLABU_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->where('MPLABU_MPRO_KODE', $id);
		$qry = $this->db->update('MST_PRODUK_LABU_DARAH', $data); 
		return "1";
    }
    
    function delete($id) {
        $this->db->delete('MST_PRODUK_LABU_DARAH', array('MPLABU_MPRO_KODE' => $id)); 
		return "1";
    }

    function get_count_idproduk($id) {
        $this->db->select('COUNT(*) AS JUMLAH');
        $this->db->from('MST_PRODUK_LABU_DARAH');
        $this->db->where('MPLABU_MPRO_KODE', $id); 
        $qry = $this->db->get();
        return $qry;

    }
	
}
