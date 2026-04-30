<form id="frmKGB" enctype="multipart/form-data">
	<input type="hidden" id="idTransKGB" name="idTransKGB" value="">
	<table>
		<tr>
			<td class="standartTdWidth">Tgl. Sk</td>
			<td>
				<div id="dateTglSKKGB" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width: 82%;" class="input-small date-masked"  value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tglSkKGB" name="tglSkKGB" data-placement="bottom" required disabled>
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
			<td class="standartTdWidth">
				No SK
			</td>
			<td>
				<input type="text" name="noSkKGB" class="standartInputWidth" id="noSkKGB" disabled>
			</td>
			<td class="standartTdWidth">
				Gaji Pokok
			</td>
			<td>
				<input type="text" id="gapokKGB" name="gapokKGB" class="input-small standartInputWidth currency-masked" required disabled>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">Masa Kerja</td>
			<td>
				<div class="input-append">
			      <input name="tahunMasaKerjaKGB" id="tahunMasaKerjaKGB" class="input-small numeric-masked" type="text" style="width: 20px;" required disabled>
			      <span class="add-on" style="margin-top: 0px; margin-right: 5px;">Tahun</span>

			      <input name="bulanMasaKerjaKGB" id="bulanMasaKerjaKGB" class="input-small numeric-masked" type="text" style="width: 20px;" required disabled>
			      <span class="add-on" style="margin-top: 0px">Bulan</span>
			    </div>
				<!-- <input type="text" id="inputMasaJabatanGolonganPegawai" name="masaJabatanGolonganPegawai" class="input-small numeric-masked" maxlength="3" required disabled> -->
			</td>
			<td class="standartTdWidth">Golongan</td>
			<td>
				<select id="golonganPegawaiKGB" name="golonganPegawaiKGB" class="inputWidthDropDown" required disabled>
					
				</select>
			</td>
			<td class="standartTdWidth">TMT</td>
			<td>
				<div id="dateTmtKGB" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width: 82%;" class="input-small date-masked"  value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tmtKGB" name="tmtKGB" data-placement="bottom" required disabled>
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">File KGB</td>
			<td><input class="standartInputWidth" type="file" name="fileKGB" disabled></td>
			<td class="standartTdWidth">Status Aktif</td>
			<td>
				<label class="inline">
					<input type="radio" id="radStatusAktifYaKGB" name="statusAktifKGB" value="1" checked disabled> Ya
				</label>
				<label class="inline">
					<input type="radio" id="radStatusAktifTidakKGB" name="statusAktifKGB" value="0" disabled> Tidak
				</label>
			</td>
		</tr>
		<tr>
			<td colspan="3"></td>
			<td>
				<div class="btn-group" style="padding-top: 5px;">
					<button type="button" id="btnTambahKGB" class="btn btn-primary">Tambah</button>
					<button type="button" id="btnUbahKGB" class="btn btn-warning" disabled>Ubah</button>
					<button type="button" id="btnSimpanKGB" class="btn btn-success" disabled>Simpan</button>
					<button type="button" id="btnBatalKGB" class="btn btn-danger" disabled>Batal</button>
				</div>
			</td>
		</tr>      
	</table>
</form>

