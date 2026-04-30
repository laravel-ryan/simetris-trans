<?php
$pdf = new Pdf_no_header(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set pdf protection
$pdf->SetProtection(array('modify', 'copy', 'annot-forms', 'fill-forms', 'extract', 'assemble'), '', null, 0, null);

// set document information
//$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor(APP_NAME);
$pdf->SetTitle('LEMBUR');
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
</style>
<br>
<br>
<table>
        <tr>
            <th colspan="18" align="center"><h1>Surat Perintah Kerja Lembur</h1><b>No : </b><?php echo $no_pengajuan; ?><br /><b>Tanggal : </b><?php echo $tgl_pengajuan; ?><br /></th>
        </tr>
</table>
<table class="table" style="line-height: 2;">
	<tr>
		<td colspan="18">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Yang bertanda tangan dibawah ini, selaku kepala satuan kerja Pimpinan <?php echo RS_NAMA . ' ' . RS_KOTA; ?>
			memberikan perintah kerja lembur dalam rangka <?php echo $keperluan_lembur; ?>, kepada pegawai sebagai berikut : </td>
	</tr>
	<tr>
		<td colspan="18"></td>
	</tr>
</table>
<table class="table-bordered header-align-center" style="line-height: 2;">
	<tr>
		<th style="width:40px;">NO</th>
		<th>NAMA PEGAWAI</th>
		<th>NIP</th>
		<th>JABATAN</th>
		<th>Tanggal Lembur</th>
		<th>Tugas Yg Dikerjakan</th>
		<th>Tambah Jam Lembur<br/><?php echo $bulan_pengajuan; ?></th>
	</tr>
	<?php
	$no = '1';
	foreach ($data_lembur as $key => $value) {
		echo '<tr>';
		echo '<td style="text-align:center;">'.$no.'</td>';
		echo '<td>'.$value['NAMA'].'</td>';
		echo '<td>'.$value['NIP'].'</td>';
		echo '<td>'.$value['JABATAN'].'</td>';
		echo '<td>'.$value['TGL_LEMBUR'].'</td>';
		echo '<td>'.$value['KETERANGAN'].'</td>';
		echo '<td>'.$value['JML_JAM'].'</td>';
		echo '</tr>';
		$no++;
	}
	?>
</table>
<table class="table">
	<tr>
		<td colspan="18"></td>
	</tr>
	<tr>
		<td colspan="18">
			Demikian perintah ini untuk dapat dilaksanakan dengan penuh tanggung jawab.
		</td>
	</tr>
	<tr>
		<td rowspan="10"></td>
	</tr>
	<tr>
		<td colspan="8"></td>
		<td colspan="10" align="center">Direktur Utama,</td>
	</tr>
	<tr>
		<td rowspan="10"></td>
	</tr>
	<tr>
		<td colspan="8"></td>
		<td colspan="10"></td>
	</tr>
	<tr>
		<td colspan="8"></td>
		<td colspan="10"></td>
	</tr>
	<tr>
		<td colspan="8"></td>
		<td colspan="10"></td>
	</tr>
	<tr>
		<td colspan="8"></td>
		<td colspan="10"></td>
	</tr>
	<tr>
		<td colspan="8"></td>
		<td colspan="10" align="center">dr. ENIARTI	M.Sc., Sp.KJ, M.M.R.<br/>NIP : 196901102001122002</td>
	</tr>
</table>
<?php
$contentDataPegawai = ob_get_clean();
$pdf->writeHTML($contentDataPegawai, true, false, false, false, '');

$currentTime = date("d-m-Y_H-i-s");
//Close and output PDF document
$pdf->Output('kgb_' . $currentTime, 'I');
?>