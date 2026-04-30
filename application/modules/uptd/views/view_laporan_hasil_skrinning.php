<style>
	#main-window-container {
		width: 85%;
	}
	.add-on{
		margin-top: 0px !important;
	}
	div.wrapper-judul{
		background-color: #333;
		color:#FFFFFF;
		margin: 0px;
		text-align: justify;
		width: 100%;
	}
	h4.judul{
		display: inline-block;
		margin: 10px;
		padding: 0px;
		color: #FFFFFF;
	}
	#divContentLaporan{
		color: #000000;
	}
	.reactive{background-color: #DE9090;}
	.input-tanggal {
		width: 105px;
	}
	#formCari td {
		white-space: nowrap !important;
	}
	.fixed-table-container {
		background-color: #FFFFFF !important;
	}
	th{
		text-align: center !important;
		vertical-align: middle !important;
	}
	#tableLaporanHasilChlia_wrapper .dataTables_length, #tableLaporanHasilNat_wrapper .dataTables_length {
		padding-top: 0.25em !important;
		margin-left: 50px;
	}
	#tableLaporanHasilChlia_wrapper .dataTables_length select, #tableLaporanHasilNat_wrapper .dataTables_length select {
		width: 75px !important;
	}
	.nowrap {
		white-space: nowrap !important;
	}
	.col-left {
		text-align: left !important;
	}
	.col-center {
		text-align: center !important;
	}
	.col-right {
		text-align: right !important;
	}
	td.is-green {
		background-color: lime;
	}
	td.is-red {
		background-color: red;
	}
	td.is-yellow {
		background-color: yellow;
	}

</style>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
	</div>
</div>
<div class="row-fluid">
	<span class="blinker right"><?php echo $title ?></span>
