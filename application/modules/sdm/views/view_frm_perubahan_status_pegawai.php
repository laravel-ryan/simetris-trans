<form id="frmStatusPegawai" enctype="multipart/form-data">
	<input type="hidden" id="hiddenIdStatusPegawai" name="hiddenIdStatusPegawai">
	<table>
		<tr>
			<td class="standartTdWidth">No SK</td>
			<td>
				<input type="text" name="noSKStatusPegawai" class="standartInputWidth" id="noSKStatusPegawai" value="" require>
  			</td>

			<td class="standartTdWidth">Status Pegawai</td>
			<td>
				<?php dropdownRefStatusPegawai('id="refStatusPegawai" name="refStatusPegawai" style="width: 160px;" required', TRUE); ?>
			</td>
			<td class="standartTdWidth">Monoloyalitas</td>
			<td>
				<label class="inline">
					<input type="radio" id="monoloyalitasYaStatusPegawai" name="isMonoloyalitasStatusPegawai" value="1" disabled> Ya
				</label>
				<label class="inline">
					<input type="radio" id="monoloyalitasTidakStatusPegawai" name="isMonoloyalitasStatusPegawai" value="0" checked disabled> Tidak
				</label>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">Tanggal SK</td>
			<td>
				<div id="dateTglStatusPegawai" class="input-append date standartInputWidth" style="margin-top: 0px">
					<!-- <input style="width: 82%;" class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tglSkStatusPegawai" name="tglSkStatusPegawai" data-placement="bottom" disabled required> -->
					<input type="text"  id="tglSKPerubahanStatusPegawai" name="tglSKPerubahanStatusPegawai" style="width: 82%;" class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy"data-placement="bottom" disabled required>
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
			<td class="standartTdWidth">NIP</td>
			<td>
				<input type="text" name="NIPStatusPegawai" class="standartInputWidth" id="NIPStatusPegawai" value="" required>
  			</td>
  			<td class="standartTdWidth">Jenis Dokter</td>
			<td>
				<label class="inline">
					<input type="radio" id="jenisDokterOperatorStatusPegawai" name="jenisDokterStatusPegawai" value="1" disabled> Operator
				</label>
				<label class="inline">
					<input type="radio" id="jenisDokterNonOperatorStatusPegawai" name="jenisDokterStatusPegawai" value="2" checked disabled> Non Operator
				</label>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">Tanggal Mulai SK</td>
			<td>
				<div id="dateTglMulaiStatusPegawai" class="input-append date standartInputWidth" style="margin-top: 0px">
					<!-- <input style="width: 82%;" class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tglSkStatusPegawai" name="tglSkStatusPegawai" data-placement="bottom" disabled required> -->
					<input type="text"  id="tglSKMulaiPerubahanStatus" name="tglSKMulaiPerubahanStatus" style="width: 82%;" class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy"data-placement="bottom" disabled required>
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
			<td class="standartTdWidth">Status</td>
			<td>
				<input type="checkbox" id="aktifStatusPegawai" name="aktifStatusPegawai" value="1">
				<label for="vehicle1">Aktif?</label><br>
			</td>
			<td class="standartTdWidth">File Monoloyalitas</td>
			<td><input class="standartInputWidth" type="file" id="fileMonoloyalitasStatusPegawai" name="fileMonoloyalitasStatusPegawai" disabled></td>
		</tr>
		
		<tr>
			<td colspan="3"></td>
			<td>
				<div class="btn-group" style="padding-top: 5px;">
					<button type="button" id="btnTambahStatusPegawai" class="btn btn-primary">Tambah</button>
					<button type="button" id="btnUbahStatusPegawai" class="btn btn-warning" disabled>Ubah</button>
					<button type="button" id="btnSimpanStatusPegawai" class="btn btn-success" disabled>Simpan</button>
					<button type="button" id="btnBatalStatusPegawai" class="btn btn-danger" disabled>Batal</button>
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

<!-- /***************************************************************************
 * status pegawai
 ***************************************************************************/ -->
