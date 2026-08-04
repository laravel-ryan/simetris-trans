<?php

/**
*Initial created by: Rati Dian
*Created on        : 1/28/2021 9:37 AM
**/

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

<style>
    #inputLabel {
        width: 120px;
    }

    #controlLabel {
        margin-left: 160px;
    }

    #iconRequired {
        padding-left: 0;
        font-size: 10px;
    }

    th { font-size: 11px; }
    td { font-size: 10px; }
</style>

<h3>MANAJEMEN MASTER MODUL</h3>
<div class="btn-group">
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo check_priviledge('517','A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo check_priviledge('517','E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo check_priviledge('517','D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>
<hr>
<form class="well form-horizontal" method="post" id="formModul" action="<?php echo site_url('master/mst_modul/save'); ?>">
    <div class="row-fluid">
        <div class="span4">
            <div class="control-group">
                <label class="control-label" for="inputID" id="inputLabel">Modul ID</label>
                <div class="controls" id="controlLabel">
                    <input type="hidden" id="aksi" name="aksi" disabled>
                    <input type="text" id="inputID" name="id" placeholder="" disabled>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputNama" id="inputLabel">Nama</label>
                <div class="controls" id="controlLabel">
                    <input type="text" id="inputNama" name="nama" placeholder="" disabled />
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputMmlabel" id="inputLabel">Label</label>
                <div class="controls" id="controlLabel">
                    <input type="text" id="inputMmlabel" name="mmlabel" placeholder="" disabled />
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputKeterangan" id="inputLabel">Keterangan</label>
                <div class="controls" id="controlLabel">
                    <textarea type="text" id="inputKeterangan" name="keterangan" disabled></textarea>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputUrutan" id="inputLabel">Urutan</label>
                <div class="controls" id="controlLabel">
                    <input type="number" id="inputUrutan" name="urutan" placeholder="" disabled />
                </div>
            </div>
        </div>
        <div class="span8">
            <div class="control-group">
                <label class="control-label" for="inputParent" id="inputLabel">Parent</label>
                <div class="controls" id="controlLabel">
                    <select name="parent" id="inputParent" disabled style="width: 350px;">
                        <?php
                            echo '<option value="" selected>...</option>';
                            foreach ($parent as $row) {
                                $nama = str_replace("*", "&nbsp;", $row->mm_nama);
                                if($row->mm_isaktif == '1') {
                                    echo '<option value="' . $row->mm_modulid . '">' . $nama . '</option>';
                                } else {
                                    echo '<option value="' . $row->mm_modulid . '" disabled="disabled">' . $nama . '</option>';
                                }

                        }
                        ?>
                    </select>
                    <button type="button" id="parentClear" name="parentclear" class="btn btn-group-md" disabled>&times;</button>
                </div>

            </div>
            <div class="control-group">
                <label class="control-label" for="inputMaid" id="inputLabel">Aplikasi</label>
                <div class="controls" id="controlLabel">
                    <select name="maid" id="inputMaid" disabled style="width: 350px;">
                        <?php
                            echo '<option value="" selected>...</option>';
                            foreach ($ma as $row) {
                                if($row->ma_isaktif == '1') {
                                    echo '<option value="' . $row->ma_id . '">' . $row->ma_nama . '</option>';
                                } else {
                                    echo '<option value="' . $row->ma_id . '" disabled="disabled">' . $row->ma_nama . '</option>';
                                }

                            }
                        ?>
                    </select>
                        <button type="button" id="maidClear" name="maidclear" class="btn btn-group-md" disabled>&times;</button>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputJenisAplikasi" id="inputLabel">Jenis Aplikasi</label>
                <div class="controls" id="controlLabel">
                    <select name="jenisaplikasi" id="inputJenisAplikasi">
                        <option value="1">Simetris</option>
                        <option value="2">Simetris Online</option>
                        <option value="3">Simetris Android</option>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputMmaction" id="inputLabel">Action</label>
                <div class="controls" id="controlLabel">
                    <textarea type="text" id="inputMmaction" name="mmaction" placeholder="" disabled></textarea>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="isAktif" id="inputLabel">Aktif?</label>
                <div class="controls" id="controlLabel" style="padding-top: 5px;">
                    <input type="checkbox" id="inputIsAktif" name="isaktif" onChange="setCheckValue(this)">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputAllowOnline" id="inputLabel">Allow Online</label>
                <div class="controls" id="controlLabel">
                    <select name="allowOnline" id="inputAllowOnline">
                        <option value="0">Tidak</option>
                        <option value="1">Ya</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="row-fluid">
        <div class="control-group">
            <div class="offset4">
                <div class="controls">
                    <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
                    <button type="button" class="btn" id="btn-reset" disabled>Reset</button>
                    <button type="button" class="btn btn-danger" id="btn-batal" disabled>Batal</button>
                </div>
            </div>
        </div>
    </div>
</form>

<div class="bs-docs-example">
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
    </table>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        // for pagination
        var table = $('table#list-data').DataTable({
            responsive: true,
            rowId: 'mm_modulid',
            data: <?php echo $modul ?>,
            order: [[ 1, "asc" ]],
            columns: [
                {name: 'mm_modulid', data: 'mm_modulid', title: 'Modul ID', visible: true},
                {name: 'mm_nama', data: 'mm_nama', title: 'Nama ', visible: true},
                {name: 'mm_label', data: 'mm_label', title: 'Label', visible: true},
                {name: 'mm_keterangan', data: 'mm_keterangan', title: 'Keterangan', visible: true},
                {name: 'mm_parent', data: 'mm_parent', title: 'Parent ', visible: true},
                {name: 'mm_ma_id', data: 'mm_ma_id', title: 'Nama Aplikasi', visible: true},
                {name: 'mm_jenis_aplikasi', data: 'mm_jenis_aplikasi', title: 'Jenis Aplikasi', visible: true},
                {name: 'mm_action', data: 'mm_action', title: 'Action', visible: true},
                {name: 'mm_urutan', data: 'mm_urutan', title: 'Urutan', visible: true},
                {name: 'mm_isallow_online', data: 'mm_isallow_online', title: 'Allow Online', visible: true},
                {name: 'mm_isaktif', data: 'mm_isaktif', title: 'Aktif', className: 'dt-center',
                    render: function (data, type, full, meta) {
                        var html = '';
                        if (data === '1') {
                            html += '<span class="label label-success">Aktif</span>';
                        } else {
                            html += '<span class="label label-important">Nonaktif</span>';
                        }
                        return html;
                    }
                }
            ],
            columnDefs: [{ orderable: true, targets: [1, 2] }]
        });

        $('#inputParent').select2({
            width: '400px',
            escapeMarkup: function (m) { return m; }
        });

        $('#inputMaid').select2({
            width: '400px'
        });

        $(document).on("click", "button#btn-tambah", function() {
            // remove disabled properties
            enableForm('formModul');
            clearForm('formModul');
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            $("#parentClear").prop('disabled', false);
            $("#maidClear").prop('disabled', false);
            $('#inputID').prop('disabled', true);

            // set aksi
            $('#aksi').val('create');
        });

        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputID').val()==='') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('formModul');
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);
                $("#parentClear").prop('disabled', false);
                $("#maidClear").prop('disabled', false);
                $('#inputID').prop('readonly', true);

                // set aksi
                $('#aksi').val('update');
            }
        });

        $(document).on("click", "button#btn-hapus", function() {
            if($('#inputID').val()==='') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#inputID").val();
                var linkFile = $("#logoHidden").val();
                confirm = confirm('anda yakin ingin menghapus data ini?');
                if(confirm === true) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id: kode, linkFile},
                        url: "<?php echo site_url('master/mst_modul/delete'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/mst_modul'); ?>";
                        }
                    });
                }
            }
        });

        $(document).on("click", "button#btn-reset", function() {
            clearForm('formModul');
        });

        $(document).on("click", "button#btn-batal", function() {
            clearForm('formModul');
            disableForm('formModul');
            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);
            // reset aksi
            $('#aksi').val('');
        });

        $(document).on('click', '#parentClear', function () {
            $('#inputParent').select2('val', '');
        });

        $(document).on('click', '#maidClear', function () {
            $('#inputMaid').select2('val', '');
        });

        table.on('click', 'tr', function() {
            var id = $(this).attr('id');
            disableForm('formModul');
            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);
            // set aksi
            $('#aksi').val('');

            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_modul/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputID').val(id);
                    if(str['isaktif'] === '1'){
                        $('#inputIsAktif').prop('checked',true);
                    }else{
                        $('#inputIsAktif').prop('checked',false);
                    }
                    $('#inputNama').val(str['nama']);
                    $('#inputMmlabel').val(str['mmlabel']);
                    $('#inputKeterangan').val(str['keterangan']);
                    $('#inputParent').select2('val', str['parent']);
                    $('#inputMaid').select2('val', str['maid']);
                    $('#inputMmaction').val(str['mmaction']);
                    $('#inputJenisAplikasi').val(str['jenisaplikasi']);
                    $('#inputUrutan').val(str['urutan']);
                    $('#inputAllowOnline').val(str['allow_online']);
                }
            });
        });

        $(document).on('click', '#search', function () {
            var key = $('#kataKunci').val();
            if(!key.length) {
                alert('Kata kunci pencarian harap diisi..');
                return false
            } else {
                $.ajax({
                    url: "<?php echo site_url('master/mst_modul/search') ?>",
                    type: 'post',
                    data: {key : key},
                    success: function(html) {
                        $(".value").empty();
                        $("#list-data").append(html);
                    }
                });
            }
        });

        $(document).on('click', '#refresh', function() {
            window.location.href = "<?php echo site_url('master/mst_modul'); ?>";
        });

        $(document).on("keydown", "input,select,textarea", function(event) {
            if(event.keyCode === 13){
                var formInput = $('#formModul').find('input,select,textarea');
                var idx = formInput.index(this);
                if(idx > -1 && (idx+1 < formInput.length)){
                    var nextInput = formInput[idx+1];
                    while((nextInput.disabled || nextInput.type === "hidden") && (idx+1 < formInput.length)){
                        idx++;
                        nextInput = formInput[idx+1];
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
        for (var i = 0; i < group.elements.length; i++){
            if ('submit' !== group.elements[i].type && 'reset' !== group.elements[i].type && 'radio' !== group.elements[i].type){
                group.elements[i].checked = false;
                group.elements[i].value = '';
                group.elements[i].selectedIndex = 0;
            }
        }


        $('#inputParent').select2('val', '');
        $('#inputMaid').select2('val', '');
    }

    function setCheckValue(obj){
        if(obj.checked){
            obj.value = '1';
        }else{
            obj.value = '0';
        }
    }

    window.onload = disableForm('formModul');
</script>

