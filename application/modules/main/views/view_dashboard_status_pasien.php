<style>
	.container{
		width: 100%;
		height: 100%;
	}
	.sidebar{
		height:100%;
		position: fixed;
	}
	.queue{
		background-color: #000000;

	}
	table{
		font-weight: bold;

	}
	.table th, .table td{
		border-top: 1px solid #88B04B;
		cursor: pointer;
	}
	h5{
		font-size: 14px;
	}
	#header_menu{
		background-color: #88B04B;
		color: #FFFFFF;
		font-size: 18px;
		border: 1px solid #000000;
		text-align: center;
	}

	.title_queue{
		color: rgb(243, 156, 18);
	}
	.enrolled-patients{
		background-color: #dd4b39;
		font-weight: bold;
		font-size: 60px;
		color: #FFFFFF;
		height: 150px;
		border: 1px solid #000;
	}
	.underserved-patients{
		background-color: #88B04B;
		font-weight: bold;
		font-size: 60px;
		color: #FFFFFF;
		height: 150px;
		border: 1px solid #000;
	}
	#content-status img {
		-webkit-filter : hue-rotate(509deg);
		filter : hue-rotate(509deg);
	}
	.number_pasien{
		margin-top: 50px;
	}
</style>
<br>
<div id="content-status" class="row-fluid">
	<div class="span12">
		<div class="span2 well sidebar">
			<div class="row-fluid " >
				<table class="table">
					<thead><tr><th id="header_menu">LANTAI <?php echo $lantai; ?></th></tr></thead>
					<tbody>
						<?php
						if (!empty($unit)) {
							foreach ($unit as $row => $value) {
								?><tr><td><img width="35px" src="<?php echo base_url() . $value['URL_IMAGE'] ?>">&nbsp;<?php echo $value['NAMA'] ?></td></tr><?php
							}
						}
						?>
					</tbody>
				</table>
			</div>
			<div class="row-fluid">
				<div id="countdown" class="text-center"></div> 
			</div>
		</div>
		<div class="span10 text-center" style="float: right;margin-right: 5px;">
			<?php
			if (!empty($pasien)) {
				$count_pasien = count($pasien);
				foreach ($pasien as $row => $value) {
					$row = $row + 1;
					if ($row === 1) {
						echo '<div class="row">';
					}
					?>
					<div class="span3 queue">
						<div class="row-fluid title_queue "><img width="15%;" src="<?php echo base_url() . $value['URL_IMAGE'] ?>"><h5><br><?php echo $value['NAMA'] ?></h5></div>
						<div class="row-fluid">
							<div class="span6 text-center enrolled-patients">
								<div><br><h4>PASIEN TERDAFTAR</h4></div>
								<div id="pt_<?php echo $value['KODE']; ?>" class="number_pasien"><?php echo $value['JML_REGISTRASI'] ?></div>
							</div>
							<div class="span6 text-center underserved-patients">
								<div><br><h4>PASIEN TERLAYANI</h4></div>
								<div id="pd_<?php echo $value['KODE']; ?>" class="number_pasien"><?php echo $value['JML_TERLAYANI'] ?></div>
							</div>
						</div>
					</div>
					<?php
					if ($row % 4 === 0 && $row !== 1) {
						echo '</div><div class="row" style="margin-top:5px;">';
					} else if ($row === $count_pasien) {
						echo '</div>';
					}
				}
			}
			?>
		</div>
	</div>
</div>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.countdown360.js"></script> 
<script>

	var date = '<?php echo date("d-m-Y"); ?>';

	$(document).ready(function () {

		$countdown = $("#countdown").countdown360({
			radius: 70,
			seconds: 10,
			label: ['detik', 'detik'],
			fontColor: '#FFFFFF',
			autostart: true,
			smooth: true,
			onComplete: function () {
				$countdown.start();
				load_data();
			}
		});

	});

	function load_data() {
		$.ajax({
			url: "<?php echo site_url('main/dashboard/load_status_pasien') ?>",
			data: {
				lantai: '<?php echo $lantai; ?>'
			},
			type: 'post', dataType: 'json',
			error: function (xhr, ajaxOptions, thrownError) {
				console.log('error ajax request, please call administrator');
			},
			beforeSend: function () {
			},
			success: function (response) {
				$.each(response.data, function (index, value) {
					$('#pt_' + value.KODE).empty().html(value.JML_REGISTRASI);
					$('#pd_' + value.KODE).empty().html(value.JML_TERLAYANI);
				});
				if (response.date != date) {
					location.reload();
				}
			},
			complete: function () {
			}
		});
	}

</script>	