<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Mst_rs extends MY_Controller
{
	public function __construct(){
		parent::__construct();
		$this->menu['top_menu'] = TRUE;
		$this->load->helper( array('all_registrasi') );
		$this->load->model('master/mst_profile_rs');
	}

	public function index2(){
		$this->menu['active'] = 3;
		$data = array();
        $this->render('master/view_konfigurasi', $data, $this->menu);
	}

	public function index(){
		$this->menu['active'] = 3;

		$rs = $this->mst_profile_rs->getProfileRs();

		$kodeJenisRS = $this->mst_profile_rs->getKodeJenisRs();
		$klasifikasiRs = $this->mst_profile_rs->getKlasifikasiRs();

		if( $rs->ref_kelurahan_rkl_kode ){
			$obj = $this->mst_profile_rs->getKelurahanByKode($rs->ref_kelurahan_rkl_kode);
			$namaKelurahan = $obj->rkl_nama;
			$kodeKecamatan = $obj->ref_kecamatan_rkc_kode;
		}else{
			$namaKelurahan = '';
			$kodeKecamatan = '';
		}

		$dataKota = array();
		$dbkota = $this->mst_profile_rs->getKota();
		foreach($dbkota->result() as $kota){
			$dataKota[] = array("id" => $kota->rko_kode, "label" => $kota->rko_nama, "id_propinsi" => $kota->ref_propinsi_rpr_kode);
		}


		$data = array();
		$data['rs'] = $rs;
		$data['propinsi'] = $this->mst_profile_rs->getPropinsi();
		$data['dataKota'] = $dataKota;
		$data['kodeJenisRS'] = $kodeJenisRS;
		$data['klasifikasiRs'] = $klasifikasiRs;
		$data['nmKel'] = $namaKelurahan;
		$data['selectedKecamatan'] = $kodeKecamatan;
        $this->render('master/view_mst_rs', $data, $this->menu);
	}

	public function save()
	{
		$profileRs = $this->mst_profile_rs->getProfileRs();
		$response = array(
			'status' => 0,
			'msg' => 'Permintaan tidak valid'
		);
		if( $_POST )
		{
			$tglSkRs = trim($this->input->post('inputTglSKRs', TRUE));

			$var = array();
			$var['mrs_kode'] = ($this->input->post('inputKodeRumahSakit', TRUE) !== '') ? $this->input->post('inputKodeRumahSakit', TRUE) : NULL;
			$var['mrs_nama'] = ($this->input->post('inputNamaRumahSakit', TRUE) !== '') ? $this->input->post('inputNamaRumahSakit', TRUE) : NULL;
			$var['mrs_alamat'] = ($this->input->post('inputAlamatRumahSakit', TRUE) !== '') ? $this->input->post('inputAlamatRumahSakit', TRUE) : NULL;
			$var['mrs_telp1'] = ($this->input->post('inputNoTelp1', TRUE) !== '') ? $this->input->post('inputNoTelp1', TRUE) : NULL;
			$var['mrs_telp2'] = ($this->input->post('inputNoTelp2', TRUE) !== '') ? $this->input->post('inputNoTelp2', TRUE) : NULL;
			$var['mrs_fax1'] = ($this->input->post('inputFax1', TRUE) !== '') ? $this->input->post('inputFax1', TRUE) : NULL;
			$var['mrs_fax2'] = ($this->input->post('inputFax2', TRUE) !== '') ? $this->input->post('inputFax2', TRUE) : NULL;
			$var['mrs_email'] = ($this->input->post('inputEmail', TRUE) !== '') ? $this->input->post('inputEmail', TRUE) : NULL;
			$var['mrs_website'] = ($this->input->post('inputWebsite', TRUE) !== '') ? $this->input->post('inputWebsite', TRUE) : NULL;
			$var['mrs_sk_rs'] = ($this->input->post('inputSKRs', TRUE) !== '') ? $this->input->post('inputSKRs', TRUE) : NULL;
			$var['mrs_nama_direktur'] = ($this->input->post('inputNamaDirektur', TRUE) !== '') ? $this->input->post('inputNamaDirektur', TRUE) : NULL;
			$var['ref_jenis_rs_rjrs_kode'] = ($this->input->post('inputKodeJenisRS', TRUE) !== '') ? $this->input->post('inputKodeJenisRS', TRUE) : NULL;
			$var['ref_kelas_rs_rkrs_kode'] = ($this->input->post('inputKodeKelasRS', TRUE) !== '') ? $this->input->post('inputKodeKelasRS', TRUE) : NULL;
			$var['mrs_isaktif'] = ($this->input->post('inputStatusAktif', TRUE) !== '') ? $this->input->post('inputStatusAktif', TRUE) : NULL;
			$var['mrs_kota'] = ($this->input->post('inputKotaRumahSakit', TRUE) !== '') ? $this->input->post('inputKotaRumahSakit', TRUE) : NULL;
			$var['mrs_kota_lain'] = ($this->input->post('inputKotaLainRumahSakit', TRUE) !== '') ? $this->input->post('inputKotaLainRumahSakit', TRUE) : NULL;
			$var['ref_propinsi_rpr_kode'] = ($this->input->post('inputPropinsi', TRUE) !== '') ? $this->input->post('inputPropinsi', TRUE) : NULL;
			$var['ref_kotakab_rko_kode'] = ($this->input->post('inputKota', TRUE) !== '') ? $this->input->post('inputKota', TRUE) : NULL;
			$var['ref_kelurahan_rkl_kode'] = ($this->input->post('inputKelurahanRumahSakit', TRUE) !== '') ? $this->input->post('inputKelurahanRumahSakit', TRUE) : NULL;
			$var['mrs_userupdate'] = $this->session->userdata('userid') ? $this->session->userdata('userid') : NULL;
			$var['mrs_lastupdate'] = 'CURRENT_TIMESTAMP';

			if ($tglSkRs !== '') {
				$var['mrs_tgl_skrs'] = "TO_TIMESTAMP('" . $tglSkRs . "', 'DD-MM-YYYY')";
			} else {
				$var['mrs_tgl_skrs'] = NULL;
			}

			if ($var['mrs_kode'] === NULL || $var['mrs_nama'] === NULL || $var['mrs_alamat'] === NULL) {
				$response['msg'] = 'Kode, nama, dan alamat rumah sakit wajib diisi';
				echo json_encode($response);
				exit();
			}

			$newname = $profileRs->mrs_file_logo;
			if( isset($_FILES['inputLogoRumahSakit']) && !empty($_FILES['inputLogoRumahSakit']['name']) )
			{

				$allowed_extension = array('png','jpg','jpeg');
				$tmpname = $_FILES['inputLogoRumahSakit']['tmp_name'];

				$fileinfo = pathinfo($_FILES['inputLogoRumahSakit']['name']);
				$extension = strtolower($fileinfo['extension']);
				$newname = "logo_rs_" . date('YmdHis') . ".".$extension;
				if( in_array($extension,$allowed_extension) )
				{

					if( $profileRs->mrs_file_logo && file_exists("assets/img/{$profileRs->mrs_file_logo}") )
					{
						try{
							unlink("assets/img/{$profileRs->mrs_file_logo}");
						}catch( Exception $e){
							$response['status'] = 0;
							$response['msg'] = 'Gagal hapus gambar';
							echo json_encode($response);
							exit();
						}
					}

					if( move_uploaded_file($tmpname, "assets/img/$newname") )
					{
						$newfile = true;
						$var['mrs_file_logo'] = $newname;
					}
				}else{
					$response['status'] = 0;
					$response['msg'] = 'Ekstensi gambar yg diizinkan adalah JPG,PNG dan JPEG';
					echo json_encode($response);
					exit();
				}
			}
			$save = $this->mst_profile_rs->updateProfileRumahSakit($var);
			if( $save ){
				$response['status'] = 1;
				$response['msg'] = 'Data berhasil disimpan';
				$response['logo'] = base_url().'assets/img/'.$newname.'?'.rand(1000,9999999);
			}else{
				$response['status'] = 0;
				$response['msg'] = 'Data gagal disimpan';
			}

		}
		echo json_encode($response);
		exit();
	}

	public function suggest_kelurahan()
	{
		if( isset($_POST['name']) && !empty($_POST['name']) )
		{
			$data = $this->mst_profile_rs->getSuggestKelurahan( strtolower($_POST['name']) );

	        if( $data->num_rows() > 0 )
	        {
	        	foreach($data->result() as $row){
	        		echo '<div class="result_suggest" onclick="javascript:putThisKelId('.$row->RKL_KODE.',\''.$row->RKL_NAMA.'\')">'.$row->RKL_NAMA.'</div>';
	        	}
	        }else{
	        	echo '<div class="result_suggest">Data tidak ditemukan</div>';
	        }
		}
	}

	public function get_kecamatan_by_kota()
	{
		$response = array(
			'status' => false,
			'data' => array(),
			'msg' => ''
		);

		$kodeKota = $this->input->post('kode_kota', TRUE);
		if (!empty($kodeKota)) {
			$data = $this->mst_profile_rs->getKecamatanByKota($kodeKota);
			$response['status'] = true;
			$response['data'] = $data->result_array();
		}

		echo json_encode($response);
		exit();
	}

	public function get_kelurahan_by_kecamatan()
	{
		$response = array(
			'status' => false,
			'data' => array(),
			'msg' => ''
		);

		$kodeKecamatan = $this->input->post('kode_kecamatan', TRUE);
		if (!empty($kodeKecamatan)) {
			$data = $this->mst_profile_rs->getKelurahanByKecamatan($kodeKecamatan);
			$response['status'] = true;
			$response['data'] = $data->result_array();
		}

		echo json_encode($response);
		exit();
	}

	public function get_kota_by_propinsi()
	{
		$response = array(
			'status' => false,
			'data' => array(),
			'msg' => ''
		);

		$kodePropinsi = $this->input->post('kode_propinsi', TRUE);
		if (!empty($kodePropinsi)) {
			$data = $this->mst_profile_rs->getKota($kodePropinsi);
			$response['status'] = true;
			$response['data'] = $data->result_array();
		}

		echo json_encode($response);
		exit();
	}

	public function suggest_pegawai()
	{
		if( isset($_POST['name']) && !empty($_POST['name']) )
		{
			$data = $this->mst_profile_rs->getSuggestPegawai( strtolower($_POST['name']) );

	        if( $data->num_rows() > 0 )
	        {
	        	foreach($data->result() as $row){
	        		echo '<div class="result_suggest_pegawai" onclick="javascript:putThisPegawaiId('.$row->MPG_KODE.',\''.$row->MPG_NAMA.'\')">'.$row->MPG_NAMA.'</div>';
	        	}
	        }else{
	        	echo '<div class="result_suggest_pegawai">Data tidak ditemukan</div>';
	        }
		}
	}
	public function save_akreditasi(){
 		$response = array(
            'status' => false,
            'data' => array(),
            'msg' => ''
        );
        $dataResult =$this->mst_profile_rs->saveAkreditasiRS($this->input->post());
        $response['data']= $dataResult;
        $response['param'] = $this->input->post();
        if($dataResult){
        	$response['status']= true;
        }
        echo json_encode($response);
	}
	public function save_skRuang(){
		$response = array(
            'status' => false,
            'data' =>  array(),
            'msg' => ''
        );
        $dataResult = $this->mst_profile_rs->saveSKRuanganRS($this->input->post());
        $response['data']= $dataResult;
        $response['param'] = $this->input->post();
        if($dataResult){
        	$response['data']['sk'] =$this->mst_profile_rs->getSKTempatTidurRS();   
        	$response['status']= true;
        }
        echo json_encode($response);

	}
	public function save_tempatTidur(){
		$response = array(
            'status' => false,
            'data' =>  array(),
            'msg' => ''
        );
        $noSk = $_POST['noSK'];
        $dataResult = $this->mst_profile_rs->saveDetRuangTT($this->input->post());
        $response['data']= $dataResult;
        $response['param'] = $this->input->post();
        if($dataResult){
        	$response['status']= true;
        	$response['data']['ruang'] =$this->mst_profile_rs->getTempatTidurRS(array('sk'=>$noSk));
            $response['data']['detRuang'] =$this->mst_profile_rs->getDetailTempatTidurRS(array('sk'=>$noSk));
        }
        echo json_encode($response);

	}
	public function getDataAkreditasi(){
        $response = array(
            'status' => false,
            'data' => array(),
            'msg' => ''
        );
        $dataResult =$this->mst_profile_rs->getAkreditasiRS();
        if ($dataResult !== FALSE){
            $response['status'] = true;
            $response['data'] =$dataResult;
        }
        echo json_encode($response);
	}
	public function getDataSKRuang(){
		 $response = array(
            'status' => false,
            'data' => array(),
            'msg' => ''
        );
		$dataResult =$this->mst_profile_rs->getSKTempatTidurRS();
        if ($dataResult !== FALSE){
        	$response['status'] = true;
           	$response['data']['sk'] =$dataResult;
        }
        echo json_encode($response);
	}
	public function getDataDetailRuang(){
		 $response = array(
            'status' => false,
            'data' => array(),
            'msg' => ''
        );
		$sk = $_POST['sk'];
        $dataResult =$this->mst_profile_rs->getTempatTidurRS(array('sk'=>$sk));
        if ($dataResult !== FALSE){
            $response['status'] = true;
            $response['data']['ruang'] =$dataResult;
            $response['data']['detRuang'] =$this->mst_profile_rs->getDetailTempatTidurRS(array('sk'=>$sk));
        }
        echo json_encode($response);
	}
	public function getDataHistori(){
		$response = array(
			'status' => false,
			'data' => array(),
			'msg' => ''
		);
		$dataResult =$this->mst_profile_rs->getHistoryUbah();
		if ($dataResult !== FALSE){
			$response['status'] = true;
			$response['data'] =$dataResult;
		}
		echo json_encode($response);
	}
	public function getDataDetHistori(){
		$response = array(
			'status' => false,
			'data' => array(),
			'msg' => ''
		);
		if($_POST['id']){
			$id = $_POST['id'];
			$dataResult =$this->mst_profile_rs->getHistoryUbahDetail($id);
			if ($dataResult !== FALSE){
				$response['status'] = true;
				$response['data'] =$dataResult;
			}
		}
		echo json_encode($response);
	}
	public function getMstRuang(){
		$response = array(
			'status' => false,
			'data' => array(),
			'msg' => ''
		);
		$dataResult =$this->mst_profile_rs->getMstRuangRS();
		if ($dataResult !== FALSE){
			$response['status'] = true;
			$response['data'] =$dataResult;
		}
		echo json_encode($response);
	}
	public function getOptionRefJenisKamarKemkes(){
		$option = '';
		$option .= '<option value="0">Pilih jenis kamar</option>';
		$dataResult =$this->mst_profile_rs->getRefJenisKamarKemkes();
		if ($dataResult !== FALSE){
			foreach ($dataResult as $dt) {
			$option .= '<option value="' . $dt->RJKK_KODE . '">' . $dt->RJKK_NAMA . '</option>';
			}
		}
		return $option;
	}
	public function getOptionRefJenisAkreditasi(){
		$option = '';
		$option .= '<option value="0">Pilih jenis akreditasi </option>';
		$dataResult =$this->mst_profile_rs->getRefJenisAkreditasi();
		if ($dataResult !== FALSE){
			foreach ($dataResult as $dt) {
			$option .= '<option value="' . $dt->RJARS_KODE . '">' . $dt->RJARS_NAMA . '</option>';
			}
		}
		return $option;
	}
	public function show_file( $filename, $func_name = 'upload_file_master_akreditasi_rs'  )
    {
        $arrExt = explode(".", $filename);
        $extension = end($arrExt);
        if ($extension == 'pdf') {
            header('Content-Type: application/pdf');
            getFileServer($func_name, $filename);
            exit;
        }else if($extension == 'doc') {
            getContentFileServer($func_name, $filename, 'Content-Type: application/msword');
            exit;
        }else if($extension == 'png') {
            getContentFileServer($func_name, $filename, 'Content-Type: image/png');
            exit;
        }else {
            getContentFileServer($func_name, $filename, 'Content-Type: image/jpg');
            exit;
        }
    }
}
