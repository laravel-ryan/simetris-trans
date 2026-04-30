<?php

class MYPDF extends TCPDF 
{
	public $params;

	public function __construct( $params = array() ){
		parent::__construct();
		$this->params = $params;

		$this->setHeaderFont(Array('times', 'I', 8));
		$this->setFooterFont(Array('times', 'I', 8));
		$this->SetHeaderMargin(4);
		$this->SetMargins(10, 42, 10);
		$this->setPageOrientation('P');
	}

	public function Header() {
		$header = $this->createHtmlHeader();
		$this->MultiCell(160, 50, $header, 0, '', 0, 1, '', '', true, 0, true, true, 0, 'B', false);
		$this->Line(10, 40, 288, 40, array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => ''));
	}

	public function Footer() {
		$this->SetY(-15);
		$this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
	}

	public function createHtmlHeader()
	{
		$htmlHeader  = "";
		$htmlHeader .= '<table border="0">';
		$htmlHeader .= '<tr>';
		$htmlHeader .= '<td style="width: 30mm;text-align: left;">';
		$htmlHeader .= '<img src="' .base_url('assets/img/logo_kemenkes_2016.png'). '" style="height:130px;">';
		$htmlHeader .= '</td>';
		$htmlHeader .= '<td style="width: 215mm;line-height: 1px;">';
		if( RS_INSTITUSI ){
			$htmlHeader .= '<div style="text-align: center;font-size:20px;line-height:18px;"><b>' .strtoupper(RS_INSTITUSI). '</b></div>';
		}
		if( RS_UNIT_ORG ){
			$htmlHeader .= '<div style="text-align: center;font-size:15px;line-height:18px;"><b>' .strtoupper(RS_UNIT_ORG). '</b></div>';
		}
		$htmlHeader .= '<div style="text-align: center;font-size:13px;line-height:15px;"><b>' .$this->params['info_rs']->MRS_NAMA .'</b></div>';
		$htmlHeader .= '<div style="font-size: 10px;text-align: center;line-height: 10px;">';
		$htmlHeader .= $this->params['info_rs']->MRS_ALAMAT .' Telepone : ' .$this->params['info_rs']->MRS_TELP1 .' Fax : ' .$this->params['info_rs']->MRS_FAX1 .' <br>';
		$htmlHeader .= 'Email : <span style="color:#067AD1;">' .$this->params['info_rs']->MRS_EMAIL .'</span> ';
		$htmlHeader .= 'website : <span style="color:#067AD1;">' .$this->params['info_rs']->MRS_WEBSITE .'</span><br>';
		$htmlHeader .= '</div>';
		$htmlHeader .= '</td>';
		$htmlHeader .= '<td style="width: 30mm;text-align: right;">';
		$htmlHeader .= '<img src="' .base_url('assets/img/logo.png') .'">';
		$htmlHeader .= '</td>';
		$htmlHeader .= '</tr>';
		$htmlHeader .= '</table>';
		return $htmlHeader;
	}
}

$pdf = new MYPDF(
	array(
		"info_rs" => $info_rs
	) 
);

$pdf->SetProtection($permissions = array('modify', 'copy', 'annot-forms', 'fill-forms', 'extract', 'assemble'));
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('');
$pdf->SetTitle('Laporan Pengiriman Darah');
$pdf->SetSubject('Laporan Pengiriman Darah');
$pdf->SetKeywords('Laporan Pengiriman Darah');
$pdf->setFooterData(array(0, 64, 0), array(0, 64, 128));
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', 10));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

$pdf->setPrintHeader(true);
$pdf->setPrintFooter(true);

$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

