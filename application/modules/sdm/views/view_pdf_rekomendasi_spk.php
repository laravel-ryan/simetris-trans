<?php
// if (!class_exists('MYPDF')){
//     class MYPDF extends Pdf_with_header {

//         function __construct($param = array()) {
//             parent::__construct();
//             $this->param = $param;
//         }

//     }
// }

$pdf = new Pdf_with_header();

// set pdf protection
$pdf->SetProtection(array('modify', 'copy', 'annot-forms', 'fill-forms', 'extract', 'assemble'), '', null, 0, null);

// set document information
$pdf->SetTitle('BERITA ACARA KREDENSIAL');

// set header and footer fonts
//$pdf->setHeaderFont(Array('helvetica', 'I', 8));
//$pdf->setFooterFont(Array('helvetica', 'I', 8));

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// set margins
//$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetMargins(10, 50, 5);
//$pdf->SetHeaderMargin(8);
$pdf->SetFooterMargin(8);

// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, 10);

ob_start();
$pdf->AddPage('P', 'A4');
$pdf->setFontSubsetting(true);
$pdf->SetFont('times', '', 11, '', 'false');
//$pdf->SetHeaderMargin(8);
//$pdf->SetFooterMargin(8);

?>
<style>
    
    .title_kredensial{
        width: 175px;
    }
    .content_titik_dua{
        width: 8px;
    }
    .content_kredensial{
        width: 500px;
    }

    th{
        text-align: center;
    }
    .merge1{
        width: 665px;
    }
    .merge2{
        width: 645px;
    }
    .merge3{
        width: 625px;
    }
    .nomor{
        width: 60px;
        text-align: center;
    }
    .nomor1{
        width: 20px;
        text-align: center;
    }
    .nomor2{
        width: 40px;
        text-align: center;
    }
    .kewenangan{
        width: 449px;
    }
    .ket1{
        width: 104px;
        text-align: center;
    }
    .ket2{
        width: 52px;
        text-align: center;
    }
    .title_iki{
        background-color: #ADD8E6;
    }
    .title_list_iki{
        background-color: #DCDCDC; 
        /*width: 4px;*/
    }
    .title_info_iki{
        background-color: #F0F8FF; 
    }
    .list_jumlah_iki{
        width: 646px;
    }
    .indent{
        margin-left: 20px;
    }
</style>

