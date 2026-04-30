<link href="<?php echo base_url('assets/css/bootstrap-multiselect.css') ?>" rel="stylesheet">
<?php
if (empty($bootstrap3)) {

    echo '<link href="' . base_url("assets/css/bootstrap-multiselect-ext-bs2.css") . '" rel="stylesheet">';
}
?>
<style>
.uppercase {
	text-transform: uppercase;
}
body {
	padding-bottom: 10px;
}
.currentRow, .handsontable .currentRow {
	/*background-color: rgba(82, 168, 236, 0.8);*/
	/*background-color: rgba(203, 77, 53, 0.98) !important;*/
	/*background-color: rgba(186, 74, 222, 0.88) !important*/
}
.init-top {
	margin-top: -239px !important;
}
div.wrapper-judul {
	background-color: #333;
	color:#FFFFFF;
	margin: 0px;
	text-align: justify;
	/*width: 1250px;*/
	width: 100%;
}
h4.judul {
	display: inline-block;
	margin: 10px;
	padding: 0px;
	color: #FFFFFF;
}
.input-small-cs {
	width: 60px;
}
.select-small {
	width: 170px !important;
}
.toggle-place-holder {
	position: absolute;
	border: 1px solid rgba(98, 148, 197, 0.63);
	height: 20px;
	width: 213px;
	background-color: rgba(185, 215, 99, 0.69);
	margin-top: -43px;
	color: black;
	text-align: center;
	font-size: 13px;
	padding-bottom: 0px;
}
.place-holder-text {
	margin-top: 2px;
}
.add-on {
	margin-top: 0px !important;
}
table.frm-container tr td:first-child {
	width: 120px;
}
.input-date {
	width: 59px;
}

.input-prepend .checkbox {
	margin-top: 5px;
	margin-right: 7px;
	margin-left: 5px;        
}
#tblSetujuUsulanCuti tr td {
	padding-bottom: 5px;
}
.nowrap {
white-space: nowrap;
}

table.dataTable tbody th, table.dataTable tbody td {
padding-top: 0px;
padding-right: 6px;
padding-bottom: 0px;
padding-left: 6px;
height: 22px;
line-height: 21px;
}

#tblUsulanCuti td {
	cursor: pointer;
}
/* #tblUsulanCuti tbody td:nth-child(n+1):nth-last-child(n+10) {
padding-top: 0px;
padding-right: 0px;
padding-bottom: 0px;
padding-left: 0px;
height: 22px;
line-height: 21px;
cursor: pointer;
} */

table.dataTable tbody td button {
width: 100%;
height: 100%;
}
table.dataTable thead th {
vertical-align: middle;
}

.form-title {
	margin: 5px 0 10px 4px;;
}

.modal-extra-width {
	width: 1250px !important;
	/* must be half of the width */
	margin-left: -625px;
}
#frmFilterUsulanCuti.form-horizontal label.control-label {
	width: 90px;
}
#frmFilterUsulanCuti.form-horizontal div.controls {
	margin-left: 110px;
}

</style>
<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;">SDM - TRANSAKSI KIRIM BERKAS CUTI</span>
</div>

