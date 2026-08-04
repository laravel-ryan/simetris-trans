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
    .input-uppercase {
        text-transform: uppercase;
    }
</style>

<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;">UPTD - TRANSAKSI AFTAP</span>
</div>
<div class="row-fluid">
    <div class="btn-group">
        <button type="button" id="btnCari" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Cari</button>
        <button type="button" id="btnUbah" class="btn btn-warning" disabled><i class="fa fa-lg fa-edit"></i> Ubah</button>
        <button type="button" id="btnSimpan" class="btn btn-success" disabled><i class="fa fa-lg fa-save"></i> Simpan</button>
        <button type="button" id="btnBatal" class="btn btn-danger" disabled><i class="fa fa-lg fa-times"></i> Batal</button>
        <button type="button" id="btnMasterKantong" class="btn btn-primary"><i class="fa fa-lg fa-list"></i> Master Kantong Darah</button>
    </div>
    <span style="display: inline-block; border-left: 1px solid #ccc; height: 20px; margin: 0 12px 0 8px; vertical-align: middle;"></span>
    <span style="margin-right: 5px; display: inline-block; vertical-align: middle; font-weight: normal;">Jumlah Cetak</span>
    <select id="jumlahCetak" name="jumlahCetak" class="input-small" disabled>
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3">3</option>
        <option value="4">4</option>
        <option value="5">5</option>
        <option value="6">6</option>
        <option value="7">7</option>
        <option value="8">8</option>
    </select>
    <button id="btnCetakBarcodeKantongDarah" type="button" class="btn btn-success" disabled><i class="fa fa-lg fa-print"></i> Cetak</button>
    <button id="btnCetakPdf" type="button" class="btn btn-danger" disabled><i class="fa fa-lg fa-print"></i> Cetak PDF</button>
</div>
<div class="row-fluid well">
    <h4>DATA PENDONOR</h4>
    <div class="row-fluid">
        <form id="frmRegDonor" class="form-inline">
            <!-- left column -->
            <div class="span4">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputTglDaftar">Tanggal Registrasi</label>
                    </span>
                    <input id="inputTglDaftar" type="text" name="tglDaftar" class="date-masked input-date" readonly>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputNoKartuDonor">No. Kartu Donor</label>
                    </span>
                    <input id="inputNoKartuDonor" type="text" name="noKartuDonor" class="input-medium" readonly>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputNamaDonor">Nama Donor</label>
                    </span>
                    <input id="inputNamaDonor" type="text" name="namaDonor" disabled>
                </div>
                <div class="row-fluid">
                    <div class="span7">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputTanggalLahir">Tanggal Lahir</label>
                            </span>
                            <input type="text" id="inputTanggalLahir" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalLahir" data-placement="bottom" disabled>
                        </div>
                    </div>
                    <div class="span5">
                        <div class="input-prepend">
                            <span class="add-on">
                                <label for="inputUmurDonor">Umur</label>
                            </span>
                            <input id="inputUmurDonor" type="text" name="umurDonor" class="input-date" readonly>
                        </div>
                    </div>
                </div>
                <div class="input-prepend after-fluid-area">
                    <span class="add-on left-col">
                        <label for="inputGolonganDarahNama">Golongan Darah</label>
                    </span>
                    <input id="inputGolonganDarahNama" type="text" name="golonganDarahNama" class="input-date" disabled>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputRhesus">Rhesus</label>
                    </span>
                    <input id="inputRhesus" type="text" name="rhesus" class="input-date" disabled>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputGolonganDarahNoHp">Nomor HP / WA</label>
                    </span>
                    <input id="inputGolonganDarahNoHp" type="text" name="inputGolonganDarahNoHp" disabled>
                </div>
            </div>
            <!-- right column -->
            <div class="span4">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputJenisKelamin">Jenis Kelamin</label>
                    </span>
                    <input id="inputJenisKelamin" type="text" name="jenisKelamin" class="input-date" disabled>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputTinggiBadan">Tinggi Badan (cm)</label>
                    </span>
                    <input id="inputTinggiBadan" type="text" name="tinggiBadan" class="input-date" disabled>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputBeratBadan">Berat Badan (kg)</label>
                    </span>
                    <input id="inputBeratBadan" type="text" name="beratBadan" class="input-date" disabled>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputSaranKantongDarah">Saran Kantong Darah</label>
                    </span>
                    <input id="inputSaranKantongDarah" type="text" name="saranKantongDarah" disabled>
                </div>
            </div>
            <div class="span3" style="margin-left: 30px;">
                <div style="padding: 0px 5px;  display: inline-block; position: relative;">
                  <div style="height: 160px; width: 120px; margin: auto; background: #CACACA; overflow-y: hidden;">
                    <img id="imgFoto" src="<?php echo site_url('uptd/trans_reg_donor/loadfoto') ?>" alt="" width="100%" height="auto">
                  <canvas id="imgFotoPreview" height="160" width="120" style="position: absolute; left: 10px; top: 10px;"></canvas>
                  </div>
                </div>
                <div style="margin-left:5px;">
                    <input type="hidden" id="textNoKartuUpload" name="textNoKartuUpload">
                </div>
            </div>
        </form>
    </div>
