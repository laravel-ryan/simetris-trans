<?php
/*
* History     :  
* - 2023-04-20 Class Added. (Ibnu Hermawan)
*/
?>
 

<style>
	.container{
		width: 98% !important;
	}
    .height-container{
        height: 500px;
    }
	.modal-ubah-rekening {
		width: 350px;
		margin-left: -100px;
	}
	.input-supplier{
		width: 275px;
	}
	.input-relatif{
		width: 100%;
	}
	.btn{
        font-size: 11px;
    }
</style>


<?php //$this->load->view('akuntansi/view_akuntansi'); ?>

<div class="row-fluid">
    <span class="blinker right"><?php echo $title; ?></span>
</div>
<div class="row-fluid">
	<div class="span3">
		<br>
		<legend><h5>ISI KEGIATAN </h5></legend>
		<button type="button" id="btnTambahKeg" class="btn btn-success"><i class="icon-white icon-file"></i> DATA BARU </button>
		<button type="button" id="btnCariKeg" class="btn btn-info"><i class="icon-white icon-refresh"></i> REFRESH </button> 
		<br>
		<br>
		<div class="control-group">
			<label>NO</label> 
			<input type="text" name="NO_KEGIATAN" id="NO_KEGIATAN"readOnly class="input-relatif"> 
		</div>
		<form id="formInputKegiatan" class="form-horizontal"> 
			<br>
			<div class="control-group">
				<label>JENIS AGENDA</label> 
				<select name="JENIS_AGENDA"  id="JENIS_AGENDA"class="input-relatif">
					<option value="1">Mobile Unit</option>
					<option value="2">Rutin</option>
					<option value="3">Apheresis</option>
				</select> 
			</div>

			<br>
			<div class="control-group">
				<label>KELOMPOK DONOR DARAH NAMA</label> 
				<select name="KELOMPOK_DONOR_DARAH" id="KELOMPOK_DONOR_DARAH" class="input-relatif">
					<option value=""></option>
					<?php foreach ($kelompok['data'] as $value): ?>
					<option value="<?=$value['NO_KELOMPOK']?>"><?=$value['NAMA']?></option>
					<?php endforeach ?>
				</select> 
			</div>

			<br>
			<div class="control-group">
				<div class="span6">
					<label>TGL MULAI</label> 
					<div class="input-append input-date">
						<input type="text" name="TGL_MULAI" id="TGL_MULAI"  class="input-relatif" data-autoclose="true" data-format="dd-MM-yyyy HH:mm" value="<?php echo date('d-m-Y H:i'); ?>">  
						<span id="idSpanTanggalMulai" class="add-on" style="margin-top: 0px">
							<i data-date-icon="icon-calendar"></i>
						</span>
					</div>
				</div>
				<div class="span6">
					<label>TGL SELESAI</label> 
					<div class="input-append input-date">
						<input type="text" name="TGL_SELESAI" id="TGL_SELESAI"  class="input-relatif" data-autoclose="true" data-format="dd-MM-yyyy HH:mm" value="<?php echo date('d-m-Y H:i'); ?>"> 
						<span id="idSpanTanggalSelesai" class="add-on" style="margin-top: 0px">
							<i data-date-icon="icon-calendar"></i>
						</span>
					</div>
				</div> 
			</div>
			<br>
			<div class="control-group">
				<label>LOKASI</label>	
				<textarea name="LOKASI" id="LOKASI" rows="10" maxlength="1000" class="input-relatif" maxlength="1000" ></textarea>
			</div>
			<br>
			<div class="control-group">
				<label>NAMA AGENDA</label> 
				<input type="text" name="NAMA_KEGIATAN" id="NAMA_KEGIATAN" maxlength="100" class="input-relatif" > 
			</div>
			<br>
			<div class="control-group">
				
			</div>
			<br>
			<div class="control-group">
				<label>BATAL ?</label> 
				<select name="IS_BATAL"  id="IS_BATAL"class="input-relatif">
					<option value="0">Tidak Batal</option>
					<option value="1">Batal</option>
				</select> 
			</div> 
			<br>
			<div class="control-group">
				<label>PIC</label> 
				<select name="PIC"  id="PIC"class="input-relatif">
					<option value=""></option>
					<?php foreach ($pegawai as $value): ?>
					<option value="<?=$value['mpg_kode']?>"><?=$value['mpg_nama']?></option>
					<?php endforeach ?>
				</select> 
			</div> 
			
		</form>
		<button type="button" id="btnSimpanKegiatan" class="btn btn-primary"><i class="icon-white icon-check"></i> SIMPAN </button>
		<button type="button" id="btnUbahKegiatan" class="btn btn-warning" style="display:none;"><i class="icon-white icon-edit"></i> UBAH </button> 
		<button type="button" id="btnBatalUbahKegiatan" class="btn btn-warning" style="display:none;" ><i class="icon-white icon-remove"></i> BATAL UBAH </button> 
		<br>
		<br>
	</div>
	<div class="span9">
		<br>
		<legend><h5>DATA KEGIATAN </h5></legend> 
		<div class="row-fluid">
			<table id="tbl_mst_kegiatan" class="table table-striped" width="100%"></table>
		</div>
		<br>
	</div>
	<br>
