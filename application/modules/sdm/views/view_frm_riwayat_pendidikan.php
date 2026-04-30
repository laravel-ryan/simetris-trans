<form id="frmRiwayatPendidikan" enctype="multipart/form-data">
	<input type="hidden" id="hiddenIdTransPendidikan" name="idTransPendidikan" value="">
	<table>
		<tr>
			<td class="standartTdWidth">Status Kepegawaian</td>
			<td>
				<input type="radio" name="status_kepegawaian" id="status_kepegawaian1" value="1" checked="checked" /> Pegawai
  				<input type="radio" name="status_kepegawaian" id="status_kepegawaian0" value="0" /> Keluarga
			</td>
			<td class="standartTdWidth">Pendidikan</td>
			<td>
				<?php dropdownRefPendidikan('id="selectRefPendidikan" name="refPendidikan"  style="width:160px;" required', TRUE); ?>
				<input type="hidden" name="hidden_rpe_tingkat" id="hidden_rpe_tingkat" value="">
				<!-- diset lewat js onchange#selectRefPendidikan, untuk identifikasi kolom MST_SEK_NON_UNIV_MSNU_KODE/MST_PERGURUAN_TINGGI_MPTI_KODE --> 
			</td>
			<td class="standartTdWidth">Tgl. Lulus</td>
			<td>
				<div id="dateTglSelesaiPendidikan" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width: 82%;" class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tgl_selesai_pendidikan" name="tgl_selesai_pendidikan" data-placement="bottom" disabled>
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
		</tr>
		<tr>
			<td  class="standartTdWidth">Pilih Keluarga</td>
			<td>
				<select style="width:160px;" name="mst_klg_peg" id="mst_klg_peg" disabled>
					<option value="">...</option>
				</select>
			</td>
			<td class="standartTdWidth">
				Tempat Pendidikan
			</td>
			<td>
				<input type="text" name="text_tempat_pendidikan" class="standartInputWidth" id="text_tempat_pendidikan" disabled>
				<?php showDropDownPerguruanTinggiRiwayatPendidikan('name="select_tempat_pendidikan" id="select_tempat_pendidikan" style="display:none; width:160px;" disabled', TRUE); ?>
			</td>
			<td class="standartTdWidth">File ijazah</td>
			<td><input class="standartInputWidth" type="file" name="file_ijazah" disabled></td>
		</tr>
		<tr>
			<td class="standartTdWidth">Tgl. Mulai</td>
			<td>
				<div id="dateTglMulaiPendidikan" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width: 82%;" class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tgl_mulai_pendidikan" name="tgl_mulai_pendidikan" data-placement="bottom" disabled>
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
			<td class="standartTdWidth">Kategori Pendidikan</td>
			<td>
				<select id="parent_kat_pendidikan" name="parent_kat_pendidikan" style="width: 160px;">
					<option value="">...</option>
				</select>
			</td>
			<td class="standartTdWidth">File Verif</td>
			<td><input class="standartInputWidth" type="file" name="file_verif" disabled></td>
		</tr>
		<tr>
			<td class="standartTdWidth">Tgl. Ijazah</td>
			<td>
				<div id="dateTglIjazah" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width: 82%;" class="input-small date-masked"  value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tgl_ijazah" name="tgl_ijazah" data-placement="bottom" disabled>
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
			<td class="standartTdWidth">Jurusan</td>
			<td>
				<select id="kategori_pendidikan" name="kategori_pendidikan" style="width: 160px;">
					<option value="">...</option>
				</select>
  			</td>
			<td class="standartTdWidth">
				Status Belajar Kepegawaian
			</td>
			<td>
				<select name="status_belajar_riwpen" id="status_belajar_riwpen" style="width:160px;" required="" disabled>
					<option value="1">Ijin Belajar</option>
					<option value="2">Tugas Belajar</option>
					<option value="3" selected> </option>
				</select>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">Status Lulus</td>
			<td>
				<input type="radio" name="status_lulus" id="status_lulus1" value="1"> Lulus
				<input type="radio" name="status_lulus" id="status_lulus0" value="0"> Belum Lulus
			</td>
			<td  class="standartTdWidth">Prodi</td>
			<td>
				 <select name="select_jurusan" id="select_jurusan" style="width:160px;" disabled>
					<option value="">...</option>
				</select>
			</td>
			<td class="standartTdWidth">File Status Belajar</td>
			<td><input class="standartInputWidth" type="file" name="file_status_belajar_riwpen" disabled></td>
		</tr>
		<tr>
			<td class="standartTdWidth">No Ijazah</td>
			<td><input class="standartInputWidth" type="text" name="no_ijazah" id="no_ijazah" disabled></td>
			<td class="standartTdWidth">Diakui RS</td>
			<td>
				<input type="checkbox" id="is_diakui_rs_riwpen" name="is_diakui_rs_riwpen" value="1">
			</td>
			<!-- upload file gelar -->
			<td class="standartTdWidth">File Upload Gelar</td>
			<td><input class="standartInputWidth" type="file" name="file_pendidikan_uploadGelar" disabled></td>
		
		</tr>
		<tr>
			<td colspan="3"></td>
			<td>
				<div class="btn-group" style="padding-top: 5px;">
					<button type="button" id="btnTambahRiwayatPendidikan" class="btn btn-primary">Tambah</button>
					<button type="button" id="btnUbahRiwayatPendidikan" class="btn btn-warning" disabled>Ubah</button>
					<button type="button" id="btnSimpanRiwayatPendidikan" class="btn btn-success" disabled>Simpan</button>
					<button type="button" id="btnBatalRiwayatPendidikan" class="btn btn-danger" disabled>Batal</button>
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
	var $htContentRiwayatPendidikan = null
			, $htInstanceRiwayatPendidikan = null
			;

	$(document).ready(function () {
		$('#select_jurusan').select2();
		//init inputTempatPendidikan
		$("#selectRefPendidikan").on('change', function() {
			tingkat = $(this).find('option:selected').data('tingkat');
			intTingkat = parseInt(tingkat);
			elmInputTemDik = '';
			$('#hidden_rpe_tingkat').val(tingkat);
			if(isNaN(intTingkat)){
				$('#text_tempat_pendidikan').prop('disabled', true);
				$('#select_tempat_pendidikan').prop('disabled', true);
				$('#text_tempat_pendidikan').show();
				$('#select_tempat_pendidikan').hide();
				$('#s2id_select_tempat_pendidikan').hide();
				// $('#select_jurusan').val('');
				// $('#select_jurusan').prop('disabled', true);
			}
			else if(intTingkat < 4){

				if($('#text_tempat_pendidikan').is(':disabled')){
					$('#text_tempat_pendidikan').prop('disabled', false);

				}
				if(!$('#select_tempat_pendidikan').is(':disabled')){
					$('#select_tempat_pendidikan').prop('disabled', true);
				}
				if($('#text_tempat_pendidikan').is(':hidden')){
					$('#text_tempat_pendidikan').show();
				}
				if($('#select_tempat_pendidikan').is(':visible')){
					$('#select_tempat_pendidikan').hide();
					$('#s2id_select_tempat_pendidikan').hide();
				}
				// $('#select_jurusan').val('');
				// $('#select_jurusan').prop('disabled', true);
			}
			else{
				$('#text_tempat_pendidikan').prop('disabled', true);
				$('#select_tempat_pendidikan').prop('disabled', false);
				$('#text_tempat_pendidikan').hide();
				$('#select_tempat_pendidikan').show();
				$('#select_tempat_pendidikan').select2();
				// $('#select_jurusan').val('');
				// $('#select_jurusan').prop('disabled', false);
			}
			initSelectKategoriPendidikan(function (response) {
				if (response.status == "1") {
					$('#parent_kat_pendidikan').append(response.opsiKategoriPendidikan);
				}
			});

		});

		$("#parent_kat_pendidikan").on('change', function() {
			initSelectSubKategoriPendidikan(function (response) {
				if (response.status == "1") {
					$('#kategori_pendidikan').append(response.opsiKategoriPendidikan);
					$("#select_jurusan").select2('val', '');
				}
			});
		});

		$("#kategori_pendidikan").on('change', function() {
			initSelectJurusan(function (response) {
						if (response.status == "1") {
							$('#select_jurusan').append(response.opsiMstProdi);
						}
						$("#select_jurusan").select2('val', '');
			});
		});

		$('input[type=radio][name=status_kepegawaian]').change(function() {
		    if (this.value == '1') {
		        $('#mst_klg_peg').prop('disabled', true);
		        $('#mst_klg_peg').val('');
		        $('#file_verif').prop('disabled', false);
		    }
		    else{
		        $('#mst_klg_peg').prop('disabled', false);
		        $('#file_verif').prop('disabled', true);
		    }
		});

		$htContentRiwayatPendidikan = $('#htContentRiwayatPendidikan');
		disableForm('frmRiwayatPendidikan');
		// init
		$('.integer-masked', 'form#frmRiwayatPendidikan').inputmask('integer');
		initTableRiwayatPendidikan();

		$(document).on('click', '#btnTambahRiwayatPendidikan', function () {
			var kodePegawai = $('#hiddenKodePegawai').val();
			if(kodePegawai != ''){
				enableForm('frmRiwayatPendidikan');
				$('#mst_klg_peg').prop('disabled', true);
				$('#file_verif').prop('disabled', false);
				$('#select_jurusan').prop('disabled', false);
				$('#btnSimpanRiwayatPendidikan, #btnBatalRiwayatPendidikan').prop('disabled', false);
				clearForm('frmRiwayatPendidikan');
				$("#select_jurusan").select2('val', '');
				$('#status_belajar_riwpen').val('3');
				$(':radio[name="status_kepegawaian"]').prop('checked', false);
				$('#status_kepegawaian1').prop('checked', true);
				$('#status_lulus1').prop('checked', true);
				$('#text_tempat_pendidikan').prop('disabled', true);
				$('#select_tempat_pendidikan').prop('disabled', true);
				$('#text_tempat_pendidikan').show();
				$('#s2id_select_tempat_pendidikan').hide();
				// tingkat = $("#selectRefPendidikan").find('option:selected').data('tingkat');
				// intTingkat = parseInt(tingkat);
				// if(isNaN(intTingkat)){
				// 	$('#text_tempat_pendidikan').prop('disabled', true);
				// 	$('#select_tempat_pendidikan').prop('disabled', true);
				// 	$('#text_tempat_pendidikan').show();
				// 	$('#select_tempat_pendidikan').hide();
				// }
				// else if(intTingkat < 4){

				// 	if($('#text_tempat_pendidikan').is(':disabled')){
				// 		$('#text_tempat_pendidikan').prop('disabled', false);

				// 	}
				// 	if(!$('#select_tempat_pendidikan').is(':disabled')){
				// 		$('#select_tempat_pendidikan').prop('disabled', true);
				// 	}
				// 	if($('#text_tempat_pendidikan').is(':hidden')){
				// 		$('#text_tempat_pendidikan').show();
				// 	}
				// 	if($('#select_tempat_pendidikan').is(':visible')){
				// 		$('#select_tempat_pendidikan').hide();
				// 		$('#s2id_select_tempat_pendidikan').hide();
				// 	}
				// }
				// else{
				// 	$('#text_tempat_pendidikan').prop('disabled', true);
				// 	$('#select_tempat_pendidikan').prop('disabled', false);
				// 	$('#text_tempat_pendidikan').hide();
				// 	$('#select_tempat_pendidikan').show();
				// 	$('#select_tempat_pendidikan').select2();
				// }

				$('#btnSimpanRiwayatPendidikan').prop('disabled', false);
				$('#btnUbahRiwayatPendidikan').prop('disabled', true);
				$('#btnBatalRiwayatPendidikan').prop('disabled', false);
			}
			else{
				bootbox.alert("Pilih Pegawai Terlebih Dahulu");
			}
		});

		$(document).on('click', '#btnUbahRiwayatPendidikan', function () {
			enableForm('frmRiwayatPendidikan');
			status_kepegawaian = $('input[type=radio][name=status_kepegawaian]:checked').val();
			if(status_kepegawaian == '1'){
				$('#mst_klg_peg').prop('disabled', true);
			}

			$('#btnUbahRiwayatPendidikan').prop('disabled', true);
			$('#btnSimpanRiwayatPendidikan, #btnBatalRiwayatPendidikan').prop('disabled', false);

		});
		
		$(document).on('click', '#btnSimpanRiwayatPendidikan', function () {
			if ($('#frmRiwayatPendidikan').valid()) {
				
				var link = $('#frmRiwayatPendidikan').parent().attr('id');
				var kodePegawai = $('#hiddenKodePegawai').val();
				var form = $('#frmRiwayatPendidikan')[0];
				var data = new FormData(form);

				data.append('kodePegawai', kodePegawai);
				data.append('link', link);
				
				$.ajax({
					url: "<?php echo site_url('sdm/trans_penugasan_pegawai/simpanRiwayatPendidikan'); ?>",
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
							disableForm('frmRiwayatPendidikan');
							initFormRiwayatPendidikan();
							$htInstanceRiwayatPendidikan.loadData(response.data);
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

		$(document).on('click', '#btnBatalRiwayatPendidikan', function () {
			initFormRiwayatPendidikan();
			disableForm('frmRiwayatPendidikan');
		});

		$('input[type=radio][name=status_lulus]').change(function() {
			if (this.value == 1) {
				$('#status_belajar_riwpen').val('3');
			}
		});

	}); // end of document ready

	function initSelectKategoriPendidikan(callback) {
			$('#parent_kat_pendidikan option:not(:first)').remove();
			$('#kategori_pendidikan option:not(:first)').remove();
			$('#select_jurusan option:not(:first)').remove();
			ref_pendidikan = $('#selectRefPendidikan').val();
			$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/getKategoriPendidikan') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						ref_pendidikan: ref_pendidikan,
					},
					beforeSend: function (xhr) {
						showLoadingNotification('Sedang Inisiasi Kategori Pendidikan.');
					},
					success: callback,
					error: function (xhr) {
						bootbox.alert('Error saat mengambil data kategori pendidikan.');
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
			});
	}

	function initSelectSubKategoriPendidikan(callback) {
			$('#kategori_pendidikan option:not(:first)').remove();
			$('#select_jurusan option:not(:first)').remove();
			ref_pendidikan = $('#selectRefPendidikan').val();
			parent_kat_pendidikan = $('#parent_kat_pendidikan').val();
			$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/getSubKategoriPendidikan') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						ref_pendidikan: ref_pendidikan,
						parent_kat_pendidikan: parent_kat_pendidikan,
					},
					beforeSend: function (xhr) {
						showLoadingNotification('Sedang Inisiasi Kategori Pendidikan.');
					},
					success: callback,
					error: function (xhr) {
						bootbox.alert('Error saat mengambil data kategori pendidikan.');
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
			});
	}

	function initSelectJurusan(callback) {
		$('#select_jurusan option:not(:first)').remove();
		$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/getMstProdi') ?>',
				type: 'post',
				dataType: 'json',
				data: {
					ref_pendidikan: $("#selectRefPendidikan").val(), kategori_pendidikan: $("#kategori_pendidikan").val(), jenisKetenagakerjaan: $("#hiddenJenisKetenagakerjaan").val(), kodePegawai: $('#hiddenKodePegawai').val()
				},
				beforeSend: function (xhr) {
					showLoadingNotification('Sedang Inisiasi Kategori Pendidikan.');
				},
				success: callback,
				error: function (xhr) {
					bootbox.alert('Error saat mengambil data prodi (jurusan).');
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
		});
	}

	initFormRiwayatPendidikan = function initFormRiwayatPendidikan() {
		var kodePegawai = $('#hiddenKodePegawai').val();
		ajaxHistoryRiwayatPendidikan(kodePegawai, function (response) {
			$htInstanceRiwayatPendidikan.loadData(response.data);
		});
		setSelectKeluargaPegawai();
		clearForm('frmRiwayatPendidikan');
		$('#status_belajar_riwpen').val('3');
		disableForm('frmRiwayatPendidikan');
		resetValidationForm('frmRiwayatPendidikan');
		if( !($("#select_tempat_pendidikan").is(":hidden")) ){
			$("#select_tempat_pendidikan").select2('val', '');
		}
		$("#is_diakui_rs_riwpen").prop( "checked", false );
		$("#select_jurusan").select2('val', '');

		$('#btnTambahRiwayatPendidikan').prop('disabled', false);
		$('#btnSimpanRiwayatPendidikan, #btnUbahRiwayatPendidikan, #btnBatalRiwayatPendidikan').prop('disabled', true);
	}

	function setSelectKeluargaPegawai() {
		kodePegawai = $('#hiddenKodePegawai').val();
		if(kodePegawai != ''){
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/setSelectKeluargaPegawai') ?>',
				type: 'post',
				dataType: 'html',
				data: {
					kodePegawai: kodePegawai
				},
				beforeSend: function (jqXHR) {
					showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
				},
				success: function(response) {
					$('#mst_klg_peg option:not(:first)').remove();
					$('#mst_klg_peg').append(response)
				},
				error: function (jqXHR) {
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
		}
	}

	function initTableRiwayatPendidikan() {
		$htContentRiwayatPendidikan.handsontable({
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
				is_pegawai: null,
				is_lulus: null,
				nama: null,
				ref_keluarga_pegawai: null,
				jenjang_pendidikan_text: null,
				jenjang_pendidikan: null,
				tempat_pendidikan: null,
				tempat_pendidikan_view: null,
				hidden_rpe_tingkat:null,
				tgl_mulai: null,
				tgl_selesai: null,
				no_ijazah: null,
				tgl_ijazah: null,
				status_lulus: null,
				mps_kode: null,
				mps_nama: null,
				file_status_belajar_riwpen: null,
				status_ijin_belajar: null,
				status_ijin_belajar_text: null,
				file_pendidikan_uploadGelar: null,
			},
			//colWidths: [5, 15, 8, 8],
			colHeaders: [
				'<b>NAMA</b>',
				'<b>JENJANG PENDIDIKAN</b>',
				'<b>TEMPAT PENDIDIKAN</b>',
				'<b>TGL MULAI</b>',
				'<b>TGL SELESAI</b>',
				'<b>NO IJAZAH</b>',
				'<b>TGL IJAZAH</b>',
				'<b>STATUS LULUS</b>',
				'<b>JURUSAN</b>',
				'<b>IS DIAKUI RS</b>',
				'<b>VERIF</b>',
				'<b>STATUS IJIN BELAJAR</b>',
				'<b>FILE IJAZAH</b>',
				'<b>FILE VERIF</b>',
				'<b>FILE IJIN BELAJAR</b>',
				'<b>FILE GELAR</b>',
				'<b>HAPUS</b>',
			],
			columns: [
				{
					data: 'nama',
					type: 'text',
					readOnly: true
				},
				{
					data: 'jenjang_pendidikan_text',
					type: 'text',
					readOnly: true
				},
				{
					data: 'tempat_pendidikan_view',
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
					data: 'no_ijazah',
					type: 'text',
					readOnly: true
				},
				{
					data: 'tgl_ijazah',
					type: 'text',
					readOnly: true
				},
				{
					data: 'status_lulus',
					type: 'text',
					readOnly: true
				},
				{
					data: 'mps_nama',
					type: 'text',
					readOnly: true
				},
				{
					data: 'is_diakui_rs_riwpen',
					type: 'text',
					readOnly: true
				},
				{
					data: 'verif',
					type: 'text',
					readOnly: true
				},
				{
					data: 'status_ijin_belajar_text',
					type: 'text',
					readOnly: true
				},
				{
					data: 'file_ijazah',
					type: 'text',
					readOnly: true
				},
				{
					data: 'file_verif',
					type: 'text',
					readOnly: true
				},
				{
					data: 'file_status_belajar_riwpen',
					type: 'text',
					readOnly: true
				},
				{
					data: 'file_pendidikan_uploadGelar',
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
				this.renderer = tabelRenderRiwayatPendidikan;
			},
			beforeKeyDown: function (event) {
				//beforeKeyDown(event);
			},
			// afterSelectionEnd: function (row, col, row2, col2) {
			// 	<?php
			// 		if(!isset($tabRiwayatPendidikan)){
			// 			echo 'afterSelectionEndRiwayatPendidikan(row, col, row2, col2)';
			// 		}
			// 		elseif($tabRiwayatPendidikan){
			// 			echo 'afterSelectionEndRiwayatPendidikan(row, col, row2, col2)';
			// 		}
			// 	?>
			// },
			afterLoadData: function (row, col, prop, cellProperties) {
				//tabelTindakanAffterLoadData(row, col, prop, cellProperties);
			}
		});
		$htInstanceRiwayatPendidikan = $htContentRiwayatPendidikan.handsontable('getInstance');
	}

	// RENDER HANDS ON TABLE
	function tabelRenderRiwayatPendidikan(instance, td, row, col, prop, value, cellProperties) {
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

		if(prop == 'is_diakui_rs_riwpen'){
			if(data.is_diakui_rs_riwpen == '1'){
				var $icon = '<i class="fa fa-lg fa-check-square-o"></i>';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-success');
			}
			else{
				var $icon = '<i class="fa fa-lg fa-window-close-o"></i>';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-danger');
			}
		}
		if(prop == 'file_ijazah'){
			var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
			$(td).empty().append($icon);
			$(td).css({'cursor': 'pointer', 'text-align': 'center'});
			$(td).addClass('btn-warning dokIjazah');
		}
		if(prop == 'file_verif'){
			var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
			$(td).empty().append($icon);
			$(td).css({'cursor': 'pointer', 'text-align': 'center'});
			$(td).addClass('btn-warning dokVerif');
		}
		if(prop == 'file_status_belajar_riwpen'){
			var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
			$(td).empty().append($icon);
			$(td).css({'cursor': 'pointer', 'text-align': 'center'});
			$(td).addClass('btn-warning dokVerif');
		}
		if(prop == 'file_pendidikan_uploadGelar'){
			var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
			$(td).empty().append($icon);
			$(td).css({'cursor': 'pointer', 'text-align': 'center'});
			$(td).addClass('btn-warning dokVerif');
		}
		<?php
			if(!isset($tabRiwayatPendidikan) OR $tabRiwayatPendidikan === TRUE){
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

		$(td).on('click', function (e) {
			var selected = instance.getSelected()
						, currentRow = selected[0]
						, currentCol = selected[1]
						, currentProp = instance.colToProp(currentCol)
						, TPENPEG_ID = instance.getDataAtRowProp(currentRow, 'id');
						var params = '';
						params+='TPENPEG_ID='+TPENPEG_ID;
			if(currentProp == 'file_ijazah'){
				window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileIjazah'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
				
			}
			else if(currentProp == 'file_verif'){
				window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileVerifIjazah'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
				
			}
			else if(currentProp == 'file_status_belajar_riwpen'){
				window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileIjinBelajar'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
				
			}
			else if(currentProp == 'file_pendidikan_uploadGelar'){
				window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileUploadGelarPendidikan'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
				
			}
			else if(currentProp == 'verif') {
					$.ajax({
						url: '<?php echo site_url('sdm/trans_penugasan_pegawai/verifDataPendidikanPegawai') ?>',
						type: 'post',
						dataType: 'json',
						data: {
							TPENPEG_ID : TPENPEG_ID,
							kodePegawai: $('#hiddenKodePegawai').val()

						},
						beforeSend: function (jqXHR) {
							showLoadingNotification('Sedang memverifikasi. Mohon tunggu.');
						},
						success: function(response) {
							bootbox.alert(response['msg']);
							if(response['status'] == 1){
								$htInstanceRiwayatPendidikan.loadData(response['historyRiwayatPendidikan']);
							}
						},
						error: function (jqXHR) {
						},
						complete: function (jqXHR) {
							hideLoadingNotification();
						}
					});
			}
			else if(currentProp == 'hapus') {
				<?php
					if(!isset($tabRiwayatPendidikan) OR $tabRiwayatPendidikan === TRUE){
				?>
						bootbox.confirm("Apakah yakin akan menghapus?", function(result){ 
						    if(result){
						    	$.ajax({
									url: '<?php echo site_url('sdm/trans_penugasan_pegawai/deleteDataPendidikanPegawai') ?>',
									type: 'post',
									dataType: 'json',
									data: {
										TPENPEG_ID : TPENPEG_ID,
										kodePegawai: $('#hiddenKodePegawai').val()

									},
									beforeSend: function (jqXHR) {
										showLoadingNotification('Sedang menghapus. Mohon tunggu.');
									},
									success: function(response) {
										bootbox.alert(response['msg']);
										if(response['status']){
											$htInstanceRiwayatPendidikan.loadData(response['historyRiwayatPendidikan']);
											initFormRiwayatPendidikan();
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
			} else {
				afterSelectionEndRiwayatPendidikan(currentRow, currentCol, currentRow, currentCol);
			}
			e.stopImmediatePropagation();
		});
	}

	function afterSelectionEndRiwayatPendidikan(row, col, row2, col2) {
		// STRICT: multiSelect must be turned OFF (set to FALSE)          
		var rowData = $htInstanceRiwayatPendidikan.getDataAtRow(row);
		
		var idTrans = rowData.id;
		var is_pegawai = rowData.is_pegawai;
		var ref_keluarga_pegawai = rowData.ref_keluarga_pegawai;
		var is_lulus = rowData.is_lulus;
		var jenjang_pendidikan = rowData.jenjang_pendidikan;
		var tempat_pendidikan = rowData.tempat_pendidikan;
		var tgl_mulai = rowData.tgl_mulai;
		var tgl_selesai = rowData.tgl_selesai;
		var no_ijazah = rowData.no_ijazah;
		var tgl_ijazah = rowData.tgl_ijazah;
		var hidden_rpe_tingkat = rowData.hidden_rpe_tingkat;
		var jurusan = rowData.mps_kode;
		var parent_kat_pendidikan = rowData.parent_kat_pendidikan;
		var kategori_pendidikan = rowData.kategori_pendidikan;
		var file_status_belajar_riwpen = rowData.file_status_belajar_riwpen;
		var status_ijin_belajar = rowData.status_ijin_belajar;
		var status_ijin_belajar_text = rowData.status_ijin_belajar_text;
		var file_pendidikan_uploadGelar = rowData.file_pendidikan_uploadGelar;
		var is_diakui_rs_riwpen = rowData.is_diakui_rs_riwpen;
		// var editableRow = rowData.editableRow;

		$('#hiddenIdTransPendidikan').val(idTrans);
		$('#hidden_rpe_tingkat').val(hidden_rpe_tingkat);

		$("#status_kepegawaian"+is_pegawai).prop('checked', true);
		$('#selectRefPendidikan').val(jenjang_pendidikan);
		if(ref_keluarga_pegawai !=''){
			$('#mst_klg_peg').val(ref_keluarga_pegawai);
		}

		initSelectKategoriPendidikan(function (parent_response) {
			$('#parent_kat_pendidikan option:not(:first)').remove();
			if (parent_response.status == "1") {
				$('#parent_kat_pendidikan').append(parent_response.opsiKategoriPendidikan);
				$('#parent_kat_pendidikan').val(parent_kat_pendidikan);
				initSelectSubKategoriPendidikan(function (response) {
					if (response.status == "1") {
						$('#kategori_pendidikan').append(response.opsiKategoriPendidikan);
						$('#kategori_pendidikan').val(kategori_pendidikan);

						initSelectJurusan(function (response) {
							$('#select_jurusan option:not(:first)').remove();
							if (response.status == "1") {
								$('#select_jurusan').append(response.opsiMstProdi);
								$("#select_jurusan").select2('val', jurusan);
							}
						});
					}
				});
			}
		});

		if(hidden_rpe_tingkat >= '4'){/*mengecek apakah ini univ atau non univ, perintah pak amir karena tabel non_univ ref nya belum dibuat*/
			$('#select_tempat_pendidikan').show();
			$('#text_tempat_pendidikan').hide();
			$('#text_tempat_pendidikan').val('');
			$('#text_tempat_pendidikan').prop('disabled', true);
			$('#select_tempat_pendidikan').prop('disabled', false);
			$('#select_tempat_pendidikan').select2();
			$('#select_tempat_pendidikan').select2('val',tempat_pendidikan);
		}
		else{
			$('#s2id_select_tempat_pendidikan').hide();
			$('#text_tempat_pendidikan').show();
			$('#text_tempat_pendidikan').prop('disabled', false);
			$('#select_tempat_pendidikan').prop('disabled', true);
			$('#select_tempat_pendidikan').val('');
			$('#text_tempat_pendidikan').val(tempat_pendidikan);
		}
		$('#tgl_mulai_pendidikan').val(tgl_mulai);
		$('#tgl_selesai_pendidikan').val(tgl_selesai);
		$('#status_lulus'+is_lulus).prop('checked', true);
		$('#no_ijazah').val(no_ijazah);
		$('#tgl_ijazah').val(tgl_ijazah);
		$('#status_belajar_riwpen').val(status_ijin_belajar);
		if(is_diakui_rs_riwpen == '1'){
			$( "#is_diakui_rs_riwpen" ).prop( "checked", true );
		}
		else{
			$( "#is_diakui_rs_riwpen" ).prop( "checked", false );
		}

		disableForm('frmRiwayatPendidikan');
		$('#btnSimpanRiwayatPendidikan').prop('disabled', true);
		$('#btnBatalRiwayatPendidikan').prop('disabled', true);
		$('#btnUbahRiwayatPendidikan').prop('disabled', false);
	}
	
	function ajaxHistoryRiwayatPendidikan(kodePegawai, callback) {
		$.ajax({
			url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistoryRiwayatPendidikan') ?>',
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