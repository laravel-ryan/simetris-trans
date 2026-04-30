<style>
    .table {
        width: 100%;
    }
    table.custom-head td {
        border: 1px solid #333333;
    }
	table.table-border-bottom {
		border-bottom: 1.5px solid #333333;
	}
    .table thead td {
        text-align: center;
        vertical-align: middle;
    }
    .table td {
        text-align: center;
        vertical-align: middle;
    }
    .table td.td-align-left {
        text-align: left;
        vertical-align: middle;
    }
    .table td.td-align-right {
        text-align: right;
        vertical-align: middle;
    }
	table.table-bordered {
		border: 1px solid #333333;
	}
	table.table-bordered td
	,table.table-bordered th
	{
		border: 1px solid #333333;
	}
	.text-small {
		font-size: 11px;
	}
	.text-large {
		font-size: 16px;
	}
</style>
<?php
$tanggalMulai = $data['TANGGAL_MULAI'];
$tanggalSelesai = $data['TANGGAL_SELESAI'];
$tahunCuti = $data['TAHUN_CUTI'];
$jumlahAmbilCuti = $data['JUMLAH_AMBIL_CUTI'];

?>
<!-- <table class="table custom-head table-border-bottom" align="center">
    <thead>
        <tr>
            <th colspan="3" align="left"></th>
        </tr>
        <tr>
            <th rowspan="6" style="width: 120px;">
			<?php 
				$logoKiri = FCPATH . '/assets/img/' . APP_LOGO2;
				//echo '<img src="' . $logoKiri . '" style="width: 90px;">';
			?>
            </th>
            <th align="center"  class="text-large" style="width: 433px;"><b>KEMENTERIAN KESEHATAN REPUBLIK INDONESIA</b></th>
            <th rowspan="6" style="width: 120px;">
			<?php 
				$logoKanan = FCPATH . '/assets/img/' . LOGO_RS;
				//echo '<img src="' . $logoKanan . '" style="width: 90px;">';
			?>			
            </th>
        </tr>
        <tr>
            <th align="center" class="text-large"><b>DIREKTORAT JENDERAL PELAYANAN KESEHATAN</b></th>
        </tr>
        <tr>
            <th align="center" class="text-large"><b><?php //echo strtoupper($dataRs['namaRs']); ?></b></th>
        </tr>
        <tr>
            <th align="center" class="text-small"><?php //echo $dataRs['alamat']; ?></th>
        </tr>
        <tr>
            <th align="center" class="text-small"><?php //echo $dataRs['kontak']; ?></th>
        </tr>
        <tr>
            <th align="center" class="text-small"><?php //echo 'Laman: ' . $dataRs['laman'] . ' Pos-el (Email): ' . $dataRs['email']; ?></th>
        </tr>
    </thead>
    <tbody>
    </tbody>
</table> -->
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<table>
        <tr>
            <th align="left"></th>
            <th align="right"><?php echo $dataRs['kota'] . ', ' . $data['TANGGAL_PENGAJUAN'] ?></th>
        </tr>
</table>

<br>
<br>
<br>
<br>
<!--DATA PEGAWAI-->
<table class="table">
	<tbody>
		<tr>
			<td colspan="2"><b>IZIN SEMENTARA PELAKSANAAN <?php echo strtoupper($data['NAMA_CUTI']); ?></b></td>
		</tr>
		<tr>
			<td class="td-align-right" style="width: 330px"><b>NOMOR : KP.04.02/</b></td>
			<td class="td-align-left" style="width: 343px"><b> &nbsp;</b></td>
		</tr>
	</tbody>
