<?php

if (!defined('BASEPATH')) {
	exit('No direct script access allowed');
}

class Info_pegawai_pensiun extends MY_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->helper(array('sdm_helper', 'application_helper'));
		$model = array('sdm/info_pegawai_pensiun_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
		$this->userId = $this->session->userdata('userid');
		$this->MPG_KODE_LOGIN = $this->info_pegawai_pensiun_model->getMPGFromMU($this->userId);
	}

	public function index() {
		$data = array();
		$this->render('sdm/view_info_pegawai_pensiun', $data, $this->menu, FALSE);
	}

	function loadDataPegawaiPensiun() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Parameter yang dikirim tidak valid."
		);

		if (!empty($post['periodeFilter']) || (!empty($post['tglMulaiRangePencarian']) AND !empty($post['tglSelesaiRangePencarian'])) ) {

			// GET DATA
			$data = $this->info_pegawai_pensiun_model->dbGetData($post);

			$response['status'] = TRUE;
			$response['data'] = $data->result_array();
			$response['msg'] = "";
		}

		echo json_encode($response);
	}
	public function penonaktifanPegawai()
	{
    	$kodePegawai = $this->input->post('kodePegawai');
    	$alasanPenonaktifan = '2';
    	$keteranganPenonaktifan = 'persiapan pensiun';
    	$tglMulaiPenonaktifan = $this->input->post('tglMulaiPenonaktifan');
    	$noSuratPenonaktifan = $this->input->post('noSuratPenonaktifan');

    	/*VALIDATION BY PHP*/
    	$valid_warning = '';
    	if(!$tglMulaiPenonaktifan){
			if($valid_warning==''){
				$valid_warning .='Tanggal Mulai';
			}
			else{
				$valid_warning .=', Tanggal Mulai';
			}
    	}
    	if(!$noSuratPenonaktifan){
			if($valid_warning==''){
				$valid_warning .='No Surat';
			}
			else{
				$valid_warning .=', No Surat';
			}
    	}
    	/*VALIDATION BY PHP*/

    	if($valid_warning != ''){
    		$ret = array('status'=>'0',
    					'msg'=>$valid_warning.' wajib diisi.',);
    	}
    	else{
			$isAktifPegawai = '';
	    	if($kodePegawai != ''){
	    		$isAktifPegawai = $this->info_pegawai_pensiun_model->cekStatusAktif($kodePegawai);
	    	}

	    	if(!empty($isAktifPegawai)){
	    		if($isAktifPegawai['MPG_ISAKTIF'] == '1'){
	    			$data_simpan = $_POST;
					$data_simpan['alasanPenonaktifan'] = $alasanPenonaktifan;
	    			$data_simpan['mpgKodeVerif'] = $this->MPG_KODE_LOGIN;
	    			$data_simpan['namaFileSurat'] = '';
	    			//$data_simpan['tglMulai'] = ubah_format_tanggal($_POST['tglMulai'], 'd-m-Y', )
	    			if (!empty($_FILES['fileSuratPenonaktifan']['tmp_name'])) {
	    				$dataServer = getSettingFileSharingServer('upload_surat_penonaktifan');

	    				if ($dataServer) {
							$file = $_FILES['fileSuratPenonaktifan'];
							$tmpFile = $file['tmp_name'];
							$milliseconds = round(microtime(TRUE) * 1000);
							$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));
							$env = ENVIRONMENT;
							if($env != 'production'){
								$fileName = 'demo_'.$fileName;
							}

							// put file to FTP server
							$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

							if ($putFile['status']) {
								$data_simpan['namaFileSurat'] = $fileName;
							} else {
								$ret = array('status'=>'0',
	    									'msg'=>'Terjadi kesalahan saat upload file surat. Tunggu beberapa saat, kemudian muat ulang halaman dan coba kembali.'
	    								);

								echo json_encode($ret);
								return FALSE;
							}
						} else {
							$ret = array('status'=>'0',
	    									'msg'=>'Pengaturan FTP upload file surat tidak ditemukan. Data belum disimpan!',
	    								);

							echo json_encode($ret);
							return FALSE;
						}
	    			}
	    			$action = 'create';
	    			$dataNonAktif = $this->info_pegawai_pensiun_model->getDataNonAktifByMPG($kodePegawai);
	    			if($dataNonAktif){
	    				$action = 'update';
	    			}

	    			$retSimpanPenonaktifan = $this->info_pegawai_pensiun_model->simpanPenonaktifan($kodePegawai, $data_simpan, $action);
	    			$ret = $retSimpanPenonaktifan;	
	    		}
	    		else{
	    			$ret = array('status'=>'0',
	    					'msg'=>'Pegawai sudah berstatus non aktif',
	    					);
	    		}
	    	}
	    	else{
	    		$ret = array('status'=>'0',
	    					'msg'=>'Pegawai tidak ditemukan. Refresh halaman dan coba lagi.',
	    				);
	    	}
	    }

    	echo json_encode($ret);
	}
	public function loadDataNonAktif()
	{
		$kodePegawai = $this->input->post('kodePegawai');
		$dataTransNonAktif = $this->info_pegawai_pensiun_model->getTransNonAktifByMPG($kodePegawai);
		if($dataTransNonAktif){
			$ret = array('status' => TRUE,
							'msg'=>'Berhasil',
							'dataForm'=>$dataTransNonAktif );
		}
		else{
			$ret = array('status' => FALSE,
				'msg'=>'Terjadi kesalahan. Data tidak ditemukan. Mohon muat ulang halaman.',
				'dataForm'=>'' );
		}
		echo json_encode($ret);
	}
	public function viewFilePensiun()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Belum ada file persiapan pensiun diunggah untuk pegawai ini.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();
		if (!empty($post['id']) && $post['id'] != 'null') {
			$filePensiun = $this->info_pegawai_pensiun_model->getFilePensiunById($post['id']);
			if ($filePensiun) {
				$mediaType = getMediaType($filePensiun);
				$response['mediaType'] = $mediaType;
				$content = @getContentFileServer('upload_surat_penonaktifan', $filePensiun, 'Content-Type: '. $mediaType);
				if(!$content) {
					$response['msg'] = 'File tidak ditemukan.';
					echo $response['msg'];
				}
			}
			else{
				echo $response['msg'];
			} 
		}
		else{
			echo $response['msg'];
		}

	}
}

/*
 * End of file laporan_ringkas_kehadiran.php
 * Location: /application/modules/sdm/controllers
 */