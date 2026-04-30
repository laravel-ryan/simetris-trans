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
#hotUser,
#hotGudang{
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
			<span class="blinker">MASTER MAP GUDANG UNIT</span>
		</div>
		<div class="control-aksi span4" style="text-align: center;">
			<!-- <form class="form-inline" style="text-align: center;"> -->
			<div style="display:none" class="input-prepend input-append" title="User ID / Username / Nama">
				<span class="add-on" style="margin-top: 0; width: 60px;">Kata Kunci</span>
				<input  id="q" name="q" type="text" class="input-medium" value="<?php echo !empty($user->MU_USERID) ? $user->MU_USERNAME : ''; ?>">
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
			<div id="containerUser" class="span6">
				<div class="wrapper-judul">
					<h4 class="judul">Daftar Gudang</h4>
					<!-- <button type="button" class="btnDump btn btn-inverse fl-right" data-table-id="hotUser"><i class="icon-white icon-wrench"></i>&nbsp;Dump Data</button> -->
				</div>
				<form id="formUser" class="form-horizontal">
					<div id="hotUser" class="">
						<!-- handsontable goes here -->
					</div>
				</form>
			</div>
			<div id="containerGudang" class="span6">
				<div class="wrapper-judul">
					<h4 class="judul">Daftar Unit Instalasi</h4>
					<div id="loadingGudang" class="small-spinner spinner-white" style="display: none;"></div>
					<h4 id="teksNamaUser" class="judul"></h4>
					<button id="btnHapusGudang" type="button" class="btn fl-right" disabled><i class="icon-minus"></i></button>
					<button id="btnTambahGudang" type="button" class="btn fl-right" disabled><i class="icon-plus"></i></button>
					<!-- <button type="button" class="btnDump btn btn-inverse fl-right" data-table-id="hotGudang"><i class="icon-white icon-wrench"></i>&nbsp;Dump Data</button> -->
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
	var hotUserPos = [];
	var $hotUser = $('#hotUser');
	var $hotUserInstance;

	var hotGudangPos = [];
	var $hotGudang = $('#hotGudang');
	var $hotGudangInstance;

	var allGudangObj = <?php echo $allGudangObj; ?>;
	var allGudang = <?php echo $allGudangJson; ?>;

	var aj;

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

	function initHotUser() {
		if($hotUserInstance){
			$hotUserInstance.destroy();
		};

		$hotUser.html('');
		$hotUser.handsontable({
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
				return $hotUser.width();
			},
			height: function () {
				return $(window).height() - 280;
			},
			colWidths: [50,150,150],
			dataSchema: {
				username: null,
				userid: null,
				nama: '',
			},
			colHeaders: [
				'Kode',
				'Nama',
			],
			columns: [
				{data: 'SGBRGM_KODE', type: 'text', align: 'center', readOnly: true},
				{data: 'SGBRGM_NAMA', type: 'text', readOnly: true}
			],
			cells: function (row, col, prop) {
				this.renderer = hotRenderer;
			},
			afterChange: function(chg, src) {

			},
			afterSelection: function (r, c, r2, c2) {
				if (hotUserPos[0] != r) {
					initHotGudang();
					var userData = $hotUser.handsontable('getDataAtRow', r);
					$('#teksNamaUser').html('('+userData.SGBRGM_NAMA+')');
					loadDataGudang($hotUser.handsontable('getDataAtRowProp',r,'SGBRGM_KODE'));
				};
				hotUserPos = $hotUser.handsontable('getSelected');
			},
			beforeKeyDown: function(evt) {
				// pilih baris
				if (!evt.ctrlKey && evt.keyCode === 13 && $.trim($hotUser.handsontable('getDataAtRowProp',hotUserPos[0],'username')) != '') {
					$hotUser.handsontable('deselectCell');
					var row;
					if ($hotGudangInstance.countRows() <= 0) {
						$hotGudangInstance.alter('insert_row');
						row = 0;
					}
					else {
						row = $hotGudangInstance.countRows() - 1;
					};
					$hotGudangInstance.selectCell(row, 0);
					$('#btnTambahGudang,#btnHapusGudang').prop('disabled', false);
				};
			},
		});
		
		$hotUserInstance = $hotUser.handsontable('getInstance');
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
				MINS_KODE: null
			},
			colHeaders: [
				'Unit Instalasi / Poli',
			],
			columns: [
				{
					data: 'MINS_NAMA', 
					type: 'autocomplete',
					editor: Handsontable.AutocompleteEditor,
					source: allGudang,
					strict: true,
				},
			],
			cells: function (row, col, prop) {
				this.renderer = hotRenderer;
			},
			afterChange: function(chg, src) {
				if (src === 'edit') {
					if (chg) {
						if(chg[0][1] == 'nama_gudang') {
							var temp_gudang = chg[0][3];
							$.each(allGudangObj, function(index, val) {
								if(val == temp_gudang) {
									$hotGudang.handsontable('setDataAtRowProp',chg[0][0],'mins_kode',index);
									return false;
								};
							});
						};
						if (chg[0][1] == 'is_default' && chg[0][3] === true) {
							for (var i = $hotGudang.handsontable('countRows') - 1; i >= 0; i--) {
								if (i != chg[0][0]) {
									$hotGudang.handsontable('setDataAtRowProp', i, 'is_default', false,'by_system');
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
				if (evt.ctrlKey && evt.keyCode === 13) {
					$hotGudang.handsontable('alter','insert_row');
					$hotGudang.handsontable('selectCell',$hotGudang.handsontable('countRows') - 1, 0);
				};
				// del hapus baris
				if (evt.ctrlKey && evt.keyCode === 46) {
					if ($hotGudangInstance.countRows() > 1) {
						var ret = confirm('Anda yakin akan menghapus baris ini?');
						if (ret) {
							$hotGudangInstance.alter('remove_row', hotGudangPos[0]);
						};
					};
				};
			},
		});
		
		$hotGudangInstance = $hotGudang.handsontable('getInstance');
	};

	function simpanGudang() {
		$('#notif').text('Menyimpan...')
		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('master/map_unit_gudang/simpan') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				setGudang: $hotUserInstance.getDataAtRow(hotUserPos[0]),
				unitInstalasi: $hotGudangInstance.getData(),
			},
		})
		.done(function(respon) {
			if (respon == '1') {
				$('p#notifTeks').text('Data berhasil disimpan.');
			}
			else {
				$('p#notifTeks').text('Error menyimpan data');
			};
		})
		.fail(function(jqXHR, textStatus) {
			$('p#notifTeks').text('Error menyimpan data');
		})
		.always(function() {
			$('p#notifJudul').text('Informasi');
			$('#notifikasi').fadeIn('500');
			$('#loading').modal('hide');
			window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
		});
	};

	function loadDataGudang(SGBRGM_KODE) {
		$('#loadingGudang').fadeIn('fast');
		if (aj) {
			aj.abort();
		}
		aj = $.ajax({
			url: "<?php echo site_url('master/map_unit_gudang/load_unit_instalasi') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				SGBRGM_KODE: SGBRGM_KODE,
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
			if (textStatus == 'abort') {
				return;
			}
			$('p#notifTeks').text('Gagal mengambil data gudang');
			$('p#notifJudul').text('Informasi');
			$('#notifikasi').fadeIn('500');
			window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
		})
		.always(function() {
			$('#loadingGudang').fadeOut('fast');
		});
	};

	function loadDataUser() {
		$('#notif').text('Mengambil data...')
		$('#loading').modal('show');
		if (aj) {
			aj.abort();
		}
		aj = $.ajax({
			url: "<?php echo site_url('master/map_unit_gudang/load_set_gudang') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				q: $('#q').val()
			},
		})
		.done(function(respon) {
			if (respon) {
				initHotUser();
				$hotUserInstance.loadData(respon);
				$hotUserInstance.selectCell(0,0);
			};
		})
		.fail(function(jqXHR, textStatus) {
			if (textStatus == 'abort') {
				return;
			}
			$('p#notifTeks').text('Gagal mengambil data user');
			$('p#notifJudul').text('Informasi');
			$('#notifikasi').fadeIn('500');
			window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
		})
		.always(function() {
			$('#loading').modal('hide');
		});
	};

	$(document).ready(function() {
		initHotUser();
		initHotGudang();
		$('#teksNamaUser').html('');

		$('#btnAksiSimpan').on('click', function(evt) {
			simpanGudang();
		});

		$('#btnProses').on('click', function(event) {
			initHotUser();
			initHotGudang();
			loadDataUser();
		});

		$('.btnDump').on('click', function(event) {
			var $tempData = $('#'+$(this).data('tableId')).handsontable('getInstance');
			console.log($tempData.getData());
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