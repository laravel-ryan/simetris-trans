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
</style>

<!-- BEGIN LOADING MODAL -->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading-notif" class="label label-important">Menyimpan</span>
	</div>
</div>
<!-- END OF LOADING MODAL -->

<!-- BEGIN VERIF MODAL -->
<div class="modal" id="mdlVerif">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Verif / Tolak Pengajuan Lembur</h5>
      </div>
      <div class="modal-body">
        <form class="form-horizontal">
					<div class="form-group">
					<label for="alasan_verif" class="col-sm-2 control-label">Alasan Verif / Tolak</label>
					<div class="col-sm-10">
						<input type="hidden" name="id_pengajuan_lembur" id="id_pengajuan_lembur">
					  <textarea class="form-control" id="alasan_verif_pengajuan_lembur" name="alasan_verif_pengajuan_lembur"></textarea>
					</div>
					</div>
				</form>
      </div>
      <div class="modal-footer">
		<button type="button" class="btn btn-danger" id="btnSimpanTolakPengajuan">Tolak Pengajuan</button>
        <button type="button" class="btn btn-success" id="btnSimpanVerifPengajuan">Verif Pengajuan</button>
        <button type="button" class="btn btn-default" id="closeMdlVerif">Cancel</button>
      </div>
    </div>
  </div>
</div>
<!-- END OF VERIF MODAL -->

<!-- BEGIN LIST PESERTA MODAL -->
<div class="modal" id="mdlListPeserta">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title">LIST PESERTA LEMBUR</h2>
        <h5><span id="subtitle"></span></h5>
      </div>
      <div class="modal-body">
      		<table id="tblListPeserta" class="table table-bordered" style="width: 100%;">
						<thead>
						<tr>
							<th>NAMA</th>
							<th>NIP</th>
							<th>KEGIATAN</th>
						</tr>
						</thead>
						<tbody id="bdListPeserta">

						</tbody>
					</table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" id="closeMdlListPeserta">Tutup</button>
      </div>
    </div>
  </div>
