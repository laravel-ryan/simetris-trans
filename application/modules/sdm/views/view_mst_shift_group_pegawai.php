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
        .input-date {
                width: 59px;
        }
        .date span.add-on {
                margin-top: 0px;
        }
        .select2-container .select2-choice abbr {
                top: 4px;
        }        
</style>

<div class="btn-group">
<!--        <button class="btn btn-primary" type="button" id="btnTambah"><i class="icon-plus"></i> Tambah Baru</button>
        <button class="btn btn-warning" type="button" id="btnUbah"><i class="icon-edit"></i> Ubah</button>
        <button class="btn btn-danger" type="button" id="btnHapus"><i class="icon-trash"></i> Hapus</button>
        <button class="btn btn-success" type="submit" id="btnSimpan"><i class="icon-envelope"></i> Simpan</button>
        <button class="btn btn-info" type="button" id="btnCari" data-toggle="modal" data-target="#modalCari"><i class="icon-list"></i> Cari</button>
        <button class="btn btn-inverse" type="button" id="btnCetak"><i class="icon-white icon-print"></i> Cetak</button>-->
</div>

<span class="blinker right">SDM - MASTER SHIFT GROUP PEGAWAI</span>
<div class="row-fluid well">
        <form id="frmFilter" class="form-inline"onsubmit="return false;">
                <table>
                        <tr>
                                <td style="width: 110px;"><label class="checkbox inline"><input type="radio" id="radSelectSatker" class="radSelectFilter" name="radSelectFilter" checked> Unit/Satuan Kerja</label></td>
                                <td>
                                        <?php showDropdownSatkerByUserPrivilege('name="satker" id="satker" style="width: 350px;"', TRUE); ?>
                                </td>
                                <td colspan="4"></td>
                                <td style="text-align: right;">
                                </td>
                        </tr>
                        <tr>
                                <td><label class="checkbox inline"><input type="radio" id="radSelectShift" class="radSelectFilter" name="radSelectFilter"> Shift</label></td>
                                <td>
                                        <input type="hidden" id="selectShift" name="selectShift">
                                </td>
                                <td colspan="4"></td>
                                <td style="text-align: right;">
                                        <button type="button" id="submitFilter" class="btn btn-primary">Tampilkan</button>
                                </td>
                        </tr>
                </table> 
        </form>
</div>
<div class="row-fluid well">
        <div class="span4">
                <fieldset>
                        <legend>Master Jenis Shift</legend>
                        <div class="btn-group span12" style="margin: -8px 0px -10px 0px;">
                                <button type="button" id="btnTambahJenisShift" class="btn btn-primary" disabled>Tambah</button>
                                <button type="button" id="btnSimpanJenisShift" class="btn btn-success" disabled>Simpan</button>
                        </div>
                        <div class="span12" style="margin-left: 0px;">
                                <div id="htContent"></div>
                        </div>
                </fieldset>
        </div>
        <div class="span8">
                <fieldset id="fsetShift" style="margin-bottom: 12px; display: none;">
                        <legend>Master Shift</legend>
                        <div class="row-fluid">
                                <div class="span5" style="min-height: 0px;">
                                        <div id="btnGroupShift" class="btn-group" >
                                                <button type="button" id="btnTambahShift" class="btn btn-primary">Tambah</button>
                                                <button type="button" id="btnSimpanShift" class="btn btn-success">Simpan</button>
                                        </div>
                                </div>
                                <div class="span7" style="min-height: 0px; text-align: right;">
                                        <form id="frmFilterShift" class="form-horizontal" style="margin-bottom: 0px;">
                                                <div class="control-group">
                                                        <label class="control-label" for="inputTanggalAwalShift" style="width: 190px;">Tanggal</label>
                                                        <div class="controls">
                                                                <div id="dateTanggalAwalShift" class="input-append date">
                                                                        <input class="input-date date-masked" value="" data-autoclose="false" data-format="dd-mm-yyyy" type="text" name="tanggalAwal" id="inputTanggalAwalShift" data-placement="bottom" readonly>
                                                                        <span class="add-on">
                                                                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                                                        </span>
                                                                </div>&nbsp;s/d&nbsp;
                                                                <div id="dateTanggalAkhirShift" class="input-append date">
                                                                        <input class="input-date date-masked" value="" data-autoclose="false" data-format="dd-mm-yyyy" type="text" name="tanggalAkhir" id="inputTanggalAkhirShift" data-placement="bottom" readonly>
                                                                        <span class="add-on">
                                                                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                                                        </span>
                                                                </div>
                                                                <button type="button" id="btnSubmitFilterShift" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Cari</button>
                                                        </div>
                                                </div>
                                        </form>
                                </div>
                        </div>
                        <div>
                                <div id="htContentShift"></div>
                        </div>
                </fieldset>
                <div id="fsetShiftDay" class="row-fluid" style="display: none;">
                        <legend>Master Shift Day</legend>
                        <div id="btnGroupShiftDay" class="btn-group" style="margin: -14px 0px -4px 0px; z-index: 1;">
                                <button type="button" id="btnTambahShiftDay" class="btn btn-primary">Tambah</button>
                                <button type="button" id="btnSimpanShiftDay" class="btn btn-success">Simpan</button>
                        </div>
                        <div>
                                <div id="htContentShiftDay"></div>
                        </div>
                </div>
        </div>
</div>

