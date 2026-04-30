<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Nanank
 * 08/04/2021
 */

class Penerimaan_labu_darah extends MY_Controller {
	public function __construct(){
		parent::__construct();
		$this->menu['top_menu'] = TRUE;
		$this->data = array();

		$this->load->model( array(
			"uptd/penerimaan_labu_darah_model",
			"uptd/pengiriman_kantong_darah_model",
			"uptd/trans_distribusi_model"
		) );
	}

	public function index()
	{
		$this->data['pegawai_pengirim'] = $this->pengiriman_kantong_darah_model->get_pegawai_pengirim();
		$this->render('view_penerimaan_labu_darah', $this->data, $this->menu, FALSE);
	}

	public function ajax_get_data_kantong()
	{
		if( $this->input->post('id_transaksi_pengiriman') )
		{
			
			$params = array();
			$params = array(
				'idTransaksiPengiriman' => $this->input->post('id_transaksi_pengiriman'),
				'idTransaksiPenerimaan' => $this->input->post('id_transaksi_penerimaan'),
				'statusPenerimaan' => ($this->input->post('status_penerimaan')) ? $this->input->post('status_penerimaan') : 1,
				'keyword' => $this->input->post('keyword')
			);

			$response = array();
			$dbResult = $this->penerimaan_labu_darah_model->getDataKantongDarah( $params );
			if($dbResult->num_rows() > 0)
			{
				$rowData = $dbResult->result();
				$response['data']['data_detail'] = $rowData[0];

				foreach($rowData as $i => $row){
					$row->NO = ($i+1);
					$response['data']['data_labu'][] = $row;
				}

				$response['status'] = 1;
				$response['message'] = "Records found!";
			}
			else
			{
				$response['status'] = 0;
				$response['message'] = "Records not found!";
			}

			echo json_encode( $response );
			exit;
		}
	}

	public function ajax_save_penerimaan_kantong_darah()
	{
		if( $this->input->post() )
		{
			$postdata = $this->input->post();
			$response = $this->penerimaan_labu_darah_model->savePenerimaanKantongDarah( $postdata );
			echo json_encode( $response );
			exit;
		}
	}

