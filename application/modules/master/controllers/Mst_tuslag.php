<?php
/* first write ardhitya 30 sept 2013 */
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class mst_tuslag extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->menu['top_menu'] = TRUE;
		$model = array('master/mst_margin_barang_model','master/mst_tuslag_model');
		$this->load->model($model);
	}

	public function index() {

	}

	public function standar(){
		$action = isset($_POST['hiddenAction'])?$_POST['hiddenAction']:'';
		$this->load->model('farmasi/farmasi_model', 'farmasi_model');
		

		if($action=="tambah"){
			$fields = array(
			 $_POST['kode'] ,
			 $_POST['tglAwal'],
			 $_POST['tglAkhir'],
			 $_POST['hargaMinimum'],
			 $_POST['hargaMaksimum'],
			 $_POST['persentase'],
			 $_POST['isaktif'],
			   //'SMARB_LASTUPDATE' => $_POST['kode'],
			 $this->session->userdata('userid') 
			 );

			$insert = $this->mst_margin_barang_model->insert($fields);
		}else if($action=="edit"){
		   $fields = array(
			 $_POST['tglAwal'],
			 $_POST['tglAkhir'],
			 $_POST['hargaMinimum'],
			 $_POST['hargaMaksimum'],
			 $_POST['persentase'],
			 $_POST['isaktif'],
			 $this->session->userdata('userid') 
			 );
		   $id = $_POST['kode'];
		   $update = $this->mst_margin_barang_model->update($fields, $id);
	   }else if(($action=="hapus")){
		  $id = $_POST['id'];
		  $update = $this->mst_margin_barang_model->delete($id);
	  }


	  $data['margin_barang'] = $this->mst_margin_barang_model->get_margin_barang()->result_array();
	  $data['user_id'] = $this->session->userdata('userid') ;
	  $data['fullname'] = $this->session->userdata('fullname') ;
	  $this->render('master/mst_standar_tuslag', $data, $this->menu);
	}

	public function load_seting_tuslag(){
	   $result_unit  =  $this->mst_tuslag_model->get_seting_standar_tuslag();
	   $format_data = json_encode($result_unit);
	   echo  $format_data;
	}

	public function load_jenis_pelayanan(){
		$data = $this->mst_tuslag_model->get_by('REF_JENIS_PELAYANAN', array("RJPLY_ISAKTIF"=>1), false, array('sortBy' => array('RJPLY_KODE' => 'asc')));
		$select_data=array();
		foreach ($data as $key => $value) {
		  $select_data[]=strtoupper($value->RJPLY_NAMA).' - '. $value->RJPLY_KODE;
		}
		echo json_encode($select_data);
	}

	public function load_instalasi(){
		$instalasi = $this->mst_tuslag_model->get_by('MST_UNIT_INSTALASI', array("MINS_ISAKTIF"=>1,"MINS_LEVEL"=>1), false, array('sortBy' => array('MINS_NAMA' => 'asc')));
		$select_instalasi=array();
		foreach ($instalasi as $key => $value) {
		  $select_instalasi[]=$value->MINS_NAMA.' - '. $value->MINS_KODE;;
		}
		echo json_encode($select_instalasi);
	}

	public function load_gudang_unit(){
		$instalasi = $this->mst_tuslag_model->get_by('SET_GUDANG_BARANG_MEDIS', "SGBRGM_ISAKTIF = 1", false, array('sortBy' => array('SGBRGM_NAMA' => 'asc')));
		$select_instalasi=array();
		foreach ($instalasi as $key => $value) {
		  $select_instalasi[]=$value->SGBRGM_NAMA.' - '. $value->SGBRGM_KODE;
		}
		echo json_encode($select_instalasi);
	}

	public function simpan_standar_tuslag(){
		$data_simpan = $_POST['data_simpan'];
		
		foreach ($data_simpan as $key => $value) {

		  if(isset($value['EDITED']) && $value['EDITED']==1 && !empty($value['INSTALASI']) && !empty($value['GUDANG'])){
			if($value['INSTALASI'] && $value['GUDANG'] && $value['JENIS_OBAT'] && $value['MSTUSLAG_NILAI']){
				// update 
				$_INSTALASI = explode("-", $value['INSTALASI']);
				$MST_UNIT_INST_MINS_KODE = trim($_INSTALASI[1]);
				
				$_GUDANG  = explode("-", $value['GUDANG']);
				$ST_GD_BR_MDS_SGBRGM_KODE = trim($_GUDANG[1]);

				switch (strtolower($value['JENIS_OBAT'])) {
					case 'barang jadi':
						$MSTUSLAG_JNS_OBAT = 1;
						break;
					case 'barang racikan':
						$MSTUSLAG_JNS_OBAT = 2;
						break;
				}

				switch (strtolower($value['STATUS_TUSLAG'])) {
					case 'dikenakan tuslag':
						$MSTUSLAG_STATUS = 1;
						break;
					case 'tidak dikenakan tuslag':
						$MSTUSLAG_STATUS = 2;
						break;
				}


				$fields = array(
				   $MST_UNIT_INST_MINS_KODE,
				   $ST_GD_BR_MDS_SGBRGM_KODE,
				   $MSTUSLAG_JNS_OBAT,
				   $value['MSTUSLAG_TGL_AWAL'],
				   $value['MSTUSLAG_TGL_AKHIR'],
				   $MSTUSLAG_STATUS,
				   $value['MSTUSLAG_NILAI'],
				   1,
				   $this->session->userdata('userid'),
				   $value['MSTUSLAG_KODE']

				);


				
				$r = $this->mst_tuslag_model->update_standar_tuslag($fields);
				echo  $r;
				
				return false;
			}

		  }else if(empty($value['MSTUSLAG_KODE']) && empty($value['MST_UNIT_INST_MINS_KODE'])){
			if($value['INSTALASI'] && $value['GUDANG'] && $value['JENIS_OBAT'] && $value['MSTUSLAG_NILAI']){
				// insert
				
				$_INSTALASI = explode("-", $value['INSTALASI']);
				$MST_UNIT_INST_MINS_KODE = trim($_INSTALASI[1]);
				
				$_GUDANG  = explode("-", $value['GUDANG']);
				$ST_GD_BR_MDS_SGBRGM_KODE = trim($_GUDANG[1]);

				switch (strtolower($value['JENIS_OBAT'])) {
					case 'barang jadi':
						$MSTUSLAG_JNS_OBAT = 1;
						break;
					case 'barang racikan':
						$MSTUSLAG_JNS_OBAT = 2;
						break;
				}

				switch (strtolower($value['STATUS_TUSLAG'])) {
					case 'dikenakan tuslag':
						$MSTUSLAG_STATUS = 1;
						break;
					case 'tidak dikenakan tuslag':
						$MSTUSLAG_STATUS = 2;
						break;
				}


				$fields = array(
				   $MST_UNIT_INST_MINS_KODE,
				   $ST_GD_BR_MDS_SGBRGM_KODE,
				   $MSTUSLAG_JNS_OBAT,
				   $value['MSTUSLAG_TGL_AWAL'],
				   $value['MSTUSLAG_TGL_AKHIR'],
				   $MSTUSLAG_STATUS,
				   $value['MSTUSLAG_NILAI'],
				   1,
				   $this->session->userdata('userid') 
				);
				
				$r = $this->mst_tuslag_model->insert_standar_tuslag($fields);
				
			}
			
		  }else{

		  }

		}

		echo 2;

	}


	function delete_standar_tuslag(){
		$kode_delete = $_POST['id_delete'];
	   
		$return = $this->db->delete("MST_STANDAR_TUSLAG", array("MSTUSLAG_KODE" => $kode_delete)); 
		echo $return ;
	}


	public function embalase(){
		// $action = isset($_POST['hiddenAction'])?$_POST['hiddenAction']:'';
		// $this->load->model('farmasi/farmasi_model', 'farmasi_model');

		$data['user_id'] = $this->session->userdata('userid') ;
		$data['fullname'] = $this->session->userdata('fullname') ;
		$this->render('master/mst_standar_embalase', $data, $this->menu);
	}

	public function load_seting_embalase(){
		$resdata  =  $this->mst_tuslag_model->get_seting_standar_embalase();
		echo json_encode($resdata);
	}

	public function simpan_standar_embalase() {
		$res = array(
			'status' => 0,
			'msg' => '',
			'data' => array(),
		);
		$postData = $this->input->post();
		if (!empty($postData['data_simpan'])) {
			$simpan = $this->mst_tuslag_model->simpanEmbalase($postData['data_simpan']);
			$res = $simpan;
		}
		
		header('Content-Type: application/json');
		echo json_encode($res);
	}

}

?>
