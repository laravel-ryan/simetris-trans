<script type="text/javascript">
	var link=document.createElement('link');
	link.rel='stylesheet';
	link.href="<?php echo base_url() ?>assets/css/global/trans_farmasi.css";
	$("head").append(link);
</script>
<style type="text/css">
div[id^="container"][class^="span"] { margin-bottom: 10px; padding-bottom: 0; }
#hotPrinterUnit { width: 100%; overflow: auto; }
#hotPrinterUnit thead th { vertical-align: middle; }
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
		<div class="subheader span8" style="text-align: left;">
			<span class="blinker">SET PRINTER - UNIT</span>
		</div>
		<div class="control-aksi btn-group span4" style="text-align: right;">
			<button class="btn btn-success" type="button" id="btnAksiSimpan"><i class="fa fa-lg fa-save"></i>&nbsp;<u>S</u>impan</button>
		</div>
	</div>
	<div class="form-wrapper">
		<div id="wrapperReadonly"></div>
		<!-- content goes here -->
		<div class="row-fluid">
			<div id="containerGudang" class="span12">
				<div class="wrapper-judul">
					<h4 class="judul">MAPPING UNIT (INSTALASI) DENGAN PRINTER TRACER</h4>
					<div id="loadingPrinterUnit" class="small-spinner spinner-white" style="display: none;"></div>
					<h4 id="teksNamaUser" class="judul"></h4>
					<button id="btnHapusPrinterUnit" type="button" class="btn fl-right" disabled><i class="icon-minus"></i></button>
					<button id="btnTambahGudang" type="button" class="btn fl-right" disabled><i class="icon-plus"></i></button>
					<!-- <button type="button" class="btnDump btn btn-inverse fl-right" data-table-id="hotPrinterUnit"><i class="icon-white icon-wrench"></i>&nbsp;Dump Data</button> -->
				</div>
				<form id="formPrinterUnit" class="form-horizontal">
					<div id="hotPrinterUnit" class="">
						<!-- handsontable goes here -->
					</div>
				</form>
			</div>
		</div>
		<!-- end of content -->
	</div>
