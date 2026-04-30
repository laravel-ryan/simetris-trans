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
</style>

<?php
if (!empty($pengajuan)) {
    $pdf->writeHTML('
    <h4 style="text-align: center;">
        BERITA ACARA KREDENSIAL TENAGA KESEHATAN<br>
        No. ' . $beritaAcara->NO_BA . '
    </h4>
    <p>Pada hari ini tanggal ' . $beritaAcara->TGL_BA . ', pukul ' . $beritaAcara->JAM_BA . ' Waktu Indonesia bagian barat, bertempat di Ruang ' . $beritaAcara->NAMA_RUANG . ' RSUP Dr. Sardjito Yogyakarta telah dilakukan ' . $pengajuan['JENIS_KREDENSIAL'] .' tenaga kesehatan profesi ' . $pengajuan['NAMA_JENIS_KETENAGAKERJAAN'] . ' yang dilakukan oleh tim kredensial yang terdiri dari Ketua Sub Komite 
Kredensial Komite Tenaga Kesehatan Lain dan Panitia Ad Hoc RSUP Dr. Sardjito, terhadap pejabat fungsional: <br></p>
    ', true, false, false, false, '');

    $pdf->writeHTML('
        <table style="margin-left: 5px;">
            <tr>
                <td style="width: 28%; margin-left:20px;">Nama</td>
                <td style="width: 2%;">:</td>
                <td style="width: 70%;">' . $pengajuan['NAMA_PEGAWAI'] . '</td>
            </tr>
            <tr>
                <td style="width: 28%; margin-left:20px;">NIP</td>
                <td style="width: 2%;">:</td>
                <td style="width: 70%;">' . $pengajuan['NIP'] . '</td>
            </tr>
            <tr>
                <td style="width: 28%; margin-left:20px;">Tempat & Tanggal Lahir</td>
                <td style="width: 2%;">:</td>
                <td style="width: 70%;">' . $pengajuan['TMP_LAHIR'] . ', ' . $pengajuan['TGL_LAHIR'] . '</td>
            </tr>
            <tr>
                <td style="width: 28%; margin-left:20px;">Alamat</td>
                <td style="width: 2%;">:</td>
                <td style="width: 70%;">' . $pengajuan['ALAMAT'] . '</td>
            </tr>
            <tr>
                <td style="width: 28%; margin-left:20px;">Pangkat / Golongan</td>
                <td style="width: 2%;">:</td>
                <td style="width: 70%;"></td>
            </tr>
            <tr>
                <td style="width: 28%; margin-left:20px;">Jabatan</td>
                <td style="width: 2%;">:</td>
                <td style="width: 70%;">' . $pengajuan['NAMA_JABFUNG'] . '</td>
            </tr>
            <tr>
                <td style="width: 28%; margin-left:20px;">Satuan Kerja</td>
                <td style="width: 2%;">:</td>
                <td style="width: 70%;">' . $pengajuan['NAMA_SATKER'] . '</td>
            </tr>
            <tr>
                <td style="width: 28%; margin-left:20px;">Pendidikan</td>
                <td style="width: 2%;">:</td>
                <td style="width: 70%;">' . $pengajuan['NAMA_PENDIDIKAN'] . ' ' . $pengajuan['NAMA_INSTITUSI'] . '</td>
            </tr>
            <tr>
                <td style="width: 28%; margin-left:20px;">Nomor STR</td>
                <td style="width: 2%;">:</td>
                <td style="width: 70%;">' . $pengajuan['NO_STR_TERAKHIR'] . '</td>
            </tr>
            <tr>
                <td style="width: 28%; margin-left:20px;">Nomor SIP / SIK</td>
                <td style="width: 2%;">:</td>
                <td style="width: 70%;">' . $pengajuan['NO_SIP_TERAKHIR'] . '</td>
            </tr>
        </table>
    ', true, false, false, false, '');
    
    $pdf->writeHTML('
    <p>Yang bersangkutan dinyatakan <b>' . $beritaAcara->NAMA_STATUS_KELAYAKAN . '</b> diberikan kewenangan klinis sebagaimana dalam daftar terlampir.</p>
    <p>Demikian berita acara ini dibuat dengan sesungguhnya untuk dapat dipergunakan sebagaimana mestinya. Apabila di kemudian hari ternyata terdapat kesalahan atau ketidaksesuaian maka pernyataan ini dapat ditinjau kembali.</p>
    ', true, false, false, false, '');
}
?>
<br><br>



<?php
$contentDataPegawai = ob_get_clean();
$pdf->writeHTML($contentDataPegawai, true, false, false, false, '');

//Close and output PDF document
$pdf->Output('Berita Acara Kredensial.pdf');
?>
