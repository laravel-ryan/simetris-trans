<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Created 06/06/2022
 * mulia
 * http://mantis.simetris.net/bt/view.php?id=5856
 */

class Dashboard_ikt_rs extends MY_Controller
{
    public function __construct(){
        parent::__construct();
        $this->menu['top_menu'] = TRUE;
        $this->menu['title'] = 'LAPORAN IKT MUTU';
        $this->menu['bootstrap3'] = TRUE;
        $this->menu['bootstrap3_simplex'] = TRUE;
        $this->load->model(array('main/input_ikt_rs_model','main/dashboard_ikt_rs_model'));
        $this->user = $this->session->userdata('userid');
    }

    public function index()
    {
        $data['title'] = $this->menu['title'];
        $this->render('main/view_dashboard_ikt_rs.php', $data, $this->menu, false);
    }
    public function getParentMstIktRs()
    {
    	$kategori_ikt = $this->input->post('kategori_ikt');

        $parent_mst_ikt = json_decode($request->body,1);
        $parent_mst_ikt = $this->dashboard_ikt_rs_model->get_parent_mst_ikt_rs($kategori_ikt);
    	foreach ($parent_mst_ikt as $key => $value) {
    		echo '<a class="btn btn-sm nav_parent_mst_ikt" data-parent_mst_ikt="'.$value['MIKTRS_KODE'].'">'.$value['MIKTRS_NAMA'].'</a>';
    	}
    	if(!$parent_mst_ikt){
    		echo '<strong><p>TIDAK DITEMUKAN DATA PADA KATEGORI INI</p></strong>';
    	}
    }
    public function getNavMstIktRs()
    {
    	$tahun = $this->input->post('tahun');
    	$id_parent = $this->input->post('id_parent');
    	
        $result = $this->dashboard_ikt_rs_model->get_mst_ikt_by_tahun($tahun, $id_parent);

    	foreach ($result as $key => $value) {
    		echo '<li role="presentation">
		  		<a class="segment-tab" id="'.$value['MIKTRS_KODE'].'" aria-controls="home" role="tab" data-toggle="tab" href="#template-body">'.$value['MIKTRS_NAMA'].'</a>
		  	</li>';
    	}
    	if(!$result){
    		echo '<li role="presentation">
		  		<a class="segment-tab" aria-controls="home" role="tab" data-toggle="tab" href="#template-body">Kategori IKT Tahun '.$tahun.' belum disetting.</a>
		  		</li>';
    	}
    }
    public function getTabContent()
    {
    	$id_mst_ikt_rs = $this->input->post('id');
    	$tahun = $this->input->post('tahun');
    	$setting_template = $this->getSettingTemplate($id_mst_ikt_rs, $tahun);
    	if($setting_template){
    		$view_path = $setting_template['view_path'];
    		$data = $setting_template['data'];
    		echo $this->load->view($view_path, $data, TRUE);
    	}
    	else{
    		echo 'Halaman IKT yang anda diinginkan tidak ditemukan. Mohon muat ulang halaman.';
    	} 
    }
    public function getSettingTemplate($id_mst_ikt_rs, $tahun)
    {
    	if($id_mst_ikt_rs){
	    	$setting_template = array();
	    	if($id_mst_ikt_rs == 'zxc'){
	    		$setting_template['view_path'] = 'view_bla_bla_bla';
	    		$setting_template['data'] = array();
	    	}
	    	elseif($id_mst_ikt_rs == 'asd'){
	    		$setting_template['view_path'] = 'view_bla_bla_bla';
	    		$setting_template['data'] = array();
	    	}
	    	else{
	    		$setting_template['view_path'] = 'main/view_dashboard_ikt_rs_default';
	    		$setting_template['data']['id_mst_ikt_rs'] = $id_mst_ikt_rs;

	    		//get waktu pelaporan
		        $result = $this->dashboard_ikt_rs_model->get_waktu_pelaporan($id_mst_ikt_rs);
	    		$setting_template['data']['waktu_pelaporan'] = $result;

	    		//get tabel standart IKT
		        $result = $this->dashboard_ikt_rs_model->get_standart_ikt($id_mst_ikt_rs, $tahun);
		        $standart_ikt = array();
		        foreach ($result as $key => $value) {
		        	$standart_ikt_formatted[$value['SIKTRS_JENIS_TRIWULAN']] = (float)$value['SIKTRS_STANDAR_IKT_RS'];
		        }

                //get periode analisa
		        $result = $this->dashboard_ikt_rs_model->get_periode_analisa($id_mst_ikt_rs);	

		    	$data_periode_analisa = $result;

		    	if($data_periode_analisa['PERIODE_ANALISA_KODE'] == '1'){
		    		$label = 'Tahun';
		    		$data_justifikasi = $this->getTiktrsByIdMstAndBulanTahun($id_mst_ikt_rs, '12-'.$tahun);
		    		if($data_justifikasi){
		    			$id_tiktrs_justifikasi = $data_justifikasi[0]['ID'];
		    		}
		    		else{
		    			$id_tiktrs_justifikasi = '';	
		    		}
		    		if(isset($standart_ikt_formatted['4'])){
		        		$standart_ikt[] = array(
		        			'label'=>$label,
		        			'nilai'=>(float)$standart_ikt_formatted['4'],
		        			'id_tiktrs_justifikasi' => $id_tiktrs_justifikasi
		        		);
		        	}
		        	else{
		        		$standart_ikt[] = array(
		        			'label'=>$label,
		        			'nilai'=>0,
		        			'id_tiktrs_justifikasi' => $id_tiktrs_justifikasi
		        		);
		        	}
		    	}
		    	elseif($data_periode_analisa['PERIODE_ANALISA_KODE'] == '2'){
		    		$arr_semester = array(2,4);
			        foreach ($arr_semester as $key => $value) {
						$id_tiktrs_justifikasi = '';
			        	$label = '-';
			        	if($value == 2){
			        		$data_justifikasi = $this->getTiktrsByIdMstAndBulanTahun($id_mst_ikt_rs, '06-'.$tahun);
				    		if($data_justifikasi){
				    			$id_tiktrs_justifikasi = $data_justifikasi[0]['ID'];
				    		}
			        		$label = 'Semester 1';
			        	}
			        	else{
			        		$data_justifikasi = $this->getTiktrsByIdMstAndBulanTahun($id_mst_ikt_rs, '12-'.$tahun);
				    		if($data_justifikasi){
				    			$id_tiktrs_justifikasi = $data_justifikasi[0]['ID'];
				    		}
			        		$label = 'Semester 2';
			        	}
			        	if(isset($standart_ikt_formatted[$value])){
			        		$standart_ikt[] = array(
			        			'label'=>$label,
			        			'nilai'=>(float)$standart_ikt_formatted[$value],
			        			'id_tiktrs_justifikasi' => $id_tiktrs_justifikasi
			        		);
			        	}
			        	else{
			        		$standart_ikt[] = array(
			        			'label'=>$label,
			        			'nilai'=>0,
			        			'id_tiktrs_justifikasi' => $id_tiktrs_justifikasi
			        		);
			        	}
			        }
		    	}
		    	elseif($data_periode_analisa['PERIODE_ANALISA_KODE'] == '3'){
		    		$arr_triwulan = array(1,2,3,4);
			        foreach ($arr_triwulan as $key => $value) {
			        	$id_tiktrs_justifikasi = '';
			        	$label = '-';
			        	if($value == 1){
			        		$data_justifikasi = $this->getTiktrsByIdMstAndBulanTahun($id_mst_ikt_rs, '03-'.$tahun);
				    		if($data_justifikasi){
				    			$id_tiktrs_justifikasi = $data_justifikasi[0]['ID'];
				    		}
			        		$label = 'Triwulan 1';
			        	}
			        	elseif($value == 2){
			        		$data_justifikasi = $this->getTiktrsByIdMstAndBulanTahun($id_mst_ikt_rs, '06-'.$tahun);
			        		// echo '<pre>'; var_dump($data_justifikasi); echo '</pre>'; die();
				    		if($data_justifikasi){
				    			$id_tiktrs_justifikasi = $data_justifikasi[0]['ID'];
				    		}
			        		$label = 'Triwulan 2';
			        	}
			        	elseif($value == 3){
			        		$data_justifikasi = $this->getTiktrsByIdMstAndBulanTahun($id_mst_ikt_rs, '09-'.$tahun);
				    		if($data_justifikasi){
				    			$id_tiktrs_justifikasi = $data_justifikasi[0]['ID'];
				    		}
			        		$label = 'Triwulan 3';
			        	}
			        	elseif($value == 4){
			        		$data_justifikasi = $this->getTiktrsByIdMstAndBulanTahun($id_mst_ikt_rs, '12-'.$tahun);
				    		if($data_justifikasi){
				    			$id_tiktrs_justifikasi = $data_justifikasi[0]['ID'];
				    		}
			        		$label = 'Triwulan 4';
			        	}
			        	if(isset($standart_ikt_formatted[$value])){
			        		$standart_ikt[] = array(
			        			'label'=>$label,
			        			'nilai'=>(float)$standart_ikt_formatted[$value],
			        			'id_tiktrs_justifikasi' => $id_tiktrs_justifikasi
			        		);
			        	}
			        	else{
			        		$standart_ikt[] = array(
			        			'label'=>$label,
			        			'nilai'=>0,
			        			'id_tiktrs_justifikasi' => $id_tiktrs_justifikasi
			        		);
			        	}
			        }
		    	}
		    	elseif($data_periode_analisa['PERIODE_ANALISA_KODE'] == '4'){
					$arr_bulanan = array('1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12');
			        foreach ($arr_bulanan as $key => $value) {
			        	$id_tiktrs_justifikasi = '';
			        	$label = '-';
			        	if($value == 1){
			        		$data_justifikasi = $this->getTiktrsByIdMstAndBulanTahun($id_mst_ikt_rs, '01-'.$tahun);
				    		if($data_justifikasi){
				    			$id_tiktrs_justifikasi = $data_justifikasi[0]['ID'];
				    		}
			        		$label = 'Januari';
			        	}
			        	elseif($value == 2){
			        		$data_justifikasi = $this->getTiktrsByIdMstAndBulanTahun($id_mst_ikt_rs, '02-'.$tahun);
				    		if($data_justifikasi){
				    			$id_tiktrs_justifikasi = $data_justifikasi[0]['ID'];
				    		}
			        		$label = 'Februari';
			        	}
			        	elseif($value == 3){
			        		$data_justifikasi = $this->getTiktrsByIdMstAndBulanTahun($id_mst_ikt_rs, '03-'.$tahun);
				    		if($data_justifikasi){
				    			$id_tiktrs_justifikasi = $data_justifikasi[0]['ID'];
				    		}
			        		$label = 'Maret';
			        	}
			        	elseif($value == 4){
			        		$data_justifikasi = $this->getTiktrsByIdMstAndBulanTahun($id_mst_ikt_rs, '04-'.$tahun);
				    		if($data_justifikasi){
				    			$id_tiktrs_justifikasi = $data_justifikasi[0]['ID'];
				    		}
			        		$label = 'April';
			        	}
			        	elseif($value == 5){
			        		$data_justifikasi = $this->getTiktrsByIdMstAndBulanTahun($id_mst_ikt_rs, '05-'.$tahun);
				    		if($data_justifikasi){
				    			$id_tiktrs_justifikasi = $data_justifikasi[0]['ID'];
				    		}
			        		$label = 'Mei';
			        	}
			        	elseif($value == 6){
			        		$data_justifikasi = $this->getTiktrsByIdMstAndBulanTahun($id_mst_ikt_rs, '06-'.$tahun);
				    		if($data_justifikasi){
				    			$id_tiktrs_justifikasi = $data_justifikasi[0]['ID'];
				    		}
			        		$label = 'Juni';
			        	}
			        	elseif($value == 7){
			        		$data_justifikasi = $this->getTiktrsByIdMstAndBulanTahun($id_mst_ikt_rs, '07-'.$tahun);
				    		if($data_justifikasi){
				    			$id_tiktrs_justifikasi = $data_justifikasi[0]['ID'];
				    		}
			        		$label = 'Juli';
			        	}
			        	elseif($value == 8){
			        		$data_justifikasi = $this->getTiktrsByIdMstAndBulanTahun($id_mst_ikt_rs, '08-'.$tahun);
				    		if($data_justifikasi){
				    			$id_tiktrs_justifikasi = $data_justifikasi[0]['ID'];
				    		}
			        		$label = 'Agustus';
			        	}
			        	elseif($value == 9){
			        		$data_justifikasi = $this->getTiktrsByIdMstAndBulanTahun($id_mst_ikt_rs, '09-'.$tahun);
				    		if($data_justifikasi){
				    			$id_tiktrs_justifikasi = $data_justifikasi[0]['ID'];
				    		}
			        		$label = 'September';
			        	}
			        	elseif($value == 10){
			        		$data_justifikasi = $this->getTiktrsByIdMstAndBulanTahun($id_mst_ikt_rs, '10-'.$tahun);
				    		if($data_justifikasi){
				    			$id_tiktrs_justifikasi = $data_justifikasi[0]['ID'];
				    		}
			        		$label = 'Oktober';
			        	}
			        	elseif($value == 11){
			        		$data_justifikasi = $this->getTiktrsByIdMstAndBulanTahun($id_mst_ikt_rs, '11-'.$tahun);
				    		if($data_justifikasi){
				    			$id_tiktrs_justifikasi = $data_justifikasi[0]['ID'];
				    		}
			        		$label = 'November';
			        	}
			        	elseif($value == 12){
			        		$data_justifikasi = $this->getTiktrsByIdMstAndBulanTahun($id_mst_ikt_rs, '12-'.$tahun);
				    		if($data_justifikasi){
				    			$id_tiktrs_justifikasi = $data_justifikasi[0]['ID'];
				    		}
			        		$label = 'Desember';
			        	}
			        	if(isset($standart_ikt_formatted[$value])){
			        		$standart_ikt[] = array(
			        			'label'=>$label,
			        			'nilai'=>(float)$standart_ikt_formatted[$value],
			        			'id_tiktrs_justifikasi' => $id_tiktrs_justifikasi
			        		);
			        	}
			        	else{
			        		$standart_ikt[] = array(
			        			'label'=>$label,
			        			'nilai'=>0,
			        			'id_tiktrs_justifikasi' => $id_tiktrs_justifikasi
			        		);
			        	}
			        }
		    	}

	    		$setting_template['data']['standart_ikt'] = $standart_ikt;
	    	}
	    	return $setting_template;
	    }
	    else{
	    	return FALSE;
	    }
    }
    public function getTiktrsByIdMstAndBulanTahun($id_mst_ikt_rs, $bulan_tahun)
    {
        $data_trans_ikt = $this->dashboard_ikt_rs_model->get_tiktrs_by_id_mst_and_bulan_tahun($id_mst_ikt_rs, $bulan_tahun);	
        // echo '<pre>'; var_dump($data_trans_ikt); echo '</pre>'; die();
        return $data_trans_ikt;
    }
    public function loadDataHcLineIktByMstIkt()
    {
    	$id_mst_ikt_rs = $this->input->post('id_mst_ikt_rs');
    	$tahun = $this->input->post('tahun');
    	
    	$msg = '';
    	$data = array();

        $result =$this->dashboard_ikt_rs_model->get_waktu_pelaporan($id_mst_ikt_rs);	

    	$data_jenis_waktu = $result;

        $result = $this->dashboard_ikt_rs_model->get_periode_analisa($id_mst_ikt_rs);

    	$data_periode_analisa = $result;

        $result = $this->dashboard_ikt_rs_model->get_metode_analisa($id_mst_ikt_rs);

    	$data_metode_analisa = $result;
    	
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
    	for ($i=$curr_year-4; $i <= $curr_year+1 ; $i++) {
    		$categories[] = $i;
    	}

    	$nama_ikt_rs = '';
    	if($data_jenis_waktu){
	        $result = $this->dashboard_ikt_rs_model->get_data_hc_line_ikt_by_mst_ikt($id_mst_ikt_rs, $tahun);

    		$getDataHcLineIktByMstIkt = $result;
    		if($getDataHcLineIktByMstIkt){
    			if($data_jenis_waktu['WAKTU_PELAPORAN_KODE'] != '1'){
		    		$nama_ikt_rs= strtoupper($getDataHcLineIktByMstIkt[0]['NAMA_IKT_RS']).' '.$tahun;
    			}
    		}
			
	        $result = $this->dashboard_ikt_rs_model->get_standart_ikt($id_mst_ikt_rs, $tahun);
	        $standart_ikt = array();
	        $standart_ikt_formatted = array();
	        foreach ($result as $key => $value) {
	        	$standart_ikt_formatted[$value['SIKTRS_JENIS_TRIWULAN']] = (float)$value['SIKTRS_STANDAR_IKT_RS'];
	        }

			$type_grafik_realisasi = 'line'; //line or column
			$type_grafik_target = 'column';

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
								if($index_standart_ikt_formatted == '2'){
									$data_nilai[0] = $standart_ikt_formatted[$index_standart_ikt_formatted];
								}
								elseif($index_standart_ikt_formatted == '4'){
									$data_nilai[2] = $standart_ikt_formatted[$index_standart_ikt_formatted];
								}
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
								if($index_standart_ikt_formatted == '2'){
									for ($i=5; $i >= 0 ; $i--) { 
										$data_nilai[$i] = $standart_ikt_formatted[$index_standart_ikt_formatted];
									}
								}
								elseif($index_standart_ikt_formatted == '4'){
									for ($i=11; $i >= 6 ; $i--) { 
										$data_nilai[$i] = $standart_ikt_formatted[$index_standart_ikt_formatted];
									}
								}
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
								if($index_standart_ikt_formatted == '1'){
									for ($i=2; $i >= 0 ; $i--) { 
										$data_nilai[$i] = $standart_ikt_formatted[$index_standart_ikt_formatted];
									}
								}
								elseif($index_standart_ikt_formatted == '2'){
									for ($i=5; $i >= 3 ; $i--) { 
										$data_nilai[$i] = $standart_ikt_formatted[$index_standart_ikt_formatted];
									}
								}
								if($index_standart_ikt_formatted == '3'){
									for ($i=8; $i >= 6 ; $i--) { 
										$data_nilai[$i] = $standart_ikt_formatted[$index_standart_ikt_formatted];
									}
								}
								elseif($index_standart_ikt_formatted == '4'){
									for ($i=11; $i >= 9 ; $i--) { 
										$data_nilai[$i] = $standart_ikt_formatted[$index_standart_ikt_formatted];
									}
								}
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
		if($series[0] && $series[1]){
			$tmp_series = $series[0];
			$series[0]= $series[1];
			$series[1] = $tmp_series;
		}
		echo json_encode(array('data_series'=>$series, 'categories'=>$categories, 'title'=>'GRAFIK NILAI', 'subtitle'=>$nama_ikt_rs, 'msg'=>$msg));
    }
    public function get_trans_ikt_by_trans_id()
    {
    	$id_trans_ikt_rs = $this->input->post('id_trans_ikt_rs');
        $data_trans_ikt = $this->dashboard_ikt_rs_model->get_trans_ikt_by_trans_id($id_trans_ikt_rs);

        echo json_encode($data_trans_ikt);
    }
    public function viewFileJustifikasi($id= '')
    {
    	$img_justifikasi ='';
    	if($id != ''){
	        $img_justifikasi = $this->dashboard_ikt_rs_model->get_file_justifikasi($id);
	    }
    	if($img_justifikasi){
    			$img_justifikasi = $img_justifikasi['TIKTRS_FILE_JUSTIFIKASI'];
    			if($img_justifikasi){
					$mediaType = $this->getMediaType($img_justifikasi);
                     $content = @getContentFileServer('upload_justifikasi_ikt', $img_justifikasi, 'Content-Type: '. $mediaType);

					if(!$content) {
						echo 'File tidak ditemukan.';
					}
				}
		}
		if(!$img_justifikasi){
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
}