</div>
<br>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/trans_akuntansi.js"></script>

<script type="text/javascript">

	var $tbl_mst_kegiatan; 

	var UPDATE_MODE = false;

	var $selectedObj = {}; 

	$(document).ready(function(){

		$('.date-masked').mask('99-99-9999');
		$('.input-date').datetimepicker({
            language: 'id-ID',
            autoclose: true,
            use24hours: true,
            format: 'dd-MM-yyyy hh:mm'
        });

        $(document).on("keydown", "input,select,textarea", function(event) {
            if (event.keyCode == 13) {
                var formInput = $('#formInputKegiatan').find('input,select,textarea');
                var idx = formInput.index(this);
                if (idx > -1 && (idx + 1 < formInput.length)) {
                    var nextInput = formInput[idx + 1];
                    while ((nextInput.disabled || nextInput.type == "hidden") && (idx + 1 < formInput.length)) {
                        idx++;
                        nextInput = formInput[idx + 1];
                    }
                    nextInput.focus();
                }
                return false;
            }
        }); 

		$tbl_mst_kegiatan = $('#tbl_mst_kegiatan').DataTable({
            scrollY: true,
            scrollX: true,
            scrollCollapse: true,
            pagingType: 'full_numbers',
            pageLength: 15,
			bLengthChange: true,
			bPaginate: true,
            bFilter: true,
            bSearch: true,
            bInfo: true,
            autoWidth: true,
            dom: 'Bfrtip',
            columns: [
				{title: 'PILIH',
					width : '5%',
					data: null,
					name: "",
					render: function (data, type, row, meta) {
						if (isEmpty(row.NO_KEGIATAN)) {
							return '<i> Tidak Valid</i>';
						}else{
							return '<button type="button" class="btn-pilih-kegiatan btn btn-info">&nbsp;Lihat</button>';
						}
					}
				},
                {title: 'NO', width : '0%', data: 'NO_KEGIATAN', name: 'NO_KEGIATAN', visible: true},
                {title: 'JENIS AGENDA', width : '0%', data: 'JENIS_AGENDA', name: 'JENIS_AGENDA', visible: true,
					render: function (data, type, row, meta) {
						if (row.JENIS_AGENDA == "1") {
							return 'Mobile Unit';
						} else if (row.JENIS_AGENDA == "3"){
							return 'Apheresis';
						} else {
							return 'Rutin';
						}
					}
				},
                {title: 'KELOMPOK DONOR', width : '0%', data: 'KELOMPOK_DONOR_DARAH_NAMA', name: 'KELOMPOK_DONOR_DARAH_NAMA', visible: true},
                {title: 'TGL MULAI', width : '0%', data: 'TGL_MULAI', name: 'TGL_MULAI', visible: true},
                {title: 'TGL SELESAI', width : '0%', data: 'TGL_SELESAI', name: 'TGL_SELESAI', visible: true},
                {title: 'LOKASI', width : '0%', data: 'LOKASI', name: 'LOKASI', visible: true},
                {title: 'NAMA AGENDA', width : '0%', data: 'NAMA_KEGIATAN', name: 'NAMA_KEGIATAN', visible: true},
                {title: 'BATAL ?', width : '0%', data: 'IS_BATAL', name: 'IS_BATAL', visible: true,
					render: function (data, type, row, meta) {
						if (isEmpty(row.IS_BATAL)) {
							return '<i> Tidak Batal</i>';
						}else{
							return 'Batal';
						}
					}
				},
                {title: 'PIC', width : '0%', data: 'PIC', name: 'PIC', visible: true},
                {title: 'USER', width : '0%', data: 'NAMA_USERUPDATE', name: 'NAMA_USERUPDATE', visible: true},
                {title: 'TGL UPDATE', width : '0%', data: 'LASTUPDATE', name: 'LASTUPDATE', visible: true},
            ],
        });

		  
	    formModeNew();
	    getKegiatan(); 
 

		$('#btnTambahKeg').on('click', function(event) {
			event.preventDefault(); 
			formModeNew();
			getKegiatan();
		});


		$('#btnSimpanKegiatan').on('click', function(event) {
			event.preventDefault();
	        if (checkDataInput()) {
	        	var msg = "Simpan data ?";
        		if (UPDATE_MODE) {
		    		msg = "Simpan perubahan data ?";
		    	}else{
		    		msg = "Simpan data baru ?";
		    	}

        		bootbox.dialog(msg, [{
				    "label" : "Tidak",
				    "class" : "btn-warning",  
				    "callback": function() {
						return;
				    }
				}, {
				    "label" : "Ya, Simpan",
				    "class" : "btn-success",
				    "callback": function() {
				    	if (UPDATE_MODE) {
				    		updateKegiatan();
				    	}else{
				    		addKegiatan();
				    	}
				    }
				}]);
	        		        	
	        };
		});
 
		$('#btnUbahKegiatan').on('click', function(event) {
			event.preventDefault();

			UPDATE_MODE = true;
			enable_form('formInputKegiatan');

			$('#btnSimpanKegiatan').show();
			$('#btnUbahKegiatan').hide();
			$('#btnBatalUbahKegiatan').show();
		});

		$('#btnBatalUbahKegiatan').on('click', function(event) {
			event.preventDefault(); 
			formModeNew();
			getKegiatan();
		});
 
		$('#btnCariKeg').on('click', function(event) {
			event.preventDefault(); 
			getKegiatan(); 
		});

 

		$(document).on('click', '.btn-pilih-kegiatan', function () {
			var row = $(this).closest('tr');
			var data = $tbl_mst_kegiatan.row(row).data();
			disable_form('formInputKegiatan');

			if (!isEmpty(data.NO_KEGIATAN)) {
				if (!isEmpty($selectedObj.NO_KEGIATAN)) {
					if (($selectedObj != data.NO_KEGIATAN) && UPDATE_MODE) {
						bootbox.dialog("Batalkan perubahan dan lihat data ini ?", [{
							"label" : "Tidak",
							"class" : "btn-warning",  
							"callback": function() {
								return;
							}
						}, {
							"label" : "Ya",
							"class" : "btn-success",
							"callback": function() {
								$selectedObj = data;
								getObjKegiatan();
							}
						}]);
					}else{
						$selectedObj = data;
						getObjKegiatan();
					}
				}
				else{
					$selectedObj = data;
					getObjKegiatan();
				}
				
			}
		});

		function formModeNew(){ 
			UPDATE_MODE = false;
			$selectedObj = {};
			
			clear_form('formInputKegiatan');
			enable_form('formInputKegiatan');
			$('#NO_KEGIATAN').val(''); 
			$('#NAMA_PENYELENGGARA').focus();
			$('#IS_AKTIF').prop('selectedIndex',0);
			$('#TGL_MULAI').val("<?php echo date('d-m-Y') ?>");
			$('#TGL_SELESAI').val("<?php echo date('d-m-Y') ?>");
			$('#btnSimpanKegiatan').show();
			$('#btnUbahKegiatan').hide();
			$('#btnBatalUbahKegiatan').hide();
		};

 
		function addKegiatan(){

			collectingData();

			$('#loading').modal('show');
			$.ajax({
				url: '<?php echo site_url('uptd/mst_kegiatan_donor_darah/add_kegiatan') ?>',
				type: 'POST',
				dataType: 'json',
				data: $selectedObj
			})
			.done(function(res) {
				if(res.status==false){
					bootbox.alert(res.msg);
					return false;
				}else if(res.status==true){
					$('#loading').modal('hide');

					bootbox.dialog(res.msg, [
					{
					    "label" : "OK",
					    "class" : "btn-success",  
					    "callback": function() {
							getKegiatan(); 
							formModeNew();
					    }
					}]);
				}
			})
			.fail(function(jqXHR, textStatus) {
				bootbox.alert("Proses gagal, silakan ulangi proses");
				$('#loading').modal('hide');
			})
			.always(function() {
				$('#loading').modal('hide');
				return false;
			});
		}
 
		function updateKegiatan(){
			
			collectingData();

			$('#loading').modal('show');
			$.ajax({
				url: '<?php echo site_url('uptd/mst_kegiatan_donor_darah/update_kegiatan') ?>',
				type: 'POST',
				dataType: 'json',
				data: $selectedObj
			})
			.done(function(res) {
				if(res.status==false){
					bootbox.alert(res.msg);
					return false;
				}else if(res.status==true){
					$('#loading').modal('hide');

					bootbox.dialog(res.msg, [
					{
					    "label" : "OK",
					    "class" : "btn-success",  
					    "callback": function() {
							getKegiatan(); 
							formModeNew();							
					    }
					}]);
				}
			})
			.fail(function(jqXHR, textStatus) {
				bootbox.alert("Proses gagal, silakan ulangi proses");
				$('#loading').modal('hide');
			})
			.always(function() {
				$('#loading').modal('hide');
				return false;
			});
		}
  
		function getKegiatan(){
			$('#loading').modal('show');
			$tbl_mst_kegiatan.clear().draw();
			$.ajax({
				url: "<?php echo site_url('uptd/mst_kegiatan_donor_darah/get_kegiatan') ?>",
				type: 'POST',
				dataType: 'json',
				data: $('#formSearchKegiatan').serialize(),
			})
			.done(function(response) { 
				if (response.status) {
					$tbl_mst_kegiatan.rows.add(response.data).draw(); 
				}
			})
			.fail(function(jqXHR, textStatus) {
				bootbox.alert('Pengambilan data gagal.');
				$('#loading').modal('hide');
			})
			.always(function() {
				$('#loading').modal('hide');
			});
		}
  
		function getObjKegiatan(){

			$('#loading').modal('show');
			$.ajax({
				url: "<?php echo site_url('uptd/mst_kegiatan_donor_darah/get_obj_kegiatan') ?>",
				type: 'POST',
				dataType: 'json',
				data: $selectedObj,
			})
			.done(function(response) {
				if (response) {	 
					$selectedObj = response;
					if (isEmpty($selectedObj.NO_KEGIATAN)) {
						showNotification("error","Data tidak ditemukan silakan refresh data.");
						$('#loading').modal('hide');
						return false;
					}

					$('#NO_KEGIATAN').val($selectedObj.NO_KEGIATAN);
					$('#JENIS_AGENDA').val($selectedObj.JENIS_AGENDA);
					$('#KELOMPOK_DONOR_DARAH').val($selectedObj.KELOMPOK_DONOR_DARAH);
					$('#TGL_MULAI').val($selectedObj.TGL_MULAI);
					$('#TGL_SELESAI').val($selectedObj.TGL_SELESAI);
					$('#LOKASI').val($selectedObj.LOKASI);
					$('#NAMA_KEGIATAN').val($selectedObj.NAMA_KEGIATAN);
					$('#IS_BATAL').val($selectedObj.IS_BATAL);
					$('#PIC').val($selectedObj.PIC_ID);
					
					$('#btnSimpanKegiatan').hide();
					$('#btnUbahKegiatan').show();
					$('#btnBatalUbahKegiatan').hide();
				};
			})
			.fail(function(jqXHR, textStatus) {
				bootbox.alert('Pengambilan data object gagal.');
				$('#loading').modal('hide');
			})
			.always(function() {
				$('#loading').modal('hide');
			});
		}

		function checkDataInput(){

			if (isEmpty($('#JENIS_AGENDA').val())){
				showNotification("error","Lengkapi data jenis agenda.");
				$('#JENIS_AGENDA').focus();
				return false;
			}
			if (isEmpty($('#KELOMPOK_DONOR_DARAH').val())){
				showNotification("error","Lengkapi data kelompok donor darah.");
				$('#KELOMPOK_DONOR_DARAH').focus();
				return false;
			}
			if (isEmpty($('#NAMA_KEGIATAN').val())){
				showNotification("error","Lengkapi data nama kegiatan.");
				$('#NAMA_KEGIATAN').focus();
				return false;
			}
			if (isEmpty($('#LOKASI').val())){
				showNotification("error","Lengkapi data Lokasi.");
				$('#LOKASI').focus();
				return false;
			}
			if (isEmpty($('#TGL_MULAI').val())){
				showNotification("error","Lengkapi info Tanggal Mulai.");
				$('#TGL_MULAI').focus();
				return false;
			}
			if (isEmpty($('#TGL_SELESAI').val())){
				showNotification("error","Lengkapi info Tanggal Selesai.");
				$('#TGL_SELESAI').focus();
				return false;
			}

			var valDate = compareDateString($('#TGL_MULAI').val(), $('#TGL_SELESAI').val());
			if (valDate == 1) {
				showNotification("error","Tanggal Selesai tidak boleh kurang dari Tanggal Mulai.");
				$('#TGL_SELESAI').focus();
				return false;
			}

			return true;
		}
 
		function collectingData(){
	    	$selectedObj.NO_KEGIATAN = $('#NO_KEGIATAN').val();
	    	$selectedObj.JENIS_AGENDA = $('#JENIS_AGENDA').val();
	    	$selectedObj.KELOMPOK_DONOR_DARAH = $('#KELOMPOK_DONOR_DARAH').val();
	    	$selectedObj.LOKASI = $('#LOKASI').val();
	    	$selectedObj.TGL_MULAI = $('#TGL_MULAI').val();
	    	$selectedObj.TGL_SELESAI = $('#TGL_SELESAI').val();
	    	$selectedObj.NAMA_KEGIATAN = $('#NAMA_KEGIATAN').val();
	    	$selectedObj.IS_BATAL = $('#IS_BATAL').val();
	    	$selectedObj.PIC = $('#PIC').val();
		}

		


	});
	
function clear_form(formId){
	$('#' + formId).find('input[type="text"], textarea').val('');
	$('#' + formId).find('select').prop('selectedIndex', 0);
}

function enable_form(formId){
	$('#' + formId).find('input, select, textarea').prop('disabled', false);
}

function disable_form(formId){
	$('#' + formId).find('input, select, textarea').prop('disabled', true);
}

</script>
