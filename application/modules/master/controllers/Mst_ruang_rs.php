<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/*
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 *             Nanang           File created
 * 25-08-2022  Devita           Penambahan fitur upload lewat scan barcode (6027)   
 * 01-09-2022  Devita           Penambahan pencarian berdasarkan kode ruang
 */

class Mst_ruang_rs extends MY_Controller 
{
	public function __construct(){
		parent::__construct();
		$this->data = array();
		$this->data['title'] = "MASTER - MASTER RUANG RS";
		$this->menu['top_menu'] = TRUE;
		$this->menu['active'] = 3;
		$this->load->helper('application_helper');
		$this->load->model('master/mst_ruang_rs_model');
	}

	public function index()
	{
		$pegawai = array();
		$dataPegawai = $this->mst_ruang_rs_model->getDataPegawai() -> result();
		foreach($dataPegawai as $row){
			$pegawai[$row->KODE_UNIT][] = $row; 
		}

		/*$kepala_satker = array();
		$dataKepalaSatker = $this->mst_ruang_rs_model->getKepalaUnit() -> result();
		foreach($dataKepalaSatker as $row){
			$kepala_satker[$row->KODE_UNIT][] = $row; 
		}

		$pj_sdm = array();
		$dataPJSdm= $this->mst_ruang_rs_model->getPJSdm() -> result();
		foreach($dataPJSdm as $row){
			$pj_sdm[$row->KODE_UNIT][] = $row; 
		}*/

		$this->data['data_gedung'] 			= $this->mst_ruang_rs_model->getDataGedung() -> result() ;
		$this->data['data_fungsi_ruang'] 	= $this->mst_ruang_rs_model->getDataFungsiRuang() -> result() ;
		$this->data['data_unit_kerja'] 		= $this->mst_ruang_rs_model->getUnitKerja() -> result() ;
		$this->data['data_pegawai'] 		= $this->mst_ruang_rs_model->getDataPegawai() -> result();
		$this->data['json_data_pegawai']	= json_encode( $pegawai );
		/*$this->data['json_data_kepala_satker']	= json_encode( $kepala_satker );
		$this->data['json_data_pj_sdm']	= json_encode( $pj_sdm );*/
		$this->render('view_mst_ruang_rs', $this->data, $this->menu, FALSE);
	}

	public function get_data_master_ruang()
	{
		$response = array();
		$params = $this->input->post();
		$response = $this->mst_ruang_rs_model->getDataMasterRuang( $params ) -> result();
		echo json_encode( $response );
		exit;
	}

