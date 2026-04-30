

<?php 
if($accessDenied  != 1){
	?>

	<div class="container">
		<div class="row">
			<h1 class="text-center"></h1>
			<div class="col-lg-6 col-lg-offset-3" style="border: 1px solid #88B04B;padding-bottom: 30px; margin-top: 60px; padding-top: 20px;border-radius: 4px 4px 4px 4px; background-color: #fff;">

				<div class="col-lg-12">
					<h3 class="text-center" style="color:#88b04b;">- LOGIN <?php echo APP_NAME; ?> -</h3>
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
					<?php endif ?>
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
					?>
					<?php echo validation_errors('<div class="alert alert-warning alert-dismissable">', '</div>'); ?>
				</div>
				<div class="col-lg-12">
					<?php 
					$action = isset($form_action)?$form_action:'';
					echo form_open($action, array('id' => 'loginForm', 'class' => 'form-horizontal'));
					?>
					<fieldset>

						<div class="messengger"></div>
						<div class="form-group">
							<label for="inputEmail" class="col-lg-2 control-label">Username&nbsp;&nbsp;&nbsp;</label>
							<div class="col-lg-10">
								<input type="text" class="form-control" name="username" id="inputUsername" placeholder="Username" required>

							</div>
						</div>
						<div class="form-group">
							<label for="inputPassword" class="col-lg-2 control-label">Password&nbsp;&nbsp;&nbsp;</label>
							<div class="col-lg-10">
								<div class="input-group">
									<input type="password" class="form-control" name="password" id="inputPassword" placeholder="password" required>
									<span class="input-group-btn">
										<button class="btn btn-default btn-eye" onClick="showPassword()" type="button"><i class="glyphicon glyphicon-eye-open"></i></button>
									</span>  
								</div>
							</div>
						</div>

						<div class="form-group">
							<label for="inputPassword" class="col-lg-2 control-label">&nbsp;&nbsp;&nbsp;</label>
							<div class="col-lg-10">
								<?php echo !empty($captcha_img)?$captcha_img:''; ?>
							</div>
						</div>

						<div class="form-group">
							<label for="inputPassword" class="col-lg-2 control-label">&nbsp;&nbsp;&nbsp;</label>
							<div class="col-lg-4">
								<input type="text"  class="form-control" name="securityKey" id="securityKey" placeholder="Kode Keamanan" minlength="5" required >
							</div>
						</div>

						<div class="form-group">
							<div class="col-lg-10 col-lg-offset-2 text-center">
								<button type="submit" name="submitLogin" id="submitLogin" value="1" class="btn btn-block btn-primary">Login</button>
							</div>
						</div>
					</fieldset>
					<?php echo form_close(); ?> 
				</div>
			</div>
		</div>

		<style type="text/css">
			.form-control {
				height: 36px!important;
			}

		</style>
		<script type="text/javascript">
			function showPassword(){
				var $pwd = $("#inputPassword");
				if ($pwd.attr('type') === 'password') {
					$pwd.attr('type', 'text');
					$(".btn-eye").html('<i class="glyphicon glyphicon-eye-close"></i>');
				} else {
					$pwd.attr('type', 'password');
					$(".btn-eye").html('<i class="glyphicon glyphicon-eye-open"></i>');
				}
			};
		</script>
	</div>
	<?php
}else{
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
}
?>

<script type="text/javascript">
	$(document).ready(function(){
		$("input[type='password']").attr("autocomplete","off");
		$("input[type='username']").attr("autocomplete","off");
		$("#username").select();
	});

</script>