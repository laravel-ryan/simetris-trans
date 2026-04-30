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

    td.th_custom{
        vertical-align: middle;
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
							<!-- <img src="<?php echo 'assets/img/' . APP_LOGO ?>" alt="" width="60px"> -->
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
								<p style="font-size: 1.2em">LAPORAN PENILAIAN AKHLAK PEGAWAI (<?php echo $bulan_text.' '.$tahun; ?>)</p>
							</td>
						</tr>
                        <tr class="noborder">
                            <td></td>
                            <td></td>
                        </tr>
					</tbody>
				</table>
                <?php echo $table_penilaian; ?>
			</td>
		</tr>
	</table>
</div>