<?php echo init_bootstrap_table(2); ?>
<style type="text/css">
	div.wrapper-judul {
		background-color: #333;
		color: #FFFFFF;
		margin: 0px;
		text-align: justify;
		width: 100%;
	}

	h4.judul {
		display: inline-block;
		margin: 10px;
		padding: 0px;
		color: #FFFFFF;
	}

	.input-prepend .left-col {
		margin-bottom: 2px;
		text-align: left;
		width: 120px;
	}

	.add-on {
		margin-top: 0px !important;
	}

	.wrapper-judul {
		background-color: #333333 !important;
	}

	.fixed-table-container {
		background-color: #FFFFFF !important;
	}

	.input-tanggal {
		width: 106px;
	}
</style>

<div class="row-fluid">
	<span class="blinker right" style="padding-bottom: 5px;">UPTD - LAPORAN PENGIRIMAN DARAH</span>
</div>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false" data-default-loading-modal="">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading-notif" class="label label-important">Sedang memproses data. Mohon tunggu.</span>
	</div>
</div>

<div class="row-fluid well">
	<div class="bs-docs-example">
		<div class="row-fluid">
			<form method="post" action="" class="form-inline" id="form_pengiriman_darah">
				<legend>
					<h4>FILTER PENCARIAN</h4>
				</legend>
				<table width="100%">
					<tr>
						<td width="10%">Tanggal Pengiriman</td>
						<td width="90%">
							<div id="date_tgl_awal_pengiriman_darah" class="input-append date">
								<input type="text" id="input_tgl_awal_pengiriman_darah" name="input_tgl_awal_pengiriman_darah" class="input-tanggal" data-format="dd-MM-yyyy hh:mm" value="<?php echo date('d-m-Y') . ' 00:00'; ?>" />
								<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
							</div> &nbsp;s/d
							<div id="date_tgl_akhir_pengiriman_darah" class="input-append date">
								<input type="text" id="input_tgl_akhir_pengiriman_darah" name="input_tgl_akhir_pengiriman_darah" class="input-tanggal" data-format="dd-MM-yyyy hh:mm" value="<?php echo date('d-m-Y') . ' 00:00'; ?>" />
								<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
							</div>
						</td>
					</tr>
					<tr>
						<td>Lokasi pengiriman</td>
						<td>
							<select name="input_lokasi_pengiriman" id="input_lokasi_pengiriman">
								<option value="">-Semua Lokasi-</option>
								<?php foreach ($lokasi_pengiriman->result() as $lokasi): ?>
									<option value="<?php echo $lokasi->kode_lokasi; ?>"><?php echo $lokasi->nama_lokasi; ?></option>
								<?php endforeach; ?>
							</select>
						</td>
					</tr>
					<tr>
						<td>No. Barcode</td>
						<td>
							<input type="text" name="input_barcode_pengiriman" id="input_barcode_pengiriman">
						</td>
					</tr>
					<tr>
						<td></td>
						<td><button type="button" class="btn btn-success" id="button_search_data_laporan"><i class="fa fa-search"></i> CARI DATA</button></td>
					</tr>
				</table>
			</form>
		</div>
		<div class="row-fluid wrapper-judul">
			<h4 class="judul">DATA PENGIRIMAN DARAH</h4>
			<span class="pull-right" style="margin:5px;"><button class="btn btn-info" type="button" id="button_cetak_laporan"><i class="fa fa-print"></i> Cetak Laporan</button></span>
		</div>
		<div class="row-fluid">
			<table id="table_laporan_pengiriman_darah" data-toggle="table" data-height="350" data-method="post" data-content-type="application/x-www-form-urlencoded">
				<thead>
					<tr>
						<th data-field="no">NO</th>
						<th data-field="tgl_pengiriman">TGL KIRIM</th>
						<th data-field="jam_pengiriman" data-align="center">JAM<br> KIRIM</th>
						<th data-field="no_barcode">NO BARCODE</th>
						<th data-field="no_kantong">NO KANTONG</th>
						<th data-field="golongan_darah" data-align="center">GOL <br>DARAH</th>
						<th data-field="jenis_darah">JENIS KOMP DARAH</th>
						<th data-field="jenis_kantong_darah" data-align="center">JENIS <br>KANTONG</th>
						<th data-field="volume_kantong">VOL DARAH (ml)</th>
						<th data-field="kondisi_kantong" data-align="center">KONDISI <br>KANTONG</th>
						<th data-field="suhu_kantong">SUHU <br>KANTONG (&deg;C)</th>
						<th data-field="sample_edta">SAMPLE <br>EDTA</th>
						<th data-field="volume_sample">VOL SAMPLE (3ml)</th>
						<th data-field="jml_sample" data-align="center">JML <br>SAMPLE</th>
					</tr>
				</thead>
			</table>
		</div>
	</div>
</div>

<script type="text/javascript">
	var LaporanPengirimanDarah = function() {
		self = this;
		this.form_pengiriman_darah = $('#form_pengiriman_darah');
		this.date_tgl_awal_pengiriman_darah = $('#date_tgl_awal_pengiriman_darah');
		this.date_tgl_akhir_pengiriman_darah = $('#date_tgl_akhir_pengiriman_darah');
		this.button_search_data_laporan = $('#button_search_data_laporan');
		this.date_picker = $('.date');
		this.table_laporan_pengiriman_darah = $('#table_laporan_pengiriman_darah');
		this.button_cetak_laporan = $('#button_cetak_laporan');
		this.url_search_laporan = '<?php echo site_url('uptd/laporan_pengiriman_darah/ajax_get_data_laporan'); ?>';
		this.url_cetak_laporan = '<?php echo site_url('uptd/laporan_pengiriman_darah/export_pdf'); ?>';

		this.init_laporan_pengiriman_darah = function() {
			this.date_picker.datetimepicker({
				language: 'pt-BR',
				autoclose: true,
				format: 'dd-MM-yyyy hh:mm',
				endDate: new Date(),
				pickTime: true
			});
		};

		this.load_laporan_pengiriman_darah = function() {
			this.table_laporan_pengiriman_darah.bootstrapTable("refreshOptions", {
				url: self.url_search_laporan,
				queryParams: self.form_pengiriman_darah.serializeObject(),
				onLoadSuccess: function(data, status, jxhr) {
					if (data.length == 0) {
						bootbox.alert("Data tidak ditemukan");
					}
				}
			});
		};

		this.cetak_laporan = function() {
			var form_data = this.form_pengiriman_darah.serialize();
			window.open(this.url_cetak_laporan + '?' + form_data, 'Cetak Laporan', 'height=600,width=900');
			return false;
		};
	}

	var lap_pengiriman_darah = new LaporanPengirimanDarah();
	$(document).ready(function() {
		lap_pengiriman_darah.init_laporan_pengiriman_darah();
		lap_pengiriman_darah.button_search_data_laporan.on("click", function() {
			lap_pengiriman_darah.load_laporan_pengiriman_darah();
		});
		lap_pengiriman_darah.button_cetak_laporan.on("click", function() {
			lap_pengiriman_darah.cetak_laporan();
		});

		$('.input-tanggal').inputmask("99-99-9999 99:99");
	});
</script>