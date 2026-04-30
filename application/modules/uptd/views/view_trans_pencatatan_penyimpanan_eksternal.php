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
	#modal_pencatatan_cut_off {
		width: 380px;
	}
</style>

<div class="row-fluid">
	<span class="blinker right"><?php echo $title ?></span>
</div>
<div class="row-fluid">
	<div class="btn-group">
		<button type="button" id="btn_pencatatan_tambah" class="btn btn-primary"><i class="fa fa-plus"></i>&nbsp;Tambah Baru</button>
		<button type="button" id="btn_pencatatan_simpan" class="btn btn-success" onclick="simpan_pencatatan()" disabled><i class="fa fa-save"></i>&nbsp;Simpan</button>
		<button type="button" id="btn_pencatatan_ubah" class="btn btn-warning" disabled><i class="fa fa-pencil"></i>&nbsp;Ubah</button>
		<button type="button" id="btn_pencatatan_cari" class="btn btn-info"><i class="fa fa-search"></i>&nbsp;Cari</button>
		<button type="button" id="btn_pencatatan_master" class="btn btn-info btn-purple">&nbsp;Master Penyimpanan</button>
		<button type="button" id="btn_pencatatan_cut_off" class="btn btn-primary">&nbsp;Cut Off</button>
	</div>
</div>
<div class="row-fluid well">
	<div class="row-fluid" style="margin-top: 5px;">
		<form id="form_pencatatan" class="form-inline">
			<div class="span4">
				<input type="hidden" id="input_pencatatan_id" name="id" readonly>
				<div class="input-prepend">
					<span class="add-on left-col">
						<label>Waktu Pencatatan</label>
					</span>
					<div class="input-append">
						<input type="text" class="date-single" id="input_pencatatan_waktu" name="waktu" readonly>
						<span class="add-on">
							<i class="icon icon-calendar"></i>
						</span>
					</div>
				</div>
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="input_pencatatan_noreg">No. Reg. Pencatatan</label>
					</span>
					<input type="text" id="input_pencatatan_noreg_pencatatan" name="noreg_pencatatan" readonly>
				</div>
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="select_pencatatan_petugas">Petugas Pencatatan</label>
					</span>
					<select id="select_pencatatan_petugas" name="petugas" disabled>
						<?php echo $option_petugas ?>
					</select>
				</div>
			</div>
			<div class="span4">
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="select_pencatatan_tempat_penyimpanan">Tempat Penyimpanan</label>
					</span>
					<select id="select_pencatatan_tempat_penyimpanan" name="tempat_penyimpanan" disabled>
						<?php echo $option_master_penyimpanan_aktif ?>
					</select>
				</div>
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="input_pencatatan_rak">No. Rak</label>
					</span>
					<input type="text" id="input_pencatatan_rak" name="rak" readonly>
				</div>
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="input_pencatatan_baris">No. Baris</label>
					</span>
					<input type="number" id="input_pencatatan_baris" name="baris" min="1" readonly>
				</div>
			</div>
		</form>
	</div>
	<div class="row-fluid" style="margin-top: 5px;">
		<div class="row-fluid wrapper-judul">
			<div class="span6">
				<h4 class="judul">PENCATATAN PENYIMPANAN</h4>
			</div>
			<div class="span6">
				<div class="btn-group right" style="margin-top: 6px; ">
					<button type="button" id="btn_pencatatan_download_kantong" class="btn btn-success" disabled><i class="fa fa-download"></i>&nbsp;Download</button>
					<button type="button" id="btn_pencatatan_tambah_kantong" class="btn btn-primary" disabled><i class="fa fa-plus"></i>&nbsp;Tambah Kantong</button>
				</div>
			</div>
		</div>
	</div>
	<div class="row-fluid">
		<table class="" id="tbl_pencatatan">
			<thead>
				<tr>
					<th rowspan="2">No.</th>
					<th rowspan="2"></th>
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
					<th rowspan="2">Aksi</th>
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

