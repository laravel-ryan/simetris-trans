<?php

//============================================================+
// File name   : example_001.php
// Begin       : 2008-03-04
// Last Update : 2013-05-14
//
// Description : Example 001 for TCPDF class
//               Default Header and Footer
//
// Author: Nicola Asuni
//
// (c) Copyright:
//               Nicola Asuni
//               Tecnick.com LTD
//               www.tecnick.com
//               info@tecnick.com
//============================================================+

/**
 * Creates an example PDF TEST document using TCPDF
 * @package com.tecnick.tcpdf
 * @abstract TCPDF - Example: Default Header and Footer
 * @author Nicola Asuni
 * @since 2008-03-04
 */
/*
 *  Page setting 
 */

//Page format (A4, A5, Letter, Legal)
    $PDF_PAGE_FORMAT = 'A4';

    //F4

//Page orientation (P=portrait, L=landscape).
    $PDF_PAGE_ORIENTATION = 'P';

// Extend the TCPDF class to create custom Header and Footer
class PDF_Surat_tugas extends TCPDF {
    //Page header
    public function Header() {
//         $dataRS = getDataRS();
        
// //        // Logo Bakti Husada
//         $logoKiri = K_PATH_IMAGES.LOGO_BAKTI;
//         $marginAtas = 5;
//         $marginKiri = 25;
//         $lebarLogo = 15;
//         $this->Image($logoKiri, $marginKiri, $marginAtas, $lebarLogo, '', 'JPG', '', 'T', false, 300, '', false, false, 0, false, false, false);
        
//         // Header Kemenkes
//         $fontTitle = 10;
//         $this->SetFont('helvetica', 'B', $fontTitle);
//         $txt = $dataRS['institusi'] ."\n". $dataRS['unit'] ."\n". $dataRS['nama'];
//         $this->MultiCell(130, 10, $txt, 0, 'C', 0, 0, '', '', true);
//         $this->Ln(14);
        
//         // Header RS
//         $fontString = 8;
//         $this->SetFont('helvetica', '', $fontString);
        
//         $txt = $dataRS['alamat'] .' '. KODE_POS ."\n". $dataRS['email'];
//         $this->MultiCell(45, 10, ' ', 0, 'L', 0, 0, '', '', true);
//         $this->MultiCell(60, 10, $txt, 0, 'L', 0, 0, '', '', true);
        
//         $txt = $dataRS['telp'] ."\n". $dataRS['faks'];
//         $this->MultiCell(60, 10, $txt , 0, 'L', 0, 0, '', '', true);
//         $this->MultiCell(25, 10, ' ', 0, 'L', 0, 0, '', '', true);
        
//         // Logo Rumah Sakit
//         $marginKiri2 = 170;
//         $logoKanan = K_PATH_IMAGES.LOGO_RS;
//         $this->Image($logoKanan, $marginKiri2, $marginAtas, $lebarLogo, '', 'JPG', '', 'T', false, 300, '', false, false, 0, false, false, false);
    }

    // Page footer
    public function Footer() {
        // // Position at 15 mm from bottom
        // $this->SetY(-15);
        // // Set font
        // $this->SetFont('helvetica', 'I', 8);
        // // Page number
        // //$this->Cell(0, 10, 'Halaman '.$this->getAliasNumPage().' dari '.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }
}

// create new PDF document
$pdf = new PDF_Surat_tugas(PDF_PAGE_ORIENTATION, PDF_UNIT, 'LETTER', true, 'UTF-8', false);
$pdf->SetProtection(array('modify', 'copy', 'annot-forms', 'fill-forms', 'extract', 'assemble'), '', null, 0, null);

// set document information
//$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('');
$pdf->SetTitle('SURAT TUGAS PEGAWAI');
$pdf->SetSubject('CETAKAN');
$pdf->SetKeywords('');

//set default header data
$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);
$pdf->setFooterData(array(20, 64, 0), array(0, 64, 128));
// set header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', 8));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
// set margins
$pdf->SetMargins(18, 25, 10, TRUE);
$pdf->SetHeaderMargin(1);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

$pdf->setPrintHeader(true);
$pdf->setPrintFooter(true);

// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
// set some language-dependent strings (optional)
if (@file_exists(dirname(__FILE__) . '/lang/eng.php')) {
    require_once(dirname(__FILE__) . '/lang/eng.php');
}
// ---------------------------------------------------------   
// set default font subsetting mode
$pdf->setFontSubsetting(true);
// Set font
// dejavusans is a UTF-8 Unicode font, if you only need to
// print standard ASCII chars, you can use core fonts like
// helvetica or times to reduce file size.
$pdf->setCellHeightRatio(1.2);
$pdf->SetFont('arialce', '', 12, '', 'false');
// Add a page
// This method has several options, check the source code documentation for more information.
$pdf->AddPage('P', 'letter');
// set text shadow effect
ob_start();

echo $templateContent;

if(!empty($suratIjin)){
    echo $suratIjin;
}

$content = ob_get_contents();
ob_end_clean();
// Print text using writeHTMLCell()
$pdf->writeHTMLCell(0, 0, '', '', $content, 0, 1, 0, true, '', true);

// Close and output PDF document
// This method has several options, check the source code documentation for more information.
$pdf->Output('Cetakan_HPS' . date('Ymd') . '.pdf', 'I');
?>
