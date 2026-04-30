<style>
    .uppercase {
        text-transform: uppercase;
    }

    .handsontable .currentRow {
        /*background-color: rgba(82, 168, 236, 0.8);*/
        /*background-color: rgba(203, 77, 53, 0.98);*/
        background-color: rgba(186, 74, 222, 0.88) !important
    }

    .init-top {
        margin-top: -239px !important;
    }

    div.wrapper-judul {
        background-color: #333;
        color: #FFFFFF;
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

    .add-on {
        margin-top: 0px !important;
    }

    table.frm-container tr td:first-child {
        width: 120px;
    }

    .input-date {
        width: 100px;
    }

    /**********************
     * Styles for DataTable
     **********************/
    .ui-widget-header {
        font-weight: normal;
    }

    table.dataTable tr.odd td.sorting_1,
    table.dataTable tr.even td.sorting_1 {
        background-color: inherit;
    }

    table.dataTable tr {
        cursor: pointer;
    }

    table.dataTable tr.odd {
        background-color: #eeeeee;
    }

    div.header_caption {
        text-align: center;
        font-weight: bold;
        padding: 0 5px;
        height: 30px;
        line-height: 30px;
        border-width: 0 0 1px 0;
        border-style: solid;
    }

    .dataTables_length select {
        width: 49px;
    }

    .dataTables_wrapper th {
        background-color: #f6f6f6;
        text-align: center;
    }

    .dataTable thead th {
        vertical-align: middle;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current, .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        color: #333333 !important;
        border: 1px solid #cacaca;
        background-color: white;
    }

    table.dataTable td.col-center {
        text-align: center;
    }

    table.dataTable td.col-right {
        text-align: right;
    }

    table.dataTable tr.selectedRow {
        background-color: #0088CC;
    }

    /*****END OF DATATABLE\'S STYLE***/

    .add-on {
        margin-top: 0px !important;
    }

    div.wrapper-judul {
        background-color: #333;
        color: #FFFFFF;
        margin: 0px;
        text-align: justify;
        width: 100%;
    }

    h4.judul {
        display: inline-block;
        margin: 10px;
        padding: 0px;
        color: #FFFFFF;
    }

    #divContentLaporan {
        color: #000000;
    }

    #tableLaporan .no {
        background-color: #EEE;
    }

    /* BEGIN HUGE DATATABLE*/
    table.dataTable tbody tr.selected {
        background-color: #B0BED9 !important;
    }

    table.dataTable {
        width: 100% !important;
        border-collapse: collapse;
    }

    table.dataTable thead {
        background-color: #EEE !important;
    }

    table.dataTable thead tr th {
        border-bottom: none !important;
        border-left: 1px solid #ccc !important;
        border-right: 1px solid #ccc !important;
        border-top: 1px solid #ccc !important;
    }

    table.dataTable td {
        padding: 3px 10px !important;
        border: 1px solid #CCC !important;
    }

    table.dataTable tr.odd {
        background-color: #FCFAF0;
    }

    .dataTables_wrapper {
        float: none;
        text-align: left;
        padding: 0px;
    }

    .modal-medium-width {
        width: 850px !important;
        /* must be half of the width */
        margin-left: -425px;
    }

    .input-prepend .left-col {
        width: 120px;
        margin-bottom: 2px;
        text-align: left;
    }

    .input-prepend .checkbox {
        margin-top: 5px;
        margin-right: 7px;
        margin-left: 5px;
    }

    .input-prepend i.icon-calendar {
        margin-top: -1px;
    }

    .input-prepend i.icon-calendar2 {
        margin-top: 1px;
    }

    .add-on-textarea-body {
        height: 33px;
        resize: none;
    }

    .input-prepend .add-on-textarea {
        height: 33px;
    }

    .after-fluid-area {
        margin-top: -7px;
    }

    .input-prepend .right-col {
        width: 70px;
        margin-bottom: 2px;
        text-align: left;
    }

    #containerInfoJmlStokDarah input[type="text"] {
        text-align: right;
    }

    input[type="text"].volumeLabuDarahManualMasked {
        text-align: right;
    }
</style>

<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;"><?php echo $kodeMapping['title_menu'] ?></span>
</div>
<div class="row-fluid">
    <div class="btn-group">
        <button class="btn btn-primary" type="button" id="btnTambahTransPmi"><i class="fa fa-lg fa-plus"></i>&nbsp;Tambah Baru</button>
        <button class="btn btn-success" type="button" id="btnSimpanTransPmi"><i class="fa fa-lg fa-save"></i>&nbsp;Simpan</button>
        <button class="btn btn-warning" type="button" id="btnSelesaiTransPmi" disabled><i class="fa fa-lg fa-check"></i>&nbsp;Selesai</button>
        <button class="btn btn-danger" type="button" id="btnBatalTransPmi" disabled><i class="fa fa-lg fa-trash"></i>&nbsp;Hapus</button>
        <button class="btn btn-info" type="button" id="btnCariTransPmi"><i class="fa fa-lg fa-search"></i>&nbsp;Cari</button>
        <button class="btn btn-primary" type="button" id="btnMasterKantong"><i class="fa fa-lg fa-list"></i> Master Kantong Darah</button>
    </div>
