<style type="text/css">
	.container {
		width: 100%;
		margin: 0;
		position: relative;
	}

	.panel-loading {
		background: transparent url('<?php echo base_url('assets/img/spinner-box.gif') ?>') center center no-repeat;
	}

	.panel-loading > * {
		opacity: 0.2;
	}

	.panel-heading-small{
		padding:3px 4px;
	}

	.panel-body{
		padding: 5px;
	}

	.main-section > .row {
		width: 100%;
		box-sizing: border-box;
		position: relative;
		display: block;
		margin: 2px 0 5px 0;
	}

	.main-section .blur {
		filter: blur(2px);
		-webkit-filter: blur(2px);
		-moz-filter: blur(2px);
		-o-filter: blur(2px);
		-ms-filter: blur(2px);
		pointer-events: none;
	}

	/*.checkboxCustom{
	    margin-left: 20px;
    	margin-top: -5px;
	}*/

/*	.checkboxElementsCustom{
		height: 40px;
	}*/

	#tableDataKunjungan tbody tr.selected {
		background-color: #BBDEFB;
	}

	#formFilter table tr td {
		border: none;
	}

	#formFilter .input-group {
		margin-bottom: 5px;
	}

	#formFilter .input-group .input-group-addon:first-child {
		min-width: 130px;
		text-align: left;
	}

	#formTambah table tr td {
		border: none;
	}

	#formTambah .input-group {
		margin-bottom: 5px;
	}

	#formTambah .input-group .input-group-addon:first-child {
		min-width: 130px;
		text-align: left;
	}

	#tree-resume-hist .expand-all {
		margin-bottom: 35px;
	}

	.no-border-radius {
		border-radius: 0px !important
	}
	.nowrap{
		white-space: nowrap;
	}

	table.dataTable tbody tr.table-primary {
	    background-color: #d4c4d4;
	    border-color: #d9230f;
	    cursor: default;
	}
	.toolbarPencarian{
		display:inline-block;
	}
	.toolbarSimpanLembur {
		display:inline-block;
	}
	.toolbarPegawaiLembur {
		display:inline-block;
	}
	.toolbarPegawaiLembur #btnBatalListPegawaiLembur{
		margin-right: 2px;
	}

	.toolbarPegawaiLembur #btnResetListPegawaiLembur{
		margin-right: 2px;
	}

	#btnSimpanListPegawai{
		outline: none;
		margin-top: 200px;
	}
	textarea#kegiatan_lembur {
		width: 332px;
    margin-top: 3px;
	}
	form#frmKegiatanLembur{
		display: inline-block;
    padding-left: 94px;
	}

</style>
<!-- BEGIN LOADING MODAL -->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading-notif" class="label label-important">Menyimpan</span>
	</div>
</div>
<!-- END OF LOADING MODAL -->

<!-- BEGIN PEMBATALAN MODAL -->
<div class="modal" id="mdlPembatalan">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Pembatalan</h5>
      </div>
      <div class="modal-body">
        <form class="form-horizontal">
        	<input type="hidden" class="form-control" id="id_pembatalan_pengajuan_lembur" name="id_pembatalan_pengajuan_lembur">
					<div class="form-group">
					<label for="alasan_batal" class="col-sm-2 control-label">Alasan Batal</label>
					<div class="col-sm-10">
					  <textarea class="form-control" id="alasan_batal_pengajuan_lembur" name="alasan_batal_pengajuan_lembur"></textarea>
					</div>
					</div>
				</form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" id="btnSimpanBatalPengajuan">Simpan Pembatalan</button>
        <button type="button" class="btn btn-default" id="closeMdlPembatalan">Tutup</button>
      </div>
    </div>
  </div>
</div>
<!-- END OF PEMBATALAN MODAL -->

<!-- BEGIN KELOLA PESERTA MODAL -->
<div class="modal" id="mdlPeserta">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">PESERTA LEMBUR</h5>
      </div>
      <div class="modal-body">
        
      </div>
      <div class="modal-footer">
      </div>
    </div>
  </div>
</div>
<!-- END OF KELOLA PESERTA MODAL -->

<!-- BEGIN PEMBATALAN PEGAWAI LEMBUR MODAL -->
<div class="modal" id="mdlBatalPegawaiLembur">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="display: block;">
      <div class="modal-header">
        <h5 class="modal-title">PEMBATALAN PEGAWAI LEMBUR</h5>
      </div>
      <div class="modal-body">
        <form class="form-horizontal">
					<div class="form-group">
					<label for="alasan_batal" class="col-sm-2 control-label">Alasan Batal</label>
					<div class="col-sm-10">
					  <textarea class="form-control" id="alasan_batal_pegawai_lembur" name="alasan_batal_pegawai_lembur"></textarea>
					</div>
					</div>
				</form>
      </div>
      <div class="modal-footer">
      	<button type="button" class="btn btn-success" id="btnSimpanBatalPegawaiLembur">Simpan Pembatalan</button>
        <button type="button" class="btn btn-default" id="closeMdlBatalPegawaiLembur">Tutup</button>
      </div>
    </div>
  </div>
</div>
<!-- END OF PEMBATALAN PEGAWAI LEMBUR MODAL -->

<!-- BEGIN GAGAL BATAL PEGAWAI LEMBUR MODAL -->
<div class="modal" id="mdlGagalBatalPegawaiLembur">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><strong>LIST PEGAWAI YANG GAGAL BATAL</strong></h5>
      </div>
      <div class="modal-body">
        <table id="tblGagalBatalPegawaiLembur" class="table table-bordered">
					<thead>
					<tr>
						<th><?=strtoupper(LABEL_NIP)?></th>
						<th>NAMA</th>
						<th>TGL LEMBUR</th>
						<th>KETERANGAN</th>
					</tr>
					</thead>
					<tbody id="tblBodyGagalBatalPegawaiLembur">
						<tr>
							<td></td>
							<td></td>
							<td></td>
						</tr>
					</tbody>
				</table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" id="closeMdlGagalBatalPegawaiLembur">Tutup</button>
      </div>
    </div>
  </div>
</div>
<!-- END OF  GAGAL BATAL PEGAWAI LEMBUR MODAL -->

<!-- BEGIN LIST GAGAL SIMPAN PEGAWAI LEMBUR MODAL -->
<div class="modal" id="mdlListGagalSimpanPegawai">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">LIST PEGAWAI YANG GAGAL/TIDAK BISA SIMPAN</h5>
      </div>
      <div class="modal-body">
        <table id="tblListGagalSimpanPegawai" class="table table-bordered">
					<thead>
					<tr>
						<th><?=strtoupper(LABEL_NIP)?></th>
						<th>NAMA</th>
						<th>KETERANGAN</th>
					</tr>
					</thead>
					<tbody id="tblBodyListGagalSimpanPegawai">
						<tr>
							<td></td>
							<td></td>
							<td></td>
						</tr>
					</tbody>
				</table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" id="closeMdlListGagalSimpanPegawai">Tutup</button>
      </div>
    </div>
  </div>
