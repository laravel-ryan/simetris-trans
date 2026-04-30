<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mst_tarif_ambulance extends MY_Controller {

	public $tipe = 'simple';

	public function __construct() {
		parent::__construct();
		$model = array('menu_model', 'master/mst_tarif_ambulance_model');
		$this->load->helper('master_helper');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
		$this->db->_protect_identifiers = false;
	}

	public function index() {
		$this->menu['active'] = 3;
		$data = array();
		if ($this->tipe == 'simple') {
			$this->render('master/view_mst_tarif_ambulance', $data, $this->menu);
		} else {
			$data['group'] = '0';
			$data['listTglEntry'] = $this->mst_tarif_ambulance_model->getTglEntry();
			$data['tarifProduk'] = $this->mst_tarif_ambulance_model->getTarifByProduk();
			$data['kategoriProduk'] = $this->mst_tarif_ambulance_model->getProdukTree();
			$this->render('master/mst_tarif_ambulance', $data, $this->menu);
		}
	}

	// by nanda
	public function load_produk() {
		$q = $this->input->post('q');
		// $resProduk = $this->mst_tarif_ambulance_model->get_by('MST_PRODUK LEFT JOIN REF_KATEGORI_PLY ON REF_KATEGORI_PLY.RKPL_KODE = MST_PRODUK.REF_KATEGORI_PLY_RKPL_KODE',"MPRO_ISAKTIF = 1 AND (LOWER(MPRO_NAMA) LIKE '%".strtolower($q)."%' OR LOWER(MPRO_KODE) LIKE '%".strtolower($q)."%' OR LOWER(RKPL_NAMA) LIKE '%".strtolower($q)."%')", false, array('sortBy' => array('MPRO_NAMA' => 'asc')));
	//	$resProduk = $this->mst_tarif_ambulance_model->get_by('MST_PRODUK LEFT JOIN REF_KATEGORI_PLY ON REF_KATEGORI_PLY.RKPL_KODE = MST_PRODUK.REF_KATEGORI_PLY_RKPL_KODE',"(LOWER(MPRO_NAMA) LIKE '%".strtolower($q)."%' OR LOWER(MPRO_KODE) LIKE '%".strtolower($q)."%' OR LOWER(RKPL_NAMA) LIKE '%".strtolower($q)."%')", false, array('sortBy' => array('MPRO_NAMA' => 'asc')));
	//$resProduk = $this->mst_tarif_ambulance_model->get_by('MST_PRODUK LEFT JOIN REF_KATEGORI_PLY ON REF_KATEGORI_PLY.RKPL_KODE = MST_PRODUK.REF_KATEGORI_PLY_RKPL_KODE',"MPRO_KODE LIKE '06%' AND (LOWER(MPRO_NAMA) LIKE '%".strtolower($q)."%' OR LOWER(MPRO_KODE) LIKE '%".strtolower($q)."%' OR LOWER(RKPL_NAMA) LIKE '%".strtolower($q)."%')", false, array('sortBy' => array('MPRO_NAMA' => 'asc')));

	
	$resProduk = $this->mst_tarif_ambulance_model->getProdukTree($q);
	$res = array();
		if(!empty($resProduk)) {
			foreach ($resProduk as $val) {
				$res[] = array(
					'mpro_kode' => $val->MPRO_KODE,
					'nama_produk' => trim($val->MPRO_NAMA),
					'kat_pelayanan' => "",
					'is_aktif' => $val->MPRO_ISAKTIF,
				);
			}
		}
		echo json_encode($res);
	}

	// by nanda
	public function load_tarif() {
		$mpro_kode = $this->input->post('mpro_kode');
		$resTarif = $this->mst_tarif_ambulance_model->getTarif($mpro_kode);
		$res = array();
		if(!empty($resTarif)) {
			foreach ($resTarif as $val) {
				settype($val->MTRFAMB_DLMKOTA, 'float');
				settype($val->MTRFAMB_LUARKOTA, 'float');
				settype($val->MTRFAMB_KMDLMKOTA, 'float');
				settype($val->MTRFAMB_KMLUARKOTA, 'float');
				settype($val->MTRFAMB_AIRPORT, 'float');
				settype($val->MTRFAMB_PERSEN_PP, 'float');
                settype($val->MTRFAMB_PENGALI_PP, 'float');
                
                settype($val->MTRFAMB_TRF_PERAWAT, 'float');
                settype($val->MTRFAMB_TRF_DOKTER, 'float');
                settype($val->MTRFAMB_TRF_DOKTERSP, 'float');
                settype($val->MTRFAMB_TRF_PERAWAT_LUAR, 'float');
                settype($val->MTRFAMB_TRF_DOKTER_LUAR, 'float');
                settype($val->MTRFAMB_TRF_DOKTERSP_LUAR, 'float');
                

                
				$res[] = array(
					'mtrfamb_kode' => $val->MTRFAMB_KODE,
					'mpro_kode' => $val->MST_PRODUK_MPRO_KODE,   
					'tarif_dalamkota' => $val->MTRFAMB_DLMKOTA,
					'tarif_luarkota' => $val->MTRFAMB_LUARKOTA,
					'km_dalamkota' => $val->MTRFAMB_KMDLMKOTA,
					'km_luarkota' => $val->MTRFAMB_KMLUARKOTA,
					'tarif_airport' => $val->MTRFAMB_AIRPORT,
					'tarif_persenpp' => $val->MTRFAMB_PERSEN_PP,
                    'tarif_pengali' => $val->MTRFAMB_PENGALI_PP,
                    
                    'tarif_perawat' => $val->MTRFAMB_TRF_PERAWAT, 
                    'tarif_dokter' => $val->MTRFAMB_TRF_DOKTER, 
                    'tarif_doktersp' => $val->MTRFAMB_TRF_DOKTERSP, 
                    'tarif_perawatluar' => $val->MTRFAMB_TRF_PERAWAT_LUAR, 
                    'tarif_dokterluar' => $val->MTRFAMB_TRF_DOKTER_LUAR, 
                    'tarif_dokterspluar' => $val->MTRFAMB_TRF_DOKTERSP_LUAR, 
                    
                    'issuplemen'=>$val->MTRFAMB_ISSUPLEMEN == 1 ? true : false ,
                    
					'tgl_awal' => $val->MTRFAMB_TGL_AWAL,
					'tgl_akhir' => $val->MTRFAMB_TGL_AKHIR,
					'is_aktif' => $val->MTRFAMB_ISAKTIF == 1 ? true : false 
				);
			}
		}
		echo json_encode($res);
	}

	public function simpan() {
		$inputs = $this->input->post();
		$res = $this->mst_tarif_ambulance_model->simpan($inputs);
		$sukses = !empty($res['status']) ? 1 : 0;
		$this->log_activity('master save', serialize($res), $this->session->userdata('username'), 'Master Tarif', 'Farmasi', $_SERVER['REMOTE_ADDR'], $sukses);
		echo json_encode($res);
	}


	// // function below is deprecated by nanda
	// public function save todo() {
	// 	// insert section
	// 	/*         * ************************************************************************ */
	// 	// create
	// 	if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
	// 		$tarifTotal = formatUangKeDB($_POST['jsRS']) + formatUangKeDB($_POST['jsBHP']) + formatUangKeDB($_POST['jsAlat'])
	// 					+ formatUangKeDB($_POST['jsOperator']) + formatUangKeDB($_POST['jsAnesthesi']) + formatUangKeDB($_POST['jsParamedik']);
						
	// 		$data = array(
	// 			'kode' => $_POST['kode'],
	// 			'produk' => $_POST['produk'],
	// 			'kelas' => $_POST['kelas'],
	// 			'tarif' => $tarifTotal,
	// 			'jsRS' => formatUangKeDB($_POST['jsRS']),
	// 			'jsBHP' => formatUangKeDB($_POST['jsBHP']),
	// 			'jsAlat' => formatUangKeDB($_POST['jsAlat']),
	// 			'jsOperator' => formatUangKeDB($_POST['jsOperator']),
	// 			'jsAnesthesi' => formatUangKeDB($_POST['jsAnesthesi']),
	// 			'jsParamedik' => formatUangKeDB($_POST['jsParamedik']),
	// 			'userUpdate' => $this->session->userdata('userid')
	// 		);

	// 		$insert = $this->mst_tarif_ambulance_model->insert($data);
	// 		if ($insert == '1') {
	// 			$issukses = '1';
	// 			$this->session->set_flashdata('success', 'Data tarif berhasil disimpan');
	// 		} else {
	// 			$error = getOraError($insert);
	// 			$this->session->set_flashdata('error', $error);
	// 		}
	// 		$this->log_activity('tambah tarif', serialize($data), $this->session->userdata('username'), 'master tarif', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);

	// 		// end of insert section
	// 		/*             * ************************************************************************ */


	// 		// update section
	// 		/*             * ************************************************************************ */
	// 	} else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
	// 		$tarifTotal = formatUangKeDB($_POST['jsRS']) + formatUangKeDB($_POST['jsBHP']) + formatUangKeDB($_POST['jsAlat'])
	// 					+ formatUangKeDB($_POST['jsOperator']) + formatUangKeDB($_POST['jsAnesthesi']) + formatUangKeDB($_POST['jsParamedik']);
						
	// 		$data = array(
	// 			'kode' => $_POST['kode'],
	// 			'produk' => $_POST['produk'],
	// 			'kelas' => $_POST['kelas'],
	// 			'tarif' => $tarifTotal,
	// 			'jsRS' => formatUangKeDB($_POST['jsRS']),
	// 			'jsBHP' => formatUangKeDB($_POST['jsBHP']),
	// 			'jsAlat' => formatUangKeDB($_POST['jsAlat']),
	// 			'jsOperator' => formatUangKeDB($_POST['jsOperator']),
	// 			'jsAnesthesi' => formatUangKeDB($_POST['jsAnesthesi']),
	// 			'jsParamedik' => formatUangKeDB($_POST['jsParamedik']),
	// 			'userUpdate' => $this->session->userdata('userid')
	// 		);

	// 		$update = $this->mst_tarif_ambulance_model->update($data);
	// 		if ($update == '1') {
	// 			$issukses = '1';
	// 			$this->session->set_flashdata('success', 'Data tarif berhasil diubah');
	// 		} else {
	// 			$error = getOraError($update);
	// 			$this->session->set_flashdata('error', $error);
	// 		}
	// 		$this->log_activity('ubah tarif', $_POST['kode'], $this->session->userdata('username'), 'master tarif', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
	// 	}
	// 	redirect('master/mst_tarif_ambulance');
	// 	// end of update section
	// 	/*         * ************************************************************************ */
	// }

	// // delete section
	// /*     * ************************************************************************ */
	// public function del todo() {
	// 	if (!empty($_POST['id'])) {
	// 		$id = $_POST['id'];
	// 		$delete = $this->mst_tarif_ambulance_model->delete($id);
	// 		if ($delete == '1') {
	// 			$issukses = '1';
	// 			$this->session->set_flashdata('success', 'Data tarif berhasil dihapus');
	// 		} else {
	// 			$error = getOraError($delete);
	// 			$this->session->set_flashdata('error', $error);
	// 		}
	// 		$this->log_activity('hapus tarif', $_POST['kode'], $this->session->userdata('username'), 'master tarif', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
	// 	}
	// }

	// end of delete section
	/*     * ************************************************************************ */


	// function get_form_values todo() {
	// 	if (!empty($_POST['id'])) {
	// 		$id = $_POST['id'];
	// 		$data = $this->mst_tarif_ambulance_model->get_tarif_ambulance_by_id($id);
	// 		foreach ($data->result() as $row){
	// 			$re_data = array(
	// 				'kode' => $row->MTRFAMB_KODE,
	// 				'produk' => $row->MST_PRODUK_MPRO_KODE, 
	// 				'tarif' => number_format($row->MTRFAMB_DLMKOTA, 2, ',', '.'),
	// 				'tgglMulai' => !empty($row->MTRFAMB_TGL_AWAL)?orclTimetoDate($row->MTRFAMB_TGL_AWAL):' ',
	// 				'tgglAkhir' => !empty($row->MTRFAMB_TGL_AKHIR)?orclTimetoDate($row->MTRFAMB_TGL_AKHIR):' ',
	// 				'jsRS' => number_format($row->MTRFAMB_LUARKOTA, 2, ',', '.'),
	// 				'jsBHP' => number_format($row->MTRFAMB_KMDLMKOTA, 2, ',', '.'),
	// 				'jsAlat' => number_format($row->MTRFAMB_KMLUARKOTA, 2, ',', '.'),
	// 				'jsOperator' => number_format($row->MTRFAMB_AIRPORT, 2, ',', '.'),
	// 				'jsAnesthesi' => number_format($row->MTRFAMB_PERSEN_PP, 2, ',', '.'),
	// 				'jsParamedik' => number_format($row->MTRFAMB_PENGALI_PP, 2, ',', '.')
	// 			);
	// 		}
	// 		echo json_encode($re_data);
	// 	} else {
	// 		redirect('master/mst_tarif_ambulance');
	// 	}
	// }

	// // search section by ajax
	// /*     * ************************************************************************ */
	// function search() {
	// 	if (!empty($_POST['key'])) {
	// 		$key = strtolower($_POST['key']);
	// 		$data = $this->mst_tarif_ambulance_model->get_tarif_ambulance_by_id($key);
	// 		foreach ($data->result() as $row){
	// 			$tglAwal = !empty($row->MTRFAMB_TGL_AWAL)?orclTimetoDate($row->MTRFAMB_TGL_AWAL):' ';
	// 			$tglAkhir = !empty($row->MTRFAMB_TGL_AKHIR)?orclTimetoDate($row->MTRFAMB_TGL_AKHIR):' ';
	// 			echo '<tr id="' . $row->MTRFAMB_KODE . '" class="value">';
	// 			echo '<td>' . $row->MPRO_NAMA . '</td>'; 
	// 			echo '<td>' . $tglAwal . '</td>';
	// 			echo '<td>' . $tglAkhir . '</td>';
	// 			echo '<td style="text-align:right">' . number_format($row->MTRFAMB_LUARKOTA, 2, ',', '.') . '</td>';
	// 			echo '<td style="text-align:right">' . number_format($row->MTRFAMB_KMDLMKOTA, 2, ',', '.') . '</td>';
	// 			echo '<td style="text-align:right">' . number_format($row->MTRFAMB_KMLUARKOTA, 2, ',', '.') . '</td>';
	// 			echo '<td style="text-align:right">' . number_format($row->MTRFAMB_AIRPORT, 2, ',', '.') . '</td>';
	// 			echo '<td style="text-align:right">' . number_format($row->MTRFAMB_PERSEN_PP, 2, ',', '.') . '</td>';
	// 			echo '<td style="text-align:right">' . number_format($row->MTRFAMB_PENGALI_PP, 2, ',', '.') . '</td>';
	// 			echo '<td style="text-align:right">' . number_format($row->MTRFAMB_DLMKOTA, 2, ',', '.') . '</td>';
	// 			echo '<td>' . orclTimetoDate($row->MTRFAMB_LASTUPDATE) . '</td>';
	// 			echo '</tr>';
	// 		}
	// 	} else {
	// 		redirect('master/mst_tarif_ambulance');
	// 	}
	// }
// //
// 	// end of search section
// 	/*     * ************************************************************************ */

	function getTarifByProduk(){
		if (!empty($_POST['idProduk'])) {
			$key = $_POST['idProduk'];
			$this->menu['active'] = 3;
			$data['listTglEntry'] = $this->mst_tarif_ambulance_model->getTglEntry();
			$data['tarifProduk'] = $this->mst_tarif_ambulance_model->getTarifByProduk();
			$data['kategoriProduk'] = $this->mst_tarif_ambulance_model->getProdukTree();
			$data['group'] = $key;
			$this->render('master/mst_tarif_ambulance', $data, $this->menu);
		}
	}
	
	// public function saveData todo(){
	// 	if($_POST['name'] == 'jasaRS'){
	// 		$col = 'MTRFAMB_LUARKOTA';
	// 		$isJasa = true;
	// 		$val = formatUangKeDB($_POST['value']);
	// 	}else if($_POST['name'] == 'jasaBHP'){
	// 		$col = 'MTRFAMB_KMDLMKOTA';
	// 		$isJasa = true;
	// 		$val = formatUangKeDB($_POST['value']);
	// 	}else if($_POST['name'] == 'jasaAlat'){
	// 		$col = 'MTRFAMB_KMLUARKOTA';
	// 		$isJasa = true;
	// 		$val = formatUangKeDB($_POST['value']);
	// 	}else if($_POST['name'] == 'jasaOper'){
	// 		$col = 'MTRFAMB_AIRPORT';
	// 		$isJasa = true;
	// 		$val = formatUangKeDB($_POST['value']);
	// 	}else if($_POST['name'] == 'jasaAnes'){
	// 		$col = 'MTRFAMB_PERSEN_PP';
	// 		$isJasa = true;
	// 		$val = formatUangKeDB($_POST['value']);
	// 	}else if($_POST['name'] == 'jasaParam'){
	// 		$col = 'MTRFAMB_PENGALI_PP';
	// 		$isJasa = true;
	// 		$val = formatUangKeDB($_POST['value']);
	// 	}else if($_POST['name'] == 'tglAkhir'){
	// 		$col = 'MTRFAMB_TGL_AKHIR';
	// 		$isJasa = false;
	// 		$val = dateInternational($_POST['value']);
	// 	}else if($_POST['name'] == 'tglAwal'){
	// 		$col = 'MTRFAMB_TGL_AWAL';
	// 		$isJasa = false;
	// 		$val = dateInternational($_POST['value']);
	// 	}else if($_POST['name'] == 'produk'){
	// 		$col = 'MST_PRODUK_MPRO_KODE';
	// 		$isJasa = false;
	// 		$val = $_POST['value'];
	// 	}
		
	// 	$upd_produk = $this->mst_tarif_ambulance_model->updateCol($col,$val,$_POST['pk'],$isJasa);
		
	// }
	 
	
	function getProduk() {
		$data = $this->mst_tarif_ambulance_model->getAllProduk();
		while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {
			$re_data[] = array(
				'value' => $row['MPRO_KODE'],
				'text' => $row['MPRO_NAMA']
			);
		}
		
		echo json_encode($re_data);
	}
	
	// function aktifasiTarif todo(){
	// 	$data = array(
	// 		":pTipe" => "aktif",
	// 		":pKode" => '',
	// 		":pProdukKode" => '',
	// 		":pKelasKode" => '',
	// 		":pTarif" => '',
	// 		":pJsrs" => '',
	// 		":pJsbhp" => '',
	// 		":pJsalat" => '',
	// 		":pJpoperator" => '',
	// 		":pJpanesthesi" => '',
	// 		":pJpparamedik" => '',
	// 		":pUserUpdate" => $this->session->userdata('userid'),
	// 		":pTglAwal" => dateInternational($_POST['tglAwal']),
	// 		":pTglAkhir" => dateInternational($_POST['tglAkhir']).' 11:59:59 PM',
	// 		":pTglEntry" => dateInternational($_POST['tglEntry']),
	// 		':retval' => ''
	// 	);

	// 	$aktif = $this->mst_tarif_ambulance_model->aktifasi($data);
	// 	if ($aktif == '1') {
	// 		$issukses = '1';
	// 		$this->session->set_flashdata('success', 'Data tarif berhasil diaktifasi');
	// 	} else {
	// 		$error = getOraError($aktif);
	// 		$this->session->set_flashdata('error', $error);
	// 	}
	// 	$this->log_activity('aktifasi tarif', $_POST['kode'], $this->session->userdata('username'), 'master tarif', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
		
	// 	$listTglEntry = $this->mst_tarif_ambulance_model->getTglEntry();
	// 	for($i=0; $i<sizeOf($listTglEntry); $i++){
	// 		echo '<option value="'.$listTglEntry[$i]['tanggal'].'">'.$listTglEntry[$i]['tanggal'].'</value>';
	// 	}
		
	// }
	
	function searchByNamaTgl(){
		$tgl = $_POST['cariTglAwal'];
		$nama = $_POST['cariNama'];
		if (!empty($tgl) || !empty($nama)) {
			$this->menu['active'] = 3;
			$data['listTarif'] = $this->mst_tarif_ambulance_model->getTarifByNamaTgl($nama,$tgl);
			$data['listTglEntry'] = $this->mst_tarif_ambulance_model->getTglEntry();
			$data['kategoriProduk'] = $this->mst_tarif_ambulance_model->getProdukTree();
			$this->render('master/mst_tarif_ambulance', $data, $this->menu);
		}
	}
	
}
