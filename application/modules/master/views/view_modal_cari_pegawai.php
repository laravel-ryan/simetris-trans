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
<div id="mdlCariPegawai" class="modal hide fade modal-medium-width" tabindex="-1" role="dialog" aria-labelledby="mdlCariPegawaiLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlCariPegawaiLabel">Cari Pegawai</h3>
    </div>
    <div class="modal-body">
        <form id="frmCariPegawai" method="POST" action="#" class="form-inline">
            <div class="inputContainer">
                <input type="checkbox" id="cbCariKode" name="cbCariKode">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputCariKode">Kode Pegawai</label>
                    </span>
                    <input id="inputCariKode" type="text" name="cariKode">
                </div>
            </div>
            <div class="inputContainer">
                <input type="checkbox" id="cbCariNama" name="cbCariNama">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputCariNama">Nama</label>
                    </span>
                    <input id="inputCariNama" type="text" name="cariNama">
                </div>
            </div>
            <div class="inputContainer">
                <input type="checkbox" id="cbCariNIP" name="cbCariNIP">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputCariNIP">NIP</label>
                    </span>
                    <input id="inputCariNIP" type="text" name="cariNIP">
                </div>
            </div>
            <div class="inputContainer">
                <input type="checkbox" id="cbCariHandkey" name="cbCariHandkey">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputCariHandkey">Pin Handkey</label>
                    </span>
                    <input id="inputCariHandkey" type="text" name="cariHandkey">
                </div>
            </div>
        </form>
        <div class="row-fluid well">
            <div class="row-fluid">
                <div class="row-fluid wrapper-judul">
                    <div class="span6">
                        <h4 class="judul">HASIL PENCARIAN</h4>
                    </div>
                    <div class="span6">
                        <div class="btn-group right" style="margin-top: 6px; ">
                            <button type="button" id="btnSubmitCariPegawai" class="btn btn-success"><i class="fa fa-lg fa-search"></i> Cari</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row-fluid">
                <div style="position: relative">
                    <div id="tblLoadingAnimationHasilCariPegawai" class="small-spinner" style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
                </div>
                <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
                    <table id="tblHasilCariPegawai">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kode Pegawai</th>
                                <th>NIP</th>
                                <th>Pin Handkey</th>
                                <th>Nama</th>
                            </tr>
                        </thead>
                        <tbody id="tbdHasilCariPegawai"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <div id="containerBtnAksiCariPegawai">
            <button id="btnBatalCariPegawai" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
        </div>
    </div>
</div> <!--END OF MODAL-->

<script type="text/javascript">
    $(document).ready(function () {

        // set to global variable
        window.$tblHasilCariPegawai = $('#tblHasilCariPegawai').DataTable({
            scrollY: "400px",
            scrollX: false,
            //scrollCollapse: true,
            paging: false,
            dom: 't',
            ajax: {
                url: '<?php echo site_url('master/mst_unit/get_nama_pegawai'); ?>',
                type: 'post',
                data: function () {
                    return $('#frmCariPegawai').serializeObject();
                }
            },
            columns: [
                {data: null, name: "no", className: 'col-center', width:'20px'},
                {data: "KODE", className: 'col-center', width:'60px'},
                {data: "NIP", className: 'col-center', width:'120px'},
                {data: "HANDKEY", className: 'col-center', width:'60px'},
                {data: "NAMA", width:'240px'}
            ],
            rowCallback: function (row, data, index) {
                var no = index + 1;
                $(row).find('td:eq(0)').html(no);
            }
        });

        $(document).on('shown', '#mdlCariPegawai', function () {
            $tblHasilCariPegawai.columns.adjust();
        });

        $(document).on('hidden', '#mdlCariPegawai', function () {
            $tblHasilCariPegawai.clear().draw();
            $('#cbCariKode').prop('checked', false);
            $('#cbCariNIP').prop('checked', false);
            $('#cbCariHandkey').prop('checked', false);
            $('#cbCariNama').prop('checked', false);
            $('#inputCariKode').val("");
            $('#inputCariNIP').val("");
            $('#inputCariHandkey').val("");
            $('#inputCariNama').val("");
        });

        $(document).on('click', '#btnSubmitCariPegawai', function () {
            $('#tblLoadingAnimationHasilCariPegawai').show();
            $tblHasilCariPegawai.ajax.reload(function (response) {
                if (!response.status) {
                    toastr.error(response.msg);
                }
                $('#tblLoadingAnimationHasilCariPegawai').hide();
            });
        });

        $('#frmCariPegawai').find('input, select, textarea').each(function () {
            var $this = $(this);

            if ($this.is('[type="checkbox"]')) {
                $this.on('change', function () {
                    if ($this.is(':checked')) {
                        $this.next().find('input').focus();
                    } else {
                        $this.next().find('input').not('.date-masked').val('');
                    }
                });
            } else {
                $this.on('focus', function () {
                    $this.closest('div.inputContainer').find('[type="checkbox"]').prop('checked', true);
                });

                $this.on('keydown', function (e) {
                    if (e.keyCode == 13) {
                        $('#btnSubmitCariPegawai').click();
                    }
                });
            }
        });
    });
</script>