<?php
$pdf = new Pdf_no_header(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set pdf protection
$pdf->SetProtection(array('modify', 'copy', 'annot-forms', 'fill-forms', 'extract', 'assemble'), '', null, 0, null);

// set document information
//$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor(APP_NAME);
$pdf->SetTitle('DATPEG');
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

ob_start();
$pdf->AddPage('P', 'F4');
$pdf->SetFont('helvetica', '', 10);
$pdf->SetMargins(10, 6, 10);
$pdf->SetHeaderMargin(8);
$pdf->SetFooterMargin(8);

$pdf->setJPEGQuality(75);
$pdf->Image('@'.$foto,150, 25, 30, 40, 'JPG', 'http://www.tcpdf.org', '', true, 150, '', false, false, 1, 'L', false, false);

// HALAMAN KGB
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
	table.tabel-riwayat{
		width: 600px;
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
	table.header-align-center tr th{
		text-align: center;
		font-weight: bold;
	}
	.text-small {
		font-size: 11px;
	}
	.text-large {
		font-size: 16px;
	}
	td.titikDuaWidth{
		width:11px;
		/*align:left;*/
	}
	td.isianWidth{
		width: 160px;
	}
</style>
<br>
<br>
<table>
        <tr>
            <th colspan="18" align="center"><b>KEMENTRIAN KESEHATAN REPUBLIK INDONESIA<br /><?php echo strtoupper(RS_NAMA . ' ' . RS_KOTA); ?> <br />DATA KEPEGAWAIAN<br />
            </b></th>
        </tr>
</table>
<table class="table" style="line-height: 2;">
	<tr>
		<td rowspan="13" style="width: 20px;"></td>
		<td align="left" style="width: 20px;"><b>I.</b></td>
		<td align="left" style="width: 150px;"><b>IDENTITAS PRIBADI</b></td>
	</tr>
	<tr>
		<td></td>
		<td>Nama</td>
		<td class="titikDuaWidth">:</td>
		<td class="isianWidth" ><?php echo $GELAR_DEPAN.' '.$NAMA.' '.$GELAR_BELAKANG; ?></td>
	</tr>
	<tr>
		<td></td>
		<td>Nip</td>
		<td class="titikDuaWidth">:</td>
		<td class="isianWidth" ><?php echo $NIP_BARU; ?></td>
	</tr>
	<tr>
		<td></td>
		<td>No Kartu Pegawai</td>
		<td class="titikDuaWidth">:</td>
		<td class="isianWidth" ><?php echo $NO_KARPEG; ?></td>
	</tr>
	<tr>
		<td></td>
		<td>Tempat, Tanggal Lahir</td>
		<td class="titikDuaWidth">:</td>
		<td class="isianWidth" ><?php echo $TMP_LAHIR.', '.$TGL_LAHIR; ?></td>
	</tr>
	<tr>
		<td></td>
		<td>Jenis Kelamin</td>
		<td class="titikDuaWidth">:</td>
		<td class="isianWidth" ><?php echo $JENIS_KELAMIN_TEXT; ?></td>
	</tr>
	<tr>
		<td></td>
		<td>Agama</td>
		<td class="titikDuaWidth">:</td>
		<td class="isianWidth" ><?php echo $AGAMA ?></td>
	</tr>
	<tr>
		<td></td>
		<td>Status Perkawinan</td>
		<td class="titikDuaWidth">:</td>
		<td class="isianWidth" ><?php echo $STATUS_PERKAWINAN; ?></td>
	</tr>
	<tr>
		<td></td>
		<td>Alamat</td>
		<td class="titikDuaWidth">:</td>
		<td class="isianWidth" ><?php echo $ALAMAT; ?></td>
	</tr>
	<tr>
		<td></td>
		<td>No. Telp</td>
		<td class="titikDuaWidth">:</td>
		<td class="isianWidth" ><?php echo $HP; ?></td>
	</tr>
	<tr>
		<td></td>
		<td>NIK</td>
		<td class="titikDuaWidth">:</td>
		<td class="isianWidth" ><?php echo $NOKTP; ?></td>
	</tr>
	<tr>
		<td></td>
		<td>NPWP</td>
		<td class="titikDuaWidth">:</td>
		<td class="isianWidth" ><?php echo $NPWP; ?></td>
	</tr>
	<tr>
		<td></td>
		<td>Email</td>
		<td class="titikDuaWidth">:</td>
		<td class="isianWidth" ><?php echo $EMAIL; ?></td>
	</tr>
</table>
<table class="table" style="line-height: 2;">
	<tr>
	<?php
		$arr_jabatan = array($NAMA_JABATAN_STRUKTURAL, $NAMA_JABATAN_FUNGSIONAL, $NAMA_JABATAN_PELAKSANA,  $NAMA_JABATAN_RS);
		$rowspan = 14;
		foreach ($arr_jabatan as $key => $value) {
			$rowspan++;
		}
		if($rowspan > 14){
			$rowspan--;
		}
	?>
		<td rowspan="<?php echo $rowspan ?>" style="width: 20px;"></td>
		<td align="left" style="width: 20px;"><b>II.</b></td>
		<td align="left" style="width: 150px;"><b>KEPEGAWAIAN</b></td>
	</tr>
	<tr>
		<td></td>
		<td>TMT CPNS</td>
		<td class="titikDuaWidth">:</td>
		<td><?php echo $TMT_CPNS; ?></td>
	</tr>
	<tr>
		<td></td>
		<td>TMT PNS</td>
		<td class="titikDuaWidth">:</td>
		<td><?php echo $TMT_PNS; ?></td>
	</tr>
	<tr>
		<td></td>
		<td>TMT Masuk RS</td>
		<td class="titikDuaWidth">:</td>
		<td><?php echo $TGL_AWAL_MASUK_RS; ?></td>
	</tr>
	<tr>
		<td></td>
		<td>Status Kepegawaian</td>
		<td class="titikDuaWidth">:</td>
		<td><?php echo $STATUS; ?></td>
	</tr>
	<tr>
		<td></td>
		<td>Jenis Kepegawaian</td>
		<td class="titikDuaWidth">:</td>
		<td><?php echo $JENIS_KEPEGAWAIAN; ?></td>
	</tr>
	<tr>
		<td></td>
		<td>Golongan</td>
		<td class="titikDuaWidth">:</td>
		<td><?php echo $GOLONGAN; ?></td>
	</tr>
	<tr>
		<td></td>
		<td>Pendidikan Terakhir</td>
		<td class="titikDuaWidth">:</td>
		<td><?php echo $JURUSAN != ''?$JURUSAN:$PENDIDIKAN;?></td>
	</tr>
<?php
$arr_jabatan = array($NAMA_JABATAN_STRUKTURAL, $NAMA_JABATAN_FUNGSIONAL, $NAMA_JABATAN_PELAKSANA,  $NAMA_JABATAN_RS);
if($NAMA_JABATAN_STRUKTURAL =='' && $NAMA_JABATAN_FUNGSIONAL =='' && $NAMA_JABATAN_PELAKSANA =='' && $NAMA_JABATAN_RS ==''){
?>
	<tr>
		<td></td>
		<td>Jabatan</td>
		<td class="titikDuaWidth">:</td>
		<td></td>
	</tr>
<?php
}
else{
	$i = 1;
	foreach ($arr_jabatan as $key => $value) {
		if($value != ''){
?>
			<tr>
				<td></td>
				<?php echo $i == 1 ? '<td>Jabatan</td><td class="titikDuaWidth">:</td>':'<td> </td><td class="titikDuaWidth">:</td>' ?>
				<td><?php echo $value; ?></td>
			</tr>
<?php
			$i++;
		}
	}
}
?>
	<tr>
		<td></td>
		<td>Masa Kerja</td>
		<td class="titikDuaWidth">:</td>
		<td><?php echo $MASA_KERJA_TEXT; ?></td>
	</tr>
	<tr>
		<td></td>
		<td>Nama Organisasi</td>
		<td class="titikDuaWidth">:</td>
		<td><?php echo RS_NAMA . ' ' . RS_KOTA; ?></td>
	</tr>
	<tr>
		<td></td>
		<td>Satuan Organisasi</td>
		<td class="titikDuaWidth">:</td>
		<td>Direktorat</td>
	</tr>
	<tr>
		<td></td>
		<td>Nama Satuan Kerja</td>
		<td class="titikDuaWidth">:</td>
		<td><?php echo $SATKER; ?></td>
	</tr>
	<tr>
		<td></td>
		<td>Nama Sub Satuan Kerja</td>
		<td class="titikDuaWidth">:</td>
		<td><?php echo $LOKASI; ?></td>
	</tr>
</table>
<table class="table" style="line-height: 2;">
	<tr>
		<!-- 18 -->
		<td rowspan="39" style="width: 20px;"></td>
		<td align="left" style="width: 21px;"><b>III.</b></td>
		<td align="left"><b>RIWAYAT PEGAWAI</b></td>
	</tr>
	<tr>
		<td></td>
		<td style="width: 20px;"><b>A.</b></td>
		<td><b>RIWAYAT KELUARGA</b></td>
	</tr>
	<tr>
		<td>
			<table class="table-bordered header-align-center tabel-riwayat">
				<tr>
					<th style="width: 40px; text-align:center;">No</th>
					<th style="width: 140px;">Nama</th>
					<th style="width: 140px;">Status</th>
					<th style="width: 140px;">Tanggal Lahir</th>
					<th style="width: 140px;">Jenis Kelamin</th>
				</tr>
				<?php
				$no = 1;
				foreach ($riwayatKeluargaPegawai as $key => $value) {
					echo '
					<tr>
						<td style="width: 40px; text-align:center;">'.$no.'</td>
						<td>'.$value['NAMA'].'</td>
						<td>'.$value['HUB_KEL_TEXT'].'</td>
						<td>'.$value['TGL_LAHIR'].'</td>
						<td>'.$value['JENIS_KELAMIN'].'</td>
					</tr>
					';
					$no++;
				}
				?>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="4"></td>
	</tr>
	<tr>
		<td></td>
		<td style="width: 20px;"><b>B.</b></td>
		<td><b>RIWAYAT PENDIDIKAN</b></td>
	</tr>
	<tr>
		<td>
			<table class="table-bordered header-align-center tabel-riwayat">
				<tr>
					<th style="width: 40px; text-align:center;">No</th>
					<th style="width: 140px;">Jenjang</th>
					<th style="width: 140px;">Nama Sekolah</th>
					<th style="width: 140px;">Tgl Selesai</th>
					<th style="width: 140px;">No Ijazah</th>
				</tr>
				<?php
				$no = 1;
				foreach ($riwayatPendidikan as $key => $value) {
					echo '
					<tr>
						<td style="width: 40px; text-align:center;">'.$no.'</td>
						<td>'.$value['NAMA_JENJANG'].'</td>
						<td>'.$value['NAMA_SEKOLAH'].'</td>
						<td>'.$value['TGL_SELESAI'].'</td>
						<td>'.$value['NO_IJAZAH'].'</td>
					</tr>
					';
					$no++;
				}
				?>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="4"></td>
	</tr>
	<tr>
		<td></td>
		<td style="width: 20px;"><b>C.</b></td>
		<td><b>RIWAYAT KETENAGAKERJAAN</b></td>
	</tr>
	<tr>
		<td>
			<table class="table-bordered header-align-center tabel-riwayat">
				<tr>
					<th style="width: 40px; text-align:center;">No</th>
					<th style="width: 93px;">TGL SK</th>
					<th style="width: 93px;">JENIS</th>
					<th style="width: 93px;">GELAR DEPAN</th>
					<th style="width: 93px;">GELAR BELAKANG</th>
					<th style="width: 94px;">TGL AWAL</th>
					<th style="width: 94px;">TGL AKHIR</th>
				</tr>
				<?php
				$no = 1;
				foreach ($riwayatKetenagakerjaan as $key => $value) {
					echo '
					<tr>
						<td style="width: 40px; text-align:center;">'.$no.'</td>
						<td>'.$value['TGL_DITETAPKAN_SK'].'</td>
						<td>'.$value['JENIS_KETENAGAKERJAAN_TEXT'].'</td>
						<td>'.$value['GELAR_DEPAN'].'</td>
						<td>'.$value['GELAR_BELAKANG'].'</td>
						<td>'.$value['TGL_AWAL'].'</td>
						<td>'.$value['TGL_AKHIR'].'</td>
					</tr>
					';
					$no++;
				}
				?>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="4"></td>
	</tr>
	<tr>
		<td></td>
		<td style="width: 20px;"><b>D.</b></td>
		<td><b>RIWAYAT JABATAN</b></td>
	</tr>
	<tr>
		<td>
			<table class="table-bordered header-align-center tabel-riwayat">
				<tr>
					<th style="width: 40px; text-align:center;">No</th>
					<th style="width: 93px;">TGL SK</th>
					<th style="width: 93px;">LINGKUP</th>
					<th style="width: 93px;">JENIS</th>
					<th style="width: 93px;">KETERANGAN</th>
					<th style="width: 94px;">MASA JABATAN (BULAN)</th>
					<th style="width: 94px;">STATUS</th>
				</tr>
				<?php
				$no = 1;
				foreach ($riwayatJabatan as $key => $value) {
					echo '
					<tr>
						<td style="width: 40px; text-align:center;">'.$no.'</td>
						<td>'.$value['TGL_SK'].'</td>
						<td>'.$value['LINGKUP_JABATAN_TEXT'].'</td>
						<td>'.$value['JENIS_JABATAN_TEXT'].'</td>
						<td>'.$value['KET_JENIS_JABATAN_TEXT'].'</td>
						<td>'.$value['MASA_JABATAN'].'</td>
						<td>'.$value['STATUS_PLT_TEXT'].'</td>
					</tr>
					';
					$no++;
				}
				?>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="4"></td>
	</tr>
	<tr>
		<td></td>
		<td style="width: 20px;"><b>E.</b></td>
		<td><b>RIWAYAT GOLONGAN</b></td>
	</tr>
	<tr>
		<td>
			<table class="table-bordered header-align-center tabel-riwayat">
				<tr>
					<th style="width: 40px; text-align:center;">No</th>
					<th style="width: 140px;">TMT</th>
					<th style="width: 140px;">NO SK</th>
					<th style="width: 140px;">MASA JABATAN (BULAN)</th>
					<th style="width: 140px;">GOLONGAN</th>
				</tr>
				<?php
				$no = 1;
				foreach ($riwayatGolongan as $key => $value) {
					echo '
					<tr>
						<td style="width: 40px; text-align:center;">'.$no.'</td>
						<td>'.$value['TMT'].'</td>
						<td>'.$value['NO_SK'].'</td>
						<td>'.$value['MASA_JABATAN'].'</td>
						<td>'.$value['GOLONGAN_TEXT'].'</td>
					</tr>
					';
					$no++;
				}
				?>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="4"></td>
	</tr>
	<tr>
		<td></td>
		<td style="width: 20px;"><b>F.</b></td>
		<td><b>RIWAYAT SIP / SIK</b></td>
	</tr>
	<tr>
		<td>
			<table class="table-bordered header-align-center tabel-riwayat">
				<tr>
					<th style="width: 40px; text-align:center;">No</th>
					<th style="width: 80px;">NO SK</th>
					<th style="width: 80px;">TGL SK</th>
					<th style="width: 80px;">TGL AWAL</th>
					<th style="width: 80px;">TGL AKHIR</th>
					<th style="width: 80px;">SPESIALISASI</th>
					<th style="width: 80px;">KSM</th>
					<th style="width: 80px;">SUB KSM</th>
				</tr>
				<?php
				$no = 1;
				foreach ($riwayatSipSIk as $key => $value) {
					echo '
					<tr>
						<td style="width: 40px; text-align:center;">'.$no.'</td>
						<td>'.$value['NO_SK'].'</td>
						<td>'.$value['TGL_SK'].'</td>
						<td>'.$value['TGL_AWAL'].'</td>
						<td>'.$value['TGL_AKHIR'].'</td>
						<td>'.$value['SPESIALISASI'].'</td>
						<td>'.$value['KSM'].'</td>
						<td>'.$value['SUB_KSM'].'</td>
					</tr>
					';
					$no++;
				}
				?>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="4"></td>
	</tr>
	<tr>
		<td></td>
		<td style="width: 20px;"><b>G.</b></td>
		<td><b>RIWAYAT STR</b></td>
	</tr>
	<tr>
		<td>
			<table class="table-bordered header-align-center tabel-riwayat">
				<tr>
					<th style="width: 40px; text-align:center;">No</th>
					<th style="width: 93px;">SPESIALISASI</th>
					<th style="width: 93px;">NO SK</th>
					<th style="width: 93px;">LEMBAGA PENGESAH</th>
					<th style="width: 93px;">TGL SK</th>
					<th style="width: 94px;">TGL AWAL</th>
					<th style="width: 94px;">TGL AKHIR</th>
				</tr>
				<?php
				$no = 1;
				foreach ($riwayatStr as $key => $value) {
					echo '
					<tr>
						<td style="width: 40px; text-align:center;">'.$no.'</td>
						<td>'.$value['SPESIALIS'].'</td>
						<td>'.$value['NO_SK'].'</td>
						<td>'.$value['LEMBAGA'].'</td>
						<td>'.$value['TGL_SK'].'</td>
						<td>'.$value['TGL_AWAL'].'</td>
						<td>'.$value['TGL_AKHIR'].'</td>
					</tr>
					';
					$no++;
				}
				?>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="4"></td>
	</tr>
	<tr>
		<td></td>
		<td style="width: 20px;"><b>H.</b></td>
		<td><b>RIWAYAT PENGHARGAAN</b></td>
	</tr>
	<tr>
		<td>
			<table class="table-bordered header-align-center tabel-riwayat">
				<tr>
					<th style="width: 40px; text-align:center;">No</th>
					<th style="width: 112px;">NAMA</th>
					<th style="width: 112px;">KATEGORI</th>
					<th style="width: 112px;">NO SK</th>
					<th style="width: 112px;">TGL SK</th>
					<th style="width: 112px;">KETERANGAN</th>
				</tr>
				<?php
				$no = 1;
				foreach ($riwayatPenghargaan as $key => $value) {
					echo '
					<tr>
						<td style="width: 40px; text-align:center;">'.$no.'</td>
						<td>'.$value['NAMA_PENGHARGAAN'].'</td>
						<td>'.$value['KATEGORI_PENGHARGAAN'].'</td>
						<td>'.$value['NO_SK'].'</td>
						<td>'.$value['TGL_SK'].'</td>
						<td>'.$value['KETERANGAN'].'</td>
					</tr>
					';
					$no++;
				}
				?>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="4"></td>
	</tr>
	<tr>
		<td></td>
		<td style="width: 20px;"><b>I.</b></td>
		<td><b>RIWAYAT PENUGASAN</b></td>
	</tr>
	<tr>
		<td>
			<table class="table-bordered header-align-center tabel-riwayat">
				<tr>
					<th style="width: 40px; text-align:center;">No</th>
					<th style="width: 112px;">NAMA UNIT</th>
					<th style="width: 112px;">TMT</th>
					<th style="width: 112px;">BERLAKU SAMPAI</th>
					<th style="width: 112px;">TGL SK</th>
					<th style="width: 112px;">NO SK</th>
				</tr>
				<?php
				$no = 1;
				foreach ($riwayatPenugasan as $key => $value) {
					echo '
					<tr>
						<td style="width: 40px; text-align:center;">'.$no.'</td>
						<td>'.$value['NAMA_UNIT'].'</td>
						<td>'.$value['TMT'].'</td>
						<td>'.$value['BERLAKU_SAMPAI'].'</td>
						<td>'.$value['TGL_SK'].'</td>
						<td>'.$value['NO_SK'].'</td>
					</tr>
					';
					$no++;
				}
				?>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="4"></td>
	</tr>
	<tr>
		<td></td>
		<td style="width: 20px;"><b>J.</b></td>
		<td><b>RIWAYAT PELATIHAN</b></td>
	</tr>
	<tr>
		<td>
			<table class="table-bordered header-align-center tabel-riwayat">
				<tr>
					<th style="width: 40px; text-align:center;">No</th>
					<th style="width: 105px;">NAMA</th>
					<th style="width: 105px;">URAIAN</th>
					<th style="width: 50px;">MULAI</th>
					<th style="width: 50px;">SELESAI</th>
					<th style="width: 70px;">JENIS</th>
					<th style="width: 70px;">PENYELENGGARA</th>
					<th style="width: 70px;">LOKASI</th>
					<th style="width: 40px;">JUMLAH JAM</th>
				</tr>
				<?php
				$no = 1;
				foreach ($riwayatPelatihan as $key => $value) {
					echo '
					<tr>
						<td style="width: 40px; text-align:center;">'.$no.'</td>
						<td>'.$value['namaPelatihan'].'</td>
						<td>'.$value['uraianPelatihan'].'</td>
						<td>'.$value['tglAwalPelatihan'].'</td>
						<td>'.$value['tglAkhirPelatihan'].'</td>
						<td>'.$value['textJenisPelatihan'].'</td>
						<td>'.$value['namaPenyelenggaraPelatihan'].'</td>
						<td>'.$value['lokasiPelatihan'].'</td>
						<td>'.$value['jumlahJamPelatihan'].'</td>
					</tr>
					';
					$no++;
				}
				?>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="4"></td>
	</tr>
	<tr>
		<td></td>
		<td style="width: 20px;"><b>K.</b></td>
		<td><b>RIWAYAT PENILAIAN</b></td>
	</tr>
	<tr>
		<td>
			<table class="table-bordered header-align-center tabel-riwayat">
				<tr>
					<th style="width: 40px; text-align:center;">No</th>
					<th style="width: 112px;">JENIS</th>
					<th style="width: 112px;">TGL MULAI</th>
					<th style="width: 112px;">TGL SELESAI</th>
					<th style="width: 112px;">NILAI</th>
					<th style="width: 112px;">INTERVAL</th>
				</tr>
				<?php
				$no = 1;
				foreach ($riwayatPenilaian as $key => $value) {
					echo '
					<tr>
						<td style="width: 40px; text-align:center;">'.$no.'</td>
						<td>'.$value['jenis_penilaian_kinerja_text'].'</td>
						<td>'.$value['tgl_mulai'].'</td>
						<td>'.$value['tgl_selesai'].'</td>
						<td>'.$value['nilai'].'</td>
						<td>'.$value['interval_waktu_penilaian_kinerja_text'].'</td>
					</tr>
					';
					$no++;
				}
				?>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="4"></td>
	</tr>
	<tr>
		<td></td>
		<td style="width: 20px;"><b>L.</b></td>
		<td><b>RIWAYAT SK KGB</b></td>
	</tr>
	<tr>
		<td>
			<table class="table-bordered header-align-center tabel-riwayat">
				<tr>
					<th style="width: 40px; text-align:center;">No</th>
					<th style="width: 93px;">NO SK</th>
					<th style="width: 93px;">TGL SK</th>
					<th style="width: 93px;">TGL TMT</th>
					<th style="width: 93px;">GAPOK</th>
					<th style="width: 94px;">MASA KERJA</th>
					<th style="width: 94px;">GOLONGAN</th>
				</tr>
				<?php
				$no = 1;
				foreach ($riwayatKgb as $key => $value) {
					echo '
					<tr>
						<td style="width: 40px; text-align:center;">'.$no.'</td>
						<td>'.$value['NO_SK'].'</td>
						<td>'.$value['TGL_SK'].'</td>
						<td>'.$value['TGL_TMT'].'</td>
						<td>'.$value['GAJI_POKOK'].'</td>
						<td>'.$value['MASA_KERJA'].'</td>
						<td>'.$value['GOLONGAN_TEXT'].'</td>
					</tr>
					';
					$no++;
				}
				?>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="4"></td>
	</tr>
	<tr>
		<td></td>
		<td style="width: 20px;"><b>M.</b></td>
		<td><b>RIWAYAT PERUBAHAN STATUS</b></td>
	</tr>
	<tr>
		<td>
			<table class="table-bordered header-align-center tabel-riwayat">
				<tr>
					<th style="width: 40px; text-align:center;">No</th>
					<th style="width: 93px;">NAMA</th>
					<th style="width: 93px;">NIP</th>
					<th style="width: 93px;">NO SK</th>
					<th style="width: 93px;">TGL SK</th>
					<th style="width: 94px;">TGL SK MULAI</th>
					<th style="width: 94px;">JENIS DOKTER</th>
				</tr>
				<?php
				$no = 1;
				foreach ($riwayatPerubahanStatus as $key => $value) {
					echo '
					<tr>
						<td style="width: 40px; text-align:center;">'.$no.'</td>
						<td>'.$value['NAMA'].'</td>
						<td>'.$value['NIP'].'</td>
						<td>'.$value['NO_SK'].'</td>
						<td>'.$value['TGL_SK'].'</td>
						<td>'.$value['TGL_SK_MULAI'].'</td>
						<td>'.$value['JENIS_DOKTER'].'</td>
					</tr>
					';
					$no++;
				}
				?>
			</table>
		</td>
	</tr>
</table>	
<?php
$contentDataPegawai = ob_get_clean();
$pdf->writeHTML($contentDataPegawai, true, false, false, false, '');

$currentTime = date("d-m-Y_H-i-s");
//Close and output PDF document
$pdf->Output('kgb_' . $currentTime, 'I');
?>