<script type="text/javascript">
	var link=document.createElement('link');
	link.rel='stylesheet';
	link.href="<?php echo base_url() ?>assets/css/global/trans_farmasi.css";
	$("head").append(link);
</script>
<style type="text/css">
div[id^="container"][class^="span"]{
	/*background-color: cyan;*/
	margin-bottom: 10px;
	padding-bottom: 0;
}
#hotUnit,
#hotProduk{
	/*background-color: green;*/
	width: 100%;
	overflow: auto;
}
div.wrapper-judul{
	margin: 0px;
	text-align: justify;
	/*padding: 10px;*/
}
h4.judul{
	display: inline-block;
	margin: 10px;
	/*text-align: center;*/
	padding: 0px;
}
div.wrapper-judul > button{
	margin: 5px;
}
.fl-right{
	float: right;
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
			<span class="blinker">MASTER - MAP UNIT INSTALASI-PRODUK</span>
		</div>
		<div class="control-aksi span4" style="text-align: center;">
			<!-- <form class="form-inline" style="text-align: center;"> -->
			<div class="input-prepend input-append">
				<span class="add-on" style="margin-top: 0; width: 60px;">Unit</span>
				<input id="searchUnit" name="search_produk" type="text" class="input-medium" value="">
				<button id="btnProses" type="button" class="btn btn-success" style="width: 60px; height: 21px; font-size: 11px;"><i class="icon-ok icon-white"></i>&nbsp;Cari</button>
			</div>
		</div>
		<div class="control-aksi btn-group span4" style="text-align: right;">
			<!-- <button class="btn btn-danger" type="button" id="btnAksiHapus" disabled><i class="icon-white icon-trash"></i>&nbsp;Hapus</button> -->
			<button class="btn btn-success" type="button" id="btnAksiSimpan"><i class="icon-white icon-download-alt"></i>&nbsp;<u>S</u>impan</button>
			<!-- <button class="btn btn-inverse" type="button" id="btnAksiCetak" disabled><i class="icon-white icon-print"></i>&nbsp;Cetak</button> -->
		</div>
	</div>
	<div class="form-wrapper">
		<div id="wrapperReadonly"></div>
		<!-- content goes here -->
		<div class="row-fluid">
			<div id="containerUnit" class="span4">
				<div class="wrapper-judul">
					<h4 class="judul">Unit</h4>
					<!-- <button type="button" class="btnDump btn btn-inverse fl-right" data-table-id="hotUnit"><i class="icon-white icon-wrench"></i>&nbsp;Dump Data</button> -->
				</div>
				<form id="formUnit" class="form-horizontal">
					<div id="hotUnit" class="">
						<!-- handsontable goes here -->
					</div>
				</form>
			</div>
			<div id="containerProduk" class="span8">
				<div class="wrapper-judul">
					<h4 class="judul">Produk untuk </h4>
					<div id="loadingProduk" class="small-spinner spinner-white" style="display: none;"></div>
					<h4 id="teksNamaUnit" class="judul"></h4>
					<button id="btnHapusProduk" type="button" class="btn fl-right" disabled><i class="icon-minus"></i></button>
					<button id="btnTambahProduk" type="button" class="btn fl-right" disabled><i class="icon-plus"></i></button>
					<!-- <button type="button" class="btnDump btn btn-inverse fl-right" data-table-id="hotProduk"><i class="icon-white icon-wrench"></i>&nbsp;Dump Data</button> -->
				</div>
				<form id="formProduk" class="form-horizontal">
					<div id="hotProduk" class="">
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
	var listProdukPrimary = <?php getProduk('echo','assoc',1); ?>;
	var listProdukSecondary = <?php getProduk('echo','assoc',2); ?>;
	var listProdukObj = <?php getProduk('echo','assoc'); ?>;
	var listProduk = <?php getProduk('echo'); ?>;
	var hotUnitPos = [];
	var $hotUnit = $('#hotUnit');
	var $hotUnitInstance;

	var hotProdukPos = [];
	var $hotProduk = $('#hotProduk');
	var $hotProdukInstance;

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

	function hotAfterChange(chg, src) {
		if (src === 'edit') {
			if (chg) {

			};
		};
	}; // end of hotAfterChange

	function hotBeforeKeydown(evt) {

	}; // end of hotBeforeKeydown

	function initHotUnit() {
		if($hotUnitInstance){
			$hotUnitInstance.destroy();
		};

		$hotUnit.html('');
		$hotUnit.handsontable({
			autoWrapRow: true,
			data: [],
			minRows: 0,
			scrollH: true,
			scrollV: true,
			stretchH: 'all',
			fillHandle: false,
			multiSelect: false,
			removeRowPlugin: true,
			rowHeaders: false,
			currentRowClassName: 'hot-current-row',
			enterMoves: function(evt) {
				if (evt.ctrlKey || evt.altKey) {
					return {row: 0,col: 0};
				} else{
					return {row: 0,col: 1};
				};
			},
			enterBeginsEditing: false,
			width: function () {
				return $hotUnit.width();
			},
			height: function () {
				return $(window).height() - 250;
			},
			colWidths: [200,50],
			dataSchema: {
				nama_unit: null,
				mins_kode: null,
			},
			colHeaders: [
				'Nama Unit',
				'Kode Unit',
			],
			columns: [
				{data: 'nama_unit', type: 'text', readOnly: true},
				{data: 'mins_kode', type: 'text', readOnly: true, align: 'center'},
			],
			cells: function (row, col, prop) {
				this.renderer = hotRenderer;
			},
			afterChange: function(chg, src) {
				hotAfterChange(chg, src);
			},
			afterSelection: function (r, c, r2, c2) {
				if (hotUnitPos[0] != r) {
					initHotProduk();
					var produkData = $hotUnit.handsontable('getDataAtRow', r);
					$('#teksNamaUnit').html((': '+produkData.nama_unit).substring(0,50));
					loadDataProduk($hotUnit.handsontable('getDataAtRowProp',r,'mins_kode'));
				};
				hotUnitPos = $hotUnit.handsontable('getSelected');
			},
			beforeKeyDown: function(evt) {
				hotBeforeKeydown(evt);
				// pilih baris
				if (!evt.ctrlKey && evt.keyCode === 13 && $.trim($hotUnit.handsontable('getDataAtRowProp',hotUnitPos[0],'mins_kode')) != '') {
					$hotUnit.handsontable('deselectCell');
					var row;
					if ($hotProdukInstance.countRows() <= 0) {
						$hotProdukInstance.alter('insert_row');
						row = 0;
					}
					else {
						row = $hotProdukInstance.countRows() - 1;
					};
					$hotProdukInstance.selectCell(row, 0);
					$('#btnTambahProduk,#btnHapusProduk').prop('disabled', false);
				};
			},
		});
		
		$hotUnitInstance = $hotUnit.handsontable('getInstance');
	};

	function initHotProduk() {
		if($hotProdukInstance){
			$hotProdukInstance.destroy();
		};
		$('#btnHapusProduk').prop('disabled', true);

		$hotProduk.html('');
		$hotProduk.handsontable({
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
			enterMoves: function(evt) {
				if (evt.ctrlKey || evt.altKey) {
					return {row: 0,col: 0};
				} else{
					return {row: 0,col: 1};
				};
			},
			enterBeginsEditing: false,
			width: function () {
				return $hotProduk.width();
			},
			height: function () {
				return $(window).height() - 250;
			},
			colWidths: [30,30,70,50,50,20],
			dataSchema: {
				mpin_id: null,
				mins_kode: null,
				mpro_kode: null,
				nama_produk: '',
				total_tarif: 0,
				parent1: 0,
				parent2: 0,
				is_aktif: true
			},
			colHeaders: [
				'ID',
				'Kode Produk',
				'Produk',
				'Jenis',
				'Kelompok',
				'Aktif'
			],
			columns: [
				{data: 'mpin_id', type: 'text', align: 'center', readOnly: true},
				{data: 'mpro_kode', type: 'text', align: 'center', readOnly: true},
				{
					data: 'nama_produk', 
					type: 'autocomplete',
					editor: Handsontable.AutocompleteEditor,
					source: listProduk,
					strict: true,
				},
				{data: 'parent1', type: 'text', readOnly: true},
				{data: 'parent2', type: 'text', readOnly: true},
				{data: 'is_aktif', type: 'checkbox', align: 'center'},
			],
			cells: function (row, col, prop) {
				this.renderer = hotRenderer;
			},
			afterChange: function(chg, src) {
				hotAfterChange(chg, src);
				if (src === 'edit') {
					if (chg) {
						if(chg[0][1] == 'nama_produk') {
							var temp_status_text = chg[0][3];
							var temp_status_kode;
							$.each(listProdukObj, function(index, val) {
								if(val == temp_status_text) {
									$hotProduk.handsontable('setDataAtRowProp',chg[0][0],'mpro_kode',index);
									temp_status_kode = index;
									return false;
								};
							});
							setPelengkapProduk(chg[0][0],temp_status_kode);
						};
					};
				};
			},
			afterSelection: function (r, c, r2, c2) {
				hotProdukPos = $hotProduk.handsontable('getSelected');
			},
			beforeKeyDown: function(evt) {
				hotBeforeKeydown(evt);
				if (evt.ctrlKey && evt.keyCode === 13) {
					$hotProduk.handsontable('alter','insert_row');
					$hotProduk.handsontable('selectCell',$hotProduk.handsontable('countRows') - 1, $hotProduk.handsontable('propToCol','parent1'));
				};
				// del hapus baris
				if (evt.ctrlKey && evt.keyCode === 46) {
					if ($hotProdukInstance.countRows() > 1) {
						var ret = confirm('Anda yakin akan menghapus baris ini?');
						if (ret) {
							$hotProdukInstance.alter('remove_row', hotProdukPos[0]);
						};
					};
				};
			},
		});
		
		$hotProdukInstance = $hotProduk.handsontable('getInstance');
	};

	function setPelengkapProduk(row,mpro_kode) {
		var temp_parent1 = mpro_kode.substring(0,2);
		$.each(listProdukPrimary, function(index, val) {
			if(index == temp_parent1) {
				$hotProduk.handsontable('setDataAtRowProp',row,'parent1',val,'set_pelengkap');
			};
		});
		var temp_parent2 = mpro_kode.substring(0,5);
		$.each(listProdukSecondary, function(index, val) {
			if(index == temp_parent2) {
				$hotProduk.handsontable('setDataAtRowProp',row,'parent2',val,'set_pelengkap');
			};
		});
	};

	function simpanProduk() {
		$('#loading-notif').text('Menyimpan...')
		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('master/map_unit_instalasi_produk/simpan') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				unit: $hotUnitInstance.getDataAtRow(hotUnitPos[0]),
				produk: $hotProdukInstance.getData(),
			},
		})
		.done(function(respon) {
			if (respon.status) {
				$hotUnitInstance.selectCell(hotUnitPos[0],hotUnitPos[1])
				loadDataProduk($hotUnitInstance.getDataAtRowProp(hotUnitPos[0],'mins_kode'));
			}
			$('p#notifTeks').html(respon.msg);
		})
		.fail(function(jqXHR, textStatus) {
			$('p#notifTeks').text('Gagal mengupdate data!');
		})
		.always(function() {
			$('p#notifJudul').text('Informasi');
			$('#notifikasi').fadeIn('500');
			$('#loading').modal('hide');
			window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
		});
	};


	function loadDataProduk(mins_kode) {
		$('#loadingProduk').fadeIn('fast');
		$.ajax({
			url: "<?php echo site_url('master/map_unit_instalasi_produk/load_produk_by_unit') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				mins_kode: mins_kode,
			},
		})
		.done(function(respon) {
			$('#btnTambahProduk').prop('disabled', false);
			if (respon) {
				$hotProdukInstance.loadData(respon);
				$.each(respon, function(index, val) {
					setPelengkapProduk(index,val.mpro_kode);
				});
				$('#btnHapusProduk').prop('disabled', false);
			};
		})
		.fail(function(jqXHR, textStatus) {
			$('p#notifTeks').text('Gagal mengambil data Produk');
			$('p#notifJudul').text('Informasi');
			$('#notifikasi').fadeIn('500');
			window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
		})
		.always(function() {
			$('#loadingProduk').fadeOut('fast');
		});
	};

	function loadDataUnit() {
		$('#loading-notif').text('Mengambil data produk...')
		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('master/map_unit_instalasi_produk/load_unit') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				nama_unit: $('#searchUnit').val(),
			},
		})
		.done(function(respon) {
			if (respon) {
				initHotUnit();
				$hotUnitInstance.loadData(respon);
				$hotUnitInstance.selectCell(0,0);
				initHotProduk();
				loadDataProduk($hotUnitInstance.getDataAtRowProp(0,'mins_kode'));
			};
		})
		.fail(function(jqXHR, textStatus) {
			$('p#notifTeks').text('Gagal mengambil data produk');
			$('p#notifJudul').text('Informasi');
			$('#notifikasi').fadeIn('500');
			window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
		})
		.always(function() {
			$('#loading').modal('hide');
		});
	};

	// reinisialisasi jquery class
	function docReady() {

	};

	$(document).ready(function() {
		docReady();
		initHotUnit();
		initHotProduk();
		$('#teksNamaUnit').html('');
		// end of custom function

		$('#btnAksiUbah').on('click', function(evt) {
		});

		$('#btnAksiSimpan').on('click', function(evt) {
			simpanProduk();
		});

		$('#btnProses').on('click', function(event) {
			initHotUnit();
			initHotProduk();
			loadDataUnit();
		});

		$('.btnDump').on('click', function(event) {
			var $tempData = $('#'+$(this).data('tableId')).handsontable('getInstance');
			console.log($tempData.getData());
		});

		$('#btnTambahProduk').on('click', function(event) {
			event.preventDefault();
			$hotProdukInstance.alter('insert_row');
			$hotProdukInstance.selectCell($hotProduk.handsontable('countRows') - 1, $hotProduk.handsontable('propToCol','nama_tarif'));
		});

		$('#btnHapusProduk').on('click', function(event) {
			event.preventDefault();
			var ret = confirm('Anda yakin akan menghapus baris ini?');
			if (ret) {
				$hotProdukInstance.alter('remove_row', hotProdukPos[0]);
			};
		});

		$('#searchUnit').on('keydown', function(event) {
			if (event.keyCode == 13) {
				event.preventDefault();
				$('#btnProses').trigger('click');
			};
		});

		$('#btnProses').focus();
	});

</script>