<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class map_shift_kasir_model extends MY_Model {

    public function __construct() {
        parent::__construct();
        $this->db->_protect_identifiers = false;
    }

    function get_kasir($key) {
        $where = '';
        $key = trim($key);
        if (is_numeric($key)) {
            $where = " MU.MU_USERID = " . $key;
        } else {
            $where = " LOWER(MU.MU_NAMALENGKAP) LIKE '%$key%'
                OR LOWER(MU.MU_USERNAME) LIKE '%$key%'";
        }

        $sql = "SELECT TSK.TSK_ID ,to_char(TSK.TSK_TGL_AWAL,'DD/MM/YYYY') AS TSK_TGL_AWAL
            ,to_char(TSK.TSK_TGL_AKHIR,'DD/MM/YYYY') AS TSK_TGL_AKHIR
            ,MK.MK_ID ,MK.MK_JENIS ,MG.MG_NAMEGROUP
            ,MU.MU_USERID ,MU.MU_USERNAME ,MU.MU_NAMALENGKAP
            ,RS.RSK_KODE ,RSK_NAMA,(to_char(RSK_JAM_MULAI,'HH24:MI') ||' - '|| to_char(RSK_JAM_SELESAI,'HH24:MI')) AS RSK_JAM
            FROM TRANS_SHIFT_KASIR TSK
            JOIN MST_KASIR MK ON MK.MK_ID = TSK.MST_KASIR_MK_ID
            JOIN MST_USER MU ON MU.MU_USERID = MK.MK_USERID
            JOIN MST_GROUP MG ON MG.MG_ID = MU.MST_GROUP_MG_ID
            JOIN REF_SHIFT RS ON RS.RSK_KODE = TSK.REF_SHIFT_RSK_KODE
            WHERE $where 
            ORDER BY LOWER(MU.MU_NAMALENGKAP) ,TSK.TSK_TGL_AWAL ,TSK.TSK_TGL_AKHIR ,TSK.TSK_ID";
        $data = $this->db->query($sql);
        return $data->result();
    }

    function get_all_shift() {
        $sql = "SELECT RSK_KODE ,RSK_NAMA
        ,(to_char(RSK_JAM_MULAI,'HH24:MI') ||' - '|| to_char(RSK_JAM_SELESAI,'HH24:MI')) AS RSK_JAM
        FROM REF_SHIFT 
        WHERE REF_JNS_SHIFT_RJS_KODE = '1'
        AND SYSDATE BETWEEN RSK_TGL_AWAL AND RSK_TGL_AKHIR
        AND RSK_ISAKTIF = '1'
        ORDER BY LPAD(RSK_KODE,2,'0')";
        $data = $this->db->query($sql);
        return $data->result();
    }

    public function simpan($inputs) {
        try {
            $this->db->trans_begin();
            $userid = $this->session->userdata('userid');
            
            if (!empty($inputs['kasir'])) {                
                foreach ($inputs['kasir'] as $key => $value) {
                    $id_kasir = $value['id_kasir'];
                    $kode_shift = $value['kode_shift'];
                    $tgl_awal = $value['tgl_awal'];
                    $tgl_akhir = $value['tgl_akhir'];
                    
                    $id_shift = $value['id_shift'];
                    if (!empty($id_shift)) { //update data
                        $is_ubah = !empty($value['diubah']) ? $value['diubah'] : false;
                        if ($is_ubah) {
                            $updSql = "UPDATE TRANS_SHIFT_KASIR 
                                SET TSK_TGL_AWAL = to_date('$tgl_awal 00:00:00','DD/MM/YYYY HH24:MI:SS')
                                ,TSK_TGL_AKHIR = to_date('$tgl_akhir 23:59:59','DD/MM/YYYY HH24:MI:SS')
                                ,REF_SHIFT_RSK_KODE = $kode_shift
                                ,TSK_LASTUPDATE = SYSDATE
                                ,TSK_USERUPDATE = $userid
                                WHERE TSK_ID = $id_shift";
                            $result = $this->db->query($updSql);
                        }
                    } else { //insert data baru
                        $insertSql = "INSERT INTO TRANS_SHIFT_KASIR 
                            VALUES (
                                SC_TRANS_SHIFT_KASIR.nextval,
                                $id_kasir,
                                $kode_shift,
                                to_date('$tgl_awal 00:00:00','DD/MM/YYYY HH24:MI:SS'), 
                                to_date('$tgl_akhir 23:59:59','DD/MM/YYYY HH24:MI:SS'),
                                SYSDATE,
                                $userid
                            )";
                        $result = $this->db->query($insertSql);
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
