<!-- Style bootbox -->
<style>
	.bootbox{
		width: 300px !important;
		margin-left: -150px !important;
	}

	.bootbox .btn{
		height: 16px !important;
		width: 48px !important;
		padding-top: 5px !important;
	}
</style>

<style>
	.title{
		width:130px;
	}

	.tanggal{
		width:60px;
	}

	.add-on{
		margin-top: 0px !important;
	}

	thead th{
		text-align: center !important;
	}

	h4.judul{
		display: inline-block;
		margin: 10px;
		padding: 0px;
		color: #FFFFFF;
	}

</style>

<style>
	.dataTable tbody .result-search{
		background-color: #87e474 !important;
	}
	.dataTable tbody .canceled{
		background-color: #ff8989 !important;
	}
	.dataTable tbody .paid{
		background-color: #5cdc94 !important;
	}
	.dataTable tbody .verified{
		background-color: #87a7de !important;
	}
	.dataTable tbody .requested{
		background-color: #ffc107 !important;
	}
	.dataTable tbody .selected{
		background-color: #99FFFF !important;
	}
	.dataTable thead th{
		white-space: nowrap;
	}
	.dataTable tbody td{
		padding-left: 2px !important;
		padding-right: 2px !important;
		vertical-align: middle !important;
	}
</style>

<!-- part menu info loading proses -->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
	</div>
</div>

<!-- header -->
<div class="row-fluid">
	<span class="blinker right">Data Dokter Spesialis</span>
</div>

<div class="row-fluid" style="margin-top: 2px;">
	<div class="span12 well">
		<h5>Filter Pencarian</h5>
		<form action="" method="POST" id="formCari" class="form form-inline">
			<div class="row-fluid">
				<div class="span4">
					<table>
						<tbody>
							<tr>
								<td class="title"><input type="checkbox" name="cekNamaDokter" id="cekNamaDokter" value="1" checked=""/>&nbsp;<label for="cekNamaDokter">Nama Dokter</label></td>
								<td><input type="text" name="namaDokter" id="namaDokter" class="input input" value="" /></td>
							</tr>
							<tr>
								<td class="title"><input type="checkbox" name="cekSmf" id="cekSmf" value="1"/>&nbsp;<label for="cekSmf">Nama SMF</label></td>
								<td>
									<?php
									echo form_dropdown('smf', $optionsSmf, '', 'id="smf"');
									?>
								</td>
							</tr>
							<tr>
								<td class="title"></td>
								<td><button type="submit" id="btnCari"class="btn btn-info"><i class="icon icon-white icon-search"></i>Cari</button></td>
							</tr>
						</tbody>
					</table> 
				</div>
			</div>
		</form>
	</div>
</div>

<div class="row-fluid" style="margin-top: 2px;">
	<div class="span12 well">
		<div class="row-fluid" style="background-color: #303030;">
			<div class="span6">
				<h4 class="judul">Data Dokter</h4>
			</div>
			<div class="span5" style="text-align: right; margin-top: 8px; color: #FFFFFF;">
			</div>
		</div>
		<div>
			<table class="table table-bordered table-hover" id="tableCari" style="margin-top: 3px; width: 100%;">
			</table>
		</div>
	</div>
</div>
<br>
<br>

