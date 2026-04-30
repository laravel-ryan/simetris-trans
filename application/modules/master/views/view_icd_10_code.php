<script type="text/javascript">
	var link = document.createElement('link');
	link.rel = 'stylesheet';
	link.href = "<?php echo base_url() ?>assets/css/global/trans_farmasi.css";
	$("head").append(link);
</script>
<style type="text/css">
	div[id^="container"][class^="span"]{
		margin-bottom: 10px;
		padding-bottom: 0;
	}
	#hotTable{
		width: 100%;
		overflow: auto;
	}
	div.wrapper-judul{
		background-color: #333;
		color: #FFF;
		margin: 0px;
		text-align: justify;
	}
	h4.judul{
		display: inline-block;
		margin: 10px;
		padding: 0px;
	}
	div.wrapper-judul > button{
		margin: 5px;
	}
	.fl-right{
		float: right;
	}
	.warnakuning > td{
		background-color: yellow;
	}
	td.current{
		background-color: #E8FFD2;
	}
	.handsontable table td {
		white-space: pre-wrap;
	}
</style>

<!-- Main section -->
<div id="notifikasi" class="alert alert-info hide">
	<button type="button" class="close">&times;</button>
	<h4><p id="notifJudul"></p></h4>
	<p id="notifTeks"></p>
</div>
<div class="row-fluid">
	<div class="subheader span4" style="text-align: left;">
		<span class="blinker">MASTER ICD 10</span>
	</div>
	<div class="control-aksi span4" style="text-align: center;">
		<!-- <form class="form-inline" style="text-align: center;"> -->
		<div class="input-prepend input-append" title="Minimal 2 karakter kode/nama ICD 10">
			<span class="add-on" style="margin-top: 0; width: 60px;">Kode/Nama</span>
			<input id="keyword" name="search_status_pas" type="text" class="input-medium" value="">
			<button id="btnProses" type="button" class="btn btn-info" style="width: 60px; height: 21px; font-size: 11px;"><i class="fa fa-search"></i>&nbsp;Cari</button>
		</div>
	</div>
	<div class="control-aksi btn-group span4" style="text-align: right;">
		<!-- <button class="btn btn-danger" type="button" id="btnAksiHapus" disabled><i class="icon-white icon-trash"></i>&nbsp;Hapus</button> -->
		<button class="btn btn-success" type="button" id="btnAksiSimpan"><i class="fa fa-floppy-o"></i>&nbsp;&nbsp;<u>S</u>impan</button>
		<!-- <button class="btn btn-inverse" type="button" id="btnAksiCetak" disabled><i class="icon-white icon-print"></i>&nbsp;Cetak</button> -->
	</div>
</div>
<div class="form-wrapper">
	<div id="wrapperReadonly"></div>
	<!-- content goes here -->
	<div class="row-fluid">
		<div id="containerTable" class="span12">
			<div class="wrapper-judul">
				<h4 class="judul">Tabel ICD 10</h4>
				<!-- <button type="button" class="btnDump btn btn-inverse fl-right" data-table-id="hotTable"><i class="icon-white icon-wrench"></i>&nbsp;Dump Data</button> -->
			</div>
			<form id="formTable" class="form-horizontal">
				<div id="hotTable" class="">
					<!-- handsontable goes here -->
				</div>
			</form>
		</div>
	</div>
	<!-- end of content -->
</div>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/trans_farmasi.js"></script>
<!-- hidden modals go here -->
<div class="modalContainer">
	<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
		<div class="spinner"></div>
		<div class="div-notif">
			<span id="loading-notif" class="label label-important">Menyimpan</span>
		</div>
	</div>
</div>

