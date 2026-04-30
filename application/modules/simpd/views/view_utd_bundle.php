<script type="text/javascript" src="<?php echo base_url('assets/js/moment.js') ?>"></script>
<script type="text/javascript" src="<?php echo base_url('assets/js/bootstrap3-datetimepicker.js') ?>"></script>
<link rel="stylesheet" href="<?php echo base_url('assets/css/bootstrap3-datetimepicker.min.css') ?>">
<style>
	#tableInfo {font-size:24px;padding: 20px 0;}
	#tableInfo #logProcess{font-size:10px;padding: 20px 0;}
	#tableInfo #logProcess div{padding:1px !important}

	#logProcess .success{color:green}
	#logProcess .error{color:red}
	#logProcess div.error table{color:black !important}
	#logProcess div:hover{background-color:#ffffcc}
	
	#counter_kode_kunjungan {font-size:24px;padding: 20px 0;}
	#log-display {min-height: 300px; overflow-y: scroll; font-family: monospace; white-space: pre-line;}
</style>

<div class="container" style="margin-top: 50px;">
	<form>
		<div class="form-group">
			<label class="control-label">Tanggal Kunjungan Donasi</label>
			<div id="datetimepicker_tgl_keluar" class="input-append date">
				<input class="form-control inputmask" data-autoclose="true" data-format="dd-MM-yyyy" type="text" name="tgl_keluar" id="input_tanggal_keluar" data-inputmask="'alias': 'dd-mm-yyyy'" required data-placement="bottom" value="<?php echo date('d-m-Y') ?>">
			</div>
			<label class="control-label" style="margin-top: 10px;">Tanggal Keluar Akhir</label>
			<div id="datetimepicker_tgl_keluar_akhir" class="input-append date">
				<input class="form-control inputmask" data-autoclose="true" data-format="dd-MM-yyyy" type="text" name="tgl_keluar_akhir" id="input_tanggal_keluar_akhir" data-inputmask="'alias': 'dd-mm-yyyy'" required data-placement="bottom" value="<?php echo date('d-m-Y') ?>">
			</div>
		</div>
	</form>
	<button class="btn btn-primary btn-large" onclick="load_kunjungan(0)">LOAD DATA KUNJUNGAN</button>
	<button class="btn btn-success btn-large" onclick="load_kunjungan(1)">START SENDING BUNDLE</button>
	<button class="btn btn-danger btn-large" onclick="stop_loop()">STOP SENDING BUNDLE</button>
	<br>
	<br> 
	<table class="table table-bordered" id="tableInfo" style="margin-bottom:0px">
		<thead>
			<tr>
				<th class="text-center">Total Kunjungan</th>
				<th class="text-center">Kunjungan Terproses</th>
				<th class="text-center">Kunjungan Terkirim</th>
			</tr>
		</thead>
		<tbody>
			<tr style="text-align:center">
				<td id="total" class="info-header"></td>
				<td id="process" class="info-header"></td>
				<td id="terkirim" class="info-header"></td>
			</tr>
		</tbody>
	<table>
	<div class="panel panel-default" style="border-color: #ddd">
		<div id="log-display" class="panel-body ui-resizable" style="height: 300px;">
		</div>
	</div>
</div>