</div>
<div class="row-fluid well">
    <div class="row-fluid">
        <form class="form-horizontal" id="formUtama" method="POST">
            <input type='hidden' id='idPenerimaanDarahLuarRs' name='idPenerimaanDarahLuarRs' value=''>
            <legend><h4>FORM UTAMA</h4></legend>
            <div class="span5">
                <div class="control-group">
                    <label class="control-label" for="tglPermintaan">Tgl. Permintaan</label>
                    <div class="controls">
                    <div class="input-append lining date">
                            <input type="text" id="tglPermintaan" class="input-date date-masked2" data-autoclose="true" data-date-format="dd-MM-yyyy hh:mm" type="text" name="tglPermintaan" data-placement="bottom" readonly>
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="SuratPenerimaan">No Surat Penerimaan</label>
                    <div class="controls">
                        <input id="SuratPenerimaan" type="text" name="SuratPenerimaan" readonly>
                    </div>
                </div>
                <!-- <div class="control-group">
                    <label class="control-label" for="inputCariNoRm">No Rekam Medis</label>
                    <div class="controls">
                        <input id="inputCariNoRm" type="text" name="inputCariNoRm" maxlength="11">
                    </div>
                </div> -->
                <div class="control-group">
                    <label class="control-label" for="tglPenerimaan">Tgl. Penerimaan</label>
                    <div class="controls">
                        <div id="divTglPenerimaan" class="input-append date">
                            <input type="text" id="tglPenerimaan" class="input-date date-masked2" data-autoclose="true" data-date-format="dd-MM-yyyy hh:mm" type="text" name="tglPenerimaan" data-placement="bottom" required readonly>
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="pengirim">Instansi Pengirim</label>
                    <div class="controls">
                        <input id="pengirim" type="text" name="pengirim">
                        <?php // showDropdownInstansiUptd('id="pengirim" name="pengirim"', '', TRUE); ?>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="penyerah">Nama Penyerah</label>
                    <div class="controls">
                        <input id="penyerah" type="text" name="penyerah">
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="penerima">Nama Penerima</label>
                    <div class="controls">
                        <input type="text" id="idPenerima" name="idPenerima" class="select2" style='width:217px;' required>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="kodeMerkKantong">Merk Kantong</label>
                    <div class="controls">
                        <?php dropdownMstKantongDarah('id="kodeMerkKantong" name="kodeMerkKantong" required'); ?>
                        <div id="infoAntiKoagulan" class="add-on label label-info" style="margin-left: 5px;"></div>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label" for="kodeDetailKantong">No. Lot Kantong</label>
                    <div class="controls">
                        <select id="kodeDetailKantong" type="text" name="kodeDetailKantong" required></select>
                        <div id="infoKadaluarsaLotKantong" class="add-on label label-warning" style="margin-left: 5px;"></div>
                    </div>
                </div>
            </div>
            <div class="span8">
            </div>
        </form>
    </div>
</div>
<div class="row-fluid well">
    <div class="row-fluid">
        <div class="row-fluid wrapper-judul">
            <div class="span3">
                <h4 class="judul">DATA DETAIL DARAH</h4>
            </div>
            <div class="span9">
                <div class="btn-group right" style="margin-top: 6px; ">
                    <button type="button" id="btnTambahKantong" class="btn btn-primary">
                        <i class="fa fa-lg fa-plus"></i>Tambah
                    </button>
                    <button class="btn btn-warning" type="button" id="btnUbahTransPmi" disabled><i class="fa fa-lg fa-pencil"></i>&nbsp;Ubah Data</button>
                    <button type="button" id="btnCetakLabel" class="btn btn-inverse" disabled>
                        <i class="fa fa-lg fa-print"></i>Cetak Label
                    </button>
                    <button type="button" id="btnCetakKomponen" class="btn btn-info" disabled><i class="fa fa-lg fa-print"></i>Cetak Komponen</button>
                    <button type="button" id="btnHapusKantong" class="btn btn-danger">
                        <i class="fa fa-lg fa-trash-o"></i>Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="row-fluid">
        <form id="frmSimpanOlahDarah">
            <div style="position: relative">
                <div class="header_caption ui-widget-header ui-corner-top"></div>
                <div id="tblLoadingAnimationDaftarKunjunganDonor" class="small-spinner"
                     style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
            </div>
            <div class="ui-widget-header ui-corner-all ui-helper-clearfix" id="inputDaftarKantongDarah">
            </div>
        </form>
    </div>
</div>

<!-- HTML POP UP BATAL REGISTRASI -->
<div id="mdlBatalTransPmi" class="modal hide fade" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="batalModalLabel" aria-hidden="true">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
        <h4>Batal Transaksi</h4>
    </div>
    <form  method="post">
        <div class="modal-body">
            <table>
                <tr>
                    <td class="title">Alasan Pembatalan</td>
                    <td>
                        <select name="alasanBatalTransPmi" id="alasanBatalTransPmi" required><?php echo show_dropdown_alasan_batal3(); ?></select>
                    </td>
                </tr>
                <tr>
                    <td class="title">Keterangan</td>
                    <td>
                        <input class="input" type="text" id="ketBatalTransPmi" name="ketBatalTransPmi" value="" required="" minlength="5"/>
                    </td>
                </tr>
            </table>

        </div>
        <div class="modal-footer">
            <button type="submit" class="btn btn-success" id="simpanBatalTransPmi">OK</button>
            <button type="button" class="btn" data-dismiss="modal" >Batal</button>
        </div>
    </form>
</div>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static"
     data-keyboard="false" data-default-loading-modal="">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="loading-notif" class="label label-important">Sedang memproses data. Mohon tunggu.</span>
    </div>
</div>

<?php $this->load->view('uptd/view_modal_cari_darah_dari_pmi'); ?>

