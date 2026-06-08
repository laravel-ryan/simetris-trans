<?php
$success = $this->session->flashdata('success');
$error = $this->session->flashdata('error');

if (!function_exists('mst_rs_escape')) {
	function mst_rs_escape($value)
	{
		return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
	}
}

$logoUrl = '';
if (!empty($rs->mrs_file_logo)) {
	$logoUrl = base_url() . 'assets/img/' . $rs->mrs_file_logo;
}
?>

<style type="text/css">
	.master-rs-form .help-inline {
		color: #777777;
	}

	.master-rs-form .logo-preview {
		max-width: 180px;
		max-height: 180px;
		border: 1px solid #dddddd;
		padding: 6px;
		background: #ffffff;
	}

	.master-rs-form .actions {
		margin-top: 20px;
	}
</style>

<h4>Master Rumah Sakit</h4>

<?php if (!empty($success)) { ?>
	<div class="alert alert-success"><?php echo $success; ?></div>
<?php } ?>

<?php if (!empty($error)) { ?>
	<div class="alert alert-error"><?php echo $error; ?></div>
<?php } ?>

<div id="mst-rs-alert" class="alert hide"></div>

<form id="form-master-rs" class="form-horizontal well master-rs-form" method="post" enctype="multipart/form-data">
	<input type="hidden" name="inputIdRumahSakit" value="<?php echo mst_rs_escape($rs->mrs_id); ?>">

	<div class="row-fluid">
		<div class="span6">
			<div class="control-group">
				<label class="control-label" for="inputKodeRumahSakit">Kode RS</label>
				<div class="controls">
					<input type="text" id="inputKodeRumahSakit" name="inputKodeRumahSakit" value="<?php echo mst_rs_escape($rs->mrs_kode); ?>" required>
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputNamaRumahSakit">Nama RS</label>
				<div class="controls">
					<input type="text" id="inputNamaRumahSakit" name="inputNamaRumahSakit" value="<?php echo mst_rs_escape($rs->mrs_nama); ?>" required>
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputAlamatRumahSakit">Alamat</label>
				<div class="controls">
					<textarea id="inputAlamatRumahSakit" name="inputAlamatRumahSakit" rows="4" required><?php echo mst_rs_escape($rs->mrs_alamat); ?></textarea>
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputPropinsi">Propinsi</label>
				<div class="controls">
					<select id="inputPropinsi" name="inputPropinsi">
						<option value="">Pilih propinsi</option>
						<?php foreach ($propinsi->result() as $prop) { ?>
							<option value="<?php echo mst_rs_escape($prop->rpr_kode); ?>"<?php echo ($rs->ref_propinsi_rpr_kode == $prop->rpr_kode) ? ' selected' : ''; ?>><?php echo mst_rs_escape($prop->rpr_nama); ?></option>
						<?php } ?>
					</select>
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputKota">Kota/Kabupaten</label>
				<div class="controls">
					<select id="inputKota" name="inputKota" data-selected="<?php echo mst_rs_escape($rs->ref_kotakab_rko_kode); ?>" disabled>
						<option value="">Pilih propinsi terlebih dahulu</option>
					</select>
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputKecamatan">Kecamatan</label>
				<div class="controls">
					<select id="inputKecamatan" name="inputKecamatan" data-selected="<?php echo mst_rs_escape($selectedKecamatan); ?>" disabled>
						<option value="">Pilih kota/kabupaten terlebih dahulu</option>
					</select>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="inputKelurahanRumahSakit">Kelurahan</label>
				<div class="controls">
					<select id="inputKelurahanRumahSakit" name="inputKelurahanRumahSakit" data-selected="<?php echo mst_rs_escape($rs->ref_kelurahan_rkl_kode); ?>" disabled>
						<option value="">Pilih kecamatan terlebih dahulu</option>
					</select>
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputKotaRumahSakit">Nama Kota</label>
				<div class="controls">
					<input type="text" id="inputKotaRumahSakit" name="inputKotaRumahSakit" value="<?php echo mst_rs_escape($rs->mrs_kota); ?>">
					<span class="help-inline">Field teks bebas dari kolom MRS_KOTA.</span>
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputKotaLainRumahSakit">Kota Lain</label>
				<div class="controls">
					<input type="text" id="inputKotaLainRumahSakit" name="inputKotaLainRumahSakit" value="<?php echo mst_rs_escape($rs->mrs_kota_lain); ?>">
				</div>
			</div>

			

			<div class="control-group">
				<label class="control-label" for="inputNoTelp1">Telepon 1</label>
				<div class="controls">
					<input type="text" id="inputNoTelp1" name="inputNoTelp1" value="<?php echo mst_rs_escape($rs->mrs_telp1); ?>">
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputNoTelp2">Telepon 2</label>
				<div class="controls">
					<input type="text" id="inputNoTelp2" name="inputNoTelp2" value="<?php echo mst_rs_escape($rs->mrs_telp2); ?>">
				</div>
			</div>
		</div>

		<div class="span6">
			<div class="control-group">
				<label class="control-label" for="inputFax1">Fax 1</label>
				<div class="controls">
					<input type="text" id="inputFax1" name="inputFax1" value="<?php echo mst_rs_escape($rs->mrs_fax1); ?>">
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputFax2">Fax 2</label>
				<div class="controls">
					<input type="text" id="inputFax2" name="inputFax2" value="<?php echo mst_rs_escape($rs->mrs_fax2); ?>">
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputEmail">Email</label>
				<div class="controls">
					<input type="text" id="inputEmail" name="inputEmail" value="<?php echo mst_rs_escape($rs->mrs_email); ?>">
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputWebsite">Website</label>
				<div class="controls">
					<input type="text" id="inputWebsite" name="inputWebsite" value="<?php echo mst_rs_escape($rs->mrs_website); ?>">
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputSKRs">SK RS</label>
				<div class="controls">
					<input type="text" id="inputSKRs" name="inputSKRs" value="<?php echo mst_rs_escape($rs->mrs_sk_rs); ?>">
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputTglSKRs">Tanggal SK RS</label>
				<div class="controls">
					<input type="text" id="inputTglSKRs" name="inputTglSKRs" value="<?php echo mst_rs_escape($rs->mrs_tgl_skrs_formatted); ?>" placeholder="dd-mm-yyyy">
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputNamaDirektur">Nama Direktur</label>
				<div class="controls">
					<input type="text" id="inputNamaDirektur" name="inputNamaDirektur" value="<?php echo mst_rs_escape($rs->mrs_nama_direktur); ?>">
				</div>
			</div>


			<div class="control-group">
				<label class="control-label" for="inputStatusAktif">Status Aktif</label>
				<div class="controls">
					<select id="inputStatusAktif" name="inputStatusAktif">
						<option value="">Pilih status</option>
						<option value="1"<?php echo ($rs->mrs_isaktif == '1') ? ' selected' : ''; ?>>Aktif</option>
						<option value="0"<?php echo ($rs->mrs_isaktif == '0') ? ' selected' : ''; ?>>Tidak aktif</option>
					</select>
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputLogoRumahSakit">Logo</label>
				<div class="controls">
					<input type="file" id="inputLogoRumahSakit" name="inputLogoRumahSakit" accept=".png,.jpg,.jpeg">
					<?php if ($logoUrl != '') { ?>
						<div style="margin-top: 10px;">
							<img id="logo-preview" src="<?php echo mst_rs_escape($logoUrl); ?>" alt="Logo RS" class="logo-preview">
						</div>
					<?php } else { ?>
						<div style="margin-top: 10px;">
							<img id="logo-preview" src="" alt="Logo RS" class="logo-preview hide">
						</div>
					<?php } ?>
				</div>
			</div>
		</div>
	</div>

	<div class="actions text-center">
		<button type="submit" id="btn-simpan-master-rs" class="btn btn-primary">Simpan Perubahan</button>
	</div>
