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
		$info = (isset($this->param['rs']->alamat_rs) ? $this->param['rs']->alamat_rs : 'Alamat RS');
		$info .= ' Telepon ' . (isset($this->param['rs']->no_telp_1_rs) ? $this->param['rs']->no_telp_1_rs : 'Telepon RS');
		$info .= ' Faksimile ' . (isset($this->param['rs']->no_fax_1_rs) ? $this->param['rs']->no_fax_1_rs : 'Faksimile RS') . '<br>';
		$info .= ' Pos-El :' . (isset($this->param['rs']->email_rs) ? $this->param['rs']->email_rs : 'Pos-El RS');
		$info .= ' Laman :' . (isset($this->param['rs']->website_rs) ? $this->param['rs']->website_rs : 'Laman RS');

		$this->SetFont('times', '', 10);
		$this->MultiCell(40, 30, '<img src="' . base_url('/assets/img/' . APP_LOGO2) . '" height="70" width="70" >', 0, 'L', 0, 1, 10, 10, true, 0, true, true, 0, 'B', false);
		if( APP_HEADER_SUB ){
			$this->MultiCell(120, 30, '<h3>' .strtoupper(RS_INSTITUSI). '</h3>', 0, 'C', 0, 1, 50, 10, true, 0, true, true, 0, '', false);
		}
		$this->MultiCell(120, 30, strtoupper(RS_UNIT_ORG), 0, 'C', 0, 1, 50, 15, true, 0, true, true, 0, '', false);
		$this->MultiCell(120, 30, strtoupper(isset($this->param['rs']->nama_rs) ? $this->param['rs']->nama_rs : 'Nama RS') . ' ' . strtoupper(isset($this->param['rs']->nama_kota) ? $this->param['rs']->nama_kota : 'Nama Kota'), 0, 'C', 0, 1, 50, 20, true, 0, true, true, 0, '', false);
		$this->MultiCell(40, 30, '<img src="' . base_url('/assets/img/'.APP_LOGO) . '" height="70" width="70" >', 0, 'L', 0, 1, 180, 10, true, 0, true, true, 0, 'B', false);
		$this->SetFont('times', '', 8);
		$this->MultiCell(200, 30, $info, 0, 'C', 0, 1, '', 25, true, 0, true, true, 0, '', false);
		$this->Line(10, 35, 200, 35, array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => ''));
	}

	public function Footer() {
	}

}



$pdf = new MYPDF(array('rs' => $rs));
$pdf->SetAuthor(APP_NAME);
$pdf->SetTitle('BUKTI PENGIRIMAN KANTONG DARAH');
$pdf->SetSubject('BUKTI PENGIRIMAN KANTONG DARAH');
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
		width: 75px;
	}
	.kantong{
		width: 75px;
	}
	.goldar{
		width: 45px;
	}
	.jenis_komp_darah{
		width: 100px;
		text-align: center;
	}
	.jenis_kantong{
		width: 80px;
		text-align: center;
	}
	.volume_darah{
		width: 80px;
		text-align: center;
	}
	.kondisi_kantong{
		width: 60px;
		text-align: center;
	}
	.suhu_kantong{
		width: 40px;
		text-align: center;
	}
	.lokasi_kirim{
		width: 100px;
	}

	.jml_sample {
		width: 100px;
		text-align: center;
	}

	.sample_edta {
		width: 100px;
		text-align: center;
	}

	.bold {
		font-weight: bold;
		font-size: 10px;
	}



</style>

<h4>BUKTI PENGIRIMAN KANTONG DARAH</h4>
<br>
<br>
<br>
<table width="100%" border="0">
	<tr>
		<td style="width: 150px;">No Reg Pengiriman</td>
		<td style="width: 400px;">: <?php echo $detail->NO_DOKUMEN; ?></td>
	</tr>
	<tr>
		<td style="width: 150px;">Tgl Pengiriman</td>
		<td style="width: 400px;">: <?php echo $detail->TGL_KIRIM; ?></td>
	</tr>
	<tr>
		<td style="width: 150px;">Petugas Pengiriman</td>
		<td style="width: 400px;">: <?php echo $detail->NAMA_PEGAWAI; ?></td>
	</tr>
