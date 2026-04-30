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

<form id="frmMstShiftGroupPegawai">
    <div class="btn-group">
    </div>

    <span class="blinker right">SDM - TRANSFER KEHADIRAN</span>
    <div class="row-fluid well">
        <table>
            <tr>
                <td style="width: 100px;">Unit Kerja</td>
                <td>
                    <?php showDropdownSatkerByUserPrivilege(); ?>
                    <input type="hidden" id="hiddenUnitKerja" name="hiddenUnitKerja[]"> 
                </td>
                <td style="padding-left: 20px; padding-right: 5px">Nama Pegawai</td>
                <td>
                <select id="selectPegawai" name="pegawai" style="width: 200px;">
                </select>
            </td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td colspan="2">
                    <div id="dateTanggalAwal" class="input-append date">
                        <input class="input-small date-masked" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAwal" id="inputTanggalAwal" data-placement="bottom">
                        <span class="add-on">
                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                        </span>
                    </div>
                    <span style="margin: 0px 2px 0px 2px">s/d</span>
                    <div id="dateTanggalAkhir" class="input-append date">
                        <input class="input-small date-masked" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAkhir" id="inputTanggalAkhir" data-placement="bottom">
                        <span class="add-on">
                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                        </span>
                    </div>
                    <button type="button" id="btnSubmitFilter" class="btn btn-primary">Transfer</button>
                </td>
            </tr>
        </table> 
    </div>
    <div class="row-fluid well">
        <fieldset>
            <legend>Data Absensi Pegawai</legend>
            <span class="right"><b>Status:</b> <select id="selectFilterIsAktif" name="filterIsAktif" style="width: 121px">
                    <option value="1">Aktif</option>
                    <option value="0">NonAktif</option>
                    <option value="">All</option>
                </select></span>
            <div class="span12" style="margin-left: 0px;">
                <div id="htContent"></div>
            </div>
            <div class="btn-group span12" style="margin: 8px 0px -10px 0px; text-align: right;">
                <button type="button" id="btnCari" class="btn btn-info" data-toggle="modal" data-target="#mdlCariDataAbsen">Cari</button>
                <button type="button" id="btnUbah" class="btn btn-warning">Ubah</button>
                <button type="button" id="btnSimpan" class="btn btn-success" disabled>Simpan</button>
                <button type="button" id="btnBatal" class="btn btn-danger" disabled>Batal</button>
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

<div id="mdlCariDataAbsen" class="modal hide fade modal-extra-width" tabindex="-1" role="dialog" aria-labelledby="mdlCariDataAbsenLabel" aria-hidden="true" data-keyboard="false">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlCariDataAbsenLabel">Cari Data Hasil Transfer Absensi</h3>
    </div>
    <div class="modal-body">
        <table>
            <tr>
                <td style="width: 100px;">Unit Kerja</td>
                <td>
                    <?php showDropdownSatkerByUserPrivilege('id="selectSatkerCariDataAbsen" name="satkerCariDataAbsen[]" style="width: 350px;"'); ?>
                </td>
                <td style="padding-left: 20px; padding-right: 5px">Nama Pegawai</td>
                <td>
                <select id="selectPegawaiCariDataAbsen" name="pegawaiCariDataAbsen" style="width: 200px;">
                </select>
            </td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td colspan="2">
                    <div id="dateTanggalAwalMdlCariDataAbsen" class="input-append date">
                        <input class="input-small date-masked" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAwalCariDataAbsen" id="inputTanggalAwalCariDataAbsen" data-placement="bottom">
                        <span class="add-on">
                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                        </span>
                    </div>
                    <span style="margin: 0px 2px 0px 2px">s/d</span>
                    <div id="dateTanggalAkhirMdlCariDataAbsen" class="input-append date">
                        <input class="input-small date-masked" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAkhirCariDataAbsen" id="inputTanggalAkhirCariDataAbsen" data-placement="bottom">
                        <span class="add-on">
                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                        </span>
                    </div>
                </td>
            </tr>
        </table> 
    </div>
    <div class="modal-footer">
        <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Batal</button>
        <button id="btnShowCariDataAbsen" class="btn btn-success">Cari</button>
    </div>
</div> <!--END OF MODAL-->

