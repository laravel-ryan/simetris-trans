<?php

class MYPDF extends PDF {

	private $param;

	function __construct($param = array()) {
		parent::__construct();
		$this->setHeaderFont(Array('times', '', 8));
		$this->setFooterFont(Array('times', 'I', 8));
		$this->SetHeaderMargin(3);
		$this->SetMargins(5, 25, 5);
		$this->setPageOrientation('P');
		$this->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
		$this->SetFooterMargin(PDF_MARGIN_FOOTER);
		$this->SetAutoPageBreak(true, 25);
		$this->param = $param;
	}

	public function Header() {

		$this->SetFont('times', '', 10);
		if( APP_HEADER_SUB ){
			$this->MultiCell(120, 30, '<h3>' .strtoupper('UNIT PELAYANAN DARAH '). '</h3>', 0, 'C', 0, 1, 50, 10, true, 0, true, true, 0, '', false);
		}
		$this->MultiCell(120, 30, strtoupper(isset($this->param['rs']->NAMA_RS) ? $this->param['rs']->NAMA_RS : 'Nama RS') . ' ' . strtoupper(isset($this->param['rs']->NAMA_KOTA) ? $this->param['rs']->NAMA_KOTA : 'Nama Kota'), 0, 'C', 0, 1, 50, 15, true, 0, true, true, 0, '', false);
		$this->Line(10, 20, 200, 20, array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => ''));
	}

	public function Footer() {
	}

}

//$this->load->model("pelayanan_penunjang/reg_penunjang_model");

$pdf = new MYPDF(array('rs' => $rs));
$pdf->SetAuthor(APP_NAME);
$pdf->SetTitle('BUKTI REGISTRASI DONOR DARAH');
$pdf->SetSubject('BUKTI REGISTRASI DONOR DARAH');
$pdf->SetKeywords('laporan, pdf');
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
$pdf->AddPage('P', 'A4');
$pdf->SetFont('times', '', 9);
ob_start();
?>

<style>
	h4{
		text-align: center;
	}

	.text-left{
		text-align: left;
	}
	.text-center{
		text-align: center;
	}
	.text-right{
		text-align: right;
	}
	.text-bold{
		font-weight: bold;
	}
	.text-italic{
		font-style: italic;
	}

	.no{
		width: 30px;
	}
	.barcode{
		width: 75px;
	}
	.kantong{
		width: 75px;
	}
	.goldar{
		width: 45px;
	}
	.bold {
		font-weight: bold;
		font-size: 10px;
	}



