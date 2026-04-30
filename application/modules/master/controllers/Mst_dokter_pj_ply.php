<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_dokter_pj_ply extends MY_Controller{
    public function __construct() {
        parent::__construct();
        $this->load->helper(array('application_helper','all_registrasi_helper'));
        $this->load->helper('pelayanan_irj_helper','menu_helper');
        $this->load->library('form_validation');
        // $this->load->helper(array('all_registrasi_helper', 'sdm_helper'));
        $model = array('menu_model', 'master/mst_dokter_pj_ply_model', 'emr/emr_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $data['username'] = $this->session->userdata('username');
        $this->menu['active'] = 3;
        $this->render('master/master_dokter_pj_ply', $data, $this->menu, FALSE);
    } 

    function loadPelayanan(){
        $data = $this->mst_dokter_pj_ply_model->loadPelayananModel();
        $idRow = 0;     
        foreach ($data->result() as $row) {                           
            $idRow++;            
            echo '<tr id="rowPerPoli'.$idRow.'">';
            echo '<input type="hidden" class="input-small" name="id_pelayanan['.$idRow.']" id="id_pelayanan-'.$idRow.'" value=""/>';
            echo '<td>'.$idRow.'</td>';
            echo '<td><input type="hidden" name=kodePelayanan['.$idRow.'] value="'.$row->RJPLY_KODE.'">'.$row->RJPLY_NAMA.'</td>';            
            echo '<td><select name="pjJwbPel['.$idRow.']" id="pjPelayanan-'.$idRow.'">'.showDropDownDPJP(null,null,false).'</select></td>';                
            echo '<td><input type="hidden" value="" id="namaDokterPel-'.$idRow.'" name="namaDokterPel['.$idRow.']"><select class="namaDokterPelayanan" name="dataDokterPel['.$idRow.']" id="dataDokterPel-'.$idRow.'">'.showMasterDokter(null,null,false).'</select></td>';
            echo '</tr>';
        } 
    }

    function aksiDokterPelayanan(){
        $aksi = $_POST['aksi_pelayanan'];
        if($aksi == 'insert'){            
            if ($this->mst_dokter_pj_ply_model->insertDokterPelayanan($_POST) == TRUE) {
                echo json_encode(1);
            } else {
                echo json_encode(0);
            }        
        } elseif ($aksi == 'update') {
            if ($this->mst_dokter_pj_ply_model->updateDokterPelayanan($_POST) == TRUE) {
                echo json_encode(1);
            } else {
                echo json_encode(0);
            }
        } 
        elseif ($aksi == 'get') {
            $data = $this->mst_dokter_pj_ply_model->getDokterPelayanan();
            foreach ($data as $row) {                                
                $data_json[$row->MPJDI_KODE] = array(
                    'id_pelayanan' => $row->MPJDI_KODE,                    
                    'jnsPel' => $row->MST_UNIT_INS_MINS_KODE,
                    'masterDokter' => $row->MST_PEG_MPG_KODE,
                    'namaDokterPel' => $row->MPJDI_NAMA,
                    'pgJwb' => $row->REF_JNS_PJ_RJPJD_KODE
                );                
            }
            echo json_encode($data_json);
        } else {
            echo json_encode(null);
        }        
    }

    function aksiDokterSubPelayanan(){        
        $aksi = $_POST['aksi'];
        if($aksi == 'insert'){            
            if ($this->mst_dokter_pj_ply_model->insertDokterSubPelayanan($_POST) == TRUE) {
                echo json_encode(1);
            } else {
                echo json_encode(0);
            }        
        } elseif ($aksi == 'update') {
            if ($this->mst_dokter_pj_ply_model->updateDokterSubPelayanan($_POST) == TRUE) {
                echo json_encode(1);
            } else {
                echo json_encode(0);
            }
        } 
        elseif ($aksi == 'get') {
            $data = $this->mst_dokter_pj_ply_model->getDokterPjPly();
            foreach ($data as $row) {                
                $splitKode = substr($row->MST_UNIT_INS_MINS_KODE, 0, 2);
                $data_json[] = array(
                    'id_pj_ply' => $row->MPJDI_KODE,
                    'jnsSubPel' => $row->MST_UNIT_INS_MINS_KODE, 
                    'jnsPel' => $splitKode,
                    'masterDokter' => $row->MST_PEG_MPG_KODE,
                    'namaDokterSub' => $row->MPJDI_NAMA,
                    'pgJwb' => $row->REF_JNS_PJ_RJPJD_KODE
                );                
            }
            echo json_encode($data_json);
        } else {
            echo json_encode(null);
        }
    } 

    function getNamaDokter(){
        if (!empty($_POST['keys'])) {
            $keys = $_POST['keys'];            
            $data = $this->mst_dokter_pj_ply_model->loadNamaDokter($keys);            
            foreach ($data->result() as $row) {                
                echo $row->MPG_NAMA;
            } 
        }
    }
}

?>