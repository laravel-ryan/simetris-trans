<!-- Style bootbox -->
<style>
	.bootbox{
		width: 300px !important;
		margin-left: -150px !important;
	}

	.bootbox .btn{
		height: 16px !important;
		width: 48px !important;
		padding-top: 5px !important;
	}
</style>

<style>
	.title{
		width:120px;
	}

	.tanggal{
		width:60px;
		margin-top: 5px;
	}
	.tanggalReadOnly{
		width:60px;
	}
	.title-batal{
		width:40%;
		color: #000000;
	}
	.date{
		margin-top: -5px;
	}
	.time{
		margin-top: -5px;
	}
</style>

<style>
	thead th{
		text-align: center !important;
		background-color: #D3D3D3;
	}

	h4.judul{
		display: inline-block;
		margin: 10px;
		padding: 0px;
		color: #FFFFFF;
	}

	.handsontable .hot-bg-green {
		background-color: #A0F783 !important;
	}
	.handsontable .hot-bg-red {
		background-color: red !important;
	}
	.handsontable .hot-bg-yellow {
		background-color: #FFFD8F !important;
	}
	.handsontable .hot-current-row {
		background-color: #C4EFF2 !important;
	}
	.handsontable .hot-color-red {
		color: red !important;
	}
	.handsontable .hot-color-blue {
		color: blue !important;
	}
	.handsontable .hot-color-black {
		color: black !important;
	}
	/* .handsontable .readOnly{
	} */
	.group-2{
		color:black;
		font-weight: bold; 
	}
	.group-4{
		color:black; 
		padding-left: 20px;
	}
	.group-6{
		color:blue; 
		padding-left: 40px;
	}
</style>

<style>
	.container{
		width: 94% !important;
	}
	.modalInputMouRs{
		width: 1000px;
		margin-left: -500px;
	}
</style>

<!-- part menu info loading proses -->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
	</div>
</div>

<!-- header -->
<div class="row-fluid">
	<span class="blinker right">SETING LOKASI EPRENS</span>
</div>

<!-- data table -->
<div class="row-fluid" style="margin-top: 2px;">
	<div class="span12">
		<div class="row-fluid" style="background-color: #303030;">
			<div class="span4">
				<h4 class="judul">Master Lokasi Eprens</h4>
			</div>
			<div class="span4" style="text-align: right; margin-top: 8px; color: #FFFFFF;">
				<input type="text" name="keyRefGroup" id="keyRefGroup" class="input" value="" placeholder="cari.."/>
				<button type="button" id="btnCariRefGroup" class="btn btn-info"><i class="icon icon-white icon-search"></i></button>
				<button type="button" id="btnRefreshCariRefGroup" class="btn btn-success"><i class="icon icon-white icon-refresh"></i></button>
			</div>
			<div class="span4" style="text-align: right; margin-top: 8px; color: #FFFFFF;">
				<form method="POST" class="form-inline" id="formRefGroup">
					<button type="button" id="btnTambahRefGroup" class="btn btn-success"><i class="icon icon-white icon-plus"></i> Tambah</button>
					<button type="submit" id="btnSimpanRefGroup" class="btn btn-primary"><i class="icon icon-white icon-upload"></i> Simpan</button>
					<button type="button" id="btnUbahRefGroup" class="btn btn-warning"><i class="icon icon-white icon-edit"></i> Ubah</button>
					<button type="button" id="btnRefreshRefGroup" class="btn btn-info"><i class="icon icon-white icon-refresh"></i> Refresh</button>
					&nbsp;
				</form>
			</div>
		</div>
		<div id="dataRefGroup" style="border: 1px solid;"></div>
	</div>
</div>

<div class="row-fluid" style="margin-top: 5px;">
	<div class="span12">
		<div class="row-fluid" style="background-color: #303030;">
			<div class="span4">
				<h4 class="judul">Detail Paket Produk :&nbsp;<span id="namaGroupLabel"></span></h4>				
			</div>
			<div class="span4" style="text-align: right; margin-top: 8px; color: #FFFFFF;">
				<form method="POST" class="form-inline" id="formCariPaketProduk">
					<input type="text" class="input input-search" id="cariPaketProduk" placeholder="Cari Produk"/>
					<button type="button" id="btnCariPaketProduk" class="btn btn-info"><i class="icon icon-white icon-search"></i></button>
					<button type="button" id="btnRefreshCariPaketProduk" class="btn btn-success"><i class="icon icon-white icon-refresh"></i></button>
				</form>
			</div>
			<div class="span4" style="text-align: right; margin-top: 8px; color: #FFFFFF;">
				<form method="POST" class="form-inline" id="formPaketProduk">
					<input type="hidden" name="kodeGroupPaketProduk" id="kodeGroupPaketProduk" value="" />
					<button type="button" id="btnTambahPaketProduk" class="btn btn-success"><i class="icon icon-white icon-plus"></i> Tambah</button>
					<button type="submit" id="btnSimpanPaketProduk" class="btn btn-primary"><i class="icon icon-white icon-upload"></i> Simpan</button>
					<button type="button" id="btnUbahPaketProduk" class="btn btn-warning"><i class="icon icon-white icon-edit"></i> Ubah</button>
					<button type="button" id="btnRefreshPaketProduk" class="btn btn-info"><i class="icon icon-white icon-refresh"></i> Refresh</button>
					&nbsp;
				</form>
			</div>
		</div>
		<div id="dataPaketProduk" style="border: 1px solid;"></div>
	</div>
</div>

