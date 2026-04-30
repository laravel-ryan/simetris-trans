<style>
    .container {
        width: 95%;
        margin: auto;
        position: relative;
    }

    th { font-size: 11px; }
    td { font-size: 10px; }
</style>

<div  class="row">
    <span class="blinker right"><?php echo $info['title'] ?></span>
</div>
<br>

<div class="row" id="contentTemplate">
    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
        <div class="panel panel-success">
            <div class="panel-heading">
                <h3 class="panel-title"><i class="fa fa-plus"></i>&nbsp;Referensi Transaksi EMR</h3>
                <div style="position: relative">
                    <div id="loadingParent" class="small-spinner" style="position: absolute; top: -17px; z-index: 2; display: none; float: next; left: 12%;"></div>
                </div>
            </div>
            <div class="panel-body">
                <form id="formRefTranEMR" method="POST" class="form form-horizontal">
                    <input type="hidden" name="inputIdReferensi" id="inputIdReferensi" value="" />
                    <div class="row-fluid">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="inputNama" class="col-xs-12 col-sm-5 col-md-4 col-lg-4 control-label" style="text-align: left;">Nama Transaksi</label>
                                <div class="col-xs-12 col-sm-7 col-md-8 col-lg-8">
                                    <input type="text" id="inputNama" name="inputNama" class="form-control" required="" maxlength="100" />
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inputKeterangan" class="col-xs-12 col-sm-4 col-md-4 col-lg-4 control-label" style="text-align: left;">Keterangan</label>
                                <div class="col-xs-12 col-sm-7 col-md-7 col-lg-8">
                                    <textarea id="inputKeterangan" name="inputKeterangan" class="form-control" ></textarea>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inputJenisCakupan" class="col-xs-12 col-sm-4 col-md-4 col-lg-4 control-label" style="text-align: left;">Jenis Cakupan</label>
                                <div class="col-xs-12 col-sm-7 col-md-8 col-lg-8">
                                    <select id="inputJenisCakupan" name="inputJenisCakupan" value="" class="form-control">
                                        <option value="1">Per Registrasi</option>
                                        <option value="2">Per Divisi</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inputUrutan" class="col-sx-12 col-sm-4 col-md-4 col-lg-4 control-label" style="text-align: left;">Urutan</label>
                                <div class="col-xs-12 col-sm-7 col-md-8 col-lg-8">
                                    <input type="number" id="inputUrutan" name="inputUrutan" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="inputParent" class="col-xs-12 col-sm-4 col-md-4 col-lg-4 control-label" style="text-align: left;">Parent</label>
                                <div class="col-xs-12 col-sm-7 col-md-8 col-lg-8">
                                    <select id="inputParent" name="inputParent" class="form-control">
                                        <option value="0" selected>-</option>
                                        <?php
                                        if (!empty($parent)) {
                                            foreach ($parent as $row) {
                                                echo '<option value="' . $row->RTE_KODE . '">' . $row->RTE_NAMA . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inputKategoriSoap" class="col-xs-12 col-sm-4 col-md-4 col-lg-4 control-label" style="text-align: left;">Kategori Soap</label>
                                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6" style="padding-right: 0">
                                    <select id="inputKategoriSoap" name="inputKategoriSoap" class="form-control"  >
                                        <option value="S">(S) Subyektif</option>
                                        <option value="O">(O) Obyektif</option>
                                        <option value="A">(A) Assesment</option>
                                        <option value="P">(P) Planning</option>
                                    </select>
                                </div>
                                <div class="col-xs-12 col-sm-2 col-md-2 col-lg-2" style="padding-left: 0">
                                    <button type="button" id="soapclear" name="soapclear" class="btn btn-group-md">&times;</button>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inputKategoriFile" class="col-xs-12 col-sm-4 col-md-4 col-lg-4 control-label" style="text-align: left;">Kategori File</label>
                                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6" style="padding-right: 0">
                                        <select id="inputKategoriFile" name="inputKategoriFile" class="form-control" >
                                            <option value="1">CAHTLAB</option>
                                            <option value="2">EKG</option>
                                            <option value="3">ECHO</option>
                                            <option value="999">LAINNYA</option>
                                        </select>
                                    </div>
                                <div class="col-xs-12 col-sm-2 col-md-2 col-lg-2" style="padding-left: 0">
                                    <button type="button" id="fileclear" name="fileclear" class="btn btn-group-md">&times;</button>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inputKategoriFile" class="col-xs-12 col-sm-4 col-md-4 col-lg-4 control-label" style="text-align: left;">Tipe</label>
                                <div class="col-xs-12 col-sm-7 col-md-8 col-lg-8">
                                    <select id="inputTipe" name="inputTipe" class="form-control" >
                                        <option value="T">Terminal</option>
                                        <option value="N">Node</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="inputWaktuPemeriksaan" class="col-xs-12 col-sm-6 col-md-6 col-lg-6 control-label" style="text-align: left;">Grup Waktu Pemeriksaan</label>
                                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                                    <select id="inputWaktuPemeriksaan" name="inputWaktuPemeriksaan" class="form-control" >
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inputDefaultTampil" class="col-sx-12 col-sm-6 col-md-6 col-lg-6 control-label" style="text-align: left;">Default Tampil</label>
                                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                                    <input type="checkbox" id="inputDefaultTampil" name="inputDefaultTampil" onChange="setCheckValue(this)" class=""  />
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inputMenampilkanHistori" class="col-sx-12 col-sm-6 col-md-6 col-lg-6 control-label" style="text-align: left;">Menampilkan Histori</label>
                                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                                    <input type="checkbox" id="inputMenampilkanHistori" name="inputMenampilkanHistori" onChange="setCheckValue(this)" class="" />
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inputIsAktif" class="col-sx-12 col-sm-6 col-md-6 col-lg-6 control-label" style="text-align: left;">Status Aktif</label>
                                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                                    <input type="checkbox" id="inputIsAktif" name="inputIsAktif" onChange="setCheckValue(this)" class="" />
                                </div>
                            </div>
                            <div class="col-lg-12 text-center">
                                <div class="form-group">
                                    <button type="button" id="btn-tambah" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i>&nbsp;Tambah</button>
                                    <button type="button" id="btn-ubah" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i> Ubah</button>
                                    <button type="submit" id="btn-simpan" class="btn btn-success btn-sm"><i class="fa fa-floppy-o"></i>&nbsp;Simpan</button>
                                    <button type="button" id="btn-batal" class="btn btn-default btn-sm"><i class="fa fa-refresh"></i> Batal</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row-fluid">
                        <div class="col-lg-12">
                            <table class="table table-bordered dt-responsive" id="tableRefTranEMR" cellspacing="0" width="100%" >
                            </table>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    var TP = function () {
        var $this = this;
        this.dtList;

        /*
         * general
         */
        this.addSeparatorTitik = function (strUang) {
            var uang = '' + strUang;
            if (uang.length > 3) {
                return $this.addSeparatorTitik(uang.substring(0, uang.length - 3)) + '.' + uang.substring(uang.length - 3, uang.length);
            } else {
                return uang;
            }
        };

        this.afterShowModal = function (time, callbackFunction) {
            setTimeout(function () {
                if (callbackFunction && typeof callbackFunction == 'function') {
                    callbackFunction();
                }
            }, time);
        };

        /*
         * end general
         */
        this.initListTemplate = function () {
            $this.dtList = $('#tableRefTranEMR').DataTable({
                responsive: true,
                data: <?php echo $transaksi ?>,
                columnDefs: [
                    { orderable: false, targets: [2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12] }
                ],
                order: [[1, 'asc']],
                columns: [
                    {name: 'RTE_KODE', data: 'RTE_KODE', title: 'NO', visible: true},
                    {name: 'RTE_NAMA', data: 'RTE_NAMA', title: 'Nama Transaksi', visible: true},
                    {name: 'RTE_KETERANGAN', data: 'RTE_KETERANGAN', title: 'Keterangan', visible: true},
                    {name: 'JENIS_CAKUPAN', data: 'JENIS_CAKUPAN', title: 'Jenis Cakupan', visible: true},
                    {name: 'KATEGORI_SOAP', data: 'KATEGORI_SOAP', title: 'Kategori Soap', visible: true},
                    {name: 'PARENT', data: 'PARENT', title: 'Parent', visible: true},
                    {name: 'RTE_GRUP_WAKTU_PEMERIKSAAN', data: 'RTE_GRUP_WAKTU_PEMERIKSAAN', title: 'Grup Waktu Pemeriksaan', visible: true},
                    {name: 'KATEGORI_FILE_HASIL', data: 'KATEGORI_FILE_HASIL', title: 'Kategori File Hasil', visible: true},
                    {name: 'RTE_URUTAN', data: 'RTE_URUTAN', title: 'Urutan Template', visible: true},
                    {name: 'DEFAULT_TAMPIL', data: 'DEFAULT_TAMPIL', title: 'Default Tampil', visible: true},
                    {name: 'TAMPIL_HISTORI', data: 'TAMPIL_HISTORI', title: 'Menampilkan Histori', visible: true},
                    {name: 'TIPE', data: 'TIPE', title: 'Tipe', visible: true},
                    {name: 'RTE_ISAKTIF', data: 'RTE_ISAKTIF', title: 'Aktif', className: 'dt-center',
                        render: function (data, type, full, meta) {
                            var html = '';
                            if (data === '1') {
                                html += 'aktif';
                            } else {
                                html += 'tidak aktif';
                            }
                            return html;
                        }
                    }
                ]
            });
        };
    };

</script>

<script>
    var _tp = new TP();

    function disableFormTemplate() {
        $('#inputNama').prop('disabled', true);
        $('#inputKeterangan').prop('disabled', true);
        $('#inputJenisCakupan').prop('disabled', true);
        $('#inputUrutan').prop('disabled', true);
        $('#inputParent').prop('disabled', true);
        $('#inputKategoriSoap').prop('disabled', true);
        $('#inputKategoriFile').prop('disabled', true);
        $('#inputTipe').prop('disabled', true);
        $('#inputWaktuPemeriksaan').prop('disabled', true);
        $('#inputDefaultTampil').prop('disabled', true);
        $('#inputMenampilkanHistori').prop('disabled', true);
        $('#inputIsAktif').prop('disabled', true);

        $('#btn-tambah').prop('disabled', false);
        $('#btn-ubah').prop('disabled', true);
        $('#btn-simpan').prop('disabled', true);
        $('#btn-batal').prop('disabled', true);
    }

    function enableFormTemplate() {
        $('#inputNama').prop('disabled', false);
        $('#inputKeterangan').prop('disabled', false);
        $('#inputJenisCakupan').prop('disabled', false);
        $('#inputUrutan').prop('disabled', false);
        $('#inputParent').prop('disabled', false);
        $('#inputKategoriSoap').prop('disabled', false);
        $('#inputKategoriFile').prop('disabled', false);
        $('#inputTipe').prop('disabled', false);
        $('#inputWaktuPemeriksaan').prop('disabled', false);
        $('#inputDefaultTampil').prop('disabled', false);
        $('#inputMenampilkanHistori').prop('disabled', false);
        $('#inputIsAktif').prop('disabled', false);

        $('#btn-tambah').prop('disabled', true);
        $('#btn-ubah').prop('disabled', true);
        $('#btn-simpan').prop('disabled', false);
        $('#btn-batal').prop('disabled', false);
    }

    function clearFormTemplate() {
        $('#inputIdReferensi').val('');
        $('#inputNama').val('');
        $('#inputKeterangan').val('');
        $('#inputJenisCakupan').val('');
        $('#inputUrutan').val('');
        $('#inputParent').val('').trigger('change');
        $('#inputKategoriSoap').val('');
        $('#inputKategoriFile').val('');
        $('#inputTipe').val('');
        $('#inputWaktuPemeriksaan').val('');
        $('#inputDefaultTampil').prop('checked', false);
        $('#inputMenampilkanHistori').prop('checked', false);
        $('#inputIsAktif').prop('checked', false);
    }

    function setCheckValue(obj){
        if(obj.checked) {
            obj.value = '1';
        } else {
            obj.value = '0';
        }
    }

    function loadDataReferensiEMRById(params) {
        clearFormTemplate();
        disableFormTemplate();

        $.ajax({
            url: "<?php echo site_url('master/emr/referensi_transaksi/load_referensi_by_id'); ?>",
            type: 'POST',
            dataType: 'json',
            data: {
                params: params
            },
            beforeSend: function (xhr) {
                $("#loading").modal('show');
            }
        }).done(function (res) {
            $("#loading").modal('hide');

            if (res.data) {
                $('#inputIdReferensi').val(res.data[0].RTE_KODE);
                $('#inputNama').val(res.data[0].RTE_NAMA);
                $('#inputKeterangan').val(res.data[0].RTE_KETERANGAN);
                $('#inputJenisCakupan').val(res.data[0].RTE_JENIS_CAKUPAN);
                $('#inputKategoriSoap').val(res.data[0].RTE_KAT_SOAP);
                $('#inputParent').val(res.data[0].RTE_PARENT).trigger('change');
                $('#inputKategoriFile').val(res.data[0].REF_KAT_FILE_HASIL_RKFH_KODE);
                $('#inputTipe').val(res.data[0].RTE_TIPE);
                $('#inputUrutan').val(res.data[0].RTE_URUTAN);
                $('#inputWaktuPemeriksaan').val(res.data[0].RTE_GRUP_WAKTU_PEMERIKSAAN);
                if(res.data[0].RTE_DEFAULT_TAMPIL === '1') {
                    $('#inputDefaultTampil').prop('checked', true);
                } else {
                    $('#inputDefaultTampil').prop('checked', false);
                }
                if(res.data[0].RTE_IS_TAMPIL_HISTORI === '1') {
                    $('#inputMenampilkanHistori').prop('checked', true);
                } else {
                    $('#inputMenampilkanHistori').prop('checked', false);
                }
                if (res.data[0].RTE_ISAKTIF === '1') {
                    $('#inputIsAktif').prop('checked', true);
                } else {
                    $('#inputIsAktif').prop('checked', false);
                }

                $('#btn-tambah').prop('disabled', false);
                $('#btn-simpan').prop('disabled', true);
                $('#btn-ubah').prop('disabled', false);
                $('#btn-batal').prop('disabled', true);
            } else {
                showToast('error', res.msg);
            }
        }).fail(function (jqXHR, textStatus, errorThrown) {
            if (jqXHR.aborted) {
                showToast('error', 'Terjadi error saat request data template');
            }
            $("#loading").modal('hide');
        }).always(function () {
            $("#loading").modal('hide');
        });
    }

    function loadListTemplate () {
        $.ajax({
            url: "<?php echo site_url('master/emr/referensi_transaksi/load_referensi'); ?>",
            type: 'POST',
            dataType: 'json',
            beforeSend: function (xhr) {
                $("#loading").modal('show');
                _tp.dtList.clear().draw();
                _tp.dtList.columns.adjust();
            }
        }).done(function (res) {
            $("#loading").modal('hide');
            if (res.data) {
                _tp.dtList.rows.add(res.data).draw();
            } else {
                showToast('error', res.msg);
            }
        }).fail(function (jqXHR, textStatus, errorThrown) {
            if (jqXHR.aborted) {
                showToast('error', 'Terjadi error saat request list template');
            }
            $("#loading").modal('hide');
        }).always(function () {
            $("#loading").modal('hide');
        });
    }

    $(document).ready(function () {
        _tp.initListTemplate();
        disableFormTemplate();

        $('#inputParent').select2({
            width: $('#inputNama').width() + 15
        });

        $(document).on('click', '#fileclear', function () {
            $('#inputKategoriFile').val('');
        });

        $(document).on('click', '#soapclear', function () {
            $('#inputKategoriSoap').val('');
        });

        $(document).on('click', '#btn-tambah', function () {
            enableFormTemplate();
            clearFormTemplate();

            $('#btn-tambah').prop('disabled', true);
            $('#btn-ubah').prop('disabled', true);
            $('#btn-simpan').prop('disabled', false);
            $('#btn-batal').prop('disabled', false);
        });

        $(document).on('click', '#btn-ubah', function () {
            enableFormTemplate();

            $('#btn-tambah').prop('disabled', true);
            $('#btn-simpan').prop('disabled', false);
            $('#btn-ubah').prop('disabled', true);
            $('#btn-batal').prop('disabled', false);
        });

        $(document).on('click', '#btn-batal', function () {
            disableFormTemplate();
            clearFormTemplate();
        });

        $(document).on('click', '#tableRefTranEMR tbody tr', function () {
            var row = _tp.dtList.row(this).data();
            if (row) {
                $('#tableRefTranEMR tbody tr').removeClass('selected');
                $(this).addClass('selected');
                var params = {
                    idRef: row.RTE_KODE
                };
                loadDataReferensiEMRById(params);
            } else {
                bootbox.alert('Identitas order kosong');
            }
        });

        $('#formRefTranEMR').validate({
            submitHandler: function (form) {
                $.ajax({
                    url: "<?php echo site_url('master/emr/referensi_transaksi/save_referensi_emr'); ?>",
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        temp: $('#formRefTranEMR').serializeObject()
                    },
                    beforeSend: function (xhr) {
                        $("#loading").modal('show');
                    }
                }).done(function (res) {
                    $("#loading").modal('hide');
                    if (res.status === 1) {
                        showToast('success', res.msg);
                        loadListTemplate();
                        disableFormTemplate();
                    } else {
                        showToast('error', res.msg);
                    }
                }).fail(function (jqXHR, textStatus, errorThrown) {
                    if (jqXHR.aborted) {
                        showToast('error', 'Terjadi error saat proses simpan, silahkan ulangi');
                    }
                    $("#loading").modal('hide');
                }).always(function () {
                    $("#loading").modal('hide');
                });
                return false;
            }
        });
    });

</script>
