<div class="row-fluid">
    <div class="span8">
        <div class="btn-group">
            <button class="btn btn-primary" type="button" id="btn-tambah"><i class="icon-plus"></i> Tambah</button>
            <button class="btn btn-warning" type="button" id="btn-ubah"><i class="icon-edit"></i> Ubah</button>
            <button class="btn btn-danger" type="button" id="btn-hapus"><i class="icon-trash"></i> Hapus</button>
        </div>
    </div>
    <div class="span4"><span class="blinker right">MAPPING TRANSAKSI EMR</span></div>
</div>

<form class="well form-horizontal" id="formUtama" enctype="multipart/form-data">
    <div class="row-fluid">
        <div class="span6">
            <div class="control-group">
                <label class="control-label" for="inputKode">Kode</label>
                <div class="controls">
                    <input type="hidden" id="aksi" name="aksi" disabled>
                    <input type="text" id="inputKode" name="inputKode" placeholder="">
                    <i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="jenispelayanan">Jenis Pelayanan</label>
                <div class="controls">
                    <select name="jenispelayanan[]" id="jenispelayanan" style="width: 217px" multiple="">
                        <?php foreach ($jenis_pelayanan as $v) {
                            echo "<option value=\"" . $v['id'] . "\">" . $v['text'] . "</option>";
                        } ?>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="unitinstalasi">Master Unit Instalasi</label>
                <div class="controls">
                    <select name="unitinstalasi[]" id="unitinstalasi" style="width: 217px" multiple="">
                        <?php foreach ($unit_instalasi as $v) {
                            echo "<option value=\"" . $v['id'] . "\">" . $v['text'] . "</option>";
                        } ?>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="transaksiemr">Transaksi Emr</label>
                <div class="controls">
                    <input name="transaksiemr" id="transaksiemr" style="width: 217px">
                    <i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="kategoriemr">Kategori Emr</label>
                <div class="controls">
                    <input name="kategoriemr" id="kategoriemr" style="width: 217px">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputIsAktif">Aktif?</label>
                <div class="controls">
                    <input type="checkbox" id="inputIsAktif" name="isAktif" onChange="setCheckValue(this)">
                </div>
            </div>
        </div>
        <div class="span6">
            <div class="control-group">
                <label class="control-label" for="jenis">Jenis</label>
                <div class="controls">
                    <select name="jenis" id="jenis">
                        <option value="">...</option>
                        <option value="1">Template</option>
                        <option value="2">File</option>
                        <option value="3">File Kemudian Template</option>
                        <option value="4">Template Kemudian File</option>
                    </select>
                    <i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="filename">File Name</label>
                <div class="controls">
                    <input type="text" name="filename" id="filename">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="filenameview">File Name View</label>
                <div class="controls">
                    <input type="text" name="filenameview" id="filenameview">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="divisipelayanan">Divisi Pelayanan</label>
                <div class="controls">
                    <input name="divisipelayanan" id="divisipelayanan" style="width: 217px">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="mastermodul">Master Modul</label>
                <div class="controls">
                    <input name="mastermodul" id="mastermodul" style="width: 217px">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="mastersmf">Master SMF</label>
                <div class="controls">
                    <input name="mastersmf" id="mastersmf" style="width: 217px">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputIsRequired">Required?</label>
                <div class="controls">
                    <input type="checkbox" id="inputIsRequired" name="isRequired" onChange="setCheckValue(this)">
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
                <th>Jenis Pelayanan</th>
                <th>Unit Instalasi</th>
                <th>Transaksi Emr</th>
                <th>Kategori Emr</th>
                <th>Jenis</th>
                <th>File Name</th>
                <th>File Name View</th>
                <th>Divisi Pelayanan</th>
                <th>Master Modul</th>
                <th>Master SMF</th>
                <th>Required?</th>
                <th>Aktif?</th>
            </tr>
        </thead>
        <tbody>
        </tbody>

        <tfoot>
            <tr>
                <th>Kode</th>
                <th>Jenis Pelayanan</th>
                <th>Unit Instalasi</th>
                <th>Transaksi Emr</th>
                <th>Kategori Emr</th>
                <th>Jenis</th>
                <th>File Name</th>
                <th>File Name View</th>
                <th>Divisi Pelayanan</th>
                <th>Master Modul</th>
                <th>Master SMF</th>
                <th>Required?</th>
                <th>Aktif?</th>
            </tr>
        </tfoot>
    </table>
</div>

