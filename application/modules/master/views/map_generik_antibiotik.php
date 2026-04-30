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
#hotGenerik, #hotAntibiotik { width: 100%; overflow: auto; }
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
		<div class="control-aksi span4" style="text-align: left;">
			<div class="input-prepend input-append" title="Nama Generik Barang Medis">
				<span class="add-on" style="margin-top: 0; width: 150px;">Kode/Nama Generik</span>
				<input id="q" name="q" type="text" class="input-medium" value="">
				<button id="btnProses" type="button" class="btn btn-success" style="width: 60px; height: 21px; font-size: 11px;"><i class="icon-search icon-white"></i>&nbsp;Cari</button>
			</div>
		</div>
		<div class="subheader span4" style="text-align: center;">
			<span class="blinker">MASTER MAP GENERIK ANTIBIOTIK BARANG MEDIS</span>
		</div>
		<div class="control-aksi btn-group span4" style="text-align: right;">
			<button class="btn btn-success" type="button" id="btnAksiSimpan"><i class="icon-white icon-download-alt"></i>&nbsp;<u>S</u>impan</button>
		</div>
	</div>
	<div class="form-wrapper">
		<div id="wrapperReadonly"></div>
		<!-- content goes here -->
		<div class="row-fluid">
			<div id="containerGenerik" class="span6">
				<div class="wrapper-judul">
					<h4 class="judul">Master Generik</h4>
				</div>
				<form id="formGenerik" class="form-horizontal">
					<div id="hotGenerik" class="">
						<!-- handsontable goes here -->
					</div>
				</form>
			</div>
			<div id="containerAntibiotik" class="span6">
				<div class="wrapper-judul">
					<h4 class="judul">Map Kelompok Antibiotik</h4>
					<div id="loadingAntibiotik" class="small-spinner spinner-white" style="display: none;"></div>
					<h4 id="teksNamaGenerik" class="judul"></h4>
					<button id="btnHapusAntibiotik" type="button" class="btn fl-right" disabled><i class="icon-minus"></i></button>
					<button id="btnTambahAntibiotik" type="button" class="btn fl-right" disabled><i class="icon-plus"></i></button>
				</div>
				<form id="formAntibiotik" class="form-horizontal">
					<div id="hotAntibiotik" class="">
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
	var hotGenerikPos = [];
	var $hotGenerik = $('#hotGenerik');
	var $hotGenerikInstance;

	var hotAntibiotikPos = [];
	var $hotAntibiotik = $('#hotAntibiotik');
	var $hotAntibiotikInstance;

	var ajLoadMap;

	var allJenisAntibiotik = <?php echo $allJenisAntibiotikJson; ?>;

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

	function initHotGenerik() {
		if($hotGenerikInstance){
			$hotGenerikInstance.destroy();
		};

		$hotGenerik.html('');
		$hotGenerik.handsontable({
			autoWrapRow: true,
			data: [],
			minRows: 1,
			scrollV: true,
			stretchH: 'last',
			fillHandle: false,
			multiSelect: false,
			removeRowPlugin: true,
			rowHeaders: false,
			currentRowClassName: 'hot-current-row',
			enterMoves: {row: 0,col: 0},
			enterBeginsEditing: false,
			width: function () {
				return $hotGenerik.width();
			},
			height: function () {
				return $(window).height() - 250;
			},
			colWidths: [50],
			dataSchema: {
				RGBRGM_KODE: null,
				RGBRGM_NAMA: '',
			},
			colHeaders: [
				'KODE',
				'NAMA GENERIK',
			],
			columns: [
				{data: 'RGBRGM_KODE', type: 'text', align: 'center', readOnly: true},
				{data: 'RGBRGM_NAMA', type: 'text', readOnly: true},
			],
			cells: function (row, col, prop) {
				this.renderer = hotRenderer;
			},
			afterChange: function(chg, src) {

			},
			afterSelection: function (r, c, r2, c2) {
				initHotAntibiotik();
				var generik = $hotGenerik.handsontable('getDataAtRow', r);
				$('#teksNamaGenerik').html('('+generik.RGBRGM_NAMA+')');
				loadDataAntibiotik(generik.RGBRGM_KODE);
				hotGenerikPos = $hotGenerik.handsontable('getSelected');
				var changeurl = "<?php echo site_url('master/map_generik_antibiotik/index') ?>/" + generik.RGBRGM_KODE;
				window.history.pushState(null, document.title, changeurl);
			},
			beforeKeyDown: function(evt) {
				// pilih baris
				// if (!evt.ctrlKey && evt.keyCode === 13 && $.trim($hotGenerik.handsontable('getDataAtRowProp',hotGenerikPos[0],'username')) != '') {
				// 	$hotGenerik.handsontable('deselectCell');
				// 	var row;
				// 	if ($hotAntibiotikInstance.countRows() <= 0) {
				// 		$hotAntibiotikInstance.alter('insert_row');
				// 		row = 0;
				// 	}
				// 	else {
				// 		row = $hotAntibiotikInstance.countRows() - 1;
				// 	};
				// 	$hotAntibiotikInstance.selectCell(row, 0);
				// 	$('#btnTambahAntibiotik,#btnHapusAntibiotik').prop('disabled', false);
				// };
			},
		});
		
		$hotGenerikInstance = $hotGenerik.handsontable('getInstance');
	};

	function initHotAntibiotik() {
		if($hotAntibiotikInstance){
			$hotAntibiotikInstance.destroy();
		};
		$('#btnHapusAntibiotik').prop('disabled', true);

		$hotAntibiotik.html('');
		$hotAntibiotik.handsontable({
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
				return $hotAntibiotik.width();
			},
			height: function () {
				return $(window).height() - 250;
			},
			dataSchema: {
				MGABM_ID: null,
				MGABM_TGL_AWAL: '',
				MGABM_TGL_AKHIR: '',
				JENIS_ANTIBIOTIK: '',
				IS_PERLU_APPROVAL: '0',
			},
			colHeaders: [
				'ID',
				'TGL AWAL',
				'TGL AKHIR',
				'KELOMPOK AWARE',
				'APPROVAL',
			],
			columns: [
				{data: 'MGABM_ID', width: 50, type: 'text', align: 'center', readOnly: true},
				{data: 'MGABM_TGL_AWAL', width: 100, type: 'date',dateFormat: 'dd/mm/yy'},
				{data: 'MGABM_TGL_AKHIR', width: 100, type: 'date',dateFormat: 'dd/mm/yy'},
				{
					data: 'JENIS_ANTIBIOTIK', 
					type: 'autocomplete',
					width: 150,
					editor: Handsontable.AutocompleteEditor,
					source: allJenisAntibiotik,
					strict: true,
				},
				{data: 'IS_PERLU_APPROVAL', type: 'checkbox', align: 'center', checkedTemplate: '1', uncheckedTemplate: '0'},
			],
			cells: function (row, col, prop) {
				this.renderer = hotRenderer;
			},
			afterChange: function(chg, src) {
				if (src === 'edit' || src === 'paste') {
					if (chg) {
						if (chg[0][1] == 'IS_DEFAULT' && chg[0][3] === '1') {
							var numrows = $hotAntibiotik.handsontable('countRows');
							for (var i = numrows - 1; i >= 0; i--) {
								if (i != chg[0][0]) {
									$hotAntibiotik.handsontable('setDataAtRowProp', i, 'IS_DEFAULT', '0','by_system');
								};
							};
						};
					};
				};
			},
			afterSelection: function (r, c, r2, c2) {
				hotAntibiotikPos = $hotAntibiotik.handsontable('getSelected');
			},
			beforeKeyDown: function(evt) {
				// if (evt.ctrlKey && evt.keyCode === 13) {
				// 	$hotAntibiotik.handsontable('alter','insert_row');
				// 	$hotAntibiotik.handsontable('selectCell',$hotAntibiotik.handsontable('countRows') - 1, 0);
				// };
				// // del hapus baris
				// if (evt.ctrlKey && evt.keyCode === 46) {
				// 	if ($hotAntibiotikInstance.countRows() > 1) {
				// 		var ret = confirm('Anda yakin akan menghapus baris ini?');
				// 		if (ret) {
				// 			$hotAntibiotikInstance.alter('remove_row', hotAntibiotikPos[0]);
				// 		};
				// 	};
				// };
			},
		});
		
		$hotAntibiotikInstance = $hotAntibiotik.handsontable('getInstance');
	};

	function simpanAntibiotik() {
		$('#notif').text('Menyimpan...')
		$('#loading').modal('show');
		var generik = $hotGenerikInstance.getDataAtRow(hotGenerikPos[0]);
		$.ajax({
			url: "<?php echo site_url('master/map_generik_antibiotik/simpan') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				generik: generik,
				mapdata: $hotAntibiotikInstance.getData(),
			},
		})
		.done(function(respon) {
			if (respon.status == '1') {
				loadDataAntibiotik(generik.RGBRGM_KODE);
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

	function loadDataAntibiotik(rgbrgm_kode) {
		$('#loadingAntibiotik').fadeIn('fast');
		if (ajLoadMap) {
			ajLoadMap.abort()
		}
		ajLoadMap = $.ajax({
			url: "<?php echo site_url('master/map_generik_antibiotik/load_map') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				rgbrgm_kode: rgbrgm_kode,
			},
		})
		.done(function(respon) {
			$('#btnTambahAntibiotik').prop('disabled', false);
			if (respon) {
				$hotAntibiotikInstance.loadData(respon);
				$('#btnHapusAntibiotik').prop('disabled', false);
			};
		})
		.fail(function(jqXHR, textStatus) {
			showToast('error','Error mengambil data map gudang.')
		})
		.always(function() {
			$('#loadingAntibiotik').fadeOut('fast');
		});
	};

	function loadDataGenerik() {
		$('#notif').text('Mengambil data...')
		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('master/map_generik_antibiotik/load_ref_generik/json') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				q: $('#q').val()
			},
		})
		.done(function(respon) {
			initHotGenerik();
			if (respon) {
				$hotGenerikInstance.loadData(respon);
				$hotGenerikInstance.selectCell(0,0);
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
		initHotGenerik();
		initHotAntibiotik();
		$('#teksNamaGenerik').html('');

		$('#btnAksiSimpan').on('click', function(evt) {
			simpanAntibiotik();
		});

		$('#btnProses').on('click', function(event) {
			initHotGenerik();
			initHotAntibiotik();
			loadDataGenerik();
		});

		$('#btnTambahAntibiotik').on('click', function(event) {
			event.preventDefault();
			$hotAntibiotikInstance.alter('insert_row');
			$hotAntibiotikInstance.selectCell($hotAntibiotik.handsontable('countRows') - 1, 0);
		});

		$('#btnHapusAntibiotik').on('click', function(event) {
			event.preventDefault();
			if ($hotAntibiotikInstance.countRows() > 1) {
				var ret = confirm('Anda yakin akan menghapus baris ini?');
				if (ret) {
					$hotAntibiotikInstance.alter('remove_row', hotAntibiotikPos[0]);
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