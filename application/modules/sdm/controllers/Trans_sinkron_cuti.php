<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Trans_sinkron_cuti extends MY_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->helper(array('sdm_helper'));
		$this->load->model('sdm/trans_sinkron_cuti_model');
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		redirect('sdm/trans_approval_cuti?tab=' . strtolower(__CLASS__));
	}

	public function loadData() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid!',
			'data' => array(),
		);

		$urlLogin = API_ROPEG_CUTI_URL_LOGIN;


		$post = $this->input->post();
		if(!empty($post['bulan'])) {
			$bulan = $post['bulan'];
		} else {
			$response['msg'] = 'Silakan pilih bulan cuti yang akan disinkronkan!';
			echo json_encode($response);
			die;

		}

		if(!empty($post['tahun'])) {
			$tahun = $post['tahun'];
		} else {
			$response['msg'] = 'Silakan pilih tahun cuti yang akan disinkronkan!';
			echo json_encode($response);
			die;

		}

		if(isset($post['statusDisetujui'])) {
			$statusDisetujui = $post['statusDisetujui'];

			if($statusDisetujui == '1') {
				$statusDisetujui = '1';
			} else {
				$statusDisetujui = '0';
			}
		}

		$curlLogin = curl_init();
		$loginData = array(
			'f_username' => API_ROPEG_CUTI_USERNAME,
			'f_password' => API_ROPEG_CUTI_PASSWORD
		);

		curl_setopt_array($curlLogin, array(
			CURLOPT_URL => $urlLogin,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_CUSTOMREQUEST => 'POST',
			CURLOPT_POSTFIELDS => $loginData,
			CURLOPT_SSL_VERIFYPEER => false,  // Menonaktifkan verifikasi SSL
			CURLOPT_SSL_VERIFYHOST => false,  // Menonaktifkan verifikasi host SSL
		));

		if(curl_errno($curlLogin)) {
			$error = curl_error($curlLogin);
			
			// Print curl error
			$response['msg'] = 'Curl login error: ' . $error;
			echo json_encode($response);
			die;
		}

		$login = curl_exec($curlLogin);
		curl_close($curlLogin);
		$loginResult = json_decode($login);

		// get data cuti
		$curlGetData = curl_init();
		$urlGetData = API_ROPEG_CUTI_URL_GET_DATA;

		$paramsGetData = array(
			'f_satker' => $loginResult->satker,
			'f_token' => $loginResult->token,
			'f_token2' => $loginResult->token2,
			'f_bulan' => $bulan,
			'f_tahun' => $tahun,
			'f_status' => $statusDisetujui,
		);

		curl_setopt_array($curlGetData, array(
			CURLOPT_URL => $urlGetData,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_CUSTOMREQUEST => 'POST',
			CURLOPT_POSTFIELDS => $paramsGetData,
			CURLOPT_SSL_VERIFYPEER => false,  // Menonaktifkan verifikasi SSL
			CURLOPT_SSL_VERIFYHOST => false,  // Menonaktifkan verifikasi host SSL
		));
		
		if(curl_errno($curlGetData)) {
			$error = curl_error($curlGetData);
			
			// Print curl error
			$response['msg'] = 'Curl get data error: ' . $error;
			echo json_encode($response);
			die;
		}

		$getData = curl_exec($curlGetData);
		// pr($getData);
		curl_close($curlGetData);
		$resultData = json_decode($getData, 1);

		if(empty($resultData)) {
			$response['msg'] = 'Tidak dapat mengambil data. Terjadi kesalah pada server ropeg. ';
			echo json_encode($response);
			die;
		}

		$params = array(
			'filter' => $post,
			'data' => $resultData['data'],
		);

		$response = $this->trans_sinkron_cuti_model->dbGetDataCuti($params);

		echo json_encode($response);
	}

	function sinkronDataCutiRow() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid!',
		);

		$post = $this->input->post();
		if(empty($post)) {
			echo json_encode($response);
			die;
		}

		$response = $this->trans_sinkron_cuti_model->dbSinkronDataCutiRow($post);
		echo json_encode($response);

	}

	function getPegawaiNipByParams() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid!ss',
		);
		$post = $this->input->post();

		if(empty($post)) {
			echo json_encode($response);
			die;
		}

		$data = $this->trans_sinkron_cuti_model->dbGetPegawaiNipByParams($post);
		if($data) {
			$response['status'] = TRUE;
			$response['msg'] = 'Data ditemukan!';
			$response['data'] = $data;
		} else {
			$response['msg'] = 'Data tidak ditemukan!';
		}
		echo json_encode($response);
	}

	function importExcel() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid!',
			'data' => array()
		);

		if (empty($_FILES['fileExcel']['name'])) {
			$response['msg'] = 'No file selected for upload.';
			echo json_encode($response);
			die;
		}
		$config['upload_path'] = FCPATH . 'tmp_mount/tmp/';
		$config['allowed_types'] = 'xls|xlsx';
		$config['max_size'] = 2048; // 2MB

		$this->load->library('upload', $config);

		if (!$this->upload->do_upload('fileExcel')) {
			$response['msg'] = $this->upload->display_errors();
			echo json_encode($response);
			return FALSE;
		}

		$fileData = $this->upload->data();
		$namaFile = $fileData['file_name'];

		$filePath = FCPATH . 'tmp_mount/tmp/' . $namaFile;
		// Load file Excel
		$this->load->library('Excel');
		$objPHPExcel = PHPExcel_IOFactory::load($filePath);

		// Ambil sheet pertama
		$sheet = $objPHPExcel->getSheet(0);

		// Dapatkan jumlah baris tertinggi yang digunakan
		$highestRow = $sheet->getHighestRow();

		// Dapatkan jumlah kolom tertinggi yang digunakan
		$highestColumn = $sheet->getHighestColumn();

		// Validasi header
		$header = array(
			'nama_pegawai' => str_replace(" ", '_', strtolower(trim($sheet->getCell('A1')->getValue()))),
			'nip' => str_replace(" ", '_', strtolower(trim($sheet->getCell('B1')->getValue()))),
			'jenis_cuti' => str_replace(" ", '_', strtolower(trim($sheet->getCell('C1')->getValue()))),
			'tanggal_awal' => str_replace(" ", '_', strtolower(trim($sheet->getCell('D1')->getValue()))),
			'tanggal_akhir' => str_replace(" ", '_', strtolower(trim($sheet->getCell('E1')->getValue()))),
			'alasan' => str_replace(" ", '_', strtolower(trim($sheet->getCell('F1')->getValue()))),
			'alamat' => str_replace(" ", '_', strtolower(trim($sheet->getCell('G1')->getValue()))),
		);

		$i = 0;
		foreach ($header as $key => $value) {
			if ($key !== $value) {
				$response['msg'] = "Header tidak valid!<br>Saat ini kolom {$i} berisi {$value}, seharusnya berisi {$key}.<br>Silakan periksa kembali file excel anda.";

				echo json_encode($response);
				die;
			}
			$i++;
		}

		$data = array();
		// Loop melalui setiap baris di sheet
		for ($row = 2; $row <= $highestRow; $row++) {
			// Ambil data dari setiap kolom di baris saat ini
			$data[] = array(
				'DT_RowId' => uniqid(),
				'nama' => $sheet->getCell('A' . $row)->getValue(),
				'nip_baru' => $sheet->getCell('B' . $row)->getValue(),
				'jns_cuti' => $sheet->getCell('C' . $row)->getValue(),
				'mulai_cuti' => date('Y-m-d', PHPExcel_Shared_Date::ExcelToPHP($sheet->getCell('D' . $row)->getValue())),
				'selesai_cuti' => date('Y-m-d', PHPExcel_Shared_Date::ExcelToPHP($sheet->getCell('E' . $row)->getValue())),
				'alasan' => $sheet->getCell('F' . $row)->getValue(),
				'alamat' => $sheet->getCell('G' . $row)->getValue(),
				'keterangan_sinkron' => 'Siap disinkron',
			);
		}

		unlink($filePath);
		if(empty($data)) {
			$response['msg'] = 'Data tidak ditemukan!';

			echo json_encode($response);
			die;
		}

		$response['status'] = TRUE;
		$response['msg'] = 'OK';
		$response['data'] = $data;

		echo json_encode($response);
	}

	function sinkronDataCutiExcelRow() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirim tidak valid!',
		);

		$post = $this->input->post();
		if(empty($post)) {
			echo json_encode($response);
			die;
		}

		$response = $this->trans_sinkron_cuti_model->dbSinkronDataCutiExcelRow($post);
		echo json_encode($response);

	}

	function getExcelTemplate() {
		$fileName = "template_impor_cuti_" . uniqid();

		$header = array();
		$header[] = array(
			'Nama Pegawai',
			"NIP",
			'Jenis Cuti',
			'Tanggal Awal',
			'Tanggal Akhir',
			'Alasan',
			'Alamat'
		);

		$this->load->library('xlsx');

		$objWriter = new XLSXWriter();
		$objWriter->writeSheet($header, "Sheet1", array());
		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8');
		header('Content-Disposition: attachment;filename="' . $fileName . '.xlsx"');
		header('Cache-Control: max-age=0'); //no cache
		echo $objWriter->writeToString();

		return TRUE;
	}

	function getExcelGagalSinkron() {
		$post = $this->input->post();

		if (empty($post['data'])) {
			$response = array(
				'status' => FALSE,
				'msg' => 'Data tidak valid!',
			);
			echo json_encode($response);
			die;
		}

		$data = $post['data'];
		$fileName = "data_gagal_sinkron_" . uniqid();

		$header = array(
			'Nama Pegawai',
			'NIP',
			'Jenis Cuti',
			'Tanggal Awal',
			'Tanggal Akhir',
			'Alasan',
			'Alamat',
			'Keterangan'
		);

		$tmpData = array();
		foreach ($data as $key => $value) {
			$tmpData[] = array(
				$value['nama'],
				'="' . $value['nip_baru'] . '"',
				$value['jns_cuti'],
				$value['mulai_cuti'],
				$value['selesai_cuti'],
				$value['alasan'],
				$value['alamat'],
				$value['keterangan_sinkron'],
			);
		}

		$this->load->library('xlsx');

		$objWriter = new XLSXWriter();
		array_unshift($tmpData, $header);
		$objWriter->writeSheet($tmpData, "Sheet1", array());
		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8');
		header('Content-Disposition: attachment;filename="' . $fileName . '.xlsx"');
		header('Cache-Control: max-age=0'); //no cache
		echo $objWriter->writeToString();
	}

}