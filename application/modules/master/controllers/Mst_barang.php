<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');
/* ardhitya was here */
class Mst_barang extends MY_Controller {
	public $data;
	public function __construct() {
		parent::__construct();
		$model = array('master/mst_barang_model','referensi/ref_kel_barang_medis_model','referensi/ref_jenis_barang_medis_model');
		$this->load->model($model);
		//$this->load->library('form_validation');
		$this->menu['top_menu'] = TRUE;
		$this->data['rumus_unit']='<br>SMin = (Serapan 3 bulan/90) x 3 <br>SMax = (Serapan 3 bulan/90) x 10 ';
		$this->data['rumus_gudang']='<input type="radio" name="sourceMinMax" value="unit"> Unit Instalasi Gudang<br><input type="radio" name="sourceMinMax" value="serapan"> Serapan Seluruh Unit Farmasi';

	}

	public function minmaxstok(){
		$this->menu['title'] = 'Master Min Max Barang';
        $this->menu['bootstrap3'] = TRUE;
        $this->menu['bootstrap3_simplex'] = TRUE;
		
		$this->load->model('referensi/set_gudang_barang_medis');
		$userid = $this->session->userdata('userid');
		$gudang_instalasi = $this->set_gudang_barang_medis->get_gudang_barang_medis_by_userid($userid);
		if($gudang_instalasi){
			$gudang_instalasi= (array) $gudang_instalasi[0];
			$this->data['gudang_instalasi']=  $gudang_instalasi;
			$this->data['default_gudang_instalasi'] = $gudang_instalasi['MINS_KODE'];
			$penyedia_barang = $gudang_instalasi['REF_PENYEDIA_BARANG_RPBRG_KODE'];
		}
		$this->data['opsiPenyediaBarang'] = $this->set_gudang_barang_medis->get_by('REF_PENYEDIA_BARANG', "RPBRG_ISAKTIF = 1", false, array('sortBy' => array('RPBRG_KODE' => 'asc')));
        //$this->data['gudang_unit'] = $this->set_gudang_barang_medis->get_by('SET_GUDANG_BARANG_MEDIS', "REF_PENYEDIA_BARANG_RPBRG_KODE=$penyedia_barang", false, array('sortBy' => array('REF_PENYEDIA_BARANG_RPBRG_KODE' => 'asc')));
		$this->data['gudang_unit'] = $this->db->query("SELECT * FROM SET_GUDANG_BARANG_MEDIS WHERE REF_PENYEDIA_BARANG_RPBRG_KODE='$penyedia_barang' ORDER BY SGBRGM_IS_STATUS")->result_array();
		$this->data['kpl_barang'] = $this->ref_kel_barang_medis_model->get_kel_barang_medis()->result_array();
		$this->data['jenis_barang'] = $this->ref_jenis_barang_medis_model->get_jenis_barang_medis()->result_array();
		$this->render('view_minmaxstok', $this->data, $this->menu, FALSE);
	}

	public function getlistminmaxbarang(){
		$args = $this->input->post();
		$data['data'] = $this->mst_barang_model->getMinMax($args);
		$data['lastBatch'] = $this->mst_barang_model->getLastDateBatch($args);
		$data['isGudang'] = $this->input->post('MST_UNIT_INST_MINS_KODE') == FARMASI_MINS_KODE_GUDANG ? 1 : 0;
		echo json_encode($data);
	}

	public function simpanminmaxstok(){
		$args = $this->input->post();
		$args['USERUPDATE'] = $this->session->userdata('userid');
		$result = array("success"=>1,"msg","Penyimpanan berhasil");
		$doresult = $this->mst_barang_model->simpanminmax($args);
		echo json_encode($result);
		/*
		[MBMDS_KODE] => HATGG00002
	    [MBMDS_BARCODE] => HATGG00002
	    [REF_PENYD_BRNG_RPBRG_KODE] => H
	    [MBMDS_NAMA_DAGANG] => Arc Bar
	    [MBMDS_IS_KONSINYASI] => 0
	    [MBMDS_BRG_JADI] => 1
	    [REF_SATUAN_BARANG_RSBRG_KODE] => 029
	    [REF_SEDIAAN_BR_RBSBRG_KODE] => 
	    [REF_KELAS_OBAT_RKOBT_KODE] => 
	    [REF_KEL_BRNG_MDS_RKBRGM_KODE] => GG
	    [REF_GOLONGAN_OBAT_RGOBT_KODE] => 00
	    [REF_JENIS_AMHP_RJAMHP_KODE] => 
	    [MBMDS_ISGENERIK] => 1
	    [MBMDS_IS_SITOSTATIKA] => 
	    [MBMDS_IS_TUNGGAL] => 
	    [MBMDS_IS_LAWAN] => 0
	    [MBMDS_IS_NARKOTIKA] => 0
	    [MBMDS_IS_ANTIBIOTIK] => 
	    [MBMDS_IS_HERBAL] => 
	    [RF_SUB_FRMKLG_RSFAR_KODE] => 
	    [MBMDS_IS_DPHO] => 
	    [MBMDS_ISAKTIF] => 1
	    [MBMDS_LASTUPDATE] => 04-SEP-14
	    [MBMDS_USERUPDATE] => 35
	    [REF_DPHO_ASKES_KDOBAT] => 
	    [MBMDS_ALOKASI_DANA] => 1
	    [REF_JNS_BM_RJBRGM_KODE] => AT
	    [MBMDS_IS_AMHP] => 
	    [MBMDS_IS_SIGNA] => 1
	    [MBMDS_ID] => 1774
	    [REF_KELAS_TERAPI_RKT_KODE] => 
	    [MBMDS_IS_HIGH_ALERT] => 0
	    [MBMDS_IS_HOT] => 0
	    [MBMDS_IS_KETERANGAN] => 
	    [MBMDS_JENIS_BRG_MEDIS_SIMAK] => 3
	    [MBMDS_NAMA_FORNAS] => 
	    [MBMDS_NAMA_EKATALOG] => 
	    [MBMDS_NAMA_OBAT] => Arc Bar
	    [REF_SAT_BRG_RSBRG_KODE_VOLUME] => 
	    [REF_SAT_BRG_RSBRG_KODE_KUAT] => 
	    [MBMDS_KEKUATAN] => 
	    [MBMDS_VOLUME] => 
	    [MBMDS_IS_STATUS_TARIF] => 1
	    [MMBM_ID] => 
	    [MST_UNIT_INST_MINS_KODE] => 
	    [MST_BR_MEDIS_MBMDS_KODE] => 
	    [MMBM_MINSTOK] => 10
	    [MMBM_MAXSTOK] => 10
	    [MMBM_LASTUPDATE] => 
	    [MMBM_USERUPDATE] => 

		*/

	}

