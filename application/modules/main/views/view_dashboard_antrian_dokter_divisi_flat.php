
<style type="text/css">
/*.current-antrian { margin: 10px 0px 0px; padding: .1em; font-size: 10em; font-size: 10vw; font-weight: bold; background: #fff; color: #1B5E20; line-height: 0.5em; text-align: center;}*/
</style>

<style type="text/css">
	#jamDigital { font-family: 'Verdana', serif; font-size: 3.5rem; font-size: 3.5vw; text-align: center; font-weight: bold; position: fixed; bottom: 50px; right: 50px; bottom: 2vw; right: 2vw; opacity: 0.2; pointer-events: none; }
	#countdownAntrian { position: absolute; top: 112px;}

	.antrian-containter{
		margin-left: 10px; 
		margin-right: 10px; 
		margin-top: 0px;
		height: calc(100% - 150px);
	}

	.antrian-content{
		margin-top: 10px;
		height: 12.0em;
		border: 5px solid green;
		border-radius: 2em;
		position: relative;
		margin-bottom: 10px;
	}

	.antrian-content-info{

	}

	.antrian-content-number{
		border: 5px solid #1b5e20;
		border-radius: 0.2em;
		padding: 0.1em;
		font-size: 10.0em;
		font-weight: bold;
		background: #fff;
		color: #1B5E20;
		line-height: 0.9em;
		text-align: center;
		height: 1.3em;
		margin-top: -0.1em;
		position: absolute;
		right: -5px;
	}

	.antrian-content-number-detail{
	}

	.antrian-ulang{
		width: 49%; 
		float: left;
		color: #ff8a00;
	}
	.antrian-terakhir{
		width: 49%; 
		float: right;
	}

	.antrian-label{
		font-size: 16px; margin-top: 0px; font-weight: bold;
	}

	.blink {
		color: red; 
		animation:blink 1.5s linear infinite alternate 1.5s;
	}

	@keyframes blink {
		60% {color:black;
		}
		75% {
			color:red;
		}
		100% {
			color:black;
		}
	}

	.antrian-content-info-dokter{
		font-size: 1.5em;
		font-weight: bold;
		text-align: center; 
		margin: auto;
		display: inline-block; 
		width: 100%;
	}

	.antrian-content-info-devisi{
		font-size: 1.5em;
		font-weight: bold;
		text-align: center; 
		margin: auto;
		display: inline-block; 
		width: 100%;
		border-bottom: 5px solid #ed9268
	}

	.antrian-content-info-foto{
		font-size: 1em;
		font-weight: bold;
		text-align: left; 
		margin: auto;
		display: inline-block;
		margin-top: 0.5em;
	}

	.antrian-content-info-ruang{
		font-size: 1.7em;
		font-weight: bold;
		text-align: center; 
		margin: auto;
		display: inline-block;
/*		margin-top: 0.5em;*/
}

</style>

<link href="<?php echo base_url() ?>assets/css/select2-403.min.css" rel="stylesheet">
<link href="<?php echo base_url() ?>assets/css/select2-403-bootstrap3.css" rel="stylesheet">
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/select2-403.full.min.js"></script>'

<template id="rowSettingDashboardAntrianPoli">
	<tr id="rowId">
		<td>
			<select class="input-group inputSettingPoli">
				<option value="">Pilih Poli</option>
				<?php
				if(!empty($optionsPoli)){
					foreach ($optionsPoli as $key => $value) {
						?>
						<option value="<?php echo $value->MINS_KODE; ?>"><?php echo $value->MINS_NAMA; ?></option>
						<?php
					}
				}
				?>	
			</select>
		</td>
		<td>
			<select class="input-group inputSettingDivisi">
				<option value="">Pilih Divisi</option>
			</select>
		</td>
		<td>
			<select class="input-group inputSettingRuangPeriksa">
				<option value="">Pilih Ruang Periksa</option>
			</select>
		</td>
	</tr>
