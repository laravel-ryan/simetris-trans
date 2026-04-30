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
</style>

<form id="frmPreviewLaporan">
    <div class="btn-group">
    </div>

    <span class="blinker right">SDM - LAPORAN JADWAL DINAS</span>
    <div class="row-fluid well">
        <table>
            <tr>
                <td style="width: 100px;">Unit Kerja</td>
                <td>
                    <?php showDropdownSatkerByUserPrivilege('name="satker[]" id="satker" style="width: 350px;" multiple'); ?>
                </td>
                <td style="padding-left: 20px; padding-right: 5px">Tanggal</td>
                <td colspan="2">
                    <select class="input-small" id="selectBulan" name="bulan">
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
                    <select id="selectTahun" name="tahun" class="input-small">
                        <?php echo $optionTahun; ?>
                    </select>

                </td>
                <td>
                    <select id="selectPegawai" name="pegawai" style="width: 150px; display: none;">
                    </select>
                    <span id="selectPegawaiSpinner" class="small-spinner" style="display: none;"></span>                    
                </td>
                <td style="padding-left: 20px; padding-right: 5px">
                    <button type="button" id="btnPreview" class="btn btn-primary"><i class="icon-file icon-white"></i>Preview</button>
                </td>
                <td style="padding-left: 20px; padding-right: 5px">
                    <div class="btn-group">
                        <button type="button" id="btnCetakLaser" class="btn btn-danger"><i class="icon-print icon-white"></i>Cetak PDF</button>
                        <!--<button type="button" id="btnCetak" class="btn btn-primary"><i class="icon-print icon-white"></i>Cetak LX</button>-->
                    </div>
                </td>
            </tr>
        </table> 
    </div>
    <div class="row-fluid well">
        <fieldset>
            <!--<legend>Laporan Ringkas Kehadiran Karyawan/Pegawai</legend>-->
            <div class="row-fluid wrapper-judul">
                <h4 class="judul">JADWAL DINAS PER PERIODE</h4>
            </div>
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

