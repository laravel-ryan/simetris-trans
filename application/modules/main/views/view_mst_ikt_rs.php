<link href="<?php echo base_url('assets/css/bootstrap-multiselect.css') ?>" rel="stylesheet">
<style type="text/css">
	.divTitleSection{
		background-color: #4A4A4A;
	    color: #FFFFFF;
	    margin: 0px 0px 10px 0px;
	    text-align: left;
	}
	.titleSection{
		display: inline-block;
	    margin: 7px;
	    padding: 0px;
	    font-size:12px;
	}
	.panel-loading { background: transparent url('<?php echo base_url('assets/img/spinner-box.gif') ?>') center center no-repeat; }
	.panel-loading > * { opacity: 0.2; }
	.buttonSetting:focus {
	    outline: 0 !important;
	}
	#btnTambahSetMst{
		height: 19px;
	    font-size: 12px;
	    padding-top: 0px;
	    margin-top: 4px;
	    margin-right: 7px;
	    float: right;
	    outline: 0 !important;
	}
	.popover-title{
		background-color: #ef5c0e;
		/*background-color: #7CB342;*/
		color: #ffffff;
		text-align: center;
	}
	.popover-content{
		background-color: #ffffff;
		color: #000000;
	}
.table>tbody>tr.infocustom>td, .table>tbody>tr.infocustom>th, .table>tbody>tr>td.infocustom, .table>tbody>tr>th.infocustom, .table>tfoot>tr.infocustom>td, .table>tfoot>tr.infocustom>th, .table>tfoot>tr>td.infocustom, .table>tfoot>tr>th.infocustom, .table>thead>tr.infocustom>td, .table>thead>tr.infocustom>th, .table>thead>tr>td.infocustom, .table>thead>tr>th.infocustom {
    background-color: #d9edf7;
}

button.multiselect {
        height: 32px;
    }
</style>
<div style="margin-bottom: 10px;">
<div class="row full-width">
    <div class="col-xs-12 subheader">
        <h3 class="panel-title"><span class="blinker"><?php echo $title ?></span></h3>
    </div>
</div>

<div id="mdlViewFile" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #7CB342; color: #FFFFFF;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title text-center"><strong>VIEW FILE</strong></h4>
      </div>
      <div class="modal-body">
      		<form class="form-horizontal">
				<div class="col-sm-12" id="imgFileView" style="margin-bottom: 10px;">
					
				</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">TUTUP</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div id="mdlSetMst" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #7CB342; color: #FFFFFF;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Setting <strong><span class="settingMasterTitleMdl"></span></strong></h4>
      </div>
      <div class="modal-body">
		<div class="row">
			<div class="col-md-12">
				<form class="form-horizontal" id="unused_form">

				</form>
				<form class="form-horizontal" id="frm_set_mst_ikt_zxc">
				<input type="hidden" name="id_set_mst" id="id_set_mst">
				<div class="form-group">
					<label for="tahun_setting" class="control-label col-sm-2">Tahun</label>
					<div class="col-sm-4">
						<div class="input-group input-group-sm date no-border-radius datetimepickerY" style="margin: 0;">
							<input class="form-control no-border-radius inputmaskY" type="text"
															name="tahun_setting" id="tahun_setting" value="" />
							<span class="input-group-addon no-border-radius" style="padding: 6px 6px;">
								<span class="glyphicon glyphicon-calendar"></span>
							</span>
						</div>
					</div>
					<label for="jenis_triwulan" class="col-sm-2 control-label">Waktu Target</label>
					<div class="col-sm-4">
					<select class="form-control input-sm" id="jenis_triwulan" name="jenis_triwulan">
							<option value="">...</option>
					</select>
					</div>
				</div>
				<div class="form-group">
					<label for="standart" class="control-label col-sm-2">Standart</label>
					<div class="col-sm-4">
						<input type="number" name="standart" id="standart" class="form-control input-sm" />
					</div>
					<label for="target" class="control-label col-sm-2">Target</label>
					<div class="col-sm-4">
						<input type="number" name="target" id="target" class="form-control input-sm" />
					</div>
				</div>
				</form>
			</div>
		</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">BATAL</button>
        <button type="button" class="btn btn-primary" id="btnSimpanSetMst">SIMPAN</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div style="margin-bottom: 30px;">
<div class="container">
	<div class="row">
		<div class="col-sm-12 well">
			
