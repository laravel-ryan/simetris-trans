<form id="frmPembinaanPegawai" enctype="multipart/form-data">
	<input type="hidden" id="idTransPembinaanPegawai" name="idTransPembinaanPegawai" value="">
	<table>
		<tr>
			<td class="standartTdWidth">
				Jenis Pembinaan
			</td>
			<td>
				<?php dropdownJenisPembinaanPegawai('id="jenisPembinaanPegawai" style="width:160px;" name="jenisPembinaanPegawai" required disabled', FALSE); ?>
				<!-- <select name="jenisPelatihan" id="jenisPelatihan" style="width:160px;" required="" disabled>
					<option value="">...</option>
				</select> -->
			</td>
			<td class="standartTdWidth">Tgl. Sk</td>
			<td>
				<div id="dateTglSKPembinaanPegawai" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width: 82%;" class="input-small date-masked"  value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tglSkPembinaanPegawai" name="tglSkPembinaanPegawai" data-placement="bottom" required disabled>
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
			<td class="standartTdWidth">
				No SK
			</td>
			<td>
				<input type="text" name="noSKPembinaanPegawai" class="standartInputWidth" id="noSKPembinaanPegawai" disabled>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">
				Jenis Konsekuensi
			</td>
			<td>
				<?php dropdownJenisKonsekuensiPembinaanPegawai('id="jenisKonsekuensiPembinaanPegawai" style="width:160px;" name="jenisKonsekuensiPembinaanPegawai" required disabled', FALSE); ?>
			</td>
			<td class="standartTdWidth">File Pembinaan</td>
			<td><input class="standartInputWidth" type="file" name="filePembinaanPegawai" id="filePembinaanPegawai" disabled></td>
			<td class="standartTdWidth">Pengesah</td>
			<td>
				<span class="standartInputWidth">
					<input type="text" class="input-small" style="width: 160px;" name="pengesahPembinaanPegawai" id="pengesahPembinaanPegawai" disabled>
				</span>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">
				Sub Jenis Konsekuensi
			</td>
			<td>
				<select id="subJenisKonsekuensiPembinaanPegawai" style="width:160px;" name ="subJenisKonsekuensiPembinaanPegawai"  required disabled>
					<option value="">...</option>
				</select>
			</td>
			<td class="standartTdWidth">
				Tgl. Mulai
			</td>
			<td>
				<div id="dateTglMulaiPembinaanPegawai" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width: 82%;" class="input-small date-masked"  value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tglMulaiPembinaanPegawai" name="tglMulaiPembinaanPegawai" data-placement="bottom" disabled>
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
			<td class="standartTdWidth">
				Tgl. Selesai
			</td>
			<td>
				<div id="dateTglAkhirPembinaanPegawai" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width: 82%;" class="input-small date-masked"  value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tglAkhirPembinaanPegawai" name="tglAkhirPembinaanPegawai" data-placement="bottom" disabled>
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">Keterangan</td>
			<td>
				<textarea name="keteranganPembinaanPegawai" id="keteranganPembinaanPegawai" class="standartInputWidth" disabled></textarea>
			</td>
			<td class="standartTdWidth">Masa Pembinaan</td>
			<td>
				<div class="input-append">
			      <input name="jumlahHariPembinaanPegawai" id="jumlahHariPembinaanPegawai" class="input-small numeric-masked" type="text" style="width: 121px;" disabled>
			      <span class="add-on" style="margin-top: 0px; margin-right: 5px;">hari</span>
			    </div>
			</td>
		</tr>

		<tr>
			<td colspan="3"></td>
			<td>
				<div class="btn-group" style="padding-top: 5px;">
					<button type="button" id="btnTambahPembinaanPegawai" class="btn btn-primary">Tambah</button>
					<button type="button" id="btnUbahPembinaanPegawai" class="btn btn-warning" disabled>Ubah</button>
					<button type="button" id="btnSimpanPembinaanPegawai" class="btn btn-success" disabled>Simpan</button>
					<button type="button" id="btnBatalPembinaanPegawai" class="btn btn-danger" disabled>Batal</button>
				</div>
			</td>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
		</tr>
	</table>
</form>
<hr>

