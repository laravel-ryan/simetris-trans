<?php

ob_start();

class MYPDF extends PDF {

	private $param;

	function __construct($param = array()) {
		parent::__construct();
		$this->param = $param;

	}

	public function Header() {
	}

	public function Footer() {
	}

}

$pdf = new MYPDF(array('rs' => $rs, 'header' => $header));
$pdf->SetAuthor('');
$pdf->SetTitle('Kewenangan Kompetensi Pegawai');
$pdf->SetSubject('Kewenangan Kompetensi Pegawai');
$pdf->SetKeywords('Kewenangan Kompetensi Pegawai');

$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
$pdf->AddPage('L', 'A4');

?>
<style>
 	table {
 		border-collapse: collapse;
 	}
	.table {
		border: 1px solid #000000;
	}
	.table td {
		height: 15px;
		text-align: left;
	}
	.right-line {
		border-right: 1px solid #000000;
	}
	.checklist th {
		text-align: center;
		font-size: 9px;
	}
	.monitoring th, td {
		text-align: center;
		font-size: 8px;
	}
	.vital-sign td {
		width: 30;
	}
</style>

<h5 style="text-align: center">DAFTAR KEWENANGAN KLINIS JABATAN FUNGSIONAL <?php echo strtoupper($data[0]['JENIS_KETENAGAKERJAAN']);?></h5>
<br>&nbsp;<br>&nbsp;<br>
<table border="1" class="checklist">
	<tr>
		<th rowspan="2" style="width: 3%;"><b>NO</b></th>
		<th rowspan="2" style="width: 57%"><b>RINCIAN KEWENANGAN KLINIS</b></th>
		<th colspan="2" style="width: 10%"><b>AHLI PERTAMA</b></th>
		<th colspan="2" style="width: 10%"><b>AHLI MUDA</b></th>
		<th colspan="2" style="width: 10%"><b>AHLI MADYA</b></th>
		<th colspan="2" style="width: 10%"><b>AHLI UTAMA</b></th>
	</tr>
	<tr>
		<th><b>M</b></th>
		<th><b>DS</b></th>
		<th><b>M</b></th>
		<th><b>DS</b></th>
		<th><b>M</b></th>
		<th><b>DS</b></th>
		<th><b>M</b></th>
		<th><b>DS</b></th>
	</tr>
	<?php
		$kompetensi = '';
		$level = '';
		$kewenangan = 0;
		$counter1 = 0;
		$counter2 = 0;
		$counter3 = 0;
		$numbKompetensi = '';
		$indent = '';

		for ($i=0; $i<count($data); $i++) {
			if ($kompetensi !== $data[$i]['KODE_KOMPETENSI'] && ($data[$i]['IS_KEW'] ||  $data[$i]['IS_KEW_CHILD'])) {
				if ($data[$i]['KODE_JENIS'] == '1') {
					$counter1++;
					$counter2 = 0;
					$numbKompetensi = '';
					$nomor = $counter1;
				} else if ($data[$i]['KODE_JENIS'] == '2'){
					$counter2++;
					$counter3 = 0;
					$indent = '&nbsp;&nbsp;&nbsp;&nbsp;';
					$numbKompetensi = $counter2 . '. ';
					$nomor = '';
				} else {
					$counter3++;
					$indent = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
					$numbKompetensi = '&nbsp;&nbsp;&nbsp;&nbsp;' . $counter2 . '.' . $counter3 . '. ';
					$nomor = '';
				}
				$kompetensi = $data[$i]['KODE_KOMPETENSI'];
				$level = $data[$i]['KODE_JENIS'];
				$kewenangan = 0;

				echo '<tr>';
				echo '<td><b>' . $nomor . '</b></td>';
				echo '<td style="text-align: left"><b>'. $numbKompetensi . $data[$i]['NAMA_KOMPETENSI'] . '</b></td>';
				echo '<td></td>';
				echo '<td></td>';
				echo '<td></td>';
				echo '<td></td>';
				echo '<td></td>';
				echo '<td></td>';
				echo '<td></td>';
				echo '<td></td>';
				echo '</tr>';
			}

			if ($data[$i]['KODE_KEWENANGAN'] !== NULL) {
				$kewenangan++;

				echo '<tr>';
				echo '<td></td>';
				if ($data[$i]['KETERANGAN'] !== '-' && $data[$i]['KETERANGAN'] !== NULL) {
					echo '<td style="text-align: left">'. $indent . $kewenangan . '. ' . $data[$i]['NAMA_KEWENANGAN'] . '<br>&nbsp;&nbsp;&nbsp;&nbsp;' . str_replace(">", ">&nbsp;&nbsp;&nbsp;", nl2br($data[$i]['KETERANGAN'])) . '</td>';
				} else {
					echo '<td style="text-align: left">'. $indent . $kewenangan . '. ' . $data[$i]['NAMA_KEWENANGAN'] . '</td>';
				}
				echo '<td></td>';
				echo '<td></td>';
				echo '<td></td>';
				echo '<td></td>';
				echo '<td></td>';
				echo '<td></td>';
				echo '<td></td>';
				echo '<td></td>';
				echo '</tr>';
			}
		}
	?>
</table>
<?php
$content = ob_get_contents();
ob_end_clean();
$pdf->writeHTMLCell(0, 0, '', '', $content, 0, 1, 0, true, '', true);
$pdf->Output('pengelolaan_transfusi_darah.pdf', 'I');
?>