<script type="text/javascript">
    $(document).ready(function() {
        /***************************************************************************
         * GLOBAL VAR
         ***************************************************************************/
        var $htContent = $('#htContent'),
        $htInstance = $htContent.handsontable('getInstance'),
        
        $selectUnitKerja = $('#satker'),
        $selectPegawai = $('#selectPegawai'),
        
        $hiddenUnitKerja = $('#hiddenUnitKerja'),
        $inputTanggalAwal = $('#inputTanggalAwal'),
        $inputTanggalAkhir = $('#inputTanggalAkhir'),
        $selectFilterIsAktif = $('#selectFilterIsAktif'),
        
        $selectUnitKerjaCariDataAbsen = $('#selectSatkerCariDataAbsen'),
        $selectPegawaiCariDataAbsen = $('#selectPegawaiCariDataAbsen'),
        $inputTanggalAwalCariDataAbsen = $('#inputTanggalAwalCariDataAbsen'),
        $inputTanggalAkhirCariDataAbsen = $('#inputTanggalAkhirCariDataAbsen'),
        
        dataAbsen = [],
        dataDropdownPegawai = $.parseJSON('<?php echo $dataDropdownPegawai ?>'),
        dataDropdownPegawaiByUnit = [],
        
        dataJenisAbsen = [
            {statusAbsenKode: 1,statusAbsenText : "IN"}, 
            {statusAbsenKode: 2,statusAbsenText : "OUT"}, 
        ]
        
        ;
        
        var date_validator_regexp = /^\d{2}\/\d{2}\/\d{4}$/,
        time_validator_regexp = /^\d{2}\:\d{2}$/
        ;
        
        $("#inputTanggalAwal, #inputTanggalAkhir").val(getServerDate());
        $('.date-masked').inputmask('d-m-y');
        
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
            
            
            return new Date(y,mNumber,dNumber,23,59,59);
        }
        
        // GENERATE SHIFT AND PEGAWAI BY UNIT CODE
        $.each(dataDropdownPegawai, function(i,val) {
            kodeUnit = $selectUnitKerja.val();
            genPegawaiByUnit(kodeUnit);
        });
        
        
        // INIT
        $('#satker').select2();
        initTable();
        $selectPegawai.html(optionsPegawai(dataDropdownPegawaiByUnit));
//        $selectPegawaiCariDataAbsen.html(optionsPegawai(dataDropdownPegawaiByUnit));
        
        function showLoadingNotification(msg) {
            if(msg == '' || msg == undefined) {
                msg = 'Loading...';
            }
            
            $('#loading-notif').text(msg);
            $('#loading').modal('show');
        }
        
        function hideLoadingNotification() {
            $('#loading').modal('hide');
        }
        
        function optionsPegawai(optionsData) {
            html = '<option value="">-- All --</option>';
            $.each(optionsData, function(i,v) {
                html += '<option value="'+v.pegawaiKode+'">'+v.pegawaiText+'</option>';
            });
            
            return html;
        }
        
        function genPegawaiByUnit(kodeUnit) {
            if(kodeUnit != '00') {
                dataNamaShift = new Array(); // empty GLOBAL VAR
                output = new Array();
                regex = new RegExp('^' + kodeUnit + '.*'); // LIKE VAR%
                $.each(dataDropdownPegawai, function(i,v) {
                    currentKodeUnit = v.unitKode;
                    if(currentKodeUnit.match(regex) || currentKodeUnit == '00') {
                        output.push(v);
                    }
                });
                dataDropdownPegawaiByUnit = output;
            } else {
                dataDropdownPegawaiByUnit = dataDropdownPegawai;
            }
        }
        
        $selectUnitKerja.change(function(event){
            idUnit = $selectUnitKerja.val();
            if(idUnit != '') {
                $.ajax({
                    url: "<?php echo site_url('sdm/trans_status_shift_absensi/getPegawaiByUnit'); ?>",
                    type: "post",
                    dataType: 'json',
                    data : {
                        idUnit: idUnit,
						setFilterPegawaiAktif: true
                    },
                    success: function(response) {
                        $selectPegawai.empty();
                        $selectPegawai.html(optionsPegawai(response.dataPegawai));
                    },
                    error: function(jqXHR) {
                        console.log('status: '+jqXHR.statusText);
                    }          
                });
            }
        });
        
        $selectUnitKerjaCariDataAbsen.change(function(event){
            idUnit = $selectUnitKerjaCariDataAbsen.val();
            if(idUnit != '') {
                $.ajax({
                    url: "<?php echo site_url('sdm/trans_status_shift_absensi/getPegawaiByUnit'); ?>",
                    type: "post",
                    dataType: 'json',
                    data : {
                        idUnit: idUnit,
						setFilterPegawaiAktif: true
                    },
                    success: function(response) {
                        $selectPegawaiCariDataAbsen.empty();
                        $selectPegawaiCariDataAbsen.html(optionsPegawai(response.dataPegawai));
                    },
                    error: function(jqXHR) {
                        console.log('status: '+jqXHR.statusText);
                    }          
                });
            }
        });
        
        $selectFilterIsAktif.change(function(event) {
            showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
            
            unitKerja = $selectUnitKerja.val();
            $hiddenUnitKerja.val(unitKerja);
            
            currentFilterCode = $hiddenUnitKerja.val();
            
            $.ajax({
                url: "<?php echo site_url('sdm/transfer_kehadiran/loadAbsenNoTrans'); ?>",
                type: 'post',
                dataType: 'json',
                data: {
                    msuKode: currentFilterCode,
                    tglAwal : $inputTanggalAwal.val(),
                    tglAkhir : $inputTanggalAkhir.val(),
                    filterIsAktif : $selectFilterIsAktif.val(),
                    kodePegawai: $selectPegawai.val()
                },
                success: function(response) {
                    //console.log(response);
                    $htInstance.loadData(response['dataAbsen']);
                },
                error: function(jqXHR) {
                    console.log('statusText: '+jqXHR.statusText);
                },
                complete: function(jqXHR) {
                    hideLoadingNotification();
                }
            });
        });
        
        $(document).on('click','#btnShowCariDataAbsen',function(event) {
            showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
            
            unitKerja = $selectUnitKerjaCariDataAbsen.val();
            kodePegawai = $selectPegawaiCariDataAbsen.val();
            tglAwal = $inputTanggalAwalCariDataAbsen.val();
            tglAkhir = $inputTanggalAkhirCariDataAbsen.val();
            
            $selectUnitKerja.val(unitKerja);
            $selectPegawai.val(kodePegawai);
            $inputTanggalAwal.val(tglAwal);
            $inputTanggalAkhir.val(tglAkhir);
            
            // SET FILTER STATUS KE ALL
            $selectFilterIsAktif.val('');
            $.ajax({
                url: "<?php echo site_url('sdm/transfer_kehadiran/loadAbsenNoTrans'); ?>",
                type: 'post',
                dataType: 'json',
                data: {
                    msuKode: unitKerja,
                    tglAwal : tglAwal,
                    tglAkhir : tglAkhir,
                    filterIsAktif : $selectFilterIsAktif.val(),
                    kodePegawai: kodePegawai
                },
                success: function(response) {
                    //console.log(response);
                    $htInstance.loadData(response['dataAbsen']);
                },
                error: function(jqXHR) {
                    console.log('statusText: '+jqXHR.statusText);
                },
                complete: function(jqXHR) {
                    hideLoadingNotification();
                    $('#mdlCariDataAbsen').modal('hide');
                    $htContent.handsontable({readOnly: true});
                }
            });
        });
        
        $(document).on('click', '#btnSubmitFilter', function() {
            showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
            
            unitKerja = $selectUnitKerja.val();
            $hiddenUnitKerja.val(unitKerja);
            
            currentFilterCode = $hiddenUnitKerja.val();
            
            // SET FILTER STATUS KE ALL
            $selectFilterIsAktif.val('');
            $.ajax({
                url: "<?php echo site_url('sdm/transfer_kehadiran/loadTransferAbsen'); ?>",
                type: 'post',
                dataType: 'json',
                data: {
                    msuKode: currentFilterCode,
                    tglAwal : $inputTanggalAwal.val(),
                    tglAkhir : $inputTanggalAkhir.val(),
                    filterIsAktif : $selectFilterIsAktif.val(),
                    kodePegawai: $selectPegawai.val()
                },
                success: function(response) {
                    //console.log(response);
                    $htInstance.selectCell(0,0);
                    $htInstance.loadData(response['dataAbsen']);
                },
                error: function(jqXHR) {
                    console.log('statusText: '+jqXHR.statusText);
                },
                complete: function(jqXHR) {
                    hideLoadingNotification();
                }
            });
            
            $('#btnBatal').prop('disabled', false);
            $('#btnSimpan').prop('disabled', false);
            $htContent.handsontable({readOnly: true});
        });
        
        $(document).on('click', '#btnSimpan', function() {
            showLoadingNotification('Sedang menyimpan. Mohon tunggu...');
            currentFilterCode = $hiddenUnitKerja.val();
            
            /****************KETIKA SIMPAN,SET FILTER KE AKTIF*******************/
            $selectFilterIsAktif.val('1');
            
            $.ajax({
                url: '<?php echo site_url('sdm/transfer_kehadiran/simpanDataAbsen') ?>',
                type: 'post',
                dataType: 'json',
                data : {
                    msuKode: currentFilterCode,
                    tglAwal : $inputTanggalAwal.val(),
                    tglAkhir : $inputTanggalAkhir.val(),
                    filterIsAktif : $selectFilterIsAktif.val(),
                    kodePegawai: $selectPegawai.val(),
                    dataAbsen: $htInstance.getData()
                },
                success: function(response) {
                    if(response['status'] === '1') {
                        $htInstance.loadData(response['dataAbsen']);
                        bootbox.alert('Data transfer kehadiran berhasil disimpan');
                    } else {
                        bootbox.alert('Data belum berhasil disimpan. Mohon ulangi kembali.');
                    }
                }, 
                error: function(jqXHR) {
                    console.log('eMessage: '+jqXHR.statusText);
                    bootbox.alert('Data belum disimpan. Mohon ulangi kembali.');
                },
                complete: function(jqXHR) {
                    hideLoadingNotification();
                    $htContent.handsontable({readOnly: true});
                }
            });
        });
        
        $(document).on('shown', '#mdlCariDataAbsen', function(event) {
            $("#inputTanggalAwalCariDataAbsen, #inputTanggalAkhirCariDataAbsen").val(getServerDate());
            $selectUnitKerjaCariDataAbsen.empty();
            
            $selectUnitKerjaCariDataAbsen.html($selectUnitKerja.html());
            $selectUnitKerjaCariDataAbsen.val();
            $selectUnitKerjaCariDataAbsen.change();
        });
        
        $(document).on('click', '#btnUbah', function() {
            $htContent.handsontable({readOnly: false});
        });
        
        $(document).on('click', '#btnBatal', function() {
            
        });
        
        /***********************************************************************
         * HT SECTION
         **********************************************************************/
        function initTable() {
            $htContent.handsontable({
                data: dataAbsen,
                readOnly: true,
                startRows: 1,
                height: 350,
                currentRowClassName: 'currentRow',
                scrollH: 'auto',
                scrollV: 'auto',
                stretchH: 'all',
                rowHeaders : true,
                multiSelect: false,
                copyRowsLimit: 5000,
                fillHandle: false,
                removeRowPlugin: true,
                enterMoves: {row: 0, col: 1},
                enterBeginsEditing: false,
                dataSchema: {
                    id: null,
                    handKey: null,
                    namaPegawai: null,
                    tglAbsen: null,
                    jamAbsen: null,
                    statusAbsenKode: null,
                    statusAbsenText: null,
                    reader: null,
                    isAktif: '0',
                    deletedRow: false,
                    newRow: false
                },
                //colWidths: [5, 15, 8, 8],
                colHeaders: [
                    '<b>ID HANDKEY</b>',
                    '<b>NAMA PEGAWAI</b>',
                    '<b>TANGGAL</b>',
                    '<b>JAM</b>',
                    '<b>STATUS</b>',
                    '<b>READER</b>',
                    '<b>AKTIF</b>',
                ],
                columns: [
                    {
                        data: 'handKey',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'namaPegawai',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'tglAbsen',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'jamAbsen',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'statusAbsenText',
                        type: 'autocomplete',
                        strict: true,
                        source: ["IN", "OUT"]
                    },
                    {
                        data: 'reader',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'isAktif',
                        type: 'checkbox',
                        checkedTemplate: '1',
                        uncheckedTemplate: '0',
                        align: 'center'
                    },
                ],
                /*cells: function(row, col, prop) {
                    this.renderer = tabelRender
                },*/
                beforeKeyDown : function (event){
                    //beforeKeyDown(event);
                },
                afterChange: function(chg, src) {
                    afterChange(chg, src);
                },
                onSelection: function(chg, src) {
                    //                tabelTindakanOnSelec(chg, src);
                },
                afterLoadData: function(row, col, prop, cellProperties) {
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
                    if (chg[0][1] === 'statusAbsenText') {
                        //chg[0][0] = baris
                        //chg[0][1] = nama colom
                        //chg[0][2] = value sebelum
                        //chg[0][3] = value sekarang
                        optionText = chg[0][3];
                        pilihKode = '';
                        match = false;
                        $.each(dataJenisAbsen, function() {
                            if (this.statusAbsenText === optionText) {
                                match = true;
                                pilihKode = this.statusAbsenKode;
                            }
                        });
                        if (match === false) {
                            // JIKA TIDAK KETEMU KOSONGKAN TEXT
                            $htInstance.setDataAtRowProp(chg[0][0], 'statusAbsenText', '', 'manual');
                        } else {
                            // JIKA KETEMU SET KODE VALUE
                            $htInstance.setDataAtRowProp(chg[0][0], 'statusAbsenKode', pilihKode);
                        }
                    }
                    ;
                    
                    // fix bad value on checkbox delete/backspace
                    $cellmeta = $htInstance.getCellMeta(chg[0][0],$htInstance.propToCol(chg[0][1]));
                    if (typeof $cellmeta.checkedTemplate !== 'undefined') {
                        if (chg[0][3] == '') {
                            $htInstance.setDataAtRowProp(chg[0][0],chg[0][1],$cellmeta.uncheckedTemplate,'manual');
                        };
                    };
                }
                ;
            }
            ;
        }
    }); // end of document ready
</script> 
