

	<div id="loading" class="hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
		<div class="spinner"></div>
		<div class="div-notif">
			<span id="loading-notif" class="label label-important">Memperbarui data ... </span>
		</div>
	</div>

	<!-- Footer ================================================== -->
	<footer class="footer">
		<div class="row-fluid">
			<div class="left"><?php echo APP_NAME ?> created by <b><?php echo APP_AUTHOR ?></b> <?php echo RS_NAMA ?></div>
			<div class="scroller">
				<marquee style="width:100%" behavior="scroll" direction="left">
					<span class="tickdate">1 Jan, 2014 | </span><a href="javascript:void(0)">Mari kita sambut & sukseskan implementasi SIMRS Mandiri </a> - <span class="tickdate">19 Oct, 2013 | </span><a href="javascript:void(0)">Mari sukseskan agar rumah sakit bisa meraih standar mutu dari JCI</a> - <span class="tickdate">27 Dec, 2013 | </span><a href="javascript:void(0)">Tips dari K3 untuk melakukan penyimpanan bahan kimia berbahaya secara aman.</a>
				</marquee>
			</div>
			<div class="right">
				<span class="copyright"><?php echo APP_NAME_LONG ?> <a href="<?php echo RS_WEBSITE ?>"><?php echo RS_NAMA ?></a> &copy; <?php echo START_YEAR.'-'.date('Y') ?> | </span><span class="ip-komputer" style="color: red;"><strong><?php echo $_SERVER['REMOTE_ADDR']; ?></strong></span>
			</div>
		</div>
	</footer>

	<!-- ================================================== -->
	<!-- Placed at the end of the document so the pages load faster -->
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery-ui-1.10.3.custom.min.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.serialize-object.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-editable.min.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-transition.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-alert.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-carousel.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-modalmanager.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-modal.js"></script>	
	<?php if (!empty($bootstrap3) && $bootstrap3): ?>
		<script type="text/javascript" src="<?php echo base_url() ?>assets/js/moment.js"></script>
		<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-3.2.0-carousel.js"></script>
		<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-3.2.0-transition.js"></script>
		<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-3.2.0-collapse.js"></script>
		<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootbox.v4.min.js"></script>
	<?php else: ?>
		<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootbox.min.js"></script>
	<?php endif ?>

	<!-- format numeral -->
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/numeral.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jqClock.js"></script>
	
	<!-- Jquery ui DO NOT REMOVE THIS LINE!-->	
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.numeric.js"></script>
	
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/vscroller.js"></script>

	<!-- highcharts addon -->
	<script type="text/javascript" src="<?php echo base_url('assets/js/highcharts/js/modules/exporting.js') ?>"></script>
	<script type="text/javascript" src="<?php echo base_url('assets/js/highcharts/js/grouped-categories.js') ?>"></script>
	<script type="text/javascript" src="<?php echo base_url('assets/js/highcharts/js/highcharts-3d.js') ?>"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/application.js?t=<?php echo uniqid(); ?>"></script>
	<script>
		var servertime = <?php echo time(); ?>;
		$(document).ready(function() {
			<?php if (!empty($jam_on_header)) : ?>
			$("#jamDigitalOnHeader").clock({"calendar":"false","format":"24","langSet":"simrs","timestamp":(servertime*1000)});
			<?php endif; ?>
		});
		/**
		*
		* javascript full-screen window technology - fullscreen mode
		*
		* Copyright 2013, Dhiraj kumar
		* http://www.css-jquery-design.com/
		*/

		// mozfullscreenerror event handler
		function errorHandler() {
			alert('mozfullscreenerror');
		}
		document.documentElement.addEventListener('mozfullscreenerror', errorHandler, false);

		// toggle full screen
		function toggleFullScreen() {
			if (!document.fullscreenElement &&    // alternative standard method
			!document.mozFullScreenElement && !document.webkitFullscreenElement) {  // current working methods
				if (document.documentElement.requestFullscreen) {
					document.documentElement.requestFullscreen();
				} else if (document.documentElement.mozRequestFullScreen) {
					document.documentElement.mozRequestFullScreen();
				} else if (document.documentElement.webkitRequestFullscreen) {
					document.documentElement.webkitRequestFullscreen(Element.ALLOW_KEYBOARD_INPUT);
				}
			} else {
				if (document.cancelFullScreen) {
					document.cancelFullScreen();
				} else if (document.mozCancelFullScreen) {
					document.mozCancelFullScreen();
				} else if (document.webkitCancelFullScreen) {
					document.webkitCancelFullScreen();
				}
			}
		}
	</script>
</body>
</html>