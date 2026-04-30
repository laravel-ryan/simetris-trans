<?php
//error_reporting(0);
$pdf = new TCPDF('L', PDF_UNIT, 'A4', true, 'UTF-8', false);
// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor(APP_NAME);
$pdf->SetTitle($title);
$pdf->SetSubject($title);
$pdf->SetKeywords('');
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
$pdf->SetMargins(10, 15, 10, 5);
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, 5);
$pdf->setFontSubsetting(true);
// Set font
// dejavusans is a UTF-8 Unicode font, if you only need to
// print standard ASCII chars, you can use core fonts like
// helvetica or times to reduce file size.
$pdf->SetFont('helvetica', '', 10, '', 'false');
// Add a page
// This method has several options, check the source code documentation for more information.
$pdf->AddPage();
ob_start();
?>
<style type="text/css">
	* {
		font-size: 10px;
	}

	body {
		line-height: 1;
		padding: 0;
		font-size: 11px;
		/*font-family: "Helvetica", Arial, Verdana;*/
	}

	ol,
	ul {
		list-style: none;
	}

	blockquote,
	q {
		quotes: none;
	}

	blockquote:before,
	blockquote:after,
	q:before,
	q:after {
		content: '';
		content: none;
	}

	#body {
		font-size: 10px;
	}

	table {
		margin: 0;
		border-collapse: collapse;
		border-spacing: 0;
		/*font-family: "Lucida Console", Monaco, monospace;*/
		font-size: 1em;
		width: 100%;
	}

	h4 {
		font-weight: bold;
	}

	#container-cetak {
		clear: both;
		margin: 0px;
		padding: 0;
		width: 100%;
		margin-left: auto;
		margin-right: auto;
		background-color: #fff;
		zoom: 100%;
	}

	#surat td {
		border: none;
	}

	td {
		border: 1px solid #000;
		padding: 0 2px;
		vertical-align: middle;
	}

	#tblbody>tbody>tr>td {
		padding: 2px;
	}

	tr.noborder>td,
	td.noborder {
		border: none;
	}

	tr.bordered>td,
	td.bordered {
		border: px solid #000;
	}

	tr.btop>td,
	td.btop {
		border-top: 1px solid #000;
	}

	tr.bright>td,
	td.bright {
		border-right: 1px solid #000;
	}

	tr.bbottom>td,
	td.bbottom {
		border-bottom: 1px solid #000;
	}

	tr.bleft>td,
	td.bleft {
		border-left: 1px solid #000;
	}

	.small {
		font-size: 0.9em;
	}

	.smaller {
		font-size: 0.8em;
	}

	.smallest {
		font-size: 0.7em;
	}

	.xsmallest {
		font-size: 0.6em;
	}

	.xxsmallest {
		font-size: 0.5em;
	}

	.fl-left {
		float: left;
	}

	.fl-right {
		float: right;
	}

	.tx-left {
		text-align: left;
	}

	.tx-center {
		text-align: center;
	}

	.tx-right {
		text-align: right;
	}

	.condensed {
		letter-spacing: -0.1em;
	}

	.simbol {
		font-family: 'dejavusans', Arial;
	}
</style>
<div id='container-cetak'>
	<table id="surat">
		<tr class="noborder">
			<td>
				<table>
					<tr>
						<td class="tx-center noborder" width="15%">
							<img src="<?php echo 'assets/img/' . APP_LOGO2 ?>" alt="" width="200px">
						</td>
						<td class="tx-center noborder" width="70%">
							<table>
								<tr class="noborder">
									<td width="100%">
										<h4 style="font-size: 1.4em"><?php echo strtoupper($rs->MRS_NAMA_INSTITUSI) ?></h4>
									</td>
								</tr>
								<tr class="noborder">
									<td>
										<h4 style="font-size: 1.4em"><?php echo strtoupper($rs->MRS_NAMA_UNIT_ORG) ?></h4>
									</td>
								</tr>
								<tr class="noborder">
									<td>
										<p style="font-size: 1.4em"><?php echo strtoupper(RS_NAMA_LONG) ?></p>
									</td>
								</tr>
								<tr class="noborder">
									<td>
										<p class="smaller"><?php echo $rs->MRS_ALAMAT . ' Telepon:' . $rs->MRS_TELP1 . ' Faks: ' . $rs->MRS_FAX1 ?></p>
									</td>
								</tr>
								<tr class="noborder">
									<td>
										<p class="smaller">Email: <?php echo $rs->MRS_EMAIL ?> Website: <?php echo $rs->MRS_WEBSITE ?></p>
									</td>
								</tr>
							</table>
						</td>
						<td class="tx-center noborder" width="15%">
							<img src="<?php echo 'assets/img/' . APP_LOGO ?>" alt="" width="60px">
						</td>
					</tr>
					<tr class="noborder btop">
						<td colspan="3">&nbsp;</td>
					</tr>
					<tr class="noborder">
						<td colspan="3">&nbsp;</td>
					</tr>
				</table>
				<table>
					<tbody>
						<tr class="noborder">
							<td colspan="3" class="tx-center">
								<p style="font-size: 1.2em">PELAPORAN PUNISHMENT</p>
							</td>
						</tr>
                        <tr class="noborder">
                            <td width="20%">Tahun</td>
                            <td width="10px">:</td>
                            <td width="77%"><?php echo $tahun ?></td>
                        </tr>
					</tbody>
				</table>
                <table>
                    <tbody>
                        <tr class="bordered">
                            <td width="3%" class="tx-center">No</td>
                            <td width="6%" class="tx-center">ID<br>Pegawai</td>
                            <td width="15%" class="tx-center">NIP</td>
                            <td width="15%" class="tx-center">Nama</td>
                            <td width="15%" class="tx-center">Jabatan</td>
                            <td width="5%" class="tx-center">Status</td>
                            <td width="15%" class="tx-center">Jenis Pelanggaran</td>
                            <td width="15%" class="tx-center">Rencana Tindak Lanjut</td>
                            <td width="12%" class="tx-center">Keterangan</td>
                        </tr>
                        <?php foreach($item as $row){ ?>
                        <tr class="bordered">
                            <td width="3%" class="tx-center"><?php echo $row['no'] ?></td>
                            <td width="6%" class="tx-center"><?php echo $row['kode_pegawai'] ?></td>
                            <td class="tx-center"><?php echo $row['nip'] ?></td>
                            <td class="tx-center"><?php echo $row['nama'] ?></td>
                            <td class="tx-center"><?php echo $row['jabatan'] ?></td>
                            <td class="tx-center"><?php echo $row['status'] ?></td>
                            <td class="tx-center"><?php echo $row['jenis_pelanggaran'] ?></td>
                            <td class="tx-center"><?php echo $row['rencana_tindak_lanjut'] ?></td>
                            <td class="tx-center"><?php echo $row['keterangan'] ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
			</td>
		</tr>
	</table>
</div>

<?php
$content = ob_get_contents();
ob_end_clean();
$pdf->writeHTML($content, true, false, true, false, '');
// ---------------------------------------------------------
// Close and output PDF document
// This method has several options, check the source code documentation for more information.
ob_end_clean();
$filename = 'laporan_punishment.pdf';

// $this->pdf->Output($fileNL, 'F');
// $pdf->Output(FCPATH.'tmp/'.$filename, 'F');
$pdf->Output('laporan_punishment.pdf', 'I');
?>