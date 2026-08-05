<style type="text/css">
	.container {
		/*width: 95%;*/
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
	#form_pengiriman textarea {
		resize: none;
		border-radius: 0px 4px 4px 0px;
		margin-bottom: 2px;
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
	.distribusi-input-barcode {
		width: 80px;
	}
	#modal_pengiriman_pencarian, #modal_distribusi_pencarian {
		width: 760px;
	}
	#modal_pengiriman_hapus, #modal_pengiriman_alamat_custom {
		width: 380px;
	}
	.tr-to-delete {
		text-decoration: line-through;
	}
	input.pengiriman-input-box-barcode {
		width: 120px !important;
	}
</style>
<div class="row-fluid">
	<span class="blinker right"><?php echo $title ?></span>
</div>
<div class="row-fluid">
	<div class="btn-group">
		<button type="button" id="btn_pengiriman_tambah" class="btn btn-primary"><i class="fa fa-plus"></i>&nbsp;Tambah Baru</button>
		<button type="button" id="btn_pengiriman_simpan" class="btn btn-success" disabled onclick="simpan_pengiriman()"><i class="fa fa-save"></i>&nbsp;Simpan</button>
		<button type="button" id="btn_pengiriman_ubah" class="btn btn-warning" disabled><i class="fa fa-pencil"></i>&nbsp;Ubah</button>
		<button type="button" id="btn_pengiriman_cari" class="btn btn-info"><i class="fa fa-search"></i>&nbsp;Cari</button>
		<button type="button" id="btn_pengiriman_master" class="btn btn-info btn-green">&nbsp;Master Penerima</button>
		<button type="button" id="btn_pengiriman_alamat" class="btn btn-info">&nbsp;Cetak Alamat</button>
		<button type="button" id="btn_pengiriman_alamat_custom" class="btn btn-primary">&nbsp;Cetak Alamat Custom</button>
		<button type="button" id="btn_pengiriman_packing" class="btn btn-info btn-purple">&nbsp;Cetak Packing Slip</button>
	</div>
</div>
<div class="row-fluid well">
	<div class="row-fluid">
		<form id="form_pengiriman" class="form-inline">
			<div class="span4">
				<div class="input-prepend">
					<span class="add-on left-col">
						<label>Waktu Pengiriman</label>
					</span>
					<div class="input-append date">
						<input type="text" class="date-single" id="input_pengiriman_tgl_kirim" name="tgl_kirim" readonly>
						<span class="add-on">
							<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
						</span>
					</div>
				</div>
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="input_pengiriman_no_bol">No. BOL</label>
					</span>
					<input type="text" id="input_pengiriman_no_bol" name="no_bol" readonly>
				</div>
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="select_pengiriman_petugas">Petugas Pengiriman</label>
					</span>
					<select id="select_pengiriman_petugas" name="petugas" disabled>
						<?php echo $option_petugas ?>
					</select>
				</div>
			</div>
			<div class="span4">
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="select_pengiriman_dikirim_kepada">Dikirim kepada</label>
					</span>
					<select id="select_pengiriman_dikirim_kepada" name="dikirim_kepada" disabled>
						<?php echo $option_instansi_luar ?>
					</select>
				</div>
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="select_pengiriman_ditagihkan_kepada">Ditagihkan kepada</label>
					</span>
					<select id="select_pengiriman_ditagihkan_kepada" name="ditagihkan_kepada" disabled>
						<?php echo $option_cara_bayar ?>
					</select>
				</div>
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="textarea_pengiriman_catatan">Catatan</label>
					</span>
					<textarea id="textarea_pengiriman_catatan" name="catatan" readonly spellcheck="false" rows="3"></textarea>
				</div>
			</div>
			<div class="span4 well" style="margin-left: 30px; width: 300px; padding: 10px;">
				<table id="tbl_rekapitulasi_volume_harga" cellpadding="0.8">
					<tr>
						<td><h5>Jumlah Total</h5></td>
						<td><h5>:&nbsp;&nbsp;</h5></td>
						<td><h5 id="h5_jumlah_total"></h5></td>
					</tr>
					<tr>
						<td style="width: 127px;"><h5>Volume Total (L)</h5></td>
						<td><h5>:&nbsp;&nbsp;</h5></td>
						<td><h5 id="h5_volume_total"></h5></td>
					</tr>
				</table>
			</div>
		</form>
	</div>
	<div class="row-fluid" style="margin-top: 5px;">
		<div class="row-fluid wrapper-judul">
			<div class="span6">
				<h4 class="judul">TRANSAKSI PENGIRIMAN</h4>
			</div>
			<div class="span6">
				<div class="btn-group right" style="margin-top: 6px; ">
					<button type="button" id="btn_pengiriman_download_distribusi" class="btn btn-primary" disabled><i class="fa fa-download"></i>&nbsp;Download</button>
				</div>
				<div class="btn-group right" style="margin-top: 6px; ">
					<button type="button" id="btn_pengiriman_cari_distribusi" class="btn btn-info" disabled><i class="fa fa-search"></i>&nbsp;Cari</button>
					<button type="button" id="btn_pengiriman_tambah_distribusi" class="btn btn-primary" disabled><i class="fa fa-plus"></i>&nbsp;Tambah Distribusi</button>
				</div>
			</div>
		</div>
	</div>
	<div class="row-fluid">
		<table class="" id="tbl_pengiriman">
			<thead>
				<tr>
					<th>No.</th>
					<th>No. BOL</th>
					<th>Box Barcode</th>
					<th>Aftap Pertama</th>
					<th>Aftap Pertama Sort</th>
					<th>Aftap Terakhir</th>
					<th>Aftap Terakhir Sort</th>
					<th>Noreg. Distribusi</th>
					<th>Tgl. Distribusi</th>
					<th>Tgl. Distribusi Sort</th>
					<th>Petugas Distribusi</th>
					<th>Jumlah</th>
					<th>Volume (L)</th>
					<th>Aksi</th>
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