</div>
<div class="row-fluid well">
    <h4>PEMERIKSAAN AFTAP</h4>
    <div class="row-fluid">
        <form id="frmAftap" class="form-inline">
            <div class="span4">
                <!--
                -- HIDDEN INPUT
                -->
                <input type="hidden" id="hiddenNoKartuDonorAftap" name="hiddenNoKartuDonorAftap">
                <input type="hidden" id="hiddenTrIdPeriksaDarah" name="hiddenTrIdPeriksaDarah">

                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputBarcodeKantongDarah">No. <i>Barcode</i></label>
                    </span>
                    <input id="inputBarcodeKantongDarah" type="text" name="barcodeKantongDarah" class="input-medium" readonly>
                </div>                
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputNoKantongDarah">No. Kantong Darah</label>
                    </span>
                    <input id="inputNoKantongDarah" type="text" name="noKantongDarah" class="input-medium input-uppercase" required>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputNoBedDonor">No. Bed Donor</label>
                    </span>
                    <input id="inputNoBedDonor" type="text" name="noBedDonor" class="input-medium">
                </div>                
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputNoBloodMixer">No. <i>Blood Mixer</i></label>
                    </span>
                    <input id="inputNoBloodMixer" type="text" name="noBloodMixer" class="input-medium">
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="selectVolumeLabuDarah">Volume Darah</label>
                    </span>
                    <?php dropdownVolumeLabuDarah('id="selectVolumeLabuDarah" name="volumeLabuDarah" required', '', TRUE); ?>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="cbApheresis">Donor <i>Apheresis</i></label>
                    </span>
                    <label class="checkbox">
                        <input id="cbApheresis" type="checkbox" name="apheresis" value="1" disabled>
                    </label>
                    <select id="selectJenisDarah" name="jenisDarah" class="hide input-medium" disabled="" style="display: inline-block;" readonly>
                        <option value="">...</option>
                        <option value="8">(PK) Plasma Konvalesen</option>
                        <option value="6">(TA) Thrombocyte Apheresis</option>
                    </select>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputVolumeApheresis">Volume <i>Apheresis</i></label>
                    </span>
                    <input type="text" id="inputVolumeApheresis" name="volumeApheresis" class="input-small decimal-masked">
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="tanggalAftap">Tanggal Aftap</label>
                    </span>
                    <div id="dateTanggalAftap" class="input-append datetime">
                        <input type="text" id="tanggalAftap" class="input-medium datetime-masked" data-autoclose="true" type="text" name="tanggalAftap" data-placement="bottom">
                        <span class="add-on">
                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                        </span>
                    </div>
                </div>
                <!-- <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="selectRuangSimpanDarahKode">Ruang Simpan</label>
                    </span>
                    <?php //dropdownRuangSimpanDarah('id="selectRuangSimpanDarahKode" name="ruangSimpanDarahKode" readonly', '', FALSE); ?>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputNoRakSimpanDarah">No. Rak</label>
                    </span>
                    <input id="inputNoRakSimpanDarah" type="text" name="noRakSimpanDarah" class="" readonly>
                </div> -->
            </div>
            <div class="span4">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="selectJenisKantongDarah">Jenis Kantong Darah</label>
                    </span>
                    <?php dropdownJenisKantongDarah('id="selectJenisKantongDarah" name="jenisKantongDarah" required'); ?>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputDurasiAftap">Durasi Aftap (menit)</label>
                    </span>
                    <input id="inputDurasiAftap" type="text" name="durasiAftap" class="input-date">
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="cbStatusLabuDarah">Status Labu Darah</label>
                    </span>
                    <label class="checkbox">
                        <input id="cbStatusLabuDarah" type="checkbox" name="statusLabuDarah" value="1"> Ya, Diterima
                    </label>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="selectAlasanDitolak">Alasan Ditolak</label>
                    </span>
                    <?php echo dropdownAlasanDitolakUptd('id="selectAlasanDitolak" name="alasanDitolak"', '', TRUE, array('ralsKode' => '14')); ?>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col add-on-textarea">
                        <label for="inputKeteranganDitolak">Keterangan</label>
                    </span>
                    <textarea id="inputKeteranganDitolak" name="keteranganDitolak" class="add-on-textarea-body" required></textarea>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="selectNamaPetugasKode">Nama Petugas</label>
                    </span>
                    <select id="selectNamaPetugasKode" name="namaPetugasKode" required>
                        <?php
                        echo '<option value="">...</option>';
                        foreach ($namapegawai->result() as $row) {
                            echo '<option value="'.$row->kode.'">'.$row->mpg_gelar_depan;
                            if ($row->mpg_gelar_depan != NULL) {
                                echo ' ';
                            }
                            echo $row->mpg_nama.' '.$row->mpg_gelar_belakang.' - '.$row->mpg_nip.'</option>';
                        }
                        ?>
                    </select>
                </div>
            </div>
            <div class="span4">
                <div class="input-prepend">
                    <!-- <span class="add-on left-col">
                        <label for="inputMerkKantong">Merk Kantong</label>
                    </span> -->
                    <!-- <input id="inputMerkKantong" type="text" name="merkKantong" class="input-medium"> -->
                    <span class="add-on left-col">
                        <label for="kodeMerkKantong">Merk Kantong</label>
                    </span>
                    <?php dropdownMstKantongDarah('id="kodeMerkKantong" name="kodeMerkKantong" class="input-medium" required'); ?>
                </div>
                <span id="infoAntiKoagulan" class="add-on label label-info" style="margin-left: 5px;"></span>

                <div class="input-prepend">
                    <!-- <span class="add-on left-col">
                        <label for="inputNoLotKantong">No. Lot Kantong</label>
                    </span> -->
                    <!-- <input id="inputNoLotKantong" type="text" name="noLotKantong" class="input-medium"> -->
                    <span class="add-on left-col">
                        <label for="kodeDetailKantong">No. Lot Kantong</label>
                    </span>
                    <select id="kodeDetailKantong" type="text" name="kodeDetailKantong" class="input-medium" required></select>
                </div>
                <span id="infoKadaluarsaLotKantong" class="add-on label label-warning" style="margin-left: 5px;"></span>
                <div class="input-prepend">
                    <span class="add-on left-col"><label>Kemasan Kantong</label></span>
                    <label class="checkbox"><input id="radioKemasanKantongBaik" type="radio" name="kemasanKantong" value="1">Baik</label>
                    <label class="checkbox"><input id="radioKemasanKantongRusak" type="radio" name="kemasanKantong" value="2">Rusak</label>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col"><label>Warna Antikoagulan</label></span>
                    <label class="checkbox"><input id="radioWarnaAntikoagulanTidak" type="radio" name="warnaAntikoagulan" value="2">Tidak Keruh</label>
                    <label class="checkbox"><input id="radioWarnaAntikoagulanKeruh" type="radio" name="warnaAntikoagulan" value="1">Keruh</label>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col"><label>Kelembaban Kantong</label></span>
                    <label class="checkbox"><input id="radioKelembabanKantongTidak" type="radio" name="kelembababKantong" value="2">Tidak Lembab</label>
                    <label class="checkbox"><input id="radioKelembabanKantongLembab" type="radio" name="kelembababKantong" value="1">Lembab</label>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col"><label>Jarum</label></span>
                    <label class="checkbox"><input id="radioJarumTidak" type="radio" name="jarum" value="2">Tidak Cacat</label>
                    <label class="checkbox"><input id="radioJarumCacat" type="radio" name="jarum" value="1">Cacat</label>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col"><label>Selang</label></span>
                    <label class="checkbox"><input id="radioSelangTidak" type="radio" name="selang" value="2">Tidak Cacat</label>
                    <label class="checkbox"><input id="radioSelangCacat" type="radio" name="selang" value="1">Cacat</label>
                </div>
            </div>
        </form>
    </div>
