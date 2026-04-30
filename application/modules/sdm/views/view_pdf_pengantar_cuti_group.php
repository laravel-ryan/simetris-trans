<?php
$pdf = new Pdf_no_header(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set pdf protection
$pdf->SetProtection(array('modify', 'copy', 'annot-forms', 'fill-forms', 'extract', 'assemble'), '', null, 0, null);

// set document information
//$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor(APP_NAME);
$pdf->SetTitle('PENGANTAR CUTI');
$pdf->SetSubject('PENGANTAR CUTI');
$pdf->SetKeywords('cuti, pengantar cuti');

// set default header data
$pdf->SetHeaderData('', 0, "", "");

// set header and footer fonts
$pdf->setHeaderFont(Array('helvetica', 'I', 8));
$pdf->setFooterFont(Array('helvetica', 'I', 8));

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins
//$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetMargins(10, 6, 10);
$pdf->SetHeaderMargin(8);
$pdf->SetFooterMargin(8);

// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, 10);

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// set some language-dependent strings (optional)
if (@file_exists(dirname(__FILE__) . '/lang/eng.php')) {
	require_once(dirname(__FILE__) . '/lang/eng.php');
	$pdf->setLanguageArray($l);
}

$pdf->SetFont('helvetica', '', 10);

$dataRs = dataRs();

$tmpHlmPengantarPrev = 0;
$arrTmpHlmPengantar = array();

for($iDataPerJenisCuti = 0; $iDataPerJenisCuti < count($data); $iDataPerJenisCuti++):

$namaJenisCuti = $data[$iDataPerJenisCuti][0]->NAMA_JENIS_CUTI;
$noSurat = $data[$iDataPerJenisCuti][0]->NO_SURAT;

// halaman daftar nama pegawai pemohon cuti
ob_start();
$pdf->AddPage('P', 'F4');

?>

<style>
	.table {
        width: 100%;
    }
    .table thead td,
	.table thead th {
        text-align: center;
        vertical-align: middle;
    }
    .table td, .table th {
        text-align: center;
        vertical-align: middle;
    }
    .table td.td-align-left {
        text-align: left;
        vertical-align: middle;
    }
    .table td.td-align-right {
        text-align: right;
        vertical-align: middle;
    }
	table.table-bordered td,
	table.table-bordered th
	{
		border: 1px solid #333333;
	}
	table.table-list .no {
		width: 30px;
	}
	table.table-list .nama {
		width: 200px;
	}
	table.table-list .nip {
		width: 135px;
	}
	table.table-list .tanggalCuti {
		width: 160px;
	}
	table.table-list .keterangan {
		width: 160px;
	}
</style>
<!--DATA NOMOR LAMPIRAN-->
Lampiran Surat
<br>
<table class="custom-head">
	<tbody>
		<tr>
			<td class="td-align-left" style="width: 80px;">Nomor</td>
			<td class="td-align-left" style="width: 470px;">: <?php echo $noSurat; ?></td>
		</tr>
		<tr>
			<td class="td-align-left">Tanggal</td>
			<td class="td-align-left">: <?php echo $tanggalKirim; ?></td>
		</tr>
		<tr>
			<td class="td-align-left">Hal</td>
			<td class="td-align-left">: Permohonan <?php echo $namaJenisCuti; ?> bulan <?php echo $bulanTahunKirimTeks; ?></td>
		</tr>
	</tbody>
</table>
<br>
<br>
Daftar nama PNS di lingkungan <?php echo $dataRs['namaRs']; ?> pemohon <?php echo $namaJenisCuti; ?> bulan <?php echo $bulanTahunKirimTeks; ?>:
<br>
<br>

<!--DATA LIST NAMA PEGAWAI-->
<table class="table table-bordered table-list">
	<thead>
		<tr>
			<th class="no td-align-right">No.</th>
			<th class="nama td-align-center">Nama</th>
			<th class="nip td-align-center">NIP</th>
			<th class="tanggalCuti td-align-center">Tanggal Cuti</th>
			<th class="keterangan td-align-center">Keterangan</th>
		</tr>
	</thead>
	<tbody>
		<?php
		foreach ($data[$iDataPerJenisCuti] as $key => $rowDetail) {
				# code...
			echo '<tr>';
			echo '<td class="td-align-right no">' . ($key + 1) . '</td>';
			echo '<td class="td-align-left nama">' . $rowDetail->NAMA_PEGAWAI . '</td>';
			echo '<td class="td-align-center nip">' . $rowDetail->NIP . '</td>';
			echo '<td class="td-align-center tanggalCuti">' . $rowDetail->TANGGAL_MULAI . ' - ' . $rowDetail->TANGGAL_SELESAI . '</td>';
			echo '<td class="td-align-left keterangan">' . $rowDetail->KETERANGAN . '</td>';
			echo '</tr>';
		}
		?>
	</tbody>
</table>
<?php
$contentListNama = ob_get_clean();
$pdf->writeHTML($contentListNama, true, false, false, false, '');

// halaman surat pengantar
ob_start();
// add a page
$pdf->AddPage('P', 'F4');

// perhitungan jumlah lembar lampiran
$getCurrentPage = $pdf->getPage();
$arrTmpHlmPengantar[] = $getCurrentPage;
if($iDataPerJenisCuti > 0) {
	$tmpHlmPengantarPrev = $arrTmpHlmPengantar[$iDataPerJenisCuti-1];
}

$jumlahLampiranPerJenisCuti = ($getCurrentPage - $tmpHlmPengantarPrev) - 1 ;


?>
<style>
    .table {
        width: 100%;
    }
    table.custom-head td {
        border: 1px solid #333333;
    }

    .table thead td,
	.table thead th {
        text-align: center;
        vertical-align: middle;
    }
    .table td {
        text-align: center;
        vertical-align: middle;
    }
    .table td.td-align-left {
        text-align: left;
        vertical-align: middle;
    }
    .table td.td-align-right {
        text-align: right;
        vertical-align: middle;
    }
	table.table-bordered td,
	table.table-bordered th
	{
		border: 1px solid #333333;
	}
	.text-small {
		font-size: 11px;
	}
	.text-large {
		font-size: 16px;
	}
</style>

<!-- <table class="table custom-head table-border-bottom" align="center">
    <thead>
        <tr>
            <th colspan="3" align="left"></th>
        </tr>
        <tr>
            <th rowspan="6" style="width: 120px;">
			<?php 
				$logoKiri = FCPATH . '/assets/img/' . APP_LOGO2;
				//echo '<img src="' . $logoKiri . '" style="width: 90px;">';
			?>
            </th>
            <th align="center"  class="text-large" style="width: 433px;"><b>KEMENTERIAN KESEHATAN REPUBLIK INDONESIA</b></th>
            <th rowspan="6" style="width: 120px;">
			<?php 
				$logoKanan = FCPATH . '/assets/img/' . LOGO_RS;
				//echo '<img src="' . $logoKanan . '" style="width: 90px;">';
			?>			
            </th>
        </tr>
        <tr>
            <th align="center" class="text-large"><b>DIREKTORAT JENDERAL PELAYANAN KESEHATAN</b></th>
        </tr>
        <tr>
            <th align="center" class="text-large"><b><?php //echo strtoupper($dataRs['namaRs']); ?></b></th>
        </tr>
        <tr>
            <th align="center" class="text-small"><?php //echo $dataRs['alamat']; ?></th>
        </tr>
        <tr>
            <th align="center" class="text-small"><?php //echo $dataRs['kontak']; ?></th>
        </tr>
        <tr>
            <th align="center" class="text-small"><?php //echo 'Laman: ' . $dataRs['laman'] . ' Pos-el (Email): ' . $dataRs['email']; ?></th>
        </tr>
    </thead>
    <tbody>
    </tbody>
</table> -->
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<?php

?>

<br>
<br>
<!--DATA SURAT-->
<table>
	<tbody>
		<tr>
			<td class="td-align-left" style="width: 80px;">Nomor</td>
			<td class="td-align-left" style="width: 470px;">: <?php echo $noSurat; ?></td>
		</tr>
		<tr>
			<td class="td-align-left">Lampiran</td>
			<td class="td-align-left">: <?php echo $jumlahLampiranPerJenisCuti . ' Lembar'; ?></td>
		</tr>
		<tr>
			<td class="td-align-left">Hal</td>
			<td class="td-align-left">: Permohonan <?php echo $namaJenisCuti; ?> PNS</td>
		</tr>
	</tbody>
</table>
<br>
<br>
Yth. Sekretaris Direktorat Jenderal Pelayanan Kesehatan<br>
Kementerian Kesehatan RI<br>
Melalui Sekretaris Direktorat Jenderal Pelayanan Kesehatan<br>
di Jakarta
<br>
<br>
<br>
<p>Sehubungan dengan permohonan <?php echo $namaJenisCuti; ?> Pengawai Negeri Sipil (PNS) di lingkungan <?php echo $dataRs['namaRs']; ?> yang diajukan pada bulan <?php echo $bulanTahunKirimTeks; ?>, 
maka bersama ini kami teruskan permohonan yang bersangkutan untuk dapat diproses <?php echo $namaJenisCuti; ?> sesuai ketentuan peraturan yang berlaku.</p>
<p>Demikian kami sampaikan, atas perhatian dan kerja sama yang baik, kami ucapkan terima kasih.
<br>
<br>

<!--DATA DIREKTUR-->
<table class="table" style="padding-top: 48px;">
	<tbody>
		<tr>
			<td class="td-align-right">a.n</td>
			<td class="td-align-left">
				Direktur Utama
				<br>
				<?php echo $jabatanDirSdm; ?>
				<?php echo str_repeat('<br>', 7); ?>
				<?php echo $namaDirSdm; ?>
				<br>
				NIP. <?php echo $nipDirSdm; ?>
			</td>
		</tr>
	</tbody>
</table>
<br>
<br>
<br>
<br>
<br>
<br>
<p>Tembusan :</p>
<ol>
	<li>Sekretaris Jenderal di Jakarta (sebagai laporan);</li>
	<li>Direktur Jenderal Pelayanan Kesehatan;</li>
	<li>Kepala Biro Kepegawaian.</li>
</ol>

<?php
$content = ob_get_clean();
$pdf->writeHTML($content, true, false, false, false, '');

endfor; // end of for($iDataPerJenisCuti = 0; $iDataPerJenisCuti < count($data); $iDataPerJenisCuti++)

$currentTime = date("d-m-Y_H-i-s");
//Close and output PDF document
$pdf->Output('surat_pengantar_cuti_' . $currentTime, 'I');