<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_penugasan_pegawai extends MY_Controller {

	private $kodeDokterKonsulenJenisKetenagakerjaan;

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('sdm_helper', 'all_registrasi_helper')); // all_registrasi_helper: untuk mengambil fungsi showDropdownAgama
		$model = array('menu_model', 'sdm/trans_penugasan_pegawai_model', 'sdm/trans_status_shift_absensi_model', 'sdm/laporan_data_pegawai_model','sdm/trans_input_telaah_pemeriksaan_pegawai_model','pelayanan/global_pelayanan_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
		$this->user = $this->session->userdata('userid') ;
		$this->MPG_KODE_LOGIN = $this->trans_penugasan_pegawai_model->getMPGFromMU($this->user);
		$this->kodeDokterKonsulenJenisKetenagakerjaan = '23';
		$this->data['forbiddenChar'] = array("(", ")", ",", ".", "/");
	}

	public function index() {
		$data['loginAsSdmAdmin'] = !empty(array_intersect($this->session->userdata('usergrouplist'), array(GROUP_SUPERVISOR_SDM)))? '1': '0';
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin')? '1': '0';
		$data['username'] = $this->session->userdata('username');
		$dataPegawai = $this->trans_status_shift_absensi_model->getAllPegawai();
		$optionPegawai = $this->getArrOptionPegawai($dataPegawai);
		$data['dataDropdownPegawai'] = json_encode($optionPegawai);
		$dataKonsultan = $this->trans_penugasan_pegawai_model->getAllKonsultan();
		$optionKonsultan = $this->getArrOptionKonsultan($dataKonsultan);
		$data['dataJenisJabatanJabFung'] = $this->getJenisJabatanJabFung('array');
		$data['dataDropdownMstBidangPelatihan'] = getMstBidangPelatihanTreeHelper();
		$data['left_menu'] = $this->getLeftMenuByUserGroup();
		foreach ($data['left_menu'] as $key => $value) {
			$expKODE_AKSES_UNIT = explode('|', $value['KODE_AKSES_UNIT']);
			$expGROUPUNIT = explode('#', $this->session->userdata('unit_satker_user'));
			$data[$value['NAMA_TAB']] = true;
			/*Jika administrator apapun yang terjadi tetep true*/

			$this->load->model("sdm/trans_sinkronisasi_presensi_model");
			$chkPegawaiOutsource = $this->trans_sinkronisasi_presensi_model->dbCheckIsPegawaiOutsource();
			if($value['KODE_AKSES_UNIT'] != '' AND $data['loginAsSuperAdmin'] != '1'){
				foreach ($expKODE_AKSES_UNIT as $key_akses_unit => $value_akses_unit) {
					if(in_array($value_akses_unit, $expGROUPUNIT) OR ($chkPegawaiOutsource['status'] == TRUE)){
						$data[$value['NAMA_TAB']] = true;
						break;
					}
					else{
						$data[$value['NAMA_TAB']] = false;
					}
				}
			}
		}
		$data['dataDropdownKonsultan'] = json_encode($optionKonsultan);
		$data['kodeDokterKonsulenJenisKetenagakerjaan'] = $this->kodeDokterKonsulenJenisKetenagakerjaan;
		$this->render('sdm/view_trans_penugasan_pegawai_remake', $data, $this->menu, FALSE);
	}

	public function simpanDataPelatihan()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Terjadi kesalahan saat simpan. Mohon muat ulang halaman.',
			'historyPelatihanPegawai' => array(),
	    );

	    if($this->input->post('hiddenConsType') == CONS_PELATIHAN_SURTUG){
	    	$id = $this->input->post('hiddenIdDet');
	    	if($this->input->post('requestFromSimetrisNet')){
	    		if($this->input->post('fileSertifikatPelatihan')){
	    			$fileName = $this->input->post('fileSertifikatPelatihan');
	    			$updateUploadFilePelatihan = $this->trans_penugasan_pegawai_model->updateUploadFilePelatihan($id, $fileName);
	    					
	    			if($updateUploadFilePelatihan ){
	    				$_POST['isFromLocal'] = TRUE;
	    				$dataPelatihan = $this->loadDataPelatihan();
	    				$response = array(
							'status' => TRUE,
							'msg' => 'Berhasil simpan.',
							'historyPelatihanPegawai' => $dataPelatihan['data'],
					    );
	    			}
	    		}
	    	}
	    	else{
	    		if (!empty($_FILES['fileSertifikatPelatihan']['tmp_name'])) {
					$dataServer = getSettingFileSharingServer('upload_ijazah_pelatihan');
	                if ($dataServer) {
	                    $file = $_FILES['fileSertifikatPelatihan'];
						$tmpFile = $file['tmp_name'];
	                    $milliseconds = round(microtime(TRUE) * 1000);
	                    $fileType = $this->getFileType($file['name']);
	                    $namaBaru = str_replace($this->data['forbiddenChar'], "", strtolower($file['name']));
	                    $fileName = $milliseconds . '_' . str_replace(" ", "_", $namaBaru) . '.' . $fileType;

	                    $putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);
	                    if ($putFile['status']) {
	                    	
	                        $updateUploadFilePelatihan = $this->trans_penugasan_pegawai_model->updateUploadFilePelatihan($id, $fileName);
	                        if($updateUploadFilePelatihan){
	                        	$_POST['isFromLocal'] = TRUE;
	                        	$dataPelatihan = $this->loadDataPelatihan();

	                        	$response['status'] = TRUE;
	                        	$response['msg'] = 'File '.CONS_PELATIHAN_SURTUG.' berhasil disimpan.';
	                        	$response['historyPelatihanPegawai'] = $dataPelatihan['data'];
	                        }
	                        else{
	                        	$response['msg'] = 'Gagal saat menyimpan nama file ke database. Mohon coba kembali.';
	                        }
	                    } else {
	                        $response['msg'] = $putFile['message'];

	                        echo json_encode($response);
	                        return FALSE;
	                    }
	                } else {
	                    $response['msg'] = 'Pengaturan FTP tidak ditemukan. File belum disimpan!';

	                    echo json_encode($response);
	                    return FALSE;
	                }
				}else{
					$response = array(
						'status' => FALSE, 
						'msg' => 'Untuk type '.CONS_PELATIHAN_SURTUG.' update hanya digunakan untuk upload file, sehingga mohon lengkapi file upload.',
						'historyPelatihanPegawai' => array(),
				    );
				}
	    	}
	    }
	    elseif($this->input->post('hiddenConsType') == CONS_PELATIHAN_NON_RS OR ($this->input->post('idTransPelatihan') == '' AND $this->input->post('hiddenConsType') == '')){

			$post = $this->input->post();
			$post['TPNP_ISVERIF_DATA_SDM'] = FALSE;
			$post['TPNP_KET_VERIF'] = FALSE;
			$post['TPNP_TGL_VERIF_DATA'] = FALSE;
			$post['TPNP_USER_VERIF_DATE'] = FALSE;
			if(isset($post['link'])){
				$post['fileSertifikatPelatihan'] = '';
				$post['userId'] = $this->user;

				// lakukan autoverif jika bukan dari simetrisnet
				if(empty($post['requestFromSimetrisNet'])) {
					$link = $post['link'];
					$arr_kode_unit = explode('#', $this->session->userdata('unit_satker_user'));
					$is_auto_verif = $this->isAutoVerif($link, $arr_kode_unit);

					if($is_auto_verif AND $post['idTransPelatihan'] == ''){
						$post['TPNP_ISVERIF_DATA_SDM'] = '1';
						$post['TPNP_KET_VERIF'] = 'auto verif';
						$post['TPNP_TGL_VERIF_DATA'] = 'SYSDATE';
						$post['TPNP_USER_VERIF_DATE'] = $post['userId'];
					}
				}

				if (!empty($_FILES['fileSertifikatPelatihan']['tmp_name'])) {
					$dataServer = getSettingFileSharingServer('upload_pelatihan_non_rs_pegawai');

					if ($dataServer) {
						$file = $_FILES['fileSertifikatPelatihan'];
						$tmpFile = $file['tmp_name'];
						$milliseconds = round(microtime(TRUE) * 1000);
						$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));

						// put file to FTP server
						$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

						if ($putFile['status']) {
							$post['fileSertifikatPelatihan'] = $fileName;
						} else {
							$response['msg'] = $putFile['message'];

							echo json_encode($response);
							return FALSE;
						}
					} else {
						$response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';

						echo json_encode($response);
						return FALSE;
					}
				}
			}

			$insert = $this->trans_penugasan_pegawai_model->dbSimpanDataPelatihan($post);
			if($insert){
				$_POST['isFromLocal'] = TRUE;
				$dataPelatihan = $this->loadDataPelatihan();
				$response = array(
					'status' => TRUE,
					'msg' => 'Berhasil Input Data Pelatihan',
					'historyPelatihanPegawai' => $dataPelatihan['data'],
			    );
			}
			else{
				$response = array(
					'status' => $insert,
					'msg' => 'Gagal Saat Input Data Pelatihan',
					'historyPelatihanPegawai' => array(),
			    );
			}

	    }
	    else{
	    	$response = array(
					'status' => FALSE,
					'msg' => 'Constanta jenis pelatihan (surtug, pelatihan, pelatihan luar rs) tidak ditemukan. Mohon muat ulang halaman dan coba kembali.',
					'historyPelatihanPegawai' => array(),
			    );
	    }

		

		echo json_encode($response);
		
	}

	public function loadDataPelatihan()
	{
		$isFromLocal = $this->input->post('isFromLocal');
		$post = $this->input->post();
		$getData = $this->trans_penugasan_pegawai_model->loadDataPelatihan($post);
		$response = $getData;
		//var_dump($isFromLocal); die();
		if($isFromLocal){
			return $response;
		}
		else{
			echo json_encode($response);
		}
	}

	public function getDataPelatihanById()
	{
	 	$post = $this->input->post();
		$getData = $this->trans_penugasan_pegawai_model->getDataPelatihanById($post);
		$response = $getData;
		$isFromLocal = $this->input->post('isFromLocal');
		if($isFromLocal){
			return $response;
		}
		else{
			echo json_encode($response);
		}
	}

	function updateFileHasilPelatihan(){
		$post['transId'] = $this->input->post("transId");
		$post['transIdDet'] = $this->input->post("transIdDet");
		$post['tipe'] = $this->input->post("tipe");
		$post['file_name'] = $this->input->post("file_name");

		$response = array(
			'status'=>FALSE,
			'msg'=>'Gagal Upload. Terjadi Kesalahan saat proses ubah data.'
		);
		
		$flag_valid = TRUE;
		if ($post['tipe'] == CONS_PELATIHAN_SURTUG){
			if(!$post['transIdDet']){
				$response['msg'] = 'GAGAL SIMPAN. Data detail dokumen tidak ditemukan.';
				$flag_valid = FALSE;
			}
		}

		if($flag_valid){
			$update = $this->trans_penugasan_pegawai_model->updateFileHasilPelatihan($post);
			if($update){
				$response['status'] = TRUE;
				$response['msg'] = 'Berhasil Upload File Hasil.';
			}
			else{
				$response['msg'] = 'GAGAL SIMPAN. Terjadi kegagalan pada sistem saat mengubah data file hasil.';
			}
		}

		$isFromLocal = $this->input->post('isFromLocal');
		if($isFromLocal){
			return $response;
		}
		else{
			echo json_encode($response);
		}
	}

	public function previewFilePelatihan() {
	    $response = array(
		'status' => FALSE,
		'msg' => 'Parameter yang dikirim tidak valid.',
		'mediaType' => '',
	    );
	    $params = $this->input->get();

	    //initiation POST global for $this->getDataPelatihanById()
	    $_POST['isFromLocal'] = TRUE;
	    $_POST['transId'] = $params['transId'];
		$_POST['transIdDet'] = $params['transIdDet'];
		$_POST['tipe'] = $params['tipe'];

	    if (!empty($params['transId']) && !empty($params['tipe'])) {
			$data = $this->getDataPelatihanById();
		    if ($data) {
				if (!empty($data['fileSertifikat'])) {
				    $namaFile = $data['fileSertifikat'];
				    $mediaType = getMediaType($namaFile);
				    $response['mediaType'] = $mediaType;
				    
				    $tipe = $params['tipe']; // // accept: 1.surtug, 2.pelatihan, 3.eksternal (refer to fn dbGetDataStrPegawaiById column constType)
				    if($tipe == CONS_PELATIHAN_SURTUG) {
					$namaSettingFileServer = 'upload_ijazah_pelatihan';
					
				    } else if($tipe == CONS_PELATIHAN_DIKLIT) {
					$namaSettingFileServer = 'upload_dokumen_peserta_diklat';
					// upload_dokumen_diklat
					// upload_dokumen_peserta_diklat
				    } else if($tipe == CONS_PELATIHAN_NON_RS) {
					$namaSettingFileServer = 'upload_pelatihan_non_rs_pegawai';
					
				    } else {
					$namaSettingFileServer = '';
				    }

				    $content = @getContentFileServer($namaSettingFileServer, $namaFile, 'Content-Type: '. $mediaType);
				    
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
			
	    }
	}

	public function verifDataPelatihanPegawai()
	{
		$post['transId'] = $this->input->post('transId');
		$post['transIdDet'] = $this->input->post('transIdDet');
		$post['tipe'] = $this->input->post('tipe');
		$post['verif'] = $this->input->post('verif');
		$post['ketVerifPelatihan'] = $this->input->post('ketVerifPelatihan');
		$post['kodePegawai'] = $this->input->post('kodePegawai');
		$post['inputStatusPelatihanPegawai'] = $this->input->post('inputStatusPelatihanPegawai');
		$post['userId'] = $this->user;

		$verif = $this->trans_penugasan_pegawai_model->dbVerifDataPelatihanPegawai($post);

		$_POST['isFromLocal'] = TRUE;
		$dataPelatihan = $this->loadDataPelatihan();
		$verif['historyPelatihanPegawai'] = $dataPelatihan['data'];

		echo json_encode($verif);
	}

	public function hapusDataPelatihan()
	{	
		$transId = $this->input->post('transId');
		$kodePegawai = $this->input->post('kodePegawai');
		$tipe = $this->input->post('tipe');
		
		$userVerif = $this->user;
		if($transId && $kodePegawai) {
			$prosesHapus = $this->trans_penugasan_pegawai_model->dbHapusPelatihan($tipe, $transId, $kodePegawai);
			if($prosesHapus['status']){
				$_POST['isFromLocal'] = TRUE;
				$dataPelatihan = $this->loadDataPelatihan();
				$response = array(
					'status'=> TRUE,
					'historyPelatihanPegawai'=>$dataPelatihan['data'],
					'msg' => $prosesHapus['msg'],
				);

				$this->log_activity('hapus pelatihan pegawai', '', $userVerif, 'modul sdm: trans_penugasan_pegawai', 'sdm', $_SERVER['REMOTE_ADDR'], '1');
			}
			else{
				$response = $prosesHapus;
			}

		}
		else{
			$response = array(
				'status'=> FALSE,
				'historyPelatihanPegawai'=>array(),
				'msg' => 'Parameter tidak valid.',
			); 
		}

		echo json_encode($response);
	}

	public function isAutoVerifSDMAjax()
	{
		$link = $this->input->post('link');
		$arr_kode_unit = explode('#', $this->session->userdata('unit_satker_user'));
		$x = $this->isAutoVerif($link, $arr_kode_unit);
		$return = array('status'=>$x);
		echo json_encode($return);
	}

	public function isAutoVerif($link, $arr_kode_unit)
	{
		$unit_auto_verif = $this->trans_penugasan_pegawai_model->getUnitAutoVerif($link);
		$is_auto_verif = FALSE;
		if($unit_auto_verif){
			$arr_unit_auto_verif = explode('|', $unit_auto_verif);
			foreach ($arr_kode_unit as $value) {
				$foundAutoVerif = in_array($value, $arr_unit_auto_verif);
				if($foundAutoVerif){
					$is_auto_verif = TRUE;
					break;
				}	
			}
		}
		return $is_auto_verif;
	}

	// $returnType : json, array
	public function getJenisJabatanJabFung($returnType = 'json')
	{
		$opt = array(
				array('id'=>'JFU',
						'text'=>'Jabatan Fungsional'),
				array('id'=>'JFP',
						'text'=>'Jabatan Pelaksana'),
				array('id'=>'JRS',
						'text'=>'Jabatan RS')
			);
		if($returnType == 'json'){
			echo json_encode($opt);
		}
		elseif($returnType == 'array'){
			return $opt;
		}
		
	}

	public function setLeftMenu()
	{
			$tipePegawai = $this->input->post('tipePegawai');
			$REF_JNS_TNGKRJ_RJKTK_KODE = $this->input->post('REF_JNS_TNGKRJ_RJKTK_KODE');
			//$getPrivil = $this->trans_penugasan_pegawai_model->getPrivillegesByTipePegawai($tipePegawai, $REF_JNS_TNGKRJ_RJKTK_KODE);
			$getPrivil = $this->getLeftMenuByUserGroup($tipePegawai);

			foreach ($getPrivil as $key => $value) {
				echo '<li><a id="'.$value['NAMA_TAB'].'" href="#'.$value['NAMA_LINK'].'" data-toggle="tab">'.$value['NAMA'].'</a></li>';
			}

	}
	

	public function getLeftMenuByUserGroup($tipePegawai = '')
	{
		$getPrivil = $this->trans_penugasan_pegawai_model->getPrivilleges($tipePegawai);
		$group_list = $this->session->userdata('usergrouplist');
		$menu_left = array();
		foreach ($getPrivil as $key => $value) {
			$flag = false;
			$priv = $value['PRIVILLEGES'];
			$exp_priv = explode('#', $priv);
			foreach ($exp_priv as $key_exp_priv => $value_exp_priv) {
				$exp_exp_priv = explode('-', $value_exp_priv);
				$MG_ID = $exp_exp_priv['0'];
				if(in_array($MG_ID, $group_list)){
					if($value['CONFIDENTIAL'] ){
						//confidential PRIVILLIGE rule here
						$userId = $this->session->userdata('userid');
						$confidentialUser = $this->trans_penugasan_pegawai_model->getConfidentialUserBySJDPEG_ID($value['SJDPEG_ID']);
						if(in_array($userId, $confidentialUser)){
							$flag = true;
						}
						break;
					}
					else{
						$flag = true;
						break;
					}
				}
			}

			if($flag){
				array_push($menu_left, $value);
			}
		}
		return $menu_left;
	}
	public function getOptSubJenisKonsekuensi()
	{
		$kodeJenisKonsekuensi = $this->input->post('jenisKonsekuensi');
		$subJenisKonsekuensi = $this->trans_penugasan_pegawai_model->getSubJenisKonsekuensi($kodeJenisKonsekuensi);

		$return = '<option value="">...</option>';
		foreach ($subJenisKonsekuensi as $key => $value) {
			$return.='<option value='.$value['RJKONS_KODE'].' >'.$value['RJKONS_NAMA'].'</option>';
		}
		$ret = array(
			'optSubJenisKonsekuensi'=>$return
		);
		echo json_encode($ret);
	}

	public function getDropdownOptionGolonganByStatusPegawai()
	{
		$status_pegawai_kode = $this->input->post('status_pegawai_kode');
		$getData = $this->trans_penugasan_pegawai_model->getRefGolonganByStatusPegawai($status_pegawai_kode);
		$optGolongan = '';
		foreach ($getData as $key => $value) {
			$optGolongan .= '<option value="'.$value['RGPG_KODE'].'">'.$value['RGPG_NAMA'].'</option>';
		}
		$ret = array('status'=>TRUE,
					'optGolongan'=>$optGolongan,
					'msg'=>'');
		echo json_encode($ret);
	}

	public function cariDataPegawai() {
        $post = $this->input->post();
		if (!empty($post['filter'])) {
			$dataPegawai = $this->trans_penugasan_pegawai_model->getDataPegawaiByFilter($post);

			$arrDataPegawai = array();
			if ($dataPegawai->num_rows() > 0) {
				foreach ($dataPegawai->result() as $row) {
					$arrDataPegawai[] = array(
						'jenisKetenagakerjaan'=> $row->REF_JNS_TNGKRJ_RJKTK_KODE,
						'tipePegawai'=> !empty($row->MPG_TIPE_PEGAWAI) ? $row->MPG_TIPE_PEGAWAI : '-',
						'status_pegawai_kode'=> !empty($row->RJPG_KODE) ? $row->RJPG_KODE : '-',
						'status_pegawai'=> !empty($row->RJPG_NAMA) ? $row->RJPG_NAMA : '-',
						'handkey'=>$row->MPG_HANDKEY,
						'kodePegawai' => $row->MPG_KODE,
						'nip' => $row->MPG_NIP,
						'nama' => trim($row->MPG_GELAR_DEPAN . ' ' . $row->MPG_NAMA . ' ' . $row->MPG_GELAR_BELAKANG),
						'jenisKelamin' => $row->MPG_JK,
						'pangkat' => '-',
						'golongan' => !empty($row->RGPG_NAMA) ? $row->RGPG_NAMA : '-',
						'tempatLahir' => !empty($row->MPG_TMP_LAHIR) ? $row->MPG_TMP_LAHIR : '-',
						'tanggalLahir' => !empty($row->MPG_TGL_LAHIR) ? $row->MPG_TGL_LAHIR : '-',
						'umur' => !empty($row->UMUR) ? $row->UMUR : '-',
						'kodeAgama' => !empty($row->REF_AGAMA_RAG_KODE) ? $row->REF_AGAMA_RAG_KODE : '',
						'noHp' => !empty($row->MPG_HP) ? $row->MPG_HP : '-',
						'noTelp' => !empty($row->MPG_NO_TELP) ? $row->MPG_NO_TELP : '-',
						'statusAktifPegawaiKode' => $row->MPG_ISAKTIF,
						'statusAktifPegawaiText' => !empty($row->MPG_ISAKTIF) ? 'Aktif' : 'Tidak Aktif',
						'mstUnitKode'=>!empty($row->MST_UNIT_MSU_KODE) ? $row->MST_UNIT_MSU_KODE : '-',
						'mstUnitText'=>!empty($row->MSU_NAMA) ? $row->MSU_NAMA : '-',
					);
				}
			}

			$retval = array(
				'dataPegawai' => $arrDataPegawai
			);

			echo json_encode($retval);
		}
	}

	function loadFotoPegawaiByKodePegawai($kodePegawai=null) {
		header("Content-type: image/jpg");
		$default = base_url('assets/img/foto_default.jpg');
		if (!empty($_POST['kodePegawai'])) {
			$kodePegawai = $_POST['kodePegawai'];
		}
		if (!empty($kodePegawai)) {
			$pegawai = $this->trans_penugasan_pegawai_model->getDataPegawaiByKodePegawai($kodePegawai);
			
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

	function loadDataPegawaiByKodePegawaiDIP() {
		if (!empty($_POST['kodePegawai'])) {
			$kodePegawai = $_POST['kodePegawai'];

			$pegawai = $this->trans_penugasan_pegawai_model->getDataPegawaiByKodePegawai($kodePegawai);
			$arrData = array();
			if ($pegawai->num_rows() > 0) {
				$row = $pegawai->row();
				$arrData = $this->arrDetailPegawai($row);
				//masukin data rekening
				$rekening = $this->trans_penugasan_pegawai_model->getRekeningPegawaiByKodePegawai($kodePegawai);
				//var_dump($rekening); die();
				$arrRekening = array();
				$arrRekening['rekeningGaji'] = '-';
				$arrRekening['rekeningRemun'] = '-';
				$arrRekening['rekeningLp'] = '-';
				$arrRekening['rekeningTaspen'] = '-';
				foreach ($rekening as $key => $value) {
					if($arrRekening['rekeningGaji'] == '-'){
						if(substr($value['MREKPEG_JNS_REKENING'], 0,1) == '1'){
							$arrRekening['rekeningGaji'] = $value['MREKPEG_NOREK'];
						}
					}
					if($arrRekening['rekeningRemun'] == '-'){
						if(substr($value['MREKPEG_JNS_REKENING'], 2,1) == '1'){
							$arrRekening['rekeningRemun'] = $value['MREKPEG_NOREK'];
						}
					}
					if($arrRekening['rekeningLp'] == '-'){
						if(substr($value['MREKPEG_JNS_REKENING'], 4,1) == '1'){
							$arrRekening['rekeningLp'] = $value['MREKPEG_NOREK'];
						}
					}
					if($arrRekening['rekeningTaspen'] == '-'){
						if(substr($value['MREKPEG_JNS_REKENING'], 6,1) == '1'){
							$arrRekening['rekeningTaspen'] = $value['MREKPEG_NOREK'];
						}
					}

					//MASUKIN DATA UMUR JIKA MENINGGAL
					$arrData['umur_jika_meninggal'] = '';
					$data_umur_jika_meninggal = $this->trans_penugasan_pegawai_model->getUmurJikaMeninggal($kodePegawai);

					if($data_umur_jika_meninggal){
						if($data_umur_jika_meninggal['YEAR'] != ''){
							$YEAR = $data_umur_jika_meninggal['YEAR'] != ''?$data_umur_jika_meninggal['YEAR']:0;
							$MONTH = $data_umur_jika_meninggal['MONTH'] != ''?$data_umur_jika_meninggal['MONTH']:0;
							$DAY = $data_umur_jika_meninggal['DAY'] != ''?$data_umur_jika_meninggal['DAY']:0;
							
							// $arrData['umur_jika_meninggal'] = $YEAR.' th '.$MONTH.' bl '.$DAY.' hari';	
							$arrData['umur_jika_meninggal'] = $YEAR.' tahun ';	
						}
					}
				}
				$arrData = array_merge($arrData, $arrRekening);
			}
			echo json_encode($arrData);
		}
	}

	public function getSelectSubTipePegawai()
	{
		$jenis_tenaga = $this->input->post('jenis_tenaga');
		$selected = $this->input->post('selected');
		$attr = $this->input->post('attr');

		dropdownSubTipePegawai($jenis_tenaga, $selected, $attr);
	}

	public function listKewenangan()
	{
		$REF_JNS_TNGKRJ_RJKTK_KODE = $this->input->post('REF_JNS_TNGKRJ_RJKTK_KODE');
		$q = $this->input->post('q');
		$kodePegawai = $this->input->post('kodePegawai');
		$TKTK_ID = $this->input->post('TKTK_ID');
		$dataKewenangan = $this->trans_penugasan_pegawai_model->getListKewenangan($q, $kodePegawai, $TKTK_ID, $REF_JNS_TNGKRJ_RJKTK_KODE);
		if(!empty($dataKewenangan)){
			foreach ($dataKewenangan as $key => $value) {
				if($value['kodeProduk'] != ''){
					$arrProdukKode =  explode('|', $value['kodeProduk']);
					$produk_text = '';
					foreach ($arrProdukKode as $value) {
						$nama_produk = $this->trans_penugasan_pegawai_model->getMpNama($value);
						$nama_produk_kode = $nama_produk;/*$nama_produk.' ('.$value.')';*/
						if($produk_text != ''){
					 		$produk_text .= ', '.$nama_produk_kode;
						}
						else{
							$produk_text = $nama_produk_kode;	
						}
					}
					$dataKewenangan[$key]['textProduk'] = $produk_text; 
				}
			}
		}
		echo json_encode($dataKewenangan);
	}

	public function listTransKewenangan($where = array())
	{
		if(!empty($where)){
			$kodePegawai = $where['kodePegawai'];
			$idTransKetenagakerjaan = $where['idTransKetenagakerjaan'];

			$dataTransKewenangan = $this->trans_penugasan_pegawai_model->getTransKewenangan($kodePegawai, $idTransKetenagakerjaan);

			$ret = array('dataTransKewenangan'=>$dataTransKewenangan);
			return $ret;
		}
		else{
			$kodePegawai = $this->input->post('kodePegawai');
			$idTransKetenagakerjaan = $this->input->post('idTransKetenagakerjaan');

			$dataTransKewenangan = $this->trans_penugasan_pegawai_model->getTransKewenangan($kodePegawai, $idTransKetenagakerjaan);

			$ret = array('dataTransKewenangan'=>$dataTransKewenangan);
			echo json_encode($ret);
		}
	}

	public function listKewenanganSelect2Multiple()
	{
			$kodePegawai = $this->input->post('kodePegawai');
			$idTransKetenagakerjaan = $this->input->post('idTransKetenagakerjaan');

			$listKewenangan = $this->trans_penugasan_pegawai_model->listKewenanganSelect2Multiple($kodePegawai, $idTransKetenagakerjaan);

			$ret = array('listKewenangan'=>$listKewenangan);
			echo json_encode($ret);
	}

	public function simpanTransKewenanganKetenagakerjaan()
	{
		$kodePegawai = $this->input->post('kodePegawai');
		$idTransKetenagakerjaan = $this->input->post('idTransKetenagakerjaan');
		$kewenangan = $this->input->post('kewenangan');

		$ret = array('status'=>'false',
					'msg'=> 'Data post tidak lengkap, ulangi langkah dengan memuat ulang halaman. Jika masi terjadi hubungi administrator.',
					'dataTransKewenangan'=>array());
		if($kodePegawai && $idTransKetenagakerjaan){
			$updateKewenangan = $this->trans_penugasan_pegawai_model->simpanTransKewenangan($this->user, $kodePegawai, $idTransKetenagakerjaan, $kewenangan);

			$where = array('kodePegawai'=>$kodePegawai,
								'idTransKetenagakerjaan'=>$idTransKetenagakerjaan);
				$listTransKewenangan = $this->listTransKewenangan($where);

			if($updateKewenangan){
				$ret = array('status'=>'true',
					'msg'=> 'Berhasil menyimpan perubahan pengaturan kewenangan.',
					'dataTransKewenangan'=> $listTransKewenangan['dataTransKewenangan']);
			}
			else{
				$ret = array('status'=>'false',
					'msg'=> 'Terjadi kesalahan saat menyimpan pengaturan kewenangan.',
					'dataTransKewenangan'=>$listTransKewenangan['dataTransKewenangan']);
			}
		}
		echo json_encode($ret);
	}

	public function nonAktifkanTransKewenangan()
	{
		/*kode pegawai dan kode trans ketenagakerjaan, untuk memastikan data yang dihapus adalah benar.*/
		$kodePegawai = $this->input->post('kodePegawai');
		$idTransKetenagakerjaan = $this->input->post('idTransKetenagakerjaan');
		$kewenangan = $this->input->post('kewenangan');

		$ret = array('status'=>'false',
			'msg'=> 'Data post tidak lengkap, ulangi langkah dengan memuat ulang halaman. Jika masi terjadi hubungi administrator.',
			'dataTransKewenangan'=>array());
		if($kodePegawai && $idTransKetenagakerjaan && $kewenangan){
			$hapusKewenanganKetenagakeraan = $this->trans_penugasan_pegawai_model->nonAktifkanTransKewenangan($this->user, $kodePegawai, $idTransKetenagakerjaan, $kewenangan);

			$where = array('kodePegawai'=>$kodePegawai,
							'idTransKetenagakerjaan'=>$idTransKetenagakerjaan);
				$listTransKewenangan = $this->listTransKewenangan($where);
			if($hapusKewenanganKetenagakeraan){
				$ret = array('status'=>'true',
					'msg'=> 'Berhasil hapus pengaturan kewenangan.',
					'dataTransKewenangan'=> $listTransKewenangan['dataTransKewenangan']);
			}
			else{
				$ret = array('status'=>'false',
					'msg'=> 'Terjadi kesalahan saat hapus pengaturan kewenangan.',
					'dataTransKewenangan'=>$listTransKewenangan['dataTransKewenangan']);
			}
		}
		echo json_encode($ret);
	}

	function arrDetailPegawai($row) {
		$arrData = array();

		if (!empty($row)) {
			$arrData = array(
				'kodePegawai' => $row->MPG_KODE,
				'nip' => $row->MPG_NIP,
				'handKey' => $row->MPG_HANDKEY,
				'jenisTenaga' => $row->MPG_TIPE_PEGAWAI,
				'jenisKetenagakerjaan'=> $row->REF_JNS_TNGKRJ_RJKTK_KODE,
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
				'transNonaktifId' => $row->TNP_ID,
				'emailInstansiDIP' => $row->MPG_EMAIL_INSTANSI,
				'namaIbuDIP' => $row->MPG_NAMA_IBU,
				'bisaWFH' => $row->MPG_IS_ALLOW_WFH,
				'noRmDIP' => $row->MPG_NORM,
				'isKomorbid' => $row->MPG_IS_PUNYA_KOMORBID,
				'penyakitKomorbid' => $row->REF_JENIS_PENY_KOM_RJPK_KODE,
				'isVaksin' => $row->MPG_IS_VAKSIN,
				'jenisVaksin' => $row->MST_PROD_IMUNISASI_MPI_KODE,
				'tanggalVaksin' => $row->MPG_TGL_VAKSIN,
				'tanggalVaksinHepatitisB' => $row->MPG_TGL_VAKSIN_HEPATITIS_B,
				'statusSumberGaji' => $row->MPG_STATUS_PEMBERIAN_GAJI,
				'namaNpwp' =>  $row->MPG_NAMA_NPWP,
				'insertDate' => $row->MPG_INSERTDATE, 
				'userInsert' => $row->MPG_USERINSERT,
				'noKarPeg' => $row->MPG_NO_KARPEG,
				'NIDKNIDNNIUP' => $row->MPG_NO_NIDK,
				'subTipePegawai' => $row->MPG_SUB_TIPE_PEGAWAI
			);
		}

		return $arrData;
	}

	/* PENUGASAN. */

	public function loadDataHistoryPenugasan($fromLocal = false) {
		if (!empty($_POST['kodePegawai'])) {
			$kodePegawai = $_POST['kodePegawai'];

			$dataHistoryPenugasan = $this->trans_penugasan_pegawai_model->getDataHistoryPenugasan($kodePegawai);
			$retval = array(
				'dataHistoryPenugasan' => $this->arrDataHistoryPenugasan($dataHistoryPenugasan)
			);

			if($fromLocal){
				return $retval;
			}
			else{
				echo json_encode($retval);
			}
		}
	}

	public function arrDataHistoryPenugasan($data = NULL) {
		$arrDataHistoryPenugasan = array();
		if (!empty($data)) {
			$i = 0;
			$datax = $data->result_array();
			$x = count($datax);
			$k = 1;

			foreach ($data->result() as $row) {
				$editableRow = FALSE;
				if ($i == 0) {
					$editableRow = TRUE;
				}
				if($i < $x){
					$y = 0;
					if ($i==$x-1) {
						$y = $x-1;
						$tanggalAkhirPenempatan = $datax[$y]['TUP_TGL_SKAKHIR'];
					}
					elseif ($i<$x-1) {						
						$tanggalAkhirPenempatan = $datax[$i+1]['TUP_TGL_SKAKHIR'];
					}
				}
				else{
					$tanggalAkhirPenempatan = $datax[$x-1]['TUP_TGL_SKAKHIR'];
				}

				$arrDataHistoryPenugasan[] = array(
					'id' => $row->TUP_ID,
					'noSk' => $row->TUP_NO_SK,
					'tmt' => $row->TUP_TGL_SKMULAI,
					'satuanKerjaKode' => $row->MSU_KODE,
					'satuanKerjaText' => $row->MSU_NAMA,
					'tanggalDitetapkanSk' => $row->TUP_TGL_SK_DITETAPKAN,
					'tanggalAkhirPenempatan' => $tanggalAkhirPenempatan,
					'tanggalAkhirBerlaku' => $row->TUP_TGL_SKAKHIR,
					'list_jabatan_pengesah' => $row->LIST_JABATAN_PENGESAH, 
					'pejabatPenetapKode' => $row->MPG_KODE,
					'pejabatPenetapText' => trim($row->MPG_GELAR_DEPAN . ' ' . $row->MPG_NAMA . ' ' . $row->MPG_GELAR_BELAKANG),
					'jabatanKode' => $row->RJJABS_KODE,
					'jabatanText' => $row->RJJABS_NAMA,
					'statusAktif' => $row->TUP_ISAKTIF,
					'fileSkPenugasan'=>$row->TUP_FILE,
					'fileSkPenugasanLain'=>$row->TUP_FILE_DOUBLE_PENEMPATAN,
					'keteranganDoublePenugasan'=>$row->TUP_KETERANGAN,
					'statusPenugasan'=>$row->TUP_JENIS_PENUGASAN,
					'deletedRow' => FALSE,
					'newRow' => FALSE,
					'editableRow' => $editableRow
				);
				$i++;
			}
		}

		return $arrDataHistoryPenugasan;
	}

	public function cekTmtPenugasanBeririsan($params = array()) {
		$kodePegawai = $this->input->post('kodePegawai');
		$tmt = $this->input->post('tmtPenugasan');
		$tanggalAkhirBerlaku = $this->input->post('akhirBerlakuPenugasan');
		$idTrans = $this->input->post('idTransPenugasan');

		$return = array('msg'=>'Terjadi kesalahan. Mohon muat ulang halaman.',
								'status'=>false);
		if(!$tmt){
				$return['msg'] = 'TMT Harus Diisi.';
		}
		else{
			if($idTrans){
				$arrParamsCekTmt = array(
					'kodePegawai' => $kodePegawai,
					'tmt' => $tmt,
					'tanggalAkhir' => $tanggalAkhirBerlaku,
					'tupId' => $idTrans
				);
				$cek = $this->trans_penugasan_pegawai_model->cekTmtPenugasanBeririsan($arrParamsCekTmt);
				$return = array('isExist'=>$cek);
			}
			else{
				$tmtTerakhir = $this->trans_penugasan_pegawai_model->getTupTglSKMulaiTerakhir($kodePegawai);
				if($tmtTerakhir){
					$expTmt = explode('-', $tmt);
					$expTmtTerakhir = explode('-', $tmtTerakhir);
					$mdyTmt = $expTmt['2'].'-'.$expTmt['1'].'-'.$expTmt['0'];
					$mdyTmtTerakhir = $expTmtTerakhir['2'].'-'.$expTmtTerakhir['1'].'-'.$expTmtTerakhir['0'];
					$strTotimeTmt = strtotime($mdyTmt);
					$strTotimeTmtTerakhir = strtotime($mdyTmtTerakhir);

					//dibandingkan yg lebih tua antara tmt dari input dengan tmt terakhir
					if($strTotimeTmt <= $strTotimeTmtTerakhir){

						if(!$tanggalAkhirBerlaku){
							$return['msg'] = 'Untuk data lama (backdate) Kolom "Berlaku Sampai" harus diisi.';
						}
						else{
							$expTglAkhirBerlaku = explode('-', $tanggalAkhirBerlaku);
							$mdyTglAkhirBerlaku = $expTglAkhirBerlaku[2].'-'.$expTglAkhirBerlaku[1].'-'.$expTglAkhirBerlaku[0];
							$strTotimeTglAkhirBerlaku = strtotime($mdyTglAkhirBerlaku);

							if($strTotimeTglAkhirBerlaku >= $strTotimeTmtTerakhir){
								$return['msg'] = 'Kolom "Berlaku Sampai" tidak boleh lebih dari tmt terakhir. TMT terakhir '.$tmtTerakhir.'.';
							}
							else{
								$return = array('msg'=>'',
												'status'=>true);
							}
						}
					}
					else{
						$arrParamsCekTmt = array(
							'kodePegawai' => $kodePegawai,
							'tmt' => $tmt,
							'tanggalAkhir' => $tanggalAkhirBerlaku,
							'tupId' => $idTrans
						);
						$cek = $this->trans_penugasan_pegawai_model->cekTmtPenugasanBeririsan($arrParamsCekTmt);
						$return = array('isExist'=>$cek);
					}
				}
				else{
					$arrParamsCekTmt = array(
						'kodePegawai' => $kodePegawai,
						'tmt' => $tmt,
						'tanggalAkhir' => $tanggalAkhirBerlaku,
						'tupId' => $idTrans
					);

					$cek = $this->trans_penugasan_pegawai_model->cekTmtPenugasanBeririsan($arrParamsCekTmt);
					$return = array('isExist'=>$cek);	
				}
			}
		}
		echo json_encode($return);
	}

	public function simpanDataPenugasan() {
		$result = array(
			'status' => FALSE,
			'msg' => 'Silakan pilih pegawai terlebih dahulu.'
		);
		if (!empty($_POST['kodePegawai'])) {
			$kodePegawai = $_POST['kodePegawai'];
			$data = $_POST;
			$data['kodePegawai'] = $kodePegawai;

			$aksiPenugasan = $data['hiddenAksiPenugasan'];

			$cmd = array();
			$logAksi = '';

			$files = $_FILES;
			if (!empty($files['fileDokumenPenugasan']['tmp_name'])) {
				$dataServer = getSettingFileSharingServer('upload_skpenugasan');

				if ($dataServer) {
					$file = $_FILES['fileDokumenPenugasan'];
					$tmpFile = $file['tmp_name'];
					$milliseconds = round(microtime(TRUE) * 1000);
					$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));
				
					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$response['status'] = TRUE;
						$response['msg'] = 'Data dokumen dan file berhasil disimpan.';

						$data['namaFile'] = $fileName;
					} else {
						$response['msg'] = $putFile['message'];

						echo json_encode($response);
						return FALSE;
					}
				} else {
					$response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';

					echo json_encode($response);
					return FALSE;
				}
			}

			if (!empty($files['fileDokumenLainPenugasan']['tmp_name'])) {
				$dataServer = getSettingFileSharingServer('upload_skpenugasan');

				if ($dataServer) {
					$file = $_FILES['fileDokumenLainPenugasan'];
					$tmpFile = $file['tmp_name'];
					$milliseconds = round(microtime(TRUE) * 1000);
					$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));
				
					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$response['status'] = TRUE;
						$response['msg'] = 'Data dokumen dan file berhasil disimpan.';

						$data['namaFileLain'] = $fileName;
					} else {
						$response['msg'] = $putFile['message'];

						echo json_encode($response);
						return FALSE;
					}
				} else {
					$response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';

					echo json_encode($response);
					return FALSE;
				}
			}

			if ($aksiPenugasan == 'create') {
				
				$cmd = $this->trans_penugasan_pegawai_model->insertDataPenugasan($data);
				$logAksi = 'tambah';
			} else if ($aksiPenugasan == 'update') {
				$cmd = $this->trans_penugasan_pegawai_model->updateDataPenugasan($data);
				$logAksi = 'ubah';
			}

			$isSukses = $cmd['status'];

			$this->log_activity('simpan ' . $logAksi . ' penugasan pegawai', '', $this->session->userdata('username'), 'modul sdm: trans_penugasan_pegawai', 'sdm', $_SERVER['REMOTE_ADDR'], $isSukses);

			$dataHistoryPenugasan = $this->trans_penugasan_pegawai_model->getDataHistoryPenugasan($kodePegawai);
			$arrData = $this->arrDataHistoryPenugasan($dataHistoryPenugasan);

			$return = array(
				'status' => $isSukses,
				'msg' => $cmd['msg'],
				'dataHistoryPenugasan' => $arrData
			);
			echo json_encode($return);
		}
	}

	public function simpanDataUploadDokumen()
	{
		$id_jenis_file = $this->input->post('JenisFileUploadDokumen');
		$data['keterangan_file'] = $this->input->post('KeteranganFileUploadDokumen');
		
		$data['jenis_file'] = $id_jenis_file;

		$kodePegawai = $this->input->post('kodePegawai');
		$id_upload_dokumen = $this->input->post('hiddenIdUploadDokumen');

		$response['status'] = true;

		if (!empty($_FILES['FileUploadDokumen']['tmp_name'])) {
			$dataServer = getSettingFileSharingServer('upload_file_pegawai_sdm');
			if ($dataServer) {
				$file = $_FILES['FileUploadDokumen'];
				$tmpFile = $file['tmp_name'];
				
				$namaJenisFile = $this->trans_penugasan_pegawai_model->getNameJenisFileById($id_jenis_file);

				if($namaJenisFile){
					$namaJenisFile = $namaJenisFile;
				}
				else{
					$namaJenisFile = 'unknown';
				}

				/*clean for filename*/
				$filteredNamaJenisFile = str_replace($this->data['forbiddenChar'], "", $namaJenisFile);
				$namaJenisFile = $this->security->sanitize_filename($filteredNamaJenisFile);
				/*clean for filename*/

				$nipPegawai = $this->trans_penugasan_pegawai_model->getNipByMpgKode($kodePegawai);
				if($nipPegawai){
					$nipPegawai = str_replace('/', '-', $nipPegawai);
					$env = ENVIRONMENT;
					if($env != 'production'){
						$fileName = 'demo_'.$nipPegawai.'_'.$namaJenisFile.'_'.rand(0, 20).'_'.time();
					}
					else{
						$fileName = $nipPegawai.'_'.$namaJenisFile.'_'.rand(0, 20).'_'.time();	
					}
					$ext = pathinfo($_FILES['FileUploadDokumen']['name'], PATHINFO_EXTENSION);
					$fileName = $fileName.'.'.$ext;
					$newDirFtp = $dataServer['SFSSERV_FOLDER'].'/'.$nipPegawai;

					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $newDirFtp, $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$response['msg'] = 'Data dokumen dan file berhasil disimpan.';
						$data['namaFile'] = $fileName;
						$data['TUFP_LOKASI_FILE'] =$nipPegawai;
					} else {
						$response['status'] = false;
						$response['msg'] = $putFile['message'];
					}
				}
				else{
					$response['status'] = false;
					$response['msg'] = 'Terjadi kesalahan saat mengambil nip pegawai. Data dokumen belum disimpan!';
				}
			} else {
				$response['status'] = false;
				$response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';
			}
		}

		if($response['status']){
			$link = $this->input->post('link');
			$arr_kode_unit = explode('#', $this->session->userdata('unit_satker_user'));
			$is_auto_verif = $this->isAutoVerif($link, $arr_kode_unit);

			if(!$id_upload_dokumen){
				if($is_auto_verif){
					$dataSimpan['TUFP_IS_VERIF_SDM'] = '1';
					$dataSimpan['TUFP_TGL_VERIF'] = date('m/d/Y H:i:s');
					$dataSimpan['TUFP_USER_VERIF'] = $this->user;
				}
				else{
					$dataSimpan['TUFP_IS_VERIF_SDM'] = '0';
				}

				$dataSimpan['REF_JNS_FILE_UPL_PEG_RJFUP_KOD'] = $data['jenis_file'];
				$dataSimpan['SET_JENIS_DATA_PEG_SJDPEG_ID'] = '16';
				$dataSimpan['TUFP_TGL_UPLOAD'] = date('m/d/Y H:i:s');
				$dataSimpan['TUFP_NAMA_FILE'] = isset($data['namaFile'])? $data['namaFile']: '';
				$dataSimpan['TUFP_LOKASI_FILE'] = isset($data['TUFP_LOKASI_FILE'])? $data['TUFP_LOKASI_FILE']: '';
				$dataSimpan['TUFP_INSERTDATE'] = date('m/d/Y H:i:s');
				$dataSimpan['TUFP_USERINSERT'] = $this->user;
				$dataSimpan['TUFP_LASTUPDATE'] = date('m/d/Y H:i:s');
				$dataSimpan['TUFP_USERUPDATE'] = $this->user;
				$dataSimpan['TUFP_KETERANGAN'] = $data['keterangan_file'];
				$dataSimpan['MST_PEGAWAI_MPG_KODE'] = $kodePegawai;

				$cmd = $this->trans_penugasan_pegawai_model->simpanUploadDokumen($dataSimpan);
			}
			else{
				$dataSimpan['TUFP_ID'] = $id_upload_dokumen;
				$dataSimpan['REF_JNS_FILE_UPL_PEG_RJFUP_KOD'] = $data['jenis_file'];
				$dataSimpan['TUFP_KETERANGAN'] = $data['keterangan_file'];
				//$dataSimpan['SET_JENIS_DATA_PEG_SJDPEG_ID'] = '16';
				//$dataSimpan['TUFP_TGL_UPLOAD'] = date('m/d/Y H:i:s');
				if(isset($data['namaFile'])){
					$dataSimpan['TUFP_NAMA_FILE'] = $data['namaFile'];
				}
				if(isset($data['TUFP_LOKASI_FILE'])){
					$dataSimpan['TUFP_LOKASI_FILE'] = $data['TUFP_LOKASI_FILE'];	
				}
				$dataSimpan['TUFP_LASTUPDATE'] = date('m/d/Y H:i:s');
				$dataSimpan['TUFP_USERUPDATE'] = $this->user;
				$cmd = $this->trans_penugasan_pegawai_model->updateUploadDokumen($dataSimpan);	
			}
			if($cmd){
				$response['status'] = true;
				$response['msg'] = 'Berhasil simpan.';
				$loadDataHistoryUploadDokumen = $this->loadDataHistoryUploadDokumen($kodePegawai);
				$response['dataHistoryUploadDokumen'] = $loadDataHistoryUploadDokumen;	
			}
			else{
				$response['status'] = false;
				$response['msg'] = 'Terjadi kesalahan saat menyimpan data upload dokumen. Data dokumen belum disimpan!';
				$response['dataHistoryUploadDokumen'] = array();
			}
		}
		else{
			$response['dataHistoryUploadDokumen'] = array();
		}
		echo json_encode($response);	
		
	}

	public function getArrOptionPegawai($data) {
		$optionPegawai = array();
		if ($data->num_rows() > 0) {
			foreach ($data->result() as $row) {
				$gelarDepan = '';
				if (!empty($row->MPG_GELAR_DEPAN)) {
					$gelarDepan = $row->MPG_GELAR_DEPAN . '&nbsp';
				}
				$gelarBelakang = '';
				if (!empty($row->MPG_GELAR_BELAKANG)) {
					$gelarBelakang = ', ' . $row->MPG_GELAR_BELAKANG;
				}
				$optionPegawai[] = array(
					'pegawaiKode' => $row->MPG_KODE,
					'pegawaiText' => $gelarDepan . str_replace("'", "", $row->MPG_NAMA) . $gelarBelakang . ' - ' . str_replace("'", "\'", $row->MPG_NIP),
					'unitKode' => $row->MST_UNIT_MSU_KODE
				);
			}
		}
		return $optionPegawai;
	}

	public function listPejabat() {
		if (!empty($_POST['q'])) {
			$key = $_POST['q'];
			$aksi = $_POST['action'];
			$tglDitetapkanPenugasan = $_POST['tglDitetapkanPenugasan'];

			$retval = array();
			$data = $this->trans_penugasan_pegawai_model->listPejabat($key, $aksi, $tglDitetapkanPenugasan);
			if ($data->num_rows() > 0) {
				foreach ($data->result() as $row) {
					$retval[] = array(
						'id' => $row->MST_PEGAWAI_MPG_KODE,
						'text' => trim($row->MPG_GELAR_DEPAN . ' ' . $row->MPG_NAMA . ' ' . $row->MPG_GELAR_BELAKANG),
						'jabatan' => $row->JABATAN,
						// catatan: jabatanKode & jabatanText dihilangkan diganti dengan jabatan (berisi string listagg jika pejabat merangkap beberapa jabatan dalam waktu yg sama)
						//'jabatanKode' => $row->REF_JNS_JB_STR_RJJABS_KODE,
						//'jabatanText' => $row->RJJABS_NAMA
					);
				}
			}
			echo json_encode($retval);
		}
	}
	public function listPejabatSKKenaikanPangkat() {
		if (!empty($_POST['q'])) {
			$key = $_POST['q'];
			$aksi = $_POST['action'];
			$jenisPejabat = $_POST['jenisPejabat'];
			$tglDitetapkanSK = $_POST['tglDitetapkanSK'];

			$retval = array();
			$data = $this->trans_penugasan_pegawai_model->listPejabatSKKenaikanPangkat($key, $aksi, $jenisPejabat, $tglDitetapkanSK);
			if (!empty($data)) {
				if($jenisPejabat == 'luar'){
					foreach ($data as $row) {
						$retval[] = array(
							'id' => $row['RJJABSL_KODE'],
							'text' => $row['RJJABSL_NAMA'],
							'jabatanText'=>$row['RJJABSL_NAMA']
						);
					}
				}
				elseif($jenisPejabat == 'dalam'){
					foreach ($data as $row) {
						$retval[] = array(
							'id' => $row['MST_PEGAWAI_MPG_KODE'],
							'text' => trim($row['MPG_GELAR_DEPAN'] . ' ' . $row['MPG_NAMA'] . ' ' . $row['MPG_GELAR_BELAKANG']),
							'jabatanText' => trim($row['MPG_GELAR_DEPAN'] . ' ' . $row['MPG_NAMA'] . ' ' . $row['MPG_GELAR_BELAKANG']),
						);
					}
				}
				else{
				}
			}

			echo json_encode($retval);
		}
	}

	/* KETENAGAKERJAAN. */

	public function simpanDataKetenagakerjaan() {
		$response = array(
			'status' => FALSE,
			'msg' => "Pegawai belum dipilih. Transaksi simpan tidak dapat dilanjutkan.",
			'dataHistoryKetenagakerjaan' => array()
		);
		$post = $this->input->post();

		$statusSimpanFile = false;
		$statusSimpanFileVerif = false;

		$post['namaFile']='';
		$post['namaFileVerif'] ='';
		$post['namaFileKredensial'] ='';

	if($this->input->post('tipePegawai')){
		if (!empty($post['kodePegawai'])) {
			$aksi = $post['hiddenAksiKetenagakerjaan'];
			$kodePegawai = $post['kodePegawai'];
			$cmd = FALSE;

			$logAksi = '';
			$tipePegawaiByInputJenisTK = $this->trans_penugasan_pegawai_model->getTipeTenagaKerjaById($post['jenisKetenagakerjaan']);
			$post['tipePegawaiByInputJenisTK'] = !empty($tipePegawaiByInputJenisTK)?$tipePegawaiByInputJenisTK['RJKTK_TIPE']:'';

			if($post['isAdaSKKetenagakerjaan'] == '1'){
				if($post['noSkKetenagakerjaan'] == '' ){
					$response['msg'] = 'Jika dipilih ada SK maka NO SK harus diisi';

					echo json_encode($response);
					return FALSE;
				}
				if($post['tanggalDitetapkanKetenagakerjaan'] == '' ){
					$response['msg'] = 'Jika dipilih ada SK maka tgl ditetapkan SK harus diisi';

					echo json_encode($response);
					return FALSE;
				}
				if($post['tanggalAwalKetenagakerjaan'] == '' ){
					$response['msg'] = 'Jika dipilih ada SK maka tgl awal berlaku SK harus diisi';

					echo json_encode($response);
					return FALSE;
				}
				if($post['tanggalAkhirKetenagakerjaan'] == '' ){
					$response['msg'] = 'Jika dipilih ada SK maka tgl akhir berlaku SK harus diisi';

					echo json_encode($response);
					return FALSE;
				}
			}
			else{ //else kondisi jika tidak ada SK
				$post['noSkKetenagakerjaan'] = '';
				$post['tanggalDitetapkanKetenagakerjaan'] = '';
				$post['tanggalAwalKetenagakerjaan'] = '';
				$post['tanggalAkhirKetenagakerjaan'] = '';
				if(isset($_FILES['fileDokumenKetenagakerjaan'])){
					unset($_FILES['fileDokumenKetenagakerjaan']);
				}
			}

			if ($aksi == 'create') {
				//tk = spk
				//jika ada tk yg tgl sk, tgl awal dan tgl akhir kosong maka dilarang input lagi
				//karena tgl sk, tgl awal dan tgl akhir kosong itu pertanda bahwa itu tk bayangan
				//tk bayangan adalah tk yg ada sebelum tk asli terbit
				$spk_bayangan = $this->trans_penugasan_pegawai_model->getSPKBayangan($post['kodePegawai']);
				if($spk_bayangan){
					$response['msg'] = "GAGAL INPUT !!! Tidak boleh input data baru karena terdapat data SPK yg kosong tgl sk, tgl awal, dan tgl akhir. Gunakan fasilitas ubah.";
	
					echo json_encode($response);
					return FALSE;
				}

				$logAksi = 'tambah';

				// if (!$duplikatTglDitetapkan) => dinonaktifkan atas permintaan SA pak amir
				// untuk kepentingan membuat TKTK yang aktif boleh lebih dari satu. =>
				// 
				$duplikatTglDitetapkan = $this->trans_penugasan_pegawai_model->duplikatTglDitetetapkanKetenagakerjaan($post);
				if (!$duplikatTglDitetapkan) {

					// if (!$tglKetenagakerjaanBeririsan) => dinonaktifkan atas permintaan SA pak amir
					// untuk kepentingan membuat TKTK yang aktif boleh lebih dari satu. =>
					//
					$tglKetenagakerjaanBeririsan = $this->trans_penugasan_pegawai_model->dbTglKetenagakerjaanBeririsan($post);
					if (!$tglKetenagakerjaanBeririsan) {
						$isExistRefJenisTK = $this->trans_penugasan_pegawai_model->isExistRefJenisTK($post);
						if(!$isExistRefJenisTK || $post['statusAktifKetenagakerjaan'] == '0'){
							if (!empty($_FILES['fileDokumenKetenagakerjaan']['tmp_name'])) {
								$dataServer = getSettingFileSharingServer('upload_skketenagakerjaan');
	
								if ($dataServer) {
									$file = $_FILES['fileDokumenKetenagakerjaan'];
									$tmpFile = $file['tmp_name'];
									$milliseconds = round(microtime(TRUE) * 1000);
									$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));
	
									// put file to FTP server
									$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);
	
									if ($putFile['status']) {
										$statusSimpanFile = TRUE;
										$response['msg'] = 'Data dokumen dan file berhasil disimpan.';
	
										$post['namaFile'] = $fileName;
									} else {
										$response['msg'] = $putFile['message'];
	
										echo json_encode($response);
										return FALSE;
									}
								} else {
									$response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';
	
									echo json_encode($response);
									return FALSE;
								}
							}
							if (!empty($_FILES['fileVerifKetenagakerjaan']['tmp_name'])) {
								$dataServer = getSettingFileSharingServer('upload_verif_skketenagakerjaan');
	
								if ($dataServer) {
									$file = $_FILES['fileVerifKetenagakerjaan'];
									$tmpFile = $file['tmp_name'];
									$milliseconds = round(microtime(TRUE) * 1000);
									$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));
	
									// put file to FTP server
									$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);
	
									if ($putFile['status']) {
										$statusSimpanFileVerif = TRUE;
										$response['msg'] = 'Data dokumen dan file berhasil disimpan.';
	
										$post['namaFileVerif'] = $fileName;
									} else {
										$response['msg'] = $putFile['message'];
	
										echo json_encode($response);
										return FALSE;
									}
								} else {
									$response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';
	
									echo json_encode($response);
									return FALSE;
								}
							}
							if (!empty($_FILES['fileKredensialKetenagakerjaan']['tmp_name'])) {
								$dataServer = getSettingFileSharingServer('upload_kredensial_ketenagakerjaan');
	
								if ($dataServer) {
									$file = $_FILES['fileKredensialKetenagakerjaan'];
									$tmpFile = $file['tmp_name'];
									$milliseconds = round(microtime(TRUE) * 1000);
									$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));
	
									// put file to FTP server
									$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);
	
									if ($putFile['status']) {
										$statusSimpanFileVerif = TRUE;
										$response['msg'] = 'Data dokumen dan file berhasil disimpan.';
	
										$post['namaFileKredensial'] = $fileName;
									} else {
										$response['msg'] = $putFile['message'];
	
										echo json_encode($response);
										return FALSE;
									}
								} else {
									$response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';
	
									echo json_encode($response);
									return FALSE;
								}
							}
	
	
							$cmd = $this->trans_penugasan_pegawai_model->insertDataKetenagakerjaan($post);
							if ($cmd) {
								$response['status'] = TRUE;
								
								$mdui = $this->trans_penugasan_pegawai_model->getMapDokterInstalasi($kodePegawai);
								if ($mdui) {
									$response['msg'] = "Data ketenagakerjaan pegawai berhasil disimpan";
								} else {
									$response['msg'] = "Data berhasil disimpan. Data area praktek dokter belum di seting di map pegawai unit instalasi, silahkan menghubungi administrator.";
								}
							} else {
								$response['msg'] = "Terjadi kesalahan saat menyimpan data. Mohon ulangi transaksi beberapa saat lagi.";
							}
						}
						else{
							$response['msg'] = "Data tidak disimpan. <br>Terdapat <i>jenis tenaga kerja yang sama</i> dengan range tanggal beririsan dan masih aktif.";
						}
					//penutup if (!$tglKetenagakerjaanBeririsan) => dinonaktifkan atas permintaan SA pak amir
					// untuk kepentingan membuat TKTK yang aktif boleh lebih dari satu. =>
					
					} else {
						$response['msg'] = "Data tidak disimpan. <br>Terdapat <i>range</i> tanggal awal/akhir yang beririsan untuk pegawai bersangkutan.";
					}
				 } else {
				// penutup untuk if (!$duplikatTglDitetapkan) => dinonaktifkan atas permintaan SA pak amir
				// untuk kepentingan membuat TKTK yang aktif boleh lebih dari satu.
					$response['msg'] = "Data tidak disimpan. Tanggal ditetapkan SK pegawai bersangkutan sudah ada di database";
				}
			} else if ($aksi == 'update') {
				$isExistRefJenisTK = $this->trans_penugasan_pegawai_model->isExistRefJenisTK($post);
				if(!$isExistRefJenisTK || $post['statusAktifKetenagakerjaan'] == '0'){
					$fileKetenagakerjaanOldName = '';
					$fileVerifKetenagakerjaanOldName = '';

					$idTransKetenagakerjaan =  $post['hiddenIdTransKetenagakerjaan'];

					$logAksi = 'ubah';

					if (!empty($_FILES['fileDokumenKetenagakerjaan']['tmp_name'])) {
						$dataServer = getSettingFileSharingServer('upload_skketenagakerjaan');

						if ($dataServer) {
							$file = $_FILES['fileDokumenKetenagakerjaan'];
							$tmpFile = $file['tmp_name'];
							$milliseconds = round(microtime(TRUE) * 1000);
							$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));

							// put file to FTP server
							$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

							if ($putFile['status']) {
								$statusSimpanFile = TRUE;
								$response['msg'] = 'Data dokumen dan file berhasil disimpan.';

								$dbGetFileKetenagakerjaan = $this->trans_penugasan_pegawai_model->getFileKetenagakerjaan($idTransKetenagakerjaan);
								if(!empty($dbGetFileKetenagakerjaan)){
									$fileKetenagakerjaanOldName = $dbGetFileKetenagakerjaan['TKTK_FILE'];
								}
								$post['namaFile'] = $fileName;
							} else {
								$response['msg'] = $putFile['message'];

								echo json_encode($response);
								return FALSE;
							}
						} else {
							$response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';

							echo json_encode($response);
							return FALSE;
						}
					}

					if (!empty($_FILES['fileVerifKetenagakerjaan']['tmp_name'])) {
						$dataServer = getSettingFileSharingServer('upload_verif_skketenagakerjaan');

						if ($dataServer) {
							$file = $_FILES['fileVerifKetenagakerjaan'];
							$tmpFile = $file['tmp_name'];
							$milliseconds = round(microtime(TRUE) * 1000);
							$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));

							// put file to FTP server
							$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

							if ($putFile['status']) {
								$statusSimpanFileVerif = TRUE;
								$response['msg'] = 'Data dokumen dan file berhasil disimpan.';

								$dbGetFileVerifKetenagakerjaan = $this->trans_penugasan_pegawai_model->getFileVerifKetenagakerjaan($idTransKetenagakerjaan);
								if(!empty($dbGetFileVerifKetenagakerjaan)){
									$fileVerifKetenagakerjaanOldName = $dbGetFileVerifKetenagakerjaan['TKTK_FILE_VERIF'];
								}
								$post['namaFileVerif'] = $fileName;
							} else {
								$response['msg'] = $putFile['message'];

								echo json_encode($response);
								return FALSE;
							}
						} else {
							$response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';

							echo json_encode($response);
							return FALSE;
						}
					}

					if (!empty($_FILES['fileKredensialKetenagakerjaan']['tmp_name'])) {
						$dataServer = getSettingFileSharingServer('upload_kredensial_ketenagakerjaan');

						if ($dataServer) {
							$file = $_FILES['fileKredensialKetenagakerjaan'];
							$tmpFile = $file['tmp_name'];
							$milliseconds = round(microtime(TRUE) * 1000);
							$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));

							// put file to FTP server
							$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

							if ($putFile['status']) {
								$statusSimpanFileVerif = TRUE;
								$response['msg'] = 'Data dokumen dan file berhasil disimpan.';

								$post['namaFileKredensial'] = $fileName;
							} else {
								$response['msg'] = $putFile['message'];

								echo json_encode($response);
								return FALSE;
							}
						} else {
							$response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';

							echo json_encode($response);
							return FALSE;
						}
					}

					$cmd = $this->trans_penugasan_pegawai_model->updateDataKetenagakerjaan($post);
					if ($cmd) {
						if($fileKetenagakerjaanOldName != ''){
							// ftpDeleteFileServer( 'upload_skketenagakerjaan', $fileKetenagakerjaanOldName );
						}
						if($fileVerifKetenagakerjaanOldName){
							// ftpDeleteFileServer( 'upload_verif_skketenagakerjaan', $fileVerifKetenagakerjaanOldName );
						}

						$response['status'] = TRUE;
						$response['msg'] = "Data ketenagakerjaan pegawai berhasil disimpan";
					} else {
						$response['msg'] = "Terjadi kesalahan saat menyimpan data. Mohon ulangi transaksi beberapa saat lagi.";
					}
				}
				else {
					$response['msg'] = "Data tidak disimpan. <br>Terdapat <i>jenis tenaga kerja yang sama</i> dengan range tanggal beririsan dan masih aktif.";
				}
			}

			if ($cmd) {
				$isSukses = '1';
			} else {
				$isSukses = '0';
			}

			$this->log_activity('simpan ' . $logAksi . ' jenis ketenagakerjaan pegawai', '', $this->session->userdata('username'), 'modul sdm: trans_penugasan_pegawai', 'sdm', $_SERVER['REMOTE_ADDR'], $isSukses);

			$dataHistoryKetenagakerjaan = $this->trans_penugasan_pegawai_model->getDataHistoryKetenagakerjaan($kodePegawai);
			$response['dataHistoryKetenagakerjaan'] = $this->arrDataHistoryKetenagakerjaan($dataHistoryKetenagakerjaan);
		}
	}
	else{
		$response = array(
			'status' => FALSE,
			'msg' => "Tipe pegawai tidak ditemukan, muat ulang halaman dan coba lagi.",
			'dataHistoryKetenagakerjaan' => array()
		);
	}

	//update mst_pegawai gelar depan belakang jika tidak backdate
	if($response['status']){
		if($post['tanggalAkhirKetenagakerjaan'] != ''){
			$expvar = explode('-', $post['tanggalAkhirKetenagakerjaan']);
			$var = $expvar[2].'-'.$expvar[1].'-'.$expvar[0];
			$tanggalAkhirKetenagakerjaan = strtotime($var); 
			$today = time()-(60*60*24);
			$isAktif = $post['statusAktifKetenagakerjaan'];
			if($tanggalAkhirKetenagakerjaan >= $today && $isAktif == '1'){
				$gelarDepan = $post['gelarDepan'];
				$gelarBelakang = $post['gelarBelakang'];
				$kode_pegawai = $post['kodePegawai'];
				$kode_smf = $post['kodeSmfSpkDokterKetenagakerjaan'];
				$kode_sub_smf = $post['kodeSubSmfSpkDokterKetenagakerjaan'];
				$this->trans_penugasan_pegawai_model->updateGelarMstPegawai($kodePegawai, $gelarDepan, $gelarBelakang, $kode_smf, $kode_sub_smf);
			}
		}
	}

		echo json_encode($response);
	}

	public function arrDataHistoryKetenagakerjaan($data) {
		$arrReData = array();
		$i = 0;
		foreach ($data as $key => $value) {
			$editableRow = FALSE;
			if ($i == 0) {
				$editableRow = TRUE;
			}
			$arrReData[] = array(
				'id' => $value['TKTK_ID'],
				'idKredensial' => $value['ID_KREDENSIAL'],
				'kodePegawai' => $value['MST_PEG_MPG_KODE'],
				'jenisTenagaKerjaKode' => $value['REF_JNS_TNGKRJ_RJKTK_KODE'],
				'jenisTenagaKerjaText' => $value['RJKTK_NAMA'],
				'jenisTipeTenagaKerja' => $value['RJKTK_TIPE'],
				'noSk' => $value['TKTK_NO_SK'],
				'tglDitetapkanSk' => $value['TKTK_TGL_SK'],
				'gelarDepan' => $value['TKTK_GELAR_DEPAN'],
				'gelarBelakang' => $value['TKTK_GELAR_BELAKANG'],
				'jenisKonsultanKode' => $value['REF_JNS_KONS_RJKONS_KODE'],
				'jenisKonsultanText' => $value['RJKONS_NAMA'],
				'tglAwalSk' => $value['TKTK_TGL_AWAL'],
				'tglAkhirSk' => $value['TKTK_TGL_AKHIR'],
				'tglRekomendasi' => $value['TKTK_TGL_SURAT_VERIF'],
				'spesialisKode'=>$value['SPESIALIS_KODE'],
				'spesialisText'=>$value['SPESIALIS_TEXT'],
				'smfKode'=>$value['SMF_KODE'],
				'smfText'=>$value['SMF_TEXT'],
				'subSmfKode'=>$value['SUB_SMF_KODE'],
				'subSmfText'=>$value['SUB_SMF_TEXT'],
				'noSuratVerif'=>$value['NO_SURAT_VERIF'],
				'noKompetensi'=>$value['NO_KOMPETENSI'],
				'statusAktif'=> isset($value['STATUS_AKTIF'])?$value['STATUS_AKTIF']: '',
				'areaKeperawatan'=>$value['TKTK_MAKND_KODE'],
				'kfkKode'=>$value['MST_KFK_MKFK_KODE'],
				'levelPerawatKode'=>$value['REF_LVL_PK_PERAWAT_RLPKP_KODE'],
				'editableRow' => $editableRow,
				'isHapus' => $value['IS_HAPUS'],
				'statusRemun' => $value['STATUS_REMUN']
			);
			$i++;
		}
		return $arrReData;
	}

	public function loadDataHistoryKetenagakerjaan($fromLocal = false){
		$return = array(
			'dataHistoryKetenagakerjaan' => array()
		);
		$kodePegawai = $this->input->post('kodePegawai');
		if ($kodePegawai) {
			// if(isset($_POST['requestFromSimetrisNet'])) {
			//     $dataHistoryPenugasan = $this->trans_penugasan_pegawai_model->getDataHistoryKetenagakerjaanTmp($kodePegawai);
			// } else {
			$dataHistoryKetenagakerjaan = $this->trans_penugasan_pegawai_model->getDataHistoryKetenagakerjaan($kodePegawai);
			//FOREACH ini untuk menambahkan data dari trans_kredensial_pegawai
			//dulu ada di trans_ketenagakerjaan tapi lalu dipindah
			foreach ($dataHistoryKetenagakerjaan as $key => $value) {
				// $dataHistoryKetenagakerjaan[$key]['ID_KREDENSIAL'] = ''; ini
				// $dataHistoryKetenagakerjaan[$key]['NO_REKOMENDASI'] = '';
				// $dataHistoryKetenagakerjaan[$key]['TGL_REKOMENDASI'] = '';

				$mpg_kode = $value['MST_PEG_MPG_KODE'];
				$tgl_awal_current = $value['TKTK_TGL_AWAL'];
				if($key == 0){
					$tgl_awal_min_1 = '';
				}
				else{
					$key_min_1 = $key - 1;
					$tgl_awal_min_1 = $dataHistoryKetenagakerjaan[$key_min_1]['TKTK_TGL_AWAL'];
				}

				// $data_rekomendasi = $this->trans_penugasan_pegawai_model->getDataKredensialByTglAwalSPK($mpg_kode, $tgl_awal_current, $tgl_awal_min_1);ini
				// if($data_rekomendasi){
				// 	$dataHistoryKetenagakerjaan[$key]['ID_KREDENSIAL'] = $data_rekomendasi['ID_KREDENSIAL'];
				// 	$dataHistoryKetenagakerjaan[$key]['NO_REKOMENDASI'] = $data_rekomendasi['NO_REKOMENDASI'];
				// 	$dataHistoryKetenagakerjaan[$key]['TGL_REKOMENDASI'] = $data_rekomendasi['TGL_REKOMENDASI'];
				// }
			}

			//mencari tk yg tgl_sk, tgl_awal, tgl_akhir kosong
			//jika ada tk tersebut berarti dianggap tk bayangan pengganti sebelum tk asli muncul nosk
			//tk bayangan dicarikan rekomendasi nya (trans_kredensial_pegawai), jika ada ditempelkan
			// if($dataHistoryKetenagakerjaan){ini
			// 	if($dataHistoryKetenagakerjaan[0]['TKTK_TGL_SK'] =='' AND $dataHistoryKetenagakerjaan[0]['TKTK_TGL_AWAL'] =='' 
			// 		AND $dataHistoryKetenagakerjaan[0]['TKTK_TGL_AKHIR'] ==''){
			// 		if(count($dataHistoryKetenagakerjaan) > 1){
			// 			$tgl_awal_spk = $dataHistoryKetenagakerjaan[1]['TKTK_TGL_AWAL'];
			// 			$kredensial_pengganti_spk = $this->trans_penugasan_pegawai_model->getKredensialPenggantiSPK($kodePegawai, $tgl_awal_spk);
			// 		}
			// 		else{
			// 			$kredensial_pengganti_spk = $this->trans_penugasan_pegawai_model->getKredensialPenggantiSPK($kodePegawai);
			// 		}
			// 		if($kredensial_pengganti_spk){
			// 			$dataHistoryKetenagakerjaan[0]['ID_KREDENSIAL'] = $kredensial_pengganti_spk['ID_KREDENSIAL'];
			// 			$dataHistoryKetenagakerjaan[0]['NO_REKOMENDASI'] = $kredensial_pengganti_spk['NO_REKOMENDASI'];
			// 			$dataHistoryKetenagakerjaan[0]['TGL_REKOMENDASI'] = $kredensial_pengganti_spk['TGL_REKOMENDASI'];
			// 		}
			// 	}
			// }

			// }
			$arrData = $this->arrDataHistoryKetenagakerjaan($dataHistoryKetenagakerjaan);
			$return = array(
				'dataHistoryKetenagakerjaan' => $arrData
			);
		}
		if($fromLocal){
			return $return;
		}
		else{
			echo json_encode($return);
		}
	}

	public function setDropdownPendidikanPegawai()
	{
		$kodePegawai = $this->input->post('kodePegawai');
		$defaultOpt = $this->input->post('defaultOpt');
		$attributes = $this->input->post('attributes');

 		$qry = $this->trans_penugasan_pegawai_model->getPendidikanPegawai($kodePegawai);

        $options = '<option value="">...</option>';

        foreach ($qry as $row) {

            $selected = '';
            if ($defaultOpt) {
                if ($row['VAL'] == $defaultOpt) {
                    $selected = 'selected';
                }
            }
            $options .= '<option value="' . $row['VAL'] . '" ' . $selected . '>' . $row['TEXT'] . '</option>';
        }

        if($attributes){
        	$ret = '<select ' . $attributes . '>'; 
        }
        else{
        	$ret ='<select>';
        }
        $ret .= $options;
        $ret .= '</select>';
        echo json_encode($ret);
	}

	/* KREDENSIAL PEGAWAI. */

	public function simpanDataKredensialPegawai() {
		$response = array(
			'status' => FALSE,
			'msg' => "Pegawai belum dipilih. Transaksi simpan tidak dapat dilanjutkan.",
			'dataHistoryKetenagakerjaan' => array()
		);
		$post = $this->input->post();
		if($post['jenisKredensialPegawai'] == '1'){
			$post['tglKredensialUlangPegawai'] = $post['tglKredensialPegawai'];
		}
		else{

		}

		$statusSimpanFileKredensial = false;
		$statusSimpanFileRekomendasi = false;

		$post['namaFileKredensial'] ='';
		$post['namaFileRekomendasiKredensial']='';

		if (!empty($post['kodePegawai'])) {
			$kodePegawai = $post['kodePegawai'];
			$prosesTulisKeDB = FALSE;

			$logAksi = '';
			$aksi = $post['idKredensialPegawai'] === '' ? 'create' : 'update';
			if ($aksi == 'create') {
				$logAksi = 'tambah';
				if (!empty($_FILES['fileKredensialPegawai']['tmp_name'])) {
					$dataServer = getSettingFileSharingServer('upload_kredensial_ketenagakerjaan');

					if ($dataServer) {
						$file = $_FILES['fileKredensialPegawai'];
						$tmpFile = $file['tmp_name'];
						$milliseconds = round(microtime(TRUE) * 1000);
						$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));

						// put file to FTP server
						$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

						if ($putFile['status']) {
							$statusSimpanFileKredensial = TRUE;
							$response['msg'] = 'Data dan file berhasil disimpan.';

							$post['namaFileKredensial'] = $fileName;
						} else {
							$response['msg'] = $putFile['message'];

							echo json_encode($response);
							return FALSE;
						}
					} else {
						$response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';

						echo json_encode($response);
						return FALSE;
					}
				}
				if (!empty($_FILES['fileRekomendasiKredensialPegawai']['tmp_name'])) {
					$dataServer = getSettingFileSharingServer('upload_rekomendasi_kredensial_pegawai');

					if ($dataServer) {
						$file = $_FILES['fileRekomendasiKredensialPegawai'];
						$tmpFile = $file['tmp_name'];
						$milliseconds = round(microtime(TRUE) * 1000);
						$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));

						// put file to FTP server
						$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

						if ($putFile['status']) {
							$statusSimpanFileRekomendasi = TRUE;
							$response['msg'] = 'Data dan file berhasil disimpan.';

							$post['namaFileRekomendasiKredensial'] = $fileName;
						} else {
							$response['msg'] = $putFile['message'];

							echo json_encode($response);
							return FALSE;
						}
					} else {
						$response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';

						echo json_encode($response);
						return FALSE;
					}
				}
				$prosesTulisKeDB = $this->trans_penugasan_pegawai_model->insertDataKredensialPegawai($post);
				if ($prosesTulisKeDB) {
					$response['status'] = TRUE;
					$response['msg'] = "Data kredensial pegawai berhasil disimpan";
				} else {
					$response['msg'] = "Terjadi kesalahan saat menyimpan data. Mohon ulangi transaksi beberapa saat lagi.";
				}


			} else if ($aksi == 'update') {
				$logAksi = 'ubah';
				if (!empty($_FILES['fileKredensialPegawai']['tmp_name'])) {
					$dataServer = getSettingFileSharingServer('upload_kredensial_ketenagakerjaan');

					if ($dataServer) {
						$file = $_FILES['fileKredensialPegawai'];
						$tmpFile = $file['tmp_name'];
						$milliseconds = round(microtime(TRUE) * 1000);
						$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));

						// put file to FTP server
						$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

						if ($putFile['status']) {
							$statusSimpanFileKredensial = TRUE;
							$response['msg'] = 'Data dan file berhasil disimpan.';

							$post['namaFileKredensial'] = $fileName;
						} else {
							$response['msg'] = $putFile['message'];

							echo json_encode($response);
							return FALSE;
						}
					} else {
						$response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';

						echo json_encode($response);
						return FALSE;
					}
				}
				if (!empty($_FILES['fileRekomendasiKredensialPegawai']['tmp_name'])) {
					$dataServer = getSettingFileSharingServer('upload_rekomendasi_kredensial_pegawai');

					if ($dataServer) {
						$file = $_FILES['fileRekomendasiKredensialPegawai'];
						$tmpFile = $file['tmp_name'];
						$milliseconds = round(microtime(TRUE) * 1000);
						$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));

						// put file to FTP server
						$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

						if ($putFile['status']) {
							$statusSimpanFileRekomendasi = TRUE;
							$response['msg'] = 'Data dan file berhasil disimpan.';

							$post['namaFileRekomendasiKredensial'] = $fileName;
						} else {
							$response['msg'] = $putFile['message'];

							echo json_encode($response);
							return FALSE;
						}
					} else {
						$response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';

						echo json_encode($response);
						return FALSE;
					}
				}
				$prosesTulisKeDB = $this->trans_penugasan_pegawai_model->updateDataKredensialPegawai($post);
				if ($prosesTulisKeDB) {
					$response['status'] = TRUE;
					$response['msg'] = "Data kredensial pegawai berhasil disimpan";
				} else {
					$response['msg'] = "Terjadi kesalahan saat menyimpan data. Mohon ulangi transaksi beberapa saat lagi.";
				}
			}

			if ($prosesTulisKeDB) {
				$isSukses = '1';
			} else {
				$isSukses = '0';
			}

			$this->log_activity('simpan ' . $logAksi . 'kredensial pegawai', '', $this->session->userdata('username'), 'modul sdm: trans_penugasan_pegawai', 'sdm', $_SERVER['REMOTE_ADDR'], $isSukses);

			$dataHistoryKredensialPegawai = $this->trans_penugasan_pegawai_model->getDataHistoryKredensialPegawai($kodePegawai);
			$response['dataHistoryKredensialPegawai'] = $this->arrDataHistoryKredensialPegawai($dataHistoryKredensialPegawai);
		}

		//update mst_pegawai gelar depan belakang jika tidak backdate
		if($response['status']){
			if($post['tanggalAkhirKetenagakerjaan'] != ''){
				$expvar = explode('-', $post['tanggalAkhirKetenagakerjaan']);
				$var = $expvar[2].'-'.$expvar[1].'-'.$expvar[0];
				$tanggalAkhirKetenagakerjaan = strtotime($var); 
				$today = time()-(60*60*24);
				$isAktif = $post['statusAktifKetenagakerjaan'];
				if($tanggalAkhirKetenagakerjaan >= $today && $isAktif == '1'){
					$gelarDepan = $post['gelarDepan'];
					$gelarBelakang = $post['gelarBelakang'];
					$kode_pegawai = $post['kodePegawai'];
					$kode_smf = $post['kodeSmfSpkDokterKetenagakerjaan'];
					$kode_sub_smf = $post['kodeSubSmfSpkDokterKetenagakerjaan'];
					$this->trans_penugasan_pegawai_model->updateGelarMstPegawai($kodePegawai, $gelarDepan, $gelarBelakang, $kode_smf, $kode_sub_smf);
				}
			}
		}

		echo json_encode($response);
	}

	public function arrDataHistoryKredensialPegawai($data) {
		$arrReData = array();
		if ($data->num_rows() > 0) {
			$i = 0;
			foreach ($data->result() as $row) {
				$editableRow = FALSE;
				if ($i == 0) {
					$editableRow = TRUE;
				}
				$arrReData[] = array(
					'id'	=> $row->TKREDP_ID, 
					'kodePegawai'	=> $row->MST_PEGAWAI_MPG_KODE, 
					'tglKredensialPegawai'	=> $row->TGL_KREDENSIAL,
					'ruangKredensialPegawai'	=> $row->MST_RUANG,
					'ruangKredensialPegawaiText'	=> $row->MST_RUANG_TEXT, 
					'lokasiRuangKredensialPegawai'	=> $row->TKREDP_LOKASI, 
					'timKredensialPegawai'	=> $row->TIM_KREDENSIAL,
					'timKredensialPegawaiText'	=> $row->TIM_KREDENSIAL_TEXT, 
					'noRekomendasiKredensialPegawai'	=> $row->TKREDP_NO_REKOMENDASI, 
					'tglRekomendasiKredensialPegawai'	=> $row->TGL_REKOMENDASI, 
					'fileKredensialPegawai'	=> $row->TKREDP_FILE_KREDENSIAL, 
					'fileRekomendasiKredensialPegawai'	=> $row->TKREDP_FILE_REKOMENDASI,
					'jenisKredensialPegawai'	=> $row->TKREDP_JENIS_KREDENSIAL, 
					'jenisKredensialPegawaiText'	=> $row->TKREDP_JENIS_KREDENSIAL_TEXT, 
					'alasanKredensialPegawai'	=> $row->TKREDP_ALASAN_KREDENSIAL,
					'alasanKredensialPegawaiText'	=> $row->TKREDP_ALASAN_KREDENSIAL_TEXT,
					'alasanLainKredensialPegawai'	=> $row->TKREDP_ALASAN_LAIN, 
					'tglKredensialUlangKredensialPegawai'	=> $row->TKREDP_TGL_KREDENSIAL_ULANG
				);
				$i++;
			}
		}
		return $arrReData;
	}

	public function loadDataHistoryKredensialPegawai($fromLocal = false){
		$return = array(
			'dataHistoryKredensialPegawai' => array()
		);
		$kodePegawai = $this->input->post('kodePegawai');
		if ($kodePegawai) {
			$dataHistoryKredensialPegawai = $this->trans_penugasan_pegawai_model->getDataHistoryKredensialPegawai($kodePegawai);
			$arrData = $this->arrDataHistoryKredensialPegawai($dataHistoryKredensialPegawai);
			$return = array(
				'dataHistoryKredensialPegawai' => $arrData
			);
		}
		if($fromLocal){
			return $return;
		}
		else{
			echo json_encode($return);
		}
	}

	public function getRuangKredensialPegawai()
	{
		$key = $this->input->post('q');

		$data = $this->trans_penugasan_pegawai_model->getRuangKredensialPegawai($key);

		$result = array();
		if ($data->num_rows() > 0) {
			foreach ($data->result() as $row) {
				$result[] = array(
					'id' => $row->VAL,
					'text' => $row->TEXT
				);
			}
		} 
		echo json_encode($result);
	}

	/* SIP DOKTER. */

	public function saveSipDokter() {
		$result = array(
			'status' => FALSE,
			'msg' => 'Silakan pilih pegawai terlebih dahulu.'
		);

		$data = $this->input->post();
		if (!empty($data['kodePegawai'])) {

			$status = '0';
			if (!empty($data['statusAktifSipDokter'])) {
				$status = '1';
			}
			$idTrans = $data['idTransSipDokter'];
			$data['namaFileSip'] = '';
			$data['namaFileVerifSip'] = '';

			$files = $_FILES;
			if (!empty($files['fileDokumenSip']['tmp_name'])) {
				/*
				  (
				  [name] => vladstudio_new_year_dev_1920x1440_signed.jpg
				  [type] => image/jpeg
				  [tmp_name] => A:\xampp\tmp\php9609.tmp
				  [error] => 0
				  [size] => 2028930
				  )
				 */
				$dataServer = getSettingFileSharingServer('upload_sip_dokter_sdm');

				if ($dataServer) {
					$file = $_FILES['fileDokumenSip'];
					$tmpFile = $file['tmp_name'];
					$milliseconds = round(microtime(TRUE) * 1000);
					$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));

					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$response['status'] = TRUE;
						$response['msg'] = 'Data dokumen dan file berhasil disimpan.';

						$data['namaFileSip'] = $fileName;
					} else {
						$response['msg'] = 'Error Dok SIP dengan pesan : '.$putFile['message'];

						echo json_encode($response);
						return FALSE;
					}
				} else {
					$response['msg'] = 'Pengaturan FTP Dokumen SIP tidak ditemukan. Data dokumen belum disimpan!';

					echo json_encode($response);
					return FALSE;
				}
			}

			if (!empty($files['fileDokumenVerifSip']['tmp_name'])) {
				/*
				  (
				  [name] => vladstudio_new_year_dev_1920x1440_signed.jpg
				  [type] => image/jpeg
				  [tmp_name] => A:\xampp\tmp\php9609.tmp
				  [error] => 0
				  [size] => 2028930
				  )
				 */
				$dataServer = getSettingFileSharingServer('upload_verif_sip_dokter');

				if ($dataServer) {
					$file = $_FILES['fileDokumenVerifSip'];
					$tmpFile = $file['tmp_name'];
					$milliseconds = round(microtime(TRUE) * 1000);
					$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));

					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$response['status'] = TRUE;
						$response['msg'] = 'Data dokumen dan file berhasil disimpan.';

						$data['namaFileVerifSip'] = $fileName;
					} else {
						$response['msg'] = 'Error Dok Verif dengan pesan : '.$putFile['message'];

						echo json_encode($response);
						return FALSE;
					}
				} else {
					$response['msg'] = 'Pengaturan FTP Dokumen Verif tidak ditemukan. Data dokumen belum disimpan!';

					echo json_encode($response);
					return FALSE;
				}
			}


			if (empty($idTrans)) { // Create SIP Dokter.
				$link = $this->input->post('link');
				$data['is_auto_verif_data_sdm'] = FALSE;
				if($link){
					$arr_kode_unit = explode('#', $this->session->userdata('unit_satker_user'));
					$is_auto_verif = $this->isAutoVerif($link, $arr_kode_unit);

					if($is_auto_verif){
						$data['is_auto_verif_data_sdm'] = '1';
					}
				}

				$result = $this->trans_penugasan_pegawai_model->addSipDokter($data);
				$aksi = 'create';
			} else if (!empty($idTrans)) { // Update SIP Dokter.
				$result = $this->trans_penugasan_pegawai_model->updateSipDokter($data);
				$aksi = 'update';
			}

			$this->log_activity($aksi . 'SK SIP Dokter', '', $this->session->userdata('username'), 'modul sdm: trans_penugasan_pegawai', 'sdm', $_SERVER['REMOTE_ADDR'], !empty($result['status']) ? '1' : '0');
		}
		echo json_encode($result);
	}

	public function saveSipDokterViaDip()
	{
		$result = array(
			'status' => FALSE,
			'msg' => 'Silakan pilih pegawai terlebih dahulu.'
		);

		$data = $this->input->post();
		if (!empty($data['kodePegawai'])) {

			$status = '0';
			if (!empty($data['statusAktifSipDokterViaDIP'])) {
				$status = '1';
			}
			$idTrans = $data['idTransSipDokterViaDIP'];
			$data['namaFileSipViaDIP'] = '';
			$data['namaFileVerifSipViaDIP'] = '';

			$files = $_FILES;
			if (!empty($files['fileDokumenSipViaDIP']['tmp_name'])) {
				/*
				  (
				  [name] => vladstudio_new_year_dev_1920x1440_signed.jpg
				  [type] => image/jpeg
				  [tmp_name] => A:\xampp\tmp\php9609.tmp
				  [error] => 0
				  [size] => 2028930
				  )
				 */
				$dataServer = getSettingFileSharingServer('upload_sip_dokter_sdm');

				if ($dataServer) {
					$file = $_FILES['fileDokumenSipViaDIP'];
					$tmpFile = $file['tmp_name'];
					$milliseconds = round(microtime(TRUE) * 1000);
					$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));

					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$result['status'] = TRUE;
						$result['msg'] = 'Data dokumen dan file berhasil disimpan.';

						$data['namaFileSipViaDIP'] = $fileName;
					} else {
						$result['msg'] = 'Error Dok SIP dengan pesan : '.$putFile['message'];

						echo json_encode($result);
						return FALSE;
					}
				} else {
					$result['msg'] = 'Pengaturan FTP Dokumen SIP tidak ditemukan. Data dokumen belum disimpan!';

					echo json_encode($result);
					return FALSE;
				}
			}

			if (!empty($files['fileDokumenVerifSipViaDIP']['tmp_name'])) {
				/*
				  (
				  [name] => vladstudio_new_year_dev_1920x1440_signed.jpg
				  [type] => image/jpeg
				  [tmp_name] => A:\xampp\tmp\php9609.tmp
				  [error] => 0
				  [size] => 2028930
				  )
				 */
				$dataServer = getSettingFileSharingServer('upload_verif_sip_dokter');

				if ($dataServer) {
					$file = $_FILES['fileDokumenVerifSipViaDIP'];
					$tmpFile = $file['tmp_name'];
					$milliseconds = round(microtime(TRUE) * 1000);
					$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));

					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$result['status'] = TRUE;
						$result['msg'] = 'Data dokumen dan file berhasil disimpan.';

						$data['namaFileVerifSipViaDIP'] = $fileName;
					} else {
						$result['msg'] = 'Error Dok Verif dengan pesan : '.$putFile['message'];

						echo json_encode($result);
						return FALSE;
					}
				} else {
					$result['msg'] = 'Pengaturan FTP Dokumen Verif tidak ditemukan. Data dokumen belum disimpan!';

					echo json_encode($result);
					return FALSE;
				}
			}


			if (empty($idTrans)) { // Create SIP Dokter.
				$result = $this->trans_penugasan_pegawai_model->addSipDokterViaDIP($data);
				$aksi = 'create';
			} else if (!empty($idTrans)) { // Update SIP Dokter.
				$result = $this->trans_penugasan_pegawai_model->updateSipDokterViaDIP($data);
				$aksi = 'update';
			}

			$this->log_activity($aksi . 'SK SIP Dokter', '', $this->session->userdata('username'), 'modul sdm: trans_penugasan_pegawai', 'sdm', $_SERVER['REMOTE_ADDR'], !empty($result['status']) ? '1' : '0');
		}
		echo json_encode($result);
	}

	public function verifSipDokter()
	{
		$idTrans = $_POST['idTrans'];
		$kodePegawai = $_POST['kodePegawai'];
		$cmd = $this->trans_penugasan_pegawai_model->verifSipDokter($idTrans, $kodePegawai);
		$return = array(
			'status'=>0,
			'msg'=>$cmd['msg'],
			'dataHistorySipDokter'=>array()
		);
		if($cmd['status']){
			$dataHistorySipDokter = $this->trans_penugasan_pegawai_model->getDataHistorySipDokter($kodePegawai);
			$result = $this->arrDataHistorySipDokter($dataHistorySipDokter);
			$return = array(
							'status'=>1,
							'msg'=>$cmd['msg'],
							'dataHistorySipDokter' => $result
						);
		}
		echo json_encode($return);
	}

	public function loadDataHistorySipDokter() {
		$result = array();

		if (!empty($_POST['kodePegawai'])) {
			$data = $this->trans_penugasan_pegawai_model->getDataHistorySipDokter($_POST['kodePegawai']);
			// Set Data
			$result = $this->arrDataHistorySipDokter($data);
		}
		echo json_encode($result);
	}

	public function arrDataHistorySipDokter($data) {
		$arrReData = array();

		if ($data != FALSE) {
			$i = 0;
			foreach ($data->result() as $row) {

				$editableRow = FALSE;
				if ($i == 0) {
					$editableRow = TRUE;
				}

				$arrReData[] = array(
					'idTrans' => $row->ID_TRANS,
					'kodePegawai' => !empty($row->KODE_PEGAWAI) ? $row->KODE_PEGAWAI : '',
					'noSuratVerif'=> !empty($row->NO_SURAT_VERIF) ? $row->NO_SURAT_VERIF : '',
					'noSk' => !empty($row->NO_SK) ? $row->NO_SK : '',
					'tglDitetapkanSk' => !empty($row->TGL_SK) ? ($row->TGL_SK) : '',
					'tglAwalBerlakuSk' => !empty($row->TGL_AWAL) ? ($row->TGL_AWAL) : '',
					'tglAkhirBerlakuSk' => !empty($row->TGL_AKHIR) ? ($row->TGL_AKHIR) : '',
					'kodeSpesialis' => !empty($row->KODE_SPESIALIS) ? ($row->KODE_SPESIALIS) : '',
					'spesialis' => !empty($row->NAMA_SPESIALIS) ? ($row->NAMA_SPESIALIS) : '',
					'namaKsm' => !empty($row->NAMA_SMF) ? ($row->NAMA_SMF) : '',
					'kodeKsm' => !empty($row->KODE_SMF) ? ($row->KODE_SMF) : '',
					'kodeSubKsm' => !empty($row->KODE_SUB_SMF) ? ($row->KODE_SUB_SMF) : '',
					'namaSubKsm' => !empty($row->NAMA_SUB_SMF) ? ($row->NAMA_SUB_SMF) : '',
					'statusAktif' => $row->STATUS_AKTIF,
					'labelStatusAktif' => $row->LABEL_STATUS_AKTIF,
					'editableRow' => $editableRow,
					'verif'=>$row->VERIF,
				);
				$i++;
			}
		}

		return $arrReData;
	}

	public function simpanDataCorpGrade() {
		$return = array(
			'status' => 0,
			'msg' => 'Data tidak disimpan. Belum ada pegawai yang dipilih.',
			'dataHistoryCorpGrade' => array()
		);

		if (!empty($_POST['kodePegawai'])) {
			$kodePegawai = $_POST['kodePegawai'];
			$data = $this->input->post('frmCorpGrade');

			$harus_diisi_nilai_grade_1 = FALSE;
			$harus_diisi_nilai_grade_2 = FALSE;
			$harus_diisi_nilai_grade_3 = FALSE;
			$harus_diisi_nilai_grade_4 = FALSE;

			//jika fix cost nilai grade tidak mandatory
			if($data['isFixCostCorpGrade1'] != '1'){
				$harus_diisi_nilai_grade_1 = TRUE;
			}
			if($data['isFixCostCorpGrade2'] != '1'){
				$harus_diisi_nilai_grade_2 = TRUE;
			}
			if($data['isFixCostCorpGrade3'] != '1'){
				$harus_diisi_nilai_grade_3 = TRUE;
			}
			if($data['isFixCostCorpGrade4'] != '1'){
				$harus_diisi_nilai_grade_4 = TRUE;
			}
			//end jika fix cost nilai grade tidak mandatory

			if($data['radioP1DipakaiCorpGrade'] == '1'){
				
				if((!$data['grade1CorpGrade'] || !$data['persenGrade1CorpGrade']) && $harus_diisi_nilai_grade_1){
					$return['msg'] = 'DATA BELUM DISIMPAN ! anda mencentang P1 Dipakai pada grade 1, maka Grade 1/Persentase Grade 1/Nilai Grade 1 wajib diisi';
					echo json_encode($return);
					return FALSE;
				}
			}
			elseif($data['radioP1DipakaiCorpGrade'] == '2'){
				if((!$data['grade2CorpGrade'] || !$data['persenGrade2CorpGrade']) && $harus_diisi_nilai_grade_2){
					$return['msg'] = 'DATA BELUM DISIMPAN ! anda mencentang P2 Dipakai pada grade 2, maka Grade 2/Persentase Grade 2/Nilai Grade 2 wajib diisi';
					echo json_encode($return);
					return FALSE;
				}
			}
			elseif($data['radioP1DipakaiCorpGrade'] == '3'){
				if((!$data['grade3CorpGrade'] || !$data['persenGrade3CorpGrade']) && $harus_diisi_nilai_grade_3){
					$return['msg'] = 'DATA BELUM DISIMPAN ! anda mencentang P3 Dipakai pada grade 3, maka Grade 3/Persentase Grade 3/Nilai Grade 3 wajib diisi';
					echo json_encode($return);
					return FALSE;
				}
			}
			elseif($data['radioP1DipakaiCorpGrade'] == '4'){
				if((!$data['grade4CorpGrade'] || !$data['persenGrade4CorpGrade']) && $harus_diisi_nilai_grade_4){
					$return['msg'] = 'DATA BELUM DISIMPAN ! anda mencentang P4 Dipakai pada grade 4, maka Grade 4/Persentase Grade 4/Nilai Grade 4 wajib diisi';
					echo json_encode($return);
					return FALSE;
				}
			}

			$data['radioTppDipakaiCorpGrade1'] = !empty($data['radioTppDipakaiCorpGrade1'])?$data['radioTppDipakaiCorpGrade1']:'';
			$data['radioTppDipakaiCorpGrade2'] = !empty($data['radioTppDipakaiCorpGrade2'])?$data['radioTppDipakaiCorpGrade2']:'';
			$data['radioTppDipakaiCorpGrade3'] = !empty($data['radioTppDipakaiCorpGrade3'])?$data['radioTppDipakaiCorpGrade3']:'';
			$data['radioTppDipakaiCorpGrade4'] = !empty($data['radioTppDipakaiCorpGrade4'])?$data['radioTppDipakaiCorpGrade4']:'';


			if($data['radioTppDipakaiCorpGrade1']){
				if(!$data['grade1CorpGrade'] || !$data['persenGrade1CorpGrade'] && $harus_diisi_nilai_grade_1){
					$return['msg'] = 'DATA BELUM DISIMPAN ! anda mencentang IS TPP pada grade 1, maka Grade 1/Persentase Grade 1/Nilai Grade 1 wajib diisi';
					echo json_encode($return);
					return FALSE;
				}
			}
			if($data['radioTppDipakaiCorpGrade2']){
				if(!$data['grade2CorpGrade'] || !$data['persenGrade2CorpGrade'] && $harus_diisi_nilai_grade_2){
					$return['msg'] = 'DATA BELUM DISIMPAN ! anda mencentang IS TPP pada grade 2, maka Grade 2/Persentase Grade 2/Nilai Grade 2 wajib diisi';
					echo json_encode($return);
					return FALSE;
				}
			}
			if($data['radioTppDipakaiCorpGrade3']){
				if(!$data['grade3CorpGrade'] || !$data['persenGrade3CorpGrade'] && $harus_diisi_nilai_grade_3){
					$return['msg'] = 'DATA BELUM DISIMPAN ! anda mencentang IS TPP pada grade 3, maka Grade 3/Persentase Grade 3/Nilai Grade 3 wajib diisi';
					echo json_encode($return);
					return FALSE;
				}
			}
			if($data['radioTppDipakaiCorpGrade4']){
				if(!$data['grade4CorpGrade'] || !$data['persenGrade4CorpGrade'] && $harus_diisi_nilai_grade_4){
					$return['msg'] = 'DATA BELUM DISIMPAN ! anda mencentang IS TPP pada grade 4, maka Grade 4/Persentase Grade 4/Nilai Grade 4 wajib diisi';
					echo json_encode($return);
					return FALSE;
				}
			}

			$data['radioTppDipakaiCorpGrade'] = '';
			if($data['radioTppDipakaiCorpGrade1']){
				$data['radioTppDipakaiCorpGrade'] .= $data['radioTppDipakaiCorpGrade1'].'|';
			}
			if($data['radioTppDipakaiCorpGrade2']){
				$data['radioTppDipakaiCorpGrade'] .= $data['radioTppDipakaiCorpGrade2'].'|';
			}
			if($data['radioTppDipakaiCorpGrade3']){
				$data['radioTppDipakaiCorpGrade'] .= $data['radioTppDipakaiCorpGrade3'].'|';
			}
			if($data['radioTppDipakaiCorpGrade4']){
				$data['radioTppDipakaiCorpGrade'] .= $data['radioTppDipakaiCorpGrade4'].'|';
			}

			$last_char = substr($data['radioTppDipakaiCorpGrade'], -1);
			if($last_char == '|'){
				$data['radioTppDipakaiCorpGrade'] = substr($data['radioTppDipakaiCorpGrade'], 0, -1);
			}

			$aksi = $data['hiddenAksiCorpGrade'];

			$noSk = $data['noSkCorpGrade'];
			$tanggalDitetapkan = $data['tanggalDitetapkanCorpGrade'];
			$grade1 = $data['grade1CorpGrade'];
			$grade2 = $data['grade2CorpGrade'];
			$grade3 = $data['grade3CorpGrade'];
			$grade4 = $data['grade4CorpGrade'];
			$persentaseGrade1 = str_replace(',','.', $data['persenGrade1CorpGrade']);
			$persentaseGrade2 = str_replace(',','.', $data['persenGrade2CorpGrade']);
			$persentaseGrade3 = str_replace(',','.', $data['persenGrade3CorpGrade']);
			$persentaseGrade4 = str_replace(',','.', $data['persenGrade4CorpGrade']);
			$nilaiGrade1 = str_replace(',','.',$data['nilaiGrade1CorpGrade']);
			$nilaiGrade2 = str_replace(',','.',$data['nilaiGrade2CorpGrade']);
			$nilaiGrade3 = str_replace(',','.',$data['nilaiGrade3CorpGrade']);
			$nilaiGrade4 = str_replace(',','.',$data['nilaiGrade4CorpGrade']);
			$nilaiJabatanPelayanan = $data['nilaiJabatanPelayananCorpGrade']?$data['nilaiJabatanPelayananCorpGrade']:"";
			$radioP1DipakaiCorpGrade = $data['radioP1DipakaiCorpGrade'];
			$radioTppDipakaiCorpGrade = $data['radioTppDipakaiCorpGrade'];
			$statusAktifCorpGrade = $data['statusAktifCorpGrade'];
			$userId = $this->session->userdata('userid');
			$isFixCost1 = $data['isFixCostCorpGrade1'];
			$isFixCost2 = $data['isFixCostCorpGrade2'];
			$isFixCost3 = $data['isFixCostCorpGrade3'];
			$isFixCost4 = $data['isFixCostCorpGrade4'];
			

			$duplikatTanggalDitetapkan = FALSE;
			$cmd = FALSE;
			$logAksi = '';
			if ($aksi == 'create') {
				if ($this->cekDuplikatTglDitetetapkanCorpGrade($kodePegawai, $tanggalDitetapkan) == FALSE) {
					$cmd = $this->trans_penugasan_pegawai_model->insertDataCorpGrade($kodePegawai, $noSk, $tanggalDitetapkan, $grade1, $grade2, $grade3, $grade4, $persentaseGrade1, $persentaseGrade2, $persentaseGrade3, $persentaseGrade4, $nilaiGrade1, $nilaiGrade2, $nilaiGrade3, $nilaiGrade4, $nilaiJabatanPelayanan, $radioP1DipakaiCorpGrade, $radioTppDipakaiCorpGrade, $statusAktifCorpGrade, $userId, $isFixCost1, $isFixCost2, $isFixCost3, $isFixCost4);
				} else {
					$duplikatTanggalDitetapkan = TRUE;
				}
				$logAksi = 'tambah';
			} else if ($aksi == 'update') {
				$idTrans = $data['hiddenIdTransCorpGrade'];
				$cmd = $this->trans_penugasan_pegawai_model->updateDataCorpGrade($idTrans, $kodePegawai, $noSk, $tanggalDitetapkan, $grade1, $grade2, $grade3, $grade4, $persentaseGrade1, $persentaseGrade2, $persentaseGrade3, $persentaseGrade4, $nilaiGrade1, $nilaiGrade2, $nilaiGrade3, $nilaiGrade4, $nilaiJabatanPelayanan, $radioP1DipakaiCorpGrade, $radioTppDipakaiCorpGrade, $statusAktifCorpGrade, $userId, $isFixCost1, $isFixCost2, $isFixCost3, $isFixCost4);
				$logAksi = 'ubah';
			}

			if ($cmd) {
				$isSukses = '1';
				$msg = 'Data berhasil disimpan.';
			} else {
				$isSukses = '0';
				if ($duplikatTanggalDitetapkan) {
					$msg = "Data tidak disimpan. Tanggal ditetapkan SK pegawai bersangkutan sudah ada di database.";
				} else {
					$msg = 'Data belum disimpan. Terjadi kesalahan saat proses penyimpanan.';
				}
			}

			$this->log_activity('simpan (' . $logAksi . ') copr grade', '', $this->session->userdata('username'), 'modul sdm: trans_penugasan_pegawai', 'sdm', $_SERVER['REMOTE_ADDR'], $isSukses);

			$dataHistoryCorpGrade = $this->trans_penugasan_pegawai_model->getDataHistoryCorpGrade($kodePegawai);
			$arrData = $this->arrDataHistoryCorpGrade($dataHistoryCorpGrade);

			$return = array(
				'status' => $isSukses,
				'msg' => $msg,
				'dataHistoryCorpGrade' => $arrData
			);
		}
		echo json_encode($return);
	}

	public function arrDataHistoryCorpGrade($data) {
		$arrReData = array();
		if ($data->num_rows() > 0) {
			$i = 0;
			foreach ($data->result() as $row) {
				$editableRow = FALSE;
				if ($i == 0) {
					$editableRow = TRUE;
				}

				$tppdipakai1 = '';
				$tppdipakai2 = '';
				$tppdipakai3 = '';
				$tppdipakai4 = '';

				$strpos1 = strpos($row->TCGP_FIELD_TPP_DIPAKAI, '1');
				$strpos2 = strpos($row->TCGP_FIELD_TPP_DIPAKAI, '2');
				$strpos3 = strpos($row->TCGP_FIELD_TPP_DIPAKAI, '3');
				$strpos4 = strpos($row->TCGP_FIELD_TPP_DIPAKAI, '4');


				if(strval($strpos1) !== ''){ 
					$tppdipakai1 = '1';
				}
				if(strval($strpos2) !== ''){ 
					$tppdipakai2 = '2';
				}
				if(strval($strpos3) !== ''){ 
					$tppdipakai3 = '3';
				}
				if(strval($strpos4) !== ''){ 
					$tppdipakai4 = '4';
				}

				$arrReData[] = array(
					'id' => $row->TCGP_ID,
					'kodePegawai' => $row->MST_PEGAWAI_MPG_KODE,
					'noSk' => $row->TCGP_NO_SK,
					'tglDitetapkanSk' => $row->TCGP_TGL_SK,
					'grade1CorpGradeKode' => $row->REF_CORP_GRADE_RCG_KODE1,
					'grade1CorpGradeText' => $row->RCG_NAMA1,
					'grade2CorpGradeKode' => $row->REF_CORP_GRADE_RCG_KODE2,
					'grade2CorpGradeText' => $row->RCG_NAMA2,
					'grade3CorpGradeKode' => $row->REF_CORP_GRADE_RCG_KODE3,
					'grade3CorpGradeText' => $row->RCG_NAMA3,
					'grade4CorpGradeKode' => $row->REF_CORP_GRADE_RCG_KODE4,
					'grade4CorpGradeText' => $row->RCG_NAMA4,
					'persentaseCorpGrade1' => $row->TCGP_PROSENTASE_RCG1,
					'persentaseCorpGrade2' => $row->TCGP_PROSENTASE_RCG2,
					'persentaseCorpGrade3' => $row->TCGP_PROSENTASE_RCG3,
					'persentaseCorpGrade4' => $row->TCGP_PROSENTASE_RCG4,
					'nilaiCorpGrade1' => $row->TCGP_VALUE_GRADE1,
					'nilaiCorpGrade2' => $row->TCGP_VALUE_GRADE2,
					'nilaiCorpGrade3' => $row->TCGP_VALUE_GRADE3,
					'nilaiCorpGrade4' => $row->TCGP_VALUE_GRADE4,
					'nilaiJabatanPelayanan' => $row->TCGP_VALUE_GRADE_PELAYANAN,
					'p1dipakai' => $row->TCGP_FIELD_P1_DIPAKAI,
					'tppdipakai1' => $tppdipakai1,
					'tppdipakai2' => $tppdipakai2,
					'tppdipakai3' => $tppdipakai3,
					'tppdipakai4' => $tppdipakai4,
					'statusAktif' => $row->TCGP_ISAKTIF,
					'isFixCost1'=> $row->TCGP_IS_FIXED_COST1,
					'isFixCost2'=> $row->TCGP_IS_FIXED_COST2,
					'isFixCost3'=> $row->TCGP_IS_FIXED_COST3,
					'isFixCost4'=> $row->TCGP_IS_FIXED_COST4,
					'isFixCostText1'=> $row->TCGP_IS_FIXED_COST_TEXT1,
					'isFixCostText2'=> $row->TCGP_IS_FIXED_COST_TEXT2,
					'isFixCostText3'=> $row->TCGP_IS_FIXED_COST_TEXT3,
					'isFixCostText4'=> $row->TCGP_IS_FIXED_COST_TEXT4,
					'editableRow' => $editableRow
				);
				$i++;
			}
		}
		return $arrReData;
	}

	public function loadDataHistoryCorpGrade($fromLocal = false) {
		$return = array(
			'dataHistoryCorpGrade' => array()
		);
		if (!empty($_POST['kodePegawai'])) {
			$kodePegawai = $_POST['kodePegawai'];
			$dataHistoryCorpGrade = $this->trans_penugasan_pegawai_model->getDataHistoryCorpGrade($kodePegawai);
			$arrData = $this->arrDataHistoryCorpGrade($dataHistoryCorpGrade);
			$return = array(
				'dataHistoryCorpGrade' => $arrData
			);
		}
		if($fromLocal){
			return $return;
		}
		else{
			echo json_encode($return);
		}
	}

	public function cekDuplikatTglDitetetapkanCorpGrade($kodePegawai, $tgl) {
		$status = $this->trans_penugasan_pegawai_model->duplikatTglDitetetapkanCorpGrade($kodePegawai, $tgl);
		return $status;
	}

	public function simpanDataJabFungsional() {
		$response = array(
			'status' => 0,
			'msg' => 'Data tidak disimpan. Belum ada pegawai yang dipilih.',
			'data' => array()
		);

		$postData = $_POST;
		if (!empty($_POST['kodePegawai'])) {
			$files = $_FILES;
			if (!empty($files['fileDokumenJabfung']['tmp_name'])) {
				$dataServer = getSettingFileSharingServer('upload_skjabfung');

				if ($dataServer) {
					$file = $_FILES['fileDokumenJabfung'];
					$tmpFile = $file['tmp_name'];
					$milliseconds = round(microtime(TRUE) * 1000);
					$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));

					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$response['status'] = TRUE;
						$response['msg'] = 'Data dokumen dan file berhasil disimpan.';

						$postData['namaFile'] = $fileName;
					} else {
						$response['msg'] = $putFile['message'];

						echo json_encode($response);
						return FALSE;
					}
				} else {
					$response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';

					echo json_encode($response);
					return FALSE;
				}
			}

			$saveState = $this->trans_penugasan_pegawai_model->saveTransJabFungsional($postData);

			$this->log_activity($postData['hiddenAksiJabFungsional'] . ' trans_jab_fungsional_peg', '', $this->session->userdata('username'), 'modul sdm: trans_penugasan_pegawai', 'sdm', $_SERVER['REMOTE_ADDR'], $saveState);

			if ($saveState == FALSE) {
				$response['msg'] = 'Data belum disimpan. Terjadi kesalahan saat melakukan proses penyimpanan.';
			} else {
				$response['status'] = 1;
				$response['msg'] = 'Data berhasil disimpan.';
				$response['dataHistoryJabFungsional'] = $this->trans_penugasan_pegawai_model->getDataHistoryJabFungsional($postData['kodePegawai']);
			}
		}

		echo json_encode($response);
	}

	function loadDataHistoryJabFungsional($fromLocal = false) {
		$response = array(
			'dataHistoryJabFungsional' => array()
		);
		if (!empty($_POST['kodePegawai'])) {
			$kodePegawai = $_POST['kodePegawai'];
			$response['dataHistoryJabFungsional'] = $this->trans_penugasan_pegawai_model->getDataHistoryJabFungsional($kodePegawai);
		}
		if($fromLocal){
			return $response;
		}
		else{	
			echo json_encode($response);
		}
	}

	public function listMstUnitJabFungsional() {
		if (!empty($_POST['q'])) {
			$key = $_POST['q'];
			$retval = array();
			$data = $this->trans_penugasan_pegawai_model->listMstUnitJabFungsional($key);
			foreach ($data as $row) {
				$retval[] = array(
					'id' => $row['MSU_KODE'],
					'text' => $row['MSU_NAMA'],
				);
			}
			echo json_encode($retval);
		}
	}

	public function jabFungIsExist()
	{
		$idTransJabFungsional = $this->input->post('idTransJabFungsional');
		$refJabFung = $this->input->post('refJabFung');
		$MST_UNIT_MSU_KODE = $this->input->post('MST_UNIT_MSU_KODE');
		$cek = $this->trans_penugasan_pegawai_model->jabFungIsExist($idTransJabFungsional, $refJabFung, $MST_UNIT_MSU_KODE);
		
		echo json_encode($cek);
	}

	public function getJabFungByRJJABF()
	{
		$kategoriJabfung = $this->input->post('kategoriJabfung');
		$jabFung = $this->trans_penugasan_pegawai_model->getJabFungByRJJABF($kategoriJabfung);
		$optJabFung = '';
		foreach ($jabFung as $key => $value) {
			$optJabFung = '<option value="'.$value['RJJABF_KODE'].'">'.$value['RJJABF_NAMA'].'</option>';
		}
		$msg = '';
		if($optJabFung == ''){
			$msg = 'Jabatan Fungsional berdasarkan kategori jabatan yang anda pilih tidak ditemukan.';
		}
		$res = array('optJabFung'=>$optJabFung,
						'msg'=>$msg);
		echo json_encode($res);
	}

	public function listJenisJabatanFungsional()
	{
		$kategoriJabatanJabFungsional = $this->input->post('kategoriJabatanJabFungsional');
		$q = $this->input->post('q');
		$jabFung = $this->trans_penugasan_pegawai_model->listJenisJabatanFungsional($q, $kategoriJabatanJabFungsional);
		$retval = array();
		foreach ($jabFung as $row) {
				$retval[] = array(
					'id' => $row['RJJABF_KODE'],
					'text' => $row['RJJABF_NAMA'],
				);
			}
		echo json_encode($retval);
	}

	public function simpanDataDokterSpesialis() {
		$response = array(
			'status' => 0,
			'msg' => 'Data tidak disimpan. Belum ada pegawai yang dipilih.',
			'data' => array()
		);

		if (!empty($_POST['kodePegawai'])) {
			$postData = $_POST;
			$saveState = $this->trans_penugasan_pegawai_model->saveDokterSpesialis($postData);

			$this->log_activity($postData['frmDokterSpesialis']['hiddenAksiDokterSpesialis'] . ' mst_dokter_spesialis', '', $this->session->userdata('username'), 'modul sdm: trans_penugasan_pegawai', 'sdm', $_SERVER['REMOTE_ADDR'], $saveState);

			if ($saveState == FALSE) {
				$response['msg'] = 'Data belum disimpan. Terjadi kesalahan saat melakukan proses penyimpanan.';
			} else {
				$response['status'] = 1;
				$response['msg'] = 'Data berhasil disimpan.';
				$response['dataHistoryDokterSpesialis'] = $this->trans_penugasan_pegawai_model->getDataHistoryDokterSpesialis($postData['kodePegawai']);
			}
		}

		echo json_encode($response);
	}

	function loadDataHistoryDokterSpesialis() {
		$response = array(
			'dataHistoryDokterSpesialis' => array()
		);
		if (!empty($_POST['kodePegawai'])) {
			$kodePegawai = $_POST['kodePegawai'];
			$response['dataHistoryDokterSpesialis'] = $this->trans_penugasan_pegawai_model->getDataHistoryDokterSpesialis($kodePegawai);
		}
		echo json_encode($response);
	}

	public function verifGolonganPegawai()
	{
		$return = array(
						'status'=>0,
						'msg'=>'Terjadi Gagal Verifikasi.',
						'dataHistoryGolonganPegawai'=>array()
					);
		$idTrans = $_POST['idTrans'];
		$kodePegawai = $_POST['kodePegawai'];
		$cmd = $this->trans_penugasan_pegawai_model->verifGolonganPegawai($idTrans);
		if($cmd['status']){
			$dataHistoryGolonganPegawai = $this->trans_penugasan_pegawai_model->getDataHistoryGolonganPegawai($kodePegawai);
			$return = array(
							'status'=>1,
							'msg'=>$cmd['msg'],
							'dataHistoryGolonganPegawai' => $dataHistoryGolonganPegawai
						);
		}
		echo json_encode($return);
	}

	function simpanDataGolonganPegawai() {
		$response = array(
			'status' => 0,
			'msg' => 'Data tidak disimpan. Belum ada pegawai yang dipilih.',
			'dataHistoryGolonganPegawai' => array()
		);

		$postData = $_POST;

		$postData['namaFile'] = '';
		$postData['namaFileNotaBKN'] = '';

		if (!empty($_POST['kodePegawai'])) {
			$files = $_FILES;
			if (!empty($files['fileSKKenaikanPangkat']['tmp_name'])) {
				$dataServer = getSettingFileSharingServer('upload_skkenaikanpangkat');

				if ($dataServer) {
					$file = $_FILES['fileSKKenaikanPangkat'];
					$tmpFile = $file['tmp_name'];
					$milliseconds = round(microtime(TRUE) * 1000);
					$fileName = $milliseconds . '_' .$_POST['kodePegawai'].'_'.date('Y-m-d-his').str_replace(" ", "_", strtolower($file['name']));

					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$response['status'] = TRUE;
						$response['msg'] = 'Data dokumen dan file berhasil disimpan.';

						$postData['namaFile'] = $fileName;
					} else {
						$response['msg'] = $putFile['message'];

						echo json_encode($response);
						return FALSE;
					}
				} else {
					$response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';

					echo json_encode($response);
					return FALSE;
				}
			}
			if (!empty($files['fileNotaBkn']['tmp_name'])) {
				$dataServer = getSettingFileSharingServer('upload_nota_bkn');

				if ($dataServer) {
					$file = $_FILES['fileNotaBkn'];
					$tmpFile = $file['tmp_name'];
					$milliseconds = round(microtime(TRUE) * 1000);
					$filetype = $this->getFileType($file['name']);

					if ($filetype != 'gif' && $filetype != 'png' && $filetype != 'jpg' && $filetype != 'jpeg' && $filetype != 'pdf') {
						$response['msg'] = 'Gagal Simpan !! File hanya boleh bertipe gif, png, jpg, jpeg, pdf';

						echo json_encode($response);
						return FALSE;
					}
					$fileName = 'nota_bkn_'.$_POST['kodePegawai'].'_'.date('Y-m-d-his').'.'.$filetype;

					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$response['status'] = TRUE;
						$response['msg'] = 'Data dokumen dan file berhasil disimpan.';

						$postData['namaFileNotaBKN'] = $fileName;
					} else {
						$response['msg'] = $putFile['message'];

						echo json_encode($response);
						return FALSE;
					}
				} else {
					$response['msg'] = 'Pengaturan FTP Nota BKN tidak ditemukan. Data dokumen belum disimpan!';

					echo json_encode($response);
					return FALSE;
				}
			}

			//hitung masa jabatan agar satuannya bulan
			if( !is_numeric($postData['tahunMJSKKenaikanPangkat']) ){
				$postData['tahunMJSKKenaikanPangkat'] = 0;
			}
			if( !is_numeric($postData['bulanMJSKKenaikanPangkat']) ){
				$postData['bulanMJSKKenaikanPangkat'] = 0;
			}
			$postData['TGP_MASA_JABATAN'] = ($postData['tahunMJSKKenaikanPangkat']*12)+$postData['bulanMJSKKenaikanPangkat'];

			$postData['is_auto_verif_data_sdm'] = '0';
			$link = $this->input->post('link');
			$arr_kode_unit = explode('#', $this->session->userdata('unit_satker_user'));
			$is_auto_verif = $this->isAutoVerif($link, $arr_kode_unit);

			if($is_auto_verif AND $postData['hiddenIdTransGolonganPegawai'] == ''){
				$postData['is_auto_verif_data_sdm'] = '1';
			}
			$saveState = $this->trans_penugasan_pegawai_model->saveTransGolonganPegawai($postData);

			$this->log_activity($postData['hiddenAksiGolonganPegawai'] . '  trans_golongan_pegawai', '', $this->session->userdata('username'), 'modul sdm: trans_penugasan_pegawai', 'sdm', $_SERVER['REMOTE_ADDR'], $saveState);

			if ($saveState == FALSE) {
				$response['msg'] = 'Data belum disimpan. Terjadi kesalahan saat melakukan proses penyimpanan.';
			} else {
				$response['status'] = 1;
				$response['msg'] = 'Data berhasil disimpan.';
				$response['dataHistoryGolonganPegawai'] = $this->trans_penugasan_pegawai_model->getDataHistoryGolonganPegawai($postData['kodePegawai']);
			}
		}

		echo json_encode($response);
	}

	function loadDataHistoryGolonganPegawai($fromLocal = false) {
		$response = array(
			'dataHistoryGolonganPegawai' => array()
		);
		if (!empty($_POST['kodePegawai'])) {
			$kodePegawai = $_POST['kodePegawai'];
			$response['dataHistoryGolonganPegawai'] = $this->trans_penugasan_pegawai_model->getDataHistoryGolonganPegawai($kodePegawai);
		}
		if($fromLocal){
			return $response;
		}
		else{
			echo json_encode($response);
		}
	}

	function loadSpesialisasiDokter() {
		$response = array();
		if (!empty($_POST['kodePegawai'])) {
			$kodePegawai = $_POST['kodePegawai'];
			$response = $this->trans_penugasan_pegawai_model->getLastSpesialisByKodePegawai($kodePegawai);
		}

		echo json_encode($response);
	}

	public function getArrOptionKonsultan($data) {
		$optionKonsultan = array();
		if ($data->num_rows() > 0) {
			foreach ($data->result() as $row) {

				$optionKonsultan[] = array(
					'konsultanKode' => $row->RJKONS_KODE,
					'konsultanText' => $row->RJKONS_NAMA
				);
			}
		}
		return $optionKonsultan;
	}

	function listKonsultan() {
		$key = $_GET['q'];

		$data = $this->trans_penugasan_pegawai_model->getKonsultanByParams($key);

		if ($data->num_rows() > 0) {
			foreach ($data->result() as $row) {
				$result[] = array(
					'id' => $row->RJKONS_KODE,
					'text' => $row->RJKONS_NAMA
				);
			}
		} else {
			$result[] = array(
				'id' => '',
				'text' => $key
			);
		}

		echo json_encode($result);
	}

	function tambahRefKonsultan() {
		$response['id'] = '';
		$response['text'] = '';
		$response['msg'] = 'Parameter yang dikirim tidak valid.';

		if (!empty($_POST['refText'])) {
			$key = $_POST['refText'];

			$existKonsultan = $this->trans_penugasan_pegawai_model->existKonsultan($key);


			if (!$existKonsultan) {
				$save = $this->trans_penugasan_pegawai_model->saveRefKonsultan($key);
				if ($save) {
					$response['id'] = $save->RJKONS_KODE;
					$response['text'] = $save->RJKONS_NAMA;
					$response['msg'] = 'Referensi Jenis Konsultan berhasil disimpan';
				} else {
					$response['msg'] = 'Data belum berhasil disimpan';
				}
			} else {
				$response['msg'] = 'Referensi Jenis Konsultan sudah ada.';
			}
		}

		echo json_encode($response);
	}

	function removeSipDokter() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid!',
			'data' => array()
		);

		$postData = $this->input->post();
		if (!empty($postData['idTrans']) && !empty($postData['kodePegawai'])) {

			$hapus = $this->trans_penugasan_pegawai_model->dbRemoveSipDokter($postData);

			if ($hapus) {
				$response['status'] = TRUE;
				$response['msg'] = 'Data SIP Dokter berhasil dihapus.';

				$kodePegawai = $postData['kodePegawai'];
				$data = $this->trans_penugasan_pegawai_model->getDataHistorySipDokter($kodePegawai);

				$result = $this->arrDataHistorySipDokter($data);
				$response['data'] = $result;
			} else {
				$response['msg'] = 'Terjadi kesalahan saat memproses Data. SIP Dokter belum berhasil dihapus.';
			}
		}

		echo json_encode($response);
	}

	public function simpan_target_skor() {
		$response = array(
			'status' => 0,
			'msg' => 'Data tidak disimpan. Belum ada pegawai yang dipilih dan lengkap isian form target skor',
			'data' => array()
		);
		if (!empty($_POST['kodePegawai']) && !empty($_POST['frm'])) {
			$form = $_POST['frm'];
			$dataTarget = array(
				'kodePegawai' => $_POST['kodePegawai'],
				'idTrans' => !empty($form['hiddenIdTransTargetSkor']) ? $form['hiddenIdTransTargetSkor'] : NULL,
				'skorUsulan' => !empty($form['skorUsulanTargetSkor']) ? $form['skorUsulanTargetSkor'] : NULL,
				'skorDisetujui' => !empty($form['skorDisetujuiTargetSkor']) ? $form['skorDisetujuiTargetSkor'] : NULL,
				'tglAwal' => !empty($form['tglAwalBerlakuTargetSkor']) ? $form['tglAwalBerlakuTargetSkor'] : NULL,
				'tglAkhir' => !empty($form['tglAkhirBerlakuTargetSkor']) ? $form['tglAkhirBerlakuTargetSkor'] : NULL,
				'statusAktif' => !empty($form['statusAktifTargetSkor']) ? '1' : '0',
			);
			$saveSkor = $this->trans_penugasan_pegawai_model->saveTargetSkor($dataTarget);

			$this->log_activity('target_skor_dokter', '', $this->session->userdata('username'), 'modul sdm: trans_penugasan_pegawai', 'sdm', $_SERVER['REMOTE_ADDR'], $saveSkor['status']);

			if ($saveSkor['status'] == FALSE) {
				$response['msg'] = !empty($saveSkor['msg']) ? $saveSkor['msg'] : 'Data belum disimpan. Terjadi kesalahan saat melakukan proses penyimpanan.';
			} else {
				$response['status'] = 1;
				$response['msg'] = 'Data berhasil disimpan.';
				$dataTargetSkor = $this->trans_penugasan_pegawai_model->dataTargetSkorByPegawai($_POST['kodePegawai']);
				if(empty($dataTargetSkor)){
					$response['data'] = array();
				}
				else{
					$response['data'] = $dataTargetSkor;	
				}
			}
		}
		echo json_encode($response);
	}

	public function load_data_target_skor() {
		$result = array(
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['kodePegawai'])) {
			$dataTargetSkor = $this->trans_penugasan_pegawai_model->dataTargetSkorByPegawai($_POST['kodePegawai']);
			if (!empty($dataTargetSkor)) {
				$result['data'] = $dataTargetSkor;
				$result['msg'] = 'Data target skor sebanyak ' . count($dataTargetSkor);
			} else {
				$result['msg'] = 'Tidak ada data target skor';
			}
		}
		echo json_encode($result);
	}

	public function previewFileSkKetenagakerjaan()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['TKTK_ID'])) {
			$data = $this->trans_penugasan_pegawai_model->getDataSkKetenagakerjaanByParam($post);
			
			if ($data) {
				$row = $data;
				$namaFile = $row['TKTK_FILE'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_skketenagakerjaan', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}

	public function previewFileKredensialPegawai()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['idKredensial'])) {
			$data = $this->trans_penugasan_pegawai_model->getFileKredensialPegawai($post);
			
			if ($data) {
				$row = $data;
				$namaFile = $row['TKREDP_FILE_KREDENSIAL'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_kredensial_ketenagakerjaan', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}

	public function previewFileRekomendasiKredensialPegawai()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['idKredensial'])) {
			$data = $this->trans_penugasan_pegawai_model->getFileRekomendasiKredensialPegawai($post);
			
			if ($data) {
				$row = $data;
				$namaFile = $row['TKREDP_FILE_REKOMENDASI'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_rekomendasi_kredensial_pegawai', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}

	public function previewFileVerifKetenagakerjaan()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['TKTK_ID'])) {
			$data = $this->trans_penugasan_pegawai_model->getFileVerifKetenagakerjaanByParam($post);
			
			if ($data) {
				$row = $data;
				$namaFile = $row['TKTK_FILE_VERIF'];
				// $namaFile = $row['TKREDP_FILE_REKOMENDASI'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					
					$response['mediaType'] = $mediaType;
					// $content = @getContentFileServer('upload_rekomendasi_kredensial_pegawai', $namaFile, 'Content-Type: '. $mediaType);
					$content = @getContentFileServer('upload_verif_skketenagakerjaan', $namaFile, 'Content-Type: '. $mediaType);
					
					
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
		}
	}

	public function previewFileKredensialKetenagakerjaan()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['TKTK_ID'])) {
			$data = $this->trans_penugasan_pegawai_model->getFileKredensialKetenagakerjaanByParam($post);
			
			if ($data) {
				$row = $data;
				$namaFile = $row['TKTK_FILE_KREDENSIAL'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_kredensial_ketenagakerjaan', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}
	

	public function previewFileSkPenugasan()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['tup_id'])) {
			$data = $this->trans_penugasan_pegawai_model->getDataSkPenugasanByParam($post);
			
			if ($data) {
				$row = $data;
				$namaFile = $row['TUP_FILE'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_skpenugasan', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}

	public function previewFileSkPenugasanLain()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['tup_id'])) {
			$data = $this->trans_penugasan_pegawai_model->getDataSkPenugasanByParam($post);
			
			if ($data) {
				$row = $data;
				$namaFile = $row['TUP_FILE_DOUBLE_PENEMPATAN'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_skpenugasan', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}


	public function previewFileSipDokter() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['idTrans'])) {
			$data = $this->trans_penugasan_pegawai_model->getDataSipDokterByParams($post);
			if ($data->num_rows() > 0) {
				$row = $data->row();
				$namaFile = $row->TSD_FILE;
				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_sip_dokter_sdm', $namaFile, 'Content-Type: '. $mediaType);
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
		}
	}
	public function previewFileVerifSipDokter() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['idTrans'])) {
			$data = $this->trans_penugasan_pegawai_model->getDataSipDokterByParams($post);
			if ($data->num_rows() > 0) {
				$row = $data->row();
				$namaFile = $row->TSD_FILE_VERIF;

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_verif_sip_dokter', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}
	public function previewFileSKJabfung() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['TJFPEG_ID'])) {
			$data = $this->trans_penugasan_pegawai_model->getFileJabfung($post);
			if ($data) {
				$namaFile = $data['FILE_JABFUNG'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_skjabfung', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}
	
	public function previewFileSkJabstruk()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['TJSPEG_ID'])) {
			$data = $this->trans_penugasan_pegawai_model->getFileJabstruk($post);
			if ($data) {
				$namaFile = $data['TJSPEG_FILE'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_skjabstruk', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}
	
	public function previewFilePenghargaanPegawai()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['TPENGP_ID'])) {
			$data = $this->trans_penugasan_pegawai_model->getFilePenghargaanPegawai($post);
			if ($data) {
				$namaFile = $data['RJPENG_FILE'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_penghargaan_pegawai', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}

	public function previewFileIjinBelajar()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['TPENPEG_ID'])) {
			$data = $this->trans_penugasan_pegawai_model->getFileIjinBelajar($post);
			if ($data) {
				$namaFile = $data['TPENPEG_FILE_SURAT_TUGAS_IBEL'];
				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_file_status_belajar_riwpen', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}

	public function previewFileUploadGelarPendidikan()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['TPENPEG_ID'])) {
			$data = $this->trans_penugasan_pegawai_model->getFileUploadGelarPendidikan($post);
			if ($data) {
				$namaFile = $data['TPENPEG_FILE_GELAR'];
				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_file_pendidikan_uploadGelar', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}
	
	
	public function jabStrukIsExist()
	{	
		$idTransJabatanStruktural = $this->input->post('idTransJabatanStruktural');
		$refJabStruk = $this->input->post('refJabStruk');
		$MST_UNIT_MSU_KODE = $this->input->post('MST_UNIT_MSU_KODE');
		$cek = $this->trans_penugasan_pegawai_model->jabStrukIsExist($idTransJabatanStruktural, $refJabStruk, $MST_UNIT_MSU_KODE);
		
		echo json_encode($cek);
	}

	public function previewFileIjazah()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['TPENPEG_ID'])) {
			$data = $this->trans_penugasan_pegawai_model->getFileIjazahName($post);
			
			if ($data) {
				$row = $data;
				$namaFile = $row['TPENPEG_FILE'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_ijazah', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}

	public function previewFileVerifIjazah()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['TPENPEG_ID'])) {
			$data = $this->trans_penugasan_pegawai_model->getFileVerifIjazahName($post);
			
			if ($data) {
				$row = $data;
				$namaFile = $row['TPENPEG_FILE_VERIF'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_verif_ijazah', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}

	public function previewFileStr()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['TSTRP_ID'])) {
			$data = $this->trans_penugasan_pegawai_model->getFileStr($post);
			
			if ($data) {
				$row = $data;
				$namaFile = $row['TSTRP_FILE'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_str', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}

	public function previewFileVerifStr()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['TSTRP_ID'])) {
			$data = $this->trans_penugasan_pegawai_model->getFileStr($post);
			
			if ($data) {
				$row = $data;
				$namaFile = $row['TSTRP_FILE_VERIF'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_verif_str', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}

	public function previewFileSKKenaikanPangkat()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['idTrans'])) {
			$data = $this->trans_penugasan_pegawai_model->getFileSKKenaikanPangkat($post);
			
			if ($data) {
				$row = $data;
				$namaFile = $row['TGP_FILE_SK'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_skkenaikanpangkat', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}

	public function previewFileNotaBkn()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['idTrans'])) {
			$data = $this->trans_penugasan_pegawai_model->getFileNotaBkn($post);
			
			if ($data) {
				$row = $data;
				$namaFile = $row['TGP_FILE_NOTA_BKN'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_nota_bkn', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}

	public function getDakepegById()
	{
		$transId = $this->input->post('transId');
		$data = $this->trans_penugasan_pegawai_model->getDakepegById($transId);
		echo json_encode($data);
	}

	public function previewFotoDakepeg()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['MKP_KODE'])) {
			$data = $this->trans_penugasan_pegawai_model->getFileFotoDakepeg($post);
			
			if ($data) {
				$row = $data;
				$namaFile = $row['MKP_FOTO'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_foto_keluarga_pegawai', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}
	public function previewFileIdentitasDakepeg()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['MKP_KODE'])) {
			$data = $this->trans_penugasan_pegawai_model->getFileIdentitasDakepeg($post);
			
			if ($data) {
				$row = $data;
				$namaFile = $row['MKP_FILE_IDENTITAS'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_identitas_keluarga_pegawai', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}
	public function previewFileAktaLahirDakepeg()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['MKP_KODE'])) {
			$data = $this->trans_penugasan_pegawai_model->getFileAktaLahirDakepeg($post);
			
			if ($data) {
				$row = $data;
				$namaFile = $row['MKP_FILE_AKTA_LAHIR'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_akta_kelahiran_keluarga_pegawai', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}
	public function previewFileBPJSDakepeg()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['MKP_KODE'])) {
			$data = $this->trans_penugasan_pegawai_model->getFileBPJSDakepeg($post);
			
			if ($data) {
				$row = $data;
				$namaFile = $row['MKP_FILE_BPJS'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_bpjs_keluarga_pegawai', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}
	public function previewFileAktaNikahDakepeg()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['MKP_KODE'])) {
			$data = $this->trans_penugasan_pegawai_model->getFileAktaNikahDakepeg($post);
			
			if ($data) {
				$row = $data;
				$namaFile = $row['MKP_FILE_AKTA_NIKAH'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_akta_nikah_keluarga_pegawai', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}
	public function previewFileNPWPDakepeg()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['MKP_KODE'])) {
			$data = $this->trans_penugasan_pegawai_model->getFileNPWPDakepeg($post);
			
			if ($data) {
				$row = $data;
				$namaFile = $row['MKP_FILE_NPWP'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_npwp_keluarga_pegawai', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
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

	public function getSubSmfByParams($paramsLocal = '') {
		$response = array(
			'data' => array()
		);
		if($paramsLocal != ''){
			$params = array('kodeSmf'=>$paramsLocal);
		}
		else{
			$params = $this->input->get();
		}

		if (!empty($params['kodeSmf'])) {

			$data = $this->trans_penugasan_pegawai_model->dbGetSubSmfByParams($params);
			if ($data->num_rows() > 0) {
				$result = $data->result_array();

				if (count($result) > 1) {
					array_unshift($result, array('id' => '', 'text' => '...'));
				}
				$response['data'] = $result;
			}
		}

		if($paramsLocal != ''){
			return $response;
		}
		else{
			echo json_encode($response);
		}
	}
	public function getKFKByParams($paramsLocal = '') {
		$response = array(
			'data' => array()
		);
		if($paramsLocal != ''){
			$params = array('kodeAreaKeperawatan'=>$paramsLocal);
		}
		else{
			$params = $this->input->get();
		}

		if (!empty($params['kodeAreaKeperawatan'])) {

			$data = $this->trans_penugasan_pegawai_model->dbGetKFKByParams($params);
			if ($data->num_rows() > 0) {
				$result = $data->result_array();

				if (count($result) > 1) {
					array_unshift($result, array('id' => '', 'text' => '...'));
				}
				$response['data'] = $result;
			}
		}

		if($paramsLocal != ''){
			return $response;
		}
		else{
			echo json_encode($response);
		}
	}

	/* SPK DOKTER. */

	public function saveSpkDokter() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Silakan pilih pegawai terlebih dahulu.'
		);

		$data = $this->input->post();
		if (!empty($data['kodePegawai'])) {

			$status = '0';
			if (!empty($data['statusAktifSpkDokter'])) {
				$status = '1';
			}
			
			$data['namaFileSpk'] = '';

			$files = $_FILES;
			if (!empty($files['fileDokumenSpkDokter']['tmp_name'])) {
				/*
				  (
				  [name] => vladstudio_new_year_dev_1920x1440_signed.jpg
				  [type] => image/jpeg
				  [tmp_name] => A:\xampp\tmp\php9609.tmp
				  [error] => 0
				  [size] => 2028930
				  )
				 */
				$dataServer = getSettingFileSharingServer(FILE_SHARING_SERVER_SPK_DOKTER);

				if ($dataServer) {
					$file = $_FILES['fileDokumenSpkDokter'];
					$tmpFile = $file['tmp_name'];
					$milliseconds = round(microtime(TRUE) * 1000);
					$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));

					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$response['status'] = TRUE;
						$response['msg'] = 'Data dokumen dan file berhasil disimpan.';

						$data['namaFileSpk'] = $fileName;
					} else {
						$response['msg'] = $putFile['message'];

						echo json_encode($response);
						return FALSE;
					}
				} else {
					$response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';

					echo json_encode($response);
					return FALSE;
				}
			}

			$response = $this->trans_penugasan_pegawai_model->dbSaveSpkDokter($data);

			$this->log_activity($response['status'] . ': ' . $response['msg'], '', $this->session->userdata('username'), 'modul sdm: trans_penugasan_pegawai tab SPK DOKTER', 'sdm', $_SERVER['REMOTE_ADDR'], !empty($result['status']) ? '1' : '0');
		}
		echo json_encode($response);
	}

	public function loadDataHistorySpkDokter() {
		$result = array();
		$post = $this->input->post();
		if (!empty($post['kodePegawai'])) {
			$data = $this->trans_penugasan_pegawai_model->dbGetDataHistorySpkDokter($post['kodePegawai']);
			if ($data->num_rows() > 0) {
				$result = $data->result_array();
			}
		}
		echo json_encode($result);
	}

	public function previewFileSpkDokter() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['idTrans'])) {
			$data = $this->trans_penugasan_pegawai_model->getDataSpkDokterByParams($post);
			if ($data->num_rows() > 0) {
				$row = $data->row();
				$namaFile = $row->file;
				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer(FILE_SHARING_SERVER_SPK_DOKTER, $namaFile, 'Content-Type: ' . $mediaType);
				}
				$response['status'] = TRUE;
				$response['msg'] = '';
			} else {
				$response['msg'] = 'Data transaksi tidak ditemukan berdasarkan parameter yang dikirimkan.';
			}
		}
	}
	
	public function loadDataHistoryJabatanStruktural($fromLocal = false) {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang untuk <i>request</i> data jabatan struktural tidak valid',
			'data' => array()
		);
		$params = $this->input->post();
		
		if(!empty($params['kodePegawai'])) {
			$response['msg'] = '';
			$response['status'] = TRUE;
			
			$data = $this->trans_penugasan_pegawai_model->dbGetDataJabatanStruktural($params);
			if($data->num_rows() > 0) {
				$response['data'] = $data->result_array();
			}
		}
		if($fromLocal){
			return $response;
		}
		else{
			echo json_encode($response);	
		}
		
	}
	
	public function simpanJabatanStruktural() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Data tidak disimpan. Belum ada pegawai yang dipilih.',
			'data' => array()
		);
		$params = $this->input->post();
		$files = $_FILES;
		if(!empty($params['kodePegawai'])) {

			if (!empty($files['fileDokJabstruk']['tmp_name'])) {
				$dataServer = getSettingFileSharingServer('upload_skjabstruk');

				if ($dataServer) {
					$file = $_FILES['fileDokJabstruk'];
					$tmpFile = $file['tmp_name'];
					$milliseconds = round(microtime(TRUE) * 1000);
					$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));

					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$response['status'] = TRUE;
						$response['msg'] = 'Data dokumen dan file berhasil disimpan.';

						$params['namaFile'] = $fileName;
					} else {
						$response['msg'] = $putFile['message'];

						echo json_encode($response);
						return FALSE;
					}
				} else {
					$response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';

					echo json_encode($response);
					return FALSE;
				}
			}

			$response = $this->trans_penugasan_pegawai_model->dbSimpanJabatanStruktural($params);
			
			unset($params['idTransJabatanStruktural']);
			$data = $this->trans_penugasan_pegawai_model->dbGetDataJabatanStruktural($params);
			if($data->num_rows() > 0) {
				$response['data'] = $data->result_array();
			}
		}
		
		echo json_encode($response);
	}
	public function simpanRiwayatPendidikan(){
		// echo '<pre>';var_dump($_POST);echo '</pre>';die();
		$response = array(
			'status' => FALSE,
			'msg' => 'Data tidak disimpan. Belum ada pegawai yang dipilih',
			'data' => array()
		);

		$status_upload_ijazah = 'no'; /*no = no_upload, true=berhasil upload, false = gagal Upload*/
		$status_upload_verif_ijazah = 'no'; /*no = no_upload, true=berhasil upload, false = gagal Upload*/
		$status_upload_file_status_belajar_riwpen = 'no';
		$status_upload_file_pendidikan_uploadGelar = 'no';
		$validation = true;

		//validasi use php

		//validasi TPENPEG_NAMA_SEKOLAH
		$text_tempat_pendidikan = $this->input->post("text_tempat_pendidikan");
		$status_lulus = $this->input->post("status_lulus");
		$tgl_selesai_pendidikan = $this->input->post("tgl_selesai_pendidikan");
		$status_belajar_riwpen = $this->input->post("status_belajar_riwpen");
		if(!$text_tempat_pendidikan){
			$text_tempat_pendidikan = '';
		}
		$select_tempat_pendidikan = $this->input->post("select_tempat_pendidikan");
		if(!$select_tempat_pendidikan){
			$select_tempat_pendidikan = '';
		}
		if($text_tempat_pendidikan == '' && $select_tempat_pendidikan == ''){
			$validation = false;
			$response['msg'] = 'Simpan belum berhasil. Tempat Pendidikan Harus diisi';
		}
		if($status_lulus == 1 && $tgl_selesai_pendidikan == ''){
			$validation = false;
			$response['msg'] = 'Simpan belum berhasil. Jika Kolom Status Lulus memilih lulus maka tanggal lulus harus diisi.';
		}
		if($status_lulus == '1' && $status_belajar_riwpen != '3'){
			$validation = false;
			$response['msg'] = 'Simpan belum berhasil. Jika Kolom Status Lulus memilih lulus maka Status Belajar Kepegawaian harus dikosongi.';
		}
		//EOL validasi TPENPEG_NAMA_SEKOLAH

		//EOL validasi use php
		if($validation){

			$post = array(
						  "idTransPendidikan"=>$this->input->post("idTransPendidikan"),

						  "parent_kat_pendidikan"=>$this->input->post("parent_kat_pendidikan"),  
						 
						  "kategori_pendidikan"=>$this->input->post("kategori_pendidikan"),
						  
						  "status_kepegawaian"=>$this->input->post("status_kepegawaian"),
						  
						  "mst_klg_peg"=>$this->input->post("mst_klg_peg"),
						 
						  "refPendidikan"=>$this->input->post("refPendidikan"),
						  
						  "hidden_rpe_tingkat"=>$this->input->post("hidden_rpe_tingkat"),
						  
						  "text_tempat_pendidikan"=>$this->input->post("text_tempat_pendidikan"),

						  "select_tempat_pendidikan"=>$this->input->post("select_tempat_pendidikan"),
						  
						  "tgl_mulai_pendidikan"=>$this->input->post("tgl_mulai_pendidikan"),
						  
						  "tgl_selesai_pendidikan"=>$this->input->post("tgl_selesai_pendidikan"),
						  
						  "status_lulus"=>$this->input->post("status_lulus"),
						  
						  "no_ijazah"=>$this->input->post("no_ijazah"),
						  
						  "tgl_ijazah"=>$this->input->post("tgl_ijazah"),
						  
						  "kodePegawai"=>$this->input->post("kodePegawai"),

						  "user"=>$this->user,

						  "jurusan" => $this->input->post("select_jurusan"),

						  "file_ijazah"=>'',

						  "file_verif"=>'',

						  "status_belajar_riwpen"=> $this->input->post("status_belajar_riwpen"),

						  "file_status_belajar_riwpen"=>'',

						  "file_pendidikan_uploadGelar"=>'',

						  "isverif_data_sdm" => '',

						  "is_diakui_rs_riwpen" => '0'
					);
			$link = $this->input->post('link');
			$arr_kode_unit = explode('#', $this->session->userdata('unit_satker_user'));
			$is_auto_verif = $this->isAutoVerif($link, $arr_kode_unit);
			if($is_auto_verif AND $post['idTransPendidikan'] == ''){
				$post['isverif_data_sdm'] = '1';
			}

			if(isset($_POST['is_diakui_rs_riwpen'])){
			  	$post['is_diakui_rs_riwpen'] = '1';
			}
			if($post['tgl_mulai_pendidikan'] != ''){
				$post['tgl_mulai_pendidikan'] = $this->ubah_format_tanggal($post['tgl_mulai_pendidikan'], 'd-m-Y', 'm/d/Y');
			}
			if($post['tgl_selesai_pendidikan'] != ''){
				$post['tgl_selesai_pendidikan'] = $this->ubah_format_tanggal($post['tgl_selesai_pendidikan'], 'd-m-Y', 'm/d/Y');
			}
			if($post['tgl_ijazah'] != ''){
				$post['tgl_ijazah'] = $this->ubah_format_tanggal($post['tgl_ijazah'], 'd-m-Y', 'm/d/Y');
			}

			$files = $_FILES;
			if($post['status_kepegawaian'] == '0' && $post['mst_klg_peg'] == ''){
				$response['msg'] = "Untuk keluarga pegawai, Pilih Keluarga harus dipilih.";
			}
			else{
				$fileIjazahOldName = '';
				$fileVerifOldName = '';
				$fileStatusBelajarRiwpenOldName = '';
				$filePendidikanUploadGelarOldName = '';
				if(!empty($post['kodePegawai'])){
					if(!empty($files['file_ijazah']['tmp_name'])){
						$dataServer = getSettingFileSharingServer('upload_ijazah');

						if ($dataServer) {
							$file = $_FILES['file_ijazah'];
							$tmpFile = $file['tmp_name'];
							$milliseconds = round(microtime(TRUE) * 1000);
							$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));

							// put file to FTP server
							$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

							if ($putFile['status']) {

								if($post['idTransPendidikan'] != ''){
									$param['TPENPEG_ID'] =  $post['idTransPendidikan'];
									$dbGetFileIjazah = $this->trans_penugasan_pegawai_model->getFileIjazahName($param);
									if(!empty($dbGetFileIjazah)){
										$fileIjazahOldName = $dbGetFileIjazah['TPENPEG_FILE'];
									}
								}

								$status_upload_ijazah = TRUE;

								$post['file_ijazah'] = $fileName;
							} else {
								$status_upload_ijazah = false;
								$response['msg'] = 'File Ijazah Gagal Terupload Dengan Pesan : '.$putFile['message'];

							}
						} else {
							$status_upload_ijazah = false;
							$response['msg'] = 'File Ijazah Gagal Terupload Dengan Pesan : Pengaturan FTP tidak ditemukan.';
						}
					}
					if(!empty($files['file_verif']['tmp_name'])){
						$dataServer = getSettingFileSharingServer('upload_verif_ijazah');

						if ($dataServer) {
							$file = $_FILES['file_verif'];
							$tmpFile = $file['tmp_name'];
							$milliseconds = round(microtime(TRUE) * 1000);
							$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));

							// put file to FTP server
							$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

							if ($putFile['status']) {

								if($post['idTransPendidikan'] != ''){
									$param['TPENPEG_ID'] =  $post['idTransPendidikan'];
									$dbGetFileVerif = $this->trans_penugasan_pegawai_model->getFileVerifIjazahName($param);
									if(!empty($dbGetFileVerif)){
										$fileVerifOldName = $dbGetFileVerif['TPENPEG_FILE_VERIF'];
									}
								}

								$status_upload_verif_ijazah = TRUE;

								$post['file_verif'] = $fileName;
							} else {
								$status_upload_verif_ijazah = false;
								$response['msg'] = 'File Verif Gagal Terupload Dengan Pesan : '.$putFile['message'];
							}
						} else {
							$status_upload_verif_ijazah = false;
							$response['msg'] = 'File Verif Gagal Terupload Dengan Pesan : Pengaturan FTP tidak ditemukan.';
						}
					}

					if(!empty($files['file_status_belajar_riwpen']['tmp_name'])){
						$dataServer = getSettingFileSharingServer('upload_file_status_belajar_riwpen');
						if ($dataServer) {
							$file = $_FILES['file_status_belajar_riwpen'];
							$tmpFile = $file['tmp_name'];
							$milliseconds = round(microtime(TRUE) * 1000);
							$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));
							// put file to FTP server
							$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

							if ($putFile['status']) {

								if($post['idTransPendidikan'] != ''){
									$param['TPENPEG_ID'] =  $post['idTransPendidikan'];
									$dbGetFileStatusBelajarRiwpen = $this->trans_penugasan_pegawai_model->getFileStatusBelajarRiwpen($param);
									if(!empty($dbGetFileStatusBelajarRiwpen)){
										$fileStatusBelajarRiwpenOldName = $dbGetFileStatusBelajarRiwpen['TPENPEG_FILE_SURAT_TUGAS_IBEL'];
									}
								}

								$status_upload_file_status_belajar_riwpen = TRUE;

								$post['file_status_belajar_riwpen'] = $fileName;
							} else {
								$status_upload_file_status_belajar_riwpen = false;
								$response['msg'] = 'File Status Belajar Gagal Terupload Dengan Pesan : '.$putFile['message'];
							}
						} else {
							$status_upload_verif_ijazah = false;
							$response['msg'] = 'File Status Belajar Gagal Terupload Dengan Pesan : Pengaturan FTP tidak ditemukan.';
						}
					}
					//if input null or not
					if(!empty($files['file_pendidikan_uploadGelar']['tmp_name'])){
						$dataServer = getSettingFileSharingServer('upload_file_pendidikan_uploadGelar');
						if ($dataServer) {
							$file = $_FILES['file_pendidikan_uploadGelar'];
							$tmpFile = $file['tmp_name'];
							$milliseconds = round(microtime(TRUE) * 1000);
							$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));
							// put file to FTP server
							$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);
							
							if ($putFile['status']) {

								if($post['idTransPendidikan'] != ''){
									$param['TPENPEG_ID'] =  $post['idTransPendidikan'];
									$dbGetFilePendidikanUploadGelar = $this->trans_penugasan_pegawai_model->getFilePendidikanUploadGelar($param);
									if(!empty($dbGetFilePendidikanUploadGelar)){
										$filePendidikanUploadGelarOldName = $dbGetFilePendidikanUploadGelar['TPENPEG_FILE_GELAR'];
									}
								}

								$status_upload_file_pendidikan_uploadGelar = TRUE;

								$post['file_pendidikan_uploadGelar'] = $fileName;
							} else {
								$status_upload_file_pendidikan_uploadGelar = false;
								$response['msg'] = 'File Status Gelar Pendidikan Terupload Dengan Pesan : '.$putFile['message'];
							}
						} else {
							$status_upload_verif_ijazah = false;
							$response['msg'] = 'File Status Gelar Pendidikan Gagal Terupload Dengan Pesan : Pengaturan FTP tidak ditemukan.';
						}
					}
					
					// to handle request form simetris online
					// the file has uploaded to the ftp when on simetris online controller

					if($this->input->post('requestFromSimetrisNet')) {
					    if($this->input->post('file_ijazah')) {
						$fileIjazah = $this->input->post('file_ijazah');
						$post['file_ijazah'] = $fileIjazah;
					    }
					    
					    if($this->input->post('file_verif')) {
						$fileVerif = $this->input->post('file_verif');
						$post['file_verif'] = $fileVerif;
					    }

					    if($this->input->post('file_status_belajar_riwpen')) {
						$fileStatusBelajarRiwpen = $this->input->post('file_status_belajar_riwpen');
						$post['file_status_belajar_riwpen'] = $fileStatusBelajarRiwpen;
						}
						
						if($this->input->post('file_pendidikan_uploadGelar')) {
							$filePendidikanUploadGelar = $this->input->post('file_pendidikan_uploadGelar');
							$post['file_pendidikan_uploadGelar'] = $filePendidikanUploadGelar;
						}
					}
					
					if($status_upload_ijazah && $status_upload_verif_ijazah && $status_upload_file_status_belajar_riwpen && $status_upload_file_pendidikan_uploadGelar){
						$response = $this->trans_penugasan_pegawai_model->dbSimpanRiwayatPendidikan($post);
						if($fileVerifOldName != ''){
							ftpDeleteFileServer( 'upload_verif_ijazah', $fileVerifOldName );
						}
						if($fileIjazahOldName != ''){
							ftpDeleteFileServer( 'upload_ijazah', $fileIjazahOldName );
						}
						if($fileStatusBelajarRiwpenOldName != ''){
							ftpDeleteFileServer( 'upload_file_status_belajar_riwpen', $fileStatusBelajarRiwpenOldName );
						}
						if($filePendidikanUploadGelarOldName != ''){
							ftpDeleteFileServer( 'upload_file_pendidikan_uploadGelar', $filePendidikanUploadGelarOldName );
						}
					}
				}
			}
		} // EOL if($validation){
		
		echo json_encode($response);
	}
	public function verifDataPendidikanPegawai()
	{
		$return = array(
						'status'=>0,
						'msg'=>'Terjadi Gagal Verifikasi.',
						'dataHistoryGolonganPegawai'=>array()
					);
		$TPENPEG_ID = $_POST['TPENPEG_ID'];
		$kodePegawai = $_POST['kodePegawai'];
		$cmd = $this->trans_penugasan_pegawai_model->verifDataPendidikanPegawai($TPENPEG_ID);
		if($cmd['status']){
			$historyRiwayatPendidikan = $this->trans_penugasan_pegawai_model->getRiwayatPendidikan($kodePegawai);
			$return = array(
							'status'=>1,
							'msg'=>$cmd['msg'],
							'historyRiwayatPendidikan' => $historyRiwayatPendidikan
						);
		}
		echo json_encode($return);
	}
	public function setSelectKeluargaPegawai()
	{
		$post = $this->input->post('kodePegawai'); 
		$option = '';
		$data_kel = $this->trans_penugasan_pegawai_model->getDataKel($post);
		if($data_kel){
			foreach ($data_kel as $row) {
				$option .='<option value="'.$row['MKP_KODE'].'">'.$row['MKP_NAMA'].'</option>'; 
			}
		}
		echo $option;
	}
	public function loadDataHistoryRiwayatPendidikan($fromLocal = false)
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Tidak Ada Data Riwayat Pendidikan',
			'data' => array()
		);
		$kode_pegawai = $this->input->post('kodePegawai');
		$historyRiwPen = $this->trans_penugasan_pegawai_model->getRiwayatPendidikan($kode_pegawai);
		if(!empty($historyRiwPen)){
			$response = array(
				'status' => true,
				'msg' => 'Berhasil Ambil Data',
				'data' => $historyRiwPen
			);
		}
		if($fromLocal){
			return $response;
		}
		else{
			echo json_encode($response);
		}
	}

	public function loadDataHistoryPenilaianKinerja($fromLocal = false)
	{
		// $response = array(
		// 	'status' => FALSE,
		// 	'msg' => 'Tidak Ada Data Penilaian Kinerja',
		// 	'data' => array()
		// );
		$historyPenilaianKinerja = array();
		$kode_pegawai = $this->input->post('kodePegawai');
		$historyPenilaianKinerja = $this->trans_penugasan_pegawai_model->getPenilaianKinerja($kode_pegawai);
		if(!empty($historyPenilaianKinerja)){
			$response = $this->getIntervalDanTahunPenilaian($historyPenilaianKinerja);
		}
		else{
			$response = array(
				'status' => true,
				'msg' => 'Data tidak ditemukan',
				'data' => array(),
			);
		}
		if($fromLocal){
			return $response;
		}
		else{
			echo json_encode($response);
		}
	}

	public function getIntervalDanTahunPenilaian($historyPenilaianKinerja)
	{
		foreach ($historyPenilaianKinerja as $key => $value) {
			$bulanInterval = '';

			if($value['tgl_mulai'] != '' AND $value['tgl_selesai'] != ''){
				$tgl_mulai = explode('-', $value['tgl_mulai']);
				$tgl_selesai = explode('-', $value['tgl_selesai']);

				$tgl_mulai_rev = $tgl_mulai[2].'-'.$tgl_mulai[1].'-'.$tgl_mulai[0];
				$tgl_selesai_rev = $tgl_selesai[2].'-'.$tgl_selesai[1].'-'.$tgl_selesai[0];

				$start = strtotime($tgl_mulai_rev);
				$end = strtotime($tgl_selesai_rev);
				$datediff = $start - $end;

				$numberOfDay = round($datediff / (60 * 60 * 24));

				// if($numberOfDay <= 31){
				// 	$substr = substr($tgl_mulai[1], 0, 1);
				// 	if($substr == '0'){
				// 		$bulanInterval = substr($tgl_mulai[1], 1, 1);
				// 	}
				// 	else{
				// 		$bulanInterval = $tgl_mulai[1]	
				// 	}
				// 	$tahunInterval = $tgl_mulai[2];
				// 	$historyPenilaianKinerja[$key]['interval'] = $bulanInterval;
				// 	$historyPenilaianKinerja[$key]['tahunInterval'] = $tahunInterval;
				// }
				// elseif ($numberOfDay <= 31) {
					
				// }
				
				if($value['jenis_waktu_penilaian_kinerja'] == '1'){
					$substr = substr($tgl_mulai[1], 0, 1);
					if($substr == '0'){
						$bulanInterval = substr($tgl_mulai[1], 1, 1);
					}
					else{
						$bulanInterval = $tgl_mulai[1];	
					}
					$tahunInterval = $tgl_mulai[2];
					$historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja'] = $bulanInterval;
					$historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_tahun'] = $tahunInterval;

					$arrBulan = array(
						'1'=> 'Januari',
						'2'=> 'Februari',
						'3'=> 'Maret',
						'4'=> 'April',
						'5'=> 'Mei',
						'6'=> 'Juni',
						'7'=> 'Juli',
						'8'=> 'Agustus',
						'9'=> 'September',
						'10'=> 'Oktober',
						'11'=> 'November',
						'12'=> 'Desember',
					);

					$bulanIntervalText = $arrBulan[$bulanInterval];
					$historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_text'] = $bulanIntervalText.' ('.$tahunInterval.')';
				}
				elseif($value['jenis_waktu_penilaian_kinerja'] == '2'){
					$substr = substr($tgl_mulai[1], 0, 1);
					if($substr == '0'){
						$bulan = substr($tgl_mulai[1], 1, 1);
					}
					else{
						$bulan = $tgl_mulai[1];	
					}

					if($bulan == '1'){
						$bulanInterval = 'triwulan1';
					}
					elseif ($bulan == '4') {
						$bulanInterval = 'triwulan2';
					}
					elseif ($bulan == '7') {
						$bulanInterval = 'triwulan3';
					}
					elseif ($bulan == '10') {
						$bulanInterval = 'triwulan4';
					}



					if($bulanInterval != ''){
						$tahunInterval = $tgl_mulai[2];
						$historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja'] = $bulanInterval;
						$historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_tahun'] = $tahunInterval;

						$arrBulan = array(
							'triwulan1' => 'Triwulan 1',
							'triwulan2' => 'Triwulan 2',
							'triwulan3' => 'Triwulan 3',
							'triwulan4' => 'Triwulan 4',
						);
						$bulanIntervalText = $arrBulan[$bulanInterval];
						$historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_text'] = $bulanIntervalText.' ('.$tahunInterval.')';
					}
					else{
						$response = array(
							'status' => FALSE,
							'msg' => 'Tanggal mulai penilaian terdapat ketidaktepatan karena tidak sesuai interval triwulan. Mohon hubungi administrator untuk penulusuran kesalahan lebih lanjut.',
							'data' => array()
						);
						break;
					}
				}
				elseif($value['jenis_waktu_penilaian_kinerja'] == '3'){
					$substr = substr($tgl_mulai[1], 0, 1);
					if($substr == '0'){
						$bulan = substr($tgl_mulai[1], 1, 1);
					}
					else{
						$bulan = $tgl_mulai[1];	
					}

					if($bulan == '1'){
						$bulanInterval = 'semester1';
					}
					elseif ($bulan == '7') {
						$bulanInterval = 'semester2';
					}

					if($bulanInterval != ''){
						$tahunInterval = $tgl_mulai[2];
						$historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja'] = $bulanInterval;
						$historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_tahun'] = $tahunInterval;

						$arrBulan = array(
							'semester1' => 'Semester 1',
							'semester2' => 'Semester 2',
						);
						$bulanIntervalText = $arrBulan[$bulanInterval];
						$historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_text'] = $bulanIntervalText.' ('.$tahunInterval.')';
					}
					else{
						$response = array(
							'status' => FALSE,
							'msg' => 'Tanggal mulai penilaian terdapat ketidaktepatan karena tidak sesuai interval semesteran. Mohon hubungi administrator untuk penulusuran kesalahan lebih lanjut.',
							'data' => array()
						);
						break;
					}
				}
				elseif ($value['jenis_waktu_penilaian_kinerja'] == '4') {
					$tahunInterval = $tgl_mulai[2];
					$historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja'] = 'tahunan';
					$historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_tahun'] = $tahunInterval;
					$historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_text'] = 'Tahunan ('.$tahunInterval.')';
				}

			}
			else{
				$response = array(
					'status' => FALSE,
					'msg' => 'Tanggal mulai atau tanggal selesai penilaian ada yang kosong pada database. Mohon hubungi administrator untuk memperbaiki data.',
					'data' => array()
				);
				break;
			}
		}

		if(!isset($response)){
			$response = array(
				'status' => true,
				'msg' => 'Berhasil Ambil Data',
				'data' => $historyPenilaianKinerja,
			);
		}
		return $response;
	}

	public function simpanPenilaianKerjaFromSimrs()
	{
	    $response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid!",
			'data' => array()
	    );

		$_POST['idPenilaianKinerja'] = $this->input->post('idPenilaianKinerjaPegawai');
		$_POST['jenis_penilaian_kinerja'] = $this->input->post('jenis_penilaian_kinerja');

		$post = $this->input->post();
		$jenis_waktu = $this->input->post('jenis_waktu');
		//PEMROSESAN TANGGAL MULAI DAN TANGGAL SELESAI
		if($jenis_waktu == '0'){
			echo json_encode($response);
			return FALSE;	
		}
		elseif($jenis_waktu == '1'){
			if(strlen($post['interval_waktu_penilaian_kinerja']) == '1'){
				$bulan = '0'.$post['interval_waktu_penilaian_kinerja'];
			}
			else{
				$bulan = $post['interval_waktu_penilaian_kinerja'];
			}
			$tgl_mulai_penilaian_kinerja = '01-'.$bulan.'-'.$post['interval_waktu_penilaian_kinerja_tahun'];

			$tgl_mulai_penilaian_kinerja_exp = explode('-', $tgl_mulai_penilaian_kinerja);
			//var_dump($tgl_mulai_penilaian_kinerja_exp); die();
			$tgl_mulai_penilaian_kinerja_r = $tgl_mulai_penilaian_kinerja_exp['2'].'-'.$tgl_mulai_penilaian_kinerja_exp['1'].'-'.$tgl_mulai_penilaian_kinerja_exp['0']; 

			$tgl_selesai_penilaian_kinerja = date("t-m-Y", strtotime($tgl_mulai_penilaian_kinerja_r));
		}
		elseif($jenis_waktu == '2'){
			if($post['interval_waktu_penilaian_kinerja'] == 'triwulan1'){
				$tgl_mulai_penilaian_kinerja = '01-01'.'-'.$post['interval_waktu_penilaian_kinerja_tahun'];

				$tgl01_selesai_penilaian_kinerja = $post['interval_waktu_penilaian_kinerja_tahun'].'-03-01';
				$tgl_selesai_penilaian_kinerja = date("t-m-Y", strtotime($tgl01_selesai_penilaian_kinerja));
			}
			elseif($post['interval_waktu_penilaian_kinerja'] == 'triwulan2'){
				$tgl_mulai_penilaian_kinerja = '01-04'.'-'.$post['interval_waktu_penilaian_kinerja_tahun'];

				$tgl01_selesai_penilaian_kinerja = $post['interval_waktu_penilaian_kinerja_tahun'].'-06-01';
				$tgl_selesai_penilaian_kinerja = date("t-m-Y", strtotime($tgl01_selesai_penilaian_kinerja));
			}
			elseif($post['interval_waktu_penilaian_kinerja'] == 'triwulan3'){
				$tgl_mulai_penilaian_kinerja = '01-07'.'-'.$post['interval_waktu_penilaian_kinerja_tahun'];

				$tgl01_selesai_penilaian_kinerja = $post['interval_waktu_penilaian_kinerja_tahun'].'-09-01';
				$tgl_selesai_penilaian_kinerja = date("t-m-Y", strtotime($tgl01_selesai_penilaian_kinerja));
			}
			elseif($post['interval_waktu_penilaian_kinerja'] == 'triwulan4'){
				$tgl_mulai_penilaian_kinerja = '01-10'.'-'.$post['interval_waktu_penilaian_kinerja_tahun'];

				$tgl01_selesai_penilaian_kinerja = $post['interval_waktu_penilaian_kinerja_tahun'].'-12-01';
				$tgl_selesai_penilaian_kinerja = date("t-m-Y", strtotime($tgl01_selesai_penilaian_kinerja));
			}
		}
		elseif ($jenis_waktu == '3') {
			if($post['interval_waktu_penilaian_kinerja'] == 'semester1'){
				$tgl_mulai_penilaian_kinerja = '01-01'.'-'.$post['interval_waktu_penilaian_kinerja_tahun'];

				$tgl01_selesai_penilaian_kinerja = $post['interval_waktu_penilaian_kinerja_tahun'].'-06-01';
				$tgl_selesai_penilaian_kinerja = date("t-m-Y", strtotime($tgl01_selesai_penilaian_kinerja));
			}
			elseif($post['interval_waktu_penilaian_kinerja'] == 'semester2'){
				$tgl_mulai_penilaian_kinerja = '01-07'.'-'.$post['interval_waktu_penilaian_kinerja_tahun'];

				$tgl01_selesai_penilaian_kinerja = $post['interval_waktu_penilaian_kinerja_tahun'].'-12-01';
				$tgl_selesai_penilaian_kinerja = date("t-m-Y", strtotime($tgl01_selesai_penilaian_kinerja));
			}
		}
		elseif($jenis_waktu == '4'){
			$tgl_mulai_penilaian_kinerja = '01-01'.'-'.$post['interval_waktu_penilaian_kinerja_tahun'];

			$tgl01_selesai_penilaian_kinerja = $post['interval_waktu_penilaian_kinerja_tahun'].'-12-01';
			$tgl_selesai_penilaian_kinerja = date("t-m-Y", strtotime($tgl01_selesai_penilaian_kinerja));
		}

		$_POST['tgl_mulai_penilaian_kinerja'] = $tgl_mulai_penilaian_kinerja;
		$_POST['tgl_selesai_penilaian_kinerja'] = $tgl_selesai_penilaian_kinerja;

		$_POST['nilai_penilaian_kinerja'] = $this->input->post('nilai_penilaian_kinerja');
		//$_POST['files_saver'] = $_FILES;
		$_POST['kodePegawai'] = $this->input->post('kodePegawai');

		$response = $this->simpanPenilaianKinerja(TRUE);

		if($response['status']){
			$response['msg'] = 'Berhasil menyimpan data.';
		}
		echo json_encode($response);
	}

	public function simpanPenilaianKinerja($fromLocal = FALSE){

		$status_upload_penilaian = 'no'; /*no = no_upload, true=berhasil upload, false = gagal Upload*/

		$post = array(
					'idPenilaianKinerja'=>$this->input->post('idPenilaianKinerja'),
					'jenis_penilaian_kinerja'=>$this->input->post('jenis_penilaian_kinerja'),
					'tgl_mulai_penilaian_kinerja'=>$this->input->post('tgl_mulai_penilaian_kinerja'),
					'tgl_selesai_penilaian_kinerja'=>$this->input->post('tgl_selesai_penilaian_kinerja'),
					'nilai_penilaian_kinerja'=>$this->input->post('nilai_penilaian_kinerja'),
					'predikat_penilaian_kinerja'=>$this->input->post('predikat_penilaian_kinerja'),
					'file_penilaian_kinerja'=>'',
					'kodePegawai'=>$this->input->post('kodePegawai'),
					'user'=>$this->user,		
				);
		//Ubah format tanggal
		if($post['tgl_mulai_penilaian_kinerja'] != ''){
			$post['tgl_mulai_penilaian_kinerja'] = $this->ubah_format_tanggal($post['tgl_mulai_penilaian_kinerja'], 'd-m-Y', 'm/d/Y');
		}
		if($post['tgl_selesai_penilaian_kinerja'] != ''){
			$post['tgl_selesai_penilaian_kinerja'] = $this->ubah_format_tanggal($post['tgl_selesai_penilaian_kinerja'], 'd-m-Y', 'm/d/Y');
		}

		$files = $_FILES;

		if(!empty($post['tgl_mulai_penilaian_kinerja']) AND !empty($post['jenis_penilaian_kinerja']) AND !empty($post['kodePegawai']) ){
			//cek duplicate
			$isDuplikatPenilaianKinerja = $this->trans_penugasan_pegawai_model->isDuplikatPenilaianKinerja($post['idPenilaianKinerja'], $post['tgl_mulai_penilaian_kinerja'], $post['jenis_penilaian_kinerja'], $post['kodePegawai']);
			//var_dump($isDuplikatPenilaianKinerja); die();
			if(!$isDuplikatPenilaianKinerja){


				if($post['nilai_penilaian_kinerja'] > 999.99){
					$response = array(
						'status' => FALSE,
						'msg' => 'Data tidak disimpan. Nilai penilaian kinerja tidak boleh lebih dari 999,99.',
						'data' => array()
					);

					if($fromLocal) {
						return $response;
					} else {
						echo json_encode($response);
					}
					return FALSE;
				}

				if(!empty($files['file_penilaian_kinerja']['tmp_name'])){
					$dataServer = getSettingFileSharingServer('upload_penilaian_kinerja');

					if ($dataServer) {
						$file = $_FILES['file_penilaian_kinerja'];
						$tmpFile = $file['tmp_name'];
						$milliseconds = round(microtime(TRUE) * 1000);
						$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));
						if(ENVIRONMENT != 'production'){
							$fileName = 'demo_'.$fileName;
						}
						// put file to FTP server
						$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

						if ($putFile['status']) {
							$status_upload_penilaian = TRUE;

							$post['file_penilaian_kinerja'] = $fileName;
						} else {
							$status_upload_penilaian = false;
							$response['msg'] = 'File Penilaian Kinerja Gagal Terupload Dengan Pesan : '.$putFile['message'];

						}
					} else {
						$status_upload_penilaian = false;
						$response['msg'] = 'File Penilaian Kinerja Gagal Terupload Dengan Pesan : Pengaturan FTP tidak ditemukan.';
					}
				}
				
				// to handle request form simetris online
				// the file has uploaded to the ftp when on simetris online controller

				if($this->input->post('requestFromSimetrisNet')) {
				    if($this->input->post('file_penilaian_kinerja')) {
						$file_penilaian_kinerja = $this->input->post('file_penilaian_kinerja');
						$post['file_penilaian_kinerja'] = $file_penilaian_kinerja;
						$status_upload_penilaian = TRUE;
				    }
				}
				//var_dump($post); die();
				if($status_upload_penilaian){
					$response = $this->trans_penugasan_pegawai_model->dbSimpanPenilaianKinerja($post);
					$response = $this->getIntervalDanTahunPenilaian($response['data']);
				}

			}
			else{
				$response = array(
					'status' => FALSE,
					'msg' => 'Data tidak dapat disimpan. Data sudah pernah dimasukkan(duplikat).',
					'data' => array()
				);
			}
		}
		else{
			$response = array(
				'status' => FALSE,
				'msg' => 'Data tidak disimpan. Tidak dapat mendapatkan data tgl mulai penilaian, jenis penilaian, atau pegawai.',
				'data' => array()
			);
		}
		if($fromLocal){
			return $response;
		}
		else{
			echo json_encode($response);
		}
	}

	public function getIntervalWaktuPenilaianKinerja($fromLocal = FALSE)
	{
		$jenisPenilaian = $this->input->post('jenisPenilaian');
		$dataInterval = $this->trans_penugasan_pegawai_model->getIntervalWaktuPenilaianKinerja($jenisPenilaian);
		$return = array('dataInterval'=>$dataInterval);
		if($fromLocal){
			return $return;
		}
		else{
			echo json_encode($return);
		}
		
	}

	public function getDropdownIntervalWaktuPenilaianKinerja()
	{
	    $response = array(
			'status' => FALSE,
			'msg' => 'Terjadi kesalahan saat mengambil pilihan interval waktu penilaian.',
			'dropdownInterval' => ''
	    );

	    $response = $this->getIntervalWaktuPenilaianKinerja(TRUE);
	    if(!empty($response)) {
			//echo '<pre>'; var_dump($response); die();
			$dataInterval = $response['dataInterval'];
			$dropdownInterval = '';
			if($dataInterval == '1'){
				$dropdownInterval = '
				<option value="1" selected>JANUARI</option>
				<option value="2">FEBRUARI</option>
				<option value="3">MARET</option>
				<option value="4">APRIL</option>
				<option value="5">MEI</option>
				<option value="6">JUNI</option>
				<option value="7">JULI</option>
				<option value="8">AGUSTUS</option>
				<option value="9">SEPTEMBER</option>
				<option value="10">OKTOBER</option>
				<option value="11">NOVEMBER</option>
				<option value="12">DESEMBER</option>
				';
			}
			elseif($dataInterval == '2') {
				$dropdownInterval = '
				<option value="triwulan1" selected>TRIWULAN 1</option>
				<option value="triwulan2">TRIWULAN 2</option>
				<option value="triwulan3">TRIWULAN 3</option>
				<option value="triwulan4">TRIWULAN 4</option>
				';
			}
			elseif($dataInterval == '3') {
				$dropdownInterval = '
				<option value="semester1" selected>SEMESTER 1</option>
				<option value="semester2">SEMESTER 2</option>
				';
			}
			elseif($dataInterval == '4'){
				$dropdownInterval = '
				<option value="tahunan" selected>TAHUNAN</option>';
			}
		    $response = array(
				'status' => TRUE,
				'msg' => 'Berhasil ambil dropdown interval waktu penilaian kinerja.',
				'dropdownInterval' => $dropdownInterval,
		    );	
	    }
		echo json_encode($response);	    
	}

	function previewFilePenilaianKinerjaPegawai(){
		$TPKP_ID = $this->input->get('TPKP_ID');
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);

		if (!empty($TPKP_ID)) {
			$data = $this->trans_penugasan_pegawai_model->dbGetDataPenilaianKinerjaById($TPKP_ID);
			
			if ($data) {
				$row = $data;
				$namaFile = $row['TPKP_FILE'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_penilaian_kinerja', $namaFile, 'Content-Type: '. $mediaType);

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
		}
	}

	public function deleteDataPendidikanPegawai()
	 {
	 	$kodePegawai = $this->input->post('kodePegawai');
	 	$TPENPEG_ID = $this->input->post('TPENPEG_ID');
	 	$loginAsSdmAdmin = !empty(array_intersect($this->session->userdata('usergrouplist'), array(GROUP_SUPERVISOR_SDM)))? true: false;
		$loginAsSuperAdmin = $this->session->userdata('isadmin')? true: false;
	 	if($loginAsSdmAdmin || $loginAsSuperAdmin){
	 		$doDelete = $this->trans_penugasan_pegawai_model->deleteDataPendidikanPegawai($kodePegawai, $TPENPEG_ID);
	 		$return = $doDelete;
	 		$historyRiwayatPendidikan = $this->loadDataHistoryRiwayatPendidikan(TRUE);
	 		$return['historyRiwayatPendidikan'] = $historyRiwayatPendidikan['data'];
	 	}
	 	else{
	 		$return = array(
	 			'status'=>false,
	 			'msg'=>'anda tidak punya hak akses untuk menghapus.',
	 			'historyRiwayatPendidikan'=>array(),
	 		);
	 	}
	 	echo json_encode($return);
	 }
	public function deleteDataKetenagakerjaan()
	{
	 	$kodePegawai = $this->input->post('kodePegawai');
	 	$TKTK_ID = $this->input->post('TKTK_ID');
	 	$loginAsSdmAdmin = !empty(array_intersect($this->session->userdata('usergrouplist'), array(GROUP_SUPERVISOR_SDM)))? true: false;
		$loginAsSuperAdmin = $this->session->userdata('isadmin')? true: false;
	 	if($loginAsSdmAdmin || $loginAsSuperAdmin){
	 		$doDelete = $this->trans_penugasan_pegawai_model->deleteDataKetenagakerjaan($kodePegawai, $TKTK_ID);
	 		$return = $doDelete;
	 		$dataHistoryKetenagakerjaan = $this->loadDataHistoryKetenagakerjaan(TRUE);
	 		$return['dataHistoryKetenagakerjaan'] = $dataHistoryKetenagakerjaan['dataHistoryKetenagakerjaan'];
	 	}
	 	else{
	 		$return = array(
	 			'status'=>false,
	 			'msg'=>'anda tidak punya hak akses untuk menghapus.',
	 			'dataHistoryKetenagakerjaan'=>array(),
	 		);
	 	}
	 	echo json_encode($return);
	}

	public function deleteDataPenilaianKinerja()
	{
	 	$kodePegawai = $this->input->post('kodePegawai');
	 	$TPKP_ID = $this->input->post('transId');
	 	$loginAsSdmAdmin = !empty(array_intersect($this->session->userdata('usergrouplist'), array(GROUP_SUPERVISOR_SDM)))? true: false;
		$loginAsSuperAdmin = $this->session->userdata('isadmin')? true: false;
	 	if($loginAsSdmAdmin || $loginAsSuperAdmin){
	 		$doDelete = $this->trans_penugasan_pegawai_model->deleteDataPenilaianKinerja($kodePegawai, $TPKP_ID);
	 		$return = $doDelete;
	 		$historyPenilaianKinerja = $this->loadDataHistoryPenilaianKinerja(TRUE);
	 		$return['data'] = $historyPenilaianKinerja['data'];
	 	}
	 	else{
	 		$return = array(
	 			'status'=>false,
	 			'msg'=>'anda tidak punya hak akses untuk menghapus.',
	 			'data'=>array(),
	 		);
	 	}
	 	echo json_encode($return);
	}

	public function deleteDataKredensialPegawai()
	{
	 	$kodePegawai = $this->input->post('kodePegawai');
	 	$TKREDP_ID = $this->input->post('idKredensial');
	 	$loginAsSdmAdmin = !empty(array_intersect($this->session->userdata('usergrouplist'), array(GROUP_SUPERVISOR_SDM)))? true: false;
		$loginAsSuperAdmin = $this->session->userdata('isadmin')? true: false;
	 	if($loginAsSdmAdmin || $loginAsSuperAdmin){
	 		$doDelete = $this->trans_penugasan_pegawai_model->deleteDataKredensialPegawai($kodePegawai, $TKREDP_ID);
	 		$return = $doDelete;
	 		$dataHistoryKredensialPegawai = $this->loadDataHistoryKredensialPegawai(TRUE);
	 		$return['dataHistoryKredensialPegawai'] = $dataHistoryKredensialPegawai['dataHistoryKredensialPegawai'];
	 	}
	 	else{
	 		$return = array(
	 			'status'=>false,
	 			'msg'=>'anda tidak punya hak akses untuk menghapus.',
	 			'dataHistoryKredensialPegawai'=>array(),
	 		);
	 	}
	 	echo json_encode($return);
	}
	public function getSomeFormDataKetenagakerjaan()
	{
		$response = array(
			'tdNamaKSM'=>'',
			'tdSubKSM'=>'',
			'tipeKetenagakerjaan'=>'',
			'status'=> FALSE,
			'msg'=> 'Terjadi kesalahan saat memproses form. Mohon muat ulang halaman.',
		); 

		$jenisKetenagakerjaan = $this->input->post('jenisKetenagakerjaan');
		$selectedMSMF = $this->input->post('selectedMSMF');
		$selectedSubSMF = $this->input->post('selectedSubSMF');
		$selectedAreaKeperawatan = $this->input->post('selectedAreaKeperawatan');
		$selectedKFK = $this->input->post('selectedKFK');
		if($jenisKetenagakerjaan){
			$dataTipeKetenagakerjaan = $this->trans_penugasan_pegawai_model->getTipeTenagaKerjaById($jenisKetenagakerjaan);
			if(!empty($dataTipeKetenagakerjaan)){
				$tipeKetenagakerjaan = $dataTipeKetenagakerjaan['RJKTK_TIPE'];
				if($tipeKetenagakerjaan == '3' || $tipeKetenagakerjaan == '4'){
					$dataAreaKlinis = $this->trans_penugasan_pegawai_model->getAreaKlinisNonDokter($jenisKetenagakerjaan);

					$optAreaKeperawatan = '<select id="idAreaKeperawatanKetenagakerjaan" style="width: 160px;" name="areaKeperawatanKetenagakerjaan" disabled>';
					$optAreaKeperawatan .= '<option value="">...</option>';
					foreach ($dataAreaKlinis as $row) {
		        		$selected = '';
		        		if($selectedAreaKeperawatan === $row['MAKND_KODE']){
		        			$selected = 'selected';
		        		}
						$optAreaKeperawatan .= '<option value="'.$row['MAKND_KODE'].'" '.$selected.'>'.$row['MAKND_NAMA'].'</option>';
					}
					$optAreaKeperawatan .= '</select>';

					$optKFK = '<option value="">...</option>';
					if($selectedAreaKeperawatan){
						$dataKFK = $this->getKFKByParams($selectedAreaKeperawatan);
						$dataKFK = $dataKFK['data'];
		        		foreach ($dataKFK as $row) {
			        		$selected = '';
			        		if($selectedKFK === $row['id']){
			        			$selected = 'selected';
			        		}
		        			$optKFK .= '<option value="'.$row['id'].'" '.$selected.'>'.$row['text'].'</option>';
		        		}
					}

					if($tipeKetenagakerjaan == '4'){
						$labelArea = 'Area Nakes Lain';
						$labelKfk = 'KKF';
					}
					else{
						$labelArea = 'Area Keperawatan';
						$labelKfk = 'KFK';
					}

					$response['tdNamaKSM'] = '<td class="standartTdWidth">'.$labelArea.'</td>
								<td>
								'.$optAreaKeperawatan.'
								</td>';
					$response['tdSubKSM'] = '<td class="standartTdWidth">'.$labelKfk.'</td>
								<td>
									<select id="selectKFKKetenagakerjaan" style="width: 160px;" name="KFKKetenagakerjaan" disabled>
									'.$optKFK.'
									</select>
								</td>';
					$response['status'] = TRUE;
					$response['msg'] = 'Berhasil mengambil data form.';
				}
				else{
					$this->load->model('sdm/mst_pegawai_model');
			        $data = $this->mst_pegawai_model->getAllSmf();
			        $optSubKSM = '';
			        $optNamaKSM = '<select id="idSmfSpkDokterKetenagakerjaan" style="width: 160px;" name="kodeSmfSpkDokterKetenagakerjaan" disabled>';
			        $optNamaKSM .= '<option value="">...</option>';
			        if ($data->num_rows() > 0) {
			        	if($selectedMSMF){
			        		$dataSubMsf = $this->getSubSmfByParams($selectedMSMF);
							$dataSubMsf = $dataSubMsf['data'];
			        		foreach ($dataSubMsf as $row) {
				        		$selected = '';
				        		if($selectedSubSMF === $row['id']){
				        			$selected = 'selected';
				        		}
			        			$optSubKSM .= '<option value="'.$row['id'].'" '.$selected.'>'.$row['text'].'</option>';
			        		}
			        	}
			            foreach ($data->result() as $row) {
			            	if ($selectedMSMF && $row->MSMF_KODE == $selectedMSMF) {
			                    $selected_value = "selected";
			                } else {
			                    $selected_value = "";
			                }
			                $optNamaKSM .= '<option value="' . $row->MSMF_KODE . '" '.$selected_value.'>' . $row->MSMF_NAMA . '</option>';
			            }
			        }
			        $optNamaKSM .= '</select>';

		        	

					$response['tdNamaKSM'] = '<td class="standartTdWidth">Nama KSM</td>
								<td>
								'.$optNamaKSM.'
								</td>';
					$response['tdSubKSM'] = '<td class="standartTdWidth">Sub. KSM</td>
								<td>
									<select id="selectSubSmfSpkDokterKetenagakerjaan" style="width: 160px;" name="kodeSubSmfSpkDokterKetenagakerjaan" disabled>
									'.$optSubKSM.'
									</select>
								</td>';
					$response['status'] = TRUE;
					$response['msg'] = 'Berhasil mengambil data form.';
				}
				$response['tipeKetenagakerjaan'] = $tipeKetenagakerjaan;
			}
			else{
				$response['status'] = FALSE;
				$response['msg'] = "Terjadi kesalahan. Tipe pegawai berdasarkan jenis tenaga kerja tidak ditemukan. Mohon hubungi administrator.";
			}
		}
		else{
			$response['msg'] = 'Jenis ketenagakerjaan tidak ditemukan. Mohon hubungi administrator IT untuk mengisi jenis ketenagakerjaan.';
		}
		echo json_encode($response);
	}
	public function getKFKByAreaKep()
	{
		$response = array('status'=>FALSE,
							'msg'=>'',
							'options'=>'<option value="">...</option>');


		$areaKep = $this->input->post('areaKeperawatan');
		if($areaKep){
			$dataKFK = $this->getKFKByParams($areaKep);
			$dataKFK = $dataKFK['data'];
			if (!empty($dataKFK)) {
				foreach ($dataKFK as $row) {
					$response['options'] .='<option value="'.$row['id'].'">'.$row['text'].'</option>'; 
				}
			}
		}
		echo json_encode($response);
	}
	public function deleteDataPenugasan()
	{
	 	$kodePegawai = $this->input->post('kodePegawai');
	 	$tupId = $this->input->post('tupId');
	 	$loginAsSdmAdmin = !empty(array_intersect($this->session->userdata('usergrouplist'), array(GROUP_SUPERVISOR_SDM)))? true: false;
		$loginAsSuperAdmin = $this->session->userdata('isadmin')? true: false;
	 	if($loginAsSdmAdmin || $loginAsSuperAdmin){
	 		$doDelete = $this->trans_penugasan_pegawai_model->deleteDataPenugasan($kodePegawai, $tupId);
	 		$return = $doDelete;
	 		$dataHistoryPenugasan = $this->loadDataHistoryPenugasan(TRUE);
	 		$return['dataHistoryPenugasan'] = $dataHistoryPenugasan['dataHistoryPenugasan'];
	 	}
	 	else{
	 		$return = array(
	 			'status'=>false,
	 			'msg'=>'anda tidak punya hak akses untuk menghapus.',
	 			'dataHistoryPenugasan'=>array(),
	 		);
	 	}
	 	echo json_encode($return);
	}
	public function deleteDataGolonganPegawai()
	{
	 	$kodePegawai = $this->input->post('kodePegawai');
	 	$TGP_ID = $this->input->post('idTrans');
	 	$loginAsSdmAdmin = !empty(array_intersect($this->session->userdata('usergrouplist'), array(GROUP_SUPERVISOR_SDM)))? true: false;
		$loginAsSuperAdmin = $this->session->userdata('isadmin')? true: false;
	 	if($loginAsSdmAdmin || $loginAsSuperAdmin){
	 		$doDelete = $this->trans_penugasan_pegawai_model->deleteDataGolonganPegawai($kodePegawai, $TGP_ID);
	 		$return = $doDelete;
	 		$dataHistoryGolonganPegawai = $this->loadDataHistoryGolonganPegawai(TRUE);
	 		$return['dataHistoryGolonganPegawai'] = $dataHistoryGolonganPegawai['dataHistoryGolonganPegawai'];
	 	}
	 	else{
	 		$return = array(
	 			'status'=>false,
	 			'msg'=>'anda tidak punya hak akses untuk menghapus.',
	 			'dataHistoryGolonganPegawai'=>array(),
	 		);
	 	}
	 	echo json_encode($return);
	}
	public function deleteDataJabFungsional()
	{
	 	$kodePegawai = $this->input->post('kodePegawai');
	 	$TJFPEG_ID = $this->input->post('idTrans');
	 	$loginAsSdmAdmin = !empty(array_intersect($this->session->userdata('usergrouplist'), array(GROUP_SUPERVISOR_SDM)))? true: false;
		$loginAsSuperAdmin = $this->session->userdata('isadmin')? true: false;
	 	if($loginAsSdmAdmin || $loginAsSuperAdmin){
	 		$doDelete = $this->trans_penugasan_pegawai_model->deleteDataJabFungsional($kodePegawai, $TJFPEG_ID);
	 		$return = $doDelete;
	 		$dataHistoryJabFungsional = $this->loadDataHistoryJabFungsional(TRUE);
	 		$return['dataHistoryJabFungsional'] = $dataHistoryJabFungsional['dataHistoryJabFungsional'];
	 	}
	 	else{
	 		$return = array(
	 			'status'=>false,
	 			'msg'=>'anda tidak punya hak akses untuk menghapus.',
	 			'dataHistoryJabFungsional'=>array(),
	 		);
	 	}
	 	echo json_encode($return);
	}
	public function deleteDataJabatanStruktural()
	{
	 	$kodePegawai = $this->input->post('kodePegawai');
	 	$TJSPEG_ID = $this->input->post('idTrans');
	 	$loginAsSdmAdmin = !empty(array_intersect($this->session->userdata('usergrouplist'), array(GROUP_SUPERVISOR_SDM)))? true: false;
		$loginAsSuperAdmin = $this->session->userdata('isadmin')? true: false;
	 	if($loginAsSdmAdmin || $loginAsSuperAdmin){
	 		$doDelete = $this->trans_penugasan_pegawai_model->deleteDataJabatanStruktural($kodePegawai, $TJSPEG_ID);
	 		$return = $doDelete;
	 		$data = $this->loadDataHistoryJabatanStruktural(TRUE);
	 		$return['data'] = $data['data'];
	 	}
	 	else{
	 		$return = array(
	 			'status'=>false,
	 			'msg'=>'anda tidak punya hak akses untuk menghapus.',
	 			'data'=>array(),
	 		);
	 	}
	 	echo json_encode($return);
	}
	public function deleteDataPenghargaan()
	{
	 	$kodePegawai = $this->input->post('kodePegawai');
	 	$TPENGP_ID = $this->input->post('idTrans');
	 	$loginAsSdmAdmin = !empty(array_intersect($this->session->userdata('usergrouplist'), array(GROUP_SUPERVISOR_SDM)))? true: false;
		$loginAsSuperAdmin = $this->session->userdata('isadmin')? true: false;
	 	if($loginAsSdmAdmin || $loginAsSuperAdmin){
	 		$doDelete = $this->trans_penugasan_pegawai_model->deleteDataPenghargaan($kodePegawai, $TPENGP_ID);
	 		$return = $doDelete;
	 		$dataHistoryPenghargaanPegawai = $this->loadDataHistoryPenghargaanPegawai($kodePegawai);
	 		$return['dataHistoryPenghargaanPegawai'] = $dataHistoryPenghargaanPegawai['dataHistoryPenghargaanPegawai'];
	 	}
	 	else{
	 		$return = array(
	 			'status'=>false,
	 			'msg'=>'anda tidak punya hak akses untuk menghapus.',
	 			'dataHistoryPenghargaanPegawai'=>array(),
	 		);
	 	}
	 	echo json_encode($return);
	}
	public function deleteDataKeluargaPegawai()
	{
	 	$kodePegawai = $this->input->post('kodePegawai');
	 	$MKP_KODE = $this->input->post('transId');
	 	$loginAsSdmAdmin = !empty(array_intersect($this->session->userdata('usergrouplist'), array(GROUP_SUPERVISOR_SDM)))? true: false;
		$loginAsSuperAdmin = $this->session->userdata('isadmin')? true: false;
	 	if($loginAsSdmAdmin || $loginAsSuperAdmin){
	 		$doDelete = $this->trans_penugasan_pegawai_model->deleteDataKeluargaPegawai($kodePegawai, $MKP_KODE);
	 		$return = $doDelete;
	 		$dataKeluargaPegawai = $this->loadDataHistoryDataKeluargaPegawai(TRUE);
	 		$return['dataKeluargaPegawai'] = $dataKeluargaPegawai['dataKeluargaPegawai'];
	 	}
	 	else{
	 		$return = array(
	 			'status'=>false,
	 			'msg'=>'anda tidak punya hak akses untuk menghapus.',
	 			'dataKeluargaPegawai'=>array(),
	 		);
	 	}
	 	echo json_encode($return);
	}
	public function deleteDataStrPegawai()
	{
	 	$kodePegawai = $this->input->post('kodePegawai');
	 	$TSTRP_ID = $this->input->post('transId');
	 	$loginAsSdmAdmin = !empty(array_intersect($this->session->userdata('usergrouplist'), array(GROUP_SUPERVISOR_SDM)))? true: false;
		$loginAsSuperAdmin = $this->session->userdata('isadmin')? true: false;
	 	if($loginAsSdmAdmin || $loginAsSuperAdmin){
	 		$doDelete = $this->trans_penugasan_pegawai_model->deleteDataStrPegawai($kodePegawai, $TSTRP_ID);
	 		$return = $doDelete;
	 		$dataStrPegawai = $this->loadDataHistoryStrPegawai(TRUE);
	 		$return['dataStrPegawai'] = $dataStrPegawai['dataStrPegawai'];
	 	}
	 	else{
	 		$return = array(
	 			'status'=>false,
	 			'msg'=>'anda tidak punya hak akses untuk menghapus.',
	 			'dataStrPegawai'=>array(),
	 		);
	 	}
	 	echo json_encode($return);
	}
	public function deleteDataCorpGrade()
	{
	 	$kodePegawai = $this->input->post('kodePegawai');
	 	$TCGP_ID = $this->input->post('idTrans');
	 	$loginAsSdmAdmin = !empty(array_intersect($this->session->userdata('usergrouplist'), array(GROUP_SUPERVISOR_SDM)))? true: false;
		$loginAsSuperAdmin = $this->session->userdata('isadmin')? true: false;
	 	if($loginAsSdmAdmin || $loginAsSuperAdmin){
	 		$doDelete = $this->trans_penugasan_pegawai_model->deleteDataCorpGrade($kodePegawai, $TCGP_ID);
	 		$return = $doDelete;
	 		$dataHistoryCorpGrade = $this->loadDataHistoryCorpGrade(TRUE);
	 		$return['dataHistoryCorpGrade'] = $dataHistoryCorpGrade['dataHistoryCorpGrade'];
	 	}
	 	else{
	 		$return = array(
	 			'status'=>false,
	 			'msg'=>'anda tidak punya hak akses untuk menghapus.',
	 			'dataHistoryCorpGrade'=>array(),
	 		);
	 	}
	 	echo json_encode($return);
	}
	public function getKategoriPendidikan()
	{
		$return = array(
			'status'=> '0',
			'msg'=>'Kategori Pendidikan Tidak Ditemukan.',
			'opsiKategoriPendidikan'=> '',
		);
		$ref_pendidikan = $this->input->post('ref_pendidikan');
		$kategoriPendidikan = $this->trans_penugasan_pegawai_model->getMapKategoriPendidikan($ref_pendidikan, $this->input->post());
		$opsiKategoriPendidikan = '';
		if(!empty($kategoriPendidikan)){
			foreach ($kategoriPendidikan as $row) {
				$opsiKategoriPendidikan .= '<option value="'.$row['RKP_KODE'].'">'.$row['RKP_NAMA'].'</option>';
			}

			$return = array(
				'status'=> '1',
				'msg'=>'',
				'opsiKategoriPendidikan'=> $opsiKategoriPendidikan
			);
		}
		
		echo json_encode($return);
	}

	public function getSubKategoriPendidikan()
	{
		$return = array(
			'status'=> '0',
			'msg'=>'Sub Kategori Pendidikan Tidak Ditemukan.',
			'opsiKategoriPendidikan'=> '',
		);

		$kategoriPendidikan = $this->trans_penugasan_pegawai_model->getSubKategoriPendidikan($this->input->post());
		$opsiKategoriPendidikan = '';
		if(!empty($kategoriPendidikan)){
			foreach ($kategoriPendidikan as $row) {
				$opsiKategoriPendidikan .= '<option value="'.$row['RKP_KODE'].'">'.$row['RKP_NAMA'].'</option>';
			}

			$return = array(
				'status'=> '1',
				'msg'=>'',
				'opsiKategoriPendidikan'=> $opsiKategoriPendidikan
			);
		}
		
		echo json_encode($return);
	}

	public function getMstProdi()
	{
		$return = array(
			'status'=> '0',
			'msg'=>'Data Prodi/Jurusan Tidak Ditemukan.',
			'opsiMstProdi'=> '',
		);
		$kodePegawai = $this->input->post('kodePegawai');
		$ref_pendidikan = $this->input->post('ref_pendidikan');
		$kategori_pendidikan = $this->input->post('kategori_pendidikan');
		$kategoriKetenagakerjaan = $this->trans_penugasan_pegawai_model->getKategoriKetenagakerjaan($ref_pendidikan, $kategori_pendidikan);

		$mstProdi = $this->trans_penugasan_pegawai_model->getMapMstProdi($ref_pendidikan, $kategori_pendidikan, $kategoriKetenagakerjaan);
		$opsiMstProdi = '';
		if(!empty($mstProdi)){
			foreach ($mstProdi as $row) {
				$opsiMstProdi .= '<option value="'.$row['MPS_KODE'].'">'.$row['MPS_NAMA'].'</option>';
			}

			$return = array(
				'status'=> '1',
				'msg'=>'',
				'opsiMstProdi'=> $opsiMstProdi
			);
		}
		
		echo json_encode($return);
	}

	public function simpanStrPegawai()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Data tidak disimpan. Belum ada pegawai yang dipilih.',
			'data' => array()
		);

		$status_upload_str = 'no'; /*no = no_upload, true=berhasil upload, false = gagal Upload*/
		$status_upload_verif_str = 'no'; /*no = no_upload, true=berhasil upload, false = gagal Upload*/

		$post = $this->input->post();

		$post['user'] = $this->user;
		$post['file_str'] = '';
		$post['file_verif_str'] = '';

		if(!empty($post['tgl_sk'])){
			$post['tgl_sk'] = $this->ubah_format_tanggal($post['tgl_sk'], 'd-m-Y', 'm/d/Y');
		}
		if(!empty($post['tgl_awal'])){
			$post['tgl_awal'] = $this->ubah_format_tanggal($post['tgl_awal'], 'd-m-Y', 'm/d/Y');
		}
		if(!empty($post['tgl_akhir'])){
			$post['tgl_akhir'] = $this->ubah_format_tanggal($post['tgl_akhir'], 'd-m-Y', 'm/d/Y');
		}

		$files = $_FILES;
		if(!empty($post['kodePegawai'])){
			if(!empty($files['file_str']['tmp_name'])){
				$dataServer = getSettingFileSharingServer('upload_str');

				if ($dataServer) {
					$file = $_FILES['file_str'];
					$tmpFile = $file['tmp_name'];
					$milliseconds = round(microtime(TRUE) * 1000);
					$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));

					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$status_upload_str = TRUE;

						$post['file_str'] = $fileName;
					} else {
						$status_upload_str = false;
						$response['msg'] = 'File Ijazah Gagal Terupload Dengan Pesan : '.$putFile['message'];

					}
				} else {
					$status_upload_str = false;
					$response['msg'] = 'File Ijazah Gagal Terupload Dengan Pesan : Pengaturan FTP tidak ditemukan.';
				}
			}
			if(!empty($files['file_verif_str']['tmp_name']) ){
				$dataServer = getSettingFileSharingServer('upload_verif_str');

				if ($dataServer) {
					$file = $_FILES['file_verif_str'];
					$tmpFile = $file['tmp_name'];
					$milliseconds = round(microtime(TRUE) * 1000);
					$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));

					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$status_upload_verif_str = TRUE;

						$post['file_verif_str'] = $fileName;
					} else {
						$status_upload_verif_str = false;
						$response['msg'] = 'File Verif Gagal Terupload Dengan Pesan : '.$putFile['message'];
					}
				} else {
					$status_upload_verif_str = false;
					$response['msg'] = 'File Verif Gagal Terupload Dengan Pesan : Pengaturan FTP tidak ditemukan.';
				}
			}
			if($status_upload_str && $status_upload_verif_str){
				$link = $this->input->post('link');
				$arr_kode_unit = explode('#', $this->session->userdata('unit_satker_user'));
				$is_auto_verif = $this->isAutoVerif($link, $arr_kode_unit);
				$post['is_auto_verif_data_sdm'] = '0';
				if($is_auto_verif){
					$post['is_auto_verif_data_sdm'] = '1';
				}
				$response = $this->trans_penugasan_pegawai_model->dbSimpanStrPegawai($post);
			}
		}
		
		echo json_encode($response);
	}

	public function loadDataHistoryStrPegawai($fromLocal = false)
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Tidak Ada Data STR Pegawai.',
			'dataStrPegawai' => array()
		);
		$result = array();

		if (!empty($_POST['kodePegawai'])) {
			$data = $this->trans_penugasan_pegawai_model->getStrPegawai($_POST['kodePegawai']);
			// Set Data
			if(!empty($data)){
				$response = array(
					'status' => TRUE,
					'msg' => 'Berhasil',
					'dataStrPegawai' => $data
				);
			}
		}
		if($fromLocal){
			return $response;
		}
		else{
			echo json_encode($response);
		}
	}

	public function verifStrPegawai()
	{
		$return = array(
						'status'=>0,
						'msg'=>'Terjadi Gagal Verifikasi.',
						'dataStrPegawai'=>array()
					);
		$TSTRP_ID = $_POST['TSTRP_ID'];
		$kodePegawai = $_POST['kodePegawai'];
		$cmd = $this->trans_penugasan_pegawai_model->verifStrPegawai($TSTRP_ID);
		if($cmd['status']){
			$dataStrPegawai = $this->trans_penugasan_pegawai_model->getStrPegawai($kodePegawai);
			$return = array(
							'status'=>1,
							'msg'=>$cmd['msg'],
							'dataStrPegawai' => $dataStrPegawai
						);
		}
		echo json_encode($return);
	}

	public function listLembagaPembuatStr() {
		if (!empty($_POST['q'])) {
			$key = $_POST['q'];

			$retval = array();
			$data = $this->trans_penugasan_pegawai_model->listLembagaPembuatStr($key);
			if ($data->num_rows() > 0) {
				foreach ($data->result() as $row) {
					$retval[] = array(
						'id' => $row->MLPS_KODE,
						'text' => $row->MLPS_NAMA,
					);
				}
			}

			echo json_encode($retval);
		}
	}

	function previewFilePemberkasan(){
		$kodePegawai = $this->input->get('kodePegawai');
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);

		if (!empty($kodePegawai)) {
			$data = $this->trans_penugasan_pegawai_model->getFileBerkasPendaftaran($kodePegawai);
			
			if ($data) {
				$row = $data;
				$namaFile = $row['MPG_FILE_BERKAS_PENDAFTARAN'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_pemberkasan_pegawai', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}

	public function pengaktifanKembaliPegawai()
	{
		$kodePegawai = $this->input->post('kodePegawai');
		$aktifkan = $this->trans_penugasan_pegawai_model->pengaktifanKembaliPegawai($kodePegawai);
		if($aktifkan){
			$ret['status'] = true;
		}
		else{
			$ret['status'] = false;
		}
		echo json_encode($ret);
	}

	public function penonaktifanPegawai()
	{
    	$kodePegawai = $this->input->post('kodePegawai');
    	$alasanPenonaktifan = $this->input->post('alasanPenonaktifan');
    	$keteranganPenonaktifan = $this->input->post('keteranganPenonaktifan');
    	$tglMulaiPenonaktifan = $this->input->post('tglMulaiPenonaktifan');
    	$noSuratPenonaktifan = $this->input->post('noSuratPenonaktifan');
    	$statusAktifPegawai = $this->input->post('statusAktifPegawai');

    	/*VALIDATION BY PHP*/
    	$valid_warning = '';
    	if(!$alasanPenonaktifan){
			if($valid_warning==''){
				$valid_warning .='Alasan Penonaktifan';
			}
			else{
				$valid_warning .=', Alasan Penonaktifan';
			}
    	}
    	if(!$keteranganPenonaktifan){
			if($valid_warning==''){
				$valid_warning .='Keterangan';
			}
			else{
				$valid_warning .=', Keterangan';
			}
    	}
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
    					'msg'=>$valid_warning.' wajib diisi.',
    					'updated'=>array());
    	}
    	else{
			$isAktifPegawai = '';
	    	if($kodePegawai != ''){
	    		$isAktifPegawai = $this->trans_penugasan_pegawai_model->cekStatusAktif($kodePegawai);
	    	}

	    	if(!empty($isAktifPegawai)){
	    		if($isAktifPegawai['MPG_ISAKTIF'] == '1'){
	    			$data_simpan = $_POST;
	    			$data_simpan['namaFileSurat'] = '';
	    			//$data_simpan['tglMulai'] = ubah_format_tanggal($_POST['tglMulai'], 'd-m-Y', )
	    			if (!empty($_FILES['fileSuratPenonaktifan']['tmp_name'])) {
	    				$dataServer = getSettingFileSharingServer('upload_surat_penonaktifan');

	    				if ($dataServer) {
							$file = $_FILES['fileSuratPenonaktifan'];
							$tmpFile = $file['tmp_name'];
							$milliseconds = round(microtime(TRUE) * 1000);
							$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));

							// put file to FTP server
							$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

							if ($putFile['status']) {
								$data_simpan['namaFileSurat'] = $fileName;
							} else {
								$ret = array('status'=>'0',
	    									'msg'=>'Terjadi kesalahan saat upload file surat. Tunggu beberapa saat, kemudian muat ulang halaman dan coba kembali.',
	    									'updated'=>array());

								echo json_encode($ret);
								return FALSE;
							}
						} else {
							$ret = array('status'=>'0',
	    									'msg'=>'Pengaturan FTP upload file surat tidak ditemukan. Data belum disimpan!',
	    									'updated'=>array());

							echo json_encode($ret);
							return FALSE;
						}
	    			}
	    			$retSimpanPenonaktifan = $this->trans_penugasan_pegawai_model->simpanPenonaktifan($kodePegawai, $data_simpan);
	    			$ret = $retSimpanPenonaktifan;	
	    		}
	    		else{
	    			$ret = array('status'=>'0',
	    					'msg'=>'Pegawai sudah berstatus non aktif',
	    					'updated'=>array());
	    		}
	    	}
	    	else{
	    		$ret = array('status'=>'0',
	    					'msg'=>'Pegawai tidak ditemukan. Refresh halaman dan coba lagi.',
	    					'updated'=>array());
	    	}
	    }

    	echo json_encode($ret);
	}

	public function getTableSipStrActive()
	{
		$kodePegawai = $this->input->post('kodePegawai');
		$dataSipStr = $this->isSipStr($kodePegawai);
		$tableStr = '';
		if($dataSipStr['str']){
			$tableStr .= '<h5 style="font-weight: bold;">TABEL STR YANG MASIH AKTIF</h5>
				<table class="table table-bordered">
				<tr style="background-color: #f5f5f5";>
					<td style="text-align: center; font-weight:bold;">NO SK</td>
					<td style="text-align: center; font-weight:bold;">TANGGAL AWAL</td>
					<td style="text-align: center; font-weight:bold;">TANGGAL AKHIR</td>
					<td style="text-align: center; font-weight:bold;">SPESIALIS</td>
				</tr>
			';
			foreach ($dataSipStr['str'] as $key => $value) {
				$spesialis = ($value['RPPS_KODE'] != '00' && $value['RPPS_KODE'] != '')?$value['RPPS_KODE']:' - ';

				$tableStr.='<tr>
					<td>'.$value['TSTRP_NOSK'].'</td>
					<td>'.$value['TSTRP_TGL_AWAL'].'</td>
					<td>'.$value['TSTRP_TGL_AKHIR'].'</td>
					<td>'.$value['RPPS_NAMA'].'</td>
				</tr>';
			}
			$tableStr .= '</table>';
		}
		$tableSip = '';
		if($dataSipStr['sip']){
			$tableSip .= '<h5 style="font-weight: bold;">TABEL SIP YANG MASIH AKTIF</h5>
				<table class="table table-bordered">
				<tr style="background-color: #f5f5f5";>
					<td style="text-align: center; font-weight:bold;">NO SK</td>
					<td style="text-align: center; font-weight:bold;">TANGGAL AWAL</td>
					<td style="text-align: center; font-weight:bold;">TANGGAL AKHIR</td>
					<td style="text-align: center; font-weight:bold;">SPESIALIS</td>
				</tr>
			';
			foreach ($dataSipStr['sip'] as $key => $value) {
				$spesialis = ($value['RPPS_KODE'] != '00' && $value['RPPS_KODE'] != '')?$value['RPPS_KODE']:' - ';

				$tableSip.='<tr>
					<td>'.$value['TSD_NOSK'].'</td>
					<td>'.$value['TSD_TGL_AWAL'].'</td>
					<td>'.$value['TSD_TGL_AKHIR'].'</td>
					<td>'.$value['RPPS_NAMA'].'</td>
				</tr>';
			}
			$tableSip .= '</table>';
		}

		//$tableSipStr = $tableStr.$tableSip;

		$response= array('tableSip'=>$tableSip,
						'tableStr'=>$tableStr);
		echo json_encode($response);
	}

	public function isSipStr($kodePegawai)
	{
		$isStr = $this->trans_penugasan_pegawai_model->isStr($kodePegawai);
		$isSip = $this->trans_penugasan_pegawai_model->isSip($kodePegawai);
		$data['str'] = $isStr;
		$data['sip'] = $isSip;
		return $data;
	}

	public function save() {
		$retval = array(
			'save' => '0',
			'msg' => 'Parameter yang dikirim tidak valid',
			'dataPegawai' => array(),
		);
		if (isset($_POST['aksi'])) {
			$aksi = $_POST['aksi'];
			if(!isset($_POST['bisaWFH'])){
				$_POST['bisaWFH'] = '0';
			}
			$dataPegawai = $_POST;
			$dataPegawaiFiles = $_FILES;
			$filefoto = null;
			$fileParaf = null;
			$filePemberkasan = null;
			$flagFilePemberkasan = true;
			$flagValidasi = true;
			$response['msg'] = '';

			//make validasi form by php here
			if(strlen($dataPegawai['namaKartuPegawai']) > 15 ){
				$flagValidasi = false;
				$retval['msg'] = 'Data Belum Berhasil disimpan. Panjang karakter nama kartu pegawai melebihi 15.';
			}

			//validation for nip already used when insert data
			$nipExist = $this->trans_penugasan_pegawai_model->nipExist($dataPegawai['nip']);
			if($nipExist && empty($dataPegawai['kodePegawai'])){
				$flagValidasi = false;
				$retval = array(
					'save' => '0',
					'msg' => 'Data tidak dapat disimpan. NIP bersangkutan sudah ada di database!',
					'kodePegawai' => '',
					'dataPegawai' => array(),
				);
			}
			if($dataPegawai['noRmDIP']){
				$noRmDIPLen = strlen($dataPegawai['noRmDIP']);
				if($noRmDIPLen < 8){
					$additionalZeroLen = 8-(int)$noRmDIPLen;
					$dataPegawai['noRmDIP'] = str_repeat('0', $additionalZeroLen).$dataPegawai['noRmDIP'];
				}

				$cekIsNoRmExist = $this->trans_penugasan_pegawai_model->cekIsNoRmExist($dataPegawai['noRmDIP']);
				if(!$cekIsNoRmExist){
					$flagValidasi = false;
					$retval = array(
						'save' => '0',
						'msg' => 'NO RM pegawai yang anda masukkan tidak terdaftar di sistem atau telah dimatikan.',
						'kodePegawai' => '',
						'dataPegawai' => array(),
					);
				}
			}
			// EOL make validasi form by php here

			if($flagValidasi){
				if (!empty($_FILES['foto']['tmp_name'])) {
					list($image_width, $image_height) = getimagesize($dataPegawaiFiles['foto']['tmp_name']);
					$image_orientation = $image_width / $image_height > 1 ? 'landscape' : 'portrait';
					//resize
					$config['image_library'] = 'gd2';
					$config['source_image'] = $dataPegawaiFiles['foto']['tmp_name'];
					$config['create_thumb'] = FALSE;
					$config['maintain_ratio'] = TRUE;
					$config['max_width'] = 450;
					$config['max_height'] = 600;

					if ($image_orientation == 'landscape') {
						$config['width'] = $image_width;
						$config['height'] = $config['max_height'];
					} else {
						$config['width'] = $config['max_width'];
						$config['height'] = $image_height;
					}
					$this->load->library('image_lib', $config);

					$this->image_lib->resize();
					$this->image_lib->clear();
					unset($config);

					list($image_width, $image_height) = getimagesize($dataPegawaiFiles['foto']['tmp_name']);
					$image_orientation = $image_width / $image_height > 1 ? 'landscape' : 'portrait';
					//crop
					$config['image_library'] = 'gd2';
					$config['source_image'] = $dataPegawaiFiles['foto']['tmp_name'];
					$config['create_thumb'] = FALSE;
					$config['maintain_ratio'] = FALSE;
					$config['width'] = 450;
					$config['height'] = 600;

					if ($image_orientation == 'landscape') {
						$config['x_axis'] = (($image_width / 2) - ($config['width'] / 2));
					} else {
						$config['y_axis'] = (($image_height / 2) - ($config['height'] / 2));
					}
					$this->image_lib->initialize($config);

					$this->image_lib->crop();
					$this->image_lib->clear();
					unset($config);

					$filefoto = file_get_contents($dataPegawaiFiles['foto']['tmp_name']);
				}

				if (!empty($dataPegawai['base64ImageDataParaf'])) {
					$fileParaf = $this->base64ToFile($dataPegawai['base64ImageDataParaf']);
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
					$config['allowed_types'] 	= 'gif|jpg|jpeg|JPG|JPEG|png|PNG|pdf|xlsx|xls|doc|docx|ppt|pptx';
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
							$response['msg'] =  'Gagal memindah file ke FTP file sharing.';
							$flagFilePemberkasan = false;
						}
					}
					else
					{
						$response['msg'] =  'Tambah pegawai dan upload file gagal, dengan pesan error : '.$this->upload->display_errors();
						$flagFilePemberkasan = false;
					}
				}

				
					if($flagFilePemberkasan){
						if (!empty($filefoto)) {
							$dataPegawai['fileFoto'] = $filefoto;
						}

						if (!empty($fileParaf)) {
							$dataPegawai['fileParaf'] = $fileParaf;
						}

						$dataPegawai['filePemberkasan'] = '';
						if (!empty($filePemberkasan)) {
							$dataPegawai['filePemberkasan'] = $filePemberkasan;
						}

						$getPegawaiDb = $this->trans_penugasan_pegawai_model->getDataPegawaiByKodePegawai($dataPegawai['kodePegawai']);

						$dataPegawaiDb = array();
						if ($getPegawaiDb->num_rows() > 0) {
							$dataPegawaiDb = $this->arrDetailPegawai($getPegawaiDb->row());
						}

						/*pengubahan nama akibat field name convension biar ga tabrakan*/
						if(isset($dataPegawai['gelarDepanDIP'])) {
							$dataPegawai['gelarDepan'] = $dataPegawai['gelarDepanDIP'];
							unset($dataPegawai['gelarDepanDIP']);

						}

						if(isset($dataPegawai['gelarBelakangDIP'])) {
							$dataPegawai['gelarBelakang'] = $dataPegawai['gelarBelakangDIP'];
							unset($dataPegawai['gelarBelakangDIP']);
						}

						// implode penyakit komorbid
						

						// $penyakitKomorbid = !empty($dataPegawai['penyakitKomorbid'])? implode("|", $dataPegawai['penyakitKomorbid']): '';
						$penyakitKomorbid = '';
						if($dataPegawai['penyakitKomorbid']){
							foreach ($dataPegawai['penyakitKomorbid'] as $key => $value) {
								if($value != ''){
									if($penyakitKomorbid != ''){
										$penyakitKomorbid .= '|'.$value;						
									}
									else{
										$penyakitKomorbid .= $value;	
									}
								}
							}
						}
						unset($dataPegawai['penyakitKomorbid']);
						$dataPegawai['penyakitKomorbid'] = $penyakitKomorbid;

						// implode JENIS vaksin
						$jenisVaksin = !empty($dataPegawai['jenisVaksin'])? implode("|", $dataPegawai['jenisVaksin']): '';
						unset($dataPegawai['jenisVaksin']);
						$dataPegawai['jenisVaksin'] = $jenisVaksin;

						// implode tanggal vaksin
						$tanggalVaksin = !empty($dataPegawai['tanggalVaksin'])? implode("|", $dataPegawai['tanggalVaksin']): '';
						unset($dataPegawai['tanggalVaksin']);
						$dataPegawai['tanggalVaksin'] = $tanggalVaksin;

						// implode tanggal vaksin Hepatitis B
						$tanggalVaksinHepatitisB = !empty($dataPegawai['tanggalVaksinHepatitisB'])? implode("|", $dataPegawai['tanggalVaksinHepatitisB']): '';
						unset($dataPegawai['tanggalVaksinHepatitisB']);
						$dataPegawai['tanggalVaksinHepatitisB'] = $tanggalVaksinHepatitisB;

						/*pengubahan nama akibat field name convension biar ga tabrakan*/

						$dataUbah = array_diff_assoc($dataPegawai, $dataPegawaiDb);
// echo '<pre>'; var_dump($dataUbah); echo '</pre>';
// echo '<pre>'; var_dump($dataPegawaiDb); echo '</pre>';
// die();
						$kodePegawai = $dataPegawai['kodePegawai'];
						if(empty($dataPegawai['kodePegawai'])){	
								$dataPegawai['userId'] = $this->user;
								$create = $this->trans_penugasan_pegawai_model->create($dataPegawai);
								if($create){
									$kodePegawai = $create;
								}
						}
						else{
							$create = $this->trans_penugasan_pegawai_model->updateDataPegawai($dataPegawai['kodePegawai'], $dataUbah, $dataPegawaiDb);
						}

						if ($create) {
							$filter = array(
								'filter'=>'kodePegawai',
								'kodePegawai'=>$kodePegawai,
								'nip'=>'',
								'nama'=>'',
								'handkey'=>'',
							);
							$dataPegawaiByFilter = $this->trans_penugasan_pegawai_model->getDataPegawaiByFilter($filter);

							$arrDataPegawai = array();

							$row = $dataPegawaiByFilter->row();
							$arrDataPegawai = array(
								'jenisKetenagakerjaan'=> $row->REF_JNS_TNGKRJ_RJKTK_KODE,
								'tipePegawai'=> !empty($row->MPG_TIPE_PEGAWAI) ? $row->MPG_TIPE_PEGAWAI : '-',
								'status_pegawai'=> !empty($row->RJPG_NAMA) ? $row->RJPG_NAMA : '-',
								'handkey'=>$row->MPG_HANDKEY,
								'kodePegawai' => $row->MPG_KODE,
								'nip' => $row->MPG_NIP,
								'nama' => trim($row->MPG_GELAR_DEPAN . ' ' . $row->MPG_NAMA . ' ' . $row->MPG_GELAR_BELAKANG),
								'jenisKelamin' => $row->MPG_JK,
								'pangkat' => '-',
								'golongan' => !empty($row->RGPG_NAMA) ? $row->RGPG_NAMA : '-',
								'tempatLahir' => !empty($row->MPG_TMP_LAHIR) ? $row->MPG_TMP_LAHIR : '-',
								'tanggalLahir' => !empty($row->MPG_TGL_LAHIR) ? $row->MPG_TGL_LAHIR : '-',
								'umur' => !empty($row->UMUR) ? $row->UMUR : '-',
								'kodeAgama' => !empty($row->REF_AGAMA_RAG_KODE) ? $row->REF_AGAMA_RAG_KODE : '',
								'noHp' => !empty($row->MPG_HP) ? $row->MPG_HP : '-',
								'noTelp' => !empty($row->MPG_NO_TELP) ? $row->MPG_NO_TELP : '-',
								'statusAktifPegawaiKode' => $row->MPG_ISAKTIF,
								'statusAktifPegawaiText' => !empty($row->MPG_ISAKTIF) ? 'Aktif' : 'Tidak Aktif',
								'emailInstansiDIP' => $row->MPG_EMAIL_INSTANSI,
								'namaIbuDIP' => $row->MPG_NAMA_IBU
							);


							$retval = array(
								'save' => '1',
								'msg' => 'Data pegawai berhasil disimpan.',
								'kodePegawai' => $kodePegawai,
								'dataPegawai' => $arrDataPegawai,
							);
						}
						elseif($nipExist){

						}
						else {
							$retval = array(
								'save' => '0',
								'msg' => 'Data pegawai belum disimpan. Gagal saat menyimpan ke database.',
								'kodePegawai' => '',
								'dataPegawai' => array(),
							);
						}
					}
					else{
						$retval = array(
							'save' => '0',
							'msg' => $response['msg'],
							'kodePegawai' => '',
							'dataPegawai' => array(),
						);
					}
			}
		}
		echo json_encode($retval);
	}


	function checkNipExist() {
		$response = array(
			'exist' => false,
			'msg' => 'parameter yang dikirim tidak valid'
		);
		if (!empty($_POST['nip'])) {
			$nip = $_POST['nip'];

			$response['exist'] = $this->trans_penugasan_pegawai_model->nipExist($nip);

			if ($response['exist']) {
				$response['msg'] = 'NIP sudah ada di dalam database!';
			} else {
				$response['msg'] = '';
			}
		}

		echo json_encode($response);
	}
	function load_image_by_kode_pegawai($tipe = '', $kodePegawai = null, $download_filename = '') {
		if ($download_filename) {
			header('Content-Description: File Transfer');
			header('Content-Type: application/octet-stream');
			header('Content-Disposition: attachment; filename=' . $download_filename);
			header('Content-Transfer-Encoding: binary');
			header('Connection: Keep-Alive');
			header('Expires: 0');
			header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
			header('Pragma: public');
		}
		if (empty($kodePegawai)) {
			header("Content-type: image/png");
		}
		$default = base_url('assets/img/blank.png');
		if (!empty($_POST['kodePegawai'])) {
			$kodePegawai = $_POST['kodePegawai'];
		}
		if (!empty($tipe) && !empty($kodePegawai)) {
			$this->load->model('ubah_data_pegawai_model');
			$pegawai = $this->ubah_data_pegawai_model->getDataPegawaiByKodePegawai($kodePegawai);
			$arrData = array();
			if ($pegawai->num_rows() > 0) {
				$row = $pegawai->row();
				if (strtolower($tipe) == 'ttd') {
					header("Content-type: image/png");
					$imageLob = $row->MPG_TTD->load();
					// echo imagepng(imagecreatefromstring($imageLob));
					echo $imageLob;
				} else if (strtolower($tipe) == 'paraf') {
					if($row->MPG_PARAF){
						header("Content-type: image/png");
						$imageLob = $row->MPG_PARAF->load();
						//echo imagepng(imagecreatefromstring($imageLob));
						echo $imageLob;
					}
					else{
						echo file_get_contents(base_url('assets/img/nosignature.png'));
					}
				} else if (strtolower($tipe) == 'foto') {
					if ($download_filename) {
						header("Content-type: image/png");
						$imageLob = $row->MPG_FOTO->load();
						
						// Create image from string and resize to 1200 x 1600
						$sourceImage = imagecreatefromstring($imageLob);
						$resizedImage = imagecreatetruecolor(1200, 1600);
						imagecopyresampled($resizedImage, $sourceImage, 0, 0, 0, 0, 1200, 1600, imagesx($sourceImage), imagesy($sourceImage));
						
						echo imagepng($resizedImage);
						imagedestroy($sourceImage);
						imagedestroy($resizedImage);
					} else {
						header("Content-type: image/jpg");
						if ($row->MPG_FOTO) {
							$imageLob = $row->MPG_FOTO->load();
							
							// Create image from string and resize to 1200 x 1600
							$sourceImage = imagecreatefromstring($imageLob);
							$resizedImage = imagecreatetruecolor(1200, 1600);
							imagecopyresampled($resizedImage, $sourceImage, 0, 0, 0, 0, 1200, 1600, imagesx($sourceImage), imagesy($sourceImage));
							
							echo imagejpeg($resizedImage);
							imagedestroy($sourceImage);
							imagedestroy($resizedImage);
						} else {
							echo file_get_contents(base_url('assets/img/foto_default.jpg'));
						}
					}
				} else if (strtolower($tipe) == 'foto2') {
					if ($download_filename) {
						header("Content-type: image/png");
						$imageLob = $row->MPG_FOTO_2->load();

						echo imagepng(imagecreatefromstring($imageLob));
					} else {
						header("Content-type: image/jpg");
						if ($row->MPG_FOTO_2) {
							$imageLob = $row->MPG_FOTO_2->load();
							echo imagejpeg(imagecreatefromstring($imageLob));
						} else {
							echo file_get_contents(base_url('assets/img/foto_default.jpg'));
						}
					}
				} 
				else {
					echo file_get_contents($default);
				}
			} else {
				echo file_get_contents($default);
			}
		} else {
			echo file_get_contents($default);
		}
	}

	public function loadDataHistoryDataKeluargaPegawai($fromLocal = false) {
		$response['dataKeluargaPegawai'] = array();
		$params = $this->input->post();
		
		if(!empty($params['kodePegawai'])) {
			$data = $this->trans_penugasan_pegawai_model->getHistoryDataKeluargaPegawai($params);
			if($data->num_rows() > 0) {
				$dataKeluargaPegawai = $data->result_array();
				foreach ($dataKeluargaPegawai as $key => $value) {
					$dataKeluargaPegawai[$key]['PENY_KOM_RJPK_NAMA'] = '';
					//$dataKeluargaPegawai[$key]['EXP_PENY_KOM_RJPK_NAMA'] = array();
					if($value['REF_JENIS_PENY_KOM_RJPK_KODE'] != ''){
						$expPenyKom = explode('|', $value['REF_JENIS_PENY_KOM_RJPK_KODE']);

						$ref_jen_peny_kom_name_kolektif = '';
						foreach ($expPenyKom as $keyExp => $valueExp) {
							$arrTextPenyKom = $this->trans_penugasan_pegawai_model->getTextFromIdPenyKom($valueExp);
							if($ref_jen_peny_kom_name_kolektif == ''){
								$ref_jen_peny_kom_name_kolektif =  $arrTextPenyKom;
							}
							else{
								$ref_jen_peny_kom_name_kolektif .=  ', '.$arrTextPenyKom;
							}
						}
						$dataKeluargaPegawai[$key]['ARR_ID_PENY_KOM_RJPK_NAMA'] = $expPenyKom;
						$dataKeluargaPegawai[$key]['PENY_KOM_RJPK_NAMA'] = $ref_jen_peny_kom_name_kolektif;
					}
					$dataKeluargaPegawai[$key]['ARR_MKP_TGL_VAKSIN_KODE'] = array();
					if($value['MKP_TGL_VAKSIN'] != ''){
						$dataKeluargaPegawai[$key]['ARR_MKP_TGL_VAKSIN_KODE'] = explode('|', $value['MKP_TGL_VAKSIN']);
						//$dataKeluargaPegawai[$key]['MKP_TGL_VAKSIN'] = str_replace('|', ', ', $value['MKP_TGL_VAKSIN']);
					}
				}
				$response['dataKeluargaPegawai'] = $dataKeluargaPegawai;
			}
		}
		if($fromLocal){
			return $response;
		}
		else{
			echo json_encode($response);		
		}
	}

	public function saveDakepeg()
	{
		$result = array(
			'status' => '0',
			'msg' => 'Silakan pilih pegawai terlebih dahulu.',
			'dataKeluargaPegawai' => array(),
		);

		$data = $this->input->post();

		if (!empty($data['kodePegawai'])) {
			//VALIDASI 
			if($data['no_rm_dakepeg']){
				$cekIsNoRmExist = $this->trans_penugasan_pegawai_model->cekIsNoRmExist($data['no_rm_dakepeg']);
				if(!$cekIsNoRmExist){
					$flagValidasi = FALSE;
					$retval = array(
						'status' => '0',
						'msg' => 'NO RM keluarga pegawai yang anda masukkan tidak terdaftar di sistem atau telah dimatikan. Mohon dicek ulang atau dikosongkan jika tidak punya no rm '. RS_NAMA . '.',
						'dataKeluargaPegawai' => array(),
					);
					echo json_encode($retval);
					return FALSE;
				}
			}

			$idTrans = $data['idTransDataKeluargaPegawai'];

			$file_upload_status = 0;
			$files = $_FILES;
			if (!empty($files['foto_keluarga']['tmp_name'])) {
				$dataServer = getSettingFileSharingServer('upload_foto_keluarga_pegawai');

				if ($dataServer) {
					$file = $_FILES['foto_keluarga'];
					$tmpFile = $file['tmp_name'];
					$milliseconds = round(microtime(TRUE) * 1000);
					$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));
					$fileName = $this->security->sanitize_filename($fileName);
					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$data['foto_keluarga'] = $fileName;
						$file_upload_status++;
					} else {
						$result['msg'] = 'Error foto keluarga dengan pesan : '.$putFile['message'];

						echo json_encode($result);
						return FALSE;
					}
				} else {
					$result['msg'] = 'Pengaturan FTP foto keluarga tidak ditemukan. Data dokumen belum disimpan!. Mohon hubungi administrator.';

					echo json_encode($result);
					return FALSE;
				}
			}
			if (!empty($files['file_identitas_dakepeg']['tmp_name'])) {

				$dataServer = getSettingFileSharingServer('upload_identitas_keluarga_pegawai');

				if ($dataServer) {
					$file = $_FILES['file_identitas_dakepeg'];
					$tmpFile = $file['tmp_name'];
					$milliseconds = round(microtime(TRUE) * 1000);
					$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));
					$fileName = $this->security->sanitize_filename($fileName);

					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$data['file_identitas_dakepeg'] = $fileName;
						$file_upload_status++;
					} else {
						$result['msg'] = 'Error upload file identitas keluarga dengan pesan : '.$putFile['message'];

						echo json_encode($result);
						return FALSE;
					}
				} else {
					$result['msg'] = 'Pengaturan FTP identitas keluarga tidak ditemukan. Data dokumen belum disimpan!. Mohon hubungi administrator.';

					echo json_encode($result);
					return FALSE;
				}
			}

			if (!empty($files['file_akta_kelahiran_dakepeg']['tmp_name'])) {

				$dataServer = getSettingFileSharingServer('upload_akta_kelahiran_keluarga_pegawai');

				if ($dataServer) {
					$file = $_FILES['file_akta_kelahiran_dakepeg'];
					$tmpFile = $file['tmp_name'];
					$milliseconds = round(microtime(TRUE) * 1000);
					$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));
					$fileName = $this->security->sanitize_filename($fileName);

					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$data['file_akta_kelahiran_dakepeg'] = $fileName;
						$file_upload_status++;
					} else {
						$result['msg'] = 'Error upload akta kelahiran keluarga dengan pesan : '.$putFile['message'];

						echo json_encode($result);
						return FALSE;
					}
				} else {
					$result['msg'] = 'Pengaturan FTP akta kelahiran keluarga tidak ditemukan. Data dokumen belum disimpan!. Mohon hubungi administrator.';

					echo json_encode($result);
					return FALSE;
				}
			}

			if (!empty($files['file_bpjs_dakepeg']['tmp_name'])) {

				$dataServer = getSettingFileSharingServer('upload_bpjs_keluarga_pegawai');

				if ($dataServer) {
					$file = $_FILES['file_bpjs_dakepeg'];
					$tmpFile = $file['tmp_name'];
					$milliseconds = round(microtime(TRUE) * 1000);
					$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));
					$fileName = $this->security->sanitize_filename($fileName);

					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$data['file_bpjs_dakepeg'] = $fileName;
						$file_upload_status++;
					} else {
						$result['msg'] = 'Error upload BPJS keluarga dengan pesan : '.$putFile['message'];

						echo json_encode($result);
						return FALSE;
					}
				} else {
					$result['msg'] = 'Pengaturan FTP BPJS keluarga tidak ditemukan. Data dokumen belum disimpan!. Mohon hubungi administrator.';

					echo json_encode($result);
					return FALSE;
				}
			}

			if (!empty($files['file_akta_nikah_dakepeg']['tmp_name'])) {

				$dataServer = getSettingFileSharingServer('upload_akta_nikah_keluarga_pegawai');

				if ($dataServer) {
					$file = $_FILES['file_akta_nikah_dakepeg'];
					$tmpFile = $file['tmp_name'];
					$milliseconds = round(microtime(TRUE) * 1000);
					$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));
					$fileName = $this->security->sanitize_filename($fileName);

					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$data['file_akta_nikah_dakepeg'] = $fileName;
						$file_upload_status++;
					} else {
						$result['msg'] = 'Error upload akta nikah keluarga dengan pesan : '.$putFile['message'];

						echo json_encode($result);
						return FALSE;
					}
				} else {
					$result['msg'] = 'Pengaturan FTP akta nikah keluarga tidak ditemukan. Data dokumen belum disimpan!. Mohon hubungi administrator.';

					echo json_encode($result);
					return FALSE;
				}
			}

			if (!empty($files['file_npwp_dakepeg']['tmp_name'])) {

				$dataServer = getSettingFileSharingServer('upload_npwp_keluarga_pegawai');

				if ($dataServer) {
					$file = $_FILES['file_npwp_dakepeg'];
					$tmpFile = $file['tmp_name'];
					$milliseconds = round(microtime(TRUE) * 1000);
					$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));
					$fileName = $this->security->sanitize_filename($fileName);

					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$data['file_npwp_dakepeg'] = $fileName;
						$file_upload_status++;
					} else {
						$result['msg'] = 'Error upload NPWP keluarga dengan pesan : '.$putFile['message'];

						echo json_encode($result);
						return FALSE;
					}
				} else {
					$result['msg'] = 'Pengaturan FTP NPWP keluarga tidak ditemukan. Data dokumen belum disimpan!. Mohon hubungi administrator.';

					echo json_encode($result);
					return FALSE;
				}
			}
			if($data['peny_komorbid_dakepeg']){
				$implode_peny_komorbid_dakepeg = '';
				foreach ($data['peny_komorbid_dakepeg'] as $key => $value) {
					if($value != ''){
						if($implode_peny_komorbid_dakepeg != ''){
							$implode_peny_komorbid_dakepeg .= '|'.$value;						
						}
						else{
							$implode_peny_komorbid_dakepeg .= $value;	
						}
					}
				}
				$data['peny_komorbid_dakepeg'] = $implode_peny_komorbid_dakepeg;
				// $data['peny_komorbid_dakepeg'] = implode("|", $data['peny_komorbid_dakepeg']);
				$data['is_punya_komorbid'] = '1';
			}
			else{
				$data['peny_komorbid_dakepeg'] = '';
				$data['is_punya_komorbid'] = '0';
			}
					//echo "<pre>"; var_dump($data['tgl_vaksin_dakepeg']); die();
			$tgl_vaksin_dakepeg = '';
			foreach ($data['tgl_vaksin_dakepeg'] as $key => $value) {
				if($value != ''){
					if($tgl_vaksin_dakepeg != ''){
						$tgl_vaksin_dakepeg .= '|'.$value;
					}
					else{
						$tgl_vaksin_dakepeg .= $value;
					}
					
				}
			}
			$data['tgl_vaksin_dakepeg'] = $tgl_vaksin_dakepeg;
			if($data['is_vaksin_dakepeg'] == '1'){
				if(!$data['vaksin_covid_dakepeg']){
					$result['msg'] = 'Jika pernah vaksin maka wajib mengisi nama dan tanggal vaksin.';

					echo json_encode($result);
					return FALSE;
				}
				if(!$data['tgl_vaksin_dakepeg']){
					$result['msg'] = 'Jika pernah vaksin maka wajib mengisi nama dan tanggal vaksin.';

					echo json_encode($result);
					return FALSE;
				}
			}
			$data['nama_keluarga_dakepeg'] = str_ireplace("'",  "''", $data['nama_keluarga_dakepeg']);
			$data['alamat_dakepeg'] = str_ireplace("'",  "''", $data['alamat_dakepeg']);
			$data['tempat_lahir_dakepeg'] = str_ireplace("'",  "''", $data['tempat_lahir_dakepeg']);
			$data['keterangan_dakepeg'] = str_ireplace("'",  "''", $data['keterangan_dakepeg']);
			//$data['nama_keluarga_dakepeg'] = addslashes($data['nama_keluarga_dakepeg']);
		
			if (empty($idTrans)) {
				$query = $this->trans_penugasan_pegawai_model->addDataKeluargaPegawai($data);
				$aksi = 'create';
			} else if (!empty($idTrans)) {
				$query = $this->trans_penugasan_pegawai_model->updateDataKeluargaPegawai($data);
				$aksi = 'update';
			}

			$this->log_activity($aksi . 'DATA KELUARGA PEGAWAI', '', $this->session->userdata('username'), 'modul sdm: trans_penugasan_pegawai', 'sdm', $_SERVER['REMOTE_ADDR'], !empty($result['status']) ? '1' : '0');

			if($query){
				if($file_upload_status<1){
					$result['status'] = '1';
					$result['msg'] = 'Data berhasil disimpan.';
				}
				else{
					$result['status'] = '1';
					$result['msg'] = 'Data dan file berhasil disimpan.';	
				}

				$kodePegawai['kodePegawai'] = $data['kodePegawai'];			
				$data_dakepeg = $this->trans_penugasan_pegawai_model->getHistoryDataKeluargaPegawai($kodePegawai);
				if($data_dakepeg->num_rows() > 0) {
					$result['dataKeluargaPegawai'] = $data_dakepeg->result_array();
				}
			}
			else{
				$result['status'] = '0';
				$result['msg'] = 'Gagal saat simpan / update data keluarga pegawai. Mohon hubungi administrator.';
			}
			
		}
		echo json_encode($result);
	}

	public function getPropinsiByNegara()
	{
		$return = array(
			'status'=> '0',
			'msg'=>'Data propinsi berdasarkan kode negara tidak ditemukan.',
			'opsiPropinsi'=> '',
		);
		$kodeNegara = $this->input->post('kodeNegara');
		$dataPropinsi = $this->trans_penugasan_pegawai_model->getPropinsiByNegara($kodeNegara);
		$opsiPropinsi = '';
		if(!empty($dataPropinsi)){
			foreach ($dataPropinsi as $row) {
				$opsiPropinsi .= '<option value="'.$row['RPR_KODE'].'">'.$row['RPR_NAMA'].'</option>';
			}

			$return = array(
				'status'=> '1',
				'msg'=>'',
				'opsiPropinsi'=> $opsiPropinsi
			);
		}

		echo json_encode($return);
	}
	public function getKabupatenByPropinsi()
	{
		$return = array(
			'status'=> '0',
			'msg'=>'Data kabupaten berdasarkan kode propinsi tidak ditemukan.',
			'opsiKabupaten'=> '',
		);
		$kodePropinsi = $this->input->post('kodePropinsi');
		$dataKabupaten = $this->trans_penugasan_pegawai_model->getKabupatenByPropinsi($kodePropinsi);
		$opsiKabupaten = '';
		if(!empty($dataKabupaten)){
			foreach ($dataKabupaten as $row) {
				$opsiKabupaten .= '<option value="'.$row['RKO_KODE'].'">'.$row['RKO_NAMA'].'</option>';
			}

			$return = array(
				'status'=> '1',
				'msg'=>'',
				'opsiKabupaten'=> $opsiKabupaten
			);
		}
		
		echo json_encode($return);
	}

	public function getKecamatanByKabupaten()
	{
		$return = array(
			'status'=> '0',
			'msg'=>'Data kecamatan berdasarkan kode kotakabupaten tidak ditemukan.',
			'opsiKecamatan'=> '',
		);
		$kodeKabupaten = $this->input->post('kodeKabupaten');
		$dataKecamatan = $this->trans_penugasan_pegawai_model->getKecamatanByKabupaten($kodeKabupaten);
		$opsiKecamatan = '';
		if(!empty($dataKecamatan)){
			foreach ($dataKecamatan as $row) {
				$opsiKecamatan .= '<option value="'.$row['RKC_KODE'].'">'.$row['RKC_NAMA'].'</option>';
			}

			$return = array(
				'status'=> '1',
				'msg'=>'',
				'opsiKecamatan'=> $opsiKecamatan
			);
		}
		
		echo json_encode($return);
	}
	public function getKelurahanByKecamatan()
	{
		$return = array(
			'status'=> '0',
			'msg'=>'Data kelurahan berdasarkan kode kecamatan tidak ditemukan.',
			'opsiKelurahan'=> '',
		);
		$kodeKecamatan = $this->input->post('kodeKecamatan');
		$dataKelurahan = $this->trans_penugasan_pegawai_model->getKelurahanByKecamatan($kodeKecamatan);
		$opsiKelurahan = '';
		if(!empty($dataKelurahan)){
			foreach ($dataKelurahan as $row) {
				$opsiKelurahan .= '<option value="'.$row['RKL_KODE'].'">'.$row['RKL_NAMA'].'</option>';
			}

			$return = array(
				'status'=> '1',
				'msg'=>'',
				'opsiKelurahan'=> $opsiKelurahan
			);
		}
		
		echo json_encode($return);
	}
	public function jenisFileUploadDokumen()
	{	
		$jenisFileUploadDokumen = $this->trans_penugasan_pegawai_model->getJenisFileUploadDokumen();
		echo json_encode($jenisFileUploadDokumen);

	}

	public function simpanUploadDokumen()
	{
		$return = array(
			'status'=> false,
			'msg'=>'Gagal simpan upload dokumen.'
		);
		$dataSimpan = $this->input->post();

		try {
			$insert = $this->trans_penugasan_pegawai_model->simpanUploadDokumen($dataSimpan);
			if($insert){
				$return = array(
					"status" => true,
					"msg" => "Proses simpan data berhasil.",
				);
			}
		} catch (Exception $e) {
			$return['msg'].= ' '.$e;
		}

		echo json_encode($return);
	}
	public function updateUploadDokumen()
	{
		$return = array(
			'status'=> false,
			'msg'=>'Gagal simpan update upload dokumen.',
			'dataSebelumUpdate'=> array(),
		);
		$dataSimpan = $this->input->post();
		if(isset($dataSimpan['requestFromSimetrisNet'])){
			unset($dataSimpan['requestFromSimetrisNet']);
		}
		try {
			$insert = $this->trans_penugasan_pegawai_model->updateUploadDokumen($dataSimpan);
			if($insert['status']){
				$return = array(
					"status" => true,
					"msg" => "Proses update data berhasil.",
					'dataSebelumUpdate'=> $insert['dataSebelumUpdate'],
				);
			}
		} catch (Exception $e) {
			$return['msg'].= ' '.$e;
		}

		echo json_encode($return);
	}
	public function getNameJenisFileByIdArray()
	 {
	 	$return = array(
						'status'=>true,
						'msg'=>'Data tidak ditemukan.',
						'data' => array()
					);
		$arrIdJenisFile = $this->input->post();
		try{
			$arrNamaJenisFile = $this->trans_penugasan_pegawai_model->getNameJenisFileByIdArray($arrIdJenisFile);
			if(!empty($arrNamaJenisFile)){
				$return = array(
					'status'=>true,
					'msg'=>'Berhasil mengambil data nama jenis file.',
					'data' => $arrNamaJenisFile
				);
			}
		}
		catch (Exception $e) {
			$return = array(
				'status'=>false,
				'msg'=>'Terjadi kesalahan saat mengambil data nama jenis file dari database.',
				'data' => array()
			);
		}
		echo json_encode($return);
	 }

	public function getFileNameUploadDokumen()
	{
		$return = array(
					'status'=>true,
					'msg'=>'Data tidak ditemukan.',
					'arrNamaFile' => array(),
				);
		$where = $this->input->post();
		try{
			$namaFileUploadDokumen = $this->trans_penugasan_pegawai_model->getFileNameUploadDokumen($where);
			if($namaFileUploadDokumen){
				$return = array(
					'status'=>true,
					'msg'=>'Berhasil mengambil data nama file upload dokumen.',
					'arrNamaFile' => $namaFileUploadDokumen
				);
			}
		}
		catch (Exception $e) {
			$return = array(
				'status'=>false,
				'msg'=>'Terjadi kesalahan saat mengambil data nama file upload dokumen dari database.',
				'arrNamaFile' => array(),
			);
		}
		echo json_encode($return);
	}  
	public function getFileUploadDokumenById()
	{
		$return = array(
					'status'=>true,
					'msg'=>'Data tidak ditemukan.',
					'arrFile' => array(),
				);
		$where = $this->input->post();
		try{
			$fileUploadDokumen = $this->trans_penugasan_pegawai_model->getFileUploadDokumenById($where);
			if(!empty($fileUploadDokumen)){
				$return = array(
					'status'=>true,
					'msg'=>'Berhasil mengambil file upload dokumen.',
					'arrFile' => $fileUploadDokumen
				);
			}
		}
		catch (Exception $e) {
			$return = array(
				'status'=>false,
				'msg'=>'Terjadi kesalahan saat mengambil data nama file upload dokumen dari database.',
				'arrFile' => array(),
			);
		}
		echo json_encode($return);
	}
	public function deleteUploadDokumen()
	{
		$return = array(
					'status'=>false,
					'msg'=>'Data tidak ditemukan.',
				);
		$where = $this->input->post();
		try{
			$delete = $this->trans_penugasan_pegawai_model->deleteUploadDokumen($where);
			if($delete){
				$return = array(
					'status'=>true,
					'msg'=>'Berhasil menghapus file upload dokumen.',
				);
			}
			else{
				$return['msg'] = 'Terjadi kesalahan saat menghapus file upload dokumen dari database.';
			}
		}
		catch (Exception $e) {
			$return = array(
				'status'=>false,
				'msg'=>'Terjadi kesalahan saat menghapus file upload dokumen dari database.',
			);
		}
		echo json_encode($return);
	}

	public function loadDataRiwayatUploadDokumen()
	{
		$return = array(
						'status'=>true,
						'msg'=>'Data tidak ditemukan.',
						'data' => array()
					);
		$mpg_kode = $this->input->post('kodePegawai');
		try{
			$dataRiwayatUploadDokumen = $this->trans_penugasan_pegawai_model->loadDataRiwayatUploadDokumen($mpg_kode);
			if(!empty($dataRiwayatUploadDokumen)){
				$return = array(
					'status'=>true,
					'msg'=>'Berhasil mengambil data riwayat upload dokumen.',
					'data' => $dataRiwayatUploadDokumen
				);
			}
		}
		catch (Exception $e) {
			$return = array(
				'status'=>false,
				'msg'=>'Terjadi kesalahan saat mengambil data riwayat upload dokumen dari database.',
				'data' => array()
			);
		}
		echo json_encode($return);
	}

	public function loadDataHistoryUploadDokumen($mpg_kode = '')
	{
		$return = array(
			'dataHistoryUploadDokumen' => array()
		);
		if (!empty($_POST['kodePegawai']) AND $mpg_kode == '') {
			$kodePegawai = $_POST['kodePegawai'];
			$dataHistoryUploadDokumen = $this->trans_penugasan_pegawai_model->getDataHistoryUploadDokumen($kodePegawai);
			$arrData = $this->arrDataHistoryUploadDokumen($dataHistoryUploadDokumen);
			$return = array(
				'dataHistoryUploadDokumen' => $arrData
			);
			echo json_encode($return);
		}
		elseif($mpg_kode){
			$kodePegawai = $mpg_kode;
			$dataHistoryUploadDokumen = $this->trans_penugasan_pegawai_model->getDataHistoryUploadDokumen($kodePegawai);
			$arrData = array();
			if(!empty($dataHistoryUploadDokumen)){
				$arrData = $this->arrDataHistoryUploadDokumen($dataHistoryUploadDokumen);
			}
			return $arrData;
		}
		else{
			echo json_encode($return);
		}
	}
	public function loadDataHistoryUploadDokumenByJenis()
	{
		$return = array(
			'dataHistoryUploadDokumen' => array()
		);
		$kodePegawai = $this->input->post('kodePegawai');
		$key = $this->input->post('key');
		if($key){
			$dataHistoryUploadDokumen = $this->trans_penugasan_pegawai_model->getDataHistoryUploadDokumenByJenis($kodePegawai, $key);
		}
		else{
			$dataHistoryUploadDokumen = $this->trans_penugasan_pegawai_model->getDataHistoryUploadDokumen($kodePegawai);
		}
		$arrData = $this->arrDataHistoryUploadDokumen($dataHistoryUploadDokumen);
		$return = array(
			'dataHistoryUploadDokumen' => $arrData
		);
		echo json_encode($return);
	}

	public function arrDataHistoryUploadDokumen($data) {
		$arrReData = array();
		if ($data->num_rows() > 0) {
			$i = 0;

			foreach ($data->result() as $value) {

				// $ekstensi = pathinfo($value->TUFP_NAMA_FILE, PATHINFO_EXTENSION);

				// $fullPath = $value->TUFP_LOKASI_FILE.'/'.$value->TUFP_NAMA_FILE;

				// $content = getContentFileServer('upload_file_pegawai_sdm', $fullPath, $header = 'base64');
			
				// if($ekstensi == 'pdf' || $ekstensi == 'PDF'){
				// 	$img_src = base64_encode(file_get_contents(base_url().'/assets/img/pdf.png'));
				// }
				// else{
				// 	if(!$content) {
				// 		$img_src = base64_encode(file_get_contents(base_url().'/assets/img/icon_image.png'));
				// 	}
				// 	else{
				// 		$img_src = $content;
				// 	}
				// }

				$arrReData[] = array(
					'id' => $value->TUFP_ID,
					'nama_file' => $value->TUFP_NAMA_FILE,
					'id_jenis_file' => $value->REF_JNS_FILE_UPL_PEG_RJFUP_KOD,
					'jenis_file' => $value->RJFUP_NAMA,
					'status_verif' => $value->TUFP_IS_VERIF_SDM,
					'tgl_upload' => $value->TUFP_TGL_UPLOAD,
					'keterangan' => $value->TUFP_KETERANGAN,
					//'img_src' => $img_src,
				);
			}
		}
		return $arrReData;
	}
	public function viewUploadDokumen()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['idTransUploadDokumen']) && !empty($post['mpg_kode']) ) {
			$data = $this->trans_penugasan_pegawai_model->getFileUploadDokumenById($post);
			
			if ($data) {
				$row = $data;
				$namaFile = $row['TUFP_LOKASI_FILE'].'/'.$row['TUFP_NAMA_FILE'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_file_pegawai_sdm', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}

	}
	public function verifUploadDokumen()
	{	
		$idTrans = $this->input->post('idTrans');
		$kodePegawai = $this->input->post('kodePegawai');
		$userVerif = $this->user;
		if($idTrans && $kodePegawai){
			$prosesVerifikasi = $this->trans_penugasan_pegawai_model->verifUploadDokumen($idTrans, $kodePegawai, $userVerif);
			if($prosesVerifikasi['status']){
				$arrData = $this->arrDataHistoryUploadDokumen($prosesVerifikasi['dataHistoryUploadDokumen']);
				$response = array(
					'status'=> $prosesVerifikasi['status'],
					'dataHistoryUploadDokumen'=>$arrData,
					'msg' => $prosesVerifikasi['msg'],
				);

				$this->log_activity('verifikasi upload dokumen', '', $userVerif, 'modul sdm: trans_penugasan_pegawai', 'sdm', $_SERVER['REMOTE_ADDR'], '1'); 		
			}
			else{
				$response = $prosesVerifikasi;
			}

		}
		else{
			$response = array(
				'status'=> 0,
				'dataHistoryUploadDokumen'=>array(),
				'msg' => 'Parameter verifikasi tidak valid. Muat ulang halaman.',
			); 
		}

		echo json_encode($response);
	}
	
	public function hapusUploadDokumen()
	{	
		$params = $this->input->post();
		$idTrans = $this->input->post('idTrans');
		$kodePegawai = $this->input->post('kodePegawai');
		$userVerif = $this->user;
		if($idTrans && $kodePegawai) {
			$prosesHapus = $this->trans_penugasan_pegawai_model->dbHapusUploadDokumen($params);
			if($prosesHapus['status']){
				$arrData = $this->arrDataHistoryUploadDokumen($prosesHapus['dataHistoryUploadDokumen']);
				$response = array(
					'status'=> $prosesHapus['status'],
					'dataHistoryUploadDokumen'=>$arrData,
					'msg' => $prosesHapus['msg'],
				);

				$this->log_activity('hapus upload dokumen', '', $userVerif, 'modul sdm: trans_penugasan_pegawai', 'sdm', $_SERVER['REMOTE_ADDR'], '1');
			}
			else{
				$response = $prosesHapus;
			}

		}
		else{
			$response = array(
				'status'=> 0,
				'dataHistoryUploadDokumen'=>array(),
				'msg' => 'Parameter tidak valid.',
			); 
		}

		echo json_encode($response);
	}

	public function loadDataHistoryPenghargaanPegawai($kodePegawaiLokal = false) {
		if (!empty($_POST['kodePegawai']) AND !$kodePegawaiLokal) {
			$kodePegawai = $_POST['kodePegawai'];

			$dataHistoryPenghargaanPegawai = $this->trans_penugasan_pegawai_model->getDataHistoryPenghargaanPegawai($kodePegawai);
			$retval = array(
				'dataHistoryPenghargaanPegawai' => $this->arrDataHistoryPenghargaanPegawai($dataHistoryPenghargaanPegawai)
			);
			echo json_encode($retval);
		}
		elseif($kodePegawaiLokal){
			$kodePegawai = $kodePegawaiLokal;

			$dataHistoryPenghargaanPegawai = $this->trans_penugasan_pegawai_model->getDataHistoryPenghargaanPegawai($kodePegawai);
			$retval = array(
				'dataHistoryPenghargaanPegawai' => $this->arrDataHistoryPenghargaanPegawai($dataHistoryPenghargaanPegawai)
			);
			return $retval;
		}
	}

	public function arrDataHistoryPenghargaanPegawai($data = NULL) {
		$arrDataHistoryPenghargaanPegawai = array();
		if (!empty($data)) {
			foreach ($data->result() as $row) {
				$arrDataHistoryPenghargaanPegawai[] = array(
					'id'=>$row->TPENGP_ID,
					'namaPegawai'=>$row->NAMA,
					'nip'=>$row->MPG_NIP,
					'penghargaan'=>$row->REF_JNS_PENG_RJPENG_KODE,
					'penghargaan_text'=>$row->RJPENG_NAMA,
					'kategori'=>$row->RKPENG_KODE,
					'kategori_text'=>$row->RKPENG_NAMA,
					'noSK'=>$row->TPENGP_NO_SK,
					'tglSK'=>$row->TPENGP_TGL_SK,
					'keterangan'=>$row->RJPENG_KETERANGAN,
					'filePenghargaan'=>$row->RJPENG_FILE,
				);
			}
		}

		return $arrDataHistoryPenghargaanPegawai;
	}
	public function simpanPenghargaanPegawai()
	{
		$params = $this->input->post();
		$idTransPenghargaanPegawai = $params['idTransPenghargaanPegawai'];
		$kodePegawai  = $params['kodePegawai'];
		$noSKPenghargaanPegawai = $params['noSKPenghargaanPegawai'];
		$tglSKPenghargaanPegawai = $params['tglSKPenghargaanPegawai'];
		$jenisPenghargaanPegawai = $params['jenisPenghargaanPegawai'];
		$keteranganPenghargaanPegawai = $params['keteranganPenghargaanPegawai'];
		$RJPENG_FILE = !empty($params['RJPENG_FILE'])? $params['RJPENG_FILE']: '' ;
		
		$TPENGP_USERINSERT = $this->user;
		$error_msg = '';
		if(!$noSKPenghargaanPegawai){
			$error_msg = 'no SK harus diisi';
		}
		if(!$tglSKPenghargaanPegawai){
			if($error_msg == ''){
				$error_msg = 'tanggal SK harus diisi';
			}
			else{
				$error_msg .= ', tanggal SK harus diisi';
			}
		}
		if(!$jenisPenghargaanPegawai){
			if($error_msg == ''){
				$error_msg = 'jenis penghargaan harus diisi';
			}
			else{
				$error_msg .= ', jenis penghargaan harus diisi';
			}
		}
		if($error_msg == ''){
			$post = array(
				'MST_PEGAWAI_MPG_KODE' => $kodePegawai,
				'REF_JNS_PENG_RJPENG_KODE' => $jenisPenghargaanPegawai,
				'TPENGP_NO_SK' => $noSKPenghargaanPegawai,
				'RJPENG_KETERANGAN' => $keteranganPenghargaanPegawai,
				'TPENGP_TGL_SK' => $tglSKPenghargaanPegawai,
				'TPENGP_USERINSERT' => $TPENGP_USERINSERT,
				'TPENGP_ID' => $idTransPenghargaanPegawai,
				'RJPENG_FILE' => $RJPENG_FILE, // from simetrisnet
				'isverif_data_sdm'=>'',
			);


			if (!empty($_FILES['filePenghargaanPegawai']['tmp_name'])) {

				$dataServer = getSettingFileSharingServer('upload_penghargaan_pegawai');

				if ($dataServer) {
					$file = $_FILES['filePenghargaanPegawai'];
					$tmpFile = $file['tmp_name'];
					$milliseconds = round(microtime(TRUE) * 1000);
					$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));

					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {

						$return = array(
							'status'=>true,
							'msg'=> 'Data dokumen dan file berhasil disimpan.',
							'data'=>array(),
						);

						$post['RJPENG_FILE'] = $fileName;
					} else {
						$return = array(
							'status'=>false,
							'msg'=>  $putFile['message'],
							'data'=>array(),
						);
						echo json_encode($return);
						return FALSE;
					}
				} else {
					$return = array(
							'status'=>false,
							'msg'=> 'Pengaturan FTP tidak ditemukan. Data dokumen penghargaan belum disimpan!',
							'data'=>array(),
						);
					echo json_encode($return);
					return FALSE;
				}
			}
			$link = $params['link'];
			$arr_kode_unit = explode('#', $this->session->userdata('unit_satker_user'));
			$is_auto_verif = $this->isAutoVerif($link, $arr_kode_unit);
			if($is_auto_verif){
				$post['isverif_data_sdm'] = '1';
			}
			$simpan = $this->trans_penugasan_pegawai_model->simpanPenghargaanPegawai($post);

			if($simpan['status']){
				$data = $this->loadDataHistoryPenghargaanPegawai($kodePegawai);
				$return = array(
					'status'=>true,
					'msg'=>'Berhasil menyimpan.',
					'data'=>$data['dataHistoryPenghargaanPegawai'],
				);
			}
			else{
				$return = array(
					'status'=>false,
					'msg'=> $simpan['msg'],
					'data'=>array(),
				);
			}
		}
		else{
			$return = array(
				'status'=>false,
				'msg'=> $error_msg,
				'data'=>array(),
			);
		}
		echo json_encode($return);
	}

	function getJenisPenghargaan() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);

		$post = $this->input->post();
		if(!empty($post['kodeKategori'])) {
			$data = $this->trans_penugasan_pegawai_model->dbGetJenisPenghargaan($post);
			if($data->num_rows() > 0) {
				$response['data'] = $data->result_array();
				$response['status'] = TRUE;
				$response['msg'] = '';
			}
		}

		echo json_encode($response);
	}
	
	function loadDataMasaAktifStr() {
	    $response = array(
		'status' => FALSE,
		'data' => array(),
		'numRows' => 0,
		'msg' => 'Parameter yang dikirim tidak valid.'
	    );
	    
	    $params = $this->input->post();
	    $data = $this->trans_penugasan_pegawai_model->dbGetDataMasaAktifStr($params);
	    if($data->num_rows() > 0) {
		$response['status'] = TRUE;
		$response['data'] = $data->result_array();
		$response['numRows'] = $data->num_rows();
		$response['msg'] = '';
		
	    } else {
		$response['msg'] = 'Tidak ditemukan data untuk ditampilkan.';
		
	    }
	    
	    echo json_encode($response);
	}

	function uploadFotoProfil() {
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid"
		);

		$file = $_FILES;
		$post = $this->input->post();

		if (!empty($file['foto']['tmp_name'])) {
			list($image_width, $image_height) = getimagesize($file['foto']['tmp_name']);
			$image_orientation = $image_width / $image_height > 1 ? 'landscape' : 'portrait';
			//resize
			$config['image_library'] = 'gd2';
			$config['source_image'] = $file['foto']['tmp_name'];
			$config['create_thumb'] = FALSE;
			$config['maintain_ratio'] = TRUE;
			$config['max_width'] = 450;
			$config['max_height'] = 600;

			if ($image_orientation == 'landscape') {
				$config['width'] = $image_width;
				$config['height'] = $config['max_height'];
			} else {
				$config['width'] = $config['max_width'];
				$config['height'] = $image_height;
			}
			$this->load->library('image_lib', $config);

			$this->image_lib->resize();
			$this->image_lib->clear();
			unset($config);

			list($image_width, $image_height) = getimagesize($file['foto']['tmp_name']);
			$image_orientation = $image_width / $image_height > 1 ? 'landscape' : 'portrait';
			//crop
			$config['image_library'] = 'gd2';
			$config['source_image'] = $file['foto']['tmp_name'];
			$config['create_thumb'] = FALSE;
			$config['maintain_ratio'] = FALSE;
			// $config['width'] = 450;
			// $config['height'] = 600;

			if ($image_orientation == 'landscape') {
				$config['x_axis'] = (($image_width / 2) - ($config['width'] / 2));
			} else {
				$config['y_axis'] = (($image_height / 2) - ($config['height'] / 2));
			}
			$this->image_lib->initialize($config);

			$this->image_lib->crop();
			$this->image_lib->clear();
			unset($config);

			$fileFoto = file_get_contents($file['foto']['tmp_name']);
			$data = array(
				'fileFoto' => $fileFoto,
				'kodePegawai' => $post['kodePegawai']
			);

			$response = $this->trans_penugasan_pegawai_model->dbSaveFotoProfil($data);

		} else {
			$response['msg'] = "Belum ada file yang dipilih.";
		}

		echo json_encode($response);
	}

	function uploadFotoProfil2() {
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid"
		);

		$file = $_FILES;
		$post = $this->input->post();

		if (!empty($file['foto2']['tmp_name'])) {
			list($image_width, $image_height) = getimagesize($file['foto2']['tmp_name']);
			$image_orientation = $image_width / $image_height > 1 ? 'landscape' : 'portrait';
			//resize
			$config['image_library'] = 'gd2';
			$config['source_image'] = $file['foto2']['tmp_name'];
			$config['create_thumb'] = FALSE;
			$config['maintain_ratio'] = TRUE;
			$config['max_width'] = 450;
			$config['max_height'] = 600;

			if ($image_orientation == 'landscape') {
				$config['width'] = $image_width;
				$config['height'] = $config['max_height'];
			} else {
				$config['width'] = $config['max_width'];
				$config['height'] = $image_height;
			}
			$this->load->library('image_lib', $config);

			$this->image_lib->resize();
			$this->image_lib->clear();
			unset($config);

			list($image_width, $image_height) = getimagesize($file['foto2']['tmp_name']);
			$image_orientation = $image_width / $image_height > 1 ? 'landscape' : 'portrait';
			//crop
			$config['image_library'] = 'gd2';
			$config['source_image'] = $file['foto2']['tmp_name'];
			$config['create_thumb'] = FALSE;
			$config['maintain_ratio'] = FALSE;
			// $config['width'] = 450;
			// $config['height'] = 600;

			if ($image_orientation == 'landscape') {
				$config['x_axis'] = (($image_width / 2) - ($config['width'] / 2));
			} else {
				$config['y_axis'] = (($image_height / 2) - ($config['height'] / 2));
			}
			$this->image_lib->initialize($config);

			$this->image_lib->crop();
			$this->image_lib->clear();
			unset($config);

			$fileFoto = file_get_contents($file['foto2']['tmp_name']);
			$data = array(
				'fileFoto' => $fileFoto,
				'kodePegawai' => $post['kodePegawai']
			);

			$response = $this->trans_penugasan_pegawai_model->dbSaveFotoProfil2($data);

		} else {
			$response['msg'] = "Belum ada file yang dipilih.";
		}

		echo json_encode($response);
	}

	public function loadDataHistoryPerubahanStatusPegawai($fromLocal = false){
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang untuk <i>request</i> data status pegawai tidak valid',
			'data' => array()
		);
		$params = $this->input->post();
		
		if(!empty($params['kodePegawai'])) {
			$response['msg'] = '';
			$response['status'] = TRUE;
			
			$data = $this->trans_penugasan_pegawai_model->getPerubahanStatusPegawai($params);
			if($data->num_rows() > 0) {
				$response['data'] = $data->result_array();
			}
		}
		if($fromLocal){
			return $response;
		}else{
			echo json_encode($response);	
		}
	}

	public function simpanPerubahanStatusPegawai(){
	    $response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid!",
			'data' => array(),
			'status_pegawai' => ' - ',
			'golongan_pegawai' => ' - '
	    );

		$post = $this->input->post();
		if (!empty($_POST['kodePegawai'])) {
			$dataTarget = array(
				'TSPEG_ID'=> $this->input->post('hiddenIdStatusPegawai'),
				'MST_PEG_MPG_KODE' => $this->input->post('kodePegawai'),
				'REF_STATUS_PEG_RSPG_KODE' => $this->input->post('refStatusPegawai'),
				'TSPEG_NO_SK' => $this->input->post('noSKStatusPegawai'),
				'TSPEG_TGL_SK' => $this->input->post('tglSKPerubahanStatusPegawai'),
				'TSPEG_TGL_MULAI_SK' => $this->input->post('tglSKMulaiPerubahanStatus'),
				'TSPEG_ISAKTIF' =>$this->input->post('aktifStatusPegawai') ? $this->input->post('aktifStatusPegawai') : 0,
				'TSPEG_USERUPDATE' => $this->user,
				'TSPEG_NIP' => $this->input->post('NIPStatusPegawai'),
			);

			$isMedis = $this->isMedis(TRUE);
			if($isMedis){
				$dataTarget['TSPEG_IS_MONOLOYALITAS'] = $this->input->post('isMonoloyalitasStatusPegawai');
				$dataTarget['TSPEG_JENIS_DOKTER'] = $this->input->post('jenisDokterStatusPegawai');
				$dataTarget['TSPEG_FILE'] = '';
			}
			else{
				$dataTarget['TSPEG_IS_MONOLOYALITAS'] = '0';
				$dataTarget['TSPEG_JENIS_DOKTER'] = '';
				$dataTarget['TSPEG_FILE'] = '';
			}	
			if (!empty($_FILES['fileMonoloyalitasStatusPegawai']['tmp_name'])) {
				$dataServer = getSettingFileSharingServer('upload_file_monoloyalitas');
				if ($dataServer) {
					$file = $_FILES['fileMonoloyalitasStatusPegawai'];
					$tmpFile = $file['tmp_name'];
					$milliseconds = round(microtime(TRUE) * 1000);
					$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));

					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);
					if ($putFile['status']) {
						$return = array(
							'status'=>true,
							'msg'=> 'Data dokumen dan file berhasil disimpan.',
							'data'=>array(),
						);

						$dataTarget['TSPEG_FILE'] = $fileName;
					} else {
						$return = array(
							'status'=>false,
							'msg'=>  $putFile['message'],
							'data'=>array(),
						);
						echo json_encode($return);
						return FALSE;
					}
				} else {
					$return = array(
							'status'=>false,
							'msg'=> 'Pengaturan FTP tidak ditemukan. Data dokumen penghargaan belum disimpan!',
							'data'=>array(),
						);
					echo json_encode($return);
					return FALSE;
				}
			}

			// if($_POST['aksi_status_pegawai']=='create'){
			// 	$returnData = $this->trans_penugasan_pegawai_model->savePerubahanStatusPegawai($dataTarget);
			// 	$response = $returnData;
   //          }else{
   //              $id = $_POST['hiddenIdStatusPegawai'];
			// 	$returnData = $this->trans_penugasan_pegawai_model->updatePerubahanStatusPegawai($id, $dataTarget);
			// 	$response = $returnData;
			// }
				$returnData = $this->trans_penugasan_pegawai_model->savePerubahanStatusPegawai($dataTarget);

			// if($returnData['status']){
			// 	$returnDataCek = $this->trans_penugasan_pegawai_model->ubahStatusPegawai($dataTarget, $returnData['ide']);
			// 	// cek aktif last data
			// 	if($returnDataCek == 1){
			// 		$cek1=$this->trans_penugasan_pegawai_model->ubahStatusPegawaiCek($dataTarget, $returnData['ide']);
			// 		$cek2=$this->trans_penugasan_pegawai_model->ubahStatusPegawaiCekToMstPegawai($dataTarget, $returnData['ide']);
			// 		if(!$cek1 && !$cek2){
			// 			$response = array(
			// 				'status' => FALSE,
			// 				'msg' => "ada kesalahan di dalam data, mohon muat ulang halaman.",
							
			// 			);
			// 		}
			// 	}
			// }
			// var_dump($returnData['status']);
				// exit();
			$dataHistoryPerubahanStatusPegawai = $this->loadDataHistoryPerubahanStatusPegawai(TRUE);
			if($returnData){
				$response = array(
					'status'=>TRUE,
					'msg'=>'Berhasil Simpan Status Pegawai.',
					'data'=>$dataHistoryPerubahanStatusPegawai['data']
				);
			}
			else{
				$response = array(
					'status'=>FALSE,
					'msg'=>'Terjadi error saat proses simpan ke basisdata.',
					'data'=>$dataHistoryPerubahanStatusPegawai['data'],
				);
			}
			$response['status_pegawai'] = '-';
			$response['golongan_pegawai'] = '-';
			$response['NIPStatusPegawai'] = '-';
			$response['handkeyStatusPegawai'] = '-';

			$getStatusGolonganNipHandkey = $this->trans_penugasan_pegawai_model->getStatusGolonganNipHandkey($_POST['kodePegawai']);
			if($getStatusGolonganNipHandkey){
				$response['status_pegawai'] = $getStatusGolonganNipHandkey['namaStatusPegawai'];
				$response['golongan_pegawai'] = $getStatusGolonganNipHandkey['textGolongan'];
				$response['NIPStatusPegawai'] = $getStatusGolonganNipHandkey['NIPStatusPegawai'];
				$response['handkeyStatusPegawai'] = $getStatusGolonganNipHandkey['handkeyStatusPegawai'];
			}

		}
		echo json_encode($response);
	}

	public function isMedis($isFromLocal = FALSE)
	{
		$kodePegawai = $this->input->post('kodePegawai');
		$isMedis = $this->trans_penugasan_pegawai_model->isMedis($kodePegawai);
		if($isFromLocal){
			return $isMedis;
		}
		else{
			echo json_encode($isMedis);
		}
	}

	public function deletePerubahanStatusPegawai()
	{
	 	$kodePegawai = $this->input->post('kodePegawai');
		$TSPEG_ID = $this->input->post('idStatusPegawai');
		 
	 	$loginAsSdmAdmin = !empty(array_intersect($this->session->userdata('usergrouplist'), array(GROUP_SUPERVISOR_SDM)))? true: false;
		$loginAsSuperAdmin = $this->session->userdata('isadmin')? true: false;

	 	if($loginAsSdmAdmin || $loginAsSuperAdmin){

	 		$doDelete = $this->trans_penugasan_pegawai_model->deletPerubahanStatusPegawai($kodePegawai, $TSPEG_ID);
			$return = $doDelete;
			 
			 $dataHistoryPerubahanStatusPegawai = $this->loadDataHistoryPerubahanStatusPegawai(TRUE);
			//  var_dump($dataHistoryPerubahanStatusPegawai);
			//  var_dump($dataHistoryPerubahanStatusPegawai['data']);
			//  exit();
	 		$return['data'] = $dataHistoryPerubahanStatusPegawai['data'];
		 
		}else{
	 		$return = array(
	 			'status'=>false,
	 			'msg'=>'anda tidak punya hak akses untuk menghapus.',
	 			'data'=>array(),
	 		);
	 	}
	 	echo json_encode($return);
	}


	public function ubahStatusPerubahanStatusPegawai()
	{
		$TSPEG_ID = $this->input->post('idStatusPegawai');
	 	$kodePegawai = $this->input->post('kodePegawai');
		$TSPEG_ISAKTIF = $this->input->post('gantiStatus');
		if($this->input->post('gantiStatus') == 0){
			$TSPEG_ISAKTIF= '1';
		}
		if($this->input->post('gantiStatus') == 1){
			$TSPEG_ISAKTIF = '0';
		}
		
	 	$loginAsSdmAdmin = !empty(array_intersect($this->session->userdata('usergrouplist'), array(GROUP_SUPERVISOR_SDM)))? true: false;
		$loginAsSuperAdmin = $this->session->userdata('isadmin')? true: false;

	 	if($loginAsSdmAdmin || $loginAsSuperAdmin){

	 		$doDelete = $this->trans_penugasan_pegawai_model->ubahStatusPerubahanStatusPegawai($kodePegawai, $TSPEG_ISAKTIF, $TSPEG_ID);
			$return = $doDelete;
			 
			 $dataHistoryPerubahanStatusPegawai = $this->loadDataHistoryPerubahanStatusPegawai(TRUE);
			//  var_dump($dataHistoryPerubahanStatusPegawai);
			//  var_dump($dataHistoryPerubahanStatusPegawai['data']);
			//  exit();
	 		$return['data'] = $dataHistoryPerubahanStatusPegawai['data'];
		 
		}else{
	 		$return = array(
	 			'status'=>false,
	 			'msg'=>'anda tidak punya hak akses untuk mengubah.',
	 			'data'=>array(),
	 		);
	 	}
	 	echo json_encode($return);
	}

	public function previewFileMonoloyalitasStatusPegawai()
	{
	    $response = array(
		'status' => FALSE,
		'msg' => 'Parameter yang dikirim tidak valid.',
		'mediaType' => '',
	    );
	    $params = $this->input->get();

	    //initiation POST global for $this->getDataPelatihanById()
	    $_POST['idStatusPegawai'] = $params['idStatusPegawai'];

	    if (!empty($params['idStatusPegawai'])) {   	
			$data = $this->trans_penugasan_pegawai_model->getFileMonoloyalitasPerubahanStatusPegawaiById($_POST['idStatusPegawai']);
		    if ($data) {
		    	if($data['TSPEG_FILE'] == ''){
		    		$response['msg'] = 'Tidak ada file untuk data ini.';
					echo $response['msg'];
		    	}
		    	else{
		    		$namaFile = $data['TSPEG_FILE'];
				    $mediaType = getMediaType($namaFile);
				    $response['mediaType'] = $mediaType;
				    $namaSettingFileServer = 'upload_file_monoloyalitas';

				    $content = @getContentFileServer($namaSettingFileServer, $namaFile, 'Content-Type: '. $mediaType);
				    
				    $response['status'] = TRUE;
				    $response['msg'] = '';
				    if(!$content) {
						$response['msg'] = 'File tidak ditemukan.';
						echo $response['msg'];
				    }
		    	}
		    } else {
			$response['msg'] = 'Data transaksi tidak ditemukan berdasarkan parameter yang dikirimkan.';
			echo $response['msg'];
		    }
			
	    }
	}

	function loadRiwayatDataPegawai() {
		$response = array(
			'status' => FALSE,
			'data' => array()
		);

		if (!empty($_POST['kodePegawai'])) {
			$kodePegawai = $_POST['kodePegawai'];

			$dataRiwayat = $this->trans_penugasan_pegawai_model->getRiwayatDataPegawai($kodePegawai);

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

			$dataRiwayatDetail = $this->trans_penugasan_pegawai_model->getRiwayatDataPegawaiDetail($riwayatKode);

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


	public function loadSpesialisKetenagakerjaan() {
		if (!empty($_POST['key'])) {
			$key = strtolower($_POST['key']);
			$data = $this->trans_penugasan_pegawai_model->getAllJenisDokterSpesialis($key);
			echo '<option value="">...</option>';
			if ($data->num_rows() > 0) {
				foreach ($data->result() as $row) {
					echo '<option value="' . $row->RPPS_KODE . '">' . $row->RPPS_NAMA . '</option>';
				}
			}else{
				$data1 = $this->trans_penugasan_pegawai_model->getAllJenisDokterSpesialis1();
				if ($data1->num_rows() > 0) {
					foreach ($data1->result() as $row) {
						echo '<option value="' . $row->RPPS_KODE . '">' . $row->RPPS_NAMA . '</option>';
					}
				}
			}
		}
	}

	public function loadDataPembinaanPegawai()
	{
		$kodePegawai = $this->input->post('kodePegawai');
		$data = $this->trans_penugasan_pegawai_model->getPembinaanPegawai($kodePegawai);
		$return = array('status'=>FALSE,
						'msg'=>'Data Tidak Ditemukan.',
						'dataHistoryPembinaanPegawai'=>array(),
						);
		if($data){
			$return = array('status'=>TRUE,
				'msg'=>'Success.',
				'dataHistoryPembinaanPegawai'=>$data,
				);
		}
		echo json_encode($return);
	}
	public function listPengesahPembinaanPegawai()
	{
		$q = $this->input->post('q');
		$tglSkPembinaanPegawai = $this->input->post('tglSK');
		$idTransPembinaanPegawai = $this->input->post('idTransPembinaanPegawai');
		$aksi = 'create';
		if($idTransPembinaanPegawai){
			$aksi = 'update';
		}
		$listPengesahPembinaanPegawai = $this->trans_penugasan_pegawai_model->listPengesahPembinaanPegawai($q, $tglSkPembinaanPegawai, $aksi);
		$retval = array();
		foreach ($listPengesahPembinaanPegawai as $row) {
			$retval[] = array(
				'id' => $row['MST_PEGAWAI_MPG_KODE'],
				'text' => trim($row['MPG_GELAR_DEPAN'] . ' ' . $row['MPG_NAMA'] . ' ' . $row['MPG_GELAR_BELAKANG']),
				'jabatanText' => trim($row['MPG_GELAR_DEPAN'] . ' ' . $row['MPG_NAMA'] . ' ' . $row['MPG_GELAR_BELAKANG']),
			);
		}
		echo json_encode($retval); 
	}
	public function simpanDataPembinaanPegawai()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Terjadi kesalahan saat simpan. Mohon muat ulang halaman.',
			'dataHistoryPembinaanPegawai' => array(),
	    );

		$post = $this->input->post();
		if (!empty($_FILES['filePembinaanPegawai']['tmp_name'])) {
			$dataServer = getSettingFileSharingServer('upload_pembinaan_pegawai');

			if ($dataServer) {
				$file = $_FILES['filePembinaanPegawai'];
				$tmpFile = $file['tmp_name'];
				$milliseconds = round(microtime(TRUE) * 1000);
				$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));

				// put file to FTP server
				$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

				if ($putFile['status']) {
					$post['filePembinaanPegawai'] = $fileName;
				} else {
					$response['msg'] = $putFile['message'];

					echo json_encode($response);
					return FALSE;
				}
			} else {
				$response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';

				echo json_encode($response);
				return FALSE;
			}
		}
		$post['userId'] = $this->user;

		/* Nama Pengesah */
		$post['namaPengesahPembinaanPegawai'] = '';
		$namaPengesahPembinaanPegawai = $this->trans_penugasan_pegawai_model->getNamaPegawaiByKodePegawai($post['MST_PEGAWAI_MPG_KODE_SK']);
		if($namaPengesahPembinaanPegawai){
			$post['namaPengesahPembinaanPegawai'] = $namaPengesahPembinaanPegawai;
		}

		if(!(is_numeric($post['jumlahHariPembinaanPegawai']))){
			$post['jumlahHariPembinaanPegawai'] = 0;
		}


		$insert = $this->trans_penugasan_pegawai_model->dbSimpanPembinaanPegawai($post);
		//var_dump($insert); die();
		if($insert){
			$_POST['isFromLocal'] = TRUE;
			$dataPembinaanPegawai = $this->trans_penugasan_pegawai_model->getPembinaanPegawai($post['kodePegawai']);
			$response = array(
				'status' => TRUE,
				'msg' => 'Berhasil Input Data Pelatihan',
				'dataHistoryPembinaanPegawai' => $dataPembinaanPegawai,
		    );
		}
		else{
			$response = array(
				'status' => FALSE,
				'msg' => 'Gagal Saat Input Data Pelatihan',
				'dataHistoryPembinaanPegawai' => array(),
		    );
		}

		echo json_encode($response);

	}

	public function getFilePembinaanPegawaiById()
	{
	 	$post = $this->input->post();
	 	//var_dump($post); die();
		$getData = $this->trans_penugasan_pegawai_model->getFilePembinaanPegawaiById($post);
		$response = $getData;
		$isFromLocal = $this->input->post('isFromLocal');
		if($isFromLocal){
			return $response;
		}
		else{
			echo json_encode($response);
		}
	}

	public function previewFilePembinaanPegawai()
	{
	    $response = array(
		'status' => FALSE,
		'msg' => 'Parameter yang dikirim tidak valid.',
		'mediaType' => '',
	    );
	    $params = $this->input->get();

	    //initiation POST global for $this->getDataPelatihanById()
	    $_POST['transId'] = $params['transId'];

	    if (!empty($params['transId'])) {
			$_POST['isFromLocal'] = TRUE;	    	
			$data = $this->getFilePembinaanPegawaiById();
		    if ($data) {
		    	if($data['FILE_PEMBINAAN'] == ''){
		    		$response['msg'] = 'Tidak ada file untuk data pembinaan ini.';
					echo $response['msg'];
		    	}
		    	else{
		    		$namaFile = $data['FILE_PEMBINAAN'];
				    $mediaType = getMediaType($namaFile);
				    $response['mediaType'] = $mediaType;
				    $namaSettingFileServer = 'upload_pembinaan_pegawai';

				    $content = @getContentFileServer($namaSettingFileServer, $namaFile, 'Content-Type: '. $mediaType);
				    
				    $response['status'] = TRUE;
				    $response['msg'] = '';
				    if(!$content) {
						$response['msg'] = 'File tidak ditemukan.';
						echo $response['msg'];
				    }
		    	}
		    } else {
			$response['msg'] = 'Data transaksi tidak ditemukan berdasarkan parameter yang dikirimkan.';
			echo $response['msg'];
		    }
			
	    }
	}
	public function batalDataPembinaanPegawai()
	{
		$transId = $this->input->post('transId');
		$kodePegawai = $this->input->post('kodePegawai');
		$ketBatalPembinaanPegawai = $this->input->post('ketBatalPembinaanPegawai');
		$userId = $this->user;
		$pembatalan = $this->trans_penugasan_pegawai_model->batalDataPembinaanPegawai($transId, $kodePegawai, $ketBatalPembinaanPegawai, $userId);
		if($pembatalan){
			$dataPembinaanPegawai = $this->trans_penugasan_pegawai_model->getPembinaanPegawai($kodePegawai);
			$return = array('msg'=>'Proses pembatalan telah berhasil disimpan.',
							'status'=>TRUE,
							'dataHistoryPembinaanPegawai'=>$dataPembinaanPegawai);
		}
		else{
			$return = array('msg'=>'Gagal saat simpan data pembatalan.',
							'status'=>FALSE,
							'dataHistoryPembinaanPegawai'=>array());
		}
		echo json_encode($return);
	}
	public function getHtmlTableBodyEvaluasi($data = array(), $forSimetrisnet = FALSE)
	{
		if($data){
			$table = '';
			foreach ($data as $key => $value) {
				$warna = '#e3b7eb';
				$disabledBatal = 'disabled';
				if($value['IS_BATAL'] == '0'){
					$warna = '#0fe09a';
					$disabledBatal = '';
				}
				$table .= '<tr style="background-color:'.$warna.'">
			      	<td  style="text-align:center;">'.$value['EVALUASI_KE'].'</td>
			      	<td>'.$value['TGL_EVALUASI'].'</td>
			      	<td>'.$value['STATUS_TEXT'].'</td>
			      	<td>'.$value['HASIL_EVALUASI'].'</td>
			      	<td>'.$value['PELAKSANA_EVALUASI_TEXT'].'</td>';
			    if(!$forSimetrisnet){
			    $table .= '<td><button class="btn btn-small btn-danger btnBatalEvaluasiPembinaanPegawai" data-transid="'.$value['ID'].'" '.$disabledBatal.'>Batal</button></td>';
			    }
				$table .= '</tr>';	
			}
		}
		else{
			if(!$forSimetrisnet){
				$colspan = '6';
			}
			else{
				$colspan = '5';	
			}
			$table = '<tr>
				      <td colspan="'.$colspan.'" style="text-align:center;"><i>Belum ada data evaluasi.</i></td>
				    </tr>';
		}
		return $table;
	}
	public function getEvaluasiPembinaanPegawai()
	{
		$kodePembinaanPegawai = $this->input->post('transId');
		$kodePegawai = $this->input->post('kodePegawai');
		$forSimetrisnet = $this->input->post('requestFromSimetrisNet');

		$dataEvaluasiPembinaanPegawai = $this->trans_penugasan_pegawai_model->getEvaluasiPembinaanPegawai($kodePembinaanPegawai, $kodePegawai);
		if($dataEvaluasiPembinaanPegawai){
			$trEvaluasi = $this->getHtmlTableBodyEvaluasi($dataEvaluasiPembinaanPegawai, $forSimetrisnet);
			$return = array(
				'status'=>'TRUE',
				'msg'=>'Data Ditemukan.',			
				'trEvaluasi'=>$trEvaluasi,
			);
		}
		else{
			$return = array(
				'status'=>'TRUE',
				'msg'=>'Data Tidak Ditemukan.',			
				'trEvaluasi'=>$this->getHtmlTableBodyEvaluasi(array(), $forSimetrisnet),
			);
		}

		echo json_encode($return);
	}
	public function simpanEvaluasiPembinaanPegawai()
	{
		$post = $this->input->post();
		$tglEvaluasiPembinaanPegawai = $this->input->post('tglEvaluasiPembinaanPegawai');
		$urutanEvaluasiPembinaanPegawai = $this->input->post('urutanEvaluasiPembinaanPegawai');
		$pilihStatusEvaluasiPembinaanPegawai = $this->input->post('pilihStatusEvaluasiPembinaanPegawai');
		$hasilEvaluasiPembinaanPegawai = $this->input->post('hasilEvaluasiPembinaanPegawai');
		$pelaksanaEvaluasiPembinaanPegawai = $this->input->post('pelaksanaEvaluasiPembinaanPegawai');
		$transId =  $this->input->post('transId');

		//validasi manual
		$notValidMsg = '';
		if(!$tglEvaluasiPembinaanPegawai){
			if($notValidMsg != ''){
				$notValidMsg .=', tgl evaluasi tidak boleh kosong';
			}
			else{

			}
		}
		if(!$urutanEvaluasiPembinaanPegawai){
			if($notValidMsg != ''){
				$notValidMsg .=', urutan evaluasi tidak boleh kosong';
			}
			else{
				$notValidMsg .= 'urutan tidak boleh kosong';
			}
		}
		if(!$pilihStatusEvaluasiPembinaanPegawai){
			if($notValidMsg != ''){
				$notValidMsg .=', status tidak boleh kosong';
			}
			else{
				$notValidMsg .= 'status tidak boleh kosong';
			}
		}
		if(!$hasilEvaluasiPembinaanPegawai){
			if($notValidMsg != ''){
				$notValidMsg .=', hasil tidak boleh kosong';
			}
			else{
				$notValidMsg .= 'hasil tidak boleh kosong';
			}
		}
		if(!$pelaksanaEvaluasiPembinaanPegawai){
			if($notValidMsg != ''){
				$notValidMsg .=', pelaksana evaluasi tidak boleh kosong';
			}
			else{
				$notValidMsg .= 'pelaksana evaluasi tidak boleh kosong';
			}
		}
		if(!$transId){
			if($notValidMsg != ''){
				$notValidMsg .=', id transaksi tidak terbaca';
			}
			else{
				$notValidMsg .= 'id transaksi tidak terbaca';
			}
		}
		else{
			$statusBatal = $this->trans_penugasan_pegawai_model->getStatusBatalPembinaanPegawaiById($transId);
			if($statusBatal != '0'){
				if($notValidMsg != ''){
				$notValidMsg .=', Pembinaan sudah dibatalkan. Pembinaan yang sudah dibatalkan tidak dapat ditambahi evaluasi.';
				}
				else{
					$notValidMsg .= 'Pembinaan sudah dibatalkan. Pembinaan yang sudah dibatalkan tidak dapat ditambahi evaluasi.';
				}
			}
		}


		if($notValidMsg == ''){
			$simpan = $this->trans_penugasan_pegawai_model->simpanEvaluasiPembinaanPegawai($post);
			$trEvaluasi = $this->getHtmlTableBodyEvaluasi($simpan['dataEvaluasiPembinaanPegawai']);
			if($simpan['status']){
				$return = array(
					'status'=>TRUE,
					'msg'=>'Berhasil menyimpan.',
					'trEvaluasi'=>$trEvaluasi,
				);
			}
			else{
				$return = array(
					'status'=>FALSE,
					'msg'=>'Gagal saat menyimpan didatabase.',
					'trEvaluasi'=>$trEvaluasi,
				);
			}
		}
		else{
			$return = array(
				'status'=>FALSE,
				'msg'=>$notValidMsg,
				'trEvaluasi'=>'',
			);
		}

		echo json_encode($return);
	}
	public function getMaxUrutanEvaluasiByTransIdPemb()
	{
		$transId = $this->input->post('transId');
		$getUrutan = $this->trans_penugasan_pegawai_model->getMaxUrutanEvaluasiByTransIdPemb($transId);
		$urutan = '1';
		if($getUrutan){
			$urutan = $getUrutan;
		}
		echo json_encode(array('urutan'=>$urutan));
	}
	public function batalEvaluasiPembinaanPegawai()
	{
		$transId = $this->input->post('transId');
		$kodePegawai = $this->input->post('kodePegawai');
		$ketBatalEvaluasiPembinaanPegawai = $this->input->post('ketBatalEvaluasiPembinaanPegawai');
		$transIdPembinaan = $this->input->post('transIdPembinaan');

		$isTrueOwner = $this->trans_penugasan_pegawai_model->cekOwnerEvaluasiPembinaanPegawai($transId,$kodePegawai);
		$isLastEvaluasiPembinaanPegawai = $this->trans_penugasan_pegawai_model->isLastEvaluasiPembinaanPegawai($transId, $transIdPembinaan);
		if($isTrueOwner AND $isLastEvaluasiPembinaanPegawai){
			$batalEvaluasiPembinaanPegawai = $this->trans_penugasan_pegawai_model->batalEvaluasiPembinaanPegawai($transId, $ketBatalEvaluasiPembinaanPegawai, $this->user);
			if($batalEvaluasiPembinaanPegawai){
				$dataEvaluasiPembinaanPegawai = $this->trans_penugasan_pegawai_model->getEvaluasiPembinaanPegawai($transIdPembinaan, $kodePegawai);
				$return = array('status'=>TRUE,
							'msg'=>'Berhasil membatalkan evaluasi pembinaan.',
							'trEvaluasi'=> $this->getHtmlTableBodyEvaluasi($dataEvaluasiPembinaanPegawai)
						);
			}else{
				$return = array('status'=>FALSE,
							'msg'=>'Evaluasi yang anda pilih tidak ditemukan atau pemilik evaluasi tidak sesuai dengan pegawai yang sedang anda proses.',
							'trEvaluasi'=> ''
							);
			}
		}
		else{
			if(!$isTrueOwner){
				$msg = 'Evaluasi yang anda pilih tidak ditemukan atau pemilik evaluasi tidak sesuai dengan pegawai yang sedang anda proses.';
			}
			elseif(!$isLastEvaluasiPembinaanPegawai){
				$msg = 'Tidak dapat membatalkan evaluasi pembinaan yang bukan evaluasi terakhir. Pembatalan evaluasi harus urut dibatalkan dari evaluasi yang paling terakhir.';
			}
			else{
				$msg = 'Terjadi kesalahan yang tidak diketahui.';
			}
			$return = array('status'=>FALSE,
							'msg'=>$msg,
							'trEvaluasi'=> ''
						);
		}
		echo json_encode($return);
	}

	public function previewFileKGB()
	{
	    $response = array(
		'status' => FALSE,
		'msg' => 'Parameter yang dikirim tidak valid.',
		'mediaType' => '',
	    );
	    $params = $this->input->get();

	    //initiation POST global for $this->getDataPelatihanById()
	    $_POST['transId'] = $params['transId'];

	    if (!empty($params['transId'])) {
			$_POST['isFromLocal'] = TRUE;	    	
			$data = $this->getFileKGBById();
		    if ($data) {
		    	if($data['FILE_KGB'] == ''){
		    		$response['msg'] = 'Tidak ada file untuk data ini.';
					echo $response['msg'];
		    	}
		    	else{
		    		$namaFile = $data['FILE_KGB'];
				    $mediaType = getMediaType($namaFile);
				    $response['mediaType'] = $mediaType;
				    $namaSettingFileServer = 'upload_kgb';

				    $content = @getContentFileServer($namaSettingFileServer, $namaFile, 'Content-Type: '. $mediaType);
				    
				    $response['status'] = TRUE;
				    $response['msg'] = '';
				    if(!$content) {
						$response['msg'] = 'File tidak ditemukan.';
						echo $response['msg'];
				    }
		    	}
		    } else {
			$response['msg'] = 'Data transaksi tidak ditemukan berdasarkan parameter yang dikirimkan.';
			echo $response['msg'];
		    }
			
	    }
	}

	public function  getFileKGBById()
	{
		//echo "madyang"; die();
	 	$post = $this->input->post();
	 	//var_dump($post); die();
		$getData = $this->trans_penugasan_pegawai_model->getFileKGBById($post);
		$response = $getData;
		$isFromLocal = $this->input->post('isFromLocal');
		if($isFromLocal){
			return $response;
		}
		else{
			echo json_encode($response);
		}
	}
	public function loadDataKGB($fromLocal = false){
		$return = array(
			'dataHistoryKGB' => array()
		);
		$kodePegawai = $this->input->post('kodePegawai');
		if ($kodePegawai) {
			$dataHistoryKGB = $this->trans_penugasan_pegawai_model->getDataHistoryKGB($kodePegawai);
			$return = array(
				'dataHistoryKGB' => $dataHistoryKGB
			);
		}
		if($fromLocal){
			return $return;
		}
		else{
			echo json_encode($return);
		}
	}
	public function simpanKGB() {
		$result = array(
			'status' => FALSE,
			'msg' => 'Silakan pilih pegawai terlebih dahulu.'
		);
		if (!empty($_POST['kodePegawai'])) {
			$kodePegawai = $_POST['kodePegawai'];
			$data = $_POST;
			$data['kodePegawai'] = $kodePegawai;
			$data['userId'] = $this->user;

			$cmd = array();

			$files = $_FILES;
			if (!empty($files['fileKGB']['tmp_name'])) {
				$dataServer = getSettingFileSharingServer('upload_kgb');

				if ($dataServer) {
					$file = $_FILES['fileKGB'];
					$tmpFile = $file['tmp_name'];
					$milliseconds = round(microtime(TRUE) * 1000);
					$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));
				
					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$response['status'] = TRUE;
						$response['msg'] = 'Data dan file berhasil disimpan.';

						$data['namaFile'] = $fileName;
					} else {
						$response['msg'] = $putFile['message'];

						echo json_encode($response);
						return FALSE;
					}
				} else {
					$response['msg'] = 'Pengaturan FTP tidak ditemukan. Data belum disimpan!';

					echo json_encode($response);
					return FALSE;
				}
			}

			//hitung masa jabatan agar satuannya bulan
			if( !is_numeric($data['tahunMasaKerjaKGB']) ){
				$data['tahunMasaKerjaKGB'] = 0;
			}
			if( !is_numeric($data['bulanMasaKerjaKGB']) ){
				$data['bulanMasaKerjaKGB'] = 0;
			}
			$data['TKGB_MASA_KERJA'] = ($data['tahunMasaKerjaKGB']*12)+$data['bulanMasaKerjaKGB'];
			$cmd = $this->trans_penugasan_pegawai_model->simpanKGB($data);

			if($cmd){
				$dataHistoryKGB = $this->loadDataKGB(TRUE);
				$dataHistoryKGB = $dataHistoryKGB['dataHistoryKGB'];
						//echo "<pre>"; var_dump($dataHistoryKGB); die();
				$return = array(
					'status' => TRUE,
					'msg' => 'Berhasil Simpan',
					'dataHistoryKGB' => $dataHistoryKGB
				);
			}
			else{
				$return = array(
					'status' => FALSE,
					'msg' => 'Terjadi kesalahan. Gagal Simpan',
					'dataHistoryKGB' => array()
				);
			}

			echo json_encode($return);
		}
	}
	public function menonaktifkanKGB()
	{
		$transId = $this->input->post('transId');
		$update = FALSE;
		if($transId){
			$update = $this->trans_penugasan_pegawai_model->menonaktifkanKGB($transId);
		}
		if($update){
			$_POST['kodePegawai'] = $this->MPG_KODE_LOGIN;
			$dataHistoryKGB = $this->loadDataKGB(TRUE);
			$dataHistoryKGB = $dataHistoryKGB['dataHistoryKGB'];
			$return = array(
					'status' => TRUE,
					'msg' => 'Berhasil menonaktifkan KGB.',
					'dataHistoryKGB' => $dataHistoryKGB
				);
		}
		else{
			$return = array(
					'status' => FALSE,
					'msg' => 'Gagal menonaktifkan KGB.',
					'dataHistoryKGB' => array()
				);
		}
		echo json_encode($return);
	}
	public function printPdfKGB()
	{
		if($this->input->post('requestFromSimetrisNet')){
			$transId = $get = $this->input->post('transId');
		} else {
			$transId = $this->input->get('transId');
		}

		$data = $this->trans_penugasan_pegawai_model->getDataPrintPdfKGB($transId);

		$this->load->view('sdm/printPdfKGB', $data);
	}


	public function previewFilePAK()
	{
	    $response = array(
		'status' => FALSE,
		'msg' => 'Parameter yang dikirim tidak valid.',
		'mediaType' => '',
	    );
	    $params = $this->input->get();

	    //initiation POST global for $this->getDataPelatihanById()
	    $_POST['transId'] = $params['transId'];

	    if (!empty($params['transId'])) {
	    	$namaFile = $params['transId'];
	    	$mediaType = getMediaType($namaFile);
	    	$response['mediaType'] = $mediaType;
	    	$namaSettingFileServer = 'upload_PAK';

	    	$content = @getContentFileServer($namaSettingFileServer, $namaFile, 'Content-Type: '. $mediaType);
	    	
	    	$response['status'] = TRUE;
	    	$response['msg'] = '';
	    	if(!$content) {
	    		$response['msg'] = 'File tidak ditemukan.';
	    		echo $response['msg'];
	    	}			
	    }
	}

	public function getFilePAKById()
	{
		//echo "madyang"; die();
	 	$post = $this->input->post();
	 	//var_dump($post); die();
		$getData = $this->trans_penugasan_pegawai_model->getFilePAKById($post);
		$response = $getData;
		$isFromLocal = $this->input->post('isFromLocal');
		if($isFromLocal){
			return $response;
		}
		else{
			echo json_encode($response);
		}
	}
	public function loadDataPAK($fromLocal = false){
		$result = array();
		$return = array('dataHistoryPAK' => array());
		$kodePegawai = $this->input->post('kodePegawai');
		if ($kodePegawai) {
			$dataHistoryPAK = $this->trans_penugasan_pegawai_model->getDataHistoryPAK($kodePegawai);
			$iterasi = 0;
			foreach ($dataHistoryPAK as $key => $value) {
				// print_r($value); die;
				$result[$iterasi]['idRow'] = $value['IDROW'];
				$result[$iterasi]['noSk'] = $value['NOSK'];
				$result[$iterasi]['masaPenilaianAwal'] = $value['MASAPENILAIANAWAL'];
				$result[$iterasi]['masaPenilaianAkhir'] = $value['MASAPENILAIANAKHIR'];
				$result[$iterasi]['filePak'] = $value['FILEPAK'];
				$result[$iterasi]['category'] = 'Unsur Utama';
				$result[$iterasi]['lama'] = '';
				$result[$iterasi]['baru'] = '';
				$result[$iterasi]['total'] = '';
				$result[$iterasi]['keterangan'] = '';
				$result[$iterasi]['tglSk'] = $value['TGLSK'];
				$result[$iterasi]['pengesah'] = $value['PENGESAH'];
				$result[$iterasi]['jabatan'] = $value['JABATAN'];
				$result[$iterasi]['AKSI'] = '';
				$result[$iterasi]['EDIT'] = '';
				$result[$iterasi]['isAktif'] = $value['ISAKTIF'];
				$result[$iterasi]['lama'] = number_format($value['UNSURLAMAUTAMA'], 4, ',','.');
				$result[$iterasi]['baru'] = number_format($value['UNSURBARUUTAMA'], 4, ',','.');
				$result[$iterasi]['total'] =  number_format($value['ALLUTAMA'], 4, ',','.');
				$result[$iterasi]['keterangan'] = $value['KETERANGANUTAMA'];;
				$iterasi = $iterasi +1;
				$result[$iterasi]['category'] = 'Unsur Penunjang';
				$result[$iterasi]['lama'] = number_format($value['UNSURLAMAPENUNJANG'], 4, ',','.');
				$result[$iterasi]['baru'] = number_format($value['UNSURBARUPENUNJANG'], 4, ',','.');
				$result[$iterasi]['total'] = number_format($value['ALLPENUNJANG'], 4, ',','.');
				$result[$iterasi]['keterangan'] = $value['KETERANGANPENUNJANG'];
				$result[$iterasi]['isAktif'] = $value['ISAKTIF'];
				$iterasi = $iterasi +1;
				$result[$iterasi]['category'] = 'Total Unsur';
				$result[$iterasi]['lama'] = number_format($value['TOTALUNSURLAMA'], 4, ',','.');
				$result[$iterasi]['baru'] = number_format($value['TOTALUNSURBARU'], 4, ',','.');
				$result[$iterasi]['total'] = number_format($value['TOTALUNSURALL'], 4, ',','.');
				$result[$iterasi]['keterangan'] = null;
				$result[$iterasi]['isAktif'] = $value['ISAKTIF'];
				$iterasi = $iterasi + 1;
			}
			$return = array(
				'dataHistoryPAK' => $result
			);
		}
		if($fromLocal){
			return $return;
		}
		else{
			echo json_encode($return);
		}
	}

	public function  editPAK()
	{
		$return = array('dataHistoryPAK' => array());
		$kode = $this->input->post('transId');
		if ($kode) {
			$dataHistoryPAK = $this->trans_penugasan_pegawai_model->editPAK($kode);
		}

		echo json_encode($dataHistoryPAK);
	}

	public function simpanPAK() {
		$result = array(
			'status' => FALSE,
			'msg' => 'Silakan pilih pegawai terlebih dahulu.'
		);
		if (!empty($_POST['kodePegawai'])) {
			$kodePegawai = $_POST['kodePegawai'];
			$data = $_POST;
			$data['kodePegawai'] = $kodePegawai;
			$data['userId'] = $this->user;

			$data['TPAKP_TOTAL_UNSUR_LAMA'] = '0';
			$data['TPAKP_TOTAL_UNSUR_BARU'] = '0';

			$cmd = array();

			$files = $_FILES;
			if (!empty($files['filePAK']['tmp_name'])) {
				$dataServer = getSettingFileSharingServer('upload_pak');

				if ($dataServer) {
					$file = $_FILES['filePAK'];
					$tmpFile = $file['tmp_name'];
					$milliseconds = round(microtime(TRUE) * 1000);
					$fileName = $milliseconds . '_' . str_replace(" ", "_", strtolower($file['name']));
				
					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$response['status'] = TRUE;
						$response['msg'] = 'Data dan file berhasil disimpan.';

						$data['namaFile'] = $fileName;
					} else {
						$response['msg'] = $putFile['message'];

						echo json_encode($response);
						return FALSE;
					}
				} else {
					$response['msg'] = 'Pengaturan FTP tidak ditemukan. Data belum disimpan!';

					echo json_encode($response);
					return FALSE;
				}
			}

			$unsurBaruPAKPenunjang = !empty($data['unsurBaruPAKPenunjang']) ? str_replace("," , "." , $data['unsurBaruPAKPenunjang']) : 0 ;
			$unsurBaruPAKUtama = !empty($data['unsurBaruPAKUtama']) ? str_replace("," , "." , $data['unsurBaruPAKUtama']) : 0 ;

			$unsurLamaPAKPenunjang = !empty($data['unsurLamaPAKPenunjang']) ? str_replace("," , "." , $data['unsurLamaPAKPenunjang']) : 0 ;
			$unsurLamaPAKUtama = !empty($data['unsurLamaPAKUtama']) ? str_replace("," , "." , $data['unsurLamaPAKUtama']) : 0 ;

			$data['TPAKP_TOTAL_UNSUR_BARU'] = $unsurBaruPAKPenunjang + $unsurBaruPAKUtama;
			$data['TPAKP_TOTAL_UNSUR_LAMA'] = $unsurLamaPAKPenunjang + $unsurLamaPAKUtama;

			$cmd = $this->trans_penugasan_pegawai_model->simpanPAK($data);

			if($cmd){
				$dataHistoryPAK = $this->loadDataPAK(TRUE);
				$dataHistoryPAK = $dataHistoryPAK['dataHistoryPAK'];

				//echo "<pre>"; var_dump($dataHistoryPAK); die();
				$return = array(
					'status' => TRUE,
					'msg' => 'Berhasil Simpan',
					'dataHistoryPAK' => $dataHistoryPAK
				);
			}
			else{
				$return = array(
					'status' => FALSE,
					'msg' => 'Terjadi kesalahan. Gagal Simpan',
					'dataHistoryPAK' => array()
				);
			}

			echo json_encode($return);
		}
	}

	public function menonaktifkanPAK()
	{
		$transId = $this->input->post('transId');
		$update = FALSE;
		if($transId){
			$update = $this->trans_penugasan_pegawai_model->menonaktifkanPAK($transId);
		}
		if($update){
			$_POST['kodePegawai'] = $this->MPG_KODE_LOGIN;
			$dataHistoryPAK = $this->loadDataPAK(TRUE);
			$dataHistoryPAK = $dataHistoryPAK['dataHistoryPAK'];
			$return = array(
					'status' => TRUE,
					'msg' => 'Berhasil menonaktifkan PAK.',
					'dataHistoryPAK' => $dataHistoryPAK
				);
		}
		else{
			$return = array(
					'status' => FALSE,
					'msg' => 'Gagal menonaktifkan PAK.',
					'dataHistoryPAK' => array()
				);
		}
		echo json_encode($return);
	}

	public function getDropDownJenisPAK()
	{
		$getData = $this->trans_penugasan_pegawai_model->getDropDownJenisPAK();
		$optJenis = '';
		foreach ($getData as $key => $value) {
			$optJenis .= '<option value="'.$value['KODE'].'">'.$value['NAMA'].'</option>';
		}
		$ret = array('status'=>TRUE,
					'optJenis'=>$optJenis,
					'msg'=>'');
		echo json_encode($ret);
	}

	public function cekNotifDoubleBeririsan()
	{
		//spk / spkk
		$spkspkk = $this->trans_penugasan_pegawai_model->cekNotifDoubleBeririsanspkspkk();
		$spkspkkHtmlTable = '';
		$no = '1';
		foreach ($spkspkk as $key => $row) {
			$spkspkkHtmlTable .= '<tr data-id="'.$row['KODE_PEGAWAI'].'">
				<td>'.$no.'</td>
				<td>'.$row['NAMA'].'</td>
				<td>'.$row['NIP'].'</td>
			</tr>';
			$no++;
		}

		//kenaikan pangkat
		$kenaikanPangkat = $this->trans_penugasan_pegawai_model->cekNotifDoubleBeririsanKenaikanPangkat();
		$kenaikanPangkatHtmlTable = '';
		$no = '1';
		foreach ($kenaikanPangkat as $key => $row) {
			$kenaikanPangkatHtmlTable .= '<tr data-id="'.$row['KODE_PEGAWAI'].'">
				<td>'.$no.'</td>
				<td>'.$row['NAMA'].'</td>
				<td>'.$row['NIP'].'</td>
			</tr>';
			$no++;
		}

		//SIP / SIK
		$sipSik = $this->trans_penugasan_pegawai_model->cekNotifDoubleBeririsanSipSik();
		$sipSikHtmlTable = '';
		$no = '1';
		foreach ($sipSik as $key => $row) {
			$sipSikHtmlTable .= '<tr data-id="'.$row['KODE_PEGAWAI'].'">
				<td>'.$no.'</td>
				<td>'.$row['NAMA'].'</td>
				<td>'.$row['NIP'].'</td>
			</tr>';
			$no++;
		}

		//str
		$str = $this->trans_penugasan_pegawai_model->cekNotifDoubleBeririsanStr();
		$strHtmlTable = '';
		$no = '1';
		foreach ($str as $key => $row) {
			$strHtmlTable .= '<tr data-id="'.$row['KODE_PEGAWAI'].'">
				<td>'.$no.'</td>
				<td>'.$row['NAMA'].'</td>
				<td>'.$row['NIP'].'</td>
			</tr>';
			$no++;
		}


		$response = array(
			'spkspkk'=>$spkspkkHtmlTable,
			'kenaikanPangkat'=>$kenaikanPangkatHtmlTable,
			'sipSik'=>$sipSikHtmlTable,
			'str'=>$strHtmlTable
		);
		echo json_encode($response);
	}

	function base64ToFile($base64ImageDataParaf) {
		// "data:image/png;base64,[the encoded data]";

		list($type, $data) = explode(';', $base64ImageDataParaf);
		list(, $data) = explode(',', $data);
		list(, $ext) = explode('/', $type);

		$data = base64_decode($data);
		$fileName = 'tmpparaf_' . round(microtime(TRUE)) * 1000;
		$fileName .= '.' . $ext;
		// $uploadTmpDir = ini_get('upload_tmp_dir');
		$uploadTmpDir = FCPATH . 'tmp_mount';

		$tmpPath = realpath($uploadTmpDir) . DIRECTORY_SEPARATOR . $fileName;

		file_put_contents($tmpPath, $data);
		$content = file_get_contents($tmpPath);
		unlink($tmpPath);

		return $content;
	}

	public function test_wa()
	{
		echo '<pre>'; var_dump($this->input->ip_address()); echo '</pre>'; die();
	}

	public function simpanHasilPemeriksaanPegawai() {
		$post['tglPemeriksaanPegawai'] = $this->input->post('tglPemeriksaanPegawai');
		$post['jenisPemeriksaanPegawai'] = '2';//jenispemeriksaan hanya psikotes
		//$post['filePemeriksaanPegawai'] = $this->input->post('filePemeriksaanPegawai');
		$post['kodePegawai'] = $this->input->post('kodePegawai');
		$post['idHasilPemeriksaanPegawai'] = $this->input->post('idHasilPemeriksaanPegawai');

		$post[''] = $this->input->post('');
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.'
		);

		$error_msg = array();

		if(!$post['kodePegawai']){
			$error_msg[] = 'pilih pegawai lebih dulu.';
		}
		else{
			if(!$post['tglPemeriksaanPegawai']){
				$error_msg[] = 'tanggal pemeriksaan harus diisi';
			}
			if(!$post['jenisPemeriksaanPegawai']){
				$error_msg[] = 'jenis pemeriksaan salah (muat ulang halaman)';
			}
			// if($post['idHasilPemeriksaanPegawai'] == '' && !isset($_FILES['filePemeriksaanPegawai'])){
			// 	$error_msg[] = 'data psikotes belum memiliki file (mohon sertakan file)';
			// }
		}

		if($error_msg){
			$response['msg'] = implode(', ', $error_msg);
			echo json_encode($response);
            return FALSE;
		}
		else{
			$post['fileName'] = '';
			if (!empty($_FILES['filePemeriksaanPegawai']['tmp_name'])) {
				$dataServer = getSettingFileSharingServer('upload_hasil_pemeriksaan_pegawai');
                if ($dataServer) {
                    $file = $_FILES['filePemeriksaanPegawai'];
					$tmp_file = $file['tmp_name'];
                    $milliseconds = round(microtime(TRUE) * 1000);
                    $rand = rand(0,9);
                    $fileType = $this->getFileType($file['name']);
                    $post['fileName'] = $milliseconds.'_'.$rand. '.' . $fileType;

                    $put_file = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $post['fileName'], $tmp_file, FALSE, FALSE, FALSE);
                    if (!$put_file['status']) {
                        $response['msg'] = $put_file['message'];

                        echo json_encode($response);
                        return FALSE;
                    }
                } else {
                    $response['msg'] = 'Pengaturan FTP tidak ditemukan. File belum disimpan!';

                    echo json_encode($response);
                    return FALSE;
                }
			}

			$simpan = $this->trans_penugasan_pegawai_model->simpanHasilPemeriksaanPegawai($post);
			$response['status'] = $simpan['status'];
			$response['msg'] = $simpan['msg'];
		}
		echo json_encode($response);
	}

	public function loadDataHistoryPemeriksaanPegawai($fromLocal = FALSE) {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter tidak valid',
			'data' => array()
		);
		$kodePegawai = $this->input->post('kodePegawai');
		$params = array(
			'kodePegawai' => $kodePegawai
		);
		
		if(!empty($params['kodePegawai'])) {
			$response['msg'] = '';
			$response['status'] = TRUE;
			$data = $this->trans_penugasan_pegawai_model->getHasilPemeriksaan($params);
			$response['data'] = $data;
		}
		if($fromLocal){
			return $response;
		}else{
			echo json_encode($response);	
		}		
	}

	public function viewHasilPemeriksaanPegawai() {
		$get = $this->input->get();
		$thppId = $get['thppId'];
		$params = array(
			'idHasilPemeriksaanPegawai' => $thppId
		);
		if ($thppId) {
			$hasilPemeriksaan = $this->trans_penugasan_pegawai_model->getHasilPemeriksaan($params);
			$namaFile = $hasilPemeriksaan['namaFile'];
			$fileType = strtolower(substr(strrchr($namaFile, "."), 1));
			if ($namaFile) {
				$mediaType = $this->getMediaType($namaFile);
				$response['mediaType'] = $mediaType;
				$content = @getContentFileServer('upload_hasil_pemeriksaan_pegawai', $namaFile, 'Content-Type: '. $mediaType);
				if(!$content) {
					$response['msg'] = 'File tidak ditemukan.';
					echo $response['msg'];
				}

				// $dataServer = array(
				// 	'SFSSERV_LOKASI_SERVER' => '10.100.253.5',
				// 	'SFSSERV_USERNAME' => 'sdm',
				// 	'SFSSERV_PASSWORD' => 'RhG0?q$v',
				// 	'SFSSERV_PORT' => '21',
				// 	'SFSSERV_FOLDER' => 'SFSSERV_FOLDER',
				// );
				// $dataServer = array(
				// 	'SFSSERV_LOKASI_SERVER' => '10.100.254.70',
				// 	'SFSSERV_USERNAME' => 'sdm',
				// 	'SFSSERV_PASSWORD' => 'sdm123',
				// 	'SFSSERV_PORT' => '21',
				// 	'SFSSERV_FOLDER' => 'sdm/file_pemeriksaan',
				// );
				// $url = "ftp://" . $dataServer['SFSSERV_USERNAME'] . ":" . $dataServer['SFSSERV_PASSWORD'] . "@" . $dataServer['SFSSERV_LOKASI_SERVER'] . "/" . $dataServer['SFSSERV_FOLDER'] . "/";
				// $url .= $namaFile;
			    // $content = file_get_contents($url);
			    // if ($content) {
			    // 	if ($fileType == 'pdf') {
				// 	    header('Content-Type: application/pdf');
			    // 	} else if ($fileType == 'png') {
				// 	    header('Content-Type: image/png');
			    // 	} else if ($fileType == 'jpg' OR $fileType == 'jpeg') {
				// 	    header('Content-Type: image/jpeg');
			    // 	} else if ($fileType == 'gif' ) {
				// 	    header('Content-Type: image/gif');
			    // 	}
				//     header('Content-Length: ' . strlen($content));
			    // 	header('Content-Disposition: inline; filename="YourFileName.pdf"');
				//     header('Cache-Control: private, max-age=0, must-revalidate');
				//     header('Pragma: public');
				//     ini_set('zlib.output_compression','0');
				//     die($content);
			    // } else {
				// 	echo 'File tidak ditemukan.';
			    // }
			} else {
				echo 'File tidak ditemukan...';
			}
		} else {
			echo 'Parameter tidak valid.';
		}
	}

	public function getKunjunganLab()
	{
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		if ($post['id']) {
			$kunjunganLab = $this->trans_input_telaah_pemeriksaan_pegawai_model->getKunjunganLab($post['id']);
			if ($kunjunganLab) {
				$response['status'] = TRUE;
				$response['data'] = $kunjunganLab;
				$reponse['msg'] = '';
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function getKunjunganRadiologi() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		if ($post['id']) {
			$kunjunganRadiologi = $this->trans_input_telaah_pemeriksaan_pegawai_model->getKunjunganRadiologi($post['id']);
			if ($kunjunganRadiologi) {
				$response['status'] = TRUE;
				$response['data'] = $kunjunganRadiologi;
				$reponse['msg'] = '';
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function getTindakan() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		if ($post['id']) {
			$tindakan = $this->global_pelayanan_model->load_general_input_tindakan(array('kode_kunjungan' => $post['id']));
			if ($tindakan) {
				$response['status'] = TRUE;
				$response['data'] = $tindakan;
				$reponse['msg'] = '';
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function loadDataHistoryPemeriksaanKesehatan()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter tidak valid',
			'data' => array()
		);
		$kodePegawai = $this->input->post('kodePegawai');
		// echo '<pre>';var_dump($_POST);echo '<pre>';die();
		if(!empty($kodePegawai)) {
			$response['msg'] = '';
			$response['status'] = TRUE;
			$data = $this->trans_input_telaah_pemeriksaan_pegawai_model->loadRiwayatPemeriksaan($kodePegawai);
			
			$response['data'] = $data;
		}
		else{
			$response['msg'] = 'Pegawai tidak ditemukan.';
		}
		if($fromLocal){
			return $response;
		}else{
			echo json_encode($response);	
		}		
	}

	public function getRangkumanPemeriksaanKesehatanDiagnosa()
	{
		$id = $this->input->post("id");
		$kodePegawai = $this->input->post("kodePegawai");


		
		$return['html_diagnosa'] =''; 
		return $return;
	}
	public function getRangkumanPemeriksaanKesehatanLab()
	{
		$id = $this->input->post("id");
		$kodePegawai = $this->input->post("kodePegawai");
		
		$return['html_lab'] =''; 
		return $return;
	}
	public function getRangkumanPemeriksaanKesehatanRadiologi()
	{
		$id = $this->input->post("id");
		$kodePegawai = $this->input->post("kodePegawai");
		
		$return['html_radiologi'] =''; 
		return $return;
	}
	public function getRangkumanPemeriksaanKesehatanTindakan()
	{
		$id = $this->input->post("id");
		$kodePegawai = $this->input->post("kodePegawai");
		
		$return['html_tindakan'] =''; 
		return $return;
	}

	public function getRangkumanPemeriksaanKesehatan()
	{
		$id = $this->input->post("id");
		$return = array(
			'status'=>TRUE,
			'msg'=>'',
			'anamnese'=>'-',
			'vital_sign'=>'-',
			'hasil_lab'=>'-'
		);
		$anamnese = $this->trans_penugasan_pegawai_model->getAnamneseRangkumanPemeriksaanKesehatan($id);
		if($anamnese){
			$anamnese_text = '';
			if($anamnese['NAMA_DOKTER_LKP'] OR $anamnese['NAMA_DIVISI']){
				$anamnese_text .= $anamnese['NAMA_DOKTER_LKP'].' - '.$anamnese['NAMA_DIVISI'].'<br />';
			}
			if($anamnese['KELUHAN_UTAMA']){
				$anamnese_text .= $anamnese['KELUHAN_UTAMA'].'<br />';
			}elseif($anamnese['KELUHAN_PERAWAT']){
				$anamnese_text .= $anamnese['KELUHAN_PERAWAT'].'<br />';
			}
			$return['anamnese'] = $anamnese_text;
		}
		$vital_sign = $this->trans_penugasan_pegawai_model->getVitalSignRangkumanPemeriksaanKesehatan($id);
		if($vital_sign){
			$vital_sign = $vital_sign->row();
			$return['vital_sign'] = '';
			$return['vital_sign'] .= !empty($vital_sign->TEKANAN_DARAH) ? 'Tekanan Darah: '.$vital_sign->TEKANAN_DARAH." mmHg<br />":'';
			$return['vital_sign'] .= !empty($vital_sign->FREKUENSI_NADI) ? 'Frekuensi Nadi: '.$vital_sign->FREKUENSI_NADI." x/menit<br />":'';
			$return['vital_sign'] .= !empty($vital_sign->SUHU) ? 'Suhu: '.$vital_sign->SUHU."  &deg;C<br />":'';
			$return['vital_sign'] .= !empty($vital_sign->RESPIRASI) ? 'Frekuensi Nafas: '.$vital_sign->RESPIRASI." x/menit<br />":'';
			$return['vital_sign'] .= !empty($vital_sign->SPO2) ? 'SPO2: '.$vital_sign->SPO2." %<br />":'';
			$return['vital_sign'] .= !empty($vital_sign->KESADARAN) ? 'Kesadaran: '.$vital_sign->KESADARAN."<br />":'';
			$return['vital_sign'] .= !empty($vital_sign->STATUS_NYERI) ? 'Status Nyeri: '.$vital_sign->SKOR_NYERI."<br />":'';
			$return['vital_sign'] .= !empty($vital_sign->BERAT_BADAN) ? 'Berat Badan: '.$vital_sign->BERAT_BADAN." g/kg*<br />":'';
			$return['vital_sign'] .= !empty($vital_sign->TINGGI_BADAN) ? 'Tinggi Badan: '.$vital_sign->TINGGI_BADAN." m/cm*<br />":'';
			$return['vital_sign'] .= !empty($vital_sign->TINGGI_BADAN) ? 'IMT (BB/TB)²: '.$vital_sign->IMT." kg/m²*<br />":'';
			$return['vital_sign'] .= !empty($vital_sign->TINGGI_BADAN) ? 'LPB √(BB*TB/3600): '.$vital_sign->LPB." m²<br />":'';
		}
		
		$hasil_lab = $this->trans_penugasan_pegawai_model->getHasilLabRangkumanPemeriksaanKesehatan($id);
		if($hasil_lab){
			$return['hasil_lab'] = '';
			foreach ($hasil_lab->result() as $key => $value) {
				$dokter = $value->NAMA_DIVISI." (".$value->NAMA_PEGAWAI_LKP.")<br /><br />";
				if(!empty($value->HASIL_LAB) || !empty($value->HASIL_RADIOLOGI) || !empty($value->PATALOGI_ANATOMI) || !empty($value->PENUNJANG_LAIN)){
					$return['hasil_lab'] .= $dokter;
				}
				$return['hasil_lab'] .= !empty($value->HASIL_LAB) ? "Hasil lab: ".$value->HASIL_LAB."<br /><br />":'';
				$return['hasil_lab'] .= !empty($value->HASIL_RADIOLOGI) ? "Hasil radiologi: ".$value->HASIL_RADIOLOGI."<br /><br />":'';
				$return['hasil_lab'] .= !empty($value->PATALOGI_ANATOMI) ? "Hasil patologi anatomi: ".$value->PATALOGI_ANATOMI."<br /><br />":'';
				$return['hasil_lab'] .= !empty($value->PENUNJANG_LAIN) ? "Hasil penunjang lain: ".$value->PENUNJANG_LAIN."<br /><br />":'';
			}
		}
		$return['anamnese'] .= "<br />";
		$return['vital_sign'] .= "<br />";
		$return['hasil_lab'] .= "<br />";
		echo json_encode($return);
	}

	public function loadDataHistoryDonorDarahPegawai()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter tidak valid',
			'data' => array(),
			'jumlah_donor_sukarela' => '',
			'jumlah_donor_pengganti' => '',
			'donor_selanjutnya' => ''
		);
		$kodePegawai = $this->input->post('kodePegawai');
		$params = array(
			'kodePegawai' => $kodePegawai
		);
		
		if(!empty($params['kodePegawai'])) {
			$response['msg'] = '';
			$response['status'] = TRUE;
			$data = $this->trans_penugasan_pegawai_model->getDonorDarahPegawai($params);
			$response['data'] = $data;
// echo '<pre>'; var_dump($data); echo '</pre>'; die();
			if($data){
				$jumlah_donor_sukarela = $this->trans_penugasan_pegawai_model->getJmlDonorSukarelaPegawai($params);
				$jumlah_donor_pengganti = $this->trans_penugasan_pegawai_model->getJmlDonorPenggantiPegawai($params); 

				$donor_selanjutnya = '';
				if($data[0]['TGL_DONOR_YMD'] != ''){
					// if($data[0]['JENIS_KELAMIN'] == 'P'){
					// 	$jml_hari_donor_selanjutnya = ' + 90 days';
					// }
					// elseif($data[0]['JENIS_KELAMIN'] == 'L'){
					// 	$jml_hari_donor_selanjutnya = ' + 60 days';
					// }
					// else{
					// 	$jml_hari_donor_selanjutnya = FALSE;	
					// }
					//arahan pak dody mengganti jml_hari_donor_selanjutnya dengan constant INTERVAL_HARI_DONOR
					$jml_hari_donor_selanjutnya = INTERVAL_HARI_DONOR;

					if($jml_hari_donor_selanjutnya){
						$tgl_donor_terakhir_ymd = $data[0]['TGL_DONOR_YMD'];
						$donor_selanjutnya = date('Y-m-d', strtotime($tgl_donor_terakhir_ymd. $jml_hari_donor_selanjutnya));
						$exp_donor_selanjutnya = explode('-', $donor_selanjutnya);
						$donor_selanjutnya = $exp_donor_selanjutnya['2'].'-'.$exp_donor_selanjutnya['1'].'-'.$exp_donor_selanjutnya['0'];
					}
				}

				$response['jumlah_donor_sukarela'] = $jumlah_donor_sukarela;
				$response['jumlah_donor_pengganti'] = $jumlah_donor_pengganti;



				$response['donor_selanjutnya'] = $donor_selanjutnya;
			}
		}
		else{
			$response['msg'] = 'Pegawai tidak ditemukan.';
		}
		if($fromLocal){
			return $response;
		}else{
			echo json_encode($response);	
		}		
	}

    public function previewRiwayat() {
    	// $kodePegawai = '22251';
    	$kode_pegawai = $_GET['kodePegawai'];

		$data = $this->getSemuaRiwayat($kode_pegawai);

		if($data){
			$default = base_url('assets/img/foto_default.jpg');
			$foto_pegawai = $this->trans_penugasan_pegawai_model->getDataPegawaiByKodePegawai($kode_pegawai);
			
			if ($foto_pegawai->num_rows() > 0) {
				$row = $foto_pegawai->row();
				$imageLob = $row->MPG_FOTO->load();
				// echo imagepng(imagecreatefromstring($imageLob));
				$data['foto'] = !empty($imageLob)?$imageLob:'';
				//$data['foto'] = imagejpeg(imagecreatefromstring($imageLob));
				// echo $imageLob;
			} else {
				$data['foto'] = file_get_contents($default);
			}
		}
		else{

		}

		$this->load->view('sdm/view_pdf_laporan_data_pegawai_personal', $data);
    }

    public function getSemuaRiwayat($kodePegawai)
    {
    	$data = array();
    	$getdata = $this->laporan_data_pegawai_model->loadLaporan('','',$kodePegawai);
    	if($getdata){
            $data = $getdata[0];
            
            if($data['TKGB_MASA_KERJA']){
                $intMasaJabatan = intval($data['TKGB_MASA_KERJA']);
                if($intMasaJabatan >= 12){
                    $data['jumlahTahun']  = floor($intMasaJabatan / 12);
                    $data['jumlahBulan'] = $intMasaJabatan % 12;
                }
                else{
                    $data['jumlahTahun'] = 0;
                    $data['jumlahBulan'] = $intMasaJabatan;
                }
                $data['MASA_KERJA_TEXT'] = $data['jumlahTahun'].' Tahun '.$data['jumlahBulan'].' Bulan';
            }
            else{
                $data['MASA_KERJA_TEXT'] = '';
            }
            //TABEL RIWAYAT

            //keluarga pegawai
            $data['riwayatKeluargaPegawai'] = $this->laporan_data_pegawai_model->riwayatKeluargaPegawaiByMpgKode($kodePegawai);
            //riwayat pendidikan
            $data['riwayatPendidikan'] = $this->laporan_data_pegawai_model->riwayatPendidikanByMpgKode($kodePegawai);
            //riwayat pendidikan
            $data['riwayatKetenagakerjaan'] = $this->laporan_data_pegawai_model->riwayatKetenagakerjaanByMpgKode($kodePegawai);  
            //riwayat jabatan fungsional
            $data['riwayatJabatan'] = $this->laporan_data_pegawai_model->jabatanByMpgKode($kodePegawai);
            //riwayat golongan
            $data['riwayatGolongan'] = $this->laporan_data_pegawai_model->riwayatGolonganByMpgKode($kodePegawai);  
            //riwayat SIP SIK
            $data['riwayatSipSIk'] = $this->laporan_data_pegawai_model->riwayatSipSIkByMpgKode($kodePegawai);  
            //riwayat STR
            $data['riwayatStr'] = $this->laporan_data_pegawai_model->riwayatStrByMpgKode($kodePegawai);    
            //riwayat penghargaan
            $data['riwayatPenghargaan'] = $this->laporan_data_pegawai_model->riwayatPenghargaanByMpgKode($kodePegawai); 
            //riwayat penugasan
            $data['riwayatPenugasan'] = $this->laporan_data_pegawai_model->riwayatPenugasanByMpgKode($kodePegawai);
            //riwayat pelatihan
            $data['riwayatPelatihan'] = $this->laporan_data_pegawai_model->riwayatPelatihanByMpgKode($kodePegawai);
            //riwayat penilaian
            $riwayatPenilaian = $this->laporan_data_pegawai_model->riwayatPenilaianByMpgKode($kodePegawai);
            $data['riwayatPenilaian'] = $this->brewingPenilaianKinerja($riwayatPenilaian);
            //riwayat KGB
            $data['riwayatKgb'] = $this->laporan_data_pegawai_model->riwayatKgbByMpgKode($kodePegawai);
            // riwayat perubahan status
            $data['riwayatPerubahanStatus'] = $this->laporan_data_pegawai_model->riwayatPerubahanStatusByMpgKode($kodePegawai);
            //EOL TABEL RIWAYAT
        }
        //echo '<pre>'; var_dump($data); echo '</pre>'; die();
        return $data;
    }

    public function brewingPenilaianKinerja($historyPenilaianKinerja)
    {
        foreach ($historyPenilaianKinerja as $key => $value) {
            $bulanInterval = '';

            if($value['tgl_mulai'] != '' AND $value['tgl_selesai'] != ''){
                $tgl_mulai = explode('-', $value['tgl_mulai']);
                $tgl_selesai = explode('-', $value['tgl_selesai']);

                $tgl_mulai_rev = $tgl_mulai[2].'-'.$tgl_mulai[1].'-'.$tgl_mulai[0];
                $tgl_selesai_rev = $tgl_selesai[2].'-'.$tgl_selesai[1].'-'.$tgl_selesai[0];

                $start = strtotime($tgl_mulai_rev);
                $end = strtotime($tgl_selesai_rev);
                $datediff = $start - $end;

                $numberOfDay = round($datediff / (60 * 60 * 24));

                // if($numberOfDay <= 31){
                //  $substr = substr($tgl_mulai[1], 0, 1);
                //  if($substr == '0'){
                //      $bulanInterval = substr($tgl_mulai[1], 1, 1);
                //  }
                //  else{
                //      $bulanInterval = $tgl_mulai[1]  
                //  }
                //  $tahunInterval = $tgl_mulai[2];
                //  $historyPenilaianKinerja[$key]['interval'] = $bulanInterval;
                //  $historyPenilaianKinerja[$key]['tahunInterval'] = $tahunInterval;
                // }
                // elseif ($numberOfDay <= 31) {
                    
                // }
                
                if($value['jenis_waktu_penilaian_kinerja'] == '1'){
                    $substr = substr($tgl_mulai[1], 0, 1);
                    if($substr == '0'){
                        $bulanInterval = substr($tgl_mulai[1], 1, 1);
                    }
                    else{
                        $bulanInterval = $tgl_mulai[1]; 
                    }
                    $tahunInterval = $tgl_mulai[2];
                    $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja'] = $bulanInterval;
                    $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_tahun'] = $tahunInterval;

                    $arrBulan = array(
                        '1'=> 'Januari',
                        '2'=> 'Februari',
                        '3'=> 'Maret',
                        '4'=> 'April',
                        '5'=> 'Mei',
                        '6'=> 'Juni',
                        '7'=> 'Juli',
                        '8'=> 'Agustus',
                        '9'=> 'September',
                        '10'=> 'Oktober',
                        '11'=> 'November',
                        '12'=> 'Desember',
                    );

                    $bulanIntervalText = $arrBulan[$bulanInterval];
                    $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_text'] = $bulanIntervalText.' ('.$tahunInterval.')';
                }
                elseif($value['jenis_waktu_penilaian_kinerja'] == '2'){
                    $substr = substr($tgl_mulai[1], 0, 1);
                    if($substr == '0'){
                        $bulan = substr($tgl_mulai[1], 1, 1);
                    }
                    else{
                        $bulan = $tgl_mulai[1]; 
                    }

                    if($bulan == '1'){
                        $bulanInterval = 'triwulan1';
                    }
                    elseif ($bulan == '4') {
                        $bulanInterval = 'triwulan2';
                    }
                    elseif ($bulan == '7') {
                        $bulanInterval = 'triwulan3';
                    }
                    elseif ($bulan == '10') {
                        $bulanInterval = 'triwulan4';
                    }



                    if($bulanInterval != ''){
                        $tahunInterval = $tgl_mulai[2];
                        $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja'] = $bulanInterval;
                        $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_tahun'] = $tahunInterval;

                        $arrBulan = array(
                            'triwulan1' => 'Triwulan 1',
                            'triwulan2' => 'Triwulan 2',
                            'triwulan3' => 'Triwulan 3',
                            'triwulan4' => 'Triwulan 4',
                        );
                        $bulanIntervalText = $arrBulan[$bulanInterval];
                        $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_text'] = $bulanIntervalText.' ('.$tahunInterval.')';
                    }
                    else{
                        $response = array(
                            'status' => FALSE,
                            'msg' => 'Tanggal mulai penilaian terdapat ketidaktepatan karena tidak sesuai interval triwulan. Mohon hubungi administrator untuk penulusuran kesalahan lebih lanjut.',
                            'data' => array()
                        );
                        break;
                    }
                }
                elseif($value['jenis_waktu_penilaian_kinerja'] == '3'){
                    $substr = substr($tgl_mulai[1], 0, 1);
                    if($substr == '0'){
                        $bulan = substr($tgl_mulai[1], 1, 1);
                    }
                    else{
                        $bulan = $tgl_mulai[1]; 
                    }

                    if($bulan == '1'){
                        $bulanInterval = 'semester1';
                    }
                    elseif ($bulan == '7') {
                        $bulanInterval = 'semester2';
                    }

                    if($bulanInterval != ''){
                        $tahunInterval = $tgl_mulai[2];
                        $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja'] = $bulanInterval;
                        $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_tahun'] = $tahunInterval;

                        $arrBulan = array(
                            'semester1' => 'Semester 1',
                            'semester2' => 'Semester 2',
                        );
                        $bulanIntervalText = $arrBulan[$bulanInterval];
                        $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_text'] = $bulanIntervalText.' ('.$tahunInterval.')';
                    }
                    else{
                            $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja'] = '-';
                            $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_tahun'] = '-';
                            $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_text'] = '-';
                    }
                }
                elseif ($value['jenis_waktu_penilaian_kinerja'] == '4') {
                    $tahunInterval = $tgl_mulai[2];
                    $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja'] = 'tahunan';
                    $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_tahun'] = $tahunInterval;
                    $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_text'] = 'Tahunan ('.$tahunInterval.')';
                }

            }
            else{
                $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja'] = '-';
                $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_tahun'] = '-';
                $historyPenilaianKinerja[$key]['interval_waktu_penilaian_kinerja_text'] = '-';
            }
        }
        return $historyPenilaianKinerja;
    }
    public function getDefaultRemunTercentang()
    {
    	$response = array('is_default_remun_tercentang'=>TRUE);
    	$kode_pegawai = $this->input->post('kodePegawai');
    	$kode_lain_status = $this->trans_penugasan_pegawai_model->getDefaultRemunTercentang($kode_pegawai);
    	if($kode_lain_status){
    		if($kode_lain_status == '0' OR $kode_lain_status == '98'){ //outsourching atau pkwt
    			$response['is_default_remun_tercentang'] = FALSE;
    		}
    		else{
    			$response['is_default_remun_tercentang'] = TRUE;	
    		}
    	}

    	echo json_encode($response);
    }
	public function loadDataHasilPemeriksaanLuarPegawai($fromLocal = false)
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Tidak Ada Data Pemeriksaan Luar Pegawai',
			'data' => array()
		);
		$kode_pegawai = $this->input->post('kodePegawai');
		$id = $this->input->post('id');
		$historyHasilPemeriksaanLuarPegawai = $this->trans_penugasan_pegawai_model->getDataHasilPemeriksaanLuarPegawai($kode_pegawai, $id);
		if(!empty($historyHasilPemeriksaanLuarPegawai)){
			$response = array(
				'status' => TRUE,
				'msg' => 'Berhasil Ambil Data',
				'data' => $historyHasilPemeriksaanLuarPegawai
			);
		}
		if($fromLocal){
			return $response;
		}
		else{
			echo json_encode($response);
		}
	}

	public function simpanDataHasilPemeriksaanLuarPegawai()
	{
		$idTransHasilPemeriksaanLuarPegawai = $this->input->post('idTransHasilPemeriksaanLuarPegawai');
		$tglPeriksa = $this->input->post('tglPeriksa');
		$poliPeriksa = $this->input->post('poliPeriksa');
		$keteranganPeriksa = $this->input->post('keteranganPeriksa');
		$fileHasilPeriksa = $this->input->post('fileHasilPeriksa')?$this->input->post('fileHasilPeriksa'):'';
		$kodePegawai = $this->input->post('kodePegawai');
		$nipPegawai = $this->input->post('nipPegawai')?$this->input->post('nipPegawai'):'0';
		$mu_id = $this->input->post('mu_id')?$this->input->post('mu_id'):$this->user;

		$response = array(
			'status' => FALSE,
			'msg' => 'Terjadi kesalahan. Anda dapat mengulangi proses',
			'data' => array()
		);

		if(!empty($kodePegawai)){
			if(!empty($_FILES['fileHasilPeriksa']['tmp_name'])){
				$dataServer = getSettingFileSharingServer('upload_hasil_pemeriksaan_luar_pegawai');

				if ($dataServer) {
					$file = $_FILES['fileHasilPeriksa'];
					$fileName = $_FILES['fileHasilPeriksa']['name'];
					$allowed = $this->allowedFileTypes($fileName);
					if(!$allowed['status']) {
						$response['msg'] = $allowed['msg'];
						
						echo json_encode($response);
						return FALSE;
					}
					$tmpFile = $file['tmp_name'];
					$ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
					$fileName = $nipPegawai.'_'.time().'_'.rand(0,10).'.'.$ext;

					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$fileHasilPeriksa = $fileName;
					} else {
						$response['msg'] = 'File Hasil Periksa Gagal Terupload Dengan Pesan : '.$putFile['message'];
						echo json_encode($response);
						return FALSE;
					}
				} else {
					$response['msg'] = 'File Hasil Periksa Gagal Terupload Dengan Pesan : Pengaturan FTP tidak ditemukan.';
					echo json_encode($response);
					return FALSE;
				}
			}

			$data_simpan['idTransHasilPemeriksaanLuarPegawai'] = $idTransHasilPemeriksaanLuarPegawai;
			$data_simpan['tglPeriksa'] = $tglPeriksa;
			$data_simpan['poliPeriksa'] = $poliPeriksa;
			$data_simpan['keteranganPeriksa'] = $keteranganPeriksa;
			$data_simpan['fileHasilPeriksa'] = $fileHasilPeriksa;
			$data_simpan['kodePegawai'] = $kodePegawai;
			$data_simpan['nipPegawai'] = $nipPegawai;
			$data_simpan['mu_id'] = $mu_id;
			$simpan = $this->trans_penugasan_pegawai_model->simpanDataHasilPemeriksaanLuarPegawai($data_simpan);
			
			if($simpan){
				$dataHasilPemeriksaanLuarPegawai = $this->loadDataHasilPemeriksaanLuarPegawai(TRUE);
				$response = array(
					'status' => TRUE,
					'msg' => 'Berhasil Simpan.',
					'data' => $dataHasilPemeriksaanLuarPegawai
				);
				echo json_encode($response);
				return FALSE;
			}
			else{
				$response = array(
					'status' => FALSE,
					'msg' => 'Terjadi kesalahan saat proses menyimpan. Anda dapat mengulangi proses simpan',
					'data' => array()
				);
				echo json_encode($response);
				return FALSE;
			}
		}
		else{
			$response['msg'] = 'Pegawai tidak ditemukan. Mohon muat ulang halaman.';
			echo json_encode($response);
			return FALSE;
		}
	}
	public function allowedFileTypes($fileName)
	{
		$response = array(
		'status' => TRUE,
		'msg' => ''
	    );
	    
	    $allowedFileExt = array('gif', 'png', 'jpg', 'jpeg', 'pdf');
	    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
	    if(!in_array($ext, $allowedFileExt) ) {
		$response['status'] = FALSE;
		$response['msg'] = 'File harus berupa gambar atau pdf';
	    }
	    
	    return $response;
	}
	public function viewFilePemeriksaanLuarPegawai() {
		$get = $this->input->get();
		$id = $get['id'];
		$kodePegawai = $get['kodePegawai'];
		$_POST['id'] = $id;
		$_POST['kodePegawai'] = $kodePegawai;

		if ($id) {
			$hasilPemeriksaan = $this->loadDataHasilPemeriksaanLuarPegawai(TRUE);
			$namaFile = '';
			if(!empty($hasilPemeriksaan['data'])){
				$namaFile = $hasilPemeriksaan['data']['fileHasilPeriksa'];
			}
			$fileType = strtolower(substr(strrchr($namaFile, "."), 1));
			if ($namaFile) {
				if ($namaFile) {
						$mediaType = $this->getMediaType($namaFile);
						$response['mediaType'] = $mediaType;
						$content = @getContentFileServer('upload_hasil_pemeriksaan_luar_pegawai', $namaFile, 'Content-Type: '. $mediaType);
						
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
				echo 'File tidak ditemukan.';
			}
		} else {
			echo 'Parameter tidak valid.';
		}
	}

	public function previewFileTelaah()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['id_telaah'])) {
			$data = $this->trans_input_telaah_pemeriksaan_pegawai_model->getTelaahById($post['id_telaah']);
			
			if ($data) {
				$row = $data;
				$namaFile = $row['TTKPP_FILE_TELAAH'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_telaah_pemeriksaan_pegawai_test', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}

	public function loadDataHistoryPenugasanDalamRs($fromLocal = false) {
		$response = array(
			'status' => FALSE,
			'dataHistoryPenugasanDalamRs' => array(),
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		if (!empty($post['kodePegawai'])) {
			$historyPenugasanDalamRs = $this->trans_penugasan_pegawai_model->getDataHistoryPenugasanDalamRs($post['kodePegawai']);
			if ($historyPenugasanDalamRs) {
				$response['status'] = TRUE;
				$response['dataHistoryPenugasanDalamRs'] = $historyPenugasanDalamRs;
				$response['msg'] = '';
			} else {
				$response['msg'] = 'Tidak ditemukan data History Penugasan Dalam RS.';
			}
		}
		if($fromLocal){
			return $response;
		} else{	
			echo json_encode($response);
		}
	}

	public function simpanDataPenugasanDalamRs() {
		$post = $this->input->post();
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		if (!empty($post['hiddenKodePegawaiPenugasanDalamRs'])) {
			if (!empty($post['jenisJabatanPenugasanDalamRs']) AND !empty($post['namaJabatanPenugasanDalamRs']) AND !empty($post['noSkPenugasanDalamRs']) AND !empty($post['tanggalSkPenugasanDalamRs'])) {
				$dataServer = getSettingFileSharingServer('upload_sk_penugasan_dalam_rs');
				if (strtoupper(ENVIRONMENT) != 'PRODUCTION') {
					$dataServer = getSettingFileSharingServer('upload_sk_penugasan_dalam_rs');
				}
				$file = $_FILES['fileSkPenugasanDalamRs'];
				$tmpFile = $file['tmp_name'];
				$putFile = array();
				if ($tmpFile) {
					$no_time = round(microtime(TRUE));
					$fileType = strtolower(substr(strrchr($file['name'], "."), 1));
					$fileName = $post['hiddenKodePegawaiPenugasanDalamRs'] . '_' . $no_time . '.' . $fileType;
					$post['fileName'] = $fileName;
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);
				}
				$simpan = $this->trans_penugasan_pegawai_model->simpanDataPenugasanDalamRs($post);
				if ($simpan) {
					$response['status'] = TRUE;
					$response['msg'] = 'Telaah berhasil disimpan.';
				} else {
			        if ($putFile['status']) {
						$response['msg'] = 'Proses simpan database gagal.';
			        } else {
			            $response['msg'] = $putFile['message'];
			        }
				}
			} else {
				$response['msg'] = 'Jenis Jabatan, Nama Jabatan, No. SK & Tanggal SK harus diisi.';
			}
		}
		echo json_encode($response);
	}

	public function viewSkPenugasanDalamRs() {
		$get = $this->input->get();
		$id = $get['id'];
		if ($id) {
			$namaFile = $this->trans_penugasan_pegawai_model->getNamaFileSkPenugasanDalamRs($id);
			if ($namaFile) {
				$fileType = strtolower(substr(strrchr($namaFile, "."), 1));
				$dataServer = getSettingFileSharingServer('upload_sk_penugasan_dalam_rs');
				if (strtoupper(ENVIRONMENT) != 'PRODUCTION') {
					$dataServer = getSettingFileSharingServer('upload_sk_penugasan_dalam_rs');
				}
				$url = "ftp://" . $dataServer['SFSSERV_USERNAME'] . ":" . $dataServer['SFSSERV_PASSWORD'] . "@" . $dataServer['SFSSERV_LOKASI_SERVER'] . "/" . $dataServer['SFSSERV_FOLDER'] . "/";
				$url .= $namaFile;
			    $content = file_get_contents($url);
			    if ($content) {
			    	if ($fileType == 'pdf') {
					    header('Content-Type: application/pdf');
			    	} else if ($fileType == 'png') {
					    header('Content-Type: image/png');
			    	} else if ($fileType == 'jpg' OR $fileType == 'jpeg') {
					    header('Content-Type: image/jpeg');
			    	} else if ($fileType == 'gif' ) {
					    header('Content-Type: image/gif');
			    	}
				    header('Content-Length: ' . strlen($content));
			    	header('Content-Disposition: inline; filename="sk_penugasan_dalam_rs.' . $fileType . '"');
				    header('Cache-Control: private, max-age=0, must-revalidate');
				    header('Pragma: public');
				    ini_set('zlib.output_compression','0');
				    die($content);
			    } else {
					echo 'File tidak ditemukan.';
			    }
			} else {
				echo 'File tidak ditemukan.';
			}
		} else {
			echo 'Parameter tidak valid.';
		}
	}

	public function getNamaFileSkPenugasanDalamRs() {
		$response = array(
			'status' => FALSE,
			'namaFile' => '',
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		if (!empty($post['idPenugasan']) AND !empty($post['kodePegawai'])) {
			$namaFile = $this->trans_penugasan_pegawai_model->getNamaFileSkPenugasanDalamRs($post['idPenugasan'], $post['kodePegawai']);
			if ($namaFile) {
				$response['status'] = TRUE;
				$response['namaFile'] = $namaFile;
				$response['msg'] = '';
			} else {
				$response['msg'] = 'File tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}
	public function viewFileTelaah()
	{
		$id_telaah = $this->input->post("id_telaah");
		$data_file_telaah = $this->trans_penugasan_pegawai_model->getDataFileTelaah($id_telaah);

    	if($data_file_telaah){
				$mediaType = $this->getMediaType($data_file_telaah['FILE_TELAAH']);
				$content = @getContentFileServer($data_file_telaah['NAMA_SERVER_FILE'], $data_file_telaah['file_telaah'], 'Content-Type: '. $mediaType);

				if(!$content) {
					echo 'File tidak ditemukan.';
				}
		}
		if(!$data_file_telaah){
			echo 'Belum ada file';
		}

	}

	function loadHistoryPenonaktifanPegawai(){
		$kode_pegawai = $this->input->post("kodePegawai");

		$penonaktifan = $this->trans_penugasan_pegawai_model->loadHistoryPenonaktifanPegawai($kode_pegawai);

		$response['data'] = $penonaktifan;
		echo json_encode($response);
	}

	public function previewFileSuratPenonaktifanPegawai()
	{
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.',
			'mediaType' => '',
			'src' => '',
		);
		$post = $this->input->get();

		if (!empty($post['HISTORY_KODE'])) {
			$data = $this->trans_penugasan_pegawai_model->getFileSuratPenonaktifanPegawai($post['HISTORY_KODE']);
			if ($data) {
				$namaFile = $data['FILE_SURAT'];

				if ($namaFile) {
					$mediaType = $this->getMediaType($namaFile);
					$response['mediaType'] = $mediaType;
					$content = @getContentFileServer('upload_surat_penonaktifan', $namaFile, 'Content-Type: '. $mediaType);
					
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
		}
	}

	public function loadDataHistoryPenilaianAkhlakPegawai($fromLocal = false){
		$return = array(
			'data' => array()
		);
		$kodePegawai = $this->input->post('kodePegawai');
		if ($kodePegawai) {
			$this->load->model("sdm/trans_penilaian_akhlak_peg_model");
			$param_get = array(
				'kode_pegawai'=>$kodePegawai
			);
			$return['data'] = $this->trans_penilaian_akhlak_peg_model->getRtlPerPegawaiByKodePegawai($param_get);
		}
		if($fromLocal){
			return $return;
		}
		else{
			echo json_encode($return);
		}
	}

	function simpanRtlSdmPenilaianAkhlakPegawai(){
		$rtl_sdm_penilaian_akhlak_pegawai = $this->input->post("rtl_sdm_penilaian_akhlak_pegawai");
		$kodePegawai = $this->input->post("kodePegawai");
		$id_penilaian_akhlak_pegawai = $this->input->post("id_penilaian_akhlak_pegawai");

		$this->load->model("sdm/trans_penilaian_akhlak_peg_model");

		$param = array(
			'rtl'=>$rtl_sdm_penilaian_akhlak_pegawai,
			'kode_pegawai'=> $kodePegawai,
			'id_penilaian_akhlak_pegawai'=> $id_penilaian_akhlak_pegawai
		);
		$simpan = $this->trans_penilaian_akhlak_peg_model->simpanRtlSdmPenilaianAkhlakPegawai($param);

		if($simpan){
			$response = array(
				'status'=>TRUE,
				'msg'=>'',
				'data'=>$this->loadDataHistoryPenilaianAkhlakPegawai(TRUE)
			);
		}else{
			$response = array(
				'status'=>FALSE,
				'msg'=>'GAGAL SIMPAN. MOHON MUAT ULANG HALAMAN DAN COBA KEMBALI',
				'data'=>array()
			);
		}

		echo json_encode($response);
	}
	function dropdownSatkerTree(){
		$this->load->model('administrasi/instalasi_model');
		$list_ins = $this->instalasi_model->getAllSatkerTree();
		$response = array('data'=>$list_ins);
		echo json_encode($response);
	}
}

/*
 * End of file trans_penugasan_pegawai.php
 * Location: /application/modules/sdm/controllers
 */ 


