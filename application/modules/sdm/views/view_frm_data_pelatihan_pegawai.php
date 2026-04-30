<form id="frmPelatihanPegawai" enctype="multipart/form-data">
	<input type="hidden" id="hiddenIdTransPelatihan" name="idTransPelatihan" value="">
	<input type="hidden" id="hiddenConsType" name="hiddenConsType" value="">
	<input type="hidden" id="hiddenIdDet" name="hiddenIdDet" value="">
	<table>
		<tr>
			<td class="standartTdWidth">Tgl. Mulai</td>
			<td>
				<div id="dateTglMulaiPelatihanPegawai" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width: 82%;" class="input-small date-masked"  value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tglAwalPelatihan" name="tglAwalPelatihan" data-placement="bottom" disabled>
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
			<td class="standartTdWidth">Tgl. Selesai</td>
			<td>
				<div id="dateTglAkhirPelatihanPegawai" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width: 82%;" class="input-small date-masked"  value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tglAkhirPelatihan" name="tglAkhirPelatihan" data-placement="bottom" disabled>
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
			<td class="standartTdWidth">
				Jenis Pelatihan
			</td>
			<td>
				<?php dropdownJenisPelatihan('id="jenisPelatihan" style="width:160px;" name="jenisPelatihan" required disabled', FALSE); ?>
				<!-- <select name="jenisPelatihan" id="jenisPelatihan" style="width:160px;" required="" disabled>
					<option value="">...</option>
				</select> -->
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">
				Nama Pelatihan
			</td>
			<td>
				<input type="text" name="namaPelatihan" class="standartInputWidth" id="namaPelatihan" disabled>
			</td>
			<td class="standartTdWidth">
				Penyelenggara
			</td>
			<td>
				<input type="text" name="namaPenyelenggaraPelatihan" class="standartInputWidth" id="namaPenyelenggaraPelatihan" disabled>
			</td>
			<td class="standartTdWidth">Bidang Pelatihan</td>
			<td>
				<select name="bidangPelatihan" id="bidangPelatihan" class="standartInputWidth">
					<option value="">...</option>
				<?php
				foreach ($dataDropdownMstBidangPelatihan as $key => $value) {
					echo '<option value="'.$value['MBP_KODE'].'">'.$value['MBP_NAMA'].'</option>';					
				}
				?>
				</select>
			</td>
			
		</tr>
		<tr>
			<td class="standartTdWidth">Uraian</td>
			<td>
				<textarea name="uraianPelatihan" id="uraianPelatihan" class="standartInputWidth" required disabled></textarea>
			</td>
			<td class="standartTdWidth">
				Lokasi
			</td>
			<td>
				<input type="text" name="lokasiPelatihan" class="standartInputWidth" id="lokasiPelatihan" disabled>
			</td>
			<td class="standartTdWidth">
				Jumlah Jam
			</td>
			<td>
				<input type="number" name="jumlahJamPelatihan" class="standartInputWidth" id="jumlahJamPelatihan" disabled>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">File Sertifikat</td>
			<td><input class="standartInputWidth" type="file" name="fileSertifikatPelatihan" id="fileSertifikatPelatihan" disabled></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
		</tr>
		<tr>
			<td colspan="3"></td>
			<td>
				<div class="btn-group" style="padding-top: 5px;">
					<button type="button" id="btnTambahPelatihanPegawai" class="btn btn-primary">Tambah</button>
					<button type="button" id="btnUbahPelatihanPegawai" class="btn btn-warning" disabled>Ubah</button>
					<button type="button" id="btnSimpanPelatihanPegawai" class="btn btn-success" disabled>Simpan</button>
					<button type="button" id="btnBatalPelatihanPegawai" class="btn btn-danger" disabled>Batal</button>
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