<script type="text/javascript">
	var $htContentPerubahanStatusPegawai = null
		, $htInstancePerubahanStatusPegawai = null
		;
	var aksi_status_pegawai;

	$(document).ready(function() {
		$('#refStatusPegawai').select2({ width: $('#refStatusPegawai').width() + 5});

		$htContentPerubahanStatusPegawai = $('#htContentPerubahanStatusPegawai');
		disableForm('frmStatusPegawai');
		initTableStatusPegawai();
		// $htInstancePerubahanStatusPegawai = $htContentPerubahanStatusPegawai.handsontable('getInstance');
	
		$(document).on('click', '#btnTambahStatusPegawai', function () {
			aksi_status_pegawai='create';
			$('#aktifStatusPegawai').prop('checked', true);
			$('#refStatusPegawai').select2("val", "");
		
			var kodePegawai = $('#hiddenKodePegawai').val();
			if(kodePegawai != ''){
				$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/isMedis') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						kodePegawai: kodePegawai
					},
					beforeSend: function (jqXHR) {
						showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
					},
					success: function(response) {
						if(response){
							enableForm('frmStatusPegawai');
						}
						else{
							$('#monoloyalitasTidakStatusPegawai').prop('checked', true);
							$('#jenisDokterNonOperatorStatusPegawai').prop('checked', true);
							enableForm('frmStatusPegawai', '#monoloyalitasYaStatusPegawai, #monoloyalitasTidakStatusPegawai, #jenisDokterOperatorStatusPegawai, #jenisDokterNonOperatorStatusPegawai, #fileMonoloyalitasStatusPegawai');
						}
					},
					error: function (jqXHR) {
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
				clearForm('frmStatusPegawai');
				$('#btnUbahStatusPegawai').prop('disabled', true);
				$('#btnSimpanStatusPegawai').prop('disabled', false);
				$('#btnBatalStatusPegawai').prop('disabled', false);
			}
			else{
				bootbox.alert("Pilih Pegawai Terlebih Dahulu");
			}
		});

		$(document).on('click', '#btnUbahStatusPegawai', function () {
			aksi_status_pegawai='edit';
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/isMedis') ?>',
				type: 'post',
				dataType: 'json',
				data: {
					kodePegawai: kodePegawai
				},
				beforeSend: function (jqXHR) {
					showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
				},
				success: function(response) {
					if(response){
						enableForm('frmStatusPegawai');
					}
					else{
						$('#monoloyalitasTidakStatusPegawai').prop('checked', true);
						$('#jenisDokterNonOperatorStatusPegawai').prop('checked', true);
						enableForm('frmStatusPegawai', '#monoloyalitasYaStatusPegawai, #monoloyalitasTidakStatusPegawai, #jenisDokterOperatorStatusPegawai, #jenisDokterNonOperatorStatusPegawai, #fileMonoloyalitasStatusPegawai');
					}
				},
				error: function (jqXHR) {
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
			$('#btnUbahStatusPegawai').prop('disabled', true);
			$('#btnSimpanStatusPegawai, #btnBatalStatusPegawai').prop('disabled', false);
		});

		$(document).on('click', '#btnBatalStatusPegawai', function () {
			initFormStatusPegawai();
			disableForm('frmStatusPegawai');
			// $refStatusPegawai.empty();

		});

		$(document).on('click', '#btnSimpanStatusPegawai', function () {
			if ($('#frmStatusPegawai').valid()) {
				var kodePegawai = $('#hiddenKodePegawai').val();
				var form = $('#frmStatusPegawai')[0];
				var data = new FormData(form);
				data.append('kodePegawai', kodePegawai);
				data.append('aksi_status_pegawai', aksi_status_pegawai);
				
				$.ajax({
					url: "<?php echo site_url('sdm/trans_penugasan_pegawai/simpanPerubahanStatusPegawai'); ?>",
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
							disableForm('frmStatusPegawai');
							initFormStatusPegawai();
							$htInstancePerubahanStatusPegawai.loadData(response.data);
							$('#status_golongan').html(response.status_pegawai+' / '+response.golongan_pegawai);
							$('#nipHandkey').html(response.NIPStatusPegawai+' / '+response.handkeyStatusPegawai);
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


		

		

	});
	// end redy doc status pegawai

	initFormStatusPegawai = function initFormStatusPegawai() {
			var kodePegawai = $('#hiddenKodePegawai').val();
			ajaxHistoryPerubahanStatusPegawai(kodePegawai, function (response) {
				$htInstancePerubahanStatusPegawai.loadData(response.data);
			});
		// $('#refStatusPegawai').select2("enable", false);
		$('#refStatusPegawai').select2("val", "");

		clearForm('frmStatusPegawai');
		resetValidationForm('frmStatusPegawai');
		disableForm('frmStatusPegawai');

		$('#btnTambahStatusPegawai').prop('disabled', false);
		$('#btnUbahStatusPegawai').prop('disabled', true);
		$('#btnSimpanStatusPegawai').prop('disabled', true);
		$('#btnBatalStatusPegawai').prop('disabled', true);
	}
	

	

	function initTableStatusPegawai() {
		// $("#htContentPerubahanStatusPegawai").handsontable({
		$htContentPerubahanStatusPegawai.handsontable({
			data: [],
			readOnly: true,
			startRows: 5,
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
			columnSorting: true,
			dataSchema: {
				idStatusPegawai : null,
				NIPStatusPegawai : null,
				kodeStatusPegawai : null,
				namaStatusPegawai : null,
				noSKStatusPegawai : null,
				tglSKPerubahanStatusPegawai  : null,
				tglSKMulaiPerubahanStatus: null,
				isAktifStatusPegawai : null,
				gantiStatus : null,
				monoloyalitasStatusPegawai : null,
				jenisDokterStatusPegawai : null,
				hapus : null,
			},
			//colWidths: [10, 13, 8, 8, 5, 8],
			colHeaders: [
				'<b>NAMA STATUS</b>',
				'<b>NIP</b>',
				'<b>NO. SK</b>',
				'<b>TGL. SK</b>',
				'<b>TGL. MULAI SK</b>',
				'<b>STATUS SK</b>',
				'<b>MONOLOYALITAS</b>',
				'<b>JENIS DOKTER</b>',
				'<b>FILE MONOLOYALITAS</b>',
				'<b>AKSI</b>',
			],
			columns: [
				{
					data: 'namaStatusPegawai',
					type: 'text',
					readOnly: true
				},
				{
					data: 'NIPStatusPegawai',
					type: 'text',
					readOnly: true
				},
				{
					data: 'noSKStatusPegawai',
					type: 'text',
					readOnly: true
				},
				{
					data: 'tglSKPerubahanStatusPegawai',
					type: 'text',
					readOnly: true
				},
				{
					data: 'tglSKMulaiPerubahanStatus',
					type: 'text',
					readOnly: true
				},
				{
					data: 'isAktifStatusPegawai',
					type: 'text',
					readOnly: true
				},
				{
					data: 'monoloyalitasStatusPegawai',
					type: 'text',
					readOnly: true
				},
				{
					data: 'jenisDokterStatusPegawai',
					type: 'text',
					readOnly: true
				},
				{
					data: 'fileMonoloyalitasStatusPegawai',
					type: 'text',
					readOnly: true
				},
				{
					data: 'hapus',
					type: 'text',
					readOnly: true
				}
			],
			cells: function (row, col, prop) {
				this.renderer = tabelRenderPerubahanStatusPegawai;
			},
			afterSelectionEnd: function (row, col, row2, col2) {
				<?php
					if(!isset($tabPerubahanStatusPegawai)){
						echo 'afterSelectionEndPerubahanStatusPegawai(row, col, row2, col2)';
					}
					elseif($tabPerubahanStatusPegawai){
						echo 'afterSelectionEndPerubahanStatusPegawai(row, col, row2, col2)';
					}
				?>
			}
		});
		$htInstancePerubahanStatusPegawai = $htContentPerubahanStatusPegawai.handsontable('getInstance');
	}



	function tabelRenderPerubahanStatusPegawai(instance, td, row, col, prop, value, cellProperties) {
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

		<?php
			if(!isset($tabPerubahanStatusPegawai)  OR $tabPerubahanStatusPegawai === TRUE){
		?>
				if(prop == 'hapus'){
					var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
					$(td).empty().append($icon);
					$(td).css({'cursor': 'pointer', 'text-align': 'center'});
					$(td).addClass('btn-danger');
				}

				if(prop=='isAktifStatusPegawai'){
					if( value=='1'){
						var $icon = '<span class="label label-success"> Aktif </span>';
						$(td).empty().append($icon);
						// $(td).css({'background-color':'#eeeeee', 'color':'#868686','cursor': 'no-drop', 'text-align': 'center'});
						
					}else{
						// console.log('btn non aktif');
						var $icon = '<span class="label label-important"> Nonaktif </span>';
						$(td).empty().append($icon);

					}
					
				}

				
				if(prop == 'gantiStatus'){
					if( value=='1'){
						var $icon = '<i class="fa fa-lg fa-pencil-square-o"></i> NonAktifkan';
						$(td).empty().append($icon);
						$(td).css({'cursor': 'pointer', 'text-align': 'center'});
						$(td).addClass('btn-danger');
					}else{
						var $icon = '<i class="fa fa-lg fa-pencil-square-o"></i> Aktifkan';
						$(td).empty().append($icon);
						$(td).css({'cursor': 'pointer', 'text-align': 'center'});
						$(td).addClass('btn-danger');
					}
				}
		<?php
			}

			else{
		?>
				if(prop == 'hapus'){
					var $icon = 'span';
					$(td).empty().append($icon);
					$(td).css({'background-color':'#eeeeee', 'color':'#868686','cursor': 'no-drop', 'text-align': 'center'});
				}
		<?php
			}
		?>


				if(prop=='monoloyalitasStatusPegawai'){
					if( value=='1'){
						var $icon = '<span class="label label-success"> Ya </span>';
						$(td).empty().append($icon);
						// $(td).css({'background-color':'#eeeeee', 'color':'#868686','cursor': 'no-drop', 'text-align': 'center'});
						
					}else{
						// console.log('btn non aktif');
						var $icon = '<span class="label label-important"> Tidak </span>';
						$(td).empty().append($icon);

					}
					
				}

				if(prop=='jenisDokterStatusPegawai'){
					console.log(value);
					if( value=='1'){
						var $icon = '<span class="label label-success"> Operator </span>';
						$(td).empty().append($icon);
						// $(td).css({'background-color':'#eeeeee', 'color':'#868686','cursor': 'no-drop', 'text-align': 'center'});
						
					}else if(value=='2'){
						// console.log('btn non aktif');
						var $icon = '<span class="label label-important"> Non Operator </span>';
						$(td).empty().append($icon);

					}
					else{
						var $icon = '<span class="label"> Non Medis </span>';
						$(td).empty().append($icon);
					}
					
				}

				if(prop == 'fileMonoloyalitasStatusPegawai'){
					var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
					$(td).empty().append($icon);
					$(td).css({'cursor': 'pointer', 'text-align': 'center'});
					$(td).addClass('btn-warning fileKGB');
				}


		$(td).on('click', function (e) {
				var selected = instance.getSelected();
				
				if(selected != undefined){
					var currentRow = selected[0]
					, currentCol = selected[1]
					, currentProp = instance.colToProp(currentCol)
					, idStatusPegawai = instance.getDataAtRowProp(currentRow, 'idStatusPegawai')
					, gantiStatus = instance.getDataAtRowProp(currentRow, 'gantiStatus');
					var params = '';
					params+='idStatusPegawai='+idStatusPegawai;


					// console.log('params');
					// console.log(gantiStatus);
					// console.log(idStatusPegawai);
					if(currentProp == 'hapus') {
					<?php
						if(!isset($tabPerubahanStatusPegawai)  OR $tabPerubahanStatusPegawai === TRUE){
							//var_dump($tabSkKetenagakerjaan); die();
					?>
						bootbox.confirm("Apakah yakin akan menghapus?", function(result){ 
							if(result){
								$.ajax({
									url: '<?php echo site_url('sdm/trans_penugasan_pegawai/deletePerubahanStatusPegawai') ?>',
									type: 'post',
									dataType: 'json',
									data: {
										idStatusPegawai : idStatusPegawai,
										kodePegawai: $('#hiddenKodePegawai').val()
									},
									beforeSend: function (jqXHR) {
										showLoadingNotification('Sedang menghapus. Mohon tunggu.');
									},
									success: function(response) {
										bootbox.alert(response['msg']);
										if(response['status']){
											$htInstancePerubahanStatusPegawai.loadData(response['data']);
											initFormStatusPegawai();
											// ajaxHistoryPerubahanStatusPegawai(kodePegawai, function (response) {
											// 	$htInstancePerubahanStatusPegawai.loadData(response.data);
												// console.log('load history perubahan status pegawai after dekete');
											// });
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

					if(currentProp == 'gantiStatus') {
					<?php
						if(!isset($tabPerubahanStatusPegawai)  OR $tabPerubahanStatusPegawai === TRUE){
							//var_dump($tabSkKetenagakerjaan); die();
					?>	
						notifGantiStatus="Apakah yakin akan mengubah data ?";
						if(gantiStatus==1){
							notifGantiStatus="Apakah yakin akan men non aktifkan data ?"
						}
						if(gantiStatus==0){
							notifGantiStatus="Apakah yakin akan men aktifkan data ?"
						}
						bootbox.confirm(notifGantiStatus, function(result){ 
							if(result){
								$.ajax({
									url: '<?php echo site_url('sdm/trans_penugasan_pegawai/ubahStatusPerubahanStatusPegawai') ?>',
									type: 'post',
									dataType: 'json',
									data: {
										gantiStatus : gantiStatus,
										idStatusPegawai : idStatusPegawai,
										kodePegawai: $('#hiddenKodePegawai').val()
									},
									beforeSend: function (jqXHR) {
										showLoadingNotification('Sedang mengubah data. Mohon tunggu.');
									},
									success: function(response) {
										bootbox.alert(response['msg']);
										if(response['status']){
											$htInstancePerubahanStatusPegawai.loadData(response['data']);
											initFormStatusPegawai();
											// ajaxHistoryPerubahanStatusPegawai(kodePegawai, function (response) {
											// 	$htInstancePerubahanStatusPegawai.loadData(response.data);
												// console.log('load history perubahan status pegawai after dekete');
											// });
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
					if(currentProp == 'fileMonoloyalitasStatusPegawai'){
						window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileMonoloyalitasStatusPegawai'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
					}
					
					e.stopImmediatePropagation();
				}
		});
	}

	function afterSelectionEndPerubahanStatusPegawai(row, col, row2, col2) {
		
		// // STRICT: multiSelect must be turned OFF (set to FALSE)
		var idStatusPegawai = $htInstancePerubahanStatusPegawai.getDataAtRowProp(row, 'idStatusPegawai');
		var noSKStatusPegawai = $htInstancePerubahanStatusPegawai.getDataAtRowProp(row, 'noSKStatusPegawai');
		var kodeStatusPegawai = $htInstancePerubahanStatusPegawai.getDataAtRowProp(row, 'kodeStatusPegawai');
		var tglSKPerubahanStatusPegawai = $htInstancePerubahanStatusPegawai.getDataAtRowProp(row, 'tglSKPerubahanStatusPegawai');
		var tglSKMulaiPerubahanStatus = $htInstancePerubahanStatusPegawai.getDataAtRowProp(row, 'tglSKMulaiPerubahanStatus');
		var isAktifStatusPegawai = $htInstancePerubahanStatusPegawai.getDataAtRowProp(row, 'isAktifStatusPegawai');
		var NIPStatusPegawai = $htInstancePerubahanStatusPegawai.getDataAtRowProp(row, 'NIPStatusPegawai');
		var monoloyalitasStatusPegawai = $htInstancePerubahanStatusPegawai.getDataAtRowProp(row, 'monoloyalitasStatusPegawai');
		var jenisDokterStatusPegawai = $htInstancePerubahanStatusPegawai.getDataAtRowProp(row, 'jenisDokterStatusPegawai');

		clearForm('frmStatusPegawai');
		disableForm('frmStatusPegawai');

		$('#hiddenIdStatusPegawai').val(idStatusPegawai);
		$('#noSKStatusPegawai').val(noSKStatusPegawai);
		$('#refStatusPegawai').select2("val", kodeStatusPegawai);

		// document.getElementById("tglSKPerubahanStatusPegawai").value = '19-01-2021';
		$('#tglSKPerubahanStatusPegawai').val(tglSKPerubahanStatusPegawai);
		$('#tglSKMulaiPerubahanStatus').val(tglSKMulaiPerubahanStatus);
		if (isAktifStatusPegawai == 1) {
			$('#aktifStatusPegawai').prop('checked', true);
		} else {
			$('#aktifStatusPegawai').prop('checked', false);
		}
		$('#NIPStatusPegawai').val(NIPStatusPegawai);

		if (monoloyalitasStatusPegawai == 1) {
			$('#monoloyalitasYaStatusPegawai').prop('checked', true);
		} else {
			$('#monoloyalitasTidakStatusPegawai').prop('checked', true);
		}

		if(jenisDokterStatusPegawai == '1'){
			$('#jenisDokterOperatorStatusPegawai').prop('checked', true);
		}else{
			$('#jenisDokterNonOperatorStatusPegawai').prop('checked', true);
		}

		$('#btnSimpanStatusPegawai').prop('disabled', true);
		$('#btnBatalStatusPegawai').prop('disabled', true);
		$('#btnUbahStatusPegawai').prop('disabled', false);

	}


	function ajaxHistoryPerubahanStatusPegawai(kodePegawai, callback) {
		$.ajax({
			url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistoryPerubahanStatusPegawai') ?>',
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