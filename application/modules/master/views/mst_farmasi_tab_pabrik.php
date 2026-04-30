<form id="frominputpabrik" METHOD="POST" Action="<?php echo site_url('master/mst_farmasi/saveMasterData') ?>"> 
<table class="tablefortab table table-bordered" style="cursor: pointer;">
<thead>
    <tr>
        <th>Pabrik</th>
        <th>Merk Barang</th>
        <th>Data Teknis</th>
        
    </tr>
</thead>
<tbody id="data_input">

	<tr>
		<td>
			<select id="namapabrik" name="input_master_data_farmasi_pabrik[pilihankodepabrik]">
				<option value=""></option>
				<?php
				foreach ($data_pabrik as $key => $value) {
					if(!empty($data_barang_medis) && $data_barang_medis->MST_PABRIK_MPBRK_KODE==$value['MPBRK_KODE']){
						echo '<option selected value="'.$value['MPBRK_KODE'].'">'.$value['MPBRK_NAMA'].'</option>';
					}else{
						echo '<option value="'.$value['MPBRK_KODE'].'">'.$value['MPBRK_NAMA'].'</option>';
					}
				}

				 ?>
			</select>
		</td>
		<td><input type="text" value="<?php if(!empty($data_barang_medis) && $data_barang_medis->MBMP_MERK){ echo $data_barang_medis->MBMP_MERK; }; ?>" name="input_master_data_farmasi_pabrik[merkbarang]" /></td>
		<td><input type="text" value="<?php if(!empty($data_barang_medis) && $data_barang_medis->MBMP_DATA){ echo $data_barang_medis->MBMP_DATA; }; ?>" name="input_master_data_farmasi_pabrik[datateknis]" /></td>
	</tr>    
</tbody>
</table>

<!-- <div class="btn-group">
	<button class="btn " type="button" id="btn-hapus"><i class="icon-trash"></i> Hapus</button>
	<button class="btn " type="button" id="btn-simpan-pabrik"><i class="icon-envelope"></i> Simpan</button>
</div> -->
</form>
<style type="text/css">
#modal_tambah_harga{
	padding : 30px;
}

#modal_tambah_harga{
	width: 72%;
	left : 30%;
}

</style>
<div id="modal_tambah_harga" class=" modal hide fade modalSize" tabindex="-1" role="dialog">
<table class="tableharga tablefortab table table-bordered table-striped" style="cursor: pointer;">
<thead>
    <tr nowrap="nowrap">
        <th nowrap="nowrap">No</th>
        <th nowrap="nowrap">Tanggal Awal</th>
        <th nowrap="nowrap">Tanggal Akhir</th>
        <th nowrap="nowrap">Tarif (Netto + PPN)</th>
        <th nowrap="nowrap">Harga Jual</th>
        <th nowrap="nowrap"s>Nama Petugas</th>
    </tr>
</thead>
<tbody>
	<tr>
		<td></td>
		<td>
			<div id="tanggal_awal" class="input-append date">
				<input class="tanggal" type="text" name="tglAwal" id="tglAwal" readonly></input>
				<span class="add-on" ><i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i></span>
			</div>
		</td>
		<td>
			<div id="tanggal_akhir" class="input-append date">
				<input class="tanggal" type="text" name="tglAwal" id="tglAwal" readonly></input>
				<span class="add-on" ><i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i></span>
			</div>
		</td>
		<td>
			<input class="" type="text" name="tarif_netto" id="tarif_netto" ></input>
		</td>
		<td>
			<input class="" type="text" name="harga_jual" id="harga_jual" ></input>
		</td>
		<td>
			<input class="" type="text" name="nama_petugas" value="<?php echo  $this->session->userdata('fullname') ? $this->session->userdata('fullname') :'';?>" id="nama_petugas" disabled ></input>
		</td>
	</tr>
</tbody>
</table>
<div class="btn-group">
	<button class="btn " type="button" id="btn-tambah_harga"><i class="icon-trash"></i> Tambah</button>
	<button class="btn " type="button" id="btn-hapus"><i class="icon-trash"></i> Hapus</button>
	<button class="btn " type="button" id="btn-harga-pabrik"><i class="icon-envelope"></i> Simpan</button>
</div>
</div>

<script type="text/javascript">

 $(document).ready(function() {
        $('#tanggal_awal').datetimepicker();
        $('#tanggal_akhir').datetimepicker();
        $("#namapabrik").select2({
    		width:'200px'
    	}); 
  });

$(document).on('click', '#btn-harga', function() {
      $('#modal_tambah_harga').modal('show');

});
 
$(document).on("click", "#btn-simpan-pabrik", function(event) {
        $.ajax({
            url: '<?php echo site_url('master/mst_farmasi/save_pabrik') ?>',
            type: 'POST',
            data: $('#frominputpabrik').serialize(),
            dataType: 'json',
            success: function(response) {
                return true;
            }
        });
        return false;
});
</script>
