<style type="text/css">
.twPc-bg {
    /*background-image: url("<?php echo base_url().'assets/img/profile-background.jpg'; ?>");*/
    background-position: 0 50%;
    background-size: 100% auto;
    border-bottom: 1px solid #e1e8ed;
    border-radius: 4px 4px 0 0;
    height: 120px;
    width: 100%;
}
.twPc-block {
    display: block !important;
}
.twPc-button {
    margin: -35px -10px 0;
    text-align: right;
    width: 100%;
}
.twPc-avatarLink {
    background-color: #fff;
    border-radius: 6px;
    display: inline-block !important;
    float: left;
    margin: -100px 5px 0 0px;
    max-width: 100%;
    padding: 1px;
    vertical-align: bottom;
}
.twPc-avatarImg {
    border: 2px solid #fff;
    border-radius: 7px;
    box-sizing: border-box;
    color: #fff;
    height: 200px;
    width: 150px;
}
.twPc-divUser {
    margin: 5px 0 0;
}
.twPc-divName {
    font-size: 18px;
    font-weight: 700;
    line-height: 21px;
}
.twPc-divName a {
    color: inherit !important;
}
.btn-div {
    float: right;
    margin-right: 10px;
}
.div-profile {
    margin-top: 100px;
}
.kotak-luar {
    border: solid 3px #263015;
    padding-bottom: 25px;
    border-radius: 5px;
}
</style>

<div class="row div-profile">
    <div class="col-lg-3"></div>
    <div class="col-lg-6 kotak-luar">
	
        <a class="twPc-bg twPc-block"></a>
        <div>
            <a title="Mert S. Kaplan" class="twPc-avatarLink">
                <img alt="<?php echo $nama; ?>" src="<?php echo site_url()."/anjungan/load_image_by_kode_pegawai/foto/".$mpg_kode; ?>" class="twPc-avatarImg">
            </a>
			
            <div class="twPc-divUser">
                <div class="twPc-divName">
                    <a href=""><?php echo $nama; ?></a>
                </div>
                <span>
                    <a href=""><?php echo $nip; ?></a>
                </span>
            </div>
			
			<div class="twPc-divUser">
				                <span>
                    <a href="">Userlogin :</a>
                </span>
                <div class="twPc-divName">
					<select name="" id="role_finger">
						<?php foreach($role->result() as $val){ ?>
						<option value="<?php echo $val->MU_USERNAME."-".$val->MU_PASSWORD; ?>"><?php echo $val->MU_USERNAME; ?></option>
						<?php } ?>
					</select>
                </div>
                
            </div>
			
            <?php echo form_open('main/login', array('id' => 'loginForm', 'class' => 'form-horizontal')) ?>
            <input type="hidden" name="username" id="username" value="<?php echo $username; ?>"/>
            <input type="hidden" name="password" id="password" value="<?php echo $password; ?>"/>
            <input type="hidden" name="finger" value="true"/>
            <div class="btn-div">
                <button type="button" class="btn btn-large btn-login btn-primary" autoFocus>Login</button>
                <a href="<?php echo site_url('main/login'); ?>" type="button" class="btn btn-large btn-default">Batal</a>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
    <div class="col-lg-3"></div>
</div>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Tunggu sebentar...</span>
    </div>
</div>
<script type="text/javascript">
    var redirect_url = '';

    $(document).ready(function(){
		$('#role_finger').change(function(){
			var role = $('#role_finger option:selected').val();
			var arr = role.split('-');
			$('#username').val(arr[0]);
			$('#password').val(arr[1]);
			//alert(arr[1]);
		});
        $("input[type='password']").attr("autocomplete","off");
        $("input[type='username']").attr("autocomplete","off");

        $(document).on("keydown", function(event) {
            if (event.keyCode === 13) {
                doLogin();   
            }
        });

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
            if(respon.status==1) {
                redirect_url = respon.url;
                if($("#modalPilihDokterSMF").length !== 0 && respon.is_smf == 1 && respon.kode_smf)  {
                    $('#pdsmfKodeSMF').val(respon.kode_smf);
                    $('#modalPilihDokterSMF').modal('show');
                } else {
                    redirect_to_url();
                }
            } else if (respon.status==2){
                $("#loading").modal('hide');
                alert('Login Belum Berhasil. Silakan Coba Lagi');
                $("#username").val('');
                $("#password").val('');
            }
            return false;

            }
        });
    }
</script>