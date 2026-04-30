<script type="text/javascript">
	var link=document.createElement('link');
	link.rel='stylesheet';
	link.href="<?php echo base_url() ?>assets/css/global/trans_farmasi.css";
	$("head").append(link);
</script>
<style type="text/css">
div[id^="container"][class^="span"] { margin-bottom: 10px; padding-bottom: 0; }
#hotDokter,
#hotMapInstalasi { width: 100%; overflow: auto; }
div.wrapper-judul { margin: 0px; text-align: justify; }
h4.judul { display: inline-block; margin: 10px; padding: 0px; }
div.wrapper-judul > button { margin: 5px; }
.fl-right { float: right; }
.warnamerah { color: red; }
h4#teksNamaDokter { max-width: 350px; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; height: inherit; vertical-align: middle; }
</style>

<!-- Main section -->
	<div id="notifikasi" class="alert alert-info hide">
		<button type="button" class="close">&times;</button>
		<h4><p id="notifJudul"></p></h4>
		<p id="notifTeks"></p>
	</div>
	<div class="row-fluid">
		<div class="subheader span4" style="text-align: left;">
			<span class="blinker">MASTER - MAP PEGAWAI UNIT INSTALASI</span>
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
			<div id="containerMapInstalasi" class="span6">
				<div class="wrapper-judul">
					<h4 class="judul">Instalasi untuk </h4>
					<div id="loadingMapInstalasi" class="small-spinner spinner-white" style="display: none;"></div>
					<h4 id="teksNamaDokter" class="judul"></h4>
					<button id="btnHapusInstalasi" type="button" class="btn fl-right" disabled><i class="icon-minus"></i></button>
					<button id="btnTambahInstalasi" type="button" class="btn fl-right" disabled><i class="icon-plus"></i></button>
					<!-- <button type="button" class="btnDump btn btn-inverse fl-right" data-table-id="hotMapInstalasi"><i class="icon-white icon-wrench"></i>&nbsp;Dump Data</button> -->
				</div>
				<form id="formMapInstalasi" class="form-horizontal">
					<div id="hotMapInstalasi" class="">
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
	var listInstalasiObj = <?php getUnitInstalasi('echo','assoc'); ?>;
	var listInstalasi = <?php getUnitInstalasi('echo'); ?>;
	var listJenisDokterObj = {'1': 'Dokter Spesialis', '2': 'Dokter Konsulen', '0': 'Lain-lain'};
	var listJenisDokter = ['Dokter Spesialis', 'Dokter Konsulen', 'Lain-lain'];
	var hotDokterPos = [];
	var $hotDokter = $('#hotDokter');
	var $hotDokterInstance;

	var hotInstalasiPos = [];
	var $hotInstalasi = $('#hotMapInstalasi');
	var $hotInstalasiInstance;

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
		$(td).parent('tr').removeClass('warnamerah');
		if (instance.getDataAtRowProp(row,'error')) {
			$(td).parent('tr').addClass('warnamerah');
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
					initHotInstalasi();
					var dokterData = $hotDokter.handsontable('getDataAtRow', r);
					$('#teksNamaDokter').html(': '+dokterData.nama_dokter);
					loadDataInstalasi($hotDokter.handsontable('getDataAtRowProp',r,'mpg_kode'));
				};
				hotDokterPos = $hotDokter.handsontable('getSelected');
			},
			beforeKeyDown: function(evt) {
				hotBeforeKeydown(evt);
				// pilih baris
				if (!evt.ctrlKey && evt.keyCode === 13 && $.trim($hotDokter.handsontable('getDataAtRowProp',hotDokterPos[0],'nama_dokter')) != '') {
					$hotDokter.handsontable('deselectCell');
					var row;
					if ($hotInstalasiInstance.countRows() <= 0) {
						$hotInstalasiInstance.alter('insert_row');
						row = 0;
					}
					else {
						row = $hotInstalasiInstance.countRows() - 1;
					};
					$hotInstalasiInstance.selectCell(row, 0);
					$('#btnTambahInstalasi,#btnHapusInstalasi').prop('disabled', false);
				};
			},
		});
		
		$hotDokterInstance = $hotDokter.handsontable('getInstance');
	};

	function initHotInstalasi() {
		if($hotInstalasiInstance){
			$hotInstalasiInstance.destroy();
		};
		$('#btnHapusInstalasi').prop('disabled', true);

		$hotInstalasi.html('');
		$hotInstalasi.handsontable({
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
				return $hotInstalasi.width();
			},
			height: function () {
				return $(window).height() - 250;
			},
			colWidths: [30,30,70,35,35,35,15],
			dataSchema: {
				mins_kode: null,
				nama_instalasi: '',
				mpg_kode: null,
				is_aktif: true,
				mdui_id: null,
				mdui_jenis: '1',
				jenis_dokter: '',
				tgl_awal: '<?php echo date("d/m/Y"); ?>',
				tgl_akhir: '',
				error: false
			},
			colHeaders: [
				'MDUI_ID',
				'Kode Unit',
				'Nama Instalasi',
				'Jenis Dokter',
				'Tgl. Awal',
				'Tgl. Akhir',
				'Aktif',
			],
			columns: [
				{data: 'mdui_id', type: 'text', readOnly: true},
				{data: 'mins_kode', type: 'text', readOnly: true},
				{
					data: 'nama_instalasi', 
					type: 'autocomplete',
					editor: Handsontable.AutocompleteEditor,
					source: listInstalasi,
					strict: true,
				},
				{
					data: 'jenis_dokter', 
					type: 'autocomplete',
					editor: Handsontable.AutocompleteEditor,
					source: listJenisDokter,
					strict: true,
				},
				{
					data: 'tgl_awal', 
					type: 'date',
					dateFormat: 'dd/mm/yy'
				},
				{
					data: 'tgl_akhir', 
					type: 'date',
					dateFormat: 'dd/mm/yy'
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
						if(chg[0][1] == 'nama_instalasi') {
							var temp_status_text = chg[0][3];
							$.each(listInstalasiObj, function(index, val) {
								if(val == temp_status_text) {
									$hotInstalasi.handsontable('setDataAtRowProp',chg[0][0],'mins_kode',index);
									return false;
								};
							});
						}
						else if(chg[0][1] == 'jenis_dokter') {
							var temp_status_text = chg[0][3];
							$.each(listJenisDokterObj, function(index, val) {
								console.log(temp_status_text+'-'+val);
								if(val == temp_status_text) {
									$hotInstalasi.handsontable('setDataAtRowProp',chg[0][0],'mdui_jenis',index);
									console.log(chg);
									return false;
								};
							});
						};
						if(chg[0][1] == 'tgl_awal' && chg[0][3] != '' && chg[0][2] != chg[0][3]) {
							console.log(chg);
							var curdata = $hotInstalasiInstance.getDataAtRow(chg[0][0]);
							var alldata = $hotInstalasiInstance.getData();
							var updatedata = [];
							var tglawalarr = curdata.tgl_awal.split('/');
							var tglawal = new Date(tglawalarr[2],parseInt(tglawalarr[1],10)-1,parseInt(tglawalarr[0],10));
							$.each(alldata, function(index, val) {
								if (index == chg[0][0]) {
									var tglakhirarr = val.tgl_akhir.split('/');
									var tglakhir = new Date(tglakhirarr[2],parseInt(tglakhirarr[1],10)-1,parseInt(tglakhirarr[0],10));
									if ((+tglawal >= +tglakhir)) {
										// bootbox.alert('Tgl awal tidak boleh melebihi tanggal akhir.');
										$hotInstalasi.handsontable('setDataAtRowProp',chg[0][0],'error',true);
									} else {
										$hotInstalasi.handsontable('setDataAtRowProp',chg[0][0],'error',false);
									};
								} else if (index != chg[0][0]) {
									console.log(index);
									var newtglakhir = new Date(tglawalarr[2],parseInt(tglawalarr[1],10)-1,parseInt(tglawalarr[0],10)-1);
									//updatedata.push([index,'tgl_akhir',('0'+(newtglakhir.getDate())).slice(-2)+'/'+('0'+(newtglakhir.getMonth()+1)).slice(-2)+'/'+newtglakhir.getFullYear()]);
								};
							});
							$hotInstalasiInstance.setDataAtRowProp(updatedata,'by_system');
						};
						if(chg[0][1] == 'tgl_akhir' && chg[0][3] != '' && chg[0][2] != chg[0][3]) {
							console.log(chg);
							var curdata = $hotInstalasiInstance.getDataAtRow(chg[0][0]);
							var alldata = $hotInstalasiInstance.getData();
							var updatedata = [];
							var tglakhirarr = curdata.tgl_akhir.split('/');
							var tglakhir = new Date(tglakhirarr[2],parseInt(tglakhirarr[1],10)-1,parseInt(tglakhirarr[0],10));
							$.each(alldata, function(index, val) {
								var tglawalarr = val.tgl_awal.split('/');
								var tglawal = new Date(tglawalarr[2],parseInt(tglawalarr[1],10)-1,parseInt(tglawalarr[0],10));
								if ((+tglawal >= +tglakhir)) {
									// bootbox.alert('Tgl awal tidak boleh melebihi tanggal akhir.');
									$hotInstalasi.handsontable('setDataAtRowProp',chg[0][0],'error',true);
								} else {
									$hotInstalasi.handsontable('setDataAtRowProp',chg[0][0],'error',false);
								};
							});
							$hotInstalasiInstance.setDataAtRowProp(updatedata,'by_system');
						};
					};
				};
			},
			afterSelection: function (r, c, r2, c2) {
				hotInstalasiPos = $hotInstalasi.handsontable('getSelected');
			},
			beforeKeyDown: function(evt) {
				hotBeforeKeydown(evt);
				if (evt.ctrlKey && evt.keyCode === 13) {
					$hotInstalasi.handsontable('alter','insert_row');
					$hotInstalasi.handsontable('selectCell',$hotInstalasi.handsontable('countRows') - 1, $hotInstalasi.handsontable('propToCol','nama_instalasi'));
				};
				// del hapus baris
				if (evt.ctrlKey && evt.keyCode === 46) {
					var ret = confirm('Anda yakin akan menghapus baris ini?');
					if (ret) {
						$hotInstalasiInstance.alter('remove_row', hotInstalasiPos[0]);
					};
				};
			},
		});
		
		$hotInstalasiInstance = $hotInstalasi.handsontable('getInstance');
	};

	function simpanInstalasi() {
		$('#loading-notif').text('Menyimpan...')
		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('master/map_dokter_instalasi/simpan') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				dokter: $hotDokterInstance.getDataAtRow(hotDokterPos[0]),
				instalasi: $hotInstalasiInstance.getData(),
			},
		})
		.done(function(respon) {
			if (respon.status) {
				loadDataInstalasi($hotDokterInstance.getDataAtRowProp(hotDokterPos[0],'mpg_kode'));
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


	function loadDataInstalasi(mpg_kode) {
		$('#loadingMapInstalasi').fadeIn('fast');
		$.ajax({
			url: "<?php echo site_url('master/map_dokter_instalasi/load_instalasi') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				mpg_kode: mpg_kode,
			},
		})
		.done(function(respon) {
			$('#btnTambahInstalasi').prop('disabled', false);
			if (respon) {
				$hotInstalasiInstance.loadData(respon);
				$('#btnHapusInstalasi').prop('disabled', false);
			};
		})
		.fail(function(jqXHR, textStatus) {
			$('p#notifTeks').text('Gagal mengambil data Instalasi');
			$('p#notifJudul').text('Informasi');
			$('#notifikasi').fadeIn('500');
			window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
		})
		.always(function() {
			$('#loadingMapInstalasi').fadeOut('fast');
		});
	};

	function loadDataDokter() {
		$('#loading-notif').text('Mengambil data dokter...')
		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('master/map_dokter_instalasi/load_dokter') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				nama_dokter: $('#searchDokter').val(),
			},
		})
		.done(function(respon) {
			if (respon) {
				initHotDokter();
				$hotDokterInstance.loadData(respon);
				$hotDokterInstance.selectCell(0,0);
				initHotInstalasi();
				loadDataInstalasi($hotDokterInstance.getDataAtRowProp(0,'mpg_kode'));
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
		initHotInstalasi();
		$('#teksNamaDokter').html('');
		// end of custom function

		$('#btnAksiUbah').on('click', function(evt) {
		});

		$('#btnAksiSimpan').on('click', function(evt) {
			simpanInstalasi();
		});

		$('#btnProses').on('click', function(event) {
			initHotDokter();
			initHotInstalasi();
			loadDataDokter();
		});

		$('.btnDump').on('click', function(event) {
			var $tempData = $('#'+$(this).data('tableId')).handsontable('getInstance');
			console.log($tempData.getData());
		});

		$('#btnTambahInstalasi').on('click', function(event) {
			event.preventDefault();
			$hotInstalasiInstance.alter('insert_row');
			$hotInstalasiInstance.selectCell($hotInstalasi.handsontable('countRows') - 1, $hotInstalasi.handsontable('propToCol','nama_instalasi'));
		});

		$('#btnHapusInstalasi').on('click', function(event) {
			event.preventDefault();
			var ret = confirm('Anda yakin akan menghapus baris ini?');
			if (ret) {
				$hotInstalasiInstance.alter('remove_row', hotInstalasiPos[0]);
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