<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');
/**
* 
*/
class Cetak_ulang_barcode_komponen extends MY_Controller
{
	private $kodeMapping = array();
	public function __construct()
	{
		parent::__construct();
		$this->menu['top_menu'] = TRUE;
		$this->kodeMapping = array(
			'titleMenu' => 'Cetak Ulang Barcode Komponen'
		);
		$model = array(
			'menu_model',
			'uptd/cetak_ulang_barcode_komponen_model',
			'uptd/trans_simpan_labu_model'
		);
		$this->load->model($model);
	}
	public function index()
	{
		$this->menu['active'] = 3;
		$data['kodeMapping'] = $this->kodeMapping;
		$data['header'] = $this->load_header();
		$this->render('uptd/view_cetak_ulang_barcode_komponen', $data, $this->menu, false);
	}
	public function load_header()
	{
		$header = array(
			'NO.',
			'NO. BARCODE',
			'NO. KANTONG',
			'GOL DARAH',
			'KOMPONEN DARAH',
			'TGL AFTAF',
			'CETAK',
		);
		return $header;
	}
	public function load_data()
	{
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['inputNoBarcode']) || !empty($_POST['inputNoKantong'])) {
			$response['valid'] = true;
			$dataResult = $this->cetak_ulang_barcode_komponen_model->loadData($this->input->post());

			if ($dataResult) {
				$d = $dataResult->result();
				$belumSimpan = array();
				foreach ($d as $key => $value) {
					$paramsDbGetDataLabuDarah = array(
						'cbCariBarcodeKantongDarah' => '1',
						'barcodeKantongDarah' => $value->tpld_kode_labu
					);
					$data = $this->trans_simpan_labu_model->dbGetDataLabuDarah($paramsDbGetDataLabuDarah);
					if ($data->row()->statusLabuDarahKode == '1' && intval($data->row()->statusLokasiLabuDarahKode) < 3) {
						//belum disimpan
						$belumSimpan[] = $data->row()->barcodeKantongDarah;
						$tanggalTerima =  date('d-m-Y H:i:s', strtotime($data->row()->tanggalTerima));
						$response['data'][] = array(
							'KODE_LABU' => $data->row()->barcodeKantongDarah,
							'KODE_FISIK' => $data->row()->noKantongDarah,
							'GOLDAR' => $data->row()->golonganDarahNama . $data->row()->rhesus,
							'JENIS_DARAH' => $data->row()->jenisDarahNama,
							'TGL_AFTAF' => $tanggalTerima,
							'CETAK'=>'',
						);
					} else {
						//sudah disimpan
						$tanggalTerima =  date('d-m-Y H:i:s', strtotime($data->row()->tanggalTerima));
						$response['data'][] = array(
							'KODE_LABU' => $data->row()->barcodeKantongDarah,
							'KODE_FISIK' => $data->row()->noKantongDarah,
							'GOLDAR' => $data->row()->golonganDarahNama . $data->row()->rhesus,
							'JENIS_DARAH' => $data->row()->jenisDarahNama,
							'TGL_AFTAF' => $tanggalTerima,
							'CETAK'=>'<input type="checkbox" class="cbPilihCetak">',
						);
					}
				}
				if (count($belumSimpan)) {
					$response['msg'] = 'Kantong dengan barcode ' . implode(', ', $belumSimpan);
					$response['msg'] .= ' belum disimpan. Tidak dapat melakukan cetak ulang.';
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		}
		else{
			$response['msg'] = 'Data tidak valid, silahkan memasukkan kriteria pencarian';
		}
		echo json_encode($response);
	}

	/* backup 2021-05-19
	public function load_data()
	{
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['inputNoBarcode']) || !empty($_POST['inputNoKantong'])) {
			$response['valid'] = true;
			$dataResult = $this->cetak_ulang_barcode_komponen_model->loadData($this->input->post());

			if ($dataResult) {
				$d = $dataResult->result();
				foreach ($d as $key => $value) {
					$TPLD_TGL_PENERIMAAN =  date('d-m-Y H:i:s', strtotime($value->TPLD_TGL_PENERIMAAN));
					$response['data'][] = array(
						'KODE_LABU' => $value->TPLD_KODE_LABU,
						'KODE_FISIK' => $value->TPLD_KODE_FISIK,
						'GOLDAR' => $value->golonganDarahRhesusNama,
						'JENIS_DARAH' => $value->RJDRH_NAMA,
						'TGL_AFTAF' => $TPLD_TGL_PENERIMAAN,
						'CETAK'=>'',
					);
				}

			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		}
		else{
			$response['msg'] = 'Data tidak valid, silahkan memasukkan kriteria pencarian';
		}
		echo json_encode($response);
	}*/
	function cetakLabelKecil() {
		$response = array(
			'status' => FALSE,
			'msg' => 'No. labu darah tidak ditemukan.'
		);

		$arrBarcodeKantongDarah = $this->input->post('arrBarcodeKantongDarah');
		$ip = $_SERVER['REMOTE_ADDR'];
		$kodeCetak = 'CETAK_ULANG_BARCODE_KOMPONEN';

		$printer = $this->getKodePrinterByKodeCetakDok($ip, $kodeCetak, true);

		if ($printer) {
			$dataPrint = '';
			foreach ($arrBarcodeKantongDarah as $row) {

				$data = $this->cetak_ulang_barcode_komponen_model->dbGetDataKantongDarah($row);
				if ($data->num_rows() > 0) {
					$dataPrint .= $this->labelKecilLabuDarah($data->row_array());
				}
			}
			if (strlen($dataPrint) > 0) {
					$ret = $this->sendToNetworkPrinter($printer['ip_printer'], $printer['nama_printer'], $dataPrint);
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
	function cetakLabelSuperKecil() {
		$response = array(
			'status' => FALSE,
			'msg' => 'No. labu darah tidak ditemukan.'
		);

		$arrBarcodeKantongDarah = $this->input->post('arrBarcodeKantongDarah');
		$ip = $_SERVER['REMOTE_ADDR'];
		$kodeCetak = 'CETAK_ULANG_BARCODE_KOMPONEN';

		$printer = $this->getKodePrinterByKodeCetakDok($ip, $kodeCetak, true);

		if ($printer) {
			$dataPrint = '';
			foreach ($arrBarcodeKantongDarah as $row) {

				$data = $this->cetak_ulang_barcode_komponen_model->dbGetDataKantongDarah($row);
				if ($data->num_rows() > 0) {
					$dataPrint .= $this->labelSuperKecilLabuDarah($data->row_array());
				}
			}
			if (strlen($dataPrint) > 0) {
					$ret = $this->sendToNetworkPrinter($printer['ip_printer'], $printer['nama_printer'], $dataPrint);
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
	function labelKecilLabuDarah($params = array(), $qty = 1) {
		$content = '';

		$noKantongDarah = $params['TPLD_KODE_FISIK'];
		$barcodeKantongDarah = $params['TPLD_KODE_LABU'];
		$golonganDarahNama = $params['RGD_NAMA'];
		$rhesus = $params['RHESUS'];
		$jenisDarahExplode= explode(' ', $params['RJDRH_NAMA'], 2);
		$jenisDarahInisial = $jenisDarahExplode[0];
		$jenisDarahNama =$jenisDarahExplode[1];
		$tglPenerimaan = $params['TPLD_TGL_PENERIMAAN'];
		$singkatan = $params['RJDRH_SINGKATAN'];

		if ($rhesus == '1') {
			$rhesusSimbol = '(+)';
		} else {
			$rhesusSimbol = '(-)';
		}

		$content .= 'SIZE 52 mm,25 mm' . "\n"; //ukuran kertas
		$content .= 'DIRECTION 1' . "\n";

		$content .= 'CLS' . "\n";
		$content .= 'TEXT 20,30,"0",0,10,10,"' . $noKantongDarah . ' | '.$singkatan.'"' . "\n";
//		$content .= 'TEXT 20,30,"0",0,10,10,"' . $noKantongDarah . ' | '.$jenisDarahInisial.'"' . "\n";
		// $content .= 'TEXT 20,30,"0",0,10,10,"' . $noKantongDarah . ' | '.'"' . "\n";
		// $content .= 'TEXT 150,30,"0",0,8,8,"' . $params['RJDRH_NAMA'].'"' . "\n";
		$content .= 'BARCODE 20,58,"128",70,1,0,2,2,"' . $barcodeKantongDarah . '"' . "\n";
		$content .= 'TEXT 250,58,"0",0,8,8,"Gol, Rh. D:"' . "\n";
		$content .= 'TEXT 250,85,"0",0,20,20,"' . $golonganDarahNama .''.$rhesusSimbol. '"' . "\n";
		$content .= 'TEXT 20,165,"0",0,8,8,"' . 'TGL. AFTAP : ' . $tglPenerimaan . '"' . "\n";
		// $content .= 'TEXT 20,173,"0",0,7,7,"'. $jenisDarahNama . '"' . "\n";
		$content .= 'PRINT 1,' . $qty . "\n";

		return $content;
	}
	function labelSuperKecilLabuDarah($params = array(), $qty = 1) {
		$content = '';

		$noKantongDarah = $params['TPLD_KODE_FISIK'];
		$barcodeKantongDarah = $params['TPLD_KODE_LABU'];
		$jenisDarahExplode= explode(' ', $params['RJDRH_NAMA'], 2);
		$jenisDarahInisial = $jenisDarahExplode[0];
		$jenisDarahNama =$jenisDarahExplode[1];
		$singkatan = $params['RJDRH_SINGKATAN'];

		$content .= 'SIZE 26 mm,22 mm' . "\n"; //ukuran kertas
		$content .= 'DIRECTION 1' . "\n";

		$content .= 'CLS' . "\n";
		$content .= 'TEXT 5,5,"0",0,8,8,"' . $noKantongDarah . ' | '.$jenisDarahInisial.'"' . "\n";
		$content .= 'BARCODE 5,25,"128",70,1,0,2,2,"' . $barcodeKantongDarah . '"' . "\n";
		$content .= 'PRINT 1,' . $qty . "\n";

		return $content;
	}
}


		// $content .= 'CLS' . "\n";
		// $content .= 'TEXT 20,30,"0",0,8,8,"' . 'NO. KANTONG: ' . $noKantongDarah . '"' . "\n";
		// $content .= 'BARCODE 20,58,"128",70,1,0,2,2,"' . $barcodeKantongDarah . '"' . "\n";
		// $content .= 'TEXT 220,58,"0",0,8,8,"Gol, Rh. D:"' . "\n";
		// $content .= 'TEXT 220,85,"0",0,20,20,"' . $golonganDarahNama .''.$rhesusSimbol. '"' . "\n";
		// $content .= 'TEXT 20,153,"0",0,7,7,"' . 'TGL. AFTAP : ' . $tglPenerimaan . '"' . "\n";
		// $content .= 'TEXT 20,173,"0",0,7,7,"'. $jenisDarahNama . '"' . "\n";
		// $content .= 'PRINT 1,' . $qty . "\n";

		/* CADANGAN BISA DIHAPUS
		. '' . $rhesusSimbol 



		 $content .= 'SIZE 52 mm,25 mm' . "\n"; //ukuran kertas
		// $content .= 'DIRECTION 1' . "\n";

		// $content .= 'CLS' . "\n";
		// $content .= 'TEXT 20,30,"0",0,10,10,"' . 'NO. KANTONG: ' . $noKantongDarah . '"' . "\n";
		// $content .= 'BARCODE 20,58,"128",70,1,0,2,2,"' . $barcodeKantongDarah . '"' . "\n";
		// $content .= 'TEXT 220,58,"0",0,8,8,"Gol, Rh. D:"' . "\n";
		// $content .= 'TEXT 220,85,"0",0,20,20,"' . $golonganDarahNama . '' . $rhesusSimbol . '"' . "\n";
		// $content .= 'TEXT 20,165,"0",0,8,8,"' . 'TGL. AFTAP : ' . $tglPenerimaan . ' ' . $jamPenerimaan . '"' . "\n";

		// $content .= 'PRINT 1,' . $qty . "\n";*/
?>