<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Created 06/06/2022
 * mulia
 * http://mantis.simetris.net/bt/view.php?id=5856
 */

class Input_ikt_rs extends MY_Controller
{
    public function __construct(){
        parent::__construct();
        $this->menu['top_menu'] = TRUE;
        $this->menu['title'] = 'DASHBOARD - INPUT IKT RS';
        $this->menu['bootstrap3'] = TRUE;
        $this->menu['bootstrap3_simplex'] = TRUE;
        $this->load->model(array('main/input_ikt_rs_model'));
        $this->user = $this->session->userdata('userid');
    }

    public function index()
    {
        $data['title'] = $this->menu['title'];
		$data['user_id'] = $this->user;
        //$data['nav_tahun'] = $this->input_ikt_rs_model->getNavTahun();
        $this->render('main/view_input_ikt_rs.php', $data, $this->menu, false);
    }
    public function getTabContent()
    {
    	$id_MST_IKT_RS = $this->input->post('id');
    	$sumber = $this->input->post('sumber');
    	$setting_template = $this->getSettingTemplate($id_MST_IKT_RS, $sumber);
    	if($setting_template){
    		$view_path = $setting_template['view_path'];
    		$data = $setting_template['data'];
    		echo $this->load->view($view_path, $data, TRUE);
    	}
    	else{
    		echo '';
    	} 
    }

    public function getSettingTemplate($id_MST_IKT_RS, $sumber)
    {
    	if($id_MST_IKT_RS){
	    	$setting_template = array();
	    	if($id_MST_IKT_RS == 'zxc'){
	    		$setting_template['view_path'] = 'view_bla_bla_bla';
	    		$setting_template['data'] = array();
	    	}
	    	elseif($id_MST_IKT_RS == 'asd'){
	    		$setting_template['view_path'] = 'view_bla_bla_bla';
	    		$setting_template['data'] = array();
	    	}
	    	elseif($sumber == 'vviir'){
	    		$setting_template['view_path'] = 'main/view_verif_input_ikt_rs_default';
	    		$setting_template['data']['id_mst_ikt_rs'] = $id_MST_IKT_RS;	
	    		$setting_template['data']['waktu_pelaporan'] = $this->input_ikt_rs_model->getWaktuPelaporan($id_MST_IKT_RS);
	    	}
	    	else{
	    		$setting_template['view_path'] = 'main/view_input_ikt_rs_default';
	    		$setting_template['data']['id_mst_ikt_rs'] = $id_MST_IKT_RS;	
	    		$setting_template['data']['waktu_pelaporan'] = $this->input_ikt_rs_model->getWaktuPelaporan($id_MST_IKT_RS);
				$setting_template['data']['status_ambil_data'] = $this->input_ikt_rs_model->getStatusAmbilData($id_MST_IKT_RS);
				$setting_template['data']['kategori_ikt'] = $this->input_ikt_rs_model->getKategoriIktByIdMst($id_MST_IKT_RS);
	    	}
	    	return $setting_template;
	    }
	    else{
	    	return FALSE;
	    }
    }

    public function loadDTTransIkt($format = 'json')
    {
		$id_mst_ikt_rs = $this->input->post('id_mst_ikt_rs');
		$tahun = $this->input->post('tahun');
		$data_trans_ikt = $this->input_ikt_rs_model->getTransIktByMstIkt($id_mst_ikt_rs, $tahun);
		$data_periode_analisa  = $this->input_ikt_rs_model->getPeriodeAnalisa($id_mst_ikt_rs);

		if($data_trans_ikt){
			$data_trans_ikt = $this->brewDTDataTransIkt($data_trans_ikt, $data_periode_analisa);
		}
		// echo '<pre>';var_dump($data_trans_ikt);echo '<pre>';die();
		$return['data'] = $data_trans_ikt;

		if($format == 'json'){
			echo json_encode($return);
		}
		elseif($format == 'array'){
			return $return['data'];
		}
		else{
			return FALSE;
		}
    }

    public function brewDTDataTransIkt($data_trans_ikt, $data_periode_analisa)
    {
    	$kode_periode_analisa = $data_periode_analisa['PERIODE_ANALISA_KODE'];
    	$brewed_data_trans_ikt = $data_trans_ikt;
    	foreach ($data_trans_ikt as $key => $value) {
    		$brewed_data_trans_ikt[$key]['NILAI'] = (float)$brewed_data_trans_ikt[$key]['NILAI'];
    		$brewed_data_trans_ikt[$key]['IS_ALLOW_INPUT_JUSTIFIKASI'] = 0;
    		if($value['WAKTU_PELAPORAN'] == '1'){
    			$exp = explode('-',$value['BULAN']);
    			$brewed_data_trans_ikt[$key]['BULAN_TEXT_TERKATEGORI'] = $value['TAHUN'];
    			if($exp[0] == '12'){
    				$brewed_data_trans_ikt[$key]['IS_ALLOW_INPUT_JUSTIFIKASI'] = 1;
    			}
    		}
    		elseif($value['WAKTU_PELAPORAN'] == '2'){
    			$exp = explode('-',$value['BULAN']);
    			if($exp[0] == '06'){
    				$BULAN_TEXT_TERKATEGORI = 'SEMESTER 1';
    				if($kode_periode_analisa == '2'){
    					$brewed_data_trans_ikt[$key]['IS_ALLOW_INPUT_JUSTIFIKASI'] = 1;
    				}
    			}
    			elseif($exp[0] == '12'){
    				$BULAN_TEXT_TERKATEGORI = 'SEMESTER 2';
    				if($kode_periode_analisa == '1'){
    					$brewed_data_trans_ikt[$key]['IS_ALLOW_INPUT_JUSTIFIKASI'] = 1;
    				}
    				elseif($kode_periode_analisa == '2'){
    					$brewed_data_trans_ikt[$key]['IS_ALLOW_INPUT_JUSTIFIKASI'] = 1;
    				}
    			}
    			else{
    				$BULAN_TEXT_TERKATEGORI = '';
    			}
    			$brewed_data_trans_ikt[$key]['BULAN_TEXT_TERKATEGORI'] = $BULAN_TEXT_TERKATEGORI;
    		}
    		elseif($value['WAKTU_PELAPORAN'] == '3'){
    			$exp = explode('-',$value['BULAN']);
    			if($exp[0] == '03'){
    				$BULAN_TEXT_TERKATEGORI = 'TRIWULAN 1';
    				if($kode_periode_analisa == '3'){
    					$brewed_data_trans_ikt[$key]['IS_ALLOW_INPUT_JUSTIFIKASI'] = 1;
    				}
    			}
    			elseif($exp[0] == '06'){
    				$BULAN_TEXT_TERKATEGORI = 'TRIWULAN 2';
    				if($kode_periode_analisa == '3'){
    					$brewed_data_trans_ikt[$key]['IS_ALLOW_INPUT_JUSTIFIKASI'] = 1;
    				}
    				elseif($kode_periode_analisa == '2'){
    					$brewed_data_trans_ikt[$key]['IS_ALLOW_INPUT_JUSTIFIKASI'] = 1;
    				}
    			}
    			elseif($exp[0] == '09'){
    				$BULAN_TEXT_TERKATEGORI = 'TRIWULAN 3';
    				if($kode_periode_analisa == '3'){
    					$brewed_data_trans_ikt[$key]['IS_ALLOW_INPUT_JUSTIFIKASI'] = 1;
    				}
    			}
    			elseif($exp[0] == '12'){
    				$BULAN_TEXT_TERKATEGORI = 'TRIWULAN 4';
    				if($kode_periode_analisa == '3'){
    					$brewed_data_trans_ikt[$key]['IS_ALLOW_INPUT_JUSTIFIKASI'] = 1;
    				}
    				elseif($kode_periode_analisa == '2'){
    					$brewed_data_trans_ikt[$key]['IS_ALLOW_INPUT_JUSTIFIKASI'] = 1;
    				}
    				elseif($kode_periode_analisa == '1'){
    					$brewed_data_trans_ikt[$key]['IS_ALLOW_INPUT_JUSTIFIKASI'] = 1;
    				}
    			}
    			else{
    				$BULAN_TEXT_TERKATEGORI = '';
    			}
    			$brewed_data_trans_ikt[$key]['BULAN_TEXT_TERKATEGORI'] = $BULAN_TEXT_TERKATEGORI;
    		}
    		elseif($value['WAKTU_PELAPORAN'] == '4'){
    			$brewed_data_trans_ikt[$key]['BULAN_TEXT_TERKATEGORI'] = $value['BULAN_TEXT'];
    			if($kode_periode_analisa == '4'){
					$brewed_data_trans_ikt[$key]['IS_ALLOW_INPUT_JUSTIFIKASI'] = 1;
				}
    			$exp = explode('-',$value['BULAN']);
    			if($exp[0] == '12'){
    				if($kode_periode_analisa == '3'){
    					$brewed_data_trans_ikt[$key]['IS_ALLOW_INPUT_JUSTIFIKASI'] = 1;
    				}
    				elseif($kode_periode_analisa == '2'){
    					$brewed_data_trans_ikt[$key]['IS_ALLOW_INPUT_JUSTIFIKASI'] = 1;
    				}
    				elseif($kode_periode_analisa == '1'){
    					$brewed_data_trans_ikt[$key]['IS_ALLOW_INPUT_JUSTIFIKASI'] = 1;
    				}
    			}
    			elseif($exp[0] == '09'){
    				if($kode_periode_analisa == '3'){
    					$brewed_data_trans_ikt[$key]['IS_ALLOW_INPUT_JUSTIFIKASI'] = 1;
    				}
    			}
    			elseif($exp[0] == '06'){
    				if($kode_periode_analisa == '3'){
    					$brewed_data_trans_ikt[$key]['IS_ALLOW_INPUT_JUSTIFIKASI'] = 1;
    				}
    				elseif($kode_periode_analisa == '2'){
    					$brewed_data_trans_ikt[$key]['IS_ALLOW_INPUT_JUSTIFIKASI'] = 1;
    				}
    			}
    			elseif($exp[0] == '03'){
    				if($kode_periode_analisa == '3'){
    					$brewed_data_trans_ikt[$key]['IS_ALLOW_INPUT_JUSTIFIKASI'] = 1;
    				}
    			}
    		}
    		else{
    			$brewed_data_trans_ikt[$key]['BULAN_TEXT_TERKATEGORI'] = '';
    		}
    	}
    	return $brewed_data_trans_ikt;
    }