<!-- JS Global Function -->
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/global/global-function.js"></script>

<!-- js previllages -->
<script>
	var globalPrevilageView = parseInt("<?php echo!empty($previllage['view']) ? 1 : 0; ?>");
	var globalPrevilageAdd = parseInt("<?php echo!empty($previllage['add']) ? 1 : 0; ?>");
	var globalPrevilageEdit = parseInt("<?php echo!empty($previllage['edit']) ? 1 : 0; ?>");
	var globalPrevilageDel = parseInt("<?php echo!empty($previllage['delete']) ? 1 : 0; ?>");
	var globalPrevilageCetak = parseInt("<?php echo!empty($previllage['cetak']) ? 1 : 0; ?>");
	var globalPrevilageVerif = parseInt("<?php echo!empty($previllage['validasi']) ? 1 : 0; ?>");
	var globalPrevilageBatalVerif = parseInt("<?php echo!empty($previllage['batal_validasi']) ? 1 : 0; ?>");
</script>

<!-- Js cari data ref group -->
<script>
	function getdataLokasiEprens(key) {
		isEditRefGroup = false;
		$hotRefGroup.handsontable('render');
		$('#btnTambahRefGroup').prop('disabled', false);
		$('#btnSimpanRefGroup').prop('disabled', true);
		$('#btnUbahRefGroup').prop('disabled', false);
		$('#btnRefreshRefGroup').prop('disabled', true);
		$.ajax({
			type: 'POST',
			url: "<?php echo site_url('master/set_lokasi_eprens/load_data_lokasi_eprens'); ?>",
			data: {key: key},
			dataType: 'json',
			beforeSend: function () {
				$("#loading").modal('show');
				initHotRefGroup();
				initHotPaketProduk();
				$('#kodeGroupPaketProduk').val('');
				$('#namaGroupLabel').html('');
			}, error: function (xhr, status) {
				$("#loading").modal('hide');
				bootbox.alert("Terjadi masalah saat request data");
			},
			success: function (response) {
				$("#loading").modal('hide');
				if (response['data'] !== null) {
					$hotRefGroupInstance.loadData(response['data']);
				} else {
					bootbox.alert(response['message']);
				}
			}
		});
		return false;
	}

	$(document).on('change', '#keyRefGroup', function () {
		getdataLokasiEprens($('#keyRefGroup').val());
	});

	$(document).on('click', '#btnCariRefGroup', function () {
		getdataLokasiEprens($('#keyRefGroup').val());
	});

	$(document).on('click', '#btnRefreshCariRefGroup', function () {
		$('#keyRefGroup').val('');
		getdataLokasiEprens($('#keyRefGroup').val());
	});
</script>

<!-- JS Add Ref Group -->
<script>

	$(document).ready(function () {
		$('#btnTambahRefGroup').prop('disabled', false);
		$('#btnSimpanRefGroup').prop('disabled', true);
		$('#btnUbahRefGroup').prop('disabled', false);
		$('#btnRefreshRefGroup').prop('disabled', true);
	});

	$(document).on('click', '#btnTambahRefGroup', function () {
		var jumlahRow = $hotRefGroupInstance.countRows();
		$hotRefGroupInstance.alter('insert_row', jumlahRow);
		$hotRefGroupInstance.setDataAtRowProp(jumlahRow, 'IS_AKTIF', '1', 'manual');
		$hotRefGroup.handsontable('deselectCell');
		$hotRefGroupInstance.selectCell(jumlahRow, 0);

		$('#btnSimpanRefGroup').prop('disabled', false);
	});

	$(document).on('click', '#btnUbahRefGroup', function () {
		isEditRefGroup = true;
		$hotRefGroup.handsontable('render');
		$('#btnSimpanRefGroup').prop('disabled', false);
		$('#btnUbahRefGroup').prop('disabled', true);
		$('#btnRefreshRefGroup').prop('disabled', false);
	});

	$(document).on('click', '#btnRefreshRefGroup', function () {
		getdataLokasiEprens($('#keyRefGroup').val());
		return false;
	});

	/*
	 * proses simpan 
	 */
	$(document).ready(function () {
		$('#formRefGroup').validate({
			submitHandler: function (form) {
				$.ajax({
					url: "<?php echo site_url('master/mst_paket_produk/proses_simpan_group_tindakan'); ?>",
					type: 'post',
					dataType: 'json',
					data: {
						dataForm: $('#formRefGroup').serializeObject(),
						dataDetail: $hotRefGroup.handsontable('getData')
					},
					beforeSend: function (xhr, status) {
						$("#loading").modal('show');
					},
					error: function (xhr, status) {
						$("#loading").modal('hide');
						bootbox.alert('Terjadi masalah saat request data');
					},
					success: function (response) {
						$("#loading").modal('hide');
						if (response['status'] === true) {
							bootbox.alert(response.message);
							getdataLokasiEprens($('#keyRefGroup').val());
						} else {
							bootbox.alert(response.message);
						}
					}
				});
			}
		});
	});

</script>

