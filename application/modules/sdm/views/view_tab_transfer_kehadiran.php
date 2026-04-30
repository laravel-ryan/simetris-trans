<!--<fieldset>-->
<style>
    @-webkit-keyframes toggleColor {
        0%{opacity:0.25;}
        50%{opacity:1;}
        100%{opacity:0.25;}
    }
    @-moz-keyframes toggleColor {
        0%{opacity:0.25;}
        50%{opacity:1;}
        100%{opacity:0.25;}
    }
    @-o-keyframes toggleColor {
        0%{opacity:0.25;}
        50%{opacity:1;}
        100%{opacity:0.25;}
    }
    @keyframes toggleColor {
        0%{opacity:0.25;}
        50%{opacity:1;}
        100%{opacity:0.25;}
    }

    .blinkHeader {
        -webkit-animation: toggleColor 1.25s infinite;
        -moz-animation: toggleColor 1.25s infinite;
        -o-animation: toggleColor 1.25s infinite;
        animation: toggleColor 1.25s infinite;
    }
</style>
<legend>Data Presensi Pegawai</legend>
<div class="row-fluid">
    <div class="span6">
        <table class="bordered">     
            <tr>
                <td>
                    <input type="radio" id="radTipePeriodeBulanTransfer" name="tipePeriode" checked>
                </td>
                <td><label for="radTipePeriodeBulanTransfer">Bulan</label></td>
                <td>
                    <select class="input-medium" id="selectBulanAwalTransfer" name="bulanAwal">
                        <option value="01">Januari</option>
                        <option value="02">Februari</option>
                        <option value="03">Maret</option>
                        <option value="04">April</option>
                        <option value="05">Mei</option>
                        <option value="06">Juni</option>
                        <option value="07">Juli</option>
                        <option value="08">Agustus</option>
                        <option value="09">September</option>
                        <option value="10">Oktober</option>
                        <option value="11">November</option>
                        <option value="12">Desember</option>
                    </select>
                    <select id="selectTahunAwalTransfer" name="tahunAwal" style="width: 126px;">
                        <?php echo $optionTahun; ?>
                    </select>
                </td>
                <td rowspan="2" style="padding-bottom: 5px;">
                    <button type="button" id="btnSubmitTransfer" class="btn btn-primary" style="height: 52px;"><i class="fa fa-lg fa-upload"></i>&nbsp;Transfer</button>
                </td>                                   
            </tr>                            
            <tr>
                <td>
                    <input type="radio" id="radTipePeriodeTanggalTransfer" name="tipePeriode">
                </td>
                <td><label for="radTipePeriodeTanggalTransfer">Tanggal</label></td>
                <td style="width: 300px">
                    <div id="dateTanggalAwal" class="input-append date">
                        <input class="input-small date-masked" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAwal" id="inputTanggalAwal" data-placement="bottom">
                        <span class="add-on">
                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                        </span>
                    </div>
                    <span style="margin: 0px 2px 0px 2px">s/d</span>
                    <div id="dateTanggalAkhir" class="input-append date">
                        <input class="input-small date-masked" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAkhir" id="inputTanggalAkhir" data-placement="bottom">
                        <span class="add-on">
                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                        </span>
                    </div>
                </td>
            </tr>                   
        </table>
    </div>
    <div class="span6">
        <span class="right">
            <div style="display: inline;">
                <button type="button" id="btnViewDataTransferNotOk" class="btn btn-danger"><i class="fa fa-lg fa-exclamation-circle"></i> Lihat Data Not OK</button>
                <button type="button" id="btnViewDataTransferOk" class="btn btn-success" style="display: none;">Lihat Data OK</button>
            </div>
            <div class="input-prepend">
                <span class="add-on"><b>Status:</b></span>
                <select id="selectFilterIsAktif" name="filterIsAktif" style="width: 121px; margin-top: 5px;">
                    <option value="1">Aktif</option>
                    <option value="0">NonAktif</option>
                    <option value="">All</option>
                </select>
            </div>
        </span>
    </div>
</div>
<div class="span12" style="margin-left: 0px;">
    <div id="htContentTransferKehadiran"></div>
</div>
<div class="btn-group span12" style="margin: 8px 0px 0px -6px; text-align: right;">
    <!--<button type="button" id="btnTambahKehadiranManual" class="btn btn-success" data-toggle="modal" data-target="#mdlTambahKehadiranManual">Tambah Kehadiran</button>-->
    <button type="button" id="btnTambahKehadiranManual" class="btn btn-success" data-toggle="modal" data-target="#modalKonfirmasiTambahKehadiranManual"><i class="fa fa-lg fa-plus"></i> Tambah Kehadiran</button>
    <button type="button" id="btnCari" class="btn btn-info" data-toggle="modal" data-target="#mdlCariDataAbsen"><i class="fa fa-lg fa-search"></i> Cari</button>
    <button type="button" id="btnUbah" class="btn btn-warning" disabled><i class="fa fa-lg fa-edit"></i> Ubah</button>
    <button type="button" id="btnSimpan" class="btn btn-success" disabled><i class="fa fa-lg fa-save"></i> Simpan</button>
    <!--<button type="button" id="btnBatal" class="btn btn-danger" disabled>Batal</button>-->
</div>
<!--</fieldset>-->

<div id="mdlCariDataAbsen" class="modal hide fade modal-extra-width" tabindex="-1" role="dialog" aria-labelledby="mdlCariDataAbsenLabel" aria-hidden="true" data-keyboard="false">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlCariDataAbsenLabel">Cari Data Hasil Transfer Absensi</h3>
    </div>
    <div class="modal-body">
        <table>
            <tr>
                <td style="width: 100px;">Unit Kerja</td>
                <td>
                    <?php showDropdownSatkerByUserPrivilege('id="selectSatkerCariDataAbsen" name="satkerCariDataAbsen[]" style="width: 350px;"'); ?>
                </td>
                <td style="padding-left: 20px; padding-right: 5px">Nama Pegawai</td>
                <td>
                    <select id="selectPegawaiCariDataAbsen" name="pegawaiCariDataAbsen" style="width: 200px;">
                    </select>
                </td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td colspan="2">
                    <div id="dateTanggalAwalMdlCariDataAbsen" class="input-append date">
                        <input class="input-small date-masked" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAwalCariDataAbsen" id="inputTanggalAwalCariDataAbsen" data-placement="bottom">
                        <span class="add-on">
                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                        </span>
                    </div>
                    <span style="margin: 0px 2px 0px 2px">s/d</span>
                    <div id="dateTanggalAkhirMdlCariDataAbsen" class="input-append date">
                        <input class="input-small date-masked" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAkhirCariDataAbsen" id="inputTanggalAkhirCariDataAbsen" data-placement="bottom">
                        <span class="add-on">
                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                        </span>
                    </div>
                </td>
            </tr>
        </table> 
    </div>
    <div class="modal-footer">
        <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Batal</button>
        <button id="btnShowCariDataAbsen" class="btn btn-success">Cari</button>
    </div>