</div>
<br>
<div id="divContentLaporan" class="well">
	<div class="bs-docs-example" style="margin: 0px;">
		<div class="row-fluid">
			<legend><h4>FILTER PENCARIAN</h4></legend>
			<form id="formCari" method="POST">
				<div class="span5">
					<table>
						<tr>
							<td style="width: 100px;"><label for="cbxNoBarcode"><input type="checkbox" id="cbxMetode"  checked disabled />&nbsp;Metode</label></td>
							<td><select id="selectMetode" name="selectMetode" class="input-large">
								<option value="1">Metode CHLIA</option><option value="2">Metode NAT</option>
							</select>
							</td>
						</tr>
						<tr>
							<td><label for="cbxTglSkrinning"><input type="checkbox" id="cbxTglSkrinning" name="cbxTglSkrinning" />&nbsp;Tgl. Skrining</label></td>
							<td>
								<div id="dateTglAwalSkrinning" class="input-append date">
									<input type="text" id="inputTglAwalSkrinning" name="inputTglAwalSkrinning" class="input-tanggal" data-format="dd-MM-yyyy hh:mm:ss"/>
									<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
								</div> &nbsp;s/d
								<div id="dateTglAkhirSkrinning" class="input-append date">
									<input type="text" id="inputTglAkhirSkrinning" name="inputTglAkhirSkrinning" class="input-tanggal" data-format="dd-MM-yyyy hh:mm:ss"/>
									<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
								</div>
							</td>
						</tr>
						<tr>
							<td><label for="cbxTglPenerimaan"><input type="checkbox" id="cbxTglPenerimaan" name="cbxTglPenerimaan" />&nbsp;Tgl. Aftap</label></td>
							<td>
								<div id="dateTglAwalPenerimaan" class="input-append date">
									<input type="text" id="inputTglAwalPenerimaan" name="inputTglAwalPenerimaan" class="input-tanggal" data-format="dd-MM-yyyy hh:mm:ss"/>
									<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
								</div> &nbsp;s/d
								<div id="dateTglAkhirPenerimaan" class="input-append date">
									<input type="text" id="inputTglAkhirPenerimaan" name="inputTglAkhirPenerimaan" class="input-tanggal" data-format="dd-MM-yyyy hh:mm:ss"/>
									<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
								</div>
							</td>
						</tr>
						<tr>
							<td><label for="cbxNoBarcode"><input type="checkbox" id="cbxNoBarcode" />&nbsp;No. Barcode</label></td>
							<td><input type="text" id="inputNoBarcode" name="inputNoBarcode" class="input-large"/></td>
						</tr>
						<tr>
							<td><label for="cbxNoKantongDonor"><input type="checkbox" id="cbxNoKantongDonor" />&nbsp;No. Kantong</label></td>
							<td><input type="text" id="inputNoKantongDonor" name="inputNoKantongDonor" class="input-large"/></td>
						</tr>
					</table>
				</div>
				<div class="span4">
					<div class="span6">
						<table>
							<tr>
								<td><input type="checkbox" id="cbxHasilReactive" name="inputHasilReactive" checked></td>
								<td><label for="cbxHasilReactive">&nbsp;Hasil Reaktif</label></td>
							</tr>
							<tr>
								<td><input type="checkbox" id="cbxHasilNonReactive" name="inputHasilNonReactive" checked></td>
								<td><label for="cbxHasilNonReactive">&nbsp;Hasil Tidak Reaktif</label></td>
							</tr>
							<tr>
								<td><input type="checkbox" id="cbxIsCekalImltd" name="inputIsCekalImltd" checked></td>
								<td><label for="cbxIsCekalImltd">&nbsp;Cekal IMLTD</label></td>
							</tr>
							<tr>
								<td><input type="checkbox" id="cbxIsTidakCekalImltd" name="inputIsTidakCekalImltd" checked></td>
								<td><label for="cbxIsTidakCekalImltd">&nbsp;Tidak Cekal IMLTD</label></td>
							</tr>
							<tr>
								<td><input type="checkbox" id="cbxIsDiterimaAftap" name="inputIsDiterimaAftap" checked></td>
								<td><label for="cbxIsDiterimaAftap">&nbsp;Diterima Aftap</label></td>
							</tr>
							<tr>
								<td><input type="checkbox" id="cbxIsTidakDiterimaAftap" name="inputIsTidakDiterimaAftap" checked></td>
								<td><label for="cbxIsTidakDiterimaAftap">&nbsp;Tidak Diterima Aftap</label></td>
							</tr>
						</table>
					</div>
					<div class="span6">
						<table>
							<tr>
								<td><input type="checkbox" id="cbxIsApheresis" name="inputIsApheresis" checked></td>
								<td><label for="cbxIsApheresis">&nbsp;Apheresis</label></td>
							</tr>
							<tr>
								<td><input type="checkbox" id="cbxIsNotApheresis" name="inputIsNotApheresis" checked></td>
								<td><label for="cbxIsNotApheresis">&nbsp;Non Apheresis</label></td>
							</tr>
							<tr>
								<td><input type="checkbox" id="cbxIsWb" name="inputIsWb" checked></td>
								<td><label for="cbxIsWb">&nbsp;WB</label></td>
							</tr>
							<tr>
								<td><input type="checkbox" id="cbxIsNonWb" name="inputIsNonWb" checked></td>
								<td><label for="cbxIsNonWb">&nbsp;Non WB</label></td>
							</tr>
							<tr>
								<td><input type="checkbox" id="cbxIsNoKantongIsi" name="inputIsNoKantongIsi" checked></td>
								<td><label for="cbxIsNoKantongIsi">&nbsp;No. Kantong Isi</label></td>
							</tr>
							<tr>
								<td><input type="checkbox" id="cbxIsNoKantongKosong" name="inputIsNoKantongKosong" checked></td>
								<td><label for="cbxIsNoKantongKosong">&nbsp;No. Kantong Kosong</label></td>
							</tr>
						</table>
					</div>
				</div>
				<div class="span3">
					<table>
						<!-- <tr>
							<td style="width: 100px;"><label for="cbxNoKartuDonor"><input type="checkbox" id="cbxNoKartuDonor" />&nbsp;No.Kartu Donor</label></td>
							<td><input type="text" id="inputNoKartuDonor" name="inputNoKartuDonor" class="input-large"/></td>
						</tr>
						<tr>
							<td><label for="cbxNamaDonor"><input type="checkbox" id="cbxNamaDonor" />&nbsp;Nama Donor</label></td>
							<td><input type="text" id="inputNamaDonor" name="inputNamaDonor" class="input-large"/></td>
						</tr>
						<tr>
							<td><label for="cbxAlamatDonor"><input type="checkbox" id="cbxAlamatDonor" />&nbsp;Alamat</label></td>
							<td><input type="text" id="inputAlamatDonor" name="inputAlamatDonor" class="input-large"/></td>
						</tr> -->
						<tr><td>&nbsp;</td><td>&nbsp;</td></tr>
						<tr><td>&nbsp;</td><td>&nbsp;</td></tr>
						<tr><td>&nbsp;</td><td>&nbsp;</td></tr>
						<tr><td>&nbsp;</td><td>&nbsp;</td></tr>
						<tr><td>&nbsp;</td><td>&nbsp;</td></tr>
						<tr><td>&nbsp;</td><td>&nbsp;</td></tr>
						<tr>
							<td colspan="2">
								<div class="btn-group">
									<button type="button" id="btnRefresh" class="btn btn-success"><i class="icon-white icon-refresh"></i>Refresh</button>
									<button type="button" id="btnExcel" class="btn btn-inverse"><i class="icon-white icon-download-alt"></i>Download</button>
									<button type="submit" id="btnCari" class="btn btn-info"><i class="icon-white icon-search"></i>Cari</button>
								</div>
							</td>
						</tr>
					</table>	
				</div>
			</form>
		</div>
		<div class="row-fluid wrapper-judul">
			<h4 class="judul"><?php echo $title; ?></h4>
		</div>
		<div class="row-fluid">
			<div id="chlia">
				<div class="table table-hover">
					<table id="tableLaporanHasilChlia" width="100%">
						<thead>
							<tr>
								<th rowspan="2">NO.</th>
								<th rowspan="2">TGL. AFTAP</th>
								<th rowspan="2">TGL. AFTAP SORT</th>
								<th rowspan="2">TGL. SKRINING</th>
								<th rowspan="2">TGL. SKRINING SORT</th>
								<th rowspan="2">NO. BARCODE</th>
								<th rowspan="2">NO. KANTONG</th>
								<th rowspan="2">GOLDAR</th>
								<th rowspan="1" colspan="2">SIFILIS</th>
								<th rowspan="1" colspan="2">HBsAg</th>
								<th rowspan="1" colspan="2">ANTI HCV</th>
								<th rowspan="1" colspan="2">HIV Ab/Ab</th>
								<th rowspan="2">DIPERIKSA<br>OLEH</th>
								<!-- <th rowspan="2">DICEK<br>OLEH</th> -->
							</tr>
							<tr>
								<th>S/CO</th>
								<th>HASIL</th>
								<th>S/CO</th>
								<th>HASIL</th>
								<th>S/CO</th>
								<th>HASIL</th>
								<th>S/CO</th>
								<th>HASIL</th>
							</tr>
						</thead>
					</table>
				</div>
			</div>
			<div id="nat">
				<div class="table table-hover">
					<table id="tableLaporanHasilNat" width="100%">
						<thead>
							<tr>
								<th rowspan="2">NO.</th>
								<th rowspan="2">TGL. AFTAP</th>
								<th rowspan="2">TGL. AFTAP SORT</th>
								<th rowspan="2">TGL. SKRINING</th>
								<th rowspan="2">TGL. SKRINING SORT</th>
								<th rowspan="2">NO. BARCODE</th>
								<th rowspan="2">NO. KANTONG</th>
								<th rowspan="2">GOLDAR</th>
								<th rowspan="1" colspan="2">Ultrio Elite</th>
								<th rowspan="1" colspan="2">dHIV</th>
								<th rowspan="1" colspan="2">dHBV</th>
								<th rowspan="1" colspan="2">dHCV</th>
								<th rowspan="2">DIPERIKSA<br>OLEH</th>
								<!-- <th rowspan="2">DICEK<br>OLEH</th> -->
							</tr>
							<tr>
								<th>S/CO</th>
								<th>HASIL</th>
								<th>S/CO</th>
								<th>HASIL</th>
								<th>S/CO</th>
								<th>HASIL</th>
								<th>S/CO</th>
								<th>HASIL</th>
							</tr>
						</thead>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global_pelayanan.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>