<script type="text/javascript">
	$(document).ready(function () {
		$('.date').datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			endDate: new Date(),
			autoclose: true
		});
	});

	$(document).ready(function () {
		$(document).on("keydown", "input,select,textarea", function (event) {
			if (event.keyCode === 13) {
				var formInput = $('#formCari').find('input,select,textarea');
				var idx = formInput.index(this);
				if (idx > -1 && (idx + 1 < formInput.length)) {
					var nextInput = formInput[idx + 1];
					while ((nextInput.disabled || nextInput.type === "hidden") && (idx + 1 < formInput.length)) {
						idx++;
						nextInput = formInput[idx + 1];
					}
					nextInput.focus();
				}
				return false;
			}
		});
	});

	/*
	 * @param {type} identitas
	 * @returns {undefined}menghapus pesan error validasi berdasarkan identitas tag tertentu
	 */
	function resetErrorValidationField(identitas) {
		var parent = $(identitas).parent();
		parent.find('div[class*=popover]').not('.popover-inner, .popover-content').remove();
		$(identitas).removeClass('error');
		var divError = $(identitas).parents("div[class*=error]").eq(0);
		divError.removeClass('error');
	}

	function rmFormater(namaDokter) {
		var lengthRM = namaDokter.length;

		var result = '';
		for (var i = lengthRM; i < 8; i++) {
			result += '0';
		}
		return result + namaDokter;
	}

	$(document).on('click', '#cekSmf', function () {
		if ($(this).is(':checked')) {
			$('#smf').attr('required', true);
		} else {
			$('#smf').val('');
			$('#smf').removeAttr('required');
			resetErrorValidationField('#smf');
		}
	});

	$(document).on('change', '#smf', function () {
		if ($(this).val() !== '') {
			$('#cekSmf').prop('checked', true);
		} else {
			$('#cekSmf').prop('checked', false);
			$(this).removeAttr('required');
			resetErrorValidationField('#smf');
		}
	});

	$(document).on('change', '#cekNamaDokter', function () {
		if ($(this).is(':checked')) {
			$('#namaDokter').attr('required', true);
		} else {
			$('#namaDokter').val('');
			$('#namaDokter').removeAttr('required');
			resetErrorValidationField('#namaDokter');
		}
	});

	$(document).on('change', '#namaDokter', function () {
		if ($(this).val() !== '') {
			$('#cekNamaDokter').prop('checked', true);
		} else {
			$('#cekNamaDokter').prop('checked', false);
			$(this).removeAttr('required');
			resetErrorValidationField('#namaDokter');
		}
	});

	$(document).on('click', '#btnReset', function () {
		$('#smf').val('0');
		$('#cekSmf').prop('checked', false);
		$('#namaDokter').val('');
		$('#cekNamaDokter').prop('checked', false);
	});

	$(document).ready(function () {
		$('#formCari').validate({
			submitHandler: function () {
				$.ajax({
					type: 'POST',
					url: "<?php echo site_url('sdm/dokter_spesialis/load_data'); ?>",
					data: $('#formCari').serialize(),
					dataType: 'json',
					beforeSend: function () {
						$("#loading").modal('show');
						dtTableCari.clear().draw();
					},
					error: function (xhr, status) {
						$("#loading").modal('hide');
						bootbox.alert("Terjadi masalah saat request data. Hubungi Administrator");
					},
					success: function (res) {
						$("#loading").modal('hide');
						if (res.data) {
							dtTableCari.rows.add(res.data).draw();
						} else {
							bootbox.alert(res.message);
						}
						dtTableCari.columns.adjust();
					}
				});
				return false;
			}
		});
	});

</script>

<script>
	var dtTableCari;

	$(document).ready(function () {
		dtTableCari = $('#tableCari').DataTable({
			data: null,
			scrollY: 350,
			scrollX: true,
			paging: false,
			info: false,
			searching: false,
			ordering: true,
			header: false,
			footer: true,
			oLanguage: {"sZeroRecords": "", "sEmptyTable": ""},
			columns: [
				{data: null, title: 'No', visible: true, width: "10px", className: "dt-center th-nowrap", orderable: false},
				{name: 'KODE_DOKTER', data: 'KODE_DOKTER', title: 'KODE DOKTER', visible: false, className: "dt-left th-nowrap"},
				{name: 'ID_FILE', data: 'ID_FILE', title: 'ID_FILE', visible: false, className: "dt-left th-nowrap"},
				{name: 'NAMA_SMF', data: 'NAMA_SMF', title: 'NAMA SMF', visible: true, className: "dt-left th-nowrap"},
				{name: 'NAMA_DOKTER', data: 'NAMA_DOKTER', title: 'NAMA DOKTER', visible: true, className: "dt-left th-nowrap"},
				{name: 'NIP', data: 'NIP', title: 'NIP', visible: true, className: "dt-left th-nowrap"},
				{name: 'NO_SK', data: 'NO_SK', title: 'NO SK', visible: true, className: "dt-center"},
				{name: 'TGL_SK', data: 'TGL_SK', title: 'TANGGAL SK', visible: true, className: "dt-center"},
				{name: 'TGL_AWAL', data: 'TGL_AWAL', title: 'TANGGAL AWAL', visible: true, className: "dt-center"},
				{name: 'TGL_AKHIR', data: 'TGL_AKHIR', title: 'TANGGAL AKHIR', visible: true, className: "dt-center"},
				{name: 'NAMA_FILE', data: 'NAMA_FILE', title: 'NAMA_FILE', visible: false, className: "dt-left"},
				{name: 'BTN_PREVIEW_FILE', data: null, title: 'FILE', visible: true, className: "dt-left",
					render: function (data, type, full, meta) {
						var html = '';
						if (full.ID_FILE) {
							html += '<button type="button" class="btnPreviewFile btn btn-inverse" data-file=' + full.ID_FILE + '/><i class="icon-white icon-file"></i>File</button>';
						}
						return html;
					}
				}
			],
			rowCallback: function (row, data, index) {
				var page_info = dtTableCari.page.info();
				var start = page_info.start;
				var no = start + index + 1;
				$(row).find('td:eq(0)').html(no);
			}
		});
		dtTableCari.columns.adjust();
	});

	$(document).on('click', '.btnPreviewFile', function () {
		var file = $(this).data('file');
		if (file) {
			var url = "<?php echo site_url('sdm/dokter_spesialis/preview_file'); ?>" + '/' + file;
			var windowName = "cetak hasil lab";
			window.open(url, windowName, "height=600,width=900");
		} else {
			bootbox.alert("Belum ada Berkas");
		}
	});
</script>