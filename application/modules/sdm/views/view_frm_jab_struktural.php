<form id="frmJabatanStruktural" enctype="multipart/form-data">
	<input type="hidden" id="hiddenIdTransJabatanStruktural" name="idTransJabatanStruktural" value="">
	<table>
		<tr>
			<td class="standartTdWidth">Jab. Struktural</td>
			<td>
				<?php dropdownJenisJabatanStruktural('id="selectJenisJabatanStruktural" name="jenisJabatanStruktural" style="width:160px;" required', TRUE); ?>
			</td>
			<td  class="standartTdWidth">Pelaksana Tugas</td>
			<td>
				<input type="radio" name="isPltStruktural" value="0" id="inputIsPltStrukturalDefinitif"/><label for="inputIsPltStrukturalDefinitif" style="margin-right: 10px;">Definitif</label>
				<input type="radio" name="isPltStruktural" value="1" id="inputIsPltStrukturalPLT" checked/><label for="inputIsPltStrukturalPLT">PLT</label>
				<input type="radio" name="isPltStruktural" value="2" id="inputIsPltStrukturalPLH" checked/><label for="inputIsPltStrukturalPLH">PLH</label>
			</td>
			<td class="standartTdWidth">Dokumen SK</td>
			<td style="width: 380px;">
				<input class="standartInputWidth" type="file" name="fileDokJabstruk" id="fileDokJabstruk">
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">Satuan Kerja</td>
			<td>
				<?php showDropdownSatkerTree('id="selectSatkerStruktural" name="satkerPenugasan" style="width: 160px;" required') ?>
			</td>
			<td class="standartTdWidth">Tanggal Awal Berlaku</td>
			<td>
				<input style="width: 123px;" class="input-small input-date" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalAwalJabatanStruktural" name="tanggalAwalJabatanStruktural" data-placement="bottom" readonly>
				<!-- <div id="dateTanggalAwalJabatanStruktural" class="input-append date standartInputWidth" style="margin-top: 0px">
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div> -->
			</td>
			<td class="standartTdWidth">Status Aktif</td>
			<td>
				<input type="radio" name="statusAktifJabatanStruktural" value="1" id="inputStatusJabatanStrukturalYa" checked/><label for="inputStatusJabatanStrukturalYa" style="margin-right: 10px;">Ya</label>
				<input type="radio" name="statusAktifJabatanStruktural" value="0" id="inputStatusJabatanStrukturalTidak"/><label for="inputStatusJabatanStrukturalTidak">Tidak</label>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">Tanggal Ditetapkan SK</td>
			<td>
				<div id="dateTanggalDitetapkanJabatanStruktural" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width:82%;" class="input-small input-date" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalDitetapkanJabatanStruktural" name="tanggalDitetapkanJabatanStruktural" data-placement="bottom">
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
			<td class="standartTdWidth">Tanggal Akhir Berlaku</td>
			<td>
				<div id="dateTanggalAkhirJabatanStruktural" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width:82%;" class="input-small input-date" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalAkhirJabatanStruktural" name="tanggalAkhirJabatanStruktural" data-placement="bottom">
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
		</tr>
		<tr>
			<td colspan="3"></td>
			<td>
				<div class="btn-group" style="padding-top: 5px;">
					<button type="button" id="btnTambahJabatanStruktural" class="btn btn-primary">Tambah</button>
					<button type="button" id="btnUbahJabatanStruktural" class="btn btn-warning" disabled>Ubah</button>
					<button type="button" id="btnSimpanJabatanStruktural" class="btn btn-success" disabled>Simpan</button>
					<button type="button" id="btnBatalJabatanStruktural" class="btn btn-danger" disabled>Batal</button>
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
		var $htContentJabatanStruktural = null
			, $htInstanceJabatanStruktural = null
			;
	$(document).ready(function () {
		$htContentJabatanStruktural = $('#htContentJabatanStruktural');
		disableForm('frmJabatanStruktural');
		// init
		$('.integer-masked', 'form#frmJabatanStruktural').inputmask('integer');
		$('#selectJenisJabatanStruktural').select2();
		$('#selectSatkerStruktural').select2();
		initTableJabatanStruktural();

		$(document).on('click', '#btnTambahJabatanStruktural', function () {
			var kodePegawai = $('#hiddenKodePegawai').val();
			if(kodePegawai != ''){
				initFormJabatanStruktural();
				enableForm('frmJabatanStruktural');
				$('#inputTanggalAkhirJabatanStruktural').prop('disabled', true).val(''); // jabatan definitif tidak memasukkan tanggal akhir
				$('#dateTanggalAkhirJabatanStruktural').datetimepicker('disable');

				setTimeout(function () {
					$('#selectJenisJabatanStruktural').select2("open");
				}, 10);

				$('#btnSimpanJabatanStruktural, #btnBatalJabatanStruktural').prop('disabled', false);
				$('#selectJenisJabatanStruktural').select2('open');
			}
			else{
				bootbox.alert("Pilih Pegawai Terlebih Dahulu");
			}
		});

		$(document).on('click', '#btnUbahJabatanStruktural', function () {
			enableForm('frmJabatanStruktural');
			$('#btnSimpanJabatanStruktural, #btnBatalJabatanStruktural').prop('disabled', false);

			// jabatan definitif tidak memasukkan tanggal akhir
			if($('#inputIsPltStrukturalDefinitif').is(':checked')) {
				$('#inputTanggalAkhirJabatanStruktural').prop('disabled', true).val('');
				$('#dateTanggalAkhirJabatanStruktural').datetimepicker('disable');
			} else {
				$('#inputTanggalAkhirJabatanStruktural').prop('disabled', false);
				$('#dateTanggalAkhirJabatanStruktural').datetimepicker('enable');
			}
		});
		
		$(document).on('click', '#btnSimpanJabatanStruktural', function () {
			if ($('#frmJabatanStruktural').valid()) {

				if(!$('#selectJenisJabatanStruktural').select2('val')) {
                    bootbox.alert('Jabatan struktural harus diisi.', function() {
                        $('#selectJenisJabatanStruktural').select2('open');
                    });
                    
                    return false;
                }
                if(!$('#selectSatkerStruktural').select2('val')) {
                    bootbox.alert('Unit instalasi harus diisi.', function() {
                        $('#selectSatkerStruktural').select2('open');
                    });
                    
                    return false;
                }

				$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/jabStrukIsExist'); ?>',
					type: 'post',
					dataType: 'json',
					data: {
						idTransJabatanStruktural : $('#hiddenIdTransJabatanStruktural').val(),
						refJabStruk : $('#selectJenisJabatanStruktural').select2('val'),
						MST_UNIT_MSU_KODE: $('#selectSatkerStruktural').select2('val'),
					},
					beforeSend: function (jqXHR) {
						showLoadingNotification('Cek jabatan fungsional...');
					},
					success: function (response) {
						if (response.isExist == 'true' && response.error == '0') {
							bootbox.dialog('Jabatan Struktural sudah ditempati oleh '+response.nama+' sebagai ('+response.jabatan+'). Apakah akan lanjut menyimpan?',[
			                    {
			                        "label" : "Ya",
			                        "class" : "btn-warning",
			                        "callback": function(e){
			                  			simpanJabStruk();
			                        }
			                    },
			                    {
			                        "label" : "Batal Simpan",
			                        "class" : "btn-primary",
			                        "callback": function(e){
			                            
			                        }   
			                    }
			                ]);
						}
						else if(response.isExist == 'true' && response.error == '1'){
							bootbox.dialog(response.msg+' Apakah Anda akan melanjutkan menyimpan?',[
			                    {
			                        "label" : "Ya",
			                        "class" : "btn-warning",
			                        "callback": function(e){
			                  			simpanJabStruk();
			                        }
			                    },
			                    {
			                        "label" : "Batal Simpan",
			                        "class" : "btn-primary",
			                        "callback": function(e){
			                            
			                        }   
			                    }
			                ]);
						}
						else{
							simpanJabStruk();
						}
					},
					error: function (jqXHR) {
						bootbox.alert('Terjadi kesalahan dengan pesan error : '+jqXHR.responseText);
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});

				function simpanJabStruk() {
					var kodePegawai = $('#hiddenKodePegawai').val();
					var form = $('#frmJabatanStruktural')[0];
					var data = new FormData(form);

					data.append('kodePegawai', kodePegawai);
					
					$.ajax({
						url: "<?php echo site_url('sdm/trans_penugasan_pegawai/simpanJabatanStruktural'); ?>",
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
								disableForm('frmJabatanStruktural');
								initFormJabatanStruktural();
								$htInstanceJabatanStruktural.loadData(response.data);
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
			}
		});

		$(document).on('click', '#btnBatalJabatanStruktural', function () {
			initFormJabatanStruktural();
			disableForm('frmJabatanStruktural');
		});

		$(document).on('change', '[name="isPltStruktural"]', function() {
			let $this = $(this);

			// jabatan definitif tidak memasukkan tanggal akhir
			if($this.val() == '0') {
				$('#inputTanggalAkhirJabatanStruktural').prop('disabled', true).val('');
				$('#dateTanggalAkhirJabatanStruktural').datetimepicker('disable');
			} else {
				$('#inputTanggalAkhirJabatanStruktural').prop('disabled', false);
				$('#dateTanggalAkhirJabatanStruktural').datetimepicker('enable');
			}
		});

		$(document).on('changeDate', '#dateTanggalDitetapkanJabatanStruktural', function() {
			let tanggalDitetapkan = $('#inputTanggalDitetapkanJabatanStruktural').val();
			$('#inputTanggalAwalJabatanStruktural').val(tanggalDitetapkan);
		});


	}); // end of document ready

	initFormJabatanStruktural = function initFormJabatanStruktural() {
		var kodePegawai = $('#hiddenKodePegawai').val();
		ajaxHistoryJabatanStruktural(kodePegawai, function (response) {
			$htInstanceJabatanStruktural.loadData(response.data);
		});
		clearForm('frmJabatanStruktural');
		resetValidationForm('frmJabatanStruktural');
		$('#selectJenisJabatanStruktural').select2('val', '');
		$('#selectSatkerStruktural').select2('val', '');

		$('#inputTanggalDitetapkanJabatanStruktural').val(getServerDate());
		$('#inputTanggalAwalJabatanStruktural').val(getServerDate());
		$('#inputIsPltStrukturalDefinitif').prop('checked', true);
		$('#inputStatusJabatanStrukturalYa').prop('checked', true);

		$('#btnTambahJabatanStruktural').prop('disabled', false);
		$('#btnSimpanJabatanStruktural, #btnUbahJabatanStruktural, #btnBatalJabatanStruktural').prop('disabled', true);
	}

	function initTableJabatanStruktural() {
		$htContentJabatanStruktural.handsontable({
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
				jenisJabatanKode: null,
				jenisJabatanText: null,
				satuanKerjaKode: null,
				satuanKerjaText: null,
				tanggalDitetapkanSk: null,
				tanggalAkhirBerlaku: null,
				statusPltText: null,
				statusPltKode: null,
				fileDokJabstruk: null,
				satusAktif: false,
				deletedRow: false,
				newRow: false,
				editableRow: false
			},
			//colWidths: [5, 15, 8, 8],
			colHeaders: [
				'<b>JENIS JAB.</b>',
				'<b>SATUAN KERJA</b>',
				'<b>TGL. DITETAPKAN SK</b>',
				'<b>BERLAKU SAMPAI DG.</b>',
				'<b>STATUS PLT</b>',
				'<b>STATUS AKTIF</b>',
				'<b>FILE</b>',
				'<b>HAPUS</b>',
			],
			columns: [
				{
					data: 'jenisJabatanText',
					type: 'text',
					readOnly: true
				},
				{
					data: 'satuanKerjaText',
					type: 'text',
					readOnly: true
				},
				{
					data: 'tanggalDitetapkanSk',
					type: 'text',
					readOnly: true
				},
				{
					data: 'tanggalAkhirBerlaku',
					type: 'text',
					readOnly: true
				},
				{
					data: 'statusPltText',
					type: 'text',
					readOnly: true
				},
				{
					data: 'statusAktif',
					type: 'checkbox',
					readOnly: true
				},
				{
					data: 'fileDokJabstruk',
					type: 'checkbox',
					readOnly: true
				},
				{
					data: 'hapus',
					type: 'text',
					readOnly: true
				},
			],
			cells: function (row, col, prop) {
				this.renderer = tabelRenderJabatanStruktural;
			},
			beforeKeyDown: function (event) {
				//beforeKeyDown(event);
			},
			afterChange: function (chg, src) {
				afterChangeJabatanStruktural(chg, src);
			},
			afterSelectionEnd: function (row, col, row2, col2) {
					<?php
						if(!isset($tabJabStruktural)){
							echo 'afterSelectionEndJabatanStruktural(row, col, row2, col2)';
						}
						elseif($tabJabStruktural){
							echo 'afterSelectionEndJabatanStruktural(row, col, row2, col2)';
						}
					?>
			},
			afterLoadData: function (row, col, prop, cellProperties) {
				//tabelTindakanAffterLoadData(row, col, prop, cellProperties);
			}
		});
		$htInstanceJabatanStruktural = $htContentJabatanStruktural.handsontable('getInstance');
	}

	// RENDER HANDS ON TABLE
	function tabelRenderJabatanStruktural(instance, td, row, col, prop, value, cellProperties) {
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
		if(prop == 'fileDokJabstruk'){
			var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
			$(td).empty().append($icon);
			$(td).css({'cursor': 'pointer', 'text-align': 'center'});
			$(td).addClass('btn-warning dokJabstruk');
		}
		<?php
			if(!isset($tabJabStruktural) OR $tabJabStruktural === TRUE){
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
		$('td').on('click', function (e) {
			var selected = instance.getSelected();
			if(selected != undefined){
				var currentRow = selected[0]
						, currentCol = selected[1]
						, selectedProp = instance.colToProp(currentCol)
						, TJSPEG_ID = instance.getDataAtRowProp(currentRow, 'id');
						var params = '';
						params+='TJSPEG_ID='+TJSPEG_ID;
						//console.log('hey');

				if(selectedProp == 'fileDokJabstruk'){
					window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileSkJabstruk'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
				}
				else if(selectedProp == 'hapus'){
					<?php
						if(!isset($tabJabStruktural) OR $tabJabStruktural === TRUE){
					?>
							bootbox.confirm("Apakah yakin akan menghapus?", function(result){ 
							    if(result){
							    	$.ajax({
										url: '<?php echo site_url('sdm/trans_penugasan_pegawai/deleteDataJabatanStruktural') ?>',
										type: 'post',
										dataType: 'json',
										data: {
											idTrans : TJSPEG_ID,
											kodePegawai: $('#hiddenKodePegawai').val()
										},
										beforeSend: function (jqXHR) {
											showLoadingNotification('Sedang menghapus. Mohon tunggu.');
										},
										success: function(response) {
											bootbox.alert(response['msg']);
											if(response['status']){
												$htInstanceJabatanStruktural.loadData(response['data']);
												initFormJabatanStruktural();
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
			}	
			
		});
	}

	function afterChangeJabatanStruktural(chg, src) {
		if (src === 'edit') {
			if (chg) {
				// Fix bad value on checkbox delete/backspace
				$cellmeta = $htInstanceJabatanStruktural.getCellMeta(chg[0][0], $htInstanceJabatanStruktural.propToCol(chg[0][1]));
				if (typeof $cellmeta.checkedTemplate !== 'undefined') {
					if (chg[0][3] == '') {
						$htInstanceJabatanStruktural.setDataAtRowProp(chg[0][0], chg[0][1], $cellmeta.uncheckedTemplate, 'manual');
					}
					;
				}
				;
			}
			;
		}
		;
	}
	function afterSelectionEndJabatanStruktural(row, col, row2, col2) {
		// STRICT: multiSelect must be turned OFF (set to FALSE)          
		var rowData = $htInstanceJabatanStruktural.getDataAtRow(row);
		
		var idTrans = rowData.id;
		var jenisJabatanKode = rowData.jenisJabatanKode;
		var masaJabatan = rowData.masaJabatan;
		var tanggalDitetapkanSk = rowData.tanggalDitetapkanSk;
		var tanggalAkhirBerlaku = rowData.tanggalAkhirBerlaku;
		var satuanKerjaKode = rowData.satuanKerjaKode;
		var statusPltText = rowData.statusPltText;
		var statusPltKode = rowData.statusPltKode;
		var statusAktif = rowData.statusAktif;
		// var editableRow = rowData.editableRow;


		$('#hiddenIdTransJabatanStruktural').val(idTrans);
		$('#selectJenisJabatanStruktural').select2('val', jenisJabatanKode);
		$('#selectSatkerStruktural').select2('val', satuanKerjaKode);
		$('#inputTanggalDitetapkanJabatanStruktural').val(tanggalDitetapkanSk);
		$('#inputTanggalAwalJabatanStruktural').val(tanggalDitetapkanSk);
		$('#inputTanggalAkhirJabatanStruktural').val(tanggalAkhirBerlaku);
		$('#inputMasaJabatanStruktural').val(masaJabatan);

		if (statusPltKode == '0') {
			$('#inputIsPltStrukturalDefinitif').prop('checked', true);
		} else if(statusPltKode == '1'){
			$('#inputIsPltStrukturalPLT').prop('checked', true);
		} else if(statusPltKode == '2'){
			$('#inputIsPltStrukturalPLH').prop('checked', true);
		} else{
			bootbox.alert('Status Pelaksana tidak diketahui, sehingga otomatis memilih Definitif.');
			$('#inputIsPltStrukturalDefinitif').prop('checked', true);
		}

		
		if (statusAktif == 'true') {
			$('#inputStatusJabatanStrukturalYa').prop('checked', true);
		} else {
			$('#inputStatusJabatanStrukturalTidak').prop('checked', true);
		}

		disableForm('frmJabatanStruktural');
		$('#btnSimpanJabatanStruktural').prop('disabled', true);
		$('#btnBatalJabatanStruktural').prop('disabled', true);
		$('#btnUbahJabatanStruktural').prop('disabled', false);
		//if (editableRow == true) {
		//       $('#btnUbah').prop('disabled', false);
		//} else {
		//       $('#btnUbah').prop('disabled', true);
		//}
	}
	
	function ajaxHistoryJabatanStruktural(kodePegawai, callback) {
		$.ajax({
			url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistoryJabatanStruktural') ?>',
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