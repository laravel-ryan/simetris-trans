<link href="<?php echo base_url('assets/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') ?>" rel="stylesheet">
<style>
	#total {font-size:24px;padding: 20px 0;}
	#counter_kode_kunjungan {font-size:24px;padding: 20px 0;}
	
	.panel-loading { background: transparent url('<?php echo base_url('assets/img/spinner-box.gif') ?>') center center no-repeat; }
	.panel-loading > * { opacity: 0.2; }	

</style>
<div class="container">
	<div class="row" style="margin-top: 50px;">
		<div class="col-lg-4">
			<form>
				<div class="form-group">
					<label class="control-label" for="datetimepicker_tgl_kunjungan">Tgl. Order</label>
						<div id="datetimepicker_tgl_kunjungan" class="input-append date">
			                <input class="form-control inputmask" data-autoclose="true" data-format="dd-MM-yyyy" type="text" name="tgl_kunjungan" id="input_tanggal_kunjungan" data-inputmask="'alias': 'dd-mm-yyyy'" required data-placement="bottom" value="01-11-2022"/>
			            </div>
				</div>
			</form>
		</div>
		<div class="col-lg-8" style="padding-top:35px">
			<div >
				<div class="radio-inline">
					<label>
						<input type="checkbox" name="cb_instalasi_03" class="cb_instalasi" value="03" checked> Gawat Darurat</label> &nbsp;&nbsp;&nbsp;
				</div>
				<div class="radio-inline">
					<label>
						<input type="checkbox" name="cb_instalasi_01" class="cb_instalasi" value="01" checked> Rawat Jalan</label> &nbsp;&nbsp;&nbsp;
				</div>
				<div class="radio-inline">
					<label>
						<input type="checkbox" name="cb_instalasi_02" class="cb_instalasi" value="02" checked> Rawat Inap</label> &nbsp;&nbsp;&nbsp;
				</div>
			</div>
		</div>
	</div>
	 
	<button class="btn btn-primary btn-large" onclick="load_kunjungan()" style="margin-top: 5px;margin-left:-15px">LOAD DATA KUNJUNGAN</button>
	<button class="btn btn-success btn-large" onclick="sendBundle()">START SENDING BUNDLE</button>
	<button class="btn btn-danger btn-large" onclick="stopLoop()">STOP SENDING BUNDLE</button>

	<div class="row" style="margin-top: 20px;">
		<div class="col-lg-12" id="div-tabel-kunjungan" style="height:500px">
			<table id="tabel_kunjungan" class="table table-bordered">
				<thead>
					<thead>
						<th>No</th>
						<th>Instalasi</th>
						<th>Nama</th>
						<th>No. RM</th>
						<th>ID Encounter</th>
						<th>Tgl. Order</th>
						<th>Tgl. Terima Hasil</th>
						<th>Aksi</th>
						<th>Response</th>
					</thead>
				</thead>
				<tbody>
				</tbody>
			</table>
		</div>
	</div>
