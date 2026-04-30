<style type="text/css">
	.container {
		width: 95%;
	}
	.btn-purple:not([disabled]) {
		background-color: #434091 !important;
		background-image: linear-gradient(to bottom, #615f8d, #322f91) !important;
	}
	.btn-green:not([disabled]) {
		background-color: #72b959 !important;
		background-image: linear-gradient(to bottom, #91d37a, #67bb49) !important;
	}
	.add-on {
		margin-top: 0px !important;
	}
	.input-append i.icon-calendar {
		margin-top: -1px !important;
	}
	.input-prepend .left-col {
		width: 120px;
		margin-bottom: 2px;
		text-align: left;
	}
	.input-prepend .right-col {
		width: 70px;
		margin-bottom: 2px;
		text-align: left;
	}
	.input-append input {
		border-radius: 0px;
	}
	#form_pencatatan div.input-prepend {
		display: block;
	}
	input.date-single {
		width: 178px;
	}
	input.date-double {
		width: 72px;
	}
	input.input-double {
		width: 85px;
	}
	input.input-double-mid {
		border-radius: 0px !important;
	}
	.add-on-mid {
		border-radius: 0px !important;
	}

    div.wrapper-judul {
        background-color: #333;
        color:#FFFFFF;
        margin: 0px;
        text-align: justify;
        /*width: 1250px;*/
        width: 100%;
    }
    h4.judul {
        display: inline-block;
        margin: 10px;
        padding: 0px;
        color: #FFFFFF;
    }
    table.dataTable tr {
        cursor: pointer;
    }
    table.dataTable tr.odd {
        background-color: #eeeeee;
    }
	.dataTables_wrapper th {
		background-color: #f6f6f6;
		text-align: center;
	}
	.dataTable thead th {
		vertical-align: middle;
	}
	.dataTables_wrapper .dataTables_paginate .paginate_button.current, .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
		color: #333333 !important;
		border: 1px solid #cacaca;
		background-color: white;
	}
	.col-center {
		text-align: center;
	}
	.nowrap {
		white-space: nowrap;
	}
	.pencatatan-input-barcode {
		width: 80px;
	}
	.tr-to-delete {
		text-decoration: line-through;
	}
	.td-to-delete {
		color: red;
		text-decoration: line-through;
	}

	#modal_pencatatan_pencarian {
		width: 760px;
	}
	#modal_pencatatan_hapus, #modal_distribusi_hapus {
		width: 380px;
	}

	#form_rekapitulasi .input-prepend .left-col {
		width: 88px;
	}
	#form_rekapitulasi .input-prepend .left-col.medium {
		width: 83px;
	}
	#form_rekapitulasi .input-prepend .left-col.small {
		width: 80px;
	}
	#form_rekapitulasi input.input-small {
		width: 100px;
	}
	#form_rekapitulasi select.input-small {
		width: 110px;
	}
	#form_rekapitulasi input.input-double-small {
		width: 32px;
	}
	#form_rekapitulasi select.input-large {
		width: 278px;
	}
	#form_rekapitulasi input.date-double-large {
		width: 103px;
	}

	#tbl_pencatatan td.is-green {
		background-color: lime;
	}
	#tbl_pencatatan td.is-red {
		background-color: red;
	}
	#tbl_pencatatan td.is-yellow {
		background-color: yellow;
	}
	#tbl_rekapitulasi td.is-green {
		background-color: lime;
	}
	#tbl_rekapitulasi td.is-red {
		background-color: red;
	}
	#tbl_rekapitulasi td.is-yellow {
		background-color: yellow;
	}
</style>
<div class="row-fluid" style="margin-bottom: 10px;">
	<span class="blinker right"><?php echo $title ?></span>
