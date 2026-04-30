<style>
.container { width: 100%; height: 100%; }
.sidebar { height: 100%; position: fixed; }
.queue { border: 2px solid #000000; }
table { font-weight: bold; }
.table th, .table td { border-top: 1px solid #88B04B; cursor: pointer; }
h5 { font-size: 14px; }
#header_menu { background-color: #88B04B; color: #FFFFFF; font-size: 18px; border: 1px solid #000000; text-align: center; }
.title_queue { color: rgb(243, 156, 18); }
.enrolled-patients { font-weight: bold; font-size: 30px; color: #FFFFFF; }
.enrolled-patients-loading-time { background-color: #dd4b39; font-weight: bold; font-size: 12px; color: #FFFFFF; height: 50px; border: 1px solid #000; }
.underserved-patients { background-color: #88B04B; font-weight: bold; font-size: 60px; color: #FFFFFF; border: 1px solid #000; }
.underserved-patients_bar { height: 20px; }
#content-status img { -webkit-filter: hue-rotate(509deg); filter: hue-rotate(509deg); }
.number_pasien { padding-right: 10px; }
.number_pasien_jam { padding-right: 10px; }
.div_center_text_title { line-height: 30px; border: 1px solid #000; display: inline-block; vertical-align: middle; background-color: white; font-weight: bold; }
.div_center_text_conten { line-height: 50px; border: 1px solid #000; display: inline-block; vertical-align: middle; background-color: white; }
.div_center_text_conten_v2 { line-height: 35px; display: inline-block; vertical-align: middle; background-color: white; }
#jamDigital { font-family: 'Verdana', serif; font-size: 4vw; text-align: right; font-weight: bold; position: fixed; top: 40px; width: 100%; opacity: 0.8; right: 150px; }
.div_span2 { background-color: #556e9f; border: 1px solid #556e9f; }
.div_span2_border { border: 1px solid #556e9f; }
.div_body_mini { margin: 0px; }
#main-container { display: flex; flex-direction: row; flex-wrap: nowrap; align-items: stretch; align-content: stretch; height: 100%; height: calc(100% - 105px); overflow: hidden; }
#list-dokter-container { width: 400px; width: 22vw; flex-shrink: 0; border-right: 3px solid #0D47A1; position: relative; }
#list-dokter-container .column-title { background: #0D47A1; color: #fff; font-size: 3.5rem; font-size: 2vw; padding: 0.5em; text-align: left; letter-spacing: .2em; font-weight: bold; margin: 0; min-height: 60px; }
#list-dokter li { border-bottom: 1px solid #999; font-size: 3.5rem; font-size: 1.8vw; padding: 0.5em 0.4em; color: #000; position: relative; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; padding-right: 2em; line-height: .8em; }
#list-dokter li.selected { font-weight: bold; color: #0D47A1; font-size: 4.5rem; font-size: 2.2vw; line-height: .6em; padding-right: 1em; }
#list-dokter li.selected:after { content: ""; display: block; position: absolute; right: 0; top: 0; width: 0; height: 0; border-top: .8em solid transparent; border-bottom: .8em solid transparent; border-right: .8em solid #0D47A1; }
#list-dokter li .current-antrian-badge { position: absolute; font-size: 4rem; font-size: 2.1vw; right: 15px; right: .2em; top: 7px; top: .15em; font-weight: bold; color: #558B2F; border: 2px solid #558B2F; border-radius: 10px; padding: .2em; }
#list-dokter li.selected .current-antrian-badge { display: none; }
#antrian-container { flex-grow: 1; display: flex; flex-wrap: nowrap; align-items: stretch; align-content: stretch; height: 100%; }
#antrian-container > div { width: 100%; }
#current-antrian-container { flex-shrink: 0; width: 300px; }
@media only screen and (max-width:980px) {
  #current-antrian { font-size: 14rem; font-size: 16vw; }
  #list-dokter-container .column-title { font-size: 2.5rem; font-size: 2.5vw; }
  body { padding-right: 0; padding-left: 0; }
}
.box-pembatas { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.box-pembatas h4 { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.box-pembatas h5 { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.box-pembatas span { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.box-pembatas-total h1 { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
#countdown { position: absolute; top: 0; right: 10px; }
#countdown_mini1 { position: absolute; top: 5px; right: 5px; }
#countdown_mini1_ { position: absolute; top: 5px; right: 5px; }
rect { fill: #ffffff00; }
.countdown_mini { position: absolute; top: 5px; right: 5px; }
img.tengah { opacity: 0.2; position: absolute; height: 100%; }
.panel-kewenangan-klinis { background-color: 1px solid transparent; border: 1px solid transparent; }
.text_bold { font-weight: bold; }
.text_center { text-align: center; }
#info_kosong { font-family: 'Verdana', serif; text-align: center; font-weight: bold; position: fixed; top: 150px; width: 100%; opacity: 0.2; }
#info_kosong_text { font-family: 'Verdana', serif; font-size: 320px; text-align: center; font-weight: bold; position: fixed; top: 250px; width: 100%; }
.panel-title { font-size: 25px; }
</style>
<link href="<?php echo base_url() ?>assets/css/toastr.min.css?date=20190131a" rel="stylesheet">
<br>
<div class="row full-width outspace" id="data_monitoring_mini">

</div>

<div id="countdown" ></div>
<div class="modalContainer">
	<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
		<div class="spinner"></div>
		<div class="div-notif">
			<span id="loading-notif" class="label label-important">Mengupdate data ...</span>
		</div>
	</div>
</div>
<audio id="myAudio_2" autoplay="true" muted="false"  >
	<source src="<?php echo base_url() ?>assets/sound/notif_resep_eprescribing.ogg" type="audio/ogg">
</audio>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.countdown360.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/highcharts/js/modules/solid-gauge.js"></script>
<script type="text/javascript" src="<?php echo base_url('assets/janus/toastr.js/2.1.4/toastr.min.js') ?>"></script>
<script>
	var row_interval = 3000; // per seribu detik
	var reload_interval = 20000; // per seribu detik
	var reload_interval_at_end = 4000; // per seribu detik
	var reload_page_interval = 600000; // per seribu detik
	var enable_auto_reload = false;
	var servertime = <?php echo time(); ?>;
	var maxpage = 1;
	var maskHeight = $(document).height();
	var maskWidth = $('#header-table').width();
	var ydiff = rnum = 0;

	var audio_2 = document.getElementById("myAudio_2");
	var audio = document.getElementById('div_alarm');
	var audioElement = document.createElement('audio');
	var audioElement_play = false;

	var prevNowPlaying = null;
	var $countdown;

	
	var date = '<?php echo date("d-m-Y"); ?>';
	var hg = 0;
	var xhr_data;
	var xhr_graifk;

	var gaugeOptions = {
		chart: {
			type: 'solidgauge'
		},
		title: null,
		pane: {
			center: ['50%', '50%'],
			size: '100%',
			startAngle: 0,
			endAngle: 360,
			background: {
				backgroundColor: (Highcharts.theme && Highcharts.theme.background2) || '#EEE',
				innerRadius: '60%',
				outerRadius: '100%',
				shape: 'arc'
			}
		},
		tooltip: {
			enabled: true
		},
		yAxis: {
			stops: [
				[0.0, '#55BF3B'], // green
				[0.5, '#DDDF0D'], // yellow
				[1, '#DF5353'], // red
			],
			lineWidth: 0,
			minorTickInterval: null,
			tickPixelInterval: 400,
			tickWidth: 0,
			title: {
				y: -70
			},
			labels: {
				enabled:false
			}
		},
		plotOptions: {
			solidgauge: {
				dataLabels: {
					y: -20,
					borderWidth: 0,
					useHTML: true
				}
			}
		},
		exporting: {
			enabled: false
		}
	};
	var data_chart = [
		{ name: 'Dokter', y:50, etime: '' } ,{ name: 'Pasien', y:50, etime: '' } 
	];

	$(document).ready(function () {
		audioElement.setAttribute('src', '<?php echo base_url() ?>assets/sound/notif_resep_eprescribing.ogg');
		audioElement.setAttribute('autoplay', 'autoplay');
		
		load_data();
		setInterval(function() { location.reload() }, 600000); // reload halaman 10 menit sekali

	});
	
	function scrollSmoothToBottom (id) {
		hg = id + 100;
		var scrollingElement = (document.scrollingElement || document.body)
		$(scrollingElement).animate({
			scrollTop: hg
		}, 500);

		if((window.pageYOffset + $('body').outerHeight()) < $('#content-status').height()){
			setTimeout(function() { scrollSmoothToBottom(window.pageYOffset);}, row_interval);
		}else{
			setTimeout(function() { scrollSmoothToBottom(0);}, row_interval);
		}
	}

	async function load_data() {
		html = '';
		xhr_data && xhr_data.abort();
		xhr_data = $.ajax({
			url : "<?php echo site_url('main/dashboard/load_prosedur_stemi_igd');?>",
			method : "POST",
			dataType : 'json',
			beforeSend: function() {
				$(".countdown_mini").html('');
				if(prevNowPlaying) {
					clearInterval(prevNowPlaying);
				}
			}
		})
		.done(function(data) {
			if(data.valid){
				$('#data_monitoring_mini').html('');
				if(data.data.length>0){
					$.each(data.data, function (index, value) {
						var panel_color = 'panel-info';
						var panel_data_jk = 'Patient_Male_icon-icons.com_75053.ico';
						var panel_data_color = 'progress-info';
						var panel_data_bar_color = 'progress-bar-info';

						var panel_faskes = '&nbsp;';
						var panel_data_rm = '&nbsp;';
						var panel_data_nama = '&nbsp';
						var panel_data_prosedur = 'general_check_up.png';
						var panel_data_prosedur_nama = '';
						var panel_data_lama = '&nbsp;';
						var all_menit = 0;
						var all_menit_max = 0;
						var type_tunggu = 60;
						var all_detik = 60;

						if(typeof value.INSTALASI_NAMA != 'undefined' && value.INSTALASI_NAMA){
							panel_faskes = value.INSTALASI_NAMA;
						}
						if(typeof value.PASIEN_RM != 'undefined' && value.PASIEN_RM){
							panel_data_rm = value.PASIEN_RM;
						}
						if(typeof value.PASIEN_NAMA != 'undefined' && value.PASIEN_NAMA){
							stringArray   = value.PASIEN_NAMA.toUpperCase().split(/(\s+)/);
							nma_inisial = '';
							$.each(stringArray, function (index2, value2) {
								if(typeof value2 != 'undefined' && value2){
									if(value2 != ' '){
										nma_inisial += value2.substr(0, 1);
									}
								}
							});
							panel_data_nama = nma_inisial;
							// panel_data_nama = value.PASIEN_NAMA;
						}
						if(typeof value.PROSEDUR_KD != 'undefined' && value.PROSEDUR_KD){
							if(value.PROSEDUR_KD == '1'){
								panel_data_prosedur = 'suntik.png';
							}else if(value.PROSEDUR_KD == '2'){
								panel_data_prosedur = 'anesthesi.png';
							}
						}
						if(typeof value.PROSEDUR_NAMA != 'undefined' && value.PROSEDUR_NAMA){
							panel_data_prosedur_nama = value.PROSEDUR_NAMA;
						}
						if(typeof value.COUNTDOWN_MENIT != 'undefined' && value.COUNTDOWN_MENIT){
							all_menit = value.COUNTDOWN_MENIT;
						}
						if(typeof value.PROSEDUR_TYPE != 'undefined' && value.PROSEDUR_TYPE){
							type_tunggu = value.PROSEDUR_TYPE;
						}
						if(typeof value.COUNTDOWN_DETIK != 'undefined' && value.COUNTDOWN_DETIK){
							all_detik = Math.abs(value.COUNTDOWN_DETIK);
						}
						// all_menit = type_tunggu - all_menit;
						all_menit = all_menit;

						var hitung = all_menit/type_tunggu;
						if(hitung <= 0.5){
							//hijau
							panel_color = 'panel-success ';
							panel_data_color = 'progress-success ';
							panel_data_bar_color = 'progress-bar-success ';
							panel_data_bar_style = 'background-color:#7CB342;';
						}else if((hitung >= 0.5) && (hitung <= 1)){
							// kuning
							panel_color = 'panel-warning ';
							panel_data_color = 'progress-warning ';
							panel_data_bar_color = 'progress-bar-warning ';
							panel_data_bar_style = 'background-color:#f47c3c;';
						}else if(hitung > 1){
							// merah
							panel_color = 'panel-danger';
							panel_data_color = 'progress-danger';
							panel_data_bar_color = 'progress-bar-danger';
							panel_data_bar_style = 'background-color:#d9534f;';
						}else{
							panel_color = 'panel-info';
							panel_data_color = 'progress-info';
							panel_data_bar_color = 'progress-bar-info';
						}

						html = '';
						html+= '<div class="col-sm-4 col-md-3" style="margin-bottom: 18px;">';
						html+= '	<div id="panel-kewenangan-klinis" class="panel panel-data '+panel_color+' panel-kewenangan-klinis" style="margin-bottom: -5px;">';
						html+= '		<img class="tengah img-responsive center-block" src="<?php echo base_url()?>/assets/img/poliklinik/'+panel_data_prosedur+'" alt="" >';
						html+= '		<div class="panel-body panel-body-nopadding '+panel_color+'" style="padding: 5px;">';
						html+= '			<div class="row-fluid" style="overflow: hidden; position: relative;" >';
						html+= '				<div class="col-sm-12 col-md-12 col-nopadding" style="padding-left: 2px; padding-right: 10px;">';
						html+= '					<div id="container-speed_'+index+'" style="width: 100%; height: 190px; float: left;"></div>';
						html+= '					<div id="countdown_mini_'+index+'" class="countdown_mini"></div>';
						html+= '					<div id="countdown_mini_sec'+index+'" class="countdown_mini"></div>';
						html+= '				</div>';
						html+= '			</div>';
						html+= '		</div>';
						html+= '		<div class="panel-body panel-body-nopadding '+panel_color+'" style="padding: 5px;">';
						html+= '			<div class="row-fluid" style="overflow: hidden; position: relative;" >';
						html+= '				<div class="col-sm-12 col-md-12 col-nopadding" style="padding-left: 2px; padding-right: 10px;">';
						html+= '					<h6 class="panel-title pull-left text_bold">'+panel_data_rm+' '+panel_data_nama+'</h6>';
						html+= '				</div>';
						html+= '			</div>';
						html+= '		</div>';
						html+= '		<div class="panel-heading clearfix box-pembatas" style="padding-top: 5px; padding-bottom: 5px; ">';
						html+= '			<h6 class="panel-title text_center">'+panel_faskes+'</h6>';
						html+= '		</div>';
						html+= '	</div>';
						html+= '</div>';
						
						$('#data_monitoring_mini').append(html);
						let fsize = 60; 
						let fcolor = 'black';
						let pspam = -40;

						if(all_menit.toString().length <= 3){
							fsize = 50;
						}else if(all_menit.toString().length == 4){
							pspam = -30;
							fcolor = 'red';
							fsize = 35;
						}else if(all_menit.toString().length > 4){
							fcolor = 'red';
							fsize = 30;
						}else{
							pspam = -20;
							fcolor = 'red';
							fsize = 25;
						}
						
						fmunus = '';
						if(parseInt(all_menit)< 0){
							fmunus = '+';
						}
						setGauge(type_tunggu, index, parseInt(all_menit), fsize, fcolor, fmunus, pspam);
						setCountdown(type_tunggu, index, parseInt(all_detik), fsize, fcolor, fmunus);
					});
					audioElement_play = true;
				}else{
					audioElement_play = false;
					html= '';
					html+= '<div class="text-center" id="info_kosong">';
					html+= '	<h1 style="font-weight: bold; font-size: 50px;">MONITORING TIMER PROSEDUR IGD</h1>';
					html+= '	<img src="<?php echo base_url()?>/assets/img/poliklinik/general_check_up.png" class="img-fluid" alt="" />';
					html+= '</div>';
					html+= '<div class="text-center" id="info_kosong_text" style="color: #4B4B4B">0</div>';
					$('#data_monitoring_mini').append(html);
				}
				if (typeof data.reload_remote != 'undefined' && data.reload_remote) {
					if(data.reload_remote){
						setInterval(function() { location.reload() }, 5000);
					}
				}
			}else{
				audioElement_play = false;
				html= '';
				html+= '<div class="text-center" id="info_kosong">';
				html+= '	<h1 style="font-weight: bold; font-size: 50px;">MONITORING TIMER PROSEDUR IGD</h1>';
				html+= '	<img src="<?php echo base_url()?>/assets/img/poliklinik/general_check_up.png" class="img-fluid" alt="" />';
				html+= '</div>';
				html+= '<div class="text-center" id="info_kosong_text" style="color: #4B4B4B">0</div>';
				$('#data_monitoring_mini').append(html);

			}
		})
		.fail(function(reason) {
			toastr.warning('Mohon maaf terjadi kesalahan, refresh halaman atau hubungi Administator');
		})
		.always(function() {
			$("#countdown").countdown360({
				radius      : 35,
				seconds     : 60,
				strokeWidth : 12,
				fillStyle   : '#0276FD',
				strokeStyle : '#003F87',
				fontSize    : 20,
				fontColor   : '#FFFFFF',
				autostart: false,
				onComplete  : function () {
					load_data();
				}
			}).start();
			prevNowPlaying = setInterval(() => {
				if (audioElement_play) {
					play_sound();
				}
			}, 15000);

		});
	}

	function setGauge(time_max, id_num, time_tunggu, fsize, fcolor, fmunus = '', pspam){
		if (typeof pspam != 'undefined' && pspam) { 
			
		}else{
			pspam = -40;
		}
		$('#container-speed_'+id_num).highcharts(Highcharts.merge(gaugeOptions, {
			yAxis: {
				min: 0,
				max: time_max,
				title: {
					text: 'Tunggu'
				}
			},
			credits: {
				enabled: false
			},
			plotOptions: {
				solidgauge: {
					dataLabels: {
						y: pspam,
						borderWidth: 0,
						useHTML: true
					}
				}
			},
			series: [{
				name: 'Tunggu',
				data: [time_tunggu],
				dataLabels: {
					format: '<div style="text-align:center;"><span id="d_setGauge_'+id_num+'" style="font-size:'+fsize+'px;color:' +
						((Highcharts.theme && Highcharts.theme.contrastTextColor) || fcolor || 'black') + '">'+fmunus+''+Math.abs(time_tunggu)+'</span><br/>' +
						'</div>'
				},
				tooltip: {
					valueSuffix: ' Menit'
				}
			}]
		}));
	}
	function setCountdown(time_max, id_num, time_tunggu, fsize, fcolor, fmunus = ''){
		$("#countdown_mini_"+id_num).countdown360({
			radius      : 45,
			seconds     : time_tunggu,
			strokeWidth : 5,
			fillStyle   : '#0276FD',
			strokeStyle : '#003F87',
			fontSize    : 30,
			fontColor   : '#FFFFFF',
			autostart: false,
			onComplete  : function () {
				$("#countdown_mini_"+id_num).html('');
				minus_barCountdow(time_max, id_num, time_tunggu, fsize, fcolor, fmunus = '');
			}
		}).start();
	}

	function minus_barCountdow(time_max, id_num, time_tunggu, fsize, fcolor, fmunus = ''){
		var span_Text = document.getElementById("d_setGauge_"+id_num).innerText;
		if(span_Text.substr(0,1) == '+' || span_Text.substr(0,1) == '-'){
			span_Text = parseInt(span_Text) + 1;
			document.getElementById("d_setGauge_"+id_num).innerText = '+'+span_Text;
		}else{
			document.getElementById("d_setGauge_"+id_num).innerText = parseInt(span_Text) + 1;
		}

		$("#countdown_mini_sec"+id_num).countdown360({
			radius      : 45,
			seconds     : 60,
			strokeWidth : 5,
			fillStyle   : '#0276FD',
			strokeStyle : '#003F87',
			fontSize    : 30,
			fontColor   : '#FFFFFF',
			autostart: true,
			onComplete  : function () {}
		}).start();
	}

	async function play_sound() {
		var audio2 = new Audio("<?php echo base_url() ?>assets/sound/notif_resep_eprescribing.ogg");
		try {
			await audio2.load();
			await audio2.play();
		} catch (error) {
			console.log('Failed to play audio:', error);
			try {
				audioElement.load();
				audioElement.play();
			} catch(err) {
				console.log(err);
			}
		}
	}

</script>	