</template>

<div class="sound">
	<iframe src="<?php echo base_url('assets/sound/silence.ogg'); ?>" allow="autoplay" id="audioShadow" style="display: none;"></iframe>    
	<audio id="audioCallAntrian"><source src="<?php echo base_url('assets/sound/call_antrian.ogg'); ?>" type="audio/ogg" ></source></audio>
</div>

<div class="modal fade" id="modalSettingDashboardAntrianPoli" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<form>
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title">Pengaturan Dashboard</h4>
				</div>
				<div class="modal-body" style="min-height: 200px;">
					<table class="table table-bordered">
						<thead>
							<tr>
								<th>Poli</th>
								<th>Divisi</th>
								<th>Ruang</th>
							</tr>
						</thead>
						<tbody id="dataTableSettingDashboardAntrianPoli">
						</tbody>
					</table>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
					<button type="button" class="btn btn-primary">Terapkan</button>
				</div>
			</form>
		</div>
	</div>
</div>

<div id="countdownAntrian"></div>

<div class="row antrian-containter" id="antrian-containter">

	<?php if (!empty($kode_poli)): ?>

	<?php else: ?>
		<div class="text-center" style="width: 100%; padding: 5rem;">
			<h2>Kode Poli/Divisi belum diset.</h2>
			<h4>Format: /antrian_dokter_divisi/<em>&lt;kode_poli/kode_divisi/kode_ruang_periksa&gt;</em></h4>
			<h4>Multiple poli dapat dilakukan dengan menulis kode poli/divisi/ruang_periksa dengan dipisahkan tanda plus "+"</h4>
			<!-- <button type="button" class="btn btn-primary btn-md" data-toggle="modal" data-target="#modalSettingDashboardAntrianPoli">Pengaturan Dashboard</button> -->
		</div>
	<?php endif ?>
	<?php
	$jumlah = 0;
	for($i = 0; $i < $jumlah; $i++ ){
		?>
		<div class="col-lg-6">
			<div class="antrian-content" data-kode-dokter-divisi="" id="dokter_divisi_<?php echo $i;?>">
				<!-- <div class="col-lg-2 antrian-content-info" >
					<img src="http://simrs7.local/assets/img/foto_default.jpg" class="img-responsive img-circle" alt="" width="auto" height="auto" style="max-height: 140px;border: 0px solid #929f92;">
				</div> -->
				<div class="col-lg-7 antrian-content-info">
					<div style="float: left; width: 100px; background-color: blueviolet;">
						<!-- <img src="http://simrs7.local/assets/img/foto_default.jpg" class="img-responsive img-circle" alt="" width="auto" height="auto" style="max-width: 70;border: 0px solid #929f92;"> -->
						<img src="http://simetris.rss/api/antrian/get_foto/12704.png" class="img-responsive foto-profil-dokter" alt="" width="auto" height="auto" style="max-height: 140px;border: 0px solid #929f92; border-radius: 10px;">
					</div>
					<div style="float: right; width: 500px; background-color: yellow;">
						<div class="antrian-content-info-dokter">dr. AMANDA NUR SHINTA PERTIWI, Sp.M</div>
						<div class="antrian-content-info-devisi">
							Divisi : Endokrinologi
						</div>
						<div class="row-fluid">
							<div class="col-md-12 antrian-content-info-ruang">
								Kamar: <?php echo rand(10,99);?>
							</div>
						</div>
					</div>
					<div style="clear: both;"></div>
					
				</div>
				<div class="col-lg-5 antrian-content-number">
					<div class="antrian-content-number-detail antrian-ulang">
						<h3 class="antrian-label">ULANG</h3>
						<div class="antrian-content-number-val"><?php echo rand(0,50);?></div>
					</div>
					<div style="width: 3px; height: 100%; background-color: green; float: left;"></div>
					<div class="antrian-content-number-detail antrian-terakhir">
						<h3 class="antrian-label">TERAKHIR</h3>
						<div class="antrian-content-number-val"><?php echo rand(10,90);?></div>
					</div>
					<div style="clear: both;"></div>
				</div>
			</div>
		</div>
		<?php
	}
	?>
