<!DOCTYPE html>
<html lang="en"><head>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <link rel="icon" type="image/png" href="<?php echo base_url('assets/img/'.APP_FAVICON); ?>">
    <title><?php echo !empty($title) ? $title : APP_NAME_LONG ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <script type="text/javascript">
        var base_url = '<?php echo base_url() ?>';
        var site_url = '<?php echo site_url() ?>';
    </script>
    <!-- loading bar -->
    <script type="text/javascript" src="<?php echo base_url('assets/js/pace.min.js') ?>"></script>
    <link href="<?php echo base_url('assets/css/pace-theme-flash.css') ?>" rel="stylesheet">
    <link rel="manifest" href="<?php echo base_url('assets/js/manifest.json') ?>">
    <!-- Le styles -->
    <?php 

    echo '<link href="'.base_url().'assets/css/bootstrap3.min.css" rel="stylesheet">';
    echo '<link href="'.base_url().'assets/css/bootstrap-responsive.css" rel="stylesheet">';           
    ?>
    <?php 
    if (!empty($bootstrap3) && $bootstrap3) {
        echo '<link href="'.base_url().'assets/css/dataTables.bootstrap.min.css" rel="stylesheet">';
        echo '<link href="'.base_url().'assets/css/docs3.css" rel="stylesheet">';
    } 
    ?>
    <link href="<?php echo base_url() ?>assets/css/global/custom-popup.css?v=1.2" rel="stylesheet">
    <link href="<?php echo base_url() ?>assets/css/_plugins.css" rel="stylesheet">
    <link href="<?php echo base_url() ?>assets/css/global/theme_2020.css?d=200504b" rel="stylesheet">

    <!-- Le HTML5 shim, for IE6-8 support of HTML5 elements -->
        <!--[if lt IE 9]>
          <script src="assets/js/html5shiv.js"></script>
      <![endif]-->
        <script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.js"></script>
        <!-- Jquery ui -->
        <script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery-ui-1.10.3.custom.min.js"></script>
        <style>
            #topNotif { margin-top: 5px; line-height: 24px; position: absolute; width: 93%; min-height: 70px; z-index: 10; opacity: 0.95; left: 47%; margin-left: 21px; right: auto; left: auto; text-align: center; color: #FFFFFF; text-shadow: 0px 3px 3px #555; }
            #topNotif a { color: #e6ec88; text-decoration: underline; }
            #judulTopNotif { font-size: 20px; padding: 5px 0 2px 0; }
            #teksTopNotif { font-size: 16px; line-height: 18px; font-family: "Helvetica Neue", Helvetica, Arial, sans-serif; font-weight: normal; }
            .usermanual { width: 100%; padding: 21px 0px; padding: 7px 0px !important; font-weight: bold; color: #fff !important; display: inline-block; margin-bottom: 5px; line-height: 13px; text-align: center; vertical-align: middle; cursor: pointer; }
            a { color: #490909; text-decoration: none; }
            #btnMainMenuSearchModul { position: relative; }
            #keywordMainMenuSearchModul { width: 300px; }
            #containerMainMenuSearchModul { position: absolute; top: 25px; left: 0; z-index: 9999999; }
            #select2-keywordMainMenuSearchModul-results .select2-results__option div.s2title, #select2-drop .select2-result-label div.s2title { margin: 0; font-weight: bold; }
            #select2-keywordMainMenuSearchModul-results .select2-results__option p.s2subtitle, #select2-drop .select2-result-label p.s2subtitle { margin: 0; font-style: italic; font-size: .8em; }
            <?php if (defined('TOP_BANNER') && TOP_BANNER) : ?>
                #top-banner-slider img { max-width: 100%; display: block; height: 100%; width: auto; margin: 0 auto; }
                #temp-top-banner { position: absolute; width: 100%; height: 100%; max-height: 100px; top: 0; left: 0; background: rgba(60, 84, 61, 0.1); z-index: 9; transition: all ease .5s; }
                #temp-top-banner-close { display: block; position: absolute; top: 4px; right: 4px; text-decoration: none; background: #222; color: #eee; padding: 4px 6px; font-size: .9em; border-radius: 4px; }
                #top-banner-slider { margin: 0 auto; position: relative; width: 1200px; height: 100%; max-height: 100px; padding: 0; }
                #top-banner-slider > li { position: absolute; top: 0; left: 0; right: 0; bottom: 0; margin: 0 auto; list-style: none; height: 100%; }
            <?php endif; ?>
        </style>
        <script>
            $(document).ready(function() {
                $(document).on('click', '#topNotif button.close', function(event) {
                    event.preventDefault();
                    $('#topNotif').fadeOut('500');
                });
                $(document).on('click', '#temp-top-banner-close', function(event) {
                    event.preventDefault();
                    $('#temp-top-banner').fadeOut('500');
                });
                if ($('#top-banner-slider').is(':visible')) {
                    $("#top-banner-slider > li:gt(0)").hide();
                    setInterval(function() { 
                      var $cilukba = $('#top-banner-slider > li:first');
                      $cilukba.fadeOut(1000);
                      setTimeout(function() {
                        $cilukba.next().fadeIn(1000).end().appendTo('#top-banner-slider');
                    }, 5000);
                  },  10000);
                };
            });
        </script>
    </head>
    <body data-twttr-rendered="true" data-spy="scroll" data-target=".bs-docs-sidebar" class="default">
        <div id="left-bottom-anim-container"></div>
        <?php get_pengumuman(); ?>
        <!-- Subhead
            ================================================== -->
            <header id="jumbotron" class="jumbotron subhead <?php if (!empty($jumbotron)) { echo $jumbotron; } ?>">
                <?php 
                $dataSettingP = null; //data_seting_presensi(); 
                ?>
                <?php if (!empty($dataSettingP)): ?>
                    <div id="absenQrCode" class="" style="position: absolute;top: 0px;left: 20px;font-weight: bold;font-size: 50px;color: rgba(255,255,255,.9);line-height: 50px; z-index: 99;" >
                        <?php 
                        if(!empty($dataSettingP['TYPE_LOAD']) && $dataSettingP['TYPE_LOAD'] == 'json'){
                            ?>
                            <img src="" alt="" class="imgQrCode" style="height: 89px;">
                            <?php
                        }else if(!empty($dataSettingP['TYPE_LOAD']) && $dataSettingP['TYPE_LOAD'] == 'js'){
                            ?>
                            <div class="contentTimeOut" style="text-align: center; position: absolute; width: 89px; left: 0; right: 0; top: 0; bottom: 0; background: ghostwhite; border: 1px solid #d1d1d1; font-size: 5px; display: none;">
                                <p style="font-size: 11px; color: #262a16; margin-bottom: 5px; margin-top: 5px;">Waktu Habis</p>
                                <p style="font-size: 11px; color: #262a16; margin-bottom: 5px; margin-top: 5px;">
                                    <button  type="button" class="btn btn btn-sm" style="height: 28px;"><i class="fa fa-refresh fa-lg" aria-hidden="true"></i></button>
                                </p>                                
                                <p style="font-size: 11px; color: #262a16; margin-bottom: 5px; margin-top: 5px;">Klik untuk QR Code Baru</p>
                            </div>
                            <div class="contentImage">
                            </div>
                            <?php
                        }else{
                            ?>
                            <img src="" alt="" class="imgQrCode imgQrCode0" style="height: 89px; display: none;">
                            <?php
                        }
                        ?>                        
                    </div>
                <?php endif; ?>
                <?php if (!empty($watermark) && empty($dataSettingP)): ?>
                <div style="position: absolute;top: 15px;left: 25px;font-weight: bold;font-size: 50px;color: rgba(255,255,255,.9);line-height: 50px;" class="">
                    <?php echo $watermark ?>
                </div>
            <?php endif; ?>
            <?php if (TOP_BANNER): $banners = explode('|', TOP_BANNER); ?>
                <div id="temp-top-banner">
                    <a href="javascript:void()" id="temp-top-banner-close">CLOSE BANNER <span class="fa fa-times"></span></a>
                    <ul id="top-banner-slider" class="" style="max-width: 1200px;">
                        <?php foreach ($banners as $banner): ?>
                            <li>
                                <a href="javascript:void()">
                                    <img src="<?php echo base_url('assets/img/banners/'.$banner) ?>" alt="<?php echo $banner ?>" />
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <div class="container">
                <div class="row-fluid">
                    <div class="span7" style="position: relative;">
                        <div class="simrslogotext">
                            <div>
                                <span class="cap blue"><?php echo APP_HEADER ?></span>
                                <span class="subcap"> 
                                    <?php 
                                    echo APP_HEADER_ACCENT .' '; 
                                    if (in_array(ENVIRONMENT, array('development','testing'))) { 
                                        $ci = &get_instance(); 
                                        $ci->load->database(); 
                                        $schema   = !empty($ci->db->schema) ? $ci->db->schema : '';
                                        echo '<small><em>'.$schema.'</em></small>'; 
                                    } ?></span>
                                    <img src="<?php echo base_url('assets/img/RS_32.png') ?>" alt="" class="simrs-symbol hide">
                                    <span class="text-darker">&nbsp;&nbsp;<br/><?php echo APP_NAME_LONG ?> </span>
                                </div>
                                <div><span class="text-darker"><?php echo RS_NAMA_CAPS ?></span><?php echo RS_NAMA_CAPS ? ' - ' : '' ?><span class="text-darker"><?php echo APP_HEADER_SUB ?></span></div>
                            </div>
                        </div>


                    </div>
                </header>


                <div class="container" id="main-window-container">
                    <div id="js_request_notifications"></div>