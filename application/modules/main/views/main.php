<!--    background: none repeat scroll 0 0 rgba(0, 0, 0, 0.5)  rgb(5, 89, 156)!important;-->
<style>
#myCarousel .item, #myCarousel2 .item {
		background: none repeat scroll 0 0 rgb(121, 195, 254) !important;
		border: 0 none !important;
		border-radius: 4px 4px 4px 4px;
		box-shadow: 0 3px 5px rgba(0, 0, 0, 0.5) inset, 0 1px 0 rgba(255, 255, 255, 0.1);
		font-size: 13px !important;
		height: auto !important;
		line-height: 16px !important;
		margin-top: 5px !important;
		overflow: hidden;
		padding: 15px 15px 5px 15px;
		right: 0;
		top: 0;
		min-height: 195px;
		color: #444;
}

#myCarousel .item li, #myCarousel2 .item li {
		line-height: 16px !important;
}

.wallpaper{
		max-height: 300px;
}

.bordered{
	border: #000 1px solid;
	padding: 5px;
}

.wallpaper{
	opacity: 0.3;
	width: 100%;
	height: 100%;
	position: absolute;
	z-index: -9999;
	margin-top: -11px;
	left: 0;
}

.wallpaper img{
	width: 100%;
}

div#staticNews{
	width: 800px;
	left: 37%;
	background: #3b679e;
	background: -moz-linear-gradient(top,  #3b679e 0%, #2b88d9 50%, #207cca 51%, #7db9e8 100%);
	background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,#3b679e), color-stop(50%,#2b88d9), color-stop(51%,#207cca), color-stop(100%,#7db9e8));
	background: -webkit-linear-gradient(top,  #3b679e 0%,#2b88d9 50%,#207cca 51%,#7db9e8 100%);
	background: -o-linear-gradient(top,  #3b679e 0%,#2b88d9 50%,#207cca 51%,#7db9e8 100%);
	background: -ms-linear-gradient(top,  #3b679e 0%,#2b88d9 50%,#207cca 51%,#7db9e8 100%);
	background: linear-gradient(to bottom,  #3b679e 0%,#2b88d9 50%,#207cca 51%,#7db9e8 100%);
	filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#3b679e', endColorstr='#7db9e8',GradientType=0 );
	padding: 20px
}

p{
	color: #fff;
	font: bold 200%/100% Helvetica;
	line-height: 2;
	text-shadow: 0px 3px 3px #555;
}

p.title{
	font: bold 330%/100% Helvetica;
	line-height: 2.5;
	text-shadow: 0px 5px 2px #555;
	color: #fff9d6;
	/*text-shadow:0px 0px 0 rgb(208,208,208), 1px 1px 0 rgb(171,171,171),2px 2px 1px rgba(0,0,0,0.3),2px 2px 1px rgba(0,0,0,0.5),0px 0px 1px rgba(0,0,0,.2);*/
}
</style>

<script type="text/javascript">
	// $(document).ready(function () {
	// 	$('#vscroller').vscroller({ newsfeed: '<?php echo site_url("main/newsfeed") ?>' });
	// });
</script>

<div class="wallpaper"><img src="<?php echo base_url() ?>/assets/img/wallpaper.png"></div>

<div class="news-wrapper" id="vscroller"></div>

<?php // STATIC NEWS ?>
<div id="staticNews" class="modal hide animated rollIn" tabindex="-1" role="dialog" aria-labelledby="staticNewsLabel" aria-hidden="true">
	<div class="modal-body bg" style="text-align: center;">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
		<p class="title">Selamat Datang di <?php echo APP_NAME ?><p> 
		<p><?php echo APP_NAME_LONG ?></p> 
		<p><?php echo RS_NAMA_CAPS ?></p> 
		<br>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function() {
		// $('#staticNews').modal('show');
	});
</script>