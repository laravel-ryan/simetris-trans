<div class="row-fluid">
    <div class="span8">
        <div class="btn-group">
            <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('516', 'A'); ?>><i class="icon-plus"></i> Tambah</button>
            <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('516', 'E'); ?>><i class="icon-edit"></i> Ubah</button>
            <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('516', 'D'); ?>><i class="icon-trash"></i> Hapus</button>
        </div>
    </div>
    <div class="span4"><span class="blinker right">MAPPING PEMERIKSAAN PRODUK</span></div>
</div>

<form class="well form-horizontal" id="formMapPemeriksaanProduk" enctype="multipart/form-data">
    <div class="row-fluid">
        <div class="span6">
            <div class="control-group">
                <label class="control-label" for="inputKode">Kode</label>
                <div class="controls">
                    <input type="hidden" id="aksi" name="aksi" disabled>
                    <input type="text" id="inputKode" name="kode" placeholder="">
                    <i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputNama">Nama Pelayanan Otomatis</label>
                <div class="controls">
                    <input type="text" id="inputNama" name="nama" placeholder="">
                    <i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="kodeJenisPelayanan">Jenis Pelayanan</label>
                <div class="controls">
                    <select name="jenisPelayanan" id="kodeJenisPelayanan">
                        <option value="">...</option>
                        <?php
                        if (!empty($jenis)) {
                            foreach ($jenis->result() as $row) {
                                echo '<option value="' . $row->RJPLY_KODE . '">' . $row->RJPLY_NAMA . '</option>';
                            }
                        }
                        ?>
                    </select>
                    <i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="idPegawai">Nama Pegawai</label>
                <div class="controls">
                    <input id="idPegawai" name="pegawai" style="width: 217px !important">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="kodeJenisKetenagakerjaan">Jenis Ketenagakerjaan</label>
                <div class="controls">
                    <select id="kodeJenisKetenagakerjaan" name="jenisKetenagakerjaan[]" class="" multiple="multiple" style="width:217px !important">
                        <?php
                        foreach ($jenisKetenagakerjaan as $v) {
                            echo "<option value=" . $v->RJKTK_KODE . ">" . $v->RJKTK_NAMA . "</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>
        </div>
        <div class="span6">
            <div class="control-group">
                <label class="control-label" for="kodeProduk">Produk Pelayanan</label>
                <div class="controls">
                    <input name="produk" id="kodeProduk" style="width:217px !important">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="kodeFormasiTindakan">Formasi Tindakan</label>
                <div class="controls">
                    <select name="formasiTindakan" id="kodeFormasiTindakan">
                        <?php
                        echo '<option value="">...</option>';
                        if (!empty($formasiTindakan)) {
                            foreach ($formasiTindakan->result() as $row) {
                                echo '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="kodeJenis">Jenis</label>
                <div class="controls">
                    <select id="kodeJenis" name="jenis[]" class="select2" multiple="multiple" style="width:217px !important">
                        <option value="1">Spesialis</option>
                        <option value="2">Konsulen</option>
                        <option value="3">Non Medis</option>
                        <option value="4">Tenaga Kesehatan Lain</option>
                        <option value="5">Konsultasi Online</option>
                        <option value="6">Triage</option>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="kodeJenisShift">Jenis Shift</label>
                <div class="controls">
                    <select id="kodeJenisShift" name="jenisShift[]" class="select2" multiple="multiple" style="width:217px !important">
                        <option value="1">Pagi</option>
                        <option value="2">Sore</option>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputIsAktif">Aktif?</label>
                <div class="controls">
                    <input type="checkbox" id="inputIsAktif" name="isAktif" onChange="setCheckValue(this)">
                </div>
            </div>
        </div>
    </div>
    <div class="row-fluid">
        <div class="offset5">
            <button type="button" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
            <button type="button" class="btn" id="btn-reset" disabled>Reset</button>
            <button type="button" class="btn btn-danger" id="btn-batal" disabled>Batal</button>
        </div>
    </div>
</form>

<div class="bs-docs-example">
    <table id="table" class="table table-bordered display" style="cursor: pointer;" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Pelayanan</th>
                <th>Jenis Pelayanan</th>
                <th>Kategori Pelayanan</th>
                <th>Produk Pelayanan</th>
                <th>Formasi Tindakan</th>
                <th>Aktif?</th>
            </tr>
        </thead>
        <tbody>
        </tbody>

        <tfoot>
            <tr>
                <th>Kode</th>
                <th>Nama Pelayanan</th>
                <th>Jenis Pelayanan</th>
                <th>Kategori Pelayanan</th>
                <th>Produk Pelayanan</th>
                <th>Formasi Tindakan</th>
                <th>Aktif?</th>
            </tr>
        </tfoot>
    </table>
</div>

<!-- init -->
<script type="text/javascript">
    var id_form = "formMapPemeriksaanProduk";
    var inputselect = ['kodeJenisShift', 'kodeJenis', 'idPegawai', 'kodeJenisKetenagakerjaan', 'kodeProduk'];
    var table;

    $(document).ready(function() {
        $("#idPegawai").select2({
            placeholder: "Ketik Nama Pegawai atau Nomor NIP",
            minimumInputLength: 3,
            ajax: {
                url: "<?php echo site_url('master/map_pemeriksaan_produk/get_list_pegawai') ?>",
                dataType: 'json',
                type: 'POST',
                data: function(term) {
                    return {
                        q: term,
                        status: 'pegawai',
                    };
                },
                results: function(res) {
                    return {
                        results: res.data
                    };
                }
            },
        });
        $("#kodeProduk").select2({
            placeholder: "Ketik Produk",
            minimumInputLength: 3,
            ajax: {
                url: "<?php echo site_url('master/map_pemeriksaan_produk/get_list_produk') ?>",
                dataType: 'json',
                type: 'POST',
                data: function(term) {
                    return {
                        q: term,
                    };
                },
                results: function(res) {
                    return {
                        results: res.data
                    };
                }
            },
        });
        $("#kodeJenisKetenagakerjaan").select2()
        $("#kodeJenis").select2()
        $("#kodeJenisShift").select2()

        table = $('#table').DataTable({
            "processing": true,
            "ajax": {
                "url": "<?php echo site_url('master/map_pemeriksaan_produk/ajax_list') ?>",
                "type": "POST"
            },
        });
        disableForm(id_form);
    })
</script>

<!-- proses save -->
<script type="text/javascript">
    $(document).on("click", "button#btn-submit", function() {

        $(".icon-exclamation-sign").closest('i').remove();

        $("#btn-submit").prop('disabled', true);
        $("#btn-reset").prop('disabled', true);
        $("#btn-batal").prop('disabled', true);
        $.ajax({
            url: "<?= site_url('master/map_pemeriksaan_produk/save') ?>",
            type: "post",
            data: new FormData(document.getElementById(id_form)),
            processData: false,
            contentType: false,
            cache: false,
            dataType: "json",
            success: function(result) {
                toastr.success(result.message)
                clearForm(id_form);
                disableForm(id_form);
                table.ajax.reload(null, false);
            },
            error: function(result, textStatus, errorThrown) {
                if (result.status == 500) {
                    toastr["error"]("Tidak dapat mengirim pesan, coba lagi beberapa saat");
                } else if (typeof result.responseJSON.error == "undefined" || result.responseJSON.error == null) {
                    toastr["error"]("Tidak dapat mengirim pesan, coba lagi beberapa saat")
                } else {
                    if (typeof(result.responseJSON.error) === 'object') {
                        // if (Array.isArray(result.responseJSON.error)) {
                        $.each(result.responseJSON.error, function(key, value) {
                            $("#" + id_form + " [name='" + key + "']").after('<i class="icon-exclamation-sign"></i>');
                            $("#" + id_form + " [name='" + key + "[]']").after('<i class="icon-exclamation-sign"></i>');
                        });
                        toastr["error"]("Mohon lengkapi data");
                    } else {
                        toastr["error"](result.responseJSON.error);
                    }
                }
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);
            }
        });
    })
</script>

<!-- btn handle -->
<script type="text/javascript">
    $(document).ready(function() {
        $(document).on("click", "button#btn-tambah", function() {
            // remove disabled properties
            clearForm(id_form);
            enableForm(id_form);
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            $('#inputKode').prop('readonly', true);
            $.ajax({
                type: 'post',
                url: '<?= site_url('master/map_pemeriksaan_produk/generatekode') ?>',
                success: function(res) {
                    $('#inputKode').val(res.data)
                }
            })

            // set aksi
            $('#aksi').val('create');
        });

        $(document).on("click", "button#btn-ubah", function() {
            if ($('#inputKode').val() == '') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm(id_form);
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);
                $('#inputKode').prop('readonly', true);

                // set aksi
                $('#aksi').val('update');
            }
        });

        $(document).on("click", "button#btn-hapus", function() {
            if ($('#inputKode').val() == '') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#inputKode").val();
                confirm = confirm('anda yakin ingin menghapus data ini?');
                if (confirm == true) {
                    $.ajax({
                        type: 'post',
                        data: {
                            id: kode
                        },
                        url: "<?php echo site_url('master/map_pemeriksaan_produk/del'); ?>",
                        success: function(result) {
                            toastr.success(result.message)
                            clearForm(id_form);
                            disableForm(id_form);
                            table.ajax.reload(null, false);
                        }
                    });
                }
            }
        });

        $(document).on("click", "button#btn-reset", function() {
            clearForm(id_form);
        });

        $(document).on("click", "button#btn-batal", function() {
            clearForm(id_form);
            disableForm(id_form);
            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);

            // reset aksi
            $('#aksi').val('');
        });
    });
