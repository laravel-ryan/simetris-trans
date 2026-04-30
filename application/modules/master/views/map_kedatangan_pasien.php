<h4>Master Kedatangan Pasien</h4>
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

<form class="well form-horizontal" method="post" id="formKedatanganPasien" action="<?php echo site_url('master/map_kedatangan_pasien/save'); ?>">
<div class="row-fluid">
	<div class="span6">
		<div class="control-group">
			<label class="control-label" for="inputKode">ID Kedatangan Pasien</label>
			<div class="controls">
				<input type="hidden" id="aksi" name="aksi" disabled>
				<input type="text" id="inputKode" name="kode" placeholder="" disabled required><i class="icon-asterisk"></i>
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
			<label class="control-label" for="kodeProsedur">Prosedur Masuk</label>
			<div class="controls">
				<select name="Prosedur" id="kodeProsedur" disabled required/>
				<?php
					echo '<option value="">...</option>';
				foreach ($prosedur->result() as $row) {
					echo '<option value="' . $row->RPM_KODE . '">' . $row->RPM_NAMA . '</option>';
				}
				?>
				</select>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="kodeCara">Cara Masuk</label>
			<div class="controls">
				<select name="Cara" id="kodeCara" disabled required/>
				<?php
					echo '<option value="">...</option>';
				foreach ($cara->result() as $row) {
					echo '<option value="' . $row->RCM_KODE . '">' . $row->RCM_NAMA . '</option>';
				}
				?>
				</select>
			</div>
		</div>
	</div>
	<div class="span6">
		<div class="control-group">
			<label class="control-label" for="kodePemeriksaan">Karcis</label>
			<div class="controls">
				<select name="Pemeriksaan" id="kodePemeriksaan" disabled/>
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
			<label class="control-label" for="inputRujukan">Status Rujukan</label>
			<div class="controls">
				<select name="rujukan" id="inputRujukan">
					<option value="0">Tidak Isi Rujukan</option>
					<option value="1">Isi Rujukan</option>
				</select>
				<i class="icon-asterisk"></i>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputAdministrasi">Status Administrasi</label>
			<div class="controls">
				<select name="administrasi" id="inputAdministrasi">
					<option value="0">Tidak Ada Administrasi</option>
					<option value="1">Dikenakan Administrasi</option>
				</select>
				<i class="icon-asterisk"></i>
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
                <th>ID Kedatangan Pasien</th>
                <th>Cara Bayar</th>
				<th>Unit Instalasi</th>
				<th>Prosedur Masuk</th>
				<th>Cara Masuk</th>
				<th>Jenis Karcis</th>
				<th>Status Rujukan</th>
				<th>Status Administrasi</th>
                <th>Aktif?</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($kedatangan)) {
				foreach ($kedatangan->result() as $row) {
                    if ($row->MKPAS_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
					if($row->MKPAS_ISI_RUJUKAN == '0'){
						$rujukan = 'Tidak Isi Rujukan';
					}
					elseif($row->MKPAS_ISI_RUJUKAN == '1'){
						$rujukan = 'Isi Rujukan';
					}
					if($row->MKPAS_STATUS_ADM == '0'){
						$administrasi = 'Tidak Ada Administrasi';
					}
					elseif($row->MKPAS_STATUS_ADM == '1'){
						$administrasi = 'Dikenakan Administrasi';
					}
                    echo '<tr id="' . $row->MKPAS_ID . '" class="value">';
                    echo '<td>' . $row->MKPAS_ID . '</td>';
					echo '<td>' . $row->RCB_NAMA . '</td>';
                    echo '<td>' . $row->MINS_NAMA . '</td>';
					echo '<td>' . $row->RPM_NAMA . '</td>';
					echo '<td>' . $row->RCM_NAMA . '</td>';
					echo '<td>' . $row->MPPR_NAMA . '</td>';
					echo '<td>' . $rujukan . '</td>';
					echo '<td>' . $administrasi . '</td>';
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
        // // for pagination
        // var options = {
        //     optionsForRows : [10,20,50],
        //     rowsPerPage : 20,
        //     firstArrow : (new Image()).src="<?php echo base_url('assets/img/firstBlue.gif'); ?>",
        //     prevArrow : (new Image()).src="<?php echo base_url('assets/img/prevBlue.gif'); ?>",
        //     lastArrow : (new Image()).src="<?php echo base_url('assets/img/lastBlue.gif'); ?>",
        //     nextArrow : (new Image()).src="<?php echo base_url('assets/img/nextBlue.gif'); ?>",
        //     topNav : false
        // }
        // $('table#list-data').tablePagination(options);
        $('#list-data').dataTable({
            "aLengthMenu": [[5, 10, 25, 50], [5, 10, 25, 50]],
            "aoColumns": [{ sWidth: '20px' },null,null,null,null,null,null,null,null],
            "sDom": "<'row-fluid'<'span6'l><'span6'f>r>t<'row-fluid'<'span6'i><'span6'p>>",
            "sPaginationType": "full_numbers",
            "iDisplayLength": 10,
            "sWrapper": "dataTables_wrapper form-inline",
            "fnDrawCallback": function() {
                $("table tr").click(function (e) {
                    var id = $(this).attr("id");
                    $.ajax({
                        type: "POST",
                        url: "<?php echo site_url('administrasi/mst/getuser'); ?>",
                        data: "id="+ id,
                        success: function(data){
                            var json = $.parseJSON(data);
                            disableForm('formUser');
                            $("#inputUsername").val(json.MU_USERNAME);
                            $("#inputNamaLengkap").val(json.MU_NAMALENGKAP);
                            $("#inputGrup").val(json.MST_GROUP_MG_ID);
                            $("#satker").val(json.MST_UNIT_MSU_KODE);
                            $("#inputEmail").val(json.MU_EMAIL);
                            $("#idUser").val(json.MU_USERID);
                            $('#idPegawai').select2("val", json.MST_PEG_MPG_KODE);
                            if(json.MU_ISAKTIF == 1){
                                $("#inputIsAktif").prop("checked", true);
                            }else{
                                $("#inputIsAktif").prop("checked", false);
                            }
                        }
                    });
                });
            }
        });

        $(document).on("click", "button#btn-tambah", function() {
            // remove disabled properties
            enableForm('formKedatanganPasien');
			clearForm('formKedatanganPasien');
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
                enableForm('formKedatanganPasien');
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
                        url: "<?php echo site_url('master/map_kedatangan_pasien/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/map_kedatangan_pasien'); ?>";
                        }
                    });
                }
            }
        });
        
        $(document).on("click", "button#btn-reset", function() {
			clearForm('formKedatanganPasien');
        });
        
        $(document).on("click", "button#btn-batal", function() {
			clearForm('formKedatanganPasien');
			disableForm('formKedatanganPasien');
            // reset aksi
            $('#aksi').val('');
        });
		
        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
			disableForm('formKedatanganPasien');
			$("#btn-submit").prop('disabled', true);
			$("#btn-reset").prop('disabled', true);
			$("#btn-batal").prop('disabled', true);
			// set aksi
			$('#aksi').val('');
			
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/map_kedatangan_pasien/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id);
					$('#kodeCaraBayar').val(str['CaraBayar']);
					$('#kodeUnitInstalasi').val(str['UnitInstalasi']);
					$('#kodeProsedur').val(str['Prosedur']);
					$('#kodeCara').val(str['Cara']);
					$('#kodePemeriksaan').val(str['Pemeriksaan']);
					$('#inputRujukan').val(str['rujukan']);
					$('#inputAdministrasi').val(str['administrasi']);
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
                    url: "<?php echo site_url('master/map_kedatangan_pasien/search') ?>",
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
            window.location.href = "<?php echo site_url('master/map_kedatangan_pasien'); ?>"; 
        });
			
		$(document).on("keydown", "input,select,textarea", function(event) {
			if(event.keyCode == 13){
				var formInput = $('#formKedatanganPasien').find('input,select,textarea');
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

    window.onload = disableForm('formKedatanganPasien');
</script>
