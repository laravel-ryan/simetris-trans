<h4>Manajemen Master Detail Bank</h4>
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

<form class="well form-horizontal" method="post" id="formDetBank" action="<?php echo site_url('master/mst_det_bank/save'); ?>">
<div class="row-fluid">
	<div class="control-group">
		<label class="control-label" for="inputKode">Kode Bank Cabang</label>
		<div class="controls">
			<input type="hidden" id="aksi" name="aksi" disabled>
			<input type="text" id="inputKode" name="kode" placeholder="" disabled required><i class="icon-asterisk"></i>
		</div>
	</div>
	<div class="control-group">
		<label class="control-label" for="inputKode">Bank Pusat</label>
		<div class="controls">
			<?php showDropdownKodeBank() ?><i class="icon-asterisk"></i>
		</div>
	</div>
	<div class="control-group">
		<label class="control-label" for="inputNama">Nama</label>
		<div class="controls">
			<input type="text" id="inputNama" name="nama" placeholder="" disabled />
		</div>
	</div>
	<div class="control-group">
		<label class="control-label" for="inputSingkatan">Singkatan</label>
		<div class="controls">
			<input type="text" id="inputSingkatan" name="singkatan" placeholder="" disabled />
		</div>
	</div>
	<div class="control-group">
		<label class="control-label" for="inputAlamat">Alamat</label>
		<div class="controls">
            <textarea type="text" id="inputAlamat" name="alamat" disabled></textarea>
		</div>
	</div>
	<div class="control-group">
		<label class="control-label" for="inputKota">Kota</label>
		<div class="controls">
			<input type="text" id="inputKota" name="kota" placeholder="" disabled />
		</div>
	</div>
	<div class="control-group">
		<label class="control-label" for="inputKodePos">Kode Pos</label>
		<div class="controls">
			<input type="text" id="inputKodePos" name="kodePos" placeholder="" disabled />
		</div>
	</div>
	<div class="control-group">
		<label class="control-label" for="inputTelp">No. Telepon</label>
		<div class="controls">
			<input type="text" id="inputTelp" name="telp" placeholder="" disabled />
		</div>
	</div>
	<div class="control-group">
		<label class="control-label" for="inputFax">No. Fax</label>
		<div class="controls">
			<input type="text" id="inputFax" name="fax" placeholder="" disabled />
		</div>
	</div>
    <div class="control-group">
        <label class="control-label" for="isAktif">Aktif?</label>
        <div class="controls">
			<input type="checkbox" id="inputIsAktif" name="isAktif" onChange="setCheckValue(this)">
        </div>
    </div>
	<div class="control-group">
        <div class="controls">
			<button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
			<button type="button" class="btn" id="btn-reset" disabled>Reset</button>
			<button type="button" class="btn btn-danger" id="btn-batal" disabled>Batal</button>
        </div>
	</div>
</div>
</form>

<div class="bs-docs-example">
    <input class="input-medium" id="kataKunci" placeholder="Cari nama bank" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Singkatan</th>
                <th>Bank Pusat</th>
                <th>Alamat</th>
                <th>Kota</th>
                <th>Kode Pos</th>
                <th>No. Telepon</th>
                <th>No. Fax</th>
                <th>Aktif?</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($map)) {
                while ($row = oci_fetch_array($map, OCI_RETURN_LOBS)) {
                    if ($row['DBA_ISAKTIF'] == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
                    echo '<tr id="' . $row['DBA_KODE'] . '" class="value">';
                    echo '<td>' . $row['DBA_KODE'] . '</td>';
					echo '<td>' . $row['DBA_NAMA'] . '</td>';
					echo '<td>' . $row['DBA_SINGKATAN'] . '</td>';
					echo '<td>' . $row['MBA_NAMA'] . '</td>';
					echo '<td>' . $row['DBA_ALAMAT'] . '</td>';
					echo '<td>' . $row['DBA_KOTA'] . '</td>';
					echo '<td>' . $row['DBA_KODEPOS'] . '</td>';
					echo '<td>' . $row['DBA_TELP'] . '</td>';
					echo '<td>' . $row['DBA_FAX'] . '</td>';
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
            rowsPerPage : 5,
            firstArrow : (new Image()).src="<?php echo base_url('assets/img/firstBlue.gif'); ?>",
            prevArrow : (new Image()).src="<?php echo base_url('assets/img/prevBlue.gif'); ?>",
            lastArrow : (new Image()).src="<?php echo base_url('assets/img/lastBlue.gif'); ?>",
            nextArrow : (new Image()).src="<?php echo base_url('assets/img/nextBlue.gif'); ?>",
            topNav : false
        }
        $('table#list-data').tablePagination(options);
        
        $(document).on("click", "button#btn-tambah", function() {
            // remove disabled properties
            enableForm('formDetBank');
			clearForm('formDetBank');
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
                enableForm('formDetBank');
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);
                $('#inputKode').prop('readonly', true);
                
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
                        url: "<?php echo site_url('master/mst_det_bank/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/mst_det_bank'); ?>";
                        }
                    });
                }
            }
        });
        
        $(document).on("click", "button#btn-reset", function() {
			clearForm('formDetBank');
        });
        
        $(document).on("click", "button#btn-batal", function() {
			clearForm('formDetBank');
			disableForm('formDetBank');
			$("#btn-submit").prop('disabled', true);
			$("#btn-reset").prop('disabled', true);
			$("#btn-batal").prop('disabled', true);
            // reset aksi
            $('#aksi').val('');
        });
		
        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
			disableForm('formDetBank');
			$("#btn-submit").prop('disabled', true);
			$("#btn-reset").prop('disabled', true);
			$("#btn-batal").prop('disabled', true);
			// set aksi
			$('#aksi').val('');
			
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_det_bank/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id);
                    if(str['isAktif'] == '1'){
						$('#inputIsAktif').prop('checked',true);
					}else{
						$('#inputIsAktif').prop('checked',false);
					}
                    $('#inputNama').val(str['nama']);
                    $('#inputSingkatan').val(str['singkatan']);
                    $('#inputAlamat').val(str['alamat']);
                    $('#inputKota').val(str['kota']);
                    $('#inputKodePos').val(str['kodePos']);
                    $('#inputKodeBank').val(str['kodeBank']);
                    $('#inputTelp').val(str['telp']);
                    $('#inputFax').val(str['fax']);
					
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
                    url: "<?php echo site_url('master/mst_det_bank/search') ?>",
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
            window.location.href = "<?php echo site_url('master/mst_det_bank'); ?>"; 
        });
			
		$(document).on("keydown", "input,select,textarea", function(event) {
			if(event.keyCode == 13){
				var formInput = $('#formDetBank').find('input,select,textarea');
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
           if ('submit' != group.elements[i].type && 'reset' != group.elements[i].type && 'radio' != group.elements[i].type){
               group.elements[i].checked = false;
               group.elements[i].value = '';
               group.elements[i].selectedIndex = 0;
           }
       }
    }
	
	function setCheckValue(obj){
		if(obj.checked){
			obj.value = '1';
		}else{
			obj.value = '0';
		}
	}

    window.onload = disableForm('formDetBank');
</script>
