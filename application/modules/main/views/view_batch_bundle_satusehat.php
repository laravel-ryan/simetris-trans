<link href="<?php echo base_url('assets/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') ?>" rel="stylesheet">
<style>
	#total {font-size:24px;padding: 20px 0;}
	#counter_kode_kunjungan {font-size:24px;padding: 20px 0;}
</style>
<div class="container">
<!-- <div style="margin-left:40%;margin-top: 50px;font-size: 2em;line-height:1em;"> -->
<div class="row" style="margin-top: 50px;">
	<div class="col-lg-12">
		<form>
			<div class="form-group">
				<label class="control-label" for="datetimepicker_tgl_kunjungan">Tgl. Kunjungan</label>
					<div id="datetimepicker_tgl_kunjungan" class="input-append date">
		                <input class="form-control inputmask" data-autoclose="true" data-format="dd-MM-yyyy" type="text" name="tgl_kunjungan" id="input_tanggal_kunjungan" data-inputmask="'alias': 'dd-mm-yyyy'" required data-placement="bottom" value="<?php echo date('d-m-Y') ?>"/>
		            </div>
		            &nbsp;s/d&nbsp;
		            <div id="datetimepicker_tgl_kunjungan_akhir" class="input-append date">
		                <input class="form-control inputmask" data-autoclose="true" data-format="dd-MM-yyyy" type="text" name="tgl_kunjungan_akhir" id="input_tanggal_kunjungan_akhir" data-inputmask="'alias': 'dd-mm-yyyy'" required data-placement="bottom" value="<?php echo date('d-m-Y') ?>"/>
		            </div>
			</div>
		</form>
	</div>
</div>

<button class="btn btn-primary btn-large" onclick="load_gagal(0)">LOAD DATA KUNJUNGAN</button>
<button class="btn btn-success btn-large" onclick="load_gagal(1)">START SENDING BUNDLE</button>
<button class="btn btn-danger btn-large" onclick="stop_loop()">STOP SENDING BUNDLE</button>
<br>
<br>
Total Kunjungan<div id="total"></div>
Kunjungan Terproses<div id="process"></div>
Kunjungan Terkirim<div id="counter_kode_kunjungan"></div>
<div style="display:none">
Ajax Always <div id="log_always"></div>
<div id="log"></div>
</div>
</div>
<script type="text/javascript" src="<?php echo base_url('assets/js/moment.js') ?>"></script>
<script type="text/javascript" src="<?php echo base_url('assets/js/bootstrap3-datetimepicker.js') ?>"></script>
<script type="text/javascript">
	// $.ajaxSetup({ async: false });
	var datestart = '<?php echo $datestart; ?>';
	var dateend = '<?php echo $dateend; ?>';
	var rowstart = '<?php echo $row_start; ?>';
	var rowend = '<?php echo $row_end; ?>';
	var counter_kode_kunjungan = 0;
	var counter_task_id = 0;
	var counter_process = 0;
	var counter_always = 0;
	var continue_loop = 1;

	$('#datetimepicker_tgl_kunjungan, #datetimepicker_tgl_kunjungan_akhir').datetimepicker({
        format: 'DD-MM-YYYY',
        language: 'en-EN',
        keepOpen: false,
        pickTime: false,
        endDate: new Date()
    });

	function load_gagal(is_start){
		counter_kode_kunjungan = 0;
		counter_task_id = 0;
		counter_process = 0;
		$.ajax({
			url: "<?php echo site_url('main/fhir_open/load_kunjungan_lengkap') ?>",
			type: 'post',
			dataType: 'json',
			data: {tgl_kunjungan:$('#input_tanggal_kunjungan').val(),tgl_kunjungan_akhir:$('#input_tanggal_kunjungan_akhir').val()}
		})
		.done(function(response) {
			$('#total').html(response.length);
			if (is_start) {
				continue_loop = 1;
				recursive_create(response);
			}
		})
		.fail(function(jqXHR, textStatus) {

		})
		.always(function() {

		});
	}

	function stop_loop() {
		continue_loop = 0;
	}

	function recursive_create(data){
		counter_process++;
		$('#process').html(counter_process);
		var current_kode_kunjungan = data[0]['TKPAS_ID'];
		
		if (continue_loop == 1) {
			$.ajax({
				url: "<?php echo site_url('main/fhir_open/send_bundle') ?>/"+current_kode_kunjungan,
				type: 'get',
				dataType: 'json'
			})
			.done(function(response) {
				if (response.status = 1) {
					counter_kode_kunjungan++;
				}
			})
			.fail(function(jqXHR, textStatus) {
				$('#log').append(current_kode_kunjungan+'|');
			})
			.always(function() {
				counter_always++;
				$('#log_always').html(counter_always);
				$('#counter_kode_kunjungan').html(counter_kode_kunjungan);
				data.shift();
				setTimeout(recursive_create(data), 2000);
			});
		}
	}
</script>