</div> <!--END OF MODAL-->

<!-- tag form untuk mencegah form di dalam modal hilang -->
<form>
</form>
<!-- end of form -->
<div id="mdlTambahKehadiranManual" class="modal hide fade" role="dialog" aria-labelledby="mdlTambahKehadiranManualLabel" data-backdrop="static" data-keyboard="false">
    <div class="modal-header btn-success">
        <h4 id="mdlTambahKehadiranManualLabel">Tambah Manual Data Kehadiran</h4>
    </div>
    <div class="modal-body">
        <form class="well form-horizontal" method="post" action="#" id="frmTambahKehadiranManual">
            <table>
                <tr>
                    <td style="width: 100px;">Unit Kerja</td>
                    <td>
                        <?php showDropdownSatkerByUserPrivilege('id="selectSatkerTambahKehadiranManual" name="satkerTambahKehadiranManual[]" style="width: 350px;" required'); ?>
                    </td>
                </tr>
                <tr>
                    <td>Nama Pegawai</td>
                    <td>
                        <select id="selectPegawaiTambahKehadiranManual" name="pegawaiTambahKehadiranManual" style="width: 200px;" required>
                        </select>
                    </td>
                </tr>                
                <tr>
                    <td>Tanggal</td>
                    <td colspan="2">
                        <div id="dateTanggalMdlTambahKehadiranManual" class="input-append date">
                            <input class="input-small date-masked" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalTambahKehadiranManual" id="inputTanggalTambahKehadiranManual" readonly required>
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                            </span>
                        </div>
                        <div id="loadingWaktuInOut" class="small-spinner hide"></div>
                    </td>
                </tr>
                <tr>
                    <td>Jam Datang</td>
                    <td>
                        <div id="timeJamDatangTambahKehadiranManual" class="input-append time">
                            <input type="text" id="inputJamDatangTambahKehadiranManual" name="jamDatangTambahKehadiranManual" class="time-masked input-small" data-format="hh:mm" style="top:5px">
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
                            </span>
                        </div>
                        <select id="selectAlasanDatangTambahKehadiranManual" class="alasanTambahKehadiranManual" name="alasanDatangTambahKehadiranManual" style="margin-top: 4px;" required>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Jam Pulang</td>
                    <td>
                        <div id="timeJamPulangTambahKehadiranManual" class="input-append time">
                            <input type="text" id="inputJamPulangTambahKehadiranManual" name="jamPulangTambahKehadiranManual" class="time-masked input-small" data-format="hh:mm" data-defaultDate="00:00" style="top:5px">
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
                            </span>
                        </div>
                        <select id="selectAlasanPulangTambahKehadiranManual" class="alasanTambahKehadiranManual" name="alasanPulangTambahKehadiranManual" style="margin-top: 4px;" required>
                        </select>                            
                    </td>
                </tr>
            </table>
        </form>
    </div>
    <div class="modal-footer">             
        <button type="button" id="btnSimpanTambahKehadiranManual" class="btn btn-success">Simpan</button>
        <button type="button" id="closeSetDefaultBox" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Batal</button>
    </div>
</div>

<div id="modalKonfirmasiTambahKehadiranManual" class="modal hide fade modalCustom">
    <div class="modal-header btn-info">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h3>Login Kepala Satker - Tambah Kehadiran</h3>
    </div>
    <div class="modal-body">
        <form id="formKonfirmasiTambahKehadiranManual" class="form" style="text-align: center;">
            <div class="input-prepend">
                <span class="add-on" style="margin-top: 0;">Username</span>
                <input id="inputUserKonfirmasiTambahKehadiranManual" type="text" name="username" value="" placeholder="User">
            </div>
            <div class="input-prepend">
                <span class="add-on" style="margin-top: 0;">Password</span>
                <input id="inputPasswordKonfirmasiTambahKehadiranManual" type="password" name="password" value="" placeholder="Password">
            </div>
        </form>
    </div>
    <div class="modal-footer">
        <button id="btnOkModalKonfirmasiTambahKehadiranManual" class="btn btn-success">OK</button>
        <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Batal</button>
    </div>
</div>

<div id="modalKonfirmasiHapusKehadiranManual" class="modal hide fade modalCustom">
    <div class="modal-header btn-info">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h3>Login Kepala Satker - Hapus Kehadiran</h3>
    </div>
    <div class="modal-body">
        <form id="formKonfirmasiHapusKehadiranManual" class="form" style="text-align: center;">
            <div class="input-prepend">
                <span class="add-on" style="margin-top: 0;">Username</span>
                <input id="inputUserKonfirmasiHapusKehadiranManual" type="text" name="username" value="" placeholder="User">
            </div>
            <div class="input-prepend">
                <span class="add-on" style="margin-top: 0;">Password</span>
                <input id="inputPasswordKonfirmasiHapusKehadiranManual" type="password" name="password" value="" placeholder="Password">
            </div>
        </form>
    </div>
    <div class="modal-footer">
        <button id="btnOkModalKonfirmasiHapusKehadiranManual" class="btn btn-success">OK</button>
        <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Batal</button>
    </div>
</div>

<div id="modalPreviewFoto" class="modal hide fade modalCustom">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 id="titlePreviewFoto" style="line-height: 20px;"></h4>
    </div>
    <div id="bodyPreviewFoto" class="modal-body">
    </div>
    <div class="modal-footer">
        <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
    </div>
</div>

