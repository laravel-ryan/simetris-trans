<?php

/**
 * Controller Master Kelompok Ruang
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 27-01-2021  Devita S         Initial
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_kelompok_ruang extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_kelompok_ruang_model');
        $this->load->helper('mst_ruang_rawat_helper');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
        $this->load->library('upload');
    }

    public function index() {
        $this->menu['active'] = 500;
 
        $this->log_activity('view master kelompok ruang', '', $this->session->userdata('username'), 'master kelompok ruang', 'master', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('master/mst_kelompok_ruang', $data, $this->menu);
    }

    public function ajax_save_kelRuang()
	{
        $this->_validate_kelRuang();
        $returnData;
        $x=$_POST['aksi'];

        if(!empty($_POST['kode'])){
            
		    $data = array(
                'MKELRU_NAMA' => $_POST['nama'],
                'MKELRU_ISAKTIF' => !empty($_POST['isAktifValue']) ? $_POST['isAktifValue'] : '0',
                'MKELRU_USERUPDATE' => $this->session->userdata('userid')       
            );
            if($_POST['aksi']=='create'){
                $dataInsKode =array(
                    'MKELRU_KODE' => $_POST['kode']
                );
                $dataIns = array_merge($dataInsKode, $data);
                $returnData = $this->mst_kelompok_ruang_model->save_kelRuang($dataIns);
            }else{
                $id = $_POST['kode'];
                $returnData=$this->mst_kelompok_ruang_model->update_kelRuang($id, $data);
            }
		    echo json_encode(array("status" =>  TRUE, "status_creat"=>$returnData));
        }
    }

    private function _validate_kelRuang()
	{
		$data = array();
		$data['error_string'] = array();
		$data['inputerror'] = array();
		$data['status'] = TRUE;

		if($this->input->post('kode') == '')
		{
			$data['inputerror'][] = 'kode';
			$data['error_string'][] = 'Kode kelompok ruang required';
			$data['status'] = FALSE;
		}

		if($data['status'] === FALSE)
		{
			echo json_encode($data);
			exit();
		}
	}

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->mst_kelompok_ruang_model->delete($id);
            echo json_encode(array("status" => 'TRUE'));
            $this->log_activity('delete master kelompok ruang', $_POST['id'], $this->session->userdata('username'), 'master kelompok ruang', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */
    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $ruang = $this->mst_kelompok_ruang_model->get_mst_kelompok_ruang_by_id($id);
            foreach ($ruang->result() as $row) {
                $re_data = array(
                    'kode' => $row->MKELRU_KODE,
                    'nama' => $row->MKELRU_NAMA,
                    'isaktif' => $row->MKELRU_ISAKTIF
                    
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_kelompok_ruang');
        }
    }

    function get_newCode_kelRuang() {
        
            $newCodeKelRuang = $this->mst_kelompok_ruang_model->get_newCode_kelRuang_model();
            foreach ($newCodeKelRuang->result() as $row) {
                $re_data = array(
                    'newCodeKelRuang' => $row->NEW_CODE_KELRUANG,
                );
            }
            echo json_encode($re_data);
       
    }


    ///data tabel kelompok ruangan   
    

    public function ajax_list()
    {   
        $list = $this->mst_kelompok_ruang_model->get_datatables($this->input->post());
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $person) {
            if ($person->MKELRU_ISAKTIF == 0) {
                $isaktif = '<span class="label label-important">Nonaktif</span>';
            } else {
                $isaktif = '<span class="label label-success">Aktif</span>';
            }
            

            $actionButton = '
                <div class="btn-group">
                    <button class="btn btn-warning" type="button" id="btn-ubah" onclick="editBtnKelRuang('."'".$person->MKELRU_KODE."'".')" ><i class="icon-edit"></i> Ubah</button>
                    <button class="btn btn-danger" type="button" id="btn-hapus" onclick="hapusBtnKelRuang('."'".$person->MKELRU_KODE."'".')" ><i class="icon-trash"></i> Hapus</button>
                </div>';    

            $no++;
            $row = array();
            $row[] = $person->MKELRU_KODE;
            $row[] = $person->MKELRU_NAMA;
            $row[] = $isaktif;
            $row[] = $actionButton;

            $data[] = $row;
        }

        $output = array(
                        "draw" => $_POST['draw'],
                        "recordsTotal" => $this->mst_kelompok_ruang_model->count_all(),
                        "recordsFiltered" => $this->mst_kelompok_ruang_model->count_filtered(),
                        "data" => $data,
                );
        //output to json format
        echo json_encode($output);
    }



