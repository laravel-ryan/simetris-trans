<?php

/**
 * Controller for Transaksi Distribusi Labu Darah
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 17-01-2017  Tri Adi          Initial
 */

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_distribusi extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('all_registrasi', 'uptd'));
		$model = array('uptd/trans_distribusi_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data['alasanReaksi'] = $this->trans_distribusi_model->getAlasanReaksi();
		$data['alasanBatal'] = $this->trans_distribusi_model->getAlasanBatal();
		$data['username'] = $this->session->userdata('username');
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';

		$this->render('uptd/view_trans_distribusi', $data, $this->menu, FALSE);
	}

	/** Show DropDown Poliklini by Parent. */
	public function getPoliklinikByParent() {
		$html = '';
		if (!empty($_POST['key']))
		{
			$html = showDropdownPoliklinikByParent($_POST['key']);
		}
		echo $html;
	}

	/** Show DropDown Kamar By Ruang. */
	public function getKamarByRuang() {
		$html = '';
		if (!empty($_POST['key'])) {
			$html = showDropdownKamarByRuang($_POST['key']);
		}
		echo $html;
	}

	/** Cari data transaksi WO labu darah */
	public function cariDataTransWo() {
		header('Content-Type:application/json');
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Silakan masukkan kriteria pencarian."
		);

		$post = $this->input->post();
		if(empty($post['inputCariTglRegAwal']) || empty($post['inputCariTglRegAkhir'])){
			$response['msg'] = 'Silakan masukkan kriteria pencarian tgl registrasi.';
		}else{
			$data = $this->trans_distribusi_model->getDataTransWo($post);

			if ($data->num_rows() > 0) {
				$response['data'] = $data->result_array();
				$response['status'] = TRUE;
				$response['msg'] = '';
			} else {
				$response['msg'] = 'Tidak ditemukan data kunjungan yang cocok dengan kriteria pencarian.';
			}
		}

		// if (!empty($post['inputCariPelayanan']) || !empty($post['inputCariNama']) || !empty($post['inputCariNoReg']) 
		// 		|| !empty($post['inputCariNoRm']) || !empty($post['inputCariTglRegAwal']) || !empty($post['inputCariTglRegAkhir'])) {

		// 	$data = $this->trans_distribusi_model->getDataTransWo($post);

		// 	if ($data->num_rows() > 0) {
		// 		$response['data'] = $data->result_array();
		// 		$response['status'] = TRUE;
		// 		$response['msg'] = '';
		// 	} else {
		// 		$response['msg'] = 'Tidak ditemukan data kunjungan yang cocok dengan kriteria pencarian.';
		// 	}
		// } else {
		// 	$response['msg'] = 'Silakan masukkan kriteria pencarian.';
		// }

		echo json_encode($response);
	}

	/** Cari data disrtibusi */
	public function cariDataDistribusi() {
		header('Content-Type:application/json');
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => ""
		);

		$post = $this->input->post();
		if (!empty($post['no_wo'])) 
		{
			$data = $this->trans_distribusi_model->getDataDistribusi($post);
			if ($data->num_rows() > 0) {
				$response['data'] = $data->result_array();
				$response['status'] = TRUE;
				$jmlDist = 0;
				foreach ($data->result() as $i => $val) {
					$response['statVerif'] = $val->stat_verif;
				}
				$response['jmlDist'] = $jmlDist;
			}
		}

		echo json_encode($response);
		exit;
	}
	
	/** Simpan data disrtibusi */
	public function simpanDistribusi() {
		$response = array(
			'status' => FALSE,
			'msg' => "Silakan pilih hasil crossmatch.",
			'err' => ''
		);

		$post = $this->input->post();
		//pr($post);

		$resetForm = FALSE;
		$isBatalDistribusi = ($post['batal_distribusi']['is_batal'] == 'true') ? TRUE : FALSE;
		$isReaksiTransfusi = ($post['reaksi_transfusi']['is_reaksi'] == 'true') ? TRUE : FALSE;
		$action = "";

		$message = "";
		if( !empty( $post['formdata'] ) || $post['is_selesai_wo'] === 'true' )
		{
			# Distribusi
			if( !empty($post['formdata']['data_distribusi']) )
			{
				$response = $this->trans_distribusi_model->simpanDataDistribusi($post);
				$action = "distribusi";

				if( !empty($post['update_kunjungan']) && $response['status'] == true )
				{
					$response['scope'][] = "a";
					if( !empty($post['update_kunjungan']['noreg_tujuan']) && $post['update_kunjungan']['noreg_tujuan'] != $post['data_pasien']['noreg'] )
					{
						$response['scope'][] = "b";
						$cekDataTagihan = $this->trans_distribusi_model->checkDataTagihan( $response['id_distribusi'] );
						$response['tagihan_mas'] = $cekDataTagihan;
						if($cekDataTagihan['status'] == false)
						{
							$response['scope'][] = "c";
							if( !empty($cekDataTagihan['tppas_tagihan']) ){
								$response['scope'][] = "d";
								foreach($cekDataTagihan['tppas_tagihan'] as $tppasid){
									$this->trans_distribusi_model->updateTppasNoreg($tppasid, $post['update_kunjungan']['tkpasid_tujuan'], $post['update_kunjungan']['noreg_tujuan']);
								}
								$this->trans_distribusi_model->deleteDataTagihan( $response['status']['id_distribusi']  );
							}
							
						}
						else
						{
							$message = $cekDataTagihan['message'];
						}
						$response['delete_tagihan'] = $cekDataTagihan;
						$response['scope'][] = "e";
					}
					
				}

			}else{
				$response = array("status" => 0, "msg" => "Proses distribusi gagal. Silahkan pilih data terlebih dahulu", "message_tagihan" => $message);
			}

			# Retur
			if( !empty($post['formdata']['data_retur']) ){
				$error = 0;
				foreach($post['formdata']['data_retur'] as $retur){
					$dataretur = explode("|", $retur);
					if( $dataretur[0] === 'null' ){
						$error++;
					}
				}

				if($error > 0)
				{
					$response = array("status" => 0, "msg" => "Proses retur gagal. Silahkan melakukan distribusi terlebih dahulu");
				}else{
					$response = $this->trans_distribusi_model->simpanDataRetur($post);
					$action = "retur"; 
				}
			}
		}
		else
		{
			$response = $this->trans_distribusi_model->updateDataPengambil( $post );
			$action = "update_pengambil";
			$resetForm = FALSE;

			# Reaksi Transfusi
			if( $isReaksiTransfusi )
			{
				$response = $this->trans_distribusi_model->simpanReaksiTransfusi( $post );
				$action = "reaksi_transfusi";
				$resetForm = TRUE;
			}

			# Batal Distribusi
			if( $isBatalDistribusi )
			{
				if( !empty($post['batal_distribusi']) )
				{
					$response = $this->trans_distribusi_model->simpanBatalDistribusi( $post );
					$action = "batal_distribusi";
					$resetForm = TRUE;
				}
			}

			if( !empty($post['update_kunjungan']) && !empty($post['distribusi']['id_distribusi']) )
			{
				if( !empty($post['update_kunjungan']['noreg_tujuan']) )
				{
					$cekDataTagihan = $this->trans_distribusi_model->checkDataTagihan( $post['distribusi']['id_distribusi'] );
					if($cekDataTagihan['status'] == false )
					{
						if( !empty($cekDataTagihan['tppas_tagihan']) ){
							foreach($cekDataTagihan['tppas_tagihan'] as $tppas_id){
								$this->trans_distribusi_model->updateTppasNoreg($tppas_id, $post['update_kunjungan']['tkpasid_tujuan'], $post['update_kunjungan']['noreg_tujuan']);
							}
							$this->trans_distribusi_model->deleteDataTagihan( $post['distribusi']['id_distribusi'] );
						}						
					}
					$response['delete_tagihan'] = $cekDataTagihan;
				}
			}
		}

		$response['id_wo'] = $post['id_wo'];
		$response['no_wo'] = $post['no_wo'];
		$response['reset_form'] = $resetForm;
		$response['action'] = $action;
		$response['message'] = $message;
		echo json_encode($response);
		exit;

	}

	function loadDataDistribusi() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		if ($post) {
			$flagParam = FALSE;
			if (!empty($post['inputCariNoRegDistribusi']) || !empty($post['inputCariNoRmDistribusi']) || !empty($post['inputCariNoBarcodeDistribusi']) || !empty($post['inputCariNoWoDistribusi'])) {
				$flagParam = TRUE;
			} else {
				if (!empty($post['cbCariTglDist']) AND !empty($post['inputCariTglDistAwal']) AND !empty($post['inputCariTglDistAkhir']) OR !empty($post['cbCariTglRegDist']) AND !empty($post['inputCariTglRegAwalDistribusi']) AND !empty($post['inputCariTglRegAkhirDistribusi'])) {
					$flagTglDist = FALSE;
					$flagTglReg = FALSE;
					if (!empty($post['cbCariTglDist']) AND !empty($post['inputCariTglDistAwal']) AND !empty($post['inputCariTglDistAkhir'])) {
						$tglDist1 = DateTime::createFromFormat('d-m-Y', $post['inputCariTglDistAwal']);
						$tglDist2 = DateTime::createFromFormat('d-m-Y', $post['inputCariTglDistAkhir']);
						$dayDist = (int) $tglDist2->diff($tglDist1)->format('%a');
						if ($dayDist < 30) {
							$flagTglDist = TRUE;
						}
					}
					if (!empty($post['cbCariTglRegDist']) AND !empty($post['inputCariTglRegAwalDistribusi']) AND !empty($post['inputCariTglRegAkhirDistribusi'])) {
						$tglReg1 = DateTime::createFromFormat('d-m-Y', $post['inputCariTglRegAwalDistribusi']);
						$tglReg2 = DateTime::createFromFormat('d-m-Y', $post['inputCariTglRegAkhirDistribusi']);
						$dayReg = (int) $tglReg2->diff($tglReg1)->format('%a');
						if ($dayReg < 30) {
							$flagTglReg = TRUE;
						}
					}
					if ($flagTglDist OR $flagTglReg) {
						$flagParam = TRUE;
					} else {
						$response['msg'] = 'Tanggal Pencarian maksimal 30 hari.';
					}
				} else {
					$response['msg'] = 'Pencarian tanpa No. Reg / No. RM / No. Barcode harus memasukkan Tanggal Distribusi / Tanggal Registasi.';
				}
			}

			if ($flagParam) {
				$dataDistribusi = $this->trans_distribusi_model->getDataHasilDistribusi( $post )->result();
				if ($dataDistribusi) {
					$response['status'] = TRUE;
					$response['data'] = $dataDistribusi;
					$response['msg'] = '';
				} else {
					$response['msg'] = 'Data tidak ditemukan.';
				}
			}
		}
		echo json_encode($response);
		exit;
	}

	function loadDataHistoryDistribusi()
	{
		if( $this->input->post('no_wo') && $this->input->post('id_distribusi') )
		{
			$response = $this->trans_distribusi_model->getHistoryDataDistribusi( $this->input->post('no_wo'), $this->input->post('id_distribusi') )->result();
			echo json_encode($response);
			exit;
		}
	}

	public function loadInfoJmlKomponenDarahTerdistribusi()
	{
		$response["status"] = false;
		$response["data"] = array();
		if( $this->input->post('noWo') )
		{
			$jmlTerpenuhi = 0;
			$noWo = $this->input->post('noWo');

			$item = array();
			$resultData = $this->trans_distribusi_model->loadDataKomponenDarahTerdistribusi( $noWo );

			if( $resultData->num_rows() > 0 ){
				$i = 0;
				foreach($resultData->result() as $row){
					$jmlTerpenuhi += $row->jumlahTerpenuhi;
					$row->no = ($i+1);
					$item[] = $row;
				}
			}

			$response["status"] = true;
			$response["data"] = $item;
			$response['jmlTerpenuhi'] = $jmlTerpenuhi;
		}

		echo json_encode( $response );
		exit;
	}

	public function getResumeDistribusi( $idDistribusi = null )
	{
		if( !$this->input->post('idDistribusi') || $idDistribusi == '' ){
			echo json_encode( array() );
			exit;
		}
		$data = array("status" => 0, "data" => array() );
		$id = ( $idDistribusi ) ? $idDistribusi : $this->input->post('idDistribusi');
		$data = array("status" => 1, "data" => $this->trans_distribusi_model->getResumeDistribusi( $id ));
		echo json_encode( $data );
		exit;
	}

	public function getInfoDistribusi()
	{
		header('Content-Type:application/json');
		$response = array();
		$post = $this->input->post();

		if( !$post['id_distribusi'] ){
			echo json_encode( array("status" => 0, "data" => null) );
			exit;
		}

		$dataDistribusi = $this->trans_distribusi_model->getInfoDistribusi( $post['no_wo'], $post['id_distribusi'] );
		if($dataDistribusi->num_rows() > 0){
			$distribusi = $this->trans_distribusi_model->getDetailDistribusi($post['id_distribusi'])->row();
			echo json_encode( array("status" => 1, "data" => $dataDistribusi->row(), "distribusi" => $distribusi) );exit;
		}else{
			echo json_encode( array("status" => 0, "data" => array()) );exit;
		}
	}

	public function cetakPdfBuktiPenyerahan(){
		$response['user'] = array();
		$response['rs'] = array();
		$response['data'] = array();
		$response['dataKomponDarahs'] = array();
		$this->load->library('pdf');
		$user = $this->trans_distribusi_model->getUserLogin();
		if($user){
			$response['user'] = $user->row();
		}

		$get = $this->input->get();
		$rs = $this->trans_distribusi_model->loadMstRs();
		if($rs){
			$response['rs'] = $rs->row();
		}

		$data = $this->trans_distribusi_model->getDistribusiCetak($get['id_distribusi']);
		if($data){
			$response['data'] = $data;
			$dataKomponDarahs = $this->trans_distribusi_model->getHistoryDataDistribusiCetak( $data->nomor_wo , $data->id_distribusi );
			$response['dataKomponDarahs'] = $dataKomponDarahs->result();
		}
		// pr($response);
		$this->load->view('uptd/view_cetak_pdf_bukti_penyerahan', $response);
	}

	public function cetak_bukti_penyerahan()
	{
		$idDistribusi = $this->input->post("id_distribusi");
		if($idDistribusi)
		{	
			$this->load->model("pelayanan_penunjang/reg_penunjang_model");
			$rs = $this->trans_distribusi_model->loadMstRs();
			$data_rs = $rs->row();

			$distribusi = $this->trans_distribusi_model->getDistribusiCetak($idDistribusi);

			$data = '';
			$today = date("d-m-Y");
			$data .= chr(27) . chr(108) . chr(0); //set margin left
			$data .= $this->_formatPrinter['cpi15'];
			$data .= "\n";
			$data .= "\n";
			$data .= "\n\n\n\n";
			$data .= $this->_formatPrinter['bold'];
			$data .= str_pad("BUKTI PENYERAHAN DARAH", 80, ' ', STR_PAD_BOTH) . "\n";
			$data .= "\n";
			$data .= $this->_formatPrinter['nobold'];

			$data .= str_pad("No. Distribusi", 25, ' ', STR_PAD_RIGHT) . "";
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$data .= $this->_formatPrinter['bold'];
			$data .= str_pad($distribusi->no_distribusi, 72, ' ', STR_PAD_RIGHT) . "";
			$data .= $this->_formatPrinter['nobold'];
			$data .= "\n\n";
			$tglPenyerahan = $distribusi->tgl_distribusi ." JAM " .$distribusi->jam_distribusi;
			$data .= str_pad("DISERAHKAN PADA TANGGAL " . $tglPenyerahan, 80, ' ', STR_PAD_RIGHT) . "\n";
			$data .= str_pad("KEPADA " . $distribusi->pengambil, 80, ' ', STR_PAD_RIGHT) . "\n";
			$data .= "\n";
			$data .= str_pad("Dokter yang menerima :", 25, ' ', STR_PAD_RIGHT) . "";
			$data .= "\n";
			$data .= str_pad("Rumah sakit", 25, ' ', STR_PAD_RIGHT) . "";
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$data .= str_pad($data_rs->nama_rs, 72, ' ', STR_PAD_RIGHT) . "";
			$data .= "\n";
			$data .= str_pad("Bagian & Kelas", 25, ' ', STR_PAD_RIGHT) . "";
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$data .= str_pad($distribusi->ruang ." ". $distribusi->kelas , 72, ' ', STR_PAD_RIGHT) . "";
			$data .= "\n";
			$data .= str_pad("Tanggal permintaan", 25, ' ', STR_PAD_RIGHT) . "";
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$data .= str_pad($distribusi->tgl_wo , 72, ' ', STR_PAD_RIGHT) . "";
			$data .= "\n";
			$data .= str_pad("No. Work Order", 25, ' ', STR_PAD_RIGHT) . "";
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$data .= str_pad($distribusi->nomor_wo, 72, ' ', STR_PAD_RIGHT) . "";
			$data .= "\n\n";
			$data .= str_pad("Untuk pasien :", 25, ' ', STR_PAD_RIGHT) . "";
			$data .= "\n";
			$data .= str_pad("Nama pasien", 25, ' ', STR_PAD_RIGHT) . "";
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$data .= str_pad($distribusi->nama, 72, ' ', STR_PAD_RIGHT) . "";
			$data .= "\n";
			$data .= str_pad("CM No.", 25, ' ', STR_PAD_RIGHT) . "";
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$data .= str_pad($distribusi->norm, 72, ' ', STR_PAD_RIGHT) . "";
			$data .= "\n";
			$data .= str_pad("Darah yang diminta", 25, ' ', STR_PAD_RIGHT) . "";
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$data .= str_pad($distribusi->goldar_nama." ".($distribusi->rhesus == 1 ? "POSITIF" : "NEGATIF"), 72, ' ', STR_PAD_RIGHT) . "";
			$data .= "\n\n";
			$data .= str_pad("Yang diberikan :", 25, ' ', STR_PAD_RIGHT) . "";
			$data .= "\n";
			$data .= $this->_formatPrinter['bold'];
			$data .= str_pad("No.", 5, ' ', STR_PAD_RIGHT) . "";
			$data .= str_pad("No. Kantong", 25, ' ', STR_PAD_RIGHT) . "";
			$data .= str_pad("Komponen", 30, ' ', STR_PAD_RIGHT) . "";
			$data .= str_pad("Yang harus dibayar", 20, ' ', STR_PAD_RIGHT) . "";
			$data .= $this->_formatPrinter['nobold'];
			$data .= "\n";

			$totalBayar = 0;
			$komponenDarah = $this->trans_distribusi_model->getHistoryDataDistribusiCetak( $distribusi->nomor_wo , $distribusi->id_distribusi );
			foreach($komponenDarah->result() as $i=>$row)
			{
				$hargaKomponen = $this->reg_penunjang_model->getTarifProduk($row->kode_produk,$row->is_wna,0,$row->kode_kelas,$row->tgl_pelayanan);
				$totalBayar += $hargaKomponen;

				$data .= str_pad(($i+1), 5, ' ', STR_PAD_RIGHT) . "";
				$data .= str_pad($row->no_kantong, 25, ' ', STR_PAD_RIGHT) . "";
				$data .= str_pad($row->jenis_darah, 30, ' ', STR_PAD_RIGHT) . "";
				$data .= str_pad( "Rp ".number_format($hargaKomponen,0,',','.'), 20, ' ', STR_PAD_LEFT) . "";
				$data .= "\n";
			}

			$data .= str_repeat("-", 80) . "\n";
			$data .= $this->_formatPrinter['bold'];
			$data .= str_pad("TOTAL", 50, ' ', STR_PAD_LEFT);
			$data .= str_pad("Rp ".number_format($totalBayar,0,',','.'), 30, ' ', STR_PAD_LEFT) . "\n";
			$data .= $this->_formatPrinter['nobold'];

			$user = $this->trans_distribusi_model->getUserLogin() -> row();

			$data .= "\n";
			$data .= str_pad("Yang menerima", 20, ' ', STR_PAD_BOTH);
			$data .= str_pad("Yang menyerahkan", 70, ' ', STR_PAD_BOTH);
			$data .= "\n\n\n";
			$data .= str_pad( "(". (!empty($distribusi->pengambil) ? $distribusi->pengambil : str_repeat(' ', 15)) .")" , 20, ' ', STR_PAD_BOTH);
			$data .= str_pad( "(". (!empty($user->mpg_nama) ? $user->mpg_nama : str_repeat(' ', 15)).")", 70, ' ', STR_PAD_BOTH) . "\n";
			$data .= "\n";
			$data .= str_pad("* Darah dikembalikan sebelum 2 jam sejak diterima dikenakan biaya cross test", 56, ' ', STR_PAD_BOTH). "\n";
			$data .= str_pad("* Darah dikembalikan setelah 2 jam sejak diterima dikenakan biaya pengolahan darah", 56, ' ', STR_PAD_BOTH). "\n";
			$data .= str_pad("Harap maklum", 56, ' ', STR_PAD_RIGHT). "\n";

			$ip = $_SERVER['REMOTE_ADDR'];

			$printer = $this->getKodePrinterByKodeCetakDok($ip, 'CETAK_BUKTI_SERAH_DARAH', true);
			//pr($printer);
			if ( $printer == '0') {
				$response['message'] = 'Gagal dicetak dokumen. Printer tidak ditemukan';
			} else {
				$ret = $this->sendToPrinterEpsonLX($printer['ip_printer'], $printer['nama_printer'], $data);
				if($ret)
				{
					$response['sukses'] = true;
					$response['message'] = 'Berhasil cetak dokumen';
				}
				else
				{
					$response['sukses'] = false;
					$response['message'] = 'Gagal cetak dokumen';
				}
			}
			$response['ret'] = $ret;
			$response["printer"] = $printer;
			echo json_encode($response);
			exit;

		}
	}

	public function test_print()
	{
		 $SERVICES_PRINT_URL = "http://10.100.254.11/ws-print.php";
          $dataPost = array(
            'ipprinter'=>"10.1.1.172",
            'printername'=>"EPSON_LX310_NNK",
            'data'=>"Hello"
          );
          /* Gunakan curl untuk mengakses/merequest alamat api */
          $curl = curl_init(); 
          curl_setopt($curl, CURLOPT_URL, $SERVICES_PRINT_URL);
          curl_setopt($curl, CURLOPT_HEADER, false);
          /*curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);*/
          curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
          curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
          curl_setopt($curl, CURLOPT_POSTFIELDS, $dataPost);
          curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
          $result = curl_exec($curl);
          curl_close($curl);
          pr($result);
	}

	public function cari_data_kunjungan()
	{
		if( $this->input->post() )
		{
			$postdata = $this->input->post();
			$resultData = $this->trans_distribusi_model->getKunjunganPasien( $postdata );

			echo json_encode($resultData->result() );
			exit;
		}
	}

	public function save_data_kunjungan()
	{
		if( $this->input->post() )
		{
			$postdata = $this->input->post();
			$do = $this->trans_distribusi_model->updateDataKunjungan($postdata);
			if($do){
				$response = array("status" => 1, "message" => "Data berhasil disimpan");
			}else{
				$response = array("status" => 0, "message" => "Data gagal disimpan");
			}
			echo json_encode($response);
			exit;
		}
	}

	public function cek_data_tagihan()
	{
		if($this->input->post('id_distribusi')){
			$response = $this->trans_distribusi_model->checkDataTagihan( $this->input->post('id_distribusi') );
			echo json_encode($response);
			exit;
		}
	}

}

/*
 * End of file trans_distribusi.php
 * Location: /application/modules/uptd/controllers
 */