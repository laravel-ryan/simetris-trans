<h4>Tambah/Ubah Cara Bayar</h4>
<?php
$success = $this->session->flashdata('success');
$error   = $this->session->flashdata('error');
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

<form class="well form-horizontal" name="produk" method="post" id="formPekerjaan" 
	action="<?php echo site_url('referensi/ref_cara_bayar/save'); ?>">
	<div class="control-group">
        <label class="control-label" for="inputKode">Kode</label>
        <div class="controls">
            <input type="hidden" id="aksi" name="aksi" disabled>
            <input type="text" id="inputKode" name="kode" placeholder="" disabled required><i class="icon-asterisk"></i>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="inputNama">Cara Bayar</label>
        <div class="controls">
            <input type="text" id="inputCaraBayar"  name="carabayar" placeholder="" disabled required><i class="icon-asterisk"></i>
        </div>
    </div>
     <div class="control-group">
        <label class="control-label" for="inputNama">Group</label>
        <div class="controls">
            <select name="groupcarabayar" id="inputGroupCaraBayar">
            	<option value="0" selected>...</option>
                <option value="1">Umum</option>
                <option value="2">Fasilitas</option>
                <option value="3">Jaminan</option>
            </select>
            <i class="icon-asterisk"></i>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="inputNama">Parent</label>
        <div class="controls">
            <?php showDropdownCaraBayar(); ?><i class="icon-asterisk"></i>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="inputNama">Level</label>
        <div class="controls">
        	<select name="levelcarabayar" id="inputLevelCaraBayar">
            	<option value="0" selected>...</option>
                <option value="1">Cara Bayar</option>
                <option value="2">Jenis Cara Bayar</option>
                <option value="3">Paket Jaminan</option>
            </select>
            <i class="icon-asterisk"></i>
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
    <input class="input-medium" id="kataKunci" placeholder="Cari Cara Bayar" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Cara Bayar</th>
                <th>Group</th>
                <th>Parent</th>
                <th>Level</th>
                <th>Aktif</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($carabayar)) {
                while ($row = oci_fetch_array($carabayar, OCI_RETURN_LOBS)) {
                    if ($row['RCB_ISAKTIF'] == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
					if($row['RCB_LEVEL'] == ''){
						$level = '';
					}
					elseif($row['RCB_LEVEL'] == '1'){
						$level = 'Cara Bayar';
					}
					elseif($row['RCB_LEVEL'] == '2'){
						$level = 'Jenis Cara Bayar';
					}
					elseif($row['RCB_LEVEL'] == '3'){
						$level = 'Paket Jaminan';
					}
					if($row['RCB_GROUP'] == ''){
						$group = '';
					}
					elseif($row['RCB_GROUP'] == '1'){
						$group = 'Umum';
					}
					elseif($row['RCB_GROUP'] == '2'){
						$group = 'Fasilitas';
					}
					elseif($row['RCB_GROUP'] == '3'){
						$group = 'Jaminan';
					}
					
                    echo '<tr id="' . $row['RCB_KODE'] . '" class="value">';
                    echo '<td>' . $row['RCB_KODE'] . '</td>';
                    echo '<td>' . $row['RCB_NAMA'] . '</td>';
					echo '<td>' . $group . '</td>';
					echo '<td>' . $row['RCB_PARENT'] . '</td>';
					echo '<td>' . $level . '</td>';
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
		
		//AKSI PAGINASI
        var options = {
            optionsForRows : [10,20,50],
            rowsPerPage : 5,
            firstArrow : (new Image()).src="<?php echo base_url('assets/img/firstBlue.gif'); ?>",
            prevArrow : (new Image()).src="<?php echo base_url('assets/img/prevBlue.gif'); ?>",
            lastArrow : (new Image()).src="<?php echo base_url('assets/img/lastBlue.gif'); ?>",
            nextArrow : (new Image()).src="<?php echo base_url('assets/img/nextBlue.gif'); ?>",
            topNav : false
        }
        $('table#list-data').tablePagination(options);
        
		//AKSI BUTTON TAMBAH
        $(document).on("click", "button#btn-tambah", function() {
            enableForm('formPekerjaan');
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            $('#aksi').val('create');
        });
        
		//AKSI BUTTON UBAH
        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('formPekerjaan');
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);
                $('#aksi').val('update');
            }
        });
		
		//AKSI BUTTON HAPUS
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
                        url: "<?php echo site_url('referensi/ref_cara_bayar/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('referensi/ref_cara_bayar'); ?>";
                        }
                    });
                }
            }
        });
		
		//AKSI CLICK EDIT TR
        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
		    $.ajax({
                type: "post",
                url: "<?php echo site_url('referensi/ref_cara_bayar/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id);
                    $('#inputCaraBayar').val(str['carabayar']);
					$('#inputGroupCaraBayar').val(str['groupcarabayar']);
					$('#inputCara').val(str['showcarabayar']);
					$('#inputLevelCaraBayar').val(str['levelcarabayar']);

                   if(str.isaktif == 1) {
                        $('#inputAktif').prop('checked',true);
                    } else {
                        if($('#inputAktif').attr('checked',true))
                            $('#inputAktif').prop('checked',false);
                    }
                }
            });
        });
        
		//AKSI BUTTON SEARCH
        $(document).on('click', '#search', function () {
            var key = $('#kataKunci').val();
            if(!key.length) {
                alert('Kata kunci pencarian harap diisi..');
                return false
            } else {
                $.ajax({
                    url: "<?php echo site_url('referensi/ref_cara_bayar/search') ?>",
                    type: 'post',
                    data: {key : key},
                    success: function(html) {
                        $(".value").empty();
                        $("#list-data").append(html);
                    }
                });
            }
        });
        
		//AKSI BUTTON REFRESH
        $(document).on('click', '#refresh', function() {
            window.location.href = "<?php echo site_url('referensi/ref_cara_bayar'); ?>"; 
        });
    });
</script>

<script type="text/javascript">
	
	//AKSI DISABLE FORM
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
	
	//AKSI ENABLE FORM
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
     
	//AKSI CLEARFORM    
    function clearForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].val() = '';
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].val() = '';
        }
    }

    window.onload = disableForm('formPekerjaan');
</script>

<script type="text/javascript">
	
	function nonaktif(){
		disableForm('formPekerjaan');
		$("#btn-submit").prop('disabled', true);
		$("#btn-reset").prop('disabled', true);
		$("#btn-batal").prop('disabled', true);	
		resetForm('formPekerjaan');
	}
   
   //AKSI RESET ALL INPUT FORM
   function resetForm(myFormId){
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
   
   //AKSI INPUT FORM ENTER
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