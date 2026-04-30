<?php
$pdf = new Pdf_no_header(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set pdf protection
//$pdf->SetProtection(array('modify', 'copy', 'annot-forms', 'fill-forms', 'extract', 'assemble'), '', null, 0, null);

// set document information
//$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor(APP_NAME);
$pdf->SetTitle('PERMINTAAN CUTI BERSAMA');
$pdf->SetSubject('CETAKAN');
$pdf->SetKeywords(' laporan, pdf');

// set default header data
$pdf->SetHeaderData('', 0, "", "");

// set header and footer fonts
$pdf->setHeaderFont(Array('helvetica', 'I', 8));
$pdf->setFooterFont(Array('helvetica', 'I', 8));

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins
//$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetMargins(3, 0.1, 3);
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
    table.custom-head td{
        border: 1px solid #333333;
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
	table.table-bordered td {
		border: 1px solid #333333;
	}
</style>

<table class="table custom-head" align="center">
    <thead>
        <tr>
            <th colspan="15" align="left"><b></b></th>
        </tr>
        <tr>
            <th colspan="15" align="center"><b>PERATURAN BADAN KEPEGAWAIAN NEGARA</b></th>
        </tr>
        <tr>
            <th colspan="15" align="center"><b>REPUBLIK INDONESIA</b></th>
        </tr>
        <tr>
            <th colspan="15" align="center"><b>NOMOR : 24 TAHUN 2017</b></th>
        </tr>
        <tr>
            <th colspan="15" align="center"><b>TENTANG TATA CARA PEMBERIAN CUTI PEGAWAI NEGERI SIPIL</b></th>
        </tr>
        <tr>
            <th colspan="15" rowsalign="center"></th>
        </tr>
        <tr>
            <th colspan="7" align="right"></th>
            <th colspan="8" align="left"><?php echo $dataRs['kota'] . ', ' . $data['TANGGAL_PENGAJUAN'] ?></th>
        </tr>
        <tr>
            <th colspan="8" align="right"></th>
            <th colspan="7" align="left">Kepada: </th>
        </tr>
        <tr>
            <th colspan="9" align="right"></th>
            <th colspan="6" align="left">Yth. Direktur SDM dan Pendidikan</th>
        </tr>
        <tr>
            <th colspan="9" align="right"></th>
            <th colspan="6" align="left"><?php echo $dataRs['namaRs'] ?></th>
        </tr>
        <tr>
            <th colspan="9" align="right"></th>
            <th colspan="6" align="left">Melalui: Kepala <?php echo $namaUnit; ?></th>
        </tr>
        <tr>
            <th colspan="9" align="right"></th>
            <th colspan="6" align="left"><?php echo $dataRs['kota']; ?></th>
        </tr>
        <tr>
            <th colspan="15">&nbsp;</th>
        </tr>
    </thead>
    <tbody>
    </tbody>
</table>

<?php
$tanggalMulai = $data['TANGGAL_MULAI'];
$tanggalSelesai = $data['TANGGAL_SELESAI'];
$tahunCuti = $data['TAHUN_CUTI'];
$jumlahAmbilCuti = $data['JUMLAH_AMBIL_CUTI'];

?>
<!--DATA PEGAWAI-->
<div style="text-align: center">
	<b>FORMULIR PERMINTAAN DAN PEMBERIAN CUTI</b>
</div>
<table class="table table-bordered">
	<tbody>
		<tr>
			<td colspan="4" class="td-align-left"><strong>I. DATA PEGAWAI</strong></td>
		</tr>
		<tr>
			<td class="td-align-left" style="width: 80px;">Nama</td>
			<td class="td-align-left" style="width: 423px;"><?php echo $data['NAMA_PEGAWAI']; ?></td>
			<td class="td-align-left" style="width: 80px;">NIP</td>
			<td class="td-align-left" style="width: 140px"><?php echo $data['NIP']; ?></td>
		</tr>
		<tr>
			<td class="td-align-left">Jabatan</td>
			<td class="td-align-left"><?php echo $data['NAMA_JABATAN']; ?></td>
			<td class="td-align-left">Masa Kerja</td>
			<td class="td-align-left"><?php echo $data['MASA_KERJA_NIP']; ?></td>
		</tr>
		<tr>
			<td class="td-align-left">Unit Kerja</td>
			<td colspan="3" class="td-align-left"><?php echo $data['NAMA_UNIT']; ?></td>
		</tr>
	</tbody>
</table>
<div></div>
<!--DATA JENIS CUTI-->
<table class="table table-bordered">
	<tbody>
		<tr>
			<td colspan="4" class="td-align-left"><strong>II. JENIS CUTI YANG DIAMBIL**</strong></td>
		</tr>
		<?php
		$labelCuti = '';
		if ($refJenisCuti->num_rows() > 0) {
			$row = $refJenisCuti->result_array();
			$dataCounter = 0;
			$labelCuti = $row[$dataCounter]['LABEL_CUTI'];
			
			echo '<tr>';
			echo '<td class="">' . $row[$dataCounter]['LABEL_CUTI'] . '</td>';
			$kodeCuti = !empty($row[$dataCounter]['RSA_KODE']) ? $row[$dataCounter]['RSA_KODE'] : '';
			$elmCentangCol = '';
			
			$elmCentangCol = '<img src="' . FCPATH .'/assets/img/checkmark.png" height="12" width="12">';
			echo '<td colspan="3" style="text-align: center;">' . $elmCentangCol . '</td>';
			echo '</tr>';
		}
		?>
	</tbody>
</table>
<br>
<br>
<!--DATA ALASAN CUTI-->
<table class="table table-bordered">
	<tbody>
		<tr>
			<td class="td-align-left"><strong>III. ALASAN CUTI</strong></td>
		</tr>
		<tr>
			<td class="td-align-left">
				<?php echo $data['KETERANGAN']; ?>
			</td>
		</tr>
	</tbody>
</table>
<br>
<br>
<!--DATA DURASI CUTI-->
<table class="table table-bordered">
	<tbody>
		<tr>
			<td colspan="6" class="td-align-left"><strong>IV. LAMANYA CUTI</strong></td>
		</tr>
		<tr>
			<td class="td-align-left">Selama</td>
			<td class="td-align-left"><?php echo $jumlahAmbilCuti; ?> hari</td>
			<td class="td-align-left">Mulai tanggal</td>
			<td class="td-align-left"><?php echo $tanggalMulai; ?></td>
			<td class="td-align-center">s.d</td>
			<td class="td-align-left"><?php echo $tanggalSelesai; ?></td>
		</tr>
	</tbody>
</table>
<br>
<br>
<!--DATA CATATAN CUTI-->
<table class="table table-bordered">
	<tbody>
		<tr>
			<td colspan="3" class="td-align-left"><strong>V. CATATAN CUTI***</strong></td>
		</tr>
		<tr>
			<td colspan="3" class="td-align-left"><?php echo $labelCuti; ?></td>
		</tr>
		<tr>
			<td class="td-align-left">Tahun</td>
			<td class="td-align-left">Sisa</td>
			<td class="td-align-left">Keterangan</td>
		</tr>
		<tr>
			<td class="td-align-left">N</td>
			<td class="td-align-left"><?php echo $data['SISA_CUTI_N']; ?></td>
			<td class="td-align-left"></td>
		</tr>
	</tbody>
</table>
<br>
<br>
<!--DATA ALAMAT CUTI-->
<table class="table table-bordered">
	<tbody>
		<tr>
			<td colspan="3" class="td-align-left"><strong>VI. ALAMAT SELAMA MENJALANKAN CUTI</strong></td>
		</tr>
		<tr>
			<td class="td-align-left" style="width: 362px;">
				<?php echo $data['ALAMAT_CUTI']; ?>
			</td>
			<td class="td-align-left" style="width: 80px;">TELP</td>
			<td class="td-align-left" style="width: 281px;">
				<?php echo $data['NO_HP']; ?>
			</td>
		</tr>
		<tr>
			<td></td>
			<td colspan="2">
				Hormat Saya,
				<br>
				<br>
				<br>
				<br>
				<br>
				<u><?php echo $data['NAMA_PEGAWAI']; ?></u>
				<br>
				<?php echo $data['NIP']; ?>
			</td>
		</tr>
	</tbody>
</table>
<br>
<br>
<table class="table table-bordered">
	<tbody>
		<tr>
			<td colspan="4" class="td-align-left"><strong>VII. PERTIMBANGAN ATASAN LANGSUNG**</strong></td>
		</tr>
		<tr>
			<td class="td-align-left">DISETUJUI</td>
			<td class="td-align-left">PERUBAHAN****</td>
			<td class="td-align-left">DITANGGUHKAN****</td>
			<td class="td-align-left">TIDAK DISETUJUI****</td>
		</tr>
		<tr>
			<td class="td-align-left"></td>
			<td class="td-align-left"></td>
			<td class="td-align-left"></td>
			<td class="td-align-left"></td>
		</tr>
		<tr>
			<td></td>
			<td colspan="3">
				<?php echo $jabatanKaUnit; ?>
				<br>
				<br>
				<br>
				<br>
				<u><?php echo $namaKaUnit; ?></u>
				<br>
				<?php echo $nipKaUnit; ?>
			</td>
		</tr>
	</tbody>
</table>
<br>
<br>
<!--DATA DIREKTUR-->
<table class="table table-bordered">
	<tbody>
		<tr>
			<td colspan="4" class="td-align-left"><strong>VIII. KEPUTUSAN PEJABAT YANG BERWENANG MEMBERIKAN CUTI**</strong></td>
		</tr>
		<tr>
			<td class="td-align-left">DISETUJUI</td>
			<td class="td-align-left">PERUBAHAN****</td>
			<td class="td-align-left">DITANGGUHKAN****</td>
			<td class="td-align-left">TIDAK DISETUJUI****</td>
		</tr>
		<tr>
			<td class="td-align-left"></td>
			<td class="td-align-left"></td>
			<td class="td-align-left"></td>
			<td class="td-align-left"></td>
		</tr>                
		<tr>
			<td></td>
			<td colspan="3">
				<?php echo $jabatanDir; ?>
				<br>
				<br>
				<br>
				<br>
				<u><?php echo $namaDir; ?></u>
				<br>
				<?php echo $nipDir; ?>
			</td>
		</tr>
	</tbody>
</table>
<br>
<table style="width: 100%">
	<tr>
		<td colspan="2">Catatan</td>
	</tr>
	<tr>
		<td style="width: 50px;">N</td>
		<td style="width: 673px;">Cuti tahun berjalan</td>
	</tr>
	<tr>
		<td colspan="2"><b>Lama Cuti</b> dan <b>Sisa <?php $labelCuti; ?></b> dapat berubah menyesuaikan pengaturan shift pegawai yang bersangkutan</td>
	</tr>
</table>
<?php
$content = ob_get_clean();
$pdf->writeHTML($content, true, false, false, false, '');

if($generateQrCode) {

	$style = array();
	// $style = array(
	//     'border' => 0,
	//     'vpadding' => 'auto',
	//     'hpadding' => 'auto',
	//     'fgcolor' => array(0,0,0),
	//     'bgcolor' => false, //array(255,255,255)
	//     'module_width' => 1, // width of a single module in points
	//     'module_height' => 1 // height of a single module in points
	// );
	// $pdf->write2DBarcode(ESIGN_URL_DOC_PUBLIC . $tokenQrcode, 'QRCODE,M', 146, 163, 18, 18, $style, 'N');
	$pdf->write2DBarcode(ESIGN_URL_DOC_PUBLIC . $tokenQrcode, 'QRCODE,M', 183, 160, 21, 21, $style, 'N');
}

if($generateQrCode && !empty($tokenQrcodeAtasanLangsung)) {
	$style = array();
	// $style = array(
	//     'border' => 0,
	//     'vpadding' => 'auto',
	//     'hpadding' => 'auto',
	//     'fgcolor' => array(0,0,0),
	//     'bgcolor' => false, //array(255,255,255)
	//     'module_width' => 1, // width of a single module in points
	//     'module_height' => 1 // height of a single module in points
	// );
	// $pdf->write2DBarcode(ESIGN_URL_DOC_PUBLIC . $tokenQrcode, 'QRCODE,M', 146, 155, 17, 17, $style, 'N');
	$pdf->write2DBarcode(ESIGN_URL_DOC_PUBLIC . $tokenQrcodeAtasanLangsung, 'QRCODE,M', 183, 210, 21, 21, $style, 'N');
}

$currentTime = date("d-m-Y_H-i-s");
//Close and output PDF document
// $pdf->Output('lembar_permohonan_cuti_' . $currentTime, 'I');

// pdf destination: see /application/libraries/tcpdf/tcpdf.php function Output()
if(!empty($pdfDest)) {
	$dest = $pdfDest;
} else {
	$dest = 'I';
}

$pdf->Output($fullPathNamaFile, $dest);