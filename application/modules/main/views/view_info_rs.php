<!--    background: none repeat scroll 0 0 rgba(0, 0, 0, 0.5)  rgb(5, 89, 156)!important;-->
<style>
#myCarousel .item, #myCarousel2 .item { background: none repeat scroll 0 0 rgb(121, 195, 254) !important; border: 0 none !important; border-radius: 4px 4px 4px 4px; box-shadow: 0 3px 5px rgba(0, 0, 0, 0.5) inset, 0 1px 0 rgba(255, 255, 255, 0.1); font-size: 13px !important; height: auto !important; line-height: 16px !important; margin-top: 5px !important; overflow: hidden; padding: 15px 15px 5px 15px; right: 0; top: 0; min-height: 195px; color: #444; }
#myCarousel .item li, #myCarousel2 .item li { line-height: 16px !important; }
.bordered { border: #000 1px solid; padding: 5px; }
div#staticNews { width: 1000px; left: 30%; background: #3b679e; background: -moz-linear-gradient(top, #3b679e 0%, #2b88d9 50%, #207cca 51%, #7db9e8 100%); background: -webkit-gradient(linear, left top, left bottom, color-stop(0%, #3b679e), color-stop(100%, #7db9e8)); filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#3b679e', endColorstr='#7db9e8', GradientType=0); padding: 20px; }
p.title { font: bold 330%/100% Helvetica; line-height: 2.5; text-shadow: 0px 5px 2px #555; color: #fff9d6; }
.image_content { width: 795px; }
.image_div { display: none; max-height: 377px; width: 810px; overflow-y: scroll; border-left: 4px solid; border-right: 4px solid; border-bottom: 4px solid; }
.close_image_div { position: absolute; top: 193px; right: 61px; z-index: 1; display: none; color: #fff; }
.title_image_div { display: none; margin-top: 45px; background-color: #000; width: 818px; height: 30px; }
.title_image { color: #FFFFFF; font-weight: bold; font-size: 15px; line-height: 2em; margin: 4px 4px 4px 4px; }
p.titlepameran { font: bold 300%/100% Helvetica; line-height: 2.5; text-shadow: 0px 5px 2px #555; color: #fff9d6; background-repeat: no-repeat; height: 55px; }
.wallpaper { display: block; width: 100%; height: 100%; position: fixed; top: 0; left: 0; z-index: -9999; background-image: url('<?php echo base_url('assets/img/').WALLPAPER_IMG ?>?v=1.1');  }
</style>

<div class="wallpaper"><!-- <img src="<?php echo base_url() ?>/assets/img/<?php echo WALLPAPER_IMG ?>" class="wallpaper-image"> --></div>

<?php // STATIC NEWS ?>
<div id="staticNews" class="modal hide animated rollIn" tabindex="-1" role="dialog" aria-labelledby="staticNewsLabel" aria-hidden="true">
	<div class="modal-body bg" style="text-align: center;">
	    <p class="titlepameran"><?php echo RS_NAMA_CAPS ?><p>
	    <p class="titlepameran">TANPA KORUPSI</p>
	    <p class="titlepameran">SEHAT BANGSAKU SEHAT NEGERIKU</p><br/><br/><br/>
	    <button type="button" data-dismiss="modal" aria-hidden="true" class="btn btn-primary btn-large"> Lanjutkan </button>
		<br>
	</div>
</div>

<?php if (ENVIRONMENT != 'demo' && $right_flyer) : ?>
<div class="row-fluid">
	<div class="span4">
	<?php //if (!empty($news_id)) : ?>
		<div class="news-wrapper" id="vscroller"></div>
	<?php //endif; ?>
	</div>
	<div class="span8">
		<button class="close close_image_div" type="button">x</button>
		<div class="title_image_div"><span class="title_image"></span></div>
		<div class="image_div" id="1"><img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/insiden_infeksi_RS2013.jpg"></div>
		<div class="image_div" id="2"><img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/monitoring_praktek_kebersihan_tangan_jan2014.jpg"></div>
		<div class="image_div" id="3"><img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/monitoring_praktek_kebersihan_tangan_feb2014.jpg"></div>
		<div class="image_div" id="4">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide1.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide2.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide3.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide4.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide5.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide6.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide7.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide8.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide9.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide10.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide11.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide12.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide13.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide14.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide15.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide16.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide17.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide18.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide19.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide20.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide21.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide22.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide23.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide24.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide25.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/mutu/Slide26.JPG">
		</div>
		<div class="image_div" id="5"><img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/audit_kebersihan_tangan_2014.jpg"></div>
		<div class="image_div" id="6">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/cover_surveilans_2014.jpg">
			<img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/HAI_2014.jpg">
		</div>
		<div class="image_div" id="7"><img class="image_content" src="<?php echo base_url() ?>/assets/img/slide/penelitian.jpg"></div>
		<div class="image_div" id="8">
			<img class="image_content" src="<?php echo base_url() ?>/assets/files/SATUAN PENGAWASAN INTERN (SPI)/Slide1.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/files/SATUAN PENGAWASAN INTERN (SPI)/Slide2.JPG">
		</div>

		<div class="image_div" id="9">
			<img class="image_content" src="<?php echo base_url() ?>/assets/files/SISTEM PENGENDALIAN INTERN PEMERINTAH (SPIP)/Slide1.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/files/SISTEM PENGENDALIAN INTERN PEMERINTAH (SPIP)/Slide2.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/files/SISTEM PENGENDALIAN INTERN PEMERINTAH (SPIP)/Slide3.JPG">
		</div>
		
		<div class="image_div" id="575">
			<img class="image_content" src="<?php echo base_url() ?>/assets/files/HasilSurveiBudayaKeselamatan/Slide1.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/files/HasilSurveiBudayaKeselamatan/Slide2.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/files/HasilSurveiBudayaKeselamatan/Slide3.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/files/HasilSurveiBudayaKeselamatan/Slide4.JPG">
			<img class="image_content" src="<?php echo base_url() ?>/assets/files/HasilSurveiBudayaKeselamatan/Slide5.JPG">
		</div>

	</div>
</div>

<script type="text/javascript">
	$(document).ready(function() {
		<?php 
			if (!empty($news_id)) {
				echo "showPopup($news_id);";
			}
		?>
		// $('#staticNews').modal('show');
		$('#vscroller').vscroller({ newsfeed: '<?php echo site_url("main/info_rs/newsfeed") ?>' });
		
		$(document).on('click', '.close_image_div', function() {
			$('.image_div, .close_image_div, .title_image_div').fadeOut(500);
		});
	});
	function showPopup(argument) {
		var link = $('.news-contents').find('a[href="javascript:showPopup('+argument+')"]');
		var title = link.text();
		$('.title_image_div, .close_image_div , .image_div').fadeOut(500).promise().done(function(){
			$('.title_image').html(title);
		    $('.title_image_div, .close_image_div, #'+argument).fadeIn(500);
		});
	}
</script>
<?php endif; ?>