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
					<?php if($this->uri->segment(3) == "monitori_todolist" OR $this->uri->segment(2) == "monitori_todolist"){ ?>
						<style type="text/css" media="screen">
							/* #jumbotron {
							    position: relative;
							} */

							#countdown {
							    /* position: absolute; */
							    /* top: 0; */
							    /* right: 60%;  */
							}
						</style>
						<div id="countdown" ></div>
					<?php }?>
				<div class="" style="opacity: 0; margin-left: 90px;">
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
				<?php if($this->uri->segment(3) == "monitori_todolist" OR $this->uri->segment(2) == "monitori_todolist"){ ?>
					<style type="text/css" media="screen">
						/* #jumbotron {
						    position: relative;
						} */

						#countdown {
						    /* position: absolute; */
						    /* top: 0; */
						    /* right: 60%;  */
						}
					</style>
					<div id="countdown" ></div>
				<?php }?>
				<?php if (!defined('APP_HEADER_LOGO') || APP_HEADER_LOGO != 'LEFT') : ?>
				<div class="" style="text-align: center">
					<a href="<?php echo (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>"><img style="height: 80px" src="<?php echo base_url('assets/img/'.APP_LOGO2) ?>"></a>
				</div>
				<?php endif; ?>
			</div>
		</div>
	</header>

<style>
	.simrslogotext{
		position: relative;
	}
	.container{
		width: 100%;
		height: 100%;
	}
	.sidebar{
		height:100%;
		position: fixed;
	}
	.queue{
		border: 2px solid #000000;
		/* background-color: #000000; */

	}
	table{
		font-weight: bold;

	}
	.table th, .table td{
		border-top: 1px solid #88B04B;
		cursor: pointer;
	}
	h5{
		font-size: 14px;
	}
	#header_menu{
		background-color: #88B04B;
		color: #FFFFFF;
		font-size: 18px;
		border: 1px solid #000000;
		text-align: center;
	}

	.title_queue{
		color: rgb(243, 156, 18);
	}
	.enrolled-patients{
		/* background-color: #dd4b39; */
		font-weight: bold;
		font-size: 30px;
		color: #FFFFFF;
		/* height: 85px; */
		/* border: 1px solid #000; */
	}
	.enrolled-patients-loading-time{
		background-color: #dd4b39;
		font-weight: bold;
		font-size: 12px;
		color: #FFFFFF;
		height: 50px;
		border: 1px solid #000;
	}
	.underserved-patients{
		background-color: #88B04B;
		font-weight: bold;
		font-size: 60px;
		color: #FFFFFF;
		/* height: 100px; */
		border: 1px solid #000;
	}
	.underserved-patients_bar{
		height: 20px;
	}
	#content-status img {
		-webkit-filter : hue-rotate(509deg);
		filter : hue-rotate(509deg);
	}
	.number_pasien{
		/* margin-top: 25px; */
		padding-right: 10px;
	}
	.number_pasien_jam{
		/* margin-top: 10px; */
		padding-right: 10px;
	}

	.div_center_text_title{
		/* min-height: 30px;
		display: inline-flex;
		align-items: center; */

		line-height: 30px;
        border: 1px solid #000;
        display: inline-block;
        vertical-align: middle;
		background-color:white;
		font-weight: bold;
	}
	.div_center_text_conten{
		line-height: 50px;
        border: 1px solid #000;
        display: inline-block;
        vertical-align: middle;
		background-color:white;
	}
	.div_center_text_conten_v2{
		line-height: 35px;
        /* border: 1px solid #000; */
        display: inline-block;
        vertical-align: middle;
		background-color:white;
	}

	#jamDigital { font-family: 'Verdana', serif; font-size: 4vw; text-align: right; font-weight: bold; position: fixed; top: 40px; width: 100%; opacity: 0.8; right: 150px; }

	.div_span2{
		background-color: #556e9f;
		border: 1px solid #556e9f;
	}
	.div_span2_border{
		border: 1px solid #556e9f;
	}
</style>

