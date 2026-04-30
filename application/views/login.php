<div id="topmenu-anchor"></div>
<?php
$success = $this->session->flashdata('success');
$error = $this->session->flashdata('error');
if (!empty($success)) {
    ?>
    <div class="alert alert-success">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo $success; ?>sukses
    </div>
    <?php
} if (!empty($error)) {
    ?>
    <div class="alert alert-error">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo $error; ?>
    </div>
    <?php
}
?>
<div class="row-fluid" style="height: 1000px;">
    <div class="span3"></div>
    <div class="span6 row-fluid" style="border: 1px solid; margin-top: 60px; border-radius: 4px 4px 4px 4px; background-color: #fff;">
        <div class="span12 btn-inverse"><p style="margin: 10px auto auto 10px;" class="text-center">LOGIN <?php echo APP_NAME; ?></p></div>

        <?php echo form_open('main/login', array('id' => 'loginForm', 'class' => 'form-horizontal')) ?>
        <div class="span12 row-fluid" style="margin-top: 20px;">
            <div class="span2">
                <img width="70px" src="<?php echo base_url('assets/img/'.app_logo2) ?>" style="margin-left: 8px;">
            </div>
            <div class="span8">
                <div class="control-group">
                    <label class="control-label" style="max-width: 80px;" for="username">Username</label>
                    <div class="controls">
                        <input type="text" name="username" id="username" placeholder="Username" style="margin-left: -50px; width: 160px;">
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" style="max-width: 80px;" for="password">Password</label>
                    <div class="controls">
                        <input type="password" name="password" id="password" placeholder="Password" style="margin-left: -50px; width: 160px;">
                    </div>
                </div>
                <?php if (defined('app_logo_bsre') && app_logo_bsre == true) : ?>
                <div class="control-group" style="text-align: center">
                    <p class="small" style="margin-top: 15px;">Sertifikat Elektronik Dijamin oleh :</p>
                    <img src="<?php echo base_url('assets/img/logo-bsre-full.png') ?>" style="height: 50px; margin: 0 auto" title="Sertifikat Elektronik Dijamin oleh Balai Sertifikasi Elektronik (BSrE)">
                </div>
                <?php endif ?>
            </div>
            <div class="span2">
                <img width="100px" src="<?php echo base_url() ?>assets/img/<?php echo !empty($logo_rs) ? $logo_rs : app_logo; ?>" style="margin-left: -8px;">
            </div>
        </div>
        <div style="clear: both"></div>
        <div class="form-actions">
            <button type="button" class="btn btn-login btn-primary">LOGIN</button>
            <button type="button" class="btn btn-login-finger btn-success" id="btn-login-finger">LOGIN FINGER</button>
            <?php if (!empty($sso_enabled)): ?>
            <a href="<?php echo site_url('main/sso_login'); ?>" class="btn btn-warning" id="btn-login-sso" style="margin-left: 5px;">
                <i class="icon-globe icon-white"></i> LOGIN SSO
            </a>
            <?php endif; ?>
        </div>
        <center><?php echo strtoupper(app_name_long) ?> &copy; <?php echo start_year.'-'.date('Y') ?></center> 
        <?php echo form_close(); ?>
    </div>
    <div class="span3"></div>