	public function save_ruang()
	{
		$response = array();
		if( $this->input->post() )
		{
			
			$this->load->library('form_validation');
			$this->form_validation->set_rules('inputKodeRuang','Kode Ruang','trim|required');
			$this->form_validation->set_rules('inputNamaRuang','Nama Ruang','trim|required');
			$this->form_validation->set_rules('inputKodeInventaris','Kode Inventaris','trim|required');
			$this->form_validation->set_rules('inputGedungId','Gedung','trim|required');
			$this->form_validation->set_rules('inputLantai','Lantai','trim|required');
			$this->form_validation->set_rules('inputFungsiRuangId','Fungsi Ruang','trim|required');
			$this->form_validation->set_rules('inputSatkerId','Unit Kerja','trim|required');
			$this->form_validation->set_error_delimiters('<div>', '</div>');

			if( $this->form_validation->run() === FALSE )
			{
				$message 			= validation_errors();
				$response["status"] = 0;
				$response["msg"] 	= $message;
			}
			else
			{
				$postdata = $this->input->post();
				if( $postdata['inputHiddenType'] == 'new' ){
					$checkDuplikatKodeRuang =  $this->mst_ruang_rs_model->checkDuplikatKodeRuang( $postdata['inputKodeRuang'] );
					if( $checkDuplikatKodeRuang == TRUE ){
						$response["status"] = 0;
						$response["msg"] 	= "Kode ruang sudah digunakan. Silahkan gunakan kode ruang yg lain";
						echo json_encode( $response );
						die;
					}
				}

				$settingsServer = getSettingFileSharingServer('upload_file_master_ruang_rs');
				$config_ftp['hostname'] = $settingsServer['SFSSERV_LOKASI_SERVER'];
				$config_ftp['username'] = $settingsServer['SFSSERV_USERNAME'];
				$config_ftp['password'] = $settingsServer['SFSSERV_PASSWORD'];
				$config_ftp['debug']     = TRUE;
				$this->load->library('ftp');
				$this->ftp->connect($config_ftp);
			
				if( !empty($_FILES['inputPhoto']['name']) )
				{										

					if( !empty($postdata['inputFileName']) ){
						if (!empty($_FILES['inputPhoto']['tmp_name'])) {							
							$report_delete = ftpDeleteFileServer('upload_file_master_ruang_rs', $postdata['inputFileName']);							
						}
					}
				
						
					if( !empty($_FILES['inputPhoto']['tmp_name']) )
					{
						
						$fileScannedName = preg_replace('/[^a-z0-9]/is','',$postdata['inputKodeRuang'])."_".date('YmdHis') . ".jpg";
						$file_location = $_FILES['inputPhoto']['tmp_name'];
						$upload_ftp = sendToFTP($settingsServer['SFSSERV_LOKASI_SERVER'], $settingsServer['SFSSERV_USERNAME'], $settingsServer['SFSSERV_PASSWORD'], $settingsServer['SFSSERV_PORT'], $settingsServer['SFSSERV_FOLDER'].'/', $fileScannedName, $file_location, TRUE, TRUE, FALSE);						
						if($upload_ftp)
						{
							
							@unlink($file_location); //delete file
							$postdata['inputPhoto'] = $fileScannedName;

						}

					}

				}
				else
				{
					if (!empty($postdata['inputImageScan'])){

						if( !empty($postdata['inputFileName']) ){
							if (!empty($postdata['inputImageScan'])) {							
								$report_delete = ftpDeleteFileServer('upload_file_master_ruang_rs', $postdata['inputFileName']);								
							}
						}

						$unBase64 = base64_decode($postdata['inputImageScan']);
						$fileScannedName = preg_replace('/[^a-z0-9]/is','',$postdata['inputKodeRuang'])."_".date('YmdHis') . ".jpg";
						$createImage = file_put_contents(FCPATH . "uploads/{$fileScannedName}", $unBase64);
						
						if( file_exists( FCPATH . "uploads/{$fileScannedName}" ) )
						{
							$file_location = FCPATH . "uploads/{$fileScannedName}";
														
							$upload_ftp = sendToFTP($settingsServer['SFSSERV_LOKASI_SERVER'], $settingsServer['SFSSERV_USERNAME'], $settingsServer['SFSSERV_PASSWORD'], $settingsServer['SFSSERV_PORT'], $settingsServer['SFSSERV_FOLDER'].'/', $fileScannedName, $file_location, TRUE, TRUE, FALSE);						
							if($upload_ftp)
							{
								
								@unlink($file_location); //delete file
								$postdata['inputPhoto'] = $fileScannedName;

							}

							
						}	
						
					}else{
						
						$postdata['inputPhoto'] = $postdata['inputFileName'];	
					}
					
				}
				$response = $this->mst_ruang_rs_model->saveDataRuangRs( $postdata );
			}

			echo json_encode( $response );
			die;
		}
	}

	public function get_file() 
	{
		$setting 	= 'upload_file_master_ruang_rs';
		$filename 	= $this->input->get('fileName');

		if (empty($setting) || empty($filename)) {
			die("EMPTY_FILE");
		}
		$extension = pathinfo($filename, PATHINFO_EXTENSION);
		$content = @getContentFileServer($setting, $filename, 'Content-Type: image/'.$extension);
	}

	public function get_kepala_pj() { 

        $response = array('status' => 0, 'dataKepala' => '', 'dataPj' => ''); 
        $arrKepala = array();
        $arrPJ = array();

        $queryKepala = $this->mst_ruang_rs_model->getKepalaUnit($this->input->post());
        $queryPj = $this->mst_ruang_rs_model->getPJSdm($this->input->post());

        if ($queryKepala->result()){
            foreach ($queryKepala->result() as $row_kepala){
                $arrKepala[] = $row_kepala;
            }
        }

        if ($queryPj->result()){
            foreach ($queryPj->result() as $row_pj){
                $arrPJ[] = $row_pj;
            }
        }

        $response = array('status' => 1, 'dataKepala' => $arrKepala, 'dataPj' => $arrPJ);

        echo json_encode($response);
    }
	
}