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
        .kolom-label {
                padding-left: 18px; 
                padding-right: 3px;
        }
        div.wrapper-judul {
                background-color: #333;
                color:#FFFFFF;
                margin: 0px;
                text-align: justify;
                /*width: 1250px;*/
                width: 100%;
        }
        h4.judul {
                display: inline-block;
                margin: 10px;
                padding: 0px;
                color: #FFFFFF;
        }

        .small-spinner-field {
                display: none;
                position: absolute;
                margin-top: -22px;
                margin-left: 190px;
        }
        .headerAction {
                margin-top: 5px;
                margin-right: 5px;
        }
</style>

<form id="frmPreviewLaporan">
        <div class="btn-group">
        </div>

        <span class="blinker right">SDM - LAPORAN PENGURANG PRESENSI</span>
        <div class="row-fluid well">
                <table>
                        <tr>
                                <td style="width: 80px;">Satuan Kerja</td>
                                <td>
                                        <?php showDropdownSatkerByUserPrivilege('name="satker[]" id="satker" style="width: 350px;" multiple'); ?>
                                </td>
                                <td>Periode</td>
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
                                <td>Status Verifikasi</td>
                                <td>
                                        <select id="selectStatusVerif" name="statusVerif" class="input-small">
                                                <option value="">--Semua Status--</option>
                                                <option value="0">Belum Verifikasi</option>
                                                <option value="1">Sudah Verifikasi</option>
                                        </select>
                                </td>
                                <td class="kolom-label">Nama Pegawai</td>
                                <td>
                                        <select id="selectPegawai" name="pegawai">
                                                <option value="">--Semua Pegawai--</option>
                                        </select>
                                        <span id="selectPegawaiSpinner" class="small-spinner small-spinner-field"></span>
                                </td>
                                <td class="kolom-label">
                                        <input type="checkbox" id="chkIncludePegawaiNolPersen" name="includePegawaiNolPersen" class="chkIncludePegawaiNolPersen" style="display: none !important;">
                                        <button type="button" id="btnPreview" class="btn btn-primary"><i class="icon-file icon-white"></i> Preview</button>
                                </td>
<!--                                <td style="padding-left: 20px; padding-right: 5px">
                                        <div class="btn-group">
                                                <button type="button" id="btnCetakLaser" class="btn btn-danger"><i class="icon-print icon-white"></i>Export Excel</button>
                                                <button type="button" id="btnCetak" class="btn btn-primary"><i class="icon-print icon-white"></i>Export PDF</button>
                                        </div>
                                </td>-->
                        </tr>
                </table>
        </div>
        <ul class="nav nav-tabs nav-well">
                <li class="active"><a href="#tabPengurangResume" id="lnkPengurangResume" data-toggle="tab">Resume Pengurang</a></li>
                <li><a href="#tabPengurangDetail" id="lnkPengurangDetail" data-toggle="tab">Detail Pengurang</a></li>
        </ul>
        <div class="row-fluid well">
                <div class="tab-content" style="margin-bottom: 20px; overflow: visible;">
                        <div class="tab-pane active" id="tabPengurangResume">
                                <div class="row-fluid wrapper-judul">
                                        <div class="span3">
                                                <h4 class="judul">RESUME LAPORAN PENGURANG</h4>
                                        </div>
                                        <div class="span9" style="text-align: right;">

                                                <div class="btn-group headerAction">
                                                        <label><input type="checkbox" id="chkIncludePegawaiNolPersenResume" name="includePegawaiNolPersenResume" class="chkIncludePegawaiNolPersen">&nbsp;Sertakan Pegawai Tanpa Pengurangan</label>                                                        
                                                </div>
                                                <div class="btn-group headerAction">
                                                                                                    <?php 
                                                if(!empty($previlage['validasi'])){
                                                    echo '<button type="button" id="btnExportExcelResume" class="btn btn-success"><i class="icon-print icon-white"></i> Export Excel</button>';
                                                }
                                                ?>

                                                        <!--<button type="button" id="btnExportPdfResume" class="btn btn-danger"><i class="icon-print icon-white"></i> Export PDF</button>-->
                                                </div>
                                        </div>
                                </div>
                                <div class="row-fluid" style="margin-left: 0px;">
                                        <div id="htContentResume"></div>
                                </div>
                        </div>
                        <div class="tab-pane" id="tabPengurangDetail">
                                <div class="row-fluid wrapper-judul">
                                        <div class="span3">
                                                <h4 class="judul">DETAIL LAPORAN PENGURANG</h4>
                                        </div>
                                        <div class="span9" style="text-align: right;">
                                                <div class="btn-group headerAction">
                                                        <label><input type="checkbox" id="chkIncludePegawaiNolPersenDetail" name="includePegawaiNolPersenDetail" class="chkIncludePegawaiNolPersen">&nbsp;Sertakan Pegawai Tanpa Pengurangan</label>
                                                </div>
                                                <div class="btn-group headerAction">
                                                                                                                                                        <?php 
                                                if(!empty($previlage['validasi'])){
                                                    echo '<button type="button" id="btnExportExcel" class="btn btn-success"><i class="icon-print icon-white"></i> Export Excel</button>';
                                                }
                                                ?>
                                                        
                                                        <!--<button type="button" id="btnExportPdf" class="btn btn-danger"><i class="icon-print icon-white"></i> Export PDF</button>-->
                                                </div>
                                        </div>
                                </div>
                                <div class="row-fluid" style="margin-left: 0px;">
                                        <div id="htContent"></div>
                                </div>
                        </div>
                </div>
        </div>
