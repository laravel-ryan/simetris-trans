<?php

class Menu_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->db = $this->load->database('postgre', true);
    }

    /* get all menu except modul aplikasi */

    public function get_all_menu() {
        $this->db->join('mst_application', 'mst_application.ma_id = mst_modul.mm_ma_id', 'left');
        $this->db->order_by('mm_modulid', 'asc');
        $this->db->order_by('ma_urutan', 'asc');
        $this->db->where('mm_modulid <>', 1000);
        $qry = $this->db->get('mst_modul')->result();
        return $qry;
    }

    /* get all menu under transaksi and laporan on ma_id supplied */

    public function get_transaction_menu($ma_id) {
        $this->db->join('mst_application', 'mst_application.ma_id = mst_modul.mm_ma_id', 'left');
        $this->db->order_by('mm_urutan', 'asc');
        $this->db->order_by('mm_modulid', 'asc');
        $this->db->where('mm_ma_id', $ma_id);
        $qry = $this->db->get('mst_modul')->result();
        return $qry;
    }

    /* get modul aplikasi */

    public function get_modul_app_menu($id) {
        $this->db->select('distinct ma.ma_id, ma.ma_nama, ma_urutan', false);
        $this->db->where('ma.ma_id <>', '8');
        $this->db->where("ma.ma_isaktif = '1'");
        $this->db->where_in('tp.mst_group_mg_id', array($id),false);
        $this->db->group_by('ma.ma_id, ma.ma_nama, ma_urutan');
        $this->db->join('mst_application ma', 'tp.mst_application_ma_id = ma.ma_id', 'inner');
        if(IS_SIMETRISS_ONLINE){
            $this->db->join("mst_modul mm", "mm.mm_ma_id = ma.ma_id and mm.mm_isallow_online = '1'", "inner");
        }
        $this->db->order_by('ma_urutan', 'asc');
        $this->db->order_by('ma.ma_nama', 'asc');
        $ret = $this->db->get('trans_privileges tp')->result();

        return $ret;
    }

    public function get_info_menu() {
        $this->db->join('mst_application', 'mst_application.ma_id = mst_modul.mm_ma_id', 'left');
        $this->db->order_by('mm_modulid', 'asc');
        $this->db->where("mm_isaktif = '1'");
        $this->db->where('mm_parent =', '101');
        $qry = $this->db->get('mst_modul')->result();
        return $qry;
    }

    /* by nanda widyatama
     * 2015/01/09
     * fungsi untuk mendapatkan server dari modul aplikasi yang sedang diakses
     */
    public function get_server_application($current = false) {
        if ($current) {
            $modulename = $this->router->fetch_module();
            $this->db->where("'|' || ma_nama_folder || '|' like '|$modulename|'", null, false);
        }
        $this->db->order_by('ma_id', 'asc');
        $data = $this->db->get('mst_application');
        if ($data->num_rows() > 0) {
            if ($current) {
                $modul = $data->row(0);
                return $modul->ma_server;
            } else {
                $ret = array();
                $result = $data->result();
                foreach ($result as $row) {
                    $ret[$row->ma_id] = $row->ma_server;
                }
                return $ret;
            }
            
        }
        else {
            return false;
        }
    }

    public function get_manual_modul() {
        // $this->db->select('mmms_nama');
        // $this->db->select('mmms_file');
        // $this->db->select('ma.ma_nama');
        // $this->db->where("mmms_isaktif = '1'");
        // $this->db->join('mst_application ma', 'ma.ma_id = mmms.mst_application_ma_id', 'inner');
        // $this->db->order_by('ma.ma_nama', 'asc');
        // $this->db->order_by('mmms.mmms_nama', 'asc');
        // $res = $this->db->get('mst_manual_modul_simetris mmms')->result();
        // return $res;
        return [];
    }

}

/*
 * to change this template, choose tools | templates
 * and open the template in the editor.
 */
