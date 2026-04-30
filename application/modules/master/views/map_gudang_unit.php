<script type="text/javascript">
	var link=document.createElement('link');
	link.rel='stylesheet';
	link.href="<?php echo base_url() ?>assets/css/global/trans_farmasi.css";
	$("head").append(link);
</script>
<style type="text/css">
#main-window-container {
  width: 90%;
}
div[id^="container"][class^="span"] { margin-bottom: 10px; padding-bottom: 0; }
#hotUnit, #hotGudang { width: 100%; overflow: auto; }
div.wrapper-judul { margin: 0px; text-align: justify; }
h4.judul { display: inline-block; margin: 10px; padding: 0px; }
div.wrapper-judul > button { margin: 5px; }
.fl-right { float: right; }
</style>

<!-- Main section -->
	<div id="notifikasi" class="alert alert-info hide">
		<button type="button" class="close">&times;</button>
		<h4><p id="notifJudul"></p></h4>
		<p id="notifTeks"></p>
	</div>
	<div class="row-fluid">
		<div class="subheader span4" style="text-align: left;">
			<span class="blinker">MASTER MAP GUDANG PER UNIT</span>
		</div>
		<div class="control-aksi span4" style="text-align: center;">
			<!-- <form class="form-inline" style="text-align: center;"> -->
			<div class="input-prepend input-append" title="Unit ID / Unitname / Nama">
				<span class="add-on" style="margin-top: 0; width: 150px;">Nama/Kode Unit Instalasi</span>
				<input id="q" name="q" type="text" class="input-medium" value="<?php echo !empty($unit->MINS_KODE) ? $unit->MINS_KODE : ''; ?>">
				<button id="btnProses" type="button" class="btn btn-success" style="width: 60px; height: 21px; font-size: 11px;"><i class="icon-ok icon-white"></i>&nbsp;Cari</button>
			</div>
		</div>
		<div class="control-aksi btn-group span4" style="text-align: right;">
			<button class="btn btn-success" type="button" id="btnAksiSimpan"><i class="icon-white icon-download-alt"></i>&nbsp;<u>S</u>impan</button>
		</div>
	</div>
	<div class="form-wrapper">
		<div id="wrapperReadonly"></div>
		<!-- content goes here -->
		<div class="row-fluid">
			<div id="containerUnit" class="span6">
				<div class="wrapper-judul">
					<h4 class="judul">Daftar Unit Instalasi</h4>
				</div>
				<form id="formUnit" class="form-horizontal">
					<div id="hotUnit" class="">
						<!-- handsontable goes here -->
					</div>
				</form>
			</div>
			<div id="containerGudang" class="span6">
				<div class="wrapper-judul">
					<h4 class="judul">Daftar Gudang dan Printer</h4>
					<div id="loadingGudang" class="small-spinner spinner-white" style="display: none;"></div>
					<h4 id="teksNamaUnit" class="judul"></h4>
					<button id="btnHapusGudang" type="button" class="btn fl-right" disabled><i class="icon-minus"></i></button>
					<button id="btnTambahGudang" type="button" class="btn fl-right" disabled><i class="icon-plus"></i></button>
				</div>
				<form id="formGudang" class="form-horizontal">
					<div id="hotGudang" class="">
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
				<span id="notif" class="label label-important">Menyimpan</span>
			</div>
		</div>
	</div>

