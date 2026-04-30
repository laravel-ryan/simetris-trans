<h4>Manajemen Master Ambulance</h4>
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
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('518','A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('518','E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('518','D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" method="post" id="formAmbulance" action="<?php echo site_url('master/mst_ambulance/save'); ?>">
<div class="row-fluid">
	<div class="span6">
		<div class="control-group">
			<label class="control-label" for="inputKode">Kode</label>
			<div class="controls">
				<input type="hidden" id="aksi" name="aksi" disabled>
				<input type="text" id="inputKode" name="kode" placeholder="" disabled required ><i class="icon-asterisk" ></i>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputNopol">Nomor Polisi</label>
			<div class="controls">
				<input type="text" id="inputNopol" name="nopol" placeholder="" disabled />
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputInvent">No Inventaris</label>
			<div class="controls">
				<input type="text" id="inputInvent" name="invent" placeholder="" disabled />
			</div>
		</div>
        <div class="control-group">
            <label class="control-label" for="inputAc">Status AC</label>
            <div class="controls">
                <label class="checkbox inline">
                <input type="radio" id="inputAcYa" name="ac" value="1" checked> Ya
                </label>
                <label class="checkbox inline">
                <input type="radio" id="inputAcTidak" name="ac" value="0"> Tidak
                </label>
            </div>
        </div>
        <div class="control-group">
            <label class="control-label" for="inputJenis">Jenis</label>
            <div class="controls">
                <label class="checkbox inline">
                <input type="radio" id="inputJenisJenasah" name="jenis" value="1" checked> Jenasah
                </label>
                <label class="checkbox inline">
                <input type="radio" id="inputJenisPasien" name="jenis" value="0"> Pasien
                </label>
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
	</div>
</form>

<div class="bs-docs-example">
    <input class="input-medium" id="kataKunci" placeholder="Cari ambulance" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>Kode</th>
                <th>No. Polisi</th>
                <th>No. Inventaris</th>
                <th>Status AC</th>
                <th>Jenis Ambulance</th>
                <th>Aktif?</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($ambulance)) {
				foreach ($ambulance->result() as $row) {
                    if ($row->MAMBUL_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
                    if ($row->MAMBUL_ISAC == 0) {
                        $isac = 'Tidak';
                    } else {
                        $isac = 'Ya';
                    }
                    if ($row->MAMBUL_JENIS == 0) {
                        $isjenis = 'Pasien';
                    } else {
                        $isjenis = 'Jenasah';
                    }
                    echo '<tr id="' . $row->MAMBUL_KODE . '" class="value">';
                    echo '<td>' . $row->MAMBUL_KODE . '</td>';
					echo '<td>' . $row->MAMBUL_NOPOL . '</td>';
					echo '<td>' . $row->MAMBUL_NOINVENT . '</td>';
					echo '<td>' . $isac . '</td>';
                    echo '<td>' . $isjenis . '</td>';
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
            enableForm('formAmbulance');
			//clearForm('formAmbulance');
            $.ajax({
                type: "get",
                url: "<?php echo site_url('master/mst_ambulance/get_last_kode'); ?>",
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(str['kode']);
                }
            });

            $('#inputNopol').val('');
            $('#inputInvent').val('');
            $("#inputKode").prop('disabled', true);
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
			$('#inputKode').prop('readonly', false);
            // var last = 1;
            // $('#inputKode').val(last);
            // set aksi
            $('#aksi').val('create');
        });
        
        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('formAmbulance');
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
                        url: "<?php echo site_url('master/mst_ambulance/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/mst_ambulance'); ?>";
                        }
                    });
                }
            }
        });
        
        $(document).on("click", "button#btn-reset", function() {
			clearForm('formAmbulance');
        });
        
        $(document).on("click", "button#btn-batal", function() {
			clearForm('formAmbulance');
			disableForm('formAmbulance');
			$("#btn-submit").prop('disabled', true);
			$("#btn-reset").prop('disabled', true);
			$("#btn-batal").prop('disabled', true);
            // reset aksi
            $('#aksi').val('');
        });
		
        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
			disableForm('formAmbulance');
			$("#btn-submit").prop('disabled', true);
			$("#btn-reset").prop('disabled', true);
			$("#btn-batal").prop('disabled', true);
			// set aksi
			$('#aksi').val('');
			
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_ambulance/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id);
                    if(str['isAktif'] == '1'){
						$('#inputIsAktif').prop('checked',true);
					}else{
						$('#inputIsAktif').prop('checked',false);
					}
                    $('#inputNopol').val(str['nopol']);
                    $('#inputInvent').val(str['invent']);
                    if(str['ac']==1){
                        $('#inputAcYa').prop('checked', true);
                    } else {
                        $('#inputAcTidak').prop('checked', true);
                    }
                    if(str['jenis']==1){
                        $('#inputJenisJenasah').prop('checked', true);
                    } else {
                        $('#inputJenisPasien').prop('checked', true);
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
                    url: "<?php echo site_url('master/mst_ambulance/search') ?>",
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
            window.location.href = "<?php echo site_url('master/mst_ambulance'); ?>"; 
        });
			
		$(document).on("keydown", "input,select,textarea", function(event) {
			if(event.keyCode == 13){
				var formInput = $('#formAmbulance').find('input,select,textarea');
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

    window.onload = disableForm('formAmbulance');
</script>
