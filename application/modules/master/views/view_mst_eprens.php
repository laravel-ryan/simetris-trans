<?php
/*
* History     :  
* - 2023-04-20 Class Added. (Ibnu Hermawan)
*/
?>
 

<style>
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
	/* .container{
		width: 98%;
	} */
	.btn{
        font-size: 11px;
    }
</style>


<?php $this->load->view('akuntansi/view_akuntansi'); ?>
 
<div class="container">
	<div class="span3">
		<br>
		<legend><h5>ISI QUOTE </h5></legend>
		<button type="button" id="btnTambahQuote" class="btn btn-success" <?php echo checkPriviledge('100057', 'A'); ?>><i class="icon-white icon-file"></i> DATA BARU </button>
		<button type="button" id="btnCariQuote" class="btn btn-info" <?php echo checkPriviledge('100057', 'V'); ?>><i class="icon-white icon-refresh"></i> REFRESH </button> 
		<br>
		<br>
		<div class="control-group">
			<label>NO QUOTE</label> 
			<input type="text" name="KODE_QUOTE" id="KODE_QUOTE"readOnly class="input-relatif"> 
		</div>
		<form id="formInputQuote" class="form-horizontal"> 
			<br>
			<div class="control-group">
				<label>ISI QUOTE</label>	
				<textarea name="ISI_QUOTE" id="ISI_QUOTE" rows="10" class="input-relatif" maxlength="1000"></textarea>
			</div>
			<br>
			<div class="control-group">
				<label>AGAMA</label> 
				<select name="KODE_AGAMA"  id="KODE_AGAMA"class="input-relatif">
					<?php echo $listAgama; ?>
				</select> 
			</div>
			<br>
			<div class="control-group">
				<label>AKTIF ?</label> 
				<select name="IS_AKTIF"  id="IS_AKTIF"class="input-relatif">
					<option value="1">Aktif</option>
					<option value="0">Tidak Aktif</option>
				</select> 
			</div> 
			
		</form>
		<button type="button" id="btnSimpanQuote" class="btn btn-primary" <?php echo checkPriviledge('100057', 'A'); ?>><i class="icon-white icon-check"></i> SIMPAN </button>
		<button type="button" id="btnUbahQuote" class="btn btn-warning" <?php echo checkPriviledge('100057', 'E'); ?> style="display:none;"><i class="icon-white icon-edit"></i> UBAH </button> 
		<button type="button" id="btnBatalUbahQuote" class="btn btn-warning" <?php echo checkPriviledge('100057', 'E'); ?> style="display:none;" ><i class="icon-white icon-remove"></i> BATAL UBAH </button> 
		<br>
		<br>
		<div class="alert alert-info">
			Quote yang ditampilkan sesuai dengan kepercayaan pegawai.<br><br>
			Apabila kolom <b>Agama</b> tidak diisi, maka berlaku untuk semua pegawai. 
		</div>
	</div>
	<div class="span9">
		<br>
		<legend><h5>DATA QUOTE </h5></legend> 
		<div class="row-fluid">
			<table id="tbl_mst_quote" class="table table-striped" width="100%"></table>
		</div>
		<!-- <br>
		<div>
			<div class="pull-left">
				<span>Keterangan: </span>
				<span class="label labelDefault">Aktif</span>
				<span class="label labelDisable">Tidak Aktif</span>
			</div>
		</div> -->
		<br>
	</div>
	<br>
</div>
<br>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/trans_akuntansi.js"></script>

