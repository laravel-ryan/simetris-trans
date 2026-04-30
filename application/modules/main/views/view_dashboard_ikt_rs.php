<style type="text/css">
.marginTop10 {
    margin-top: 10px;
}

.marginBottom10 {
    margin-bottom: 10px;
}

</style>
<script type="text/javascript" src="<?php echo base_url('assets/js/highcharts/highcharts.6.0.6/code/highcharts.js'); ?>"></script>
<script type="text/javascript" src="<?php echo base_url('assets/js/highcharts/highcharts.6.0.6/code/highcharts-3d.js'); ?>"></script>
<script type="text/javascript" src="<?php echo base_url('assets/js/highcharts/highcharts.6.0.6/code/modules/exporting.js'); ?>"></script>
<script type="text/javascript" src="<?php echo base_url('assets/js/highcharts/highcharts.6.0.6/code/modules/export-data.js'); ?>"></script>
<script type="text/javascript" src="<?php echo base_url('assets/js/highcharts/highcharts.6.0.6/grouped_categories-master/grouped-categories.js'); ?>"></script>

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
	margin-bottom: 0px;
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
	margin-bottom: 0px;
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
	margin-bottom: 0px;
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

.panel
{
    position: relative;
    margin-bottom:6px;
}
.panel-info > .panel-leftheading
{
    color: #31708f;
    background-color: #d9edf7;
    border-color: #bce8f1;
}
.panel-leftheading
{
	width: 95px;
    /*padding: 10px 15px;*/
    border-right: 1px solid transparent;
    border-bottom: 1px solid transparent;
    border-top-right-radius: 3px;
    border-bottom-left-radius: 3px;
    border-bottom-right-radius: 3px;
    height: 100%;
    position: absolute;
    margin: auto;
}

.panel-lefttitle
{
    margin-top: 14%;
    /*margin-top: 0;
    margin-bottom: 0;
    margin-left: 15px;*/
    text-align: center;
    font-size: 14px;
    color: inherit;
}

.panel-rightbody
{
    float: left;
    margin-left: 98px;
    padding: 6px;
}
</style>

<div style="margin-bottom: 10px;">
<div class="row full-width">
    <div class="col-xs-12 subheader">
        <h3 class="panel-title"><span class="blinker"><?php echo $title ?></span></h3>
    </div>
</div>
<div class="container" id="container_navigasi">
<div class="panel panel-info">  
	<div class="panel-leftheading">
      <h3 class="panel-lefttitle">Kategori</h3>
  	</div>
  	<div class="panel-rightbody">
		<a class="btn btn-sm nav_kategori" data-kategori_ikt="1">IKT</a>
		<a class="btn btn-sm nav_kategori" data-kategori_ikt="2">PK</a>
        <a class="btn nav_kategori" data-kategori_ikt="7">IMP RS</a>
        <a class="btn nav_kategori" data-kategori_ikt="8">IMP UNIT</a>
		<!-- <a class="btn btn-sm nav_kategori" data-kategori_ikt="3">IKI Dir PMKP</a>
		<a class="btn btn-sm nav_kategori" data-kategori_ikt="4">IKI Dir POU</a>
		<a class="btn btn-sm nav_kategori" data-kategori_ikt="5">IKI Dir SDM</a>
		<a class="btn btn-sm nav_kategori" data-kategori_ikt="6">IKI Dir KEUANGAN</a> -->
  	</div>
    <div class="clearfix">
    </div>   
</div>

<div class="panel panel-info">  
	<div class="panel-leftheading">
      <h3 class="panel-lefttitle panel-lefttitle-ikt">IKT</h3>
  	</div>
  	<div class="panel-rightbody">
	    <div id="parent_mst_ikt_wrapper">
			<strong>IKT</strong>
		</div>
  	</div>
    <div class="clearfix">
    </div>   
</div>

<div class="panel panel-info">  
	<div class="panel-leftheading">
      <h3 class="panel-lefttitle">Tahun</h3>
  	</div>
  	<div class="panel-rightbody">
	    <?php
			// foreach ($nav_tahun as $key => $value) {
				
			// 	echo '<a class="btn nav_year" data-year="'.$value['TAHUN'].'">'.$value['TAHUN'].'</a>';
			// }
			$year_now = date('Y');
			for ($i=$year_now-1; $i <= $year_now ; $i++) { 
				echo '<a class="btn btn-sm nav_year" data-year="'.$i.'">'.$i.'</a>';
			}
		?>
  	</div>
    <div class="clearfix">
    </div>   
</div>
	<!-- Nav tabs -->
  <ul id="mst_kategori_rs" class="nav nav-tabs" role="tablist">
  </ul>
</div>
<div class="panel panel-data panel-info">
    <div class="panel-heading">
        <!-- <h3 class="panel-title"><span class="blinker">TEMPLATE</span></h3> -->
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
				var namakategori = $(this).text();
				$('.panel-lefttitle-ikt').html(namakategori);
				$('#parent_mst_ikt_wrapper').empty();
				$('#template-body').empty();
				var kategori_ikt = $(this).data('kategori_ikt');
				$.ajax({
					url: '<?php echo site_url('main/dashboard_ikt_rs/getParentMstIktRs'); ?>',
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

		$('#container_navigasi a.nav_kategori:first').click();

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
					url: '<?php echo site_url('main/dashboard_ikt_rs/getNavMstIktRs'); ?>',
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
						alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
					},
					complete: function (jqXHR) {
						$('#container_navigasi').removeClass('panel-loading');
					}
				});
			}
		});
		// $('#container_navigasi a:first').click();
	});

	function initNavParentMstIktOnClick() {
		//$('a.nav_parent_mst_ikt').off('click');
		//console.log( $('a.nav_parent_mst_ikt').data('events') );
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
										console.log(curr_year);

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

			var id = $(this).attr('id');
			var url = '<?php echo site_url('main/dashboard_ikt_rs/getTabContent'); ?>';

			$.ajax({
				url: url,
				type: 'post',
				dataType: 'html',
				data: {
					id : id,
					tahun : $('a.active_nav_year').data('year')
				},
				beforeSend: function () {
					$('#template-body').addClass('panel-loading');
				},
				success: function (response, textStatus, jqXHR) {
					if (jqXHR.responseText.indexOf("loginForm") > 0) {
						alert("Sesi Anda telah habis. Silakan login kembali.", function () {
							window.location.href = '<?php echo site_url(); ?>';
						});

						return false;
					}
					$('#template-body').html(response);
				},
				error: function (jqXHR) {
					if (jqXHR.responseText.indexOf("loginForm") > 0) {
						alert("Sesi Anda telah habis. Silakan login kembali.", function () {
							window.location.href = '<?php echo site_url(); ?>';
						});
					} else {
						alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
					}
				},
				complete: function (jqXHR) {
					 $('#template-body').removeClass('panel-loading');
				}
			});
		});
	}

	
</script>