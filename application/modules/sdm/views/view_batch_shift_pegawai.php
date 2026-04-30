<link href="<?php echo base_url('assets/css/bootstrap-multiselect.css') ?>" rel="stylesheet">
<?php
if (empty($bootstrap3)) {

        echo '<link href="' . base_url("assets/css/bootstrap-multiselect-ext-bs2.css") . '" rel="stylesheet">';
}
?>
<style>
        .uppercase {
                text-transform: uppercase;
        }
        body {
                padding-bottom: 10px;
        }
        .handsontable .currentRow {
                background-color: rgba(82, 168, 236, 0.8);
        }
        .init-top {
                margin-top: -239px !important;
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
        .input-small-cs {
                width: 60px;
        }
        .select-small {
                width: 170px !important;
        }
        .toggle-place-holder {
                position: absolute;
                border: 1px solid rgba(98, 148, 197, 0.63);
                height: 20px;
                width: 213px;
                background-color: rgba(185, 215, 99, 0.69);
                margin-top: -43px;
                color: black;
                text-align: center;
                font-size: 13px;
                padding-bottom: 0px;
        }
        .place-holder-text {
                margin-top: 2px;
        }
</style>
<div class="row-fluid">
        <span class="blinker right" style="padding-bottom: 5px;">SDM - BATCH SHFT PEGAWAI</span>
</div>

<div class="row-fluid well">
        <form id="frmBatchShiftPegawai">
                <table>
                        <tr>
                                <td style="width: 60px;">Unit Kerja</td>
                                <td>
                                        <?php showDropdownSatkerByUserPrivilege('name="satker[]" id="satker" style="width: 350px;" multiple placeholder="-- Pilih Satker --"'); ?>
                                </td>
                                <td style="padding-left: 20px; padding-right: 5px">Tanggal</td>
                                <td style="width: 220px">
                                        <div id="dateTanggalAwal" class="input-append date">
                                                <input class="input-small-cs date-masked" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAwal" id="inputTanggalAwal" data-placement="bottom">
                                                <span class="add-on">
                                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                                </span>
                                        </div>
                                        <span style="margin: 0px 2px 0px 2px">s/d</span>
                                        <div id="dateTanggalAkhir" class="input-append date">
                                                <input class="input-small-cs date-masked" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAkhir" id="inputTanggalAkhir" data-placement="bottom">
                                                <span class="add-on">
                                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                                </span>
                                        </div>
                                </td>
                                <td nowrap style="padding-left: 10px; padding-right: 5px">Shift Awal
                                        <select id="selectShiftAwal" name="shiftAwal" class="select-small"></select>
                                        <span id="spinnerSelectShiftAwal" class="fa fa-lg fa-spinner fa-spin" style="display: none;"></span>
                                </td>
                                <td nowrap style="padding-right: 5px; text-align: center;">Ubah ke
                                        <select id="selectShiftAkhir" name="shiftAkhir" class="select-small"></select>
                                        <span id="spinnerSelectShiftAkhir" class="fa fa-lg fa-spinner fa-spin" style="display: none;"></span>
                                </td>                        
                                <td>
                                        <button type="button" id="btnPreview" class="btn btn-primary">Preview</button>
                                </td>
                        </tr>
                </table>
        </form>
</div>
<div class="row-fluid well">
        <div class="span12">
                <div class="row-fluid wrapper-judul">

                        <h4 class="judul">BATCH SHIFT PEGAWAI</h4>
                        <div class="btn-group" style="float: right; padding: 4px;">
                                <input type="text" id="inputKeteranganBatchShiftPegawai" name="keteranganBatchShiftPegawai" required placeholder="masukkan keterangan ubah">
                                <button type="button" id="btnConfirm" class="btn btn-primary" style="font-family: 'Faster One', cursive; font-size: medium;">MULAI <i class="fa fa-chevron-right"></i></button>
                        </div>
                </div>
                <div id="hotDaftarPegawaiShiftLama"></div>
        </div>
</div>

<script type="text/javascript">
        $(document).ready(function () {

                var $satker = $('#satker')
                                , $hotContentDaftarPegawaiShiftLama = $('#hotDaftarPegawaiShiftLama')
                                , $hotInstanceDaftarPegawaiShiftLama = null

                                ;
                $satker.multiselect({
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
                                                $satker.multiselect('select', arrChkVal);

                                                ajaxLoadShift();
                                        }
                                }
                        }
                });
                $('.date-masked').val(getServerDate());
                $('.date').datetimepicker({
                        format: 'dd-MM-yyyy',
                        pickTime: false,
                        autoclose: true
                });
                $('#dateTanggalAwal, #dateTanggalAkhir').on('changeDate', function () {
                        ajaxLoadShift();
                });
                $('#inputTanggalAwal, #inputTanggalAkhir').inputmask("d-m-y", {
                        oncomplete: function () {
                                ajaxLoadShift();
                        }
                });


                ajaxLoadShift();

                function ajaxLoadShift() {

                        var tglAwal = $('#inputTanggalAwal').val(),
                                        tglAkhir = $('#inputTanggalAkhir').val();
                        $.ajax({
                                url: '<?php echo site_url('sdm/trans_status_shift_absensi/loadShiftByPeriod') ?>',
                                type: 'post',
                                dataType: 'json',
                                data: {
                                        msuKode: $satker.val(),
                                        tglAwal: tglAwal,
                                        tglAkhir: tglAkhir
                                },
                                beforeSend: function () {
                                        $('#spinnerSelectShiftAwal').show();
                                        $('#spinnerSelectShiftAkhir').show();
                                },
                                success: function (response) {

                                        $("#selectShiftAwal").empty();
                                        $("#selectShiftAwal").html(optionsShift(response.dataDropdownShift));
                                        $("#selectShiftAkhir").empty();
                                        $("#selectShiftAkhir").html(optionsShift(response.dataDropdownShift));
                                },
                                error: function () {
                                        bootbox.alert('Terjadi kesalahan saat menghubungi server. Data shift gagal dimuat!');
                                },
                                complete: function () {
                                        $('#spinnerSelectShiftAwal').hide();
                                        $('#spinnerSelectShiftAkhir').hide();
                                }
                        });
                }

                function optionsShift(optionsData) {
                        html = '';
                        $.each(optionsData, function (i, v) {
                                html += '<option value="' + v.shiftKode + '">' + v.shiftText + '</option>';
                        });
                        return html;
                }

                initDaftarPegawaiShiftLama();
                /*
                 * hot daftar pegawai shift lama
                 */
                function initDaftarPegawaiShiftLama() {
                        $hotContentDaftarPegawaiShiftLama.handsontable({
                                data: [],
                                readOnly: true,
                                startRows: 1,
                                minRows: 1,
                                height: 450,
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
                                        NAMA_PEGAWAI: null
                                },
                                //colWidths: [5, 15, 8, 8],
                                colHeaders: [
                                        '<b>NAMA PEGAWAI</b>'
                                ],
                                columns: [
                                        {
                                                data: 'NAMA_PEGAWAI',
                                                type: 'text',
                                                readOnly: true
                                        }
                                ],
                                cells: function (row, col, prop) {
                                        this.renderer = hotRenderDaftarPegawaiShiftLama
                                },
                                beforeKeyDown: function (event) {
                                        //beforeKeyDown(event);
                                },
                                afterChange: function (chg, src) {
                                        //afterChange(chg, src);
                                },
                                onSelection: function (chg, src) {
                                        //onSelect(chg, src);
                                }
                        });
                        //            $htContent.handsontable({readOnly: true});
                        $hotInstanceDaftarPegawaiShiftLama = $hotContentDaftarPegawaiShiftLama.handsontable('getInstance');
                }

                function hotRenderDaftarPegawaiShiftLama(instance, td, row, col, prop, value, cellProperties) {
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

                $('#btnPreview').on('click', function () {

                        $.ajax({
                                url: '<?php echo site_url('sdm/batch_shift_pegawai/loadDataShiftPreview'); ?>',
                                type: 'post',
                                dataType: 'json',
                                data: $('#frmBatchShiftPegawai').serializeObject(),
                                beforeSend: function () {
                                        showLoadingNotification("Sedang meminta data dari server..");
                                },
                                success: function (response) {
                                        $hotInstanceDaftarPegawaiShiftLama.loadData(response.data);
                                        if (!response.status) {
                                                bootbox.alert(response.msg);
                                        }
                                },
                                error: function () {
                                        bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, harap hubungi adminstrator.");
                                },
                                complete: function () {
                                        hideLoadingNotification();
                                }

                        });
                });
                $('#btnConfirm').on('click', function () {

                        $.ajax({
                                url: '<?php echo site_url('sdm/batch_shift_pegawai/doBatchShiftPegawai'); ?>',
                                type: 'post',
                                dataType: 'json',
                                data: $('#frmBatchShiftPegawai').serializeObject(),
                                beforeSend: function () {
                                        showLoadingNotification("Sedang meminta data dari server..");
                                },
                                success: function (response) {
                                        $hotInstanceDaftarPegawaiShiftLama.loadData(response.data);
                                        if (!response.status) {
                                                bootbox.alert(response.msg);
                                        }
                                },
                                error: function () {
                                        bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, harap hubungi adminstrator.");
                                },
                                complete: function () {
                                        hideLoadingNotification();
                                }

                        });
                });

                $('#inputKeteranganBatchShiftPegawai').on('focus', function () {
                        var $this = $(this)
                                        , elm = '<div id="placeHolderKeteranganUbah" class="toggle-place-holder"><h5 id="placeHolderText" class="place-holder-text"></h5></div>',
                                        placeHolderText = $this.attr('placeholder');
                        ;

                        $this.after(elm);

                        $('#placeHolderText').text(placeHolderText);
                        $this.removeAttr('placeholder');
                });

                $('#inputKeteranganBatchShiftPegawai').on('blur', function () {
                        var $this = $(this),
                                        placeHolderText = $('#placeHolderKeteranganUbah').text()
                                        ;


                        $('#placeHolderKeteranganUbah').remove();
                        $this.attr('placeholder', placeHolderText);

                });


        }); // end of document ready
</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<?php $this->load->view('sdm/view_general'); ?>