<script type="text/javascript">
	var counter_kode_kunjungan = 0;
	var counter_process = 0;
	var counter_always = 0;
	var continue_loop = 1;
	var data_recursive = [];

	var continue_loop_bangsal = 1;
	var data_bangsal = [];

	var continue_loop_ruang = 1;
	var data_ruang = [];

	var continue_loop_bed = 1;
	var data_bed = [];

	$(document).ready(function() {
		$('#datetimepicker_tgl_keluar, #datetimepicker_tgl_keluar_akhir').datetimepicker({
	        format: 'DD-MM-YYYY',
	        language: 'en-EN',
	        keepOpen: false,
	        pickTime: false,
	        endDate: new Date()
	    });
	});

	function load_kunjungan(is_start = 0){
		$('#logProcess, #tableInfo .info-header').empty();
		counter_kode_kunjungan = 0;
		counter_process = 0;
		$.ajax({
			url: "<?php echo site_url('simpd/utd/load_list_kunjungan') ?>",
			type: 'post',
			dataType: 'json',
			data: {
				tgl_keluar_awal: $('#input_tanggal_keluar').val(),
				tgl_keluar_akhir: $('#input_tanggal_keluar_akhir').val()
			}
		})
		.done(function(response) {
			if (response.status) {
				data_recursive = response.data;
				$('#total').html(response.data.length);
				if (is_start) {
					continue_loop = 1;
					recursive_create();
				}
			} else {
				data_recursive = [];
				alert(response.msg);
				$('#total').html('0');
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
	function recursive_create(){
		if (data_recursive.length > 0) {
			if (continue_loop == 1) {
				counter_process++;
				$('#process').html(counter_process);
				var current_kode_kunjungan = data_recursive[0]['TMCP_ID'];
				var no_kunjungan = data_recursive[0]['NO_KUNJUNGAN'];
				let wrap = {};
				let kode_cekal = null;
				if(data_recursive[0]['KODE_CEKAL']){
					kode_cekal = data_recursive[0]['KODE_CEKAL'];
				}
				let payload = {
				   donor: {
				    nomor: data_recursive[0]['NOMOR'],
				    nama: data_recursive[0]['NAMA'],
				    tipe_nomor: data_recursive[0]['TIPE_NOMOR'],
				    kode_jenis_kelamin: data_recursive[0]['KODE_JENIS_KELAMIN'],
				    tgl_lahir: data_recursive[0]['TGL_LAHIR'],
					kode_golongan_darah: data_recursive[0]['KODE_GOLONGAN_DARAH'],
				    kode_rhesus: data_recursive[0]['KODE_RHESUS']
				  }
				};
				let payload_skrining = {
				   donor: {
				    nomor: data_recursive[0]['NOMOR'],
				    data_donasi: {
				      no_kunjungan: data_recursive[0]['NO_KUNJUNGAN'],
				      tgl_aftap: data_recursive[0]['TGL_AFTAP'],
				      kode_golongan_darah: data_recursive[0]['KODE_GOLONGAN_DARAH'],
				      kode_rhesus: data_recursive[0]['KODE_RHESUS'],
				      kode_jenis_donor: data_recursive[0]['KODE_JENIS_DONOR'],
				      kode_cekal: data_recursive[0]['KODE_CEKAL'], // optional
				      donasi_ke: data_recursive[0]['DONASI_KE']
				    },
					 data_skrining: JSON.parse(data_recursive[0]['DATA_SKRINING']),
					 data_komponen_darah: JSON.parse(data_recursive[0]['DATA_KOMPONEN_DARAH'])
				  }
				};
				wrap.donor = payload;
				wrap.skrinning = payload_skrining;
				// var current_noreg = data_recursive[0]['NOREG'];
				append_log('\nSedang mengirim Kunjungan ' + current_kode_kunjungan + ' - ' + no_kunjungan + ' (sisa ' + (data_recursive.length - 1) + ' kunjungan).');
				$.ajax({
					url: "<?php echo site_url('simpd/utd/send_bundle') ?>/" + current_kode_kunjungan,
					type: 'post',
					data: wrap,
					dataType: 'json'
				})
				.done(function(response) {
					if (response.balikan.status == 1) {
						counter_kode_kunjungan++;
						$('#terkirim').html(counter_kode_kunjungan);
					}
				})
				.fail(function(jqXHR, textStatus) {
				})
				.always(function() {
					counter_always++;
					data_recursive.shift();
					setTimeout(recursive_create(), 90000);
				});
			}
		}
	}
	function send_bundle(tkpas_id_inap) {
		$.ajax({
			url: "<?php echo site_url('simpd/utd/send_bundle') ?>/" + tkpas_id_inap,
			type: 'get',
			dataType: 'json'
		})
		.done(function(response) {
		})
		.fail(function(jqXHR, textStatus) {
		})
		.always(function() {
		});
	}


	function append_log(msg) {
		$('#log-display').append(msg);
		$('#log-display').scrollTop($('#log-display')[0].scrollHeight);
	}

	
</script>