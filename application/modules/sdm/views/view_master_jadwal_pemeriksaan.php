<link href="<?php echo base_url('assets/css/bootstrap-multiselect.css') ?>" rel="stylesheet">
<style type="text/css">
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box; /* Menambahkan box-sizing untuk menghindari masalah padding */
    }
    body {
        font-family: Arial, sans-serif; /* Menambahkan font default */
    }
    .divTitleSection {
        background-color: #4A4A4A;
        color: #FFFFFF;
        padding: 10px;
        margin-bottom: 15px;
        text-align: left;
    }
    .titleSection {
        margin: 0;
        font-size: 16px;
    }
    #monitoring {
        padding: 15px;
        background-color: #f5f5f5;
        border-radius: 8px;
        box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
    }
    .table {
        margin-top: 15px;
        border-collapse: collapse; /* Menghilangkan garis antara sel */
    }
    .table th, .table td {
        border: none; /* Menghilangkan border */
        padding: 8px; /* Menambahkan padding untuk sel */
    }
    .input-group-addon {
        background-color: #7CB342;
        color: #fff;
        border: none;
    }
    .container {
        padding-left: 0;
        padding-right: 0;
        width: 95%;
        margin: auto;
        position: relative;
        max-width: 100%;
        overflow-x: hidden;
    }
    .table {
        table-layout: fixed;
        width: 100%;
    }
    .row {
        margin-left: 0;
        margin-right: 0;
    }
    .input-group {
        flex-wrap: nowrap;
    }
    textarea, input, select {
        max-width: 100%;
    }
    .panel-loading {
        background: transparent url('<?php echo base_url('assets/img/spinner-box.gif') ?>') center center no-repeat;
    }
    .panel-loading > * {
        opacity: 0.2;
    }
    .buttonSetting:focus {
        outline: 0 !important;
    }
    .popover-title {
        background-color: #ef5c0e;
        color: #ffffff;
        text-align: center;
    }
    .popover-content {
        background-color: #ffffff;
        color: #000000;
    }
    button.multiselect {
        height: 32px;
    }
    .transaksi {
        margin-top: 15px; /* Atur sesuai kebutuhan */
    }
    .transaksi button {
        margin-top: 20px; /* Atur jarak sesuai preferensi */
    }
    .btns {
        width: 120px;
        height: 40px;
        margin: 5px;
        display: inline-block;
        text-align: center;
    }
</style>

<div class="row full-width">
    <div class="col-xs-12 subheader">
        <h3 class="panel-title"><span class="blinker"><?php echo $title ?></span></h3>
    </div>
</div>

<div id="mdlTambahMst" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #7CB342; color: #FFFFFF;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Tambah Master Pemeriksaan <strong><span class="settingMasterTitleMdl"></span></strong></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <form class="form-horizontal" id="formMasterPemeriksaan">
                            <input type="hidden" name="idMaster" id="idMaster">
                            <div class="form-group">
                                <label for="standart" class="control-label col-sm-2">Nama Pemeriksaan</label>
                                <div class="col-sm-4">
                                    <input type="text" name="namaPemeriksaan" id="namaPemeriksaan" class="form-control input-sm" />
                                </div>
                                <label for="target" class="control-label col-sm-2">Jenis Pemeriksaan</label>
                                <div class="col-sm-4">
                                    <label class="radio-inline">
                                        <input type="radio" name="jenisPemeriksaan" id="jenisPemeriksaan_1" value="1" checked> Rutin
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="jenisPemeriksaan" id="jenisPemeriksaan_2" value="2"> Insidental
                                    </label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="keterangan" class="control-label col-sm-2">Keterangan</label>
                                <div class="col-sm-10">
                                    <textarea style="height:111px;" class="form-control input-sm" id="keterangan" name="keterangan"></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-12">
                        <table id="tblMstPemeriksaan" class="table table-responsive" style="width: 100%; cursor: pointer;"></table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btnSimpanSetMst">Simpan</button>
            </div>
        </div>
    </div>
</div>