<div id="modal_pencatatan_pencarian" class="modal hide fade modal-center" tabindex="-1" role="dialog" aria-hidden="true" data-keyboard="false" data-backdrop="static">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-sm fa-close"></i></button>
		<h4 style="margin-top: 7px;"><span>Pencarian Data Pencatatan</span></h4>
	</div>
	<div class="modal-body">
		<div class="row-fluid" style="margin-top: 5px;">
			<form id="form_pencatatan_pencarian" class="form-inline">
				<div class="span6">
					<div class="input-prepend">
						<span class="add-on left-col">
							<label>Waktu Pencatatan</label>
						</span>
						<div class="input-append date-only">
							<input type="text" class="date-double" id="input_pencatatan_pencarian_waktu_pencatatan_awal" name="waktu_pencatatan_awal">
							<span class="add-on add-on-mid">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
							</span>
						</div>
						<div class="input-append date-only">
							<input type="text" class="date-double" id="input_pencatatan_pencarian_waktu_pencatatan_akhir" name="waktu_pencatatan_akhir">
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
							</span>
						</div>
					</div>
					<div class="input-prepend">
						<span class="add-on left-col">
							<label for="input_pencatatan_pencarian_noreg_pencatatan">No. Reg. Pencatatan</label>
						</span>
						<input type="text" id="input_pencatatan_pencarian_noreg_pencatatan" name="noreg_pencatatan">
					</div>
					<div class="input-prepend">
						<span class="add-on left-col">
							<label for="select_pencatatan_pencarian_petugas">Petugas Pencatatan</label>
						</span>
						<select id="select_pencatatan_pencarian_petugas" name="petugas">
							<?php echo $option_petugas ?>
						</select>
					</div>
					<div class="input-prepend">
						<span class="add-on left-col">
							<label for="input_pencatatan_pencarian_no_barcode">No. Barcode</label>
						</span>
						<input type="text" id="input_pencatatan_pencarian_no_barcode" name="no_barcode">
					</div>
					<div class="input-prepend">
						<span class="add-on left-col">
							<label for="input_pencatatan_pencarian_no_kantong">No. Kantong</label>
						</span>
						<input type="text" id="input_pencatatan_pencarian_no_kantong" name="no_kantong">
					</div>
				</div>
				<div class="span6">
					<div class="input-prepend">
						<span class="add-on left-col">
							<label for="select_pencatatan_pencarian_tempat_penyimpanan">Tempat Penyimpanan</label>
						</span>
						<select id="select_pencatatan_pencarian_tempat_penyimpanan" name="tempat_penyimpanan">
							<?php echo $option_master_penyimpanan_all ?>
						</select>
					</div>
					<div class="input-prepend">
						<span class="add-on left-col">
							<label>No. Rak</label>
						</span>
						<input type="text" id="input_pencatatan_pencarian_no_rak" name="no_rak">
					</div>
					<div class="input-prepend">
						<span class="add-on left-col">
							<label>No. Baris</label>
						</span>
						<input type="number" id="input_pencatatan_pencarian_no_baris" name="no_baris">
					</div>
					<div class="row-fluid">
						<br><br>
						<div class="btn-group right">
							<button type="button" id="btn_pencatatan_pencarian_cari" class="btn btn-info" onclick="cari_pencatatan()"><i class="fa fa-search"></i>&nbsp;Cari</button>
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
			<table class="" id="tbl_pencatatan_pencarian">
				<thead>
					<tr>
						<th>No.</th>
						<th>No. Reg. Pencatatan</th>
						<th>Tgl. Pencatatan</th>
						<th>Tgl. Pencatatan Sort</th>
						<th>Nama Petugas</th>
						<th>Jumlah</th>
					</tr>
				</thead>
				<tbody></tbody>
			</table>
		</div>
	</div>
</div>

<div id="modal_pencatatan_hapus" class="modal hide fade modal-center" tabindex="-1" role="dialog" aria-hidden="true" data-keyboard="false" data-backdrop="static">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-sm fa-close"></i></button>
		<h4 style="margin-top: 7px;"><span>Alasan Hapus Data</span></h4>
	</div>
	<div class="modal-body">
		<div class="row-fluid" style="margin-top: 5px;">
			<form id="form_pencatatan_hapus" class="form-inline">
				<input type="hidden" id="input_pencatatan_hapus_index" name="index">
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="input_pencatatan_hapus_alasan">Alasan</label>
					</span>
					<input type="text" id="input_pencatatan_hapus_alasan" name="alasan">
				</div>
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="input_pencatatan_hapus_password">Password</label>
					</span>
					<input type="password" autocomplete="off" id="input_pencatatan_hapus_password" name="password">
				</div>
			</form>
		</div>
		<div class="row-fluid">
			<div class="btn-group right">
				<button type="button" id="btn_pencatatan_hapus_cancel" class="btn btn-warning" data-dismiss="modal">&nbsp;Cancel</button>
				<button type="button" id="btn_pencatatan_hapus_hapus" class="btn btn-danger" onclick="simpan_sementara_hapus_pencatatan()"><i class="fa fa-trash"></i>&nbsp;Hapus</button>
			</div>
		</div>
	</div>