<script type="text/javascript">
    var hotDftKtgDrhPos = [];
    var $hotDftKtgDrh = $('#inputDaftarKantongDarah');
    var $hotDftKtgDrhInstance;
    var deletedDftKtgDrhIds = [];

    var listJenisDarah = [];
    var listJenisDarahObj = [];
    var arr = <?php jsonJenisDarah(FALSE); ?>;
    for (var i=0;i<arr.length;i++){
        var obj = arr[i];
        listJenisDarah.push(obj.text+" - "+obj.id);
        listJenisDarahObj[obj.id] = obj.text+" - "+obj.id;
    }

    var listJenisKantongDarah = [];
    var listJenisKantongDarahObj = [];
    var arr = <?php jsonJenisKantongDarah(); ?>;
    for (var i=0;i<arr.length;i++){
        var obj = arr[i];
        listJenisKantongDarah.push(obj.text+" - "+obj.id);
        listJenisKantongDarahObj.push({text:obj.text+" - "+obj.id, id:obj.id});
    }

    var listGolonganDarah = [];
    var listGolonganDarahObj = [];
    var arr = <?php jsonGolonganDarahRhesus(); ?>;
    for (var i=0;i<arr.length;i++){
        var obj = arr[i];
        listGolonganDarah.push(obj.text);
        listGolonganDarahObj.push({text:obj.text, rhesus:obj.rhesus_kode, id:obj.id});
    }

    var listRhesus = ['Negatif - 0', 'Positif - 1'];

    $(document).ready(function () {
        init_hot_DftKtgDrh();

        function init_hot_DftKtgDrh() {
            $hotDftKtgDrh.handsontable({
                data: [],
                height: 200,
                startRows: 1,
                minRows: 1,
                currentRowClassName: 'currentRow',
                scrollH: 'auto',
                scrollV: 'auto',
                stretchH: 'all',
                rowHeaders : true,
                multiSelect: false,
                fillHandle: false,
                removeRowPlugin: true,
                enterMoves: {row: 0, col: 1},
                enterBeginsEditing: false,
                rowHeaders: true,
                dataSchema: {
                    BARCODEKANTONGDARAH:'',
                    KODEFISIK:'',
                    JENISDARAHKODEOPT:'',
                    JENISDARAHKODE:'',
                    JENISKANTONGDARAHOPT:'',
                    JENISKANTONGDARAH:'',
                    GOLONGANDARAHKODEOPT:'',
                    GOLONGANDARAHKODE:'',
                    VOLUME:'',
                    RHESUS:'',
                    TGLAFTAP:'',
                    JAMAFTAP:'',
                    TGLED:'',
                    TGLPERIKSA:'',
                    JAMPERIKSA:'',
                    TRANSMEDCHECKUPID:'',

                    is_cetak:false,
                    nama_handling:'',
                    this_id:null,
                },
                colHeaders: [
                    'No. <i>Barcode</i>',
                    'No. Kantong<br>Darah',
                    // 'Jenis<br>Kantong Darah',
                    'Jenis<br>Komponen',
                    'Golongan<br>Darah',
                    'Volume<br>Darah',
                    'Tanggal<br>Aftap',
                    // 'Jam<br>Aftap',
                    'Tanggal<br>Kadaluarsa',
                    //'Tanggal<br>Pemeriksaan',
                    // 'Jam<br>Pemeriksaan',
                    'Ctk',
                ],
                columns: [
                    {data: 'BARCODEKANTONGDARAH', width: 90, type: 'text', readOnly: true},
                    {data: 'KODEFISIK', width: 90, type: 'text'},
                    // {
                    //     data: 'JENISKANTONGDARAHOPT', 
                    //     width: 110, 
                    //     type: 'autocomplete',
                    //     editor: Handsontable.AutocompleteEditor,
                    //     source: listJenisKantongDarah,
                    //     strict: true,
                    // },
                    {
                        data: 'JENISDARAHKODEOPT', 
                        width: 170, 
                        type: 'autocomplete',
                        editor: Handsontable.AutocompleteEditor,
                        source: listJenisDarah,
                        strict: true,
                    },
                    {
                        data: 'GOLONGANDARAHKODEOPT', 
                        width: 90, 
                        type: 'autocomplete',
                        editor: Handsontable.AutocompleteEditor,
                        source: listGolonganDarah,
                        strict: true,
                    },
                    {
                        data: 'VOLUME', 
                        width: 90, 
                        type: 'numeric',
                        format: '[0-9]',
                        validator: function(value, callback) {
                                        if (value <= 350 && value >= 0) {
                                            callback(true);
                                        } else {
                                            value = 350;
                                            callback(false);
                                        }
                                    },
                        // strict: true,
                        allowInvalid : false,
                    },
                    {data: 'TGLAFTAP', width: 90, type: 'date', dateFormat: 'dd-mm-yy'},
                    {data: 'JAMAFTAP', width: 60, type: 'date', dateFormat: 'hh:mm', hidePicker: true},
                    {data: 'TGLED', width: 90, type: 'date', dateFormat: 'dd-mm-yy', readOnly: true},
                    //{data: 'TGLPERIKSA', width: 90, type: 'date', dateFormat: 'dd-mm-yy'},
                    //{data: 'JAMPERIKSA', width: 60, type: 'date', dateFormat: 'hh:mm', hidePicker: true},
                    {data: 'is_cetak', width: 30, type: 'checkbox', align: 'center', readOnly: true},
                ],
                cells: function (row, col, prop) {
                    var cellProperties = {};
                    return cellProperties;
                },
                afterSelection: function (r, c, r2, c2) {
                    hotDftKtgDrhPos = $hotDftKtgDrh.handsontable('getSelected');
                },
                beforeKeyDown: function (event) {
                    //beforeKeyDown(event);
                },
                afterChange: function (chg, src) {
                    
                    if (chg) {
                        switch(chg[0][1]){
                            case 'JENISDARAHKODEOPT':
                                temp_text = chg[0][3];
                                if(temp_text && temp_text.indexOf(' - ') !== -1) {
                                    var kode = temp_text.substring(temp_text.lastIndexOf(' - ') + 3);
                                    $hotDftKtgDrh.handsontable('setDataAtRowProp',chg[0][0],'JENISDARAHKODE',kode);
                                } else {
                                    $hotDftKtgDrh.handsontable('setDataAtRowProp',chg[0][0],'JENISDARAHKODE','');
                                }
                                break;
                            // case 'JENISKANTONGDARAHOPT':
                            //     temp_text = chg[0][3];
                            //     $.each(listJenisKantongDarahObj, function(index, val) {
                            //         if(val['text'] == temp_text) {
                            //             $hotDftKtgDrh.handsontable('setDataAtRowProp',chg[0][0],'JENISKANTONGDARAH',val['id']);
                            //             return false;
                            //         };
                            //     });
                            //     break;
                            case 'KODEFISIK':
                                temp_text = chg[0][3];
                                uppercase = temp_text.toUpperCase();
                                if(uppercase !== temp_text) {
                                    $hotDftKtgDrh.handsontable('setDataAtCell',chg[0][0],1,uppercase);
                                    break;
                                }
                            break;
                            case 'GOLONGANDARAHKODEOPT':
                                temp_text = chg[0][3];
                                $.each(listGolonganDarahObj, function(index, val) {
                                    if(val['text'] == temp_text) {
                                        $hotDftKtgDrh.handsontable('setDataAtRowProp',chg[0][0],'GOLONGANDARAHKODE',val['id']);
                                        $hotDftKtgDrh.handsontable('setDataAtRowProp',chg[0][0],'RHESUS',val['rhesus']);
                                        return false;
                                    };
                                });
                                break;
                        }
                    }
                },
                onSelection: function (chg, src) {
                    //tabelTindakanOnSelec(chg, src);
                },
                afterLoadData: function (row, col, prop, cellProperties) {
                    //tabelTindakanAffterLoadData(row, col, prop, cellProperties);
                },
                afterGetColHeader: function (col, TH) {
                    if (col === 5) {
                        TH.colSpan = 2;
                    }

                    if (col === 7) {
                        TH.colSpan = 2;
                    }
                },

               
            });
            $hotDftKtgDrhInstance = $hotDftKtgDrh.handsontable('getInstance');
        };

        $('#tglAwal, #tglAkhir').val(getServerDate() +' '+ getServerTime());

        // $('.date-masked2').inputmask('d-m-y');
        $('.date-masked').val(getServerDate());
        // $('.date-masked2').val(getServerDate()+' '+ getServerTime());
        $('.date').datetimepicker({
            format: 'dd-MM-yyyy hh:mm',
            pickTime: true,
            autoclose: true,
            endDate: new Date(),
        });

        $("#idPenerima").select2({
            placeholder: "Ketik Nama Pegawai atau Nomor NIP",
            minimumInputLength: 1,
            ajax: {
                url: "<?php echo site_url('uptd/trans_simpan_pmi/get_list_pegawai') ?>",
                dataType: 'json',
                type: 'POST',
                data: function (term) {
                    return {
                        status: 'pegawai',
                        q: term, // search term
                    };
                },
                results: function (data) { 
                    return {results: data};
                }
            },
        });

        $('#btnTambahTransPmi').on('click', function(evt) {
            // window.location.href=window.location.href.replace('#','');
            top.location.reload();
        });

        $('#btnSelesaiTransPmi').on('click', function(evt) {
            if(confirm('anda yakin ingin menyelesaikan transaksi ini ?')) {
                var $this = $(this);
                $this.prop('disabled', true);
                var TPDLRS_ID = $('#idPenerimaanDarahLuarRs').val();

                $.ajax({
                    url: '<?php echo site_url('uptd/trans_simpan_pmi/simpanSelesai') ?>',
                    type: 'post',
                    dataType: 'json',
                    data: {
                        TPDLRS_ID: TPDLRS_ID,
                    },
                    beforeSend: function () {
                        showLoadingNotification("Sedang memproses data. Mohon tunggu.");
                    },
                    success: function (response) {
                        if(response['status'] === true){
                            bootbox.alert('Data berhasil disimpan');
                            $('#idPenerimaanDarahLuarRs').val(TPDLRS_ID);
                            // top.location.reload();
                            loadDataKantongDarah(TPDLRS_ID);
                        }else{
                            bootbox.alert('Data belum berhasil disimpan. Mohon ulangi kembali.');
                        }
                    },
                    error: function (jqXHR) {
                        bootbox.alert('Data belum disimpan. Mohon ulangi kembali.');
                    },
                    complete: function () {
                        hideLoadingNotification();
                        $this.prop('disabled', false);
                    }
                });
            }
        });

        $('#btnBatalTransPmi').on('click', function(evt) {
            $('#mdlBatalTransPmi').modal('show');
            
        });
         
        $('#simpanBatalTransPmi').on('click', function(evt) {
            var $this = $(this);
            $this.prop('disabled', true);
            var TPDLRS_ID = $('#idPenerimaanDarahLuarRs').val();
            var alasanBatalTransPmi = $('#alasanBatalTransPmi').val();
            var ketBatalTransPmi = $('#ketBatalTransPmi').val();

            if(alasanBatalTransPmi == '' || ketBatalTransPmi == '') {
                bootbox.alert('Alasan dan Keterangan Pembatalan harus diisi');
                $this.prop('disabled', false);
                return false;
            }

            $.ajax({
                url: '<?php echo site_url('uptd/trans_simpan_pmi/batal') ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    TPDLRS_ID: TPDLRS_ID,
                    alasanBatalTransPmi: alasanBatalTransPmi,
                    ketBatalTransPmi: ketBatalTransPmi,
                },
                success: function (response) {
                    if(response['status'] === true){
                        bootbox.alert('Data berhasil dibatalkan');
                        top.location.reload();
                    }else{
                        bootbox.alert('Data belum berhasil dihapus. Mohon ulangi kembali.');
                    }
                },
                error: function (jqXHR) {
                    bootbox.alert('Data belum dihapus. Mohon ulangi kembali.');
                },
                complete: function () {
                    $this.prop('disabled', false);
                }
            });
        });

        $('#btnCariTransPmi').on('click', function(evt) {
            $('#mdlCari').modal('show');
        });

        $('#btnSimpanTransPmi').on('click', function(evt) {
            var $this = $(this);
            var isValidForm = true;
            var msg = "";
            $('#formUtama').validate();
            // console.log($hotDftKtgDrhInstance.getData());$this.prop('disabled', false);return;
            if (!$('#formUtama').valid()) {
                isValidForm = false;
                msg += "Data belum lengkap!<br>";
                return false;
            }

            var kantongDarah = $hotDftKtgDrhInstance.getData();
            $.each(kantongDarah, function(index, val) {
                if (val.KODEFISIK == '' || !val.KODEFISIK) {
                    isValidForm = false;
                    msg += "No. kantong darah harus diinputkan!<br>";
                    return false;
                };
                // if (val.JENISKANTONGDARAH == '' || !val.JENISKANTONGDARAH) {
                //     isValidForm = false;
                //     msg += "Jenis kantong darah harus diinputkan!<br>";
                //     return false;
                // };
                if (val.JENISDARAHKODE === '') {
                    isValidForm = false;
                    msg += "Jenis komponen harus diinputkan!<br>";
                    return false;
                };
                if (val.GOLONGANDARAHKODE === '') {
                    isValidForm = false;
                    msg += "golongan darah harus diinputkan!<br>";
                    return false;
                };
                if (val.VOLUME < 0 || val.VOLUME > 350) {
                    isValidForm = false;
                    msg += "range volume 0-350!<br>";
                    return false;
                };
                if (val.TGLAFTAP == '' || !val.TGLAFTAP) {
                    isValidForm = false;
                    msg += "Tgl. Aftap harus diinputkan!<br>";
                    return false;
                };
            });

            if (isValidForm){
                $.ajax({
                    url: '<?php echo site_url('uptd/trans_simpan_pmi/simpan') ?>',
                    type: 'post',
                    dataType: 'json',
                    data: {
                        formUtama : $('#formUtama').serializeObject(),
                        dataKtgDrh : $hotDftKtgDrhInstance.getData(),
                        deletedDftKtgDrhIds : deletedDftKtgDrhIds
                    },
                    beforeSend: function () {
                        $this.prop('disabled', true);
                        showLoadingNotification("Sedang memproses data. Mohon tunggu..");
                    },
                    success: function (response) {
                        if(response.status){
                            // $hotDftKtgDrhInstance.destroy();
                            bootbox.alert('Data berhasil disimpan');
                            $('#idPenerimaanDarahLuarRs').val(response['TPDLRS_ID']);
                            $('#SuratPenerimaan').val(response['no_penerimaan']);
                            // top.location.reload();
                            loadDataKantongDarah(response['TPDLRS_ID']);
                        }else{
                            bootbox.alert(response.msg);
                        }
                    },
                    error: function (jqXHR) {
                        bootbox.alert('Data belum disimpan. Mohon ulangi kembali.');
                    },
                    complete: function () {
                        hideLoadingNotification();
                        $this.prop('disabled', false);
                    }
                });
            }else{
                bootbox.alert(msg);
            }
        });

        $('#btnTambahKantong').on('click', function(evt) {
            $hotDftKtgDrhInstance.alter('insert_row');
        });

        $('#btnHapusKantong').on('click', function(evt) {
            evt.preventDefault();
            var ret = confirm('Anda yakin akan menghapus baris ini?');
            if (ret) {
                var currow = hotDftKtgDrhPos[0] ? hotDftKtgDrhPos[0] : 0;
                var rowdata = $hotDftKtgDrhInstance.getDataAtRow(currow);
                if (rowdata.BARCODEKANTONGDARAH) {
                    deletedDftKtgDrhIds.push(rowdata.BARCODEKANTONGDARAH);
                };

                if(rowdata.IDPENERIMAANDARAHLUARRS == '')
                {
                	$hotDftKtgDrhInstance.alter('remove_row', hotDftKtgDrhPos[0]);
                }
                else
                {
                	$.ajax({
	                	url: "<?php echo site_url('uptd/trans_simpan_pmi/delete_labu'); ?>",
	                	type: "post",
	                	dataType: "json",
	                	data:{barcode:rowdata.BARCODE},
	                	beforeSend:function(){
	                		showLoadingNotification("Sedang memproses data. Mohon tunggu..");
	                	}
	                }).done(function(response){
	                	 hideLoadingNotification();
	                	if(response.status == 1){
	                		$hotDftKtgDrhInstance.alter('remove_row', hotDftKtgDrhPos[0]);
	                	}
	                	bootbox.alert(response.message);
	                }).fail(function(){
	                	bootbox.alert("Gagal memproses hapus data");
	                	hideLoadingNotification();
	                });
                }

                // console.log(deletedDftKtgDrhIds);return;
                
                //Nanank
                //Direct Delete data

               
            };
            return false;
        });
        
        $('#btnCetakLabel').on('click', function(evt) {
            var arrBarcodeKantongDarah = [];
            
            $.each($hotDftKtgDrhInstance.getData(), function(index, val) {
                if(val['is_cetak'] == true) {
                    arrBarcodeKantongDarah.push(val['BARCODEKANTONGDARAH']);
                };
            });
            // console.log(arrBarcodeKantongDarah);return;

            if (arrBarcodeKantongDarah.length) {
                $.ajax({
                    url: "<?php echo site_url('uptd/trans_simpan_pmi/cetakLabelKecil'); ?>",
                    type: 'post',
                    dataType: 'json',
                    data: {
                        arrBarcodeKantongDarah: arrBarcodeKantongDarah
                    },
                    beforeSend: function () {
                        showLoadingNotification("Sedang memproses data. Mohon tunggu..");
                    },
                    success: function (response) {
                        if (response.status) {
                            toastr.success(response.msg);
                        } else {
                            toastr.error(response.msg);
                        }
                    },
                    error: function () {
                        toastr.error("Terjadi kesalahan saat menghubungi server. Untuk bantuan silakan hubungi administrator.");
                    },
                    complete: function () {
                        hideLoadingNotification();
                    }
                });
            } else {
                bootbox.alert('Belum ada data yang dipilih. Silakan pilih data yang akan dicetak.');
            }
        });

        $('#btnCetakKomponen').on('click', function(evt) {
            var arrBarcodeKantongDarah = [];
            
            $.each($hotDftKtgDrhInstance.getData(), function(index, val) {
                if(val['is_cetak'] == true) {
                    arrBarcodeKantongDarah.push(val['BARCODEKANTONGDARAH']);
                };
            });
            // console.log(arrBarcodeKantongDarah);return;

            if (arrBarcodeKantongDarah.length) {
                $.ajax({
                    url: "<?php echo site_url('uptd/cetak_ulang_barcode_komponen/cetakLabelKecil'); ?>",
                    type: 'post',
                    dataType: 'json',
                    data: {
                        arrBarcodeKantongDarah: arrBarcodeKantongDarah
                    },
                    beforeSend: function () {
                        showLoadingNotification("Sedang memproses data. Mohon tunggu..");
                    },
                    success: function (response) {
                        if (response.status) {
                            toastr.success(response.msg);
                        } else {
                            toastr.error(response.msg);
                        }
                    },
                    error: function () {
                        toastr.error("Terjadi kesalahan saat menghubungi server. Untuk bantuan silakan hubungi administrator.");
                    },
                    complete: function () {
                        hideLoadingNotification();
                    }
                });
            } else {
                bootbox.alert('Belum ada data yang dipilih. Silakan pilih data yang akan dicetak.');
            }
        });
        // $('#inputCariNoRm').on('keydown', function(evt) {
        //     if (evt.keyCode == 13) {
        //         var val = $('#inputCariNoRm').val();
        //         if (val.length) {
        //             rm = rmFormater(val);
        //             loadDataPasien(rm);
        //             evt.preventDefault();
        //             return false;
        //         }
        //     }
        // });

        // $('#inputCariNoRm').bind('keydown change', function(evt) {
        //     if(evt.type == "keydown" && evt.keyCode == 13){
        //         var val = $('#inputCariNoRm').val();
        //         if (val.length) {
        //             rm = rmFormater(val);
        //             loadDataPasien(rm);
        //             evt.preventDefault();
        //             return false;
        //         }
        //     }else(evt.type == "change"){
        //         var val = $('#inputCariNoRm').val();
        //         if (val.length) {
        //             rm = rmFormater(val);
        //             loadDataPasien(rm);
        //             evt.preventDefault();
        //             return false;
        //         }
        //     }
        // });
        $(document).on('click', '#btnMasterKantong', function() {
            bootbox.confirm('Halaman akan diarahkan ke Master Kantong Darah. Apakah Anda yakin?', function(result) {
                if (result){
                    window.open('<?php echo site_url('master/mst_kantong_darah') ?>');
                }
            })
        });
    });

	$(document).on("click","#btnUbahTransPmi",function(){
		enableForm('formUtama');
        $('#idPenerima').select2('enable', true);
		$('#btnSimpanTransPmi').prop('disabled',false);
		$('#btnTambahKantong').prop('disabled',false);
		$hotDftKtgDrhInstance.updateSettings(
        {
            columns: [
                
                {data: 'BARCODEKANTONGDARAH', width: 90, type: 'text', readOnly: true},
                {data: 'KODEFISIK', width: 90, type: 'text', readOnly: false},
                {
                    data: 'JENISDARAHKODEOPT', 
                    width: 170, 
                    type: 'autocomplete',
                    editor: Handsontable.AutocompleteEditor,
                    source: listJenisDarah,
                    strict: true,
                    readOnly: false,
                },
                {
                    data: 'GOLONGANDARAHKODEOPT', 
                    width: 90, 
                    type: 'autocomplete',
                    editor: Handsontable.AutocompleteEditor,
                    source: listGolonganDarah,
                    strict: true,
                    readOnly: false,
                },
                {
                    data: 'VOLUME', 
                    width: 90, 
                    type: 'numeric',
                    validator: function(value, callback) {
                                    if (value <= 350 && value >= 0) {
                                        callback(true);
                                    } else {
                                        value = 350;
                                        callback(false);
                                    }
                                },
                    strict: true,
                    allowInvalid : false,
                    readOnly: false,
                },
                {data: 'TGLAFTAP', width: 90, type: 'date', dateFormat: 'dd-mm-yy', readOnly: false},
                {data: 'JAMAFTAP', width: 60, type: 'date', dateFormat: 'hh:mm', hidePicker: true, readOnly: false},
                {data: 'TGLED', width: 90, type: 'date', dateFormat: 'dd-mm-yy', readOnly: true},
                //{data: 'TGLPERIKSA', width: 90, type: 'date', dateFormat: 'dd-mm-yy', readOnly: false},
                //{data: 'JAMPERIKSA', width: 60, type: 'date', dateFormat: 'hh:mm', hidePicker: true, readOnly: false},
                {data: 'is_cetak', width: 30, type: 'checkbox', align: 'center', readOnly: false},
            ]
        }
    );
	});
    
    function loadDataKantongDarah(TPDLRS_ID) {
        deletedDftKtgDrhIds = [];
        $('#btnBatalTransPmi').prop('disabled',false);
        // $('#btnCetakLabel').prop('disabled',false);
        $.ajax({
            url: "<?php echo site_url('uptd/trans_simpan_pmi/loadDataTerimaDarah') ?>",
            type: 'POST',
            dataType: 'json',
            data: {
                TPDLRS_ID: TPDLRS_ID,
                // TPDLRS_ID: $('#idPenerimaanDarahLuarRs').val(),
            },
        })
        .done(function(response) {
            if (response.status == true) {
                $hotDftKtgDrhInstance.loadData(response.data);
                if(response.is_selesai == 1)
                {
                    $('#btnSimpanTransPmi').prop('disabled',true);
                    $('#btnSelesaiTransPmi').prop('disabled',true);
                    $('#btnUbahTransPmi').prop('disabled',false);
                    $('#btnTambahKantong').prop('disabled',true);
                    $('#btnHapusKantong').prop('disabled',true);
                    $('#btnCetakLabel').prop('disabled',false);
                    $('#btnCetakKomponen').prop('disabled',false);
                    disableForm('formUtama');
                    $('#idPenerima').select2('enable', false);
                    $hotDftKtgDrhInstance.updateSettings(
                        // {readOnly: true},
                        {
                            columns: [
                                
                                {data: 'BARCODEKANTONGDARAH', width: 90, type: 'text', readOnly: true},
                                {data: 'KODEFISIK', width: 90, type: 'text', readOnly: true},
                                // {
                                //     data: 'JENISKANTONGDARAHOPT', 
                                //     width: 110, 
                                //     type: 'autocomplete',
                                //     editor: Handsontable.AutocompleteEditor,
                                //     source: listJenisKantongDarah,
                                //     strict: true,
                                //     readOnly: true,
                                // },
                                {
                                    data: 'JENISDARAHKODEOPT', 
                                    width: 170, 
                                    type: 'autocomplete',
                                    editor: Handsontable.AutocompleteEditor,
                                    source: listJenisDarah,
                                    strict: true,
                                    readOnly: true,
                                },
                                {
                                    data: 'GOLONGANDARAHKODEOPT', 
                                    width: 90, 
                                    type: 'autocomplete',
                                    editor: Handsontable.AutocompleteEditor,
                                    source: listGolonganDarah,
                                    strict: true,
                                    readOnly: true,
                                },
                                {
                                    data: 'VOLUME', 
                                    width: 90, 
                                    type: 'numeric',
                                    validator: function(value, callback) {
                                                    if (value <= 350 && value >= 0) {
                                                        callback(true);
                                                    } else {
                                                        value = 350;
                                                        callback(false);
                                                    }
                                                },
                                    strict: true,
                                    allowInvalid : false,
                                    readOnly: true,
                                },
                                {data: 'TGLAFTAP', width: 90, type: 'date', dateFormat: 'dd-mm-yy', readOnly: true},
                                {data: 'JAMAFTAP', width: 60, type: 'date', dateFormat: 'hh:mm', hidePicker: true, readOnly: true},
                                {data: 'TGLED', width: 90, type: 'date', dateFormat: 'dd-mm-yy', readOnly: true},
                                //{data: 'TGLPERIKSA', width: 90, type: 'date', dateFormat: 'dd-mm-yy', readOnly: true},
                                //{data: 'JAMPERIKSA', width: 60, type: 'date', dateFormat: 'hh:mm', hidePicker: true, readOnly: true},
                                {data: 'is_cetak', width: 30, type: 'checkbox', align: 'center', readOnly: false},
                            ]
                        }
                    );
                }else{
                    $('#btnSimpanTransPmi').prop('disabled',false);
                    $('#btnSelesaiTransPmi').prop('disabled',false);
                    $('#btnUbahTransPmi').prop('disabled',false);
                    $('#btnTambahKantong').prop('disabled',false);
                    $('#btnHapusKantong').prop('disabled',false);
                    $('#btnCetakLabel').prop('disabled',true);
                    $('#btnCetakKomponen').prop('disabled',true);                    
                    enableForm('formUtama');
                    $('#idPenerima').select2('enable', true);
                    $hotDftKtgDrhInstance.updateSettings(
                        // {readOnly: false},
                        {
                            columns: [
                                
                                {data: 'BARCODEKANTONGDARAH', width: 90, type: 'text', readOnly: true},
                                {data: 'KODEFISIK', width: 90, type: 'text', readOnly: false},
                                // {
                                //     data: 'JENISKANTONGDARAHOPT', 
                                //     width: 110, 
                                //     type: 'autocomplete',
                                //     editor: Handsontable.AutocompleteEditor,
                                //     source: listJenisKantongDarah,
                                //     strict: true,
                                //     readOnly: false,
                                // },
                                {
                                    data: 'JENISDARAHKODEOPT', 
                                    width: 170, 
                                    type: 'autocomplete',
                                    editor: Handsontable.AutocompleteEditor,
                                    source: listJenisDarah,
                                    strict: true,
                                    readOnly: false,
                                },
                                {
                                    data: 'GOLONGANDARAHKODEOPT', 
                                    width: 90, 
                                    type: 'autocomplete',
                                    editor: Handsontable.AutocompleteEditor,
                                    source: listGolonganDarah,
                                    strict: true,
                                    readOnly: false,
                                },
                                {
                                    data: 'VOLUME', 
                                    width: 90, 
                                    type: 'numeric',
                                    validator: function(value, callback) {
                                                    if (value <= 350 && value >= 0) {
                                                        callback(true);
                                                    } else {
                                                        value = 350;
                                                        callback(false);
                                                    }
                                                },
                                    strict: true,
                                    allowInvalid : false,
                                    readOnly: false,
                                },
                                {data: 'TGLAFTAP', width: 90, type: 'date', dateFormat: 'dd-mm-yy', readOnly: false},
                                {data: 'JAMAFTAP', width: 60, type: 'date', dateFormat: 'hh:mm', hidePicker: true, readOnly: false},
                                {data: 'TGLED', width: 90, type: 'date', dateFormat: 'dd-mm-yy', readOnly: true},
                                //{data: 'TGLPERIKSA', width: 90, type: 'date', dateFormat: 'dd-mm-yy', readOnly: false},
                                //{data: 'JAMPERIKSA', width: 60, type: 'date', dateFormat: 'hh:mm', hidePicker: true, readOnly: false},
                                {data: 'is_cetak', width: 30, type: 'checkbox', align: 'center', readOnly: true},
                            ]
                        }
                    );
                }
            };
        })
        .fail(function(jqXHR, textStatus) {
            bootbox.alert('Gagal mengambil data Penerimaan Darah');
        })
        .always(function() {
        });
    }

    function rmFormater(noRm) {
        length = noRm.length;

        result = '';
        for (i = length; i < 8; i++) {
            result += '0';
        }

        return result + noRm;
    }

    // LOAD DATA ON RM KEYDOWN
    // function loadDataPasien(val,dontloadpoli) {
    //     $.ajax({
    //         url: "<?php echo site_url('registrasi/reg_rawat_jalan/loadDataPasien') ?>",
    //         type: 'post',
    //         data: {key: val},
    //         dataType: 'json',
    //         beforeSend: function () {
    //             showLoadingNotification("Sedang memproses data. Mohon tunggu..");
    //         },
    //         error: function(xhr, status) {
    //             bootbox.alert('No. RM tidak ditemukan');
    //             getRm = $("#inputCariNoRm").val();
    //             newVal = setRmSeparator(getRm);
    //             $("#inputCariNoRm").val(newVal);
    //             $("#inputCariNoRm").focus();
    //         },
    //         success: function(str) {
    //             if (str != '') {
    //                 bootbox.alert('Nomor RM '+str["norm"]+' Nama Pasien : '+str['nama'], function(event) {
    //                     getRm = str['norm'];
    //                     newVal = setRmSeparator(getRm);

    //                     $('#inputCariNoRm').val(newVal);
    //                     $('#inputNamaPasien').val(str['nama']);
    //                 });
    //             } else {
    //                 bootbox.alert('Nomor RM tidak ditemukan', function(event) {
    //                     // getRm = $("#inputCariNoRm").val();

    //                     // var pad = "00000000";
    //                     // var paddedRm = pad.substring(0, pad.length - getRm.length) + getRm

    //                     // newVal = setRmSeparator(paddedRm);
    //                     newVal = '';
    //                     $("#inputCariNoRm").val(newVal);
    //                     $('#inputCariNoRm').focus();
    //                     $('#inputNamaPasien').val('');
    //                 });
    //             }
    //         },
    //         complete: function () {
    //             hideLoadingNotification();
    //         }
    //     })
    // }

    function disableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = true;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = true;
        }
        var elmSelect2 = $("div[id^=s2id]");
        if (elmSelect2.length) {
            elmSelect2.each(function() {
                $(this).select2('enable',false);
            });
        }
    }

    function enableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = false;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = false;
        }
        var elmSelect2 = $("div[id^=s2id]");
        if (elmSelect2.length) {
            elmSelect2.each(function() {
                $(this).select2('enable',true);
            });
        }
    }
</script>
<script type="text/css" src="<?php echo base_url() ?>assets/css/global/global-function.css"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>