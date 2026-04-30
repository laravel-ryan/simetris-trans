<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Created 06/04/2021
 * Taufik Ardiansyah
 */

class Map_input_dashboard_model extends MY_Model
{
    public function __construct(){
        parent::__construct();
        $this->is_admin = $this->session->userdata('isadmin');
        $this->modul_id = '1791'; //modul input dashboard
        //$this->db = $this->load->database('default', TRUE);
    }

    public function load_data_grup($filter){
        // $this->db->select('TA.MST_GROUP_MG_ID');
        // $this->db->select('TA.MST_PRIVILEGES_MP_ID');
        // $this->db->select('MP.MP_NAMA');
        $this->db->select('MG.MG_ID as ID');
        $this->db->select('MG.MG_NAMEGROUP as NAMA_GRUP');
        $this->db->select('MM.MM_NAMA');
        $this->db->from('TRANS_ACTION TA');
        $this->db->join('MST_PRIVILEGES MP', 'MP.MP_ID = TA.MST_PRIVILEGES_MP_ID', 'inner');
        $this->db->join('MST_GROUP MG', 'TA.MST_GROUP_MG_ID = MG.MG_ID', 'inner');
        $this->db->join('MST_MODUL MM', 'MM.MM_MODULID = MP.MST_MODUL_MM_ID', 'inner');
        $this->db->where('MM.MM_MODULID', $this->modul_id);
        $this->db->group_by(array("MG.MG_ID", "MG.MG_NAMEGROUP", "MM.MM_NAMA"));
        if($filter != 'all'){
            $filter = strtoupper($filter);
            $this->db->where("UPPER(MG.MG_NAMEGROUP) LIKE '%".$filter."%'");
        }
        $query = $this->db->get();
        // $q = $this->db->last_query();
        // echo '<pre>';var_dump($q);echo '<pre>';die();
        return $query;
    }

    public function load_data_akses(){
        $this->db->select('SAID_ID as ID_DASHBOARD');
        $this->db->select('SAID_NAMA_DASHBOARD as NAMA_DASHBOARD');
        $this->db->select('SAID_NAMA_TAB');
        $this->db->select("'0' AS AKSES_INPUT");
        $this->db->select("'0' AS AKSES_VERIF");
        $this->db->select("'1' AS STATUS");
        $this->db->from('SET_AKSES_INPUT_DASHBOARD');
        $this->db->where('SAID_ISAKTIF', '1');
        $query = $this->db->get();
        return $query;
    }

    public function load_data_akses_setting($id){
        $this->db->select('DSAID.DSAID_ID');
        $this->db->select('DSAID.SET_AKSES_INPUT_DASHB_SAID_ID');
        $this->db->select('DSAID.MST_GROUP_MG_ID');
        $this->db->select('DSAID.DSAID_IS_AKSES_INPUT as AKSES_INPUT');
        $this->db->select('DSAID.DSAID_IS_AKSES_VERIF as AKSES_VERIF');
        $this->db->select('DSAID.DSAID_ISAKTIF as STATUS');
        $this->db->select('SAID.SAID_ID as ID_DASHBOARD');
        $this->db->select('SAID.SAID_NAMA_DASHBOARD as NAMA_DASHBOARD');
        $this->db->select('SAID.SAID_NAMA_TAB');
        $this->db->from('DET_SET_AKSES_INPUT_DASHBOARD DSAID');
        $this->db->join('SET_AKSES_INPUT_DASHBOARD SAID', 'SAID.SAID_ID = DSAID.SET_AKSES_INPUT_DASHB_SAID_ID', 'inner');
        // $this->db->where('DSAID.DSAID_ISAKTIF', '1');
        $this->db->where('SAID.SAID_ISAKTIF', '1');
        $this->db->where('DSAID.MST_GROUP_MG_ID', $id);
        $query = $this->db->get();
        return $query;
    }

