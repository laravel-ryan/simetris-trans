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
    <span class="blinker right" style="padding-bottom: 5px;">UPTD - TRANSAKSI UBAH NO KANTONG</span>
</div>
<div class="row-fluid">
    <div class="btn-group">
        <button type="button" id="btnCari" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Cari</button>
        <button type="button" id="btnUbah" class="btn btn-warning" disabled><i class="fa fa-lg fa-edit"></i> Ubah</button>
        <button type="button" id="btnSimpan" class="btn btn-success" disabled><i class="fa fa-lg fa-save"></i> Simpan</button>
        <button type="button" id="btnBatal" class="btn btn-danger" disabled><i class="fa fa-lg fa-times"></i> Batal</button>
        <button id="btnCetakBarcodeKantongDarah" type="button" class="btn btn-success" disabled><i class="fa fa-lg fa-print"></i> Cetak</button>
    </div>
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
                    <input id="inputNamaDonor" type="text" name="namaDonor" class="input-medium" disabled>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputGolonganDarahNama">Golongan Darah</label>
                    </span>
                    <input id="inputGolonganDarahNama" type="text" name="golonganDarahNama" class="input-medium" disabled>
                </div>
            </div>
        </form>
        <form id="frmAftap" class="form-inline">
            <input type="hidden" id="hiddenNoKartuDonorAftap" name="hiddenNoKartuDonorAftap"> <!-- HIDEN INPUT -->
            <input type="hidden" id="hiddenTrIdPeriksaDarah" name="hiddenTrIdPeriksaDarah"> <!-- HIDEN INPUT -->
            <input type="hidden" id="hiddenIdTrans" name="hiddenIdTrans">
            <input type="hidden" id="hiddenNoKantongDarah" name="hiddenNoKantongDarah">
            <input type="hidden" id="hiddenJenisDarah" name="hiddenJenisDarah">
            <div class="span4">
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
                    <input id="inputNoKantongDarahOld" type="hidden" name="noKantongDarahOld" class="input-medium input-uppercase" >
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col add-on-textarea">
                        <label for="inputKeteranganDiganti">Keterangan</label>
                    </span>
                    <textarea id="inputKeteranganDiganti" name="inputKeteranganDiganti" class="add-on-textarea-body" required></textarea>
                </div>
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
<?php $this->load->view('uptd/view_modal_cari_nokantong'); ?>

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
    $('.decimal-masked').inputmask('decimal');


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
        $('#btnCetakBarcodeKantongDarah').prop('disabled', true);
    }

    var $tblDaftarKunjunganDonor = $('#tblDaftarKunjunganDonor').DataTable({
        scrollY: "320px",
        scrollX: false,
        //scrollCollapse: true,
        paging: false,
        dom: 'ft',
        ajax: {
            url: '<?php echo site_url('uptd/trans_ubah_nokantong/dataKunjunganDiterimaPeriksaDarah'); ?>',
            type: 'post',
            data: function () {
                return $('#frmFilter').serializeObject();
            }
        },
        columns: [
        {data: null, name: "no"},
        {data: "tgl_reg_kunjungan", className: 'col-center nowrap'},
        {data: "no_kartu", className: 'col-center'},
        {data: "nama_donor", className: 'nowrap'},
        {data: "id_trans", className: 'nowrap'},
        {data: "jenis_kelamin"},
        {data: "golongan_darah_nama"},
        {data: "tgl_lahir_umur", className: 'nowrap'},
        {data: "barcode_kantong_darah"},
        {data: "keterangan_ditolak_labu"},
        {data: "alamat", className: 'nowrap'},
        {data: "no_hp", className: 'nowrap'},
        {data: "no_kartu", visible: false}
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
                url: '<?php echo site_url('uptd/trans_ubah_nokantong/simpan'); ?>',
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
                        $('#btnCetakBarcodeKantongDarah').prop('disabled', false);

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
        $('hiddenNoKantongDarah').val(hiddenNoKantongDarah);
        $('#btnCetakBarcodeKantongDarah').prop('disabled', true);

        $.ajax({
            url: "<?php echo site_url('uptd/trans_ubah_nokantong/editAllowed'); ?>",
            type: 'post',
            dataType: 'json',
            data: {
            hiddenTrIdPeriksaDarah: $('#hiddenTrIdPeriksaDarah').val()
            },
            beforeSend: function () {
                showLoadingNotification("Sedang mengecek izin perubahan data. Mohon tunggu..");
            },
            success: function (response) {
            //  if (response.sudahDiRuangSimpan == 0) {
                    $('#btnSimpan').prop('disabled', false);
                    enableForm('frmAftap');
                    // belum ada transaksi skrining, boleh diubah
                    if (response.sudahSkrining == 0) {
                        if ($('#cbStatusLabuDarah').is(':checked')) {
                            $('#selectAlasanDitolak').prop('disabled', true);
                            $('#inputKeteranganDiganti').prop('enable', true);
                        }
                    } else {
                        $('#cbStatusLabuDarah').prop('disabled', true);
                        $('#selectAlasanDitolak').prop('disabled', true);
                        $('#inputKeteranganDiganti').prop('enable', true);
                    }

                    // belum ada transaksi olah darah, boleh diubah
                    if (response.sudahOlahDarah == 0) {
                        $('#selectJenisKantongDarah').prop('disabled', false);
                    } else {
                        $('#selectJenisKantongDarah').prop('disabled', true);
                    }
                    
                    if (!$('#cbApheresis').is(':checked')) {
                        $('#inputVolumeApheresis').prop('disabled', true);
                    } else {
                        $('#selectVolumeLabuDarah').prop('disabled', true);
                    }						
                // } else {
                //     $('#btnSimpan').prop('disabled', true);
                //     bootbox.alert('Kantong darah sudah berada di ruang penyimpanan. Data tidak diijinkan untuk diubah.');
                // }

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

        if (data && typeof data.tr_id_periksa_darah !== 'undefined') {

            // jika sudah ada barcode dan tanggal terima darah belum ada (dummy apheresis), cek skrining
            if (data.barcode_kantong_darah && !data.tgl_terima_darah) {

                ajaxCekSkriningApheresis(data.barcode_kantong_darah, function (response) {
                    if (response.lolosSkrining) {
                        setDataUbahNoSelang(data);
                    } else {
                        // reset the form
                        initFormAftap();

                        bootbox.alert(response.msg);
                    }
                });
            } else {
                setDataUbahNoSelang(data);
            }
            $('#mdlCariAftap').modal('hide');
        }

    });


    function setDataUbahNoSelang(data) {
        var hiddenNoKantongDarah = data.no_kantong_darah;
        // prepare the form
        resetValidationForm('frmAftap');
        clearFields('frmAftap');
        disableForm('donorPengganticontainer');

        clearFields('frmRegDonor');

        // set data form info donor
        $('#inputTglDaftar').val(data.tgl_reg_kunjungan);
        $('#inputNoKartuDonor').val(data.no_kartu);
        $('#inputNamaDonor').val(data.nama_donor);
        $('#inputTanggalLahir').val(data.tgl_lahir);
        $('#inputUmurDonor').val(data.umur);
        $('#inputGolonganDarahNama').val(data.golongan_darah_nama);

        // set data form aftap
        $('#hiddenNoKartuDonorAftap').val(data.no_kartu);
        $('#hiddenTrIdPeriksaDarah').val(data.tr_id_periksa_darah);

        $('#inputKeteranganDiganti').val(data.keterangan_diganti);
        $('#inputNoKantongDarah').val(data.no_kantong_darah);
        $('#inputNoKantongDarahOld').val(data.no_kantong_darah);
        $('#hiddenIdTrans').val(data.id_trans);
        $('#hiddenNoKantongDarah').val(data.no_kantong_darah);
        $('#inputBarcodeKantongDarah').val(data.barcode_kantong_darah);
        $('#hiddenNoKantongDarah').val(data.jenis_kantong_darah_kode);
        if (data.ruang_simpan_darah_kode) {
            $('#selectRuangSimpanDarahKode').val(data.ruang_simpan_darah_kode);
        }
        $('#inputNoRakSimpanDarah').val(data.no_rak_simpan_darah);
        if (data.volume_labu_darah) {
            $('#selectVolumeLabuDarah').val(data.volume_labu_darah);
        }

        if (data.status_apheresis == '1') {
            $('#cbApheresis').prop('checked', true);
            $('#inputVolumeApheresis').val(data.volume_apheresis);
        } else {
            $('#cbApheresis').prop('checked', false);
        }

        if (data.status_labu_darah == '1') {
            $('#cbStatusLabuDarah').prop('checked', true);
        } else {
            $('#cbStatusLabuDarah').prop('checked', false);
        }
        $('#selectJenisKantongDarah').val(data.jenis_kantong_darah_kode);
        $('#selectAlasanDitolak').val(data.alasan_ditolak_labu);
        $('#inputKeteranganDiganti').val(data.keterangan_diganti);

        if (data.barcode_kantong_darah) {

            // bukan apeheresis
            if (data.tgl_terima_darah) {
                disableForm('frmAftap', '#inputBarcodeKantongDarah, #inputBarcodeKantongDarah');
                $('#btnSimpan').prop('disabled', true);
                $('#btnCetakBarcodeKantongDarah').prop('disabled', false);
                $('#btnUbah').prop('disabled', false);
            } else {
                // data penerimaan dummy (kasus apheresis)
                enableForm('frmAftap');
                // enable btnSimpan
                $('#selectVolumeLabuDarah').prop('disabled', true);
                $('#cbApheresis').prop('disabled', true);
                $('#inputNoKantongDarah').focus();

                $('#btnSimpan').prop('disabled', false);
                $('#btnCetakBarcodeKantongDarah').prop('disabled', true);

            }

        } else {

            enableForm('frmAftap', '#inputVolumeApheresis');
            // enable btnSimpan
            $('#btnSimpan').prop('disabled', false);
            $('#btnCetakBarcodeKantongDarah').prop('disabled', true);

            $('#inputNoKantongDarah').focus();

        }
        
        // set required / not required
        onChangeStatusLabuDarah();						

        $('#btnBatal').prop('disabled', false);
    }

    function ajaxCekSkriningApheresis(barcodeKantongDarah, callback) {
        $.ajax({
            url: '<?php echo site_url('uptd/trans_ubah_nokantong/cekSkriningApheresis'); ?>',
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

            $('#inputKeteranganDiganti').prop('enable', true);
            $('#inputKeteranganDiganti').prop('required', false);
            $('#inputKeteranganDiganti').val('');
        } else {
            $('#selectAlasanDitolak').prop('disabled', false);
            $('#selectAlasanDitolak').prop('required', true);

            $('#inputKeteranganDiganti').prop('enable', false);
            $('#inputKeteranganDiganti').prop('required', true);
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
        } else {
            $('#inputVolumeApheresis').prop('disabled', true);
            $('#inputVolumeApheresis').val('');

            $('#selectVolumeLabuDarah').prop('disabled', false);
            $('#selectVolumeLabuDarah').focus();
        }
    }

    function setDataToFrmAftap(data) {
        $('#inputBarcodeKantongDarah').val(data.barcodeKantongDarah);

    }

    $(document).on('click', '#btnCetakBarcodeKantongDarah', function () {
        $.ajax({
            url: '<?php echo site_url('uptd/trans_ubah_nokantong/cetakLabelKecilLabuDarahTsc'); ?>',
            type: 'post',
            dataType: 'json',
            data: {
                barcodeKantongDarah: $('#inputBarcodeKantongDarah').val()
            },
            beforeSend: function () {
                showLoadingNotification("Sedang memuat data. Mohon tunggu..");
            },
            success: function (response) {
                if (response.status) {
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
    });

}); // end of document ready
</script>
<script type="text/css" src="<?php echo base_url() ?>assets/css/global/global-function.css"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>