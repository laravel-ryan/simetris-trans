<style>
	.container{
		width: 100%;
		height: 100%;
	}
	.sidebar{
		height:100%;
		position: fixed;
	}
	.queue{
		border: 2px solid #000000;
	}
	table{
		font-weight: bold;

	}
	.table th, .table td{
		border-top: 1px solid #88B04B;
		cursor: pointer;
	}
	h5{
		font-size: 14px;
	}
	#header_menu{
		background-color: #88B04B;
		color: #FFFFFF;
		font-size: 18px;
		border: 1px solid #000000;
		text-align: center;
	}

	.title_queue{
		color: rgb(243, 156, 18);
	}
	.enrolled-patients{
		font-weight: bold;
		font-size: 30px;
		color: #FFFFFF;
	}
	.enrolled-patients-loading-time{
		background-color: #dd4b39;
		font-weight: bold;
		font-size: 12px;
		color: #FFFFFF;
		height: 50px;
		border: 1px solid #000;
	}
	.underserved-patients{
		background-color: #88B04B;
		font-weight: bold;
		font-size: 60px;
		color: #FFFFFF;
		border: 1px solid #000;
	}
	.underserved-patients_bar{
		height: 20px;
	}
	#content-status img {
		-webkit-filter : hue-rotate(509deg);
		filter : hue-rotate(509deg);
	}
	.number_pasien{
		padding-right: 10px;
	}
	.number_pasien_jam{
		padding-right: 10px;
	}
	.div_center_text_title{
		line-height: 30px;
		border: 1px solid #000;
		display: inline-block;
		vertical-align: middle;
		background-color:white;
		font-weight: bold;
	}
	.div_center_text_conten{
		line-height: 50px;
		border: 1px solid #000;
		display: inline-block;
		vertical-align: middle;
		background-color:white;
	}
	.div_center_text_conten_v2{
		line-height: 35px;
		display: inline-block;
		vertical-align: middle;
		background-color:white;
	}

	#jamDigital { font-family: 'Verdana', serif; font-size: 4vw; text-align: right; font-weight: bold; position: fixed; top: 40px; width: 100%; opacity: 0.8; right: 150px; }
	.div_span2{
		background-color: #556e9f;
		border: 1px solid #556e9f;
	}
	.div_span2_border{
		border: 1px solid #556e9f;
	}
	.div_body_mini{
		margin: 0px;
	}

	#main-container { display: flex; flex-direction: row; flex-wrap: nowrap; align-items: stretch; align-content: stretch; height: 100%; height: calc(100% - 105px); overflow: hidden; }
	#list-dokter-container { width: 400px; width: 22vw; flex-shrink: 0; border-right: 3px solid #0D47A1; position: relative; }
	#list-dokter-container .column-title { background: #0D47A1; color: #fff; font-size: 3.5rem; font-size: 2vw; padding: 0.5em; text-align: left; letter-spacing: .2em; font-weight: bold; margin: 0; min-height: 60px; }
	
	#list-dokter li { border-bottom: 1px solid #999; font-size: 3.5rem; font-size: 1.8vw; padding: 0.5em 0.4em; color: #000; position: relative; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; padding-right: 2em; line-height: .8em; }
	#list-dokter li.selected { font-weight: bold; color: #0D47A1; font-size: 4.5rem; font-size: 2.2vw;  line-height: .6em; padding-right: 1em; }
	#list-dokter li.selected:after { content: ""; display: block; position: absolute; right: 0; top: 0; width: 0; height: 0; border-top: .8em solid transparent; border-bottom: .8em solid transparent; border-right: .8em solid #0D47A1; }
	#list-dokter li .current-antrian-badge { position: absolute; font-size: 4rem; font-size: 2.1vw; right: 15px; right: .2em; top: 7px; top: .15em; font-weight: bold; color: #558B2F; border: 2px solid #558B2F; border-radius: 10px; padding: .2em; }
	#list-dokter li.selected .current-antrian-badge { display: none; }

	#antrian-container { flex-grow: 1; display: flex; flex-wrap: nowrap; align-items: stretch; align-content: stretch; height: 100%; }
	#antrian-container > div { width: 100%; }
	#current-antrian-container { flex-shrink: 0; width:300px; }
	@media only screen and (max-width: 980px) {
		#current-antrian { font-size: 14rem; font-size: 16vw; }
		#list-dokter-container .column-title { font-size: 2.5rem; font-size: 2.5vw; }
		body { padding-right: 0; padding-left: 0; }
	}
	.box-pembatas{
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
	}
	.box-pembatas h4 {
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
	}
	.box-pembatas h5 {
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
	}
	.box-pembatas span {
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
	}
	.box-pembatas-total h1 {
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
	}
