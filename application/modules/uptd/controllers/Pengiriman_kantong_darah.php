<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Nanank
 * 08/03/2021
 */

//commit test

class Pengiriman_kantong_darah extends MY_Controller {
	public function __construct(){
		parent::__construct();
		$this->menu['top_menu'] = TRUE;
		$this->data = array();

		$this->load->model( array(
			"uptd/pengiriman_kantong_darah_model",
			"uptd/trans_distribusi_model"
		) );

	}

	public function index()
	{
		$db_result_lokasi_pengiriman = $this->pengiriman_kantong_darah_model->get_lokasi_pengiriman();
		$list_lokasi_pengiriman = array();

		foreach($db_result_lokasi_pengiriman->result() as $row){
			$list_lokasi_pengiriman[] = $row->kode_lokasi ." ~ ". $row->nama_lokasi;
		}

		$this->data['lokasi_pengiriman_labu_darah'] = $list_lokasi_pengiriman;

		$this->data['pegawai_pengirim'] = $this->pengiriman_kantong_darah_model->get_pegawai_pengirim();
		$this->render('view_pengiriman_kantong_darah', $this->data, $this->menu, false);
	}

	public function ajax_get_detail_kantong()
	{
		$barcode = $this->input->post("barcode");
		if($barcode){
			$detail_data = $this->pengiriman_kantong_darah_model->get_detailkantong_darah( array(
				"barcode" => $barcode
			) );
			echo json_encode( $detail_data );
		}
	}

	public function ajax_save_pengiriman_kantong_darah()
	{
		$postdata = $this->input->post();

		$empty_barcode = 0;
		if( empty($postdata['formdata']['inputKodePetugasPengiriman']) ){
			$response = array(
				"status" => 0,
				"message" => "silahkan mengisi nama petugas pengiriman",
			);
		} else if( empty($postdata['data_kantong']) ){
			$response = array(
				"status" => 0,
				"message" => "silahkan mengisi kantong darah yang akan dikirim",
			);
		} else {

			$count_data_kantong = count($postdata['data_kantong']);
			foreach($postdata['data_kantong'] as $kantong){
				if( empty($kantong['no_barcode']) ){
					$empty_barcode++;
				}
			}

			if( $count_data_kantong == $empty_barcode ){
				$response = array(
					"status" => 0,
					"message" => "silahkan mengisi nomor barcode kantong darah yang akan dikirim",
				);
			}else{
				$response = $this->pengiriman_kantong_darah_model->save_pengiriman_kantong_darah($postdata);
			}
		}

		echo json_encode( $response );
		exit;
	}

	public function ajax_search_data_transaksi()
	{
		$postdata = $this->input->post();
		$rowdata =  $this->pengiriman_kantong_darah_model->search_data_transaksi_pengiriman($postdata);

		$data = array();
		foreach($rowdata->result() as $i => $row){
			// Convert uppercase column names to lowercase for Bootstrap Table
			$item = new stdClass();
			$item->no = ($i+1);
			$item->tkldu_id = isset($row->TKLDU_ID) ? $row->TKLDU_ID : (isset($row->tkldu_id) ? $row->tkldu_id : null);
			$item->no_dokumen = isset($row->NO_DOKUMEN) ? $row->NO_DOKUMEN : (isset($row->no_dokumen) ? $row->no_dokumen : null);
			$item->tgl_kirim = isset($row->TGL_KIRIM) ? $row->TGL_KIRIM : (isset($row->tgl_kirim) ? $row->tgl_kirim : null);
			$item->is_kirim_labu = isset($row->IS_KIRIM_LABU) ? $row->IS_KIRIM_LABU : (isset($row->is_kirim_labu) ? $row->is_kirim_labu : null);
			$item->is_kirim_sample = isset($row->IS_KIRIM_SAMPLE) ? $row->IS_KIRIM_SAMPLE : (isset($row->is_kirim_sample) ? $row->is_kirim_sample : null);
			$item->kode_pegawai = isset($row->KODE_PEGAWAI) ? $row->KODE_PEGAWAI : (isset($row->kode_pegawai) ? $row->kode_pegawai : null);
			$item->nama_pegawai = isset($row->NAMA_PEGAWAI) ? $row->NAMA_PEGAWAI : (isset($row->nama_pegawai) ? $row->nama_pegawai : null);
			$item->is_final = isset($row->IS_FINAL) ? $row->IS_FINAL : (isset($row->is_final) ? $row->is_final : null);
			$item->jml_labu = isset($row->JML_LABU) ? $row->JML_LABU : (isset($row->jml_labu) ? $row->jml_labu : null);
			$item->jml_sample = isset($row->JML_SAMPLE) ? $row->JML_SAMPLE : (isset($row->jml_sample) ? $row->jml_sample : null);
			$item->count_labu_diterima = isset($row->COUNT_LABU_DITERIMA) ? $row->COUNT_LABU_DITERIMA : (isset($row->count_labu_diterima) ? $row->count_labu_diterima : null);
			
			$data[] = $item;
		}

		echo json_encode($data);
		exit;
	}

