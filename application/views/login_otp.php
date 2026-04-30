    <?php 
if($accessDenied  != 1){
    ?>


    <div class="container">
      <div class="row">
         <h1 class="text-center"></h1>


         <div class="col-lg-6 col-lg-offset-3" style="border: 1px solid;border-top: 1px solid; margin-top: 60px; padding-top: 20px;border-radius: 4px 4px 4px 4px; background-color: #fff;">
            <div class="col-lg-12 text-center">
                <img width="70px" class="img " src="<?php echo base_url() ?>assets/img/<?php echo !empty($logo_rs) ? $logo_rs : APP_LOGO; ?>" style="margin-left: -8px;">
                <img width="70px" class="img " src="<?php echo base_url('assets/img/'.APP_LOGO2) ?>" style="margin-left: 8px;"> &nbsp;
                <img src="<?php echo base_url('assets/img/logo-bsre-full.png') ?>" style="height: 60px; margin: 0 auto" title="Sertifikat Elektronik Dijamin oleh Balai Sertifikasi Elektronik (BSrE)">
            </div>

            <div class="col-lg-12">
                <legend class="text-center">LOGIN <?php echo APP_NAME; ?></legend>
            </div>

            <div class="col-lg-12">
               <?php               
               if (!empty($messageTrial)) {
                ?>

                <div class="alert alert-info alert-dismissable"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                    <?php echo $messageTrial; ?>
                </div>
                <?php
            }
            $flashmessage = $this->session->flashdata('messageSuccess');
            if (!empty($flashmessage)) {
                ?>
                <div class="alert alert-success alert-dismissable"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                    <?php echo $flashmessage; ?>
                </div>
                <?php
            }
            if (!empty($message)) {
                ?>
                <div class="alert alert-warning alert-dismissable">
                    <?php echo $message; ?> 
                    
                </div>
                <?php
            }
            $flashmessage = $this->session->flashdata('message');
            if (!empty($flashmessage)) {
                ?>
                <div class="alert alert-danger alert-dismissable"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                    <?php echo $flashmessage; ?>
                </div>
                <?php
            }
            ?>
            <?php echo validation_errors('<div class="alert alert-warning alert-dismissable">', '</div>'); ?>
        </div>
        <div class="col-lg-12">
          <?php 
          $action = isset($form_action)?$form_action:'';
          echo form_open($action, array('id' => 'loginOtp', 'class' => 'form-horizontal'));
          ?>

          <fieldset>
              <div class="form-group">
                <label for="inputPassword" class="col-lg-2 control-label">Kode OTP</label>
                <div class="col-lg-10">
                  <input type="text" class="form-control"  name="otpcode" id="otpcode" placeholder="Kode OTP" required >
                </div>
             </div>

           <div class="form-group">
                <div class="col-lg-10 col-lg-offset-2 text-center">
                 <a href="?resendotp=1" class="btn btn-resend btn-info">Kirim Ulang Kode </a>
                 <button type="submit" class="btn btn-login btn-success">Verifikasi Kode</button>
                </div>
            </div>
        </fieldset>
        <?php echo form_close(); ?> 
    </div>

</div>
</div>
<?php
}
?>

<style type="text/css">

  #loadingpassword{
    height: 100%;
    width: 100%;
    background: black;
  }
  .jst-hours {
    float: left;
  }
  .jst-minutes {
    float: left;
  }
  .jst-seconds {
    float: left;
  }
  .jst-clearDiv {
    clear: both;
  }
  .jst-timeout {
    color: red;
  } 

  </style>

<script type="text/javascript">
$(document).ready(function(){
    $(function(){
     $('.timer').startTimer({
      onComplete: function(){
        $('.timer').addClass("hide");
        $('.alert-warning').html("kode expired...");
      }
    });
   });

    $("#otpcode").focus();
});
</script>



