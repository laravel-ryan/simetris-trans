	<style>
		.spacer {
			height: 30px;
			width: 100%;
		}
		.container-title {
			padding-top: 15px;
			text-align: center;
			font-family: "Lucida Grande", "Lucida Sans Unicode", Verdana, Arial, Helvetica, sans-serif;
			font-size: 16px;
			color: #771480;
			font-weight: bold;
		}
		th{
			text-align: center !important;
		}
		td{
			height: 7px;
			padding: 5px !important;
		}
		.cht-container{
			height: 300px;
			margin: 0 !important;
		}
		.cht{
			height: 280px;
			margin: 0 !important;
		}
		.center{
			text-align: center;
			font-weight: bold;
			font-size: 1.1em;
			font-style: italic;
		}
	</style>
	<div class="row-fluid" id="chtGauge">
		<div class="span3 cht-container">
			<div id="chtPasienKeluar" class="cht"></div>
		</div>
		<div class="span3 cht-container">
			<div id="chtPendapatan" class="cht"></div>
		</div>
	</div>
<!-- highcharts -->
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/highcharts/js/modules/solid-gauge.js"></script>
	<script>
	var animate_interval = 6000; // per seribu detik
	var reload_interval = 60000; // per seribu detik
	var reload_page_interval = 600000; // per seribu detik
	var enable_auto_reload = true;

	if (enable_auto_reload) {
		window.onload = setupRefresh;
	};

	function setupRefresh() {
		setTimeout(function() { window.location = location.href.replace('#','');}, reload_page_interval);
	}
	function refreshPage() {
		window.location = location.href.replace('#','');
	}

	$(document).ready(function() {
		initAll();
		// setChtPasienKeluar('chtPasienKeluar', 40);
	});

	function initAll() {
		loadChtPasienKeluar();
	}

	function setChtPasienKeluar(div_id, series_title, series_data_value) {
		var speedColor = '#474337';
		var hiRef = '#A41E09';
		var chtPasienKeluar = new Highcharts.Chart({
			exporting: { enabled: false },
			chart: {
				type: 'gauge',
				plotBackgroundColor: null,
				plotBackgroundImage: null,
				plotBorderWidth: 0,
				plotShadow: false,
				renderTo: div_id,
			},
			title: {
				text: series_title,
				style: {
					color: '#771480',
					fontWeight: 'bold',
					fontSize: '14px',
				}
			},
			pane: [{
				startAngle: -120,
				endAngle: 120,
				size: 200,
				background: [{
					//	backgroundColor: '#E4E3DF',
					backgroundColor: { 
						radialGradient: {
							cx: 0.5,
							cy: 0.6,
							r: 1.0 
						},
						stops: [
							[0.1, '#A7A9A4'],
							[0.45, '#DDD'],
							[0.7, '#EBEDEA'],
						]
					},
					innerRadius: '55%',
					outerRadius: '105%'
				}, {
					// backgroundColor: '#909090',
					zIndex: 1,
					backgroundColor: { 
						radialGradient: {
							cx: 0.5,
							cy: 0.55,
							r: 0.5 
						},
						stops: [
							[0.6, '#48443B' ],
							[0.8, '#909090'],
							[1, '#FFFFF6']
						]
					},
					outerRadius: '55%',
					innerRadius: '50%',
				}, {
					backgroundColor: '#35382E',
					zIndex: 1,
					outerRadius: '50%',
					innerRadius: '49%'
				}, {
					backgroundColor: '#16160E',
					outerRadius: '49%',
					zIndex: 5,
				}]
			}, {
				startAngle: -120,
				endAngle: 120,
				size: 200
			}],
			xAxis: {
			},
			yAxis: [{
				title: {
					text: 'jml pasien',
					y: 130,
					x: 0,
					style: {
						color: speedColor,
						fontSize: '16px',
						// fontStyle: 'italic'
					}
				},
				min: 0,
				max: 100,
				minorTickInterval: 5,
				minorTickLength: 4,
				minorTickColor: speedColor,
				minorTickWidth: 2,
				tickInterval: 10,
				tickLength: 8,
				tickColor: speedColor,
				tickWidth: 3,
				lineColor: speedColor,
				lineWidth: 2,
				labels: {
					rotation: 'auto',
					style: {
						fontSize: '18px',
						color: speedColor 
					},
					formatter: function() {
						if (this.value % 20 == 0) {
							if (this.value >=70) {
								return '<span style="color:' + hiRef +'">' + this.value + "</span>";
							}
							return this.value;
						} else{
							return null;
						};
					}
				},
				pane: 0,
				plotBands: [{
					from: 70,
					to: 100,
					color: hiRef,
					innerRadius: '94%'
				}]
			}],
			tooltip: { enabled: false },
			plotOptions: {
				column: {
					stacking: 'normal',
					pointPadding: 0,
					borderWidth: 0,
				}
			},
			series: [{
				data: [series_data_value],
				dataLabels: {
					color: '#E58964',
					borderWidth: 0,
					zIndex: 11,
					y: -25,
					x: 0,
					style: {
						fontSize: '36px',
						// fontFamily: 'digital'
					},
					formatter: function() {
						return series_data_value.toFixed(0);
					}
				},
				zIndex: 10,
				pivot: {
					radius: '0'
				}
			}],
		}, function(chtPasienKeluar) {
			var init_val = series_data_value;
			var inc = 1;
			var animasi = setInterval(function () {
				var point = chtPasienKeluar.series[0].points[0],
					new_val;
				inc = Math.round((Math.random() - 0.5) * 20);
				new_val = init_val + inc;
				point.update(new_val);
			}, 100);
		});
	}

	function loadChtPasienKeluar() {
		$.ajax({
			url: "<?php echo site_url('main/dashboard/load_chart_pasien_keluar') ?>",
			type: 'POST',
			dataType: 'json',
			data: {},
			cache: false,
		})
		.done(function(respon) {
			if (respon.data) {
				$cht = $('#chtGauge');
				$cht.html('');
				$.each(respon.data, function(i, val) {
					var div_id = 'cht'+val.RCK_KODE;
					var newdiv = '<div class="span3 cht-container"><div id="'+div_id+'" class="cht"></div></div>';
					$cht.append(newdiv);
					setChtPasienKeluar(div_id,val.RCK_NAMA,parseInt(val.JUMLAH1,10));
				});
			};

			if (enable_auto_reload) {
				//setTimeout(loadChtPasienKeluar, reload_interval);
			};
		})
		.fail(function() {
		})
		.always(function() {
		});
	}
	</script>
</body>
</html>