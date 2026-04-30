<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Ubah_data_pegawai extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('all_registrasi_helper', 'sdm_helper'));
		$model = array('menu_model', 'sdm/ubah_data_pegawai_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index($mpg_kode='') {
		$data['username'] = $this->session->userdata('username');
		$this->menu['active'] = 3;
		$data['loginAsSdmAdmin'] = $this->session->userdata('usergroupid') == GROUP_SUPERVISOR_SDM? '1': '0';
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin')? '1': '0';
		$data['kode_pegawai'] = $mpg_kode;
		$this->render('sdm/view_ubah_data_pegawai', $data, $this->menu, FALSE);
	}

	public function handkey($hkey='') {
		if (!$hkey) {
			die('Parameter Handkey harus diisi!');
		}
		$this->load->model('mst_pegawai_model');
		$data['username'] = $this->session->userdata('username');
		$this->menu['active'] = 3;
		$data['loginAsSdmAdmin'] = $this->session->userdata('usergroupid') == GROUP_SUPERVISOR_SDM? '1': '0';
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin')? '1': '0';
		$data['kode_pegawai'] = $this->mst_pegawai_model->getKodePegawaiByHandkey($hkey);
		$this->render('sdm/view_ubah_data_pegawai', $data, $this->menu, FALSE);
	}

	public function save() {

		$dataPegawaiPost = $_POST;
		$kodePegawai = $dataPegawaiPost['kodePegawai'];
		$retval = array(
						"kodePegawai"=>$kodePegawai,
						'save' => FALSE,
						'msg' => 'Tidak berhasil simpan.');



		$dataPegawaiFiles = $_FILES;
		$filefoto = null;
		$fileParaf = null;
		$filePemberkasan = null;
		$flagFilePemberkasan = true;
		
		if (!empty($_FILES['foto']['tmp_name'])) {
			list($image_width,$image_height) = getimagesize($dataPegawaiFiles['foto']['tmp_name']);
			$image_orientation = $image_width / $image_height > 1 ? 'landscape' : 'portrait';
			//resize
			$config['image_library'] = 'gd2';
			$config['source_image']	= $dataPegawaiFiles['foto']['tmp_name'];
			$config['create_thumb'] = FALSE;
			$config['maintain_ratio'] = TRUE;
			$config['max_width']	= FOTO_WIDTH;
			$config['max_height']	= FOTO_HEIGHT;

			if ($image_orientation == 'portrait') {
				$config['width'] = $config['max_width'];
				$config['height'] = $image_height;
			} else {
				$config['width'] = $image_width;
				$config['height'] = $config['max_height'];
			}
			$this->load->library('image_lib', $config); 

			$this->image_lib->resize();
			$this->image_lib->clear();
			unset($config);

			list($image_width,$image_height) = getimagesize($dataPegawaiFiles['foto']['tmp_name']);
			$image_orientation = $image_width / $image_height > 1 ? 'landscape' : 'portrait';
			//crop
			$config['image_library'] = 'gd2';
			$config['source_image']	= $dataPegawaiFiles['foto']['tmp_name'];
			$config['create_thumb'] = FALSE;
			$config['maintain_ratio'] = FALSE;
			$config['width']	= FOTO_WIDTH;
			$config['height']	= FOTO_HEIGHT;

			if ($image_orientation == 'portrait') {
				$config['y_axis'] = (($image_height / 2) - ($config['height'] / 2));
			} else {
				$config['x_axis'] = (($image_width / 2) - ($config['width'] / 2));
			}
			$this->image_lib->initialize($config);

			$this->image_lib->crop();
			$this->image_lib->clear();
			unset($config);

			$filefoto = file_get_contents($dataPegawaiFiles['foto']['tmp_name']);
		}

		if( !empty($_FILES['filePemberkasan']['tmp_name']))
		{
			$this->load->library('upload');
			$fileupload['name'] 		= $_FILES['filePemberkasan']['name'];
			$fileupload['type'] 		= $_FILES['filePemberkasan']['type'];
			$fileupload['tmp_name'] 	= $_FILES['filePemberkasan']['tmp_name'];
			$fileupload['error'] 		= $_FILES['filePemberkasan']['error'];
			$fileupload['size'] 		= $_FILES['filePemberkasan']['size'];

			$tempUploadPath 			= FCPATH . 'uploads'.DIRECTORY_SEPARATOR.'pemberkasan_pegawai';
			$config['upload_path'] 		= $tempUploadPath;
			$config['allowed_types'] 	= 'gif|jpg|jpeg|JPG|JPEG|png|pdf|xlsx|xls|doc|docx|ppt|pptx';
			$config['max_size'] 		= 51200;
			$config['overwrite'] 		= TRUE;

			$_FILES['userFiles']['name'] 		= $_FILES['filePemberkasan']['name'];
			$_FILES['userFiles']['type'] 		= $_FILES['filePemberkasan']['type'];
			$_FILES['userFiles']['tmp_name'] 	= $_FILES['filePemberkasan']['tmp_name'];
			$_FILES['userFiles']['error'] 		= $_FILES['filePemberkasan']['error'];
			$_FILES['userFiles']['size'] 		= $_FILES['filePemberkasan']['size'];

			$fileinfo 				= pathinfo($fileupload['name']);
			$extension 				= $fileinfo['extension'];
			$newFileName 			=  "pemberkasan_" . date('YmdHis') . "_" . uniqid() . "." . $extension;
			$config['file_name'] 	= $newFileName;
			$this->upload->initialize($config);
			if ($this->upload->do_upload('userFiles')) 
			{
				$filedata = $this->upload->data();

				$filename 		= $filedata['file_name'];
				$pathfilename 	= $filedata['full_path'];

				$dataServer = getSettingFileSharingServer('upload_pemberkasan_pegawai');
				$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $filename, $pathfilename, TRUE, FALSE, FALSE);

				if($putFile['status'] ){
					$filePemberkasan = $filename;

				}else{
					$retval['msg'] =  'Gagal memindah file ke FTP file sharing.';
					$flagFilePemberkasan = false;
				}
			}
			else
			{
				$retval['msg'] =  'Tambah pegawai dan upload file gagal, dengan pesan error : '.$this->upload->display_errors();
				$flagFilePemberkasan = false;
			}
		}

		if($flagFilePemberkasan){

			if (!empty($dataPegawaiPost['base64ImageDataTtd'])) {
				$fileTtd = $this->base64ToFile($dataPegawaiPost['base64ImageDataTtd'],'ttd');
			}
			
			if (!empty($dataPegawaiPost['base64ImageDataParaf'])) {
				$fileParaf = $this->base64ToFile($dataPegawaiPost['base64ImageDataParaf'],'paraf');
			}
			
			$getPegawaiDb = $this->ubah_data_pegawai_model->getDataPegawaiByKodePegawai($kodePegawai);

			$dataPegawaiDb = array();
			if ($getPegawaiDb->num_rows() > 0) {
				$dataPegawaiDb = $this->arrDetailPegawai($getPegawaiDb->row());
			}

			$dataUbah = array_diff_assoc($dataPegawaiPost, $dataPegawaiDb);

			if (!empty($filefoto)) {
				$dataUbah['fileFoto'] = $filefoto;
			}
			
			if (!empty($fileTtd)) {
				$dataUbah['fileTtd'] = $fileTtd;
			}
			
			if (!empty($fileParaf)) {
				$dataUbah['fileParaf'] = $fileParaf;
			}
			if(!empty($filePemberkasan)){
				$dataUbah['filePemberkasan'] = $filePemberkasan;
			}

			$retval = $this->ubah_data_pegawai_model->updateDataPegawai($kodePegawai, $dataUbah, $dataPegawaiDb);
			$retval['kodePegawai'] = $kodePegawai;
		}
		echo json_encode($retval);
	}

	public function loadDataPegawai() {
		$statusKepegawaian = $_POST['filterStatusKepegawaian'];

		$pegawai = $this->ubah_data_pegawai_model->getDataPegawai($statusKepegawaian);
		$arrData = $this->arrDataPegawai($pegawai);
		$retval = array(
			'dataPegawai' => $arrData
		);
		echo json_encode($retval);
	}

	function arrDataPegawai($pegawai) {
		$arrData = array();
		if ($pegawai->num_rows() > 0) {
			foreach ($pegawai->result() as $row) {
				$arrData[] = array(
					'kodePegawai' => $row->MPG_KODE,
					'nip' => $row->MPG_NIP,
					'pinHandKey' => $row->MPG_HANDKEY,
					'nama' => strtoupper($row->MPG_NAMA),
					'tempatLahir' => $row->MPG_TMP_LAHIR,
					'tanggalLahirUmur' => !empty($row->MPG_TGL_LAHIR) ? $row->MPG_TGL_LAHIR . ' / ' . $row->YEAR . ' TH ' : '',
					'alamat' => strtoupper($row->MPG_ALAMAT)
				);
			}
		}

		return $arrData;
	}

	function searchDataPegawai() {
		if (!empty($_POST['filter'])) {
			$filter = $_POST['filter'];
			$nip = $_POST['nip'];
			$nama = $_POST['nama'];
			$handkey = $_POST['handKey'];

			$pegawai = $this->ubah_data_pegawai_model->searchDataPegawaiByParams($filter, $nip, $nama, $handkey);
			$arrData = $this->arrDataPegawai($pegawai);
			$retval = array(
				'dataPegawai' => $arrData
			);
			echo json_encode($retval);
		}
	}

	function loadDataPegawaiByKodePegawai() {
		if (!empty($_POST['kodePegawai'])) {
			$kodePegawai = $_POST['kodePegawai'];

			$pegawai = $this->ubah_data_pegawai_model->getDataPegawaiByKodePegawai($kodePegawai);
			$arrData = array();
			if ($pegawai->num_rows() > 0) {
				$row = $pegawai->row();
				$arrData = $this->arrDetailPegawai($row);
			}
			echo json_encode($arrData);
		}
	}

	function loadFotoPegawaiByKodePegawai($kodePegawai=null) {
		header("Content-type: image/jpg");
		$default = base_url('assets/img/foto_default.jpg');
		if (!empty($_POST['kodePegawai'])) {
			$kodePegawai = $_POST['kodePegawai'];
		}
		if (!empty($kodePegawai)) {
			$pegawai = $this->ubah_data_pegawai_model->getDataPegawaiByKodePegawai($kodePegawai);
			
			if ($pegawai->num_rows() > 0) {
				$row = $pegawai->row();
				$imageLob = $row->MPG_FOTO->load();
				// echo imagepng(imagecreatefromstring($imageLob));
				echo imagejpeg(imagecreatefromstring($imageLob));
				// echo $imageLob;
			} else {
				echo file_get_contents($default);
			}
		} else {
			echo file_get_contents($default);
		}
		
	}

	function loadFotoPegawaiByKodePegawai2($kodePegawai=null) {
		header("Content-type: image/jpg");
		$default = base_url('assets/img/foto_default.jpg');
		if (!empty($_POST['kodePegawai'])) {
			$kodePegawai = $_POST['kodePegawai'];
		}
		if (!empty($kodePegawai)) {
			$pegawai = $this->ubah_data_pegawai_model->getDataPegawaiByKodePegawai($kodePegawai);
			
			if ($pegawai->num_rows() > 0) {
				$row = $pegawai->row();
				$imageLob = $row->MPG_FOTO_2->load();
				// echo imagepng(imagecreatefromstring($imageLob));
				echo imagejpeg(imagecreatefromstring($imageLob));
				// echo $imageLob;
			} else {
				echo file_get_contents($default);
			}
		} else {
			echo file_get_contents($default);
		}
		
	}

	function loadParafByKodePegawai($kodePegawai=null) {
		header("Content-type: image/png");
		if (!empty($_POST['kodePegawai'])) {
			$kodePegawai = $_POST['kodePegawai'];
		}
		if (!empty($kodePegawai)) {
			$pegawai = $this->ubah_data_pegawai_model->getDataPegawaiByKodePegawai($kodePegawai);
			
			if ($pegawai->num_rows() > 0) {
				$row = $pegawai->row();
				$imageLob = $row->MPG_PARAF->load();
				echo $imageLob;
				// echo imagepng(imagecreatefromstring($imageLob));
				// echo imagejpeg(imagecreatefromstring($imageLob));
				// echo $imageLob;
			} else {
				echo '';
			}
		} else {
			echo '';
		}
		
	}

	function arrDetailPegawai($row) {
		$arrData = array();

		if (!empty($row)) {
			$arrData = array(
				'kodePegawai' => $row->MPG_KODE,
				'nip' => $row->MPG_NIP,
				'handKey' => $row->MPG_HANDKEY,
				'jenisTenaga' => $row->MPG_TIPE_PEGAWAI,
				'jenisFasilitasPegawai' => $row->REF_JENIS_PEGAWAI_RJPG_KODE,
				'smfPegawai' => $row->MST_SMF_MSMF_KODE,
				'subSmfPegawai' => $row->MST_SUB_SMF_MSSMF_KODE,
				'statusPegawai' => $row->REF_STATUS_PEG_RSPG_KODE,
				'noKtp' => $row->MPG_NOKTP,
				'noAsuransiKesehatan' => $row->MPG_NOASKES,
				'noNpwp' => $row->MPG_NO_NPWP,
				'namaLengkap' => $row->MPG_NAMA,
				'namaPanggilan' => $row->MPG_NICK,
				'inisial' => $row->MPG_INISIAL,
				'gelarDepan' => $row->MPG_GELAR_DEPAN,
				'gelarBelakang' => $row->MPG_GELAR_BELAKANG,
				'tempatLahir' => $row->MPG_TMP_LAHIR,
				'tanggalLahir' => $row->MPG_TGL_LAHIR,
				'jenisKelamin' => $row->MPG_JK,
				'agama' => $row->REF_AGAMA_RAG_KODE,
				'golonganDarah' => $row->REF_GOLDAR_RGD_KODE,
				'statusPerkawinan' => $row->REF_MARITAL_RMA_KODE,
				'hobi' => $row->MPG_HOBI,
				'isWna' => $row->MPS_IS_WNA,
				'negara' => $row->REF_NEGARA_RNE_KODE,
				'alamatSekarang' => $row->MPG_ALAMAT,
				'kodePos' => $row->MPG_KODEPOS,
				'rt' => $row->MPG_RT,
				'rw' => $row->MPG_RW,
				'propinsi' => $row->REF_PROPINSI_RPR_KODE,
				'kabupaten' => $row->REF_KOTAKAB_RKO_KODE,
				'kecamatan' => $row->REF_KECAMATAN_RKC_KODE,
				'kelurahan' => $row->REF_KELURAHAN_RKL_KODE,
				'noTelp' => $row->MPG_NO_TELP,
				'noHp' => $row->MPG_HP,
				'noHp2' => $row->MPG_HP2,
				'email' => $row->MPG_EMAIL,
				'tinggiBadan' => $row->MPG_TINGGI,
				'beratBadan' => $row->MPG_BERAT,
				'bentukRambut' => $row->REF_BENTUK_RBT_RBR_KODE,
				'bentukMuka' => $row->REF_BENTUK_MUKA_RBM_KODE,
				'warnaKulit' => $row->REF_WARNA_KULIT_RWK_KODE,
				'ciriKhusus' => $row->MPG_CIRI_KHUSUS,
				'cacatTubuh' => $row->MPG_CACAT_TUBUH,
				'keterangan' => $row->MPG_KETERANGAN,
				'isAktif' => $row->MPG_ISAKTIF,
				'isMeninggal' => $row->MPG_IS_MENINGGAL,
				'namaKartuPegawai' => $row->MPG_NAMA_KARTU,
			);
		}

		return $arrData;
	}

	function loadRiwayatDataPegawai() {
		$response = array(
			'status' => FALSE,
			'data' => array()
		);

		if (!empty($_POST['kodePegawai'])) {
			$kodePegawai = $_POST['kodePegawai'];

			$dataRiwayat = $this->ubah_data_pegawai_model->getRiwayatDataPegawai($kodePegawai);

			if ($dataRiwayat->num_rows() > 0) {

				$response['status'] = TRUE;
				$response['data'] = $dataRiwayat->result_array();
			}
		}

		echo json_encode($response);
	}

	function loadRiwayatDataPegawaiDetail() {
		$response = array(
			'status' => FALSE,
			'data' => array()
		);

		if (!empty($_POST['riwayatKode'])) {
			$riwayatKode = $_POST['riwayatKode'];

			$dataRiwayatDetail = $this->ubah_data_pegawai_model->getRiwayatDataPegawaiDetail($riwayatKode);

			if ($dataRiwayatDetail->num_rows() > 0) {

				$this->load->model('registrasi/ubah_data_sosial_model');
				foreach ($dataRiwayatDetail->result() as $row) {
					$oldAlias = $this->ubah_data_sosial_model->getAlias('MST_PEGAWAI', $row->THPPEG_FIELD, $row->THPPEG_OLD_VALUE);
					$newAlias = $this->ubah_data_sosial_model->getAlias('MST_PEGAWAI', $row->THPPEG_FIELD, $row->THPPEG_NEW_VALUE);

					$oldValue = !empty($row->THPPEG_OLD_VALUE) ? $row->THPPEG_OLD_VALUE : '-';
					$newValue = !empty($row->THPPEG_NEW_VALUE) ? $row->THPPEG_NEW_VALUE : '-';

					$re_data[] = array('FIELD' => !empty($oldAlias['label']) ? $oldAlias['label'] : $row->THPPEG_FIELD,
						'DATA_LAMA' => !empty($oldAlias['value']) ? $oldAlias['value'] : $oldValue,
						'DATA_BARU' => !empty($newAlias['value']) ? $newAlias['value'] : $newValue);
				}

				$response['status'] = TRUE;
				$response['data'] = $re_data;
			}
		}

		echo json_encode($response);
	}
	
	function existSmf() {
		$response['status'] = FALSE;
		$response['msg'] = "Ubah data smf dapat dilakukan melalui aplikasi penempatan pegawai ". anchor('sdm/trans_penugasan_pegawai','<b>Tab SK SIP Dokter >></b>', 'target="_blank"');
		if(!empty($_POST['kodePegawai'])) {
			$kodePegawai = $_POST['kodePegawai'];
			
			$this->load->model('trans_penugasan_pegawai_model');
			$data = $this->trans_penugasan_pegawai_model->getDataHistorySipDokter($kodePegawai);
			
			if($data->num_rows() > 0) {
				$response['status'] = TRUE;
			}
		}
		
		echo json_encode($response);
	}
	
	function base64ToFile($base64ImageData, $imagetype='paraf') {
		// "data:image/png;base64,[the encoded data]";
		
		list($type, $data) = explode(';', $base64ImageData);
		list(, $data)      = explode(',', $data);
		list(, $ext) = explode('/', $type);
		
		$data = base64_decode($data);
		$fileName = 'tmp'.$imagetype.'_' . round(microtime(TRUE)) * 1000;
		$fileName .= '.' . $ext;
		// $uploadTmpDir = ini_get('upload_tmp_dir');
		$uploadTmpDir = FCPATH.'assets/tmp';
		
		$tmpPath = $uploadTmpDir . DIRECTORY_SEPARATOR . $fileName;
		
		file_put_contents($tmpPath, $data);
		$content = file_get_contents($tmpPath);
		unlink($tmpPath);
		
		return $content;
	}

}

/*
 * End of file ubah_data_pegawai.php
 * Location: /application/modules/sdm/controllers
 */