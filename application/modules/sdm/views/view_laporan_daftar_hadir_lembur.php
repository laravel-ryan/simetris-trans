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
</style>

<form id="frmPreviewLaporan">
    <div class="btn-group">
    </div>

    <span class="blinker right">SDM - LAPORAN KELEBIHAN JAM KERJA HARIAN PEGAWAI</span>
    <div class="row-fluid well">
        <table>
            <tr>
                <td style="width: 80px;">Unit Kerja</td>
                <td>
                    <?php showDropdownSatkerByUserPrivilege('name="kodeUnit[]" id="satker" style="width: 350px;" multiple'); ?>
                </td>
                <td style="padding-left: 20px; width: 45px;">Tanggal</td>
                <td style="white-space: nowrap;">
                    <div id="dateTanggal" class="input-append date">
                        <input class="input-small" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAwal" id="inputTanggalAwal" data-placement="bottom" readonly>
                        <span class="add-on">
                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                        </span>
                    </div>
                    <span>s/d</span>
                    <div id="dateTanggal" class="input-append date">
                        <input class="input-small" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAkhir" id="inputTanggalAkhir" data-placement="bottom" readonly>
                        <span class="add-on">
                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                        </span>
                    </div>
                </td>
            </tr>
            <tr>
                <td>Nama Pegawai</td>
                <td>
                    <select id="selectPegawai" name="kodePegawai" style="width: 350px;">
                    </select>
                    <span id="selectPegawaiSpinner" class="small-spinner" style="display: none;"></span>
                </td>
                <td></td>
                <td>
                    <div class="btn-group">
                        <button type="button" id="btnPreview" class="btn btn-primary"><i class="icon-file icon-white"></i> Preview</button>
                        <button type="button" id="btnCetakLaser" class="btn btn-danger"><i class="icon-print icon-white"></i> Cetak PDF</button>
                        <button type="button" id="btnCetak" class="btn btn-primary"><i class="icon-print icon-white"></i>Cetak LX</button>
                    </div>
                </td>
            </tr>
        </table>
    </div>
    <div class="row-fluid well">
        <fieldset>
            <!--<legend>Laporan Ringkas Kehadiran Karyawan/Pegawai</legend>-->

            <div class="span12" style="margin-left: 0px;">
                <div id="htContent"></div>
            </div>
        </fieldset>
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

