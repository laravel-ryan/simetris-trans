<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan_surat_tugas extends MY_Controller
{
	var $arrbulan;

	public function __construct(){
		parent::__construct();
		$this->menu['top_menu'] = TRUE;
		$this->load->model('sdm/laporan_surat_tugas_model','model');
		$this->arrbulan = array('01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember');
	}

	public function index()
	{
		$data = array();
		$data['arrbulan'] = $this->arrbulan;
		$data['KSM'] = $this->model->get_ksm();
		$data['current_bulan'] = date('m');
		$this->render('view_laporan_surat_tugas', $data, $this->menu, FALSE);
	}

	public function load_data()
	{
		$response = array("status" => 0, "data" => array());
		if( isset($_POST) )
		{
			$params['bulan'] = $_POST['inputBulan'];
			$params['tahun'] = $_POST['inputTahun'];
			$params['satker'] = $_POST['satker'];
			$params['KSM'] = $_POST['KSM'];
			$params['checkboxKsm'] = $_POST['checkboxKsm'];
			$params['checkboxUnit'] = $_POST['checkboxUnit'];

			$data = $this->model->loadData( $params );
			if( $data )
			{	
				$item = array();
				foreach( $data->result() as $row )
				{
					$item[] = array(
						'tanggalAwal' => $row->TANGGALAWAL,
						'tglSuratTugas' => $row->TGLSURATTUGAS,
						'tglOrder' => $row->TGLORDER,
						'tglSelesai' => $row->TGLSELESAI,
						'tanggalAkhir' => $row->TANGGALAKHIR,
						'lamaDinas' => $row->LAMADINAS,
						'noSuratTugas' => $row->NOSURATTUGAS,
						'kategori' => $row->KATEGORISURATTUGAS,
						'alokasi' => $row->ALOKASI,
						'namaPegawai' => $row->NAMAPEGAWAI,
						'nip' => $row->NIP,
						'acara' => $row->ACARA,
						'lokasi' => $row->LOKASI,
						'satker' => $row->SATKER,
						'statusPresensi' => $row->STATUSPRESENSI,
						'jenisSUratTugas' => $row->JENISSURATTUGAS
					);
				}
				$response = array("status" => 1, "data" => $item);
			}
		}
		echo json_encode($response);
		exit();
	}

	public function cetak_data_excel()
	{
		if( isset($_GET) )
		{
			$params['bulan'] = $_GET['inputBulan'];
			$params['tahun'] = $_GET['inputTahun'];
			$params['satker'] = $_GET['satker'];
			$params['KSM'] = $_GET['KSM'];
			$params['checkboxKsm'] = $_GET['checkboxKsm'];
			$params['checkboxUnit'] = $_GET['checkboxUnit'];


			$filename = "LAPORAN_SURAT_TUGAS_".strtoupper($this->arrbulan[$params['bulan']])."_".$params['tahun'].".xls";

			$arr = array();
			$dataLaporan = array();
			$count = 0;

			$data = $this->model->loadData( $params );
			if( $data )
			{	
				$i=0;
				foreach($data->result() as $row)
				{
					$i++;
					$arr[] = array(
						'tanggalAwal' => $row->TANGGALAWAL,
						'tanggalAkhir' => $row->TANGGALAKHIR,
						'lamaDinas' => $row->LAMADINAS,
						'noSuratTugas' => $row->NOSURATTUGAS,
						'kategori' => $row->KATEGORISURATTUGAS,
						'namaPegawai' => $row->NAMAPEGAWAI,
						'nip' => ' '.$row->NIP.' ',
						'acara' => $row->ACARA,
						'lokasi' => $row->LOKASI,
						'tglSuratTugas' => $row->TGLSURATTUGAS,
						'tglOrder' => $row->TGLORDER,
						'tglSelesai' => $row->TGLSELESAI,
						'jenisSUratTugas' => $row->JENISSURATTUGAS,
						'alokasi' => $row->ALOKASI,
						'statusPresensi' => $row->STATUSPRESENSI,
						'satker' => $row->SATKER,
					);
				}
			}

			$count = ($data->num_rows()+6);

			$header = array(
	            'TANGGAL AWAL',
	            'TANGGAL AKHIR',
	            'LAMA DINAS',
	            'NO SURAT TUGAS',
	            'KATEGORI',
	            'NAMA PEGAWAI',
	            'NIP',
	            'ACARA',
	            'LOKASI',
	            'TANGGAL SURAT TUGAS',
	            'TANGGAL ORDER',
	            'TANGGAL SELESAI',
	            'JENIS SURAT TUGAS',
	            'ALOKASI',
	            'STATUS PRESENSI',
	            'SATKER(KSM)'
	        );

	        $alphas = range('A', 'Z');
	        $this->load->library('excel');

	        $rangeBorder = 'A6:' . 'P' . ($count);
            $styleArray = array(
                'borders' => array(
                    'allborders' => array(
                        'style' => PHPExcel_Style_Border::BORDER_THIN
                    )
                )
            );
            for ($i = 0; $i <= 16; $i++) {
                $koordinatAbjad = $alphas[$i];
                $this->excel->getActiveSheet()->getColumnDimension($koordinatAbjad)->setAutoSize(true);
            }

            $satker = $this->model->get_satuan_kerja_by_id( $params['satker'] );
            $title = 'LAPORAN SURAT TUGAS '.strtoupper($this->arrbulan[$params['bulan']])." ".$params['tahun'];

            $this->excel->getActiveSheet()->setCellValue('A1', $title);
            $this->excel->getActiveSheet()->setCellValue('A3', 'Bulan');
            $this->excel->getActiveSheet()->setCellValue('C3', ": ".strtoupper($this->arrbulan[$params['bulan']])." ".$params['tahun']);
            $this->excel->getActiveSheet()->setCellValue('A4', 'Satuan kerja');
            $this->excel->getActiveSheet()->setCellValue('C4', ": $satker");

            $this->excel->getActiveSheet()->getStyle('A1:I1')->getFont()->setBold(true);
            //$this->excel->getActiveSheet()->getStyle('A6:H9')->getFont()->setBold(true);
            //$this->excel->getActiveSheet()->getStyle('A6:H9')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $this->excel->getActiveSheet()->getStyle($rangeBorder)->applyFromArray($styleArray);
            $this->excel->getActiveSheet()->setTitle( 'LAPORAN SURAT TUGAS');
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