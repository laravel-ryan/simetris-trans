<h4>Manajemen Beban Biaya</h4>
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

<form class="well form-horizontal" method="post" id="thisForm" action="<?php echo site_url('referensi/set_beban_biaya/save'); ?>">
    <div class="control-group">
        <label class="control-label" for="instalasi">Instalasi</label>
			<div class="controls">
				<input type="hidden" id="aksi" name="aksi" placeholder="" value=""/>
				<select id="instalasi" name="instalasi" placeholder="" disabled>
					<?php
						echo '<option value="">...</option>';
					foreach ($instalasi->result() as $row)
						echo '<option value="' . $row->MINS_KODE . '">' . $row->MINS_NAMA . '</option>';
					?>
				</select>
			</div>
    </div>
	<div class="control-group">
        <label class="control-label" for="kodeprosedur">Prosedur</label>
			<div class="controls">
				<select id="kodeprosedur" name="prosedur" placeholder="" disabled required>
				<?php
					echo '<option value=" ">...</option>';
				foreach ($data->result() as $row) 
					echo '<option value="' . $row->RPM_KODE . '">' . $row->RPM_NAMA . '</option>';
				?>
				</select>
			</div>
    </div>
    <div class="control-group">
        <label class="control-label" for="bebanBiaya">Beban Biaya</label>
        <div class="controls">
            <select id="bebanBiaya" name="bebanBiaya" disabled required>
                <option value="1">Dibebankan ke Pasien</option>
                <option value="2">Dibebankan ke Inst. Perujuk</option>
            </select><i class="icon-asterisk"></i>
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
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
				<th>Instalasi</th>
				<th>Prosedur Masuk</th>
                <th>Beban Biaya</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($bebanBiaya)) {
                foreach ($bebanBiaya->result() as $row) {
                    if ($row->SBB_BEBAN_BIAYA == 1) {
                        $bebanBiaya = 'Dibebankan kepada pasien';
                    } else {
                        $bebanBiaya = 'Dibebankan ke instalasi perujuk';
                    }
                    echo '<tr id="' . $row->MINS_KODE . '" class="value">';
                    echo '<td>' . $row->MINS_NAMA . '</td>';
					echo '<td>' . $row->RPM_NAMA . '</td>';
                    echo '<td>' . $bebanBiaya . '</td>';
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
            if($('#instalasi').val() == 0) {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#instalasi").val();
                if(confirm('anda yakin ingin menghapus data ini?')) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id: kode},
                        url: "<?php echo site_url('referensi/set_beban_biaya/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('referensi/set_beban_biaya'); ?>";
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
                url: "<?php echo site_url('referensi/set_beban_biaya/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#instalasi').val(str['instalasi']);
					$('#kodeprosedur').val(str['prosedur']);
                    $('#bebanBiaya').val(str['bebanBiaya']);
                }
            });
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