$pdf->setFontSubsetting(true);
$pdf->SetFont('helvetica', '', 9, '', 'false');
$pdf->AddPage('L','A4');
?>
<style type="text/css">
	.NO{
		width: 3%;
	}
	.TGL_PENGIRIMAN{
		width: 7%;
	}
	.JAM_PENGIRIMAN{
		width: 5%;
	}
	.NO_BARCODE{
		width: 9%;
	}
	.NO_KANTONG{
		width: 9%;
	}
	.GOLONGAN_DARAH{
		width: 6%;
	}
	.JENIS_DARAH{
		width: 13%;
	}
	.JENIS_KANTONG_DARAH{
		width: 7%;
	}
	.VOLUME_KANTONG{
		width: 6%;
	}
	.KONDISI_KANTONG{
		width: 7%;
	}
	.SUHU_KANTONG{
		width: 7%;
	}
	.SAMPLE_EDTA{
		width: 7%;
	}
	.VOLUME_SAMPLE{
		width: 7%;
	}
	.JML_SAMPLE{
		width: 7%;
	}

	.center {
		text-align: center;
	}

	.bold {
		font-weight: bold;
	}
</style>
<br>
<div class="center">
	<span style="font-size: 18px; font-weight: bold;">DATA PENGIRIMAN DARAH</span><br>
	<span style="font-weight: bold;">Tanggal : <?php echo $params['inputTglAwalPengirimanDarah']; ?> s/d <?php echo $params['inputTglAkhirPengirimanDarah']; ?></span>
</div>
<br><br><br>

<table border="1" cellpadding="5">
   <thead>
      <tr>
         <th class="bold NO">NO</th>
         <th class="bold TGL_PENGIRIMAN">TGL KIRIM</th>
         <th class="bold JAM_PENGIRIMAN center">JAM KIRIM</th>
         <th class="bold NO_BARCODE">NO BARCODE</th>
         <th class="bold NO_KANTONG">NO KANTONG</th>
         <th class="bold GOLONGAN_DARAH center">GOL DARAH</th>
         <th class="bold JENIS_DARAH">JENIS KOMP DARAH</th>
         <th class="bold JENIS_KANTONG_DARAH center">JENIS KANTONG</th>
         <th class="bold VOLUME_KANTONG">VOL DARAH (ml)</th>
         <th class="bold KONDISI_KANTONG">KONDISI KANTONG</th>
         <th class="bold SUHU_KANTONG center">SUHU KANTONG (°C)</th>
         <th class="bold SAMPLE_EDTA center">SAMPLE EDTA</th>
         <th class="bold VOLUME_SAMPLE center">VOL SAMPLE (3ml)</th>
         <th class="bold JML_SAMPLE center">JML SAMPLE</th>
      </tr>
   </thead>
   <tbody>
   	<?php foreach($response as $row): ?>
   		<tr>
			<td class="NO"><?php echo $row->NO;?></td>
			<td class="TGL_PENGIRIMAN"><?php echo $row->TGL_PENGIRIMAN;?></td>
			<td class="JAM_PENGIRIMAN center"><?php echo $row->JAM_PENGIRIMAN;?></td>
			<td class="NO_BARCODE"><?php echo $row->NO_BARCODE;?></td>
			<td class="NO_KANTONG"><?php echo $row->NO_KANTONG;?></td>
			<td class="GOLONGAN_DARAH center"><?php echo $row->GOLONGAN_DARAH;?></td>
			<td class="JENIS_DARAH"><?php echo $row->JENIS_DARAH;?></td>
			<td class="JENIS_KANTONG_DARAH center"><?php echo $row->JENIS_KANTONG_DARAH;?></td>
			<td class="VOLUME_KANTONG"><?php echo $row->VOLUME_KANTONG;?></td>
			<td class="KONDISI_KANTONG"><?php echo $row->KONDISI_KANTONG;?></td>
			<td class="SUHU_KANTONG center"><?php echo $row->SUHU_KANTONG;?></td>
			<td class="SAMPLE_EDTA center"><?php echo $row->SAMPLE_EDTA;?></td>
			<td class="VOLUME_SAMPLE center"><?php echo $row->VOLUME_SAMPLE;?></td>
			<td class="JML_SAMPLE center"><?php echo $row->JML_SAMPLE;?></td>
   		</tr>
   	<?php endforeach; ?>
   	
   </tbody>
</table>

<?php
$content = ob_get_contents();
ob_end_clean();

$pdf->writeHTMLCell(0, 0, '', '', $content, 0, 1, 0, true, '', true);
$pdf->Output('Invoice.pdf', 'I');
