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

	#tableDataKunjungan tbody tr.selected {
		background-color: #BBDEFB;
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
	#panel-list-wfh{
		height: 660px;
	}
	#panel-tambah{
		height: 660px;
	}

	.table-fixed {
		 width: 100%;
		 background-color: #f3f3f3;
	}
	.table-fixed tbody {
		 height: 150px;
		 overflow-y: auto;
		 width: 100%;
	}
	 .table-fixed thead, .table-fixed tbody, .table-fixed tr, .table-fixed td, .table-fixed th {
		 display: block;
	}
	 .table-fixed tbody td {
		 float: left;
		 border-collapse: collapse;
	}
	 .table-fixed thead tr th {
		 float: left;
		 background-color: #f39c12;
		 border-color: #e67e22;
	}
	table.tblListPegawai thead tr th{
		background-color: #f39c12;
		border-color: #e67e22;
		width: 100%;
	}
	table.tblListWFH thead tr th{
		background-color: #f39c12;
		border-color: #e67e22;
		width: 100%;
	}

	input[type="checkbox"] {
	    margin: 0px 0 0;
	}

	table.dataTable thead .sorting, 
	table.dataTable thead .sorting_asc, 
	table.dataTable thead .sorting_desc {
	    background : none;
	}

	#frmFilter tr {
		height: 25px;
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

<div id="mdlEditJadwalWFH" class="modal hide fade" >
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" style="font-weight: bold;">Ubah Jadwal WFH</h5>
      </div>
      <div class="modal-body">
        <form class="form-horizontal">
        		<input type="hidden" class="form-control" id="idEdit" name="idEdit">
				<input type="hidden" class="form-control" id="kodePegawaiEdit" name="kodePegawaiEdit">
        		<input type="hidden" class="form-control" id="idHapus" name="idHapus">
        		<input type="hidden" class="form-control" id="kodePegawaiHapus" name="idHapus">
		  <div class="form-group">
		    <label for="tglAwal" class="col-sm-2 control-label">TGL AWAL</label>
		    <div class="col-sm-10">
				<div class="input-group input-group-sm date datetimepickerDMY">
					<span class="input-group-addon" id="tglAwalAddOn">
						<span class="glyphicon glyphicon-calendar"></span>
					</span>
					<input class="form-control inputmaskDMY" type="text"
					       name="tglAwalEdit" id="tglAwalEdit" value="<?php echo date('d-m-Y'); ?>" aria-describedby="tglAwalEditAddOn"/>
				</div>
		    </div>
		  </div>
		  <div class="form-group">
		    <label for="tglAkhir" class="col-sm-2 control-label">TGL AKHIR</label>
		    <div class="col-sm-10">
				<div class="input-group input-group-sm date datetimepickerDMY">
					<span class="input-group-addon" id="tglAwalAddOn">
						<span class="glyphicon glyphicon-calendar"></span>
					</span>
					<input class="form-control inputmaskDMY" type="text"
					       name="tglAkhirEdit" id="tglAkhirEdit" value="<?php echo date('d-m-Y'); ?>" aria-describedby="tglAkhirEditAddOn"/>
				</div>
		    </div>
		  </div>
		  <div class="form-group">
		    <label for="keterangan" class="col-sm-2 control-label">KETERANGAN</label>
		    <div class="col-sm-10">
		      <textarea class="form-control" id="keteranganEdit" name="keteranganEdit"></textarea>
		    </div>
		  </div>
		</form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" id="simpanEditJadwalWFH">Simpan Perubahan</button>
        <button type="button" class="btn btn-default" id="closeMdlEditJadwalWFH">Batal</button>
      </div>
    </div>
  </div>
