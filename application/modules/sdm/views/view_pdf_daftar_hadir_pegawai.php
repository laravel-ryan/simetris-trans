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
       td.check {
              width: 20px;
       }
       td.checkLain {
              width: 30px;
       }
       td.tanggal {
              width: 60px;
       }
       td.hari {
              width: 50px;
       }
       td.alasan {
              width: 90px;
       }
       ul {
              display: inline;
              list-style: none;
       }
       .align-left {
              text-align: left;
       }
       .td-label {
              width: 120px;
       }
</style>
<table class="table custom-head">
       <thead>
              <tr>
                     <th colspan="18" align="center"><b>LAPORAN DAFTAR HADIR PEGAWAI</b></th>
              </tr>
              <tr>
                     <th colspan="6" align="left"></th>
                     <th colspan="3" align="left">Satker</th>
                     <th colspan="9" align="left">: <?php echo $dataLaporan[0]->MSU_NAMA; ?></th>
              </tr>
              <tr>
                     <th colspan="6" align="left"></th>
                     <th colspan="3" align="left">Nama Pegawai / NIP</th>
                     <th colspan="9" align="left">: <?php echo $dataLaporan[0]->MPG_GELAR_DEPAN . $dataLaporan[0]->MPG_NAMA . $dataLaporan[0]->MPG_GELAR_BELAKANG . " / " . $dataLaporan[0]->MPG_NIP; ?></th>
              </tr>
              <tr>
                     <th colspan="6" align="left"></th>
                     <th colspan="3" align="left">Status Pegawai</th>
                     <th colspan="9" align="left">: <?php echo $dataLaporan[0]->NAMA_STATUS_PEGAWAI; ?></th>
              </tr>
              <tr>
                     <th colspan="6" align="left"></th>
                     <th colspan="3" align="left">Periode</th>
                     <th colspan="9" align="left">: <?php echo $tglAwal . ' - ' . $tglAkhir; ?></th>
              </tr>
              <tr>
                     <th colspan="18">&nbsp;</th>
              </tr>
              <tr>
                     <td align="center" rowspan="2" style="width: 25px;">No</td>
                     <td align="center" rowspan="2" class="tanggal">Tanggal</td>
                     <td align="center" rowspan="2" class="hari">Hari</td>
                     <td align="center" rowspan="2" class="tanggal">Status Kerja</td>
                     <td align="center" colspan="2">Jam Hadir</td>
                     <td align="center" colspan="2">Jam Lebih Kerja</td>
                     <td align="center" rowspan="2">Lebih Kerja</td>
                     <td align="center" rowspan="2">Datang Terlambat</td>
                     <td align="center" rowspan="2">P. Cepat</td>
                     <td align="center" rowspan="2" class="check">S</td>
                     <td align="center" rowspan="2" class="check">I</td>
                     <td align="center" rowspan="2" class="check">A</td>
                     <td align="center" rowspan="2" class="check">C</td>
                     <td align="center" rowspan="2" class="checkLain">Lain</td>
                     <td align="center" rowspan="2" class="check">L</td>
                     <td align="center" rowspan="2" class="check">P</td>
                     <td align="center" rowspan="2" class="alasan">Alasan</td>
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
                     $str .= '<td class="tanggal">' . $row->TANGGAL . '</td>';
                     $str .= '<td class="hari">' . $row->HARI . '</td>';
                     $str .= '<td class="tanggal">' . $row->RSA_NAMA . '</td>';
                     $str .= '<td>' . $row->DTPK_JAM_MASUK . '</td>';
                     $str .= '<td>' . $row->DTPK_JAM_KELUAR . '</td>';
                     $str .= '<td>' . $row->DTPK_JAM_MULAI_LEMBUR . '</td>';
                     $str .= '<td>' . $row->DTPK_JAM_AKHIR_LEMBUR . '</td>';
                     $str .= '<td>' . $row->JML_LEBIH_KERJA . '</td>';
                     $str .= '<td>' . $row->JML_TERLAMBAT . '</td>';
                     $str .= '<td>' . $row->JML_PULANG_CEPAT . '</td>';
                     $str .= '<td class="check">' . $row->S . '</td>';
                     $str .= '<td class="check">' . $row->I . '</td>';
                     $str .= '<td class="check">' . $row->A . '</td>';
                     $str .= '<td class="check">' . $row->C . '</td>';
                     $str .= '<td class="checkLain">' . $row->LAIN . '</td>';
                     $str .= '<td class="check">' . $row->ISTERLAMBAT . '</td>';
                     $str .= '<td class="check">' . $row->ISPC . '</td>';
                     $str .= '<td class="alasan">' . $row->DTPK_ALASAN . '</td>';
                     $str .= '</tr>';
              }

              echo $str;
              ?>
       </tbody>
</table>
<br>
<br>
<span>Resume:</span>
<table style="text-align: left">
       <tbody>
              <tr>
                     <td class="align-left td-label">Total Lebih Kerja</td>
                     <td class="align-left">:&nbsp; <?php echo $resume->JML_LEBIH_KERJA; ?> </td>
              </tr>
              <tr>
                     <td class="align-left">Total Datang Terlambat</td>
                     <td class="align-left">:&nbsp; <?php echo $resume->JML_TERLAMBAT; ?> </td>
              </tr>
              <tr>
                     <td class="align-left">Jam Kerja per Hari</td>
                     <td class="align-left">:&nbsp; <?php echo $resume->JAM_KERJA_PER_HARI; ?> </td>
              </tr>
              <tr>
                     <td class="align-left">Total Pulang Cepat</td>
                     <td class="align-left">:&nbsp; <?php echo $resume->JML_PULANG_CEPAT; ?> </td>
              </tr>
              <tr>
                     <td class="align-left">Konversi Alpa</td>
                     <td class="align-left">:&nbsp; <?php echo $resume->ALPA_TEXT; ?> </td>
              </tr>
       </tbody>
</table>
<br>
<span>Keterangan:</span>
<table style="text-align: left">
       <tr>
              <td style="width: 45px;">S: Sakit</td>
              <td style="width: 40px;">I: Ijin</td>
              <td style="width: 45px;">A: Alpha</td>
              <td style="width: 40px;">C: Cuti</td>
              <td style="width: 205px;">Lain: Status Ketidakhadiran Lainnya</td>
              <td style="width: 85px;">P: Pulang Cepat</td>
              <td style="width: 125px;">L: Datang Terlambat</td>
       </tr>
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
              <td><div style="border: 1px solid #000;"><?php echo $dataLaporan[0]->TPK_IS_VERIF; ?></div></td>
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
$pdf->Output('laporan_daftar_hadir_pegawai_' . $dataLaporan[0]->MPG_NAMA . '_' . $currentTime, 'I');