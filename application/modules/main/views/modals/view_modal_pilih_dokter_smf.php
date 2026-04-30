<style type="text/css">
#modalPilihDokterSMF input, #modalPilihDokterSMF select, #s2id_pdsmfKodeDokter, #pdsmfNamaResiden, #s2id_pdsmfRuangPeriksa { margin-left: 0 }
#modalPilihDokterSMF .control-label { margin-top: 15px; }
#modalPilihDokterSMF .span12 { float: none; }
</style>
<div id="modalPilihDokterSMF" class="modal hide fade modalCustom"  data-backdrop="static" data-keyboard="false">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h3>Set DPJP dan Ruang Periksa</h3>
			</div>
			<div class="modal-body">
				<div class="row-fluid">
					<fieldset>
						<input id="pdsmfKodeSMF" type="hidden" name="tipe" value="">
						<div class="control-group">
							<div class="controls">
								<label class="control-label" for="pdsmfNamaResiden">Nama Residen</label>
								<input type="text" name="" id="pdsmfNamaResiden" class="span12 form-control" readonly>
							</div>
						</div>
						<div class="control-group">
							<div class="controls">
								<label class="control-label" for="pdsmfKodeDokter">DPJP</label>
								<select name="" id="pdsmfKodeDokter" class="span12 form-control">
									<option value=""></option>
								</select>
							</div>
						</div>
						<div class="control-group">
							<div class="controls">
								<label class="control-label" for="pdsmfRuangPeriksa">Ruang Periksa</label>
								<select name="" id="pdsmfRuangPeriksa" class="span12 form-control">
									<option value=""></option>
								</select>
							</div>
						</div>
					</fieldset>
				</div>
			</div>
			<div class="modal-footer">
				<button id="btnOkModalPilihDokterSMF" class="btn btn-success btn-large">Pilih</button>
			</div>
		</div>
	</div>
</div>
<script>
	$(document).ready(function() {
		$('#modalPilihDokterSMF').on('hidden', function () {
			$('#pdsmfKodeSMF').val('');
		});

		$('#modalPilihDokterSMF').on('shown', function(event) {
			var kode_smf = $('#pdsmfKodeSMF').val();
			if (kode_smf) {
				$.ajax({
					url: "<?php echo site_url('/emr/ajax/get_dokter_by_smf') ?>",
					type: 'POST',
					dataType: 'json',
					data: {
						kode_smf: kode_smf
					},
				})
				.done(function(res) {
					var options = '<option value=""></option>';
					if (res) {
						$.each(res, function(index, val) {
							options += '<option value="'+val.kode+'">'+val.nama+'</option>';
						});
					};
					$('select#pdsmfKodeDokter').html(options);
				})
				.fail(function() {
					console.log("error");
				})
				.always(function() {
					$('#pdsmfKodeDokter').select2({placeholder: 'Pilih nama dokter SMF'});
				});

				$.ajax({
					url: "<?php echo site_url('/emr/ajax/get_ruang_periksa') ?>",
					type: 'POST',
					dataType: 'json',
					data: {},
				})
				.done(function(res) {
					var options = '<option value=""></option>';
					if (res) {
						$.each(res, function(index, val) {
							options += '<option value="'+val.kode+'">'+val.nama+'</option>';
						});
					};
					$('select#pdsmfRuangPeriksa').html(options);
				})
				.fail(function() {
					console.log("error");
				})
				.always(function() {
					$('#pdsmfRuangPeriksa').select2({placeholder: 'Pilih ruang periksa'});
				});
				
			};
		});

		function updateSession() {
			var kode_smf = $('#pdsmfKodeSMF').val();
			if (kode_smf) {
				$.ajax({
					url: "<?php echo site_url('/emr/ajax/set_login_smf_residen') ?>",
					type: 'POST',
					dataType: 'json',
					data: {
						kode_smf: kode_smf,
						kode_dpjp: $('#pdsmfKodeDokter').val(),
						ruang_periksa: $('#pdsmfRuangPeriksa').val(),
						nama_ruang_periksa: $('#pdsmfRuangPeriksa option:selected').text(),
					},
				})
				.done(function(res) {
					if (res.status == '1') {
						showToast('success', res.msg)
						$('#modalPilihDokterSMF').modal('hide')
					} else {
						showToast('warning', res.msg)
					}
				})
				.fail(function() {
					showToast('error','Error mengupdate data DPJP')
				})
				.always(function() {

				});
			};
		}

		$('#btnOkModalPilihDokterSMF').on('click', function(event) {
			if (typeof callbackModalPilihDokterSMF === 'function') {
				callbackModalPilihDokterSMF($('#pdsmfNamaResiden').val(), $('select#pdsmfKodeDokter').val(), $('select#pdsmfKodeDokter option:selected').text());
			};
			updateSession()
		});
	});
</script>