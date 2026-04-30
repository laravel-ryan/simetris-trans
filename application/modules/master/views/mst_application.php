<?php

/**
 * View for Master Application
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 28-01-2021  Deffi            Initial
 */

$success = $this->session->flashdata('success');
$error = $this->session->flashdata('error');
if (!empty($success)) {
    ?>
    <div class="alert alert-success">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo $success; ?>
    </div>
    <?php
} if (!empty($error)) {
    ?>
    <div class="alert alert-error">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo $error; ?>
    </div>
    <?php
}
?>
<!--judul [s]-->
<div class="row-fluid">
    <div class="span8">
        <div class="btn-group">
            <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('518', 'A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
            <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('518', 'E'); ?> ><i class="icon-edit"></i> Ubah</button>
            <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('518', 'D'); ?> ><i class="icon-trash"></i> Hapus</button>
        </div>
    </div>
    <div class="span4"><span class="blinker right">MASTER APLIKASI</span></div>
</div>

<form class="well form-horizontal" method="post" id="formAplikasi" action="<?php echo site_url('master/mst_application/save'); ?>">
    <input type="hidden" name="inputIdAplikasi" id="inputIdAplikasi" value="" />
    <div class="row-fluid">
        <div class="span6">
            <div class="control-group">
                <!-- <label class="control-label" for="inputKode">Kode</label> -->
                <div class="controls">
                    <input type="hidden" id="aksi" name="aksi" disabled>
                    <!-- <input type="text" id="inputKode" name="kode" placeholder="" disabled required><i class="icon-asterisk"></i> -->
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputNamaAplikasi">Nama Aplikasi</label>
                <div class="controls">
                    <input type="text" id="inputNamaAplikasi" name="namaAplikasi" placeholder="" disabled />
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputKeterangan">Keterangan</label>
                <div class="controls">
                    <input type="text" id="inputKeterangan" name="keterangan" placeholder="" disabled />
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputKodeWarna">Kode Warna</label>
                <div class="controls">
                    <input type="text" id="inputKodeWarna" name="kodeWarna" disabled />
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputNamaFolder">Nama Folder</label>
                <div class="controls">
                    <input type="text" id="inputNamaFolder" name="namaFolder" disabled />
                </div>
            </div>
        </div>
        <div class="span6">
            <div class="control-group">
                <label class="control-label" for="inputUrutan">Urutan</label>
                <div class="controls">
                    <input type="text" id="inputUrutan" name="urutan" disabled />
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputServer">Server</label>
                <div class="controls">
                    <input type="text" id="inputServer" name="server" disabled />
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputJenisAplikasi">Jenis Aplikasi</label>
                <div class="controls">
                    <select id="inputJenisAplikasi" name="jenisAplikasi" class="form-control">
                        <option value='1'>Simetris</option>
                        <option value='2'>Simetris Online</option>
                        <option value='3'>Simetris Android</option>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="isAktif">Aktif?</label>
                <div class="controls">
                    <input type="checkbox" id="inputIsAktif" name="isAktif" onChange="setCheckValue(this)"/>
                </div>
            </div>
        </div>
    </div>
    <div class="row-fluid">
        <div class="offset5">
            <button type="submit" class="btn btn-success" id="btn-submit" disabled><i class="icon-ok"></i> Simpan</button>
            <button type="button" class="btn" id="btn-reset" disabled><i class="icon-refresh"></i> Reset</button>
            <button type="button" class="btn btn-danger" id="btn-batal" disabled><i class="icon-remove"></i> Batal</button>
        </div>
    </div>
</form>

<div class="bs-docs-example">
    <table id="tableApp" class="table table-bordered table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>Nomor</th>
                <th>Nama Aplikasi</th>
                <th>Keterangan</th>
                <th>Kode Warna</th>
                <th>Nama Folder</th>
                <th>Urutan</th>
                <th>Server</th>
                <th>Jenis Aplikasi</th>
                <th>Aktif?</th>
            </tr>
        </thead>
        <tbody>
            <?php echo $aplikasi; ?>
        </tbody>
    </table>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        // for pagination & search
        $('#tableApp').dataTable({
            "sDom": "<'row-fluid'<'span6'l><'span6'f>r>t<'row-fluid'<'span6'i><'span6'p>>",
            "sPaginationType": "full_numbers"
        });
        
        $(document).on("click", "button#btn-tambah", function() {
            // remove disabled properties
            enableForm('formAplikasi');
            clearForm('formAplikasi');
            $("#inputJenisAplikasi").val('');

            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);

            // set aksi
            $('#aksi').val('create');
        });

        $(document).on("click", "button#btn-ubah", function() {
            if ($('#inputIdAplikasi').val() == '') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('formAplikasi');
                var idAplikasi = $("#inputIdAplikasi").val();

                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);

                // set aksi
                $('#aksi').val('update');
            }
        });

        $(document).on("click", "button#btn-hapus", function() {
            if ($('#inputIdAplikasi').val() == '') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                var idAplikasi = $("#inputIdAplikasi").val();
                confirm = confirm('anda yakin ingin menghapus data ini?');
                if (confirm == true) {
                    $.ajax
                            ({
                                type: 'post',
                                data: {id: idAplikasi},
                                url: "<?php echo site_url('master/mst_application/del'); ?>",
                                success: function()
                                {
                                    window.location.href = "<?php echo site_url('master/mst_application'); ?>";
                                }
                            });
                }
            }
        });

        $(document).on("click", "button#btn-reset", function() {
            clearForm('formAplikasi');
        });

        $(document).on("click", "button#btn-batal", function() {
            clearForm('formAplikasi');
            disableForm('formAplikasi');
            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);
            // reset aksi
            $('#aksi').val('');
        });

        $(document).on('click', 'tr.value', function() {
            var id = $(this).attr('id');
            $('#inputIdAplikasi').val(id);
            disableForm('formAplikasi');
            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);
            // set aksi
            $('#aksi').val('');

            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_application/get_form_values'); ?>",
                data: {id: id},
                dataType: 'json',
                success: function(str) {                    

                    if (str['isAktif'] === '1') {
                        $('#inputIsAktif').prop('checked', true);
                    } else {
                        $('#inputIsAktif').prop('checked', false);
                    }

                    $('#inputNamaAplikasi').val(str['namaAplikasi']);
                    $('#inputKeterangan').val(str['keterangan']);
                    $('#inputKodeWarna').val(str['kodeWarna']);
                    $('#inputNamaFolder').val(str['namaFolder']);
                    $('#inputUrutan').val(str['urutan']);
                    $('#inputServer').val(str['server']);
                    $('#inputJenisAplikasi').val(str['jenisAplikasi']);
                }
            });
        });

        $(document).on("keydown", "input,select,textarea", function(event) {
            if (event.keyCode == 13) {
                var formInput = $('#formAplikasi').find('input,select,textarea');
                var idx = formInput.index(this);
                if (idx > -1 && (idx + 1 < formInput.length)) {
                    var nextInput = formInput[idx + 1];
                    while ((nextInput.disabled || nextInput.type == "hidden") && (idx + 1 < formInput.length)) {
                        idx++;
                        nextInput = formInput[idx + 1];
                    }
                    nextInput.focus();
                }
                return false;
            }
        });

    });
</script>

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
    }

    function clearForm(id) {
        var group = document.getElementById(id);
        for (var i = 0; i < group.elements.length; i++) {
            if ('submit' != group.elements[i].type && 'reset' != group.elements[i].type && 'radio' != group.elements[i].type) {
                group.elements[i].checked = false;
                group.elements[i].value = '';
                group.elements[i].selectedIndex = 0;
            }
        }
    }

    function setCheckValue(obj) {
        if (obj.checked) {
            obj.value = '1';
        } else {
            obj.value = '0';
        }
    }

    window.onload = disableForm('formAplikasi');
</script>