<script type="text/javascript">
        $(document).ready(function () {
                /***************************************************************************
                 * GLOBAL VAR
                 ***************************************************************************/
                var $htContent = $('#htContent'),
                                $htContentShift = $('#htContentShift'),
                                $htContentShiftDay = $('#htContentShiftDay'),
                                $htInstanceShiftDay = $htContentShiftDay.handsontable('getInstance'),
                                $htInstanceShift = $htContentShift.handsontable('getInstance'),
                                $selectUnitKerja = $('#satker'),
                                currentFilterCode = '',
                                dataJenisShift = [],
                                dataShift = [],
                                dataShiftDay = [],
                                dataStatusWaktu = [
                                        {STATUSWAKTUKODE: 1, STATUSWAKTUTEXT: "Pagi"},
                                        {STATUSWAKTUKODE: 2, STATUSWAKTUTEXT: "Siang"},
                                        {STATUSWAKTUKODE: 3, STATUSWAKTUTEXT: "Malam"},
                                        {STATUSWAKTUKODE: 4, STATUSWAKTUTEXT: "Subuh"},
                                        {STATUSWAKTUKODE: 5, STATUSWAKTUTEXT: "Shift 24 Jam"},
                                ],
                                dataStatusWaktuText = dataStatusWaktu.map(item => item.STATUSWAKTUTEXT);
                                dataTipeShift = [
                                        {TIPESHIFTKODE: 0, TIPESHIFTTEXT: "Libur"},
                                        {TIPESHIFTKODE: 1, TIPESHIFTTEXT: "Normal"},
                                        {TIPESHIFTKODE: 2, TIPESHIFTTEXT: "Overtime"},
                                ],
                                dropdownNamaHari = $.parseJSON('<?php echo $dropdownNamaHari ?>'),
                                dataHari = $.parseJSON('<?php echo $dataHari ?>'),
                                currentIdJenisShift = '',
                                currentIdShift = ''
                                ;


                var date_validator_regexp = /^\d{2}\/\d{2}\/\d{4}$/,
                                time_validator_regexp = /^\d{2}\:\d{2}$/
                                ;
                $selectUnitKerja.find('option:first').text('');
                $('#satker').select2({
                        placeholder: "--Pilih Satker--",
                        allowClear: true
                });
                initTable();
                

                $('.date-masked').val(getServerDate());
                $('.date').datetimepicker({
                        format: 'dd-MM-yyyy',
                        pickTime: false,
                        autoclose: true
                });

                $('#selectShift').select2({
                        placeholder: "--Tampilkan Semua--",
                        minimumInputLength: 2,
                        allowClear: true,
                        width: '350px',
                        ajax: {
                                url: "<?php echo site_url('sdm/mst_shift_group_pegawai/loadListShift'); ?>",
                                dataType: 'json',
                                quietMillis: 250,
                                data: function (term, page) { // page is the one-based page number tracked by Select2
                                        return {
                                                namaShift: term, //search term
                                        };
                                },
                                results: function (data, page) {
                                        return {results: data.data};
                                }
                        },
                });

                $('#selectShift').select2("enable", false);

                $(document).on('change', '.radSelectFilter', function() {
                        let $this = $(this);
                        if($this.is(':checked')) {
                                if($this.prop('id') == 'radSelectSatker') {
                                        $('#satker').select2('enable', true);
                                        $('#selectShift').select2('enable', false);
                                        $('#selectShift').select2('val', '');

                                } else if($this.prop('id') == 'radSelectShift') {
                                        $('#satker').select2('enable', false);
                                        $('#selectShift').select2('enable', true);
                                        $('#satker').select2('val', '');

                                }
                        }
                });

                $(document).on('click', '#submitFilter', function () {
                        currentFilterCode = $selectUnitKerja.val();
                        $.ajax({
                                url: "<?php echo site_url('sdm/mst_shift_group_pegawai/loadDataJenisShift'); ?>",
                                type: 'post',
                                dataType: 'json',
                                data: $('#frmFilter').serializeObject(),
                                success: function (response) {
                                        $htInstance.destroy();
                                        // if ($htInstanceShift != undefined) {
                                        //         $htInstanceShift.destroy();
                                        //         $("#fsetShift").hide();
                                        // }
                                        if ($htInstanceShiftDay != undefined) {
                                                $htInstanceShiftDay.destroy();
                                                $("#fsetShiftDay").hide();
                                        }
                                        dataJenisShift = response.dataJenisShift;
                                        initTable();

                                        if(typeof response.dataShift !== 'undefined' && response.dataShift.length) {
                                                $("#fsetShift").show();
                                                $htInstanceShift.loadData(response.dataShift);

                                                currentIdJenisShift = response.dataShift[0].KODE_JENIS_SHIFT;

                                        }
                                },
                                error: function (jqXHR) {
                                        console.log('statusText: ' + jqXHR.statusText);
                                }
                        });

                        $('#btnTambahJenisShift').prop('disabled', false);
                        $('#btnSimpanJenisShift').prop('disabled', false);
                });

                /***********************************************************************
                 * MASTER JENIS SHIFT SECTION
                 **********************************************************************/
                function initTable() {
                        $htContent.handsontable({
                                data: dataJenisShift,
                                startRows: 1,
                                height: 465,
                                currentRowClassName: 'currentRow',
                                scrollH: 'auto',
                                scrollV: 'auto',
                                stretchH: 'all',
                                //rowHeaders : true,
                                multiSelect: false,
                                fillHandle: false,
                                removeRowPlugin: true,
                                enterMoves: {row: 0, col: 1},
                                enterBeginsEditing: false,
                                dataSchema: {
                                        ID: null,
                                        NAMA: null,
                                        MSUKODE: currentFilterCode,
                                        ISAKTIF: '0',
                                        AKSI: '',
                                        DELETEDROW: false,
                                        NEWROW: false
                                },
                                colWidths: [5, 15, 8, 8],
                                colHeaders: [
                                        '<b>KODE</b>',
                                        '<b>NAMA JENIS SHIFT</b>',
                                        '<b>AKTIF</b>',
                                        '<b>HAPUS</b>'
                                ],
                                columns: [
                                        {
                                                data: 'ID',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'NAMA',
                                                type: 'text'
                                        },
                                        {
                                                data: 'ISAKTIF',
                                                type: 'checkbox',
                                                checkedTemplate: '1',
                                                uncheckedTemplate: '0',
                                                align: 'center'
                                        },
                                        {
                                                data: 'AKSI',
                                                type: 'text',
                                                align: 'center'

                                        }
                                ],
                                cells: function (row, col, prop) {
                                        this.renderer = tabelRender
                                },
                                beforeKeyDown: function (event) {
                                        //beforeKeyDown(event);
                                },
                                afterChange: function (chg, src) {
                                        //afterChange(chg, src);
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


                        // shift list table 
                        $htContentShift.handsontable({
                                data: [],
                                startRows: 1,
                                height: 220,
                                currentRowClassName: 'currentRow',
                                scrollH: 'auto',
                                scrollV: 'auto',
                                stretchH: 'all',
                                //rowHeaders : true,
                                multiSelect: false,
                                fillHandle: false,
                                removeRowPlugin: true,
                                enterMoves: {row: 0, col: 1},
                                enterBeginsEditing: false,
                                dataSchema: {
                                        ID: null,
                                        NAMA: null,
                                        TGLAWAL: null,
                                        TGLAKHIR: null,
                                        STATUSWAKTUKODE: null,
                                        STATUSWAKTUTEXT: null,
                                        STATUSLIBURNASIONAL: '0',
                                        STATUSCUTIBERSAMA: '0',
                                        STATUS_RAMADHAN: '0',
                                        ISAKTIF: '0',
                                        AKSI: '',
                                        DELETEDROW: false,
                                        NEWROW: false
                                },
                                //colWidths: [5, 15, 8, 8, 5, 4],
                                colHeaders: [
                                        '<b>KODE</b>',
                                        '<b>NAMA SHIFT</b>',
                                        '<b>TGL AWAL</b>',
                                        '<b>TGL AKHIR</b>',
                                        '<b>STATUS WAKTU</b>',
                                        '<b>TERPENGARUH LIBUR NAS.</b>',
                                        '<b>TERPENGARUH CUTI BERSAMA</b>',
                                        '<b>SHIFT RAMADHAN</b>',
                                        '<b>JML JAM KERJA<br>PER HARI (JAM)</b>',
                                        '<b>JML ISTIRAHAT<br>(MENIT)</b>',
                                        '<b>JML ISTIRAHAT JUMAT<br>(MENIT)</b>',
                                        '<b>AKTIF</b>',
                                        '<b>HAPUS</b>'
                                ],
                                columns: [
                                        {
                                                data: 'ID',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'NAMA',
                                                type: 'text'
                                        },
                                        {
                                                data: 'TGLAWAL',
                                                type: 'date',
                                                dateFormat: 'dd/mm/yy',
                                                validator: date_validator_regexp,
                                                allowInvalid: false
                                        },
                                        {
                                                data: 'TGLAKHIR',
                                                type: 'date',
                                                dateFormat: 'dd/mm/yy',
                                                validator: date_validator_regexp,
                                                allowInvalid: false
                                        },
                                        {
                                                data: 'STATUSWAKTUTEXT',
                                                type: 'autocomplete',
                                                source: dataStatusWaktuText
                                        },
                                        {
                                                data: 'STATUSLIBURNASIONAL',
                                                type: 'checkbox',
                                                checkedTemplate: '1',
                                                uncheckedTemplate: '0',
                                                align: 'center'
                                        },
                                        {
                                                data: 'STATUSCUTIBERSAMA',
                                                type: 'checkbox',
                                                checkedTemplate: '1',
                                                uncheckedTemplate: '0',
                                                align: 'center'
                                        },
                                        {
                                                data: 'STATUS_RAMADHAN',
                                                type: 'checkbox',
                                                checkedTemplate: '1',
                                                uncheckedTemplate: '0',
                                                align: 'center'
                                        },
                                        {
                                                data: 'JML_JAM_KERJA_PERHARI',
                                                type: 'text'
                                        },
                                        {
                                                data: 'JML_JAM_ISTIRAHAT',
                                                type: 'text'
                                        },
                                        {
                                                data: 'JML_JAM_ISTIRAHAT_JUMAT',
                                                type: 'text'
                                        },
                                        {
                                                data: 'ISAKTIF',
                                                type: 'checkbox',
                                                checkedTemplate: '1',
                                                uncheckedTemplate: '0',
                                                align: 'center'
                                        },
                                        {
                                                data: 'AKSI',
                                                type: 'text',
                                                align: 'center'

                                        }
                                ],
                                cells: function (row, col, prop) {
                                        this.renderer = tabelRenderShift
                                },
                                beforeKeyDown: function (event) {
                                        //beforeKeyDownShift(event);
                                },
                                afterChange: function (chg, src) {
                                        afterChangeShift(chg, src);
                                },
                                onSelection: function (chg, src) {
                                        //                tabelTindakanOnSelec(chg, src);
                                },
                                afterLoadData: function (row, col, prop, cellProperties) {
                                        //tabelTindakanAffterLoadData(row, col, prop, cellProperties);
                                }
                        });
                        //            $htContent.handsontable({readOnly: true});
                        $htInstanceShift = $htContentShift.handsontable('getInstance');

                        //            $('#btnSimpanJenisShift').prop('disabled', true);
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

                        var statusAktif = instance.getDataAtRowProp(row, 'ISAKTIF');
                        if (statusAktif == '0') {
                                td.style.backgroundColor = '#F59696';
                        }

                        $(td).on('click', function (e) {
                                if (prop !== 'AKSI') {
                                        selectedCell = $htInstance.getSelected();
                                        if (selectedCell != undefined) {
                                                isNewRow = $htInstance.getDataAtRowProp(selectedCell[0], 'NEWROW');
                                                if (!isNewRow) {
                                                        currentIdJenisShift = $htInstance.getDataAtRowProp(selectedCell[0], 'ID');

                                                        if ($htInstanceShiftDay != undefined) {
                                                                $htInstanceShiftDay.destroy();
                                                                $("#fsetShiftDay").hide();
                                                        }
                                                        initTableShift(currentIdJenisShift);
                                                        e.stopImmediatePropagation();
                                                }
                                        }
                                }
                        });

                        if (prop == 'AKSI') {
                                var $icon = $('<i></i>');
                                $icon.addClass("icon-white icon-trash");
                                $(td).empty().append($icon);
                                $(td).css('cursor', 'pointer');
                                $(td).addClass('btn-danger');
                                $(td).css({
                                        textAlign: 'center'
                                });

                                if (cellProperties.readOnly == false) {
                                        $(td).on('click', function (event) {
                                                var terSelect = $htContent.handsontable('getSelected');
                                                $htContent.handsontable('deselectCell');
                                                if (terSelect && cellProperties.readOnly == false) {
                                                        bootbox.confirm("Yakin akan menghapus?", function (option) {
                                                                if (option == true) {

                                                                        var selectedKodeJenisShift = $htInstance.getDataAtRowProp(terSelect[0], 'ID');

                                                                        if (selectedKodeJenisShift) {
                                                                                $.ajax({
                                                                                        url: '<?php echo site_url('sdm/mst_shift_group_pegawai/deleteRowJenisShift') ?>',
                                                                                        type: 'post',
                                                                                        dataType: 'json',
                                                                                        data: {
                                                                                                kodeJenisShift: selectedKodeJenisShift
                                                                                        },
                                                                                        beforeSend: function() {
                                                                                                showLoadingNotification("Sedang memproses penghapusan data..");
                                                                                        },
                                                                                        success: function(response) {

                                                                                                bootbox.alert(response.msg);

                                                                                                if(response.status) {
                                                                                                        $htInstance.alter('remove_row', terSelect[0]);
                                                                                                } else {
                                                                                                        $('.bootbox div.modal-body').before('<div class="modal-header btn-danger manual-header blinkHeader"><h4 class="">Hapus data master tidak diizinkan</h4></div>');
                                                                                                }

                                                                                        },
                                                                                        error: function() {

                                                                                        },
                                                                                        complete: function() {
                                                                                                hideLoadingNotification();
                                                                                        }
                                                                                });
                                                                        } else {

                                                                                $htInstance.alter('remove_row', terSelect[0]);
                                                                        }
                                                                }
                                                        });
                                                }
                                                event.stopImmediatePropagation();
                                        });
                                }
                        }
                        ;
                        currentRow = row
                        isDeleted = instance.getDataAtRowProp(currentRow, 'DELETEDROW')
                        if (isDeleted) {
                                $(td).addClass('deletedRow');
                                cellProperties.readOnly = true;
                        }
                }

                //        function beforeKeyDown(event) {
                //				
                //            var sel = $htInstance.getSelected();
                //            if (event.ctrlKey && event.keyCode==13){
                //                $htInstance.alter('insert_row');
                //                $htContent.handsontable({readOnly: false});
                //
                //                $htInstance.selectCell(sel[0]+1,sel[1]-1);
                //                return false;
                //            }
                //        }

                /***********************************************************************
                 * MASTER SHIFT SECTION 
                 **********************************************************************/
                function initTableShift(currentIdJenisShift) {
                        $.ajax({
                                url: "<?php echo site_url('sdm/mst_shift_group_pegawai/loadDataShiftByIdJenis'); ?>",
                                type: 'post',
                                dataType: 'json',
                                data: {currentIdJenisShift: currentIdJenisShift},
                                success: function (response) {
                                        $("#fsetShift").show();
                                        dataShift = response;

                                        $htInstanceShift.loadData(dataShift);
                                },
                                error: function (jqXHR) {
                                        console.log('status: ' + jqXHR.statusText);
                                }
                        });

                }

                // RENDER HANDS ON TABLE
                function tabelRenderShift(instance, td, row, col, prop, value, cellProperties) {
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

                        var statusAktif = instance.getDataAtRowProp(row, 'ISAKTIF');
                        if (statusAktif == '0') {
                                td.style.backgroundColor = '#F59696';
                        }

                        $(td).on('click', function (e) {
                                if (prop !== 'AKSI') {
                                        selectedCell = $htInstanceShift.getSelected();
                                        if (selectedCell != undefined) {
                                                isNewRow = $htInstanceShift.getDataAtRowProp(selectedCell[0], 'NEWROW');
                                                if (!isNewRow) {
                                                        currentIdShift = $htInstanceShift.getDataAtRowProp(selectedCell[0], 'ID');

                                                        initTableShiftDay(currentIdShift);
                                                }
                                        }
                                }
                                e.stopImmediatePropagation();
                        });

                        if (prop == 'AKSI') {
                                var $icon = $('<i></i>');
                                $icon.addClass("icon-white icon-trash");
                                $(td).empty().append($icon);
                                $(td).css('cursor', 'pointer');
                                $(td).addClass('btn-danger');
                                $(td).css({
                                        textAlign: 'center'
                                });

                                if (cellProperties.readOnly == false) {
                                        $(td).on('click', function (event) {
                                                var terSelect = $htContentShift.handsontable('getSelected');
                                                $htContentShift.handsontable('deselectCell');
                                                if (terSelect && cellProperties.readOnly == false) {
                                                        bootbox.confirm("Yakin akan menghapus?", function (option) {
                                                                if (option == true) {
                                                                        var selectedKodeShift = $htInstanceShift.getDataAtRowProp(terSelect[0], 'ID');

                                                                        if (selectedKodeShift) {
                                                                                $.ajax({
                                                                                        url: '<?php echo site_url('sdm/mst_shift_group_pegawai/deleteRowShift') ?>',
                                                                                        type: 'post',
                                                                                        dataType: 'json',
                                                                                        data: {
                                                                                                kodeShift: selectedKodeShift
                                                                                        },
                                                                                        beforeSend: function() {
                                                                                                showLoadingNotification("Sedang memproses penghapusan data..");
                                                                                        },
                                                                                        success: function(response) {

                                                                                                bootbox.alert(response.msg);

                                                                                                if(response.status) {
                                                                                                        $htInstanceShift.alter('remove_row', terSelect[0]);
                                                                                                } else {
                                                                                                        $('.bootbox div.modal-body').before('<div class="modal-header btn-danger manual-header blinkHeader"><h4 class="">Hapus data master tidak diizinkan</h4></div>');
                                                                                                }

                                                                                        },
                                                                                        error: function() {

                                                                                        },
                                                                                        complete: function() {
                                                                                                hideLoadingNotification();
                                                                                        }
                                                                                });
                                                                        } else {

                                                                                $htInstanceShift.alter('remove_row', terSelect[0]);
                                                                        }
                                                                }
                                                        });
                                                }
                                                event.stopImmediatePropagation();

                                        });
                                }
                        }
                        ;
                        currentRow = row
                        isDeleted = instance.getDataAtRowProp(currentRow, 'DELETEDROW')
                        if (isDeleted) {
                                $(td).addClass('deletedRow');
                                cellProperties.readOnly = true;
                        }
                }

                // AFTERCHANGE EVENT ON HOT
                function afterChangeShift(chg, src) {
                        if (src === 'edit') {
                                if (chg) {
                                        if (chg[0][1] === 'STATUSWAKTUTEXT') {
                                                //chg[0][0] = baris
                                                //chg[0][1] = nama colom
                                                //chg[0][2] = value sebelum
                                                //chg[0][3] = value sekarang
                                                optionText = chg[0][3];
                                                pilihKode = '';
                                                match = false;
                                                $.each(dataStatusWaktu, function () {
                                                        if (this.STATUSWAKTUTEXT === optionText) {
                                                                match = true;
                                                                pilihKode = this.STATUSWAKTUKODE;
                                                        }
                                                });
                                                if (match === false) {
                                                        // JIKA TIDAK KETEMU KOSONGKAN TEXT
                                                        $htInstanceShift.setDataAtRowProp(chg[0][0], 'STATUSWAKTUTEXT', '', 'manual');
                                                } else {
                                                        // JIKA KETEMU SET KODE VALUE
                                                        $htInstanceShift.setDataAtRowProp(chg[0][0], 'STATUSWAKTUKODE', pilihKode);
                                                }
                                        }
                                        ;

                                        if (chg[0][1] === 'STATUS_RAMADHAN') {
                                                //chg[0][0] = baris
                                                //chg[0][1] = nama colom
                                                //chg[0][2] = value sebelum
                                                //chg[0][3] = value sekarang
                                                newVal = chg[0][3];
                                                
                                                if (newVal == '0') {
                                                        $htInstanceShift.setDataAtRowProp(chg[0][0], 'JML_JAM_KERJA_PERHARI', '8', 'manual');
                                                        $htInstanceShift.setDataAtRowProp(chg[0][0], 'JML_JAM_ISTIRAHAT', '60', 'manual');
                                                } else {
                                                        $htInstanceShift.setDataAtRowProp(chg[0][0], 'JML_JAM_KERJA_PERHARI', '7', 'manual');
                                                        $htInstanceShift.setDataAtRowProp(chg[0][0], 'JML_JAM_ISTIRAHAT', '30', 'manual');
                                                }
                                        }
                                        ;

                                        // fix bad value on checkbox delete/backspace
                                        $cellmeta = $htInstanceShift.getCellMeta(chg[0][0], $htInstanceShift.propToCol(chg[0][1]));
                                        if (typeof $cellmeta.checkedTemplate !== 'undefined') {
                                                if (chg[0][3] == '') {
                                                        $htInstanceShift.setDataAtRowProp(chg[0][0], chg[0][1], $cellmeta.uncheckedTemplate, 'manual');
                                                }
                                                ;
                                        }
                                        ;
                                }
                                ;
                        }
                        ;
                }

                /***********************************************************************
                 * MASTER SHIFT day SECTION 
                 **********************************************************************/
                function initTableShiftDay(currentIdShift) {
                        $.ajax({
                                url: "<?php echo site_url('sdm/mst_shift_group_pegawai/loadDataShiftByIdShift'); ?>",
                                type: 'post',
                                dataType: 'json',
                                data: {currentIdShift: currentIdShift},
                                success: function (response) {

                                        dataShiftDay = response;


                                        $htContentShiftDay.handsontable({
                                                data: dataShiftDay,
                                                startRows: 1,
                                                height: 190,
                                                currentRowClassName: 'currentRow',
                                                scrollH: 'auto',
                                                scrollV: 'auto',
                                                stretchH: 'all',
                                                //rowHeaders : true,
                                                multiSelect: false,
                                                fillHandle: false,
                                                removeRowPlugin: true,
                                                enterMoves: {row: 0, col: 1},
                                                enterBeginsEditing: false,
                                                dataSchema: {
                                                        ID: null,
                                                        HARIKODE: null,
                                                        HARITEXT: null,
                                                        //SHIFTKODE: null,
                                                        TIPESHIFTKODE: null,
                                                        TIPESHIFTTEXT: null,
                                                        JAMMULAI: null,
                                                        JAMSELESAI: null,
                                                        TOLERANSI: null,
                                                        AKSI: '',
                                                        DELETEDROW: false,
                                                        NEWROW: false
                                                },
                                                //                        colWidths: [5, 15, 8, 8, 5, 4],
                                                colHeaders: [
                                                        '<b>KODE</b>',
                                                        '<b>NAMA HARI</b>',
                                                        '<b>TIPE SHIFT</b>',
                                                        '<b>JAM MASUK</b>',
                                                        '<b>JAM PULANG</b>',
                                                        '<b>TOLERANSI</b>',
                                                        '<b>HAPUS</b>'
                                                ],
                                                columns: [
                                                        {
                                                                data: 'ID',
                                                                type: 'text',
                                                                readOnly: true
                                                        },
                                                        {
                                                                data: 'HARITEXT',
                                                                type: 'autocomplete',
                                                                source: dropdownNamaHari
                                                        },
                                                        {
                                                                data: 'TIPESHIFTTEXT',
                                                                type: 'autocomplete',
                                                                source: ["Libur", "Normal", "Overtime"]
                                                        },
                                                        {
                                                                data: 'JAMMULAI',
                                                                type: 'text',
                                                                validator: time_validator_regexp,
                                                                allowInvalid: false
                                                        },
                                                        {
                                                                data: 'JAMSELESAI',
                                                                type: 'text',
                                                                validator: time_validator_regexp,
                                                                allowInvalid: false
                                                        },
                                                        {
                                                                data: 'TOLERANSI',
                                                                type: 'text'
                                                        },
                                                        {
                                                                data: 'AKSI',
                                                                type: 'text',
                                                                align: 'center'

                                                        }
                                                ],
                                                cells: function (row, col, prop) {
                                                        this.renderer = tabelRenderShiftDay
                                                },
                                                beforeKeyDown: function (event) {
                                                        //beforeKeyDownShift(event);
                                                },
                                                afterChange: function (chg, src) {
                                                        afterChangeShiftDay(chg, src);
                                                },
                                                onSelection: function (chg, src) {
                                                        //                tabelTindakanOnSelec(chg, src);
                                                },
                                                afterLoadData: function (row, col, prop, cellProperties) {
                                                        //tabelTindakanAffterLoadData(row, col, prop, cellProperties);
                                                }
                                        });
                                        //            $htContent.handsontable({readOnly: true});
                                        $htInstanceShiftDay = $htContentShiftDay.handsontable('getInstance');

                                        //            $('#btnSimpanJenisShift').prop('disabled', true);
                                },
                                error: function (jqXHR) {
                                        console.log('status: ' + jqXHR.statusText);
                                }
                        });

                        $("#fsetShiftDay").show();
                }

                function tabelRenderShiftDay(instance, td, row, col, prop, value, cellProperties) {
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

                        if (prop == 'AKSI') {
                                var $icon = $('<i></i>');
                                $icon.addClass("icon-white icon-trash");
                                $(td).empty().append($icon);
                                $(td).css('cursor', 'pointer');
                                $(td).addClass('btn-danger');
                                $(td).css({
                                        textAlign: 'center'
                                });

                                if (cellProperties.readOnly == false) {
                                        $(td).on('click', function (event) {
                                                var terSelect = $htContentShiftDay.handsontable('getSelected');
                                                $htContentShiftDay.handsontable('deselectCell');
                                                if (terSelect && cellProperties.readOnly == false) {
                                                        bootbox.confirm("Yakin akan menghapus?", function (option) {
                                                                if (option == true) {
                                                                        var selectedKodeShiftDay = $htInstanceShiftDay.getDataAtRowProp(terSelect[0], 'ID');

                                                                        if (selectedKodeShiftDay) {
                                                                                $.ajax({
                                                                                        url: '<?php echo site_url('sdm/mst_shift_group_pegawai/deleteRowShiftDay') ?>',
                                                                                        type: 'post',
                                                                                        dataType: 'json',
                                                                                        data: {
                                                                                                kodeShiftDay: selectedKodeShiftDay
                                                                                        },
                                                                                        beforeSend: function() {
                                                                                                showLoadingNotification("Sedang memproses penghapusan data..");
                                                                                        },
                                                                                        success: function(response) {

                                                                                                bootbox.alert(response.msg);

                                                                                                if(response.status) {
                                                                                                        $htInstanceShiftDay.alter('remove_row', terSelect[0]);
                                                                                                } else {
                                                                                                        $('.bootbox div.modal-body').before('<div class="modal-header btn-danger manual-header blinkHeader"><h4 class="">Hapus data master tidak diizinkan</h4></div>');
                                                                                                }

                                                                                        },
                                                                                        error: function() {

                                                                                        },
                                                                                        complete: function() {
                                                                                                hideLoadingNotification();
                                                                                        }
                                                                                });
                                                                        } else {

                                                                                $htInstanceShiftDay.alter('remove_row', terSelect[0]);
                                                                        }
                                                                }
                                                        });
                                                }

                                        });
                                }
                        }
                        ;
                        currentRow = row
                        isDeleted = instance.getDataAtRowProp(currentRow, 'DELETEDROW')
                        if (isDeleted) {
                                $(td).addClass('deletedRow');
                                cellProperties.readOnly = true;
                        }
                }

                function afterChangeShiftDay(chg, src) {
                        if (src === 'edit') {
                                if (chg) {
                                        if (chg[0][1] === 'TIPESHIFTTEXT') {
                                                //chg[0][0] = baris
                                                //chg[0][1] = nama colom
                                                //chg[0][2] = value sebelum
                                                //chg[0][3] = value sekarang
                                                optionText = chg[0][3];
                                                pilihKode = '';
                                                match = false;
                                                $.each(dataTipeShift, function () {
                                                        if (this.TIPESHIFTTEXT === optionText) {
                                                                match = true;
                                                                pilihKode = this.TIPESHIFTKODE;
                                                        }
                                                });
                                                if (match === false) {
                                                        // JIKA TIDAK KETEMU KOSONGKAN TEXT
                                                        $htInstanceShiftDay.setDataAtRowProp(chg[0][0], 'TIPESHIFTTEXT', '', 'manual');
                                                } else {
                                                        // JIKA KETEMU SET KODE VALUE
                                                        $htInstanceShiftDay.setDataAtRowProp(chg[0][0], 'TIPESHIFTKODE', pilihKode);
                                                }
                                        }

                                        if (chg[0][1] === 'HARITEXT') {
                                                //chg[0][0] = baris
                                                //chg[0][1] = nama colom
                                                //chg[0][2] = value sebelum
                                                //chg[0][3] = value sekarang
                                                optionText = chg[0][3];
                                                pilihKode = '';
                                                match = false;
                                                $.each(dataHari, function () {
                                                        if (this.HARITEXT === optionText) {
                                                                match = true;
                                                                pilihKode = this.HARIKODE;
                                                        }
                                                });
                                                if (match === false) {
                                                        // JIKA TIDAK KETEMU KOSONGKAN TEXT
                                                        $htInstanceShiftDay.setDataAtRowProp(chg[0][0], 'HARITEXT', '', 'manual');
                                                } else {
                                                        // JIKA KETEMU SET KODE VALUE
                                                        $htInstanceShiftDay.setDataAtRowProp(chg[0][0], 'HARIKODE', pilihKode);
                                                }
                                        }
                                        ;

                                        // fix bad value on checkbox delete/backspace
                                        $cellmeta = $htInstanceShiftDay.getCellMeta(chg[0][0], $htInstanceShift.propToCol(chg[0][1]));
                                        if (typeof $cellmeta.checkedTemplate !== 'undefined') {
                                                if (chg[0][3] == '') {
                                                        $htInstanceShiftDay.setDataAtRowProp(chg[0][0], chg[0][1], $cellmeta.uncheckedTemplate, 'manual');
                                                }
                                                ;
                                        }
                                        ;
                                }
                                ;
                        }
                        ;
                }

                // BUTTON TAMBAH
                $(document).on('click', '#btnTambahJenisShift', function () {
                        $htContent.handsontable({readOnly: false});

                        $htInstance.alter('insert_row');

                        rows = $htInstance.countRows();

                        arrNewRow = [rows - 1, 'NEWROW', true];

                        $htInstance.setDataAtRowProp([arrNewRow]);
                        $htInstance.selectCell(rows - 1, 0);

                        $('#btnSimpan').prop('disabled', false);
                        // $htContent.handsontable('deselectCell');
                });

                $(document).on('click', '#btnTambahShift', function () {
                        $htContentShift.handsontable({readOnly: false});

                        $htInstanceShift.alter('insert_row');

                        rows = $htInstanceShift.countRows();

                        arrNewRow = [
                                [rows - 1, 'NEWROW', true],
                                [rows - 1, 'JML_JAM_KERJA_PERHARI', '8'],
                                [rows - 1, 'JML_JAM_ISTIRAHAT', '30'],
                                [rows - 1, 'JML_JAM_ISTIRAHAT_JUMAT', '60'],
                                [rows - 1, 'ISAKTIF', '1'],
                        ];

                        $htInstanceShift.setDataAtRowProp(arrNewRow);
                        $htInstanceShift.selectCell(rows - 1, 0);

                        $('#btnSimpanShift').prop('disabled', false);
                        // $htContent.handsontable('deselectCell');
                });

                $(document).on('click', '#btnTambahShiftDay', function () {
                        $htContentShiftDay.handsontable({readOnly: false});

                        $htInstanceShiftDay.alter('insert_row');

                        rows = $htInstanceShiftDay.countRows();

                        arrNewRow = [rows - 1, 'NEWROW', true];

                        $htInstanceShiftDay.setDataAtRowProp([arrNewRow]);
                        $htInstanceShiftDay.selectCell(rows - 1, 0);

                        $('#btnSimpanShift').prop('disabled', false);
                        // $htContent.handsontable('deselectCell');
                });


                // BUTTON SIMPAN
                $(document).on('click', '#btnSimpanJenisShift', function () {
                        var $this = $(this);

                        $this.prop('disabled', true);

                        $.ajax({
                                url: '<?php echo site_url('sdm/mst_shift_group_pegawai/simpanJenisShift') ?>',
                                type: 'post',
                                dataType: 'json',
                                data: {
                                        satker: currentFilterCode,
                                        dataJenisShift: $htInstance.getData()
                                },
                                success: function (response) {
                                        $htInstance.destroy();
                                        if ($htInstanceShift != undefined) {
                                                $htInstanceShift.destroy();
                                                $("#fsetShift").hide();
                                        }
                                        if ($htInstanceShiftDay != undefined) {
                                                $htInstanceShiftDay.destroy();
                                                $("#fsetShiftDay").hide();
                                        }
                                        dataJenisShift = response['dataJenisShift'];
                                        initTable();
                                        bootbox.alert('Data jenis shift berhasil disimpan');
                                },
                                error: function (jqXHR) {
                                        bootbox.alert('Data jenis shift belum disimpan. Mohon ulangi kembali.');
                                },
                                complete: function () {
                                        $this.prop('disabled', false);
                                }
                        });
                });

                $(document).on('click', '#btnSimpanShift', function () {
                        var $this = $(this);

                        $this.prop('disabled', true);

                        $.ajax({
                                url: '<?php echo site_url('sdm/mst_shift_group_pegawai/simpanShift') ?>',
                                type: 'post',
                                dataType: 'json',
                                data: {
                                        currentIdJenisShift: currentIdJenisShift,
                                        dataShift: $htInstanceShift.getData()
                                },
                                success: function (response) {
                                        if (response['status'] === '1') {
                                                if ($htInstanceShiftDay != undefined) {
                                                        $htInstanceShiftDay.destroy();
                                                        $("#fsetShiftDay").hide();
                                                }
                                                //dataJenisShift = response['dataJenisShift'];
                                                $htInstanceShift.loadData(response.dataShift);
                                        }

                                        bootbox.alert(response.msg);
                                },
                                error: function (jqXHR) {
                                        bootbox.alert('Data jenis shift belum disimpan. Mohon ulangi kembali.');
                                },
                                complete: function () {
                                        $this.prop('disabled', false);
                                }
                        });
                });

                $(document).on('click', '#btnSimpanShiftDay', function () {
                        var $this = $(this);

                        $this.prop('disabled', true);
                        $.ajax({
                                url: '<?php echo site_url('sdm/mst_shift_group_pegawai/simpanShiftDay') ?>',
                                type: 'post',
                                dataType: 'json',
                                data: {
                                        currentIdShift: currentIdShift,
                                        dataShiftDay: $htInstanceShiftDay.getData()
                                },
                                success: function (response) {
                                        if (response['status']) {
                                                $htInstanceShiftDay.destroy();
                                                //dataJenisShift = response['dataJenisShift'];
                                                initTableShiftDay(currentIdShift);
                                                // reload tbl shift
                                                initTableShift(currentIdJenisShift);
                                        }

                                        bootbox.alert(response.msg);
                                },
                                error: function (jqXHR) {
                                        bootbox.alert('Data belum disimpan. Mohon ulangi kembali.');
                                },
                                complete: function () {
                                        $this.prop('disabled', false);
                                }
                        });
                });

                $(document).on('click', '#btnSubmitFilterShift', function() {
                        let form = $('#frmFilterShift').serializeObject();
                        let data = $.extend({}, form, {currentIdJenisShift: currentIdJenisShift})
                        $.ajax({
                                url: '<?php echo site_url('sdm/mst_shift_group_pegawai/loadDataShiftByParams') ?>',
                                type: 'post',
                                dataType: 'json',
                                data: data,
                                beforeSend: function() {
                                        showLoadingNotification('Sedang memproses data. Mohon tunggu...');
                                },
                                success: function (response) {
                                        if (response.status) {
                                                $htInstanceShift.loadData(response.data);
                                                $('#fsetShiftDay').hide();
                                        } else {
                                                bootbox.alert(response.msg);
                                        }
                                },
                                error: function (jqXHR) {
                                        bootbox.alert('Terjadi kesalahan saat memproses permintaan data. Mohon muat ulang halaman dan ulangi pencarian kembali.');
                                },
                                complete: function () {
                                        hideLoadingNotification();
                                }
                        });
                });
        }); // end of document ready
</script>
<?php $this->load->view('sdm/view_general'); ?>