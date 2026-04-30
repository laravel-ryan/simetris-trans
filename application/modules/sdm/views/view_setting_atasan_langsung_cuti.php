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
#tblFilter td:nth-child(even) {
	padding-right: 15px;
}
.usulan-belum-verifikasi {
	background-color: #5BC0DE;
}
.usulan-verif-pj {
	background-color: #E5EC8A;
	color: #555;
}
.usulan-verif-atasan-langsung {
	background-color: #F3B664;
	color: #555;
}
.usulan-disetujui {
	background-color: #0FE09A;
}
.usulan-tidak-disetujui {
	background-color: #BD362F;
}
.input-prepend .checkbox {
	margin-top: 5px;
	margin-right: 7px;
	margin-left: 5px;        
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

#tblKaSatker tbody td:nth-child(n+1):nth-last-child(n+10) {
padding-top: 0px;
padding-right: 0px;
padding-bottom: 0px;
padding-left: 0px;
height: 22px;
line-height: 21px;
}

table.dataTable tbody td button {
width: 100%;
height: 100%;
}
table.dataTable thead th {
vertical-align: middle;
}
label.no-margin-bottom {
	margin-bottom: 0px;
}
b.v-align-middle {
	vertical-align: middle;
}

div.div-notif span.label {
	display: inline;
	padding: 4px 4px;
}
span#loading-notif::after {
	content: '\A';
	white-space: pre;
}
.input-max-width {
	width: 100%;
}
</style>
<div class="row-fluid">
	<span class="blinker right" style="padding-bottom: 5px;">SDM - SETTING ATASAN LANGSUNG CUTI</span>
</div>

<div class="row-fluid well">
<form id="frmFilter" onsubmit="return false;">
		<div class="span6">
				<table id="tblFilter" style="margin-top: 5px;">
					<tr>
						<td class="nowrap" style="vertical-align: bottom; width: 45px;"><label for="filterSatker">Satker</label></td>
						<td>
							<?php showDropdownSatkerByUserPrivilege('name="filterSatker[]" id="filterSatker" multiple style="width: 217px;" placeholder="-- Pilih Satker --"'); ?>
							<button type="button" id="btnCari" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Cari</button>
						</td>
					</tr>
				</table>
		</div>
	</form>
</div>

<div class="row-fluid well" style="margin-bottom: 25px;">
	<div class="row-fluid wrapper-judul">
		<div class="span6">
			<h4 class="judul">DAFTAR ATASAN LANGSUNG SATUAN KERJA</h4>
		</div>
		<div class="span6">
			<div class="btn-group right" style="margin-top: 6px; ">
				<button type="button" id="btnUbah" class="btn btn-warning" disabled><i class="fa fa-lg fa-edit"></i> Ubah</button>
				<button type="button" id="btnSimpan" class="btn btn-success" disabled><i class="fa fa-lg fa-save"></i> Simpan</button>
				<button type="button" id="btnBatal" class="btn btn-danger" disabled><i class="fa fa-lg fa-undo"></i> Batal</button>
			</div>
		</div>
	</div>
	<table id="tblKaSatker" class="table table-bordered table-striped" style="width: 100%;">
	</table>
</div>

