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
	<div class="row-fluid">
		<div class="span6 cht-container">
			<div id="chtKunjungan" class="cht"></div>
			<div class="row-fluid">
				<div class="span4">
					<p class="center">Total (<span id="kunjunganTglHMin2"></span>) : <span id="kunjunganHMin2">0</span></p>
				</div>
				<div class="span4">
					<p class="center">Total (<span id="kunjunganTglHMin1"></span>) : <span id="kunjunganHMin1">0</span></p>
				</div>
				<div class="span4">
					<p class="center">Total hari ini : <span id="kunjunganHariIni">0</span></p>
				</div>
			</div>
		</div>
		<div class="span6 cht-container">
			<div id="chtPendapatan" class="cht"></div>
			<div class="row-fluid">
				<div class="span4">
					<p class="center">Total (<span id="pendapatanTglHMin2"></span>) : Rp <span id="pendapatanHMin2">0</span></p>
				</div>
				<div class="span4">
					<p class="center">Total (<span id="pendapatanTglHMin1"></span>) : Rp <span id="pendapatanHMin1">0</span></p>
				</div>
				<div class="span4">
					<p class="center">Total hari ini : Rp <span id="pendapatanHariIni">0</span></p>
				</div>
			</div>
		</div>
		<div class="span6 cht-container">
			<div id="chtPasienBaruLama" class="cht"></div>
		</div>
		<div id="tblRuangan" class="span6 cht-container" style="height: 320px; margin: 0;">
			<h4 class="container-title">Informasi Ketersediaan Ruangan dan Tindakan Operasi</h4>
			<div class="row-fluid" style="margin-top: 20px;">
				<div class="span1"></div>
				<div class="span5">
					<table id="tblBed" class="table table-bordered table-stripped table-hover">
						<thead>
							<tr>
								<th colspan="2">Ketersediaan Tempat Tidur Tgl <?php echo date('d-m-Y'); ?></th>
							</tr>
						</thead>
						<tbody>
						</tbody>
					</table>
				</div>
				<div class="span5">
					<table id="tblOperasi" class="table table-bordered table-stripped table-hover">
						<thead>
							<tr>
								<th>Jml Operasi Tgl <?php echo date('d-m-Y'); ?></th>
							</tr>
						</thead>
						<tbody>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
	<script>
	var animate_interval = 6000; // per seribu detik
	var reload_interval = 60000; // per seribu detik
	var reload_page_interval = 600000; // per seribu detik
	var chtKunjungan,chtPendapatan,chtPasienBaruLama;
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
		loadChtKunjungan();
		loadChtPendapatan();
		loadChtPasienBaruLama();
		loadTblRuangan();
	}

	function setChtKunjungan(series_data) {
		chtKunjungan = new Highcharts.Chart({
			colors: ["#0047cc", "#fffb00", "#bc0303", "#ffbf00"],
			chart: {
				type: 'column',
				options3d: {
					enabled: true,
					alpha: 10,
					beta: 10,
					viewDistance: 25,
					depth: 40
				},
				renderTo: 'chtKunjungan'
			},
			title: {
				text: 'Informasi Jumlah Kunjungan',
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
				categories: [
					{
						name: 'Umum',
						categories: <?php echo json_encode($tgl_cat); ?>,
					},
					{
						name: 'JKN PBI',
						categories: <?php echo json_encode($tgl_cat); ?>,
					},
					{
						name: 'JKN Non PBI',
						categories: <?php echo json_encode($tgl_cat); ?>,
					},
					{
						name: 'Lainnya',
						categories: <?php echo json_encode($tgl_cat); ?>,
					},
				],
			},
			yAxis: {
				min: 0,
				title: {
					text: null
				}
			},
			tooltip: {
				formatter: function() {
					return '<b>Tanggal '+ this.x +'</b><br/>'+ this.series.name +': '+ numeral(this.y).format('0,0') +'<br/>'+ 'Total: '+ numeral(this.point.stackTotal).format('0,0');
				}
			},
			plotOptions: {
				column: {
					stacking: 'normal',
					pointPadding: 0,
					borderWidth: 0,
				}
			},
			series: series_data,
			// series: {
			// 	dataLabels: {
			// 		formatter:function() {
			// 			return this.point.name;
			// 		},
			// 	}
			// },
		});
	}

	function setChtPendapatan(series_data) {
		chtPendapatan = new Highcharts.Chart({
			colors: ["#ff3200", "#a9ff97", "#222622", "#7798BF"],
			chart: {
				type: 'column',
				options3d: {
					enabled: true,
					alpha: 10,
					beta: 10,
					viewDistance: 25,
					depth: 40
				},
				renderTo: 'chtPendapatan'
			},
			title: {
				text: 'Informasi Jumlah Pendapatan',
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
				categories: [
					{
						name: 'Umum',
						categories: <?php echo json_encode($tgl_cat); ?>,
					},
					{
						name: 'JKN PBI',
						categories: <?php echo json_encode($tgl_cat); ?>,
					},
					{
						name: 'JKN Non PBI',
						categories: <?php echo json_encode($tgl_cat); ?>,
					},
					{
						name: 'Lainnya',
						categories: <?php echo json_encode($tgl_cat); ?>,
					},
				],
			},
			yAxis: {
				min: 0,
				title: {
					text: null
				},
				labels: {
					formatter: function() {
						if (this.value >= (1000000000)) {
							return (this.value / (1000000000)) + " m";
						} else if (this.value >= (1000000)) {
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
					return '<b>Tanggal '+ this.x +'</b><br/>'+ this.series.name +': '+ numeral(this.y).format('0,0') +'<br/>'+ 'Total: '+ numeral(this.point.stackTotal).format('0,0');
				}
			},
			plotOptions: {
				column: {
					stacking: 'normal',
					pointPadding: 0,
					borderWidth: 0,
				}
			},
			series: series_data
		});
	}

	function setChtPasienBaruLama(series_data) {
		chtPasienBaruLama = new Highcharts.Chart({
			chart: {
				renderTo: 'chtPasienBaruLama'
			},
			title: {
				text: 'Informasi Jumlah Kunjungan Pasien Baru Lama',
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
				categories: <?php echo json_encode($tgl_cat); ?>,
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
					return '<b>Tanggal '+ this.x +'</b><br/>'+ this.series.name +': '+ this.y;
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

	function loadChtKunjungan() {
		$.ajax({
			url: "<?php echo site_url('main/dashboard/load_chart_kunjungan') ?>",
			type: 'POST',
			dataType: 'json',
			data: {},
			cache: false,
		})
		.done(function(respon) {
			if (respon) {
				setChtKunjungan(respon.series);
				$('#kunjunganTglHMin2').text(respon.total.h_min_2.tgl);
				$('#kunjunganTglHMin1').text(respon.total.h_min_1.tgl);
				$('#kunjunganTglHariIni').text(respon.total.h_min_0.tgl);
				$('#kunjunganHMin2').text(numeral(respon.total.h_min_2.total).format('0,0'));
				$('#kunjunganHMin1').text(numeral(respon.total.h_min_1.total).format('0,0'));
				$('#kunjunganHariIni').text(numeral(respon.total.h_min_0.total).format('0,0'));
				setInterval(function() {
					setChtKunjungan(respon.series);
				},animate_interval);
			};

			if (enable_auto_reload) {
				//setTimeout(loadChtKunjungan, reload_interval);
			};
		})
		.fail(function() {
		})
		.always(function() {
		});
	}

	function loadChtPendapatan() {
		$.ajax({
			url: "<?php echo site_url('main/dashboard/load_chart_pendapatan') ?>",
			type: 'POST',
			dataType: 'json',
			data: {},
			cache: false,
		})
		.done(function(respon) {
			if (respon) {
				setChtPendapatan(respon.series);
				$('#pendapatanTglHMin2').text(respon.total.h_min_2.tgl);
				$('#pendapatanTglHMin1').text(respon.total.h_min_1.tgl);
				$('#pendapatanTglHariIni').text(respon.total.h_min_0.tgl);
				$('#pendapatanHMin2').text(numeral(respon.total.h_min_2.total).format('0,0'));
				$('#pendapatanHMin1').text(numeral(respon.total.h_min_1.total).format('0,0'));
				$('#pendapatanHariIni').text(numeral(respon.total.h_min_0.total).format('0,0'));
				setInterval(function() {
					setChtPendapatan(respon.series);
				},animate_interval);
			};

			if (enable_auto_reload) {
				//setTimeout(loadChtPendapatan, reload_interval);
			};
		})
		.fail(function() {
		})
		.always(function() {
		});
	}

	function loadChtPasienBaruLama() {
		$.ajax({
			url: "<?php echo site_url('main/dashboard/load_chart_pasien_baru_lama') ?>",
			type: 'POST',
			dataType: 'json',
			data: {},
			cache: false,
		})
		.done(function(respon) {
			setChtPasienBaruLama(respon);
			setInterval(function() {
				setChtPasienBaruLama(respon);
			},animate_interval);

			if (enable_auto_reload) {
				//setTimeout(loadChtPasienBaruLama, reload_interval);
			};
		})
		.fail(function() {
		})
		.always(function() {
		});
	}

	function loadTblRuangan() {
		$.ajax({
			url: "<?php echo site_url('main/dashboard/load_table_ruang_n_operasi') ?>",
			type: 'POST',
			dataType: 'json',
			data: {},
			cache: false,
		})
		.done(function(respon) {
			if (respon) {
				$('#tblBed tbody').html('').fadeOut();
				$.each(respon.bed, function(i, val) {
					$('#tblBed tbody').append('<tr><td>'+val.NAMA_KELAS+'</td><td style="text-align:right;">'+val.JML+'</td></tr>').fadeIn('fast');
				});
				$('#tblOperasi tbody').html('').fadeOut();
				$.each(respon.operasi, function(i, val) {
					$('#tblOperasi tbody').append('<tr><td>'+val.NAMA_TINDAKAN+'</td><td style="text-align:right;">'+val.JML+'</td></tr>').fadeIn('fast');
				});
			};
			if (enable_auto_reload) {
				//setTimeout(loadTblRuangan, reload_interval);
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