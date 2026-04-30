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
        width: 5%;
    }
    .table td.ketidakhadiran {
        width: 2.5%;
    }
</style>
<table class="table custom-head">
    <thead>
        <tr>
            <th colspan="18" align="center"><b>LAPORAN DATA PEGAWAI</b></th>
        </tr>
        <tr>
            <th colspan="2" align="right">Satker</th>
        </tr>
        <?php
            $no = 1;
            foreach ($arrNamaUnit as $key => $value) {
        ?>
                <tr>
                    <th colspan="18" align="left">: <?php echo $no.' '.$value; $no++; ?></th>
                </tr>
        <?php
            }
        ?>
        <tr>
            <th colspan="7" align="right">Status</th>
            <th colspan="8" align="left">: <?php echo $statusText; ?></th>
        </tr>
        <tr>
            <th colspan="18">&nbsp;</th>
        </tr>
        <tr>
            <td align="center"> JENIS TENAGA (REMUN) </td>
            <td align="center"> NIP BARU </td>
            <td align="center"> NIP LAMA </td>
            <td align="center"> GELAR DEPAN </td>
            <td align="center"> NAMA </td>
            <td align="center"> GELAR BELAKANG </td>
            <td align="center"> STATUS </td>
            <td align="center"> ESELON </td>
            <td align="center"> GOLONGAN </td>
            <td align="center"> TMT KP </td>
            <td align="center"> TMT CPNS </td>
            <td align="center"> TMT PNS </td>
            <td align="center"> TMT MASUK RS </td>
            <td align="center"> TMT_TETAP </td>
            <td align="center"> TMT_PINDAH </td>
            <td align="center"> STRATA </td>
            <td align="center"> PENDIDIKAN </td>
            <td align="center"> JABATAN SIMKA (KEMENKES) </td>
            <td align="center"> JABATAN RS </td>
            <td align="center"> SATUAN KERJA BARU </td>
            <td align="center"> LOKASI (SUB) </td>
            <td align="center"> DIREKTORAT </td>
            <td align="center"> NO KARPEG </td>
            <td align="center"> EMAIL </td>
            <td align="center"> NIK </td>
            <td align="center"> NO HP </td>
            <td align="center"> ALAMAT RUMAH </td>
            <td align="center"> TANGGAL LAHIR </td>
            <td align="center"> TEMPAT LAHIR </td>
            <td align="center"> AGAMA </td>
            <td align="center"> JENIS KELAMIN </td>
            <td align="center"> NO STR </td>
            <td align="center"> TGL TERBIT STR </td>
            <td align="center"> TGL HABIS STR </td>
            <td align="center"> NO SIP </td>
            <td align="center"> TGL TERBIT SIP </td>
            <td align="center"> TGL HABIS SIP </td>
            <td align="center"> STATUS PERKAWINAN </td>
            <td align="center"> TGL PERKAWINAN </td>
            <td align="center"> JML ANAK </td>
            <td align="center"> ISTRI / SUAMI </td>
            <td align="center"> NAMA ISTRI / SUAMI </td>
            <td align="center"> TGL LAHIR ISTRI / SUAMI </td>
            <td align="center"> PEKERJAAN </td>
            <td align="center"> USIA PEGAWAI </td>
            <td align="center"> RENTANG USIA PEGAWAI </td>
        </tr>
    </thead>
    <tbody>
        <?php
        $str = "";
        $i = 1;
        foreach ($dataLaporanPegawai as $row) {
            $str .= '<tr>';
            $str .= '<td style="width: 3%;">' . $i++ . '</td>';
            $str .= '<td> '.$row['JENIS_TENAGA'].'</td>';
            $str .= '<td> '.$row['NIP_BARU'].'</td>';
            $str .= '<td> '.$row['NIP_LAMA'].'</td>';
            $str .= '<td> '.$row['GELAR_DEPAN'].'</td>';
            $str .= '<td> '.$row['NAMA'].'</td>';
            $str .= '<td> '.$row['GELAR_BELAKANG'].'</td>';
            $str .= '<td> '.$row['STATUS'].'</td>';
            $str .= '<td> '.$row['ESELON'].'</td>';
            $str .= '<td> '.$row['GOLONGAN'].'</td>';
            $str .= '<td> '.$row['TMT_KP'].'</td>';
            $str .= '<td> '.$row['TMT_CPNS'].'</td>';
            $str .= '<td> '.$row['TMT_PNS'].'</td>';
            $str .= '<td> '.$row['TGL_AWAL_MASUK_RS'].'</td>';
            $str .= '<td> '.$row['TMT_TETAP'].'</td>';
            $str .= '<td> '.$row['TMT_PINDAH'].'</td>';
            $str .= '<td> '.$row['STRATA'].'</td>';
            $str .= '<td> '.$row['PENDIDIKAN'].'</td>';
            $str .= '<td> '.$row['NAMA_JABATAN_SIMKA'].'</td>';
            $str .= '<td> '.$row['NAMA_JABATAN_RS'].'</td>';
            $str .= '<td> '.$row['SATKER'].'</td>';
            $str .= '<td> '.$row['LOKASI'].'</td>';
            $str .= '<td> '.$row['DIREKTORAT'].'</td>';
            $str .= '<td> '.$row['NO_KARPEG'].'</td>';
            $str .= '<td> '.$row['EMAIL'].'</td>';
            $str .= '<td> '.$row['NOKTP'].'</td>';
            $str .= '<td> '.$row['HP'].'</td>';
            $str .= '<td> '.$row['ALAMAT'].'</td>';
            $str .= '<td> '.$row['TGL_LAHIR'].'</td>';
            $str .= '<td> '.$row['TMP_LAHIR'].'</td>';
            $str .= '<td> '.$row['AGAMA'].'</td>';
            $str .= '<td> '.$row['JENIS_KELAMIN'].'</td>';
            $str .= '<td> '.$row['NOSK_STR'].'</td>';
            $str .= '<td> '.$row['TGL_AWAL_STR'].'</td>';
            $str .= '<td> '.$row['TGL_AKHIR_STR'].'</td>';
            $str .= '<td> '.$row['NOSK_SIP'].'</td>';
            $str .= '<td> '.$row['TGL_AWAL_SIP'].'</td>';
            $str .= '<td> '.$row['TGL_AKHIR_SIP'].'</td>';
            $str .= '<td> '.$row['STATUS_PERKAWINAN'].'</td>';
            $str .= '<td> '.$row['TGL_MENIKAH'].'</td>';
            $str .= '<td> '.$row['JML_ANAK'].'</td>';
            $str .= '<td> '.$row['SUAMI_OR_ISTRI'].'</td>';
            $str .= '<td> '.$row['NAMA_SUAMI_ISTRI'].'</td>';
            $str .= '<td> '.$row['TGL_LAHIR_SUAMI_ISTRI'].'</td>';
            $str .= '<td> '.$row['PEKERJAAN_SUAMI_ISTRI'].'</td>';
            $str .= '<td> '.$row['USIA_PEGAWAI'].'</td>';
            $str .= '<td> '.$row['RANGE_UMUR_PEGAWAI'].'</td>';
            $str .= '</tr>';
        }

        echo $str;
        ?>
    </tbody>
</table>

<?php
$content = ob_get_clean();
//echo $content;die;
$pdf->writeHTML($content, true, false, false, false, '');

$currentTime = date("d-m-Y_H-i-s");
//Close and output PDF document
$pdf->Output('laporan_data_pegawai' . $currentTime, 'I');