</script>

<!-- column handle -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#table tbody').on('click', 'tr', function() {
            var clickedTd = $(event.target).closest('td');
            var index = clickedTd.index() + 1;
            if (index == 6) {
                return;
            }

            $('#jenisKetenagaKerjaan').val(null).trigger('change');
            $('#kegiatanLogbook').val(null).trigger('change');
            var id = table.row(this).data();
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/map_pemeriksaan_produk/get_form_values'); ?>",
                data: {
                    id: id[7]
                },
                dataType: 'json',
                success: function(res) {
                    var str = res.data
                    $('#inputKode').val(str['kode']);
                    $('#inputNama').val(str['nama']);
                    $('#kodeJenisPelayanan').val(str['jenisPelayanan']);
                    $("#idPegawai").select2("data", {
                        id: str['pegawai'],
                        text: str['namaPegawai']
                    });
                    $("#kodeProduk").select2("data", {
                        id: str['produk'],
                        text: str['namaProduk']
                    });
                    $('#kodeJenisKetenagakerjaan').select2('val', str['jenisKetenagakerjaan']);
                    $('#kodeJenis').select2('val', trimArray(str['jenis']));
                    $('#kodeJenisShift').select2('val', str['jenisShift']);
                    $('#kodeFormasiTindakan').val(str['formasiTindakan']);

                    if (str['isAktif'] == 1) {
                        $('#inputIsAktif').prop('checked', true);
                        $('#inputIsAktif').val(1);
                    } else {
                        $('#inputIsAktif').prop('checked', false);
                        $('#inputIsAktif').val(0);
                    }

                    // clearForm('formProduk');
                    disableForm(id_form);
                    $("#btn-submit").prop('disabled', true);
                    $("#btn-reset").prop('disabled', true);
                    $("#btn-batal").prop('disabled', true);
                }
            });
        });
    })