</div>
<div id="mdlCariDataPegawai" class="modal hide fade">
	<div class="modal-dialog modal-lg" role="dialog">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
				<h5 class="modal-title" style="font-weight: bold;">Cari Pegawai</h5>
			</div>
			<div class="modal-body">
				<form id="frmFilter">
				<div class="row-fluid well">
					<table>
						<tr>
							<td style="width: 20px;"><input type="radio" id="cbFilterKodePegawai" name="filter" value="kodePegawai"></td>
							<td style="width: 150px;"><label for="cbFilterKodePegawai">Kode Pegawai</label></td>
							<td style="width: 250px;"><input style="width: 250px;" type="text" id="filterKodePegawai" name="filterKodePegawai"></td>
						</tr>
						<tr>
							<td><input type="radio" id="cbFilterNip" name="filter" value="nip"></td>
							<td><label for="cbFilterNip"><?=strtoupper(LABEL_NIP)?></label></td>
							<td><input style="width: 250px;" type="text" id="filterNip" name="filterNip"></td>
						</tr>
						<tr>
							<td><input type="radio" id="cbFilterNama" name="filter" value="namaPegawai" checked></td>
							<td><label for="cbFilterNama">Nama</label></td>
							<td><input style="width: 250px;" type="text" id="filterNama" name="filterNama"></td>
						</tr>
						<tr>
							<td><input type="radio" id="cbFilterHandkey" name="filter" value="handkey"></td>
							<td><label for="cbFilterHandkey">Pin Handkey</label></td>
							<td><input style="width: 250px;" type="text" id="filterHandkey" name="filterHandkey">
							</td>
						</tr>
						<tr>
							<td></td>
							<td></td>
							<td style="text-align: right;"><button type="button" id="btnCariPegawai" class="btn btn-success">Cari</button></td>
						</tr>
					</table> 
				</div>
				</form>
				<div class="row-fluid well">
					<div id="daftarCariPegawai"></div>
				</div>
			</div>
			<div class="modal-footer">
				<button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Batal</button>
			</div>
		</div>
	</div>
</div> 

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
		<div class="col-md-6">
			<div id="panel-tambah" class="panel panel-success contain-loading-box">
				<div class="panel-heading panel-heading-small">
					<strong>PANEL TAMBAH DATA</strong>
				</div>
				<div class="panel-body" style="">
					<form id="frmTambahData">
					<div class="panel-body" style="">
						<div class="col-md-5">
							<div class="form-group form-group-sm">
								<input type="hidden" class="form-control" id="hiddenKodePegawai" name="hiddenKodePegawai">
								<label for="satuanKerja">Satuan Kerja</label>
								<?php
								showDropdownSatkerByUserPrivilege('class="form-control input-select2 input-xlarge" name="satuanKerja" id="satuanKerja"><option value="0">-  pilih satuan kerja  -</option');
								?>
								<button type="button" class="btn btn-success" id="btnTampil">Tampilkan</button>
								<button type="button" class="btn btn-info" id="btnShowCariPegawai">Cari Pegawai</button>
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group form-group-sm">
								<label for="tglAwal">Tanggal Mulai</label>
								<div class="input-group input-group-sm date datetimepickerDMY">
									<span class="input-group-addon" id="tglAwalAddOn">
										<span class="glyphicon glyphicon-calendar"></span>
									</span>
									<input class="form-control inputmaskDMY" type="text" name="tglAwal" id="tglAwal" value="<?php echo date('d-m-Y'); ?>" aria-describedby="tglAwalAddOn"/>
								</div>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group form-group-sm">
								<label for="keterangan">Keterangan</label>
								<input type="text" class="form-control" id="keterangan" name="keterangan">
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group form-group-sm">
								<label for="tglAkhir">Tanggal Selesai</label>
								<div class="input-group input-group-sm date datetimepickerDMY">
									<span class="input-group-addon" id="tglAkhirAddOn">
										<span class="glyphicon glyphicon-calendar"></span>
									</span>
									<input class="form-control inputmaskDMY" type="text" name="tglAkhir" id="tglAkhir" value="<?php echo date('d-m-Y'); ?>" aria-describedby="tglAkhirAddOn"/>
								</div>
							</div>
						</div>
					</div>

					</form>
					<div class="col-md-12">
						<table id="tblListPegawai" class="table table-striped tblListPegawai">
							<thead>
								<tr>
									<!-- <th class="col-xs-3"><input type="checkbox" name="headerChk" id="headerChk"></th>
									<th class="col-xs-3">NIP</th>
									<th class="col-xs-6">NAMA</th> -->
									<th><center><input type="checkbox" name="headerChk" id="headerChk"></center></th>
									<th><center>ALLOW WFH</center></th>
									<th><center><?=strtoupper(LABEL_NIP)?></center></th>
									<th><center>NAMA</center></th>
									<th><center>SATUAN KERJA</center></th>
									<th><center>KETERANGAN</center></th>
								</tr>
							</thead>
							<tbody id="tblBdListPegawai">
							</tbody>
						</table>
					</div>
					<div class="col-md-12" style="margin-top: 10px;">
						<button type="button" class="btn btn-success" id="btnSimpan"><span class="glyphicon glyphicon-arrow-right"></span> Tambahkan ke list WFH</button>
						<button type="button" class="btn btn-danger" id="btnReset"><span class="glyphicon glyphicon-refresh"></span> Reset Form dan Tabel</button>
					</div>
				</div>
			</div>	
		</div>
		<div class="col-md-6">
			<div id="panel-list-wfh" class="panel panel-success contain-loading-box">
				<div class="panel-heading panel-heading-small">
					<strong>PANEL LIST DATA WFH</strong>
				</div>
				<div class="panel-body" style="">
					<form id="frmListData">
					<div class="panel-body" style="">
						<div class="col-md-5">
							<div class="form-group form-group-sm">
								<label for="listSatuanKerja">Satuan Kerja</label>
								<?php
								showDropdownSatkerByUserPrivilege('class="form-control input-select2 input-xlarge" name="listSatuanKerja" id="listSatuanKerja"><option value="0">-  pilih satuan kerja  -</option');
								?>
								<button type="button" class="btn btn-success" id="btnTampilList">Tampilkan</button>
								<input type="checkbox" name="aktifSaja" id="aktifSaja" style="margin-left: 25px" checked>
								<label for="aktifSaja" class="checkbox" style="display:inline">Aktif Saja</label>
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group form-group-sm">
								<label for="filterTglAwal">Tanggal Mulai</label>
								<div class="input-group input-group-sm date datetimepickerDMY">
									<span class="input-group-addon" id="filterTglAwalAddOn">
										<span class="glyphicon glyphicon-calendar"></span>
									</span>
									<input class="form-control inputmaskDMY" type="text" name="filterTglAwal" id="filterTglAwal" value="<?php echo date('d-m-Y', strtotime('-14 days')); ?>" aria-describedby="filterTglAwalAddOn"/>
								</div>
							</div>
						</div>
					</div>
					</form>


					<div class="col-md-12">
						<table id="tblListWFH" class="table table-striped tblListWFH">
							<thead>
								<tr>
									<th><center>AKSI</center></th>
									<th><center><?=strtoupper(LABEL_NIP)?></center></th>
									<th><center>NAMA</center></th>
									<th><center>SATUAN KERJA</center></th>
									<th><center>TGL AWAL</center></th>
									<th><center>TGL AKHIR</center></th>
									<th><center>KET</center></th>
								</tr>
							</thead>
							<tbody id="tblBdListWFH">
							</tbody>
						</table>
					</div>
				</div>
			</div>	
		</div>
	</div>
