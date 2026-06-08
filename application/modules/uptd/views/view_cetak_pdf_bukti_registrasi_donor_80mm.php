<?php
// Ensure no output before this point
ob_start(); // Start output buffering at the beginning

class MYPDF extends TCPDF {

    private $param;

    function __construct($param = array()) {
        parent::__construct();
        $this->setHeaderFont(['helvetica', '', 8]);
        $this->setFooterFont(['helvetica', 'I', 8]);
        $this->SetHeaderMargin(3);
        $this->SetMargins(2, 18, 2);
        $this->setPageOrientation('P');
        $this->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        $this->SetFooterMargin(PDF_MARGIN_FOOTER);
        $this->SetAutoPageBreak(true, 25);
        $this->param = $param;
    }

    public function Header() {
        $this->SetFont('helvetica', '', 7);
        $this->Image(FCPATH . '/assets/img/logo_rs_clean.png', 28, 2, 24, 8, '', '', '', false, 300, '', false, false, 0);
        if (defined('APP_HEADER_SUB') && APP_HEADER_SUB) {
            $this->MultiCell(80, 30, '<b>' . strtoupper('UNIT PENGELOLA DARAH') . '</b>', 0, 'C', 0, 1, 0, 10, true, 0, true, true, 0, '', false);
        }
        $this->MultiCell(80, 30, '<b>' . strtoupper(isset($this->param['rs']->NAMA_RS) ? $this->param['rs']->NAMA_RS : 'Nama RS') . '</b>', 0, 'C', 0, 1, 0, 13, true, 0, true, true, 0, '', false);
        $this->MultiCell(80, 30, '<b>BUKTI REGISTRASI DONOR</b>', 0, 'C', 0, 1, 0, 16, true, 0, true, true, 0, '', false);
    }

    public function Footer() {
    }
}

$pdf = new MYPDF(['rs' => $rs]);
$pdf->SetAuthor(APP_NAME);
$pdf->SetTitle('BUKTI REGISTRASI DONOR DARAH');
$pdf->SetSubject('BUKTI REGISTRASI DONOR DARAH');
$pdf->SetKeywords('laporan, pdf');
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
$pdf->AddPage('P', [80, 210]);
$pdf->SetFont('helvetica', '', 8);

?>

<style>
    h4 {
        text-align: left;
    }
    .text-left {
        text-align: left;
    }
    .text-right {
        text-align: right;
    }
    .text-center {
        text-align: center;
    }
    .text-bold {
        font-weight: bold;
    }
    .bold {
        font-weight: bold;
        font-size: 8px;
    }
</style>

