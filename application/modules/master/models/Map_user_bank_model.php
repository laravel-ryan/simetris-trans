<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class map_user_bank_model extends MY_Model {

    public function __construct() {
        parent::__construct();
        $this->db->_protect_identifiers = false;
    }

    function get_kasir($key) {
        $where = '';
        $key = trim($key);
        if (is_numeric($key)) {
            $where = " AND MU.MU_USERID = " . $key;
        } else {
            $where = " AND (LOWER(MU.MU_NAMALENGKAP) LIKE '%$key%' OR LOWER(MU.MU_USERNAME) LIKE '%$key%')";
        }

        $sql = "SELECT 
                        MUB.MUB_KODE
                        ,MU.MU_USERID
                        ,MU.MU_USERNAME
                        ,MU.MU_NAMALENGKAP
                        ,MG.MG_ID
                        ,MG.MG_NAMEGROUP
                        ,MB.MBA_KODE 
                        ,MB.MBA_NAMA
                FROM MST_USER_BANK MUB
                JOIN MST_USER MU ON MU.MU_USERID = MUB.MST_USER_MU_USERID $where
                JOIN MST_GROUP MG ON MG.MG_ID = MU.MST_GROUP_MG_ID
                JOIN MST_BANK MB ON MB.MBA_KODE = MUB.MST_BANK_MBA_KODE
                ORDER BY MUB.MST_BANK_MBA_KODE 
                                ,MG.MG_ID
                                ,MUB.MUB_KODE";
        $data = $this->db->query($sql);
        
        return $data->result();
    }

    function get_all_bank() {
        $sql = "SELECT 
                        MBA_KODE
                        ,MBA_NAMA 
                    FROM MST_BANK 
                    WHERE MBA_ISAKTIF = '1'";
        $data = $this->db->query($sql);
        
        return $data->result();
    }

    public function simpan($inputs) {
        try {
            $this->db->trans_begin();
            
            if (!empty($inputs['kasir'])) {  
            
                $this->db->select("TO_NUMBER(MAX(LPAD(NVL(MUB_KODE,0),5,'0'))) AS CNT", FALSE);
                $this->db->from('MST_USER_BANK');
                $query = $this->db->get()->row();
                $cnt = $query->CNT;
            
                foreach ($inputs['kasir'] as $key => $value) {
                    $id_map = $value['MUB_KODE'];
                    $id_user = $value['MU_USERID'];
                    $id_bank = $value['MBA_KODE'];
                    
                    if (!empty($id_map)) { //update data
                        $is_ubah = !empty($value['diubah']) ? $value['diubah'] : false;
                        if ($is_ubah) {
                            $this->db->set('MST_USER_MU_USERID', $id_user);
                            $this->db->set('MST_BANK_MBA_KODE', $id_bank, TRUE);
                            $this->db->set('MUB_USERUPDATE', $this->session->userdata('userid'));
                            $this->db->set('MUB_LASTUPDATE', "SYSDATE", FALSE);
                            $this->db->where('MUB_KODE', $id_map, TRUE);
                            $this->db->update('MST_USER_BANK');
                            
                            $result = $this->db->affected_rows();
                        }
                    } else {
                        
                        $this->db->select('NVL(COUNT(MUB_KODE),0) AS CNT', FALSE);
                        $this->db->from('MST_USER_BANK');
                        $this->db->where('MST_USER_MU_USERID', $id_user);
                        $query = $this->db->get()->row();
                        $exist = ($query->CNT > 0) ? true : false;
                
                        if ($exist) { //update data
                            $this->db->set('MST_BANK_MBA_KODE', $id_bank, TRUE);
                            $this->db->set('MUB_USERUPDATE', $this->session->userdata('userid'));
                            $this->db->set('MUB_LASTUPDATE', "SYSDATE", FALSE);
                            $this->db->where('MST_USER_MU_USERID', $id_user);
                            $this->db->update('MST_USER_BANK');
                            
                            $result = $this->db->affected_rows();
                        } else { //insert data baru
                            $cnt++;
                            $this->db->set('MST_USER_MU_USERID', $id_user);
                            $this->db->set('MST_BANK_MBA_KODE', $id_bank, TRUE);
                            $this->db->set('MUB_USERUPDATE', $this->session->userdata('userid'));
                            $this->db->set('MUB_LASTUPDATE', "SYSDATE", FALSE);
                            $this->db->set('MUB_KODE', $cnt, TRUE);
                            $this->db->insert('MST_USER_BANK');

                            $result = $this->db->affected_rows();
                        }
                    }
                    
                }
                if ($this->db->trans_status() === TRUE) {
                    $this->db->trans_commit();
                    $res['status'] = 1;
                    $res['msg'] = 'Berhasil menyimpan data.';
                } else {
                    $this->db->trans_rollback();
                    $res['status'] = 0;
                    $res['msg'] = 'Gagal menyimpan data!';
                }
            } else {
                $this->db->trans_commit();
                $res['status'] = 1;
                $res['msg'] = 'Berhasil menyimpan data.';
            }
        } catch (Exception $e) {
            $this->db->trans_rollback();
            $res['status'] = 0;
            $res['msg'] = 'Error menyimpan data user!';
        }
        return $res;
    }

}
