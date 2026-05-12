  <div class="container">
      <div class="row">
       <h1 class="text-center"></h1>
       <div class="frame-login col-lg-6 col-lg-offset-3" >

        <div class="col-lg-12">
            <h3 class="text-center">- LOGIN <?php echo APP_NAME; ?> -</h3>
            <hr>
        </div>
        <div class="col-lg-12 text-center">
            <?php if (!defined('APP_HEADER_LOGO') || APP_HEADER_LOGO != 'RIGHT') : ?>
            <img class="img " src="<?php echo base_url() ?>assets/img/<?php echo !empty($logo_rs) ? $logo_rs : APP_LOGO; ?>" style="height: 60px; margin-left: -8px;">
            <?php endif; ?>
            <?php if (!defined('APP_HEADER_LOGO') || APP_HEADER_LOGO != 'LEFT') : ?>
            <img class="img " src="<?php echo base_url('assets/img/'.APP_LOGO2) ?>" style="height: 60px; margin-left: 8px;"> &nbsp;
            <?php endif; ?>
            <?php if (defined('APP_LOGO_BSRE') && APP_LOGO_BSRE == TRUE) : ?>
            <img src="<?php echo base_url('assets/img/logo-bsre-full.png') ?>" style="height: 60px; margin: 0 auto" title="Sertifikat Elektronik Dijamin oleh Balai Sertifikasi Elektronik (BSrE)">
            <?php endif; ?>
            <hr>
        </div>
        <div class="col-lg-12">
            <?php
            if (!empty($message)) {
                ?>
                <div class="alert alert-warning alert-dismissable"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                    <?php echo $message; ?>
                </div>
                <?php
            }
            if (!empty($messageTrial)) {
                ?>
                <div class="alert alert-warning alert-dismissable"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                    <?php echo $messageTrial; ?>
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
            $flash_error = $this->session->flashdata('error');
            if (!empty($flash_error)) {
                ?>
                <div class="alert alert-danger alert-dismissable"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                    <?php echo $flash_error; ?>
                </div>
                <?php
            }
            ?>
            <?php echo validation_errors('<div class="alert alert-warning alert-dismissable">', '</div>'); ?>
        </div>
        <div class="col-lg-12">
          <?php echo form_open('main/login', array('id' => 'loginForm', 'class' => 'form-horizontal')) ?>
          <fieldset>

              <div class="messengger"></div>
              <div class="form-group">
                <label for="inputEmail" class="col-lg-2 control-label">Username&nbsp;&nbsp;&nbsp;</label>
                <div class="col-lg-10">
                    <input type="text" autocomplete="off" class="form-control" name="username" id="username" placeholder="Username" required>

                </div>
            </div>
            <div class="form-group">
                <label for="password" class="col-lg-2 control-label">Password&nbsp;&nbsp;&nbsp;</label>
                <div class="col-lg-10">
                 <div class="input-group">
                    <input type="password" autocomplete="off" class="form-control" name="password" id="password" placeholder="password" required>
                    <span class="input-group-btn">
                        <button class="btn btn-default btn-eye" onClick="showPassword()" type="button"><i class="glyphicon glyphicon-eye-open"></i></button>
                    </span>  
                </div>
            </div>
        </div>



        <div class="form-group">
            <div class="col-lg-10 col-lg-offset-2 text-center">
                <button type="button" name="submitLogin" id="submitLogin" value="1" class="btn btn-login btn-block btn-success">Login</button>
                <?php if(LOGIN_FINGER_USER){ ?>
                    <button type="button" class="btn btn-block btn-login-finger btn-info" id="btn-login-finger">LOGIN FINGER</button>
                    <?php
                        $securityFinger=md5(rand()) ; /* use for verification finger print*/
                        
                        $linkFinger = "finspot:FingerspotVer;".base64_encode(SITE_URL("/index.php/main/loginWithFinger?action=".$securityFinger));
                    ?>
                    <a href="" class="btn btn-large btn-primary" id="btn-login-with-finger" >LOGIN WITH FINGER</a>
                <?php } ?>
                <?php if (!empty($sso_enabled)): ?>
                <a href="<?php echo site_url('main/sso_login'); ?>" class="btn btn-block btn-warning" id="btn-login-sso" style="margin-top: 5px;">
                    <i class="glyphicon glyphicon-globe"></i> LOGIN SSO
                </a>
                <?php endif; ?>
            </div>
        </div>

    </fieldset>
    <?php echo form_close(); ?> 
</div>
<div class="col-lg-12 bottom-login" >
    <center><?php echo strtoupper(APP_NAME_LONG) ?> &copy; <?php echo START_YEAR.'-'.date('Y') ?></center> 
</div>

</div>
</div>

<style type="text/css">
    .col-lg-12.bottom-login {
        position: absolute;
        bottom: 0;
        margin-bottom: 10px;
        font-size: 11px;
    }
    .frame-login {
        border-top: 4px solid #6d8d6d;
        border-bottom: 3px solid #646a64;
        border-left: 1px solid #3c763d;
        border-right: 1px solid #3c763d;
        padding-bottom: 80px;
        margin-top: 60px;
        padding-top: 20px;
        border-radius: 10px;
        background-color: #fff;
        color: #3c763d;
    }

    .btn-success {
        color: #fff;
        background-color: #3c763d;
        border-color: #4cae4c;
    }

    hr {
        margin-top: 12px;
        margin-bottom: 12px;
        border: 0;
        border-top: 1px solid #eee;
    }
    .form-control {
        height: 36px!important;
    }

    h1, .h1, h2, .h2, h3, .h3 {
        margin-top: 0px;
        margin-bottom: 2px;
    }

</style>
<script type="text/javascript">
    function showPassword(){
        var $pwd = $("#password");
        if ($pwd.attr('type') === 'password') {
            $pwd.attr('type', 'text');
            $(".btn-eye").html('<i class="glyphicon glyphicon-eye-close"></i>');
        } else {
            $pwd.attr('type', 'password');
            $(".btn-eye").html('<i class="glyphicon glyphicon-eye-open"></i>');
        }
    };
</script>


<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Tunggu sebentar...</span>
    </div>
</div>

<div id="modalContainer">
    <?php $this->load->view('main/modals/view_modal_pilih_dokter_smf'); ?>
</div>

<script type="text/javascript">
    var redirect_url = '';

    $(document).ready(function(){
        $("input[type='password']").attr("autocomplete","off");
        $("input[type='username']").attr("autocomplete","off");

        $('#password').keydown(function(event){
         if (event.keyCode === 13) {
            doLogin();   
        }

    })
        $(document).on("click", "button.btn-login", function() {
         doLogin();
     });

        $("#username").select();
    });


    function redirect_to_url () {
        //if (redirect_url) {
        //    window.location.href = redirect_url;//"<?php echo site_url($url); ?>";
        //} else{
            window.location.href = "<?php echo site_url('main/info_rs'); ?>";
        //};
    }
    var yesLogoutUserAktif =0;
    function doLogin(){
        var username = $("#username").val();
        var password = $("#password").val();

        if(username=='' || password==''){
            bootbox.alert("Silakan lengkapi form login terlebih dahulu");
            return false;
        }
        $("#loading").modal('show');
        $.ajax({
            type: 'post',
            dataType: 'json',
            data: {
                username:username,
                password: password,
                url: '<?= !empty($url) ? $url : ""; ?>',
                logoutUserAktif:yesLogoutUserAktif
            },
            url: "<?php echo site_url('main/login'); ?>",
            success: function(response){
                
                if(response.status==1) {
                    redirect_url = response.url;
                    if($("#modalPilihDokterSMF").length !== 0 && response.is_smf == 1 && response.kode_smf)  {
                        $('#pdsmfKodeSMF').val(response.kode_smf);
                        $('#modalPilihDokterSMF').modal('show');
                    } else {
                        redirect_to_url();
                    }
                } else if (response.status==2){
                    if (response.message) {
                        bootbox.alert(response.message);
                    } else { 
                        bootbox.alert('Login Belum Berhasil. Silakan Coba Lagi');
                    }
                    $("#username").val('');
                    $("#password").val('');
                } else if (response.status==3){
                    // konfirmasi login, karena suda ada user yang login//
                    bootbox.dialog({
                        title: 'USER SUDAH LOGIN DI PERANGKAT LAIN',
                        message: "<strong><p>Saat ini user Anda telah login di perangkat yang lain.</p><p>Melanjutkan proses login akan membuat user lainnya keluar dari sistem.</p><p>Anda yakin akan melanjutkan?</p></strong>",
                        buttons: {
                            cancel: {
                                label: "Tidak, batalkan proses login",
                                className: 'btn-danger',
                                callback: function(){
                                    yesLogoutUserAktif=0;
                                }
                            },
                            ok: {
                                label: "Ok, lanjut login",
                                className: 'btn-success',
                                callback: function(){
                                    yesLogoutUserAktif=1;
                                    doLogin();
                                }
                            }
                        }
                    });
                }
                $("#loading").modal('hide');
                return false;

            }
        }).fail(function(){
            $("#loading").modal('hide');
            bootbox.alert('Terjadi kesalahan pada sistem. Silakan coba beberapa saat lagi');
            return false;
        });
    }

    $('#btn-login-with-finger').on('click', function (event) {
        event.preventDefault();
     
            $.ajax({
                url: '<?php echo site_url("main/loginWithFinger") ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    user_name: '11'
                },success: function (res) {
                   console.log(res);
                   if(res.status){
                        window.location = res.finger;
                        

                    }else{
                        showToast('error', 'Akun Tidak Ditemukan! Silahkan login dengan password');
                    }
                }
            });    
     
           
    });




</script>