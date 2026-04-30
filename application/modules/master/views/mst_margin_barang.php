
<div class="row well">
	<br/>
	<br/>
	<div class="span12">
		<legend> <strong>MASTER MARGIN BARANG </strong></legend>
		<div class="btn-group">
			<button class="btn btn-primary" type="button" id="btn-tambah"><i class="icon-plus"></i> Tambah</button>
			<button class="btn btn-warning" type="button" id="btn-ubah"><i class="icon-edit"></i> Ubah</button>
			<button class="btn btn-danger" type="button" id="btn-hapus"><i class="icon-trash"></i> Hapus</button>
		</div>
	</div>
	<br/>
	<br/>


	<div class="span12">
		<form id="form_barang_medis" class="form-horizontal" METHOD="POST">
			<div class="control-group">
				<label class="control-label">Kode</label>
				<div class="controls">
					<input  type="text" name="kode" id="kode" class="input-small"/></input>
				</div>
			</div>

			<div class="control-group">
				<label class="control-label">Tanggal Awal</label>
				<div class="controls">
					<div id="datePickerAwal" class="input-append date">
						<input class="tanggal" type="text" name="tglAwal" id="tglAwal" readonly></input>
						<span class="add-on" style ="margin-top: 0px"><i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i></span>
					</div>
				</div>
			</div>

			<!-- Text input-->
			<div class="control-group">
				<label class="control-label">Tanggal Akhir</label>
				<div class="controls">
					<div id="datePickerAkhir" class="input-append date">
						<input class="tanggal" type="text" name="tglAkhir" id="tglAkhir" readonly></input>
						<span class="add-on" style ="margin-top: 0px"><i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i></span>
					</div>
				</div>
			</div>

			<!-- Text input-->
			<div class="control-group">
				<label class="control-label">Persentase (%)</label>
				<div class="controls">
					<input type="text" id="persentase" name="persentase" type="text" placeholder="" class="input-small">

				</div>
			</div>

			<!-- Text input-->
			<div class="control-group">
				<label class="control-label">Harga Minimum Rp</label>
				<div class="controls">
					<div class="input-append">
						<input class="span2" name="hargaMinimum" id="hargaMinimum" type="text">
						<span class="add-on" style ="margin-top: 0px">.00</span>
					</div>


				</div>
			</div>

			<!-- Text input-->
			<div class="control-group">
				<label class="control-label">Harga Maksimum Rp</label>
				<div class="controls">
					<div class="input-append">
						<input class="span2" name="hargaMaksimum" id="hargaMaksimum" type="text">
						<span class="add-on" style ="margin-top: 0px">.00</span>
					</div>

				</div>
			</div>

			<!-- Multiple Checkboxes (inline) -->
			<div class="control-group">
				<label class="control-label">Status</label>
				<div class="controls">
					<label class="checkbox inline">
						<input type="checkbox" value="1" id="isaktif" name="isaktif" value="Aktif">
						Aktif
						
					</label>
				</div>
			</div>

			<div class="control-group">
				<label class="control-label"></label>
				<div class="controls">


					<button type="submit" class="btn btn-success" id="btn-submit">Simpan</button>
					<button type="reset" class="btn" id="btn-reset">Reset</button>
					<button type="button" class="btn btn-danger" id="btn-batal">Batal</button>

				</div>
			</div>
		</form>

		
	</div>




	<div class="span12">
		<div id="countainer_margin_barang_medis">
			<table class="table table-bordered table-striped table-hover " style="cursor: pointer;">
				<thead>
					<th>Kode</th>
					<th>Tanggal Awal</th>
					<th>Tanggal Akhir</th>
					<th>Margin</th>
					<th>%</th>
					<th>Harga Minimum</th>
					<th>Harga Maksimum</th>
					<th style="text-align:center">Aktif</th>

				</thead>
				<tbody>
					<?php 
					$in=1;
					foreach ($margin_barang as $key => $value) {
						echo '<tr data-margin="'.$value['SMARB_KODE'].'|'.$value['SMARB_TGL_AWAL'].'|'.$value['SMARB_TGL_AKHIR'].'|'.$value['SMARB_PERSEN_MARGIN'].'|'.$value['SMARB_RANGE_AWAL'].'|'.$value['SMARB_RANGE_AKHIR'].'|'.$value['SMARB_ISAKTIF'].'" id="'.$value['SMARB_KODE'].'" class="value">
						<td>'.$value['SMARB_KODE'].'</td>
						<td>'.$value['SMARB_TGL_AWAL'].'</td>
						<td>'.$value['SMARB_TGL_AKHIR'].'</td>
						<td>Markup '.(($value['SMARB_PERSEN_MARGIN']+100)/100).'</td>
						<td>'.$value['SMARB_PERSEN_MARGIN'].'</td>
						<td style="text-align:right">'.$value['SMARB_RANGE_AWAL'].'</td>
						<td style="text-align:right">'.$value['SMARB_RANGE_AKHIR'].'</td>';
						if($value['SMARB_ISAKTIF']==1){
							echo '<td style="text-align:center"><input disabled  type="checkbox" checked name="isaktif"/></td>';
						}else{
							echo '<td style="text-align:center"><input disabled type="checkbox" name="isaktif"/></td>';
						}
						echo '</tr>';
					}
					?>
				</tbody>
			</table>
		</div>
	</div>


