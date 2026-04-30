<style>
    .uppercase {
        text-transform: uppercase;
    }
    body {
        /*padding-bottom: 10px;*/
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
    .add-on {
        margin-top: 0px !important;
    }
    table.frm-container tr td:first-child {
        width: 120px;
    }
    .input-date {
        width: 59px;
    }
    /**********************
     * Styles for DataTable
     **********************/
    .ui-widget-header {
        font-weight: normal;
    }
    table.dataTable tr.odd td.sorting_1,
    table.dataTable tr.even td.sorting_1{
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
    .dataTables_length select{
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
    /*table.dataTable tr.selectedRow {
        background-color: #0088CC;
    }*/
    .selected {
      background: #9E9E9E !important;
    }

    tbody tr:not(.selected):hover {
      cursor: pointer !important;
      background: #DCDCDC !important;
    }
    /*****END OF DATATABLE\'S STYLE***/

    .modal-medium-width{
        width: 850px !important;
        /* must be half of the width */
        margin-left: -425px;
    }

    .input-prepend .left-col {
        width: 140px;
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
    input[type="text"].volumeLabuDarahManualMasked{
        text-align: right;
    }
</style>

<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;">UPTD - TRANSAKSI PENERIMAAN PENGOLAHAN</span>
</div>

<div class="row-fluid">
    <div class="btn-group">
        <button type="button" id="btnCari" class="btn btn-info"><i class="fa fa-lg fa-search"></i>&nbsp&nbspCari</button>
        <button type="button" id="btnTambahBaru" class="btn btn-primary"><i class="fa fa-lg fa-plus"></i>&nbsp&nbspTambah Baru</button>
        <button type="button" id="btnSimpan" class="btn btn-success" disabled><i class="fa fa-lg fa-save"></i>&nbsp&nbspSimpan</button>
        <button type="button" id="btnUbah" class="btn btn-warning" disabled><i class="fa fa-lg fa-edit"></i>&nbsp&nbspUbah</button>
        <button type="button" id="btnBatal" class="btn btn-danger" disabled><i class="fa fa-lg fa-times"></i>&nbsp&nbspBatal</button>
        <button type="button" id="btnDownload" class="btn btn-primary"><i class="fa fa-lg fa-download"></i>&nbsp&nbspDownload</button>
    </div>
</div>

<div class="row-fluid well">
    <div class="row-fluid">
        <div class="span4">
            <form id="frmPenerimaan" class="form-inline">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputTanggalPenerimaan">Tanggal Penerimaan</label>
                    </span>
                    <input id="inputTanggalPenerimaan" type="text" name="tanggalPenerimaan" class="input-medium" readonly>
                    <input id="hiddenIdKirim" type="hidden" name="hiddenIdKirim" class="input-medium" readonly>
                    <input id="hiddenIdKantongBaru" type="hidden" name="hiddenIdKantongBaru" class="input-medium" readonly>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputJamPenerimaan">Jam Penerimaan</label>
                    </span>
                    <input id="inputJamPenerimaan" type="text" name="jamPenerimaan" class="input-medium" readonly>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputNoRegistrasiPenerimaan">No. Registrasi Penerimaan</label>
                    </span>
                    <input id="inputNoRegistrasiPenerimaan" type="text" name="noRegistrasiPenerimaan" class="input-medium" readonly>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputPetugasPenerima">Petugas Penerima</label>
                    </span>
                    <select id="inputPetugasPenerima" type="text" name="selectpegawai" disabled>
                        <?php
                        echo '<option value="">...</option>';
                        foreach ($namapegawai->result() as $row) {
                            echo '<option value="'.$row->KODE.'">'.$row->MPG_GELAR_DEPAN;
                            if ($row->MPG_GELAR_DEPAN != NULL) {
                                echo ' ';
                            }
                            echo $row->MPG_NAMA.' '.$row->MPG_GELAR_BELAKANG.' - '.$row->MPG_NIP.'</option>';
                        }
                        ?>
                    </select>
                </div>
            </form>
        </div>
        <div class="span5">
        </div>
        <div class="span3">
            <!-- <button type="hidden" id="temptambah" class="btn btn-primary">Tambah</button><br> -->
            <!-- <input id="tempload" type="text" name="tempload"> -->
        </div>
    </div>
</div>
<div class="row-fluid well">
    <div class="row-fluid">
        <div class="row-fluid wrapper-judul">
            <div class="span7">
                <h4 class="judul">DATA KANTONG DARAH DITERIMA HARI INI</h4>
            </div>
            <div class="span5">
                <div class="btn-group right" style="margin-top: 6px; ">
                    <button type="button" id="btnTambahKantong" class="btn btn-primary"><i class="fa fa-lg fa-plus"></i> Tambah</button>
                    <button type="button" id="btnReloadKantong" class="btn btn-success"><i class="fa fa-lg fa-refresh"></i> Muat Ulang</button>
                    <button type="button" id="btnHapusKantong" class="btn btn-danger"><i class="fa fa-lg fa-trash"></i> Hapus</button>
                </div>
            </div>
        </div>
    </div>
    <div class="row-fluid">
        <form id="frmSimpanTerimaKantong">
            <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
                <table id="tblDaftarKantongDarah">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>No. <i>Barcode</i></th>
                            <th>No. Kantong Darah</th>
                            <th>Golongan Darah</th>
                            <th>Jenis Komponen Darah</th>
                            <th>Jenis Kantong</th>
                            <th>Volume Darah (ml)</th>
                            <th>Kondisi Kantong</th>
                            <th>Suhu Kantong Darah (<sup>o</sup>C)</th>
                        </tr>
                    </thead>
                    <tbody id="tbdDaftarKantongDarah"></tbody>
                </table>
            </div>
        </form>
    </div>
</div>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false" data-default-loading-modal="">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="loading-notif" class="label label-important">Sedang memproses data. Mohon tunggu.</span>
    </div>
</div>

<?php $this->load->view('uptd/view_modal_cari_kantong_terima'); ?>

<script type="text/javascript">
    $(document).ready(function () {
        $('.integer-masked').inputmask('integer');
        var _optionsJenisDarah = null;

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

        function initFormOlahDarah() {
            clearFields('frmPenerimaan');
            resetValidationForm('frmPenerimaan');
            tblDaftarKantongDarah.clear().draw();
        }

        var tblDaftarKantongDarah = $('#tblDaftarKantongDarah').DataTable({
            autoWidth: true,
            scrollY: "320px",
            scrollX: false,
            paging: false,
            dom: 't',
            ajax: {
                url: '<?php echo site_url('uptd/trans_penerimaan_pengolahan/loadKantongTerimaHariIni'); ?>',
                type: 'post',
            },
            columns: [
                {data: null, name: "no", className: 'col-right nowrap'},
                {data: "noBarcode", name: "noBarcode", className: 'col-center nowrap'},
                {data: "noKantong", name: "noKantong", className: 'col-center nowrap'},
                {data: "namaGolonganDarah", name: "namaGolonganDarah", className: 'col-center nowrap'},
                {data: "namaJenisDarah", name: "namaJenisDarah", className: 'col-center nowrap'},
                {data: "namaJenisKantong", name: "namaJenisKantong", className: 'col-center nowrap'},
                {data: "namaVolumeLabu", name: "namaVolumeLabu", className: 'col-center nowrap'},
                {data: "namaKondisiKemasanTerima", name: "namaKondisiKemasanTerima", className: 'col-center nowrap'},
                {data: "suhuKemasanTerima", name: "suhuKemasanTerima", className: 'col-center nowrap'},
                {data: "idKirim", name: "idKirim", visible: false},
            ],
            rowCallback: function (row, data, index) {
                var no = index + 1;
                $(row).find('td:eq(0)').html(no);
            }
        });

        $('#btnCari').on('click', function() {
            $('#mdlCariKantongKirim').modal('show');
        });

        $('#btnSimpan').on('click', function() {
            if($('#inputPetugasPenerima').val()) {
                var barcode;
                var kodePetugasTerima = $('#inputPetugasPenerima').val();
                var kondisiTerima;
                var suhuTerima;
                var simpan;
                $('#loading').show();
                for (var i=1;i<counter;i++) {
                    if ($('#inputNewBarcode' + i).length && $('#inputNewBarcode' + i).prop('disabled')) {
                        barcode = $('#inputNewBarcode' + i).val();
                        if ($('#radioKondisiKemasanTerimaBaik' + i).prop('checked')) {
                            kondisiTerima = '1';
                        } else if ($('#radioKondisiKemasanTerimaRusak' + i).prop('checked')){
                            kondisiTerima = '2';
                        }
                        suhuTerima = $('#inputSuhuKemasanTerima' + i).val();
                        simpan = 1;
                        $.ajax({
                            url: "<?php echo site_url('uptd/trans_penerimaan_pengolahan/simpan'); ?>",
                            type: "post",
                            data: {barcode:barcode,kodePetugasTerima:kodePetugasTerima,kondisiTerima:kondisiTerima,suhuTerima:suhuTerima},
                            success: function (response){
                                $('#btnReloadKantong').click();
                                toastr.success('Kantong dengan barcode: ' + barcode + ' berhasil disimpan.');
                            }
                        });
                    }
                }
                if (!simpan) {
                    toastr.error('Tidak ada data yang akan disimpan.');
                }
                $('#loading').hide();
            } else {
                toastr.error('Harap masukkan petugas penerima.');
            }
        });

        $('#btnTambahBaru').on('click', function() {
            $('#btnTambahKantong').click();
        });

        $('#btnUbah').on('click', function() {
            $('#btnUbah').prop('disabled', true);
            $('#btnSimpan').prop('disabled', false);
            $('#inputPetugasPenerima').prop('disabled', false);
            // toastr.error(counter);
            var rowData = tblDaftarKantongDarah.row(currentTr).data();
            var idKirim = rowData.idKirim;
            var kodePegawaiTerima = rowData.kodePegawaiTerima;
            var noBarcode = rowData.noBarcode;
            var noKantong = rowData.noKantong;
            var namaGolonganDarah = rowData.namaGolonganDarah;
            var namaJenisDarah = rowData.namaJenisDarah;
            var namaJenisKantong = rowData.namaJenisKantong;
            var namaVolumeLabu = rowData.namaVolumeLabu;
            var kondisiKemasanTerima = rowData.kondisiKemasanTerima;
            var suhuKemasanTerima = rowData.suhuKemasanTerima;
            var baik;
            var rusak;
            if (kondisiKemasanTerima == '1') {
                baik = 'checked';
            } else if (kondisiKemasanTerima == '2') {
                rusak = 'checked';
            }
            tblDaftarKantongDarah.row(currentIndex).data({
                noBarcode: '<input id="inputNewBarcode' + counter + '" type="text" value="' + noBarcode + '" name="inputNewBarcode' + counter + '" class="input-small" disabled>',
                noKantong: noKantong,
                namaGolonganDarah: namaGolonganDarah,
                namaJenisDarah: namaJenisDarah,
                namaJenisKantong: namaJenisKantong,
                namaVolumeLabu: namaVolumeLabu,
                namaKondisiKemasanTerima: '<input id="radioKondisiKemasanTerimaBaik' + counter + '" type="radio" name="kondisiKemasanTerima' + counter + '" value="1" ' + baik + '>&nbspBaik&nbsp&nbsp&nbsp<input id="radioKondisiKemasanTerimaRusak' + counter + '" type="radio" name="kondisiKemasanTerima' + counter + '" value="2" ' + rusak + '>&nbspRusak',
                suhuKemasanTerima : '<input id="inputSuhuKemasanTerima' + counter + '" type="text" name="suhuKemasanTerima' + counter + '" class="input-small">',
                idKirim: idKirim,
                idKantongBaru: counter
            }).draw(false);
            $('#inputSuhuKemasanTerima' + counter).val(suhuKemasanTerima);
            counter++;
            // toastr.error(counter);
        });

        $('#btnBatal').on('click', function() {
            bootbox.confirm('Perubahan belum disimpan. Apakah Anda yakin akan membatalkan?', function(result) {
                if(result == true) {
                    $('#btnReloadKantong').click();
                }
            });
        });

        $('#btnDownload').on('click', function() {
           var urldownload = "<?php echo site_url('uptd/trans_penerimaan_pengolahan/exportExcel') ?>";
            $.fileDownload(urldownload, {
                preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
                failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>"
            });
            return false;
        });

        var counter = 1;
        var currentIndex = '';
        $('#btnTambahKantong').on('click', function() {
            $('#btnBatal').prop('disabled', false);
            $('#btnSimpan').prop('disabled', false);
            tblDaftarKantongDarah.row.add({
                noBarcode: '<input id="inputNewBarcode' + counter + '" type="text" name="inputNewBarcode' + counter + '" class="input-small">',
                noKantong: null,
                namaGolonganDarah: null,
                namaJenisDarah: null,
                namaJenisKantong: null,
                namaVolumeLabu: null,
                namaKondisiKemasanTerima: '<input id="radioKondisiKemasanTerimaBaik' + counter + '" type="radio" name="kondisiKemasanTerima' + counter + '" value="1" checked disabled>&nbspBaik&nbsp&nbsp&nbsp<input id="radioKondisiKemasanTerimaRusak' + counter + '" type="radio" name="kondisiKemasanTerima' + counter + '" value="2" disabled>&nbspRusak',
                suhuKemasanTerima : '<input id="inputSuhuKemasanTerima' + counter + '" type="text" name="suhuKemasanTerima' + counter + '" class="input-small" disabled>',
                idKirim: null,
                idKantongBaru: counter
            }).draw(false);
            var idInput = counter;
            $('#inputNewBarcode' + idInput).inputmask({
                mask: "9",
                repeat: "10",
                oncomplete: function (e) {
                    var $this = $(this);
                    var noBarcode = $this.val();
                    $.ajax({
                        url: "<?php echo site_url('uptd/trans_penerimaan_pengolahan/loadDetailByNoBarcode'); ?>",
                        type: "post",
                        dataType: 'json',
                        data: {noBarcode:noBarcode},
                        success: function (response) {
                            if(response){
                                tblDaftarKantongDarah.row(currentIndex).data({
                                    noBarcode: '<input id="inputNewBarcode' + idInput + '" type="text" value="' + response['noBarcode'] + '" name="inputNewBarcode' + idInput + '" class="input-small" disabled>',
                                    noKantong: response['noKantong'],
                                    namaGolonganDarah: response['namaGolonganDarah'],
                                    namaJenisDarah: response['namaJenisDarah'],
                                    namaJenisKantong: response['namaJenisKantong'],
                                    namaVolumeLabu: response['namaVolumeLabu'],
                                    namaKondisiKemasanTerima: '<input id="radioKondisiKemasanTerimaBaik' + idInput + '" type="radio" name="kondisiKemasanTerima' + idInput + '" value="1" checked>&nbspBaik&nbsp&nbsp&nbsp<input id="radioKondisiKemasanTerimaRusak' + idInput + '" type="radio" name="kondisiKemasanTerima' + idInput + '" value="2">&nbspRusak',
                                    suhuKemasanTerima : '<input id="inputSuhuKemasanTerima' + idInput + '" type="text" name="suhuKemasanTerima' + idInput + '" class="input-small">',
                                    idKirim: response['idKirim'],
                                    idKantongBaru: idInput
                                }).draw(false);
                            } else {
                                toastr.error('Kantong tidak ditemukan atau sudah diterima.');
                            }
                        }
                    });
                },
                onKeyDown: function (event, buffer, caretPos, opts) {
                    var $this = $(this);
                    var noBarcode = $this.val();
                    if (event.keyCode == '13') {
                        if (noBarcode) {
                            $.ajax({
                                url: "<?php echo site_url('uptd/trans_penerimaan_pengolahan/loadDetailByNoBarcode'); ?>",
                                type: "post",
                                dataType: 'json',
                                data: {noBarcode:noBarcode},
                                success: function (response) {
                                    if(response){
                                        tblDaftarKantongDarah.row(currentIndex).data({
                                            noBarcode: '<input id="inputNewBarcode' + idInput + '" type="text" value="' + response['noBarcode'] + '" name="inputNewBarcode' + idInput + '" class="input-small" disabled>',
                                            noKantong: response['noKantong'],
                                            namaGolonganDarah: response['namaGolonganDarah'],
                                            namaJenisDarah: response['namaJenisDarah'],
                                            namaJenisKantong: response['namaJenisKantong'],
                                            namaVolumeLabu: response['namaVolumeLabu'],
                                            namaKondisiKemasanTerima: '<input id="radioKondisiKemasanTerimaBaik' + idInput + '" type="radio" name="kondisiKemasanTerima' + idInput + '" value="1" checked>&nbspBaik&nbsp&nbsp&nbsp<input id="radioKondisiKemasanTerimaRusak' + idInput + '" type="radio" name="kondisiKemasanTerima' + idInput + '" value="2">&nbspRusak',
                                            suhuKemasanTerima : '<input id="inputSuhuKemasanTerima' + idInput + '" type="text" name="suhuKemasanTerima' + idInput + '" class="input-small">',
                                            idKirim: response['idKirim'],
                                            idKantongBaru: idInput
                                        }).draw(false);
                                    } else {
                                        toastr.error('Kantong tidak ditemukan atau sudah diterima.');
                                    }
                                }
                            });
                        }
                    }
                }
            });
            $('#inputNewBarcode' + idInput).click();
            $('#inputNewBarcode' + idInput).focus();

            counter++;
        });

        $('#btnReloadKantong').on('click', function() {
            $('#btnBatal').prop('disabled', true);
            $('#btnSimpan').prop('disabled', true);
            $('#inputPetugasPenerima').val('');
            $('#inputPetugasPenerima').prop('disabled', true);
            $('#loading').show();
            tblDaftarKantongDarah.ajax.reload(function (response) {
                if (!response.status) {
                    toastr.error(response.msg);
                }
                $('#loading').hide();
            });
        });

        $('#btnHapusKantong').on('click', function() {
            if ($('#hiddenIdKantongBaru').val() == '' && $('#hiddenIdKirim').val() == '') {
                toastr.error('Pilih dahulu kantong yang akan dibatalkan proses terima.');
            }
            else if ($('#hiddenIdKantongBaru').val() == '') {
                bootbox.confirm('Apakah Anda yakin akan menghapus kantong ini?', function(result) {
                    if(result == true) {
                        var idKirim = $('#hiddenIdKirim').val();
                        $.ajax({
                            url: "<?php echo site_url('uptd/trans_penerimaan_pengolahan/batalKantongByIdKirim'); ?>",
                            type: "post",
                            data: {idKirim:idKirim},
                            success: function (response){
                                toastr.success('Kantong berhasil dibatalkan.');
                                $('#hiddenIdKirim').val('');
                                $('#btnReloadKantong').click();
                                $('#btnUbah').prop('disabled', true);
                            }
                        });
                    }
                });
            } else if ($('#hiddenIdKirim').val() == '') {
                tblDaftarKantongDarah.row(currentTr).remove().draw(false);
            } else {
                bootbox.confirm('Kantong ini belum tersimpan. Apakah Anda yakin akan menghapus?', function(result) {
                    if(result == true) {
                        tblDaftarKantongDarah.row(currentTr).remove().draw(false);
                        toastr.success('Kantong berhasil dihapus.');
                    }
                });
            }
        });

        var currentTr;
        $(document).on('click', '#tblDaftarKantongDarah tr', function () {
            $('.selected').removeClass('selected');
            $(this).toggleClass('selected');
            currentIndex = tblDaftarKantongDarah.row(this).index();
            currentTr = $(this);
            var rowData = tblDaftarKantongDarah.row(currentTr).data();
            var idKirim = rowData.idKirim;
            var idKantongBaru = rowData.idKantongBaru;
            if(idKirim) {
                if(idKantongBaru) {
                    $('#btnUbah').prop('disabled',true);
                    $('#inputPetugasPenerima').prop('disabled',false);
                } else {
                    $.ajax({
                        url: "<?php echo site_url('uptd/trans_penerimaan_pengolahan/loadDetailByIdKirim'); ?>",
                        type: "post",
                        dataType: 'json',
                        data: {idKirim:idKirim},
                        success: function (response){
                            $('#inputTanggalPenerimaan').val(response['tanggalTerima']);
                            $('#inputJamPenerimaan').val(response['jamTerima']);
                            $('#inputNoRegistrasiPenerimaan').val(response['idTerima']);
                            // $('#hiddenIdKirim').val(response['idKirim']);
                            $('#btnUbah').prop('disabled',false);
                            $('#inputPetugasPenerima').val(response['kodePegawaiTerima']);
                            $('#inputPetugasPenerima').prop('disabled',true);
                        }
                    }); 
                }
            } else {
                $('#btnUbah').prop('disabled',true);
                $('#inputPetugasPenerima').prop('disabled',false);
                $('#inputTanggalPenerimaan').val('');
                $('#inputJamPenerimaan').val('');
                $('#inputNoRegistrasiPenerimaan').val('');
            }
            $('#hiddenIdKirim').val(idKirim);
            $('#hiddenIdKantongBaru').val(idKantongBaru);
        });

        $(document).on('click', '#tblHasilCariKantongKirim tr', function () {
            var tr = $(this);
            var rowData = tblHasilCariKantongKirim.row(tr).data();
            var noBarcode = rowData.noBarcode;
            $('#loading').show();
            $.ajax({
                url: "<?php echo site_url('uptd/trans_penerimaan_pengolahan/loadDetailByNoBarcode'); ?>",
                type: "post",
                dataType: 'json',
                data: {noBarcode:noBarcode},
                success: function (response) {
                    if(response){
                        tblDaftarKantongDarah.row.add({
                            noBarcode: '<input id="inputNewBarcode' + counter + '" type="text" value="' + response['noBarcode'] + '" name="inputNewBarcode' + counter + '" class="input-small" disabled>',
                            noKantong: response['noKantong'],
                            namaGolonganDarah: response['namaGolonganDarah'],
                            namaJenisDarah: response['namaJenisDarah'],
                            namaJenisKantong: response['namaJenisKantong'],
                            namaVolumeLabu: response['namaVolumeLabu'],
                            namaKondisiKemasanTerima: '<input id="radioKondisiKemasanTerimaBaik' + counter + '" type="radio" name="kondisiKemasanTerima' + counter + '" value="1" checked>&nbspBaik&nbsp&nbsp&nbsp<input id="radioKondisiKemasanTerimaRusak' + counter + '" type="radio" name="kondisiKemasanTerima' + counter + '" value="2">&nbspRusak',
                            suhuKemasanTerima : '<input id="inputSuhuKemasanTerima' + counter + '" type="text" name="suhuKemasanTerima' + counter + '" class="input-small">',
                            idKirim: response['idKirim'],
                            idKantongBaru: counter
                        }).draw(false);
                        $('#btnSimpan').prop('disabled', false);
                        $('#inputPetugasPenerima').prop('disabled', false);
                        $('#tempload').val(counter);
                        $('#mdlCariKantongKirim').modal('hide');
                        counter++;
                    } else {
                        toastr.error('Kantong tidak ditemukan atau sudah diterima.');
                    }
                }
            });
            $('#loading').hide();
        });

        $('#temptambah').on('click', function() {
            // var idKirim = '11';
            // $.ajax({
            //     url: "<?php //echo site_url('uptd/trans_penerimaan_pengolahan/simpanTemp'); ?>",
            //     type: "post",
            //     // data: {idKirim:idKirim},
            //     success: function (str){
            //     }
            // });

            // var rowData = tblDaftarKantongDarah.row(4).data();
            // $('#tempload').val(rowData.noBarcode);

            // if ($('#inputNewBarcode' + '1').length ) {
            //     $('#tempload').val($('#inputNewBarcode' + '1').prop('disabled'));
            // }
        });

        // window init
        initFormOlahDarah();
        $('.date-masked').inputmask('d-m-y');
        $('.date-masked').val(getServerDate());
        $('.date').datetimepicker({
            format: 'dd-MM-yyyy',
            pickTime: false,
            autoclose: true
        });

    }); // end of document ready
</script>
<script type="text/css" src="<?php echo base_url() ?>assets/css/global/global-function.css"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>