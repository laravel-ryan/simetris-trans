<html>
<head>
	<link href="<?php echo base_url(); ?>assets/css/bootstrap.css" rel="stylesheet">
	<style type="text/css">
		table{
			font-family:Arial, "Arial Narrow";
            font-size:10px;
            width: 100%;
            border: 2;
            border-color: white;
		}
		.lightgrey{
			background-color: lightgrey;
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
			position: absolute;
			width: 100px;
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
				height: 47px;
	    		width: 100px;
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
	<?php 
	//!empty($peserta->TGL_LAHIR) && !empty($peserta->TCBYR_GENDERPST)
	if (!empty($peserta)) { 
	?>
	<button id="btnCetak" class="btn" title="Cetak"><i class="icon-print"></i>Cetak</button>
	<img class="bpjs-image" src="<?php echo base_url().'assets/img/inhealth.jpeg' ?>">
	<table>
		<tr>
			<td colspan="6" class="center"><b>ASURANSI JIWA INHEALTH INDONESIA</b></td>
		</tr>
		<tr>
			<td colspan="6" class="center small"><b>SURAT JAMINAN PELAYANAN (SJP)</b> <br /><br /><br /></td>
		</tr>

		<tr>
			<td colspan="3"><b>SJP-RJTL</b> Cetakan Ke-<b>1</b> ~ <?php echo date('d-m-Y'); ?></td>
			<td colspan="3"><b>No.SJP</b> <?php echo !empty($peserta->TCBYR_NOSJP) ? $peserta->TCBYR_NOSJP : '-' ?>(COB)</td>
		</tr>
		<tr class="lightgrey">
			<td class="col1">Tanggal SJP</td>
			<td class="col2">:</td>
			<td><?php echo !empty($peserta->TCBYR_TGL_JAMINAN_DMONY) ? $peserta->TCBYR_TGL_JAMINAN_DMONY : '-' ?></td>
			<td>Nama Peserta</td>
			<td>:</td>
			<td><?php echo !empty($peserta->NAMA) ? $peserta->NAMA : '-' ?></td>
		</tr>
		<tr>
			<td>No Rujukan</td>
			<td>:</td>
			<td><?php echo !empty($peserta->TKPAS_NOSURAT) ? $peserta->TKPAS_NOSURAT : '-' ?></td>
			<td>No Kartu</td>
			<td>:</td>
			<td><?php echo !empty($peserta->TCBYR_NOPST) ? $peserta->TCBYR_NOPST : '-' ?></td>
		</tr>
		<tr class="lightgrey">
			<td>Tgl Rujukan</td>
			<td>:</td>
			<td><?php echo !empty($peserta->TGL_RUJUK_DMONY) ? $peserta->TGL_RUJUK_DMONY : '-' ?></td>
			<td>Plan</td>
			<td>:</td>
			<td><?php echo !empty($plan) ? $plan : '-'; ?></td>
		</tr>
		<tr>
			<td>Asal Rujukan</td>
			<td>:</td>
			<td><?php echo !empty($peserta->NAMA_PPK_PERUJUK) ? $peserta->NAMA_PPK_PERUJUK : '-' ?></td>
			<td>MR</td>
			<td>:</td>
			<td><?php echo !empty($peserta->TCBYR_NOMR) ? $peserta->TCBYR_NOMR : '-' ?></td>
		</tr>
		<tr class="lightgrey">
			<td>Diagnosa Awal</td>
			<td>:</td>
			<td><?php echo !empty($peserta->PENYAKIT) ? $peserta->PENYAKIT : '-' ?></td>
			<td>Jns. Kelamin</td>
			<td>:</td>
			<td><?php if(!empty($peserta->TCBYR_GENDERPST)){ echo $peserta->TCBYR_GENDERPST=='L' ? "LAKI-LAKI":"PEREMPUAN";} else{echo '-';} ?></td>
		</tr>
		<tr>
			<td>Tujuan Rujukan</td>
			<td>:</td>
			<td><?php echo !empty($peserta->MPRSAS_POLI_ASKES) ? $peserta->MPRSAS_POLI_ASKES : ''; echo !empty($peserta->MINS_NAMA) ? ' - '.$peserta->MINS_NAMA : ''; ?> </td>
			<td>Tgl Lahir</td>
			<td>:</td>
			<td><?php echo !empty($peserta->TGL_LAHIR_DMONY) ? $peserta->TGL_LAHIR_DMONY : '-' ?></td>
		</tr>
		<tr class="lightgrey">
			<td>Diagnosa RS</td>
			<td>:</td>
			<td>..........</td>
			<td>Badan Usaha</td>
			<td>:</td>
			<td><?php echo !empty($badan_usaha) ? $badan_usaha : '-'; ?></td>
		</tr>
	</table>
	<table style="margin-top:20px;">
		<tr>
			<td colspan="2" style="height: 10px;"></td>
			<td colspan="2" style="height: 10px;"></td>
			<td colspan="2" style="height: 10px;"></td>
		</tr>
		<tr>
			<td colspan="2">VERIFIKATOR</td>
			<td colspan="2">PETUGAS RS</td>
			<td colspan="2"></td>
		</tr>
		<tr>
			<td colspan="2" style="height: 30px;"></td>
			<td colspan="2" style="height: 30px;"></td>
			<td colspan="2" style="height: 30px;"></td>
		</tr>
		<tr>
			<td colspan="2">____________</td>
			<td colspan="2">____________</td>
			<td colspan="2">BERKAS TIDAK BOLEH DIBAWA PULANG</td>
		</tr>
	</table>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.js"></script>
	<script type="text/javascript">
		$(document).ready(function() {
			// $('#btnCetak').focus();
			$('#btnCetak').on('click', function(event) {
				window.print();
				window:close();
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
	                // $('#btnCetak').click();
	                window.print();
	                window:close();
	            }else if (evt.keyCode == 13) {
	            	// $('#btnCetak').click();
	            	window.print();
	            	window:close();
	            }else if (evt.ctrlKey && evt.keyCode == 80) {
	            	preventDefault();
	            }
	        }
		});
	</script>
	<?php }else{ ?>
	<div class="container">
	<div style="top:50px" class="alert alert-danger">
	SEP tidak bisa dicetak karena tidak ditemukan data pasien.
	</div>
	</div>
	<?php } ?>
</body>
</html>