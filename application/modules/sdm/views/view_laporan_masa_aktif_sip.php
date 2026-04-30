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

        <span class="blinker right">SDM - LAPORAN MASA AKTIF S.I.P. DOKTER</span>
        <div class="row-fluid well">
                <table>
                        <tr>
                                <td style="width: 55px;">KSM</td>
                                <td>
                                        <?php showDropdownSmf('','style="width: 350px;"'); ?>
                                </td>
                                <td style="padding-left: 10px; padding-right: 5px">Nama Pegawai</td>
                                <td>
                                        <select id="selectPegawai" name="pegawai" style="width: 150px;">
                                        </select>
                                        <span id="selectPegawaiSpinner" class="small-spinner" style="display: none;"></span>
                                </td>
                                <td style="padding-left: 10px; padding-right: 5px; display: none;">Tgl.</td>
                                <td colspan="2" style="">
                                        <div id="dateTanggalAwal" class="input-append date">
                                                <input class="input-small" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggal" id="inputTanggalAwal" data-placement="bottom" readonly>
                                                <span class="add-on">
                                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                                </span>
                                        </div>
                                        <span style="margin: 0px 2px 0px 2px">s/d</span>
                                        <div id="dateTanggalAkhir" class="input-append date">
                                                <input class="input-small" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAkhir" id="inputTanggalAkhir" data-placement="bottom" readonly>
                                                <span class="add-on">
                                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                                </span>
                                        </div>
                                </td>
                                <td style="padding-left: 2px; padding-right: 5px">
                                        <button type="button" id="btnPreview" class="btn btn-primary"><i class="icon-file icon-white"></i>Preview</button>
                                </td>
                                <td style="padding-left: 2px;">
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

                        <div class="span12" style="margin-left: 0px;">
                                <div id="htContent"></div>
                        </div>
                </fieldset>
        </div>
</form>

<script type="text/javascript">
        $(document).ready(function () {
                /***************************************************************************
                 * GLOBAL VAR
                 ***************************************************************************/
                var $htContent = $('#htContent'),
                                $htInstance = $htContent.handsontable('getInstance'),
                                $selectSmf = $('#inputSmf'),
                                $selectPegawai = $('#selectPegawai'),
                                $inputTanggalAwal = $('#inputTanggalAwal'),
                                $inputTanggalAkhir = $('#inputTanggalAkhir')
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
                $selectSmf.find('option:first').text('--Semua SMF--');
                $selectSmf.select2();
                $selectSmf.select2("val", "");
                
                // set the dropdown 
                getDokterBySmf();

                initTable();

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

                function optionsPegawai(optionsData) {
                        // html = '<option value="">-- All --</option>';
                        html = '';
                        $.each(optionsData, function (i, v) {
                                html += '<option value="' + v.id + '">' + v.text + '</option>';
                        });

                        return html;
                }

                function getDokterBySmf() {
                        var idSmf = $selectSmf.val();

                        $.ajax({
                                url: "<?php echo site_url('sdm/laporan_masa_aktif_sip/getDokterBySmf'); ?>",
                                type: "post",
                                dataType: 'json',
                                data: {
                                        idSmf: idSmf
                                },
                                success: function (response) {
                                        $selectPegawai.empty();

                                        var allOption = '<option value="">--Semua Dokter--</option>';

                                        $selectPegawai.append(allOption);
                                        $selectPegawai.append(optionsPegawai(response));
                                },
                                error: function (jqXHR) {
                                        console.log('status: ' + jqXHR.statusText);
                                },
                                beforeSend: function() {
                                        $('#selectPegawaiSpinner').show();
                                },
                                complete: function() {
                                        $('#selectPegawaiSpinner').hide();
                                }
                        });
                }

                $selectSmf.change(function (event) {
                        getDokterBySmf();
                });

                $(document).on('click', '#btnPreview', function () {
                        showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');

                        $.ajax({
                                url: "<?php echo site_url('sdm/laporan_masa_aktif_sip/previewLaporan'); ?>",
                                type: 'post',
                                dataType: 'json',
                                data: {
                                        kodeSmf: $selectSmf.val(),
                                        kodePegawai: $selectPegawai.val(),
                                        tglAwal: $inputTanggalAwal.val(),
                                        tglAkhir: $inputTanggalAkhir.val()
                                },
                                success: function (response) {
                                        //console.log(response);
                                        $htInstance.selectCell(0, 0);
                                        $htInstance.loadData(response['data']);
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
                                        $.ajax({
                                                url: '<?php echo site_url('sdm/laporan_masa_aktif_sip/printLaporan') ?>',
                                                type: 'post',
                                                dataType: 'json',
                                                data: {
                                                        kodePegawai: $selectPegawai.val(),
                                                        tglAwal: $inputTanggalAwal.val(),
                                                        tglAkhir: $inputTanggalAkhir.val(),
                                                        unitKode: $('#inputSmf option:selected').val(),
                                                        statusOnCall: $('#cbStatusOnCall').is(':checked')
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
                        var kodeSmf = $('#inputSmf option:selected').val();
                        var kodePegawai = $selectPegawai.val();
                        var tglAwal = $inputTanggalAwal.val();
                        var tglAkhir = $inputTanggalAkhir.val();

                        window.open('<?php echo site_url('sdm/laporan_masa_aktif_sip/printLaporanPdf'); ?>?kodeSmf=' + kodeSmf + '&kodePegawai=' + kodePegawai, "PrintWindow", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
                });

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
                                dataSchema: {
                                        nip: null,
                                        nama: null,
                                        spesialis: null,
                                        smf: null,
                                        tglAwal: null,
                                        tglAkhir: null,
                                        statusAktif: null,
                                        sisaMasaAktif: null
                                },
                                //colWidths: [5, 15, 8, 8],
                                 colHeaders: [
                                 '<b><?=strtoupper(LABEL_NIP)?></b>',
                                 '<b>NAMA</b>',
                                 '<b>SPESIALIS</b>',
                                 '<b>KSM</b>',
                                 '<b>TGL. AWAL</b>',
                                 '<b>TGL. AKHIR</b>',
                                 '<b>STATUS</b>',
                                 '<b>SISA MASA AKTIF (HARI)</b>'
                                 ],
                                columns: [
                                        {
                                                data: 'nip',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'nama',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'spesialis',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'smf',
                                                type: 'text',
                                                readOnly: true
                                        },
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
                                                data: 'statusAktif',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'sisaMasaAktif',
                                                type: 'text',
                                                readOnly: true
                                        }
                                ],
                                cells: function (row, col, prop) {
                                        this.renderer = tabelRender;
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