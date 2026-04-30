<?php
$pdf = new watermark_pdf(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set pdf protection
$pdf->SetProtection(array('modify', 'copy', 'annot-forms', 'fill-forms', 'extract', 'assemble'), '', null, 0, null);

// set document information
//$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor(APP_NAME); 
$pdf->SetTitle('LAPORAN RINGKAS KEHADIRAN');
$pdf->SetSubject('LAPORAN');
$pdf->SetKeywords(' laporan, pdf');

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// add a page
$pdf->AddPage();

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
        width: 108px;
    }
    .table td.nama {
        width: 90px;
        text-align: left;
    }
    .table td.total-dinas {
        width: 33px;
    }
    .table td.hadir {
        width: 31px;
    }
    .table td.ketidakhadiran {
        width: 22px;
    }
    .table td.no {
            width: 25px;
    }
    .terlambatCol1 {
            width: 33px;
    }
    .terlambatCol2 {
            width: 28px;
    }
</style>
<table class="table custom-head">
    <thead>
        <tr>
            <th colspan="21" align="center"><b>LAPORAN RINGKAS KEHADIRAN KARYAWAN PER PERIODE</b></th>
        </tr>
        <tr>
            <th colspan="10" align="right">Satker</th>
            <th colspan="11" align="left">: <?php echo $namaUnit; ?></th>
        </tr>
        <tr>
            <th colspan="10" align="right">Periode</th>
            <th colspan="11" align="left">: <?php echo $bulan . ' ' . $tahun; ?></th>
        </tr>
        <tr>
            <th colspan="21">&nbsp;</th>
        </tr>
        <tr>
            <td align="center" rowspan="2" class="no">No</td>
            <td align="center" rowspan="2" class="nip">NIP</td>
            <td align="center" rowspan="2" class="nama">Nama Pegawai</td>
            <td align="center" rowspan="2" class="total-dinas">Total Dinas</td>
            <td align="center" colspan="2" style="width: 62px;">Hadir di Hari</td>
            <td align="center" colspan="6" style="width: 132px;">Ketidakhadiran</td>
            <td align="center" colspan="4" style="width: 122px;">Lambat</td>
            <td align="center" colspan="4" style="width: 122px;">P. Cepat</td>
            <td align="center" rowspan="4">Jam Efektif</td>
        </tr>
        <tr>
            <td align="center" class="hadir">Kerja</td>
            <td align="center" class="hadir">Libur</td>
            <td align="center" class="ketidakhadiran">SD</td>
            <td align="center" class="ketidakhadiran">IR</td>
            <td align="center" class="ketidakhadiran">A</td>
            <td align="center" class="ketidakhadiran">CR</td>
            <td align="center" class="ketidakhadiran">TR</td>
            <td align="center" class="ketidakhadiran">LA</td>
            <td align="center" class="terlambatCol2">1-30</td>
            <td align="center" class="terlambatCol1">31-60</td>
            <td align="center" class="terlambatCol1">61-90</td>
            <td align="center" class="terlambatCol2">91+</td>
            <td align="center" class="terlambatCol2">1-30</td>
            <td align="center" class="terlambatCol1">31-60</td>
            <td align="center" class="terlambatCol1">61-90</td>
            <td align="center" class="terlambatCol2">91+</td>
        </tr>
    </thead>
    <tbody>
        <?php
        $str = "";
        $i = 1;
        foreach ($dataLaporanRingkasKehadiran as $row) {
            $str .= '<tr nobr="true">';
            $str .= '<td class="no">' . $i++ . '</td>';
            $str .= '<td class="nip">' . $row->MPG_NIP . '</td>';
            $str .= '<td class="nama">' . $row->MPG_GELAR_DEPAN .$row->MPG_NAMA . $row->MPG_GELAR_BELAKANG . '</td>';
            $str .= '<td class="total-dinas">' . $row->TOTAL_DINAS . '</td>';
            $str .= '<td class="hadir">' . $row->HADIR_KERJA . '</td>';
            $str .= '<td class="hadir">' . $row->HADIR_LIBUR . '</td>';
            $str .= '<td class="ketidakhadiran">' . $row->SAKIT_DG_SURAT_DOKTER . '</td>';
            $str .= '<td class="ketidakhadiran">' . $row->IJIN_RESMI . '</td>';
            $str .= '<td class="ketidakhadiran">' . $row->ALPA . '</td>';
            $str .= '<td class="ketidakhadiran">' . $row->CUTI_RESMI . '</td>';
            $str .= '<td class="ketidakhadiran">' . $row->TUGAS_RESMI . '</td>';
            $str .= '<td class="ketidakhadiran">' . $row->LAIN . '</td>';
            $str .= '<td class="terlambatCol2">' . $row->JML_TERLAMBAT . '</td>';
            $str .= '<td class="terlambatCol1">' . $row->JML_TERLAMBAT . '</td>';
            $str .= '<td class="terlambatCol1">' . $row->JML_TERLAMBAT . '</td>';
            $str .= '<td class="terlambatCol2">' . $row->JML_TERLAMBAT . '</td>';
            $str .= '<td class="terlambatCol2">' . $row->JML_PULANG_CEPAT . '</td>';
            $str .= '<td class="terlambatCol1">' . $row->JML_PULANG_CEPAT . '</td>';
            $str .= '<td class="terlambatCol1">' . $row->JML_PULANG_CEPAT . '</td>';
            $str .= '<td class="terlambatCol2">' . $row->JML_PULANG_CEPAT . '</td>';
            $str .= '<td>' . round($row->JAM_EFEKTIF) . '</td>';
            $str .= '</tr>';
        }

        echo $str;
        ?>
    </tbody>
</table>
<b>Keterangan:</b>
<br/>
<table>
    <tbody>
        <tr>
        <td style="width: 30px;">SD</td>
        <td style="width: 350px;">: Sakit Dengan Surat Keterangan Dokter</td>
        <td style="width: 30px;">IR</td>
        <td>: Ijin Resmi per Surat Pribadi/Keluarga</td>
    </tr>
    <tr>
        <td>A</td>
        <td>: Alpa/Tanpa Keterangan</td>
        <td>CR</td>
        <td>: Cuti Resmi</td>
    </tr>
    <tr>
        <td>TR</td>
        <td>: Tugas Resmi Ditunjukkan Dengan Surat Tugas Untuk Kepentingan Dinas</td>
        <td>LA</td>
        <td>: Lain-lain</td>
    </tr>
    </tbody>
</table>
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
        <td><div style="border: 1px solid #000;"><?php echo $dataLaporanRingkasKehadiran[0]->TPK_IS_VERIF; ?></div></td>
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
//echo $content;die;
$pdf->writeHTML($content, true, false, false, false, '');

$currentTime = date("d-m-Y_H-i-s");
//Close and output PDF document
$pdf->Output('laporan_ringkas_kehadiran_' . $currentTime, 'I');