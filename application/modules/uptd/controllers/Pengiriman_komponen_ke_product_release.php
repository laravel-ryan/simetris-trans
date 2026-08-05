<?php

/**
 * @author M Umar Al Hafidz
 * @since 20/05/2021
 */
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class pengiriman_komponen_ke_product_release extends MY_Controller {

	private $kodeMapping = array();

	public function __construct() {
		parent::__construct();
		$model = array(
			'menu_model',
			'uptd/pengiriman_komponen_ke_product_release_model',
			'uptd/trans_reg_donor_model'
		);
		$this->load->helper(array('uptd_helper'));
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
		$this->kode_mapping = array(
			'title_menu' => 'PENGIRIMAN KOMPONEN DARAH DARI PENGOLAHAN KE PRODUCT RELEASE'
		);
	}

	public function index() {
		$this->menu['active'] = 3;
		$data['kodeMapping'] = $this->kode_mapping;
		$data['namapegawai'] = $this->trans_reg_donor_model->dbGetNamaPegawai();
		$data['ketReject'] = $this->pengiriman_komponen_ke_product_release_model->getKetReject();
		$this->render('view_pengiriman_komponen_ke_product_release', $data, $this->menu, FALSE);
	}

	public function getPartialDataDarah(){
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['noBarcode'])) {
			$param = array(
				'kode_labu' => $_POST['noBarcode'],
			);
			$dataResult = $this->pengiriman_komponen_ke_product_release_model->getPartialPenerimaanLabuDarah($param);
			if ($dataResult !== FALSE){
				$response['valid'] = true;
				$response['data'] =$dataResult->result();
			}else{
				$response['data'] =$dataResult;
				$response['msg'] = $_POST['kumpulanBarcode'];
			}
			
		} else {
			$response['msg'] = 'Data tidak valid, silahkan memasukkan barcode lain';
		}
		echo json_encode($response);
	}
	public function search_kirim_komponen(){
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['noRegisterKirim'])||(!empty($_POST['tglAwal'])&&!empty($_POST['tglAkhir'])) || !empty($_POST['noBarcodeKirim'])) {
			$dataResult = $this->pengiriman_komponen_ke_product_release_model->getPengirimanKomponenDarah($this->input->post());
			if ($dataResult !== FALSE){
				$response['valid'] = true;
				$response['data'] =$dataResult->result();
			}
			
		} else {
			$response['msg'] = 'Data tidak valid, silahkan memasukkan parameter';
		}
		echo json_encode($response);
	}
	public function get_detail_kirim_komponen(){
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['id'])) {
			$dataResult = $this->pengiriman_komponen_ke_product_release_model->getPengirimanKomponenDarahDetail($this->input->post());
			if ($dataResult !== FALSE){
				$response['valid'] = true;
				$response['data'] =$dataResult->result();
			}
			
		} else {
			$response['msg'] = 'Data tidak valid, silahkan memasukkan barcode lain';
		}
		echo json_encode($response);
	}
	public function save_data(){
		$data['inputIdTransaksi'] = $this->input->post('inputIdTransaksi');
		$data['indexItem'] = $this->input->post('indexItem');
		$data['noBarcode'] = $this->input->post('noBarcode');
		$data['noKodeTransaksi'] = $this->input->post('noKodeTransaksi');
		$data['isBatal'] = $this->input->post('isBatal');
		$data['noKantong'] = $this->input->post('noKantong');
		$data['tglAftap'] = $this->input->post('tglAftap');
		$data['durasiAftap'] = $this->input->post('durasiAftap');
		$data['tglOlah'] = $this->input->post('tglOlah');
		$data['goldar'] = $this->input->post('goldar');
		$data['kompDarah'] = $this->input->post('kompDarah');
		$data['periksaFisik'] = $this->input->post('periksaFisik');
		$data['statusReject'] = $this->input->post('statusReject');
		$data['ketReject'] = $this->input->post('ketReject');
		
		$data['inputNoRegister'] = $this->input->post('inputNoRegister');
		$data['inputKodePetugasPengiriman'] = $this->input->post('inputKodePetugasPengiriman');
		$data['inputKodePetugasPengecek'] = $this->input->post('inputKodePetugasPengecek');
		$data['kodegoldar'] = $this->input->post('kodegoldar');
		$data['koderhesus'] = $this->input->post('koderhesus');
		$data['kodekompDarah'] = $this->input->post('kodekompDarah');

		$this->db->trans_begin();

		try {
			$result = $this->pengiriman_komponen_ke_product_release_model->saveKirimKomponenKeProdukRilis($data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$error = $this->db->error();
				$response['valid'] = false;
				$response['msg'] = "Gagal simpan data: " . (isset($error['message']) ? $error['message'] : 'Unknown database error');
			} else {
				$this->db->trans_commit();
				$response['valid'] = true;
				$response['msg'] = "Data berhasil disimpan";
				$response['id'] = $result['id'];
				$response['idRegister'] = $result['no_register'];
			}
		} catch (Exception $e) {
			$this->db->trans_rollback();
			$response['valid'] = false;
			$response['msg'] = "Terjadi kesalahan sistem: " . $e->getMessage();
		}

		echo json_encode($response);
	}
	public function load_data_excel() {
		$this->load->library('excel');
		$response = array(
			'valid' => false,
			'fileName' =>'LAPORAN PENGIRIMAN KOMPONEN DARAH KE PRODUCT RELEASE.xls',
			'style' => array(
				'borders' => array(
					'allborders' => array(
						'style' => PHPExcel_Style_Border::BORDER_THIN
					)
				)
			),
			'data' => array(),
			'header' => array(),
			'msg' => ''
		);
		if (!empty($_GET['noRegisterKirim'])) {
			$response['valid'] = true;
			$param = array(
				'id' => $_GET['id'],
				'noRegisterKirim' => $_GET['noRegisterKirim'],
			);
			$dataHeader = $this->pengiriman_komponen_ke_product_release_model->getPengirimanKomponenDarah($param);
			if ($dataHeader !== FALSE){
				$response['header'] = $dataHeader->result();
			}else{
				$response['header'] = null;
			}		
			$dataResult = $this->pengiriman_komponen_ke_product_release_model->getPengirimanKomponenDarahDetail($param);
			if ($dataResult) {
				foreach ($dataResult->result() as $row => $value) {
					$durasi = '';
					if($value->tpld_durasi_aftap){
						$durasi = $value->tpld_durasi_aftap." menit";
					}
					$response['data'][] = array(
						($row + 1),
						$value->dtkldu_kode_labu,
						$value->tpld_kode_fisik,
						$value->tpld_tgl_penerimaan,
						$durasi,
						$value->tgl_olah_darah,						
						$value->goldar_rhesus,
						$value->rjdrh_nama,
						$value->text_is_periksa,
						$value->text_is_reject,
						$value->dtkldu_ket_reject,
					);
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		$countData = count($response['data']);
		$this->excel->getActiveSheet()->setCellValue('A1', "UPTD ".RS_NAMA_CAPS."");
		$this->excel->getActiveSheet()->setCellValue('A2', "PENGIRIMAN KOMPONEN DARAH DARI BAGIAN PENGOLAHAN KE BAGIAN PRODUCT RELEASE");
		$this->excel->setActiveSheetIndex(0)->mergeCells('A1:K1');
		$this->excel->setActiveSheetIndex(0)->mergeCells('A2:K2');
		$this->excel->getActiveSheet()->getStyle('A1:K1')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A2:K2')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$this->excel->getActiveSheet()->getStyle('A2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$this->excel->setActiveSheetIndex(0)->mergeCells('A5:C5');
		$this->excel->setActiveSheetIndex(0)->mergeCells('A6:C6');
		$this->excel->getActiveSheet()->setCellValue('A3', "No. Registrasi Pengiriman : ". $response['header'][0]->no_dokumen_kirim."");
		$this->excel->getActiveSheet()->setCellValue('A4', "Tanggal & Jam pengiriman : ".$response['header'][0]->tgl_dokumen_kirim."");
		$this->excel->setActiveSheetIndex(0)->mergeCells('A3:K3');
		$this->excel->setActiveSheetIndex(0)->mergeCells('A4:K4');
		$this->excel->getActiveSheet()->getStyle('A3:K3')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A4:K4')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$this->excel->getActiveSheet()->getStyle('A4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$this->excel->getActiveSheet()->setCellValue('A5', "Petugas Pengirim");
		$this->excel->getActiveSheet()->setCellValue('A6', "Dicek Oleh");
		$this->excel->getActiveSheet()->setCellValue('D5', $response['header'][0]->pegawai_kirim);
		$this->excel->getActiveSheet()->setCellValue('D6', $response['header'][0]->pegawai_cek);

		$this->excel->getActiveSheet()->getStyle('D4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$this->excel->getActiveSheet()->getStyle('D4')->getNumberFormat()->setFormatCode('0');

		$this->excel->getActiveSheet()->getStyle('A8:K8')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A8:K8')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$rangeBorder = 'A8:' . 'K' . ($countData+8);
		$this->excel->getActiveSheet()->getStyle( $rangeBorder )->applyFromArray($response['style']);

		$this->excel->getActiveSheet()->setCellValue('A8', "No.");
		$this->excel->getActiveSheet()->setCellValue('B8', "No. Barcode");
		$this->excel->getActiveSheet()->setCellValue('C8', "No. Kantong");
		$this->excel->getActiveSheet()->setCellValue('D8', "Tgl & Jam AFTAP");
		$this->excel->getActiveSheet()->setCellValue('E8', "Durasi AFTAP");
		$this->excel->getActiveSheet()->setCellValue('F8', "Tgl & Jam Olah");
		$this->excel->getActiveSheet()->setCellValue('G8', "Golongan Darah");
		$this->excel->getActiveSheet()->setCellValue('H8', "Komponen Darah");
		$this->excel->getActiveSheet()->setCellValue('I8', "Pemeriksaan Fisik Produk");
		$this->excel->getActiveSheet()->setCellValue('J8', "Status");	
		$this->excel->getActiveSheet()->setCellValue('K8', "Alasan Reject");

		$this->excel->getActiveSheet()->getStyle('A8:K8')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->fromArray($response['data'], NULL, 'A9');

		$this->excel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
		
		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="' . $response['fileName'] . '"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');
		die;
	}

}
