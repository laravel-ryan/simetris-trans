<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_prwt_dijamin extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_prwt_dijamin_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index()
    {
    	$r_kodeCaraBayar = $this->mst_prwt_dijamin_model->get_kode_cara_bayar();
    	$r_kodeKategoriPelayanan = $this->mst_prwt_dijamin_model->get_kode_kategori_pelayanan();
    	$r_kodeUnitInstalasi = $this->mst_prwt_dijamin_model->get_kode_unit_instalasi();
    	$r_kodeKelas = $this->mst_prwt_dijamin_model->get_kode_kelas();
    	$r_kodeGolonganPeserta = $this->mst_prwt_dijamin_model->get_kode_gol_peserta();

    	foreach($r_kodeCaraBayar->result() as $cara_bayar){
			$r_cara_bayar[] = $cara_bayar->RCB_NAMA." | ".$cara_bayar->RCB_KODE;
		}

		foreach($r_kodeGolonganPeserta->result() as $golPeserta){
			$r_golPeserta[$golPeserta->RGP_NAMA] = $golPeserta->RGP_KODE;
			$golonganPeserta[] = $golPeserta->RGP_NAMA;
		}

		foreach($r_kodeKelas->result() as $refKelas){
			$r_refKelas[$refKelas->RKLS_NAMA] = $refKelas->RKLS_KODE;
			$kodeKelas[] = $refKelas->RKLS_NAMA;
		}

		foreach($r_kodeUnitInstalasi->result() as $refUnitInstalasi){
			$r_refUnitInstalasi[$refUnitInstalasi->MINS_KODE] = $refUnitInstalasi->MINS_NAMA . ' | '.$refUnitInstalasi->MINS_KODE;
			$unitInstalasi[] = $refUnitInstalasi->MINS_NAMA . ' | '.$refUnitInstalasi->MINS_KODE;
		}

    	$data = array();
    	$data['refUnitInstalasi'] = json_encode($unitInstalasi);
    	$data['refCaraBayar'] = json_encode($r_cara_bayar);
    	$data['refGolonganPeserta'] = json_encode($r_golPeserta);
    	$data['arrGolonganPeserta'] = json_encode($golonganPeserta);
    	$data['refKelas'] = json_encode($r_refKelas);
    	$data['arrKelas'] = json_encode($kodeKelas);
    	$this->render('master/mst_prwt_dijamin', $data, $this->menu);
    }

    /**
     * Aksi simpan perawatan dijamin
     * @return [type] [description]
     */
    public function savePerawatanDijamin()
    {
    	$response['status'] = 0;
    	$response['keyword'] = "";
    	$response['msg'] = "Operasi gagal";

    	if( isset($_POST['data_dijamin']) )
    	{
    		foreach((array)$_POST['data_dijamin'] as $row)
    		{
    			/**
    			 * Mode Edit data
    			 */
    			if( isset($row['EDITED']) && $row['EDITED'] == 1 )
    			{

    				if( !preg_match("/(\d{2})\-(\d{2})\-(\d{4})$/is", $row['MPLYD_TGL_AWAL']) or 
    					!preg_match("/(\d{2})\-(\d{2})\-(\d{4})$/is", $row['MPLYD_TGL_AKHIR']) ) 
    				{

						$response['status'] = 0;
						$response['keyword'] = trim($_POST['key']);
						$response['msg'] = "Silahkan masukkan Format tanggal untuk Tanggal Awal dan Tanggal Akhir dengan benar";
						$response['refresh'] = 0;

						header('Content-Type: application/json');
						echo json_encode( $response );
						exit();

					}

    				$id = $row['MPLYD_KODE'];
    				$update = $this->actionUpdateRow( $row,$id );
    				if( $update )	{
    					$response['status'] = 1;
						$response['keyword'] = trim($_POST['key']);
						$response['msg'] = "Berhasil ubah data";
    				}else{
    					$response['status'] = 0;
						$response['keyword'] = trim($_POST['key']);
						$response['msg'] = "Gagal ubah data";
    				}
    			}
    			

    			/**
    			 * Mode tambah data baru
    			 */
    			if( isset($row['NEW_ROW']) && $row['NEW_ROW'] == 1 )
    			{
    				
    				if( (!isset($row['KODE_CARA_BAYAR']) || $row['KODE_CARA_BAYAR'] == '') || 
    					(!isset($row['KODE_UNIT_INSTALASI']) || $row['KODE_UNIT_INSTALASI'] == '') ||
    					(!isset($row['KODE_KELAS_PERAWATAN']) || $row['KODE_KELAS_PERAWATAN'] == '') ||
    					(!isset($row['KODE_GOLONGAN_PESERTA']) || $row['KODE_GOLONGAN_PESERTA'] == '') )
    				{
    					$response['status'] = 0;
						$response['keyword'] = trim($_POST['key']);
						$response['msg'] = "Cara bayar,Unit instalasi, Golongan peserta, Kelas perawatan tidak boleh kosong";
						$response['refresh'] = 0;

						header('Content-Type: application/json');
						echo json_encode( $response );
						exit();
    				}


    				if( !preg_match("/(\d{2})\-(\d{2})\-(\d{4})$/is", $row['MPLYD_TGL_AWAL']) or 
    					!preg_match("/(\d{2})\-(\d{2})\-(\d{4})$/is", $row['MPLYD_TGL_AKHIR']) ) 
    				{

						$response['status'] = 0;
						$response['keyword'] = trim($_POST['key']);
						$response['msg'] = "Silahkan masukkan Format tanggal untuk Tanggal Awal dan Tanggal Akhir dengan benar";
						$response['refresh'] = 0;

						header('Content-Type: application/json');
						echo json_encode( $response );
						exit();

					}

    				$save = $this->actionSaveNewRow($row);
    				if( $save )	{
    					$response['status'] = 1;
						$response['keyword'] = trim($_POST['key']);
						$response['msg'] = "Berhasil tambah data baru";
    				}else{
    					$response['status'] = 0;
						$response['keyword'] = trim($_POST['key']);
						$response['msg'] = "Gagal tambah data baru";
    				}
    			}
    		}
    	}

    	header('Content-Type: application/json');
		echo json_encode( $response );
    }

    /**
     * Aksi simpan perubahan data
     * @param  (object) $row Object data row
     * @return boolean
     */
    public function actionUpdateRow($row)
    {
    	if($row)
    	{
    		$tglAwal = str_replace("-","/",$row['MPLYD_TGL_AWAL'])." 23:59:59";
			$tglAkhir = str_replace("-","/",$row['MPLYD_TGL_AKHIR'])." 23:59:59";

			$arr['MPLYD_ISPERAWATAN']        		= 1;
			$arr['MPLYD_PERSEN_DIJAMIN']        	= !empty($row['MPLYD_PERSEN_DIJAMIN'])?$row['MPLYD_PERSEN_DIJAMIN']:0;
			$arr['MPLYD_NOMINAL_DIJAMIN']       	= !empty($row['MPLYD_NOMINAL_DIJAMIN'])?$row['MPLYD_NOMINAL_DIJAMIN']:0;
			$arr['MPLYD_PERSEN_CS']             	= !empty($row['MPLYD_PERSEN_CS'])?$row['MPLYD_PERSEN_CS']:0;
			$arr['MPLYD_NOMINAL_CS']            	= !empty($row['MPLYD_NOMINAL_CS'])?$row['MPLYD_NOMINAL_CS']:0;
			$arr['MPLYD_PERSEN_SUBSIDI']        	= !empty($row['MPLYD_PERSEN_SUBSIDI'])?$row['MPLYD_PERSEN_SUBSIDI']:0;
			$arr['MPLYD_NOMINAL_SUBSIDI']       	= !empty($row['MPLYD_NOMINAL_SUBSIDI'])?$row['MPLYD_NOMINAL_SUBSIDI']:0;
			$arr['MPLYD_NOMINAL_JSRS']          	= !empty($row['MPLYD_NOMINAL_JSRS'])?$row['MPLYD_NOMINAL_JSRS']:0;
			$arr['MPLYD_NOMINAL_JSBHP']         	= !empty($row['MPLYD_NOMINAL_JSBHP'])?$row['MPLYD_NOMINAL_JSBHP']:0;
			$arr['MPLYD_NOMINAL_JSALAT']        	= !empty($row['MPLYD_NOMINAL_JSALAT'])?$row['MPLYD_NOMINAL_JSALAT']:0;
			$arr['MPLYD_NOMINAL_JPOPERATOR']    	= !empty($row['MPLYD_NOMINAL_JPOPERATOR'])?$row['MPLYD_NOMINAL_JPOPERATOR']:0;
			$arr['MPLYD_NOMINAL_JPANESTHESI']   	= !empty($row['MPLYD_NOMINAL_JPANESTHESI'])?$row['MPLYD_NOMINAL_JPANESTHESI']:0;
			$arr['MPLYD_NOMINAL_JPPARAMEDIK']   	= !empty($row['MPLYD_NOMINAL_JPPARAMEDIK'])?$row['MPLYD_NOMINAL_JPPARAMEDIK']:0;
			$arr['MPLYD_TGL_AWAL']            		= "TO_DATE('$tglAwal','dd/mm/yyyy hh24:mi:ss')";
			$arr['MPLYD_TGL_AKHIR']           		= "TO_DATE('$tglAkhir','dd/mm/yyyy hh24:mi:ss')";
			
			$update = $this->mst_prwt_dijamin_model->update_perawatan_dijamin( $arr, $row['MPLYD_KODE'] );
			return $update;
    	}
    }

    /**
     * Aksi simpan tamabh data baru
     * @param  (object) $row objek kolom db
     * @return boolean       
     */
    public function actionSaveNewRow($row)
    {
    	if( $row )
    	{
    		$tglAwal = str_replace("-","/",$row['MPLYD_TGL_AWAL'])." 23:59:59";
			$tglAkhir = str_replace("-","/",$row['MPLYD_TGL_AKHIR'])." 23:59:59";

			$arr['MPLYD_ISPERAWATAN']        		= 1;
			$arr['MPLYD_PERSEN_DIJAMIN']        	= !empty($row['MPLYD_PERSEN_DIJAMIN'])?$row['MPLYD_PERSEN_DIJAMIN']:0;
			$arr['MPLYD_NOMINAL_DIJAMIN']       	= !empty($row['MPLYD_NOMINAL_DIJAMIN'])?$row['MPLYD_NOMINAL_DIJAMIN']:0;
			$arr['MPLYD_PERSEN_CS']             	= !empty($row['MPLYD_PERSEN_CS'])?$row['MPLYD_PERSEN_CS']:0;
			$arr['MPLYD_NOMINAL_CS']            	= !empty($row['MPLYD_NOMINAL_CS'])?$row['MPLYD_NOMINAL_CS']:0;
			$arr['MPLYD_PERSEN_SUBSIDI']        	= !empty($row['MPLYD_PERSEN_SUBSIDI'])?$row['MPLYD_PERSEN_SUBSIDI']:0;
			$arr['MPLYD_NOMINAL_SUBSIDI']       	= !empty($row['MPLYD_NOMINAL_SUBSIDI'])?$row['MPLYD_NOMINAL_SUBSIDI']:0;
			$arr['MPLYD_NOMINAL_JSRS']          	= !empty($row['MPLYD_NOMINAL_JSRS'])?$row['MPLYD_NOMINAL_JSRS']:0;
			$arr['MPLYD_NOMINAL_JSBHP']         	= !empty($row['MPLYD_NOMINAL_JSBHP'])?$row['MPLYD_NOMINAL_JSBHP']:0;
			$arr['MPLYD_NOMINAL_JSALAT']        	= !empty($row['MPLYD_NOMINAL_JSALAT'])?$row['MPLYD_NOMINAL_JSALAT']:0;
			$arr['MPLYD_NOMINAL_JPOPERATOR']    	= !empty($row['MPLYD_NOMINAL_JPOPERATOR'])?$row['MPLYD_NOMINAL_JPOPERATOR']:0;
			$arr['MPLYD_NOMINAL_JPANESTHESI']   	= !empty($row['MPLYD_NOMINAL_JPANESTHESI'])?$row['MPLYD_NOMINAL_JPANESTHESI']:0;
			$arr['MPLYD_NOMINAL_JPPARAMEDIK']   	= !empty($row['MPLYD_NOMINAL_JPPARAMEDIK'])?$row['MPLYD_NOMINAL_JPPARAMEDIK']:0;
			$arr['MPLYD_TGL_AWAL']            		= "TO_DATE('$tglAwal','dd/mm/yyyy hh24:mi:ss')";
			$arr['MPLYD_TGL_AKHIR']           		= "TO_DATE('$tglAkhir','dd/mm/yyyy hh24:mi:ss')";
			$arr['REF_CARA_BAYAR_RCB_KODE'] 		= "'".$row['KODE_CARA_BAYAR']."'";
			$arr['MST_UNIT_INSTALASI_MINS_KODE'] 	= "'".$row['KODE_UNIT_INSTALASI']."'";
			$arr['REF_KELAS_RKLS_KODE'] 			= "'".$row['KODE_KELAS_PERAWATAN']."'";
			$arr['REF_GOL_PESERTA_RGP_KODE'] 		= "'".$row['KODE_GOLONGAN_PESERTA']."'";
			$arr['REF_KATEGORI_PLY_RKPL_KODE'] 		= "2";

			$save = $this->mst_prwt_dijamin_model->create_perawatan_dijamin($arr);
			return $save;
    	}
    }

    /**
     * Load json cara bayar
     * @return Json
     */
    public function loadCaraBayar()
    {
        $r_kodeCaraBayar = $this->mst_prwt_dijamin_model->get_kode_cara_bayar();
        foreach ($r_kodeCaraBayar->result() as $val) {
            $r_caraBayar[] = $val->RCB_NAMA." | ".$val->RCB_KODE;
        }
        echo json_encode($r_caraBayar);
        exit();
    }

    /**
     * Load json data unit instalasi
     * @return json
     */
    public function loadUnitInstalasi()
    {
    	$r_kodeUnitInstalasi = $this->mst_prwt_dijamin_model->get_kode_unit_instalasi();
    	foreach ($r_kodeUnitInstalasi->result() as $val) {
    		$r_unitInstalasi[] = $val->MINS_NAMA." | ".$val->MINS_KODE;
    	}
    	echo json_encode($r_unitInstalasi);
    	exit();
    }

    /**
     * Load json data golongan peserta
     * @return Json
     */
    public function loadGolonganPeserta()
    {
    	$r_kodeGolonganPeserta = $this->mst_prwt_dijamin_model->get_kode_gol_peserta();
    	foreach ($r_kodeGolonganPeserta->result() as $val) {
    		$r_golonganPeserta[] = $val->RGP_NAMA;
    	}
    	echo json_encode($r_golonganPeserta);
    	exit();
    }

    /**
     * Load json data ref kelas
     * @return Json
     */
    function loadRefKelas()
    {
    	$r_kodeKelas = $this->mst_prwt_dijamin_model->get_kode_kelas();
    	foreach ($r_kodeKelas->result() as $val) {
    		$r_kelas[] = $val->RKLS_NAMA;
    	}
    	echo json_encode($r_kelas);
    	exit();
    }


    /**
     * Load all data perawatan dijamin
     * @return Json
     */
    public function loadPerawatanDijamin()
    {
    	$response = array('valid' => false,'data' => NULL,'numpage' => null);
    	$r_data = $this->mst_prwt_dijamin_model->get_mst_prwt_dijamin();

    	if( isset($_POST['key']) && $_POST['key'] != 'undefined' && $_POST['key'] != '' ){
			$key = trim($_POST['key']);
			$result = $this->mst_prwt_dijamin_model->get_mst_prwt_dijamin_by_name($key);
		}else{
			$result = $this->mst_prwt_dijamin_model->get_mst_prwt_dijamin();
		}

		$r = array();
		if( isset($_POST['new_row']) && $_POST['new_row'] == 1 ){
			$r[] = $this->setNewRow();
		}

		if( $result )
		{
			foreach($result->result() as $row){
				if( isset($row->RCB_KODE) ){ $row->RCB_NAMA = $row->RCB_NAMA." | ".$row->RCB_KODE; }
				if( isset($row->MINS_KODE) ){ $row->MINS_NAMA = $row->MINS_NAMA." | ".$row->MINS_KODE; }
				#if( isset($row->RGP_KODE) ){ $row->RGP_NAMA = $row->RGP_NAMA." | ".$row->RGP_KODE; }

				$row->MPLYD_NOMINAL_DIJAMIN = ($row->MPLYD_NOMINAL_DIJAMIN != null)?$row->MPLYD_NOMINAL_DIJAMIN:0;
				$row->MPLYD_PERSEN_CS = ($row->MPLYD_PERSEN_CS != null)?$row->MPLYD_PERSEN_CS:0;
				$row->MPLYD_NOMINAL_CS = ($row->MPLYD_NOMINAL_CS != null)?$row->MPLYD_NOMINAL_CS:0;
				$row->MPLYD_PERSEN_SUBSIDI = ($row->MPLYD_PERSEN_SUBSIDI != null)?$row->MPLYD_PERSEN_SUBSIDI:0;
				$row->MPLYD_NOMINAL_DIJAMIN = ($row->MPLYD_NOMINAL_DIJAMIN != null)?$row->MPLYD_NOMINAL_DIJAMIN:0;
				$row->MPLYD_NOMINAL_SUBSIDI = ($row->MPLYD_NOMINAL_SUBSIDI != null)?$row->MPLYD_NOMINAL_SUBSIDI:0;
				$row->MPLYD_PERSEN_DIJAMIN = ($row->MPLYD_PERSEN_DIJAMIN != null)?$row->MPLYD_PERSEN_DIJAMIN:0;

				$row->CELLS_MODE = 'data';
				if( isset($_POST['edit']) && $_POST['edit'] == 1 ){
					$row->CELLS_MODE = 'edit';
				}
				$r[]	= $row;
			}
			$response['valid'] = true;
			$response['data'] = $r;	
		}

		$json = json_encode($response);
		echo $json;
    }

    /**
     * Inisialisasi object buat tambah new row
     */
    public function setNewRow()
	{
		$row = new stdClass();
		$row->MPLYD_ISPERAWATAN        		= 1;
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
		$row->REF_CARA_BAYAR_RCB_KODE 		= 0;
		$row->MST_UNIT_INSTALASI_MINS_KODE 	= 0;
		$row->REF_GOL_PESERTA_RGP_KODE	 	= 0;
		$row->REF_KELAS_RKLS_KODE			= 0;
		$row->NEW_ROW						= 1;
		return $row;
	}

	public function ori() {
        $this->menu['active'] = 3;
        $data['status'] = $this->mst_prwt_dijamin_model->get_mst_prwt_dijamin();
		$data['carabayar'] = $this->mst_prwt_dijamin_model->get_kode_cara_bayar();
		$data['pelayanan'] = $this->mst_prwt_dijamin_model->get_kode_kategori_pelayanan();
		$data['instalasi'] = $this->mst_prwt_dijamin_model->get_kode_unit_instalasi();
		$data['instalasi'] = $this->mst_prwt_dijamin_model->get_kode_kelas();
		$data['instalasi'] = $this->mst_prwt_dijamin_model->get_kode_gol_peserta();
        $this->render('master/mst_prwt_dijamin_bak', $data, $this->menu);
	}


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $standar = $this->mst_prwt_dijamin_model->get_mst_prwt_dijamin_by_name($key);
			foreach ($standar->result() as $row) {
                    echo '<tr id="' . $row->MPLYD_KODE . '" class="value">';
					echo '<td>' . $row->MPLYD_KODE . '</td>';
					echo '<td>' . $row->RCB_NAMA . '</td>';
					echo '<td>' . $row->MINS_NAMA . '</td>';
					echo '<td>' . $row->RGP_NAMA . '</td>';
					echo '<td>' . $row->RKLS_NAMA . '</td>';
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
                    echo '</tr>';
            }
        } else {
            redirect('master/mst_prwt_dijamin');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}