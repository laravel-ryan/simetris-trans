<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8">
	<meta charset="utf-8">
	<link rel="icon" type="image/png" href="<?php echo base_url('assets/img/') . APP_FAVICON; ?>">
	<title><?php echo !empty($judul) ? $judul : 'Sistem Informasi Manajemen Rumah Sakit' ?></title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="">
	<meta name="author" content="">

	<!-- Le styles -->
	<link href="<?php echo base_url() ?>assets/css/bootstrap3.min.css" rel="stylesheet">
	<link href="<?php echo base_url() ?>assets/css/bootstrap-simplex.min.css?v=2" rel="stylesheet">
	<link href="<?php echo base_url() ?>assets/css/bootstrap-responsive.css" rel="stylesheet">

	<link href="<?php echo base_url() ?>assets/css/docs3.css" rel="stylesheet">
	<link href="<?php echo base_url() ?>assets/css/prettify.css" rel="stylesheet">
	<link href="<?php echo base_url() ?>assets/css/jquery.handsontable.full.css" rel="stylesheet">
	<link href="<?php echo base_url() ?>assets/css/jquery-ui-1.10.3.custom.min.css" rel="stylesheet">

	<!-- TAMBAHAN -->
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
	<style>
	* { margin: 0; padding: 0; }
	body { font-family: Helvetica, sans-serif; user-select: none; }
	.jumbotron { margin: 0; }
	.jumbotron img { max-width: 100%; }
	.scroller { margin: -2px 0px 0px 5px; overflow: hidden; width: 40%; float: left; padding-top: 2px; }
	.header-title-container { padding: 0; color: #08441a; }
	.title { font-size: 4rem; font-size: 2.1vw; font-weight: 800; text-shadow: none; line-height: .9em; }
	.subtitle { font-size: 3rem; font-size: 1.5vw; font-weight: 600; text-shadow: none; line-height: 1em; }
	.right-header { text-align: right; color: #1B5E20; }
	#mainContainer { min-height: 500px; }
	#loading { position: absolute; left: 50%; margin-left: -64px; top: 200px; }
	.simrslogindiv { display: none !important; }
	.hide { display: none !important; }
	#jumbotron .header { display: flex; }
	#jamDigitalOnHeader { font-family: 'Verdana', serif; font-size: 4vw; text-align: right; font-weight: bold; opacity: 0.8; }
	#jamDigitalOnHeader .clocktime { margin: 0; display: block; line-height: 1em; }
	@media only screen and (max-width: 980px) {
		footer .scroller, footer .copyright { display: none }
	}
	</style>
</head>
<body class="dashboard bs3">
	<header id="jumbotron" class="jumbotron subhead">
		<div class="container" style="width: 100%">
			<div class="header">
				<?php if (!empty($jam_on_header)) : ?>
				<div id="jamDigitalOnHeader"></div>
				<?php endif; ?>
				<?php if (!defined('APP_HEADER_LOGO') || APP_HEADER_LOGO != 'RIGHT') : ?>
				<div class="" style="text-align: center">
					<img style="height: 80px" src="<?php echo base_url('assets/img/'.APP_LOGO) ?>" onclick="javascript:toggleFullScreen()">
				</div>
				<?php endif; ?>
				<div class="" style="flex: 1">
					<div class="left-header header-title-container" onclick="javascript:toggleFullScreen()">
						<h4 id="header-judul" class="title"><?php echo (!empty($judul) ? $judul : 'DASHBOARD'); ?></h4>
						<h5 id="header-subjudul" class="subtitle"><?php echo (!empty($subjudul) ? $subjudul :  $tgl_sekarang); ?></h5>
					</div>
				</div>
				<?php if (!empty($judul_alt)): ?>
				<div class="" style="">
					<div class="right-header header-title-container">
						<h4 id="header-judul-alt" class="title"><?php echo (!empty($judul_alt) ? $judul_alt : ''); ?></h4>
						<h5 id="header-subjudul-alt" class="subtitle"><?php echo (!empty($subjudul_alt) ? $subjudul_alt : ''); ?></h5>
					</div>
				</div>
				<?php endif ?>
				<?php if (!defined('APP_HEADER_LOGO') || APP_HEADER_LOGO != 'LEFT') : ?>
				<div class="" style="text-align: center">
					<a href="<?php echo (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>"><img style="height: 80px" src="<?php echo base_url('assets/img/'.APP_LOGO2) ?>"></a>
				</div>
				<?php endif; ?>
			</div>
		</div>
	</header>