	public function ajax_search_data_penerimaan_kantong_darah()
	{
		if( $this->input->post() )
		{
			$postdata = $this->input->post();
			$dbResult = $this->penerimaan_labu_darah_model->searchDataPenerimaanKantongDarah( $postdata );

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

	public function ajax_get_data_kantong_diterima()
	{
		if( $this->input->post('id_transaksi_penerimaan') )
		{
			$params = array();
			$params = array(
				'idTransaksiPenerimaan' => $this->input->post('id_transaksi_penerimaan')
			);

			$response = array();
			$dbResult = $this->penerimaan_labu_darah_model->getDataKantongDarah( $params );
			if($dbResult->num_rows() > 0)
			{
				$rowData = $dbResult->result();
				$response['data']['data_detail'] = $rowData[0];

				foreach($rowData as $i => $row){
					$row->NO = ($i+1);
					$response['data']['data_labu'][] = $row;
				}

				$response['status'] = 1;
				$response['message'] = "Records found!";
			}
			else
			{
				$response['status'] = 0;
				$response['message'] = "Records not found!";
			}

			echo json_encode( $response );
			exit;
		}
	}

	public function ajax_save_batal_transaksi_penerimaan_labu()
	{
		if( $this->input->post() )
		{
			$postdata = $this->input->post();
			$response = $this->penerimaan_labu_darah_model->saveBatalTransaksiPenerimaanLabu( $postdata['id_transaksi'], $postdata['alasan_batal'] );
			echo json_encode($response);
			exit;
		} 
	}

	public function ajax_save_batal_penerimaan_labu()
	{
		if( $this->input->post('id_transaksi') )
		{
			$idTransaksi = $this->input->post('id_transaksi');
			$idPenerimaan = $this->input->post('id_penerimaan');
			$response = $this->penerimaan_labu_darah_model->saveBatalLabuDarah( $idTransaksi, $idPenerimaan );
			echo json_encode( $response );
			exit;
		}
	}

	public function cetak_bukti_penerimaan_kantong_darah( $idTransaksi )
	{
		$this->load->library('pdf');

		$params = array(
			'idTransaksiPenerimaan' => $idTransaksi
		);

		$response = array();
		$dbResult = $this->penerimaan_labu_darah_model->getDataKantongDarah( $params );

		$data = array();
		$data['rs'] = $this->trans_distribusi_model->loadMstRs();
		$data['dbResult'] = $dbResult;
		$this->load->view('uptd/view_cetak_pdf_bukti_penerimaan_kantong_darah', $data);
	}

	public function download_excel_penerimaan_kantong_darah()
	{
		if( $this->input->post('id_penerimaan') )
		{
			$params = array();
			$params = array(
				'idTransaksiPenerimaan' => $this->input->post('id_penerimaan')
			);

			$resultData = array();
			$dbResult = $this->penerimaan_labu_darah_model->getDataKantongDarah( $params );
			if($dbResult->num_rows() > 0)
			{
				$rowData = $dbResult->result();
				$resultData['detail'] = $rowData[0];

				foreach($rowData as $i => $row){
					$resultData['data_labu'][] = array(
						($i+1),
						" " . $row->no_barcode,
						$row->no_kantong,
						$row->golongan_darah,
						$row->jenis_komponen,
						$row->jenis_kantong,
						$row->volume_darah,
						$row->kondisi_kemasan_terima,
						$row->suhu_kemasan_terima
					);
				}

			}

			$this->load->library('excel');
			$styleArray = array(
				'borders' => array(
					'allborders' => array(
						'style' => PHPExcel_Style_Border::BORDER_THIN
					)
				)
			);

			$header = array(
				'NO',
				'NO BARCODE',
				'NO KANTONG',
				'GOLONGAN DARAH',
				'JENIS KOMPONEN DARAH',
				'JENIS KANTONG',
				'VOLUME DARAH (ml)',
				'KONDISI',
				'SUHU',
			);

			$countData = count($resultData['data_labu']);
			$rangeBorder = 'A7:' . 'I' . ($countData+7);
			$this->excel->getActiveSheet()->getStyle($rangeBorder)->applyFromArray($styleArray);

			$this->excel->setActiveSheetIndex(0)->mergeCells('A3:C3');
			$this->excel->setActiveSheetIndex(0)->mergeCells('A4:C4');
			$this->excel->setActiveSheetIndex(0)->mergeCells('A5:C5');

			$this->excel->setActiveSheetIndex(0)->mergeCells('D3:E3');
			$this->excel->setActiveSheetIndex(0)->mergeCells('D4:E4');
			$this->excel->setActiveSheetIndex(0)->mergeCells('D5:E5');

			$this->excel->getActiveSheet()->getStyle('A7:I7')->getFont()->setBold(true);
			$this->excel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);

			$this->excel->getActiveSheet()->setCellValue('A1', 'PENERIMAAN LABU DARAH');
			$this->excel->setActiveSheetIndex(0)->mergeCells('A1:E1');
			$this->excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
			$this->excel->getActiveSheet()->getStyle('A1:B5')->getFont()->setBold(true);

			$this->excel->getActiveSheet()->setCellValue('A3', "Tanggal Penerimaan");
			$this->excel->getActiveSheet()->setCellValue('D3', ": " . $resultData['detail']->tgl_penerimaan);
			$this->excel->getActiveSheet()->setCellValue('A4', "No. Reg Penerimaan");
			$this->excel->getActiveSheet()->setCellValue('D4', ": " .  $resultData['detail']->no_reg_penerimaan );
			$this->excel->getActiveSheet()->setCellValue('A5', "Nama Petugas");
			$this->excel->getActiveSheet()->setCellValue('D5', ": " .  $resultData['detail']->nama_pegawai_penerima );
			
			$this->excel->getActiveSheet()->fromArray($header, NULL, 'A7');
			$this->excel->getActiveSheet()->fromArray($resultData['data_labu'], NULL, 'A8');

			$filename = "Penerimaan kantong Darah " . date('Ymd-His').'.xls';
			header('Set-Cookie: fileDownload=true; path=/');
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment;filename="' . $filename . '"');
			header('Cache-Control: max-age=0');
			$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
			$objWriter->save('php://output');
			exit;
		}
	}

	public function ajax_search_kantong(){
		if( $this->input->post('id_transaksi_pengiriman') )
		{
			$params = array(
				'idTransaksiPengiriman' => $this->input->post('id_transaksi_pengiriman'),
				'keyword' => $this->input->post('keyword'),
				'statusPenerimaan' => ($this->input->post('status_penerimaan')) ? $this->input->post('status_penerimaan') : 1,
			);

			$response = array();
			$dbResult = $this->penerimaan_labu_darah_model->getDataKantongDarah( $params );
			if($dbResult->num_rows() > 0)
			{
				$dataLabu = array();
				foreach($dbResult->result() as $i => $row){
					$row->NO = ($i+1);
					$dataLabu[] = $row;
				}

				$response['status'] = 1;
				$response['message'] = "Records found!";
				$response['data'] = $dataLabu;
			}
			else
			{
				$response['status'] = 0;
				$response['data'] = [];
				$response['message'] = "Records not found!";
			}

			echo json_encode( $response );
			exit;
		}
	}

}
