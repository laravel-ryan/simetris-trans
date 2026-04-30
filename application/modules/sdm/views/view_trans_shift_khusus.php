<?php
	$innerHTMLShift = '<option value="">...</option>';
	if(!empty($mst_shift)){
		foreach ($mst_shift as $key => $value) {
			$innerHTMLShift .= '<option value="'.$value['KODE'].'">'.$value['NAMA'].'</option>';
		}
	}
?>
<style type="text/css">
	#form_cari .add-on, #form_tsp .add-on{
		margin: auto;
	}
	div.wrapper-judul{
        background-color: #5bb75b;
        color:#FFFFFF;
        margin: 10px 0px 0px 0px;
        text-align: justify;
        width: 100%;
    }
    h4.judul{
        display: inline-block;
        margin: 10px;
        padding: 0px;
        color: #FFFFFF;
    }
    legend{
    	border-color: #5bb75b;
    }
</style>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
	</div>
</div>
<div class="row-fluid">
	<span class="blinker right">SDM - TRANSAKSI SHIFT KHUSUS</span>
</div>
<br>



<div class="well">
	<div class="bs-docs-example">
		<div class="row-fluid">
			<form class="form-inline">
				<div class="row-fluid">
					<legend><h4>TAMBAH SHIFT PEGAWAI</h4></legend>
				</div>
				<div class="row-fluid">
					<div>
						Tanggal Mulai : 
						<input type="hidden" id="input_kode_transaksi" name="input_kode_transaksi"/>
                    	<div id="date_tgl_awal_tsp" class="input-append date">
							<input type="text" id="input_tgl_awal_tsp" name="input_tgl_awal_tsp" class="input-mini input-date" data-format="dd-MM-yyyy" required=""/>
							<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
						</div> s/d
						<div id="date_tgl_akhir_tsp" class="input-append date">
							<input type="text" id="input_tgl_akhir_tsp" name="input_tgl_akhir_tsp" class="input-mini input-date" data-format="dd-MM-yyyy" required=""/>
							<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
						</div> 
					</div>
				</div>


				 
			</form>
		</div>
	</div>
</div>		








