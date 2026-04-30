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
//Page format.
$PDF_PAGE_FORMAT = array('216','216');
//Page orientation (P=portrait, L=landscape).
$PDF_PAGE_ORIENTATION = 'P';
// create new PDF document
$pdf = new TCPDF($PDF_PAGE_ORIENTATION, PDF_UNIT, $PDF_PAGE_FORMAT, true, 'UTF-8', false);


// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetTitle('Bukti Cetakan Pembayaran');
$pdf->SetSubject('Bukti Cetakan Pembayaran');



/*
  //images directory.
  define ('K_PATH_IMAGES', dirname(__FILE__).'/../images/');
  //Header image logo
  define ('PDF_HEADER_LOGO', 'tcpdf_logo.jpg');
  //Header logo image width in user units.
  define ('PDF_HEADER_LOGO_WIDTH', 30);
 */

//set default header data
//$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING, array(0, 64, 255), array(0, 64, 128));
//$pdf->setFooterData(array(0, 64, 0), array(0, 64, 128));
// set header and footer fonts
//$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
//$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins
$PDF_MARGIN_LEFT = 5;
$PDF_MARGIN_RIGHT = 5;
$PDF_MARGIN_TOP = 2;
$pdf->SetMargins($PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $PDF_MARGIN_RIGHT);
//$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
//$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
// remove default header/footer
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);

// set auto page breaks
$PDF_MARGIN_BOTTOM = 5;
$pdf->SetAutoPageBreak(TRUE, $PDF_MARGIN_BOTTOM);

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// set some language-dependent strings (optional)
if (@file_exists(dirname(__FILE__) . '/lang/eng.php')) {
    require_once(dirname(__FILE__) . '/lang/eng.php');
    $pdf->setLanguageArray($l);
}

// ---------------------------------------------------------   
// set default font subsetting mode
$pdf->setFontSubsetting(true);

// Set font
// dejavusans is a UTF-8 Unicode font, if you only need to
// print standard ASCII chars, you can use core fonts like
// helvetica or times to reduce file size.
$fontsize = 10;
$pdf->SetFont('helvetica', '', $fontsize, '', 'false');

// Add a page
// This method has several options, check the source code documentation for more information.
$pdf->AddPage();

// set text shadow effect
//$pdf->setTextShadow(array('enabled'=>true, 'depth_w'=>0.2, 'depth_h'=>0.2, 'color'=>array(196,196,196), 'opacity'=>1, 'blend_mode'=>'Normal'));   

ob_start();
?>

<html>
<head>
<style type="text/css">
	body{
		line-height: 1.7em;
	}
	.dot{
		width: 5px;
	}
	.col1, .col4{
		width: 120px;
	}
	.col3{
		width: 320px;
	}
	.col6{
		width: 135px;
	}
	.bpjsimg{
		width: 232px;
	}
	.subscript{
		font-size: 10px;
	}
