<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Mst_template_kueri_ikipeg_model extends MY_Model {

    public function __construct() {
        parent::__construct();
        $this->load->helper('application_helper');
        $this->db = $this->load->database('sdm', true);
    }
    var $id_BKU;

    function dbsFunctionDataBKU(){
        $this->db->select('MTKIP_KODE,MTKIP_NAMA, MTKIP_NAMA_FUNGSI, MTKIP_IS_AKTIF, MTKIP_QUERY');
        $this->db->from('MST_TEMPLATE_KUERI_IKI_PEG');  
        $this->db->order_by('MTKIP_KODE', 'ASC');
        // $this->db->where('REF_KATEGORI_BKU_RKB_KODE', $GLOBALS['id_BKU'] );
    }

    public function count_all_bku(){
        $this->dbsFunctionDataBKU();
        return $this->db->count_all_results();
    }

    public function getDataBKU(){
        // $GLOBALS['id_BKU'] = $id;
        $this->dbsFunctionDataBKU();
        $query = $this->db->get();
        return $query->result();
    }

    function getDataBKUById($id) {
        $this->db->select('MTKIP_KODE,MTKIP_NAMA, MTKIP_NAMA_FUNGSI, MTKIP_IS_AKTIF, MTKIP_QUERY');
        $this->db->from('MST_TEMPLATE_KUERI_IKI_PEG');
        $this->db->where('MTKIP_KODE', $id); 
        $qry = $this->db->get();
        return $qry;
    }

    function delete($id) {
        $this->db->where('MTKIP_KODE', "'".$id."'");
        $this->db->delete('MST_TEMPLATE_KUERI_IKI_PEG');
    }

    function cekdata($id) {
        return $this->db->query("SELECT * FROM MST_TEMPLATE_KUERI_IKI_PEG WHERE MTKIP_KODE = ".$id)->result();
    }

    function update($data, $id) {
        $this->db->where('MTKIP_KODE',$id);
        $this->db->set('MTKIP_LASTUPDATE', 'SYSDATE',FALSE);
        $qry = $this->db->update('MST_TEMPLATE_KUERI_IKI_PEG', $data);
        return $qry;
    }

    function insert($data) {
        $this->db->set('MTKIP_INSERTDATE', 'SYSDATE', FALSE);
        $this->db->set('MTKIP_LASTUPDATE', 'SYSDATE', FALSE);
        $qry = $this->db->insert('MST_TEMPLATE_KUERI_IKI_PEG', $data);
        return $qry;
    }
}