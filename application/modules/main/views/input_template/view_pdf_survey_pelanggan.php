<?php
// create new PDF document
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('sardjito.co.id');
$pdf->SetTitle('Cetak Barcode Survey Kepuasan Pelanggan');
$pdf->SetSubject('Cetak Barcode Survey Kepuasan Pelanggan');
$pdf->SetKeywords('Cetak Barcode Survey Kepuasan Pelanggan');

// set default header data
// $pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE.' 050', PDF_HEADER_STRING);

// set header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// set some language-dependent strings (optional)
if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
    require_once(dirname(__FILE__).'/lang/eng.php');
    $pdf->setLanguageArray($l);
}

// ---------------------------------------------------------

// NOTE: 2D barcode algorithms must be implemented on 2dbarcode.php class file.

// set font
$pdf->SetFont('helvetica', '', 11);

// add a page
$pdf->AddPage();

$pdf->SetFont('helvetica', '', 10);

// - - - - - - - - - - - - - - - - - - - - - - - - - - - - -

// set style for barcode
$style = array(
    'border' => true,
    'vpadding' => 'auto',
    'hpadding' => 'auto',
    'fgcolor' => array(0,0,0),
    'bgcolor' => false, //array(255,255,255)
    'module_width' => 1, // width of a single module in points
    'module_height' => 1 // height of a single module in points
);

// set style for barcode
$style = array(
    'border' => 2,
    'vpadding' => 'auto',
    'hpadding' => 'auto',
    'fgcolor' => array(0,0,0),
    'bgcolor' => false, //array(255,255,255)
    'module_width' => 1, // width of a single module in points
    'module_height' => 1 // height of a single module in points
);
$v_title = '';
$v_url = 'https://info.sardjito.co.id';
if(isset($lv_title)){
	$v_title = $lv_title;
}
if(isset($lv_url)){
	$v_url = 'https://info.sardjito.co.id/informasi/monitoring/tingkat_kepuasan/'.$lv_url.'?dashboard';
}

$html = '<div style="text-align:center; font-size: 30px;">Survey Kepuasan Pelangan</div>';
$pdf->writeHTML($html, true, false, true, false, '');
$html = '<div style="text-align:center; font-size: 30px;">'.$lv_title.'</br></div>';
$pdf->writeHTML($html, true, false, true, false, '');
$pdf->write2DBarcode($lv_url, 'QRCODE,L', 20, 50, 170, 170, $style, 'N');
// ---------------------------------------------------------

//Close and output PDF document
// $pdf->Output('example_050.pdf', 'I');
$pdf->Output('Barcode_survey_('.$lv_title.')_'.rand().'.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+