<div class="container">
	<div class="row">
		<div class="col-sm-12">
			<div class="divTitleSection">
				<h4 class="titleSection"><strong>MASTER IKT</strong></h4>
			</div>
				    <form class="form-horizontal" id="frm_mst_ikt">
					  <div class="form-group">
					  	<label for="nama" class="col-sm-1 control-label">Nama</label>
					    <div class="col-sm-2">
					    	<input type="hidden" name="id_mst_ikt" id="id_mst_ikt">
					      <input type="text" class="form-control input-sm" id="nama" name="nama" placeholder="nama">
					    </div>
					    <label for="kategori" class="col-sm-1 control-label">Kategori</label>
					    <div class="col-sm-2">
					    	<select class="form-control input-sm" id="kategori" name="kategori">
						      	<option value="">...</option>
						      	<option value="1">IKT</option>
						      	<option value="2">PK</option>
						      	<option value="3">IKI Dir PMKP</option>
						      	<option value="4">IKI Dir POU</option>
						      	<option value="5">IKI Dir SDM</option>
						      	<option value="6">IKT KEMENKEU</option>
						      	<option value="7">IMP RS</option>
								<option value="8">IMP UNIT</option>
								<option value="9">INM</option>
								<?php
								if($user_id =='748'){
									echo '<option value="10">KPI</option>';
								}
								?>
						    </select>
					    </div>
					    <label for="parent_mst_ikt" class="col-sm-1 control-label">Parent</label>
					    <div class="col-sm-2">
					    	<select class="form-control input-sm" id="parent_mst_ikt" name="parent_mst_ikt">
						      	<option value="">...</option>
						      	<?php
						      	// foreach ($dropdownParentMstIkt as $key => $value) {
						      	// 	echo '<option value="'.$value['KODE'].'">'.$value['NAMA'].'</option>';
						      	// }
						      	?>
						    </select>
					    </div>
					    <label for="status" class="col-sm-1 control-label">Status</label>
					    <div class="col-sm-2">
					      	<label class="radio-inline">
							  <input type="radio" name="status_aktif" id="status_aktif_1" value="1"> Aktif
							</label>
							<label class="radio-inline">
							  <input type="radio" name="status_aktif" id="status_aktif_0" value="0"> Non Aktif
							</label>
					    </div>
					  </div>
					  <div class="form-group">
					    <label for="tgl_awal" class="control-label col-sm-1">Tahun Awal</label>
					    <div class="col-sm-2">
					    	<div class="input-group input-group-sm date no-border-radius datetimepickerY" style="margin: 0;">
								<input class="form-control no-border-radius inputmaskY" type="text"
															       name="tgl_awal" id="tgl_awal" value="" />
								<span class="input-group-addon no-border-radius" style="padding: 6px 6px;">
									<span class="glyphicon glyphicon-calendar"></span>
								</span>
							</div>
					  	</div>
					    <label for="tgl_akhir" class="control-label col-sm-1">Tahun Akhir</label>
					    <div class="col-sm-2">
					    	<div class="input-group input-group-sm date no-border-radius datetimepickerY" style="margin: 0;">
								<input class="form-control no-border-radius inputmaskY" type="text"
															       name="tgl_akhir" id="tgl_akhir" value=""/>
								<span class="input-group-addon no-border-radius" style="padding: 6px 6px;">
									<span class="glyphicon glyphicon-calendar"></span>
								</span>
							</div>
					  	</div>
					  	<label for="waktu_pelaporan" class="col-sm-1 control-label">Waktu Pelaporan</label>
					    <div class="col-sm-2">
					      <select class="form-control input-sm" id="waktu_pelaporan" name="waktu_pelaporan">
					      	<option value="">...</option>
					      	<option value="1">Tahunan</option>
					      	<option value="2">Semester</option>
					      	<option value="3">Triwulan</option>
					      	<option value="4">Bulanan</option>
					      </select>
					    </div>
					    <label for="periode_analisa" class="col-sm-1 control-label">Periode Analisa</label>
					    <div class="col-sm-2">
					    	<select class="form-control input-sm" id="periode_analisa" name="periode_analisa">
					    		<option value="">...</option>
						      	<option value="1">Tahunan</option>
						      	<option value="2">Semester</option>
						      	<option value="3">Triwulan</option>
						      	<option value="4">Bulanan</option>
					      	</select>
					    </div>
					  </div>
					  <div class="form-group">
					    <label for="metode_analisa" class="col-sm-1 control-label">Metode Analisa</label>
					    <div class="col-sm-2">
					      	<select class="form-control input-sm" id="metode_analisa" name="metode_analisa">
					    		<option value="">...</option>
						      	<option value="1">Akumulatif</option>
						      	<option value="2">Rerata</option>
						      	<option value="3">Input Terbesar</option>
						      	<option value="4">Input Terakhir</option>
					      	</select>
					    </div>
						<label for="metode_analisa" class="col-sm-1 control-label">Upload Kamus Indikator</label>
					    <div class="col-sm-2">
					      	<input type="file" class="form-control input-sm" name="file_kamus_indikator" id="file_kamus_indikator"/>
					    </div>
						<label for="status_ambil_data" class="col-sm-1 control-label">Status Ambil Data</label>
					    <div class="col-sm-2">
					      	<select class="form-control input-sm" id="status_ambil_data" name="status_ambil_data">
					    		<option value="">...</option>
						      	<option value="1">Query Data</option>
						      	<option value="2">Dari Standart Lain</option>
						      	<option value="3">Input Manual</option>
					      	</select>
					    </div>
						<div id="div_query_ambil_data" style="display: none;">
							<label for="query_ambil_data" class="col-sm-1 control-label">Query</label>
							<div class="col-sm-2">
								<textarea style="height:111px;" class="form-control input-sm" id="query_ambil_data" name="query_ambil_data">
								</textarea>
							</div>
						</div>
						<div id="div_standart_lain_ambil_data" style="display: none;">
							<label for="standart_lain_ambil_data" class="col-sm-1 control-label">Standart Lain Ambil Data</label>
							<div class="col-sm-2">
								<select style="width:100%" class="form-control input-sm" id="standart_lain_ambil_data" name="standart_lain_ambil_data">
								</select>
							</div>
						</div>
					  </div>
					  <div class="form-group">
						<label for="satker" class="col-sm-1 control-label">Satker</label>
					    <div class="col-sm-2">
						<?php showDropdownSatkerByUserPrivilege('name="selectCariSatuanKerja[]" id="selectCariSatuanKerja" style="width: 280px; height: 22px;" multiple'); ?>
						<i id="satkerSpinner" class="fa fa-lg fa-spinner fa-spin" style="position: absolute; margin-top: 5px;"></i>
							
					    </div>
					  </div>
					  <div class="form-group">
					    <div class="col-sm-12 text-center">
					        <button id="btnTambahMstIktRs" class="btn btn-xs btn-primary">Tambah</button>
							<button id="btnUbahMstIktRs" class="btn btn-xs btn-warning">Ubah</button>
							<button id="btnSimpanMstIktRs" class="btn btn-xs btn-success">Simpan</button>
							<button id="btnBatalMstIktRs" class="btn btn-xs btn-danger">Batal</button>
					    </div>
					  </div>
					</form>
		</div>
	</div>
	<div class="row">
		<div class="col-sm-12">
			<span class="label label-info"><span class="glyphicon glyphicon-info-sign"></span> Klik baris lalu pilih tombol ubah untuk edit</span>
		    <table id="tblMstIktRs" class="table table-responsive" style="width: 100%; cursor: pointer;"></table>
		</div>
		
		<div class="col-sm-12" style="margin-top:10px;">
			<div class="divTitleSection">
				<h4 class="titleSection"><strong>SETTING MASTER <span class="settingMasterTitle"></span></strong></h4>
				<a class="btn btn-success btn-sm" id="btnTambahSetMst"><span class="glyphicon glyphicon-plus-sign" disabled></span> Tambah Setting</a>
				<!-- <a class="btn btn-success btn-sm" id="btnTambahSetMst" tabindex="0" data-trigger="focus" role="button" data-toggle="popover" data-container="body" data-placement="top" data-title="INFO" data-content="Kelola setting dibagian ini."><span class="glyphicon glyphicon-plus-sign"></span> Tambah Setting</a> -->
				
			</div>
		    <table id="tblSetMstIktRs" class="table table-responsive" style="width: 100%;"></table>
		</div>
		<hr />
	</div>
