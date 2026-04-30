<form id="frmStrPegawai" enctype="multipart/form-data">
	<input type="hidden" id="hiddenIdTransStr" name="idTransStr" value="">
	<table>
		<tr>
			<td class="standartTdWidth">Spesialis</td>
			<td><?php dropdownAllJenisDokterSpesialis('id="spesialis" style="width:160px;" name="spesialis" disabled', TRUE); ?></td>
			<td class="standartTdWidth">No. STR</td>
			<td>
				<input class="standartInputWidth" type="text" name="no_sk" id="no_sk" disabled>
			</td>
			<td class="standartTdWidth">File STR</td>
			<td><input type="file" class="standartInputWidth" name="file_str" id="file_str"></td>
		</tr>
		<tr>
			<td class="standartTdWidth">Tgl Awal</td>
			<td>
				<div id="dateTglAwal" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width:82%;" class="input-small input-date" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tgl_awal" name="tgl_awal" data-placement="bottom">
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
			<td class="standartTdWidth">Tgl Akhir</td>
			<td>
				<div id="dateTglAwal" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width:82%;" class="input-small input-date" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tgl_akhir" name="tgl_akhir" data-placement="bottom">
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
			<td class="standartTdWidth">No. Surat Verif</td>
			<td><input class="standartInputWidth" type="text" name="no_surat_verif_str" id="no_surat_verif_str" disabled></td>
		</tr>
		<tr>
			<td class="standartTdWidth">Lembaga Pembuat STR</td>
			<td>
				<input style="width: 160px;" type="text" name="lembaga_pembuat_str" id="lembaga_pembuat_str">
			</td>
			<td class="standartTdWidth">Tgl Ditetapkan SK</td>
			<td>
				<div id="dateTglSk" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width:82%;" class="input-small input-date" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tgl_sk" name="tgl_sk" data-placement="bottom">
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
			<td class="standartTdWidth">File Verif STR</td>
			<td><input type="file" class="standartInputWidth" name="file_verif_str" id="file_verif_str"></td>
		</tr>
		<tr>
			<td colspan="3"></td>
			<td>
				<div class="btn-group" style="padding-top: 5px;">
					<button type="button" id="btnTambahStrPegawai" class="btn btn-primary">Tambah</button>
					<button type="button" id="btnUbahStrPegawai" class="btn btn-warning" disabled>Ubah</button>
					<button type="button" id="btnSimpanStrPegawai" class="btn btn-success" disabled>Simpan</button>
					<button type="button" id="btnBatalStrPegawai" class="btn btn-danger" disabled>Batal</button>
				</div>
			</td>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
		</tr>
	</table>
</form>
<hr>
<div class="row-fluid">
	<div class="span6">
	</div>
	<!--	<div class="span6" style="text-align: right;">
			<p class="badge badge-important" style="font-size: 11px; font-weight: normal; ">Untuk dokter baru mohon setelah menginputkan SIP harap hubungi INSTI untuk bisa dilakukan pelayanan</p>
		</div>-->
</div>