</div>

<div id="jamDigital">
</div>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.countdown360.js"></script> 

<?php if (!empty($kode_poli)): ?>
	<script>
	const cycle_interval = 30 * 1000; // per seribu detik
	const reload_page_interval = 300 * 1000; // per seribu detik
	// const reload_page_interval = 100 * 1000; // per seribu detik
	const enable_auto_cycle = true;
	const enable_auto_reload = true;
	const servertimeFlat = <?php echo time(); ?>;
	const visible_dokter = 10;
	var tgl = '<?php echo $tgl ?>';
	var nextidx = 0;

	var $countdownAntrian;
	var dataDokter = [];

	var dataAntrian = [];
	var lama_waktu_blink = 30;

	var audioCallAntrian = document.getElementById('audioCallAntrian');

	if (enable_auto_reload) {
		window.onload = setupRefresh;
	};

	function setupRefresh() {
		setTimeout(function() { window.location = window.location.href}, reload_page_interval);
	}

	function loadDokterHariIni() {
		gShowLoading('LOADING')
		$.ajax({
			url: "<?php echo site_url('api/antrian/load_dokter_per_divisi_ruang_pasien') ?>",
			type: 'GET',
			dataType: 'json',
			data: {
				tanggal: tgl,
				kode_poli: <?php echo json_encode($kode_poli) ?>,
				kode_divisi: <?php echo json_encode($kode_divisi) ?>,
				kode_ruang_periksa: <?php echo json_encode($kode_ruang_periksa) ?>,
			},
			cache: false,
		})
		.done(function(respon) {
			if (respon.status) {
				$container = $('#antrian-containter');
				$container.html('')
				if (Object.keys(respon.data).length) {
					dataDokter = respon.data;
					$.each(respon.data, function(i, val) {
						$slist = '<div class="col-lg-6">';
						$slist += '<div class="antrian-content" data-kode-dokter-divisi="'+val.KODE_DOKTER_DIVISI_RUANG+'" id="antrian_dokter_divisi_'+val.KODE_DOKTER_DIVISI_RUANG+'">';

						$slist += '<div class="col-lg-2 antrian-content-info" >';
						$slist += '<img src="http://simrs7.local/assets/img/foto_default.jpg" class="img-responsive foto-profil-dokter" alt="" width="auto" height="auto" style="max-height: 140px;border: 0px solid #929f92; border-radius: 10px;">';
						$slist += '</div>';
						$slist += '<div class="col-lg-5 antrian-content-info" >';
						$slist += '<div class="antrian-content-info-dokter">'+val.NAMA_DOKTER+'</div>';
						$slist += '<div class="antrian-content-info-devisi">Divisi : '+val.NAMA_DIVISI+'</div>';
						$slist += '<div class="row-fluid">';
						$slist += '<div class="col-md-12 antrian-content-info-ruang">Kamar : '+val.NAMA_RUANG+'</div>';
						$slist += '</div>';
						$slist += '</div>';
						$slist += '<div class="col-lg-5 antrian-content-number">';

						$slist += '<div class="antrian-content-number-detail antrian-ulang">';
						$slist += '<h3 class="antrian-label">ULANG</h3>';
						$slist += '<div class="antrian-content-number-val"></div>';
						$slist += '</div>';
						$slist += '<div style="width: 3px; height: 100%; background-color: green; float: left;"></div>';
						$slist += '<div class="antrian-content-number-detail antrian-terakhir">';
						$slist += '<h3 class="antrian-label">TERAKHIR</h3>';
						$slist += '<div class="antrian-content-number-val"></div>';
						$slist += '</div>';
						$slist += '<div style="clear: both;"></div>';

						$slist += '</div>';

						$slist += '</div>';
						$slist += '</div>';

						$container.append($slist);
						if(val.FILE_FOTO){
							let urlfoto = "<?php echo site_url('api/antrian/get_foto') ?>"+'/'+val.FILE_FOTO;
							$('#antrian-containter #antrian_dokter_divisi_'+val.KODE_DOKTER_DIVISI_RUANG+' .foto-profil-dokter').prop('src',urlfoto);
						}
					});
				} else {
				}
			};
		})
		.always(function(respon) {
			if (Object.keys(respon.data).length) {
				initCountdownAntrian();
				loadCurrentAntrianDokterAll();
			} else {
				bootbox.dialog({ message: '<div class="text-center"><h2>'+respon.msg+'</h2><br><h4>Halaman akan reload otomatis dalam <div id="reload_in" ></div> detik</h4></div>' })
				$("#reload_in").countdown360({
					radius: 20,
					strokeStyle: "#6f9832",
					fillStyle: "#88b04b",
					seconds: 60,
					label: false,
					fontColor: '#FFFFFF',
					autostart: true,
					smooth: true,
					onComplete: function () {
						window.location = window.location.href
					}
				})
			}
			gHideLoading()
		});
	}

	function loadCurrentAntrianDokterAll($auto, $kode_dokter_divisi) {
		if (dataDokter.length > 0) {
			$.ajax({
				url: "<?php echo site_url('api/antrian/load_current_antrian_dokter_divisi_ruang_ulang') ?>",
				type: 'GET',
				dataType: 'json',
				data: {
					tanggal: tgl,
					// kode_poli: <?php echo json_encode($kode_poli) ?>,
					kode_divisi: <?php echo json_encode($kode_poli) ?>,
					// kode_ruang_periksa: <?php echo json_encode($kode_ruang_periksa) ?>,
				},
				cache: false,
			})
			.done(function(respon) {
				if (respon.status) {
					if (respon.data) {
						dataAntrian = respon.data;

						$('#antrian-containter .antrian-content-info-ruang').removeClass('blink');
						$('#antrian-containter .antrian-content-number-val').removeClass('blink');
						$.each(respon.data, function(index, val) {
							let no_antrian = '';
							if(val.NO_URUT_DOKTER){
								no_antrian = val.NO_URUT_DOKTER;
							}
							let no_antrian_ulang = '';
							if(val.NO_URUT_DOKTER_ULANG){
								no_antrian_ulang = val.NO_URUT_DOKTER_ULANG;
							}
							if(!isNaN(no_antrian_ulang)){
								if(parseInt(no_antrian_ulang) >= parseInt(no_antrian)){
									no_antrian_ulang = '';
								}
							}
							$('#antrian-containter #antrian_dokter_divisi_'+index+' .antrian-ulang .antrian-content-number-val').text(no_antrian_ulang);
							$('#antrian-containter #antrian_dokter_divisi_'+index+' .antrian-terakhir .antrian-content-number-val').text(no_antrian);
							if($kode_dokter_divisi == index){
								$('#antrian-containter #antrian_dokter_divisi_'+index+' .antrian-content-info-ruang').addClass('blink');
								if(!isNaN(val.JARAK_WAKTU_PANGGIL)){
									if(parseInt(val.JARAK_WAKTU_PANGGIL) <= lama_waktu_blink){
										// $('#antrian-containter #antrian_dokter_divisi_'+index+' .antrian-content-info-ruang').addClass('blink');
										$('#antrian-containter #antrian_dokter_divisi_'+index+' .antrian-terakhir .antrian-content-number-val').addClass('blink');
									}
								}
								if(!isNaN(val.JARAK_WAKTU_PANGGIL_ULANG)){
									if(parseInt(val.JARAK_WAKTU_PANGGIL_ULANG) <= lama_waktu_blink){
										// $('#antrian-containter #antrian_dokter_divisi_'+index+' .antrian-content-info-ruang').addClass('blink');
										$('#antrian-containter #antrian_dokter_divisi_'+index+' .antrian-ulang .antrian-content-number-val').addClass('blink');
									}
								}
								// $('#antrian-containter #antrian_dokter_divisi_'+index+' .antrian-content-info-ruang').addClass('blink');
								// $('#antrian-containter #antrian_dokter_divisi_'+index+' .antrian-terakhir .antrian-content-number-val').addClass('blink');
								audioCallAntrian.pause();
								audioCallAntrian.currentTime = 0;
								audioCallAntrian.load(); // penting
								audioCallAntrian.play();
								console.log('play sound');
							}else{
								if(!isNaN(val.JARAK_WAKTU_PANGGIL)){
									if(parseInt(val.JARAK_WAKTU_PANGGIL) <= lama_waktu_blink){
										$('#antrian-containter #antrian_dokter_divisi_'+index+' .antrian-content-info-ruang').addClass('blink');
										$('#antrian-containter #antrian_dokter_divisi_'+index+' .antrian-terakhir .antrian-content-number-val').addClass('blink');
									}
								}
								if(!isNaN(val.JARAK_WAKTU_PANGGIL_ULANG)){
									if(parseInt(val.JARAK_WAKTU_PANGGIL_ULANG) <= lama_waktu_blink){
										$('#antrian-containter #antrian_dokter_divisi_'+index+' .antrian-content-info-ruang').addClass('blink');
										$('#antrian-containter #antrian_dokter_divisi_'+index+' .antrian-ulang .antrian-content-number-val').addClass('blink');
									}
								}
								console.log('just blink');
							}
						})
					}
				};
			})
			.always(function() {
				if ($countdownAntrian) {
					if($auto){
						$countdownAntrian.stop();
						$countdownAntrian.start();
					}else{
						$countdownAntrian.start();
					}
				}
			});
		} else {
		}
	}

	function initCountdownAntrian() {
		if (enable_auto_cycle) {
			$countdownAntrian = $("#countdownAntrian").countdown360({
				radius: 10,
				strokeStyle: "#6f9832",
				fillStyle: "#88b04b",
				seconds: cycle_interval/1000,
				label: false,
				fontColor: '#FFFFFF',
				autostart: false,
				smooth: true,
				onComplete: function () {
					loadCurrentAntrianDokterAll();
				}
			})
		}
	}

	$(document).ready(function() {
		// $('#header-judul-alt').html('<?php echo !empty($judul_alt)?$judul_alt:'';?>');
		// $('#header-subjudul-alt').html('<?php echo !empty($subjudul_alt)?$subjudul_alt:'';?>');
		// initCountdown()
		loadDokterHariIni();
		$("#jamDigital").clock({"calendar":"false","format":"24","langSet":"simrs","timestamp":(servertimeFlat*1000)})
	});
