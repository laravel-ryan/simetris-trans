<style>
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
#tableLaporan .no{
	background-color: #EEE; 
}
/* BEGIN HUGE DATATABLE*/
table.dataTable tbody tr.selected{
	background-color: #B0BED9 !important;
}
table.dataTable{
	width: 100% !important;
	border-collapse:collapse;
}
table.dataTable thead{
	background-color: #EEE !important; 
}
table.dataTable thead tr th{
	border-bottom: none !important;
	border-left: 1px solid #ccc !important;
	border-right: 1px solid #ccc !important;
	border-top: 1px solid #ccc  !important;
}
table.dataTable td{
	padding: 3px 10px !important;
	border: 1px solid #CCC !important;
}
table.dataTable tr.odd{
	background-color: #FCFAF0 ;
} 
.dataTables_wrapper .dataTables_filter {
	float:none;
	text-align:left;
	padding:10px 0px;
}
.input-tanggal {
	width: 105px;
}
</style>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
	</div>
</div>
<div class="row-fluid">
	<span class="blinker right">LAPORAN SURAT PERMINTAAN KOMPONEN DARAH</span>
</div>
<br>
<div id="divContentLaporan" class="span12 well">
	<div class="bs-docs-example">
		<div class="row-fluid">
			<form id="formCari" method="POST">
				<legend><h4>FILTER PENCARIAN</h4></legend>
				<div class="span5">
					<table>
						<tr>
							<td><label for="cbxTglPengolahan"><input type="checkbox" id="cbxTglPengolahan" />&nbsp;Tgl. Permintaan Darah</label></td>
							<td>
								<div id="dateTglAwalPengolahan" class="input-append date">
									<input type="text" id="inputCariTglAwal" name="inputCariTglAwal" class="input-tanggal" data-format="dd-MM-yyyy hh:mm" value="<?php echo date("d-m-Y") . ' 00:00'; ?>"/>
									<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
								</div> &nbsp;s/d
								<div id="dateTglAkhirPengolahan" class="input-append date">
									<input type="text" id="inputCariTglAkhir" name="inputCariTglAkhir" class="input-tanggal" data-format="dd-MM-yyyy hh:mm" value="<?php echo date("d-m-Y") . ' 00:00'; ?>"/>
									<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
								</div>
							</td>
						</tr>
						<tr>
							<td><label for="cbxGoldar"><input type="checkbox" id="cbxGoldar" />&nbsp;Golongan Darah</label></td>
							<td>
								<select name="inputCariGoldar" id="inputCariGoldar" class="dropDown">
									<option value="">...</option>
									<option value="1">A</option>
									<option value="2">B</option>
									<option value="3">AB</option>
									<option value="4">O</option>
									<option value="5">TIDAK TAHU</option>
								</select>
							</td>					
						</tr>
						<tr>
							<td></td>
						</tr>
					</table>
				</div>
				<div class="span5">
					<table>
						<tr>
							<td><label for="cbxKomponen"><input type="checkbox" id="cbxKomponen" />&nbsp;Jenis Darah</label></td>
							<td>
								<select name="inputCariKomponen" id="inputCariKomponen" class="dropDown">
									<option value="">...</option>
									<option value="01.17.001">Whole Blood</option>
									<option value="01.17.002">Komponen TC</option>
									<option value="01.17.015">Komponen PRC</option>
									<option value="01.17.016">Komponen FFP</option>
									<option value="01.17.017">Komponen AHF</option>
									<option value="01.17.018">Komponen FP</option>
									<option value="01.17.020">Komponen WRC</option>
									<option value="01.17.019">Komponen FP</option>
								</select>					
							</div>
						</td>
						<tr>
							<td><label for="cbxNoRm"><input type="checkbox" id="cbxNoRm" />&nbsp;No. Rekam Medis</label></td>
							<td><input type="text" id="inputCariNoRm" name="inputCariNoRm" class="input-large"/></td>
						</tr>
						<tr>
							<td><label for="cbxStatus"><input type="checkbox" id="cbxStatus" />&nbsp;Status Distribusi</td>
							<td>
								<select name="inputStatus" id="inputStatus" class="dropDown">
									<option value="1">All</option>
									<option value="2">Sudah Diterima</option>
									<option value="3">Belum Diterima</option>
								</select>					
							</td>
						</tr>
					</table>
				</div>
<!-- 				<div class="span5">
					<table>
					</table>
				</div> -->
				<td>
					<div class="btn-group">
						<button type="button" id="btnRefresh" class="btn btn-success"><i class="icon-white icon-refresh"></i>Refresh</button>
						<button type="button" id="btnExcel" class="btn btn-inverse"><i class="icon-white icon-download-alt"></i>Download</button>
						<button type="submit" id="btnCari" class="btn btn-info"><i class="icon-white icon-search"></i>Cari</button>
					</div>
				</td>
			</form>
		</div>
		<div class="row-fluid wrapper-judul">
			<h4 class="judul"><?php echo $kodeMapping['titleMenu']; ?></h4>
		</div>
		<div class="row-fluid">
			<table id="tableLaporan" class="">
				<thead>
					<tr>
						<?php
						if (!empty($header)) {
							foreach ($header as $value) {
								echo '<th>' . $value . '</th>';
							}
						}
						?>
					</tr>
				</thead>
				<tbody id="body_lap"></tbody>
			</table>
		</div>
	</div>
</div>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global_pelayanan.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script>

var $tableLaporan = '';

