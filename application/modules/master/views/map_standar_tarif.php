<h4>Master Standar Tarif</h4>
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

<form class="well form-horizontal" method="post" id="formStandarTarif" action="<?php echo site_url('master/map_standar_tarif/save'); ?>">
<div class="row-fluid">
	<div class="span6">
		<div class="control-group">
			<label class="control-label" for="inputKode">ID Standar Tarif</label>
			<div class="controls">
				<input type="hidden" id="aksi" name="aksi" disabled>
				<input type="text" id="inputKode" name="kode" placeholder="" disabled required><i class="icon-asterisk"></i>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="kodeUnitInstalasi">Unit Instalasi</label>
			<div class="controls">
				<select name="UnitInstalasi" id="kodeUnitInstalasi" disabled required/>
				<?php
					echo '<option value="">...</option>';
				foreach ($unit->result() as $row) {
					echo '<option value="' . $row->MINS_KODE . '">' . $row->MINS_NAMA . '</option>';
				}
				?>
				</select>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="kodeCaraBayar">Cara Bayar</label>
			<div class="controls">
				<select name="CaraBayar" id="kodeCaraBayar" disabled required/>
				<?php
					echo '<option value="">...</option>';
				foreach ($bayar->result() as $row) {
					echo '<option value="' . $row->RCB_KODE . '">' . $row->RCB_NAMA . '</option>';
				}
				?>
				</select>
			</div>
		</div>
	</div>
	<div class="span6">
		<div class="control-group">
			<label class="control-label" for="kodeKelas">Kelas</label>
			<div class="controls">
				<select name="Kelas" id="kodeKelas" disabled required/>
				<?php
					echo '<option value="">...</option>';
				foreach ($kelas->result() as $row) {
					echo '<option value="' . $row->RKLS_KODE . '">' . $row->RKLS_NAMA . '</option>';
				}
				?>
				</select>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="kodePemeriksaan">Administrasi</label>
			<div class="controls">
				<select name="Pemeriksaan" id="kodePemeriksaan" disabled required/>
				<?php
					echo '<option value="">...</option>';
				foreach ($pemeriksaan->result() as $row) {
					echo '<option value="' . $row->MPPR_ID . '">' . $row->MPPR_NAMA . '</option>';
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
		<div class="row-fluid">
			<div class="offset5">
			<button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
			<button type="button" class="btn" id="btn-reset" disabled>Reset</button>
			<button type="button" class="btn btn-danger" id="btn-batal" disabled>Batal</button>
        </div>
	</div>
</div>
</form>

<div class="bs-docs-example">
    <input class="input-medium" id="kataKunci" placeholder="Cari Unit Pelayanan" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>ID Standar Tarif</th>
                <th>Kode Unit</th>
				<th>Unit Instalasi</th>
				<th>Cara Bayar</th>
				<th>Kelas Perawatan</th>
				<th>Jenis Administrasi</th>
                <th>Aktif?</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($standar)) {
				foreach ($standar->result() as $row) {
                    if ($row->MSTDTRF_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
                    echo '<tr id="' . $row->MSTDTRF_ID . '" class="value">';
                    echo '<td>' . $row->MSTDTRF_ID . '</td>';
					echo '<td>' . $row->MINS_KODE . '</td>';
                    echo '<td>' . $row->MINS_NAMA . '</td>';
					echo '<td>' . $row->RCB_NAMA . '</td>';
					echo '<td>' . $row->RKLS_NAMA . '</td>';
					echo '<td>' . $row->MPPR_NAMA . '</td>';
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
            enableForm('formStandarTarif');
			clearForm('formStandarTarif');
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
                enableForm('formStandarTarif');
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
                        url: "<?php echo site_url('master/map_standar_tarif/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/map_standar_tarif'); ?>";
                        }
                    });
                }
            }
        });
        
        $(document).on("click", "button#btn-reset", function() {
			clearForm('formStandarTarif');
        });
        
        $(document).on("click", "button#btn-batal", function() {
			clearForm('formStandarTarif');
			disableForm('formStandarTarif');
            // reset aksi
            $('#aksi').val('');
        });
		
        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
			disableForm('formStandarTarif');
			$("#btn-submit").prop('disabled', true);
			$("#btn-reset").prop('disabled', true);
			$("#btn-batal").prop('disabled', true);
			// set aksi
			$('#aksi').val('');
			
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/map_standar_tarif/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id);
					$('#kodeUnitInstalasi').val(str['UnitInstalasi']);
					$('#kodeCaraBayar').val(str['CaraBayar']);
					$('#kodeKelas').val(str['Kelas']);
					$('#kodePemeriksaan').val(str['Pemeriksaan']);
                    if(str['isAktif'] == '1'){
						$('#inputIsAktif').prop('checked',true);
					}else{
						$('#inputIsAktif').prop('checked',false);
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
                    url: "<?php echo site_url('master/map_standar_tarif/search') ?>",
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
            window.location.href = "<?php echo site_url('master/map_standar_tarif'); ?>"; 
        });
			
		$(document).on("keydown", "input,select,textarea", function(event) {
			if(event.keyCode == 13){
				var formInput = $('#formStandarTarif').find('input,select,textarea');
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

    window.onload = disableForm('formStandarTarif');
</script>
