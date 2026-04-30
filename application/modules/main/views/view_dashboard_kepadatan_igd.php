	<style>
.spacer { height: 30px; width: 100%; }
.container-title { padding-top: 15px; text-align: center; font-family: "Lucida Grande", "Lucida Sans Unicode", Verdana, Arial, Helvetica, sans-serif; font-size: 16px; color: #771480; font-weight: bold; }
th { text-align: center !important; }
td { height: 7px; padding: 5px !important; }
.cht-container { height: 300px; margin: 0 !important; }
.cht { height: 280px; margin: 0 !important; }
.center { text-align: center; font-weight: bold; font-size: 1.1em; font-style: italic; }
	</style>
	<div class="row-fluid text-center">
		<h2></h2>
	</div>
	<div class="row-fluid">
		<div class="span5 cht-container">
			<div id="chtNedocsNow" class="" style="height: 550px;"></div>
			<div class="text-center"><p id="nedocsStatus" style="font-family: 'Lucida Grande', 'Lucida Sans Unicode', Arial, Helvetica, sans-serif; font-size: 35px; margin: 20px 0; font-weight: bold; line-height: 100%;"></p></div>
		</div>
		<div class="span7 cht-container">
			<div id="chtNedocsDaily" class="cht"></div>
			<div id="chtNedocsWeekly" class="cht"></div>
		</div>
	</div>
	<script>
	var unitx = <?php echo $unitInstalasi !== '' ? json_encode($unitInstalasi) : 'null'; ?>;
	var animate_interval = 6000; // per seribu detik
	var reload_interval = 60000; // per seribu detik
	var reload_page_interval = 600000; // per seribu detik
	var chtNedocsNow, chtNedocsDaily, chtNedocsWeekly;
	var intvNedocsNow, intvNedocsDaily, intvNedocsWeekly;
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
	});

	function initAll() {
		loadChtNedocsNow(unitx);
		loadChtNedocsDaily(unitx);
		loadChtNedocsWeekly(unitx);
	}

	function setChtNedocsDaily(series_data) {
		chtNedocsDaily = new Highcharts.Chart({
			chart: {
				renderTo: 'chtNedocsDaily'
			},
			title: {
				text: 'Grafik Skor NEDOCS 24 jam terakhir',
				style: {
					color: '#771480',
					fontWeight: 'bold',
				}
			},
			legend: {
				layout: 'vertical',
				align: 'right',
				verticalAlign: 'middle',
				borderWidth: 0
			},
			xAxis: {
				categories: <?php echo json_encode($daily_cat); ?>,
				labels: {
					rotation: -45
				}
			},
			yAxis: {
				min: 0,
				title: {
					text: null
				},
				labels: {
					formatter: function() {
						if (this.value >= (1000000)) {
							return (this.value / (1000000)) + " jt";
						} else if (this.value >= (1000)) {
							return (this.value / (1000)) + " rb";
						} else {
							return (this.value);
						}
					}
				}
			},
			tooltip: {
				formatter: function() {
					return '<b>Jam '+ this.x +'</b><br/>'+ this.series.name +': '+ this.y;
				}
			},
			plotOptions: {
				column: {
					stacking: 'normal',
					pointPadding: 0,
					borderWidth: 0,
				},
				line: {
					dataLabels: {
						enabled: true,
						style: {
								textShadow: '0 0 3px white, 0 0 3px white'
						},
						formatter: function() {
							if (this.y >= (1000000)) {
								return (this.y / (1000000)).toFixed(1) + " jt";
							} else if (this.y >= (1000)) {
								return (this.y / (1000)).toFixed(1) + " rb";
							} else {
								return (this.y);
							}
						}
					}
				}
			},
			series: series_data
		});
	}

	function loadChtNedocsDaily(unitx) {
		if (intvNedocsDaily) {
			clearInterval(intvNedocsDaily);
		}
		$.ajax({
			url: "<?php echo site_url('main/dashboard/load_chart_nedocs_daily') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				jenis_igd: '<?php echo $jenis_igd ?>',
				unit: unitx
			},
			cache: false,
		})
		.done(function(respon) {
			setChtNedocsDaily(respon);
			intvNedocsDaily = setInterval(function() {
				setChtNedocsDaily(respon);
			},animate_interval);

			if (enable_auto_reload) {
				setTimeout(loadChtNedocsDaily, reload_interval);
			};
		})
		.fail(function() {
		})
		.always(function() {
		});
	}

	function setChtNedocsWeekly(series_data) {
		chtNedocsWeekly = new Highcharts.Chart({
			chart: {
				renderTo: 'chtNedocsWeekly'
			},
			title: {
				text: 'Grafik Skor NEDOCS 1 minggu terakhir',
				style: {
					color: '#771480',
					fontWeight: 'bold',
				}
			},
			legend: {
				layout: 'vertical',
				align: 'right',
				verticalAlign: 'middle',
				borderWidth: 0
			},
			xAxis: {
				categories: <?php echo json_encode($weekly_cat); ?>,
				labels: {
					rotation: -45
				}
			},
			yAxis: {
				min: 0,
				title: {
					text: null
				},
				labels: {
					formatter: function() {
						if (this.value >= (1000000)) {
							return (this.value / (1000000)) + " jt";
						} else if (this.value >= (1000)) {
							return (this.value / (1000)) + " rb";
						} else {
							return (this.value);
						}
					}
				}
			},
			tooltip: {
				formatter: function() {
					return '<b>'+ this.x +'</b><br/>'+ this.series.name +': '+ this.y;
				}
			},
			plotOptions: {
				column: {
					stacking: 'normal',
					pointPadding: 0,
					borderWidth: 0,
				},
				line: {
					dataLabels: {
						enabled: true,
						style: {
								textShadow: '0 0 3px white, 0 0 3px white'
						},
						formatter: function() {
							if (this.y >= (1000000)) {
								return (this.y / (1000000)).toFixed(1) + " jt";
							} else if (this.y >= (1000)) {
								return (this.y / (1000)).toFixed(1) + " rb";
							} else {
								return (this.y);
							}
						}
					}
				}
			},
			series: series_data
		});
	}

	function loadChtNedocsWeekly(unitx) {
		if (intvNedocsWeekly) {
			clearInterval(intvNedocsWeekly);
		}
		$.ajax({
			url: "<?php echo site_url('main/dashboard/load_chart_nedocs_weekly') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				jenis_igd: '<?php echo $jenis_igd ?>',
				unit: unitx
			},
			cache: false,
		})
		.done(function(respon) {
			setChtNedocsWeekly(respon);
			intvNedocsWeekly = setInterval(function() {
				setChtNedocsWeekly(respon);
			},animate_interval);

			if (enable_auto_reload) {
				setTimeout(loadChtNedocsWeekly, reload_interval);
			};
		})
		.fail(function() {
		})
		.always(function() {
		});
	}

	function setChtNedocsNow(series_data) {
		chtNedocsNow = new Highcharts.Chart({
			chart: {
				renderTo: 'chtNedocsNow',
				type: 'gauge',
				plotBackgroundColor: null,
				plotBackgroundImage: null,
				plotBorderWidth: 0,
				plotShadow: false
			},
			title: {
				text: 'Tingkat Kepadatan <?php echo $ruang ?> (Skor NEDOCS)',
				style: {
					color: '#771480',
					fontWeight: 'bold',
				}
			},
			// subtitle: {
			// 	text: series_data[0]['status'],
			// 	float: true,
			// 	x: 0,
			// 	y: 120,
			// 	align: 'center',
			// 	verticalAlign: 'middle',
			// 	style: {
			// 		color: '#222222',
			// 		fontWeight: 'bold',
			// 		fontSize: '20px',
			// 	}
			// },
			pane: {
				startAngle: -150,
				endAngle: 150,
				background: [{
					backgroundColor: {
						linearGradient: { x1: 0, y1: 0, x2: 0, y2: 1 },
						stops: [
							[0, '#FFF'],
							[1, '#333']
						]
					},
					borderWidth: 0,
					outerRadius: '109%'
				}, {
					backgroundColor: {
						linearGradient: { x1: 0, y1: 0, x2: 0, y2: 1 },
						stops: [
							[0, '#333'],
							[1, '#FFF']
						]
					},
					borderWidth: 1,
					outerRadius: '107%'
				}, {
					// default background
				}, {
					backgroundColor: '#DDD',
					borderWidth: 0,
					outerRadius: '105%',
					innerRadius: '103%'
				}]
			},
			yAxis: {
				min: 0,
				max: 220,
				minorTickInterval: 'auto',
				minorTickWidth: 1,
				minorTickLength: 20,
				minorTickPosition: 'inside',
				minorTickColor: '#666',
				tickPixelInterval: 50,
				tickWidth: 2,
				tickPosition: 'inside',
				tickLength: 30,
				tickColor: '#666',
				title: {
					text: 'NEDOCS',
					style: {
						color: '#771480',
						fontWeight: 'bold',
						fontSize: '30px',
					}
				},
				labels: {
					step: 2,
					rotation: 'auto',
					distance: -45,
				},
				plotBands: [{
					from: 0,
					to: 20,
					thickness: '10%',
					color: '#00b050',
				}, {
					from: 20,
					to: 60,
					thickness: '10%',
					color: '#92d050',
				}, {
					from: 60,
					to: 100,
					thickness: '10%',
					color: '#ffff00',
				}, {
					from: 100,
					to: 140,
					thickness: '10%',
					color: '#ffc000',
				}, {
					from: 140,
					to: 180,
					thickness: '10%',
					color: '#ff9900',
				}, {
					from: 180,
					to: 200,
					thickness: '10%',
					color: '#ff0000',
				}, {
					from: 200,
					to: 1000,
					thickness: '10%',
					color: '#700000' 
				}]
			},
			tooltip: {
				formatter: function() {
					return '<b>'+ this.series.name +': '+ this.y + '</b>';
				}
			},
			series: series_data
		// }, function(chtNedocsNow) {
		// 	var init_val = series_data[0]['data'][0];
		// 	var inc = 1;
		// 	var animasi = setInterval(function () {
		// 		var point = chtNedocsNow.series[0].points[0],
		// 			new_val;
		// 		inc = Math.round((Math.random() - 0.5) * 10);
		// 		new_val = init_val + inc;
		// 		point.update(new_val);
		// 	}, 100);
		});
	}

	function loadChtNedocsNow(unitx) {
		if (intvNedocsNow) {
			clearInterval(intvNedocsNow);
		}
		$.ajax({
			url: "<?php echo site_url('main/dashboard/load_chart_nedocs_now') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				jenis_igd: '<?php echo $jenis_igd ?>',
				unit: unitx
			},
			cache: false,
		})
		.done(function(respon) {
			setChtNedocsNow(respon);
			$('#nedocsStatus').html(respon[0]['status']);
			intvNedocsNow = setInterval(function() {
				setChtNedocsNow(respon);
			},animate_interval);

			if (enable_auto_reload) {
				setTimeout(loadChtNedocsNow, reload_interval);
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