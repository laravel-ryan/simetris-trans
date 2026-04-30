<script type="text/javascript">
	var link=document.createElement('link');
	link.rel='stylesheet';
	link.href="<?php echo base_url() ?>assets/css/global/trans_farmasi.css";
	$("head").append(link);
</script>
<style type="text/css">
div[id^="container"][class^="span"] { margin-bottom: 10px; padding-bottom: 0; }
#hotUser, #hotReferensi { width: 100%; overflow: auto; }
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
			<span class="blinker"><?php echo !empty($title) ? strtoupper($title) : 'MASTER REFERENSI PER USER' ?></span>
		</div>
		<div class="control-aksi span4" style="text-align: center;">
			<!-- <form class="form-inline" style="text-align: center;"> -->
			<div class="input-prepend input-append" title="User ID / Username / Nama">
				<span class="add-on" style="margin-top: 0; width: 60px;">Kata Kunci</span>
				<input id="q" name="q" type="text" class="input-medium" value="<?php echo !empty($user->MU_USERID) ? $user->MU_USERNAME : ''; ?>">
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
			<div id="containerUser" class="span6">
				<div class="wrapper-judul">
					<h4 class="judul">Daftar User</h4>
				</div>
				<form id="formUser" class="form-horizontal">
					<div id="hotUser" class="">
						<!-- handsontable goes here -->
					</div>
				</form>
			</div>
			<div id="containerReferensi" class="span6">
				<div class="wrapper-judul">
					<h4 class="judul">Daftar Referensi</h4>
					<div id="loadingReferensi" class="small-spinner spinner-white" style="display: none;"></div>
					<h4 id="teksNamaUser" class="judul"></h4>
					<button id="btnHapusReferensi" type="button" class="btn fl-right" disabled><i class="icon-minus"></i></button>
					<button id="btnTambahReferensi" type="button" class="btn fl-right" disabled><i class="icon-plus"></i></button>
				</div>
				<form id="formReferensi" class="form-horizontal">
					<div id="hotReferensi" class="">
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

	var hotReferensiPos = [];
	var $hotReferensi = $('#hotReferensi');
	var $hotReferensiInstance;

	var allReferensiObj = <?php echo $allReferensiObj; ?>;
	var allReferensi = <?php echo $allReferensiJson; ?>;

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
				return $(window).height() - 250;
			},
			colWidths: [50,150,150],
			dataSchema: {
				username: null,
				userid: null,
				nama: '',
			},
			colHeaders: [
				'ID',
				'Nama User',
				'Nama',
			],
			columns: [
				{data: 'userid', type: 'text', align: 'center', readOnly: true},
				{data: 'username', type: 'text', readOnly: true},
				{data: 'nama', type: 'text', readOnly: true},
			],
			cells: function (row, col, prop) {
				this.renderer = hotRenderer;
			},
			afterChange: function(chg, src) {

			},
			afterSelection: function (r, c, r2, c2) {
				initHotReferensi();
				var userData = $hotUser.handsontable('getDataAtRow', r);
				$('#teksNamaUser').html('('+userData.username+')');
				loadDataReferensi($hotUser.handsontable('getDataAtRowProp',r,'userid'));
				hotUserPos = $hotUser.handsontable('getSelected');
			},
			beforeKeyDown: function(evt) {
				// pilih baris
				if (!evt.ctrlKey && evt.keyCode === 13 && $.trim($hotUser.handsontable('getDataAtRowProp',hotUserPos[0],'username')) != '') {
					$hotUser.handsontable('deselectCell');
					var row;
					if ($hotReferensiInstance.countRows() <= 0) {
						$hotReferensiInstance.alter('insert_row');
						row = 0;
					}
					else {
						row = $hotReferensiInstance.countRows() - 1;
					};
					$hotReferensiInstance.selectCell(row, 0);
					$('#btnTambahReferensi,#btnHapusReferensi').prop('disabled', false);
				};
			},
		});
		
		$hotUserInstance = $hotUser.handsontable('getInstance');
	};

	function initHotReferensi() {
		if($hotReferensiInstance){
			$hotReferensiInstance.destroy();
		};
		$('#btnHapusReferensi').prop('disabled', true);

		$hotReferensi.html('');
		$hotReferensi.handsontable({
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
				return $hotReferensi.width();
			},
			height: function () {
				return $(window).height() - 250;
			},
			colWidths: [80,50],
			dataSchema: {
				kode_referensi: null,
				nama_referensi: null,
				label_referensi: null,
				is_aktif: true,
				userid: null,
				id_map: null,
			},
			colHeaders: [
				'Referensi',
				'Aktif',
			],
			columns: [
				{
					data: 'label_referensi', 
					type: 'autocomplete',
					editor: Handsontable.AutocompleteEditor,
					source: allReferensi,
					strict: true,
				},
				{data: 'is_aktif', type: 'checkbox', align: 'center'},
			],
			cells: function (row, col, prop) {
				this.renderer = hotRenderer;
			},
			afterChange: function(chg, src) {
				if (src === 'edit' || src === 'paste') {
					if (chg) {
						if(chg[0][1] == 'label_referensi') {
							var label_referensi = chg[0][3];
							var ref = label_referensi.split(' ~ ');
							$hotReferensi.handsontable('setDataAtRowProp',chg[0][0],'kode_referensi',ref[0].trim());
							$hotReferensi.handsontable('setDataAtRowProp',chg[0][0],'nama_referensi',ref[1].trim());
						};
					};
				};
			},
			afterSelection: function (r, c, r2, c2) {
				hotReferensiPos = $hotReferensi.handsontable('getSelected');
			},
			beforeKeyDown: function(evt) {
				if (evt.ctrlKey && evt.keyCode === 13) {
					$hotReferensi.handsontable('alter','insert_row');
					$hotReferensi.handsontable('selectCell',$hotReferensi.handsontable('countRows') - 1, 0);
				};
				// del hapus baris
				if (evt.ctrlKey && evt.keyCode === 46) {
					if ($hotReferensiInstance.countRows() > 1) {
						var ret = confirm('Anda yakin akan menghapus baris ini?');
						if (ret) {
							$hotReferensiInstance.alter('remove_row', hotReferensiPos[0]);
						};
					};
				};
			},
		});
		
		$hotReferensiInstance = $hotReferensi.handsontable('getInstance');
	};

	function simpanReferensi() {
		gShowLoading('Menyimpan data');
		$.ajax({
			url: "<?php echo site_url('master/map_user_referensi/simpan/'.$tipe_ref) ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				user: $hotUserInstance.getDataAtRow(hotUserPos[0]),
				referensi: $hotReferensiInstance.getData(),
			},
		})
		.done(function(respon) {
			if (respon.status == 1) {
				showToast('success', respon.msg);
			}
			else {
				showToast('error', respon.msg);
			};
		})
		.fail(function(jqXHR, textStatus) {
			showToast('error', 'Error menyimpan data');
		})
		.always(function() {
			gHideLoading();
		});
	};

	function loadDataReferensi(userid) {
		$('#loadingReferensi').fadeIn('fast');
		$.ajax({
			url: "<?php echo site_url('master/map_user_referensi/load_referensi/'.$tipe_ref) ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				userid: userid,
			},
		})
		.done(function(respon) {
			$('#btnTambahReferensi').prop('disabled', false);
			if (respon) {
				$.each(respon, function(index, val) {
					this.nama_referensi = allReferensiObj[val.kode_referensi];
				});
				$hotReferensiInstance.loadData(respon);
				$('#btnHapusReferensi').prop('disabled', false);
			};
		})
		.fail(function(jqXHR, textStatus) {
			showToast('error', 'Gagal mengambil data referensi');
		})
		.always(function() {
			$('#loadingReferensi').fadeOut('fast');
		});
	};

	function loadDataUser() {
		gShowLoading('Load data user');
		$.ajax({
			url: "<?php echo site_url('master/map_user_referensi/load_user') ?>",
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
			showToast('error', 'Gagal mengambil data user');
		})
		.always(function() {
			gHideLoading();
		});
	};

	$(document).ready(function() {
		initHotUser();
		initHotReferensi();
		$('#teksNamaUser').html('');

		$('#btnAksiSimpan').on('click', function(evt) {
			simpanReferensi();
		});

		$('#btnProses').on('click', function(event) {
			initHotUser();
			initHotReferensi();
			loadDataUser();
		});

		$('#btnTambahReferensi').on('click', function(event) {
			event.preventDefault();
			$hotReferensiInstance.alter('insert_row');
			$hotReferensiInstance.selectCell($hotReferensi.handsontable('countRows') - 1, 0);
		});

		$('#btnHapusReferensi').on('click', function(event) {
			event.preventDefault();
			if ($hotReferensiInstance.countRows() > 1) {
				var ret = confirm('Anda yakin akan menghapus baris ini?');
				if (ret) {
					$hotReferensiInstance.alter('remove_row', hotReferensiPos[0]);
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