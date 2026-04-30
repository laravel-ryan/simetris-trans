  <style>
  * { box-sizing: border-box; }
  .even { background-color: #C5E8F8; }
  #jamDigital { font-family: 'Verdana', serif; font-size: 3.5rem; font-size: 3.5vw; text-align: center; font-weight: bold; position: fixed; bottom: 50px; right: 50px; bottom: 2vw; right: 2vw; opacity: 0.2; pointer-events: none; }
  .halaman { padding: 10px 0; font-size: 1.4em; font-style: italic; font-weight: bold; }
  #list-container { padding: 3em 2em; text-align: center; }
  #list-container .panel-heading { font-size: 1.4em; font-weight: bold; padding: 0.2em; }
  #list-container .panel-body { font-family: monospace; font-weight: bold; font-size: 1.1em; padding: 0.5em; }
  #left-footer { padding: 1em 3em; font-style: italic; }
  @media only screen and (max-width: 980px) {
    body { padding-right: 0; padding-left: 0; }
  }
  </style>

  <div id="main-container">
    <?php if (!empty($webserver)): ?>
    <div id="list-container">
      <div class="row">
        <?php 
            $dataSettingP = dataSetingPresensi(); 
            $height = 500;
        ?>
        <?php if (!empty($dataSettingP)): ?>
        <div class="col-md-4" style="position: relative;">
          <div id="absenQrCode" class="" style="position: absolute;top: 0px;left: 50px;font-weight: bold;font-size: 50px;color: rgba(255,255,255,.9);line-height: 50px; z-index: 99; margin-left: ;" >
            <h2 style="margin: 0; font-weight: bold; text-align: left; color: #000">QR CODE PRESENSI</h2>
            <?php if(!empty($dataSettingP['TYPE_LOAD']) && $dataSettingP['TYPE_LOAD'] == 'json') : ?>
            <img src="" alt="" class="imgQrCode" style="height: <?php echo $height ?>px;">
            <?php elseif (!empty($dataSettingP['TYPE_LOAD']) && $dataSettingP['TYPE_LOAD'] == 'js') : ?>
            <div class="contentTimeOut" style="text-align: center; position: absolute; width: <?php echo $height ?>px; left: 0; right: 0; top: 0; bottom: 0; background: ghostwhite; border: 1px solid #d1d1d1; font-size: 5px; display: none;">
              <p style="font-size: 11px; color: #262a16; margin-bottom: 5px; margin-top: 5px;">Waktu Habis</p>
              <p style="font-size: 11px; color: #262a16; margin-bottom: 5px; margin-top: 5px;">
                <button  type="button" class="btn btn btn-sm" style="height: 28px;"><i class="fa fa-refresh fa-lg" aria-hidden="true"></i></button>
              </p>
              <p style="font-size: 11px; color: #262a16; margin-bottom: 5px; margin-top: 5px;">Klik untuk QR Code Baru</p>
            </div>
            <div class="contentImage"></div>
            <?php else : ?>
            <img src="" alt="" class="imgQrCode imgQrCode0" style="height: <?php echo $height ?>px; display: none;">
            <?php endif; ?>
          <h2 style="margin: 0; font-weight: bold; text-align: left; color: #000">LOKASI : <?php echo $dataSettingP['INSTALASI'] ?></h2>
          </div>
        </div>
        <div class="col-md-8">
        <?php else : ?>
        <div class="col-md-12">
        <?php endif; ?>
          <?php foreach ($webserver as $s): ?>
          <div class="col-lg-2 col-md-2 col-sm-3">
            <div class="panel panel-<?php echo $s['tipe'] ?>">
              <div class="panel-heading"><?php echo $s['ip'] ?></div>
              <div class="panel-body">
                <?php echo $s['value'] ?>
                <?php if ($s['restart']): ?>
                <div><button type="button" class="btn btn-danger btn-sm btn-restart" data-ip="<?php echo $s['ip'] ?>">RESTART SERVICE</button></div>
                <?php endif ?>
              </div>
            </div>
          </div>
          <?php endforeach ?>
          <div class="clearfix"></div>
          <div id="left-footer">
            <p>Halaman ini akan otomatis refresh setiap <?php echo $reload_interval_m ?> menit.</p>
            <p>Warna kuning menandakan gagal mengakses server. Warna merah menandakan ada selisih jam server lebih dari 1 menit.</p>
          </div>
        </div>
      </div>
    </div>
    <?php else: ?>
    <div class="text-center" style="width: 100%; padding: 5rem;">
      <h2>Konstanta list webserver belum diset.</h2>
    </div>
    <?php endif ?>
  </div>
  <div class="clearfix"></div>
  <div id="jamDigital">
  </div>


<?php if (!empty($webserver)): ?>
  <script>
  const reload_page_interval = <?php echo $reload_interval_m ?> * 60 * 1000; // per seribu detik
  const enable_auto_reload = true;
  const servertime = <?php echo time(); ?>;
  var tgl = '<?php echo $tgl ?>';

  if (enable_auto_reload) {
    window.onload = setupRefresh;
  };

  function setupRefresh() {
    setTimeout(function() { window.location = window.location.search = '' }, reload_page_interval);
  }


  $(document).ready(function() {
    $("#jamDigital").clock({"calendar":"false","format":"24","langSet":"simrs","timestamp":(servertime*1000)})

    $('.btn-restart').on('click', function(event) {
      event.preventDefault();
      $btn = $(this)
      $btn.prop('disabled', true)
      $.ajax({
        url: '<?php echo site_url('main/dashboard/restart_jam_server/') ?>'+$btn.data('ip'),
        type: 'POST',
        dataType: 'json',
        data: {},
      }).done(function(res) {
        console.log("success");
      }).fail(function() {
        console.log("error");
      }).always(function() {
        console.log("complete");
        window.location = window.location.search = ''
      });
      
    });
  });
  </script>
<?php endif ?>


<?php if (!empty($dataSettingP)): ?>
  <?php if (!empty($dataSettingP['TYPE_LOAD']) && $dataSettingP['TYPE_LOAD'] == 'json'): ?>
    <script type="text/javascript">
      var paramSP = <?php echo json_encode($dataSettingP); ?>;
      var intervalQr;
      $(document).ready(function(){
        var urlSP = "<?php echo site_url('api/absen/qrcodedatajs'); ?>"+"?L_CODE="+paramSP.L_CODE+"&R_NO="+paramSP.R_NO+"&INSTALASI="+paramSP.INSTALASI+"&I_CODE="+paramSP.I_CODE;
        loadQrCode(urlSP);
        setInterval(function(){
          loadQrCode(urlSP);     
        }, 30000);                

        function loadQrCode(url){
          var d = new Date();
          var n = d.getTime();
          url += "&t="+n;                
          $.ajax({
            type: 'GET',
            url: url,
            dataType: 'json',
            beforeSend: function () {
            },
            error: function (xhr, status) {
              clearInterval(intervalQr);
            },
            success: function (res) {
              clearInterval(intervalQr);
              if (res.data) {
                var numberIntervalQr = 0;
                if(res.data.length > 1){
                  intervalQr = setInterval(function(){
                    $('#absenQrCode .imgQrCode').prop('src', res.data[numberIntervalQr]);
                    numberIntervalQr++;
                    if(numberIntervalQr == res.data.length){
                      numberIntervalQr = 0;
                    }
                  }, 2000);
                }else{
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

      $(document).ready(function(){
        var urlSP = "<?php echo site_url('api/absen/qrdata'); ?>"+"?L_CODE="+paramSP.L_CODE+"&R_NO="+paramSP.R_NO+"&INSTALASI="+paramSP.INSTALASI+"&I_CODE="+paramSP.I_CODE;
        loadQrData(urlSP);
        intervalQrSc = setInterval(function(){
          loadQrData(urlSP);
        }, 30000);

        function changeQr(){
          clearInterval(intervalQr);
          var numberIntervalQr = 0;
          var countImg = $('#absenQrCode .contentImage .imgQrCode').length;
          if(countImg > 1){
            intervalQr = setInterval(function(){
              $('#absenQrCode .imgQrCode').hide();
              $('#absenQrCode #imgQrCode'+numberIntervalQr).show();
              numberIntervalQr++;
              if(numberIntervalQr == countImg){
                numberIntervalQr = 0;
              }
            }, 2000);
          }else{
            $('#absenQrCode .imgQrCode'+numberIntervalQr).show();
          }
        }

        function renderQr(){
          if(dataQr){
            var numberIntervalQr = 0;
            $('#absenQrCode .contentImage').html('');
            for (var i = 0; i < dataQr.length; i++) {
              dataQr[i];
              $('#absenQrCode .contentImage').append('<img src="" alt="" class="imgQrCode" id="imgQrCode'+i+'" style="height: <?php echo $height ?>px; display: none;">');
              var params = {
                element: document.getElementById('imgQrCode'+i),
                size: <?php echo $height ?>,
                level: "L",
                background:"#ffffff",
                foreground:"#000000",
                value: dataQr[i]
              }
              var obj = jQuery.parseJSON(dataQr[i]);
              if(obj.I_CODE){
                params.foreground = "#0000ff";
              }
              new QRious(params);
            }
            changeQr();
          }
        }

        function loadQrData(url){
          var timeNow = (new Date().getTime());
          if ((timeNow - startTimeQr) < timeOutQr) {
            var d = new Date();
            var n = d.getTime();
            url += "&t="+n;
            $.ajax({
              type: 'GET',
              url: url,
              dataType: 'json',
              beforeSend: function () {
              },
              error: function (xhr, status) {
              },
              success: function (res) {
                if (res.data) {
                  dataQr = res.data;
                  renderQr();
                }
              }
            });
          }else{
            $('#absenQrCode .contentTimeOut').show();
          }
        }

        $('#absenQrCode .contentTimeOut').on('click', function (event) {
          $('#absenQrCode .contentTimeOut').hide();
          startTimeQr = new Date().getTime();
          loadQrData(urlSP);
        });
      });
    </script>
  <?php else: ?>
    <script type="text/javascript">
      var paramSP = <?php echo json_encode($dataSettingP); ?>;
      $(document).ready(function(){
        var urlSP = "http://10.100.254.12/phpqrcode/qrcodedata.php?L_CODE="+paramSP.L_CODE+"&R_NO="+paramSP.R_NO+"&INSTALASI="+paramSP.INSTALASI+"&I_CODE="+paramSP.I_CODE;
        var d = new Date();
        var n = d.getTime();
        $('#absenQrCode .imgQrCode0').prop('src', urlSP+"&KEY=A"+"&t="+n);
        setInterval(function(){
          var d = new Date();
          var n = d.getTime();
          $('#absenQrCode .imgQrCode0').prop('src', urlSP+"&KEY=A"+"&t="+n);
        }, 30000);

        var numberIntervalQr = 0;
        var countImg = $('#absenQrCode .imgQrCode').length;
        if(countImg > 1){
          setInterval(function(){
            $('#absenQrCode .imgQrCode').hide();
            $('#absenQrCode .imgQrCode'+numberIntervalQr).show();
            numberIntervalQr++;
            if(numberIntervalQr == countImg){
              numberIntervalQr = 0;
            }
          }, 2000);
        }else{
          $('#absenQrCode .imgQrCode'+numberIntervalQr).show();
        }         
      });
    </script>
  <?php endif; ?> 
<?php endif; ?>