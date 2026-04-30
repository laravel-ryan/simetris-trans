	<style>
	* { box-sizing: border-box; }
	.even { background-color: #C5E8F8; }
	#jamDigital { font-family: 'Verdana', serif; font-size: 3.5rem; font-size: 3.5vw; text-align: center; font-weight: bold; position: fixed; bottom: 50px; right: 50px; bottom: 2vw; right: 2vw; opacity: 0.2; pointer-events: none; }
	.halaman { padding: 10px 0; font-size: 1.4em; font-style: italic; font-weight: bold; }
	#list-container { padding: 3em 2em; text-align: center; }
	#list-container .panel-body { font-family: monospace; font-weight: bold; font-size: 1em; }
	#left-footer { padding: 1em 3em; font-style: italic; }
	@media only screen and (max-width: 980px) {
		body { padding-right: 0; padding-left: 0; }
	}
	</style>

	<div id="main-container">
		<?php if (!empty($webserver)): ?>
		<div id="list-container">
			<?php foreach ($webserver as $s): ?>
			<div class="col-lg-3 col-md-4 col-sm-6">
				<div class="panel panel-<?php echo $s['tipe'] ?>">
					<div class="panel-heading"><?php echo $s['ip'] ?></div>
					<div class="panel-body">
						<table>
						<?php foreach ($s['stats'] as $kd => $vd): ?>
							<tr>
								<th style="<?php if ($vd === false) echo 'color: #E53935' ?>"><?php echo $kd ?></th>
								<td>
								<?php if ($vd === true): ?>
									<i class="fa fa-check-circle" style="color: #388E3C;"></i>
								<?php elseif ($vd === false) : ?>
									<i class="fa fa-times-circle" style="color: #E53935;"></i>
								<?php else: ?>
									<?php echo $vd ?>
								<?php endif ?>
								</td>
							</tr>
						<?php endforeach ?>
						</table>
					</div>
				</div>
			</div>
			<?php endforeach ?>
		</div>
		<?php else: ?>
		<div class="text-center" style="width: 100%; padding: 5rem;">
			<h2>Konstanta list webserver belum diset.</h2>
		</div>
		<?php endif ?>
	</div>
	<div class="clearfix"></div>
	<div id="left-footer">
		<p>Halaman ini akan otomatis refresh setiap <?php echo $reload_interval_m ?> menit.</p>
		<p>Warna kuning menandakan server tidak merespon</p>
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