</div>
<!-- END OF LIST GAGAL SIMPAN PEGAWAI LEMBUR MODAL -->

<!-- Main section -->
<div class="main-section">
	<div class="row">
		<div class="subheader col-md-6" style="text-align: left">
		</div>
		<div class="subheader col-md-6">
			<span class="blinker">
				<?php echo strtoupper($menu['title']) ?>
			</span>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div id="panel-list-lembur" class="panel panel-success contain-loading-box">
				<div class="panel-body">
					<div class="container-fluid">
						<div class="row">
							<div class="col-md-12">
				<div id="panel-pencarian" class="panel panel-success contain-loading-box">
					<div class="panel-heading panel-heading-small">
						<strong>PENGAJUAN</strong>
						<form>
							<input type="hidden" id="unit_instalasi_for_listPegawaiForPengajuanLembur" name="unit_instalasi_for_listPegawaiForPengajuanLembur"> 
							<input type="hidden" id="id_pengajuan_lembur_simpan_pegawai" name="id_pengajuan_lembur_simpan_pegawai"> 
							<input type="hidden" id="is_verif_pengajuan_lembur_simpan_pegawai" name="is_verif_pengajuan_lembur_simpan_pegawai"> 
							<input type="hidden" id="tgl_for_listPegawaiForPengajuanLembur" name="tgl_for_listPegawaiForPengajuanLembur">
						</form>
					</div>
					<div class="panel-body" style="">
								<form class="form-horizontal" method="post" id="formTambah" autocomplete="off">
									<input type="hidden" name="id_pengajuan_lembur" id="id_pengajuan_lembur" value="" />

									<div class="col-md-4">
										<div class="input-group">
											<span class="input-group-addon">Unit</span>
											<select id="unit_instalasi" name="unit_instalasi" class="form-control">
											</select>
										</div>
									</div>

									<div class="col-md-4">
										<div class="input-group">
											<span class="input-group-addon">Bulan Lembur</span>

											<div class="input-group date no-border-radius datetimepickerMY" style="margin: 0;">
												<input class="form-control no-border-radius inputmaskMY" style="margin: 0;" type="text"
												       name="bulan_pengajuan" id="bulan_pengajuan" value="<?php echo date('m-Y'); ?>"/>
												<span class="input-group-addon no-border-radius" style="padding: 8px 6px;">
													<span class="glyphicon glyphicon-calendar"></span>
												</span>
											</div>
										</div>									
									</div>

									<div class="col-md-4">
										<div class="input-group">
											<span class="input-group-addon">Dengan Makan</span>
											<div class="checkbox form-control">
											   	<label>
											      <input type="checkbox" id="chk_dengan_makan" name="chk_dengan_makan" class="checkboxElementsCustom" value="1"> 
											    </label>
											</div>
										</div>
									</div>

									<div class="col-md-4">
										<div class="input-group">
											<span class="input-group-addon">Pengaju Lembur</span>
											<input type="hidden" class="form-control" name="idPengajuLembur" id="idPengajuLembur" value="<?php echo $mpgKodeUser; ?>">
											<input type="text" class="form-control" name="textPengajuLembur" id="textPengajuLembur" value="<?php echo $namaUser; ?>" disabled>
										</div>
									</div>

									<div class="col-md-4">
										<div class="input-group">
											<span class="input-group-addon">Tanggal Pengajuan</span>
											<div class="input-group date no-border-radius datetimepickerDMY" style="margin: 0;">
												<input class="form-control no-border-radius inputmaskDMY" style="margin: 0;" type="text"
												       name="tgl_lembur" id="tgl_lembur" value="<?php echo date('d-m-Y'); ?>"/>
												<span class="input-group-addon no-border-radius" style="padding: 8px 6px;">
													<span class="glyphicon glyphicon-calendar"></span>
												</span>
											</div>
										</div>
									</div>

									<div class="col-md-4">
										<div class="input-group">
											<span class="input-group-addon">Keperluan Lembur</span>
											<textarea id="keperluan_lembur" name="keperluan_lembur" class="form-control">
											</textarea>
										</div>
									</div>

									<div class="col-md-12 text-center">
										<span style="display: inline;">
											<button id="btnTambahPengajuanLembur" type="button" class="btn btn-info btn-xs"><strong>tambah</strong></button>
											<button id="btnSimpanPengajuanLembur" type="button" class="btn btn-success btn-xs"><strong>simpan</strong></button>
											<button id="btnUbahPengajuanLembur" type="button" class="btn btn-warning btn-xs"><strong>ubah</strong></button>
											<button id="btnResetPengajuanLembur" type="button" class="btn btn-danger btn-xs"><strong>reset</strong></button>
										</span>
									</div>
								</form>
						</div>
				</div>
							</div>
							<div class="col-md-12">
								<hr />
								<table id="tblListPengajuanLembur" class="table table-bordered" style="cursor: pointer;">
									<thead>
									<tr>
										<th>AKSI</th>
										<th>LIST PEGAWAI</th>
										<th>TGL</th>
										<th>NO PENGAJUAN</th>
										<th>KEPERLUAN</th>
										<th>NAMA UNIT</th>
										<th>NAMA PENGAJU</th>
										<th>BULAN LEMBUR</th>
										<th>DENGAN MAKAN</th>
										<th>STATUS VERIF</th>
										<th>ALASAN VERIF</th>
										<th>NOMINAL PENGAJUAN</th>
										<th>NOMINAL SETUJUI</th>
										<th>STATUS BATAL</th>
										<th>TGL BATAL</th>
										<th>ALASAN BATAL</th>
									</tr>
									</thead>
									<tbody id="dataHasilCari">

									</tbody>
								</table>
							</div>
							<div class="col-md-12">
								<div class="well well-sm" style="margin-bottom:10px;">
										<span id="panelHeaderListPegawai"></span>
								</div>
							</div>
							<div class="col-md-5">
								<div id="panel-list-pegawai" class="panel panel-success contain-loading-box">
									<div class="panel-heading panel-heading-small">
										<strong>LIST PEGAWAI</strong>
									</div>
									<div class="panel-body" style="">
										<div class="well well-sm" style="margin-bottom:5px;">
										<span class="badge bg-info" style="margin-right:10px; display:inline-block;">Form Jam Lembur</span>

										<form class="form-inline" style="display: inline-block">
										  <div class="form-group">
										    <label for="exampleInputName2">Tgl</label>
										    <div class="input-group input-group-sm date no-border-radius datetimepickerDMY" style="margin: 0;">
													<input class="form-control no-border-radius inputmaskDMY" style="margin: 0; width: 93px;" type="text"
																				       name="tgl_simpan_lembur" id="tgl_simpan_lembur" value=""/>
													<span class="input-group-addon no-border-radius" style="padding: 6px 6px;">
														<span class="glyphicon glyphicon-calendar"></span>
													</span>
												</div>
										  </div>
										  <div class="form-group">
										    <label for="exampleInputName2">Jam</label>
										    <div class="input-group input-group-sm date no-border-radius datetimepickerHM" style="margin: 0;">
													<input class="form-control no-border-radius inputmaskHM" style="margin: 0; width: 46px;" type="text"
													       name="jam_mulai_lembur" id="jam_mulai_lembur" value=""/>
													<span class="input-group-addon no-border-radius" style="padding: 6px 6px;">
														<span class="glyphicon glyphicon-time"></span>
													</span>
												</div>
										  </div>
										  <div class="form-group">
										    <label for="exampleInputName2">S/D</label>
										    <div class="input-group input-group-sm date no-border-radius datetimepickerHM" style="margin: 0;">
																		<input class="form-control no-border-radius inputmaskHM" style="margin: 0; width: 46px;" type="text"
																		       name="jam_akhir_lembur" id="jam_akhir_lembur" value=""/>
																		<span class="input-group-addon no-border-radius" style="padding: 6px 6px;">
																			<span class="glyphicon glyphicon-time"></span>
																		</span>
																	</div>
										  </div>
										</form>
										<form id="frmKegiatanLembur" class="form-inline" style="display: inline-block">
											<div class="form-group">
										    <label for="exampleInputName2">Kegiatan</label>
										    <textarea class="form-control" id="kegiatan_lembur"></textarea>
										  </div>
										</form>

										</div>
										<table id="tblListPegawai" class="table" style="cursor: pointer;">
											<thead>
											<tr>
												<th><input type="checkbox" name="headerChkListPegawai" id="headerChkListPegawai"></th>
												<th>NAMA (<?=strtoupper(LABEL_NIP)?>)</th>
												<th>UNIT</th>
											</tr>
											</thead>
											<tbody id="dataListPegawai">

											</tbody>
										</table>
									</div>
								</div>
							</div>
							<div class="col-md-1 text-center">
								<button type="button" class="btn btn-success" id="btnSimpanListPegawai"><span class="glyphicon glyphicon-arrow-right"></span></button>
							</div>
							<div class="col-md-6">
								<div id="panel-list-pegawai" class="panel panel-success contain-loading-box">
									<div class="panel-heading panel-heading-small">
										<strong>LIST PESERTA LEMBUR </strong>
									</div>
									<div class="panel-body" style="">
										<table id="tblListPegawaiLembur" class="table" style="cursor: pointer;">
											<thead>
											<tr>
												<th><input type="checkbox" name="headerChkListPegawaiLembur" id="headerChkListPegawaiLembur"></th>
												<th>NAMA (<?=strtoupper(LABEL_NIP)?>)</th>
												<th>TGL LEMBUR</th>
												<th>KEGIATAN</th>
												<th>STATUS VERIF</th>
											</tr>
											</thead>
											<tbody id="dataListPesertaLembur">

											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="row" style="margin-bottom: 15px;">
	</div>
	<!-- hidden modals go here -->
	<div class="modalContainer">
		<?php //$this->load->view('emr/modals/view_modal_verif_emr'); ?>
		<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
			<div class="spinner"></div>
			<div class="div-notif">
				<h4><span id="loading-notif" class="label label-default">Memproses...</span></h4>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	var mpgKodeUser =  '<?php echo $mpgKodeUser; ?>';
	var namaUser =	'<?php echo $namaUser; ?>';
	var unit_pegawai_kode = '<?php echo $unit_pegawai_kode; ?>';
	var unit_pegawai_text = '<?php echo $unit_pegawai_text; ?>';
	var loginAsSdmAdmin = '<?php echo $loginAsSdmAdmin ?>';
	var loginAsSuperAdmin = '<?php echo $loginAsSuperAdmin ?>';
	var bebasUnit = true;
	var tglHariIni = '<?php echo date('d-m-Y'); ?>';

	var listChkTblPegawai = [];

	var listChkTblPegawaiLembur = [];

	if(!(loginAsSdmAdmin == '1' ||  loginAsSuperAdmin == '1')){
		bebasUnit = false;
	}

	function initFormPengajuanLembur() {
		$('#btnTambahPengajuanLembur').prop('disabled', false);
		$('#btnSimpanPengajuanLembur').prop('disabled', true);
		$('#btnUbahPengajuanLembur').prop('disabled', true);
		$('#btnResetPengajuanLembur').prop('disabled', true);

		clearForm('formTambah', '#idPengajuLembur, #textPengajuLembur');
		$('#idPengajuLembur').val(mpgKodeUser);
		$('#textPengajuLembur').val(namaUser);
		$('#tgl_lembur').val(tglHariIni);
		if(!bebasUnit){
			var data = {
			    id: unit_pegawai_kode,
			    text: unit_pegawai_text
			};

			if ($('#unit_instalasi').find("option[value='" + data.id + "']").length) {
			    $('#unit_instalasi').val(data.id).trigger('change');
			} else { 
			    // Create a DOM Option and pre-select by default
			    var newOption = new Option(data.text, data.id, true, true);
			    // Append it to the select
			    $('#unit_instalasi').append(newOption).trigger('change');
			} 
		}else{
			$('#unit_instalasi').val('').trigger('change');
		}
		disableForm('formTambah');

		initDate();
	}

	function initDate() {
		$('.datetimepickerDMY').datetimepicker({
			format: 'DD-MM-YYYY',
			language: 'en-EN',
			keepOpen: false,
			pickTime: false,
			endDate: new Date()
		});

 		$('.datetimepickerMY').datetimepicker({
			format: 'MM-YYYY',
			language: 'en-EN',
			keepOpen: false,
			pickTime: false,
			viewMode: "months", 
			minViewMode: "months",
			endDate: new Date()
		});

		$('.inputmaskDMY').inputmask({mask: 'd-m-y'});
		$('.inputmaskMY').inputmask({mask: 'm-y'});
		$('.inputmaskHM').inputmask("hh:mm", {
			placeholder: "__:__", 
			insertMode: false, 
			showMaskOnHover: true,
			hourFormat: "24"
		});
	}

	var tblListPengajuanLembur = '';
	var tblListPegawai = '';
	var tblListPegawaiLembur = '';

	$(document).ready(function () {
		initDate();
		initFormPengajuanLembur();

		$('#tblListPengajuanLembur tbody').on( 'click', 'tr td', function (e) {
			var element = e.target.type;
			var data = tblListPengajuanLembur.row( $(this).parents('tr') ).data();
			initFormPengajuanLembur();

			if(element != 'button' && data.STATUS_BATAL != '1'){
				$('#btnUbahPengajuanLembur').prop('disabled', false);

        $('#id_pengajuan_lembur').val(data.ID);
        $('#bulan_pengajuan').val(data.BULAN_PENGAJUAN_ANGKA);
				$('#tgl_lembur').val(data.TGL);
				$('#idPengajuLembur').val(data.KODE_PEGAWAI_PENGAJU);
				$('#textPengajuLembur').val(data.NAMA_PEGAWAI_PENGAJU);
				$('#keperluan_lembur').val(data.KEPERLUAN);
				$('#is_verif_pengajuan_lembur_simpan_pegawai').val(data.STATUS_VERIF);
				var dataSelect2 = {
				    id: data.KODE_UNIT,
				    text: data.NAMA_UNIT
				};

				if ($('#unit_instalasi').find("option[value='" + dataSelect2.id + "']").length) {
				    $('#unit_instalasi').val(dataSelect2.id).trigger('change');
				} else { 
				    // Create a DOM Option and pre-select by default
				    var newOption = new Option(dataSelect2.text, dataSelect2.id, true, true);
				    // Append it to the select
				    $('#unit_instalasi').append(newOption).trigger('change');
				} 
				
				if(data.IS_DENGAN_MAKAN == '1'){
					$('#chk_dengan_makan').prop('checked', true);
				}
				else{
					$('#chk_dengan_makan').prop('checked', false);
				}


				//inisiasi list pegawai dan list lembur
					listChkTblPegawai = [];
	        var data = tblListPengajuanLembur.row( $(this).parents('tr') ).data();
	        $('#unit_instalasi_for_listPegawaiForPengajuanLembur').val(data.KODE_UNIT);
	        $('#id_pengajuan_lembur_simpan_pegawai').val(data.ID);
	        $('#tgl_for_listPegawaiForPengajuanLembur').val(data.TGL);

	        $('#headerChkListPegawai').prop('checked', false);

	        $('#panelHeaderListPegawai').text(data.NAMA_UNIT+' ('+data.BULAN_PENGAJUAN+')');

	        $('#tgl_simpan_lembur').val('');
	        $('#kegiatan_lembur').val(data.KEPERLUAN);
	        tblListPegawai.ajax.reload();
	        // attachOnClickTblListPegawai();
	        tblListPegawaiLembur.ajax.reload();



	        $('html, body').animate({
	            scrollTop: $('#panel-list-pegawai').offset().top
	        }, 1000);
				//inisiasi list pegawai dan list lembur

			}
	  });

	   	$('#peserta_lembur').on('click', function(e) {
	   		e.preventDefault();
	   		var unit_instalasi = $('#unit_instalasi').val();
	   		if(unit_instalasi == ''){
	   			bootbox.alert('Unit instalasi belum dipilih.');
	   		}
	   		else{
	   			$('#mdlPeserta').modal('show');
	   		}
	   	});

	   	$('#closeMdlPembatalan').on('click', function(e) {
	   		$('#mdlPembatalan').modal('hide');
	   	});

		$('#btnSimpanBatalPengajuan').on('click', function(e) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_pengajuan_lembur_pegawai/batalPengajuanLembur') ?>',
				type: 'post',
				dataType: 'json',
				data: {
					id_pembatalan_pengajuan_lembur : $('#id_pembatalan_pengajuan_lembur').val(),
					alasan_batal_pengajuan_lembur : $('#alasan_batal_pengajuan_lembur').val(),
				},
				//processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
				//contentType: false,
				cache: false,
				beforeSend: function (jqXHR) {
					showLoadingNotification('Sedang menyimpan data. Mohon tunggu.');
				},
				success: function(response) {
					if(response.status){
						tblListPengajuanLembur.ajax.reload();
						initFormPengajuanLembur();
						$('#mdlPembatalan').modal('hide');
					}
					hideLoadingNotification();
					bootbox.alert(response.msg);
				},
				error: function (jqXHR) {
					bootbox.alert('Data lembur belum berhasil disimpan.');
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
		});

		$('#btnTambahPengajuanLembur').on('click', function(e) {
			
			if(!bebasUnit){
				initFormPengajuanLembur();
				// clearForm('formTambah', '#idPengajuLembur, #textPengajuLembur, #unit_instalasi');
				enableForm('formTambah', '#idPengajuLembur, #textPengajuLembur, #unit_instalasi, #tgl_lembur');
			}
			else{
				clearForm('formTambah', '#idPengajuLembur, #textPengajuLembur, #tgl_lembur');
				// enableForm('formTambah', '#idPengajuLembur, #textPengajuLembur, #tgl_lembur');		
				enableForm('formTambah', '#idPengajuLembur, #textPengajuLembur');		
			}
			$('#btnSimpanPengajuanLembur').prop('disabled', false);
			$('#btnUbahPengajuanLembur').prop('disabled', true);
			$('#btnResetPengajuanLembur').prop('disabled', false);
		});

		$('#btnUbahPengajuanLembur').on('click', function(e) {
			if(!bebasUnit){
				// tgl lembur sementara boleh diisi untuk keperluan mba yeny input data untuk persentasi
				// enableForm('formTambah', '#idPengajuLembur, #textPengajuLembur, #unit_instalasi, #tgl_lembur');
				enableForm('formTambah', '#idPengajuLembur, #textPengajuLembur, #unit_instalasi');
			}
			else{
				// tgl lembur sementara boleh diisi untuk keperluan mba yeny input data untuk persentasi
				// enableForm('formTambah', '#idPengajuLembur, #textPengajuLembur, #tgl_lembur');		
				enableForm('formTambah', '#idPengajuLembur, #textPengajuLembur');		
			}
			$('#btnSimpanPengajuanLembur').prop('disabled', false);
			$('#btnResetPengajuanLembur').prop('disabled', false);
		});

		$('#btnResetPengajuanLembur').on('click', function(e) {
			initFormPengajuanLembur();
		});

		tblListPengajuanLembur = $('#tblListPengajuanLembur').DataTable({
            scrollY: "270px",
            scrollX: true,
//scrollCollapse: true,
						searching: true,
            paging: true,
            dom: '<"toolbarPencarian">ftp',

            // paging: false,
            // dom: 't',
            ajax: {
                url: '<?php echo site_url('sdm/trans_pengajuan_lembur_pegawai/listPengajuanLembur'); ?>',
                type: 'post',
                data: function ( d ) {
						        d.bulan_pengajuan_filter = $('#bulan_pengajuan_filter').val();
						        d.tgl_lembur_end_filter = $('#tgl_lembur_end_filter').val();
						        d.tgl_lembur_start_filter = $('#tgl_lembur_start_filter').val();
						    },
                beforeSend: function() {
                    showLoadingNotification();
                }
            },
            createdRow : function( row, data, dataIndex){
                if(data.STATUS_BATAL == '1'){
                    $(row).addClass('table-primary');
                }
            },
            columns: [
            	{
                    data: null,
                    className: 'nowrap',
                    render: function (data, type, full, meta) {
                    	var btnAksi = '';
                    	if(data.STATUS_BATAL == '1'){
                    		btnAksi = '<span style="display: inline;">'+
							  '<button type="button" class="btn btn-xs btn-danger pembatalan" data-row="'+meta.row+'" data-id="'+data.ID+'" disabled>BATAL</button>'+
							'</span>';
                    	}
                    	else{
                    		btnAksi = '<span style="display: inline;">'+
							  '<button type="button" class="btn btn-xs btn-danger pembatalan" data-row="'+meta.row+'" data-id="'+data.ID+'">BATAL</button>'+
							'</span>';
                    	}
                        return btnAksi;
                    }
                },
                {
                    data: null,
                    className: 'nowrap',
                    render: function (data, type, full, meta) {
                    	var btnAksi = '';
                    	if(data.STATUS_BATAL == '1'){
                    		btnAksi = '<span style="display: inline;">'+
							  '<button type="button" class="btn btn-xs btn-danger kelolaPegawaiPesertaLembur" data-row="'+meta.row+'" data-id="'+data.ID+'" disabled>Tambah/Ubah</button>'+
							'</span>';
                    	}
                    	else{
                    		btnAksi = '<span style="display: inline;">'+
							  '<button type="button" class="btn btn-xs btn-danger kelolaPegawaiPesertaLembur" data-row="'+meta.row+'" data-id="'+data.ID+'">Tambah/Ubah</button>'+
							'</span>';
                    	}
                        return btnAksi;
                    }
                },
                {"data": "TGL"},
                {"data": "NO"},
                {"data": "KEPERLUAN"},
                {"data": "NAMA_UNIT", className: 'nowrap'},
                {"data": "NAMA_PEGAWAI_PENGAJU"},
                {"data": "BULAN_PENGAJUAN"},
                {
                    data: null,
                    render: function (data, type, full, meta) {
                    	var IS_DENGAN_MAKAN ='';
                    	if(data.IS_DENGAN_MAKAN == '0'){
                    		IS_DENGAN_MAKAN = '<span class="label label-default">Tidak</span>';
                    	}
                    	else if(data.IS_DENGAN_MAKAN == '1'){
                    		IS_DENGAN_MAKAN = '<span class="label label-default">Ya</span';
                    	}
                    	else{
                    		IS_DENGAN_MAKAN = '<span class="label label-default">Tdk Diketahui</span';
                    	}
                        return IS_DENGAN_MAKAN;
                    }
                },
                {
                    data: null,
                    render: function (data, type, full, meta) {
                    	var status_verif ='';
                    	if(data.STATUS_VERIF == '0'){
                    		status_verif = '<span class="label label-primary">Dalam Proses</span>';
                    	}
                    	else if(data.STATUS_VERIF == '1'){
                    		status_verif = '<span class="label label-success">Disetujui</span';
                    	}
                    	else if(data.STATUS_VERIF == '2'){
                    		status_verif = '<span class="label label-danger">Ditolak</span';
                    	}
                    	else{
                    		status_verif = '<span class="label label-default">Tdk Diketahui</span';
                    	}
                        return status_verif;
                    }
                },
                {"data": "ALASAN_VERIF"},
                {"data": "NOMINAL_PENGAJUAN"},
                {"data": "NOMINAL_SETUJUI"},
                {
                    data: null,
                    render: function (data, type, full, meta) {
                    	var status_batal ='';
                    	if(data.STATUS_BATAL == '1'){
                    		status_batal = '<span class="label label-primary">Dibatalkan</span>';
                    	}
                        return status_batal;
                    }
                },
                {"data": "TGL_BATAL"},
                {"data": "ALASAN_BATAL"},
            ]
        });

			$("div.toolbarPencarian").html(
				'<label>Tgl Pengajuan'+
				'<div class="input-group input-group-sm date no-border-radius datetimepickerDMY" style="margin: 0;">'+
							'<input class="form-control no-border-radius inputmaskDMY" style="margin: 0;" type="text"'+
														       'name="tgl_lembur_start_filter" id="tgl_lembur_start_filter" value=""/>'+
							'<span class="input-group-addon no-border-radius" style="padding: 6px 6px;">'+
								'<span class="glyphicon glyphicon-calendar"></span>'+
							'</span>'+
						'</div>'+
				'</label>'+
				'<label>&nbsp; S/D '+
						'<div class="input-group input-group-sm date no-border-radius datetimepickerDMY" style="margin: 0;">'+
							'<input class="form-control no-border-radius inputmaskDMY" style="margin: 0;" type="text"'+
														       'name="tgl_lembur_end_filter" id="tgl_lembur_end_filter" value=""/>'+
							'<span class="input-group-addon no-border-radius" style="padding: 6px 6px;">'+
								'<span class="glyphicon glyphicon-calendar"></span>'+
							'</span>'+
						'</div>'+
				'</label>'+
				'<label>&nbsp; Bulan Lembur '+
											'<div class="input-group input-group-sm date no-border-radius datetimepickerMY" style="margin: 0;">'+
												'<input class="form-control no-border-radius inputmaskMY" style="margin: 0;" type="text"'+
												       'name="bulan_pengajuan_filter" id="bulan_pengajuan_filter" value=""/>'+
												'<span class="input-group-addon no-border-radius" style="padding: 6px 6px;">'+
													'<span class="glyphicon glyphicon-calendar"></span>'+
												'</span>'+
											'</div>'+
				'</label>'+
				'&nbsp;<button class="btn btn-sm btn-success" id="btnEksekusiFilterPengajuanLembur">Cari</button>'
			).promise().done(function(){
    		initDate();
    	});		

 		$('#tblListPengajuanLembur tbody').on( 'click', 'button.pembatalan', function () {
	        var id = $(this).data('id');
	        $('#id_pembatalan_pengajuan_lembur').val(id);
	        $('#alasan_batal_pengajuan_lembur').val('');
	        $('#mdlPembatalan').modal('show');
	   	});

	   	$('#tblListPengajuanLembur tbody').on( 'click', 'button.kelolaPegawaiPesertaLembur', function () {
	   			listChkTblPegawai = [];
	        var data = tblListPengajuanLembur.row( $(this).parents('tr') ).data();
	        $('#unit_instalasi_for_listPegawaiForPengajuanLembur').val(data.KODE_UNIT);
	        $('#id_pengajuan_lembur_simpan_pegawai').val(data.ID);
	        $('#tgl_for_listPegawaiForPengajuanLembur').val(data.TGL);

	        $('#headerChkListPegawai').prop('checked', false);

	        $('#panelHeaderListPegawai').text(data.NAMA_UNIT+' ('+data.BULAN_PENGAJUAN+')');

	        tblListPegawai.ajax.reload();
	        // attachOnClickTblListPegawai();
	        tblListPegawaiLembur.ajax.reload();

	        $('html, body').animate({
	            scrollTop: $('#panel-list-pegawai').offset().top
	        }, 1000);
	   	});

	  $(document).on('change', '#headerChkListPegawai', function(e) {
			listChkTblPegawai = [];
			if($(this).is(':checked')){
				$("#tblListPegawai tr").each(function(index) {
					var isDisabled = $(this).find("td:eq(0) > input[type='checkbox']").is(':disabled');
					if(!isDisabled){
						let idChkBox = $(this).find("td:eq(0) > input[type='checkbox']").data('id');
						if(idChkBox != null && typeof(idChkBox) != 'undefined' ){
							listChkTblPegawai.push(idChkBox);
						}
						$(this).find("td:eq(0) > input[type='checkbox']").prop("checked", true);
					}
				}); 
			}else{
				$("#tblListPegawai tr").each(function(index) {
					$(this).find("td:eq(0) > input[type='checkbox']").prop("checked", false);
				});
			}
 		});

	  $(document).on('change', '#headerChkListPegawaiLembur', function(e) {
			listChkTblPegawaiLembur = [];
			if($(this).is(':checked')){
				$("#tblListPegawaiLembur tr").each(function(index) {
					var isDisabled = $(this).find("td:eq(0) > input[type='checkbox']").is(':disabled');
					if(!isDisabled){
						let idChkBox = $(this).find("td:eq(0) > input[type='checkbox']").data('id');
						if(idChkBox != null && typeof(idChkBox) != 'undefined' ){
							listChkTblPegawaiLembur.push(idChkBox);
						}
						$(this).find("td:eq(0) > input[type='checkbox']").prop("checked", true);
					}
				}); 
			}else{
				$("#tblListPegawaiLembur tr").each(function(index) {
					$(this).find("td:eq(0) > input[type='checkbox']").prop("checked", false);
				});
			}
 		});

 		$('#btnEksekusiFilterPengajuanLembur').on('click', function(e) {
 			tblListPengajuanLembur.ajax.reload();
 			tblListPegawai.ajax.reload();
			tblListPegawaiLembur.ajax.reload();
 		});

 		$('#tgl_lembur_start_filter, #tgl_lembur_end_filter, #bulan_pengajuan_filter').on('keypress',function(e) {
		    if(e.which == 13) {
	   			tblListPengajuanLembur.ajax.reload();
		 			tblListPegawai.ajax.reload();
					tblListPegawaiLembur.ajax.reload();
		    }
		});

	   	tblListPegawai = $('#tblListPegawai').DataTable({
	        scrollY: "270px",
            scrollX: true,
			//scrollCollapse: true,
			autoWidth: false,
			searching: true,
            paging: true,
            dom: '<"toolbarSimpanLembur">ftp',
            // paging: false,
            // dom: 't',
            ajax: {
                url: '<?php echo site_url('sdm/trans_pengajuan_lembur_pegawai/listPegawaiForPengajuanLembur'); ?>',
                type: 'post',
			          data: function ( d ) {
						        d.unit_instalasi = $('#unit_instalasi_for_listPegawaiForPengajuanLembur').val();
						        d.id = $('#id_pengajuan_lembur_simpan_pegawai').val();
						    },
                beforeSend: function() {
                    showLoadingNotification();
                }
            },
            columns: [
	            { 	
	            	data: null,
                    render: function (data, type, full, meta) {
                        return '<input type="checkbox" class="chkBoxListPegawai" data-id="'+data.KODE_PEGAWAI+'">';
                    },
                    orderable: false
                },
	            { 	
	            	data: null,
                    render: function (data, type, full, meta) {
                    	return data.NAMA+' ('+data.NIP+')';
                    }
              },
              {"data": "NAMA_UNIT"}
	        ],
	        rowCallback: function (row, data, index) {
            },
            initComplete: function (settings, json) {
            	attachOnClickTblListPegawai();
                hideLoadingNotification();
            },
            drawCallback: function (json) {     
                hideLoadingNotification();
            }
	    });

	    $("div.toolbarSimpanLembur").html(
				'<button type="button" class="btn btn-warning btn-xs" id="btnResetListPegawai"><span class="glyphicon glyphicon-refresh"></span> Refresh Tabel</button>'
			).promise().done(function(){
    		initDate();
    	});

	   	tblListPegawaiLembur = $('#tblListPegawaiLembur').DataTable( {
	   		scrollY: "320px",
            scrollX: true,
			//scrollCollapse: true,
			searching: true,
      createdRow : function( row, data, dataIndex){
          if(data.STATUS_BATAL == '1'){
              $(row).addClass('table-primary');
          }
      },
			autoWidth: false,
            paging: true,
            dom: '<"toolbarPegawaiLembur">ftp',
            // paging: false,
            // dom: 't',
            ajax: {
                url: '<?php echo site_url('sdm/trans_pengajuan_lembur_pegawai/listPegawaiLembur'); ?>',
                type: 'post',
                data: function ( d ) {
						        d.unit_instalasi = $('#unit_instalasi_for_listPegawaiForPengajuanLembur').val();
						        d.id = $('#id_pengajuan_lembur_simpan_pegawai').val();
						    },
						    beforeSend: function() {
			                    showLoadingNotification();
                }
            },
	        	columns: [
	            { 	
	            	data: null,
                    render: function (data, type, full, meta) {
                    		if(data.STATUS_BATAL == '1'){
                    			return '<input type="checkbox" class="chkBoxListPegawaiLembur" data-id="'+data.ID+'" disabled>';
                    		}
                    		else{
                    			return '<input type="checkbox" class="chkBoxListPegawaiLembur" data-id="'+data.ID+'">';
                    		}
                    },
                    width:10,
                    orderable: false
                },
                { 	
	            	data: null,
                    render: function (data, type, full, meta) {
                    	return data.NAMA+' ('+data.NIP+')'
                    }
                },
              {"data": "TGL_LEMBUR"},
              {"data": "KETERANGAN_KEGIATAN"},
              { 	
            			data: null,
                  render: function (data, type, full, meta) {
                  		var STATUS_VERIF = '';
                  		if(data.STATUS_BATAL == '1'){
                  			STATUS_VERIF = '<span class="label label-danger">Dibatalkan</span>';
                  		}
                  		else if(data.STATUS_VERIF == '1'){
                    		STATUS_VERIF = '<span class="label label-success">Sudah Verif</span>';
                    	}
                    	else{
                    		STATUS_VERIF = '<span class="label label-default">Belum Verif</span';
                    	}
                        return STATUS_VERIF;
                  },
                  width:10,
                  orderable: false
              },
	        ],
	        rowCallback: function (row, data, index) {
            },
            initComplete: function (settings, json) {
            	attachOnClickTblListPegawaiLembur();
              hideLoadingNotification();
            },
            drawCallback: function () {
                hideLoadingNotification();
            }
	    });

	    $("div.toolbarPegawaiLembur").html(
				'<button type="button" class="btn btn-danger btn-xs no-border-radius" id="btnBatalListPegawaiLembur"><span class="glyphicon glyphicon-trash"></span> Batal Lembur</button>'+
				'<button type="button" class="btn btn-warning btn-xs no-border-radius" id="btnResetListPegawaiLembur"><span class="glyphicon glyphicon-refresh"></span> Refresh Tabel</button>'+
				'<button type="button" class="btn btn-primary btn-xs no-border-radius" id="btnPdfListPegawaiLembur"><span class="glyphicon glyphicon-print"></span> Cetak PDF</button>'
			);

	  $('#btnSimpanListPegawai').on('click', function(e) {
 			if(listChkTblPegawai.length != 0){
 				$.ajax({
					url: '<?php echo site_url('sdm/trans_pengajuan_lembur_pegawai/simpanListPegawai') ?>',
					type: 'post',
					dataType: 'json',
					data: { 
						list_pegawai : listChkTblPegawai,
						tgl_pengajuan : $('#tgl_for_listPegawaiForPengajuanLembur').val(),
						kode_unit : $('#unit_instalasi_for_listPegawaiForPengajuanLembur').val(),
						id_pengajuan : $('#id_pengajuan_lembur_simpan_pegawai').val(),
						tgl_lembur : $('#tgl_simpan_lembur').val(),
						jam_mulai_lembur : $('#jam_mulai_lembur').val(),
						jam_akhir_lembur : $('#jam_akhir_lembur').val(),
						kegiatan_lembur : $('#kegiatan_lembur').val()
					},
					beforeSend: function (xhr) {
						showLoadingNotification('Sedang proses simpan..');
					},
					success: function (response) {
						if(response.status){
							listChkTblPegawai = [];
							tblListPegawai.ajax.reload();
							tblListPegawaiLembur.ajax.reload();
							if(response.list_gagal.length > 0){
								console.log(response.list_gagal_tr);
								$('#tblBodyListGagalSimpanPegawai').empty();
								$('#tblBodyListGagalSimpanPegawai').append(response.list_gagal_tr);
								$('#mdlListGagalSimpanPegawai').modal('show');
							}
						}
						else{
								bootbox.alert(response.msg);
						}
						hideLoadingNotification();
					},
					error: function (xhr) {
						bootbox.alert('Terjadi kesalahan saat menyimpan list data pegawai lembur.');
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
 			}
 			else{
 				bootbox.alert('Belum ada pegawai dipilih.');
 			}
			// $("#tblListPegawai tr").each(function(index) {
			// 	$(this).find("td:eq(0) > input[type='checkbox']").prop("checked", true);
			// }); 
 		});

	  $('#btnBatalListPegawaiLembur').on('click', function(e) {
	  	if($('#is_verif_pengajuan_lembur_simpan_pegawai').val() == '1'){
	  		bootbox.alert('Pengajuan sudah diverifikasi, tidak bisa tambah dan ubah peserta lembur.');
	  	}
			else if(listChkTblPegawaiLembur.length < 1){
 				bootbox.alert('Belum ada pegawai dipilih.');
 			}
	  	else{
				$('#mdlBatalPegawaiLembur').modal('show'); 			
			}
	  });

	  $('#closeMdlBatalPegawaiLembur').on('click', function(e) {
	  	$('#mdlBatalPegawaiLembur').modal('hide'); 
	  });

	  $('#closeMdlListGagalSimpanPegawai').on('click', function(e) {
	  	$('#mdlListGagalSimpanPegawai').modal('hide'); 
	  });

	  $('#closeMdlGagalBatalPegawaiLembur').on('click', function(e) {
	  	$('#mdlGagalBatalPegawaiLembur').modal('hide'); 
	  });

 		$('#btnSimpanBatalPegawaiLembur').on('click', function(e) {
 			if(listChkTblPegawaiLembur.length != 0){
 				$.ajax({
					url: '<?php echo site_url('sdm/trans_pengajuan_lembur_pegawai/batalListPegawaiLembur') ?>',
					type: 'post',
					dataType: 'json',
					data: { 
						list_pegawai : listChkTblPegawaiLembur,
						id_pengajuan : $('#id_pengajuan_lembur_simpan_pegawai').val(),
						alasan_batal_pegawai_lembur : $('#alasan_batal_pegawai_lembur').val(),
					},
					beforeSend: function (xhr) {
						showLoadingNotification('Sedang mengambil data..');
					},
					success: function (response) {
						listChkTblPegawaiLembur = [];
						$('#mdlBatalPegawaiLembur').modal('hide');
						$('#tblBodyGagalBatalPegawaiLembur').empty();
						if(response.list_gagal != ''){
							$('#tblBodyGagalBatalPegawaiLembur').append(response.list_gagal);
							$('#mdlGagalBatalPegawaiLembur').modal('show');
						}
						else{
							bootbox.alert('Berhasil batal seluruh pegawai yang dipilih.');
						}
						hideLoadingNotification();
						tblListPegawaiLembur.ajax.reload();
					},
					error: function (xhr) {
						bootbox.alert('Terjadi kesalahan saat menyimpan list data pegawai lembur.');
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
 			}
 			else{
 				bootbox.alert('Belum ada pegawai dipilih.');
 			}
			// $("#tblListPegawai tr").each(function(index) {
			// 	$(this).find("td:eq(0) > input[type='checkbox']").prop("checked", true);
			// }); 
 		});

		$('#btnSimpanPengajuanLembur').on('click', function() {
				var form = $('#formTambah')[0];
				var data = new FormData(form);

				var tgl_lembur = $('#tgl_lembur').val();
				data.append('tgl_lembur', tgl_lembur);

				var unit_instalasi = $('#unit_instalasi').val();
				data.append('unit_instalasi', unit_instalasi);

				$.ajax({
					url: '<?php echo site_url('sdm/trans_pengajuan_lembur_pegawai/simpanPengajuanLembur') ?>',
					type: 'post',
					dataType: 'json',
					data: data,
					processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
					contentType: false,
					cache: false,
					beforeSend: function (jqXHR) {
						showLoadingNotification('Sedang menyimpan data. Mohon tunggu.');
					},
					success: function(response) {
						if(response.status){
							tblListPengajuanLembur.clear().draw();
							tblListPengajuanLembur.ajax.reload();
							initFormPengajuanLembur();
						}
						hideLoadingNotification();
						bootbox.alert(response.msg);
					},
					error: function (jqXHR) {
						bootbox.alert('Data lembur belum berhasil disimpan.');
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
		});

		$('#btnResetListPegawai').on('click', function() {
 			listChkTblPegawai = [];
 			resetTblListPegawai();
 		});

 		$('#btnResetListPegawaiLembur').on('click', function() {
 			listChkTblPegawaiLembur = [];
 			resetTblListPegawaiLembur();
 		});

 		$('#btnPdfListPegawaiLembur').on('click', function() {
 			var kode = $('#id_pengajuan_lembur_simpan_pegawai').val();
 			window.open('<?php echo site_url('sdm/trans_pengajuan_lembur_pegawai/previewListPesertaLembur'); ?>?kode=' + kode , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
 		});

		$('#filter_unit').select2({
			ajax: {
				url: '<?php echo site_url("sdm/trans_pengajuan_lembur_pegawai/s2_unit") ?>',
				data: function (params) {
					var query = {
						search: params.term,
					}
					return query;
				},
				dataType: 'json',
			},
			theme: "bootstrap",
			width: '100%'
		});

		$('#unit_instalasi').select2({
			ajax: {
				url: '<?php echo site_url("sdm/trans_pengajuan_lembur_pegawai/s2_unit") ?>',
				data: function (params) {
					var query = {
						search: params.term,
					}
					return query;
				},
				dataType: 'json',
			},
			theme: "bootstrap",
			width: '100%'
		});
	});

	/***********************************************************************
	 * GLOBAL FUNCTIONS
	 ***********************************************************************/

	function resetTblListPegawai() {
		listChkTblPegawai = [];
		tblListPegawai.ajax.reload();
	}

	function resetTblListPegawaiLembur() {
		listChkTblPegawaiLembur = [];
		tblListPegawaiLembur.ajax.reload();
	}

	function attachOnClickTblListPegawai() {
		$('#tblListPegawai tbody').on('click', 'tr td', function (e) {
		 	var isDisabled = $(this).parent().find("td:eq(0) > input[type='checkbox']").is(':disabled');
		 	var data = tblListPegawai.row($(this).parents('tr')).data();

		 	if(!isDisabled && data != undefined){
	 			var element = e.target.type;
	 			if(element != 'checkbox'){
					var isChecked = $(this).parent().find("td:eq(0) > input[type='checkbox']").is(':checked');
					if(isChecked){
						let idChkBox = $(this).parent().find("td:eq(0) > input[type='checkbox']").data('id');
						let pos = listChkTblPegawai.indexOf(idChkBox);
						listChkTblPegawai.splice(pos, 1);
						$(this).parent().find("td:eq(0) > input[type='checkbox']").prop('checked', false);
					}
					else{
						let idChkBox = $(this).parent().find("td:eq(0) > input[type='checkbox']").data('id');
						listChkTblPegawai.push(idChkBox);
						$(this).parent().find("td:eq(0) > input[type='checkbox']").prop('checked', true);
					}
	 			}
		 	}
 		});
 		$(document).on('change', 'table#tblListPegawai input[type="checkbox"]', function(e) {
			if(!this.checked) {
				let idChkBox = $(this).data('id');
				let pos = listChkTblPegawai.indexOf(idChkBox);
				listChkTblPegawai.splice(pos, 1);
			} else {
				let idChkBox = $(this).data('id');
				listChkTblPegawai.push(idChkBox);
			}
 		});
	}

	function attachOnClickTblListPegawaiLembur() {
		$('#tblListPegawaiLembur tbody').on('click', 'tr td', function (e) {
		 	var isDisabled = $(this).parent().find("td:eq(0) > input[type='checkbox']").is(':disabled');
		 	var data = tblListPegawaiLembur.row( $(this).parents('tr') ).data();

		 	if(!isDisabled && data != undefined){
	 			var element = e.target.type;
	 			if(element != 'checkbox'){
					var isChecked = $(this).parent().find("td:eq(0) > input[type='checkbox']").is(':checked');
					if(isChecked){
						let idChkBox = $(this).parent().find("td:eq(0) > input[type='checkbox']").data('id');
						let pos = listChkTblPegawaiLembur.indexOf(idChkBox);
						listChkTblPegawaiLembur.splice(pos, 1);
						$(this).parent().find("td:eq(0) > input[type='checkbox']").prop('checked', false);
					}
					else{
						let idChkBox = $(this).parent().find("td:eq(0) > input[type='checkbox']").data('id');
						listChkTblPegawaiLembur.push(idChkBox);
						$(this).parent().find("td:eq(0) > input[type='checkbox']").prop('checked', true);
					}
	 			}
		 	}
 		});
 		$(document).on('change', 'table#tblListPegawaiLembur input[type="checkbox"]', function(e) {
			if(!this.checked) {
				let idChkBox = $(this).data('id');
				let pos = listChkTblPegawaiLembur.indexOf(idChkBox);
				listChkTblPegawaiLembur.splice(pos, 1);
			} else {
				let idChkBox = $(this).data('id');
				listChkTblPegawaiLembur.push(idChkBox);
			}
 		});
	}

	function showLoadingNotification(msg) {
		if (msg == '' || msg == undefined) {
			msg = 'Loading...';
		}

		$('#loading-notif').text(msg);
		$('#loading').modal('show');
	}

	function hideLoadingNotification() {
		$('div#loading').modal('hide');
	}

	function enableForm(container, notSelector) {
		$('#' + container).find('input, select, textarea').not(notSelector).each(function (i, val) {
			$(this).prop('disabled', false);
		});
	}

	function disableForm(container) {
		$('#' + container).find('input, select, textarea').each(function (i, val) {
			$(this).prop('disabled', true);
		});
	}

	function clearForm(container, notSelector) {
		$('#' + container).find('input, hidden, select, textarea').not(notSelector).each(function (i, val) {
			$this = $(this);
			if ($this.prop('tagName').toLowerCase() == 'select') {
				$this.val($(this).find('option').eq(0).val());
			} else if ($this.prop('tagName').toLowerCase() == 'input') {
				if ($this.prop('type').toLowerCase() == 'text' || $this.prop('type').toLowerCase() == 'file' || $this.prop('type').toLowerCase() == 'hidden'  || $this.prop('type').toLowerCase() == 'number') {
					$this.val('');
				}
			}
			else{
				$this.val('');
			}
		});
	}
</script>