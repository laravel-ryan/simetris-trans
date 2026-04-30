<h4>Manajemen Referensi Prosedur Masuk</h4>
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
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('309','A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('309','E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('309','D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" method="post" id="thisForm" action="<?php echo site_url('referensi/ref_pros_masuk/save'); ?>">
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
			<label class="control-label" for="inputNama">Nama Prosedur Masuk</label>
			<div class="controls">
				<input type="text" id="inputNama" name="nama" placeholder="" disabled required><i class="icon-asterisk"></i>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="jenisPerujuk">Jenis Perujuk</label>
			<div class="controls">
				<select id="jenisPerujuk" name="jenisPerujuk" placeholder="" disabled required>
					<?php
					// while ($row = oci_fetch_array($jenisPerujuk, OCI_RETURN_LOBS)) {
						// echo '<option value="' . $row['RJP_KODE'] . '">' . $row['RJP_NAMA'] . '</option>';
					// }
					echo '<option value="">...</option>';
					foreach ($jenisPerujuk->result() as $row)
						echo '<option value="' . $row->RJP_KODE . '">' . $row->RJP_NAMA . '</option>';
					?>
				</select>
			</div>
		</div>
	</div>
	<div class="span6">
		<div class="control-group">
			<label class="control-label" for="jenisTarif">Jenis Tarif</label>
			<div class="controls">
				<select id="jenisTarif" name="jenisTarif" placeholder="" disabled required>
					<?php
					// while ($row = oci_fetch_array($jenisTarif, OCI_RETURN_LOBS)) {
						// echo '<option value="' . $row['RJT_KODE'] . '">' . $row['RJT_NAMA'] . '</option>';
					// }
					echo '<option value="">...</option>';
					foreach ($jenisTarif->result() as $row)
						echo '<option value="' . $row->RJT_KODE . '">' . $row->RJT_NAMA . '</option>';
					?>
				</select>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="instalasi">Instalasi Perujuk</label>
			<div class="controls">
				<select id="instalasi" name="instalasi" placeholder="" disabled required>
					<?php
						echo '<option value=" ">...</option>';
					foreach ($instalasi->result() as $row)
						echo '<option value="' . $row->MINS_KODE . '">' . $row->MINS_NAMA . '</option>';
					?>
				</select>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="isAktif">Aktif</label>
			<div class="controls">
				<input type="checkbox" name="isAktif" id="isAktif" disabled value="1"/>Ya
			</div>
		</div>
	</div>
</div>	
    <div class="row-fluid">
        <div class="offset5">
            <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
            <button type="reset" class="btn" id="btn-reset" disabled>Reset</button>
            <button type="button" class="btn btn-danger" id="btn-batal" disabled>Batal</button>
        </div>
    </div>
</form>

<div class="bs-docs-example">
	<input class="input-medium" id="kataKunci" placeholder="Cari Nama Prosedur Masuk" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
	<button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
	    <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Prosedur Masuk</th>
                <th>Perujuk</th>
                <th>Jenis Tarif</th>
				<th>Inst. Perujuk</th>
                <th>Aktif?</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($data)) {
                //while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {
				foreach ($data->result() as $row) {
                    if ($row->RPM_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
                    echo '<tr id="' . $row->RPM_KODE . '" class="value">';
                    echo '<td>' . $row->RPM_KODE . '</td>';
                    echo '<td>' . $row->RPM_NAMA . '</td>';
                    echo '<td>' . $row->RJP_NAMA . '</td>';
                    echo '<td>' . $row->RJT_NAMA . '</td>';
					echo '<td>' . $row->MINS_NAMA . '</td>';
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
				$("#inputKode").prop('readonly',true);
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
                        url: "<?php echo site_url('referensi/ref_pros_masuk/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('referensi/ref_pros_masuk'); ?>";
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
                url: "<?php echo site_url('referensi/ref_pros_masuk/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id);
                    $('#inputNama').val(str['nama']);
                    $('#deskripsi').val(str['deskripsi']);
                    $('#jenisPerujuk').val(str['jenisPerujuk']);
                    $('#jenisTarif').val(str['jenisTarif']);
					$('#instalasi').val(str['instalasi']);
                    // isaktif
                    if(str.isaktif == 1) {
                        $('#isAktif').prop('checked', true);
                    }
                    else {
                        $('#isAktif').prop('checked', false);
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
                    url: "<?php echo site_url('referensi/ref_pros_masuk/search') ?>",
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
            window.location.href = "<?php echo site_url('referensi/ref_pros_masuk'); ?>"; 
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