<style type="text/css" media="screen">
	.judul-box{
		color: white;
		text-align: center;
		padding: 5px 0px;
		font-size: 20px;
	}

	/* Untuk browser WebKit seperti Chrome dan Safari */
	.table-responsive::-webkit-scrollbar {
	    width: 8px; /* lebar scroll horizontal */
	    height: 8px; /* tinggi scroll vertikal */
	}

	/* Track */
	.table-responsive::-webkit-scrollbar-track {
	    background: #f1f1f1; /* warna latar belakang track */
	}

	/* Handle */
	.table-responsive::-webkit-scrollbar-thumb {
	    background: #888; /* warna handle */
	    border-radius: 4px; /* border radius handle */
	}

	/* Handle saat digulir (hover) */
	.table-responsive::-webkit-scrollbar-thumb:hover {
	    background: #555; /* warna handle saat hover */
	}

</style>

<br>

<!-- start contoh raw -->
<div class="container-fluid" id="data_monitoringa" style="color: white">
    <?php if(!empty($record_todolist)):?>
    	<?php foreach ($record_todolist as $key => $group) { ?>
	        <div class="span6 div_span2" style="border-radius: 10px;  margin-bottom: 20px;">
	            <div class="row-fluid">
	                <div class="judul-box">TODOLIST (<?=$group['namaUsers']?>)</div>
	            </div>
	            <div class="row-fluid underserved-patients_bar" style="margin-top: 2px; margin-bottom:7px">
	                <div class="span2" style="justify-content: center; display: flex; flex-direction: column; align-items: center;">
	                    <img width="80%;" src="<?php echo base_url()?>/assets/img/<?= ($group['jkUsers'] == "L") ? "Patient_Male_icon-icons.com_75053.ico" : "Patient_Female_icon-icons.com_75052.ico" ?>">
	                </div>

	                <div class="span10" style="padding: 5px;">
	                    <div class="table-responsive" style="height: 170px; overflow: auto;">
	                        <table class="table table-bordered ">
	                            <thead>
	                            	<tr>
	                                    <th colspan="3"></th>
	                                    <th  style="text-align: center;"><span class="badge badge-warning"><?= $group['task_belum'] ?></span></th>
	                                    <th  style="text-align: center;"><span class="badge badge-success"><?= $group['task_selesai'] ?></span></th>
	                                </tr>
	                                <tr>
	                                    <th>NO</th>
	                                    <th>ASAL KEGIATAN</th>
	                                    <th>NAMA KEGIATAN</th>
	                                    <!-- <th>VERIF ANALIS</th> -->
	                                    <!-- <th>ANALIS</th> -->
	                                    <th colspan="2" style="text-align: center;">STATUS</th>
	                                </tr>
	                            </thead>
	                            <tbody>
	                                <?php foreach($group['records'] as $key2 => $todolist){ ?>
	                                    <tr class="">
	                                        <td><?=$key2+1;?></td>
	                                        <td><?= asal_kegiatan($todolist->TTLH_ASAL_KEGIATAN)?></td>
	                                        <td><?=$todolist->TTLH_NAMA_TODO_LIST?></td>
	                                        <!-- <td><?=$todolist->TTLH_IS_VERIF_ANALIS == "" ? '-' : status_verif($todolist->TTLH_IS_VERIF_ANALIS)?></td> -->
	                                        <!-- <td><?=$todolist->NAMA_ANALIS == "" ? '-' : $todolist->NAMA_ANALIS?></td> -->
	                                        <td colspan="2"><?=$todolist->TTLH_IS_SELESAI_HARI_ITU == 0 ? '<span class="badge badge-warning">Belum Selesai</span>' : '<span class="badge badge-success">Selesai</span>'?></td>
	                                    </tr>
	                                <?php } ?>
	                            </tbody>
	                        </table>
	                    </div>
	                </div>
	            </div>
	        </div>
	    <?php } ?>
    <?php else: ?>
    	<center>
    		<div class="sapn6">
    			<div class="card" style="color: black; font-size: 28px; margin-top: 20%;">
	    			<div class="card-body">
	    				BELUM TERDAPAT DATA PADA PERIODE <?= dateIndonesiaLable(date('d-m-Y'))?>
	    				<br>
	    				<i class="fa fa-times" style="font-size: 38px; margin-top: 10px;"></i>
	    			</div>
	    		</div>
    		</div>
    	</center>
    <?php endif; ?>
</div>

<?php 
    function asal_kegiatan($kode){
        switch ($kode) {
            case 1:
                return 'Laporan';
            case 2:
                return 'Mantis';
            case 3:
                return 'Manual';
            default:
                return 'Tidak ditemukan';
        }
    }

    function status_verif($kode) {
	    switch ($kode) {
	        case 0:
	            return 'Belum verif';
	        case 1:
	            return 'sudah verif';
	       default:
	            return 'Tidak ditemukan';
	    }
	}
