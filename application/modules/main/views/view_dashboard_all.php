<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8">
	<meta charset="utf-8">
	<link rel="icon" type="image/png" href="<?php echo base_url('assets/img/favicon.ico'); ?>">
	<title>Sistem Informasi Manajemen Rumah Sakit</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="">
	<meta name="author" content="">

	<!-- Le styles -->
	<link href="<?php echo base_url() ?>assets/css/bootstrap.css" rel="stylesheet">
	<link href="<?php echo base_url() ?>assets/css/bootstrap-responsive.css" rel="stylesheet">
	<link href="<?php echo base_url() ?>assets/css/docs.css" rel="stylesheet">
	<link href="<?php echo base_url() ?>assets/css/prettify.css" rel="stylesheet">
	<link href="<?php echo base_url() ?>assets/css/jquery.handsontable.full.css" rel="stylesheet">
	<link href="<?php echo base_url() ?>assets/css/jquery-ui-1.10.3.custom.min.css" rel="stylesheet">

	<!-- TAMBAHAN -->
	<link href="<?php echo base_url() ?>assets/css/bootstrap-modal.css" rel="stylesheet">
	<link href="<?php echo base_url() ?>assets/css/general.css" rel="stylesheet">
	<link href="<?php echo base_url() ?>assets/css/font-awesome-403.min.css" rel="stylesheet">

	<!-- Le HTML5 shim, for IE6-8 support of HTML5 elements -->
	<!--[if lt IE 9]>
		<script src="assets/js/html5shiv.js"></script>
	<![endif]-->
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.js"></script>
	<style>
		body, html {
			margin: 0;
			padding: 0;
			height: 100%;
			overflow: hidden;
		}
		#iframeContainer {
			position:absolute;
			left: 0;
			right: 0;
			bottom: 0;
			top: 0px;
		}
		#loading{
			position: absolute;
			left: 50%;
			margin-left: -64px;
			top: 200px;
		}
		.isi {
			position:fixed;
			top:0px;
			left:0px;
			bottom:0px;
			right:0px;
			width:100%;
			height:100%;
			border:none;
			margin:0;
			padding:0;
			overflow:hidden;
			z-index:999999;
		}
		#loading{
			position: absolute;
			left: 50%;
			margin-left: -64px;
			top: 200px;
			z-index: -1;
		}
	</style>
</head>
<body>
	<div id="loading" class="">
		<div class="spinner"></div>
		<div class="div-notif">
			<span id="loading-notif" class="label label-important">Memperbarui data ... </span>
		</div>
	</div>
	<div id="iframeContainer" class="carousel slide">
		<!-- Carousel items -->
		<div id="iframeContainerInner" class="carousel-inner">
			<div id="iframePelayanan" class="item" data-interval="30000">
				<iframe class="isi" width="100%" height="100%" src="<?php echo site_url('main/dashboard/pelayanan') ?>" frameborder="0" style=""></iframe>
			</div>
			<div id="iframePasienKeluar" class="item" data-interval="30000">
				<iframe class="isi" width="100%" height="100%" src="<?php echo site_url('main/dashboard/pasien_keluar') ?>" frameborder="0" style=""></iframe>
			</div>
			<div id="iframeDemografiRegistrasi" class="item" data-interval="30000">
				<iframe class="isi" width="100%" height="100%" src="<?php echo site_url('main/dashboard/demografi_registrasi') ?>" frameborder="0" style=""></iframe>
			</div>
			<div id="iframeNedocs" class="item" data-interval="30000">
				<iframe class="isi" width="100%" height="100%" src="<?php echo site_url('main/dashboard/nedocs') ?>" frameborder="0" style=""></iframe>
			</div>
		</div>
	</div>
	

	<!-- ================================================== -->
	<!-- Placed at the end of the document so the pages load faster -->
	
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-editable.min.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery-ui-1.10.3.custom.min.js"></script>
	
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-transition.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-alert.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-carousel.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.serialize-object.js"></script>
	<!-- format numeral -->
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/numeral.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jqClock.js"></script>
	
	<!-- Jquery ui DO NOT REMOVE THIS LINE!-->	
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.numeric.js"></script>
	
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/vscroller.js"></script>
	<script>
		$(document).ready(function() {
			$('#iframeContainer').carousel({
				pause: "false"
			});
		});
	</script>
</body>
</html>