$(document).ready(function () {

	$tableLaporan = $('#tableLaporan').DataTable({
		scrollY: true,
		scrollX: true,
		scrollCollapse: true,
		pagingType: 'full_numbers',
		pageLength: 50,
		bLengthChange: false,
		bFilter: true,
		columns: [
			{data: null, name: 'NO'},
			{data: 'TGL_REQ', name: 'TGL_REQ'},
			{data: 'NO_RM', name: 'NO_RM'},
			{data: 'NAMA', name: 'NAMA'},
			{data: 'GOLDAR', name: 'GOLDAR'},
			{data: 'RHESUS', name: 'RHESUS'},
			{data: 'BANGSAL', name: 'BANGSAL'},
			{data: 'KOMPONEN', name: 'KOMPONEN'},
			{data: 'PERMINTAAN', name: 'PERMINTAAN'},
			{data: 'JUMLAH', name: 'JUMLAH'},
			{data: 'JAM_REQ', name: 'JAM_REQ'},
			{data: 'PENGAMBIL', name: 'PENGAMBIL'},
		],
		rowCallback: function (row, data, index) {
			var page_info = $tableLaporan.page.info();
			var start = page_info.start;
			var no = start + index + 1;
			$(row).find('td:eq(0)').html(no);
			$('td', row).attr('nowrap', 'nowrap');
		}
	});

	$('#dateTglAwalPengolahan, #dateTglAkhirPengolahan').datetimepicker({
		language: 'pt-BR',
		autoclose: true,
		format: 'dd-MM-yyyy hh:mm',
		pickTime: true
	});

	$('#cbxTglPengolahan').prop('checked', true);

	$('#formCari').validate({
		submitHandler: function (form) {
			load_data();
			return  false;
		}
	});

});

function load_data() {
	$.ajax({
		url: "<?php echo site_url('uptd/laporan_surat_permintaan_komponen_darah/cariData') ?>",
		type: 'post',
		data: $('#formCari').serialize(),
		dataType: 'json',
		beforeSend: function () {
			$("#loading").modal('show');
			$tableLaporan.clear().draw();
		},
		success: function (response) {
			$tableLaporan.rows.add(response['data']).draw();
			if (response['msg']) {
				bootbox.alert(response['msg']);
			}
		},
		complete: function () {
			$("#loading").modal('hide');
		}
	});
}

$(document).on('focus', '#inputCariTglAwal, #inputCariTglAkhir', function () {
	$(this).mask("99-99-9999");
});


$(document).on('change', '#cbxTglPengolahan', function () {
	if ($(this).is(':checked')) {
		$('#inputCariTglAwal, #inputCariTglAkhir').val(getServerDate());
	} else {
		$('#inputCariTglAwal, #inputCariTglAkhir').val('');
	}
});
$(document).on('change', '#cbxNoBarcode', function () {
	if ($(this).is(':checked')) {
		$('#inputNoBarcode').focus();
	} else {
		$('#inputNoBarcode').val('');
	}
});

$(document).on('change', '#cbxNoKantong', function () {
	if ($(this).is(':checked')) {
		$('#inputNoKantong').focus();
	} else {
		$('#inputNoKantong').val('');
	}
});

$(document).on('change', '#cbxNoRm', function () {
	if ($(this).is(':checked')) {
		$('#inputCariNoRm').focus();
	} else {
		$('#inputCariNoRm').val('');
	}
});

$(document).on('change', '#cbxGoldar', function () {
	if ($(this).is(':checked')) {
		$('#inputCariGoldar').focus();
	} else {
		$('#inputCariGoldar').val('');
	}
});

$(document).on('change', '#cbxKomponen', function () {
	if ($(this).is(':checked')) {
		$('#inputCariKomponen').focus();
	} else {
		$('#inputCariKomponen').val('');
	}
});

$(document).on('change', '#cbxStatus', function () {
	if ($(this).is(':checked')) {
		$('#inputStatus').focus();
	} else {
		$('#inputStatus').val('');
	}
});


$(document).on('focus', '#inputCariNoRm', function () {
	$('#cbxNoRm').prop('checked', true);
});

$(document).on('focus', '#inputCariGoldar', function () {
	$('#cbxGoldar').prop('checked', true);
});

$(document).on('focus', '#inputCariKomponen', function () {
	$('#cbxKomponen').prop('checked', true);
});

$(document).on('focus', '#inputNoBarcode', function () {
	$('#cbxNoBarcode').prop('checked', true);
});

$(document).on('focus', '#inputNoKantong', function () {
	$('#cbxNoKantong').prop('checked', true);
});

$(document).on('focus', '#inputStatus', function () {
	$('#cbxStatus').prop('checked', true);
});



$(document).on('blur', '#inputNoBarcode', function () {
	if ($(this).val() === '') {
		$('#cbxNoBarcode').prop('checked', false);
	}
});

$(document).on('blur', '#inputNoKantong', function () {
	if ($(this).val() === '') {
		$('#cbxNoKantong').prop('checked', false);
	}
});

$(document).on('blur', '#inputStatus', function () {
	if ($(this).val() === '') {
		$('#cbxStatus').prop('checked', false);
	}
});

$(document).on('click', '#btnRefresh', function () {
	clear_form('formCari');
	$('#cbxTglPengolahan').prop('checked', true);
	$('#inputCariTglAwal, #inputCariTglAkhir').val(getServerDate() + ' ' + getServerTime());
	$tableLaporan.clear().draw();
});


$('#tableLaporan tbody').on('click', 'tr', function () {
	if ($(this).hasClass('selected')) {
		$(this).removeClass('selected');
	} else {
		$tableLaporan.$('tr.selected').removeClass('selected');
		$(this).addClass('selected');
	}
});

$(document).on('click', '#btnExcel', function () {
	var url = "<?php echo site_url('uptd/laporan_surat_permintaan_komponen_darah/load_data_excel') ?>" + "?" + $('#formCari').serialize();
	$.fileDownload(url, {
		preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
		failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>"
	});
	return false;
});

</script>