</script>
<?php endif ?>

<script type="text/javascript">
	var webSocket = null;

	$(document).ready(function() {
		openSocket();
	});
	
	function openSocket(){
		<?php 
		
		$wssoket = WEBSOCKET_SERVER.'/antrian/112233/push-info';

		if (!empty($wssoket)){
			?>
			if (location.protocol) {
				// Ensures only one connection is open at a time
				if(webSocket !== null && webSocket.readyState !== WebSocket.CLOSED){
					return;
				}

				if (webSocket) {
					webSocket.close(3001);
				} else {
					// Create a new instance of the websocket
					//webSocket = new WebSocket("<?php echo $wssoket; ?>/<?php echo 'arifb'; ?>/<?php echo '123'; ?>/push-info","push-info");
					webSocket = new WebSocket("<?php echo $wssoket; ?>","push-info");

					webSocket.onopen = function(event){
						console.log("Websocket connection opened");
						if(event.data === undefined)
							return;
						writeResponse(event.data);
					};

					webSocket.onmessage = function(event){
						writeResponse(event.data);
					};

					webSocket.onclose = function(event){
						if (event.code == 3001) {
							console.log('Websocket connection closed');
						} else {
							console.log('Websocket connection error');
						}
						webSocket = null;
					};
				}
			} else {
				console.log("Websocket doesn't support https yet.");
			}
		<?php }else { ?>
			console.log('Websocket connection disabled');
		<?php } ?>
	}

	function closeSocket(){
		webSocket.close();
	}

	function writeResponse(response){
		if (response != 0 && response.length > 0) {
			response = $.parseJSON(response);
			if (typeof response.method !== 'undefined' && response.method == 'antrian_poli') {
				console.log(response);
				if(response.kode_dokter_divisi_ruang){
					loadCurrentAntrianDokterAll(1, response.kode_dokter_divisi_ruang);
				}else{
					loadCurrentAntrianDokterAll(1, response.kode_dokter_divisi);	
				}
			}
			openSocket();
		}
	}