?>

<style type="text/css" media="screen">
	#filter_divisi .modal-body {
    display: flex;
    justify-content: center;
    align-items: center; /* Tambahkan baris ini */
}

#filter_divisi .grid-container {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

#filter_divisi .card {
    border-radius: 10px;
    width: 150px;
    height: 100px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.9);
    font-size: 16px;
}

#filter_divisi .card-body {
    text-align: center;
    padding: 10px;
    line-height: 1.2;
}


</style>


<div id="filter_divisi" class="modal hide fade modal-center" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-header btn-info">
        <button class="close close-pencarian-pasien" type="button" data-dismiss="modal" aria-hidden="true"><i class="icon-remove icon-white"></i></button>
        <h4>FILTER BY</h4>
    </div>
    <div class="modal-body" style="justify-content: center; text-align: center;">
        <div class="grid-container">
            <div class="card" id="">
                <div class="card-body">
                    Semua
                </div>
            </div>
            <div class="card" id="pj">
                <div class="card-body">
                    Penanggung Jawab
                </div>
            </div>
            <div class="card" id="ss">
                <div class="card-body">
                    System Support
                </div>
            </div>
            <div class="card" id="dev">
                <div class="card-body">
                    Developer
                </div>
            </div>
            <div class="card" id="hw">
                <div class="card-body">
                    Hardware
                </div>
            </div>
        </div>
    </div>
</div>



<div class="modalContainer">
	<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
		<div class="spinner"></div>
		<div class="div-notif">
			<span id="loading-notif" class="label label-important">Mengupdate data ...</span>
		</div>
	</div>
</div>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.countdown360.js"></script> 


<script>
	$(document).ready(function(){
		//open modal untuk pilih menampilkan data berdasarkan PJ, DEV, SS, HW
		var currentUrl = window.location.href;
		// if (currentUrl.indexOf('view=') === -1) {
		// }else{
		// 	$("#filter_divisi").modal('hide');
		// }

		$("#countdown").click(function(){
			$("#filter_divisi").modal('show');
		})


		$('.card').on('click', function() {
		    var id = $(this).attr('id');

		    var currentUrl = window.location.href;
		    var viewIndex = currentUrl.indexOf('view=');

		    if (viewIndex !== -1) {
		        var newUrl = currentUrl.substring(0, viewIndex) + 'view=' + id;
		    } else {
		        var newUrl = currentUrl + (currentUrl.indexOf('?') !== -1 ? '&' : '?') + 'view=' + id;
		    }

		    // Arahkan ke URL baru
		    window.location.href = newUrl;
		});


	})


	var countdownDuration = 180; // 3 menit
    
    // Inisialisasi Countdown360.js
    $('#countdown').countdown360({
        radius: 30,
        seconds: countdownDuration,
        label: ['detik', 'detik'],
        fontColor: '#FFFFFF',
        autostart: true,
        smooth: true,
        onComplete: function () {
            location.reload();
        }
    });

    // Mengatur interval pemutaran ulang halaman setiap 3 menit
    setInterval(function(){
        location.reload();
    }, countdownDuration * 1000);

    // Membuat scroll otomatis
	$(document).ready(function(){
		// Membuat scroll otomatis untuk tabel
		function autoScrollTables() {
		    // Mengambil semua elemen dengan kelas 'table-responsive'
		    var tableContainers = document.querySelectorAll('.table-responsive');

		    // Mengiterasi melalui semua elemen
		    tableContainers.forEach(function(tableContainer) {
		        var scrollTop = tableContainer.scrollTop;
		        var scrollHeight = tableContainer.scrollHeight;
		        var clientHeight = tableContainer.clientHeight;

		        // Jika belum mencapai bagian bawah, scroll ke bawah
		        if (scrollTop + clientHeight < scrollHeight) {
		            tableContainer.scrollTop += 1;
		        } else {
		            // Jika sudah mencapai bagian bawah, kembali ke atas
		            tableContainer.scrollTop = 0;
		        }
		    });
		}

		// Memanggil fungsi autoScrollTables setiap 100ms (atau waktu yang Anda pilih)
		setInterval(autoScrollTables, 150);
	})

</script>