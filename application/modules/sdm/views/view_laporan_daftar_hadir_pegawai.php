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
        dl {
                margin-top: 0px;
                width:100%;
        }
        dt {
                float:left;
                width:10%; 
                margin: 2px;
                font-weight: normal;
        }
        dd {
                float:left;
                width:80%;
                margin: 2px;
        }
</style>

<form id="frmPreviewLaporan">
        <div class="btn-group">
        </div>

        <span class="blinker right">SDM - LAPORAN DAFTAR HADIR PEGAWAI/KARYAWAN</span>
        <div class="row-fluid well">
                <table>
                        <tr>
                                <td style="width: 55px;">Unit Kerja</td>
                                <td>
                                        <?php showDropdownSatkerByUserPrivilege('name="satker[]" id="satker" style="width: 350px;" multiple'); ?>
                                </td>
                                <td style="padding-left: 10px; padding-right: 5px">Tgl.</td>
                                <td colspan="2">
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
                                <td style="padding-left: 10px; padding-right: 5px">Nama Pegawai</td>
                                <td>
                                        <select id="selectPegawai" name="pegawai" style="width: 150px;">
                                        </select>
                                        <span id="selectPegawaiSpinner" class="small-spinner" style="display: none;"></span>
                                </td>								
                                <td style="padding-left: 2px; padding-right: 5px">
                                        <button type="button" id="btnPreview" class="btn btn-primary"><i class="icon-file icon-white"></i>Preview</button>
                                </td>
                                <td style="padding-left: 2px;">
                                        <div class="btn-group">
                                                <button type="button" id="btnCetakLaser" class="btn btn-danger"><i class="icon-print icon-white"></i>Cetak PDF</button>
                                                <button type="button" id="btnCetak" class="btn btn-primary"><i class="icon-print icon-white"></i>Cetak LX</button>
                                        </div>
                                </td>
                        </tr>
                        <tr>
                                <td colspan="2"></td>
                                <td class="right">
                                        <input type="checkbox" id="cbStatusOnCall" name="tipeOnCall">
                                </td>
                                <td colspan="5">
                                        <label id="labelTipeOnCall" for="cbStatusOnCall" style="background: #C0F0C0">Tampilkan hanya <i>On Call</i> saja</label>
                                </td>
                        </tr>
                </table> 
        </div>
        <div class="row-fluid well" style="margin-bottom: 20px;">
                <div class="span12" style="margin-left: 0px; margin-bottom: 12px;">
                        <div id="htContent"></div>
                </div>
                <div class="row-fluid">
                        <h5><b>RESUME</b></h5>
                        <dl class="infoBoard">
                                <dt>Total Lebih Kerja</dt>
                                <dd>:&nbsp;<b><span id="totalLebihKerja"></span></b></dd>
                                <dt>Total Datang Terlambat</dt>
                                <dd>:&nbsp;<b><span id="totalTerlambat"></span></b></dd>
                                <dt>Jam Kerja per Hari</dt>
                                <dd>:&nbsp;<b><span id="jamKerjaPerHari"></span></b></dd>
                                <dt>Total Pulang Cepat</dt>
                                <dd>:&nbsp;<b><span id="totalPulangCepat"></span></b></dd>
                                <dt>Konversi Alpa</dt>
                                <dd>:&nbsp;<b><span id="nilaiAlpa"></span>&nbsp;(1 hari = 450 menit)</b></dd>
                        </dl>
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

