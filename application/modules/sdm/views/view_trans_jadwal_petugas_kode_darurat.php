<style type="text/css">
	.container {
		width: 1230px;
		max-width: 100%;
	}
	#panel_unit {
		width: 35%;
		float: left;
	}
	#panel_ruangan {
		width: 65%;
		float: left;
	}
	#panel_jadwal {
		width: 100%;
		float: left;
	}
	#tbl_unit tbody, #tbl_ruangan tbody {
		cursor: pointer;
	}
	#tbl_unit tbody tr.selected, #tbl_ruangan tbody tr.selected {
		background-color: #99FFFF !important;
	}
	div.t_fixed_header.ui .body td.td-center {
		text-align: center;
	}
	#tbd_jadwal button, #tbd_jadwal input {
		min-height: 22px;
	}
	#tbd_jadwal button.btn-copy-row-jadwal {
		margin-bottom: 1px;
		margin-top: 1px;
	}
	.input-append {
		font-size: 11px;
	}
	.input-append input.input-tanggal {
		width: 65px;
		text-align: center;
	}
	.input-append input.input-jam {
		width: 40px;
		text-align: center;
	}
	.input-append .add-on {
		margin-top: 0px !important;
		height: 12px !important;
		cursor: pointer;
	}
	.input-append i.icon-calendar {
		margin-top: -1px !important;
	}
	#tbl_jadwal .select2-container .select2-choice {
		margin-top: 1px;
		height: 22px !important;
		line-height: inherit;
		color: #000;
	}
	#tbl_jadwal .select2-container.petugas-red a, #tbl_jadwal input.input-jam.petugas-red, #tbl_jadwal .input-append .add-on.petugas-red {
		border: 1px solid red;
	}
	#tbl_jadwal .select2-container .select2-choice abbr {
		top: 3px;
	}
	#tbl_jadwal .select2-container .select2-choice div b {
		margin-top: -4px;
	}
	#tbl_jadwal .div-btn-tambah-petugas {
		float: right;
	}
	#tbl_jadwal .btn-tambah-petugas {
		width: 30px;
	}
	.text-filter {
		width: 120px;
	}
</style>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading_notif" class="label label-important"></span>
	</div>
</div>
<div class="row-fluid" style="margin-bottom: 10px;">
	<span class="blinker right"><?php echo $title ?></span>
</div>
<div class="row-fluid well">
	<div id=panel_unit>
		<table id="tbl_unit" class="table table-bordered">
			<thead>
				<tr>
					<th>Kode</th>
					<th>Unit</th>
				</tr>
			</thead>
			<tbody id="tbd_unit">
			</tbody>
		</table>
	</div>
	<div id=panel_ruangan>
		<table id="tbl_ruangan" class="table table-bordered">
			<thead>
				<tr>
					<th>Kode</th>
					<th>Ruangan</th>
					<th>Gedung</th>
				</tr>
			</thead>
			<tbody id="tbd_ruangan">
			</tbody>
		</table>
	</div>
	<div id=panel_jadwal>
		<form id="form_jadwal">
			<table id="tbl_jadwal" class="table table-bordered">
				<thead id="thd_jadwal">
				</thead>
				<tbody id="tbd_jadwal">
				</tbody>
			</table>
		</form>
	</div>
</div>