<div class="row-fluid">
	<div class="span12 well">
		<div>
			<h4 class="form-title">Berkas Terkirim</h4>
			<form id="frmFilterRiwayatKirimBerkas" class="form-horizontal" onsubmit="return false;">
				<!-- <table id="tblFilterCariDataUsulanCutiPegawai" style="margin-top: 5px;">
					<tr>
						<td><label for="inputNamaCariDataRiwayatUsulanCuti">Nama</label></td>
						<td>
							<input type="text" id="inputNamaCariDataRiwayatUsulanCuti" name="namaCariDataRiwayatUsulanCuti">
						</td>
						<td><label for="inputHandKeyCariDataRiwayatUsulanCuti">Pin Handkey</label></td>
						<td>
							<input type="text" id="inputHandKeyCariDataRiwayatUsulanCuti" name="handKeyCariDataRiwayatUsulanCuti" class="input-date">
						</td>
						<td><label for="satkerCariDataRiwayatUsulanCuti">Satuan Kerja</label></td>
						<td>
							<?php //showDropdownSatkerByUserPrivilege('name="satkerCariDataRiwayatUsulanCuti[]" id="selectSatkerCariDataRiwayatUsulanCuti" multiple placeholder="-- Pilih Satker --"'); ?>
						</td>
						<td>Periode</td>
						<td>
							<?php //dropdownBulan('id="selectBulanCariDataRiwayatusulanCuti" name="bulanCariDataRiwayatusulanCuti" class="input-small"'); ?>
						</td>
						<td>
							<?php //dropdownTahun('id="selectTahunCariDataRiwayatusulanCuti" name="tahunCariDataRiwayatusulanCuti" class="input-small"', array('addYear' => 1), date("Y")); ?>
						</td>
						<td>
							<button type="button" id="btnCariUsulanCuti" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Cari</button>
						</td>
					</tr>
				</table> -->

				<div class="">
					<div class="control-group">
						<label for="selectBulanCariDataKirimBerkas" class="control-label">Periode</label>
						<div class="controls">
							<div id="dateTanggalAwalKirimBerkas" class="input-append date">
								<input class="input-date date-masked" value="" data-autoclose="false" data-format="dd-mm-yyyy" type="text" name="tanggalAwalKirimBerkas" id="tanggalAwalKirimBerkas" data-placement="bottom" required>
								<span class="add-on">
									<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
								</span>
							</div>&nbsp;s/d&nbsp;
							<div id="dateTanggalAkhirKirimBerkas" class="input-append date">
								<input class="input-date date-masked" value="" data-autoclose="false" data-format="dd-mm-yyyy" type="text" name="tanggalAkhirKirimBerkas" id="tanggalAkhirKirimBerkas" data-placement="bottom" required>
								<span class="add-on">
									<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
								</span>
							</div>
						</div>
					</div>
					<div class="control-group">
						<label for="satkerCariDataKirimBerkas" class="control-label">Satuan Kerja</label>
						<div class="controls">
							<?php showDropdownSatkerByUserPrivilege('name="satkerCariDataKirimBerkas[]" id="selectSatkerCariDataKirimBerkas" multiple placeholder="-- Pilih Satker --"'); ?>
						</div>
					</div>
					<div class="control-group">
						<label for="inputNamaCariDataKirimBerkas" class="control-label">Nama</label>
						<div class="controls">
							<input type="text" id="inputNamaCariDataKirimBerkas" name="namaCariDataKirimBerkas">
						</div>
					</div>
					<div class="control-group">
						<label for="inputHandKeyCariDataKirimBerkas" class="control-label">Pin Handkey</label>
						<div class="controls">
							<input type="text" id="inputHandKeyCariDataKirimBerkas" name="handKeyCariDataKirimBerkas" class="input-date">
						</div>
					</div>
					<!-- <div class="control-group">
						<label for="selectBulanCariDataKirimBerkas" class="control-label">Periode</label>
						<div class="controls">
							<?php //dropdownBulan('id="selectBulanCariDataKirimBerkas" name="bulanCariDataKirimBerkas" class="input-small"'); ?>
							&nbsp;
							<?php //dropdownTahun('id="selectTahunCariDataKirimBerkas" name="tahunCariDataKirimBerkas" class="input-small"', array('addYear' => 1), date("Y")); ?>
						</div>
					</div> -->
					<div class="control-group">
						<label for="" class="control-label"></label>
						<div class="controls">
							<button type="button" id="btnCariKirimBerkas" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Cari</button>
						</div>
					</div>
				</div>
			</form>
		</div>
		<div>
			<div class="row-fluid wrapper-judul">
				<div class="span6">
					<h4 class="judul">RIWAYAT PENGIRIMAN BERKAS</h4>
				</div>
				<div class="span6">
					<div class="btn-group right" style="margin-top: 6px;">
							<button type="button" id="btnTambahKirimBerkas" class="btn btn-primary"><i class="fa fa-lg fa-plus"></i> Tambah</button>
					</div>
				</div>
			</div>
			<table id="tblRiwayatKirimBerkas" class="table table-bordered"></table>
		</div>
	</div>
</div>

