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
        button.btnViewPeserta {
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
        
        .dropzone input[type="text"] {
                display: inline-block;
                height: 21px;
                padding: 4px 4px;
                margin-bottom: 1.5px;
                font-size: 11px;
                line-height: 11px;
                color: #555555;
                border-radius: 4px;
                vertical-align: middle;
        }
</style>
<link href="<?php echo base_url('assets/css/dropzone.css'); ?>" rel="stylesheet">

<div class="row-fluid" style="margin-bottom: 12px;">
        <span class="blinker right">SDM - TRANSAKSI PERSETUJUAN PELATIHAN/WORKSHOP PEGAWAI</span>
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

<div id="mdlUsulanPelatihan" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="mdlUsulanPelatihanLabel" aria-hidden="true" data-keyboard="false">
        <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h3 id="mdlUsulanPelatihanLabel">Detail Usulan</h3>
        </div>
        <div class="modal-body">
                <form id="frmUsulanPelatihan" method="POST" action="#">
                        <table class="tblFilter">
                                <tbody>
                                        <tr>
                                                <td>
                                                        <input type="hidden" id="hiddenSelfTrId" name="hiddenSelfTrId">
                                                        <div class="input-prepend"><span class="add-on add-on-custom-w2">Satker Pengusul</span>
                                                                <?php showDropdownSatkerTree('name="satkerPengusul" id="selectSatkerPengusul" style="width: 350px;"') ?>
                                                        </div>
                                                </td>
                                        </tr>
                                        <tr>
                                                <td>
                                                        <div class="input-prepend"><span class="add-on add-on-custom-w2">Jenis Kegiatan Pelatihan</span>
                                                                <?php dropdownJenisKegiatanPelatihan('id="selectJenisKegiatanPelatihan" name="jenisKegiatanPelatihan"', '', FALSE); ?>
                                                        </div>

                                                </td>
                                        </tr>
                                        <tr>
                                                <td>
                                                        <div class="input-prepend"><span class="add-on add-on-custom-w2">Jenis Pelatihan</span>
                                                                <?php dropdownJenisDiklat('id="selectJenisDiklat" name="jenisDiklat"', '', FALSE); ?>
                                                        </div>
                                                </td>
                                        </tr>
                                        <tr>
                                                <td>
                                                        <div class="input-prepend"><span class="add-on add-on-custom-w2">Bidang</span>
                                                                <?php dropdownBidangPelatihan('id="selectBidangPelatihan" name="bidangPelatihan"', '', FALSE); ?>
                                                        </div>
                                                </td>
                                        </tr>
                                        <tr>
                                                <td>
                                                        <div class="input-prepend"><span class="add-on add-on-custom-w2">Sub Bidang</span>
                                                                <select id="selectSubBidangPelatihan" name="subBidangPelatihan" required></select>
                                                        </div>
                                                </td>
                                        </tr>
                                        <tr>
                                                <td>
                                                        <div class="input-prepend"><span class="add-on add-on-custom-w2">Kategori Peserta</span>
                                                                <?php dropdownKategoriPesertaDiklat('id="selectKategoriPesertaDiklat" name="kategoriPesertaDiklat" required', '', FALSE); ?>
                                                        </div>
                                                </td>
                                        </tr>
                                        <tr>
                                                <td>
                                                        <div class="input-prepend"><span class="add-on add-on-custom-w2">Status Peserta</span>
                                                                <select id="selectStatusPeserta" name="statusPeserta">
                                                                        <option value="1">Internal</option>
                                                                        <option value="2">Eksternal</option>
                                                                        <option value="a">--All--</option>
                                                                </select>
                                                        </div>
                                                </td>
                                        </tr>
                                        <tr>
                                                <td>
                                                        <div class="input-prepend"><span class="add-on add-on-custom-w2">Jumlah Peserta</span>
                                                                <input type="text" id="inputJumlahPeserta" name="jumlahPeserta" class="decimal-masked">
                                                        </div>
                                                </td>
                                        </tr>
                                        <tr>
                                                <td>
                                                        <div class="input-prepend"><span class="add-on add-on-custom-w2">Nama Penyelenggara</span>
                                                                <input type="text" id="inputNamaPenyelenggara" name="namaPenyelenggara" required>
                                                        </div>
                                                </td>
                                        </tr>
                                        <tr>
                                                <td>
                                                        <div class="input-prepend"><span class="add-on add-on-custom-w2">Masa Berlaku Usulan</span>
                                                                <div id="dateTanggalBerlakuUsulan" class="input-append date">
                                                                        <input class="input-date date-masked" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalBerlakuUsulan" id="inputTanggaBerlakuUsulan" data-placement="bottom">
                                                                        <span class="add-on">
                                                                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                                                        </span>
                                                                </div>
                                                        </div>
                                                </td>
                                        </tr>
                                        <tr>
                                                <td>
                                                        <div class="input-prepend"><span class="add-on add-on-custom-w2">Nama Pelatihan</span>
                                                                <input type="text" id="inputNamaPelatihan" name="namaPelatihan" required>
                                                        </div>
                                                </td>
                                        </tr>
                                        <tr>
                                                <td>
                                                        <div class="prepend-append-container">
                                                                <div class="input-prepend">
                                                                        <span class="add-on add-on-custom-w2">Uraian Pelatihan</span>
                                                                        <textarea id="txtUraianPelatihan" name="uraianPelatihan" style="resize: none; height: 55px; width: 206px;"></textarea>
                                                                </div>
                                                        </div>
                                                </td>
                                        </tr>
                                        <tr>
                                                <td>
                                                        <div class="input-prepend"><span class="add-on add-on-custom-w2">Lokasi Pelatihan</span>
                                                                <input type="text" id="inputLokasiPelatihan" name="lokasiPelatihan">
                                                        </div>
                                                </td>
                                        </tr>
                                        <tr>
                                                <td>
                                                        <div class="input-prepend"><span class="add-on add-on-custom-w2">Waktu Mulai</span>
                                                                <div id="dateTanggalMulaiPelatihan" class="input-append date">
                                                                        <input class="input-date date-masked" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalMulaiPelatihan" id="inputTanggalMulaiPelatihan" data-placement="bottom">
                                                                        <span class="add-on">
                                                                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                                                        </span>
                                                                </div>
                                                                <span style="margin: 0px 2px 0px 2px"></span>
                                                                <div id="timeMulaiPelatihan" class="input-append time">
                                                                        <input class="input-date time-masked" style="top:5px" value="" data-autoclose="true" data-format="hh:mm" type="text" name="jamMulaiPelatihan" id="inputJamMulaiPelatihan" data-placement="bottom">
                                                                        <span class="add-on">
                                                                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-time"></i>
                                                                        </span>
                                                                </div>
                                                        </div>
                                                </td>
                                        </tr>
                                        <tr>
                                                <td>
                                                        <div class="input-prepend"><span class="add-on add-on-custom-w2">Waktu Selesai</span>
                                                                <div id="dateTanggalSelesaiPelatihan" class="input-append date">
                                                                        <input class="input-date date-masked" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalSelesaiPelatihan" id="inputTanggalSelesaiPelatihan" data-placement="bottom">
                                                                        <span class="add-on">
                                                                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                                                        </span>
                                                                </div>
                                                                <span style="margin: 0px 2px 0px 2px"></span>
                                                                <div id="timeSelesaiPelatihan" class="input-append time">
                                                                        <input class="input-date time-masked" style="top:5px" value="" data-autoclose="true" data-format="hh:mm" type="text" name="jamSelesaiPelatihan" id="inputJamSelesaiPelatihan" data-placement="bottom">
                                                                        <span class="add-on">
                                                                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-time"></i>
                                                                        </span>
                                                                </div>
                                                        </div>
                                                </td>
                                        </tr>
                                        <tr>
                                                <td>
                                                        <div class="input-prepend"><span class="add-on add-on-custom-w2">Jumlah Jam Pelatihan</span>
                                                                <input type="text" id="inputJumlahJamPelatihan" name="jumlahJamPelatihan">
                                                        </div>
                                                </td>
                                        </tr>
                                        <tr>
                                                <td>
                                                        <div class="input-prepend"><span class="add-on add-on-custom-w2">Jenis Sumber Dana</span>
                                                                <select id="selectJenisSumberDana" name="jenisSumberDana" required>
                                                                        <option value="0">Internal</option>
                                                                        <option value="1">Eksternal</option>
                                                                </select>
                                                        </div>
                                                </td>
                                        </tr>
                                        <tr>
                                                <td>
                                                        <div class="input-prepend"><span class="add-on add-on-custom-w2">Sumber Dana</span>
                                                                <?php dropdownSumberDana('id="selectSumberDanaInternal" name="sumberDanaInternal"', '', FALSE) ?>
                                                                <input type="text" id="inputSumberDanaEksternal" name="sumberDanaEksternal" style="display: none;">
                                                        </div>
                                                </td>
                                        </tr>
                                        <tr>
                                                <td>
                                                        <div class="input-prepend"><span class="add-on add-on-custom-w2">RAB</span>
                                                                <input type="text" id="inputRabPelatihan" name="rabPelatihan" class="decimal-masked" required>
                                                        </div>
                                                </td>
                                        </tr>
                                </tbody>
                        </table>
                </form>
        </div>
        <div class="modal-footer">
                <button class="btn btn-warning" data-dismiss="modal" aria-hidden="true">Tutup</button>
        </div>
</div> <!--END OF MODAL-->

<div id="mdlPesertaPelatihan" class="modal hide fade modal-extra-width" tabindex="-1" role="dialog" aria-labelledby="mdlPesertaPelatihanLabel" aria-hidden="true" data-keyboard="false">
        <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h3 id="mdlPesertaPelatihanLabel">Tambah Peserta Pelatihan</h3>
        </div>
        <div class="modal-body">
                <div class="row-fluid">
                    <input type="hidden" id="hiddenTrIdPelatihan">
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
                                                                <th>Realisasi Peserta</th>
                                                        </tr>
                                                </thead>
                                                <tbody id="tbdListPegawaiPelatihan"></tbody>
                                        </table>
                                </div>
                                <div class="row-fluid" style="margin-top: 20px;">
                                        <h4>Detail Biaya Pelatihan Per Pegawai</h4>
                                        <table id="tblDetailBiayaPegawaiPelatihan">
                                                <thead>
                                                        <tr>
                                                                <th style="width: 40px;">No</th>
                                                                <th>Jenis Biaya</th>
                                                                <th>Nominal</th>
                                                        </tr>
                                                </thead>
                                        </table>
                                </div>
                        </div>
                </div>
        </div>
        <div class="modal-footer">
                <button class="btn btn-warning" data-dismiss="modal" aria-hidden="true">Tutup</button>
        </div>
</div> <!--END OF MODAL-->

<div id="mdlBiayaPelatihan" class="modal hide fade modal-medium-width" tabindex="-1" role="dialog" aria-labelledby="mdlBiayaPelatihanLabel" aria-hidden="true" data-keyboard="false">
        <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h3 id="mdlBiayaPelatihanLabel">Biaya Pelatihan</h3>
        </div>
        <div class="modal-body">
                <input type="hidden" id="hiddenTrIdPelatihanInputBiaya" name="hiddenTrIdPelatihanInputBiaya">
                <input type="hidden" id="hiddenTrIdPesertaInputBiaya" name="hiddenTrIdPesertaInputBiaya">
                
                <div class="row-fluid">
                        <div class="well">
                                <div class="">
                                        <h4>Daftar Biaya Pelatihan</h4>
                                        <table id="tblBiayaPelatihan">
                                                <tbody id="tbdBiayaPelatihan"></tbody>
                                        </table>
                                </div>
                        </div>
                </div>
        </div>
        <div class="modal-footer">
                <button class="btn btn-warning" data-dismiss="modal" aria-hidden="true">Tutup</button>
        </div>
</div> <!--END OF MODAL-->

<div id="mdlDokumenPelatihan" class="modal hide fade modal-medium-width" tabindex="-1" role="dialog" aria-labelledby="mdlDokumenPelatihanLabel" aria-hidden="true" data-keyboard="false">
        <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h3 id="mdlDokumenPelatihanLabel">Dokumen Pelatihan</h3>
        </div>
        <div class="modal-body">
                <input type="hidden" id="hiddenTrIdPelatihanInputDokumen" name="hiddenTrIdPelatihanInputDokumen">
                <input type="hidden" id="hiddenTrIdDokumen" name="hiddenTrIdDokumen">            

                <div class="row-fluid">
                        <div class="well">
                                <div class="">
                                        <h4>Daftar Dokumen Pelatihan</h4>
                                        <table id="tblDokumenPelatihan">
                                                <thead>
                                                        <tr>
                                                                <th>No</th>
                                                                <th>Jenis Dokumen</th>
                                                                <th>No. Dokumen</th>
                                                                <th>Nama Dokumen</th>
                                                        </tr>
                                                </thead>
                                                <tbody id="tbdDokumenPelatihan"></tbody>
                                        </table>
                                </div>
                        </div>
                </div>
        </div>
        <div class="modal-footer">
                <button class="btn btn-warning" data-dismiss="modal" aria-hidden="true">Tutup</button>
        </div>
</div> <!--END OF MODAL-->

<div id="mdlBatalSetuju" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="mdlBatalSetujuLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
        <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h3 id="mdlBatalSetujuLabel">Batal Setuju</h3>
        </div>
        <div class="modal-body">
                <form id="frmBatalSetuju" method="POST">
                        <table class="tblFilter">
                                <tbody>
                                        <tr>
                                                <td>
                                                        <input type="hidden" id="hiddenTrIdPelatihanBatalSetuju" name="hiddenTrIdPelatihanBatalSetuju">
                                                        <div class="input-prepend"><span class="add-on add-on-custom-w2">Keterangan Batal</span>
                                                                <textarea id="txtKeteranganBatalSetuju" name="keteranganBatalSetuju" style="resize: none; height: 55px; width: 350px;" required></textarea>
                                                        </div>
                                                </td>
                                        </tr>
                                </tbody>
                        </table>
                </form>
        </div>
        <div class="modal-footer">
                <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Batal</button>
                <button id="btnSimpanBatalSetuju" class="btn btn-success">Simpan</button>
        </div>
</div> <!--END OF MODAL-->

<script type="text/javascript">
        $(document).ready(function () {
                /***************************************************************************
                 * GLOBAL VAR
                 ***************************************************************************/
                numeral.language('id');

                var $hotContent = $('#hotContent')
                                , $hotInstance = $hotContent.handsontable('getInstance')
                                , $selectSatkerPengusul = $('#selectSatkerPengusul')
                                ;

                var $tblUsulanPelatihan = $('#tblUsulanPelatihan').DataTable({
                        scrollY: "400px",
                        scrollX: false,
                        //scrollCollapse: true,
                        paging: false,
                        dom: 't',
                        ajax: {
                                url: '<?php echo site_url('sdm/trans_approval_pelatihan/loadDataUsulanPelatihan'); ?>',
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
                                        render: function (data, type, full, meta) {
                                                var checkedAttr = '';

                                                if (data.status_verif == 'true') {
                                                        checkedAttr = 'checked';
                                                }
                                                return '<input type="checkbox" class="statusVerifUsulan" ' + checkedAttr + ' disabled>';
                                        }
                                },
                                {
                                        data: null,
                                        render: function (data, type, full, meta) {

                                                var html = '<div class="btn-group">'
                                                    , textToggleSetuju = ''
                                                    , btnClassToggleSetuju = ''
                                                ;

                                                if(data.status_setuju == '1') {
                                                        textToggleSetuju = 'Batalkan Setuju';
                                                        btnClassToggleSetuju = 'btn-danger';
                                                } else {
                                                        textToggleSetuju = 'Setujui';
                                                        btnClassToggleSetuju = 'btn-success';
                                                }

                                                html += '<button type="button" class="btn btn-warning btnViewDetailPelatihan">Detail Pelatihan</button>';
                                                html += '<button type="button" class="btn btn-primary btnViewPeserta">Daftar Peserta</button>';
                                                html += '<button type="button" class="btn btn-success btnViewBiaya">Biaya Pelatihan</button>';
                                                html += '<button type="button" class="btn btn-info btnViewDokumen">Dokumen</button>';
                                                html += '<button type="button" class="btn btnSetujuUsulan ' + btnClassToggleSetuju + '">' + textToggleSetuju + ' Usulan</button>';

                                                html += '</div>';

                                                return html;
                                        }
                                },
                                {"data": "status_setuju", name: "status_setuju", visible: false},
                        ]
                });

                var $tblListPegawaiPelatihan = $('#tblListPegawaiPelatihan').DataTable({
                        scrollY: "300px",
                        scrollX: false,
                        //scrollCollapse: true,
                        paging: false,
                        dom: 't',
                        ajax: {
                                url: '<?php echo site_url('sdm/trans_approval_pelatihan/loadDataPesertaPelatihan'); ?>',
                                type: 'post',
                                data: function () {
                                        var postObj = {};

                                        postObj['hiddenTrIdPelatihan'] = $('#hiddenTrIdPelatihan').val();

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
                                {data: "realisasi_peserta_nama", name: "realisasi_peserta_nama"},
                                {data: "tr_id", name: "tr_id", visible: false}
                        ],
                        rowCallback: function (row, data, index) {
                                var no = index + 1;

                                $(row).find('td:eq(0)').html(no);
                        }
                });

                var $tblDetailBiayaPegawaiPelatihan = $('#tblDetailBiayaPegawaiPelatihan').DataTable({
                        scrollY: "210px",
                        scrollX: false,
                        //scrollCollapse: true,
                        paging: false,
                        dom: 't',
                        columns: [
                                {"data": null},
                                {"data": "jenis_biaya_nama", "className": 'col-center'},
                                {
                                        "data": "nominal_spj",
                                        "className": 'col-right',
                                        "render": function (data, type, full, meta) {

                                                return numeral(data).format("$ 0,0.00");
                                        }
                                }
                        ],
                        rowCallback: function (row, data, index) {
                                var no = index + 1;

                                $(row).find('td:eq(0)').html(no);
                        }
                });

                var $tblBiayaPelatihan = $('#tblBiayaPelatihan').DataTable({
                        scrollY: "510px",
                        scrollX: false,
                        //scrollCollapse: true,
                        paging: false,
                        dom: 't',
                        ajax: {
                                url: '<?php echo site_url('sdm/trans_approval_pelatihan/loadDataBiayaPelatihan'); ?>',
                                type: 'post',
                                data: function () {
                                        var postObj = {};

                                        postObj['hiddenTrIdPelatihanInputBiaya'] = $('#hiddenTrIdPelatihanInputBiaya').val();

                                        return postObj;
                                }
                        },
                        columns: [
                                {"data": null, title: "No."},
                                {"data": "peserta_nama", title: "Nama Peserta"},
                                {"data": "jenis_biaya", title: "Jenis Biaya"},
                                {
                                        "data": "nominal",
										title: "Nominal",
                                        "className": 'col-right',
                                        "render": function (data, type, full, meta) {

                                                return numeral(data).format("$ 0,0.00");
                                        }                                                                            
                                },

                                {
                                        "data": "realisasi_spj", 
										title: "Realisasi SPJ",
                                        "className": 'col-right',
                                        "render": function (data, type, full, meta) {

                                                return numeral(data).format("$ 0,0.00");
                                        }                                                                            
                                },
                                {"data": "status_spj", title: "Status SPJ"}
                        ],
                        rowCallback: function (row, data, index) {
                                var no = index + 1;

                                $(row).find('td:eq(0)').html(no);
                        }
                });

                var $tblDokumenPelatihan = $('#tblDokumenPelatihan').DataTable({
                        scrollY: "510px",
                        scrollX: false,
                        //scrollCollapse: true,
                        paging: false,
                        dom: 't',
                        ajax: {
                                url: '<?php echo site_url('sdm/trans_approval_pelatihan/loadDataDokumenPelatihan'); ?>',
                                type: 'post',
                                data: function () {
                                        var postObj = {};

                                        postObj['hiddenTrIdPelatihanInputDokumen'] = $('#hiddenTrIdPelatihanInputDokumen').val();

                                        return postObj;
                                }
                        },
                        columns: [
                                {"data": null},
                                {"data": "jenis_dok_nama"},
                                {"data": "no_dokumen"},
                                {"data": "nama_dokumen"},
                                {"data": "tr_id_pelatihan", visible: false},
                                {"data": "jenis_dok_kode", visible: false},
                                {"data": "jenis_dok_kode", visible: false},
                                {"data": "lokasi_file", visible: false}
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
                $(".time-masked").inputmask("HH:mm", {"placeholder": "hh:mm"});
                $('div.time').datetimepicker({
                        pickDate: false,
                        pickSeconds: false
                });

                $('.decimal-masked').inputmask('decimal');

                //initTable();
                $selectSatkerPengusul.select2();
                $('#selectSatkerCariDataPegawai').select2();

                $('#selectPesertaBiayaPelatihan').select2({
                        minimumInputLength: 1,
                        placeholder: 'ketik nama pegawai..',
                        ajax: {
                                url: "<?php echo site_url('sdm/trans_approval_pelatihan/listPegawaiPelatihanAktif'); ?>",
                                dataType: 'json',
                                type: 'post',
                                data: function (term, page) {
                                        return {
                                                namaCariDataPegawai: term, // search term
                                                hiddenTrIdPelatihan: $('#hiddenTrIdPelatihanInputBiaya').val()

                                        };
                                },
                                results: function (data, page, query) {
                                        var arrData = [];
                                        $.each(data.data, function (i, val) {
                                                arrData.push({id: val.id, text: val.text, trans_peserta_id: val.trans_peserta_id});
                                        });

                                        return {results: arrData};
                                }
                        }
                });

                $('#selectPesertaBiayaPelatihan').select2("readonly", true); // disabled for default

                // end of init action

                $(document).on('click', '.btnViewDetailPelatihan', function () {

                        var $this = $(this)
                                        , $currentTr = $this.closest('tr')
                                        , currentPropId = $currentTr.prop('id');
                        ;

                        $.ajax({
                                url: '<?php echo site_url('sdm/trans_approval_pelatihan/loadDataUsulanPelatihanByTransId'); ?>',
                                type: 'post',
                                dataType: 'json',
                                data: {hiddenSelfTrId: currentPropId},
                                beforeSend: function () {
                                        showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                                },
                                success: function (response) {


                                        if (response.data) {
                                                initMdlUsulanPelatihan();

                                                var data = response.data
                                                                , satkerPengusul = data.satker_pengusul
                                                                , jenisKegiatan = data.jenis_kegiatan_kode
                                                                , jenisDiklat = data.jenis_diklat_kode
                                                                , bidangPelatihanKode = data.bidang_pelatihan_kode
                                                                , subBidangPelatihanKode = data.sub_bidang_pelatihan_kode
                                                                , kategoriPeserta = data.kategori_peserta_kode
                                                                , statusPeserta = data.status_peserta_kode
                                                                , jumlahPeserta = data.jumlah_peserta
                                                                , namaPenyelenggara = data.nama_penyelenggara
                                                                , masaBerlakuUsulan = data.masa_berlaku_usulan
                                                                , namaPelatihan = data.nama_pelatihan
                                                                , uraianPelatihan = data.uraian_pelatihan
                                                                , lokasiPelatihan = data.lokasi_pelatihan
                                                                , tanggalMulai = data.tanggal_mulai_date
                                                                , jamMulai = data.tanggal_mulai_time
                                                                , tanggalSelesai = data.tanggal_selesai_date
                                                                , jamSelesai = data.tanggal_selesai_time
                                                                , jumlahJam = data.jumlah_jam
                                                                , jenisSumberDanaLuar = data.jenis_sumber_dana_luar
                                                                , sumberEksternal = data.sumber_dana_eksternal
                                                                , sumberInternal = data.sumber_dana_internal
                                                                , rab = data.rab
                                                                ;

                                                $('#hiddenSelfTrId').val(currentPropId);

                                                //$('#selectSatkerPengusul').val(satkerPengusul);

                                                $selectSatkerPengusul.select2("val", satkerPengusul);
                                                $('#selectJenisKegiatanPelatihan').val(jenisKegiatan);
                                                $('#selectJenisDiklat').val(jenisDiklat);
                                                $('#selectBidangPelatihan').val(bidangPelatihanKode);

                                                onChangeBidangPelatihan(bidangPelatihanKode, function (response) {
                                                        $('#selectSubBidangPelatihan').empty();

                                                        if (response.length > 0) {
                                                                $('#selectSubBidangPelatihan').html(generateOptions(response));
                                                                $('#selectSubBidangPelatihan').val(subBidangPelatihanKode);
                                                        }
                                                });


                                                $('#selectKategoriPesertaDiklat').val(kategoriPeserta);
                                                $('#selectStatusPeserta').val(statusPeserta);
                                                $('#inputJumlahPeserta').val(jumlahPeserta);
                                                $('#inputNamaPenyelenggara').val(namaPenyelenggara);
                                                $('#inputTanggaBerlakuUsulan').val(masaBerlakuUsulan);
                                                $('#inputNamaPelatihan').val(namaPelatihan);
                                                $('#txtUraianPelatihan').val(uraianPelatihan);
                                                $('#inputLokasiPelatihan').val(lokasiPelatihan);
                                                $('#inputTanggalMulaiPelatihan').val(tanggalMulai);
                                                $('#inputJamMulaiPelatihan').val(jamMulai);
                                                $('#inputTanggalSelesaiPelatihan').val(tanggalSelesai);
                                                $('#inputJamSelesaiPelatihan').val(jamSelesai);
                                                $('#inputJumlahJamPelatihan').val(jumlahJam);
                                                $('#selectJenisSumberDana').val(jenisSumberDanaLuar);
                                                if (jenisSumberDanaLuar == '1') {
                                                        $('#selectSumberDanaInternal').hide();

                                                        $('#inputSumberDanaEksternal').val(sumberEksternal);
                                                        $('#inputSumberDanaEksternal').show();

                                                } else {
                                                        $('#inputSumberDanaEksternal').hide();

                                                        $('#selectSumberDanaInternal').val(sumberInternal);
                                                        $('#selectSumberDanaInternal').show();
                                                }

                                                $('#inputRabPelatihan').val(rab);

                                        } else {
                                                bootbox.alert("Tidak ada data untuk ditampilkan.");
                                                $('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
                                        }
                                },
                                error: function () {
                                        bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                                },
                                complete: function () {
                                        hideLoadingNotification();
                                }
                        });
                });

                function initMdlUsulanPelatihan() {
                        $selectSatkerPengusul.select2("val", $selectSatkerPengusul.find('option:first').val());

                        clearForm('frmUsulanPelatihan', '.date-masked, .time-masked');
                        disableForm('frmUsulanPelatihan', '.date-masked, .time-masked');
                        $('#frmUsulanPelatihan').find('input.date-masked, input.time-masked').each(function (key, elm) {
                                if ($(elm).hasClass('date-masked')) {
                                        $(elm).val(getServerDate());
                                } else {
                                        $(elm).val(getServerTime());
                                }
                        });

                        $('#mdlUsulanPelatihan').modal('show');
                }

                $(document).on('keydown', '#frmFilter', function (evt) {
                        if (evt.keyCode == 13) {
                                $('#btnSubmitFilter').click();
                                return false;
                        }

                        evt.stopPropagation();
                });

                $(document).on('change', '#selectJenisSumberDana', function () {
                        var $this = $(this);

                        if ($this.val() == '0') {
                                $('#selectSumberDanaInternal').show();
                                $('#inputSumberDanaEksternal').hide();
                                $('#inputSumberDanaEksternal').val('');
                        } else {
                                $('#selectSumberDanaInternal').hide();
                                $('#inputSumberDanaEksternal').show();
                        }
                });

                $(document).on('change', '#selectBidangPelatihanFilter', function () {
                        $.ajax({
                                url: '<?php echo site_url('sdm/trans_approval_pelatihan/loadSubBidangByParent'); ?>',
                                type: 'post',
                                dataType: 'json',
                                data: {
                                        kodeBidang: $(this).val()
                                },
                                beforeSend: function () {
                                        showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                                },
                                success: function (response) {
                                        $('#selectSubBidangPelatihanFilter').empty();

                                        if (response.length > 0) {
                                                $('#selectSubBidangPelatihanFilter').html(generateOptions(response));
                                        }
                                },
                                error: function (jqXHR) {
                                        console.log(jqXHR);
                                },
                                complete: function () {
                                        hideLoadingNotification();
                                }
                        });
                });

                $(document).on('change', '#selectBidangPelatihan', function () {

                        var kodeBidang = $(this).val();
                        onChangeBidangPelatihan(kodeBidang, function (response) {
                                $('#selectSubBidangPelatihan').empty();

                                if (response.length > 0) {
                                        $('#selectSubBidangPelatihan').html(generateOptions(response));
                                }
                        });
                });

                function onChangeBidangPelatihan(kodeBidang, response) {
                        $.ajax({
                                url: '<?php echo site_url('sdm/trans_approval_pelatihan/loadSubBidangByParent'); ?>',
                                type: 'post',
                                dataType: 'json',
                                data: {
                                        kodeBidang: kodeBidang
                                },
                                beforeSend: function () {
                                        showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                                },
                                success: response,
                                error: function (jqXHR) {
                                        console.log(jqXHR);
                                },
                                complete: function () {
                                        hideLoadingNotification();
                                }
                        });
                }

                $(document).on('click', '#btnSimpanUsulanPelatihan', function () {
                        var $frmUsulanPelatihan = $('#frmUsulanPelatihan');

                        if ($frmUsulanPelatihan.valid()) {
                                $.ajax({
                                        url: '<?php echo site_url('sdm/trans_approval_pelatihan/saveUsulanPelatihan'); ?>',
                                        type: 'post',
                                        dataType: 'json',
                                        data: $frmUsulanPelatihan.serializeObject(),
                                        beforeSend: function () {
                                                showLoadingNotification("Sedang mengirim data ke server. Mohon tunggu..");
                                                $('#btnSimpanUsulanPelatihan').prop('disabled', true);
                                        },
                                        success: function (response) {
                                                bootbox.alert(response.msg);

                                                if (response.status) {
                                                        showLoadingNotification();

                                                        $tblUsulanPelatihan.ajax.reload(function () {

                                                                $tblUsulanPelatihan.columns.adjust();
                                                                hideLoadingNotification();
                                                        });

                                                        $('#mdlUsulanPelatihan').modal('hide');

                                                } else {
                                                        $('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
                                                        $('#btnSimpanUsulanPelatihan').prop('disabled', false);
                                                }
                                        },
                                        error: function () {
                                                bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                                                $('#btnSimpanUsulanPelatihan').prop('disabled', false);
                                        },
                                        complete: function () {
                                                hideLoadingNotification();
                                        }
                                });
                        }
                });

                $('#mdlPesertaPelatihan').on('shown', function () {

                        // re-adjust the columns
                        $tblListPegawaiPelatihan.columns.adjust();

                        // re-adjust the columns
                        $tblDetailBiayaPegawaiPelatihan.columns.adjust();
                });

                $('#mdlPesertaPelatihan').on('hidden', function () {
                        // clear table and re-draw
                        $tblListPegawaiPelatihan.clear().draw();

                        // clear table and re-draw
                        $tblDetailBiayaPegawaiPelatihan.clear().draw();

                        var $selectSatkerCariDataPegawai = $('#selectSatkerCariDataPegawai');
                        $selectSatkerCariDataPegawai.select2("val", $selectSatkerCariDataPegawai.find('option:first').val());

                        $('#btnConfirmParticipant').prop('disabled', false);
                        $('#btnSimpanPesertaPelatihan').prop('disabled', false);
                });

                $('#mdlBiayaPelatihan').on('shown', function () {
                        // re-adjust the columns
                        $tblBiayaPelatihan.columns.adjust();
                });

                $('#mdlBiayaPelatihan').on('hidden', function () {

                        // clear table and re-draw
                        $tblBiayaPelatihan.clear().draw();
                });

                $('#mdlDokumenPelatihan').on('shown', function () {
                        // re-adjust the columns
                        $tblDokumenPelatihan.columns.adjust();

                });

                $('#mdlDokumenPelatihan').on('hidden', function () {

                        // clear table and re-draw
                        $tblDokumenPelatihan.clear().draw();
                });

                $(document).on('click', '#btnSubmitFilter', function () {
                        showLoadingNotification();

                        $tblUsulanPelatihan.ajax.reload(function () {

                                $tblUsulanPelatihan.columns.adjust();
                                hideLoadingNotification();
                        });
                });

                $(document).on('click', 'button.btnViewPeserta', function () {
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
                        });

                        if (statusVerif == 'true') {
                                $('#btnConfirmParticipant').prop('disabled', true);
                                $('#btnSimpanPesertaPelatihan').prop('disabled', true);
                        }


                        $('#mdlPesertaPelatihan').modal('show');
                });

                $('#btnSubmitCariDataPegawai').on('click', function () {
                        showLoadingNotification();
                });

                $(document).on('click', 'button.btnViewBiaya', function () {
                        var $this = $(this)
                                        , $currentTr = $this.closest('tr')
                                        , trId = $currentTr.prop('id')
                                        , data = $tblUsulanPelatihan.row($currentTr).data()
                                        , statusVerif = data.status_verif

                                        ;

                        $('#hiddenTrIdPelatihanInputBiaya').val(trId);
                        
                        showLoadingNotification();
                        $tblBiayaPelatihan.ajax.reload(function () {
                                hideLoadingNotification();
                        });

                        $('#mdlBiayaPelatihan').modal('show');
                });

                $(document).on('click', 'button.btnViewDokumen', function () {
                        var $this = $(this)
                                        , $currentTr = $this.closest('tr')
                                        , trId = $currentTr.prop('id')
                                        , data = $tblUsulanPelatihan.row($currentTr).data()
                                        , statusVerif = data.status_verif

                                        ;

                        $('#hiddenTrIdPelatihanInputDokumen').val(trId);

                        showLoadingNotification();
                        $tblDokumenPelatihan.ajax.reload(function () {
                                hideLoadingNotification();
                        });

                        $('#mdlDokumenPelatihan').modal('show');
                });

                $('#chkBerlakuSemuaPeserta').change(function () {
                        var $this = $(this);

                        if ($this.is(':checked')) {
                                $('#selectPesertaBiayaPelatihan').select2('readonly', true);
                        } else {
                                $('#selectPesertaBiayaPelatihan').select2('readonly', false);
                                $('#selectPesertaBiayaPelatihan').select2('open');
                        }
                });

                $('#selectPesertaBiayaPelatihan').on('change', function () {
                        var $this = $(this)
                                        , data = $this.select2("data")
                                        ;

                        $('#hiddenTrIdPesertaInputBiaya').val(data.trans_peserta_id);

                });

                $(document).on('click', '#tblListPegawaiPelatihan tr', function () {

                        var $this = $(this)
                                        , transIdPelatihan = $('#hiddenTrIdPelatihan').val()
                                        , transIdPeserta = $tblListPegawaiPelatihan.cell(this, $tblListPegawaiPelatihan.column('tr_id:name')).data()
                                        ;
                                        

                        // add selectedRow css
                        $tblListPegawaiPelatihan.$('tr.selectedRow').removeClass('selectedRow');
                        $this.addClass('selectedRow');

                        $.ajax({
                                url: '<?php echo site_url('sdm/trans_approval_pelatihan/loadBiayaByPesertaId'); ?>',
                                type: 'post',
                                dataType: 'json',
                                data: {
                                        transIdPelatihan: transIdPelatihan,
                                        transIdPeserta: transIdPeserta
                                },
                                beforeSend: function () {
                                        showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                                },
                                success: function (response) {
                                        $tblDetailBiayaPegawaiPelatihan.clear();

                                        if (response.data) {
                                                $tblDetailBiayaPegawaiPelatihan.rows.add(response.data).draw();
                                        } else {
                                                bootbox.alert(response.msg);
                                        }
                                },
                                error: function () {
                                        bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                                },
                                complete: function () {
                                        hideLoadingNotification();
                                }
                        });

                });

                $(document).on('click', '.btnSetujuUsulan', function() {

                        var $this = $(this)
                            , $currentRow = $this.closest('tr')
                            , currentTrIdPelatihan = $currentRow.prop('id')
                            , statusSetuju = $tblUsulanPelatihan.cell($currentRow[0], $tblUsulanPelatihan.column('status_setuju:name')).data()
                        ;

                        if(statusSetuju == '1') {
                                $('#mdlBatalSetuju').modal('show');
                                $('#hiddenTrIdPelatihanBatalSetuju').val(currentTrIdPelatihan);
                                
                                
                        } else {

                            var paramAjaxSetuju = {};
                            
                            paramAjaxSetuju = {
                                    // refers to frmBatalSetuju
                                    hiddenTrIdPelatihanBatalSetuju: currentTrIdPelatihan,
                                    toggleType: '1'
                            };
                            
                            ajaxSetuju(paramAjaxSetuju);
                        }
                });
                
                $(document).on('click', '#btnSimpanBatalSetuju', function () {
                        ajaxBatalSetuju();
                });
                
                function ajaxSetuju(objParams) {
                        $.ajax({
                            url: '<?php echo site_url('sdm/trans_approval_pelatihan/toggleSetujuUsulan'); ?>',
                            type: 'post',
                            dataType: 'json',
                            data: objParams,
                            beforeSend: function() {
                                    showLoadingNotification();
                            },
                            success: function(response) {

                                    showLoadingNotification("Sedang memuat data. Mohon tunggu..");

                                    $tblUsulanPelatihan.ajax.reload(function () {

                                            $tblUsulanPelatihan.columns.adjust();
                                            hideLoadingNotification();
                                    });
                            },
                            error: function() {
                                    bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan silakan hubungi administrator.");
                            },
                            complete: function() {
                                    hideLoadingNotification();
                            }
                        });
                }

                function ajaxBatalSetuju() {
                        if ($('#frmBatalSetuju').valid()) {
                            
                                var objParams = $('#frmBatalSetuju').serializeObject();
                                
                                // add toggleType to objParams
                                objParams.toggleType = '0';
                                
                                $.ajax({
                                        url: '<?php echo site_url('sdm/trans_approval_pelatihan/toggleSetujuUsulan'); ?>',
                                        type: 'post',
                                        dataType: 'json',
                                        data: objParams,
                                        beforeSend: function () {
                                                showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                                        },
                                        success: function (response) {
                                                if (response.status) {
                                                        $('#mdlBatalSetuju').modal('hide');

                                                        showLoadingNotification("Sedang memuat data. Mohon tunggu..");

                                                        $tblUsulanPelatihan.ajax.reload(function () {

                                                                $tblUsulanPelatihan.columns.adjust();
                                                                hideLoadingNotification();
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
                        }
                }
                
                $('#mdlBatalSetuju').on('hidden', function() {
                        clearForm('frmBatalSetuju');
                });

        }); // end of document ready
</script>
<script type="text/javascript" src="<?php echo base_url('assets/js/dropzone.js'); ?>"></script>
<?php $this->load->view('diklat_diklit/view_global_diklat_diklit'); ?>