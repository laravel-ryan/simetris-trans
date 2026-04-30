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
#hotDokter,
#hotFormasiTindakan{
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
			<span class="blinker">MASTER - MAP PEGAWAI FORMASI TINDAKAN</span>
		</div>
		<div class="control-aksi span4" style="text-align: center;">
			<!-- <form class="form-inline" style="text-align: center;"> -->
			<div class="input-prepend input-append">
				<span class="add-on" style="margin-top: 0; width: 60px;">Nama</span>
				<input id="searchDokter" name="search_dokter" type="text" class="input-medium" value="">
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
			<div id="containerDokter" class="span6">
				<div class="wrapper-judul">
					<h4 class="judul">Dokter</h4>
					<!-- <button type="button" class="btnDump btn btn-inverse fl-right" data-table-id="hotDokter"><i class="icon-white icon-wrench"></i>&nbsp;Dump Data</button> -->
				</div>
				<form id="formDokter" class="form-horizontal">
					<div id="hotDokter" class="">
						<!-- handsontable goes here -->
					</div>
				</form>
			</div>
			<div id="containerFormasiTindakan" class="span6">
				<div class="wrapper-judul">
					<h4 class="judul">Tindakan untuk </h4>
					<div id="loadingFormasiTindakan" class="small-spinner spinner-white" style="display: none;"></div>
					<h4 id="teksNamaDokter" class="judul"></h4>
					<button id="btnHapusTindakan" type="button" class="btn fl-right" disabled><i class="icon-minus"></i></button>
					<button id="btnTambahTindakan" type="button" class="btn fl-right" disabled><i class="icon-plus"></i></button>
					<!-- <button type="button" class="btnDump btn btn-inverse fl-right" data-table-id="hotFormasiTindakan"><i class="icon-white icon-wrench"></i>&nbsp;Dump Data</button> -->
				</div>
				<form id="formFormasiTindakan" class="form-horizontal">
					<div id="hotFormasiTindakan" class="">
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
	var listTindakanObj = <?php getFormasiTindakan('echo','assoc'); ?>;
	var listTindakan = <?php getFormasiTindakan('echo'); ?>;
	var hotDokterPos = [];
	var $hotDokter = $('#hotDokter');
	var $hotDokterInstance;

	var hotTindakanPos = [];
	var $hotTindakan = $('#hotFormasiTindakan');
	var $hotTindakanInstance;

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

	function initHotDokter() {
		if($hotDokterInstance){
			$hotDokterInstance.destroy();
		};

		$hotDokter.html('');
		$hotDokter.handsontable({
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
				return $hotDokter.width();
			},
			height: function () {
				return $(window).height() - 250;
			},
			colWidths: [200,50],
			dataSchema: {
				nama_dokter: null,
				mpg_kode: null,
			},
			colHeaders: [
				'Nama Pegawai',
				'Kode Pegawai',
			],
			columns: [
				{data: 'nama_dokter', type: 'text', readOnly: true},
				{data: 'mpg_kode', type: 'text', readOnly: true, align: 'center'},
			],
			cells: function (row, col, prop) {
				this.renderer = hotRenderer;
			},
			afterChange: function(chg, src) {
				hotAfterChange(chg, src);
			},
			afterSelection: function (r, c, r2, c2) {
				if (hotDokterPos[0] != r) {
					initHotTindakan();
					var dokterData = $hotDokter.handsontable('getDataAtRow', r);
					$('#teksNamaDokter').html(': '+dokterData.nama_dokter);
					loadDataTindakan($hotDokter.handsontable('getDataAtRowProp',r,'mpg_kode'));
				};
				hotDokterPos = $hotDokter.handsontable('getSelected');
			},
			beforeKeyDown: function(evt) {
				hotBeforeKeydown(evt);
				// pilih baris
				if (!evt.ctrlKey && evt.keyCode === 13 && $.trim($hotDokter.handsontable('getDataAtRowProp',hotDokterPos[0],'nama_dokter')) != '') {
					$hotDokter.handsontable('deselectCell');
					var row;
					if ($hotTindakanInstance.countRows() <= 0) {
						$hotTindakanInstance.alter('insert_row');
						row = 0;
					}
					else {
						row = $hotTindakanInstance.countRows() - 1;
					};
					$hotTindakanInstance.selectCell(row, 0);
					$('#btnTambahTindakan,#btnHapusTindakan').prop('disabled', false);
				};
			},
		});
		
		$hotDokterInstance = $hotDokter.handsontable('getInstance');
	};

	function initHotTindakan() {
		if($hotTindakanInstance){
			$hotTindakanInstance.destroy();
		};
		$('#btnHapusTindakan').prop('disabled', true);

		$hotTindakan.html('');
		$hotTindakan.handsontable({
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
				return $hotTindakan.width();
			},
			height: function () {
				return $(window).height() - 250;
			},
			colWidths: [30,30,80,20,20],
			dataSchema: {
				mpg_kode: null,
				mfdr_id: null,
				rftind_kode: null,
				nama_tindakan: '',
				is_aktif: true
			},
			colHeaders: [
				'ID',
				'Kode Tindakan',
				'Nama Tindakan',
				'Aktif'
			],
			columns: [
				{data: 'mfdr_id', type: 'text', align: 'center', readOnly: true},
				{data: 'rftind_kode', type: 'text', align: 'center', readOnly: true},
				{
					data: 'nama_tindakan', 
					type: 'autocomplete',
					editor: Handsontable.AutocompleteEditor,
					source: listTindakan,
					strict: true,
				},
				{data: 'is_aktif', type: 'checkbox', align: 'center'},
			],
			cells: function (row, col, prop) {
				this.renderer = hotRenderer;
			},
			afterChange: function(chg, src) {
				hotAfterChange(chg, src);
				if (src === 'edit') {
					if (chg) {
						if(chg[0][1] == 'nama_tindakan') {
							var temp_status_text = chg[0][3];
							$.each(listTindakanObj, function(index, val) {
								if(val == temp_status_text) {
									$hotTindakan.handsontable('setDataAtRowProp',chg[0][0],'rftind_kode',index);
									return false;
								};
							});
						};
					};
				};
			},
			afterSelection: function (r, c, r2, c2) {
				hotTindakanPos = $hotTindakan.handsontable('getSelected');
			},
			beforeKeyDown: function(evt) {
				hotBeforeKeydown(evt);
				if (evt.ctrlKey && evt.keyCode === 13) {
					$hotTindakan.handsontable('alter','insert_row');
					$hotTindakan.handsontable('selectCell',$hotTindakan.handsontable('countRows') - 1, $hotTindakan.handsontable('propToCol','nama_tindakan'));
				};
				// del hapus baris
				if (evt.ctrlKey && evt.keyCode === 46) {
					var ret = confirm('Anda yakin akan menghapus baris ini?');
					if (ret) {
						$hotTindakanInstance.alter('remove_row', hotTindakanPos[0]);
					};
				};
			},
		});
		
		$hotTindakanInstance = $hotTindakan.handsontable('getInstance');
	};

	function simpanTindakan() {
		$('#loading-notif').text('Menyimpan...')
		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('master/map_dokter_formasi_tindakan/simpan') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				dokter: $hotDokterInstance.getDataAtRow(hotDokterPos[0]),
				formasi_tindakan: $hotTindakanInstance.getData(),
			},
		})
		.done(function(respon) {
			if (respon.status) {
				loadDataTindakan($hotDokterInstance.getDataAtRowProp(hotDokterPos[0],'mpg_kode'));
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


	function loadDataTindakan(mpg_kode) {
		$('#loadingFormasiTindakan').fadeIn('fast');
		$.ajax({
			url: "<?php echo site_url('master/map_dokter_formasi_tindakan/load_formasi_tindakan') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				mpg_kode: mpg_kode,
			},
		})
		.done(function(respon) {
			$('#btnTambahTindakan').prop('disabled', false);
			if (respon) {
				$hotTindakanInstance.loadData(respon);
				$('#btnHapusTindakan').prop('disabled', false);
			};
		})
		.fail(function(jqXHR, textStatus) {
			$('p#notifTeks').text('Gagal mengambil data tindakan');
			$('p#notifJudul').text('Informasi');
			$('#notifikasi').fadeIn('500');
			window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
		})
		.always(function() {
			$('#loadingFormasiTindakan').fadeOut('fast');
		});
	};

	function loadDataDokter() {
		$('#loading-notif').text('Mengambil data dokter...')
		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('master/map_dokter_formasi_tindakan/load_dokter') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				q: $('#searchDokter').val(),
			},
		})
		.done(function(respon) {
			if (respon) {
				initHotDokter();
				$hotDokterInstance.loadData(respon);
				$hotDokterInstance.selectCell(0,0);
				initHotTindakan();
				loadDataTindakan($hotDokterInstance.getDataAtRowProp(0,'mpg_kode'));
			};
		})
		.fail(function(jqXHR, textStatus) {
			$('p#notifTeks').text('Gagal mengambil data dokter');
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
		initHotDokter();
		initHotTindakan();
		$('#teksNamaDokter').html('');
		// end of custom function

		$('#btnAksiUbah').on('click', function(evt) {
		});

		$('#btnAksiSimpan').on('click', function(evt) {
			simpanTindakan();
		});

		$('#btnProses').on('click', function(event) {
			initHotDokter();
			initHotTindakan();
			loadDataDokter();
		});

		$('.btnDump').on('click', function(event) {
			var $tempData = $('#'+$(this).data('tableId')).handsontable('getInstance');
			console.log($tempData.getData());
		});

		$('#btnTambahTindakan').on('click', function(event) {
			event.preventDefault();
			$hotTindakanInstance.alter('insert_row');
			$hotTindakanInstance.selectCell($hotTindakan.handsontable('countRows') - 1, $hotTindakan.handsontable('propToCol','nama_tindakan'));
		});

		$('#btnHapusTindakan').on('click', function(event) {
			event.preventDefault();
			var ret = confirm('Anda yakin akan menghapus baris ini?');
			if (ret) {
				$hotTindakanInstance.alter('remove_row', hotTindakanPos[0]);
			};
		});

		$('#searchDokter').on('keydown', function(event) {
			if (event.keyCode == 13) {
				event.preventDefault();
				$('#btnProses').trigger('click');
			};
		});

		$('#btnProses').focus();
	});

</script>