</div>

<div id="modal_pencatatan_cut_off" class="modal hide fade modal-center" tabindex="-1" role="dialog" aria-hidden="true" data-keyboard="false" data-backdrop="static">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-sm fa-close"></i></button>
		<h4 style="margin-top: 7px;"><span>Cut Off</span></h4>
	</div>
	<div class="modal-body">
		<div class="row-fluid" style="margin-top: 5px;">
			<form id="form_pencatatan_cut_off" class="form-inline">
				<div class="input-prepend" title="Tanggal aftap harus kurang dari tanggal ini">
					<span class="add-on left-col">
						<label><i class="fa fa-close btn-clear"></i>&nbsp;Tanggal Cut Off</label>
					</span>
					<div class="input-append date">
						<input type="text" class="date-single" id="input_pencatatan_cut_off_tanggal" name="cut_off_tanggal" readonly>
						<span class="add-on">
							<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
						</span>
					</div>
				</div>
				<div class="input-prepend">
					<span class="add-on left-col">
						<label><i class="fa fa-close btn-clear"></i>&nbsp;Volume</label>
					</span>
					<div class="input-append">
						<input type="number" class="input-double" id="input_pencatatan_cut_off_volume_min" name="cut_off_volume_min">
						<span class="add-on">sd</span>
						<input type="number" class="input-double" id="input_pencatatan_cut_off_volume_max" name="cut_off_volume_max">
						<span></span>
					</div>
				</div>
				<div class="input-prepend">
					<span class="add-on left-col">
						<label><i class="fa fa-close btn-clear"></i>&nbsp;Jenis Darah</label>
					</span>
					<div class="input-append">
						<select id="select_pencatatan_cut_off_jenis_darah" name="cut_off_jenis_darah">
							<?php echo $option_jenis_darah ?>
						</select>
					</div>
				</div>
				<div class="input-prepend" title="Harus diperiksa NAT dengan hasil Non Reaktif">
					<span class="add-on left-col">
						<label><i class="fa fa-close btn-clear"></i>&nbsp;Non Reaktif NAT</label>
					</span>
					<div class="input-append">
						<input type="checkbox" id="checkbox_pencatatan_cut_off_is_nat" name="cut_off_is_nat" style="margin-left: 6px; margin-top: 4px;">
					</div>
				</div><br>
				<div class="input-prepend" title="Kantong darah tidak boleh expired">
					<span class="add-on left-col">
						<label><i class="fa fa-close btn-clear"></i>&nbsp;Not Expired</label>
					</span>
					<div class="input-append">
						<input type="checkbox" id="checkbox_pencatatan_cut_off_is_not_expired" name="cut_off_is_not_expired" style="margin-left: 6px; margin-top: 4px;">
					</div>
				</div>
			</form>
		</div>
		<div class="row-fluid">
			<div class="btn-group right">
				<button type="button" id="btn_pencatatan_cut_off_cancel" class="btn btn-warning" data-dismiss="modal">&nbsp;Cancel</button>
				<button type="button" id="btn_pencatatan_cut_off_simpan" class="btn btn-primary" onclick="simpan_cut_off()"><i class="fa fa-save"></i>&nbsp;Simpan</button>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>