<!-- Js Data ref group -->
<script>
	var $hotRefGroupInstance;
	var $hotRefGroup = $('#dataRefGroup');
	var isEditRefGroup = false;
	var isAllowReservation = false;
	 
	// var globalTempRefGroupParent = <?php echo $dataRefGroupParent; ?>;
	// var globalTempInstalasi = <?php echo $dataInstalasi; ?>;
	$(document).ready(function () {
		initHotRefGroup();
		getdataLokasiEprens('');
	});
	/** Set Report. */
	function initHotRefGroup() {
		if ($hotRefGroupInstance) {
			$hotRefGroupInstance.destroy();
		}
		$hotRefGroup.html('');
		$hotRefGroup.handsontable({
			rowHeaders: true,
			autoWrapRow: true,
			readOnly: false,
			data: [], 
			minRows: 0,
			scrollV: true, colWidths: [50, 180, 150, 100, 30, 150, 50, 50, 30],
			stretchH: 'all',
			fillHandle: false,
			multiSelect: false,
			removeRowPlugin: true,
			currentRowClassName: 'hot-current-row',
			manualColumnResize: false,
			enterMoves: function (evt) {
				if (evt.ctrlKey || evt.altKey) {
					return {row: 0, col: 1};
				} else {
					return {row: 0, col: 1};
				}
			},
			enterBeginsEditing: false,
			columnSorting: true,
			height: 250,
            dataSchema: {
				IS_SIMPAN: 0,
                KODE : "",
                NAMA : "",
                TIPE_TIND_KODE : "",
                MINS_KODE : "",
                MINS_NAMA : "",
                NO_CETAK_GABUNG : "",
                STATUS_CETAK_KWITANSI : "",
                IS_ALLOW_ONLINE_RSV : 0,
                IS_AKTIF : 0, 
				IS_EDIT: 0,
				AKSI_HAPUS: null
			},
			colHeaders: [
				"Kode Paket",
				"Nama Paket",
				"Instalasi",
				"Tindakan",
				"No Cetak<br>Gabung",
				"Status</br>Cetak Kwitansi", 
				"Reservasi</br>Online",
				"Aktif",  
				""
			],
			columns: [
				{data: 'KODE', type: 'text', align: 'left', readOnly: true},
				{data: 'NAMA', type: 'text', align: 'left', readOnly: false},
				{
					data: 'MINS_NAMA',
					align: 'left',
					type: 'autocomplete',
					source: <?php echo $optionsInstalasi; ?>,
					strict: true,
					readOnly: false, 
					sortByRelevance: false,
					options: {
						items: 30,
					},
				}, 
				{
					data: 'TIPE_TIND_NAMA',
					align: 'left',
					type: 'autocomplete',
					source: <?php echo $optionsTipeTindakan; ?>,
					strict: false,
					readOnly: false
    
				},  
				{data: 'NO_CETAK_GABUNG', type: 'text', align: 'center', readOnly: false}, 
				{
					data: 'STATUS_CETAK_KWITANSI_NAMA',
					align: 'left',
					type: 'autocomplete',
					source: <?php echo $optionsStatusCetakKwitansi; ?>,
					strict: false,
					readOnly: false
				}, 
				{data: 'IS_ALLOW_ONLINE_RSV', type: 'checkbox', align: 'center', checkedTemplate: 1, uncheckedTemplate: 0, readOnly: true},
			 
				{data: 'IS_AKTIF', type: 'checkbox', align: 'center', checkedTemplate: 1, uncheckedTemplate: 0, readOnly: true},
				{data: 'AKSI_HAPUS', type: 'text', align: 'center', readOnly: true}
			],
			cells: function (row, col, prop) {
				this.renderer = hotRefGroupRenderer;
			},
			afterChange: function (chg, src) {
				hotRefGroupAfterChange(chg, src);
			},
			afterSelectionEnd: function (r, c, r2, c2) {
				hotRefGroupAfterSelectionEnd(r, c, r2, c2);
			}
		});
		$hotRefGroupInstance = $hotRefGroup.handsontable('getInstance');
	}

	/** Format render. */
	function hotRefGroupRenderer(instance, td, row, col, prop, value, cellProperties) {
		var currentRowData = instance.getDataAtRow(row);
		var isSimpan = parseInt(currentRowData.IS_SIMPAN);
		var isEdit = parseInt(currentRowData.IS_EDIT);

		if (cellProperties.type === 'checkbox') {
			Handsontable.CheckboxCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'numeric') {
			Handsontable.NumericCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'autocomplete') {
			Handsontable.AutocompleteCell.renderer.apply(this, arguments);
			td.title = 'Ketik untuk menampilkan pilihan...';
		} else if (cellProperties.type === 'date') {
			Handsontable.DateCell.renderer.apply(this, arguments);
			return true;
		} else {
			Handsontable.TextCell.renderer.apply(this, arguments);
		}
		;
		if (isEdit === 1) {
			td.className += ' hot-bg-yellow';
		}


		if (cellProperties.readOnly === true) {
			td.className += ' readonly';
		}
		;
		if (cellProperties.align === 'center') {
			td.style.textAlign = 'center';
		}
		;
		if (cellProperties.align === 'right') {
			td.style.textAlign = 'right';
		}
		;
		if (cellProperties.class) {
			td.className += ' ' + cellProperties.class;
		}
		;
		if (cellProperties.backgroundColor) {
			td.style.backgroundColor = cellProperties.backgroundColor;
		}
		;
		
        
		if (isSimpan === 1) {
			if (isEditRefGroup === true) {
				if (prop != 'KODE'){
                    	cellProperties.readOnly = false;
			  	}
			} else {
				cellProperties.readOnly = true;
			}
		} else {
			cellProperties.readOnly = false;
        }
         

		if (prop === 'AKSI_HAPUS') {
			if (isSimpan == 0) {
				var $icon = $('<i></i>');
				$icon.addClass("icon-white icon-remove");
				$(td).empty().append($icon);
				$(td).append('<span style="color: #FFFFFF"><b>Hapus</b></span>');
				$(td).css('cursor', 'pointer');
				$(td).addClass('btn-danger');
				$(td).on('click', function (event) {
					var terSelect = instance.getSelected();
					if (terSelect !== undefined) {
						instance.alter('remove_row', terSelect[0]);
					}
					event.stopImmediatePropagation();
				});
			} else {
				var $icon = $('<i></i>');
				$icon.addClass("icon-white icon-list");
				$(td).empty().append($icon);
				$(td).append('<span style="color: #FFFFFF"><b>detail</b></span>');
				$(td).css('cursor', 'pointer');
				$(td).addClass('btn-info');
				$(td).on('click', function (event) {
					var terSelect = instance.getSelected();
					if (terSelect !== undefined) {
						getDataByRow(terSelect[0]);
					}
					event.stopImmediatePropagation();
				});
			}
		}
	}

	//aksi setelah perubahan data cell
	function hotRefGroupAfterChange(chg, src) {
		if (src === 'edit') {
			var isEdit = false;
			// if (chg[0][1] === 'MINS_NAMA') {
			// 	var pilihNama = chg[0][3];
			// 	var pilihKode = null;
			// 	var ketemu = false;
			// 	if (globalTempInstalasi) {
			// 		$.each(globalTempInstalasi, function () {
			// 			if (this.NAMA.trim() === pilihNama.trim()) {
			// 				ketemu = true;
			// 				pilihKode = this.KODE;
			// 			}
			// 		});
			// 	}
			// 	if (ketemu === false) {
			// 		$hotRefGroupInstance.setDataAtRowProp(chg[0][0], 'KODE_INSTALASI', '', 'manual');
			// 		$hotRefGroupInstance.setDataAtRowProp(chg[0][0], 'MINS_NAMA', '', 'manual');
			// 	} else {
			// 		$hotRefGroupInstance.setDataAtRowProp(chg[0][0], 'KODE_INSTALASI', pilihKode, 'manual');
			// 		isEdit = true;
			// 	}
			// }
			// if (chg[0][1] === 'NAMA_PARENT') {
			// 	var pilihNama = chg[0][3];
			// 	var pilihKode = null;
			// 	var ketemu = false;
			// 	if (globalTempRefGroupParent) {
			// 		$.each(globalTempRefGroupParent, function () {
			// 			if (this.NAMA.trim() === pilihNama.trim()) {
			// 				ketemu = true;
			// 				pilihKode = this.KODE;
			// 			}
			// 		});
			// 	}
			// 	if (ketemu === false) {
			// 		$hotRefGroupInstance.setDataAtRowProp(chg[0][0], 'KODE_PARENT', '', 'manual');
			// 		$hotRefGroupInstance.setDataAtRowProp(chg[0][0], 'NAMA_PARENT', '', 'manual');
			// 	} else {
			// 		$hotRefGroupInstance.setDataAtRowProp(chg[0][0], 'KODE_PARENT', pilihKode, 'manual');
			// 		isEdit = true;
			// 	}
			// }
			// if (chg[0][1] === 'NAMA_VENDOR') {
			// 	var pilihNama = chg[0][3];
			// 	var pilihKode = null;
			// 	var ketemu = false;
			// 	if (globalTempVendor) {
			// 		$.each(globalTempVendor, function () {
			// 			if (this.NAMA.trim() === pilihNama.trim()) {
			// 				ketemu = true;
			// 				pilihKode = this.KODE;
			// 			}
			// 		});
			// 	}
			// 	if (ketemu === false) {
			// 		$hotRefGroupInstance.setDataAtRowProp(chg[0][0], 'KODE_VENDOR', '', 'manual');
			// 		$hotRefGroupInstance.setDataAtRowProp(chg[0][0], 'NAMA_VENDOR', '', 'manual');
			// 	} else {
			// 		$hotRefGroupInstance.setDataAtRowProp(chg[0][0], 'KODE_VENDOR', pilihKode, 'manual');
			// 		isEdit = true;
			// 	}
			// }
			if (chg[0][2] !== chg[0][3]) {
				$hotRefGroupInstance.setDataAtRowProp(chg[0][0], 'IS_EDIT', '1', 'manual');
			} else {
				if (isEdit == true) {
					$hotRefGroupInstance.setDataAtRowProp(chg[0][0], 'IS_EDIT', '1', 'manual');
				}
			}
			// fix bad value on checkbox delete/backspace
			$cellmeta = $hotRefGroupInstance.getCellMeta(chg[0][0], $hotRefGroupInstance.propToCol(chg[0][1]));
			if (typeof $cellmeta.checkedTemplate !== 'undefined') {
				if (chg[0][3] === '') {
					$hotRefGroupInstance.setDataAtRowProp(chg[0][0], chg[0][1], $cellmeta.uncheckedTemplate, 'on_empty');
				}
			}
		}
	}


	function hotRefGroupAfterSelectionEnd(r, c, r2, c2) {
		var dataSelect = $hotRefGroup.handsontable('getDataAtRow', r);
		var kodeGroup = '' + dataSelect.KODE;
		var namaGroup = '' + dataSelect.NAMA;
		isAllowReservation=dataSelect.IS_ALLOW_ONLINE_RSV=="1";
		var dataPost = {kodeGroup: kodeGroup};
		var kode = $('#kodeGroupPaketProduk').val();
		if (kode != kodeGroup) {
			$('#namaGroupLabel').html(namaGroup);
			getDataPaketProduk(dataPost);
		}
	}

	function getDataByRow(r) {
		var dataSelect = $hotRefGroup.handsontable('getDataAtRow', r);
		var kodeGroup = '' + dataSelect.KODE;
		var namaGroup = '' + dataSelect.NAMA;
		var dataPost = {kodeGroup: kodeGroup};
		$('#namaGroupLabel').html(namaGroup);
		getDataPaketProduk(dataPost);
	}

