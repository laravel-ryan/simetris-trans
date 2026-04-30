<?php
$pdf = new Pdf_no_header(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set pdf protection
$pdf->SetProtection(array('modify', 'copy', 'annot-forms', 'fill-forms', 'extract', 'assemble'), '', null, 0, null);

// set document information
//$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor(APP_NAME);
$pdf->SetTitle('KGB');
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
<br>
<br>
<table>
        <tr>
            <th><b>KEMENTRIAN KESEHATAN RI<br />DIREKTORAT JENDRAL BINA UPAYA KESEHATAN<br /><?php echo strtoupper(RS_NAMA . ' ' . RS_KOTA); ?> <br />
            </b></th>
        </tr>
</table>
<table>
        <tr>
            <td colspan="1">Nomor : <?php echo $NO_SK; ?>
            	<br/>Lampiran :
            	<br/>Perihal : Kenaikan Gaji Berkala
            	<br/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;a.n <?php echo $NAMA_PEGAWAI; ?>
            </td>
            <td>Yogyakarta, <?php echo $TGL_INDO_HARI_INI; ?><br />
            	Kepada : <br />
            	Yth. Kepala Kantor Pelayanan Perbendaharaan Negara <br />
            	Di YOGYAKARTA
            </td>
        </tr>
</table>
<br />
<p>Dengan ini diberitahukan, bahwa berhubung telah dipenuhinya masa kerja dan syarat-syarat lainnya kepada :</p>
<br />
<table class="table" style="line-height: 2;">
	<tr>
		<td rowspan="17" style="width: 40px;"></td>
		<td>1. Nama</td>
		<td style="width: 11px;">:</td>
		<td style="width: 350px;"><?php echo $NAMA_PEGAWAI; ?></td>
	</tr>
	<tr>
		<td>2. Tanggal Lahir</td>
		<td style="width: 11px;">:</td>
		<td><?php echo $TGL_LAHIR; ?></td>
	</tr>
	<tr>
		<td>3. No. T.U.K / N.I.P</td>
		<td style="width: 11px;">:</td>
		<td><?php echo $NIP; ?></td>
	</tr>
	<tr>
		<td>4. Pangkat / Jabatan</td>
		<td style="width: 11px;">:</td>
		<td><?php echo $PANGKAT_LAMA.' / '.$JABATAN_LAMA; ?></td>
	</tr>
	<tr>
		<td>5. Kantor / Tempat bekerja</td>
		<td style="width: 11px;">:</td>
		<td align=""><?php echo RS_NAMA; ?></td>
	</tr>
	<tr>
		<td>6. Gaji Pokok Lama</td>
		<td style="width: 11px;">:</td>
		<td><?php echo $GAPOK_LAMA_FORMATTED; ?></td>
	</tr>
	<tr>
		<td colspan="3">&nbsp;&nbsp;&nbsp;&nbsp;(atas dasar SKP terakhir gaji / pangkat yang ditetapkan)</td>
	</tr>
	<tr>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;a. oleh pejabat</td>
		<td style="width: 11px;">:</td>
		<td class="td-align-left">Presiden RI</td>
	</tr>
	<tr>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;b. tanggal dan nomor</td>
		<td style="width: 11px;">:</td>
		<td class="td-align-left"><?php echo $TGL_SK_TEXT_LAMA.', '.$NO_SK_LAMA; ?></td>
	</tr>
	<tr>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;c. yang berlaku mulai tgl</td>
		<td style="width: 11px;">:</td>
		<td class="td-align-left"><?php echo $TGL_TMT_LAMA; ?></td>
	</tr>
	<tr>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;d. dengan m.k. golongan</td>
		<td style="width: 11px;">:</td>
		<td class="td-align-left"><?php echo $TKGB_MASA_KERJA_LAMA_TEXT; ?></td>
	</tr>
	<tr>
		<td colspan="3">&nbsp;&nbsp;&nbsp;&nbsp;diberikan kenaikan gaji berkala hingga memperoleh : </td>
	</tr>
	<tr>
		<td>7. Gaji Pokok Baru</td>
		<td style="width: 11px;">:</td>
		<td><?php echo $GAPOK_FORMATTED; ?></td>
	</tr>
	<tr>
		<td>8. Dengan Huruf</td>
		<td style="width: 11px;">:</td>
		<td><?php echo $GAPOK_BARU_TEXT; ?></td>
	</tr>
	<tr>
		<td>9. Berdasarkan Masa Kerja</td>
		<td style="width: 11px;">:</td>
		<td><?php echo $TKGB_MASA_KERJA_TEXT; ?></td>
	</tr>
	<tr>
		<td>10. Dalam Golongan</td>
		<td style="width: 11px;">:</td>
		<td><?php echo $GOLONGAN; ?></td>
	</tr>
	<tr>
		<td>11. Mulai Tanggal</td>
		<td style="width: 11px;">:</td>
		<td><?php echo $TGL_TMT; ?></td>
	</tr>
</table>
<br />
<p>Diharap agar : kepada pegawai tersebut dibayarkan penghasilannya berdasarkan gaji pokok yang baru.</p>
<table style="padding-top: 10px;">
	<tbody>
		<tr>
			<td colspan="1"></td>
			<td style="text-align: center;">
				a.n Direktur Utama <br />
				Kepala Bagian SDM
				<?php echo ''; ?>
				<?php //echo $jabatanKaUnit; ?>
				<?php echo str_repeat('<br>', 7); ?>
				<?php echo '<u>'.$NAMA_KEPALA_SDM.'</u>'; ?>
				<br>
				NIP. <?php echo $NIP_KEPALA_SDM; ?>
			</td>
		</tr>
	</tbody>
</table>
<br />
<br>
<p>Tembusan Kepada Yth.</p>
<ol>
	<li>Badan Kepegawaian Negara di Jakarta.</li>
	<li>Kepala Biro Kepeg Kem Kes RI di Jakarta.</li>
	<li>Kepala Bagian Kepeg Ditjen. Bina Upaya Kesehatan. Kem Kes RI di Jakarta</li>
	<li>Kakanreg I BKN Prov. Jawa Tengah / DIY</li>
	<li>Ka. Cabang PT. TASPEN Prov. DIY</li>
	<li>Pembuat Daftar Gaji <?php echo RS_NAMA; ?></li>
	<li>Yang Bersangkutan untuk diketahui dan dipergunakan seperlunya.</li>
</ol>

<?php
// EOL HALAMAN KGB

$contentKGB = ob_get_clean();
$pdf->writeHTML($contentKGB, true, false, false, false, '');

$currentTime = date("d-m-Y_H-i-s");
//Close and output PDF document
$pdf->Output('kgb_' . $currentTime, 'I');
?>