<script type="text/javascript">
	var $htContentStrPegawai = null
			, $htInstanceStrPegawai = null
			;

	$(document).ready(function () {

		$htContentStrPegawai = $('#htContentStrPegawai');
		$lembaga_pembuat_str = $('#lembaga_pembuat_str'),
		disableForm('frmStrPegawai');
		// init
		$('.integer-masked', 'form#frmStrPegawai').inputmask('integer');
		initTableStrPegawai();

		$(document).on('click', '#btnTambahStrPegawai', function () {
			var kodePegawai = $('#hiddenKodePegawai').val();
			if(kodePegawai != ''){

				enableForm('frmStrPegawai');
				$('#lembaga_pembuat_str').select2('enable');
				clearForm('frmStrPegawai');
				$('#btnUbahStrPegawai').prop('disabled', true);
				$('#btnSimpanStrPegawai').prop('disabled', false);
				$('#btnBatalStrPegawai').prop('disabled', false);
			}
			else{
				bootbox.alert("Pilih Pegawai Terlebih Dahulu");
			}
		});

		$(document).on('click', '#btnUbahStrPegawai', function () {
			enableForm('frmStrPegawai');
			$('#lembaga_pembuat_str').select2('enable');
			$('#btnUbahStrPegawai').prop('disabled', true);
			$('#btnSimpanStrPegawai, #btnBatalStrPegawai').prop('disabled', false);

		});
		
		$(document).on('click', '#btnSimpanStrPegawai', function () {
			if ($('#frmStrPegawai').valid()) {
				var kodePegawai = $('#hiddenKodePegawai').val();
				var form = $('#frmStrPegawai')[0];
				var data = new FormData(form);

				var link = $('#frmStrPegawai').parent().attr('id');
				data.append('link', link);
				data.append('kodePegawai', kodePegawai);
				
				$.ajax({
					url: "<?php echo site_url('sdm/trans_penugasan_pegawai/simpanStrPegawai'); ?>",
					type: 'post',
					dataType: 'json',
					enctype: 'multipart/form-data',
					processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
					contentType: false,
					cache: false,
					data: data,
					beforeSend: function () {
						showLoadingNotification("Sedang mengambil data. Mohon tunggu..");
					},
					success: function (response) {
						if(response.status) {
							disableForm('frmStrPegawai');
							initFormStrPegawai();
							$htInstanceStrPegawai.loadData(response.data);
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

		$(document).on('click', '#btnBatalStrPegawai', function () {
			initFormStrPegawai();
			disableForm('frmStrPegawai');
			$lembaga_pembuat_str.select2('enable', false);
		});

		$lembaga_pembuat_str.select2({
			minimumInputLength: 1,
			ajax: {
				url: "<?php echo site_url('sdm/trans_penugasan_pegawai/listLembagaPembuatStr'); ?>",
				type: 'post',
				dataType: 'json',
				data: function (term, page) {
					return {
						q: term,
					};
				},
				results: function (data, page) {

					return {
						results: data
					};
				}
			}
		});

	}); // end of document ready

	initFormStrPegawai = function initFormStrPegawai() {
		var kodePegawai = $('#hiddenKodePegawai').val();
			ajaxHistoryStrPegawai(kodePegawai, function (response) {
				$htInstanceStrPegawai.loadData(response.dataStrPegawai);
			});
		clearForm('frmStrPegawai');
		$lembaga_pembuat_str.select2("val", "");
		$lembaga_pembuat_str.select2("enable", false);
		disableForm('frmStrPegawai');
		resetValidationForm('frmStrPegawai');

		$('#btnTambahStrPegawai').prop('disabled', false);
		$('#btnSimpanStrPegawai, #btnUbahStrPegawai, #btnBatalStrPegawai').prop('disabled', true);
	}

	function initTableStrPegawai() {
		$htContentStrPegawai.handsontable({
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
				lembaga_pembuat_str: null,
				lembaga_pembuat_str_text: null,
				nama: null,
				spesialis: null,
				spesialis_text: null,
				no_sk: null,
				tgl_sk: null,
				tgl_awal : null,
				tgl_akhir : null,
				verif: null,
				file_str: null,
				file_verif_str: null,

			},
			//colWidths: [5, 15, 8, 8],
			colHeaders: [
				'<b>NAMA</b>',
				'<b>SPESIALIS</b>',
				'<b>NOMER STR</b>',
				'<b>LEMBAGA STR</b>',
				'<b>TGL DITETAPKAN SK</b>',
				'<b>TGL MULAI</b>',
				'<b>TGL SELESAI</b>',
				'<b>VERIF</b>',
				'<b>FILE STR</b>',
				'<b>FILE VERIF</b>',
				'<b>HAPUS</b>',
			],
			columns: [
				{
					data: 'nama',
					type: 'text',
					readOnly: true
				},
				{
					data: 'spesialis_text',
					type: 'text',
					readOnly: true
				},
				{
					data: 'no_sk',
					type: 'text',
					readOnly: true
				},
				{
					data: 'lembaga_pembuat_str_text',
					type: 'text',
					readOnly: true
				},
				{
					data: 'tgl_sk',
					type: 'text',
					readOnly: true
				},
				{
					data: 'tgl_awal',
					type: 'text',
					readOnly: true
				},
				{
					data: 'tgl_akhir',
					type: 'text',
					readOnly: true
				},
				{
					data: 'verif',
					type: 'text',
					readOnly: true
				},
				{
					data: 'file_str',
					type: 'text',
					readOnly: true
				},
				{
					data: 'file_verif_str',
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
				this.renderer = tabelRenderStrPegawai;
			},
			beforeKeyDown: function (event) {
				//beforeKeyDown(event);
			},
			afterSelectionEnd: function (row, col, row2, col2) {
				<?php
					if(!isset($tabStrPegawai)){
						echo 'afterSelectionEndStrPegawai(row, col, row2, col2)';
					}
					elseif($tabStrPegawai){
						echo 'afterSelectionEndStrPegawai(row, col, row2, col2)';
					}
				?>
			},
			afterLoadData: function (row, col, prop, cellProperties) {
				//tabelTindakanAffterLoadData(row, col, prop, cellProperties);
			}
		});
		$htInstanceStrPegawai = $htContentStrPegawai.handsontable('getInstance');
	}

	// RENDER HANDS ON TABLE
	function tabelRenderStrPegawai(instance, td, row, col, prop, value, cellProperties) {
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
		if(prop == 'file_str'){
			var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
			$(td).empty().append($icon);
			$(td).css({'cursor': 'pointer', 'text-align': 'center'});
			$(td).addClass('btn-warning dokStr');
		}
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
		if(prop == 'file_verif_str'){
			var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
			$(td).empty().append($icon);
			$(td).css({'cursor': 'pointer', 'text-align': 'center'});
			$(td).addClass('btn-warning dokVerifStr');
		}
		<?php
			if(!isset($tabStrPegawai) OR $tabStrPegawai === TRUE){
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
						, TSTRP_ID = instance.getDataAtRowProp(currentRow, 'id');
						var params = '';
		 				params+='TSTRP_ID='+TSTRP_ID;
			if(currentProp == 'verif') {
				$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/verifStrPegawai') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						TSTRP_ID : TSTRP_ID,
						kodePegawai: $('#hiddenKodePegawai').val()

					},
					beforeSend: function (jqXHR) {
						showLoadingNotification('Sedang memverifikasi. Mohon tunggu.');
					},
					success: function(response) {
						bootbox.alert(response['msg']);
						if(response['status'] == 1){
							$htInstanceStrPegawai.loadData(response['dataStrPegawai']);
						}
					},
					error: function (jqXHR) {
						bootbox.alert('Harap Hubungi Administrator. Terjadi Kesalahan dengan pesan error : '+jqXHR.responseText);
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
			}
			if(currentProp == 'file_str') {
				window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileStr'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
			}
			if(currentProp == 'file_verif_str') {
				window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileVerifStr'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
			}
			if(currentProp == 'hapus') {
				<?php
					if(!isset($tabStrPegawai) OR $tabStrPegawai === TRUE){
				?>
						bootbox.confirm("Apakah yakin akan menghapus?", function(result){ 
						    if(result){
						    	$.ajax({
									url: '<?php echo site_url('sdm/trans_penugasan_pegawai/deleteDataStrPegawai') ?>',
									type: 'post',
									dataType: 'json',
									data: {
										transId : TSTRP_ID,
										kodePegawai: $('#hiddenKodePegawai').val()
									},
									beforeSend: function (jqXHR) {
										showLoadingNotification('Sedang menghapus. Mohon tunggu.');
									},
									success: function(response) {
										bootbox.alert(response['msg']);
										if(response['status']){
											initFormStrPegawai();
											$htInstanceStrPegawai.loadData(response.dataStrPegawai);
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

	function afterSelectionEndStrPegawai(row, col, row2, col2) {
		// STRICT: multiSelect must be turned OFF (set to FALSE)          
		var rowData = $htInstanceStrPegawai.getDataAtRow(row);
		
		var idTrans = rowData.id;
		var spesialis = rowData.spesialis;
		var no_sk = rowData.no_sk;
		var tgl_sk = rowData.tgl_sk;
		var tgl_awal = rowData.tgl_awal;
		var tgl_akhir = rowData.tgl_akhir;
		var tgl_sk = rowData.tgl_sk;
		var lembaga_pembuat_str = rowData.lembaga_pembuat_str;
		var lembaga_pembuat_str_text = rowData.lembaga_pembuat_str_text;
		var no_surat_verif_str = rowData.no_surat_verif_str;
		// if(lembaga_pembuat_str_text == null || lembaga_pembuat_str_text == 'null'){
		// 	lembaga_pembuat_str_text = '';
		// }

		$('#hiddenIdTransStr').val(idTrans);
		$('#spesialis').val(spesialis);
		$('#no_sk').val(no_sk);
		$('#tgl_sk').val(tgl_sk);
		$('#tgl_awal').val(tgl_awal);
		$('#tgl_akhir').val(tgl_akhir);
		$('#tgl_sk').val(tgl_sk);
		$('#no_surat_verif_str').val(no_surat_verif_str);
		if(lembaga_pembuat_str_text == null){
			lembaga_pembuat_str_text = '';
		}

		$lembaga_pembuat_str.select2("data", {id: lembaga_pembuat_str, text: lembaga_pembuat_str_text});
		$lembaga_pembuat_str.select2('enable', false);
		disableForm('frmStrPegawai');
		
		$('#btnSimpanStrPegawai').prop('disabled', true);
		$('#btnBatalStrPegawai').prop('disabled', true);
		$('#btnUbahStrPegawai').prop('disabled', false);
	}
	
	function ajaxHistoryStrPegawai(kodePegawai, callback) {
		$.ajax({
			url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistoryStrPegawai') ?>',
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
</script>