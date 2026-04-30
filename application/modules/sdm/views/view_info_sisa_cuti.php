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
    .modal-medium-width{
        width: 850px !important;
        /* must be half of the width */
        margin-left: -425px;
    }        
    td > label{
        display: inline;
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
    p.pTitleCenter {
        text-align: center;
        margin: 10px 0px 10px 0px;
    }
    table.custom-head td{
        border: 1px solid #dddddd;
    }
    .table thead td {
        text-align: center;
        vertical-align: middle;
    }
    div.wrapper-judul{
        background-color: #333;
        color:#FFFFFF;
        margin: 0px;
        text-align: justify;
        /*width: 1250px;*/
        width: 100%;
    }
    h4.judul{
        display: inline-block;
        margin: 10px;
        padding: 0px;
        color: #FFFFFF;
    }
    .input-prepend {
        margin-bottom: 0px !important;
    }
    .input-prepend > span.add-on {
        margin-top: 0px !important;
        margin-bottom: 0px !important;
    }
</style>

<form id="frmPreviewLaporan">
    <div class="btn-group">
    </div>

    <span class="blinker right">SDM - INFO SISA CUTI PEGAWAI</span>
    <div class="row-fluid well">
        <table>
            <tr>
                <td style="width: 100px;">Unit Kerja</td>
                <td>
                    <?php showDropdownSatkerByUserPrivilege('name="satker[]" id="satker" style="width: 350px;" multiple'); ?>
                </td>
                <td style="padding-left: 20px; padding-right: 5px">Periode</td>
                <td colspan="2">
                    <select id="selectTahun" name="tahun" class="input-small">
                        <?php echo $optionTahun; ?>
                    </select>
                    <select class="input-small" id="selectBulan" name="bulan">
                        <option value="">-- Semua --</option>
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

                </td>
                <td style="padding-left: 20px; padding-right: 5px">
                    <button type="button" id="btnPreview" class="btn btn-primary"><i class="icon-file icon-white"></i>Preview</button>
                </td>
                <td style="padding-left: 20px; padding-right: 5px">
                    <div class="btn-group">
                        <button type="button" id="btnCetakLaser" class="btn btn-danger"><i class="icon-print icon-white"></i>Cetak PDF</button>
                        <button type="button" id="btnExportExcel" class="btn btn-success"><i class="icon-excel icon-white"></i>Unduh Excel</button>
                    </div>
                </td>
            </tr>
        </table> 
    </div>
    <div class="row-fluid well">
        <fieldset>
            <div class="wrapper-judul">
                <h4 class="judul"></h4>
            </div>
            <div class="row-fluid">
                <div id="htContent"></div>
            </div>
        </fieldset>
        <div class="row-fluid" style="margin-top: 5px;">
            <div class="input-prepend">
                <span class="add-on">Total Data</span>
                <input type="text" id="infoTotalData" class="tanggal_cari" readonly>
            </div>
        </div>
    </div>
</form>

<!--BEGIN LOADING MODAL------------------------------------------------------------------------------------------------------------->
<div id="mdlDetailCutiDiambil" class="modal active hide modal-medium-width modal-center" role="dialog" aria-labelledby="mdlUsulanPelatihanLabel" aria-hidden="true" data-keyboard="false">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlDetailCutiDiambilLabel">Cuti Yang Sudah Diambil</h3>
    </div>
    <div class="modal-body">
        <div class="wrapper-judul">
            <h4 class="judul">DETAIL DATA</h4>
        </div>
        <div id="htContentDetail"></div>
    </div>
    <div class="modal-footer">
        <button id="btnTutupDetail" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
    </div>
</div>
<!--END OF MODAL------------------------------------------------------------------------------------------------------------->

<script type="text/javascript">
    $(document).ready(function () {
        /***************************************************************************
         * GLOBAL VAR
         ***************************************************************************/
        var $htContent = $('#htContent'),
                $htInstance = $htContent.handsontable('getInstance'),
                $htContentDetail = $('#htContentDetail'),
                $htInstanceDetail = $htContentDetail.handsontable('getInstance'),
                $selectUnitKerja = $('#satker'),
                $selectBulan = $('#selectBulan'),
                $selectTahun = $('#selectTahun'),
                setDefaultSatkerOpt = '<?php echo $setDefaultSatkerOpt ?>'
                ;

        var date_validator_regexp = /^\d{2}\/\d{2}\/\d{4}$/,
                time_validator_regexp = /^\d{2}\:\d{2}$/
                ;

        $("#inputTanggal").val(getServerDate());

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
                }
            }
        });

        initTable();
        initTableDetail();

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

        toastr.options = {
            "closeButton": false,
            "debug": false,
            "newestOnTop": false,
            "progressBar": false,
            "positionClass": "toast-bottom-full-width",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };

        $(document).on('click', '#btnPreview', function () {

            $.ajax({
                url: "<?php echo site_url('sdm/info_sisa_cuti/previewLaporan'); ?>",
                type: 'post',
                dataType: 'json',
                data: $('#frmPreviewLaporan').serializeObject(),
                beforeSend: function () {
                    showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
                },
                success: function (response) {

                    $('#infoTotalData').val('');
                    if (response.status) {
                        var data = response.data;

                        $htInstance.selectCell(0, 0);
                        $htInstance.loadData(data);

                        var totalData = data.length;

                        $('#infoTotalData').val(totalData);

                    } else {
                        toastr["error"](response.msg);
                    }
                },
                error: function (jqXHR) {

                    bootbox.alert("Data belum berhasil dimuat. Mohon ulangi kembali.");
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
                    $.ajax({
                        url: '<?php echo site_url('sdm/info_sisa_cuti/printLaporan') ?>',
                        type: 'post',
                        dataType: 'json',
                        data: {
                            kodeUnit: $selectUnitKerja.val(),
                            unitText: $('#satker option:selected').text(),
                            bulan: $selectBulan.val(),
                            tahun: $selectTahun.val()
                        },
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
                            //console.log('statusText: '+jqXHR.statusText);
                        }
                    });
                }
                event.stopImmediatePropagation();
            });
        });

        $(document).on('click', '#btnCetakLaser', function () {
            var msuKode = $selectUnitKerja.val(),
                    bulan = $selectBulan.val(),
                    tahun = $selectTahun.val()
                    ;

            var strMsuKode = '',
                    countMsuKode = msuKode.length;
            ;

            $.each(msuKode, function (i, val) {
                strMsuKode += 'msuKode[]=' + val;

                if (i < countMsuKode - 1) {
                    strMsuKode += '&';
                }
            });

            window.open('<?php echo site_url('sdm/info_sisa_cuti/printLaporanPdf'); ?>?' + strMsuKode + '&bulan=' + bulan + '&tahun=' + tahun, "PrintWindow", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");

        });

        $(document).on('click', '#btnExportExcel', function() {
            var urldownload = "<?php echo site_url('sdm/info_sisa_cuti/exportExcel') ?>";
            $.fileDownload(urldownload, {
                preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
                failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
                httpMethod: "POST",
                data:  $('#frmPreviewLaporan').serialize(),
            });
            
            return false;
        });

        /***********************************************************************
         * HT SECTION
         **********************************************************************/
        function initTable() {
            $htContent.handsontable({
                data: [],
                readOnly: true,
                startRows: 1,
                minRows: 15,
                height: 370,
                currentRowClassName: 'currentRow',
                scrollH: 'auto',
                scrollV: 'auto',
                stretchH: 'all',
                rowHeaders: true,
                multiSelect: false,
                copyRowsLimit: 5000,
                fillHandle: false,
                removeRowPlugin: true,
                enterMoves: {row: 0, col: 1},
                enterBeginsEditing: false,
                //manualColumnResize: true,
                dataSchema: {
                    kodePegawai: null,
                    nip: null,
                    namaPegawai: null,
                    totalCutiDiambil: null,
                    sisaHakCuti: null,
                    btnDetailCutiDiambil: ''
                },
                colWidths: [3, 8, 2, 2, 1],
                colHeaders: [
                    '<b><?=strtoupper(LABEL_NIP)?>/NIK</b>',
                    '<b>NAMA PEGAWAI</b>',
                    '<b>TOTAL CUTI <br>DIAMBIL</b>',
                    '<b>SISA HAK CUTI TAHUNAN</b>',
                    '<b><i class="fa fa-lg fa-calendar-o"></i></b>'
                ],
                columns: [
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
                        data: 'totalCutiDiambil',
                        type: 'text',
                        align: 'right',
                        readOnly: true
                    },
                    {
                        data: 'sisaHakCuti',
                        type: 'text',
                        align: 'right',
                        readOnly: true
                    },
                    {
                        data: 'btnDetailCutiDiambil',
                        type: 'text',
                        readOnly: true
                    }
                ],
                cells: function (row, col, prop) {
                    this.renderer = tabelRender
                },
                /*beforeKeyDown: function (event) {
                 //beforeKeyDown(event);
                 },
                 afterChange: function (chg, src) {
                 afterChange(chg, src);
                 },*/
                afterSelectionEnd: function (r1, c1, r2, c2) {
                    afterSelectionEndHtInstance(r1, c1, r2, c2);
                }
            });

            $htInstance = $htContent.handsontable('getInstance');
        }

        // RENDER HANDS ON TABLE
        function tabelRender(instance, td, row, col, prop, value, cellProperties) {
            Handsontable.TextCell.renderer.apply(this, arguments);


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
            /*if (cellProperties.backgroundColor) {
             td.style.backgroundColor = cellProperties.backgroundColor;
             }
             ;*/

            if (prop == 'btnDetailCutiDiambil') {

                var btn = '<i class="fa fa-lg fa-list-alt"></i>';

                $(td).empty().append(btn);
                $(td).css('cursor', 'pointer');
                $(td).css('cursor', 'pointer');
                $(td).addClass('btn-info');
                $(td).css({
                    textAlign: 'center'
                });

            }
        }

        function afterSelectionEndHtInstance(r1, c1, r2, c2) {

            var colBtnDetailCutiDiambil = $htInstance.propToCol('btnDetailCutiDiambil');

            if (c1 == colBtnDetailCutiDiambil) {
                var kodePegawai = $htInstance.getDataAtRowProp(r1, 'kodePegawai');

                if (kodePegawai) {
                    $.ajax({
                        url: '<?php echo site_url('sdm/info_sisa_cuti/loadDetailCuti'); ?>',
                        type: 'post',
                        dataType: 'json',
                        data: {
                            kodePegawai: kodePegawai,
                            tahun: $('#selectTahun option:selected').val()
                        },
                        beforeSend: function () {
                            showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                        },
                        success: function (response) {

                            if (response.status) {
                                $('#mdlDetailCutiDiambil').modal('show');
                                $htInstanceDetail.loadData(response.data);
                                $htInstanceDetail.selectCell(0, 0);
                            } else {
                                toastr.error(response.msg);
                            }
                        },
                        error: function () {
                            toastr.error("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                        },
                        complete: function () {
                            hideLoadingNotification();
                        }
                    });
                }
            }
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

        $(document).on('shown', '#mdlDetailCutiDiambil', function () {
            $htInstanceDetail.render();
        });

        function initTableDetail() {
            $htContentDetail.handsontable({
                data: [],
                readOnly: true,
                startRows: 1,
                minRows: 1,
                height: 350,
                currentRowClassName: 'currentRow',
                scrollH: 'auto',
                scrollV: 'auto',
                stretchH: 'all',
                rowHeaders: true,
                multiSelect: false,
                copyRowsLimit: 5000,
                fillHandle: false,
                removeRowPlugin: true,
                enterMoves: {row: 0, col: 1},
                enterBeginsEditing: false,
                //manualColumnResize: true,
                dataSchema: {
                    tglAwal: null,
                    tglAkhir: null,
                    statusAbsenKode: null,
                    statusAbsenText: null,
                    alasan: null,
                    jmlCuti: null
                },
                colWidths: [8, 8, 10, 15, 4],
                colHeaders: [
                    '<b>TGL. AWAL CUTI</b>',
                    '<b>TGL. AKHIR CUTI</b>',
                    '<b>JENIS CUTI</b>',
                    '<b>ALASAN CUTI</b>',
                    '<b>JML. CUTI</b>'
                ],
                columns: [
                    {
                        data: 'tglAwal',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'tglAkhir',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'statusAbsenText',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'alasan',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'jmlCuti',
                        type: 'text',
                        readOnly: true
                    }
                ]
            });

            $htInstanceDetail = $htContentDetail.handsontable('getInstance');
        }

    }); // end of document ready
</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<?php $this->load->view('sdm/view_general'); ?>