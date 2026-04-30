<br>
<br>

<div class="row">
	<h4><strong>Tambah Master Periode Stok Opname untuk semua unit instalasi</strong></h4>
	
	<div class="col-lg-12 well">
		<form method="POST" id="frmInputPeriodeStokOpname">
			
			<div class="form-group">
				<label for="namaPeriode"><strong>Nama Periode</strong></label>
				<input type="text" name="inputNamaPeriode" class="form-control" id="namaPeriode" placeholder="Nama Periode">
			</div>

			<div class="form-group">
				<label for="tglAwal"><strong>Tanggal Mulai Periode</strong></label>
				<input type="date" name="inputtglAwal" class="form-control" id="tglAwal" placeholder="">
			</div>

			<div class="form-group">
				<label for="tglAkhir"><strong>Tanggal Akhir Periode</strong></label>
				<input type="date" name="inputtglAkhir" class="form-control" id="tglAkhir" placeholder="">
			</div>

			
			<div class="form-group">
				
				<p><strong>Pembuatan master periode stok opname akan otomatis berlaku untuk semua unit instalasi di bawah ini:</strong></p>
				
				<?php
				foreach ($mst_instalasi as $key => $value) {
					echo '<p class="col-lg-3">'.$value['SGBRGM_NAMA'].'&nbsp;</p>';
				}

				?>
				
			</div>
			<div class="form-group col-lg-12">
				<a href="<?php echo site_url('/master/mst_stok_opname/periode')?>" class="btn btn-primary">Batal/Kembali</a>
				<button type="button" name="submit" onClick="simpanPeriode()"class="btn btn-success">Simpan</button>
			</div>
		</form>
	</div>
</div>



<br/>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
</div>

<script type="text/javascript">

		function simpanPeriode(){

			var confirm_save = confirm("Anda yakin menyimpan data master periode stok opname?");
			if(confirm_save==true){
				$.ajax({
					url: "<?php echo site_url('master/mst_stok_opname/simpanPeriode') ?>/",
					dataType:'json',
					type: 'POST',
					data:$("#frmInputPeriodeStokOpname").serializeObject(),
					success: function (response) {

						alert(response.msg);
						if(response.status==1){
							window.location=response.redirect;
						}
					}
				});
			}

		}

	</script>