<script type="text/javascript">
	const const_kode_darurat = [];
	init_get_kode_darurat();
	let row_number_jadwal = 0;

	$(document).ready(function() {
		init_tabel_unit();
		init_tabel_ruangan();
		init_tabel_jadwal();

		$(document).on('click', '#tbl_unit tbody tr:not(.selected)', function() {
			$('#tbl_unit').find('tbody tr').removeClass('selected');
			$(this).addClass('selected');
			cari_ruangan($(this).attr('kode_unit'));
		});

		$(document).on('change', '#input_filter_unit', function() {
			filter_unit($(this).val());
		});

		$(document).on('click', '#tbl_ruangan tbody tr:not(.selected)', function() {
			$('#tbl_ruangan').find('tbody tr').removeClass('selected');
			$(this).addClass('selected');
			get_jadwal();
		});

		$(document).on('change', '#input_filter_ruangan', function() {
			filter_ruangan($(this).val());
		});

		$(document).on('click', '#btn_tambah_jadwal', function() {
			let kode_unit = $('#tbl_unit').find('tbody tr.selected:first').attr('kode_unit');
			let kode_ruang = $('#tbl_ruangan').find('tbody tr.selected:first').attr('kode_ruang');
			let tabel_ruang = $('#tbl_ruangan').find('tbody tr.selected:first').attr('tabel_ruang');
			if (kode_unit === undefined || kode_unit === null || kode_unit === '') {
				bootbox.alert('Pilih Unit terlebih dahulu.');
				return false;
			}
			if (kode_ruang === undefined || kode_ruang === null || kode_ruang === '' || tabel_ruang === undefined || tabel_ruang === null || tabel_ruang === '') {
				bootbox.alert('Pilih Ruangan terlebih dahulu.');
				return false;
			}
			tambah_jadwal();
		});

		$(document).on('click', '#btn_simpan_jadwal', function() {
			bootbox.confirm('Apakah Anda yakin akan menyimpan data jadwal?<br>Pastikan <b>Tanggal<b/>, <b>Waktu<b/> & <b>Petugas<b/> tidak boleh kosong.', function(result) {
				if (result){
					simpan_jadwal();
				}
			})
		});

		$(document).on('change', '.input-petugas', function() {
			let id_jadwal = $(this).parent().prev().find('input.hidden-id-jadwal').val();
			if (id_jadwal !== undefined && id_jadwal !== null && id_jadwal !== '') {
				if ($(this).val() === undefined || $(this).val() === null || $(this).val() === '') {
					$(this).parent().find('.select2-container').addClass('petugas-red');
					$(this).parent().prev().find('input.input-jam').addClass('petugas-red');
					$(this).parent().prev().find('div.input-append .add-on').addClass('petugas-red');
				} else {
					$(this).parent().find('.select2-container').removeClass('petugas-red');
					$(this).parent().prev().find('input.input-jam').removeClass('petugas-red');
					$(this).parent().prev().find('div.input-append .add-on').removeClass('petugas-red');
				}
			}
		});

		$(document).on('change', '#tbl_jadwal_bulan', function() {
			if ($('#tbl_jadwal_tahun').val() === undefined || $('#tbl_jadwal_tahun').val() === null || $('#tbl_jadwal_tahun').val() === '') {
				$('#tbl_jadwal_tahun').val('<?php echo date('Y') ?>');
			}
			get_jadwal();
		});

		$(document).on('change', '#tbl_jadwal_tahun', function() {
			if ($(this).val() === undefined || $(this).val() === null || $(this).val() === '') {
				$('#tbl_jadwal_bulan').val('');
			}
			get_jadwal();
		});

		$(document).on('change', '.input-jam-awal, .input-jam-akhir', function() {
			let tanggal = $(this).closest('tr').find('.input-tanggal').val();
			let kode_pegawai = '';
			let data_pegawai = $(this).closest('div.row').next().find('input.input-petugas').select2('data');
			if (data_pegawai) {
				kode_pegawai = data_pegawai['id'];
			}
			let jam_awal = $(this).closest('div.row').find('.input-jam-awal').val();
			let jam_akhir = $(this).closest('div.row').find('.input-jam-akhir').val();
			if (tanggal === undefined || tanggal === null || tanggal === '') {
				return false;
			}
			if (kode_pegawai === undefined || kode_pegawai === null || kode_pegawai === '') {
				return false;
			}
			if (jam_awal === undefined || jam_awal === null || jam_awal === '') {
				return false;
			}
			if (jam_akhir === undefined || jam_akhir === null || jam_akhir === '') {
				return false;
			}
			let data = {
				tanggal: tanggal,
				kode_pegawai: kode_pegawai,
				jam_awal: jam_awal,
				jam_akhir: jam_akhir
			};
			$.ajax({
				url: "<?php echo site_url('sdm/trans_jadwal_petugas_kode_darurat/cek_shift_pegawai'); ?>",
				type: 'post',
				dataType: 'json',
				data: data,
				beforeSend: function () {
					$('#loading').modal('show');
				},
				success: function (response) {
					if (response.status) {
					} else {
						bootbox.alert(response.msg);
					}
				},
				error: function () {
					bootbox.alert(response.msg);
				},
				complete: function () {
					$('#loading').modal('hide');
				}
			});
		});
	})

	function init_get_kode_darurat() {
		<?php foreach ($arr_kode_darurat as $kode_darurat): ?>
			const_kode_darurat.push({
				kode: "<?php echo $kode_darurat['kode'] ?>",
				kode_darurat: "<?php echo $kode_darurat['kode_darurat'] ?>",
				nama: "<?php echo $kode_darurat['nama'] ?>",
				keterangan: "<?php echo $kode_darurat['keterangan'] ?>",
				warna_hex: "<?php echo $kode_darurat['warna_hex'] ?>",
				warna_text: "<?php echo $kode_darurat['warna_text'] ?>",
				no_telp: "<?php echo $kode_darurat['no_telp'] ?>"
			});
		<?php endforeach ?>
	}

	function init_tabel_unit() {
		let caption = '';
		caption += '<div class="pull-right"><input type="text" id="input_filter_unit" class="text-filter" placeholder="Cari Unit"></div>';
		caption += '<div>LIST UNIT</div>';
		$('#tbl_unit').fixheadertable({
			caption: caption,
			showhide: false,
			height: 120,
			colratio: [80, 319]
		});
		let string_unit = '';
		<?php foreach ($arr_unit as $unit): ?>
			string_unit += '<tr kode_unit="' + "<?php echo $unit['kode'] ?>" + '" nama="<?php echo str_replace('"', '&quot;', $unit['nama']) ?>">';
			string_unit += '<td class="text-center">' + "<?php echo $unit['kode'] ?>" + '</td>';
			string_unit += '<td>' + "<?php echo str_replace('"', '&quot;', $unit['nama']) ?>" + '</td>';
			string_unit += '</tr>';
		<?php endforeach ?>
		$('#tbd_unit').append(string_unit);
	}
    function filter_unit(text) {
        let total_row = $('#tbl_unit tr').length;
        for (let i = 0; i < total_row; i++) {
            let temp_nama = $('tr:eq(' + i + ')', $('#tbl_unit')).attr('nama');
            if (temp_nama.toLowerCase().includes(text.toLowerCase())) {
                $('tr:eq(' + i + ')', $('#tbl_unit')).show();
            } else {
                $('tr:eq(' + i + ')', $('#tbl_unit')).hide();
            }
        }
    }
	function init_tabel_ruangan() {
		let caption = '';
		caption += '<div class="pull-right"><input type="text" id="input_filter_ruangan" class="text-filter" placeholder="Cari Ruangan"></div>';
		caption += '<div>LIST RUANGAN</div>';
		$('#tbl_ruangan').fixheadertable({
			caption: caption,
			showhide: false,
			height: 120,
			colratio: [120, 300, 348]
		});
	}
	function cari_ruangan(kode_unit) {
		$('#tbd_ruangan').empty();
		$('#tbd_jadwal').empty();
		$.ajax({
			url: "<?php echo site_url('sdm/trans_jadwal_petugas_kode_darurat/get_ruang'); ?>",
			type: 'post',
			dataType: 'json',
			data: {unit: kode_unit},
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				if (response.status) {
					let string_ruangan = '';
					$.each(response.data, function(index, value) {
						string_ruangan += '<tr kode_ruang="' + value.ruang_kode + '" tabel_ruang="' + value.ruang_tabel + '" nama="' +  value.ruang_nama + '">';
						string_ruangan += '<td class="text-center">' + value.ruang_kode + '</td>';
						string_ruangan += '<td>' + value.ruang_nama + '</td>';
						string_ruangan += '<td>' + (value.mpge_nama ? value.mpge_nama : '') + '</td>';
						string_ruangan += '</tr>';
					});
					$('#tbd_ruangan').append(string_ruangan);
				} else {
					bootbox.alert(response.msg);
				}
			},
			error: function () {
				bootbox.alert(response.msg);
			},
			complete: function () {
				$('#loading').modal('hide');
			}
		});
	}
    function filter_ruangan(text) {
        let total_row = $('#tbl_ruangan tr').length;
        for (let i = 0; i < total_row; i++) {
            let temp_nama = $('tr:eq(' + i + ')', $('#tbl_ruangan')).attr('nama');
            if (temp_nama.toLowerCase().includes(text.toLowerCase())) {
                $('tr:eq(' + i + ')', $('#tbl_ruangan')).show();
            } else {
                $('tr:eq(' + i + ')', $('#tbl_ruangan')).hide();
            }
        }
    }

	function init_tabel_jadwal() {
		let string_head = '<tr>';
		let colratio = [];
		let column_width = 260;

		string_head += '<th>&nbsp;</th>';
		string_head += '<th>TANGGAL</th>';
		colratio.push(40);
		colratio.push(110);
		$.each(const_kode_darurat, function(index, value) {
			string_head += '<th kode_darurat="' + value.kode_darurat + '" title="' + value.keterangan + '" style="background: ' + value.warna_hex + '; color: ' + value.warna_text + ';">';
			string_head += value.nama;
			string_head += '</th>';
			colratio.push(column_width);
		});
		string_head += '</tr>';
		$('#thd_jadwal').html(string_head);
		let caption = '<div class="pull-left">';
		let ref_bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
		let bulan = '<?php echo date('m')?>';
		caption += '<select id="tbl_jadwal_bulan" name="bulan" style="width: 120px;"><option value="">- SEMUA -</option>';
		for (let i = 0; i < 12; i++) {
			caption += '<option value="' + (i + 1).toString().padStart(2, '0') + '" ' + (((i + 1).toString().padStart(2, '0') === bulan) ? 'selected' : '') + '>' + ref_bulan[i] + '</option>';
		}
		caption += '</select>';
		let tahun = parseInt('<?php echo date('Y')?>');
		caption += '<select id="tbl_jadwal_tahun" name="tahun" style="width: 80px;"><option value="">- SEMUA -</option>';
		for (let i = tahun - 1; i <= tahun + 1; i++) {
			caption += '<option value="' + i + '" ' + ((i === tahun) ? 'selected' : '') + '>' + i + '</option>';
		}
		caption += '</select>';
		caption += '</div>';
		caption += '<div class="btn-group pull-right"><button type="button" class="btn btn-primary" id="btn_tambah_jadwal"><i class="fa fa-plus"></i>&nbsp;Tambah</button><button type="button" class="btn btn-success" id="btn_simpan_jadwal"><i class="fa fa-floppy-o"></i>&nbsp;Simpan</button></div><div>JADWAL</div>';
		$('#tbl_jadwal').fixheadertable({
			caption: caption,
			showhide: false,
			height: 440,
			colratio: colratio
		});
	}
	function tambah_jadwal () {
		let string_row = '';
		string_row += '<tr row="row_' + row_number_jadwal + '">';

		// bagian button
		string_row += '<td>';
		string_row += '<button type="button" class="btn span12 btn-danger btn-hapus-row-jadwal" onclick="hapus_row_jadwal(this)" title="Hapus Jadwal"><i class="fa fa-trash-o"></i></button>';
		// string_row += '<button type="button" class="btn span12 btn-info btn-copy-row-jadwal" onclick="copy_row_jadwal(this)" title="Copy Jadwal"><i class="fa fa-copy"></i></button>';
		// string_row += '<button type="button" class="btn span12 btn-warning btn-paste-row-jadwal" onclick="paste_row_jadwal(this)" title="Paste Jadwal"><i class="fa fa-paste"></i></button>';
		string_row += '</td>';

		// bagian tanggal
		string_row += '<td class="td-center">';
		string_row += '<div class=" input-append date-only">';
		string_row += '<input type="text" name="data[' + row_number_jadwal + '][tanggal]" class="input-tanggal inputmask-dmy span">';
		string_row += '<span class="add-on"><i data-date-icon="icon-calendar"></i></span>';
		string_row += '</div>';
		string_row += '</td>';

		// bagian kode darurat
		$.each(const_kode_darurat, function(index, value) {
			string_row += '<td kode_darurat="' + value.kode_darurat + '" class="">';
			/* coba kosongan
			string_row += '<div class="row">';
			string_row += '<input type="hidden" name="data[' + row_number_jadwal + '][arr_jadwal][][kode]" value="' + value.kode + '">';
			string_row += '<div class="input-append time-only">';
			string_row += '<input type="text" name="data[' + row_number_jadwal + '][arr_jadwal][][jam_awal]" class="input-jam inputmask-hm span">';
			string_row += '<span class="add-on"><i data-date-icon="icon-time"></i></span>';
			string_row += '</div>';
			string_row += '<span style="margin: 0px 5px;">-</span>';
			string_row += '<div class="input-append time-only">';
			string_row += '<input type="text" name="data[' + row_number_jadwal + '][arr_jadwal][][jam_akhir]" class="input-jam inputmask-hm span">';
			string_row += '<span class="add-on"><i data-date-icon="icon-time"></i></span>';
			string_row += '</div>';
			string_row += '</div>';
			string_row += '<div class="row" style="margin-bottom:3px;">';
			string_row += '<input type="text" name="data[' + row_number_jadwal + '][arr_jadwal][][petugas]" class="input-petugas span12">';
			string_row += '</div>'; */
			string_row += '<div class="row div-btn-tambah-petugas">';
			string_row += '<button row_number_jadwal="' + row_number_jadwal + '" kode_darurat="' + value.kode_darurat + '" kode="' + value.kode + '" type="button" class="btn span btn-success btn-tambah-petugas" onclick="tambah_petugas(this)"><i class="fa fa-plus"></i></button>';
			string_row += '</div>';
			string_row += '</td>';
		});
		string_row += '</tr>';
		$('#tbd_jadwal').append(string_row);

		// callback
		$('#tbl_jadwal tr[row=row_' + row_number_jadwal + '] .date-only').datetimepicker({
			language: 'pt-BR',
			format: 'dd-MM-yyyy',
			pickTime: false,
			autoclose: true,
		});
		$('#tbl_jadwal tr[row=row_' + row_number_jadwal + '] .time-only').datetimepicker({
			language: 'pt-BR',
			format: 'hh:mm',
			pickDate: false,
			pickSeconds: false,
			autoclose: true,
		});
		$('#tbl_jadwal tr[row=row_' + row_number_jadwal + '] .inputmask-dmy').inputmask({mask: 'd-m-y'});
		$('#tbl_jadwal tr[row=row_' + row_number_jadwal + '] .inputmask-hm').inputmask({mask: 'h:s'});
		$('#tbl_jadwal tr[row=row_' + row_number_jadwal + '] .input-petugas').select2({
			allowClear: true,
			placeholder: 'Pilih Petugas',
			minimumInputLength: 2,
			ajax: {
				url: "<?php echo site_url('sdm/trans_jadwal_petugas_kode_darurat/get_pegawai'); ?>",
				dataType: 'json',
				data: function (term, page) {
					return {
						kode_pegawai: term,
						kode_unit: $('#tbl_unit').find('tbody tr.selected:first').attr('kode_unit')
					};
				},
				results: function (data, page) {
					return {results: data};
				}
			}
		});
		$('#tbl_jadwal tr[row=row_' + row_number_jadwal + '] .input-tanggal').focus();
		row_number_jadwal ++;
	}
	function tambah_petugas(element) {
		let row_number_jadwal = $(element).attr('row_number_jadwal');
		let kode_darurat = $(element).attr('kode_darurat');
		let kode = $(element).attr('kode');
		let string_petugas = '';
		string_petugas += '<div class="row">';
		string_petugas += '<input type="hidden" name="data[' + row_number_jadwal + '][arr_jadwal][][kode]" value="' + kode + '">';
		string_petugas += '<div class="input-append time-only">';
		string_petugas += '<input type="text" name="data[' + row_number_jadwal + '][arr_jadwal][][jam_awal]" class="input-jam input-jam-awal inputmask-hm span">';
		string_petugas += '<span class="add-on"><i data-date-icon="icon-time"></i></span>';
		string_petugas += '</div>';
		string_petugas += '<span style="margin: 0px 5px;">-</span>';
		string_petugas += '<div class="input-append time-only">';
		string_petugas += '<input type="text" name="data[' + row_number_jadwal + '][arr_jadwal][][jam_akhir]" class="input-jam input-jam-akhir inputmask-hm span">';
		string_petugas += '<span class="add-on"><i data-date-icon="icon-time"></i></span>';
		string_petugas += '</div>';
		string_petugas += '</div>';
		string_petugas += '<div class="row" style="margin-bottom:3px;">';
		string_petugas += '<input type="text" name="data[' + row_number_jadwal + '][arr_jadwal][][petugas]" class="input-petugas span12">';
		string_petugas += '</div>';
		$(element).closest('td').find('.div-btn-tambah-petugas').before(string_petugas);

		// callback
		$('#tbl_jadwal tr[row=row_' + row_number_jadwal + '] .date-only').datetimepicker({
			language: 'pt-BR',
			format: 'dd-MM-yyyy',
			pickTime: false,
			autoclose: true,
		});
		$('#tbl_jadwal tr[row=row_' + row_number_jadwal + '] .time-only').datetimepicker({
			language: 'pt-BR',
			format: 'hh:mm',
			pickDate: false,
			pickSeconds: false,
			autoclose: true,
		});
		$('#tbl_jadwal tr[row=row_' + row_number_jadwal + '] .inputmask-dmy').inputmask({mask: 'd-m-y'});
		$('#tbl_jadwal tr[row=row_' + row_number_jadwal + '] .inputmask-hm').inputmask({mask: 'h:s'});
		$('#tbl_jadwal tr[row=row_' + row_number_jadwal + '] td[kode_darurat=' + kode_darurat + '] .input-petugas:last').select2({
			allowClear: true,
			placeholder: 'Pilih Petugas',
			minimumInputLength: 2,
			ajax: {
				url: "<?php echo site_url('sdm/trans_jadwal_petugas_kode_darurat/get_pegawai'); ?>",
				dataType: 'json',
				data: function (term, page) {
					return {
						kode_pegawai: term,
						kode_unit: $('#tbl_unit').find('tbody tr.selected:first').attr('kode_unit')
					};
				},
				results: function (data, page) {
					return {results: data};
				}
			}
		});
		$('#tbl_jadwal tr[row=row_' + row_number_jadwal + '] td[kode_darurat=' + kode_darurat + '] .time-only:last').prev().prev().find('.input-jam').focus();
	}
	function simpan_jadwal() {
		let kode_unit = $('#tbl_unit').find('tbody tr.selected:first').attr('kode_unit');
		let kode_ruang = $('#tbl_ruangan').find('tbody tr.selected:first').attr('kode_ruang');
		let tabel_ruang = $('#tbl_ruangan').find('tbody tr.selected:first').attr('tabel_ruang');
		if (kode_unit === undefined || kode_unit === null || kode_unit === '') {
			bootbox.alert('Pilih Unit terlebih dahulu.');
			return false;
		}
		if (kode_ruang === undefined || kode_ruang === null || kode_ruang === '' || tabel_ruang === undefined || tabel_ruang === null || tabel_ruang === '') {
			bootbox.alert('Pilih Ruangan terlebih dahulu.');
			return false;
		}
		let data = $('#form_jadwal').serializeObject();
		data.kode_unit = kode_unit;
		data.kode_ruang = kode_ruang;
		data.tabel_ruang = tabel_ruang;
		$.ajax({
			url: "<?php echo site_url('sdm/trans_jadwal_petugas_kode_darurat/simpan_jadwal'); ?>",
			type: 'post',
			dataType: 'json',
			data: data,
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				bootbox.alert(response.msg, function() {
					get_jadwal();
				});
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
	function get_jadwal() {
		let kode_unit = $('#tbl_unit').find('tbody tr.selected:first').attr('kode_unit');
		let kode_ruang = $('#tbl_ruangan').find('tbody tr.selected:first').attr('kode_ruang');
		let tabel_ruang = $('#tbl_ruangan').find('tbody tr.selected:first').attr('tabel_ruang');
		let bulan = $('#tbl_jadwal_bulan').val();
		let tahun = $('#tbl_jadwal_tahun').val();
		if (kode_unit === undefined || kode_unit === null || kode_unit === '') {
			return false;
		}
		if (kode_ruang === undefined || kode_ruang === null || kode_ruang === '' || tabel_ruang === undefined || tabel_ruang === null || tabel_ruang === '') {
			return false;
		}
		let data = {
			kode_unit: kode_unit,
			kode_ruang: kode_ruang,
			tabel_ruang: tabel_ruang,
			bulan: bulan,
			tahun: tahun
		};
		$.ajax({
			url: "<?php echo site_url('sdm/trans_jadwal_petugas_kode_darurat/get_jadwal'); ?>",
			type: 'post',
			dataType: 'json',
			data: data,
			beforeSend: function () {
				$('#loading').modal('show');
				$('#tbd_jadwal').empty();
			},
			success: function (response) {
				if (response.status) {
					load_jadwal(response.data);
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
	function load_jadwal(param) {
		$('#tbd_jadwal').empty();
		row_number_jadwal = 0;
		$.each(param, function(index_jadwal_per_tanggal, arr_jadwal_per_tanggal) {
			let string_row = '';
			string_row += '<tr row="row_' + row_number_jadwal + '">';
			// bagian button
			string_row += '<td>';
			string_row += '<button type="button" class="btn span12 btn-danger btn-hapus-row-jadwal" onclick="hapus_row_jadwal(this)" title="Hapus Jadwal"><i class="fa fa-trash-o"></i></button>';
			// string_row += '<button type="button" class="btn span12 btn-info btn-copy-row-jadwal" onclick="copy_row_jadwal(this)" title="Copy Jadwal"><i class="fa fa-copy"></i></button>';
			// string_row += '<button type="button" class="btn span12 btn-warning btn-paste-row-jadwal" onclick="paste_row_jadwal(this)" title="Paste Jadwal"><i class="fa fa-paste"></i></button>';
			string_row += '</td>';

			// bagian tanggal
			string_row += '<td class="td-center">';
			string_row += '<div class=" input-append date-only">';
			string_row += '<input type="text" name="data[' + row_number_jadwal + '][tanggal]" class="input-tanggal inputmask-dmy span" value="' + arr_jadwal_per_tanggal.tanggal + '">';
			string_row += '<span class="add-on"><i data-date-icon="icon-calendar"></i></span>';
			string_row += '</div>';
			string_row += '</td>';

			$.each(const_kode_darurat, function(index, value) {
				string_row += '<td kode_darurat="' + value.kode_darurat + '" class="">';
				string_row += '<div class="row div-btn-tambah-petugas">';
				string_row += '<button row_number_jadwal="' + row_number_jadwal + '" kode_darurat="' + value.kode_darurat + '" kode="' + value.kode + '" type="button" class="btn span btn-success btn-tambah-petugas" onclick="tambah_petugas(this)"><i class="fa fa-plus"></i></button>';
				string_row += '</div>';
				string_row += '</td>';
			});

			string_row += '</tr>';
			$('#tbd_jadwal').append(string_row);

			// callback
			$('#tbl_jadwal tr[row=row_' + row_number_jadwal + '] .date-only').datetimepicker({
				language: 'pt-BR',
				format: 'dd-MM-yyyy',
				pickTime: false,
				autoclose: true,
			});
			$('#tbl_jadwal tr[row=row_' + row_number_jadwal + '] .input-tanggal').prop('readonly', true);
			$('#tbl_jadwal tr[row=row_' + row_number_jadwal + '] .date-only').datetimepicker('disable');
			$('#tbl_jadwal tr[row=row_' + row_number_jadwal + '] .time-only').datetimepicker({
				language: 'pt-BR',
				format: 'hh:mm',
				pickDate: false,
				pickSeconds: false,
				autoclose: true,
			});
			$('#tbl_jadwal tr[row=row_' + row_number_jadwal + '] .inputmask-dmy').inputmask({mask: 'd-m-y'});
			$('#tbl_jadwal tr[row=row_' + row_number_jadwal + '] .inputmask-hm').inputmask({mask: 'h:s'});

			$.each(arr_jadwal_per_tanggal.arr_jadwal, function(index_jadwal, jadwal) {
				let string_petugas = '';
				string_petugas += '<div class="row">';
				string_petugas += '<input type="hidden" class="hidden-id-jadwal" name="data[' + row_number_jadwal + '][arr_jadwal][][id_jadwal]" value="' + jadwal.id_jadwal + '">';
				string_petugas += '<input type="hidden" name="data[' + row_number_jadwal + '][arr_jadwal][][kode]" value="' + jadwal.kode + '">';
				string_petugas += '<div class="input-append time-only">';
				string_petugas += '<input type="text" name="data[' + row_number_jadwal + '][arr_jadwal][][jam_awal]" class="input-jam input-jam-awal inputmask-hm span" value="' + jadwal.jam_awal + '">';
				string_petugas += '<span class="add-on"><i data-date-icon="icon-time"></i></span>';
				string_petugas += '</div>';
				string_petugas += '<span style="margin: 0px 5px;">-</span>';
				string_petugas += '<div class="input-append time-only">';
				string_petugas += '<input type="text" name="data[' + row_number_jadwal + '][arr_jadwal][][jam_akhir]" class="input-jam input-jam-akhir inputmask-hm span" value="' + jadwal.jam_akhir + '">';
				string_petugas += '<span class="add-on"><i data-date-icon="icon-time"></i></span>';
				string_petugas += '</div>';
				string_petugas += '</div>';
				string_petugas += '<div class="row" style="margin-bottom:3px;">';
				string_petugas += '<input type="text" name="data[' + row_number_jadwal + '][arr_jadwal][][petugas]" class="input-petugas span12">';
				string_petugas += '</div>';
				$('#tbl_jadwal tr[row=row_' + row_number_jadwal + '] td[kode_darurat=' + jadwal.kode_darurat + '] .div-btn-tambah-petugas').before(string_petugas);
				// callback
				$('#tbl_jadwal tr[row=row_' + row_number_jadwal + '] .time-only').datetimepicker({
					language: 'pt-BR',
					format: 'hh:mm',
					pickDate: false,
					pickSeconds: false,
					autoclose: true,
				});
				$('#tbl_jadwal tr[row=row_' + row_number_jadwal + '] .inputmask-dmy').inputmask({mask: 'd-m-y'});
				$('#tbl_jadwal tr[row=row_' + row_number_jadwal + '] .inputmask-hm').inputmask({mask: 'h:s'});
				$('#tbl_jadwal tr[row=row_' + row_number_jadwal + '] td[kode_darurat=' + jadwal.kode_darurat + '] .input-petugas:last').select2({
					allowClear: true,
					placeholder: 'Pilih Petugas',
					minimumInputLength: 2,
					ajax: {
						url: "<?php echo site_url('sdm/trans_jadwal_petugas_kode_darurat/get_pegawai'); ?>",
						dataType: 'json',
						data: function (term, page) {
							return {
								kode_pegawai: term,
								kode_unit: $('#tbl_unit').find('tbody tr.selected:first').attr('kode_unit')
							};
						},
						results: function (data, page) {
							return {results: data};
						}
					}
				});
				$('#tbl_jadwal tr[row=row_' + row_number_jadwal + '] td[kode_darurat=' + jadwal.kode_darurat + '] .input-petugas:last').select2('data', {id: jadwal.petugas, text: jadwal.petugas_nama});
			});
			row_number_jadwal++;
		});
	}
	function hapus_row_jadwal(element) {
		$(element).closest('tr').css('background-color', 'red');
		$(element).closest('tr').find('input').prop('readonly', true);
		$(element).closest('tr').find('button').prop('disabled', true);
		$(element).closest('tr').find('.input-petugas').val('').trigger('change');
		$(element).closest('tr').find('input.input-petugas').select2('enable', false);
	}
</script>