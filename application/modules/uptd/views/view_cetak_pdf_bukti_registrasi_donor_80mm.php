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

$this->load->model("pelayanan_penunjang/reg_penunjang_model");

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
                <span class="text-bold">No. Kartu Donor</span><br><?php echo (!empty($donor->noKartu)) ? $donor->noKartu : ''; ?>
            </td>
        </tr>
        <tr>
           
            <td colspan="2" class="text-center">
                <?php 
        if (!empty($donor->noKartu)) {
            $pdf->write1DBarcode($donor->noKartu, 'C128', 22, 20, 35, 7, 0.4, array('position' => 'C', 'padding' => 0, 'align' => 'C'), 'N');
        } 
        ?>
            </td>
        </tr>
        
        <tr>
            <td>Agenda</td>
            <td class="text-right"><?php echo ($is_online && !empty($online->namaAgendanUPTD)) ?wordwrap($online->namaAgendanUPTD, 35, "<br />\n", false) : '_ _ _ _ _ _ _ _ _ _ _ _ _'; ?></td>
        </tr>
        <tr>
            <td>Lokasi</td>
            <td class="text-right"><?php echo ($is_online && !empty($online->lokasiAgendaUPTD)) ? wordwrap($online->lokasiAgendaUPTD, 35, "<br />\n", false) : '_ _ _ _ _ _ _ _ _ _ _ _ _'; ?></td>
        </tr>
        <tr>
            <td>Tgl. Daftar</td>
            <td class="text-right"><?php echo ($process && !$is_online)? $donor->tglRegKunjungan : $online->tglRegistrasiOnline; ?>
            </td>
        </tr>
        <tr>
            <td>Tgl. Rencana</td>
            <td class="text-right"><?php echo ($process && !$is_online)? $donor->tglRegKunjungan : $online->tglRencana; ?>
            </td>
        </tr>
        <tr>
            <td>No. Antrian</td>
            <td class="text-right"><?php echo ($is_online && !empty($online->noAntrian)) ? $online->noAntrian : '_ _ _ _ _ _ _ _ _ _ _ _ _'; ?></td>
        </tr>
        <tr><td span="2"><b>DATA DIRI PENDONOR</b></td></tr>
        <tr>
            <td>NIK/PASPOR</td>
            <td class="text-right"><?php $id = ($process && !$is_online) ? $donor->noIdentitas : $online->noIdentitas; echo (strlen($id) >= 5) ? substr($id, 0, -5) . '*****' : $id; ?></td>
        </tr>
        <tr>
            <td>Nama</td>
            <td  class="text-right"><span class="text-bold"><?php if ($process && !$is_online) { echo wordwrap(rtrim($donor->namaDonor), 20, "<br />\n", false); } else { echo wordwrap(rtrim($online->namaDonor), 35, "<br />\n", false); } ?></span></td>
        </tr>
        <tr>
            <td>Tgl. Lahir</td>
            <td class="text-right"><?php if ($process && !$is_online) { echo $donor->sortTglLahir; } else { echo $online->sortTglLahir; } ?></td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td class="text-right"><span style="<?php if (!empty($donor->jenisKelamin) && $donor->jenisKelamin != 'L') { echo 'text-decoration: line-through;'; } ?>"> L </span> / <span style="<?php if (!empty($donor->jenisKelamin) && $donor->jenisKelamin != 'P') { echo 'text-decoration: line-through;'; } ?>"> P </span></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td class="text-right"><?php if ($process && !$is_online) { echo wordwrap($donor->kotaNama, 20, "<br />\n", false); } else { echo wordwrap($online->kotaNama, 35, "<br />\n", false); } ?></td>
        </tr>
        <tr>
            <td>Jenis Donor</td>
            <td class="text-right"><span style="<?php if (!empty($donor->jenisDonor) && $donor->jenisDonor != '1' && $pageRegister === false) { echo 'text-decoration: line-through;'; } ?>"> Sukarela </span> / <span style="<?php if (!empty($donor->jenisDonor) && $donor->jenisDonor != '2' && $pageRegister === false) { echo 'text-decoration: line-through;'; } ?>"> Pengganti* </span></td>
        </tr>
        <tr>
            <td>Nama Pasien*</td>
            <td class="text-right"><?php  echo (!empty($donor->namaPasien)&& $pageRegister === false) ? $donor->namaPasien : '_ _ _ _ _ _ _ _ _ _ _ _ _'; ?></td>
        </tr>
        <tr>
            <td>No. RM</td>
            <td class="text-right"><?php echo (!empty($donor->noRmPasien)&& $pageRegister === false) ? $donor->noRmPasien : '_ _ _ _ _ _ _ _ _ _ _ _ _'; ?></td>
        </tr>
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
        <tr><td span="2"><b>PEMERIKSAAN AWAL</b></td></tr>
        <tr>
            <td>BB / TB</td>
            <td class="text-right"><?php echo (!$is_online) ? 
    (!empty($donor->beratBadan) && !empty($donor->tinggiBadan) && $pageRegister === false ? $donor->beratBadan . " kg / " . $donor->tinggiBadan . " cm" : '_ _ _ _ kg/ _ _ _ _ cm') : 
    (!empty($online->beratBadan) && !empty($online->tinggiBadan) ? $online->beratBadan . " kg / " . $online->tinggiBadan . " cm" : '_ _ _ _ kg/ _ _ _ _ cm'); ?></td>
        </tr>
        <tr>
            <td>Goldar</td>
            <td class="text-right">
                <?php if(!empty($donor->golonganDarahNama) && $donor->golonganDarahNama != 'TIDAK TAHU' && $pageRegister === false){?>
                    <span style="<?php if (!empty($donor->golonganDarahNama) && $donor->golonganDarahNama != 'A') {
                        echo 'text-decoration: line-through;';
                    } ?>">
                    A </span><span
                    style="<?php if (!empty($donor->golonganDarahNama) && $donor->golonganDarahNama != 'B') {
                        echo 'text-decoration: line-through;';
                    } ?>">
                    B </span><span
                    style="<?php if (!empty($donor->golonganDarahNama) && $donor->golonganDarahNama != 'O') {
                        echo 'text-decoration: line-through;';
                    } ?>">
                    O </span><span
                    style="<?php if (!empty($donor->golonganDarahNama) && $donor->golonganDarahNama != 'AB') {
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
        <tr>
            <td>Status</td>
            <td class="text-right"><span
                    style="<?php if (!empty($donor->statusDiterimaTeks) && $donor->statusDiterimaTeks != 'Diterima' && $donor->statusDiterimaTeks != 'Belum Diproses' && $pageRegister === false) {
                        echo 'text-decoration: line-through;';
                    } ?>">
                    Lolos </span> / <span
                    style="<?php if (!empty($donor->statusDiterimaTeks) && $donor->statusDiterimaTeks != 'Ditolak' && $donor->statusDiterimaTeks != 'Belum Diproses' && $pageRegister === false) {
                        echo 'text-decoration: line-through;';
                    } ?>">
                    Tidak </span></td>
        </tr>
        <tr>
            <td>Petugas</td>
            <td class="text-right"><?php echo ( !empty($donor->namaPetugasHB) && $pageRegister === false) ? $donor->namaPetugasHB : '_ _ _ _ _ _ _ _ _ _ _ _ _'; ?></td>
        </tr>
        <tr><td span="2"><b>PEMERIKSAAN DOKTER</b></td></tr>
        <tr>
            <td>Anamnesis</td>
            <td class="text-right"><span style="<?php if (!empty($donor->Anamneses) && $donor->Anamneses != '1' && $pageRegister === false) { echo 'text-decoration: line-through;'; } ?>">Ya</span> / <span style="<?php if (!empty($donor->Anamneses) && $donor->Anamneses != '0' && $pageRegister === false) { echo 'text-decoration: line-through;'; } ?>">Tidak</span></td>
        </tr>
        <tr>
            <td>Tekanan Darah</td>
            <td class="text-right"><?php echo ( !empty($donor->sistole) && !empty($donor->diastole) && $pageRegister === false) ? $donor->sistole . " / " . $donor->diastole . " mmHg" : '_ _ _ _ / _ _ _ _ mmHg'; ?></td> 
        </tr>
        <tr>
            <td>Status</td>
            <td class="text-right">Diterima / Ditolak**</td>
        </tr>
         <tr>
            <td>Alasan**</td>
            <td class="text-right"><?php echo  '_ _ _ _ _ _ _ _ _ _ _ _ _'; ?></td>
        </tr>
        <tr>
            <td>Dokter Periksa</td>
            <td class="text-right"><?php echo ( !empty($donor->namaDokterPeriksaDarah)&& $pageRegister === false) ? $donor->namaDokterPeriksaDarah : '_ _ _ _ _ _ _ _ _ _ _ _ _'; ?></td>
        </tr>
      
       
        <tr><td span="2"><b>PENGAMBILAN DARAH</b></td></tr>
        <tr>
            <td>Petugas Aftap</td>
            <td class="text-right"><?php echo ( !empty($donor->namaPetugasNama)&& $pageRegister === false) ? $donor->namaPetugasNama : '_ _ _ _ _ _ _ _ _ _ _ _ _'; ?></td>
        </tr>
        <tr>
            <td>Barcode Aftap</td>
            <td class="text-right"></td>
        </tr>
    </tbody>
</table>

<?php
$content = ob_get_contents();
ob_end_clean(); // Clear output buffer
$pdf->writeHTMLCell(0, 0, '', '', $content, 0, 1, 0, true, '', true);
$pdf->Output('BUKTI_REGISTRASI_DONOR_DARAH.pdf', 'I');
?>