<html>
<head>
  <meta http-equiv="content-type" content="text/html; charset=UTF-8">
  <meta charset="utf-8">
  <link rel="icon" type="image/png" href="<?php echo base_url('assets/img/') . APP_FAVICON ?>">
  <title>Sistem Informasi Manajemen Rumah Sakit</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">
  <meta name="author" content="">
  <!-- loading bar -->
  <script type="text/javascript" src="<?php echo base_url('assets/js/pace.min.js') ?>"></script>
  <link href="<?php echo base_url('assets/css/pace-theme-flash.css') ?>" rel="stylesheet">
  <!--STYLESHEETS-->
  <link href="<?php echo base_url('assets/css/bootstrap3.min.css') ?>" rel="stylesheet" media="screen">
  <!--GOOGLE FONTS CODE-->
  <link href="<?php echo base_url('assets/css/font-awesome-410.min.css') ?>" rel="stylesheet">
  <style type="text/css">
    html, body, div, p, table, tr, td, th, tbody, tfoot, ul, li, ol, dl, dd, dt, fieldset, blockquote, cite, input, select, textarea, button, a, section, article, aside, header, footer, nav {font-size: 14px;font-weight: 400;line-height: 1.714em;color: #323a45;-webkit-font-smoothing: subpixel-antialiased;
    }
    html, body {height: 100%;
    }
    body {background: url(<?php echo base_url('assets/img/IRJ.jpg') ?>) no-repeat center center fixed; -webkit-background-size: cover;-moz-background-size: cover;-o-background-size: cover;background-size: cover;width: 100%;height: 100%;font-family: "Helvetica Neue", Helvetica, Arial, sans-serif; }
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
    .container-main {max-width: 600px;margin-right: auto;margin-left: auto;padding: 2em 0; }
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

    .slide-wrapper {background: url(<?php echo base_url('assets/img/overlay-bg1.png') ?>) repeat 0 0;display: block;height: 100%;z-index: -1;border: 1px solid rgba(0,0,0,0.1);position: fixed;width: 100%; }
    #wrapper {background: rgba(255,255,255,0.6);-webkit-border-radius: 0.4em;border-radius: 0.4em;padding: 0;overflow: hidden;-webkit-box-shadow: 0 0 50px 0 rgba(0,0,0,0.4);box-shadow: 0 0 50px 0 rgba(0,0,0,0.4); }
    #wrapper article h1, #wrapper article h4 {text-align: center; }
    header {display: block;background: rgba(255,255,255,0.7);padding: 1.5em 1.5em 3em 1.5em;margin: 0em 0em 2em;border-bottom: 1px solid rgba(0,0,0,0.3);-webkit-border-radius: 0.4em 0.4em 0 0;border-radius: 0.4em 0.4em 0 0;-webkit-box-shadow: inset 0 -1px 0 0 rgba(255,255,255,0.5);box-shadow: inset 0 -1px 0 0 rgba(255,255,255,0.5); }
    header h3 {font-size: 1.5em;margin: 0; }
    h5 {font-size: 1.5em;margin: 0; text-transform: uppercase;}
    header h3 a {line-height: 1.3em; }
    header ul.list-inline {margin-bottom: 0; }
    header ul.list-inline li a i {margin-right: 0.2em; }
    header ul.list-inline li a {font-size: 1.2em; }
    header ul.list-inline li.last a i {margin-right: 0; }
    .section-icon {display: block;color: #fff;text-align: center;width: 4em;height: 4em;-webkit-border-radius: 30em;border-radius: 30em;position: absolute;top: -4.1em;left: 50%;margin-left: -2em;line-height: 4.8em; padding: 15px; }
    .section-icon i {margin: 0; }
    .tab-content-wrapper {position: relative; }
    .tb-content {margin: 0;padding: 0;overflow: hidden; }
    .tb-content .box {padding: 1em 1.3em 1em 1.3em; }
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
a, ul.list-inline li a { -webkit-transition: all 0.3s ease-in-out; -moz-transition: all 0.3s ease-in-out; -ms-transition: all 0.3s ease-in-out; -o-transition: all 0.3s ease-in-out; transition: all 0.3s ease-in-out; }
#message p { font-weight: bold; }
#maintenance table { border-spacing: 1; border-collapse: collapse; background: white; border-radius: 6px; overflow: hidden; max-width: 800px; width: 100%; margin: 0 auto; position: relative;}
#maintenance table * { position: relative; }
#maintenance table td, #maintenance table th { padding-left: 8px; }
#maintenance table thead tr th { height: 60px; background: #222222; font-size: 16px; text-align: center; color: #fff;}
#maintenance table tbody tr { height: 48px; border-bottom: 1px solid #E3F1D5; }
#maintenance table td { text-align: left; }
#maintenance table td.l, #maintenance table th.l { text-align: right; }
#maintenance table td.c, #maintenance table th.c { text-align: center; }
#maintenance table td.r, #maintenance table th.r { text-align: center; }
#maintenance table tr.row-proses { background: #FFF9C4; }
#maintenance table tr.row-selesai { background: #A5D6A7; }

#wrapper {
  background: rgb(71 163 54 / 60%);
  -webkit-border-radius: 0.4em;
  border-radius: 0.4em;
  padding: 0;
  overflow: hidden;
  -webkit-box-shadow: 0 0 50px 0 rgb(0 0 0 / 40%);
  box-shadow: 0 0 50px 0 rgb(0 0 0 / 40%);
}

