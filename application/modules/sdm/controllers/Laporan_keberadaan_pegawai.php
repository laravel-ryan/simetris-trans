<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * @author Fajaris Ridho Al Haris
 * @author Rakhmad Kurniawan (Query)
 * @since 04/08/2017
 */

class Laporan_keberadaan_pegawai extends MY_Controller
{
	var $arrbulan;

	public function __construct(){
		parent::__construct();
		$this->menu['top_menu'] = TRUE;
		$this->load->model('sdm/laporan_keberadaan_pegawai_model','model');
		$this->arrbulan = array('01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember');
	}

	public function index()
	{
		$data = array();
		$data['arrbulan'] = $this->arrbulan;
		$data['current_bulan'] = date('m');
		$this->render('view_laporan_keberadaan_pegawai', $data, $this->menu, FALSE);
	}

	public function load_data()
	{
		$response = array("status" => 0, "data" => array());
		if( isset($_POST) )
		{
			$params['bulan'] = $_POST['inputBulan'];
			$params['tahun'] = $_POST['inputTahun'];
			$params['satker'] = $_POST['satker'];

			$data = $this->model->load_data_laporan_keberadaan_pegawai( $params );
			if( $data )
			{	
				$item = array();
				foreach( $data->result() as $row )
				{
					$item[] = array(
						'nip' => $row->NIP,
						'nama' => $row->NAMA,													   
						'jml_terlambat_menit' => $row->JML_TERLAMBAT_MENIT,
						'jml_pulang_cepat_menit' => $row->JML_PULANG_CEPAT_MENIT,
						'jml_terlambat' => $row->JML_TERLAMBAT,
						'jml_pulang_cepat' => $row->JML_PULANG_CEPAT
					);
				}
				$response = array("status" => 1, "data" => $item);
			}
		}
		echo json_encode($response);
		exit();
	}

	public function download_excel()
	{
		if( isset($_GET) )
		{
			$params['bulan'] = $_GET['inputBulan'];
			$params['tahun'] = $_GET['inputTahun'];
			$params['satker'] = $_GET['satker'];
			$filename = "LAPORAN_KEBERADAAN_PEGAWAI_".strtoupper($this->arrbulan[$params['bulan']])."_".$params['tahun'].".xls";

			$arr = array();
			$dataLaporan = array();
			$count = 0;

			$data = $this->model->load_data_laporan_keberadaan_pegawai( $params );
			if( $data )
			{	
				$i=0;
				foreach($data->result() as $row)
				{
					$i++;
					$arr[] = array(
						'no' => $i,
						'nama_satker' => " ".$row->NAMA_SATKER,
						'nip' => " ".$row->NIP,
						'nama' => $row->NAMA,				        	
						'jml_terlambat_menit' => $row->JML_TERLAMBAT_MENIT,
						'jml_pulang_cepat_menit' => $row->JML_PULANG_CEPAT_MENIT,
						'jml_terlambat' => $row->JML_TERLAMBAT,
						'jml_pulang_cepat' => $row->JML_PULANG_CEPAT
					);
				}
			}

			$count = ($data->num_rows()+6);

			$header = array(
				'NO',
				'SATKER',
				'NIP',
				'NAMA',
				'JML TERLAMBAT MENIT',
				'JML PULANG CEPAT MENIT',
				'JML TERLAMBAT',
				'JML PULANG CEPAT'
			);

			$alphas = range('A', 'Z');
			$this->load->library('excel');

			$rangeBorder = 'A6:' . 'H' . ($count);
			$styleArray = array(
				'borders' => array(
					'allborders' => array(
						'style' => PHPExcel_Style_Border::BORDER_THIN
					)
				)
			);
			for ($i = 1; $i <= 8; $i++) {
				$koordinatAbjad = $alphas[$i];
				$this->excel->getActiveSheet()->getColumnDimension($koordinatAbjad)->setAutoSize(true);
			}

			$satker = $this->model->get_satuan_kerja_by_id( $params['satker'] );
			$title = 'LAPORAN KEBERADAAN PEGAWAI '.strtoupper($this->arrbulan[$params['bulan']])." ".$params['tahun'];

			$this->excel->getActiveSheet()->setCellValue('A1', $title);
			$this->excel->getActiveSheet()->setCellValue('A3', 'Bulan');
			$this->excel->getActiveSheet()->setCellValue('C3', ": ".strtoupper($this->arrbulan[$params['bulan']])." ".$params['tahun']);
			$this->excel->getActiveSheet()->setCellValue('A4', 'Satuan kerja');
			$this->excel->getActiveSheet()->setCellValue('C4', ": $satker");

			$this->excel->getActiveSheet()->getStyle('A1:G1')->getFont()->setBold(true);
			$this->excel->getActiveSheet()->getStyle($rangeBorder)->applyFromArray($styleArray);
			$this->excel->getActiveSheet()->setTitle( 'LAPORAN KEBERADAAN PEGAWAI');
			$this->excel->getActiveSheet()->fromArray($header, NULL, 'A6');
			$this->excel->getActiveSheet()->fromArray($arr, NULL, 'A7');
			header('Set-Cookie: fileDownload=true; path=/');
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment;filename="' . $filename . '"');
			header('Cache-Control: max-age=0');
			$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
			$objWriter->save('php://output');
			die;

		}

	}
}