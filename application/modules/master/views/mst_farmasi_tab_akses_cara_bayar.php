<form id="frominputsupplier" METHOD="POST" Action="<?php echo site_url('master/mst_farmasi/saveMasterData') ?>"> 
<table class=" table table-bordered" style="cursor: pointer;">
<thead>
    <tr>
        <th >No</th>
        <th>Cara Bayar</th>
        <th>Jenis Cara Bayar</th>
        <th>Paket Jaminan</th>
        <th style="text-align:center">Status Aktif</th>
        
    </tr>
</thead>
<tbody id="detilInputAksesCaraBayar">

<!--  load from session  -->
<?php 
	if(isset($temp_session_akses_cara_bayar) && count($temp_session_akses_cara_bayar)>1){
	$index_temp_session_akses_cara_bayar = 0;
	
	foreach ($temp_session_akses_cara_bayar as $key_temp_session_akses_cara_bayar => $value_temp_session_akses_cara_bayar) {
	$index_temp_session_akses_cara_bayar++;
?>
	<tr>
	<td><?php echo $index_temp_session_akses_cara_bayar; ?></td>
	<td>
	<select width="100px" class="selectaksescarabayar" id="supplierselect_<?php echo $index_temp_session_akses_cara_bayar; ?>" name="input_master_data_farmasi_akses_cara_bayar_<?php echo $index_temp_session_akses_cara_bayar; ?>[cara_bayar]">
		<?php
			echo "<option></option>";
			foreach ($akses_cara_bayar as $key_akses_cara_bayar => $value_akses_cara_bayar) {
				if($value_akses_cara_bayar['RCB_KODE']==$value_temp_session_akses_cara_bayar['cara_bayar']){
					echo '<option  selected data-identitas="'.$index_temp_session_akses_cara_bayar.'"  value="'.$value_akses_cara_bayar['RCB_KODE'].'">'.$value_akses_cara_bayar['RCB_NAMA'].'</option>';
				}else{
					echo '<option  data-identitas="'.$index_temp_session_akses_cara_bayar.'"  value="'.$value_akses_cara_bayar['RCB_KODE'].'">'.$value_akses_cara_bayar['RCB_NAMA'].'</option>';	
				}
				
			}
			
		 ?>
	</select>	
	</td>
	<td id="td_aksesJenisBayar_<?php echo $index_temp_session_akses_cara_bayar; ?>">
		<select name="input_master_data_farmasi_akses_cara_bayar_<?php echo $index_temp_session_akses_cara_bayar; ?>[jenis_cara_bayar]">
			<option value="<?php echo $value_temp_session_akses_cara_bayar['jenis_cara_bayar'] ?>"><?php echo $value_temp_session_akses_cara_bayar['hidden_jenis_bayar'] ?></option>
		</select>
		
	</td>
	<td style="display:none">
		<input type="text" value="<?php echo $value_temp_session_akses_cara_bayar['hidden_jenis_bayar'] ?>" id="hidden_input_jenis_cara_bayar_<?php echo $index_temp_session_akses_cara_bayar; ?>" name="input_master_data_farmasi_akses_cara_bayar_<?php echo $index_temp_session_akses_cara_bayar; ?>[hidden_jenis_bayar]" />
	</td>
	<td id="td_aksesJenisJaminan_<?php echo $index_temp_session_akses_cara_bayar; ?>">
		<select name="input_master_data_farmasi_akses_cara_bayar_<?php echo $index_temp_session_akses_cara_bayar; ?>[paket_jaminan]"> 
			<option value="<?php echo $value_temp_session_akses_cara_bayar['paket_jaminan'] ?>"><?php echo $value_temp_session_akses_cara_bayar['paket_jaminan'] ?></option>
		</select>
		
	</td>
	<td style="display:none">
		<input type="text" value="<?php echo $value_temp_session_akses_cara_bayar['paket_jaminan'] ?>" id="hidden_input_paket_jaminan_<?php echo $index_temp_session_akses_cara_bayar; ?>" name="input_master_data_farmasi_akses_cara_bayar_<?php echo $index_temp_session_akses_cara_bayar; ?>[hidden_paket_jaminan]" />
	</td>
	<td style="text-align:center">
		<input type="checkbox"  value="1" checked name="input_master_data_farmasi_akses_cara_bayar_<?php echo $index_temp_session_akses_cara_bayar; ?>[status_aktif]" /></td>
	</tr>   
<?php
	}
?>

<!--  end load from session -->

<?php
	}else{
?>
		<tr>
			<td >1</td>
			<td >
			<select width="100px" class="selectaksescarabayar" id="supplierselect_1" name="input_master_data_farmasi_akses_cara_bayar_1[cara_bayar]">
				<?php
					echo "<option></option>";
					foreach ($akses_cara_bayar as $key_akses_cara_bayar => $value_akses_cara_bayar) {
						echo '<option  data-identitas="1"  value="'.$value_akses_cara_bayar['RCB_KODE'].'">'.$value_akses_cara_bayar['RCB_NAMA'].'</option>';
					}
					
				 ?>
			</select>	
			</td>
			<td id="td_aksesJenisBayar_1">
				<select name="input_master_data_farmasi_akses_cara_bayar_1[jenis_cara_bayar]">
					<option value="semua">Semua</option>
				</select>
			</td>
			<td style="display:none">
				<input value="semua" type="text" id="hidden_input_jenis_cara_bayar_1" name="input_master_data_farmasi_akses_cara_bayar_1[hidden_jenis_bayar]" />
			</td>
			<td id="td_aksesJenisJaminan_1">
				<select name="input_master_data_farmasi_akses_cara_bayar_1[paket_jaminan]"> 
					<option value="semua">Semua</option>
				</select>

			</td>
			<td style="display:none">
				<input value="semua" type="text" id="hidden_input_paket_jaminan_1" name="input_master_data_farmasi_akses_cara_bayar_1[hidden_paket_jaminan]" />
			</td>
			<td style="text-align:center">
				<input type="checkbox"  value="1" checked name="input_master_data_farmasi_akses_cara_bayar_1[status_aktif]" /></td>
		</tr>    
<?php } ?>
</tbody>
</table>
</form>

