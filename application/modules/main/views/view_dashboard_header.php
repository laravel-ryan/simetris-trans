<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8">
	<meta charset="utf-8">
	<link rel="icon" type="image/png" href="<?php echo base_url('assets/img/') . APP_FAVICON; ?>">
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
	<link href="<?php echo base_url() ?>assets/css/global/theme_<?php echo APP_THEME ?>.css?d=240206a" rel="stylesheet">
	<link href="<?php echo base_url() ?>assets/css/animate.css" rel="stylesheet">

	<!-- Le HTML5 shim, for IE6-8 support of HTML5 elements -->
	<!--[if lt IE 9]>
		<script src="assets/js/html5shiv.js"></script>
	<![endif]-->
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.js"></script>
	<!-- highcharts -->
	<script type="text/javascript" src="<?php echo base_url('assets/js/highcharts/js/highcharts.4.0.3.js') ?>"></script>
	<script type="text/javascript" src="<?php echo base_url('assets/js/highcharts/js/highcharts-more.4.0.3.js') ?>"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/moment.js"></script>
	<style>
	.scroller { margin: -2px 0px 0px 5px; overflow: hidden; width: 40%; float: left; padding-top: 2px; }
	.title { padding-top: 40px; background-repeat: no-repeat; height: 55px; }
	.title-center { text-align: center; font-size: 28px; margin-top: -20px; color: #0A366F; font-weight: bold; line-height: 1.2em; font-family: Tahoma, sans-serif; text-shadow: 0 1px 0 #ccc, 0 2px 0 #c9c9c9, 0 3px 0 #bbb, 0 4px 0 #b9b9b9, 0 5px 0 #aaa, 0 6px 1px rgba(0, 0, 0, .1), 0 0 5px rgba(0, 0, 0, .1), 0 1px 3px rgba(0, 0, 0, .3), 0 3px 5px rgba(0, 0, 0, .2), 0 5px 10px rgba(0, 0, 0, .25), 0 10px 10px rgba(0, 0, 0, .2), 0 20px 20px rgba(0, 0, 0, .15); }
	.subtitle { font-size: 22px; font-family: Verdana, Arial, Helvetica, sans-serif; color: #0A366F; font-weight: normal; }
	#mainContainer { min-height: 500px; }
	#loading { position: absolute; left: 50%; margin-left: -64px; top: 200px; }
	.simrslogindiv { display: none !important; }
	#jumbotron .header { display: flex; }
	#jamDigitalOnHeader { font-family: 'Verdana', serif; font-size: 4vw; text-align: right; font-weight: bold; opacity: 0.8; }
	#jamDigitalOnHeader .clocktime { margin: 0; display: block; line-height: 1em; }
	</style>
</head>
<body class="dashboard">
	<header id="jumbotron" class="jumbotron subhead">
		<div class="container" style="width: 100%">
			<div class="row-fluid header">
				<?php if (!empty($jam_on_header)) : ?>
				<div id="jamDigitalOnHeader"></div>
				<?php else: ?>
				<div class="left-logo" style="opacity: 0; margin-left: 90px;">
					<a href="<?php echo (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>"><img style="height: 80px" src="<?php echo base_url('assets/img/'.APP_LOGO2) ?>"></a>
				</div>
				<?php endif; ?>
				<?php if (!defined('APP_HEADER_LOGO') || APP_HEADER_LOGO != 'RIGHT') : ?>
				<div class="" style="text-align: center">
					<img style="height: 80px" src="<?php echo base_url('assets/img/'.APP_LOGO) ?>" onclick="javascript:toggleFullScreen()">
				</div>
				<?php endif; ?>
				<div class="" style="flex: 1">
					<div class="simrslogotext" onclick="javascript:toggleFullScreen()">
						<h4 id="judulDashboard" class="title-center"><?php echo (!empty($judul) ? $judul : 'DASHBOARD'); ?><br><span class="subtitle"><?php echo $tgl_sekarang; ?></span></h4>
					</div>
				</div>
				<?php if (!defined('APP_HEADER_LOGO') || APP_HEADER_LOGO != 'LEFT') : ?>
				<div class="right-logo" style="text-align: center">
					<a href="<?php echo (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>"><img style="height: 80px" src="<?php echo base_url('assets/img/'.APP_LOGO2) ?>"></a>
				</div>
				<?php endif; ?>
			</div>
		</div>
	</header>