</style>
<?php if (isset($_GET['d'])) pr($donor); ?>
  <table border="0" cellpadding="1" cellspacing="1">
      <tbody>
          <tr>
              <td>
					<h4 style="text-align: left;">IDENTITAS DONOR</h4>
					<br>
					<table width="100%" border="0">
						<tr>
							<td style="width: 100px;">No Antrian</td>
							<td style="width: 400px;">:	<?php if($is_online){ echo $online->no_antrian; }?></td>
						</tr>
						<tr>
							<td style="width: 100px;">Tanggal daftar</td>
							<td style="width: 400px;">: <?php if($process && !$is_online){ echo $donor->tgl_reg_kunjungan;}else{echo $online->tgl_register_donor_online;} ?></td>
						</tr>
						<tr>
							<td style="width: 100px;">Agenda</td>
							<?php $namaAgendanUPTD = wordwrap($online->nama_agenda_uptd, 38, "<br />\n", false);?>
							<td style="width: 400px;word-wrap: break-word;">: <?php if($is_online){echo $namaAgendanUPTD;} ?></td>
						</tr>
						<tr>
							<td style="width: 100px;">Lokasi</td>
							<?php $lokasiAgendaUPTD = wordwrap($online->lokasi_agenda_uptd, 50, "<br />\n", false);?>
							<td style="width: 400px;word-wrap: break-word;">: <?php if($is_online){echo $lokasiAgendaUPTD;} ?></td>
						</tr>
						<tr>
							<td style="width: 100px;">NIK/pasport</td>
							<td style="width: 400px;">: <?php if($process && !$is_online){echo $donor->no_identitas;}else{ echo $online->no_identitas;} ?></td>
						</tr>
						<tr>
							<td style="width: 100px;">Nama</td>
							<?php 
							$namaDonor = wordwrap(rtrim($donor->nama_donor), 35, "<br />\n", false);
							 $namaDonorOnline = wordwrap(rtrim($online->nama_donor), 35, "<br />\n", false);
							 ?>
							<td style="width: 400px;word-wrap: break-word;">: <span style="text-transform:uppercase;font-weight: bold;"><?php if($process && !$is_online){echo $namaDonor;}else{ echo $namaDonorOnline;} ?></span></td>
						</tr>
						<tr>
							<td style="width: 100px;">TTL</td>
							<td style="width: 400px;">: <?php if($process && !$is_online){ if(!empty($donor->tempat_lahir)){ echo $donor->tempat_lahir; echo ", ";} ?> <?php echo $donor->sort_tgl_lahir;}else{ if(!empty($online->tempat_lahir)){ echo $online->tempat_lahir; echo ", ";} ?> <?php echo $online->sort_tgl_lahir; } ?></td>
						</tr>
						<tr>
							<td style="width: 100px;">Jenis kelamin</td>
							<?php if($process && !$is_online){?>
							<td style="width: 400px;">: <span style="<?php if(!empty($donor->jenis_kelamin)&&$donor->jenis_kelamin != 'L'){echo 'text-decoration: line-through;'; }?>"> L </span> / <span style="<?php if(!empty($donor->jenis_kelamin)&&$donor->jenis_kelamin != 'P'){echo 'text-decoration: line-through;'; }?>"> P </span></td>
							<?php }else{ ?>
								<td style="width: 400px;">: <span style="<?php if(!empty($online->jenis_kelamin)&&$online->jenis_kelamin != 'L'){echo 'text-decoration: line-through;'; }?>"> L </span> / <span style="<?php if(!empty($online->jenis_kelamin)&&$online->jenis_kelamin != 'P'){echo 'text-decoration: line-through;'; }?>"> P </span></td>
							<?php } ?>
						</tr>
						<tr>
							<td style="width: 100px;">Alamat</td>
								<?php $alamatwrap = wordwrap($online->alamat, 45, "<br />\n", false);?>
								<?php $alamatwrapdonor = wordwrap($donor->alamat, 45, "<br />\n", false);?>
							<td style="width: 400px;word-wrap: break-word;">: <?php if($process && !$is_online){echo $alamatwrapdonor; }else{echo $alamatwrap;}?></td>
						</tr>
						<tr>
							<td style="width: 100px;">Jenis Donor</td>
							<?php if($status && !$is_online){   ?>
							<td style="width: 400px;">:   <span style="<?php if(!empty($donor->jenis_donor)&&$donor->jenis_donor != '1'){echo 'text-decoration: line-through;'; }?>"> Sukarela </span> / <span style="<?php if(!empty($donor->jenis_donor)&&$donor->jenis_donor != '2'){echo 'text-decoration: line-through;'; }?>"> Pengganti </span></td>
							<?php }else{?>
								<td style="width: 400px;">: <span  >Sukarela</span> / <span  >Pengganti</span></td>
							<?php } ?>
						</tr>
						<tr>
							<td style="width: 100px;">Nama pasien</td>
							<td style="width: 400px;">: <?php if(!$is_online && $pageRegister === false){  echo $donor->nama_pasien; } ?></td>
						</tr>
						<tr>
							<td style="width: 100px;">No RM</td>
							<td style="width: 400px;">: <?php if(!$is_online && $pageRegister === false){ echo $donor->no_rm_pasien;} ?></td>
						</tr>
						<tr>
							<td style="width: 100px;">Bangsal</td>
							<td style="width: 400px;">: <?php if(!$is_online && $pageRegister === false){  echo $donor->bangsal;} ?></td>
						</tr>
						<tr>
							<td style="width: 100px;">Goldar</td>
							<td style="width: 400px;">: <?php if(!$is_online && $pageRegister === false){  echo $donor->golongan_darah_nama; } ?>A B O AB</td>
						</tr>
						<tr>
							<td style="width: 100px;">Jenis Komponen</td>
							<td style="width: 400px;">: <?php  if(!$is_online && $pageRegister === false){ echo $donor->jenis_komponen;} ?></td>
						</tr>
					</table>
				</td>
				<td>
					<h4 style="text-align: left;">PEMERIKSAAN DOKTER</h4>
					<table width="100%" border="0">
						<tr>
							<td style="width: 100px;">Anamnesa</td>
								<?php if($status){   ?>
							<td style="width: 400px;">: <span  style="<?php if(!empty($donor->Anamneses)&&$donor->Anamneses != '1' && $pageRegister === false){echo 'text-decoration: line-through;'; }?>">dilakukan</span> / <span  style="<?php if(!empty($donor->Anamneses)&&$donor->Anamneses != '0' && $pageRegister === false){echo 'text-decoration: line-through;'; }?>">tidak dilakukan</span></td>
								<?php }else{?>
								<td style="width: 400px;">: <span  >dilakukan</span> / <span  >tidak dilakukan</span></td>
							<?php } ?>
						</tr>
						<tr>
							<td style="width: 100px;">Tekanan darah</td>
							<?php if($status){  ?>
							<td style="width: 400px;">: <?php if(!empty($donor->sistole)){echo $donor->sistole;}else{echo "………";} ?> / <?php if(!empty($donor->diastole)){echo $donor->diastole;}else{echo "……";} ?> mmHg</td>
								<?php }else{?>
								<td style="width: 400px;">: </td>
						
							<?php } ?>
						</tr>
						<tr>
							<td style="width: 100px;">Status</td>
							<td style="width: 400px;">: Diterima / Ditolak</td>
						</tr>
						<tr>
							<td style="width: 100px;">Alasan</td>
							<?php if($status){   ?>
							<td style="width: 400px;">: <?php  echo $donor->alasan; ?></td>
								<?php }else{?>
								<td style="width: 400px;">: </td>
							<?php } ?>
						</tr>
						<tr>
							<td style="width: 100px;">Dokter periksa</td>
								<?php if($status){   ?>
							<td style="width: 400px;">: <?php echo $donor->nama_dokter_periksa_darah; ?></td>
								<?php }else{?>
								<td style="width: 400px;">: </td>
							<?php } ?>
						</tr>
					</table>
				</td>
			</tr>
			<tr>
				<td>
					<br>
					<h4 style="text-align: left;">PEMERIKSAAN AWAL</h4>
					<table width="100%" border="0">
						<tr>
							<td style="width: 100px;">Goldar</td>
							<?php if($status){   ?>
							<td style="width: 400px;">: <span style="<?php if(!empty($donor->golongan_darah_nama)&&$donor->golongan_darah_nama != 'A'){echo 'text-decoration: line-through;'; }?>"> A </span><span style="<?php if(!empty($donor->golongan_darah_nama)&&$donor->golongan_darah_nama != 'B'){echo 'text-decoration: line-through;'; }?>"> B </span><span style="<?php if(!empty($donor->golongan_darah_nama)&&$donor->golongan_darah_nama != 'O'){echo 'text-decoration: line-through;'; }?>"> O </span><span style="<?php if(!empty($donor->golongan_darah_nama)&&$donor->golongan_darah_nama != 'AB'){echo 'text-decoration: line-through;'; }?>"> AB </span></td>
							
						<?php }else{?>
								<td style="width: 400px;">: <span > A </span><span> B </span><span > O </span><span> AB </span></td>
							<?php } ?>
						</tr>
						<tr>
							<td style="width: 100px;">Rhesus</td>
							<?php if($status){   ?>
							<td style="width: 400px;">: <span style="<?php if(!empty($donor->rhesus)&&$donor->rhesus != '1'){echo 'text-decoration: line-through;'; }?>">Positif</span> / <span style="<?php if(!empty($donor->rhesus)&&$donor->rhesus != '0'){echo 'text-decoration: line-through;'; }?>">Negatif</span> </td>
							<?php }else{?>
								<td style="width: 400px;">: <span > Positif </span> / <span> Negatif </span></td>
							<?php } ?>
						</tr>
						<tr>
							<td style="width: 100px;">HB</td>
							<?php if($status){   ?>
							<td style="width: 400px;">: <?php echo $donor->hb; ?></td>
							<?php }else{?>
								<td style="width: 400px;">: </td>
							<?php } ?>
						</tr>
						<tr>
							<td style="width: 100px;">Status</td>
							<?php if($status){   ?>
							<td style="width: 400px;">: <span style="<?php if(!empty($donor->status_diterima_teks)&&$donor->status_diterima_teks != 'Diterima' &&$donor->status_diterima_teks != 'Belum Diproses'){echo 'text-decoration: line-through;'; }?>">Diterima </span> / <span style="<?php if(!empty($donor->status_diterima_teks)&&$donor->status_diterima_teks != 'Ditolak'&&$donor->status_diterima_teks != 'Belum Diproses'){echo 'text-decoration: line-through;'; }?>"> Ditolak</span> </td>
							<?php }else{?>
								<td style="width: 400px;">: <span > Diterima </span> / <span> Ditolak </span></td>
							<?php } ?>
						</tr>
						<tr>
							<td style="width: 100px;">Petugas</td>
							<?php if($status){   ?>
							<td style="width: 400px;">: <?php echo $donor->nama_petugas_hb; ?></td>
									<?php }else{?>
								<td style="width: 400px;">: </td>
							<?php } ?>
						</tr>
					</table>					
				</td>
				<td>
					<h4 style="text-align: left;">PENGAMBILAN DARAH</h4>
					<h4 style="text-align: left;">BARCODE</h4>
					<?php  $donor->barcode_kantong_darah; ?>
					<table width="100%" border="1">
						<tr>
							<td style="width: 300px;height: 100px;"></td>
						</tr>
						
					</table>
					<br><br>
					<table width="100%" border="0">
						<tr>
							<td style="width: 100px;">Petugas Aftap</td>
								<?php if($status){   ?>
							<td style="width: 400px;">: <?php echo $donor->nama_petugas_nama; ?></td>
							<?php }else{?>
								<td style="width: 400px;">: </td>
							<?php } ?>

						</tr>
						
					</table>			
				</td>
			</tr>
		</tbody>
	</table>




<?php

$content = ob_get_contents();
ob_end_clean();
$pdf->writeHTMLCell(0, 0, '', '', $content, 0, 1, 0, true, '', true);
$pdf->Output('BUKTI REGISTRASI DONOR DARAH.pdf', 'I');
?>