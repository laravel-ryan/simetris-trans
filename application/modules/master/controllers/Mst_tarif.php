<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mst_tarif extends MY_Controller {

	public $tipe = 'simple';

	public function __construct() {
		parent::__construct();
		$model = array('menu_model', 'master/mst_tarif_model');
		$this->load->helper('master_helper');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
		$this->db->_protect_identifiers = false;
	}

	public function index() {
		$this->menu['active'] = 3;
		$data = array();
		if ($this->tipe == 'simple') {
			$this->render('master/view_mst_tarif', $data, $this->menu);
		} else {
			$data['group'] = '0';
			$data['listTglEntry'] = $this->mst_tarif_model->getTglEntry();
			$data['tarifProduk'] = $this->mst_tarif_model->getTarifByProduk();
			$data['kategoriProduk'] = $this->mst_tarif_model->getProdukTree();
			$this->render('master/mst_tarif', $data, $this->menu);
		}
	}

	// by nanda
	public function load_produk() {
		$q = $this->input->post('q');
		// $resProduk = $this->mst_tarif_model->get_by('MST_PRODUK LEFT JOIN REF_KATEGORI_PLY ON REF_KATEGORI_PLY.RKPL_KODE = MST_PRODUK.REF_KATEGORI_PLY_RKPL_KODE',"MPRO_ISAKTIF = 1 AND (LOWER(MPRO_NAMA) LIKE '%".strtolower($q)."%' OR LOWER(MPRO_KODE) LIKE '%".strtolower($q)."%' OR LOWER(RKPL_NAMA) LIKE '%".strtolower($q)."%')", false, array('sortBy' => array('MPRO_NAMA' => 'asc')));
		$resProduk = $this->mst_tarif_model->get_by('MST_PRODUK LEFT JOIN REF_KATEGORI_PLY ON REF_KATEGORI_PLY.RKPL_KODE = MST_PRODUK.REF_KATEGORI_PLY_RKPL_KODE',"(LOWER(MPRO_NAMA) LIKE '%".strtolower($q)."%' OR LOWER(MPRO_KODE) LIKE '%".strtolower($q)."%' OR LOWER(RKPL_NAMA) LIKE '%".strtolower($q)."%')", false, array('sortBy' => array('MPRO_NAMA' => 'asc')));
		$res = array();
		if(!empty($resProduk)) {
			foreach ($resProduk as $val) {
				$res[] = array(
					'mpro_kode' => $val->MPRO_KODE,
					'nama_produk' => trim($val->MPRO_NAMA),
					'kat_pelayanan' => $val->RKPL_NAMA,
					'is_aktif' => $val->MPRO_ISAKTIF,
				);
			}
		}
		echo json_encode($res);
	}

	// by nanda
	public function load_tarif() {
		$mpro_kode = $this->input->post('mpro_kode');
		$resTarif = $this->mst_tarif_model->getTarif($mpro_kode);
		$res = array();
		if(!empty($resTarif)) {
			foreach ($resTarif as $val) {
				settype($val->MT_TARIF, 'float');
				settype($val->MT_JSRS, 'float');
				settype($val->MT_JSBHP, 'float');
				settype($val->MT_JSALAT, 'float');
				settype($val->MT_JPOPERATOR, 'float');
				settype($val->MT_JPANESTHESI, 'float');
				settype($val->MT_JPPARAMEDIK, 'float');
				$res[] = array(
					'mt_kode' => $val->MT_KODE,
					'mpro_kode' => $val->MST_PRODUK_MPRO_KODE,
					'rlks_kode' => $val->RKLS_KODE,
					'kelas' => $val->RKLS_NAMA.' - '.$val->RKLS_KODE,
					'total_tarif' => $val->MT_TARIF,
					'jasa_rs' => $val->MT_JSRS,
					'jasa_bhp' => $val->MT_JSBHP,
					'jasa_alat' => $val->MT_JSALAT,
					'jasa_operator' => $val->MT_JPOPERATOR,
					'jasa_anesthesi' => $val->MT_JPANESTHESI,
					'jasa_paramedik' => $val->MT_JPPARAMEDIK,
					'tgl_awal' => $val->MT_TGL_AWAL,
					'tgl_akhir' => $val->MT_TGL_AKHIR,
					'is_aktif' => $val->MT_ISAKTIF == 1 ? true : false,
					'mt_catatan'=>$val->MT_CATATAN
				);
			}
		}
		echo json_encode($res);
	}

	public function simpan() {
		$inputs = $this->input->post();
		$res = $this->mst_tarif_model->simpan($inputs);
		$sukses = !empty($res['status']) ? 1 : 0;
		$this->log_activity('master save', serialize($res), $this->session->userdata('username'), 'Master Tarif', 'Farmasi', $_SERVER['REMOTE_ADDR'], $sukses);
		echo json_encode($res);
	}


	// function below is deprecated by nanda
	public function save() {
		// insert section
		/*         * ************************************************************************ */
		// create
		if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
			$tarifTotal = formatUangKeDB($_POST['jsRS']) + formatUangKeDB($_POST['jsBHP']) + formatUangKeDB($_POST['jsAlat'])
						+ formatUangKeDB($_POST['jsOperator']) + formatUangKeDB($_POST['jsAnesthesi']) + formatUangKeDB($_POST['jsParamedik']);
						
			$data = array(
				'kode' => $_POST['kode'],
				'produk' => $_POST['produk'],
				'kelas' => $_POST['kelas'],
				'tarif' => $tarifTotal,
				'jsRS' => formatUangKeDB($_POST['jsRS']),
				'jsBHP' => formatUangKeDB($_POST['jsBHP']),
				'jsAlat' => formatUangKeDB($_POST['jsAlat']),
				'jsOperator' => formatUangKeDB($_POST['jsOperator']),
				'jsAnesthesi' => formatUangKeDB($_POST['jsAnesthesi']),
				'jsParamedik' => formatUangKeDB($_POST['jsParamedik']),
				'userUpdate' => $this->session->userdata('userid')
			);

			$insert = $this->mst_tarif_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
				$this->session->set_flashdata('success', 'Data tarif berhasil disimpan');
			} else {
				$error = getOraError($insert);
				$this->session->set_flashdata('error', $error);
			}
			$this->log_activity('tambah tarif', serialize($data), $this->session->userdata('username'), 'master tarif', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);

			// end of insert section
			/*             * ************************************************************************ */


			// update section
			/*             * ************************************************************************ */
		} else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
			$tarifTotal = formatUangKeDB($_POST['jsRS']) + formatUangKeDB($_POST['jsBHP']) + formatUangKeDB($_POST['jsAlat'])
						+ formatUangKeDB($_POST['jsOperator']) + formatUangKeDB($_POST['jsAnesthesi']) + formatUangKeDB($_POST['jsParamedik']);
						
			$data = array(
				'kode' => $_POST['kode'],
				'produk' => $_POST['produk'],
				'kelas' => $_POST['kelas'],
				'tarif' => $tarifTotal,
				'jsRS' => formatUangKeDB($_POST['jsRS']),
				'jsBHP' => formatUangKeDB($_POST['jsBHP']),
				'jsAlat' => formatUangKeDB($_POST['jsAlat']),
				'jsOperator' => formatUangKeDB($_POST['jsOperator']),
				'jsAnesthesi' => formatUangKeDB($_POST['jsAnesthesi']),
				'jsParamedik' => formatUangKeDB($_POST['jsParamedik']),
				'userUpdate' => $this->session->userdata('userid')
			);

			$update = $this->mst_tarif_model->update($data);
			if ($update == '1') {
				$issukses = '1';
				$this->session->set_flashdata('success', 'Data tarif berhasil diubah');
			} else {
				$error = getOraError($update);
				$this->session->set_flashdata('error', $error);
			}
			$this->log_activity('ubah tarif', $_POST['kode'], $this->session->userdata('username'), 'master tarif', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
		}
		redirect('master/mst_tarif');
		// end of update section
		/*         * ************************************************************************ */
	}

	// delete section
	/*     * ************************************************************************ */
	public function del() {
		if (!empty($_POST['id'])) {
			$id = $_POST['id'];
			$delete = $this->mst_tarif_model->delete($id);
			if ($delete == '1') {
				$issukses = '1';
				$this->session->set_flashdata('success', 'Data tarif berhasil dihapus');
			} else {
				$error = getOraError($delete);
				$this->session->set_flashdata('error', $error);
			}
			$this->log_activity('hapus tarif', $_POST['kode'], $this->session->userdata('username'), 'master tarif', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
		}
	}

	// end of delete section
	/*     * ************************************************************************ */


	function get_form_values() {
		if (!empty($_POST['id'])) {
			$id = $_POST['id'];
			$data = $this->mst_tarif_model->get_tarif_by_id($id);
			foreach ($data->result() as $row){
				$re_data = array(
					'kode' => $row->MT_KODE,
					'produk' => $row->MST_PRODUK_MPRO_KODE,
					'kelas' => $row->REF_KELAS_RLKS_KODE,
					'tarif' => number_format($row->MT_TARIF, 2, ',', '.'),
					'tgglMulai' => !empty($row->MT_TGL_AWAL)?orclTimetoDate($row->MT_TGL_AWAL):' ',
					'tgglAkhir' => !empty($row->MT_TGL_AKHIR)?orclTimetoDate($row->MT_TGL_AKHIR):' ',
					'jsRS' => number_format($row->MT_JSRS, 2, ',', '.'),
					'jsBHP' => number_format($row->MT_JSBHP, 2, ',', '.'),
					'jsAlat' => number_format($row->MT_JSALAT, 2, ',', '.'),
					'jsOperator' => number_format($row->MT_JPOPERATOR, 2, ',', '.'),
					'jsAnesthesi' => number_format($row->MT_JPANESTHESI, 2, ',', '.'),
					'jsParamedik' => number_format($row->MT_JPPARAMEDIK, 2, ',', '.')
				);
			}
			echo json_encode($re_data);
		} else {
			redirect('master/mst_tarif');
		}
	}

	// search section by ajax
	/*     * ************************************************************************ */
	function search() {
		if (!empty($_POST['key'])) {
			$key = strtolower($_POST['key']);
			$data = $this->mst_tarif_model->get_tarif_by_id($key);
			foreach ($data->result() as $row){
				$tglAwal = !empty($row->MT_TGL_AWAL)?orclTimetoDate($row->MT_TGL_AWAL):' ';
				$tglAkhir = !empty($row->MT_TGL_AKHIR)?orclTimetoDate($row->MT_TGL_AKHIR):' ';
				echo '<tr id="' . $row->MT_KODE . '" class="value">';
				echo '<td>' . $row->MPRO_NAMA . '</td>';
				echo '<td>' . $row->RKLS_NAMA . '</td>';
				echo '<td>' . $tglAwal . '</td>';
				echo '<td>' . $tglAkhir . '</td>';
				echo '<td style="text-align:right">' . number_format($row->MT_JSRS, 2, ',', '.') . '</td>';
				echo '<td style="text-align:right">' . number_format($row->MT_JSBHP, 2, ',', '.') . '</td>';
				echo '<td style="text-align:right">' . number_format($row->MT_JSALAT, 2, ',', '.') . '</td>';
				echo '<td style="text-align:right">' . number_format($row->MT_JPOPERATOR, 2, ',', '.') . '</td>';
				echo '<td style="text-align:right">' . number_format($row->MT_JPANESTHESI, 2, ',', '.') . '</td>';
				echo '<td style="text-align:right">' . number_format($row->MT_JPPARAMEDIK, 2, ',', '.') . '</td>';
				echo '<td style="text-align:right">' . number_format($row->MT_TARIF, 2, ',', '.') . '</td>';
				echo '<td>' . orclTimetoDate($row->MT_LASTUPDATE) . '</td>';
				echo '</tr>';
			}
		} else {
			redirect('master/mst_tarif');
		}
	}
//
	// end of search section
	/*     * ************************************************************************ */

	function getTarifByProduk(){
		if (!empty($_POST['idProduk'])) {
			$key = $_POST['idProduk'];
			$this->menu['active'] = 3;
			$data['listTglEntry'] = $this->mst_tarif_model->getTglEntry();
			$data['tarifProduk'] = $this->mst_tarif_model->getTarifByProduk();
			$data['kategoriProduk'] = $this->mst_tarif_model->getProdukTree();
			$data['group'] = $key;
			$this->render('master/mst_tarif', $data, $this->menu);
		}
	}
	
	public function saveData(){
		if($_POST['name'] == 'jasaRS'){
			$col = 'MT_JSRS';
			$isJasa = true;
			$val = formatUangKeDB($_POST['value']);
		}else if($_POST['name'] == 'jasaBHP'){
			$col = 'MT_JSBHP';
			$isJasa = true;
			$val = formatUangKeDB($_POST['value']);
		}else if($_POST['name'] == 'jasaAlat'){
			$col = 'MT_JSALAT';
			$isJasa = true;
			$val = formatUangKeDB($_POST['value']);
		}else if($_POST['name'] == 'jasaOper'){
			$col = 'MT_JPOPERATOR';
			$isJasa = true;
			$val = formatUangKeDB($_POST['value']);
		}else if($_POST['name'] == 'jasaAnes'){
			$col = 'MT_JPANESTHESI';
			$isJasa = true;
			$val = formatUangKeDB($_POST['value']);
		}else if($_POST['name'] == 'jasaParam'){
			$col = 'MT_JPPARAMEDIK';
			$isJasa = true;
			$val = formatUangKeDB($_POST['value']);
		}else if($_POST['name'] == 'tglAkhir'){
			$col = 'MT_TGL_AKHIR';
			$isJasa = false;
			$val = dateInternational($_POST['value']);
		}else if($_POST['name'] == 'tglAwal'){
			$col = 'MT_TGL_AWAL';
			$isJasa = false;
			$val = dateInternational($_POST['value']);
		}else if($_POST['name'] == 'kelas'){
			$col = 'REF_KELAS_RLKS_KODE';
			$isJasa = false;
			$val = $_POST['value'];
		}else if($_POST['name'] == 'produk'){
			$col = 'MST_PRODUK_MPRO_KODE';
			$isJasa = false;
			$val = $_POST['value'];
		}
		
		$upd_produk = $this->mst_tarif_model->updateCol($col,$val,$_POST['pk'],$isJasa);
		
	}
	
	function getKelas() {
		$data = $this->mst_tarif_model->getAllKelas();
		foreach ($data->result() as $row){
			$re_data[] = array(
				'value' => $row->RKLS_KODE,
				'text' => $row->RKLS_NAMA
			);
		}
		
		echo json_encode($re_data);
	}
	
	function getProduk() {
		$data = $this->mst_tarif_model->getAllProduk();
		while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {
			$re_data[] = array(
				'value' => $row['MPRO_KODE'],
				'text' => $row['MPRO_NAMA']
			);
		}
		
		echo json_encode($re_data);
	}
	
	function aktifasiTarif(){
		$data = array(
			":pTipe" => "aktif",
			":pKode" => '',
			":pProdukKode" => '',
			":pKelasKode" => '',
			":pTarif" => '',
			":pJsrs" => '',
			":pJsbhp" => '',
			":pJsalat" => '',
			":pJpoperator" => '',
			":pJpanesthesi" => '',
			":pJpparamedik" => '',
			":pUserUpdate" => $this->session->userdata('userid'),
			":pTglAwal" => dateInternational($_POST['tglAwal']),
			":pTglAkhir" => dateInternational($_POST['tglAkhir']).' 11:59:59 PM',
			":pTglEntry" => dateInternational($_POST['tglEntry']),
			':retval' => ''
		);

		$aktif = $this->mst_tarif_model->aktifasi($data);
		if ($aktif == '1') {
			$issukses = '1';
			$this->session->set_flashdata('success', 'Data tarif berhasil diaktifasi');
		} else {
			$error = getOraError($aktif);
			$this->session->set_flashdata('error', $error);
		}
		$this->log_activity('aktifasi tarif', $_POST['kode'], $this->session->userdata('username'), 'master tarif', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
		
		$listTglEntry = $this->mst_tarif_model->getTglEntry();
		for($i=0; $i<sizeOf($listTglEntry); $i++){
			echo '<option value="'.$listTglEntry[$i]['tanggal'].'">'.$listTglEntry[$i]['tanggal'].'</value>';
		}
		
	}
	
	function searchByNamaTgl(){
		$tgl = $_POST['cariTglAwal'];
		$nama = $_POST['cariNama'];
		if (!empty($tgl) || !empty($nama)) {
			$this->menu['active'] = 3;
			$data['listTarif'] = $this->mst_tarif_model->getTarifByNamaTgl($nama,$tgl);
			$data['listTglEntry'] = $this->mst_tarif_model->getTglEntry();
			$data['kategoriProduk'] = $this->mst_tarif_model->getProdukTree();
			$this->render('master/mst_tarif', $data, $this->menu);
		}
	}
	
}
