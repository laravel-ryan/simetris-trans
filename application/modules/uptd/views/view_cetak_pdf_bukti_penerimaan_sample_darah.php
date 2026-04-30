<?php

class MYPDF extends PDF {

	private $param;

	function __construct($param = array()) {
		parent::__construct();
		$this->setHeaderFont(Array('times', '', 8));
		$this->setFooterFont(Array('times', 'I', 8));
		$this->SetHeaderMargin(3);
		$this->SetMargins(5, 40, 5);
		$this->setPageOrientation('P');
		$this->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
		$this->SetFooterMargin(PDF_MARGIN_FOOTER);
		$this->SetAutoPageBreak(true, 25);
		$this->param = $param;
	}

	public function Header() {
		$info = (isset($this->param['rs']->ALAMAT_RS) ? $this->param['rs']->ALAMAT_RS : 'Alamat RS');
		$info .= ' Telepon ' . (isset($this->param['rs']->NO_TELP_1_RS) ? $this->param['rs']->NO_TELP_1_RS : 'Telepon RS');
		$info .= ' Faksimile ' . (isset($this->param['rs']->NO_FAX_1_RS) ? $this->param['rs']->NO_FAX_1_RS : 'Faksimile RS') . '<br>';
		$info .= ' Pos-El :' . (isset($this->param['rs']->EMAIL_RS) ? $this->param['rs']->EMAIL_RS : 'Pos-El RS');
		$info .= ' Laman :' . (isset($this->param['rs']->WEBSITE_RS) ? $this->param['rs']->WEBSITE_RS : 'Laman RS');

		$this->SetFont('times', '', 10);
		$this->MultiCell(40, 30, '<img src="' . base_url('/assets/img/' . APP_LOGO2) . '" height="70" width="70" >', 0, 'L', 0, 1, 10, 10, true, 0, true, true, 0, 'B', false);
		if( APP_HEADER_SUB ){
			$this->MultiCell(120, 30, '<h3>' .strtoupper(RS_INSTITUSI). '</h3>', 0, 'C', 0, 1, 50, 10, true, 0, true, true, 0, '', false);
		}
		$this->MultiCell(120, 30, strtoupper(RS_UNIT_ORG), 0, 'C', 0, 1, 50, 15, true, 0, true, true, 0, '', false);
		$this->MultiCell(120, 30, strtoupper(isset($this->param['rs']->NAMA_RS) ? $this->param['rs']->NAMA_RS : 'Nama RS') . ' ' . strtoupper(isset($this->param['rs']->NAMA_KOTA) ? $this->param['rs']->NAMA_KOTA : 'Nama Kota'), 0, 'C', 0, 1, 50, 20, true, 0, true, true, 0, '', false);
		$this->MultiCell(40, 30, '<img src="' . base_url('/assets/img/'.APP_LOGO) . '" height="70" width="70" >', 0, 'L', 0, 1, 180, 10, true, 0, true, true, 0, 'B', false);
		$this->SetFont('times', '', 8);
		$this->MultiCell(200, 30, $info, 0, 'C', 0, 1, '', 25, true, 0, true, true, 0, '', false);
		$this->Line(10, 35, 200, 35, array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => ''));
	}

	public function Footer() {
	}

}

$pdf = new MYPDF(array('rs' => $rs->row()));
$pdf->SetAuthor(APP_NAME);
$pdf->SetTitle('BUKTI PENERIMAAN SAMPLE DARAH');
$pdf->SetSubject('BUKTI PENERIMAAN SAMPLE DARAH');
$pdf->SetKeywords('laporan, pdf');
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
$pdf->AddPage('P', 'A4');
$pdf->SetFont('times', '', 9);
ob_start();
?>

