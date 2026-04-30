<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Mst_rs extends MY_Controller
{
	public function __construct(){
		parent::__construct();
		$this->menu['top_menu'] = TRUE;
		$this->load->helper( array('all_registrasi') );
		$this->load->model('master/mst_profile_rs');
	}

	public function index(){
		$this->menu['active'] = 3;

		$rs = $this->mst_profile_rs->getProfileRs();
		$pegawai = $this->mst_profile_rs->getPegawaiByKode( $rs->MST_PEGAWAI_MPG_KODE );
		$kodeJenisRS = $this->mst_profile_rs->getKodeJenisRs();
		$klasifikasiRs = $this->mst_profile_rs->getKlasifikasiRs();

		if( $rs->REF_KELURAHAN_RKL_KODE ){
			$obj = $this->mst_profile_rs->getKelurahanByKode($rs->REF_KELURAHAN_RKL_KODE);
			$namaKelurahan = $obj->RKL_NAMA;
		}else{
			$namaKelurahan = '';
		}

		$dataKota = array();
		$dbkota = $this->mst_profile_rs->getKota();
		foreach($dbkota->result() as $kota){
			$dataKota[] = array("id" => $kota->RKO_KODE, "label" => $kota->RKO_NAMA, "id_propinsi" => $kota->REF_PROPINSI_RPR_KODE);
		}


		$data = array();
		$data['rs'] = $rs;
		$data['propinsi'] = $this->mst_profile_rs->getPropinsi();
		$data['dataKota'] = $dataKota;
		$data['kodeJenisRS'] = $kodeJenisRS;
		$data['klasifikasiRs'] = $klasifikasiRs;
		$data['pegawai'] = $pegawai;
		$data['nmKel'] = $namaKelurahan;
		$data['jenisKamar']= $this->getOptionRefJenisKamarKemkes();
		$data['jenisAkreditasi']= $this->getOptionRefJenisAkreditasi();
        $this->render('master/mst_rs', $data, $this->menu);
	}

	public function save()
	{
		$profileRs = $this->mst_profile_rs->getProfileRs();
		$response['status'] = 0;
		if( $_POST )
		{
			// $tglSkRs = str_replace("-","/",$_POST['inputTglSKRs']);
			// $tglSkDir = str_replace("-","/",$_POST['inputTglSKPengangkatanDir']);
			$tglSkRs = date('d-m-Y', strtotime($_POST['inputTglSKRs']));
			$tglSkDir = date('d-m-Y', strtotime($_POST['inputTglSKPengangkatanDir']));

			$var = array();
			$var['MRS_KODE']               =  ($_POST['inputKodeRumahSakit'])?$_POST['inputKodeRumahSakit']: NULL;
			$var['MRS_KODE_LAIN']          =  ($_POST['inputKodeLainRumahSakit'])?$_POST['inputKodeLainRumahSakit']: NULL;
			$var['MRS_NAMA']               = ($_POST['inputNamaRumahSakit'])?$_POST['inputNamaRumahSakit']: NULL;
			$var['MRS_ALAMAT']             =
			($_POST['inputAlamatRumahSakit'])?$_POST['inputAlamatRumahSakit']: NULL;
			$var['MRS_KOTA']               = ($_POST['inputKotaRumahSakit'])?$_POST['inputKotaRumahSakit']: NULL;
			$var['REF_KELURAHAN_RKL_KODE'] = ($_POST['inputKelurahanRumahSakit'])?$_POST['inputKelurahanRumahSakit']: NULL;
			$var['MRS_TELP1']              = ($_POST['inputNoTelp1'])?$_POST['inputNoTelp1']: NULL;
			$var['MRS_TELP2']              = ($_POST['inputNoTelp2'])?$_POST['inputNoTelp2']: NULL;
			$var['MRS_FAX1']               = ($_POST['inputFax1'])?$_POST['inputFax1']: NULL;
			$var['MRS_FAX2']               = ($_POST['inputFax2'])?$_POST['inputFax2']: NULL;
			$var['MRS_EMAIL']              = $_POST['inputEmail'];
			$var['MRS_WEBSITE']            = $_POST['inputWebsite'];
			$var['MRS_SK_RS']              = $_POST['inputSKRs'];
			// $var['MRS_TGL_SKRS']           = "TO_DATE('$tglSkRs','dd/mm/yyyy')";
			$var['MRS_TGL_SKRS']           =  $tglSkRs;
			$var['MST_PEGAWAI_MPG_KODE']   = $_POST['inputPegawaiId'];
			$var['MRS_SK_DIR']             = $_POST['inputSKPengangkatanDir'];
			// $var['MRS_TGL_SKDIR']          = "TO_DATE('$tglSkDir','dd/mm/yyyy')";
			$var['MRS_TGL_SKDIR']          =  $tglSkDir;
			$var['REF_JENIS_RS_RJRS_KODE'] = $_POST['inputKodeJenisRS'];
			$var['REF_KELAS_RS_RKRS_KODE'] = $_POST['inputKodeKlasifikasiRS'];
			$var['MRS_JML_SMF']            = $_POST['inputJmlSMF'];
			$var['MRS_JML_INSTALASI']      =  ($_POST['inputJmlInstalasi'])?$_POST['inputJmlInstalasi']: NULL;
			$var['REF_PROPINSI_RPR_KODE']  = $_POST['inputPropinsi'];
			$var['REF_KOTAKAB_RKO_KODE']   = $_POST['inputKota'];
			$var['MRS_SK_MASA_BERLAKU']    = ($_POST['inputSKBerlaku'])?$_POST['inputSKBerlaku']: NULL;
			$var['MRS_SK_SIFAT']           = ($_POST['inputSKSifat'])?$_POST['inputSKSifat']: NULL;
			$var['MRS_SK_OLEH']            = ($_POST['inputSKOleh'])?$_POST['inputSKOleh']: NULL;
			$var['MRS_TELP_HUMAS']         = ($_POST['inputTlpHumas'])?$_POST['inputTlpHumas']: NULL;
			$var['MRS_LUAS_TANAH']  	   	 = ($_POST['inputLuasTanah'])?$_POST['inputLuasTanah']: NULL;
			$var['MRS_LUAS_BANGUNAN']      = ($_POST['inputLuasBangunan'])?$_POST['inputLuasBangunan']: NULL;

			$newname = $profileRs->MRS_FILE_LOGO;
			if( isset($_FILES['inputLogoRumahSakit']) && !empty($_FILES['inputLogoRumahSakit']['name']) )
			{

				$allowed_extension = array('png','jpg','jpeg');
				$tmpname = $_FILES['inputLogoRumahSakit']['tmp_name'];

				$fileinfo = pathinfo($_FILES['inputLogoRumahSakit']['name']);
				$extension = strtolower($fileinfo['extension']);
				$newname = "logo_rs.".$extension;
				if( in_array($extension,$allowed_extension) )
				{

					if( $profileRs->MRS_FILE_LOGO && file_exists("assets/img/{$profileRs->MRS_FILE_LOGO}") )
					{
						try{
							unlink("assets/img/{$profileRs->MRS_FILE_LOGO}");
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
						$var['MRS_FILE_LOGO'] = $newname;
					}
				}else{
					$response['status'] = 0;
					$response['msg'] = 'Ekstensi gambar yg diizinkan adalah JPG,PNG dan JPEG';
					echo json_encode($response);
					exit();
				}
			}
			$rs = $this->mst_profile_rs->getProfileRsForCompare();
			$dataUbah = array_diff_assoc($var, $rs[0]);
			$skubah = array();
			//After Check data
			$var['MRS_TGL_SKRS']           = "TO_DATE('$tglSkRs','dd/mm/yyyy')";
			$var['MRS_TGL_SKDIR']          = "TO_DATE('$tglSkDir','dd/mm/yyyy')";
			if($dataUbah){
				$response['data'] = $var;
				$response['datadb'] = $rs;
				$response['compare'] = $dataUbah;				
				$response['param'] = $_POST;

				
				$skubah['TUMRS_SK_UBAH']        = $_POST['noSKUbah'];
				$skubah['TUMRS_TGL_SK_UBAH']    = ($_POST['tglSKUbah'])?	"TO_DATE('" . $_POST['tglSKUbah']. "', 'DD-MM-YYYY HH24:MI:SS')": NULL;

				$skubah['TUMRS_KET_SK_UBAH']       = $_POST['ketSKUbah'];
				//file sk ubah_data_rs
				$filename = NULL;
				$purename = NULL;
				if(!empty($_FILES['fileSKUbah']['name'])){
						$path  = $_FILES['fileSKUbah']['name'];
						$cleanpath = str_replace(' ', '', $path);
						$ext = pathinfo($cleanpath, PATHINFO_EXTENSION);
						$purename = str_replace( ".".$ext,"",$cleanpath).'_'. date('Ymd');
						$filename =  $purename.'.'.$ext;
				}
				$skubah['TUMRS_FILE_SK_UBAH']        = 	$filename;
				$skubah['purename']        = 	$purename;
			}


			$save = $this->mst_profile_rs->updateProfileRumahSakit($var);
			$response['skubah'] = $skubah;
			if( $save ){
				if($dataUbah){
					$this->mst_profile_rs->addLogTransUbahRS($dataUbah, $skubah,$rs[0] );
				}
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