</div>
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
        if (redirect_url) {
            window.location.href = "<?php echo site_url($url); ?>";
        } else{
            window.location.href = "<?php echo site_url('main/info_rs'); ?>";
        };
    }

    function callbackModalPilihDokterSMF (nama_residen, mpg_kode_dpjp, mpg_nama_dpjp) {
        if (nama_residen === 'undefined' || nama_residen.length <= 2) {
            showToast('warning','Nama Dokter Residen harus lebih dari 2 karakter!');
            $('#pdsmfNamaResiden').focus();
        } else if (!mpg_kode_dpjp) {
            showToast('warning','Dokter DPJP harus dipilih!');
            $('#pdsmfKodeDokter').focus();
        } else {
            $.ajax({
                url: "<?php echo site_url('main/set_residen_session') ?>",
                type: 'POST',
                dataType: 'json',
                data: {
                    nama_residen: nama_residen,
                    mpg_kode_dpjp: mpg_kode_dpjp,
                    mpg_nama_dpjp: mpg_nama_dpjp,
                },
            })
            .done(function(res) {
                if (res == 1) {
                    redirect_to_url();
                } else{
                    showToast('error', 'Gagal menyimpan data residen ke session!');
                };
            })
            .fail(function() {
                showToast('error', 'Error menyimpan data residen ke session!');
            });
        }

    }

    function doLogin(){
        var username = $("#username").val();
        var password = $("#password").val();
        $("#loading").modal('show');
        $.ajax({
            type: 'post',
            dataType: 'json',
            data: {
                username:username,
                password: password,
                url: '<?= !empty($url) ? $url : ""; ?>'
            },
            url: "<?php echo site_url('main/login'); ?>",
            success: function(respon){
                $("#loading").modal('hide');
                if(respon.status==1) {
                    if(respon.hasFinger){
                        <?php /* login fingerspot, added by ardhitya */ ?>
                        bootbox.dialog(
                            '<h1>Untuk dapat melanjutkan menggunakan sistem, Anda harus melakukan <span class="text-error"><u>scan finger</u></span> menggunakan alat fingerspot yang terpasang di komputer Anda.</h1><br><br><h1>Apakah Anda ingin melanjutkan proses login?</h1>',
                            [
                            {
                                "label" : "Tidak",
                                "class" : "btn-danger btn-large",
                                "callback": function(e) {

                                }
                            },
                            {
                                "label" : "Ya, Login Finger",
                                "class" : "btn-success btn-large",
                                "callback": function(e) {
                                    window.location=respon.linkFinger; 
                                    setInterval(function(){ checkFingerLogin() }, 5000);

                                }
                            }
                            ],
                            {
                                headerClass:'btn-success',
                                headerTitle:'SCAN FINGER PRINT',
                            }
                            );
                        
                        return false;
                    }
                    redirect_url = respon.url;
                    if($("#modalPilihDokterSMF").length !== 0 && respon.is_smf == 1 && respon.kode_smf)  {
                        $('#pdsmfKodeSMF').val(respon.kode_smf);
                        $('#modalPilihDokterSMF').modal('show');
                    } else {
                        redirect_to_url();
                    }
                } else if (respon.status==2){
                    alert('Login Belum Berhasil. Silakan Coba Lagi');
                    $("#username").val('');
                    $("#password").val('');
                }
                return false;

            }
        });
    }

    function checkFingerLogin(){
        $.ajax({
            type: 'post',
            dataType: 'json',
            data: {
                url: '<?= !empty($url) ? $url : ""; ?>'
            },
            url: "<?php echo site_url('main/checkFingerLogin'); ?>",
            success: function(respon){
                if(respon.status==1) {
                     redirect_url = respon.url;
                     redirect_to_url();
                } 
            }
        });
    }
    function checkProcess($params){
         $.ajax({
           url: '<?php echo site_url("main/check_process") ?>',
            type: 'POST',
            dataType: 'json',
            data: {
                params: $params
            },
            success: function(respon){
                if(respon.status==1) {
                    redirect_to_url();
                } 
            }
        });
    }
    $('#btn-login-finger').on('click', function (event) {
        event.preventDefault();
        let username = $('#username').val();
        if(username){
            $.ajax({
                url: '<?php echo site_url("main/fingergenerator") ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    user_name: username
                },success: function (res) {
                    if(res.status){
                        window.location = res.finger;
                        var remainingTime = 3;
                        var timer = setInterval(function(){
                          if (remainingTime <= 0) {
                            clearTimeout(timer);
                            checkProcess(username);
                          } else {
                            checkProcess(username);
                            remainingTime--;
                          }

                        }, 3000);

                    }else{
                        showToast('error', 'Akun Tidak Ditemukan! Silahkan login dengan password');
                    }
                }
            });    
        }else{
            showToast('error', 'Silahkan isi username anda');
        }
       
           
    });
</script>