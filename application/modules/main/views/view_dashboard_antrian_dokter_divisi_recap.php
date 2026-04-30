	<style>
* { box-sizing: border-box; }
body { overflow: hidden; }
::-webkit-scrollbar-track { -webkit-box-shadow: inset 0 0 6px rgba(0, 0, 0, 0.1); background-color: #F5F5F5; border-radius: 10px; }
::-webkit-scrollbar { width: 10px; background-color: #F5F5F5; }
::-webkit-scrollbar-thumb { border-radius: 10px; background-color: #FFF; background-image: -webkit-linear-gradient(top, #e4f5fc 0%, #bfe8f9 50%, #9fd8ef 51%, #2ab0ed 100%); }
.even { background-color: #C5E8F8; }
#jamDigital { font-family: 'Verdana', serif; font-size: 3.5rem; font-size: 3.5vw; text-align: center; font-weight: bold; position: fixed; top: .2em; right: 350px; color: #fff; opacity: 0.2; pointer-events: none; }
.halaman { padding: 10px 0; font-size: 1.4em; font-style: italic; font-weight: bold; }
#main-container { display: flex; flex-direction: row; flex-wrap: nowrap; align-items: stretch; align-content: stretch; height: 100%; height: calc(100% - 105px); overflow: auto; padding: 5px; }
#list-dokter-container { width: 100%; width: 100vw; max-width: 100%; flex-shrink: 0; position: relative; }
#list-dokter { display: flex; flex-wrap: wrap; flex-direction: row; align-content: stretch; justify-content: space-between; align-items: stretch; gap: 1rem; }
#list-dokter li { border: 2px solid #1e7e89; font-size: 3.5rem; font-size: 1.8vw; padding: 0; color: #000; position: relative; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; line-height: .8em; flex: 1 0 30%; height: 15vh; min-height: 135px; display: flex; flex-direction: row; flex-wrap: nowrap; justify-content: flex-start; align-items: stretch; }
#list-dokter li.selected { font-weight: bold; color: #0D47A1; font-size: 4.5rem; font-size: 2.2vw; line-height: .6em; padding-right: 2em; }
#list-dokter li.selected:after { content: ""; display: block; position: absolute; right: 1.15em; top: 0; width: 0; height: 0; border-top: .8em solid transparent; border-bottom: .8em solid transparent; border-right: .8em solid #0D47A1; }
#list-dokter li > div { display: flex; flex-direction: column; flex-wrap: nowrap; justify-content: space-between; align-items: stretch; flex: 1 0 100%; max-width: calc(100% - 100px); }
#list-dokter li > div p { display: block; font-size: 0.9em; font-weight: bold; max-width: 100%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
#list-dokter li > div .nama-dokter { padding: 0 .8rem; margin: .7em 0 0; line-height: 1.5em; }
#list-dokter li > div .nama-poli { padding: 0 .8rem; font-size: 0.6em; font-weight: bold; margin-bottom: 0; color: #1e7e89; }
#list-dokter li > div .nama-divisi { padding: 0 .8rem; font-size: 0.6em; font-weight: normal; margin-bottom: 0; color: #1e7e89; }
#list-dokter li > div .container-sesi { padding: .2em; text-align: center; font-size: 0.6em; font-weight: bold; margin-bottom: 0; color: #143935; background: #d9e01e;  }
#list-dokter li .current-antrian-badge { position: relative; font-size: 4rem; font-size: 3.5vw; font-weight: bold; color: #ffffff; background: #1e7e89; padding: .2em; width: 100px; flex: 0 0 100px; display: flex; justify-content: center; align-items: center; }
#list-dokter li .antrian-sesi { position: absolute; font-size: 3rem; font-size: 1.2vw; left: 0; bottom: 0; font-weight: bold; color: #ccc; padding: .1em 0; background: #0D47A1; width: 100px; text-align: center; display: none; }
#list-dokter li.selected .current-antrian-badge { display: none; }
.header-pill { font-size: 2rem; font-size: 1.7vw; font-weight: bold; text-align: center; margin: 0 auto; display: inline-block; background: #222; color: #fff; padding: .7em 1em; border-bottom-left-radius: 30px; border-bottom-right-radius: 30px; letter-spacing: .1em; line-height: 1.2em; }
.header-pill.featured { font-size: 2.5rem; font-size: 2vw; background: #1B5E20; }
#countdown { position: fixed; top: 12px; right: 10px; }
#list-dokter-container .column-title { background: #0D47A1; color: #fff; font-size: 3.5rem; font-size: 2vw; padding: 0.5em; text-align: left; letter-spacing: .2em; font-weight: bold; margin: 0; min-height: 60px; }
@media only screen and (max-width:980px) {
  #current-antrian { font-size: 14rem; font-size: 16vw; }
  #list-dokter-container .column-title { font-size: 2.5rem; font-size: 2.5vw; }
  body { padding-right: 0; padding-left: 0; }
}
	</style>

	<div id="main-container">
		<?php if (!empty($kode_divisi) || !empty($parent_cara_bayar)) : ?>
		<div id="list-dokter-container">
			<div id="countdown" ></div>
			<ul id="list-dokter" class="">
			</ul>
		</div>
		<?php else: ?>
		<div class="text-center" style="width: 100%; padding: 5rem;">
			<h2>Kode Poli/Divisi belum diset.</h2>
			<h4>Format: /antrian_dokter_divisi_recap/<em>&lt;{kode_poli_atau_kode_divisi}/{kode_cara_bayar_level_1}&gt;</em></h4>
			<h4>Multiple poli dapat dilakukan dengan menulis kode poli atau divisi dengan dipisahkan tanda plus "+"</h4>
			<h4>Kode cara bayar yang dapat digunakan adalah cara bayar level 1</h4>
			<br>
			<h3>Contoh: </h3>
				<h3><?php echo site_url() ?>/antrian_dokter_divisi_recap/011301</h3>
				<h4>dashboard untuk Poli Penyakit Dalam semua divisi</h4>
				<h3><?php echo site_url() ?>/antrian_dokter_divisi_recap/01130101</h3>
				<h4>dashboard untuk Poli Penyakit Dalam divisi Gastro saja</h4>
				<h3><?php echo site_url() ?>/antrian_dokter_divisi_recap/01130101+01130102</h3>
				<h4>dashboard untuk Poli Penyakit Dalam divisi Gastro dan Nefrologi</h4>
				<h3><?php echo site_url() ?>/antrian_dokter_divisi_recap/011301/05</h3>
				<h4>dashboard untuk Poli Penyakit Dalam semua divisi untuk dokter yang memiliki pasien dengan cara bayar Ikatan Kerjasama saja</h4>
				<h3><?php echo site_url() ?>/antrian_dokter_divisi_recap/0/05</h3>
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
	var reload_page_interval = 60 * 1000; // per seribu detik
	const enable_auto_cycle = true;
	const enable_auto_reload = true;
	if (typeof servertime == 'undefined') {
		const servertime = <?php echo time(); ?>;
	}
	const visible_dokter = 10;
	const num_of_cols = 3;
	var tgl = '<?php echo $tgl ?>';
	var listDokter = [];
	var $countdown;
	var nextidx = 0;

	if (enable_auto_reload) {
		window.onload = initCountdown;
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
		// if (idx >= visible_dokter) {
		// 	for (var i = 0; i <= (idx-visible_dokter); i++) {
		// 		$('#list-dokter li:nth-child('+(i+1)+')').addClass('hide')
		// 	}
		// } else {
		// 	$('#list-dokter li').removeClass('hide')
		// }
		loadAntrianDokter(idx)
	}

	function initCountdown() {
		if (enable_auto_cycle) {
			$countdown = $("#countdown").countdown360({
				radius: 20,
				strokeStyle: "#d9e01e",
				fillStyle: "#33b2a2",
				seconds: reload_page_interval/1000,
				label: false,
				fontColor: '#FFFFFF',
				autostart: false,
				smooth: true,
				onComplete: function () {
					window.location = window.location.search = '?'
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
					var emptySpace = 0;
					var cnt = 0;
					$.each(respon.data, function(i, val) {
						cnt++
						emptySpace = cnt % num_of_cols
						listDokter.push({
							kode: val.MPG_KODE,
							nama: val.NAMA_LENGKAP,
							sesi: val.SESI,
							kode_divisi: val.KODE_DIVISI ? val.KODE_DIVISI : val.MINS_KODE,
							nama_divisi: val.KODE_DIVISI ? val.NAMA_DIVISI : '',
						})
						$slist = '<li data-kode-dokter="'+val.MPG_KODE+'" data-sesi="'+val.SESI+'" data-jam-dokter="'+val.JAM_AWAL+' - '+val.JAM_AKHIR+'" data-nama-dokter="'+val.NAMA_LENGKAP_DOKTER+'" data-poli="'+val.MINS_NAMA+'" data-kode-divisi="'+val.KODE_DIVISI+'" data-divisi="'+val.NAMA_DIVISI+'">';
						$slist += '<span class="current-antrian-badge">0</span>';
						$slist += '<span class="antrian-sesi">SESI '+val.SESI+'</span>';
						$slist += '<div>';
						$slist += `<p class="nama-dokter">${val.MPG_GELAR_DEPAN} ${val.MPG_NAMA}, ${val.MPG_GELAR_BELAKANG}</p>`;
						$slist += '<p class="nama-poli">'+val.MINS_NAMA.toUpperCase()+'</p>';
						$slist += '<p class="nama-divisi">'+val.NAMA_DIVISI.toUpperCase()+'</p>';
						$slist += `<p class="container-sesi">SESI ${val.SESI} <i class="fa fa-clock-o"></i> ${val.JAM_AWAL}-${val.JAM_AKHIR}</p>`;
						// $slist += '<p class="antrian-sesi">'+val.SESI+'</p>';
						$slist += '</div>';
						$slist += '</li>';
						$container.append($slist).show('slide', {direction: 'right'}, 500);
					});
					if (emptySpace > 0) {
						emptySpace = num_of_cols - emptySpace
					}
					for (var i = emptySpace; i > 0; i--) {
						$slist = '<li data-kode-dokter="" data-sesi="" data-jam-dokter="" data-nama-dokter="" data-poli="" data-kode-divisi="" data-divisi="">';
						$slist += '<span class="current-antrian-badge">-</span>';
						$slist += '<div>';
						$slist += `<p class="nama-dokter"></p>`;
						$slist += '</div>';
						$slist += '</li>';
						$container.append($slist).show('slide', {direction: 'right'}, 500);
					}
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
				nextidx = idx+1;
				if ($countdown) {
					$countdown.start()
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
				scrollBody()
			});
		} else {
		}
	}

	function scrollBody() {
		$('#main-container').animate(
			{
				scrollTop: $("#main-container")[0].scrollHeight - ($('body').height() - $('#jumbotron').height() - $('footer').height())
			}, {
				duration: 26 * 1000,
				easing: "linear",
				complete: function () {
					setTimeout(
						() => {
							$('#main-container').scrollTop(0); 
							scrollBody()
						},4000
					)
				}
			}
		);
	}

	$(document).ready(function() {
		loadDokterHariIni()
		$("#jamDigital").clock({"calendar":"false","format":"24","langSet":"simrs","timestamp":(servertime*1000)})
	});
	</script>
<?php endif ?>