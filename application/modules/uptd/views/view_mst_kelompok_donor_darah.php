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




<div class="row-fluid">
    <span class="blinker right"><?php echo $title; ?></span>
</div>
<div class="row-fluid">
	<div class="span3">
		<br>
		<legend><h5>ISI KELOMPOK </h5></legend>
		<button type="button" id="btnTambahKeg" class="btn btn-success"><i class="icon-white icon-file"></i> DATA BARU </button>
		<button type="button" id="btnCariKeg" class="btn btn-info"><i class="icon-white icon-refresh"></i> REFRESH </button> 
		<br>
		<br>
		<div class="control-group">
			<label>NO</label> 
			<input type="text" name="NO_KELOMPOK" id="NO_KELOMPOK"readOnly class="input-relatif"> 
		</div>
		<form id="formInputKelompok" class="form-horizontal"> 
			<br>
			<div class="control-group">
				<label>NAMA</label> 
				<input type="text" name="NAMA" id="NAMA" maxlength="100" class="input-relatif"> 
			</div>
			<br>
			<div class="control-group">
				<label>JENIS</label> 
				<select name="JENIS_KDD"  id="JENIS_KDD"class="input-relatif">
					<option value="1">Institusi/Perusahaan</option>
					<option value="2">Komunitas</option>
				</select> 
			</div> 
			<br>
			<div class="control-group">
				<label>ALAMAT</label>	
				<textarea name="ALAMAT" id="ALAMAT" rows="10" maxlength="1000" class="input-relatif" maxlength="1000"></textarea>
			</div>
			<br>
			<div class="control-group">
				<label>NO TELP</label> 
				<input type="text" name="NO_TELP" id="NO_TELP" maxlength="100" class="input-relatif"> 
			</div>
			<br>
			<div class="control-group">
				<label>CP</label> 
				<input type="text" name="CP" id="CP" maxlength="100" class="input-relatif"> 
			</div>
			<br>
			<div class="control-group">
				<label>PROVINSI</label> 
				<select id="PROVINSI" name="PROVINSI" class="input-relatif">
					<option value="">-</option>
					<?php
					$data = get_ref_provinsi('return', 'assoc');
					if(!empty($data)){
						foreach ($data as $key => $value) {
							echo '<option value="'.$key.'">'.$value.'</option>';
						}
					}
					?>
				</select>
			</div> 
			<br>
			<div class="control-group">
				<label>KOTA</label> 
				<select name="KOTA" id="KOTA"class="input-relatif">
					<option value="">-</option>
					<?php
					$data = get_ref_kabupaten($param = array(), $ret_print = 'return', $ret_type = 'assoc');
					if(!empty($data)){
						foreach ($data as $key => $value) {
							echo '<option value="'.$key.'">'.$value.'</option>';
						}
					}
					?>
				</select> 
			</div> 
			<br>
			<div class="control-group">
				<label>AKTIF ?</label> 
				<select name="IS_AKTIF"  id="IS_AKTIF" class="input-relatif">
					<option value="1">Aktif</option>
					<option value="0">Tidak Aktif</option>
				</select> 
			</div> 

			<br>
			<div class="control-group">
				<label>INTERNAL RS ?</label> 
				<select name="IS_INTERNAL_RS" id="IS_INTERNAL_RS" class="input-relatif">
					<option value="0">Tidak</option>
					<option value="1">Ya</option>
				</select> 
			</div> 
			
		</form>
		<button type="button" id="btnSimpanKelompok" class="btn btn-primary"><i class="icon-white icon-check"></i> SIMPAN </button>
		<button type="button" id="btnUbahKelompok" class="btn btn-warning" style="display:none;"><i class="icon-white icon-edit"></i> UBAH </button> 
		<button type="button" id="btnBatalUbahKelompok" class="btn btn-warning" style="display:none;" ><i class="icon-white icon-remove"></i> BATAL UBAH </button> 
		<br>
		<br>
	</div>
	<div class="span9">
		<br>
		<legend><h5>DATA KELOMPOK </h5></legend> 
		<div class="row-fluid">
			<table id="tbl_mst_kelompok" class="table table-striped" width="100%"></table>
		</div>
		<br>
	</div>
	<br>
</div>
<br>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/trans_akuntansi.js"></script>

