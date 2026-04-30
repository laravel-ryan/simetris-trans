<?php
// create new PDF document
$pdf = new watermark_pdf(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

//$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
// set pdf protection
$pdf->SetProtection(array('modify', 'copy', 'annot-forms', 'fill-forms', 'extract', 'assemble'), '', null, 0, null);

// set document information
//$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor(APP_NAME); 
$pdf->SetTitle('LAPORAN DAFTAR HADIR PEGAWAI');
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
       td.no {
              width: 25px;
       }
       td.nip {
              width: 110px;
       }
       td.nama {
              width: 160px;
       }
       td.tanggal {
              width: 60px;
       }
       td.sisaMasaAktif {
           width: 65px;
       }
       ul {
              display: inline;
              list-style: none;
       }
</style>
<table class="table custom-head">
       <thead>
              <tr>
                     <th colspan="9" align="center"><b>LAPORAN MASA AKTIF SIP</b></th>
              </tr>
              <tr>
                     <th colspan="9" align="center"><b></b></th>
              </tr>
              <tr>
                     <th colspan="9" align="center"><b></b></th>
              </tr>
              <tr>
                    <td align="center" class="no"><b>No</b></td>
                     <td align="center" class="nip"><b>NIP</b></td>
                     <td align="center" class="nama"><b>NAMA</b></td>
                     <td align="center"><b>SPESIALIS</b></td>
                     <td align="center"><b>KSM</b></td>
                     <td align="center" class="tanggal"><b>TANGGAL AWAL</b></td>
                     <td align="center" class="tanggal"><b>TANGGAL AKHIR</b></td>
                     <td align="center"><b>STATUS</b></td>
                     <td align="center" class="sisaMasaAktif"><b>SISA MASA AKTIF (HARI)</b></td>
              </tr>
       </thead>
       <tbody>
              <?php
              $str = "";
              $i = 1;
              foreach ($dataLaporan as $row) {
                     $str .= '<tr>';
                     $str .= '<td class="no">' . $i++ . '</td>';
                     $str .= '<td class="nip">' . $row->nip . '</td>';
                     $str .= '<td align="left" class="nama">' . $row->nama . '</td>';
                     $str .= '<td>' . $row->spesialis . '</td>';
                     $str .= '<td>' . $row->smf . '</td>';
                     $str .= '<td class="tanggal">' . $row->tglAwal . '</td>';
                     $str .= '<td class="tanggal">' . $row->tglAkhir . '</td>';
                     $str .= '<td>' . $row->statusAktif . '</td>';
                     $str .= '<td class="sisaMasaAktif">' . $row->sisaMasaAktif . '</td>';
                     $str .= '</tr>';
              }

              echo $str;
              ?>
       </tbody>
</table>

<?php
$content = ob_get_clean();
$pdf->writeHTML($content, true, false, false, false, '');

$currentTime = date("d-m-Y_H-i-s");
//Close and output PDF document
$pdf->Output('laporan_masa_aktif_sip' . '_' . $currentTime, 'I');