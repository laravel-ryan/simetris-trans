<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_user_online extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('master_helper');
        $model = array('menu_model', 'master/mst_user_online_model', 'master/mst_instalasi_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
        $this->load->library('upload');
    }

    public function index() {
        $this->menu['active'] = 5;
        $data['unit_user'] = $this->mst_user_online_model->getmst_user();
        // $this->log_activity('view master instalasi', '', $this->session->userdata('username'), 'master instalasi', 'master', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('master/view_mst_user_online', $data, $this->menu);
    }

    public function loadtabel(){
		if ($this->input->is_ajax_request()) {
			$resp['data'] = $this->mst_user_online_model->getloadtabel()->result();
			$resp['status'] = TRUE;
		} else {
            $resp['status'] = false;
            $resp['code'] = '403';
            $resp['subtitle'] = 'FORBIDDEN';
            $resp['message'] = 'No direct script access allowed';
        }
        echo json_encode($resp);
    }

    public function save(){
		if ($this->input->is_ajax_request()) {
            $resp['status'] = true;

            if (!empty($_FILES['inputFileUpload']['tmp_name'])) {
                $dataServer = getSettingFileSharingServer('upload_sk_user_online');
                if ($dataServer) {
                    $kd_p = $_POST['srcPegawai'];
                    $file = $_FILES['inputFileUpload'];
				    $tmpFile = $file['tmp_name'];

                    $env = ENVIRONMENT;
					if($env != 'production'){
						$fileName = 'demo_'.$kd_p.'_'.rand(0, 20).'_'.time();
					}
					else{
						$fileName = $kd_p.'_'.rand(0, 20).'_'.time();	
					}
                    $ext = pathinfo($_FILES['inputFileUpload']['name'], PATHINFO_EXTENSION);
					$fileName = $fileName.'.'.$ext;
                    // $newDirFtp = $dataServer['SFSSERV_FOLDER'].'/'.$nipPegawai;
                    // $newDirFtp = $dataServer['SFSSERV_FOLDER'].'/FileSKUserOnline';
                    $newDirFtp = $dataServer['SFSSERV_FOLDER'];

					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $newDirFtp, $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$resp['status'] = true;
						$resp['msg'] = 'Data dokumen dan file berhasil disimpan.';
						$resp['namaFile'] = $fileName;
					} else {
						$resp['status'] = false;
						$resp['msg'] = $putFile['message'];
					}
                } else {
                    $resp['status'] = false;
                    $resp['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';
                }
            }
          
            if($resp['status']){
                $inpaktif = !empty($_POST['inpaktif']) ? $_POST['inpaktif'] : '0';
                $inp_id = !empty($_POST['inp_id']) ? $_POST['inp_id'] : null;
                if (isset($resp['namaFile'])) {
                    $data_file_upload_name = $resp['namaFile'];
                    if(!empty($inp_id)){
                        $cek_data_file_sk =  $this->mst_user_online_model->getcek_data($inp_id)->row_array();
                        if(!empty($cek_data_file_sk['TRAAL_NAMA_FILE'])){
                            ftpDeleteFileServer('upload_sk_user_online', $cek_data_file_sk['TRAAL_NAMA_FILE'] );
                        }
                    }
                }else{
                    $data_file_upload_name ='-';
                }
                $data = array(
                    // 'TRAAL_ID' => $inp_id,
                    'MST_USER_MU_ID' => $_POST['srcPegawai'],
                    'TRAAL_IS_ALLOW' => 1,
                    'TRAAL_NAMA_FILE' => null,
                    'TRAAL_IS_BLOKIR' => $inpaktif,
                    'TRAAL_USERUPDATE' => $this->session->userdata('userid'),
                    'TRAAL_NAMA_FILE' => $data_file_upload_name,
                );

                if($inpaktif == 1 || $inpaktif == '1'){
                    $data_block = array(
                        'TRAAL_ALASAN_BLOKIR' => $_POST['inpAlasan'],
                        'TRAAL_USERBLOKIR' => $this->session->userdata('userid'),
                        // 'TRAAL_TGL_BLOKIR' => date("Y-m-d H:i:s"),
                    );
                    $data = array_merge($data, $data_block);
                }else{
                    $data_block = array(
                        'TRAAL_ALASAN_BLOKIR' => '',
                    );
                    $data = array_merge($data, $data_block);
                }
                if(empty($inp_id)){
                    $dateAdd3 = strtotime("3 months", strtotime(date("m/d/Y H:i:s")));
                    $timeAdd3 = date("m/d/Y H:i:s", $dateAdd3);
                    $data_u = array(
                        'TRAAL_ID' => $this->genid(),
                        'TRAAL_USERINSERT' => $this->session->userdata('userid'),
                        // 'TRAAL_TGL_AWAL' => date("d-m-Y"),
                        // 'TRAAL_TGL_AKHIR' => $timeAdd3,
                        // 'TRAAL_INSERTDATE' => date("d-m-Y H:i:s"),
                    );
                    $data_ins = array_merge($data, $data_u);
                    $resp['data'] = $this->mst_user_online_model->getsave($data_ins, $timeAdd3);
                }else{
                    $data_u = array(
                        // 'TRAAL_LASTUPDATE' => date("Y-m-d H:i:s"),
                        // 'TRAAL_USERUPDATE' => $this->session->userdata('userid')
                    );
                    $data_ins = array_merge($data, $data_u);
                    $resp['data'] = $this->mst_user_online_model->getupdate($inp_id, $data_ins);
                }
                $resp['status'] = TRUE;
            }
            echo json_encode($resp);
		} else {
            $resp['status'] = false;
            $resp['code'] = '403';
            $resp['subtitle'] = 'FORBIDDEN';
            $resp['message'] = 'No direct script access allowed';
        }
    }

    public function get_del(){
		if ($this->input->is_ajax_request()) {
            if (!empty($_POST['id'])) {
                $cek_data =  $this->mst_user_online_model->getcek_data($_POST['id'])->row_array();
                if(!empty($cek_data['TRAAL_NAMA_FILE']) && $cek_data['TRAAL_NAMA_FILE'] != '-'){
                    ftpDeleteFileServer('upload_sk_user_online', $cek_data['TRAAL_NAMA_FILE'] );
                }
                $resp['data'] = $this->mst_user_online_model->getdelete($_POST['id']);
                $resp['status'] = true;
            }else{
                $resp['status'] = false;
                $resp['code'] = '403';
                $resp['subtitle'] = 'FORBIDDEN';
            }
            echo json_encode($resp);
        } else {
            $resp['status'] = false;
            $resp['code'] = '403';
            $resp['subtitle'] = 'FORBIDDEN';
            $resp['message'] = 'No direct script access allowed';
        }
    }

    public function get_blok(){
		if ($this->input->is_ajax_request()) {
            if (!empty($_POST['id'])) {
                $cek_data = $this->mst_user_online_model->getcek_data($_POST['id'])->result();

                if($cek_data[0]->TRAAL_IS_BLOKIR == '1'){
                    $status_data = '0';
                }else if($cek_data[0]->TRAAL_IS_BLOKIR == '0'){
                    $status_data = '1';
                }else{
                    $status_data = '0';
                }

                $data_u = array(
                    'TRAAL_IS_BLOKIR' => $status_data,
                    // 'TRAAL_LASTUPDATE' => date("Y-m-d H:i:s"),
                    'TRAAL_USERUPDATE' => $this->session->userdata('userid'),
                    'TRAAL_USERBLOKIR' => $this->session->userdata('userid'),
                );
                $resp['data'] = $this->mst_user_online_model->getupdate($_POST['id'], $data_u);
                $resp['status'] = true;
            }else{
                $resp['status'] = false;
                $resp['code'] = '403';
                $resp['subtitle'] = 'FORBIDDEN';
            }
            echo json_encode($resp);
        } else {
            $resp['status'] = false;
            $resp['code'] = '403';
            $resp['subtitle'] = 'FORBIDDEN';
            $resp['message'] = 'No direct script access allowed';
        }
    }

    public function viewUploadDokumen(){
        $response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
        $post = $this->input->get();
        if (!empty($post['idTransUploadDokumen'])) {
            $data = $this->mst_user_online_model->geviewUploadDokumen($post)->row_array();
            if ($data) {
				$row = $data;
                $namaFile = $row['TRAAL_NAMA_FILE'];
                if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_sk_user_online', $namaFile, 'Content-Type: '. $mediaType);
					$response['status'] = TRUE;
					$response['msg'] = '';
					if(!$content) {
						$response['msg'] = 'File tidak ditemukan.';
						echo $response['msg'];
					}
				} else {
					$response['msg'] = 'Belum ada file yang di<i>upload.<i>';
					echo $response['msg'];
				}
            } else {
				$response['msg'] = 'Data transaksi tidak ditemukan berdasarkan parameter yang dikirimkan.';
				echo $response['msg'];
			}
        }else{
            $resp['status'] = false;
            $resp['code'] = '403';
            $resp['subtitle'] = 'FORBIDDEN';
        }
        // echo json_encode($resp);
    }

    public function getFileType($namaFile) {
		$fileType = strtolower(substr(strrchr($namaFile, "."), 1));
		return $fileType;
	}
    public function getMediaType($namaFile) {
		$fileType = $this->getFileType($namaFile);
		if ($fileType == 'gif' || $fileType == 'png' || $fileType == 'jpg' || $fileType == 'jpeg') {
			$mediaType = "image/$fileType";
		} else {
			$mediaType = "application/$fileType";
		}
		return $mediaType;
	}

    public function edit(){
		if ($this->input->is_ajax_request()) {
            if (!empty($_POST['id'])) {
                $resp['data'] = $this->mst_user_online_model->getcek_data($_POST['id'])->result();
                $resp['status'] = true;
            }else{
                $resp['status'] = false;
                $resp['code'] = '403';
                $resp['subtitle'] = 'FORBIDDEN';
            }
            echo json_encode($resp);
        } else {
            $resp['status'] = false;
            $resp['code'] = '403';
            $resp['subtitle'] = 'FORBIDDEN';
            $resp['message'] = 'No direct script access allowed';
        }
    }

    public function genid(){
        $data = $this->mst_user_online_model->getcek_datalast()->result();
        $data_id = $data[0]->TRAAL_ID;
        do {
            $data_id++;
            $hasil = $this->mst_user_online_model->getcek_data($data_id)->result();
        } while (count($hasil) >= 1);
       return  $data_id;
    }

   
    

}
