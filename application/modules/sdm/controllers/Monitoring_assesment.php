<?php

/*
 *  2024-0-12 File created. (Ibnu Hermawan)
 */

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Monitoring_assesment extends MY_Controller {

	function __construct() {
		parent::__construct();

		$this->load->helper(array('akuntansi_helper','keuangan_helper'));
		$this->load->model(array(
			'sdm/monitoring_assesment_model', 
			'keuangan/keuangan_model'));

        $this->menu['bootstrap3'] = TRUE;
        $this->menu['bootstrap3_simplex'] = TRUE;
		$this->menu['top_menu'] = TRUE;
        $this->menu['title'] = 'MONITORING ASSESMENT';
	}

	function index() {

		$this->menu['active'] = 3;
		$data = array();

		$data['optionsJenisPelayanan'] = showDropdownUnitInstalasiByLevel('1', false);
		$data['listUser'] = showDropdownUser("");     
		$data['userLogin'] = $this->session->userdata('userid');   
		$data['modulid'] = $this->session->userdata('modulid');
		$resIpMmpi = $this->monitoring_assesment_model->getIpKomputerApp();
		$data['listIpMmpi'] = $resIpMmpi['data'];

		$this->render('sdm/view_monitoring_assesment', $data, $this->menu, FALSE);
	}


	public function getDataInputTest() {

		$params = $this->input->post();

        $response = $this->monitoring_assesment_model->getDataInputTest($params);
		 
		echo json_encode($response);
	}

	public function getDetailInputTest() {

		$params = $this->input->post();

        $response = $this->monitoring_assesment_model->getDetailInputTest($params);
		 
		echo json_encode($response);
	}

	public function removeVerifyTest() {

		$params = $this->input->post();

        $response = $this->monitoring_assesment_model->removeVerifyTest($params);
		 
		echo json_encode($response);
	}


	public function addKeteranganTest() {

        $params = $this->input->post();

        $response = $this->monitoring_assesment_model->addKeteranganTest($params);

        echo json_encode($response);
	} 

	
	public function postInputTest() {

        $params = $this->input->post();

        $response = $this->monitoring_assesment_model->postInputTest($params);

        echo json_encode($response);
	} 
	
	public function getDokumenMmpi() {

        $params = $this->input->get();

        $dokumen = $this->monitoring_assesment_model->getDokumenMmpi($params);
		 
		if (sizeof($dokumen['data']) > 0) { 

			$obj = $dokumen['data'][0];
			try { 

				$opts = array( 
					'http'=>array('method'=>"GET",
					'header'=>"Accept-language: en\r\n" .
					"Cookie: ".session_name()."=".session_id()."\r\n" ) 
				);
				$context = stream_context_create($opts);
				session_write_close();
				$urlDokMmpi = site_url('emr/form/eksdoc_get_file?filename='.$obj['LOKASI_FILE'].'/'.$obj['NAMA_FILE']);
				if ($obj['JENIS_FILE'] == 'image') {
					$docBase64 = base64_encode(file_get_contents($urlDokMmpi,false, $context));
					$data = base64_decode($docBase64);
				}else{
					$data = file_get_contents($urlDokMmpi,false, $context);
				}
				

			} catch (Exception $e) {
				echo 'Gagal menampilkan file';
				exit;
			}
			
			$mediaType = $this->getMediaType($obj['FILE_NAME']);
			header('Content-Type:'.$mediaType.'; Content-Disposition: inline; filename="filename.pdf"');
			echo $data; 
			
		}
	} 

	private function getMediaType($namaFile) {
		$fileType = $this->getFileType($namaFile);
		switch ($fileType) {
			case "gif" :
				$mediaType = "image/$fileType";
				break;
            case "png":
                $mediaType = "image/$fileType";
                break;
            case "jpg": 
                $mediaType = "image/$fileType";
                break;
            case "jpeg":
                $mediaType = "image/$fileType";
                break;
            case "pdf":
                $mediaType = "application/$fileType";
                break;
			default:
				$mediaType = "application/$fileType";
		}

		return $mediaType;
	}

	private function getFileType($namaFile) {
		$fileType = strtolower(substr(strrchr($namaFile, "."), 1));

		return $fileType;
	}

}
