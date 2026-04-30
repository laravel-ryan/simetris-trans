	<style>
	* { box-sizing: border-box; }
	.even { background-color: #C5E8F8; }
	#jamDigital { font-family: 'Verdana', serif; font-size: 3.5rem; font-size: 3.5vw; text-align: center; font-weight: bold; position: fixed; bottom: 50px; right: 50px; bottom: 2vw; right: 2vw; opacity: 0.2; pointer-events: none; }
	.halaman { padding: 10px 0; font-size: 1.4em; font-style: italic; font-weight: bold; }
	#main-container { display: flex; flex-direction: row; flex-wrap: nowrap; align-items: stretch; align-content: stretch; height: 100%; height: calc(100% - 105px); overflow: hidden; }
	#list-dokter-container { width: 500px; width: 26vw; flex-shrink: 0; border-right: 3px solid #0D47A1; position: relative; }
	#list-dokter li { border-bottom: 1px solid #999; font-size: 3.5rem; font-size: 1.8vw; padding: 0.5em 0.4em; color: #000; position: relative; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; padding-right: 3em; line-height: .8em; }
	#list-dokter li.selected { font-weight: bold; color: #0D47A1; font-size: 4.5rem; font-size: 2.2vw;  line-height: .6em; padding-right: 2em; }
	#list-dokter li.selected:after { content: ""; display: block; position: absolute; right: 1.15em; top: 0; width: 0; height: 0; border-top: .8em solid transparent; border-bottom: .8em solid transparent; border-right: .8em solid #0D47A1; }
	#list-dokter li .current-antrian-badge { position: absolute; font-size: 4rem; font-size: 2.1vw; right: 55px; right: 1.4em; top: 7px; top: .15em; font-weight: bold; color: #558B2F; border: 2px solid #558B2F; border-radius: 10px; padding: .2em; }
	#list-dokter li .antrian-sesi { position: absolute; font-size: 4rem; font-size: 2.1vw; right: 0; top: 0;  font-weight: bold; color: #FFF; padding: .4em 0; background: #0D47A1; width: 1.2em; height: 100%; text-align: center;}
	#list-dokter li.selected .current-antrian-badge { display: none; }
	#antrian-container { flex-grow: 1; display: flex; flex-wrap: nowrap; align-items: stretch; align-content: stretch; height: 100%; }
	#antrian-container > div { width: 40%; text-align: center; }
	#current-antrian-container { flex-shrink: 0; width: 400px; }
	.header-pill { font-size: 2rem; font-size: 1.7vw; font-weight: bold; text-align: center; margin: 0 auto; display: inline-block; background: #222; color: #fff; padding: .7em 1em; border-bottom-left-radius: 30px; border-bottom-right-radius: 30px; letter-spacing: .1em; line-height: 1.2em; }
	.header-pill.featured { font-size: 2.5rem; font-size: 2vw; background: #1B5E20; }
	.list-antrian { margin: 50px 20px; text-align: left; }
	.list-antrian span { display: inline-block; background: #C5E1A5; border-radius: .5em; margin: 5px; padding: .3em 0; font-size: 4rem; font-size: 2.1vw; width: 2em; height: 2em; text-align: center; }
	.list-antrian.skipped span { background: #FFEB3B; }
	#current-antrian { margin: 50px 20px 20px; padding: .1em; font-size: 25rem; font-size: 18vw; font-weight: bold; border: 20px solid #1B5E20; border-radius: 50px; background: #fff; color: #1B5E20; line-height: 1em; }
	h2 { margin: 0 0 .5em; line-height: 1em; font-weight: 600; font-size: 3rem; font-size: 1.5vw; }
	#countdown { position: absolute; top: 5px; right: 10px; }
	#list-dokter-container .column-title { background: #0D47A1; color: #fff; font-size: 3.5rem; font-size: 2vw; padding: 0.5em; text-align: left; letter-spacing: .2em; font-weight: bold; margin: 0; min-height: 60px; }
	@media only screen and (max-width: 980px) {
		#current-antrian { font-size: 14rem; font-size: 16vw; }
		#list-dokter-container .column-title { font-size: 2.5rem; font-size: 2.5vw; }
		body { padding-right: 0; padding-left: 0; }
	}
	</style>

	<div id="main-container">
		<?php if (!empty($kode_divisi) || !empty($parent_cara_bayar)) : ?>
		<div id="list-dokter-container">
			<p class="column-title">DOKTER</p>
			<div id="countdown" ></div>
			<ul id="list-dokter" class="nav nav-tabs nav-stacked">
			</ul>
		</div>
		<div id="antrian-container">
			<div id="list-antrian-container">
				<div class="header-pill">DALAM ANTRIAN</div>
				<div class="list-antrian">
				</div>
			</div>
			<div id="current-antrian-container">
				<div class="header-pill featured">SEDANG DILAYANI</div>
				<div id="current-antrian">0</div>
				<div>
					<h2 class="nama-dokter"></h2>
					<h2 class="jam-dokter"></h2>
					<h2 class="nama-poli"></h2>
					<h2 class="nama-divisi"></h2>
				</div>
			</div>
			<div id="skipped-antrian-container">
				<div class="header-pill">TERLEWATI</div>
				<div class="list-antrian skipped">
				</div>
			</div>
		</div>
		<?php else: ?>
		<div class="text-center" style="width: 100%; padding: 5rem;">
			<h2>Kode Poli/Divisi belum diset.</h2>
			<h4>Format: /antrian_dokter_divisi/<em>&lt;{kode_poli_atau_kode_divisi}/{kode_cara_bayar_level_1}&gt;</em></h4>
			<h4>Multiple poli dapat dilakukan dengan menulis kode poli atau divisi dengan dipisahkan tanda plus "+"</h4>
			<h4>Kode cara bayar yang dapat digunakan adalah cara bayar level 1</h4>
			<br>
			<h3>Contoh: </h3>
				<h3><?php echo site_url() ?>/antrian_dokter_divisi/011301</h3>
				<h4>dashboard untuk Poli Penyakit Dalam semua divisi</h4>
				<h3><?php echo site_url() ?>/antrian_dokter_divisi/01130101</h3>
				<h4>dashboard untuk Poli Penyakit Dalam divisi Gastro saja</h4>
				<h3><?php echo site_url() ?>/antrian_dokter_divisi/01130101+01130102</h3>
				<h4>dashboard untuk Poli Penyakit Dalam divisi Gastro dan Nefrologi</h4>
				<h3><?php echo site_url() ?>/antrian_dokter_divisi/011301/05</h3>
				<h4>dashboard untuk Poli Penyakit Dalam semua divisi untuk dokter yang memiliki pasien dengan cara bayar Ikatan Kerjasama saja</h4>
				<h3><?php echo site_url() ?>/antrian_dokter_divisi/0/05</h3>
				<h4>dashboard untuk semua poli untuk dokter yang memiliki pasien dengan cara bayar Ikatan Kerjasama saja</h4>
		</div>
		<?php endif ?>
	</div>
	<div id="jamDigital">
	</div>

	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.countdown360.js"></script> 

<?php if (!empty($kode_divisi) || !empty($parent_cara_bayar)): ?>
	<script>
	const cycle_interval = 5 * 1000; // per seribu detik
	const reload_page_interval = 600 * 1000; // per seribu detik
	const enable_auto_cycle = true;
	const enable_auto_reload = true;
	if (typeof servertime == 'undefined') {
		const servertime = <?php echo time(); ?>;
	}
	const visible_dokter = 10;
	var tgl = '<?php echo $tgl ?>';
	var listDokter = [];
	var $countdown;
	var nextidx = 0;

	if (enable_auto_reload) {
		window.onload = setupRefresh;
	};

	function setupRefresh() {
		setTimeout(function() { window.location = window.location.search = '?idx='+nextidx }, reload_page_interval);
	}

	function initAll() {
		// $('#slideContainer').carousel({
		// 	// interval: reload_interval,
		// 	pause: "false"
		// });
	}

	function pilihDokter (idx) {
		if (idx >= visible_dokter) {
			for (var i = 0; i <= (idx-visible_dokter); i++) {
				$('#list-dokter li:nth-child('+(i+1)+')').addClass('hide')
			}
		} else {
			$('#list-dokter li').removeClass('hide')
		}
		loadAntrianDokter(idx)
	}

	function initCountdown() {
		if (enable_auto_cycle) {
			$countdown = $("#countdown").countdown360({
				radius: 20,
				strokeStyle: "#5689d7",
				fillStyle: "#0D47A1",
				seconds: cycle_interval/1000,
				label: false,
				fontColor: '#FFFFFF',
				autostart: false,
				smooth: true,
				onComplete: function () {
					if (nextidx >= listDokter.length) {
						pilihDokter(0)
					} else {
						pilihDokter(nextidx)
					}
				}
			})
		}
	}

	function loadDokterHariIni() {
		gShowLoading('LOADING')
		$.ajax({
			url: "<?php echo site_url('api/antrian/load_dokter_per_divisi') ?>",
			type: 'GET',
			dataType: 'json',
			data: {
				tanggal: tgl,
				kode_divisi: <?php echo json_encode($kode_divisi) ?>,
				parent_cara_bayar: '<?php echo $parent_cara_bayar ?>',
			},
			cache: false,
		})
		.done(function(respon) {
			if (respon.status) {
				$container = $('#list-dokter');
				$container.html('')
				if (Object.keys(respon.data).length) {
					$.each(respon.data, function(i, val) {
						listDokter.push({
							kode: val.MPG_KODE,
							nama: val.NAMA_LENGKAP,
							sesi: val.SESI,
							kode_divisi: val.KODE_DIVISI ? val.KODE_DIVISI : val.MINS_KODE,
							nama_divisi: val.KODE_DIVISI ? val.NAMA_DIVISI : '',
						})
						$slist = '<li data-kode-dokter="'+val.MPG_KODE+'" data-sesi="'+val.SESI+'" data-jam-dokter="'+val.JAM_AWAL+' - '+val.JAM_AKHIR+'" data-nama-dokter="'+val.NAMA_LENGKAP_DOKTER+'" data-poli="'+val.MINS_NAMA+'" data-kode-divisi="'+val.KODE_DIVISI+'" data-divisi="'+val.NAMA_DIVISI+'">';
						$slist += 'dr. '+val.MPG_NAMA;
						$slist += '<span class="current-antrian-badge">0</span>';
						$slist += '<span class="antrian-sesi">'+val.SESI+'</span>';
						$slist += '</li>';
						$container.append($slist).show('slide', {direction: 'right'}, 500);
					});
				} else {

				}
			};
			<?php if (!empty($idx)): ?>
				if (<?php echo $idx ?> >= listDokter.length) {
					pilihDokter(0)
				} else {
					pilihDokter(<?php echo $idx ?>)
				}
			<?php else: ?>
				pilihDokter(0)
			<?php endif ?>
		})
		.always(function(respon) {
			if (Object.keys(respon.data).length) {
				initCountdown()
			} else {
				bootbox.dialog({ message: '<div class="text-center"><h2>'+respon.msg+'</h2><br><h4>Halaman akan reload otomatis dalam <div id="reload_in" ></div> detik</h4></div>' })
				$("#reload_in").countdown360({
					radius: 20,
					strokeStyle: "#5689d7",
					fillStyle: "#0D47A1",
					seconds: 60,
					label: false,
					fontColor: '#FFFFFF',
					autostart: true,
					smooth: true,
					onComplete: function () {
						window.location = window.location.search = '?idx='+nextidx
					}
				})
			}
			gHideLoading()
		});
	}

	function loadAntrianDokter(idx) {
		if (listDokter.length > 0) {
			loadCurrentAntrianDokter()
			kode_dokter = listDokter[idx]['kode']
			kode_divisi = listDokter[idx]['kode_divisi']
			sesi = listDokter[idx]['sesi']
			if (kode_dokter) {
				$.ajax({
					url: "<?php echo site_url('api/antrian/load_antrian_dokter') ?>",
					type: 'GET',
					dataType: 'json',
					data: {
						tanggal: tgl,
						kode_dokter: kode_dokter,
						kode_divisi: kode_divisi,
						sesi: sesi,
					},
					cache: false,
				})
				.done(function(respon) {
					if (respon.status) {
						$antri = $('#list-antrian-container .list-antrian')
						$antri.html('')
						if (respon.data.antri) {
							$.each(respon.data.antri, function(i, val) {
								$slist = '<span data-no-antrian="'+val.NO_URUT_DOKTER+'">'
								$slist += val.NO_URUT_DOKTER
								$slist += '</span>'
								$antri.append($slist).show('slide', {direction: 'up'}, 500)
							});
						}

						$('#current-antrian').text('0')
						if (respon.data.dilayani.NO_URUT_DOKTER > 0) {
							$('#current-antrian').text(respon.data.dilayani.NO_URUT_DOKTER)
						}

						$absen = $('#skipped-antrian-container .list-antrian')
						$absen.html('')
						if (respon.data.absen) {
							$.each(respon.data.absen, function(i, val) {
								$slist = '<span data-no-antrian="'+val.NO_URUT_DOKTER+'">'
								$slist += val.NO_URUT_DOKTER
								$slist += '</span>'
								$absen.append($slist).show('slide', {direction: 'up'}, 500)
							});
						}
					};
				})
				.always(function() {
					$('#list-dokter li').removeClass('selected')
					$('#list-dokter li:nth-child('+(idx+1)+')').addClass('selected')
					$dokter = $('#list-dokter .selected').data()
					$('.nama-dokter').text($dokter.namaDokter)
					$('.jam-dokter').text('Sesi '+$dokter.sesi + ' jam ' +$dokter.jamDokter)
					<?php if (!empty($kode_divisi) && count($kode_divisi) == 1 && strlen($kode_divisi[0]) > 6): ?>
						$('#header-judul-alt').text($dokter.divisi)
						$('.nama-divisi').text($dokter.divisi)
					<?php else: ?>
						$('#header-judul-alt').text('Poli '+$dokter.poli)
						$('.nama-poli').text('Poli: '+$dokter.poli)
						$('#header-subjudul-alt, .nama-divisi').text($dokter.divisi)
					<?php endif ?>
					nextidx = idx+1
					if ($countdown) {
						$countdown.start()
					}

				});
			} else {
				nextidx = idx+1;
				if ($countdown) {
					$countdown.start()
				}
			}
		}
	}

	function loadCurrentAntrianDokter() {
		if (listDokter.length > 0) {
			$.ajax({
				url: "<?php echo site_url('api/antrian/load_current_antrian_dokter') ?>",
				type: 'GET',
				dataType: 'json',
				data: {
					tanggal: tgl,
					kode_divisi: <?php echo json_encode($kode_divisi) ?>,
				},
				cache: false,
			})
			.done(function(respon) {
				if (respon.status) {
					if (respon.data) {
						$.each(respon.data, function(index, val) {
							let kode = index.split('_')
							if ($('#list-dokter li[data-kode-dokter="'+kode[0]+'"][data-kode-divisi="'+kode[1]+'"][data-sesi="'+kode[2]+'"] span.current-antrian-badge')) {
								$('#list-dokter li[data-kode-dokter="'+kode[0]+'"][data-kode-divisi="'+kode[1]+'"][data-sesi="'+kode[2]+'"] span.current-antrian-badge').text(val.no_antrian)
							} else {
								$('#list-dokter li[data-kode-dokter="'+kode[0]+'"] span.current-antrian-badge').text(val.no_antrian)
							}
						})
					}
				};
			})
			.always(function() {
			});
		} else {
		}
	}

	$(document).ready(function() {
		// initCountdown()
		loadDokterHariIni()
		$("#jamDigital").clock({"calendar":"false","format":"24","langSet":"simrs","timestamp":(servertime*1000)})
		//$('#slideContainer').on('slid', function(event) {
			//if ($('#slideContainerInner .item:last').hasClass('active')) {
				//$('#slideContainer').carousel('pause');
				//setTimeout(loadInfoRuangRawat, reload_interval);
			//};
		//});
	});
	</script>
<?php endif ?>