</div>
<br><br>
<div class="row well">
		<br/>
	<br/>
	<div class="span12">
		<legend> <strong>MASTER MARGIN PER JENIS BARANG</strong></legend>
		<div class="btn-group">
			<button class="btn btn-primary" type="button" id="btn-tambah-margin-jenis-barang"><i class="icon-plus"></i> Tambah </button>
		</div>
		<br><br>
	</div>
	<div class="span12">

		<table class="table table-bordered table-striped table-hover " style="cursor: pointer;">
			<thead>
				
				<th>Kode</th>
				<th>Jenis Barang</th>
				<th>Tanggal Awal</th>
				<th>Tanggal Akhir</th>
				<th>Margin</th>
				<th>%</th>
				<th>Harga Minimum</th>
				<th>Harga Maksimum</th>
				<th style="text-align:center">Aktif</th>
				<th style="text-align:center">Aksi</th>

			</thead>
			<tbody>
				<?php 
				
				if($margin_barang_jenis_barang){
					foreach ($margin_barang_jenis_barang as $key => $value) {
						echo '<tr>
						<td>'.$value['SMJB_KODE'].'</td>
						<td>'.$value['RJBRGM_NAMA'].'</td>
						<td>'.$value['SMJB_TGL_AWAL'].'</td>
						<td>'.$value['SMJB_TGL_AKHIR'].'</td>
						<td>Markup '.(($value['SMJB_PERSEN_MARGIN']+100)/100).'</td>
						<td>'.$value['SMJB_PERSEN_MARGIN'].'</td>
						<td style="text-align:right">'.$value['SMJB_RANGE_AWAL'].'</td>
						<td style="text-align:right">'.$value['SMJB_RANGE_AKHIR'].'</td>';
						if($value['SMJB_ISAKTIF']==1){
							echo '<td style="text-align:center"><input disabled  type="checkbox" checked name="isaktif"/></td>';
						}else{
							echo '<td style="text-align:center"><input disabled type="checkbox" name="isaktif"/></td>';
						}
						echo '<td style="text-align:center">
						<a href="javascript:void(0)" 
						data-smjb_kode="'.$value['SMJB_KODE'].'"
						data-rjbrgm_kode="'.$value['RJBRGM_KODE'].'"
						data-smjb_tgl_awal="'.$value['SMJB_TGL_AWAL'].'"
						data-smjb_tgl_akhir="'.$value['SMJB_TGL_AKHIR'].'"
						data-smjb_persen_margin="'.$value['SMJB_PERSEN_MARGIN'].'"
						data-smjb_persen_margin="'.$value['SMJB_PERSEN_MARGIN'].'"
						data-smjb_range_awal="'.$value['SMJB_RANGE_AWAL'].'"
						data-smjb_range_akhir="'.$value['SMJB_RANGE_AKHIR'].'"
						data-smjb_isaktif="'.$value['SMJB_ISAKTIF'].'"
						id="btn-ubah-margin-jenis-barang" onClick="ubahMarginJenisBarang(this)" class="btnUbahMarginJenisBarang"><i class="icon-edit"></i> Ubah</button>
						<!--<button class="btn btn-danger btn-xs" type="button" id="btn-hapus-margin-jenis-barang"><i class="icon-trash"></i> Hapus</button>-->
						</td>';
						echo '</tr>';
					}
				}
				?>
			</tbody>
		</table>
	</div>