<script type="text/javascript">

	var $tbl_mst_kelompok; 

	var UPDATE_MODE = false;

	var $selectedObj = {}; 

	$(document).ready(function(){

		$('.date-masked').mask('99-99-9999');
		$('.input-date').datetimepicker({
            language: 'pt-BR',
            autoclose: true
        });

        $(document).on("keydown", "input,select,textarea", function(event) {
            if (event.keyCode == 13) {
                var formInput = $('#formInputKelompok').find('input,select,textarea');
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

		$tbl_mst_kelompok = $('#tbl_mst_kelompok').DataTable({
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
						if (isEmpty(row.NO_KELOMPOK)) {
							return '<i> Tidak Valid</i>';
						}else{
							return '<button type="button" class="btn-pilih-kelompok btn btn-info">&nbsp;Lihat</button>';
						}
					}
				},
                {title: 'NO', width : '5%', data: 'NO_KELOMPOK', name: 'NO_KELOMPOK', visible: true},
                {title: 'JENIS', width : '15%', data: 'JENIS_KDD', name: 'JENIS_KDD', visible: true,
					render: function (data, type, row, meta) {
						if (row.JENIS_KDD == 1) {
							return 'Institusi/Perusahaan';
						}else{
							return 'Komunitas';
						}
					}
				},
                {title: 'NAMA', width : '20%', data: 'NAMA', name: 'NAMA', visible: true},
                {title: 'ALAMAT', width : '20%', data: 'ALAMAT', name: 'ALAMAT', visible: true},
                {title: 'NO TELP', width : '8%', data: 'NO_TELP', name: 'NO_TELP', visible: true},
                {title: 'CP', width : '7%', data: 'CP', name: 'CP', visible: true},
                {title: 'PROPINSI', width : '10%', data: 'PROPINSI', name: 'PROPINSI', visible: true},
                {title: 'KOTAKAB', width : '5%', data: 'KOTAKAB', name: 'KOTAKAB', visible: true},
                {title: 'AKTIF ?', width : '5%', data: 'IS_AKTIF', name: 'IS_AKTIF', visible: true,
					render: function (data, type, row, meta) {
						if (isEmpty(row.IS_AKTIF)) {
							return '<i> Tidak Aktif</i>';
						}else{
							return 'Aktif';
						}
					}
				},
				{title: 'INTERNAL RS ?', width : '5%', data: 'IS_INTERNAL_RS', name: 'IS_INTERNAL_RS', visible: true,
					render: function (data, type, row, meta) {
						if (isEmpty(row.IS_INTERNAL_RS)) {
							return '<i> Tidak </i>';
						}else{
							return 'Ya';
						}
					}
				},
            ],
        });

		  
	    formModeNew();
	    getKelompok(); 
 

		$('#btnTambahKeg').on('click', function(event) {
			event.preventDefault(); 
			formModeNew();
			getKelompok();
		});


		$('#btnSimpanKelompok').on('click', function(event) {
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
				    		updateKelompok();
				    	}else{
				    		addKelompok();
				    	}
				    }
				}]);
	        		        	
	        };
		});
 
		$('#btnUbahKelompok').on('click', function(event) {
			event.preventDefault();

			UPDATE_MODE = true;
			enable_form('formInputKelompok');

			$('#btnSimpanKelompok').show();
			$('#btnUbahKelompok').hide();
			$('#btnBatalUbahKelompok').show();
		});

		$('#btnBatalUbahKelompok').on('click', function(event) {
			event.preventDefault(); 
			formModeNew();
			getKelompok();
		});
 
		$('#btnCariKeg').on('click', function(event) {
			event.preventDefault(); 
			getKelompok(); 
		});

 

		$(document).on('click', '.btn-pilih-kelompok', function () {
			var row = $(this).closest('tr');
			var data = $tbl_mst_kelompok.row(row).data();
			console.log(data)
			disable_form('formInputKelompok');

			if (!isEmpty(data.NO_KELOMPOK)) {
				if (!isEmpty($selectedObj.NO_KELOMPOK)) {
					if (($selectedObj != data.NO_KELOMPOK) && UPDATE_MODE) {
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
								getObjKelompok();
							}
						}]);
					}else{
						$selectedObj = data;
						getObjKelompok();
					}
				}
				else{
					$selectedObj = data;
					getObjKelompok();
				}
				
			}
		});

		function formModeNew(){ 
			UPDATE_MODE = false;
			$selectedObj = {};
			
			clear_form('formInputKelompok');
			enable_form('formInputKelompok');
			$('#NO_KELOMPOK').val(''); 
			$('#NAMA_PENYELENGGARA').focus();
			$('#IS_AKTIF').prop('selectedIndex',0);
			$('#TGL_MULAI').val("<?php echo date('d-m-Y') ?>");
			$('#TGL_SELESAI').val("<?php echo date('d-m-Y') ?>");
			$('#btnSimpanKelompok').show();
			$('#btnUbahKelompok').hide();
			$('#btnBatalUbahKelompok').hide();
		};

 
		function addKelompok(){

			collectingData();

			$('#loading').modal('show');
			$.ajax({
				url: '<?php echo site_url('uptd/mst_kelompok_donor_darah/add_kelompok') ?>',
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
							getKelompok(); 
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
 
		function updateKelompok(){
			
			collectingData();

			$('#loading').modal('show');
			$.ajax({
				url: '<?php echo site_url('uptd/mst_kelompok_donor_darah/update_kelompok') ?>',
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
							getKelompok(); 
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
  
		function getKelompok(){
			$('#loading').modal('show');
			$tbl_mst_kelompok.clear().draw();
			$.ajax({
				url: "<?php echo site_url('uptd/mst_kelompok_donor_darah/get_kelompok') ?>",
				type: 'POST',
				dataType: 'json',
				data: $('#formSearchKegiatan').serialize(),
			})
			.done(function(response) { 
				if (response.status) {
					$tbl_mst_kelompok.rows.add(response.data).draw(); 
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
  
		function getObjKelompok(){

			$('#loading').modal('show');
			$.ajax({
				url: "<?php echo site_url('uptd/mst_kelompok_donor_darah/get_obj_kelompok') ?>",
				type: 'POST',
				dataType: 'json',
				data: $selectedObj,
			})
			.done(function(response) {
				if (response) {	 
					$selectedObj = response;
					if (isEmpty($selectedObj.NO_KELOMPOK)) {
						showNotification("error","Data tidak ditemukan silakan refresh data.");
						$('#loading').modal('hide');
						return false;
					}

					$('#NO_KELOMPOK').val($selectedObj.NO_KELOMPOK);
					$('#NAMA').val($selectedObj.NAMA);
					$('#JENIS_KDD').val($selectedObj.JENIS_KDD);
					$('#ALAMAT').val($selectedObj.ALAMAT);
					$('#NO_TELP').val($selectedObj.NO_TELP);
					$('#CP').val($selectedObj.CP);
					$('#PROVINSI').val($selectedObj.PROPINSI_KODE);
					$('#KOTA').val($selectedObj.KOTAKAB_KODE);
					$('#IS_AKTIF').val($selectedObj.IS_AKTIF);
					$('#IS_INTERNAL_RS').val($selectedObj.IS_INTERNAL_RS);
					
					$('#btnSimpanKelompok').hide();
					$('#btnUbahKelompok').show();
					$('#btnBatalUbahKelompok').hide();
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

			if (isEmpty($('#JENIS_KDD').val())){
				showNotification("error","Lengkapi data Jenis Kelompok.");
				$('#JENIS_KDD').focus();
				return false;
			}
			if (isEmpty($('#NAMA').val())){
				showNotification("error","Lengkapi data Nama Kelompok.");
				$('#NAMA').focus();
				return false;
			}
			if (isEmpty($('#CP').val())){
				showNotification("error","Lengkapi data CP.");
				$('#CP').focus();
				return false;
			}
			

			return true;
		}
 
		function collectingData(){
	    	$selectedObj.NO_KELOMPOK = $('#NO_KELOMPOK').val();
	    	$selectedObj.NAMA = $('#NAMA').val();
	    	$selectedObj.JENIS_KDD = $('#JENIS_KDD').val();
	    	$selectedObj.ALAMAT = $('#ALAMAT').val();
	    	$selectedObj.NO_TELP = $('#NO_TELP').val();
	    	$selectedObj.CP = $('#CP').val();
	    	$selectedObj.PROVINSI = $('#PROVINSI').val();
	    	$selectedObj.KOTA = $('#KOTA').val();
	    	$selectedObj.IS_INTERNAL_RS = $('#IS_INTERNAL_RS').val();
	    	$selectedObj.IS_AKTIF = $('#IS_AKTIF').val();			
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
