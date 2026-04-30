<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_pemeriksaan_dokter extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('all_registrasi', 'pelayanan_irj', 'uptd','askep_helper'));
		$model = array('uptd/trans_reg_donor_model', 'uptd/trans_pemeriksaan_dokter_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';
		$data['namapegawai'] = $this->trans_reg_donor_model->dbGetNamaPegawai();
		$this->render('uptd/view_trans_pemeriksaan_dokter', $data, $this->menu, FALSE);
	}

	public function simpan() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Data yang dikirim tidak valid!',
		);
		$post = $this->input->post();
		if (!empty($post['hiddenNoKartuDonorPeriksaDarah']) && !empty($post['hiddenTrIdPeriksaDarah']) && !empty($post['aksi'])) {

			if(empty($post['sistole']) || empty($post['diastole'])) {
				$response['msg'] = 'Data tekanan darah (sistole-diastole) belum diisi. Data pemeriksaan darah belum disimpan.';

				echo json_encode($response);
				return FALSE;
			}

			if(!empty($post['cbDokterResiden'])) {
				if(empty($post['dokterResiden'])) {
					$response['msg'] = 'Nama dokter residen harap diisi. Data pemeriksaan darah belum disimpan.';

					echo json_encode($response);
					return FALSE;
				}
			} 

			if(empty($post['dokterPemeriksa'])) {
				$response['msg'] = 'Nama dokter penanggung jawab harap diisi. Data pemeriksaan darah belum disimpan.';

				echo json_encode($response);
				return FALSE;
			}

			$arrParamsGetDataPeriksa = array(
				'trIdPeriksaDarah' => $post['hiddenTrIdPeriksaDarah']
			);

			$dataDonor = $this->trans_pemeriksaan_dokter_model->dbGetDataPendonorPeriksaDarahById($arrParamsGetDataPeriksa);

			if ($dataDonor->num_rows() > 0) {
				$donor = $dataDonor->row();

				// validasi jika belum diisi di pemeriksaan awal, tidak dapat dilanjutkan di transaksi pemeriksaan dokter
				if(empty($donor->golongan_darah_periksa_kode) || empty($donor->rhesus) || empty($donor->golongan_darah_kode) || empty($donor->hb)) {
					$response['msg'] = "Data belum melalui proses pemeriksaan awal.<br>Silakan lengkapi data melalui transaksi pemeriksaan awal lebih dahulu. ";

					echo json_encode($response);
					return FALSE;
				}

				$paramsSimpan = array_merge($post, array('dataDonor' => $dataDonor->row_array()));
				$response = $this->trans_pemeriksaan_dokter_model->dbSimpanPeriksaDarah($paramsSimpan);
				if ($response['status']) {
					// get updated data
					$dataDonor = $this->trans_pemeriksaan_dokter_model->dbGetDataPendonorPeriksaDarahById($arrParamsGetDataPeriksa);
					$response['data'] = $dataDonor->row_array();
				}
			} else {
				$response['msg'] = "Data pendonor tidak ditemukan. Proses simpan tidak dapat dilanjutkan.";
			}
		}

		echo json_encode($response);
	}

	function cariDataKunjunganDonor() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Silakan klik centang pada kolom yang akan digunakan untuk kunci pencarian"
		);

		$post = $this->input->post();

		if (!empty($post['cbCariTglRegDonor']) OR ! empty($post['cbCariNoKartuDonor']) OR ! empty($post['cbCariNamaDonor']) OR ! empty($post['cbCariAlamatDonor']) OR ! empty($post['cbCariTglLahirDonor']) OR ! empty($post['cbCariTglRegDonor'])) {

			if (!empty($post['cariNoKartuDonor']) OR ! empty($post['cariNamaDonor']) OR ! empty($post['cariAlamatDonor']) OR ! empty($post['cariTglLahirDonor']) OR ( !empty($post['tglAwal']) && !empty($post['tglAkhir']))) {


				$data = $this->trans_reg_donor_model->db_get_list_data_donor_by_params($post);

				if ($data->num_rows() > 0) {
					$response['data'] = $data->result_array();
					$response['status'] = TRUE;
					$response['msg'] = '';
				} else {
					$response['msg'] = 'Tidak ditemukan data kunjungan yang cocok dengan kriteria pencarian.';
				}
			} else {
				$response['msg'] = 'Silakan masukkan kata kunci pencarian.';
			}
		}

		echo json_encode($response);
	}

	public function loadDataPendonorPeriksaDarahById() {
		$response = array(
			'status' => FALSE,
			'kunjunganUlang' => FALSE,
			'data' => array(),
			'msg' => "Parameter yang dikirim tidak valid!",
		);
		$post = $this->input->post();

		if (!empty($post['trIdPeriksaDarah'])) {
			$arrParamsPeriksaDarah = array('trIdPeriksaDarah' => $post['trIdPeriksaDarah']);

			$data = $this->trans_pemeriksaan_dokter_model->dbGetDataPendonorPeriksaDarahById($arrParamsPeriksaDarah);

			if ($data->num_rows() > 0) {
				$response['status'] = TRUE;
				$response['kunjunganUlang'] = TRUE;
				$response['data'] = $data->row();
				$response['msg'] = '';
			} else {
				$response['status'] = TRUE;
				$response['kunjunganUlang'] = FALSE;
				$response['msg'] = "Data pendonor tidak ditemukan. Apakah akan meregistrasikan data baru?";
			}
		}

		echo json_encode($response);
	}

	/*public function setDefaultVal() {
		$posts = $this->input->post();

		$defaultKdd = '';
		if (isset($posts['kelompokDonorDarahDefault'])) {
			$defaultKdd = $posts['kelompokDonorDarahDefault'];
		}

		$sessDef = array(
			'defaultKdd' => $defaultKdd,
		);
		$this->session->set_userdata($sessDef);

		return TRUE;
	}*/
	 function loadDataIsianAmnamnesaDonor() {
        $dataval = array();       
        if (!empty($_POST['idRegDonorOnline'])) {
            $dataval = $this->trans_pemeriksaan_dokter_model->getAmnamnesaDonor($_POST['idRegDonorOnline']);
        }
        echo json_encode($dataval);
    }
    public function print_bukti_registrasi($idTransaksi, $IdPendonorOnline, $kertas, $inPageRegistration = false)
	{
		
		$this->load->model( array(
			"uptd/trans_distribusi_model",
			"uptd/trans_aftap_model"
		) );
		$this->load->library('pdf');
		$rs = $this->trans_distribusi_model->loadMstRs();
		$isOnline = false;
		if( $IdPendonorOnline){ $isOnline = true;}
		if( $idTransaksi )
		{
			$proccess = false;
			$arrParamsPeriksaDarah = array('trIdPeriksaDarah' => $idTransaksi);
			
			$dataAftap = $this->trans_aftap_model->dbGetDataPendonorPeriksaDarahById($arrParamsPeriksaDarah);
			$dataAftapArray = $dataAftap->row();
			$dataOnline = array();
			if($dataAftapArray->trIdPendonorOnline){
				$dataOnlineDonor = $this->trans_reg_donor_model->db_get_data_reg_online_donor_by_params(array('trIdPendonorOnline'=>$dataAftapArray->trIdPendonorOnline));
				$dataOnline = $dataOnlineDonor->row();
			}else if($IdPendonorOnline){
				$dataOnlineDonor = $this->trans_reg_donor_model->db_get_data_reg_online_donor_by_params(array('trIdPendonorOnline'=>$IdPendonorOnline));
				$dataOnline = $dataOnlineDonor->row();
			}
			if($dataAftapArray->tglCheckUp){
				$input = $dataAftapArray->tglCheckUp;
				$date = strtotime($input);
				$formatDate = date('Y-m-d', $date);
				$today = date("Y-m-d");
				if ($formatDate == $today) {
					$proccess = true;
				}
			}
			if( $dataOnline){ if($dataOnline->idRegisterOnline){$isOnline = true;}}
			$response = array(
				"is_online" 	=> $isOnline,
				"online" 		=> $dataOnline,
				"process" 		=> true,
				"status" 		=> $proccess,
				"donor" 		=> $dataAftapArray,
				"rs"			=> $rs->row(),
				'pageRegister'	=> boolval($inPageRegistration)
			);
			// echo json_encode($response);
			// exit();
			if($kertas === '80mm'){
				$this->load->view('uptd/view_cetak_pdf_bukti_registrasi_donor_80mm', $response);
			}else {
				$this->load->view('uptd/view_cetak_pdf_bukti_registrasi_donor', $response);
			}
			
		}else if($IdPendonorOnline){
			$dataOnline = array();
			$dataOnlineDonor = $this->trans_reg_donor_model->db_get_data_reg_online_donor_by_params(array('trIdPendonorOnline'=>$IdPendonorOnline));
			$dataOnline = $dataOnlineDonor->row();
			if( $dataOnline){ if($dataOnline->idRegisterOnline){$isOnline = true;}}
			$response = array(
				"is_online" 	=> $isOnline,
				"online" 		=> $dataOnline,
				"process" 		=> false,
				"status" 		=> false,
				"donor" 		=> array(),
				"rs"			=> $rs->row(),
				'pageRegister'	=> boolval($inPageRegistration)
			);
			// echo json_encode($response);
			// exit();
			if($kertas === '80mm'){
				$this->load->view('uptd/view_cetak_pdf_bukti_registrasi_donor_80mm', $response);
			}else {
				$this->load->view('uptd/view_cetak_pdf_bukti_registrasi_donor', $response);
			}
		}
	}

	function cetakLabelKecilSampelApheresis() {
		$response = array(
			'status' => FALSE,
			'msg' => 'No. labu darah tidak ditemukan.'
		);

		$barcodeKantongDarah = $this->input->post('barcodeKantongDarah');
		$ip = $_SERVER['REMOTE_ADDR'];
		$kodeCetak = 'CETAK_LABEL_KECIL_LABU_DARAH_UPTD';

		$printer = $this->getKodePrinterByKodeCetakDok($ip, $kodeCetak, true);

		if ($printer) {
			$params = array(
				'barcodeKantongDarah' => $barcodeKantongDarah
			);
			$data = $this->trans_pemeriksaan_dokter_model->dbGetDataLabuDarahSampelApheresis($params);
			$rhesus = $data->row()->rhesusKode;
			if (!empty($rhesus)) {
				if ($data->num_rows() > 0) {
					//$getSettingJmlCetak = getStatusSettingGeneral('jumlah_cetak_label_kecil_labu_darah_aftap');
					$getSettingJmlCetak = 1;
					$jmlCetak = !empty($getSettingJmlCetak) ? $getSettingJmlCetak : 1;
					$content = $this->labelKecilSampelApheresis($data->row_array(), $jmlCetak);

					$ret = $this->sendToNetworkPrinter($printer['ip_printer'], $printer['nama_printer'], $content);
					if ($ret) {
						$response['status'] = TRUE;
						$response['msg'] = "Label labu darah berhasil dicetak";
					} else {
						$response['msg'] = "Terjadi kesalahan saat mengirim perintah cetak ke printer.";
					}
				} else {
					$response['msg'] = "Tidak ada data ditemukan untuk dicetak.<br>Cetak label ini khusus untuk jenis donor apheresis.";
				}
			} else {
				$response['msg'] = "Rhesus belum ditentukan, tidak dapat melakukan cetak.";
			}
		} else {
			$response['msg'] = "Komputer yang digunakan (IP: $ip) belum terdaftar untuk melakukan cetak label.";
		}



		echo json_encode($response);
	}

	/* --------------------------
	 * PRINTER: TSC TTP-244 PLUS
	 * --------------------------
	 * params: array
	 * return: string
	 * --------------------------
	 */

	function labelKecilSampelApheresis($params = array(), $qty = 1) {
		$content = '';

		$barcodeKantongDarah = $params['barcodeKantongDarah'];
		$golonganDarahNama = $params['golonganDarahNama'];
		$rhesus = $params['rhesus'];
		$namaDonor = $params['namaDonor'];
		$tglLahir = $params['tglLahir'];
		$tglDaftar = $params['tglDaftar'];

		if ($params['rhesusKode'] == '1') {
			$rhesusSimbol = '(+)';
		} else if ($params['rhesusKode'] == '2') {
			$rhesusSimbol = '(-)';
		}

		$content .= 'SIZE 52 mm,25 mm' . "\n"; //ukuran kertas
		$content .= 'DIRECTION 1' . "\n";

		$content .= 'CLS' . "\n";
		$content .= 'TEXT 20,30,"0",0,12,12,"' . $barcodeKantongDarah . '"' . "\n";
		$content .= 'BARCODE 20,58,"128",55,0,0,2,2,"' . $barcodeKantongDarah . '"' . "\n";
		$content .= 'TEXT 260,40,"0",0,8,8,"Gol, Rh. D:"' . "\n";
		$content .= 'TEXT 260,70,"0",0,20,20,"' . $golonganDarahNama . '' . $rhesusSimbol . '"' . "\n";
		$content .= 'TEXT 20,125,"0",0,8,8,"' . 'NAMA : ' . $namaDonor . '"' . "\n";
		$content .= 'TEXT 20,150,"0",0,8,8,"' . 'TGL. LAHIR : ' . $tglLahir . '"' . "\n";
		$content .= 'TEXT 20,175,"0",0,8,8,"' . 'TGL. DAFTAR : ' . $tglDaftar . '"' . "\n";

		$content .= 'PRINT 1,' . $qty . "\n";

		return $content;
	}
}

/*
 * End of file trans_pemeriksaan_dokter.php
 * Location: /application/modules/uptd/controllers
 */