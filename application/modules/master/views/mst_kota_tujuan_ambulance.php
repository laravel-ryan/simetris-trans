<h4>Master Kota Tujuan Ambulance</h4>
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
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('1921','A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('1921','E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('1921','D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" name="produk" method="post" id="formKotaTujuanAmbulance" action="<?php echo site_url('master/mst_kota_tujuan_ambulance/save'); ?>">

<div class="row-fluid">
	<div class="span6">
		<div class="control-group">
	        <label class="control-label" for="inputKode">Kode</label>
	        <div class="controls">
	            <input type="hidden" id="aksi" name="aksi" disabled> 
                 <?php  
                 
                      echo '<input type="text" id="inputKode" name="kode" placeholder="" disabled required value="'. $lastcode .'"><i class="icon-asterisk"></i> '; 
                 ?>
	        </div>
	    </div>
	    <div class="control-group">
	        <label class="control-label" for="inputNamaTujuan">Nama Tujuan</label>
	        <div class="controls">
	            <input type="text" id="inputNamaTujuan" name="namatujuan" placeholder="" disabled required><i class="icon-asterisk"></i>
	        </div>
	    </div>
	    <div class="control-group">
	    	<label class="control-label" for="inputKotaKab">Kota / Kab.</label>
	        <div class="controls">
				<select name="kotakab" id="inputKotaKab" style="width:215px">
					<?php
					echo '<option value=" ">...</option>';
					foreach ($list_kotakab->result() as $row) {
						echo '<option value="'.$row->RKO_KODE.'">'.$row->RKO_NAMA.'</option>';
					}
					?>
				</select>
	        </div>
	    </div> 
	    <div class="control-group">
	    	<label class="control-label" for="inputKecamatan">Kecamatan</label>
	        <div class="controls">
				<select name="kecamatan" id="inputKecamatan" style="width:215px">
					<?php
					echo '<option value=" ">...</option>';
					foreach ($list_kecamatan->result() as $row) {
						echo '<option value="'.$row->RKC_KODE.'">'.$row->RKC_NAMA.'</option>';
					}
					?>
				</select>
	        </div>
	    </div>
    </div>


    
	<div class="span6">
	    <div class="control-group">
	        <label class="control-label" for="isDalamKota">Dalam Kota</label>
	        <div class="controls">
	        	<input type="checkbox" name="dalamkota" id="isDalamKota" disabled>
	        </div>
	    </div>
 

	    <div class="control-group">
	        <label class="control-label" for="inputJumlahKm">Jumlah (KM)</label>
	        <div class="controls">
	            <input number class="allow_numeric"  id="inputJumlahKm" name="jumlahkm"  placeholder="" disabled required><i class="icon-asterisk"></i>
	        </div>
	    </div>
	    <div class="control-group">
	        <label class="control-label" for="isAktif">Aktif</label>
	        <div class="controls">
	        	<input type="checkbox" name="aktif" id="isAktif" disabled>
	        </div>
	    </div> 
    </div>
    </div>


<div class="row-fluid">
	<div class="offset2">
		
    <div class="control-group">
        <div class="controls">
            <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
            <button type="reset" class="btn" id="btn-reset" disabled>Reset</button>
            <button type="reset" class="btn btn-danger" id="btn-batal" onclick="nonaktif('');"   disabled>Batal</button>
        </div>
    </div>
	</div>
</div>

</form>
    
    
	
<div class="bs-docs-example"><!-- 
    <input class="input-medium" id="kataKunci" placeholder="Cari Cara Masuk" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button> -->
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Tujuan</th>
                <th>Kota/Kab.</th>
                <td>Kecamatan</td>
                <td>Dalam Kota</td>
                <td>Jumlah (KM)</td>
                <td>Aktif</td>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($list_kotatujuanambulance)) {
                foreach ($list_kotatujuanambulance->result() as $row) {
                    if ($row->MKTAMBUL_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    } 

                    if ($row->MKTAMBUL_IS_DLM_KOTA == 0) {
                        $isdalamkota = '<span class="label label-important">Tidak</span>';
                    } else {
                        $isdalamkota = '<span class="label label-success">Ya</span>';
                    } 

                echo '<tr id="' . $row->MKTAMBUL_KODE . '" class="value">';
                echo '<td>' . $row->MKTAMBUL_KODE . '</td>';
                echo '<td>' . $row->MKTAMBUL_NAMA_TUJUAN . '</td>';
                echo '<td>' . $row->RKO_NAMA . '</td>';
                echo '<td>' . $row->RKC_NAMA . '</td>';
                echo '<td>' . $isdalamkota . '</td>';
                echo '<td>' . $row->MKTAMBUL_JML_KM . '</td>';
				echo '<td>' . $isaktif . '</td>'; 
				echo '</tr>';

                    echo '</tr>';
                }
            }
            ?>
        </tbody>
    </table>
</div>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="loading-notif" class="label label-important">Menyimpan</span>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        enableForm('formKotaTujuanAmbulance');
        $("#btn-submit").prop('disabled', false);
        $("#btn-reset").prop('disabled', false);
        $("#btn-batal").prop('disabled', false);
        $('#aksi').val('create');
        
      
        $('table#list-data').dataTable().fnDestroy();
        $('table#list-data').dataTable({
            "aLengthMenu": [[5, 10, 25, 50, 100], [5, 10, 25, 50, 100]],
            "sDom": "<'row-fluid'<'span6'l><'span6'f>r>t<'row-fluid'<'span6'i><'span6'p>>",
            "sPaginationType": "full_numbers",
            "iDisplayLength": 10,
            "sWrapper": "dataTables_wrapper form-inline",
        });
 
            
        $(document).on("click", "button#btn-tambah", function() {
           $("#inputKode").prop('readonly', true);
            window.location.href=window.location.href.replace('#','');
            // remove disabled properties
            enableForm('formKotaTujuanAmbulance');
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            $('#aksi').val('create');
            showDropdownRefRuangJS();
        });

    //    function getLastCode() {  
	// 	    $.ajax({
    //             type: "GET",
    //             url: "<?php echo site_url('master/mst_kota_tujuan_ambulance/get_last_code'); ?>", 
    //             dataType: 'json',
    //             success: function (data){ 
    //                 $("#inputCode").val(data.kode);
    //             }
    //         });
    //     };



        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('formKotaTujuanAmbulance');
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);
                $("#inputKode").prop('readonly', true);
                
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
                        url: "<?php echo site_url('master/mst_kota_tujuan_ambulance/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/mst_kota_tujuan_ambulance'); ?>";
                        }
                    });
                }
            }
        });
		
		var current={};
		current.kecamatan="";

        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
			disableForm('formKotaTujuanAmbulance');
			$("#btn-submit").prop('disabled', true);
			$("#btn-reset").prop('disabled', true);
			$("#btn-batal").prop('disabled', true);
			// set aksi
			$('#aksi').val('');
		    $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_kota_tujuan_ambulance/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id);
                    $('#inputNamaTujuan').val(str['namatujuan']);
                    $('#inputKotaKab').val(str['kotakabkode']).change(); 
                    $('#inputKecamatan').val(str['kecamatankode']).change(); 
					current.kecamatan=str['kecamatankode'];
					 
                   if(str.isdalamkota == 1) {
                        $('#isDalamKota').prop('checked',true);
                    } else {
                        if($('#isDalamKota').attr('checked',true))
                            $('#isDalamKota').prop('checked',false);
                    }
                         
                    $('#inputJumlahKm').val(str['jumlahkm']); 

                   if(str.isaktif == 1) {
                        $('#isAktif').prop('checked',true);
                    } else {
                        if($('#isAktif').attr('checked',true))
                            $('#isAktif').prop('checked',false);
                    }
                }
            });
        });
        
        $("#inputKotaKab").on('change',function() { 
            var kabupaten = $(this).val(); 
            var kecamatan =current.kecamatan;
		    $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_kota_tujuan_ambulance/get_kecamatan_by_kabupaten'); ?>",
                data: {kabupaten : kabupaten,kecamatan:kecamatan},
                dataType: 'json',
                success: function (html){
                    $("#inputKecamatan").html(html.option);
                    // $("#inputKecamatan").val(current.kecamatan); 
                     $("#inputKecamatan").select2("val",current.kecamatan);
                    //$("#inputKecamatan").select2({
                    //	data:datalist
                    //})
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
                    url: "<?php echo site_url('master/mst_kota_tujuan_ambulance/search') ?>",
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
            window.location.href = "<?php echo site_url('master/mst_kota_tujuan_ambulance'); ?>"; 
        });

          
        $(document).on('click', '#btn-reset', function() { 
            $("#formKotaTujuanAmbulance select").val("").change();
        });

        
        $('#inputKotaKab').select2(); 
        $('#inputKecamatan').select2();          
        //*
        $(".allow_numeric").keypress(function (event) {
                return isNumber(event, this)
        });

                // THE SCRIPT THAT CHECKS IF THE KEY PRESSED IS A NUMERIC OR DECIMAL VALUE.
        function isNumber(evt, element) {
            var charCode = (evt.which) ? evt.which : event.keyCode
            if (            
                (charCode != 46 || $(element).val().indexOf('.') != -1) &&      // “.” CHECK DOT, AND ONLY ONE.
                (charCode < 48 || charCode > 57))
                return false;
                return true;
        }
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

        $("#inputKode").prop("readonly",true)
    }
        
    function clearForm(id) {
        
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].val('');
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].val('');
        }
    }

    window.onload = disableForm('formKotaTujuanAmbulance');
</script>

<script type="text/javascript">

	function nonaktif(){
		disableForm('formKotaTujuanAmbulance');
		$("#btn-submit").prop('disabled', true);
		$("#btn-reset").prop('disabled', true);
		$("#btn-batal").prop('disabled', true);
		clearForm('formKotaTujuanAmbulance');
	}
   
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
	$(document).on("keydown", "input,select,textarea", function(event) {
		if(event.keyCode == 13){
			var formInput = $('#formKotaTujuanAmbulance').find('input,select,textarea');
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