</div>
<div class="row-fluid well">
	<div class="row-fluid" style="height: 19px; margin-top: 5px;">
		<h4>FILTER</h4>
	</div>
	<div class="row-fluid">
		<form id="form_rekapitulasi" class="form-inline">
			<!-- <div style="max-width: 1280px;"> -->
			<div style="">
				<div class="span11">
					<div class="span3">
						<div class="input-prepend">
							<span class="add-on left-col">
								<label>Waktu Pencatatan</label>
							</span>
							<div class="input-append date">
								<input type="text" class="date-double-large" id="input_rekapitulasi_waktu_pencatatan_awal" name="waktu_pencatatan_awal" readonly>
								<span class="add-on add-on-mid">
									<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
								</span>
							</div>
							<div class="input-append date">
								<input type="text" class="date-double-large" id="input_rekapitulasi_waktu_pencatatan_akhir" name="waktu_pencatatan_akhir" readonly>
								<span class="add-on">
									<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
								</span>
							</div>
						</div>
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="select_rekapitulasi_petugas">Petugas</label>
							</span>
							<select id="select_rekapitulasi_petugas" class="input-large" name="petugas">
								<?php echo $option_petugas ?>
							</select>
						</div>
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="select_rekapitulasi_status_distribusi">Status Distribusi</label>
							</span>
							<select id="select_rekapitulasi_status_distribusi" class="input-large" name="status_distribusi">
								<option value="">...</option>
								<option value="1">Sudah</option>
								<option value="2">Belum</option>
							</select>
						</div>
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="select_rekapitulasi_status_pengiriman">Status Pengiriman</label>
							</span>
							<select id="select_rekapitulasi_status_pengiriman" class="input-large" name="status_pengiriman">
								<option value="">...</option>
								<option value="1">Sudah</option>
								<option value="2">Belum</option>
							</select>
						</div>
					</div>
					<div class="span2" style="margin-left: 0px;">
						<div class="input-prepend">
							<span class="add-on left-col small">
								<label for="select_rekapitulasi_tempat_penyimpanan">Penyimpanan</label>
							</span>
							<select id="select_rekapitulasi_tempat_penyimpanan" class="input-small" name="tempat_penyimpanan">
								<?php echo $option_master_penyimpanan_all ?>
							</select>
						</div>
						<div class="input-prepend">
							<span class="add-on left-col small">
								<label>No. Rak</label>
							</span>
							<input type="text" class="input-small" id="input_rekapitulasi_no_rak" name="no_rak">
						</div>
						<div class="input-prepend">
							<span class="add-on left-col small">
								<label>No. Baris</label>
							</span>
							<input type="number" class="input-small" id="input_rekapitulasi_no_baris" name="no_baris" min ="1">
						</div>
					</div>
					<div class="span3" style="text-align: right;">
						<div class="input-prepend">
							<span class="add-on left-col medium">
								<label>Waktu Aftap</label>
							</span>
							<div class="input-append date">
								<input type="text" class="date-double-large" id="input_rekapitulasi_waktu_aftap_awal" name="waktu_aftap_awal" readonly>
								<span class="add-on add-on-mid">
									<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
								</span>
							</div>
							<div class="input-append date">
								<input type="text" class="date-double-large" id="input_rekapitulasi_waktu_aftap_akhir" name="waktu_aftap_akhir" readonly>
								<span class="add-on">
									<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
								</span>
							</div>
						</div>
						<div class="input-prepend">
							<span class="add-on left-col medium">
								<label for="select_rekapitulasi_jenis_komponen">Jenis Komponen</label>
							</span>
							<select id="select_rekapitulasi_jenis_komponen" class="input-large" name="jenis_komponen">
								<?php echo $option_jenis_komponen ?>
							</select>
						</div>
						<div class="input-prepend">
							<span class="add-on left-col medium">
								<label for="select_rekapitulasi_kategori_volume">Kategori Volume</label>
							</span>
							<select id="select_rekapitulasi_kategori_volume" class="input-large" name="kategori_volume">
								<?php echo $option_kategori_volume ?>
							</select>
						</div>
					</div>
					<div class="span2" style="text-align: right;">
						<div class="input-prepend">
							<span class="add-on left-col small">
								<label for="input_rekapitulasi_no_barcode">No. Barcode</label>
							</span>
							<input type="text" class="input-small" id="input_rekapitulasi_no_barcode" name="no_barcode">
						</div>
						<div class="input-prepend">
							<span class="add-on left-col small">
								<label for="input_rekapitulasi_no_kantong">No. Kantong</label>
							</span>
							<input type="text" class="input-small" id="input_rekapitulasi_no_kantong" name="no_kantong">
						</div>
						<div class="input-prepend">
							<span class="add-on left-col small">
								<label for="select_rekapitulasi_kategori_volume">Golongan Darah</label>
							</span>
							<select id="select_rekapitulasi_golongan_darah" class="input-small" name="golongan_darah">
								<?php echo $option_golongan_darah ?>
							</select>
						</div>
					</div>
					<div class="span2" style="text-align: right;">
						<div class="input-prepend">
							<span class="add-on left-col small">
								<label for="input_rekapitulasi_no_bol">No. BOL</label>
							</span>
							<input type="text" class="input-small" id="input_rekapitulasi_no_bol" name="no_bol">
						</div>
						<div class="input-prepend">
							<span class="add-on left-col small">
								<label for="input_rekapitulasi_box_barcode">Box Barcode</label>
							</span>
							<input type="text" class="input-small" id="input_rekapitulasi_box_barcode" name="box_barcode">
						</div>
						<div class="input-prepend">
							<span class="add-on left-col small">
								<label for="select_rekapitulasi_status_expired">Expired</label>
							</span>
							<select id="select_rekapitulasi_status_expired" class="input-small" name="status_expired">
								<option value="">...</option>
								<option value="1">Expired</option>
								<option value="2">Belum Expired</option>
							</select>
						</div>
					</div>
				</div>
				<div class="span1 well" style="margin-left: -30px; width: 180px;">
					<table id="tbl_rekapitulasi_volume_harga" cellpadding="0.8">
						<tr>
							<td style="width: 90px;"><h5>Volume Total</h5></td>
							<td><h5>:&nbsp;&nbsp;</h5></td>
							<td><h5 id="h5_volume_total"></h5></td>
						</tr>
						<tr>
							<td><h5>Nilai Plasma</h5></td>
							<td><h5>:&nbsp;&nbsp;</h5></td>
							<td><h5 id="h5_nilai_plasma"></h5></td>
						</tr>
						<tr>
							<td colspan="3" style="font-size: 10px; text-align: right;">Rp 1.152.000,00 / liter plasma</td>
						</tr>
						<tr>
							<td colspan="3" style="font-size: 9px; text-align: right;">(KMK No. HK.01.07/MENKES/124/2024)</td>
						</tr>
					</table>
				</div>
			</div>
		</form>
	</div>
	<div class="row-fluid" style="margin-top: 5px;">
		<div class="row-fluid wrapper-judul">
			<div class="span6">
				<h4 class="judul">REKAPITULASI PENYIMPANAN</h4>
			</div>
			<div class="span6">
				<div class="btn-group right" style="margin-top: 6px; ">
					<button type="button" id="btn_rekapitulasi_download" class="btn btn-success"><i class="fa fa-download"></i>&nbsp;Download</button>
					<button type="button" id="btn_rekapitulasi_cari" class="btn btn-info" onclick="cari_rekapitulasi()"><i class="fa fa-search"></i>&nbsp;Cari</button>
				</div>
			</div>
		</div>
	</div>
	<div class="row-fluid">
		<table class="" id="tbl_rekapitulasi">
			<thead>
				<tr>
					<th rowspan="2">No.</th>
					<th rowspan="2">Noreg. Pencatatan</th>
					<th rowspan="2">No. Barcode</th>
					<th rowspan="2">No. Kantong</th>
					<th rowspan="2">Gol. Darah</th>
					<th rowspan="2">Tgl. Aftap</th>
					<th rowspan="2">Tgl. Aftap Sort</th>
					<th rowspan="2">Tgl. Exp.</th>
					<th rowspan="2">Tgl. Exp. Sort</th>
					<th rowspan="2">Jenis</th>
					<th rowspan="2">Volume (ml)</th>
					<th colspan="2">Sifilis</th>
					<th colspan="2">HBsAg</th>
					<th colspan="2">HCV</th>
					<th colspan="2">HIV</th>
					<th colspan="2">NAT</th>
					<th rowspan="2">Status Distribusi</th>
					<th rowspan="2">Box Barcode</th>
					<th rowspan="2">Status Pengiriman</th>
					<th rowspan="2">No. BOL</th>
				</tr>
				<tr>
					<th>S/CO</th>
					<th>Hasil</th>
					<th>S/CO</th>
					<th>Hasil</th>
					<th>S/CO</th>
					<th>Hasil</th>
					<th>S/CO</th>
					<th>Hasil</th>
					<th>S/CO</th>
					<th>Hasil</th>
				</tr>
			</thead>
			<tbody></tbody>
		</table>
	</div>
