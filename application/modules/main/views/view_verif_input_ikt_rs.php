<style>
.segment-tab {cursor: pointer; background-color: #DDDDDD; color: #000;}
.active-segment-tab {cursor: pointer; background-color: #29abe0 !important; color: #fff !important;}
.panel-loading { background: transparent url('<?php echo base_url('assets/img/spinner-box.gif') ?>') center center no-repeat; }
.panel-loading > * { opacity: 0.2; }
#template-body { min-height: 200px; }
#tab-content-utama{
	border: 1px solid ;
}

.nav-tabs>li.active>a, .nav-tabs>li.active>a:hover, .nav-tabs>li.active>a:focus {
    color: #ffffff;
    background-color: #29abe0;
    border-color: #29abe0;
    border-bottom-color: transparent;
    cursor: default;
}
.nav_year{
	margin-left: 3px;
	margin-bottom: 10px;
	cursor: pointer;
    background-color: #DDDDDD;
    color: #000;
}
.nav_year:hover{
	color: #490909;
}
.active_nav_year{
	color: #ffffff;
    background-color: #29abe0;
    border-color: #29abe0;
    cursor: default;
    text-decoration: none;
}
.active_nav_year:hover{
	color: #ffffff;
}
.nav_kategori{
	margin-left: 3px;
	margin-bottom: 10px;
	cursor: pointer;
    background-color: #DDDDDD;
    color: #000;
}
.nav_kategori:hover{
	color: #490909;
}
.active_nav_kategori{
	color: #ffffff;
    background-color: #29abe0;
    border-color: #29abe0;
    cursor: default;
    text-decoration: none;
}
.active_nav_kategori:hover{
	color: #ffffff;
}

.nav_parent_mst_ikt{
	margin-left: 3px;
	margin-bottom: 10px;
	cursor: pointer;
    background-color: #DDDDDD;
    color: #000;
}
.nav_parent_mst_ikt:hover{
	color: #490909;
}
.active_nav_parent_mst_ikt{
	color: #ffffff;
    background-color: #29abe0;
    border-color: #29abe0;
    cursor: default;
    text-decoration: none;
}
.active_nav_parent_mst_ikt:hover{
	color: #ffffff;
}
</style>

<div style="margin-bottom: 10px;">
<div class="row full-width">
    <div class="col-xs-12 subheader">
        <h3 class="panel-title"><span class="blinker"><?php echo $title ?></span></h3>
    </div>
</div>
<div class="container" id="container_navigasi">
	<a class="btn nav_kategori" data-kategori_ikt="1">IKT</a>
	<a class="btn nav_kategori" data-kategori_ikt="2">PK</a>
	<a class="btn nav_kategori" data-kategori_ikt="7">IMP RS</a>
	<a class="btn nav_kategori" data-kategori_ikt="8">IMP UNIT</a>
<!-- 	<a class="btn nav_kategori" data-kategori_ikt="3">IKI Dir PMKP</a>
	<a class="btn nav_kategori" data-kategori_ikt="4">IKI Dir POU</a>
	<a class="btn nav_kategori" data-kategori_ikt="5">IKI Dir SDM</a> -->
	<a class="btn nav_kategori" data-kategori_ikt="6">IKT KEMENKEU</a>
	<a class="btn nav_kategori" data-kategori_ikt="9">INM</a>
	<?php
	if($user_id =='748'){
		echo '<a class="btn nav_kategori" data-kategori_ikt="10">KPI</a>';
	}
	?>
	<div id="parent_mst_ikt_wrapper">
		
	</div>
	<?php
		// foreach ($nav_tahun as $key => $value) {
			
		// 	echo '<a class="btn nav_year" data-year="'.$value['TAHUN'].'">'.$value['TAHUN'].'</a>';
		// }
		$year_now = date('Y');
		for ($i=$year_now-5; $i <= $year_now ; $i++) { 
			echo '<a class="btn nav_year" data-year="'.$i.'">'.$i.'</a>';
		}
	?>
	<!-- Nav tabs -->
  <ul id="mst_kategori_rs" class="nav nav-tabs" role="tablist">
  </ul>
</div>
<div class="panel panel-data panel-info">
    <div class="panel-heading">
        <h3 class="panel-title"><strong>Verifikasi Input</strong></h3>
    </div>
    <div id="template-body" class="panel-body">
    </div>
</div>
<div class="container">
	<div class="row">
		<div class="col-sm-12"></div>
	</div>
</div>
</div>

<script type="text/javascript">
	var curr_year = '<?php echo date('Y'); ?>';
	$(document).ready(function(){
		$('a.nav_kategori').on('click', function(e) {
			e.preventDefault();
			if(!$(this).hasClass('active_nav_kategori')){
				$('.nav_kategori').removeClass('active_nav_kategori');
				$(this).addClass('active_nav_kategori');
				$('#parent_mst_ikt_wrapper').empty();
				$('#template-body').empty();
				var kategori_ikt = $(this).data('kategori_ikt');
				$.ajax({
					url: '<?php echo site_url('main/input_ikt_rs/getParentMstIktRs'); ?>',
					type: 'post',
					dataType: 'html',
					data: {
						kategori_ikt : kategori_ikt
					},
					beforeSend: function () {
						$('#container_navigasi').addClass('panel-loading');
					},
					success: function (response, textStatus, jqXHR) {
						$('#mst_kategori_rs').empty();
						$('div#parent_mst_ikt_wrapper').html(response);
						initNavParentMstIktOnClick();
						$('div#parent_mst_ikt_wrapper a:first').click();
					},
					error: function (jqXHR) {
						bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
					},
					complete: function (jqXHR) {
						 $('#container_navigasi').removeClass('panel-loading');
					}
				});
			}
		});

		$('a.nav_year').on('click', function(e) {
			e.preventDefault();
			if(!$(this).hasClass('active_nav_year')){
				$('.nav_year').removeClass('active_nav_year');
				$(this).addClass('active_nav_year');
				var id_mst_ikt_rs = $('#id_mst_ikt_rs').val();
				$('.mst_kategori_rs').empty();
				$('#template-body').empty();
				var tahun = $(this).data('year');
				var id_parent = $('a.active_nav_parent_mst_ikt').data('parent_mst_ikt');

				$.ajax({
					url: '<?php echo site_url('main/input_ikt_rs/getNavMstIktRs'); ?>',
					type: 'post',
					dataType: 'html',
					data: {
						tahun : tahun,
						id_parent : id_parent
					},
					beforeSend: function () {
						$('#container_navigasi').addClass('panel-loading');
					},
					success: function (response, textStatus, jqXHR) {
						if (jqXHR.responseText.indexOf("loginForm") > 0) {
							bootbox.alert("Sesi Anda telah habis. Silakan login kembali.", function () {
								window.location.href = '<?php echo site_url(); ?>';
							});

							return false;
						}
						$('ul#mst_kategori_rs').html(response);
						shownKategoriTab();
						if(id_mst_ikt_rs != '' && id_mst_ikt_rs != undefined){
							$('ul#mst_kategori_rs li a#'+id_mst_ikt_rs).click();
						}
						else{
							$('ul#mst_kategori_rs li:first a.segment-tab').click();
						}
					},
					error: function (jqXHR) {
						if (jqXHR.responseText.indexOf("loginForm") > 0) {
							bootbox.alert("Sesi Anda telah habis. Silakan login kembali.", function () {
								window.location.href = '<?php echo site_url(); ?>';
							});
						} else {
							bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
						}
					},
					complete: function (jqXHR) {
						 $('#container_navigasi').removeClass('panel-loading');
					}
				});
			}
		});
	});

	function initNavParentMstIktOnClick() {
		$('a.nav_parent_mst_ikt').on('click', function(e) {
			e.preventDefault();
			if(!$(this).hasClass('active_nav_parent_mst_ikt')){
				$('.nav_parent_mst_ikt').removeClass('active_nav_parent_mst_ikt');
				$(this).addClass('active_nav_parent_mst_ikt');
				let tahun = $('a.active_nav_year').data('year');
				if(tahun == null){
					$('*[data-year="'+curr_year+'"]').click();					
				}
				else{
					$('a.active_nav_year').removeClass('active_nav_year');
					$('*[data-year="'+tahun+'"]').click();	
				}
			}
		});
	}

	function shownKategoriTab() {
		$('.segment-tab').on('shown.bs.tab', function (e) {
		//$('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
			e.target // newly activated tab
			e.relatedTarget // previous active tab


			//$('#template-body').empty();
			var id = $(this).attr('id');
			// $('#template-body').html(id);
			var url = '<?php echo site_url('main/input_ikt_rs/getTabContent'); ?>';

			$.ajax({
				url: url,
				type: 'post',
				dataType: 'html',
				data: {
					id : id,
					sumber : 'vviir'
				},
				beforeSend: function () {
					$('#template-body').addClass('panel-loading');
				},
				success: function (response, textStatus, jqXHR) {
					if (jqXHR.responseText.indexOf("loginForm") > 0) {
						bootbox.alert("Sesi Anda telah habis. Silakan login kembali.", function () {
							window.location.href = '<?php echo site_url(); ?>';
						});

						return false;
					}
					$('#template-body').html(response);
				},
				error: function (jqXHR) {
					if (jqXHR.responseText.indexOf("loginForm") > 0) {
						bootbox.alert("Sesi Anda telah habis. Silakan login kembali.", function () {
							window.location.href = '<?php echo site_url(); ?>';
						});
					} else {
						bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
					}
				},
				complete: function (jqXHR) {
					 $('#template-body').removeClass('panel-loading');
				}
			});
		});
	}

	
</script>