<div class="well">
	<div class="bs-docs-example">
		<div class="row-fluid">
			<div class="span4">
				<legend><h4>TAMBAH SHIFT PEGAWAI</h4></legend>
				<form id="form_tsp" method="POST">
					<table>
						<tr>
		                   <td colspan="2"><h5>PENEMPATAN</h5></td>
		                </tr>
		                <tr>
		                    <td>Tanggal Mulai</td>
		                    <td>
		                    	<input type="hidden" id="input_kode_transaksi" name="input_kode_transaksi"/>
		                    	<div id="date_tgl_awal_tsp" class="input-append date">
									<input type="text" id="input_tgl_awal_tsp" name="input_tgl_awal_tsp" class="input-mini input-date" data-format="dd-MM-yyyy" required=""/>
									<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
								</div> s/d
								<div id="date_tgl_akhir_tsp" class="input-append date">
									<input type="text" id="input_tgl_akhir_tsp" name="input_tgl_akhir_tsp" class="input-mini input-date" data-format="dd-MM-yyyy" required=""/>
									<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
								</div> 
		                    </td>
		                </tr>
		                 <tr>
		                    <td>Satker Tujuan</td>
		                    <td><select id="slct_kode_unit_tsp" name="slct_kode_unit_tsp" required=""><?php echo show_drop_down_unit($param = array('session' => TRUE)); ?></select></td>
		                </tr>
						<tr>
		                   <td>Rincian Group</td>
		                   <td><input type="text" id="input_kode_group_tsp" name="input_kode_group_tsp" data-placeholder="Ketik nama shift.." required="" /></td>
		                </tr>
		                <tr>
		                   <td colspan="2"><br><h5>PEGAWAI</h5></td>
		                </tr>	
		                <tr>
		                    <td>Satker Asal</td>
		                    <td><select id="slct_kode_unit_asal_tsp" name="slct_kode_unit_asal_tsp" required=""><?php echo show_drop_down_unit($param = array('session' => TRUE)); ?></select></td>
		                </tr>
		                <tr>
		                    <td>Status</td>
		                    <td>
		                    	<div class="control-group">
									<input type="radio" name="rad_status_pegawai_tsp" value="1" checked="">Pegawai
									<input type="radio" name="rad_status_pegawai_tsp" value="0">Residen
								</div>
		                    </td>
		                </tr> 
		                <tr>
		                   <td>Nama Pegawai</td>
		                   <td><input type="text" id="input_kode_pegawai_tsp" name="input_kode_pegawai_tsp" data-placeholder="Ketik nama pegawai.." required="" /></td>
		                </tr>
		                <tr>
		                	<td></td>
		                	<td>
		                		<br>
		                		<button type="button" id="btn_tambah" class="btn btn btn-primary" disabled=""><i class="icon-white fa fa-plus"></i>Tambah</button>
		                		<button type="button" id="btn_simpan" class="btn btn-success"><i class="icon-white fa fa-floppy-o"></i>Simpan</button>
		                		<button type="button" id="btn_batal" class="btn btn-danger" ><i class="icon-white fa fa-remove"></i>Batal</button>
		                	</td>
		                </tr>
					</table>
				</form>
			</div>
			<div class="span8">
				<legend><h4>FILTER PENCARIAN</h4></legend>
				<div class="row-fluid">
					<form id="form_cari" method="POST">
						<div class="span6">
							<table>
								<tr>
				                    <td><label><input type="checkbox" id="cbx_tgl"> Tanggal</label></td>
				                    <td>
				                    	<div id="date_tgl_awal" class="input-append date">
											<input type="text" id="input_tgl_awal" name="input_tgl_awal" class="input-mini input-date" data-format="dd-MM-yyyy" />
											<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
										</div> s/d
										<div id="date_tgl_akhir" class="input-append date">
											<input type="text" id="input_tgl_akhir" name="input_tgl_akhir" class="input-mini input-date" data-format="dd-MM-yyyy" />
											<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
										</div> 
				                    </td>
				                </tr>
				                <tr>
									<td><label><input type="checkbox" id="cbx_status_pegawai"> Status</label></td>
									<td>
										<select id="slct_status_pegawai" name="slct_status_pegawai">
											<option value="">Semua</option>
											<option value="1">Pegawai</option>
											<option value="2">Residen</option>
										</select>
									</td>
								</tr>
								<tr>
				                    <td><label><input type="checkbox" id="cbx_kode_pegawai"> Nama Pegawai</label></td>
				                    <td><input type="text" id="input_kode_pegawai" name="input_kode_pegawai" data-placeholder="Ketik nama pegawai.."/></td>
				                </tr>
							</table>
						</div>
						<div class="span6">
							<table>
								<tr>
									<td><label><input type="checkbox" id="cbx_kode_pelayanan"/>Jenis Pelayanan</label></td>
									<td>
										<select id="slct_kode_pelayanan" name="slct_kode_pelayanan">
											<?php echo showDroDownJenisPelayananSession($param = array('exclude_kode_unit' => array(JNS_PLY_INAP, JNS_PLY_PENUNJANG, JNS_PLY_HOMECARE))); ?>
										</select>
									</td>
								</tr>
								<tr>
									<td><label><input type="checkbox" id="cbx_kode_instalasi"/>Nama Instalasi</label></td>
									<td>
										<select id="slct_kode_instalasi" name="slct_kode_instalasi">
											<option value="">...</option>
										</select>
									</td>
								</tr>
								<tr>
									<td><label><input type="checkbox" id="cbx_kode_sub_instalasi" />Nama Sub Instalasi</label></td>
									<td>
										<select id="slct_kode_sub_instalasi" name="slct_kode_sub_instalasi">
											<option value="">...</option>
										</select>
									</td>
								</tr>
								 <tr>
									<td></td>
									<td>
										<div>
											<button type="button" id="btn_refresh" class="btn btn-success"><i class="icon-white icon-refresh"></i>Refresh</button>
											<button type="button" id="btn_cari" class="btn btn-info"><i class="icon-white icon-search"></i>Cari</button>
										</div>
									</td>
								</tr>
							</table>
						</div>
					</form>		
				</div>
				<div class="row-fluid wrapper-judul">
				    <h4 class="judul">Data Shift Pegawai</h4>
				</div>
				<div class="row-fluid">
					<table id="tbl_list" class="table table-stripped table-bordered"></table>
				</div>
			</div>
		</div>	
	</div>
