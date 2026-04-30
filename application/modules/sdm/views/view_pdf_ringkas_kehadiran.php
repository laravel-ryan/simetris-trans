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
$pdf->AddPage('L', $ukuranKertas);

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
        width: 11%;
    }
    .table td.nama {
        width: 15%;
        text-align: left;
    }
    .table td.status {
        width: 7%;
        text-align: left;
    }
    .table td.total-dinas {
        width: 5%;
    }
    .table td.hadir {
        width: 3%;
    }
    .table td.ketidakhadiran {
        width: 2.5%;
    }
</style>
<table class="table custom-head">
    <thead>
        <tr>
            <th colspan="18" align="center"><b>LAPORAN RINGKAS KEHADIRAN KARYAWAN PER PERIODE</b></th>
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
            <th colspan="18">&nbsp;</th>
        </tr>
        <tr>
            <td align="center" rowspan="2" style="width: 3%;">No</td>
            <td align="center" rowspan="2" class="nip">NIP</td>
            <td align="center" rowspan="2" class="nama">Nama Pegawai</td>
            <td align="center" rowspan="2" class="status">Status Pegawai</td>
            <td align="center" rowspan="2" class="total-dinas">Total Dinas</td>
            <td align="center" colspan="2" style="width: 6%;">Hadir di Hari</td>
            <td align="center" colspan="8" style="width: 20%;">Ketidakhadiran</td>
            <td align="center" colspan="2" style="width: 7%;">On Call</td>
            <td align="center" rowspan="2" style="width: 4%;">Lambat</td>
            <td align="center" rowspan="2" style="width: 3%;">P. Cepat</td>
            <td align="center" rowspan="2" style="width: 3.5%;">Jam Efektif</td>
            <td align="center" rowspan="2" style="width: 3.5%;">Total<br>Hari<br>Uang<br>Makan</td>
            <td align="center" rowspan="2" style="width: 3%;">Nilai<br>Alpa</td>
            <td align="center" rowspan="2" style="width: 6%;">Alpa</td>
        </tr>
        <tr>
            <td align="center" class="hadir">Kerja</td>
            <td align="center" class="hadir">Libur</td>
            <td align="center" class="ketidakhadiran">SD</td>
            <td align="center" class="ketidakhadiran">IR</td>
            <td align="center" class="ketidakhadiran">A</td>
            <td align="center" class="ketidakhadiran">CR</td>
            <td align="center" class="ketidakhadiran">CSC</td>
            <td align="center" class="ketidakhadiran">TR</td>
            <td align="center" class="ketidakhadiran">LA</td>
            <td align="center" class="ketidakhadiran">TT</td>
            <td align="center" style="width: 3.5%;">Jml<br>OnCall</td>
            <td align="center" style="width: 3.5%;">Jam<br>OnCall</td>
        </tr>
    </thead>
    <tbody>
        <?php
        $str = "";
        $i = 1;
        foreach ($dataLaporanRingkasKehadiran as $row) {
            $str .= '<tr nobr="true">';
            $str .= '<td style="width: 3%;">' . $i++ . '</td>';
            $str .= '<td class="nip">' . $row->MPG_NIP . '</td>';
            $str .= '<td class="nama">' . $row->MPG_GELAR_DEPAN .$row->MPG_NAMA . $row->MPG_GELAR_BELAKANG . '</td>';
            $str .= '<td class="status">' . $row->STATUS_PEGAWAI . '</td>';
            $str .= '<td class="total-dinas">' . $row->TOTAL_DINAS . '</td>';
            $str .= '<td class="hadir">' . $row->HADIR_KERJA . '</td>';
            $str .= '<td class="hadir">' . $row->HADIR_LIBUR . '</td>';
            $str .= '<td class="ketidakhadiran">' . $row->SAKIT_DG_SURAT_DOKTER . '</td>';
            $str .= '<td class="ketidakhadiran">' . $row->IJIN_RESMI . '</td>';
            $str .= '<td class="ketidakhadiran">' . $row->ALPA . '</td>';
            $str .= '<td class="ketidakhadiran">' . $row->CUTI_RESMI . '</td>';
            $str .= '<td class="ketidakhadiran">' . $row->CUTI_SAKIT_COVID . '</td>';
            $str .= '<td class="ketidakhadiran">' . $row->TUGAS_RESMI . '</td>';
            $str .= '<td class="ketidakhadiran">' . $row->LAIN . '</td>';
            $str .= '<td class="ketidakhadiran">' . $row->TOTAL . '</td>';
            $str .= '<td style="width: 3.5%;">' . $row->ON_CALL . '</td>';
            $str .= '<td style="width: 3.5%;">' . $row->TIME_ONCALL . '</td>';
            $str .= '<td style="width: 4%;">' . $row->JML_TERLAMBAT . '</td>';
            $str .= '<td style="width: 3%;">' . $row->JML_PULANG_CEPAT . '</td>';
            $str .= '<td style="width: 3.5%;">' . round($row->JAM_EFEKTIF) . '</td>';
            $str .= '<td style="width: 3.5%;">' . $row->HADIR_KERJA . '</td>';
            $str .= '<td style="width: 3%;">' . $row->ALPA_HARI . '</td>';
            $str .= '<td style="width: 6%;">' . $row->ALPA_TEXT . '</td>';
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
                <td></td>
        <td></td>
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
    <tr>
        <!-- <td style="width: 30px;">TT</td>
        <td style="width: 350px;">: Total(SD+IR+A+CR+TR+LA)</td> -->
        <td>CSC</td>
        <td>: Cuti Sakit Covid-19</td>
        <td>TT</td>
        <td>: Total(SD+IR+A+CR+TR+LA)</td>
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