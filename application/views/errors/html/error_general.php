<html>
<head>
<meta http-equiv="content-type" content="text/html; charset=UTF-8">
<meta charset="utf-8">
<link rel="icon" type="image/png" href="/assets/img/favicon.ico">
<title>Sistem Informasi Manajemen Rumah Sakit</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="">
<meta name="author" content="">
<!-- loading bar -->
<script type="text/javascript" src="/assets/js/pace.min.js"></script>
<link href="/assets/css/pace-theme-flash.css" rel="stylesheet">
<!--STYLESHEETS-->
<link href="/assets/css/bootstrap3.min.css" rel="stylesheet" media="screen">
<!--GOOGLE FONTS CODE-->
<link href='http://fonts.googleapis.com/css?family=Russo+One' rel='stylesheet' type='text/css'>
<link href='http://fonts.googleapis.com/css?family=Glegoo' rel='stylesheet' type='text/css'>
<link href="/assets/css/font-awesome-410.min.css" rel="stylesheet">
<style type="text/css">
html, body, div, p, table, tr, td, th, tbody, tfoot, ul, li, ol, dl, dd, dt, fieldset, blockquote, cite, input, select, textarea, button, a, section, article, aside, header, footer, nav {font-size: 14px;font-weight: 400;line-height: 1.714em;color: #323a45;-webkit-font-smoothing: subpixel-antialiased;
}
html, body {height: 100%;
}
body {background: url('/assets/img/IRJ.jpg') no-repeat center center fixed; -webkit-background-size: cover;-moz-background-size: cover;-o-background-size: cover;background-size: cover;width: 100%;height: 100%;font-family: "Helvetica Neue", Helvetica, Arial, sans-serif; }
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

