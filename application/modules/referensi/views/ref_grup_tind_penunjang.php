<h4>Manajemen Grup Tindakan Penunjang</h4>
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
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('348','A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('348','E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('348','D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" method="post" id="formGrupTindakan" action="<?php echo site_url('referensi/ref_grup_tind_penunjang/save'); ?>">
<div class="row-fluid">
	<div class="control-group">
		<label class="control-label" for="inputKode">Kode Grup Tindakan Penunjang</label>
		<div class="controls">
			<input type="hidden" id="aksi" name="aksi" disabled>
			<input type="text" id="inputKode" name="kode" placeholder="" disabled required><i class="icon-asterisk"></i>
		</div>
	</div>
    <div class="control-group">
        <label class="control-label" for="inputNama">Nama</label>
        <div class="controls">
            <input type="text" id="inputNama" name="nama" placeholder="" disabled>
        </div>
	</div>
	<div class="control-group">
		<label class="control-label" for="kodeProduk">Kode Produk</label>
		<div class="controls">
			<input type="hidden" name="kodeProduk" id="inputKodeProduk" data-placeholder="Ketik produk..." style="max-width: 220px;"/>
		</div>
	</div>
	<div class="control-group" id="dropdownInstalasi">
        <label class="control-label" for="inputDeskripsi">Instalasi</label>
        <div class="controls">
            <?php showDropdownInstalasi(); ?>
        </div>
     </div>
    <div class="control-group">
        <label class="control-label" for="isAktif">Aktif?</label>
        <div class="controls">
			<input type="checkbox" id="inputIsAktif" name="isAktif" onChange="setCheckValue(this)">
        </div>
    </div>
	<div class="control-group">
        <div class="controls">
			<button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
			<button type="button" class="btn" id="btn-reset" disabled>Reset</button>
			<button type="button" class="btn btn-danger" id="btn-batal" disabled>Batal</button>
        </div>
	</div>
</div>
</form>

<div class="bs-docs-example">
    <input class="input-medium" id="kataKunci" placeholder="Cari grup tindakan penunjang" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>Kode Grup Tindakan Penunjang</th>
                <th>Nama</th>
				<th>Kode Produk</th>
				<th>Nama Unit Instalasi</th>
                <th>Aktif?</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($grup_tindakan)) {
				foreach ($grup_tindakan->result() as $row) {
                    if ($row->RGTPEN_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
                    echo '<tr id="' . $row->RGTPEN_KODE . '" class="value">';
                    echo '<td>' . $row->RGTPEN_KODE . '</td>';
                    echo '<td>' . $row->RGTPEN_NAMA . '</td>';
					echo '<td>' . $row->MST_PRODUK_MPRO_KODE . '</td>';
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
            optionsForRows : [20,50,100],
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
            enableForm('formGrupTindakan');
			clearForm('formGrupTindakan');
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
                enableForm('formGrupTindakan');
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
                        url: "<?php echo site_url('referensi/ref_grup_tind_penunjang/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('referensi/ref_grup_tind_penunjang'); ?>";
                        }
                    });
                }
            }
        });
        
        $(document).on("click", "button#btn-reset", function() {
			clearForm('formGrupTindakan');
        });
        
        $(document).on("click", "button#btn-batal", function() {
			clearForm('formGrupTindakan');
			disableForm('formGrupTindakan');
            // reset aksi
            $('#aksi').val('');
        });
		
        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
			disableForm('formGrupTindakan');
			$("#btn-submit").prop('disabled', true);
			$("#btn-reset").prop('disabled', true);
			$("#btn-batal").prop('disabled', true);
			// set aksi
			$('#aksi').val('');
			
            $.ajax({
                type: "post",
                url: "<?php echo site_url('referensi/ref_grup_tind_penunjang/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id);
                    $('#inputNama').val(str['nama']);
					$('#inputKodeProduk').select2('data',{id:str['mpro_kode'],text:str['mpro_nama']});
					$('#instalasi').val(str['mins_kode']);
                    if(str['isaktif'] == '1'){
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
                    url: "<?php echo site_url('referensi/ref_grup_tind_penunjang/search') ?>",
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
            window.location.href = "<?php echo site_url('referensi/ref_grup_tind_penunjang'); ?>"; 
        });
			
		$(document).on("keydown", "input,select,textarea", function(event) {
			if(event.keyCode == 13){
				var formInput = $('#formGrupTindakan').find('input,select,textarea');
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
		var elmSelect2 = $("div[id^='s2id']");
        if (elmSelect2.length) {
            elmSelect2.each(function() {
                $(this).select2('enable');
            });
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
	$(document).ready(function(){
		$('#inputKodeProduk').select2(
			{
				minimumInputLength: 2,
				ajax: {
					url: "<?php echo site_url('referensi/ref_grup_tind_penunjang/cariProduk'); ?>",
					dataType: 'json',
					data: function(term, page) {
						return {
							q: term
						};
					},
					results: function(data, page) {
						return {results: data};
					}
				}
			}
		);
	});
	

    window.onload = disableForm('formGrupTindakan');
</script>
