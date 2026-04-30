<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_anggota_tim_kredensial_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    public function dataPegawaiKredensial($param) {
        $this->db->select("MP.MPG_KODE");
        $this->db->select("MP.MPG_NIP");
        $this->db->select("TRIM(MP.MPG_GELAR_DEPAN||' '||INITCAP(MP.MPG_NAMA)||' '||MP.MPG_GELAR_BELAKANG) AS MPG_NAMA");
        $this->db->select("RJK.RJKTK_KODE");
        $this->db->select("RJK.RJKTK_NAMA");
        $this->db->from("MST_PEGAWAI MP");
        $this->db->join("TRANS_KETENAGAKERJAAN TK", "TK.MST_PEG_MPG_KODE = MP.MPG_KODE AND TK.TKTK_ISAKTIF = '1' AND TRUNC(SYSDATE) BETWEEN TRUNC(NVL(TK.TKTK_TGL_AWAL, SYSDATE)) AND TRUNC(NVL(TK.TKTK_TGL_AKHIR, SYSDATE))");
        $this->db->join("REF_JENIS_KETENAGAKERJAAN RJK", "RJK.RJKTK_KODE = TK.REF_JNS_TNGKRJ_RJKTK_KODE");
        $this->db->where("MP.MPG_ISAKTIF = 1");
        if (!empty($param['kode'])) {
             $this->db->where("LOWER(MP.MPG_NAMA) LIKE LOWER('%" . $param['kode'] . "%') OR MPG_NIP LIKE '%" . $param['kode'] . "%'");
        }
        $qry = $this->db->get();
        
        return $qry;
    }

    function loadDataAnggotaTimKredensial($param) {
        $this->db->select("MATK.MATKRED_KODE AS KODE");
        $this->db->select("MATK.MST_TIM_KREDENSIAL_MTKRED_KODE AS KODE_TIM");
        $this->db->select("MTK.MTKRED_NAMA AS NAMA_TIM");
        $this->db->select("MATK.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI");
        $this->db->select("TRIM(MP.MPG_GELAR_DEPAN||' '||INITCAP(MP.MPG_NAMA)||' '||MP.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI");
        $this->db->select("MP.MPG_NIP AS NIP_PEGAWAI");
        $this->db->select("MATK.MATKRED_JABATAN AS JABATAN");
        $this->db->select("TO_CHAR(MATK.MATKRED_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL");
        $this->db->select("TO_CHAR(MATK.MATKRED_TGL_AKHIR, 'DD-MM-YYYY') AS TGL_AKHIR");
        $this->db->select("RJK.RJKTK_NAMA AS NAMA_KETENAGAKERJAAN");
        $this->db->join("MST_TIM_KREDENSIAL MTK", "MTK.MTKRED_KODE = MATK.MST_TIM_KREDENSIAL_MTKRED_KODE");
        $this->db->join("MST_PEGAWAI MP", "MP.MPG_KODE = MATK.MST_PEGAWAI_MPG_KODE");
        $this->db->join("TRANS_KETENAGAKERJAAN TK", "TK.MST_PEG_MPG_KODE = MP.MPG_KODE AND TK.TKTK_ISAKTIF = '1' AND TRUNC(SYSDATE) BETWEEN TRUNC(NVL(TK.TKTK_TGL_AWAL, SYSDATE)) AND TRUNC(NVL(TK.TKTK_TGL_AKHIR, SYSDATE))");
        $this->db->join("REF_JENIS_KETENAGAKERJAAN RJK", "RJK.RJKTK_KODE = TK.REF_JNS_TNGKRJ_RJKTK_KODE");
        $this->db->from("MST_ANGGOTA_TIM_KREDENSIAL MATK");
        if (!empty($param['id'])) {
            $this->db->where("MATK.MATKRED_KODE", $param['id']);
        }
        $this->db->order_by("5");
        $qry = $this->db->get();
        return $qry;
    }

    function insert($data) {
        $kode = !empty($_POST['inputKodeTAK'])?$_POST['inputKodeTAK']:NULL;
        $tglAwal = !empty($_POST['inputTglAwalTAK'])?$_POST['inputTglAwalTAK']:NULL;
        $tglAkhir = !empty($_POST['inputTglAkhirTAK'])?$_POST['inputTglAkhirTAK']:NULL;
        
        $this->db->set('MATKRED_TGL_AWAL', "TO_DATE('" . $tglAwal . "', 'DD-MM-YYYY')", FALSE);
        $this->db->set('MATKRED_TGL_AKHIR', "TO_DATE('" . $tglAkhir . "', 'DD-MM-YYYY')",FALSE);
        $this->db->set('MATKRED_LASTUPDATE', 'SYSDATE', FALSE);

        if (!empty($kode)) {
            $this->db->where('MATKRED_KODE', $kode);
            $qry = $this->db->update('MST_ANGGOTA_TIM_KREDENSIAL', $data);
        } else {
            $kodeTAK = $this->ora_get_sequence('SC_MST_ANGGOTA_TIM_KREDENSIAL');
            $this->db->set('MATKRED_KODE', "LPAD('" . $kodeTAK . "', 5, '0')", FALSE);
            $this->db->set('MATKRED_INSERTDATE', 'SYSDATE', FALSE);
            $this->db->set('MATKRED_USERINSERT', $this->session->userdata('userid'));
            $qry = $this->db->insert('MST_ANGGOTA_TIM_KREDENSIAL', $data);
        }

        return $qry;
    }

    function delete($id) {
        $qry = $this->db->delete('REF_JADWAL_MAKAN', array('RJDWM_KODE' => $id));
        return $qry;
    }

    public function dataTemplateTimKredensial($param) {
        $this->db->select("MTTK.MTTK_KODE AS KODE_TEMPLATE");
        $this->db->select("MTTK.MTTK_NAMA AS NAMA_TEMPLATE");
        $this->db->select("MTTK.MTTK_ISAKTIF AS STATUS_AKTIF");
        $this->db->select("DMTTK.MST_TIM_KRED_MTKRED_KODE AS KODE_TIM_KREDENSIAL");
        $this->db->select("MTK.MTKRED_NAMA AS NAMA_TIM_KREDENSIAL");
        $this->db->from("MST_TEMPLATE_TIM_KREDENSIAL MTTK");
        $this->db->join("DET_MST_TMPL_TIM_KREDENSIAL DMTTK", "DMTTK.MST_TMPL_TIM_KRED_MTTK_KODE = MTTK.MTTK_KODE");
        $this->db->join("MST_TIM_KREDENSIAL MTK", "MTK.MTKRED_KODE = DMTTK.MST_TIM_KRED_MTKRED_KODE");
        if ($param['src'] = 'jadwal' && !empty($param['kodeJadwalKredensial'])) {
            $this->db->join("TRANS_JADWAL_EKREDENSIAL_PEG TJEP", "TJEP.MST_TIM_KRED_MTKRED_KODE = MTK.MTKRED_KODE AND TJEP.TJEP_IS_BATAL = '0' AND TJEP.TJEP_ID = '" . $param['kodeJadwalKredensial'] . "'");
        }
        if (!empty($param['is_aktif'])) {
             $this->db->where("MTTK.MTTK_ISAKTIF = '1'");
        }
        
        $this->db->group_by("MTTK.MTTK_KODE");
        $this->db->group_by("MTTK.MTTK_NAMA");
        $this->db->group_by("MTTK.MTTK_ISAKTIF");
        $this->db->group_by("DMTTK.MST_TIM_KRED_MTKRED_KODE");
        $this->db->group_by("MTK.MTKRED_NAMA ");
        $this->db->order_by("MTTK.MTTK_NAMA");        
        $qry = $this->db->get();
        
        return $qry;
    }

    public function saveTemplateTimKredensial($param = array()) {
        $response = array(
            'kode_template' => '',
            'sukses' => TRUE,
            'msg' => ''
        );

        $template = $param['template'];
        $detTemplate = $param['detTemplate'];
        $kodeTemplate = '';
        $kodeDetTemplate = '';

        $this->db->trans_begin();
        if (!empty($template) && !empty($detTemplate)) {
            $this->db->set('MTTK_NAMA', $template['inputNamaTemplateTAK']);
            $this->db->set('MTTK_LASTUPDATE', 'SYSDATE', FALSE);
            $this->db->set('MTTK_USERUPDATE', $this->session->userdata('userid'));

            if (!empty($template['kodeTemplateTAK'])) {
                $kodeTemplate = $template['kodeTemplateTAK'];
                if ($template['isAktifTAK'] == '1') {
                    $this->db->set('MTTK_ISAKTIF', '1');
                } else {
                    $this->db->set('MTTK_ISAKTIF', '0');
                }                
                $this->db->where('MTTK_KODE', $template['kodeTemplateTAK']);
                $this->db->update('MST_TEMPLATE_TIM_KREDENSIAL');
            } else {
                $kodeTemplate = $this->ora_get_sequence('SC_MST_TEMPLATE_TIM_KREDENSIAL');
                $this->db->set('MTTK_KODE', $kodeTemplate);
                $this->db->set('MTTK_ISAKTIF', '1');
                $this->db->set('MTTK_INSERTDATE', 'SYSDATE', FALSE);
                $this->db->set('MTTK_USERINSERT', $this->session->userdata('userid'));
                $this->db->insert('MST_TEMPLATE_TIM_KREDENSIAL');
            }

            if ($this->db->affected_rows()) {
                foreach ($detTemplate as $row) {
                    $this->db->set('MST_TMPL_TIM_KRED_MTTK_KODE', $kodeTemplate);
                    if (!empty($row['KODE_TIM_KREDENSIAL'])) {
                        $this->db->set('MST_TIM_KRED_MTKRED_KODE', $row['KODE_TIM_KREDENSIAL']);
                    } else {
                        $this->db->set('MST_TIM_KRED_MTKRED_KODE', $template['inputTimKredensialTAK']);
                    }                    
                    if ($row['IS_LUAR_RS'] === 'true') {
                        $this->db->set('DMTTK_IS_LUAR_RS', '1');
                    } else {
                        $this->db->set('DMTTK_IS_LUAR_RS', '0');
                    }
                    $this->db->set('MST_PEGAWAI_MPG_KODE', $row['KODE_PEGAWAI']);
                    $this->db->set('DMTTK_NAMA', $row['NAMA_PEGAWAI']);
                    $this->db->set('DMTTK_JABATAN', $row['JABATAN_PEGAWAI']);
                    $this->db->set('DMTTK_LASTUPDATE', 'SYSDATE', FALSE);
                    $this->db->set('DMTTK_USERUPDATE', $this->session->userdata('userid'));
                    if ($row['IS_AKTIF'] === 'true') {
                        $this->db->set('DMTTK_ISAKTIF', '1');
                    } else {
                        $this->db->set('DMTTK_ISAKTIF', '0');
                    }

                    if(!empty($row['KODE_DETAIL_TEMPLATE'])) {
                        $this->db->where('DMTTK_KODE', $row['KODE_DETAIL_TEMPLATE']);
                        $this->db->update('DET_MST_TMPL_TIM_KREDENSIAL');
                    } else {
                        $kodeDetTemplate = $this->ora_get_sequence('SC_DET_MST_TMPL_TIM_KREDENSIAL');
                        $this->db->set('DMTTK_KODE', $kodeDetTemplate);
                        $this->db->set('DMTTK_INSERTDATE', 'SYSDATE', FALSE);
                        $this->db->set('DMTTK_USERINSERT', $this->session->userdata('userid'));
                        $this->db->insert('DET_MST_TMPL_TIM_KREDENSIAL');
                    }
                }
            }
        }

        if ($this->db->trans_status() === TRUE) {
            $this->db->trans_commit();
            $response['msg'] = 'Data  berhasil disimpan/diubah';
            $response['kode_template'] = $kodeTemplate;
        } else {
            $this->db->trans_rollback();
            $response['sukses'] = FALSE;
            $response['msg'] = 'Data gagal disimpan/diubah';
        }
        return $response;
    }

    public function deleteDetTemplateTimKredensial($kodeDetTemplate){
        $this->db->trans_begin();
        $this->db->where("DMTTK_KODE", $kodeDetTemplate);
        $delete = $this->db->delete("DET_MST_TMPL_TIM_KREDENSIAL");

        if($delete && $this->db->trans_status() == TRUE) {
            $this->db->trans_commit();
            $response = array("status" => 1, "message" => "Data berhasil dihapus");
            return $response;
        }else{
            $this->db->trans_rollback();
            $response = array("status" => 0, "message" => "Data gagal dihapus");
            return $response;
        }

    }

    public function loadDetTemplateTimKredensial($params) {
        $id = '';
        if(!empty($params['kodeTemplate'])){
            $id = $params['kodeTemplate'];
        }

        $query = $this->db->query("SELECT DMTTK.MST_TMPL_TIM_KRED_MTTK_KODE AS KODE_TEMPLATE
                                        , DMTTK.DMTTK_KODE AS KODE_DETAIL_TEMPLATE
                                        , CASE 
                                            WHEN DMTTK.DMTTK_IS_LUAR_RS = '0' THEN DMTTK.MST_TIM_KRED_MTKRED_KODE 
                                            ELSE ''
                                            END AS KODE_TIM_KREDENSIAL
                                        , CASE 
                                            WHEN DMTTK.DMTTK_IS_LUAR_RS = '0' THEN MTK.MTKRED_NAMA 
                                            ELSE ''
                                            END AS NAMA_TIM_KREDENSIAL
                                        , CASE WHEN DMTTK.DMTTK_IS_LUAR_RS = '1' THEN 'true'
                                            ELSE 'false'
                                            END AS IS_LUAR_RS
                                        , DMTTK.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI
                                        , DMTTK.DMTTK_NAMA AS NAMA_PEGAWAI
                                        , DMTTK.DMTTK_JABATAN AS JABATAN_PEGAWAI
                                        , CASE WHEN DMTTK.DMTTK_ISAKTIF = '1' THEN 'true'
                                            ELSE 'false'
                                            END AS IS_AKTIF
                                        , 'true' AS AKSI
                                    FROM DET_MST_TMPL_TIM_KREDENSIAL DMTTK
                                    LEFT JOIN MST_TIM_KREDENSIAL MTK ON MTK.MTKRED_KODE = DMTTK.MST_TIM_KRED_MTKRED_KODE
                                    LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = DMTTK.MST_PEGAWAI_MPG_KODE
                                    WHERE DMTTK.MST_TMPL_TIM_KRED_MTTK_KODE = '" . $id . "'
        ");
        
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */