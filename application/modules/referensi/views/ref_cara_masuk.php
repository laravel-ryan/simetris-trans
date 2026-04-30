<h4>Tambah/Ubah Cara Masuk</h4>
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
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('308','A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah"<?php echo checkPriviledge('308','E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('308','D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" name="produk" method="post" id="formPekerjaan" 
	action="<?php echo site_url('referensi/ref_cara_masuk/save'); ?>">
<div class="row-fluid">
    <div class="span6">
		<div class="control-group">
			<label class="control-label" for="inputKode">Kode</label>
			<div class="controls">
				<input type="hidden" id="aksi" name="aksi" disabled>
				<input type="text" id="inputKode" name="kode" placeholder="" disabled required><i class="icon-asterisk"></i>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputNama">Cara Masuk</label>
			<div class="controls">
				<input type="text" id="inputCaraMasuk" name="caramasuk" placeholder="" disabled required><i class="icon-asterisk"></i>
			</div>
		</div>
		 <div class="control-group">
			<label class="control-label" for="inputParent">Deskripsi Cara Masuk</label>
			<div class="controls">
				<input type="text" id="inputDeskripsiCaraMasuk" name="deskripsicaramasuk" placeholder="" 
				disabled required><i class="icon-asterisk"></i>
			</div>
		</div>
	</div>	
	<div class="span6">
		<div class="control-group">
			<label class="control-label" for="inputParent">Rekam Medis</label>
			<div class="controls">
				<?php showDropdownStatusRekamMedis(); ?>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputParent">Status Medis</label>
			<div class="controls">
				<?php showDropdownKodeStatusMedis();  ?>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="isAktif">Aktif</label>
			<div class="controls">
				<input type="checkbox" name="aktif" id="inputAktif" disabled>
			</div>
		</div>
	</div>
	<div class="row-fluid">
        <div class="offset5">
            <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
            <button type="reset" class="btn" id="btn-reset" disabled>Reset</button>
            <button type="reset" class="btn btn-danger" id="btn-batal" onclick="nonaktif('');"   disabled>Batal</button>
        </div>
    </div>
</div>
</form>
<div class="bs-docs-example">
    <input class="input-medium" id="kataKunci" placeholder="Cari Cara Masuk" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Cara Masuk</th>
                <th>Deskripsi Cara Masuk</th>
                <th>Status Rekam Medis</th>
                <th>Status Medis</th>
                <th>Aktif</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($caramasuk)) {
				foreach ($caramasuk->result() as $row) {
				    if ($row->RCM_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
                    echo '<tr id="' . $row->RCM_KODE . '" class="value">';
                    echo '<td>' . $row->RCM_KODE . '</td>';
                    echo '<td>' . $row->RCM_NAMA . '</td>';
					echo '<td>' . $row->RCM_DESKRIPSI . '</td>';
                    echo '<td>' . $row->RSR_NAMA . '</td>';
					echo '<td>' . $row->RSMDS_NAMA . '</td>';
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
            rowsPerPage : 15,
            firstArrow : (new Image()).src="<?php echo base_url('assets/img/firstBlue.gif'); ?>",
            prevArrow : (new Image()).src="<?php echo base_url('assets/img/prevBlue.gif'); ?>",
            lastArrow : (new Image()).src="<?php echo base_url('assets/img/lastBlue.gif'); ?>",
            nextArrow : (new Image()).src="<?php echo base_url('assets/img/nextBlue.gif'); ?>",
            topNav : false
        }
        $('table#list-data').tablePagination(options);

        $(document).on("click", "button#btn-tambah", function() {
            clearForm('formPekerjaan');
			enableForm('formPekerjaan');
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            $('#inputKode').prop('readonly', false);
            // set aksi
            $('#aksi').val('create');
        });
        
        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('formPekerjaan');
				$("#inputKode").prop('readonly',true);
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);
                
                // set aksi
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
                        url: "<?php echo site_url('referensi/ref_cara_masuk/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('referensi/ref_cara_masuk'); ?>";
                        }
                    });
                }
            }
        });
		
		
        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
		    $.ajax({
                type: "post",
                url: "<?php echo site_url('referensi/ref_cara_masuk/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id);
                    $('#inputCaraMasuk').val(str['caramasuk']);
					$('#inputDeskripsiCaraMasuk').val(str['deskripsicaramasuk']);
					$('#inputStatusRekamMedis').val(str['statusrekammedis']);
					$('#inputKodeStatusMedis').val(str['kodestatusmedis']);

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
                    url: "<?php echo site_url('referensi/ref_cara_masuk/search') ?>",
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
            window.location.href = "<?php echo site_url('referensi/ref_cara_masuk'); ?>"; 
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
        var inputs = group.getElementsByTagName("input");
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