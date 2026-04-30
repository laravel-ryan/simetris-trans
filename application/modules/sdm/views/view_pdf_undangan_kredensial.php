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
$pdf->SetTitle('JADWAL KREDENSIAL');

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
        text-align: center;
    }
    .nomor1{
        width: 20px;
        text-align: center;
    }
    .nomor2{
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
        text-align: center;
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
    if (!empty($jadwal)) {
        $tim = (explode("; ",$jadwal->NAMA_ANGGOTA_TIM));
        $jabfung = (explode("; ",$jadwal->JABFUNG_ANGGOTA_TIM));
        echo '<h4 style="text-align: center;">NOMOR<br></h4>';
        echo '<table>';

        echo '<tr>';
        echo '<td style="width: 15%; margin-left:20px;">Yth.</td>';
        echo '<td style="width: 2%;">:</td>';
        echo '<td style="width: 40%;">' . $jadwal->NAMA_PEGAWAI . '</td>';
        echo '<td style="width: 40%;"></td>';
        echo '</tr>';
        echo '<br>';

        $i =0;
        foreach ($tim as $row) {
            echo '<tr>';
            echo '<td style="width: 15%; margin-left:20px;"></td>';
            echo '<td style="width: 2%;"></td>';
            echo '<td style="width: 40%;">' . $row . '</td>';
            echo '<td style="width: 40%;">' . $jabfung[$i] . '</td>';
            echo '</tr>';
            $i++;
        }

        echo '<tr>';
        echo '<td style="width: 15%; margin-left:20px;">Dari</td>';
        echo '<td style="width: 2%;">:</td>';
        echo '<td style="width: 70%;">' . $jadwal->NAMA_TIM . '</td>';
        echo '</tr>';

        echo '<tr>';
        echo '<td style="width: 15%; margin-left:20px;">Hal</td>';
        echo '<td style="width: 2%;">:</td>';
        echo '<td style="width: 70%;">Undangan Kredensial Tenaga Kesehatan</td>';
        echo '</tr>';

        echo '<tr>';
        echo '<td style="width: 15%; margin-left:20px;">Tanggal</td>';
        echo '<td style="width: 2%;">:</td>';
        echo '<td style="width: 70%;">' . date('d-m-Y') . '</td>';
        echo '</tr>';
        echo '</table>';
        echo '<br><br>';

        echo '<p>Mengharap kehadiran bapak/ibu/saudara dalam pertemuan yang akan diselenggarakan pada: </p>';
        echo '<table>';

        echo '<tr>';
        echo '<td style="width: 15%; margin-left:20px;">Tanggal</td>';
        echo '<td style="width: 2%;">:</td>';
        echo '<td style="width: 70%;">' . $jadwal->TGL_RENCANA . '</td>';
        echo '</tr>';


        echo '<tr>';
        echo '<td style="width: 15%; margin-left:20px;">Pukul</td>';
        echo '<td style="width: 2%;">:</td>';
        echo '<td style="width: 70%;">' . $jadwal->JAM_RENCANA . ' WIB - selesai</td>';
        echo '</tr>';

        echo '<tr>';
        echo '<td style="width: 15%; margin-left:20px;">Tempat</td>';
        echo '<td style="width: 2%;">:</td>';
        echo '<td style="width: 70%;">' . $jadwal->NAMA_RUANG . '</td>';
        echo '</tr>';

        echo '<tr>';
        echo '<td style="width: 15%; margin-left:20px;">Acara</td>';
        echo '<td style="width: 2%;">:</td>';
        echo '<td style="width: 70%;">Kredensial ' . $jadwal->NAMA_KETENAGAKERJAAN . '</td>';
        echo '</tr>';
        echo '</table>';

        echo '<p>Diharapkan hadir tepat waktu sesuai jadwal terlampir.</p>';
        echo '<p>Atas perhatian dan kehadiran bapak/ibu/saudara, kami ucapkan terimakasih.</p>';
    }
?>

<?php
$contentDataPegawai = ob_get_clean();
$pdf->writeHTML($contentDataPegawai, true, false, false, false, '');

//Close and output PDF document
$pdf->Output('Undangan Kredensial.pdf');
?>