</div>
<div class="row-fluid well" style="margin-bottom: 20px;">
    <div class="row-fluid">
        <div class="row-fluid wrapper-judul">
            <div class="span5">
                <h4 class="judul">DAFTAR KUNJUNGAN AFTAP</h4>
            </div>
            <div class="span7">
                <div class="btn-group right" style="margin-top: 6px; ">
                    <button type="button" id="btnReload" class="btn btn-success"><i class="fa fa-lg fa-refresh"></i> Muat Ulang</button>
                </div>
            </div>
        </div>
    </div>
    <div class="row-fluid">
        <div style="position: relative">
            <div class="header_caption ui-widget-header ui-corner-top"></div>
            <div id="tblLoadingAnimationDaftarKunjunganDonor" class="small-spinner" style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
        </div>
        <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
            <table id="tblDaftarKunjunganDonor">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Waktu Registrasi</th>
                        <th>No. Kartu Donor</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Golongan Darah</th>
                        <th>Tanggal Lahir / Umur</th>
                        <!--<th>Status Periksa Darah</th>-->
                        <th>No. <i>Barcode</i></th>
                        <th>Alasan Ditolak</th>
                        <th>Alamat Rumah</th>
                        <th>No. HP</th>
                    </tr>
                </thead>
                <tbody id="tbdDaftarKunjunganDonor"></tbody>
            </table>
        </div>
    </div>
</div>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false" data-default-loading-modal="">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="loading-notif" class="label label-important">Sedang memproses data. Mohon tunggu.</span>
    </div>