<script type="text/javascript">
        $(document).ready(function () {
                /***************************************************************************
                 * GLOBAL VAR
                 ***************************************************************************/
                var $htContent = $('#htContent'),
                                $htInstance = $htContent.handsontable('getInstance'),
                                $selectUnitKerja = $('#satker'),
                                $selectPegawai = $('#selectPegawai'),
                                $inputTanggalAwal = $('#inputTanggalAwal'),
                                $inputTanggalAkhir = $('#inputTanggalAkhir'),
                                colHeaders = '<?php echo $colHeaders ?>',
                                dataDaftarHadir = [],
                                setDefaultSatkerOpt = '<?php echo $setDefaultSatkerOpt; ?>',
                                tmpSelectedPegawai = null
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
                $("#htContent thead").html(colHeaders);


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
                                html += '<option value="' + v.pegawaiKode + '">' + v.pegawaiText + '</option>';
                        });

                        return html;
                }
                
                function getPegawaiByUnit() {
                        var idUnit = $selectUnitKerja.val();
                        if (idUnit != '') {
                                $.ajax({
                                        url: "<?php echo site_url('sdm/trans_status_shift_absensi/getPegawaiByUnit'); ?>",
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
                }

//                $selectUnitKerja.change(function (event) {
//                    getPegawaiByUnit();
//                });
				
                $(document).on('changeDate', '#dateTanggalAwal, #dateTanggalAkhir', function() {
                        getPegawaiByUnit();
                });

                $(document).on('click', '#btnPreview', function () {
                        showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
                        $('#infoBoard').find('span').each(function(i, val) {
                                $(val).text('');
                        });

                        $.ajax({
                                url: "<?php echo site_url('sdm/laporan_daftar_hadir_pegawai/previewLaporan'); ?>",
                                type: 'post',
                                dataType: 'json',
                                data: {
                                        kodePegawai: $selectPegawai.val(),
                                        tglAwal: $inputTanggalAwal.val(),
                                        tglAkhir: $inputTanggalAkhir.val(),
                                        unitText: $('#satker option:selected').text(),
                                        statusOnCall: $('#cbStatusOnCall').is(':checked')
                                },
                                success: function (response) {
                                        //console.log(response);
                                        $htInstance.selectCell(0, 0);
                                        $htInstance.loadData(response.data);
                                        
                                        let resume = response.resume;
                                        $('#totalLebihKerja').text(resume.JML_LEBIH_KERJA);
                                        $('#totalTerlambat').text(resume.JML_TERLAMBAT);
                                        $('#jamKerjaPerHari').text(resume.JAM_KERJA_PER_HARI);
                                        $('#totalPulangCepat').text(resume.JML_PULANG_CEPAT);
                                        $('#nilaiAlpa').text(resume.ALPA_TEXT);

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
                                                url: '<?php echo site_url('sdm/laporan_daftar_hadir_pegawai/printLaporan') ?>',
                                                type: 'post',
                                                dataType: 'json',
                                                data: {
                                                        kodePegawai: $selectPegawai.val(),
                                                        tglAwal: $inputTanggalAwal.val(),
                                                        tglAkhir: $inputTanggalAkhir.val(),
                                                        unitKode: $('#satker option:selected').val(),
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
                        var kodePegawai = $selectPegawai.val();
                        var tglAwal = $inputTanggalAwal.val();
                        var tglAkhir = $inputTanggalAkhir.val();
                        var msuKode = $('#satker').val();
                        var statusOnCall = $('#cbStatusOnCall').is(':checked');


                        var sinkron = false,
                                        notifMsg = '';

                        $.ajax({
                                url: "<?php echo site_url('sdm/laporan_daftar_hadir_pegawai/cekVerifSinkron'); ?>",
                                type: 'post',
                                dataType: 'json',
                                async: false,
                                data: {
                                        msuKode: msuKode,
                                        kodePegawai: kodePegawai,
                                        tglAwal: tglAwal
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
                                var strMsuKode = '',
                                        countMsuKode = msuKode.length;
                                ;

                                $.each(msuKode,function(i, val) {
                                        strMsuKode += 'msuKode[]='+val;

                                        if(i < countMsuKode-1) {
                                                strMsuKode += '&';
                                        }
                                });                                
                                window.open('<?php echo site_url('sdm/laporan_daftar_hadir_pegawai/printLaporanPdf'); ?>?kodePegawai=' + kodePegawai + '&tglAwal=' + tglAwal + '&tglAkhir=' + tglAkhir + '&' + strMsuKode + '&statusOnCall=' + statusOnCall, "PrintWindow", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
                        } else {
                                bootbox.alert(notifMsg);
                        }
                });

                /***********************************************************************
                 * HT SECTION
                 **********************************************************************/
                function initTable() {
                        $htContent.handsontable({
                                data: dataDaftarHadir,
                                readOnly: true,
                                startRows: 1,
                                height: 650,
                                currentRowClassName: 'currentRow',
                                scrollH: 'none',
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
                                        tanggal: null,
                                        hari: null,
                                        jamKerjaMasuk: null,
                                        jamKerjaPulang: null,
                                        jamLebihMulai: null,
                                        jamLebihSelesai: null,
                                        waktuLebihKerja: null,
                                        waktuTerlambat: null,
                                        waktuPulangCepat: null,
                                        sakit: null,
                                        ijin: null,
                                        alpa: null,
                                        cuti: null,
                                        lain: null,
                                        terlambat: null,
                                        pulangCepat: null,
                                        Alasan: null
                                },
                                colWidths: [6, 5, 8, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 15],
                                // colHeaders: [
                                // '<b>NIP/NIK</b>',
                                // '<b>NAMA PEGAWAI</b>',
                                // '<b>TOTAL DINAS</b>',
                                // '<b>JAM</b>',
                                // '<b>STATUS</b>',
                                // '<b>READER</b>',
                                // '<b>AKTIF</b>',
                                // ],
                                columns: [
                                        {
                                                data: 'tanggal',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'hari',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'namaStatusAbsen',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'jamKerjaMasuk',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'jamKerjaPulang',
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
                                                data: 'waktuLebihKerja',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'waktuTerlambat',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'waktuPulangCepat',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'sakit',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'ijin',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'alpa',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'cuti',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'lain',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'terlambat',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'pulangCepat',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'alasan',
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

                $('#cbStatusOnCall').on('change', function () {
                        $thisCb = $(this);

                        if ($thisCb.is(':checked')) {
                                $('#labelTipeOnCall').css({color: '#348017', "font-weight": 'bold'});
                        } else {
                                $('#labelTipeOnCall').css({color: '#333333', "font-weight": 'normal'});
                        }

                        $('#btnPreview').trigger('click');
                });

                $selectPegawai.on('change', function () {
                    $this = $(this);

                    tmpSelectedPegawai = $this.find('option:selected').val();
                    if(!tmpSelectedPegawai) {
                        tmpSelectedPegawai = $this.find('option:first').val();
                    }

                });


        }); // end of document ready
</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<?php $this->load->view('sdm/view_general'); ?>