</table>
<br>
<br>
<p>1. Diberikan izin sementara untuk melaksanakan <?php echo strtolower(trim($data['NAMA_CUTI'])); ?> kepada Pegawai: </p>
<br>
<br>
<table class="table" style="line-height: 2;">
	<tbody>
		<tr>
			<td rowspan="8" style="width: 40px;"></td>
			<td class="td-align-left" style="width: 120px;">Nama</td>
			<td class="td-align-left" style="width: 510px;">: <?php echo $data['NAMA_PEGAWAI']; ?></td>
		</tr>
		<tr>
			<td class="td-align-left">NIP</td>
			<td class="td-align-left">: <?php echo $data['NIP']; ?></td>
		</tr>
		<!-- <tr>
			<td class="td-align-left">Pangkat/Golongan</td>
			<td class="td-align-left">: <?php //echo $data['PANGKAT'] . " " . $data['NAMA_GOLONGAN']; ?></td>
		</tr> -->
		<tr>
			<td class="td-align-left">Jabatan</td>
			<td class="td-align-left">: <?php echo $data['NAMA_JABATAN']; ?></td>
		</tr>
		<tr>
			<td class="td-align-left">Unit Kerja</td>
			<td class="td-align-left">: <?php echo $data['NAMA_UNIT'] . ' ' . $dataRs['namaRs']; ?></td>
		</tr>
		<!-- <tr>
			<td class="td-align-left">Lama Cuti</td>
			<td class="td-align-left">: <?php //echo $jumlahAmbilCuti; ?> hari</td>
		</tr>
		<tr>
			<td class="td-align-left">Alasan</td>
			<td class="td-align-left">: <?php //echo $data['KETERANGAN']; ?></td>
		</tr>
		<tr>
			<td class="td-align-left">Tempat Cuti</td>
			<td class="td-align-left">: <?php //echo $data['ALAMAT_CUTI']; ?></td>
		</tr> -->
	</tbody>
</table>
<br>
<p>&nbsp;&nbsp;&nbsp;&nbsp;Selama <?php echo $jumlahAmbilCuti; ?> hari, terhitung mulai tanggal <?php echo $tanggalMulai; ?> sampai dengan tanggal <?php echo $tanggalSelesai; ?> dengan ketentuan sebagai berikut:</p>
<ol style="line-height: 2; list-style-type: lower-alpha;">
	<li>Sebelum menjalankan <?php echo strtolower(trim($data['NAMA_CUTI'])); ?>, wajib menyerahkan pekerjaannya kepada atasan langsungnya atau pejabat lain yang ditunjuk.</li>
	<li>Setelah selesai menjalankan <?php echo strtolower(trim($data['NAMA_CUTI'])); ?>, wajib melaporkan diri kepada atasan langsungnya dan bekerja sebagaimana biasa.</li>
</ol>
<p>2. Demikian surat izin <?php echo strtolower(trim($data['NAMA_CUTI'])); ?> ini dibuat untuk dapat digunakan sebagaimana mestinya.</p>
<br>
<!--DATA DIREKTUR-->
<table class="table" style="padding-top: 48px;">
	<tbody>
		<tr>
			<td class="td-align-right"></td>
			<td class="td-align-left">
				<?php echo 'Atasan Langsung'; ?>
				<?php //echo $jabatanKaUnit; ?>
				<?php echo str_repeat('<br>', 7); ?>
				<?php echo $namaKaUnit; ?>
				<br>
				NIP. <?php echo $nipKaUnit; ?>
			</td>
		</tr>
	</tbody>
</table>
<br>
<br>
<br>
<br>
<br>
<br>
<p>Tembusan :</p>
<?php
if(in_array($data['KODE_STATUS_PEGAWAI'], array($kodeStatusPegawaiCpns, $kodeStatusPegawaiPns, $kodeStatusPegawaiP3k))):
?>
<ol>
	<li>Sekretaris Jenderal di Jakarta (sebagai laporan);</li>
	<li>Direktur Jenderal Kementerian Kesehatan;</li>
	<li>Kepala Biro Kepegawaian.</li>
</ol>
<?php else: ?>
<ol>
	<li>Direktur Utama (sebagai laporan);</li>
	<li>Direktur SDM, Pendidikan dan Penelitian;</li>
	<li>Kepala Bagian SDM.</li>
</ol>
<?php endif; ?>