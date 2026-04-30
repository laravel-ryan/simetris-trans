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
<style>
.table a{
	color: #000000;
	text-decoration: none;
	font-style: normal;
}
.table a:hover{
	color: #0000FF;
	text-decoration: none;
	font-style: normal;
}
.color1{
	background-color:#9999FF;
}
.color2{
	background-color:#AAAAFF;
}
.color3{
	background-color:#CCCCFF;
}
.color4{
	background-color:#EEEEFF;
}
.color5{
	background-color:#FFFFFF;
}
.height304{
	min-height:304px !important;
}
</style>
<div class="btn-group">
    <button class="btn btn-primary" type="button" id="btn-tambah"><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah"><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus"><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" name="produk" method="post" id="formProduk" action="<?php echo site_url('master/mst_produk/save'); ?>">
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
         <label class="control-label" for="inputDeskripsi">Kategori Pelayanan</label>
         <div class="controls">
            <?php showDropdownKategori(); ?><i class="icon-asterisk"></i>
         </div>
    </div>
     <div class="control-group">
        <label class="control-label" for="inputParent">Parent</label>
        <div class="controls">
        	<?php showDropdownProduk(); ?>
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
        <label class="control-label" for="tindakan">Kategori Tindakan</label>
        <div class="controls">
        	<?php showDropdownTindakan(); ?>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="isGroup">Group</label>
        <div class="controls">
            <input type="radio" name="isGroup" id="IsGroup" disabled value="1" checked/>Ya
            <input type="radio" name="isGroup" id="IsNotGroup" disabled value="0"/>Tidak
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

<div class="row-fluid">
<div class="bs-docs-example span4 height304">
<h4>Kategori Pelayanan</h4>
	<table id="listPelayanan" class="table table-striped table-bordered table-hover" style="cursor: pointer;">
		<thead>
			<tr>
				<th>Kode</th>
				<th>Nama</th>
			</tr>
		</thead>
		<tbody>
			<?php
				if (!empty($kategoriPly)) {
					while ($row = oci_fetch_array($kategoriPly, OCI_RETURN_LOBS)){
						echo '<tr id="' . $row['RKPL_KODE'] . '" class="valuePly" onClick="getProdukPly(' . $row['RKPL_KODE'] . ')">';
						echo '<td>' . $row['RKPL_KODE'] . '</td>';
						echo '<td>' . $row['RKPL_NAMA'] . '</td>';
						echo '</tr>';
					}
				}
			?>
		</tbody>
	</table>
	<form id="formPelayanan" method="post" action="<?php echo site_url("master/mst_produk/get_produk_by_ply"); ?>">
		<input type="hidden" name="idPelayanan" id="idPelayanan" value="">
	</form>
