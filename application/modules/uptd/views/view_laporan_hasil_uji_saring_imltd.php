<?php echo init_bootstrap_table(1); ?>
<style type="text/css">
	div.wrapper-judul {
		background-color: #333 !important;
		color:#FFFFFF;
		margin: 0px;
		text-align: justify;
	}
	h4.judul {
		display: inline-block;
		margin: 10px;
		padding: 0px;
		color: #FFFFFF;
	}
	.add-on {
		margin-top: 0px !important;
	}
	.fixed-table-container {
		background-color: #FFFFFF !important;
	}
	.input-tanggal {
		width: 110px;
	}
	.input-usia {
		width: 58px;
	}
	th{
		text-align: center !important;
		vertical-align: middle !important;
	}
	.highlight {
		background-color: #9ED8D8;
	}
	.aligncenter {
		text-align: center;
	}
	.btn-clear-form {
		cursor: pointer;
	}
	.hidden{
		display:none;
		visibility:hidden;
	}
	#main-window-container {
		width: 95%;
	}
	.input-append i {
		margin-top: -2px !important;
	}
	.grup-col-container {
		white-space: nowrap;
		position: relative;
		overflow-x: scroll;
		overflow-y: hidden;
	}
	.grup-col-lebar {
		vertical-align: top;
		width: 500px !important;
		float: none;
		display: inline-block;
	}
	.grup-col-sedang {
		vertical-align: top;
		width: 340px !important;
		float: none;
		display: inline-block;
	}
	.bg_lime {
		background-color: lime !important;
	}
	.bg_yellow {
		background-color: yellow !important;
	}
	.bg_tomato {
		background-color: tomato !important;
	}
	#tabel_laporan {
		overflow-x: auto;
	}
	.col-center {
		text-align: center !important;
	}
	.nowrap {
		white-space: nowrap !important;
	}
	#tabel_laporan_wrapper .dataTables_length {
		padding-top: 0.25em !important;
		margin-left: 50px;
	}
	#tabel_laporan_wrapper .dataTables_length select {
		width: 75px !important;
	}