    public function save_hak_akses($input_data){
        // 0:id, 1:input, 2:verif, 3:status
        $this->db->trans_start();

        $this->db->select('SET_AKSES_INPUT_DASHB_SAID_ID');
        $this->db->select('MST_GROUP_MG_ID');
        $this->db->from('DET_SET_AKSES_INPUT_DASHBOARD');
        $this->db->where('MST_GROUP_MG_ID', $input_data['id_grup']);
        $result = $this->db->get();
		if($result->num_rows() > 0){
            if (is_array($input_data['data']) || is_object($input_data['data'])){
                foreach($input_data['data'] as $input){
                    $this->db->select('DSAID_ID');
                    $this->db->select('SET_AKSES_INPUT_DASHB_SAID_ID');
                    $this->db->select('MST_GROUP_MG_ID');
                    $this->db->from('DET_SET_AKSES_INPUT_DASHBOARD');
                    $this->db->where('MST_GROUP_MG_ID', $input_data['id_grup']);
                    $this->db->where('SET_AKSES_INPUT_DASHB_SAID_ID', $input[0]);
                    $checker = $this->db->get();
                    if($checker->num_rows() > 0){
                        $curr = $checker->row_array();

                        $this->db->set('SET_AKSES_INPUT_DASHB_SAID_ID', $input[0]);
                        $this->db->set('MST_GROUP_MG_ID', $input_data['id_grup']);
                        $this->db->set('DSAID_IS_AKSES_INPUT', $input[1]);
                        $this->db->set('DSAID_IS_AKSES_VERIF', $input[2]);
                        $this->db->set('DSAID_ISAKTIF', $input[3]);
                        $this->db->set('DSAID_LASTUPDATE', 'SYSDATE', FALSE);
                        $this->db->set('DSAID_USERUPDATE', $this->session->userdata('userid'));
                        $this->db->where('DSAID_ID', $curr['DSAID_ID']);
                        $this->db->update('DET_SET_AKSES_INPUT_DASHBOARD');
                    }
                    else{
                        $this->db->set('DSAID_ID', 'SC_DSA_INPUT_DASHBOARD.NEXTVAL', FALSE);
                        $this->db->set('SET_AKSES_INPUT_DASHB_SAID_ID', $input[0]);
                        $this->db->set('MST_GROUP_MG_ID', $input_data['id_grup']);
                        $this->db->set('DSAID_IS_AKSES_INPUT', $input[1]);
                        $this->db->set('DSAID_IS_AKSES_VERIF', $input[2]);
                        $this->db->set('DSAID_ISAKTIF', $input[3]);
                        $this->db->set('DSAID_LASTUPDATE', 'SYSDATE', FALSE);
                        $this->db->set('DSAID_USERUPDATE', $this->session->userdata('userid'));
                        $this->db->insert('DET_SET_AKSES_INPUT_DASHBOARD');
                    }
                }
            }
        }
        else{
            if (is_array($input_data['data']) || is_object($input_data['data'])){
                foreach($input_data['data'] as $input){
                    $this->db->set('DSAID_ID', 'SC_DSA_INPUT_DASHBOARD.NEXTVAL', FALSE);
                    $this->db->set('SET_AKSES_INPUT_DASHB_SAID_ID', $input[0]);
                    $this->db->set('MST_GROUP_MG_ID', $input_data['id_grup']);
                    $this->db->set('DSAID_IS_AKSES_INPUT', $input[1]);
                    $this->db->set('DSAID_IS_AKSES_VERIF', $input[2]);
                    $this->db->set('DSAID_ISAKTIF', $input[3]);
                    $this->db->set('DSAID_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('DSAID_USERUPDATE', $this->session->userdata('userid'));
                    $this->db->insert('DET_SET_AKSES_INPUT_DASHBOARD');
                }
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE){
            return false;
        }
        else{
            return true;
        }
    }

    public function check_grup_list($grup_list, $segment = false){
        $akses_grup = array();
        $this->db->select('SAID_ID as ID_DASHBOARD');
        $this->db->select('SAID_NAMA_DASHBOARD as NAMA_DASHBOARD');
        $this->db->select('SAID_NAMA_TAB AS TAB');
        $this->db->select("'0' AS AKSES_INPUT");
        $this->db->select("'0' AS AKSES_VERIF");
        $this->db->select("'1' AS STATUS");
        $this->db->from('SET_AKSES_INPUT_DASHBOARD');
        $this->db->where('SAID_ISAKTIF', '1');
        if($segment){
            $this->db->where('SAID_ID', $segment);
        }
        $query = $this->db->get();
        if($query->num_rows() > 0){
            $akses_grup = $query->result_array();
        }
        else{
            return false;
        }

        foreach($grup_list as $grup){
            $this->db->select('TA.MST_GROUP_MG_ID');
            $this->db->select('TA.MST_PRIVILEGES_MP_ID');
            $this->db->select('MP.MP_NAMA');
            $this->db->select('MG.MG_ID as ID');
            $this->db->select('MG.MG_NAMEGROUP as NAMA_GRUP');
            $this->db->select('MM.MM_NAMA');
            $this->db->from('TRANS_ACTION TA');
            $this->db->join('MST_PRIVILEGES MP', 'MP.MP_ID = TA.MST_PRIVILEGES_MP_ID', 'inner');
            $this->db->join('MST_GROUP MG', 'TA.MST_GROUP_MG_ID = MG.MG_ID', 'inner');
            $this->db->join('MST_MODUL MM', 'MM.MM_MODULID = MP.MST_MODUL_MM_ID', 'inner');
            $this->db->where('MM.MM_MODULID', $this->modul_id);
            $this->db->where('MG.MG_ID', $grup);
            $query = $this->db->get();
            if($query->num_rows() > 0){
                $this->db->select('SAID.SAID_ID as ID_DASHBOARD');
                $this->db->select('SAID.SAID_NAMA_TAB as TAB');
                $this->db->select('DSAID.DSAID_IS_AKSES_INPUT as AKSES_INPUT');
                $this->db->select('DSAID.DSAID_IS_AKSES_VERIF as AKSES_VERIF');
                $this->db->select('DSAID.DSAID_ISAKTIF as STATUS');
                $this->db->select('DSAID.MST_GROUP_MG_ID');
                $this->db->from('SET_AKSES_INPUT_DASHBOARD SAID');
                $this->db->join('DET_SET_AKSES_INPUT_DASHBOARD DSAID', 'SAID.SAID_ID = DSAID.SET_AKSES_INPUT_DASHB_SAID_ID', 'inner');
                $this->db->where('SAID.SAID_ISAKTIF', '1');
                $this->db->where('DSAID.DSAID_ISAKTIF', '1');
                $this->db->where('DSAID.MST_GROUP_MG_ID', $grup);
                if($segment){
                    $this->db->where('SAID_ID', $segment);
                }
                $query = $this->db->get();
                if($query->num_rows() > 0){
                    $temp = $query->result_array();
                    $ind = 0;
                    foreach($akses_grup as $grup){
                        foreach($temp as $t){
                            if($grup['ID_DASHBOARD'] == $t['ID_DASHBOARD']){
                                if($t['AKSES_INPUT'] == '1'){
                                    $akses_grup[$ind]['AKSES_INPUT'] = '1';
                                }
                                if($t['AKSES_VERIF'] == '1'){
                                    $akses_grup[$ind]['AKSES_VERIF'] = '1';
                                }
                                if($t['STATUS'] == '1'){
                                    $akses_grup[$ind]['STATUS'] = '1';
                                }
                            }
                        }
                        $ind++;
                    }
                }
            }
        }

        return $akses_grup;
    }

}