    public function simpanInputIktRsDefault()
    {
		$data['id_mst_ikt_rs'] = $this->input->post('id_mst_ikt_rs');
		$data['id_trans_ikt_rs'] = $this->input->post('id_trans_ikt_rs');
		$data['bulan_ikt'] = $this->input->post('bulan_ikt');
		$data['nilai_ikt'] = $this->input->post('nilai_ikt');
		$data['tahun'] = $this->input->post('tahun');

		$data['user'] = $this->session->userdata('userid');

		if($data['bulan_ikt'] == 'tahunan'){
			$data['bulan_ikt'] = '12-'.$data['tahun'];
		}
		elseif($data['bulan_ikt'] == 'semester1'){
			$data['bulan_ikt'] = '06-'.$data['tahun'];
		}
		elseif($data['bulan_ikt'] == 'semester2'){
			$data['bulan_ikt'] = '12-'.$data['tahun'];
		}
		elseif($data['bulan_ikt'] == 'triwulan1'){
			$data['bulan_ikt'] = '03-'.$data['tahun'];
		}
		elseif($data['bulan_ikt'] == 'triwulan2'){
			$data['bulan_ikt'] = '06-'.$data['tahun'];
		}
		elseif($data['bulan_ikt'] == 'triwulan3'){
			$data['bulan_ikt'] = '09-'.$data['tahun'];
		}
		elseif($data['bulan_ikt'] == 'triwulan4'){
			$data['bulan_ikt'] = '12-'.$data['tahun'];
		}

		$error_msg = '';
		if($data['bulan_ikt'] && $data['nilai_ikt']){

			$transIktRsByMstIktBulan = $this->input_ikt_rs_model->getTransIktRsByMstIktBulan($data['id_mst_ikt_rs'], $data['bulan_ikt']);

			$exp_bulan_ikt = explode('-', $data['bulan_ikt']);
			if(isset($exp_bulan_ikt['1'])){
				if($exp_bulan_ikt['1'] != $data['tahun']){
					$error_msg = 'Mohon perhatikan! Tahun pada bulan ikt tidak sesuai dengan tab tahun yg anda pilih.';
				}
			}
			else{
				$error_msg = 'Mohon perhatikan! Tahun pada bulan ikt tidak sesuai dengan tab tahun yg anda pilih.';
			}
			
			if($transIktRsByMstIktBulan){
				if(!$data['id_trans_ikt_rs']){
					$error_msg = 'Nilai IKT RS dengan kategori dan bulan yang anda input sudah ada. Gunakan fasilitas edit pada baris data.';
				}
				else{
					if($data['id_trans_ikt_rs'] != $transIktRsByMstIktBulan['TIKTRS_ID']){
						$error_msg = 'Nilai IKT RS dengan kategori dan bulan yang anda input sudah ada. Gunakan fasilitas edit pada baris data.';
					}
				}
			}
		}
		else{
			if(!$data['bulan_ikt']){
				$error_msg = 'BULAN ikt harus diisi';
			}
			if( (!$data['nilai_ikt']) && $data['nilai_ikt'] != 0){
				if($error_msg == ''){
					$error_msg = 'NILAI ikt harus diisi';
				}
				else{
					$error_msg .= ', NILAI ikt harus diisi';
				}
			}
		}
		$return = array(
			'status'=>FALSE,
			'data'=>array(),
			'msg'=>'Terjadi kesalahan'
		);
		if($error_msg == ''){
			$data['namaFile'] = '';
			$data['isAnyFile'] = FALSE;
			if (!empty($_FILES['file_kkp_ikt']['tmp_name'])) {
				$data['isAnyFile'] = TRUE;

				$dataServer = getSettingFileSharingServer('upload_kkp_ikt');

				if ($dataServer) {
					$file = $_FILES['file_kkp_ikt'];
					$tmpFile = $file['tmp_name'];
					$fileName = strtotime('now').'_'.rand(1,9);

					$file_extension = pathinfo($_FILES["file_kkp_ikt"]["name"], PATHINFO_EXTENSION);
					$fileName = $fileName.'.'.$file_extension;				

					$allowed_extension = array('gif', 'png', 'jpg', 'jpeg', 'GIF', 'PNG', 'JPG', 'JPEG', 'pdf', 'PDF');

					if(in_array($file_extension, $allowed_extension)){
						// put file to FTP server
						$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

						if ($putFile['status']) {
							$data['namaFile'] = $fileName;
						} else {
							$response['msg'] = $putFile['message'];
							echo json_encode($response);
							return FALSE;
						}
					}
					else{
						$response['msg'] = 'Gagal Simpan. Tipe file tidak diijinkan.';

						echo json_encode($response);
						return FALSE;
					}
				} else {
					$response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';

					echo json_encode($response);
					return FALSE;
				}
			}

			$simpan = $this->input_ikt_rs_model->simpanInputIktRsDefault($data);
			if($simpan){
				$data = $this->loadDTTransIkt('array');
				$return = array(
					'status'=>TRUE,
					'data'=>$data,
					'msg'=>'Berhasil Simpan'
				);
			}
			else{
				$return['msg'] = 'Mohon maaf. Gagal simpan.';
			}
		}
		else{
			$return['msg'] = $error_msg;
		}
		echo json_encode($return);
    }