</style>
<div class="main-section">
	<div class="row">
		<span class="blinker right" style="padding-bottom: 5px;">
			<?php echo strtoupper($menu['title']) ?>
		</span>
	</div>
	<div class="row-fluid well">
		<div class="bs-docs-example" style="margin: 0px;">
			<!-- <div class="row-fluid">
				<div class="span2"><legend><h4>FILTER PENCARIAN</h4></legend></div>
			</div> -->
			<div class="row-fluid grup-col-container">
				<form id="form_filter" class="form-inline" style="line-height: 2;">
					<div class="grup-col-lebar">
						<table width="100%">
							<tr>
								<td><b>BASIS DATA</b></td>
								<td>
									<label class="checkbox">
										<input id="basis_data_donasi" type="radio" name="basis_data" value="donasi" checked>&nbsp;<b>DONASI</b>
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="basis_data_pendonor" type="radio" name="basis_data" value="pendonor">&nbsp;<b>PENDONOR</b>
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
								</td>
							</tr>
							<tr>
								<td width="20%">Tanggal Aftap</td>
								<td width="80%">
									<div id="date_tanggal_aftap_awal" class="input-append date">
										<input type="text" id="tanggal_aftap_awal" name="tanggal_aftap_awal" class="input-tanggal input-tanggal-awal enter-cari" value="">
										<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
									</div>&nbsp;&nbsp;s/d&nbsp;
									<div id="date_tanggal_aftap_akhir" class="input-append date">
										<input type="text" id="tanggal_aftap_akhir" name="tanggal_aftap_akhir" class="input-tanggal input-tanggal-akhir enter-cari" value="">
										<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
									</div>
									&nbsp;<a class="btn-clear-form"><i class="fa fa-lg fa-close"></i></a>
								</td>
							</tr>
							<tr>
								<td>Tanggal Skrining</td>
								<td>
									<div id="date_tanggal_skrining_awal" class="input-append date">
										<input type="text" id="tanggal_skrining_awal" name="tanggal_skrining_awal" class="input-tanggal input-tanggal-awal enter-cari" value="">
										<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
									</div>&nbsp;&nbsp;s/d&nbsp;
									<div id="date_tanggal_skrining_akhir" class="input-append date">
										<input type="text" id="tanggal_skrining_akhir" name="tanggal_skrining_akhir" class="input-tanggal input-tanggal-akhir enter-cari" value="">
										<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
									</div>
									&nbsp;<a class="btn-clear-form"><i class="fa fa-lg fa-close"></i></a>
								</td>
							</tr>
							<tr>
								<td>Golongan Darah</td>
								<td>
									<select id="goldar" name="goldar"><?php echo $goldar?></select>
									&nbsp;<a class="btn-clear-form"><i class="fa fa-lg fa-close"></i></a>
								</td>
							</tr>
							<tr>
								<td>Rhesus</td>
								<td>
									<select id="rhesus" name="rhesus">
										<option value="">- SEMUA -</option>
										<option value="1">Positif</option>
										<option value="2">Negatif</option>
									</select>
									&nbsp;<a class="btn-clear-form"><i class="fa fa-lg fa-close"></i></a>
								</td>
							</tr>
						</table>
					</div>
					<div class="grup-col-sedang">
						<table width="100%">
							<tr>
								<td width="20%">Jenis Kelamin</td>
								<td width="80%">
									<select id="jenis_kelamin" name="jenis_kelamin">
										<option value="">- SEMUA -</option>
										<option value="L">Laki-Laki</option>
										<option value="P">Perempuan</option>
									</select>
									&nbsp;<a class="btn-clear-form"><i class="fa fa-lg fa-close"></i></a>
								</td>
							</tr>
							<tr>
								<td>Jenis Donor</td>
								<td>
									<select id="jenis_donor" name="jenis_donor">
										<option value="">- SEMUA -</option>
										<option value="1">Sukarela</option>
										<option value="2">Pengganti</option>
									</select>
									&nbsp;<a class="btn-clear-form"><i class="fa fa-lg fa-close"></i></a>
								</td>
							</tr>
							<tr>
								<td>Jenis Pendonor</td>
								<td>
									<select id="jenis_pendonor" name="jenis_pendonor">
										<option value="">- SEMUA -</option>
										<option value="1">Baru</option>
										<option value="2">Ulang</option>
									</select>
									&nbsp;<a class="btn-clear-form"><i class="fa fa-lg fa-close"></i></a>
								</td>
							</tr>
							<tr>
								<td>Usia</td>
								<td>
									<div class="input-append">
										<input type="number" id="usia_awal" name="usia_awal" class="input-usia input-usia-awal enter-cari" value="">
										<span class="add-on">th</span>
									</div>&nbsp;&nbsp;s/d&nbsp;
									<div class="input-append">
										<input type="number" id="usia_akhir" name="usia_akhir" class="input-usia input-usia-akhir enter-cari" value="">
										<span class="add-on">th</span>
									</div>
									&nbsp;<a class="btn-clear-form"><i class="fa fa-lg fa-close"></i></a>
								</td>
							</tr>
							<tr>
								<td>Jenis Darah</td>
								<td>
									<label class="checkbox" style="width: 25%;">
										<input id="is_wb_semua" type="radio" name="is_wb" value="" checked>&nbsp;Semua
									</label>
									<label class="checkbox" style="width: 20%;">
										<input id="is_wb_ya" type="radio" name="is_wb" value="1">&nbsp;WB
									</label>
									<label class="checkbox" style="width: 20%;">
										<input id="is_wb_tidak" type="radio" name="is_wb" value="2">&nbsp;Selain WB
									</label>
								</td>
							</tr>
							<tr>
								<td>Apheresis</td>
								<td>
									<label class="checkbox" style="width: 25%;">
										<input id="is_apheresis_semua" type="radio" name="is_apheresis" value="" checked>&nbsp;Semua
									</label>
									<label class="checkbox" style="width: 20%;">
										<input id="is_apheresis_ya" type="radio" name="is_apheresis" value="1">&nbsp;Ya
									</label>
									<label class="checkbox" style="width: 20%;">
										<input id="is_apheresis_tidak" type="radio" name="is_apheresis" value="2">&nbsp;Tidak
									</label>
								</td>
							</tr>
							<tr>
								<td>Sampling Aphe</td>
								<td>
									<label class="checkbox" style="width: 25%;">
										<input id="is_sampling_aphe_semua" type="radio" name="is_sampling_aphe" value="" checked>&nbsp;Semua
									</label>
									<label class="checkbox" style="width: 20%;">
										<input id="is_sampling_aphe_tidak" type="radio" name="is_sampling_aphe" value="2">&nbsp;Ya
									</label>
									<label class="checkbox" style="width: 20%;">
										<input id="is_sampling_aphe_ya" type="radio" name="is_sampling_aphe" value="1">&nbsp;Tidak
									</label>
								</td>
							</tr>
						</table>
					</div>
					<div class="grup-col-sedang">
						<table width="100%">
							<tr>
								<td width="20%">No. Kartu Donor</td>
								<td width="80%">
									<input type="text" id="no_kartu" name="no_kartu" class="enter-cari">
									&nbsp;<a class="btn-clear-form"><i class="fa fa-lg fa-close"></i></a>
								</td>
							</tr>
							<tr>
								<td width="20%">No. Barcode</td>
								<td width="80%">
									<input type="text" id="no_barcode" name="no_barcode" class="enter-cari">
									&nbsp;<a class="btn-clear-form"><i class="fa fa-lg fa-close"></i></a>
								</td>
							</tr>
							<tr>
								<td>No. Kantong</td>
								<td>
									<input type="text" id="no_kantong" name="no_kantong" class="enter-cari">
									&nbsp;<a class="btn-clear-form"><i class="fa fa-lg fa-close"></i></a>
								</td>
							</tr>
							<tr>
								<td>Chlia</td>
								<td>
									<label class="checkbox">
										<input id="is_chlia_semua" type="radio" name="is_chlia" value="" checked>&nbsp;Semua
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_chlia_ya" type="radio" name="is_chlia" value="1">&nbsp;Ya
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_chlia_tidak" type="radio" name="is_chlia" value="2">&nbsp;Tidak
									</label>
								</td>
							</tr>
							<tr>
								<td>Ultrio</td>
								<td>
									<label class="checkbox">
										<input id="is_utrio_semua" type="radio" name="is_utrio" value="" checked>&nbsp;Semua
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_utrio_ya" type="radio" name="is_utrio" value="1">&nbsp;Ya
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_utrio_tidak" type="radio" name="is_utrio" value="2">&nbsp;Tidak
									</label>
								</td>
							</tr>
							<tr>
								<td>Diterima Aftap</td>
								<td>
									<label class="checkbox">
										<input id="is_penerimaan_aftap_semua" type="radio" name="is_penerimaan_aftap" value="" checked>&nbsp;Semua
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_penerimaan_aftap_ya" type="radio" name="is_penerimaan_aftap" value="1">&nbsp;Ya
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_penerimaan_aftap_tidak" type="radio" name="is_penerimaan_aftap" value="2">&nbsp;Tidak
									</label>
								</td>
							</tr>
							<tr>
								<td>Cekal IMLTD</td>
								<td>
									<label class="checkbox">
										<input id="is_cekal_imltd_semua" type="radio" name="is_cekal_imltd" value="" checked>&nbsp;Semua
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_cekal_imltd_ya" type="radio" name="is_cekal_imltd" value="1">&nbsp;Ya
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_cekal_imltd_tidak" type="radio" name="is_cekal_imltd" value="2">&nbsp;Tidak
									</label>
								</td>
							</tr>
						</table>
					</div>
					<div class="grup-col-sedang">
						<table width="100%">
							<tr>
								<td>HBsAg Reaktif</td>
								<td>
									<label class="checkbox">
										<input id="is_hbsag_reaktif_semua" type="radio" name="is_hbsag_reaktif" value="" checked>&nbsp;Semua
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_hbsag_reaktif_ya" type="radio" name="is_hbsag_reaktif" value="1">&nbsp;Ya
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_hbsag_reaktif_tidak" type="radio" name="is_hbsag_reaktif" value="2">&nbsp;Tidak
									</label>
								</td>
							</tr>
							<tr>
								<td>HCV Reaktif</td>
								<td>
									<label class="checkbox">
										<input id="is_hcv_reaktif_semua" type="radio" name="is_hcv_reaktif" value="" checked>&nbsp;Semua
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_hcv_reaktif_ya" type="radio" name="is_hcv_reaktif" value="1">&nbsp;Ya
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_hcv_reaktif_tidak" type="radio" name="is_hcv_reaktif" value="2">&nbsp;Tidak
									</label>
								</td>
							</tr>
							<tr>
								<td>HIV Reaktif</td>
								<td>
									<label class="checkbox">
										<input id="is_hiv_reaktif_semua" type="radio" name="is_hiv_reaktif" value="" checked>&nbsp;Semua
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_hiv_reaktif_ya" type="radio" name="is_hiv_reaktif" value="1">&nbsp;Ya
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_hiv_reaktif_tidak" type="radio" name="is_hiv_reaktif" value="2">&nbsp;Tidak
									</label>
								</td>
							</tr>
							<tr>
								<td>Sifilis Reaktif</td>
								<td>
									<label class="checkbox">
										<input id="is_sifilis_reaktif_semua" type="radio" name="is_sifilis_reaktif" value="" checked>&nbsp;Semua
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_sifilis_reaktif_ya" type="radio" name="is_sifilis_reaktif" value="1">&nbsp;Ya
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_sifilis_reaktif_tidak" type="radio" name="is_sifilis_reaktif" value="2">&nbsp;Tidak
									</label>
								</td>
							</tr>
							<tr>
								<td colspan="2" style="text-align: left;">
									<button type="button" class="btn btn-lg btn-info" id="btn_cari"><i class="fa fa-lg fa-search"></i>&nbsp;CARI</button>
								</td>
							</tr>
						</table>
					</div>
					<div class="grup-col-sedang">
						<table width="100%">
							<tr>
								<td>Duplo HBsAg Reaktif</td>
								<td>
									<label class="checkbox">
										<input id="is_duplo_hbsag_reaktif_semua" type="radio" name="is_duplo_hbsag_reaktif" value="" checked>&nbsp;Semua
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_duplo_hbsag_reaktif_ya" type="radio" name="is_duplo_hbsag_reaktif" value="1">&nbsp;Ya
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_duplo_hbsag_reaktif_tidak" type="radio" name="is_duplo_hbsag_reaktif" value="2">&nbsp;Tidak
									</label>
								</td>
							</tr>
							<tr>
								<td>Duplo HCV Reaktif</td>
								<td>
									<label class="checkbox">
										<input id="is_duplo_hcv_reaktif_semua" type="radio" name="is_duplo_hcv_reaktif" value="" checked>&nbsp;Semua
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_duplo_hcv_reaktif_ya" type="radio" name="is_duplo_hcv_reaktif" value="1">&nbsp;Ya
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_duplo_hcv_reaktif_tidak" type="radio" name="is_duplo_hcv_reaktif" value="2">&nbsp;Tidak
									</label>
								</td>
							</tr>
							<tr>
								<td>Duplo HIV Reaktif</td>
								<td>
									<label class="checkbox">
										<input id="is_duplo_hiv_reaktif_semua" type="radio" name="is_duplo_hiv_reaktif" value="" checked>&nbsp;Semua
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_duplo_hiv_reaktif_ya" type="radio" name="is_duplo_hiv_reaktif" value="1">&nbsp;Ya
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_duplo_hiv_reaktif_tidak" type="radio" name="is_duplo_hiv_reaktif" value="2">&nbsp;Tidak
									</label>
								</td>
							</tr>
							<tr>
								<td>Duplo Sifilis Reaktif</td>
								<td>
									<label class="checkbox">
										<input id="is_duplo_sifilis_reaktif_semua" type="radio" name="is_duplo_sifilis_reaktif" value="" checked>&nbsp;Semua
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_duplo_sifilis_reaktif_ya" type="radio" name="is_duplo_sifilis_reaktif" value="1">&nbsp;Ya
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_duplo_sifilis_reaktif_tidak" type="radio" name="is_duplo_sifilis_reaktif" value="2">&nbsp;Tidak
									</label>
								</td>
							</tr>
						</table>
					</div>
					<div class="grup-col-sedang">
						<table width="100%">
							<tr>
								<td>dHBV Reaktif</td>
								<td>
									<label class="checkbox">
										<input id="is_dhbv_reaktif_semua" type="radio" name="is_dhbv_reaktif" value="" checked>&nbsp;Semua
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_dhbv_reaktif_ya" type="radio" name="is_dhbv_reaktif" value="1">&nbsp;Ya
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_dhbv_reaktif_tidak" type="radio" name="is_dhbv_reaktif" value="2">&nbsp;Tidak
									</label>
								</td>
							</tr>
							<tr>
								<td>dHCV Reaktif</td>
								<td>
									<label class="checkbox">
										<input id="is_dhcv_reaktif_semua" type="radio" name="is_dhcv_reaktif" value="" checked>&nbsp;Semua
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_dhcv_reaktif_ya" type="radio" name="is_dhcv_reaktif" value="1">&nbsp;Ya
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_dhcv_reaktif_tidak" type="radio" name="is_dhcv_reaktif" value="2">&nbsp;Tidak
									</label>
								</td>
							</tr>
							<tr>
								<td>dHIV Reaktif</td>
								<td>
									<label class="checkbox">
										<input id="is_dhiv_reaktif_semua" type="radio" name="is_dhiv_reaktif" value="" checked>&nbsp;Semua
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_dhiv_reaktif_ya" type="radio" name="is_dhiv_reaktif" value="1">&nbsp;Ya
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_dhiv_reaktif_tidak" type="radio" name="is_dhiv_reaktif" value="2">&nbsp;Tidak
									</label>
								</td>
							</tr>
							<tr>
								<td>Ultrio Reaktif</td>
								<td>
									<label class="checkbox">
										<input id="is_utrio_reaktif_semua" type="radio" name="is_utrio_reaktif" value="" checked>&nbsp;Semua
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_utrio_reaktif_ya" type="radio" name="is_utrio_reaktif" value="1">&nbsp;Ya
									</label>&nbsp;&nbsp;&nbsp;&nbsp;
									<label class="checkbox">
										<input id="is_utrio_reaktif_tidak" type="radio" name="is_utrio_reaktif" value="2">&nbsp;Tidak
									</label>
								</td>
							</tr>
						</table>
					</div>
				</form>
			</div>
			<div class="row-fluid wrapper-judul">
				<h4 class="judul">LAPORAN HASIL UJI SARING IMLTD</h4>
				<a href="#" onclick="export_excel(this,'tabel_laporan','laporan_hasil_uji_saring_imltd')">
					<div class="btn-group pull-right" style="margin-top: 5px; margin-right: 5px;">
						<button type="button" class="btn btn-lg btn-success" id="btn_download">
							<i class="fa fa-lg fa-download"></i>&nbsp;DOWNLOAD
						</button>
					</div>
				</a>
			</div>
			<div class="row-fluid" style="margin-bottom: 5px;">
				<div class="table table-hover">
					<table id="tabel_laporan">
						<thead>
							<tr>
								<th rowspan="2">No.</th>
								<th rowspan="2">Tgl. Aftap</th>
								<th rowspan="2">Tgl. Aftap Sort</th>
								<th rowspan="2">Tgl. Skrining</th>
								<th rowspan="2">Tgl. Skrining Sort</th>
								<th rowspan="2">No. Kartu</th>
								<th rowspan="2">No. Barcode</th>
								<th rowspan="2">No. Kantong</th>
								<th rowspan="2">Goldar</th>
								<th rowspan="2">L/P</th>
								<th rowspan="2">Usia<br>(th)</th>
								<th rowspan="2">HbsAg</th>
								<th rowspan="2">HCV</th>
								<th rowspan="2">HIV</th>
								<th rowspan="2">Sifilis</th>
								<th rowspan="1" colspan="2">Duplo HbsAg</th>
								<th rowspan="1" colspan="2">Duplo HCV</th>
								<th rowspan="1" colspan="2">Duplo HIV</th>
								<th rowspan="1" colspan="2">Duplo Sifilis</th>
								<th rowspan="2">Ultrio</th>
								<th rowspan="2">dHBV</th>
								<th rowspan="2">dHCV</th>
								<th rowspan="2">dHIV</th>
							</tr>
							<tr>
								<th>Selang 1</th>
								<th>Selang 2</th>
								<th>Selang 1</th>
								<th>Selang 2</th>
								<th>Selang 1</th>
								<th>Selang 2</th>
								<th>Selang 1</th>
								<th>Selang 2</th>
							</tr>
						</thead>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading-notif" class="label label-important">Loading ...</span>
	</div>
