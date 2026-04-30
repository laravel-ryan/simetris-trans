<html>
<head>
<meta http-equiv="content-type" content="text/html; charset=UTF-8">
<meta charset="utf-8">
<link rel="icon" type="image/png" href="<?php echo config_item('base_url').'/assets/img/' . APP_FAVICON; ?>">
<title>Sistem Informasi Manajemen Rumah Sakit</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="">
<meta name="author" content="">
<!-- loading bar -->
<script type="text/javascript" src="<?php echo config_item('base_url').'/assets/js/pace.min.js' ?>"></script>
<link href="<?php echo config_item('base_url').'/assets/css/pace-theme-flash.css' ?>" rel="stylesheet">
<!--STYLESHEETS-->
<link href="<?php echo config_item('base_url').'/assets/css/bootstrap3.min.css' ?>" rel="stylesheet" media="screen">
<link href="<?php echo config_item('base_url').'/assets/css/font-awesome-410.min.css' ?>" rel="stylesheet">
<style type="text/css">
html, body, div, p, table, tr, td, th, tbody, tfoot, ul, li, ol, dl, dd, dt, fieldset, blockquote, cite, input, select, textarea, button, a, section, article, aside, header, footer, nav {font-size: 14px;font-weight: 400;line-height: 1.714em;color: #323a45;-webkit-font-smoothing: subpixel-antialiased;
}
html, body {height: 100%;
}
body {background: url(<?php echo config_item('base_url').'/assets/img/IRJ.jpg' ?>) no-repeat center center fixed; -webkit-background-size: cover;-moz-background-size: cover;-o-background-size: cover;background-size: cover;width: 100%;height: 100%;font-family: "Helvetica Neue", Helvetica, Arial, sans-serif; }
h1, h2, h3, h4, h5, h6 {margin: 0; }
h1 {font-size: 8em;font-weight: 600; }
h1 a {font-size: 1em; }
h2 {font-size: 1.714em;font-weight: 500; }
h2 a {font-size: 1em; }
h3 {font-size: 1.5em;font-weight: 500;margin-bottom: 1em; }
h3 a {font-size: 1em; }
h4 {font-size: 2.5em;text-transform: uppercase; }
h4 a {font-size: 1em; }
h5 {font-size: 1.2em;font-weight: 500;color: #323a45; }
h5 a {font-size: 1em; }
h6 {font-size: 0.9em;font-weight: 500;color: #323a45; }
h6 a {font-size: 1em; }
a:hover, a:active, a:focus {text-decoration: none;color: #000; }
:focus, :active {outline: none!important; }
p {margin: 1em 0 2em;font-size: 1.1em;line-height: 1.5em; }
.container-main {max-width: 500px;margin-right: auto;margin-left: auto; }
.no-border {border: none!important; }
.no-padding {padding: 0!important; }
.bottom-margin {margin-bottom: 2em; }
.no-margin {margin-bottom: 0!important; }
img.pull-right {margin: 0px 0px 1.5em 1.5em;border-radius: 0!important; }
img.pull-left {margin: 0px 1.5em 1.5em 0px;border-radius: 0!important; }
i {margin-right: 0.3em; }
.btn {text-transform: uppercase;font-weight: 600;border: 1px solid rgba(0,0,0,0.25);border-radius: 0;color: #fff!important;text-align: center;text-shadow: 0 1px 1px rgba(0,0,0,0.2);-webkit-box-shadow: inset 0 1px 0 0 rgba(255,255,255,0.2);box-shadow: inset 0 1px 0 0 rgba(255,255,255,0.2);padding: 0.8em 1.5em; }
.btn:hover {background: #3d3d3d; }
.btn-lg {padding: 0.8em 1em; }
blockquote {font-size: 1.1em; }
ul.list-default {list-style-type: none; }
ul.list-default li {padding: 0.8em 0 0.8em 2.5em;position: relative; }
ul.list-default li:before {content: '\f054';font-family: FontAwesome;position: absolute;left: 0;font-size: 0.8em;top: 1.3em; }
input, button, select, textarea {border-radius: 0!important; }
.text-muted {color: #b2b2b2;margin: 0 }

.slide-wrapper {background: url(<?php echo config_item('base_url').'/assets/img/overlay-bg1.png' ?>) repeat 0 0;/*padding: 2em 0;*/display: block;height: 100%;z-index: 0;border: 1px solid rgba(0,0,0,0.1); }
#wrapper {background: rgba(255,255,255,0.6);-webkit-border-radius: 0.4em;border-radius: 0.4em;padding: 0;overflow: hidden;-webkit-box-shadow: 0 0 50px 0 rgba(0,0,0,0.4);box-shadow: 0 0 50px 0 rgba(0,0,0,0.4); }
#wrapper article h1, #wrapper article h4 {text-align: center; }
header {display: block;background: rgba(255,255,255,0.7);padding: 1.5em 1.5em 3em 1.5em;margin: 0em 0em 2em;border-bottom: 1px solid rgba(0,0,0,0.3);-webkit-border-radius: 0.4em 0.4em 0 0;border-radius: 0.4em 0.4em 0 0;-webkit-box-shadow: inset 0 -1px 0 0 rgba(255,255,255,0.5);box-shadow: inset 0 -1px 0 0 rgba(255,255,255,0.5); }
header h3 {color: #C22626;font-size: 1.5em;margin: 0; }
header h3 a {line-height: 1.3em; }
header ul.list-inline {margin-bottom: 0; }
header ul.list-inline li a i {margin-right: 0.2em; }
header ul.list-inline li a {font-size: 1.2em; }
header ul.list-inline li.last a i {margin-right: 0; }
.section-icon {display: block;color: #fff;text-align: center;width: 4em;height: 4em;-webkit-border-radius: 30em;border-radius: 30em;position: absolute;top: -4.1em;left: 50%;margin-left: -2em;line-height: 4.8em; padding: 15px; }
.section-icon i {margin: 0; }
.tab-content-wrapper {position: relative; }
.tb-content {margin: 0;padding: 0;overflow: hidden; }
.tb-content .box {padding: 1em 1.3em 0 1.3em; }
article {text-align: center;padding: 0; }
footer {overflow: hidden; }
.tabs {list-style: none;display: block;background: rgba(255,255,255,0.7);padding: 0;border-bottom: none;margin: 0 -2px 0 0;-webkit-border-radius: 0 0 0.4em 0.4em;border-radius: 0 0 0.4em 0.4em;-webkit-box-shadow: inset 0 1px 0 0 rgba(255,255,255,0.5);box-shadow: inset 0 1px 0 0 rgba(255,255,255,0.5); }
.tabs li {display: block;float: left;padding: 0;margin: 0;position: relative;width: 33%; }
.tabs li:first-child, .tabs li:first-child a {-webkit-border-radius: 0 0 0 0.4em;border-radius: 0 0 0 0.4em; }
.tabs li:last-child, .tabs li:last-child a {-webkit-border-radius: 0 0 0.4em 0;border-radius: 0 0 0.4em 0; }
.tabs li a {display: block;font-size: 1.3em;padding: 1em 0em!important;margin: 0;-webkit-box-shadow: inset 1px 0 0 0 #e2e5eb;box-shadow: inset 1px 0 0 0 #e2e5eb;text-align: center; }
.tabs li:first-child a {-webkit-box-shadow: none;box-shadow: none; }
span.section-icon, .form-dark, .tabs li a:hover, .btn:hover, .tabs li a:hover {color: #fff;background-color: #2F4F4F; }
.error {color: #FFF; }
/* Transitions */
a, ul.list-inline li a {-webkit-transition: all 0.3s ease-in-out;-moz-transition: all 0.3s ease-in-out;-ms-transition: all 0.3s ease-in-out;-o-transition: all 0.3s ease-in-out;transition: all 0.3s ease-in-out; }
.jumbotron {border-top: #333 5px solid;border-bottom: #333 5px solid;position: relative;padding: 5px 0;color: #fff;text-shadow: 0 1px 3px rgba(0,0,0,.4), 0 0 30px rgba(0,0,0,.075);background-image: url("<?php echo config_item('base_url').'/assets/img/bg_header.png' ?>");background-repeat: no-repeat;background-color: #cb4d35;filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#88bfe8', endColorstr='#70b0e0',GradientType=0 );-webkit-box-shadow: inset 0 3px 7px rgba(0,0,0,.2), inset 0 -3px 7px rgba(0,0,0,.2);-moz-box-shadow: inset 0 3px 7px rgba(0,0,0,.2), inset 0 -3px 7px rgba(0,0,0,.2);box-shadow: inset 0 3px 7px rgba(0,0,0,.2), inset 0 -3px 7px rgba(0,0,0,.2); }
.simrslogotext {margin-top: 30px;font-size: 12px;line-height: 1.2em; }

@font-face {font-family: "upcll";src: url('<?php echo config_item('base_url').'/assets/font/upcll.ttf' ?>'); }

.simrslogotext .cap {font-size: 95px;font-family: "upcll", "Arial Black", serif !important;color: black !important;-webkit-mask-image: -webkit-linear-gradient(top, rgba(0,0,0,1), rgba(0,0,0,.5) 80%, rgba(0,0,0,1));-mask-image: -moz-linear-gradient(top, rgba(0,0,0,1), rgba(0,0,0,.5) 80%, rgba(0,0,0,1));-webkit-mask-image: linear-gradient(top, rgba(0,0,0,1), rgba(0,0,0,.5) 50%, rgba(0,0,0,1));padding-bottom: 10px; }
.simrslogotext .black {color: #000; }
.simrstext {text-align: right;margin-top: 20px; }
span.white {color: #F2CFCF; }

</style>
</head>
<body>
<div class="slide-wrapper">
  <header id="jumbotron" class="jumbotron subhead">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-1 col-md-offset-1">
          <img width="60px" src="<?php echo config_item('base_url').'/assets/img/'.APP_LOGO2 ?>">
        </div>
        <div class="col-md-8">
          <div class="simrslogotext">
            <div><span class="cap blue"><?php echo APP_NAME ?></span></div>
            <br>
            <div><span class="white"><strong><?php echo RS_NAMA_CAPS ?></strong></span><span class="white">&nbsp;<?php echo APP_HEADER_SUB ?></span></div>
          </div>
        </div>
        <div class="col-md-1">
          <img width="80px" src="<?php echo config_item('base_url') ?>/assets/img/<?php echo APP_LOGO_HEADER_ALT ?>">
        </div>
      </div>
    </div>
  </header>
  <div class="container-main">
    <div id="wrapper">
      <header class="clearfix">
        <div class="row">
          <div class="col-md-12 col-sm-12">
            <h3 class="brand btn-error"><i class="fa fa-hospital-o"></i>Mohon maaf</h3>
          </div>
        </div>
      </header>
      <article> 
        <div class="tab-content-wrapper">
          <div class="tb-content active" id="home">
            <div class="box"> <span class="section-icon"><i class="fa fa-chain-broken fa-2x"></i></span>
              <h1>404</h1>
              <p><strong>Mohon periksa kembali link yang akan anda kunjungi, jika error berlanjut hubungi administrator.</strong></p>
            </div>
          </div>
      </article>
      <footer> 
        <ul class="tabs clearfix">
          <li><a href="javascript:void(0)" onclick="goBack();"><i class="fa fa-history"></i> Kembali</a></li>
          <li><a href="/"><i class="fa fa-home"></i> Halaman Utama</a></li>
          <li><a href="/main/logout"><i class="fa fa-sign-out"></i> Logout</a></li>
        </ul>
      </footer>
    </div>
    <!--end-of-wrapper--> 
  </div>
  <!--end-of-container--> 
</div>

<!--SCRIPTS--> 
<script type="text/javascript" src="<?php echo config_item('base_url').'/assets/js/jquery.js' ?>"></script>
<script type="text/javascript" src="<?php echo config_item('base_url').'/assets/js/bootstrap3.min.js' ?>"></script>
<script>
  function goBack() {
    window.history.back()
  };
</script>
</body>
</html>
