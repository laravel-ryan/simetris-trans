<h4>Tambah/Ubah Status Pegawai</h4>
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
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('311','A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('311','E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('311','D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" name="produk" method="post" id="formPekerjaan" 
	action="<?php echo site_url('referensi/ref_status_pegawai/save'); ?>">
	<div class="control-group">
        <label class="control-label" for="inputKode">Kode</label>
        <div class="controls">
            <input type="hidden" id="aksi" name="aksi" disabled>
            <input type="text" id="inputKode" name="kode" placeholder="" disabled required><i class="icon-asterisk"></i>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="inputNama">Status Pegawai</label>
        <div class="controls">
            <input type="text" id="inputNama" name="nama" placeholder="" disabled required><i class="icon-asterisk"></i>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="isAktif">Aktif</label>
        <div class="controls">
        	<input type="checkbox" name="aktif" id="inputAktif" disabled>
        </div>
    </div>
<div class="control-group">
        <div class="controls">
            <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
            <button type="reset" class="btn" id="btn-reset" disabled>Reset</button>
            <button type="reset" class="btn btn-danger" id="btn-batal" onclick="nonaktif('');"   disabled>Batal</button>
        </div>
    </div>
</form>
<div class="bs-docs-example">
    <input class="input-medium" id="kataKunci" placeholder="Cari Status Pegawai" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Status</th>
                <th>Aktif</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($data)) {
                //while ($row = oci_fetch_array($statuspegawai, OCI_RETURN_LOBS)) {
				foreach ($data->result() as $row) {
                    if ($row->RJPG_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
                    echo '<tr id="' . $row->RJPG_KODE . '" class="value">';
                    echo '<td>' . $row->RJPG_KODE . '</td>';
                    echo '<td>' . $row->RJPG_NAMA . '</td>';
                    echo '<td>' . $isaktif . '</td>';
                    echo '</tr>';
                }
            }
            ?>
        </tbody>
    </table>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        // for pagination
        var options = {
            optionsForRows : [10,20,50],
            rowsPerPage : 10,
            firstArrow : (new Image()).src="<?php echo base_url('assets/img/firstBlue.gif'); ?>",
            prevArrow : (new Image()).src="<?php echo base_url('assets/img/prevBlue.gif'); ?>",
            lastArrow : (new Image()).src="<?php echo base_url('assets/img/lastBlue.gif'); ?>",
            nextArrow : (new Image()).src="<?php echo base_url('assets/img/nextBlue.gif'); ?>",
            topNav : false
        }
        $('table#list-data').tablePagination(options);
         
        $(document).on("click", "button#btn-tambah", function() {
            // remove disabled properties
            clearForm('formPekerjaan');
			enableForm('formPekerjaan');
			$("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
			$('#inputKode').prop('readonly', false);
            $('#aksi').val('create');
        });
        
        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('formPekerjaan');
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);
				$("#inputKode").prop('readonly',true);
                $('#aksi').val('update');
            }
        });
		
       
        $(document).on("click", "button#btn-hapus", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#inputKode").val();
                confirm = confirm('anda yakin ingin menghapus data ini?');
                if(confirm == true) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id: kode},
                        url: "<?php echo site_url('referensi/ref_status_pegawai/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('referensi/ref_status_pegawai'); ?>";
                        }
                    });
                }
            }
        });
		
		//edit
		
        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
		    $.ajax({
                type: "post",
                url: "<?php echo site_url('referensi/ref_status_pegawai/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id);
                    $('#inputNama').val(str['nama']);

                   if(str.isaktif == 1) {
                        $('#inputAktif').prop('checked',true);
                    } else {
                        if($('#inputAktif').attr('checked',true))
                            $('#inputAktif').prop('checked',false);
                    }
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
                    url: "<?php echo site_url('referensi/ref_status_pegawai/search') ?>",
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
            window.location.href = "<?php echo site_url('referensi/ref_status_pegawai'); ?>"; 
        });
    });
</script>

<script type="text/javascript">
    function disableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = true;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = true;
        }
    }

    function enableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = false;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = false;
        }
    }
        
    function clearForm(id) {
        var group = document.getElementById(id);
        var inputs = group.querySelectorAll("input[type=text]");
        var selects = group.getElementsByTagName("select");
        var textareas = group.getElementsByTagName("textarea");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].value = '';
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].value = '';
        }
        for (var i = 0; i < textareas.length; i++) {
            textareas[i].value = '';
        }
    }

    window.onload = disableForm('formPekerjaan');
</script>

<script type="text/javascript">

	function nonaktif(){
		disableForm('formPekerjaan');
	}
   
   function resetForm(produk){
       var myForm = document.getElementById(myFormId);

       for (var i = 0; i < myForm.elements.length; i++)
       {
           if ('submit' != myForm.elements[i].type && 'reset' != myForm.elements[i].type)
           {
               myForm.elements[i].checked = false;
               myForm.elements[i].value = '';
               myForm.elements[i].selectedIndex = 0;
           }
       }
   }
   
</script>

<script type="text/javascript">
	$(document).on("keydown", "input,select,textarea", function(event) {
		if(event.keyCode == 13){
			var formInput = $('#formPekerjaan').find('input,select,textarea');
			var idx = formInput.index(this);
			if(idx > -1 && (idx+1 < formInput.length)){
				var nextInput = formInput[idx+1];
				while((nextInput.disabled || nextInput.type == "hidden") && (idx+1 < formInput.length)){
					idx++;
					nextInput = formInput[idx+1];
				}
				nextInput.focus();
			}
			return false;
		}
	});
</script>