<!--BEGIN POP UP--------------------------------------- -->
<div id="mdlKetBatalPembinaanPegawai" class="modal hide fade" tabindex="-1" aria-labelledby="modalLabelSetDefault" aria-hidden="true" data-backdrop="static">
    <div class="modal-header btn-success">
        <h4 id="modalLabelSetDefault">Keterangan Batal (Jika Ada)</h4>
    </div>
    <div class="modal-body">
    	<form class="form-horizontal" id="frmKetBatalPembinaanPegawai">
			<div class="control-group">
				<label class="control-label" for="inputEmail">Keterangan Batal</label>
				<div class="controls">
					<input type="text"  id="ketBatalPembinaanPegawai" value="" name="ketBatalPembinaanPegawai">
				<!-- <input type="text" id="inputEmail" placeholder="Email"> -->
				</div>
			</div>
		</form>
    </div>
    <div class="modal-footer">             
        <a type="button" id="btnSimpanBatalPembinaanPegawai" class="btn btn-success">Lanjut Simpan</a>         
        <a type="button" id="btnBatalBatalPembinaanPegawai" class="btn" data-dismiss="modal" aria-hidden="true">Batal Simpan</a>    
    </div>
</div>

<div id="mdlKetBatalEvaluasiPembinaanPegawai" class="modal hide fade" tabindex="-1" aria-labelledby="modalLabelSetDefault" aria-hidden="true" data-backdrop="static">
    <div class="modal-header btn-success">
        <h4 id="modalLabelSetDefault">Keterangan Batal (Jika Ada)</h4>
    </div>
    <div class="modal-body">
    	<form class="form-horizontal" id="frmKetBatalEvaluasiPembinaanPegawai">
			<div class="control-group">
				<label class="control-label" for="ketBatalEvaluasiPembinaanPegawai">Keterangan Batal</label>
				<div class="controls">
					<input type="hidden" name="transIdEvaluasiPembinaanPegawai" id="transIdEvaluasiPembinaanPegawai">
					<input type="text"  id="ketBatalEvaluasiPembinaanPegawai" value="" name="ketBatalEvaluasiPembinaanPegawai">
				<!-- <input type="text" id="inputEmail" placeholder="Email"> -->
				</div>
			</div>
		</form>
    </div>
    <div class="modal-footer">             
        <a type="button" id="btnSimpanBatalEvaluasiPembinaanPegawai" class="btn btn-success">Lanjut Simpan</a>         
        <a type="button" id="btnBatalBatalEvaluasiPembinaanPegawai" class="btn" data-dismiss="modal" aria-hidden="true">Batal Simpan</a>    
    </div>
</div>

<div id="mdlTambahEvaluasiPegawai" class="modal hide fade" tabindex="-1" aria-labelledby="modalLabelSetDefault" aria-hidden="true" data-backdrop="static">
    <div class="modal-header btn-success">
        <h4 id="modalLabelSetDefault">Tambah Evaluasi<span id="pembinaanTitleEvaluasiPembinaanPegawai"></span></h4>
    </div>
    <div class="modal-body">
    	<form>
    		<input type="hidden" name="transIdPembinaanForTambahEvaluasiPembPeg" id="transIdPembinaanForTambahEvaluasiPembPeg">
    		<input type="hidden" name="isBatalForTambahEvaluasiPembPeg" id="isBatalForTambahEvaluasiPembPeg">
    	</form>
    	<form class="form-horizontal" id="frmTambahEvaluasiPegawai">
			<div class="control-group">
				<label class="control-label" for="tglEvaluasiPembinaanPegawai">Tgl Evaluasi</label>
				<div class="controls">
					<div id="dateTglEvaluasiPembinaanPegawai" class="input-append date standartInputWidth" style="margin-top: 0px">
						<input style="width: 120%;" class="input-small date-masked"  value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tglEvaluasiPembinaanPegawai" name="tglEvaluasiPembinaanPegawai" data-placement="bottom" required>
						<span class="add-on" style="margin-top: 0px">
							<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
						</span>
					</div>
				</div>
				<div class="control-group">
					<label class="control-label" for="evaluasiKe">Evaluasi Ke-</label>
					<div class="controls">
						<input type="number"  id="urutanEvaluasiPembinaanPegawai" value="" name="urutanEvaluasiPembinaanPegawai" required readonly>
					<!-- <input type="text" id="inputEmail" placeholder="Email"> -->
					</div>
				</div>
				<div class="control-group">
					<label class="control-label" for="statusEvaluasi">Status</label>
					<div class="controls">
						<select name="pilihStatusEvaluasiPembinaanPegawai" id="pilihStatusEvaluasiPembinaanPegawai" required>
							<option value="1">Perlu Evaluasi Tambahan</option>
							<option value="2" selected>Selesai Pembinaan</option>
							<option value="3">Tidak Ada Perbaikan dari ybs</option>
						</select>
					</div>
				</div>
				<div class="control-group">
					<label class="control-label" for="hasilEvaluasi">Hasil Evaluasi</label>
					<div class="controls">
						<textarea id="hasilEvaluasiPembinaanPegawai" name="hasilEvaluasiPembinaanPegawai" required></textarea>
					</div>
				</div>
				<div class="control-group">
					<label class="control-label" for="pelaksanaEvaluasiPembinaanPegawai">Pelaksana Evaluasi</label>
					<div class="controls">
						<input type="text"  style="width: 215px;"  name="pelaksanaEvaluasiPembinaanPegawai" id="pelaksanaEvaluasiPembinaanPegawai" required>
					</div>
				</div>
			</div>
		</form>
    </div>
    <div class="modal-footer">             
        <a type="button" id="btnSimpanEvaluasiPembinaanPegawai" class="btn btn-success">Lanjut Simpan</a>         
        <a type="button" id="btnBatalEvaluasiPembinaanPegawai" class="btn" data-dismiss="modal" aria-hidden="true">Batal Simpan</a>    
    </div>
