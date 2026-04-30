<h4>Manajemen Master Satuan Kerja</h4>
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
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('515','A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('515','E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('515','D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" method="post" id="thisForm" action="<?php echo site_url('master/mst_unit/save'); ?>">
<div class="row-fluid">
	<div class="span4">
		<div class="control-group">
			<label class="control-label" for="inputKode">Kode</label>
			<div class="controls">
				<input type="hidden" id="aksi" name="aksi" disabled>
				<input type="text" id="inputKode" name="kode" placeholder="" disabled required>
			</div>
		</div>
        <div class="control-group">
            <label class="control-label" for="parentUnit">Parent Satuan Kerja</label>
            <div class="controls">
                <input type="text" id="parentUnit" name="parent" disabled>
            </div>
        </div>
		<div class="control-group">
			<label class="control-label" for="inputNama">Nama Satuan Kerja</label>
			<div class="controls">
				<input type="text" id="inputNama" name="nama" placeholder="" disabled required>
			</div>
		</div>
        <div class="control-group">
            <label class="control-label" for="kodePegawai">Pimpinan</label>
            <div class="controls">
                <div class="input-append">
                    <input type="hidden" id="kodePegawai" name="kodepegawai" placeholder="" disabled required style="width:180px">
                    <input type="text" id="namaPegawai" name="namapegawai" placeholder="" disabled required style="width:180px">
                    <span id="editPegawai" class="add-on" style="margin-top:0px;cursor:pointer;"><i class="icon-pencil"></i></span>
                </div>
                <!-- <input type="text" id="kodePegawai" name="kodepegawai" class="select2 span8" style="width:215px"> -->
                <!-- <select id="kodePegawai" name="kodepegawai" disabled>
                    <option value="0">...</option>
                </select> -->
            </div>
        </div>
		<div class="control-group">
			<label class="control-label" for="tanggalSK">Tanggal SK</label>
			<div class="controls">
				<div id="datePickerSK" class="input-append date">
					<input type="text" id="tanggalSK" name="tanggalsk" disabled readonly style="width:180px">
					<span class="add-on" style="margin-top:0px"><i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i></span>
				</div>
			</div>
		</div>
        <div class="control-group">
            <label class="control-label" for="isAktif">Aktif ?</label>
            <div class="controls">
                <input type="checkbox" name="isAktif" id="isAktif" disabled/>
            </div>
        </div>
	</div>
	<div class="span4">
        <div class="control-group">
            <label class="control-label" for="alamatUnit">Alamat Satuan Kerja</label>
            <div class="controls">
                <textarea type="text" id="alamatUnit" name="alamat" style="resize:none" disabled></textarea>
            </div>
        </div>
        <div class="control-group">
            <label class="control-label" for="teleponUnit">Telepon Satuan Kerja</label>
            <div class="controls">
                <input type="text" id="teleponUnit" name="telepon" disabled>
            </div>
        </div>
        <div class="control-group">
            <label class="control-label" for="extUnit">No. ext</label>
            <div class="controls">
                <input type="text" id="extUnit" name="ext" disabled>
            </div>
        </div>
		<div class="control-group">
			<label class="control-label" for="faxUnit">Fax Satuan Kerja</label>
			<div class="controls">
				<input type="text" id="faxUnit" name="fax" disabled>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="websiteUnit">Website Satuan Kerja</label>
			<div class="controls">
				<input type="text" id="websiteUnit" name="website" disabled>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="emailUnit">Email Satuan Kerja</label>
			<div class="controls">
				<input type="text" id="emailUnit" name="email" disabled>
			</div>
		</div>
	</div>
    <div class="span4">
        <div class="control-group">
            <label class="control-label" for="locKode"><i>Location Code</i></label>
            <div class="controls">
                <textarea type="text" id="locKode" name="lockode" disabled style="width:170px;height:40px;resize:none"></textarea>
                <!-- <input type="text" id="namaPegawai" name="namapegawai" placeholder="" disabled required style="width:180px"> -->
                <div class="input-append" style="vertical-align:top;">
                    <span id="editLocKode" class="add-on" style="margin-top:0px;cursor:pointer;"><i class="icon-pencil"></i></span>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row-fluid">
	<!-- <div class="offset2"> -->
		<div class="control-group" style="margin-left: 220px;">
			<!-- <div class="controls"> -->
				<button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
				<button type="button" class="btn btn-danger" id="btn-batal" disabled>Batal</button>
			<!-- </div> -->
		</div>
	<!-- </div> -->
</div>
</form>
<div class="bs-docs-example">
    <input class="input-medium" id="kataKunci" placeholder="Cari nama Satuan Kerja" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th><center>Kode</center></th>
                <th><center>Nama Satuan Kerja</center></th>
                <th><center>Pimpinan</center></th>
                <!-- <th>Tanggal SK</th> -->
                <!-- <th><center>Alamat</center></th> -->
                <th><center>Telepon</center></th>
                <th><center>No. ext</center></th>
                <!-- <th>Fax</th> -->
                <!-- <th>Website</th> -->
                <th><center>Email</center></th>
                <th><center><i>Location Code</i></center></th>
                <!-- <th>Parent</th> -->
                <th><center>Aktif/Tidak</center></th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($unit)) {
				foreach ($unit->result() as $row) {
                    if ($row->ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
                    echo '<tr id="' . $row->KODE . '" class="value">';
                    echo '<td>' . $row->KODE . '</td>';
                    echo '<td>' . $row->NAMA . '</td>';
                    echo '<td>' . $row->NAMA_PIMPINAN . '</td>';
                    //echo '<td>' . $row->TANGGAL_SK . '</td>';
                    // echo '<td>' . $row->ALAMAT . '</td>';
                    echo '<td>' . $row->TELP . '</td>';
                    echo '<td>' . $row->EXT . '</td>';
                    // echo '<td>' . $row->FAX . '</td>';
                    // echo '<td>' . $row->WEB . '</td>';
                    echo '<td>' . $row->EMAIL . '</td>';
                    echo '<td>' . $row->LOC_KODE . '</td>';
                    // echo '<td>' . $row->KODE_PARENT . '</td>';
                    echo '<td><center>' . $isaktif . '</center></td>';
                    echo '</tr>';
                }
            }
            ?>
        </tbody>
    </table>
</div>
<?php $this->load->view('master/view_modal_cari_pegawai'); ?>
<?php $this->load->view('master/view_modal_daftar_location_kode'); ?>

<script type="text/javascript">
    $(document).ready(function() {
        // for pagination
        var options = {
            optionsForRows : [10,20,50,100],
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
            id = '';
            clearForm('thisForm');
            enableForm('thisForm');
            $("#tanggalSK").val('<?php echo tglsekarang(); ?>');
            $("#inputKode").prop('readonly', false);
            $("#namaPegawai").prop('readonly', true);
            $("#locKode").prop('readonly', true);
            $("#inputKode").focus();
            $("#btn-submit").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            
            // set aksi
            $('#aksi').val('create');
        });
        
        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('thisForm');
                $("#inputKode").prop('readonly', true);
                $("#namaPegawai").prop('readonly', true);
                $("#locKode").prop('readonly', true);
                $("#btn-submit").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);
                
                // set aksi
                $('#aksi').val('update');
            }
        });

        $(document).on("click", "#editPegawai", function() {
            if($('#aksi').val() != "") {
                $('#mdlCariPegawai').modal('show');
            }
        });
        
        $(document).on("click", "#editLocKode", function() {
            if($('#aksi').val() != "") {
                $('#mdlDaftarLocKode').modal('show');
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
                        url: "<?php echo site_url('master/mst_unit/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/mst_unit'); ?>";
                        }
                    });
                }
            }
        });
        
        $(document).on("click", "button#btn-batal", function() {
            if (id != '') {
                $.ajax({
                    type: "post",
                    url: "<?php echo site_url('master/mst_unit/get_form_values'); ?>",
                    data: {id : id},
                    dataType: 'json',
                    success: function (str){
                        $('#inputKode').val(id);
                        $('#inputNama').val(str['nama']);
                        $('#tanggalSK').val(str['tanggalsk']);
                        $('#alamatUnit').val(str['alamat']);
                        $('#teleponUnit').val(str['telepon']);
                        $('#extUnit').val(str['ext']);
                        $('#faxUnit').val(str['fax']);
                        $('#websiteUnit').val(str['website']);
                        $('#emailUnit').val(str['email']);
                        $('#parentUnit').val(str['parent']);
                        $('#kodePegawai').val(str['kodepegawai']);
                        $('#namaPegawai').val(str['namapegawai']);
                        $('#locKode').val(str['lockode']);
                        
                        // isaktif
                        if(str['isaktif'] == 1) {
                            $('#isAktif').prop('checked', true);
                        }
                        else {
                            $('#isAktif').prop('checked', false);
                        }
                        disableForm('thisForm');
                        $("#btn-submit").prop('disabled', true);
                        $("#btn-batal").prop('disabled', true);
                        // set aksi
                        $('#aksi').val('');
                    }
                });
            } else {
                clearForm('thisForm');
                disableForm('thisForm');
            }
        });

        var id;
        $(document).on('click', 'tr.value',function() {
            id = $(this).attr('id');
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_unit/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id);
                    $('#inputNama').val(str['nama']);
                    $('#tanggalSK').val(str['tanggalsk']);
                    $('#alamatUnit').val(str['alamat']);
                    $('#teleponUnit').val(str['telepon']);
                    $('#extUnit').val(str['ext']);
                    $('#faxUnit').val(str['fax']);
                    $('#websiteUnit').val(str['website']);
                    $('#emailUnit').val(str['email']);
                    $('#parentUnit').val(str['parent']);
                    $('#kodePegawai').val(str['kodepegawai']);
                    $('#namaPegawai').val(str['namapegawai']);
                    $('#locKode').val(str['lockode']);
                    
                    // isaktif
                    if(str['isaktif'] == 1) {
                        $('#isAktif').prop('checked', true);
                    }
                    else {
                        $('#isAktif').prop('checked', false);
                    }
                    disableForm('thisForm');
                    $("#btn-submit").prop('disabled', true);
                    $("#btn-batal").prop('disabled', true);
                    // set aksi
                    $('#aksi').val('');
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
                    url: "<?php echo site_url('master/mst_unit/search') ?>",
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
            window.location.href = "<?php echo site_url('master/mst_unit'); ?>"; 
        });

        $(document).on('click', '#tblHasilCariPegawai tr', function () {
            var $tr = $(this)
            var data = $tblHasilCariPegawai.row($tr).data();
            if (data) {
                $('#kodePegawai').val(data.KODE);
                $('#namaPegawai').val(data.NAMA);
                $('#mdlCariPegawai').modal('hide');
            }
        });

        $(function() {
            $('#datePickerSK').datetimepicker({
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