    public function loadDataHcLineIktByMstIkt()
    {
    	$id_mst_ikt_rs = $this->input->post('id_mst_ikt_rs');
    	$tahun = $this->input->post('tahun');
    	
    	$msg = '';
    	$data = array();

    	$data_jenis_waktu = $this->input_ikt_rs_model->getWaktuPelaporan($id_mst_ikt_rs);
    	$data_periode_analisa = $this->input_ikt_rs_model->getPeriodeAnalisa($id_mst_ikt_rs);
    	$data_metode_analisa = $this->input_ikt_rs_model->getMetodeAnalisa($id_mst_ikt_rs);

    	$arr_bulan = array('01','02','03','04','05','06','07','08','09','10','11','12');
    	$arr_bulan_text = array(
			'01'=>'Januari',
			'02'=>'Februari',
			'03'=>'Maret',
			'04'=>'April',
			'05'=>'Mei',
			'06'=>'Juni',
			'07'=>'Juli',
			'08'=>'Agustus',
			'09'=>'September',
			'10'=>'Oktober',
			'11'=>'November',
			'12'=>'Desember',
		);

    	$curr_year = date('Y');
    	$categories = array();

   		$getDataHcLineIktByMstIkt = $this->input_ikt_rs_model->getDataHcLineIktByMstIkt($id_mst_ikt_rs, $tahun);

		$type_grafik_realisasi = 'line'; //line or column
		$type_grafik_target = 'line';

		if($getDataHcLineIktByMstIkt){
			if($data_jenis_waktu['WAKTU_PELAPORAN_KODE'] != '1'){
	    		$nama_ikt_rs= strtoupper($getDataHcLineIktByMstIkt[0]['NAMA_IKT_RS']).' '.$tahun;
			}
		}
    	if($data_jenis_waktu){
    		//target
			$dataStandartIkt = $this->input_ikt_rs_model->getStandartIkt($id_mst_ikt_rs, $tahun);
			$standart_ikt_formatted = array();
	        foreach ($dataStandartIkt as $key => $value) {
	        	$standart_ikt_formatted[$value['SIKTRS_JENIS_TRIWULAN']] = (float)$value['SIKTRS_STANDAR_IKT_RS'];
	        }

			//1=tahunan,2=semesteran,3=triwulan,4=bulanan
    		if($data_jenis_waktu['WAKTU_PELAPORAN_KODE'] == '1'){
    			$categories[] = $curr_year;
    			//unset($series);
    			$formatted_data = array();
    			foreach ($getDataHcLineIktByMstIkt as $key => $value) {
					if($value['BULAN_DUA_DIGIT'] == '12'){
    					if(!isset($formatted_data[$value['BULAN']])){
    						$formatted_data[$value['BULAN']] = $value['NILAI'];
    					}
    				}
    			}

    			$series[0]['type'] = $type_grafik_realisasi;	
				$series[0]['name'] = 'Realisasi';

				$data_nilai = array();
				$data_nilai_analisa = array();
				if(isset($formatted_data['12-'.$curr_year])){
					$data_nilai[] = (float)$formatted_data['12-'.$curr_year];
					$data_nilai_analisa = (float)$formatted_data['12-'.$curr_year];
				}
				else{
					$data_nilai[] = 0;
					$data_nilai_analisa = 0;
				}
				$series[0]['data'] = $data_nilai;

				$series[1]['type'] = $type_grafik_target;	
				$series[1]['name'] = 'Target';
				$series[1]['color'] = '#FF9655';
				$data_nilai = array();
				if(isset($standart_ikt_formatted['4'])){
					$data_nilai[] = (float)$standart_ikt_formatted['4'];
				}
				else{
					$data_nilai[] = 0;
				}

				$series[1]['data'] = $data_nilai;

				// $series[2]['type'] = 'column'; 
				// $series[2]['name'] = 'Analisa';
				// $series[2]['color'] = '#7CB342';

				// $series[2]['data'] = $data_nilai_analisa;
    		}
    		elseif($data_jenis_waktu['WAKTU_PELAPORAN_KODE'] == '2'){
    			$formatted_data = array();
    			$categories = array('Semester 1','Semester 2');
    			foreach ($getDataHcLineIktByMstIkt as $key => $value) {
    				if($value['BULAN_DUA_DIGIT'] == '06'){
    					if(!isset($formatted_data[$value['BULAN_DUA_DIGIT']])){
    						$formatted_data[$value['BULAN_DUA_DIGIT']] = $value['NILAI'];
    					}
    				}
    				elseif($value['BULAN_DUA_DIGIT'] == '12'){
    					if(!isset($formatted_data[$value['BULAN_DUA_DIGIT']])){
    						$formatted_data[$value['BULAN_DUA_DIGIT']] = $value['NILAI'];
    					}
    				}
    			}
    			$arr_tgl_semester = array('06','12');

    			$series[0]['type'] = $type_grafik_realisasi;	
				$series[0]['name'] = 'Realisasi';
				$data_nilai = array();
    			foreach ($arr_tgl_semester as $key => $index_bulan) {
       				if(isset($formatted_data[$index_bulan])){
						$data_nilai[] = (float)$formatted_data[$index_bulan];
					}
					else{
						$data_nilai[] = null;
					}
    			}
    			$series[0]['data'] = $data_nilai;
    			$data_nilai_analisa_raw = $data_nilai;
    			$series[1]['type'] = $type_grafik_target; 
    			$series[1]['name'] = 'Target';
    			$series[1]['color'] = '#FF9655';
				// $series[1]['lineWidth'] = 0;
			 	// $series[1]['states']['hover']['lineWidthPlus'] = 0;
    			$arr_tgl_semester = array('6','12');
    			$data_nilai = array();
    			$data_nilai_analisa_processed = array();
    			if($data_periode_analisa['PERIODE_ANALISA_KODE'] == '1'){
    				foreach ($arr_tgl_semester as $key => $index_standart_ikt_formatted) {
    					if($index_standart_ikt_formatted == '12'){
    						if(isset($standart_ikt_formatted['4'])){
								$data_nilai[] = (float)$standart_ikt_formatted['4'];
							}
							else{
								$data_nilai[] = 0;
							}
    					}
    					else{
    						$data_nilai[] = null;
    					}
    				}
    				//proses analisa
			    	if($data_metode_analisa['METODE_ANALISA_KODE'] == '1'){
						$nilai = 0;
						foreach ($data_nilai_analisa_raw as $key => $value) {
							$nilai+=(float)$value;
						}
						$data_nilai_analisa_processed[] = 0;
						$data_nilai_analisa_processed[] = (float)$nilai;
					}
					elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '2'){
						$nilai = 0;
						foreach ($data_nilai_analisa_raw as $key => $value) {
							$nilai+=(float)$value;
						}
						$pembagi = (int)(count($data_nilai_analisa_raw));
						$nilai = $nilai/$pembagi;
						$data_nilai_analisa_processed[] = 0;
						$data_nilai_analisa_processed[] = (float)$nilai;
					}
					elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '3'){
						$nilai = 0;
						foreach ($data_nilai_analisa_raw as $key => $value) {
							$value = (float)$value;
							if($nilai < $value){
								$nilai = $value;
							}
						}
						$data_nilai_analisa_processed[] = 0;
						$data_nilai_analisa_processed[] = (float)$nilai;
					}
					elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '4'){
						$nilai = 0;
						foreach ($data_nilai_analisa_raw as $key => $value) {
							$value = (float)$value;
							if($value != 0 AND $value != NULL){
								$nilai = $value;
							}
						}
						$data_nilai_analisa_processed[] = 0;
						$data_nilai_analisa_processed[] = (float)$nilai;
					}
    			}
    			elseif($data_periode_analisa['PERIODE_ANALISA_KODE'] == '2'){
    				foreach ($arr_tgl_semester as $key => $index_standart_ikt_formatted) {
    					if($index_standart_ikt_formatted == '6' || $index_standart_ikt_formatted == '12'){
							if($index_standart_ikt_formatted == '6'){
    							$index_standart_ikt_formatted = '2';
    						}
    						elseif($index_standart_ikt_formatted == '12'){
    							$index_standart_ikt_formatted = '4';	
    						}
    						else{
    							$index_standart_ikt_formatted = 'randomcharzxc';
    						}
    						if(isset($standart_ikt_formatted[$index_standart_ikt_formatted])){
								$data_nilai[] = (float)$standart_ikt_formatted[$index_standart_ikt_formatted];
							}
							else{
								$data_nilai[] = 0;
							}
	    				}else{
							$data_nilai[] = null;
						}
					}
					//proses analisa
    				$data_nilai_analisa_processed = array();
			    	if($data_metode_analisa['METODE_ANALISA_KODE'] == '1'){
						foreach ($data_nilai_analisa_raw as $key => $value) {
							$data_nilai_analisa_processed[$key] = (float)$value;
						}
					}
					elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '2'){
						foreach ($data_nilai_analisa_raw as $key => $value) {
							$data_nilai_analisa_processed[$key] = (float)$value;
						}
					}
					elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '3'){
						foreach ($data_nilai_analisa_raw as $key => $value) {
							$data_nilai_analisa_processed[$key] = (float)$value;
						}
					}
					elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '4'){
						foreach ($data_nilai_analisa_raw as $key => $value) {
							$data_nilai_analisa_processed[$key] = (float)$value;
						}
					}

    			}
				else{
    				$msg = 'Grafik tidak dapat menyajikan target karena periode analisa belum disetting atau sudah disetting tetapi melebihi waktu pelaporan. Setting ada di master ikt rs.';
    			}
    			$series[1]['data'] = $data_nilai;

    // 			$series[2]['type'] = 'column'; 
				// $series[2]['name'] = 'Analisa';
				// $series[2]['color'] = '#7CB342';
				// $series[2]['data'] = $data_nilai_analisa_processed;
    		}
    		elseif($data_jenis_waktu['WAKTU_PELAPORAN_KODE'] == '3'){
				$categories = array('Triwulan 1','Triwulan 2','Triwulan 3','Triwulan 4');
    			$formatted_data = array();
    			foreach ($getDataHcLineIktByMstIkt as $key => $value) {
    				if($value['BULAN_DUA_DIGIT'] == '03'){
    					if(!isset($formatted_data[$value['BULAN_DUA_DIGIT']])){
    						$formatted_data[$value['BULAN_DUA_DIGIT']] = $value['NILAI'];
    					}
    				}
    				elseif($value['BULAN_DUA_DIGIT'] == '06'){
    					if(!isset($formatted_data[$value['BULAN_DUA_DIGIT']])){
    						$formatted_data[$value['BULAN_DUA_DIGIT']] = $value['NILAI'];
    					}
    				}
    				elseif($value['BULAN_DUA_DIGIT'] == '09'){
    					if(!isset($formatted_data[$value['BULAN_DUA_DIGIT']])){
    						$formatted_data[$value['BULAN_DUA_DIGIT']] = $value['NILAI'];
    					}
    				}
    				elseif($value['BULAN_DUA_DIGIT'] == '12'){
    					if(!isset($formatted_data[$value['BULAN_DUA_DIGIT']])){
    						$formatted_data[$value['BULAN_DUA_DIGIT']] = $value['NILAI'];
    					}
    				}
    			}
    			$arr_tgl_triwulan = array('03','06','09','12');

    			$series[0]['type'] = $type_grafik_realisasi;
    			$series[0]['name'] = 'Realisasi';
    			$data_nilai = array();
    			foreach ($arr_tgl_triwulan as $key => $index_bulan) {
					if(isset($formatted_data[$index_bulan])){
						$data_nilai[] = (float)$formatted_data[$index_bulan];
					}
					else{
						$data_nilai[] = null;
					}
    			}
    			$series[0]['data'] = $data_nilai;
    			$data_nilai_analisa_raw = $data_nilai;

    			$series[1]['type'] = $type_grafik_target; 
    			$series[1]['name'] = 'Target';
    			$series[1]['color'] = '#FF9655';
				//$series[1]['lineWidth'] = 0;
			    //$series[1]['states']['hover']['lineWidthPlus'] = 0;

    			$arr_tgl_semester = array('3','6','9','12');
    			$data_nilai = array();
    			if($data_periode_analisa['PERIODE_ANALISA_KODE'] == '1'){
    				foreach ($arr_tgl_semester as $key => $index_standart_ikt_formatted) {
    					if($index_standart_ikt_formatted == '12'){
    						if(isset($standart_ikt_formatted['4'])){
								$data_nilai[] = (float)$standart_ikt_formatted['4'];
							}
							else{
								$data_nilai[] = 0;
							}
    					}
    					else{
    						$data_nilai[] = null;
    					}
    				}		

    				$data_nilai_analisa_processed = array();
			    	if($data_metode_analisa['METODE_ANALISA_KODE'] == '1'){
						$nilai = 0;
						foreach ($data_nilai_analisa_raw as $key => $value) {
							$nilai+=(float)$value;
						}
						foreach ($arr_tgl_semester as $key => $value) {
							if($value == '12'){
								$data_nilai_analisa_processed[] = (float)$nilai;
							}
							else{
								$data_nilai_analisa_processed[] = 0;
							}
						}
					}
					elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '2'){
						$nilai = 0;
						foreach ($data_nilai_analisa_raw as $key => $value) {
							$nilai+=(float)$value;
						}
						$pembagi = (int)(count($data_nilai_analisa_raw));
						$nilai = $nilai/$pembagi;
						foreach ($arr_tgl_semester as $key => $value) {
							if($value == '12'){
								$data_nilai_analisa_processed[] = (float)$nilai;
							}
							else{
								$data_nilai_analisa_processed[] = 0;
							}
						}
					}
					elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '3'){
						$nilai = 0;
						foreach ($data_nilai_analisa_raw as $key => $value) {
							$value = (float)$value;
							if($nilai < $value){
								$nilai = $value;
							}
						}
						foreach ($arr_tgl_semester as $key => $value) {
							if($value == '12'){
								$data_nilai_analisa_processed[] = (float)$nilai;
							}
							else{
								$data_nilai_analisa_processed[] = 0;
							}
						}
					}
					elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '4'){
						$nilai = 0;
						foreach ($data_nilai_analisa_raw as $key => $value) {
							$value = (float)$value;
							if($value != 0 AND $value != NULL){
								$nilai = $value;
							}
						}
						foreach ($arr_tgl_semester as $key => $value) {
							if($value == '12'){
								$data_nilai_analisa_processed[] = (float)$nilai;
							}
							else{
								$data_nilai_analisa_processed[] = 0;
							}
						}
					}		
    			}
    			elseif($data_periode_analisa['PERIODE_ANALISA_KODE'] == '2'){
    				foreach ($arr_tgl_semester as $key => $index_standart_ikt_formatted) {
    					if($index_standart_ikt_formatted == '6' || $index_standart_ikt_formatted == '12'){
							if($index_standart_ikt_formatted == '6'){
    							$index_standart_ikt_formatted = '2';
    						}
    						elseif($index_standart_ikt_formatted == '12'){
    							$index_standart_ikt_formatted = '4';	
    						}
    						else{
    							$index_standart_ikt_formatted = 'randomcharzxc';
    						}
    						if(isset($standart_ikt_formatted[$index_standart_ikt_formatted])){
								$data_nilai[] = (float)$standart_ikt_formatted[$index_standart_ikt_formatted];
							}
							else{
								$data_nilai[] = 0;
							}
	    				}else{
							$data_nilai[] = null;
						}
					}
					$data_nilai_analisa_processed = array();
			    	if($data_metode_analisa['METODE_ANALISA_KODE'] == '1'){
						$nilai = 0;
						foreach ($arr_tgl_semester as $key => $value) {
							$nilai+=$data_nilai_analisa_raw[$key];
							if($value == '6'){
								$data_nilai_analisa_processed[] = (float)$nilai;
							}
							elseif($value == '12'){
								$data_nilai_analisa_processed[] = (float)$nilai;
							}
							else{
								$data_nilai_analisa_processed[] = 0;
							}
						}
					}
					elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '2'){
						$nilai = 0;
						foreach ($arr_tgl_semester as $key => $value) {
							$nilai+=$data_nilai_analisa_raw[$key];
							if($value == '6'){
								$rata_rata = $nilai/2;
								$data_nilai_analisa_processed[] = (float)$rata_rata;
							}
							elseif($value == '12'){
								$rata_rata = $nilai/4;
								$data_nilai_analisa_processed[] = (float)$rata_rata;
							}
							else{
								$data_nilai_analisa_processed[] = 0;
							}
						}
					}
					elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '3'){
						$nilai = 0;
						foreach ($arr_tgl_semester as $key => $value) {
							$pembanding = (float)$data_nilai_analisa_raw[$key];
							if($nilai < $pembanding){
								$nilai = $pembanding;
							}
							if($value == '6' || $value == '12'){
								$data_nilai_analisa_processed[] = (float)$nilai;
							}
							else{
								$data_nilai_analisa_processed[] = 0;
							}
						}
					}
					elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '4'){
						$nilai = 0;
						foreach ($arr_tgl_semester as $key => $value) {
							if($data_nilai_analisa_raw[$key] != 0 AND $data_nilai_analisa_raw[$key] != NULL){
								$nilai = $data_nilai_analisa_raw[$key];
							}
							if($value == '6' || $value == '12'){									
								$data_nilai_analisa_processed[] = (float)$nilai;
							}
							else{
								$data_nilai_analisa_processed[] = 0;
							}
						}
					}

    			}
    			elseif($data_periode_analisa['PERIODE_ANALISA_KODE'] == '3'){
    				foreach ($arr_tgl_semester as $key => $index_standart_ikt_formatted) {
    					if($index_standart_ikt_formatted == '3' || $index_standart_ikt_formatted == '6' || $index_standart_ikt_formatted == '9' || $index_standart_ikt_formatted == '12'){
							if($index_standart_ikt_formatted == '3'){
	    						$index_standart_ikt_formatted = '1';
	    					}
	    					elseif($index_standart_ikt_formatted == '6'){
	    						$index_standart_ikt_formatted = '2';
	    					}
	    					if($index_standart_ikt_formatted == '9'){
	    						$index_standart_ikt_formatted = '3';
	    					}
	    					elseif($index_standart_ikt_formatted == '12'){
								$index_standart_ikt_formatted = '4';
	    					}
	    					if(isset($standart_ikt_formatted[$index_standart_ikt_formatted])){
								$data_nilai[] = (float)$standart_ikt_formatted[$index_standart_ikt_formatted];
							}
							else{
								$data_nilai[] = 0;
							}
    					}else{
    						$data_nilai[] = null;
    					}
    					
    				}

    				$data_nilai_analisa_processed = array();
    				if($data_metode_analisa['METODE_ANALISA_KODE'] == '1'){
    					$nilai = 0;
    					foreach ($arr_tgl_semester as $key => $value) {
    						$nilai+=$data_nilai_analisa_raw[$key];
    						$data_nilai_analisa_processed[] = (float)$nilai;
    					}
    				}
    				elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '2'){
    					$nilai = 0;
    					foreach ($arr_tgl_semester as $key => $value) {
    						if($data_nilai_analisa_raw[$key] != NULL){
    							$nilai+=$data_nilai_analisa_raw[$key];
    						}
    						if($nilai != 0){
    							$pembagi = (int)$key + 1 ;
    							$nilai = (float)$nilai/(float)$pembagi;
    						}
    						$data_nilai_analisa_processed[] = (float)$nilai;
    					}
    				}
    				elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '3'){
    					$nilai = 0;
    					foreach ($arr_tgl_semester as $key => $value) {
    						if($data_nilai_analisa_raw[$key] != NULL){
    							if($nilai < $data_nilai_analisa_raw[$key]){
	    							$nilai = (float)$data_nilai_analisa_raw[$key];
	    						}
    						}
    						
    						$data_nilai_analisa_processed[] = (float)$nilai;
						}
    				}
    			}
    			else{
    				$msg = 'Grafik tidak dapat menyajikan target karena periode analisa belum disetting atau sudah disetting tetapi melebihi waktu pelaporan. Setting ada di master ikt rs.';
    			}

    			$series[1]['data'] = $data_nilai;
    			
    // 			$series[2]['type'] = 'column'; 
				// $series[2]['name'] = 'Analisa';
				// $series[2]['color'] = '#7CB342';
				// $series[2]['data'] = $data_nilai_analisa_processed;

    		}
    		elseif($data_jenis_waktu['WAKTU_PELAPORAN_KODE'] == '4'){
    			$categories = array();
				foreach ($arr_bulan_text as $key => $value) {
					$categories[] = $value;
				}
				$formatted_data = array();
    			foreach ($getDataHcLineIktByMstIkt as $key => $value) {
    				if( !isset($formatted_data[$value['BULAN_DUA_DIGIT']]) ){
    					$formatted_data[$value['BULAN_DUA_DIGIT']] = $value['NILAI'];
    				}
    			}
    			$series[0]['type'] = $type_grafik_realisasi; 
    			$series[0]['name'] = 'Realisasi';
    			$data_nilai = array();

    			foreach ($arr_bulan as $key => $index_bulan) {
					if(isset($formatted_data[$index_bulan])){
						$data_nilai[] = (float)$formatted_data[$index_bulan];
					}
					else{
						$data_nilai[] = null;
					}
    			}
    			$series[0]['data'] = $data_nilai;
    			$data_nilai_analisa_raw = $data_nilai;


    			$series[1]['type'] = $type_grafik_target; 
    			$series[1]['name'] = 'Target';
    			$series[1]['color'] = '#FF9655';
				// $series[1]['lineWidth'] = 0;
			 //    $series[1]['states']['hover']['lineWidthPlus'] = 0;

    			$arr_tgl_semester = array('1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12');
    			$data_nilai = array();
    			if($data_periode_analisa['PERIODE_ANALISA_KODE'] == '1'){
    				foreach ($arr_tgl_semester as $key => $index_standart_ikt_formatted) {
    					if($index_standart_ikt_formatted == '12'){
    						if(isset($standart_ikt_formatted['4'])){
								$data_nilai[] = (float)$standart_ikt_formatted['4'];
							}
							else{
								$data_nilai[] = 0;
							}
    					}
    					else{
    						$data_nilai[] = null;
    					}
    				}
    				$data_nilai_analisa_processed = array();
			    	if($data_metode_analisa['METODE_ANALISA_KODE'] == '1'){
						$nilai = 0;
						foreach ($arr_tgl_semester as $key => $value) {
							$nilai+=$data_nilai_analisa_raw[$key];
							if($value == '12'){
								$data_nilai_analisa_processed[] = (float)$nilai;
							}
							else{
								$data_nilai_analisa_processed[] = 0;
							}
						}
					}
					elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '2'){
						$nilai = 0;
						foreach ($arr_tgl_semester as $key => $value) {
							$nilai+=$data_nilai_analisa_raw[$key];
							if($value == '12'){
								$rata_rata = $nilai/12;
								$data_nilai_analisa_processed[] = (float)$rata_rata;
							}
							else{
								$data_nilai_analisa_processed[] = 0;
							}
						}
					}
					elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '3'){
						$nilai = 0;
						foreach ($arr_tgl_semester as $key => $value) {
							$pembanding = (float)$data_nilai_analisa_raw[$key];
							if($nilai < $pembanding){
								$nilai = $pembanding;
							}
							if($value == '12'){
								$data_nilai_analisa_processed[] = (float)$nilai;
							}
							else{
								$data_nilai_analisa_processed[] = 0;
							}
						}
					}
					elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '4'){
						$nilai = 0;
						foreach ($arr_tgl_semester as $key => $value) {
							if($data_nilai_analisa_raw[$key] != 0 AND $data_nilai_analisa_raw[$key] != NULL){
								$nilai = $data_nilai_analisa_raw[$key];
							}
							if($value == '12'){									
								$data_nilai_analisa_processed[] = (float)$nilai;
							}
							else{
								$data_nilai_analisa_processed[] = 0;
							}
						}
					}
    			}
    			elseif($data_periode_analisa['PERIODE_ANALISA_KODE'] == '2'){
    				foreach ($arr_tgl_semester as $key => $index_standart_ikt_formatted) {
    					if($index_standart_ikt_formatted == '6' || $index_standart_ikt_formatted == '12'){
    						if($index_standart_ikt_formatted == '6'){
    							$index_standart_ikt_formatted = '2';
    						}
    						elseif($index_standart_ikt_formatted == '12'){
    							$index_standart_ikt_formatted = '4';	
    						}
    						else{
    							$index_standart_ikt_formatted = 'randomcharzxc';
    						}
    						if(isset($standart_ikt_formatted[$index_standart_ikt_formatted])){
								$data_nilai[] = (float)$standart_ikt_formatted[$index_standart_ikt_formatted];
							}
							else{
								$data_nilai[] = 0;
							}
    					}
    					else{
    						$data_nilai[] = null;
    					}
    				}
    				$data_nilai_analisa_processed = array();
			    	if($data_metode_analisa['METODE_ANALISA_KODE'] == '1'){
						$nilai = 0;
						foreach ($arr_tgl_semester as $key => $value) {
							$nilai+=$data_nilai_analisa_raw[$key];
							if($value == '6'){
								$data_nilai_analisa_processed[] = (float)$nilai;
							}
							elseif($value == '12'){
								$data_nilai_analisa_processed[] = (float)$nilai;
							}
							else{
								$data_nilai_analisa_processed[] = 0;
							}
						}
					}
					elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '2'){
						$nilai = 0;
						foreach ($arr_tgl_semester as $key => $value) {
							$nilai+=$data_nilai_analisa_raw[$key];
							if($value == '6'){
								$rata_rata = $nilai/6;
								$data_nilai_analisa_processed[] = (float)$rata_rata;
							}
							elseif($value == '12'){
								$rata_rata = $nilai/12;
								$data_nilai_analisa_processed[] = (float)$rata_rata;
							}
							else{
								$data_nilai_analisa_processed[] = 0;
							}
						}
					}
					elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '3'){
						$nilai = 0;
						foreach ($arr_tgl_semester as $key => $value) {
							$pembanding = (float)$data_nilai_analisa_raw[$key];
							if($nilai < $pembanding){
								$nilai = $pembanding;
							}
							if($value == '6' || $value == '12'){
								$data_nilai_analisa_processed[] = (float)$nilai;
							}
							else{
								$data_nilai_analisa_processed[] = 0;
							}
						}
					}
					elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '4'){
						$nilai = 0;
						foreach ($arr_tgl_semester as $key => $value) {
							if($data_nilai_analisa_raw[$key] != 0 AND $data_nilai_analisa_raw[$key] != NULL){
								$nilai = $data_nilai_analisa_raw[$key];
							}
							if($value == '6' || $value == '12'){									
								$data_nilai_analisa_processed[] = (float)$nilai;
							}
							else{
								$data_nilai_analisa_processed[] = 0;
							}
						}
					}
    			}
    			elseif($data_periode_analisa['PERIODE_ANALISA_KODE'] == '3'){
    				foreach ($arr_tgl_semester as $key => $index_standart_ikt_formatted) {
    					if($index_standart_ikt_formatted == '3' || $index_standart_ikt_formatted == '6' || $index_standart_ikt_formatted == '9' || $index_standart_ikt_formatted == '12'){
							if($index_standart_ikt_formatted == '3'){
	    						$index_standart_ikt_formatted = '1';
	    					}
	    					elseif($index_standart_ikt_formatted == '6'){
	    						$index_standart_ikt_formatted = '2';
	    					}
	    					if($index_standart_ikt_formatted == '9'){
	    						$index_standart_ikt_formatted = '3';
	    					}
	    					elseif($index_standart_ikt_formatted == '12'){
								$index_standart_ikt_formatted = '4';
	    					}
	    					if(isset($standart_ikt_formatted[$index_standart_ikt_formatted])){
								$data_nilai[] = (float)$standart_ikt_formatted[$index_standart_ikt_formatted];
							}
							else{
								$data_nilai[] = 0;
							}
    					}else{
    						$data_nilai[] = null;
    					}
    					
    				}
    				$data_nilai_analisa_processed = array();
			    	if($data_metode_analisa['METODE_ANALISA_KODE'] == '1'){
						$nilai = 0;
						foreach ($arr_tgl_semester as $key => $value) {
							$nilai+=$data_nilai_analisa_raw[$key];
							if($value == '3'){
								$data_nilai_analisa_processed[] = (float)$nilai;
							}
							elseif($value == '6'){
								$data_nilai_analisa_processed[] = (float)$nilai;
							}
							elseif($value == '9'){
								$data_nilai_analisa_processed[] = (float)$nilai;
							}
							elseif($value == '12'){
								$data_nilai_analisa_processed[] = (float)$nilai;
							}
							else{
								$data_nilai_analisa_processed[] = 0;
							}
						}
					}
					elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '2'){
						$nilai = 0;
						foreach ($arr_tgl_semester as $key => $value) {
							$nilai+=$data_nilai_analisa_raw[$key];
							if($value == '3'){
								$rata_rata = $nilai/3;
								$data_nilai_analisa_processed[] = (float)$rata_rata;
							}
							elseif($value == '6'){
								$rata_rata = $nilai/6;
								$data_nilai_analisa_processed[] = (float)$rata_rata;
							}
							elseif($value == '9'){
								$rata_rata = $nilai/9;
								$data_nilai_analisa_processed[] = (float)$rata_rata;
							}
							elseif($value == '12'){
								$rata_rata = $nilai/12;
								$data_nilai_analisa_processed[] = (float)$rata_rata;
							}
							else{
								$data_nilai_analisa_processed[] = 0;
							}
						}
					}
					elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '3'){
						$nilai = 0;
						foreach ($arr_tgl_semester as $key => $value) {
							$pembanding = (float)$data_nilai_analisa_raw[$key];
							if($nilai < $pembanding){
								$nilai = $pembanding;
							}
							if($value == '3' || $value == '6' || $value == '9' || $value == '12'){
								$data_nilai_analisa_processed[] = (float)$nilai;
							}
							else{
								$data_nilai_analisa_processed[] = 0;
							}
						}

					}
					elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '4'){
						$input_terakhir = 0;
						foreach ($arr_tgl_semester as $key => $value) {
							if($data_nilai_analisa_raw[$key] != 0 AND $data_nilai_analisa_raw[$key] != NULL){
								$input_terakhir = (float)$data_nilai_analisa_raw[$key];
							}
							if($value == '3' || $value == '6' || $value == '9' || $value == '12'){									
								$data_nilai_analisa_processed[] = (float)$input_terakhir;
							}
							else{
								$data_nilai_analisa_processed[] = 0;	
							}
						}
						//echo '<pre>'; var_dump($data_nilai_analisa_raw); echo '</pre>'; die();
					}
    			}
    			elseif($data_periode_analisa['PERIODE_ANALISA_KODE'] == '4'){
    				foreach ($arr_tgl_semester as $key => $index_standart_ikt_formatted) {
    					if(isset($standart_ikt_formatted[$index_standart_ikt_formatted])){
							$data_nilai[] = (float)$standart_ikt_formatted[$index_standart_ikt_formatted];
						}
						else{
							$data_nilai[] = 0;
						}
    				}
    				$data_nilai_analisa_processed = array();
    				if($data_metode_analisa['METODE_ANALISA_KODE'] == '1'){
    					$nilai = 0;
    					foreach ($arr_tgl_semester as $key => $value) {
    						$nilai+=$data_nilai_analisa_raw[$key];
    						$data_nilai_analisa_processed[] = (float)$nilai;
    					}
    				}
    				elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '2'){
    					$nilai = 0;
    					foreach ($arr_tgl_semester as $key => $value) {
    						if($data_nilai_analisa_raw[$key] != NULL){
    							$nilai+=$data_nilai_analisa_raw[$key];
    						}
    						if($nilai != 0){
    							$pembagi = (int)$key + 1 ;
    							$nilai = (float)$nilai/(float)$pembagi;
    						}
    						$data_nilai_analisa_processed[] = (float)$nilai;
    					}
    				}
    				elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '3'){
    					$nilai = 0;
    					foreach ($arr_tgl_semester as $key => $value) {
    						if($data_nilai_analisa_raw[$key] != NULL){
    							if($nilai < $data_nilai_analisa_raw[$key]){
	    							$nilai = (float)$data_nilai_analisa_raw[$key];
	    						}
    						}
    						
    						$data_nilai_analisa_processed[] = (float)$nilai;
						}
    				}
    				elseif($data_metode_analisa['METODE_ANALISA_KODE'] == '4'){
    					$nilai = 0;
    					foreach ($arr_tgl_semester as $key => $value) {
    						if($data_nilai_analisa_raw[$key] != 0 AND $data_nilai_analisa_raw[$key] != NULL){
    							$nilai = $data_nilai_analisa_raw[$key];
    						}
    						$data_nilai_analisa_processed[] = (float)$nilai;
						}
    				}
    				
    			}
    			else{
    				$msg = 'Grafik tidak dapat menyajikan target karena periode analisa belum disetting atau sudah disetting tetapi melebihi waktu pelaporan. Setting ada di master ikt rs.';
    			} 

    			$series[1]['data'] = $data_nilai;

    // 			$series[2]['type'] = 'column'; 
				// $series[2]['name'] = 'Analisa';
				// $series[2]['color'] = '#7CB342';
				// $series[2]['data'] = $data_nilai_analisa_processed;
    		}
    	}

		echo json_encode(array('data_series'=>$series, 'categories'=>$categories, 'title'=>'GRAFIK REALISASI', 'subtitle'=>$nama_ikt_rs, 'msg'=>$msg));
    }

    public function loadDataHcIktByMstIkt()
    {
    	$id_mst_ikt_rs = $this->input->post('id_mst_ikt_rs');
		$tahun = $this->input->post('tahun');
		$result = $this->input_ikt_rs_model->loadDataHcIktByMstIkt($id_mst_ikt_rs, $tahun);
    }

    public function loadDataHcIktByMstIktBackup()
    {
		$id_mst_ikt_rs = $this->input->post('id_mst_ikt_rs');
		$jenis_waktu_hc = $this->input->post('jenis_waktu_hc');

		$number_last_month = 3;
		if($jenis_waktu_hc == 'semester'){
			$number_last_month = 6;
		}
		if($jenis_waktu_hc != 'triWulan' AND $jenis_waktu_hc != 'semester'){
			$result = array();
			$msg = 'Terjadi kesalahan. Grafik tidak dapat diproses. Jenis waktu bukan triwulan atau semester.';
		}
		else{
			$result = $this->input_ikt_rs_model->loadDataHcIktByMstIktBackup($id_mst_ikt_rs, $jenis_waktu_hc);
			if($result){
				$msg = '';
			}
			else{
				$msg = 'Data nilai pada bulan yang dimaksud belum diinput.';
			}	
		}

		$formatted_data = array();
		foreach ($result as $key => $value) {
			$nilai = (float)$value['NILAI'];
			if(isset($formatted_data[$value['BULAN']])){
				$formatted_data[$value['BULAN']] += $nilai;
			}
			else{
				$formatted_data[$value['BULAN']] = $nilai;
			}
		}

		$last_some_months = array_map(
			function($offset){
			    return date("m-Y", strtotime("$offset months"));
			}, range(-($number_last_month),-1)
		);

		//echo '<pre>'; var_dump($last_some_months); echo '</pre>'; die();

		$arr_bulan = array(
			'01'=>'Januari',
			'02'=>'Februari',
			'03'=>'Maret',
			'04'=>'April',
			'05'=>'Mei',
			'06'=>'Juni',
			'07'=>'Juli',
			'08'=>'Agustus',
			'09'=>'September',
			'10'=>'Oktober',
			'11'=>'November',
			'12'=>'Desember',
		);

		$categories = array();
		$data = array();
		// echo '<pre>'; var_dump($last_some_months); echo '</pre>'; 
		// echo '<pre>'; var_dump($formatted_data); echo '</pre>'; die();
		foreach ($last_some_months as $key => $value) {
			$exp = explode('-', $value);
			$month_text = $arr_bulan[$exp[0]];
			$year = $exp[1];
			$categories[] = $month_text.' '.$year; 
			if(isset($formatted_data[$value])){
				$data[] = (float)$formatted_data[$value];
			}else{
				$data[] = 0;
			}
		}

		$return = array(
			'categories'=>$categories,
			'series'=>array(
				array(
					'name'=>'Nilai',
					'data'=>$data
				)
			)
		);
		//echo '<pre>'; var_dump($return); echo '</pre>'; die();


		echo json_encode(array('data_series'=>$return['series'], 'categories'=>$return['categories'], 'title'=>'GRAFIK NILAI', 'msg'=>$msg));
    }
    public function getNavMstIktRs()
    {
    	$tahun = $this->input->post('tahun');
    	$id_parent = $this->input->post('id_parent');
    	$kategori_ikt = $this->input_ikt_rs_model->getMstIktByTahun($tahun, $id_parent);
    	foreach ($kategori_ikt as $key => $value) {
    		echo '<li role="presentation">
		  		<a class="segment-tab" id="'.$value['MIKTRS_KODE'].'" aria-controls="home" role="tab" data-toggle="tab" href="#template-body">'.$value['MIKTRS_NAMA'].'</a>
		  	</li>';
    	}
    	if(!$kategori_ikt){
    		echo '<li role="presentation">
		  		<a class="segment-tab" aria-controls="home" role="tab" data-toggle="tab" href="#template-body">Kategori IKT Tahun '.$tahun.' belum disetting.</a>
		  		</li>';
    	}
    }
    public function verifInputIkt()
    {
    	$post['idTransIkt'] = $this->input->post('idTransIkt');
    	$post['catatanVerif'] = $this->input->post('catatanVerif');
    	$post['statusVerif'] = $this->input->post('statusVerif');
    	$post['user'] = $this->user;

    	$this->load->library('form_validation');

        $this->form_validation->set_rules('idTransIkt', '', 'trim|required|callback_is_exist_trans_ikt');
        if($post['statusVerif'] != '0'){
	        $this->form_validation->set_rules('catatanVerif', 'Catatan', 'trim|required');
        } 
        
        $this->form_validation->set_message('required', '{field} Harus Diisi');

        if ($this->form_validation->run() == FALSE)
        {
            $return = array(
                'status'=>FALSE,
                'msg'=>validation_errors(),
                'data'=>array()
            );

        }
        else
        {
            $simpan = $this->input_ikt_rs_model->verifInputIkt($post);
            if($simpan){
                $data = $this->loadDTTransIkt('array');
                $return = array(
                    'status'=>TRUE,
                    'msg'=>'Berhasil Verif',
                    'data'=>$data
                );
            }
            else{
                $return = array(
                    'status'=>FALSE,
                    'msg'=>'Gagal Verif. Mohon maaf terjadi kesalahan saat proses simpan.',
                    'data'=>array()
                );
            }
        }
        echo json_encode($return);
    }

	public function is_exist_trans_ikt($str)
    {
        $idTransIkt = $this->input->post('idTransIkt');
        if($idTransIkt){
        	$isExistTransIkt = $this->input_ikt_rs_model->isExistTransIkt($idTransIkt);
	        if (!$isExistTransIkt)
	        {
	                $this->form_validation->set_message('is_exist_trans_ikt', 'GAGAL VERIF ! Transaksi IKT tidak ditemukan. Muat ulang halaman');
	                return FALSE;
	        }
	        else
	        {
	                return TRUE;
	        }
        }
        else{
        	$this->form_validation->set_message('is_exist_trans_ikt', 'GAGAL VERIF ! Transaksi IKT tidak ditemukan. Muat ulang halaman');
	                return FALSE;
        }
    }
    public function batalVerifInputIkt()
    {
		$post['tahun'] = $this->input->post('tahun');
		$post['id_mst_ikt_rs'] = $this->input->post('id_mst_ikt_rs');
		$post['id_trans_ikt'] = $this->input->post('id_trans_ikt');
		$post['user'] = $this->user;

		$return = array(
			'data'=>array(),
			'msg'=>'GAGAL MELAKUKAN BATAL VERIF. MOHON MUAT ULANG HALAMAN.',
			'status'=>FALSE
		);
		if($post['id_trans_ikt']){
			$batalVerifInputIkt = $this->input_ikt_rs_model->batalVerifInputIkt($post);
			if($batalVerifInputIkt){
				$data = $this->loadDTTransIkt('array');
                $return = array(
                    'status'=>TRUE,
                    'msg'=>'Berhasil Batal Verif',
                    'data'=>$data
                );
			}
		}
		echo json_encode($return);
    }
    public function getParentMstIktRs()
    {
    	$kategori_ikt = $this->input->post('kategori_ikt');
    	$tahun = $this->input->post('tahun');
		
    	$parent_mst_ikt = $this->input_ikt_rs_model->getParentMstIktRs($kategori_ikt, $tahun);
    	foreach ($parent_mst_ikt as $key => $value) {
    		echo '<a class="btn nav_parent_mst_ikt" data-parent_mst_ikt="'.$value['MIKTRS_KODE'].'">'.$value['MIKTRS_NAMA'].'</a>';
    	}
    	if(!$parent_mst_ikt){
    		echo '<strong><p>TIDAK DITEMUKAN DATA PADA KATEGORI INI</p></strong>';
    	}
    }
    public function viewFileJustifikasi($id)
    {
    	// $id = $this->input->post('id');
    	$img_justifikasi = $this->input_ikt_rs_model->getFileJustifikasi($id);

    	if($img_justifikasi){
				$mediaType = $this->getMediaType($img_justifikasi);
				$content = @getContentFileServer('upload_justifikasi_ikt', $img_justifikasi, 'Content-Type: '. $mediaType);

				if(!$content) {
					echo 'File tidak ditemukan.';
				}
		}
		if(!$img_justifikasi){
			echo 'Belum ada file';
		}
    }
    public function viewFileKKP($id)
    {
    	// $id = $this->input->post('id');
    	$img_kkp = $this->input_ikt_rs_model->getFileKKP($id);

    	if($img_kkp){
				$mediaType = $this->getMediaType($img_kkp);
				$content = @getContentFileServer('upload_kkp_ikt', $img_kkp, 'Content-Type: '. $mediaType);

				if(!$content) {
					echo 'File tidak ditemukan.';
				}
		}
		if(!$img_kkp){
			echo 'Belum ada file';
		}
    }
    public function getFileType($namaFile) {
		$fileType = strtolower(substr(strrchr($namaFile, "."), 1));

		return $fileType;
	}

	public function getMediaType($namaFile) {
		$fileType = $this->getFileType($namaFile);
		if ($fileType == 'gif' || $fileType == 'png' || $fileType == 'jpg' || $fileType == 'jpeg' || $fileType == 'GIF' || $fileType == 'PNG' || $fileType == 'JPG' || $fileType == 'JPEG') {
			$mediaType = "image/$fileType";
		} else {
			$mediaType = "application/$fileType";
		}

		return $mediaType;
	}
	public function simpanJustifikasi()
	{
		//for loadDTTransIkt
		$tahun = $this->input->post('tahun');
		$id_mst_ikt_rs = $this->input->post('id_mst_ikt_rs');

		//for simpan justifikasi
		$params['idTransIktForJustifikasi'] = $this->input->post('idTransIktForJustifikasi');
		$params['catatanJustifikasi'] = $this->input->post('catatanJustifikasi');
		$params['namaFile'] = '';
		$params['isAnyFile'] = FALSE;
		$params['userid'] = $this->user;
		//$fileJustifikasi = $this->input->post('fileJustifikasi');

		$this->load->library('form_validation');

        $this->form_validation->set_rules('idTransIktForJustifikasi', 'Trans Ikt', 'trim|required');
        $this->form_validation->set_rules('catatanJustifikasi', 'Catatan Justifikasi', 'trim|required|max_length[4000]');

        $this->form_validation->set_message('required', '{field} Harus Diisi');
        $this->form_validation->set_message('max_length', '{field} Terlalu Panjang, mohon maksimalkan 3500 huruf');

	    if ($this->form_validation->run() == FALSE)
        {
        	$response = array(
				'status'=>FALSE,
				'msg'=>validation_errors(),
				'data'=>array()
			);

			echo json_encode($response);
			return FALSE;
        }

		$response = array(
			'status'=>FALSE,
			'msg'=>'Terjadi kesalahan.',
			'data'=>array()
		);

		if (!empty($_FILES['fileJustifikasi']['tmp_name'])) {
			$params['isAnyFile'] = TRUE;

			$dataServer = getSettingFileSharingServer('upload_justifikasi_ikt');

			if ($dataServer) {
				$file = $_FILES['fileJustifikasi'];
				$tmpFile = $file['tmp_name'];
				$fileName = strtotime('now').'_'.rand(1,9);

				$file_extension = pathinfo($_FILES["fileJustifikasi"]["name"], PATHINFO_EXTENSION);
				$fileName = $fileName.'.'.$file_extension;				

				$allowed_extension = array('gif', 'png', 'jpg', 'jpeg', 'GIF', 'PNG', 'JPG', 'JPEG', 'pdf', 'PDF');

				if(in_array($file_extension, $allowed_extension)){
					// put file to FTP server
					$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

					if ($putFile['status']) {
						$params['namaFile'] = $fileName;
					} else {
						$response['msg'] = $putFile['message'];
						echo json_encode($response);
						return FALSE;
					}
				}
				else{
					$status_simpan_file = FALSE;
					$response['msg'] = 'Gagal Simpan. Tipe file tidak diijinkan.';

					echo json_encode($response);
					return FALSE;
				}
			} else {
				$status_simpan_file = FALSE;
				$response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';

				echo json_encode($response);
				return FALSE;
			}
		}
		$simpan = $this->input_ikt_rs_model->simpanJustifikasi($params);
		// echo '<pre>'; var_dump($params); echo '</pre>'; die();
		if($simpan){
			$data = $this->loadDTTransIkt('array');
			$response = array(
				'status'=>TRUE,
				'msg'=>'Berhasil Simpan.',
				'data'=>$data
			);
		}
		else{
			$response['msg'] = 'Gagal simpan. Mohon maaf terjadi kesalahan saat proses simpan.';

			echo json_encode($response);
			return FALSE;
		}
		echo json_encode($response);
	}
	public function getNilaiByProsesStatusAmbilData()
	{
		$data['tahun'] = $this->input->post("tahun");
		$data['bulan_ikt'] = $this->input->post("bulan_ikt");
		$data['id_mst_ikt'] = $this->input->post("id_mst_ikt");

		$this->load->model(array('main/mst_ikt_rs_model'));
		$mst_ikt = $this->mst_ikt_rs_model->getMstIktById($data['id_mst_ikt']);
		$return = array(
			'msg'=>'',
			'status'=>FALSE,
			'nilai'=>0
		);
		if(!$mst_ikt){
			$return['msg'] = 'IKT tidak ditemukan, mohon muat ulang halaman';
			echo json_encode($return);
			return FALSE;
		}
		else{
			if($mst_ikt['WAKTU_PELAPORAN_KODE'] == '1'){
				if($mst_ikt['STATUS_AMBIL_DATA'] == '1'){// 1 =query, 2=ambil standart lain, 3=manual
					if($mst_ikt['QUERY_AMBIL_DATA']){
						$query = str_replace('#1#', $data['tahun'], $mst_ikt['QUERY_AMBIL_DATA']);
						$hasil_query = $this->input_ikt_rs_model->getOnlyDataByQuery($query);
						$return['msg'] = '';
						$return['status'] = TRUE;
						$return['nilai'] = $hasil_query;
					}
					else{
						$return['msg'] = 'Query belum diinputkan.';
					}
					echo json_encode($return);
					return FALSE;
				}
				if($mst_ikt['STATUS_AMBIL_DATA'] == '2'){
					$bulan_ikt_tahun = '12-'.$data['tahun'];
					$ikt_pemilik = $this->input_ikt_rs_model->getTransIktRsByMstIktBulan($data['id_mst_ikt'], $bulan_ikt_tahun);
					
					if($ikt_pemilik){
						$return['msg'] = '';
						$return['status'] = TRUE;
						$return['nilai'] = $ikt_pemilik['TIKTRS_NILAI'];
					}else{
						$ikt_std_lain = $this->input_ikt_rs_model->getTransIktRsByMstIktBulan($mst_ikt['IKT_LAIN_ACUAN'], $bulan_ikt_tahun);
						if($ikt_std_lain && !empty($ikt_std_lain['TIKTRS_NILAI'])){
							$return['msg'] = '';
							$return['status'] = TRUE;
							$return['nilai'] = $ikt_std_lain['TIKTRS_NILAI'];
						}
						else{
							$return['msg'] = '';
							$return['status'] = TRUE;
							$return['nilai'] = 0;
						}
					}
					echo json_encode($return);
					return FALSE;
				}
				if($mst_ikt['STATUS_AMBIL_DATA'] == '3'){
					$return['msg'] = '';
					$return['status'] = TRUE;
					echo json_encode($return);
					return FALSE;
				}
			}
			elseif($mst_ikt['WAKTU_PELAPORAN_KODE'] == '2'){
				if($data['bulan_ikt'] == 'semester1'){
					$bulan_ikt_semester = '06-'.$data['tahun'];
				}
				elseif($data['bulan_ikt'] == 'semester2'){
					$bulan_ikt_semester = '12-'.$data['tahun'];
				}
				else{
					$return['msg'] = 'Bulan IKT terindikasi mengalami kesalahan proses. Mohon muat ulang halaman sebelum menyimpan.';
					echo json_encode($return);
					return FALSE;
				}
				if($mst_ikt['STATUS_AMBIL_DATA'] == '1'){// 1 =query, 2=ambil standart lain, 3=manual
					if($mst_ikt['QUERY_AMBIL_DATA']){
						$query = str_replace('#1#', $bulan_ikt_semester, $mst_ikt['QUERY_AMBIL_DATA']);
						$hasil_query = $this->input_ikt_rs_model->getOnlyDataByQuery($query);
						$return['msg'] = '';
						$return['status'] = TRUE;
						$return['nilai'] = $hasil_query;
					}
					else{
						$return['msg'] = 'Query belum diinputkan.';
					}
					echo json_encode($return);
					return FALSE;
				}
				if($mst_ikt['STATUS_AMBIL_DATA'] == '2'){
					$ikt_pemilik = $this->input_ikt_rs_model->getTransIktRsByMstIktBulan($data['id_mst_ikt'], $bulan_ikt_semester);
					
					if($ikt_pemilik){
						$return['msg'] = '';
						$return['status'] = TRUE;
						$return['nilai'] = $ikt_pemilik['TIKTRS_NILAI'];
					}else{
						$ikt_std_lain = $this->input_ikt_rs_model->getTransIktRsByMstIktBulan($mst_ikt['IKT_LAIN_ACUAN'], $bulan_ikt_semester);
						if($ikt_std_lain && !empty($ikt_std_lain['TIKTRS_NILAI'])){
							$return['msg'] = '';
							$return['status'] = TRUE;
							$return['nilai'] = $ikt_std_lain['TIKTRS_NILAI'];
						}
						else{
							$return['msg'] = '';
							$return['status'] = TRUE;
							$return['nilai'] = 0;
						}
					}
					echo json_encode($return);
					return FALSE;
				}
				if($mst_ikt['STATUS_AMBIL_DATA'] == '3'){
					$return['msg'] = '';
					$return['status'] = TRUE;
					echo json_encode($return);
					return FALSE;
				}
			}
			elseif($mst_ikt['WAKTU_PELAPORAN_KODE'] == '3'){
				if($data['bulan_ikt'] == 'triwulan1'){
					$bulan_ikt_triwulan = '03-'.$data['tahun'];
				}
				elseif($data['bulan_ikt'] == 'triwulan2'){
					$bulan_ikt_triwulan = '06-'.$data['tahun'];
				}
				elseif($data['bulan_ikt'] == 'triwulan3'){
					$bulan_ikt_triwulan = '09-'.$data['tahun'];
				}
				elseif($data['bulan_ikt'] == 'triwulan4'){
					$bulan_ikt_triwulan = '12-'.$data['tahun'];
				}
				else{
					$return['msg'] = 'Bulan IKT terindikasi mengalami kesalahan proses. Mohon muat ulang halaman sebelum menyimpan.';
					echo json_encode($return);
					return FALSE;
				}

				if($mst_ikt['STATUS_AMBIL_DATA'] == '1'){// 1 =query, 2=ambil standart lain, 3=manual
					if($mst_ikt['QUERY_AMBIL_DATA']){
						$query = str_replace('#1#', $bulan_ikt_triwulan, $mst_ikt['QUERY_AMBIL_DATA']);
						$hasil_query = $this->input_ikt_rs_model->getOnlyDataByQuery($query);
						$return['msg'] = '';
						$return['status'] = TRUE;
						$return['nilai'] = $hasil_query;
					}
					else{
						$return['msg'] = 'Query belum diinputkan.';
					}
					echo json_encode($return);
					return FALSE;
				}
				if($mst_ikt['STATUS_AMBIL_DATA'] == '2'){
					$ikt_pemilik = $this->input_ikt_rs_model->getTransIktRsByMstIktBulan($data['id_mst_ikt'], $bulan_ikt_semester);
					
					if($ikt_pemilik){
						$return['msg'] = '';
						$return['status'] = TRUE;
						$return['nilai'] = $ikt_pemilik['TIKTRS_NILAI'];
					}else{
						$ikt_std_lain = $this->input_ikt_rs_model->getTransIktRsByMstIktBulan($mst_ikt['IKT_LAIN_ACUAN'], $bulan_ikt_semester);
						if($ikt_std_lain && !empty($ikt_std_lain['TIKTRS_NILAI'])){
							$return['msg'] = '';
							$return['status'] = TRUE;
							$return['nilai'] = $ikt_std_lain['TIKTRS_NILAI'];
						}
						else{
							$return['msg'] = '';
							$return['status'] = TRUE;
							$return['nilai'] = 0;
						}
					}
					echo json_encode($return);
					return FALSE;
				}
				if($mst_ikt['STATUS_AMBIL_DATA'] == '3'){
					$return['msg'] = '';
					$return['status'] = TRUE;
					echo json_encode($return);
					return FALSE;
				}
			}
			elseif($mst_ikt['WAKTU_PELAPORAN_KODE'] == '4'){
				if($mst_ikt['STATUS_AMBIL_DATA'] == '1'){// 1 =query, 2=ambil standart lain, 3=manual
					if($mst_ikt['QUERY_AMBIL_DATA']){
						$query = str_replace('#1#', $data['bulan_ikt'], $mst_ikt['QUERY_AMBIL_DATA']);
						$hasil_query = $this->input_ikt_rs_model->getOnlyDataByQuery($query);
						$return['msg'] = '';
						$return['status'] = TRUE;
						$return['nilai'] = $hasil_query;
					}
					else{
						$return['msg'] = 'Query belum diinputkan.';
					}
					echo json_encode($return);
					return FALSE;
				}
				if($mst_ikt['STATUS_AMBIL_DATA'] == '2'){
					$ikt_pemilik = $this->input_ikt_rs_model->getTransIktRsByMstIktBulan($data['id_mst_ikt'], $data['bulan_ikt']);
					
					if($ikt_pemilik){
						$return['msg'] = '';
						$return['status'] = TRUE;
						$return['nilai'] = $ikt_pemilik['TIKTRS_NILAI'];
					}else{
						$ikt_std_lain = $this->input_ikt_rs_model->getTransIktRsByMstIktBulan($mst_ikt['IKT_LAIN_ACUAN'], $data['bulan_ikt']);
						if($ikt_std_lain && !empty($ikt_std_lain['TIKTRS_NILAI'])){
							$return['msg'] = '';
							$return['status'] = TRUE;
							$return['nilai'] = $ikt_std_lain['TIKTRS_NILAI'];
						}
						else{
							$return['msg'] = '';
							$return['status'] = TRUE;
							$return['nilai'] = 0;
						}
					}
					echo json_encode($return);
					return FALSE;
				}
				if($mst_ikt['STATUS_AMBIL_DATA'] == '3'){
					$return['msg'] = '';
					$return['status'] = TRUE;
					echo json_encode($return);
					return FALSE;
				}
			}
			else{
				$return['msg'] = 'Waktu pelaporan master IKT belum diisi, anda dapat meminta diisikan waktu pelaporan dahulu.';
				echo json_encode($return);
				return FALSE;
			}
		}
	}
}