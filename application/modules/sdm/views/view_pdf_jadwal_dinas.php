<?php
$pdf = new watermark_pdf(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set pdf protection
$pdf->SetProtection(array('modify', 'copy', 'annot-forms', 'fill-forms', 'extract', 'assemble'), '', null, 0, null);

// set document information
//$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor(APP_NAME); 
$pdf->SetTitle('LAPORAN JADWAL DINAS HARIAN');
$pdf->SetSubject('LAPORAN');
$pdf->SetKeywords(' laporan, pdf');

// set default header data
$dataRs = dataRs();
$pdf->SetHeaderData('', 0, "", $dataRs['namaRs'] . " \n" . $dataRs['alamat'] . " \n" . $dataRs['kontak']);

// set header and footer fonts
$pdf->setHeaderFont(Array('helvetica', 'I', 8));
$pdf->setFooterFont(Array('helvetica', 'I', 8));

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins
//$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetMargins(3, 20, 3);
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
$pdf->AddPage('L', 'A4');

//$pdf->Write(0, 'Example of HTML tables', '', 0, 'L', true, 0, false, false, 0);

$pdf->SetFont('helvetica', '', 8);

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
    .table td.nama {
        width: 180px;
        text-align: left;
    }
    .table td.statusWaktu {
        width: 26px;
    }
</style>
<table class="table custom-head">
    <thead>
        <tr>
            <th colspan="15" align="center"><b>LAPORAN JADWAL DINAS HARIAN PEGAWAI</b></th>
        </tr>
        <tr>
            <th colspan="7" align="right">Satker</th>
            <th colspan="8" align="left">: <?php echo $namaUnit; ?></th>
        </tr>
        <tr>
            <th colspan="7" align="right">Periode</th>
            <th colspan="8" align="left">: <?php echo $bulan . ' ' . $tahun; ?></th>
        </tr>
        <tr>
            <th colspan="15">&nbsp;</th>
        </tr>
        <tr>
            <td align="center" rowspan="2" style="width: 25px;">No</td>
            <td align="center" rowspan="2" class="nama">Nama Pegawai</td>
            <td align="center" colspan="<?php echo $dataColumnCount; ?>" style="width: <?php echo 26 * $dataColumnCount; ?>;">Tanggal</td>
        </tr>
        <tr>
            <?php
            for ($i = 1; $i <= $dataColumnCount; $i++) {
                echo '<td align="center" class="statusWaktu">' . $i . '</td>';
            }
            ?>
        </tr>
    </thead>
    <tbody>
        <?php
        $str = "";
        $no = 1;
        foreach ($dataLaporan as $row) {
            $str .= '<tr>';
            $str .= '<td style="width: 25px;">' . $no++ . '</td>';
            $str .= '<td class="nama">' . $row['namaPegawai'] . '</td>';
            for ($j = 0; $j < $dataColumnCount; $j++) {
                $str .= '<td class="statusWaktu">' . $row['singkatanWaktu'][$j] . '</td>';
            }
            $str .= '</tr>';
        }

        echo $str;
        ?>
    </tbody>
</table>
<br>
<br>
<br>
<table class="table">
    <tr>
        <td>Mengetahui</td>
        <td>Menyetujui</td>
    </tr>
    <tr>
        <td><?php echo $jabatanUnit; ?></td>
        <td>Administrasi Pelaksana/PJ SDM</td>
    </tr>
    <tr>
        <td></td>
        <td><?php echo $namaUnit; ?></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td><u><?php echo $namaKaUnit; ?></u></td>
        <td><u><?php echo $namaPelaksanaPresensi; ?></u></td>
    </tr>
    <tr>
        <td><?php echo $nipKaUnit; ?></td>
        <td><?php echo $nipPelaksanaPresensi; ?></td>
    </tr>
</table>
<?php
$content = ob_get_clean();
$pdf->writeHTML($content, true, false, false, false, '');

$currentTime = date("d-m-Y_H-i-s");
//Close and output PDF document
$pdf->Output('laporan_jadwal_dinas_' . $currentTime, 'I');