<script type="text/javascript">
$(document).ready(function () {

	$('#filterSatker').multiselect({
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
			if (element) {
				let currentMsuKode = element.val();
				if (checked) {
					let arrChkElm = []
						, arrChkVal = []
						;
					$('ul.multiselect-container input[type="checkbox"]').each(function (i, val) {
						let regex = new RegExp('^' + currentMsuKode + '.*'); // LIKE LET%
						let $currentVal = $(val)
							;
						if ($currentVal.val().match(regex)) {
							arrChkElm.push($currentVal);
							arrChkVal.push($(val).val());
						}
					});
					$('#filterSatker').multiselect('select', arrChkVal);
				}
			}
		}
	});

	let coldefs = [
		{data: null, className: 'dt-center nowrap', orderable: false},
		{data: "NAMA_SATKER", title: "Satker", className: 'nowrap'},
		{
			data: null, 
			title: "Kepala/Atasan Langsung Penandatangan Cuti", 
			className: 'dt-center nowrap',
			orderable: false,
			render: function (data, type, row, meta) {
				let html = '<input type="hidden" class="kodePegawai input-max-width" name="kodePegawai[]">';
				return html;
			}
		},
	];

	let tblKaSatkerInitialized = false;
	$tblKaSatker = $('#tblKaSatker').DataTable({
		scrollY: "520px",
		scrollX: true,
		paging: false,
		//order: [[0, "asc"]],
		dom: 't',
		columns: coldefs,
		rowCallback: function (row, data, index) {
			let no = index + 1;

			$(row).find('td:eq(0)').html(no);
			let $elmKodePegawai = $(row).find('.kodePegawai');
			$elmKodePegawai.select2({
				placeholder: "Nama Ka. Saker",
				minimumInputLength: 1,
				ajax: { 
					url: '<?php echo site_url('sdm/setting_atasan_langsung_cuti/listKaSatker'); ?>',
					dataType: 'json',
					type: 'post',
					data: function (term, page) {
						return {
							q: term,
						};
					},
					results: function (data, page) {
						return { results: data.data };
					},
					cache: true
				}
			});

			$elmKodePegawai.select2('data', {id: data.KODE_PEGAWAI, text: data.NAMA_PEGAWAI});
			$elmKodePegawai.select2('enable', false);
		},
		initComplete: function (settings, json) {
			tblKaSatkerInitialized = true;
		}
	}); // $tblKaSatker

	$(document).on('change', '#tblKaSatker tbody input', function (e) {
		let currentProp = $(this);
		let currentTr = currentProp.closest('tr');
		let currentData = $tblKaSatker.row(currentTr).data();
		let kodeTrans = currentData.KODE_SATKER;
		let isParent = currentData.IS_PARENT;
		;

		if (currentProp.hasClass('kodePegawai')) {
			let dataList = $tblKaSatker.data().toArray();
			let selected = currentProp.select2('data');
			let newData = {SAVE_ME: '1', KODE_PEGAWAI: selected.id, NAMA_PEGAWAI: selected.text};

			// set perubahan pada baris yg dipilih
			$.extend(currentData, newData);

			// konfirmasi perubahan satker (berdasarkan struktur organisasi) di bawahnya
			if(isParent == '0') {
				e.stopImmediatePropagation();
				return false;

			}

			bootbox.confirm("Apakah akan <i>mengupdate</i> semua satker di bawah " + currentData.NAMA_SATKER.trim() + "?", function(confirm) {

				if(confirm) {
					$.each(dataList, function(i, row) {
						if(row.KODE_PARENT && row.KODE_PARENT.indexOf(kodeTrans) > -1) {
							$.extend(row, newData);
							$('#tblKaSatker tbody tr').eq(i).find('input.kodePegawai').select2('data', {id: selected.id, text: selected.text});
						}
					});

				}
			});

		}

		e.stopImmediatePropagation();
	});

	$('input, textarea', '#frmFilter').on('keypress', function (event) {
		if (event.keyCode == 13) {
			$('#btnCari').click();
		}
		event.stopImmediatePropagation();
	});

	$('#btnCari').on('click', function () {
		let frm = $('#frmFilter').serializeObject()

		$.ajax({
			url: '<?php echo site_url('sdm/setting_atasan_langsung_cuti/listSatker'); ?>',
			type: 'post',
			dataType: 'json',
			data: frm,
			beforeSend: function () {
				showLoadingNotification('Sedang meminta data. Mohon tunggu..');
			},
			success: function (response) {
				if (response.status) {
					$tblKaSatker.clear();
					$tblKaSatker.rows.add(response.data).draw();

					$('#btnUbah').prop('disabled', false);
					$('#btnSimpan').prop('disabled', true);
					$('#btnBatal').prop('disabled', true);
				} else {
					bootbox.alert(response.msg);
				}

			},
			error: function () {
				bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
			},
			complete: function () {
				hideLoadingNotification();
			}
		});
	});

	$(document).on('click', '#btnUbah', function (event) {
		$(this).prop('disabled', true);
		$('#btnSimpan').prop('disabled', false);
		$('#btnBatal').prop('disabled', false);

		$('#tblKaSatker tbody input').each(function(i, val) {
			$(val).select2('enable', true);
		});

	});

	$(document).on('click', '#btnBatal', function (event) {
		$('#btnCari').click();

	});

	$(document).on('click', '#btnSimpan', function (event) {
		$.ajax({
			url: '<?php echo site_url('sdm/setting_atasan_langsung_cuti/simpan'); ?>',
			type: 'post',
			dataType: 'json',
			data: {
				data: $tblKaSatker.data().toArray(),
				filter: $('#frmFilter').serializeObject()
			},
			beforeSend: function () {
				showLoadingNotification('Sedang meminta data. Mohon tunggu..');
			},
			success: function (response) {
				if (response.status) {
					$tblKaSatker.clear();
					$tblKaSatker.rows.add(response.data).draw();

					$('#btnUbah').prop('disabled', false);
					$('#btnSimpan').prop('disabled', true);
					$('#btnBatal').prop('disabled', true);
				} else {
					bootbox.alert(response.msg);
				}

				bootbox.alert(response.msg);
			},
			error: function () {
				bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
			},
			complete: function () {
				hideLoadingNotification();
			}
		});

		event.stopImmediatePropagation();
	});
}); // end of document ready


</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<?php $this->load->view('sdm/view_general'); ?>