<div id="mdlTambahDetaiTransaksi" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #7CB342; color: #FFFFFF;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Tambah Master Pemeriksaan <strong><span class="settingMasterTitleMdl"></span></strong></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <form class="form-horizontal" id="formDetailTransaksi">
                            <input type="hidden" name="id_set_mst" id="id_set_mst">
                            <div class="form-group">
                                <label for="standart" class="control-label col-sm-2">Nama Unit</label>
                                <div class="col-sm-4">
                                    <?php
                                    showDropdownSatkerByUserPrivilege('name="satkerCariDataRiwayatUsulan" id="selectSatkerCariDataRiwayatUsulan" class="form-control input-sm" placeholder="-- Pilih Satker --" onchange="getPegawaiByUnit(this)" ');
                                    ?>
                                </div>
                                <label for="standart" class="control-label col-sm-2">Nama Pegawai</label>
                                <div class="col-sm-4">
                                    <select class="form-control input-sm" id="selectPegawai" name="pegawai"></select>
                                    <span id="selectPegawaiSpinner" class="small-spinner" style="display: none;"></span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="tanggal_mulai_unit" class="col-sm-2 control-label">Tanggal Awal</label>
                                <div class="col-sm-4">
                                    <div class="input-group input-group-sm date datetimepickerDMY">
                                        <input class="form-control inputmaskDMY" type="text" name="tanggal_mulai_unit" id="tanggal_mulai_unit" />
                                        <span class="input-group-addon">
                                            <i class="glyphicon glyphicon-calendar"></i>
                                        </span>
                                    </div>
                                </div>
                                <label for="tanggal_selesai_unit" class="col-sm-2 control-label">Tanggal Akhir</label>
                                <div class="col-sm-4">
                                    <div class="input-group input-group-sm date datetimepickerDMY">
                                        <input class="form-control inputmaskDMY" type="text" name="tanggal_selesai_unit" id="tanggal_selesai_unit" />
                                        <span class="input-group-addon">
                                            <i class="glyphicon glyphicon-calendar"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">BATAL</button>
                <button type="button" class="btn btn-primary" id="btnSimpanDetailTransaksi">SIMPAN</button>
            </div>
        </div>
    </div>
</div>

<div class="btn-group">
    <button data-toggle="modal" id="btnTambahMst" class="btn btn-success">
        <i class="fa fa-plus-circle"></i> Tambah Master
    </button>
</div>
<div id="monitoring" class="row-fluid well">
    <div class="divTitleSection">
        <h4 class="titleSection text-center"><strong>TRANSAKSI JADWAL PEMERIKSAAN K3</strong></h4>
    </div>
    <div class="row">
        <div class="col-md-12">
            <form class="form" id="formTambahTransaksi">
                <input type="hidden" name="idTransaksi" id="idTransaksi">
                <div class="form-group">
                    <label for="namaPemeriksaanTransaksi" class="control-label col-sm-2">Nama Pemeriksaan</label>
                    <div class="col-sm-4">
                        <select class="form-control input-sm" id="namaPemeriksaanTransaksi" name="namaPemeriksaanTransaksi"></select>
                        <span id="selectNamaPemeriksaanTransaksiSpinner" class="small-spinner" style="display: none;"></span>
                    </div>
                    <label for="pegawai" class="col-sm-2 control-label">Pegawai Penanggung Jawab</label>
                    <div class="col-sm-4">
                        <?php showDropdownPegawai('name="pegawaiPenanggungJawab" id="selectpegawaiPenanggungJawab" class="form-control input-sm" placeholder="-- Pilih Pegawai --"'); ?>
                    </div>
                </div>
                <div class="form-group">
                    <label for="tanggal_mulai" class="col-sm-2 control-label">Tanggal Awal</label>
                    <div class="col-sm-4">
                        <div class="input-group input-group-sm date datetimepickerDMY">
                            <input class="form-control inputmaskDMY" type="text" name="tanggal_mulai" id="tanggal_mulai" />
                            <span class="input-group-addon">
                                <i class="glyphicon glyphicon-calendar"></i>
                            </span>
                        </div>
                    </div>
                    <label for="tanggal_selesai" class="col-sm-2 control-label">Tanggal Akhir</label>
                    <div class="col-sm-4">
                        <div class="input-group input-group-sm date datetimepickerDMY">
                            <input class="form-control inputmaskDMY" type="text" name="tanggal_selesai" id="tanggal_selesai" />
                            <span class="input-group-addon">
                                <i class="glyphicon glyphicon-calendar"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="status" class="col-sm-2 control-label">Jenis Sasaran</label>
                    <div class="col-sm-4">
                        <div class="radio">
                            <label>
                                <input type="radio" name="jenis_sasaran" id="jenis_sasaran_1" value="1"> Semua Pegawai
                            </label>
                        </div>
                        <div class="radio">
                            <label>
                                <input type="radio" name="jenis_sasaran" id="jenis_sasaran_2" value="2"> Pegawai By Name
                            </label>
                        </div>
                        <div class="radio">
                            <label>
                                <input type="radio" name="jenis_sasaran" id="jenis_sasaran_3" value="3"> PPDS
                            </label>
                        </div>
                    </div>
                    <label for="catatan" class="col-sm-2 control-label">Catatan</label>
                    <div class="col-sm-4">
                        <textarea style="height:111px;" class="form-control input-sm" id="catatan" name="catatan"></textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label for="statusPegawai" class="col-sm-2 control-label">Status Pegawai</label>
                    <div class="col-sm-4">
                        <?php
                        dropdownStatusPegawai('name="ref_status_pegawai[]" id="selectref_status_pegawai" class="form-control input-sm" placeholder="-- Pilih Satker --" multiple');
                        ?>
                    </div>
                </div>
                <div class="form-group transaksi">
                    <div class="col-sm-12 text-center">
                        <button id="btnTambahTransPemeriksaan" class="btn btn-xs btn-primary">Tambah</button>
                        <button id="btnUbahTransPemeriksaan" class="btn btn-xs btn-warning">Ubah</button>
                        <button id="btnSimpanTransPemeriksaan" class="btn btn-xs btn-success">Simpan</button>
                        <button id="btnBatalTransPemeriksaan" class="btn btn-xs btn-danger">Batal</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="col-sm-12">
            <table id="tblTransPemeriksaan" class="table table-responsive" style="width: 100%; cursor: pointer;"></table>
        </div>
    </div>