	function downloadxls(){

		$args = $this->input->post();
		$data = $this->mst_barang_model->getMinMax($args);
		

		$array_print = array();
		foreach ($data as $key => $value) {
			$array_print[$key][]=$value['MBMDS_KODE'];
			$array_print[$key][]=$value['MBMDS_NAMA_DAGANG'];
			$array_print[$key][]=$value['RJBRGM_NAMA'];
			$array_print[$key][]=$value['RKBRGM_NAMA'];
			$array_print[$key][]=$value['MMBM_MINSTOK'];
			$array_print[$key][]=$value['MMBM_MAXSTOK'];
			$array_print[$key][]=$value['MMBM_MINSTOK_BATCH_APL'];
			$array_print[$key][]=$value['MMBM_MAXSTOK_BATCH_APL'];

			
		}

		$header = array();
		$tableheader = array("Kode Barang", "Nama Barang","Jenis","Kelompok","Min Stok", "Max Stok","Min Stok (APL)", "Max Stok (APL)");
		$this->load->library('xlsx');
		array_unshift($array_print, $tableheader);
		$objWriter = new XLSXWriter();
		$objWriter->writeSheet($array_print, 'LAPORAN MINIMUM MAXIMUM STOK BARANG', $header);
		$filename = "Master_Minimum/Maximum_Barang.xlsx";
		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8'); 
		header('Content-Disposition: attachment;filename="' . $filename . '"'); 
		header('Cache-Control: max-age=0'); 
		echo $objWriter->writeToString();
	}

	public function batchminmax(){
		// $tes = array(0,120,360,0,0,160);
		// $t = microtime(true);
		// echo '<pre style="text-align:left">Mst_barang.php:'.__LINE__.";\n";
		// print_r($t."\n");
		// print_r(round(stats_standard_deviation($tes, true))."\n");
		// echo ((microtime(true) - $t)*1000)."\n";
		// sleep(1);

		// $t = microtime(true);
		// echo '<pre style="text-align:left">Mst_barang.php:'.__LINE__.";\n";
		// print_r($t."\n");
		// print_r(round(fStdev($tes))."\n");
		// echo ((microtime(true) - $t)*1000)."\n";
		// sleep(1);

		// $t = microtime(true);
		// echo '<pre style="text-align:left">Mst_barang.php:'.__LINE__.";\n";
		// print_r($t."\n");
		// print_r(round(fStdevNanda($tes))."\n");
		// echo ((microtime(true) - $t)*1000)."\n";
		// sleep(1);

		// echo '<pre style="text-align:left">Mst_barang.php:'.__LINE__.";\n";
		// print_r('okee');
		// die("\n;nanda;");
		$params = array(
			'isGudang' => $this->input->post('MST_UNIT_INST_MINS_KODE') == FARMASI_MINS_KODE_GUDANG ? 1 : 0,
			'sourceMinMax' => $this->input->post('sourceMinMax')?$this->input->post('sourceMinMax'):'unit',
			'MST_UNIT_INST_MINS_KODE' => $this->input->post('MST_UNIT_INST_MINS_KODE'),
			'FARMASI_JUMLAH_HARI_SERAPAN_BARANG' =>FARMASI_JUMLAH_HARI_SERAPAN_BARANG?FARMASI_JUMLAH_HARI_SERAPAN_BARANG:90,
		);
		
		$result = array(
			'msg' => 'Proses batch data tidak berhasil',
			'status' =>0
		);
		$resultDataTerupdate = $this->mst_barang_model->batchminmax($params);
		if($resultDataTerupdate){
			$result = array(
			'msg' => 'Proses batch berhasil',
			'status' =>1,
			'data' =>$resultDataTerupdate
		);
		}

		echo json_encode($result);
	}

	public function testapl($kode_unit_gudang)
	{
		$result = $this->mst_barang_model->hitungMinMaxAPL(array('kode_unit_gudang' => $kode_unit_gudang));
		echo '<pre style="text-align:left">Mst_barang.php:'.__LINE__.";\n";
		print_r($result);
		die("\n;");
	}

}