<script type="text/javascript">
    $(document).ready(function () {
        /***************************************************************************
         * GLOBAL VAR
         ***************************************************************************/
        var $htContent = $('#htContent'),
                $htInstance = $htContent.handsontable('getInstance'),
                $selectUnitKerja = $('#satker'),
                $inputTanggalAwal = $('#inputTanggalAwal'),
                $inputTanggalAkhir = $('#inputTanggalAkhir'),
                colHeaders = '<?php echo $colHeaders ?>',
                dataStatusHadirHarian = [],
                $selectPegawai = $('#selectPegawai'),
                setDefaultSatkerOpt = '<?php echo $setDefaultSatkerOpt; ?>'
                ;

        var date_validator_regexp = /^\d{2}\/\d{2}\/\d{4}$/,
                time_validator_regexp = /^\d{2}\:\d{2}$/
                ;

        $("#inputTanggalAwal, #inputTanggalAkhir").val(getServerDate());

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

        // INIT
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

        initTable();

        $("#htContent thead").html(colHeaders);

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

        $(document).on('click', '#btnPreview', function () {
            $.ajax({
                url: "<?php echo site_url('sdm/laporan_daftar_hadir_lembur/previewLaporan'); ?>",
                type: 'post',
                dataType: 'json',
                data: $('#frmPreviewLaporan').serializeObject(),
                beforeSend: function (jqXHR) {
                    showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
                },
                success: function (response) {
                    //console.log(response);
                    $htInstance.selectCell(0, 0);
                    $htInstance.loadData(response['dataStatusHadirHarian']);
                },
                error: function (jqXHR) {
                    console.log('statusText: ' + jqXHR.statusText);
                },
                complete: function (jqXHR) {
                    hideLoadingNotification();
                }
            });
            $htContent.handsontable({readOnly: true});
        });

        $(document).on('click', '#btnCetak', function (event) {
            bootbox.confirm("Anda yakin ingin mencetak?", function (confirm) {
                if (confirm) {
                    var kodePegawai = $selectPegawai.val();

                    var postDtpkId = '';

                    var arrDtpkId = [];
                    $.each($htInstance.getData(), function (i, row) {
                        if (row.statusCetak == '1') {
                            arrDtpkId.push(row.dtpkId);
                        }
                    });

                    let data = $('#frmPreviewLaporan').serializeObject();

                    data = $.extend(data, {
                        unitText: $('#satker option:selected').text(),
                        arrDtpkId: arrDtpkId
                    });
                    $.ajax({
                        url: '<?php echo site_url('sdm/laporan_daftar_hadir_lembur/printLaporan') ?>',
                        type: 'post',
                        dataType: 'json',
                        data: data,
                        beforeSend: function (jqXHR) {
                            showLoadingNotification("Sedang meminta data data dari server");
                        },
                        success: function (response) {
                            bootbox.alert(response['message']);
                        },
                        error: function (jqXHR) {
                            console.log('statusText: ' + jqXHR.statusText);
                        },
                        complete: function (jqXHR) {
                            hideLoadingNotification();
                        }
                    });
                }
                event.stopImmediatePropagation();
            });
        });

        $(document).on('click', '#btnCetakLaser', function () {
            var kodeUnit = $selectUnitKerja.val(),
                    tanggalAwal = $inputTanggalAwal.val(),
                    tanggalAkhir = $inputTanggalAkhir.val(),
                    kodePegawai = $selectPegawai.val();

            var strMsuKode = '',
                    countMsuKode = kodeUnit.length;
            ;

            $.each(kodeUnit, function (i, val) {
                strMsuKode += 'kodeUnit[]=' + val;

                if (i < countMsuKode - 1) {
                    strMsuKode += '&';
                }
            });

            var strKodePegawai = '';
            if (kodePegawai.length) {
                strKodePegawai = 'kodePegawai=' + kodePegawai;
            }

            var strDtpkId = '';
            $.each($htInstance.getData(), function (i, row) {
                if (row.statusCetak == '1') {
                    strDtpkId += 'arrDtpkId[]=' + row.dtpkId;

                    strDtpkId += '&';
                }
            });

            window.open('<?php echo site_url('sdm/laporan_daftar_hadir_lembur/printLaporanPdf'); ?>?' + strMsuKode + '&tanggalAwal=' + tanggalAwal + '&tanggalAkhir=' + tanggalAkhir + '&' + strKodePegawai + '&' + strDtpkId, "PrintWindow", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
        });
		
		$(document).on('changeDate', '#dateTanggal', function() {
			getPegawaiByUnit();
		});

        function getPegawaiByUnit() {
            var kodeUnit = $selectUnitKerja.val();
			var tanggal = $('#inputTanggalAwal').val();
			
            if (kodeUnit != '') {
                let data = $('#frmPreviewLaporan').serializeObject();

                $.extend(data,{
                    idUnit: data.kodeUnit
                });

                $.ajax({
                    url: "<?php echo site_url('sdm/trans_status_shift_absensi/getPegawaiByUnit'); ?>",
                    type: "post",
                    dataType: 'json',
                    data: data,
                    success: function (response) {
                        $selectPegawai.empty();
                        $selectPegawai.html(optionsPegawai(response.dataPegawai));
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

        /***********************************************************************
         * HT SECTION
         **********************************************************************/
        function initTable() {
            $htContent.handsontable({
                data: dataStatusHadirHarian,
                startRows: 1,
                height: 350,
                currentRowClassName: 'currentRow',
                scrollH: 'auto',
                scrollV: 'auto',
                stretchH: 'all',
                rowHeaders: true,
                multiSelect: true,
                copyRowsLimit: 5000,
                fillHandle: false,
                removeRowPlugin: true,
                enterMoves: {row: 0, col: 1},
                enterBeginsEditing: false,
                //manualColumnResize: true,
                dataSchema: {
                    dtpkId: null,
                    statusCetak: '0',
                    kodePegawai: null,
                    nip: null,
                    namaPegawai: null,
                    tanggal: null,
                    jamLebihMulai: null,
                    jamLebihSelesai: null
                },
                //colWidths: [25, 30, 12, 13, 12, 13, 12, 12, 15],
//                colHeaders: [
//                    '<b>NIP/NIK</b>',
//                    '<b>NAMA PEGAWAI</b>',
//                    '<b>TOTAL DINAS</b>',
//                    '<b>JAM</b>',
//                    '<b>STATUS</b>',
//                    '<b>READER</b>',
//                    '<b>AKTIF</b>',
//                ],
                columns: [
                    {
                        data: 'statusCetak',
                        type: 'checkbox',
                        checkedTemplate: '1',
                        uncheckedTemplate: '0',
                        align: 'center',
                        readOnly: false
                    },
                    {
                        data: 'nip',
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
                        data: 'jamLebihMulai',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'jamLebihSelesai',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'jumlahLebihKerja',
                        type: 'text',
                        readOnly: true
                    },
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
        }

        function afterChange(chg, src) {
            if (src === 'edit') {
                if (chg) {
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
    }); // end of document ready
</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<?php $this->load->view('sdm/view_general'); ?>