</style>
<br>
<div id="main-container">
	<div id="list-dokter-container" style="border-color: red;">
		<ul id="list-dokter" class="nav nav-tabs nav-stacked">
			<div class="row-fluid" id="chtGauge">
				<div class="span12 cht-container">
					<div id="chtKotakab" class="cht"></div> 
					<div class="center" style="margin-left: 10px; ">
						<ul id="list-dokter" class="nav nav-tabs nav-stacked">
							<li id="legendchtKotakab" style="color: #0D47A1; font-weight: bold;">
								
							</li>
						</ul>
					</div> 
				</div>
				<div class="span12 cht-container box-pembatas-total" style="text-align: center; margin-left: 0px;">
					<h1 id="slide_title_total" style="font-weight: bold; font-size: 75px; color: #dd4b39; margin-top: 5px;margin-bottom: 5px;"></h1>
					<h1 id="slide_title_total_nicu" style="font-weight: bold; font-size: 25px; color: #558B2F; margin-top: 5px;margin-bottom: 5px;"></h1>
				</div>
				<div class="span12 cht-container" style="margin-left: 0px;">
					<hr style="margin-top: 5px; margin-bottom: 5px;">
					<div class="center" style=" margin-left: 0px; ">
						<ul id="list-dokter-outcome" class="nav nav-tabs nav-stacked">
						</ul>
					</div> 
				</div>
				
			</div>
			
		</ul>
	</div>
	<div id="antrian-container" style=" overflow:auto;">
		<div class="row-fluid" style="margin-left: -5px;" id="data_monitoring_mini">
			
		</div>
	</div>
</div>


<div class="modalContainer">
	<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
		<div class="spinner"></div>
		<div class="div-notif">
			<span id="loading-notif" class="label label-important">Mengupdate data ...</span>
		</div>
	</div>
