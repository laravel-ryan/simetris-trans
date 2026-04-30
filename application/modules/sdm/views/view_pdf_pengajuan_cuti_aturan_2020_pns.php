<?php
$pdf = new Pdf_no_header(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set pdf protection
$pdf->SetProtection(array('modify', 'copy', 'annot-forms', 'fill-forms', 'extract', 'assemble'), '', null, 0, null);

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

$pdf->SetFont('helvetica', '', 9.5);

$dataRs = dataRs();

ob_start();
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
			<th colspan="15" align="center"><b>&nbsp;</b></th>
		</tr>
		<tr>
			<th colspan="15" align="center"><b>&nbsp;</b></th>
		</tr>
		<tr>
			<th colspan="15" rowsalign="center"></th>
		</tr>
		<tr>
			<th colspan="9" align="right"></th>
			<th colspan="6" align="left"><?php echo $dataRs['kota'] . ', ' . $data['TANGGAL_PENGAJUAN'] ?></th>
		</tr>

		<?php
		$teksTujuan = "";
		if($data['KATEGORI_JAB_STRUK'] == REF_JENIS_JAB_STRUKTURAL_DIRUT) {
			$teksTujuan = "Direktur Jenderal Pelayanan Kesehatan";
		} else {
			$teksTujuan = "Direktur Jenderal Pelayanan Kesehatan";
		}

		// perubahan format cuti (isi kepada ditujukan ke Menkes) per tanggal 7 oktober 2020 atas permintaan pihak SDM 
		// perubahan format cuti (isi kepada dikembalikan ke Kepala Biro) per tanggal 25 mei 2022 atas permintaan pihak SDM ?>
		<tr>
			<th colspan="9" align="right"></th>
			<th colspan="6" align="left">Yth. <?php echo $teksTujuan; ?></th>
		</tr>
		<tr>
			<th colspan="9" align="right"></th>
			<th colspan="6" align="left">Kementrian Kesehatan RI</th>
		</tr>
		<tr>
			<th colspan="9" align="right"></th>
			<th colspan="6" align="left">di Jakarta</th>
		</tr> 
		<!-- <tr>
			<th colspan="9" align="right"></th>
			<th colspan="6" align="left">Yth. Menteri Kesehatan RI</th>
		</tr>
		<tr>
			<th colspan="9" align="right"></th>
			<th colspan="6" align="left">di</th>
		</tr>
		<tr>
			<th colspan="9" align="right"></th>
			<th colspan="6" align="left">Tempat</th>
		</tr> -->
		<tr>
			<th colspan="9" align="right"></th>
			<th colspan="6" align="left"><?php //echo $dataRs['kota']; ?></th>
		</tr>
		<!-- <tr>
			<th colspan="15">&nbsp;</th>
		</tr> -->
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
			<td colspan="3" class="td-align-left"><?php echo $data['NAMA_UNIT'] . ' ' . $dataRs['namaRs']; ?></td>
			<!-- <td class="td-align-left">Pangkat/Gol.</td> -->
			<!-- <td class="td-align-left"><?php //echo $data['PANGKAT'] . " " . $data['NAMA_GOLONGAN']; ?></td> -->
			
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
				<u><?php echo $data['NAMA_PEGAWAI']; ?></u>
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
				<?php 
			    // KATEGORI_JAB_STRUK '"1"=Direktur Utama, "2"=Direktur, "3"=Kabag/KaInstalasi, "4"=Kasubag, "5"= PJ';
			    // if(!empty($data['KATEGORI_JAB_STRUK']) && !in_array($data['KATEGORI_JAB_STRUK'], array(1, 2))):

				// '"1"= Pejabat Negara, "2"=Eselon 1, "3" = Eselon 2A, "4" = Eselon 2B, "5" = Eselon 3,  "6" = Eselon 4, "9"=  Lainnya,"0"=All';
				// jika pejabat eselon 2a dan 2b tidak menampilkan "mengetahui dan tandatangan direktur utama" di kolom sebelah kiri
				// update: 22 maret 2021: mantis 4835 -> mengetahui dihilangkan
				// $tanggalPengajuan = DateTime::createFromFormat('d-m-Y H:i:s', $data['TANGGAL_PENGAJUAN_NUMBER']. ' 00:00:00');
				// $getTanggalPengajuan = $tanggalPengajuan->getTimestamp();
				// $dateLimit = DateTime::createFromFormat('d-m-Y H:i:s', '22-03-2021 00:00:00');
				// $getDateLimit = $dateLimit->getTimestamp();
				// if($getTanggalPengajuan < $getDateLimit) {
				// 	if(!in_array($kodeJenisJabatanStruktural, array('3', '4'))) {
				// 		// jika atasan langsung dan direktur utama adl sama, maka tidak perlu ditampilkan ttd direktur di kolom sebelah kiri
				// 		if($nipKaUnit != $nipDir) {
				// 			echo 'Mengetahui,<br>';
							
				// 			// pejabat eselon 3 mengetahui dan ditandatangani oleh direktur utama..
				// 			// pejabat eselon 4 dan non pejabat menggunakan "a.n. direktur utama" dengan ditandatangani oleh direktur SDM
				// 			if(in_array($kodeJenisJabatanStruktural, array('5'))) {
				// 				echo 'Direktur Utama<br>';
				// 			} else {
				// 				echo 'a.n Direktur Utama<br>';
				// 				echo $jabatanDir;
				// 			}
							
				// 			echo str_repeat("<br>", 5);
				// 			echo '<b>' .  $namaDir . '</b>';
				// 			echo '<br>';
				// 			echo !empty($nipDir)? 'NIP. ' . $nipDir : '';
				// 		}

				// 	}
				// } // end of if($getTanggalPengajuan < $getDateLimit)
				?>
			</td>
			<td colspan="2" class="cell-bordered">
				<?php 
				// jika pejabat eselon 2a, tanda tangan atasan langsung (kolom sebelah kanan) adalah tanda tangan direktur jenderal pelayanan kesehatan
				// jika pejabat eselon 2b, tanda tangan atasan langsung (kolom sebelah kanan) adalah tanda tangan dir utama
				// selain daripada itu, ditandatangani oleh kepala/atasan langsung
				if(in_array($kodeJenisJabatanStruktural, array('3'))) {
					echo 'Direktur Jenderal Pelayanan Kesehatan';
					echo str_repeat("<br>", 7);
					echo str_repeat(".", 17);
					echo '<br>';
					echo '<br>';
					echo '<br>';

				} else if(in_array($kodeJenisJabatanStruktural, array('4'))) {
					echo 'Direktur Utama';
					echo str_repeat("<br>", 7);
					echo '<b>' . $namaDir . '</b>';
					echo '<br>';
					echo !empty($nipDir)? 'NIP. ' . $nipDir: ''; 

				} else {
					echo 'Atasan Langsung';
					echo str_repeat("<br>", 7);
					echo '<b>' . $namaKaUnit . '</b>';
					echo '<br>';
					echo !empty($nipKaUnit)? 'NIP. ' . $nipKaUnit: ''; 
				}
				?>
			</td>
		</tr>
	</tbody>
</table>
<br>
<br>
<!--DATA DIREKTUR-->
<?php if($data['KATEGORI_JAB_STRUK'] != REF_JENIS_JAB_STRUKTURAL_DIRUT) : ?>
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
				<?php //if($getTanggalPengajuan < $getDateLimit): ?>
				<!-- Menteri Kesehatan RI, -->
				<!-- <?php //echo str_repeat('<br>', 6); ?> -->
				<!-- <b><?php //echo $data['NAMA_MENKES']; ?></b> -->
				<?php //else: ?>
				<?php 
				// KATEGORI_JAB_STRUK '"1"=Direktur Utama, "2"=Direktur, "3"=Kabag/KaInstalasi, "4"=Kasubag, "5"= PJ';
				// if(!empty($data['KATEGORI_JAB_STRUK']) && !in_array($data['KATEGORI_JAB_STRUK'], array(1, 2))):

				// '24': Cuti Alasan Penting
				// '26': Cuti Besar
				// '29': Cuti di Luar Tanggungan Negara
				// jika jenis cuti tsb di atas, maka kosongkan kolom tanda tangan dir sdm
				if(!in_array($data['KODE_CUTI'], array(RSA_CUTI_ALASAN_PENTING, RSA_CUTI_BESAR, RSA_CUTI_LUAR_TN))) {

					// permintaan dari sdm tgl 15-02-2023 khusus direktur sdm ditandatangani oleh Direktur Jenderal Pelayanan Kesehatan
					// $arrKategoriJabStrukDirektur = array('2');
					// if(in_array($data['KATEGORI_JAB_STRUK'], $arrKategoriJabStrukDirektur)) {
					// 	echo 'Direktur Jenderal Pelayanan Kesehatan';
					// 	echo str_repeat("<br>", 7);
					// 	echo '<b>dr. Azhar Jaya, SKM, MARS</b>';
					// 	echo '<br>';
					// 	echo 'NIP. 197106262000031002';
					// } else {
						// '"1"= Pejabat Negara, "2"=Eselon 1, "3" = Eselon 2A, "4" = Eselon 2B, "5" = Eselon 3,  "6" = Eselon 4, "9"=  Lainnya,"0"=All';
						// jika pejabat eselon 2a dan 2b tidak menampilkan "mengetahui dan tandatangan direktur utama" di kolom sebelah kiri
						// pejabat eselon 3 mengetahui dan ditandatangani oleh direktur utama..
						// pejabat eselon 4 dan non pejabat menggunakan "a.n. direktur utama" dengan ditandatangani oleh direktur SDM
						if(!in_array($kodeJenisJabatanStruktural, array('3'))) {
							
							if(in_array($kodeJenisJabatanStruktural, array('4', '5'))) {
								echo 'Direktur Utama<br>';
							} else {
								echo 'a.n Direktur Utama<br>';
								echo $jabatanDir;
							}
							
							echo str_repeat("<br>", 7);
							echo '<b>' .  $namaDir . '</b>';
							echo '<br>';
							echo !empty($nipDir)? 'NIP. ' . $nipDir : '';
						} else {
							echo str_repeat("<br>", 8);
						}
					// }

				} else {
					if(in_array($data['KODE_CUTI'], array(RSA_CUTI_BESAR))) {

						echo 'Plt. Kepala Biro Organisasi dan SDM';
						echo str_repeat("<br>", 7);
						echo '<b>' . PEJABAT_BERWENANG_PEMBERI_CUTI['nama'] . '</b>';
						echo '<br>';
						echo 'NIP ' . PEJABAT_BERWENANG_PEMBERI_CUTI['nip'];
					} else {
						echo str_repeat("<br>", 8);
					}
				}
				?>		

				<?php //endif; ?>		
				<br>
			</td>
		</tr>
	</tbody>
</table>
<br>
<?php endif; ?>
<table style="font-size: 10px;">
	<tr>
		<td colspan="2">Catatan:</td>
	</tr>
	<!-- <tr>
		<td style="width: 24px;">*</td>
		<td>Coret yang tidak perlu</td>
	</tr> -->
	<!-- <tr>
		<td>**</td>
		<td>Pilih salah satu dengan memberikan tanda centang</td>
	</tr>
	<tr>
		<td>***</td>
		<td>Diisi oleh pejabat yang menangani bidang kepegawaian sebelum PNS mengajukan cuti</td>
	</tr>
	<tr>
		<td>****</td>
		<td>Diberi tanda centang dan alasannya</td>
	</tr> -->
	<tr>
		<td style="width: 24px;">N</td>
		<td>: Cuti tahun berjalan</td>
	</tr>
	<tr>
		<td>N-1</td>
		<td>: Sisa cuti 1 tahun sebelumnya</td>
	</tr>
	<tr>
		<td>N-2</td>
		<td>: Sisa cuti 2 tahun sebelumnya</td>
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
	// $pdf->write2DBarcode(ESIGN_URL_DOC_PUBLIC . $tokenQrcode, 'QRCODE,M', 146, 155, 17, 17, $style, 'N');
	$pdf->write2DBarcode(ESIGN_URL_DOC_PUBLIC . $tokenQrcode, 'QRCODE,M', 183, 155, 21, 21, $style, 'N');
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

	echo $this->load->view('sdm/view_frm_izin_sementara_cuti_pns',"", true);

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
