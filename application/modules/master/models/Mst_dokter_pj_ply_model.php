<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_dokter_pj_ply_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    function insertDokterPelayanan($data){  
        $idPelayanan = array_values($data['id_pelayanan']);
        $jnsPelayanan = array_values($data['kodePelayanan']);        
        $penanggungjwb = array_values($data['pjJwbPel']);
        $masterDok = array_values($data['dataDokterPel']);
        $namaDok = array_values($data['namaDokterPel']);         
        //proses inser atau update 
        $sukses = TRUE;
        $this->db->trans_begin();
        for ($i = 0; $i < count($idPelayanan); $i++) {
            $new_data = array(   
                    'MST_UNIT_INS_MINS_KODE' => $jnsPelayanan[$i],                           //kode instalasi tujuan/satelit    
                    'REF_JNS_PJ_RJPJD_KODE' => $penanggungjwb[$i],                          //kode jenis penanggung jawab             
                    'MST_PEG_MPG_KODE' => $masterDok[$i],                      //kode pegawai (dokter)                                                                              
                    'MPJDI_NAMA' => $namaDok[$i],                                //nama dokter residen                                          
                    'MPJDI_USERUPDATE' => $this->session->userdata('userid'),         //user update                                       
                    );
            if ($idPelayanan[$i] !== '') {
                $this->db->where('MPJDI_KODE', $idPelayanan[$i]);                
                $this->db->update('MST_PJ_DOKTER_INSTALASI', $new_data);
                if ($this->db->affected_rows() < 1) {
                    $sukses = FALSE;
                }
            } else {
                //insert                
                $this->db->set('MPJDI_KODE', 'SC_MST_PJ_DOKTER_INSTALASI.nextval', false);
                $this->db->set('MPJDI_LASTUPDATE', 'SYSDATE', false);                    
                $this->db->insert('MST_PJ_DOKTER_INSTALASI', $new_data);
                if ($this->db->affected_rows() < 1) {
                    $sukses = FALSE;
                }                
            }
        }
        if ($this->db->trans_status() === FALSE && $sukses == FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    // function updateDokterPelayanan($data){
    //     $idPelayanan = array_values($data['id_pelayanan']);
    //     $jnsPelayanan = array_values($data['kodePelayanan']);        
    //     $penanggungjwb = array_values($data['pjJwbPel']);
    //     $masterDok = array_values($data['dataDokterPel']);
    //     $namaDok = array_values($data['namaDokterPel']); 
    //     //proses insert/update
    //     $sukses = TRUE;
    //     $this->db->trans_begin();
    //     for ($i = 0; $i < count($idPelayanan) ; $i++) {
    //         $new_data = array(                    
    //                 'MST_UNIT_INS_MINS_KODE' => $jnsPelayanan[$i],                           //kode instalasi tujuan/satelit    
    //                 'REF_JNS_PJ_RJPJD_KODE' => $penanggungjwb[$i],                          //kode jenis penanggung jawab             
    //                 'MST_PEG_MPG_KODE' => $masterDok[$i],                      //kode pegawai (dokter)                                                                              
    //                 'MPJDI_NAMA' => $namaDok[$i],                                //nama dokter residen                                          
    //                 'MPJDI_USERUPDATE' => $this->session->userdata('userid'),         //user update         
    //                 );
    //         //update
    //         if ($idPelayanan[$i] != '') {
    //             $this->db->where('MPJDI_KODE', $idPelayanan[$i]);                
    //             $this->db->update('MST_PJ_DOKTER_INSTALASI', $new_data);
    //             if ($this->db->affected_rows() < 1) {
    //                 $sukses = FALSE;
    //             }
    //         } 
    //     //insert
    //         else {
    //             $this->db->set('MPJDI_KODE', 'SC_MST_PJ_DOKTER_INSTALASI.nextval', FALSE);                
    //             $this->db->insert('TRANS_MR_DIAGNOSA', $new_data);
    //             if ($this->db->affected_rows() < 1) {
    //                 $sukses = FALSE;
    //             }
    //         }
    //     }
    // }

    function insertDokterSubPelayanan($data){
        $jenisPelayanan = array_values($data['jnsSubPel']);
        $idDokterPj = array_values($data['id_pj_ply']);      
        $penanggungjwb = array_values($data['pgJwb']);
        $kodeDokterSubPelayanan = array_values($data['masterDokter']);
        $namaDokterSubPelayanan = array_values($data['namaDokterSub']);               
        //proses inser atau update 
        $sukses = TRUE;
        $this->db->trans_begin();
        for ($i = 0; $i < count($idDokterPj); $i++) {
            $new_data = array(   
                    'MST_UNIT_INS_MINS_KODE' => $jenisPelayanan[$i],                           //kode instalasi tujuan/satelit    
                    'REF_JNS_PJ_RJPJD_KODE' => $penanggungjwb[$i],                          //kode jenis penanggung jawab             
                    'MST_PEG_MPG_KODE' => $kodeDokterSubPelayanan[$i],                      //kode pegawai (dokter)                                                                              
                    'MPJDI_NAMA' => $namaDokterSubPelayanan[$i],                                //nama dokter residen                                          
                    'MPJDI_USERUPDATE' => $this->session->userdata('userid'),         //user update                                       
                    );
            if ($idDokterPj[$i] !== '') {
                $this->db->where('MPJDI_KODE', $idDokterPj[$i]);                
                $this->db->update('MST_PJ_DOKTER_INSTALASI', $new_data);
                if ($this->db->affected_rows() < 1) {
                    $sukses = FALSE;
                }
            } else {            
                $this->db->set('MPJDI_KODE', 'SC_MST_PJ_DOKTER_INSTALASI.nextval', false);
                $this->db->set('MPJDI_LASTUPDATE', 'SYSDATE', false);                    
                $this->db->insert('MST_PJ_DOKTER_INSTALASI', $new_data);
                if ($this->db->affected_rows() < 1) {
                    $sukses = FALSE;
                }                
            }
        }
        if ($this->db->trans_status() === FALSE && $sukses == FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    // function updateDokterSubPelayanan($data){
    //     $jenisPelayanan = array_values($data['jnsSubPel']);
    //     $idDokterPj = array_values($data['id_pj_ply']);      
    //     $penanggungjwb = array_values($data['pgJwb']);
    //     $kodeDokterSubPelayanan = array_values($data['masterDokter']);
    //     $namaDokterSubPelayanan = array_values($data['namaDokterSub']); 
    //     //proses insert/update
    //     $sukses = TRUE;
    //     $this->db->trans_begin();
    //     for ($i = 0; $i < count($idDokterPj) ; $i++) {
    //         $new_data = array(
    //                 'MST_UNIT_INS_MINS_KODE' => $jenisPelayanan[$i],                           //kode instalasi tujuan/satelit    
    //                 'REF_JNS_PJ_RJPJD_KODE' => $penanggungjwb[$i],                          //kode jenis penanggung jawab             
    //                 'MST_PEG_MPG_KODE' => $kodeDokterSubPelayanan[$i],                      //kode pegawai (dokter)                                                                              
    //                 'MPJDI_NAMA' => $namaDokterSubPelayanan[$i],                                //nama dokter residen                                          
    //                 'MPJDI_USERUPDATE' => $this->session->userdata('userid'),         //user update         
    //                 );
    //         //update
    //         if ($idDokterPj[$i] != '') {
    //             $this->db->where('MPJDI_KODE', $idDokterPj[$i]);                
    //             $this->db->update('MST_PJ_DOKTER_INSTALASI', $new_data);
    //             if ($this->db->affected_rows() < 1) {
    //                 $sukses = FALSE;
    //             }
    //         } 
    //     //insert
    //         else {
    //             $this->db->set('MPJDI_KODE', 'SC_MST_PJ_DOKTER_INSTALASI.nextval', FALSE);                
    //             $this->db->insert('TRANS_MR_DIAGNOSA', $new_data);
    //             if ($this->db->affected_rows() < 1) {
    //                 $sukses = FALSE;
    //             }
    //         }
    //     }
    // }

    function getDokterPelayanan(){
        $query = $this->db->query("
        SELECT MPJDI_KODE
            ,MST_UNIT_INS_MINS_KODE
            ,REF_JNS_PJ_RJPJD_KODE
            ,MST_PEG_MPG_KODE
            ,MPJDI_NAMA 
        FROM MST_PJ_DOKTER_INSTALASI
        WHERE length(trim(MST_UNIT_INS_MINS_KODE)) = 2
            ");
        if($query->num_rows() > 0){
            return $query->result();            
        } else {
            return NULL;
        }
    }

    function getDokterPjPly(){
        $query = $this->db->query("
        SELECT MPJDI_KODE
            ,MST_UNIT_INS_MINS_KODE
            ,REF_JNS_PJ_RJPJD_KODE
            ,MST_PEG_MPG_KODE
            ,MPJDI_NAMA 
        FROM MST_PJ_DOKTER_INSTALASI
        WHERE length(trim(MST_UNIT_INS_MINS_KODE)) = 4
            OR length(trim(MST_UNIT_INS_MINS_KODE)) = 6
            ");
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }

    function loadNamaDokter($keys){
        $query = $this->db->query("
            SELECT MP.MPG_NAMA FROM MST_PEGAWAI MP
            WHERE MP.MPG_KODE = '".$keys."'
            ");
        return $query;
    }

    function loadPelayananModel(){
        $query = $this->db->query("
            SELECT RJP.RJPLY_KODE, RJP.RJPLY_NAMA 
            FROM REF_JENIS_PELAYANAN RJP 
            ORDER BY RJP.RJPLY_KODE ASC
            ");
        return $query;        
    }

    function loadDokterDpjpModel(){
        $data = $this->db->query("
            SELECT RJPD.RJPJD_KODE, RJPD.RJPJD_NAMA
            FROM REF_JNS_PJ_DOKTER RJPD
            ORDER BY RJPJD_KODE ASC
            ");
        return $data;
    }

    function loadNamaDokterPj($params){
        $query = $this->db->query("
            SELECT MPG_NAMA, MPG_KODE FROM MST_PEGAWAI MP
            WHERE MP.MPG_TIPE_PEGAWAI = '1'
            ");
        return $query;
    }

}    
?>