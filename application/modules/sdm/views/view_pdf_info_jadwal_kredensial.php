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
$pdf->SetFont('times', '', 10, '', 'false');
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
    $pdf->writeHTML('
    <h4 style="text-align: center;">
        JADWAL KREDENSIAL TENAGA KESEHATAN<br><br><br>
    </h4>
    ', true, false, false, false, '');

    $pdf->writeHTML('
    <table style="margin-left: 5px;">
        <tr>
            <td style="width: 28%; margin-left:20px;">Tanggal</td>
            <td style="width: 2%;">:</td>
            <td style="width: 70%;">' . $tanggal_awal . ' s/d ' . $tanggal_akhir . ' </td>
        </tr>
        <tr>
            <td style="width: 28%; margin-left:20px;">Tim Kredensial</td>
            <td style="width: 2%;">:</td>
            <td style="width: 70%;">' . $nama_tim . '</td>
        </tr>
    </table>
    ', true, false, false, false, '');
}
?>
<table border="1">
    <?php
    if (!empty($jadwal)) {
        $i = 0;
        echo '<tr>';
        echo '<td class="title_iki" style="width: 5%;"><b> No.</b></td>';
        echo '<td class="title_iki" style="width: 13%;"><b> Tanggal</b></td>';
        echo '<td class="title_iki" style="width: 7%;"><b> Jam</b></td>';
        echo '<td class="title_iki" style="width: 30%;"><b> Peserta</b></td>';
        echo '<td class="title_iki" style="width: 15%;"><b> Profesi</b></td>';
        echo '<td class="title_iki" style="width: 30%;"><b> Tim</b></td>';
        echo '</tr>';
        foreach ($jadwal as $row) {
            $tim = nl2br(str_replace(';', '<br>', $row->NAMA_ANGGOTA_TIM));
            
            $i++;
            echo '<tr>';
            echo '<td class="nomor" style="width: 5%;"> ' . $i . '</td>';
            echo '<td class="nomor" style="width: 13%;"> ' . $row->TGL_RENCANA . '</td>';
            echo '<td class="nomor" style="width: 7%;"> ' . $row->JAM_RENCANA . '</td>';
            echo '<td style="width: 30%;"> ' . $row->NAMA_PEGAWAI . '</td>';
            echo '<td style="width: 15%;"> ' . $row->NAMA_KETENAGAKERJAAN . '</td>';
            echo '<td style="width: 30%;"> ' . nl2br(str_replace(';', '<br>', $row->NAMA_ANGGOTA_TIM)) . '</td>';
            echo '</tr>';
        }
    }
    ?>
</table>

<?php
$contentDataPegawai = ob_get_clean();
$pdf->writeHTML($contentDataPegawai, true, false, false, false, '');

//Close and output PDF document
$pdf->Output('Jadwal Kredensial.pdf');
?>
