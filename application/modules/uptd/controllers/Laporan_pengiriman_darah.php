<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan_pengiriman_darah extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->menu['top_menu'] = TRUE;
		$this->load->model('uptd/pengiriman_kantong_darah_model');
	}

	public function index()
	{
		$data = array();
		$data['lokasi_pengiriman'] = $this->pengiriman_kantong_darah_model->get_lokasi_pengiriman();
		$this->render('view_laporan_pengiriman_darah', $data, $this->menu, FALSE);
	}

	public function ajax_get_data_laporan()
	{
		if ($this->input->post()) {
			$params = $this->input->post();
			$db_result = $this->pengiriman_kantong_darah_model->load_data_laporan_pengiriman_darah($params);

			$response = array();
			if ($db_result->num_rows() > 0) {
				foreach ($db_result->result() as $i => $row) {
					$response[] = array(
						'no'               => $i + 1,
						'tgl_pengiriman'   => $row->tgl_pengiriman,
						'jam_pengiriman'   => $row->jam_pengiriman,
						'no_barcode'       => $row->no_barcode,
						'no_kantong'       => $row->no_kantong,
						'golongan_darah'   => $row->golongan_darah,
						'jenis_darah'      => $row->jenis_darah,
						'jenis_kantong_darah' => $row->jenis_kantong_darah,
						'volume_kantong'   => $row->volume_kantong,
						'kondisi_kantong'  => $row->kondisi_kantong,
						'suhu_kantong'     => $row->suhu_kantong,
						'sample_edta'      => $row->sample_edta,
						'volume_sample'    => $row->volume_sample,
						'jml_sample'       => $row->jml_sample,
					);
				}
			}

			echo json_encode($response);
			exit;
		}
	}

	public function export_pdf()
	{
		if ($this->input->get()) {
			$this->load->library('pdf');

			$params = $this->input->get();
			$dbResult = $this->pengiriman_kantong_darah_model->load_data_laporan_pengiriman_darah($params);

			$response = array();
			if ($dbResult->num_rows() > 0) {
				foreach ($dbResult->result() as $i => $row) {
					$row->NO = ($i + 1);
					$response[] = $row;
				}
			}

			$info_rs = $this->db->get('MST_RS')->row();
			$data['response'] = $response;
			$data['info_rs'] = $info_rs;
			$data['params'] = $params;
			$this->load->view("uptd/view_pdf_lap_pengiriman_darah", $data);
		}
	}
}