<div id="mdlTambahKirimBerkas" class="modal hide fade modal-center modal-extra-width" tabindex="-1" role="dialog" aria-labelledby="mdlTambahKirimBerkas" aria-hidden="true" data-keyboard="false">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3>Pengiriman Berkas</h3>
    </div>
    <div class="modal-body">
        <div class="row-fluid">
			<div class="span5 well">
				<h4 class="form-title">Daftar Pengajuan Cuti</h4>
				<form id="frmFilterUsulanCuti" class="form-horizontal" onclick="return false">
					<div class="">
						<div class="control-group">
							<label for="inputNamaCariDataRiwayatUsulanCuti" class="control-label">Nama</label>
							<div class="controls">
								<input type="text" id="inputNamaCariDataRiwayatUsulanCuti" name="namaCariDataRiwayatUsulanCuti">
							</div>
						</div>
						<div class="control-group">
							<label for="inputHandKeyCariDataRiwayatUsulanCuti" class="control-label">Pin Handkey</label>
							<div class="controls">
								<input type="text" id="inputHandKeyCariDataRiwayatUsulanCuti" name="handKeyCariDataRiwayatUsulanCuti" class="input-date">
							</div>
						</div>
						<div class="control-group">
							<label for="satkerCariDataRiwayatUsulanCuti" class="control-label">Satuan Kerja</label>
							<div class="controls">
								<?php showDropdownSatkerByUserPrivilege('name="satkerCariDataRiwayatUsulanCuti[]" id="selectSatkerCariDataRiwayatUsulanCuti" multiple placeholder="-- Pilih Satker --"'); ?>
							</div>
						</div>
						<!-- <div class="control-group">
							<label for="selectBulanCariDataRiwayatusulanCuti" class="control-label">Periode</label>
							<div class="controls">
								<div id="dateTanggalAwal" class="input-append date">
									<input class="input-date date-masked" value="" data-autoclose="false" data-format="dd-mm-yyyy" type="text" name="tanggalAwal" id="tanggalAwal" data-placement="bottom" required>
									<span class="add-on">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>&nbsp;s/d&nbsp;
								<div id="dateTanggalAkhir" class="input-append date">
									<input class="input-date date-masked" value="" data-autoclose="false" data-format="dd-mm-yyyy" type="text" name="tanggalAkhir" id="tanggalAkhir" data-placement="bottom" required>
									<span class="add-on">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</div>
						</div> -->
						<div class="control-group">
							<label for="selectBulanCariDataRiwayatusulanCuti" class="control-label">Periode Kirim</label>
							<div class="controls">
								<?php dropdownBulan('id="selectBulanCariDataRiwayatusulanCuti" name="bulanCariDataRiwayatusulanCuti" class="input-small"'); ?>
								&nbsp;
								<?php dropdownTahun('id="selectTahunCariDataRiwayatusulanCuti" name="tahunCariDataRiwayatusulanCuti" class="input-small"', array('addYear' => 1), date("Y")); ?>
							</div>
						</div>
					</div>
				</form>
				<div class="row-fluid wrapper-judul">
					<div class="span10">
						<h4 class="judul">DAFTAR PENGAJUAN CUTI</h4>
					</div>
					<div class="span2">
						<div class="btn-group right" style="margin-top: 6px;">
							<button type="button" id="btnCariUsulanCuti" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Cari</button>
						</div>
					</div>
				</div>				
				<table id="tblUsulanCuti" class="table table-bordered" style="width: 100%;">
					<thead>
						<th>
							<input type="checkbox" id="chkAllTblUsulanCuti">
						</th>
						<th><b>Pin HK</b></th>
						<th><b>Nama</b></th>
						<th><b>Satker</b></th>
						<th><b>Tgl. Awal</b></th>
						<th><b>Tgl. Akhir</b></th>
						<th><b>Jenis Cuti</b></th>
						<th><b>Alasan Cuti</b></th>
					</thead>
				</table>
				<div class="row-fluid" style="margin-top: 15px;">
					<button type="button" id="btnConfirmUsulKirim" class="btn btn-primary span12" style=""><i class="fa fa-lg fa-angle-double-right"></i> Masukkan ke Daftar Pengiriman</button>
				</div>
			</div>
			<div class="span7">
				<div class="well">
					<h4 class="form-title">Form Kirim Berkas Cuti</h4>
					<form id="frmKirimBerkasCuti" class="form-horizontal" onsubmit="return false;">
						<input type="hidden" id="trIdKirimBerkas" name="trIdKirimBerkas">
						<div class="control-group">
							<label for="noSurat" class="control-label">Nomor Surat</label>
							<div class="controls">
								<input type="text" id="noSurat" name="noSurat" required>
							</div>
						</div>
						<div class="control-group">
							<label for="tanggalKirim" class="control-label">Tanggal Kirim</label>
							<div class="controls">
								<div id="dateTanggalKirim" class="input-append date">
									<input class="input-date date-masked" value="" data-autoclose="false" data-format="dd-mm-yyyy" type="text" name="tanggalKirim" id="tanggalKirim" data-placement="bottom" required>
									<span class="add-on">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</div>
						</div>
						<div class="control-group">
							<label for="jumlahBerkas" class="control-label">Jumlah Pegawai</label>
							<div class="controls">
								<input type="number" id="jumlahBerkas" name="jumlahBerkas" class="input-small number-masked" readonly required>
							</div>
						</div>
						<div class="control-group">
							<label for="" class="control-label"></label>
							<div class="controls">
							</div>
						</div>
						<div class="control-group">
							<label for="" class="control-label"></label>
							<div class="controls">
							</div>
						</div>
					</form>
					<div class="row-fluid wrapper-judul">
						<div class="span10">
							<h4 class="judul">DAFTAR PENGIRIMAN BERKAS CUTI PEGAWAI</h4>
						</div>
						<div class="span2">
							<div class="btn-group right" style="margin-top: 6px;">
							</div>
						</div>
					</div>
					<table id="tblKirimBerkas" class="table table-bordered" style="width: 100%;"></table>
					<div class="row-fluid" style="margin-top: 15px;">
						<button type="button" id="btnSimpanKirimBerkas" class="btn btn-success span12" style=""><i class="fa fa-lg fa-save"></i> Simpan Pengiriman Berkas</button>
					</div>					
				</div>
			</div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal" aria-hidden="true"><i class="fa fa-lg fa-arrow-circle-o-left"></i> Tutup</button>
    </div>

