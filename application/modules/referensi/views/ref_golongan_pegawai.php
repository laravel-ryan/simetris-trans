<h4>Manajemen Referensi Golongan Pegawai</h4>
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
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('374','A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('374','E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('374','D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>
<form class="well form-horizontal" method="post" id="formGolonganPegawai" action="<?php echo site_url('referensi/ref_golongan_pegawai/save'); ?>">
<div class="row-fluid">
    <div class="span6">
		<div class="control-group">
			<label class="control-label" for="inputKode">Kode</label>
			<div class="controls">
				<input type="hidden" id="aksi" name="aksi" disabled>
				<input type="text" id="inputKode" name="kode" disabled required><i class="icon-asterisk"></i>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputNama">Nama Golongan Pegawai</label>
			<div class="controls">
				<input type="text" id="inputNama" name="nama" placeholder="" disabled required><i class="icon-asterisk"></i>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputGajiPokok">Gaji Pokok</label>
			<div class="controls">
				<input type="text" id="inputGajiPokok" name="gajiPokok" placeholder="" disabled>
			</div>
		</div>
	</div>
	<div class="span6">
		<div class="control-group">
			<label class="control-label" for="isAktif">Aktif?</label>
			<div class="controls">
				<input type="checkbox" id="inputIsAktif" name="isAktif" onChange="setCheckValue(this)">
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputLevel">Level</label>
			<div class="controls">
				<input type="text" name="level" id="inputLevel" placeholder="" disabled >
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputParent">Parent</label>
			<div class="controls">
				<input type="text" id="inputParent" name="parent" placeholder="" disabled >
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
    <input class="input-medium" id="kataKunci" placeholder="Cari golongan pegawai" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Golongan Pegawai</th>
                <th>Gaji Pokok</th>
                <th>Aktif?</th>
                <th>Level</th>
				<th>Parent</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($golongan_pegawai)) {
                foreach ($golongan_pegawai->result() as $row) {
                    if ($row->RGPG_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
                    echo '<tr id="' . $row->RGPG_KODE . '" class="value">';
                    echo '<td>' . $row->RGPG_KODE . '</td>';
				    echo '<td>' . $row->RGPG_NAMA . '</td>';
				    echo '<td>' . $row->RGPG_GAJI_POKOK . '</td>';
				    echo '<td>' . $isaktif . '</td>';
				    echo '<td>' . $row->RGPG_LEVEL . '</td>';
				    echo '<td>' . $row->RGPG_PARENT . '</td>';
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
            clearForm('formGolonganPegawai');
            enableForm('formGolonganPegawai');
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
                enableForm('formGolonganPegawai');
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
                        url: "<?php echo site_url('referensi/ref_golongan_pegawai/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('referensi/ref_golongan_pegawai'); ?>";
                        }
                    });
                }
            }
        });
        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
            $.ajax({
                type: "post",
                url: "<?php echo site_url('referensi/ref_golongan_pegawai/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id);
                    $('#inputNama').val(str['nama']);
                    $('#inputGajiPokok').val(str['gajiPokok']);
                    if(str['isaktif'] == '1'){
						$('#inputIsAktif').prop('checked',true);
					}else{
						$('#inputIsAktif').prop('checked',false);
					}
                    $('#inputLevel').val(str['level']);
                    $('#inputParent').val(str['parent']);
                }
            });
        });
        
        $(document).on("click", "button#btn-batal", function() {
            disableForm('formGolonganPegawai');
            clearForm('formGolonganPegawai');
            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);
        });
        
        $(document).on('click', '#search', function () {
            var key = $('#kataKunci').val();
            if(!key.length) {
                alert('Kata kunci pencarian harap diisi..');
                return false
            } else {
                $.ajax({
                    url: "<?php echo site_url('referensi/ref_golongan_pegawai/search') ?>",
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
            window.location.href = "<?php echo site_url('referensi/ref_golongan_pegawai'); ?>"; 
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
        var inputs = group.querySelectorAll("input[type=text]");
        var selects = group.getElementsByTagName("select");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].value = '';
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].value = '';
        }
    }

	function setCheckValue(obj){
		if(obj.checked){
			obj.value = '1';
		}else{
			obj.value = '0';
		}
	}

    window.onload = disableForm('formGolonganPegawai');
</script>