<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan_penilaian_akhlak_peg extends MY_Controller
{
    public function __construct(){
        parent::__construct();
        $this->load->helper(array('sdm_helper'));
        $this->menu['top_menu'] = TRUE;
        $this->menu['title'] = 'SDM - LAP PENILAIAN AKHLAK PEGAWAI';
        $this->menu['bootstrap3'] = TRUE;
        $this->menu['bootstrap3_simplex'] = TRUE;
        $this->load->model(array('sdm/trans_penilaian_akhlak_peg_model','sdm/trans_penugasan_pegawai_model'));
        $this->user = $this->session->userdata('userid');
        // $this->user = '768';
        $this->mpg_kode = $this->trans_penugasan_pegawai_model->getMPGFromMU($this->user);
        // mpg_kode = '15494','3379'
        $this->mpg_kode_bypass_kepala = array('3381','15494','3379');
    }
    public function index()
    {
    	$data['title'] = $this->menu['title'];

        $data['arr_bulan'] = array(
            "01"=>"Januari",
            "02"=>"Februari",
            "03"=>"Maret",
            "04"=>"April",
            "05"=>"Mei",
            "06"=>"Juni",
            "07"=>"Juli",
            "08"=>"Agustus",
            "09"=>"September",
            "10"=>"Oktober",
            "11"=>"November",
            "12"=>"Desember"
        );
        
        $bulan = date('n');
        $tahun = date('Y');
        if($bulan == 1){
            $bulan = 12;
            $tahun = $tahun - 1;
        }
        else{
            $bulan = $bulan - 1;
        }

        if(strlen($bulan) == '1'){
            $bulan = '0'.$bulan;
        }

        $data['bulan_active'] = $bulan;
        $data['tahun_active'] = $tahun;

        $this->render('sdm/view_laporan_penilaian_akhlak_peg.php', $data, $this->menu, false);
    }

    function getRtlKasatker(){
        $kategori_penilaian = $this->input->post("kategori_penilaian");
        $bulan = $this->input->post("bulan");
        $tahun = $this->input->post("tahun");
        $arr_satker = $this->input->post("arr_satker");
        $status_rtl_kasatker = $this->input->post("status_rtl_kasatker"); 
        $status_rtl_sdm = $this->input->post("status_rtl_sdm");

        $param_get_rtl = array(
            "bulan" => $bulan,
            "tahun" => $tahun,
            "status_rtl_kasatker" => $status_rtl_kasatker,
            "status_rtl_sdm" => $status_rtl_sdm,
            "msu_kode" => '',
            'kategori_penilaian'=>$kategori_penilaian,
            "arr_satker"=>$arr_satker
        );

        $data_rtl = $this->trans_penilaian_akhlak_peg_model->getRtl($param_get_rtl);

        if(empty($data_rtl)){
            $response = array(
                'msg'=>'Belum ada data penilaian yang memerlukan RTL pada bulan yang diinginkan.',
                'status'=>TRUE,
                'data'=>$data_rtl
            );
        }
        else{
            $response = array(
                'msg'=>'',
                'status'=>TRUE,
                'data'=>$data_rtl
            );
        }
        echo json_encode($response);
    }

    function downloadExcel(){
        $kategori_penilaian = $this->input->post("kategori_penilaian");
        $bulan = $this->input->post("bulan_penilaian");
        $tahun = $this->input->post("tahun_penilaian");
        $arr_satker = $this->input->post("selectCariSatuanKerja");

        $param_get_rtl = array(
            "bulan" => $bulan,
            "tahun" => $tahun,
            "status_rtl_kasatker" => '',
            "status_rtl_sdm" => '',
            "msu_kode" => '',
            "separator" => ', ',
            'kategori_penilaian'=>$kategori_penilaian,
            "arr_satker"=>$arr_satker
        );

        $data = $this->trans_penilaian_akhlak_peg_model->getRtl($param_get_rtl);

        // echo '<pre>';var_dump($data);echo '</pre>';die();

        $arr_bulan = array(
            "01"=>"Januari",
            "02"=>"Februari",
            "03"=>"Maret",
            "04"=>"April",
            "05"=>"Mei",
            "06"=>"Juni",
            "07"=>"Juli",
            "08"=>"Agustus",
            "09"=>"September",
            "10"=>"Oktober",
            "11"=>"November",
            "12"=>"Desember"
        );

        $bulan_t = '';
        $tahun_t = '';

        $bulan_t_indo = '';

        if(!$bulan){
            $bulan_t = $bulan;
            $bulan_t_indo = $arr_bulan[$bulan];
        }

        if(!$tahun){
            $tahun_t = $tahun;
        }

        

        $sub_title_excel = $bulan_t_indo." ".$tahun_t;

        $this->load->library('excel');
		$filename = "lap_penilaian_akhlak_".$bulan_t."_".$tahun_t.".xls";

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

		$this->excel->getActiveSheet()
				->getStyle('A4:I4')
				->getAlignment()
				->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $this->excel->getActiveSheet()
				->getStyle('A4:I4')
				->getAlignment()
				->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);   //NO
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);  //BULAN
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(45);  //NAMA
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);  //NIP
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(45);  //SATKER
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(45);  //JABATAN
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(80);  //PENYAKIT
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(80);  //RTL KASATKER
        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(80);  //RTL SDM
        
        $this->excel->setActiveSheetIndex(0)->mergeCells('A1:I1'); // mergeCell
		$this->excel->setActiveSheetIndex(0)->mergeCells('A2:I2'); // mergeCell

        $this->excel->getActiveSheet()->getStyle('A1:I4')->applyFromArray($centerAlign);

        $this->excel->getActiveSheet()->setCellValueExplicit('A1', 'LAPORAN PENILAIAN AKHLAK PEGAWAI');
		$this->excel->getActiveSheet()->setCellValueExplicit('A2', $sub_title_excel);

        $this->excel->getActiveSheet()->setCellValueExplicit('A4', 'NO');
        $this->excel->getActiveSheet()->setCellValueExplicit('B4', 'BULAN');
        $this->excel->getActiveSheet()->setCellValueExplicit('C4', 'NAMA');
        $this->excel->getActiveSheet()->setCellValueExplicit('D4', 'NIP', PHPExcel_Cell_DataType::TYPE_STRING);
        $this->excel->getActiveSheet()->setCellValueExplicit('E4', 'SATKER');
        $this->excel->getActiveSheet()->setCellValueExplicit('F4', 'JABATAN');
        $this->excel->getActiveSheet()->setCellValueExplicit('G4', 'JENIS PENILAIAN');
        $this->excel->getActiveSheet()->setCellValueExplicit('H4', 'RTL KASATKER');
        $this->excel->getActiveSheet()->setCellValueExplicit('I4', 'RTL SDM');

        $this->excel->getActiveSheet()->getStyle('A4:I4')->applyFromArray($styleArray);
		$this->excel->getActiveSheet()->getStyle('A4:I4')->applyFromArray($centerAlign);
		$this->excel->getActiveSheet()->getStyle('A4:I4')->applyFromArray($headerStyle);
		$this->excel->getActiveSheet()->getStyle('A1:I4')->applyFromArray($headerStyle);

        $row = 4;
		if ($data) {
			$key = 0;
			$no=0;
			foreach ($data as $val){
                $row++;
				$no++;
				$rowBorder = $row + 1;
				// $nip="'".$val['nip'];
				$nip= str_pad($val['NIP_PEGAWAI'], 20, ' ', STR_PAD_BOTH);

                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $row, $no);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $row, $val['BULAN_PENILAIAN']);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $row, $val['NAMA_PEGAWAI']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $row, $nip, PHPExcel_Cell_DataType::TYPE_STRING);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $row, $val['SATKER_TEXT']);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $row, $val['JABATAN']);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $row, $val['JENIS_DAN_STATUS_PENILAIAN']);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $row, $val['RTL_KASATKER']);
                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $row, $val['RTL_SDM']);

                $this->excel->getActiveSheet()->getStyle('A' . $row . ':I' . $row)->applyFromArray($styleArray);

                $key++;
            }

            $this->excel->getActiveSheet()->getStyle('A' . $rowBorder)->applyFromArray($centerAlign);
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder)->applyFromArray($headerStyle);
			$this->excel->getActiveSheet()->getStyle('C' . $rowBorder . ':I' . $rowBorder)->applyFromArray($centerAlign);

        }
        header('Set-Cookie: fileDownload=true; path=/');
        header('Content-Type:   application/vnd.ms-excel; charset=utf-8'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        $objWriter->save('php://output');
    }
}