</div>

<?php $this->load->view('uptd/view_modal_cari_kunjungan_aftap'); ?>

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

        // window init
        initFormAftap();
        $('.date-masked').inputmask('d-m-y');
        $('div.date').datetimepicker({
            format: 'dd-MM-yyyy',
            pickTime: false,
            autoclose: true
        });

        // $('.datetime-masked').inputmask('datetimedashed');
        $('.datetime-masked').inputmask('datetime', {
            mask: "1-2-y h:s:s",            
            placeholder: "dd-mm-yyyy hh:mm",
            alias: "datetime",
            leapday: "29-02-",
            separator: '-',
            hourFormat: "24"
        });

        $('div.datetime').datetimepicker({
            format: 'dd-MM-yyyy hh:mm:ss',
            pickTime: true,
            autoclose: true
        });

        $('.decimal-masked').inputmask('decimal');
        $('#dateTanggalAftap').datetimepicker('disable');

        // Helper function to control print button and quantity dropdown state
        function setBtnCetakState(isDisabled) {
            $('#btnCetakBarcodeKantongDarah').prop('disabled', isDisabled);
            $('#btnCetakPdf').prop('disabled', isDisabled);
            $('#jumlahCetak').prop('disabled', isDisabled);
        }

        function initFormAftap() {

            clearFields('frmRegDonor');
            clearFields('frmAftap');
            resetValidationForm('frmAftap');
            disableForm('frmAftap', '#inputBarcodeKantongDarah, #inputBarcodeKantongDarah');


            $('#inputNoKartuDonor').prop('readonly', true);
            $('#inputBarcodeKantongDarah').prop('readonly', true);

            $('#btnUbah').prop('disabled', true);
            $('#btnSimpan').prop('disabled', true);
            $('#btnBatal').prop('disabled', true);
            setBtnCetakState(true);
        }

        var $tblDaftarKunjunganDonor = $('#tblDaftarKunjunganDonor').DataTable({
            scrollY: "320px",
            scrollX: false,
            //scrollCollapse: true,
            paging: false,
            dom: 'ft',
            ajax: {
                url: '<?php echo site_url('uptd/trans_aftap/dataKunjunganDiterimaPeriksaDarah'); ?>',
                type: 'post',
                data: function () {
                    return $('#frmFilter').serializeObject();
                }
            },
            columns: [
                {data: null, name: "no"},
                {data: "tglRegKunjungan", className: 'col-center nowrap'},
                {data: "noKartu", className: 'col-center'},
                {data: "namaDonor", className: 'nowrap'},
                {data: "jenisKelamin"},
                {data: "golonganDarahNama"},
                {data: "tglLahirUmur", className: 'nowrap'},
                /*
                 * 
                 {
                 data: null,
                 name: 'statusDiterimaTeks',
                 className: '',
                 render: function (data, type, full, meta) {
                 var addClass = '';
                 if (data.statusDiterimaKode == '1') {
                 addClass = 'label-success';
                 } else if (data.statusDiterimaKode == '0') {
                 addClass = 'label-important';
                 } else {
                 addClass = 'label-info';
                 }
                 
                 var html = '<span class="labelStatusPeriksa label ' + addClass + '">' + data.statusDiterimaTeks + '</span>';
                 return html;
                 }
                 },
                 */
                {data: "barcodeKantongDarah"},
                {data: "keteranganDitolakLabu"},
                {data: "alamat", className: 'nowrap'},
                {data: "noHp", className: 'nowrap'},
                {data: "noKartu", visible: false}
            ],
            rowCallback: function (row, data, index) {
                var no = index + 1;

                $(row).find('td:eq(0)').html(no);
            }
        });

        $(document).on('click', '#btnCari', function () {
            $('#mdlCariAftap').modal('show');
        });

        $('#btnSimpan').on('click', function () {
            if ($('#frmAftap').valid()) {

                // get the complete form include the disabled element
                var form = $('#frmAftap').serializeObjectDisabledElement();

                $.ajax({
                    url: '<?php echo site_url('uptd/trans_aftap/simpan'); ?>',
                    type: 'post',
                    dataType: 'json',
                    data: form,
                    beforeSend: function () {
                        showLoadingNotification("Sedang menyimpan. Mohon tunggu..");
                    },
                    success: function (response) {

                        if (response.status) {
                            disableForm('frmAftap', '#inputBarcodeKantongDarah, #inputBarcodeKantongDarah');

                            // set data to the form
                            setDataToFrmAftap(response.data);

                            $('#btnSimpan').prop('disabled', true);
                            $('#btnUbah').prop('disabled', true);
                            $('#btnBatal').prop('disabled', true);
                            setBtnCetakState(false);

                            // reload data kunjungan
                            $('#btnReload').click();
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

        $(document).on('click', '#btnReload', function () {
            showLoadingNotification();
            $tblDaftarKunjunganDonor.ajax.reload(function () {

                $tblDaftarKunjunganDonor.columns.adjust();
                hideLoadingNotification();
            });
        });

        $(document).on('click', '#btnUbah', function () {
            setBtnCetakState(true);

            $.ajax({
                url: "<?php echo site_url('uptd/trans_aftap/editAllowed'); ?>",
                type: 'post',
                dataType: 'json',
                data: {
                    hiddenTrIdPeriksaDarah: $('#hiddenTrIdPeriksaDarah').val()
                },
                beforeSend: function () {
                    showLoadingNotification("Sedang mengecek izin perubahan data. Mohon tunggu..");
                },
                success: function (response) {
                    if (response.sudahDiRuangSimpan == 0) {
                        $('#btnSimpan').prop('disabled', false);
                        enableForm('frmAftap');
                        // belum ada transaksi skrining, boleh diubah
                        if (response.sudahSkrining == 0) {
                            if ($('#cbStatusLabuDarah').is(':checked')) {
                                $('#selectAlasanDitolak').prop('disabled', true);
                                $('#inputKeteranganDitolak').prop('disabled', true);
                            }
                        } else {
                            $('#cbStatusLabuDarah').prop('disabled', true);
                            $('#selectAlasanDitolak').prop('disabled', true);
                            $('#inputKeteranganDitolak').prop('disabled', true);
                        }

                        // belum ada transaksi olah darah, boleh diubah
                        if (response.sudahOlahDarah == 0) {
                            $('#selectJenisKantongDarah').prop('disabled', false);
                            $('#inputNoKantongDarah').prop('disabled', false);
                        } else {
                            $('#selectJenisKantongDarah').prop('disabled', true);
                            $('#inputNoKantongDarah').prop('disabled', true);
                        }
                        
                        $('#cbApheresis').prop('disabled', true);
                        $('#dateTanggalAftap').datetimepicker('disable');
                        if (!$('#cbApheresis').is(':checked')) {
                            $('#inputVolumeApheresis').prop('disabled', true);
                        } else {
                            $('#selectVolumeLabuDarah').prop('disabled', true);
                            $('#dateTanggalAftap').datetimepicker('enable');
                        }
                    } else {
                        $('#btnSimpan').prop('disabled', true);
                        bootbox.alert('Kantong darah sudah berada di ruang penyimpanan. Data tidak diijinkan untuk diubah.');
                    }

                },
                error: function () {
                    bootbox.alert("Terjadi kesalahan saat menghubungi server. Hubungi administrator untuk bantuan.");
                },
                complete: function () {
                    hideLoadingNotification();
                }
            });
        });

        $(document).on('click', '#btnBatal', function () {
            initFormAftap();
        });

        $(document).on('click', '#tblHasilCariAftap tr', function () {
            var $tr = $(this)
                    , data = $tblHasilCariAftap.row($tr).data()
                    ;

            if (data && typeof data.trIdPeriksaDarah !== 'undefined') {

                // jika sudah ada barcode dan tanggal terima darah belum ada (dummy apheresis), cek skrining
                if (data.barcodeKantongDarah && !data.tglTerimaDarah) {

                    ajaxCekSkriningApheresis(data.barcodeKantongDarah, function (response) {
                        if (response.lolosSkrining) {
                            ajaxLoadDataPendonorAftap(data.trIdPeriksaDarah);
                        } else {
                            // reset the form
                            initFormAftap();

                            bootbox.alert(response.msg);
                        }
                    });
                } else {
                    ajaxLoadDataPendonorAftap(data.trIdPeriksaDarah);
                }
                $('#mdlCariAftap').modal('hide');
            }
        });

        $(document).on('click', '#tbdDaftarKunjunganDonor tr', function () {
            var currentTr = $(this)
                    ;

            var rowData = $tblDaftarKunjunganDonor.row(currentTr).data();

            // status diterima
            if (rowData.statusDiterimaKode) {
                if (rowData.statusDiterimaKode == '1') {
                    if (rowData.barcodeKantongDarah && !rowData.tglTerimaDarah) {
                        ajaxCekSkriningApheresis(rowData.barcodeKantongDarah, function (response) {
                            if (response.lolosSkrining) {
                                ajaxLoadDataPendonorAftap(rowData.trIdPeriksaDarah);
                            } else {
                                // reset the form
                                initFormAftap();

                                bootbox.alert(response.msg);
                            }
                        });
                    } else {
                        ajaxLoadDataPendonorAftap(rowData.trIdPeriksaDarah);
                    }
                }
            }
        });

        function ajaxLoadDataPendonorAftap(trIdPeriksaDarah) {
            $.ajax({
                url: '<?php echo site_url('uptd/trans_aftap/loadDataPendonorPeriksaDarahById'); ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    trIdPeriksaDarah: trIdPeriksaDarah
                },
                beforeSend: function () {
                    showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                },
                success: function (response) {
                    if (response.status) {

                        // prepare the form
                        resetValidationForm('frmAftap');
                        clearFields('frmAftap');
                        disableForm('donorPengganticontainer');

                        clearFields('frmRegDonor');

                        // set data form info donor
                        $('#inputTglDaftar').val(response.data.tgl_reg_kunjungan);
                        $('#inputNoKartuDonor').val(response.data.no_kartu);
                        $('#inputNamaDonor').val(response.data.nama_donor);
                        $('#inputTanggalLahir').val(response.data.tgl_lahir);
                        $('#inputUmurDonor').val(response.data.umur);
                        $('#inputGolonganDarahNama').val(response.data.golongan_darah_nama);
                        var rhesus = '';
                        if(response.data.rhesus == '1') {
                            rhesus = '+';
                        } else if (response.data.rhesus == '2') {
                            rhesus = '-';
                        }
                        $('#inputRhesus').val(rhesus);
                        $('#inputGolonganDarahNoHp').val(response.data.no_hp);
                        
                        $('#inputJenisKelamin').val(response.data.jenis_kelamin);
                        $('#inputTinggiBadan').val(response.data.tinggi_badan);
                        $('#inputBeratBadan').val(response.data.berat_badan);
                        
                        if (response.data.jenis_kantong == '001') {
                            $('#inputSaranKantongDarah').val('Single');
                        } else if (response.data.jenis_kantong == '002') {
                            $('#inputSaranKantongDarah').val('Double');
                        } else if (response.data.jenis_kantong == '003') {
                            $('#inputSaranKantongDarah').val('Triple');
                        } else if (response.data.jenis_kantong == '004') {
                            $('#inputSaranKantongDarah').val('Quadruple');
                        }

                        // set data form aftap
                        $('#hiddenNoKartuDonorAftap').val(response.data.no_kartu);
                        $('#hiddenTrIdPeriksaDarah').val(response.data.tr_id_periksa_darah);


                        $('#inputNoKantongDarah').val(response.data.no_kantong_darah);
                        $('#inputBarcodeKantongDarah').val(response.data.barcode_kantong_darah);
                        
                        /*if (response.data.ruang_simpan_darah_kode) {
                            $('#selectRuangSimpanDarahKode').val(response.data.ruang_simpan_darah_kode);
                        }
                        $('#inputNoRakSimpanDarah').val(response.data.no_rak_simpan_darah);*/

                        if (response.data.volume_labu_darah) {
                            $('#selectVolumeLabuDarah').val(response.data.volume_labu_darah);
                        }

                        $('#cbApheresis').prop('disabled', true);
                        $('#tanggalAftap').prop('disabled', true);
                        if (response.data.status_apheresis == '1') {
                            $('#cbApheresis').prop('checked', true);
                            $('#inputVolumeApheresis').val(response.data.volume_apheresis);
                        $('#tanggalAftap').prop('disabled', true);
                        } else {
                            $('#cbApheresis').prop('checked', false);
                        }

                        if(response.data.tgl_jam_terima_darah) {
                            $('#tanggalAftap').val(response.data.tgl_jam_terima_darah);
                        }

                        if (response.data.jenis_darah_kode == '6' || response.data.jenis_darah_kode == '8') {
                            $('#selectJenisDarah').val(response.data.jenis_darah_kode);
                        }


                        if (response.data.status_labu_darah == '1') {
                            $('#cbStatusLabuDarah').prop('checked', true);
                        } else {
                            $('#cbStatusLabuDarah').prop('checked', false);
                        }
                        $('#selectJenisKantongDarah').val(response.data.jenis_kantong_darah_kode);
                        $('#selectAlasanDitolak').val(response.data.alasan_ditolak_labu);
                        $('#inputKeteranganDitolak').val(response.data.keterangan_ditolak_labu);

                        if (response.data.barcode_kantong_darah) {

                            // bukan apeheresis
                            if (response.data.tgl_terima_darah) {
                                disableForm('frmAftap', '#inputBarcodeKantongDarah, #inputBarcodeKantongDarah');
                                $('#btnSimpan').prop('disabled', true);
                                setBtnCetakState(false);
                                $('#btnUbah').prop('disabled', false);
                            } else {
                                // data penerimaan dummy (kasus apheresis)
                                enableForm('frmAftap');
                                // enable btnSimpan
                                $('#selectVolumeLabuDarah').prop('disabled', true);
                                $('#cbApheresis').prop('disabled', true);
                                $('#inputNoKantongDarah').focus();

                                $('#btnSimpan').prop('disabled', false);
                                setBtnCetakState(true);

                            }

                        } else {

                            enableForm('frmAftap', '#inputVolumeApheresis');
                            // enable btnSimpan
                            $('#btnSimpan').prop('disabled', false);
                            setBtnCetakState(true);
                            $('#cbApheresis').prop('disabled', true);
                            $('#inputNoKantongDarah').focus();

                        }
                        
                        $('#inputNoBedDonor').val(response.data.no_bed_donor);
                        $('#inputNoBloodMixer').val(response.data.no_blood_mixer);
                        $('#inputDurasiAftap').val(response.data.durasi_aftap);
                        $('#selectNamaPetugasKode').val(response.data.nama_petugas_kode);
                        // $('#inputMerkKantong').val(response.data.merk_kantong);
                        // $('#inputNoLotKantong').val(response.data.no_lot_kantong);
                        $('#kodeMerkKantong').val(response.data.kode_merk_kantong);
                        let optLoadNoLotKantong = {
                            kodeDetailKantong: response.data.kode_detail_kantong
                        };
                        loadNoLotKantong(response.data.kode_merk_kantong, optLoadNoLotKantong);

                        if (response.data.kemasan_kantong == '1') {
                            $('#radioKemasanKantongBaik').prop('checked', true);
                        } else if (response.data.kemasan_kantong == '2') {
                            $('#radioKemasanKantongRusak').prop('checked', true);
                        }
                        if (response.data.warna_antikoagulan == '1') {
                            $('#radioWarnaAntikoagulanKeruh').prop('checked', true);
                        } else if (response.data.warna_antikoagulan == '2') {
                            $('#radioWarnaAntikoagulanTidak').prop('checked', true);
                        }
                        if (response.data.kelembabab_kantong == '1') {
                            $('#radioKelembabanKantongLembab').prop('checked', true);
                        } else if (response.data.kelembabab_kantong == '2') {
                            $('#radioKelembabanKantongTidak').prop('checked', true);
                        }
                        if (response.data.jarum == '1') {
                            $('#radioJarumCacat').prop('checked', true);
                        } else if (response.data.jarum == '2') {
                            $('#radioJarumTidak').prop('checked', true);
                        }
                        if (response.data.selang == '1') {
                            $('#radioSelangCacat').prop('checked', true);
                        } else if (response.data.selang == '2') {
                            $('#radioSelangTidak').prop('checked', true);
                        }

                        var namafoto = response.data.filephoto;
                        $.ajax({
                            url: '<?php echo site_url('uptd/trans_reg_donor/loadfoto2'); ?>',
                            type: 'POST',
                            data: {namafoto:namafoto},
                            success: function (result) {
                                $('#imgFoto').attr('src','data:image/png;base64,' + result);
                            }
                        });


                        // set required / not required
                        onChangeStatusLabuDarah();						

                        $('#btnBatal').prop('disabled', false);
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
        }

        function ajaxCekSkriningApheresis(barcodeKantongDarah, callback) {
            $.ajax({
                url: '<?php echo site_url('uptd/trans_aftap/cekSkriningApheresis'); ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    barcodeKantongDarah: barcodeKantongDarah
                },
                beforeSend: function () {
                    showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                },
                success: callback,
                error: function () {
                    bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                },
                complete: function () {
                    hideLoadingNotification();
                }
            });
        }

        $(document).on('change', '#cbStatusLabuDarah', function () {
            onChangeStatusLabuDarah();
        });

        function onChangeStatusLabuDarah() {
            var $this = $('#cbStatusLabuDarah');

            if ($this.is(':checked')) {
                $('#selectAlasanDitolak').prop('disabled', true);
                $('#selectAlasanDitolak').prop('required', false);
                $('#selectAlasanDitolak').val('');

                $('#inputKeteranganDitolak').prop('disabled', true);
                $('#inputKeteranganDitolak').prop('required', false);
                $('#inputKeteranganDitolak').val('');
            } else {
                $('#selectAlasanDitolak').prop('disabled', false);
                $('#selectAlasanDitolak').prop('required', true);

                $('#inputKeteranganDitolak').prop('disabled', false);
                $('#inputKeteranganDitolak').prop('required', true);
            }
        }

        $(document).on('change', '#cbApheresis', function () {
            onChangeApheresis();
        });

        function onChangeApheresis() {
            var $this = $('#cbApheresis');

            if ($this.is(':checked')) {
                $('#selectVolumeLabuDarah').prop('disabled', true);
                $('#selectVolumeLabuDarah').val('');

                $('#inputVolumeApheresis').prop('disabled', false);
                $('#inputVolumeApheresis').focus();

                $('#dateTanggalAftap').datetimepicker('enable');
            } else {
                $('#selectVolumeLabuDarah').prop('disabled', false);
                $('#selectVolumeLabuDarah').focus();

                $('#inputVolumeApheresis').prop('disabled', true);
                $('#inputVolumeApheresis').val('');

                $('#dateTanggalAftap').datetimepicker('enable');
            }
        }

        function setDataToFrmAftap(data) {
            $('#inputBarcodeKantongDarah').val(data.barcodeKantongDarah);
        }

        $(document).on('click', '#btnCetakBarcodeKantongDarah', function () {
            var jumlahCetak = $('#jumlahCetak').val();
            var barcodeKantongDarah = $('#inputBarcodeKantongDarah').val();
            
            // Validation
            if (!barcodeKantongDarah) {
                bootbox.alert('Barcode kantong darah tidak ditemukan.');
                return;
            }
            
            if (!jumlahCetak || jumlahCetak < 1 || jumlahCetak > 8) {
                bootbox.alert('Jumlah cetak harus antara 1-8.');
                return;
            }
            
            $.ajax({
                url: '<?php echo site_url('uptd/trans_aftap/cetakLabelKecilLabuDarahTsc'); ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    barcodeKantongDarah: barcodeKantongDarah,
                    jumlahCetak: jumlahCetak
                },
                beforeSend: function () {
                    showLoadingNotification("Sedang mencetak label. Mohon tunggu..");
                },
                success: function (response) {
                    if (response.status) {
                        toastr.success(response.msg);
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
        });

        $(document).on('click', '#btnCetakPdf', function () {
            var barcodeKantongDarah = $('#inputBarcodeKantongDarah').val();
            
            // Validation
            if (!barcodeKantongDarah) {
                bootbox.alert('Barcode kantong darah tidak ditemukan.');
                return;
            }
            
            // Open PDF in new window
            var url = '<?php echo site_url('uptd/trans_aftap/cetakPdf'); ?>?barcodeKantongDarah=' + encodeURIComponent(barcodeKantongDarah);
            window.open(url, 'PrintPDF', 'width=800,height=600,scrollbars=yes,resizable=yes');
        });

        $(document).on('click', '#btnMasterKantong', function() {
            bootbox.confirm('Halaman akan diarahkan ke Master Kantong Darah. Apakah Anda yakin?', function(result) {
                if (result){
                    window.open('<?php echo site_url('master/mst_kantong_darah') ?>');
                }
            })
        });

        function loadNoLotKantong(kodeMerkKantong, opt) {
            $('#infoAntiKoagulan').text('');
            $('#infoKadaluarsaLotKantong').text('');


            if(typeof kodeMerkKantong === 'undefined' || kodeMerkKantong == '' || kodeMerkKantong == null) {
                return;
            }

            let $kodeMerkKantong = $('#kodeMerkKantong');
            let selectedMerkKantong = $kodeMerkKantong.val();
            let dataMerkKantong = $kodeMerkKantong.find('option[value="' + selectedMerkKantong + '"]').data();
            let namaAntikoagulan = '';

            if(dataMerkKantong) {
                if (dataMerkKantong.namaAntikoagulan) {
                    namaAntikoagulan = dataMerkKantong.namaAntikoagulan;
                }
            }
            $('#infoAntiKoagulan').text(namaAntikoagulan);


            $.ajax({
                url: '<?php echo site_url('uptd/trans_aftap/getNoLotKantong') ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    kodeMerkKantong: kodeMerkKantong
                },
                beforeSend: function () {
                    showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                },
                success: function (response) {
                    if (response.status) {
                        let options = '<option value="">...</option>';
                        if(response.data.length > 0) {
                            response.data.forEach(function(item) {
                                let dataAttr = '';
                                let tglKadaluarsaLotKantong = item.tglKadaluarsaLotKantong?? '';

                                dataAttr += `data-kadaluarsa="${tglKadaluarsaLotKantong}"`;

                                options += `<option value="${item.kodeDetailKantong}" ${dataAttr}>${item.noLotKantong}</option>`;
                            });
                            $('#kodeDetailKantong').html(options);
                        }

                        if (typeof opt.kodeDetailKantong !== 'undefined') {
                            $('#kodeDetailKantong').val(opt.kodeDetailKantong);

                        }

                        let $elmKodeDetailKantong = $('#kodeDetailKantong').find('option:selected');
                        let tglKadaluarsaLotKantong = $elmKodeDetailKantong.data('kadaluarsa');

                        if(tglKadaluarsaLotKantong) {
                            $('#infoKadaluarsaLotKantong').text('ED: ' + tglKadaluarsaLotKantong);
                        }

                    } else {
                        let options = '<option value="">...</option>';
                        $('#kodeDetailKantong').html(options);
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
        }

        $(document).on('change', '#kodeMerkKantong', function () {
            let val = $(this).val();
            loadNoLotKantong(val, {});
        });

        $(document).on('change', '#kodeDetailKantong', function () {
            let $elmKodeDetailKantong = $(this).find('option:selected');
            let tglKadaluarsaLotKantong = $elmKodeDetailKantong.data('kadaluarsa');
            $('#infoKadaluarsaLotKantong').text('ED: ' + tglKadaluarsaLotKantong);
        });
    }); // end of document ready
</script>
<script type="text/css" src="<?php echo base_url() ?>assets/css/global/global-function.css"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>