</div>

<br>
		<br>
<div class="row well">
	<div class="span12">
			<h1>*Pengaturan persentase margin barang ini akan berpengaruh terhadap nilai margin pada tarif baru barang medis. </h1>
		</div>
		
</div>

</div>




<div id="modalMasterMarginBarangJenis" class="modal hide fade modal-center" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title">Form Master Margin Barang Per Jenis</h4>
			</div>
			<div class="modal-body">
				<form id="form_master_margin_per_jenis" class="form-horizontal" METHOD="POST">
					<div class="control-group hide">
						<label class="control-label">Kode</label>
						<div class="controls">
							<input readonly type="text" name="input_smjb_kode" id="input_smjb_kode" class="input-small"/></input>
						</div>
					</div>

					<div class="control-group">
						<label class="control-label">Jenis Barang</label>
						<div class="controls">
							<select name="input_rjbrgm_kode" id="input_rjbrgm_kode">
								<?php
								foreach ($jenis_barang as $key => $value) {
									echo '<option value="'.$value->RJBRGM_KODE.'">'.$value->RJBRGM_NAMA.'</option>';
								}
								?>
							</select>
						</div>
					</div>

					<div class="control-group">
						<label class="control-label">Tanggal Awal</label>
						<div class="controls">
							<div class="datePickerAwal" class="input-append date">
								<input class="tanggal" type="text" name="input_smjb_tgl_awal" id="input_smjb_tgl_awal"  readonly></input>
								<span class="add-on" style ="margin-top: 0px"><i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i></span>
							</div>
						</div>
					</div>

					<!-- Text input-->
					<div class="control-group">
						<label class="control-label">Tanggal Akhir</label>
						<div class="controls">
							<div class="datePickerAkhir" class="input-append date">
								<input class="tanggal" type="text" name="input_smjb_tgl_akhir" id="input_smjb_tgl_akhir" readonly></input>
								<span class="add-on" style ="margin-top: 0px"><i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i></span>
							</div>
						</div>
					</div>

					<!-- Text input-->
					<div class="control-group">
						<label class="control-label">Persentase (%)</label>
						<div class="controls">
							<input type="text" name="input_smjb_persen_margin" id="input_smjb_persen_margin" type="text" placeholder="" class="input-small">

						</div>
					</div>

					<!-- Text input-->
					<div class="control-group">
						<label class="control-label">Harga Minimum Rp</label>
						<div class="controls">
							<div class="input-append">
								<input class="span2" name="input_smjb_range_awal" id="input_smjb_range_awal"  type="number">
								<span class="add-on" style ="margin-top: 0px">.00</span>
							</div>


						</div>
					</div>

					<!-- Text input-->
					<div class="control-group">
						<label class="control-label">Harga Maksimum Rp</label>
						<div class="controls">
							<div class="input-append">
								<input class="span2" name="input_smjb_range_akhir" id="input_smjb_range_akhir" type="number">
								<span class="add-on" style ="margin-top: 0px">.00</span>
							</div>

						</div>
					</div>

					<!-- Multiple Checkboxes (inline) -->
					<div class="control-group">
						<label class="control-label">Status</label>
						<div class="controls">
							<label class="checkbox inline">
								<input type="checkbox" name="input_smjb_isaktif" id="input_smjb_isaktif" value="1">
								Aktif
							</label>
						</div>
					</div>

					<div class="control-group">
						<label class="control-label"></label>
						<div class="controls">
							<button type="button" onclick="saveMarginJenisBarang()" class="btn btn-success" id="btn-submit-margin-jenis-barang">Simpan</button>
							<button type="button" onclick="deleteMarginJenisBarang()" class="btn btn-danger" id="btn-submit-margin-jenis-barang">Hapus</button>
							<button type="button" class="btn btn-primary" data-dismiss="modal" aria-hidden="true">Batal</button>

						</div>
					</div>
				</form>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>