</div>

<script type="text/javascript">
	let tabel_laporan;
	let ajax_download;
	
	$(document).ready(function() {
		$('.date').datetimepicker({
			language: 'pt-BR',
			format: 'dd-MM-yyyy hh:mm:ss',
			pickTime: true,
			autoclose: true
		});

		$('#tanggal_aftap_awal').val('<?php echo date('d-m-Y') ?>' + ' 00:00:00');
		$('#tanggal_aftap_akhir').val('<?php echo date('d-m-Y') ?>' + ' 23:59:59');

		$('#tanggal_aftap_awal').inputmask({mask: 'd-m-y h:s:s'});
		$('#tanggal_aftap_akhir').inputmask({mask: 'd-m-y h:s:s'});
		$('#tanggal_skrining_awal').inputmask({mask: 'd-m-y h:s:s'});
		$('#tanggal_skrining_akhir').inputmask({mask: 'd-m-y h:s:s'});

		$(document).on('click', '.btn-clear-form', function() {
			$(this).closest('tr').find('input, select').val('');
		});

		$(document).on('click', '#btn_cari', function() {
			cari_laporan();
		});

		tabel_laporan = $('#tabel_laporan').DataTable({
			scrollY: '400px',
			scrollX: true,
			lengthMenu: [100, 250, 500],
			pagingType: 'full_numbers',
			// lfrtip
			dom: 'rt<"bottom"il<"right"p>>',
			orderable: true,
			searching: false,
			info: true,
			columnDefs: [
				{targets: [1], orderData: [2]},
				{targets: [3], orderData: [4]}
			],
			columns: [
				{data: null, name: 'no', className: 'col-center nowrap', orderable: false},
				{data: 'tgl_aftap', className: 'tgl_aftap col-center nowrap'},
				{data: 'tgl_aftap_sort', className: 'tgl_aftap_sort col-center nowrap', visible: false},
				{data: 'tgl_skrining', className: 'tgl_skrining col-center nowrap'},
				{data: 'tgl_skrining_sort', className: 'tgl_skrining_sort col-center nowrap', visible: false},
				{data: 'no_kartu', className: 'no_kartu col-center nowrap'},
				{data: 'no_barcode', className: 'no_barcode col-center nowrap'},
				{data: 'no_kantong', className: 'no_kantong col-center nowrap'},
				{data: 'goldar_rhesus', className: 'goldar_rhesus col-center nowrap'},
				{data: 'gender', className: 'gender col-center nowrap'},
				{data: 'usia', className: 'usia col-center nowrap'},
				{data: 'hbsag_skrining', className: 'hbsag_skrining col-center nowrap', orderable: false},
				{data: 'hcv_skrining', className: 'hcv_skrining col-center nowrap', orderable: false},
				{data: 'hiv_skrining', className: 'hiv_skrining col-center nowrap', orderable: false},
				{data: 'sifilis_skrining', className: 'sifilis_skrining col-center nowrap', orderable: false},
				{data: 'hbsag_selang1', className: 'hbsag_selang1 col-center nowrap', orderable: false},
				{data: 'hbsag_selang2', className: 'hbsag_selang2 col-center nowrap', orderable: false},
				{data: 'hcv_selang1', className: 'hcv_selang1 col-center nowrap', orderable: false},
				{data: 'hcv_selang2', className: 'hcv_selang2 col-center nowrap', orderable: false},
				{data: 'hiv_selang1', className: 'hiv_selang1 col-center nowrap', orderable: false},
				{data: 'hiv_selang2', className: 'hiv_selang2 col-center nowrap', orderable: false},
				{data: 'sifilis_selang1', className: 'sifilis_selang1 col-center nowrap', orderable: false},
				{data: 'sifilis_selang2', className: 'sifilis_selang2 col-center nowrap', orderable: false},
				{data: 'utrio_skrining', className: 'utrio_skrining col-center nowrap', orderable: false},
				{data: 'dhbv_skrining', className: 'dhbv_skrining col-center nowrap', orderable: false},
				{data: 'dhcv_skrining', className: 'dhcv_skrining col-center nowrap', orderable: false},
				{data: 'dhiv_skrining', className: 'dhiv_skrining col-center nowrap', orderable: false}
			],
			rowCallback: function(row, data, index) {
				var page_info = tabel_laporan.page.info();
				var page = page_info.page;
				var start = page_info.start;
				var no = start + index + 1;
				$(row).find('td:eq(0)').html(no);
				$(row).find('td:eq(9)').addClass(coloring_callback(data.hbsag_skrining));
				$(row).find('td:eq(10)').addClass(coloring_callback(data.hcv_skrining));
				$(row).find('td:eq(11)').addClass(coloring_callback(data.hiv_skrining));
				$(row).find('td:eq(12)').addClass(coloring_callback(data.sifilis_skrining));
				$(row).find('td:eq(13)').addClass(coloring_callback(data.hbsag_selang1));
				$(row).find('td:eq(14)').addClass(coloring_callback(data.hbsag_selang2));
				$(row).find('td:eq(15)').addClass(coloring_callback(data.hcv_selang1));
				$(row).find('td:eq(16)').addClass(coloring_callback(data.hcv_selang2));
				$(row).find('td:eq(17)').addClass(coloring_callback(data.hiv_selang1));
				$(row).find('td:eq(18)').addClass(coloring_callback(data.hiv_selang2));
				$(row).find('td:eq(19)').addClass(coloring_callback(data.sifilis_selang1));
				$(row).find('td:eq(20)').addClass(coloring_callback(data.sifilis_selang2));
				$(row).find('td:eq(21)').addClass(coloring_callback(data.utrio_skrining));
				$(row).find('td:eq(22)').addClass(coloring_callback(data.dhbv_skrining));
				$(row).find('td:eq(23)').addClass(coloring_callback(data.dhcv_skrining));
				$(row).find('td:eq(24)').addClass(coloring_callback(data.dhiv_skrining));
			}
		});

		$(document).on('keypress', '.enter-cari', function(e) {
			let key = e.which;
			if (key === 13) {
				cari_laporan();
			}
		});
	})

	function coloring_callback(value) {
		let value_float = parseFloat(value);
		let class_name = '';
		if (value_float < 0.5) {
			class_name = 'bg_lime';
		} else if (value_float >= 0.5 && value_float <= 0.8) {
			class_name = 'bg_yellow';
		} else if (value_float > 0.8) {
			class_name = 'bg_tomato';
		}
		return class_name;
	}

	function cari_laporan() {
		$.ajax({
			url: "<?php echo site_url('uptd/laporan_hasil_uji_saring_imltd/load_laporan'); ?>",
			type: 'post',
			dataType: 'json',
			data: $('#form_filter').serializeObject(),
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				if (response.status) {
					tabel_laporan.clear().draw();
					tabel_laporan.rows.add(response.data).draw();
					tabel_laporan.columns.adjust();
				} else {
					bootbox.alert(response.msg);
				}
			},
			error: function () {
				bootbox.alert('Terjadi kesalahan.');
				$('#loading').modal('hide');
			},
			complete: function () {
				$('#loading').modal('hide');
			}
		});
	}

	function export_excel(button, idTabel, fileName) {
		export_csv();

		/* let html = document.getElementById(idTabel).outerHTML;
		let html1 = html.replace(/th style="text-align: left/g, 'th style="text-align: center');
		let html2 = html1.replace(/th style="text-align: right/g, 'th style="text-align: center');
		let url = 'data:application/vnd.ms-excel,' + escape(html2); 
		button.setAttribute('href', url);
		button.setAttribute('download', fileName + '.xls');
		return false; */
	}

	function export_csv() {
		var dataform = $('#form_filter').serializeObject();
		if (ajax_download) {
			ajax_download.abort();
		}
		ajax_download = $.ajax({
			url: "<?php echo site_url('uptd/laporan_hasil_uji_saring_imltd/download_csv') ?>",
			type: 'post',
			dataType: 'json',
			data: dataform,
			beforeSend: function() {
				$('#loading').modal('show');
			}
		})
		.done(function(response) {
			if (response.status) {
				download_file(response.file_url, response.file_name)
			} else {
				bootbox.alert('Terjadi error saat mendownload.');
			}
			$('#loading').modal('hide');
		});
	}

	function download_file(file_url, file_name) {
		var a = document.createElement('a');
		a.setAttribute('download', file_name);
		a.href = file_url;
		a.click();
		if (typeof file_name == 'string') {
			unlink_file(file_name);
		}
	}

	function unlink_file(file_name) {
		$.ajax({
			url: "<?php echo site_url('uptd/laporan_hasil_uji_saring_imltd/unlink') ?>",
			type: 'post',
			dataType: 'json',
			data: {file_name: file_name}
		})
		.done(function(response) {
			console.log('File temporary ' + file_name + ' berhasil dihapus');
		})
		.fail(function() {
			console.log('Terjadi error saat menghapus temporary. Harap hubungi administrator IT.');
		})
		.always(function() {
		});
	} 
</script>