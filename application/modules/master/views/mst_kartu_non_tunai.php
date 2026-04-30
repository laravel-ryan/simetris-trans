<h4>Manajemen Kartu Non Tunai</h4>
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

<form class="well form-horizontal" name="produk" method="post" id="formPekerjaan" action="<?php echo site_url('master/mst_kartu_non_tunai/save'); ?>">
	<div class="control-group">
        <label class="control-label" for="inputKode">Kode</label>
        <div class="controls">
            <input type="hidden" id="aksi" name="aksi" disabled>
            <input type="text" id="inputKode" name="kode" placeholder="" disabled required><i class="icon-asterisk"></i>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="inputNama">No Kartu</label>
        <div class="controls">
            <input type="text" id="inputNoKartu" name="nokartu" placeholder="" disabled required><i class="icon-asterisk"></i>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="inputNama">Nama Pemilik</label>
        <div class="controls">
            <input type="text" id="inputNamaPemilik" name="namapemilik" placeholder="" disabled required><i class="icon-asterisk"></i>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="inputNama">Bank</label>
        <div class="controls">
           	<?php showDropdownBank(); ?>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="isAktif">Aktif</label>
        <div class="controls">
        	<input type="checkbox" name="aktif" id="inputAktif" disabled>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="inputNama">Jenis Kartu</label>
        <div class="controls">
           	<?php showDropdownRefJenisKartu(); ?>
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
    <input class="input-medium" id="kataKunci" placeholder="Cari Kartu" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>Kode</th>
                <th>No Kartu</th>
                <th>Nama Pemilik</th>
                <th>Aktif?</th>
                <th>Nama Bank</th>
                <th>Jenis Kartu</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($kntm)) {
                while ($row = oci_fetch_array($kntm, OCI_RETURN_LOBS)) {
                    if ($row['MKNT_ISAKTIF'] == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } 
					else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
                    echo '<tr id="' . $row['MKNT_KODE'] . '" class="value">';
                    echo '<td>' . $row['MKNT_KODE'] . '</td>';
                    echo '<td>' . $row['MKNT_NOKARTU'] . '</td>';
                    echo '<td>' . $row['MKNT_NAMA_PEMILIK'] . '</td>';
                    echo '<td>' . $isaktif . '</td>';
                    echo '<td>' . $row['MBA_NAMA'] . '</td>';
					echo '<td>' . $row['RJK_NAMA'] . '</td>';
                    echo '</tr>';
                }
            }
            ?>
        </tbody>
    </table>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        
		//AKSI PAGINATION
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
            } 
			else {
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
            } 
			else {
                var kode = $("#inputKode").val();
                confirm = confirm('anda yakin ingin menghapus data ini?');
                if(confirm == true) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id: kode},
                        url: "<?php echo site_url('master/mst_kartu_non_tunai/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/mst_kartu_non_tunai'); ?>";
                        }
                    });
                }
            }
        });
		
		//AKSI TR EDIT
        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
		    $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_kartu_non_tunai/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id);
                    $('#inputNoKartu').val(str['nokartu']);
					$('#inputNamaPemilik').val(str['namapemilik']);
					$('#inputBank').val(str['bank']);
					if(str.isaktif == 1) {
                        $('#inputAktif').prop('checked',true);
                    } else {
                        if($('#inputAktif').attr('checked',true))
                            $('#inputAktif').prop('checked',false);
                    }
					$('#inputRefJenisKartu').val(str['refjeniskartu']);
                }
            });
        });
        
		//AKSI BUTTON SEARCH
        $(document).on('click', '#search', function () {
            var key = $('#kataKunci').val();
            if(!key.length) {
                alert('Kata kunci pencarian harap diisi..');
                return false
            } 
			else {
                $.ajax({
                    url: "<?php echo site_url('master/mst_kartu_non_tunai/search') ?>",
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
            window.location.href = "<?php echo site_url('master/mst_kartu_non_tunai'); ?>"; 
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
	}
   
   //AKSI RESET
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
   
   //AKSI FUNGSI ENTER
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