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

// add a page
$pdf->AddPage('P', 'F4');

//$pdf->Write(0, 'Example of HTML tables', '', 0, 'L', true, 0, false, false, 0);

$pdf->SetFont('helvetica', '', 10);

$dataRs = dataRs();

ob_start();
?>
<style>
	table {
		/*margin-bottom: 100px;*/
	}
    .table {
        width: 100%;
    }
    table.custom-head td {
        border: 1px solid #333333;
    }
	table.table-border-bottom {
		border-bottom: 1.5px solid #333333;
	}
    .table thead td {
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
	table.table-bordered {
		border: 1px solid #333333;
	}
	table.table-bordered td
	,table.table-bordered th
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
$tanggalMulai = $data['TANGGAL_MULAI'];
$tanggalSelesai = $data['TANGGAL_SELESAI'];
$tahunCuti = $data['TAHUN_CUTI'];
$jumlahAmbilCuti = $data['JUMLAH_AMBIL_CUTI'];

?>

<br>
<br>
<!--DATA PEGAWAI-->
<table class="table">
	<tbody>
		<tr>
			<td class="td-align-left" style="width: 80px;">Nomor</td>
			<td class="td-align-left" style="width: 470px;">: <?php echo ''; ?></td>
			<td class="td-align-right" style="width: 123x;"><?php echo ltrim($data['TANGGAL_PENGAJUAN'], '0'); ?></td>
		</tr>
		<tr>
			<td class="td-align-left">Lampiran</td>
			<td colspan="2" class="td-align-left">: <?php echo ''; ?></td>
		</tr>
		<tr>
			<td class="td-align-left">Hal</td>
			<td colspan="2" class="td-align-left">: Permohonan Cuti PNS <br>&nbsp;&nbsp;a/n <?php echo$data['NAMA_PEGAWAI']; ?></td>
		</tr>
	</tbody>
</table>
<br>
<br>
<b>Yth. Kepala Biro Kepegawaian Kementerian Kesehatan RI<br>
Melalui Sekretaris Direktorat Jenderal Pelayanan Kesehatan</b>
<br>
<br>
di- Jakarta
<br>
<p>Berkenaan dengan permohonan cuti karena alasan penting oleh: </p>
<br>
<br>
<table class="table" style="line-height: 2">
	<tbody>
		<tr>
			<td rowspan="8" style="width: 40px;"></td>
			<td class="td-align-left" style="width: 120px;">Nama</td>
			<td class="td-align-left" style="width: 510px;">: <?php echo $data['NAMA_PEGAWAI']; ?></td>
		</tr>
		<tr>
			<td class="td-align-left">NIP</td>
			<td class="td-align-left">: <?php echo $data['NIP']; ?></td>
		</tr>
		<tr>
			<td class="td-align-left">Pangkat/Golongan</td>
			<td class="td-align-left">: <?php echo $data['PANGKAT'] . " " . $data['NAMA_GOLONGAN']; ?></td>
		</tr>
		<tr>
			<td class="td-align-left">Jabatan</td>
			<td class="td-align-left">: <?php echo $data['NAMA_JABATAN']; ?></td>
		</tr>
		<tr>
			<td class="td-align-left">Unit Kerja</td>
			<td class="td-align-left">: <?php echo $namaUnit; ?></td>
		</tr>
		<tr>
			<td class="td-align-left">Lama Cuti</td>
			<td class="td-align-left">: <?php echo $jumlahAmbilCuti; ?> hari</td>
		</tr>
		<tr>
			<td class="td-align-left">Alasan</td>
			<td class="td-align-left">: <?php echo $data['KETERANGAN']; ?></td>
		</tr>
		<tr>
			<td class="td-align-left">Tempat Cuti</td>
			<td class="td-align-left">: <?php echo $data['ALAMAT_CUTI']; ?></td>
		</tr>
	</tbody>
</table>
<br>
<br>
<p>Bersama ini kami teruskan permohonan yang bersangkutan untuk dapat diberikan cuti sesuai ketentuan peraturan perundang-undangan.</p>
<p>Demikian kami sampaikan, atas perhatian dan kerjasamanya kami ucapkan terima kasih.</p>

<!--DATA DIREKTUR-->
<table class="table" style="padding-top: 48px;">
	<tbody>
		<tr>
			<td></td>
			<td>
				<?php echo $jabatanDir; ?>
				<?php echo str_repeat('<br>', 7); ?>
				<?php echo $namaDir; ?>
				<br>
				<?php echo $nipDir; ?>
			</td>
		</tr>
	</tbody>
</table>
<br>
<?php
$content = ob_get_clean();
$pdf->writeHTML($content, true, false, false, false, '');

$currentTime = date("d-m-Y_H-i-s");
//Close and output PDF document
$pdf->Output('lembar_permohonan_cuti_' . $currentTime, 'I');