<table border="0" cellpadding="1" cellspacing="1" width="100%">
    <tbody>
        <tr>
            <td colspan="2" class="text-center">
                <span class="text-bold">No. Kartu Donor</span><br><?php echo (!empty($donor->no_kartu)) ? $donor->no_kartu : ''; ?>
            </td>
        </tr>
        <tr>
           
            <td colspan="2" class="text-center">
                <?php 
        if (!empty($donor->no_kartu)) {
            $pdf->write1DBarcode($donor->no_kartu, 'C128', 22, 20, 35, 7, 0.4, array('position' => 'C', 'padding' => 0, 'align' => 'C'), 'N');
        } 
        ?>
            </td>
        </tr>
        <?php if ($version == 'standard'){?>
        <tr>
            <td>Agenda</td>
            <td class="text-right"><?php echo ($is_online && !empty($online->nama_agendan_uptd)) ?wordwrap($online->nama_agendan_uptd, 35, "<br />\n", false) : '_ _ _ _ _ _ _ _ _ _ _ _ _'; ?></td>
        </tr>
        <tr>
            <td>Lokasi</td>
            <td class="text-right"><?php echo ($is_online && !empty($online->lokasi_agenda_uptd)) ? wordwrap($online->lokasi_agenda_uptd, 35, "<br />\n", false) : '_ _ _ _ _ _ _ _ _ _ _ _ _'; ?></td>
        </tr>
        <tr>
            <td>Tgl. Daftar</td>
            <td class="text-right"><?php echo ($process && !$is_online)? $donor->tgl_reg_kunjungan : $online->tgl_registrasi_online; ?>
            </td>
        </tr>
        <tr>
            <td>Tgl. Rencana</td>
            <td class="text-right"><?php echo ($process && !$is_online)? $donor->tgl_reg_kunjungan : $online->tgl_rencana; ?>
            </td>
        </tr>
        <tr>
            <td>No. Antrian</td>
            <td class="text-right"><?php echo ($is_online && !empty($online->no_antrian)) ? $online->no_antrian : '_ _ _ _ _ _ _ _ _ _ _ _ _'; ?></td>
        </tr>
         <?php } ?>
        <tr><td span="2"><b>DATA DIRI PENDONOR</b></td></tr>
        <tr>
            <td>NIK/PASPOR</td>
            <td class="text-right"><?php $id = ($process && !$is_online) ? $donor->no_identitas : $online->no_identitas; echo (strlen($id) >= 5) ? substr($id, 0, -5) . '*****' : $id; ?></td>
        </tr>
        <tr>
            <td>Nama</td>
            <td  class="text-right"><span class="text-bold"><?php if ($process && !$is_online) { echo wordwrap(rtrim($donor->nama_donor), 20, "<br />\n", false); } else { echo wordwrap(rtrim($online->nama_donor), 35, "<br />\n", false); } ?></span></td>
        </tr>
        <tr>
            <td>Tgl. Lahir</td>
            <td class="text-right"><?php if ($process && !$is_online) { echo $donor->tgl_lahir; } else { echo $online->tgl_lahir; } ?></td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td class="text-right"><span style="<?php if (!empty($donor->jenis_kelamin) && $donor->jenis_kelamin != 'L') { echo 'text-decoration: line-through;'; } ?>"> L </span> / <span style="<?php if (!empty($donor->jenis_kelamin) && $donor->jenis_kelamin != 'P') { echo 'text-decoration: line-through;'; } ?>"> P </span></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td class="text-right"><?php if ($process && !$is_online) { echo wordwrap($donor->kota_nama, 20, "<br />\n", false); } else { echo wordwrap($online->kota_nama, 35, "<br />\n", false); } ?></td>
        </tr>
        <tr>
            <td>Jenis Donor</td>
            <td class="text-right"><span style="<?php if (!empty($donor->jenis_donor) && $donor->jenis_donor != '1' && $pageRegister === false) { echo 'text-decoration: line-through;'; } ?>"> Sukarela </span> / <span style="<?php if (!empty($donor->jenis_donor) && $donor->jenis_donor != '2' && $pageRegister === false) { echo 'text-decoration: line-through;'; } ?>"> Pengganti* </span></td>
        </tr>
        <tr>
            <td>Nama Pasien*</td>
            <td class="text-right"><?php  echo (!empty($donor->nama_pasien)&& $pageRegister === false) ? $donor->nama_pasien : '_ _ _ _ _ _ _ _ _ _ _ _ _'; ?></td>
        </tr>
        <tr>
            <td>No. RM</td>
            <td class="text-right"><?php echo (!empty($donor->no_rm_pasien)&& $pageRegister === false) ? $donor->no_rm_pasien : '_ _ _ _ _ _ _ _ _ _ _ _ _'; ?></td>
        </tr>
         <?php if ($version == 'standard'){?>
        <tr>
            <td>Bangsal</td>
            <td class="text-right"><?php echo  '_ _ _ _ _ _ _ _ _ _ _ _ _'; ?></td>
        </tr>
        
        <tr>
            <td>Goldar Pasien</td>
            <td class="text-right"> A    B    O    AB</td>
        </tr>
        <tr>
            <td>Jenis Komponen</td>
            <td class="text-right"><?php echo  '_ _ _ _ _ _ _ _ _ _ _ _ _'; ?></td>
        </tr>
        <?php } ?>
        <tr><td span="2"><b>PEMERIKSAAN AWAL</b></td></tr>
        <tr>
            <td>BB / TB</td>
            <td class="text-right"><?php echo (!$is_online) ? 
    (!empty($donor->berat_badan) && !empty($donor->tinggi_badan) && $pageRegister === false ? $donor->berat_badan . " kg / " . $donor->tinggi_badan . " cm" : '_ _ _ _ kg/ _ _ _ _ cm') : 
    (!empty($online->berat_badan) && !empty($online->tinggi_badan) ? $online->berat_badan . " kg / " . $online->tinggi_badan . " cm" : '_ _ _ _ kg/ _ _ _ _ cm'); ?></td>
        </tr>
        <tr>
            <td>Goldar</td>
            <td class="text-right">
                <?php if(!empty($donor->golongan_darah_nama) && $donor->golongan_darah_nama != 'TIDAK TAHU' && $pageRegister === false){?>
                    <span style="<?php if (!empty($donor->golongan_darah_nama) && $donor->golongan_darah_nama != 'A') {
                        echo 'text-decoration: line-through;';
                    } ?>">
                    A </span><span
                    style="<?php if (!empty($donor->golongan_darah_nama) && $donor->golongan_darah_nama != 'B') {
                        echo 'text-decoration: line-through;';
                    } ?>">
                    B </span><span
                    style="<?php if (!empty($donor->golongan_darah_nama) && $donor->golongan_darah_nama != 'O') {
                        echo 'text-decoration: line-through;';
                    } ?>">
                    O </span><span
                    style="<?php if (!empty($donor->golongan_darah_nama) && $donor->golongan_darah_nama != 'AB') {
                        echo 'text-decoration: line-through;';
                    } ?>">
                    AB </span>
                <?php }else{ echo 'A    B    O    AB';} ?>
            </td>
        </tr>
        <tr>
            <td>Rhesus</td>
            <td class="text-right"><span
                    style="<?php if (!empty($donor->rhesus) && $donor->rhesus != '1' && $pageRegister === false) {
                        echo 'text-decoration: line-through;';
                    } ?>">
                    Pos </span> / <span
                    style="<?php if (!empty($donor->rhesus) && $donor->rhesus != '0' && $pageRegister === false) {
                        echo 'text-decoration: line-through;';
                    } ?>">
                    Neg </span></td>
        </tr>
        <tr>
            <td>HB</td>
            <td class="text-right"><?php echo ( !empty($donor->hb) && $pageRegister === false) ? $donor->hb : '_ _ _ _ _ _ _ _ _ _ _ _ _'; ?></td>
        </tr>
        <?php if ($version == 'standard'){?>
        <tr>
            <td>Status</td>
            <td class="text-right"><span
                    style="<?php if (!empty($donor->status_diterima_teks) && $donor->status_diterima_teks != 'Diterima' && $donor->status_diterima_teks != 'Belum Diproses' && $pageRegister === false) {
                        echo 'text-decoration: line-through;';
                    } ?>">
                    Lolos </span> / <span
                    style="<?php if (!empty($donor->status_diterima_teks) && $donor->status_diterima_teks != 'Ditolak' && $donor->status_diterima_teks != 'Belum Diproses' && $pageRegister === false) {
                        echo 'text-decoration: line-through;';
                    } ?>">
                    Tidak </span></td>
        </tr>
        <tr>
            <td>Petugas</td>
            <td class="text-right"><?php echo ( !empty($donor->nama_petugas_hb) && $pageRegister === false) ? $donor->nama_petugas_hb : '_ _ _ _ _ _ _ _ _ _ _ _ _'; ?></td>
        </tr>
        <?php } ?>
        <tr><td span="2"><b>PEMERIKSAAN DOKTER</b></td></tr>
        <?php if ($version == 'standard'){?>
        <tr>
            <td>Anamnesis</td>
            <td class="text-right"><span style="<?php if (!empty($donor->anamneses) && $donor->anamneses != '1' && $pageRegister === false) { echo 'text-decoration: line-through;'; } ?>">Ya</span> / <span style="<?php if (!empty($donor->anamneses) && $donor->anamneses != '0' && $pageRegister === false) { echo 'text-decoration: line-through;'; } ?>">Tidak</span></td>
        </tr>
        <?php } ?>
        <tr>
            <td>Tekanan Darah</td>
            <td class="text-right"><?php echo ( !empty($donor->sistole) && !empty($donor->diastole) && $pageRegister === false) ? $donor->sistole . " / " . $donor->diastole . " mmHg" : '_ _ _ _ / _ _ _ _ mmHg'; ?></td> 
        </tr>
        <tr>
            <td>Status</td>
            <td class="text-right">Diterima / Ditolak**</td>
        </tr>
         <?php if ($version == 'standard'){?>
         <tr>
            <td>Alasan**</td>
            <td class="text-right"><?php echo  '_ _ _ _ _ _ _ _ _ _ _ _ _'; ?></td>
        </tr>
        <tr>
            <td>Dokter Periksa</td>
            <td class="text-right"><?php echo ( !empty($donor->nama_dokter_periksa_darah)&& $pageRegister === false) ? $donor->nama_dokter_periksa_darah : '_ _ _ _ _ _ _ _ _ _ _ _ _'; ?></td>
        </tr>
        <?php } ?>
      
       
        <tr><td span="2"><b>PENGAMBILAN DARAH</b></td></tr>
        
        <tr>
            <td>Barcode Aftap</td>
            <td class="text-right"></td>
        </tr>
         <?php if ($version == 'standard'){?>
        <tr style="height: 20mm;">
            <td colspan="2" style="height: 5mm;"></td>
        </tr>
        <?php } ?>
        <?php if ($version == 'simplified'){?>
         <tr style="height: 20mm;">
            <td colspan="2" style="height: 15mm;"></td>
        </tr>
         <?php } ?>
        <tr>
            <td>Petugas Aftap</td>
            <td class="text-right"><?php echo ( !empty($donor->nama_petugas_nama)&& $pageRegister === false) ? $donor->nama_petugas_nama : '_ _ _ _ _ _ _ _ _ _ _ _ _'; ?></td>
        </tr>
    </tbody>
</table>

<?php
$content = ob_get_contents();
ob_end_clean(); // Clear output buffer
$pdf->writeHTMLCell(0, 0, '', '', $content, 0, 1, 0, true, '', true);
$pdf->Output('BUKTI_REGISTRASI_DONOR_DARAH.pdf', 'I');
?>