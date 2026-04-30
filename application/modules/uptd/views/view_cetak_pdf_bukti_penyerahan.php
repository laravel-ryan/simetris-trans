<?php

class MYPDF extends PDF {

	private $param;

	function __construct($param = array()) {
		parent::__construct();
		$this->setHeaderFont(Array('times', '', 8));
		$this->setFooterFont(Array('times', 'I', 8));
		$this->SetHeaderMargin(3);
		$this->SetMargins(10, 40, 10);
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
		$this->MultiCell(120, 30, '<h3>KEMENTERIAN KESEHATAN REPUBLIK INDONESIA</h3>', 0, 'C', 0, 1, 50, 10, true, 0, true, true, 0, '', false);
		$this->MultiCell(120, 30, 'DIREKTORAT JENDERAL PELAYANAN KESEHATAN', 0, 'C', 0, 1, 50, 15, true, 0, true, true, 0, '', false);
		$this->MultiCell(120, 30, strtoupper(isset($this->param['rs']->NAMA_RS) ? $this->param['rs']->NAMA_RS : 'Nama RS') . ' ' . strtoupper(isset($this->param['rs']->NAMA_KOTA) ? $this->param['rs']->NAMA_KOTA : 'Nama Kota'), 0, 'C', 0, 1, 50, 20, true, 0, true, true, 0, '', false);
		$this->MultiCell(40, 30, '<img src="' . base_url('/assets/img/'.APP_LOGO) . '" height="70" width="70" >', 0, 'L', 0, 1, 180, 10, true, 0, true, true, 0, 'B', false);
		$this->SetFont('times', '', 8);
		$this->MultiCell(200, 30, $info, 0, 'C', 0, 1, '', 25, true, 0, true, true, 0, '', false);
		$this->Line(10, 35, 200, 35, array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => ''));
	}

	public function Footer() {
	}

}

$this->load->model("pelayanan_penunjang/reg_penunjang_model");

$pdf = new MYPDF(array('rs' => $rs));
$pdf->SetAuthor(APP_NAME);
$pdf->SetTitle('BUKTI PENYERAHAN DARAH');
$pdf->SetSubject('BUKTI PENYERAHAN DARAH');
$pdf->SetKeywords('laporan, pdf');
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
$pdf->AddPage('P', 'A4');
$pdf->SetFont('times', '', 11);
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
</style>

<h4>BUKTI PENYERAHAN DARAH</h4>
<table style="width: 100%;">
	<tr>
		<td style="width: 150px;">No.Distribusi</td>
		<td style="width: 20px;">:</td>
		<td class="text-bold" style="width: 530px;"><?php echo $data->NO_DISTRIBUSI; ?></td>
	</tr>
</table>

<br>
<P>DISERAHKAN PADA TANGGAL <?php echo $data->TGL_DISTRIBUSI; ?> JAM <?php echo $data->JAM_DISTRIBUSI; ?><br>KEPADA <?php echo $data->PENGAMBIL; ?></P>
<table style="width: 100%;">
	<tr>
		<td style="width: 150px;">Dokter yang menerima</td>
		<td style="width: 20px;">:</td>
		<td style="width: 530px;"><?php echo $data->NAMA_DOKTER; ?></td>
	</tr>
	<tr>
		<td>Rumah Sakit</td>
		<td>:</td>
		<td><?php echo $rs->NAMA_RS; ?></td>
	</tr>
	<tr>
		<td>Bagian & Kelas</td>
		<td>:</td>
		<td><?php echo $data->RUANG." ".$data->KELAS; ?></td>
	</tr>
	<tr>
		<td>Tanggal Permintaan</td>
		<td>:</td>
		<td><?php echo $data->TGL_WO; ?></td>
	</tr>
	<tr>
		<td>No. Work Order</td>
		<td>:</td>
		<td><?php echo $data->NOMOR_WO; ?></td>
	</tr>
</table>

<P>Untuk Pasien :</P>
<table style="width: 100%;">
	<tr>
		<td style="width: 150px;">Nama</td>
		<td style="width: 20px;">:</td>
		<td style="width: 530px;"><?php echo $data->NAMA; ?></td>
	</tr>
	<tr>
		<td>CM. No</td>
		<td>:</td>
		<td><?php echo $data->NORM; ?></td>
	</tr>
	<tr>
		<td>Darah yang diminta</td>
		<td>:</td>
		<td><?php echo $data->GOLDAR_NAMA." ".($data->RHESUS == 1 ? "POSITIF" : "NEGATIF"); ?></td>
	</tr>
</table>

<P>Yang diberikan :</P>
<table style="width: 100%;" border="0">
	<tr>
		<td class="text-bold" style="width: 250px;" colspan="2">No. Kantong : </td>
		<td class="text-bold" style="width: 230px;">Komponen : </td>
		<td class="text-bold" style="width: 230px;">Yang harus dibayar : </td>
	</tr>
	<?php 
	$i = 0;
	$totalHarga = 0;
	foreach($dataKomponDarahs as $dataKomponDarah)
	{
		$i++;
		$hargaKomponen = $this->reg_penunjang_model->getTarifProduk($dataKomponDarah->KODE_PRODUK,$dataKomponDarah->IS_WNA,0,$dataKomponDarah->KODE_KELAS,$dataKomponDarah->TGL_PELAYANAN);
		$totalHarga += $hargaKomponen;
	?>
		<tr>
			<td class="text-right" style="width: 20px;"><?php echo $i; ?>.</td>
			<td style="width: 230px;"><?php echo $dataKomponDarah->NO_KANTONG; ?></td>
			<td style="width: 230px;"><?php echo $dataKomponDarah->JENIS_DARAH; ?></td>
			<td style="width: 150px;"><div style="text-align: right;"><?php echo "Rp ".number_format($hargaKomponen,0,',','.'); ?></div></td>
		</tr>
	<?php } ?>.
		<tr>
			<td class="text-right" colspan="3" style="border-top:1px solid #000000;"><strong>TOTAL</strong></td>
			<td style="width: 150px;" style="border-top:1px solid #000000;"><div style="text-align: right;"><?php echo "Rp ".number_format($totalHarga,0,',','.'); ?></div></td>
		</tr>
</table>

<br><br><br><br>
<table style="width: 100%; text-align: center;">
	<tr>
		<td style="width: 50%;">
			<p>Yang menerima, <br><br><br></p>
			<p>( <?php echo (!empty($data->PENGAMBIL) ? $data->PENGAMBIL : str_repeat('&nbsp;', 70)); ?> )</p>
		</td>
		<td style="width: 50%;">
			<p>Yang menyerahkan, <br><br><br></p>
			<p>( <?php echo (!empty($user->MPG_NAMA) ? $user->MPG_NAMA : str_repeat('&nbsp;', 70)); ?> )</p>
		</td>
	</tr>
</table>

<br><br><br>
<table style="width: 100%;">
	<tr>
		<td class="text-right" style="width: 20px;">*</td>
		<td class="text-italic" style="width: 680px;">Darah dikembalikan sebelum 2 jam sejak diterima<br>diakrenakan biaya cross test</td>
	</tr>
	<tr>
		<td class="text-right">*</td>
		<td class="text-italic">Darah dikembalikan setelah 2 jam sejak diterima<br>diakrenakan biaya pengolahan darah<br>Harap maklum</td>
	</tr>
</table>

<?php
$content = ob_get_contents();
ob_end_clean();
$pdf->writeHTMLCell(0, 0, '', '', $content, 0, 1, 0, true, '', true);
$pdf->Output('BUKTI PENYERAHAN DARAH.pdf', 'I');
?>