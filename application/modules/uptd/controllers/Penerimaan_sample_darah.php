<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Nanank
 * 22/03/2021
 */

class Penerimaan_sample_darah extends MY_Controller {
	public function __construct(){
		parent::__construct();
		$this->menu['top_menu'] = TRUE;
		$this->data = array();

		$this->load->model( array(
			"uptd/penerimaan_sample_darah_model",
			"uptd/pengiriman_kantong_darah_model",
			"uptd/trans_distribusi_model"
		) );
	}

	public function index()
	{
		$this->data['pegawai_pengirim'] = $this->pengiriman_kantong_darah_model->get_pegawai_pengirim();
		$this->render('view_penerimaan_sample_darah', $this->data, $this->menu, FALSE);
	}

	public function ajax_search_data_transaksi()
	{
		$postdata = $this->input->post();
		$postdata['isTerimaSample'] = 1; // hanya menampilkan data yang sudah diterima
		$postdata['isFinal'] = 1; // hanya menampilkan data yang final
		$rowdata =  $this->pengiriman_kantong_darah_model->search_data_transaksi_pengiriman($postdata);

		$data = array();
		foreach($rowdata->result() as $i => $row){
			$row->NO = ($i+1);
			$data[] = $row;
		}

		echo json_encode($data);
		exit;
	}

	public function ajax_search_data_kantong_darah()
	{
		$response = array(
			"status" => 0,
			"data" => array()
		);
		if( $this->input->post('id_transaksi_pengiriman') )
		{
			$idTransaksi = $this->input->post('id_transaksi_pengiriman');
			$params = array(
				"idTransaksiPengiriman" => $idTransaksi,
				"keyword" => $this->input->post('keyword'),
				"statusPenerimaan" => $this->input->post('status_penerimaan'),
				"idTransaksiPenerimaan" => $this->input->post('idTransaksiPenerimaan')
			);
			$dbResult = $this->penerimaan_sample_darah_model->getDataPengirimanSampleDarah( $params );

			$rowData = array();
			$detailTransaksiPengiriman = array();

			if($dbResult->num_rows() > 0){

				$rowResult = $dbResult->result();
				foreach($rowResult as $i => $row){
					$row->NO = ($i+1);
					$rowData[] = $row;
				}
			}

			$response = array(
				"status" => 1,
				"data" => $rowData
			);
		}

		echo json_encode( $response );
		exit;
	}

	public function ajax_get_data_sample()
	{
		$response = array(
			"status" => 0,
			"data" => array()
		);
		if( $this->input->post('id_transaksi') )
		{
			$idTransaksi = $this->input->post('id_transaksi');
			$params = array(
				"idTransaksiPengiriman" => $idTransaksi,
				"statusPenerimaan" => 1
			);
			$dbResult = $this->penerimaan_sample_darah_model->getDataPengirimanSampleDarah( $params );

			$rowData = array();
			$detailTransaksiPengiriman = array();

			if($dbResult->num_rows() > 0){

				$rowResult = $dbResult->result();
				$detailTransaksiPengiriman = $rowResult[0];

				foreach($rowResult as $i => $row){
					$row->NO = ($i+1);
					$rowData[] = $row;
				}
			}

			$response = array(
				"status" => 1,
				"data" => array(
					"detail_pengiriman" => $detailTransaksiPengiriman,
					"data_sample" => $rowData
				)
			);
		}

		echo json_encode( $response );
		exit;
	}

	public function ajax_get_data_sample_diterima()
	{
		$response = array(
			"status" => 0,
			"data" => array()
		);
		if( $this->input->post() )
		{
			$idTransaksiPengiriman = $this->input->post('id_transaksi_pengiriman');
			$idTransaksiPenerimaan = $this->input->post('id_transaksi_penerimaan');

			$params = array(
				"idTransaksiPengiriman" => $idTransaksiPengiriman,
				"idTransaksiPenerimaan" => $idTransaksiPenerimaan,
				"statusPenerimaan" => 2
			);

			$dbResult = $this->penerimaan_sample_darah_model->getDataPengirimanSampleDarah( $params );

			$rowData = array();
			$detailTransaksiPengiriman = array();

			if($dbResult->num_rows() > 0){

				$rowResult = $dbResult->result();
				$detailTransaksiPengiriman = $rowResult[0];

				foreach($rowResult as $i => $row){
					$row->NO = ($i+1);
					$rowData[] = $row;
				}
			}

			$response = array(
				"status" => 1,
				"data" => array(
					"detail_pengiriman" => $detailTransaksiPengiriman,
					"data_sample" => $rowData
				)
			);
		}

		echo json_encode( $response );
		exit;
	}

