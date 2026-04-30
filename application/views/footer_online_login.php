
	</div>
	<div>


	</div>

	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-alert.js"></script>
	  <script type="text/javascript" src="/assets/js/jquery.simple.timer.js"></script>
	<!-- Footer
	================================================== -->
	<?php if (false): //disable utisupport due to https ?>
	<div id="icon-chat"></div>
	<?php endif ?>
	<footer class="footer">
		<div class="row-fluid">
			<div class="left"><?php echo strtoupper(APP_NAME) ?>&trade;&nbsp;&copy;&nbsp;<b><?php echo APP_AUTHOR ?></b> <?php echo RS_NAMA ?></div> 
			<?php $username = $this->session->userdata('username') ?: ''; ?>
			<div class="right ontop"><?php echo APP_NAME_LONG ?> <a href="<?php echo RS_WEBSITE ?>"><?php echo RS_NAMA_CAPS ?></a> &copy; <?php echo START_YEAR." - ".date('Y'); ?> | <span style="color: red;"><strong><?php echo $_SERVER['REMOTE_ADDR']; ?></strong> (<?php echo $username ?>)</span> <?php if(false) : ?>| 
				<a href="javascript:void(0);" id="btnLock" class="btn-link" data-toogle="tooltip" data-original-title="sisa session"><strong>Lock</strong></a><?php endif; ?>
			</div>
		</div>
	</footer>

	<!-- Le javascript
	================================================== -->
	<!-- Placed at the end of the document so the pages load faster -->





	<script type="text/javascript">
	<?php if(defined('ENABLE_SERVICE_WORKER') && ENABLE_SERVICE_WORKER === TRUE) : ?>
		if ('serviceWorker' in navigator) {
			console.log('CLIENT: service worker registration in progress.');
			navigator.serviceWorker.register('/sw-simrs.js').then(function() {
				console.log('CLIENT: service worker registration complete.');
			}, function() {
				console.log('CLIENT: service worker registration failure.');
			});
		} else {
			console.log('CLIENT: service worker is not supported.');
		}
	 <?php endif; ?>
	</script>
</body></html>