<script type="text/javascript">
	let tabel_pencatatan, tabel_pencatatan_pencarian;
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
		$(document).on('click', '#btn_pencatatan_tambah', function() {
			tabel_pencatatan.search('').columns().search('').draw();
			reset_form('form_pencatatan');
			toggle_form_pencatatan('enable');
			tabel_pencatatan.clear().draw();
			tabel_pencatatan.columns.adjust();

			$('#btn_pencatatan_tambah').prop('disabled', false);
			$('#btn_pencatatan_simpan').prop('disabled', false);
			$('#btn_pencatatan_ubah').prop('disabled', true);
			$('#btn_pencatatan_cari').prop('disabled', false);
			$('#btn_pencatatan_download_kantong').prop('disabled', true);
			$('#btn_pencatatan_tambah_kantong').prop('disabled', false);
			$('#tbl_pencatatan tbody tr button.btn-hapus').prop('disabled', false);
		});
		$(document).on('click', '#btn_pencatatan_ubah', function() {
			tabel_pencatatan.search('').columns().search('').draw();
			if ($('#input_pencatatan_id').val() !== null && $('#input_pencatatan_id').val() !== '' && $('#input_pencatatan_noreg_pencatatan').val() !== null && $('#input_pencatatan_noreg_pencatatan').val() !== '') {
				toggle_form_pencatatan('enable');
				$('#btn_pencatatan_tambah').prop('disabled', false);
				$('#btn_pencatatan_simpan').prop('disabled', false);
				$('#btn_pencatatan_ubah').prop('disabled', true);
				$('#btn_pencatatan_cari').prop('disabled', false);
				$('#btn_pencatatan_download_kantong').prop('disabled', true);
				$('#btn_pencatatan_tambah_kantong').prop('disabled', false);
				$('#tbl_pencatatan tbody tr button.btn-hapus').prop('disabled', false);
			}
		});
		$(document).on('click', '#btn_pencatatan_cari', function() {
			// reset_form('form_pencatatan_pencarian');
			$('#modal_pencatatan_pencarian').modal('show');
			// tabel_pencatatan_pencarian.clear().draw();
			tabel_pencatatan_pencarian.columns.adjust();
		});
		tabel_pencatatan_pencarian = $('#tbl_pencatatan_pencarian').DataTable({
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
				{data: 'noreg_pencatatan', className: 'col-center nowrap'},
				{data: 'tgl_pencatatan', className: 'col-center nowrap'},
				{data: 'tgl_pencatatan_sort', className: 'col-center nowrap', visible: false},
				{data: 'petugas', className: 'col-center nowrap'},
				{data: 'jumlah', className: 'col-center nowrap'}
			],
			rowCallback: function(row, data, index) {
				var no = index + 1;
				$(row).find('td:eq(0)').html(no);
			}
		});
		$(document).on('click', '#tbl_pencatatan_pencarian tr', function() {
			let data = tabel_pencatatan_pencarian.row($(this)).data();
			if (data.id_pencatatan !== undefined && data.id_pencatatan !== null && data.id_pencatatan !== '') {
				detail_pencatatan(data.id_pencatatan);
			}
		});
		tabel_pencatatan = $('#tbl_pencatatan').DataTable({
			scrollY: '480px',
			scrollX: false,
			paging: false,
			dom: 'ft',
			orderable: true,
			searching: true,
			columnDefs: [
				{targets: [5], orderData: [6]},
				{targets: [7], orderData: [8]}
			],
			columns: [
				{data: null, name: 'no', className: 'no-clear col-center nowrap', orderable: false},
				{data: 'dtdlde_id', className: 'dtdlde_id col-center nowrap', visible: false},
				{
					data: null,
					name: 'no_barcode',
					className: 'no-clear col-center nowrap',
					orderable: false,
					render: function (data, type, full, meta) {
						let html = '<input type="text" class="pencatatan-input-barcode is-new" name="" value="">';
						if (data.no_barcode !== undefined && data.no_barcode !== null && data.no_barcode !== '') {
							html = '<input type="text" class="pencatatan-input-barcode" name="" value="' + data.no_barcode + '" disabled>';
						}
						return html;
					}
				},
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
				{
					data: null,
					name: 'aksi',
					className: 'no-clear col-center nowrap',
					orderable: false,
					render: function (data, type, full, meta) {
						let html = '<button type="button" class="btn btn-lg btn-danger btn-hapus" onclick="hapus_pencatatan(this)"><i class="fa fa-lg fa-trash"></i></button>';
						return html;
					}
				}
			],
			rowCallback: function(row, data, index) {
				var no = index + 1;
				$(row).find('td:eq(0)').html(no);
				coloring_callback(row, data);
			}
		});
		$(document).on('click', '#btn_pencatatan_tambah_kantong', function() {
			tabel_pencatatan.search('').columns().search('').draw();
			let data = [{
				'dtdlde_id' : '',
				'no_kantong': '',
				'goldar': '',
				'tgl_aftap': '',
				'tgl_aftap_sort': '',
				'tgl_expired': '',
				'tgl_expired_sort': '',
				'jenis': '',
				'volume': '',
				'sifilis_sco': '',
				'sifilis_hasil': '',
				'hbsag_sco': '',
				'hbsag_hasil': '',
				'hcv_sco': '',
				'hcv_hasil': '',
				'hiv_sco': '',
				'hiv_hasil': '',
				'nat_sco': '',
				'nat_hasil': '',
				'status_distribusi': ''
			}];
			tabel_pencatatan.rows.add(data).draw();
			$(tabel_pencatatan.row(tabel_pencatatan.data().count() - 1).nodes()).closest('tr').find('input.pencatatan-input-barcode').focus();
		});
		$(document).on('change', 'input.pencatatan-input-barcode.is-new', function() {
			if (!cek_labu_exist_pencatatan($(this).val(), tabel_pencatatan.row($(this).closest('tr')).index())) {
				detail_labu_pencatatan(tabel_pencatatan.row($(this).closest('tr')).index(), $(this).val());
			} else {
				$(this).val('');
				let input_element = $(this);
				input_element.closest('tr').attr('tpld_id', '');
				input_element.closest('tr').find('td:not(.no-clear)').html('');
				reset_coloring(input_element.closest('tr'));
				bootbox.alert('Labu darah sudah ada dalam transaksi ini.', function() {
					input_element.focus();
				});
			}
		});
		/* $(document).on('keypress', '#input_pencatatan_hapus_password', function(e) {
			if (e.which === 13) {
				simpan_sementara_hapus_pencatatan();
			}
		}); */
		$(document).on('click', '#btn_pencatatan_download_kantong', function () {
			let urldownload = "<?php echo site_url('uptd/trans_pencatatan_penyimpanan_eksternal/download_pencatatan') ?>";
			$.fileDownload(urldownload, {
				preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
				failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
				httpMethod: "POST",
				data: $('#form_pencatatan').serialize()
			});
			return false;
		});
		$(document).on('click', '#btn_pencatatan_master', function() {
			bootbox.confirm('Halaman akan diarahkan ke Master Tempat Cooler. Apakah Anda yakin?', function(result) {
				if (result){
					window.open('<?php echo site_url('master/mst_tempat_cooler') ?>');
				}
			})
		});
		$(document).on('keydown', 'input[type="password"]', function(event) { 
			return event.key != 'Enter';
		});
		get_cut_off();
		$(document).on('click', '#btn_pencatatan_cut_off', function() {
			get_cut_off();
			$('#modal_pencatatan_cut_off').modal('show');
		});
		$(document).on('click', '.btn-clear', function() {
			$(this).closest('div.input-prepend').find('input[type=text]').val('');
			$(this).closest('div.input-prepend').find('input[type=number]').val('');
			$(this).closest('div.input-prepend').find('select').val('');
			$(this).closest('div.input-prepend').find('input[type=checkbox]').prop('checked', false);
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
	function reset_coloring(row) {
		$(row).find('td').removeClass('is-green');
		$(row).find('td').removeClass('is-yellow');
		$(row).find('td').removeClass('is-red');
	}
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
	function toggle_form_pencatatan(state) {
		if (state === 'enable') {
			$('#input_pencatatan_waktu').prop('readonly', true);
			$('#input_pencatatan_noreg_pencatatan').prop('readonly', true);

			$('#select_pencatatan_petugas').prop('disabled', false);
			$('#select_pencatatan_tempat_penyimpanan').prop('disabled', false);
			$('#input_pencatatan_rak').prop('readonly', false);
			$('#input_pencatatan_baris').prop('readonly', false);
		} else if (state === 'disable') {
			$('#input_pencatatan_waktu').prop('readonly', true);
			$('#input_pencatatan_noreg_pencatatan').prop('readonly', true);

			$('#select_pencatatan_petugas').prop('disabled', true);
			$('#select_pencatatan_tempat_penyimpanan').prop('disabled', true);
			$('#input_pencatatan_rak').prop('readonly', true);
			$('#input_pencatatan_baris').prop('readonly', true);
		}
	}
	function simpan_pencatatan() {
		tabel_pencatatan.search('').columns().search('').draw();
		let data = {
			pencatatan: [],
			list_kantong_baru: [],
			list_kantong_dihapus: []
		}
		data.pencatatan = $('#form_pencatatan').serializeObject();
		$('#tbl_pencatatan tbody tr').each(function(index, element) {
			if ($(this).hasClass('tr-to-delete')) {
				let data_row = tabel_pencatatan.row($(this)).data();
				let id = data_row.dtdlde_id;
				let barcode = $(this).attr('barcode');
				let alasan = $(this).attr('alasan');
				if (id !== undefined && id !== null && id !== '' && barcode !== undefined && barcode !== null && barcode !== '') {
					data.list_kantong_dihapus.push({id: id, barcode: barcode, alasan: alasan});
				}
			} else {
				let id = $(this).attr('tpld_id');
				let barcode = $(element).find('input.pencatatan-input-barcode.is-new').val();
				if (id !== undefined && id !== null && id !== '' && barcode !== undefined && barcode !== null && barcode !== '') {
					data.list_kantong_baru.push({id: id, barcode: barcode});
				}
			}
		});
		if ($('#select_pencatatan_petugas').val() === undefined || $('#select_pencatatan_petugas').val() === null || $('#select_pencatatan_petugas').val() === '') {
			bootbox.alert('Petugas tidak boleh kosong.');
			return false;
		}
		if ($('#select_pencatatan_tempat_penyimpanan').val() === undefined || $('#select_pencatatan_tempat_penyimpanan').val() === null || $('#select_pencatatan_tempat_penyimpanan').val() === '') {
			bootbox.alert('Tempat penyimpanan tidak boleh kosong.');
			return false;
		}
		$.ajax({
			url: "<?php echo site_url('uptd/trans_pencatatan_penyimpanan_eksternal/simpan_pencatatan'); ?>",
			type: 'post',
			dataType: 'json',
			data: data,
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				if (response.status) {
					bootbox.alert(response.msg, function() {
						detail_pencatatan(response.id);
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
	function cari_pencatatan() {
		$.ajax({
			url: "<?php echo site_url('uptd/trans_pencatatan_penyimpanan_eksternal/get_pencatatan'); ?>",
			type: 'post',
			dataType: 'json',
			data: $('#form_pencatatan_pencarian').serializeObject(),
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				if (response.status) {
					tabel_pencatatan_pencarian.clear().draw();
					tabel_pencatatan_pencarian.rows.add(response.data).draw();
					tabel_pencatatan_pencarian.columns.adjust();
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
	function detail_pencatatan(id) {
		$.ajax({
			url: "<?php echo site_url('uptd/trans_pencatatan_penyimpanan_eksternal/get_detail_pencatatan'); ?>",
			type: 'post',
			dataType: 'json',
			data: {id: id},
			beforeSend: function () {
				$('#loading').modal('show');
				tabel_pencatatan.search('').columns().search('').draw();
			},
			success: function (response) {
				if (response.status_pencatatan) {
					$('#input_pencatatan_id').val(response.data_pencatatan.id_pencatatan);
					$('#input_pencatatan_waktu').val(response.data_pencatatan.waktu_pencatatan);
					$('#input_pencatatan_noreg_pencatatan').val(response.data_pencatatan.noreg_pencatatan);
					$('#select_pencatatan_petugas').val(response.data_pencatatan.petugas_kode).trigger('change');
					$('#select_pencatatan_tempat_penyimpanan').val(response.data_pencatatan.tempat_penyimpanan_kode).trigger('change');
					$('#input_pencatatan_rak').val(response.data_pencatatan.no_rak);
					$('#input_pencatatan_baris').val(response.data_pencatatan.no_baris);
					tabel_pencatatan.clear().draw();
					if (response.status_kantong) {
						tabel_pencatatan.rows.add(response.data_kantong).draw();
						tabel_pencatatan.columns.adjust();
					}
					toggle_form_pencatatan('disable');

					$('#btn_pencatatan_tambah').prop('disabled', false);
					$('#btn_pencatatan_simpan').prop('disabled', true);
					$('#btn_pencatatan_ubah').prop('disabled', false);
					$('#btn_pencatatan_cari').prop('disabled', false);
					$('#btn_pencatatan_download_kantong').prop('disabled', false);
					$('#btn_pencatatan_tambah_kantong').prop('disabled', true);
					$('#tbl_pencatatan tbody tr button.btn-hapus').prop('disabled', true);

					$('#modal_pencatatan_pencarian').modal('hide');
				} else {
					$('#btn_pencatatan_simpan').prop('disabled', true);
					$('#btn_pencatatan_ubah').prop('disabled', true);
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
	function cek_labu_exist_pencatatan(no_barcode, index_exclude) {
		let arr_barcode = [];
		$('#tbl_pencatatan tbody tr').each(function(index, element) {
			if (index !== index_exclude) {
				arr_barcode.push($(element).find('input.pencatatan-input-barcode').val());
			}
		});
		if (arr_barcode.indexOf(no_barcode) === -1 || no_barcode === '') {
			return false;
		} else {
			return true;
		}
	}
	function detail_labu_pencatatan(index, no_barcode) {
		$.ajax({
			url: "<?php echo site_url('uptd/trans_pencatatan_penyimpanan_eksternal/get_detail_labu_pencatatan'); ?>",
			type: 'post',
			dataType: 'json',
			data: {no_barcode: no_barcode},
			beforeSend: function () {
				$('#loading').modal('show');
				$(tabel_pencatatan.row(index).nodes()).closest('tr').attr('tpld_id', '');
				$(tabel_pencatatan.row(index).nodes()).closest('tr').find('td:not(.no-clear)').html('');
				reset_coloring($(tabel_pencatatan.row(index).nodes()).closest('tr'));
			},
			success: function (response) {
				if (response.status) {
					$(tabel_pencatatan.row(index).nodes()).closest('tr').attr('tpld_id', response.data.tpld_id);
					$(tabel_pencatatan.row(index).nodes()).closest('tr').find('td.no_kantong').html(response.data.no_kantong);
					$(tabel_pencatatan.row(index).nodes()).closest('tr').find('td.goldar').html(response.data.goldar);
					$(tabel_pencatatan.row(index).nodes()).closest('tr').find('td.tgl_aftap').html(response.data.tgl_aftap);
					$(tabel_pencatatan.row(index).nodes()).closest('tr').find('td.tgl_expired').html(response.data.tgl_expired);
					$(tabel_pencatatan.row(index).nodes()).closest('tr').find('td.jenis').html(response.data.jenis);
					$(tabel_pencatatan.row(index).nodes()).closest('tr').find('td.volume').html(response.data.volume);
					$(tabel_pencatatan.row(index).nodes()).closest('tr').find('td.sifilis_sco').html(response.data.sifilis_sco);
					$(tabel_pencatatan.row(index).nodes()).closest('tr').find('td.sifilis_hasil').html(response.data.sifilis_hasil);
					$(tabel_pencatatan.row(index).nodes()).closest('tr').find('td.hbsag_sco').html(response.data.hbsag_sco);
					$(tabel_pencatatan.row(index).nodes()).closest('tr').find('td.hbsag_hasil').html(response.data.hbsag_hasil);
					$(tabel_pencatatan.row(index).nodes()).closest('tr').find('td.hcv_sco').html(response.data.hcv_sco);
					$(tabel_pencatatan.row(index).nodes()).closest('tr').find('td.hcv_hasil').html(response.data.hcv_hasil);
					$(tabel_pencatatan.row(index).nodes()).closest('tr').find('td.hiv_sco').html(response.data.hiv_sco);
					$(tabel_pencatatan.row(index).nodes()).closest('tr').find('td.hiv_hasil').html(response.data.hiv_hasil);
					$(tabel_pencatatan.row(index).nodes()).closest('tr').find('td.nat_sco').html(response.data.nat_sco);
					$(tabel_pencatatan.row(index).nodes()).closest('tr').find('td.nat_hasil').html(response.data.nat_hasil);
					$(tabel_pencatatan.row(index).nodes()).closest('tr').find('td.status_distribusi').html(response.data.status_distribusi);
					if ((index + 1) < tabel_pencatatan.data().count()) {
						$(tabel_pencatatan.row(index + 1).nodes()).closest('tr').find('input.pencatatan-input-barcode').focus();
					} else {
						$(':focus').blur();
					}
					coloring_callback($(tabel_pencatatan.row(index).nodes()).closest('tr'), response.data);
					tabel_pencatatan.columns.adjust();
				} else {
					bootbox.alert(response.msg, function() {
						$(tabel_pencatatan.row(index).nodes()).closest('tr').find('input.pencatatan-input-barcode').val('');
						$(tabel_pencatatan.row(index).nodes()).closest('tr').find('input.pencatatan-input-barcode').focus();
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
	function hapus_pencatatan(element) {
		let barcode = $(element).closest('tr').find('input.pencatatan-input-barcode').val();
		let is_new = $(element).closest('tr').find('input.pencatatan-input-barcode').hasClass('is-new');
		if (is_new) {
			tabel_pencatatan.row($(element).parents('tr')).remove().draw();
		} else {
			if (barcode !== undefined && barcode !== null && barcode !== '') {
				show_modal_hapus_pencatatan(tabel_pencatatan.row($(element).closest('tr')).index());
			}
		}
	}
	function show_modal_hapus_pencatatan(index) {
		reset_form('form_pencatatan_hapus');
		$('#input_pencatatan_hapus_index').val(index);
		$('#modal_pencatatan_hapus').modal('show');
		$('#input_pencatatan_hapus_alasan').focus();
	}
	function simpan_sementara_hapus_pencatatan() {
		$.ajax({
			url: "<?php echo site_url('uptd/trans_pencatatan_penyimpanan_eksternal/validasi_password'); ?>",
			type: 'post',
			dataType: 'json',
			data: {password: $('#input_pencatatan_hapus_password').val()},
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				if (response.status) {
					let index = $('#input_pencatatan_hapus_index').val();
					if (index !== null && index !== '') {
						let barcode = $(tabel_pencatatan.row(index).nodes()).closest('tr').find('input.pencatatan-input-barcode').val();
						$(tabel_pencatatan.row(index).nodes()).closest('tr').attr('title', 'Klik simpan untuk menghapus dari transaksi.');
						$(tabel_pencatatan.row(index).nodes()).closest('tr').addClass('tr-to-delete');
						$(tabel_pencatatan.row(index).nodes()).closest('tr').find('input.pencatatan-input-barcode').closest('td').html(barcode);
						$(tabel_pencatatan.row(index).nodes()).closest('tr').find('button.btn-hapus').prop('disabled', true);
						$(tabel_pencatatan.row(index).nodes()).closest('tr').attr('barcode', barcode);
						$(tabel_pencatatan.row(index).nodes()).closest('tr').attr('alasan', $('#input_pencatatan_hapus_alasan').val());
						$('#modal_pencatatan_hapus').modal('hide');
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
	function simpan_cut_off() {
		$.ajax({
			url: '<?php echo site_url('uptd/trans_pencatatan_penyimpanan_eksternal/simpan_cut_off'); ?>',
			type: 'post',
			dataType: 'json',
			data: $('#form_pencatatan_cut_off').serializeObject(),
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				if (response.status) {
					$('#modal_pencatatan_cut_off').modal('hide');
					get_cut_off();
				}
				bootbox.alert(response.msg);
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
	function get_cut_off(alert = false) {
		$.ajax({
			url: '<?php echo site_url('uptd/trans_pencatatan_penyimpanan_eksternal/get_cut_off'); ?>',
			type: 'post',
			dataType: 'json',
			success: function (response) {
				if (response.status) {
					set_data_cut_off(response.data);
				}
				if (alert) {
					bootbox.alert(response.msg);
				}
			}
		});
	}
	function set_data_cut_off(data) {
		reset_form('form_pencatatan_cut_off');
		$('#input_pencatatan_cut_off_tanggal').val(data.cut_off_tanggal);
		$('#input_pencatatan_cut_off_volume_min').val(data.cut_off_volume_min);
		$('#input_pencatatan_cut_off_volume_max').val(data.cut_off_volume_max);
		$('#select_pencatatan_cut_off_jenis_darah').val(data.cut_off_jenis_darah);
		if (data.cut_off_is_nat === '1') {
			$('#checkbox_pencatatan_cut_off_is_nat').prop('checked', true);
		} else {
			$('#checkbox_pencatatan_cut_off_is_nat').prop('checked', false);
		}
		if (data.cut_off_is_not_expired === '1') {
			$('#checkbox_pencatatan_cut_off_is_not_expired').prop('checked', true);
		} else {
			$('#checkbox_pencatatan_cut_off_is_not_expired').prop('checked', false);
		}
	}
</script>