</div>

<div id="loading" class="modal hide fade" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif"><span id="notif" class="label label-important">Data sedang diproses. Mohon ditunggu.</span></div>
</div>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script type="text/javascript">
	let tabel_rekapitulasi;
	$(document).ready(function() {
		$('.date').datetimepicker({
			language: 'pt-BR',
			format: 'dd-MM-yyyy hh:mm:ss',
			pickTime: true,
			autoclose: true
		});
		$('.date-only').datetimepicker({
			language: 'pt-BR',
			format: 'dd-MM-yyyy',
			pickTime: false,
			autoclose: true
		});
		tabel_rekapitulasi = $('#tbl_rekapitulasi').DataTable({
			scrollY: '480px',
			scrollX: true,
			paging: false,
			dom: 'ft',
			orderable: true,
			searching: true,
			columnDefs: [
				{targets: [5], orderData: [6]},
				{targets: [7], orderData: [8]}
			],
			columns: [
				{data: null, name: 'no', className: 'col-center nowrap', orderable: false},
				{data: 'noreg_pencatatan', className: 'noreg_pencatatan col-center nowrap'},
				{data: 'no_barcode', className: 'no_barcode col-center nowrap'},
				{data: 'no_kantong', className: 'no_kantong col-center nowrap'},
				{data: 'goldar', className: 'goldar col-center nowrap'},
				{data: 'tgl_aftap', className: 'tgl_aftap col-center nowrap'},
				{data: 'tgl_aftap_sort', className: 'tgl_aftap_sort col-center nowrap', visible: false},
				{data: 'tgl_expired', className: 'tgl_expired col-center nowrap'},
				{data: 'tgl_expired_sort', className: 'tgl_expired_sort col-center nowrap', visible: false},
				{data: 'jenis', className: 'jenis col-center nowrap'},
				{data: 'volume', className: 'volume col-center nowrap'},
				{data: 'sifilis_sco', className: 'sifilis_sco col-center nowrap'},
				{data: 'sifilis_hasil', className: 'sifilis_hasil col-center nowrap'},
				{data: 'hbsag_sco', className: 'hbsag_sco col-center nowrap'},
				{data: 'hbsag_hasil', className: 'hbsag_hasil col-center nowrap'},
				{data: 'hcv_sco', className: 'hcv_sco col-center nowrap'},
				{data: 'hcv_hasil', className: 'hcv_hasil col-center nowrap'},
				{data: 'hiv_sco', className: 'hiv_sco col-center nowrap'},
				{data: 'hiv_hasil', className: 'hiv_hasil col-center nowrap'},
				{data: 'nat_sco', className: 'nat_sco col-center nowrap'},
				{data: 'nat_hasil', className: 'nat_hasil col-center nowrap'},
				{data: 'status_distribusi', className: 'status_distribusi col-center nowrap'},
				{data: 'box_barcode', className: 'box_barcode col-center nowrap'},
				{data: 'status_pengiriman', className: 'status_pengiriman col-center nowrap'},
				{data: 'no_bol', className: 'no_bol col-center nowrap'}
			],
			rowCallback: function(row, data, index) {
				var no = index + 1;
				$(row).find('td:eq(0)').html(no);
				coloring_callback(row, data);
			}
		});
		$(document).on('click', '#btn_rekapitulasi_download', function () {
			let urldownload = "<?php echo site_url('uptd/laporan_distribusi_eksternal/download_rekapitulasi') ?>";
			$.fileDownload(urldownload, {
				preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
				failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
				httpMethod: "POST",
				data: $('#form_rekapitulasi').serialize()
			});
			return false;
		});
	})
	function coloring_callback(row, data) {
		if (data.sifilis_sco !== '-') {
			if (parseFloat(data.sifilis_sco) < 0.50) {
				$(row).find('td.sifilis_sco').addClass('is-green');
			} else if (parseFloat(data.sifilis_sco) >= 0.50 && parseFloat(data.sifilis_sco) < 0.80) {
				$(row).find('td.sifilis_sco').addClass('is-yellow');
			} else if (parseFloat(data.sifilis_sco) >= 0.80) {
				$(row).find('td.sifilis_sco').addClass('is-red');
			}
		}
		if (data.sifilis_hasil === 'Non Reaktif') {
			$(row).find('td.sifilis_hasil').addClass('is-green');
		} else if (data.sifilis_hasil === 'Reaktif') {
			$(row).find('td.sifilis_hasil').addClass('is-red');
		}

		if (data.hbsag_sco !== '-') {
			if (parseFloat(data.hbsag_sco) < 0.50) {
				$(row).find('td.hbsag_sco').addClass('is-green');
			} else if (parseFloat(data.hbsag_sco) >= 0.50 && parseFloat(data.hbsag_sco) < 0.80) {
				$(row).find('td.hbsag_sco').addClass('is-yellow');
			} else if (parseFloat(data.hbsag_sco) >= 0.80) {
				$(row).find('td.hbsag_sco').addClass('is-red');
			}
		}
		if (data.hbsag_hasil === 'Non Reaktif') {
			$(row).find('td.hbsag_hasil').addClass('is-green');
		} else if (data.hbsag_hasil === 'Reaktif') {
			$(row).find('td.hbsag_hasil').addClass('is-red');
		}

		if (data.hcv_sco !== '-') {
			if (parseFloat(data.hcv_sco) < 0.50) {
				$(row).find('td.hcv_sco').addClass('is-green');
			} else if (parseFloat(data.hcv_sco) >= 0.50 && parseFloat(data.hcv_sco) < 0.80) {
				$(row).find('td.hcv_sco').addClass('is-yellow');
			} else if (parseFloat(data.hcv_sco) >= 0.80) {
				$(row).find('td.hcv_sco').addClass('is-red');
			}
		}
		if (data.hcv_hasil === 'Non Reaktif') {
			$(row).find('td.hcv_hasil').addClass('is-green');
		} else if (data.hcv_hasil === 'Reaktif') {
			$(row).find('td.hcv_hasil').addClass('is-red');
		}

		if (data.hiv_sco !== '-') {
			if (parseFloat(data.hiv_sco) < 0.50) {
				$(row).find('td.hiv_sco').addClass('is-green');
			} else if (parseFloat(data.hiv_sco) >= 0.50 && parseFloat(data.hiv_sco) < 0.80) {
				$(row).find('td.hiv_sco').addClass('is-yellow');
			} else if (parseFloat(data.hiv_sco) >= 0.80) {
				$(row).find('td.hiv_sco').addClass('is-red');
			}
		}
		if (data.hiv_hasil === 'Non Reaktif') {
			$(row).find('td.hiv_hasil').addClass('is-green');
		} else if (data.hiv_hasil === 'Reaktif') {
			$(row).find('td.hiv_hasil').addClass('is-red');
		}

		if (data.nat_sco !== '-') {
			if (parseFloat(data.nat_sco) < 0.50) {
				$(row).find('td.nat_sco').addClass('is-green');
			} else if (parseFloat(data.nat_sco) >= 0.50 && parseFloat(data.nat_sco) < 0.80) {
				$(row).find('td.nat_sco').addClass('is-yellow');
			} else if (parseFloat(data.nat_sco) >= 0.80) {
				$(row).find('td.nat_sco').addClass('is-red');
			}
		}
		if (data.nat_hasil === 'Non Reaktif') {
			$(row).find('td.nat_hasil').addClass('is-green');
		} else if (data.nat_hasil === 'Reaktif') {
			$(row).find('td.nat_hasil').addClass('is-red');
		}
	}
	function cari_rekapitulasi() {
		$.ajax({
			url: "<?php echo site_url('uptd/laporan_distribusi_eksternal/get_rekapitulasi'); ?>",
			type: 'post',
			dataType: 'json',
			data: $('#form_rekapitulasi').serializeObject(),
			beforeSend: function () {
				$('#loading').modal('show');
				tabel_rekapitulasi.search('').columns().search('').draw();
			},
			success: function (response) {
				if (response.status) {
					tabel_rekapitulasi.clear().draw();
					tabel_rekapitulasi.rows.add(response.data).draw();
					tabel_rekapitulasi.columns.adjust();
					$('#h5_volume_total').html(response.total_volume);
					$('#h5_nilai_plasma').html(format_koma(response.total_harga));
				} else {
					bootbox.alert(response.msg);
				}
			},
			error: function () {
				bootbox.alert('Terjadi kesalahan.');
				$('#loading').modal('hide');
			},
			complete: function () {
				$('#loading').modal('hide');
			}
		});
	}
	function format_koma(angka) {
		return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
	}
</script>