</form>

<!--END OF LOADING MODAL------------------------------------------------------------------------------------------------------------->
<script type="text/javascript" src="<?php echo base_url('assets/js/global/jquery.fileDownload.js') ?>"></script>
<script type="text/javascript">

        function getPegawaiByUnit() {

                var idUnit = $('#satker').val();

                if (idUnit != '') {
                        if (objAjaxGetPegawaiByUnit) {
                                objAjaxGetPegawaiByUnit.abort();
                        }

                        var objAjaxGetPegawaiByUnit = $.ajax({
                                url: "<?php echo site_url('sdm/trans_status_shift_absensi/getPegawaiByUnit'); ?>",
                                type: "post",
                                dataType: 'json',
                                data: {
                                        idUnit: idUnit
                                },
                                success: function (response) {

                                        $('#selectPegawai').empty();
                                        $('#selectPegawai').html(optionsPegawai(response.dataPegawai));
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

        $(document).ready(function () {
                /***************************************************************************
                 * GLOBAL VAR
                 ***************************************************************************/
                var $htContent = $('#htContent'),
                                $htInstance = $htContent.handsontable('getInstance'),
                                $htContentResume = $('#htContentResume'),
                                $htInstanceResume = $htContent.handsontable('getInstance'),
                                $selectUnitKerja = $('#satker'),
                                $selectBulan = $('#selectBulan'),
                                $selectTahun = $('#selectTahun'),
                                setDefaultSatkerOpt = '<?php echo $setDefaultSatkerOpt ?>'
                                ;

                var date_validator_regexp = /^\d{2}\/\d{2}\/\d{4}$/,
                                time_validator_regexp = /^\d{2}\:\d{2}$/
                                ;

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

                                        getPegawaiByUnit();
                                }
                        }
                });

                initTable();
                initTableResume();

                $(document).on('click', '#btnPreview', function () {

                        $.ajax({
                                url: "<?php echo site_url('sdm/laporan_pengurang_presensi/previewLaporan'); ?>",
                                type: 'post',
                                dataType: 'json',
                                data: $('#frmPreviewLaporan').serializeObject(),
                                beforeSend: function () {
                                        showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
                                },
                                success: function (response) {
                                        //console.log(response);
                                        $htInstance.loadData(response.dataDetail);
                                        $htInstanceResume.loadData(response.dataResume);

                                        if (response.dataDetail.length <= 0) {
                                                bootbox.alert("Tidak ada data untuk ditampilkan.");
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

                $(document).on('click', '#btnExportExcel, #btnExportExcelResume', function () {
                        var $this = $(this)
                                        , type = '';

                        if ($this.prop('id') == 'btnExportExcelResume') {
                                type = 'resume';
                        } else if ($this.prop('id') == 'btnExportExcel') {
                                type = 'detail';
                        }

                        var urldownload = "<?php echo site_url('sdm/laporan_pengurang_presensi/exportToExcel') ?>" + "?type=" + type + "&" + $('#frmPreviewLaporan').serialize();

                        $.fileDownload(urldownload, {
                                preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
                                failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>"
                        });
                        return false;
                });

                /***********************************************************************
                 * HT SECTION
                 **********************************************************************/
                function initTableResume() {
                        $htContentResume.handsontable({
                                data: [],
                                readOnly: true,
                                startRows: 1,
                                height: 510,
                                currentRowClassName: 'currentRow',
                                scrollH: 'auto',
                                scrollV: 'auto',
                                stretchH: 'all',
                                rowHeaders: true,
                                multiSelect: true,
                                copyRowsLimit: 10000,
                                fillHandle: false,
                                removeRowPlugin: true,
                                enterMoves: {row: 0, col: 1},
                                enterBeginsEditing: false,
                                //manualColumnResize: true,
                                dataSchema: {
                                        NIP: null,
                                        NAMA: null,
                                        SUBBAGIAN: null,
                                        TOTAL_PENGURANG: null
                                },
                                //colWidths: [5, 15, 8, 8],
                                colHeaders: [
                                        '<b><?=strtoupper(LABEL_NIP)?>/NIK</b>',
                                        '<b>NAMA PEGAWAI</b>',
                                        '<b>SATUAN KERJA</b>',
                                        '<b>TOTAL PENGURANG (%)</b>'
                                ],
                                columns: [
                                        {
                                                data: 'NIP',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'NAMA',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'SUBBAGIAN',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'TOTAL_PENGURANG',
                                                type: 'text',
                                                readOnly: true
                                        }
                                ],
                                /*cells: function (row, col, prop) {
                                 this.renderer = tabelRender
                                 },*/
                                beforeKeyDown: function (event) {
                                        //beforeKeyDown(event);
                                },
                                /*afterChange: function (chg, src) {
                                 afterChange(chg, src);
                                 },*/
                                onSelection: function (chg, src) {
                                        //                tabelTindakanOnSelec(chg, src);
                                },
                                afterLoadData: function (row, col, prop, cellProperties) {
                                        //tabelTindakanAffterLoadData(row, col, prop, cellProperties);
                                }
                        });
                        //            $htContent.handsontable({readOnly: true});
                        $htInstanceResume = $htContentResume.handsontable('getInstance');
                }

                function initTable() {
                        $htContent.handsontable({
                                data: [],
                                readOnly: true,
                                startRows: 1,
                                height: 510,
                                currentRowClassName: 'currentRow',
                                scrollH: 'auto',
                                scrollV: 'auto',
                                stretchH: 'all',
                                rowHeaders: true,
                                multiSelect: true,
                                copyRowsLimit: 10000,
                                fillHandle: false,
                                removeRowPlugin: true,
                                enterMoves: {row: 0, col: 1},
                                enterBeginsEditing: false,
                                //manualColumnResize: true,
                                dataSchema: {
                                        NIP: null,
                                        NAMA: null,
                                        HANDKEY: null,
                                        TANGGAL: null,
                                        JAM_MASUK: null,
                                        JAM_KELUAR: null,
                                        PENGURANG_TERLAMBAT: null,
                                        PENGURANG_PULANG_CEPAT: null,
                                        TOTAL_PENGURANG: null,
                                        STATUS_PRESENSI: null,
                                        STATUS_VERIF: null
                                },
                                //colWidths: [5, 15, 8, 8],
                                colHeaders: [
                                        '<b><?=strtoupper(LABEL_NIP)?>/NIK</b>',
                                        '<b>NAMA PEGAWAI</b>',
                                        '<b>NO. HANDKEY</b>',
                                        '<b>TANGGAL</b>',
                                        '<b>JAM DATANG</b>',
                                        '<b>JAM PULANG</b>',
                                        '<b>PENGURANG TERLAMBAT (%)</b>',
                                        '<b>PENGURANG PULANG CEPAT (%)</b>',
                                        '<b>TOTAL PENGURANG (%)</b>',
                                        '<b>STATUS PRESENSI</b>',
                                        '<b>STATUS VERIFIKASI</b>'
                                ],
                                columns: [
                                        {
                                                data: 'NIP',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'NAMA',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'HANDKEY',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'TANGGAL',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'JAM_MASUK',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'JAM_KELUAR',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'PENGURANG_TERLAMBAT',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'PENGURANG_PULANG_CEPAT',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'TOTAL_PENGURANG',
                                                type: 'text',
                                                readOnly: true,
                                                columnSorting: true
                                        },
                                        {
                                                data: 'STATUS_PRESENSI',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'STATUS_VERIF',
                                                type: 'checkbox',
                                                checkedTemplate: '1',
                                                uncheckedTemplate: '0',
                                                align: 'center',
                                                readOnly: true
                                        }
                                ],
                                cells: function (row, col, prop) {
                                        this.renderer = tabelRender
                                },
                                beforeKeyDown: function (event) {
                                        //beforeKeyDown(event);
                                },
                                /*afterChange: function (chg, src) {
                                 afterChange(chg, src);
                                 },*/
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

                $(document).on('change', '.chkIncludePegawaiNolPersen', function (e) {
                        var $this = $(this)
                                        , value = false;
                        ;


                        if ($this.is(':checked')) {
                                value = true;
                        }

                        $('.chkIncludePegawaiNolPersen').prop('checked', value);

                        $('#btnPreview').trigger('click');
                });

                $('a[data-toggle="tab"]').on('shown', function (e) {
                        var $this = $(this);

                        if ($this.prop('id') == 'lnkPengurangResume') {
                                $htInstanceResume.render();
                        } else if ($this.prop('id') == 'lnkPengurangDetail') {
                                $htInstance.render();
                        }

                        e.preventDefault();
                });
        }); // end of document ready
</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<?php $this->load->view('sdm/view_general'); ?>