</script>

<script>
	
	function loadOptionDivisi($idRow) {
		$('#'+$idRow+' .inputSettingDivisi').select2("destroy");
		let poli = $('#'+$idRow+' .inputSettingPoli').val();
		if(poli){
			$.ajax({
				url: "<?php echo site_url('api/antrian/load_options_divisi_by_poli') ?>",
				type: 'GET',
				dataType: 'json',
				data: {
					poli: poli
				},
				cache: false,
			})
			.done(function(respon) {
				if (respon.data) {
					$('#'+$idRow+' .inputSettingDivisi').html(respon.data);
				};
			})
			.always(function(respon) {
			});
		}else{
			$('#'+$idRow+' .inputSettingDivisi').html('<option value="">Pilih Poli</option>');
		}
		
		$('#'+$idRow+' .inputSettingDivisi').select2({allowClear: true});
		loadOptionRuangPeriksa($idRow);
	}

	function loadOptionRuangPeriksa($idRow) {
		$('#'+$idRow+' .inputSettingRuangPeriksa').select2("destroy");
		let devisi = $('#'+$idRow+' .inputSettingDivisi').val();
		if(devisi){
			$.ajax({
				url: "<?php echo site_url('api/antrian/load_options_ruang_periksa_by_divisi') ?>",
				type: 'GET',
				dataType: 'json',
				data: {
					devisi: devisi
				},
				cache: false,
			})
			.done(function(respon) {
				if (respon.data) {
					$('#'+$idRow+' .inputSettingRuangPeriksa').html(respon.data);
				};
			})
			.always(function(respon) {
			});
		}else{
			$('#'+$idRow+' .inputSettingRuangPeriksa').html('<option value="">Pilih Poli</option>');
		}

		$('#'+$idRow+' .inputSettingRuangPeriksa').select2({allowClear: true});
	}


	$(document).on('change', '.inputSettingPoli', function() {
		let idRow = $(this).closest('tr').attr('id');
		loadOptionDivisi(idRow);
	});

	$(document).on('change', '.inputSettingDivisi', function() {
		let idRow = $(this).closest('tr').attr('id');
		loadOptionRuangPeriksa(idRow);
	});

	$('#modalSettingDashboardAntrianPoli').on('shown.bs.modal', function (e) {
		console.log('modal shown');

		var randomId = '' + Math.random() + '';
		var $idRow = 'rowIdSetting' + randomId.substring(2, randomId.length);

		var addhtml = $('#rowSettingDashboardAntrianPoli').html();
		addhtml = addhtml.replace("rowId", $idRow);

		$('#dataTableSettingDashboardAntrianPoli').append(addhtml);

		$('#'+$idRow+' .inputSettingDivisi').select2({allowClear: true});
		$('#'+$idRow+' .inputSettingRuangPeriksa').select2({allowClear: true});

	})

</script>