	public function ajax_get_pengiriman_darah()
	{
		$id_transaksi = $this->input->post("id_transaksi");
		if( $id_transaksi ){
			$row_data_transaksi = $this->pengiriman_kantong_darah_model->search_data_transaksi_pengiriman( array("inputIdTransaksi" => $id_transaksi) );
			if($row_data_transaksi->num_rows() > 0){
				$row = $row_data_transaksi->row();
				
				// Convert uppercase column names to lowercase for JavaScript compatibility
				$detail_transaksi = new stdClass();
				$detail_transaksi->tkldu_id = isset($row->TKLDU_ID) ? $row->TKLDU_ID : (isset($row->tkldu_id) ? $row->tkldu_id : null);
				$detail_transaksi->no_dokumen = isset($row->NO_DOKUMEN) ? $row->NO_DOKUMEN : (isset($row->no_dokumen) ? $row->no_dokumen : null);
				$detail_transaksi->tgl_kirim = isset($row->TGL_KIRIM) ? $row->TGL_KIRIM : (isset($row->tgl_kirim) ? $row->tgl_kirim : null);
				$detail_transaksi->is_kirim_labu = isset($row->IS_KIRIM_LABU) ? $row->IS_KIRIM_LABU : (isset($row->is_kirim_labu) ? $row->is_kirim_labu : null);
				$detail_transaksi->is_kirim_sample = isset($row->IS_KIRIM_SAMPLE) ? $row->IS_KIRIM_SAMPLE : (isset($row->is_kirim_sample) ? $row->is_kirim_sample : null);
				$detail_transaksi->kode_pegawai = isset($row->KODE_PEGAWAI) ? $row->KODE_PEGAWAI : (isset($row->kode_pegawai) ? $row->kode_pegawai : null);
				$detail_transaksi->nama_pegawai = isset($row->NAMA_PEGAWAI) ? $row->NAMA_PEGAWAI : (isset($row->nama_pegawai) ? $row->nama_pegawai : null);
				$detail_transaksi->is_final = isset($row->IS_FINAL) ? $row->IS_FINAL : (isset($row->is_final) ? $row->is_final : null);
				$detail_transaksi->jml_labu = isset($row->JML_LABU) ? $row->JML_LABU : (isset($row->jml_labu) ? $row->jml_labu : null);
				$detail_transaksi->jml_sample = isset($row->JML_SAMPLE) ? $row->JML_SAMPLE : (isset($row->jml_sample) ? $row->jml_sample : null);
				
				$row_data_detail_labu = $this->pengiriman_kantong_darah_model->get_data_labu_darah_terkirim($id_transaksi);
				$row_data_detail_sample = $this->pengiriman_kantong_darah_model->get_data_sample_darah_terkirim($id_transaksi);

				$list_data_detail_labu = array();
				foreach($row_data_detail_labu->result() as $i => $row_labu){
					$row_labu->no = ($i+1);
					$list_data_detail_labu[] = $row_labu;
				}

				$list_detail_sample = array();
				foreach($row_data_detail_sample->result() as $j=>$row_sample){
					$row_sample->no = ($j+1);
					$list_detail_sample[] = $row_sample;
				}

				$response = array(
					"status" => 1,
					"message" => "record(s) found",
					"data" => array(
						"detail" => $detail_transaksi,
						"row_labu" => $list_data_detail_labu,
						"row_sample" => $list_detail_sample
					)
				);
				
			}else{
				$response = array(
					"status" => 0,
					"message" => "invalid data. tidak ditemukan transaksi dengan id terkait",
					"data" => array()
				);
			}
		}else{
			$response = array(
				"status" => 0,
				"message" => "invalid postdata. id transaksi tidak boleh kosong",
				"data" => array()
			);
		}

		echo json_encode( $response );
		exit;
	}

