<?php

/**
 * @author Esa Dwi Suryanta
 * @since 09/06/2016
 */
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class trans_hasil_skrinning extends MY_Controller {

	private $kodeMapping = array();

	public function __construct() {
		parent::__construct();
		$model = array(
			'menu_model',
			'uptd/trans_hasil_skrinning_model',
			'uptd/trans_reg_donor_model'
		);
		$this->load->helper(array('uptd_helper', 'sys_helper'));
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
		$this->kode_mapping = array(
			'title_menu' => 'TRANSAKSI HASIL SKRINING'
		);
	}

	public function index() {
		$this->menu['active'] = 3;
		$data['kodeMapping'] = $this->kode_mapping;
		$data['refSkrinning'] = array();
		$data['dropdown_alat_uptd'] = $this->alat_uptd('1,2');
		$data['namapegawai'] = $this->trans_reg_donor_model->dbGetNamaPegawai();
		$dataResultRefSkrinning = $this->trans_hasil_skrinning_model->loadRefSkrinning();
		if ($dataResultRefSkrinning) {
			$data['refSkrinning'] = $dataResultRefSkrinning->result();
		}
		# n_n
		# 28/11/2024
		# Ganti alasan cekal dengan dropdown
		$data['listAlasanCekal']['permanen'] = $this->trans_hasil_skrinning_model->getDataAlasanCekal(1);
		$data['listAlasanCekal']['non_permanen'] = $this->trans_hasil_skrinning_model->getDataAlasanCekal(0);
		$this->render('view_trans_hasil_skrinning', $data, $this->menu, FALSE);
	}

	public function load_cari_data() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		$userid = $this->session->userdata('userid');
		if(! $userid){
			$result['msg'] = 'Session Anda Habis, silahkan login ulang untuk mendapatkan session baru';
			header('Content-Type: application/json');
			echo json_encode($result);	
			return;
		}
		if ((!empty($_POST['inputCariTglAwalDonor']) && !empty($_POST['inputCariTglAkhirDonor'])) ||
				!empty($_POST['inputCariNoKantongDonor']) || !empty($_POST['inputCariNoFisikKantong']) || !empty($_POST['inputCariNoKartuDonor']) ||
				!empty($_POST['inputCariNamaDonor']) || !empty($_POST['inputCariAlamatDonor'])) {
			$response['valid'] = true;
			$param = array(
				'tglAwalDonor' => $_POST['inputCariTglAwalDonor'],
				'tglAkhirDonor' => $_POST['inputCariTglAkhirDonor'],
				'noKantong' => $_POST['inputCariNoKantongDonor'],
				'noFisikKantong' => $_POST['inputCariNoFisikKantong'],
				'noKartu' => $_POST['inputCariNoKartuDonor'],
				'namaDonor' => $_POST['inputCariNamaDonor'],
				'alamatDonor' => $_POST['inputCariAlamatDonor'],
			);
			$dataResult = $this->trans_hasil_skrinning_model->loadDataPendonor($param);
			if ($dataResult) {
				$response['data'] = $dataResult->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Silahkan memasukkan kriteria pencarian';
		}
		echo json_encode($response);
	}

	function testWa(){
		$noHp = '081279066668';
		$pesanWa = 'Bagaimana kabarnya pak mulia';
		$kirimWa = simetris_wa($noHp, $pesanWa, '', $server_wa = '9', 'boolean', $nama_aplikasi = 'UPTD');
	}

	public function save_data() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => ''
		);

		$userid = $this->session->userdata('userid');
		if(! $userid){
			$result['msg'] = 'Session Anda Habis, silahkan login ulang untuk mendapatkan session baru';
			header('Content-Type: application/json');
			echo json_encode($result);	
			return;
		}
		if (!empty($_POST['inputNoKantong'])) {
			log_message('debug', 'save_data - metodeSkrinningDarah: ' . (isset($_POST['metodeSkrinningDarah']) ? $_POST['metodeSkrinningDarah'] : 'NOT SET'));
			$dataTesDarah = $this->trans_hasil_skrinning_model->loadTesDarahbyMetode($_POST['metodeSkrinningDarah']);
			$skrinningDarahArray = array();
			foreach ($dataTesDarah as $value) {
				array_push($skrinningDarahArray, $value->RSTD_KODE);
			}
			log_message('debug', 'save_data - skrinningDarahArray: ' . json_encode($skrinningDarahArray));
			$response['valid'] = true;
			$dataResult = $this->trans_hasil_skrinning_model->saveData($this->input->post(), $skrinningDarahArray);
			if ($dataResult) {
				$response['sukses'] = $dataResult['sukses'];
				$response['msg'] = $dataResult['msg'];
				// -- Kirim WA dinonaktifkan --
				// if ($dataResult['isKirimWa']) {
				// 	$kirimWa = simetris_wa($noHp, $pesanWa, '', $server_wa = 9, 'data', $nama_aplikasi = 'UPTD');
				// }
			} else {
				$response['msg'] = 'Data gagal disimpan/diubah';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan memasukkan no. kantong';
		}
		echo json_encode($response);
	}

	function hari_indo($Ymd = ''){
		if($Ymd != ''){ /*e.g: 2022-02-28(Year-month-date)*/
			$hari = date('D', strtotime($Ymd));
		}
		else{
			$hari = date ("D");
		}

		switch($hari){
			case 'Sun':
				$hari_ini = "Minggu";
			break;
	 
			case 'Mon':			
				$hari_ini = "Senin";
			break;
	 
			case 'Tue':
				$hari_ini = "Selasa";
			break;
	 
			case 'Wed':
				$hari_ini = "Rabu";
			break;
	 
			case 'Thu':
				$hari_ini = "Kamis";
			break;
	 
			case 'Fri':
				$hari_ini = "Jumat";
			break;
	 
			case 'Sat':
				$hari_ini = "Sabtu";
			break;
			
			default:
				$hari_ini = "-";		
			break;
		}
	 
		return $hari_ini;
	 
	}

	public function load_data_pendonor() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		$userid = $this->session->userdata('userid');
		if(! $userid){
			$result['msg'] = 'Session Anda Habis, silahkan login ulang untuk mendapatkan session baru';
			header('Content-Type: application/json');
			echo json_encode($result);	
			return;
		}
		if (!empty($_POST['noKantong'])) {
			$response['valid'] = true;
			$param = array(
				'noKantong' => $_POST['noKantong'],
				'is_skrinning' => '1',
			);
			$dataResult = $this->trans_hasil_skrinning_model->loadDataPendonor($param);
			if ($dataResult) {
				$response['data'] = $dataResult->result_array();
				$rowData = $dataResult->row();
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function load_hasil_skrinning() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		$userid = $this->session->userdata('userid');
		if(! $userid){
			$result['msg'] = 'Session Anda Habis, silahkan login ulang untuk mendapatkan session baru';
			header('Content-Type: application/json');
			echo json_encode($result);	
			return;
		}
		if ((!empty($_POST['inputListTglAwalSkrinning']) && !empty($_POST['inputListTglAkhirSkrinning'])) ||
				!empty($_POST['inputListNoKantongDonor']) || !empty($_POST['inputListNoKartuDonor']) ||
				!empty($_POST['inputListNamaDonor']) || !empty($_POST['inputListAlamatDonor'])) {
			$response['valid'] = true;
			$param = array(
				'tglAwalSkrinning' => $_POST['inputListTglAwalSkrinning'],
				'tglAkhirSkrinning' => $_POST['inputListTglAkhirSkrinning'],
				'noKantong' => $_POST['inputListNoKantongDonor'],
				'noKartu' => $_POST['inputListNoKartuDonor'],
				'namaDonor' => $_POST['inputListNamaDonor'],
				'alamatDonor' => $_POST['inputListAlamatDonor'],
				'is_skrinning' => '1',
			);
			$dataResult = $this->trans_hasil_skrinning_model->loadListHasilSkrinning($param);
			if ($dataResult) {
				foreach ($dataResult->result() as $value) {
					$cleanKode = str_replace("0","",$value->KODE_REF_SKRINNING);
					$kode = explode(',', $cleanKode);					
					$status_hasil = array('-', '-', '-', '-', '-', '-', '-', '-');
					$status = explode(',', $value->STATUS_HASIL);
					foreach ($kode as $k => $v) {
						$idx = ((int)$v)-1;
						$status_hasil[$idx] = $status[$k];
					}	
					$response['data'][] = array(
						'KODE_LABU' => $value->KODE_LABU,
						'kode_labu' => $value->KODE_LABU,
						'NAMA_PENDONOR' => $value->NAMA_PENDONOR,
						'nama_pendonor' => $value->NAMA_PENDONOR,
						'TGL_LAHIR' => $value->TGL_LAHIR,
						'tgl_lahir' => $value->TGL_LAHIR,
						'TGL_PENERIMAAN' => $value->TGL_PENERIMAAN,
						'tgl_penerimaan' => $value->TGL_PENERIMAAN,
						'TGL_SKRINNING' => $value->TGL_SKRINNING,
						'tgl_skrinning' => $value->TGL_SKRINNING,
						'STATUS_HCV' => $status_hasil[0],
						'status_hcv' => $status_hasil[0],
						'STATUS_HBSAG' => $status_hasil[1],
						'status_hbsag' => $status_hasil[1],
						'STATUS_HIV' => $status_hasil[2],
						'status_hiv' => $status_hasil[2],
						'STATUS_SIFILIS' => $status_hasil[3],
						'status_sifilis' => $status_hasil[3],
						'STATUS_UltrioElite' => $status_hasil[4],
						'status_ultrioelite' => $status_hasil[4],
						'STATUS_dHIV' => $status_hasil[5],
						'status_dhiv' => $status_hasil[5],
						'STATUS_dHBV' => $status_hasil[6],
						'status_dhbv' => $status_hasil[6],
						'STATUS_dHCV' => $status_hasil[7],
						'status_dhcv' => $status_hasil[7],
						'IS_REAKTIF' => $value->IS_REAKTIF,
						'is_reaktif' => $value->IS_REAKTIF,
						'NO_URUT' => $value->NO_URUT,
						'no_urut' => $value->NO_URUT,
						'IS_ULANG' => $value->IS_ULANG,
						'is_ulang' => $value->IS_ULANG,
						'DT_RowClass' => $value->DT_RowClass,
					);
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan memasukkan kriteria pencarian';
		}
		echo json_encode($response);
	}

	public function load_hasil_skrinning_item() {
		$dataAlatUPTD = $this->trans_hasil_skrinning_model->loadAlatUPTD('1,2');
		$dataAlat = !empty($dataAlatUPTD)?$dataAlatUPTD->result_array(): array();

		$response = array(
			'valid' => false,
			'dataAlat' => $dataAlat,
			'data' => array(),
			'msg' => ''
		);
		$userid = $this->session->userdata('userid');
		if(! $userid){
			$result['msg'] = 'Session Anda Habis, silahkan login ulang untuk mendapatkan session baru';
			header('Content-Type: application/json');
			echo json_encode($result);	
			return;
		}

		// echo '<pre>';var_dump($_POST);echo '</pre>';die();
		if (!empty($_POST['noKantong'])) {
			// cek status penerimaan sampel darah di IMLTD
			$statusTerimaSampel = $this->trans_hasil_skrinning_model->cekTerimaSampelImltd($_POST);
			if(!$statusTerimaSampel['valid']) {
				echo json_encode($statusTerimaSampel);
				return FALSE;
			}

			$response['valid'] = true;
			$param = array(
				'KODE_LABU' => $_POST['noKantong'],
			);
			$dataResult = $this->trans_hasil_skrinning_model->loadHasilSkrinningItem($param);
			// echo '<pre>';var_dump($dataResult);echo '</pre>';die();
			if ($dataResult) {
				// Convert array keys to uppercase for JavaScript compatibility
				$uppercaseData = array();
				foreach($dataResult->result_array() as $row) {
					$uppercaseData[] = array_change_key_case($row, CASE_UPPER);
				}
				$response['data'] = $uppercaseData;

				#n_n
				$pencekalan = $this->trans_hasil_skrinning_model->getDataStatusPencekalan( $this->input->post("noKantong") );
				$response['pencekalan'] = $pencekalan->row();

				foreach($uppercaseData as $row) {
					if(!empty($row['RAU_KODE']) && !in_array($row['RAU_KODE'], array_column($dataAlat, 'KODE'))) {
						$dataAlat[] = array(
							'KODE' => $row['RAU_KODE'],
							'NAMA' => $row['RAU_NAMA'],
						);
					}
				}

				$response['dataAlat'] = $dataAlat;
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function load_hist_hasil_skrinning_item() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		$userid = $this->session->userdata('userid');
		if(! $userid){
			$result['msg'] = 'Session Anda Habis, silahkan login ulang untuk mendapatkan session baru';
			header('Content-Type: application/json');
			echo json_encode($result);	
			return;
		}
		if (!empty($_POST['kode_labu'])) {
			$response['valid'] = true;
			$dataResult = $this->trans_hasil_skrinning_model->loadHistHasilSkrinningItem($this->input->post());
			if ($dataResult) {
				$response['data'] = $dataResult->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}
	public function alat_uptd($type){
		$qry =  $this->trans_hasil_skrinning_model->loadAlatUPTD($type);
		return $qry ;
	}
	public function setDefaultVal() {
		$posts = $this->input->post();

		$defaultReagensiaHCV = '';
		if (isset($posts['reagensiaHCVDefault'])) { $defaultReagensiaHCV = $posts['reagensiaHCVDefault'];}
		$defaultTanggalReagensiaHCV = '';
		if (isset($posts['tanggalReagensiaHCVDefault'])) {$defaultTanggalReagensiaHCV = $posts['tanggalReagensiaHCVDefault'];}
		$defaultReagensiaHBsAG = '';
		if (isset($posts['reagensiaHBsAgDefault'])) {$defaultReagensiaHBsAG = $posts['reagensiaHBsAgDefault'];}
		$defaultTanggalReagensiaHBsAG = '';
		if (isset($posts['tanggalReagensiaHBsAgDefault'])) {$defaultTanggalReagensiaHBsAG = $posts['tanggalReagensiaHBsAgDefault'];}
		$defaultReagensiaHIV = '';
		if (isset($posts['reagensiaHIVDefault'])) {$defaultReagensiaHIV = $posts['reagensiaHIVDefault'];}
		$defaultTanggalReagensiaHIV = '';
		if (isset($posts['tanggalReagensiaHIVDefault'])) {$defaultTanggalReagensiaHIV = $posts['tanggalReagensiaHIVDefault'];}
		$defaultReagensiaSIFILIS = '';
		if (isset($posts['reagensiaSIFILISDefault'])) {$defaultReagensiaSIFILIS = $posts['reagensiaSIFILISDefault'];}
		$defaultTanggalReagensiaSIFILIS = '';
		if (isset($posts['tanggalReagensiaSIFILISDefault'])) {$defaultTanggalReagensiaSIFILIS = $posts['tanggalReagensiaSIFILISDefault'];}
		$defaultReagensiaUltrioElite = '';
		if (isset($posts['reagensiaUltrioEliteDefault'])) { $defaultReagensiaUltrioElite = $posts['reagensiaUltrioEliteDefault'];}
		$defaultTanggalReagensiaUltrioElite = '';
		if (isset($posts['tanggalReagensiaUltrioEliteDefault'])) {$defaultTanggalReagensiaUltrioElite = $posts['tanggalReagensiaUltrioEliteDefault'];}
		$defaultReagensiadHIV = '';
		if (isset($posts['reagensiadHIVDefault'])) {$defaultReagensiadHIV = $posts['reagensiadHIVDefault'];}
		$defaultTanggalReagensiadHIV = '';
		if (isset($posts['tanggalReagensiadHIVDefault'])) {$defaultTanggalReagensiadHIV = $posts['tanggalReagensiadHIVDefault'];}
		$defaultReagensiadHBV = '';
		if (isset($posts['reagensiadHBVDefault'])) {$defaultReagensiadHBV = $posts['reagensiadHBVDefault'];}
		$defaultTanggalReagensiadHBV = '';
		if (isset($posts['tanggalReagensiadHBVDefault'])) {$defaultTanggalReagensiadHBV = $posts['tanggalReagensiadHBVDefault'];}
		$defaultReagensiadHCV = '';
		if (isset($posts['reagensiadHCVDefault'])) {$defaultReagensiadHCV = $posts['reagensiadHCVDefault'];}
		$defaultTanggalReagensiadHCV = '';
		if (isset($posts['tanggalReagensiadHCVDefault'])) {$defaultTanggalReagensiadHCV = $posts['tanggalReagensiadHCVDefault'];}
		$defaultDiperiksaOleh = '';
		if (isset($posts['selectDiperiksaOlehPtgs'])) {$defaultDiperiksaOleh = $posts['selectDiperiksaOlehPtgs'];}
		$defaultDicekOleh = '';
		if (isset($posts['selectDiCekOlehPtgs'])) {$defaultDicekOleh = $posts['selectDiCekOlehPtgs'];}
		$sessDef = array(
			'defaultReagensiaHCV' => $defaultReagensiaHCV,
			'defaultTanggalReagensiaHCV' => $defaultTanggalReagensiaHCV,
			'defaultReagensiaHBsAG' => $defaultReagensiaHBsAG,
			'defaultTanggalReagensiaHBsAG' => $defaultTanggalReagensiaHBsAG,
			'defaultReagensiaHIV' => $defaultReagensiaHIV,
			'defaultTanggalReagensiaHIV' => $defaultTanggalReagensiaHIV,
			'defaultReagensiaSIFILIS' => $defaultReagensiaSIFILIS,
			'defaultTanggalReagensiaSIFILIS' => $defaultTanggalReagensiaSIFILIS,
			'defaultReagensiaUltrioElite' => $defaultReagensiaUltrioElite,
			'defaultTanggalReagensiaUltrioElite' => $defaultTanggalReagensiaUltrioElite,
			'defaultReagensiadHIV' => $defaultReagensiadHIV,
			'defaultTanggalReagensiadHIV' => $defaultTanggalReagensiadHIV,
			'defaultReagensiadHBV'=> $defaultReagensiadHBV,
			'defaultTanggalReagensiadHBV'=> $defaultTanggalReagensiadHBV,
			'defaultReagensiadHCV'=>$defaultReagensiadHCV,
			'defaultTanggalReagensiadHCV'=> $defaultTanggalReagensiadHCV,
			'defaultDiperiksaOleh' =>$defaultDiperiksaOleh,
			'defaultDicekOleh'=>$defaultDicekOleh,
		);
		$this->session->set_userdata($sessDef);

		return TRUE;
	}
}
