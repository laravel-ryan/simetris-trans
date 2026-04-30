<link href="<?php echo base_url('assets/css/bootstrap-multiselect.css') ?>" rel="stylesheet">
<?php
if (empty($bootstrap3)) {

    echo '<link href="' . base_url("assets/css/bootstrap-multiselect-ext-bs2.css") . '" rel="stylesheet">';
}
?>
<style>
    .tanggal_cari {
        width: 60px;
    }

    .modal-extra-width {
        width: 1250px !important;
        /* must be half of the width */
        margin-left: -625px;
    }

    select[readonly] {
        background: #eee; /*Simular campo inativo - Sugestão @GabrielRodrigues*/
        pointer-events: none;
        touch-action: none;
    }

    .modal-medium-width {
        width: 850px !important;
        /* must be half of the width */
        margin-left: -425px;
    }

    .modal-single-col {
        width: 574px !important;
        /* must be half of the width */
        margin-left: -287px;
    }

    td > label {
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
        width: 150px !important;
        text-align: right !important;
    }

    .add-on-custom-w2 {
        width: 200px !important;
        text-align: right !important;
    }

    .add-on-custom-w3 {
        width: 200px !important;
        text-align: left !important;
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

    #spanTengah {
        padding-top: 320px;
        text-align: center;
    }

    @media (max-width: 767px) {
        #spanTengah {
            padding-top: 0px;
        }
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

    td.col-right {
        text-align: right;
    }

    form#frmFilterCetakSurat table {
        width: 100%;
    }

    form#frmFilterCetakSurat table tbody tr td:nth-child(1) {
        padding-right: 6px;
    }

    form#frmFilterCetakSurat table tbody tr td:nth-child(2) {
        padding-left: 30px;
    }

    form#frmSuratTugas select {
        width: 350px;
    }

    form#frmSuratTugas input:not(.input-date),
    form#frmSuratTugas input:not(type:chekbox),
    form#frmSuratTugas textarea {
        width: 340px;
    }

    form#frmSuratTugas .add-on-textarea {
        height: 55px;
    }

    .progress-custom {
        display: block;
        text-align: center;
        width: 0%;
        height: 5px;
        /*background: rgba(88, 151, 251, 1);*/
        transition: width .3s;
    }

    .progress-custom.hide {
        opacity: 0;
        transition: opacity 1.3s;
    }

    .highlight-new-flash {
        /*background: rgba(82, 168, 236, 0.8);*/
        /*opacity: 0;*/
        /*transition: opacity 1.3s;*/
        animation: flash-twice 1.3s infinite;
    }

    @keyframes flash-twice {
        0%, 100% {
            opacity: 1;
            background: rgba(82, 168, 236, 0.8);
        }
        50% {
            opacity: 0.7;
        }
    }
</style>
<div class="row-fluid" style="margin-bottom: 12px;"><span class="blinker right">SDM - TRANSAKSI SURAT TUGAS</span></div>

<div class="row-fluid well">
    <form id="frmFilterCetakSurat">
        <input type="hidden" id="hiddenTipe" name="hiddenTipe">
        <table>
            <tr>
                <td class="col-right">
                    <input type="checkbox" id="chkNoSuratFilterCetakSurat" name="chkNoSuratFilterCetakSurat">
                    <div class="input-prepend"><span class="add-on add-on-custom-w">No Surat</span>
                        <input type="text" id="inputNoSuratFilterCetakSurat" name="noSuratFilterCetakSurat">
                    </div>
                </td>
                <td>
                    <input type="checkbox" id="chkPerihalFilterCetakSurat" name="chkPerihalFilterCetakSurat">
                    <div class="input-prepend"><span class="add-on add-on-custom-w">Perihal</span>
                        <input type="text" id="inputPerihalFilterCetakSurat" name="perihalFilterCetakSurat">
                    </div>
                </td>
                <td>
                    <input type="checkbox" id="chkJenisSuratTugas" name="chkJenisSuratTugas">
                    <div class="input-prepend"><span class="add-on add-on-custom-w">Jenis Surat</span>
                        <select id="filterJenisSuratTugas" name="filterJenisSuratTugas">
                            <option value="1">Surat Izin Meninggalkan Tugas RSS</option>
                            <option value="2">Surat Tugas</option>
                        </select>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="col-right">
                    <input type="checkbox" id="chkJenisSuratFilterCetakSurat" name="chkJenisSuratFilterCetakSurat">
                    <div class="input-prepend"><span class="add-on add-on-custom-w">Kategori Surat</span>
                        <?php dropdownJenisSuratTugas('id="jenisSuratFilterCetakSurat" name="jenisSuratFilterCetakSurat"', '', FALSE); ?>
                    </div>
                </td>
                <td>
                    <input type="checkbox" id="chkNamaPegawaiFilterCetakSurat" name="chkNamaPegawaiFilterCetakSurat">
                    <div class="input-prepend"><span class="add-on add-on-custom-w">Nama Pegawai</span>
                        <input type="text" id="inputNamaPegawaiFilterCetakSurat" name="namaPegawaiFilterCetakSurat">
                    </div>
                </td>
                <td>
                    <input type="checkbox" id="chkAlokasiBiaya" name="chkAlokasiBiaya">
                    <div class="input-prepend"><span class="add-on add-on-custom-w">Alokasi Biaya</span>
                        <select id="filterAlokasiBIaya" name="filterAlokasiBIaya">
                            <option value="1">Perjadin</option>
                            <option value="2">Bank SDM</option>
                            <option value="4">Half Sponsorship</option>
                            <option value="3">Full Sponsorship</option>
                            <option value="5">Tidak Ada</option>
                        </select>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="col-right">
                    <input type="checkbox" id="chkTanggalFilterCetakSurat" name="chkTanggalFilterCetakSurat">
                    <div class="input-prepend"><span class="add-on add-on-custom-w">Tanggal Surat Tugas</span>
                        <div id="dateTanggalAwalFilterCetakSurat" class="input-append date">
                            <input class="input-date date-masked" style="top:5px" value="" data-autoclose="true"
                                   data-format="dd-mm-yyyy" type="text" name="tanggalAwalFilterCetakSurat"
                                   id="inputTanggalAwalFilterCetakSurat" data-placement="bottom">
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar"
                                   class="icon-calendar"></i>
                            </span>
                        </div>
                        <span style="margin: 0px 2px 0px 2px"></span>
                        <div id="dateTanggalAkhirFilterCetakSurat" class="input-append date">
                            <input class="input-date date-masked" style="top:5px" value="" data-autoclose="true"
                                   data-format="dd-mm-yyyy" type="text" name="tanggalAkhirFilterCetakSurat"
                                   id="inputTanggalAkhirFilterCetakSurat" data-placement="bottom">
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar"
                                   class="icon-calendar"></i>
                            </span>
                        </div>
                    </div>
                </td>
                <td>
                    <input type="checkbox" id="chkStatusBatal" name="chkStatusBatal">
                    <div class="input-prepend"><span class="add-on add-on-custom-w">Status</span>
                        <select id="filterStatusBatal" name="filterStatusBatal">
                            <option value="0">Aktif</option>
                            <option value="2">Batal</option>
                        </select>
                    </div>
                </td>
                <td class="col-left">
                    <input type="checkbox" id="chkTanggalFilterPelaksanaanSurat" name="chkTanggalFilterPelaksanaanSurat" checked>
                    <div class="input-prepend"><span class="add-on add-on-custom-w">Tanggal Pelaksanaan Tugas</span>
                        <div id="dateTanggalAwalFilterPelaksanaanSurat" class="input-append date">
                            <input class="input-date date-masked" style="top:5px" value="" data-autoclose="true"
                                   data-format="dd-mm-yyyy" type="text" name="tanggalAwalFilterPelaksanaanSurat"
                                   id="inputTanggalAwalFilterPelaksanaanSurat" data-placement="bottom">
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar"
                                   class="icon-calendar"></i>
                            </span>
                        </div>
                        <span style="margin: 0px 2px 0px 2px"></span>
                        <div id="dateTanggalAkhirFilterPelaksanaanSurat" class="input-append date">
                            <input class="input-date date-masked" style="top:5px" value="" data-autoclose="true"
                                   data-format="dd-mm-yyyy" type="text" name="tanggalAkhirFilterPelaksanaanSurat"
                                   id="inputTanggalAkhirFilterPelaksanaanSurat" data-placement="bottom">
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar"
                                   class="icon-calendar"></i>
                            </span>
                        </div>
                    </div>
                </td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: center;">
                    <button type="button" id="btnSubmitFilterCetakSurat" class="btn btn-info" style="width: 340px"><i class="fa fa-lg fa-search"></i> Cari </button>
                </td>
            </tr>
        </table>
    </form>
</div>

<div class="row-fluid well">
    <div class="row-fluid">
        <div class="row-fluid wrapper-judul">
            <div class="span3">
                <h4 class="judul"></h4>
            </div>
            <div class="span9">
                <div class="btn-group right" style="margin-top: 6px; ">
                    <button type="button" id="btnTambahSuratTugas" class="btn btn-primary"><i class="fa fa-lg fa-plus"></i>Tambah
                    </button>
                    <button type="button" id="btnCetakExcel" class="btn btn-warning"><i class="fa fa-lg fa-print"></i>Cetak Excel
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="row-fluid">
        <div style="position: relative">
            <div class="header_caption ui-widget-header ui-corner-top"></div>
            <div id="tblLoadingAnimation" class="small-spinner"
                 style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
        </div>
        <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
            <table id="tblSuratTugas" class="" style="width: 100%;">
            </table>
        </div>
    </div>
</div>