<!-- MODAL CARI PEGAWAI -->
<!-- <div id="mdlKetVerifPelatihan" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="mdlKetVerifPelatihan" aria-hidden="true">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
		<h3 id="mdlKetVerifPelatihan">Keterangan Verif (Jika Ada)</h3>
	</div>
	<div class="modal-body">
			<form id="frmKetVerifPelatihan">
				<input type="hidden" id="hiddenTransIdOnMdlVerifPelatihan" name="hiddenTransIdOnMdlVerifPelatihan">
				<input type="hidden" id="hiddenTransIdDetOnMdlVerifPelatihan" name="hiddenTransIdDetOnMdlVerifPelatihan">
				<input type="hidden" id="hiddenTipeOnMdlVerifPelatihan" name="hiddenTipeOnMdlVerifPelatihan">
				<input type="hidden" id="hiddenVerifOnMdlVerifPelatihan" name="hiddenVerifOnMdlVerifPelatihan">
				<table>
					<tr>
						<td>Keterangan Verif : </td>
						<td><textarea style="width: 100%;" id="ketVerifPelatihan" name="ketVerifPelatihan"></textarea></td>
					</tr>
				</table>
			</form>
	</div>
	<div class="modal-footer">
		<button class="btn btn-danger" id="btnBatalVerifPelatihan" data-dismiss="modal" aria-hidden="true">Batal</button>
		<button class="btn btn-success" id="btnSimpanVerifPelatihan" data-dismiss="modal" aria-hidden="true">Verifikasi</button>
	</div>
</div> -->

<!--BEGIN POP UP SET DEFAULT--------------------------------------- -->
<div id="mdlKetVerifPelatihan" class="modal hide fade" tabindex="-1" aria-labelledby="modalLabelSetDefault" aria-hidden="true" data-backdrop="static">
    <div class="modal-header btn-success">
        <h4 id="modalLabelSetDefault">Keterangan Verif (Jika Ada)</h4>
    </div>
    <div class="modal-body">
    	<form class="form-horizontal" id="frmKetVerifPelatihan">
			<div class="control-group">
				<label class="control-label" for="inputStatusPelatihan">Status</label>
				<div class="controls">
					<select name="inputStatusPelatihanPegawai" id="inputStatusPelatihanPegawai">
						<option value="">--</option>
						<option value="1">Pengembangan Kompetensi</option>
						<option value="2">Bukan Pengembangan Kompetensi</option>
					</select>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="inputEmail">Keterangan Verif</label>
				<div class="controls">
					<input type="hidden" id="hiddenTransIdOnMdlVerifPelatihan" name="hiddenTransIdOnMdlVerifPelatihan">
					<input type="hidden" id="hiddenTransIdDetOnMdlVerifPelatihan" name="hiddenTransIdDetOnMdlVerifPelatihan">
					<input type="hidden" id="hiddenTipeOnMdlVerifPelatihan" name="hiddenTipeOnMdlVerifPelatihan">
					<input type="hidden" id="hiddenVerifOnMdlVerifPelatihan" name="hiddenVerifOnMdlVerifPelatihan">
					<input type="hidden" id="dariSimpanDataPelatihan" name="dariSimpanDataPelatihan" value="">

					<input type="text"  id="ketVerifPelatihan" value="verifikasi" name="ketVerifPelatihan">
				<!-- <input type="text" id="inputEmail" placeholder="Email"> -->
				</div>
			</div>
		</form>
    </div>
    <div class="modal-footer">             
        <a type="button" id="btnSimpanVerifPelatihan" class="btn btn-success">Lanjut Simpan</a>         
        <a type="button" id="btnBatalVerifPelatihan" class="btn" data-dismiss="modal" aria-hidden="true">Batal Simpan</a>    
    </div>
</div>
<!--END POP UP -->

