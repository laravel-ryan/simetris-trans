<!DOCTYPE html>
<html lang="id" translate="no">

<head>
  <meta http-equiv="content-type" content="text/html; charset=UTF-8">
  <meta charset="utf-8">
  <link rel="icon" type="image/png" href="<?php echo base_url('assets/img/themes/2024/' . APP_FAVICON); ?>">
  <title><?php echo !empty($title) ? $title : APP_NAME_LONG ?></title>
  <meta name='robots' content='noindex,follow' />
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="google" value="notranslate">
  <meta name="description" content="">
  <meta name="author" content="">
  <script type="text/javascript">
    var base_url = '<?php echo base_url() ?>';
    var site_url = '<?php echo site_url() ?>';
  </script>
  <!-- loading bar -->
  <!-- <script type="text/javascript" src="<?php echo base_url('assets/js/pace.min.js') ?>"></script> -->
  <link href="<?php echo base_url('assets/css/pace-theme-flash.css') ?>" rel="stylesheet">

  <!-- Le styles -->
  <?php
  if (!empty($bootstrap3) && $bootstrap3) {
    echo '<link href="' . base_url() . 'assets/css/bootstrap3.min.css" rel="stylesheet">';
    if (!empty($bootstrap3_simplex) && $bootstrap3_simplex) {
      echo '<link href="' . base_url() . 'assets/css/bootstrap-simplex.min.css?v=2" rel="stylesheet">';
    } else if (!empty($bootstrap3_cerulean) && $bootstrap3_cerulean) {
      echo '<link href="' . base_url() . 'assets/css/bootstrap-cerulean.min.css" rel="stylesheet">';
    } else if (!empty($bootstrap3_sandstone) && $bootstrap3_sandstone) {
      echo '<link href="' . base_url() . 'assets/css/bootstrap-sandstone.min.css?v=1" rel="stylesheet">';
    }
    echo '<link href="' . base_url() . 'assets/css/select2-403.min.css" rel="stylesheet">';
    echo '<link href="' . base_url() . 'assets/css/select2-403-bootstrap3.css" rel="stylesheet">';
    echo '<link href="' . base_url() . 'assets/css/bootstrap3-datetimepicker.min.css" rel="stylesheet">';
    echo '<link href="' . base_url() . 'assets/css/bootstrap-responsive.css" rel="stylesheet">';
    echo '<link href="' . base_url() . 'assets/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet">';
  } else {
    echo '<link href="' . base_url() . 'assets/css/bootstrap.css" rel="stylesheet">';
    echo '<link href="' . base_url() . 'assets/css/bootstrap-datetimepicker.min.css" rel="stylesheet">';
    echo '<link href="' . base_url() . 'assets/css/bootstrap-responsive.css" rel="stylesheet">';
    echo '<link href="' . base_url() . 'assets/css/select2.css" rel="stylesheet">';
  }
  ?>
  <link href="<?php echo base_url() ?>assets/css/prettify.css" rel="stylesheet">
  <link href="<?php echo base_url() ?>assets/css/table-pagination.css" rel="stylesheet">

  <link href="<?php echo base_url() ?>assets/css/bootstrap-editable.css" rel="stylesheet">
  <link href="<?php echo base_url() ?>assets/css/yamm.css" rel="stylesheet">
  <link href="<?php echo base_url() ?>assets/css/autoSuggest.css" rel="stylesheet">
  <link href="<?php echo base_url() ?>assets/css/jquery.dataTables.css" rel="stylesheet">
  <link href="<?php echo base_url() ?>assets/css/dataTables.keyTable.min.css" rel="stylesheet">
  <link href="<?php echo base_url() ?>assets/css/buttons.dataTables-1.6.1.min.css" rel="stylesheet">
  <link href="<?php echo base_url() ?>assets/css/jquery.handsontable.full.css" rel="stylesheet">
  <link href="<?php echo base_url() ?>assets/css/jquery-ui-1.10.3.custom.min.css" rel="stylesheet">
  <link href="<?php echo base_url() ?>assets/plugins/wPaint/lib/wColorPicker.min.css" rel="stylesheet">
  <link href="<?php echo base_url() ?>assets/plugins/wPaint/wPaint.min.css" rel="stylesheet">

  <link href="<?php echo base_url() ?>assets/css/bootstrap-modal.css" rel="stylesheet">
  <link href="<?php echo base_url() ?>assets/css/general.css?v=1.0.2" rel="stylesheet">
  <link href="<?php echo base_url() ?>assets/css/vscroller.css" rel="stylesheet">
  <link href="<?php echo base_url() ?>assets/css/rightposthover.css" rel="stylesheet">
  <link href="<?php echo base_url() ?>assets/css/jquery.fixheadertable.css" rel="stylesheet">
  <link href="<?php echo base_url() ?>assets/css/font-awesome-4.7.0.min.css" rel="stylesheet">
  <link href="<?php echo base_url() ?>assets/css/animate.css" rel="stylesheet">
  <link href="<?php echo base_url() ?>assets/css/jquery.ml-keyboard.css" rel="stylesheet">
  <link href="<?php echo base_url() ?>assets/css/toastr.min.css?date=20190131a" rel="stylesheet">
  <?php
  if (!empty($bootstrap3) && $bootstrap3) {
    echo '<link href="' . base_url() . 'assets/css/dataTables.bootstrap.min.css" rel="stylesheet">';
    echo '<link href="' . base_url() . 'assets/css/docs3.css?v=240206a" rel="stylesheet">';
  } else {
    echo '<link href="' . base_url() . 'assets/css/docs.css?v=240206a" rel="stylesheet">';
  }
  ?>
  <link href="<?php echo base_url() ?>assets/plugins/dnCalendar/css/dncalendar-skin.css?v=240104a" rel="stylesheet">
  <link href="<?php echo base_url() ?>assets/css/global/custom-popup.css?v=1.2" rel="stylesheet">
  <link href="<?php echo base_url() ?>assets/css/_plugins.css" rel="stylesheet">
  <link href="<?php echo base_url() ?>assets/css/global/theme_<?php echo APP_THEME ?>.css?d=240206a" rel="stylesheet">

  <!-- Le HTML5 shim, for IE6-8 support of HTML5 elements -->
  <!--[if lt IE 9]>
      <script src="assets/js/html5shiv.js"></script>
    <![endif]-->
  <script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.js"></script>
  <!-- Jquery ui -->
  <script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery-ui-1.10.3.custom.min.js"></script>
  <style>
    :root {
      --warna-red: #EE0000;
      --warna-white: #FAFAFA;
      --warna-orange: #F47C3C;
    }

    #topNotif {
      margin-top: 5px;
      line-height: 24px;
      position: absolute;
      width: 93%;
      min-height: 70px;
      z-index: 10;
      opacity: 0.95;
      left: 47%;
      margin-left: 21px;
      right: auto;
      left: auto;
      text-align: center;
      color: #FFFFFF;
      text-shadow: 0px 3px 3px #555;
    }

    #topNotif a {
      color: #e6ec88;
      text-decoration: underline;
    }

    #judulTopNotif {
      font-size: 20px;
      padding: 5px 0 2px 0;
    }

    #teksTopNotif {
      font-size: 16px;
      line-height: 18px;
      font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
      font-weight: normal;
    }

    .usermanual {
      width: 100%;
      padding: 21px 0px;
      padding: 7px 0px !important;
      font-weight: bold;
      color: #fff !important;
      display: inline-block;
      margin-bottom: 5px;
      line-height: 13px;
      text-align: center;
      vertical-align: middle;
      cursor: pointer;
    }

    a {
      color: #490909;
      text-decoration: none;
    }

    #container-header-notif {
      position: relative;
      color: var(--warna-red);
    }

    #container-header-notif .bell {
      color: inherit !important;
    }

    #container-header-notif .bell:hover i {
      animation: ringabell 4s .2s ease-in-out infinite;
      transform-origin: 50% 4px;
    }

    @keyframes ringabell {
      0% {
        transform: rotate(0);
      }

      1% {
        transform: rotate(30deg);
      }

      3% {
        transform: rotate(-28deg);
      }

      5% {
        transform: rotate(34deg);
      }

      7% {
        transform: rotate(-32deg);
      }

      9% {
        transform: rotate(30deg);
      }

      11% {
        transform: rotate(-28deg);
      }

      13% {
        transform: rotate(26deg);
      }

      15% {
        transform: rotate(-24deg);
      }

      17% {
        transform: rotate(22deg);
      }

      19% {
        transform: rotate(-20deg);
      }

      21% {
        transform: rotate(18deg);
      }

      23% {
        transform: rotate(-16deg);
      }

      25% {
        transform: rotate(14deg);
      }

      27% {
        transform: rotate(-12deg);
      }

      29% {
        transform: rotate(10deg);
      }

      31% {
        transform: rotate(-8deg);
      }

      33% {
        transform: rotate(6deg);
      }

      35% {
        transform: rotate(-4deg);
      }

      37% {
        transform: rotate(2deg);
      }

      39% {
        transform: rotate(-1deg);
      }

      41% {
        transform: rotate(1deg);
      }

      43% {
        transform: rotate(0);
      }

      100% {
        transform: rotate(0);
      }
    }

    #container-header-notif .badge {
      background: transparent;
      color: #558b2f;
      position: absolute;
      left: 25px;
      top: -2px;
      padding: 2px;
      font-size: .7em;
      font-weight: 400;
    }

    .bs3 #container-header-notif .badge {
      top: 2px;
    }

    #container-header-notif .notif-list {
      position: absolute;
      right: 40px;
      top: 5px;
      z-index: 990;
      width: 250px;
      transform: scale(0);
      transform-origin: 100% 0;
      transition: transform .3s ease-in-out;
      min-height: 30px;
      max-height: 50vh;
      overflow-y: scroll;
    }

    #container-header-notif .notif-list.opened {
      transform: scale(1);
    }

    #container-header-notif .notif-list .list-group-item {
      padding: 6px 12px;
      position: relative;
    }

    #container-header-notif .notif-list .list-group-item.with-icon {
      padding: 6px 12px 6px 36px;
    }

    #container-header-notif .notif-list .list-group-item.with-icon .list-group-item-icon {
      font-size: 16px;
      position: absolute;
      left: 10px;
      top: 6px;
      color: inherit;
    }

    #container-header-notif .notif-list .list-group-item-heading {
      font-weight: 600;
      font-size: 12px;
      color: inherit;
    }

    #container-header-notif .notif-list .list-group-item-text {
      font-weight: 400;
      font-size: 12px;
      color: #555;
    }

    #container-header-notif .notif-list .list-group-item.load-more {
      text-align: center;
    }

    #btnMainMenuSearchModul {
      position: relative;
    }

    #keywordMainMenuSearchModul {
      width: 300px;
    }

    #containerMainMenuSearchModul {
      position: absolute;
      top: 25px;
      left: 0;
      z-index: 9999999;
    }

    #select2-keywordMainMenuSearchModul-results .select2-results__option div.s2title,
    #select2-drop .select2-result-label div.s2title {
      margin: 0;
      font-weight: bold;
    }

    #select2-keywordMainMenuSearchModul-results .select2-results__option p.s2subtitle,
    #select2-drop .select2-result-label p.s2subtitle {
      margin: 0;
      font-style: italic;
      font-size: .8em;
    }

    <?php if (defined('TOP_BANNER') && TOP_BANNER) : ?>#top-banner-slider img {
      max-width: 100%;
      display: block;
      height: 100%;
      width: auto;
      margin: 0 auto;
    }

    #temp-top-banner {
      position: absolute;
      width: 100%;
      height: 100%;
      max-height: 100px;
      top: 0;
      left: 0;
      background: rgba(60, 84, 61, 0.1);
      z-index: 9;
      transition: all ease .5s;
    }

    #temp-top-banner-close {
      display: block;
      position: absolute;
      top: 4px;
      right: 4px;
      text-decoration: none;
      background: #222;
      color: #eee;
      padding: 4px 6px;
      font-size: .9em;
      border-radius: 4px;
    }

    #top-banner-slider {
      margin: 0 auto;
      position: relative;
      width: 1200px;
      height: 100%;
      max-height: 100px;
      padding: 0;
    }

    #top-banner-slider>li {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      margin: 0 auto;
      list-style: none;
      height: 100%;
    }

    <?php endif; ?>#footerwm {
      position: fixed;
      left: 20px;
      bottom: 40px;
      z-index: 9999999;
      font-size: 25px;
      font-family: sans-serif;
      font-weight: 900;
      color: #000;
      opacity: .4;
      pointer-events: none;
    }

    #topmenu .navbar-inner.navbar-header {
      background-color: #c2ce23 !important;
    }

    /* ========ES======== */
    .holiday {
      /* background-color: #FACDCD !important; */
      color: #EC1F1F !important;
    }

    .holiday .ui-state-default,
    .holiday .ui-widget-content .ui-state-default,
    .holiday .ui-widget-header .ui-state-default {
      /*border: 1px solid #C60909 !important;
        background: #FACDCD url(images/ui-bg_highlight-soft_100_f6f6f6_1x100.png) 50% 50% repeat-x !important;
        font-weight: bold !important;*/
      background: #FACDCD url(images/ui-bg_highlight-soft_100_f6f6f6_1x100.png) 50% 50% repeat-x !important;
      color: #EC1F1F !important;
    }

    .ui-state-active,
    .ui-widget-content .ui-state-active,
    .ui-widget-header .ui-state-active {
      /* border: 1px solid #7EE699 !important; */
      border: 1px solid #00FF44 !important;
      color: #000000 !important;
      /*background: #E9FDEE !important;
        font-weight: bold !important;
        border-radius: 10px !important;*/
    }

    .ui-datepicker-today .ui-state-default {
      border: 1px solid #0088F7 !important;
      /* color: #7EE699 !important;
        background: #E9FDEE !important; */
    }

    .ui-datepicker-week-end .ui-widget-content .ui-state-default,
    .ui-datepicker-week-end .ui-widget-header .ui-state-default {
      border: 1px solid #ddd;
      background: #f6f6f6 url(images/ui-bg_highlight-soft_100_f6f6f6_1x100.png) 50% 50% repeat-x;
      font-weight: bold;
      color: #EC1F1F;
      background: #FACDCD url(images/ui-bg_highlight-soft_100_f6f6f6_1x100.png) 50% 50% repeat-x !important;
    }

    .ui-datepicker-week-end .ui-state-default,
    .ui-datepicker-week-end .ui-widget-content .ui-state-default,
    .ui-datepicker-week-end .ui-widget-header .ui-state-default {
      color: #EC1F1F !important;
    }

    .ui-datepicker-week-end,
    .weekend,
    .holiday {
      color: #EC1F1F !important;
    }

    <?php if (!empty($panelheadingcolorcss)) echo $panelheadingcolorcss; ?><?php if (!empty($navcolorcss)) echo $navcolorcss; ?>.navbar .nav>li>a {
      color: #000000;
      text-decoration: none;
      text-shadow: none;
    }

    .navbar.fixed,
    footer {
      z-index: 1000;
    }

    .scroller {
      margin: -2px 0px 0px 5px;
      overflow: hidden;
      width: 40%;
      float: left;
      padding-top: 2px;
    }

    span.tickdate {
      font-style: italic;
      opacity: 0.7;
    }

    .ontop {
      position: absolute;
      right: 0;
    }

    #icon-chat {
      background: transparent url('<?php echo base_url(); ?>assets/img/icon-chat.png') center center no-repeat;
      width: 64px;
      height: 64px;
      position: fixed;
      bottom: 10px;
      right: 25px;
      cursor: pointer;
      opacity: .5;
    }

    #icon-chat:hover {
      opacity: 1;
    }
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
        var numBanner = $('#top-banner-slider > li').length;
        setInterval(function() {
          var $cilukba = $('#top-banner-slider > li:first');
          $cilukba.fadeOut(1000);
          setTimeout(function() {
            $cilukba.next().fadeIn(1000).end().appendTo('#top-banner-slider');
          }, 10000);
        }, 11000 * numBanner);
      };
    });
  </script>
