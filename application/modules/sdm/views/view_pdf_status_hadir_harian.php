<?php
$pdf = new watermark_pdf(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set pdf protection
$pdf->SetProtection(array('modify', 'copy', 'annot-forms', 'fill-forms', 'extract', 'assemble'), '', null, 0, null);

// set document information
//$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor(APP_NAME); 
$pdf->SetTitle('LAPORAN DAFTAR HADIR PEGAWAI');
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
$pdf->SetFont('helvetica', '', 8);

ob_start();
?>
<style>
    table {
        width: 100%;
    }
    table.custom-head td{
        border: 1px solid #333333;
    }
    .table thead td {
        text-align: center;
        vertical-align: middle;
    }
    td {
        text-align: center;
        vertical-align: middle;
    }
    td.check {
        width: 30px;
    }
    td.nip {
        width: 115px;
    }
    td.nama {
        width: 180px;
        text-align: left;
    }
    td.statusKerja {
        width: 120px;
        text-align: left;
    }
    ul {
        display: inline;
        list-style: none;
    }
</style>
<table class="table custom-head">
    <thead>
        <tr>
            <th colspan="18" align="center"><b>LAPORAN STATUS HADIR HARIAN PEGAWAI</b></th>
        </tr>
        <tr>
            <th colspan="6" align="left"></th>
            <th colspan="3" align="left">Satker</th>
            <th colspan="9" align="left">: <?php echo $namaUnit; ?></th>
        </tr>
        <tr>
            <th colspan="6" align="left"></th>
            <th colspan="3" align="left">Hari</th>
            <th colspan="9" align="left">: <?php echo getDayIndonesian($tanggal); ?></th>
        </tr>
        <tr>
            <th colspan="6" align="left"></th>
            <th colspan="3" align="left">Tanggal</th>
            <th colspan="9" align="left">: <?php echo $tanggal; ?></th>
        </tr>
        <tr>
            <th colspan="18">&nbsp;</th>
        </tr>
        <tr>
            <td align="center" rowspan="2" style="width: 25px;">No.</td>
            <td align="center" rowspan="2" class="nip">NIP</td>
            <td align="center" rowspan="2" class="nama">Nama Pegawai</td>
            <td align="center" colspan="2">Jam Hadir</td>
            <td align="center" colspan="2">Jam Lebih Kerja</td>
            <td align="center" rowspan="2">Lebih Kerja</td>
            <td align="center" rowspan="2">Terlambat</td>
            <td align="center" rowspan="2">P. Cepat</td>
            <td align="center" rowspan="2" class="statusKerja">Status Kerja</td>
        </tr>
        <tr>
            <td align="center" >Masuk</td>
            <td align="center" >Pulang</td>
            <td align="center" >Mulai</td>
            <td align="center" >Selesai</td>
        </tr>
    </thead>
    <tbody>
        <?php
        $str = "";
        $i = 1;
        foreach ($dataLaporan as $row) {
            $str .= '<tr>';
            $str .= '<td style="width: 25px;">' . $i++ . '</td>';
            $str .= '<td class="nip">' . $row->MPG_NIP . '</td>';
            $str .= '<td class="nama">' . $row->MPG_GELAR_DEPAN . $row->MPG_NAMA . $row->MPG_GELAR_BELAKANG . '</td>';
            $str .= '<td>' . $row->DTPK_JAM_MASUK . '</td>';
            $str .= '<td>' . $row->DTPK_JAM_KELUAR . '</td>';
            $str .= '<td>' . $row->DTPK_JAM_MULAI_LEMBUR . '</td>';
            $str .= '<td>' . $row->DTPK_JAM_AKHIR_LEMBUR . '</td>';
            $str .= '<td>' . $row->JML_LEBIH_KERJA . '</td>';
            $str .= '<td>' . $row->JML_TERLAMBAT . '</td>';
            $str .= '<td>' . $row->JML_PULANG_CEPAT . '</td>';
            $str .= '<td class="statusKerja">' . $row->ALASAN . '</td>';
            $str .= '</tr>';
        }

        echo $str;
        ?>
    </tbody>
</table>
<br>
<br>
<br>
<br>
<table style="width: 100%;">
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
        <td><!--<div style="border: 1px solid #000;"><?php //echo $dataLaporan[0]->TPK_IS_VERIF;  ?></div>--></td>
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
$pdf->Output('laporan_status_hadir_' . $namaUnit . '_' . $currentTime, 'I');
