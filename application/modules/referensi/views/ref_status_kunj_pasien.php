<h4>Tambah/Ubah Status Kunjungan Pasien</h4>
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
<!--
<div class="btn-group">
    <button class="btn btn-primary" type="button" id="btn-tambah"><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah"><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus"><i class="icon-trash"></i> Hapus</button>
</div>
//-->
<form class="well form-horizontal" name="produk" method="post" id="formPekerjaan" action="<?php echo site_url('referensi/ref_status_kunj_pasien/save'); ?>">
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
			<label class="control-label" for="inputNama">Kategori Status</label>
			<div class="controls">
				<select name="kategoristatus" id="inputKategoriStatus">
					<option value="0" selected>...</option>
					<option value="1">Registrasi</option>
					<option value="2">Pelayanan</option>
					<option value="3">Pembayaran</option>
					<option value="4">Keringanan</option>
					<option value="5">Piutang</option>
				</select>
				<i class="icon-asterisk"></i>
			</div>
		</div>
	</div>
	<div class="span6">
		<div class="control-group">
			<label class="control-label" for="inputNama">Nama Status</label>
			<div class="controls">
				<input type="text" id="inputNamaStatus" name="namastatus" placeholder="" disabled required><i class="icon-asterisk"></i>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="isAktif">Aktif</label>
			<div class="controls">
				<input type="radio" name="isAktif" id="isAktif" disabled value="1"/>Ya
				<input type="radio" name="isAktif" id="isNonAktif" disabled value="0"/>Tidak
			</div>
		</div>
	</div>
<!--	
    <div class="row-fluid">
        <div class="offset5">
            <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
            <button type="reset" class="btn" id="btn-reset" disabled>Reset</button>
            <button type="reset" class="btn btn-danger" id="btn-batal" onclick="nonaktif('');"   disabled>Batal</button>
        </div>
    </div>
//-->
</div>	
</form>
      
<div class="bs-docs-example">
    <input class="input-medium" id="kataKunci" placeholder="Cari Nama Status" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Kategori</th>
                <th>Nama Status</th>
                <th>Aktif</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($statuskunjpasien)) {
                //while ($row = oci_fetch_array($statuskunjpasien, OCI_RETURN_LOBS)) {
				foreach ($statuskunjpasien->result() as $row) {
                    if ($row->RSKPAS_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
					if($row->RSKPAS_KATEGORI == ''){
						$kategoristatus = '';
					}
					if($row->RSKPAS_KATEGORI == '0'){
						$kategoristatus = '';
					}
					elseif($row->RSKPAS_KATEGORI == '1'){
						$kategoristatus = 'Registrasi';
					}
					elseif($row->RSKPAS_KATEGORI == '2'){
						$kategoristatus = 'Pelayanan';
					}
					elseif($row->RSKPAS_KATEGORI == '3'){
						$kategoristatus = 'Pembayaran';
					}
					elseif($row->RSKPAS_KATEGORI == '4'){
						$kategoristatus = 'Keringanan';
					}
					elseif($row->RSKPAS_KATEGORI == '5'){
						$kategoristatus = 'Piutang';
					}
                    echo '<tr id="' . $row->RSKPAS_KODE . '" class="value">';
                    echo '<td>' . $row->RSKPAS_KODE . '</td>';
                    echo '<td>' . $kategoristatus. '</td>';
					echo '<td>' . $row->RSKPAS_NAMA . '</td>';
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
        
		//AKSI PAGINASI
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
         
		//AKSI BUTTON TAMBAH
        $(document).on("click", "button#btn-tambah", function() {
            clearForm('formPekerjaan');
			enableForm('formPekerjaan');
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
			$('#inputKode').prop('readonly', false);
            $('#aksi').val('create');
        });
        
		//AKSI BUTTON UBAH
        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('formPekerjaan');
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);
				$("#inputKode").prop('readonly',true);
                $('#aksi').val('update');
            }
        });
		
        //AKSI BUTTON HAPUS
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
                        url: "<?php echo site_url('referensi/ref_status_kunj_pasien/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('referensi/ref_status_kunj_pasien'); ?>";
                        }
                    });
                }
            }
        });
		
		//AKSI EDIT TR
        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
		    $.ajax({
                type: "post",
                url: "<?php echo site_url('referensi/ref_status_kunj_pasien/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id);
                    $('#inputKategoriStatus').val(str['kategoristatus']);
					$('#inputNamaStatus').val(str['namastatus']);

                    if(str.isaktif == 1) {
                        $('#isAktif').prop('checked', true);
						$('#isNonAktif').prop('checked', false);
                    }
                    else {
						$('#isAktif').prop('checked', false);
                        $('#isNonAktif').prop('checked', true);
                    }
                }
            });
        });
        
		//AKSI PENCARIAN
        $(document).on('click', '#search', function () {
            var key = $('#kataKunci').val();
            if(!key.length) {
                alert('Kata kunci pencarian harap diisi..');
                return false
            } else {
                $.ajax({
                    url: "<?php echo site_url('referensi/ref_status_kunj_pasien/search') ?>",
                    type: 'post',
                    data: {key : key},
                    success: function(html) {
                        $(".value").empty();
                        $("#list-data").append(html);
                    }
                });
            }
        });
        
		//AKSI BOTTON REFRESH
        $(document).on('click', '#refresh', function() {
            window.location.href = "<?php echo site_url('referensi/ref_status_kunj_pasien'); ?>"; 
        });
    });
</script>

<script type="text/javascript">
	
	//AKSI DISABLE FORM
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
	
	//AKSI ENABLE FORM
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
    
	//AKSI CLEAR FORM    
    function clearForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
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
	
    window.onload = disableForm('formPekerjaan');
</script>

<script type="text/javascript">

	function nonaktif(){
		disableForm('formPekerjaan');
	}
   
   //AKSI RESET FROM
   function resetForm(produk){
       var myForm = document.getElementById(myFormId);

       for (var i = 0; i < myForm.elements.length; i++)
       {
           if ('submit' != myForm.elements[i].type && 'reset' != myForm.elements[i].type)
           {
               myForm.elements[i].checked = false;
               myForm.elements[i].value = '';
               myForm.elements[i].selectedIndex = 0;
           }
       }
   }
   
</script>

<script type="text/javascript">
	
	//ASKSI FUNGSI ENTER
	$(document).on("keydown", "input,select,textarea", function(event) {
		if(event.keyCode == 13){
			var formInput = $('#formPekerjaan').find('input,select,textarea');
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
</script>