</div>

		</div>
	</div>
</div>
</div>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<script type="text/javascript">
	$(document).ready(function() {
		initMultiSelectSatker();
		initDate();
		initform();
		initTableMst();
		initTableSetMst([]);
		
		$('#tblMstIktRs tbody').on('click', 'tr td', function (e) {
			var data = $tableInstance.row( $(this).parents('tr') ).data();
			var index = $(this).index();
			$("#id_mst_ikt").val(data.KODE);
			$("#nama").val(data.NAMA);
			$("#tgl_awal").val(data.TAHUN_TGL_AWAL);
			$("#tgl_akhir").val(data.TAHUN_TGL_AKHIR);
			if(data.STATUS == '1'){
				$('#status_aktif_1').prop('checked', true);
			}
			else{
				$('#status_aktif_0').prop('checked', true);
			}
			$("#waktu_pelaporan").val(data.WAKTU_PELAPORAN_KODE);
			$("#periode_analisa").val(data.PERIODE_ANALISA_KODE);
			$("#metode_analisa").val(data.METODE_ANALISA_KODE);
			$("#kategori").val(data.KATEGORI_KODE);

			$('#status_ambil_data').val(data.STATUS_AMBIL_DATA);

			if(data.STATUS_AMBIL_DATA == '1'){
				$('#div_query_ambil_data').show();
				$('#div_standart_lain_ambil_data').hide();
				$('#query_ambil_data').val(data.QUERY_AMBIL_DATA);
				console.log(data.QUERY_AMBIL_DATA);
			}
			else if(data.STATUS_AMBIL_DATA == '2'){
				$('#div_query_ambil_data').hide();
				$('#div_standart_lain_ambil_data').show();

				// Set the value, creating a new option if necessary
				if ($('#standart_lain_ambil_data').find("option[value='" + data.STANDART_ACUAN_AMBIL_DATA + "']").length) {
					$('#standart_lain_ambil_data').val(data.STANDART_ACUAN_AMBIL_DATA).trigger('change');
				} else { 
					// Create a DOM Option and pre-select by default
					var newOption = new Option(data.STANDART_ACUAN_AMBIL_DATA_TEXT, data.STANDART_ACUAN_AMBIL_DATA, true, true);
					// Append it to the select
					$('#standart_lain_ambil_data').append(newOption).trigger('change');
				}
			}else{
				$('#div_query_ambil_data').hide();
				$('#div_standart_lain_ambil_data').hide();
			}

			//multiselect satker
			let data_satker =data.SATKER;
			if(data_satker !== null){
				let arr_data_satker=data_satker.split("|");
				$("#selectCariSatuanKerja").val(arr_data_satker);
			}
			$("#selectCariSatuanKerja").multiselect("refresh");
			
			setOptParentMstIkt(data.KATEGORI_KODE, data.PARENT_KODE);
			disableForm('#frm_mst_ikt');
			$('#btnTambahMstIktRs').prop('disabled', false);
			$('#btnUbahMstIktRs').prop('disabled', false);
			$('#btnSimpanMstIktRs').prop('disabled', true);
			$('#btnBatalMstIktRs').prop('disabled', true);

			initSettingMst(data);
			initOnClickEditSetMst();
		});

		$('#btnTambahMstIktRs').on('click', function(e) {	
			e.preventDefault();
			initBtnTambah();
		});
		$('#btnSimpanMstIktRs').on('click', function(e) {
			e.preventDefault();
			simpan(function(response) {
				if(response.status){
					$tableInstance.clear().rows.add(response.data).draw();
					$tableInstanceSetMst.clear().rows.add([]).draw();
					initform();
				}

				bootbox.alert(response.msg);
			});
		});
		$('#btnBatalMstIktRs').on('click', function(e) {
			e.preventDefault();
			initform();
		});
		$('#btnUbahMstIktRs').on('click', function(e) {
			e.preventDefault();
			$('#btnUbahMstIktRs').prop('disabled', true);
			$('#btnSimpanMstIktRs').prop('disabled', false);
			$('#btnBatalMstIktRs').prop('disabled', false);
			enableForm('#frm_mst_ikt');
			$('#selectCariSatuanKerja').multiselect('enable');
		});

		$('.settingMasterTitle').popover({
				delay: { "hide": 10 },
				content: 'Kelola setting standart target disini.',
				title: 'INFO',
		        //trigger: 'click',
		        animation: false,
		        placement: 'bottom'
		});

		$(document).on('click', '#btnTambahSetMst', function(e) {
			e.preventDefault();
			clearForm('#frm_set_mst_ikt_zxc');
			$('#mdlSetMst').modal('show');
		});

		$(document).on('click', '#btnSimpanSetMst', function(e) {
			e.preventDefault();
			var form = $('form#frm_set_mst_ikt_zxc')[0];
			var data = new FormData(form);
			var id_mst_ikt = $('#id_mst_ikt').val();
			data.append("id_mst_ikt", id_mst_ikt);
			
			$.ajax({
				url: '<?php echo site_url('main/mst_ikt_rs/simpanSetMstIktRs'); ?>',
				type: 'post',
				dataType: 'json',
				enctype: 'multipart/form-data',
				processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
				contentType: false,
				cache: false,
				data: data,	
				beforeSend: function () {
				   $('#main-window-container').addClass('panel-loading');
				},
				success: function(response){
					if(response.status){
						$tableInstanceSetMst.clear().rows.add(response.data).draw();
						$('#jenis_triwulan').empty();
						$('#jenis_triwulan').append(response.opt_jenis_triwulan);
						$('#mdlSetMst').modal('hide');
					}
					bootbox.alert(response.msg);
				},
				error: function (jqXHR) {
					bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
				},
				complete: function (jqXHR) {
				    $('#main-window-container').removeClass('panel-loading');
				}
			});
		});


		$(document).on('click', '.hapusSetMst', function(e) {
			e.preventDefault();
			var datasetikt = $tableInstanceSetMst.row( $(this).parents('tr') ).data();
							bootbox.confirm("Yakin akan melanjutkan hapus?", function(confirm) {
					if(confirm) {
						$.ajax({
									url: '<?php echo site_url('main/mst_ikt_rs/hapusSetMstIkt'); ?>',
									type: 'post',
									dataType: 'json',
									data: {
										id_set_ikt_rs : datasetikt.ID_SET,
										id_mst_ikt : $("#id_mst_ikt").val()
									},		
									beforeSend: function () {
									   $('#main-window-container').addClass('panel-loading');
									},
									success: function(response) {
										if(response.status){
											$tableInstanceSetMst.clear().rows.add(response.data).draw();
										}
										bootbox.alert(response.msg);
									},
									error: function (jqXHR) {
										bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
									},
									complete: function (jqXHR) {
									    $('#main-window-container').removeClass('panel-loading');
									}
						});	
					}
				});
		});

		$(document).on('change', '#kategori', function(e) {
			let kategori = $(this).val();
			setOptParentMstIkt(kategori);
		});

		$('#standart_lain_ambil_data').select2({
			ajax: {
				url: "<?php echo site_url('main/mst_ikt_rs/s2_standart_lain_ambil_data'); ?>",
				dataType: 'json'
				// Additional AJAX parameters go here; see the end of this chapter for the full code of this example
			}
		});

		$('#status_ambil_data').on('change', function(e) {
			var status_ambil_data = $(this).val();
			if(status_ambil_data == '1'){
				$('#div_query_ambil_data').show();
				$('#div_standart_lain_ambil_data').hide();

			}
			else if(status_ambil_data == '2'){
				$('#div_query_ambil_data').hide();
				$('#div_standart_lain_ambil_data').show();
			}else{
				$('#div_query_ambil_data').hide();
				$('#div_standart_lain_ambil_data').hide();
			}
		});
	});

	function initMultiSelectSatker() {
		$selectUnitKerja = $('#selectCariSatuanKerja');
		$('#selectCariSatuanKerja').multiselect({
            includeSelectAllOption: true,
            enableFiltering: true,
            enableHTML: true,
            includeResetOption: true,
            includeResetDivider: true,
            enableCaseInsensitiveFiltering: true,
            maxHeight: 200,
            buttonClass: 'btn',
            buttonWidth: '280px',
            buttonText: function (options, select) {
                if (options.length === 0) {
                    return '-- Silakan pilih --';
                }
                else {
                    var labels = [];
                    options.each(function () {
                        if ($(this).attr('label') !== undefined) {
                            labels.push($(this).attr('label').trim());
                        }
                        else {
                            labels.push($(this).text().trim());
                        }
                    });
                    return labels.join(', ') + '';
                }
            },
            templates: {
                filter: '<li class="multiselect-item filter"><div class="input-group"><span class="input-group-addon"><i class="fa fa-lg fa-search"></i></span><input class="form-control multiselect-search" type="text"></div></li>',
                filterClearBtn: '<span class="input-group-btn"><button class="btn btn-default multiselect-clear-filter" type="button"><i class="fa fa-lg fa-times-circle"></i></button></span>',
                resetButton: '<li class="multiselect-reset text-center"><div class="input-group"><a class="btn btn-danger" style="width: 100%;"></a></div></li>'
            },
            onChange: function (element, checked) {
				// console.log(element);
				// console.log(checked);
				// console.log('fasdf');
                // if (element) {
                //     var currentMsuKode = element.val();
                //     if (checked) {
                //         var arrChkElm = [];
                //         var arrChkVal = [];
                //         $('ul.multiselect-container input[type="checkbox"]').each(function (i, val) {
                //             var regex = new RegExp('^' + currentMsuKode + '.*'); // LIKE VAR%
                //             var $currentVal = $(val);
                //             if ($currentVal.val().match(regex)) {
                //                 arrChkElm.push($currentVal);
                //                 arrChkVal.push($(val).val());
                //             }
                //         });
                //         $selectUnitKerja.multiselect('select', arrChkVal);
                //     }
                // }
            },
            onInitialized: function(select, container) {
                $('#satkerSpinner').hide();
            }
        });
	}	

	function initOnClickEditSetMst(){
		$(document).off('click', '.ubahSetMst', function(e){

		});
		$(document).on('click', '.ubahSetMst', function(e) {
			e.preventDefault();
			var data = $tableInstanceSetMst.row( $(this).parents('tr') ).data();

			$('#id_set_mst').val(data.ID_SET);
			$('#tahun_setting').val(data.TAHUN);
			$('#jenis_triwulan').val(data.JENIS_TRIWULAN);
			$('#standart').val(data.NILAI_STANDART);
			$('#target').val(data.NILAI_TARGET);
			$('#mdlSetMst').modal('show');
		});
	}

	var initTableMst = function () {
		    $tableInstance = $('#tblMstIktRs').DataTable({
			scrollY: "200px",
			scrollX: true,
			bSort:false,
			scrollCollapse: true,
			paging: false,
			dom: 'ft',
			ajax: {
			    url: '<?php echo site_url('main/mst_ikt_rs/loadDTMstIkt'); ?>',
			    type: 'post',
			    dataType: 'json',
			    // data: {
			    // 	id_mst_ikt_rs : $('#id_mst_ikt_rs').val(),
			    // 	tahun: $('a.active_nav_year').data('year')
			    // },
			    error: function (jqXHR, textStatus, errorThrown) {

			    }
			},
            createdRow : function( row, data, dataIndex){
                if(data.STATUS != '1'){
                    $(row).addClass('danger');
                }
                if(data.PARENT_KODE == '0'){
                    $(row).addClass('infocustom');
                }
            },
			columns: [
				{data: "TREE_NAMA", title: "MASTER IKT"},
				{data: "TAHUN_TGL_AWAL", title: "TAHUN AWAL BERLAKU"},
				{data: "TAHUN_TGL_AKHIR", title: "TAHUN AKHIR BERLAKU"},
				{data: "WAKTU_PELAPORAN_TEXT", title: "WAKTU PELAPORAN"},
				{data: "PERIODE_ANALISA_TEXT", title: "PERIODE ANALISA"},
				{data: "METODE_ANALISA_TEXT", title: "METODE ANALISA"},
				{data: "KATEGORI_TEXT", title: "KATEGORI"},
				{data: "PARENT_TEXT", title: "PARENT"},
				{data: "SATKER_TEXT", title: "SATKER"},
				{
					data: null,
					title: 'KAMUS INDIKATOR',
					render: function (data, type, full, meta) {
					    var disabled = 'disabled';
					    var buttons = ''
					    if(data.FILE_KAMUS_INDIKATOR != null){
					    	disabled = '';
					    }
					    buttons = '<button type="button" class="btn btn-success btn-sm" onClick="lihatKamusIndikator(this)" data-trans-id="' + data.KODE + '" '+disabled+'><span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span> Lihat Kamus Indikator</button>';	

					    return buttons;
					},
					orderable: false
			  	}
			],
			rowCallback: function (row, data) {
			    $(row).attr('id', data.ID);
			}
		    });
		}

	var initTableSetMst = function (dataSet) {
		    $tableInstanceSetMst = $('#tblSetMstIktRs').DataTable({
			scrollY: "200px",
			scrollX: true,
			bSort:false,
			scrollCollapse: true,
			paging: false,
			dom: 't',
			data: dataSet,
			columns: [
				{data: "TAHUN", title: "TAHUN"},
				{data: "JENIS_WAKTU_SETTING_TEXT", title: "JENIS WAKTU SETTING"},
				{data: "NILAI_STANDART", title: "STANDART"},
				{data: "NILAI_TARGET", title: "TARGET"},
				{
					data: null,
					title: "AKSI",
                    className: 'nowrap text-center',
                    render: function (data, type, full, meta) {
                    	var content = '';
                    	content ='<button class="btn btn-xs btn-warning ubahSetMst" data-id="'+data.ID_SET+'"><span class="glyphicon glyphicon-edit" aria-hidden="true"></span></button> <button class="btn btn-xs btn-danger hapusSetMst" data-id="'+data.ID_SET+'"><span class="glyphicon glyphicon-trash" aria-hidden="true"></span></button>';
                        return content;
                    }
				},
			],
			rowCallback: function (row, data) {
			    $(row).attr('id', data.ID);
			}
		    });
		}

	function lihatKamusIndikator(elem){
		var data = $tableInstance.row( $(elem).parents('tr') ).data();
		
		$('#imgFileView').empty();
		var iframe = '<iframe src="<?php echo site_url('main/mst_ikt_rs/viewKamusIndikator'); ?>/' + data.KODE + '" frameborder="0" width="100%" height="400px"></iframe>';
		$('#imgFileView').html(iframe);

		$('#mdlViewFile').modal('show');
	}

	function initSettingMst(data) {
		if(data.PARENT_KODE == '0'){
			$('a#btnTambahSetMst').attr('disabled', true);
		}
		else{
			$('a#btnTambahSetMst').attr('disabled', false);
		}
		//buttonsetting
			var id_mst_ikt = data.KODE;
			// var data = $tableInstance.row( $(this).parents('tr') ).data();
			$.ajax({
				url: '<?php echo site_url('main/mst_ikt_rs/loadSetMstIkt'); ?>',
				type: 'post',
				dataType: 'json',
				data: {
					id_mst_ikt : id_mst_ikt
				},
				async: false,
				//cache: false,		
				beforeSend: function () {
				   $('#main-window-container').addClass('panel-loading');
				},
				success: function(response) {
					$('span.settingMasterTitle').html('- '+data.NAMA);
					$('span.settingMasterTitleMdl').html('- '+data.NAMA);
					$tableInstanceSetMst.clear().rows.add(response.data).draw();
					$('#jenis_triwulan').empty();
					$('#jenis_triwulan').html(response.opt_jenis_triwulan);
					if(!response.status){
						bootbox.alert(response.msg);
					}else{
						$('.settingMasterTitle').popover('show');
						setTimeout(function() {
							$('.settingMasterTitle').popover('hide');
						}, 1000);
						//$('[data-toggle="popover"]').popover('show');
						// setTimeout(function() {
						// 	$('[data-toggle="popover"]').popover('hide');
						// }, 1000)
					}
				},
				error: function (jqXHR) {
					bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
				},
				complete: function (jqXHR) {
				    $('#main-window-container').removeClass('panel-loading');
				}
			});
	}

	function setOptParentMstIkt(kategori, selected) {
	    $.ajax({
            url: "<?php echo site_url('main/mst_ikt_rs/optParentMstIkt'); ?>",
            type: 'post',
            dataType: 'json',
            data: {
                kategori : kategori,
                id_mst_ikt : $("#id_mst_ikt").val()
            },
            beforeSend: function(xhr) {
            	$('#main-window-container').addClass('panel-loading');
            },
            success: function (response) {
            	params = {
            		emptyFirstOption:true,
            	};

                $("#parent_mst_ikt").html(jsonToOptions(response, selected, params));
            },
            complete: function (jqXHR) {
			    $('#main-window-container').removeClass('panel-loading');
			}
        });
	}

	function simpan(callback) {
		var form = $('#frm_mst_ikt')[0];
		var data = new FormData(form);
		var radioStatusAktif = $('#status_aktif_1').prop('checked');
		if(radioStatusAktif){
			radioStatusAktif = 1;
		}
		else{
			radioStatusAktif = 0;
		}
		data.set("status_aktif", radioStatusAktif);
		
		$.ajax({
			url: '<?php echo site_url('main/mst_ikt_rs/simpanMstIktRs'); ?>',
			type: 'post',
			dataType: 'json',
			data: data,
			enctype: 'multipart/form-data',
			processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
			contentType: false,
			async: false,
			//cache: false,		
			beforeSend: function () {
			   $('#main-window-container').addClass('panel-loading');
			},
			success: callback,
			error: function (jqXHR) {
				bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
			},
			complete: function (jqXHR) {
			    $('#main-window-container').removeClass('panel-loading');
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

 		$('.datetimepickerY').datetimepicker({
			format: 'YYYY',
			language: 'en-EN',
			keepOpen: false,
			pickTime: false,
			viewMode: "years", 
    	minViewMode: "years",
			endDate: new Date()
		});

		$('.inputmaskDMY').inputmask({mask: 'd-m-y'});
		$('.inputmaskMY').inputmask({mask: 'm-y'});
		$('.inputmaskY').inputmask({mask: 'y'});
		$('.inputmaskHM').inputmask("hh:mm", {
	        placeholder: "__:__", 
	        insertMode: false, 
	        showMaskOnHover: true,
	        hourFormat: "24"
	    });
	}
	function initform(){
		console.log('x');
		// fungsi clearForm tidak bisa dipakai
		// pada frm_mst_ikt
		// karena merusak input multiselect untuk mencari satker
		// clearForm('#frm_mst_ikt','#selectCariSatuanKerja');

		$('#id_mst_ikt').val('');
		$('#nama').val('');
		$('#kategori').val('');
		$('#parent_mst_ikt').val('');
		$('#status_aktif_1').prop('checked', false);
		$('#status_aktif_0').prop('checked', false);
		$('#tgl_awal').val('');
		$('#tgl_akhir').val('');
		$('#waktu_pelaporan').val('');
		$('#periode_analisa').val('');
		$('#metode_analisa').val('');
		$('#file_kamus_indikator').val('');
		$('#status_ambil_data').val('');
		$('#query_ambil_data').val('');
		$('#standart_lain_ambil_data').val(''); // Select the option with a value of '1'
		$('#standart_lain_ambil_data').trigger('change');
		$('#selectCariSatuanKerja').val('');
        //     // $('#select2-selectCariSatuanKerja-container').html('<span class="select2-selection__placeholder">- pilih satuan kerja -</span>');
		$('#selectCariSatuanKerja').multiselect('refresh');
		$('#selectCariSatuanKerja').multiselect('disable');
		// $('#demo').multiselect('enable');


		// $('#selectCariSatuanKerja').val('');
		// $('#selectCariSatuanKerja').multiselect('refresh');
		disableForm('#frm_mst_ikt');
		$('#btnTambahMstIktRs').prop('disabled', false);
		$('#btnUbahMstIktRs').prop('disabled', true);
		$('#btnSimpanMstIktRs').prop('disabled', true);
		$('#btnBatalMstIktRs').prop('disabled', true);
	}

	function initBtnTambah() {
		initform();
		enableForm('#frm_mst_ikt');
		$('#selectCariSatuanKerja').multiselect('enable');
		$('#btnTambahMstIktRs').prop('disabled', true);
		$('#btnSimpanMstIktRs').prop('disabled', false);
		$('#btnBatalMstIktRs').prop('disabled', false);
	}

	function enableForm(container, notSelector) {
		$(container).find('input, select, textarea').not(notSelector).each(function (i, val) {
			$(this).prop('disabled', false);
		});
	}

	function disableForm(container, exclude='') {
		if(exclude != ''){
			$(container).find('input, select, textarea').not(exclude).each(function (i, val) {
				$(this).prop('disabled', true);
			});
		}else{
			$(container).find('input, select, textarea').each(function (i, val) {
				$(this).prop('disabled', true);
			});
		}
	}

	function clearForm(container, notSelector = '') {
		if(notSelector == ''){
			$(container).find('input, select, textarea').each(function (i, val) {
				$this = $(this);
				if ($this.prop('tagName').toLowerCase() == 'select') {
					$this.val($(this).find('option').eq(0).val());
				} else if ($this.prop('tagName').toLowerCase() == 'input' || $this.prop('tagName').toLowerCase() == 'textarea') {
					$this.val('');
				}
			});
		}
		else{
			$(container).find('input, select, textarea').not(notSelector).each(function (i, val) {
				$this = $(this);
				if ($this.prop('tagName').toLowerCase() == 'select') {
					$this.val($(this).find('option').eq(0).val());
				} else if ($this.prop('tagName').toLowerCase() == 'input' || $this.prop('tagName').toLowerCase() == 'textarea') {
					$this.val('');
				}
			});
		}
		
	}

	function jsonToOptions(objData, selectedVal, params) {
		var opt = '';
		
		var keyId = 'id';
		var keyText = 'text';
		if(typeof params !== 'undefined') {
		    if(typeof params.keyValueDef !== 'undefined') {
			keyId = params.keyValueDef.id;
			keyText = params.keyValueDef.text;
			
		    }
		    if(typeof params.emptyFirstOption !== 'undefined' && params.emptyFirstOption) {
			var firstOptionText = '...';
			if(typeof params.firstOptionText !== 'undefined') {
			    firstOptionText = params.firstOptionText;
			}
			opt += '<option value="">' + firstOptionText + '</option>';
		    }
		}
		
		if (typeof objData !== 'undefined') {

			$.each(objData, function (key, val) {
				var selected = '';
				if (typeof selectedVal != 'undefined') {
					if (selectedVal && val.id == selectedVal) {
						selected = 'selected';
					}
				}

				var strData = '';
				if(typeof val.data !== 'undefined') {
					$.each(val.data, function (dataKey, dataVal) {
						strData += ' data-' + dataKey + '=' + dataVal + '';
					});
				}

				opt += '<option value="' + val[keyId] + '" ' + strData + ' ' + selected + '>' + val[keyText] + '</option>';
			});
		}
		return opt;
	}
</script>