</script>

<!-- Js Data Det Paket Produk -->
<script>
	var $hotPaketProdukInstance;
	var $hotPaketProduk = $('#dataPaketProduk');
	var isEditPaketProduk = false;
	var globalTempDataProduk;
	// var globalTempJenisSample = <?php echo $dataJenisSample; ?>;
	// var globalTempTempatSample = <?php echo $dataTempatSample; ?>;
	//var globalTempVendor = <?php echo $dataVendor; ?>;

	$(document).ready(function () {
		initHotPaketProduk(); 
		  
		//$("table td div").click(function(){ 
		    var renderHierarki=function(){ 
				setTimeout(function(){
				$(".handsontableInputHolder ul li").each(function(index,item){
					var value = $(this).attr("data-value");
					var minsKodeArr=value.split("(");
					var minsKodeLength=minsKodeArr.length;
					var minsKode=minsKodeArr[minsKodeLength-1].replace(")","");
					var minsKodeLength=minsKode.length;
					$(this).removeClass("group-" + minsKodeLength).addClass("group-" + minsKodeLength); 
 
				});  
				},1000)
			}
			$(document).on("keyup", ".handsontableInput",  function() {
				renderHierarki();
			});  
			$(document).on("focus", ".handsontableInput",  function() {
				renderHierarki();
			});  
	}); /** Set Report. */
	function initHotPaketProduk() {
		if ($hotPaketProdukInstance) {
			$hotPaketProdukInstance.destroy();
		}
		$hotPaketProduk.html('');
		isEditPaketProduk = false;
		$('#btnTambahPaketProduk').prop('disabled', true);
		$('#btnSimpanPaketProduk').prop('disabled', true);
		$('#btnUbahPaketProduk').prop('disabled', true);
		$('#btnRefreshPaketProduk').prop('disabled', true);
		$hotPaketProduk.handsontable({
			rowHeaders: true,
			autoWrapRow: true,
			readOnly: false,
			data: [], 
			minRows: 0,
			scrollV: true,
			colWidths: [50, 200, 50, 100, 50, 100, 50, 50,30],
			stretchH: 'all',
			fillHandle: false,
			multiSelect: false,
			removeRowPlugin: true,
			currentRowClassName: 'hot-current-row',
			manualColumnResize: false,
			enterMoves: function (evt) {
				if (evt.ctrlKey || evt.altKey) {
					return {row: 0, col: 1};
				} else {
					return {row: 0, col: 1};
				}
			},
			enterBeginsEditing: false,
			columnSorting: true,
			height: 250,
			dataSchema: { 
				ID_SIMPAN: null,
                DMPRO_KODE : null, 
                MST_PKT_PRD_MPPRO_KODE : null, 
                MPPRO_NAMA_PAKET : null, 
                MST_PRODUK_MPRO_KODE : null, 
                MPRO_NAMA : null,
                DMPRO_ISAKTIF : null, 
                DMPRO_LASTUPDATE : null, 
                DMPRO_USERUPDATE : null, 
                REF_GRP_TND_PNJG_RGTPN_KD : null, 
                RGTPEN_NAMA : null,
                DMPRO_IS_INPUT_PELAKSANA : null, 
                DMPRO_IS_PENUNJANG : null, 
                MST_UNIT_INSTALASI_MINS_KODE : null, 
                MINS_NAMA : null,
                DMPRO_IS_KHUSUS_PASIEN_BARU: null,
				IS_EDIT: 0,
				AKSI_HAPUS: null
			},
			colHeaders: [
				"Kode Produk",
				"Nama Produk",
				"Penunjang",
				"Grup Penunjang",
				"Input Pelaksana",
				"Unit Istalasi",
				"Khusus Pasien Baru", 
				"Aktif",
                ""  
			],
			columns: [
				{data: 'MST_PRODUK_MPRO_KODE', type: 'text', align: 'center', readOnly: true},
				{
					data: 'MPRO_NAMA',
					align: 'left',
					type: 'autocomplete',
					source: function (query, process) {
						if (query.length > 2) {
							$.ajax({
								url: "<?php echo site_url('master/mst_paket_produk/cari_data_produk'); ?>",
								type: 'post',
								dataType: 'json',
								data: {key: query},
								success: function (response) {
									if (response.data) {
										process(response.data);
										globalTempDataProduk = response.dataKode;
									}
								}
							});
						}
					},
					strict: true,
					readOnly: false
				}, 
				{data: 'DMPRO_IS_PENUNJANG', type: 'checkbox', align: 'center', checkedTemplate: 1, uncheckedTemplate: 0, readOnly: true},
				{
					data: 'RGTPEN_NAMA',
					align: 'left',
					type: 'autocomplete',
					source: <?php echo $optionsPenunjang; ?>,
					strict: false,
					readOnly: false
				},
				{data: 'DMPRO_IS_INPUT_PELAKSANA', type: 'checkbox', align: 'center', checkedTemplate: 1, uncheckedTemplate: 0, readOnly: true}, 
				{
					data: 'MINS_NAMA',
					align: 'left',
					type: 'autocomplete',
					source: <?php echo $optionsInstalasi; ?>,
					strict: false,
					readOnly: true, 
					sortByRelevance: false,
					options: {
						items: 30,
					},
				},
				{data: 'DMPRO_IS_KHUSUS_PASIEN_BARU', type: 'checkbox', align: 'center', checkedTemplate: 1, uncheckedTemplate: 0, readOnly: true}, 
				{data: 'DMPRO_ISAKTIF', type: 'checkbox', align: 'center', checkedTemplate: 1, uncheckedTemplate: 0, readOnly: true}, 
				{data: 'AKSI_HAPUS', type: 'text', align: 'center', readOnly: true}
			],
			cells: function (row, col, prop) {
				this.renderer = hotPaketProdukRenderer;
			},
			afterChange: function (chg, src) {
				hotPaketProdukAfterChange(chg, src);
			}
		});
		$hotPaketProdukInstance = $hotPaketProduk.handsontable('getInstance');
	}

    /** Format render. */
    var isPenunjang;
	function hotPaketProdukRenderer(instance, td, row, col, prop, value, cellProperties) {
		var currentRowData = instance.getDataAtRow(row);
		var idSimpan = currentRowData.ID_SIMPAN;
		var isEdit = parseInt(currentRowData.IS_EDIT);
		if (cellProperties.type === 'checkbox') {
			Handsontable.CheckboxCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'numeric') {
			Handsontable.NumericCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'autocomplete') {
			Handsontable.AutocompleteCell.renderer.apply(this, arguments);
			td.title = 'Ketik untuk menampilkan pilihan...';
		} else if (cellProperties.type === 'date') {
			Handsontable.DateCell.renderer.apply(this, arguments);
			return true;
		} else {
			Handsontable.TextCell.renderer.apply(this, arguments);
        }
        
        // isPenunjang
        
		if (isEdit === 1) {
			td.className += ' hot-bg-yellow';
		}
		;
		if (cellProperties.readOnly === true) {
			td.className += ' readonly';
		}
		;
		if (cellProperties.align === 'center') {
			td.style.textAlign = 'center';
		}
		;
		if (cellProperties.align === 'right') {
			td.style.textAlign = 'right';
		}
		;
		if (cellProperties.class) {
			td.className += ' ' + cellProperties.class;
		}
		;
		if (cellProperties.backgroundColor) {
			td.style.backgroundColor = cellProperties.backgroundColor;
		}
        ;
		
		 
// //============================================
    if (idSimpan !== null) {
                   if (isEditPaketProduk === true) {
                        if (prop != 'MST_PRODUK_MPRO_KODE' && prop != 'MPRO_NAMA'){
                                cellProperties.readOnly = false;
                                
							if (prop === 'RGTPEN_NAMA') cellProperties.readOnly = isPenunjang=="1" ?false: true; 
							if (prop === 'MINS_NAMA')cellProperties.readOnly = !isAllowReservation; 
							
						}else{
							cellProperties.readOnly = true;
						}
					
                    } else {
                        cellProperties.readOnly = true;
                    }
                } else {
                    if (prop != 'MST_PRODUK_MPRO_KODE'){
                                cellProperties.readOnly = false;
                                
                            if (prop === 'RGTPEN_NAMA')cellProperties.readOnly = isPenunjang=="1"?false:true; 
							if (prop === 'MINS_NAMA')cellProperties.readOnly = !isAllowReservation; 
						}else{
							cellProperties.readOnly = true;
						}
    }
	
	
// //============================================
        
        
        // isPenunjang
        isPenunjang = parseInt(currentRowData.DMPRO_IS_PENUNJANG);
        
		if (prop === 'AKSI_HAPUS') {
			if (idSimpan == null) {
				var $icon = $('<i></i>');
				$icon.addClass("icon-white icon-remove");
				$(td).empty().append($icon);
				$(td).append('<span style="color: #FFFFFF"><b>Hapus</b></span>');
				$(td).css('cursor', 'pointer');
				$(td).addClass('btn-danger');
				$(td).on('click', function (event) {
					var terSelect = instance.getSelected();
					if (terSelect !== undefined) {
						instance.alter('remove_row', terSelect[0]);
					}
					event.stopImmediatePropagation();
				});
			} else {
				var $icon = $('<i></i>');
				$(td).empty();
			}
		}
	}

	//aksi setelah perubahan data cell
	function hotPaketProdukAfterChange(chg, src) {
		if (src === 'edit') {
			if (chg[0][1] === 'MPRO_NAMA') {
				var pilihNama = chg[0][3];
				var pilihKode = null;
				if (pilihNama === '') {
					bootbox.alert('harus diisi');
					instance.selectCell(chg[0][0], 2);
				} else {
					var ketemu = false;
					if (globalTempDataProduk) {
						$.each(globalTempDataProduk, function () {
							if (this.NAMA.trim() === pilihNama.trim()) {
								ketemu = true;
								pilihKode = this.KODE;
							}
						});
					}
					if (ketemu === false) {
						$hotPaketProdukInstance.setDataAtRowProp(chg[0][0], 'MST_PRODUK_MPRO_KODE', '', 'manual');
						$hotPaketProdukInstance.setDataAtRowProp(chg[0][0], 'MPRO_NAMA', '', 'manual');
					} else {
						$hotPaketProdukInstance.setDataAtRowProp(chg[0][0], 'MST_PRODUK_MPRO_KODE', pilihKode, 'manual');
					}

					$hotPaketProdukInstance.setDataAtRowProp(updatedata, 'manual');
				}
            }
            if (chg[0][1] === 'DMPRO_IS_PENUNJANG') {
				/*
				 * penyesuaian tgl aktif
				 * @returns {undefined}
				 */
				var curdata = $hotPaketProdukInstance.getDataAtRow(chg[0][0]);
				var alldata = $hotPaketProdukInstance.getData();
				var updatedata = []; 
				  
                updatedata.push([chg[0][0], 'IS_EDIT', '1']);
				$hotPaketProdukInstance.setDataAtRowProp(updatedata, 'manual');
			}
			// if (chg[0][1] === 'TGL_AWAL') {
			// 	/*
			// 	 * penyesuaian tgl aktif
			// 	 * @returns {undefined}
			// 	 */
			// 	var curdata = $hotPaketProdukInstance.getDataAtRow(chg[0][0]);
			// 	var alldata = $hotPaketProdukInstance.getData();
			// 	var updatedata = [];
			// 	var tglawalarr = curdata.TGL_AWAL.split('/');
			// 	var tglawal = new Date(tglawalarr[2], parseInt(tglawalarr[1], 10) - 1, parseInt(tglawalarr[0], 10));
			// 	$.each(alldata, function (index, val) {
			// 		var tglakhirarr = val.TGL_AKHIR.split('/');
			// 		var tglakhir = new Date(tglakhirarr[2], parseInt(tglakhirarr[1], 10) - 1, parseInt(tglakhirarr[0], 10));
			// 		if (index != chg[0][0] && val.MST_PRODUK_MPRO_KODE == curdata.MST_PRODUK_MPRO_KODE && val.TGL_AKHIR != '' && (+tglakhir >= +tglawal)) {
			// 			var newtglakhir = new Date(tglawalarr[2], parseInt(tglawalarr[1], 10) - 1, parseInt(tglawalarr[0], 10) - 1);
			// 			updatedata.push([index, 'TGL_AKHIR', ('0' + (newtglakhir.getDate())).slice(-2) + '/' + ('0' + (newtglakhir.getMonth() + 1)).slice(-2) + '/' + newtglakhir.getFullYear()]);
			// 			updatedata.push([index, 'IS_EDIT', '1']);
			// 		}
			// 	});
			// 	updatedata.push([chg[0][0], 'TGL_AKHIR', ('0' + (tglawal.getDate())).slice(-2) + '/' + ('0' + (tglawal.getMonth() + 1)).slice(-2) + '/' + (tglawal.getFullYear() + 10)]);
			// 	updatedata.push([chg[0][0], 'IS_EDIT', '1']);
			// 	$hotPaketProdukInstance.setDataAtRowProp(updatedata, 'manual');
			// }
			// if (chg[0][1] === 'RGTPEN_NAMA') {
			// 	var pilihNama = chg[0][3];
			// 	var pilihKode = null;
			// 	var ketemu = false;
			// 	if (globalTempJenisSample) {
			// 		$.each(globalTempJenisSample, function () {
			// 			if (this.NAMA.trim() === pilihNama.trim()) {
			// 				ketemu = true;
			// 				pilihKode = this.KODE;
			// 			}
			// 		});
			// 	}
			// 	if (ketemu === false) {
			// 		$hotPaketProdukInstance.setDataAtRowProp(chg[0][0], 'KODE_JENIS_SAMPLE', '', 'manual');
			// 		$hotPaketProdukInstance.setDataAtRowProp(chg[0][0], 'RGTPEN_NAMA', '', 'manual');
			// 	} else {
			// 		$hotPaketProdukInstance.setDataAtRowProp(chg[0][0], 'KODE_JENIS_SAMPLE', pilihKode, 'manual');
			// 	}
			// }
			// if (chg[0][1] === 'NAMA_TEMPAT_SAMPLE') {
			// 	var pilihNama = chg[0][3];
			// 	var pilihKode = null;
			// 	var ketemu = false;
			// 	if (globalTempTempatSample) {
			// 		$.each(globalTempTempatSample, function () {
			// 			if (this.NAMA.trim() === pilihNama.trim()) {
			// 				ketemu = true;
			// 				pilihKode = this.KODE;
			// 			}
			// 		});
			// 	}
			// 	if (ketemu === false) {
			// 		$hotPaketProdukInstance.setDataAtRowProp(chg[0][0], 'KODE_TEMPAT_SAMPLE', '', 'manual');
			// 		$hotPaketProdukInstance.setDataAtRowProp(chg[0][0], 'NAMA_TEMPAT_SAMPLE', '', 'manual');
			// 	} else {
			// 		$hotPaketProdukInstance.setDataAtRowProp(chg[0][0], 'KODE_TEMPAT_SAMPLE', pilihKode, 'manual');
			// 	}
			// }
			// if (chg[0][1] === 'NAMA_VENDOR') {
			// 	var pilihNama = chg[0][3];
			// 	var pilihKode = null;
			// 	var ketemu = false;
			// 	if (globalTempVendor) {
			// 		$.each(globalTempVendor, function () {
			// 			if (this.NAMA.trim() === pilihNama.trim()) {
			// 				ketemu = true;
			// 				pilihKode = this.KODE;
			// 			}
			// 		});
			// 	}
			// 	if (ketemu === false) {
			// 		$hotPaketProdukInstance.setDataAtRowProp(chg[0][0], 'KODE_VENDOR', '', 'manual');
			// 		$hotPaketProdukInstance.setDataAtRowProp(chg[0][0], 'NAMA_VENDOR', '', 'manual');
			// 	} else {
			// 		$hotPaketProdukInstance.setDataAtRowProp(chg[0][0], 'KODE_VENDOR', pilihKode, 'manual');
			// 	}
			// }

			// if (chg[0][1] === 'IS_CAT') {
			// 	var isCat = chg[0][3];
			// 	if (isCat === '1') {
			// 	} else {
			// 		$hotPaketProdukInstance.setDataAtRowProp(chg[0][0], 'NOTIF_CAT', '', 'manual');
			// 	}
			// }

			if (chg[0][2] !== chg[0][3]) {
				$hotPaketProdukInstance.setDataAtRowProp(chg[0][0], 'IS_EDIT', '1', 'manual');
			}

			// fix bad value on checkbox delete/backspace
			$cellmeta = $hotPaketProdukInstance.getCellMeta(chg[0][0], $hotPaketProdukInstance.propToCol(chg[0][1]));
			if (typeof $cellmeta.checkedTemplate !== 'undefined') {
				if (chg[0][3] === '') {
					$hotPaketProdukInstance.setDataAtRowProp(chg[0][0], chg[0][1], $cellmeta.uncheckedTemplate, 'on_empty');
				}
			}
		}
	}