// =============================================================
// controller from detail kelompok ruang
    ///data tabel detail kelompok ruang
    
    public function ajax_list_detKelRuang()
	{   

            $list = $this->mst_kelompok_ruang_model->get_datatables_detkelruang($this->input->post());
            $data = array();
            $no = $_POST['start'];
            foreach ($list as $person) {

                if ($person->DMKELRU_ISAKTIF == 0) {
                $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                // status rawat gabungan
                if ($person->DMKELRU_IS_LAYAN_ASING == 1) {
                    $isLayanAsing = 'Ya';
                } else {
                    $isLayanAsing = 'Tidak';
                }
                
                if ($person->DMKELRU_IS_LAYAN_LOKAL == 1) {
                    $isLayanLokal = 'Ya';
                } else {
                    $isLayanLokal = 'Tidak';
                }

                if ($person->DMKELRU_IS_LAYAN_ANAK == 1) {
                    $isLayanAnak = 'Ya';
                } else {
                    $isLayanAnak = 'Tidak';
                }

                $actionButton = '
                <div class="btn-group">
                    <button class="btn btn-warning" type="button" id="btn-ubah-kamar" onclick="editBtnDetKelRuang('."'".$person->DMKELRU_KODE."'".')" ><i class="icon-edit"></i> Ubah</button>
                    <button class="btn btn-danger" type="button" id="btn-hapus-kamar" onclick="hapusBtnDetKelRuang('."'".$person->DMKELRU_KODE."'".')" ><i class="icon-trash"></i> Hapus</button>
                </div>';  

                $no++;
                $row = array();
                $row[] = $person->DMKELRU_KODE;
                $row[] = $person->MST_RUANG_MSR_KODE;
                $row[] = $person->MSR_NAMA;
                $row[] = $person->MST_KEL_RU_MKELRU_KODE;
                $row[] = $person->MKELRU_NAMA;
                $row[] = $isaktif;
                $row[] = $isLayanAsing;
                $row[] = $isLayanLokal;
                $row[] = $isLayanAnak;
                $row[] = $actionButton;

                $data[] = $row;
            }

            $output = array(
                            "draw" => $_POST['draw'],
                            "recordsTotal" => $this->mst_kelompok_ruang_model->count_all_detKelRuang(),
                            "recordsFiltered" => $this->mst_kelompok_ruang_model->count_filtered_detKelRuang(),
                            "data" => $data,
                    );
            //output to json format
            echo json_encode($output);
       
    }

    public function ajax_list_detKelRuang_click()
    {   
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            // $this->mst_ruang_model->get_dataid_kamar($id);
            $list = $this->mst_kelompok_ruang_model->get_datatables_detkelruang_click($id);
            $data = array();
            $no = $_POST['start'];
            foreach ($list as $person) {

                if ($person->DMKELRU_ISAKTIF == 0) {
                $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                // status rawat gabungan
                if ($person->DMKELRU_IS_LAYAN_ASING == 1) {
                    $isLayanAsing = 'Ya';
                } else {
                    $isLayanAsing = 'Tidak';
                }
                
                if ($person->DMKELRU_IS_LAYAN_LOKAL == 1) {
                    $isLayanLokal = 'Ya';
                } else {
                    $isLayanLokal = 'Tidak';
                }

                if ($person->DMKELRU_IS_LAYAN_ANAK == 1) {
                    $isLayanAnak = 'Ya';
                } else {
                    $isLayanAnak = 'Tidak';
                }

                $actionButton = '
                <div class="btn-group">
                    <button class="btn btn-warning" type="button" id="btn-ubah-kamar" onclick="editBtnDetKelRuang('."'".$person->DMKELRU_KODE."'".')" ><i class="icon-edit"></i> Ubah</button>
                    <button class="btn btn-danger" type="button" id="btn-hapus-kamar" onclick="hapusBtnDetKelRuang('."'".$person->DMKELRU_KODE."'".')" ><i class="icon-trash"></i> Hapus</button>
                </div>';  

                $no++;
                $row = array();
                $row[] = $person->DMKELRU_KODE;
                $row[] = $person->MST_RUANG_MSR_KODE;
                $row[] = $person->MSR_NAMA;
                $row[] = $person->MST_KEL_RU_MKELRU_KODE;
                $row[] = $person->MKELRU_NAMA;
                $row[] = $isaktif;
                $row[] = $isLayanAsing;
                $row[] = $isLayanLokal;
                $row[] = $isLayanAnak;
                $row[] = $actionButton;

                $data[] = $row;
            }

            $output = array(
                            "draw" => $_POST['draw'],
                            "recordsTotal" => $this->mst_kelompok_ruang_model->count_all_detKelRuang_click(),
                            "recordsFiltered" => $this->mst_kelompok_ruang_model->count_filtered_detKelRuang_click(),
                            "data" => $data,
                    );
            //output to json format
            echo json_encode($output);
        } else {
            redirect('master/mst_ruang');
        }
    }


    public function del_detKelRuang() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            //$cekDataImg	= $this->mst_kelompok_ruang_model->getCekDataImg($id);
            $sts;
            $del = $this->mst_kelompok_ruang_model->delete_detKelRuang($id);
            $sts= 1;
            
            echo json_encode(array("status" => $sts));
            $this->log_activity('delete master kelompok ruang', $_POST['id'], $this->session->userdata('username'), 'master ruang', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    function get_form_values_detKelRuang() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $kamarrawat = $this->mst_kelompok_ruang_model->get_detKelRuang_by_id($id);
            foreach ($kamarrawat->result() as $row) {
               
                $re_data = array(
                    'kodeKamar' => $row->MDMKELRU_KODE,
                    'namaKel' => $row->MST_KEL_RU_MKELRU_KODE,
                    'namaRuang' => $row->MST_RUANG_MSR_KODE,
                    'layanAsing' => $row->DMKELRU_IS_LAYAN_ASING,
                    'layanLokal' => $row->DMKELRU_IS_LAYAN_LOKAL,
                    'layanAnak' => $row->DMKELRU_IS_LAYAN_ANAK,
                    'isAktif' => $row->DMKELRU_ISAKTIF,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_kelompok_ruang');
        }
    }
    
    function get_newCode_detKelRuang() {
        
            $newCodeKelRuang = $this->mst_kelompok_ruang_model->get_newCode_detKelRuang_model();
            foreach ($newCodeKelRuang->result() as $row) {
                $re_data = array(
                    'newCodeDetKelRuang' => $row->NEW_CODE_KELRUANG,
                );
            }
            echo json_encode($re_data);
       
    }

    public function ajax_save_detKelRuang()
	{
         $this->_validate_detKelRuang();
         //echo $_POST['inputRuangRawat'];die();

        if (!empty($_POST['isAktifDetValue'])) {
            $kode_status_aktif = '1';
        }else{
            $kode_status_aktif = '0';
        }
        
        if (!empty($_POST['isLayananAsingDetValue'])) {
            $kode_layanan_asing = '1';
        }else{
            $kode_layanan_asing = '0';
        }

        if (!empty($_POST['isLayananLokalDetValue'])) {
            $kode_layanan_lokal = '1';
        }else{
            $kode_layanan_lokal = '0';
        }

        if (!empty($_POST['isLayananAnakDetValue'])) {
            $kode_layanan_anak = '1';
        }else{
            $kode_layanan_anak = '0';
        }
       
      
		$data = array(
                'MST_KEL_RU_MKELRU_KODE' => $_POST['inputKelompokRuang'],
                'MST_RUANG_MSR_KODE' => $_POST['inputRuangRawat'],
                'DMKELRU_IS_LAYAN_ASING' => $kode_layanan_asing,
                'DMKELRU_IS_LAYAN_LOKAL' => $kode_layanan_lokal,
                'DMKELRU_IS_LAYAN_ANAK' => $kode_layanan_anak,
                'DMKELRU_ISAKTIF' => $kode_status_aktif,
                'DMKELRU_USERUPDATE' => $this->session->userdata('userid'),
            );
            if($_POST['aksiKamar']=='create'){
                $dataInsKode =array(
                    'DMKELRU_KODE'=>$_POST['kodeKamar']
                );
                $dataIns = array_merge($dataInsKode, $data);
                $returnData = $this->mst_kelompok_ruang_model->save_detKelRuang($dataIns);
            }else{
                $id = $_POST['kodeKamar'];
                $returnData=$this->mst_kelompok_ruang_model->update_detKelRuang($id, $data);
            }
            echo json_encode(array("status" =>  TRUE, "status_creat"=>$returnData));
    }

    private function _validate_detKelRuang()
	{
		$data = array();
		$data['error_string'] = array();
		$data['inputerror'] = array();
		$data['status'] = TRUE;

		if($this->input->post('kodeKamar') == '')
		{
			$data['inputerror'][] = 'kodeKamar';
			$data['error_string'][] = 'Kode kamar required';
			$data['status'] = FALSE;
		}

		if($data['status'] === FALSE)
		{
			echo json_encode($data);
			exit();
		}
    }
    

// =============================================================
// controller from kelas
///data tabel kelas
    
    public function ajax_list_kelas()
	{   
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            // $this->mst_kelompok_ruang_model->get_dataid_kamar($id);
            $list = $this->mst_kelompok_ruang_model->get_datatables_kelas($id);
            $data = array();
            $no = $_POST['start'];
            foreach ($list as $person) {
                if ($person->DMKELRUK_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                // status gener

                $actionButton = '
                <div class="btn-group">
                    <button class="btn btn-warning" type="button" id="btn-ubah-bed" onclick="editBtnKelas('."'".$person->DMKELRUK_KODE."'".')" ><i class="icon-edit"></i> Ubah</button>
                    <button class="btn btn-danger" type="button" id="btn-hapus-bed" onclick="hapusBtnKelas('."'".$person->DMKELRUK_KODE."'".')" ><i class="icon-trash"></i> Hapus</button>
                </div>';  


                $no++;
                $row = array();
                $row[] = $person->DMKELRUK_KODE;
                $row[] = $person->REF_KLS_RKLS_KODE;
                $row[] = $person->RKLS_NAMA;
                $row[] = $isaktif;
                $row[] = $actionButton;

                $data[] = $row;
            }

            $output = array(
                            "draw" => $_POST['draw'],
                            "recordsTotal" => $this->mst_kelompok_ruang_model->count_all_kelas(),
                            "recordsFiltered" => $this->mst_kelompok_ruang_model->count_filtered_kelas(),
                            "data" => $data,
                    );
            //output to json format
            echo json_encode($output);
        } else {
            redirect('master/mst_kelompok_ruang');
        }
    }


    public function del_kelas() {
        $status;
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->mst_kelompok_ruang_model->delete_kelas($id);
            echo json_encode(array("status" => 'TRUE'));

            $this->log_activity('hapus kelas', $_POST, $this->session->userdata('username'), 
                'master kelas', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
            
        }
    }

    function get_form_values_kelas() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $bedrawat = $this->mst_kelompok_ruang_model->get_kelas_by_id($id);
            foreach ($bedrawat->result() as $row) {
                $re_data = array(
                    'kodeDetKelas' => $row->DMKELRUK_KODE,
                    'kodeDetKelru' => $row->DET_MST_KEL_RU_DMKELRU_KODE,
                    'kodeKelas' => $row->REF_KLS_RKLS_KODE,
                    'isAktif' => $row->DMKELRUK_ISAKTIF,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_kelompok_ruang');
        }
    }

    public function ajax_save_kelas(){
        $this->_validate_kelas();
        if(!empty($_POST['inputKodeKelas'])){
            $x=$_POST['aksiBed'];
		    $data = array(
                'DMKELRUK_KODE'=>  $_POST['inputKodeKelas'],
                'DET_MST_KEL_RU_DMKELRU_KODE'=>  $_POST['inputDetKelompokRuang'],
                'REF_KLS_RKLS_KODE'=>  $_POST['inputKelas'],
                'DMKELRUK_ISAKTIF'=>  $_POST['isAktifKelasValue'],
                'DMKELRUK_USERUPDATE' => $this->session->userdata('userid'),
                
            );
            $returnData;
            if($_POST['aksiBed']=='create'){
                $dataInsKode =array(
                    'DMKELRUK_KODE'=>$_POST['inputKodeKelas']
                );
                $dataIns = array_merge($dataInsKode, $data);
                $returnData = $this->mst_kelompok_ruang_model->save_kelas($dataIns);
            }else{
                $id = $_POST['inputKodeKelas'];
                $returnData=$this->mst_kelompok_ruang_model->update_kelas($id, $data);
            }
		    echo json_encode(array("status" =>  TRUE, "status_creat"=>$returnData));
        }
        
    }

    function get_newCode_kelas() {
        
            $newCodeKelRuang = $this->mst_kelompok_ruang_model->get_newCode_kelas_model();
            foreach ($newCodeKelRuang->result() as $row) {
                $re_data = array(
                    'newCodeKelas' => $row->NEW_CODE_KELRUANG,
                );
            }
            echo json_encode($re_data);
       
    }

    function loadDetKelompokRuang() {
            $data = $this->mst_kelompok_ruang_model->loadDetKelompokRuangModel();
            echo '<option value="">...</option>';
            foreach ($data->result() as $row) {
                if($row->DMKELRU_ISAKTIF == '1') {
                    echo '<option value="' . $row->DMKELRU_KODE . '">'.$row->DMKELRU_KODE.' - '. $row->MKELRU_NAMA . ' - '. $row->MSR_NAMA .'</option>';
                } else {
                    echo '<option value="' . $row->DMKELRU_KODE . '" disabled="disabled">'.$row->DMKELRU_KODE.' - '. $row->MKELRU_NAMA .' - '. $row->MSR_NAMA. '</option>';
                }

            }
        
    }

    function loadKelas() {
            $data = $this->mst_kelompok_ruang_model->loadKelasModel();
            echo '<option value="">...</option>';

            foreach ($data->result() as $row) {
                if($row->RKLS_ISAKTIF == '1') {
                            echo '<option value="' . $row->RKLS_KODE . '">'.$row->RKLS_KODE.' - '. $row->RKLS_NAMA . '</option>';
                        } else {
                            echo '<option value="' . $row->RKLS_KODE . '" disabled="disabled">'.$row->RKLS_KODE.' - '. $row->RKLS_NAMA . '</option>';
                        }

                
            }
        
    }

    function loadKelompokRuangSearch() {
            $data = $this->mst_kelompok_ruang_model->loadKelompokRuangModel();
            echo '<option value="">...</option>';
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->MKELRU_KODE . '">'.$row->MKELRU_KODE.' - '. $row->MKELRU_NAMA . '</option>';
            }
        
    }

    function loadKelompokRuang() {
            $data = $this->mst_kelompok_ruang_model->loadKelompokRuangModel();
            echo '<option value="">...</option>';
            foreach ($data->result() as $row) {
                if($row->MKELRU_ISAKTIF == '1') {
                    echo '<option value="' . $row->MKELRU_KODE . '">'.$row->MKELRU_KODE.' - '. $row->MKELRU_NAMA . '</option>';
                } else {
                    echo '<option value="' . $row->MKELRU_KODE . '" disabled="disabled">'.$row->MKELRU_KODE.' - '. $row->MKELRU_NAMA . '</option>';
                }
            }
        
    }

    function loadRuangRawatPopUp() {
            $data = $this->mst_kelompok_ruang_model->loadRuangRawat();
            echo '<option value="">...</option>';
            foreach ($data->result() as $row) {
                if($row->MSR_ISAKTIF == '1') {
                            echo '<option value="' . $row->MSR_KODE . '">'.$row->MSR_KODE.' - '. $row->MSR_NAMA . '</option>';
                        } else {
                            echo '<option value="' . $row->MSR_KODE . '" disabled="disabled">'.$row->MSR_KODE.' - '. $row->MSR_NAMA . '</option>';
                        }

                
            }
        
    }

    function loadRuangRawat() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $data = $this->mst_kelompok_ruang_model->loadRuangRawatbyKelRuangModel($key);
            echo '<option value="">...</option>';
            foreach ($data->result() as $row) {
                echo '<option value="' . $row->MST_RUANG_MSR_KODE . '">'.$row->MST_RUANG_MSR_KODE.' - '. $row->MSR_NAMA . '</option>';
            }
        }
    }

    private function _validate_kelas()
	{
		$data = array();
		$data['error_string'] = array();
		$data['inputerror'] = array();
		$data['status'] = TRUE;

		if($this->input->post('inputKodeKelas') == '')
		{
			$data['inputerror'][] = 'inputKodeKelas';
			$data['error_string'][] = 'Kode bed required';
			$data['status'] = FALSE;
		}


		if($data['status'] === FALSE)
		{
			echo json_encode($data);
			exit();
		}
	}



}

/*
     * file: mst_kelompok_ruang.php
     * location: application/controllers/master/
     */
