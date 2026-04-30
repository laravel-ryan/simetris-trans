<h4>Manajemen Master Barang Medis Sitostatika</h4>
<?php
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
    <button class="btn btn-primary" type="button" id="btn-tambah"><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah"><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus"><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" name="" method="post" id="formSitostatika" action="<?php echo site_url('master/mst_barang_medis_sitostatika/save'); ?>">
<div class="row-fluid">
    <div class="span12">
        <div class="control-group">
            <div class="controls">
                <input type="hidden" id="aksi" name="aksi" disabled />
                <input type="hidden" id="inputKode" name="kode" placeholder="" disabled />
            </div>
        </div>
        <div class="control-group">
            <label class="control-label" for="inputBarangMedis">Nama Barang</label>
            <div class="controls">
                <select name="barangmedis" id="inputBarangMedis" disabled required >
                    <?php
                        echo '<option value="">...</option>';
                    foreach ($brg_medis->result() as $row) {
                        if($row->MBMDS_ISAKTIF == '1') {
                            echo '<option value="' . $row->BM_KODE . '">' . $row->BM_NAMA . '</option>';
                        } else {
                            echo '<option value="' . $row->BM_KODE . '" disabled="disabled">' . $row->BM_NAMA . '</option>';
                        }

                    }
                    ?>
                </select>
            </div>
        </div>
        <div class="control-group">
            <label class="control-label" for="inputNama">Nama Sitostatika</label>
            <div class="controls">
                <input type="text" id="inputNama" name="nama" placeholder="" disabled />
            </div>
        </div>
        <div class="control-group">
            <label class="control-label" for="inputKeterangan">Keterangan</label>
            <div class="controls">
                <textarea type="text" id="inputKeterangan" name="keterangan" placeholder="" disabled></textarea>
            </div>
        </div>
         <div class="control-group">
            <label class="control-label" for="inputBarangGenerik">Nama Generik</label>
            <div class="controls">
                <select name="baranggenerik" id="inputBarangGenerik" disabled >
                    <?php
                        echo '<option value="">...</option>';
                    foreach ($brg_gen_medis->result() as $row) {
                        if($row->RGBRGM_ISAKTIF == '1') {
                            echo '<option value="' . $row->BM_GEN_KODE . '">' . $row->BM_GEN_NAMA . '</option>';
                        } else {
                            echo '<option value="' . $row->BM_GEN_KODE . '" disabled="disabled">' . $row->BM_GEN_NAMA . '</option>';
                        }

                    }
                    ?>
                </select>
            </div>
        </div>
        <div class="control-group">
            <label class="control-label" for="isAktif">Aktif?</label>
            <div class="controls">
                <input type="checkbox" id="inputIsAktif" name="isAktif" onChange="setCheckValue(this)" />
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
                <th>Nama Barang Medis</th>
                <th>Nama Sitostatika</th>
                <th>Keterangan</th>
                <th>Nama Generik</th>
                <th>Status Aktif</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($sitostatika)) {
                foreach ($sitostatika->result() as $row) {
                    if ($row->MBMSITO_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
                    echo '<tr id="' . $row->MBMSITO_KODE . '" class="value">';
                    echo '<td>' . $row->NAMA_BARANG_MEDIS . '</td>';
                    echo '<td>' . $row->NAMA_SITOSTATIKA . '</td>';
                    echo '<td>' . $row->MBMSITO_KETERANGAN . '</td>';
                    echo '<td>' . $row->NAMA_GENERIK . '</td>';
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
        enableForm('formSitostatika');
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

        $('#inputBarangGenerik').select2({
            width: $('#inputNama').width() + 13
        });

        $('#inputBarangMedis').select2({
            width: $('#inputNama').width() + 13
        });

        $(document).on("click", "button#btn-tambah", function() {
            window.location.href=window.location.href.replace('#','');
            // remove disabled properties
            enableForm('formSitostatika');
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
                enableForm('formSitostatika');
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
                        url: "<?php echo site_url('master/mst_barang_medis_sitostatika/delete'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/mst_barang_medis_sitostatika'); ?>";
                        }
                    });
                }
            }
        });
        
        
        $(document).on('click', 'tr.value', function() {
            var id = $(this).attr('id');
            disableForm('formSitostatika');

            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);
            // set aksi
            $('#aksi').val('');
            
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_barang_medis_sitostatika/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function(str) {

                    $('#inputKode').val(id);
                    if(str['isAktif'] === '1'){
                        $('#inputIsAktif').prop('checked',true);
                    }else{
                        $('#inputIsAktif').prop('checked',false);
                    }
                    $('#inputNama').val(str['nama']);
                    $('#inputKeterangan').val(str['keterangan']);
                    $('#inputBarangGenerik').select2('val',str['baranggenerik']);
                    $('#inputBarangMedis').select2('val',str['barangmedis']);
                    $('#inputBarangMedis option:selected').prop('disabled', false);
                    $('#inputBarangGenerik option:selected').prop('disabled', false);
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
                    url: "<?php echo site_url('master/mst_barang_medis_sitostatika/search') ?>",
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
            window.location.href = "<?php echo site_url('master/mst_barang_medis_sitostatika'); ?>"; 
        });
    });

    $(document).on("click", "button#btn-reset", function() {
            clearForm('formSitostatika');
        });

    $(document).on("click", "button#btn-batal", function() {
                clearForm('formSitostatika');
                disableForm('formSitostatika');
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


    function showDropdownBarangGenerik(){
        $.ajax({
            url : "<?php echo site_url('master/mst_barang_medis_sitostatika/getShowDropdownBarangGenerik');?>",
            method : "POST",
            async : true,
            dataType : 'json',
            success: function(data){
                var html = '';
                var i;
                $('select[name="baranggenerik"]').empty();
                for(i=0; i<data.length; i++){
                    html += '<option value='+data[i].BM_GEN_CODE+'>'+data[i].BM_GEN_NAMA+'</option>';
                }
                $('#inputBarangGenerik').html(html);
            }
        });
        return false;
    }


    function showDropdownBarangSito(){
        $.ajax({
        url : "<?php echo site_url('master/mst_barang_medis_sitostatika/getShowDropdownBarangSito');?>",
            method : "POST",
            async : true,
            dataType : 'json',
            success: function(data){
                var html = '';
                var i;
                $('select[name="barangmedis"]').empty();
                for(i=0; i<data.length; i++){
                    html += '<option value='+data[i].BM_CODE+'>'+data[i].BM_NAMA+'</option>';
                }
                $('#inputBarangMedis').html(html);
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

        $('#inputBarangMedis').select2('val', '');
        $('#inputBarangGenerik').select2('val', '');
    }
    
    function setCheckValue(obj){
        if(obj.checked){
            obj.value = '1';
        }else{
            obj.value = '0';
        }
    }

    window.onload = disableForm('formSitostatika');
</script>

<script type="text/javascript">

    function nonaktif(){
        disableForm('formSitostatika');
        $("#btn-submit").prop('disabled', true);
        $("#btn-reset").prop('disabled', true);
        $("#btn-batal").prop('disabled', true);
        clearForm('formSitostatika');
    }
   
   function resetForm(produk){
       var myForm = document.getElementById(myFormId);

       for (var i = 0; i < myForm.elements.length; i++)
       {
           if ('submit' !== myForm.elements[i].type && 'reset' !== myForm.elements[i].type)
           {
               myForm.elements[i].checked = false;
               myForm.elements[i].value = '';
               myForm.elements[i].selectedIndex = 0;
           }
       }
   }
   
</script>

<script type="text/javascript">

    $("#inputBarangMedis").on('change',function(){
       if($(this).find('option:selected').text().includes("Inactive")) {
            alert("Barang ini Inactive")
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

    $("#inputBarangGenerik").on('change',function(){
       if($(this).find('option:selected').text().includes("Inactive")) {
            alert("Barang ini Inactive")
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
                var formInput = $('#formSitostatika').find('input,select,textarea');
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