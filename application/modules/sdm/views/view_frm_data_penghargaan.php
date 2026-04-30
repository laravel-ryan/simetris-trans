<form id="frmDataPenghargaanPegawai" enctype="multipart/form-data">
	<input type="hidden" id="hiddenIdTransPenghargaanPegawai" name="idTransPenghargaanPegawai" value="">
	<table>
		<tr>
			<td class="standartTdWidth">No SK</td>
			<td>
				<input type="text" id="noSKPenghargaanPegawai" name="noSKPenghargaanPegawai" class="standartInputWidth" disabled required>
			</td>
			<td  class="standartTdWidth">Kategori Penghargaan</td>
			<td>
				<?php dropdownKategoriPenghargaan('id="kategoriPenghargaanPegawai" name="kategoriPenghargaanPegawai" style="width: 160px;" disabled required') ?>
			</td>
			<td  class="standartTdWidth">Keterangan</td>
			<td>
				<textarea id="keteranganPenghargaanPegawai" name="keteranganPenghargaanPegawai" class="standartInputWidth"></textarea>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">Tgl SK</td>
			<td>
				<div id="dateTglSKPenghargaanPegawai" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width: 82%;" class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tglSKPenghargaanPegawai" name="tglSKPenghargaanPegawai" data-placement="bottom" disabled required>
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
			<td  class="standartTdWidth">Penghargaan</td>
			<td>
				<?php //dropdownPenghargaan('id="jenisPenghargaanPegawai" name="jenisPenghargaanPegawai" style="width: 160px;" disabled required') ?>
				<select id="jenisPenghargaanPegawai" name="jenisPenghargaanPegawai" style="width: 160px;" disabled required>
					<option>...</option>
				</select>
				<i id="spinnerJenisPenghargaanPegawai" class="fa fa-lg fa-spinner fa-spin hide" style="position: absolute;margin-top: 5px;margin-left: 2px;"></i>
			</td>
			<td  class="standartTdWidth">File</td>
			<td>
				<input class="standartInputWidth" type="file" name="filePenghargaanPegawai" id="filePenghargaanPegawai">
			</td>
		</tr>
		<tr>
			<td colspan="2"></td>
			<td>
				<div class="btn-group" style="padding-top: 5px;">
					<button type="button" id="btnTambahPenghargaanPegawai" class="btn btn-primary">Tambah</button>
					<button type="button" id="btnUbahPenghargaanPegawai" class="btn btn-warning" disabled>Ubah</button>
					<button type="button" id="btnSimpanPenghargaanPegawai" class="btn btn-success" disabled>Simpan</button>
					<button type="button" id="btnBatalPenghargaanPegawai" class="btn btn-danger" disabled>Batal</button>
				</div>
			</td>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
		</tr>
	</table>
