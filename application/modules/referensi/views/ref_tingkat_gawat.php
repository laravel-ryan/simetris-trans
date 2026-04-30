<h4>Manajemen Referensi Tingkat Gawat</h4>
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
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('361','A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('361','E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('361','D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" method="post" id="formTingkatGawat" action="<?php echo site_url('referensi/ref_tingkat_gawat/save'); ?>">
<div class="row-fluid">
	<div class="control-group">
		<label class="control-label" for="inputKode">Kode</label>
		<div class="controls">
			<input type="hidden" id="aksi" name="aksi" disabled>
			<input type="text" class="input-mini" id="inputKode" name="kode" placeholder="" disabled required><i class="icon-asterisk"></i>
		</div>
	</div>
    <div class="control-group">
        <label class="control-label" for="inputNama">Jenis Kegawatan</label>
        <div class="controls">
            <input type="text" id="inputNama" name="nama" placeholder="" disabled>
        </div>
	</div>
    <div class="control-group">
        <label class="control-label" for="inputNama1">Kode Warna (RGB)</label>
        <div class="controls">
            <input type="text" class="input-small" id="inputNama1" name="nama1" placeholder="" disabled>
			<button type="button" class="btn btn-success" id="btn-warna" onclick="showPallet()" disabled >Pilih Warna</button>
		</div>	
	</div>
	<div class="control-group" id="showPallet" style="display:none">
		<div class="controls">			
			<table style="border-collapse: collapse;" align="left" border="1" bordercolor="#cccccc" cellpadding="0" cellspacing="0">
				<tbody>
					<tr><td><table align="left" border="0" cellpadding="0" cellspacing="1" width="250">
						<tbody>
							<tr height="24">
								<td onclick="AmbilWarna(this.bgColor)" bgcolor="#0000CD"></td>
								<td onclick="AmbilWarna(this.bgColor)" bgcolor="#FF0000"></td>
								<td onclick="AmbilWarna(this.bgColor)" bgcolor="#FFFF00"></td>
								<td onclick="AmbilWarna(this.bgColor)" bgcolor="#00FF7F"></td>
								<td onclick="AmbilWarna(this.bgColor)" bgcolor="#000000"></td>
								<td onclick="AmbilWarna(this.bgColor)" bgcolor="#00FFFF"></td>
							</tr>
						</tbody></table></td></tr>
				</tbody>
			</table>
		</div>		
    </div>	
	<div class="control-group">
        <label class="control-label" for="inputNama2">Emergency Severity Index (ESI)</label>
        <div class="controls">
            <input class="input-mini" type="text" id="inputNama2" name="nama2" placeholder="" disabled>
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
    <input class="input-medium" id="kataKunci" placeholder="Cari Tingkat Gawat" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th style="text-align:center" width="10%">Kode</th>
                <th style="text-align:center" width="55%">Jenis Kegawatan</th>
				<th style="text-align:center" width="15%">Kode Warna (RGB)</th>
				<th style="text-align:center" width="10%">ESI</th>
                <th style="text-align:center" width="10%">Aktif?</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($tingkat_gawat)) {
				foreach ($tingkat_gawat->result() as $row) {
                    if ($row->RTGWT_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
                    echo '<tr id="' . $row->RTGWT_KODE . '" class="value">';
                    echo '<td>' . $row->RTGWT_KODE . '</td>';
                    echo '<td>' . $row->RTGWT_NAMA . '</td>';
					echo '<td>' . $row->RTGWT_RGB . '</td>';
					echo '<td>' . $row->RTGWT_SEVERITY . '</td>';
                    echo '<td style="text-align:center">' . $isaktif . '</td>';
                    echo '</tr>';
                }
            }
            ?>

        </tbody>
    </table>
</div>
<script type="text/javascript">
	function showPallet()
	{
		document.getElementById("showPallet").style.display="block";
	}
	function AmbilWarna(koda)
	{
		document.getElementById("inputNama1").value=koda;
		document.getElementById("inputNama1").style.background=koda;
		document.getElementById("showPallet").style.display="none";
	}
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
            enableForm('formTingkatGawat');
			clearForm('formTingkatGawat');
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
			$('#inputKode').prop('readonly', false);
			$('#btn-warna').prop('disabled', false);
            
            // set aksi
            $('#aksi').val('create');
        });
        
        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('formTingkatGawat');
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);
                $('#inputKode').prop('readonly', true);
				$('#btn-warna').prop('disabled', false);
					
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
                        url: "<?php echo site_url('referensi/ref_tingkat_gawat/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('referensi/ref_tingkat_gawat'); ?>";
                        }
                    });
                }
            }
        });
        
        $(document).on("click", "button#btn-reset", function() {
			clearForm('formTingkatGawat');
        });
        
        $(document).on("click", "button#btn-batal", function() {
			clearForm('formTingkatGawat');
			disableForm('formTingkatGawat');
            // reset aksi
            $('#aksi').val('');
        });
		
        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
			disableForm('formTingkatGawat');
			$("#btn-submit").prop('disabled', true);
			$("#btn-reset").prop('disabled', true);
			$("#btn-batal").prop('disabled', true);
			$('#btn-warna').prop('disabled', true);
			// set aksi
			$('#aksi').val('');
			
            $.ajax({
                type: "post",
                url: "<?php echo site_url('referensi/ref_tingkat_gawat/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id);
                    $('#inputNama').val(str['nama']);
					$('#inputNama1').val(str['nama1']);
					$('#inputNama2').val(str['nama2']);
                    if(str['isaktif'] == '1'){
						$('#inputIsAktif').prop('checked',true);
					}else{
						$('#inputIsAktif').prop('checked',false);
					}
					AmbilWarna(str['nama1']);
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
                    url: "<?php echo site_url('referensi/ref_tingkat_gawat/search') ?>",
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
            window.location.href = "<?php echo site_url('referensi/ref_tingkat_gawat'); ?>"; 
        });
			
		$(document).on("keydown", "input,select,textarea", function(event) {
			if(event.keyCode == 13){
				var formInput = $('#formTingkatGawat').find('input,select,textarea');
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
		document.getElementById("inputNama1").readonly = true;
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

    window.onload = disableForm('formTingkatGawat');
</script>