<script type="text/javascript">
// htContentZXCRiwayatPendidikan
// htInstanceZXCRiwayatPendidikan

	var $htContentPelatihanPegawai = null
			, $htInstancePelatihanPegawai = null
			, CONS_PELATIHAN_NON_RS = '<?php echo CONS_PELATIHAN_NON_RS; ?>';
			;


	$(document).ready(function () {

		$htContentPelatihanPegawai = $('#htContentPelatihanPegawai');
		disableForm('frmPelatihanPegawai');
		// init
		$('.integer-masked', 'form#frmPelatihanPegawai').inputmask('integer');
		initTablePelatihanPegawai();

		$(document).on('click', '#btnTambahPelatihanPegawai', function () {
			var kodePegawai = $('#hiddenKodePegawai').val();
			if(kodePegawai != ''){
				enableForm('frmPelatihanPegawai');
				clearForm('frmPelatihanPegawai');

				$('#btnSimpanPelatihanPegawai').prop('disabled', false);
				$('#btnUbahPelatihanPegawai').prop('disabled', true);
				$('#btnBatalPelatihanPegawai').prop('disabled', false);
			}
			else{
				bootbox.alert("Pilih Pegawai Terlebih Dahulu");
			}
		});

		$(document).on('click', '#btnUbahPelatihanPegawai', function () {
			var sumberData = $('#hiddenConsType').val();
			if(sumberData == '<?php echo CONS_PELATIHAN_NON_RS; ?>'){
				enableForm('frmPelatihanPegawai');
				$('#btnUbahPelatihanPegawai').prop('disabled', true);
				$('#btnSimpanPelatihanPegawai, #btnBatalPelatihanPegawai').prop('disabled', false);
			}
			else if(sumberData == '<?php echo CONS_PELATIHAN_SURTUG; ?>'){
				$('#hiddenIdTransPelatihan').prop('disabled', false);
				$('#hiddenConsType').prop('disabled', false);
				$('#hiddenIdDet').prop('disabled', false);
				$('#fileSertifikatPelatihan').prop('disabled', false);
				$('#btnUbahPelatihanPegawai').prop('disabled', true);
				$('#btnSimpanPelatihanPegawai, #btnBatalPelatihanPegawai').prop('disabled', false);
			}
			else{
				// do nothing.. why??? 
			}
		});
		
		$(document).on('click', '#btnSimpanPelatihanPegawai', function () {
			if ($('#frmPelatihanPegawai').valid()) {
				
				$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/isAutoVerifSDMAjax') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						link:'<?php echo $linkDataPelatihan; ?>',
					},
					beforeSend: function (jqXHR) {
						showLoadingNotification('Sedang memverifikasi. Mohon tunggu.');
					},
					success: function(response) {
						var idTransPelatihan = $('#hiddenIdTransPelatihan').val();
						if(response['status'] != true || idTransPelatihan != ''){ 
						//idTransPelatihan != '' artinya update, update pasti ga autoverif
							fSimpanDataPelatihan();
						}
						else{
							$('#mdlKetVerifPelatihan').modal('show');
							$('#dariSimpanDataPelatihan').val('1');
							hideLoadingNotification();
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

		$(document).on('click', '#btnBatalPelatihanPegawai', function () {
			initFormPelatihanPegawai();
			disableForm('frmPelatihanPegawai');
		});

		$('#mdlKetVerifPelatihan').on('hide', function (event) {
			$('#ketVerifPelatihan').val('verifikasi');
			$('#dariSimpanDataPelatihan').val('');
		});

		$(document).on('click', '#btnBatalVerifPelatihan', function () {
			$('#mdlKetVerifPelatihan').modal('hide');
		});

		$(document).on('click', '#btnSimpanVerifPelatihan', function () {

			if($('#dariSimpanDataPelatihan').val() == '1'){
				var inputStatusPelatihanPegawai = $('#inputStatusPelatihanPegawai').val();
				$('#mdlKetVerifPelatihan').modal('hide');
				fSimpanDataPelatihan(inputStatusPelatihanPegawai);
			}
			else{
				var transId = $('#hiddenTransIdOnMdlVerifPelatihan').val();
				var transIdDet = $('#hiddenTransIdDetOnMdlVerifPelatihan').val();
				var tipe = $('#hiddenTipeOnMdlVerifPelatihan').val();
				var verif = $('#hiddenVerifOnMdlVerifPelatihan').val();
				var ketVerifPelatihan = $('#ketVerifPelatihan').val();
				var inputStatusPelatihanPegawai = $('#inputStatusPelatihanPegawai').val();
				$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/verifDataPelatihanPegawai') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						transId : transId,
						transIdDet : transIdDet,
						tipe : tipe,
						verif: verif,
						ketVerifPelatihan : ketVerifPelatihan,
						kodePegawai: $('#hiddenKodePegawai').val(),
						inputStatusPelatihanPegawai:inputStatusPelatihanPegawai
					},
					beforeSend: function (jqXHR) {
						showLoadingNotification('Sedang memverifikasi. Mohon tunggu.');
					},
					success: function(response) {
						bootbox.alert(response['msg']);
						if(response['status'] == true){
							$htInstancePelatihanPegawai.loadData(response['historyPelatihanPegawai']);
							$('#mdlKetVerifPelatihan').modal('hide');
							hideLoadingNotification();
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
	}); // end of document ready

	initFormPelatihanPegawai = function initFormPelatihanPegawai() {
		var kodePegawai = $('#hiddenKodePegawai').val();
			ajaxHistoryPelatihanPegawai(kodePegawai, function (response) {
				$htInstancePelatihanPegawai.loadData(response.data);
			});
		clearForm('frmPelatihanPegawai');
		disableForm('frmPelatihanPegawai');
		resetValidationForm('frmPelatihanPegawai');

		$('#btnTambahPelatihanPegawai').prop('disabled', false);
		$('#btnSimpanPelatihanPegawai, #btnUbahPelatihanPegawai, #btnBatalPelatihanPegawai').prop('disabled', true);
	}

	function fSimpanDataPelatihan(inputStatusPelatihanPegawai) {
		var link = $('#frmPelatihanPegawai').parent().attr('id');
		var kodePegawai = $('#hiddenKodePegawai').val();
		var form = $('#frmPelatihanPegawai')[0];
		var data = new FormData(form);

		if(typeof(inputStatusPelatihanPegawai) !== 'undefined'){
			data.append('inputStatusPelatihanPegawai', inputStatusPelatihanPegawai);
		}

		data.append('kodePegawai', kodePegawai);
		data.append('link', link);
		
		$.ajax({
			url: "<?php echo site_url('sdm/trans_penugasan_pegawai/simpanDataPelatihan'); ?>",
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
					disableForm('frmPelatihanPegawai');
					initFormPelatihanPegawai();
					$htInstancePelatihanPegawai.loadData(response.historyPelatihanPegawai);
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

	function initTablePelatihanPegawai() {
		$htContentPelatihanPegawai.handsontable({
			data: [],
			readOnly: true,
			startRows: 1,
			height: 350,
			currentRowClassName: 'currentRow',
			scrollH: 'auto',
			scrollV: 'auto',
			stretchH: 'all',
			colWidths: [90, 70, 120, 300, 450, 100, 100, 150, 150, 150, 100, 100, 200, 180, 70],
  			colHeaders: true,
			rowHeaders: true,
			multiSelect: false,
			fillHandle: false,
			removeRowPlugin: true,
			enterMoves: {row: 0, col: 1},
			enterBeginsEditing: false,
			dataSchema: {
				id : null,
				idDet : null,
				tglAwalPelatihan : null,
				tglAwalPelatihanSort : null,
				tglAkhirPelatihan : null,
				tglAkhirPelatihanSort : null,
				jenisPelatihan : null,
				textJenisPelatihan : null,
				namaPelatihan : null,
				lokasiPelatihan : null,
				sumberData : null,
				allowEdit : null,
				constType : null,
				uraianPelatihan : null,
				jumlahJamPelatihan : null,
				namaPenyelenggaraPelatihan : null,
				verif : null,
				verifStatus: null,
				ketVerifPelatihan: null,
				statusKompetensiPelatihan: null,
				bidangPelatihan: null,
				textBidangPelatihan: null

			},
			
			colHeaders: [
				'<b>SERTIFIKAT</b>',
				'<b>VERIF</b>',
				'<b>INFO STATUS VERIF</b>',
				'<b>NAMA PELATIHAN</b>',
				'<b>URAIAN PELATIHAN</b>',
				'<b>TANGGAL AWAL</b>',
				'<b>TANGGAL AKHIR</b>',
				'<b>JENIS PELATIHAN</b>',
				'<b>BIDANG PELATIHAN</b>',
				'<b>PENYELENGGARA</b>',
				'<b>LOKASI</b>',
				'<b>JUMLAH JAM</b>',
				'<b>SUMBER DATA</b>',
				'<b>INFO STATUS VERIF</b>',
				'<b>KET VERIF</b>',
				'<b>HAPUS</b>',
			],
			columns: [
				{
					data: 'fileSertifikat',
					type: 'text',
					readOnly: true
				},
				{
					data: 'verif',
					type: 'text',
					readOnly: true
				},
				{
					data: 'verifStatus',
					type: 'text',
					readOnly: true
				},
				{
					data: 'namaPelatihan',
					type: 'text',
					readOnly: true
				},
				{
					data: 'uraianPelatihan',
					type: 'text',
					readOnly: true
				},
				{
					data: 'tglAwalPelatihan',
					type: 'text',
					readOnly: true
				},
				{
					data: 'tglAkhirPelatihan',
					type: 'text',
					readOnly: true
				},
				{
					data: 'textJenisPelatihan',
					type: 'text',
					readOnly: true
				},
				{
					data: 'textBidangPelatihan',
					type: 'text',
					readOnly: true
				},
				{
					data: 'namaPenyelenggaraPelatihan',
					type: 'text',
					readOnly: true
				},
				{
					data: 'lokasiPelatihan',
					type: 'text',
					readOnly: true
				},
				{
					data: 'jumlahJamPelatihan',
					type: 'text',
					readOnly: true
				},
				{
					data: 'sumberData',
					type: 'text',
					readOnly: true
				},
				{
					data: 'statusKompetensiPelatihan',
					type: 'text',
					readOnly: true
				},
				{
					data: 'ketVerifPelatihan',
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
				this.renderer = tabelRenderPelatihanPegawai;
			},
			beforeKeyDown: function (event) {
				//beforeKeyDown(event);
			},
			afterSelectionEnd: function (row, col, row2, col2) {
				<?php
					if(!isset($tabPelatihanPegawai)){
						echo 'afterSelectionEndPelatihanPegawai(row, col, row2, col2)';
					}
					elseif($tabPelatihanPegawai){
						echo 'afterSelectionEndPelatihanPegawai(row, col, row2, col2)';
					}
				?>
			},
			afterLoadData: function (row, col, prop, cellProperties) {
				
			}
		});
		$htInstancePelatihanPegawai = $htContentPelatihanPegawai.handsontable('getInstance');
	}

	// RENDER HANDS ON TABLE
	function tabelRenderPelatihanPegawai(instance, td, row, col, prop, value, cellProperties) {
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
		if (data.allowEdit == '1') {
			td.style.backgroundColor = '#0fe09a';
		} 
		else{
			td.style.backgroundColor = '#e3b7eb';
		}

		if(prop == 'fileSertifikat'){
			var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
			$(td).empty().append($icon);
			$(td).css({'cursor': 'pointer', 'text-align': 'center'});
			$(td).addClass('btn-warning fileSertifikat');
		}

		if(prop == 'statusKompetensiPelatihan'){
			var $icon = '-';
			if(data.statusKompetensiPelatihan == '1'){
				$icon = 'Pengembangan Kompetensi';
			}else if(data.statusKompetensiPelatihan == '2'){
				$icon = 'Bukan Pengembangan Kompetensi';
			}else{
				$icon = '-'
			}
			$(td).empty().append($icon);
		}

		<?php
			if(!isset($tabPelatihanPegawai) OR $tabPelatihanPegawai === TRUE){
		?>
				if(prop == 'hapus' && data.allowEdit == '1'){
					var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
					$(td).empty().append($icon);
					$(td).css({'cursor': 'pointer', 'text-align': 'center'});
					$(td).addClass('btn-danger');
				}
				else if(prop == 'hapus' && data.allowEdit == '0'){
					var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
					$(td).empty().append($icon);
					$(td).css({'background-color':'#eeeeee', 'color':'#868686','cursor': 'no-drop', 'text-align': 'center'});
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
		if (prop == 'verif') {
			if(data.verif == 1 && data.allowEdit == '1'){
				var $icon = '<i class="fa fa-lg fa-undo"></i> Unverif';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-danger');
			}
			else if(data.verif == 0 && data.allowEdit == '1'){
				var $icon = '<i class="fa fa-lg fa-check-square-o"></i> Verifikasi';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-primary');
			}
			else{
				var $icon = '<i class="fa fa-lg fa-file-window-close"></i>';
				$(td).empty().append($icon);
				$(td).css({'background-color':'#eeeeee', 'color':'#868686','cursor': 'no-drop', 'text-align': 'center'});
			}
		}

		if (prop == 'verifStatus') {
			if(data.verifStatus == 1 ){
				var $icon = 'Verifikasi';
				$(td).empty().append($icon);
				$(td).css({'text-align': 'center'});
				$(td).addClass('btn-success');
			}
			else if(data.verifStatus == 0 ){
				var $icon = 'Belum Verifikasi';
				$(td).empty().append($icon);
				$(td).css({'text-align': 'center'});
				$(td).addClass('btn-secondary');
			}
			else{
				var $icon = '<i class="fa fa-lg fa-file-window-close"></i>';
				$(td).empty().append($icon);
				$(td).css({'background-color':'#eeeeee', 'color':'#868686','cursor': 'no-drop', 'text-align': 'center'});
			}
		}


		$(td).on('click', function (e) {
			var selected = instance.getSelected()
						, currentRow = selected[0]
						, currentCol = selected[1]
						, currentProp = instance.colToProp(currentCol)
						, transId = instance.getDataAtRowProp(currentRow, 'id')
						, transIdDet=instance.getDataAtRowProp(currentRow, 'idDet')
						, tipe=instance.getDataAtRowProp(currentRow, 'constType')
						, allowEdit=instance.getDataAtRowProp(currentRow, 'allowEdit')
						, verif=instance.getDataAtRowProp(currentRow, 'verif');
						var params = '';
					    params += 'transId=' + transId;
					    params += '&transIdDet=' + transIdDet;
					    params += '&tipe=' + tipe;
			if(currentProp == 'fileSertifikat'){
				window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFilePelatihan'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
				
			}
			else if(currentProp == 'verif') {
				if(allowEdit == '1'){
					$('#hiddenTransIdOnMdlVerifPelatihan').val(transId);
					$('#hiddenTransIdDetOnMdlVerifPelatihan').val(transIdDet);
					$('#hiddenTipeOnMdlVerifPelatihan').val(tipe);
					$('#hiddenVerifOnMdlVerifPelatihan').val(verif);

					if(verif == '1'){
						bootbox.dialog('Apakah Anda yakin melakukan batal verif?',[
                                {
                                    "label" : "Ya",
                                    "class" : "btn-warning",
                                    "callback": function(e){
                                        $('#btnSimpanVerifPelatihan').click();
                                    }
                                },
                                {
                                    "label" : "Tidak",
                                    "class" : "btn-primary",
                                    "callback": function(e){
                                        
                                    }   
                                }
                            ]);
					}
					else{
						$('#mdlKetVerifPelatihan').modal('show');
					}
				}
			}
			else if(currentProp == 'hapus') {
				<?php
					if(!isset($tabDataPelatihan) OR $tabDataPelatihan === TRUE){
				?>
					if(allowEdit == '1'){
						bootbox.confirm("Apakah yakin akan menghapus?", function(result){ 
						    if(result){
						    	$.ajax({
									url: '<?php echo site_url('sdm/trans_penugasan_pegawai/hapusDataPelatihan') ?>',
									type: 'post',
									dataType: 'json',
									data: {
										transId : transId,
										kodePegawai: $('#hiddenKodePegawai').val(),
										tipe: tipe,
									},
									beforeSend: function (jqXHR) {
										showLoadingNotification('Sedang menghapus. Mohon tunggu.');
									},
									success: function(response) {
										bootbox.alert(response['msg']);
										if(response['status']){
											$htInstancePelatihanPegawai.loadData(response['historyPelatihanPegawai']);
											initFormPelatihanPegawai();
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
					}
				<?php
					}
				?>
			}
			e.stopImmediatePropagation();
		});
	}

	function afterSelectionEndPelatihanPegawai(row, col, row2, col2) {
		// STRICT: multiSelect must be turned OFF (set to FALSE)          
		var rowData = $htInstancePelatihanPegawai.getDataAtRow(row);
		
		var id = rowData.id;
		var idDet = rowData.idDet;
		var tglAwalPelatihan = rowData.tglAwalPelatihan;
		var tglAwalPelatihanSort = rowData.tglAwalPelatihanSort;
		var tglAkhirPelatihan = rowData.tglAkhirPelatihan;
		var tglAkhirPelatihanSort = rowData.tglAkhirPelatihanSort;
		var jenisPelatihan = rowData.jenisPelatihan;
		var textJenisPelatihan = rowData.textJenisPelatihan;
		var namaPelatihan = rowData.namaPelatihan;
		var lokasiPelatihan = rowData.lokasiPelatihan;
		var sumberData = rowData.sumberData;
		var allowEdit = rowData.allowEdit;
		var constType = rowData.constType;
		var uraianPelatihan = rowData.uraianPelatihan;
		var jumlahJamPelatihan = rowData.jumlahJamPelatihan;
		var namaPenyelenggaraPelatihan = rowData.namaPenyelenggaraPelatihan;
		var verif = rowData.verif;
		var bidangPelatihan = rowData.bidangPelatihan;
		// var editableRow = rowData.editableRow;

		if(constType == '<?php echo CONS_PELATIHAN_SURTUG; ?>'){
			clearForm('frmPelatihanPegawai');

			$('#hiddenConsType').val(constType);
			$('#hiddenIdDet').val(idDet);
			$('#hiddenIdTransPelatihan').val(id);
			$('#tglAwalPelatihan').val(tglAwalPelatihan);
			$('#tglAkhirPelatihan').val(tglAkhirPelatihan);
			$('#jenisPelatihan').val(jenisPelatihan);
			$('#namaPelatihan').val(namaPelatihan);
			$('#namaPenyelenggaraPelatihan').val(namaPenyelenggaraPelatihan);
			$('#uraianPelatihan').val(uraianPelatihan);
			$('#lokasiPelatihan').val(lokasiPelatihan);
			$('#jumlahJamPelatihan').val(jumlahJamPelatihan);
			$('#bidangPelatihan').val(bidangPelatihan);

			disableForm('frmPelatihanPegawai');
			$('#btnSimpanPelatihanPegawai').prop('disabled', true);
			$('#btnBatalPelatihanPegawai').prop('disabled', true);
			$('#btnUbahPelatihanPegawai').prop('disabled', false);
			$('#btnTambahPelatihanPegawai').prop('disabled', false);
		}
		else if(constType == '<?php echo CONS_PELATIHAN_NON_RS; ?>'){
			$('#hiddenConsType').val(constType);
			$('#hiddenIdDet').val(idDet);
			$('#hiddenIdTransPelatihan').val(id);
			$('#tglAwalPelatihan').val(tglAwalPelatihan);
			$('#tglAkhirPelatihan').val(tglAkhirPelatihan);
			$('#jenisPelatihan').val(jenisPelatihan);
			$('#namaPelatihan').val(namaPelatihan);
			$('#namaPenyelenggaraPelatihan').val(namaPenyelenggaraPelatihan);
			$('#uraianPelatihan').val(uraianPelatihan);
			$('#lokasiPelatihan').val(lokasiPelatihan);
			$('#jumlahJamPelatihan').val(jumlahJamPelatihan);
			$('#bidangPelatihan').val(bidangPelatihan);

			disableForm('frmPelatihanPegawai');
			$('#btnSimpanPelatihanPegawai').prop('disabled', true);
			$('#btnBatalPelatihanPegawai').prop('disabled', true);
			$('#btnUbahPelatihanPegawai').prop('disabled', false);
			$('#btnTambahPelatihanPegawai').prop('disabled', false);
		}
		else{
			clearForm('frmPelatihanPegawai');
			disableForm('frmPelatihanPegawai');
			$('#btnSimpanPelatihanPegawai').prop('disabled', true);
			$('#btnBatalPelatihanPegawai').prop('disabled', true);
			$('#btnUbahPelatihanPegawai').prop('disabled', true);
			$('#btnTambahPelatihanPegawai').prop('disabled', false);
		}
	}
	
	function ajaxHistoryPelatihanPegawai(kodePegawai, callback) {
		$.ajax({
			url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataPelatihan') ?>',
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