<script type="text/javascript">
	var $htContentKGB = null
			, $htInstanceKGB = null
			;

	$(document).ready(function () {
		$htContentKGB = $('#htContentKGB');
		disableForm('frmKGB');
		// init
		$('.integer-masked', 'form#frmKGB').inputmask('integer');
		initTableKGB();

		$(document).on('click', '#btnTambahKGB', function () {
			var kodePegawai = $('#hiddenKodePegawai').val();
			if(kodePegawai != ''){
				enableForm('frmKGB');
				clearForm('frmKGB');

				$('#btnSimpanKGB').prop('disabled', false);
				$('#btnUbahKGB').prop('disabled', true);
				$('#btnBatalKGB').prop('disabled', false);
			}
			else{
				bootbox.alert("Pilih Pegawai Terlebih Dahulu");
			}
		});

		$(document).on('click', '#btnUbahKGB', function () {
			enableForm('frmKGB');
			
			$('#btnUbahKGB').prop('disabled', true);
			$('#btnTambahKGB, #btnSimpanKGB, #btnBatalKGB').prop('disabled', false);

		});
		
		$(document).on('click', '#btnSimpanKGB', function () {
			if ($('#frmKGB').valid()) {
				
				var link = $('#frmKGB').parent().attr('id');
				var kodePegawai = $('#hiddenKodePegawai').val();
				var form = $('#frmKGB')[0];
				var data = new FormData(form);

				data.append('kodePegawai', kodePegawai);
				data.append('link', link);
				
				$.ajax({
					url: "<?php echo site_url('sdm/trans_penugasan_pegawai/simpanKGB'); ?>",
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
						console.log(response.dataHistoryKGB);
						if(response.status) {
							$htInstanceKGB.loadData(response.dataHistoryKGB);
							initFormKGB();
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

		$(document).on('click', '#btnBatalKGB', function () {
			initFormKGB();
			disableForm('frmKGB');
		});


	});

	initFormKGB = function initFormKGB() {
			var kodePegawai =  $('#hiddenKodePegawai').val();
			disableForm('frmKGB');
			clearForm('frmKGB');
			resetValidationForm('frmKGB');
			$('#btnBatalKGB').prop('disabled', true);
			$('#btnUbahKGB').prop('disabled', true);
			$('#btnSimpanKGB').prop('disabled', true);
			$('#golonganPegawaiKGB').empty();
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/getDropdownOptionGolonganByStatusPegawai') ?>',
				type: 'post',
				dataType: 'json',
				data: {
					status_pegawai_kode : status_pegawai_kode_global,
				},
				beforeSend: function (jqXHR) {
					showLoadingNotification('Sedang memverifikasi. Mohon tunggu.');
				},
				success: function(response) {
					if(response['status']){
						$('#golonganPegawaiKGB').append(response['optGolongan']);
						ajaxHistoryKGB(kodePegawai, function (response) {
							$htInstanceKGB.loadData(response.dataHistoryKGB);
							// console.log('load history perubahan status pegawai');
						});
					}
					else{
						bootbox.alert(response['msg']);
					}
				},
				error: function (jqXHR) {
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
	}

	function initTableKGB() {
		$htContentKGB.handsontable({
			data: [],
			readOnly: true,
			startRows: 1,
			height: 350,
			currentRowClassName: 'currentRow',
			scrollH: 'auto',
			scrollV: 'auto',
			stretchH: 'all',
			//colWidths: [90, 70, 120, 300, 450, 100, 100, 150, 150, 150, 100, 100, 200, 180, 70],
  			colHeaders: true,
			rowHeaders: true,
			multiSelect: false,
			fillHandle: false,
			removeRowPlugin: true,
			enterMoves: {row: 0, col: 1},
			enterBeginsEditing: false,
			dataSchema: {
				id : null,
				
			},
			colHeaders: [
				'<b>CETAK</b>',
				'<b>NO SK</b>',
				'<b>TGL SK</b>',
				'<b>TGL TMT</b>',
				'<b>GAJI POKOK</b>',
				'<b>MASA KERJA</b>',
				'<b>GOLONGAN</b>',
				'<b>STATUS AKTIF</b>',
				'<b>FILE</b>',
				'<b>AKSI</b>'
			],
			columns: [
				{
					data: 'CETAK_PDF',
					type: 'text',
					readOnly: true
				},
				{
					data: 'NO_SK',
					type: 'text',
					readOnly: true
				},
				{
					data: 'TGL_SK',
					type: 'text',
					readOnly: true
				},
				{
					data: 'TGL_TMT',
					type: 'text',
					readOnly: true
				},
				{
					data: 'GAJI_POKOK',
					type: 'text',
					readOnly: true
				},
				{
					data: 'MASA_KERJA',
					type: 'text',
					readOnly: true
				},
				{
					data: 'GOLONGAN_TEXT',
					type: 'text',
					readOnly: true
				},
				{
					data: 'IS_AKTIF',
					type: 'text',
					readOnly: true
				},
				{
					data: 'FILE',
					type: 'text',
					readOnly: true
				},
				{
					data: 'AKSI',
					type: 'text',
					readOnly: true
				}
			],
			cells: function (row, col, prop) {
				this.renderer = tabelRenderKGB;
			},
			beforeKeyDown: function (event) {
				//beforeKeyDown(event);
			},
			afterSelectionEnd: function (row, col, row2, col2) {
				<?php
					if(!isset($tabKGB)){
						echo 'afterSelectionEndKGB(row, col, row2, col2)';
					}
					elseif($tabKGB){
						echo 'afterSelectionEndKGB(row, col, row2, col2)';
					}
				?>
			},
			afterLoadData: function (row, col, prop, cellProperties) {
				
			}
		});
		$htInstanceKGB = $htContentKGB.handsontable('getInstance');
	}

	// RENDER HANDS ON TABLE
	function tabelRenderKGB(instance, td, row, col, prop, value, cellProperties) {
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

		var data = instance.getDataAtRow(row);
		if (data.IS_AKTIF == '1') {
			td.style.backgroundColor = '#0fe09a';
		} 
		else{
			td.style.backgroundColor = '#e3b7eb';
		}

		if(prop == 'IS_AKTIF'){
			if(data.IS_AKTIF == '1'){
				var $icon = 'AKTIF';
				$(td).empty().append($icon);
				$(td).css({'background-color':'rgb(91, 183, 91)', 'color':'#ffffff', 'text-align': 'center'});
			}
			else{
				var $icon = 'TIDAK AKTIF';
				$(td).empty().append($icon);
				$(td).css({'background-color':'rgb(218, 79, 73)', 'color':'#ffffff', 'text-align': 'center'});
			}
		}

		if(prop == 'FILE'){
			var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
			$(td).empty().append($icon);
			$(td).css({'cursor': 'pointer', 'text-align': 'center'});
			$(td).addClass('btn-warning fileKGB');
		}

		if (prop == 'CETAK_PDF') {
			var $icon = '<i class="fa fa-lg fa-print"></i> PDF';
			$(td).empty().append($icon);
			$(td).css('cursor', 'pointer');
			$(td).addClass('btn-warning');
		}

		<?php
			if(!isset($tabKGB) OR $tabKGB === TRUE){
		?>
				if(prop == 'AKSI'){
					if (data.IS_AKTIF == '1') {
						var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Batalkan';
						$(td).empty().append($icon);
						$(td).css({'cursor': 'pointer', 'text-align': 'center'});
						$(td).addClass('btn-danger');
					} 
					else{
						var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Batal';
						$(td).empty().append($icon);
						$(td).css({'background-color':'#eeeeee', 'color':'#868686','cursor': 'no-drop', 'text-align': 'center'});
					}
				}
		<?php
			}
			else{
		?>
				if(prop == 'AKSI'){
					var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Batal';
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
						, transId = instance.getDataAtRowProp(currentRow, 'id')
						, IS_AKTIF = instance.getDataAtRowProp(currentRow, 'IS_AKTIF')
						var params = '';
					    params += 'transId=' + transId;
			if(currentProp == 'FILE'){
				window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileKGB'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
				
			}
			else if(currentProp == 'AKSI') {
				<?php
					if(!isset($tabKGB) OR $tabKGB === TRUE){
				?>
						if(IS_AKTIF == '1'){
							bootbox.dialog("Anda yakin akan menonaktifkan baris yang anda pilih?",[
                                {
                                    "label" : "Lanjutkan",
                                    "class" : "btn-success",
                                    "callback": function(e){
                                        $.ajax({
											url: '<?php echo site_url('sdm/trans_penugasan_pegawai/menonaktifkanKGB') ?>',
											type: 'post',
											dataType: 'json',
											data: {
												transId: transId
											},
											beforeSend: function (jqXHR) {
												showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
											},
											success: function(response) {
												if(response.status){
													initFormKGB();
													$htInstanceKGB.loadData(response.dataHistoryKGB);
												}
												bootbox.alert(response.msg);
											},
											error: function (jqXHR) {
											},
											complete: function (jqXHR) {
												hideLoadingNotification();
											}
										});
                                    }
                                },
                                {
                                    "label" : "Batal",
                                    "class" : "btn-danger",
                                    "callback": function(e){
      
                                    }   
                                }
                            ]);
						}
				<?php
					}
					else{
				?>
						bootbox.alert('Pembatalan memiliki akses terbatas. Akun anda tidak memiliki hak akses.');
				<?php
					}
				?>
			}
			else if (currentProp == 'CETAK_PDF') {
				window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/printPdfKGB'); ?>?' + params, "PrintWindow", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
			}
			e.stopImmediatePropagation();
		});
	}

	function afterSelectionEndKGB(row, col, row2, col2) {
		// STRICT: multiSelect must be turned OFF (set to FALSE)          
		var rowData = $htInstanceKGB.getDataAtRow(row);

		var id = rowData.id;
		var JENIS_PEMBINAAN_KODE = rowData.JENIS_PEMBINAAN_KODE;
		var NO_SK = rowData.NO_SK;
		var TGL_SK = rowData.TGL_SK;
		var TGL_TMT = rowData.TGL_TMT;
		var GAJI_POKOK = rowData.GAJI_POKOK;
		var MASA_KERJA = rowData.MASA_KERJA;
		var GOLONGAN = rowData.GOLONGAN;
		var GOLONGAN_TEXT = rowData.GOLONGAN_TEXT;
		var IS_AKTIF = rowData.IS_AKTIF;

		clearForm('frmKGB');
		$('#idTransKGB').val(id);
		$('#tglSkKGB').val(TGL_SK);
		$('#noSkKGB').val(NO_SK);
		$('#gapokKGB').val(GAJI_POKOK);

		//menghitung tahun bulan MASA_KERJA
		if(MASA_KERJA == ''){
			MASA_KERJA = 0;
		}
		intMasaJabatan = parseInt(MASA_KERJA);
		if(intMasaJabatan >= 12){
			jumlahTahun  = Math.floor(intMasaJabatan / 12);
			jumlahBulan = intMasaJabatan % 12;
		}
		else{
			jumlahTahun = 0;
			jumlahBulan = intMasaJabatan;
		}
		$('#tahunMasaKerjaKGB').val(jumlahTahun);
		$('#bulanMasaKerjaKGB').val(jumlahBulan);
		if (IS_AKTIF == 1) {
			$('#radStatusAktifYaKGB').prop('checked', true);
		} else {
			$('#radStatusAktifTidakKGB').prop('checked', true);
		}
		$('#golonganPegawaiKGB').val(GOLONGAN);
		$('#tmtKGB').val(TGL_TMT);
		$('#radStatusAktifYaKGB').val();
		$('#radStatusAktifTidakKGB').val();

		disableForm('frmKGB');
		$('#btnSimpanKGB').prop('disabled', true);
		$('#btnBatalKGB').prop('disabled', true);
		$('#btnUbahKGB').prop('disabled', false);
		$('#btnTambahKGB').prop('disabled', false);
	}
	
	function ajaxHistoryKGB(kodePegawai, callback) {
		$.ajax({
			url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataKGB') ?>',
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