</script>

<!-- additional functions -->
<script type="text/javascript">
    function disableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        var textareas = group.getElementsByTagName("textarea");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = true;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = true;
        }
        for (var i = 0; i < textareas.length; i++) {
            textareas[i].disabled = true;
        }
        inputselect.forEach((v) => {
            $('#' + v).select2('enable', false);
        })
    }

    function enableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        var textareas = group.getElementsByTagName("textarea");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = false;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = false;
        }
        for (var i = 0; i < textareas.length; i++) {
            textareas[i].disabled = false;
        }
        inputselect.forEach((v) => {
            $('#' + v).select2('enable', true);
        })
    }

    function clearForm(id) {
        $("input:radio").prop("checked", false);
        var group = document.getElementById(id);
        for (var i = 0; i < group.elements.length; i++) {
            if ('submit' != group.elements[i].type && 'reset' != group.elements[i].type && 'radio' != group.elements[i].type) {
                group.elements[i].checked = false;
                group.elements[i].value = '';
                group.elements[i].selectedIndex = 0;
            }
        }
        $("#" + id + " .icon-exclamation-sign").closest('i').remove();

        inputselect.forEach((v) => {
            $('#' + v).val('').trigger('change');
            $('#' + v).val([]).trigger('change');
            $("#" + v).select2("val", "");
        })
    }

    function trimArray(arr) {
        return arr.map(function(item) {
            return item.trim();
        });
    }

    function setCheckValue(obj) {
        if (obj.checked) {
            obj.value = '1';
        } else {
            obj.value = '0';
        }
    }
</script>