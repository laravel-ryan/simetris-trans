<h4>Manajemen Master Ruang Instalasi</h4>
<?php
/*
Initial created by: Rati Dian
Email             : rati.dian@gmail.com
Created on        : 1/19/2021 9:53 AM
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
<div class="btn-group">
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('517','A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('517','E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('517','D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" name="" method="post" id="formRuangInstalasi" action="<?php echo site_url('master/mst_ruang_instalasi/save'); ?>">
    <div class="row-fluid">
        <div class="span12">
            <div class="control-group">
                <div class="controls">
                    <input type="hidden" id="aksi" name="aksi" disabled>
                    <input type="hidden" id="inputKode" name="kode" placeholder="" disabled />
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputKodeRuang">Kode Ruang Instalasi</label>
                <div class="controls">
                    <input type="text" id="inputKodeRuang" name="koderuang" placeholder="" disabled />
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputInstalasiGizi">Instalasi Gizi</label>
                <div class="controls">
                    <select name="instalasigizi" id="inputInstalasiGizi" disabled required>
                        <?php
                        echo '<option value="">...</option>';
                        foreach ($ins_gizi->result() as $row) {
                            if($row->SIGIZI_ISAKTIF == '1') {
                                echo '<option value="' . $row->SIGIZI_KODE . '">' . $row->SIGIZI_NAMA . '</option>';
                            } else {
                                echo '<option value="' . $row->SIGIZI_KODE . '" disabled="disabled">' . $row->SIGIZI_NAMA . '</option>';
                            }

                        }
                        ?>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputKelompokRuang">Kelompok Ruang</label>
                <div class="controls">
                    <select name="kelompokruang" id="inputKelompokRuang" disabled >
                        <?php
                        echo '<option value="">...</option>';
                        foreach ($kel_ruang->result() as $row) {
                            if($row->MKELRU_ISAKTIF == '1') {
                                echo '<option value="' . $row->MKELRU_KODE . '">' . $row->MKELRU_NAMA . '</option>';
                            } else {
                                echo '<option value="' . $row->MKELRU_KODE . '" disabled="disabled">' . $row->MKELRU_NAMA . '</option>';
                            }

                        }
                        ?>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="isAktif">Aktif?</label>
                <div class="controls">
                    <input type="checkbox" id="inputIsAktif" name="isAktif" onChange="setCheckValue(this)">
                </div>
            </div>
        </div>
    </div>
    <div class="row-fluid">
        <div class="offset2">
            <div class="control-group">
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
        <thead>
        <tr>
            <th>Kode</th>
            <th>Instalasi Gizi</th>
            <th>Kelompok Ruang</th>
            <th>Status Aktif</th>
        </tr>
        </thead>
        <tbody>
        <?php
        if (!empty($ruang_instalasi)) {
            foreach ($ruang_instalasi->result() as $row) {
                if ($row->MRUSI_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->MRUSI_KODE . '" class="value">';
                echo '<td>' . $row->MRUSI_KODE . '</td>';
                echo '<td>' . $row->MKELRU_NAMA . '</td>';
                echo '<td>' . $row->SIGIZI_NAMA . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
        }
        ?>
        </tbody>
    </table>
</div>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="loading-notif" class="label label-important">Menyimpan</span>
    </div>
</div>

<script type="text/javascript">

    $(document).ready(function() {
        enableForm('formRuangInstalasi');
        $("#btn-submit").prop('disabled', false);
        $("#btn-reset").prop('disabled', false);
        $("#btn-batal").prop('disabled', false);
        $('#aksi').val('create');

        $('table#list-data').dataTable().fnDestroy();
        $('table#list-data').dataTable({
            "aLengthMenu": [[5, 10, 25, 50, 100], [5, 10, 25, 50, 100]],
            "sDom": "<'row-fluid'<'span6'l><'span6'f>r>t<'row-fluid'<'span6'i><'span6'p>>",
            "sPaginationType": "full_numbers",
            "iDisplayLength": 10,
            "sWrapper": "dataTables_wrapper form-inline",
            "columns.orderable": false
        });

        $('#inputKelompokRuang').select2({
            width: $('#inputKodeRuang').width() + 13
        });

        $('#inputInstalasiGizi').select2({
            width: $('#inputKodeRuang').width() + 13
        });

        $(document).on("click", "button#btn-tambah", function() {
            window.location.href=window.location.href.replace('#','');
            // remove disabled properties
            enableForm('formRuangInstalasi');
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);

            // set aksi
            $('#aksi').val('create');
            showDropdownBarangGenerik();
        });

        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputKode').val()==='') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('formRuangInstalasi');
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);

                // set aksi
                $('#aksi').val('update');
            }
        });

        $(document).on("click", "button#btn-hapus", function() {
            if($('#inputKode').val()==='') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#inputKode").val();
                confirm = confirm('anda yakin ingin menghapus data ini?');
                if(confirm === true) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id: kode},
                        url: "<?php echo site_url('master/mst_ruang_instalasi/delete'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/mst_ruang_instalasi'); ?>";
                        }
                    });
                }
            }
        });


        $(document).on('click', 'tr.value', function() {
            var id = $(this).attr('id');
            disableForm('formRuangInstalasi');

            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);
            // set aksi
            $('#aksi').val('');

            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_ruang_instalasi/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function(str) {
                    console.log(id);
                    console.log(str);
                    $('#inputKode').val(id);
                    $('#inputKodeRuang').val(str['kode']);
                    if(str['isAktif'] === '1'){
                        $('#inputIsAktif').prop('checked',true);
                    }else{
                        $('#inputIsAktif').prop('checked',false);
                    }
                    $('#inputKelompokRuang').select2('val',str['kelompokruang']);
                    $('#inputInstalasiGizi').select2('val',str['instalasigizi']);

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
                    url: "<?php echo site_url('master/mst_ruang_instalasi/search') ?>",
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
            window.location.href = "<?php echo site_url('master/mst_ruang_instalasi'); ?>";
        });
    });

    $(document).on("click", "button#btn-reset", function() {
        clearForm('formRuangInstalasi');
    });

    $(document).on("click", "button#btn-batal", function() {
        clearForm('formRuangInstalasi');
        disableForm('formRuangInstalasi');
        $("#btn-submit").prop('disabled', true);
        $("#btn-reset").prop('disabled', true);
        $("#btn-batal").prop('disabled', true);
        // reset aksi
        $('#aksi').val('');
    });

</script>

<script type="text/javascript">

    function alertInactive(select){
        if(select.options[select.selectedIndex].text.includes('Inactive')) {

            $("#btn-submit").prop('disabled', false);
        }
    }


    function showDropdownKelompokRuang(){
        $.ajax({
            url : "<?php echo site_url('master/mst_ruang_instalasi/getShowDropdownKelompokRuang');?>",
            method : "POST",
            async : true,
            dataType : 'json',
            success: function(data){
                var html = '';
                var i;
                $('select[name="kelompokruang"]').empty();
                for(i=0; i<data.length; i++){
                    html += '<option value='+data[i].MKELRU_KODE+'>'+data[i].MKELRU_NAMA+'</option>';
                }
                $('#inputKelompokRuang').html(html);
            }
        });
        return false;
    }


    function showDropdownInstalasiGizi(){
        $.ajax({
            url : "<?php echo site_url('master/mst_ruang_instalasi/getShowDropdownInstalasiGizi');?>",
            method : "POST",
            async : true,
            dataType : 'json',
            success: function(data){
                var html = '';
                var i;
                $('select[name="instalasigizi"]').empty();
                for(i=0; i<data.length; i++){
                    html += '<option value='+data[i].SIGIZI_KODE+'>'+data[i].SIGIZI_NAMA+'</option>';
                }
                $('#inputInstalasiGizi').html(html);
            }
        });
        return false;
    }


    function disableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        var textareas = group.getElementsByTagName("textarea");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = true;
        }
        for (var j = 0; j < selects.length; j++) {
            selects[j].disabled = true;
        }
        for (var k = 0; k < textareas.length; k++) {
            textareas[k].disabled = true;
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
        for (var j = 0; j < selects.length; j++) {
            selects[j].disabled = false;
        }
        for (var k = 0; k < textareas.length; k++) {
            textareas[k].disabled = false;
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

        $('#inputKelompokRuang').select2('val', '');
        $('#inputInstalasiGizi').select2('val', '');
    }

    function setCheckValue(obj){
        if(obj.checked){
            obj.value = '1';
        }else{
            obj.value = '0';
        }
    }

    window.onload = disableForm('formRuangInstalasi');
</script>

<script type="text/javascript">

    function nonaktif(){
        disableForm('formRuangInstalasi');
        $("#btn-submit").prop('disabled', true);
        $("#btn-reset").prop('disabled', true);
        $("#btn-batal").prop('disabled', true);
        clearForm('formRuangInstalasi');
    }

</script>

<script type="text/javascript">

    $("#inputInstalasiGizi").on('change',function(){
        if($(this).find('option:selected').text().includes("nonaktif")) {
            alert("Ruang ini nonaktif")
            $("#btn-submit").attr('disabled',true)
        }
        else {
            if($('#btn-submit').is(':disabled')) {
                $('#btn-submit').attr('disabled', true)
            } else {
                $("#btn-submit").attr('disabled',false)
            }
        }
    }).trigger("change");

    $("#inputKelompokRuang").on('change',function(){
        if($(this).find('option:selected').text().includes("Inactive")) {
            alert("Barang ini nonaktif")
            $("#btn-submit").attr('disabled',true)
        }
        else {
            if($('#btn-submit').is(':disabled')) {
                $('#btn-submit').attr('disabled', true)
            } else {
                $("#btn-submit").attr('disabled',false)
            }
        }
    }).trigger("change");


    $(document).on("keydown", "input,select,textarea", function(event) {
        if(event.keyCode === 13){
            var formInput = $('#formRuangInstalasi').find('input,select,textarea');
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
</script>