<div id="mdlProgressPreviewLaporan" class="modal hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="modal-body">
        <div class="progress progress-striped active">
            <div id="progressBarPreviewLaporan" class="bar"></div>
        </div>
        <div><span id="percentageTextPreviewLaporan" class="label label-info">0%</span></div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function () {
        /***************************************************************************
         * GLOBAL VAR
         ***************************************************************************/
        var $htContent = $('#htContent'),
                $htInstance = $htContent.handsontable('getInstance'),
                $selectUnitKerja = $('#satker'),
                $selectPegawai = $('#selectPegawai'),
                $selectBulan = $('#selectBulan'),
                $selectTahun = $('#selectTahun'),
//        colHeaders = '<?php echo $colHeaders ?>',
//        dataSchema = '<?php echo $dataSchema ?>',
//        columns = $.parseJSON('<?php echo $columns ?>')
                colHeaders = null,
                dataSchema = null,
                columns = null,
                setDefaultSatkerOpt = '<?php echo $setDefaultSatkerOpt; ?>',
                htData = []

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
        //initTable();
        initTable();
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
        
        var serverDate = getServerDate().split('-');
        $('#selectTahun').val(serverDate[2]);

        //        $("#htContent th").empty();
        //$("#htContent thead").html(colHeaders);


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
            // reset data
            htData = [];
            $htInstance.loadData([]);
            
            $('#progressBarPreviewLaporan').css({width: '0%'});
            $('#percentageTextPreviewLaporan').text('Sedang memproses. Mohon tunggu..');

            // previewLaporan();
			previewLaporanJadwal();
        });

        $(document).on('click', '#btnCetakLaser', function () {
            var msuKode = $selectUnitKerja.val(),
                    bulan = $selectBulan.val(),
                    tahun = $selectTahun.val()
                    ;

            var strMsuKode = '',
                    countMsuKode = msuKode.length;

            $.each(msuKode, function (i, val) {
                strMsuKode += 'idUnit[]=' + val;

                if (i < countMsuKode - 1) {
                    strMsuKode += '&';
                }
            });

            // window.open('<?php //echo site_url('sdm/laporan_jadwal_dinas/printLaporanPdf'); ?>?' + strMsuKode + '&bulan=' + bulan + '&tahun=' + tahun, "PrintWindow", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
            window.open('<?php echo site_url('sdm/laporan_jadwal_dinas/printLaporanJadwalPdf'); ?>?' + strMsuKode + '&bulan=' + bulan + '&tahun=' + tahun, "PrintWindow", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
        });

		function previewLaporanJadwal() {
                $.ajax({
                    url: "<?php echo site_url('sdm/laporan_jadwal_dinas/previewLaporanJadwal'); ?>",
                    type: 'post',
                    dataType: 'json',
                    data: {
                        idUnit: $selectUnitKerja.val(),
                        bulan: $selectBulan.val(),
                        tahun: $selectTahun.val()
                    },
                    beforeSend: function () {
                        $('#mdlProgressPreviewLaporan').modal('show');
                    },
                    success: function (response) {
                        colHeaders = response['colHeaders'];
                        columns = response['columns'];
                        $.each(response['data'], function (i, data) {
                            htData.push(data);
                        });
                        initTable();
                        $htInstance.loadData(htData);
                    },
                    error: function (jqXHR) {
                        $('#mdlProgressPreviewLaporan').modal('hide');
                        bootbox.alert("Data belum berhasil dimuat. Mohon ulangi kembali.");
                    },
                    complete: function (jqXHR) {
                         $('#mdlProgressPreviewLaporan').modal('hide');
                    }
                });
            
        }
		
        function previewLaporan(fromIdx, toIdx) {

            var $selectPegawaiOption = $selectPegawai.find('option');
            var totalPegawai = $selectPegawaiOption.length;
            var lastKodePegawai = $selectPegawai.find('option:last').val();
            var maxPostRow = 1;

            if (!fromIdx && !toIdx) {
                fromIdx = 0;
                toIdx = maxPostRow;
            }
            
            
            var arrPegawai = [];
            $selectPegawai.find('option').slice(fromIdx, toIdx).each(function (i, elm) {
                arrPegawai.push($(elm).val());
            });
                
            if (arrPegawai.length) {

                $.ajax({
                    url: "<?php echo site_url('sdm/laporan_jadwal_dinas/previewLaporan'); ?>",
                    type: 'post',
                    dataType: 'json',
                    data: {
                        idUnit: $selectUnitKerja.val(),
                        bulan: $selectBulan.val(),
                        tahun: $selectTahun.val(),
                        arrPegawai: arrPegawai
                    },
                    beforeSend: function () {
                        $('#mdlProgressPreviewLaporan').modal('show');
                    },
                    success: function (response) {

                        colHeaders = response['colHeaders'];
                        columns = response['columns'];
                        $.each(response['data'], function (i, data) {
                            htData.push(data);
                        });

                        // assign new value to -> fromIdx && toIdx
                        fromIdx = toIdx;
                        toIdx += maxPostRow;
                        initTable();

                        $htInstance.loadData(htData);
                        var widthPercentage = (toIdx / totalPegawai) >= 1 ? 1 : (toIdx / totalPegawai);
                        widthPercentage = widthPercentage * 100;

                        $('#progressBarPreviewLaporan').css({width: widthPercentage + '%'});
                        $('#percentageTextPreviewLaporan').text(Math.round(widthPercentage) + '%');

                        previewLaporan(fromIdx, toIdx);
                    },
                    error: function (jqXHR) {
                        
                        // assign new value to -> fromIdx && toIdx
                        fromIdx = toIdx;
                        toIdx += maxPostRow;
                        initTable();

                        $htInstance.loadData(htData);
                        var widthPercentage = (toIdx / totalPegawai) >= 1 ? 1 : (toIdx / totalPegawai);
                        widthPercentage = widthPercentage * 100;

                        $('#progressBarPreviewLaporan').css({width: widthPercentage + '%'});
                        $('#percentageTextPreviewLaporan').text(Math.round(widthPercentage) + '%');

                        previewLaporan(fromIdx, toIdx);
                        
                        console.log('statusText: ' + jqXHR.statusText);
                        //bootbox.alert("Data belum berhasil dimuat. Mohon ulangi kembali.");
                    },
                    complete: function (jqXHR) {
                        if (arrPegawai[arrPegawai.length-1] == lastKodePegawai) {
                            $('#percentageTextPreviewLaporan').text('Proses selesai!');

                            setTimeout(function () {
                                $('#mdlProgressPreviewLaporan').modal('hide');
                            }, 3000);

                        }
                    }
                });
            }
        }

        /***********************************************************************
         * HT SECTION
         **********************************************************************/
        function initTable() {
            $htContent.handsontable({
                data: [],
                readOnly: true,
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
                dataSchema: dataSchema,
                colHeaders: colHeaders,
                columns: columns,
//                columns: [
//                    {
//                        data: 'namaPegawai',
//                        type: 'text',
//                        readOnly: true
//                    },
//                    {
//                        data: '1',
//                        type: 'text',
//                        readOnly: true
//                    },
//                    {
//                        data: '2',
//                        type: 'text',
//                        readOnly: true
//                    }
//                ],
//                cells: function(row, col, prop) {
//                    this.renderer = tabelRender
//                },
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

        function getPegawaiByUnit() {
            var idUnit = $selectUnitKerja.val();
            if (idUnit != '') {
                $.ajax({
                    url: "<?php echo site_url('sdm/trans_status_shift_absensi/getPegawaiByUnit'); ?>",
                    type: "post",
                    dataType: 'json',
                    data: {
                        idUnit: idUnit
                    },
                    success: function (response) {
                        $selectPegawai.empty();
                        $selectPegawai.html(optionsPegawai(response.dataPegawai));
                    },
                    error: function (jqXHR) {
                        console.log('status: ' + jqXHR.statusText);
                    },
                    beforeSend: function () {
                        // $('#selectPegawaiSpinner').show();
                        $('#btnPreview').prop('disabled', true);
                    },
                    complete: function () {
                        // $('#selectPegawaiSpinner').hide();
                        $('#btnPreview').prop('disabled', false);
                    }
                });
            }
        }

        function optionsPegawai(optionsData) {
            // html = '<option value="">-- All --</option>';
            html = '';
            $.each(optionsData, function (i, v) {
                html += '<option value="' + v.pegawaiKode + '">' + v.pegawaiText + '</option>';
            });

            return html;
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