<script type="text/javascript">
	$(document).ready(function(){
	//click on table
		$(document).on('click', 'tr.value',function() {
			var id = $(this).attr('id');
			var margin = $(this).data('margin').split('|');
			var kode_edit = margin[0];
			var SMARB_TGL_AWAL = margin[1];
			var SMARB_TGL_AKHIR = margin[2];
			var SMARB_PERSEN_MARGIN = margin[3];
			var SMARB_RANGE_AWAL = margin[4];
			var SMARB_RANGE_AKHIR = margin[5];
			var SMARB_ISAKTIF = margin[6];



			$('#kode').val(kode_edit);
			$('#tglAwal').val(SMARB_TGL_AWAL);
			$('#tglAkhir').val(SMARB_TGL_AKHIR);
			$('#persentase').val(SMARB_PERSEN_MARGIN);
			$('#hargaMaksimum').val(SMARB_RANGE_AKHIR);
			$('#hargaMinimum').val(SMARB_RANGE_AWAL);

			if(SMARB_ISAKTIF == 1) {
				$('#isaktif').prop('checked',true);
			}
		});



		$(function() {
			$('#datePickerAwal,.datePickerAwal').datetimepicker({
				format: "dd/MM/yyyy",
				pickTime: false,
			});
		});

		$(function() {
			$('#datePickerAkhir,.datePickerAkhir').datetimepicker({
				format: "dd/MM/yyyy",
				pickTime: false,
			});
		});

		$(document).on("click", "button#btn-tambah", function() {
			enableForm('form_barang_medis');
			clearForm('form_barang_medis');
			$('#hiddenAction').val('tambah');
			$('#isaktif').val('1');
		});

		$(document).on("click", "button#btn-ubah", function() {
			if($('#kode').val()=='') {
				alert('Pilih dahulu data yang akan diubah');
			} else {
				enableForm('form_barang_medis');
				$('#hiddenAction').val('edit');
				$('#kode').prop('readonly',true);
				$("#btn-reset").prop('disabled', true);
				$('#isaktif').val('1');
			}
		});

		$(document).on("click", "button#btn-batal", function() {
			disableForm('form_barang_medis');
			clearForm('form_barang_medis');
			$('#hiddenAction').val('');
			$('#isaktif').val('1');
		});

		$(document).on("click", "button#btn-reset", function() {
			clearForm('form_barang_medis');
		});

		$(document).on("click", "button#btn-hapus", function() {
			if($('#kode').val()=='') {
				alert('Pilih dahulu data yang akan dihapus');
			} else {
				var kode = $("#kode").val();
				confirm = confirm('anda yakin ingin menghapus data ini?');
				if(confirm == true) {
					$.ajax
					({
						type: 'post',
						data: {hiddenAction:'hapus',id: kode},
						url: "<?php echo site_url('master/mst_margin_barang'); ?>",
						success: function(){
							window.location.href = "<?php echo site_url('master/mst_margin_barang'); ?>";
						}
					});
				}
			}
		});

		disableForm('form_barang_medis');


		$(document).on("click", "button#btn-tambah-margin-jenis-barang", function() {
			clearForm('form_master_margin_per_jenis');
			$("#modalMasterMarginBarangJenis").modal("show");
		});

		
		$('.btnUbahMarginJenisBarang').click(function(event) {
			event.preventDefault(); 
			var smjb_kode = $(this).data('smjb_kode');
			var rjbrgm_kode = $(this).data('rjbrgm_kode');
			var smjb_tgl_awal = $(this).data('smjb_tgl_awal');
			var smjb_tgl_akhir = $(this).data('smjb_tgl_akhir');
			var smjb_persen_margin = $(this).data('smjb_persen_margin');
			var smjb_persen_margin = $(this).data('smjb_persen_margin');
			var smjb_range_awal = $(this).data('smjb_range_awal');
			var smjb_range_akhir = $(this).data('smjb_range_akhir');
			var smjb_isaktif = $(this).data('smjb_isaktif');
			$("#input_smjb_kode").val(smjb_kode);
			$("#input_rjbrgm_kode").val(rjbrgm_kode);
			console.log(rjbrgm_kode);
			$("#input_smjb_tgl_awal").val(smjb_tgl_awal);
			$("#input_smjb_tgl_akhir").val(smjb_tgl_akhir);
			$("#input_smjb_persen_margin").val(smjb_persen_margin);
			$("#input_smjb_range_awal").val(smjb_range_awal);
			$("#input_smjb_range_akhir").val(smjb_range_akhir);
			if(smjb_isaktif){
				$('#input_smjb_isaktif').prop('checked', true);
			}else{
				$('#input_smjb_isaktif').prop('checked', false);
			}
			
			
			$("#modalMasterMarginBarangJenis").modal("show");
		});


	});


	function disableForm(id) {
		var group = document.getElementById(id);
		var inputs = group.getElementsByTagName("input");
		var button = group.getElementsByTagName("button");
		var selects = group.getElementsByTagName("select");
		for (var i = 0; i < inputs.length; i++) {
			inputs[i].disabled = true;
		}
		for (var i = 0; i < selects.length; i++) {
			selects[i].disabled =true;
		}
		for (var i = 0; i < button.length; i++) {
			button[i].disabled = true;
		}
	}


	function enableForm(id) {
		var group = document.getElementById(id);
		var inputs = group.getElementsByTagName("input");
		var button = group.getElementsByTagName("button");
		var selects = group.getElementsByTagName("select");
		for (var i = 0; i < inputs.length; i++) {
			inputs[i].disabled = false;
		}
		for (var i = 0; i < selects.length; i++) {
			selects[i].disabled = false;
		}

		for (var i = 0; i < button.length; i++) {
			button[i].disabled = false;
		}
	}

