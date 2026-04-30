<?php
$pdf = new Pdf_no_header(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set pdf protection
$pdf->SetProtection(array('modify', 'copy', 'annot-forms', 'fill-forms', 'extract', 'assemble'), '', null, 0, null);

// set document information
//$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor(APP_NAME); 
$pdf->SetTitle('PERMINTAAN CUTI');
$pdf->SetSubject('CETAKAN');
$pdf->SetKeywords(' laporan, pdf');

// set default header data
$pdf->SetHeaderData('', 0, "", "");

// set header and footer fonts
$pdf->setHeaderFont(Array('helvetica', 'I', 8));
$pdf->setFooterFont(Array('helvetica', 'I', 8));

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins
//$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetMargins(3, 5, 3);
$pdf->SetHeaderMargin(0.5);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// set some language-dependent strings (optional)
if (@file_exists(dirname(__FILE__) . '/lang/eng.php')) {
    require_once(dirname(__FILE__) . '/lang/eng.php');
    $pdf->setLanguageArray($l);
}

// add a page
$pdf->AddPage();

//$pdf->Write(0, 'Example of HTML tables', '', 0, 'L', true, 0, false, false, 0);

$pdf->SetFont('helvetica', '', 11);

$dataRs = dataRs();

ob_start();
?>
<style>
    .table {
        width: 100%;
    }
    table.custom-head td{
        border: 1px solid #333333;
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
    .table td.nip {
        width: 120px;
    }
    .table td.nama {
        width: 280px;
        text-align: left;
    }
    .table td.hadir {
        width: 45px;
    }
    .table td.tandaTangan {
        width: 110px;
    }
    .table td.lebih-kerja {
        width: 90px;
    }
</style>

<table class="table custom-head" align="center">
    <thead>
        <tr>
            <th colspan="15" align="left"><b><?php echo strtoupper($data['NAMA_CUTI']); ?></b></th>
        </tr>
        <tr>
            <th colspan="15" align="left"><b></b></th>
        </tr>
        <tr>
            <th colspan="15" align="center"><b>LEMBARAN II SURAT EDARAN KEPALA BADAN</b></th>
        </tr>
        <tr>
            <th colspan="15" align="center"><b>ADMINISTRASI KEPEGAWAIAN NEGARA</b></th>
        </tr>
        <tr>
            <th colspan="15" align="center"><b>NOMOR : 01/SE/1977</b></th>
        </tr>
        <tr>
            <th colspan="15" align="center"><b>TANGGAL : 25 FEBRUARI 1977</b></th>
        </tr>
        <tr>
            <th colspan="15" rowsalign="center"></th>
        </tr>
        <tr>
            <th colspan="15" rowsalign="center"></th>
        </tr>
        <tr>
            <th colspan="8" align="right"></th>
            <th colspan="7" align="left"><?php echo $dataRs['kota'] . ', ' . $data['TANGGAL_PENGAJUAN'] ?></th>
        </tr>
        <tr>
            <th colspan="8" align="right"></th>
            <th colspan="7" align="left"></th>
        </tr>
        <tr>
            <th colspan="8" align="right"></th>
            <th colspan="7" align="left">Kepada, </th>
        </tr>
        <tr>
            <th colspan="8" align="right">Yth :</th>
            <th colspan="7" align="left">Direktur Utama</th>
        </tr>
        <tr>
            <th colspan="8" align="right"></th>
            <th colspan="7" align="left">Melalui : Direktur SDM dan Pendidikan</th>
        </tr>
        <tr>
            <th colspan="8" align="right"></th>
            <th colspan="7" align="left"><?php echo $dataRs['namaRs'] ?></th>
        </tr>
        <tr>
            <th colspan="8" align="right"></th>
            <th colspan="7" align="left"><?php echo $dataRs['kota']; ?></th>
        </tr>
        <tr>
            <th colspan="15">&nbsp;</th>
        </tr>
    </thead>
    <tbody>
    </tbody>
</table>
<br>
<?php
$tanggalMulai = $data['TANGGAL_MULAI'];
$tahunCuti = $data['TAHUN_CUTI'];
$jumlahAmbilCuti = $data['JUMLAH_AMBIL_CUTI'];
$concatTglAwalAkhir = $data['CONCAT_TGL_AWAL_AKHIR'];
$hakCutiDiambil = $ext['hakCutiDiambil'];
?>
<table style="width: 100%;">
    <tr>
        <td colspan="2"></td>
    </tr>
    <tr>
        <td colspan="2">Yang bertandatangan di bawah ini,</td>
    </tr>
    <tr>
        <td style="width: 140px;">Nama</td>
        <td>: <?php echo $data['NAMA_PEGAWAI']; ?></td>
    </tr>
    <tr>
        <td>NIP</td>
        <td>: <?php echo $data['NIP']; ?></td>
    </tr>
    <tr>
        <td>Pangkat/Gol./Jabatan</td>
        <td>: <?php echo $data['NAMA_JABATAN']; ?></td>
    </tr>
    <tr>
        <td>Inst./Bag./Bid./Sub</td>
        <td>: <?php echo $data['NAMA_UNIT']; ?></td>
    </tr>
    <tr>
        <td>Satuan Organisasi</td>
        <td>: <?php echo $dataRs['namaRs']; ?></td>
    </tr>
    <tr>
        <td colspan="2"></td>
    </tr>
    <tr>
        <td colspan="2" style="width: 100%">Dengan ini mengajukan permohonan cuti untuk tahun <?php echo $tahunCuti; ?> selama <?php echo $jumlahAmbilCuti; ?> hari, tanggal <?php echo $concatTglAwalAkhir; ?> dengan alasan <?php echo $data['KETERANGAN']; ?>.</td>
    </tr>
    <tr>
        <td colspan="2">Selama menjalankan cuti, alamat saya di <?php echo $data['ALAMAT_CUTI']; ?>.</td>
    </tr>
    <tr>
        <td colspan="2"></td>
    </tr>
    <tr>
        <td colspan="2">Demikian surat permohonan ini saya buat untuk dapat dipertimbangkan sebagaimana mestinya.</td>
    </tr>
    <tr>
        <td colspan="2"></td>
    </tr>
</table>
<br>
<br>
<br>
<?php
$leftColText = '
<table class="table">
        <tr>
                <td style="width: 100%;" class="td-align-left"><u>Catatan Pejabat Kepegawaian</u></td>
        </tr>
        <tr>
                <td class="td-align-left">Cuti Tahunan yang telah diambil </td>
        </tr>
        <tr>
                <td class="td-align-left">bersangkutan: ' . $hakCutiDiambil['JUMLAH_CUTI'] . ' hari, tahun ' . $data['TAHUN_CUTI'] . '</td>
        </tr>
        ';

if ($ext['listCuti']->num_rows() > 0) {

    $no = 1;
    foreach ($ext['listCuti']->result() as $row) {
        $leftColText .= '<tr>';
        $leftColText .= '<td class="td-align-left">';
        $leftColText .= $no++ . '. ' . $row->CONCAT_TGL_AWAL_AKHIR;
        $leftColText .= '</td>';
        $leftColText .='</tr>';
    }
}

$leftColText .= '</table>';

$rightColText = '
<table class="table" style="text-align: center;">
        <tr>
                <td style="width: 100%;">Hormat saya,</td>
        </tr>
        <tr>
                <td style="height: 50px;"></td>
        </tr>
        <tr>
                <td>' . $data['NAMA_PEGAWAI'] . '</td>
        </tr>
        <tr>
                <td>NIP. ' . $data['NIP'] . '</td>
        </tr>
        <tr>
                <td></td>
        </tr>
        <tr>
                <td>CATATAN PERTIMBANGAN ATASAN LANGSUNG</td>
        </tr>
        <tr>
                <td style="height: 50px;"></td>
        </tr>
        <tr>
                <td><b>' . $namaKaUnit . '</b></td>
        </tr>
        <tr>
                <td>NIP. ' . $nipKaUnit . '</td>
        </tr>
        <tr>
                <td></td>
        </tr>
        <tr>
                <td>KEPUTUSAN PEJABAT YANG BERWENANG MEMBERIKAN CUTI</td>
        </tr>
        <tr>
                <td>Direktur SDM & Pendidikan</td>
        </tr>
        <tr>
                <td style="height: 50px;"></td>
        </tr>
        <tr>
                <td><b>' . $namaDirSdm . '</b></td>
        </tr>
        <tr>
                <td>NIP. ' . $nipDirSdm . '</td>
        </tr>
</table>
        ';


//<?php
$content = ob_get_clean();
$pdf->writeHTML($content, true, false, false, false, '');
$pdf->MultiCell(100, 0, $leftColText, 0, 'J', 0, 0, '', '', true, 0, true);
$pdf->MultiCell(100, 0, $rightColText, 0, 'J', 0, 1, '', '', true, 0, true);
$currentTime = date("d-m-Y_H-i-s");
//Close and output PDF document
$pdf->Output('lembar_permohonan_cuti_' . $currentTime, 'I');