<script type="text/javascript">

	var $tbl_mst_quote; 

	var UPDATE_MODE = false;

	var $selectedObj = {}; 

	$(document).ready(function(){

        $(document).on("keydown", "input,select,textarea", function(event) {
            if (event.keyCode == 13) {
                var formInput = $('#formInputQuote').find('input,select,textarea');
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

		$tbl_mst_quote = $('#tbl_mst_quote').DataTable({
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
						if (isEmpty(row.KODE_QUOTE)) {
							return '<i> Tidak Valid</i>';
						}else{
							return '<button type="button" class="btn-pilih-quote btn btn-info">&nbsp;Lihat</button>';
						}
					}
				},
                {title: 'NO', width : '5%', data: 'KODE_QUOTE', name: 'KODE_QUOTE', visible: true},
                {title: 'ISI', width : '50%', data: 'ISI_QUOTE', name: 'ISI_QUOTE', visible: true},
                {title: 'AGAMA', width : '10%', data: 'NAMA_AGAMA', name: 'NAMA_AGAMA', visible: true},
                {title: 'USER', width : '10%', data: 'NAMA_USERUPDATE', name: 'NAMA_USERUPDATE', visible: true},
                {title: 'TANGGAL', width : '10%', data: 'LASTUPDATE', name: 'LASTUPDATE', visible: true},
                {title: 'AKTIF ?', width : '10%', data: 'IS_AKTIF', name: 'IS_AKTIF', visible: true,
					render: function (data, type, row, meta) {
						if (isEmpty(row.IS_AKTIF)) {
							return '<i> Tidak Aktif</i>';
						}else{
							return 'Aktif';
						}
					}
				},
            ],
        });

		  
	    formModeNew();
	    getQuote(); 
 

		$('#btnTambahQuote').on('click', function(event) {
			event.preventDefault(); 
			formModeNew();
			getQuote();
		});


		$('#btnSimpanQuote').on('click', function(event) {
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
				    		updateQuote();
				    	}else{
				    		addQuote();
				    	}
				    }
				}]);
	        		        	
	        };
		});
 
		$('#btnUbahQuote').on('click', function(event) {
			event.preventDefault();

			UPDATE_MODE = true;
			enable_form('formInputQuote');

			$('#btnSimpanQuote').show();
			$('#btnUbahQuote').hide();
			$('#btnBatalUbahQuote').show();
		});

		$('#btnBatalUbahQuote').on('click', function(event) {
			event.preventDefault(); 
			formModeNew();
			getQuote();
		});
 
		$('#btnCariQuote').on('click', function(event) {
			event.preventDefault(); 
			getQuote(); 
		});

 

		$(document).on('click', '.btn-pilih-quote', function () {
			var row = $(this).closest('tr');
			var data = $tbl_mst_quote.row(row).data();
			disable_form('formInputQuote');

			if (!isEmpty(data.KODE_QUOTE)) {
				if (!isEmpty($selectedObj.KODE_QUOTE)) {
					if (($selectedObj != data.KODE_QUOTE) && UPDATE_MODE) {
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
								getObjQuote();
							}
						}]);
					}else{
						$selectedObj = data;
						getObjQuote();
					}
				}
				else{
					$selectedObj = data;
					getObjQuote();
				}
				
			}
		});

		function formModeNew(){ 
			UPDATE_MODE = false;
			$selectedObj = {};
			
			clear_form('formInputQuote');
			enable_form('formInputQuote');
			$('#KODE_QUOTE').val(''); 
			$('#IS_AKTIF').prop('selectedIndex',0);
			$('#ISI_QUOTE').focus();
			$('#btnSimpanQuote').show();
			$('#btnUbahQuote').hide();
			$('#btnBatalUbahQuote').hide();
		};

 
		function addQuote(){

			collectingData();

			$('#loading').modal('show');
			$.ajax({
				url: '<?php echo site_url('master/mst_eprens/addQuote') ?>',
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
							getQuote(); 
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
 
		function updateQuote(){
			
			collectingData();

			$('#loading').modal('show');
			$.ajax({
				url: '<?php echo site_url('master/mst_eprens/updateQuote') ?>',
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
							getQuote(); 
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
  
		function getQuote(){
			$('#loading').modal('show');
			$tbl_mst_quote.clear().draw();
			$.ajax({
				url: "<?php echo site_url('master/mst_eprens/getQuote') ?>",
				type: 'POST',
				dataType: 'json',
				data: $('#formSearchQuote').serialize(),
			})
			.done(function(response) { 
				if (response.status) {
					$tbl_mst_quote.rows.add(response.data).draw(); 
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
  
		function getObjQuote(){

			$('#loading').modal('show');
			$.ajax({
				url: "<?php echo site_url('master/mst_eprens/getObjQuote') ?>",
				type: 'POST',
				dataType: 'json',
				data: $selectedObj,
			})
			.done(function(response) {
				if (response) {	 
					$selectedObj = response;
					if (isEmpty($selectedObj.KODE_QUOTE)) {
						showNotification("error","Data tidak ditemukan silakan refresh data.");
						$('#loading').modal('hide');
						return false;
					}

					$('#KODE_QUOTE').val($selectedObj.KODE_QUOTE);
					$('#ISI_QUOTE').val($selectedObj.ISI_QUOTE);
					$('#KODE_AGAMA').val($selectedObj.KODE_AGAMA);
					$('#IS_AKTIF').val($selectedObj.IS_AKTIF);
					
					$('#btnSimpanQuote').hide();
					$('#btnUbahQuote').show();
					$('#btnBatalUbahQuote').hide();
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

			if (isEmpty($('#ISI_QUOTE').val())){
				showNotification("error","Lengkapi data Nama Supplier.");
				$('#ISI_QUOTE').focus();
				return false;
			}

			return true;
		}
 
		function collectingData(){
	    	$selectedObj.KODE_QUOTE = $('#KODE_QUOTE').val();
	    	$selectedObj.ISI_QUOTE = $('#ISI_QUOTE').val();
	    	$selectedObj.KODE_AGAMA = $('#KODE_AGAMA').val();
	    	$selectedObj.IS_AKTIF = $('#IS_AKTIF').val();			
		}


	});
	


</script>