	public function ajax_save_batal_transaksi()
	{
		if( $this->input->post() )
		{
			$postdata = $this->input->post();
			if( empty($postdata['id_transaksi']) ){
				$response = array(
					"status" => 0,
					"message" => "silahkan pilih data transaksi yang akan dibatalkan"
				);
			}else if( empty($postdata['alasan_batal']) ){
				$response = array(
					"status" => 0,
					"message" => "silahkan masukkan alasan batal"
				);
			}else{
				$id_transaksi = $postdata['id_transaksi'];
				$alasan_batal = $postdata['alasan_batal'];
				$response = $this->pengiriman_kantong_darah_model->save_batal_transaksi_pengiriman($id_transaksi, $alasan_batal);
			}
		}
		else
		{
			$response = array(
				"status" => 0,
				"message" => "invalid postdata"
			);
		}

		echo json_encode($response);
		exit;
	}

	public function ajax_delete_labu_darah()
	{
		$id_transaksi = $this->input->post('id_transaksi_labu');
		if( $id_transaksi )
		{
			$param_delete = array(
				"id_detail_labu" => $id_transaksi,
				"alasan_batal" => "hapus data"
			);

			$status_delete = $this->pengiriman_kantong_darah_model->save_batal_labu_darah($param_delete);
			if($status_delete){
				$response = array(
					"status" => 1,
					"message" => "data berhasil dihapus"
				);
			}else{
				$response = array(
					"status" => 0,
					"message" => "gagal hapus data"
				);
			}
		}
		else
		{
			$response = array(
				"status" => 0,
				"message" => "invalid post. silahkan pilih data yang akan dihapus"
			);
		}

		echo json_encode( $response );
		exit;
	}

	public function ajax_delete_sample_darah()
	{
		$id_transaksi = $this->input->post('id_transaksi_sample');
		if( $id_transaksi )
		{
			$param_delete = array(
				"id_detail_sample" => $id_transaksi,
				"alasan_batal" => "hapus data"
			);

			$status_delete = $this->pengiriman_kantong_darah_model->save_batal_sample_darah($param_delete);
			if($status_delete){
				$response = array(
					"status" => 1,
					"message" => "data berhasil dihapus"
				);
			}else{
				$response = array(
					"status" => 0,
					"message" => "gagal hapus data"
				);
			}
		}
		else
		{
			$response = array(
				"status" => 0,
				"message" => "invalid post. silahkan pilih data yang akan dihapus"
			);
		}

		echo json_encode( $response );
		exit;
	}

	public function print_bukti_pengiriman( $id_transaksi )
	{
		if( $id_transaksi )
		{
			$this->load->library('pdf');
			$row_data_transaksi = $this->pengiriman_kantong_darah_model->search_data_transaksi_pengiriman( array("input_id_transaksi" => $id_transaksi) );
			if($row_data_transaksi->num_rows() > 0)
			{
				$detail_transaksi 		= $row_data_transaksi->row();
				$row_data_detail_labu 		= $this->pengiriman_kantong_darah_model->get_data_labu_darah_terkirim($id_transaksi);
				$row_data_detail_sample 	= $this->pengiriman_kantong_darah_model->get_data_sample_darah_terkirim($id_transaksi);

				$list_data_detail_labu = array();
				foreach($row_data_detail_labu->result() as $i => $row_labu){
					$row_labu->no = ($i+1);
					$list_data_detail_labu[] = $row_labu;
				}

				$list_detail_sample = array();
				foreach($row_data_detail_sample->result() as $j=>$row_sample){
					$row_sample->no = ($j+1);
					$list_detail_sample[] = $row_sample;
				}

				$rs = $this->trans_distribusi_model->loadMstRs();

				$response = array(
					"detail" 		=> $detail_transaksi,
					"row_labu" 		=> $list_data_detail_labu,
					"row_sample" 	=> $list_detail_sample,
					"rs"			=> $rs->row()
				);
				
				$this->load->view('uptd/view_cetak_pdf_bukti_pengiriman', $response);
			}
		}
	}


	public function ddl()
	{
		$query = $this->db->query("select dbms_metadata.get_ddl('table','det_tr_kirim_labu_darah_uptd','simrs20210202') as info_table from dual");
		$data = $query->row();

		if (is_object($data->info_table)) { 
			$info_table = $data->info_table->load();
			$data->info_table->free();
			$data->info_table = $info_table;
		}

		pr($info_table);
	}
}