</form>

<script type="text/javascript">
	(function($) {
		function loadKota(kodePropinsi, selectedKota, selectedKecamatan, selectedKelurahan) {
			var kotaSelect = $('#inputKota');
			selectedKota = selectedKota || '';
			selectedKecamatan = selectedKecamatan || '';
			selectedKelurahan = selectedKelurahan || '';

			if (!kodePropinsi) {
				kotaSelect.prop('disabled', true);
				kotaSelect.html('<option value="">Pilih propinsi terlebih dahulu</option>');
				loadKecamatan('', '', '');
				return;
			}

			kotaSelect.prop('disabled', true);
			kotaSelect.html('<option value="">Memuat kota/kabupaten...</option>');

			$.ajax({
				url: '<?php echo site_url('master/mst_rs/get_kota_by_propinsi'); ?>',
				type: 'POST',
				dataType: 'json',
				data: {kode_propinsi: kodePropinsi},
				success: function(response) {
					var options = '<option value="">Pilih kota/kabupaten</option>';

					if (response.status && response.data.length) {
						$.each(response.data, function(index, item) {
							var selected = (selectedKota !== '' && selectedKota == item.rko_kode) ? ' selected' : '';
							options += '<option value="' + item.rko_kode + '"' + selected + '>' + item.rko_nama + '</option>';
						});
					} else {
						options = '<option value="">Kota/kabupaten tidak ditemukan</option>';
					}

					kotaSelect.html(options).prop('disabled', false);
					loadKecamatan(kotaSelect.val(), selectedKecamatan, selectedKelurahan);
				},
				error: function() {
					kotaSelect.html('<option value="">Gagal memuat kota/kabupaten</option>').prop('disabled', false);
					loadKecamatan('', '', '');
				}
			});
		}

		function loadKecamatan(kodeKota, selectedKecamatan, selectedKelurahan) {
			var kecamatanSelect = $('#inputKecamatan');
			selectedKecamatan = selectedKecamatan || '';
			selectedKelurahan = selectedKelurahan || '';

			if (!kodeKota) {
				kecamatanSelect.prop('disabled', true);
				kecamatanSelect.html('<option value="">Pilih kota/kabupaten terlebih dahulu</option>');
				loadKelurahan('', '');
				return;
			}

			kecamatanSelect.prop('disabled', true);
			kecamatanSelect.html('<option value="">Memuat kecamatan...</option>');

			$.ajax({
				url: '<?php echo site_url('master/mst_rs/get_kecamatan_by_kota'); ?>',
				type: 'POST',
				dataType: 'json',
				data: {kode_kota: kodeKota},
				success: function(response) {
					var options = '<option value="">Pilih kecamatan</option>';

					if (response.status && response.data.length) {
						$.each(response.data, function(index, item) {
							var selected = (selectedKecamatan !== '' && selectedKecamatan == item.rkc_kode) ? ' selected' : '';
							options += '<option value="' + item.rkc_kode + '"' + selected + '>' + item.rkc_nama + '</option>';
						});
					} else {
						options = '<option value="">Kecamatan tidak ditemukan</option>';
					}

					kecamatanSelect.html(options).prop('disabled', false);
					loadKelurahan(kecamatanSelect.val(), selectedKelurahan);
				},
				error: function() {
					kecamatanSelect.html('<option value="">Gagal memuat kecamatan</option>').prop('disabled', false);
					loadKelurahan('', '');
				}
			});
		}

		function loadKelurahan(kodeKecamatan, selectedKelurahan) {
			var kelurahanSelect = $('#inputKelurahanRumahSakit');
			selectedKelurahan = selectedKelurahan || '';

			if (!kodeKecamatan) {
				kelurahanSelect.prop('disabled', true);
				kelurahanSelect.html('<option value="">Pilih kecamatan terlebih dahulu</option>');
				return;
			}

			kelurahanSelect.prop('disabled', true);
			kelurahanSelect.html('<option value="">Memuat kelurahan...</option>');

			$.ajax({
				url: '<?php echo site_url('master/mst_rs/get_kelurahan_by_kecamatan'); ?>',
				type: 'POST',
				dataType: 'json',
				data: {kode_kecamatan: kodeKecamatan},
				success: function(response) {
					var options = '<option value="">Pilih kelurahan</option>';

					if (response.status && response.data.length) {
						$.each(response.data, function(index, item) {
							var selected = (selectedKelurahan !== '' && selectedKelurahan == item.rkl_kode) ? ' selected' : '';
							options += '<option value="' + item.rkl_kode + '"' + selected + '>' + item.rkl_nama + '</option>';
						});
					} else {
						options = '<option value="">Kelurahan tidak ditemukan</option>';
					}

					kelurahanSelect.html(options).prop('disabled', false);
				},
				error: function() {
					kelurahanSelect.html('<option value="">Gagal memuat kelurahan</option>').prop('disabled', false);
				}
			});
		}

		function showAlert(type, message) {
			var alertBox = $('#mst-rs-alert');
			alertBox.removeClass('hide alert-success alert-error');
			alertBox.addClass(type === 'success' ? 'alert-success' : 'alert-error');
			alertBox.text(message);
		}

		$('#inputPropinsi').on('change', function() {
			loadKota($(this).val(), '', '', '');
		});

		$('#inputKota').on('change', function() {
			loadKecamatan($(this).val(), '', '');
		});

		$('#inputKecamatan').on('change', function() {
			loadKelurahan($(this).val(), '');
		});

		loadKota(
			$('#inputPropinsi').val(),
			$('#inputKota').attr('data-selected'),
			$('#inputKecamatan').attr('data-selected'),
			$('#inputKelurahanRumahSakit').attr('data-selected')
		);

		$('#inputLogoRumahSakit').on('change', function() {
			if (!this.files || !this.files[0]) {
				return;
			}

			var reader = new FileReader();
			reader.onload = function(event) {
				$('#logo-preview').attr('src', event.target.result).removeClass('hide');
			};
			reader.readAsDataURL(this.files[0]);
		});

		$('#form-master-rs').on('submit', function(event) {
			event.preventDefault();
			showAlert('success', 'Menyimpan data...');

			$.ajax({
				url: '<?php echo site_url('master/mst_rs/save'); ?>',
				type: 'POST',
				data: new FormData(this),
				processData: false,
				contentType: false,
				dataType: 'json',
				success: function(response) {
					if (response.status) {
						showAlert('success', response.msg);
						if (response.logo) {
							$('#logo-preview').attr('src', response.logo).removeClass('hide');
						}
					} else {
						showAlert('error', response.msg ? response.msg : 'Data gagal disimpan');
					}
				},
				error: function() {
					showAlert('error', 'Terjadi kesalahan saat menyimpan data');
				}
			});
		});
	})(jQuery);
</script>
