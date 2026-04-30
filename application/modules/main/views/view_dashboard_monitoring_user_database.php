	<style>
	* { box-sizing: border-box; }
	.even { background-color: #C5E8F8; }
	#jamDigital { font-family: 'Verdana', serif; font-size: 3.5rem; font-size: 3.5vw; text-align: center; font-weight: bold; position: fixed; bottom: 50px; right: 50px; bottom: 2vw; right: 2vw; opacity: 0.2; pointer-events: none; }
	.halaman { padding: 10px 0; font-size: 1.4em; font-style: italic; font-weight: bold; }
	#list-container { padding: 3em 2em; text-align: center; }
	#list-container .panel-body { font-family: monospace; font-weight: bold; font-size: 1em; }
	#left-footer { padding: 1em 3em; font-style: italic; }
	.blinker { font-size: inherit; }
	.panel-default .panel-body { background: #ccc; }
	@media only screen and (max-width: 980px) {
		body { padding-right: 0; padding-left: 0; }
	}
	</style>

	<div id="main-container">
		<?php if (!empty($userdb)): ?>
		<div id="list-container">
			<?php foreach ($userdb as $row): ?>
			<div class="col-lg-2 col-md-3 col-sm-6">
				<?php 
				$color = 'info';
				$today = date('Y/m/d H:i:s');
				$selisih = ceil(selisihTanggal($today, $row['EXPIRY_DATE_SQL']));
				if ($selisih < 0) $color = 'default';
				else if ($selisih <= 14) $color = 'danger blinker';
				else if ($selisih <= 30) $color = 'warning';
				?>
				<div class="panel panel-<?php echo $color ?>">
					<div class="panel-heading"><?php echo $row['USERNAME'] ?></div>
					<div class="panel-body">
						<p>Expiry date: <?php echo $row['EXPIRY_DATE'] ?></p>
						<?php if ($selisih > 0): ?>
						<p><?php echo $selisih ?> hari lagi</p>
						<?php else: ?>
						<p><?php echo abs($selisih) ?> yang lalu</p>
						<?php endif ?>
					</div>
				</div>
			</div>
			<?php endforeach ?>
		</div>
		<?php else: ?>
		<div class="text-center" style="width: 100%; padding: 5rem;">
			<h2>Konstanta list user oracle belum diset.</h2>
		</div>
		<?php endif ?>
	</div>
	<div class="clearfix"></div>
	<div id="left-footer">
		<p>Halaman ini akan otomatis refresh setiap <?php echo $reload_interval_m ?> menit.</p>
	</div>
	<div id="jamDigital">
	</div>


<?php if (!empty($webserver)): ?>
	<script>
	const reload_page_interval = <?php echo $reload_interval_m ?> * 60 * 1000; // per seribu detik
	const enable_auto_reload = true;
	const servertime = <?php echo time(); ?>;
	var tgl = '<?php echo $tgl ?>';

	if (enable_auto_reload) {
		window.onload = setupRefresh;
	};

	function setupRefresh() {
		setTimeout(function() { window.location = window.location.search = '' }, reload_page_interval);
	}


	$(document).ready(function() {
		$("#jamDigital").clock({"calendar":"false","format":"24","langSet":"simrs","timestamp":(servertime*1000)})
	});
	</script>
<?php endif ?>