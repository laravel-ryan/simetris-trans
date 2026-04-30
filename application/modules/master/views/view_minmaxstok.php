<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<style type="text/css">
.modalCustom { width: 1040px; }
.modalCustom { left: 50%; margin-left: -500px; }
.handsontable .currentRow { background-color: #E7E8EF; font-weight: bold; }
.stokopname { min-height: 100px !important; padding: 10px; }
#myModalListBarangStok .modal-header { background-color: #2ecc71; /*header hijau*/ }
#myModalKartuStokDetail .modal-header { background-color: #3498db; /* header biru*/ }
.filter tr { height: 30px }
div[id^="container"][class^="span"] { margin-bottom: 10px; padding-bottom: 0; }
#hotProduk, #hotTarif { width: 100%; overflow: auto; }
div.wrapper-judul { background-color: #333; color: #FFF; margin: 0px; text-align: left; }
h4.judul { display: inline-block; margin: 10px; padding: 0px; }
div.wrapper-judul > button { margin: 5px; }
.fl-right { float: right; }
.modal.active { font-weight: bold; }
thead th { font-weight: bolder; }
ul#tabRumus { display: inline-block; vertical-align: middle; margin-left: 10px; border-bottom: none; }
ul#tabRumus li a { padding: 3px 10px; border-radius: 3px !important; background-color: #b5b5b5; }
ul#tabRumus.nav-tabs>li.active>a, ul#tabRumus.nav-tabs>li.active>a:hover, ul#tabRumus.nav-tabs>li.active>a:focus { color: #fff; background-color: #325d88; }
</style>
<br/>

<div class="row">
	<div class="col-md-12">
		<div class="subheader">
			<span class="blinker">FARMASI - MASTER MIN MAX STOK BARANG MEDIS <?php echo isset($gudang_instalasi['SGBRGM_NAMA']) ? "( ".$gudang_instalasi['SGBRGM_NAMA']. " )":''; ?> </span>
		</div>
	</div>
</div>

<div class="row">
	<div class="col-md-12">
		<div class="panel panel-success">
			<div class="panel-heading">FILTER DATA</div>
			<div class="panel-body">
				<form id="formkartustok" method="POST" class="form-horizontal" autocomplete="off">
					<div class="span6">
						<table class="table table" >
							<tr><td>Gudang/ Unit</td>
								<td>
									<select class="form-control"  class="input_gudang_id" id="input_gudang_id" name="input_gudang_id">
										<?php 
										foreach ($gudang_unit as $key => $value) {
											if(isset($default_gudang_instalasi) and $default_gudang_instalasi==$value['MST_UNIT_INSTALASI_MINS_KODE']){
												echo '<option selected value="'.$value['MST_UNIT_INSTALASI_MINS_KODE'].'">'.$value['SGBRGM_NAMA'].'</option>';
											}else if(isset($default_gudang_instalasi) and $default_gudang_instalasi==FARMASI_MINS_KODE_GUDANG ){
												echo '<option value="'.$value['MST_UNIT_INSTALASI_MINS_KODE'].'">'.$value['SGBRGM_NAMA'].'</option>';
											}
										}
										?>
									</select>
									<input class="form-control"  type="hidden" id="REF_PENYEDIA_BARANG_RPBRG_KODE" name="REF_PENYEDIA_BARANG_RPBRG_KODE" value="<?php  echo isset($gudang_instalasi['REF_PENYEDIA_BARANG_RPBRG_KODE']) ? $gudang_instalasi['REF_PENYEDIA_BARANG_RPBRG_KODE']:''; ?>" />
								</td>
								<td></td>
							</tr>
							<tr><td>Jenis Barang</td>
								<td>
									<select class="form-control"  id="jnsBarang" name="jnsBarang">
										<option value="">Semua Jenis</option>
										<?php 
										foreach ($jenis_barang as $keyjenis_barang => $valuejenis_barang) {
											echo '<option value="'.$valuejenis_barang['RJBRGM_KODE'].'">'.$valuejenis_barang['RJBRGM_NAMA'].'</option>';
										}
										?>
									</select>
								</td>
							</tr>
						</table>
					</div>
					<div class="span6">
						<table class="table table">
							<tr>
								<td>Kelompok Barang </td>
								<td>
									<select class="form-control"  disabled id="kelompokbarang" name="kelompokbarang" >
										<option ></option>

									</select>
								</td>
							</tr>
							<tr>
								<td>Nama Barang </td>
								<td>
									<input class="form-control"  type="text" name="nama_barang" placeholder="Cari Berdasarkan Nama" id="nama_barang" class="nama_barang input-large" /> 	
								</td>
							</tr>
						</table>
					</div>
					
					<div class="span12">
						<div class="btn-group pull-right">
							<button class="btn btn-black" type="button" onclick="export_excel()" title="Alt+D" ><i class="fa fa-download"></i><strong>&nbsp;<u>D</u>ownload (Excel)</strong></button>
							<button class="btn btn-primary"  type="button" id="batchminmax" name="batchminmax" onclick="doBatchMinMax()"><i class="fa fa-tasks"></i>&nbsp;&nbsp;BATCH MIN MAX</button> 
							<button id="tampilkandata" name="tampilkandata" type="button" class="btn btn-success"><i class="fa fa-search"></i>&nbsp;&nbsp;TAMPILKAN DATA</button>
						</div>
						
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
<div class="row">
	<div class="col-md-12">
		<div class="alert alert-dismissible alert-info">
			<button type="button" class="close" data-dismiss="alert">&times;</button>
			<p><strong>Informasi: <br>Anda dapat mengganti setiap nilai minimum dan maximum secara langsung pada kolom MIN STOK dan MAX STOK di bawah.</strong></p>
			<p><strong><a href="javascript:void(0)" onclick="$('#rumus').modal('show');">Klik di sini untuk melihat rumus perhitungan minimum dan maximum.</a></strong></p>
		</div>
	</div>
	<div class="col-md-12">

		<div class="panel panel-success">
			<div class="panel-heading">
				<h3 class="panel-title pull-left">MASTER MIN MAX BARANG MEDIS <span id="infoitem"></span></h3>
				
				<div class="clearfix"></div>
			</div>
			<div class="panel-body">
				<form id="formProduk" class="form-horizontal">
					<div id="data_table" class="">	
					</div>
				</form>
			</div>
		</div>
		
	</div>
</div>


<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading-notif" style="color:black" class="label label-important">Sedang melakukan proses, silakan tunggu.</span>
	</div>
</div>

<div id="rumus" class="modal" tabindex="-1" role="dialog">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" style="display: inline-block;">
					<span style="vertical-align: middle; font-weight: bold;">Rumus Perhitungan Min Max berdasarkan</span>
					<ul class="nav nav-tabs" id="tabRumus">
						<li class="active"><a href="#rumusSerapan" data-toggle="tab" class="btn btn-default">Farmasi</a></li>
						<li><a href="#rumusAPL" data-toggle="tab" class="btn btn-default">APL</a></li>
					</ul>
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">

				<div class="tab-content">
					<div class="tab-pane active" id="rumusSerapan">
						<table style="">
							<tbody>
								<tr>
									<td rowspan="2" style="width:24.15pt;border:solid windowtext 1.0pt;padding:0cm 5.4pt 0cm 5.4pt;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><span style="font-size:13px;">NO</span></strong></p>
									</td>
									<td rowspan="2" style="width:89.0pt;border:solid windowtext 1.0pt;border-left:none;padding:0cm 5.4pt 0cm 5.4pt;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><span style="font-size:13px;">LOKASI</span></strong></p>
									</td>
									<td colspan="2" style="width:176.05pt;border:solid windowtext 1.0pt;border-left:none;padding:0cm 5.4pt 0cm 5.4pt;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><span style="font-size:13px;">RUMUS</span></strong></p>
									</td>
									<td rowspan="2" style="width: 101.35pt;border-top: 1pt solid windowtext;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-image: initial;border-left: none;padding: 0cm 5.4pt;vertical-align: top;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><span style="font-size:13px;">KETERANGAN (definisi operasional)</span></strong></p>
									</td>
									<td rowspan="2" style="width: 3cm;border-top: 1pt solid windowtext;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-image: initial;border-left: none;padding: 0cm 5.4pt;vertical-align: top;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><span style="font-size:13px;">DATA ACUAN</span></strong></p>
									</td>
								</tr>
								<tr>
									<td style="width:81.55pt;border-top:none;border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;padding:0cm 5.4pt 0cm 5.4pt;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><span style="font-size:13px;">Smin (Stok Minimal)</span></strong></p>
									</td>
									<td style="width:94.5pt;border-top:none;border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;padding:0cm 5.4pt 0cm 5.4pt;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><span style="font-size:13px;">Smax (Stok Maksimal)</span></strong></p>
									</td>
								</tr>
								<tr>
									<td style="width: 24.15pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0cm 5.4pt;vertical-align: top;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'>1</p>
									</td>
									<td style="width: 89pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0cm 5.4pt;vertical-align: top;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'>Tiap unit/ruangan pelayanan</p>
									</td>
									<td style="width: 81.55pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0cm 5.4pt;vertical-align: top;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'>(Serapan 3 bulan/90) x 3 hari</p>
									</td>
									<td style="width: 94.5pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0cm 5.4pt;vertical-align: top;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'>(Serapan 3 bulan/90) x 10 hari</p>
									</td>
									<td style="width: 101.35pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0cm 5.4pt;vertical-align: top;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'>Serapan = data pengeluaran ke pasien selama periode tertentu di unit layanan / ruang pelayanan + floor stock</p>
									</td>
									<td style="width: 3cm;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0cm 5.4pt;vertical-align: top;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'>Data untuk rumus diambil dari serapan 3 bulan terakhir</p>
									</td>
								</tr>
								<tr>
									<td style="width: 24.15pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0cm 5.4pt;vertical-align: top;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'>2</p>
									</td>
									<td style="width: 89pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0cm 5.4pt;vertical-align: top;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'>Gabungan semua farmasi (tanpa gudang)</p>
									</td>
									<td style="width: 81.55pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0cm 5.4pt;vertical-align: top;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'>(Serapan 3 bulan/90) x 15 hari</p>
									</td>
									<td style="width: 94.5pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0cm 5.4pt;vertical-align: top;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'>(Serapan 3 bulan/90) x 30 hari</p>
									</td>
									<td style="width: 101.35pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0cm 5.4pt;vertical-align: top;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'>Serapan = data pengeluaran selama periode tertentu di semua satelit farmasi + floor stock</p>
									</td>
									<td style="width: 3cm;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0cm 5.4pt;vertical-align: top;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'>&nbsp;</p>
									</td>
								</tr>
								<tr>
									<td style="width: 24.15pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0cm 5.4pt;vertical-align: top;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'>3</p>
									</td>
									<td style="width: 89pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0cm 5.4pt;vertical-align: top;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'>Gudang farmasi</p>
									</td>
									<td style="width: 81.55pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0cm 5.4pt;vertical-align: top;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'>2 &nbsp;x (30 hari x (Serapan 3 bulan/90))</p>
									</td>
									<td style="width: 94.5pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0cm 5.4pt;vertical-align: top;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'>Smin + 30 hari x (Serapan 3 bulan/90))</p>
									</td>
									<td style="width: 101.35pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0cm 5.4pt;vertical-align: top;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'>Serapan = data pengeluaran selama periode tertentu di gudang</p>
									</td>
									<td style="width: 3cm;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0cm 5.4pt;vertical-align: top;">
										<p style='margin-top:0cm;margin-right:0cm;margin-bottom:0cm;margin-left:0cm;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'>&nbsp;</p>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
					<div class="tab-pane" id="rumusAPL">
						<table class="table table-bordered">
							<tr><th class="text-center">Variabel</th><th class="text-center">Deskripsi</th></tr>
							<tr><th>{BLN}</th><td>Jumlah Bulan Serapan = 6</td></tr>
							<tr><th>{SERAPAN}</th><td>Jumlah Serapan Tiap Bulan selama {BLN} bulan di satelit tsb (atau semua satelit untuk perhitungan gudang)</td></tr>
							<tr><th>{STDEV}</th><td>Standar Deviasi {SERAPAN} Bulan</td></tr>
							<tr><th>{RERATA}</th><td>Rata-rata serapan bulanan selama {BLN} bulan</td></tr>
							<tr><th>{ORIGINAL_DOI}</th><td>Original Statistik DOI = 30 x ( {STDEV} / {RERATA} )</td></tr>
							<tr><th>{FREQ}</th><td>Frekuensi order = 7 hari (atau 30 hari untuk perhitungan gudang)</td></tr>
							<tr><th>{CONSIDER_DOI}</th><td>Statistik DOI consider order memilih yang lebih besar antara {ORIGINAL_DOI} atau {FREQ}</td></tr>
							<tr><th>{STOCK}</th><td>Stock saat ini</td></tr>
							<tr><th colspan="2" class="text-center">PERHITUNGAN RUMUS</th></tr>

							<tr><th>{MIN_STOK}</th><td>MIN STOCK = ( {RERATA} / 30 ) x {FREQ} </td></tr>

							<tr><th>{MAX_STOCK}</th><td>MAX STOCK = ( {RERATA} / 30 ) x {CONSIDER_DOI} </td></tr>

							<tr><th>{LIMIT_ORDER}</th><td>LIMIT ORDER = {MAX_STOCK} - {STOCK} + ( ( {RERATA} / 30 ) x {FREQ} )</td></tr>
						</table>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	var data_yang_di_edit = {};
	var datayangdisimpan ='' ;
	var jumlahPerubahanDataYangSudahDilakukan = 0;

	$(document).ready(function () {
		ambil_data_list_barang();
		$('#nama_barang').keypress(function(e) {
			if(e.which == 13) {
				ambil_data_list_barang();
				return false;
			}
		});
		$('#tampilkandata').on('click', function(event) {
			ambil_data_list_barang();
		});
		$('#tabRumus a').click(function (e) {
			e.preventDefault()
			$(this).tab('show')
		})

		$('#jnsBarang').change(function() {
			var jenis_barang = $('#jnsBarang').val();
			if(jenis_barang==='all'){
				$('#kelompokbarang').html('');
				$('#kelompokbarang').attr('disabled', 'disabled');
				ambil_data_stok_opname();
				return false;
			}

			$.ajax({
				url: '<?php echo site_url('master/mst_farmasi/load_kelompok_barang') ?>',
				type: 'post',
				data: {jenis_barang:jenis_barang},
				dataType: 'json',
				success: function(response) {
					$('#kelompokbarang').html('');
					$('#kelompokbarang').attr('disabled', false);
					for(var i=0;i<response.length;i++){
						$('#kelompokbarang').append($("<option/>", {
							value: response[i].RKBRGM_KODE,
							text: response[i].RKBRGM_NAMA
						}));
					}
					$("#kelompokbarang").val($("#periode_stok_opname option:last").val());
				}
			});
			return false;
		});

	});

	var objectData ;
	objectData = [];
	var objectDataStok;
	objectDataStok=[];
	var tglLastBatch="";
	var tglLastBatchSerapan="";

	function callInitHandontable(){
		if($("#input_gudang_id").val()=='<?php echo FARMASI_MINS_KODE_GUDANG ?>'){
			init_handsontable_gudang();
		}else{
			init_handsontable_unit();
		}
	}


	function ambil_data_list_barang(){
		var input_gudang_id = $('#input_gudang_id').val();
		var jenis_barang =$('#jnsBarang').val();
		var kelompok_barang =$('#kelompokbarang').val();
		var tipebarang = $('input:radio[name=tipebarang]:checked').val();
		var ht = $('#data_table').handsontable('getInstance');
		if(ht){
			ht.destroy();
		}	
		if(input_gudang_id==''){
			var ht = $('#data_table').handsontable('getInstance');
			if(ht){
				ht.destroy();
			}
			return false;
		}
		
		$("#loading").modal('show');
		$(".containerInfoBarang").css({ display: "none" });
		$.ajax({
			url: "<?php echo site_url('master/mst_barang/getlistminmaxbarang') ?>",
			dataType: "json",
			type: 'POST',
			data :  {
				MST_UNIT_INST_MINS_KODE : $('#input_gudang_id').val(),
				ROWDATA : $('#formkartustok').serializeObject(),
			},
			success: function (response) {
				$("#infoitem").html(" | "+ $("#input_gudang_id option:selected" ).text()+" | MENAMPILKAN "+response.data.length+" DATA.");
				if(response.lastBatch){
					tglLastBatch = response.lastBatch.MMBM_TGL_BATCH;
					if(response.isGudang){
						tglLastBatchSerapan = response.lastBatch.MMBM_TGL_BATCH;
					}else{
						tglLastBatchSerapan = "";
					}
				}else{
					tglLastBatch = "";
					tglLastBatchSerapan = "";
				}
				objectData = response.data;
				callInitHandontable();
				
				$("#loading").modal('hide');
			}
		})
		.fail(function(jqXHR, textStatus) {
			$("#infoitem").html("");
			alert("Gagal mengambil data kartu stok");
			objectData = [];
			callInitHandontable();
			$("#loading").modal('hide');
		});
	}
	

	function init_handsontable_gudang(){
		$("#load_data_table").html(' ');
		var ht = $('#data_table').handsontable('getInstance');
		if(ht){
			ht.destroy();
		}

		var kolom_number = function (instance, td, row, col, prop, value, cellProperties) {
			Handsontable.TextCell.renderer.apply(this, arguments);
			$(td).css({
				textAlign:'center'
			});
		};

		let headerCustom = '<tr><th rowspan=3></th><th rowspan=3><div class="relative"><span class="colHeader">KODE</span></div></th><th rowspan=3><div class="relative"><span class="colHeader">NAMA BARANG</span></div></th><th rowspan=3><div class="relative"><span class="colHeader">JENIS</span></div></th><th rowspan=3><div class="relative"><span class="colHeader">KELOMPOK</span></div></th>' +
			'<th colspan=2><div class="relative"><span class="colHeader">BATCH SERAPAN</span><p class="tglLastBatchSerapan"></p></div></th>'+
			'<th colspan=2><div class="relative"><span class="colHeader">BATCH UNIT</span><p class="tglBatch"></p></div></th>'+
			'<th colspan=2><div class="relative"><span class="colHeader">BATCH APL</span><p class="tglBatchAPL"></p></div></th>'+
			'<th rowspan=3><div class="relative"><span class="colHeader"><strong>MIN<br>STOK</strong> <div class="small-loading-bar hide"></div></span></div></th><th rowspan=3><div class="relative"><span class="colHeader"><strong>MAX<br>STOK</strong> <div class="small-loading-bar hide"></div></span></div></th></tr>';

		headerCustom += '<tr>' +
			'<th><div class="relative"><span class="colHeader">MIN</span></div></th>' +
			'<th><div class="relative"><span class="colHeader">MAX</span></div></th>' + 
			'<th><div class="relative"><span class="colHeader">MIN</span></div></th>' + 
			'<th><div class="relative"><span class="colHeader">MAX</span></div></th>' + 
			'<th><div class="relative"><span class="colHeader">MIN</span></div></th>' + 
			'<th><div class="relative"><span class="colHeader">MAX</span></div></th>' + 
			'</tr>';

		/* initialization handsontable */
		$("#data_table").handsontable({
			stretchH: 'all',
			data:  objectData,
			fillHandle: true,
			multiSelect :true,
			enterBeginsEditing :true,
			enterMoves :{row: 0, col: 1},
			autoWrapRow :true,
			rowHeaders:true,
			copyRowsLimit: 5000,
			copyColsLimit: 5000,
			height:700,
			currentRowClassName: 'currentRow',
			outsideClickDeselects:false,	
			dataSchema: {
				id: null,
				MMBM_MAXSTOK:0
			},

			columns: [
			{
				data: 'MBMDS_KODE', 
				type: 'text',
				readOnly:true
			},
			{
				data: 'MBMDS_NAMA_DAGANG', 
				type: 'text',
				readOnly:true
			},{
				data: 'RJBRGM_NAMA', 
				type: 'text',
				readOnly:true
			},{
				data: 'RKBRGM_NAMA', 
				type: 'text',
				readOnly:true
			},{
				data: 'MMBM_MINSTOK_BATCH_SERAP', 
				type: 'numeric',
				format:"0.00",
				readOnly:true
			},{
				data: 'MMBM_MAXSTOK_BATCH_SERAP', 
				type: 'numeric',
				format:"0.00",
				readOnly:true
			},{
				data: 'MMBM_MINSTOK_BATCH_UNIT', 
				type: 'numeric',
				format:"0.00",
				readOnly:true
			},{
				data: 'MMBM_MAXSTOK_BATCH_UNIT', 
				type: 'numeric',
				format:"0.00",
				readOnly:true
			},{
				data: 'MMBM_MINSTOK_BATCH_APL', 
				type: 'numeric',
				format:"0.00",
				readOnly:true
			},{
				data: 'MMBM_MAXSTOK_BATCH_APL', 
				type: 'numeric',
				format:"0.00",
				readOnly:true
			},{
				data: 'MMBM_MINSTOK', 
				type: 'numeric',
				format:"0.00"
			},{
				data: 'MMBM_MAXSTOK', 
				type: 'numeric',
				format:"0.00"
			}

			],
			colWidths: [60, 200, 100,150],
			colHeaders: ["KODE BARANG", "NAMA BARANG","JENIS","KELOMPOK","MAX BATCH","MIN BATCH","MAX BATCH","MIN BATCH","MAX BATCH","MIN BATCH","Min Stok <div class='small-loading-bar hide'></div>", "Max Stok <div class='small-loading-bar hide'></div>"],
			afterGetColHeader: function (col, TH) {
				$("#data_table table thead").html(headerCustom);
				$(".tglBatch").html(tglLastBatch);
				$(".tglBatchAPL").html(tglLastBatch);
				$(".tglLastBatchSerapan").html(tglLastBatchSerapan);
			},
			beforeKeyDown : function (event){
				var sel = $('#data_table').handsontable('getSelected');
				if (event.keyCode === 13) {
					if(sel[1] == 3){

					}
				}
			},
			cells: function (row, col, prop) {
				this.renderer = tabelDetilRenderer;
			},
			afterChange: function(chg, src) {
				if (src === 'edit' || src==='paste') {
					if (chg) {
						if(chg[0][2] !== chg[0][3]) {
							var ht = $('#data_table').handsontable('getInstance');
							if(chg[0][1] == 'MMBM_MINSTOK' || chg[0][1] == 'MMBM_MAXSTOK') {
								if(chg[0][2] !== chg[0][3]) {
									data_yang_di_edit[chg[0][0]] = ht.getDataAtRow(chg[0][0]);
									datayangdisimpan = ht.getDataAtRow(chg[0][0]);
									simpanminmaxstok();
								};
							}
						}
					}
				}

			}
		});

	}



	function init_handsontable_unit(){
		$("#load_data_table").html(' ');
		var ht = $('#data_table').handsontable('getInstance');
		if(ht){
			ht.destroy();
		}

		var kolom_number = function (instance, td, row, col, prop, value, cellProperties) {
			Handsontable.TextCell.renderer.apply(this, arguments);
			$(td).css({
				textAlign:'center'
			});
		};

		let headerCustom = '<tr><th rowspan=3></th><th rowspan=3><div class="relative"><span class="colHeader">KODE</span></div></th><th rowspan=3><div class="relative"><span class="colHeader">NAMA BARANG</span></div></th><th rowspan=3><div class="relative"><span class="colHeader">JENIS</span></div></th><th rowspan=3><div class="relative"><span class="colHeader">KELOMPOK</span></div></th>'+
			'<th colspan=2><div class="relative"><span class="colHeader">BATCH UNIT</span><p class="tglBatch"></p></div></th>'+
			'<th colspan=2><div class="relative"><span class="colHeader">BATCH APL</span><p class="tglBatchAPL"></p></div></th>'+
			'<th rowspan=3><div class="relative"><span class="colHeader"><strong>MIN<br>STOK</strong> <div class="small-loading-bar hide"></div></span></div></th><th rowspan=3><div class="relative"><span class="colHeader"><strong>MAX<br>STOK</strong> <div class="small-loading-bar hide"></div></span></div></th></tr>';

		headerCustom += '<tr>' +
			'<th><div class="relative"><span class="colHeader">MIN</span></div></th>' +
			'<th><div class="relative"><span class="colHeader">MAX</span></div></th>' + 
			'<th><div class="relative"><span class="colHeader">MIN</span></div></th>' + 
			'<th><div class="relative"><span class="colHeader">MAX</span></div></th>' + 
			'</tr>';

		/* initialization handsontable */
		$("#data_table").handsontable({
			stretchH: 'all',
			data:  objectData,
			fillHandle: true,
			multiSelect :true,
			enterBeginsEditing :true,
			enterMoves :{row: 0, col: 1},
			autoWrapRow :true,
			rowHeaders:true,
			copyRowsLimit: 5000,
			copyColsLimit: 5000,
			height:700,
			currentRowClassName: 'currentRow',
			outsideClickDeselects:false,	
			dataSchema: {
				id: null,
				MMBM_MAXSTOK:0
			},

			columns: [
			{
				data: 'MBMDS_KODE', 
				type: 'text',
				readOnly:true
			},
			{
				data: 'MBMDS_NAMA_DAGANG', 
				type: 'text',
				readOnly:true
			},{
				data: 'RJBRGM_NAMA', 
				type: 'text',
				readOnly:true
			},{
				data: 'RKBRGM_NAMA', 
				type: 'text',
				readOnly:true
			},{
				data: 'MMBM_MINSTOK_BATCH_UNIT', 
				type: 'numeric',
				format:"0.00",
				readOnly:true
			},{
				data: 'MMBM_MAXSTOK_BATCH_UNIT', 
				type: 'numeric',
				format:"0.00",
				readOnly:true
			},{
				data: 'MMBM_MINSTOK_BATCH_APL', 
				type: 'numeric',
				format:"0.00",
				readOnly:true
			},{
				data: 'MMBM_MAXSTOK_BATCH_APL', 
				type: 'numeric',
				format:"0.00",
				readOnly:true
			},{
				data: 'MMBM_MINSTOK', 
				type: 'numeric',
				format:"0.00"
			},{
				data: 'MMBM_MAXSTOK', 
				type: 'numeric',
				format:"0.00"
			}

			],
			colWidths: [60, 200, 100,150],
			colHeaders: ["KODE BARANG", "NAMA BARANG","JENIS","KELOMPOK","MAX BATCH","MIN BATCH","MAX BATCH","MIN BATCH","Min Stok <div class='small-loading-bar hide'></div>", "Max Stok <div class='small-loading-bar hide'></div>"],
			afterGetColHeader: function (col, TH) {
				$("#data_table table thead").html(headerCustom);
				$(".tglBatch").html(tglLastBatch);
				$(".tglBatchAPL").html(tglLastBatch);
				$(".tglLastBatchSerapan").html(tglLastBatchSerapan);
			},
			beforeKeyDown : function (event){
				var sel = $('#data_table').handsontable('getSelected');
				if (event.keyCode === 13) {
					if(sel[1] == 3){

					}
				}
			},
			cells: function (row, col, prop) {
				this.renderer = tabelDetilRenderer;
			},
			afterChange: function(chg, src) {
				if (src === 'edit' || src==='paste') {
					if (chg) {
						if(chg[0][2] !== chg[0][3]) {
							var ht = $('#data_table').handsontable('getInstance');
							if(chg[0][1] == 'MMBM_MINSTOK' || chg[0][1] == 'MMBM_MAXSTOK') {
								if(chg[0][2] !== chg[0][3]) {
									data_yang_di_edit[chg[0][0]] = ht.getDataAtRow(chg[0][0]);
									datayangdisimpan = ht.getDataAtRow(chg[0][0]);
									simpanminmaxstok();
								};
							}
						}
					}
				}

			}
		});

	}

	function tabelDetilRenderer(instance, td, row, col, prop, value, cellProperties) {
		$(td).css({background:'#fffff',color:'#000'});
		if (cellProperties.type === 'checkbox') {
			Handsontable.CheckboxCell.renderer.apply(this, arguments);
		}
		else if (cellProperties.type === 'numeric') {
			Handsontable.NumericCell.renderer.apply(this, arguments);
		}
		else if (cellProperties.type === 'autocomplete') {
			Handsontable.AutocompleteCell.renderer.apply(this, arguments);
			td.style.fontStyle = 'italic';
			td.title = 'Ketik untuk menampilkan pilihan...';
		}
		else{
			Handsontable.TextCell.renderer.apply(this, arguments);
		};

		if(prop==='MMBM_MINSTOK' || prop==='MMBM_MAXSTOK'){
			
		}else{
			$(td).css({background:'#eeeeee',color:'#000'});
			
		};



	}; 

	function simpanminmaxstok(){
		$(".small-loading-bar").removeClass("hide");
		$.ajax({
			url: "<?php echo site_url('master/mst_barang/simpanminmaxstok') ?>",
			dataType: "json",
			type: 'POST',
			data :  {
				MST_UNIT_INST_MINS_KODE : $('#input_gudang_id').val(),
				ROWDATA : datayangdisimpan,
			},
			success: function (response) {
				$(".small-loading-bar").addClass("hide");
			}
		})
		.fail(function(jqXHR, textStatus) {
			bootbox.alert("Gagal Simpan");
			$(".small-loading-bar").addClass("hide");
		});
	}


	function export_excel(){
		var urldownload = "<?php echo site_url('master/mst_barang/downloadxls'); ?>";
		$.fileDownload(urldownload, {
			preparingMessageHtml: "Memproses laporan ...",
			failMessageHtml: "Terjadi kesalahan saat memproses laporan, silahkan hubungi administrator IT.",
			httpMethod: "POST",
			dataType: "json",
			data: {
				MST_UNIT_INST_MINS_KODE : $('#input_gudang_id').val(),
				ROWDATA : datayangdisimpan,
			}
		});
		return false; 
	}

	function doBatchMinMax(){

		let namagudang = $("#input_gudang_id option:selected").text();
		let txtrumus =  '<?php echo $rumus_unit ?>';
		let pilihSouce = '';
		if($("#input_gudang_id").val()=='<?php echo FARMASI_MINS_KODE_GUDANG ?>'){
			txtrumus =  '<?php echo $rumus_gudang ?>';	
			pilihSouce = '<br>Sumber data mana yang ingin Anda jadikan default nilai minimum dan maximum unit gudang?<br><input id="pilihansouceminmax" type="radio" checked name="sourceMinMax" value="unit"> Unit Instalasi Gudang  <input id="pilihansouceminmax" type="radio" name="sourceMinMax" value="serapan"> Serapan Seluruh Unit Farmasi<br>';
		}
		let dialog = bootbox.dialog({
			title: 'BATCH MINIMUM MAXIMUM MASTER BARANG',
			message:"<strong> <h3>PROSES BATCH " + namagudang +"</h3>"
			+pilihSouce+" "
			+"<br>Perhitungan ini dilakukan pada barang yang memiliki serapan"
			+"<br>Anda yakin ingin melanjutkan proses batch?</strong>",
			size: 'large',
			buttons: {
				cancel: {
					label: "TIDAK",
					className: 'btn-danger',
					callback: function(){
						console.log('Custom cancel clicked');
					}
				},
				ok: {
					label: "YA, YAKIN",
					className: 'btn-info',
					callback: function() {
						$("#loading").modal('show');
						$.ajax({
							timeout: 6000000,
							url: "<?php echo site_url('master/mst_barang/batchminmax') ?>",
							dataType: "json",
							type: 'POST',
							data :  {
								MST_UNIT_INST_MINS_KODE : $('#input_gudang_id').val(),
								ROWDATA : $('#formkartustok').serializeObject(),
								sourceMinMax : $('input[name="sourceMinMax"]:checked').val(),
							},
							success: function (response) {
								$("#loading").modal('hide');
								bootbox.dialog({
									title: 'INFORMASI',
									message: response.msg,
									buttons: {
										ok: {
											label: "OK",
											className: 'btn-info',
											callback: function() {

											}
										}
									}

								});
								//bootbox.alert(response.msg);
								if(response.status){
									ambil_data_list_barang();
								}
							}
						})
						.fail(function(jqXHR, textStatus) {
							bootbox.alert("Gagal memproses data.");
							$("#loading").modal('hide');
						});
					}
				}
			}
		});
	}

	
	const form = document.querySelector('form');
	form.addEventListener('submit', function(event) {
		if (event.keyCode === 13) {
			event.preventDefault();
		}
	});


	$(document).on('keydown', function(evt) {
		
		if (evt.keyCode == 9 || evt.keyCode == 13) {
			evt.preventDefault();
		};
		
	});


</script>