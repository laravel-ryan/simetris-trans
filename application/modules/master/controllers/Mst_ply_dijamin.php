<?php
if (!defined('BASEPATH')){ exit('No direct script access allowed');}

class mst_ply_dijamin extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_ply_dijamin_model');
        $this->load->model($model);
		$this->load->helper('application');
        $this->menu['top_menu'] = TRUE;
    }
	
	public function index()
	{
		$data = array();
		$ref_cara_bayar = $this->mst_ply_dijamin_model->get_kode_cara_bayar();
		$ref_unit_instalasi = $this->mst_ply_dijamin_model->get_kode_unit_instalasi();
		$ref_kategori_pelayanan = $this->mst_ply_dijamin_model->get_kode_kategori_pelayanan();
		
		foreach($ref_cara_bayar->result() as $cara_bayar){
			$r_cara_bayar[$cara_bayar->RCB_KODE] = $cara_bayar->RCB_NAMA." | ".$cara_bayar->RCB_KODE;
			$r_cara_bayar2[] = $cara_bayar->RCB_NAMA." | ".$cara_bayar->RCB_KODE;
		}
		
		foreach($ref_unit_instalasi->result() as $instalasi)
		{
			$r_instalasi[$instalasi->MINS_KODE] = $instalasi->MINS_NAMA." | ".$instalasi->MINS_KODE;
			$r_instalasi2[] = $instalasi->MINS_NAMA." | ".$instalasi->MINS_KODE;
		}

		foreach ($ref_kategori_pelayanan->result() as $pelayanan) {
			$r_pelayanan[$pelayanan->RKPL_KODE] = $pelayanan->RKPL_NAMA;
			$r_pelayanan2[] = $pelayanan->RKPL_NAMA;
		}
		
		$data['objPelayanan'] = json_encode($r_pelayanan);
		$data['arrPelayanan'] = json_encode($r_pelayanan2);
		$data['objInstalasi'] = json_encode($r_instalasi);
		$data['arrInstalasi'] = json_encode($r_instalasi2);
		$data['objCaraBayar'] = json_encode($r_cara_bayar);
		$data['arrCaraBayar'] = json_encode($r_cara_bayar2);
		
		$this->menu['active'] = 3;
		$this->render('master/mst_ply_dijamin', $data, $this->menu);	
	}
	
	public function loadSettingMasterPelayanan()
	{
		$response = array('valid' => false,'data' => NULL,'numpage' => null);
		if( $_POST['key'] != 'undefined' && $_POST['key'] != '' ){
			$key = trim($_POST['key']);
			$result = $this->mst_ply_dijamin_model->get_mst_ply_dijamin_by_name($key);
		}else{
			$result = $this->mst_ply_dijamin_model->get_mst_ply_dijamin();
		}
		
		$r = array();
		if( isset($_POST['newData']) ){
			$r[] = $this->setAddRow();
		}

		if( $result ){	
			
			foreach($result->result() as $row){
				if( isset($row->RCB_KODE) ){ $row->RCB_NAMA = $row->RCB_NAMA." | ".$row->RCB_KODE; }
				if( isset($row->MINS_KODE) ){ $row->MINS_NAMA = $row->MINS_NAMA." | ".$row->MINS_KODE; }

				$row->MPLYD_NOMINAL_DIJAMIN = ($row->MPLYD_NOMINAL_DIJAMIN != null)?$row->MPLYD_NOMINAL_DIJAMIN:0;
				$row->MPLYD_PERSEN_CS = ($row->MPLYD_PERSEN_CS != null)?$row->MPLYD_PERSEN_CS:0;
				$row->MPLYD_NOMINAL_CS = ($row->MPLYD_NOMINAL_CS != null)?$row->MPLYD_NOMINAL_CS:0;
				$row->MPLYD_PERSEN_SUBSIDI = ($row->MPLYD_PERSEN_SUBSIDI != null)?$row->MPLYD_PERSEN_SUBSIDI:0;
				$row->MPLYD_NOMINAL_DIJAMIN = ($row->MPLYD_NOMINAL_DIJAMIN != null)?$row->MPLYD_NOMINAL_DIJAMIN:0;
				$row->MPLYD_NOMINAL_SUBSIDI = ($row->MPLYD_NOMINAL_SUBSIDI != null)?$row->MPLYD_NOMINAL_SUBSIDI:0;
				$row->MPLYD_PERSEN_DIJAMIN = ($row->MPLYD_PERSEN_DIJAMIN != null)?$row->MPLYD_PERSEN_DIJAMIN:0;

				$row->AFTER_EDIT = 0;
				if( isset($_POST['edit']) && $_POST['edit'] == 1 ){
					$row->AFTER_EDIT= 1;
				}
				$r[]	= $row;
			}
			$response['valid'] = true;
			$response['data'] = $r;	
		}
		
		$json = json_encode($response);
		echo $json;
	}
	
	public function setAddRow()
	{
		$row = new stdClass();
		$row->MPLYD_ISPERAWATAN        		= 0;
		$row->MPLYD_PERSEN_DIJAMIN        	= 0;
		$row->MPLYD_NOMINAL_DIJAMIN       	= 0;
		$row->MPLYD_PERSEN_CS             	= 0;
		$row->MPLYD_NOMINAL_CS            	= 0;
		$row->MPLYD_PERSEN_SUBSIDI        	= 0;
		$row->MPLYD_NOMINAL_SUBSIDI       	= 0;
		$row->MPLYD_NOMINAL_JSRS          	= 0;
		$row->MPLYD_NOMINAL_JSBHP         	= 0;
		$row->MPLYD_NOMINAL_JSALAT       	= 0;
		$row->MPLYD_NOMINAL_JPOPERATOR    	= 0;
		$row->MPLYD_NOMINAL_JPANESTHESI  	= 0;
		$row->MPLYD_NOMINAL_JPPARAMEDIK   	= 0;
		$row->MPLYD_TGL_AWAL            	= 0;
		$row->MPLYD_TGL_AKHIR           	= 0;
		$row->MPLYD_STATUS_JAMIN 			= 0;
		$row->REF_CARA_BAYAR_RCB_KODE 		= 0;
		$row->MST_UNIT_INSTALASI_MINS_KODE 	= 0;
		$row->REF_KATEGORI_PLY_RKPL_KODE 	= 0;
		$row->IS_NEW						= 1;
		return $row;
	}

	public function loadCaraBayar()
	{
		$ref_cara_bayar = $this->mst_ply_dijamin_model->get_kode_cara_bayar();
		foreach($ref_cara_bayar->result() as $cara_bayar){
			$r_cara_bayar[] = $cara_bayar->RCB_NAMA." | ".$cara_bayar->RCB_KODE;
		}
		echo json_encode($r_cara_bayar);
		exit();
	}


	public function savePlyDijamin()
	{
		$response['status'] = 0;
		$response['keyword'] = trim($_POST['key']);
		$response['msg'] = "Gagal tambah data baru";

		if( isset($_POST['ply_dijamin']) ){
			foreach((array)$_POST['ply_dijamin'] as $row){
				if( isset($row['IS_EDIT']) && !empty($row['MPLYD_KODE']) ){

						$tglAwal = str_replace("-","/",$row['MPLYD_TGL_AWAL'])." 23:59:59";
						$tglAkhir = str_replace("-","/",$row['MPLYD_TGL_AKHIR'])." 23:59:59";

						if( !preg_match("/(\d{2})\-(\d{2})\-(\d{4})$/is", $row['MPLYD_TGL_AWAL']) or !preg_match("/(\d{2})\-(\d{2})\-(\d{4})$/is", $row['MPLYD_TGL_AKHIR']) ) {

							$response['status'] = 0;
							$response['keyword'] = trim($_POST['key']);
							$response['msg'] = "Silahkan masukkan Format tanggal untuk Tanggal Awal dan Tanggal Akhir dengan benar";
							$response['refresh'] = 0;

							header('Content-Type: application/json');
							echo json_encode( $response );
							exit();

						}
						
						$arr['MPLYD_PERSEN_DIJAMIN']        = $row['MPLYD_PERSEN_DIJAMIN'];
						$arr['MPLYD_NOMINAL_DIJAMIN']       = $row['MPLYD_NOMINAL_DIJAMIN'];
						$arr['MPLYD_PERSEN_CS']             = $row['MPLYD_PERSEN_CS'];
						$arr['MPLYD_NOMINAL_CS']            = $row['MPLYD_NOMINAL_CS'];
						$arr['MPLYD_PERSEN_SUBSIDI']        = $row['MPLYD_PERSEN_SUBSIDI'];
						$arr['MPLYD_NOMINAL_SUBSIDI']       = $row['MPLYD_NOMINAL_SUBSIDI'];
						$arr['MPLYD_NOMINAL_JSRS']          = $row['MPLYD_NOMINAL_JSRS'];
						$arr['MPLYD_NOMINAL_JSBHP']         = $row['MPLYD_NOMINAL_JSBHP'];
						$arr['MPLYD_NOMINAL_JSALAT']        = $row['MPLYD_NOMINAL_JSALAT'];
						$arr['MPLYD_NOMINAL_JPOPERATOR']    = $row['MPLYD_NOMINAL_JPOPERATOR'];
						$arr['MPLYD_NOMINAL_JPANESTHESI']   = $row['MPLYD_NOMINAL_JPANESTHESI'];
						$arr['MPLYD_NOMINAL_JPPARAMEDIK']   = $row['MPLYD_NOMINAL_JPPARAMEDIK'];
						$arr['MPLYD_TGL_AWAL']            	= "TO_DATE('$tglAwal','dd/mm/yyyy hh24:mi:ss')";
						$arr['MPLYD_TGL_AKHIR']           	= "TO_DATE('$tglAkhir','dd/mm/yyyy hh24:mi:ss')";

						if( isset($row['STATUS_JAMIN_KODE']) ){
							$arr['MPLYD_STATUS_JAMIN'] = $row['STATUS_JAMIN_KODE'];
						}

						if( isset($row['CARA_BAYAR_KODE']) ){
							$arr['REF_CARA_BAYAR_RCB_KODE'] = $row['CARA_BAYAR_KODE'];
						}

						if( isset($row['INSTALASI_KODE']) ){
							$arr['MST_UNIT_INSTALASI_MINS_KODE'] = $row['INSTALASI_KODE'];
						}

						if( isset($row['PELAYANAN_KODE']) ){
							$arr['REF_KATEGORI_PLY_RKPL_KODE'] = $row['PELAYANAN_KODE'];
						}

						$data_id = $row['MPLYD_KODE'];
						$update = $this->mst_ply_dijamin_model->update_ply_dijamin($arr,$data_id);
						if( $update ){
							$response['status'] = 1;
							$response['keyword'] = trim($_POST['key']);
							$response['msg'] = "Berhasil update data";
							$response['is_edit'] = 1;
						}else{
							$response['status'] = 0;
							$response['keyword'] = trim($_POST['key']);
							$response['msg'] = "Gagal update data3";
							$response['is_edit'] = 1;
						}
				}

				

				if( isset($row['IS_NEW']) && $row['IS_NEW'] == 1 ){
					if( trim(@$row['MPLYD_KODE']) == '' )
					{
						
						if( (!isset($row['CARA_BAYAR_KODE']) || $row['CARA_BAYAR_KODE'] == 0) or (!isset($row['INSTALASI_KODE']) || $row['INSTALASI_KODE'] == 0) or (!isset($row['PELAYANAN_KODE']) || $row['PELAYANAN_KODE'] == 0) )
						{

							$response['status'] = 0;
							$response['keyword'] = trim($_POST['key']);
							$response['msg'] = "Cara Bayar, Unit Instalasi dan Jenis Pelayanan tidak boleh kosong";
							$response['refresh'] = 0;

							header('Content-Type: application/json');
							echo json_encode( $response );
							exit();
						}

						if( !preg_match("/(\d{2})\-(\d{2})\-(\d{4})$/is", $row['MPLYD_TGL_AWAL']) or !preg_match("/(\d{2})\-(\d{2})\-(\d{4})$/is", $row['MPLYD_TGL_AKHIR']) ) {

							$response['status'] = 0;
							$response['keyword'] = trim($_POST['key']);
							$response['msg'] = "Silahkan masukkan Format tanggal untuk Tanggal Awal dan Tanggal Akhir dengan benar";
							$response['refresh'] = 0;

							header('Content-Type: application/json');
							echo json_encode( $response );
							exit();

						}


						$tglAwal = str_replace("-","/",$row['MPLYD_TGL_AWAL'])." 23:59:59";
						$tglAkhir = str_replace("-","/",$row['MPLYD_TGL_AKHIR'])." 23:59:59";

						$arr['MPLYD_ISPERAWATAN']        	= 0;
						$arr['MPLYD_PERSEN_DIJAMIN']        = !empty($row['MPLYD_PERSEN_DIJAMIN'])?$row['MPLYD_PERSEN_DIJAMIN']:0;
						$arr['MPLYD_NOMINAL_DIJAMIN']       = !empty($row['MPLYD_NOMINAL_DIJAMIN'])?$row['MPLYD_NOMINAL_DIJAMIN']:0;
						$arr['MPLYD_PERSEN_CS']             = !empty($row['MPLYD_PERSEN_CS'])?$row['MPLYD_PERSEN_CS']:0;
						$arr['MPLYD_NOMINAL_CS']            = !empty($row['MPLYD_NOMINAL_CS'])?$row['MPLYD_NOMINAL_CS']:0;
						$arr['MPLYD_PERSEN_SUBSIDI']        = !empty($row['MPLYD_PERSEN_SUBSIDI'])?$row['MPLYD_PERSEN_SUBSIDI']:0;
						$arr['MPLYD_NOMINAL_SUBSIDI']       = !empty($row['MPLYD_NOMINAL_SUBSIDI'])?$row['MPLYD_NOMINAL_SUBSIDI']:0;
						$arr['MPLYD_NOMINAL_JSRS']          = !empty($row['MPLYD_NOMINAL_JSRS'])?$row['MPLYD_NOMINAL_JSRS']:0;
						$arr['MPLYD_NOMINAL_JSBHP']         = !empty($row['MPLYD_NOMINAL_JSBHP'])?$row['MPLYD_NOMINAL_JSBHP']:0;
						$arr['MPLYD_NOMINAL_JSALAT']        = !empty($row['MPLYD_NOMINAL_JSALAT'])?$row['MPLYD_NOMINAL_JSALAT']:0;
						$arr['MPLYD_NOMINAL_JPOPERATOR']    = !empty($row['MPLYD_NOMINAL_JPOPERATOR'])?$row['MPLYD_NOMINAL_JPOPERATOR']:0;
						$arr['MPLYD_NOMINAL_JPANESTHESI']   = !empty($row['MPLYD_NOMINAL_JPANESTHESI'])?$row['MPLYD_NOMINAL_JPANESTHESI']:0;
						$arr['MPLYD_NOMINAL_JPPARAMEDIK']   = !empty($row['MPLYD_NOMINAL_JPPARAMEDIK'])?$row['MPLYD_NOMINAL_JPPARAMEDIK']:0;
						$arr['MPLYD_TGL_AWAL']            	= "TO_DATE('$tglAwal','dd/mm/yyyy hh24:mi:ss')";
						$arr['MPLYD_TGL_AKHIR']           	= "TO_DATE('$tglAkhir','dd/mm/yyyy hh24:mi:ss')";
						$arr['MPLYD_STATUS_JAMIN'] 			= !empty($row['STATUS_JAMIN_KODE'])?$row['STATUS_JAMIN_KODE']:0;
						$arr['REF_CARA_BAYAR_RCB_KODE'] 	= "'".$row['CARA_BAYAR_KODE']."'";
						$arr['MST_UNIT_INSTALASI_MINS_KODE'] = "'".$row['INSTALASI_KODE']."'";
						$arr['REF_KATEGORI_PLY_RKPL_KODE'] 	= "'".$row['PELAYANAN_KODE']."'";

						$insert = $this->mst_ply_dijamin_model->create_ply_dijamin($arr);
						if( $insert ){
							$response['status'] = 1;
							$response['keyword'] = trim($_POST['key']);
							$response['msg'] = "Berhasil tambah data baru";
						}else{
							$response['status'] = 0;
							$response['keyword'] = trim($_POST['key']);
							$response['msg'] = "Gagal tambah data baru1";
						}

					}
				}
			}
		}
		
		header('Content-Type: application/json');
		echo json_encode( $response );
	}
	
    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $standar = $this->mst_ply_dijamin_model->get_mst_ply_dijamin_by_name($key);
			foreach ($standar->result() as $row) {
					if($row->MPLYD_STATUS_JAMIN == '0'){
						$jamin = 'Seluruhnya';
					}
					elseif($row->MPLYD_STATUS_JAMIN == '1'){
						$jamin = 'Harian';
					}
                    echo '<tr id="' . $row->MPLYD_KODE . '" class="value">';
					echo '<td>' . $row->MPLYD_KODE . '</td>';
					echo '<td>' . $row->RCB_NAMA . '</td>';
					echo '<td>' . $row->MINS_NAMA . '</td>';
					echo '<td>' . $row->RKPL_NAMA . '</td>';
					echo '<td>' . $row->MPLYD_TGL_AWAL . '</td>';
                    echo '<td>' . $row->MPLYD_TGL_AKHIR . '</td>';
					echo '<td>' . $row->MPLYD_PERSEN_DIJAMIN . '</td>';
					echo '<td>' . $row->MPLYD_NOMINAL_DIJAMIN . '</td>';
					echo '<td>' . $row->MPLYD_PERSEN_CS . '</td>';
					echo '<td>' . $row->MPLYD_NOMINAL_CS . '</td>';
					echo '<td>' . $row->MPLYD_PERSEN_SUBSIDI . '</td>';
					echo '<td>' . $row->MPLYD_NOMINAL_SUBSIDI . '</td>';
					echo '<td>' . $row->MPLYD_NOMINAL_JSRS . '</td>';
					echo '<td>' . $row->MPLYD_NOMINAL_JSBHP . '</td>';
					echo '<td>' . $row->MPLYD_NOMINAL_JSALAT . '</td>';
					echo '<td>' . $row->MPLYD_NOMINAL_JPOPERATOR . '</td>';
					echo '<td>' . $row->MPLYD_NOMINAL_JPANESTHESI . '</td>';
					echo '<td>' . $row->MPLYD_NOMINAL_JPPARAMEDIK . '</td>';
					echo '<td>' . $jamin . '</td>';
                    echo '</tr>';
            }
        } else {
            redirect('master/mst_ply_dijamin');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}