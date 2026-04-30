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
#hotProduk,
#hotTarif{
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
.warnakuning > td{
	background-color: yellow;
}
.handsontable td.hot-current-row.non-aktif,
.handsontable td.non-aktif,
.bg-red {
	background-color: #C21515;
	color: #FFF0F0;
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
			<span class="blinker">MASTER IP KOMPUTER RUANGAN</span>
		</div>
		<div class="control-aksi span4" style="text-align: center;">
			<!-- <form class="form-inline" style="text-align: center;"> -->
			<div class="input-prepend input-append">
				<span class="add-on" style="margin-top: 0; width: 60px;">Ruangan</span>
				<input id="searchProduk" name="search_produk" type="text" class="input-medium" value="">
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
			<div id="containerProduk" class="span8">
				<div class="wrapper-judul">
					<h4 class="judul">Produk</h4>
					<!-- <button type="button" class="btnDump btn btn-inverse fl-right" data-table-id="hotProduk"><i class="icon-white icon-wrench"></i>&nbsp;Dump Data</button> -->
				</div>
				<form id="formProduk" class="form-horizontal">
					<div id="hotProduk" class="">
						<!-- handsontable goes here -->
					</div>
					<br>
					<div>
						<span class="left" style="vertical-align: middle;"><div class="legend box bg-red"></div>&nbsp;<small>Produk tidak aktif</small></span>
					</div>
				</form>
			</div>
			<div id="containerTarif" class="span4">
				<div class="wrapper-judul">
					<h4 class="judul">IP aktif </h4>
					<div id="loadingTarif" class="small-spinner spinner-white" style="display: none;"></div>
					<h4 id="teksNamaProduk" class="judul"></h4>
					<button id="btnHapusTarif" type="button" class="btn fl-right" disabled><i class="icon-minus"></i></button>
					<button id="btnTambahTarif" type="button" class="btn fl-right" disabled><i class="icon-plus"></i></button>
					<!-- <button type="button" class="btnDump btn btn-inverse fl-right" data-table-id="hotTarif"><i class="icon-white icon-wrench"></i>&nbsp;Dump Data</button> -->
				</div>
				<form id="formTarif" class="form-horizontal">
					<div id="hotTarif" class="">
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
	var listKelasObj = <?php getKelas('echo','assoc'); ?>;
	var listKelas = <?php getKelas('echo'); ?>;
	var hotProdukPos = [];
	var $hotProduk = $('#hotProduk');
	var $hotProdukInstance;

	var hotTarifPos = [];
	var $hotTarif = $('#hotTarif');
	var $hotTarifInstance;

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

		$(td).parent('tr').removeClass('warnakuning');
		if (instance.getDataAtRowProp(row,'diubah')) {
			$(td).parent('tr').addClass('warnakuning');
		}
		$(td).removeClass('non-aktif');
		if (instance.getDataAtRowProp(row,'is_aktif') == 0) {
			$(td).addClass('non-aktif');
		}
	}; // end of hotRenderer

	function hotAfterChange(chg, src) {
		if (src === 'edit') {
			if (chg) {

			};
		};
	}; // end of hotAfterChange

	function hotBeforeKeydown(evt) {

	}; // end of hotBeforeKeydown

	function initHotProduk() {
		if($hotProdukInstance){
			$hotProdukInstance.destroy();
		};

		$hotProduk.html('');
		$hotProduk.handsontable({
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
				return $hotProduk.width();
			},
			height: function () {
				return $(window).height() - 250;
			},
			colWidths: [70,200,50],
			dataSchema: {
				nama_produk: null,
				mpro_kode: null,
				kat_pelayanan: null
			},
			colHeaders: [
				'Kategori',
				'Nama Ruangan',
				'Kode',
			],
			columns: [
				{data: 'kat_pelayanan', type: 'text', readOnly: true},
				{data: 'nama_produk', type: 'text', readOnly: true},
				{data: 'mpro_kode', type: 'text', readOnly: true, align: 'center'},
			],
			cells: function (row, col, prop) {
				this.renderer = hotRenderer;
			},
			afterChange: function(chg, src) {
				hotAfterChange(chg, src);
			},
			afterSelection: function (r, c, r2, c2) {
				if (hotProdukPos[0] != r) {
					initHotTarif();
					var produkData = $hotProduk.handsontable('getDataAtRow', r);
					$('#teksNamaProduk').html((': '+produkData.nama_produk).substring(0,50));
					loadDataTarif($hotProduk.handsontable('getDataAtRowProp',r,'mpro_kode'));
				};
				hotProdukPos = $hotProduk.handsontable('getSelected');
			},
			beforeKeyDown: function(evt) {
				hotBeforeKeydown(evt);
				// pilih baris
				if (!evt.ctrlKey && evt.keyCode === 13 && $.trim($hotProduk.handsontable('getDataAtRowProp',hotProdukPos[0],'mpro_kode')) != '') {
					$hotProduk.handsontable('deselectCell');
					var row;
					if ($hotTarifInstance.countRows() <= 0) {
						$hotTarifInstance.alter('insert_row');
						row = 0;
					}
					else {
						row = $hotTarifInstance.countRows() - 1;
					};
					$hotTarifInstance.selectCell(row, 0);
					$('#btnTambahTarif,#btnHapusTarif').prop('disabled', false);
				};
			},
		});
		
		$hotProdukInstance = $hotProduk.handsontable('getInstance');
	};

	function initHotTarif() {
		if($hotTarifInstance){
			$hotTarifInstance.destroy();
		};
		$('#btnHapusTarif').prop('disabled', true);

		$hotTarif.html('');
		$hotTarif.handsontable({
			data: [],
			scrollH: 'auto',
			scrollV: 'auto',
			// stretchH: 'all',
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
				return $hotTarif.width();
			},
			height: function () {
				return $(window).height() - 250;
			},
			colWidths: [200],
			dataSchema: {
				mt_kode: null,
			},
			colHeaders: [
				'IP Komputer',
			],
			columns: [
				{data: 'mt_kode', type: 'text' },
			],
			cells: function (row, col, prop) {
				this.renderer = hotRenderer;
			},
			afterChange: function(chg, src) {
				hotAfterChange(chg, src);
				if ((src === 'edit' || src === 'by_system') && chg[0][2] != chg[0][3]) {
					$hotTarif.handsontable('setDataAtRowProp',chg[0][0],'diubah',true);
				};
			},
			afterSelection: function (r, c, r2, c2) {
				hotTarifPos = $hotTarif.handsontable('getSelected');
				if ($hotTarif.handsontable('getDataAtRowProp',r,'mt_kode')) {
					$('#btnHapusTarif').prop('disabled', true);
				}
				else {
					$('#btnHapusTarif').prop('disabled', false);
				};
			},
			beforeKeyDown: function(evt) {
				hotBeforeKeydown(evt);
				if (evt.ctrlKey && evt.keyCode === 13) {
					$hotTarif.handsontable('alter','insert_row');
					$hotTarif.handsontable('selectCell',$hotTarif.handsontable('countRows') - 1, $hotTarif.handsontable('propToCol','jasa_rs'));
				};
				// del hapus baris
				if (evt.ctrlKey && evt.keyCode === 46) {
					if ($hotTarifInstance.countRows() > 1) {
						var ret = confirm('Anda yakin akan menghapus baris ini?');
						if (ret) {
							$hotTarifInstance.alter('remove_row', hotTarifPos[0]);
						};
					};
				};
			},
		});
		$hotTarifInstance = $hotTarif.handsontable('getInstance');
	};

	function simpanTarif() {
		$('#loading-notif').text('Menyimpan...')
		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('master/mst_ruang_ipkomputer/simpan') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				produk: $hotProdukInstance.getDataAtRow(hotProdukPos[0]),
				tarif: $hotTarifInstance.getData(),
			},
		})
		.done(function(respon) {
			console.log(respon);
			if (respon.status) {
				$hotProdukInstance.selectCell(hotProdukPos[0],hotProdukPos[1])
				loadDataTarif($hotProdukInstance.getDataAtRowProp(hotProdukPos[0],'mpro_kode'));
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


	function loadDataTarif(mpro_kode) {
		$('#loadingTarif').fadeIn('fast');
		$.ajax({
			url: "<?php echo site_url('master/mst_ruang_ipkomputer/load_ipkomputer') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				mpro_kode: mpro_kode,
			},
		})
		.done(function(respon) {
			$('#btnTambahTarif').prop('disabled', false);
			if (respon) {
				$hotTarifInstance.loadData(respon);
				$('#btnHapusTarif').prop('disabled', false);
			};
		})
		.fail(function(jqXHR, textStatus) {
			$('p#notifTeks').text('Gagal mengambil data IP Komputer');
			$('p#notifJudul').text('Informasi');
			$('#notifikasi').fadeIn('500');
			window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
		})
		.always(function() {
			$('#loadingTarif').fadeOut('fast');
		});
	};

	function loadDataProduk() {
		$('#loading-notif').text('Mengambil data produk...')
		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('master/mst_ruang_ipkomputer/load_produk') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				q: $('#searchProduk').val(),
			},
		})
		.done(function(respon) {
			console.log(respon);
			if (respon) {
				initHotProduk();
				$hotProdukInstance.loadData(respon);
				$hotProdukInstance.selectCell(0,0);
				initHotTarif();
				loadDataTarif($hotProdukInstance.getDataAtRowProp(0,'mpro_kode'));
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
		initHotProduk();
		initHotTarif();
		$('#teksNamaProduk').html('');
		// end of custom function

		$('#btnAksiUbah').on('click', function(evt) {
		});

		$('#btnAksiSimpan').on('click', function(evt) {
			simpanTarif();
		});

		$('#btnProses').on('click', function(event) {
			initHotProduk();
			initHotTarif();
			loadDataProduk();
		});

		$('.btnDump').on('click', function(event) {
			var $tempData = $('#'+$(this).data('tableId')).handsontable('getInstance');
			console.log($tempData.getData());
		});

		$('#btnTambahTarif').on('click', function(event) {
			event.preventDefault();
			$hotTarifInstance.alter('insert_row');
			$hotTarifInstance.selectCell($hotTarif.handsontable('countRows') - 1, $hotTarif.handsontable('propToCol','nama_tarif'));
		});

		$('#btnHapusTarif').on('click', function(event) {
			event.preventDefault();
			var ret = confirm('Anda yakin akan menghapus baris ini?');
			if (ret) {
				$hotTarifInstance.alter('remove_row', hotTarifPos[0]);
			};
		});

		$('#searchProduk').on('keydown', function(event) {
			if (event.keyCode == 13) {
				event.preventDefault();
				$('#btnProses').trigger('click');
			};
		});

		$('#btnProses').focus();
	});

</script>