</div>
<div class="bs-docs-example span8">
	<form id="formCari" method="post" action="<?php echo site_url("master/mst_produk/search"); ?>">
		<input class="input-medium" id="kataKunci" placeholder="Cari Nama Produk" type="text" name="key">
		<button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
		<button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
	</form>
		<?php 
		if (!empty($produk)) {
			echo '<table id="list-data" class="table table-bordered table-hover" style="cursor: pointer;">';
		} else {
			echo '<table id="list-data" class="table table-striped table-bordered table-hover" style="cursor: pointer;">';
		} 
		?>
			<thead>
				<tr>
					<th>Kode</th>
					<th>Nama</th>
					<th>Aktif?</th>
					<th>Kategori Pelayanan</th>
					<th>Kategori Tindakan</th>
				</tr>
			</thead>
			<tbody>
				<?php			
				
				if (!empty($produk)) {
					$idx = 0;
					$arrInst = array();
					while ($row = oci_fetch_array($produk, OCI_RETURN_LOBS)){
						$isi = array( 
							'kode' => $row['MPRO_KODE'],
							'nama' => $row['MPRO_NAMA'],
							'parent' => !empty($row['MPRO_PARENT']) ? $row['MPRO_PARENT'] : ' ',
							'pelayanan' => $row['RKPL_NAMA'],
							'kodepelayanan' => $row['REF_KATEGORI_PLY_RKPL_KODE'],
							'tindakan' => !empty($row['RKTIND_NAMA']) ? $row['RKTIND_NAMA'] : ' ',
							'kodetindakan' => !empty($row['MPRO_RKTIND_KODE']) ? $row['MPRO_RKTIND_KODE'] : ' ',
							'aktif' => $row['MPRO_ISAKTIF']
						);
						$arrInst[$idx] = $isi;
						$idx++;
					}
					writeArrayTreeProduk($arrInst,$arrInst,1,' ');
				}
				
				if (!empty($cari)) {
					while ($row = oci_fetch_array($cari, OCI_RETURN_LOBS)){
						$isi = array( 
							'kode' => $row['MPRO_KODE'],
							'nama' => $row['MPRO_NAMA'],
							'parent' => !empty($row['MPRO_PARENT']) ? $row['MPRO_PARENT'] : ' ',
							'pelayanan' => $row['RKPL_NAMA'],
							'kodepelayanan' => $row['REF_KATEGORI_PLY_RKPL_KODE'],
							'tindakan' => !empty($row['RKTIND_NAMA']) ? $row['RKTIND_NAMA'] : ' ',
							'kodetindakan' => !empty($row['MPRO_RKTIND_KODE']) ? $row['MPRO_RKTIND_KODE'] : ' ',
							'aktif' => $row['MPRO_ISAKTIF']
						);
						
						if ($isi['aktif'] == 0) {
							$isaktif = '<span class="label label-important">Nonaktif</span>';
						} else {
							$isaktif = '<span class="label label-success">Aktif</span>';
						}
						
						echo '<tr id="' . $isi['kode'] . '" class="value">';
						echo '<td>' . $isi['kode'] . '</td>';
						echo '<td>' . '<a href="#" name="nama" data-name="nama" data-type="text" data-pk="' . $isi['kode'] . '" data-url="'.site_url("master/mst_produk/saveData")
							.'" data-original-title="nama produk">' . $isi['nama'] . '</a></td>';
						echo '<td><a href="#" name="aktif" data-name="aktif" data-type="select" data-pk="' . $isi['kode'] . '" data-url="'.site_url("master/mst_produk/saveData")
							.'" data-value="' . $isi['aktif'] . '" data-original-title="Aktif?">' . $isaktif . '</a></td>';
						echo '<td><a href="#" name="pelayanan" data-name="pelayanan" data-type="select" data-pk="' . $isi['kode'] . '" data-url="'.site_url("master/mst_produk/saveData")
							.'" data-value="' . $isi['kodepelayanan'] . '" data-original-title="pelayanan">' . $isi['pelayanan'] . '</a></td>';
						echo '<td><a href="#" name="tindakan" data-name="tindakan" data-type="select" data-pk="' . $isi['kode'] . '" data-url="'.site_url("master/mst_produk/saveData")
							.'" data-value="' . $isi['kodetindakan'] . '" data-original-title="tindakan">' . $isi['tindakan'] . '</a></td>';
						echo '</tr>';
						
					}
				}
				
				?>
			</tbody>
		</table>
	</div>
</div>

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
</script>