<script type="text/javascript" src="<?php echo base_url('assets/js/global/trans_farmasi.js') ?>"></script>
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
	var hotPrinterUnitPos = [];
	var $hotPrinterUnit = $('#hotPrinterUnit');
	var $hotPrinterUnitInstance;
	var deleted = [];
	var edited = [];

	var allPrinter = <?php echo $allPrinter; ?>;
	var allDokumen = <?php echo $allDokumen; ?>;
	var allUnit = <?php echo $allUnit; ?>;
	var allUnitInstalasi = <?php echo $allUnitInstalasi; ?>;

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
		}
		else{
			Handsontable.TextCell.renderer.apply(this, arguments);
		};
		// styling readonly
		if (cellProperties.readOnly == true) {
			td.className += ' readonly';
		}
		// styling
		if (cellProperties.align) {
			td.style.textAlign = cellProperties.align;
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

	function initHotPrinterUnit() {
		if($hotPrinterUnitInstance){
			$hotPrinterUnitInstance.destroy();
		};
		$('#btnHapusPrinterUnit').prop('disabled', true);

		$hotPrinterUnit.html('');
		$hotPrinterUnit.handsontable({
			autoWrapRow: true,
			data: [],
			minRows: 1,
			scrollV: 'auto',
			stretchH: 'all',
			fillHandle: false,
			multiSelect: false,
			removeRowPlugin: true,
			rowHeaders: false,
			currentRowClassName: 'hot-current-row',
			enterMoves: {row: 0,col: 0},
			enterBeginsEditing: false,
			width: function () {
				return $hotPrinterUnit.width();
			},
			height: function () {
				return $(window).height() - 250;
			},
			dataSchema: {
				SPU_KODE: null,
				MST_UNIT_INSTALASI_MINS_KODE: '',
				UNIT_INSTALASI: '',
				MST_UNIT_MSU_KODE: '',
				UNIT_SATKER: '',
				REF_PRINTER_RPRINT_KODE: '',
				PRINTER: '',
				REF_CTK_DOK_RCDOK_KODE: '',
				DOKUMEN: '',
				SPU_ISAKTIF: '1',
			},
			colHeaders: [
				'KODE',
				'UNIT INSTALASI',
				'UNIT SATKER',
				'KODE PRINTER TRACER',
				'KODE DOKUMEN CETAK',
				'AKTIF',
			],
			columns: [
				{data: 'SPU_KODE', width:70, type: 'text', align: 'right'},
				{
					data: 'UNIT_INSTALASI', width:150, 
					type: 'autocomplete',
					editor: Handsontable.AutocompleteEditor,
					source: allUnitInstalasi,
					strict: true,
				},
				{
					data: 'UNIT_SATKER', width:150, 
					type: 'autocomplete',
					editor: Handsontable.AutocompleteEditor,
					source: allUnit,
					strict: true,
				},
				{
					data: 'PRINTER', width:150, 
					type: 'autocomplete',
					editor: Handsontable.AutocompleteEditor,
					source: allPrinter,
					strict: true,
				},
				{
					data: 'DOKUMEN', width:150, 
					type: 'autocomplete',
					editor: Handsontable.AutocompleteEditor,
					source: allDokumen,
					strict: true,
				},
				{data: 'SPU_ISAKTIF', width:50, type: 'checkbox', align: 'center', checkedTemplate: '1', uncheckedTemplate: '0'},
			],
			cells: function (row, col, prop) {
				this.renderer = hotRenderer;
			},
			afterChange: function(chg, src) {
				if (src === 'edit' || src === 'paste') {
					if (chg) {
						if (chg[0][2] !== chg[0][3]) {
							var kode = $hotPrinterUnitInstance.getDataAtRowProp(chg[0][0],'SPU_KODE');
							if (kode && $.inArray(kode, edited) < 0) {
								edited.push(kode);
							};
						};
					};
				};
			},
			afterSelection: function (r, c, r2, c2) {
				hotPrinterUnitPos = $hotPrinterUnit.handsontable('getSelected');
			},
			beforeKeyDown: function(evt) {
				if (evt.ctrlKey && evt.keyCode === 13) {
					$hotPrinterUnit.handsontable('alter','insert_row');
					$hotPrinterUnit.handsontable('selectCell',$hotPrinterUnit.handsontable('countRows') - 1, 0);
				};
				// del hapus baris
				if (evt.ctrlKey && evt.keyCode === 46) {
					hapusPrinterUnit();
				};
			},
		});
		
		$hotPrinterUnitInstance = $hotPrinterUnit.handsontable('getInstance');
	};

	function simpanPrinterUnit() {
		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('master/set_printer_unit/simpan') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				printer_unit: $hotPrinterUnitInstance.getData(),
				edited: edited,
				deleted: deleted
			},
		})
		.done(function(respon) {
			if (respon.status == 1) {
				loadPrinterUnit();
			};
			showToast('info',respon.msg);
		})
		.fail(function(jqXHR, textStatus) {
			showToast('error','Error menyimpan data');
		})
		.always(function() {
			$('#loading').modal('hide');
		});
	};

	function loadPrinterUnit() {
		$('#loadingPrinterUnit').fadeIn('fast');
		$.ajax({
			url: "<?php echo site_url('master/set_printer_unit/load') ?>",
			type: 'POST',
			dataType: 'json',
		})
		.done(function(respon) {
			$('#btnTambahGudang').prop('disabled', false);
			if (respon) {
				$hotPrinterUnitInstance.loadData(respon);
				$('#btnHapusPrinterUnit').prop('disabled', false);
			};
		})
		.fail(function(jqXHR, textStatus) {
			showToast('error','Gagal mengambil data gudang');
		})
		.always(function() {
			$('#loadingPrinterUnit').fadeOut('fast');
		});
	};

	function hapusPrinterUnit() {
		var currow = hotPrinterUnitPos[0] ? hotPrinterUnitPos[0] : 0;
		var valid = false;
		var rowdata = $hotPrinterUnitInstance.getDataAtRow(currow);
		if (!rowdata.SPU_KODE) {
			valid = true;
		}
		else {
			var ret = confirm('Anda yakin akan menghapus baris dengan kode '+(rowdata.SPU_KODE)+'?');
			if (ret) {
				valid = true;
			};
		};
		if (valid) {
			if (rowdata.SPU_KODE) {
				deleted.push(rowdata.SPU_KODE);
			};
			$hotPrinterUnitInstance.alter('remove_row', currow);
		};
	}

	$(document).ready(function() {
		initHotPrinterUnit();
		loadPrinterUnit();
		$('#teksNamaUser').html('');

		$('#btnAksiSimpan').on('click', function(evt) {
			simpanPrinterUnit();
		});

		$('#btnTambahGudang').on('click', function(event) {
			event.preventDefault();
			$hotPrinterUnitInstance.alter('insert_row');
			$hotPrinterUnitInstance.selectCell($hotPrinterUnit.handsontable('countRows') - 1, 0);
		});

		$('#btnHapusPrinterUnit').on('click', function(event) {
			hapusPrinterUnit();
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