</div>



<script type="text/javascript">
	var today = "<?php echo date('d-m-Y'); ?>";
	var listChkTblPegawai = [];
	var tblListPegawai;
	var tblListWFH;

	var hotDaftarCariPegawaiPos = []
    var hotDaftarCariPegawai = $('#daftarCariPegawai');
    var hotDaftarCariPegawaiInstance;

	$(document).ready(function() {
		init_hot_cariPegawai();

		$('#satuanKerja').select2();
        $('#satuanKerja').on('change', function (e) {
        	$('#hiddenKodePegawai').val('');
        });

		$('#listSatuanKerja').select2();

		$('#btnShowCariPegawai').on('click', function() {
			$('#mdlCariDataPegawai').modal('show');
		});

		$('#btnCariPegawai').on('click', function() {
	        $.ajax({
	            url: "<?php echo site_url('sdm/trans_jadwal_wfh/listPegawaiFilter') ?>",
	            type: "post",
	            dataType: 'json',
                data: $('#frmFilter').serializeObject(),
	            beforeSend: function() {
	                showLoadingNotification();
	            }
	        })
	        .done(function(response) {
	            if (response.status == true) {
	                hotDaftarCariPegawaiInstance.loadData(response.data);
	            };
	            if (response.msg != '') {
	                toastr.warning(response.msg);
	            }
	            hideLoadingNotification();
	        });
		});

		$('#btnTampil').on('click', function() {
        	$('#hiddenKodePegawai').val('');
            tblListPegawai.search('').draw();
            tblListPegawai.ajax.reload(function (response) {
            });
            // tblListPegawai.columns.adjust();
		});

		$('#btnTampilList').on('click', function() {
            tblListWFH.search('').draw();
            tblListWFH.ajax.reload(function (response) {
            });
            // tblListWFH.columns.adjust();
		});

		tblListPegawai = $('#tblListPegawai').DataTable({
			scrollY: "320px",
			scrollX: true,
			paging: false,
			dom: 'ft',
            ajax: {
                url: '<?php echo site_url('sdm/trans_jadwal_wfh/listPegawai'); ?>',
                type: 'post',
                dataType: 'json',
                data: function (data, settings) {
                    var parameter = $('#frmTambahData').serializeObject();
                    var result = $.extend({}, parameter, data);
                    return result;
                },
                beforeSend: function() {
                    showLoadingNotification();
                }
            },
            columns: [
                {
                    data: null,
                    render: function (data, type, full, meta) {
                    	var disabled ='';
                    	if(data.ALLOW_WFH != '1'){
                    		// disabled = 'disabled';
                    	}
                        return '<input type="checkbox" class="chkBoxListPegawai" data-id="'+data.KODE_PEGAWAI+'" '+disabled+'>';
                    },
                    width:10,
                    orderable: false
                },
                {
                    data: null,
                    render: function (data, type, full, meta) {
                    	var ikon_hiu ='';
                    	if(data.ALLOW_WFH != '1'){
                    		ikon_hiu = '<p class="text-danger"><span class="glyphicon glyphicon-remove-circle"></span></p>';
                    	}
                    	else{
                    		ikon_hiu = '<p class="text-success"><span class="glyphicon glyphicon-ok-circle"></span></p>';
                    	}
                        return ikon_hiu;
                    },
                    width:5
                },
                {"data": "NIP", width:90},
                {"data": "NAMA", width:175},
                {"data": "UNIT", width:185},
                {"data": "KETERANGAN",width:100}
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

		tblListWFH = $('#tblListWFH').DataTable({
            scrollY: "355px",
            scrollX: true,
            // scrollCollapse: true,
			searching: true,
            paging: true,
            dom: '<"top"f>tp',
            ajax: {
                url: '<?php echo site_url('sdm/trans_jadwal_wfh/listWFH'); ?>',
                type: 'post',
                data: function (data, settings) {
                    var parameter = $('#frmListData').serializeObject();
                    var result = $.extend({}, parameter, data);
                    return result;
                },
                beforeSend: function() {
                    showLoadingNotification();
                }
            },
            columns: [
            	{
                	data: null,
                    render: function (data, type, full, meta) {
                        return '<button type="button" class="btn btn-warning btn-sm btnEdit" data-row="'+meta.row+'" data-id="'+data.KODE_PEGAWAI+'">Edit</button>'+
                        	'<button type="button" class="btn btn-danger btn-sm btnDelete" data-row="'+meta.row+'" data-id="'+data.KODE_PEGAWAI+'">Hapus</button>';
                    },
                    width: 20,
                    orderable: false
                },
                {"data": "NIP", width:90},
                {"data": "NAMA", width: 175},
                {"data": "UNIT", width: 185},
                {"data": "TGL_AWAL", width: 50},
                {"data": "TGL_AKHIR", width: 50},
                {"data": "KETERANGAN", width: 100}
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

		$('.datetimepickerDMY').datetimepicker({
			format: 'DD-MM-YYYY',
			language: 'en-EN',
			keepOpen: false,
			pickTime: false,
			endDate: new Date()
		});

		$('.inputmaskDMY').inputmask({mask: 'd-m-y'});

		// $('#headerChk').change(function () {
		$(document).on('change', '#headerChk', function(e) {
			listChkTblPegawai = [];
			if($(this).is(':checked')){
				$("#tblListPegawai tr").each(function(index) {
					var isDisabled = $(this).find("td:eq(0) > input[type='checkbox']").is(':disabled');
					if(!isDisabled){
						let idChkBox = $(this).find("td:eq(0) > input[type='checkbox']").data('id');
						listChkTblPegawai.push(idChkBox);
						$(this).find("td:eq(0) > input[type='checkbox']").prop("checked", true);
					}
				}); 
			}else{
				$("#tblListPegawai tr").each(function(index) {
					$(this).find("td:eq(0) > input[type='checkbox']").prop("checked", false);
				});
			}
 		});

		attachOnClickTblListPegawai();

 		$('#btnReset').on('click', function() {
 			listChkTblPegawai = [];
 			resetForm();
 		});

 		$('#tblListWFH tbody').on( 'click', '.btnEdit', function () {
	        var data = tblListWFH.row( $(this).parents('tr') ).data();
	        $('#idEdit').val(data.ID);
	        $('#kodePegawaiEdit').val(data.KODE_PEGAWAI);
			$('#tglAwalEdit').val(data.TGL_AWAL);
			$('#tglAkhirEdit').val(data.TGL_AKHIR);
			$('#keteranganEdit').val(data.KETERANGAN);
	        $('#mdlEditJadwalWFH').modal('show');
	   	});

 		$('#tblListWFH tbody').on( 'click', '.btnDelete', function () {
	        var data = tblListWFH.row( $(this).parents('tr') ).data();
	        $('#idHapus').val(data.ID);
	        $('#kodePegawaiHapus').val(data.KODE_PEGAWAI);
            var konfirm = confirm('Apakah Anda yakin akan menghapus data ini?');
            if(konfirm) {
		   		$.ajax({
					url: '<?php echo site_url('sdm/trans_jadwal_wfh/simpanEditHapus') ?>',
					type: 'post',
					dataType: 'json',
					data: { 
						idHapus : $('#idHapus').val(),
						kodePegawaiHapus : $('#kodePegawaiHapus').val()
					},
					beforeSend: function (xhr) {
						showLoadingNotification('Sedang memproses data..');
					},
					success: function (response) {
						if(response.status){
							tblListWFH.clear().draw();
							tblListWFH.ajax.reload();
							toastr.success(response.msg);
						} else {
							toastr.warning(response.msg);
						}
						hideLoadingNotification();
					},
					error: function (xhr) {
						toastr.warning('Terjadi kesalahan saat update data pegawai.');
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
            }
	   	});

	   	$('#simpanEditJadwalWFH').on('click', function() {
	   		$.ajax({
				url: '<?php echo site_url('sdm/trans_jadwal_wfh/simpanEditListWFH') ?>',
				type: 'post',
				dataType: 'json',
				data: { 
					idEdit : $('#idEdit').val(),
					tglAwal : $('#tglAwalEdit').val(),
					tglAkhir : $('#tglAkhirEdit').val(),
					keterangan : $('#keteranganEdit').val(),
					kodePegawai : $('#kodePegawaiEdit').val(),
				},
				beforeSend: function (xhr) {
					showLoadingNotification('Sedang mengambil data..');
				},
				success: function (response) {
					if(response.status){
						tblListWFH.clear().draw();
						tblListWFH.ajax.reload();
						$('#mdlEditJadwalWFH').modal('hide');
					}
					hideLoadingNotification();
					bootbox.alert(response.msg);
				},
				error: function (xhr) {
					bootbox.alert('Terjadi kesalahan saat update data pegawai.');
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
 		});

 		$('#closeMdlEditJadwalWFH').on('click', function() {
 			$('#mdlEditJadwalWFH').modal('hide');
 		});

 		$('#btnSimpan').on('click', function(e) {
 			if(listChkTblPegawai.length != 0){
 				$.ajax({
					url: '<?php echo site_url('sdm/trans_jadwal_wfh/simpanListWFH') ?>',
					type: 'post',
					dataType: 'json',
					data: { 
						listPegawai : listChkTblPegawai,
						tglAwal : $('#tglAwal').val(),
						tglAkhir : $('#tglAkhir').val(),
						keterangan : $('#keterangan').val(),
					},
					beforeSend: function (xhr) {
						showLoadingNotification('Sedang mengambil data..');
					},
					success: function (response) {
						if(response.status){
							listChkTblPegawai = [];
							tblListPegawai.clear().draw();
							if(jQuery.isEmptyObject(response.listGagal)){
								console.log('A');
								tblListPegawai.ajax.reload();
								tblListWFH.clear().draw();
								tblListWFH.ajax.reload();
								//tblListPegawai.columns.adjust().draw();
							}else{
								console.log('B');
								tblListPegawai.rows.add(response.listGagal).draw();
								tblListPegawai.columns.adjust().draw();
								tblListPegawai.search('').draw();
								tblListWFH.clear().draw();
								tblListWFH.ajax.reload();
							}
						}
						hideLoadingNotification();
						bootbox.alert(response.msg);
					},
					error: function (xhr) {
						bootbox.alert('Terjadi kesalahan saat mengambil tabel data pegawai.');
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

        $(document).on('shown', '#mdlCariDataPegawai', function () {
	    	$('#filterKodePegawai').val('');
	    	$('#filterNip').val('');
	    	$('#filterNama').val('');
	    	$('#filterHandkey').val('');
	    	$('#cbFilterNama').prop('checked',true);
        	$('#filterNama').focus();
	    	hotDaftarCariPegawaiInstance.loadData([]);
        });
	});

	function attachOnClickTblListPegawai() {
		$('#tblListPegawai tbody').on('click', 'tr td', function (e) {
		 	var isDisabled = $(this).parent().find("td:eq(0) > input[type='checkbox']").is(':disabled');
		 	console.log(isDisabled);
		 	if(!isDisabled){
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
	 			console.log(listChkTblPegawai);
		 	}
 		});
 		$(document).on('change', 'input[type="checkbox"]', function(e) {
			if(!this.checked) {
				let idChkBox = $(this).data('id');
				let pos = listChkTblPegawai.indexOf(idChkBox);
				listChkTblPegawai.splice(pos, 1);
			} else {
				let idChkBox = $(this).data('id');
				listChkTblPegawai.push(idChkBox);
			}
			console.log(listChkTblPegawai);
 		});
	}

	function resetForm() {
		//loadDataPegawai();
		tblListPegawai.ajax.reload();
		$('#tglAwal').val(today);
		$('#tglAkhir').val(today);
		$('#keterangan').val('');
	}

	function loadDataPegawai() {
		$.ajax({
			url: '<?php echo site_url('sdm/trans_jadwal_wfh/tabelDataPegawai') ?>',
			type: 'post',
			dataType: 'json',
			beforeSend: function (xhr) {
				showLoadingNotification('Sedang mengambil data..');
			},
			success: function (response) {
				console.log(response);
				$('#tblListPegawai tbody').empty();
				if (response.msg != '') {
					bootbox.alert(response.msg);
				}
				$('#tblListPegawai tbody').append(response.tabel);
				if(!response.isDataPegawaiEmpty){
					attachOnClickTblListPegawai();
				}
				hideLoadingNotification();
			},
			error: function (xhr) {
				bootbox.alert('Terjadi kesalahan saat mengambil tabel data pegawai.');
			},
			complete: function (jqXHR) {
				hideLoadingNotification();
			}
		});
	}

    function init_hot_cariPegawai() {
        hotDaftarCariPegawai.handsontable({
            data: [],
            height: 200,
            startRows: 3,
            minRows: 1,
            currentRowClassName: 'currentRow',
            scrollH: 'auto',
            scrollV: 'auto',
            rowHeaders : true,
            className: 'htCenter',
            multiSelect: false,
            fillHandle: false,
            removeRowPlugin: true,
            enterMoves: {row: 1, col: 0},
            enterBeginsEditing: false,
            rowHeaders: true,
            dataSchema: {
                kodePegawai:'',
                nip:'',
                namaPegawai:'',
                kodeUnit:'',
                namaUnit:'',
            },
            colHeaders: [
                'Kode',
                '<?=strtoupper(LABEL_NIP)?>',
                'Nama',
                'Satker',
            ],
            columns: [
                {data: 'kodePegawai', width: 50, type: 'text', readOnly: true},
                {data: 'nip', width: 150, type: 'text', readOnly: true},
                {data: 'namaPegawai', width: 300, type: 'text', readOnly: true},
                {data: 'namaUnit', width: 300, type: 'text', readOnly: true},
            ],
            cells: function (row, col, prop) {
                var cellProperties = {};
                return cellProperties;
            },
            afterSelection: function (r, c, r2, c2) {
                hotDaftarCariPegawaiPos = hotDaftarCariPegawai.handsontable('getSelected');
            },
            afterOnCellMouseDown: function(event, coords) {
            	var currentRow = hotDaftarCariPegawaiPos[0] ? hotDaftarCariPegawaiPos[0] : 0;
            	var rowData = hotDaftarCariPegawaiInstance.getDataAtRow(currentRow);
            	$('#hiddenKodePegawai').val(rowData.kodePegawai);
	            tblListPegawai.search('').draw();
				tblListPegawai.ajax.reload(function (response) {
	            });
	            $('#mdlCariDataPegawai').modal('hide');
            	// tblListPegawai.columns.adjust();
            	// toastr.warning(rowData.kodePegawai);
            },
        });
        hotDaftarCariPegawaiInstance = hotDaftarCariPegawai.handsontable('getInstance');
    }

	/***********************************************************************
	 * GLOBAL FUNCTIONS
	 ***********************************************************************/
	function showLoadingNotification(msg) {
		if (msg == '' || msg == undefined) {
			msg = 'Loading...';
		}

		$('#loading-notif').text(msg);
		$('#loading').modal('show');
	}

	function hideLoadingNotification() {
		$('#loading').modal('hide');
	}
</script>