<script>
	let ajax_download;
	let tableLaporanHasilChlia;
	let tableLaporanHasilNat;

	$(document).ready(function () {
		declareTable();

		checkMetode();

		$('#dateTglAwalSkrinning, #dateTglAkhirSkrinning, #dateTglAwalPenerimaan, #dateTglAkhirPenerimaan').datetimepicker({
			language: 'pt-BR',
			autoclose: true,
			format: 'dd-MM-yyyy hh:mm:ss',
			endDate: new Date(),
			pickTime: true
		});

		$('#cbxTglSkrinning').prop('checked', true);

		$('#inputTglAwalSkrinning, #inputTglAkhirSkrinning, #inputTglAwalPenerimaan, #inputTglAkhirPenerimaan').val(getServerDate() + ' 00:00:00');

		$('#formCari').validate({
			submitHandler: function (form) {
				load_data();
				return  false;
			}
		});

		$(document).on('change', '#selectMetode', function () {
			checkMetode();
		});

		$(document).on('focus', '#inputTglAwalSkrinning, #inputTglAkhirSkrinning, #inputTglAwalPenerimaan, #inputTglAkhirPenerimaan', function () {
			$(this).mask("99-99-9999 99:99:99");
		});

		$(document).on('change', '#cbxTglSkrinning', function () {
			if ($(this).is(':checked')) {
				$('#inputTglAwalSkrinning, #inputTglAkhirSkrinning').val(getServerDate() + ' 00:00:00');
			} else {
				$('#inputTglAwalSkrinning, #inputTglAkhirSkrinning').val('');
			}
		});

		$(document).on('change', '#cbxTglPenerimaan', function () {
			if ($(this).is(':checked')) {
				$('#inputTglAwalPenerimaan, #inputTglAkhirPenerimaan').val(getServerDate() + ' 00:00:00');
			} else {
				$('#inputTglAwalPenerimaan, #inputTglAkhirPenerimaan').val('');
			}
		});

		$(document).on('change', '#cbxNoBarcode', function () {
			if ($(this).is(':checked')) {
				$('#inputNoBarcode').focus();
			} else {
				$('#inputNoBarcode').val('');
			}
		});

		$(document).on('change', '#cbxNoKantongDonor', function () {
			if ($(this).is(':checked')) {
				$('#inputNoKantongDonor').focus();
			} else {
				$('#inputNoKantongDonor').val('');
			}
		});
		$(document).on('change', '#cbxNoKartuDonor', function () {
			if ($(this).is(':checked')) {
				$('#inputNoKartuDonor').focus();
			} else {
				$('#inputNoKartuDonor').val('');
			}
		});

		$(document).on('change', '#cbxNamaDonor', function () {
			if ($(this).is(':checked')) {
				$('#inputNamaDonor').focus();
			} else {
				$('#inputNamaDonor').val('');
			}
		});

		$(document).on('change', '#cbxAlamatDonor', function () {
			if ($(this).is(':checked')) {
				$('#inputAlamatDonor').focus();
			} else {
				$('#inputAlamatDonor').val('');
			}
		});

		$(document).on('focus', '#inputNoBarcode', function () {
			$('#cbxNoBarcode').prop('checked', true);
		});

		$(document).on('focus', '#inputNoKantongDonor', function () {
			$('#cbxNoKantongDonor').prop('checked', true);
		});

		$(document).on('focus', '#inputNoKartuDonor', function () {
			$('#cbxNoKartuDonor').prop('checked', true);
		});

		$(document).on('focus', '#inputNamaDonor', function () {
			$('#cbxNamaDonor').prop('checked', true);
		});

		$(document).on('focus', '#inputAlamatDonor', function () {
			$('#cbxAlamatDonor').prop('checked', true);
		});

		$(document).on('blur', '#inputNoBarcode', function () {
			if ($(this).val() === '') {
				$('#cbxNoBarcode').prop('checked', false);
			}
		});

		$(document).on('blur', '#inputNoKantongDonor', function () {
			if ($(this).val() === '') {
				$('#cbxNoKantongDonor').prop('checked', false);
			}
		});

		$(document).on('blur', '#inputNoKartuDonor', function () {
			if ($(this).val() === '') {
				$('#cbxNoKartuDonor').prop('checked', false);
			}
		});

		$(document).on('blur', '#inputNamaDonor', function () {
			if ($(this).val() === '') {
				$('#cbxNamaDonor').prop('checked', false);
			}
		});

		$(document).on('blur', '#inputAlamatDonor', function () {
			if ($(this).val() === '') {
				$('#cbxAlamatDonor').prop('checked', false);
			}
		});

		$(document).on('change', '#inputNoBarcode, #inputNoKantongDonor, #inputNoKartuDonor, #inputNamaDonor, #inputAlamatDonor', function () {
			let noBarcode = $('#inputNoBarcode').val();
			let noKantong = $('#inputNoKantongDonor').val();
			let noKartu = $('#inputNoKartuDonor').val();
			let namaDonor = $('#inputNamaDonor').val();
			let alamatDonor = $('#inputAlamatDonor').val();
			if (noBarcode !== '' || noKantong !== '' || noKartu !== '' || namaDonor !== '' || alamatDonor !== '') {
				$('#cbxTglSkrinning').prop('checked', false);
			} else {
				$('#cbxTglSkrinning').prop('checked', true);
			}
			$('#cbxTglSkrinning').change();
		});

		$(document).on('click', '#btnRefresh', function () {
			clear_form('formCari');
			$('#cbxTglSkrinning').prop('checked', true);
			$('#inputTglAwalSkrinning, #inputTglAkhirSkrinning, #inputTglAwalPenerimaan, #inputTglAkhirPenerimaan').val(getServerDate() + ' 00:00');
			$('#cbxMetode').prop('checked', true);
			$('#cbxMetode').prop('disabled', true);
			$('#selectMetode').val(1).trigger('change');
		});

		$(document).on('click', '#btnExcel', function () {
			exportCsv();
		});
	});

	function declareTable(){
		tableLaporanHasilChlia = $('#tableLaporanHasilChlia').DataTable({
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
				{data: 'no_barcode', className: 'no_barcode col-center nowrap'},
				{data: 'no_kantong', className: 'no_kantong col-center nowrap'},
				{data: 'goldar_rhesus', className: 'goldar_rhesus col-center nowrap'},

				{data: 'sifilis_skrining', className: 'sifilis_skrining col-center nowrap'},
				{data: 'sifilis_hasil', className: 'sifilis_hasil col-center nowrap'},
				{data: 'hbsag_skrining', className: 'hbsag_skrining col-center nowrap'},
				{data: 'hbsag_hasil', className: 'hbsag_hasil col-center nowrap'},
				{data: 'hcv_skrining', className: 'hcv_skrining col-center nowrap'},
				{data: 'hcv_hasil', className: 'hcv_hasil col-center nowrap'},
				{data: 'hiv_skrining', className: 'hiv_skrining col-center nowrap'},
				{data: 'hiv_hasil', className: 'hiv_hasil col-center nowrap'},

				{data: 'pegawai_periksa', className: 'pegawai_periksa nowrap'},
				// {data: 'pegawai_cek', className: 'pegawai_cek nowrap'}
			],
			rowCallback: function(row, data, index) {
				let page_info = tableLaporanHasilChlia.page.info();
				let page = page_info.page;
				let start = page_info.start;
				let no = start + index + 1;
				$(row).find('td:eq(0)').html(no);
				coloring_callback_chlia(row, data);
			}
		});
		tableLaporanHasilNat = $('#tableLaporanHasilNat').DataTable({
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
				{data: 'no_barcode', className: 'no_barcode col-center nowrap'},
				{data: 'no_kantong', className: 'no_kantong col-center nowrap'},
				{data: 'goldar_rhesus', className: 'goldar_rhesus col-center nowrap'},

				{data: 'utrio_skrining', className: 'utrio_skrining col-center nowrap'},
				{data: 'utrio_hasil', className: 'utrio_hasil col-center nowrap'},
				{data: 'dhiv_skrining', className: 'dhiv_skrining col-center nowrap'},
				{data: 'dhiv_hasil', className: 'dhiv_hasil col-center nowrap'},
				{data: 'dhbv_skrining', className: 'dhbv_skrining col-center nowrap'},
				{data: 'dhbv_hasil', className: 'dhbv_hasil col-center nowrap'},
				{data: 'dhcv_skrining', className: 'dhcv_skrining col-center nowrap'},
				{data: 'dhcv_hasil', className: 'dhcv_hasil col-center nowrap'},

				{data: 'pegawai_periksa', className: 'pegawai_periksa nowrap'},
				// {data: 'pegawai_cek', className: 'pegawai_cek nowrap'}
			],
			rowCallback: function(row, data, index) {
				let page_info = tableLaporanHasilNat.page.info();
				let page = page_info.page;
				let start = page_info.start;
				let no = start + index + 1;
				$(row).find('td:eq(0)').html(no);
				coloring_callback_nat(row, data);
			}
		});
		/*
		$('#tableLaporanHasilChlia').bootstrapTable({
			height: 450,
			pagination: false,
			columns:
			[
				[
					{field:'row_number',title:'NO',rowspan:2},
					{field:'tgl_aftap',title:'TGL PENERIMAAN',rowspan:2},
					{field:'tgl_skrining',title:'TGL SKRINNING',rowspan:2},
					{field:'jam_skrining',title:'JAM',rowspan:2},
					{field:'no_barcode',title:'NO. BARCODE',rowspan:2},
					{field:'no_kantong',title:'NO. KANTONG',rowspan:2},
					{field:'goldar_rhesus',title:'GOLDAR',rowspan:2},

					{title:'SIFILIS',colspan:2, align:'center'},
					{title:'HBsAg', colspan:2, align:'center'},	
					{title:'ANTI HCV',colspan:2, align:'center'},
					{title:'HIV Ab/Ab',colspan:2, align:'center'},

					{field:'pegawai_periksa',title:'DIPERIKSA OLEH',rowspan:2},
					{field:'pegawai_cek',title:'DICEK OLEH',rowspan:2},
				],
				[
					//diurutkan berdasar urutan REF_SKRINING_TES_DARAH
					{field:'sifilis_skrining',title:'S/CO'}, //sifilis
					{field:'sifilis_hasil',title:'HASIL'},
					{field:'hbsag_skrining',title:'S/CO'}, //hbsag
					{field:'hbsag_hasil',title:'HASIL'},
					{field:'hcv_skrining',title:'S/CO'}, //hcv
					{field:'hcv_hasil',title:'HASIL'},
					{field:'hiv_skrining',title:'S/CO'}, //hiv
					{field:'hiv_hasil',title:'HASIL'},

				]
			]
		});
		$('#tableLaporanHasilNat').bootstrapTable({
			height: 450,
			pagination: false,
			columns:
			[
				[
					{field:'row_number',title:'NO',rowspan:2},
					{field:'tgl_aftap',title:'TGL PENERIMAAN',rowspan:2},
					{field:'tgl_skrining',title:'TGL SKRINNING',rowspan:2},
					{field:'jam_skrining',title:'JAM',rowspan:2},
					{field:'no_barcode',title:'NO. BARCODE',rowspan:2},
					{field:'no_kantong',title:'NO. KANTONG',rowspan:2},
					{field:'goldar_rhesus',title:'GOLDAR',rowspan:2},

					{title:'Ultrio Elite', colspan:2, align:'center'},
					{title:'dHIV',colspan:2, align:'center'},
					{title:'dHBV',colspan:2, align:'center'},
					{title:'dHCV',colspan:2, align:'center'},

					{field:'pegawai_periksa',title:'DIPERIKSA OLEH',rowspan:2},
					{field:'pegawai_cek',title:'DICEK OLEH',rowspan:2},
				],
				[
				//diurutkan berdasar urutan REF_SKRINING_TES_DARAH
					{field:'utrio_skrining',title:'S/CO'},
					{field:'utrio_hasil',title:'HASIL'},
					{field:'dhiv_skrining',title:'S/CO'},
					{field:'dhiv_hasil',title:'HASIL'},
					{field:'dhbv_skrining',title:'S/CO'},
					{field:'dhbv_hasil',title:'HASIL'},
					{field:'dhcv_skrining',title:'S/CO'},
					{field:'dhcv_hasil',title:'HASIL'},
				]
			]
		});
		*/
	}

	function checkMetode(){
		let nilai = parseInt($('#selectMetode').val());
		if (nilai === 1) {
			$('#nat').hide();
			$('#chlia').show();
			tableLaporanHasilChlia.columns.adjust();
		} else {
			$('#nat').show();
			$('#chlia').hide();
			tableLaporanHasilNat.columns.adjust();
		}
	}

	function load_data() {
		$.ajax({
			url: "<?php echo site_url('uptd/laporan_hasil_skrinning/load_data') ?>",
			type: 'post',
			data: $('#formCari').serialize(),
			dataType: 'json',
			beforeSend: function () {
				$("#loading").modal('show');
			},
			success: function (response) {
				if (response.status) {
					let nilai = parseInt($('#selectMetode').val());
					if (nilai === 1) {
						tableLaporanHasilChlia.clear().draw();
						tableLaporanHasilChlia.rows.add(response.data).draw();
						tableLaporanHasilChlia.columns.adjust();
					} else if (nilai === 2){
						tableLaporanHasilNat.clear().draw();
						tableLaporanHasilNat.rows.add(response.data).draw();
						tableLaporanHasilNat.columns.adjust();
					}
				} else {
					bootbox.alert(response.msg);
				}
			},
			complete: function () {
				$('#loading').modal('hide');
			}
		});
	}

	function exportCsv() {
		let dataform = $('#formCari').serialize();
		if (ajax_download) {
			ajax_download.abort();
		}
		ajax_download = $.ajax({
			url: "<?php echo site_url('uptd/laporan_hasil_skrinning/download_csv') ?>",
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
		let a = document.createElement('a');
		a.setAttribute('download', file_name);
		a.href = file_url;
		a.click();
		if (typeof file_name == 'string') {
			unlink_file(file_name);
		}
	}

	function unlink_file(file_name) {
		$.ajax({
			url: "<?php echo site_url('uptd/laporan_hasil_skrinning/unlink') ?>",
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

	function coloring_callback_chlia(row, data) {
		if (data.sifilis_skrining !== '-') {
			if (parseFloat(data.sifilis_skrining) < 0.50) {
				$(row).find('td.sifilis_skrining').addClass('is-green');
			} else if (parseFloat(data.sifilis_skrining) >= 0.50 && parseFloat(data.sifilis_skrining) < 0.80) {
				$(row).find('td.sifilis_skrining').addClass('is-yellow');
			} else if (parseFloat(data.sifilis_skrining) >= 0.80) {
				$(row).find('td.sifilis_skrining').addClass('is-red');
			}
		}
		if (data.sifilis_hasil === 'Tidak Reaktif') {
			$(row).find('td.sifilis_hasil').addClass('is-green');
		} else if (data.sifilis_hasil === 'Reaktif') {
			$(row).find('td.sifilis_hasil').addClass('is-red');
		}

		if (data.hbsag_skrining !== '-') {
			if (parseFloat(data.hbsag_skrining) < 0.50) {
				$(row).find('td.hbsag_skrining').addClass('is-green');
			} else if (parseFloat(data.hbsag_skrining) >= 0.50 && parseFloat(data.hbsag_skrining) < 0.80) {
				$(row).find('td.hbsag_skrining').addClass('is-yellow');
			} else if (parseFloat(data.hbsag_skrining) >= 0.80) {
				$(row).find('td.hbsag_skrining').addClass('is-red');
			}
		}
		if (data.hbsag_hasil === 'Tidak Reaktif') {
			$(row).find('td.hbsag_hasil').addClass('is-green');
		} else if (data.hbsag_hasil === 'Reaktif') {
			$(row).find('td.hbsag_hasil').addClass('is-red');
		}

		if (data.hcv_skrining !== '-') {
			if (parseFloat(data.hcv_skrining) < 0.50) {
				$(row).find('td.hcv_skrining').addClass('is-green');
			} else if (parseFloat(data.hcv_skrining) >= 0.50 && parseFloat(data.hcv_skrining) < 0.80) {
				$(row).find('td.hcv_skrining').addClass('is-yellow');
			} else if (parseFloat(data.hcv_skrining) >= 0.80) {
				$(row).find('td.hcv_skrining').addClass('is-red');
			}
		}
		if (data.hcv_hasil === 'Tidak Reaktif') {
			$(row).find('td.hcv_hasil').addClass('is-green');
		} else if (data.hcv_hasil === 'Reaktif') {
			$(row).find('td.hcv_hasil').addClass('is-red');
		}

		if (data.hiv_skrining !== '-') {
			if (parseFloat(data.hiv_skrining) < 0.50) {
				$(row).find('td.hiv_skrining').addClass('is-green');
			} else if (parseFloat(data.hiv_skrining) >= 0.50 && parseFloat(data.hiv_skrining) < 0.80) {
				$(row).find('td.hiv_skrining').addClass('is-yellow');
			} else if (parseFloat(data.hiv_skrining) >= 0.80) {
				$(row).find('td.hiv_skrining').addClass('is-red');
			}
		}
		if (data.hiv_hasil === 'Tidak Reaktif') {
			$(row).find('td.hiv_hasil').addClass('is-green');
		} else if (data.hiv_hasil === 'Reaktif') {
			$(row).find('td.hiv_hasil').addClass('is-red');
		}
	}

	function coloring_callback_nat(row, data) {
		if (data.utrio_skrining !== '-') {
			if (parseFloat(data.utrio_skrining) < 0.50) {
				$(row).find('td.utrio_skrining').addClass('is-green');
			} else if (parseFloat(data.utrio_skrining) >= 0.50 && parseFloat(data.utrio_skrining) < 0.80) {
				$(row).find('td.utrio_skrining').addClass('is-yellow');
			} else if (parseFloat(data.utrio_skrining) >= 0.80) {
				$(row).find('td.utrio_skrining').addClass('is-red');
			}
		}
		if (data.utrio_hasil === 'Tidak Reaktif') {
			$(row).find('td.utrio_hasil').addClass('is-green');
		} else if (data.utrio_hasil === 'Reaktif') {
			$(row).find('td.utrio_hasil').addClass('is-red');
		}

		if (data.dhiv_skrining !== '-') {
			if (parseFloat(data.dhiv_skrining) < 0.50) {
				$(row).find('td.dhiv_skrining').addClass('is-green');
			} else if (parseFloat(data.dhiv_skrining) >= 0.50 && parseFloat(data.dhiv_skrining) < 0.80) {
				$(row).find('td.dhiv_skrining').addClass('is-yellow');
			} else if (parseFloat(data.dhiv_skrining) >= 0.80) {
				$(row).find('td.dhiv_skrining').addClass('is-red');
			}
		}
		if (data.dhiv_hasil === 'Tidak Reaktif') {
			$(row).find('td.dhiv_hasil').addClass('is-green');
		} else if (data.dhiv_hasil === 'Reaktif') {
			$(row).find('td.dhiv_hasil').addClass('is-red');
		}

		if (data.dhbv_skrining !== '-') {
			if (parseFloat(data.dhbv_skrining) < 0.50) {
				$(row).find('td.dhbv_skrining').addClass('is-green');
			} else if (parseFloat(data.dhbv_skrining) >= 0.50 && parseFloat(data.dhbv_skrining) < 0.80) {
				$(row).find('td.dhbv_skrining').addClass('is-yellow');
			} else if (parseFloat(data.dhbv_skrining) >= 0.80) {
				$(row).find('td.dhbv_skrining').addClass('is-red');
			}
		}
		if (data.dhbv_hasil === 'Tidak Reaktif') {
			$(row).find('td.dhbv_hasil').addClass('is-green');
		} else if (data.dhbv_hasil === 'Reaktif') {
			$(row).find('td.dhbv_hasil').addClass('is-red');
		}

		if (data.dhcv_skrining !== '-') {
			if (parseFloat(data.dhcv_skrining) < 0.50) {
				$(row).find('td.dhcv_skrining').addClass('is-green');
			} else if (parseFloat(data.dhcv_skrining) >= 0.50 && parseFloat(data.dhcv_skrining) < 0.80) {
				$(row).find('td.dhcv_skrining').addClass('is-yellow');
			} else if (parseFloat(data.dhcv_skrining) >= 0.80) {
				$(row).find('td.dhcv_skrining').addClass('is-red');
			}
		}
		if (data.dhcv_hasil === 'Tidak Reaktif') {
			$(row).find('td.dhcv_hasil').addClass('is-green');
		} else if (data.dhcv_hasil === 'Reaktif') {
			$(row).find('td.dhcv_hasil').addClass('is-red');
		}
	}
</script>