</table>
<br><br>
<h4 style="text-align: left;">DETAIL KANTONG DARAH</h4>
<table style="width:100%;" border="1">
	<thead>
		<tr>
			<th class="no bold">NO</th>
			<th class="barcode bold">NO <br>BARCODE</th>
			<th class="kantong bold">NO <br>KANTONG</th>
			<th class="goldar bold">GOL <br>DARAH</th>
			<th class="jenis_komp_darah bold">JENIS KOMPONEN DARAH</th>
			<th class="jenis_kantong bold">JENIS KANTONG</th>
			<th class="volume_darah bold">VOL <br>DARAH (ml)</th>
			<th class="kondisi_kantong bold">KONDISI</th>
			<th class="suhu_kantong bold">SUHU</th>
			<th class="lokasi_kirim bold">LOKASI KIRIM</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach($row_labu as $labu): ?>
			<?php 
			list($kodeLokasiKirim, $namaLokasiKirim) = explode("~", $labu->lokasi_kirim);
			?>
			<tr>
				<td class="no"><?php echo $labu->no;?></td>
				<td class="barcode"><?php echo $labu->no_barcode;?></td>
				<td class="kantong"><?php echo $labu->no_kantong;?></td>
				<td class="goldar"><?php echo $labu->golongan_darah;?></td>
				<td class="jenis_komp_darah"><?php echo $labu->jenis_darah;?></td>
				<td class="jenis_kantong"><?php echo $labu->jenis_kantong;?></td>
				<td class="volume_darah"><?php echo $labu->volume_darah;?></td>
				<td class="kondisi_kantong"><?php echo $labu->kondisi_kantong;?></td>
				<td class="suhu_kantong"><?php echo $labu->suhu_kantong;?></td>
				<td class="lokasi_kirim"><?php echo $namaLokasiKirim;?></td>
			</tr>
		<?php endforeach; ?>
	</tbody>
</table>
<br><br>
<h4 style="text-align: left;">DETAIL SAMPLE DARAH</h4>
<table style="width:100%;" border="1">
	<thead>
		<tr>
			<th class="no bold">NO</th>
			<th class="barcode bold">NO <br>BARCODE</th>
			<th class="kantong bold">NO <br>KANTONG</th>
			<th class="sample_edta bold">SAMPLE EDTA</th>
			<th class="volume_darah bold">VOLUME SAMPLE (ml)</th>
			<th class="bold" style="width: 140px;">LOKASI KIRIM</th>
			<th class="jml_sample bold">JML SAMPLE DARAH</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach($row_sample as $sample): ?>
			<?php 
			list($kodeLokasiKirimSample, $namaLokasiKirimSample) = explode("~", $sample->lokasi_kirim);
			?>
			<tr>
				<td class="no"><?php echo $sample->no;?></td>
				<td class="barcode"><?php echo $sample->no_barcode;?></td>
				<td class="kantong"><?php echo $sample->no_kantong;?></td>
				<td class="sample_edta"><?php echo $sample->sample_edta;?></td>
				<td class="volume_darah"><?php echo $sample->volume_sample;?></td>
				<td style="width: 140px;"><?php echo $namaLokasiKirimSample;?></td>
				<td class="jml_sample"><?php echo $sample->jml_tabung_sample;?></td>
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
			<p>Petugas Pengirim <br><br><br></p>
			<p>( <?php echo (!empty($detail->NAMA_PEGAWAI) ? $detail->NAMA_PEGAWAI : str_repeat('&nbsp;', 70)); ?> )</p>
		</td>
	</tr>
</table>


<?php

$content = ob_get_contents();
ob_end_clean();
$pdf->writeHTMLCell(0, 0, '', '', $content, 0, 1, 0, true, '', true);
$pdf->Output('BUKTI PENGIRIMAN KANTONG DARAH.pdf', 'I');
?>