</style>
</head>
<body>
	<?php //if (!empty($peserta->TGL_LAHIR) && !empty($peserta->TCBYR_GENDERPST)) { ?>
	<?php if (true) { ?>
	<table>
		<tr>
			<td rowspan="2" class="bpjsimg"><img class="bpjs-image" src="<?php echo base_url().'assets/img/bpjs.jpg' ?>" width="170px"></td>
			<td align="center"><b>SURAT ELEGIBILITAS PESERTA</b></td>
			<td rowspan="2" class="bpjsimg"></td>
		</tr>
		<tr>
			<td align="center"><b><?php echo RS_NAMA_CAPS ?></b></td> 
		</tr>
	</table>
	<table>
		<tr>
			<td class="col1">No. SEP</td>
			<td class="dot">:</td>
			<td class="col3"><?php echo !empty($peserta->TCBYR_NOSJP) ? $peserta->TCBYR_NOSJP : '' ?></td>
			<td class="col4"></td>
			<td class="dot"></td>
			<td class="col6"></td>
		</tr>
		<tr>
			<td>Tgl. SEP</td>
			<td>:</td>
			<td><?php echo !empty($peserta->TCBYR_TGL_AWAL) ? $peserta->TCBYR_TGL_AWAL : '' ?></td>
			<td></td>
			<td></td>
			<td></td>
		</tr>
		<tr>
			<td>No. Kartu/No. RM</td>
			<td>:</td>
			<td><?php echo !empty($peserta->TCBYR_NOPST) ? $peserta->TCBYR_NOPST.'&nbsp;/&nbsp;'.$peserta->TCBYR_NOMR : '' ?></td>
			<td>Peserta</td>
			<td>:</td>
			<td><?php echo !empty($peserta->TCBYR_NAMA_JNS_PESERTA) ? $peserta->TCBYR_NAMA_JNS_PESERTA : '' ?></td>
		</tr>
		<tr>
			<td>Nama Peserta</td>
			<td>:</td>
			<td><?php echo !empty($peserta->NAMA) ? $peserta->NAMA : '' ?></td>
			<td></td>
			<td></td>
			<td></td>
		</tr>
		<tr>
			<td>Tgl. Lahir</td>
			<td>:</td>
			<td><?php echo !empty($peserta->TGL_LAHIR) ? $peserta->TGL_LAHIR : '' ?></td>
			<td>COB</td>
			<td>:</td>
			<td></td>
		</tr>
		<tr>
			<td>Jns. Kelamin</td>
			<td>:</td>
			<td><?php echo !empty($peserta->TCBYR_GENDERPST) ? $peserta->TCBYR_GENDERPST : '' ?></td>
			<td>Jns. Rawat</td>
			<td>:</td>
			<td>Rawat Jalan</td>
		</tr>
		<tr>
			<td>Poli Tujuan</td>
			<td>:</td>
			<td><?php echo !empty($peserta->MINS_NAMA) ? $peserta->MINS_NAMA : '' ?></td>
			<td>Kls. Rawat</td>
			<td>:</td>
			<td><?php echo !empty($peserta->kelasRawat) ? $peserta->kelasRawat : '-' ?></td>
		</tr>
		<tr>
			<td>Asal Faskes Tk.I</td>
			<td>:</td>
			<td><?php echo !empty($peserta->TCBYR_NAMA_PPK_I) ? $peserta->TCBYR_NAMA_PPK_I : '' ?></td>
			<td></td>
			<td></td>
			<td></td>
		</tr>
		<tr>
			<td>Diagnosa Awal</td>
			<td>:</td>
			<td><?php echo !empty($peserta->PENYAKIT) ? $peserta->PENYAKIT : '' ?></td>
			<td>Pasien/</td>
			<td></td>
			<td>Petugas</td>
		</tr>
		<tr>
			<td>Catatan</td>
			<td>:</td>
			<td><?php echo !empty($peserta->CATATAN) ? $peserta->CATATAN : '' ?></td>
			<td>Keluarga Pasien</td>
			<td></td>
			<td>BPJS Kesehatan</td>
		</tr>
		<tr>
			<td colspan="3" class="col50_1"><i class="subscript">*Saya Menyetujui BPJS Kesehatan menggunakan informasi Medis Pasien jika diperlukan.</i></td>
			<td colspan="3" class="col50_2"></td>
		</tr>
		<tr>
			<td colspan="3" class="col50_1"><i class="subscript">*SEP bukan sebagai bukti penjaminan peserta</i></td>
			<td colspan="3" class="col50_2"></td>
		</tr>
		<tr>
			<td colspan="3"><i class="subscript">Cetakan ke 1</i></td>
			<td>_______________</td>
			<td></td>
			<td>_______________</td>
		</tr>
	</table>
	<?php }else{ ?>
	<div class="container">
	<div style="top:50px" class="alert alert-danger">
	SEP belum berhasil dibuat
	</div>
	</div>
	<?php } ?>
</body>
</html>

<?php
$content = ob_get_contents();
ob_end_clean();

// Print text using writeHTMLCell()
$pdf->writeHTMLCell(0, 0, '', '', $content, 0, 1, 0, true, '', true);

// ---------------------------------------------------------   
// Close and output PDF document
// This method has several options, check the source code documentation for more information.
$pdf->Output('cetak_resume_pembayaran.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+