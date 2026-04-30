<?php

$pdf = new watermark_pdf(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set pdf protection
$pdf->SetProtection(array('modify', 'copy', 'annot-forms', 'fill-forms', 'extract', 'assemble'), '', null, 0, null);

// set document information
//$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor(APP_NAME); 
$pdf->SetTitle($judulLaporan);
$pdf->SetSubject('LAPORAN');
$pdf->SetKeywords('laporan, pdf, finger');

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// add a page
$pdf->AddPage('P', $ukuranKertas);

$pdf->SetFont('helvetica', '', 8);

ob_start();

?>
<style>
    .tableTh {
        text-align: center !important;
        vertical-align: middle;
        font-weight: bold;
    }
    .alignNum {
        text-align: right !important;
    }
    .alignNo {
        text-align: center !important;
    }
    .tdNo {
        width: 30px !important;
    }
    .tdNip {
        width: 110px !important; 
    }
    .tdNama {
        width: 230px !important;
    }
    .tdStat {
        width: 100px !important; 
    }
    .tdHadir {
        width: 80px !important;
    }
    .tdDet {
        width: 40px !important;
    }
    .tdLok {
        width: 150px !important; 
    }
</style>

<table width="100%">
    <tr>
        <td colspan="3" align="center"><b><?php echo $judulLaporan;?></b></td>
    </tr>
    <tr>
        <td width="40%">&nbsp;</td>
        <td width="7%">KSM</td>
        <td width="53%">: <?php echo $namaKsm; ?></td>
    </tr>
    <tr>
        <td>&nbsp;</td>
        <td>Periode</td>
        <td>: <?php echo $bulan . ' ' . $tahun; ?></td>
    </tr>
    <tr>
        <td colspan="2">&nbsp;</td>
    </tr>
     <?php if ($lapDetail === '0') { ?>
    <tr>
        <td colspan="2">
            <table class="table" width="100%" border="1">
                <thead>
                    <tr>
                        <th class="tableTh tdNo" rowspan="2"></th>
                        <th class="tableTh tdNip" rowspan="2">NIP</th>
                        <th class="tableTh tdNama" rowspan="2">Nama Pegawai</th>
                        <th class="tableTh tdStat" rowspan="2">Status Pegawai</th>
                        <th class="tableTh tdDet" rowspan="2">Total Dinas</th>
                        <th class="tableTh tdHadir" colspan="2">Hadir di Hari</th>
                    </tr>
                    <tr>
                        <th class="tableTh tdDet">Kerja</th>
                        <th class="tableTh tdDet">Libur</th>
                    </tr>
                </thead>
                <tbody>   
                <?php
                    $str = "";
                    foreach ($arrData as $row) {
                        $str = '<tr>';
                        $str .= '<td class="alignNo">' . $row['NO'] . '</td>';
                        $str .= '<td>' . $row['NIP'] . '</td>';
                        $str .= '<td>' . $row['NAMA_PEG'] . '</td>';
                        $str .= '<td class="alignNo">' . $row['STATUS_PEG'] . '</td>';
                        $str .= '<td class="alignNum">' . $row['TOT_DINAS'] . '</td>';
                        $str .= '<td class="alignNum">' . $row['TOT_KERJA'] . '</td>';
                        $str .= '<td class="alignNum">' . $row['TOT_LIBUR'] . '</td>';
                        $str .= '</tr>';
                        echo $str;
                    }
                ?>
                </tbody>
            </table>
        </td>
    </tr>
     <?php } else { ?>
    <tr>
        <td colspan="2">
            <table class="table" width="100%" border="1">
                <thead>
                    <tr>
                        <th class="tableTh tdNo"></th>
                        <th class="tableTh tdNip">NIP</th>
                        <th class="tableTh tdNama">Nama Pegawai</th>
                        <th class="tableTh tdNip">Hari, Tanggal</th>
                        <th class="tableTh tdHadir">Jam Presensi</th>
                        <th class="tableTh tdLok">Lokasi</th>
                    </tr>
                </thead>
                <tbody>   
                <?php
                    $str = "";
                    foreach ($arrData as $row) {
                        $str = '<tr>';
                        $str .= '<td class="alignNo">' . $row['NO'] . '</td>';
                        $str .= '<td class="alignNo">' . $row['NIP'] . '</td>';
                        $str .= '<td>' . $row['NAMA_PEG'] . '</td>';
                        $str .= '<td class="alignNum">' . $row['TGL'] . '</td>';
                        $str .= '<td class="alignNum">' . $row['JAM'] . '</td>';
                        $str .= '<td>' . $row['LOKASI'] . '</td>';
                        $str .= '</tr>';
                        echo $str;
                    }
                ?>
                </tbody>
            </table>
        </td>
    </tr>
    <?php } ?>
</table>
<br>

<?php
$content = ob_get_clean();
//echo $content;die;
$pdf->writeHTML($content, true, false, false, false, '');

$currentTime = date("d-m-Y_H-i-s");
//Close and output PDF document
$pdf->Output(str_replace(' ', '_', $judulLaporan) . '_' . $currentTime, 'I');