<script type="text/javascript">
	var hotUnitPos = [];
	var $hotUnit = $('#hotUnit');
	var $hotUnitInstance;

	var hotGudangPos = [];
	var $hotGudang = $('#hotGudang');
	var $hotGudangInstance;

	var allGudang = <?php echo $allGudangJson; ?>;
	var allPrinter = <?php echo $allPrinterJson; ?>;

	function hotRenderer(instance, td, row, col, prop, value, cellProperties) {
		if (cellProperties.type === 'checkbox') {
			Handsontable.CheckboxCell.renderer.apply(this, arguments);
		}
		else if (cellProperties.type === 'numeric') {
			Handsontable.NumericCell.renderer.apply(this, arguments);
		}
		else if (cellProperties.type === 'autocomplete') {
			Handsontable.AutocompleteCell.renderer.apply(this, arguments);
			td.title = 'Ketik untuk menampilkan pilihan...';
			return true;
		}
		else if (cellProperties.type === 'date') {
			Handsontable.DateCell.renderer.apply(this, arguments);
			return true;
		}
		else{
			Handsontable.TextCell.renderer.apply(this, arguments);
		};
		// styling readonly
		if (cellProperties.readOnly == true) {
			td.className += ' readonly';
		}
		// styling center
		if (cellProperties.align === 'center') {
			td.style.textAlign = 'center';
		};
		// styling custom class
		if (cellProperties.class) {
			td.className += ' '+cellProperties.class;
		};
		// styling bg color
		if (cellProperties.backgroundColor) {
			td.style.backgroundColor = cellProperties.backgroundColor;
		};
	}; // end of hotRenderer

	function initHotUnit() {
		if($hotUnitInstance){
			$hotUnitInstance.destroy();
		};

		$hotUnit.html('');
		$hotUnit.handsontable({
			autoWrapRow: true,
			data: [],
			minRows: 1,
			scrollV: true,
			stretchH: 'all',
			fillHandle: false,
			multiSelect: false,
			removeRowPlugin: true,
			rowHeaders: false,
			currentRowClassName: 'hot-current-row',
			enterMoves: {row: 0,col: 0},
			enterBeginsEditing: false,
			width: function () {
				return $hotUnit.width();
			},
			height: function () {
				return $(window).height() - 250;
			},
			colWidths: [50,150],
			dataSchema: {
				MINS_KODE: null,
				MINS_NAMA: '',
			},
			colHeaders: [
				'KODE UNIT',
				'NAMA UNIT INSTALASI',
			],
			columns: [
				{data: 'MINS_KODE', type: 'text', align: 'center', readOnly: true},
				{data: 'MINS_NAMA', type: 'text', readOnly: true},
			],
			cells: function (row, col, prop) {
				this.renderer = hotRenderer;
			},
			afterChange: function(chg, src) {

			},
			afterSelection: function (r, c, r2, c2) {
				initHotGudang();
				var unit = $hotUnit.handsontable('getDataAtRow', r);
				$('#teksNamaUnit').html('('+unit.MINS_NAMA+')');
				loadDataGudang(unit.MINS_KODE);
				hotUnitPos = $hotUnit.handsontable('getSelected');
				var changeurl = "<?php echo site_url('master/map_gudang_unit/index') ?>/" + unit.MINS_KODE;
				window.history.pushState(null, document.title, changeurl);
			},
			beforeKeyDown: function(evt) {
				// pilih baris
				// if (!evt.ctrlKey && evt.keyCode === 13 && $.trim($hotUnit.handsontable('getDataAtRowProp',hotUnitPos[0],'username')) != '') {
				// 	$hotUnit.handsontable('deselectCell');
				// 	var row;
				// 	if ($hotGudangInstance.countRows() <= 0) {
				// 		$hotGudangInstance.alter('insert_row');
				// 		row = 0;
				// 	}
				// 	else {
				// 		row = $hotGudangInstance.countRows() - 1;
				// 	};
				// 	$hotGudangInstance.selectCell(row, 0);
				// 	$('#btnTambahGudang,#btnHapusGudang').prop('disabled', false);
				// };
			},
		});
		
		$hotUnitInstance = $hotUnit.handsontable('getInstance');
	};

	function initHotGudang() {
		if($hotGudangInstance){
			$hotGudangInstance.destroy();
		};
		$('#btnHapusGudang').prop('disabled', true);

		$hotGudang.html('');
		$hotGudang.handsontable({
			autoWrapRow: true,
			data: [],
			minRows: 1,
			scrollV: 'auto',
			stretchH: 'all',
			fillHandle: false,
			multiSelect: false,
			removeRowPlugin: true,
			rowHeaders: true,
			currentRowClassName: 'hot-current-row',
			enterMoves: {row: 0,col: 0},
			enterBeginsEditing: false,
			width: function () {
				return $hotGudang.width();
			},
			height: function () {
				return $(window).height() - 250;
			},
			colWidths: [80,50],
			dataSchema: {
				MUG_KODE: null,
				OPSI_GUDANG: '',
				OPSI_GUDANG_LAIN: '',
				OPSI_PRINTER: '',
				IS_DEFAULT: '0',
			},
			colHeaders: [
				'KODE',
				'GUDANG/SATELIT FARMASI',
				'GUDANG/SATELIT LAIN',
				'PRINTER',
				'DEFAULT',
			],
			columns: [
				{data: 'MUG_KODE', width: 80, type: 'text', align: 'center', readOnly: true},
				{
					data: 'OPSI_GUDANG', 
					type: 'autocomplete',
					width: 150,
					editor: Handsontable.AutocompleteEditor,
					source: allGudang,
					strict: true,
				},
				{
					data: 'OPSI_GUDANG_LAIN', 
					type: 'autocomplete',
					width: 150,
					editor: Handsontable.AutocompleteEditor,
					source: allGudang,
					strict: true,
				},
				{
					data: 'OPSI_PRINTER', 
					type: 'autocomplete',
					width: 150,
					editor: Handsontable.AutocompleteEditor,
					source: allPrinter,
					strict: true,
				},
				{data: 'IS_DEFAULT', type: 'checkbox', align: 'center', checkedTemplate: '1', uncheckedTemplate: '0'},
			],
			cells: function (row, col, prop) {
				this.renderer = hotRenderer;
			},
			afterChange: function(chg, src) {
				if (src === 'edit' || src === 'paste') {
					if (chg) {
						if (chg[0][1] == 'IS_DEFAULT' && chg[0][3] === '1') {
							var numrows = $hotGudang.handsontable('countRows');
							for (var i = numrows - 1; i >= 0; i--) {
								if (i != chg[0][0]) {
									$hotGudang.handsontable('setDataAtRowProp', i, 'IS_DEFAULT', '0','by_system');
								};
							};
						};
					};
				};
			},
			afterSelection: function (r, c, r2, c2) {
				hotGudangPos = $hotGudang.handsontable('getSelected');
			},
			beforeKeyDown: function(evt) {
				// if (evt.ctrlKey && evt.keyCode === 13) {
				// 	$hotGudang.handsontable('alter','insert_row');
				// 	$hotGudang.handsontable('selectCell',$hotGudang.handsontable('countRows') - 1, 0);
				// };
				// // del hapus baris
				// if (evt.ctrlKey && evt.keyCode === 46) {
				// 	if ($hotGudangInstance.countRows() > 1) {
				// 		var ret = confirm('Anda yakin akan menghapus baris ini?');
				// 		if (ret) {
				// 			$hotGudangInstance.alter('remove_row', hotGudangPos[0]);
				// 		};
				// 	};
				// };
			},
		});
		
		$hotGudangInstance = $hotGudang.handsontable('getInstance');
	};

	function simpanGudang() {
		$('#notif').text('Menyimpan...')
		$('#loading').modal('show');
		var unit = $hotUnitInstance.getDataAtRow(hotUnitPos[0]);
		$.ajax({
			url: "<?php echo site_url('master/map_gudang_unit/simpan') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				unit: unit,
				gudang: $hotGudangInstance.getData(),
			},
		})
		.done(function(respon) {
			if (respon.status == '1') {
				loadDataGudang(unit.MINS_KODE);
				showToast('success','Data berhasil disimpan.');
			}
			else {
				showToast('error',respon.msg);
			};
		})
		.fail(function(jqXHR, textStatus) {
			showToast('error','Error menyimpan data');
		})
		.always(function() {
			$('#loading').modal('hide');
		});
	};

	function loadDataGudang(MINS_KODE) {
		$('#loadingGudang').fadeIn('fast');
		$.ajax({
			url: "<?php echo site_url('master/map_gudang_unit/load_map') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				MINS_KODE: MINS_KODE,
			},
		})
		.done(function(respon) {
			$('#btnTambahGudang').prop('disabled', false);
			if (respon) {
				$hotGudangInstance.loadData(respon);
				$('#btnHapusGudang').prop('disabled', false);
			};
		})
		.fail(function(jqXHR, textStatus) {
			showToast('error','Error mengambil data map gudang.')
		})
		.always(function() {
			$('#loadingGudang').fadeOut('fast');
		});
	};

	function loadDataUnit() {
		$('#notif').text('Mengambil data...')
		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('master/map_gudang_unit/load_mst_unit_instalasi/json') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				q: $('#q').val()
			},
		})
		.done(function(respon) {
			initHotUnit();
			if (respon) {
				$hotUnitInstance.loadData(respon);
				$hotUnitInstance.selectCell(0,0);
			} else {

			}
		})
		.fail(function(jqXHR, textStatus) {
			showToast('error','Error mengambil data unit.')
		})
		.always(function() {
			$('#loading').modal('hide');
		});
	};

	$(document).ready(function() {
		initHotUnit();
		initHotGudang();
		$('#teksNamaUnit').html('');

		$('#btnAksiSimpan').on('click', function(evt) {
			simpanGudang();
		});

		$('#btnProses').on('click', function(event) {
			initHotUnit();
			initHotGudang();
			loadDataUnit();
		});

		$('#btnTambahGudang').on('click', function(event) {
			event.preventDefault();
			$hotGudangInstance.alter('insert_row');
			$hotGudangInstance.selectCell($hotGudang.handsontable('countRows') - 1, 0);
		});

		$('#btnHapusGudang').on('click', function(event) {
			event.preventDefault();
			if ($hotGudangInstance.countRows() > 1) {
				var ret = confirm('Anda yakin akan menghapus baris ini?');
				if (ret) {
					$hotGudangInstance.alter('remove_row', hotGudangPos[0]);
				};
			};
		});

		$('#q').on('keydown', function(event) {
			if (event.keyCode == 13) {
				event.preventDefault();
				$('#btnProses').trigger('click');
			};
		});
		$('#btnProses').trigger('click');
		$('#btnAksiLoad').select();
	});


</script>