<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class laporan_jumlah_komponen_yang_diolah extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();

		$this->load->helper(array('uptd_helper'));
		$this->load->helper('pelayanan_irj_helper', 'menu_helper');
		$this->load->library('form_validation');
		$model = array('menu_model', 'uptd/laporan_jumlah_komponen_yang_diolah_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index()
	{
		$this->render('uptd/view_laporan_jumlah_komponen_yang_diolah', '', $this->menu);
	}

	function cari_laporan_d1()
	{
		$total_1 = 0;
		$total_2 = 0;
		$total_3 = 0;
		$total_4 = 0;
		$total_5 = 0;
		$total_6 = 0;
		$total_7 = 0;
		$data_array = array();

		$inputs = $this->input->post();
		$data = $this->laporan_jumlah_komponen_yang_diolah_model->cari_laporan_d1_model($inputs);

		if ($data) {
			foreach ($data->result_array() as $key => $val) {
				$data_array[] = array(
					'GolonganDarah' => $val['rgd_nama'],
					'PRC' => $val['prc'],
					'TC' => $val['tc'],
					'FFP' => $val['ffp'],
					'AHF' => $val['ahf'],
					'WRC' => $val['wrc'],
					'TA' => $val['ta'],
					'FP' => $val['fp'],
				);

				$total_1 += $val['prc'];
				$total_2 += $val['tc'];
				$total_3 += $val['ffp'];
				$total_4 += $val['ahf'];
				$total_5 += $val['wrc'];
				$total_6 += $val['ta'];
				$total_7 += $val['fp'];
			}
		}
		$allArray = array(
			'detail_data' => $data_array,
			'total_1' => $total_1,
			'total_2' => $total_2,
			'total_3' => $total_3,
			'total_4' => $total_4,
			'total_5' => $total_5,
			'total_6' => $total_6,
			'total_7' => $total_7,
		);
		echo json_encode($allArray);
	}

	function download_excel_d1()
	{
		$inputs = $this->input->post();
		$this->load->library('excel');
		$filename = "LAPORAN_JUMLAH_KOMPONEN_YANG_DIOLAH.xls";

		$tanggalRegistrasi1 = !empty($inputs['tanggalRegistrasi1']) ? $inputs['tanggalRegistrasi1'] : '';
		$tanggalRegistrasi2 = !empty($inputs['tanggalRegistrasi2']) ? $inputs['tanggalRegistrasi2'] : '';

		$styleArray = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN
				)
			)
		);

		$centerAlign = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
			)
		);

		$headerStyle = array(
			'font' => array(
				'bold' => true,
				'size' => 11
			)
		);

		$this->excel->getActiveSheet()->getStyle('A5:J15')->getAlignment()->setWrapText(true);

		$this->excel->getActiveSheet()
			->getStyle('A5:J20')
			->getAlignment()
			->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$this->excel->getActiveSheet()
			->getStyle('A5:J20')
			->getAlignment()
			->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);   //NO
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);  //GolonganDarah
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(13);  //PRC
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(13);  //TC
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(13);  //FFP
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(13);  //FP
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(13);  //WRC
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(13);  //AHF
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(13);  //TA
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(20);  //PRELEUCOPIPLATED

		$this->excel->setActiveSheetIndex(0)->mergeCells('A1:J1'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A2:J2'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A3:J3'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A10:B10'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A14:J14'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A15:J15'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A16:J16'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A17:J17'); // mergeCell

		$this->excel->getActiveSheet()->getStyle('A1:J120')->applyFromArray($centerAlign);

		$this->excel->getActiveSheet()->setCellValueExplicit('A1', 'LAPORAN JUMLAH KOMPONEN YANG DIOLAH');
		$this->excel->getActiveSheet()->setCellValueExplicit('A2', $tanggalRegistrasi1 . ' s/d ' . $tanggalRegistrasi2);
		$this->excel->getActiveSheet()->setCellValueExplicit('A3', 'UPTD - D.1.LAPORAN JUMLAH KOMPONEN YANG DIOLAH');
		$this->excel->getActiveSheet()->setCellValueExplicit('A4', 'NO');
		$this->excel->getActiveSheet()->setCellValueExplicit('B4', 'Golongan Darah');
		$this->excel->getActiveSheet()->setCellValueExplicit('C4', '(PRC) Packed Red Cells');
		$this->excel->getActiveSheet()->setCellValueExplicit('D4', '(TC) Thrombocyte Concentrate');
		$this->excel->getActiveSheet()->setCellValueExplicit('E4', '(FFP) Fresh Frozen Plasma');
		$this->excel->getActiveSheet()->setCellValueExplicit('F4', '(AHF) Cryprecipitate');
		$this->excel->getActiveSheet()->setCellValueExplicit('G4', '(WRC) Washed Red Cell');
		$this->excel->getActiveSheet()->setCellValueExplicit('H4', '(TA) Thrombocyte Apheresis');
		$this->excel->getActiveSheet()->setCellValueExplicit('I4', '(FP) Fresh Plasma');
		$this->excel->getActiveSheet()->setCellValueExplicit('J4', '(WB) Whole Blood');


		$this->excel->getActiveSheet()->getStyle('A4:J4')->applyFromArray($styleArray);
		$this->excel->getActiveSheet()->getStyle('A4:J4')->applyFromArray($centerAlign);
		$this->excel->getActiveSheet()->getStyle('A4:J4')->applyFromArray($headerStyle);
		$this->excel->getActiveSheet()->getStyle('A1:J3')->applyFromArray($headerStyle);


		$data = $this->laporan_jumlah_komponen_yang_diolah_model->cari_laporan_d1_model($inputs);
		//pr($data); die();
		$row = 8;
		if ($data) {
			$datax = $data->result();
			$PRC = 0;
			$TC = 0;
			$FFP = 0;
			$AHF = 0;
			$WRC = 0;
			$TA = 0;
			$FP = 0;
			$WB = 0;
			foreach ($datax as $row => $value) {
				$response['data'][] = array(
					($row + 1),
					$value->rgd_nama,
					$value->prc,
					$value->tc,
					$value->ffp,
					$value->ahf,
					$value->wrc,
					$value->ta,
					$value->fp,
					$value->wb,
				);

				$PRC += $value->prc;
				$TC += $value->tc;
				$FFP += $value->ffp;
				$AHF += $value->ahf;
				$WRC += $value->wrc;
				$TA += $value->ta;
				$FP += $value->fp;
				$WB += $value->wb;
			}

			$this->excel->getActiveSheet()->fromArray($response['data'], NULL, 'A5');

			$this->excel->getActiveSheet()->setCellValueExplicit('A10', 'JUMLAH');
			$this->excel->getActiveSheet()->setCellValueExplicit('C10', $PRC);
			$this->excel->getActiveSheet()->setCellValueExplicit('D10', $TC);
			$this->excel->getActiveSheet()->setCellValueExplicit('E10', $FFP);
			$this->excel->getActiveSheet()->setCellValueExplicit('F10', $AHF);
			$this->excel->getActiveSheet()->setCellValueExplicit('G10', $WRC);
			$this->excel->getActiveSheet()->setCellValueExplicit('H10', $TA);
			$this->excel->getActiveSheet()->setCellValueExplicit('I10', $FP);
			$this->excel->getActiveSheet()->setCellValueExplicit('J10', $WB);
			// $this->excel->getActiveSheet()->setCellValueExplicit('J14', 'HALO TAMVAN');

		} else {
			echo "salah";
			die();
		}

		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type:   application/vnd.ms-excel; charset=utf-8'); //mime type
		header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');
	}
}
