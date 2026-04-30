<?php

$pdf = new watermark_pdf(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set pdf protection
$pdf->SetProtection(array('modify', 'copy', 'annot-forms', 'fill-forms', 'extract', 'assemble'), '', null, 0, null);

// set document information
//$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor(APP_NAME); 
$pdf->SetTitle('LAPORAN SISA CUTI');
$pdf->SetSubject('LAPORAN');
$pdf->SetKeywords('laporan, pdf');

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// add a page
$pdf->AddPage('P', $ukuranKertas);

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
    .table td.nip {
        width: 110px;
    }
    .table td.nama {
        width: 300px;
        text-align: left;
    }
    .table td.total {
        width: 35px;
    }
    .table td.hadir {
        width: 32px;
    }
    .table td.ketidakhadiran {
        width: 25px;
    }
</style>
<table class="table custom-head">
    <thead>
        <tr>
            <th colspan="15" align="center"><b>LAPORAN INFO SISA CUTI PEGAWAI</b></th>
        </tr>
        <tr>
            <th colspan="7" align="right">Satker</th>
            <th colspan="8" align="left">: <?php echo $namaUnit; ?></th>
        </tr>
        <tr>
            <th colspan="7" align="right">Tahun</th>
            <th colspan="8" align="left">: <?php echo $tahun; ?></th>
        </tr>
        <tr>
            <th colspan="7" align="right">Bulan</th>
            <th colspan="8" align="left">: <?php echo !empty($bulan)?$bulan: '--Tidak dipilih--'; ?></th>
        </tr>
        <tr>
            <th colspan="15">&nbsp;</th>
        </tr>
    </thead>
</table>
<table class="table custom-head">
    <thead>
        <tr>
            <td align="center" style="width: 25px;">No</td>
            <td align="center" class="nip">NIP</td>
            <td align="center" class="nama">Nama Pegawai</td>
            <td align="center">Total Cuti Diambil (Hari)</td>
            <td align="center">Sisa Hak Cuti Tahunan (Hari)</td>
        </tr>        
    </thead>
    <tbody>
        <?php
        $str = "";
        $i = 1;
        foreach ($dataLaporan as $row) {
            $str .= '<tr>';
            $str .= '<td style="width: 25px;">' . $i++ . '</td>';
            $str .= '<td class="nip">' . $row->nip . '</td>';
            $str .= '<td class="nama">' . $row->namaPegawai . '</td>';
            $str .= '<td>' . $row->totalCutiDiambil . '</td>';
            $str .= '<td>' . $row->sisaHakCuti . '</td>';
            $str .= '</tr>';
        }

        echo $str;
        ?>
    </tbody>
</table>
<br/>
<br>
<br>
<?php

$content = ob_get_clean();
//echo $content;die;
$pdf->writeHTML($content, true, false, false, false, '');

$currentTime = date("d-m-Y_H-i-s");
//Close and output PDF document
$pdf->Output('laporan_info_sisa_cuti_' . $currentTime, 'I');