</head>
<?php if (!empty($bootstrap3) && $bootstrap3): ?>

  <body data-twttr-rendered="true" data-spy="scroll" data-target=".bs-docs-sidebar" class="default bs3">
  <?php else: ?>

    <body data-twttr-rendered="true" data-spy="scroll" data-target=".bs-docs-sidebar" class="default bs2">
    <?php endif ?>
    <div id="left-bottom-anim-container"></div>
    <?php get_pengumuman(); ?>
    <!-- Subhead
    ================================================== -->
    <header id="jumbotron" class="jumbotron subhead <?php if (!empty($jumbotron)) {
                                                      echo $jumbotron;
                                                    } ?>">


      <div class="container">
        <div class="row-fluid">
          <div class="span6" style="position: relative;">
            <div class="simrslogotext">
              <div>
                <span class="cap blue">
                  <?php echo APP_HEADER ?>

                </span>

                <img src="<?php echo base_url('assets/img/rs_32.png') ?>" alt="" class="simrs-symbol hide">
                <span class="text-darker">&nbsp;&nbsp;<br /><?php echo APP_NAME_LONG ?> </span>
              </div>
              <div><span class="text-darker"><?php echo RS_NAMA_CAPS ?></span><?php echo RS_NAMA_CAPS ? ' - ' : '' ?><span class="text-darker"><?php echo APP_HEADER_SUB ?></span></div>
            </div>
          </div>
          <div class="span6 logo-header-container">
            <?php if (!defined('APP_HEADER_LOGO') || APP_HEADER_LOGO != 'right') : ?>
              <img class="logo-on-header" src="<?php echo base_url('assets/img/') . (APP_LOGO_HEADER_ALT ?: APP_LOGO) ?>" style="height: 100%;">
            <?php endif; ?>

            <div class="btn-simrs-header simrslogindiv">
              <center>
                <p><?php if (!empty($usergroup)) {
                      echo $usergroup;
                    }
                    ?>
                </p>
                <p>
                  <?php
                  if (!empty($userid)) {
                    echo $fullname;
                  } else {
                    echo " Guest";
                  }
                  ?>
                </p>
              </center>
              <center>
                <p>
                  <input id="servertime" type="hidden" value="<?php echo time(); ?>" />
                <div id="clock">Clock</div>
                </p>
              </center>
            </div>
            <?php if (!defined('APP_HEADER_LOGO') || APP_HEADER_LOGO != 'left') : ?>
              <img class="logo-on-header" src="<?php echo base_url('assets/img/') . (APP_LOGO2 ?: APP_LOGO); ?>" style="height: 100%;">
            <?php endif; ?>
          </div>
        </div>
      </div>
    </header>
    <?php if (!empty($top_menu)) : ?>
      <div class="navbar yamm <?php if (!empty($jumbotron)) {
                                echo $jumbotron;
                              } ?>" id="topmenu">
        <div class="navbar-inner navbar-header" style="-webkit-border-radius:0px !important;-moz-border-radius:0px !important;border-radius: 0px !important;">
          <div class="container">
            <?php

            if (empty($defaultappid)) {
              $defaultappid = '';
            }
            if (empty($jumbotron)) {
              $jumbotron = '';
            }
            if (empty($groupid)) {
              $groupid = '';
            }
            $paramsMenu = array();
            if (!empty($bootstrap3)) {
              $paramsMenu['bs3'] = TRUE;
            }

            get_horizontal_menu_session($jumbotron, $defaultappid, $groupid, $grouplist, $paramsMenu);
            ?>
            <!-- </div> -->
          </div>
        </div>
      </div>
    <?php endif; ?>
    <div id="topmenu-anchor"></div>

    <div id="menumodal" class="span12 hide" style="position:fixed;top:41px;left:0px;padding:0px 8px 0px 60px;z-index:33">
      <div id="menubackdrop"></div>
      <div class="row-fluid">
        <div>
          <?php /*getMegaMenu()*/ ?>
        </div>
      </div>
    </div>
    <script type="text/javascript">
      function getServerTime() {
        var servertime = $(".clocktime").html();
        return servertime;
      }

      function getServerDate() {
        var serverdate = $(".clockdate").html();
        return serverdate;
      }

      $(document).on('click', '#menutrigger', function() {
        $("#menumodal").show('fast');
      });
      $(document).on('click', '#menubackdrop', function() {
        $("#menumodal").hide('fast');
      });
      $(document).on('click', '.yamm .dropdown-menu', function(e) {
        e.stopPropagation();
      })
      $(document).on('click', '.nav_menu_aplikasi', function() {
        var id = $(this).attr('id');
        var liid = '#nav_' + id;
        $.ajax({
          type: "POST",
          data: {
            id: 'nav_' + id,
            status: 'open'
          },
          url: "<?php echo site_url('main/set_application_menu'); ?>",
          success: function(data) {

          }
        });
        $(liid).show();
        $('#dropdownModulAplikasi').click();
      });
      $(document).on('click', '.remove_app_menu', function() {
        var liid = $(this).parents('li').attr('id');
        $.ajax({
          type: "POST",
          data: {
            id: liid,
            status: 'close'
          },
          url: "<?php echo site_url('main/set_application_menu'); ?>",
          success: function(data) {

          }
        });
        $(this).parents('li').hide();
      });
      $("#topmenu a").click(function(event) {
        if ($(this).attr('class') == 'grandchildnav') {
          event.preventDefault();
          var maid = $(this).attr('data-maid');
          var url = $(this).attr('href');
          $.ajax({
            type: "POST",
            data: {
              id: maid
            },
            url: "<?php echo site_url('main/set_nav_color'); ?>",
            success: function(data) {
              window.location.href = url;
            }
          });
        } else {
          event.preventDefault();
          var maid = '00';
          var url = $(this).attr('href');
          $.ajax({
            type: "POST",
            data: {
              id: maid
            },
            url: "<?php echo site_url('main/set_nav_color'); ?>",
            success: function(data) {
              window.location.href = url;
            }
          });
        }
      });

      function newDateLocalServer() {
        var tglServer = getServerDate();
        var newTgl = parseInt(tglServer.substring(0, 2));
        var newBln = parseInt(tglServer.substring(3, 5)) - 1;
        var newThn = parseInt(tglServer.substring(6, 10));
        var jamServer = getServerTime();
        var newJam = parseInt(jamServer.substring(0, 2));
        var newMenit = parseInt(parseInt(jamServer.substring(3, 5)));
        var newDetik = parseInt(jamServer.substring(6, 8));
        return new Date(newThn, newBln, newTgl, newJam, newMenit, newDetik, 0);
      }
    </script>
    <div class="container" id="main-window-container">
      <div id="js_request_notifications"></div>
      <?php if (empty($hide_ads)) : ?>

        <div id="rp_list" class="rp_list">
          <ul>
            <li>
              <div>
                <img src="<?php echo base_url() . 'assets/img/rover/' ?>1.jpg" alt="" />
                <span class="rp_title">Berjuang itu adalah soal meraih peluang menjadi pejuang.</span>
                <span class="rp_links">
                  <a target="_blank" href="javascript:void(0)">Article</a>
                  <a target="_blank" href="javascript:void(0)">Demo</a>
                </span>
              </div>
            </li>
            <li>
              <div>
                <img src="<?php echo base_url() . 'assets/img/rover/' ?>2.jpg" alt="" />
                <span class="rp_title">Kata-kata yang lemah dan beradab dapat melembutkan hati dan manusia yang keras.</span>
                <span class="rp_links">
                  <a target="_blank" href="javascript:void(0)">Article</a>
                  <a target="_blank" href="javascript:void(0)">Demo</a>
                </span>
              </div>
            </li>
            <li>
              <div>
                <img src="<?php echo base_url() . 'assets/img/rover/' ?>3.jpg" alt="" />
                <span class="rp_title">Stop writing caption. Go action!</span>
                <span class="rp_links">
                  <a target="_blank" href="javascript:void(0)">Article</a>
                  <a target="_blank" href="javascript:void(0)">Demo</a>
                </span>
              </div>
            </li>
            <li>
              <div>
                <img src="<?php echo base_url() . 'assets/img/rover/' ?>4.jpg" alt="" />
                <span class="rp_title">Tidak ada pohon perjuangan yang berbuah kesia-siaan</span>
                <span class="rp_links">
                  <a target="_blank" href="javascript:void(0)">Article</a>
                  <a target="_blank" href="javascript:void(0)">Demo</a>
                </span>
              </div>
            </li>
            <li>
              <div>
                <img src="<?php echo base_url() . 'assets/img/rover/' ?>5.jpg" alt="" />
                <span class="rp_title">BEKERJA Sebagai MOTIVASI HIDUP, BERAMAL Untuk KESEIMBANGAN HIDUP</span>
                <span class="rp_links">
                  <a target="_blank" href="javascript:void(0)">Article</a>
                  <a target="_blank" href="javascript:void(0)">Demo</a>
                </span>
              </div>
            </li>
          </ul>
        </div>

      <?php endif; ?>

      <?php if (!empty($dataSettingP)): ?>
        <?php if (!empty($dataSettingP['TYPE_LOAD']) && $dataSettingP['TYPE_LOAD'] == 'json'): ?>
          <script type="text/javascript">
            var paramSP = <?php echo json_encode($dataSettingP); ?>;
            var intervalQr;
            $(document).ready(function() {
              var urlSP = "<?php echo site_url('api/absen/qrcodedatajs'); ?>" + "?L_CODE=" + paramSP.L_CODE + "&R_NO=" + paramSP.R_NO + "&INSTALASI=" + paramSP.INSTALASI + "&I_CODE=" + paramSP.I_CODE;
              loadQrCode(urlSP);
              setInterval(function() {
                loadQrCode(urlSP);
              }, 30000);

              function loadQrCode(url) {
                var d = new Date();
                var n = d.getTime();
                url += "&t=" + n;
                $.ajax({
                  type: 'GET',
                  url: url,
                  dataType: 'json',
                  beforeSend: function() {},
                  error: function(xhr, status) {
                    clearInterval(intervalQr);
                  },
                  success: function(res) {
                    clearInterval(intervalQr);
                    if (res.data) {
                      var numberIntervalQr = 0;
                      if (res.data.length > 1) {
                        intervalQr = setInterval(function() {
                          $('#absenQrCode .imgQrCode').prop('src', res.data[numberIntervalQr]);
                          numberIntervalQr++;
                          if (numberIntervalQr == res.data.length) {
                            numberIntervalQr = 0;
                          }
                        }, 2000);
                      } else {
                        $('#absenQrCode .imgQrCode').prop('src', res.data[numberIntervalQr]);
                      }
                    }
                  }
                });
              }
            });
          </script>
        <?php elseif (!empty($dataSettingP['TYPE_LOAD']) && $dataSettingP['TYPE_LOAD'] == 'js'): ?>
          <script type="text/javascript" src="<?php echo base_url() ?>assets/plugins/qrious/dist/qrious.js"></script>
          <script type="text/javascript">
            var paramSP = <?php echo json_encode($dataSettingP); ?>;
            var dataQr = null;
            var intervalQr;
            var timeOutQr = 600000;
            var intervalQrSc;
            var startTimeQr = new Date().getTime();

            $(document).ready(function() {
              var urlSP = "<?php echo site_url('api/absen/qrdata'); ?>" + "?L_CODE=" + paramSP.L_CODE + "&R_NO=" + paramSP.R_NO + "&INSTALASI=" + paramSP.INSTALASI + "&I_CODE=" + paramSP.I_CODE;
              loadQrData(urlSP);
              intervalQrSc = setInterval(function() {
                loadQrData(urlSP);
              }, 30000);

              function changeQr() {
                clearInterval(intervalQr);
                var numberIntervalQr = 0;
                var countImg = $('#absenQrCode .contentImage .imgQrCode').length;
                if (countImg > 1) {
                  intervalQr = setInterval(function() {
                    $('#absenQrCode .imgQrCode').hide();
                    $('#absenQrCode #imgQrCode' + numberIntervalQr).show();
                    numberIntervalQr++;
                    if (numberIntervalQr == countImg) {
                      numberIntervalQr = 0;
                    }
                  }, 2000);
                } else {
                  $('#absenQrCode .imgQrCode' + numberIntervalQr).show();
                }
              }

              function renderQr() {
                if (dataQr) {
                  var numberIntervalQr = 0;
                  $('#absenQrCode .contentImage').html('');
                  for (var i = 0; i < dataQr.length; i++) {
                    dataQr[i];
                    $('#absenQrCode .contentImage').append('<img src="" alt="" class="imgQrCode" id="imgQrCode' + i + '" style="height: 89px; display: none;">');
                    var params = {
                      element: document.getElementById('imgQrCode' + i),
                      size: 89,
                      level: "L",
                      background: "#ffffff",
                      foreground: "#000000",
                      value: dataQr[i]
                    }
                    var obj = jQuery.parseJSON(dataQr[i]);
                    if (obj.I_CODE) {
                      params.foreground = "#0000ff";
                    }
                    new QRious(params);
                  }
                  changeQr();
                }
              }

              function loadQrData(url) {
                var timeNow = (new Date().getTime());
                if ((timeNow - startTimeQr) < timeOutQr) {
                  var d = new Date();
                  var n = d.getTime();
                  url += "&t=" + n;
                  $.ajax({
                    type: 'GET',
                    url: url,
                    dataType: 'json',
                    beforeSend: function() {},
                    error: function(xhr, status) {},
                    success: function(res) {
                      if (res.data) {
                        dataQr = res.data;
                        renderQr();
                      }
                    }
                  });
                } else {
                  $('#absenQrCode .contentTimeOut').show();
                }
              }

              $('#absenQrCode .contentTimeOut').on('click', function(event) {
                $('#absenQrCode .contentTimeOut').hide();
                startTimeQr = new Date().getTime();
                loadQrData(urlSP);
              });
            });
          </script>
        <?php else: ?>
          <script type="text/javascript">
            var paramSP = <?php echo json_encode($dataSettingP); ?>;
            $(document).ready(function() {
              var urlSP = "http://10.100.254.12/phpqrcode/qrcodedata.php?L_CODE=" + paramSP.L_CODE + "&R_NO=" + paramSP.R_NO + "&INSTALASI=" + paramSP.INSTALASI + "&I_CODE=" + paramSP.I_CODE;
              var d = new Date();
              var n = d.getTime();
              $('#absenQrCode .imgQrCode0').prop('src', urlSP + "&KEY=A" + "&t=" + n);
              setInterval(function() {
                var d = new Date();
                var n = d.getTime();
                $('#absenQrCode .imgQrCode0').prop('src', urlSP + "&KEY=A" + "&t=" + n);
              }, 30000);

              var numberIntervalQr = 0;
              var countImg = $('#absenQrCode .imgQrCode').length;
              if (countImg > 1) {
                setInterval(function() {
                  $('#absenQrCode .imgQrCode').hide();
                  $('#absenQrCode .imgQrCode' + numberIntervalQr).show();
                  numberIntervalQr++;
                  if (numberIntervalQr == countImg) {
                    numberIntervalQr = 0;
                  }
                }, 2000);
              } else {
                $('#absenQrCode .imgQrCode' + numberIntervalQr).show();
              }
            });
          </script>
        <?php endif; ?>
      <?php endif; ?>
