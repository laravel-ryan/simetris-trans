<style>
    .input-prepend .left-col {
        width: 120px;
        margin-bottom: 2px;
        text-align: left;
    }
    .input-prepend .checkbox {
        margin-top: 5px;
        margin-right: 7px;
        margin-left: 5px;
    }
    .input-prepend i.icon-calendar {
        margin-top: -1px;
    }
    .add-on-textarea-body {
        height: 33px;
        resize: none;
    }
    .input-prepend .add-on-textarea {
        height: 33px;
    }
    .after-fluid-area {
        margin-top: -7px;
    }
    .input-prepend .right-col {
        width: 70px;
        margin-bottom: 2px;
        text-align: left;
    }
	div.margin-bottom-reduce7 {
		margin-bottom: -7px;
	}	
</style>

<form id="frmRegDonor" class="form-inline">

    <!-- left column -->
    <div class="span4">
        <input type="hidden" id="aksi" name="aksi" class="input-small">
        <input type="hidden" id="tmcpId" name="tmcpId" class="input-small">
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="inputNoKartuDonor">No. Kartu Donor</label>
            </span>
            <input id="inputNoKartuDonor" type="text" name="noKartuDonor" class="input-medium">
        </div>
        <div class="input-prepend">
            <span class="add-on left-col" >
                <label for="inputNamaDonor">Nama Donor</label>
            </span>
            <input id="inputNamaDonor" type="text" name="namaDonor" readonly>
        </div>
        <div class="input-prepend">
            <span class="add-on left-col">
                <label>Jenis Kelamin</label>
            </span>
            <label class="checkbox">
                <input id="cbJenisKelaminL" type="radio" name="jenisKelamin" value="L" disabled> Laki-laki
            </label>
            <label class="checkbox">
                <input id="cbJenisKelaminP" type="radio" name="jenisKelamin" value="P" disabled> Perempuan
            </label>
        </div>
        <div class="row-fluid">
            <div class="span6 margin-bottom-reduce7">
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="selectGolonganDarah">Golongan Darah</label>
					</span>
					<?php showDropdownGolongandarah('name="golonganDarah" id="selectGolongandarah" class="input-date" required'); ?>
				</div>
			</div>
            <div class="span6 margin-bottom-reduce7">
                <div class="input-prepend">
                    <span class="add-on">
                        <label for="inputUmurDonor">Agama</label>
                    </span>
                    <?php showDropdownAgama('name="agama" id="selectAgama" class="input-small" required'); ?>
                </div>
            </div>
		</div>
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="inputTempatLahir">Tempat Lahir</label>
            </span>
            <input id="inputTempatLahir" type="text" name="tempatLahir" readonly>
        </div>
        <div class="row-fluid">
            <div class="span7">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputTanggalLahir">Tanggal Lahir</label>
                    </span>
                    <div id="dateTanggalLahir" class="input-append date">
                        <input type="text" id="inputTanggalLahir" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalLahir" data-placement="bottom" readonly>
                        <!--<span class="add-on">
                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                        </span>-->
                    </div>
                </div>
            </div>
            <div class="span5">
                <div class="input-prepend">
                    <span class="add-on">
                        <label for="inputUmurDonor">Umur</label>
                    </span>
                    <input id="inputUmurDonor" type="text" name="umurDonor" class="input-date" readonly>
                </div>
            </div>
        </div>
    </div>

    <!-- middle column -->
    <div class="span4">
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="cbWargaNegaraI">Kewarganegaraan</label>
            </span>
            <label class="checkbox">
                <input id="cbWargaNegaraI" type="radio" name="wargaNegara" value="0" checked disabled=""> WNI
            </label>
            <label class="checkbox">
                <input id="cbWargaNegaraA" type="radio" name="wargaNegara" value="1" disabled> WNA
            </label>
        </div>
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="selectNegara">Negara</label>
            </span>
			<?php showDropdownReferensiNegara('name="negara" id="selectNegara"'); ?>
        </div>
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="inputNoIdentitas">No. KTP</label>
            </span>
            <input id="inputNoIdentitas" type="text" name="noIdentitas">
        </div>
        <div class="input-prepend">
            <span class="add-on left-col add-on-textarea">
                <label for="txtAlamatRumah">Alamat Rumah</label>
            </span>
            <textarea id="txtAlamatRumah" name="alamatRumah" class="add-on-textarea-body"></textarea>
        </div>
        <div class="row-fluid" style="margin-left: 130px;">
            <div class="span3">
                <div class="input-prepend">
                    <span class="add-on">
                        <label for="inputRt">RT</label>
                    </span>
                    <input id="inputRt" type="text" name="rt" class="input-date integer-masked">
                </div>
            </div>
            <div class="span3">
                <div class="input-prepend">
                    <span class="add-on">
                        <label for="inputRw">RW</label>
                    </span>
                    <input id="inputRw" type="text" name="rw" class="input-date integer-masked">
                </div>
            </div>
        </div>
        <div class="input-prepend after-fluid-area">
            <span class="add-on left-col">
                <label for="inputKodePos">Kode Pos</label>
            </span>
            <input id="inputKodePos" type="text" name="kodePos" class="integer-masked">
        </div>
    </div>

    <!-- right column -->
    <div class="span4">
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="selectPropinsi">Propinsi</label>
            </span>
			<?php showDropdownReferensiPropinsi('id="selectPropinsi" name="propinsi" required'); ?>
        </div>
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="selectKotaKabupaten">Kota/Kabupaten</label>
            </span>
            <select id="selectKotaKabupaten" type="text" name="kotaKabupaten"></select>
        </div>
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="selectKecamatan">Kecamatan</label>
            </span>
            <select id="selectKecamatan" type="text" name="kecamatan"></select>
        </div>
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="selectKelurahan">Kelurahan</label>
            </span>
            <select id="selectKelurahan" type="text" name="kelurahan"></select>
        </div>
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="selectPekerjaan">Pekerjaan</label>
            </span>
			<?php showDropdownReferensiPekerjaan('id="selectPekerjaan" name="pekerjaan" required'); ?>
        </div>
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="inputNoHp">No. HP</label>
            </span>
            <input id="inputNoHp" type="text" name="noHp" class="noHpMasked">
        </div>
    </div>
