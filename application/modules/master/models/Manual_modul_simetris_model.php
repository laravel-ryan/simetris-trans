<?php

class Manual_modul_simetris_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    public function listApplication() {
        $this->db->select('MA_ID');
        $this->db->select('MA_NAMA');
        $this->db->order_by('MA_NAMA', 'asc');
        $res = $this->db->get('MST_APPLICATION')->result();
        if (!empty($res)) {
            $ret = $res;
        } else {
            $ret = null;
        }

        return $ret;
    }

    public function saveUploadModul($param=array()) {
        $id = $this->ora_get_sequence('SC_MST_MANUAL_MODUL_SIMETRIS');
        $this->db->set('MMMS_KODE', $id);
        $this->db->set('MMMS_NAMA', $param['modul_name']);
        $this->db->set('MMMS_FILE', $param['file_name']);
        $this->db->set('MMMS_ISAKTIF', '1');
        $this->db->set('MMMS_LASTUPDATE', 'SYSDATE', FALSE);
        $this->db->set('MMMS_USERUPDATE', $this->session->userdata('userid'));
        $this->db->set('MST_APPLICATION_MA_ID', $param['application_id']);
        $result = $this->db->insert('MST_MANUAL_MODUL_SIMETRIS');
        if ($result) {
            $ret = $id;
        } else {
            $ret = null;
        }
        return $ret;
    }

    public function deleteManualMocul($id) {
        $this->db->select('MMMS_FILE');
        $this->db->where('MMMS_KODE', $id);
        $file = $this->db->get('MST_MANUAL_MODUL_SIMETRIS')->row();

        if (!empty($file->MMMS_FILE)) {
            $_ds          = "/";  //windows '\' linux '/'
            $_storeFolder = 'uploads' . $_ds . 'manual';
            
            unlink($_storeFolder.'/'.$file->MMMS_FILE);

            $this->db->where('MMMS_KODE', $id);
            $this->db->delete('MST_MANUAL_MODUL_SIMETRIS');
        }
    }

    public function loadManual($param) {
        $ret = array();
        if (!empty($param['q'])) {
            $this->db->like('LOWER(MMMS_NAMA)', strtolower($param['q']), 'both');
        }
        $this->db->join('MST_APPLICATION MA', 'MMMS.MST_APPLICATION_MA_ID = MA.MA_ID', 'left');
        $res = $this->db->get('MST_MANUAL_MODUL_SIMETRIS MMMS')->result();
        
        if (!empty($res)) {
            foreach ($res as $key => $value) {
                $ret[] = array(        
                        'mmms_kode' => $value->MMMS_KODE,
                        'mmms_nama' => $value->MMMS_NAMA,
                        'mmms_file' => $value->MMMS_FILE,
                        'mmms_isaktif' => ($value->MMMS_ISAKTIF == 1) ? 'Aktif' : 'Disabled',
                        'mmms_kode_isaktif' => $value->MMMS_ISAKTIF,
                        'mst_application_ma_id' => $value->MST_APPLICATION_MA_ID,
                        'mst_application_ma_nama' => $value->MA_NAMA.' - '.$value->MST_APPLICATION_MA_ID,
                    );
            }
        }

        return $ret;
    }

    public function loadApplicationModul() {
        $this->db->order_by('MA_NAMA', 'asc');
        $res = $this->db->get('MST_APPLICATION')->result();

        $ret = array();

        if (!empty($res)) {
            foreach ($res as $key => $value) {
                $ret['assoc'][$value->MA_ID] = $value->MA_NAMA.' - '.$value->MA_ID;
                $ret['array'][] = $value->MA_NAMA.' - '.$value->MA_ID;
            }
        }

        return $ret;
    }

    public function updateManual($param) {
        if (!empty($param['manual_modul'])) {
            $this->db->trans_begin();
            foreach ($param['manual_modul'] as $key => $value) {
                if (!empty($value['mmms_kode'])) {
                    $this->db->where('MMMS_KODE', $value['mmms_kode']);

                    if (!empty($value['mmms_nama'])) {
                        $this->db->set('MMMS_NAMA', $value['mmms_nama']);
                    }

                    if (!empty($value['mmms_kode_isaktif'])) {
                        $this->db->set('MMMS_ISAKTIF', $value['mmms_kode_isaktif']);
                    }

                    if (!empty($value['mst_application_ma_id'])) {
                        $this->db->set('MST_APPLICATION_MA_ID', $value['mst_application_ma_id']);
                    }

                    $this->db->set('MMMS_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('MMMS_USERUPDATE', $this->session->userdata('userid'));

                    $this->db->update('MST_MANUAL_MODUL_SIMETRIS');
                }
            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $ret['status'] = 0;
                $ret['msg'] = 'Terjadi kesalahan saat update data';
            } else {
                $this->db->trans_commit();
                $ret['status'] = 1;
                $ret['msg'] = 'Data berhasil diubah';
            }
        } else {
            $ret['status'] = 0;
            $ret['msg'] = 'Data yang dikirimkan untuk diubah tidak terbaca';
        }

        return $ret;
    }

}