	public function ajax_save_penerimaan_sample_darah()
	{
		if( $this->input->post() )
		{
			$postdata = $this->input->post();
			$response = $this->penerimaan_sample_darah_model->savePenerimaanSampleDarah( $postdata );
			echo json_encode($response);
			exit;
		}
	}

	public function ajax_save_batal_penerimaan_sample()
	{
		if( $this->input->post() )
		{
			$postdata = $this->input->post();
			$response = $this->penerimaan_sample_darah_model->saveBatalPenerimaanSample( $postdata['id_transaksi'], $postdata['alasan_batal'] );
			echo json_encode($response);
			exit;
		} 
	}

	public function ajax_search_data_penerimaan_sample_darah()
	{
		if( $this->input->post() )
		{
			$postdata = $this->input->post();
			$dbResult = $this->penerimaan_sample_darah_model->searchDataPenerimaanSampleDarah( $postdata );

			$response = array();
			if($dbResult->num_rows() > 0){
				foreach($dbResult->result() as $i => $row){
					$row->NO = ($i+1);
					$response[] = $row;
				}
			}

			echo json_encode($response);
			exit;
		}
	}

	public function ajax_get_data_penerimaan_sample_darah()
	{
		if( $this->input->post('id_transaksi') ){
			$idTransaksi = $this->input->post('id_transaksi');
			$response = $this->penerimaan_sample_darah_model->getDataPenerimaanSampleDarah( $idTransaksi );

		}
	}

	public function ajax_save_batal_sample_darah()
	{
		if( $this->input->post('id_transaksi') )
		{
			$idTransaksi = $this->input->post('id_transaksi');
			$idPenerimaan = $this->input->post('id_penerimaan');
			$response = $this->penerimaan_sample_darah_model->saveBatalSampleDarah( $idTransaksi, $idPenerimaan );
			echo json_encode( $response );
			exit;
		}
	}

	public function cetak_pdf_bukti_penerimaan()
	{
		if( $this->input->get() )
		{
			$idTransaksiPengiriman = $this->input->get('id_transaksi_pengiriman');
			$idTransaksiPenerimaan = $this->input->get('id_transaksi_penerimaan');

			$params = array(
				"idTransaksiPengiriman" => $idTransaksiPengiriman,
				"idTransaksiPenerimaan" => $idTransaksiPenerimaan,
				"statusPenerimaan" => 2
			);
            $this->load->library('pdf');
			$dbResult = $this->penerimaan_sample_darah_model->getDataPengirimanSampleDarah( $params );

			$rowData = array();
			$detailTransaksiPenerimaan = array();

			if($dbResult->num_rows() > 0){

				$rowResult = $dbResult->result();
				$detailTransaksiPenerimaan = $rowResult[0];

				foreach($rowResult as $i => $row){
					$row->NO = ($i+1);
					$rowData[] = $row;
				}
			}

			$rs = $this->trans_distribusi_model->loadMstRs();
			$data =  array(
					"detail_penerimaan" => $detailTransaksiPenerimaan,
					"data_sample" => $rowData,
					"rs" => $rs
			);

			$this->load->view('uptd/view_cetak_pdf_bukti_penerimaan_sample_darah', $data);
		}
	}

