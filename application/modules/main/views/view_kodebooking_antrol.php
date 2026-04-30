<link href="<?php echo base_url() ?>assets/css/jquery.dataTables.css" rel="stylesheet">
<link href="<?php echo base_url() ?>assets/css/bootstrap-modal.css" rel="stylesheet">
<style type="text/css">
	.input-datetime {text-align: center;}
	span.counter {
	    font-weight: bold;
	    background: white;
	    border-radius: 15%;
	    padding: 2px 4px;
	    color: #000;
	}
</style>
<div class="container-fluid">
	<?php
		$now = strtotime($tanggal);
		$tomorrow = date( 'Y-m-d', strtotime("+1 day", $now));
		$yesterday = date( 'Y-m-d', strtotime("-1 day", $now));
	?>
	<h1 class="text-center"><a href="<?php echo site_url('batch_antrol') .'/'. $yesterday; ?>" class="btn btn-warning" target="_blank"><<< H-1</a> Kunjungan tanggal <?php echo $tanggal ?> <a href="<?php echo site_url('batch_antrol') .'/'. $tomorrow; ?>" class="btn btn-warning" target="_blank">H+1 >>></a></h1>
	<div class="row-fluid">
		<div class="span12" style="margin-top:2em">
			<h2>List kode booking di server BPJS</h2>
			<table id="tabelKodeBooking" class="table">
				<thead>
					<tr>
						<th>Kode Booking</th>
						<th>No. RM</th>
						<th>No. Peserta</th>
						<th>Poli</th>
						<th>Sumber</th>
						<th>Dokter</th>
						<th>Tanggal</th>
						<th>Status</th>
					</tr>
				</thead>
				<tbody>
					<?php
						$belum_selesai = $sedang_dilayani = $batal_komplit = $belum_selesai_komplit = $sedang_dilayani_komplit = $selesai_dilayani_komplit = array();
						if (!empty($kodebooking)) {
							foreach ($kodebooking as $kbkey => $kbval) {
								echo '<tr>';
									echo '<td>'.$kbval->kodebooking.'</td>';
									echo '<td>'.$kbval->norekammedis.'</td>';
									echo '<td>'.$kbval->nokapst.'</td>';
									echo '<td>'.$kbval->kodepoli.'</td>';
									echo '<td>'.$kbval->sumberdata.'</td>';
									echo '<td>'.$kbval->kodedokter.'</td>';
									echo '<td>'.$kbval->tanggal.'</td>';
									echo '<td>'.$kbval->status.'</td>';
								echo '</tr>';

								if ($kbval->status == 'Belum dilayani') {
									$belum_selesai[] = $kbval->kodebooking;
									$belum_selesai_komplit[] = $kbval;
								}
								
								if ($kbval->status == 'Selesai dilayani') {
									$selesai_dilayani_komplit[] = $kbval;
								}
								
								if ($kbval->status == 'Sedang dilayani') {
									$sedang_dilayani[] = $kbval->kodebooking;
									$sedang_dilayani_komplit[] = $kbval;
								}
								
								if ($kbval->status == 'Batal') {
									$batal_komplit[] = $kbval;
								}
							}
						}
					?>
				</tbody>
			</table>
		</div>
	</div>
	<div style="text-align:center">
		<h4>Selesai dilayani : <?php echo count($selesai_dilayani_komplit); ?></h4>
		<h4>Sedang dilayani : <?php echo count($sedang_dilayani_komplit); ?></h4>
		<h4>Belum dilayani : <?php echo count($belum_selesai_komplit); ?></h4>
		<h4>Batal : <?php echo count($batal_komplit); ?></h4>
		<button class="btn btn-info" onclick="recursive_create(sedang_dilayani,$(this),'sedang')">Batch Task ID Kodebooking Sedang Dilayani <i class="fa fa-lg fa-cog button-loading" id="icon_loading_batch_sedang_dilayani"></i> <span class="counter" id="counter_batch_kodebooking_sedang_dilayani">0</span></button>
		<button class="btn btn-primary" onclick="recursive_create(belum_selesai,$(this),'belum')">Batch Task ID Kodebooking Belum Dilayani <i class="fa fa-lg fa-cog button-loading" id="icon_loading_batch_belum_dilayani"></i> <span class="counter" id="counter_batch_kodebooking_belum_dilayani">0</span></button>
	</div>
	<div style="display:flex;justify-content: center;">
		
	<div style="display: flex;justify-content: center;flex-direction: column;">
	<h3>Kode Task Id :</h3>
	<ul>
		<li>1 (mulai waktu tunggu admisi)</li>
		<li>2 (akhir waktu tunggu admisi/mulai waktu layan admisi)</li>
		<li>3 (akhir waktu layan admisi/mulai waktu tunggu poli)</li>
		<li>4 (akhir waktu tunggu poli/mulai waktu layan poli) </li>
		<li>5 (akhir waktu layan poli/mulai waktu tunggu farmasi)</li>
		<li>6 (akhir waktu tunggu farmasi/mulai waktu layan farmasi membuat obat)</li>
		<li>7 (akhir waktu obat selesai dibuat)</li>
		<li>99 (tidak hadir/batal)</li>
	</ul>
	</div>
	</div>
	<div class="row-fluid">
		<div class="span12" style="margin-top:2em">
			<h2>List kode booking belum dilayani di server BPJS</h2>
			<table id="tabelKodeBookingBelumSelesai" class="table">
				<thead>
					<tr>
						<th>Kode Booking</th>
						<th>No. RM</th>
						<th>No. Peserta</th>
						<th>Tanggal</th>
						<th>Status</th>
						<!-- <th>Task 1</th> -->
						<!-- <th>Task 2</th> -->
						<th>Task 3</th>
						<th>Task 4<br><button class="btn btn-success" onclick="$('#tabelKodeBookingBelumSelesai .btn-send-task-id-4').click()">Lengkapi</button></th>
						<th>Task 5<br><button class="btn btn-success" onclick="$('#tabelKodeBookingBelumSelesai .btn-send-task-id-5').click()">Lengkapi</button></th>
						<th>Task 6</th>
						<th>Task 7</th>
						<th>Task 99</th>
						<th>Aksi <button class="btn btn-info" onclick="$('.btn-get-task-id-belum').click()">Get Task Id</button><button class="btn btn-success" onclick="$('.btn-lengkapi-belum').click()">Lengkapi</button></th>
					</tr>
				</thead>
				<tbody>
					<?php
						if (!empty($belum_selesai_komplit)) {
							foreach ($belum_selesai_komplit as $bskkey => $bskval) {
								echo '<tr>';
									echo '<td>'.$bskval->kodebooking.'</td>';
									echo '<td>'.$bskval->norekammedis.'</td>';
									echo '<td>'.$bskval->nokapst.'</td>';
									echo '<td>'.$bskval->tanggal.'</td>';
									echo '<td>BPJS : '.$bskval->status.'<span class="status-'.$bskval->kodebooking.'"></span></td>';
									// echo '<td class="'.$bskval->kodebooking.'-task-1"></td>';
									// echo '<td class="'.$bskval->kodebooking.'-task-2"></td>';
									echo '<td class="'.$bskval->kodebooking.'-task-3"></td>';
									echo '<td class="'.$bskval->kodebooking.'-task-4"></td>';
									echo '<td class="'.$bskval->kodebooking.'-task-5"></td>';
									echo '<td class="'.$bskval->kodebooking.'-task-6"></td>';
									echo '<td class="'.$bskval->kodebooking.'-task-7"></td>';
									echo '<td class="'.$bskval->kodebooking.'-task-99"></td>';
									echo '<td><button type="button" class="btn btn-info btn-get-task-id-belum" onclick="cekTaskIdBPJS(\''.$bskval->kodebooking.'\')"><i class="fa fa-lg fa-refresh icon-'.$bskval->kodebooking.'"></i> Get Task Id</button>';
									echo '<button class="btn btn-success btn-lengkapi-belum" onclick="single_create(\''.$bskval->kodebooking.'\')"><i class="fa fa-lg fa-refresh icon-lengkapi-'.$bskval->kodebooking.'"></i> Lengkapi</button></td>';
								echo '</tr>';
							}
						}
					?>
				</tbody>
			</table>
		</div>
	</div>
	<div class="row-fluid">
		<div class="span12" style="margin-top:2em">
			<h2>List kode booking sedang dilayani di server BPJS</h2>
			<table id="tabelKodeBookingSedangDilayani" class="table">
				<thead>
					<tr>
						<th>Kode Booking</th>
						<th>No. RM</th>
						<th>No. Peserta</th>
						<th>Tanggal</th>
						<th>Status</th>
						<!-- <th>Task 1</th> -->
						<!-- <th>Task 2</th> -->
						<th>Task 3</th>
						<th>Task 4<br><button class="btn btn-success" onclick="$('#tabelKodeBookingSedangDilayani .btn-send-task-id-4').click()">Lengkapi</button></th>
						<th>Task 5<br><button class="btn btn-success" onclick="$('#tabelKodeBookingSedangDilayani .btn-send-task-id-5').click()">Lengkapi</button></th>
						<th>Task 6</th>
						<th>Task 7</th>
						<th>Aksi <button class="btn btn-info" onclick="$('.btn-get-task-id-sedang').click()">Get Task Id</button><button class="btn btn-success" onclick="$('.btn-lengkapi-sedang').click()">Lengkapi</button></th>
					</tr>
				</thead>
				<tbody>
					<?php
						if (!empty($sedang_dilayani_komplit)) {
							foreach ($sedang_dilayani_komplit as $sdkkey => $sdkval) {
								echo '<tr>';
									echo '<td>'.$sdkval->kodebooking.'</td>';
									echo '<td>'.$sdkval->norekammedis.'</td>';
									echo '<td>'.$sdkval->nokapst.'</td>';
									echo '<td>'.$sdkval->tanggal.'</td>';
									echo '<td>BPJS : '.$sdkval->status.'<span class="status-'.$sdkval->kodebooking.'"></span></td>';
									// echo '<td class="'.$sdkval->kodebooking.'-task-1"></td>';
									// echo '<td class="'.$sdkval->kodebooking.'-task-2"></td>';
									echo '<td class="'.$sdkval->kodebooking.'-task-3"></td>';
									echo '<td class="'.$sdkval->kodebooking.'-task-4"></td>';
									echo '<td class="'.$sdkval->kodebooking.'-task-5"></td>';
									echo '<td class="'.$sdkval->kodebooking.'-task-6"></td>';
									echo '<td class="'.$sdkval->kodebooking.'-task-7"></td>';
									echo '<td><button type="button" class="btn btn-info  btn-get-task-id-sedang" onclick="cekTaskIdBPJS(\''.$sdkval->kodebooking.'\')"><i class="fa fa-lg fa-refresh icon-'.$sdkval->kodebooking.'"></i> Get Task Id</button>';
									echo '<button class="btn btn-success btn-lengkapi-sedang" onclick="single_create(\''.$sdkval->kodebooking.'\')"><i class="fa fa-lg fa-refresh icon-lengkapi-'.$sdkval->kodebooking.'"></i> Lengkapi</button></td>';
								echo '</tr>';
							}
						}
					?>
				</tbody>
			</table>
		</div>
	</div>
	<div style="min-height:20vw"></div>