<!--  template append row -->
<table style="display:none">
<tbody id="hiddenAksesCaraBayar" style="display:none" class="">
	<tr>
		<td >blanko</td>
		<td>
			<select width="100px" class="selectaksescarabayar" id="aksesCaraBayar_blanko" name="input_master_data_farmasi_akses_cara_bayar_blanko[cara_bayar]">
				<?php
				echo "<option></option>";
				foreach ($akses_cara_bayar as $key_akses_cara_bayar => $value_akses_cara_bayar) {
					echo '<option data-identitas="blanko"  value="'.$value_akses_cara_bayar['RCB_KODE'].'">'.$value_akses_cara_bayar['RCB_NAMA'].'</option>';
				}
				
			 ?>
			
			</select>
		</td>
		<td id="td_aksesJenisBayar_blanko">
			<select name="input_master_data_farmasi_akses_cara_bayar_blanko[jenis_cara_bayar]">
				<option value="semua">Semua</option>
			</select>
		</td>
		<td style="display:none">
			<input value="semua" type="text" id="hidden_input_jenis_cara_bayar_blanko" name="input_master_data_farmasi_akses_cara_bayar_blanko[hidden_jenis_bayar]" />
		</td>
		<td id="td_aksesJenisJaminan_blanko">
			<select name="input_master_data_farmasi_akses_cara_bayar_blanko[paket_jaminan]">
				<option value="semua">Semua</option>
			</select>
		</td>
		<td style="display:none">
			<input value="semua" type="text" id="hidden_input_paket_jaminan_blanko" name="input_master_data_farmasi_akses_cara_bayar_blanko[hidden_paket_jaminan]" />
		</td>
		<td style="text-align:center"><input checked type="checkbox" value="1"  name="input_master_data_farmasi_akses_cara_bayar_blanko[status_aktif]" /></td>

	</tr>    
</tbody>
</table>

<!--  end template append row -->

<div class="btn-group">
	<button class="btn " type="button" id="btnTambah_akses_cara_bayar"><i class="icon-plus"></i> Tambah </button>
	<button class="btn " type="button" id="btnHapus_akses_cara_bayar"><i class="icon-trash"></i> Hapus</button>
	<button class="btn " type="button" id="btn-simpan-akses_cara_bayar"><i class="icon-envelope"></i> Simpan</button>
</div>

<script type="text/javascript">
	$(document).ready(function() { 
		$(".gaweselect2").select2({
			width:'100%'
		}); 

		$(".selectaksescarabayar").on("change", function(e) { 

			var idcarabayar = $(this).val();
			var active = $(this).find('option:selected').data('active');
			var identitas = $(this).find('option:selected').data('identitas');
			var datak = 1;
			
			$("#td_aksesJenisBayar_"+identitas).html('loading');
			var url_load = '<?php echo site_url("master/mst_farmasi/loadJenisCaraBayarByParent"); ?>/'+idcarabayar +'/'+identitas ;
	        $("#td_aksesJenisBayar_"+identitas).load(url_load);
			
			
		});

	});

	function loadJenisJaminan(sel,identitas){
		$("#td_aksesJenisJaminan_"+identitas).html("loading...");
		var idcarabayar = sel.options[sel.selectedIndex].value; 
		var url_load = '<?php echo site_url("master/mst_farmasi/loadJenisJaminan"); ?>/'+idcarabayar+'/'+identitas ;
	    $("#td_aksesJenisJaminan_"+identitas).load(url_load);
	    $("#hidden_input_jenis_cara_bayar_"+identitas).val(sel.options[sel.selectedIndex].innerHTML);
	}
	function sethiddenpaket(sel,identitas){
		$("#hidden_input_paket_jaminan_"+identitas).val(sel.options[sel.selectedIndex].innerHTML);	
	}

	$(document).on('click', '#btnHapus_akses_cara_bayar', function() {
	    if ($('#detilInputAksesCaraBayar tr').length > 1) {
	     $('tbody#detilInputAksesCaraBayar tr:last').remove(); 
	     
	    };
	});

	$(document).on("click", "#btn-simpan-akses_cara_bayar", function(event) {
	$.ajax({
	            url: '<?php echo site_url('master/mst_farmasi/save_akses_cara_bayar') ?>',
	            type: 'POST',
	            data: $('#frominputsupplier').serialize(),
	            dataType: 'json',
	            success: function(response) {
	                return true;
	            }
	        });
	        return false;
	});
</script>