<script>

    function transferPresensi(response, calledFrom) {
        showLoadingNotification('Sedang mengecek transfer data presensi pegawai. Mohon tunggu.');

        var unitKerja = $('#satker').val();
        var tglAwal = '',
                tglAkhir = '',
                isPeriodeTanggal = false,
                isPeriodeBulan = true,
                bulan = $('#selectBulanAwal').val(),
                tahun = $('#selectTahunAwal').val();

        if (typeof calledFrom && calledFrom == 'sinkron') {
            tglAwal = '',
                    tglAkhir = '',
                    isPeriodeTanggal = false,
                    isPeriodeBulan = true,
                    bulan = $('#selectBulanAwal').val(),
                    tahun = $('#selectTahunAwal').val()
                    ;
        } else {
            tglAwal = $('#inputTanggalAwal').val(),
                    tglAkhir = $('#inputTanggalAkhir').val(),
                    isPeriodeTanggal = $('#radTipePeriodeTanggalTransfer').is(':checked'),
                    isPeriodeBulan = $('#radTipePeriodeBulanTransfer').is(':checked'),
                    bulan = $('#selectBulanAwalTransfer').val(),
                    tahun = $('#selectTahunAwalTransfer').val()
                    ;
        }
        // SET FILTER STATUS KE ALL
        $('#selectFilterIsAktif').val('');
        $.ajax({
            url: "<?php echo site_url('sdm/transfer_kehadiran/loadTransferAbsen'); ?>",
            type: 'post',
            timeout: 300000,
            dataType: 'json',
            data: {
                idUnit: unitKerja,
                isPeriodeTanggal: isPeriodeTanggal,
                tglAwal: tglAwal,
                tglAkhir: tglAkhir,
                statusPegawai: $('#statusPegawai').val(),
                kodePegawai: $('#selectPegawai').val(),
                isPeriodeBulan: isPeriodeBulan,
                bulan: bulan,
                tahun: tahun,
                filterIsAktif: $('#selectFilterIsAktif').val()
            },
            beforeSend: function () {
                $('#btnSubmitTransfer').prop('disabled', true);
            },
            success: response,
            error: function (jqXHR) {
                console.log('statusText: ' + jqXHR.statusText);
            },
            complete: function (jqXHR) {
                $('#btnSubmitTransfer').prop('disabled', false);
                hideLoadingNotification();
            }
        });

        $('#btnUbah').prop('disabled', false);
        $('#btnBatal').prop('disabled', true);
        $('#btnSimpan').prop('disabled', true);
        $('#htContentTransferKehadiran').handsontable({readOnly: true});
    }


    $(document).ready(function () {
        var $htContentTransferKehadiran = $('#htContentTransferKehadiran'),
                $htInstanceTransferKehadiran = $htContentTransferKehadiran.handsontable('getInstance'),
                $selectUnitKerja = $('#satker'),
                $selectPegawai = $('#selectPegawai'),
                $inputTanggalAwal = $('#inputTanggalAwal'),
                $inputTanggalAkhir = $('#inputTanggalAkhir'),
                $selectFilterIsAktif = $('#selectFilterIsAktif'),
                $selectUnitKerjaCariDataAbsen = $('#selectSatkerCariDataAbsen'),
                $selectPegawaiCariDataAbsen = $('#selectPegawaiCariDataAbsen'),
                $inputTanggalAwalCariDataAbsen = $('#inputTanggalAwalCariDataAbsen'),
                $inputTanggalAkhirCariDataAbsen = $('#inputTanggalAkhirCariDataAbsen'),
                $selectUnitKerjaTambahKehadiranManual = $('#selectSatkerTambahKehadiranManual'),
                $selectPegawaiTambahKehadiranManual = $('#selectPegawaiTambahKehadiranManual'),
                $inputTanggalTambahKehadiranManual = $('#inputTanggalTambahKehadiranManual'),
                dataAbsen = [],
                dataJenisAbsen = [
                    {statusAbsenKode: 1, statusAbsenText: "IN"},
                    {statusAbsenKode: 2, statusAbsenText: "OUT"},
                ],
                dataDropdownAlasan = $.parseJSON('<?php echo $dataDropdownAlasan; ?>'),
                textDropdownAlasan = $.parseJSON('<?php echo $textDropdownAlasan; ?>'),
		gParamsHapusPresensi = {}
                ;
		
		

        /* INIT */
        $("#inputTanggalAwal, #inputTanggalAkhir").val(getServerDate());
        $('.date-masked').inputmask('d-m-y');
        $('.time-masked').inputmask('h:s', {"placeholder": "hh:mm", "oncleared": function () {
                var $this = $(this);
                $this.val('hh:mm');
            }});

        $('.time').datetimepicker({
            pickDate: false,
            pickSeconds: false,
        });

        initTableTransferKehadiran();

        var tglHariIni = getServerDate(),
                splitHariIni = tglHariIni.split('-');
        $('#selectBulanAwalTransfer').val(splitHariIni[1]);
        $('#selectTahunAwalTransfer').val(splitHariIni[2]);

        $selectFilterIsAktif.change(function (event) {
            showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');

            var unitKerja = $selectUnitKerja.val();

            $.ajax({
                url: "<?php echo site_url('sdm/transfer_kehadiran/loadAbsenNoTrans'); ?>",
                type: 'post',
                dataType: 'json',
                data: {
                    idUnit: unitKerja,
                    tglAwal: $inputTanggalAwal.val(),
                    tglAkhir: $inputTanggalAkhir.val(),
                    filterIsAktif: $selectFilterIsAktif.val(),
                    statusPegawai: $('#statusPegawai').val(),
                    kodePegawai: $selectPegawai.val(),
                    isPeriodeTanggal: $('#radTipePeriodeTanggalTransfer').is(':checked'),
                    isPeriodeBulan: $('#radTipePeriodeBulanTransfer').is(':checked'),
                    bulan: $('#selectBulanAwalTransfer').val(),
                    tahun: $('#selectTahunAwalTransfer').val(),
                },
                success: function (response) {
                    //console.log(response);
                    $htInstanceTransferKehadiran.loadData(response['dataAbsen']);
                },
                error: function (jqXHR) {
                    console.log('statusText: ' + jqXHR.statusText);
                },
                complete: function (jqXHR) {
                    hideLoadingNotification();
                }
            });
        });

        $('.alasanTambahKehadiranManual').html(generateOptions(dataDropdownAlasan));

        $(document).on('click', '#btnShowCariDataAbsen', function (event) {
            showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');

            let unitKerja = $selectUnitKerjaCariDataAbsen.val();
            let statusPegawai = $('#statusPegawai').val();
            let kodePegawai = $selectPegawaiCariDataAbsen.val();
            let tglAwal = $inputTanggalAwalCariDataAbsen.val();
            let tglAkhir = $inputTanggalAkhirCariDataAbsen.val();

            $selectUnitKerja.val(unitKerja);
            $selectPegawai.val(kodePegawai);
            $inputTanggalAwal.val(tglAwal);
            $inputTanggalAkhir.val(tglAkhir);
            $('#radTipePeriodeTanggalTransfer').prop('checked', true);

            // SET FILTER STATUS KE ALL
            $selectFilterIsAktif.val('');
            $.ajax({
                url: "<?php echo site_url('sdm/transfer_kehadiran/loadAbsenNoTrans'); ?>",
                type: 'post',
                dataType: 'json',
                data: {
                    idUnit: unitKerja,
                    tglAwal: tglAwal,
                    tglAkhir: tglAkhir,
                    filterIsAktif: $selectFilterIsAktif.val(),
                    statusPegawai: statusPegawai,
                    kodePegawai: kodePegawai,
                    isPeriodeTanggal: $('#radTipePeriodeTanggalTransfer').is(':checked'),
                    isPeriodeBulan: $('#radTipePeriodeBulanTransfer').is(':checked'),
                    bulan: $('#selectBulanAwalTransfer').val(),
                    tahun: $('#selectTahunAwalTransfer').val(),
                },
                success: function (response) {
                    //console.log(response);
                    $htInstanceTransferKehadiran.loadData(response['dataAbsen']);
                },
                error: function (jqXHR) {
                    console.log('statusText: ' + jqXHR.statusText);
                },
                complete: function (jqXHR) {
                    hideLoadingNotification();
                    $('#mdlCariDataAbsen').modal('hide');
                    $htContentTransferKehadiran.handsontable({readOnly: true});
                }
            });
        });

        $(document).on('click', '#btnSubmitTransfer', function () {
            transferPresensi(function (response) {
                //console.log(response);
                $htInstanceTransferKehadiran.selectCell(0, 0);
                $htInstanceTransferKehadiran.loadData(response['dataAbsen']);
                if(response.status) {
                    if (response.dataAbsen.length == 0) {

                        bootbox.alert("Tidak ada data untuk ditampilkan.");
                        $('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
                    }
                } else {
                    bootbox.alert(response.msg);
                    $('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');                    
                }
            });
        });


        $(document).on('click', '#btnSimpan', function () {
            showLoadingNotification('Sedang menyimpan. Mohon tunggu...');
            var unitKerja = $selectUnitKerja.val();

            /****************KETIKA SIMPAN,SET FILTER KE AKTIF*******************/
            $selectFilterIsAktif.val('1');

            var dataAbsen = [];
            $.each($htInstanceTransferKehadiran.getData(), function (i, val) {
                if (val.handKey) {
                    dataAbsen.push(val);
                }
            });

            $.ajax({
                url: '<?php echo site_url('sdm/transfer_kehadiran/simpanDataAbsen') ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    idUnit: unitKerja,
                    isPeriodeTanggal: $('#radTipePeriodeTanggalTransfer').is(':checked'),
                    tglAwal: $inputTanggalAwal.val(),
                    tglAkhir: $inputTanggalAkhir.val(),
                    statusPegawai: $('#statusPegawai').val(),
                    kodePegawai: $selectPegawai.val(),
                    isPeriodeBulan: $('#radTipePeriodeBulanTransfer').is(':checked'),
                    bulan: $('#selectBulanAwalTransfer').val(),
                    tahun: $('#selectTahunAwalTransfer').val(),
                    filterIsAktif: $selectFilterIsAktif.val(),
                    dataAbsen: dataAbsen
                },
                success: function (response) {
                    if (response.status === '1') {
                        $htInstanceTransferKehadiran.loadData(response['dataAbsen']);
                    }
		    bootbox.alert(response.msg);
                },
                error: function (jqXHR) {
                    console.log('eMessage: ' + jqXHR.statusText);
                    bootbox.alert('Data belum disimpan. Mohon ulangi kembali.');
                },
                complete: function (jqXHR) {
                    hideLoadingNotification();
                    $htContentTransferKehadiran.handsontable({readOnly: true});
                }
            });
        });

        $(document).on('shown', '#mdlCariDataAbsen', function (event) {
            $("#inputTanggalAwalCariDataAbsen, #inputTanggalAkhirCariDataAbsen").val(getServerDate());
            $selectUnitKerjaCariDataAbsen.empty();

            $selectUnitKerjaCariDataAbsen.html($selectUnitKerja.html());
            $selectUnitKerjaCariDataAbsen.val();
            $selectUnitKerjaCariDataAbsen.change();
            $selectUnitKerjaCariDataAbsen.select2();
        });

        $(document).on('click', '#btnUbah', function () {
            $htContentTransferKehadiran.handsontable({readOnly: false});
            $('#btnSimpan').prop('disabled', false);
        });

        $(document).on('click', '#btnBatal', function () {

        });

        /***********************************************************************
         * HT SECTION
         **********************************************************************/
        function initTableTransferKehadiran() {
            $htContentTransferKehadiran.handsontable({
                data: dataAbsen,
                readOnly: true,
                startRows: 1,
                minRows: 15,
                height: 350,
                currentRowClassName: 'currentRow',
                /*scrollH: 'auto',
                 scrollV: 'auto',*/
                stretchH: 'all',
                rowHeaders: true,
                multiSelect: false,
                copyRowsLimit: 5000,
                fillHandle: false,
                removeRowPlugin: true,
                enterMoves: {row: 0, col: 1},
                enterBeginsEditing: false,
                dataSchema: {
                    id: null,
                    idTpr: null,
                    handKey: null,
                    namaPegawai: null,
                    tglAbsen: null,
                    jamAbsen: null,
                    statusAbsenKode: null,
                    statusAbsenText: null,
                    reader: null,
                    isAktif: '0',
                    rowColour: '',
                    deletedRow: false,
                    newRow: false,
                    alasanPresensiKode: '',
                    alasanPresensiText: ''
                },
                //colWidths: [5, 15, 8, 8],
                colHeaders: [
                    '<b>ID HANDKEY</b>',
                    '<b>NAMA PEGAWAI</b>',
                    '<b>TANGGAL</b>',
                    '<b>JAM</b>',
                    '<b>STATUS</b>',
                    '<b>READER</b>',
                    '<b>NAMA MESIN</b>',
                    '<b>FOTO<br>PRESENSI</b>',
                    '<b>AKTIF</b>',
                    '<b>HAPUS</b>',
                    '<b>KETERANGAN</b>',
                ],
                columns: [
                    {
                        data: 'handKey',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'namaPegawai',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'tglAbsen',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'jamAbsen',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'statusAbsenText',
                        type: 'autocomplete',
                        strict: true,
                        source: ["IN", "OUT"]
                    },
                    {
                        data: 'reader',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'namaMesin',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'foto',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'isAktif',
                        type: 'checkbox',
                        checkedTemplate: '1',
                        uncheckedTemplate: '0',
                        align: 'center'
                    },
                    {
                        data: 'hapus',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'alasanPresensiText',
                        type: 'autocomplete',
                        source: textDropdownAlasan,
                        readOnly: false
                    },
                            /*{
                             data: 'rowColour',
                             type: 'text',
                             readOnly: true
                             },*/
                ],
                cells: function (row, col, prop) {
                    this.renderer = transferKehadiranRenderer
                },
                beforeKeyDown: function (event) {
                    //beforeKeyDown(event);
                },
                afterChange: function (chg, src) {
                    afterChangeTransferKehadiran(chg, src);
                },
                onSelection: function (chg, src) {
                    //                tabelTindakanOnSelec(chg, src);
                },
                afterLoadData: function (row, col, prop, cellProperties) {
                    //tabelTindakanAffterLoadData(row, col, prop, cellProperties);
                }
            });
            //            $htContentTransferKehadiran.handsontable({readOnly: true});
            $htInstanceTransferKehadiran = $htContentTransferKehadiran.handsontable('getInstance');
        }

        // RENDER HANDS ON TABLE
        function transferKehadiranRenderer(instance, td, row, col, prop, value, cellProperties) {
            if (cellProperties.type === 'checkbox') {
                Handsontable.CheckboxCell.renderer.apply(this, arguments);
            }/*
             else if (cellProperties.type === 'numeric') {
             Handsontable.NumericCell.renderer.apply(this, arguments);
             }
             else if (cellProperties.type === 'date') {
             Handsontable.DateCell.renderer.apply(this, arguments);
             }*/
            else if (cellProperties.type === 'autocomplete') {
                Handsontable.AutocompleteCell.renderer.apply(this, arguments);
                //td.title = 'Ketik untuk menampilkan pilihan...';
            } else {
                Handsontable.TextCell.renderer.apply(this, arguments);
            }
            ;
            
            // styling readonly
            if (cellProperties.readOnly === true) {
                td.className = 'readOnly';
            }
            
            // styling center
            if (cellProperties.align === 'center') {
                td.style.textAlign = 'center';
            }
            ;

            // styling bg color
            /*if (cellProperties.backgroundColor) {
             td.style.backgroundColor = cellProperties.backgroundColor;
             }*/
            ;
            var rowColour = instance.getDataAtRowProp(row, 'rowColour');
            td.style.backgroundColor = rowColour;

            var isAktif = instance.getDataAtRowProp(row, 'isAktif');
            var statusAbsenKode = instance.getDataAtRowProp(row, 'statusAbsenKode');

            if (isAktif == '1') {
            var isaktifColIndex = parseInt(instance.propToCol('isAktif')) + 1;
                if (statusAbsenKode == 1) {
                    if ($(td).index() == isaktifColIndex) {
                        td.style.backgroundColor = '#bd362f';
                    }
                }

                if (statusAbsenKode == 2) {
                    if ($(td).index() == isaktifColIndex) {
                        td.style.backgroundColor = '#5bc0de';
                    }
                }
            } else {
                td.style.backgroundColor = rowColour;
            }

            var data = instance.getDataAtRow(row);
            if(prop == 'hapus') {
                if(data.idTpr && data.reader == 'INPUT MANUAL') {
                    var $icon = '<i class="fa fa-lg fa-trash"><i>';
                    $(td).empty().append($icon);
                    $(td).css({
                        cursor: 'pointer',
                        textAlign: 'center'
                    });
                    $(td).addClass('btn-danger');
                
                    $(td).on('click', function() {
                        var selected = $htContentTransferKehadiran.handsontable('getSelected');
                        $htContentTransferKehadiran.handsontable('deselectCell');
                        if (selected) {
                            var selectedData = $htInstanceTransferKehadiran.getDataAtRow(selected[0]);
                            
                            if(data.reader == 'INPUT MANUAL') {
                                var idTrans = selectedData.idTpr;
                                var statusAbsenText = selectedData.statusAbsenText;
                                var namaPegawai = selectedData.namaPegawai;
                                var tanggal = selectedData.tglAbsen;
                                var jam = selectedData.jamAbsen;

                                bootbox.confirm("Apakah Anda yakin akan menghapus presensi " + namaPegawai + ", <br>status:<b>" + statusAbsenText + "</b>, tanggal: " + tanggal + ', jam: ' + jam + "?", function (option) {
                                    if (option == true) {
                                        // set gParamsHapusPresensi
                                        gParamsHapusPresensi.idTrans = idTrans;
                                        gParamsHapusPresensi.selectedRow = selected[0];
                                        
                                        $('#modalKonfirmasiHapusKehadiranManual').modal('show');
                                    }
                                });
                            }
                        }			
                    });
                } // end of data.idTpr && !data.id
            } // end of hapus

            if(prop == 'foto') {
                if(data.idTpr && data.statusFoto == '1') {
                    var $icon = '<i class="fa fa-lg fa-camera-retro"><i>';
                    $(td).empty().append($icon);
                    $(td).css({
                        cursor: 'pointer',
                        textAlign: 'center'
                    });
                    $(td).addClass('btn-info');
                
                    $(td).on('click', function() {
                        var selected = $htContentTransferKehadiran.handsontable('getSelected');
                        $htContentTransferKehadiran.handsontable('deselectCell');
                        if (selected) {
                            var selectedData = $htInstanceTransferKehadiran.getDataAtRow(selected[0]);

                            if(selectedData.statusFoto == '1') {
                                var idTrans = selectedData.idTpr;
                                var statusAbsenText = selectedData.statusAbsenText;
                                var namaPegawai = selectedData.namaPegawai;
                                var tanggal = selectedData.tglAbsen;
                                var jam = selectedData.jamAbsen;

                                var title = '[PRESENSI ' + statusAbsenText + '] ' + namaPegawai + '<br>' + tanggal + ' ' + jam;
                                var url = '<?php echo site_url('sdm/transfer_kehadiran/getFotoPresensi'); ?>' + '?idTpr=' + idTrans;
                                // popupCenter(url, title, 400, 600);
                                
                                var htmlPreviewFoto = generatePreviewFoto(selectedData);
                                $('#titlePreviewFoto').empty().html(title);
                                $('#bodyPreviewFoto').empty().html(htmlPreviewFoto);
                                $('#modalPreviewFoto').modal('show');
                            }
                        }			
                    });
                } // end of data.idTpr && !data.id
            } // end of hapus
        }

        function generatePreviewFoto(params) {
            imgSrcQrCode = '<?php echo site_url('sdm/transfer_kehadiran/getFotoPresensi');  ?>?idTpr=' + params.idTpr + '&type=qrcode&r=' + Math.random();
            imgSrcSelfie = '<?php echo site_url('sdm/transfer_kehadiran/getFotoPresensi');  ?>?idTpr=' + params.idTpr + '&type=selfie&r=' + Math.random();

            var elm = '';
            elm += '<div class="row-fluid">';
            elm += '    <div class="span6">';
            elm += '        <img src="' + imgSrcQrCode + '" class="mi-thumbnail box-shadow" style="width: 100%;">';
            elm += '    </div>';
            elm += '    <div class="span6">';
            elm += '        <img src="' + imgSrcSelfie + '" class="mi-thumbnail box-shadow" style="width: 100%;">';
            elm += '    </div>';
            elm += '</div>';

            return elm;            
        }

        function afterChangeTransferKehadiran(chg, src) {
            if (src === 'edit') {
                if (chg) {
                    if (chg[0][1] === 'statusAbsenText') {
                        //chg[0][0] = baris
                        //chg[0][1] = nama colom
                        //chg[0][2] = value sebelum
                        //chg[0][3] = value sekarang
                        optionText = chg[0][3];
                        pilihKode = '';
                        match = false;
                        $.each(dataJenisAbsen, function () {
                            if (this.statusAbsenText === optionText) {
                                match = true;
                                pilihKode = this.statusAbsenKode;
                            }
                        });
                        if (match === false) {
                            // JIKA TIDAK KETEMU KOSONGKAN TEXT
                            $htInstanceTransferKehadiran.setDataAtRowProp(chg[0][0], 'statusAbsenText', '', 'manual');
                        } else {
                            // JIKA KETEMU SET KODE VALUE
                            $htInstanceTransferKehadiran.setDataAtRowProp(chg[0][0], 'statusAbsenKode', pilihKode);
                        }
                    }
                    ;

                    if (chg[0][1] === 'isAktif') {
                        $cell = $htInstanceTransferKehadiran.getCell(chg[0][0], $htInstanceTransferKehadiran.propToCol(chg[0][1]));

                        if (chg[0][3] == '1') {
                            statusPresensi = $htInstanceTransferKehadiran.getDataAtRowProp(chg[0][0], 'statusAbsenKode');
                            if (statusPresensi == '1') {
                                $($cell).css({"background-color": '#bd362f'});
                            } else if (statusPresensi == '2') {
                                $($cell).css({"background-color": '#5bc0de'});
                            } else {
                                rowColour = $htInstanceTransferKehadiran.getDataAtRowProp(chg[0][0], 'rowColour');
                                $($cell).css({"background-color": rowColour});
                            }
                        } else {
                            rowColour = $htInstanceTransferKehadiran.getDataAtRowProp(chg[0][0], 'rowColour');
                            $($cell).css({"background-color": rowColour});
                        }
                    }
                    ;

                    if (chg[0][1] === 'alasanPresensiText') {
                        optionText = chg[0][3];
                        pilihKode = '';
                        match = false;
                        $.each(dataDropdownAlasan, function () {
                            if (this.NAMA === optionText) {
                                match = true;
                                pilihKode = this.KODE;
                            }
                        });
                        if (match === false) {
                            // JIKA TIDAK KETEMU KOSONGKAN TEXT
                            $htInstanceTransferKehadiran.setDataAtRowProp(chg[0][0], 'alasanPresensiText', '', 'manual');
                        } else {
                            // JIKA KETEMU SET KODE VALUE
                            $htInstanceTransferKehadiran.setDataAtRowProp(chg[0][0], 'alasanPresensiKode', pilihKode);
                        }
                    }
                    ;

                    // fix bad value on checkbox delete/backspace
                    $cellmeta = $htInstanceTransferKehadiran.getCellMeta(chg[0][0], $htInstanceTransferKehadiran.propToCol(chg[0][1]));
                    if (typeof $cellmeta.checkedTemplate !== 'undefined') {
                        if (chg[0][3] == '') {
                            $htInstanceTransferKehadiran.setDataAtRowProp(chg[0][0], chg[0][1], $cellmeta.uncheckedTemplate, 'manual');
                        }
                        ;
                    }
                    ;
                }
                ;
            }
            ;
        }
        $selectUnitKerjaCariDataAbsen.change(function (event) {
            idUnit = $selectUnitKerjaCariDataAbsen.val();
            if (idUnit != '') {
                $.ajax({
                    url: "<?php echo site_url('sdm/trans_status_shift_absensi/getPegawaiByUnit'); ?>",
                    type: "post",
                    dataType: 'json',
                    data: {
                        idUnit: idUnit,
                        setFilterPegawaiAktif: true
                    },
                    success: function (response) {
                        $selectPegawaiCariDataAbsen.empty();
                        $selectPegawaiCariDataAbsen.html(optionsPegawai(response.dataPegawai));
                    },
                    error: function (jqXHR) {
                        console.log('status: ' + jqXHR.statusText);
                    }
                });
            }
        });

        $('a[data-toggle="tab"]').on('shown', function (e) {
            var $this = $(this);

            if ($this.prop('id') == 'lnkTransferKehadiran') {
                $htInstanceTransferKehadiran.render();
            }
            e.preventDefault();
        });

        $('#btnViewDataTransferNotOk').on('click', function () {
            var idUnit = $selectUnitKerja.val(),
                    statusPegawai = $('#statusPegawai').val(),
                    kodePegawai = $selectPegawai.val(),
                    isPeriodeTanggal = $('#radTipePeriodeTanggalTransfer').is(':checked'),
                    tglAwal = $('#inputTanggalAwal').val(),
                    tglAkhir = $('#inputTanggalAkhir').val(),
                    //isPeriodeBulan = $('#radTipePeriodeBulanTransfer').is(':checked'),
                    bulan = $('#selectBulanAwalTransfer').val(),
                    tahun = $('#selectTahunAwalTransfer').val();

            $.ajax({
                url: '<?php echo site_url('sdm/transfer_kehadiran/loadDataPresensiNotOk') ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    idUnit: idUnit,
                    statusPegawai: statusPegawai,
                    kodePegawai: kodePegawai,
                    isPeriodeTanggal: isPeriodeTanggal,
                    tglAwal: tglAwal,
                    tglAkhir: tglAkhir,
                    //isPeriodeBulan: isPeriodeBulan,
                    bulan: bulan,
                    tahun: tahun
                },
                beforeSend: function (jqXHR) {
                    showLoadingNotification('Sedang meminta data dari server..');
                }
                ,
                success: function (response) {
                    if (response.statusShift.isKosong == '1') {
                        bootbox.alert('Shift pegawai: <b>' + response.statusShift['namaPegawai'] + '</b> pada tanggal ' + response.statusShift['tglShiftKosong'] + ' masih kosong. Mohon lengkapi data shift thd pegawai yg bersangkutan.');
                    } else {
                        $htInstanceTransferKehadiran.loadData(response.dataAbsen);
                        $htContentTransferKehadiran.handsontable({readOnly: true});
                    }
                },
                error: function (jqXHR) {

                },
                complete: function () {
                    hideLoadingNotification();
                }
            });
        });

        function ajaxOnChangeSelectUnitKerjaTambahKehadiranManual(idUnit, callback) {
            if (idUnit) {
                var bulan = $('#selectBulanAwalTransfer').val();
                var tahun = $('#selectTahunAwalTransfer').val();

                $.ajax({
                    url: "<?php echo site_url('sdm/trans_status_shift_absensi/getPegawaiByUnit'); ?>",
                    type: "post",
                    dataType: 'json',
                    data: {
                        idUnit: idUnit,
                        bulan: bulan,
                        tahun: tahun
                    },
                    success: callback,
                    error: function (jqXHR) {
                    }
                });
            }

        }

        $selectUnitKerjaTambahKehadiranManual.change(function (event) {
            idUnit = $selectUnitKerjaTambahKehadiranManual.val();
            ajaxOnChangeSelectUnitKerjaTambahKehadiranManual(idUnit, function (response) {

                $selectPegawaiTambahKehadiranManual.empty();
                $selectPegawaiTambahKehadiranManual.html(optionsPegawai(response.dataPegawai, false));
                $selectPegawaiTambahKehadiranManual.val($('#selectPegawai option:selected').val());
            });
        });

        $('#dateTanggalMdlTambahKehadiranManual').on('changeDate', function () {
            var kodePegawai = $('#selectPegawai option:selected').val(),
                    tanggal = $('#inputTanggalTambahKehadiranManual').val();

            ajaxLoadWaktuInOut(kodePegawai, tanggal, function (res) {
                if (res.jamMasuk) {
                    $('#inputJamDatangTambahKehadiranManual').prop('readonly', true);
                    $('#inputJamDatangTambahKehadiranManual').removeAttr('required');
                    $('#selectAlasanDatangTambahKehadiranManual').removeAttr('required');
                    $('#selectAlasanDatangTambahKehadiranManual').hide();
                } else {
                    $('#inputJamDatangTambahKehadiranManual').removeAttr('readonly');
                    $('#inputJamDatangTambahKehadiranManual').prop('required', 'required');
                    $('#selectAlasanDatangTambahKehadiranManual').prop('required', 'required');
                    $('#selectAlasanDatangTambahKehadiranManual').show();
                }

                if (res.jamKeluar) {
                    $('#inputJamPulangTambahKehadiranManual').prop('readonly', true);
                    $('#inputJamPulangTambahKehadiranManual').removeAttr('required');
                    $('#selectAlasanPulangTambahKehadiranManual').removeAttr('required');
                    $('#selectAlasanPulangTambahKehadiranManual').hide();
                } else {
                    $('#inputJamPulangTambahKehadiranManual').removeAttr('readonly');
                    $('#inputJamPulangTambahKehadiranManual').prop('required', 'required');
                    $('#selectAlasanPulangTambahKehadiranManual').prop('required', 'required');
                    $('#selectAlasanPulangTambahKehadiranManual').show();
                }

                $('#inputJamDatangTambahKehadiranManual').val(res.jamMasuk);
                $('#inputJamPulangTambahKehadiranManual').val(res.jamKeluar);
            });
        });

        function ajaxLoadWaktuInOut(kodePegawai, tanggal, callback) {
            if (kodePegawai && tanggal) {
                $.ajax({
                    url: '<?php echo site_url('sdm/transfer_kehadiran/loadWaktuInOut') ?>',
                    type: 'post',
                    dataType: 'json',
                    data: {
                        kodePegawai: kodePegawai,
                        tanggal: tanggal
                    },
                    beforeSend: function (jqXHR) {
                        $('#loadingWaktuInOut').css({display: 'inline-block'});
                        $('#btnSimpanTambahKehadiranManual').prop('disabled', true);
                    },
                    success: callback,
                    complete: function (jqXHR) {
                        $('#loadingWaktuInOut').css({display: 'none'});
                        $('#btnSimpanTambahKehadiranManual').prop('disabled', false);
                    }
                });
            }
        }

        var $xhrSimpanKehadiranManual = null;
        $('#btnSimpanTambahKehadiranManual').on('click', function (event) {
            if ($('#frmTambahKehadiranManual').valid()) {
                var $this = $(this);
                
                if($xhrSimpanKehadiranManual) {
                    $xhrSimpanKehadiranManual.abort();
                }
                
                $xhrSimpanKehadiranManual = $.ajax({
                    url: '<?php echo site_url('sdm/transfer_kehadiran/simpanDataKehadiranManual'); ?>',
                    type: 'post',
                    dataType: 'json',
                    data: $('#frmTambahKehadiranManual').serializeObject(),
                    beforeSend: function (jqXHR) {
                        $this.prop('disabled', true);
                        showLoadingNotification('Sedang memproses penyimpanan data kehadiran manual. Mohon tunggu.');
                    },
                    success: function (res) {
                        if (res.success) {
                            $('#mdlTambahKehadiranManual').modal('hide');
                            $('#btnSubmitTransfer').click();
                        }

                        bootbox.alert(res.msg);
                    },
                    error: function (jqXHR) {
                    },
                    complete: function (jqXHR) {
                        $this.prop('disabled', false);
                        hideLoadingNotification();

                    }
                });
            }
        });

        $(document).on('click', '#btnOkModalKonfirmasiTambahKehadiranManual', function (event) {
            $.ajax({
                url: '<?php echo site_url('sdm/transfer_kehadiran/validateUser'); ?>',
                type: 'post',
                dataType: 'json',
                data: $('#formKonfirmasiTambahKehadiranManual').serializeObject(),
                beforeSend: function (jqXHR) {
                    showLoadingNotification();
                },
                success: function (response) {

                    if (response.valid) {
                        if (response.allowed) {
                            $('#mdlTambahKehadiranManual').modal('show');
                            $('#modalKonfirmasiTambahKehadiranManual').modal('hide');
                            initMdlTambahKehadiranManual();

                        } else {
                            bootbox.alert(response.msg, function () {
                                $('#inputUserKonfirmasiTambahKehadiranManual').focus();
                            });
                        }
                    } else {
                        bootbox.alert(response.msg, function () {
                            $('#inputUserKonfirmasiTambahKehadiranManual').focus();
                        });
                    }
                },
                complete: function (jqXHR) {
                    hideLoadingNotification();
                }
            });

            event.stopImmediatePropagation;
        });

        $('#modalKonfirmasiTambahKehadiranManual').on('shown', function () {
            clearForm('formKonfirmasiTambahKehadiranManual');
            $('#inputUserKonfirmasiTambahKehadiranManual').focus();
        });

        $(document).on('keydown', '#inputPasswordKonfirmasiTambahKehadiranManual', function (event) {
            if (event.keyCode == 13) {
                $('#btnOkModalKonfirmasiTambahKehadiranManual').click();
            }
        });


        function initMdlTambahKehadiranManual() {
            clearForm('frmTambahKehadiranManual');
            resetValidationForm('frmTambahKehadiranManual');

            idUnit = $selectUnitKerja.val();
            $("#inputTanggalTambahKehadiranManual").val(getServerDate());
            $selectUnitKerjaTambahKehadiranManual.empty();

            $selectUnitKerjaTambahKehadiranManual.html($selectUnitKerja.html());
            $selectUnitKerjaTambahKehadiranManual.val(idUnit);

            ajaxOnChangeSelectUnitKerjaTambahKehadiranManual(idUnit, function (response) {
                kodePegawai = $('#selectPegawai option:selected').val();

                $selectPegawaiTambahKehadiranManual.empty();
                $selectPegawaiTambahKehadiranManual.html(optionsPegawai(response.dataPegawai, false));
                $selectPegawaiTambahKehadiranManual.val(kodePegawai);
                $selectUnitKerjaTambahKehadiranManual.select2();
                tanggal = getServerDate();

                ajaxLoadWaktuInOut(kodePegawai, tanggal, function (res) {
                    if (res.jamMasuk) {
                        $('#inputJamDatangTambahKehadiranManual').prop('readonly', true);
                        $('#inputJamDatangTambahKehadiranManual').removeAttr('required');
                        $('#selectAlasanDatangTambahKehadiranManual').removeAttr('required');
                        $('#selectAlasanDatangTambahKehadiranManual').hide();
                    } else {
                        $('#inputJamDatangTambahKehadiranManual').removeAttr('readonly');
                        $('#inputJamDatangTambahKehadiranManual').prop('required', 'required');
                        $('#selectAlasanDatangTambahKehadiranManual').prop('required', 'required');
                        $('#selectAlasanDatangTambahKehadiranManual').show();
                    }

                    if (res.jamKeluar) {
                        $('#inputJamPulangTambahKehadiranManual').prop('readonly', true);
                        $('#inputJamPulangTambahKehadiranManual').removeAttr('required');
                        $('#selectAlasanPulangTambahKehadiranManual').removeAttr('required');
                        $('#selectAlasanPulangTambahKehadiranManual').hide();
                    } else {
                        $('#inputJamPulangTambahKehadiranManual').removeAttr('readonly');
                        $('#inputJamPulangTambahKehadiranManual').prop('required', 'required');
                        $('#selectAlasanPulangTambahKehadiranManual').prop('required', 'required');
                        $('#selectAlasanPulangTambahKehadiranManual').show();
                    }

                    $('#inputJamDatangTambahKehadiranManual').val(res.jamMasuk);
                    $('#inputJamPulangTambahKehadiranManual').val(res.jamKeluar);
                });
            });
        }

        $selectPegawaiTambahKehadiranManual.on('change', function () {
            var $this = $(this)
                    , kodePegawai = $this.val()
                    , tanggal = $('#inputTanggalTambahKehadiranManual').val()
                    ;
            ajaxLoadWaktuInOut(kodePegawai, tanggal, function (res) {
                if (res.jamMasuk) {
                    $('#inputJamDatangTambahKehadiranManual').prop('readonly', true);
                    $('#inputJamDatangTambahKehadiranManual').removeAttr('required');
                    $('#selectAlasanDatangTambahKehadiranManual').removeAttr('required');
                    $('#selectAlasanDatangTambahKehadiranManual').hide();
                } else {
                    $('#inputJamDatangTambahKehadiranManual').removeAttr('readonly');
                    $('#inputJamDatangTambahKehadiranManual').prop('required', 'required');
                    $('#selectAlasanDatangTambahKehadiranManual').prop('required', 'required');
                    $('#selectAlasanDatangTambahKehadiranManual').show();
                }

                if (res.jamKeluar) {
                    $('#inputJamPulangTambahKehadiranManual').prop('readonly', true);
                    $('#inputJamPulangTambahKehadiranManual').removeAttr('required');
                    $('#selectAlasanPulangTambahKehadiranManual').removeAttr('required');
                    $('#selectAlasanPulangTambahKehadiranManual').hide();
                } else {
                    $('#inputJamPulangTambahKehadiranManual').removeAttr('readonly');
                    $('#inputJamPulangTambahKehadiranManual').prop('required', 'required');
                    $('#selectAlasanPulangTambahKehadiranManual').prop('required', 'required');
                    $('#selectAlasanPulangTambahKehadiranManual').show();
                }

                $('#inputJamDatangTambahKehadiranManual').val(res.jamMasuk);
                $('#inputJamPulangTambahKehadiranManual').val(res.jamKeluar);
            });
        });
	
        $('#modalKonfirmasiHapusKehadiranManual').on('shown', function () {
            clearForm('formKonfirmasiHapusKehadiranManual');
            $('#inputUserKonfirmasiHapusKehadiranManual').focus();
        });

        $(document).on('keydown', '#inputPasswordKonfirmasiHapusKehadiranManual', function (event) {
            if (event.keyCode == 13) {
                $('#btnOkModalKonfirmasiHapusKehadiranManual').click();
            }
        });
	
        $(document).on('click', '#btnOkModalKonfirmasiHapusKehadiranManual', function (event) {
	    var data = $('#formKonfirmasiHapusKehadiranManual').serializeObject();
	    var params = $.extend(data, gParamsHapusPresensi);
	    
	    $.ajax({
		url: '<?php echo site_url('sdm/transfer_kehadiran/removePresensi') ?>',
		type: 'post',
		data: params,
		dataType: 'json',
                beforeSend: function (jqXHR) {
                    showLoadingNotification();
                },		
		success: function (response) {
		    if(response.status) {
			$htInstanceTransferKehadiran.alter('remove_row', gParamsHapusPresensi.selectedRow);
			
			// reset object params
			gParamsHapusPresensi = {};
			$('#modalKonfirmasiHapusKehadiranManual').modal('hide');
		    }
		    bootbox.alert(response.msg);
		},
		error: function (jqXHR) {
		},
                complete: function (jqXHR) {
                    hideLoadingNotification();
                }		

	    });

            event.stopImmediatePropagation;
        });	

        $(document).on('change', '#selectBulanAwalTransfer, #selectTahunAwalTransfer', function (event) {
            getPegawaiByUnitTransfer(true);
        });

        var objAjaxGetPegawaiTransfer = null;
        function getPegawaiByUnitTransfer() {
            var idUnit = $selectUnitKerja.val();
            if (idUnit != '') {
                if (objAjaxGetPegawaiTransfer) {
                    objAjaxGetPegawaiTransfer.abort();
                }

                var bulan = $('#selectBulanAwalTransfer').val();
                var tahun = $('#selectTahunAwalTransfer').val();

                objAjaxGetPegawaiTransfer = $.ajax({
                    url: "<?php echo site_url('sdm/trans_status_shift_absensi/getPegawaiByUnit'); ?>",
                    type: "post",
                    dataType: 'json',
                    data: {
                        idUnit: idUnit,
                        bulan: bulan,
                        tahun: tahun,
                        //setFilterPegawaiAktif: true
                    },
                    success: function (response) {
                        $selectPegawai.empty();
                        $selectPegawai.html(optionsPegawai(response.dataPegawai));
                        $selectPegawai.val(gTmpSelectedPegawai);
                    },
                    error: function (jqXHR) {
                        console.log('status: ' + jqXHR.statusText);
                    },
                    beforeSend: function () {
                        $('#selectPegawaiSpinner').show();
                    },
                    complete: function () {
                        $('#selectPegawaiSpinner').hide();
                    }
                });
            }
        }                                

        /* HELPER FUNCTIONS */

        function clearForm(container, notSelector) {
            $('#' + container).find('input, select, textarea').not(notSelector).each(function (i, val) {
                $this = $(this);
                if ($this.prop('tagName').toLowerCase() == 'select') {
                    $this.val($(this).find('option').eq(0).val());
                } else if (($this.prop('tagName').toLowerCase() == 'input' && $this.attr('type') == 'text') || ($this.prop('tagName').toLowerCase() == 'input' && $this.attr('type') == 'password') || $this.prop('tagName').toLowerCase() == 'textarea') {
                    $this.val('');
                } else if (($this.prop('tagName').toLowerCase() == 'input' && ($this.attr('type') == 'checkbox') || $this.attr('type') == 'radio')) {
                    $this.prop('checked', false);
                }
            });
        }

        function resetValidationForm(containerId, notId) {
            $("div[class*=popover]", '#' + containerId).not('.popover-inner, .popover-content').each(function () {
                $(this).hide();
            });
            strNotId = '';
            if (notId != undefined) {
                strNotId = strNotId + notId;
            }
            $('input,select,textarea', '#' + containerId).not('.select2-input, [id^=s2id_]' + strNotId).each(function () {
                $(this).removeClass('error');
                //                divError = $(this).parents("div[class*=error]:eq(0)");
                divError = $(this).parents("div[class*=error]").eq(0);
                divError.removeClass('error');
            });
        }
    });
</script>