</div>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global_pelayanan.js"></script>
<script type="text/javascript">

	$table_list = '';

	$(document).ready(function(){

		$('.date').datetimepicker({
			language: 'pt-BR',
			autoclose: true,
			pickTime: false
		});

		$(document).on('focus', '.input-date', function () {
			$(this).mask("99-99-9999");
		});

		$('#input_kode_group_tsp').select2({
			placeholder: "ketikkan nama shift...",
			minimumInputLength: 0,
			allowClear: true,
			width: 'resolve',
			dropdownAutoWidth: true,
			ajax: {
				url: "<?php echo site_url('sdm/trans_shift_khusus/get_ref_shift'); ?>",
				dataType: 'json',
				quietMillis: 250,
				data: function (term, page) {
					return {
						kode_unit: $('#slct_kode_unit_tsp').val(),
						nama_shift: term,
						page: page,
						jml: '30'
					};
				},
				results: function (data, page) {
					var more = (page * 30) < data.total_count;
					return {results: data.items, more: more};
				}
			},
			escapeMarkup: function (m) {
				return m;
			}
		});

		$('#input_kode_pegawai_tsp').select2({
			placeholder: "ketikkan nama pegawai...",
			minimumInputLength: 0,
			allowClear: true,
			width: 'resolve',
			dropdownAutoWidth: true,
			ajax: {
				url: "<?php echo site_url('sdm/trans_shift_khusus/get_pegawai'); ?>",
				dataType: 'json',
				quietMillis: 250,
				data: function (term, page) {
					return {
						kode_status_pegawai: $('input[name=rad_status_pegawai_tsp]:checked').val(),
						kode_unit: $('#slct_kode_unit_asal_tsp').val(),
						nama_pegawai: term,
						page: page,
						jml: '30'
					};
				},
				results: function (data, page) {
					var more = (page * 30) < data.total_count;
					return {results: data.items, more: more};
				}
			},
			escapeMarkup: function (m) {
				return m;
			}
		});

		$table_list = $('#tbl_list').DataTable({
			scrollX: false,
			scrollY: "300px",
			scrollCollapse: true,
			paging: false,
			searching: false,
			autoWidth: true,
			info: false,
			ordering: false,
			columns: [
				{data: null, name: 'NO', visible: true, title: 'No.'},
				{
					data: null,
					name: 'AKSI',
					title: 'Aksi',
					className: 'text-center',
					render: function (data, type, full, meta) {
						return '<button type="button" id="btn_ubah" class="btn btn btn-warning"><i class="icon-white fa fa-edit"></i>Ubah</button>';
					}
				},
				{title: 'Instalasi', data: 'NAMA_UNIT', name: 'NAMA_UNIT', visible: true},
				{title: 'Rincian Group', data: 'NAMA_REF_SHIFT', name: 'NAMA_REF_SHIFT', visible: true},
				{title: 'Pegawai', data: 'NAMA_PEGAWAI', name: 'NAMA_PEGAWAI', visible: true},
				{title: 'Tgl. Awal', data: 'TGL_SHIFT_AWAL', name: 'TGL_SHIFT_AWAL', visible: true},
				{title: 'Tgl. Akhir', data: 'TGL_SHIFT_AKHIR', name: 'TGL_SHIFT_AKHIR', visible: true},
				{title: 'KODE_TRANSAKSI', data: 'KODE_TRANSAKSI', name: 'KODE_TRANSAKSI', visible: false},
				{title: 'IS_PEGAWAI', data: 'IS_PEGAWAI', name: 'IS_PEGAWAI', visible: false},
				{title: 'KODE_PEGAWAI', data: 'KODE_PEGAWAI', name: 'KODE_PEGAWAI', visible: false},
				{title: 'KODE_UNIT', data: 'KODE_UNIT', name: 'KODE_UNIT', visible: false},
				{title: 'KOE_REF_SHIFT', data: 'KOE_REF_SHIFT', name: 'KOE_REF_SHIFT', visible: false},
				{title: 'KODE_JNS_SHIFT', data: 'KODE_JNS_SHIFT', name: 'KODE_JNS_SHIFT', visible: false},
				{title: 'NAMA_JNS_SHIFT', data: 'NAMA_JNS_SHIFT', name: 'NAMA_JNS_SHIFT', visible: false},
				{title: 'JAM_MULAI', data: 'JAM_MULAI', name: 'JAM_MULAI', visible: false},
				{title: 'JAM_SELESAI', data: 'JAM_SELESAI', name: 'JAM_SELESAI', visible: false}
			],
			rowCallback: function (row, data, index) {
				var page_info = $table_list.page.info();
				var page = page_info.page;
				var start = page_info.start;
				var no = start + index + 1;
				$(row).find('td:eq(0)').html(no);
			}
		});

		function get_unit(id, kode_unit_parent){
			if (kode_unit_parent) {
				$.ajax({
					url: "<?php echo site_url('askep/askep_rawat_jalan/load_mst_unit_instalasi') ?>",
					data: {
						kode_unit_parent: kode_unit_parent
					},
					type: 'post', dataType: 'json',
					error: function (xhr, ajaxOptions, thrownError) {
						bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
					},
					beforeSend: function () {
						$('#loading').modal('show');
					},
					success: function (response) {
						var innerHTML = '<option value="">...</option>';
						$.each(response.data, function (index, value) {
							innerHTML += '<option value="' + value.KODE + '">' + value.NAMA + '</option>';
						});
						$('#' + id).empty().append(innerHTML);
						if (response.data.length === 1) {
							$('#' + id).val(response.data['0']['KODE']);
							$('#' + id).change();
						}
					},
					complete: function () {
						$('#loading').modal('hide');
					}
				});
			} else {
				$('#' + id).empty().append('<option value="">...</option>');
			}
		}

		function save_shift(){
			if($('#form_tsp').valid()){
					$.ajax({
					url: "<?php echo site_url('sdm/trans_shift_khusus/save_shift') ?>",
					data: $('#form_tsp').serializeObject(),
					type: 'post', 
					dataType: 'json',
					error: function (xhr, ajaxOptions, thrownError) {
						bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman.');
					},
					beforeSend: function () {
						$('#loading').modal('show');
					},
					success: function (response) {
						if(response.sukses){
							get_shift();
						}
						if(response.msg){
							bootbox.alert(response.msg);
						}
					},
					complete: function () {
						$('#loading').modal('hide');
					}
				});
			}
		}

		function get_shift(){
			$.ajax({
				url: "<?php echo site_url('sdm/trans_shift_khusus/get_shift') ?>",
				data: $('#form_cari').serializeObject(),
				type: 'post', 
				dataType: 'json',
				error: function (xhr, ajaxOptions, thrownError) {
					bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halama.n');
				},
				beforeSend: function () {
					$('#loading').modal('show');
					$table_list.clear().draw();
				},
				success: function (response) {
					$table_list.rows.add(response.data).draw();
					if(response.msg){
						bootbox.alert(response.msg);
					}
				},
				complete: function () {
					$('#loading').modal('hide');
				}
			});
		}

		$(document).on('change', '#slct_kode_unit_tsp', function(){
			$('#input_kode_group_tsp').select2('val', '');
		});

		$(document).on('change', '#slct_kode_unit_asal_tsp', function(){
			$('#input_kode_pegawai_tsp').select2('val', '');
		});

		$(document).on('change', 'input[name=rad_status_pegawai_tsp]', function(){
			$('#slct_kode_unit_tsp').val('');
			$('#input_kode_pegawai_tsp').select2('val', '');
		});

		$(document).on('click', '#btn_tambah, #btn_batal', function(){
			clear_form('form_tambah');
			$('#input_kode_group_tsp').select2('val', '');
			$('#input_kode_pegawai_tsp').select2('val', '');
			$(this).prop('disabled', true);
		});

		$(document).on('click', '#btn_simpan', function(){
			save_shift();
		});


		$('#input_kode_pegawai').select2({
			placeholder: "ketikkan nama pegawai...",
			minimumInputLength: 0,
			allowClear: true,
			width: 'resolve',
			dropdownAutoWidth: true,
			ajax: {
				url: "<?php echo site_url('sdm/trans_shift_khusus/get_pegawai'); ?>",
				dataType: 'json',
				quietMillis: 250,
				data: function (term, page) {
					return {
						nama_pegawai: term,
						page: page,
						jml: '30'
					};
				},
				results: function (data, page) {
					var more = (page * 30) < data.total_count;
					return {results: data.items, more: more};
				}
			},
			escapeMarkup: function (m) {
				return m;
			}
		});

		if($('#slct_kode_pelayanan').val()){
			get_unit('slct_kode_instalasi', $('#slct_kode_pelayanan').val());
		}

		$(document).on('change', '#cbx_tgl', function(){
			if($(this).is(':checked')){
				$('#input_tgl_awal, #input_tgl_akhir').val(getServerDate());
			}else{
				$('#input_tgl_awal, #input_tgl_akhir').val('');
			}
		});

		$(document).on('change', '#input_tgl_awal, #input_tgl_akhir', function(){
			if($(this).val()){
				$('#cbx_tgl').prop('checked', true);
			}else{
				$('#cbx_tgl').prop('checked', false);
			}
		});

		$(document).on('change', '#cbx_status_pegawai', function(){
			if($(this).is(':checked')){
				$('#slct_status_pegawai').focus();
			}else{
				$('#slct_status_pegawai').val('');
			}
		});

		$(document).on('change', '#slct_status_pegawai', function(){
			if($(this).val()){
				$('#cbx_status_pegawai').prop('checked', true);
			}else{
				$('#cbx_status_pegawai').prop('checked', false);
			}
		});

		$(document).on('change', '#cbx_kode_pegawai', function(){
			if($(this).is(':checked')){
				$('#input_kode_pegawai').focus();
			}else{
				$('#input_kode_pegawai').select2('val', '');
			}
		});

		$(document).on('change', '#input_kode_pegawai', function(){
			if($(this).val()){
				$('#cbx_kode_pegawai').prop('checked', true);
			}else{
				$('#cbx_kode_pegawai').prop('checked', false);
			}
		});

		$(document).on('change', '#cbx_kode_pelayanan', function(){
			if($(this).is(':checked')){
				$('#slct_kode_pelayanan').focus();
			}else{
				$('#slct_kode_pelayanan').val('');
				$('#slct_kode_instalasi, #slct_kode_sub_instalasi').empty().append('<option value="">...</option>');
			}
		});

		$(document).on('change', '#slct_kode_pelayanan', function(){
			var kode = $(this).val();
			if(kode){
				$('#cbx_kode_pelayanan').prop('checked', true);
				get_unit('slct_kode_instalasi', kode);
			}else{
				$('#cbx_kode_pelayanan').prop('checked', false);
			}	
		});

		$(document).on('change', '#cbx_kode_instalasi', function(){
			if($(this).is(':checked')){
				$('#slct_kode_instalasi').focus();
			}else{
				$('#slct_kode_instalasi').val('');
				$('#slct_kode_sub_instalasi').empty().append('<option value="">...</option>');
			}
		});

		$(document).on('change', '#slct_kode_instalasi', function(){
			var kode = $(this).val();
			if(kode){
				$('#cbx_kode_instalasi').prop('checked', true);
				get_unit('slct_kode_sub_instalasi', kode);
			}else{
				$('#cbx_kode_instalasi').prop('checked', false);
			}
		});

		$(document).on('change', '#cbx_kode_sub_instalasi', function(){
			if($(this).is(':checked')){
				$('#slct_kode_sub_instalasi').focus();
			}else{
				$('#slct_kode_sub_instalasi').val('');
			}
		});

		$(document).on('change', '#slct_kode_sub_instalasi', function(){
			if($(this).val()){
				$('#cbx_kode_sub_instalasi').prop('checked', true);
			}else{
				$('#cbx_kode_sub_instalasi').prop('checked', false);
			}
		});

		$(document).on('click', '#btn_refresh', function(){
			clear_form('form_cari');
			$('#input_kode_pegawai').select2('val', '');
		});

		$(document).on('click', '#btn_cari', function(){
			get_shift();
		});


		

	});
</script>