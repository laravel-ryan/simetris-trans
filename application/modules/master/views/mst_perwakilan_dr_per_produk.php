<h4>Master Perwakilan Dokter Per Produk</h4>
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

<form class="well form-horizontal" method="post" id="formPerwakilanDrProduk" action="<?php echo site_url('master/mst_perwakilan_dr_per_produk/save'); ?>">
<div class="row-fluid">
	<div class="span6">
		<div class="control-group">
			<label class="control-label" for="inputKode">ID Perwakilan Dokter</label>
			<div class="controls">
				<input type="hidden" id="aksi" name="aksi" disabled>
				<input type="text" id="inputKode" name="kode" placeholder="" disabled required><i class="icon-asterisk"></i>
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
			<label class="control-label" for="inputProduk">Produk Pelayanan</label>
			<div class="controls">
				<select name="Produk" id="kodeProduk" disabled required/>
				<?php
					echo '<option value="">...</option>';
				foreach ($produk->result() as $row) {
					echo '<option value="' . $row->MPRO_KODE . '">' . $row->MPRO_NAMA . '</option>';
				}
				?>
				</select>
				<i class="icon-asterisk"></i>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputPegawai">Nama Dokter</label>
			<div class="controls">
				<select name="Pegawai" id="kodePegawai" disabled required/>
				<?php
					echo '<option value="">...</option>';
				foreach ($pegawai->result() as $row) {
					echo '<option value="' . $row->MPG_KODE . '">' . $row->MPG_NAMA . '</option>';
				}
				?>
				</select>
				<i class="icon-asterisk"></i>
			</div>
		</div>
	</div>
	<div class="span6">
		<div class="control-group">
			<label class="control-label" for="isWakil">Status Wakil</label>
			<div class="controls">
				<input type="radio" id="statWakilYa" name="isWakil" value="1" disabled/>Diwakilkan
				<input type="radio" id="statWakilTidak" name="isWakil" value="0" disabled/>Tidak Diwakilkan
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputBank">Nama Bank</label>
			<div class="controls">
				<select name="Bank" id="kodeBank" disabled/>
				<?php
					echo '<option value="">...</option>';
				foreach ($bank->result() as $row) {
					echo '<option value="' . $row->MBA_KODE . '">' . $row->MBA_NAMA . '</option>';
				}
				?>
				</select>
				<i class="icon-asterisk"></i>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputNoRek">Nomor Rekening</label>
			<div class="controls">
				<input type="text" id="inputNoRek" name="Norek" placeholder="" disabled><i class="icon-asterisk"></i>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputWakil">Perwakilan Dokter</label>
			<div class="controls">
				<select name="Wakil" id="kodeWakil" disabled/>
				<?php
					echo '<option value="">...</option>';
				foreach ($pewakil->result() as $row) {
					echo '<option value="' . $row->MPG_KODE . '">' . $row->MPG_NAMA . '</option>';
				}
				?>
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
    <input class="input-medium" id="kataKunci" placeholder="Cari Nama Dokter" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>ID</th>
				<th>Tanggal Awal</th>
				<th>Tanggal Akhir</th>
				<th>Produk Pelayanan</th>
				<th>Nama Dokter</th>
				<th>Status Wakil</th>
				<th>Nama Bank</th>
				<th>No. Rekening</th>
				<th>Perwakilan Dokter</th>
                <th>Aktif?</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($status)) {
				foreach ($status->result() as $row) {
                    if ($row->MPWDPP_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }if ($row->MPWDPP_STATUS_WAKIL == 1) {
                        $iswakil = '<span class="label label-success">Diwakilkan</span>';
                    } else {
                        $iswakil = '<span class="label label-important">Tidak Diwakilkan</span>';
                    }
					echo '<tr id="' . $row->MPWDPP_KODE . '" class="value">';
                    echo '<td>' . $row->MPWDPP_KODE . '</td>';
					echo '<td>' . $row->MPWDPP_TGL_AWAL . '</td>';
					echo '<td>' . $row->MPWDPP_TGL_AKHIR . '</td>';
                    echo '<td>' . $row->MPRO_NAMA . '</td>';
					echo '<td>' . $row->DOKTER . '</td>';
					echo '<td>' . $iswakil . '</td>';
					echo '<td>' . $row->MBA_NAMA . '</td>';
					echo '<td>' . $row->MPWDPP_NOREK . '</td>';
					echo '<td>' . $row->WAKIL . '</td>';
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
            enableForm('formPerwakilanDrProduk');
			clearForm('formPerwakilanDrProduk');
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
                enableForm('formPerwakilanDrProduk');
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
                        url: "<?php echo site_url('master/mst_perwakilan_dr_per_produk/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/mst_perwakilan_dr_per_produk'); ?>";
                        }
                    });
                }
            }
        });
        
        $(document).on("click", "button#btn-reset", function() {
			clearForm('formPerwakilanDrProduk');
        });
        
        $(document).on("click", "button#btn-batal", function() {
			clearForm('formPerwakilanDrProduk');
			disableForm('formPerwakilanDrProduk');
            // reset aksi
            $('#aksi').val('');
        });
		
        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
			disableForm('formPerwakilanDrProduk');
			$("#btn-submit").prop('disabled', true);
			$("#btn-reset").prop('disabled', true);
			$("#btn-batal").prop('disabled', true);
			// set aksi
			$('#aksi').val('');
			
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_perwakilan_dr_per_produk/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id);
					$('#tglAwal').val(str['tglAwal']);
					$('#tglAkhir').val(str['tglAkhir']);
					$('#kodeProduk').val(str['Produk']);
					$('#kodePegawai').val(str['Pegawai']);

					if(str['isWakil'] == 1) {
                        $('#statWakilYa').prop('checked', true); 
                        $('#statWakilTidak').prop('checked', false); 
                    } else {
                        $('#statWakilTidak').prop('checked', true);
                        $('#statWakilYa').prop('checked', false);
                    }
					
					$('#kodeBank').val(str['Bank']);
					$('#inputNoRek').val(str['Norek']);
					$('#kodeWakil').val(str['Wakil']);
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
                    url: "<?php echo site_url('master/mst_perwakilan_dr_per_produk/search') ?>",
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
            window.location.href = "<?php echo site_url('master/mst_perwakilan_dr_per_produk'); ?>"; 
        });
			
		$(document).on("keydown", "input,select,textarea", function(event) {
			if(event.keyCode == 13){
				var formInput = $('#formPerwakilanDrProduk').find('input,select,textarea');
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

    window.onload = disableForm('formPerwakilanDrProduk');
</script>
