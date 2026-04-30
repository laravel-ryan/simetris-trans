<link href="<?php echo base_url() ?>assets/css/jquery.dataTables.css" rel="stylesheet">
<link href="<?php echo base_url() ?>assets/css/bootstrap-modal.css" rel="stylesheet">
<style type="text/css">
	.input-datetime {text-align: center;}
	span.counter {
	    font-weight: bold;
	    background: white;
	    border-radius: 15%;
	    padding: 2px 4px;
	    color: #000;
	}
</style>
<?php
// echo '<pre>';
// print_r($arr_total);
// echo '</pre>';exit;
    // [KODEBOOKING] => 24060301280102228273
    // [NOPST] => 0000095919805
    // [NORM] => 02228273
    // [NAMA] => TUKINEM
    // [NOSEP] => 1202R0010624V000817
    // [TGL_INSERT] => 
    // [jeniskunjungan] => 2
    // [nomorreferensi] => 0179U0350524P000037
    // [createdtime] => 1717376431020
    // [kodebooking] => 24060301280102228273
    // [norekammedis] => 02228273
    // [nik] => 3404055507510001
    // [nokapst] => 0000095919805
    // [noantrean] => 93
    // [kodepoli] => 017
    // [sumberdata] => Bridging Antrean
    // [estimasidilayani] => 1717416000000
    // [kodedokter] => 29048
    // [jampraktek] => 10:00-13:00
    // [nohp] => 081328048905
    // [tanggal] => 2024-06-03
    // [ispeserta] => 1
    // [status] => Belum dilayani
?>
<div class="container-fluid">
	<div class="row-fluid">
		<div class="span12" style="margin-top:2em">
			<h2>List kode booking di server RS</h2>
			<h2>Ajax selesai <b id="counter_kode_booking">0</b></h2>
			<table id="tabelKodeBooking" class="table">
				<thead>
					<tr>
						<th>Kode Booking</th>
						<th>No. Peserta</th>
						<th>No. RM</th>
						<th>Tanggal</th>
						<th>Status</th>
						<th>Aksi <button class="btn btn-success" onclick="$('.btn-lengkapi-belum').click()">Kirim Ulang</button></th>
					</tr>
				</thead>
				<tbody>
					<?php
						if (!empty($kodebooking)) {
							foreach ($kodebooking as $kkey => $kval) {
								echo '<tr>';
									echo '<td>'.$kval['kodebooking'].'</td>';
									echo '<td>'.$kval['nomorkartu'].'</td>';
									echo '<td>'.$kval['norm'].'</td>';
									echo '<td>'.$kval['tanggalperiksa'].'</td>';
									echo '<td></td>';
									echo '<td><button class="btn btn-success btn-lengkapi-belum" onclick="single_create(\''. base64_encode(json_encode($kval)) .'\')"><i class="fa fa-lg fa-refresh icon-lengkapi-'.$kval['kodebooking'].'"></i> Lengkapi</button></td>';
								echo '</tr>';
							}
						}
					?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.inputmask.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.inputmask.date.extensions.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootbox.v4.min.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/moment.js"></script>
<script type="text/javascript">
	$(function() {
		$('#tabelKodeBooking').DataTable({"pageLength": 100});
	});

	var counter_kode_booking = 0;

	function single_create(param_kodebooking){
		if (param_kodebooking) {
			let decoded_param_kodebooking = window.atob(param_kodebooking)
			let array_param_kodebooking = JSON.parse(decoded_param_kodebooking);
			$('.icon-lengkapi-'+array_param_kodebooking.kodebooking).addClass('fa-spin');
			$.ajax({
				url: "<?php echo site_url('api/bpjs/tambah_antrian'); ?>",
				type: 'post',
				dataType: 'json',
				data: array_param_kodebooking
			})
			.done(function(response) {
				counter_kode_booking++;
				$('#counter_kode_booking').html(counter_kode_booking);
			})
			.fail(function(jqXHR, textStatus) {

			})
			.always(function() {
				$('.icon-lengkapi-'+array_param_kodebooking.kodebooking).removeClass('fa-spin');
			});
		}
	}
</script>