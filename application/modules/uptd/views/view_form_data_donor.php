<style>
    .input-prepend .left-col {
        width: 100px;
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
    .select2-container .select2-choice {
        height: 19px;
        line-height: 19px;
    }
    .select2-container .select2-choice abbr {
        top: 2px;
    }
    .select2-container .select2-choice div {
        top: -4px;
        height: 24px;
    }

</style>

<form id="frmRegDonor" class="form-inline">

    <!-- left column -->
    <div class="span3">
        <input type="hidden" id="aksi" name="aksi" class="input-small">
        <input type="hidden" id="tmcpId" name="tmcpId" class="input-small">
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="inputTglDaftar">Tanggal Registrasi</label>
            </span>
            <input id="inputTglDaftar" type="text" name="tglDaftar" class="input-date">
            <input id="idRegisterOnline" type="hidden" name="idRegisterOnline" class="input-small">
            <input id="idAgendaDonor" type="hidden" name="idAgendaDonor" class="input-small">
            <input id="idKelDonorDarah" type="hidden" name="idKelDonorDarah" class="input-small">
            <input id="lokasiAgendaUPTD" type="hidden" name="lokasiAgendaUPTD" class="input-small">
        </div>
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="inputNoKartuDonor">No. Kartu Donor</label>
            </span>
            <input id="inputNoKartuDonor" type="text" name="noKartuDonor" class="input-medium" style="width: 100px">
        </div>
        <button id="btnRegBaru" type="button" class="btn btn-success" style="margin-top: -2px;"><i class="fa fa-lg fa-user"></i> Baru</button>
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="cbWargaNegaraI">Kewarganegaraan</label>
            </span>
            <label class="checkbox">
                <input id="cbWargaNegaraI" type="radio" name="wargaNegara" value="0" checked> WNI
            </label>
            <label class="checkbox">
                <input id="cbWargaNegaraA" type="radio" name="wargaNegara" value="1"> WNA
            </label>
        </div>
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="inputNoIdentitas" id=indentitaslabel>No. KTP / SIM</label>
            </span>
            <input id="inputNoIdentitas" type="text" name="noIdentitas" required style="width: 190px">
        </div>
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="inputNamaDonor">Nama Donor</label>
            </span>
            <input id="inputNamaDonor" type="text" name="namaDonor" required style="width: 190px">
        </div>
        
        <div class="input-prepend">
            <span class="add-on left-col">
                <label>Jenis Kelamin</label>
            </span>
            <label class="checkbox">
                <input id="cbJenisKelaminL" type="radio" name="jenisKelamin" value="L" checked> Laki-laki
            </label>
            <label class="checkbox">
                <input id="cbJenisKelaminP" type="radio" name="jenisKelamin" value="P"> Perempuan
            </label>
        </div>

        

        

        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="inputTempatLahir">Tempat Lahir</label>
            </span>
            <input id="inputTempatLahir" type="text" name="tempatLahir" style="width: 190px">
        </div>

        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="inputTanggalLahir">Tanggal Lahir</label>
            </span>
            <div id="dateTanggalLahir" class="input-append date">
                <input type="text" id="inputTanggalLahir" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalLahir" data-placement="bottom">
                <span class="add-on">
                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                </span>
            </div>
        </div>

        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="inputUmurDonor">Umur</label>
            </span>
            <input id="inputUmurDonor" type="text" name="umurDonor" class="input-date" readonly>
        </div>


       

    </div>

    <!-- middle column -->
     
    <div class="span3">
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="selectGolonganDarah">Golongan Darah</label>
            </span>
            <?php showDropdownGolongandarah('name="golonganDarah" id="selectGolongandarah" class="input-date" required style="width: 100px"'); ?>
            <select name="golonganDarahRhesus" id="selectGolongandarahRhesus"   style="width: 100px">
                <option value="">...</option>
                <option value="1">Positif</option>
                <option value="2">Negatif</option>
            </select>
        </div>
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="inputUmurDonor">Agama</label>
            </span>
            <?php showDropdownAgama('name="agama" id="selectAgama" class="input-small" required style="width: 200px"'); ?>
        </div>
        
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="selectNegara">Negara</label>
            </span>
            <?php showDropdownReferensiNegara('name="negara" id="selectNegara" style="width: 200px"'); ?>
        </div>
        
        <div class="input-prepend">
            <span class="add-on left-col add-on-textarea">
                <label for="txtAlamatRumah">Alamat Rumah</label>
            </span>
            <textarea id="txtAlamatRumah" name="alamatRumah" class="add-on-textarea-body" style="width: 190px"></textarea>
        </div>
        <div class="row-fluid" style="margin-left: 115px;">
            <div class="span3">
                <div class="input-prepend">
                    <span class="add-on">
                        <label for="inputRt">RT</label>
                    </span>
                    <input id="inputRt" type="text" name="rt" class="input-date integer-masked" style="width: 35px">
                </div>
            </div>
            <div class="span3">
                <div class="input-prepend">
                    <span class="add-on">
                        <label for="inputRw">RW</label>
                    </span>
                    <input id="inputRw" type="text" name="rw" class="input-date integer-masked" style="width: 35px">
                </div>
            </div>
        </div>
        <div class="input-prepend after-fluid-area">
            <span class="add-on left-col">
                <label for="inputKodePos">Kode Pos</label>
            </span>
            <input id="inputKodePos" type="text" name="kodePos" class="integer-masked" style="width: 190px">
        </div>
        <div class="input-prepend">
            <span class="add-on left-col add-on-textarea">
                <label for="txtCatatanPendonor">Catatan Pendonor</label>
            </span>
            <textarea id="txtCatatanPendonor" name="catatanPendonor" class="add-on-textarea-body" style="width: 190px"></textarea>
        </div>
    </div>

    <!-- right column -->
    <div class="span3">
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="selectPropinsi">Propinsi</label>
            </span>
            <?php showDropdownReferensiPropinsi('id="selectPropinsi" name="propinsi" required style="width: 200px"'); ?>
        </div>
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="selectKotaKabupaten">Kota/Kabupaten</label>
            </span>
            <select id="selectKotaKabupaten" type="text" name="kotaKabupaten" style="width: 200px"></select>
        </div>
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="selectKecamatan">Kecamatan</label>
            </span>
            <select id="selectKecamatan" type="text" name="kecamatan" style="width: 200px"></select>
        </div>
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="selectKelurahan">Kelurahan</label>
            </span>
            <select id="selectKelurahan" type="text" name="kelurahan" style="width: 200px"></select>
        </div>
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="selectPekerjaan">Pekerjaan</label>
            </span>
            <?php showDropdownReferensiPekerjaan('id="selectPekerjaan" name="pekerjaan" required style="width: 200px"'); ?>
        </div>
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="inputNoHp">No. HP</label>
            </span>
            <input id="inputNoHp" type="text" name="noHp" class="noHpMasked" style="width: 190px">
        </div>
        <div class="input-prepend">
            <span class="add-on left-col">
                <label for="selectPegawai">Nama Petugas</label>
            </span>
            <input type="hidden" id="selectPegawai" type="text" name="selectpegawai" style="width: 200px">
        </div>
        <div class="row-fluid">
            <div class="span3">
                <span class="label label-default" id="spanStatusCekal">Status Cekal</span>
                <!-- <input type="checkbox" id="inputStatusCekal" disabled> -->
            </div>
            <div class="span7">
                <span class="label label-default" id="spanSkriningReaktif">Skrining Reaktif</span>
                <!-- <span id="reaktifNama" class="label label-success"></span> -->
            </div>
        </div>
    </div>
</form>
<form id="frmUpload" class="form-inline">
    <div class="span3" style="margin-left: 30px;">
        <div style="padding: 0px 5px;  display: inline-block; position: relative;">
          <div style="height: 116px; width: 86px; margin: auto; background: #CACACA; overflow-y: hidden;">
            <img id="imgFoto" src="<?php echo site_url('uptd/trans_reg_donor/loadfoto') ?>" alt="" width="100%" height="auto">
          <canvas id="imgFotoPreview" height="115" width="87" style="position: absolute; left: 10px; top: 10px;"></canvas>
          </div>
        </div>
        <div style="margin-left:5px;">
            <input type="file" id="photo" name="photo" accept=".png, .jpg, .jpeg">
            <br>
            <input type="hidden" id="textNoKartuUpload" name="textNoKartuUpload">
            <button id="btnCariRiwayatDonor" type="button" class="btn btn-primary" ><i class="fa fa-lg fa-user"></i>&nbsp&nbspInfo Riwayat Pendonor</button>
            <button id="btnCetakFormDonor" type="button" class="btn btn-primary btn-sm"> <i class="fa fa-print"></i><span class="d-none d-sm-inline-block"> Cetak Form </span></button>
            <!-- <input type="text" id="tempFoto" name="tempfoto"> -->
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

        // Initialize Select2 for pegawai (v3.x API)
        $('#selectPegawai').select2({
            placeholder: 'Pilih Pegawai...',
            allowClear: true,
            width: '200px',
            minimumInputLength: 0,
            ajax: {
                url: '<?php echo site_url('uptd/trans_reg_donor/get_nama_pegawai_select2'); ?>',
                dataType: 'json',
                data: function (term, page) {
                    return {
                        search: term,
                        page: page || 1
                    }
                },
                results: function (data, page) {
                    return {results: data.results};
                }
            },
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

        $(document).on('change', '#inputNoIdentitas', function () {
            var $this = $(this)
                    , noIdentitas = $this.val()
                    ;
            var isWni = $('#cbWargaNegaraI').is(':checked');
            // Validasi hanya angka dan minimal 16 digit
            if (noIdentitas && isWni) {
                if (!/^\d+$/.test(noIdentitas)) {
                    bootbox.alert('No. KTP / SIM harus berisi angka saja', function(){
                        $this.focus();
                        $this.val('');
                    });
                    return false;
                }
                if (noIdentitas.length < 16) {
                    bootbox.alert('No. KTP / SIM harus minimal 16 digit', function(){
                        $this.focus();
                    });
                    return false;
                }
            }

            // Cek duplikasi data pendonor
            if (noIdentitas) {
                $.ajax({
                    url: '<?php echo site_url('uptd/trans_reg_donor/check_duplicate_donor'); ?>',
                    type: 'post',
                    dataType: 'json',
                    data: {
                        nik: noIdentitas
                    },
                    success: function (response) {
                        if (response.status && response.is_duplicate) {
                            bootbox.alert('Data pendonor dengan No. Identitas ini sudah terdaftar', function(){
                                $this.focus();
                            });
                        }
                    },
                    error: function () {
                        console.log("Error checking duplicate donor data");
                    },
                    complete: function () {

                    }
                });
            }
        });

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

        $(document).on('click', '#btnRegBaru', function () {
            initRegBaru();
            $('#btnUbah').prop('disabled', true);
        });

        $(document).on('changeDate', '#dateTanggalLahir', function () {
            var $this = $(this)
                    ;

            var umur = calcAge($this.find('input#inputTanggalLahir').val());
            $('#inputUmurDonor').val(umur);
        });

        $(document).on('click', '#cbWargaNegaraI', function () {
            $("#indentitaslabel").text("No. KTP / SIM");
            $('#inputNoIdentitas').val('');
        });

        $(document).on('click', '#cbWargaNegaraA', function () {
            $("#indentitaslabel").text("No. Passpor");
            $('#inputNoIdentitas').val('');
        });

        $(document).on('click', '#btnCariRiwayatDonor', function () {
            $('#mdlRiwayatDonor').modal('show');
            showLoadingNotification();
            $tblDaftarRiwayatDonor.ajax.reload(function () {
                $tblDaftarRiwayatDonor.columns.adjust();
                hideLoadingNotification();
            });
        });
        $(document).on('click', '#btnCetakFormDonor', function () {
            let trIdPeriksaDarah = $('#tmcpId').val().trim();
            if(!trIdPeriksaDarah){trIdPeriksaDarah =0; }
            let donorOnlineId = $('#idRegisterOnline').val().trim();
            if(!donorOnlineId){donorOnlineId =0; }
            bootbox.dialog("Pilih jenis kertas untuk dicetak:", [
                {
                    "label": "A4",
                    "class": "btn-primary",
                    "callback": function() {
                        var urldownload = "<?php echo site_url('uptd/trans_pemeriksaan_dokter/print_bukti_registrasi/') ?>".trim()  + trIdPeriksaDarah + "/" + donorOnlineId+ "/a4/true";
                        window.open(urldownload, '_blank', 'width=800,height=600,location=no,menubar=no,status=no,titlebar=no,resizable=no');
                    }
                },
                {
                    "label": "80 mm",
                    "class": "btn-primary",
                    "callback": function() {
                        var urldownload = "<?php echo site_url('uptd/trans_pemeriksaan_dokter/print_bukti_registrasi/') ?>".trim()  + trIdPeriksaDarah + "/" + donorOnlineId+ "/80mm/true";
                        window.open(urldownload, '_blank', 'width=800,height=600,location=no,menubar=no,status=no,titlebar=no,resizable=no');
                    }
                },
                {
                    "label": "MU ver 80 mm ",
                    "class": "btn-primary",
                    "callback": function() {
                        var urldownload = "<?php echo site_url('uptd/trans_pemeriksaan_dokter/print_bukti_registrasi/') ?>".trim()  + trIdPeriksaDarah + "/" + donorOnlineId+ "/MU80mm/true";
                        window.open(urldownload, '_blank', 'width=800,height=600,location=no,menubar=no,status=no,titlebar=no,resizable=no');
                    }
                }
            ], {
                "header": "Cetak Form"
            });
        });
    }); // end of document ready

    // Load data pendonor by No Kartu Donor
    // no_kartu: No Kartu Donor yang akan dicari datanya || atau NIK (as part of object properties)
    // tipeLoadKunjungan (optional):
    // true = ingin menampilkan data kunjungan saja tanpa perlu validasi, 
    // false = ingin registrasi kunjungan ulang/registrasi baru
    function ajaxLoadDataPendonorById(params, tipeLoadKunjungan, data) {
        let postData = {};
        if (typeof params.nik !== 'undefined') {
            postData = {
                nik: params.nik
            };
        } else {
            postData = {
                no_kartu: params
            };
        }

        $.ajax({
            url: '<?php echo site_url('uptd/trans_reg_donor/load_data_pendonor_by_id'); ?>',
            type: 'post',
            dataType: 'json',
            data: postData,
            beforeSend: function () {
                $('#inputNoKartuDonor').blur();
                showLoadingNotification("Sedang memuat data. Mohon tunggu..");
            },
            success: function (response) {
                console.log(response)
                console.log('2')
                if (response.status) {
                    if (response.kunjungan_ulang) {
                        clearFields('frmRegDonor');
                        $('#photo').val('');
                        disableForm('frmRegDonor');
                        clearFields('frmUpload');
                        disableForm('frmUpload');

                        $('#selectPegawai').select2('enable', false);

                        // enable btn
                        $('#btnUbah').prop('disabled', false);
                        $('#btnCariRiwayatDonor').prop('disabled', false);
                        $('#btnCetakFormDonor').prop('disabled', false);
                        $('#btnSimpan').prop('disabled', false);
                        if (typeof tipeLoadKunjungan !== 'undefined') {
                            if (tipeLoadKunjungan) {
                                $('#btnSimpan').prop('disabled', true);

                            }
                        }

                        // set data
                        setDataToFrmRegDonor(response.data, tipeLoadKunjungan);

                    } else {
                        if(typeof data !== 'undefined') {

                            // set data dari data pendaftar online
                            initRegBaru();
                            $('#btnUbah').prop('disabled', true);
                            $('#btnSimpan').prop('disabled',false);
                            $('#btnCariRiwayatDonor').prop('disabled',true);
                            setDataToFrmRegDonor(data, tipeLoadKunjungan);
                        } else {
                            bootbox.confirm(response.msg, function (confirm) {
                                if (confirm) {
                                    initRegBaru();
                                    // enable btnSimpan
                                    $('#btnSimpan').prop('disabled', false);
                                } else {
                                    // disabled btnSimpan
                                    $('#btnSimpan').prop('disabled', true);
                                }
                            });
                        }
                    }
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

    function initFormRegDonor() {
        $('#inputNoKartuDonor').prop('readonly', false);
        $('#inputNoKartuDonor').prop('disabled', false);
        $('#btnRegBaru').prop('disabled', false);
        clearFields('frmRegDonor');
        $('.date-masked', '#frmRegDonor').val(getServerDate());
        disableForm('frmRegDonor', '#inputTglDaftar, #inputNoKartuDonor, [type="button"]');
        clearFields('frmUpload');
        disableForm('frmUpload');
        $('#inputTglDaftar').val(getServerDate());
        $('#inputTglDaftar').prop('disabled', false);
        resetValidationForm('frmRegDonor');
        $('#inputNoKartuDonor').focus();
        $('#btnSimpan').prop('disabled', true);
        $('#btnUbah').prop('disabled', true);
        $('#cbWargaNegaraI').prop('checked', true);
        $('#selectNegara').val('62');
        $("#indentitaslabel").text("No. KTP / SIM");
        // $('#inputStatusCekal').prop('checked', false);
        $('#spanStatusCekal').removeClass('label-important');
        $('#spanStatusCekal').addClass('label-default');
        // $('#reaktifNama').text('Tidak Ada');
        // $('#reaktifNama').removeClass('label-important');
        // $('#reaktifNama').addClass('label-success');
        $('#spanSkriningReaktif').removeClass('label-important');
        $('#spanSkriningReaktif').addClass('label-default');
        $('#photo').val('');

        $('#selectPegawai').select2('val', '');
        $('#selectPegawai').select2('enable', false);

        $('#aksi').val('create');
    }

    function initRegBaru() {
        $('#inputNoKartuDonor').prop('readonly', true);
        clearFields('frmRegDonor');
        clearFields('frmUpload');
        $('.date-masked', '#frmRegDonor').val(getServerDate());
        $('#inputTglDaftar').val(getServerDate());
        enableForm('frmRegDonor');
        enableForm('frmUpload');
        // $('#inputStatusCekal').prop('disabled', true);

        resetValidationForm('frmRegDonor');
        $('#inputNoIdentitas').focus();
        $('#btnSimpan').prop('disabled', false);
        $('#btnUbah').prop('disabled', false);
        $('#cbWargaNegaraI').prop('checked', true);
        $("#indentitaslabel").text("No. KTP / SIM");
        $('#selectNegara').val('62');

        // $('#inputStatusCekal').prop('checked', false);
        $('#spanStatusCekal').removeClass('label-important');
        $('#spanStatusCekal').addClass('label-default');
        // $('#reaktifNama').text('Tidak Ada');
        // $('#reaktifNama').removeClass('label-important');
        // $('#reaktifNama').addClass('label-success');
        $('#spanSkriningReaktif').removeClass('label-important');
        $('#spanSkriningReaktif').addClass('label-default');
        $('#btnCariRiwayatDonor').prop('disabled',true);

        $('#selectPegawai').select2('val', '');
        $('#selectPegawai').select2('enable', true);
        $('#frmRegDonor').find('select>option').prop('disabled',false)
        $('#aksi').val('create');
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

    function setDataToFrmRegDonor(data, tipeLoadKunjungan) {

        // Validate data object
        if (!data || typeof data !== 'object') {
            console.error('setDataToFrmRegDonor: Invalid data object');
            return;
        }

        $('#inputNoKartuDonor').prop('readonly', true);
        $('#inputNoKartuDonor').focus();

        if(typeof data.idRegisterOnline !== 'undefined' && data.idRegisterOnline) {
            $('#idRegisterOnline').val(data.idRegisterOnline || '');
            $('#lokasiAgendaUPTD').val(data.lokasiAgendaUPTD || '');
            $('#idKelDonorDarah').val(data.idKelDonorDarah || '');
            $('#idAgendaDonor').val(data.kegiatanAgendaUPTD || '');
        }

        $('#tmcpId').val(data.tr_id_periksa_darah || '');
        $('#inputNoKartuDonor').val(data.no_kartu || '');
        $('#inputNamaDonor').val(data.nama_donor || '');

        if (data.jenis_kelamin == 'L') {
            $('#cbJenisKelaminL').prop('checked', true);
        } else if(data.jenis_kelamin == 'P'){
            $('#cbJenisKelaminP').prop('checked', true);
        } else {
            $('#cbJenisKelaminL').prop('checked', false);
            $('#cbJenisKelaminP').prop('checked', false);
        }

        $('#selectGolongandarah').val(data.golongan_darah_kode || '');
        $('#selectGolongandarahRhesus').val(data.rhesus_kode || '');
        $('#selectAgama').val(data.agama_kode || '');
        $('#inputTempatLahir').val(data.tempat_lahir || '');
        $('#inputTanggalLahir').val(data.tgl_lahir || '');
        $('#inputUmurDonor').val(data.umur || '');

        if (data.status_warga_negara == '0') {
            $('#cbWargaNegaraI').prop('checked', true);
            $("#indentitaslabel").text("No. KTP / SIM");
        } else if (data.status_warga_negara == '1') {
            $('#cbWargaNegaraA').prop('checked', true);
            $("#indentitaslabel").text("No. Passpor");
        } else {
            $('#cbWargaNegaraI').prop('checked', true);
            $("#indentitaslabel").text("No. KTP / SIM");
        }

        if(data.negara_kode){
            $('#selectNegara').val(data.negara_kode);
        }else{
            $('#selectNegara').val('62');
        }
        $('#inputNoIdentitas').val(data.no_identitas || '');
        $('#txtAlamatRumah').val(data.alamat || '');
        $('#txtCatatanPendonor').val(data.catatan_pendonor || '');
        $('#inputRt').val(data.rt || '');
        $('#inputRw').val(data.rw || '');
        $('#inputKodePos').val(data.kode_pos || '');
        $('#selectPropinsi').val(data.propinsi_kode || '');

        ajaxSetKotaByProp(data.propinsi_kode || '', data.kota_kode || '');
        ajaxSetKecamatanByKota(data.kota_kode || '', data.kecamatan_kode || '');
        ajaxSetKelurahanByKecamatan(data.kecamatan_kode || '', data.kelurahan_kode || '');

        $('#selectPekerjaan').val(data.pekerjaan_kode || '');
        
        // Set pegawai value using Select2 v3.x API
        if (data.namapegawai && data.nama_petugas_lengkap) {
            $('#selectPegawai').select2('data', { id: data.namapegawai, text: data.nama_petugas_lengkap });
        } else {
            // Clear selection
            $('#selectPegawai').select2('val', '');
        }
        
        $('#inputNoHp').val(data.no_hp || '');

        if (data.reaktif_kode) {
            // $('#reaktifNama').text(data.reaktifNama);
            // $('#reaktifNama').removeClass('label-success');
            // $('#reaktifNama').addClass('label-important');
            $('#spanSkriningReaktif').removeClass('label-default');
            $('#spanSkriningReaktif').addClass('label-important');
        } else {
            // $('#reaktifNama').text('Tidak Ada');
            // $('#reaktifNama').removeClass('label-important');
            // $('#reaktifNama').addClass('label-success');
            $('#spanSkriningReaktif').removeClass('label-important');
            $('#spanSkriningReaktif').addClass('label-default');
        }

        if (data.status_cekal && data.status_cekal.match(/1/g)) {
            // $('#inputStatusCekal').prop('checked', true);
            $('#spanStatusCekal').removeClass('label-default');
            $('#spanStatusCekal').addClass('label-important');
            if (!tipeLoadKunjungan) {
                bootbox.alert('Ditemukan status cekal pada pendonor. Registrasi tidak dapat dilakukan.');
                $('#btnSimpan').prop('disabled', true);
            }
        } else {
            // $('#inputStatusCekal').prop('checked', false);
            $('#spanStatusCekal').removeClass('label-important');
            $('#spanStatusCekal').addClass('label-default');

            if (data.penangguhan_permanen_kode) {
                bootbox.alert('Ditemukan status penangguhan donor permanen pada pendonor. Registrasi tidak dapat dilakukan.');
                $('#btnSimpan').prop('disabled', true);
            } else if (data.penangguhan_sementara_kode) {
                bootbox.confirm('Penangguhan donor sementara belum mencapai ' + data.penangguhan_sementara_durasi + ' terhitung mulai dari tanggal penangguhan ' + data.penangguhan_sementara_tgl_reg + ' karena ' + data.penangguhan_sementara_nama + ' - ' + data.penangguhan_sementara_ket + '. Apakah pendonor tetap akan diregistrasikan?', function (confirm) {
                    if (confirm) {
                        if (data.status_interval_waktu_donor == '0') {
                            if (!tipeLoadKunjungan) {
                                var statusCekal = '';
                                if (data.status_cekal) {
                                    statusCekal = data.status_cekal;
                                }
                                if (!statusCekal.match(/1/g)) {
                                    bootbox.confirm("Interval waktu donor belum mencapai " + <?php echo INTERVAL_HARI_DONOR; ?> + " hari terhitung dari tanggal donor terakhir (" + data.tgl_terima_darah + "). Apakah pendonor tetap akan diregistrasikan?", function (confirm) {
                                        if (confirm) {
                                            $('#btnSimpan').prop('disabled', false);
                                        } else {
                                            $('#btnSimpan').prop('disabled', true);
                                        }
                                    });
                                }
                            }
                        } else {
                            $('#btnSimpan').prop('disabled', false);
                        }
                    } else {
                        $('#btnSimpan').prop('disabled', true);
                    }
                });
            } else {
                if (data.status_interval_waktu_donor == '0') {
                    if (!tipeLoadKunjungan) {
                        var statusCekal = '';
                        if (data.status_cekal) {
                            statusCekal = data.status_cekal;
                        }
                        if (!statusCekal.match(/1/g)) {
                            bootbox.confirm("Interval waktu donor belum mencapai " + <?php echo INTERVAL_HARI_DONOR; ?> + " hari terhitung dari tanggal donor terakhir (" + data.tgl_terima_darah + "). Apakah pendonor tetap akan diregistrasikan?", function (confirm) {
                                if (confirm) {
                                    $('#btnSimpan').prop('disabled', false);
                                } else {
                                    $('#btnSimpan').prop('disabled', true);
                                }
                            });
                        }
                    }
                }
            }
        }

        if (!tipeLoadKunjungan) {
            $('#inputTglDaftar').prop('disabled', false);
            $('#inputTglDaftar').val(getServerDate());
        } else {
            $('#inputTglDaftar').val(data.tgl_reg_kunjungan);
        }
        $('#selectGolonganDarahPeriksa').val(data.golongan_darah_periksa_kode);

        // donor suspect
        if(data.jenis_donor == '3') {
            if (!tipeLoadKunjungan) {
                bootbox.alert('Donor <i>suspect</i>, harap menjadi perhatian.');
            }
        }

        var namafoto = data.filephoto;
    $.ajax({
        url: '<?php echo site_url('uptd/trans_reg_donor/loadfoto2'); ?>',
        type: 'POST',
        data: {namafoto:namafoto},
        success: function (result) {
            $('#imgFoto').attr('src','data:image/png;base64,' + result);
        }
    });

        // set aksi
        $('#aksi').val('create');
    }

    /*function optionsPegawai(optionsData) {
            html = '';
            $.each(optionsData, function (i, v) {
                    html += '<option value="' + v.pegawaiKode + '">' + v.pegawaiText + '</option>';
            });
            return html;
    }
    
    function getPegawaiByUnit() {
            var idUnit = $selectUnitKerja.val();
            if (idUnit != '') {
                $.ajax({
                    url: "<?php //echo site_url('sdm/trans_status_shift_absensi/getPegawaiByUnit'); ?>",
                    type: "post",
                    dataType: 'json',
                    data: {
                        idUnit: idUnit,
                        tglAwal: $('#inputTanggalAwal').val(),
                        tglAkhir: $('#inputTanggalAkhir').val()	
                    },
                    success: function (response) {
                        $selectPegawai.empty();
                        $selectPegawai.html(optionsPegawai(response.dataPegawai));
                        $selectPegawai.val(tmpSelectedPegawai);
                    },
                });
            }
    }*/
</script>