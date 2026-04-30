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
</style>

<form id="frmPreviewLaporan">
        <div class="btn-group">
        </div>

        <span class="blinker right">SDM - LAPORAN RINGKAS KEHADIRAN DETAIL</span>
        <div class="row-fluid well">
                <table>
                        <tr>
                                <td style="width: 100px;">Unit Kerja</td>
                                <td>
                                        <?php showDropdownSatkerByUserPrivilege('name="satker" id="satker" style="width: 350px;" multiple'); ?>
                                </td>
                                <td style="padding-left: 20px; padding-right: 5px">Periode</td>
                                <td colspan="2">
                                        <?php
                                        dropdownBulan('id="selectBulan" name="bulan" class="input-small"');
                                        dropdownTahun('id="selectTahun" name="tahun" class="input-small"');
                                        ?>

                                </td>
                                <td style="padding-left: 20px; padding-right: 5px">
                                        <button type="button" id="btnPreview" class="btn btn-primary"><i class="icon-file icon-white"></i>Preview</button>
                                </td>
                                <td style="padding-left: 20px; padding-right: 5px">
                                        <div class="btn-group">
                                                <button type="button" id="btnCetakLaser" class="btn btn-danger"><i class="icon-print icon-white"></i>Cetak PDF</button>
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
                <p><b>Keterangan:</b></p>
                <table>
                        <tr>
                                <td>SD</td>
                                <td>: Sakit Dengan Surat Keterangan Dokter</td>
                        </tr>
                        <tr>
                                <td>IR</td>
                                <td>: Ijin Resmi per Surat Pribadi/Keluarga</td>
                        </tr>
                        <tr>
                                <td>A</td>
                                <td>: Alpa/Tanpa Keterangan</td>
                        </tr>
                        <tr>
                                <td>CR</td>
                                <td>: Cuti Resmi</td>
                        </tr>
                        <tr>
                                <td>TR</td>
                                <td>: Tugas Resmi Ditunjukkan Dengan Surat Tugas Untuk Kepentingan Dinas</td>
                        </tr>
                        <tr>
                                <td>LA</td>
                                <td>: Lain-lain</td>
                        </tr>
                </table>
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
                                $selectBulan = $('#selectBulan'),
                                $selectTahun = $('#selectTahun'),
                                dataRingkasKehadiran = [],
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
                                }
                                else {
                                        var labels = [];
                                        options.each(function () {
                                                if ($(this).attr('label') !== undefined) {
                                                        labels.push($(this).attr('label').trim());
                                                }
                                                else {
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

                $(document).on('click', '#btnPreview', function () {
                        showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');

                        $.ajax({
                                url: "<?php echo site_url('sdm/laporan_ringkas_kehadiran_detail/previewLaporan'); ?>",
                                type: 'post',
                                dataType: 'json',
                                data: {
                                        msuKode: $selectUnitKerja.val(),
                                        bulan: $selectBulan.val(),
                                        tahun: $selectTahun.val()
                                },
                                success: function (response) {
                                        //console.log(response);
                                        dataRingkasKehadiran = response['dataRingkasKehadiran'];
                                        $htInstance.selectCell(0, 0);
                                        $htInstance.loadData(dataRingkasKehadiran);
                                },
                                error: function (jqXHR) {
                                        console.log('statusText: ' + jqXHR.statusText);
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
                                                url: '<?php echo site_url('sdm/laporan_ringkas_kehadiran_detail/printLaporan') ?>',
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

                        var sinkron = false,
                                        notifMsg = '';

                        $.ajax({
                                url: "<?php echo site_url('sdm/laporan_ringkas_kehadiran/cekVerifSinkron'); ?>",
                                type: 'post',
                                dataType: 'json',
                                async: false,
                                data: {
                                        msuKode: msuKode,
                                        bulan: bulan,
                                        tahun: tahun
                                },
                                beforeSend: function () {
                                        showLoadingNotification('Sedang mengecek status verif data sinkron presensi..');
                                },
                                success: function (response) {
                                        sinkron = response.status;
                                        notifMsg = response.msg;
                                },
                                error: function () {
                                        bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, harap hubungi administrator.");
                                },
                                complete: function () {
                                        hideLoadingNotification();
                                }
                        });

                        if (sinkron) {
                                window.open('<?php echo site_url('sdm/laporan_ringkas_kehadiran_detail/printLaporanPdf'); ?>?' + strMsuKode + '&bulan=' + bulan + '&tahun=' + tahun, "PrintWindow", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
                        } else {
                                bootbox.alert(notifMsg);
                        }
                });

                /***********************************************************************
                 * HT SECTION
                 **********************************************************************/
                function initTable() {
                        $htContent.handsontable({
                                data: dataRingkasKehadiran,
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
                                dataSchema: {
                                        nip: null,
                                        namaPegawai: null,
                                        totalDinas: null,
                                        hadirKerja: null,
                                        hadirLibur: null,
                                        sd: null,
                                        ir: null,
                                        a: null,
                                        cr: null,
                                        tr: null,
                                        la: null,
                                        terlambat_1_30: null,
                                        terlambat_31_60: null,
                                        terlambat_61_90: null,
                                        terlambat_91: null,
                                        pulangCepat_1_30: null,
                                        pulangCepat_31_60: null,
                                        pulangCepat_61_90: null,
                                        pulangCepat_91: null,
                                        jamEfektif: null
                                },
                                colWidths: [60, 150, 20, 20, 20, 20, 20, 20, 20, 20, 20, 20, 20, 20, 20, 20, 20, 20, 20, 20],
                                colHeaders: [
                                        '<b>NIP</b>',
                                        '<b>Nama Pegawai</b>',
                                        '<b>Total<br>Dinas</b>',
                                        '<b>Hadir di Hari</b>',
                                        '<b>Ketidakhadiran</b>',
                                        '<b>Terlambat</b>',
                                        '<b>Pulang Cepat</b>',
                                        '<b>Jam<br>Efektif</b>'
                                ],
                                afterGetColHeader: function (col, TH) {
                                        if (col >= 3) {


                                                if (col == 3) {
                                                        TH.colSpan = 2;
                                                } else if (col == 4) {
                                                        TH.colSpan = 6;
                                                } else if (col == 5 || col == 6) {
                                                        TH.colSpan = 4;
                                                } else {
                                                        TH.rowSpan = 2;
                                                }

                                                // do this stuff only on last loop
                                                if (col == 19) {
                                                        var second_tr = '<tr>';
                                                        second_tr += '<th><b>Kerja</b></th>';
                                                        second_tr += '<th><b>Libur</b></th>';
                                                        second_tr += '<th><b>SD</b></th>';
                                                        second_tr += '<th><b>IR</b></th>';
                                                        second_tr += '<th><b>A</b></th>';
                                                        second_tr += '<th><b>CR</b></th>';
                                                        second_tr += '<th><b>TR</b></th>';
                                                        second_tr += '<th><b>LA</b></th>';
                                                        second_tr += '<th><b>1 <u><</u> 30</b></th>';
                                                        second_tr += '<th><b>31 <u><</u> 60</b></th>';
                                                        second_tr += '<th><b>61 <u><</u> 90</b></th>';
                                                        second_tr += '<th><b><u>></u> 91</b></th>';
                                                        second_tr += '<th><b>1 <u><</u> 30</b></th>';
                                                        second_tr += '<th><b>31 <u><</u> 60</b></th>';
                                                        second_tr += '<th><b>61 <u><</u> 90</b></th>';
                                                        second_tr += '<th><b><u>></u> 91</b></th>';

                                                        second_tr += '</tr>';
                                                        $('#htContent table.htCore thead tr:eq(0) th:eq(0)').prop('rowSpan', 2);
                                                        $('#htContent table.htCore thead tr:eq(1)').remove();
                                                        $('#htContent table.htCore thead').append(second_tr);
                                                }

                                        }
                                        else {
                                                TH.rowSpan = 2;
                                        }
                                },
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
                                                data: 'totalDinas',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'hadirKerja',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'hadirLibur',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'sd',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'ir',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'a',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'cr',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'tr',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'la',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'terlambat_1_30',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'terlambat_31_60',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'terlambat_61_90',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'terlambat_91',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'pulangCepat_1_30',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'pulangCepat_31_60',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'pulangCepat_61_90',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'pulangCepat_91',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'jamEfektif',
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
                        }
                        else if (cellProperties.type === 'numeric') {
                                Handsontable.NumericCell.renderer.apply(this, arguments);
                        }
                        else if (cellProperties.type === 'date') {
                                Handsontable.DateCell.renderer.apply(this, arguments);
                        }
                        else if (cellProperties.type === 'autocomplete') {
                                Handsontable.AutocompleteCell.renderer.apply(this, arguments);
                                td.title = 'Ketik untuk menampilkan pilihan...';
                        }
                        else {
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