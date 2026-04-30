<h4>Manajemen Master Perusahaan IKS</h4>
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
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('512','A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('512','E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('512','D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" method="post" id="formPerusahaanIKS" action="<?php echo site_url('master/mst_perusahaan_iks/save'); ?>">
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
			<label class="control-label" for="inputNama">Nama</label>
			<div class="controls">
				<input type="text" id="inputNama" name="nama" placeholder="" disabled required/>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputAlamat">Alamat</label>
			<div class="controls">
				<textarea type="text" id="inputAlamat" name="alamat" disabled></textarea>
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
	</div>
	<div class="span6">
		<div class="control-group">
			<label class="control-label" for="inputEmail">Email</label>
			<div class="controls">
				<input type="text" id="inputEmail" name="email" placeholder="" disabled required />
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputCP">Contact Person</label>
			<div class="controls">
				<input type="text" id="inputCP" name="cp" placeholder="" disabled required />
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputKodePos">Kode Pos</label>
			<div class="controls">
				<input type="text" id="inputKodePos" name="kodePos" placeholder="" disabled />
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="isAktif">Aktif?</label>
			<div class="controls">
				<input type="checkbox" id="inputIsAktif" name="isAktif" onChange="setCheckValue(this)">
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="kodeCaraBayar">Cara Bayar</label>
			<div class="controls">
				<select name="carabayar" id="kodeCaraBayar" disabled required/>
				<?php
					echo '<option value=" ">...</option>';
				foreach ($carabayar->result() as $row) {
					echo '<option value="' . $row->RCB_KODE . '">' . $row->RCB_NAMA . '</option>';
				}
				?>
				</select>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="kodeKota">Kota</label>
			<div class="controls">
				<select name="kota" id="kodeKota" disabled/>
				<?php
					echo '<option value=" ">...</option>';
				foreach ($kota->result() as $row) {
					echo '<option value="' . $row->RKO_KODE . '">' . $row->RKO_NAMA . '</option>';
				}
				?>
				</select>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="tanggalAwal">Tanggal Awal</label>
			<div class="controls">
				<div id="datePickerSK" class="input-append date">
					<input type="text" id="tanggalawal" name="tanggalAwal" data-format="dd-MM-yyyy" onkeypress="return false;" disabled required>
					<span class="add-on"><i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i></span>
				</div>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="tanggalAkhir">Tanggal Akhir</label>
			<div class="controls">
				<div id="datePickerSK" class="input-append date">
					<input type="text" id="tanggalakhir" name="tanggalAkhir" data-format="dd-MM-yyyy" onkeypress="return false;" disabled required>
					<span class="add-on"><i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i></span>
				</div>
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
    <input class="input-medium" id="kataKunci" placeholder="Cari nama Perusahaan" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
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
            if (!empty($perusahaan_iks)) {
				foreach ($perusahaan_iks->result() as $row) {
                    if ($row->MPIKS_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
                    echo '<tr id="' . $row->MPIKS_KODE . '" class="value">';
                    echo '<td>' . $row->MPIKS_KODE . '</td>';
					echo '<td>' . $row->MPIKS_NAMA . '</td>';
					echo '<td>' . $row->MPIKS_ALAMAT . '</td>';
					echo '<td>' . $row->RKO_NAMA . '</td>';
					echo '<td>' . $row->MPIKS_KODEPOS . '</td>';
					echo '<td>' . $row->MPIKS_NOTELP . '</td>';
					echo '<td>' . $row->MPIKS_FAX . '</td>';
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

        $('.date').each(function(){
            var $_self = $(this);
            $(this).datetimepicker({
                autoclose: true,
                endDate: $(this).data('noTomorrow') != undefined ? new Date() : Infinity
            })
            .on('hide', function(ev){
                $_self.children('input[type="text"]').trigger('change');
            });
        });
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
            enableForm('formPerusahaanIKS');
			clearForm('formPerusahaanIKS');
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
                enableForm('formPerusahaanIKS');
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
                        url: "<?php echo site_url('master/mst_perusahaan_iks/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/mst_perusahaan_iks'); ?>";
                        }
                    });
                }
            }
        });
        
        $(document).on("click", "button#btn-reset", function() {
			clearForm('formPerusahaanIKS');
        });
        
        $(document).on("click", "button#btn-batal", function() {
			clearForm('formPerusahaanIKS');
			disableForm('formPerusahaanIKS');
			$("#btn-submit").prop('disabled', true);
			$("#btn-reset").prop('disabled', true);
			$("#btn-batal").prop('disabled', true);
            // reset aksi
            $('#aksi').val('');
        });
		
        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
			disableForm('formPerusahaanIKS');
			$("#btn-submit").prop('disabled', true);
			$("#btn-reset").prop('disabled', true);
			$("#btn-batal").prop('disabled', true);
			// set aksi
			$('#aksi').val('');
			
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_perusahaan_iks/get_form_values'); ?>",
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
                    $('#inputAlamat').val(str['alamat']);
                    $('#inputKodePos').val(str['kodePos']);
                    $('#inputTelp').val(str['telp']);
                    $('#inputFax').val(str['fax']);
                    $('#inputEmail').val(str['email']);
                    $('#inputCP').val(str['cp']);
                    $('#kodeKota').val(str['kota']);
                    $('#kodeCaraBayar').val(str['carabayar']);
                    $('#tanggalawal').val(str['tanggalawal']);
                    $('#tanggalakhir').val(str['tanggalakhir']);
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
                    url: "<?php echo site_url('master/mst_perusahaan_iks/search') ?>",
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
            window.location.href = "<?php echo site_url('master/mst_perusahaan_iks'); ?>"; 
        });
			
		$(document).on("keydown", "input,select,textarea", function(event) {
			if(event.keyCode == 13){
				var formInput = $('#formPerusahaanIKS').find('input,select,textarea');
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

    window.onload = disableForm('formPerusahaanIKS');
</script>