<div id="modal_pengiriman_pencarian" class="modal hide fade modal-center" tabindex="-1" role="dialog" aria-hidden="true" data-keyboard="false" data-backdrop="static">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-sm fa-close"></i></button>
		<h4 style="margin-top: 7px;"><span>Pencarian Data Pengiriman</span></h4>
	</div>
	<div class="modal-body">
		<div class="row-fluid" style="margin-top: 5px;">
			<form id="form_pengiriman_pencarian" class="form-inline">
				<div class="span6">
					<div class="input-prepend">
						<span class="add-on left-col">
							<label for="input_pengiriman_pencarian_noreg_distribusi">Noreg. Distribusi</label>
						</span>
						<input type="text" id="input_pengiriman_pencarian_noreg_distribusi" name="noreg_distribusi">
					</div><br><br>
					<div class="input-prepend">
						<span class="add-on left-col">
							<label>Waktu Pengiriman</label>
						</span>
						<div class="input-append date-only">
							<input type="text" class="date-double" id="input_pengiriman_pencarian_waktu_pengiriman_awal" name="waktu_pengiriman_awal">
							<span class="add-on add-on-mid">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
							</span>
						</div>
						<div class="input-append date-only">
							<input type="text" class="date-double" id="input_pengiriman_pencarian_waktu_pengiriman_akhir" name="waktu_pengiriman_akhir">
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
							</span>
						</div>
					</div>
					<div class="input-prepend">
						<span class="add-on left-col">
							<label for="input_pengiriman_pencarian_no_bol">No. BOL</label>
						</span>
						<input type="text" id="input_pengiriman_pencarian_no_bol" name="no_bol">
					</div>
					<div class="input-prepend">
						<span class="add-on left-col">
							<label for="select_pengiriman_pencarian_petugas">Petugas Pengiriman</label>
						</span>
						<select id="select_pengiriman_pencarian_petugas" name="petugas">
							<?php echo $option_petugas ?>
						</select>
					</div>
				</div>
				<div class="span6">
					<div class="input-prepend">
						<span class="add-on left-col">
							<label for="input_pengiriman_pencarian_box_barcode">Box Barcode</label>
						</span>
						<input type="text" id="input_pengiriman_pencarian_box_barcode" name="box_barcode">
					</div><br><br>
					<div class="input-prepend">
						<span class="add-on left-col">
							<label for="select_pengiriman_pencarian_dikirim_kepada">Dikirim kepada</label>
						</span>
						<select id="select_pengiriman_pencarian_dikirim_kepada" name="dikirim_kepada">
							<?php echo $option_instansi_luar ?>
						</select>
					</div>
					<div class="input-prepend">
						<span class="add-on left-col">
							<label for="select_pengiriman_pencarian_ditagihkan_kepada">Ditagihkan kepada</label>
						</span>
						<select id="select_pengiriman_pencarian_ditagihkan_kepada" name="ditagihkan_kepada">
							<?php echo $option_cara_bayar ?>
						</select>
					</div>
					<div class="row-fluid">
						<div class="btn-group right">
							<button type="button" id="btn_pengiriman_pencarian_cari" class="btn btn-info" onclick="cari_pengiriman()"><i class="fa fa-search"></i>&nbsp;Cari</button>
						</div>
					</div>
				</div>
			</form>
		</div>
		<div class="row-fluid" style="margin-top: 5px;">
			<div class="row-fluid wrapper-judul">
				<h4 class="judul">HASIL PENCARIAN</h4>
			</div>
		</div>
		<div class="row-fluid">
			<table class="" id="tbl_pengiriman_pencarian">
				<thead>
					<tr>
						<th>No.</th>
						<th>No. BOL</th>
						<th>Tgl. Kirim</th>
						<th>Tgl. Kirim Sort</th>
						<th>Nama Petugas</th>
						<th>Penerima</th>
					</tr>
				</thead>
				<tbody></tbody>
			</table>
		</div>
	</div>
</div>

