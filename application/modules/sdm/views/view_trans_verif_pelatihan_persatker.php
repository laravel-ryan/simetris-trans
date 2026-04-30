<style>
        .tanggal_cari {
                width:60px;
        }
        .modal-extra-width {
                width: 1250px !important;
                /* must be half of the width */
                margin-left: -625px;
        }
        .modal-medium-width{
                width: 850px !important;
                /* must be half of the width */
                margin-left: -425px;
        }        
        .modal-single-col {
                width: 574px !important;
                /* must be half of the width */
                margin-left: -287px;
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
                width: 140px;
                text-align: right;
                padding-right: 10px;
        }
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
        div.wrapper-judul{
                background-color: #333;
                color:#FFFFFF;
                margin: 0px;
                text-align: justify;
                /*width: 1250px;*/
                width: 100%;
        }
        h4.judul{
                display: inline-block;
                margin: 10px;
                padding: 0px;
                color: #FFFFFF;
        }
        .input-append {
                margin-top: -5px !important;
                margin-bottom: 0px !important;
        }
        .input-prepend {
                margin-bottom: 0px !important;
        }
        .input-prepend > span.add-on {
                margin-top: 0px !important;
                margin-bottom: 0px !important;
        }

        .tblFilter td:not(:first-child) {
                padding-left: 20px;
        }
        .add-on-custom-w {
                width: 100px !important;
                text-align: right !important;
        }
        .add-on-custom-w2 {
                width: 140px !important;
                text-align: right !important;
        }
        .input-date {
                width: 70px;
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
        button.viewPeserta {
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
        @media (max-width: 767px) {
                #spanTengah {
                        padding-top: 0px;
                }
        }
        /*****END OF DATATABLE\'S STYLE***/
</style>

<div class="row-fluid" style="margin-bottom: 12px;">
        <span class="blinker right">SDM - TRANSAKSI VERIFIKASI PEGAWAI PELATIHAN PER SATKER</span>
</div>
<div class="row-fluid well">
        <form id="frmFilter">
                <table class="tblFilter">
                        <tbody>
                                <tr>
                                        <td>
                                                <div class="input-prepend"><span class="add-on add-on-custom-w">Jenis Kegiatan</span>
                                                        <?php dropdownJenisKegiatanPelatihan('id="selectJenisKegiatanPelatihanFilter" name="jenisKegiatanPelatihanFilter"'); ?>
                                                </div>
                                        </td>
                                        <td>
                                                <div class="input-prepend"><span class="add-on add-on-custom-w">Jenis Pelatihan</span>
                                                        <?php dropdownJenisDiklat('id="selectJenisPelatihanFilter" name="jenisPelatihanFilter"'); ?>
                                                </div>

                                        </td>
                                        <td>
                                                <div class="input-prepend"><span class="add-on add-on-custom-w">Nama Pelatihan</span>
                                                        <input type="text" id="inputNamaPelatihanFilter" name="namaPelatihanFilter">
                                                </div>
                                        </td>
                                </tr>
                                <tr>
                                        <td>
                                                <div class="input-prepend"><span class="add-on add-on-custom-w">Bidang</span>
                                                        <?php dropdownBidangPelatihan('id="selectBidangPelatihanFilter" name="bidangPelatihanFilter"'); ?>
                                                </div>
                                        </td>
                                        <td>
                                                <div class="input-prepend"><span class="add-on add-on-custom-w">Tanggal</span>
                                                        <div id="dateTanggalAwalFilter" class="input-append date">
                                                                <input class="input-date date-masked" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAwalFilter" id="inputTanggalAwalFilter" data-placement="bottom">
                                                                <span class="add-on">
                                                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                                                </span>
                                                        </div>
                                                        <span style="margin: 0px 2px 0px 2px"></span>
                                                        <div id="dateTanggalAkhirFilter" class="input-append date">
                                                                <input class="input-date date-masked" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAkhirFilter" id="inputTanggalAkhirFilter" data-placement="bottom">
                                                                <span class="add-on">
                                                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                                                </span>
                                                        </div>
                                                </div>
                                        </td>
                                        <td>
                                        </td>
                                </tr>
                                <tr>
                                        <td>
                                                <div class="input-prepend"><span class="add-on add-on-custom-w">Sub Bidang</span>
                                                        <select id="selectSubBidangPelatihanFilter" name="subBidangPelatihanFilter">
                                                                <option value="">...</option>
                                                        </select>
                                                </div>
                                        </td>
                                        <td>
                                                <div class="input-prepend"><span class="add-on add-on-custom-w">Status Pelatihan</span>
                                                        <select id="selectStatusPelatihanFilter" name="statusPelatihanFilter"></select>
                                                </div>
                                        </td>
                                        <td style="text-align: right;">
                                                <button type="button" id="btnSubmitFilter" class="btn btn-success"><i class="fa fa-lg fa-search"></i> Cari</button>
                                        </td>
                                </tr>
                        </tbody>
                </table>
        </form>
</div>
<div id="viewPage" class="row-fluid well">
        <div class="row-fluid">
                <div class="row-fluid wrapper-judul">
                        <div class="span3">
                                <h4 class="judul"></h4>
                        </div>
                        <div class="span9">
                                <div class="btn-group right" style="margin-top: 6px; ">
                                </div>
                        </div>
                </div>
        </div>
        <div class="row-fluid">
                <!--<div id="hotContent"></div>-->
                <div style="position: relative">
                        <div class="header_caption ui-widget-header ui-corner-top"></div>
                        <div id="tblLoadingAnimation" class="small-spinner" style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
                </div>
                <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
                        <table id="tblUsulanPelatihan">
                                <thead>
                                        <tr>
                                                <th>Tanggal Mulai</th>
                                                <th>Tanggal Selesai</th>
                                                <th>Nama Pelatihan</th>
                                                <th>Jenis Kegiatan</th>
                                                <th>Jenis Diklat</th>
                                                <th>Bidang Pelatihan</th>
                                                <th>Sub Bidang Pelatihan</th>
                                                <th>Status Verif</th>
                                                <th></th>
                                        </tr>
                                </thead>
                                <tbody id="tbdUsulanPelatihan"></tbody>
                        </table>
                </div>
        </div>
</div>


<div id="mdlPesertaPelatihan" class="modal hide fade modal-extra-width" tabindex="-1" role="dialog" aria-labelledby="mdlPesertaPelatihanLabel" aria-hidden="true" data-keyboard="false">
        <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h3 id="mdlPesertaPelatihanLabel">Daftar Peserta Pelatihan</h3>
        </div>
        <div class="modal-body">
                <div class="row-fluid">
                        <!-- store transaction ID -->
                        <input type="hidden" id="hiddenTrIdPelatihan">
                        <div class="row-fluid">
                            <div class="btn-group right">
                                <button type="button" id="btnTambahPeserta" class="btn btn-primary"><i class="fa fa-lg fa-plus"></i> Tambah</button>
                            </div>
                        </div>
                        <div class="well">
                                <div class="row-fluid">
                                        <h4>Daftar Peserta Pelatihan</h4>
                                        <table id="tblListPegawaiPelatihan">
                                                <thead>
                                                        <tr>
                                                                <th>No</th>
                                                                <th>Nama Pegawai</th>
                                                                <th>NIP</th>
                                                                <th>Satuan Kerja</th>
                                                                <th>Jenis Ketenagakerjaan</th>
                                                                <th>Golongan</th>
                                                                <th>Status Verif</th>
                                                                <th>Batal</th>
                                                                <th>Tanggal Batal</th>
                                                                <th>Ket. Batal</th>
                                                        </tr>
                                                </thead>
                                                <tbody id="tbdListPegawaiPelatihan"></tbody>
                                        </table>
                                </div>
                        </div>
                </div>
        </div>
        <div class="modal-footer">
                <button class="btn btn-warning" data-dismiss="modal" aria-hidden="true">Tutup</button>
        </div>
</div> <!--END OF MODAL-->

<div id="mdlBatalVerif" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="mdlBatalVerifLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
        <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h3 id="mdlBatalVerifLabel">Batal Verif</h3>
        </div>
        <div class="modal-body">
                <form id="frmBatalVerif" method="POST" action="#">
                        <table class="tblFilter">
                                <tbody>
                                        <tr>
                                                <td>
                                                        <input type="hidden" id="hiddenTrIdPesertaBatalVerif" name="hiddenTrIdPesertaBatalVerif">
                                                        <div class="input-prepend"><span class="add-on add-on-custom-w2">Keterangan Batal</span>
                                                                <textarea id="txtKeteranganBatalVerif" name="keteranganBatalVerif" style="resize: none; height: 55px; width: 350px;" required></textarea>
                                                        </div>
                                                </td>
                                        </tr>
                                </tbody>
                        </table>
                </form>
        </div>
        <div class="modal-footer">
                <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Batal</button>
                <button id="btnSimpanBatalVerif" class="btn btn-success">Simpan</button>
        </div>
</div> <!--END OF MODAL-->

<div id="mdlBatalIkut" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="mdlBatalIkutLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
        <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h3 id="mdlBatalIkutLabel">Batal Mengikuti Pelatihan</h3>
        </div>
        <div class="modal-body">
                <form id="frmBatalIkut" method="POST" action="#">
                        <table class="tblFilter">
                                <tbody>
                                        <tr>
                                                <td>
                                                        <input type="hidden" id="hiddenTrIdPesertaBatalIkut" name="hiddenTrIdPesertaBatalIkut">
                                                        <div class="input-prepend"><span class="add-on add-on-custom-w2">Keterangan Batal</span>
                                                                <textarea id="txtKeteranganBatalIkut" name="keteranganBatalIkut" style="resize: none; height: 55px; width: 350px;" required></textarea>
                                                        </div>
                                                </td>
                                        </tr>
                                </tbody>
                        </table>
                </form>
        </div>
        <div class="modal-footer">
                <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Batal</button>
                <button id="btnSimpanBatalIkut" class="btn btn-success">Simpan</button>
        </div>
</div> <!--END OF MODAL-->

<div id="mdlCariPegawai" class="modal hide fade modal-medium-width" tabindex="-1" role="dialog" aria-labelledby="mdlCariPegawaiLabel" aria-hidden="true" data-keyboard="false">
        <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h3 id="mdlCariPegawaiLabel">Cari Pegawai</h3>
        </div>
        <div class="modal-body">
                <div class="row-fluid">        
                        <div class="well">
                                <div class="">
                                        <h4>Cari Pegawai</h4>
                                        <!-- store transaction ID -->
                                        <input type="hidden" id="hiddenTrIdPelatihanCariPegawai">
                                        <form id="frmCariPegawai">
                                                <table id="tblFilterCariDataPegawai">
                                                        <tr>
                                                                <td style="width: 20px;">
                                                                        <input type="radio" id="radNamaCariDataPegawai" name="radCariDataPegawai" value="nama" checked>
                                                                </td>
                                                                <td style="width: 100px;"><label for="radNamaCariDataPegawai">Nama</label></td>
                                                                <td>
                                                                        <input type="text" id="inputNamaCariDataPegawai" name="namaCariDataPegawai">
                                                                </td>
                                                        </tr>
                                                        <tr>
                                                                <td>
                                                                        <input type="radio" id="radNipCariDataPegawai" name="radCariDataPegawai" value="nip">
                                                                </td>
                                                                <td><label for="radNipCariDataPegawai">NIP</label></td>
                                                                <td>
                                                                        <input type="text" id="inputNipCariDataPegawai" name="nipCariDataPegawai">
                                                                </td>
                                                        </tr>
                                                        <tr>
                                                                <td colspan="2">
                                                                </td>
                                                                <td>
                                                                        <button type="button" id="btnSubmitCariDataPegawai" class="btn btn-success"><i class="fa fa-lg fa-search"></i> Cari</button>
                                                                </td>
                                                        </tr>
                                                </table>
                                        </form>
                                </div>
                                <div class="">
                                        <table id="tblCariPegawai" style="width: 100%;">
                                                <thead>
                                                        <tr>
                                                                <th>
                                                                        <input type="checkbox" id="chkAllTblCariPegawai">
                                                                </th>
                                                                <th>Nama Pegawai</th>
                                                                <th>NIP</th>
                                                                <th>Satuan Kerja</th>
                                                                <th>Jenis Ketenagakerjaan</th>
                                                                <th>Golongan</th>
                                                        </tr>
                                                </thead>
                                                <tbody id="tbdCariPegawai"></tbody>
                                        </table>
                                </div>
                        </div>
                </div>
        </div>
        <div class="modal-footer">
                <button class="btn btn-warning" data-dismiss="modal" aria-hidden="true">Tutup</button>
                <button id="btnSimpanCariPegawai" class="btn btn-success">Simpan</button>
        </div>
</div> <!--END OF MODAL-->

<script type="text/javascript">
        $(document).ready(function () {
                /***************************************************************************
                 * GLOBAL VAR
                 ***************************************************************************/
                numeral.language('id');

                var $hotContent = $('#hotContent')
                                , $selectSatkerPengusul = $('#selectSatkerPengusul')
                                ;

                var $tblUsulanPelatihan = $('#tblUsulanPelatihan').DataTable({
                        scrollY: "400px",
                        scrollX: false,
                        //scrollCollapse: true,
                        paging: false,
                        dom: 't',
                        ajax: {
                                url: '<?php echo site_url('sdm/trans_verif_pelatihan_persatker/loadDataUsulanPelatihan'); ?>',
                                type: 'post',
                                data: function () {
                                        return $('#frmFilter').serializeObject();
                                }
                        },
                        columns: [
                                {"data": "tanggal_mulai"},
                                {"data": "tanggal_selesai"},
                                {"data": "nama_pelatihan"},
                                {"data": "jenis_kegiatan"},
                                {"data": "jenis_diklat"},
                                {"data": "bidang_pelatihan_nama"},
                                {"data": "sub_bidang_pelatihan_nama"},
                                {
                                        data: null,
                                        name: 'status_verif',
                                        className: 'col-center',
                                        render: function (data, type, row) {
                                                var checkedAttr = '';

                                                if (data.status_verif == 'true') {
                                                        checkedAttr = 'checked';
                                                }
                                                return '<input type="checkbox" class="statusVerifUsulan" ' + checkedAttr + ' disabled>';
                                        }
                                },
                                {
                                        data: null,
                                        render: function (data, type, row) {
                                                var disabledAttr = '';

                                                if (data.status_verif == 'true') {
                                                        disabledAttr = 'disabled';
                                                }

                                                var html = '<div class="btn-group">';
                                                html += '<button type="button" class="btn btn-primary viewPeserta"><i class="fa fa-lg fa-list"></i> Daftar Peserta</button>';

                                                html += '</div>';

                                                return html;
                                        }
                                }
                        ]
                });

                var $tblListPegawaiPelatihan = $('#tblListPegawaiPelatihan').DataTable({
                        scrollY: "300px",
                        scrollX: false,
                        //scrollCollapse: true,
                        paging: false,
                        dom: 't',
                        ajax: {
                                url: '<?php echo site_url('sdm/trans_verif_pelatihan_persatker/loadDataPesertaPelatihan'); ?>',
                                type: 'post',
                                data: function () {
                                        var postObj = {};

                                        postObj.hiddenTrIdPelatihan = $('#hiddenTrIdPelatihan').val();

                                        return postObj;
                                }
                        },
                        columns: [
                                {data: null, name: "no"},
                                {data: "nama", name: "nama"},
                                {data: "nip", name: "nip"},
                                {data: "satuan_kerja", name: "satuan_kerja"},
                                {data: "jenis_tenaga_kerja", name: "jenis_tenaga_kerja"},
                                {data: "golongan_pegawai", name: "golongan_pegawai"},
                                {
                                        data: null,
                                        name: 'status_peserta_verif',
                                        className: 'col-center',
                                        render: function (data, type, row) {
                                            
                                                var checkedAttr = '';
                                                if (data.status_verif_peserta == '1') {
                                                        checkedAttr = 'checked';
                                                }
                                                
                                                var disabledAttr = 'disabled';
                                                if (data.allow_update == '1') {
                                                        disabledAttr = '';
                                                }
                                                
                                                if (data.status_batal_ikut_peserta == '1') {
                                                        disabledAttr = 'disabled';
                                                }

                                                return '<input type="checkbox" class="statusVerifPeserta" ' + checkedAttr + ' ' + disabledAttr + '>';
                                        }
                                },
                                {
                                        data: null,
                                        name: 'btn_status_batal_ikut_peserta',
                                        className: 'col-center',
                                        render: function (data, type, row) {

                                                var disabledAttr = '';

                                                if (data.status_batal_ikut_peserta == '1') {
                                                        disabledAttr = 'disabled';
                                                }

                                                return '<button type="button" class="btn btn-danger btnStatusBatalPeserta" ' + disabledAttr + '><i class="fa fa-lg fa-times"></i> Batal</button>';
                                        }
                                },
                                {data: "tgl_batal_ikut_peserta", name: "tgl_batal_ikut_peserta"},
                                {data: "keterangan_batal_ikut_peserta", name: "keterangan_batal_ikut_peserta"},                                    
                                {data: "tr_id", name: "tr_id", visible: false},
                                {data: "tr_id_pelatihan", name: "tr_id_pelatihan", visible: false}
                        ],
                        rowCallback: function (row, data, index) {
                                var no = index + 1;

                                $(row).find('td:eq(0)').html(no);
                        }
                });

                // init action
                $(".date-masked").inputmask("d-m-y", {"placeholder": "dd-mm-yyyy"});
                $('.date-masked').val(getServerDate());
                $('.date').datetimepicker({
                        format: 'dd-MM-yyyy',
                        pickTime: false,
                        autoclose: true
                });

                $('.time-masked').val(getServerTime());
                $(".time-masked").inputmask("hh:mm", {"placeholder": "hh:mm"});
                $('div.time').datetimepicker({
                        pickDate: false,
                        pickSeconds: false
                });

                $('.decimal-masked').inputmask('decimal');

                //initTable();
                $selectSatkerPengusul.select2();
                $('#selectSatkerCariDataPegawai').select2();

                // end of init action


                $(document).on('keydown', '#frmFilter', function (evt) {
                        if (evt.keyCode == 13) {
                                $('#btnSubmitFilter').click();
                                return false;
                        }

                        evt.stopPropagation();
                });

                $('#mdlPesertaPelatihan').on('shown', function () {
                        // re-adjust the columns
                        $tblListPegawaiPelatihan.columns.adjust();

                });

                $('#mdlPesertaPelatihan').on('hidden', function () {
                        // clear table and re-draw
                        $tblListPegawaiPelatihan.clear().draw();
                });

                $(document).on('click', '#btnSubmitFilter', function () {
                        showLoadingNotification();

                        $tblUsulanPelatihan.ajax.reload(function () {

                                $tblUsulanPelatihan.columns.adjust();
                                hideLoadingNotification();
                        });
                });

                $(document).on('click', 'button.viewPeserta', function () {
                        var $this = $(this)
                                        , $currentTr = $this.closest('tr')
                                        , trId = $currentTr.prop('id')
                                        , data = $tblUsulanPelatihan.row($currentTr).data()
                                        , statusVerif = data.status_verif

                                        ;

                        $('#hiddenTrIdPelatihan').val(trId);

                        showLoadingNotification();
                        $tblListPegawaiPelatihan.ajax.reload(function () {
                                hideLoadingNotification();
                                
                                $('#mdlPesertaPelatihan').modal('show');
                        });

                        
                });
                
                $(document).on('click', '.statusVerifPeserta', function() {
                        var $thisCbx = $(this)
                            , $currentTr = $thisCbx.closest('tr')
                            , data = $tblListPegawaiPelatihan.row($currentTr).data()
                            , trIdPeserta = data.tr_id
                            , statusVerifPeserta = $thisCbx.is(':checked')?1:0
                            , ketBatalVerifPeserta = ''
                        ;
                        if(statusVerifPeserta) {
                            ajaxToggleStatusVerifPeserta(trIdPeserta, statusVerifPeserta, ketBatalVerifPeserta);
                        } else {
                            $thisCbx.prop('checked', true);
                            
                            clearForm('frmBatalVerif');
                            
                            
                            $('#hiddenTrIdPesertaBatalVerif').val(trIdPeserta);

                            $('#mdlBatalVerif').modal('show');
                        }
                });
                
                $(document).on('click', '#btnSimpanBatalVerif', function() {
                        var trIdPeserta = $('#hiddenTrIdPesertaBatalVerif').val()
                            , statusVerifPeserta = 0
                            , ketBatalVerifPeserta = $('#txtKeteranganBatalVerif').val()
                        ;
                        if($('#frmBatalVerif').valid()) {
                            
                            ajaxToggleStatusVerifPeserta(trIdPeserta, statusVerifPeserta, ketBatalVerifPeserta);
                        }
                });
                
                function ajaxToggleStatusVerifPeserta(trIdPeserta, statusVerifPeserta, ketBatalVerifPeserta) {
                        $.ajax({
                            url: '<?php echo site_url('sdm/trans_verif_pelatihan_persatker/toggleStatusVerifPeserta'); ?>',
                            type: 'post',
                            dataType: 'json',
                            data: {
                                trIdPeserta: trIdPeserta,
                                statusVerifPeserta: statusVerifPeserta,
                                ketBatalVerifPeserta: ketBatalVerifPeserta
                            },
                            beforeSend: function () {
                                    showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                            },
                            success: function (response) {
                                    if (response.status) {
                                        
                                    } else {
                                            $('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
                                    }
                                    
                                    showLoadingNotification();
                                    $tblListPegawaiPelatihan.ajax.reload(function () {
                                            hideLoadingNotification();

                                            $('#mdlBatalVerif').modal('hide');
                                    });

                                    bootbox.alert(response.msg);
                            },
                            error: function () {
                                    bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                            },
                            complete: function () {
                                    hideLoadingNotification();
                            }
                        });
                }

                $(document).on('click', '.btnStatusBatalPeserta', function() {
                        var $thisBtn = $(this)
                            , $currentTr = $thisBtn.closest('tr')
                            , data = $tblListPegawaiPelatihan.row($currentTr).data()
                            , trIdPeserta = data.tr_id
                        ;

                        clearForm('frmBatalIkut');


                        $('#hiddenTrIdPesertaBatalIkut').val(trIdPeserta);
                        $('#mdlBatalIkut').modal('show');
                });
                
                $(document).on('click', '#btnSimpanBatalIkut', function() {
                        if($('#frmBatalIkut').valid()) {
                            ajaxBatalIkut();
                        }
                });
                
                function ajaxBatalIkut() {
                        $.ajax({
                            url: '<?php echo site_url('sdm/trans_verif_pelatihan_persatker/batalIkut'); ?>',
                            type: 'post',
                            dataType: 'json',
                            data: $('#frmBatalIkut').serializeObject(),
                            beforeSend: function () {
                                    showLoadingNotification("Sedang memproses data. Mohon tunggu..");
                            },
                            success: function (response) {
                                    if (response.status) {
                                        
                                    } else {
                                            $('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
                                    }
                                    
                                    showLoadingNotification();
                                    $tblListPegawaiPelatihan.ajax.reload(function () {
                                            hideLoadingNotification();

                                            $('#mdlBatalIkut').modal('hide');
                                    });

                                    bootbox.alert(response.msg);
                            },
                            error: function () {
                                    bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                            },
                            complete: function () {
                                    hideLoadingNotification();
                            }
                        });
                }
                

                var $tblCariPegawai = $('#tblCariPegawai').DataTable({
                        scrollY: "460px",
                        scrollX: true,
                        //scrollCollapse: true,
                        paging: false,
                        dom: 't',
                        ajax: {
                                url: '<?php echo site_url('sdm/trans_verif_pelatihan_persatker/listPegawaiAktif'); ?>',
                                type: 'post',
                                data: function () {
                                        var postObj = $('#frmCariPegawai').serializeObject();

                                        postObj['hiddenTrIdPelatihan'] = $('#hiddenTrIdPelatihan').val();

                                        return postObj;
                                }
                        },
                        columns: [
                                {
                                        data: null,
                                        render: function (data, type, full, meta) {
                                                return '<input type="checkbox" class="selectPesertaTblCariPegawai">';
                                        },
                                        orderable: false
                                },
                                {"data": "nama"},
                                {"data": "nip"},
                                {"data": "satuan_kerja"},
                                {"data": "jenis_tenaga_kerja"},
                                {"data": "golongan_pegawai"}
                        ]
                });
                
                $(document).on('click', '#btnTambahPeserta', function() {
                
                        $('#hiddenTrIdPelatihanCariPegawai').val($('#hiddenTrIdPelatihan').val());
                        
                        $('#mdlCariPegawai').modal('show');
                });
                
                $('#mdlCariPegawai').on('shown', function() {
                        // re-adjust the columns
                        $tblCariPegawai.columns.adjust();
                });
                
                $('#mdlCariPegawai').on('shown', function() {
                        // clear table and re-draw
                        $tblCariPegawai.clear().draw();
                        
                        clearForm('frmCariPegawai');
                        $('#chkAllTblCariPegawai').prop('checked', false);
                });

                $('#btnSubmitCariDataPegawai').on('click', function () {
                        showLoadingNotification();

                        $('#chkAllTblCariPegawai').prop('checked', false);
                        $tblCariPegawai.ajax.reload(function () {
                                hideLoadingNotification();
                        });
                });
                
                $('input, textarea, select', '#frmCariPegawai').on({
                        'keypress': function (event) {
                                if (event.keyCode == 13) {
                                        $('#btnSubmitCariDataPegawai').click();
                                }
                        },
                        'focus': function (event) {
                                var $this = $(this);
                                $this.closest('tr').find('td:first').find('input:radio').prop('checked', true);
                        }
                });
                
                $(document).on('click', '#tbdCariPegawai > tr > td:not(:first-child)', function () {
                        var $this = $(this)
                                        , $checkbox = $this.closest('tr').find('td').eq(0).find('input:checkbox')

                                        ;

                        if ($checkbox.is(':checked')) {
                                $checkbox.prop('checked', false);
                        } else {
                                $checkbox.prop('checked', true);
                        }

                        // action for chkAllTblCariPegawai
                        setChkAllTblCariPegawai();
                });

                $(document).on('click', 'input.selectPesertaTblCariPegawai', function () {
                        // action for chkAllTblCariPegawai
                        setChkAllTblCariPegawai();
                });

                function setChkAllTblCariPegawai() {
                        var ischkAllTblCariPegawai = true;
                        $('#tbdCariPegawai > tr').each(function (i, val) {
                                if (!$(val).find('td:first-child').find('input:checkbox').is(':checked')) {
                                        ischkAllTblCariPegawai = false;

                                        return false;
                                }
                        });

                        $('#chkAllTblCariPegawai').prop('checked', ischkAllTblCariPegawai);
                }

                $(document).on('change', '#chkAllTblCariPegawai', function () {
                        var checkedState = $(this).is(':checked');

                        $('.selectPesertaTblCariPegawai', '#tbdCariPegawai').each(function (i, val) {
                                $(val).prop('checked', checkedState);
                        });
                });
                
                $(document).on('click', '#btnSimpanCariPegawai', function() {
                        var data = $tblCariPegawai.data(),
                            arrDataPegawai = []
                        ;


                        $.each(data, function(i, val) {
                            var $currentTr = $('#tbdCariPegawai > tr').eq(i).find('.selectPesertaTblCariPegawai');
                            if($currentTr.is(':checked')) {
                                arrDataPegawai.push(val);
                            }
                        });
                        
                        if(arrDataPegawai.length) {
                                $.ajax({
                                        url: '<?php echo site_url('sdm/trans_verif_pelatihan_persatker/tambahPeserta'); ?>',
                                        type: 'post',
                                        dataType: 'json',
                                        data: {
                                            trIdPelatihan: $('#hiddenTrIdPelatihanCariPegawai').val(),
                                            dataPegawai: arrDataPegawai
                                        },
                                        beforeSend: function () {
                                                showLoadingNotification("Sedang memproses data. Mohon tunggu..");
                                        },
                                        success: function (response) {

                                                if (response.status) {
                                                        showLoadingNotification();
                                                        $tblListPegawaiPelatihan.ajax.reload(function () {
                                                                hideLoadingNotification();

                                                                $('#mdlCariPegawai').modal('hide');
                                                        });
                                                } else {
                                                        $('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
                                                }

                                                bootbox.alert(response.msg);
                                        },
                                        error: function () {
                                                bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                                        },
                                        complete: function () {
                                                hideLoadingNotification();
                                        }
                                });
                        } else {
                                bootbox.alert("Belum ada pegawai yang dipilih");
                        }
                });

                $(document).on('click', '#btnConfirmParticipant', function () {
                        var $checked = $('.selectPesertaTblCariPegawai:checked', '#tbdCariPegawai')
                                        , arrData = []
                                        ;
                        if ($checked.length > 0) {
                                $checked.each(function (i, val) {
                                        var $currentTr = $(val).closest('tr')
                                                        , currentDtRowId = $currentTr.prop('id')
                                                        ;

                                        var exist = false;
                                        $tblListPegawaiPelatihan.data().each(function (r, subVal) {
                                                if (r.DT_RowId == currentDtRowId) {
                                                        exist = true;
                                                        return;
                                                }
                                        });

                                        // check if DT_RowId is not exist in tblListPegawaiPelatihan
                                        if (!exist) {
                                                var selectedData = $tblCariPegawai.row($currentTr).data();
                                                // add property to the seledtedData
                                                selectedData.tr_id = null;
                                                // store selected data into array
                                                arrData.push(selectedData);
                                        }

                                        // remove selected data from view
                                        $tblCariPegawai.row($currentTr).remove();
                                });

                                $tblCariPegawai.draw();
                                $tblListPegawaiPelatihan.rows.add(arrData).draw();

                        } else {
                                bootbox.alert('Tidak ada pegawai yang dipilih.');
                        }

                        setChkAllTblCariPegawai();
                });
                
        }); // end of document ready
</script>
<?php $this->load->view('sdm/view_general'); ?>