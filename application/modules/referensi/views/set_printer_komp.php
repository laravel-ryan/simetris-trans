<h4>Manajemen Set Printer Komputer</h4>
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

<form class="well form-horizontal" method="post" id="thisForm" action="<?php echo site_url('referensi/set_printer_komp/save'); ?>">
    <div class="control-group">
        <label class="control-label" for="inputIp">IP User</label>
        <div class="controls">
            <input type="hidden" id="aksi" name="aksi"/>
			<input type="hidden" name="inputKode" id="inputKode"/>
            <input type="text" id="inputIp" name="ip" placeholder="" disabled required><i class="icon-asterisk"></i>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="kodecetak">Kode Cetak</label>
			<div class="controls">
				<select id="kodecetak" name="kodecetak" placeholder="" disabled>
					<?php
						echo '<option value="">...</option>';
					foreach ($kode_cetak->result() as $row)
						echo '<option value="' . $row->RCDOK_KODE . '">' . $row->RCDOK_NAMA . '</option>';
					?>
				</select>
			</div>
    </div>
	 <div class="control-group">
        <label class="control-label" for="kodeprinter">Kode Printer</label>
			<div class="controls">
				<select id="kodeprinter" name="kodeprinter" placeholder="" disabled>
					<?php
						echo '<option value="">...</option>';
					foreach ($kode_printer->result() as $row)
						echo '<option value="' . $row->RPRINT_KODE . '">' . $row->RPRINT_NAMA . '=>' . $row->RPRINT_IPADDR  . '</option>';
					?>
				</select>
			</div>
    </div>
	 <div class="control-group">
        <label class="control-label" for="gender">Gender</label>
        <div class="controls">
            <select id="gender" name="gender" disabled required>
                <option value="1">ALL</option>
                <option value="2">L</option>
				<option value="3">P</option>
            </select><i class="icon-asterisk"></i>
        </div>
    </div>
	<div class="control-group">
        <label class="control-label" for="usia">Usia</label>
        <div class="controls">
            <select id="usia" name="usia" disabled required>
                <option value="1">ALL</option>
                <option value="2">B</option>
				<option value="3">D</option>
            </select><i class="icon-asterisk"></i>
        </div>
    </div>
	<div class="control-group">
        <label class="control-label" for="isAktif">Set Auto?</label>
        <div class="controls">
            <input type="checkbox" name="isAuto" id="isAuto" disabled/>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="isAktif">Aktif</label>
        <div class="controls">
            <input type="radio" name="isAktif" id="isAktif" disabled value="1"/>Ya
            <input type="radio" name="isAktif" id="isNonAktif" disabled value="0"/>Tidak
        </div>
    </div>
    <div class="control-group">
        <div class="controls">
            <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
            <button type="reset" class="btn" id="btn-reset" disabled>Reset</button>
            <button type="button" class="btn btn-danger" id="btn-batal" disabled>Batal</button>
        </div>
    </div>
</form>
<div class="bs-docs-example">
    <input class="input-medium" id="kataKunci" placeholder="Cari kode cetak" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>IP User</th>
                <th>Kode Cetak</th>
				<th>Kode Printer</th>
				<th>Gender</th>
				<th>Usia</th>
				<th>Auto?</th>
                <th>Aktif?</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($printer_komp)) {
				foreach ($printer_komp->result() as $row) {
                    if ($row->SPRINTA_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
					
					if($row->SPRINTA_IS_AUTO == 1) {
						$isauto = 'Ya';
					} else {
						$isauto = 'Tidak';
					}
					
					
                    echo '<tr id="' . $row->SPRINTA_ID . '" class="value">';
                    echo '<td>' . $row->SPRINTA_IPUSER . '</td>';
                    echo '<td>' . $row->RCDOK_NAMA .  '</td>';
					echo '<td>' . $row->RPRINT_NAMA .  '</td>';
					echo '<td>' . $row->SPRINTA_GENDER . '</td>';
					echo '<td>' . $row->SPRINTA_USIA . '</td>';
					echo '<td>' . $isauto . '</td>';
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
            clearForm('thisForm');
            enableForm('thisForm');
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            
            // set aksi
            $('#aksi').val('create');
        });
        
        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('thisForm');
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);
                
                // set aksi
                $('#aksi').val('update');
            }
        });
        
        $(document).on("click", "button#btn-hapus", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#inputKode").val();
                if(confirm('anda yakin ingin menghapus data ini?')) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id: kode},
                        url: "<?php echo site_url('referensi/set_printer_komp/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('referensi/set_printer_komp'); ?>";
                        }
                    });
                }
            }
        });
        
        $(document).on("click", "button#btn-batal", function() {
            clearForm('thisForm');
            disableForm('thisForm');
            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);
        });
        
        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
            $.ajax({
                type: "post",
                url: "<?php echo site_url('referensi/set_printer_komp/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
				
					 $('#inputKode').val(id);
                     $('#inputIp').val(str['ip']);
					 $('#kodecetak').val(str['kodecetak']);
					 $('#kodeprinter').val(str['kodeprinter']);
					 $('#gender').val(str['gender']);
					 $('#usia').val(str['usia']);
					 //
					 if(str.isauto == 1) {
						$('#isAuto').prop('checked', true);
					 } else {
						$('#isAuto').prop('checked', false);
					 }
                    // isaktif
                    if(str.isaktif == 1) {
                        $('#isAktif').prop('checked', true);
                    }
                    else {
                        $('#isNonAktif').prop('checked', true);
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
                    url: "<?php echo site_url('referensi/set_printer_komp/search') ?>",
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
            window.location.href = "<?php echo site_url('referensi/set_printer_komp'); ?>"; 
        });

		$(document).on("keydown", "input,select,textarea", function(event) {
			if(event.keyCode == 13){
				var formInput = $('#thisForm').find('input,select,textarea');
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
        var inputs = group.querySelectorAll("input[type=text]");
        var selects = group.getElementsByTagName("select");
        var textareas = group.getElementsByTagName("textarea");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].value = '';
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].value = '';
        }
        for (var i = 0; i < textareas.length; i++) {
            textareas[i].value = '';
        }
    }

    window.onload = disableForm('thisForm');
</script>