<?php
$pdf = new watermark_pdf(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set pdf protection
$pdf->SetProtection(array('modify', 'copy', 'annot-forms', 'fill-forms', 'extract', 'assemble'), '', null, 0, null);

// set document information
//$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor(APP_NAME); 
$pdf->SetTitle('LAPORAN RINGKAS KEHADIRAN');
$pdf->SetSubject('LAPORAN');
$pdf->SetKeywords(' laporan, pdf');

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// add a page
$pdf->AddPage('L', 'F4');

//$pdf->Write(0, 'Example of HTML tables', '', 0, 'L', true, 0, false, false, 0);

$pdf->SetFont('helvetica', '', 7);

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
            <th colspan="18" align="center"><b>TELAAHAN</b><br /> <b>USUL LEMBUR <?php echo ' '.$nama_unit; ?></b></th>
        </tr>
</table>
<table class="table" style="line-height: 2;">
	<tr>
		<td colspan="18">KETENTUAN</td>
	</tr>
	<tr>
		<td colspan="18">1. Hari maksimal 3 hari, 1 minggu maksimal 14 jam.</td>
	</tr>
	<tr>
		<td colspan="18">2. Dalam hal kerja lembur dilakukan pada hari libur, waktu kerja lembur dapat melebihi 3 jam sehari.</td>
	</tr>
	<tr>
		<td colspan="18"><b>PERMASALAHAN LEMBUR BULAN <?php echo ' '.$bulan_pengajuan; ?></b></td>
	</tr>
</table>
<table class="table-bordered header-align-center">
			<thead>
			  	<tr>
			  		<th rowspan="2">No</th>
			  		<th rowspan="2">Nama</th>
			  		<th rowspan="2">Nip</th>
			  		<th rowspan="2">Gol</th>
			  		<th colspan="<?php echo $jumlah_tgl; ?>">Tanggal / Jumlah Kerja Lembur</th>
			  		<th colspan="2">Jumlah Jam</th>
			  		<th rowspan="2">Jumlah Makan Lembur</th>
			  		<th rowspan="2">Jumlah Kotor <br /> Rp</th>
			  		<th rowspan="2">PPH 5% <br /> Rp</th>
			  		<th rowspan="2">Jumlah Diterima <br /> Rp</th>
			  	</tr>
			  	<tr>
			  		<?php echo $th_tgl_lembur; ?>
			  		<th>Hari Kerja</th>
			  		<th>Hari Libur</th>
			  	</tr>
			  	<tbody>
			  	</tbody>
			</thead>
</table>
<?php
$contentDataPegawai = ob_get_clean();
$pdf->writeHTML($contentDataPegawai, true, false, false, false, '');

$currentTime = date("d-m-Y_H-i-s");
//Close and output PDF document
$pdf->Output('kgb_' . $currentTime, 'I');
?>