<div id="mdlSuratTugas" class="modal modal-medium-width hide fade" tabindex="-1" role="dialog" aria-labelledby="mdlSuratTugasLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlSuratTugasLabel">Form Surat Tugas</h3>
    </div>
    <div class="modal-body">
        <form id="frmSuratTugas" method="POST" action="#">
            <!-- hidden here -->
            <input type="hidden" id="hiddenTrIdSuratTugas" name="suratTugas[hiddenTrIdSuratTugas]">
            <input type="hidden" id="hiddenTrIdPelatihanSuratTugas" name="suratTugas[hiddenTrIdPelatihanSuratTugas]">
            <input type="hidden" id="hiddenRekamKehadiran" name="suratTugas[hiddenRekamKehadiran]">
            <input type="hidden" id="hiddenRevisiTanggal" name="suratTugas[hiddenRevisiTanggal]">

            <table class="tblFilter">
                <tbody>
                    <tr>
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2">Kategori Surat Tugas</span>
                                <?php dropdownJenisSuratTugas('id="selectJenisSuratTugas" name="suratTugas[jenisSuratTugas]"', '', FALSE); ?>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2"></span>
                                <div class="input-prepend">
                                    <span class="add-on add-on-custom-w3"><label><input type="checkbox" value='0' id="nonPelatihan" name="nonPelatihan" class="input-large product-list"> Non Pengembangan Kompetensi</label></span>
                                </div>
                                <div class="input-prepend">
                                    <span class="add-on add-on-custom-w3"><label><input type="checkbox" value='1' id="pelatihan" name="pelatihan" class="input-large product-list"> Pengembangan Kompetensi</label></span>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2">Bidang Kompetensi</span>
                                <select class="input-large" name="suratTugas[bidangPelatihan]" id="bidangPelatihan" class="standartInputWidth" disabled>
                                    <option value="">...</option>
                                    <?php
                                    foreach ($dataDropdownMstBidangPelatihan as $key => $value) {
                                        echo '<option value="' . $value['MBP_KODE'] . '">' . $value['MBP_NAMA'] . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </td>
                    </tr>
                    <tr class="trgrupx">
                        <td style="width: 818px; overflow: hidden;">
                            <div class="input-prepend"><span class="add-on add-on-custom-w2">Nama Pelatihan</span>
                                <input type="text" id="inputInfoNamaPelatihanSuratTugas" name="suratTugas[infoNamaPelatihanSuratTugas]">
                            </div>
                            <button type="button" id="btnContainerPelatihanSuratTugas" class="btn btn-info"><i
                                    class="fa fa-lg fa-search"></i></button>
                            <button type="button" id="btnHapusPelatihanSuratTugas" class="btn btn-danger"><i
                                    class="fa fa-lg fa-times"></i></button>
                            <div class="well" id="containerPelatihanSuratTugas" style="margin-top: 5px; display: none;">
                                <div class="row-fluid">
                                    <div class="span6">
                                        <h4 style="margin-left: 4px; margin-top: 4px;">Cari Pelatihan</h4>
                                    </div>
                                    <div class="span6" style="text-align: right;">
                                        <button type="button" id="btnTutupPencarianPelatihan" class="btn btn-danger">
                                            <i class="fa fa-lg fa-caret-up"></i> Tutup Pencarian
                                        </button>
                                    </div>
                                    <div>
                                        <input type="checkbox" id="chkTanggalPelatihanSuratTugas" name="pelatihan[chkTanggalPelatihanSuratTugas]">
                                        <div class="input-prepend"><span
                                                class="add-on add-on-custom-w2">Tanggal Pelatihan</span>
                                            <div id="dateTanggalAwalPelatihanSuratTugas" class="input-append date">
                                                <input class="input-date date-masked" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="pelatihan[tanggalAwalPelatihanSuratTugas]" id="inputTanggalAwalPelatihanSuratTugas" data-placement="bottom">
                                                <span class="add-on">
                                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="input-prepend"><span class="add-on">s/d</span>
                                            <div id="dateTanggalAkhirPelatihanSuratTugas" class="input-append date">
                                                <input class="input-date date-masked" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="pelatihan[tanggalAkhirPelatihanSuratTugas]" id="inputTanggalAkhirPelatihanSuratTugas" data-placement="bottom">
                                                <span class="add-on">
                                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <input type="checkbox" id="chkNamaPelatihanSuratTugas" name="pelatihan[chkNamaPelatihanSuratTugas]">
                                        <div class="input-prepend"><span class="add-on add-on-custom-w2">Nama Pelatihan</span>
                                            <input type="text" id="inputNamaPelatihanSuratTugas" name="pelatihan[namaPelatihanSuratTugas]">
                                        </div>
                                        <button type="button" id="btnSubmitCariPelatihan" class="btn btn-primary"><i class="fa fa-lg fa-search"></i> Cari </button>
                                    </div>
                                </div>
                                <div style="margin-top: 4px;">
                                    <table id="tblCariPelatihan">
                                        <thead>
                                            <tr>
                                                <th>Pilih</th>
                                                <th>Tanggal Mulai</th>
                                                <th>Tanggal Selesai</th>
                                                <th>Nama Pelatihan</th>
                                                <th>Jenis Kegiatan</th>
                                                <th>Jenis Diklat</th>
                                                <th>Bidang Pelatihan</th>
                                                <th>Sub Bidang Pelatihan</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbdCariPelatihan"></tbody>
                                    </table>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr class="trgrupx">
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2">No. Surat Undangan/Permintaan</span>
                                <input type="text" id="inputNoSuratUndanganPelatihan" name="suratTugas[noSuratUndanganPelatihan]">
                            </div>
                        </td>
                    </tr>
                    <tr class="trgrupx">
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2">Tgl Surat Undangan/Permintaan</span>
                                <div id="dateTanggalSuratUndangan" class="input-append date">
                                    <input class="input-date date-masked" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="suratTugas[tanggalSuratUndanganPelatihan]" id="inputTanggalSuratUndanganPelatihan" data-placement="bottom">
                                    <span class="add-on">
                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                    </span>
                                </div>
                            </div>
                        </td>

                    </tr>
                    <tr class="trGroupUnd">
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2">No. Surat Undangan</span>
                                <input type="text" id="inputNoSuratUndangan" name="suratTugas[noSuratUndangan]">
                            </div>
                        </td>
                    </tr>
                    <tr class="trGroupUnd">
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2">Jenis Surat Tugas</span>
                                <select class="input-large" id="jenisSuratTugasx" name="suratTugas[jenisSuratTugasx]">
                                    <option value="1">Surat Izin Meninggalkan Tugas RSS</option>
                                    <option value="2">Surat Tugas</option>
                                </select>
                            </div>
                        </td>
                    </tr>
                    <tr class="trGroupHide2">
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2" style="height: 50px;">Tujuan</span>
                                <textarea type="text" id="inputTujuan" name="suratTugas[inputTujuan]" style="width: 600px; height: 50px; resize: none;" required></textarea>
                            </div>
                        </td>
                    </tr>
                    <tr class="trGroupUnd">
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2">Tanggal Surat Undangan</span>
                                <div id="dateTanggalSuratUndangan" class="input-append date">
                                    <input class="input-date date-masked" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="suratTugas[tanggalSuratUndangan]" id="inputTanggalSuratUndangan" data-placement="bottom">
                                    <span class="add-on">
                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                    </span>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr class="trGroupUnd">
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2">Asal Surat Undangan</span>
                                <input type="text" id="inputAsalSuratUndangan" name="suratTugas[asalSuratUndangan]">
                            </div>
                        </td>
                    </tr>
                    <tr class="trGroupUnd">
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2">Tanggal Pelaksanaan Acara</span>
                                <div id="dateTanggalAwalPelaksanaanUndangan" class="input-append date">
                                    <input class="input-date date-masked" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="suratTugas[tanggalAwalPelaksanaanUndangan]" id="inputTanggalAwalPelaksanaanUndangan" data-placement="bottom">
                                    <span class="add-on">
                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                    </span>
                                </div>
                                <div id="dateTanggalAkhirPelaksanaanUndangan" class="input-append date">
                                    <input class="input-date date-masked" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="suratTugas[tanggalAkhirPelaksanaanUndangan]" id="inputTanggalAkhirPelaksanaanUndangan" data-placement="bottom">
                                    <span class="add-on">
                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="input-prepend">
                                <span class="add-on add-on-custom-w3"><label><input type="checkbox" value='0' id="revisiTanggal" name="revisiTanggal" class="input-large product-list2"> Revisi Tanggal Akhir</label></span>
                            </div>
                        </td>
                    </tr>
                    <tr class="trGroupUnd">
                        <td>
                            <div class="input-prepend" style="height: 38px;">
                                <span class="add-on add-on-custom-w2" style="height: inherit">Lokasi</span>
                                <textarea type="text" id="lokasi" name="suratTugas[lokasi]" style="width: 600px; height: 30px; resize: none;"></textarea>
                            </div>
                        </td>
                    </tr>
                    <tr class="trGroupUnd">
                        <td>
                            <div class="input-prepend">
                                <span class="add-on add-on-custom-w2">Propinsi</span>
                                <?php dropdownPropinsi('id="propinsi" name="suratTugas[propinsi]" class="input-large"', '', FALSE); ?>
                            </div>
                        </td>
                    </tr>
                    <tr class="trGroupUnd">
                        <td>
                            <div class="input-prepend">
                                <span class="add-on add-on-custom-w2" style="height: inherit">
                                    <i>Catatan Perihal</i>
                                </span>
                                <input type="text" style="width: 180px; " id="depanPerihal" name="suratTugas[depanPerihal]" value="Perjalanan Dinas Dalam Rangka">
                            </div>
                            <i>** Akan Ditambahkan di Depan Perihal</i>
                        </td>
                    </tr>
                    <tr class="trGroupUnd">
                        <td>
                            <div class="input-prepend" style="height: 88px;">
                                <span class="add-on add-on-custom-w2" style="height: inherit">Perihal <br></span>
                                <textarea type="text" id="perihalSurat" name="suratTugas[perihalSurat]" style="width: 600px; height: 80px; resize: none;"></textarea>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2">No. Surat Tugas</span>
                                <input type="text" id="inputNoSuratTugas" name="suratTugas[noSuratTugas]" required>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2">Tanggal Order Surat Tugas</span>
                                <div id="dateTanggalOrder" class="input-append date">
                                    <input class="input-date date-masked" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="suratTugas[tanggalOrderSuratTugas]" id="inputTanggalOrder" data-placement="bottom" readonly>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="input-prepend">
                                <span class="add-on add-on-custom-w2">Tanggal Surat Tugas</span>
                                <div id="dateTanggalSuratTugas" class="input-append date">
                                    <input class="input-date date-masked" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="suratTugas[tanggalSuratTugas]" id="inputTanggalSuratTugas" data-placement="bottom" required>
                                    <span class="add-on">
                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="input-append">
                                <span class="add-on" style="width: 120px;">
                                    <label><input id="rekamKehadiran" name="rekamKehadiran" type="checkbox" class="checkbox-margin" value=""/> Rekam Kehadiran</label>
                                </span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2">Jumlah Jam</span>
                                <div id="dateTanggalOrder" class="input-append">
                                    <input class="input-date" style="top:5px" type="text" name="suratTugas[jumlahJam]" id="jumlahJam" disabled>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="input-prepend">
                                <span class="add-on add-on-custom-w2">Tanda Tangan Instalasi/Unit</span>
                                <?php showDropdownSatkerTree('name="suratTugas[satkerSuratTugas]" id="selectSatkerSuratTugas" style="width: 350px;" required') ?>
                            </div>
                        </td>
                    </tr>
                    <tr class="trGroupHide1">
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2">Alokasi Biaya</span>
                                <select class="input-large" id="alokasiBiaya" name="suratTugas[alokasiBiaya]">
                                    <option value="1">Perjadin</option>
                                    <option value="2">Bank SDM</option>
                                    <option value="4">Half Sponsorship</option>
                                    <option value="5">Full Sponsorship</option>
                                    <option value="6">Tidak Ada</option>
                                </select>
                            </div>
                        </td>
                    </tr>
                    <tr class="trKetBatal">
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2">Keterangan Batal</span>
                                <input type="text" id="keteranganBatal" name="suratTugas[keteranganBatal]">
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </form>
    </div>
    <div class="modal-footer">
        <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Batal</button>
        <button id="btnSimpanSuratTugas" class="btn btn-success">Simpan</button>
    </div>
</div> <!--END OF MODAL-->

<div id="mdlPegawaiSuratTugas2" class="modal hide fade modal-extra-width" tabindex="-1" role="dialog" aria-labelledby="mdlPegawaiSuratTugas2Label" aria-hidden="true" data-keyboard="false">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlPegawaiSuratTugas2Label">Cetak Surat Tugas</h3>
    </div>
    <div class="modal-body">
        <div class="progress progress-striped active">
            <div class="bar progress-custom hide">
            </div>
        </div>
        <div class="row-fluid">
            <div class="span5 well">
                <div class="">
                    <h4>Cari Pegawai</h4>
                    <input type="hidden" id="hiddenTrIdSuratTugasPegawai2">
                    <input type="hidden" id="hiddenTrIdPelatihanPegawai2">

                    <form id="frmCariPegawai2">
                        <input type="hidden" id="hiddenEnableCariPegawai2" name="hiddenEnableCariPegawai2" value="0">
                        <table id="tblFilterCariDataPegawai">
                            <tr>
                                <td style="width: 20px;">
                                    <input type="radio" id="radNamaCariDataPegawai2" name="radCariDataPegawai2" value="nama" checked>
                                </td>
                                <td style="width: 100px;"><label for="radNamaCariDataPegawai2">Nama</label></td>
                                <td>
                                    <input type="text" id="inputNamaCariDataPegawai2" name="namaCariDataPegawai">
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <input type="radio" id="radNipCariDataPegawai2" name="radCariDataPegawai2" value="nip">
                                </td>
                                <td><label for="radNipCariDataPegawai2">NIP</label></td>
                                <td>
                                    <input type="text" id="inputNipCariDataPegawai2" name="nipCariDataPegawai">
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <input type="radio" id="radSatkerCariDataPegawai2" name="radCariDataPegawai2" value="satker">
                                </td>
                                <td><label for="radSatkerCariDataPegawai2">Satuan Kerja</label></td>
                                <td>
                                    <?php showDropdownSatkerByUserPrivilege('name="satkerCariDataPegawai" id="selectSatkerCariDataPegawai2" style="width: 350px;"'); ?>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                </td>
                                <td>
                                    <button type="button" id="btnSubmitCariDataPegawai2" class="btn btn-success"><i class="fa fa-lg fa-search"></i> Cari
                                    </button>
                                </td>
                            </tr>
                        </table>
                    </form>
                </div>
                <div class="">
                    <table id="tblCariPegawai2">
                        <thead>
                            <tr>
                                <th>
                                    <input type="checkbox" id="chkAllTblCariPegawai2">
                                </th>
                                <th>Nama Pegawai</th>
                                <th>NIP</th>
                                <th>Satuan Kerja</th>
                                <th>Jabatan</th>
                                <th>Gol.</th>
                            </tr>
                        </thead>
                        <tbody id="tbdCariPegawai2"></tbody>
                    </table>
                </div>
            </div>
            <div class="span1" id="spanTengah">
                <div class="btn-group center">
                    <button type="button" id="btnConfirmParticipant3" class="btn btn-primary">>></button>
                </div>
            </div>
            <div class="span6 well">
                <div class="row-fluid">
                    <h4>Pegawai Terdaftar Transaksi</h4>
                    <div class="btn-group right" style="padding-right: 0px;">
                        <button type="button" id="btnUbahTembusanSuratTugas2" class="btn btn-warning"><i class="fa fa-lg fa-edit"></i> Ubah Tembusan
                        </button>
                        <button type="button" id="btnCetakSuratTugas2" class="btn btn-primary"><i class="fa fa-lg fa-print"></i> Cetak
                        </button>
                        <button type="button" id="btnCetakSuratTugasRevisi2" class="btn btn-primary" disabled><i class="fa fa-lg fa-print"></i> Cetak Revisi
                        </button>
                    </div>
                    <table id="tblPegawaiSuratTugas2">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pegawai</th>
                                <th>NIP</th>
                                <th>Satuan Kerja</th>
                                <th>Jabatan</th>
                                <th>Gol.</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tbdListPegawaiPelatihan2"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
    </div>
</div> <!--END OF MODAL-->

<div id="mdlPegawaiSuratTugas" class="modal hide fade modal-extra-width" tabindex="-1" role="dialog" aria-labelledby="mdlPegawaiSuratTugasLabel" aria-hidden="true" data-keyboard="false">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlPegawaiSuratTugasLabel">Cetak Surat Tugas</h3>
    </div>
    <div class="modal-body">
        <div class="progress progress-striped active">
            <div class="bar progress-custom hide">
            </div>
        </div>
        <div class="row-fluid">
            <div class="span3 well" style="width:345px;">
                <div class="">
                    <h4>Cari Pegawai</h4>
                    <!-- store transaction ID -->
                    <input type="hidden" id="hiddenTrIdSuratTugasPegawai">
                    <input type="hidden" id="hiddenTrIdPelatihanPegawai">
                    <form id="frmCariPegawai">
                        <input type="hidden" id="hiddenEnableCariPegawai" name="hiddenEnableCariPegawai" value="0">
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
                                <td>
                                    <input type="radio" id="radSatkerCariDataPegawai" name="radCariDataPegawai" value="satker">
                                </td>
                                <td><label for="radSatkerCariDataPegawai">Satuan Kerja</label></td>
                                <td>
                                    <?php showDropdownSatkerByUserPrivilege('name="satkerCariDataPegawai" id="selectSatkerCariDataPegawai" style="width: 200px;"'); ?>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                </td>
                                <td>
                                    <button type="button" id="btnSubmitCariDataPegawai" class="btn btn-success"><i class="fa fa-lg fa-search"></i> Cari
                                    </button>
                                </td>
                            </tr>
                        </table>
                    </form>
                </div>
                <div class="">
                    <table id="tblCariPegawai">
                        <thead>
                            <tr>
                                <th>
                                    <input type="checkbox" id="chkAllTblCariPegawai">
                                </th>
                                <th>Nama Pegawai</th>
                                <th>NIP</th>
                                <th>Satuan Kerja</th>
                                <th>Jabatan</th>
                                <th>Gol.</th>
                            </tr>
                        </thead>
                        <tbody id="tbdCariPegawai"></tbody>
                    </table>
                </div>
            </div>
            <div class="span1" id="spanTengah" style="width:2%">
                <div class="btn-group center">
                    <button type="button" id="btnConfirmParticipant" class="btn btn-primary">>></button>
                </div>
            </div>
            <div class="span3 well" style="width:345px;">
                <div class="">
                    <table id="tempPegawai">
                        <thead>
                            <tr>
                                <th style="padding: 10px;">Nama Pegawai</th>
                                <th style="padding: 10px;">NIP</th>
                                <th style="padding: 10px;">Peserta <input type="checkbox" id="chkAllPeserta"></th>
                                <th style="padding: 10px;">Pembicara <input type="checkbox" id="chkAllPembicara"></th>
                            </tr>
                        </thead>
                        <tbody id="tbdTemp"></tbody>
                    </table>
                </div>
            </div>
            <div class="span1" id="spanTengah" style="width:2%">
                <div class="btn-group center">
                    <button type="button" id="btnConfirmParticipant2" class="btn btn-primary">>></button>
                </div>
            </div>
            <div class="span3 well" style="width:345px;">
                <div class="row-fluid">
                    <h4>Pegawai Terdaftar Transaksi</h4>
                    <div class="btn-group right" style="padding-right: 0px;">
                        <button type="button" id="btnUbahTembusanSuratTugas" class="btn btn-warning"><i class="fa fa-lg fa-edit"></i> Ubah Tembusan
                        </button>
                        <button type="button" id="btnCetakSuratTugas" class="btn btn-primary"><i class="fa fa-lg fa-print"></i> Cetak
                        </button>
                        <button type="button" id="btnCetakSuratTugasRevisi" class="btn btn-primary" disabled><i class="fa fa-lg fa-print"></i> Cetak Revisi
                        </button>
                    </div>
                    <table id="tblPegawaiSuratTugas">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pegawai</th>
                                <th>NIP</th>
                                <th>Satuan Kerja</th>
                                <th>Jabatan</th>
                                <th>Gol.</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tbdListPegawaiPelatihan"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
    </div>
</div> <!--END OF MODAL-->

<div id="mdlTembusanSuratTugas" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="mdlTembusanSuratTugasLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <h3 id="mdlTembusanSuratTugasLabel">Tembusan</h3>
    </div>
    <div class="modal-body">
        <div class="row-fluid">
            <div class="">
                <h4 style="display: inline;">Tembusan Surat Tugas</h4>
                <button id="btnTambahSatkerTembusanSuratTugas" class="btn btn-primary"><i class="fa fa-lg fa-plus"></i>
                </button>
                <table id="tblSatkerTembusanSuratTugas">
                    <tbody id="tbdSatkerTembusanSuratTugas">
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button id="btnTutupMdlTembusanSuratTugas" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
        <button id="btnCetakSuratTugasTanpaTembusan" class="btn btn-warning" data-dismiss="modal" aria-hidden="true">Cetak Tanpa Tembusan</button>
        <button id="btnSimpanTembusanSuratTugas" class="btn btn-success"><i class="fa fa-lg fa-save"></i>Simpan</button>
    </div>
</div> <!--END OF MODAL-->

<div id="mdlDetailorRekap" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="mdlDetailorRekapLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <h3 id="mdlDetailorRekapLabel">Cetak</h3>
    </div>
    <div class="modal-body">
        <div class="row-fluid">
            <div>

                <button id="btnCetakDetail" class="btn btn-success"><i class="fa fa-lg fa-print"></i>Cetak Detail</button>
                <button id="btnCetakRekap" class="btn btn-success"><i class="fa fa-lg fa-print"></i> Cetak Rekap </button>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button id="btnTutupmdlDetailorRekap" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
    </div>
</div> <!--END OF MODAL-->

<div id="mdlUnggahIjazah" class="modal hide fade modal-extra-width" tabindex="-1" role="dialog" aria-labelledby="mdlUnggahIjazahLabel" aria-hidden="true" data-keyboard="false">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlUnggahIjazahLabel">Daftar Peserta Pelatihan</h3>
    </div>
    <div class="modal-body">
        <div class="row-fluid">
            <div class="well">
                <div class="row-fluid">
                    <form id="formUploadIjazah">
                        <input type="hidden" id="hiddenTrIdSuratTugasPegawaii" name="hiddenTrIdSuratTugasPegawaii">
                        <table id="tblPegawaiSuratTugasUploadIjazah">
                        </table>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button id="btnTutupUploadIjazah" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
        <button id="btnSimpanUploadIjazah" class="btn btn-info" aria-hidden="true">Simpan</button>
    </div>
</div>

<div id="modalVerifPeserta" class="modal hide fade modal-extra-width" tabindex="-1" role="dialog" aria-labelledby="modalVerifPeserta" aria-hidden="true" data-keyboard="false">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="modalVerifPeserta">Daftar Peserta Pelatihan</h3>
    </div>
    <div class="modal-body">
        <div class="row-fluid">
            <div class="well">
                <div class="row-fluid">
                    <input type="hidden" id="hiddenTrIdSuratTugasPegawaiGanti" name="hiddenTrIdSuratTugasPegawaiGanti">
                    <form class="form-horizontal" method="post">
                        <table id="table_list_peserta_surat_tugas" class="table  table-condensed compact" style="width:100%;">
                            <thead>
                                <tr>
                                    <th class="header-cell">NO</th>
                                    <th class="header-cell">PROSES</th>
                                    <th class="header-cell">NAMA PESERTA</th>
                                    <th class="header-cell">NIP</th>
                                    <th class="header-cell">SATUAN KERJA</th>
                                    <th class="header-cell">JENIS PESERTA</th>
                                    <th class="header-cell">PESERTA SEBELUMNYA</th>
                                </tr>
                            </thead>
                        </table>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button id="btnTutupUploadIjazah" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
    </div>
</div> 

<div id="modalGantiPesertaDiklit" class="modal fade" role="dialog" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header btn-warning">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><b>X</b></button>
                <h4 class="modal-title">GANTI PESERTA YANG BERANGKAT</h4>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" method="post" id="formGantiPesertaDiklit">
                    <input type="hidden" id="hiddenIdPesertaYangDiganti" name="hiddenIdPesertaYangDiganti">
                    <!-- <input type="hidden" id="hiddenTrIdSuratTugasPegawaiGanti" name="hiddenTrIdSuratTugasPegawaiGanti"> -->
                    <div class="form-group">
                        <label>Peserta Pengganti</label>
                        <?php showDropdownPegawai('name="inputPegawaiPengganti" id="inputPegawaiPengganti" style="width: 350px;"'); ?>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" data-dismiss="modal" aria-hidden="true"> Tutup </button>
                <button id="btnSimpanGantiPeserta" type="button" class="btn btn-primary"> Simpan</button>
            </div>
        </div>
    </div>
</div>

<!-- --------------------------------------------------------------------------------------------- -->

<div id="modalBatalDenganAlasan" class="modal fade" role="dialog" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header btn-danger">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><b>X</b></button>
                <h4 class="modal-title">BATAL SURAT TUGAS</h4>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" method="post" id="formBatalSuratTugas">
                    <input type="hidden" id="hiddenIdHapus" name="hiddenIdHapus">
                    <div class="col-md-12 col-sm-12" style="padding:0px 0px 0px 0px">
                        <div class="form-group">
                            <label>Keterangan</label>
                            <textarea class="form-control" name="keteranganBatal" id="idKeteranganBatal"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" data-dismiss="modal" aria-hidden="true"> Tutup </button>
                <button id="btnHapusSuratTugas" type="button" class="btn btn-danger"><i class="fa fa-lg fa-trash"></i> Simpan</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script type="text/javascript">
    var $tblSuratTugas = null;

    $(document).ready(function () {
        /***************************************************************************
         * GLOBAL VAR
         ***************************************************************************/
        numeral.language('id');
        $('#selectSatkerCariDataPegawai2').select2();
        $('#inputPegawaiPengganti').select2();

        var tblSuratTugasInitialized = false;
        // surat tugas
        $tblSuratTugas = $('#tblSuratTugas').DataTable({
            scrollY: "350px",
            scrollX: true,
            paging: false,
            //scrollCollapse: true,
            dom: 't',

            fnRowCallback: function (nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                if (aData.batal == '2')
                {
                    $('td', nRow).css('background-color', 'rgb(245 206 206)');
                }
                // else if ( aData[0] == "0" )
                // {
                //     $('td', nRow).css('background-color', 'Orange');
                // }
            },

            ajax: {
                url: '<?php echo site_url('sdm/trans_surat_tugas/loadDataListSuratTugas'); ?>',
                type: 'post',
                dataType: 'json',
                data: function () {
                    // to prevent to be executed on document ready
                    if (tblSuratTugasInitialized) {
                        return $('#frmFilterCetakSurat').serializeObject();
                    }
                }
            },
            columns: [
                {"data": "no_surat_tugas", title: 'No. Surat Tugas'},
                {"data": "jenis_surat_tugas", title: 'Kategori Surat'},
                {"data": "perihal_surat_tugas", title: 'Perihal'},
                {"data": "propinsi", title: 'Lokasi'},
                {"data": "tanggal_surat_tugas", title: 'Tanggal Surat Tugas'},
                {"data": "tanggal_order2", title: 'Tanggal Order'},
                {"data": "tanggal_selesai", title: 'Tanggal Selesai'},
                {"data": "waktuTempuh", title: 'Durasi'},
                {"data": "zenis", title: 'Jenis Surat Tugas'},
                {"data": "alokasi", title: 'Alokasi Biaya'},
                {"data": "peserta", title: 'Peserta'},
                {
                    data: null,
                    title: '',
                    render: function (data, type, full, meta) {
                        var html = '<div class="btn-group">';
                        var disable = '';
                        // html += '<button type="button" class="btn btn-warning btnUbahSuratTugas">Ubah</button>';
                        if (data.batal == '0') {
                            if (data.statusSPJ !== null && data.statusSPJ.includes('3')) {
                                html += '<button type="button" class="btn btn-warning btnUbahSuratTugas" disabled>Ubah</button>';
                            } else {
                                html += '<button type="button" class="btn btn-warning btnUbahSuratTugas">Ubah</button>';
                            }

                            html += '<button type="button" class="btn btn-info btnDetailSuratTugas">Cetak Surat Tugas</button>';

                            if (data.isFelatihan == 1) {
                                html += '<button type="button" class="btn btn-success UploadIjazah">Unggah Sertifikat</button>';
                            } else {
                                html += '<button type="button" class="btn btn-success UploadIjazah" disabled>Bukan Pelatihan</button>';
                            }

                            if (data.statusSPJ !== null) {
                                html += '<button type="button" class="btn btn-inverse btnGantiPeserta">Ganti Peserta</button>';
                            } else {
                                html += '<button type="button" class="btn btn-inverse btnGantiPeserta" disabled>Ganti Peserta</button>';
                            }

                            if (data.statusSPJ === null || data.statusSPJ!='') {
                                html += '<button type="button" class="btn btn-danger btnBatalSuratTugas">Batal</button>';
                            } else {
                                html += '<button type="button" class="btn btn-danger btnBatalSuratTugas" disabled>Batal</button>';
                            }

                            if (data.GANTI_TANGGAL === null) {
                                html += '<button type="button" class="btn btn-primary btnCetakUlang" disabled>Cetak Ulang</button>';
                            } else {
                                html += '<button type="button" class="btn btn-primary btnCetakUlang">Cetak Ulang</button>';
                            }

                        } else {
                            html += '<button type="button" class="btn btn-warning btnUbahSuratTugas">Lihat Detail Surat Tugas</button>';
                            // $('#btnSimpanSuratTugas').hide();
                        }
                        html += '</div>';

                        return html;
                    }
                },
                {
                    data: null,
                    title: 'Selesai',
                    render: function (data, type, full, meta) {
                        if (data.batal == '0') {
                            if (data.tanggal_selesai == null) {
                                var html = '<div class="input-prepend input-append"><span class="add-on" style="width: 120px;"><input id="selesai" name="selesai" type="checkbox" class="checkbox-margin" value=""/></span></div>';
                            } else {
                                var html = '<div class="input-prepend input-append" disabled><span class="add-on" style="width: 120px;"><input id="selesai" name="selesai" type="checkbox" class="checkbox-margin" value="" checked disabled/></span></div>';
                            }
                            return html;
                        } else {
                            var html = '<div class="input-prepend input-append"></div>';
                            return html;
                        }
                    }
                }
            ],
            rowCallback: function (row, data, index) {
                var no = index + 1;

                $(row).find('td:eq(0)').html(no);
            },
            initComplete: function (settings, json) {
                tblSuratTugasInitialized = true;
            }
        });

        var $tblPegawaiSuratTugas2 = $('#tblPegawaiSuratTugas2').DataTable({
            scrollY: "564px",
            scrollX: true,
            paging: false,
            dom: 't',
            fnRowCallback: function (nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                let no = iDisplayIndex + 1;

                $(nRow).find('td:eq(0)').html(no);

                if (aData.nama != aData.pengganti)
                {
                    $('td', nRow).css('background-color', 'rgb(245 206 206)');
                }
            },
            ajax: {
                url: '<?php echo site_url('sdm/trans_surat_tugas/loadDataPegawaiSuratTugas'); ?>',
                type: 'post',
                data: function () {
                    var postObj = {};

                    postObj['hiddenTrIdSuratTugasPegawai'] = $('#hiddenTrIdSuratTugasPegawai2').val();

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
                    name: "golongan_pegawai",
                    render: function (data, type, full, meta) {

                        var html = '<div class="btn-group">';

                        html += '<button type="button" class="btn btn-danger btnHapusPegawaiSuratTugas2"><i class="fa fa-lg fa-times"></i></button>';

                        html += '</div>';

                        return html;
                    }
                },
                {data: "tr_id_surat_tugas", name: "tr_id_surat_tugas", visible: false}
            ],
            rowCallback: function (row, data, index) {
                var no = index + 1;

                $(row).find('td:eq(0)').html(no);
            }
        });

        $table_list_peserta_surat_tugas = $('#table_list_peserta_surat_tugas').DataTable({
            scrollY: true,
            scrollX: true,
            scrollCollapse: true,
            pagingType: 'full_numbers',
            pageLength: 5,
            bLengthChange: false,
            bFilter: false,
            bSort: false,
            keys: true,
            deferRender: true,
            searching: false,
            columns: [
            {data: null, name: "no"},
            {
                data: null,
                render: function (data, type, row) {
                    var disabled = ''
                    var nama = ' Ganti Peserta'
                    if(row.status_spj=='3'){
                        disabled='disabled';
                        nama=' Sudah Realisasi';
                    }
                    var buttonAksi = '&nbsp;&nbsp;<button class="btn btn-warning btn-xs btn-ganti-peserta" '+disabled+'><i class="icon icon-white glyphicon glyphicon-edit"></i>'+nama+'</button>';
                    return buttonAksi;
                },
            },
            {data: "pengganti", name: "pengganti"},
            {data: "nip", name: "nip"},
            {data: "satuan_kerja", name: "satuan_kerja"},
            {data: "jenis_tenaga_kerja", name: "jenis_tenaga_kerja"},
            {
                data: "nama",
                name: "nama",
                render: function (data, type, row) {
                    var html = '';
                    if (row.nama == row.pengganti) {
                        return html;
                    } else {
                        return row.nama;
                    }
                },
            }
            ],
            rowCallback: function (row, data, index) {
                var no = index + 1;
                $(row).find('td:eq(0)').html(no);
                $('td', row).attr('nowrap', 'nowrap');
            }
        });

        var $tblPegawaiSuratTugasUploadIjazah = $('#tblPegawaiSuratTugasUploadIjazah').DataTable({
            scrollY: "300px",
            scrollX: false,
            scrollCollapse: true,
            paging: false,
            dom: 't',
            fnRowCallback: function (nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                if (aData.nama != aData.pengganti)
                {
                    $('td', nRow).css('background-color', 'rgb(245 206 206)');
                }
            },
            ajax: {
                url: '<?php echo site_url('sdm/trans_surat_tugas/loadDataPegawaiSuratTugas'); ?>',
                type: 'post',
                data: function () {
                    var postObj = {};

                    postObj['hiddenTrIdSuratTugasPegawai'] = $('#hiddenTrIdSuratTugasPegawai').val();

                    return postObj;
                }
            },
            columns: [
                {
                    data: null,
                    name: 'no',
                    title: 'No.',
                    className: 'col-center'
                },
                {data: "nama", title: "nama"},
                {data: "nip", title: "NIP"},
                {data: "satuan_kerja", title: "Satuan Kerja"},
                {data: "jenis_tenaga_kerja", title: "Jenis Tenaga Kerja"},
                {data: "golongan_pegawai", title: "Golongan Pegawai"},
                {
                    "data": "jamPelatihan",
                    "title": "Jumlah Jam",
                    "className": 'col-right dt-inline-edit',
                    "customElmType": 'input',
                    "render": function (data, type, row) {
                        var html = '';
                        html += '<input type="text" name="trid_' + row.DT_RowId + '[inputJamPelatihan]" class="inputJamPelatihan" value="' + numeral(data).format("0") + '"style="width: 20px;"> Jam';
                        return html;
                    }
                },
                {
                    "data": null,
                    "title": "Unggah File Sertifikat",
                    "className": 'col-right dt-inline-edit',
                    "customElmType": 'input',
                    "render": function (data, type, row) {
                        var html = '';
                        html += '<input class="standartInputWidth" type="file" name="trid_' + row.DT_RowId + '[filePelatihan]" id="filePelatihan">';
                        return html;
                    }
                },
                {
                    "data": null,
                    "title": "Lihat",
                    render: function (data, type, row) {
                        var disabledAttr = '';
                        var name = 'lihat';
                        if (data.sertipikat == 0) {
                            disabledAttr = 'disabled';
                            name = 'belum upload';
                        }

                        buttonAksi = '<button class="btn btn-warning" id="lihatDOkumen" data="id1_' + row.tr_id_surat_tugas + '_id2_' + row.DT_RowId + '"' + disabledAttr + '><i class="fa fa-lg fa-eye"></i>' + name + '</button>';
                        return buttonAksi;
                    },
                },
                        // {data: "tr_id_surat_tugas", name: "tr_id_surat_tugas", visible: false}
            ],
            rowCallback: function (row, data, index) {
                var no = index + 1;

                $(row).find('td:eq(0)').html(no);
            }
        });

        var $tblPegawaiSuratTugas = $('#tblPegawaiSuratTugas').DataTable({
            scrollY: "564px",
            scrollX: true,
            paging: false,
            dom: 't',
            ajax: {
                url: '<?php echo site_url('sdm/trans_surat_tugas/loadDataPegawaiSuratTugas'); ?>',
                type: 'post',
                data: function () {
                    var postObj = {};

                    postObj['hiddenTrIdSuratTugasPegawai'] = $('#hiddenTrIdSuratTugasPegawai').val();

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
                    name: "golongan_pegawai",
                    render: function (data, type, full, meta) {

                        var html = '<div class="btn-group">'
                                ;

                        html += '<button type="button" class="btn btn-danger btnHapusPegawaiSuratTugas" id="btnHapusPegawaiSuratTugas'+data.nip+'"><i class="fa fa-lg fa-times"></i></button>';

                        html += '</div>';

                        return html;
                    }
                },
                {data: "tr_id_surat_tugas", name: "tr_id_surat_tugas", visible: false}
            ],
            rowCallback: function (row, data, index) {
                var no = index + 1;

                $(row).find('td:eq(0)').html(no);
            },
            createdRow: function (row, data, index) {
                if(data.nama != data.pengganti)
                    $(row).css("background-color", "#f56995");
          }
        });

        $(document).on('click', '.btnGantiPeserta', function () {
            $('hiddenTrIdSuratTugasPegawaiGanti').val('');
            var $this = $(this), $currentTr = $this.closest('tr'), trId = $currentTr.prop('id'), data = $tblSuratTugas.row($currentTr).data();
            var postObj = {};
            postObj['hiddenTrIdSuratTugasPegawai'] = trId;
            $('#hiddenTrIdSuratTugasPegawaiGanti').val(trId);
            $.ajax({
                type: 'POST',
                url: "<?php echo site_url('sdm/trans_surat_tugas/loadDataPegawaiSuratTugasChange'); ?>",
                data: postObj,
                dataType: 'json',
                beforeSend: function () {
                    $("#loading").modal('show');
                    $table_list_peserta_surat_tugas.clear().draw();
                },
                error: function (xhr, status) {
                    $('#loading').modal('hide');
                    bootbox.alert("Terjadi masalah saat request data. Hubungi Administrator");
                },
                success: function (response) {
                    $("#loading").modal('hide');
                    if (response.data.length > 0) {
                        $table_list_peserta_surat_tugas.rows.add(response.data).draw();
                        $('#modalVerifPeserta').modal('show');
                    } else {
                        showNotification('error', 'Data peserta tidak ditemukan.');
                    }
                }
            });

        });

        var $tblCariPegawai = $('#tblCariPegawai').DataTable({
            scrollY: "460px",
            scrollX: true,
            scrollCollapse: true,
            paging: false,
            dom: 't',
            ajax: {
                url: '<?php echo site_url('sdm/trans_surat_tugas/listPegawaiAktif'); ?>',
                type: 'post',
                data: function () {
                    var postObj = $('#frmCariPegawai').serializeObject();

                    postObj['hiddenTrIdSuratTugas'] = $('#hiddenTrIdSuratTugasPegawai').val();
                    postObj['hiddenTrIdPelatihan'] = $('#hiddenTrIdPelatihanPegawai').val();
// postObj['radCariDataPegawai'] = $('#radCariDataPegawai').val();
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

        var $tblCariPegawai2 = $('#tblCariPegawai2').DataTable({
            scrollY: "460px",
            scrollX: true,
//scrollCollapse: true,
            paging: false,
            dom: 't',
            ajax: {
                url: '<?php echo site_url('sdm/trans_surat_tugas/listPegawaiAktif'); ?>',
                type: 'post',
                data: function () {
                    var postObj = $('#frmCariPegawai2').serializeObject();

                    postObj['hiddenTrIdSuratTugas'] = $('#hiddenTrIdSuratTugasPegawai2').val();
                    postObj['hiddenTrIdPelatihan'] = $('#hiddenTrIdPelatihanPegawai2').val();
// postObj['radCariDataPegawai2'] = $('#radCariDataPegawai2').val();
                    return postObj;
                }
            },
            columns: [
                {
                    data: null,
                    render: function (data, type, full, meta) {
                        return '<input type="checkbox" class="selectPesertaTblCariPegawai2">';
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

        var $tempPegawai = $('#tempPegawai').DataTable({
            scrollY: "460px",
            scrollX: false,
            footer: false,
            dom: 't',
            columns: [
                {"data": "nama"},
                {"data": "nip"},
                {
                    data: 'peserta',
                    render: function (data, type, full, meta) {
                        return '<input type="checkbox" class="peserta" id="peserta' + full.DT_RowId + '" name="peserta">';
                    },
                    orderable: false
                },
                {
                    data: 'pembicara',
                    render: function (data, type, full, meta) {
                        return '<input type="checkbox" class="pembicara" id="pembicara' + full.DT_RowId + '" name="pembicara">';
                    },
                    orderable: false
                },
            ]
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

        $('input, textarea, select', '#frmCariPegawai2').on({
            'keypress': function (event) {
                if (event.keyCode == 13) {
                    $('#btnSubmitCariDataPegawai2').click();
                }
            },
            'focus': function (event) {
                var $this = $(this);
                $this.closest('tr').find('td:first').find('input:radio').prop('checked', true);
            }
        });

        $("input[type='button']").click(function () {

            var radioValue = $("input[id='isFelatihan']:checked").val();
            if (radioValue) {
                alert("Your are a - " + radioValue);
            }
        });

        $('#modalVerifPeserta').on('shown', function () {
            // $('.txt-info-keterangan-surat-tugas').text($objDiklit.PERIHAL);
            $table_list_peserta_surat_tugas.columns.adjust();
        });

        $('#modalVerifPeserta').on('hidden', function () {
            $table_list_peserta_surat_tugas.clear().draw();
        });

        $(document).on('click', '.btn-ganti-peserta', function (e) {
            e.preventDefault();
            $('#hiddenIdPesertaYangDiganti').val('');
            // $('#hiddenTrIdSuratTugasPegawaiGanti').val('');

            var row = $(this).closest('tr');
            $objGantiPegawai = $table_list_peserta_surat_tugas.row(row).data();

            $('#hiddenIdPesertaYangDiganti').val($objGantiPegawai.kode_pegawai);
            // $('#hiddenTrIdSuratTugasPegawaiGanti').val($objGantiPegawai.tr_id_det_surat_tugas);

            $('#modalGantiPesertaDiklit').modal('show');
        });

        $('.product-list').on('change', function () {
            $('.product-list').not(this).prop('checked', false);
        });

        $(document).on('change', '#chkAllTblCariPegawai', function () {
            var checkedState = $(this).is(':checked');

            $('.selectPesertaTblCariPegawai', '#tbdCariPegawai').each(function (i, val) {
                $(val).prop('checked', checkedState);
            });
        });

        $(document).on('change', '#chkAllPeserta', function () {
            var checkedState = $(this).is(':checked');
            var uncheckedState = $(this).is(':unchecked');

            if ($('#chkAllPeserta').is(":checked"))
            {
                $('.peserta', '#tbdTemp').each(function (i, val) {
                    var $thisTr = $(this).closest('tr');
                    var row = $tempPegawai.row($thisTr);
                    var dataRow = row.data();
                    dataRow.IS_EDIT1 = '1';
                    dataRow.IS_EDIT2 = null;
                    $('#chkAllPembicara').prop('checked', false);
                    $('#peserta').prop('checked', false);
                    $(val).prop('checked', checkedState);
                });
                $('.pembicara', '#tbdTemp').each(function (i, val) {
                    $(val).prop('checked', false);
                });
            } else {
                $('.peserta', '#tbdTemp').each(function (i, val) {
                    var $thisTr = $(this).closest('tr');
                    var row = $tempPegawai.row($thisTr);
                    var dataRow = row.data();
                    dataRow.IS_EDIT1 = null;
                    $('#chkAllPeserta').prop('checked', false);
                    $(val).prop('checked', checkedState);
                });
            }
        });

        $(document).on('change', '#chkAllPembicara', function () {
            var checkedState = $(this).is(':checked');
            var uncheckedState = $(this).is(':unchecked');

            if ($('#chkAllPembicara').is(":checked"))
            {
                $('.pembicara', '#tbdTemp').each(function (i, val) {
                    var $thisTr = $(this).closest('tr');
                    var row = $tempPegawai.row($thisTr);
                    var dataRow = row.data();
                    dataRow.IS_EDIT2 = '1';
                    dataRow.IS_EDIT1 = null;
                    $('#chkAllPeserta').prop('checked', false);
                    $('#pembicara').prop('checked', false);
                    $(val).prop('checked', checkedState);
                });
                $('.peserta', '#tbdTemp').each(function (i, val) {
                    $(val).prop('checked', false);
                });
            } else {
                $('.pembicara', '#tbdTemp').each(function (i, val) {
                    var $thisTr = $(this).closest('tr');
                    var row = $tempPegawai.row($thisTr);
                    var dataRow = row.data();
                    dataRow.IS_EDIT2 = null;
                    $('#chkAllPembicara').prop('checked', false);
                    $(val).prop('checked', checkedState);
                });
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

        $(document).on('click', '#tbdCariPegawai2 > tr > td:not(:first-child)', function () {
            var $this = $(this)
                    , $checkbox = $this.closest('tr').find('td').eq(0).find('input:checkbox')

                    ;

            if ($checkbox.is(':checked')) {
                $checkbox.prop('checked', false);
            } else {
                $checkbox.prop('checked', true);
            }

// action for chkAllTblCariPegawai2
            setChkAllTblCariPegawai2();
        });

        $(document).on('click', '#btnSimpanGantiPeserta', function (e) {
            e.preventDefault();

            if ($('#inputPegawaiPengganti').val() == '') {
                showNotification('error', 'Mohon isi Peserta pengganti.');
            } else {
                var txtMsg = "Ganti peserta dengan " + $('#inputPegawaiPengganti').select2('data').text;
                bootbox.confirm(txtMsg, function (confirm) {
                    if (confirm) {
                        params.KODE_PEGAWAI_PENGGANTI = $('#inputPegawaiPengganti').val();
                        params.KODE_PEGAWAI_DIGANTI = $('#hiddenIdPesertaYangDiganti').val();
                        params.ID_SURAT_TUGAS = $('#hiddenTrIdSuratTugasPegawaiGanti').val();

                        $.ajax({
                            url: "<?php echo site_url('sdm/trans_surat_tugas/changePeserta') ?>",
                            type: 'post',
                            async: true,
                            data: params,
                            dataType: 'json',
                            error: function (xhr, status) {
                                $('#loading').modal('hide');
                                bootbox.alert("Proses Gagal");
                            },
                            beforeSend: function () {
                                $("#loading").modal('show');
                            },
                            success: function (response) {
                                $('#loading').modal('hide');
                                $('#modalGantiPesertaDiklit').modal('hide');

                                bootbox.alert(response['msg']);
                                $table_list_peserta_surat_tugas.clear().draw();
                                $table_list_peserta_surat_tugas.rows.add(response.data).draw();
                            }
                        });
                    }
                });
            }
        });


        $(document).on('click', 'input.selectPesertaTblCariPegawai', function () {
            setChkAllTblCariPegawai();
        });

        $('#btnSubmitCariDataPegawai').on('click', function () {
            showLoadingNotification();

            $('#chkAllTblCariPegawai').prop('checked', false);
            $tblCariPegawai.ajax.reload(function () {
                hideLoadingNotification();
            });
        });

        $('#btnSubmitCariDataPegawai2').on('click', function () {
            showLoadingNotification();

            $('#chkAllTblCariPegawai2').prop('checked', false);
            $tblCariPegawai2.ajax.reload(function () {
                hideLoadingNotification();
            });
        });

        $(document).on('click', '#lihatDOkumen', function (e) {
            idl = $(this).attr('data');
            window.open('<?php echo site_url('sdm/trans_surat_tugas/lihatSertifikat'); ?>?' + idl, "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
            e.preventDefault();
        });

        $(document).on('click', '#btnConfirmParticipant3', function () {
            var $checked = $('.selectPesertaTblCariPegawai2:checked', '#tbdCariPegawai2')
                    , arrData = []
                    , $this = $(this)
                    ;
            if ($checked.length > 0) {
                $checked.each(function (i, val) {
                    var $currentTr = $(val).closest('tr')
                            , currentDtRowId = $currentTr.prop('id')
                            ;

                    var exist = false;
                    $tblPegawaiSuratTugas2.data().each(function (r, subVal) {
                        if (r.DT_RowId == currentDtRowId) {
                            exist = true;
                            return;
                        }
                    });

// check if DT_RowId is not exist in tblListPegawaiPelatihan
                    if (!exist) {
// store selected data into array
                        arrData.push($tblCariPegawai2.row($currentTr).data());
                    }

// remove selected data from view
                    $tblCariPegawai2.row($currentTr).remove();
                });

                $.ajax({
                    url: '<?php echo site_url('sdm/trans_surat_tugas/savePegawaiSuratTugas'); ?>',
                    type: 'post',
                    dataType: 'json',
                    data: {
                        trIdSuratTugasPegawai: $('#hiddenTrIdSuratTugasPegawai2').val(),
                        dataPegawai: arrData
                    },
                    beforeSend: function () {
                        $('.progress-custom').removeClass('hide');

// disable button during process
                        $this.prop('disabled', true);
                    },
                    success: function (response) {
                        if (response.status) {

                        } else {
                            $('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
                        }

                    },
                    error: function () {
                        bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                    },
                    complete: function () {
                        setTimeout(function () {
                            $('.progress-custom').addClass('hide');
                            $('.progress-custom').css({
                                width: '0%'
                            });

                        }, 2000);

                        $tblPegawaiSuratTugas2.ajax.reload(function () {

                            $('#tbdListPegawaiPelatihan2').find('tr').each(function (i, val) {
                                var currentTrId = $(val).prop('id');

                                if (arrData.indexOf(currentTrId) > -1) {

                                    $(val).addClass('highlight-new-flash');

                                }

                                setTimeout(function () {
                                    $(val).removeClass('highlight-new-flash');
                                }, 3000);
                            });

// re-enable the button
                            $this.prop('disabled', false);

                        });
                    },
                    xhr: function () {
                        var xhr = new window.XMLHttpRequest();
                        xhr.addEventListener("progress", function (evt) {

                            if (evt.lengthComputable) {
                                var percentComplete = evt.loaded / evt.total;

                                $('.progress-custom').css({
                                    width: percentComplete * 100 + '%'
                                });

                                if (percentComplete === 1) {
                                    $('.progress-custom').addClass('hide');
                                }
                            }
                        }, false);
                        return xhr;
                    }
                });

                $tblCariPegawai2.draw();

            } else {
                bootbox.alert('Tidak ada pegawai yang dipilih.');
            }

            setChkAllTblCariPegawai2();
        });

        $(document).on('click', 'input.selectPesertaTblCariPegawai2', function () {
// action for chkAllTblCariPegawai2
            setChkAllTblCariPegawai2();
        });

        $(document).on('click', '#btnConfirmParticipant', function () {
            var $checked = $('.selectPesertaTblCariPegawai:checked', '#tbdCariPegawai')
                    , arrData = []
                    , $this = $(this)
                    ;
            if ($checked.length > 0) {
                $checked.each(function (i, val) {
                    var $currentTr = $(val).closest('tr')
                            , currentDtRowId = $currentTr.prop('id')
                            ;

                    var exist = false;
                    $tblPegawaiSuratTugas.data().each(function (r, subVal) {
                        if (r.DT_RowId == currentDtRowId) {
                            exist = true;
                            return;
                        }
                    });

// check if DT_RowId is not exist in tblListPegawaiPelatihan
                    if (!exist) {
// store selected data into array
                        arrData.push($tblCariPegawai.row($currentTr).data());
                    }

// remove selected data from view
                    $tblCariPegawai.row($currentTr).remove();
                });

                $tempPegawai.rows.add(arrData).draw();

                $tblCariPegawai.draw();

            } else {
                bootbox.alert('Tidak ada pegawai yang dipilih.');
            }

            setChkAllTblCariPegawai();
        });

        $(document).on('change', '#chkAllTblCariPegawai2', function () {
            var checkedState = $(this).is(':checked');

            $('.selectPesertaTblCariPegawai2', '#tbdCariPegawai2').each(function (i, val) {
                $(val).prop('checked', checkedState);
            });
        });

        $(document).on('change', '.peserta', function () {
            if ($('.peserta').is(":checked"))
            {
                $('#chkAllPembicara').prop('checked', false);
                var $thisTr = $(this).closest('tr');
                var row = $tempPegawai.row($thisTr);
                var dataRow = row.data();
                dataRow.IS_EDIT1 = '1';
                dataRow.IS_EDIT2 = null;
                $('#pembicara' + dataRow.DT_RowId).prop('checked', false);
            } else {
                $('#chkAllPeserta').prop('checked', false);
                var $thisTr = $(this).closest('tr');
                var row = $tempPegawai.row($thisTr);
                var dataRow = row.data();
                dataRow.IS_EDIT1 = null;
            }
        });

        $(document).on('change', '.pembicara', function () {
            if ($('.pembicara').is(":checked"))
            {
                $('#chkAllPeserta').prop('checked', false);
                var $thisTr = $(this).closest('tr');
                var row = $tempPegawai.row($thisTr);
                var dataRow = row.data();
                dataRow.IS_EDIT2 = '1';
                dataRow.IS_EDIT1 = null;
                $('#peserta' + dataRow.DT_RowId).prop('checked', false);
            } else {
                $('#chkAllPembicara').prop('checked', false);
                var $thisTr = $(this).closest('tr');
                var row = $tempPegawai.row($thisTr);
                var dataRow = row.data();
                dataRow.IS_EDIT2 = null;
            }
        });

        $(document).on('click', '#btnConfirmParticipant2', function () {
            var $checked = arrData = datas = [];
            var $this = $(this)
            arrData.push($tempPegawai.rows().data());
            $.each(arrData[0], function (key, value) {
                datas[key] = value;
            });

            $.ajax({
                url: '<?php echo site_url('sdm/trans_surat_tugas/savePegawaiSuratTugas'); ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    trIdSuratTugasPegawai: $('#hiddenTrIdSuratTugasPegawai').val(),
                    dataPegawai: datas,
                    participan: '1'
                },
                beforeSend: function () {
                    $('.progress-custom').removeClass('hide');
                    $this.prop('disabled', true);
                },
                success: function (response) {
                    if (response.status) {
                        $('#chkAllPeserta').prop('checked', false);
                        $('#chkAllPembicara').prop('checked', false);
                        setTimeout(function () {
                            $('.progress-custom').addClass('hide');
                            $('.progress-custom').css({
                                width: '0%'
                            });
                        }, 2000);

                        $tempPegawai.clear().draw();
                        $tblPegawaiSuratTugas.ajax.reload(function () {
                            $('#tbdListPegawaiPelatihan').find('tr').each(function (i, val) {
                                var currentTrId = $(val).prop('id');
                                if (datas.indexOf(currentTrId) > -1) {

                                    $(val).addClass('highlight-new-flash');

                                }
                                setTimeout(function () {
                                    $(val).removeClass('highlight-new-flash');
                                }, 3000);
                            });
                        });
                    } else {
                        bootbox.alert(response.msg);
                    }
                },
                error: function () {
                    bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                },
                complete: function () {
                    $this.prop('disabled', false);
                },
                xhr: function () {
                    var xhr = new window.XMLHttpRequest();
                    xhr.addEventListener("progress", function (evt) {

                        if (evt.lengthComputable) {
                            var percentComplete = evt.loaded / evt.total;

                            $('.progress-custom').css({
                                width: percentComplete * 100 + '%'
                            });

                            if (percentComplete === 1) {
                                $('.progress-custom').addClass('hide');
                            }
                        }
                    }, false);
                    return xhr;
                }
            });
        });

        $(document).on('click', '#btnTambahSuratTugas', function () {
            initMdlSuratTugas();
            $('#depanPerihal').val('Perjalanan Dinas Dalam Rangka');
        });

        $(document).on('click', '#btnUntukTtd', function () {
            var digiConfig = {
                kode_pegawai: '2010',
                dokumen: [
                    {
                        noreg: "020109202100011655001",
                        identitas_dokumen: "nomer surat",
                        path_file: "tmp_mount/unsigned/Test1.pdf",
                        kode_kategori_dokumen: "101",
                        nama_kategori_dokumen: "Hasil Laboratorium",
                        jenis_dokumen: "1",
                        kode_unit: "0212"
                    },
                    {
                        noreg: "020109202100011655001",
                        identitas_dokumen: "nomer surat",
                        path_file: "tmp_mount/unsigned/Test2.pdf",
                        kode_kategori_dokumen: "102",
                        nama_kategori_dokumen: "Hasil Radiologi",
                        jenis_dokumen: "1",
                        kode_unit: "0212"
                    },
                    {
                        noreg: "020109202100011655001",
                        identitas_dokumen: "nomer surat",
                        path_file: "tmp_mount/unsigned/Test3.pdf",
                        kode_kategori_dokumen: "100",
                        nama_kategori_dokumen: "Resume Medis",
                        jenis_dokumen: "1",
                        kode_unit: "0212"
                    },
                ]
            };

            var _ds = new DigitalSign();
            _ds.render(digiConfig);
        });



        // $('#kodePegawaiPengganti').select2({
        //     placeholder: "Mohon pilih pegawai...",
        //     minimumInputLength: 2,
        //     allowClear: false,
        //     ajax: {
        //         url: "<?php echo site_url('keuangan/realisasi_spj/getDataPegawaiPengganti'); ?>",
        //         dataType: 'json',
        //         type: "GET",
        //         data: function (params) {
        //             var queryParameters = {
        //                 namaCariDataPegawai: params.term
        //             }
        //             return queryParameters;
        //         },
        //         results: function (data, page) {
        //             return {results: data};
        //         },
        //         processResults: function (data) {
        //             return {
        //                 results: $.map(data, function (item) {
        //                     return {
        //                         text: item.NAMA,
        //                         id: item.KODE
        //                     }
        //                 })
        //             };
        //         }
        //     }
        // });



        $(document).on('click', '#btnSimpanSuratTugas', function () {
            if ($('#frmSuratTugas').valid()) {
                $.ajax({
                    url: '<?php echo site_url('sdm/trans_surat_tugas/saveSuratTugas'); ?>',
                    type: 'post',
                    dataType: 'json',
                    data: $('#frmSuratTugas').serialize(),
                    beforeSend: function () {
                        showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                    },
                    success: function (response) {
                        if (response.status) {
                            $('#mdlBatalSetuju').modal('hide');

                            showLoadingNotification("Sedang memuat data. Mohon tunggu..");

                            $tblSuratTugas.ajax.reload(function () {

                                $tblSuratTugas.columns.adjust();

                                $('#mdlSuratTugas').modal('hide');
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
        });

        $(document).on('click', '#btnSimpanUploadIjazah', function () {
            var form = $('#formUploadIjazah')[0];
            $('#hiddenTrIdSuratTugasPegawai').val();
            var data = new FormData(form);
            $.ajax({
                url: '<?php echo site_url('sdm/trans_surat_tugas/saveUploadIJazah'); ?>',
                type: 'post',
                dataType: 'json',
                enctype: 'multipart/form-data',
                processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
                contentType: false,
                cache: false,
                data: data,
                beforeSend: function () {
                    showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                },
                success: function (response) {
                    if (response) {
// $('#mdlUnggahIjazah').modal('hide');

                        showLoadingNotification("Sedang memuat data. Mohon tunggu..");

                        $tblPegawaiSuratTugasUploadIjazah.ajax.reload(function () {

                            $tblPegawaiSuratTugasUploadIjazah.columns.adjust();

                            bootbox.alert('BERHASIL');
// $('#mdlUnggahIjazah').modal('hide');
                            hideLoadingNotification();
                        });

                    } else {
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

        $(document).on('click', '.btnUbahSuratTugas', function () {
            var $thisButton = $(this), $currentTr = $thisButton.closest('tr'), trIdSuratTugas = $currentTr.prop('id');

            $.ajax({
                url: '<?php echo site_url('sdm/trans_surat_tugas/loadDataSuratTugasByTransId'); ?>',
                type: 'post',
                dataType: 'json',
                data: {trIdSuratTugas: trIdSuratTugas},
                beforeSend: function () {
                    showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                },
                success: function (response) {
                    if (response.status) {
                        initMdlSuratTugas();

                        var data = response.data;

                        $('#hiddenTrIdSuratTugas').val(trIdSuratTugas);
                        $('#hiddenTrIdPelatihanSuratTugas').val(data.tr_id_pelatihan);
                        $('#selectJenisSuratTugas').val(data.jenis_surat_tugas_kode);
                        $('#inputInfoNamaPelatihanSuratTugas').val(data.nama_pelatihan);
                        $('#alokasiBiaya').val(data.alokasiBiaya);
                        $('#jenisSuratTugasx').val(data.jenisSuratTugas);
                        $('#inputNoSuratUndangan').val(data.no_surat_undangan);
                        $('#inputNoSuratUndanganPelatihan').val(data.no_surat_undangan);
                        $('#inputTanggalSuratUndangan').val(data.tanggal_surat_undangan);
                        $('#inputTanggalSuratUndanganPelatihan').val(data.tanggal_surat_undangan);
                        $('#inputTanggalAwalPelaksanaanUndangan').val(data.tanggal_awal_undangan);
                        $('#inputTanggalAkhirPelaksanaanUndangan').val(data.tanggal_akhir_undangan);
                        $('#lokasi').val(data.lokasi);
                        $('#propinsi').val(data.propinsi);
                        $('#jumlahJam').val(data.jumlahJam);
                        $('#inputAsalSuratUndangan').val(data.asal_surat_undangan);
                        $('#inputNoSuratTugas').val(data.no_surat_tugas);
                        $('#inputTanggalOrder').val(data.tanggal_order_surat_tugas);
                        $('#inputTujuan').val(data.tujuan);
                        $('#rekamKehadiran').val(data.rekamKehadiran);
                        $('#revisiTanggal').val(data.revisiTanggal);
                        $('#inputTanggalSuratTugas').val(data.tanggal_surat_tugas);
                        $('#perihalSurat').val(data.perihal_surat_tugas);
                        $('#selectSatkerSuratTugas').select2('val', data.tanda_tangan_instalasi);
                        $('#bidangPelatihan').val(data.bidangPelatihan);

                        if (data.rekamKehadiran == '1') {
                            $('#rekamKehadiran').prop('checked', true);
                        } else {
                            $('#rekamKehadiran').prop('checked', false);
                        }

                        if (data.revisiTanggal == '1') {
                            $('#revisiTanggal').prop('checked', true);
                            readOnlyFormTrue('frmSuratTugas');
                            $('#selectJenisSuratTugas').attr('readonly', true);
                            $('#jenisSuratTugasx').attr('readonly', true);
                            $('#propinsi').attr('readonly', true);
                            $('#alokasiBiaya').attr('readonly', true);
                            // $('#selectSatkerSuratTugas').select2('disabled', true);
                            $('#inputTanggalAkhirPelaksanaanUndangan').attr('readonly', false);
                            $('#revisiTanggal').attr('readonly', false);
                        } else {
                            $('#revisiTanggal').prop('checked', false);
                            readOnlyFormFalse('frmSuratTugas');
                        }

                        if (data.isFelatihan == '1') {
                            $('#nonPelatihan').prop('checked', false);
                            $('#pelatihan').prop('checked', true);
                            $('#jumlahJam').prop('readonly', false);
                            $('#bidangPelatihan').prop('disabled', false);
                        } else {
                            $('#nonPelatihan').prop('checked', true);
                            $('#pelatihan').prop('checked', false);
                            $('#jumlahJam').prop('readonly', true);
                            $('#bidangPelatihan').prop('disabled', true);
                        }

                        if (data.batal == '2') {
                            $('.trKetBatal').show();
                            $('#btnSimpanSuratTugas').hide();
                            readOnlyFormTrue('frmSuratTugas');
                            $('#keteranganBatal').val(data.keteranganBatal);
                        } else {
                            $('#btnSimpanSuratTugas').show();
                            $('.trKetBatal').hide();
                            // readOnlyFormFalse('frmSuratTugas');
                        }

// hide nama pelatihan if data-is-pelatihan != 1
                        toggleTblPelatihanSuratTugas();
                    } else {
                        bootbox.alert(response.msg);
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

        $('#selectSatkerCariDataPegawai').select2();

        $('#mdlPegawaiSuratTugas').on('shown', function () {

            $tblPegawaiSuratTugas.columns.adjust();
            $tblCariPegawai.columns.adjust();
            $tempPegawai.clear().draw();
            $tempPegawai.columns.adjust();

            $('#hiddenEnableCariPegawai').val('1');
        });

        $('#mdlPegawaiSuratTugas').on('hide', function () {

            $('#hiddenEnableCariPegawai').val('0');
            $tblPegawaiSuratTugas.clear().draw();
            $tblCariPegawai.clear().draw();
            $tempPegawai.clear().draw();

            $('#btnConfirmParticipant2').show();
            $('#btnUbahTembusanSuratTugas').show();

            clearForm('frmCariPegawai');
        });


        $('#mdlPegawaiSuratTugas2').on('shown', function () {

            $tblPegawaiSuratTugas2.columns.adjust();
            $tblCariPegawai2.columns.adjust();


            $('#hiddenEnableCariPegawai2').val('1');
        });

        $('#mdlPegawaiSuratTugas2').on('hide', function () {

            $('#hiddenEnableCariPegawai2').val('0');
            $tblPegawaiSuratTugas2.clear().draw();
            $tblCariPegawai2.clear().draw();

            $('#btnConfirmParticipant2').show();
            $('#btnUbahTembusanSuratTugas').show();

            clearForm('frmCariPegawai2');
        });

        $('#mdlUnggahIjazah').on('shown', function () {
            $tblPegawaiSuratTugasUploadIjazah.columns.adjust();
        });

        $('#mdlUnggahIjazah').on('hide', function () {
            $tblPegawaiSuratTugasUploadIjazah.clear().draw();
        });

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

        $('#btnSubmitFilterCetakSurat').on('click', function () {
            showLoadingNotification();

            $tblSuratTugas.ajax.reload(function () {

                $tblSuratTugas.columns.adjust();
                hideLoadingNotification();
            });
        });

        $(document).on('change', '#rekamKehadiran', function () {
            var $this = $('#rekamKehadiran');

            if ($this.is(':checked')) {
                $('#hiddenRekamKehadiran').val("on");
            } else {
                $('#hiddenRekamKehadiran').val("off");
            }
        });

        $(document).on('change', '#revisiTanggal', function () {
            var $this = $('#revisiTanggal');

            if ($this.is(':checked')) {
                $('#hiddenRevisiTanggal').val("on");
                readOnlyFormTrue('frmSuratTugas');

                $('#selectJenisSuratTugas').attr('readonly', true);
                $('#jenisSuratTugasx').attr('readonly', true);
                $('#propinsi').attr('readonly', true);
                $('#alokasiBiaya').attr('readonly', true);
                $('#bidangPelatihan').attr('readonly', true);
                // $('#selectSatkerSuratTugas').select2("readonly", true);

                $('#revisiTanggal').prop('readonly', false);
                $('#inputTanggalAkhirPelaksanaanUndangan').attr('readonly', false);
            } else {
                $('#hiddenRevisiTanggal').val("off");

                $('#selectJenisSuratTugas').attr('readonly', false);
                $('#jenisSuratTugasx').attr('readonly', false);
                $('#propinsi').attr('readonly', false);
                $('#alokasiBiaya').attr('readonly', false);
                // $('#selectSatkerSuratTugas').select2("readonly", false);

                if ($('#pelatihan').is(':checked')) {
                    $('#bidangPelatihan').attr('readonly', false);
                } else {
                    $('#bidangPelatihan').attr('readonly', true);
                }
                $('#revisiTanggal').prop('readonly', false);
                readOnlyFormFalse('frmSuratTugas');
            }
        });

        function newDateCustom(newDate, addDay, retformat) {
            var date;
            if (newDate == 'newDate') {
                date = new Date();
            } else if (newDate == 'newDateServer') {
                var tglServer = getServerDate();
                var newTgl = parseInt(tglServer.substring(0, 2));
                var newBln = parseInt(tglServer.substring(3, 5)) - 1;
                var newThn = parseInt(tglServer.substring(6, 10));
                var jamServer = getServerTime();
                var newJam = parseInt(jamServer.substring(0, 2));
                var newMenit = parseInt(parseInt(jamServer.substring(3, 5)));
                var newDetik = parseInt(jamServer.substring(6, 8));
                date = new Date(newThn, newBln, newTgl, newJam, newMenit, newDetik, 0);
            } else {
                var tglServer = newDate.substring(0, 10);/*DD-MM-YYYY*/
                if (tglServer.length != 10) {
                    tglServer = getServerDate();
                }
                var newTgl = parseInt(tglServer.substring(0, 2));
                var newBln = parseInt(tglServer.substring(3, 5)) - 1;
                var newThn = parseInt(tglServer.substring(6, 10));

                var jamServer = newDate.substring(11, 19);
                if (jamServer.length != 8) {
                    jamServer = getServerTime();
                }
                var newJam = parseInt(jamServer.substring(0, 2));
                var newMenit = parseInt(parseInt(jamServer.substring(3, 5)));
                var newDetik = parseInt(jamServer.substring(6, 8));
                date = new Date(newThn, newBln, newTgl, newJam, newMenit, newDetik, 0);
            }
            date.setDate(date.getDate() + addDay);

            var strDay = date.getDate();
            if (strDay < 10) {
                strDay = '0' + strDay;
            }
            var strMount = date.getMonth() + 1;
            if (strMount < 10) {
                strMount = '0' + strMount;
            }
            var strYear = date.getFullYear();
            var strH = date.getHours();
            if (strH < 10) {
                strH = '0' + strH;
            }
            var strM = date.getMinutes();
            if (strM < 10) {
                strM = '0' + strM;
            }
            var strS = date.getSeconds();
            if (strS < 10) {
                strS = '0' + strS;
            }
            if (retformat == 'date') {
                return date;
            } else if (retformat == 'stringDate') {
                return strDay + '-' + strMount + '-' + strYear;
            } else if (retformat == 'stringTime') {
                return strH + ':' + strM + ':' + strS;
            } else if (retformat == 'stringDateTime') {
                return strDay + '-' + strMount + '-' + strYear + ' ' + strH + ':' + strM + ':' + strS;
            } else {
                return date;
            }
        }

        function deffDate(strDate1, strDate2) {

            var date1 = newDateCustom(strDate1, 0, 'date');
            var date2 = newDateCustom(strDate2, 0, 'date');

            var timeDiff = date2.getTime() - date1.getTime();
            var diffDays = Math.ceil(timeDiff / (1000 * 3600 * 24));
            return diffDays;
        }

        function getValidationServerDate(strDate1, strDate2) {

            var start = strDate1.substring(0, 10);
            var finish = strDate2.substring(0, 10);
            var split_start = start.split('-');
            var split_finish = finish.split('-');
            var format_start_date = split_start[2] + split_start[1] + split_start[0];
            var format_finish_date = split_finish[2] + split_finish[1] + split_finish[0];

            if (format_start_date <= format_finish_date) {
                return true;
            } else {
                return  false;
            }
        }

        function addElmSatkerTembusanSuratTugas(setValue) {
            var html = '';
            var selectElm = '<?php showDropdownSatkerByUserPrivilege(); ?>';
            var options = $(selectElm).html();
            var count = $('select.satkerTembusanSuratTugas').length;
            var urutan = count + 1;

            var newSelect = '<select name="satkerTembusanSuratTugas[]" class="satkerTembusanSuratTugas" data-urutan="' + urutan + '" style="width: 350px;">';
            newSelect += options;
            newSelect += '</select>';

            html += '<tr>';
            html += '<td class="slideContainer">';
            html += newSelect;
            html += '</td>';

            html += '<td>';

            var btnHapus = '<button class="btnHapusSatkerTembusanSuratTugas btn-danger"><i class="fa fa-lg fa-trash-o"></i></button>';
            if (urutan === 1) {
                html += '<button class="btnAngleDown"><i class="fa fa-lg fa-angle-down"></i></button>';

            } else {
                html += '<button class="btnAngleDown"><i class="fa fa-lg fa-angle-down"></i>';
                html += '</button><button class="btnAngleUp"><i class="fa fa-lg fa-angle-up"></i></button>';
                html += btnHapus;
            }

            html += '</td>';
            html += '</tr>';

            $(html).appendTo('#tbdSatkerTembusanSuratTugas');

            var $selectExist = $('select.satkerTembusanSuratTugas');

            $selectExist.select2();

            if (typeof setValue !== 'undefined') {

                $('select.satkerTembusanSuratTugas[data-urutan="' + urutan + '"]').select2('val', setValue);
            }
        }

        function cetakSuratTugasPdf(trIdSuratTugas) {
            var popUpWindow = window.open('<?php echo site_url('sdm/trans_surat_tugas/cetakSuratTugasPdf'); ?>?trId=' + trIdSuratTugas+'_1', "PrintWindow", "width=800 height=900,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");

            if (!popUpWindow || popUpWindow.closed || typeof popUpWindow.closed == 'undefined') {
                bootbox.alert('Jendela cetak tidak dapat ditampilkan karena tidak diijinkan oleh <i>pop up blocker</i>. Harap nonaktifkan <i>pop-up blocker</i> untuk dapat menampilkan jendela cetak.');
            }
        }

        function cetakSuratTugasPdf2(trIdSuratTugas) {
            var popUpWindow = window.open('<?php echo site_url('sdm/trans_surat_tugas/cetakSuratTugasPdf'); ?>?trId=' + trIdSuratTugas+'_2', "PrintWindow", "width=800 height=900,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");

            if (!popUpWindow || popUpWindow.closed || typeof popUpWindow.closed == 'undefined') {
                bootbox.alert('Jendela cetak tidak dapat ditampilkan karena tidak diijinkan oleh <i>pop up blocker</i>. Harap nonaktifkan <i>pop-up blocker</i> untuk dapat menampilkan jendela cetak.');
            }
        }

        function clearSelectTembusan() {
            $('#tbdSatkerTembusanSuratTugas tr').each(function (i, val) {

                $(val).remove();
            });
        }

        function initMdlSuratTugas() {
            $('#selectSatkerSuratTugas').select2("val", $('#selectSatkerSuratTugas').find('option:first').val());

            clearForm('frmSuratTugas', '.date-masked, .time-masked');

            $('#frmSuratTugas').find('input.date-masked, input.time-masked').each(function (key, elm) {
                if ($(elm).hasClass('date-masked')) {
                    $(elm).val(getServerDate());
                } else {
                    $(elm).val(getServerTime());
                }
            });

            $('#nonPelatihan').prop('checked', true);
            $('#bidangPelatihan').val('');
            $('#bidangPelatihan').prop('disabled', true);

            $('#btnHapusPelatihanSuratTugas').hide();
            $('.trKetBatal').hide();
            $('#containerPelatihanSuratTugas').hide();
            toggleTblPelatihanSuratTugas();
            // $('#perihalSurat').val('Perjalanan Dinas Dalam Rangka');
            $('#mdlSuratTugas').modal('show');
        }

        function toggleTblPelatihanSuratTugas() {
            var isPelatihan = $('#selectJenisSuratTugas option:selected').data('isPelatihan');
            var isIzin = $('#jenisSuratTugasx option:selected')[0].value;

            clearForm('containerPelatihanSuratTugas', '.date-masked, .time-masked');

            if (isPelatihan == '1') {
                $('.trgrupx').show();
                $('.trGroupUnd').hide();
// $('.trGroupHide1').hide();
                $('.trGroupHide2').hide();
                $('#inputTujuan').val('');
            } else {
                $('.trgrupx').hide();

// clear trIdPelatihanSuratTugas
                $('#hiddenTrIdPelatihanSuratTugas').val('');
                $('#inputInfoNamaPelatihanSuratTugas').val('');
                $('.trGroupUnd').show();
                if (isIzin == '1') {
                    $('#trPelatihanSuratTugas').show();
                    $('#btnHapusPelatihanSuratTugas').show();
// $('.trGroupHide1').hide();
// $("#alokasiBiaya").append('<option id="tambahan" value="6">Tidak Ada</option>');
                    $('.trGroupHide2').show();
                } else {
                    $('#trPelatihanSuratTugas').hide();
                    $('#btnHapusPelatihanSuratTugas').hide();
                    $('#hiddenTrIdPelatihanSuratTugas').val('');
                    $('#inputInfoNamaPelatihanSuratTugas').val('');
// $('.trGroupHide1').show();
// $( "#tambahan" ).detach();
                    $('.trGroupHide2').hide();
                    $('#inputTujuan').val('');
                }
            }

            $tblCariPelatihan.columns.adjust();
            $tblCariPelatihan.clear().draw();
        }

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

        function setChkAllTblCariPegawai2() {
            var ischkAllTblCariPegawai2 = true;
            $('#tbdCariPegawai2 > tr').each(function (i, val) {
                if (!$(val).find('td:first-child').find('input:checkbox').is(':checked')) {
                    ischkAllTblCariPegawai2 = false;

                    return false;
                }
            });

            $('#chkAllTblCariPegawai2').prop('checked', ischkAllTblCariPegawai2);
        }

        $(document).on('change', '#pelatihan', function () {
            var $this = $('#pelatihan');
            var tanggalAWal = $('#inputTanggalAwalPelaksanaanUndangan').val();
            var tanggalAkhir = $('#inputTanggalAkhirPelaksanaanUndangan').val()
            var deff = deffDate(tanggalAWal, tanggalAkhir);
            var tanggal = 8
            if (deff > 1) {
                tanggal = deff * 8;
            }

            if ($this.is(':checked')) {
                $('#jumlahJam').prop('disabled', false);
                $('#jumlahJam').val(tanggal);
                $('#bidangPelatihan').val('');
                $('#bidangPelatihan').prop('disabled', false);
            } else {
                $('#jumlahJam').prop('disabled', true);
                $('#bidangPelatihan').val('');
                $('#bidangPelatihan').prop('disabled', true);
            }
        });

        $(document).on('change', '#nonPelatihan', function () {
            var $this = $('#nonPelatihan');
            var tanggalAWal = $('#inputTanggalAwalPelaksanaanUndangan').val();
            var tanggalAkhir = $('#inputTanggalAkhirPelaksanaanUndangan').val()
            var deff = deffDate(tanggalAWal, tanggalAkhir);
            var tanggal = 8
            if (deff > 1) {
                tanggal = deff * 8;
            }
            if ($this.is(':checked')) {
                $('#bidangPelatihan').val('');
                $('#bidangPelatihan').prop('disabled', true);
                $('#jumlahJam').prop('disabled', true);
            } else {
                $('#jumlahJam').prop('disabled', false);
                $('#jumlahJam').val(tanggal);
                $('#bidangPelatihan').val('');
                $('#bidangPelatihan').prop('disabled', false);
            }
        });


        $(document).on('change', '#selesai', function () {
            var $this = $('#selesai');

            if ($this.is(':checked')) {
                var $thisButton = $(this), $currentTr = $thisButton.closest('tr'), trIdSuratTugas = $currentTr.prop('id');
                $.ajax({
                    url: '<?php echo site_url('sdm/trans_surat_tugas/saveSelesai'); ?>',
                    type: 'post',
                    dataType: 'json',
                    data: {
                        trId: trIdSuratTugas
                    },
                    beforeSend: function () {
                        showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                    },
                    success: function (response) {
                        if (response.status) {
                            showLoadingNotification("Sedang memuat data. Mohon tunggu..");

                            $tblSuratTugas.ajax.reload(function () {
                                $tblSuratTugas.columns.adjust();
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
            } else {
                $('#hiddenRekamKehadiran').val("off");
                $('#hiddenRevisiTanggal').val("");
            }
        });

        var tblCariPelatihanInitialized = false;

        var $tblCariPelatihan = $('#tblCariPelatihan').DataTable({
            scrollY: "200px",
            scrollX: false,
//scrollCollapse: true,
            paging: false,
            dom: 't',
            ajax: {
                url: '<?php echo site_url('sdm/trans_surat_tugas/loadDataPelatihan'); ?>',
                type: 'post',
                data: function () {
                    if (tblSuratTugasInitialized) {
                        return $('#frmSuratTugas').serializeObject();
                    }
                }
            },
            columns: [
                {
                    data: null,
                    name: 'status_pilih',
                    className: 'col-center',
                    render: function (data, type, full, meta) {
                        var checkedAttr = '';

                        return '<input type="checkbox" class="chkSelectPelatihan" ' + checkedAttr + '>';
                    }
                },
                {"data": "tanggal_mulai"},
                {"data": "tanggal_selesai"},
                {"data": "nama_pelatihan", name: "nama_pelatihan"},
                {"data": "jenis_kegiatan"},
                {"data": "jenis_diklat"},
                {"data": "bidang_pelatihan_nama"},
                {"data": "sub_bidang_pelatihan_nama"}
            ],
            initComplete: function (settings, json) {
                tblCariPelatihanInitialized = true;
            }
        });

        $('#mdlSuratTugas').on('shown', function () {

// re-adjust the columns
            $tblCariPelatihan.columns.adjust();
        });

        $(document).on('click', '#btnContainerPelatihanSuratTugas', function () {

            clearForm('containerPelatihanSuratTugas', '.date-masked, .time-masked');
            $('#containerPelatihanSuratTugas').toggle('blind', {duration: 400, direction: 'up'});
            $tblCariPelatihan.columns.adjust();
            $('#chkNamaPelatihanSuratTugas').prop('checked', true);
            $('#inputNamaPelatihanSuratTugas').focus();
        });

        $(document).on('change', '#selectJenisSuratTugas', function () {
            toggleTblPelatihanSuratTugas();
        });

        $(document).on('change', '#jenisSuratTugasx', function () {
            toggleTblPelatihanSuratTugas();
            var isIzin = $('#jenisSuratTugasx option:selected')[0].value;
            if (isIzin == '2') {
                $("#tambahan").detach();
            } else {
                $("#alokasiBiaya").append('<option id="tambahan" value="6">Tidak Ada</option>');
            }
        });

        $(document).on('keydown', '#inputNamaPelatihanSuratTugas', function (e) {
            var $this = $(this);

            if (e.keyCode == 13) {
                $('#btnSubmitCariPelatihan').click();
                return false;
            }

            e.stopPropagation();
        });

        $(document).on('click', '#btnSubmitCariPelatihan', function () {
            showLoadingNotification("Mohon tunggu. Sedang memuat data..");

            $tblCariPelatihan.ajax.reload(function (response) {

                $tblCariPelatihan.columns.adjust();
                hideLoadingNotification();

                if (!response.status) {
                    bootbox.alert(response.msg);
                }
            });
        });

        $(document).on('click', '#tbdCariPelatihan > tr', function () {
            var $currentTr = $(this)
                    , dataPelatihan = $tblCariPelatihan.row($currentTr).data()
                    , trIdPelatihan = dataPelatihan.DT_RowId
                    ;


            var $selectedCheckbox = $currentTr.find('td:eq(0)').find('input[type=checkbox]');

// reset selected row color
            $('#tbdCariPelatihan > tr').each(function (i, val) {
                $(val).removeClass('selectedRow');
            });
// uncheck all
            $('.chkSelectPelatihan', '#tbdCariPelatihan').each(function (i, val) {
                $(val).prop('checked', false);
            });

// set selectedRow class
            $currentTr.addClass('selectedRow');
// checked = true
            $selectedCheckbox.prop('checked', true);

// set data to the fields
            $('#hiddenTrIdPelatihanSuratTugas').val(trIdPelatihan);
            $('#inputInfoNamaPelatihanSuratTugas').val(dataPelatihan.nama_pelatihan);
            $('#jumlahJam').val(dataPelatihan.jumlah_jam);
            $('#inputTanggalAwalPelaksanaanUndangan').val(dataPelatihan.tanggal_mulai_date);
            $('#inputTanggalAkhirPelaksanaanUndangan').val(dataPelatihan.tanggal_selesai_date);
            $('#alokasiBiaya').val('2');


//$('#containerPelatihanSuratTugas').hide('blind',{duration: 400, direction: 'up'});
            $('#btnHapusPelatihanSuratTugas').show();
        });

        $(document).on('click', '#btnHapusPelatihanSuratTugas', function () {
            var $this = $(this);

// remove data from the fields
            $('#hiddenTrIdPelatihanSuratTugas').val('');
            $('#inputInfoNamaPelatihanSuratTugas').val('');

            $tblCariPelatihan.clear().draw();
            $('#containerPelatihanSuratTugas').hide('blind', {duration: 400, direction: 'up'});
            $this.hide();
        });

        $(document).on('click', '#btnTutupPencarianPelatihan', function () {
            $('#btnContainerPelatihanSuratTugas').click();
        });

        $('#selectSatkerSuratTugas').select2();

        $(document).on('click', 'button.btnDetailSuratTugas', function () {
            var $this = $(this), $currentTr = $this.closest('tr'), trId = $currentTr.prop('id'), data = $tblSuratTugas.row($currentTr).data();
            showLoadingNotification();

            if (data.no_pelatihan != '0') {
                $('#btnConfirmParticipant2').hide();
                $('#btnUbahTembusanSuratTugas').hide();
            }

            if (data.isRevisi == '1') {
                $('#btnCetakSuratTugasRevisi').prop('disabled', false);
                $('#btnCetakSuratTugasRevisi2').prop('disabled', false);
            }

            console.log(data);

            if (data.statusSPJ !== null) {
                $('#btnConfirmParticipant').prop('disabled', true);
                $('#btnConfirmParticipant2').prop('disabled', true);
                $('#btnConfirmParticipant3').prop('disabled', true);
                $('.btnHapusPegawaiSuratTugas').prop('disabled', true);
            }

            if (data.statusSPJ === null) {
                $('#btnConfirmParticipant').prop('disabled', false);
                $('#btnConfirmParticipant2').prop('disabled', false);
                $('#btnConfirmParticipant3').prop('disabled', false);
            }

            if (data.isFelatihan === '0') {
                $('#hiddenTrIdSuratTugasPegawai2').val(trId);
                $tblPegawaiSuratTugas2.ajax.reload(function (response) {
                    var tr_id_pelatihan = null;

                    if (typeof response.data[0] !== 'undefined') {
                        if (typeof response.data[0].tr_id_pelatihan !== 'undefined') {
                            tr_id_pelatihan = response.data[0].tr_id_pelatihan;
                        }
                    }
                    $('#hiddenTrIdPelatihanPegawai2').val(tr_id_pelatihan);

                    hideLoadingNotification();

                    $('#mdlPegawaiSuratTugas2').modal('show');
                });
            } else {
                $('#hiddenTrIdSuratTugasPegawai').val(trId);
                $tblPegawaiSuratTugas.ajax.reload(function (response) {
                    var tr_id_pelatihan = null;

                    if (typeof response.data[0] !== 'undefined') {
                        if (typeof response.data[0].tr_id_pelatihan !== 'undefined') {
                            tr_id_pelatihan = response.data[0].tr_id_pelatihan;
                        }
                    }
                    $('#hiddenTrIdPelatihanPegawai').val(tr_id_pelatihan);

                    hideLoadingNotification();

                    $('#mdlPegawaiSuratTugas').modal('show');
                });
            }
        });

        $(document).on('click', '.btnHapusPegawaiSuratTugas', function () {
            var $this = $(this), $currentTr = $this.closest('tr'), idPegawai = $currentTr.prop('id'), data = $tblPegawaiSuratTugas.row($currentTr).data();

            bootbox.confirm("Apakah Anda yakin akan menghapus <strong>" + data.nama + "</strong> dari daftar?", function (confirm) {
                if (confirm) {
                    $.ajax({
                        url: '<?php echo site_url('sdm/trans_surat_tugas/hapusPegawaiSuratTugas'); ?>',
                        type: 'post',
                        dataType: 'json',
                        data: {
                            idPegawai: idPegawai,
                            idSuratTugas: data.tr_id_surat_tugas,
                            idDetailSuratTugas: data.tr_id_det_surat_tugas
                        },
                        beforeSend: function () {
                            showLoadingNotification("Sedang memproses transaksi. Mohon tunggu..");
                        },
                        success: function (response) {
                            if (!response.status) {
                                $('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
                                bootbox.alert(response.msg);
                            }

                            $tblPegawaiSuratTugas.ajax.reload();
                        },
                        error: function () {
                            bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                        },
                        complete: function () {
                            hideLoadingNotification();
                        }
                    });
                }
            });
        });


        $(document).on('click', '.btnBatalSuratTugas', function () {
            var $this = $(this), $currentTr = $this.closest('tr'), idSuratTugas = $currentTr.prop('id');
            $('#hiddenIdHapus').val(idSuratTugas);
            $('#modalBatalDenganAlasan').modal('show');
        });

        $(document).on('click', '.btnCetakUlang', function () {
            var $this = $(this), $currentTr = $this.closest('tr'), idSuratTugas = $currentTr.prop('id');


            var popUpWindow = window.open('<?php echo site_url('sdm/trans_surat_tugas/cetakSuratTugasPdf'); ?>?trId=' + idSuratTugas+'_2', "PrintWindow", "width=800 height=900,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");

            if (!popUpWindow || popUpWindow.closed || typeof popUpWindow.closed == 'undefined') {
                bootbox.alert('Jendela cetak tidak dapat ditampilkan karena tidak diijinkan oleh <i>pop up blocker</i>. Harap nonaktifkan <i>pop-up blocker</i> untuk dapat menampilkan jendela cetak.');
            }


        });

        $(document).on('click', '#btnHapusSuratTugas', function () {
            bootbox.confirm("Apakah Anda yakin akan menghapus <strong></strong> dari daftar?", function (confirm) {
                if (confirm) {
                    $.ajax({
                        url: '<?php echo site_url('sdm/trans_surat_tugas/hapusSuratTugas'); ?>',
                        type: 'post',
                        dataType: 'json',
                        data: $('#formBatalSuratTugas').serialize(),
                        beforeSend: function () {
                            showLoadingNotification("Sedang memproses transaksi. Mohon tunggu..");
                        },
                        success: function (response) {
                            if (!response.status) {
                                $('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
                                bootbox.alert(response.msg);
                            }
                            $('#modalBatalDenganAlasan').modal('hide');
                            $tblSuratTugas.ajax.reload();
                        },
                        error: function () {
                            bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                        },
                        complete: function () {
                            hideLoadingNotification();
                        }
                    });
                }
            });
        });

        $(document).on('click', '#btnCetakSuratTugas', function () {
            var trIdSuratTugasPegawai = $('#hiddenTrIdSuratTugasPegawai').val();

            if (trIdSuratTugasPegawai) {
                $.ajax({
                    url: '<?php echo site_url('sdm/trans_surat_tugas/existTembusanSuratTugas'); ?>',
                    type: 'post',
                    dataType: 'json',
                    data: {
                        trIdSuratTugas: trIdSuratTugasPegawai
                    },
                    beforeSend: function () {
                        showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                    },
                    success: function (response) {
                        if (!response.status) {
                            $('#mdlTembusanSuratTugas').modal('show');
                            $('#btnCetakSuratTugasTanpaTembusan').show();
                        } else {
                            cetakSuratTugasPdf(trIdSuratTugasPegawai);
                        }
                    },
                    error: function () {
                        bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                    },
                    complete: function () {
                        hideLoadingNotification();
                    }
                });

            } else {
                bootbox.alert("Data transaksi surat tugas tidak valid!");
            }
        });


        $(document).on('click', '#btnCetakSuratTugasRevisi', function () {
            var trIdSuratTugasPegawai = $('#hiddenTrIdSuratTugasPegawai2').val();

            if (trIdSuratTugasPegawai) {
                $.ajax({
                    url: '<?php echo site_url('sdm/trans_surat_tugas/existTembusanSuratTugas'); ?>',
                    type: 'post',
                    dataType: 'json',
                    data: {
                        trIdSuratTugas: trIdSuratTugasPegawai
                    },
                    beforeSend: function () {
                        showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                    },
                    success: function (response) {
                        if (!response.status) {
                            $('#mdlTembusanSuratTugas').modal('show');
                            $('#btnCetakSuratTugasTanpaTembusan').show();
                        } else {
                            cetakSuratTugasPdf(trIdSuratTugasPegawai);
                        }
                    },
                    error: function () {
                        bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                    },
                    complete: function () {
                        hideLoadingNotification();
                    }
                });

            } else {
                bootbox.alert("Data transaksi surat tugas tidak valid!");
            }
        });

        $(document).on('click', '#btnCetakSuratTugasTanpaTembusan', function () {
            var trIdSuratTugas = $('#hiddenTrIdSuratTugasPegawai').val();
            var trIdSuratTugas2 = $('#hiddenTrIdSuratTugasPegawai2').val();
            if (trIdSuratTugas) {
                cetakSuratTugasPdf(trIdSuratTugas);
            } else if (trIdSuratTugas2) {
                cetakSuratTugasPdf(trIdSuratTugas2);
            }
        });

        $(document).on('hide', '#mdlTembusanSuratTugas', function () {
            clearSelectTembusan();
        });

        $(document).on('click', '.btnAngleUp', function () {
            var $thisBtn = $(this)
                    , $thisTr = $thisBtn.closest('tr')
                    , currentTdSlideContainer = $thisTr.find('td.slideContainer')
                    , currentSelect = currentTdSlideContainer.find('select')
                    , currentData = currentSelect.select2('data')

                    , $prevTr = $thisTr.prev()
                    , prevTdSlideContainer = $prevTr.find('td.slideContainer')
                    , prevSelect = prevTdSlideContainer.find('select')
                    , prevData = prevSelect.select2('data');

            if ($prevTr.length) {
                currentSelect.select2('val', prevData.id);
                prevSelect.select2('val', currentData.id);
            }
        });

        $(document).on('click', '.btnAngleDown', function () {
            var $thisBtn = $(this)
                    , $thisTr = $thisBtn.closest('tr')
                    , currentTdSlideContainer = $thisTr.find('td.slideContainer')
                    , currentSelect = currentTdSlideContainer.find('select')
                    , currentData = currentSelect.select2('data')

                    , $nextTr = $thisTr.next()
                    , nextTdSlideContainer = $nextTr.find('td.slideContainer')
                    , nextSelect = nextTdSlideContainer.find('select')
                    , nextData = nextSelect.select2('data')

                    ;

            if ($nextTr.length) {
                currentSelect.select2('val', nextData.id);
                nextSelect.select2('val', currentData.id);
            }
        });

        $(document).on('click', '.btnHapusSatkerTembusanSuratTugas', function () {
            var $thisBtn = $(this)
                    , $thisTr = $thisBtn.closest('tr')
                    , $currentSelect = $thisTr.find('select.satkerTembusanSuratTugas')
                    ;

            bootbox.confirm("Hapus tembusan " + $currentSelect.select2("data").text + '?', function (confirm) {
                if (confirm) {
                    $thisTr.remove();
                }
            });
        });

        $(document).on('click', '#btnTambahSatkerTembusanSuratTugas', function () {
            addElmSatkerTembusanSuratTugas();
        });

        $(document).on('click', '#btnSimpanTembusanSuratTugas', function () {
            var trIdSuratTugas = $('#hiddenTrIdSuratTugasPegawai').val()
                    , satkerTembusan = []
                    ;

            $('[name="satkerTembusanSuratTugas[]"]').each(function (i, val) {
                satkerTembusan.push($(val).val());
            });
            ;

            if (satkerTembusan.length) {
                $.ajax({
                    url: '<?php echo site_url('sdm/trans_surat_tugas/simpanTembusanSuratTugas'); ?>',
                    type: 'post',
                    dataType: 'json',
                    data: {
                        trIdSuratTugas: trIdSuratTugas,
                        arrSatker: satkerTembusan
                    },
                    beforeSend: function () {
                        showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                    },
                    success: function (response) {
                        if (response.status) {
                            $('#mdlTembusanSuratTugas').modal('hide');
                            cetakSuratTugasPdf(trIdSuratTugas);
                        } else {
                            $('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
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
            } else {
                bootbox.alert("Mohon pilih satker untuk tembusan surat.");
            }
        });

        $(document).on('click', '#btnCetakExcel', function () {
            $('#mdlDetailorRekap').modal('show');
        });

        $(document).on('click', '.UploadIjazah', function () {
            var $this = $(this)
                    , $currentTr = $this.closest('tr')
                    , trId = $currentTr.prop('id')
                    , data = $tblSuratTugas.row($currentTr).data()
                    ;
            $('#hiddenTrIdSuratTugasPegawai').val(trId);
            $('#hiddenTrIdSuratTugasPegawaii').val(trId);

            showLoadingNotification();
            $tblPegawaiSuratTugasUploadIjazah.ajax.reload(function (response) {
                hideLoadingNotification();
                $('#mdlUnggahIjazah').modal('show');
            });
        });

        $(document).on('click', '.btnHapusPegawaiSuratTugas2', function () {
            var $this = $(this)
                    , $currentTr = $this.closest('tr')
                    , idPegawai = $currentTr.prop('id')
                    , data = $tblPegawaiSuratTugas2.row($currentTr).data()
                    ;

            bootbox.confirm("Apakah Anda yakin akan menghapus <strong>" + data.nama + "</strong> dari daftar?", function (confirm) {
                if (confirm) {
                    $.ajax({
                        url: '<?php echo site_url('sdm/trans_surat_tugas/hapusPegawaiSuratTugas'); ?>',
                        type: 'post',
                        dataType: 'json',
                        data: {
                            idPegawai: idPegawai,
                            idSuratTugas: data.tr_id_surat_tugas,
                            idDetailSuratTugas: data.tr_id_det_surat_tugas
                        },
                        beforeSend: function () {
                            showLoadingNotification("Sedang memproses transaksi. Mohon tunggu..");
                        },
                        success: function (response) {
                            if (!response.status) {
                                $('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
                                bootbox.alert(response.msg);
                            }

                            $tblPegawaiSuratTugas2.ajax.reload();
                        },
                        error: function () {
                            bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                        },
                        complete: function () {
                            hideLoadingNotification();
                        }
                    });
                }
            });
        });

        $(document).on('click', '#btnCetakRekap', function () {
            $('#mdlDetailorRekap').modal('hide');
            $('#hiddenTipe').val('1');
            var urldownload = "<?php echo site_url('sdm/trans_surat_tugas/cetak_data_excel') ?>" + "?" + $('#frmFilterCetakSurat').serialize();
            $.fileDownload(urldownload, {
                preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
                failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>",
                successCallback: function (url) {
                }, failCallback: function (html, url) {
                }
            });
        });

        $(document).on('click', '#btnCetakDetail', function () {
            $('#mdlDetailorRekap').modal('hide');
            $('#hiddenTipe').val('2');
            var urldownload = "<?php echo site_url('sdm/trans_surat_tugas/cetak_data_excel') ?>" + "?" + $('#frmFilterCetakSurat').serialize();
            $.fileDownload(urldownload, {
                preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
                failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>",
                successCallback: function (url) {
                }, failCallback: function (html, url) {
                }
            });
        });

        $(document).on('click', '#btnUbahTembusanSuratTugas', function () {
            var trIdSuratTugas = $('#hiddenTrIdSuratTugasPegawai').val();
            $.ajax({
                url: '<?php echo site_url('sdm/trans_surat_tugas/loadTembusanSuratTugas'); ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    trIdSuratTugas: trIdSuratTugas
                },
                beforeSend: function () {
                    showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                },
                success: function (response) {
                    $('#mdlTembusanSuratTugas').modal('show');
                    if (response.status) {
                        $('#btnCetakSuratTugasTanpaTembusan').hide();
                        $.each(response.data, function (index, value) {
                            addElmSatkerTembusanSuratTugas(value.unit_tembusan);
                        });
                    } else {
                        addElmSatkerTembusanSuratTugas();
                        $('#btnCetakSuratTugasTanpaTembusan').show();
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

        $(document).on('click', '#btnCetakSuratTugas2', function () {
            var trIdSuratTugasPegawai = $('#hiddenTrIdSuratTugasPegawai2').val();

            if (trIdSuratTugasPegawai) {
                $.ajax({
                    url: '<?php echo site_url('sdm/trans_surat_tugas/existTembusanSuratTugas'); ?>',
                    type: 'post',
                    dataType: 'json',
                    data: {
                        trIdSuratTugas: trIdSuratTugasPegawai
                    },
                    beforeSend: function () {
                        showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                    },
                    success: function (response) {
                        if (!response.status) {
                            $('#mdlTembusanSuratTugas').modal('show');
                            $('#btnCetakSuratTugasTanpaTembusan').show();
                        } else {
                            cetakSuratTugasPdf(trIdSuratTugasPegawai);
                        }
                    },
                    error: function () {
                        bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                    },
                    complete: function () {
                        hideLoadingNotification();
                    }
                });

            } else {
                bootbox.alert("Data transaksi surat tugas tidak valid!");
            }
        });

        $(document).on('click', '#btnCetakSuratTugasRevisi2', function () {
            var trIdSuratTugasPegawai = $('#hiddenTrIdSuratTugasPegawai2').val();

            if (trIdSuratTugasPegawai) {
                $.ajax({
                    url: '<?php echo site_url('sdm/trans_surat_tugas/existTembusanSuratTugas'); ?>',
                    type: 'post',
                    dataType: 'json',
                    data: {
                        trIdSuratTugas: trIdSuratTugasPegawai
                    },
                    beforeSend: function () {
                        showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                    },
                    success: function (response) {
                        if (!response.status) {
                            $('#mdlTembusanSuratTugas').modal('show');
                            $('#btnCetakSuratTugasTanpaTembusan').show();
                        } else {
                            cetakSuratTugasPdf(trIdSuratTugasPegawai);
                        }
                    },
                    error: function () {
                        bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                    },
                    complete: function () {
                        hideLoadingNotification();
                    }
                });

            } else {
                bootbox.alert("Data transaksi surat tugas tidak valid!");
            }
        });

        $(document).on('click', '#btnUbahTembusanSuratTugas2', function () {
            var trIdSuratTugas = $('#hiddenTrIdSuratTugasPegawai2').val();

            $.ajax({
                url: '<?php echo site_url('sdm/trans_surat_tugas/loadTembusanSuratTugas'); ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    trIdSuratTugas: trIdSuratTugas
                },
                beforeSend: function () {
                    showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                },
                success: function (response) {
                    $('#mdlTembusanSuratTugas').modal('show');
                    if (response.status) {
                        $('#btnCetakSuratTugasTanpaTembusan').hide();
                        $.each(response.data, function (index, value) {
                            addElmSatkerTembusanSuratTugas(value.unit_tembusan);
                        });
                    } else {
                        addElmSatkerTembusanSuratTugas();
                        $('#btnCetakSuratTugasTanpaTembusan').show();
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

        $(document).on('changeDate', '#dateTanggalAkhirPelaksanaanUndangan', function (event) {
            event.stopImmediatePropagation();
            var tanggalAkhir = $('#inputTanggalAkhirPelaksanaanUndangan').val();
            var tanggalAwal = $('#inputTanggalAwalPelaksanaanUndangan').val();
            if (getValidationServerDate(tanggalAwal, tanggalAkhir) == false) {
                bootbox.alert('Tanggal Selesai Pelaksaan Surat Tugas Tidak Boleh Lebih Kecil Dari Tanggal Mulai.', function () {
                    var server_date = getServerDate();
                    var server_time = getServerTime().split(/\:/g);
                    var format_server_date = server_date + ' ' + server_time[0] + ':' + server_time[1];
                    $('#inputTanggalAkhirPelaksanaanUndangan').val(format_server_date);
                    $('#inputTanggalAwalPelaksanaanUndangan').val(format_server_date);
                });
            }
        });
    }); // end of document ready
</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<?php
$this->load->view('view_general');

/*
 * end of file
 */