</form>
<script type="text/javascript">
	var $htContentPenghargaanPegawai = null
			, $htInstancePenghargaanPegawai = null
			;

	$(document).ready(function () {
		$htContentPenghargaanPegawai = $('#htContentPenghargaanPegawai');
		disableForm('frmDataPenghargaanPegawai');
		// init
		$('.integer-masked', 'form#frmDataPenghargaanPegawai').inputmask('integer');
		initTablePenghargaanPegawai();

		$(document).on('click', '#btnTambahPenghargaanPegawai', function () {
			var kodePegawai = $('#hiddenKodePegawai').val();
			if(kodePegawai != ''){
				initFormPenghargaanPegawai();
				enableForm('frmDataPenghargaanPegawai');

				$('#btnSimpanPenghargaanPegawai, #btnBatalPenghargaanPegawai').prop('disabled', false);
				$('#btnUbahPenghargaanPegawai').prop('disabled', true);
			}
			else{
				bootbox.alert("Pilih Pegawai Terlebih Dahulu");
			}
		});

		$(document).on('click', '#btnUbahPenghargaanPegawai', function () {
			enableForm('frmDataPenghargaanPegawai');
			$('#btnSimpanPenghargaanPegawai, #btnBatalPenghargaanPegawai').prop('disabled', false);
			$('#btnUbahPenghargaanPegawai').prop('disabled', false);
		});
		
		$(document).on('click', '#btnSimpanPenghargaanPegawai', function () {
			if ($('#frmDataPenghargaanPegawai').valid()) {
					var kodePegawai = $('#hiddenKodePegawai').val();
					var form = $('#frmDataPenghargaanPegawai')[0];
					var data = new FormData(form);

					data.append('kodePegawai', kodePegawai);
					
					$.ajax({
						url: "<?php echo site_url('sdm/trans_penugasan_pegawai/simpanPenghargaanPegawai'); ?>",
						type: 'post',
						dataType: 'json',
						enctype: 'multipart/form-data',
						processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
						contentType: false,
						cache: false,
						data: data,
						beforeSend: function () {
							showLoadingNotification("Sedang menyimpan data. Mohon tunggu..");
						},
						success: function (response) {
							if(response.status) {
								disableForm('frmDataPenghargaanPegawai');
								initFormPenghargaanPegawai();
								$htInstancePenghargaanPegawai.loadData(response.data);
							}
							
							bootbox.alert(response.msg);
						},
						error: function () {
							bootbox.alert("Terjadi kesalahan saat menghubungi server.");
						},
						complete: function () {
							hideLoadingNotification();
							;
						}
					});	
			}
		});

		$(document).on('click', '#btnBatalPenghargaanPegawai', function () {
			initFormPenghargaanPegawai();
			disableForm('frmDataPenghargaanPegawai');
		});

		$(document).on('change', '#kategoriPenghargaanPegawai', function () {
			let $this = $(this)
			let params = {
				kodeKategori: $this.val()
			};
			setJenisPenghargaan(params);
		});


	}); // end of document ready

	initFormPenghargaanPegawai = function initFormPenghargaanPegawai() {
		var kodePegawai = $('#hiddenKodePegawai').val();
		ajaxHistoryPenghargaanPegawai(kodePegawai, function (response) {
			$htInstancePenghargaanPegawai.loadData(response.dataHistoryPenghargaanPegawai);
		});
		clearForm('frmDataPenghargaanPegawai');
		resetValidationForm('frmDataPenghargaanPegawai');

		$('#btnTambahPenghargaanPegawai').prop('disabled', false);
		$('#btnSimpanPenghargaanPegawai, #btnUbahPenghargaanPegawai, #btnBatalPenghargaanPegawai').prop('disabled', true);
	}

	function initTablePenghargaanPegawai() {
		$htContentPenghargaanPegawai.handsontable({
			data: [],
			readOnly: true,
			startRows: 1,
			height: 350,
			currentRowClassName: 'currentRow',
			scrollH: 'auto',
			scrollV: 'auto',
			stretchH: 'all',
			rowHeaders: true,
			multiSelect: false,
			fillHandle: false,
			removeRowPlugin: true,
			enterMoves: {row: 0, col: 1},
			enterBeginsEditing: false,
			dataSchema: {
				id: null,
				namaPegawai: null,
				nip: null,
				penghargaan:null,
				penghargaan_text : null,
				kategori : null,
				kategori_text : null,
				noSK:null,
				tglSK: null,
				keterangan: null,
				filePenghargaan: null,
			},
			//colWidths: [5, 15, 8, 8],
			colHeaders: [
				'<b>PENGHARGAAN</b>',
				'<b>KATEGORI</b>',
				'<b>NO SK</b>',
				'<b>TGL SK</b>',
				'<b>KETERANGAN</b>',
				'<b>VERIF</b>',
				'<b>FILE</b>',
				'<b>HAPUS</b>',
			],
			columns: [
				{
					data: 'penghargaan_text',
					type: 'text',
					readOnly: true
				},
				{
					data: 'kategori_text',
					type: 'text',
					readOnly: true
				},
				{
					data: 'noSK',
					type: 'text',
					readOnly: true
				},
				{
					data: 'tglSK',
					type: 'text',
					readOnly: true
				},
				{
					data: 'keterangan',
					type: 'text',
					readOnly: true
				},
				{
					data: 'verif',
					type: 'text',
					readOnly: true
				},
				{
					data: 'filePenghargaan',
					type: 'text',
					readOnly: true
				},
				{
					data: 'hapus',
					type: 'text',
					readOnly: true
				},
			],
			cells: function (row, col, prop) {
				this.renderer = tabelRenderPenghargaanPegawai;
			},
			beforeKeyDown: function (event) {
				//beforeKeyDown(event);
			},
			afterChange: function (chg, src) {

			},
			afterSelectionEnd: function (row, col, row2, col2) {
				<?php
					if(!isset($tabDataPenghargaan)){
						echo 'afterSelectionEndPenghargaanPegawai(row, col, row2, col2)';
					}
					elseif($tabDataPenghargaan){
						echo 'afterSelectionEndPenghargaanPegawai(row, col, row2, col2)';
					}
				?>
			},
			afterLoadData: function (row, col, prop, cellProperties) {
				//tabelTindakanAffterLoadData(row, col, prop, cellProperties);
			}
		});
		$htInstancePenghargaanPegawai = $htContentPenghargaanPegawai.handsontable('getInstance');
	}

	// RENDER HANDS ON TABLE
	function tabelRenderPenghargaanPegawai(instance, td, row, col, prop, value, cellProperties) {
		if (cellProperties.type === 'checkbox') {
			Handsontable.CheckboxCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'numeric') {
			Handsontable.NumericCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'date') {
			Handsontable.DateCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'autocomplete') {
			Handsontable.AutocompleteCell.renderer.apply(this, arguments);
			td.title = 'Ketik untuk menampilkan pilihan...';
		} else {
			Handsontable.TextCell.renderer.apply(this, arguments);
		}
		;

		// styling readonly
		if (cellProperties.readOnly === true) {
			td.className = 'readOnly';
		}
		;
		// styling center
		if (cellProperties.align === 'center') {
			td.style.textAlign = 'center';
		}
		;
		// styling center
		if (cellProperties.align === 'right') {
			td.style.textAlign = 'right';
		}
		;

		// styling bg color
		if (cellProperties.backgroundColor) {
			td.style.backgroundColor = cellProperties.backgroundColor;
		}
		;
		var data = instance.getDataAtRow(row);
		if (prop == 'verif') {
			if(data.verif == 'true'){
				var $icon = '<i class="fa fa-lg fa-undo"></i> Unverif';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-danger');
			}
			else{
				var $icon = '<i class="fa fa-lg fa-check-square-o"></i> Verifikasi';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-primary');
			}
		}

		if(prop == 'filePenghargaan'){
			var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
			$(td).empty().append($icon);
			$(td).css({'cursor': 'pointer', 'text-align': 'center'});
			$(td).addClass('btn-warning');
		}

		<?php
			if(!isset($tabDataPenghargaan) OR $tabDataPenghargaan === TRUE){
		?>
				if(prop == 'hapus'){
					var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
					$(td).empty().append($icon);
					$(td).css({'cursor': 'pointer', 'text-align': 'center'});
					$(td).addClass('btn-danger');
				}
		<?php
			}
			else{
		?>
				if(prop == 'hapus'){
					var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
					$(td).empty().append($icon);
					$(td).css({'background-color':'#eeeeee', 'color':'#868686','cursor': 'no-drop', 'text-align': 'center'});
				}
		<?php
			}
		?>

		$(td).on('click', function (e) {
			var selected = instance.getSelected()
						, currentRow = selected[0]
						, currentCol = selected[1]
						, currentProp = instance.colToProp(currentCol)
						, TPENGP_ID = instance.getDataAtRowProp(currentRow, 'id');
						var params = '';
						params+='TPENGP_ID='+TPENGP_ID;
			if(currentProp == 'verif') {
				// $.ajax({
				// 	url: '<?php //echo site_url('sdm/trans_penugasan_pegawai/verifDataPenghargaanPegawai') ?>',
				// 	type: 'post',
				// 	dataType: 'json',
				// 	data: {
				// 		TPENGP_ID : TPENGP_ID,
				// 		kodePegawai: $('#hiddenKodePegawai').val()

				// 	},
				// 	beforeSend: function (jqXHR) {
				// 		showLoadingNotification('Sedang memverifikasi. Mohon tunggu.');
				// 	},
				// 	success: function(response) {
				// 		bootbox.alert(response['msg']);
				// 		if(response['status'] == 1){
				// 			$htInstancePenghargaanPegawai.loadData(response['historyPenghargaanPegawai']);
				// 		}
				// 	},
				// 	error: function (jqXHR) {
				// 	},
				// 	complete: function (jqXHR) {
				// 		hideLoadingNotification();
				// 	}
				// });
				bootbox.alert('Fitur verifikasi belum dapat digunakan, kolom database masih dalam pengembangan (belum tersedia).');
			}
			if(currentProp == 'filePenghargaan') {
				window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFilePenghargaanPegawai'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
			}
			if(currentProp == 'hapus'){
				<?php
					if(!isset($tabDataPenghargaan) OR $tabDataPenghargaan === TRUE){
				?>
						bootbox.confirm("Apakah yakin akan menghapus?", function(result){ 
						    if(result){
						    	$.ajax({
									url: '<?php echo site_url('sdm/trans_penugasan_pegawai/deleteDataPenghargaan') ?>',
									type: 'post',
									dataType: 'json',
									data: {
										idTrans : TPENGP_ID,
										kodePegawai: $('#hiddenKodePegawai').val()
									},
									beforeSend: function (jqXHR) {
										showLoadingNotification('Sedang menghapus. Mohon tunggu.');
									},
									success: function(response) {
										bootbox.alert(response['msg']);
										if(response['status']){
											$htInstancePenghargaanPegawai.loadData(response['dataHistoryPenghargaanPegawai']);
											initFormPenghargaanPegawai();
										}
									},
									error: function (jqXHR) {
									},
									complete: function (jqXHR) {
										hideLoadingNotification();
									}
								});
						    } 
						});
				<?php
					}
				?>
			}
			e.stopImmediatePropagation();
		});

	}

	function afterSelectionEndPenghargaanPegawai(row, col, row2, col2) {
		// STRICT: multiSelect must be turned OFF (set to FALSE)          
		var rowData = $htInstancePenghargaanPegawai.getDataAtRow(row);
		
		var idTrans = rowData.id;
		var penghargaan = rowData.penghargaan;
		var kategori = rowData.kategori;
		var noSK = rowData.noSK;
		var tglSK = rowData.tglSK;
		var keterangan = rowData.keterangan;
		var verif = rowData.verif;

		// var editableRow = rowData.editableRow;

		$('#hiddenIdTransPenghargaanPegawai').val(idTrans);
		$('#noSKPenghargaanPegawai').val(noSK);
		$('#tglSKPenghargaanPegawai').val(tglSK);
		$('#keteranganPenghargaanPegawai').val(keterangan);
		$('#kategoriPenghargaanPegawai').val(kategori);
		let params = {
			kodeKategori: kategori,
			kodeJenis: penghargaan,
		};
		setJenisPenghargaan(params);

		disableForm('frmDataPenghargaanPegawai');
		$('#btnSimpanPenghargaanPegawai').prop('disabled', true);
		$('#btnBatalPenghargaanPegawai').prop('disabled', true);
		$('#btnUbahPenghargaanPegawai').prop('disabled', false);
		//if (editableRow == true) {
		//       $('#btnUbah').prop('disabled', false);
		//} else {
		//       $('#btnUbah').prop('disabled', true);
		//}
	}
	
	function ajaxHistoryPenghargaanPegawai(kodePegawai, callback) {
		$.ajax({
			url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistoryPenghargaanPegawai') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				kodePegawai: kodePegawai
			},
			beforeSend: function (jqXHR) {
				showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
			},
			success: callback,
			error: function (jqXHR) {
			},
			complete: function (jqXHR) {
				hideLoadingNotification();
			}
		});
	}

	function setJenisPenghargaan(params) {
		let $jenisPenghargaanPegawai = $('#jenisPenghargaanPegawai');

		$.ajax({
			url: '<?php echo site_url('sdm/trans_penugasan_pegawai/getJenisPenghargaan'); ?>',
			type: 'post',
			dataType: 'json',
			data: params,
			beforeSend: function() {
				$('#spinnerJenisPenghargaanPegawai').show();
				$jenisPenghargaanPegawai.empty();
			},
			success: function(response) {
				let selectedVal = '';
				if(typeof params.kodeJenis !== 'undefined') {
					selectedVal = params.kodeJenis;
				}

				$jenisPenghargaanPegawai.html(jsonToOptions(response.data, selectedVal, {emptyFirstOption: true}));
			},
			error: function() {
				bootbox.alert('Terjadi kesalahan saat mengambil data jenis pelatihan');
			},
			complete: function() {
				$('#spinnerJenisPenghargaanPegawai').hide();
			}
		});
	}
</script>