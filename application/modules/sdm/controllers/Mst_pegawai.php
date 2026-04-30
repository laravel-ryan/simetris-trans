<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mst_pegawai extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('all_registrasi_helper', 'sdm_helper'));
		$model = array('menu_model', 'sdm/mst_pegawai_model', 'administrasi/master_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');
		$this->menu['active'] = 3;
		$this->render('sdm/view_mst_pegawai', $data, $this->menu, FALSE);
	}

	public function save() {
		$retval = array(
			'save' => '0',
			'msg' => 'Parameter yang dikirim tidak valid'
		);
		if (isset($_POST['aksi'])) {
			$aksi = $_POST['aksi'];
			$dataPegawai = $_POST;
			$dataPegawaiFiles = $_FILES;
			$filefoto = null;
			$fileParaf = null;
			$filePemberkasan = null;
			$flagFilePemberkasan = true;
			$response['msg'] = '';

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

			$nipExist = $this->mst_pegawai_model->nipExist($dataPegawai['nip']);
			if (!$nipExist) {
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

					$create = $this->mst_pegawai_model->create($dataPegawai);

					if ($create) {
						$retval = array(
							'save' => '1',
							'msg' => 'Data pegawai baru, berhasil disimpan.',
							'kodePegawai' => $create
						);
					} else {
						$retval = array(
							'save' => '0',
							'msg' => 'Data pegawai belum disimpan. Gagal saat menyimpan ke database.',
							'kodePegawai' => ''
						);
					}
				}
				else{
					$retval = array(
						'save' => '0',
						'msg' => $response['msg'],
						'kodePegawai' => ''
					);
				}
			} else {
				$retval = array(
					'save' => '0',
					'msg' => 'Data tidak dapat disimpan. NIP bersangkutan sudah ada di database!',
					'kodePegawai' => ''
				);
			}
		}
		echo json_encode($retval);
	}

	public function loadDataPegawai() {
		$statusKepegawaian = $_POST['filterStatusKepegawaian'];

		$pegawai = $this->mst_pegawai_model->getDataPegawai($statusKepegawaian);
		$arrData = $this->arrDataPegawai($pegawai);
		$retval = array(
			'dataPegawai' => $arrData
		);
		echo json_encode($retval);
	}

	function arrDataPegawai($pegawai) {
		$arrData = array();
		if ($pegawai->num_rows() > 0) {
			$result = $pegawai->result();
			foreach ($result as $row) {
				$foto_url = site_url('sdm/mst_pegawai/load_image_by_kode_pegawai/foto') . '/' . $row->MPG_KODE;
				$arrData[] = array(
					'is_pilih' => false,
					'kodePegawai' => $row->MPG_KODE,
					'nip' => $row->MPG_NIP,
					'pinHandKey' => $row->MPG_HANDKEY,
					'nama' => strtoupper($row->MPG_NAMA),
					'nama_kartu' => strtoupper($row->MPG_NAMA_KARTU),
					'tempatLahir' => $row->MPG_TMP_LAHIR,
					'tanggalLahirUmur' => !empty($row->MPG_TGL_LAHIR) ? $row->MPG_TGL_LAHIR . ' / ' . $row->YEAR . ' TH ' : '',
					'ttl' => $row->MPG_TMP_LAHIR.", \n".(!empty($row->MPG_TGL_LAHIR) ? $row->MPG_TGL_LAHIR . ' / ' . $row->YEAR . ' TH ' : ''),
					'alamat' => strtoupper($row->MPG_ALAMAT),
					'unit' => !empty($row->MSU_NAMA) ? strtoupper($row->MSU_NAMA): '',
					'foto_url' => $foto_url,
					'html_foto' => '<img class="imgFoto" src="' . $foto_url . '" alt="" width="100%" height="auto">',
					'download_foto_url' => '<a href="' . $foto_url . '/' . $row->MPG_NIP . '.png"><img class="imgFoto" src="' . $foto_url . '" alt="" width="100%" height="auto"></a>',
					'edit_btn' => '<a class="btn btn-warning btn-circle" href="' . site_url('sdm/ubah_data_pegawai/index') . '/' . $row->MPG_KODE . '" target="_blank" title="Ubah Data"><i class="fa fa-2x fa-edit"></i></a><br><a class="btn btn-info btn-circle btn-refresh-foto" href="#" title="Refresh Foto"><i class="fa fa-2x fa-refresh"></i></a>',
					'has_foto' => !empty($row->MPG_FOTO) ? true : false,
				);
			}
		}

		return $arrData;
	}

	function searchDataPegawai() {
		$retval = array(
			'status' => 0,
			'msg' => '',
			'dataPegawai' => null
		);
		$params = array();
		if (!empty($_POST['filter'])) {
			$filter = $_POST['filter'];
			$nip = $_POST['nip'];
			$nama = $_POST['nama'];
			$handkey = $_POST['handKey'];
			$params['hasfoto'] = $this->input->post('hasfoto', TRUE);
			// if ($hasfoto == 'on') {
			// 	$params['hasfoto'] = true;
			// }
			$units = $this->input->post('satker', TRUE);
			if ($units) {
				$params['units'] = $units;
			}
			$params['withUnit'] = true;

			$pegawai = $this->mst_pegawai_model->searchDataPegawaiByParams($filter, $nip, $nama, $handkey, $params);
			$arrData = $this->arrDataPegawai($pegawai);
			$retval = array(
				'status' => 1,
				'msg' => 'Data pegawai berhasil diload',
				'dataPegawai' => $arrData
			);
			// echo json_encode($retval);
		}
		header('Content-Type: application/json');
		echo json_encode($retval);
	}

	function loadDataPegawaiByKodePegawai() {
		if (!empty($_POST['kodePegawai'])) {
			$kodePegawai = $_POST['kodePegawai'];

			$pegawai = $this->mst_pegawai_model->getDataPegawaiByKodePegawai($kodePegawai);
			$arrData = array();
			if ($pegawai->num_rows() > 0) {
				$row = $pegawai->row();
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
					'emailInstansi' => $row->MPG_EMAIL_INSTANSI,
					'btnResetEmail' => $this->session->userdata('isadmin')==1?'<a class="btn btn-info" href="javascript:void(0)" onclick="PopupCenter(\'/sdm/email_pegawai/x/'.base64_encode(base64_encode($row->MPG_KODE)).'\')">Reset Password Email </a>':'',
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
				);
			}
			echo json_encode($arrData);
		}
	}

	function checkNipExist() {
		$response = array(
			'exist' => false,
			'msg' => 'parameter yang dikirim tidak valid'
		);
		if (!empty($_POST['nip'])) {
			$nip = $_POST['nip'];

			$response['exist'] = $this->mst_pegawai_model->nipExist($nip);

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
					$imageLob = '';
					if($row->MPG_TTD) {
						header("Content-type: image/png");
						$imageLob = $row->MPG_TTD->load();
						// echo imagepng(imagecreatefromstring($imageLob));
					}
					echo $imageLob;
				} else if (strtolower($tipe) == 'paraf') {
					$imageLob = '';
					if($row->MPG_PARAF) {
						header("Content-type: image/png");
						$imageLob = $row->MPG_PARAF->load();
						// echo imagepng(imagecreatefromstring($imageLob));
					}
					echo $imageLob;
				} else if (strtolower($tipe) == 'foto') {
					if ($download_filename) {
						header("Content-type: image/png");
						$imageLob = $row->MPG_FOTO->load();
						echo imagepng(imagecreatefromstring($imageLob));
					} else {
						header("Content-type: image/jpg");
						if ($row->MPG_FOTO) {
							$imageLob = $row->MPG_FOTO->load();
							echo imagejpeg(imagecreatefromstring($imageLob));
						} else {
							echo file_get_contents(base_url('assets/img/no-image-found.jpg'));
						}
					}
				} else {
					echo file_get_contents($default);
				}
			} else {
				echo file_get_contents($default);
			}
		} else {
			echo file_get_contents(base_url('assets/img/no-image-found.jpg'));
		}
	}

	public function list_foto() {
		$this->menu['active'] = 3;
		$data = array();

		$dataUser = $this->master_model->Get_User($this->session->userdata('userid'));
		$data['unitSatkerUser'] = json_encode(explode("#", $dataUser->MST_UNIT_USER));
		$this->render('sdm/view_list_foto_pegawai', $data, $this->menu, FALSE);
	}

	public function download($tipe = 'xlsx') {
		if ($tipe == 'xlsx') {
			$satker = $this->input->post('satker');
			$detil = $this->input->post('detil');
			$filename = 'Data Pegawai('.$satker.').xlsx';
			$header = array();

			$tableheader = array(
				'No',
				'NIP',
				'NAMA PEGAWAI',
				'NAMA KARTU',
				'HANDKEY',
				'TEMPAT LAHIR',
				'TANGGAL LAHIR',
				'ALAMAT',
				'UNIT/SATKER',
				'FOTO',
				'FILE FOTO'
			);
			$detil = json_decode($detil);
			$detilArr = array();
			if ($detil) {
				foreach ($detil as $key => $value) {
					$detilArr[] = array(
						$key+1,
						$value->nip.' ',
						$value->nama,
						$value->nama_kartu,
						$value->pinHandKey,
						$value->tempatLahir,
						$value->tanggalLahirUmur,
						$value->alamat,
						$value->unit,
						($value->has_foto ? 'Ya' : 'Tidak'),
						($value->has_foto ? $value->nip.'.png' : '')
					);
				}
			}
			$this->load->library('xlsx');
			array_unshift($detilArr, $tableheader);
			$data = $detilArr;

			$objWriter = new XLSXWriter();
			$objWriter->writeSheet($data, $filename, $header);
			header('Set-Cookie: fileDownload=true; path=/');
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8'); //mime type
			header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
			header('Cache-Control: max-age=0'); //no cache
			echo $objWriter->writeToString();
		} else {
			# code...
		}
	}

	function base64ToFile($base64ImageDataParaf) {
		// "data:image/png;base64,[the encoded data]";

		list($type, $data) = explode(';', $base64ImageDataParaf);
		list(, $data) = explode(',', $data);
		list(, $ext) = explode('/', $type);

		$data = base64_decode($data);
		$fileName = 'tmpparaf_' . round(microtime(TRUE)) * 1000;
		$fileName .= '.' . $ext;
		$uploadTmpDir = ini_get('upload_tmp_dir');

		$tmpPath = realpath($uploadTmpDir) . DIRECTORY_SEPARATOR . $fileName;

		file_put_contents($tmpPath, $data);
		$content = file_get_contents($tmpPath);
		unlink($tmpPath);

		return $content;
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
			$data = $this->mst_pegawai_model->getFileBerkasPendaftaran($kodePegawai);
			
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

}

/*
 * End of file mst_pegawai.php
 * Location: /application/modules/sdm/controllers
 */