</script>

<!-- Js cari data detail tindakan -->
<script>
	function getDataPaketProduk(dataPost) {
		initHotPaketProduk();
		$('#kodeGroupPaketProduk').val(dataPost.kodeGroup);
		if (globalPrevilageAdd === 1) {
			$('#btnTambahPaketProduk').prop('disabled', false);
		} else {
			$('#btnTambahPaketProduk').prop('disabled', true);
		}
		$('#btnSimpanPaketProduk').prop('disabled', true);
		if (globalPrevilageEdit === 1) {
			$('#btnUbahPaketProduk').prop('disabled', false);
		} else {
			$('#btnUbahPaketProduk').prop('disabled', true);
		}
		$('#btnRefreshPaketProduk').prop('disabled', true);
		$.ajax({
			type: 'POST',
			url: "<?php echo site_url('master/mst_paket_produk/load_data_paket_produk'); ?>",
			data: dataPost,
			dataType: 'json',
			beforeSend: function () {
				$("#loading").modal('show');
			}, error: function (xhr, status) {
				$("#loading").modal('hide');
				bootbox.alert("Terjadi masalah saat request data");
			},
			success: function (response) {
				$("#loading").modal('hide');
				if (response['data'] !== null) {
					$hotPaketProdukInstance.loadData(response['data']);
				}
			}
		});
		return false;
	}

	$(document).ready(function () {
		$('#formCariPaketProduk').validate({
			submitHandler: function (form) {
				var key = '' + $('#cariPaketProduk').val();
				var kodeGroup = '' + $('#kodeGroupPaketProduk').val();
				var dataPost = {kodeGroup: kodeGroup, key: key};
				getDataPaketProduk(dataPost);
			}
		});
	});

	$(document).on('change', '#cariPaketProduk', function () {
		$('#formCariPaketProduk').submit();
		return false;
	});

	$(document).on('click', '#btnCariPaketProduk', function () {
		$('#formCariPaketProduk').submit();
		return false;
	});

	$(document).on('click', '#btnRefreshCariPaketProduk', function () {
		$('#cariPaketProduk').val('');
		$('#formCariPaketProduk').submit();
		return false;
	});