<script type="text/javascript">
	var
			hotTablePos = [],
			$hotTable = $('#hotTable'),
			$hotTableInstance,
			updatedData = [];

	function hotRenderer(instance, td, row, col, prop, value, cellProperties) {
		if (cellProperties.type === 'checkbox') {
			Handsontable.CheckboxCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'numeric') {
			Handsontable.NumericCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'autocomplete') {
			Handsontable.AutocompleteCell.renderer.apply(this, arguments);
		} else {
			Handsontable.TextCell.renderer.apply(this, arguments);
		}
		;
		// styling readonly
		if (cellProperties.readOnly == true) {
			td.className += ' readonly';
		}
		// styling center
		if (cellProperties.align === 'center') {
			td.style.textAlign = 'center';
		}
		;

		$(td).parent('tr').removeClass('warnakuning');
		if (instance.getDataAtRowProp(row, 'edited')) {
			$(td).parent('tr').addClass('warnakuning');
		}
		td.style.color = 'black';
		td.style.fontWeight = 'bold';
	}
	; // end of hotRenderer

	function initHotTable() {
		updatedData = [];
		if ($hotTableInstance) {
			$hotTableInstance.destroy();
		}
		;
		$('#btnHapusTable').prop('disabled', true);

		$hotTable.html('');
		$hotTable.handsontable({
			autoWrapRow: true,
			data: [],
			scrollH: 'auto',
			scrollV: 'auto',
			stretchH: 'all',
			fillHandle: false,
			multiSelect: false,
			removeRowPlugin: true,
			rowHeaders: false,
			currentRowClassName: 'hot-current-row',
			enterMoves: function (evt) {
				if (evt.ctrlKey || evt.altKey) {
					return {row: 0, col: 0};
				} else {
					return {row: 0, col: 1};
				}
				;
			},
			enterBeginsEditing: false,
			width: function () {
				return $hotTable.width();
			},
			height: function () {
				return $(window).height() - 250;
			},
			colWidths: [35, 80, 200, 40, 40],
			dataSchema: {
				micd10_kode: null,
				micd10_penyakit: '',
				micd10_des: '',
				micd10_inacbgs_kode: '',
				micd10_inacbgs_kode_5: '',
				edited: false
			},
			colHeaders: [
				'KODE ICD SIMRS',
				'NAMA PENYAKIT',
				'DESKRIPSI',
				'KODE ICD INACBGS 4',
				'KODE ICD INACBGS 5'
			],
			columns: [
				{data: 'micd10_kode', type: 'text', align: 'center', readOnly: true},
				{data: 'micd10_penyakit', type: 'text', readOnly: true},
				{data: 'micd10_des', type: 'text'},
				{data: 'micd10_inacbgs_kode', type: 'text', align: 'center'},
				{data: 'micd10_inacbgs_kode_5', type: 'text', align: 'center'}
			],
			cells: function (row, col, prop) {
				this.renderer = hotRenderer;
			},
			afterChange: function (chg, src) {
				if (src === 'edit') {
					if (chg && chg[0][2] != chg[0][3]) {
						if (chg[0][1] == 'micd10_des' || chg[0][1] == 'micd10_inacbgs_kode' || chg[0][1] == 'micd10_inacbgs_kode_5') {
							$hotTable.handsontable('setDataAtRowProp', chg[0][0], 'edited', true);
							updatedData[chg[0][0]] = $hotTable.handsontable('getDataAtRow', chg[0][0]);
						}
						;
					}
					;
				}
				;
			},
			afterSelection: function (r, c, r2, c2) {
				hotTablePos = $hotTable.handsontable('getSelected');
			},
		});

		$hotTableInstance = $hotTable.handsontable('getInstance');
	}
	;

	function simpanTable() {
		$('#loading-notif').text('Menyimpan...')
		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('master/icd_10_code/simpan') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				updatedata: updatedData,
			},
		})
				.done(function (respon) {
					$('p#notifTeks').html(respon.msg);
				})
				.fail(function (jqXHR, textStatus) {
					$('p#notifTeks').text('Gagal mengupdate data!');
				})
				.always(function () {
					$('p#notifJudul').text('Informasi');
					$('#notifikasi').fadeIn('500');
					$('#loading').modal('hide');
					window.setTimeout("$('#notifikasi').fadeOut('500')", 3000);
				});
	}
	;

	function loadDataTable() {
		$('#loading-notif').text('Mengambil data ICD 10 Code...')
		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('master/icd_10_code/load') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				q: $('#keyword').val(),
			},
		})
				.done(function (respon) {
					if (respon) {
						initHotTable();
						$hotTableInstance.loadData(respon);
						$hotTableInstance.selectCell(0, 0);
					}
					;
				})
				.fail(function (jqXHR, textStatus) {
					$('p#notifTeks').text('Error mengambil data ICD 10 Code!');
					$('p#notifJudul').text('Informasi');
					$('#notifikasi').fadeIn('500');
					window.setTimeout("$('#notifikasi').fadeOut('500')", 3000);
				})
				.always(function () {
					$('#loading').modal('hide');
				});
	}
	;

	$(document).ready(function () {
		initHotTable();
		// end of custom function

		$('#btnAksiSimpan').on('click', function (evt) {
			simpanTable();
		});

		$('#btnProses').on('click', function (event) {
			initHotTable();
			if (('' + $('#keyword').val()).length > 1) {
				loadDataTable();
			} else {
				alert('Minimal 2 karakter untuk mencari!');
				$('#keyword').select();
			}
			;
		});

		$('.btnDump').on('click', function (event) {
			var $tempData = $('#' + $(this).data('tableId')).handsontable('getInstance');
			console.log($tempData.getData());
		});

		$('#keyword').on('keydown', function (event) {
			if (event.keyCode == 13) {
				event.preventDefault();
				$('#btnProses').trigger('click');
			}
			;
		});

		$('#keyword').select();
		initHotTable();
		loadDataTable();
	});

</script>