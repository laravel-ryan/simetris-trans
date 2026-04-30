<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class trans_ubah_nokantong extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('all_registrasi', 'pelayanan_irj', 'uptd'));
		$model = array('uptd/trans_reg_donor_model', 'uptd/trans_ubah_nokantong_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';

		$this->render('uptd/view_trans_ubah_nokantong', $data, $this->menu, FALSE);
	}

	public function simpan() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Data yang dikirim tidak valid!',
		);

		$post = $this->input->post();
		if (!empty($post['hiddenNoKartuDonorAftap']) && !empty($post['hiddenTrIdPeriksaDarah'])) {
			$noKartuDonor = $post['hiddenNoKartuDonorAftap'];

			$dataDonor = $this->trans_reg_donor_model->dbGetDataDonorById($noKartuDonor);

			if ($dataDonor->num_rows() > 0) {

				$arrSimpan = $this->trans_ubah_nokantong_model->dbSimpanAftap($post);

				if ($arrSimpan['status']) {
					$response['data'] = $this->trans_ubah_nokantong_model->dbGetDataLabuDarah($arrSimpan)->row_array();
					$response['status'] = TRUE;
				}
				$response['msg'] = $arrSimpan['msg'];
			}
		}

		echo json_encode($response);
	}

	function cariDataKunjungan() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Silakan klik centang pada kolom yang akan digunakan untuk kunci pencarian"
		);

		$post = $this->input->post();

		if (!empty($post['cbCariNoKartuDonor']) OR ! empty($post['cbCariNamaDonor']) OR ! empty($post['cbCariTglRegDonor']) OR ! empty($post['cbCariBarcodeKantongDarah']) OR ! empty($post['cbCariNoKantongDarah'])) {

			if (!empty($post['cariNoKartuDonor']) OR ! empty($post['cariNamaDonor']) OR ! empty($post['tglAwal']) OR ! empty($post['barcodeKantongDarah']) OR ! empty($post['cariNoKantongDarah'])) {

				$data = $this->trans_ubah_nokantong_model->dbGetDataKunjunganAftapByParams($post);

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

	function dataKunjunganDiterimaPeriksaDarah() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => ""
		);

		$post = $this->input->post();

		$tglAwal = $tglAkhir = date("d-m-Y");
		$arrParamsTgl = array('cbCariTglRegDonor' => '1', 'tglAwal' => $tglAwal, 'tglAkhir' => $tglAkhir);

		if (is_array($post)) {
			$post = array_merge($post, $arrParamsTgl);
		} else {
			$post = $arrParamsTgl;
		}

		$data = $this->trans_ubah_nokantong_model->dbGetDataKunjunganAftapByParams($post);

		if ($data->num_rows() > 0) {
			$response['data'] = $data->result_array();
			$response['status'] = TRUE;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Tidak ada data kunjungan untuk ditampilkan.';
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

	function labelKecilLabuDarahTsc($params = array(), $qty = 1) {
		$content = '';

		$noKantongDarah = $params['noKantongDarah'];
		$barcodeKantongDarah = $params['barcodeKantongDarah'];
		$golonganDarahNama = $params['golonganDarahNama'];
		$rhesus = $params['rhesus'];
		$jenisDarahNama = $params['jenisDarahNama'];
		$tglPenerimaan = $params['tglPenerimaan'];
		$jamPenerimaan = $params['jamPenerimaan'];
		$tglKadaluarsa = $params['tglKadaluarsa'];

		if ($params['rhesusKode'] == '1') {
			$rhesusSimbol = '(+)';
		} else {
			$rhesusSimbol = '(-)';
		}

		$content .= 'SIZE 52 mm,25 mm' . "\n"; //ukuran kertas
		$content .= 'DIRECTION 1' . "\n";

		$content .= 'CLS' . "\n";
		$content .= 'TEXT 20,30,"0",0,10,10,"' . 'NO. KANTONG: ' . $noKantongDarah . '"' . "\n";
		$content .= 'BARCODE 20,58,"128",70,1,0,2,2,"' . $barcodeKantongDarah . '"' . "\n";
		$content .= 'TEXT 220,58,"0",0,8,8,"Gol, Rh. D:"' . "\n";
		$content .= 'TEXT 220,85,"0",0,20,20,"' . $golonganDarahNama . '' . $rhesusSimbol . '"' . "\n";
		$content .= 'TEXT 20,165,"0",0,8,8,"' . 'TGL. AFTAP : ' . $tglPenerimaan . ' ' . $jamPenerimaan . '"' . "\n";

		$content .= 'PRINT 1,' . $qty . "\n";

		return $content;
	}

	function cetakLabelKecilLabuDarahTsc() {
		$response = array(
			'status' => FALSE,
			'msg' => 'No. labu darah tidak ditemukan.'
		);

		$barcodeKantongDarah = $this->input->post('barcodeKantongDarah');
		$ip = $_SERVER['REMOTE_ADDR'];
		$kodeCetak = 'CETAK_ULANG_NOKANTONG';

		$printer = $this->get_kode_printer_by_kode_cetak_dok($ip, $kodeCetak, true);

		if ($printer) {
			$params = array(
				'barcodeKantongDarah' => $barcodeKantongDarah
			);
			$data = $this->trans_ubah_nokantong_model->dbGetDataLabuDarah($params);
			if ($data->num_rows() > 0) {
				$getSettingJmlCetak = get_status_setting_general('jumlah_cetak_label_kecil_labu_darah_aftap');
				$jmlCetak = !empty($getSettingJmlCetak) ? $getSettingJmlCetak : 1;

				$ret = $this->send_to_network_printer($printer['ip_printer'], $printer['nama_printer'], $this->labelKecilLabuDarahTsc($data->row_array(), $jmlCetak)); // rangkap n. N merupakan setting dari database
				if ($ret) {
					$response['status'] = TRUE;
					$response['msg'] = "Label labu darah berhasil dicetak";
				} else {
					$response['msg'] = "Terjadi kesalahan saat mengirim perintah cetak ke printer.";
				}
			} else {
				$response['msg'] = "Tidak ada data ditemukan untuk dicetak.";
			}
		} else {
			$response['msg'] = "Komputer yang digunakan (IP: $ip) belum terdaftar untuk melakukan cetak label.";
		}

		echo json_encode($response);
	}

	function editAllowed() {
		$response = array(
			"sudahSkrining" => FALSE,
			"sudahOlahDarah" => FALSE,
			"sudahDiRuangSimpan" => FALSE,
		);

		$post = $this->input->post();
		if (!empty($post['hiddenTrIdPeriksaDarah'])) {

			$response = $this->trans_ubah_nokantong_model->dbIsEditAllowed($post);
		}

		echo json_encode($response);
	}

	function cekSkriningApheresis() {
		$response = array(
			'lolosSkrining' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid.'
		);

		$post = $this->input->post();

		if (!empty($post['barcodeKantongDarah'])) {
			$data = $this->trans_ubah_nokantong_model->dbGetSkriningByParams($post);

			if ($data->num_rows() > 0) {
				$row = $data->row();

				$hasil = $row->hasil;
				// terdapat hasil reaktif
				if (strpos($hasil, '1') !== FALSE) {

					$explodeReaktifNama = explode(',', $row->reaktifNama);
					$explodeHasil = explode('#', $hasil);

					$tmpReaktif = array();
					foreach ($explodeHasil as $key => $value) {

						if ($value == '1') {
							$tmpReaktif[] = $explodeReaktifNama[$key];
						}
					}

					$reaktif = implode(', ', $tmpReaktif);
					$response['msg'] = "Terdapat hasil reaktif: $reaktif. Transaksi aftap tidak dapat dilanjutkan.";
				} else {
					$response['lolosSkrining'] = TRUE;
					$response['msg'] = 'OK';
				}
			} else {
				$response['msg'] = "Darah belum melalui proses <i>screening</i>. Transaksi aftap tidak dapat dilanjutkan.";
			}
		}

		echo json_encode($response);
	}
}