<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class mst_kasir_model extends MY_Model {

    public function __construct() {
        parent::__construct();
        $this->db->_protect_identifiers = false;
    }

    function get_user($key) {
        $where = '';
        $key = trim($key);
        if (is_numeric($key)) {
            $where = " MU.MU_USERID = " . $key;
        } else {
            $where = " LOWER(MU.MU_NAMALENGKAP) LIKE '%$key%'
                OR LOWER(MU.MU_USERNAME) LIKE '%$key%'";
        }

        $sql = "SELECT MU.MU_USERID ,MU.MU_USERNAME ,MU.MU_NAMALENGKAP
            ,MG.MG_NAMEGROUP ,MK.MK_ID ,MK.MK_SUPERVISOR_ID
            ,MU2.MU_USERNAME AS USERNAME_SPV ,MU2.MU_NAMALENGKAP AS NAMALENGKAP_SPV
            FROM MST_USER MU
            JOIN MST_GROUP MG ON MG.MG_ID = MU.MST_GROUP_MG_ID
            JOIN MST_KASIR MK ON MK.MK_USERID = MU.MU_USERID
            LEFT JOIN MST_KASIR MK2 ON MK2.MK_ID = MK.MK_SUPERVISOR_ID
            LEFT JOIN MST_USER MU2 ON MU2.MU_USERID = MK2.MK_USERID
            WHERE MU.MU_ISAKTIF = '1'
            AND ( $where )
            ORDER BY MK.MK_ID";
        $data = $this->db->query($sql);
        return $data->result();
    }

    function get_kasir($userId) {
        $where = '';
        if (trim($userId) == '') {
            $where = "WHERE MK2.MK_USERID IS NULL ";
        } else {
            $where = "WHERE MK2.MK_USERID = " . $userId;
        }
        $sql = "SELECT MK.MK_ID ,MK.MK_USERID ,MK.MK_SUPERVISOR_ID ,MK.MK_ISAKTIF ,MK.MK_JENIS
            ,MU.MU_NAMALENGKAP ,MU.MU_USERNAME ,MK2.MK_USERID AS USERID_SPV
            ,MU2.MU_USERNAME AS USERNAME_SPV ,MU2.MU_NAMALENGKAP AS NAMALENGKAP_SPV
            FROM MST_KASIR MK
            JOIN MST_USER MU ON MK.MK_USERID = MU.MU_USERID
            LEFT JOIN MST_KASIR MK2 ON MK2.MK_ID = MK.MK_SUPERVISOR_ID
            LEFT JOIN MST_USER MU2 ON MK2.MK_USERID = MU2.MU_USERID
            $where
            ORDER BY MK.MK_ID";
        $data = $this->db->query($sql);
        return $data->result();
    }

    function get_all_kasir($aktif = '') {
        $where = '';
        if ($aktif !== '') {
            $where = "WHERE MK.MK_ISAKTIF = '1'";
        }
        $sql = "SELECT MK.MK_ID ,MK.MK_JENIS ,MU.MU_USERNAME 
            ,MU.MU_NAMALENGKAP ,MU.MU_USERID
            FROM MST_KASIR MK
            JOIN MST_USER MU ON MK.MK_USERID = MU.MU_USERID
            $where
            ORDER BY MK.MK_ID";
        $data = $this->db->query($sql);
        return $data->result();
    }

    function get_all_user() {
        $sql = "SELECT MU.MU_USERID ,MU_NAMALENGKAP
            ,MU.MU_USERNAME ,MG.MG_NAMEGROUP
            FROM MST_USER MU 
            JOIN MST_GROUP MG ON MG.MG_ID = MU.MST_GROUP_MG_ID
            WHERE MU.MU_ISAKTIF = '1' 
            ORDER BY MU.MU_NAMALENGKAP";
        $data = $this->db->query($sql);
        return $data->result();
    }

    public function simpan($inputs) {
        try {
            $this->db->trans_begin();
            $userid = $this->session->userdata('userid');
            $spvId = 'NULL';
            if (!empty($inputs['spv'])) {
                $spvId = $inputs['spv']['id_kasir'];
            }

            if (!empty($inputs['kasir'])) {                
                foreach ($inputs['kasir'] as $key => $value) {
                    $is_aktif = $value['is_aktif'] == 'true' ? '1' : '0';
                    $id_user = $value['id_user'];
                    $id_spv = !empty($value['id_spv']) ? $value['id_spv'] : 'NULL';
                    $id_jns_kasir = $value['id_jns_kasir'];
                    
                    $id_kasir = $value['id_kasir'];
                    if (!empty($id_kasir)) { //update data
                        $is_ubah = !empty($value['diubah']) ? $value['diubah'] : false;
                        if ($is_ubah) {
                            $updSql = "UPDATE MST_KASIR 
                                SET MK_JENIS = $id_jns_kasir 
                                ,MK_SUPERVISOR_ID = $id_spv 
                                ,MK_ISAKTIF = $is_aktif
                                ,MK_LASTUPDATE = SYSDATE
                                ,MK_USERUPDATE = $userid
                                WHERE MK_ID = $id_kasir";
                            $result = $this->db->query($updSql);
                        }
                    } else { //insert data baru
                        $count = 0;
                        $data = $this->db->query("SELECT COUNT(MK.MK_ID) AS CNT
                            FROM MST_KASIR MK WHERE MK.MK_USERID = $id_user");
                        foreach ($data->result() as $value) {
                            $count = $value->CNT;
                        }
                        if ($count == 0) {
                            $insertSql = "INSERT INTO MST_KASIR 
                                VALUES (
                                    SC_MST_KASIR.nextval,
                                    $id_user,
                                    $id_jns_kasir,
                                    $id_spv, 
                                    $is_aktif,
                                    SYSDATE,
                                    $userid,
                                    NULL
                                )";
                            $result = $this->db->query($insertSql);
                        }
                    }
                    
                }
                if ($this->db->trans_status() === TRUE) {
                    $this->db->trans_commit();
                    $res['status'] = 1;
                    $res['msg'] = 'Berhasil mengupdate data.';
                } else {
                    $this->db->trans_rollback();
                    $res['status'] = 0;
                    $res['msg'] = 'Gagal mengupdate data!';
                }
            } else {
                $this->db->trans_commit();
                $res['status'] = 1;
                $res['msg'] = 'Berhasil mengupdate data.';
            }
        } catch (Exception $e) {
            $this->db->trans_rollback();
            $res['status'] = 0;
            $res['msg'] = 'Error mengupdate data kasir!';
        }
        return $res;
    }

}
