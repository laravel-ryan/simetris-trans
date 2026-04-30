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

	#formPilihPengajuan table tr td {
		border: none;
	}

	#formPilihPengajuan .input-group {
		margin-bottom: 5px;
	}

	#formPilihPengajuan .input-group .input-group-addon:first-child {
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
	table.dataTable tbody tr.table-success {
	    background-color: #cfdec4;
	    border-color: #c4d3b9;
	    cursor: default;
	}
	.toolbarPilihPengajuan {
		padding-top: 14px;
		display:inline-block;
	}
	.toolbarListLembur{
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
	#btnSimpanListPegawai{
		outline: none;
		margin-top: 200px;
	}
	tbody#bdTblListLembur tr td input[type="number"].input_text_pendek{
		width: 45px;
	}
		tbody#bdTblListLembur tr td input[type="text"].input_text_pendek{
		width: 45px;
	}
	tbody#bdTblListLembur tr td input[type="number"].input_text_panjang{
		width: 117px;
	}
	tbody#bdTblListLembur tr td input[type="text"].input_text_panjang{
		width: 117px;
	}
	table.dataTable tbody tr.table-warning {
    background-color: #f7e6d2;
    border-color: #decfbd;
    cursor: default;
	}
	.sudah-verif {
		background-color: #cfdec4;
		color: #000000;
	}
	.lembur-dibatalkan {
		background-color: #d4c4d4;
		color: #000000;
	}
	.ada-penghalang-verif {
		background-color: #f7e6d2;
		color: #000000;
	}
	hr {
	    margin-top: 1px;
	    margin-bottom: 8px;
	    border: 0;
	    border-top: 1px solid #dddddd;
	}
	table#tblTelaahLembur thead tr th{
		text-align: center;
  	vertical-align: middle;
	}

	.select2-selection__rendered {
    line-height: 16px !important;
	}
	.select2-container .select2-selection--single {
	    height: 29px !important;
	    border-radius: 0px !important
	}
	.select2-selection__arrow {
	    height: 34px !important;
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

<!-- BEGIN PILIH PENGAJUAN MODAL -->
<div class="modal fade" id="mdlPilihPengajuanLembur">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
      	<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h5 class="modal-title"><strong>Pilih Pengajuan Lembur</strong></h5>
      </div>
      <div class="modal-body">
        <div class="container-fluid">
			<div class="row">
				<div class="col-md-12">
					<form class="form-horizontal" method="post" id="formPilihPengajuan" autocomplete="off">
						<input type="hidden" name="id_lembur" id="id_lembur" value="" />

						<div class="col-md-4">
							<div class="input-group">
								<span class="input-group-addon">Tgl Range Awal</span>
<!-- 									<span class="input-group-addon">
									<label for="bulanPengajuan" style="margin: 0;">Bulan Pengajuan</label>
								</span> -->
							 	<div class="input-group input-group-sm date no-border-radius datetimepickerDMY" style="margin: 0;">
					 				<input class="form-control no-border-radius inputmaskDMY" style="margin: 0;" type="text"
					 											       name="tgl_lembur_start_filter" id="tgl_lembur_start_filter" value="<?php echo $tgl_1_tahun_lalu;  ?>"/>
					 				<span class="input-group-addon no-border-radius" style="padding: 6px 6px;">
					 					<span class="glyphicon glyphicon-calendar"></span>
					 				</span>
					 			</div>
							</div>									
						</div>

						<div class="col-md-4">
							<div class="input-group">
								<span class="input-group-addon">Tgl Range Akhir</span>
<!-- 									<span class="input-group-addon">
									<label for="bulanPengajuan" style="margin: 0;">Bulan Pengajuan</label>
								</span> -->
							 	<div class="input-group input-group-sm date no-border-radius datetimepickerDMY" style="margin: 0;">
					 				<input class="form-control no-border-radius inputmaskDMY" style="margin: 0;" type="text"
					 											       name="tgl_lembur_end_filter" id="tgl_lembur_end_filter" value="<?php echo $tgl_sekarang;  ?>"/>
					 				<span class="input-group-addon no-border-radius" style="padding: 6px 6px;">
					 					<span class="glyphicon glyphicon-calendar"></span>
					 				</span>
					 			</div>
							</div>									
						</div>

						<!-- <div class="col-md-4">
							<div class="input-group">
								<span class="input-group-addon">Nama</span>
								<input type="text" class="form-control" name="nama_filter" id="nama_filter">
							</div>
						</div>

						<div class="col-md-4">
							<div class="input-group">
								<span class="input-group-addon">Nip</span>
								<input type="text" class="form-control" name="nip_filter" id="nip_filter">
							</div>
						</div> -->

<!-- 						<div class="col-md-4">
							<div class="input-group">
								<span class="input-group-addon">Status Verif</span>
								<select id="status_verif_filter" name="status_verif_filter" class="form-control">
									<option value="">...</option>
									<option value="1">Verif</option>
									<option value="0">Belum Verif</option>
								</select>
							</div>
						</div> -->

						<div class="col-md-4">
							<div class="input-group">
								<span class="input-group-addon">Unit</span>
								<select id="unit_instalasi_filter" name="unit_instalasi_filter" class="form-control">
								</select>
							</div>
						</div>

						<div class="col-md-4">
							<div class="input-group">
								<span class="input-group-addon">Nomor Pengajuan</span>
								<input type="text" class="form-control" name="nomor_pengajuan_filter" id="nomor_pengajuan_filter">
							</div>
						</div>

						<div class="col-md-4">
							<div class="input-group">
								<span class="input-group-addon">Keperluan</span>
								<input type="text" class="form-control" name="keperluan_filter" id="keperluan_filter">
							</div>
						</div>

						<div class="col-md-4">
							<div class="input-group">
								<span class="input-group-addon">Bulan Lembur</span>
 								<div class="input-group input-group-sm date no-border-radius datetimepickerMY" style="margin: 0;">
 									<input class="form-control no-border-radius inputmaskMY" style="margin: 0;" type="text"
 									       name="bulan_pengajuan_filter" id="bulan_pengajuan_filter" value=""/>
 									<span class="input-group-addon no-border-radius" style="padding: 6px 6px;">
 										<span class="glyphicon glyphicon-calendar"></span>
 									</span>
 								</div>
							</div>									
						</div>

						<div class="col-md-4">
							<button class="btn btn-success" id="btn_filter_lembur"><span class="glyphicon glyphicon-search"></span> Cari</button>
						</div>
					</form>
				</div>
				<div class="col-md-12">
					<hr />
					<table id="tblPengajuanLembur" class="table table-bordered" style="width: 100%; cursor: pointer;">
						<thead>
						<tr>
							<th>TGL</th>
							<th>NOMOR</th>
							<th>KEPERLUAN</th>
							<th>UNIT</th>
							<th>BULAN LEMBUR</th>
							<th>STATUS</th>
						</tr>
						</thead>
						<tbody id="bdTblPengajuanLembur">

						</tbody>
					</table>
				</div>
			</div>
		</div>
      </div>
      <div class="modal-footer" style="display: none;">
        <button type="button" class="btn btn-success" id="btnSimpanBatalPengajuan">Simpan Pengajuan</button>
        <button type="button" class="btn btn-default" id="closeMdlPembatalan">Tutup</button>
      </div>
    </div>
  </div>
</div>
<!-- END OF PILIH PENGAJUAN MODAL -->

<!-- BEGIN VERIF MODAL -->
<div class="modal fade" id="mdlVerifLembur">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
      	<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h5 class="modal-title"><strong>Verifikasi Lembur</strong></h5>
      </div>
      <div class="modal-body">
        <div class="container-fluid">
			<div class="row">
				<div class="col-md-12">
					<button class="btn btn-success" id="simpanMdlVerif" style="margin-bottom: 10px;">Simpan Verifikasi</button>
					<div style="width: 100%;">
						<div class="panel panel-success">
							<div class="panel-heading">
							    <h3 class="panel-title">Tabel Verifikasi</h3>
							</div>
							<div class="panel-body table-responsive">
							<form id="frmVerifLemburOldSementaraDipindahPakAmir">
							<table id="tblListVerif" class="table table-responsive table-bordered table-stripped">
								<thead>
									<tr>
										<th>NAMA</th>
										<th>TGL LEMBUR</th>
										<th>JAM DIAJUKAN</th>
										<th>JAM PRESENSI</th>
										<th>JUMLAH JAM PRESENSI</th>
										<th>JUMLAH JAM LEMBUR</th>
										<th>NOMINAL LEMBUR</th>
										<th>JUMLAH JAM VERIF</th>
										<th>NOMINAL VERIF</th>
										<th>KETERANGAN VERIF</th>
										<th>KETERANGAN GAGAL</th>
									</tr>
								</thead>
								<tbody id="tblBdVerifLembur">
								</tbody>
							</table>
							</form>
							</div>
						</div>
						
					</div>
				</div>
			</div>
		</div>
	  </div>
	</div>
  </div>
</div>
<!-- END OF VERIF MODAL -->

<!-- BEGIN VERIF KEUANGAN MODAL -->
<div class="modal" id="mdlVerifKeuangan">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Verif Keuangan</h5>
      </div>
      <div class="modal-body">
        <form class="form-horizontal">
        	<input type="hidden" class="form-control" id="listLemburRowVerifKeuangan" name="listLemburRowVerifKeuangan">
        	<input type="hidden" class="form-control" id="id_verif_keuangan" name="id_verif_keuangan">
					<div class="form-group">
					<label for="keterangan_verif" class="col-sm-2 control-label">Keterangan Verif</label>
					<div class="col-sm-10">
					  <textarea class="form-control" id="keterangan_verif_keuangan" name="keterangan_verif_keuangan"></textarea>
					</div>
					</div>
				</form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" id="btnSimpanVerifKeuangan">Verifikasi</button>
        <button type="button" class="btn btn-default" id="closeMdlVerifKeuangan">Tutup</button>
      </div>
    </div>
  </div>
</div>
<!-- END OF VERIF KEUANGAN MODAL -->

<!-- BEGIN GAGAL VERIF sdm PEGAWAI LEMBUR MODAL -->
<div class="modal" id="mdlGagalVerifSDM">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">LIST PEGAWAI YANG GAGAL/TIDAK BISA VERIF</h5>
      </div>
      <div class="modal-body">
        <table id="tblGagalVerifSDM" class="table table-bordered">
					<thead>
					<tr>
						<th><?=strtoupper(LABEL_NIP)?></th>
						<th>NAMA</th>
						<th>KETERANGAN</th>
					</tr>
					</thead>
					<tbody id="tblBodyGagalVerifSDM">
						<tr>
							<td></td>
							<td></td>
							<td></td>
						</tr>
					</tbody>
				</table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" id="closeMdlGagalVerifSDM">Tutup</button>
      </div>
    </div>
  </div>
</div>
<!-- END OF GAGAL VERIF sdm PEGAWAI LEMBUR MODAL -->

<!-- BEGIN PROGRESS MODAL -->
<div class="modal" id="mdlProgress" data-backdrop="static">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
    	<div class="modal-body">
	    	<div class="progress" style="display:block;">
				<div id="progressBar" class="progress-bar progress-bar-striped active" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100" style="width: 25%">
					<span class="sr-only">0%</span>
				</div>
			</div>
		</div>

      <!-- <div class="modal-header">
        <h5 class="modal-title">Pembatalan</h5>
      </div> -->
      <!-- <div class="modal-body">
        
      </div> -->
      <div class="modal-footer">
      	<div class="text-center">
      		<strong>Mohon tunggu ... Proses inisiasi list pegawai ...</strong>
      	</div>
      </div>
    </div>
  </div>
</div>
<!-- END OF PROGRESS MODAL -->

				

<!-- Main section -->
<div class="main-section">
	<div class="row">
		<div class="subheader col-md-6" style="text-align: left">
		</div>
		<div class="subheader col-md-6">
			<span class="blinker">
				<?php echo strtoupper($menu['title']); ?>
			</span>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div id="panel-list-lembur" class="panel panel-success contain-loading-box">
				<div class="panel-heading panel-heading-small">
					<strong>VERIF SDM LEMBUR PEGAWAI</strong>
				</div>
				<div class="panel-body">
					<div class="container-fluid">
						<div class="row">
							<div class="col-md-2">
								<button class="btn btn-sm btn-primary" id="btnPilihPengajuanLembur"><span class="glyphicon glyphicon-duplicate"></span> Pilih Pengajuan Lembur</button>
							</div>
							<div class="col-md-10">
								<div id="wrapperKeteranganPengajuan"> <!-- style="display: none;" -->
									<div class="panel panel-info">
									  <div class="panel-body">
									    <p  class="text-info"><span class="glyphicon glyphicon-info-sign"></span> Keterangan Pengajuan</p>
											<div class="col-md-2">
												<form id="frmHiddenIdPengajuan">
													<input type="hidden" name="id_pengajuan_lembur"  id="id_pengajuan_lembur" />
												</form>
												<p><strong>Nomor Pengajuan : </strong></p>
												<span id="infoNoPengajuan"> - </span>
											</div>
											<div class="col-md-2">
												<p><strong>Tgl Pengajuan : </strong></p>
												<span id="infoTglPengajuan"> - </span>
											</div>
											<div class="col-md-2">
												<p><strong>Bulan Lembur : </strong></p>
												<span id="infoBulanPengajuan"> - </span>
											</div>
											<div class="col-md-2">
												<p><strong>Dengan Makan : </strong></p>
												<span id="infoDenganMakan"> - </span>
											</div>
											<div class="col-md-4">
												<p><strong>Keperluan : </strong></p>
												<span id="infoKeperluanPengajuan"> - </span>
											</div>

									  </div>
									</div>
								</div>
							</div>
							<div class="col-md-12">
								<hr />
								<form id="frmVerifLembur">
								<table id="tblListLembur" class="table" style="width: 100%; cursor: pointer;">
									<thead>
										<tr>	
											<th><input type="checkbox" name="headerChkListPegawai" class="headerChkListPegawai"></th>
											<th>NAMA(<?=strtoupper(LABEL_NIP)?> - STATUS)</th>
											<th>DETAIL LEMBUR</th>
											<th>PRESENSI</th>
											<th>JML DISETUJUI</th>
											<th>JML VERIF</th>
											<th>NOMINAL VERIF</th>
											<th>KETERANGAN VERIF</th>
											<th>PENGHALANG VERIF</th>
											<th>STATUS DISETUJUI</th>
											<th>KETERANGAN DISETUJUI</th>
											<th>STATUS</th>
											<th>BATAL VERIF SDM</th>
										</tr>
									</thead>
									<tbody id="bdTblListLembur">

									</tbody>
								</table>
								</form>
									<div style="margin-top: 12px;">
										<span><b>Keterangan: </b></span>
										<span class="label sudah-verif">Sudah Verif</span>
										<span class="label lembur-dibatalkan">Lembur Dibatalkan</span>
										<span class="label ada-penghalang-verif">Ada Penghalang Verif</span>
										<span><b>**Pegawai yang akan diverif adalah pegawai yang dicentang.</b></span>
									</div>
								
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div id="panel-list-telaahan" class="panel panel-success contain-loading-box">
				<div class="panel-heading panel-heading-small">
					<strong>TELAAH LEMBUR PEGAWAI</strong>
				</div>
				<div class="panel-body">
					<div class="container-fluid">
						<div class="row">
							<div class="col-md-12">
								<form class="form-inline" style="margin-bottom: 10px;">
								  <div class="form-group" style="width: 24%;">
								    <label for="exampleInputName2">Satker</label>
								    <select id="unit_instalasi" style="border-radius: 0px !important; height: 30px;" name="unit_instalasi" class="no-border-radius input-sm form-control">
										</select>
								  </div>
								  <div class="form-group">
								    <label for="exampleInputEmail2">Bulan Lembur</label>
								    <div class="input-group input-group-sm date no-border-radius datetimepickerMY" style="margin: 0;">
												<input class="form-control no-border-radius inputmaskMY" style="margin: 0;" type="text"
												       name="bulan_pengajuan_filter_telaah" id="bulan_pengajuan_filter_telaah" value=""/>
												<span class="input-group-addon no-border-radius" style="padding: 6px 6px;">
													<span class="glyphicon glyphicon-calendar"></span>
												</span>
											</div>
								  </div>
								  <button id="btnTampilTelaah" class="btn btn-sm btn-success">Tampilkan</button>
								  <button id="btnExcelTelaah" class="btn btn-sm btn-default">Download Excel</button>
								  <button id="btnPdfTelaah" class="btn btn-sm btn-default">Download PDF</button>
								</form>
								<hr />
								<div id="wTblTelaahLembur" class="table-responsive">
								<table id="tblTelaahLembur" class="table table-bordered">
								  <thead>
								  	<tr>
								  		<th rowspan="2">No</th>
								  		<th rowspan="2">Nama</th>
								  		<th rowspan="2"><?=ucfirst(LABEL_NIP)?></th>
								  		<th rowspan="2">Gol</th>
								  		<th colspan="30">Tanggal / Jumlah Kerja Lembur</th>
								  		<th colspan="2">Jumlah Jam</th>
								  		<th rowspan="2">Jumlah Makan Lembur</th>
								  		<th colspan="2">Jumlah Uang</th>
								  		<th rowspan="2">Jumlah Kotor <br /> Rp</th>
								  		<th rowspan="2">PPH 5% <br /> Rp</th>
								  		<th rowspan="2">Jumlah Diterima <br /> Rp</th>
								  	</tr>
								  	<tr>
								  		<?php
								  			for ($i=1; $i <= 30; $i++) { 
								  				echo '<th>'.$i.'</th>';
								  			}
								  		?>
								  		<th>Hari Kerja</th>
								  		<th>Hari Libur</th>
								  		<th>Lembur<br /> Rp</th>
								  		<th>Makan Lembur <br /> Rp</th>
								  	</tr>
								  </thead>
								</table>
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
	<!-- LOADING modals go here -->
	<div class="modalContainer">
		<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
			<div class="spinner"></div>
			<div class="div-notif">
				<h4><span id="loading-notif" class="label label-default">Memproses...</span></h4>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script type="text/javascript">
	var tgl_1_tahun_lalu = '<?php echo $tgl_1_tahun_lalu;  ?>';
	var tgl_sekarang = '<?php echo $tgl_sekarang;  ?>';
	var listChkTblPegawaiLembur = [];
	var tblPengajuanLembur = '';
	var tblListVerif = '';
	var dataSelectedRowPengajuanLembur = {};
	$(document).ready(function (){
		initDate();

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
			width: '87%'
		});

		$('#btnPilihPengajuanLembur').on('click', function(e) {
			$('#mdlPilihPengajuanLembur').modal('show');
		});

		initTblListLembur({});

    $("div.toolbarListLembur").html(
			'<button class="btn btn-sm btn-success" id="btnProsesVerifikasi" style="display: none;">Proses Verifikasi Old</button>'+
			'<button class="btn btn-sm btn-success" id="btnSimpanVerifikasi">Proses Verifikasi</button>'+
			'<button class="btn btn-sm btn-warning" id="btnRefreshListLembur" style="margin-left:10px">Refresh Tabel</button>'
		);

		$('#unit_instalasi_filter').select2({
			allowClear: true,
    	placeholder: "Select an attribute",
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

		$(document).on('change', '.headerChkListPegawai', function(e) {
			listChkTblPegawaiLembur = [];
			if($(this).is(':checked')){
				$("#tblListLembur tr").each(function(index) {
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
				$("#tblListLembur tr").each(function(index) {
					$(this).find("td:eq(0) > input[type='checkbox']").prop("checked", false);
				});
			}
 		});

 		initTblPengajuanLembur({});

 		$(document).on('shown.bs.modal', '#mdlPilihPengajuanLembur', function (e) {
			clearForm('formPilihPengajuan');
			initDate();
			$('#tgl_lembur_start_filter').val(tgl_1_tahun_lalu);
			$('#tgl_lembur_end_filter').val(tgl_sekarang);
			tblPengajuanLembur.clear().draw();
			tblPengajuanLembur.columns.adjust().draw();
		});

		$(document).on('hidden.bs.modal', '#mdlPilihPengajuanLembur', function (e) {
			clearForm('formPilihPengajuan');
			initDate();
			$('#tgl_lembur_start_filter').val(tgl_1_tahun_lalu);
			$('#tgl_lembur_end_filter').val(tgl_sekarang);
			tblPengajuanLembur.clear().draw();
		});

		$('#btn_filter_lembur').on('click', function(event) {
			event.preventDefault();
			var $formPilihPengajuan = $('#formPilihPengajuan');
			var form = $formPilihPengajuan[0];
			var data = new FormData(form);
			data.append('status_verif_filter', '1');

			$.ajax({
				url: '<?php echo site_url('sdm/trans_lembur_pegawai/pilihPengajuan') ?>',
				type: 'post',
				dataType: 'json',
				enctype: 'multipart/form-data',
				processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
				contentType: false,
				cache: false,
				data: data,
				beforeSend: function (xhr) {
					showLoadingNotification('Sedang melakukan pencarian data..');
				},
				success: function (response) {	
					if(response.data){
						tblPengajuanLembur.clear().draw();
						tblPengajuanLembur.rows.add(response.data).draw();
					}
					else{
						bootbox.alert(response.msg);
					}
					hideLoadingNotification();
				},
				error: function (xhr) {
					bootbox.alert('Terjadi error saat melakukan pencarian. Anda dapat ulangi pencarian.');
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
		});

		$('#tblPengajuanLembur tbody').on( 'dblclick', 'tr td', function (e) {
			listChkTblPegawaiLembur = [];
			dataSelectedRowPengajuanLembur = tblPengajuanLembur.row( $(this).parents('tr') ).data();
			setVerifikasiLembur(dataSelectedRowPengajuanLembur);
		});

		$('#mdlVerifLembur').on('show.bs.modal', function(event) {
				// $('.inputmaskNumber').inputmask({mask: '99'});
				// $('#tblVerifLembur tbody').on('input', 'tr td input[name="jamVerifJam[]"], tr td input[name="jamVerifMenit[]"]', function(event) {
				// 	var y = $(this).siblings().val();
					
		 			// var x = $(this).closest('td').next('td').text();
		 			
		 			// $(this).closest('td').next('td').find('span').text(y);
		 		// });
		});

		$('#btnProsesVerifikasi').on('click', function(e) {
			if(listChkTblPegawaiLembur.length != 0){
 				$.ajax({
					url: '<?php echo site_url('sdm/trans_lembur_pegawai/getDetailPerlemburan') ?>',
					type: 'post',
					dataType: 'json',
					data: { 
						list_lembur : listChkTblPegawaiLembur,
					},
					beforeSend: function (xhr) {
						showLoadingNotification('Mohon tunggu, Proses inisiasi pegawai..');
					},
					success: function (response) {
						if(response.foundData){
							$('#mdlVerifLembur').modal('show');
							tblListVerif.clear().draw();
							tblListVerif.rows.add(response.data).draw();
							tblListVerif.columns.adjust().draw();
						}
						else{
							bootbox.alert(response.msg);
						}
						hideLoadingNotification();
					},
					error: function (xhr) {
						bootbox.alert('Terjadi kesalahan saat mengambil list data pegawai lembur.');
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
 			}
 			else{
 				bootbox.alert('Belum ada pegawai dipilih.');
 			}
 		});

 		$('#simpanMdlVerif').on('click', function(e) {
 			e.preventDefault();
			var $frmVerifLemburOldSementaraDipindahPakAmir = $('#frmVerifLemburOldSementaraDipindahPakAmir');
			var form = $frmVerifLemburOldSementaraDipindahPakAmir[0];
			var data = new FormData(form);

			$.ajax({
				url: '<?php echo site_url('sdm/trans_lembur_pegawai/simpanVerif') ?>',
				type: 'post',
				dataType: 'json',
				enctype: 'multipart/form-data',
				processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
				contentType: false,
				cache: false,
				data: data,
				beforeSend: function (xhr) {
					showLoadingNotification('Sedang melakukan proses simpan verifikasi..');
				},
				success: function (response) {	
					listChkTblPegawaiLembur = [];
					if(response.isAnyFailInput){
						bootbox.alert('Masih terdapat pegawai <strong>GAGAL VERIF</strong> mohon perhatikan list pada kolom <strong>KETERANGAN GAGAL</strong>');
						tblListVerif.clear().draw();
						tblListVerif.rows.add(response.data).draw();
					}
					else{
						bootbox.alert('Berhasil verifikasi seluruh pegawai yang dipilih.');
						$('#mdlVerifLembur').modal('hide');
					}
					tblListLembur.clear().draw();
					tblListLembur.rows.add(response.dataListLembur).draw();
					hideLoadingNotification();
					
				},
				error: function (xhr) {
					bootbox.alert('Terjadi error saat melakukan proses simpan. Mohon proses ulang verifikasi.');
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
 		});

		initTblListVerif({});	
 		
 		$('#mdlVerifLembur').on('shown.bs.modal', function (e) {
        tblListVerif.columns.adjust();
    });

    $('#tblListLembur tbody').on('keyup', 'tr td input[name="jamVerifMenit[]"], tr td input[name="jamVerifJam[]"]', function(event) {
    	$(this).val($(this).val().replace(/[^0-9]/g, ''));
    	countSetNominalVerif($(this));
 		});

    $('#tblListLembur tbody').on('keypress', 'tr td input[name="jamVerifJam[]"], tr td input[name="jamVerifMenit[]"]', function(event) {
    	if ( event.which == 13 ) {
		     countSetNominalVerif($(this));
		  }
 		});

 		$('#btnSimpanVerifikasi').on('click', function(e) {
 			e.preventDefault();
			// var $frmVerifLembur = $('#frmVerifLembur');
			// var form = $frmVerifLembur[0];
			// var data = new FormData(form);

			var arrForm = [];

			arrForm['idLembur'] = [];
			arrForm['jamVerifJam'] = [];
			arrForm['jamVerifMenit'] = [];
			arrForm['nominalVerif'] = [];
			arrForm['keteranganVerif'] = [];

			$("#tblListLembur tr").each(function(index) {
				var listLembur = tblListLembur.row( $(this) ).data();

				var isDisabled = $(this).find("td:eq(0) > input[type='checkbox']").is(':disabled');
				var isChecked = $(this).find("td:eq(0) > input[type='checkbox']").prop("checked");

				var jamVerifJam;
				var jamVerifMenit;
				var nominalVerif;
				var keteranganVerif;

				if(!isDisabled && isChecked){
					jamVerifJam = $(this).find("td:eq(5) > input[name='jamVerifJam[]']").val();
					jamVerifMenit = $(this).find("td:eq(5) > input[name='jamVerifMenit[]']").val();
					nominalVerif = $(this).find("td:eq(6) > input[name='nominalVerif[]']").val();
					keteranganVerif = $(this).find("td:eq(7) > textarea[name='keteranganVerif[]']").val();

					if(jamVerifJam == '' || typeof jamVerifJam == 'undefined' ){
						jamVerifJam = 0;
					}
					if(jamVerifMenit == '' || typeof jamVerifMenit == 'undefined' ){
						jamVerifMenit = 0;
					}
					if(nominalVerif == '' || typeof nominalVerif == 'undefined' ){
						nominalVerif = 0;
					}
					if(keteranganVerif == '' || typeof keteranganVerif == 'undefined' ){
						keteranganVerif = '-';
					}

					jamVerifJam = parseFloat(jamVerifJam);

					jamVerifMenit = parseFloat(jamVerifMenit);

					nominalVerif = parseFloat(nominalVerif);


					arrForm['idLembur'].push(listLembur.ID);
					arrForm['jamVerifJam'].push(jamVerifJam);
					arrForm['jamVerifMenit'].push(jamVerifMenit);
					arrForm['nominalVerif'].push(nominalVerif);
					arrForm['keteranganVerif'].push(keteranganVerif);
				}
			});

			if(arrForm['idLembur'].length == 0){
				bootbox.alert('Terjadi kesalahan. Belum ada baris yang dicentang');
			}
			else{
				var paramToSimpanVerif = {};
				paramToSimpanVerif = {
					'idLembur' : arrForm['idLembur'], 
					'jamVerifJam' : arrForm['jamVerifJam'], 
					'jamVerifMenit' : arrForm['jamVerifMenit'], 
					'nominalVerif' : arrForm['nominalVerif'], 
					'keteranganVerif' : arrForm['keteranganVerif'], 
				};

				$.ajax({
					url: '<?php echo site_url('sdm/trans_lembur_pegawai/simpanVerif') ?>',
					type: 'post',
					dataType: 'json',
					// enctype: 'multipart/form-data',
					// processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
					// contentType: false,
					// cache: false,
					data: paramToSimpanVerif,
					beforeSend: function (xhr) {
						showLoadingNotification('Sedang melakukan proses simpan verifikasi..');
					},
					success: function (response) {	
						listChkTblPegawaiLembur = [];
						if(response.isAnyFailInput){
							//bootbox.alert('Masih terdapat pegawai <strong>GAGAL VERIF</strong> mohon perhatikan list pada kolom <strong>PENGHALANG VERIF</strong>');
							var tr = '';
							for (var i = 0; i < response.data.length; i++) {
								objData = response.data[i];
								tr += "<tr>"+
								"<td>"+objData.NAMA+"</td>"+
								"<td>"+objData.NIP+"</td>"+
								"<td>"+objData.KETERANGAN_GAGAL+"</td>"+
								"</tr>";	
							}
							if(tr == ''){
								"<td colspan='3'>Gagal memuat pegawai yang gagal simpan</td>";
							}
							$('#tblBodyGagalVerifSDM').empty();
							$('#tblBodyGagalVerifSDM').append(tr);
							$('#mdlGagalVerifSDM').modal('show');
						}
						else{
							bootbox.alert('Berhasil verifikasi seluruh pegawai yang dipilih.');
						}
						tblListLembur.clear().draw();
						tblListLembur.rows.add(response.dataListLembur).draw();
						hideLoadingNotification();
						
					},
					error: function (xhr) {
						bootbox.alert('Terjadi error saat melakukan proses simpan. Mohon proses ulang verifikasi.');
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
			}
 		});

		$('#closeMdlGagalVerifSDM').on('click', function(e) {
			$('#mdlGagalVerifSDM').modal('hide');
		});

 		$('#btnRefreshListLembur').on('click', function(e) {
 			e.preventDefault();
 			setVerifikasiLembur(dataSelectedRowPengajuanLembur);
 		});

		$('#tblListLembur tbody').on( 'click', 'button.verifKeuangan', function () {
      var id = $(this).data('id');
      var row = $(this).data('row');

      var rowData = tblListLembur.row(row).data();

      $('#id_verif_keuangan').val(id);
      $('#listLemburRowVerifKeuangan').val(row);
      $('#keterangan_verif_keuangan').val('Sudah siap verifikasi.');
      $('#mdlVerifKeuangan').modal('show');
   	});

		$('#tblListLembur tbody').on( 'click', 'button.batalVerifKeuangan', function () {
      var id = $(this).data('id');
      var row = $(this).data('row');

      var rowData = tblListLembur.row(row).data();
      bootbox.confirm("Anda yakin akan membatalkan verifikasi keuangan?", function(result){
      	if(result){
      		$.ajax({
						url: '<?php echo site_url('sdm/trans_lembur_pegawai/batalVerifKeuangan') ?>',
						type: 'post',
						dataType: 'json',
						data: {
							id_verif_keuangan : id,
						},
						//processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
						//contentType: false,
						cache: false,
						beforeSend: function (jqXHR) {
							showLoadingNotification('Sedang membatalkan verifikasi. Mohon tunggu.');
						},
						success: function(response) {
							if(response.status){
								//tblListLembur.ajax.reload();
								var listLemburRowVerifKeuangan = $('#listLemburRowVerifKeuangan').val();
								var rowData = tblListLembur.row(row).data();
								// rowData.STATUS_VERIF_KEUANGAN = '1';
								if(Object.keys(response.data).length > 0){
									tblListLembur.row(row).data(response.data).draw();
								}
								$('#mdlVerifKeuangan').modal('hide');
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
      	}
			})
   	});

		$('#tblListLembur tbody').on( 'click', 'button.batalVerifSDM', function () {
      var id = $(this).data('id');
      var row = $(this).data('row');
      var $this = $(this);

      var rowData = tblListLembur.row(row).data();

      bootbox.confirm("Anda yakin akan membatalkan verifikasi SDM?", function(result){
      	if(result){
      		$.ajax({
						url: '<?php echo site_url('sdm/trans_lembur_pegawai/batalVerifSDM') ?>',
						type: 'post',
						dataType: 'json',
						data: {
							id_verif_sdm : id,
						},
						//processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
						//contentType: false,
						cache: false,
						beforeSend: function (jqXHR) {
							showLoadingNotification('Sedang membatalkan verifikasi. Mohon tunggu.');
						},
						success: function(response) {
							if(response.status){
								if(Object.keys(response.data).length > 0){
									$this.closest('tr').removeClass('table-success')
									tblListLembur.row(row).data(response.data).draw(false);
								}
							}
							hideLoadingNotification();
							bootbox.alert(response.msg);
						},
						error: function (jqXHR) {
							bootbox.alert('Batal verif lembur belum berhasil.');
						},
						complete: function (jqXHR) {
							hideLoadingNotification();
						}
					});
      	}
			})
   	});
   	

   	$('#closeMdlVerifKeuangan').on('click', function(e) {
   		$('#mdlVerifKeuangan').modal('hide');
   	});

   	$('#btnSimpanVerifKeuangan').on('click', function(e) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_lembur_pegawai/verifKeuangan') ?>',
				type: 'post',
				dataType: 'json',
				data: {
					id_verif_keuangan : $('#id_verif_keuangan').val(),
					keterangan_verif : $('#keterangan_verif_keuangan').val(),
				},
				//processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
				//contentType: false,
				cache: false,
				beforeSend: function (jqXHR) {
					showLoadingNotification('Sedang menyimpan verifikasi. Mohon tunggu.');
				},
				success: function(response) {
					if(response.status){
						//tblListLembur.ajax.reload();
						var listLemburRowVerifKeuangan = $('#listLemburRowVerifKeuangan').val();
						var rowData = tblListLembur.row(listLemburRowVerifKeuangan).data();
						// rowData.STATUS_VERIF_KEUANGAN = '1';
						if(Object.keys(response.data).length > 0){
							tblListLembur.row(listLemburRowVerifKeuangan).data(response.data).draw(false);

						}
						$('#mdlVerifKeuangan').modal('hide');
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

		$('#btnTampilTelaah').on('click', function(e) {
			e.preventDefault();
			var unit = $('#unit_instalasi').val();
			var bulan_pengajuan = $('#bulan_pengajuan_filter_telaah').val();
			if(unit != '' && bulan_pengajuan != ''){
				$.ajax({
					url: '<?php echo site_url('sdm/trans_lembur_pegawai/getTelaahTabel') ?>',
					type: 'post',
					dataType: 'json',
					// enctype: 'multipart/form-data',
					// processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
					// contentType: false,
					// cache: false,
					data: {
						unit : unit,
						bulan_pengajuan : bulan_pengajuan,
					},
					beforeSend: function (xhr) {
						showLoadingNotification('Sedang melakukan inisiasi data..');
					},
					success: function (response) {
						if(response.data != ''){
							$('#wTblTelaahLembur').empty();
							$('#wTblTelaahLembur').html(response.data);
						}
						else{							
							toastr.warning(response.msg);
						}
					},
					error: function (xhr) {
						bootbox.alert('Terjadi error saat melakukan pencarian. Anda dapat ulangi pencarian.');
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
			}
			else{
				bootbox.alert('Mohon isikan filter satker dan bulan pengajuan.');
			}
		});

    $(document).on('click', '#btnExcelTelaah', function (e) {
    	e.preventDefault();
    	// 	$.ajax({
		// 			url: "<?php echo site_url('sdm/trans_lembur_pegawai/exportExcel/print/1') ?>",
		// 			type: 'post',
		// 			dataType: 'json',
		// 			// enctype: 'multipart/form-data',
		// 			// processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
		// 			// contentType: false,
		// 			// cache: false,
		// 			data: {
		// 				unit_instalasi : $('#unit_instalasi').val(),
		// 				bulan_pengajuan : $('#bulan_pengajuan_filter_telaah').val(),

		// 				// unit : unit,
		// 				// bulan_pengajuan : bulan_pengajuan,
		// 			},
		// 			beforeSend: function (xhr) {
		// 				showLoadingNotification('Sedang melakukan inisiasi data..');
		// 			},
		// 			success: function (response) {
		// 				if(response.data != ''){
		// 					$('#wTblTelaahLembur').empty();
		// 					$('#wTblTelaahLembur').html(response.data);
		// 				}
		// 				else{							
		// 					toastr.warning(response.msg);
		// 				}
		// 			},
		// 			error: function (xhr) {
		// 				console.log(xhr);
		// 				bootbox.alert('Terjadi error saat melakukan pencarian. Anda dapat ulangi pencarian.');
		// 			},
		// 			complete: function (jqXHR) {
		// 				hideLoadingNotification();
		// 			}
		// 		});


        var urldownload = "<?php echo site_url('sdm/trans_lembur_pegawai/exportExcel/print/1') ?>";
        var x = $('#unit_instalasi').val();
		var y = $('#bulan_pengajuan_filter_telaah').val();

		if(x != '' && y != ''){
			$.fileDownload(urldownload, {
				preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
				failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
				httpMethod: "post",
				data: {
					unit_instalasi : x,
					bulan_pengajuan : y
				},
			});
		}
		else{
			bootbox.alert('Satker dan Bulan Pengajuan belum diisi.');
		}

        return false;
    });

		$('#btnPdfTelaah').on('click', function(e) {
			e.preventDefault();
 			var unit_instalasi = $('#unit_instalasi').val();
			var bulan_pengajuan = $('#bulan_pengajuan_filter_telaah').val();
 			window.open('<?php echo site_url('sdm/trans_lembur_pegawai/previewListTelaahLembur'); ?>?unit_instalasi=' + unit_instalasi+'&bulan_pengajuan='+bulan_pengajuan , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
 		});


	}); //document ready


	function setVerifikasiLembur(data) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_lembur_pegawai/getPegawaiLemburByPengajuan') ?>',
				type: 'post',
				dataType: 'json',
				// enctype: 'multipart/form-data',
				// processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
				// contentType: false,
				// cache: false,
				data: {
					id_pengajuan : data.ID,
				},
				beforeSend: function (xhr) {
					showLoadingNotification('Sedang melakukan inisiasi data..');
				},
				success: function (response) {
					if(response.data){
						tblListLembur.clear().draw();
						tblListLembur.rows.add(response.data).draw();
						$('#id_pengajuan_lembur').val(data.ID);
						$('#infoNoPengajuan').text(data.NO);
						$('#infoTglPengajuan').text(data.TGL);
						$('#infoBulanPengajuan').text(data.BULAN_PENGAJUAN);
						$('#infoKeperluanPengajuan').text(data.KEPERLUAN);
						if(data.IS_DENGAN_MAKAN == '1'){
							$('#infoDenganMakan').text('Ya');
						}
						else{
							$('#infoDenganMakan').text('Tidak');
						}
						$('#mdlPilihPengajuanLembur').modal('hide');
					}
					else{
						tblListLembur.clear().draw();
						$('#id_pengajuan_lembur').val(' - ');
						$('#infoNoPengajuan').text(' - ');
						$('#infoTglPengajuan').text(' - ');
						$('#infoBulanPengajuan').text(' - ');
						$('#infoKeperluanPengajuan').text(' - ');
						$('#infoDenganMakan').text(' - ');
						$('#mdlPilihPengajuanLembur').modal('hide');
						bootbox.alert(response.msg);
					}
					hideLoadingNotification();
				},
				error: function (xhr) {
					bootbox.alert('Terjadi error saat melakukan pencarian. Anda dapat ulangi pencarian.');
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
		}

	function initTblPengajuanLembur(dataSet) {
			tblPengajuanLembur = $('#tblPengajuanLembur').DataTable({
	            scrollY: "270px",
	            scrollX: true,
							searching: true,
	            paging: true,
	            dom: '<"toolbarPilihPengajuan">ftp',
	            data: dataSet,
	            createdRow : function( row, data, dataIndex){
	                if(data.STATUS_VERIF == '1'){
	                    $(row).addClass('table-success');
	                }
	                else if(data.IS_BATAL_PENGAJUAN == '1'){
	                    $(row).addClass('table-primary');
	                }
	                else{

	                }
	            },
	            columns: [
					{"data": "TGL"},
					{"data": "NO"},
					{"data": "KEPERLUAN"},
					{"data": "NAMA_UNIT"},
					{"data": "BULAN_PENGAJUAN"},
					{
						data: null,
	                    render: function (data, type, full, meta) {
	                    	var STATUS_VERIF ='';
	                    	if(data.IS_BATAL_PENGAJUAN == '1'){
	                    		STATUS_VERIF = '<span class="label label-danger">Pengajuan Dibatalkan</span>'
	                    	}
	                    	else if(data.STATUS_VERIF == '1'){
	                    		STATUS_VERIF = '<span class="label label-success">Ya</span>';
	                    	}
	                    	else{
	                    		STATUS_VERIF = '<span class="label label-default">Belum Verif</span';
	                    	}
	                        return STATUS_VERIF;
	                    }
	                }
	            ],
		        rowCallback: function (row, data, index) {
	            },
	            initComplete: function (settings, json) {
	              	hideLoadingNotification();
	            },
	            drawCallback: function () {
	                hideLoadingNotification();
	            }
	        });

	        $("div.toolbarPilihPengajuan").html(
	        	'<small><span class="text-danger">(* Klik 2x untuk memilih pengajuan.</span></small>'
			);
	}

	function initTblListLembur(dataSet) {
			tblListLembur = $('#tblListLembur').DataTable({
	            scrollY: "270px",
	            scrollX: true,
							searching: true,
	            paging: false,
	            dom: '<"toolbarListLembur">ft',
	            data: dataSet,
	            autoWidth: false,
	            createdRow : function( row, data, dataIndex){
	                if(data.STATUS_VERIF == '1'){
	                    $(row).addClass('table-success');
	                }
	                else if(data.IS_BATAL_PENGAJUAN == '1' || data.IS_BATAL_LEMBUR == '1'){
	                    $(row).addClass('table-primary');
	                }
	                else if(data.KETERANGAN_GAGAL != '' && data.KETERANGAN_GAGAL != 'Presensi Lembur tidak ditemukan'){
	                		$(row).addClass('table-warning');
	                }
	                else{

	                }
	            },
	            columns: [
	            	{
	                    data: null,
	                    render: function (data, type, full, meta) {
	                    	var disabled ='';
	                    	if(data.IS_BATAL_PENGAJUAN == '1' || data.IS_BATAL_LEMBUR == '1' || data.STATUS_VERIF == '1'){
	                    		disabled = 'disabled';
	                    	}
	                        return '<input type="checkbox" class="chkBoxListLembur" data-id="'+data.ID+'" '+disabled+'>';
	                    },
	                    width:10,
	                    orderable: false
	                },
	                {
	                    data: null,
	                    render: function (data, type, full, meta) {
	                        return data.NAMA+' ('+data.NIP+' - '+data.STATUS_PEGAWAI+')';
	                    },
	                    orderable: false,
	                    width:30,
	                },
	                {
	                    data: null,
	                    render: function (data, type, full, meta) {
	                        return 'Tgl Lembur : <i>'+data.TGL_LEMBUR+'</i><br />'+
	                        'Jml Diajukan : <i>'+data.JAM_DIAJUKAN+'</i>';
	                    },
	                    className: "nowrap",
	                    orderable: false,
	                },
	                {"data": "JAM_PRESENSI"},
	                {"data": "JML_JAM_DISETUJUI_TEXT"},
	                {
 										data: null,
                    className: "nowrap",
                    render: function (data, type, full, meta) {
             //        		if(data.IS_BATAL_PENGAJUAN == '1' || data.IS_BATAL_LEMBUR == '1' || data.STATUS_VERIF == '1'){
													// return '<input type="hidden" name="idLembur[]" value="'+data.ID+'"/>'+'<input type="text" class="input_text_pendek" name="jamVerifJam[]" value="'+data.JUMLAH_JAM_VERIF_JAM+'" disabled/> JAM <input type="text" class="input_text_pendek" name="jamVerifMenit[]" value="'+data.JUMLAH_JAM_VERIF_MENIT+'" disabled/> MENIT';
             //        		}else{
             //        			return '<input type="hidden" name="idLembur[]" value="'+data.ID+'"/>'+'<input type="text" class="input_text_pendek" name="jamVerifJam[]" value="'+data.JUMLAH_JAM_VERIF_JAM+'"/> JAM <input type="text" class="input_text_pendek" name="jamVerifMenit[]" value="'+data.JUMLAH_JAM_VERIF_MENIT+'"/> MENIT';
             //        		}
             //        		
             				if(data.IS_BATAL_PENGAJUAN == '1' || data.IS_BATAL_LEMBUR == '1' || data.STATUS_VERIF == '1'){
													return '<input type="hidden" name="idLembur[]" value="'+data.ID+'"/>'+'<input type="text" class="input_text_pendek" name="jamVerifJam[]" value="'+data.JUMLAH_JAM_VERIF_JAM+'" disabled/> JAM <input type="hidden" class="input_text_pendek" name="jamVerifMenit[]" value="'+data.JUMLAH_JAM_VERIF_MENIT+'" disabled/>';
                    		}else{
                    			return '<input type="hidden" name="idLembur[]" value="'+data.ID+'"/>'+'<input type="text" class="input_text_pendek" name="jamVerifJam[]" value="'+data.JUMLAH_JAM_VERIF_JAM+'"/> JAM <input type="hidden" class="input_text_pendek" name="jamVerifMenit[]" value="'+data.JUMLAH_JAM_VERIF_MENIT+'"/>';
                    		}
                    },
                    orderable: false
	                },
	                {
 										data: null,
                    className: "nowrap",
                    render: function (data, type, full, meta) {
                    	if(data.IS_BATAL_PENGAJUAN == '1' || data.IS_BATAL_LEMBUR == '1' || data.STATUS_VERIF == '1'){
                        return '<input type="text" class="input_text_panjang" name="nominalVerif[]" value="'+data.NOMINAL_VERIF+'" disabled/>';
                      }
                      else{
                      	return '<input type="text" class="input_text_panjang" name="nominalVerif[]" value="'+data.NOMINAL_VERIF+'"/>';
                      }
                    },
                    orderable: false
	                },
									{
                    data: null,
                    render: function (data, type, full, meta) {
                    	if(data.IS_BATAL_PENGAJUAN == '1' || data.IS_BATAL_LEMBUR == '1' || data.STATUS_VERIF == '1'){
                        return '<textarea name="keteranganVerif[]" disabled>'+data.KETERANGAN_VERIF+'</textarea>';
                      }
                      else{
                        return '<textarea name="keteranganVerif[]">'+data.KETERANGAN_VERIF+'</textarea>';
                      }
                    },
                    orderable: false
                	},
	                {
	                	"data" : "KETERANGAN_GAGAL"
	                },
	                {
 										data: null,
                    className: "nowrap",
                    render: function (data, type, full, meta) {
                    	var disabled = 'disabled';
                    	var btnReturn = '';
                    	if(data.IS_BATAL_PENGAJUAN != '1' && data.IS_BATAL_LEMBUR != '1' && data.STATUS_VERIF == '1'){
                    		disabled = '';
                    	}
                    	if(data.STATUS_VERIF_KEUANGAN != '1'){
												btnReturn = '<button type="button" class="btn btn-xs btn-primary verifKeuangan" data-row="'+meta.row+'" data-id="'+data.ID+'" '+disabled+'>Disetujui</button>';
                    	}
                    	else{
                    		btnReturn = '<button type="button" class="btn btn-xs btn-danger batalVerifKeuangan" data-row="'+meta.row+'" data-id="'+data.ID+'" '+disabled+'>Batal Disetujui</button>';
                    	}
                    	return btnReturn;
                    },
                    orderable: false
	                },
	                {
	                	"data" : "KETERANGAN_VERIF_KEUANGAN"
	                },
	                {
											data: null,
	                    render: function (data, type, full, meta) {
	                    	var STATUS_VERIF ='';
	                    	if(data.IS_BATAL_PENGAJUAN == '1'){
	                    		STATUS_VERIF = '<span class="label label-danger">Pengajuan Dibatalkan</span>'
	                    	}
												else if(data.IS_BATAL_LEMBUR == '1'){
													STATUS_VERIF = '<span class="label label-warning">Lembur Dibatalkan</span>'
												}
												else if(data.STATUS_VERIF_KEUANGAN == '1'){
	                    		STATUS_VERIF = '<span class="label label-success">Sudah Verif Keuangan</span>';
	                    	}
	                    	else if(data.STATUS_VERIF == '1'){
	                    		STATUS_VERIF = '<span class="label label-success">Sudah Verif SDM</span>';
	                    	}
	                    	else{
	                    		STATUS_VERIF = '<span class="label label-default">Belum Verif</span';
	                    	}
	                        return STATUS_VERIF;
	                    }
	                },
	                {
 										data: null,
                    className: "nowrap",
                    render: function (data, type, full, meta) {
                    	var disabled = 'disabled';
                    	var btnReturn = '';
                    	if(data.STATUS_VERIF == '1'){
                    		disabled = '';
                    	}
                    	btnReturn = '<button type="button" class="btn btn-xs btn-primary batalVerifSDM" data-row="'+meta.row+'" data-id="'+data.ID+'" '+disabled+'>Batal Verif SDM</button>';
                    	return btnReturn;
                    },
                    orderable: false
	                }
	            ],
		        rowCallback: function (row, data, index) {
	            },
	            initComplete: function (settings, json) {
	            	attachOnClickTblListLembur();
	              	hideLoadingNotification();
	            },
	            drawCallback: function () {
	                hideLoadingNotification();
	            }
	        });
	}

	function initTblListVerif(dataSet) {
			tblListVerif = $('#tblListVerif').DataTable({
	            scrollY: "270px",
	            scrollX: true,
				searching: true,
	            paging: true,
	            dom: '<"toolbarTblListVerif">ftp',
	            data: dataSet,
	            createdRow : function( row, data, dataIndex){
	                if(data.KETERANGAN_GAGAL != ''){
	                    $(row).addClass('danger');
	                }
	                else{

	                }
	            },
	            columns: [
								{
                    data: null,
                    render: function (data, type, full, meta) {
                        return data.NAMA+' ('+data.NIP+')';
                    },
                    orderable: false
                },
	              {"data": "TGL_LEMBUR"},
	              {"data": "JAM_DIAJUKAN"},
	              {"data": "JAM_PRESENSI"},
	              {"data": "JUMLAH_JAM_PRESENSI"},
	              {
                    data: null,
                    render: function (data, type, full, meta) {
                        return data.JUMLAH_JAM_LEMBUR_JAM+' JAM '+data.JUMLAH_JAM_LEMBUR_MENIT+' MENIT';
                    },
                    orderable: false
                },
	              {"data": "NOMINAL_LEMBUR"},
	              {
                    data: null,
                    className: "nowrap",
                    render: function (data, type, full, meta) {
                        return '<input type="hidden" name="idLembur[]" value="'+data.ID+'"/>'+'<input type="text" class="input_text_pendek" name="jamVerifJam[]" value="'+data.JUMLAH_JAM_VERIF_JAM+'"/> JAM <input type="text" class="input_text_pendek" name="jamVerifMenit[]" value="'+data.JUMLAH_JAM_VERIF_MENIT+'"/> MENIT';
                    },
                    orderable: false
                },
                {"data": "NOMINAL_VERIF"},
                {
                    data: null,
                    render: function (data, type, full, meta) {
                        return '<textarea name="keteranganVerif[]">'+data.KETERANGAN_VERIF+'</textarea>';
                    },
                    orderable: false
                },
                {"data": "KETERANGAN_GAGAL"}
	            ],
		        	rowCallback: function (row, data, index) {
	            },
	            initComplete: function (settings, json) {
	            },
	            drawCallback: function () {
	            }
	        });
	}

	function attachOnClickTblListLembur() {
		$('#tblListLembur tbody').on('click', 'tr td', function (e) {
		 	var isDisabled = $(this).parent().find("td:eq(0) > input[type='checkbox']").is(':disabled');
		 	var data = tblListLembur.row( $(this).parents('tr') ).data();

		 	if(!isDisabled && data != undefined){
	 			var element = e.target.type;
	 			if(element != 'checkbox' && element != 'text' && element != 'textarea'){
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

 		$(document).on('change', 'table#tblListLembur input[type="checkbox"]', function(e) {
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

	function countSetNominalVerif(element) {
  	var $this = element;
  	var input_name = $this.attr('name');
  	
  	var this_val = $this.val();
  	var sibling_val = $this.siblings().val();
  	this_val = isNaN(this_val) ? 0 : this_val;
  	sibling_val = isNaN(sibling_val) ? 0 : sibling_val;

  	var nextTdVal = $this.parents('td').next('td').find('input');

  	var tr = $this.parents('tr');
		var data = tblListLembur.row(tr).data();

		var JUMLAH_JAM_VERIF_JAM = '' ;
		var JUMLAH_JAM_VERIF_MENIT = '' ;
		if(input_name == 'jamVerifJam[]'){
			JUMLAH_JAM_VERIF_JAM = this_val ;
			JUMLAH_JAM_VERIF_MENIT = sibling_val ;
		}
		else{
			JUMLAH_JAM_VERIF_JAM = sibling_val ;
			JUMLAH_JAM_VERIF_MENIT = this_val ;
		}
		var nominal_verif = '';

		var JUMLAH_JAM_PENGALI_VERIF = 0;

		if(data.PENGALI_LEMBUR_PERJAM == 0){
			JUMLAH_JAM_PENGALI_VERIF = parseFloat(JUMLAH_JAM_VERIF_JAM);
		}
		else{
			JUMLAH_JAM_PENGALI_VERIF = ( parseFloat(JUMLAH_JAM_VERIF_JAM) ) * parseFloat(data.PENGALI_LEMBUR_PERJAM);			
		}
		// if(data.ATURAN_PEMBULATAN_JAM == '1'){ //kebawah
		// 	JUMLAH_JAM_PENGALI_VERIF = ( parseFloat(JUMLAH_JAM_VERIF_JAM) ) * parseFloat(data.PENGALI_LEMBUR_PERJAM);
		// }
		// else{
		// 	JUMLAH_JAM_PENGALI_VERIF = ( parseFloat(JUMLAH_JAM_VERIF_JAM) ) * parseFloat(data.PENGALI_LEMBUR_PERJAM);
		// }

		// var JUMLAH_JAM_PENGALI_VERIF = ( parseFloat(JUMLAH_JAM_VERIF_JAM) + parseFloat( (Math.round((JUMLAH_JAM_VERIF_MENIT/60),2)) ) ) * data.PENGALI_LEMBUR_PERJAM;

		if(data.IS_DENGAN_MAKAN == '1'){
			nominal_verif = (parseFloat(JUMLAH_JAM_PENGALI_VERIF) * parseFloat(data.NOMINAL_LEMBUR_PER_JAM))+parseFloat(data.NOMINAL_UANG_MAKAN);
		}
		else{
			nominal_verif = parseFloat(JUMLAH_JAM_PENGALI_VERIF) * parseFloat(data.NOMINAL_LEMBUR_PER_JAM);
		}

		nextTdVal.val(nominal_verif);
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

		// $('.datetimepickerHM').datetimepicker({
		// 	format: 'HH:MM',
		// 	language: 'en-EN',
		// 	//keepOpen: false,
		// 	pickTime: true,
		// 	pickDate: false,
		// 	//endDate: new Date()
		// });

		$('.inputmaskDMY').inputmask({mask: 'd-m-y'});
		$('.inputmaskMY').inputmask({mask: 'm-y'});
		//$('.inputmaskHM').inputmask({mask: '23:'});
		//$('.inputmaskHM').inputmask({"alias":"Regex","regex":"^([0-9]|0[0-9]|1[0-9]|2[0-3]):[0-5][0-9]$"});
		$('.inputmaskHM').inputmask("hh:mm", {
	        placeholder: "__:__", 
	        insertMode: false, 
	        showMaskOnHover: true,
	        hourFormat: "24"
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