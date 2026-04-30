<?php
class MYPDF extends Pdf_with_header {

	function __construct($param = array()) {
		parent::__construct();
		$this->param = $param;
	}

	public function Footer() {
		$this->SetY(-25);
		$this->Ln(8);
		$this->Line(10, 280, 200, 280, array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => ''));
		$this->MultiCell(50, 10, ('Tgl. cetak : ' . date("d-m-Y H:i:s")), 0, 'L', 0, 0, '', '', true, 0, false, true, 10, 'M');
	}
}



$pdf = new MYPDF(array('rs' => $rs));
$pdf->SetAuthor(APP_NAME);
$pdf->SetTitle('SURAT PERMINTAAN KOMPONEN DARAH');
$pdf->SetSubject('SURAT PERMINTAAN KOMPONEN DARAH');
$pdf->SetKeywords('laporan, pdf');
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
$pdf->AddPage('P', 'A4');
$pdf->SetFont('times', '', 11);

$style = array(
    'position' => 'R',
);
$pdf->Ln();
$pdf->Ln();
if (!empty($detailWo->noLabu)) {
	$pdf->write1DBarcode($detailWo->noLabu, 'C128B', '', 40, '', 8, 0.35, $style, 'R');
}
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
	.title {
		text-align: center;
		font-weight: bold;
		vertical-align: middle;
		/*font-size: 10px;*/
	}
</style>
<table style="width: 100%;">
	<tr>
		<td style="width: 75%;"></td>
		<td style="width: 10%;text-align: right;">No:</td>
		<td style="width: 15%;text-align: right;"><?php echo (!empty($detailWo->noLabu) ? $detailWo->noLabu : str_repeat('&nbsp;', 70)); ?></td>
	</tr>
	<?php
	if ($detailWo->isCito == '1') { ?>
	<tr>
		<td style="width: 25%;">
			<table border="1" style="width: 70px;">
				<tr>
					<td style="text-align: center;line-height: 1.5;"><h3 >CITO</h3></td>
				</tr>
			</table>
		</td>
	</tr>
	<?php } ?>
</table>
<?php
if ($detailWo->isCito == '1') {
} else { ?>
	<br>
<?php } ?>

<h4>SURAT PERMINTAAN KOMPONEN DARAH</h4>
<br>
<table width="100%" border="0">
	<tr>
		<td style="width: 150px;">Tanggal Permintaan</td>
		<td style="width: 10px;">:</td>
		<td style="width: 510px;"><?php echo $detailWo->tanggalPermintaan; ?></td>
	</tr>
	<tr>
		<td>Dokter Yang Meminta</td>
		<td>:</td>
		<td><?php echo $detailWo->namaPeminta; ?></td>
	</tr>
	<tr>
		<td>Nama</td>
		<td>:</td>
		<td><?php echo $detailWo->nama; ?></td>
	</tr>
	<tr>
		<td>No. RM</td>
		<td>:</td>
		<td><?php echo $detailWo->noRm; ?></td>
	</tr>
	<tr>
		<td>Tanggal Lahir</td>
		<td>:</td>
		<td><?php echo $detailWo->tanggalLahir; ?></td>
	</tr>
	<tr>
		<td>Jenis Kelamin</td>
		<td>:</td>
		<td><?php echo $detailWo->jk; ?></td>
	</tr>
	<tr>
		<td>Alamat</td>
		<td>:</td>
		<td><?php echo $detailWo->alamat; ?></td>
	</tr>
	<tr>
		<td>Catatan Bangsal</td>
		<td>:</td>
		<td><?php echo nl2br(str_replace('>', '&gt;',str_replace('<', '&lt; ', $detailWo->keterangan))); ?></td>
	</tr>
	<tr>
		<td>Catatan UPTD</td>
		<td>:</td>
		<td><?php echo nl2br(str_replace('>', '&gt;',str_replace('<', '&lt; ', $detailWo->keteranganUptd))); ?></td>
	</tr>
</table>
<br><br>

<h4 style="text-align: left;">Komponen Darah Yang Diminta:</h4>
<table style="" border="0.3" cellpadding="7">
	<thead>
		<tr style="vertical-align: middle;">
			<th style="width: 5%;" class="title">No</th>
			<th style="width: 15%;" class="title">Jenis Komponen Darah</th>
			<th style="width: 12%;" class="title">Gol. Darah</th>
			<th style="width: 12%;" class="title">Gol. Darah UPTD</th>
			<th style="width: 12%;" class="title">Qty</th>
			<th style="width: 15%;" class="title">Indikasi Transfusi</th>
			<th style="width: 15%;" class="title">Tanggal Penggunaan</th>
			<th style="width: 14%;" class="title">Pemeriksaan Lain</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach($detailLabu as $labu): ?>
			<tr>
				<td style="width: 5%;" class="text-center"><?php echo $labu->NO;?></td>
				<td style="width: 15%;" class="text-left"><?php echo $labu->jenisDarah;?></td>
				<td style="width: 12%;" class="text-center"><?php echo $labu->goldarRhesus;?></td>
				<td style="width: 12%;" class="text-center"><?php echo $labu->goldarRhesusKonf;?></td>
				<td style="width: 12%;" class="text-center"><?php echo $labu->jumlahPermintaanTeks;?></td>
				<td style="width: 15%;" class="text-center"><?php echo $labu->indikasiTransfusi;?></td>
				<td style="width: 15%;" class="text-center"><?php echo $labu->tanggalPakai;?></td>
				<td style="width: 14%;" class="text-center"><?php echo $labu->pemeriksaan;?></td>
			</tr>
		<?php endforeach; ?>
	</tbody>
</table>
<br><br><br><br><br><br>
<!-- <table style="width: 100%; text-align: center;">
	<tr>
		<td style="width: 50%;"></td>
		<td style="width: 50%;">
			Yogyakarta, <?php echo (!empty($detailWo->tanggalPermintaan) ? $detailWo->tanggalPermintaan : str_repeat('&nbsp;', 70));?><br>
			Dokter yang mengajukan permintaan<br><br><br><br><br><br><br>
			( <?php echo (!empty($detailWo->namaPeminta) ? $detailWo->namaPeminta : str_repeat('&nbsp;', 70)); ?> )
		</td>
	</tr>
</table> -->


<?php

$content = ob_get_contents();
ob_end_clean();
$pdf->writeHTMLCell(0, 0, '', '', $content, 0, 1, 0, true, '', true);
$pdf->Output('SURAT PERMINTAAN KOMPONEN DARAH.pdf', 'I');
?>