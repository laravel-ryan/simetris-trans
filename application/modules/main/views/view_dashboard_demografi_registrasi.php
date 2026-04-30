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
			height: 500px;
			margin: 0 !important;
		}
		.cht{
			height: 90%;
			margin: 0 !important;
		}
		.center{
			text-align: center;
			font-weight: bold;
			font-size: 1.1em;
			font-style: italic;
		}
		.custom-legend {
			font-family: "Lucida Grande", "Lucida Sans Unicode", Verdana, Arial, Helvetica, sans-serif;
			padding: 8px;
			font-size: 1.2em;
			font-style: normal;
		}
	</style>
	<div class="row-fluid" id="chtGauge">
		<div class="span7 cht-container">
			<div id="chtIndonesia" class="cht"></div>
			<div class="center"><p id="legendchtIndonesia" class="custom-legend"></p></div>
		</div>
		<div class="span5 cht-container" style="padding-top: 70px">
			<div id="chtKotakab" class="cht"></div> 
			<div class="center"><p id="legendchtKotakab" class="custom-legend"><p id="legendchtKotakabTotal" class="custom-legend"></p></div> 
		</div>
	</div>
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
	});

	function initAll() {
		loadChtIndonesia();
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
					cht.data[idx_before].slice();
				};
				cht.data[idx].slice();
				$('#legend'+div_id).text(cht.data[idx].name+': '+cht.data[idx].y+' pasien');
				idx_before = idx;
				idx = (idx >= jml_data) ? 0 : idx+1;
			}, 1000);
		});
	}

	function loadChtIndonesia() {
		$.ajax({
			url: "<?php echo site_url('main/dashboard/load_chart_demografi_registrasi') ?>",
			type: 'POST',
			dataType: 'json',
			data: {},
			cache: false,
		})
		.done(function(respon) {
			if (respon.data) {
				if (respon.data.indonesia) {
					setChtIndonesia('chtIndonesia', 'Kunjungan berdasarkan asal propinsi di luar <?php echo RS_KOTA ?>', respon.data.indonesia); 
				};
				if (respon.data.yogyakarta) {
					setChtIndonesia('chtKotakab', 'Kunjungan berdasarkan Kab/Kota di <?php echo RS_KOTA ?>', respon.data.yogyakarta); 
					if (respon.total.yogyakarta) {
						$('#legendchtKotakabTotal').text('Total Pasien di <?php echo RS_KOTA ?>: '+respon.total.yogyakarta); 
					};
				};
			};

			if (enable_auto_reload) {
				//setTimeout(loadChtIndonesia, reload_interval);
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