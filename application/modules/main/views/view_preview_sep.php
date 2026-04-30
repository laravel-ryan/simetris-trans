<html>
<head>
	<link href="<?php echo base_url(); ?>assets/css/bootstrap.css" rel="stylesheet">
	<style type="text/css">
		table{
			font-family:Arial, "Arial Narrow";
            font-size:10px;
            width: 100%;
		}
		.center{
			text-align: center;
		}
		.col1{
			width: 20%;
		}
		.col2{
			width: 1%;
		}
		.col50_1{
			width: 60%;
		}
		.col50_2{
			width: 40%;
		}
		.bpjs-image{
			/*position: absolute;*/
			width: 180px;
		}
		#btnCetak{
			float: right;
			width: 45px;
			text-align: center;
		}
		@media print{
			table{
				letter-spacing: 5px;
			}
			.bpjs-image{
				height: 32px;
	    		width: 250px;
			}
			#btnCetak{
				display: none;
			}
		}
		.subscript{
			font-size: 8px;
		}
	</style>
</head>
<body>
	<?php //if (!empty($peserta->TGL_LAHIR) && !empty($peserta->TCBYR_GENDERPST)) { ?>
	<?php //if (true) { ?>
	<?php if (!empty($peserta->TCBYR_NOSJP)) { ?>
	<button id="btnCetak" class="btn" title="Cetak"><i class="icon-print"></i>Cetak</button>
	<img class="bpjs-image" src="<?php echo base_url().'assets/img/bpjs.jpg' ?>">
	<table>
		<tr>
			<td colspan="6" class="center"><b>SURAT ELEGIBILITAS PESERTA</b></td>
		</tr>
		<tr>
			<td colspan="6" class="center"><b><?php echo RS_NAMA_CAPS ?></b></td>
		</tr>
		<tr>
			<td class="col1">No. SEP</td>
			<td class="col2">:</td>
			<td><?php echo !empty($peserta->TCBYR_NOSJP) ? $peserta->TCBYR_NOSJP : '' ?></td>
			<td></td>
			<td></td>
			<td></td>
		</tr>
		<tr>
			<td>Tgl. SEP</td>
			<td>:</td>
			<td><?php echo !empty($peserta->TCBYR_TGL_JAMINAN) ? $peserta->TCBYR_TGL_JAMINAN : '' ?></td>
			<td>No. Urut Dokter</td>
			<td>:</td>
			<td><?php echo !empty($peserta->NO_URUT_DOKTER) ? $peserta->NO_URUT_DOKTER : '' ?></td>
		</tr>
		<tr>
			<td>No. Kartu/No. RM</td>
			<td>:</td>
			<td><?php echo !empty($peserta->TCBYR_NOPST) ? $peserta->TCBYR_NOPST.'&nbsp;/&nbsp;'.$peserta->TCBYR_NOMR : '' ?></td>
			<td>Peserta</td>
			<td>:</td>
			<td><?php echo !empty($peserta->TCBYR_NAMA_JNS_PESERTA) ? $peserta->TCBYR_NAMA_JNS_PESERTA : '' ?></td>
		</tr>
		<tr>
			<td>Nama Peserta</td>
			<td>:</td>
			<td><?php echo !empty($peserta->NAMA) ? $peserta->NAMA : '' ?></td>
			<td>No. Telp</td>
			<td>:</td>
			<td><?php echo !empty($peserta->MPAS_NOTELP) ? $peserta->MPAS_NOTELP : '' ?></td>
		</tr>
		<tr>
			<td>Tgl. Lahir</td>
			<td>:</td>
			<td><?php echo !empty($peserta->TGL_LAHIR) ? $peserta->TGL_LAHIR : '' ?></td>
			<td>COB</td>
			<td>:</td>
			<td></td>
		</tr>
		<tr>
			<td>Jns. Kelamin</td>
			<td>:</td>
			<td><?php echo !empty($peserta->TCBYR_GENDERPST) ? $peserta->TCBYR_GENDERPST : '' ?></td>
			<td class="col1">Jns. Rawat</td>
			<td>:</td>
			<td><?php echo !empty($jenis_pelayanan) ? $jenis_pelayanan : '' ?></td>
		</tr>
		<tr>
			<td>Poli Tujuan</td>
			<td>:</td>
			<td><?php echo !empty($peserta->MPRSAS_POLI_ASKES) ? $peserta->MPRSAS_POLI_ASKES : ''; echo !empty($peserta->MINS_NAMA) ? ' - '.$peserta->MINS_NAMA : ''; ?> </td>
			<td>Kls. Rawat</td>
			<td>:</td>
			<td><?php echo !empty($peserta->kelasRawat) ? $peserta->kelasRawat : '-' ?></td>
		</tr>
		<tr>
			<td>Asal Faskes Tk.II</td>
			<td>:</td>
			<td><?php echo !empty($peserta->TCBYR_NAMA_PPK_I) ? $peserta->TCBYR_NAMA_PPK_I : '' ?></td>
			<td></td>
			<td></td>
			<td></td>
		</tr>
		<tr>
			<td>Diagnosa Awal</td>
			<td>:</td>
			<td><?php echo !empty($peserta->PENYAKIT) ? $peserta->PENYAKIT : '' ?></td>
			<td>Pasien/</td>
			<td></td>
			<td></td>
		</tr>
		<tr>
			<td>Catatan</td>
			<td>:</td>
			<td><?php echo !empty($peserta->CATATAN) ? $peserta->CATATAN : '' ?></td>
			<td>Keluarga Pasien</td>
			<td></td>
			<td></td>
		</tr>
		<tr>
			<td colspan="3" class="col50_1"><i class="subscript">*Saya Menyetujui BPJS Kesehatan menggunakan informasi Medis Pasien jika diperlukan.</i></td>
			<td colspan="3" class="col50_2"></td>
		</tr>
		<tr>
			<td colspan="3" class="col50_1"><i class="subscript">*SEP bukan sebagai bukti penjaminan peserta</i></td>
			<td colspan="3" class="col50_2"></td>
		</tr>
		<tr>
			<td colspan="3"><i>Cetakan ke <?php echo ($peserta->CETAKAN_KE + 1); ?> (<?php echo (!empty($peserta->TCBYR_IS_BRIDGING) && $peserta->TCBYR_IS_BRIDGING == 1) ? 'bridging' : 'by SIMETRISS non bridging' ?>) <?php echo !empty($username) ? 'oleh '.$username : ''; ?></i></td>
			<td>_______________</td>
			<td></td>
			<td></td>
		</tr>
	</table>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.js"></script>
	<script type="text/javascript">
		$(document).ready(function() {
			// $('#btnCetak').focus();
			$('#btnCetak').on('click', function(event) {
				saveCounterCetakanSEP();
			});
			$('#btnTutup').on('click', function(event) {
				window:close();
			});

			var size = [650,300];
			$(window).on('resize', function(){
				window.resizeTo(size[0]+10,size[1]+10);
			});

			$(document).on('keydown', function(evt) {
				evt.preventDefault();
				if ((evt.ctrlKey && evt.keyCode === 80) || evt.keyCode === 13) {
					$('#btnCetak').trigger('click');
				}
				else if(evt.keyCode === 27){
					window:close();
				};
			});

			document.onkeydown = keydown;
	        function keydown(evt)
	        {
	            // Alt + P (80) Cetak SEP
	            if (!evt)
	                evt = event;
	            if (evt.altKey && evt.keyCode == 80) {
	                saveCounterCetakanSEP();
	            }else if (evt.keyCode == 13) {
	            	saveCounterCetakanSEP();
	            }else if (evt.ctrlKey && evt.keyCode == 80) {
	            	preventDefault();
	            }
	        }
		});

		function saveCounterCetakanSEP() {
			$.ajax({
				url: "<?php echo site_url('main/bridging/save_counter_sep') ?>",
				type: 'POST',
				dataType: 'json',
				data: <?php echo json_encode($peserta); ?>,
			})
			.done(function(respon) {
				if (respon.status == 1) {
					window.print();
	                window:close();
				}
			})
			.always(function() {

			});
		}
	</script>
	<?php }else{ ?>
	<div class="container">
	<!-- <div style="top:50px" class="alert alert-danger">
	SEP tidak bisa dicetak karena tidak bridging melalui SIMETRISS. Silakan cetak melalui aplikasi SEP BPJS.
	</div> -->
	<div style="top:50px" class="alert alert-danger">
	SEP tidak bisa dicetak karena belum berhasil dibuat. Silakan cetak melalui aplikasi SEP BPJS.
	</div>
	</div>
	<?php } ?>
</body>
</html>