</div>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.countdown360.js"></script>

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

	
	var date = '<?php echo date("d-m-Y"); ?>';
	var hg = 0;
	var xhr_data;
	var xhr_graifk;

	$(document).ready(function () {
		$("#jamDigital").clock({"calendar":"false","format":"24","langSet":"simrs","timestamp":(servertime*1000)});
		load_data();
		setInterval(function() {load_data()}, 300000); //load halaman 5 menit sekali
		setInterval(function() { location.reload() }, 7200000); // reload halaman 2 jam sekali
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

	function load_data() {
		html = '';
		xhr_data && xhr_data.abort();
		xhr_data = $.ajax({
			url : "<?php echo site_url('main/dashboard/load_monitoring_rukukan_sisrute_ugd');?>",
			method : "POST",
			dataType : 'json',
			beforeSend: function() {
			}
		})
		.done(function(data) {
			if(data.valid){
				if(data.data.length>0){
					$.each(data.data, function (index, value) {
						var panel_color = 'panel-info';
						var panel_faskes = '&nbsp;';
						var panel_alasan = '&nbsp;';
						var panel_data_nip = '&nbsp;';
						var panel_data_rm = '';
						var panel_data_spesialisasi = '&nbsp;';
						var panel_diagnosa = '&nbsp;';
						var panel_data_dll = '&nbsp;';
						var panel_data_jk = 'Patient_Male_icon-icons.com_75053.ico';

						var panel_data_lama = '';
						var panel_data_color = 'progress-info';
						var panel_data_bar_color = 'progress-bar-info';
						panel_data_bar_style = '';

						if(value.OUTCOME_TEXT == "TERIMA"){
							panel_color = 'panel-info';
							panel_data_color = 'progress-info';
							panel_data_bar_color = 'progress-bar-info';
						}else{
							if(typeof value.JAM_DIFF_ALL != 'undefined' && value.JAM_DIFF_ALL){
								if(value.JAM_DIFF_ALL < 8 ){
									//hijau
									panel_color = 'panel-success ';
									panel_data_color = 'progress-success ';
									panel_data_bar_color = 'progress-bar-success ';
									panel_data_bar_style = 'background-color:#7CB342;';
								}else if((value.JAM_DIFF_ALL >= 8) && (value.JAM_DIFF_ALL < 16)){
									// kuning
									panel_color = 'panel-warning ';
									panel_data_color = 'progress-warning ';
									panel_data_bar_color = 'progress-bar-warning ';
									panel_data_bar_style = 'background-color:#f47c3c;';
								}else if((value.JAM_DIFF_ALL >= 16) && (value.JAM_DIFF_ALL < 24)){
									// merah
									panel_color = 'panel-danger';
									panel_data_color = 'progress-danger';
									panel_data_bar_color = 'progress-bar-danger';
									panel_data_bar_style = 'background-color:#d9534f;';
								}else{
									// Hitam
									panel_color = 'panel-default ';
									panel_data_color = 'progress-default ';
									panel_data_bar_color = 'progress-bar-default ';
									panel_data_bar_style = 'background-color:#3e3f3a;';
								}
							}else{
								panel_color = 'panel-primary';
								panel_data_color = 'progress-primary';
								panel_data_bar_color = 'progress-bar-primary';
								panel_data_bar_style = 'background-color:#325d88;';
							}
						}
						
						if(typeof value.JK_PASIEN != 'undefined' && value.JK_PASIEN){
							if(value.JK_PASIEN == 'P'){
								panel_data_jk = 'Patient_Female_icon-icons.com_75052.ico';
							}else if(value.JK_PASIEN == 'L'){
								panel_data_jk = 'Patient_Male_icon-icons.com_75053.ico';
							}
						}

						if(typeof value.RKT_NAMA != 'undefined' && value.RKT_NAMA){
							panel_alasan = value.RKT_NAMA;
						}

						if(typeof value.NAMA_FASKES != 'undefined' && value.NAMA_FASKES){
							if(value.NAMA_FASKES.length >20){
								panel_faskes = value.NAMA_FASKES.substr(0, 20)+'..';
							}else{
								panel_faskes = value.NAMA_FASKES;
							}
						}
						
						if(typeof value.NIP_PASIEN != 'undefined' && value.NIP_PASIEN){
							panel_data_nip = value.NIP_PASIEN;
						}
						if(typeof value.NORM_PASIEN != 'undefined' && value.NORM_PASIEN){
							panel_data_rm = ' / '+value.NORM_PASIEN;
						}
						if(typeof value.NAMA_SMF != 'undefined' && value.NAMA_SMF){
							panel_data_spesialisasi = value.NAMA_SMF;
						}
						if(typeof value.NAMA_RUANGAN != 'undefined' && value.NAMA_RUANGAN){
							panel_data_dll = value.NAMA_RUANGAN;
						}
						if(typeof value.ICD10_TEXT != 'undefined' && value.ICD10_TEXT){
							panel_diagnosa = value.ICD10_TEXT;
						}

						if(typeof value.HARI_DIFF != 'undefined' && value.HARI_DIFF){
							if(value.HARI_DIFF != '0'){
								panel_data_lama = value.HARI_DIFF +' Hari';
							}
						}
						if(typeof value.JAM_DIFF != 'undefined' && value.JAM_DIFF){
							if(value.JAM_DIFF != '0'){
								panel_data_lama += value.JAM_DIFF +' Jam';
							}
						}
						if(typeof value.MENIT_DIFF != 'undefined' && value.MENIT_DIFF){
							if(value.MENIT_DIFF != '0'){
								panel_data_lama += value.MENIT_DIFF +' Menit';
							}
						}
						if(typeof value.panel_data_lama != 'undefined' && value.panel_data_lama){
							panel_data_lama = '0 Jam';
						}

						html+= '<div class="col-sm-4 col-md-3">';
						html+= '	<div id="panel-kewenangan-klinis" class="panel panel-data '+panel_color+'">';
						html+= '		<div class="panel-heading clearfix box-pembatas">';
						html+= '			<h4 class="panel-title pull-left">'+panel_faskes+'</h4>';
						html+= '		</div>';
						html+= '		<div class="panel-body panel-body-nopadding panel-success" style="padding:5px">';
						html+= '			<div class="row-fluid">';
						html+= '				<div class="col-sm-8 col-md-8 col-nopadding" style=" padding:5px; ">';
						html+= '					<div class="form-group div_body_mini box-pembatas" style=" font-weight: bold;">'+panel_data_nip+'</div>';
						html+= '					<div class="form-group div_body_mini box-pembatas">'+panel_data_spesialisasi+'</div>';
						html+= '					<div class="form-group div_body_mini box-pembatas">'+panel_data_dll+'</div>';
						html+= '					<div class="form-group div_body_mini box-pembatas" style=" font-weight: bold; ">'+panel_alasan+'</div>';
						html+= '				</div>';
						html+= '				<div class="col-sm-4 col-md-4 col-nopadding" style=" padding-left: 2px; padding-right: 2px; ">';
						html+= '					<img width="90%;" src="<?php echo base_url()?>/assets/img/'+panel_data_jk+'" style="display: block;  float: right;" ></div>';
						html+= '				</div>';
						html+= '				<div class="col-sm-12 col-md-12 col-nopadding box-pembatas" style="text-align:center">';
						html+= '					<spam style=" font-weight: bold;">'+panel_diagnosa+'</spam>';
						html+= '				</div>';
						html+= '				<div class="col-sm-12 col-md-12 col-nopadding" style="padding: 0px;">';
						html+= '					<div class="progress-bar '+panel_data_bar_color+' progress-bar-striped active '+panel_data_color+' box-pembatas" style="width: 100%; '+panel_data_bar_style+'">';
						html+= '						<h5 style="margin-top: 10px;">'+panel_data_lama+'</h5>';
						html+= '					</div>';
						html+= '				</div>';
						html+= '			</div>';
						html+= '		</div>';
						html+= '	</div>';
						html+= '<div>';
						
					});
				}
				$('#data_monitoring_mini').html(html);

				if (typeof data.reload_remote != 'undefined' && data.reload_remote) {
					if(data.reload_remote){
						setInterval(function() { location.reload() }, 5000);
					}
				}
			}

			if(data.data_valid){
				setChtIndonesia('chtKotakab', 'Presentase Pasien Belum di Terima', data.data_chart);
				$('#slide_title_total').html(data.data_chart_total);
			}
			if(data.data_outcome_valid){
				html_outcome = '';
				if(data.data_outcome.length>0){
					$.each(data.data_outcome, function (index, value) {
						html_outcome+= '<li id="list outcome" style="color: #0D47A1; font-weight: bold;">';
						html_outcome+= value.OUTCOME_TEXT+'<span class="current-antrian-badge">'+ value.JML+ '</span>';
						html_outcome+= '</li>';
					});
				}
				$('#list-dokter-outcome').html(html_outcome);	
			}

			html_total_nicu = '';
			if (typeof data.data_nicu.JML != 'undefined' && data.data_nicu.JML ) {
				html_total_nicu = 'NICU :'+data.data_nicu.JML;
			}
			$('#slide_title_total_nicu').html(html_total_nicu);	

			if (data.date != date) {
				location.reload();
			}
		})
		.fail(function(reason) {
			toastr.warning('Mohon maaf terjadi kesalahan, refresh halaman atau hubungi Administator');
		})
		.always(function() {
		});
	}

	function setChtIndonesia(div_id, series_title, series_data_value) {
		var chtIndonesia = new Highcharts.Chart({
			exporting: { enabled: false },
			chart: {
				type: 'pie',
				options3d: {
					enabled: true,
					alpha: 45,
					beta: 0
				},
				renderTo: div_id,
				height:310,
			},
			title: {
				text: series_title,
				style: {
					color: '#771480',
					fontWeight: 'bold',
					fontSize: '14px',
				}
			},
			tooltip: {
				pointFormat: '{point.y} pasien (<b>{point.percentage:.1f}%</b>)'
			},
			plotOptions: {
				pie: {
					allowPointSelect: true,
					cursor: 'pointer',
					depth: 35,
					dataLabels: {
						enabled: true,
						format: '{point.name} ({point.percentage:.1f}%)'
					}
				}
			},
			series: [{
				type: 'pie',
				data: series_data_value,
			}],
		}, function(chtIndonesia) {
			var idx = 0, idx_before = -1, jml_data = series_data_value.length-1;
			var cht = chtIndonesia.series[0];
			var animasi = setInterval(function () {
				if (idx_before >= 0) {
					if (typeof cht.data[idx] != 'undefined' && cht.data[idx]) {
						cht.data[idx].slice();
					}
				};
				cht.data[idx].slice();
				// $('#legend'+div_id).text(cht.data[idx].name+': '+cht.data[idx].y+' pasien');
				$('#legend'+div_id).html(cht.data[idx].name+'<span class="current-antrian-badge">'+cht.data[idx].y+'</span>');
				idx_before = idx;
				idx = (idx >= jml_data) ? 0 : idx+1;
			}, 1000);
		});
	}
</script>	