</div>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.inputmask.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.inputmask.date.extensions.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootbox.v4.min.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/moment.js"></script>
<script type="text/javascript">
	$(function() {
		$('#tabelKodeBooking').DataTable();
		$('#tabelKodeBookingBelumSelesai').DataTable({"pageLength": 100, columnDefs: [{ orderable: false, targets: [6,7,11] }]});
		$('#tabelKodeBookingSedangDilayani').DataTable({"pageLength": 100, columnDefs: [{ orderable: false, targets: [6,7,10] }]});
	});

	var counter_sedang_dilayani = counter_belum_dilayani = 0;
	var belum_selesai = <?php echo json_encode($belum_selesai); ?>;
	var sedang_dilayani = <?php echo json_encode($sedang_dilayani); ?>;

	function cekTaskIdBPJS(kodebooking){
		$('.icon-'+kodebooking).addClass('fa-spin');
		$.ajax({
			url: "<?php echo site_url('api/antrol/get_task_id_bpjs') ?>",
			type: 'post',
			dataType: 'json',
			data: {kodebooking:kodebooking}
		})
		.done(function(response) {
			if (response.status == 1) {
				arr_terkirim = [];
				last_datetime = '';
				if (response.data != null) {
					$.each( response.data, function( key, val ) {
						$('.'+kodebooking+'-task-'+val.taskid).html(val.wakturs);
						arr_terkirim.push(val.taskid);
						last_datetime = val.wakturs;
					});
					if ($.inArray(99, arr_terkirim) == -1) { //jika tidak ada taskid 99
						var onemin_fromlastdatetime = moment.utc(last_datetime.split(" ")[1],'HH:mm:ss').add(1,'minutes').format('HH:mm:ss');

						if($.inArray(3, arr_terkirim) == -1){
							$('.'+kodebooking+'-task-3').html('<input type="text" class="form-control inputmask input-datetime" data-inputmask="\'alias\': \'hh:mm:ss\'" type="text" placeholder="hh:mm:ss" value="'+onemin_fromlastdatetime+'"><button class="btn btn-success" onclick="kirim_single_task_id(\''+kodebooking+'\',\'3\',\''+last_datetime.split(" ")[0]+'\',$(this))">Kirim Task 3</button><span class="respon-'+kodebooking+'-task-3"></span>');
							$('.inputmask').inputmask();
						}
						if($.inArray(4, arr_terkirim) == -1){
							$('.'+kodebooking+'-task-4').html('<input type="text" class="form-control inputmask input-datetime" data-inputmask="\'alias\': \'hh:mm:ss\'" type="text" placeholder="hh:mm:ss" value="'+onemin_fromlastdatetime+'"><button class="btn btn-success btn-send-task-id-4" onclick="kirim_single_task_id(\''+kodebooking+'\',\'4\',\''+last_datetime.split(" ")[0]+'\',$(this))">Kirim Task 4</button><span class="respon-'+kodebooking+'-task-4"></span>');
							$('.inputmask').inputmask();
						}
						if($.inArray(5, arr_terkirim) == -1){
							onemin_fromlastdatetime = moment.utc(last_datetime.split(" ")[1],'HH:mm:ss').add(10,'minutes').format('HH:mm:ss');
							$('.'+kodebooking+'-task-5').html('<input type="text" class="form-control inputmask input-datetime" data-inputmask="\'alias\': \'hh:mm:ss\'" type="text" placeholder="hh:mm:ss" value="'+onemin_fromlastdatetime+'"><button class="btn btn-success btn-send-task-id-5" onclick="kirim_single_task_id(\''+kodebooking+'\',\'5\',\''+last_datetime.split(" ")[0]+'\',$(this))">Kirim Task 5</button><span class="respon-'+kodebooking+'-task-5"></span>');
							$('.inputmask').inputmask();
						}
					}
					if($.inArray(5, arr_terkirim) == -1){
						if($.inArray(3, arr_terkirim) !== -1){
							html = '<button class="btn btn-danger" onclick="batal_antrean_99(\''+kodebooking+'\',\''+last_datetime+'\')">Batalkan (99)</button>';
							$('.'+kodebooking+'-task-99').html(html);
						}
					}
				} else {
					html = '<button class="btn btn-danger btn-batal-kodebooking batal-'+kodebooking+'" onclick="batal_kodebooking(\''+kodebooking+'\')"><i class="fa fa-lg fa-refresh icon-batal-'+kodebooking+'"></i> Batalkan Kodebooking</button>';
					$('.'+kodebooking+'-task-99').html(html);
					$('.'+kodebooking+'-task-1').html('-');
					$('.'+kodebooking+'-task-2').html('-');
					$('.'+kodebooking+'-task-3').html('-');
					$('.'+kodebooking+'-task-4').html('-');
					$('.'+kodebooking+'-task-5').html('-');
					$('.'+kodebooking+'-task-6').html('-');
					$('.'+kodebooking+'-task-7').html('-');	
				}
				$.ajax({
					url: "<?php echo site_url('api/antrol/get_task_id') ?>",
					type: 'post',
					dataType: 'json',
					data: {kodebooking:kodebooking}
				})
				.done(function(respon) {
					$('.status-'+kodebooking).html('<br>SIMRS : '+respon.status_kunjungan_simrs);
				})
				.fail(function(jqXHR, textStatus) {
			
				})
				.always(function() {

				});
			}
		})
		.fail(function(jqXHR, textStatus) {
			
		})
		.always(function() {
			$('.icon-'+kodebooking).removeClass('fa-spin');
			$('.icon-lengkapi-'+kodebooking).removeClass('fa-spin');
		});
	}

	function kirim_single_task_id(kodebooking,task_id,date,element) {
		var time = $(element).parent().find('input').val();
		var year = date.split("-")[2];
		var month = Number(date.split("-")[1]) - 1;
		var day = date.split("-")[0];
		var hour = time.split(":")[0];
		var min = time.split(":")[1];
		var sec = time.split(":")[2];

		var date_task_id  = new Date(year, month, day, hour, min, sec, 0);
		var timestamp_task_id = date_task_id.getTime();

		$.ajax({
			url: "<?php echo site_url('api/antrol/update_antrian') ?>",
			type: 'post',
			dataType: 'json',
			data: {
				kode_booking : kodebooking,
				task_id : task_id,
				waktu : timestamp_task_id,
				timeout : 60,
				fungsi_client : 'batch update taskid #'+timestamp_task_id+' <?php echo date('Y-m-d H:i:s') ?>',
			}
		})
		.done(function(response) {
			if (response.data) {
				if (typeof response.data.metadata !== 'undefined') {
					$('.respon-'+kodebooking+'-task-'+task_id).html(response.data.metadata.message);
				}
			}
		})
		.fail(function(jqXHR, textStatus) {
			
		})
		.always(function() {

		});
	}

	function batal_kodebooking(kodebooking) {
		$('.icon-batal-'+kodebooking).addClass('fa-spin');
		$.ajax({
			url: "<?php echo site_url('api/antrol/batal_antrian') ?>",
			type: 'post',
			dataType: 'json',
			data: {
				kodebooking : kodebooking,
				keterangan : 'Pasien tidak datang',
			}
		})
		.done(function(response) {
			cekTaskIdBPJS(kodebooking);
			$('.batal-'+kodebooking).prop('disabled',true);
		})
		.fail(function(jqXHR, textStatus) {
			
		})
		.always(function() {
			$('.icon-batal-'+kodebooking).removeClass('fa-spin');
		});
	}

	function batal_antrean_99(kodebooking, last_datetime) {
		if (last_datetime != '') {
			var date = last_datetime.split(" ")[0];
			var time = last_datetime.split(" ")[1];
			var year = date.split("-")[2];
			var month = Number(date.split("-")[1]) - 1;
			var day = date.split("-")[0];
			var hour = time.split(":")[0];
			var min = time.split(":")[1];
			var sec = time.split(":")[2];

			var date_99  = new Date(year, month, day, hour, min, sec, 0);
			var timestamp_99 = date_99.getTime();

			bootbox.confirm('Batalkan kodebooking <b>'+kodebooking+'</b>?', function(result) {
				$.ajax({
					url: "<?php echo site_url('api/antrol/update_antrian') ?>",
					type: 'post',
					dataType: 'json',
					data: {
						kode_booking : kodebooking,
						task_id : 99,
						waktu : timestamp_99,
						timeout : 60,
						fungsi_client : 'batch update taskid #99 <?php echo date('Y-m-d H:i:s') ?>',
					}
				})
				.done(function(response) {
					$('.'+kodebooking+'-task-99').html(timestamp_99);
				})
				.fail(function(jqXHR, textStatus) {
					
				})
				.always(function() {

				});				
			});
		} else {
			alert('Timestamp 99 kosong untuk kodebooking '+kodebooking);
		}
	}

	function recursive_create(data,element='',status=''){
		if (data.length > 0) {
			if (element) {
				$(element).find('.button-loading').addClass('fa-spin');
			}
			$.ajax({
				url: "<?php echo site_url('api/antrol/get_task_id') ?>",
				type: 'post',
				dataType: 'json',
				data: {kodebooking:data[0]}
			})
			.done(function(list) {
				if (status == 'sedang') {
					counter_sedang_dilayani++;
					$('#counter_batch_kodebooking_sedang_dilayani').html(counter_sedang_dilayani);
				} else if (status == 'belum') {
					counter_belum_dilayani++;
					$('#counter_batch_kodebooking_belum_dilayani').html(counter_belum_dilayani);
				}
				if (list.status == 1) {
					$('.status-'+data[0]).html('<br>SIMRS : '+list.status_kunjungan_simrs);
					var current_kode_booking = list.kode_booking;
					var timestamp_3 = list.timestamp_3;
					var timestamp_4 = list.timestamp_4;
					var timestamp_5 = list.timestamp_5;
					var timestamp_6 = list.timestamp_6;
					var timestamp_7 = list.timestamp_7;

					$.ajax({
						url: "<?php echo site_url('api/antrol/update_antrian') ?>",
						type: 'post',
						dataType: 'json',
						data: {
							kode_booking : current_kode_booking,
							task_id : 3,
							waktu : timestamp_3,
							timeout : 60,
							fungsi_client : 'batch update taskid #3 <?php echo date('Y-m-d H:i:s') ?>',
						}
					})
					.done(function(response) {

					})
					.fail(function(jqXHR, textStatus) {
						
					})
					.always(function() {
						$.ajax({
							url: "<?php echo site_url('api/antrol/update_antrian') ?>",
							type: 'post',
							dataType: 'json',
							data: {
								kode_booking : current_kode_booking,
								task_id : 4,
								waktu : timestamp_4,
								timeout : 60,
								fungsi_client : 'batch update taskid #4 <?php echo date('Y-m-d H:i:s') ?>',
							}
						})
						.done(function(response) {

						})
						.fail(function(jqXHR, textStatus) {
							
						})
						.always(function() {
							$.ajax({
								url: "<?php echo site_url('api/antrol/update_antrian') ?>",
								type: 'post',
								dataType: 'json',
								data: {
									kode_booking : current_kode_booking,
									task_id : 5,
									waktu : timestamp_5,
									timeout : 60,
									fungsi_client : 'batch update taskid #5 <?php echo date('Y-m-d H:i:s') ?>',
								}
							})
							.done(function(response) {

							})
							.fail(function(jqXHR, textStatus) {
								
							})
							.always(function() {
								if (timestamp_6 > 0) {
									$.ajax({
										url: "<?php echo site_url('api/antrol/update_antrian') ?>",
										type: 'post',
										dataType: 'json',
										data: {
											kode_booking : current_kode_booking,
											task_id : 6,
											waktu : timestamp_6,
											timeout : 60,
											fungsi_client : 'batch update taskid #6 <?php echo date('Y-m-d H:i:s') ?>',
										}
									})
									.done(function(response) {

									})
									.fail(function(jqXHR, textStatus) {
										
									})
									.always(function() {
										if (timestamp_7 > 0) {
											$.ajax({
												url: "<?php echo site_url('api/antrol/update_antrian') ?>",
												type: 'post',
												dataType: 'json',
												data: {
													kode_booking : current_kode_booking,
													task_id : 7,
													waktu : timestamp_7,
													timeout : 60,
													fungsi_client : 'batch update taskid #7 <?php echo date('Y-m-d H:i:s') ?>',
												}
											})
											.done(function(response) {

											})
											.fail(function(jqXHR, textStatus) {
												
											})
											.always(function() {									
												data.shift();
												if (element) {
													$(element).find('.button-loading').removeClass('fa-spin');
												}
												recursive_create(data,element,status)
											});
										} else {
											data.shift();
											if (element) {
												$(element).find('.button-loading').removeClass('fa-spin');
											}
											recursive_create(data,element,status)
										}
									});
								} else {
									data.shift();
									if (element) {
										$(element).find('.button-loading').removeClass('fa-spin');
									}
									recursive_create(data,element,status)
								}
							});
						});
					});
				} else {
					data.shift();
					if (data.length > 0) {
						recursive_create(data,element,status)
					}
				}
			})
			.fail(function(jqXHR, textStatus) {
				return false;
			})
			.always(function() {

			});
		}
	}

	function single_create(kodebooking){
		if (kodebooking) {
			$('.icon-lengkapi-'+kodebooking).addClass('fa-spin');
			$.ajax({
				url: "<?php echo site_url('api/antrol/get_task_id') ?>",
				type: 'post',
				dataType: 'json',
				data: {kodebooking:kodebooking}
			})
			.done(function(list) {
				if (list.status == 1) {
					$('.status-'+kodebooking).html('<br>SIMRS : '+list.status_kunjungan_simrs);
					var current_kode_booking = list.kode_booking;
					var timestamp_3 = list.timestamp_3;
					var timestamp_4 = list.timestamp_4;
					var timestamp_5 = list.timestamp_5;
					var timestamp_6 = list.timestamp_6;
					var timestamp_7 = list.timestamp_7;

					$.ajax({
						url: "<?php echo site_url('api/antrol/update_antrian') ?>",
						type: 'post',
						dataType: 'json',
						data: {
							kode_booking : current_kode_booking,
							task_id : 3,
							waktu : timestamp_3,
							timeout : 60,
							fungsi_client : 'batch update taskid #3 <?php echo date('Y-m-d H:i:s') ?>',
						}
					})
					.done(function(response) {

					})
					.fail(function(jqXHR, textStatus) {
						
					})
					.always(function() {
						$.ajax({
							url: "<?php echo site_url('api/antrol/update_antrian') ?>",
							type: 'post',
							dataType: 'json',
							data: {
								kode_booking : current_kode_booking,
								task_id : 4,
								waktu : timestamp_4,
								timeout : 60,
								fungsi_client : 'batch update taskid #4 <?php echo date('Y-m-d H:i:s') ?>',
							}
						})
						.done(function(response) {
							if (response.data) {
								if (typeof response.data.metadata !== 'undefined') {
									if (response.data.metadata.code != '200') {
										$('.respon-'+current_kode_booking+'-task-4').html(response.data.metadata.message);
									}
								}
							}
						})
						.fail(function(jqXHR, textStatus) {
							
						})
						.always(function() {
							$.ajax({
								url: "<?php echo site_url('api/antrol/update_antrian') ?>",
								type: 'post',
								dataType: 'json',
								data: {
									kode_booking : current_kode_booking,
									task_id : 5,
									waktu : timestamp_5,
									timeout : 60,
									fungsi_client : 'batch update taskid #5 <?php echo date('Y-m-d H:i:s') ?>',
								}
							})
							.done(function(response) {
								if (response.data) {
									if (typeof response.data.metadata !== 'undefined') {
										if (response.data.metadata.code != '200') {
											$('.respon-'+current_kode_booking+'-task-5').html(response.data.metadata.message);
										}
									}
								}
							})
							.fail(function(jqXHR, textStatus) {
								
							})
							.always(function() {
								if (timestamp_6 > 0) {
									$.ajax({
										url: "<?php echo site_url('api/antrol/update_antrian') ?>",
										type: 'post',
										dataType: 'json',
										data: {
											kode_booking : current_kode_booking,
											task_id : 6,
											waktu : timestamp_6,
											timeout : 60,
											fungsi_client : 'batch update taskid #6 <?php echo date('Y-m-d H:i:s') ?>',
										}
									})
									.done(function(response) {

									})
									.fail(function(jqXHR, textStatus) {
										
									})
									.always(function() {
										if (timestamp_7 > 0) {
											$.ajax({
												url: "<?php echo site_url('api/antrol/update_antrian') ?>",
												type: 'post',
												dataType: 'json',
												data: {
													kode_booking : current_kode_booking,
													task_id : 7,
													waktu : timestamp_7,
													timeout : 60,
													fungsi_client : 'batch update taskid #7 <?php echo date('Y-m-d H:i:s') ?>',
												}
											})
											.done(function(response) {

											})
											.fail(function(jqXHR, textStatus) {
												
											})
											.always(function() {
												cekTaskIdBPJS(current_kode_booking);
												$('.icon-lengkapi-'+kodebooking).removeClass('fa-spin');
											});
										} else {
											cekTaskIdBPJS(current_kode_booking);
											$('.icon-lengkapi-'+kodebooking).removeClass('fa-spin');
										}
									});
								} else {
									cekTaskIdBPJS(current_kode_booking);
									$('.icon-lengkapi-'+kodebooking).removeClass('fa-spin');
								}
							});
						});
					});
				} else {
					$('.status-'+kodebooking).html('<br>SIMRS : '+list.status_kunjungan_simrs);
					$('.'+kodebooking+'-task-1').html('-');
					$('.'+kodebooking+'-task-2').html('-');
					$('.'+kodebooking+'-task-3').html('-');
					$('.'+kodebooking+'-task-4').html('-');
					$('.'+kodebooking+'-task-5').html('-');
					$('.'+kodebooking+'-task-6').html('-');
					$('.'+kodebooking+'-task-7').html('-');
					html = '<button class="btn btn-danger btn-batal-kodebooking batal-'+kodebooking+'" onclick="batal_kodebooking(\''+kodebooking+'\')"><i class="fa fa-lg fa-refresh icon-batal-'+kodebooking+'"></i> Batalkan Kodebooking</button>';
					$('.'+kodebooking+'-task-99').html(html);
					$('.icon-lengkapi-'+kodebooking).removeClass('fa-spin');
				}
			})
			.fail(function(jqXHR, textStatus) {
				return false;
			})
			.always(function() {
				
			});
		}
	}
</script>