	public function export_excel()
	{
		if( $this->input->post() )
		{
			$idTransaksiPengiriman = $this->input->post('id_transaksi_pengiriman');
			$idTransaksiPenerimaan = $this->input->post('id_transaksi_penerimaan');

			$params = array(
				"idTransaksiPengiriman" => $idTransaksiPengiriman,
				"idTransaksiPenerimaan" => $idTransaksiPenerimaan,
				"statusPenerimaan" => 2
			);

			$dbResult = $this->penerimaan_sample_darah_model->getDataPengirimanSampleDarah( $params );

			$rowData = array();
			$detailTransaksiPenerimaan = array();

			if($dbResult->num_rows() > 0)
			{

				$rowResult = $dbResult->result();
				$detailTransaksiPenerimaan = $rowResult[0];

				foreach($rowResult as $i => $row){
					$rowData[] = array(
						($i+1),
						$row->NO_BARCODE,
						$row->NO_KANTONG,
						$row->GOLONGAN_DARAH,
						$row->SAMPLE_EDTA,
						$row->VOLUME_SAMPLE,
						$row->JUMLAH_SAMPLE,
						$row->KONDISI_SAMPLE,
						$row->KESIMPULAN,
						$row->TEXT_STATUS_TERIMA
					);
				}
			}


			$header = array(
				'NO',
				'NO BARCODE',
				'NO KANTONG',
				'GOL DARAH',
				'SAMPLE EDTA',
				'VOLUME SAMPLE',
				'JML SAMPLE',
				'KONDISI SAMPLE',
				'KESIMPULAN SAMPLE SKRINING',
				'STATUS TERIMA'
			);

			$this->load->library('excel');
			$styleArray = array(
				'borders' => array(
					'allborders' => array(
						'style' => PHPExcel_Style_Border::BORDER_THIN
					)
				)
			);

			$countData = count($rowData);
			$rangeBorder = 'A7:' . 'J' . ($countData+7);
			$this->excel->getActiveSheet()->getStyle($rangeBorder)->applyFromArray($styleArray);

			$this->excel->setActiveSheetIndex(0)->mergeCells('A3:C3');
			$this->excel->setActiveSheetIndex(0)->mergeCells('A4:C4');
			$this->excel->setActiveSheetIndex(0)->mergeCells('A5:C5');

			$this->excel->setActiveSheetIndex(0)->mergeCells('D3:E3');
			$this->excel->setActiveSheetIndex(0)->mergeCells('D4:E4');
			$this->excel->setActiveSheetIndex(0)->mergeCells('D5:E5');

			$this->excel->getActiveSheet()->getStyle('A7:J7')->getFont()->setBold(true);
			$this->excel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);

			$this->excel->getActiveSheet()->setCellValue('A1', 'PENERIMAAN SAMPLE DARAH');
			$this->excel->setActiveSheetIndex(0)->mergeCells('A1:E1');
			$this->excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
			$this->excel->getActiveSheet()->getStyle('A1:B5')->getFont()->setBold(true);

			$this->excel->getActiveSheet()->setCellValue('A3', "Tanggal Penerimaan");
			$this->excel->getActiveSheet()->setCellValue('D3', ": " . $detailTransaksiPenerimaan->TGL_DOKUMEN_TERIMA);
			$this->excel->getActiveSheet()->setCellValue('A4', "No. Reg Penerimaan");
			$this->excel->getActiveSheet()->setCellValue('D4', ": " .  $detailTransaksiPenerimaan->NO_DOKUMEN_TERIMA );
			$this->excel->getActiveSheet()->setCellValue('A5', "Nama Petugas");
			$this->excel->getActiveSheet()->setCellValue('D5', ": " .  $detailTransaksiPenerimaan->NAMA_PEGAWAI_PENERIMA );

			
			$this->excel->getActiveSheet()->fromArray($header, NULL, 'A7');
			$this->excel->getActiveSheet()->fromArray($rowData, NULL, 'A8');

			$filename = "Penerimaan sample Darah " . date('Ymd-His').'.xls';
			header('Set-Cookie: fileDownload=true; path=/');
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment;filename="' . $filename . '"');
			header('Cache-Control: max-age=0');
			$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
			$objWriter->save('php://output');
			exit;
		}
	}
}
