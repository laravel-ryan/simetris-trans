<link href="<?php echo base_url('assets/css/bootstrap-multiselect.css') ?>" rel="stylesheet">
<?php
if (empty($bootstrap3)) {

    echo '<link href="' . base_url("assets/css/bootstrap-multiselect-ext-bs2.css") . '" rel="stylesheet">';
}
?>
<style>
    .tanggal_cari{
        width:60px;
    }
    .modal-extra-width{
        left: 30%;
        width: 80%;
    }
    td > label{
        display: inline;
    }
    .table thead th {
        text-align: center;
        vertical-align: middle;
    }

    .sectionPad {
        padding-bottom: 10px;
    }

    table.fixedCol td:first-child {
        width: 125px;
    }
    .uppercase {
        text-transform: uppercase;
    }
    .handsontable .currentRow {
        background-color: #B8B8CE;
    }
    .handsontable .current {
        background-color: #B8B8CE;
    }
    .handsontable td.deletedRow {
        background:#FF6767  ; 
        /*background:#98D4A3; */
    }
    body {
        padding-bottom: 40px;
    }
    #modalKonfirmasiUser{
        position: absolute;
        top: 50%;
        left: -170px;
        margin-left: 50%;
        width: 340px;
    }
    form#formKonfirmUser div.input-prepend span.add-on {
        width: 60px;
    }
</style>

<form id="frmFilterSinkron">
    <div class="btn-group">
    </div>

    <span class="blinker right">SDM - TRANSFER KEHADIRAN & SINKRONISASI PRESENSI</span>
    <div class="row-fluid well">
        <table>
            <tr>
                <td style="width: 180px;">
                    <label>
                        <input type="checkbox" id="cbIsPegawaiOutsource" name="isPegawaiOutsource"> Khusus Karyawan <i>Outsourcing</i>
                    </label>
                </td>
                <td id="tdFilterTipeSatkerStatus">Unit Kerja</td>
                <td>
                    <?php showDropdownSatkerByUserPrivilege('name="idUnit[]" id="satker" style="width: 350px;" multiple'); ?>
                </td>
                <td style="padding-left: 20px; padding-right: 5px">Status Pegawai</td>
                <td>
                    <?php dropdownRefStatusPegawai('id="statusPegawai" name="statusPegawai[]" style="width: 130px;" multiple '); ?>
                </td>                
                <td style="padding-left: 20px; padding-right: 5px">Nama Pegawai</td>
                <td>
                    <div style="display: inline-block">
                        <select id="selectPegawai" name="kodePegawai" style="width: 200px;">
                            <option>--</option>
                        </select>
                        <span id="selectPegawaiSpinner" class="small-spinner" style="display: none;"></span>
                    </div>
                </td>
            </tr>
        </table>
    </div>
    <ul class="nav nav-tabs nav-well">
        <li class="active"><a href="#tabTransferKehadiran" id="lnkTransferKehadiran" data-toggle="tab">Transfer Kehadiran</a></li>
        <li><a href="#tabSinkronisasiPresensi" id="lnkSinkronisasiPresensi" data-toggle="tab">Sinkronisasi Presensi</a></li>
    </ul>
    <div class="row-fluid well">
        <div class="tab-content">
            <div class="tab-pane active" id="tabTransferKehadiran">
                <?php $this->load->view('sdm/view_tab_transfer_kehadiran'); ?>
            </div>
            <div class="tab-pane" id="tabSinkronisasiPresensi">
                <fieldset style="overflow: hidden">
                    <legend>Proses Sinkronisasi Data Presensi</legend>
                    <div class="row-fluid">
                        <table>
                            <tr>
                                <td>Periode Bulan</td>
                                <td colspan="2">
                                    <select class="input-small" id="selectBulanAwal" name="bulan">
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
                                    <select id="selectTahunAwal" name="tahun" class="input-small">
                                        <?php echo $optionTahun; ?>
                                    </select>
                                    <div class="btn-group">
                                        <button type="button" id="btnViewResult" class="btn btn-warning"><i class="fa fa-lg fa-bars"></i> Lihat Data</button>
                                        <button type="button" id="btnRunSync" class="btn btn-primary" disabled><i class="icon-refresh"></i> Sinkronisasi</button>
                                    </div>
                                    &HorizontalLine;
                                    <input type="checkbox" id="cbRunVerify" class="btn btn-primary">&nbsp;<label for="cbRunVerify">Verifikasi</label>
                                </td>
                            </tr>                          
                        </table>
                    </div>
                    <div class="row-fluid" style="margin-left: 0px; margin-bottom: 10px;">
                        <div id="htContent"></div>
                    </div>
                </fieldset>
            </div>
        </div>
    </div>       
</form>

<!--BEGIN LOADING MODAL------------------------------------------------------------------------------------------------------------->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="loading-notif" class="label label-important">Menyimpan</span>
    </div>
</div>
<!--END OF LOADING MODAL------------------------------------------------------------------------------------------------------------->

<div id="modalKonfirmasiUser" class="modal hide fade modalCustom">
    <div class="modal-header btn-info">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4>Konfirmasi Administrator - Batal Verif</h4>
    </div>
    <div class="modal-body">
        <form id="formKonfirmUser" class="form" style="text-align: center;">
            <input id="confirmTipe" type="hidden" name="tipe" value="">
            <div class="input-prepend">
                <span class="add-on" style="margin-top: 0;">Username</span>
                <input id="confirmUser" type="text" name="username" value="" placeholder="User">
            </div>
            <div class="input-prepend">
                <span class="add-on" style="margin-top: 0;">Password</span>
                <input id="confirmPassword" type="password" name="password" value="" placeholder="Password">
            </div>
            <div class="input-prepend">
                <span class="add-on" style="margin-top: 0;">Alasan Batal</span>
                <textarea id="txtAlasanBatalVerif" name="alasanBatalVerif" value="" placeholder="Alasan batal" rows="3" style="resize: none;"></textarea>
            </div>
            <div class="msgErrorLog"></div>
        </form>
    </div>
    <div class="modal-footer">
        <button id="btnOkModalKonfirmasiUser" class="btn btn-success">OK</button>
        <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Batal</button>
    </div>
