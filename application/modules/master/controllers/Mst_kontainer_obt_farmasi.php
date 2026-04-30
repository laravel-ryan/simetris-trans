<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_kontainer_obt_farmasi extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('master_helper');
        $model = array('menu_model', 'master/mst_kontainer_obt_farmasi_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 5;
        // $data['unit_instalasi'] = $this->mst_instalasi_model->get_unit_instalasi();
        $this->log_activity('view master kontainer obat farmasi', '', $this->session->userdata('username'), 'master instalasi', 'master', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('master/view_mst_kontainer_obt_farmasi', $data, $this->menu);
    }

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $unit_Kontainer = $this->mst_kontainer_obt_farmasi_model->get_unit_kontainer_by_id($id);
            foreach ($unit_Kontainer as $row) {
                $re_data = array(
                    'kodeKo' => $row->RKOF_KODE,
                    'kodeGd' => $row->SET_GUDANG_SGBRGM_KODE,
                    'namaGd' => $row->SGBRGM_NAMA,
                    'namaKon' => $row->RKOF_NAMA,
                    'labelKon' => $row->RKOF_LABEL,
                    'noUrutKon' => $row->RKOF_NO_URUT,
                    'maxKon' => $row->RKOF_MAX_ISI,
                    'aktifKon' => $row->RKOF_ISAKTIF,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_kontainer_obt_farmasi');
        }
    }

    public function save(){
        // var_dump($_POST);
        // exit();
        $idk=strtoupper($_POST['inputKodeKon']);
        $data = [
            // 'RKOF_KODE' => $_POST['inputKodeKon'],
            'SET_GUDANG_SGBRGM_KODE' => $_POST['parentGudang'],
            'RKOF_NAMA' => $_POST['namaKontainer'],
            'RKOF_LABEL' => $_POST['labelKontainer'],
            'RKOF_NO_URUT' => $_POST['noUrutKon'],
            'RKOF_MAX_ISI' => $_POST['maxKontainer'],
            'RKOF_ISAKTIF' => $_POST['isAktif'],
            'RKOF_USERUPDATE' => $this->session->userdata('userid'),
            // 'RKOF_LASTUPDATE' => date(),
        ];
        if(!empty($_POST['aksi']) && $_POST['aksi'] == 'update'){
            $insert =$this->mst_kontainer_obt_farmasi_model->update($data, $idk);
            $sts = '2';
        }else{
            $cek=$this->mst_kontainer_obt_farmasi_model->cekKontainer($idk);
            if(count($cek) <= 0){
                $data += [ 'RKOF_KODE' => $idk ];
                $insert = $this->mst_kontainer_obt_farmasi_model->insert($data);
                $sts = '1';
            }else{
                $sts = '0';
            }
        }
        echo json_encode(array("status" => TRUE, "data"=>$insert, "stsIns" => $sts));
    }


    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->mst_kontainer_obt_farmasi_model->delete($id);
            var_dump($del);
            exit();
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master instalasi berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete master instalasi', $_POST['id'], $this->session->userdata('username'), 'master instalasi', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    ///data tabel
    var $table = 'REF_KONTAINER_OBAT_FARMASI';
	var $column_order = array('RKOF_KODE','SET_GUDANG_SGBRGM_KODE','RKOF_NAMA','RKOF_MAX_ISI','RKOF_ISAKTIF','RKOF_LABEL','RKOF_NO_URUT','SGBRGM_NAMA',null); //set column field database for datatable orderable
	var $column_search = array('RKOF_KODE','SET_GUDANG_SGBRGM_KODE','RKOF_NAMA','RKOF_LABEL'); //set column field database for datatable searchable just firstname , lastname , address are searchable
    var $order = array('RKOF_KODE' => 'asc'); // default order 
    
    public function ajax_list()
	{   
        $list = $this->mst_kontainer_obt_farmasi_model->get_datatables();
		$data = array();
		$no = $_POST['start'];
		foreach ($list as $person) {
			$no++;
			$row = array();
			$row[] = $person->RKOF_KODE;
            $row[] = $person->SET_GUDANG_SGBRGM_KODE;
            $row[] = $person->SGBRGM_NAMA;
            $row[] = $person->RKOF_NAMA;
            $row[] = $person->RKOF_LABEL;
            $row[] = $person->RKOF_NO_URUT;
            $row[] = $person->RKOF_MAX_ISI;
        
            if ($person->RKOF_ISAKTIF == 0) {
                $isaktif = '<span class="label label-important">Nonaktif</span>';
            } else {
                $isaktif = '<span class="label label-success">Aktif</span>';
            }
            $row[] =  $isaktif;
			$data[] = $row;
		}

		$output = array(
						"draw" => $_POST['draw'],
						"recordsTotal" => $this->mst_kontainer_obt_farmasi_model->count_all(),
						"recordsFiltered" => $this->mst_kontainer_obt_farmasi_model->count_filtered(),
						"data" => $data,
				);
		//output to json format
		echo json_encode($output);
    }

}
/*
     * file: Mst_kontainer_obt_farmasi.php
     * location: application/controllers/master/
     */