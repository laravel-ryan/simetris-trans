<?php
class MYPDF extends Pdf_no_header {

	function __construct($param = array()) {
		parent::__construct();
		$this->setHeaderFont(Array('times', '', 8));
		$this->setFooterFont(Array('times', 'I', 8));
		$this->SetMargins(15, 35, 15);

		$this->setPageOrientation('P');
		$this->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
		$this->SetFooterMargin(PDF_MARGIN_FOOTER);
		$this->SetAutoPageBreak(true, 30);
		$this->param = $param;
	}

	public function Header() {
		if ($this->page == 1) {
			$this->writeHTMLCell(60, 30, 20, 10, '<img style="" src="'. FCPATH . '/assets/img/' . APP_LOGO2 . '" height="70">', 0, 0, false, true, 'C', true);
			$this->setFont(HEADER_FONT_UTAMA,'',14);
			$this->SetTextColor(3, 184, 164);
			$this->writeHTMLCell(250, 40, 105, 10, HEADER_NAMA_INSTITUSI, 0, 0, false, true, 'L', true);

			$this->setFont(HEADER_FONT_SEKUNDER_B, '', 12);
			$this->SetTextColor(87,103,101);
			$this->writeHTMLCell(250, 30, 105, 16, HEADER_UNIT_ORGANISASI, 0, 0, false, true, 'L', true);

			$this->SetFont(HEADER_FONT_SEKUNDER, '', 8);
			$this->SetXY(105, 22);
			$this->writeHTML('
	                <table style="width: 100%;">
	                    <tr>
	                        '. HEADER_LINE_ONE .'
	                    </tr>
	                    <tr>
	                        '. HEADER_LINE_TWO .'
	                    </tr>
	                    <tr>
	                        '. HEADER_LINE_THREE .'
	                    </tr>
	                </table>
	            ', true, false, false, false, 'L');
			$this->Line(10, 37, 200, 37, array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => ''));
		} else {
			$this->SetMargins(15, 20, 15);
		}
	}

	public function Footer() {
		$this->SetY(-35);
		$this->Ln(8);
		$this->Line(10, 270, 200, 270, array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => ''));
		$this->MultiCell(50, 10, ('Print Date/Time: ' . date('Y-m-d H:i:s')), 0, 'L', 0, 0, '', '', true, 0, false, true, 10, 'M');
		$this->MultiCell(130, 10, ('Page ' . $this->getAliasNumPage() . ' of ' . $this->getAliasNbPages()), 0, 'R', 0, 0, '', '', true, 0, false, true, 10, 'M');
	}
}

$pdf = new MYPDF(array('rs' => $rs));
$pdf->SetAuthor(APP_NAME);
$pdf->SetTitle('PACKING SLIP - ' . $detail_pengiriman['no_bol']);
$pdf->SetSubject('PACKING SLIP - ' . $detail_pengiriman['no_bol']);
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
$pdf->AddPage('P', 'A4');
$pdf->SetFont('times', '', 11);

ob_start();
?>

<style>
	.text-left {
		text-align: left;
	}
	.text-center {
		text-align: center;
	}
	.text-right {
		text-align: right;
	}
	.text-justify {
		text-align: justify;
	}
	.text-bold {
		font-weight: bold;
	}
	.text-italic {
		font-style: italic;
	}
	.title {
		text-align: center;
		font-weight: bold;
		vertical-align: middle;
	}
	.horizontal-border {
		border-top: 1px solid black;
		border-bottom: 1px solid black;
		border-collapse: collapse;
	}
	.bottom-border {
		border-bottom: 1px solid black;
		border-collapse: collapse;
	}
</style>

<br><br>
<table width="100%" border="0" cellpadding="3">
	<tr>
		<td><h3 class="text-center">SARDJITO HOSPITAL BLOOD ESTABLISHMENT</h3></td>
	</tr>


<br>
</table>
<table width="100%" border="0" cellpadding="3">
	<tr>
		<td><h3 class="text-center">Shipment Donor List</h3></td>
	</tr>
</table>
<br>
<table width="100%" border="0.3" cellpadding="5">
	<tbody>
		<tr>
			<td style="width: 20%;"><b>Shipment Date:</b></td>
			<td style="width: 80%;"><?php echo $detail_pengiriman['tgl_kirim'] ?></td>
		</tr>
		<tr>
			<td style="width: 20%;"><b>Shipped To:</b></td>
			<td style="width: 30%;">
				<b><?php echo $detail_pengiriman['kepada'] ?></b><br>
				<?php echo $detail_pengiriman['kepada_alamat'] ?>
			</td>
			<td style="width: 20%;"><b>Shipped From:</b></td>
			<td style="width: 30%;">
				<b>Sardjito Hospital Blood Establishment</b><br>
				Jl. Kesehatan No.1, Sinduadi, Mlati, Sleman, Daerah Istimewa Yogyakarta 55281
			</td>
		</tr>
		<tr>
			<td style="width: 30%;"><b>Bill of Landing:</b></td>
			<td style="width: 70%;"><?php echo $detail_pengiriman['no_bol'] ?></td>
		</tr>
		<tr>
			<td style="width: 30%;"><b>Earliest Collection Date:</b></td>
			<td style="width: 70%;"><?php echo $detail_pengiriman['tgl_aftap_pertama'] ?></td>
		</tr>
		<tr>
			<td style="width: 30%;"><b>Latest Collection Date:</b></td>
			<td style="width: 70%;"><?php echo $detail_pengiriman['tgl_aftap_terakhir'] ?></td>
		</tr>
		<tr>
			<td style="width: 30%;"><b>Total Liters in Box:</b></td>
			<td style="width: 70%;"><?php echo $detail_pengiriman['volume_liter'] ?></td>
		</tr>
	</tbody>