.slide-wrapper {background: url('/assets/img/overlay-bg1.png') repeat 0 0;/*padding: 2em 0;*/display: block;height: 100%;z-index: 0;border: 1px solid rgba(0,0,0,0.1); }
#wrapper {background: rgba(255,255,255,0.6);-webkit-border-radius: 0.4em;border-radius: 0.4em;padding: 0;overflow: hidden;-webkit-box-shadow: 0 0 50px 0 rgba(0,0,0,0.4);box-shadow: 0 0 50px 0 rgba(0,0,0,0.4); }
#wrapper article h1, #wrapper article h4 {text-align: center; }
header {display: block;background: rgba(255,255,255,0.7);padding: 1.5em 1.5em 3em 1.5em;margin: 0em 0em 2em;border-bottom: 1px solid rgba(0,0,0,0.3);-webkit-border-radius: 0.4em 0.4em 0 0;border-radius: 0.4em 0.4em 0 0;-webkit-box-shadow: inset 0 -1px 0 0 rgba(255,255,255,0.5);box-shadow: inset 0 -1px 0 0 rgba(255,255,255,0.5); }
header h3 {font-size: 1.5em;margin: 0; }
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
.jumbotron {border-top: #333 5px solid;border-bottom: #333 5px solid;position: relative;padding: 5px 0;color: #fff;text-shadow: 0 1px 3px rgba(0,0,0,.4), 0 0 30px rgba(0,0,0,.075);background-image: url("/assets/img/bg_header.png");background-repeat: no-repeat;background-color: #cb4d35;filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#88bfe8', endColorstr='#70b0e0',GradientType=0 );-webkit-box-shadow: inset 0 3px 7px rgba(0,0,0,.2), inset 0 -3px 7px rgba(0,0,0,.2);-moz-box-shadow: inset 0 3px 7px rgba(0,0,0,.2), inset 0 -3px 7px rgba(0,0,0,.2);box-shadow: inset 0 3px 7px rgba(0,0,0,.2), inset 0 -3px 7px rgba(0,0,0,.2); }
.simrslogotext {margin-top: 30px;font-size: 12px;line-height: 1.2em; }

@font-face {font-family: "upcll";src: url('/assets/font/upcll.ttf'); }

.simrslogotext .cap {font-size: 95px;font-family: "upcll", "Arial Black", serif !important;color: black !important;-webkit-mask-image: -webkit-linear-gradient(top, rgba(0,0,0,1), rgba(0,0,0,.5) 80%, rgba(0,0,0,1));-mask-image: -moz-linear-gradient(top, rgba(0,0,0,1), rgba(0,0,0,.5) 80%, rgba(0,0,0,1));-webkit-mask-image: linear-gradient(top, rgba(0,0,0,1), rgba(0,0,0,.5) 50%, rgba(0,0,0,1));padding-bottom: 10px; }
.simrslogotext .black {color: #000; }
.simrstext {text-align: right;margin-top: 20px; }
span.white {color: #F2CFCF; }
.ray {background: -moz-linear-gradient(left, rgba(255,255,255,0) 0%, rgba(255,255,255,0.81) 25%, rgba(255,255,255,0) 50%, rgba(255,255,255,0.8) 75%, rgba(255,255,255,0) 100%);background: -webkit-gradient(linear, left top, right top, color-stop(0%,rgba(255,255,255,0)), color-stop(25%,rgba(255,255,255,0.81)), color-stop(50%,rgba(255,255,255,0)), color-stop(75%,rgba(255,255,255,0.8)), color-stop(100%,rgba(255,255,255,0)));background: -webkit-linear-gradient(left, rgba(255,255,255,0) 0%,rgba(255,255,255,0.81) 25%,rgba(255,255,255,0) 50%,rgba(255,255,255,0.8) 75%,rgba(255,255,255,0) 100%);background: -o-linear-gradient(left, rgba(255,255,255,0) 0%,rgba(255,255,255,0.81) 25%,rgba(255,255,255,0) 50%,rgba(255,255,255,0.8) 75%,rgba(255,255,255,0) 100%);background: -ms-linear-gradient(left, rgba(255,255,255,0) 0%,rgba(255,255,255,0.81) 25%,rgba(255,255,255,0) 50%,rgba(255,255,255,0.8) 75%,rgba(255,255,255,0) 100%);background: linear-gradient(to right, rgba(255,255,255,0) 0%,rgba(255,255,255,0.81) 25%,rgba(255,255,255,0) 50%,rgba(255,255,255,0.8) 75%,rgba(255,255,255,0) 100%);filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#00ffffff', endColorstr='#00ffffff',GradientType=1 );width: 50px;height: 44px;position: absolute;top: 18px;opacity: 0;transform-origin: ;-webkit-animation: torchAnimation linear 6s;-webkit-animation-iteration-count: infinite;-webkit-animation-delay: 2s;-webkit-transform-origin: ;-moz-animation: torchAnimation linear 10s;-moz-animation-iteration-count: infinite;-moz-animation-delay: 2s;-moz-transform-origin: ; }
.ray-shadow {-webkit-animation-delay: 5s; }

@-webkit-keyframes torchAnimation {
  0% { -webkit-transform:translateX(-20px) ; opacity:0; }
  20% { -webkit-transform:translateX(50px) ; opacity:0.50; }
  40% { -webkit-transform:translateX(120px); opacity:0.80; }
  60% { -webkit-transform:translateX(190px); opacity:0.50; }
  80% { -webkit-transform:translateX(260px); opacity:0; }
  100% { -webkit-transform:translateX(260px); opacity:0; }
}

@-moz-keyframes torchAnimation {
  0% { -moz-transform:translateX(-20px) ; opacity:0; }
  20% { -moz-transform:translateX(50px) ; opacity:0.50; }
  40% { -moz-transform:translateX(120px); opacity:0.80; }
  60% { -moz-transform:translateX(190px); opacity:0.50; }
  80% { -moz-transform:translateX(260px); opacity:0; }
  100% { -moz-transform:translateX(260px); opacity:0; }
}

</style>
</head>
<body>
<div class="slide-wrapper">
  <header id="jumbotron" class="jumbotron subhead">
    <div class="container-header">
      <div class="row">
        <div class="col-md-1 col-md-offset-1">
          <img width="60px" src="<?php echo ('/assets/img/'.APP_LOGO2) ?>">
        </div>
        <div class="col-md-3">
          <div class="simrslogotext">
            <div><span class="cap blue"><?php echo APP_NAME ?></span></div>
          </div>
          <div class="ray"></div>
          <div class="ray ray-shadow"></div>
        </div>
        <div class="col-md-5">
          <div class="simrstext">
            <div><span class="white"><?php echo APP_NAME_LONG ?></span></div>
            <div><span class="white"><strong><?php echo !empty($params['nama_rs']) ? $params['nama_rs'] : ''; ?></strong></span><span class="white">&nbsp;Kementerian Kesehatan RI Direktorat Jendral Bina Upaya Kesehatan</span></div>
            </div>
        </div>
        <div class="col-md-1">
          <img width="80px" src="/assets/img/<?php echo !empty($params['logo_rs']) ? $params['logo_rs'] : 'logo.png'; ?>">
        </div>
      </div>
    </div>
  </header>
  <div class="container-main">
    <div id="wrapper">
      <header class="clearfix">
        <div class="row">
          <div class="col-md-12 col-sm-12">
            <h3 class="brand"><i class="fa fa-hospital-o"></i><?php echo !empty($heading) ? $heading : APP_NAME ?></h3>
          </div>
        </div>
      </header>
      <article> 
        <div class="tab-content-wrapper">
          <div class="tb-content active" id="home">
            <div class="box"> <span class="section-icon"><i class="fa fa-chain-broken fa-2x"></i></span>
              <h1><?php echo $status_code ?></h1>
              <h4>Akses ditolak!</h4>
              <p><strong><?php echo $message ?></strong></p>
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
<script type="text/javascript" src="<?php echo ('/assets/js/jquery.js') ?>"></script>
<script type="text/javascript" src="<?php echo ('/assets/js/bootstrap3.min.js') ?>"></script>
<script>
  function goBack() {
    window.history.back()
  };
</script>
</body>
</html>
