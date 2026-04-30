<h4>Seting Status Hitung Tagihan</h4>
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

<form class="well form-horizontal" method="post" id="formStatusHitungTagihan" action="<?php echo site_url('master/set_status_hitung_tagihan/save'); ?>">
<div class="row-fluid">
	<div class="span6">
		<div class="control-group">
			<label class="control-label" for="inputKode">ID Status Tagihan</label>
			<div class="controls">
				<input type="hidden" id="aksi" name="aksi" disabled>
				<input type="text" id="inputKode" name="kode" placeholder="" disabled required><i class="icon-asterisk"></i>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputRujukan">Kategori Pelayanan</label>
			<div class="controls">
				<select name="KatPelayanan" id="kodeKatPelayanan" disabled required/>
				<?php
					echo '<option value="">...</option>';
				foreach ($pelayanan->result() as $row) {
					echo '<option value="' . $row->RKPL_KODE . '">' . $row->RKPL_NAMA . '</option>';
				}
				?>
				</select>
				<i class="icon-asterisk"></i>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputTglAwal">Tanggal Awal</label>
			<div class="controls">
				<div id="datePickerAwal" class="input-append date">
					<input class="tanggal" type="text" name="tglAwal" id="tglAwal" readonly></input>
					<span class="add-on" style ="margin-top: 0px"><i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i></span>
				</div>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputAdministrasi">Tanggal Akhir</label>
			<div class="controls">
				<div id="datePickerAkhir" class="input-append date">
					<input class="tanggal" type="text" name="tglAkhir" id="tglAkhir" readonly></input>
					<span class="add-on" style ="margin-top: 0px"><i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i></span>
				</div>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputStsKelas">Status Kelas</label>
			<div class="controls">
				<select name="kelas" id="inputKelas">
					<option value="1">Naik Kelas</option>
					<option value="2">Sesuai Hak</option>
					<option value="3">Turun Kelas</option>
				</select>
				<i class="icon-asterisk"></i>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputStsJamin">Status Jaminan</label>
			<div class="controls">
				<select name="stsjamin" id="inputStsJamin">
					<option value="1">Diberikan Jaminan</option>
					<option value="2">Tidak Diberikan Jaminan</option>
				</select>
				<i class="icon-asterisk"></i>
			</div>
		</div>
	</div>
	<div class="span6">
		<div class="control-group">
			<label class="control-label" for="inputPolaJmn">Status Pola Jaminan</label>
			<div class="controls">
				<select name="polajmn" id="inputPolaJmn">
					<option value="1">Dijamin Sesuai Kelas Rawat</option>
					<option value="2">Dijamin Sesuai Penjaminan</option>
				</select>
				<i class="icon-asterisk"></i>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputSubsidi">Status Subsidi</label>
			<div class="controls">
				<select name="subsidi" id="inputSubsidi">
					<option value="1">Diberikan Subsidi</option>
					<option value="2">Tidak Diberikan Subsidi</option>
				</select>
				<i class="icon-asterisk"></i>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputSubFas">Status Subsidi Fasilitas</label>
			<div class="controls">
				<select name="subfas" id="inputSubFas">
					<option value="1">Dikenakan SubFas</option>
					<option value="2">Tidak Dikenakan SubFas</option>
				</select>
				<i class="icon-asterisk"></i>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputCostShar">Status Cost Sharing</label>
			<div class="controls">
				<select name="costharing" id="inputCostShar">
					<option value="1">Dikenakan Cost Sharing</option>
					<option value="2">Tidak Dikenakan CS</option>
				</select>
				<i class="icon-asterisk"></i>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputSelJam">Status Selisih Jaminan</label>
			<div class="controls">
				<select name="seljam" id="inputSelJam">
					<option value="1">Selisih Dihitung</option>
					<option value="2">Selisih Tidak Dihitung</option>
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
    <input class="input-medium" id="kataKunci" placeholder="Cari Kategori Pelayanan" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>ID Status Tagihan</th>
                <th>Kategori Pelayanan</th>
				<th>Tanggal Awal</th>
				<th>Tanggal Akhir</th>
				<th>Status Kelas</th>
				<th>Status Jaminan</th>
				<th>Status Pola Jaminan</th>
				<th>Status Subsidi</th>
				<th>Status Subsidi Fasilitas</th>
				<th>Status Cost Sharing</th>
				<th>Status Selisih Jamin</th>
                <th>Aktif?</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($status)) {
				foreach ($status->result() as $row) {
                    if ($row->STHTAG_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
					if($row->STHTAG_STAT_KELAS == '1'){
						$kelas = 'Naik Kelas';
					}
					elseif($row->STHTAG_STAT_KELAS == '2'){
						$kelas = 'Sesuai Hak';
					}
					elseif($row->STHTAG_STAT_KELAS == '3'){
						$kelas = 'Turun Kelas';
					}
					if($row->STHTAG_STAT_JAMINAN == '1'){
						$stsjamin = 'Diberikan Jaminan';
					}
					elseif($row->STHTAG_STAT_JAMINAN == '2'){
						$stsjamin = 'Tidak Diberikan Jaminan';
					}
					if($row->STHTAG_POLA_JAMINAN == '1'){
						$polajmn = 'Dijamin Sesuai Kelas Rawat';
					}
					elseif($row->STHTAG_POLA_JAMINAN == '2'){
						$polajmn = 'Dijamin Sesuai Penjaminan';
					}
					if($row->STHTAG_STAT_SUBSIDI == '1'){
						$subsidi = 'Diberikan Subsidi';
					}
					elseif($row->STHTAG_STAT_SUBSIDI == '2'){
						$subsidi = 'Tidak Diberikan Subsidi';
					}
					if($row->STHTAG_STAT_SUBFAS == '1'){
						$subfas = 'Dikenakan SubFas';
					}
					elseif($row->STHTAG_STAT_SUBFAS == '2'){
						$subfas = 'Tidak Dikenakan SubFas';
					}
					if($row->STHTAG_STAT_CS == '1'){
						$costharing = 'Dikenakan Cost Sharing';
					}
					elseif($row->STHTAG_STAT_CS == '2'){
						$costharing = 'Tidak Dikenakan';
					}
					if($row->STHTAG_STAT_SELISIH == '1'){
						$seljam = 'Selisih Dihitung';
					}
					elseif($row->STHTAG_STAT_SELISIH == '2'){
						$seljam = 'Selisih Tidak Dihitung';
					}
                    echo '<tr id="' . $row->STHTAG_ID . '" class="value">';
                    echo '<td>' . $row->STHTAG_ID . '</td>';
					echo '<td>' . $row->RKPL_NAMA . '</td>';
                    echo '<td>' . $row->STHTAG_TGL_AWAL . '</td>';
					echo '<td>' . $row->STHTAG_TGL_AKHIR . '</td>';
					echo '<td>' . $kelas . '</td>';
					echo '<td>' . $stsjamin . '</td>';
					echo '<td>' . $polajmn . '</td>';
					echo '<td>' . $subsidi . '</td>';
					echo '<td>' . $subfas . '</td>';
					echo '<td>' . $costharing . '</td>';
					echo '<td>' . $seljam . '</td>';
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
            enableForm('formStatusHitungTagihan');
			clearForm('formStatusHitungTagihan');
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
                enableForm('formStatusHitungTagihan');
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
                        url: "<?php echo site_url('master/set_status_hitung_tagihan/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/set_status_hitung_tagihan'); ?>";
                        }
                    });
                }
            }
        });
        
        $(document).on("click", "button#btn-reset", function() {
			clearForm('formStatusHitungTagihan');
        });
        
        $(document).on("click", "button#btn-batal", function() {
			clearForm('formStatusHitungTagihan');
			disableForm('formStatusHitungTagihan');
            // reset aksi
            $('#aksi').val('');
        });
		
        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
			disableForm('formStatusHitungTagihan');
			$("#btn-submit").prop('disabled', true);
			$("#btn-reset").prop('disabled', true);
			$("#btn-batal").prop('disabled', true);
			// set aksi
			$('#aksi').val('');
			
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/set_status_hitung_tagihan/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id);
					$('#kodeKatPelayanan').val(str['KatPelayanan']);
					$('#inputKelas').val(str['kelas']);
					$('#tglAwal').val(str['tglAwal']);
					$('#tglAkhir').val(str['tglAkhir']);
					$('#inputStsJamin').val(str['stsjamin']);
					$('#inputPolaJmn').val(str['polajmn']);
					$('#inputSubsidi').val(str['subsidi']);
					$('#inputSubFas').val(str['subfas']);
					$('#inputCostShar').val(str['costharing']);
					$('#inputSelJam').val(str['seljam']);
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
                    url: "<?php echo site_url('master/set_status_hitung_tagihan/search') ?>",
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
            window.location.href = "<?php echo site_url('master/set_status_hitung_tagihan'); ?>"; 
        });
			
		$(document).on("keydown", "input,select,textarea", function(event) {
			if(event.keyCode == 13){
				var formInput = $('#formStatusHitungTagihan').find('input,select,textarea');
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
		
		$(function() {
            $('#datePickerAwal').datetimepicker({
              format: "dd-MM-yyyy",
              pickTime: false,
            });
        });
		
		$(function() {
            $('#datePickerAkhir').datetimepicker({
              format: "dd-MM-yyyy",
              pickTime: false,
            });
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

    window.onload = disableForm('formStatusHitungTagihan');
</script>