<style>
	h4{
		text-align: center;
	}

	.text-left{
		text-align: left;
	}
	.text-center{
		text-align: center;
	}
	.text-right{
		text-align: right;
	}
	.text-bold{
		font-weight: bold;
	}
	.text-italic{
		font-style: italic;
	}

	.no{
		width: 30px;
	}
	.barcode{
		width: 70px;
		text-align: center;
	}
	.kantong{
		width: 70px;
		text-align: center;
	}
	.goldar{
		width: 80px;
		text-align: center;
	}
	.jenis_komp_darah{
		width: 120px;
		text-align: center;
	}
	.jenis_kantong{
		width: 100px;
		text-align: center;
	}
	.volume_sample{
		width: 60px;
		text-align: center;
	}
	.status_terima{
		width: 100px;
		text-align: center;
	}
	.kesimpulan_sample{
		width: 100px;
		text-align: center;
	}
	.kondisi_sample{
		width: 60px;
	}

	.jml_sample {
		width: 60px;
		text-align: center;
	}

	.sample_edta {
		width: 60px;
		text-align: center;
	}

	.bold {
		font-weight: bold;
		font-size: 10px;
	}



</style>
<div>
<h4>BUKTI PENERIMAAN SAMPLE DARAH</h4>
</div>
<br>
<br>
<br>
<br>
<table width="100%" border="0">
	<tr>
		<td style="width: 150px;">No Reg Penerimaan</td>
		<td style="width: 400px;">: <?php echo $detail_penerimaan->NO_DOKUMEN_TERIMA; ?></td>
	</tr>
	<tr>
		<td style="width: 150px;">Tgl Terima</td>
		<td style="width: 400px;">: <?php echo $detail_penerimaan->TGL_DOKUMEN_TERIMA; ?></td>
	</tr>
	<tr>
		<td style="width: 150px;">Petugas Penerima</td>
		<td style="width: 400px;">: <?php echo $detail_penerimaan->NAMA_PEGAWAI_PENERIMA; ?></td>
	</tr>
</table>
<br><br>

<h4 style="text-align: left;">DETAIL SAMPLE DARAH</h4>
<table style="width:100%;" border="1">
	<thead>
		<tr>
			<th class="no bold">NO</th>
			<th class="barcode bold">NO <br>BARCODE</th>
			<th class="kantong bold">NO <br>KANTONG</th>
			<th class="goldar bold">GOL <br>DARAH</th>
			<th class="sample_edta bold">SAMPLE <br>EDTA</th>
			<th class="volume_sample bold">VOLUME SAMPLE</th>
			<th class="jml_sample bold">JML SAMPLE</th>
			<th class="kondisi_sample bold">KONDISI SAMPLE</th>
			<th class="kesimpulan_sample bold">KESIMPULAN SAMPLE SKRINING</th>
			<th class="status_terima bold">STATUS <br>TERIMA</th>
		</tr>
	</thead>
	<tbody>

		<?php foreach($data_sample as $sample): ?>
			<tr>
				<td class="no"><?php echo $sample->NO ;?></td>
				<td class="barcode"><?php echo $sample->NO_BARCODE ;?></td>
				<td class="kantong"><?php echo $sample->NO_KANTONG ;?></td>
				<td class="goldar"><?php echo $sample->GOLONGAN_DARAH ;?></td>
				<td class="sample_edta"><?php echo $sample->SAMPLE_EDTA ;?></td>
				<td class="volume_sample"><?php echo $sample->VOLUME_SAMPLE ;?></td>
				<td class="jml_sample"><?php echo $sample->JUMLAH_SAMPLE ;?></td>
				<td class="kondisi_sample"><?php echo $sample->KONDISI_SAMPLE ;?></td>
				<td class="kesimpulan_sample"><?php echo $sample->KESIMPULAN ;?></td>
				<td class="status_terima"><?php echo $sample->TEXT_STATUS_TERIMA ;?></td>
			</tr>
		<?php endforeach; ?>
	</tbody>
</table>

<br><br><br><br><br><br>
<table style="width: 100%; text-align: center;">
	<tr>
		<td style="width: 50%;">
			
		</td>
		<td style="width: 50%;">
			<p>Petugas Penerima <br><br><br></p>
			<p>( <?php echo (!empty($detail_penerimaan->NAMA_PEGAWAI_PENERIMA) ? $detail_penerimaan->NAMA_PEGAWAI_PENERIMA : str_repeat('&nbsp;', 70)); ?> )</p>
		</td>
	</tr>
</table>


<?php

$content = ob_get_contents();
ob_end_clean();
$pdf->writeHTMLCell(0, 0, '', '', $content, 0, 1, 0, true, '', true);
$pdf->Output('BUKTI PENERIMAAN SAMPLE DARAH.pdf', 'I');
?>