<div id="modal_distribusi_pencarian" class="modal hide fade modal-center" tabindex="-1" role="dialog" aria-hidden="true" data-keyboard="false" data-backdrop="static">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-sm fa-close"></i></button>
		<h4 style="margin-top: 7px;"><span>Pencarian Data Distribusi</span></h4>
	</div>
	<div class="modal-body">
		<div class="row-fluid" style="margin-top: 5px;">
			<form id="form_distribusi_pencarian" class="form-inline">
				<div class="span6">
					<div class="input-prepend">
						<span class="add-on left-col">
							<label>Waktu Distribusi</label>
						</span>
						<div class="input-append date-only">
							<input type="text" class="date-double" id="input_distribusi_pencarian_waktu_distribusi_awal" name="waktu_distribusi_awal">
							<span class="add-on add-on-mid">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
							</span>
						</div>
						<div class="input-append date-only">
							<input type="text" class="date-double" id="input_distribusi_pencarian_waktu_distribusi_akhir" name="waktu_distribusi_akhir">
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
							</span>
						</div>
					</div>
					<div class="input-prepend">
						<span class="add-on left-col">
							<label for="input_distribusi_pencarian_noreg_distribusi">No. Reg. Distribusi</label>
						</span>
						<input type="text" id="input_distribusi_pencarian_noreg_distribusi" name="noreg_distribusi">
					</div>
					<div class="input-prepend">
						<span class="add-on left-col">
							<label for="select_distribusi_pencarian_petugas">Petugas Distribusi</label>
						</span>
						<select id="select_distribusi_pencarian_petugas" name="petugas">
							<?php echo $option_petugas ?>
						</select>
					</div>
				</div>
				<div class="span6">
					<div class="input-prepend">
						<span class="add-on left-col">
							<label for="input_distribusi_pencarian_no_barcode">No. Barcode</label>
						</span>
						<input type="text" id="input_distribusi_pencarian_no_barcode" name="no_barcode">
					</div>
					<div class="input-prepend">
						<span class="add-on left-col">
							<label for="input_distribusi_pencarian_no_kantong">No. Kantong</label>
						</span>
						<input type="text" id="input_distribusi_pencarian_no_kantong" name="no_kantong">
					</div>
					<div class="input-prepend">
						<span class="add-on left-col">
							<label for="input_distribusi_pencarian_box_barcode">Box Barcode</label>
						</span>
						<input type="text" id="input_distribusi_pencarian_box_barcode" name="box_barcode">
					</div>
					<div class="row-fluid">
						<div class="btn-group right">
							<button type="button" id="btn_distribusi_pencarian_cari" class="btn btn-info" onclick="cari_distribusi()"><i class="fa fa-search"></i>&nbsp;Cari</button>
						</div>
					</div>
				</div>
			</form>
		</div>
		<div class="row-fluid" style="margin-top: 5px;">
			<div class="row-fluid wrapper-judul">
				<h4 class="judul">HASIL PENCARIAN</h4>
			</div>
		</div>
		<div class="row-fluid">
			<table class="" id="tbl_distribusi_pencarian">
				<thead>
					<tr>
						<th>No.</th>
						<th>No. Reg. Distribusi</th>
						<th>Tgl. Distribusi</th>
						<th>Tgl. Distribusi Sort</th>
						<th>Box Barcode</th>
						<th>Nama Petugas</th>
						<th>Jumlah</th>
						<th>Pilih&nbsp;<input type="checkbox" class="checkbox-distribusi-pencarian-pilih-all"></th>
					</tr>
				</thead>
				<tbody></tbody>
			</table>
		</div>
	</div>
	<div class="modal-footer">
		<div class="row-fluid">
			<div class="span12">
				<div class="row-fluid">
					<div class="btn-group right">
						<button type="button" id="btn_distribusi_pencarian_tambahkan" class="btn btn-primary" onclick="tambahkan_distribusi_ke_list()"><i class="fa fa-plus"></i>&nbsp;Tambah</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div id="modal_pengiriman_hapus" class="modal hide fade modal-center" tabindex="-1" role="dialog" aria-hidden="true" data-keyboard="false" data-backdrop="static">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-sm fa-close"></i></button>
		<h4 style="margin-top: 7px;"><span>Hapus Data Pengiriman</span></h4>
	</div>
	<div class="modal-body">
		<div class="row-fluid" style="margin-top: 5px;">
			<form id="form_pengiriman_hapus" class="form-inline">
				<input type="hidden" id="input_pengiriman_hapus_index" name="index">
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="input_pengiriman_hapus_password">Password</label>
					</span>
					<input type="password" autocomplete="off" id="input_pengiriman_hapus_password" name="password">
				</div>
			</form>
		</div>
		<div class="row-fluid">
			<div class="btn-group right">
				<button type="button" id="btn_pengiriman_hapus_cancel" class="btn btn-warning" data-dismiss="modal">&nbsp;Cancel</button>
				<button type="button" id="btn_pengiriman_hapus_hapus" class="btn btn-danger" onclick="simpan_sementara_hapus_pengiriman()"><i class="fa fa-trash"></i>&nbsp;Hapus</button>
			</div>
		</div>
	</div>
</div>