<script type="text/javascript">

    window.onload = disableForm('formProduk');
		
    $(document).ready(function() {
		
		//AKSI EDIT INLINE
		$.fn.editable.defaults.mode = 'inline';
		
		//EDIT NAMA
        $('a[name=nama]').editable({
			showbuttons: false
		});
		
		//EDIT AKTIF?
		$('a[name=aktif]').editable({
			showbuttons: false,
			source: [
				{value: 0, text: 'Nonaktif'},
				{value: 1, text: 'Aktif'}
			],
			display: function(value, sourceData) {
				elem = $.grep(sourceData, function(o){return o.value == value;});
				if(elem.length) {    
					if(elem[0].value == '1'){
						$(this).html('<span class="label label-success">Aktif</span>'); 
					}else {
						$(this).html('<span class="label label-important">Nonaktif</span>'); 
					}
				} else {
					$(this).empty(); 
				}
			}   
		});   
		
		//EDIT PELAYANAN
		$('a[name=pelayanan]').editable({
			showbuttons: false,
			source: function(){
				var result;
				$.ajax
				({
					type: 'post',
					url: "<?php echo site_url('master/mst_produk/getKategoriPelayanan'); ?>",
					global:false,
					async: false,
                    dataType: 'json',
					success: function(str) {
						result = str;
					}
				});		
				return result;	
			},
			display: function(value, sourceData) {
				elem = $.grep(sourceData, function(o){return o.value == value;});
				if(elem.length) {    
					$(this).text(elem[0].text);
				} else {
					$(this).empty(); 
				}
			}   
		});    
		
		//EDIT TINDAKAN
		$('a[name=tindakan]').editable({
			showbuttons: false,
			source: function(){
				var result;
				$.ajax
				({
					type: 'post',
					url: "<?php echo site_url('master/mst_produk/getKlasifikasiTindakan'); ?>",
					global:false,
					async: false,
                    dataType: 'json',
					success: function(str) {
						result = str;
					}
				});		
				return result;	
			},
			display: function(value, sourceData) {
				elem = $.grep(sourceData, function(o){return o.value == value;});
				if(elem.length) {    
					$(this).text(elem[0].text);
				} else {
					$(this).empty(); 
				}
			}   
		});   
		
		//EDIT GROUP
		$('a[name=group]').editable({
			showbuttons: false,
			source: [
				{value: 0, text: 'Tidak'},
				{value: 1, text: 'Ya'}
			],
			display: function(value, sourceData) {
				elem = $.grep(sourceData, function(o){return o.value == value;});
				if(elem.length) {    
					if(elem[0].value == '1'){
						$(this).html('<span class="label label-success">Ya</span>'); 
					}else {
						$(this).html('<span class="label label-important">Tidak</span>'); 
					}
				} else {
					$(this).empty(); 
				}
			}   
		});    
        
		//AKSI PAGINATION LIST PRODUK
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
        
		//AKSI PAGINATION KATEGORI PELAYANAN
        var options2 = {
            optionsForRows : [],
            rowsPerPage : 6,
            firstArrow : (new Image()).src="<?php echo base_url('assets/img/firstBlue.gif'); ?>",
            prevArrow : (new Image()).src="<?php echo base_url('assets/img/prevBlue.gif'); ?>",
            lastArrow : (new Image()).src="<?php echo base_url('assets/img/lastBlue.gif'); ?>",
            nextArrow : (new Image()).src="<?php echo base_url('assets/img/nextBlue.gif'); ?>",
            topNav : false
        }
        $('table#listPelayanan').tablePagination(options2);
        
		//AKSI BUTTON TAMBAH
        $(document).on("click", "button#btn-tambah", function() {
            enableForm('formProduk');
            clearForm('formProduk');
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
                enableForm('formProduk');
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
					disableForm('formProduk');
					$("#btn-submit").prop('disabled', true);
					$("#btn-reset").prop('disabled', true);
					$("#btn-batal").prop('disabled', true); 
                    $('#inputKode').val(id);
                    $('#inputNama').val(str['nama']);
                    $('#inputParent').val(str['parent']);
                    $('#pelayanan').val(str['pelayanan']);
                    $('#tindakan').val(str['tindakan']);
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
					if(str.group == 1) {
                        $('#IsGroup').prop('checked', true);
                        $('#IsNotGroup').prop('checked', false);
                    }
                    else {
                        $('#IsNotGroup').prop('checked', true);
                        $('#IsGroup').prop('checked', false);
                    }
                }
            });
        });
        
		//AKSI BUTTON SEARCH
        $(document).on('click', '#search', function () {
            var key = $('#kataKunci').val();
            if(!key.length) {
                alert('Kata kunci pencarian harap diisi..');
				$('#kataKunci').focus();
                return false;
            }
        });
        
		//AKSI BUTTON REFRESH
        $(document).on('click', '#refresh', function() {
            window.location.href = "<?php echo site_url('master/mst_produk'); ?>"; 
        });
    });
</script>

<script type="text/javascript">

	//AKSI TR KATEGORI PELAYANAN
	function getProdukPly(id) {
		$('#idPelayanan').val(id);
		$('#formPelayanan').submit();
	}
	
	function nonaktif(){
		disableForm('formProduk');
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
   
</script>