</table>


<br><br>
<table width="100%" border="0" cellpadding="3">
	<tr>
		<td><h3 class="text-center">Packing Summary</h3></td>
	</tr>
</table>
<br>
<table width="100%" cellpadding="5">
	<thead>
		<tr>
			<th style="width: 33%;" class="title horizontal-border">Box Barcode</th>
			<th style="width: 34%;" class="title horizontal-border">Total Components (Unit)</th>
			<th style="width: 33%;" class="title horizontal-border">Box Volume (mL)</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach ($list_distribusi as $distribusi) { ?>
			<tr class="text-center">
				<td style="width: 33%;" class="horizontal-border"><?php echo $distribusi['box_barcode'] ?></td>
				<td style="width: 34%;" class="horizontal-border"><?php echo $distribusi['jumlah_kantong'] ?></td>
				<td style="width: 33%;" class="horizontal-border"><?php echo $distribusi['volume'] ?></td>
			</tr>
		<?php } ?>
	</tbody>
</table>


<br><br>
<table width="100%" border="0" cellpadding="3">
	<tr>
		<td><h3 class="text-center">Donor List (Detailed)</h3></td>
	</tr>
</table>
<br>
<table width="100%" cellpadding="5">
	<thead>
		<tr style="vertical-align: middle;">
			<th style="width: 8%;" class="title horizontal-border">No.</th>
			<th style="width: 18%;" class="title horizontal-border">Box Barcode</th>
			<th style="width: 14%;" class="title horizontal-border">Bag No.</th>
			<th style="width: 14%;" class="title horizontal-border">Bag Barcode</th>
			<th style="width: 13%;" class="title horizontal-border">Blood Component</th>
			<th style="width: 15%;" class="title horizontal-border">Collection Date</th>
			<th style="width: 8%;" class="title horizontal-border">Blood Type</th>
			<th style="width: 10%;" class="title horizontal-border">Volume (mL)</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach ($list_kantong as $key => $kantong) { ?>
			<tr class="text-center">
				<td style="width: 8%;" class="horizontal-border"><?php echo ($key + 1) ?></td>
				<td style="width: 18%;" class="horizontal-border"><?php echo $kantong['box_barcode'] ?></td>
				<td style="width: 14%;" class="horizontal-border"><?php echo $kantong['no_kantong'] ?></td>
				<td style="width: 14%;" class="horizontal-border"><?php echo $kantong['no_barcode'] ?></td>
				<td style="width: 13%;" class="horizontal-border"><?php echo $kantong['jenis'] ?></td>
				<td style="width: 15%;" class="horizontal-border"><?php echo $kantong['tgl_aftap_singkat'] ?></td>
				<td style="width: 8%;" class="horizontal-border"><?php echo $kantong['goldar'] ?></td>
				<td style="width: 10%;" class="horizontal-border"><?php echo $kantong['volume'] ?></td>
			</tr>
		<?php } ?>
	</tbody>
</table>


<br><br>
<table width="100%" border="0" cellpadding="3">
	<tr>
		<td><h3 class="text-center">Totals</h3></td>
	</tr>
</table>
<br>
<table width="100%" cellpadding="5">
	<thead>
		<tr>
			<th style="width: 25%;" class="title horizontal-border">Number of Boxes</th>
			<th style="width: 25%;" class="title horizontal-border">Number of Units</th>
			<th style="width: 25%;" class="title horizontal-border">Total Volume (mL)</th>
			<th style="width: 25%;" class="title horizontal-border">Total Volume (L)</th>
		</tr>
	</thead>
	<tbody>
		<tr class="text-center">
			<td style="width: 25%;" class="horizontal-border"><?php echo $detail_pengiriman['jumlah_box_barcode'] ?></td>
			<td style="width: 25%;" class="horizontal-border"><?php echo $detail_pengiriman['jumlah_kantong'] ?></td>
			<td style="width: 25%;" class="horizontal-border"><?php echo $detail_pengiriman['volume'] ?></td>
			<td style="width: 25%;" class="horizontal-border"><?php echo $detail_pengiriman['volume_liter'] ?></td>
		</tr>
	</tbody>
</table>


<br><br>
<table width="100%" cellpadding="5">
	<tbody>
		<tr class="text-justify">
			<td style="width: 100%;">
				It is certified that all units in this shipment have been tested and found non-reactive for HCV RNA, HIV RNA, HBV DNA, HBsAg, and for antibodies to HIV and HCV in the FDA licensed tests listed above. In addition, all units have been tested negative in the serological test for syphilis (STS) listed above.<br>
				This testing was completed by Sardjito Hospital Blood Establishment, Kesehatan Street No.1 Sekip, Yogyakarta (BPOM GMP Certificate Number: PW-S.01.04.1.3.333.05.21-0019).
			</td>
		</tr>
	</tbody>
</table>


<br><br>
<table width="100%" cellpadding="5">
	<thead>
		<tr>
			<th style="width: 24%;" class="title">Authorized Signature:</th>
			<th style="width: 26%;" class="title bottom-border"></th>
			<th style="width: 9%;" class="title">Date:</th>
			<th style="width: 41%;" class="title bottom-border"></th>
		</tr>
	</thead>
</table>


<?php
$content = ob_get_contents();
ob_end_clean();
$pdf->writeHTMLCell(0, 0, '', '', $content, 0, 1, 0, true, '', true);
$pdf->Output('PACKING SLIP - ' . $detail_pengiriman['no_bol'] . '.pdf', 'I');
?>