<!-- init -->
<script type="text/javascript">
    var id_form = "formUtama";
    var inputselect = ['jenispelayanan', 'unitinstalasi', 'transaksiemr', 'kategoriemr', 'mastermodul', 'divisipelayanan', 'mastersmf'];
    var table;

    $(document).ready(function() {
        $("#jenispelayanan").select2();
        $("#unitinstalasi").select2();

        $("#transaksiemr").select2({
            placeholder: "Ketik Transaksi Emr",
            ajax: {
                url: "<?php echo site_url('master/map_transaksi_emr/get_list_ref_transaksi_emr') ?>",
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

        $("#kategoriemr").select2({
            placeholder: "Ketik Kategori Emr",
            allowClear: true,
            ajax: {
                url: "<?php echo site_url('master/map_transaksi_emr/get_list_master_kategori_emr') ?>",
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

        $("#divisipelayanan").select2({
            placeholder: "Ketik Divisi Pelayanan",
            allowClear: true,
            ajax: {
                url: "<?php echo site_url('master/map_transaksi_emr/get_list_divisi_pelayanan') ?>",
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

        $("#mastermodul").select2({
            placeholder: "Ketik Master Modul",
            allowClear: true,
            ajax: {
                url: "<?php echo site_url('master/map_transaksi_emr/get_list_master_modul') ?>",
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

        $("#mastersmf").select2({
            placeholder: "Ketik Master SMF",
            allowClear: true,
            ajax: {
                url: "<?php echo site_url('master/map_transaksi_emr/get_list_master_smf') ?>",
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

        table = $('#table').DataTable({
            "processing": true,
            "ajax": {
                "url": "<?php echo site_url('master/map_transaksi_emr/ajax_list') ?>",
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
            url: "<?= site_url('master/map_transaksi_emr/save') ?>",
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
                url: '<?= site_url('master/map_transaksi_emr/generatekode') ?>',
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
                        url: "<?php echo site_url('master/map_transaksi_emr/del'); ?>",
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
            var id = table.row(this).data();
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/map_transaksi_emr/get_form_values'); ?>",
                data: {
                    id: id[13]
                },
                dataType: 'json',
                success: function(res) {
                    var str = res.data
                    $('#inputKode').val(str['kode']);
                    $('#jenis').val(str['jenis']);
                    $('#filename').val(str['filename']);

                    $("#transaksiemr").select2("data", {
                        id: str['transaksiemr'],
                        text: str['tekstransaksiemr']
                    });

                    $("#kategoriemr").select2("data", {
                        id: str['kategoriemr'],
                        text: str['tekskategoriemr']
                    });
                    
                    $("#divisipelayanan").select2("data", {
                        id: str['divisipelayanan'],
                        text: str['teksdivisipelayanan']
                    });

                    $("#mastermodul").select2("data", {
                        id: str['mastermodul'],
                        text: str['teksmastermodul']
                    });

                    $("#mastersmf").select2("data", {
                        id: str['mastersmf'],
                        text: str['teksmastersmf']
                    });

                    $('#filenameview').val(str['filenameview']);

                    if (str['jenispelayanan'][0] == "") {
                        $('#jenispelayanan').select2('val', []);
                    } else {
                        $('#jenispelayanan').select2('val', str['jenispelayanan']);
                    }

                    if (str['unitinstalasi'][0] == "") {
                        $('#unitinstalasi').select2('val', []);
                    } else {
                        $('#unitinstalasi').select2('val', str['unitinstalasi']);
                    }

                    $("#inputKunjungan").select2("data", {
                        id: str['kodeKunjungan'],
                        text: str['namaKunjungan']
                    });

                    $("#inputPegawai").select2("data", {
                        id: str['kodePegawai'],
                        text: str['namaPegawai']
                    });

                    if (str['isRequired'] == 1) {
                        $('#inputIsRequired').prop('checked', true);
                        $('#inputIsRequired').val(1);
                    } else {
                        $('#inputIsRequired').val(0);
                        $('#inputIsRequired').prop('checked', false);
                    }

                    if (str['isAktif'] == 1) {
                        $('#inputIsAktif').prop('checked', true);
                        $('#inputIsAktif').val(1);
                    } else {
                        $('#inputIsAktif').val(0);
                        $('#inputIsAktif').prop('checked', false);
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

    function setCheckValue(obj) {
        if (obj.checked) {
            obj.value = '1';
        } else {
            obj.value = '0';
        }
    }
</script>