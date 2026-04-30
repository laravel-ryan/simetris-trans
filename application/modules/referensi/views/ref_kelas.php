<h4>Manajemen Referensi Kelas</h4>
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
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('304','A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('304','E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('304','D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" method="post" id="formKelas" action="<?php echo site_url('referensi/ref_kelas/save'); ?>">
<div class="row-fluid">
	<div class="span4">
		<div class="control-group">
			<label class="control-label" for="inputKode">Kode</label>
			<div class="controls">
				<input type="hidden" id="aksi" name="aksi" disabled>
				<input type="text" id="inputKode" name="kode" placeholder="" disabled class="input input-medium" required><i class="icon-asterisk"></i>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputNama">Nama</label>
			<div class="controls">
				<input type="text" id="inputNama" name="nama" placeholder="" disabled>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputTingkat">Tingkat</label>
			<div class="controls">
				<input type="text" id="inputTingkat" name="tingkat" placeholder="" disabled>
			</div>
		</div>
	</div>
	<div class="span4">
		<div class="control-group">
			<label class="control-label" for="inputParent">Parent</label>
			<div class="controls">
				<?php showDropdownParentKelas() ?>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputLevel">Level</label>
			<div class="controls">
				<select id="inputLevel" name="level" disabled class="input input-medium">
					<option value="1">1</option>
					<option value="2">2</option>
				</select>
			</div>
		</div>
        <div class="control-group">
            <label class="control-label" for="inputKelJasa">Kel Jasa</label>
            <div class="controls">
                <select id="inputKelJasa" name="jasa" required disabled class="input input-medium">
                    <option value="">...</option>
                    <option value="1">VIP</option>
                    <option value="2">NON VIP</option>
                </select>
            </div>
        </div>
	</div>
    <div class="span2">
        <div class="control-group">
            <label class="control-label" for="inputIntensif">Intensif?</label>
            <div class="controls">
                <input type="checkbox" id="inputIntensif" name="intensif" onChange="setCheckValue(this)">
            </div>
        </div>
        <div class="control-group">
            <label class="control-label" for="inputTitip">Allow Titip?</label>
            <div class="controls">
                <input type="checkbox" id="inputTitip" name="titip" onChange="setCheckValue(this)">
            </div>
        </div>
        <div class="control-group">
            <label class="control-label" for="inputIsAktif">Aktif?</label>
            <div class="controls">
                <input type="checkbox" id="inputIsAktif" name="isAktif" onChange="setCheckValue(this)">
            </div>
        </div>
    </div>		
</div>
<div class="row-fluid" style="margin-top:20px">
        <div class="offset5">
            <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
            <button type="button" class="btn" id="btn-reset" disabled>Reset</button>
            <button type="button" class="btn btn-danger" id="btn-batal" disabled>Batal</button>
        </div>
    </div>
</form>

<div class="bs-docs-example">
    <input class="input-medium" id="kataKunci" placeholder="Cari nama kelas" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>Kode Kelas</th>
                <th>Nama</th>
                <th>Tingkat</th>
                <th>Level</th> 
                <th>Intensif</th>
                <th>Allow Titip</th> 
                <th>Kelompok Jasa</th> 
                <th>Aktif</th>
            </tr>
        </thead>
        <tbody>
            <?php
			if (!function_exists('writeArrayTree')) {
				function writeArrayTree($mainArr, $subArr, $lvl) {
					for($i=0; $i<sizeof($subArr); $i++){
						if($subArr[$i]['level'] == $lvl){
							$tab='';
							for($j=1; $j<$lvl; $j++){
								$tab = $tab.'&nbsp;&nbsp;&nbsp;&nbsp;';
							}
							
							if ($subArr[$i]['aktif'] == 0) {
								$isaktif = '<span class="label label-important">Nonaktif</span>';
							} else {
								$isaktif = '<span class="label label-success">Aktif</span>';
							}
							
                            if ($subArr[$i]['intensif'] == 0) {
                                $intensif = '<span class="label label-important">Non Intensif</span>';
                            } else {
                                $intensif = '<span class="label label-success">Intensif</span>';
                            }

                            if ($subArr[$i]['titip'] == 0) {
                                $titip = '<span class="label label-important">Tidak</span>';
                            } else {
                                $titip = '<span class="label label-success">Ya</span>';
                            }

                            if ($subArr[$i]['jasa'] == 1) {
                                $jasa = '<span class="label label-important">VIP</span>';
                            } else {
                                $jasa = '<span class="label label-success">NON VIP</span>';
                            }
                            

							echo '<tr id="' . $subArr[$i]['kode'] . '" class="value">';
							echo '<td>' . $tab . $subArr[$i]['kode'] . '</td>';
							echo '<td>' . $tab . $subArr[$i]['nama'] . '</td>';
							echo '<td>' . $tab . $subArr[$i]['tingkat'] . '</td>';
							echo '<td>' . $tab . $subArr[$i]['level'] . '</td>';
                            echo '<td>' . $tab . $intensif . '</td>';
                            echo '<td>' . $tab . $titip . '</td>';
                            echo '<td>' . $tab . $jasa . '</td>';
							echo '<td>' . $tab . $isaktif . '</td>';
							echo '</tr>';
							
							$childArr = getChildArray($mainArr,$subArr[$i]['kode']);
							if(sizeof($childArr) > 0){
								writeArrayTree($mainArr, $childArr, $lvl+1);
							}
						}
					}
				}
			}

            if (!empty($kelas)) {
				$idx = 0;
				$arrKelas = array();

				foreach ($kelas->result() as $row) {
					$data = array( 
						'kode' => $row->RKLS_KODE,
						'parent' => $row->RKLS_PARENT,
						'nama' => $row->RKLS_NAMA,
						'tingkat' => $row->RKLS_TINGKAT,
						'level' => $row->RKLS_LEVEL,
                        'intensif'=> $row->RKLS_INTENSIF,
                        'titip'=> $row->RKLS_IS_ALLOW_TITIP,
                        'jasa'=> $row->RKLS_KELOMPOK_JASA,
						'aktif' => $row->RKLS_ISAKTIF
					);
					$arrKelas[$idx] = $data;
					$idx++;
                }
				writeArrayTree($arrKelas,$arrKelas,1);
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
            rowsPerPage : 20,
            firstArrow : (new Image()).src="<?php echo base_url('assets/img/firstBlue.gif'); ?>",
            prevArrow : (new Image()).src="<?php echo base_url('assets/img/prevBlue.gif'); ?>",
            lastArrow : (new Image()).src="<?php echo base_url('assets/img/lastBlue.gif'); ?>",
            nextArrow : (new Image()).src="<?php echo base_url('assets/img/nextBlue.gif'); ?>",
            topNav : false
        }
        $('table#list-data').tablePagination(options);
        
        $(document).on("click", "button#btn-tambah", function() {
            // remove disabled properties
            enableForm('formKelas');
			clearForm('formKelas');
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
                enableForm('formKelas');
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
                        url: "<?php echo site_url('referensi/ref_kelas/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('referensi/ref_kelas'); ?>";
                        }
                    });
                }
            }
        });
        
        $(document).on("click", "button#btn-reset", function() {
			clearForm('formKelas');
        });
        
        $(document).on("click", "button#btn-batal", function() {
			clearForm('formKelas');
			disableForm('formKelas');
            // reset aksi
            $('#aksi').val('');
        });
		
        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
			disableForm('formKelas');
			$("#btn-submit").prop('disabled', true);
			$("#btn-reset").prop('disabled', true);
			$("#btn-batal").prop('disabled', true);
			// set aksi
			$('#aksi').val('');
			
            $.ajax({
                type: "post",
                url: "<?php echo site_url('referensi/ref_kelas/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id);
                    $('#inputNama').val(str['nama']);
                    $('#inputTingkat').val(str['tingkat']);
                    $('#inputParent').val(str['parent']);
                    $('#inputLevel').val(str['level']);
                    if(str['intensif'] == '1'){
                        $('#inputIntensif').prop('checked',true);
                    }else{
                        $('#inputIntensif').prop('checked',false);
                    }
                    if(str['titip'] == '1'){
                        $('#inputTitip').prop('checked',true);
                    }else{
                        $('#inputTitip').prop('checked',false);
                    }
                    $('#inputKelJasa').val(str['jasa']);
                    if(str['isaktif'] == '1'){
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
                    url: "<?php echo site_url('referensi/ref_kelas/search') ?>",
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
            window.location.href = "<?php echo site_url('referensi/ref_kelas'); ?>"; 
        });
			
		$(document).on("keydown", "input,select,textarea", function(event) {
			if(event.keyCode == 13){
				var formInput = $('#formKelas').find('input,select,textarea');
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

    window.onload = disableForm('formKelas');
</script>
