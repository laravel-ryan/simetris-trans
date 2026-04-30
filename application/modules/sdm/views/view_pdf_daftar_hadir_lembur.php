<?php
$pdf = new watermark_pdf(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set pdf protection
$pdf->SetProtection(array('modify', 'copy', 'annot-forms', 'fill-forms', 'extract', 'assemble'), '', null, 0, null);

// set document information
//$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor(APP_NAME); 
$pdf->SetTitle('LAPORAN DAFTAR HADIR LEMBUR');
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
$pdf->AddPage();

//$pdf->Write(0, 'Example of HTML tables', '', 0, 'L', true, 0, false, false, 0);

$pdf->SetFont('helvetica', '', 9);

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
        width: 120px;
    }
    .table td.nama {
        width: 220px;
        text-align: left;
    }
    .table td.tanggal {
        width: 70px;
        text-align: left;
    }
    .table td.hadir {
        width: 45px;
    }
    .table td.tandaTangan {
        width: 110px;
    }
    .table td.lebih-kerja {
        width: 85px;
    }
</style>
<table class="table custom-head" align="center">
    <thead>
        <tr>
            <th colspan="15" align="center"><b>LAPORAN KELEBIHAN JAM KERJA HARIAN PEGAWAI</b></th>
        </tr>
        <tr>
            <th colspan="7" align="right">Satker</th>
            <th colspan="8" align="left">: <?php echo $namaUnit; ?></th>
        </tr>
        <tr>
            <th colspan="7" align="right">Hari</th>
            <th colspan="8" align="left">: <?php echo $dataLaporan[0]->HARITEXT; ?></th>
        </tr>
        <tr>
            <th colspan="7" align="right">Tanggal</th>
            <th colspan="8" align="left">: <?php echo $tanggal; ?></th>
        </tr>
        <tr>
            <th colspan="15">&nbsp;</th>
        </tr>
        <tr>
            <td align="center" rowspan="2" style="width: 30px;">No</td>
            <td align="center" rowspan="2" class="nip">NIP</td>
            <td align="center" rowspan="2" class="nama">Nama Pegawai</td>
            <td align="center" rowspan="2" class="tanggal">Tanggal</td>
            <td align="center" colspan="2" style="width: 90px;">Jam Lebih Kerja</td>
            <td align="center" rowspan="2" class="lebih-kerja">Jumlah Lebih Kerja</td>
            <td align="center" rowspan="2" class="tandaTangan">Tanda Tangan</td>
        </tr>
        <tr>
            <td align="center" class="hadir">Mulai</td>
            <td align="center" class="hadir">Selesai</td>
        </tr>
    </thead>
    <tbody>
        <?php
        $str = "";
        $i = 1;
        foreach ($dataLaporan as $row) {
            $align = 'left';
            if ($i % 2 == 0) {
                $align = 'center';
            }

            $str .= '<tr>';
            $str .= '<td style="width: 30px;">' . $i . '</td>';
            $str .= '<td class="nip">' . $row->MPG_NIP . '</td>';
            $str .= '<td class="nama">' . $row->MPG_GELAR_DEPAN . $row->MPG_NAMA . $row->MPG_GELAR_BELAKANG . '</td>';
            $str .= '<td class="tanggal">' . $row->TANGGAL . '</td>';
            $str .= '<td class="hadir">' . $row->DTPK_JAM_MULAI_LEMBUR . '</td>';
            $str .= '<td class="hadir">' . $row->DTPK_JAM_AKHIR_LEMBUR . '</td>';
            $str .= '<td class="lebih-kerja">' . $row->JML_LEBIH_KERJA . '</td>';
            $str .= '<td class="tandaTangan" align="' . $align . '">' . $i . '</td>';
            $str .= '</tr>';
            $i++;
        }

        echo $str;
        ?>
    </tbody>
</table>
<br>
<br>
<br>
<br>
<table class="table">
    <tr>
        <td style="width: 40%;">Mengetahui</td>
        <td style="width: 20%;"></td>
        <td style="width: 40%;">Menyetujui</td>
    </tr>
    <tr>
        <td><?php echo $jabatanUnitParent; ?></td>
        <td></td>
        <td>Administrasi Pelaksana/PJ SDM</td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td><?php echo $namaUnitParent; ?></td>
    </tr>
    <tr>
        <td style="height: 50px;"></td>
        <td><!--<div style="border: 1px solid #000;"><?php //echo $dataLaporan[0]->TPK_IS_VERIF;     ?></div>--></td>
        <td style="height: 50px;"></td>
    </tr>
    <tr>
        <td>
            <u><?php echo $namaKaUnit; ?></u>
        </td>
        <td></td>
        <td>
            <u><?php echo $namaPelaksanaPresensi; ?></u>
        </td>
    </tr>
    <tr>
        <td><?php echo $nipKaUnit; ?></td>
        <td></td>
        <td><?php echo $nipPelaksanaPresensi; ?></td>
    </tr>
</table>
<?php
$content = ob_get_clean();
$pdf->writeHTML($content, true, false, false, false, '');

$currentTime = date("d-m-Y_H-i-s");
//Close and output PDF document
$pdf->Output('laporan_ringkas_kehadiran_' . $currentTime, 'I');