</div>
<script type="text/javascript" src="<?php echo base_url('assets/js/moment.js') ?>"></script>
<script type="text/javascript" src="<?php echo base_url('assets/js/bootstrap3-datetimepicker.js') ?>"></script>
<script type="text/javascript">
	$('#datetimepicker_tgl_kunjungan').datetimepicker({
        format: 'DD-MM-YYYY',
        language: 'en-EN',
        keepOpen: false,
        pickTime: false,
        endDate: new Date()
    });

	var refreshIntervalId;

	var counterProcess = 1;
	var btlCount = 0;
	function sendBundle(){
		var callback = function(){
			counterProcess = 1
			btlCount = $(`[id^=btn_]`).length;

			if(btlCount > 0){
				setTimeout(() => {
					refreshIntervalId = setInterval(() => {
						if(counterProcess > btlCount){
							stopLoop();
						}else{
							$(`#btn_${counterProcess}`).click();
							counterProcess++;
						}
					}, 1000);
				}, 1000);
			}
		}
		load_kunjungan(callback);
	}

	function stopLoop(){
		if(refreshIntervalId) clearInterval(refreshIntervalId);
	}	

	function load_kunjungan(callback){
		$('#tabel_kunjungan tbody').html('');

		var instalasi = "";
		var element = $(".cb_instalasi:checked");
		dimensions = $.each(element, function( index, item ) {
		instalasi += `'${$(item).val()}',`
		});
		instalasi = instalasi.substr(0,instalasi.length-1);

		if(!instalasi){
			return;
		} 

		$("#div-tabel-kunjungan").addClass('panel-loading');

		$.ajax({
			url: "<?php echo site_url('main/fhir_open/load_kunjungan_lab') ?>",
			type: 'post',
			dataType: 'json',
			data: {
					tgl_kunjungan:$('#input_tanggal_kunjungan').val(),
					instalasi : instalasi
				  }
		})
		.done(function(response) {
			if (response.status) {
				var data = response.data;
				var no = 1;
				$.each(data,function(i,val){
					var row = '<tr>';
					row += '<td>'+no+'</td>';
					row += '<td>'+ val.MINS_NAMA.replace('PELAYANAN ','') +'</td>';
					row += '<td>'+val.NAMA+'</td>';
					row += '<td>'+val.NORM+'</td>';
					row += '<td id="encounter_'+no+'">'+ (val.ID_ENCOUNTER??'')+'</td>';
					row += '<td>'+val.TGL_ORDER+'</td>';
					row += '<td>'+val.TGL_TERIMA+'</td>';

					var targetFunction = "";
					if(!val.ID_ENCOUNTER && val.MINS_KODE == '02'){
						targetFunction = "kirim_bundle_ranap";
					}else if(!val.ID_ENCOUNTER && val.MINS_KODE == '03'){
						targetFunction = "kirim_bundle_igd";
					}else{
						targetFunction = "kirim_bundle_lab";
					}
					targetFunction = `${targetFunction}(${val.ID_KUNJ_UTAMA},${val.ID_KUNJ},${no})`;
					// // // row += '<td id="aksi_'+no+'"><button type="button" id="btn_'+no+'" class="btn btn-success" onclick="''(\''+val.ID_KUNJ_UTAMA+'\',\''+val.ID_KUNJ+'\','+no+')">Kirim</button></td>';
					row += `<td id="aksi_${no}"><button type="button" id="btn_${no}" class="btn btn-success" onclick="${targetFunction}">Kirim</button></td>`;

					
					row += '<td id="response_'+no+'">&nbsp;</td>';
					row += '<tr>';
					$('#tabel_kunjungan tbody').append(row);
					no++;
				});

				if(callback) callback()
			};
		})
		.fail(function(jqXHR, textStatus) {

		})
		.always(function() {
			$("#div-tabel-kunjungan").removeClass('panel-loading');
		});
	}

	function kirim_bundle_lab(kunj_id_utama,kunj_id,row){
		$('#btn_'+row).html('<i class="fa fa-lg fa-cog fa-spin"></i>');
		$.ajax({
			url: "<?php echo site_url('main/fhir_open/send_bundle_lab') ?>/"+kunj_id_utama+'/'+kunj_id,
			type: 'post',
			dataType: 'json',
		})
		.done(function(response) {
			if (response.status) {
				$('#btn_'+row).parent('td').html('Terkirim');
				$('#response_'+row).html('');
			} else {
				$('#response_'+row).html(`<span style='color:red'>Lab: ${response.msg}</span>`);
				$('#btn_'+row).html('Kirim');
			}
			if (response.encounter) {
				$('#encounter_'+row).html(response.id_encounter);
			}
		})
		.fail(function(jqXHR, textStatus) {
			$('#btn_'+row).html('Kirim');		
			$('#response_'+row).html(`<span style='color:red'>Lab: ${jqXHR.statusText}</span>`);
		})
		.always(function() {

		});
	}

	function kirim_bundle_igd(kunj_id_utama,kunj_id,row){
		$('#btn_'+row).html('<i class="fa fa-lg fa-cog fa-spin"></i>');
		$.ajax({
			url: "<?php echo site_url('satu_sehat/igd/send_bundle') ?>/"+kunj_id_utama,
			type: 'get',
			dataType: 'json'
		})
		.done(function(response) { 
			
			if (response.status == 1) {
				$('#response_'+row).html('IGD Terkirim, Lab dalam proses...');
				$('#encounter_'+row).html(response.id_encounter);	
				
				var atrOnclick = $('#btn_'+row).attr("onclick").replace("kirim_bundle_igd", "kirim_bundle_lab");
				$('#btn_'+row).attr("onclick", atrOnclick);						
				kirim_bundle_lab(kunj_id_utama,kunj_id,row);
			}else{
				$('#response_'+row).html(`<span style='color:red'>IGD: ${response.msg}</span>`);
				$('#btn_'+row).html('Kirim');					
			}
			
		})
		.fail(function(jqXHR, textStatus) {
			$('#btn_'+row).html('Kirim');					
			$('#response_'+row).html(`<span style='color:red'>IGD: ${jqXHR.statusText}</span>`);
			// $('#log').append(kunj_id_utama+'|');
		})
		.always(function() {
			
		});
	}

</script>