</div>
<!-- END OF LIST PESERTA MODAL -->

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

				<div class="col-md-4">
					<div class="input-group">
						<span class="input-group-addon">Status Verif</span>
						<select id="status_verif_filter" name="status_verif_filter" class="form-control">
							<option value="">...</option>
							<option value="1">Verif</option>
							<option value="0">Belum Verif</option>
						</select>
					</div>
				</div>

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
			<div id="panel-list-lembur" class="panel panel-success contain-loading-box">
				<div class="panel-heading panel-heading-small">
					<strong>LIST PENGAJUAN LEMBUR PEGAWAI</strong>
				</div>
				<div class="panel-body">
					<table id="tblPengajuanLembur" class="table table-bordered" style="width: 100%;">
						<thead>
						<tr>
							<th>AKSI</th>
							<th>LIST PESERTA</th>
							<th>TGL</th>
							<th>NOMOR</th>
							<th>KEPERLUAN</th>
							<th>UNIT</th>
							<th>BULAN PENGAJUAN</th>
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
</div>
<script type="text/javascript">
	$(document).ready(function () {
		initDate();
		initTblPengajuanLembur({});
		initTblListPeserta({})
		// $('table#tblPengajuanLembur tbody tr td button.btnVerif').on('click', function(e) {
		// 	e.preventDefault();
		// 	var data = tblPengajuanLembur.row( $(this).parents('tr') ).data();
		// 	console.log(data);
		// });
		
		
		$('#tblPengajuanLembur tbody').on( 'click', 'tr td button.btnListPeserta', function (e) {
			e.preventDefault();
			var data = tblPengajuanLembur.row( $(this).parents('tr') ).data();
			$.ajax({
				url: '<?php echo site_url('sdm/verif_trans_pengajuan_lembur_pegawai/getListPeserta') ?>',
				type: 'post',
				dataType: 'json',
				data: { 
					id_pengajuan : data.ID,
				},
				beforeSend: function (xhr) {
					showLoadingNotification('Sedang proses..');
				},
				success: function (response) {
					$('#subtitle').empty();
					$('#subtitle').text(response.subtitle);
					tblListPeserta.clear().draw();
					if(response.status){
							tblListPeserta.rows.add(response.data).draw();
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
			$('#mdlListPeserta').modal('show');
		});

		$('#closeMdlListPeserta').on('click', function(e) {
			$('#mdlListPeserta').modal('hide');
		});
		
		$('#tblPengajuanLembur tbody').on( 'click', 'tr td button.btnVerif', function (e) {
			e.preventDefault();
			var data = tblPengajuanLembur.row( $(this).parents('tr') ).data();
			$('#id_pengajuan_lembur').val(data.ID);
			$('#alasan_verif_pengajuan_lembur').val('Pengajuan sudah sesuai.');
			$('#mdlVerif').modal('show');
		});

		$('#tblPengajuanLembur tbody').on( 'click', 'tr td button.btnBatalVerif', function (e) {
			e.preventDefault();
			var data = tblPengajuanLembur.row( $(this).parents('tr') ).data();
			var $formPilihPengajuan = $('#formPilihPengajuan');
			var form = $formPilihPengajuan[0];
			var dataForm = new FormData(form);
			dataForm.append('id_pengajuan', data.ID);
			bootbox.dialog({ 
			    message: "Apakah Anda yakin Batal Verif?", 
			    buttons: {
			        btn1: {
			            label : "Ya",
			            className : "btn-danger",
			            callback : function() {
							$.ajax({
								url: '<?php echo site_url('sdm/verif_trans_pengajuan_lembur_pegawai/batalVerifPengajuan') ?>',
								type: 'post',
								dataType: 'json',
								enctype: 'multipart/form-data',
								processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
								contentType: false,
								cache: false,
								data: dataForm,
								beforeSend: function (xhr) {
									showLoadingNotification('Sedang melakukan proses batal verif..');
								},
								success: function (response) {	
									if(response.status){
										tblPengajuanLembur.clear().draw();
										tblPengajuanLembur.rows.add(response.data).draw();
									}
									bootbox.alert(response.msg);
									hideLoadingNotification();
								},
								error: function (xhr) {
									bootbox.alert('Terjadi error saat melakukan verif. Anda dapat ulangi verif.');
								},
								complete: function (jqXHR) {
									hideLoadingNotification();
								}
							});
			            }
			        }, // btn1
			        btn2: {
			            label : "Tidak",
			            className : "btn-primary",
			            callback : function() {

			            }
			        }
			    } // buttons
			});

            
		});

		$('#btnSimpanTolakPengajuan').on('click', function(e) {
			var id_pengajuan = $('#id_pengajuan_lembur').val();
			var alasan_verif = $('#alasan_verif_pengajuan_lembur').val();
			var $formPilihPengajuan = $('#formPilihPengajuan');
			var form = $formPilihPengajuan[0];
			var dataForm = new FormData(form);
			dataForm.append('id_pengajuan', id_pengajuan);
			dataForm.append('alasan_verif', alasan_verif);
			$.ajax({
				url: '<?php echo site_url('sdm/verif_trans_pengajuan_lembur_pegawai/tolakPengajuan') ?>',
				type: 'post',
				dataType: 'json',
				enctype: 'multipart/form-data',
				processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
				contentType: false,
				cache: false,
				data: dataForm,
				beforeSend: function (xhr) {
					showLoadingNotification('Sedang melakukan proses verif..');
				},
				success: function (response) {	
					if(response.status){
						tblPengajuanLembur.clear().draw();
						tblPengajuanLembur.rows.add(response.data).draw();
						$('#mdlVerif').modal('hide');
					}
					bootbox.alert(response.msg);
					hideLoadingNotification();
				},
				error: function (xhr) {
					bootbox.alert('Terjadi error saat melakukan verif. Anda dapat ulangi verif.');
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
		});

		$('#btnSimpanVerifPengajuan').on('click', function(e) {
			var id_pengajuan = $('#id_pengajuan_lembur').val();
			var alasan_verif = $('#alasan_verif_pengajuan_lembur').val();
			var $formPilihPengajuan = $('#formPilihPengajuan');
			var form = $formPilihPengajuan[0];
			var dataForm = new FormData(form);
			dataForm.append('id_pengajuan', id_pengajuan);
			dataForm.append('alasan_verif', alasan_verif);
			$.ajax({
				url: '<?php echo site_url('sdm/verif_trans_pengajuan_lembur_pegawai/verifPengajuan') ?>',
				type: 'post',
				dataType: 'json',
				enctype: 'multipart/form-data',
				processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
				contentType: false,
				cache: false,
				data: dataForm,
				beforeSend: function (xhr) {
					showLoadingNotification('Sedang melakukan proses verif..');
				},
				success: function (response) {	
					if(response.status){
						tblPengajuanLembur.clear().draw();
						tblPengajuanLembur.rows.add(response.data).draw();
						$('#mdlVerif').modal('hide');
					}
					bootbox.alert(response.msg);
					hideLoadingNotification();
				},
				error: function (xhr) {
					bootbox.alert('Terjadi error saat melakukan verif. Anda dapat ulangi verif.');
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
		});
		$('#closeMdlVerif').on('click', function(e) {
			$('#mdlVerif').modal('hide');
		});

	$('#btn_filter_lembur').on('click', function(event) {
		event.preventDefault();
		var $formPilihPengajuan = $('#formPilihPengajuan');
		var form = $formPilihPengajuan[0];
		var data = new FormData(form);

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

		$('#unit_instalasi_filter').select2({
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
}); //EOL document ready

	function initTblPengajuanLembur(dataSet) {
			tblPengajuanLembur = $('#tblPengajuanLembur').DataTable({
	            scrollY: "270px",
	            scrollX: true,
							searching: true,
	            paging: true,
	            dom: '<"toolbarPilihPengajuan">ft',
	            data: dataSet,
	            columnDefs: [
		            {width: 30, targets: 0 },
		            {width: 50, targets: 2 },
		            {width: 80, targets: 3 },
		            {width: 50, targets: 6 },
		            {width: 50, targets: 7 },
		        ],
	            createdRow : function( row, data, dataIndex){
	                if(data.STATUS_VERIF == '1'){
	                    $(row).addClass('table-success');
	                }
	                else if(data.STATUS_BATAL == '1'){
	                    $(row).addClass('table-primary');
	                }
	                else{

	                }
	            },
	            columns: [
	            	{
											data: null,
	                    render: function (data, type, full, meta) {
	                    	var STATUS_VERIF ='';
	                    	if(data.STATUS_BATAL == '1'){
	                    		STATUS_VERIF = '<button class="btn btn-default btn-xs" disabled>Sudah Batal</button>';
	                    	}
	                    	else if(data.STATUS_VERIF == '1'){
	                    		STATUS_VERIF = '<button class="btn btn-danger btn-xs btnBatalVerif">Batal Verif Setuju</button>'
	                    	}
							else if(data.STATUS_VERIF == '2'){
	                    		STATUS_VERIF = '<button class="btn btn-danger btn-xs btnBatalVerif">Batal Verif Tolak</button>'
	                    	}
	                    	else{
								STATUS_VERIF = '<button class="btn btn-primary btn-xs btnVerif">Verif / Tolak</button>'
	                    	}
	                        return STATUS_VERIF;
	                    }
	                },
	                {
											data: null,
	                    render: function (data, type, full, meta) {

	                    	var STATUS_VERIF = '<button class="btn btn-warning btn-xs btnListPeserta">List Peserta</button>';
	                      return STATUS_VERIF;
	                    }
	                },
					{"data": "TGL"},
					{"data": "NO"},
					{"data": "KEPERLUAN"},
					{"data": "NAMA_UNIT"},
					{"data": "BULAN_PENGAJUAN"},
					{
						data: null,
	                    render: function (data, type, full, meta) {
	                    	var STATUS_VERIF ='';
	                    	if(data.STATUS_BATAL == '1'){
	                    		STATUS_VERIF = '<span class="label label-danger">Pengajuan Dibatalkan</span>'
	                    	}
	                    	else if(data.STATUS_VERIF == '1'){
	                    		STATUS_VERIF = '<span class="label label-success">Sudah Verif</span>';
	                    	}
							else if(data.STATUS_VERIF == '2'){
	                    		STATUS_VERIF = '<span class="label label-danger">Pengajuan Ditolak</span>';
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

	        $("div.toolbarPilihPengajuan").html(''
			);
	}

	function initTblListPeserta(dataSet) {
			tblListPeserta = $('#tblListPeserta').DataTable({
	            scrollY: "270px",
	            scrollX: true,
				searching: true,
	            paging: false,
	            dom: '<"toolbarListPeserta">ft',
	            data: dataSet,
	         //    columnDefs: [
		        //     {width: 30, targets: 0 },
		        //     {width: 50, targets: 2 },
		        //     {width: 80, targets: 3 },
		        //     {width: 50, targets: 6 },
		        //     {width: 50, targets: 7 },
		        // ],
	            createdRow : function( row, data, dataIndex){
	                // if(data.STATUS_VERIF == '1'){
	                //     $(row).addClass('table-success');
	                // }
	                // else if(data.STATUS_BATAL == '1'){
	                //     $(row).addClass('table-primary');
	                // }
	                // else{

	                // }
	            },
	            columns: [
	            	{"data": "NAMA"},
	            	{"data": "NIP"},
	            	{"data": "KEGIATAN"},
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