</script>

<!-- JS Add Detail Paket Produk -->
<script>

	$(document).on('click', '#btnTambahPaketProduk', function () {
		var jumlahRow = $hotPaketProdukInstance.countRows();
		$hotPaketProdukInstance.alter('insert_row', jumlahRow);

		var updatedata = [];  
		updatedata.push([jumlahRow, 'DMPRO_ISAKTIF', '1']);
		updatedata.push([jumlahRow, 'IS_EDIT', '1']);

		$hotPaketProdukInstance.setDataAtRowProp(updatedata, 'manual');
		$hotPaketProduk.handsontable('deselectCell');
		$hotPaketProdukInstance.selectCell(jumlahRow, 1);

		$('#btnSimpanPaketProduk').prop('disabled', false); 
	});

	$(document).on('click', '#btnUbahPaketProduk', function () {
		isEditPaketProduk = true;
		$hotPaketProduk.handsontable('render');
		$('#btnSimpanPaketProduk').prop('disabled', false);
		$('#btnUbahPaketProduk').prop('disabled', true);
		$('#btnRefreshPaketProduk').prop('disabled', false);
	});

	$(document).on('click', '#btnRefreshPaketProduk', function () {
		$('#formCariPaketProduk').submit();
		return false;
	});

	/*
	 * proses simpan 
	 */
	$(document).ready(function () {
		$('#formPaketProduk').validate({
			submitHandler: function (form) {
				$.ajax({
					url: "<?php echo site_url('master/mst_paket_produk/proses_simpan_paket_produk'); ?>",
					type: 'post',
					dataType: 'json',
					data: {
						dataForm: $('#formPaketProduk').serializeObject(),
						dataDetail: $hotPaketProduk.handsontable('getData')
					},
					beforeSend: function (xhr, status) {
						$("#loading").modal('show');
					},
					error: function (xhr, status) {
						$("#loading").modal('hide');
						bootbox.alert('Terjadi masalah saat request data');
					},
					success: function (response) {
						$("#loading").modal('hide');
						if (response['status'] === true) {
							bootbox.alert(response.message);
							$('#formCariPaketProduk').submit();
						} else {
							bootbox.alert(response.message);
						}
					}
				});
			}
        });
        
        // // // $('.htCheckboxRendererInput').change(function(){
        // // //     $(this).closest("td").click();
        // // // })
	});

</script>