</div>
<!--END POP UP -->

<script type="text/javascript">
// htContentZXCRiwayatPendidikan
// htInstanceZXCRiwayatPendidikan

	var $htContentPembinaanPegawai = null
			, $htInstancePembinaanPegawai = null
			;

	function getOptJenisKonsekuensi(jenisKonsekuensi, callback) {
		$.ajax({
			url: '<?php echo site_url('sdm/trans_penugasan_pegawai/getOptSubJenisKonsekuensi') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				jenisKonsekuensi : jenisKonsekuensi
			},
			beforeSend: function (jqXHR) {
				showLoadingNotification('Sedang mengambil data <b>opsi sub konsekuensi</b>. Mohon tunggu.');
			},
			success: callback,
			error: function (jqXHR) {
				bootbox.alert('Error dengan pesan : '+jqXHR.responseText);
			},
			complete: function (jqXHR) {
				hideLoadingNotification();
			}
		});
	}

	$(document).ready(function () {

		$htContentPembinaanPegawai = $('#htContentPembinaanPegawai');
		disableForm('frmPembinaanPegawai');
		// init
		$('.integer-masked', 'form#frmPembinaanPegawai').inputmask('integer');
		initTablePembinaanPegawai();

		$(document).on('click', '#btnTambahPembinaanPegawai', function () {
			var kodePegawai = $('#hiddenKodePegawai').val();
			if(kodePegawai != ''){
				$('#pengesahPembinaanPegawai').select2('val', '');
				$('#pengesahPembinaanPegawai').select2('enable', true);
				clearForm('frmPembinaanPegawai');
				enableForm('frmPembinaanPegawai');
				$('#tglSkPembinaanPegawai').val(getServerDate());

				$('#btnSimpanPembinaanPegawai').prop('disabled', false);
				$('#btnUbahPembinaanPegawai').prop('disabled', true);
				$('#btnBatalPembinaanPegawai').prop('disabled', false);
			}
			else{
				bootbox.alert("Pilih Pegawai Terlebih Dahulu");
			}
		});

		$(document).on('click', '#btnTambahEvaluasiPembinaanPegawai', function () {
			clearForm('frmTambahEvaluasiPegawai');
			$('#pelaksanaEvaluasiPembinaanPegawai').select2('val', '');
			if($('#hiddenKodePegawai').val() != '' && $('#transIdPembinaanForTambahEvaluasiPembPeg').val() != '' && $('#isBatalForTambahEvaluasiPembPeg').val() == '0'  ){
				$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/getMaxUrutanEvaluasiByTransIdPemb') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						transId : $('#transIdPembinaanForTambahEvaluasiPembPeg').val(),
					},
					beforeSend: function (jqXHR) {
						showLoadingNotification('Sedang membatalkan. Mohon tunggu.');
					},
					success: function(response) {
						$('#urutanEvaluasiPembinaanPegawai').val(response['urutan']);
					},
					error: function (jqXHR) {
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
				$('#mdlTambahEvaluasiPegawai').modal('show');
			}
			else{
				if($('#isBatalForTambahEvaluasiPembPeg').val() != '0'){
					bootbox.alert('Pembinaan yang telah dibatalkan tidak dapat ditambahkan evaluasi.');
				}
				else{
					bootbox.alert('Belum ada pembinaan yang dipilih. Pilih pembinaan terlebih dahulu.');
				}
			}
		});

		$(document).on('click', '.btnBatalEvaluasiPembinaanPegawai', function () {
			var transId = $(this).data('transid');
			if(transId != '' && typeof transId != 'undefined'){
				clearForm('frmKetBatalEvaluasiPembinaanPegawai');
				$('#transIdEvaluasiPembinaanPegawai').val(transId);
				$('#mdlKetBatalEvaluasiPembinaanPegawai').modal('show');
			}else{
				bootbox.alert('Id evaluasi tidak ditemukan. Mohon hubungi administrator.');
			}
		});

		$(document).on('click', '#btnUbahPembinaanPegawai', function () {
			enableForm('frmPembinaanPegawai');
			$('#pengesahPembinaanPegawai').select2("enable", true);
			$('#btnUbahPembinaanPegawai').prop('disabled', true);
			$('#btnSimpanPembinaanPegawai, #btnBatalPembinaanPegawai').prop('disabled', false);

		});

		$(document).on('click', '#btnSimpanBatalEvaluasiPembinaanPegawai', function () {
		    	$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/batalEvaluasiPembinaanPegawai') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						transId : $('#transIdEvaluasiPembinaanPegawai').val(),
						kodePegawai: $('#hiddenKodePegawai').val(),
						ketBatalEvaluasiPembinaanPegawai: $('#ketBatalEvaluasiPembinaanPegawai').val(),
						transIdPembinaan : $('#transIdPembinaanForTambahEvaluasiPembPeg').val(),
					},
					beforeSend: function (jqXHR) {
						showLoadingNotification('Sedang membatalkan. Mohon tunggu.');
					},
					success: function(response) {
						bootbox.alert(response['msg']);
						if(response['status']){
							$('#tblEvaluasiPembinaanPegawai tbody').empty();
							$('#tblEvaluasiPembinaanPegawai tbody').html(response.trEvaluasi);
							$('#mdlKetBatalEvaluasiPembinaanPegawai').modal('hide');
						}
					},
					error: function (jqXHR) {
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
		});

		$(document).on('click', '#btnSimpanBatalPembinaanPegawai', function () {
		    	$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/batalDataPembinaanPegawai') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						transId : $('#idTransPembinaanPegawai').val(),
						kodePegawai: $('#hiddenKodePegawai').val(),
						ketBatalPembinaanPegawai: $('#ketBatalPembinaanPegawai').val(),
					},
					beforeSend: function (jqXHR) {
						showLoadingNotification('Sedang membatalkan. Mohon tunggu.');
					},
					success: function(response) {
						bootbox.alert(response['msg']);
						if(response['status']){
							$htInstancePembinaanPegawai.loadData(response['dataHistoryPembinaanPegawai']);
							initFormPembinaanPegawai();
							$('#mdlKetBatalPembinaanPegawai').modal('hide');
						}
					},
					error: function (jqXHR) {
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
		});
		
		$(document).on('click', '#btnSimpanPembinaanPegawai', function () {
			if ($('#frmPembinaanPegawai').valid()) {
				var link = $('#frmPembinaanPegawai').parent().attr('id');
				var kodePegawai = $('#hiddenKodePegawai').val();
				var form = $('#frmPembinaanPegawai')[0];
				var data = new FormData(form);
				data.append('kodePegawai', kodePegawai);
				data.append('link', link);
				
				$.ajax({
					url: "<?php echo site_url('sdm/trans_penugasan_pegawai/simpanDataPembinaanPegawai'); ?>",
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
						if(response.status){
							disableForm('frmPembinaanPegawai');
							initFormPembinaanPegawai();
							$htInstancePembinaanPegawai.loadData(response.dataHistoryPembinaanPegawai);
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

		$(document).on('click', '#btnSimpanEvaluasiPembinaanPegawai', function () {
			if($('#isBatalForTambahEvaluasiPembPeg').val() != '0'){
				bootbox.alert('Tidak dapat menambahkan evaluasi pada pembinaan yang telah dibatalkan.');
			}
			else{
				if ($('#frmTambahEvaluasiPegawai').valid()) {
					var transId = $('#transIdPembinaanForTambahEvaluasiPembPeg').val();
					var kodePegawai = $('#hiddenKodePegawai').val();
					var form = $('#frmTambahEvaluasiPegawai')[0];
					var data = new FormData(form);
					data.append('kodePegawai', kodePegawai);
					data.append('transId', transId);
					
					$.ajax({
						url: "<?php echo site_url('sdm/trans_penugasan_pegawai/simpanEvaluasiPembinaanPegawai'); ?>",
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
							if(response.status){
								$('#tblEvaluasiPembinaanPegawai tbody').empty();
								$('#tblEvaluasiPembinaanPegawai tbody').html(response.trEvaluasi);
								$('#mdlTambahEvaluasiPegawai').modal('hide');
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

		$(document).on('click', '#btnBatalPembinaanPegawai', function () {
			initFormPembinaanPegawai();
			disableForm('frmPembinaanPegawai');
		});

		$('#pengesahPembinaanPegawai').select2({
			minimumInputLength: 1,
			ajax: {
				url: "<?php echo site_url('sdm/trans_penugasan_pegawai/listPengesahPembinaanPegawai'); ?>",
				type: 'post',
				dataType: 'json',
				data: function (term, page) {
					return {
						q: term,
						tglSK: $('#tglSkPembinaanPegawai').val(),
						idTransPembinaanPegawai : $('#idTransPembinaanPegawai').val(),
					};
				},
				results: function (data, page) {
					return {
						results: data
					};
				}
			}
		});

		$(document).on('change', '#jenisKonsekuensiPembinaanPegawai', function () {
			var jenisKonsekuensi = $(this).val();
			getOptJenisKonsekuensi(jenisKonsekuensi, function(response) {
					$('#subJenisKonsekuensiPembinaanPegawai').empty();
					$('#subJenisKonsekuensiPembinaanPegawai').append(response.optSubJenisKonsekuensi);
				},
			);
		}); 

		$('#pelaksanaEvaluasiPembinaanPegawai').select2({
			minimumInputLength: 1,
			ajax: {
				url: "<?php echo site_url('sdm/trans_penugasan_pegawai/listPengesahPembinaanPegawai'); ?>",
				type: 'post',
				dataType: 'json',
				data: function (term, page) {
					return {
						q: term,
						tglSK: $('#tglSkPembinaanPegawai').val(),
						idTransPembinaanPegawai : $('#idTransPembinaanPegawai').val(),
					};
				},
				results: function (data, page) {
					return {
						results: data
					};
				}
			}
		});

		$('#dateTglMulaiPembinaanPegawai').on('changeDate', function (e) {
			let jumlah_hari_pembinaan = $('#jumlahHariPembinaanPegawai').val();
			console.log(jumlah_hari_pembinaan);
			console.log('zxc');
			//e.stopImmediatePropagation();
			return false;
		});
	}); // end of document ready

	initFormPembinaanPegawai = function initFormPembinaanPegawai() {
		var kodePegawai = $('#hiddenKodePegawai').val();
			ajaxHistoryPembinaanPegawai(kodePegawai, function (response) {
				$htInstancePembinaanPegawai.loadData(response.dataHistoryPembinaanPegawai);
				var $trBody = '<tr>'+
				      '<td colspan="6" style="text-align:center;"><i>Belum ada data evaluasi.</i></td>'+ 
				    '</tr>';
				$('#tblEvaluasiPembinaanPegawai tbody').html($trBody); //ada di file view_frm_pembinaan_pegawai
			});

		$('#pengesahPembinaanPegawai').select2("val", "");
		$('#pengesahPembinaanPegawai').select2("enable", false);

		clearForm('frmPembinaanPegawai');
		disableForm('frmPembinaanPegawai');
		resetValidationForm('frmPembinaanPegawai');

		$('#btnTambahPembinaanPegawai').prop('disabled', false);
		$('#btnSimpanPembinaanPegawai, #btnUbahPembinaanPegawai, #btnBatalPembinaanPegawai').prop('disabled', true);
	}

	function initTablePembinaanPegawai() {
		$htContentPembinaanPegawai.handsontable({
			data: [],
			readOnly: true,
			startRows: 1,
			height: 200,
			// height: 350,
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
				
			},
			
			colHeaders: [
				'<b>EVALUASI</b>',
				'<b>TGL SK</b>',
				'<b>NO SK</b>',
				'<b>JENIS PEMBINAAN</b>',
				'<b>JENIS KONSEKUENSI</b>',
				'<b>KETERANGAN</b>',
				'<b>PENGESAH</b>',
				'<b>TGL MULAI</b>',
				'<b>TGL AKHIR</b>',
				'<b>FILE</b>',
				'<b>AKSI</b>',
			],
			columns: [
				{
					data: 'EVALUASI',
					type: 'text',
					readOnly: true
				},
				{
					data: 'TGL_SK',
					type: 'text',
					readOnly: true
				},
				{
					data: 'NO_SK',
					type: 'text',
					readOnly: true
				},
				{
					data: 'JENIS_PEMBINAAN_TEXT',
					type: 'text',
					readOnly: true
				},
				{
					data: 'JENIS_KONSEKUENSI_TEXT',
					type: 'text',
					readOnly: true
				},
				{
					data: 'KETERANGAN',
					type: 'text',
					readOnly: true
				},
				{
					data: 'PENGESAH_TEXT',
					type: 'text',
					readOnly: true
				},
				{
					data: 'TGL_MULAI',
					type: 'text',
					readOnly: true
				},
				{
					data: 'TGL_AKHIR',
					type: 'text',
					readOnly: true
				},
				{
					data: 'FILE',
					type: 'text',
					readOnly: true
				},
				{
					data: 'IS_BATAL',
					type: 'text',
					readOnly: true
				},
			],
			cells: function (row, col, prop) {
				this.renderer = tabelRenderPembinaanPegawai;
			},
			beforeKeyDown: function (event) {
				//beforeKeyDown(event);
			},
			afterSelectionEnd: function (row, col, row2, col2) {
				<?php
					if(!isset($tabPembinaanPegawai)){
						echo 'afterSelectionEndPembinaanPegawai(row, col, row2, col2)';
					}
					elseif($tabPembinaanPegawai){
						echo 'afterSelectionEndPembinaanPegawai(row, col, row2, col2)';
					}
				?>
			},
			afterLoadData: function (row, col, prop, cellProperties) {
				
			}
		});
		$htInstancePembinaanPegawai = $htContentPembinaanPegawai.handsontable('getInstance');
	}

	// RENDER HANDS ON TABLE
	function tabelRenderPembinaanPegawai(instance, td, row, col, prop, value, cellProperties) {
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
		if (data.IS_BATAL != '1') {
			td.style.backgroundColor = '#0fe09a';
		} 
		else{
			td.style.backgroundColor = '#e3b7eb';
		}

		if(prop == 'FILE'){
			var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
			$(td).empty().append($icon);
			$(td).css({'cursor': 'pointer', 'text-align': 'center'});
			$(td).addClass('btn-warning filePembinaanPegawai');
		}

		if(prop == 'EVALUASI'){
			var $icon = '<i class="fa fa-lg fa-file-text-o"></i> EVALUASI';
			$(td).empty().append($icon);
			$(td).css({'cursor': 'pointer', 'text-align': 'center'});
			$(td).addClass('btn-warning evaluasiPembinaanPegawai');
		}

		<?php
			if(!isset($tabPembinaanPegawai) OR $tabPembinaanPegawai === TRUE){
		?>
				if(prop == 'IS_BATAL'){
					if (data.IS_BATAL != '1') {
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
				if(prop == 'IS_BATAL'){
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
						, IS_BATAL = instance.getDataAtRowProp(currentRow, 'IS_BATAL')
						var params = '';
					    params += 'transId=' + transId;
			if(currentProp == 'FILE'){
				window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFilePembinaanPegawai'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
				
			}
			else if(currentProp == 'IS_BATAL') {
				<?php
					if(!isset($tabPembinaanPegawai) OR $tabPembinaanPegawai === TRUE){
				?>
						if(IS_BATAL == '0'){
							$('#mdlKetBatalPembinaanPegawai').modal('show');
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
			else if(currentProp == 'EVALUASI') {
				$('#transIdPembinaanForTambahEvaluasiPembPeg').val('');
				$('#isBatalForTambahEvaluasiPembPeg').val('');
				if(false){
					bootbox.alert('Pembinaan dalam status batal. tidak dapat ditambahkan evaluasi.');
				}
				else{
					$.ajax({
						url: '<?php echo site_url('sdm/trans_penugasan_pegawai/getEvaluasiPembinaanPegawai') ?>',
						type: 'post',
						dataType: 'json',
						data: {
							transId : transId,
							kodePegawai: $('#hiddenKodePegawai').val()
						},
						beforeSend: function (jqXHR) {
							showLoadingNotification('Sedang mengambil data <b>evaluasi</b>. Mohon tunggu.');
						},
						success: function(response) {
							$('#transIdPembinaanForTambahEvaluasiPembPeg').val(transId);
							$('#isBatalForTambahEvaluasiPembPeg').val(IS_BATAL);
							$('#tblEvaluasiPembinaanPegawai tbody').empty();
							$('#tblEvaluasiPembinaanPegawai tbody').html(response['trEvaluasi']);
						},
						error: function (jqXHR) {
						},
						complete: function (jqXHR) {
							hideLoadingNotification();
						}
					});
				}
			}
			e.stopImmediatePropagation();
		});
	}

	function afterSelectionEndPembinaanPegawai(row, col, row2, col2) {
		// STRICT: multiSelect must be turned OFF (set to FALSE)          
		var rowData = $htInstancePembinaanPegawai.getDataAtRow(row);

		var id = rowData.id;
		var JENIS_PEMBINAAN_KODE = rowData.JENIS_PEMBINAAN_KODE;
		var JENIS_PEMBINAAN_TEXT = rowData.JENIS_PEMBINAAN_TEXT;
		var TGL_SK = rowData.TGL_SK;
		var NO_SK = rowData.NO_SK;
		var KETERANGAN = rowData.KETERANGAN
		var PENGESAH_TEXT = rowData.PENGESAH_TEXT;
		var PENGESAH_KODE = rowData.PENGESAH_KODE;
		var JENIS_KONSEKUENSI_KODE = rowData.JENIS_KONSEKUENSI_KODE;
		var JENIS_KONSEKUENSI_TEXT = rowData.JENIS_KONSEKUENSI_TEXT;
		var SUB_JENIS_KONSEKUENSI_KODE = rowData.SUB_JENIS_KONSEKUENSI_KODE;
		var TGL_MULAI = rowData.TGL_MULAI;
		var TGL_AKHIR = rowData.TGL_AKHIR;
		var JML_HARI = rowData.JML_HARI;
		var IS_BATAL = rowData.IS_BATAL;
		// var editableRow = rowData.editableRow;

		clearForm('frmPembinaanPegawai');
		$('#idTransPembinaanPegawai').val(id);
		$('#jenisPembinaanPegawai').val(JENIS_PEMBINAAN_KODE);
		$('#tglSkPembinaanPegawai').val(TGL_SK);
		$('#noSKPembinaanPegawai').val(NO_SK);
		$('#keteranganPembinaanPegawai').val(KETERANGAN);
		$('#pengesahPembinaanPegawai').select2('data', {id: PENGESAH_KODE, text: PENGESAH_TEXT});
		$('#jenisKonsekuensiPembinaanPegawai').val(JENIS_KONSEKUENSI_KODE);

		getOptJenisKonsekuensi(JENIS_KONSEKUENSI_KODE, function(response) {
					$('#subJenisKonsekuensiPembinaanPegawai').empty();
					$('#subJenisKonsekuensiPembinaanPegawai').append(response.optSubJenisKonsekuensi);
					$('#subJenisKonsekuensiPembinaanPegawai').val(SUB_JENIS_KONSEKUENSI_KODE);
				},
		);
		$('#tglMulaiPembinaanPegawai').val(TGL_MULAI);
		$('#tglAkhirPembinaanPegawai').val(TGL_AKHIR);
		$('#jumlahHariPembinaanPegawai').val(JML_HARI);
		$('#keteranganTitleEvaluasiPembinaanPegawai').text(' - '+JENIS_PEMBINAAN_TEXT+'('+NO_SK+')');

		disableForm('frmPembinaanPegawai');
		$('#btnSimpanPembinaanPegawai').prop('disabled', true);
		$('#btnBatalPembinaanPegawai').prop('disabled', true);
		$('#btnUbahPembinaanPegawai').prop('disabled', false);
		$('#btnTambahPembinaanPegawai').prop('disabled', false);
	}
	
	function ajaxHistoryPembinaanPegawai(kodePegawai, callback) {
		$.ajax({
			url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataPembinaanPegawai') ?>',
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