<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_simpan_labu extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('all_registrasi', 'pelayanan_irj', 'uptd'));
		$model = array('uptd/trans_simpan_labu_model','main_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';

		$this->render('uptd/view_trans_simpan_labu', $data, $this->menu, FALSE);
	}

	public function loadAlasan() {
		$data = $this->trans_simpan_labu_model->loadAlasan();
		echo '<option value="">...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->kode . '">' . $row->nama . '</option>';
		}
	}

	public function simpan() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Data yang dikirim tidak valid!',
		);

		$post = $this->input->post('frmSimpanLabu');

		if (!empty($post['barcodeKantongDarah'])) {

			$cekLokasiLabu = $this->trans_simpan_labu_model->dbCekLokasiLabuDarah($post['barcodeKantongDarah']);
			if ($cekLokasiLabu->num_rows() > 0) {
				$row = $cekLokasiLabu->row();
				if ($row->ref_lok_proses_uptd_rlpu_kode != '12') {
					$response['status'] = FALSE;
					$response['msg'] = 'Labu darah belum ditransaksikan di produk release. Data labu darah tidak dapat disimpan.';
					echo json_encode($response);
					return;
				}
			}

			try {
				$barcodeKantongDarah = $post['barcodeKantongDarah'];

				$paramsDbGetDataLabuDarah = array(
					'cbCariBarcodeKantongDarah' => '1',
					'barcodeKantongDarah' => $barcodeKantongDarah
				);

				$data = $this->trans_simpan_labu_model->dbGetDataLabuDarah($paramsDbGetDataLabuDarah);

				if ($data->num_rows() > 0) {
					$response['data'] = $data->row_array();

					if ($data->row()->statusLabuDarahKode == '1' && intval($data->row()->statusLokasiLabuDarahKode) < 3) {

						$isSkrining = TRUE;

						$rowParent = $data->row();
						if (empty($rowParent->barcodeKantongDarahAsal)) {
							if (!$rowParent->isSkrining) {
								$isSkrining = FALSE;
							}
						}

						if ($isSkrining) {

							$this->load->model('uptd/trans_olah_darah_model');
							$skriningReaktif = $this->trans_olah_darah_model->dbGetSkriningReaktif($post);
							$listSkriningReaktif = $skriningReaktif->row()->listSkriningReaktif;

							if ($listSkriningReaktif) {

								$response['msg'] = "Terdapat skrining reaktif $listSkriningReaktif. Pengolahan darah tidak dapat dilanjutkan.";
								echo json_encode($response);
								return FALSE;
							}

							$simpan = $this->trans_simpan_labu_model->dbSimpanLabu($data);

							if ($simpan) {

								//$filterPost = $this->input->post('frmFilter');
								//$response['data'] = $this->trans_simpan_labu_model->dbGetDataLabuDarah($filterPost)->result_array();

								$response['status'] = TRUE;
								$response['msg'] = 'Data labu darah berhasil disimpan.';
							} else {
								$response['msg'] = 'Terjadi kesalahan saat proses simpan. Data labu darah belum disimpan.';
							}
						} else {
							$response['msg'] = 'Kantong darah belum melalui proses skrining. Silakan lakukan skrining dahulu sebelum masuk ke proses penyimpanan darah.';
						}
					} else {
						$tglTerimaDarah = $data->row()->tanggalTerima;

						$response['msg'] = "Labu darah <b> $barcodeKantongDarah </b> sudah disimpan pada tanggal $tglTerimaDarah.";
					}
				} else {
					$response['msg'] = 'Nomor labu tidak dapat ditemukan. Data tidak disimpan.';
				}
			} catch (Exception $e) {
				$response['msg'] = $e->getMessage();
			}
		}

		echo json_encode($response);
	}

	public function exportExcel() {
		$input = $this->input->get();
		if (!empty($input['cbCariAll']) OR ! empty($input['cbCariToday']) OR !empty($input['cbCariCrossmatch']) OR ! empty($input['cbCariBarcodeKantongDarah']) OR ! empty($input['cbCariNoKantongDarah']) OR ! empty($input['cbCariGolDarah']) OR ! empty($input['cbCariKomponenDarah']) OR ! empty($input['cbCariTanggalTerima']) OR !empty($input['selectStatusLokasi'])) {
			$statusLokasiLabu = '3';
			if(!empty($input['cbCariCrossmatch'])){
				$statusLokasiLabu = '4';
			}
			if(!empty($input['selectStatusLokasi'])){
				$statusLokasiLabu= $input['selectStatusLokasi'];
			}
			$input = array_merge($input, array('statusLokasiLabu' => $statusLokasiLabu));
			$data = $this->trans_simpan_labu_model->dbGetDataLabuDarah($input);
			
		}
		
		$this->load->library('excel');
		$styleArrayBorder = array(
            'borders' => array(
                'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                )
            )
        );
        $styleArrayAlignment = array(
        	'alignment' => array(
            	'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
            )
        );
        $header = array(
        	'NO.',
        	'NO. BARCODE',
        	'NO. KANTONG DARAH',
        	'GOLONGAN DARAH',
        	'JENIS DARAH',
        	'TANGGAL TERIMA',
        	'TANGGAL KADALUARSA',
        	'STATUS LABU DARAH',
        	'LOKASI'
    	);
    	$arr = array();
        if ($data) {
        	$i = 1;
        	$x = 0;
        	foreach($data->result() as $row) {
        		$arr[$x] = array(
					'no' => $i,
					'barcodeKantongDarah' => $row->barcodeKantongDarah,
					'noKantongDarah' => $row->noKantongDarah,
					'golonganDarahNama' => $row->golonganDarahNama,
					'jenisDarahNama' => $row->jenisDarahNama,
					'tanggalTerima' => $row->tanggalTerima,
					'tanggalKadaluarsa' => $row->tanggalKadaluarsa,
					'statusLabuDarahTeks' => $row->statusLabuDarahTeks,
					'statusLokasiLabuDarahTeks' => $row->statusLokasiLabuDarahTeks
        		);
        		$x++;
        		$i++;
        	}
        }
        $filename = "Daftar_Labu_Darah.xls";
    	$this->excel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);

    	$this->excel->getActiveSheet()->fromArray($header, NULL, 'A3');
       	$this->excel->getActiveSheet()->getStyle('A3:I3')->getFont()->setBold(true);

       	$this->excel->getActiveSheet()->fromArray($arr, NULL, 'A4');

       	$rangeBorder = 'A3:' . 'I' . ($x+3);
        $this->excel->getActiveSheet()->getStyle($rangeBorder)->applyFromArray($styleArrayBorder);
        $this->excel->getActiveSheet()->getStyle($rangeBorder)->applyFromArray($styleArrayAlignment);

        $this->excel->getActiveSheet()->setCellValue('A1', 'DAFTAR LABU DARAH');
        $this->excel->setActiveSheetIndex(0)->mergeCells('A1:I1');
       	$this->excel->getActiveSheet()->getStyle('A1:I1')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A1:I1')->applyFromArray($styleArrayAlignment);

        header('Set-Cookie: fileDownload=true; path=/');
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        $objWriter->save('php://output');
        exit;
	}

	function loadDataLabuDarah() {
		$post = $this->input->post();

		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Parameter yang dikirim tidak valid!",
			'draw' => intval($post['draw']),
			'recordsTotal' => 0,
			'recordsFiltered' => 0,
		);

		if (!empty($post['cbCariTanggalTerima']) OR !empty($post['cbCariCrossmatch']) OR ! empty($post['cbCariBarcodeKantongDarah']) OR ! empty($post['cbCariNoKantongDarah']) OR ! empty($post['cbCariGolDarah']) OR ! empty($post['cbCariKomponenDarah']) OR ! empty($post['cbCariTanggalTerima']) OR !empty($post['selectStatusLokasi']) OR !empty($post['cbStatusCrossMatch'])) {
			//pr($post); die();
			//$post = array_merge($post, array('statusLokasiLabu' => '3'));
			$data = $this->trans_simpan_labu_model->dbGetDataLabuDarah($post);

			if ($data->num_rows() > 0) {
				$response['data'] = $data->result_array();
				$response['status'] = TRUE;
				$response['msg'] = '';

				unset($post['start']);
				unset($post['length']);
				$post = array_merge($post, array('selectSqlCount' => TRUE));
				$data = $this->trans_simpan_labu_model->dbGetDataLabuDarah($post);

				$response['recordsTotal'] = $data->row()->totalRows;
				$response['recordsFiltered'] = $data->row()->totalRows;
			} else {
				$response['msg'] = 'Tidak ditemukan data untuk ditampilkan.';
			}
		}

		echo json_encode($response);
	}

	function loadInfoJmlDarahPerGolongan() {
		$data['dataGolDarah'] = array();
		$refGolDar = $this->trans_simpan_labu_model->dbGetAllRefGolDar();

		if ($refGolDar->num_rows() > 0) {
			foreach ($refGolDar->result() as $row) {
				if(strtolower($row->text) == 'tidak tahu') {
					continue;
				}
				
				$dataGol = $this->trans_simpan_labu_model->dbGetGolonganDarahDisimpanByNama($row->text);
				if ($dataGol->num_rows() > 0) {
					$data['dataGolDarah'][$row->text] = $dataGol->row_array();
					$data['dataWarnaGolDarah'][$row->text] = $row->warna;
				}
			}
		}

		echo json_encode($data);
	}

	function pemusnahan(){

		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Parameter yang dikirim tidak valid!",
			);
		
		$post = $this->input->post();

		$username = $this->session->userdata('username');
		$password = $this->security->xss_clean($this->input->post('password'));
		$password2 = $this->encryption->sha1($password);

		$data = $this->main_model->login($username, $password);
		$data = explode(',', $data);
		if($data[0] == 'true'){
			$response['data'] = $this->trans_simpan_labu_model->dbUpdateMusnahkan($post);
			$response['status'] = TRUE;
			$response['msg'] = 'Berhasil';
		}
		else{
			$response['status'] = FALSE;
			$response['msg'] = 'Password Salah';
		}
		echo json_encode($response);
	}
}

/*
 * End of file trans_simpan_labu.php
 * Location: /application/modules/uptd/controllers
 */