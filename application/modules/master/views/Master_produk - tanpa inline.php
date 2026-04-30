<h4>Manajemen Master Produk</h4>
<?php
$success = $this->session->flashdata('success');
$error   = $this->session->flashdata('error');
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

<form class="well form-horizontal" name="produk" method="post" id="formPekerjaan" action="<?php echo site_url('master/mst_produk/save'); ?>">
	<div class="control-group">
        <label class="control-label" for="inputKode">Kode</label>
        <div class="controls">
            <input type="hidden" id="aksi" name="aksi" disabled>
            <input type="text" id="inputKode" name="kode" placeholder="" disabled required><i class="icon-asterisk"></i>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="inputNama">Nama</label>
        <div class="controls">
            <input type="text" id="inputNama" name="nama" placeholder="" disabled required><i class="icon-asterisk"></i>
        </div>
    </div>
     <div class="control-group">
        <label class="control-label" for="inputParent">Parent</label>
        <div class="controls">
        	<?php showDropdownProduk(); ?><i class="icon-asterisk"></i>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="isAktif">Aktif</label>
        <div class="controls">
            <input type="radio" name="isAktif" id="IsAktif" disabled value="1" checked/>Ya
            <input type="radio" name="isAktif" id="IsNonAktif" disabled value="0"/>Tidak
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="isGeneral">General</label>
        <div class="controls">
            <input type="radio" name="isGeneral" id="IsGeneral" disabled value="1" checked/>Ya
            <input type="radio" name="isGeneral" id="IsNonGeneral" disabled value="0"/>Tidak
        </div>
    </div>
    <div class="control-group">
         <label class="control-label" for="inputDeskripsi">Kategori Pelayanan</label>
         <div class="controls">
            <?php showDropdownKategori(); ?>
         </div>
    </div>
<div class="control-group">
        <div class="controls">
            <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
            <button type="reset" class="btn" id="btn-reset" disabled>Reset</button>
            <button type="reset" class="btn btn-danger" id="btn-batal" onclick="nonaktif('');"   disabled>Batal</button>
        </div>
    </div>
</form>

<div class="bs-docs-example">
    <input class="input-medium" id="kataKunci" placeholder="Cari Produk" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Parent</th>
                <th>Aktif?</th>
                <th>Kategori</th>
            </tr>
        </thead>
        <tbody>
            <?php			
			
			if (!function_exists('writeArrayTree')) {
				function writeArrayTree($mainArr, $subArr, $lvl, $parent) {
					for($i=0; $i<sizeof($subArr); $i++){
						if($subArr[$i]['parent'] == $parent){
							$tab='';
							for($j=1; $j<$lvl; $j++){
								$tab = $tab.'&nbsp;&nbsp;&nbsp;&nbsp;';
							}
							
							if ($subArr[$i]['aktif'] == 0) {
								$isaktif = '<span class="label label-important">Nonaktif</span>';
							} else {
								$isaktif = '<span class="label label-success">Aktif</span>';
							}
							
							echo '<tr id="' . $subArr[$i]['kode'] . '" class="value color'.$lvl.'">';
							echo '<td>' . $tab . $subArr[$i]['kode'] . '</td>';
							echo '<td>' . $tab . $subArr[$i]['nama'] . '</td>';
							echo '<td>' . $subArr[$i]['parent'] . '</td>';
							echo '<td>' . $isaktif . '</td>';
							echo '<td>' . $subArr[$i]['kategori'] . '</td>';
							echo '</tr>';
							
							$childArr = getChildArray($mainArr,$subArr[$i]['kode']);
							if(sizeof($childArr) > 0){
								writeArrayTree($mainArr, $childArr, $lvl+1, $subArr[$i]['kode']);
							}
						}
					}
				}
			}
			
            if (!empty($produk)) {
				$idx = 0;
				$arrInst = array();
				
                while ($row = oci_fetch_array($produk, OCI_RETURN_LOBS)){
					$parent = !empty($row['MPRO_PARENT']) ? $row['MPRO_PARENT'] : ' ';
					$isi = array( 
						'kode' => $row['MPRO_KODE'],
						'nama' => $row['MPRO_NAMA'],
						'parent' => $parent,
						'kategori' => $row['RKPL_NAMA'],
						'aktif' => $row['MPRO_ISAKTIF']
					);
					$arrInst[$idx] = $isi;
					$idx++;
				}
				writeArrayTree($arrInst,$arrInst,1,' ');
            }
            
            ?>
        </tbody>
    </table>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        
		//AKSI PAGINATION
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
        
		//AKSI BUTTON TAMBAH
        $(document).on("click", "button#btn-tambah", function() {
            enableForm('formPekerjaan');
            clearForm('formPekerjaan');
			$('#inputKode').prop('readonly', false);
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            $('#aksi').val('create');
        });
        
		//AKSI BUTTON UBAH
        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan diubah');
            } 
			else {
                enableForm('formPekerjaan');
				$('#inputKode').prop('readonly', true);
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);               
                $('#aksi').val('update');
            }
        });
		
		//AKSI BUTTON HAPUS
        $(document).on("click", "button#btn-hapus", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan dihapus');
            } 
			else {
                var kode = $("#inputKode").val();
                confirm = confirm('anda yakin ingin menghapus data ini?');
                if(confirm == true) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id: kode},
                        url: "<?php echo site_url('master/mst_produk/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/mst_produk'); ?>";
                        }
                    });
                }
            }
        });
		
		//AKSI TR EDIT
        $(document).on('click', 'tr.value',function() {
		
            var id = $(this).attr('id');
		    $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_produk/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
					disableForm('formPekerjaan');
					$("#btn-submit").prop('disabled', true);
					$("#btn-reset").prop('disabled', true);
					$("#btn-batal").prop('disabled', true); 
                    $('#inputKode').val(id);
                    $('#inputNama').val(str['nama']);
                    $('#inputParent').val(str['parent']);
                    if(str.isaktif == 1) {
                        $('#IsAktif').prop('checked', true);
                        $('#IsNonAktif').prop('checked', false);
                    }
                    else {
                        $('#IsNonAktif').prop('checked', true);
                        $('#IsAktif').prop('checked', false);
                    }
					if(str.isgeneral == 1) {
                        $('#IsGeneral').prop('checked', true);
                        $('#IsNonGeneral').prop('checked', false);
                    }
                    else {
                        $('#IsNonGeneral').prop('checked', true);
                        $('#IsGeneral').prop('checked', false);
                    }
                    $('#produk').val(str['produk']);
                }
            });
        });
        
		//AKSI BUTTON SEARCH
        $(document).on('click', '#search', function () {
            var key = $('#kataKunci').val();
            if(!key.length) {
                alert('Kata kunci pencarian harap diisi..');
                return false
            } 
			else {
                $.ajax({
                    url: "<?php echo site_url('master/mst_produk/search') ?>",
                    type: 'post',
                    data: {key : key},
                    success: function(html) {
                        $(".value").empty();
                        $("#list-data").append(html);
                    }
                });
            }
        });
        
		//AKSI BUTTON REFRESH
        $(document).on('click', '#refresh', function() {
            window.location.href = "<?php echo site_url('master/mst_produk'); ?>"; 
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
    
	//AKSI CLEARFORM    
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

    window.onload = disableForm('formPekerjaan');
</script>

<script type="text/javascript">

	function nonaktif(){
		disableForm('formPekerjaan');
	}
   
   //AKSI RESET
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
   
   //AKSI FUNGSI ENTER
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