//AKSI CLEARFORM    
	function clearForm(id) {
		var group = document.getElementById(id);
		for (var i = 0; i < group.elements.length; i++){
			if ('submit' != group.elements[i].type && 'reset' != group.elements[i].type && 'radio' != group.elements[i].type && 'checkbox' != group.elements[i].type){
				group.elements[i].checked = false;
				group.elements[i].value = '';
				group.elements[i].selectedIndex = 0;
			}
		}
	}


	function saveMarginJenisBarang() {
		bootbox.confirm("Yakin menyimpan data?",function(result){

			if(result){
				$.ajax({
					url: "<?php echo site_url('master/mst_margin_barang/saveMarginJenisBarang') ?>",
					type: 'POST',
					dataType:"json",
					data: $('#form_master_margin_per_jenis').serializeObject(),
				})
				.done(function(response) {
					bootbox.alert(response.msg, function(){window.location.reload();});

				})
				.always(function() {

				});
			}
		});
		
	}

	function deleteMarginJenisBarang() {
		bootbox.confirm("Menghapus akan menghilangkan history data margin. Yakin akan melanjutkan proses?",function(result){

			if(result){
				$.ajax({
					url: "<?php echo site_url('master/mst_margin_barang/deleteMarginJenisBarang') ?>",
					type: 'POST',
					dataType:"json",
					data: $('#form_master_margin_per_jenis').serializeObject(),
				})
				.done(function(response) {
					bootbox.alert(response.msg, function(){window.location.reload();});

				})
				.always(function() {

				});
			}
		});
		
	}

</script>