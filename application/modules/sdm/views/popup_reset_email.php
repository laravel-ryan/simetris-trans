<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="/assets/css/bootstrap3.min.css" rel="stylesheet">
	<title>Reset Email Pegawai</title>
	<style type="text/css">
		body{
			margin-top: 20px;
		}
	</style>
</head>
<script type="text/javascript">
	
	function cWindow(){
		window.close();
	}
</script>
<body>

	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<form method="POST" action="<?php echo current_url(); ?>" onsubmit="return confirm('Yakin akan melakukan reset password?');">
					<div class="form-group text-center">
						<strong>RESET PASSWORD EMAIL PEGAWAI</strong>
					</div>
					<div class="form-group">
						<label for="">Nama Pegawai</label>
						<input type="type" class="form-control" readonly id="" name="nama" value="<?php echo $dataEmail->mpg_nama; ?>">
					</div>

					<div class="form-group">
						<label for="">Email address</label>
						<input type="email" class="form-control" readonly id="" name="email" value="<?php echo $dataEmail->username; ?>">
					</div>

					<div class="form-group text-center" style="border:1px solid black;padding:5px;">
						
						<?php 

							if($afterreset){
								echo '<p class="text-success">Password telah diganti menjadi default (123456). Berikan informasi kepada user untuk mengganti password menjadi yang lebih aman pada dashboard email mereka.</p>';
								echo '<script type="text/javascript">setTimeout(cWindow, 10000);</script>';

							}else{
								echo '<p class="text-success">Password akan diganti dengan default (123456)</p>';
							}
						?>
						


						
					</div>
					<div class="form-group text-center">
						<button type="button" onClick="window.close()" class="btn btn-primary text-center btn-default">Batal</button>
						<button type="submit" value="1" name="reset" class="btn btn-primary text-center btn-success">Reset</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</body>

</html>