</div>

<div id="modalInfoIncompleteInOut" class="modal hide fade modalCustom" data-backdrop="static" data-keyboard="false">
    <div class="modal-header btn-info">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h3>Konfirmasi Verifikasi</h3>
    </div>
    <div class="modal-body">
        <h4>Daftar pegawai yang belum lengkap jam datang atau pulang: </h4>
        <br>
        <div style="height: 300px; overflow-y: scroll;">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pegawai</th>
                        <th style="width: 60px;">Tanggal</th>
                        <th>Jam Datang</th>
                        <th>Jam Pulang</th>
                    </tr>
                </thead>
                <tbody id="tbdIncompleteInOut"></tbody>
            </table>
        </div>
        <br>
        <h4>Apakah Anda yakin ingin melanjutkan verifikasi?</h4>
    </div>
    <div class="modal-footer">
        <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Batal</button>
        <button id="btnOkModalInfoIncompleteInOut" class="btn btn-success">Lanjutkan Verifikasi</button>
    </div>
</div>
<script type="text/javascript">
    function showLoadingNotification(msg) {
        if (msg == '' || msg == undefined) {
            msg = 'Loading...';
        }

        $('#loading-notif').text(msg);
        $('#loading').modal('show');
    }

    function hideLoadingNotification() {
        $('#loading').modal('hide');
    }

    function optionsPegawai(optionsData, allowAllOpt) {
        html = '';
        if (typeof allowAllOpt !== 'undefined' && allowAllOpt == false) {
            html = '<option value="">--Silahkan Pilih--</option>';
        } else {
            html = '<option value="">-- All --</option>';
        }

        $.each(optionsData, function (i, v) {
            html += '<option value="' + v.pegawaiKode + '">' + v.pegawaiText + '</option>';
        });

        return html;
    }

    var gTmpSelectedPegawai = '';
    var gStatusCheckedAll = false;
    var gStatusVerifSinkron = false;
    $(document).ready(function () {
        /***************************************************************************
         * GLOBAL VAR
         ***************************************************************************/
        var $htContent = $('#htContent'),
                $htInstance = $htContent.handsontable('getInstance'),
                $selectUnitKerja = $('#satker'),
                $selectPegawai = $('#selectPegawai'),
                dataDropdownPegawai = $.parseJSON('<?php echo $dataDropdownPegawai ?>'),
                dataDropdownPegawaiByUnit = [],
                dataAbsen = [],
                tglHariIni = getServerDate(),
                splitHariIni = tglHariIni.split('-'),
                dataDropdownStatusPresensi = $.parseJSON('<?php echo $dataDropdownStatusPresensi ?>'),
                textDropdownStatusPresensi = $.parseJSON('<?php echo $textDropdownStatusPresensi ?>'),
                requestedTab = '<?php echo $requestedTab; ?>',
                setDefaultSatkerOpt = '<?php echo $setDefaultSatkerOpt; ?>'
                isPegawaiOutsource = '<?php echo $isPegawaiOutsource; ?>'
                ;

        var date_validator_regexp = /^\d{2}\/\d{2}\/\d{4}$/,
                time_validator_regexp = /^\d{2}\:\d{2}$/
                ;

        if (requestedTab) {
            if (requestedTab == 'transfer_kehadiran') {

                // to modify url without reload the page
                currentUrl = window.location.href;
                sPageUrl = window.location.search;
                window.history.replaceState({}, document.title, currentUrl.replace(sPageUrl, ""));


                $('#lnkTransferKehadiran').tab('show');
            }
        } else {
            $('#lnkSinkronisasiPresensi').tab('show');
        }

        $('.date').datetimepicker({
            format: 'dd-MM-yyyy',
            pickTime: false,
            endDate: currentDate(getServerDate()),
            autoclose: true
        });

        function currentDate(strDate) {
            splitDate = strDate.split('-');
            d = splitDate[0];
            m = splitDate[1];
            y = splitDate[2];

            dNumber = parseInt(d);
            mNumber = parseInt(m) - 1;


            return new Date(y, mNumber, dNumber, 23, 59, 59);
        }


        var objAjaxGetPegawaiByUnit = null;
        function getPegawaiByUnit(includeLoadDataSinkron) {
            var loadFlag = false;

            if (typeof includeLoadDataSinkron == 'undefined' || includeLoadDataSinkron) {
                loadFlag = true;
            }
            var idUnit = $selectUnitKerja.val();
            if (idUnit != '') {
                if (objAjaxGetPegawaiByUnit) {
                    objAjaxGetPegawaiByUnit.abort();
                }

                var bulan = $('#selectBulanAwal').val();
                var tahun = $('#selectTahunAwal').val();
                var statusPegawai = $('#statusPegawai').val();

                objAjaxGetPegawaiByUnit = $.ajax({
                    url: "<?php echo site_url('sdm/trans_status_shift_absensi/getPegawaiByUnit'); ?>",
                    type: "post",
                    dataType: 'json',
                    data: $('#frmFilterSinkron').serializeObject(),
                    success: function (response) {

                        $selectPegawai.empty();
                        $selectPegawai.html(optionsPegawai(response.dataPegawai));
                        $selectPegawai.val(gTmpSelectedPegawai);

                        var kodePegawai = $selectPegawai.val();

                        let params = $.extend({}, $('#frmFilterSinkron').serializeObject());
                        checkIsVerified(params, function (response) {
                            if (response.isVerified) {
                                $('#btnRunSync').prop('disabled', true);
                                $('#cbRunVerify').prop('checked', true);
                                // $('#checker').prop('disabled', true);
                            } else {
                                $('#btnRunSync').prop('disabled', false);
                                $('#cbRunVerify').prop('checked', false);
                                // $('#checker').prop('disabled', false);
                            }

                            gStatusVerifSinkron = response.isVerified;
                        });

                        if (loadFlag) {
                            ajaxLoadDataSinkron(function (response) {

                                if (response.data.length > 0) {

                                    var statusVerifAll;
                                    for (var currRow = 0; currRow < response.data.length; currRow++) {
                                        if (response.data[currRow].statusVerifPerHari == 'false') {
                                            statusVerifAll = false;
                                            break;
                                        } else {
                                            statusVerifAll = true;
                                        }
                                    }

                                    gStatusCheckedAll = statusVerifAll;
                                    $htInstance.loadData(response.data);
                                    if(response.data.length) {
                                        $('#checker').prop('checked', gStatusCheckedAll);
                                    } else {   
                                        $('#checker').prop('checked', false);
                                    }

                                } else {
                                    $htInstance.loadData([]);
                                }
                            });
                        }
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

        // INIT SECTION
        $('#satker').multiselect({
            includeSelectAllOption: false,
            enableFiltering: true,
            enableCaseInsensitiveFiltering: true,
            maxHeight: 200,
            buttonClass: 'btn',
            buttonWidth: '350px',
            buttonText: function (options, select) {

                if (options.length === 0) {
                    return '-- Silakan pilih --';
                } else {
                    var labels = [];
                    options.each(function () {
                        if ($(this).attr('label') !== undefined) {
                            labels.push($(this).attr('label').trim());
                        } else {
                            labels.push($(this).text().trim());
                        }
                    });
                    return labels.join(', ') + '';
                }
            },
            templates: {
                filter: '<li class="multiselect-item filter"><div class="input-group"><span class="input-group-addon"><i class="fa fa-lg fa-search"></i></span><input class="form-control multiselect-search" type="text"></div></li>',
                filterClearBtn: '<span class="input-group-btn"><button class="btn btn-default multiselect-clear-filter" type="button"><i class="fa fa-lg fa-times-circle"></i></button></span>',
            },
            onChange: function (element, checked) {
                if (element) {
                    var currentMsuKode = element.val();
                    if (checked) {
                        var arrChkElm = []
                                , arrChkVal = []
                                ;

                        $('ul.multiselect-container input[type="checkbox"]').each(function (i, val) {
                            var regex = new RegExp('^' + currentMsuKode + '.*'); // LIKE VAR%
                            var $currentVal = $(val)
                                    ;


                            if ($currentVal.val().match(regex)) {
                                arrChkElm.push($currentVal);

                                arrChkVal.push($(val).val());
                            }
                        });
                        $selectUnitKerja.multiselect('select', arrChkVal);
                    }
                    getPegawaiByUnit();
                }
            }
        });

        $('#statusPegawai').multiselect({
            includeSelectAllOption: false,
            enableFiltering: true,
            enableCaseInsensitiveFiltering: true,
            maxHeight: 200,
            buttonClass: 'btn',
            buttonWidth: '130px',
            buttonText: function (options, select) {

                if (options.length === 0) {
                    return '-- Silakan pilih --';
                } else {
                    var labels = [];
                    options.each(function () {
                        if ($(this).attr('label') !== undefined) {
                            labels.push($(this).attr('label').trim());
                        } else {
                            labels.push($(this).text().trim());
                        }
                    });
                    return labels.join(', ') + '';
                }
            },
            templates: {
                filter: '<li class="multiselect-item filter"><div class="input-group"><span class="input-group-addon"><i class="fa fa-lg fa-search"></i></span><input class="form-control multiselect-search" type="text"></div></li>',
                filterClearBtn: '<span class="input-group-btn"><button class="btn btn-default multiselect-clear-filter" type="button"><i class="fa fa-lg fa-times-circle"></i></button></span>',
            },
            onChange: function (element, checked) {
                if (element) {
                    getPegawaiByUnit(true);
                }
            }
        });

        getPegawaiByUnit(false);

        initTable();

        var tglHariIni = getServerDate(),
                splitHariIni = tglHariIni.split('-');
        $('#selectBulanAwal').val(splitHariIni[1]);
        $('#selectTahunAwal').val(splitHariIni[2]);

        $(document).on('change', '#selectPegawai', function (event) {
            var $this = $(this);
            gTmpSelectedPegawai = $this.find('option:selected').val();

            ajaxLoadDataSinkron(function (response) {

                if (response.data.length > 0) {

                    var statusVerifAll;
                    for (var currRow = 0; currRow < response.data.length; currRow++) {
                        if (response.data[currRow].statusVerifPerHari == 'false') {
                            statusVerifAll = false;
                            break;
                        } else {
                            statusVerifAll = true;
                        }
                    }

                    gStatusCheckedAll = statusVerifAll;
                    $htInstance.loadData(response.data);
                    // if(response.data.length) {
                    //     $('#checker').prop('checked', gStatusCheckedAll);
                    // } else {
                    //     $('#checker').prop('checked', false);
                    // }


                } else {
                    $htInstance.loadData([]);
                }

                var idUnit = $selectUnitKerja.val();
                var kodePegawai = $selectPegawai.val();
                var bulan = $('#selectBulanAwal').val();
                var tahun = $('#selectTahunAwal').val();

                let params = $.extend({}, $('#frmFilterSinkron').serializeObject());
                checkIsVerified(params, function (response) {
                    if (response.isVerified) {
                        gStatusCheckedAll = true;
                        $('#btnRunSync').prop('disabled', true);
                        $('#cbRunVerify').prop('checked', true);
                        // $('#checker').prop('disabled', true);
                    } else {
                        gStatusCheckedAll = false;
                        $('#btnRunSync').prop('disabled', false);
                        $('#cbRunVerify').prop('checked', false);
                        // $('#checker').prop('disabled', false);
                    }

                    gStatusVerifSinkron = response.isVerified;
                });
            });
        });

        $(document).on('change', '#selectBulanAwal, #selectTahunAwal', function (event) {
            getPegawaiByUnit(true);
        });

        function checkIsVerified(params, callback) {
            $.ajax({
                url: '<?php echo site_url('sdm/trans_sinkronisasi_presensi/checkIsVerified') ?>',
                type: 'post',
                dataType: 'json',
                data: params,
                beforeSend: function (jqXHR) {
                    gStatusCheckedAll = false;

                    showLoadingNotification('Sedang mengecek status verifikasi. Mohon tunggu.');
                },
                success: callback,
                error: function (jqXHR) {
                    console.log('statusText: ' + jqXHR.statusText);
                },
                complete: function (jqXHR) {
                    hideLoadingNotification();
                }
            });
        }

        $(document).on('click', '#btnRunSync', function (event) {
            /*bootbox.dialog("Sinkron ulang akan menghapus data lama dan membuat data baru kembali. Apakah yakin ingin melanjutkan?",
             [{
             label: '<i class="fa fa-lg fa-check"></i> Ya',
             class: 'btn-primary',
             callback: function () {
             runSync();
             }
             },
             {
             label: 'TIdak',
             icon: '<i class="fa fa-ok"></i>',
             class: 'btn-danger',
             }]
             );
             */
            runSync();
            event.stopImmediatePropagation();
        });

        function runSync() {
            tglAwal = $('#selectBulanAwal').val() + '-' + $('#selectTahunAwal').val();

            unitKerja = $selectUnitKerja.val();

            transferPresensi(function (response) {
                //console.log(response);
                var $htContentTransferKehadiran = $('#htContentTransferKehadiran'),
                $htInstanceTransferKehadiran = $htContentTransferKehadiran.handsontable('getInstance');


                $htInstanceTransferKehadiran.selectCell(0, 0);
                $htInstanceTransferKehadiran.loadData(response['dataAbsen']);

                // SET FILTER STATUS KE ALL
                let params = $.extend({}, $('#frmFilterSinkron').serializeObject());
                $.ajax({
                    url: "<?php echo site_url('sdm/trans_sinkronisasi_presensi/runSync'); ?>",
                    type: 'post',
                    dataType: 'json',
                    data: params,
                    beforeSend: function (jqXHR) {
                        showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
                    },
                    success: function (response) {

                        if (response['isAllPegawaiInRoot']) {
                            bootbox.alert('Data sinkronisasi All Pegawai tidak dapat dilakukan di level Unit Kerja ini.');
                        } else {
			    if(!response['allowSync']) {
				bootbox.alert(response.msg);
				
				return false;
			    }
                            if (response['isKosong'] == '0') {

                                var statusVerifAll;
                                for (var currRow = 0; currRow < response.syncData.length; currRow++) {
                                    if (response.syncData[currRow].statusVerifPerHari == 'false') {
                                        statusVerifAll = false;
                                        break;
                                    } else {
                                        statusVerifAll = true;
                                    }
                                }

                                gStatusCheckedAll = statusVerifAll;
                                $htInstance.loadData(response.syncData);
                                if(response.syncData.length) {
                                    $('#checker').prop('checked', gStatusCheckedAll);
                                } else {
                                    $('#checker').prop('checked', false);
                                }
                            } else {
                                bootbox.alert('Shift pegawai: <b>' + response['namaPegawai'] + '</b> pada tanggal ' + response['tglShiftKosong'] + ' masih kosong. Mohon lengkapi data shift thd pegawai yg bersangkutan.');
                            }
                        }
                    },
                    error: function (jqXHR) {
                        console.log('statusText on error: ' + jqXHR.statusText);
                        $htInstance.loadData([]);
                    },
                    complete: function (jqXHR) {
                        hideLoadingNotification();
                    }
                });
                $htContent.handsontable({readOnly: true});
            }, 'sinkron');

        }

        $(document).on('click', '#cbRunVerify', function (event) {
            var $this = $(this);
            var isChecked = $this.is(':checked');
            var idUnit = $selectUnitKerja.val();
            var kodePegawai = $selectPegawai.val();
            var bulan = $('#selectBulanAwal').val();
            var tahun = $('#selectTahunAwal').val();

            let params = $.extend({}, $('#frmFilterSinkron').serializeObject());
            if (idUnit != '00') {
                if (isChecked) {
                    ajaxIncompleteInOut(params, function (response) {
                        if (response.status) {
                            var str = '';
                            $.each(response.data, function (i, val) {
                                str += '<tr>';
                                str += '<td>' + (i + 1) + '</td>';
                                str += '<td>' + val.nama + '</td>';
                                str += '<td>' + val.tanggal + '</td>';
                                str += '<td>' + val.jamDatang + '</td>';
                                str += '<td>' + val.jamPulang + '</td>';
                                str += '</tr>';
                            });
                            $('#tbdIncompleteInOut').empty();
                            $('#tbdIncompleteInOut').append(str);
                            $('#modalInfoIncompleteInOut').modal('show');
                        } else {
                            runVerif(params);
                        }
                    });

                } else {
                    $.ajax({
                        url: '<?php echo site_url('sdm/trans_sinkronisasi_presensi/cekVerifLap'); ?>',
                        type: 'post',
                        dataType: 'json',
                        data: params,
                        error: function (xhr, ajaxOptions, thrownError) {
                            bootbox.alert('Terjadi kesalahan saat mengecek verif laporan.');
                        },
                        beforeSend: function () {
                            $('#loading').modal('show');
                        },
                        success: function (response) {
                            if (response.status) {
                                $('#modalKonfirmasiUser').modal('show');

                            } else {
                                $this.prop("checked", true);
                                bootbox.alert(response.msg);
                            }

                        },
                        complete: function () {
                            $('#loading').modal('hide');
                        }
                    });

                }
            }
            return false;
        });

        function runVerif(params) {
            $.ajax({
                url: '<?php echo site_url('sdm/trans_sinkronisasi_presensi/runVerify'); ?>',
                type: 'post',
                dataType: 'json',
                data: params,
                beforeSend: function (jqXHR) {
                    showLoadingNotification('Sedang menjalankan proses verifikasi data. Mohon tunggu.');
                },
                success: function (response) {
                    if (response.verifySuccess) {
                        $('#btnRunSync').prop('disabled', true);
                        $('#cbRunVerify').prop('checked', true);

                        $('#btnViewResult').click();

                        bootbox.alert('Verifikasi data berhasil dilakukan.');
                    } else {

                        if (response.unsyncPeg.namaPegawai) {
                            bootbox.alert('<h4>Verifikasi belum dilakukan.</h4><br>Sebelum verifikasi, semua pegawai harus disinkronkan lebih dulu.<br>Pegawai yang belum disinkronkan: <b>' + response.unsyncPeg.namaPegawai + '</b>');
                        } else {
                            bootbox.alert(response.msg);
                        }
                    }
                },
                error: function (jqXHR) {
                },
                complete: function (jqXHR) {
                    hideLoadingNotification();
                }
            });
        }

        $(document).on('click', '#btnOkModalKonfirmasiUser', function (event) {
            var isChecked = $('#cbRunVerify').is(':checked');

            $.ajax({
                url: '<?php echo site_url('sdm/trans_sinkronisasi_presensi/validateUserVerif'); ?>',
                type: 'post',
                dataType: 'json',
                data: $('#formKonfirmUser').serializeObject(),
                beforeSend: function (jqXHR) {
                    showLoadingNotification();
                },
                success: function (response) {
                    if (response.valid) {
                        var alasanBatalVerif = $('#txtAlasanBatalVerif').val();

                        let params = $.extend({}, $('#frmFilterSinkron').serializeObject(), {alasanBatalVerif: alasanBatalVerif});
                        if (response.isSdmGroupSpv == true) {
                            if (alasanBatalVerif) {
                                $.ajax({
                                    url: '<?php echo site_url('sdm/trans_sinkronisasi_presensi/runBatalVerify'); ?>',
                                    type: 'post',
                                    dataType: 'json',
                                    data: params,
                                    beforeSend: function (jqXHR) {
                                        showLoadingNotification('Sedang menjalankan proses batal verifikasi. Mohon tunggu.');
                                    },
                                    success: function (response) {
                                        if (response.batalVerifySuccess) {
                                            $('#btnRunSync').prop('disabled', false);
                                            $('#cbRunVerify').prop('checked', false);
                                            gStatusVerifSinkron = false;

                                            $('#btnViewResult').click();

                                            bootbox.alert('Batal verifikasi data berhasil dilakukan.');
                                        } else {
                                            bootbox.alert('Verifikasi data belum berhasil. Mohon ulangi kembali.');
                                        }
                                    },
                                    error: function (jqXHR) {
                                    },
                                    complete: function (jqXHR) {
                                        $('#modalKonfirmasiUser').modal('hide');
                                        hideLoadingNotification();
                                    }
                                });
                            } else {
                                bootbox.alert("Alasan batal verif harus diisi.");
                            }
                        } else {
                            bootbox.alert('User login tidak mempunyai hak akses membatalkan verifikasi!', function () {
                                $('#confirmUser').focus();
                            });
                        }

                    } else {
                        if (isChecked) {
                            $('#cbRunVerify').prop('checked', true);
                        } else {
                            $('#cbRunVerify').prop('checked', false);
                        }


                        bootbox.alert('Data login tidak sesuai!', function () {
                            $('#confirmUser').focus();
                        });

                    }
                },
                complete: function (jqXHR) {
                    hideLoadingNotification();
                }
            });
            event.stopImmediatePropagation;
        });

        $(document).on('click', '#btnUbah', function () {
            $htContent.handsontable({readOnly: false});
        });

        $(document).on('shown', '#modalKonfirmasiUser', function (e) {
            $('#confirmUser').focus();
        });

        $(document).on('hidden', '#modalKonfirmasiUser', function (e) {
            $('#confirmUser').val('');
            $('#confirmPassword').val('');
            $('#txtAlasanBatalVerif').val('');
        });

        /***********************************************************************
         * HT SECTION
         **********************************************************************/
        function initTable() {
            $htContent.handsontable({
                data: dataAbsen,
                readOnly: true,
                startRows: 1,
                minRows: 15,
                height: 450,
                currentRowClassName: 'currentRow',
                scrollH: 'auto',
                scrollV: 'auto',
                stretchH: 'all',
                rowHeaders: true,
                multiSelect: true,
                fillHandle: false,
                removeRowPlugin: true,
                enterMoves: {row: 0, col: 1},
                enterBeginsEditing: false,
                dataSchema: {
                    detId: null,
                    kodePegawai: null,
                    namaPegawai: null,
                    tanggal: null,
                    tanggalFlag: null,
                    statusKerjaKode: null,
                    statusKerjaText: null,
                    jamShiftMasuk: null,
                    jamShiftKeluar: null,
                    jamHadirMasuk: null,
                    jamHadirKeluar: null,
                    jamLemburMulai: null,
                    jamLemburSelesai: null,
                    jamTerlambatMulai: null,
                    jamTerlambatSelesai: null,
                    jamPulgCptMulai: null,
                    jamPulgCptSelesai: null,
                    jmlAbsenSakit: null,
                    jmlAbsenIjin: null,
                    jmlAbsenAlpa: null,
                    jmlAbsenLibur: null,
                    jmlAbsenCuti: null,
                    jmlAbsenLain: null,
                    keterangan: null,
                    statusVerifPerHari: 'false',
                    tglVerifPerHari: null,
                    readOnlyStatusKerja: 'false',
                },
                //colWidths: [5, 15, 8, 8],
                colHeaders: function (col) {
                    var txt;

                    switch (col) {
                        case 0:
                            txt = "<b>STATUS VERIF</b> <br> <input type='checkbox' id='checker'";
                            txt += gStatusCheckedAll ? ' checked="checked"' : '';
                            txt += gStatusVerifSinkron ? ' disabled' : '';
                            txt += ">";

                            return txt;
                        case 1:
                            return '<b>TGL. VERIF</b>';
                        case 2:
                            return '<b>NAMA PEGAWAI</b>';
                        case 3:
                            return '<b>TANGGAL</b>';
                        case 4:
                            return '<b>STATUS KERJA</b>';
                        case 5:
                            return '<b>JAM SHIFT <br> MASUK</b>';
                        case 6:
                            return '<b>JAM SHIFT <br> KELUAR</b>';
                        case 7:
                            return '<b>JAM HADIR <br> MASUK</b>';
                        case 8:
                            return '<b>JAM HADIR <br> KELUAR</b>';
                        case 9:
                            return '<b>JAM LEBIH <br> MULAI</b>';
                        case 10:
                            return '<b>JAM LEBIH <br> SELESAI</b>';
                        case 11:
                            return '<b>JAM TERLAMBAT <br> MULAI</b>';
                        case 12:
                            return '<b>JAM TERLAMBAT <br> SELESAI</b>';
                        case 13:
                            return '<b>JAM PULG. CPT <br> MULAI</b>';
                        case 14:
                            return '<b>JAM PULG. CPT <br> SELESAI</b>';
                        case 15:
                            return '<b>S</b>';
                        case 16:
                            return '<b>I</b>';
                        case 17:
                            return '<b>A</b>';
                        case 18:
                            return '<b>L</b>';
                        case 19:
                            return '<b>C</b>';
                        case 20:
                            return '<b>LAIN</b>';
                        case 21:
                            return '<b>ALASAN</b>';
                    }
                },
                columns: [
                    {
                        data: 'statusVerifPerHari',
                        type: 'checkbox',
                        align: 'center'
                    },
                    {
                        data: 'tglVerifPerHari',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'namaPegawai',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'tanggal',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'statusKerjaText',
                        type: 'autocomplete',
                        source: textDropdownStatusPresensi,
                        readOnly: false
                    },
                    {
                        data: 'jamShiftMasuk',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'jamShiftKeluar',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'jamHadirMasuk',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'jamHadirKeluar',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'jamLemburMulai',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'jamLemburSelesai',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'jamTerlambatMulai',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'jamTerlambatSelesai',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'jamPulgCptMulai',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'jamPulgCptSelesai',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'jmlAbsenSakit',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'jmlAbsenIjin',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'jmlAbsenAlpa',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'jmlAbsenLibur',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'jmlAbsenCuti',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'jmlAbsenLain',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'keterangan',
                        type: 'text',
                        readOnly: true
                    }
                ],
                cells: function (row, col, prop) {
                    this.renderer = tabelRender
                },
                beforeKeyDown: function (event) {
                    //beforeKeyDown(event);
                },
                afterChange: function (chg, src) {
                    afterChange(chg, src);
                },
                onSelection: function (chg, src) {
                    //                tabelTindakanOnSelec(chg, src);
                },
                afterLoadData: function (row, col, prop, cellProperties) {
                    //tabelTindakanAffterLoadData(row, col, prop, cellProperties);
                }
            });
            //            $htContent.handsontable({readOnly: true});
            $htInstance = $htContent.handsontable('getInstance');
        }

        // RENDER HANDS ON TABLE
        function tabelRender(instance, td, row, col, prop, value, cellProperties) {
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

            var isVerif = $('#cbRunVerify').is(':checked');
            if (prop == 'statusKerjaText' || prop == 'statusVerifPerHari') {
                if (isVerif) {
                    cellProperties.readOnly = true;
                } else {
                    cellProperties.readOnly = false;
                }
            }

            var readOnlyStatusKerja = instance.getDataAtRowProp(row, 'readOnlyStatusKerja');
            // if (readOnlyStatusKerja == 'true') {
            //         if (prop == 'statusKerjaText') {
            //                 cellProperties.readOnly = true;
            //         }
            // } else {
            //         if (prop == 'statusKerjaText') {
            //                 cellProperties.readOnly = false;
            //         }
            // }
        }

        function afterChange(chg, src) {
            if (src === 'edit') {
                if (chg) {

                    if (chg[0][1] === 'statusKerjaText') {
                        //chg[0][0] = baris
                        //chg[0][1] = nama colom
                        //chg[0][2] = value sebelum
                        //chg[0][3] = value sekarang
                        var optionText = chg[0][3],
                                pilihKode = '',
                                match = false,
                                rowNumber = (chg[0][0]) + 1
                                ;

                        if (chg[0][2] != chg[0][3]) {

                            // get detId
                            var detId = $htInstance.getDataAtRowProp(chg[0][0], 'detId');

                            if (detId) {
                                bootbox.dialog("Apakah anda yakin akan mengubah status kerja pada baris ke-" + rowNumber,
                                        [{
                                                label: '<i class="fa fa-lg fa-check"></i> Ya',
                                                class: 'btn-primary',
                                                callback: function () {

                                                    $.each(dataDropdownStatusPresensi, function () {
                                                        if (this.text.trim() == optionText.trim()) {
                                                            match = true;
                                                            pilihKode = this.id;
                                                        }
                                                    });

                                                    if (match === false) {
                                                        // JIKA TIDAK KETEMU
                                                        $htInstance.setDataAtRowProp(chg[0][0], 'statusKerjaText', chg[0][2], 'manual');
                                                    } else {


                                                        $.ajax({
                                                            url: '<?php echo site_url('sdm/trans_sinkronisasi_presensi/editStatusKerja') ?>',
                                                            type: 'post',
                                                            dataType: 'json',
                                                            data: {
                                                                detId: detId,
                                                                statusKerjaKode: pilihKode
                                                            },
                                                            beforeSend: function () {
                                                                showLoadingNotification("Sedang menyimpan perubahan data..");
                                                            },
                                                            success: function (response) {
                                                                if (response.status) {
                                                                    // JIKA KETEMU SET KODE VALUE
                                                                    $htInstance.setDataAtRowProp(chg[0][0], 'statusKerjaKode', pilihKode, 'manual');
                                                                } else {
                                                                    $htInstance.setDataAtRowProp(chg[0][0], 'statusKerjaText', chg[0][2], 'manual');
                                                                }

                                                                bootbox.alert(response.msg);
                                                            },
                                                            error: function () {
                                                                bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, harap hubungi administrator.");
                                                            },
                                                            complete: function () {
                                                                hideLoadingNotification();
                                                            }
                                                        });
                                                    }
                                                }
                                            },
                                            {
                                                label: 'TIdak',
                                                icon: '<i class="fa fa-ok"></i>',
                                                class: 'btn-danger',
                                                callback: function () {
                                                    $htInstance.setDataAtRowProp(chg[0][0], 'statusKerjaText', chg[0][2], 'manual');
                                                }
                                            }]
                                        );
                            } else {
                                $htInstance.setDataAtRowProp(chg[0][0], 'statusKerjaText', chg[0][2], 'manual');
                            }
                        }
                    }
                    ;

                    if (chg[0][1] === 'statusVerifPerHari') {
                        //chg[0][0] = baris
                        //chg[0][1] = nama colom
                        //chg[0][2] = value sebelum
                        //chg[0][3] = value sekarang
                        var row = chg[0][0],
                                prop = chg[0][1],
                                preVal = chg[0][2],
                                curVal = chg[0][3]
                                ;

                        var curDetId = $htInstance.getDataAtRowProp(row, 'detId');

                        if (curDetId) {
                            $.ajax({
                                url: '<?php echo site_url('sdm/trans_sinkronisasi_presensi/doToggleVerifPerHari') ?>',
                                type: 'post',
                                dataType: 'json',
                                data: {
                                    detId: curDetId,
                                    statusVerif: curVal
                                },
                                beforeSend: function () {
                                    showLoadingNotification("Sedang memproses verifikasi..");
                                },
                                success: function (response) {
                                    if (response.status) {
                                        $htInstance.setDataAtRowProp(row, 'tglVerifPerHari', response.tglVerif, 'manual');
                                    } else {
                                        $htInstance.setDataAtRowProp(row, prop, preVal, 'manual');

                                        bootbox.alert(response.msg);
                                    }
                                },
                                error: function () {
                                    bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, harap hubungi administrator.");
                                },
                                complete: function () {
                                    hideLoadingNotification();
                                }
                            });
                        } else {
                            $htInstance.setDataAtRowProp(row, prop, preVal, 'manual');
                        }
                    }
                    // fix bad value on checkbox delete/backspace
                    $cellmeta = $htInstance.getCellMeta(chg[0][0], $htInstance.propToCol(chg[0][1]));
                    if (typeof $cellmeta.checkedTemplate !== 'undefined') {
                        if (chg[0][3] == '') {
                            $htInstance.setDataAtRowProp(chg[0][0], chg[0][1], $cellmeta.uncheckedTemplate, 'manual');
                        }
                        ;
                    }
                    ;
                }
                ;
            }
            ;
        }

        $('#btnViewResult').on('click', function (event) {

            ajaxLoadDataSinkron(function (response) {

                if (response.data.length > 0) {

                    var statusVerifAll;
                    for (var currRow = 0; currRow < response.data.length; currRow++) {
                        if (response.data[currRow].statusVerifPerHari == 'false') {
                            statusVerifAll = false;
                            break;
                        } else {
                            statusVerifAll = true;
                        }
                    }

                    gStatusCheckedAll = statusVerifAll;
                    $htInstance.loadData(response.data);
                    if(response.data.length) {
                        $('#checker').prop('checked', gStatusCheckedAll);
                    } else {
                        $('#checker').prop('checked', false);
                    }

                } else {
                    $('#btnRunSync').click();
                }
            });
        });

        function ajaxLoadDataSinkron(callback) {
            var tglAwal = $('#selectBulanAwal').val() + '-' + $('#selectTahunAwal').val()
                    , unitKerja = $selectUnitKerja.val()
                    ;

            $.ajax({
                url: '<?php echo site_url('sdm/trans_sinkronisasi_presensi/loadDataSinkron') ?>',
                type: 'post',
                dataType: 'json',
                data: $('#frmFilterSinkron').serializeObject(),
                beforeSend: function () {
                    showLoadingNotification("Sedang memuat data..");
                },
                success: callback,
                error: function () {
                    bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, harap hubungi administrator.");
                },
                complete: function () {
                    hideLoadingNotification();
                }

            });
        }

        $('a[data-toggle="tab"]').on('shown', function (e) {
            var $this = $(this);

            if ($this.prop('id') == 'lnkTransferKehadiran') {

            } else if ($this.prop('id') == 'lnkSinkronisasiPresensi') {
                $htInstance.render();
            }

            e.preventDefault();
        });

        $(document).on('change', '#checker', function (e) {

            if (!$('#cbRunVerify').is(':checked')) {
                var $this = $(this),
                        isCheckedAll = $this.is(':checked'),
                        currentData = $htInstance.getData(),
                        arrToggleVerif = [],
                        tglAwal = $('#selectBulanAwal').val() + '-' + $('#selectTahunAwal').val(),
                        currentDate = getServerDate(),
                        splitCurrentDate = currentDate.split('-'),
                        dateCmpFlag = splitCurrentDate[2] + '' + splitCurrentDate[1] + '' + splitCurrentDate[0];
                ;

                if (isCheckedAll) {
                    gStatusCheckedAll = true;

                    for (var currRow = 0; currRow < currentData.length; currRow++) {
                        if (currentData[currRow].statusVerifPerHari == 'false' && currentData[currRow].tanggalFlag <= dateCmpFlag) {
                            arrToggleVerif.push({
                                detId: currentData[currRow].detId
                            });
                        }
                    }
                } else {
                    gStatusCheckedAll = false;

                    for (var currRow = 0; currRow < currentData.length; currRow++) {
                        arrToggleVerif.push({
                            detId: currentData[currRow].detId
                        });
                    }
                }

                let params = $.extend({}, $('#frmFilterSinkron').serializeObject(), {tipeVerif:gStatusCheckedAll, arrToggleVerif: arrToggleVerif});
                $.ajax({
                    url: '<?php echo site_url('sdm/trans_sinkronisasi_presensi/doToggleVerifPerHariArray') ?>',
                    type: 'post',
                    dataType: 'json',
                    data: params,
                    beforeSend: function () {
                        if (gStatusCheckedAll) {
                            showLoadingNotification("Sedang memproses verifikasi..");
                        } else {
                            showLoadingNotification("Sedang memproses batal verifikasi..");
                        }
                    },
                    success: function (response) {
                        if (response.status) {
                            $htInstance.loadData(response.data);
                        } else {
                            $this.prop('checked', false);
                        }
                        bootbox.alert(response.msg);
                    },
                    error: function () {
                        bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, harap hubungi administrator.");
                    },
                    complete: function () {
                        hideLoadingNotification();
                    }
                });
            } else {
                return false;
            }
        });

        function ajaxIncompleteInOut(params, callback) {
            $.ajax({
                url: '<?php echo site_url('sdm/trans_sinkronisasi_presensi/incompleteInOut') ?>',
                type: 'post',
                dataType: 'json',
                data: params,
                beforeSend: function () {
                    showLoadingNotification("Sedang megecek kelengkapan jam datang dan pulang pegawai..");
                },
                success: callback,
                error: function (jqXHR, status) {
                    bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, harap hubungi administrator.");
                },
                complete: function (jqXHR, status) {
                    hideLoadingNotification();
                }
            });
        }

        $('#btnOkModalInfoIncompleteInOut').on('click', function () {
            $('#modalInfoIncompleteInOut').modal('hide');
            let params = $.extend({}, $('#frmFilterSinkron').serializeObject());
            runVerif(params);
        });

        if(isPegawaiOutsource) {
            $('#cbIsPegawaiOutsource').prop('checked', true);
            $('#cbIsPegawaiOutsource').prop('disabled', true);
            onChangeIsPegawaiOutsource();
        } else {
            $('#cbIsPegawaiOutsource').prop('checked', false);
            onChangeIsPegawaiOutsource();
        }

        $(document).on('change', '#cbIsPegawaiOutsource', function() {
            onChangeIsPegawaiOutsource();
        });

        function onChangeIsPegawaiOutsource() {
            let $this = $('#cbIsPegawaiOutsource');
            let params = {};

            if($this.is(':checked')) {
                $('#satker').multiselect('disable');
                params.isOutsource = '1';
            } else {
                $('#satker').multiselect('enable');
                params.isOutsource = '0';
            }

            $.ajax({
                url: '<?php echo site_url('sdm/trans_sinkronisasi_presensi/getRefStatusPegawai') ?>',
                type: 'post',
                dataType: 'json',
                data: params,
                beforeSend: function (jqXHR) {

                },
                success: function(response) {
                    $('#statusPegawai').multiselect("dataprovider", response.data);
                },
                error: function (jqXHR) {
                    console.log('statusText: ' + jqXHR.statusText);
                },
                complete: function (jqXHR) {
                    hideLoadingNotification();
                }
            });
        }
    }); // end of document ready
</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<?php $this->load->view('sdm/view_general'); ?>