<div id="modal_pengiriman_alamat_custom" class="modal hide fade modal-center" tabindex="-1" role="dialog" aria-hidden="true" data-keyboard="false" data-backdrop="static">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-sm fa-close"></i></button>
		<h4 style="margin-top: 7px;"><span>Cetak Alamat Custom</span></h4>
	</div>
	<div class="modal-body">
		<div class="row-fluid" style="margin-top: 5px;">
			<form id="form_pengiriman_alamat_custom" class="form-inline">
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="input_pengiriman_alamat_custom_awal">Box Awal</label>
					</span>
					<input type="number" id="input_pengiriman_alamat_custom_awal" name="awal" value="">
				</div>
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="input_pengiriman_alamat_custom_akhir">Box Akhir</label>
					</span>
					<input type="number" id="input_pengiriman_alamat_custom_akhir" name="akhir" value="">
				</div>
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="input_pengiriman_alamat_custom_jumlah">Jumlah Box</label>
					</span>
					<input type="number" id="input_pengiriman_alamat_custom_jumlah" name="jumlah" value="">
				</div>
			</form>
		</div>
		<div class="row-fluid">
			<div class="btn-group right">
				<button type="button" id="btn_pengiriman_alamat_custom_cancel" class="btn btn-warning" data-dismiss="modal">&nbsp;Cancel</button>
				<button type="button" id="btn_pengiriman_alamat_custom_cetak" class="btn btn-info"><i class="fa fa-print"></i>&nbsp;Cetak</button>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script type="text/javascript">
	let tabel_pengiriman, tabel_pengiriman_pencarian, tabel_distribusi_pencarian;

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
		$(document).on('click', '#btn_pengiriman_tambah', function() {
			tabel_pengiriman.search('').columns().search('').draw();
			reset_form('form_pengiriman');
			$('#h5_jumlah_total').html('');
			$('#h5_volume_total').html('');
			toggle_form_pengiriman('enable');
			tabel_pengiriman.clear().draw();
			tabel_pengiriman.columns.adjust();

			$('#btn_pengiriman_tambah').prop('disabled', false);
			$('#btn_pengiriman_simpan').prop('disabled', false);
			$('#btn_pengiriman_ubah').prop('disabled', true);
			$('#btn_pengiriman_cari').prop('disabled', false);
			$('#btn_pengiriman_packing').prop('disabled', true);
			$('#btn_pengiriman_cari_distribusi').prop('disabled', false);
			$('#btn_pengiriman_tambah_distribusi').prop('disabled', false);
			$('#btn_pengiriman_download_distribusi').prop('disabled', true);
			$('#tbl_pengiriman tbody tr button.btn-hapus').prop('disabled', false);
		});
		$(document).on('click', '#btn_pengiriman_ubah', function() {
			tabel_pengiriman.search('').columns().search('').draw();
			if ($('#input_pengiriman_no_bol').val() !== null && $('#input_pengiriman_no_bol').val() !== '') {
				toggle_form_pengiriman('enable');
				$('#btn_pengiriman_tambah').prop('disabled', false);
				$('#btn_pengiriman_simpan').prop('disabled', false);
				$('#btn_pengiriman_ubah').prop('disabled', true);
				$('#btn_pengiriman_cari').prop('disabled', false);
				$('#btn_pengiriman_packing').prop('disabled', true);
				$('#btn_pengiriman_cari_distribusi').prop('disabled', false);
				$('#btn_pengiriman_tambah_distribusi').prop('disabled', false);
				$('#btn_pengiriman_download_distribusi').prop('disabled', true);
				$('#tbl_pengiriman tbody tr button.btn-hapus').prop('disabled', false);
			}
		});
		$(document).on('click', '#btn_pengiriman_cari', function() {
			$('#modal_pengiriman_pencarian').modal('show');
			tabel_pengiriman_pencarian.columns.adjust();
		});
		tabel_pengiriman_pencarian = $('#tbl_pengiriman_pencarian').DataTable({
			scrollY: '300px',
			scrollX: false,
			paging: false,
			dom: 'ft',
			orderable: true,
			searching: false,
			columnDefs: [
				{targets: [2], orderData: [3]}
			],
			columns: [
				{data: null, name: 'no', className: 'col-center nowrap', orderable: false},
				{data: 'no_bol', className: 'col-center nowrap'},
				{data: 'tgl_kirim', className: 'col-center nowrap'},
				{data: 'tgl_kirim_sort', className: 'col-center nowrap', visible: false},
				{data: 'petugas', className: 'nowrap'},
				{data: 'dikirim_kepada', className: 'nowrap'}
			],
			rowCallback: function(row, data, index) {
				var no = index + 1;
				$(row).find('td:eq(0)').html(no);
			}
		});
		$(document).on('click', '#tbl_pengiriman_pencarian tr', function() {
			let data = tabel_pengiriman_pencarian.row($(this)).data();
			if (data.no_bol !== undefined && data.no_bol !== null && data.no_bol !== '') {
				detail_pengiriman(data.no_bol);
			}
		});
		tabel_pengiriman = $('#tbl_pengiriman').DataTable({
			scrollY: '480px',
			scrollX: false,
			paging: false,
			dom: 'ft',
			orderable: true,
			searching: true,
			columnDefs: [
				{targets: [3], orderData: [4]},
				{targets: [5], orderData: [6]},
				{targets: [8], orderData: [9]}
			],
			columns: [
				{data: null, name: 'no', className: 'no-clear col-center nowrap', orderable: false, width: '20px'},
				{data: 'no_bol', className: 'no_bol col-center nowrap', visible: false},
				{
					data: null,
					name: 'box_barcode',
					className: 'no-clear col-center nowrap',
					orderable: false,
					width: '30px',
					render: function (data, type, full, meta) {
						let html = '<input type="text" class="pengiriman-input-box-barcode is-new" name="" value="">';
						if (data.box_barcode !== undefined && data.box_barcode !== null && data.box_barcode !== '') {
							if (data.is_from_list_cari_distribusi === '1') {
								html = '<input type="text" class="pengiriman-input-box-barcode is-new" name="" value="' + data.box_barcode + '">';
							} else {
								html = '<input type="text" class="pengiriman-input-box-barcode" name="" value="' + data.box_barcode + '" disabled>';
							}
						}
						return html;
					}
				},
				{data: 'tgl_aftap_pertama', className: 'tgl_aftap_pertama col-center nowrap'},
				{data: 'tgl_aftap_pertama_sort', className: 'tgl_aftap_pertama_sort col-center nowrap', visible: false},
				{data: 'tgl_aftap_terakhir', className: 'tgl_aftap_terakhir col-center nowrap'},
				{data: 'tgl_aftap_terakhir_sort', className: 'tgl_aftap_terakhir_sort col-center nowrap', visible: false},
				{data: 'noreg_distribusi', className: 'noreg_distribusi col-center nowrap'},
				{data: 'waktu_distribusi', className: 'waktu_distribusi col-center nowrap'},
				{data: 'waktu_distribusi_sort', className: 'waktu_distribusi_sort col-center nowrap', visible: false},
				{data: 'petugas', className: 'petugas nowrap'},
				{data: 'jumlah', className: 'jumlah col-center nowrap'},
				{data: 'volume', className: 'volume col-center nowrap'},
				{
					data: null,
					name: 'aksi',
					className: 'no-clear col-center nowrap',
					orderable: false,
					render: function (data, type, full, meta) {
						let html = '';
						html = '<button type="button" class="btn btn-lg btn-danger btn-hapus" onclick="hapus_pengiriman(this)"><i class="fa fa-lg fa-trash"></i></button>';
						return html;
					}
				}
			],
			rowCallback: function(row, data, index) {
				var no = index + 1;
				$(row).find('td:eq(0)').html(no);
				$(row).closest('tr').attr('no_bol', data.no_bol);
				$(row).closest('tr').attr('id_distribusi', data.id_distribusi);
				$(row).closest('tr').attr('box_barcode', data.box_barcode);
				$(row).closest('tr').attr('noreg_distribusi', data.noreg_distribusi);
			}
		});
		$(document).on('click', '#btn_pengiriman_tambah_distribusi', function() {
			tabel_pengiriman.search('').columns().search('').draw();
			let data = [{
				'no_bol' : '',
				'box_barcode' : '',
				'tgl_aftap_pertama' : '',
				'tgl_aftap_pertama_sort' : '',
				'tgl_aftap_terakhir' : '',
				'tgl_aftap_terakhir_sort' : '',
				'noreg_distribusi' : '',
				'waktu_distribusi' : '',
				'waktu_distribusi_sort' : '',
				'petugas' : '',
				'jumlah' : '',
				'volume' : ''
			}];
			tabel_pengiriman.rows.add(data).draw();
			$(tabel_pengiriman.row(tabel_pengiriman.data().count() - 1).nodes()).closest('tr').find('input.pengiriman-input-box-barcode').focus();
		});
		$(document).on('change', 'input.pengiriman-input-box-barcode.is-new', function() {
			if (!cek_distribusi_exist_pengiriman($(this).val(), tabel_pengiriman.row($(this).closest('tr')).index())) {
				detail_distribusi_pengiriman(tabel_pengiriman.row($(this).closest('tr')).index(), $(this).val());
			} else {
				$(this).val('');
				let input_element = $(this);
				input_element.closest('tr').attr('id_distribusi', '');
				input_element.closest('tr').attr('box_barcode', '');
				input_element.closest('tr').attr('noreg_distribusi', '');
				input_element.closest('tr').find('td:not(.no-clear)').html('');
				bootbox.alert('Distribusi sudah ada dalam transaksi ini.', function() {
					input_element.focus();
				});
			}
		});
		$(document).on('click', '#btn_pengiriman_cari_distribusi', function() {
			$('.checkbox-distribusi-pencarian-pilih-all').prop('checked', false);
			$('#modal_distribusi_pencarian').modal('show');
			tabel_distribusi_pencarian.clear().draw();
			tabel_distribusi_pencarian.columns.adjust();
		});
		tabel_distribusi_pencarian = $('#tbl_distribusi_pencarian').DataTable({
			scrollY: '300px',
			scrollX: false,
			paging: false,
			dom: 'ft',
			orderable: true,
			searching: false,
			columnDefs: [
				{targets: [2], orderData: [3]}
			],
			columns: [
				{data: null, name: 'no', className: 'col-center nowrap', orderable: false},
				{data: 'noreg_distribusi', className: 'col-center nowrap'},
				{data: 'waktu_distribusi', className: 'col-center nowrap'},
				{data: 'waktu_distribusi_sort', className: 'col-center nowrap', visible: false},
				{data: 'box_barcode', className: 'col-center nowrap'},
				{data: 'petugas', className: ''},
				{data: 'jumlah', className: 'col-center nowrap'},
				{
					data: null,
					name: 'pilih',
					className: 'col-center nowrap',
					orderable: false,
					render: function (data, type, full, meta) {
						let html = '<input type="checkbox" class="pilih-distribusi" name="is_pilih">';
						return html;
					}
				}
			],
			rowCallback: function(row, data, index) {
				var no = index + 1;
				$(row).find('td:eq(0)').html(no);
			}
		});
		$(document).on('click', '#btn_pengiriman_download_distribusi', function() {
			let no_bol = $('#input_pengiriman_no_bol').val();
			if (no_bol !== undefined && no_bol !== null && no_bol !== '') {
				download_pengiriman(no_bol);
			} else {
				bootbox.alert('Silahkan pilih transaksi pengiriman terlebih dahulu.');
			}
		});
		$(document).on('change', '.checkbox-distribusi-pencarian-pilih-all', function() {
			if ($(this).prop('checked')) {
				$('#tbl_distribusi_pencarian tbody tr').each(function(index, element) {
					$(this).find('input[type="checkbox"].pilih-distribusi').prop('checked', true);
				});
			} else {
				$('#tbl_distribusi_pencarian tbody tr').each(function(index, element) {
					$(this).find('input[type="checkbox"].pilih-distribusi').prop('checked', false);
				});
			}
		});
		$(document).on('click', '#btn_pengiriman_master', function() {
			bootbox.confirm('Halaman akan diarahkan ke Master Instansi Luar. Apakah Anda yakin?', function(result) {
				if (result){
					window.open('<?php echo site_url('master/mst_instansi_luar_uptd') ?>');
				}
			})
		});
		$(document).on('click', '#btn_pengiriman_packing', function() {
			let no_bol = $('#input_pengiriman_no_bol').val();
			if (no_bol !== undefined && no_bol !== null && no_bol != '') {
				download_packing_slip(no_bol);
			} else {
				bootbox.alert('Silahkan pilih transaksi pengiriman terlebih dahulu.');
			}
		});
		$(document).on('click', '#btn_pengiriman_alamat', function() {
			let no_bol = $('#input_pengiriman_no_bol').val();
			if (no_bol !== undefined && no_bol !== null && no_bol != '') {
				bootbox.confirm('Anda akan mencetak label alamat sejumlah box yang terdaftar, lanjutkan?', function(result) {
					if (result){
						cetak_alamat(no_bol);
					}
				})
			} else {
				bootbox.alert('Silahkan pilih transaksi pengiriman terlebih dahulu.');
			}
		});
		$(document).on('click', '#btn_pengiriman_alamat_custom', function() {
			let no_bol = $('#input_pengiriman_no_bol').val();
			if (no_bol !== undefined && no_bol !== null && no_bol != '') {
				$('#input_pengiriman_alamat_custom_awal').val('0');
				$('#input_pengiriman_alamat_custom_akhir').val('0');
				$('#input_pengiriman_alamat_custom_jumlah').val('0');
				$('#modal_pengiriman_alamat_custom').modal('show');
			} else {
				bootbox.alert('Silahkan pilih transaksi pengiriman terlebih dahulu.');
			}
		});
		$(document).on('click', '#btn_pengiriman_alamat_custom_cetak', function() {
			bootbox.confirm('Anda akan mencetak label alamat sejumlah box yang diinputkan, lanjutkan?', function(result) {
				if (result){
					cetak_alamat($('#input_pengiriman_no_bol').val(), $('#input_pengiriman_alamat_custom_awal').val(), $('#input_pengiriman_alamat_custom_akhir').val(), $('#input_pengiriman_alamat_custom_jumlah').val());
				}
			})
		});
		$(document).on('keydown', 'input[type="password"]', function(event) { 
			return event.key != 'Enter';
		});
	})
	function reset_form(form) {
		$('#' + form).find('input[type="text"]').val('');
		$('#' + form).find('input[type="hidden"]').val('');
		$('#' + form).find('input[type="number"]').val('');
		$('#' + form).find('input[type="password"]').val('');
		$('#' + form).find('input[type="checkbox"]').prop('checked', false);
		$('#' + form).find('input[type="radio"]').prop('checked', false);
		$('#' + form).find('textarea').val('');
		$('#' + form).find('select').val('').trigger('change');
	}
	function toggle_form_pengiriman(state) {
		if (state === 'enable') {
			$('#input_pengiriman_tgl_kirim').prop('readonly', true);

			$('#input_pengiriman_no_bol').prop('readonly', false);
			$('#select_pengiriman_petugas').prop('disabled', false);
			$('#select_pengiriman_dikirim_kepada').prop('disabled', false);
			$('#select_pengiriman_ditagihkan_kepada').prop('disabled', false);
			$('#textarea_pengiriman_catatan').prop('readonly', false);
		} else if (state === 'disable') {
			$('#input_pengiriman_tgl_kirim').prop('readonly', true);

			$('#input_pengiriman_no_bol').prop('readonly', true);
			$('#select_pengiriman_petugas').prop('disabled', true);
			$('#select_pengiriman_dikirim_kepada').prop('disabled', true);
			$('#select_pengiriman_ditagihkan_kepada').prop('disabled', true);
			$('#textarea_pengiriman_catatan').prop('readonly', true);
		}
	}
	function simpan_pengiriman() {
		tabel_pengiriman.search('').columns().search('').draw();
		let data = {
			pengiriman: [],
			list_distribusi: [],
			list_distribusi_hapus: []
		}
		data.pengiriman = $('#form_pengiriman').serializeObject();
		$('#tbl_pengiriman tbody tr').each(function(index, element) {
			if ($(this).hasClass('tr-to-delete')) {
				let no_bol = $(this).attr('no_bol');
				let id_distribusi = $(this).attr('id_distribusi');
				let box_barcode = $(this).attr('box_barcode');
				let noreg_distribusi = $(this).attr('noreg_distribusi');
				console.log('delete',no_bol, id_distribusi, box_barcode, noreg_distribusi);
				if (id_distribusi !== undefined && id_distribusi !== null && id_distribusi !== '' && box_barcode !== undefined && box_barcode !== null && box_barcode !== '' && noreg_distribusi !== undefined && noreg_distribusi !== null && noreg_distribusi !== '') {
					data.list_distribusi_hapus.push({no_bol: no_bol, id_distribusi: id_distribusi, box_barcode: box_barcode, noreg_distribusi: noreg_distribusi});
				}
			} else {
				let no_bol = $(this).attr('no_bol');
				let id_distribusi = $(this).attr('id_distribusi');
				let box_barcode = $(this).attr('box_barcode');
				let noreg_distribusi = $(this).attr('noreg_distribusi');
				console.log('insert',no_bol, id_distribusi, box_barcode, noreg_distribusi);
				if (id_distribusi !== undefined && id_distribusi !== null && id_distribusi !== '' && box_barcode !== undefined && box_barcode !== null && box_barcode !== '' && noreg_distribusi !== undefined && noreg_distribusi !== null && noreg_distribusi !== '') {
					data.list_distribusi.push({no_bol: no_bol, id_distribusi: id_distribusi, box_barcode: box_barcode, noreg_distribusi: noreg_distribusi});
				}
			}
		});
		if ($('#input_pengiriman_no_bol').val() === undefined || $('#input_pengiriman_no_bol').val() === null || $('#input_pengiriman_no_bol').val() === '') {
			bootbox.alert('No. BOL tidak boleh kosong.');
			return false;
		}
		if ($('#select_pengiriman_petugas').val() === undefined || $('#select_pengiriman_petugas').val() === null || $('#select_pengiriman_petugas').val() === '') {
			bootbox.alert('Petugas tidak boleh kosong.');
			return false;
		}
		if ($('#select_pengiriman_dikirim_kepada').val() === undefined || $('#select_pengiriman_dikirim_kepada').val() === null || $('#select_pengiriman_dikirim_kepada').val() === '') {
			bootbox.alert('Penerima tidak boleh kosong.');
			return false;
		}
		// if ($('#select_pengiriman_ditagihkan_kepada').val() === undefined || $('#select_pengiriman_ditagihkan_kepada').val() === null || $('#select_pengiriman_ditagihkan_kepada').val() === '') {
		// 	bootbox.alert('Tertagih tidak boleh kosong.');
		// 	return false;
		// }

		console.log(data);
		$.ajax({
			url: "<?php echo site_url('uptd/trans_kirim_eksternal/simpan_pengiriman'); ?>",
			type: 'post',
			dataType: 'json',
			data: data,
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				if (response.status) {
					bootbox.alert(response.msg, function() {
						detail_pengiriman(response.no_bol);
					});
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
	function cari_pengiriman() {
		$.ajax({
			url: "<?php echo site_url('uptd/trans_kirim_eksternal/get_pengiriman'); ?>",
			type: 'post',
			dataType: 'json',
			data: $('#form_pengiriman_pencarian').serializeObject(),
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				if (response.status) {
					tabel_pengiriman_pencarian.clear().draw();
					tabel_pengiriman_pencarian.rows.add(response.data).draw();
					tabel_pengiriman_pencarian.columns.adjust();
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
	function detail_pengiriman(no_bol) {
		$.ajax({
			url: "<?php echo site_url('uptd/trans_kirim_eksternal/get_detail_pengiriman'); ?>",
			type: 'post',
			dataType: 'json',
			data: {no_bol: no_bol},
			beforeSend: function () {
				$('#loading').modal('show');
				tabel_pengiriman.search('').columns().search('').draw();
			},
			success: function (response) {
				if (response.status) {
					$('#input_pengiriman_tgl_kirim').val(response.data_pengiriman.tgl_kirim);
					$('#input_pengiriman_no_bol').val(response.data_pengiriman.no_bol);
					$('#select_pengiriman_petugas').val(response.data_pengiriman.petugas_kode).trigger('change');
					$('#select_pengiriman_dikirim_kepada').val(response.data_pengiriman.dikirim_kepada_kode).trigger('change');
					$('#select_pengiriman_ditagihkan_kepada').val(response.data_pengiriman.ditagihkan_kepada_kode).trigger('change');
					$('#textarea_pengiriman_catatan').val(response.data_pengiriman.catatan);
					$('#h5_jumlah_total').html(response.data_pengiriman.jumlah_total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ','));
					$('#h5_volume_total').html(response.data_pengiriman.jumlah_volume.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ','));

					tabel_pengiriman.clear().draw();
					tabel_pengiriman.rows.add(response.data_distribusi).draw();
					tabel_pengiriman.columns.adjust();
					toggle_form_pengiriman('disable');

					$('#btn_pengiriman_tambah').prop('disabled', false);
					$('#btn_pengiriman_simpan').prop('disabled', true);
					$('#btn_pengiriman_ubah').prop('disabled', false);
					$('#btn_pengiriman_cari').prop('disabled', false);
					$('#btn_pengiriman_packing').prop('disabled', false);
					$('#btn_pengiriman_cari_distribusi').prop('disabled', true);
					$('#btn_pengiriman_tambah_distribusi').prop('disabled', true);
					$('#btn_pengiriman_download_distribusi').prop('disabled', false);
					$('#tbl_pengiriman tbody tr button.btn-hapus').prop('disabled', true);

					$('#modal_pengiriman_pencarian').modal('hide');
				} else {
					$('#btn_pengiriman_simpan').prop('disabled', true);
					$('#btn_pengiriman_ubah').prop('disabled', true);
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
	function cek_distribusi_exist_pengiriman(box_barcode, index_exclude = null) {
		let arr_box_barcode = [];
		$('#tbl_pengiriman tbody tr').each(function(index, element) {
			if (index_exclude === null || index !== index_exclude) {
				arr_box_barcode.push($(element).find('input.pengiriman-input-box-barcode').val());
			}
		});
		if (arr_box_barcode.indexOf(box_barcode) === -1 || box_barcode === '') {
			return false;
		} else {
			return true;
		}
	}
	function detail_distribusi_pengiriman(index, box_barcode) {
		$.ajax({
			url: "<?php echo site_url('uptd/trans_kirim_eksternal/get_detail_distribusi'); ?>",
			type: 'post',
			dataType: 'json',
			data: {box_barcode: box_barcode},
			beforeSend: function () {
				$('#loading').modal('show');
				$(tabel_pengiriman.row(index).nodes()).closest('tr').attr('no_bol', '');
				$(tabel_pengiriman.row(index).nodes()).closest('tr').attr('id_distribusi', '');
				$(tabel_pengiriman.row(index).nodes()).closest('tr').attr('box_barcode', '');
				$(tabel_pengiriman.row(index).nodes()).closest('tr').attr('noreg_distribusi', '');
				$(tabel_pengiriman.row(index).nodes()).closest('tr').find('td:not(.no-clear)').html('');
			},
			success: function (response) {
				if (response.status) {
					$(tabel_pengiriman.row(index).nodes()).closest('tr').attr('no_bol', response.data.no_bol);
					$(tabel_pengiriman.row(index).nodes()).closest('tr').attr('id_distribusi', response.data.id_distribusi);
					$(tabel_pengiriman.row(index).nodes()).closest('tr').attr('box_barcode', response.data.box_barcode);
					$(tabel_pengiriman.row(index).nodes()).closest('tr').attr('noreg_distribusi', response.data.noreg_distribusi);

					$(tabel_pengiriman.row(index).nodes()).closest('tr').find('td.no_bol').html(response.data.no_bol);
					$(tabel_pengiriman.row(index).nodes()).closest('tr').find('td.tgl_aftap_pertama').html(response.data.tgl_aftap_pertama);
					$(tabel_pengiriman.row(index).nodes()).closest('tr').find('td.tgl_aftap_pertama_sort').html(response.data.tgl_aftap_pertama_sort);
					$(tabel_pengiriman.row(index).nodes()).closest('tr').find('td.tgl_aftap_terakhir').html(response.data.tgl_aftap_terakhir);
					$(tabel_pengiriman.row(index).nodes()).closest('tr').find('td.tgl_aftap_terakhir_sort').html(response.data.tgl_aftap_terakhir_sort);
					$(tabel_pengiriman.row(index).nodes()).closest('tr').find('td.noreg_distribusi').html(response.data.noreg_distribusi);
					$(tabel_pengiriman.row(index).nodes()).closest('tr').find('td.waktu_distribusi').html(response.data.waktu_distribusi);
					$(tabel_pengiriman.row(index).nodes()).closest('tr').find('td.waktu_distribusi_sort').html(response.data.waktu_distribusi_sort);
					$(tabel_pengiriman.row(index).nodes()).closest('tr').find('td.petugas').html(response.data.petugas);
					$(tabel_pengiriman.row(index).nodes()).closest('tr').find('td.jumlah').html(response.data.jumlah);
					$(tabel_pengiriman.row(index).nodes()).closest('tr').find('td.volume').html(response.data.volume);
					if ((index + 1) < tabel_pengiriman.data().count()) {
						$(tabel_pengiriman.row(index + 1).nodes()).closest('tr').find('input.pengiriman-input-box-barcode').focus();
					} else {
						$(':focus').blur();
					}
					tabel_pengiriman.columns.adjust();
				} else {
					bootbox.alert(response.msg, function() {
						$(tabel_pengiriman.row(index).nodes()).closest('tr').find('input.pengiriman-input-box-barcode').val('');
						$(tabel_pengiriman.row(index).nodes()).closest('tr').find('input.pengiriman-input-box-barcode').focus();
					});
				}
			},
			error: function () {
				bootbox.alert('Terjadi kesalahan.');
				$('#loading').modal('hide');
			},
			complete: function () {
				$('#loading').modal('hide');
				$('div.bootbox a.btn-primary').focus();
			}
		});
	}
	function hapus_pengiriman(element) {
		let data_row = tabel_pengiriman.row($(element).closest('tr')).data();
		let id_distribusi = data_row.id_distribusi;
		let is_new = $(element).closest('tr').find('input.pengiriman-input-box-barcode').hasClass('is-new');
		if (is_new) {
			tabel_pengiriman.row($(element).parents('tr')).remove().draw();
		} else {
			if (id_distribusi !== undefined && id_distribusi !== null && id_distribusi !== '') {
				show_modal_hapus_distribusi(tabel_pengiriman.row($(element).closest('tr')).index());
			}
		}
	}
	function show_modal_hapus_distribusi(index) {
		reset_form('form_pengiriman_hapus');
		$('#input_pengiriman_hapus_index').val(index);
		$('#modal_pengiriman_hapus').modal('show');
		$('#input_pengiriman_hapus_password').focus();
	}
	function simpan_sementara_hapus_pengiriman() {
		$.ajax({
			url: "<?php echo site_url('uptd/trans_kirim_eksternal/validasi_password'); ?>",
			type: 'post',
			dataType: 'json',
			data: {password: $('#input_pengiriman_hapus_password').val()},
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				if (response.status) {
					let index = $('#input_pengiriman_hapus_index').val();
					if (index !== null && index !== '') {
						let box_barcode = $(tabel_pengiriman.row(index).nodes()).closest('tr').find('input.pengiriman-input-box-barcode').val();
						$(tabel_pengiriman.row(index).nodes()).closest('tr').attr('title', 'Klik simpan untuk menghapus dari transaksi.');
						$(tabel_pengiriman.row(index).nodes()).closest('tr').addClass('tr-to-delete');
						$(tabel_pengiriman.row(index).nodes()).closest('tr').find('input.pengiriman-input-box-barcode').closest('td').html(box_barcode);
						$(tabel_pengiriman.row(index).nodes()).closest('tr').find('button.btn-hapus').prop('disabled', true);
						$('#modal_pengiriman_hapus').modal('hide');
					}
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
				$('div.bootbox a.btn-primary').focus();
			}
		});
	}
	function cari_distribusi() {
		$.ajax({
			url: "<?php echo site_url('uptd/trans_kirim_eksternal/get_distribusi'); ?>",
			type: 'post',
			dataType: 'json',
			data: $('#form_distribusi_pencarian').serializeObject(),
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				if (response.status) {
					tabel_distribusi_pencarian.clear().draw();
					tabel_distribusi_pencarian.rows.add(response.data).draw();
					tabel_distribusi_pencarian.columns.adjust();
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
	function tambahkan_distribusi_ke_list() {
		tabel_pengiriman.search('').columns().search('').draw();
		$('#tbl_distribusi_pencarian tbody tr').each(function(index, element) {
			if ($(this).find('input[type="checkbox"].pilih-distribusi').prop('checked')) {
				let temp = tabel_distribusi_pencarian.row($(this)).data();
				temp.is_from_list_cari_distribusi = '1';
				if (!cek_distribusi_exist_pengiriman(temp.box_barcode)) {
					tabel_pengiriman.rows.add([temp]).draw();
					tabel_pengiriman.columns.adjust();
				}
			}
		});
		$('#modal_distribusi_pencarian').modal('hide');
	}
	function download_packing_slip(no_bol) {
		if (no_bol !== undefined && no_bol !== null && no_bol !== '') {
			window.open('trans_kirim_eksternal/download_packing_slip/' + no_bol, 'PACKING SLIP - ' + no_bol, "height=900,width=900");
		}
	}
	function cetak_alamat(no_bol, custom_awal = '', custom_akhir = '', custom_jumlah = '') {
		$.ajax({
			type: 'POST',
			url: "<?php echo site_url('uptd/trans_kirim_eksternal/cetak_alamat') ?>",
			data: {no_bol: no_bol, custom_awal: custom_awal, custom_akhir: custom_akhir, custom_jumlah: custom_jumlah},
			dataType: 'json',
			error: function (xhr, ajaxOptions, thrownError) {
				bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
			},
			beforeSend: function () {
			},
			success: function (response) {
				bootbox.alert(response.msg);
			},
			complete: function () {
			}
		});
	}
	function download_pengiriman(no_bol) {
		let urldownload = "<?php echo site_url('uptd/trans_kirim_eksternal/download_pengiriman') ?>";
		$.fileDownload(urldownload, {
			preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
			failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
			httpMethod: "POST",
			data: {no_bol: no_bol}
		});
		return false;
	}
</script>