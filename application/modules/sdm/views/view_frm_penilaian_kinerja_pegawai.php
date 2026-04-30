<form id="frmPenilaianKinerjaPegawai" enctype="multipart/form-data">
	<input type="hidden" id="hiddenIdPenilaianKinerjaPegawai" name="idPenilaianKinerjaPegawai" value="">
	<table>
		<tr>
			<td class="standartTdWidth">Jenis Penilaian</td>
			<td>
				<?php dropdownRefJenisPenilaianKinerja('id="jenis_penilaian_kinerja" style="width:160px;" name="jenis_penilaian_kinerja"   disabled required'); ?>		
			</td>
			<td class="standartTdWidth">Interval Penilaian</td>
			<td>
				<select id="interval_waktu_penilaian_kinerja" name="interval_waktu_penilaian_kinerja" style="width:160px;" disabled required>
		    		<option value="">Pilih Interval</option>
		    	</select>
			</td>
			<td class="standartTdWidth">Tahun Interval</td>
			<td>
				<select id="interval_waktu_penilaian_kinerja_tahun" name="interval_waktu_penilaian_kinerja_tahun" style="width:160px;" disabled required>
		    		<?php
		    		$yIntervalPenialaianKinerja = date('Y');
		    		$yIntervalPenialaianKinerjaInt = (int)$yIntervalPenialaianKinerja;
		    		//$yIntervalPenialaianKinerjaLower = $yIntervalPenialaianKinerjaInt - 5;
		    		$yIntervalPenialaianKinerjaLower = 1980;
		    		for ($i=$yIntervalPenialaianKinerjaInt; $i >= $yIntervalPenialaianKinerjaLower; $i--) { 
		    			if($i == $yIntervalPenialaianKinerjaInt){
		    				$selected = 'selected';	
		    			}
		    			echo '<option value="'.$i.'" '.$selected.'>'.$i.'</option>';	
		    		}
		    		?>
		    	</select>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">Nilai</td>
			<td>
				<input class="standartInputWidth" type="text" name="nilai_penilaian_kinerja" id="nilai_penilaian_kinerja">
			</td>
			<td class="standartTdWidth">File Penilaian</td>
			<td>
				<input type="file" class="standartInputWidth" name="file_penilaian_kinerja" id="file_penilaian_kinerja">
			</td>
			<td class="standartTdWidth"></td>
			<td></td>
		</tr>
		<tr>
			<td class="standartTdWidth">Predikat Penilaian</td>
			<td>
				<select name="predikat_penilaian_kinerja" id="predikat_penilaian_kinerja" style="width:160px;">
					<option value="">...</option>
					<option value="1">Sangat Baik</option>
					<option value="2">Baik</option>
					<option value="3">Cukup</option>
					<option value="4">Kurang</option>
					<option value="5">Sangat Kurang</option>
				</select>
			</td>
			<td class="standartTdWidth"></td>
			<td>
			</td>
			<td class="standartTdWidth"></td>
			<td></td>
		</tr>
		<tr>
			<td colspan="3"></td>
			<td>
				<div class="btn-group" style="padding-top: 5px;">
					<button type="button" id="btnTambahPenilaianKinerja" class="btn btn-primary">Tambah</button>
					<button type="button" id="btnUbahPenilaianKinerja" class="btn btn-warning" disabled>Ubah</button>
					<button type="button" id="btnSimpanPenilaianKinerja" class="btn btn-success" disabled>Simpan</button>
					<button type="button" id="btnBatalPenilaianKinerja" class="btn btn-danger" disabled>Batal</button>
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
	var $htContentPenilaianKinerja = null
			, $htInstancePenilaianKinerja = null
			;
	
	const PPK_PNS_TRIWULAN = '<?php echo PPK_PNS_TRIWULAN; ?>';
	const PPK_PNS_TAHUNAN = '<?php echo PPK_PNS_TAHUNAN; ?>';
	const PPK_PNS_KONTRAK_KINERJA = '<?php echo PPK_PNS_KONTRAK_KINERJA; ?>'; 

	$(document).ready(function () {

		$htContentPenilaianKinerja = $('#htContentPenilaianKinerja');
		disableForm('frmPenilaianKinerjaPegawai');
		initTablePenilaianKinerjaPegawai();
		$('#nilai_penilaian_kinerja').inputmask('decimal', {
			digits: 2,
			digitsOptional: true,
			placeholder: '0'
		});

		$('#nilai_penilaian_kinerja').on('keyup', function(e) {
			let $this = $(this);

			if(($this.val() && parseInt($this.val())) > 999) {
				$this.val('');
				bootbox.alert('Nilai penilaian kerja maksimal 999', function() {
					$this.focus();
				});
			}

			e.stopImmediatePropagation();
		});

		$(document).on('click', '#btnTambahPenilaianKinerja', function () {
			var kodePegawai = $('#hiddenKodePegawai').val();
			if(kodePegawai != ''){
				$('#interval_waktu_penilaian_kinerja').empty();
				enableForm('frmPenilaianKinerjaPegawai');
				clearForm('frmPenilaianKinerjaPegawai');
				
				$('#nilai_penilaian_kinerja').prop('disabled', true);
				$('#predikat_penilaian_kinerja').prop('disabled', true);

				$('#btnUbahPenilaianKinerja').prop('disabled', true);
				$('#btnSimpanPenilaianKinerja').prop('disabled', false);
				$('#btnBatalPenilaianKinerja').prop('disabled', false);
			}
			else{
				bootbox.alert("Pilih Pegawai Terlebih Dahulu");
			}
		});

		$(document).on('click', '#btnUbahPenilaianKinerja', function () {
			enableForm('frmPenilaianKinerjaPegawai');
			$('#btnUbahPenilaianKinerja').prop('disabled', true);
			$('#btnSimpanPenilaianKinerja, #btnBatalPenilaianKinerja').prop('disabled', false);

		});
		
		$(document).on('click', '#btnSimpanPenilaianKinerja', function () {
			if ($('#frmPenilaianKinerjaPegawai').valid()) {
				var kodePegawai = $('#hiddenKodePegawai').val();
				var form = $('#frmPenilaianKinerjaPegawai')[0];
				var data = new FormData(form);
				var jenis_waktu = $('#jenis_penilaian_kinerja :selected').data('jenis_waktu');
				var cek_file_penilaian_kinerja = document.getElementById("file_penilaian_kinerja").files.length;
				var idPenilaianKinerjaPegawai = $('#hiddenIdPenilaianKinerjaPegawai').val();
				data.append('jenis_waktu', jenis_waktu);
				data.append('kodePegawai', kodePegawai);

				var pesanError = '';
				if(cek_file_penilaian_kinerja === 0 && idPenilaianKinerjaPegawai == ''){
					if(pesanError != ''){
						pesanError = pesanError+', belum ada file yang diunggah pada kolom input file';
					}
					else{
						pesanError = 'belum ada file yang diunggah pada kolom input file';
					}
				}

				if(pesanError == ''){
					$.ajax({
						url: "<?php echo site_url('sdm/trans_penugasan_pegawai/simpanPenilaianKerjaFromSimrs'); ?>",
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
								disableForm('frmPenilaianKinerjaPegawai');
								initFormPenilaianKinerjaPegawai();
								$htInstancePenilaianKinerja.loadData(response.data);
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
				else{
					bootbox.alert(pesanError);
				}
			}
		});

		$(document).on('click', '#btnBatalPenilaianKinerja', function () {
			initFormPenilaianKinerjaPegawai();
			disableForm('frmPenilaianKinerjaPegawai');
		});

		$('#jenis_penilaian_kinerja').on('change', function() {
			var val = $(this).val();
			if(val != ''){
				getDropdownIntervalWaktuPenilaianKinerja(val);

				if(val == PPK_PNS_TRIWULAN || val == PPK_PNS_TAHUNAN || val == PPK_PNS_KONTRAK_KINERJA){
					$('#nilai_penilaian_kinerja').prop('disabled', true);
					$('#predikat_penilaian_kinerja').prop('disabled', false);
				}
				else{
					$('#nilai_penilaian_kinerja').prop('disabled', false);
					$('#predikat_penilaian_kinerja').prop('disabled', true);
				}
			}
			else{
				$('#nilai_penilaian_kinerja').val('');
				$('#predikat_penilaian_kinerja').val('');
				$('#nilai_penilaian_kinerja').prop('disabled', true);
				$('#predikat_penilaian_kinerja').prop('disabled', true);
				$('#interval_waktu_penilaian_kinerja').empty();
				bootbox.alert('Waktu interval penilaian kerja tidak ditemukan.');
			}
		});

	}); // end of document ready

	initFormPenilaianKinerjaPegawai = function initFormPenilaianKinerjaPegawai() {
			var kodePegawai = $('#hiddenKodePegawai').val();
			ajaxHistoryPenilaianKinerjaPegawai(kodePegawai, function (response) {
				$htInstancePenilaianKinerja.loadData(response.data);
			});
		$('#interval_waktu_penilaian_kinerja').empty();
		clearForm('frmPenilaianKinerjaPegawai');
		disableForm('frmPenilaianKinerjaPegawai');
		resetValidationForm('frmPenilaianKinerjaPegawai');

		$('#btnTambahPenilaianKinerja').prop('disabled', false);
		$('#btnSimpanPenilaianKinerja, #btnUbahPenilaianKinerja, #btnBatalPenilaianKinerja').prop('disabled', true);
	}

	function getDropdownIntervalWaktuPenilaianKinerja($jenis_penilaian_kinerja, $selected) {
		var data = {
			jenisPenilaian: $jenis_penilaian_kinerja
		}
		$.ajax({
			url: "<?php echo site_url('sdm/trans_penugasan_pegawai/getDropdownIntervalWaktuPenilaianKinerja'); ?>",
			type: 'post',
			dataType: 'json',
			data: data,
			beforeSend: function () {
				showLoadingNotification("Sedang mengambil data. Mohon tunggu..");
			},
			success: function (response) {
				$('#interval_waktu_penilaian_kinerja').empty();
				$('#interval_waktu_penilaian_kinerja').append(response.dropdownInterval);
				if($selected != undefined){
					$('#interval_waktu_penilaian_kinerja').val($selected);
				}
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

	function initTablePenilaianKinerjaPegawai() {
		$htContentPenilaianKinerja.handsontable({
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
				idStatusPegawai:null,
				predikat_penilaian_kinerja:null,
				ppk_text:null,
				jenis_penilaian_kinerja_kode:null,
				jenis_penilaian_kinerja_text:null,
				jenis_waktu_penilaian_kinerja:null,
				tgl_mulai:null,
				tgl_selesai:null,
				nilai:null,
				interval_waktu_penilaian_kinerja:null,
				interval_waktu_penilaian_kinerja_tahun:null,
				interval_waktu_penilaian_kinerja_text:null,
			},
			//colWidths: [5, 15, 8, 8],
			colHeaders: [
				'<b>Jenis</b>',
				'<b>Tgl Mulai</b>',
				'<b>Tgl Selesai</b>',
				'<b>Predikat Penilaian Kinerja</b>',
				'<b>Nilai</b>',
				'<b>Interval</b>',
				'<b>File</b>',
				'<b>Hapus</b>',
			],
			columns: [
				{
					data: 'jenis_penilaian_kinerja_text',
					type: 'text',
					readOnly: true
				},
				{
					data: 'tgl_mulai',
					type: 'text',
					readOnly: true
				},
				{
					data: 'tgl_selesai',
					type: 'text',
					readOnly: true
				},
				{
					data: 'ppk_text',
					type: 'text',
					readOnly: true
				},
				{
					data: 'nilai',
					type: 'text',
					readOnly: true
				},
				{
					data: 'interval_waktu_penilaian_kinerja_text',
					type: 'text',
					readOnly: true
				},
				{
					data: 'file_penilaian_kinerja',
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
				this.renderer = tabelRenderPenilaianKinerja;
			},
			beforeKeyDown: function (event) {
				//beforeKeyDown(event);
			},
			afterSelectionEnd: function (row, col, row2, col2) {
				<?php
					if(!isset($tabPenilaianKinerja)){
						echo 'afterSelectionEndPenilaianKinerjaPegawai(row, col, row2, col2)';
					}
					elseif($tabPenilaianKinerja){
						echo 'afterSelectionEndPenilaianKinerjaPegawai(row, col, row2, col2)';
					}
				?>
			},
			afterLoadData: function (row, col, prop, cellProperties) {
				//tabelTindakanAffterLoadData(row, col, prop, cellProperties);
			}
		});
		$htInstancePenilaianKinerja = $htContentPenilaianKinerja.handsontable('getInstance');
	}

	// RENDER HANDS ON TABLE
	function tabelRenderPenilaianKinerja(instance, td, row, col, prop, value, cellProperties) {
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
		if(prop == 'file_penilaian_kinerja'){
			var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat';
			$(td).empty().append($icon);
			$(td).css({'cursor': 'pointer', 'text-align': 'center'});
			$(td).addClass('btn-warning filePenilaianKinerja');
		}
		var data = instance.getDataAtRow(row);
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
						, TPKP_ID = instance.getDataAtRowProp(currentRow, 'id');
						var params = '';
		 				params+='TPKP_ID='+TPKP_ID;
			if(currentProp == 'file_penilaian_kinerja') {
				window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFilePenilaianKinerjaPegawai'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
			}
			if(currentProp == 'hapus') {
				<?php
					if(!isset($tabStrPegawai) OR $tabStrPegawai === TRUE){
				?>
						bootbox.confirm("Apakah yakin akan menghapus?", function(result){ 
						    if(result){
						    	$.ajax({
									url: '<?php echo site_url('sdm/trans_penugasan_pegawai/deleteDataPenilaianKinerja') ?>',
									type: 'post',
									dataType: 'json',
									data: {
										transId : TPKP_ID,
										kodePegawai: $('#hiddenKodePegawai').val()
									},
									beforeSend: function (jqXHR) {
										showLoadingNotification('Sedang menghapus. Mohon tunggu.');
									},
									success: function(response) {
										bootbox.alert(response['msg']);
										if(response['status']){
											initFormPenilaianKinerjaPegawai();
											$htInstancePenilaianKinerja.loadData(response.data);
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

	function afterSelectionEndPenilaianKinerjaPegawai(row, col, row2, col2) {
		// STRICT: multiSelect must be turned OFF (set to FALSE)          
		var rowData = $htInstancePenilaianKinerja.getDataAtRow(row);
		
		var id = rowData.id;
		var predikat_penilaian_kinerja = rowData.predikat_penilaian_kinerja;
		var ppk_text = rowData.ppk_text;
		var jenis_penilaian_kinerja_kode = rowData.jenis_penilaian_kinerja_kode;
		var jenis_penilaian_kinerja_text = rowData.jenis_penilaian_kinerja_text;
		var jenis_waktu_penilaian_kinerja = rowData.jenis_waktu_penilaian_kinerja;
		var tgl_mulai = rowData.tgl_mulai;
		var tgl_selesai = rowData.tgl_selesai;
		var nilai = rowData.nilai;
		var interval_waktu_penilaian_kinerja = rowData.interval_waktu_penilaian_kinerja;
		var interval_waktu_penilaian_kinerja_tahun = rowData.interval_waktu_penilaian_kinerja_tahun;
		var interval_waktu_penilaian_kinerja_text = rowData.interval_waktu_penilaian_kinerja_text;

		$('#hiddenIdPenilaianKinerjaPegawai').val(id);
		$('#jenis_penilaian_kinerja').val(jenis_penilaian_kinerja_kode);

		if(jenis_penilaian_kinerja_kode != ''){
			var selected = interval_waktu_penilaian_kinerja;
			getDropdownIntervalWaktuPenilaianKinerja(jenis_penilaian_kinerja_kode, selected);
		}
		else{
			$('#interval_waktu_penilaian_kinerja').empty();
			bootbox.alert('Waktu interval penilaian kerja tidak ditemukan.');
		}
		$('#interval_waktu_penilaian_kinerja_tahun').val(interval_waktu_penilaian_kinerja_tahun);
		$('#nilai_penilaian_kinerja').val(nilai);
		$('#predikat_penilaian_kinerja').val(predikat_penilaian_kinerja);
		disableForm('frmPenilaianKinerjaPegawai');
		
		$('#btnSimpanPenilaianKinerja').prop('disabled', true);
		$('#btnBatalPenilaianKinerja').prop('disabled', true);
		$('#btnUbahPenilaianKinerja').prop('disabled', false);
	}
	
	function ajaxHistoryPenilaianKinerjaPegawai(kodePegawai, callback) {
		$.ajax({
			url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistoryPenilaianKinerja') ?>',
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