<?php
if (!empty($pengajuan)) {
    $pdf->writeHTML('
    <h4 style="text-align: center;">REKOMENDASI SURAT PENUGASAN KLINIS (SPK)</h4>
    <h4 style="text-align: center;">Nomor: ' . $kredensial->NO_REKOMENDASI_SPK . '</h4>
    <p>Berdasarkan Berita Acara Kredensial Tenaga Kesehatan No. ' . $kredensial->NO_BA . '<br></p>
    ', true, false, false, false, '');
}
?>
<br><br>
<table border="1">
    <?php
    if (!empty($pengajuan)) {
        echo '<tr>';
        echo '<td style="width: 28%;"> Nama</td>';
        echo '<td style="width: 2%;"> :</td>';
        echo '<td style="width: 70%;"> ' . $pengajuan['NAMA_PEGAWAI'] . '</td>';
        echo '</tr>';

        echo '<tr>';
        echo '<td style="width: 28%;"> NIP</td>';
        echo '<td style="width: 2%;"> :</td>';
        echo '<td style="width: 70%;"> ' . $pengajuan['NIP'] . '</td>';
        echo '</tr>';

        echo '<tr>';
        echo '<td style="width: 28%;"> Tempat & Tanggal Lahir</td>';
        echo '<td style="width: 2%;"> :</td>';
        echo '<td style="width: 70%;"> ' . $pengajuan['TMP_LAHIR'] . ', ' . $pengajuan['TGL_LAHIR'] . '</td>';
        echo '</tr>';

        echo '<tr>';
        echo '<td style="width: 28%;"> Alamat</td>';
        echo '<td style="width: 2%;"> :</td>';
        echo '<td style="width: 70%;"> ' . $pengajuan['ALAMAT'] . '</td>';
        echo '</tr>';

        echo '<tr>';
        echo '<td style="width: 28%;"> Pangkat / Golongan</td>';
        echo '<td style="width: 2%;"> :</td>';
        echo '<td style="width: 70%;"> </td>';
        echo '</tr>';

        echo '<tr>';
        echo '<td style="width: 28%;"> Masa Klinis</td>';
        echo '<td style="width: 2%;"> :</td>';
        echo '<td style="width: 70%;"> </td>';
        echo '</tr>';

        echo '<tr>';
        echo '<td style="width: 28%;"> Profesi</td>';
        echo '<td style="width: 2%;"> :</td>';
        echo '<td style="width: 70%;"> ' . $pengajuan['NAMA_JENIS_KETENAGAKERJAAN'] . '</td>';
        echo '</tr>';

        echo '<tr>';
        echo '<td style="width: 28%;"> Jabatan</td>';
        echo '<td style="width: 2%;"> :</td>';
        echo '<td style="width: 70%;"> ' . $pengajuan['NAMA_JABFUNG'] . '</td>';
        echo '</tr>';

        echo '<tr>';
        echo '<td style="width: 28%;"> Satuan Kerja</td>';
        echo '<td style="width: 2%;"> :</td>';
        echo '<td style="width: 70%;"> ' . $pengajuan['NAMA_SATKER'] . '</td>';
        echo '</tr>';

        echo '<tr>';
        echo '<td style="width: 28%;"> Grade</td>';
        echo '<td style="width: 2%;"> :</td>';
        echo '<td style="width: 70%;"> </td>';
        echo '</tr>';

        echo '<tr>';
        echo '<td style="width: 28%;"> Nomor STR</td>';
        echo '<td style="width: 2%;"> :</td>';
        echo '<td style="width: 70%;"> ' . $pengajuan['NO_STR_TERAKHIR'] . '</td>';
        echo '</tr>';

        echo '<tr>';
        echo '<td style="width: 28%;"> Masa berlaku STR</td>';
        echo '<td style="width: 2%;"> :</td>';
        echo '<td style="width: 70%;"> </td>';
        echo '</tr>';

        echo '<tr>';
        echo '<td style="width: 28%;"> Nomor SIP / SIK</td>';
        echo '<td style="width: 2%;"> :</td>';
        echo '<td style="width: 70%;"> ' . $pengajuan['NO_SIP_TERAKHIR'] . '</td>';
        echo '</tr>';

        echo '<tr>';
        echo '<td style="width: 28%;"> Masa berlaku SIP</td>';
        echo '<td style="width: 2%;"> :</td>';
        echo '<td style="width: 70%;"> </td>';
        echo '</tr>';

        echo '<tr>';
        echo '<td style="width: 28%;"> Pendidikan terakhir</td>';
        echo '<td style="width: 2%;"> :</td>';
        echo '<td style="width: 70%;"> ' . $pengajuan['NAMA_PENDIDIKAN'] . ' ' . $pengajuan['NAMA_INSTITUSI'] . '</td>';
        echo '</tr>';

        echo '<p>Kewenangan klinis yang diusulkan bersangkutan dapat diberikan sesuai kebutuhan pelayanan di ' . $pengajuan['NAMA_SATKER'] . ' RSUP Dr. Sardjito Yogyakarta, dengan kesimpulan dari tim kredensial dan panitia ad hoc bahwa yang bersangkutan:</p>';
        echo '<table>';
        echo '<tr>';
        echo '<td style="width: 5%;"></td>';
        echo '<td style="width: 85%;">' . nl2br($kredensial->KESIMPULAN) . '</td>';
        echo '</tr>';
        echo '</table>';
        echo '<p>Yang bersangkutan per telah diangkat menjadi berdasarkan SK.<br>Maka dengan ini kami memberikan rekomendasi untuk dapat ditetapkan Surat Penugasan Klinis (SPK) sesuai dengan daftar terlampir.<br>Demikian surat rekomendasi ini kami sampaikan untuk dapat segera diproses.</p>';
    }
    ?>
</table>
<?php
$contentDataPegawai = ob_get_clean();
$pdf->writeHTML($contentDataPegawai, true, false, false, false, '');
ob_start();
$pdf->AddPage('P', 'A4');
?>
<style>
    
    .title_kredensial{
        width: 175px;
    }
    .content_titik_dua{
        width: 8px;
    }
    .content_kredensial{
        width: 500px;
    }

    th{
        text-align: center;
    }
    .merge1{
        width: 665px;
    }
    .merge2{
        width: 645px;
    }
    .merge3{
        width: 625px;
    }
    .nomor{
        width: 60px;
        text-align: center;
    }
    .nomor1{
        width: 20px;
        text-align: center;
    }
    .nomor2{
        width: 40px;
        text-align: center;
    }
    .kewenangan{
        width: 449px;
    }
    .ket1{
        width: 156px;
        text-align: center;
    }
    .ket2{
        width: 52px;
        text-align: center;
    }
    .title_iki{
        background-color: #ADD8E6;
    }
    .title_list_iki{
        background-color: #DCDCDC; 
        /*width: 4px;*/
    }
    .title_info_iki{
        background-color: #F0F8FF; 
    }
    .list_jumlah_iki{
        width: 646px;
    }
    .indent{
        margin-left: 20px;
    }
</style>

<?php
if (!empty($pengajuan) && !empty($kewenangan)) {
    $no = 0;
    $l2 = 0;
    $l3 = 0;
    echo '<h4>Lampiran Rekomendasi</h4>';
    echo '<p>Nomor: ' . $kredensial->NO_REKOMENDASI_SPK . '</p>';
    echo '<br><br>';
    echo '<h4 style="text-align: center;">Daftar Rincian Kewenangan Klinis</h4>';
    echo '<h4 style="text-align: center;">A.N. ' . $pengajuan['NAMA_PEGAWAI'] . '<br></h4>';
    echo '<p style="text-align: center;">Di Rumah Sakit Umum Pusat Dr. Sardjito Yogyakarta</p>';

    echo '<table border="1" cellpadding="3">';
    echo '<thead>';
    echo '<tr class="title_iki">';
    echo '<th class="nomor" colspan="3"><b>No.</b></th>';
    echo '<th class="kewenangan"><b>Daftar Kewenangan Klinis yang Diusulkan</b></th>';
    echo '<th class="ket1"><b>Jenis Kewenangan</b></th>';
    // echo '<th class="ket2"><b>Jenis</b></th>';
    echo '</tr>';
    echo '</thead>';
    foreach ($kewenangan as $row => $value) {
        if ($value['IS_KEWENANGAN'] !== '1') {
            if ($value['LEVEL'] === '1') {
                echo '<tr class="title_list_iki">';
                echo '<td class="merge1" colspan="5"><b>' . $value['DESKRIPSI'] . '</b></td>';
                $l2 = 0;
                $l3 = 0;                    
            } else if ($value['LEVEL'] === '2') {
                echo '<tr class="title_list_iki">';
                echo '<td class="nomor1">' . ($l2 + 1) . '.</td>';
                echo '<td class="merge2" colspan="4">' . $value['DESKRIPSI'] . '</td>';
                $l2++;
                $l3 = 0;
            } else {
                echo '<tr class="title_info_iki">';
                echo '<td class="nomor1"></td>';
                echo '<td class="nomor1">' . ($l3 + 1) . '.</td>';
                echo '<td class="merge3" colspan="3">' . $value['DESKRIPSI'] . '</td>';
                $l3++;
            }
            echo '</tr>';
            $no = 0;
        } else {                
            echo '<tr>';
            if ($value['JENIS_KOMPETENSI'] === '1') {
                echo '<td class="nomor" colspan="3">' . ($no + 1) . '.</td>';
            } else if ($value['JENIS_KOMPETENSI'] === '2') {
                echo '<td class="nomor1"></td>';
                echo '<td class="nomor2" colspan="2">' . ($no + 1) . '.</td>';
            } else {
                echo '<td class="nomor1"></td>';
                echo '<td class="nomor1"></td>';
                echo '<td class="nomor1">' . ($no + 1) . '.</td>';
            }
            echo '<td class="kewenangan">' . $value['DESKRIPSI'] . '</td>';
            echo '<td class="ket1">' . $value['TIM_JENIS_NAME'] . '</td>';
            // echo '<td class="ket2">' . $value['TIM_JENIS_NAME'] . '</td>';
            echo '</tr>';
            $no++;
        }
    }
    echo '</table>';
}
$contentKewenanganKlinis = ob_get_clean();
$pdf->writeHTML($contentKewenanganKlinis, true, false, false, false, '');
//Close and output PDF document
$pdf->Output('Rekomendasi SPK.pdf');
?>
