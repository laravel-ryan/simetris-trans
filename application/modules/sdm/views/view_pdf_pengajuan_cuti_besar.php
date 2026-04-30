<?php
$pdf = new Pdf_no_header(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set pdf protection
// $pdf->SetProtection(array('modify', 'copy', 'annot-forms', 'fill-forms', 'extract', 'assemble'), '', null, 0, null);

// set document information
//$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor(APP_NAME);
$pdf->SetTitle('PERMINTAAN CUTI');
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
$pdf->SetHeaderMargin(2);
$pdf->SetFooterMargin(4);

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


$dataRs = dataRs();

ob_start();
$pdf->SetFont('helvetica', '', 6);
?>
<style>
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
	table td.cell-bordered {
		border: 1px solid #333333;
	}
	table td.label-cuti-left {
		width: 150px;
	}
	table td.label-cuti-right {
		width: 211px;
	}
</style>

<table class="table custom-head" align="center">
	<thead>
		<tr>
			<th colspan="15" align="left"><b></b></th>
		</tr>
		<tr>
			<th colspan="8" align="right"></th>
			<th colspan="7" align="left">ANAK LAMPIRAN 1.b</th>
		</tr>
		<tr>
			<th colspan="8" align="right"></th>
			<th colspan="7" align="left">PERATURAN BADAN KEPEGAWAIAN NEGARA</th>
		</tr>
		<tr>
			<th colspan="8" align="right"></th>
			<th colspan="7" align="left">REPUBLIK INDONESIA</th>
		</tr>
		<tr>
			<th colspan="8" align="right"></th>
			<th colspan="7" align="left">NOMOR 24 TAHUN 2017</th>
		</tr>
		<tr>
			<th colspan="8" align="right"></th>
			<th colspan="7" align="left">TENTANG</th>
		</tr>
		<tr>
			<th colspan="8" align="right"></th>
			<th colspan="7" align="left">TATA CARA PEMBERIAN CUTI PEGAWAI NEGERI SIPIL</th>
		</tr>
	</thead>
</table>
<?php 
$pdf->SetFont('helvetica', '', 9.5);
?>
<table class="table custom-head" align="center">
	<thead>
		<tr>
			<th colspan="15" rowsalign="center">&nbsp;</th>
		</tr>
		<tr>
			<th colspan="8" align="right"></th>
			<th colspan="7" align="left"><?php echo $dataRs['kota'] . ', ' . $data['TANGGAL_PENGAJUAN'] ?></th>
		</tr>

		<?php
		$teksTujuan = '';
		$teksInstansiTujuan = '';
		$teksKotaTujuan = '';

		// if(in_array($data['KATEGORI_JAB_STRUK'], array(KATEGORI_JAB_STRUK_DIRUT, KATEGORI_JAB_STRUK_DIREKTUR))) {
		// 	$teksTujuan = "Sekretaris Jenderal Kementerian Kesehatan";
		// 	$teksInstansiTujuan = "Kementerian Kesehatan RI";

		// } else {
			$teksTujuan = "Kepala Biro Organisasi dan SDM";
			$teksInstansiTujuan = "Sekretariat Jendral Kementerian Kesehatan RI";
		// }

		?>
		<tr>
			<th colspan="8" align="right"></th>
			<th colspan="7" align="left">Kepada Yth. <?php echo $teksTujuan; ?></th>
		</tr>
		<tr>
			<th colspan="8" align="right"></th>
			<th colspan="7" align="left"><?php echo $teksInstansiTujuan; ?></th>
		</tr>
		<!-- <tr>
			<th colspan="8" align="right"></th>
			<th colspan="7" align="left">di <?php //echo $teksKotaTujuan; ?></th>
		</tr>  -->
		<tr>
			<th colspan="8" align="right"></th>
			<th colspan="7" align="left"></th>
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
$kodeJenisJabatanStruktural = $data['KODE_JENIS_JABATAN_STRUKTURAL'];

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
			<td class="td-align-left"><?php echo $data['NAMA_UNIT'] . ' ' . $dataRs['namaRs']; ?></td>
			<td class="td-align-left">Pangkat/Gol.</td>
			<td class="td-align-left"><?php echo $data['NAMA_GOLONGAN']; ?></td>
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
		if ($refJenisCuti->num_rows() > 0) {
			$row = $refJenisCuti->result_array();
			$jmlRefJenisCuti = $refJenisCuti->num_rows();
			$jmlRowBagi = floor($jmlRefJenisCuti / 2);
			$jmlRowSisaBagi = $jmlRefJenisCuti % 2;
			$jmlRowTampil = ($jmlRowBagi + $jmlRowSisaBagi);

			$dataCounter = 0;
			for ($i = 0; $i < $jmlRowTampil; $i++) {
				echo '<tr>';
				echo '<td class="td-align-left label-cuti-left">' . $row[$dataCounter]['LABEL_CUTI'] . '</td>';
				$kodeCuti = !empty($row[$dataCounter]['GROUP_RSA_KODE']) ? explode('|', $row[$dataCounter]['GROUP_RSA_KODE']) : array();
				$namaCuti = !empty($row[$dataCounter]['LABEL_CUTI']) ? $row[$dataCounter]['LABEL_CUTI'] : '';
				$elmCentangCol = '';
				if (in_array($data['KODE_CUTI'], $kodeCuti)) {
					$elmCentangCol = '<img src="' . FCPATH .'/assets/img/checkmark.png" height="12" width="12">';
				}
				echo '<td>' . $elmCentangCol . '</td>';

				// data kolom kanan
				$dataCounter++;
				$kodeCutiRight = !empty($row[$dataCounter]['GROUP_RSA_KODE']) ? explode('|', $row[$dataCounter]['GROUP_RSA_KODE']) : array();
				$namaCutiRight = !empty($row[$dataCounter]['LABEL_CUTI']) ? $row[$dataCounter]['LABEL_CUTI'] : '';
				echo '<td class="td-align-left label-cuti-right">' . (!empty($namaCutiRight) ? $namaCutiRight : '') . '</td>';
				$elmCentangColRight = '';
				if (in_array($data['KODE_CUTI'], $kodeCutiRight)) {
					$elmCentangColRight = '<img src="' . FCPATH .'/assets/img/checkmark.png" height="14" width="14">';
				}
				echo '<td>' . $elmCentangColRight . '</td>';
				echo '</tr>';
				$dataCounter++;
			}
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
			<td colspan="5" class="td-align-left"><strong>V. CATATAN CUTI***</strong></td>
		</tr>
		<tr>
			<td colspan="3" class="td-align-left">1. Cuti Tahunan</td>
			<td class="td-align-left">2. Cuti Besar</td>
			<td class="td-align-left"></td>
		</tr>
		<tr>
			<td class="td-align-left">Tahun</td>
			<td class="td-align-left">Sisa</td>
			<td class="td-align-left">Keterangan</td>
			<td class="td-align-left">3. Cuti Sakit</td>
			<td class="td-align-left"><?php echo !empty($jumlahCutiSakit)? $jumlahCutiSakit: ''; ?></td>
		</tr>
		<tr>
			<td class="td-align-left">N-2 (<?php echo $tahunCuti-2; ?>)</td>
			<td class="td-align-left"><?php echo $data['SISA_CUTI_N2']; ?></td>
			<td class="td-align-left"></td>
			<td class="td-align-left">4. Cuti Melahirkan</td>
			<td class="td-align-left"></td>
		</tr>
		<tr>
			<td class="td-align-left">N-1 (<?php echo $tahunCuti-1; ?>)</td>
			<td class="td-align-left"><?php echo $data['SISA_CUTI_N1']; ?></td>
			<td class="td-align-left"></td>
			<td class="td-align-left">5. Cuti Alasan Penting</td>
			<td class="td-align-left"><?php echo !empty($jumlahCutiAlasanPenting)? $jumlahCutiAlasanPenting: ''; ?></td>
		</tr>
		<tr>
			<td class="td-align-left">N (<?php echo $tahunCuti; ?>)</td>
			<td class="td-align-left"><?php echo $data['SISA_CUTI_N']; ?></td>
			<td class="td-align-left"></td>
			<td class="td-align-left">6. Cuti Di Luar Tanggungan Negara</td>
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
			<td class="td-align-left" rowspan="2" style="width: 362px;">
				<?php echo $data['ALAMAT_CUTI']; ?>
			</td>
			<td class="td-align-left" style="width: 80px;">TELP</td>
			<td class="td-align-left" style="width: 281px;">
				<?php echo $data['NO_HP']; ?>
			</td>
		</tr>
		<tr>
			<!-- <td></td> -->
			<td colspan="2">
				Hormat Saya,
				<br>
				<br>
				<br>
				<br>
				<br>
				<br>
				<?php echo $data['NAMA_PEGAWAI']; ?>
				<br>
				<?php echo $data['NIP']; ?>
			</td>
		</tr>
	</tbody>
</table>
<br>
<br>
<table class="table">
	<tbody>
		<tr>
			<td colspan="4" class="td-align-left cell-bordered"><strong>VII. PERTIMBANGAN ATASAN LANGSUNG**</strong></td>
		</tr>
		<tr>
			<td class="td-align-left cell-bordered">DISETUJUI</td>
			<td class="td-align-left cell-bordered">PERUBAHAN****</td>
			<td class="td-align-left cell-bordered">DITANGGUHKAN****</td>
			<td class="td-align-left cell-bordered">TIDAK DISETUJUI****</td>
		</tr>
		<tr>
			<td class="td-align-left cell-bordered"></td>
			<td class="td-align-left cell-bordered"></td>
			<td class="td-align-left cell-bordered"></td>
			<td class="td-align-left cell-bordered"></td>
		</tr>
		<tr>
			<td colspan="2">
			</td>
			<td colspan="2" class="cell-bordered">
				<?php 
					echo $jabatanKaUnit;
					echo str_repeat("<br>", 7);
					echo '<b>' . $namaKaUnit . '</b>';
					echo '<br>';
					echo !empty($nipKaUnit)? 'NIP. ' . $nipKaUnit: ''; 
				?>
			</td>
		</tr>
	</tbody>
</table>
<br>
<br>
<!--DATA DIREKTUR-->
<table class="table">
	<tbody>
		<tr>
			<td colspan="4" class="td-align-left"><strong>VIII. KEPUTUSAN PEJABAT YANG BERWENANG MEMBERIKAN CUTI**</strong></td>
		</tr>
		<tr>
			<td class="td-align-left cell-bordered">DISETUJUI</td>
			<td class="td-align-left cell-bordered">PERUBAHAN****</td>
			<td class="td-align-left cell-bordered">DITANGGUHKAN****</td>
			<td class="td-align-left cell-bordered">TIDAK DISETUJUI****</td>
		</tr>
		<tr>
			<td class="td-align-left cell-bordered"></td>
			<td class="td-align-left cell-bordered"></td>
			<td class="td-align-left cell-bordered"></td>
			<td class="td-align-left cell-bordered"></td>
		</tr>
		<tr>
			<td colspan="2"></td>
			<td colspan="2" class="cell-bordered">
				<?php 
				echo !empty($jabatanDir)? $jabatanDir: '<br>';
				echo str_repeat("<br>", 7);
				echo '<b>' .  $namaDir . '</b>';
				echo '<br>';
				echo !empty($nipDir)? 'NIP. ' . $nipDir : '';
				?>
			</td>
		</tr>
	</tbody>
</table>
<br>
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
	// $pdf->write2DBarcode(ESIGN_URL_DOC_PUBLIC . $tokenQrcode, 'QRCODE,M', 146, 155, 17, 17, $style, 'N');
	$pdf->write2DBarcode(ESIGN_URL_DOC_PUBLIC . $tokenQrcode, 'QRCODE,M', 145, 155, 21, 21, $style, 'N');
}

if($data['STATUS_BATAL'] == '1') {
	$pdf->Image(FCPATH .'/assets/img/logo-batal-cuti.png', 10, 258, 36, 8, 'png', '', '', true, 150, '', false, false, 0, false, false, false);
	$style = array(
		'border' => 0,
		'fgcolor' => array(229, 36, 43),
		'bgcolor' => false, //array(255,255,255)
	);
	$pdf->write2DBarcode(ESIGN_URL_DOC_PUBLIC . $tokenQrcode, 'QRCODE,M', 17, 268, 21, 21, $style, 'T');
	// $pdf->write2DBarcode('test', 'QRCODE,M', 17, 268, 21, 21, $style, 'T');
	$tglBatal = explode(',' ,$data['LIST_TGL_BATAL_CUTI']);

	$listTanggalBatal = '';
	if(count($tglBatal) > 5) {
		$listTanggalBatal = $data['TANGGAL_MULAI'] . " - " . $data['TANGGAL_SELESAI'];
	} else {
		$listTanggalBatal = str_replace(',',"\n", $data['LIST_TGL_BATAL_CUTI']);
	}
	$pdf->MultiCell(50, 0, $txt = "Tanggal dibatalkan:\n" . $listTanggalBatal, $border=0, $align='L', $fill=0, $ln=1, $x='54', $y='268', $reseth=true, $stretch=0, $ishtml=false, $autopadding=true, $maxh=0);
}

// copy page
$numOfCopy = 0;
for($i = 0; $i < $numOfCopy; $i++) {
	$pdf->copyPage(1);
}

// izin sementara cuti
if($isCetakIjinSementara) {

	ob_start();
	$pdf->addPage();
	$pdf->SetMargins(10, 6, 10);
	$pdf->SetHeaderMargin(8);
	$pdf->SetFooterMargin(8);

	echo $this->load->view('sdm/view_frm_izin_sementara_cuti',"", true);

	$contentIzinSementara = ob_get_clean();
	$pdf->writeHTML($contentIzinSementara, true, false, false, false, '');
}

// lampiran cuti
$tmpImg = array();
if(!empty($lampiran)) {

	foreach ($lampiran as $row) {
		ob_start();
		$pdf->addPage();

		$namaFile = $row['namaFile'];
		$mediaType = getMediaType($namaFile);
		$mediaData = getContentFileServer(FILE_SHARING_SERVER_LAMPIRAN_CUTI, $namaFile, 'base64');
		$img = FCPATH . '/uploads/lampiran_cuti/' . $namaFile;
		
		file_put_contents($img, base64_decode($mediaData));
		echo '<img src="' . $img . '">';

		$tmpImg[] = $img;

		$contentLampiran = ob_get_clean();
		$pdf->writeHTML($contentLampiran, true, false, false, false, '');
	}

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

// delete file lampiran
if(!empty($tmpImg)) {
	foreach($tmpImg as $img) {
		unlink($img);
	}
}