</form>


<script type="text/javascript">
	$(document).ready(function () {
		$('.integer-masked').inputmask('integer');
		$('.date-masked').val(getServerDate());
		$('.date').datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			autoclose: true
		});

		$('#inputNoKartuDonor').inputmask({
			mask: "9",
			repeat: "9",
			oncomplete: function (e) {
				var $this = $(this)
						, noKartu = $this.val()
						;

				ajaxLoadDataPendonorById(noKartu);
			},
			onKeyDown: function (event, buffer, caretPos, opts) {
				var $this = $(this)
						, noKartu = $this.val()
						;

				// enter
				if (event.keyCode == '13') {

					if (noKartu) {
						ajaxLoadDataPendonorById(noKartu);
					}
				}
			}
		});

		$('.noHpMasked').inputmask({
			mask: "9",
			repeat: "15",
			greedy: false
		});

		$('#inputTanggalLahir').inputmask({
			mask: "d-m-y",
			oncomplete: function (e) {
				var $this = $(this)
						, tanggalLahir = $this.val()
						;

				$('#inputUmurDonor').val(calcAge(tanggalLahir));
			}
		});

		$('#inputNoKartuDonor').focus();

		$(document).on('change', '#selectPropinsi', function () {
			var $this = $(this)
					, val = $this.val()
					;
			ajaxSetKotaByProp(val, '', function () {

				var kota = $('#selectKotaKabupaten option:first').val();
				ajaxSetKecamatanByKota(kota, '', function () {

					var kecamatan = $('#selectKecamatan option:first').val();
					ajaxSetKelurahanByKecamatan(kecamatan);
				});
			});
		});

		$(document).on('change', '#selectKotaKabupaten', function () {
			var $this = $(this)
					, val = $this.val()
					;

			ajaxSetKecamatanByKota(val, '', function () {

				var kecamatan = $('#selectKecamatan option:first').val();
				ajaxSetKelurahanByKecamatan(kecamatan);
			});
		});

		$(document).on('change', '#selectKecamatan', function () {
			var $this = $(this)
					, val = $this.val()
					;

			ajaxSetKelurahanByKecamatan(val);
		});

		$(document).on('changeDate', '#dateTanggalLahir', function () {
			var $this = $(this)
					;

			var umur = calcAge($this.find('input#inputTanggalLahir').val());
			$('#inputUmurDonor').val(umur);
		});
	}); // end of document ready

	function ajaxLoadDataPendonorById(noKartu) {
		$.ajax({
			url: '<?php echo site_url('uptd/trans_reg_donor/load_data_pendonor_by_id'); ?>',
			type: 'post',
			dataType: 'json',
			data: {
				no_kartu: noKartu
			},
			beforeSend: function () {
				showLoadingNotification("Sedang memuat data. Mohon tunggu..");
			},
			success: function (response) {
				if (response.status) {
					clearFields('frmRegDonor');
					disableForm('frmRegDonor');
					// set data
					setDataToFrmRegDonor(response.data);

					$('#tblLoadingAnimation').show();
					$tblDaftarRiwayatDonor.ajax.reload(function (response) {
						if (!response.status) {
							toastr.error(response.msg);
						}
						$tblDaftarRiwayatDonor.columns.adjust();
						$('#tblLoadingAnimation').hide();
					});
				} else {
					$('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
					bootbox.alert(response.msg);
				}
			},
			error: function () {
				bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
			},
			complete: function () {
				hideLoadingNotification();
			}
		});
	}

	function initFormPenelusuranDonor() {
		$('#inputNoKartuDonor').prop('readonly', true);
		$('#inputNoKartuDonor').prop('disabled', true);
		clearFields('frmRegDonor');
		$('.date-masked', '#frmRegDonor').val(getServerDate());
		disableForm('frmRegDonor');
		resetValidationForm('frmRegDonor');

		$('#cbWargaNegaraI').prop('checked', true);
		$('#selectNegara').val('62');
	}

	function ajaxSetKotaByProp(propVal, setKota, doneCallback) {

		if (typeof doneCallback === 'undefined') {
			doneCallback = function () {
				hideLoadingNotification();
			};
		}

		$.ajax({
			url: '<?php echo site_url('uptd/trans_reg_donor/set_kota_kab_by_propinsi'); ?>',
			type: 'post',
			dataType: 'json',
			data: {
				id: propVal
			},
			beforeSend: function () {

			},
			success: function (response) {

				$('#selectKotaKabupaten').html(jsonToOptions(response, setKota));
			},
			error: function () {
				bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
			},
			complete: doneCallback
		});
	}

	function ajaxSetKecamatanByKota(kotaVal, setKecamatan, doneCallback) {

		if (typeof doneCallback === 'undefined') {
			doneCallback = function () {
				hideLoadingNotification();
			};
		}

		$.ajax({
			url: '<?php echo site_url('uptd/trans_reg_donor/set_kecamatan_by_kota'); ?>',
			type: 'post',
			dataType: 'json',
			data: {
				id: kotaVal
			},
			beforeSend: function () {

			},
			success: function (response) {

				$('#selectKecamatan').html(jsonToOptions(response, setKecamatan));
			},
			error: function () {
				bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
			},
			complete: doneCallback
		});
	}

	function ajaxSetKelurahanByKecamatan(kecamatanVal, setKelurahan, doneCallback) {

		if (typeof doneCallback === 'undefined') {
			doneCallback = function () {
				hideLoadingNotification();
			};
		}

		$.ajax({
			url: '<?php echo site_url('uptd/trans_reg_donor/set_kelurahan_by_kecamatan'); ?>',
			type: 'post',
			dataType: 'json',
			data: {
				id: kecamatanVal
			},
			beforeSend: function () {

			},
			success: function (response) {

				$('#selectKelurahan').html(jsonToOptions(response, setKelurahan));
			},
			error: function () {
				bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
			},
			complete: doneCallback
		});
	}

	function setDataToFrmRegDonor(data) {

		$('#inputNoKartuDonor').prop('readonly', true);

		$('#tmcpId').val(data.tr_id_periksa_darah);
		$('#inputNoKartuDonor').val(data.no_kartu);
		$('#inputNamaDonor').val(data.nama_donor);

		if (data.jenis_kelamin == 'L') {
			$('#cbJenisKelaminL').prop('checked', true);
		} else {
			$('#cbJenisKelaminP').prop('checked', true);
		}

		$('#selectGolongandarah').val(data.golongan_darah_kode);
		$('#selectAgama').val(data.agama_kode);
		$('#inputTempatLahir').val(data.tempat_lahir);
		$('#inputTanggalLahir').val(data.tgl_lahir);
		$('#inputUmurDonor').val(data.umur);

		if (data.status_warga_negara == '0') {
			$('#cbWargaNegaraI').prop('checked', true);
		} else {
			$('#cbWargaNegaraA').prop('checked', true);
		}

		$('#selectNegara').val(data.negara_kode);
		$('#inputNoIdentitas').val(data.no_identitas);
		$('#txtAlamatRumah').val(data.alamat);
		$('#inputRt').val(data.rt);
		$('#inputRw').val(data.rw);
		$('#inputKodePos').val(data.kode_pos);
		$('#selectPropinsi').val(data.propinsi_kode);

		ajaxSetKotaByProp(data.propinsi_kode, data.kota_kode);
		ajaxSetKecamatanByKota(data.kota_kode, data.kecamatan_kode);
		ajaxSetKelurahanByKecamatan(data.kecamatan_kode, data.kelurahan_kode);

		$('#selectPekerjaan').val(data.pekerjaan_kode);
		$('#inputNoHp').val(data.no_hp);

		$('#inputTglDaftar').val(data.tgl_reg_kunjungan);
		$('#selectGolonganDarahPeriksa').val(data.golongan_darah_periksa_kode);
	}
</script> 