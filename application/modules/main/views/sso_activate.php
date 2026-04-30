<div class="container">
    <div class="row">
        <div class="frame-login col-lg-6 col-lg-offset-3">

            <div class="col-lg-12">
                <h3 class="text-center">- AKTIVASI SSO -</h3>
                <p class="text-center text-muted" style="font-size:13px;">
                    Gunakan username &amp; password dari sistem kepegawaian (HRIS)
                </p>
                <hr>
            </div>

            <div class="col-lg-12">
                <?php if (!empty($error)): ?>
                <div class="alert alert-danger alert-dismissable">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">&times;</button>
                    <?php echo htmlspecialchars($error); ?>
                </div>
                <?php endif; ?>
                <?php if (!empty($success)): ?>
                <div class="alert alert-success alert-dismissable">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">&times;</button>
                    <?php echo htmlspecialchars($success); ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-12">
                <?php echo form_open('main/sso_activate_process', array('id' => 'activateForm', 'class' => 'form-horizontal')); ?>
                <fieldset>

                    <div class="form-group">
                        <label class="col-lg-3 control-label">Username</label>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" name="username"
                                   placeholder="Username sistem kepegawaian" required autocomplete="off">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-lg-3 control-label">Password</label>
                        <div class="col-lg-9">
                            <div class="input-group">
                                <input type="password" class="form-control" name="password" id="act-password"
                                       placeholder="Password sistem kepegawaian" required autocomplete="off">
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button"
                                            onclick="var f=document.getElementById('act-password');f.type=f.type==='password'?'text':'password'">
                                        <i class="glyphicon glyphicon-eye-open"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-lg-9 col-lg-offset-3">
                            <button type="submit" class="btn btn-primary btn-block" id="btn-activate">
                                <i class="glyphicon glyphicon-ok"></i> Aktivasi &amp; Login SSO
                            </button>
                            <a href="<?php echo site_url('main/login_form'); ?>" class="btn btn-default btn-block" style="margin-top:5px;">
                                <i class="glyphicon glyphicon-arrow-left"></i> Kembali ke Login
                            </a>
                        </div>
                    </div>

                </fieldset>
                <?php echo form_close(); ?>
            </div>

            <div class="col-lg-12" style="margin-top:15px;">
                <div class="alert alert-info" style="font-size:12px;">
                    <strong>Informasi:</strong> Proses ini akan membuat akun SSO Anda secara otomatis
                    dan hanya perlu dilakukan <strong>sekali</strong>. Login berikutnya cukup menggunakan tombol
                    <strong>LOGIN SSO</strong>.
                </div>
            </div>

            <div class="col-lg-12 bottom-login">
                <center><?php echo strtoupper(APP_NAME_LONG) ?> &copy; <?php echo START_YEAR.'-'.date('Y') ?></center>
            </div>

        </div>
    </div>
</div>

<script>
document.getElementById('activateForm').addEventListener('submit', function() {
    var btn = document.getElementById('btn-activate');
    btn.disabled = true;
    btn.innerHTML = '<i class="glyphicon glyphicon-refresh"></i> Memproses...';
});
</script>