</div>

<?php $this->load->view('sdm/view_mdl_cari_data_pegawai'); ?>

<script type="text/javascript">
    let loginAsSuperAdmin = '<?php echo $loginAsSuperAdmin; ?>';
    let isGroupSupervisorCuti = '<?php echo $isGroupSupervisorCuti; ?>';
    let isUserSupervisorCuti = '<?php echo $isUserSupervisorCuti; ?>';

    let $tblRiwayatKirimBerkas = null;
    let $tblUsulanCuti = null;
    let $tblKirimBerkas = null;

$(document).ready(function () {

	// window init 
	$('.date-masked').val(getServerDate());
	$('.date').datetimepicker({
		format: 'dd-MM-yyyy',
		pickTime: false,
		autoclose: true
	});
	$('.number-masked').inputmask('decimal');

	$('input, textarea', '#frmFilterRiwayatKirimBerkas').on('keypress', function (event) {
		if (event.keyCode == 13) {
		$('#btnCariKirimBerkas').click();
		}
		event.stopImmediatePropagation();
	});

	$('input, textarea', '#frmFilterUsulanCuti').on('keypress', function (event) {
		if (event.keyCode == 13) {
			$('#btnCariUsulanCuti').click();
		}
		event.stopImmediatePropagation();
	});

	$('#selectSatkerCariDataRiwayatUsulanCuti, #selectSatkerCariDataKirimBerkas').multiselect({
		includeSelectAllOption: false,
		enableFiltering: true,
		enableCaseInsensitiveFiltering: true,
		maxHeight: 200,
		buttonClass: 'btn',
		buttonWidth: '350px',
		buttonText: function (options, select) {

		if (options.length === 0) {
			return '-- Silakan pilih --';
		} else {
			let labels = [];
			options.each(function () {
			if ($(this).attr('label') !== undefined) {
				labels.push($(this).attr('label').trim());
			} else {
				labels.push($(this).text().trim());
			}
			});
			return labels.join(', ') + '';
		}
		},
		templates: {
		filter: '<li class="multiselect-item filter"><div class="input-group"><span class="input-group-addon"><i class="fa fa-lg fa-search"></i></span><input class="form-control multiselect-search" type="text"></div></li>',
		filterClearBtn: '<span class="input-group-btn"><button class="btn btn-default multiselect-clear-filter" type="button"><i class="fa fa-lg fa-times-circle"></i></button></span>',
		},
		onChange: function (element, checked) {
			let currentDropdown = $(this).get(0).$select.get(0);
			if (element) {
				let currentMsuKode = element.val();
				if (checked) {
					let arrChkElm = []
						, arrChkVal = []
						;
					$('ul.multiselect-container input[type="checkbox"]').each(function (i, val) {
						let regex = new RegExp('^' + currentMsuKode + '.*'); // LIKE VAR%
						let $currentVal = $(val)
							;
						if ($currentVal.val().match(regex)) {
							arrChkElm.push($currentVal);
							arrChkVal.push($(val).val());
						}
					});
					// $('#selectSatkerCariDataRiwayatUsulanCuti').multiselect('select', arrChkVal);
					$(currentDropdown).multiselect('select', arrChkVal);

				}
			}
		}
	});

	let tblRiwayatKirimBerkasInitialized = false;
	$tblRiwayatKirimBerkas = $('#tblRiwayatKirimBerkas').DataTable({
		scrollY: "340px",
		scrollX: false,
		paging: false,
		//order: [[0, "asc"]],
		dom: 't',
		ajax: {
			url: '<?php echo site_url('sdm/trans_kirim_berkas_cuti/loadDataRiwayatKirimBerkas'); ?>',
			type: 'post',
			dataType: 'json',
			data: function (data, settings) {
				// to prevent to be executed on document ready
				if (tblRiwayatKirimBerkasInitialized) {
					let frm = $('#frmFilterRiwayatKirimBerkas').serializeObject()
						, result = $.extend({}, frm, data);
					;
					return result;
				}
			}
		},
		columns: [
			{data: null, title: "No.", className: 'dt-right nowrap', orderable: false},
			{
				data: null,
				//title: "CETAK",
				className: 'dt-center nowrap',
				orderable: false,
				render: function (data, type, row, meta) {
					let addClass = '';
					let attr = '';

					// status feedback diterima
					if (true) {
						addClass += 'btn-primary';
					}

					let html = '<button type="button" class="viewDetailKirimBerkas btn ' + addClass + '"' + attr + '><i class="fa fa-lg fa-list"></i> Detail</button>';
					return html;
				}
			},
			{
				data: null,
				//title: "CETAK",
				className: 'dt-center nowrap',
				orderable: false,
				render: function (data, type, row, meta) {
					let jumlahBerkas = data.JUMLAH_BERKAS;
					let addClass = '';
					let attr = '';

					// tidak batal dan sudah diverifikasi
					if (jumlahBerkas > 0) {
						addClass += 'btn-warning';
					} else {
						attr += ' disabled';
					}

					let html = '<button type="button" class="btnCetakPdf btn ' + addClass + '"' + attr + '><i class="fa fa-lg fa-print"></i> PDF</button>';
					return html;
				}
			},						
			{data: "NO_SURAT", title: "No. Surat", className: 'dt-center nowrap'},
			{data: "TANGGAL_KIRIM", title: "Tanggal Kirim", className: 'dt-center nowrap'},
			{data: "JUMLAH_BERKAS", title: "Jumlah Pegawai", className: 'dt-center nowrap'},
		],
		rowCallback: function (row, data, index) {
			// $(row).attr('data-tr-id', data.TR_ID_KIRIM_BERKAS);

			let no = index + 1;
			$(row).find('td:eq(0)').html(no);
		},
		initComplete: function (settings, json) {
			tblRiwayatKirimBerkasInitialized = true;
		}		
	});

	let tblUsulanCutiInitialized = false;
	$tblUsulanCuti = $('#tblUsulanCuti').DataTable({
		scrollY: "320px",
		scrollX: true,
		paging: false,
		//order: [[0, "asc"]],
		dom: 't',
		ajax: {
			url: '<?php echo site_url('sdm/trans_kirim_berkas_cuti/loadDataRiwayatUsulanCuti'); ?>',
			type: 'post',
			dataType: 'json',
			data: function (data, settings) {

				// to prevent to be executed on document ready
				if (tblUsulanCutiInitialized) {
					let frm = $('#frmFilterUsulanCuti').serializeObject()
						, result = $.extend({}, frm, data);
					;
					return result;
				}
			}
		},
		columns: [
			{
				data: null,
				className: 'dt-center nowrap',
				render: function (data, type, full, meta) {
					return '<input type="checkbox" class="selectPegawaiUsulCuti">';
				},
				orderable: false
			},
			{data: "PIN_HANDKEY", className: 'dt-center nowrap'},
			{data: "NAMA_PEGAWAI", className: 'nowrap'},
			{data: "NAMA_UNIT", className: 'nowrap'},
			{data: "TANGGAL_MULAI", className: 'dt-center nowrap', orderData: 8},
			{data: "TANGGAL_SELESAI", className: 'dt-center nowrap', orderData: 9},
			{data: "NAMA_JENIS_CUTI", className: 'nowrap'},
			{data: "NAMA_ALASAN_CUTI", className: 'nowrap'},
			{data: "TANGGAL_MULAI_SORT", visible: false}, // column 8th - start from 0
			{data: "TANGGAL_SELESAI_SORT", visible: false} // 9th
		],
		rowCallback: function (row, data, index) {
			// let no = index + 1;

			// $(row).find('td:eq(0)').html(no);
			$(row).attr('data-tr-id', data.TR_ID);
		},
		initComplete: function (settings, json) {
			tblUsulanCutiInitialized = true;
		}
	}); // $tblUsulanCuti

	let tblKirimBerkasInitialized = false;
	$tblKirimBerkas = $('#tblKirimBerkas').DataTable({
		scrollY: "322px",
		scrollX: true,
		paging: false,
		order: [[3, "asc"]],
		dom: 't',
			ajax: {
			url: '<?php echo site_url('sdm/trans_kirim_berkas_cuti/loadDetailRiwayatKirimBerkas'); ?>',
			type: 'post',
			dataType: 'json',
			data: function (data, settings) {
				// to prevent to be executed on document ready
				if (tblKirimBerkasInitialized) {
					let frm = $('#frmKirimBerkasCuti').serializeObject()
						, result = $.extend({}, frm, data)
						;
					return result;
				}
			}
		},
		columns: [
			{data: null, title: "No.", className: 'dt-right nowrap', orderable: false},
			{
				data: null,
				className: 'dt-center nowrap',
				render: function (data, type, full, meta) {
					let html = '';
					if(true) {
						html = '<button type="button" class="btn btn-danger removePegawaiKirimBerkas"><i class="fa fa-lg fa-times"></i></button>';
					}

					return html;
				},
				orderable: false
			},			
			{data: "PIN_HANDKEY", title: "Pin HK", className: 'dt-center nowrap'},
			{data: "NAMA_PEGAWAI", title: "Nama", className: 'nowrap'},
			{data: "NAMA_UNIT", title: "Satker", className: 'nowrap'},
			{data: "TANGGAL_MULAI", title: "Tgl. Awal", className: 'dt-center nowrap', orderData: 8},
			{data: "TANGGAL_SELESAI", title: "Tgl. Akhir", className: 'dt-center nowrap', orderData: 9},
			{data: "NAMA_JENIS_CUTI", title: "Jenis Cuti", className: 'nowrap'},
			{data: "NAMA_ALASAN_CUTI", title: "Alasan Cuti", className: 'nowrap'},
			{data: "TANGGAL_MULAI_SORT", visible: false}, // column 8th - start from 0
			{data: "TANGGAL_SELESAI_SORT", visible: false} // 9th
		],
		rowCallback: function (row, data, index) {
			let no = index + 1;
			$(row).find('td:eq(0)').html(no);

			$(row).attr('data-tr-id', data.TR_ID);
			$(row).attr('data-tr-id-kirim-berkas', data.TR_ID_KIRIM_BERKAS);
		},
		initComplete: function (settings, json) {
			tblKirimBerkasInitialized = true;
		}		
	});	

	$(document).on('click', '#tblUsulanCuti tbody > tr', function (e) {
		let currentProp = $(this);
		let currentTr = currentProp.closest('tr');

		if(currentTr) {
			let $this = $(this)
			let $checkbox = $this.closest('tr').find('td').eq(0).find('input:checkbox');

			if ($checkbox.is(':checked')) {
				$checkbox.prop('checked', false);
			} else {
				$checkbox.prop('checked', true);
			}

			// action for chkAllTblUsulanCuti
			setChkAllTblUsulanCuti();
		}

		e.stopImmediatePropagation();
	});

	$(document).on('click', 'input.selectPegawaiUsulCuti', function () {
		// action for chkAllTblUsulanCuti
		setChkAllTblUsulanCuti();
	});

	function setChkAllTblUsulanCuti() {
		let isChkAllTblUsulanCuti = true;
		$('#tblUsulanCuti tbody > tr').each(function (i, val) {
			if (!$(val).find('td:first-child').find('input:checkbox').is(':checked')) {
				isChkAllTblUsulanCuti = false;

				return false;
			}
		});

		$('#chkAllTblUsulanCuti').prop('checked', isChkAllTblUsulanCuti);
	}

	$(document).on('change', '#chkAllTblUsulanCuti', function () {
		let checkedState = $(this).is(':checked');

		$('.selectPegawaiUsulCuti', '#tblUsulanCuti').each(function (i, val) {
			$(val).prop('checked', checkedState);
		});
	});

	$(document).on('click', '#btnConfirmUsulKirim', function () {
		let $checked = $('.selectPegawaiUsulCuti:checked', '#tblUsulanCuti')
			, arrData = []
			;

		if ($checked.length > 0) {
			$checked.each(function (i, val) {
				let $currentTr = $(val).closest('tr')
					, currentDtRowId = $currentTr.data('trId')
					;

				let exist = false;
				$tblKirimBerkas.data().each(function (r, subVal) {
					if (r.TR_ID == currentDtRowId) {
						exist = true;
						return;
					}
				});

				// check if TR_ID is not exist in tblKirimBerkas
				if (!exist) {
					let selectedData = $tblUsulanCuti.row($currentTr).data();
					// store selected data into array
					arrData.push(selectedData);
				}

				// remove selected data from view
				$tblUsulanCuti.row($currentTr).remove();
			});

			$tblUsulanCuti.draw();
			$tblKirimBerkas.rows.add(arrData).draw();

			$('#jumlahBerkas').val($tblKirimBerkas.data().length);

		} else {
			bootbox.alert('Tidak ada pegawai yang dipilih.');
		}

		setChkAllTblUsulanCuti();
	});	

	$('#btnCariKirimBerkas').on('click', function () {
		showLoadingNotification('Sedang memuat data. Mohon tunggu...');
		$tblRiwayatKirimBerkas.ajax.reload(function (response) {
			hideLoadingNotification();
		});
	});

	$('#btnCariUsulanCuti').on('click', function () {
		showLoadingNotification('Sedang memuat data. Mohon tunggu...');
		$tblUsulanCuti.ajax.reload(function (response) {
			hideLoadingNotification();
		});
	});

	$(document).on('click', '#tblRiwayatKirimBerkas button', function (e) {
		let currentProp = $(this);
		let currentTr = currentProp.closest('tr');
		let data = $tblRiwayatKirimBerkas.row(currentTr).data();
		let trIdKirimBerkas = data.TR_ID_KIRIM_BERKAS;
		

		// detail kirim berkas
		if (currentProp.hasClass('viewDetailKirimBerkas')) {
			initTblUsulanCuti();
			initTblKirimBerkas();

			setFrmKirimBerkasCuti(data);

			showLoadingNotification('Sedang memuat data. Mohon tunggu...');
			$tblKirimBerkas.ajax.reload(function() {
				hideLoadingNotification();
			});

			$('#mdlTambahKirimBerkas').modal('show');

		} else if (currentProp.hasClass('btnCetakPdf')) {
			// cetak pdf
			window.open('<?php echo site_url('sdm/trans_kirim_berkas_cuti/printPdf'); ?>?trIdKirimBerkas=' + trIdKirimBerkas, "PrintWindow", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
		}

	});

	$(document).on('click', '#tblKirimBerkas button', function (e) {
		let currentProp = $(this);
		let currentTr = currentProp.closest('tr');
		let data = $tblKirimBerkas.row(currentTr).data();

		if (currentProp.hasClass('removePegawaiKirimBerkas')) {
			let trId = data.TR_ID;
			let trIdKirimBerkas = data.TR_ID_KIRIM_BERKAS;
			let namaJenisCuti = data.NAMA_JENIS_CUTI;
			let namaPegawai = data.NAMA_PEGAWAI;
			let tanggalMulai = data.TANGGAL_MULAI;
			let tanggalSelesai = data.TANGGAL_SELESAI;

			bootbox.confirm("Apakah Anda yakin akan menghapus pengajuan " + namaJenisCuti + ": <br>" + namaPegawai + " tanggal " + tanggalMulai + " s.d. " + tanggalSelesai + " dari daftar pengiriman berkas?", function(confirm) {
				if(confirm) {
					if(trIdKirimBerkas) {
						let params = {
							trId: trId,
							trIdKirimBerkas: trIdKirimBerkas
						};
						
						$.ajax({
							url: '<?php echo site_url('sdm/trans_kirim_berkas_cuti/removePegawaiKirimBerkas'); ?>',
							type: 'post',
							dataType: 'json',
							data: params,
							beforeSend: function() {
								showLoadingNotification();
							},
							success: function(response) {
								if(response.status) {
									let dataKirimBerkas = response.dataKirimBerkas;
									setFrmKirimBerkasCuti(dataKirimBerkas);

									// reload data $tblKirimBerkas
									$tblKirimBerkas.clear();
									$tblKirimBerkas.rows.add(response.data).draw();

									// reload data $tblRiwayatKirimBerkas
									$tblRiwayatKirimBerkas.ajax.reload();
								}

								bootbox.alert(response.msg);
							},
							error: function() {
								bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
							},
							complete: function() {
								hideLoadingNotification();
							}
						});
					} else {
						$tblKirimBerkas.row(currentTr).remove();
						$tblKirimBerkas.columns.adjust().draw();
					}
				}
			});
		}
	});

	$('#btnTambahKirimBerkas').on('click', function() {
		initTblUsulanCuti();
		initTblKirimBerkas();

		$('#mdlTambahKirimBerkas').modal('show');
	});

	function initTblUsulanCuti() {
		clearFields('frmFilterUsulanCuti');

		$('#selectSatkerCariDataRiwayatUsulanCuti').multiselect('deselectAll', false);
		$('#selectSatkerCariDataRiwayatUsulanCuti').multiselect('rebuild');
		$('#selectSatkerCariDataRiwayatUsulanCuti').multiselect('updateButtonText');
		$('#selectBulanCariDataRiwayatusulanCuti').val('<?php echo date("m");?>');
		$('#selectTahunCariDataRiwayatusulanCuti').val('<?php echo date("Y");?>');
		$tblUsulanCuti.clear().draw();		
	}

	function initTblKirimBerkas() {
		clearFields('frmKirimBerkasCuti', '#tanggalKirim');
		$tblKirimBerkas.clear().draw();
	}

	function setFrmKirimBerkasCuti(data) {
		$('#trIdKirimBerkas').val(data.TR_ID_KIRIM_BERKAS);
		$('#noSurat').val(data.NO_SURAT);
		$('#tanggalKirim').val(data.TANGGAL_KIRIM);
		$('#jumlahBerkas').val(data.JUMLAH_BERKAS);
	}

	$('#mdlTambahKirimBerkas').on('shown', function() {
		$tblUsulanCuti.columns.adjust().draw();
		$tblKirimBerkas.columns.adjust().draw();
	});

	$(document).on('click', '#btnSimpanKirimBerkas', function() {
		if($('#frmKirimBerkasCuti').valid()) {
			let frm = $('#frmKirimBerkasCuti').serializeObject();
			let data = $tblKirimBerkas.data().toArray();
			let params = $.extend({}, frm, {dataCuti: data});

			$.ajax({
				url: '<?php echo site_url('sdm/trans_kirim_berkas_cuti/simpanKirimBerkas'); ?>',
				type: 'post',
				dataType: 'json',
				data: params,
				beforeSend: function() {
					showLoadingNotification("Sedang menyimpan data. Mohon tunggu...");
				},
				success: function(response) {
					if(response.status) {
						let dataKirimBerkas = response.dataKirimBerkas;
						setFrmKirimBerkasCuti(dataKirimBerkas);

						// reload data $tblKirimBerkas
						$tblKirimBerkas.clear();
						$tblKirimBerkas.rows.add(response.data).draw();


						// reload data $tblRiwayatKirimBerkas
						$tblRiwayatKirimBerkas.ajax.reload();
					}

					bootbox.alert(response.msg);
				},
				error: function() {
					bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
				},
				complete: function() {
					hideLoadingNotification();
				}
			}); // end of $.ajax
		} // end of if($('#frmKirimBerkasCuti').valid())
	});



}); // end of document ready

</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<?php $this->load->view('sdm/view_general'); ?>