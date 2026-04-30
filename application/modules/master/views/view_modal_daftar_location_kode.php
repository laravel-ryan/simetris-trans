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
    #spanTengah {
        padding-top: 320px;
        text-align: center;
    }
    @media (max-width: 767px) {
        #spanTengah {
            padding-top: 0px;
        }
    }
    button.inputPeserta {
        white-space: nowrap;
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

    .modal-medium-width{
        width: 850px !important;
        /* must be half of the width */
        margin-left: -425px;
    }
    #myModalCariPasien table span.add-on {
        margin-top: 5px !important;
    }
    .nowrap {
        white-space: nowrap;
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
    div.row-fluid div.fit-content-height {
        min-height: 0px;
    }
</style>
<div id="mdlDaftarLocKode" class="modal hide fade modal-small-width" tabindex="-1" role="dialog" aria-labelledby="mdlDaftarLocKodeLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlDaftarLocKodeLabel">Location Code</h3>
    </div>
    <div class="modal-body">
        <form id="frmLocKode" method="POST" action="#" class="form-inline">
            <div class="inputContainer">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="locKodeKodeUnit">Kode</label>
                    </span>
                    <input id="locKodeKodeUnit" type="text" name="lockodekodeunit" disabled>
                </div>
            </div>
            <div class="inputContainer">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="locKodeNamaUnit">Satuan Kerja</label>
                    </span>
                    <input id="locKodeNamaUnit" type="text" name="lockodenamaunit" disabled>
                </div>
            </div>
            <div class="inputContainer">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="locKodeNamaPegawai">Pimpinan</label>
                    </span>
                    <input id="locKodeNamaPegawai" type="text" name="lockodenamapegawai" disabled>
                </div>
            </div>
        </form>
        <div class="row-fluid well">
            <div class="row-fluid">
                <div class="row-fluid wrapper-judul">
                    <div class="span6">
                        <!-- <h4 class="judul">Location Kode</h4> -->
                    </div>
                    <div class="span6">
                        <div class="btn-group right" style="margin-top: 6px; ">
                            <button type="button" id="btnSimpanLocKode" class="btn btn-success"><i class="fa fa-lg fa-save"></i>&nbsp&nbspSimpan</button>
                            <button type="button" id="btnTambahLocKode" class="btn btn-primary"><i class="fa fa-lg fa-plus"></i> Tambah</button>
                            <button type="button" id="btnHapusLocKode" class="btn btn-danger"><i class="fa fa-lg fa-trash"></i> Hapus</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row-fluid">
                <div style="position: relative">
                    <div id="tblLoadingAnimationLocationKode" class="small-spinner" style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
                </div>
                <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
                    <table id="tblLocationKode">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Location Kode</th>
                            </tr>
                        </thead>
                        <tbody id="tbdLocationKode"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <div id="containerBtnAksiLocationKode">
            <button id="btnBatalLocationKode" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
        </div>
    </div>
</div> <!--END OF MODAL-->

<script type="text/javascript">
    $(document).ready(function () {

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
        var dataSet = [];

        var tblLocationKode = $('#tblLocationKode').DataTable({
            autoWidth: true,
            scrollY: "320px",
            scrollX: false,
            paging: false,
            dom: 't',
            data: dataSet,
            columns: [
                {data: null, name: "no", className: 'col-center nowrap', width:'30px'},
                {data: "locKode", name: "locKode", className: 'col-center nowrap'},
            ],
            rowCallback: function (row, data, index) {
                var no = index + 1;
                $(row).find('td:eq(0)').html(no);
            }
        });

        $('#btnSimpanLocKode').on('click', function() {
            var strLocKode = "";
            var pertama = 0;
            for (var i=1;i<counter;i++) {
                if ($('#inputNewBarcode' + i).length && $('#inputNewBarcode' + i).val() != "") {
                    if(pertama==0) {
                        strLocKode += $('#inputNewBarcode' + i).val();
                        pertama = 1;
                    } else {
                        strLocKode += "|";
                        strLocKode += $('#inputNewBarcode' + i).val();
                    }
                }
            }
            console.log(strLocKode);
            $('#locKode').val(strLocKode);
            $('#mdlDaftarLocKode').modal('hide');
        });

        var counter = 1;
        var currentIndex = '';
        $('#btnTambahLocKode').on('click', function() {
            tblLocationKode.row.add({
                locKode: '<input id="inputNewBarcode' + counter + '" type="text" name="inputNewBarcode' + counter + '" class="input-small">',
            }).draw(false);

            var idInput = counter;
            $('#inputNewBarcode' + idInput).click();
            $('#inputNewBarcode' + idInput).focus();

            counter++;
        });

        $('#btnHapusLocKode').on('click', function() {
            tblLocationKode.row(currentTr).remove().draw(false);
        });

        var currentTr;
        $(document).on('click', '#tblLocationKode tr', function () {
            $('.selected').removeClass('selected');
            $(this).toggleClass('selected');
            currentIndex = tblLocationKode.row(this).index();
            currentTr = $(this);
            var rowData = tblLocationKode.row(currentTr).data();
            var idKirim = rowData.idKirim;
            var idKantongBaru = rowData.idKantongBaru;
        });

        $(document).on('shown', '#mdlDaftarLocKode', function () {
            // dataSet = [];
            tblLocationKode.clear().draw();
            $('#locKodeKodeUnit').val($('#inputKode').val());
            $('#locKodeNamaUnit').val($('#inputNama').val());
            $('#locKodeNamaPegawai').val($('#namaPegawai').val());
            var strLocKode = $('#locKode').val();
            if(strLocKode) {
                var arrLocKode = strLocKode.split("|");
                for (var i=0; i<arrLocKode.length; i++) {
                    // temp = {"locKode":arrLocKode[i]};
                    // dataSet[i] = temp;
                    tblLocationKode.row.add({
                        locKode: '<input id="inputNewBarcode' + counter + '" type="text" name="inputNewBarcode' + counter + '" class="input-small" value="' + arrLocKode[i] + '">',
                    }).draw(false);
                    counter++;
                }
                console.log(arrLocKode.length);
            }
            // tblLocationKode.clear().rows.add(dataSet).draw()
            tblLocationKode.columns.adjust();
        });
    });
</script>
<script type="text/css" src="<?php echo base_url() ?>assets/css/global/global-function.css"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>