header {
  display: block;
  background: rgb(65 120 54);
}
footer {
  display: block;
  background: rgb(65 120 54);
}

html, body, div, p, table, tr, td, th, tbody, tfoot, ul, li, ol, dl, dd, dt, fieldset, blockquote, cite, input, select, textarea, button, a, section, article, aside, header, footer, nav {
  font-size: 14px;
  font-weight: 400;
  line-height: 1.714em;
  color: #ffffff;
  -webkit-font-smoothing: subpixel-antialiased;
}
#maintenance table tbody td, .tabs li a {
    color: black!important;
}

</style>
</head>
<body>
  <div class="slide-wrapper"></div>
  <div class="container-main">
    <div id="wrapper">
      <header class="clearfix">
        <div class="row">
          <div class="col-md-12 col-sm-12">
            <h3 class="brand"><i class="fa fa-hospital-o"></i>Mohon maaf</h3>
          </div>
        </div>
      </header>
      <article> 
        <div class="tab-content-wrapper">
          <div class="tb-content active" id="home">
            <div class="box"> 
              <span class="section-icon"><p id="timer" style="color: #FFF;font-size: 1.8em;margin: -0.2em -1em 0;text-align: center;font-weight: bold;"></p></span>
              <h1 class="message <?php echo ENVIRONMENT == 'production' ? 'hide' : ''; ?>"><?php echo $status_code ?></h1>
              <h4>Sedang ada gangguan teknis.</h4>
              <br/>
              <h3><em>Sistem akan kembali dalam <span id="timer2"></span> detik.</em></h3>
              <?php if (!empty($params['maintenance'])) : ?>
                <hr>
                <div id="maintenance" class="message">
                  <h5>Status Proses Perbaikan</h5>
                  <br>
                  <table>
                    <thead>
                      <tr>
                        <th>Deskripsi</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($params['maintenance'] as $row): ?>
                        <?php 
                        $cl = '';
                        $status = '<i class="fa fa-minus"></i>';
                        if ($row->status == 1) {
                          $cl = 'row-proses';
                          $status = '<i class="fa fa-spin fa-cog"></i> PROSES';
                        } else if ($row->status == 2) {
                          $cl = 'row-selesai';
                          $status = '<i class="fa fa-check"></i> SELESAI';
                        }
                        ?>
                        <tr class="<?php echo $cl ?>">
                          <i class="fa fa-spin"></i>
                          <td><?php echo $row->deskripsi ?></td>
                          <td class="c"><?php echo $status ?></td>
                        </tr>
                      <?php endforeach ?>
                    </tbody>
                  </table>
                </div>
              <?php endif ?>
              <div id="message" class="message <?php echo ENVIRONMENT == 'production' ? 'hide' : ''; ?>">
                <p><?php echo $message ?></p>
              </div>
            </div>
          </div>
        </article>
        <footer> 
          <ul class="tabs clearfix">
            <li><a href="javascript:void(0)" onclick="window.history.back()"><i class="fa fa-history"></i> Kembali</a></li>
            <li><a href=""><i class="fa fa-home"></i> Halaman Utama</a></li>
            <li><a href="/main/logout"><i class="fa fa-sign-out"></i> Logout</a></li>
          </ul>
        </footer>
      </div>
    </div>
    <!--SCRIPTS--> 
    <script type="text/javascript" src="<?php echo base_url('assets/js/jquery.js') ?>"></script>
    <script type="text/javascript" src="<?php echo base_url('assets/js/bootstrap3.min.js') ?>"></script>
    <script type="application/javascript" src="<?php echo base_url('assets/js/mousetrap.min.js') ?>"></script>
    <script>
      var interval = 30;
      <?php if (ENVIRONMENT == 'production') : ?>
        function tiktok() {
          if (interval<=0) {
            window.location.href=window.location.href;
          } else{
            setTimeout(function() {
              interval--;
              $('#timer').text(interval);
              $('#timer2').text(interval);
              tiktok();
            },1000);
          };
        }
      <?php endif; ?>
  /**
   * magic key show the error
   * by Nanda Widyatama
   * modified by Ardhitya Wiedha Irawan
   */
   $(document).ready(function() {
    if (typeof phperror !== 'undefined') { $('#message').prepend(phperror); };
    Mousetrap.bind('up up down down left right left right x o enter', function() { $('.message').toggleClass('hide'); console.log('kamehameha'); });
    tiktok();
  });
</script>
</body>
</html>