</div>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<script type="text/javascript">
    var $selectPegawai = $('#selectPegawai');
    var $namaPemeriksaanTransaksi = $('#namaPemeriksaanTransaksi');
    tmpSelectedPegawai = tmpSelectedPemeriksaan = null;
    var $selectpegawaiPenanggungJawab = $('#selectpegawaiPenanggungJawab');
    $(document).ready(function () {
        $('#selectpegawaiPenanggungJawab').select2();
        // $('#namaPemeriksaanTransaksi').select2();
        initMultiSelectStatusPegawai();
        initDate();
        initform();
        initTableTransPemeriksaan();

        $(document).on('click', '.editMst', function () {
            $('idMaster').val('');
            var $this = $(this), $currentTr = $this.closest('tr'), trId = $currentTr.prop('id'), data = $tableInstanceSetMst.row($currentTr).data();
            $('#idMaster').val(data.idMaster);
            $('#namaPemeriksaan').val(data.namaPemeriksaan);
            $('#keterangan').val(data.keterangan);

            if (data.jenisPemeriksaan == 1) {
                $('#jenisPemeriksaan_1').prop('checked', true);
                $('#jenisPemeriksaan_2').prop('checked', false);
            } else if (data.jenisPemeriksaan == 2) {
                $('#jenisPemeriksaan_1').prop('checked', false);
                $('#jenisPemeriksaan_2').prop('checked', true);
            }
        });

        $(document).on('click', '.btnEditTransaksi', function () {
            $('idTransaksi').val('');
            var $this = $(this), $currentTr = $this.closest('tr'), trId = $currentTr.prop('id'), data = $tableInstanceTransaksi.row($currentTr).data();
            console.log(data);
            // $('#idTransaksi').val(data.idTransaksi);
            // $('#namaPemeriksaan').val(data.namaPemeriksaan);
            // $('#keterangan').val(data.keterangan);

            // if (data.jenisPemeriksaan == 1) {
            //     $('#jenisPemeriksaan_1').prop('checked', true);
            //     $('#jenisPemeriksaan_2').prop('checked', false);
            // } else if (data.jenisPemeriksaan == 2) {
            //     $('#jenisPemeriksaan_1').prop('checked', false);
            //     $('#jenisPemeriksaan_2').prop('checked', true);
            // }
        });

        $('#btnTambahTransPemeriksaan').on('click', function (e) {
            e.preventDefault();
            initBtnTambah();
        });

        $('#btnSimpanTransPemeriksaan').on('click', function (e) {
            e.preventDefault();
            simpan(function (response) {
                if (response.status) {
                    $tableInstanceTransaksi.clear().rows.add([]).draw();
                    $tableInstanceTransaksi.clear().rows.add(response.data).draw();
                }
                initform();
                bootbox.alert('berasil simpan transaksi jadwal pemerikasan');
            });
        });

        $('#btnBatalTransPemeriksaan').on('click', function (e) {
            e.preventDefault();
            initform();
        });

        $(document).on('click', '#btnTambahMst', function (e) {
            e.preventDefault();
            clearForm('#formMasterPemeriksaan');
            $('#mdlTambahMst').modal('show');
        });

        $(document).on('click', '.btnTambahDetailTransaksi', function (e) {
            e.preventDefault();


            $('idTransaksi').val('');
            var $this = $(this), $currentTr = $this.closest('tr'), trId = $currentTr.prop('id'), data = $tableInstanceTransaksi.row($currentTr).data();
            $('#idTransaksi').val(data.idTransaksi);
            $('#namaPemeriksaan').val(data.namaPemeriksaan);
            $('#keterangan').val(data.keterangan);

            if (data.jenisPemeriksaan == 1) {
                $('#jenisPemeriksaan_1').prop('checked', true);
                $('#jenisPemeriksaan_2').prop('checked', false);
            } else if (data.jenisPemeriksaan == 2) {
                $('#jenisPemeriksaan_1').prop('checked', false);
                $('#jenisPemeriksaan_2').prop('checked', true);
            }


            clearForm('#formDetailTransaksi');
            $('#mdlTambahDetaiTransaksi').modal('show');
        });

        $(document).on('click', '#btnTambahTransaksi', function (e) {
            e.preventDefault();
            clearForm('#formTambahTransaksi');
            $('#mdlTambahTransaksi').modal('show');
        });

        $('#mdlTambahMst').on('shown.bs.modal', function () {
            if ($.fn.DataTable.isDataTable('#tblMstPemeriksaan')) {
                $('#tblMstPemeriksaan').DataTable().clear().destroy();
            }
            initTableMst();
            $tableInstanceSetMst.columns.adjust();
        });

        $(document).on('click', '#btnSimpanSetMst', function (e) {
            e.preventDefault();
            var form = $('form#formMasterPemeriksaan')[0];
            var data = new FormData(form);

            var jenisPemeriksaan = $('#jenisPemeriksaan_1').prop('checked');
            if (jenisPemeriksaan) {
                jenisPemeriksaan = 1;
            } else {
                jenisPemeriksaan = 2;
            }
            data.set("jenisPemeriksaan", jenisPemeriksaan);

            $.ajax({
                url: '<?php echo site_url('sdm/mst_jadwal_pemeriksaan/simpanMstPemeriksaan'); ?>',
                type: 'post',
                dataType: 'json',
                enctype: 'multipart/form-data',
                processData: false,
                contentType: false,
                cache: false,
                data: data,
                beforeSend: function () {
                    $('#main-window-container').addClass('panel-loading');
                },
                success: function (response) {
                    bootbox.alert('Berhasil');
                    $('#idMaster').val('');
                    $('#namaPemeriksaan').val('');
                    $('#keterangan').val('');
                    $('#jenisPemeriksaan_1').prop('checked');
                    $tableInstanceSetMst.clear().rows.add(response.data).draw();
                },
                error: function (jqXHR) {
                    bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
                },
                complete: function (jqXHR) {
                    $('#main-window-container').removeClass('panel-loading');
                }
            });
        });

        $(document).on('click', '.hapusSetMst', function (e) {
            e.preventDefault();
            var datasetikt = $tableInstanceSetMst.row($(this).parents('tr')).data();
            bootbox.confirm("Yakin akan melanjutkan hapus?", function (confirm) {
                if (confirm) {
                    $.ajax({
                        url: '<?php echo site_url('sdm/mst_jadwal_pemeriksaan/hapusSetMstIkt'); ?>',
                        type: 'post',
                        dataType: 'json',
                        data: {
                            id_set_ikt_rs: datasetikt.ID_SET,
                            idTransJadwalPemeriksaan: $("#idTransJadwalPemeriksaan").val()
                        },
                        beforeSend: function () {
                            $('#main-window-container').addClass('panel-loading');
                        },
                        success: function (response) {
                            if (response.status) {
                                $tableInstanceSetMst.clear().rows.add(response.data).draw();
                            }
                            bootbox.alert(response.msg);
                        },
                        error: function (jqXHR) {
                            bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
                        },
                        complete: function (jqXHR) {
                            $('#main-window-container').removeClass('panel-loading');
                        }
                    });
                }
            });
        });

        $('#standart_lain_ambil_data').select2({
            ajax: {
                url: "<?php echo site_url('sdm/mst_jadwal_pemeriksaan/s2_standart_lain_ambil_data'); ?>",
                dataType: 'json'
            }
        });
    });

    function initMultiSelectStatusPegawai() {
        $selectref_status_pegawai = $('#selectref_status_pegawai');
        $('#selectref_status_pegawai').multiselect({
            includeSelectAllOption: true,
            enableFiltering: true,
            enableHTML: true,
            includeResetOption: true,
            includeResetDivider: true,
            enableCaseInsensitiveFiltering: true,
            maxHeight: 200,
            buttonClass: 'btn',
            buttonWidth: '100%',
            buttonText: function (options, select) {
                if (options.length === 0) {
                    return '-- Silakan pilih --';
                } else {
                    var labels = [];
                    options.each(function () {
                        if ($(this).attr('label') !== undefined) {
                            labels.push($(this).attr('label').trim());
                        } else {
                            labels.push($(this).text().trim());
                        }
                    });
                    return labels.join(', ') + '';
                }
            },
            templates: {
                filter: '<li class="multiselect-item filter"><div class="input-group"><span class="input-group-addon"><i class="fa fa-lg fa-search"></i></span><input class="form-control multiselect-search" type="text"></div></li>',
                filterClearBtn: '<span class="input-group-btn"><button class="btn btn-default multiselect-clear-filter" type="button"><i class="fa fa-lg fa-times-circle"></i></button></span>',
                resetButton: '<li class="multiselect-reset text-center"><div class="input-group"><a class="btn btn-danger" style="width: 100%;"></a></div></li>'
            },
            onChange: function (element, checked) {},
            onInitialized: function (select, container) {
                $('#satkerSpinner').hide();
            }
        });
    }

    function initBtnTambah() {
        initform();
        getNamaPemeriksaan();
        enableForm('#formTambahTransaksi');
        $('#selectref_status_pegawai').val('');
        $('#selectref_status_pegawai').multiselect('refresh');
        $('#selectref_status_pegawai').multiselect('disable');
        $('#selectref_status_pegawai').multiselect('enable');
        $('#btnTambahTransPemeriksaan').prop('disabled', true);
        $('#btnSimpanTransPemeriksaan').prop('disabled', false);
        $('#btnBatalTransPemeriksaan').prop('disabled', false);
    }

    var initTableTransPemeriksaan = function () {
        $tableInstanceTransaksi = $('#tblTransPemeriksaan').DataTable({
            scrollY: "500px",
            scrollX: true,
            bSort: false,
            paging: false,
            searching: false,
            info: false,
            ajax: {
                url: '<?php echo site_url('sdm/mst_jadwal_pemeriksaan/loadTransPemeriksaan'); ?>',
                type: 'post',
                dataType: 'json',
                error: function (jqXHR, textStatus, errorThrown) {}
            },
            createdRow: function (row, data, dataIndex) {
            },
            columns: [
                {data: "nama_pemeriksaan", title: "NAMA PEMERIKSAAN"},
                {data: "jenis_pemeriksaan", title: "JENIS PEMERIKSAAN"},
                {data: "tanggal_mulai", title: "TAHUN AWAL BERLAKU"},
                {data: "tanggal_selesai", title: "TAHUN AKHIR BERLAKU"},
                {data: "sasaran", title: "SASARAN"},
                {data: "pegawai_pj", title: "PEGAWAI PENANGGUNG JAWAB"},
                {data: "catatan", title: "CATATAN"},
                {data: "status_pegawai", title: "STATUS PEGAWAI"},
                {data: "nama_unit", title: "UNIT INSTALASI"},
                {data: "nama_pegawai", title: "PEGAWAI"},
                {data: "id_pemeriksaan", name: "ID_PEMERIKSAAN", visible: false},
                {data: "kode_pemeriksaan", name: "KODE_PEMERIKSAAN", visible: false},
                {data: "sasaran_kode", name: "SASARAN_KODE", visible: false},
                {data: "status_pegawai", name: "STATUS_PEGAWAI", visible: false},
                {
                    data: null,
                    title: "AKSI",
                    render: function (data, type, row) {
                        disabled='disabled';
                        if(data.sasaran_kode=='2'){
                            disabled='';
                        }
                            var buttonAksi = '<button class="btns btn-success btnTambahDetailTransaksi" '+disabled+'><i class="fa fa-lg fa-pencil"></i>Tindak<br>Lanjut</button>';
                        buttonAksi += '<button class="btns btn-warning btnEditTransaksi"><i class="fa fa-lg fa-pencil"></i>Edit</button>';
                        return buttonAksi;
                    },
                }
            ],
            rowCallback: function (row, data) {
                $(row).attr('id', data.ID);
            }
        });
    }

    var initTableMst = function () {
        $tableInstanceSetMst = $('#tblMstPemeriksaan').DataTable({
            scrollY: "200px",
            scrollX: true,
            bSort: false,
            paging: false,
            searching: false,
            info: false,
            responsive: true,
            ajax: {
                url: '<?php echo site_url('sdm/mst_jadwal_pemeriksaan/loadMstPemeriksaan'); ?>',
                type: 'post',
                dataType: 'json',
                error: function (jqXHR, textStatus, errorThrown) {}
            },
            columns: [
                {data: "namaPemeriksaan", title: "NAMA PEMERIKSAAN"},
                {data: "jenisPemeriksaanNama", title: "JENIS PEMERIKSAAN"},
                {data: "keterangan", title: "KETERANGAN"},
                {data: "idMaster", name: "idMaster", visible: false},
                {data: "jenisPemeriksaan", name: "jenisPemeriksaan", visible: false},
                {
                    data: null,
                    title: "Edit",
                    render: function (data, type, row) {
                        buttonAksi = '<button class="btn btn-warning editMst" id="editMst"><i class="fa fa-lg fa-pencil"></i>Edit</button>';
                        return buttonAksi;
                    },
                },
            ],
            rowCallback: function (row, data) {
                $(row).attr('id', data.idMaster);
            }
        });
    }

    function simpan(callback) {
        var form = $('#formTambahTransaksi')[0];
        var data = new FormData(form);

        $.ajax({
            url: '<?php echo site_url('sdm/mst_jadwal_pemeriksaan/simpanTransPemeriksaan'); ?>',
            type: 'post',
            dataType: 'json',
            data: data,
            enctype: 'multipart/form-data',
            processData: false,
            contentType: false,
            async: false,
            beforeSend: function () {
                $('#main-window-container').addClass('panel-loading');
            },
            success: callback,
            error: function (jqXHR) {
                bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
            },
            complete: function (jqXHR) {
                $('#main-window-container').removeClass('panel-loading');
            }
        });
    }

    function getPegawaiByUnit(el) {
        var idUnit = el.value;
        if (typeof idUnit != 'undefined' && idUnit) {
            $.ajax({
                url: "<?php echo site_url('sdm/trans_status_shift_absensi/getPegawaiByUnit'); ?>",
                type: "post",
                dataType: "json",
                data: {
                    idUnit: idUnit,
                },
                success: function (response) {
                    $selectPegawai.empty();
                    $selectPegawai.html(optionsPegawai(response.dataPegawai));
                    $selectPegawai.val(tmpSelectedPegawai);
                },
                error: function (jqXHR) {
                    console.log("status: " + jqXHR.statusText);
                },
                beforeSend: function () {
                    $("#selectPegawaiSpinner").show();
                },
                complete: function () {
                    $("#selectPegawaiSpinner").hide();
                },
            });
        }
    }

    function getNamaPemeriksaan() {
        $.ajax({
            url: "<?php echo site_url('sdm/mst_jadwal_pemeriksaan/getNamaPemeriksaan'); ?>",
            type: "post",
            dataType: "json",
            data: {},
            success: function (response) {
                $namaPemeriksaanTransaksi.empty();
                $namaPemeriksaanTransaksi.html(optionPemeriksaan(response.dataPemeriksaan));
                $namaPemeriksaanTransaksi.val(tmpSelectedPemeriksaan);
            },
            error: function (jqXHR) {
                console.log("status: " + jqXHR.statusText);
            },
            beforeSend: function () {
                $("#selectNamaPemeriksaanTransaksiSpinner").show();
            },
            complete: function () {
                $("#selectNamaPemeriksaanTransaksiSpinner").hide();
            },
        });
    }

    function optionsPegawai(optionsData) {
        html = '';
        $.each(optionsData, function (i, v) {
            html += '<option value="' + v.pegawaiKode + '">' + v.pegawaiText + '</option>';
        });
        return html;
    }

    function optionPemeriksaan(optionsData) {
        console.log(optionsData);
        html = '';
        $.each(optionsData, function (i, v) {
            html += '<option value="' + v.transaksiKode + '">' + v.transaksiText + '</option>';
        });
        console.log(html);
        return html;
    }

    function initDate() {
        $('.datetimepickerDMY').datetimepicker({
            format: 'DD-MM-YYYY',
            language: 'en-EN',
            keepOpen: false,
            pickTime: false,
            endDate: new Date()
        });

        $('.datetimepickerMY').datetimepicker({
            format: 'MM-YYYY',
            language: 'en-EN',
            keepOpen: false,
            pickTime: false,
            viewMode: "months",
            minViewMode: "months",
            endDate: new Date()
        });

        $('.datetimepickerY').datetimepicker({
            format: 'YYYY',
            language: 'en-EN',
            keepOpen: false,
            pickTime: false,
            viewMode: "years",
            minViewMode: "years",
            endDate: new Date()
        });

        $('.inputmaskDMY').inputmask({mask: 'd-m-y'});
        $('.inputmaskMY').inputmask({mask: 'm-y'});
        $('.inputmaskY').inputmask({mask: 'y'});
        $('.inputmaskHM').inputmask("hh:mm", {
            placeholder: "__:__",
            insertMode: false,
            showMaskOnHover: true,
            hourFormat: "24"
        });
    }

    function initform() {
        disableForm('#formTambahTransaksi');
        $('#selectref_status_pegawai').val('');
        $('#selectref_status_pegawai').multiselect('refresh');
        $('#selectref_status_pegawai').multiselect('disable');
        $('#btnTambahTransPemeriksaan').prop('disabled', false);
        $('#btnUbahTransPemeriksaan').prop('disabled', true);
        $('#btnSimpanTransPemeriksaan').prop('disabled', true);
        $('#btnBatalTransPemeriksaan').prop('disabled', true);
    }

    function enableForm(container, notSelector) {
        $(container).find('input, select, textarea').not(notSelector).each(function (i, val) {
            $(this).prop('disabled', false);
        });
    }

    function disableForm(container, exclude = '') {
        if (exclude != '') {
            $(container).find('input, select, textarea').not(exclude).each(function (i, val) {
                $(this).prop('disabled', true);
            });
        } else {
            $(container).find('input, select, textarea').each(function (i, val) {
                $(this).prop('disabled', true);
            });
    }
    }

    function clearForm(container, notSelector = '') {
        if (notSelector == '') {
            $(container).find('input, select, textarea').each(function (i, val) {
                $this = $(this);
                if ($this.prop('tagName').toLowerCase() == 'select') {
                    $this.val($(this).find('option').eq(0).val());
                } else if ($this.prop('tagName').toLowerCase() == 'input' || $this.prop('tagName').toLowerCase() == 'textarea') {
                    $this.val('');
                }
            });
        } else {
            $(container).find('input, select, textarea').not(notSelector).each(function (i, val) {
                $this = $(this);
                if ($this.prop('tagName').toLowerCase() == 'select') {
                    $this.val($(this).find('option').eq(0).val());
                } else if ($this.prop('tagName').toLowerCase() == 'input' || $this.prop('tagName').toLowerCase() == 'textarea') {
                    $this.val('');
                }
            });
    }
    }

</script>