
<style>
	#push-container {
		position: fixed; 
		bottom: 20px;
		right: 10px;
		z-index: 1000;
	}
	.push-ul {
		list-style: none;
	}
	.push-ul li {
		/*color: #fff;*/
		letter-spacing: 0.07em;
		margin: 5px 0;
		padding: 10px;
		border-radius: 5px;
		box-shadow: 2px 2px 2px #888;
		background-color: #f1c40f;
	}
	.push-ul li h5 {
		margin: -10px -10px 0 -10px;
		padding: 5px;
		text-align: center;
		border-top-left-radius: 5px;
		border-top-right-radius: 5px;
	}
</style>
<div id="push-container">
	<ul class="push-ul">
		<li>
			<h5>Judulnya</h5>
			contoh notifikasi 1
		</li>
		<li>
			contoh notifikasi 2
		</li>
	</ul>
</div>
<script>
	$(document).ready(function() {

		$('.push-ul > li')
		.addClass('animated fadeInUp')
		.prop('title', 'Klik 2x untuk menutup notifikasi')
		.on('dblclick',function(event) {
			$(this).addClass('animated bounceOutRight');
		});
	});
</script>