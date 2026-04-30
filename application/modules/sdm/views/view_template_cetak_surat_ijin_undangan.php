<?php

$dataRS = getDataRS();

$tgl_cetak = date("Y/m/d");

?>

<style>
    .no {
        width: 5%;
        text-align: center;
        border-left-style: solid;
        border-top-style: solid;
        border-right-style: solid;
        border-bottom-style: solid;
    }
    .no2 {
        width: 5%;
    }
    .bold {
        text-align: left;
        font-weight: bold;
    }
    .nama {
        width: 19%;
        border-left-style: solid;
        border-top-style: solid;
        border-right-style: solid;
        border-bottom-style: solid;
    }
    .namax {
        width: 14%;
        border-left-style: solid;
        border-top-style: solid;
        border-right-style: solid;
        border-bottom-style: solid;
    }
    .nip2 {
        width: 21%;
        border-left-style: solid;
        border-top-style: solid;
        border-right-style: solid;
        border-bottom-style: solid;
    }
    .bates {
        width: 10%;
    }
    .bates2 {
        width: 80%;
    }
    .nip {
        width: 20%;
    }
    
    .nip3 {
        width: 25%;
        border-left-style: solid;
        border-top-style: solid;
        border-right-style: solid;
        border-bottom-style: solid;
    }
    .satuan-kerja {
        width: 35%;
        border-left-style: solid;
        border-top-style: solid;
        border-right-style: solid;
        border-bottom-style: solid;
    }
    .no-left {
        width: 3%;
    }
    .cellLabelPasien {
        width: 100px !important;
    }

    .cellDataPasien {
        width: 240px !important;
    }

    .cellTitikDua {
        width: 10px;
    }

    .bottomBorder {
        border-bottom-style: solid;
    }

    .bottomBorderDouble {
        border-bottom-style: double;
    }

    .cellBorder {
        border-left-style: solid;
        border-top-style: solid;
        border-right-style: solid;
        border-bottom-style: solid;
    }
/*
    .bold {
        font-weight: bold;
    }
*/
    .center {
        text-align: center;
    }

    .left {
        text-align: left;
    }

    .right {
        text-align: right;
    }

    .colomntepi {
        width: 30px;
    }
</style>


<?php

if ($dataSuratTugas['tujuan'] == null){
    echo 'tujuan kosong, harap di isi dolo';
}
else{
    // var_dump($dataSuratTugas); die();


    if($revisiTanggal=='1') {
?>
<table width="100%" cellpadding="1" border="0">
    <thead>
    <tr>
        <td colspan="8">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="8">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="8">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="8">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="8">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="8">&nbsp;</td>
    </tr>
    <tr>
        <?php $tglSuratTugas = explode(' ', $dataSuratTugas['tanggal_surat_tugas_text']) ?>
        <td class="colomntepi"></td>
        <td style="width: 80px;">Nomor</td>
        <td colspan="3" style="text-align: left; width: 340px;">
        : <?php echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataSuratTugas['no_surat_tugas'])); ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;/<?php echo date('Y'); ?></td>
        <td colspan="2" style="text-align: right; width: 150px;"><span style="color:blue">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> <?php echo $tglSuratTugas[1].' '.$tglSuratTugas[4];?></td>
        <td class="colomntepi"></td>
    </tr>
    <tr>
        <td class="colomntepi"></td>
        <td>Hal</td>
        <td colspan="3" style="text-align: left">
        : Pemberian Ijin</td>
        <td colspan="2" style="text-align: right"></td>
        <td class="colomntepi"></td>
    </tr>
    <tr>
        <td class="colomntepi"></td>
        <td colspan="6">&nbsp;</td>
        <td class="colomntepi"></td>
    </tr>
    <tr>
        <td class="colomntepi"></td>
        <td colspan="6">&nbsp;</td>
        <td class="colomntepi"></td>
    </tr>
    <tr>
        <td class="colomntepi"></td>
        <td colspan="6">&nbsp;</td>
        <td class="colomntepi"></td>
    </tr>
    <tr>
        <td class="colomntepi"></td>
        <td colspan="6"><?php
            echo 'Yth. ';
            echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataSuratTugas['tujuan'])) . '<br>';
            ?>
        </td>
        <td class="colomntepi"></td>
    </tr>
    <tr>
        <td class="colomntepi"></td>
        <td colspan="6">&nbsp;</td>
        <td class="colomntepi"></td>
    </tr>
    <tr>
        <td class="colomntepi"></td>
        <td colspan="6">&nbsp;</td>
        <td class="colomntepi"></td>
    </tr>
    <tr>
        <td class="colomntepi"></td>
        <td colspan="6" style="text-align: justify;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <?php
            echo 'Sehubungan dengan surat '. $dataSuratTugas['asal_surat_undangan'] .' nomor : ';
            echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataSuratTugas['no_surat_undangan']));
            echo ' tanggal ';
            echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataSuratTugas['tanggal_surat_undangan_text']));
            echo ' dengan ini disampaikan bahwa Direksi ' . RS_NAMA . ' mengijinkan : ';
            ?>
        </td>
        <td class="colomntepi"></td>
    </tr>
    <tr>
        <td class="colomntepi"></td>
        <td colspan="6"></td>
        <td class="colomntepi"></td>
    </tr>
    <?php
    if (count($dataPegawai->result_array()) > 1) {
        ?>
       <tr>
            <td class="colomntepi"></td>
            <td></td>
            <td colspan="1"></td>
            <td colspan="4">&nbsp;<b>(Nama, NIP, dan Jabatan Terlampir)</b></td>
            <td class="colomntepi"></td>
        </tr>
        <?php
    } else {
        $val = $dataPegawai->row_array();
        ?>
        <tr>
            <td class="colomntepi"></td>
            <td></td>
            <td colspan="1">nama</td>
            <td colspan="4">&nbsp;: <b><?php echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $val['nama'])); ?></b></td>
            <td class="colomntepi"></td>
        </tr>
        <tr>
            <td class="colomntepi"></td>
            <td></td>
            <td colspan="1">NIP</td>
            <td colspan="4">&nbsp;: <b><?php echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $val['nip'])); ?></b></td>
            <td class="colomntepi"></td>
        </tr>
        <tr>
            <td class="colomntepi"></td>
            <td></td>
            <td colspan="1">pangkat/golongan</td>
            <td colspan="4">&nbsp;: <b><?php echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $val['jenis_tenaga_kerja']));?></b></td>
            <td class="colomntepi"></td>
        </tr>
        <?php
    }
    ?>
        <tr>
            <td class="colomntepi"></td>
            <td colspan="6"></td>
            <td class="colomntepi"></td>
        </tr>
        <tr>
            <td class="colomntepi"></td>
            <td colspan="6" style="text-align: justify;">
                <?php
                    echo "<br>";
                    echo 'Untuk menghadiri acara ';
                    echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataSuratTugas['perihal_surat_tugas']));
                    echo ' pada tanggal ';
                    echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataSuratTugas['tanggal_mulai_selesai_undangan']));
                    echo ' di ';
                    echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataSuratTugas['lokasi']));
                    echo '.';
                    if ($dataSuratTugas['alokasiBiaya']!='6') {                      
                        echo "<br>";
                        echo 'Setelah kegiatan untuk menyusun laporan dan dilampiri surat ijin ke Unit Gratifikasi ' . RS_NAMA . '(Bagian SDM) paling lambat 7 hari kerja terhitung sejak sponsorship diterima. ';
                    }
                    else{
                        echo '';
                    }
                ?>
            </td>
            <td class="colomntepi"></td>
        </tr>
        <tr>
            <td class="colomntepi"></td>
            <td colspan="6"></td>
            <td class="colomntepi"></td>
        </tr>
        <tr>
            <td class="colomntepi"></td>
            <td colspan="6" style="text-align: justify;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <?php
                echo 'Atas perhatian dan kerja sama yang baik kami ucapkan terimakasih';
                ?>
            </td>
            <td class="colomntepi"></td>
        </tr>
        <tr>
            <td class="colomntepi"></td>
            <td colspan="6"></td>
            <td class="colomntepi"></td>
        </tr>
            <?php $tglCetak = explode(' ', dateIndonesiaLable(date("d-m-Y"))) ?>
        <tr>
            <td class="colomntepi"></td>
            <td colspan="3"></td>
            <td colspan="3" class="left"><span style="color:blue">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> <?php echo $tglCetak[1].' '.$tglCetak[2];?></td>
            <td class="colomntepi"></td>
        </tr>
        <tr>
            <td class="colomntepi"></td>
            <td colspan="3"></td>
            <?php if ($dataTandaTanganUnit['JABATAN'] != 'Direktur Utama') { ?>
            <td colspan="5" class="left"><?php echo $dataTandaTanganUnit['JABATAN']; ?>,</td>
            <?php } else {?>
            <td colspan="5" class="left"><?php echo $dataTandaTanganUnit['JABATAN']; ?>,</td>
            <?php }?>
            <!-- <td class="colomntepi"></td> -->
        </tr>
        <tr>
            <td class="colomntepi"></td>
            <td colspan="3"></td>
            <td colspan="3" class="center">
                <br/>
                <br/>
                <br/>
                <br/>
            </td>
            <td class="colomntepi"></td>
        </tr>
        <tr>
            <td class="colomntepi"></td>
            <td colspan="3"></td>
            <td colspan="3" class="left bold"><?php
                echo $dataTandaTanganUnit['NAMA_KA'] != " " ? str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataTandaTanganUnit['NAMA_KA'])) : 'dr. ENIARTI M.Sc., Sp.KJ, M.M.R.';
                ?>
            </td>
            <td class="colomntepi"></td>
        </tr>
        <tr>
            <td class="colomntepi"></td>
            <td colspan="3"></td>
            <td colspan="3" class="left"><?php
                echo '<br>NIP ';
                echo!empty($dataTandaTanganUnit['NIP']) ? str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataTandaTanganUnit['NIP'])) : '196901102001122002';
                ?>
            </td>
            <td class="colomntepi"></td>
        </tr>
        <?php
        $tt = $dataTembusanSuratTugas->num_rows();
        if ($tt > 0) {
            $cc = $dataTembusanSuratTugas->result_array();
            echo '<tr><td colspan="8"></td></tr>';
            echo '<tr>';
            echo '<td class="colomntepi"></td>';
            echo '<td colspan="6" class="left">';
            echo 'Tembusan :';
            $i = 0;
            while ($i < count($cc)) {
                echo '<br>' . ($i + 1) . '. Kepala ' . str_replace("\n", "<br/>", str_replace('<', "&lt;", $cc[$i]['unit_tembusan_text']));
                $i++;
            }
            echo '</td>';
            echo '<td class="colomntepi"></td>';
            echo '</tr>';
        }
        ?>
    </thead>
</table>
<?php
$x = 1;
if (count($dataPegawai->result_array()) > 1) {
    ?>
    <br pagebreak="true"/>
    <table width="100%" cellpadding="1" border="0">
        <thead>
            <tr>
                <td class="colomntepi"></td>
                <td style="width: 80px;"></td>
                <td colspan="3" style="text-align: center; width: 350px;">-2-</td>
                <td colspan="2" style="text-align: center; width: 72px;"> </td>
                <td style="width: 180px;"></td>
                <td class="colomntepi"></td>
            </tr>
            <tr>
                <td class="colomntepi"></td>
                <td colspan="6"></td>
                <td class="colomntepi"></td>
            </tr>
            <tr>
                <td class="colomntepi"></td>
                <td style="width: 80px;"></td>
                <td colspan="3" style="text-align: left; width: 200px;"></td>
                <td colspan="2" style="text-align: left; width: 72px;">Lampiran </td>
                <td style="width: 180px;"> : Pemberian Ijin</td>
                <td class="colomntepi"></td>
            </tr>
            <tr>
                <td class="colomntepi"></td>
                <td style="width: 80px;"></td>
                <td colspan="3" style="text-align: left; width: 200px;"></td>
                <td colspan="2" style="text-align: left; width: 72px;">Tanggal </td>
                <td style="width: 180px;"> : <?php  echo $dataSuratTugas['tanggal_surat_tugas_text']; ?></td>
                <td class="colomntepi"></td>
            </tr>
            <tr>
                <td class="colomntepi"></td>
                <td style="width: 80px;"></td>
                <td colspan="3" style="text-align: left; width: 200px;"></td>
                <td colspan="2" style="text-align: left; width: 72px;">Nomor </td>
                <td style="width: 180px;"> : <?php echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataSuratTugas['no_surat_tugas'])); ?></td>
                <td class="colomntepi"></td>
            </tr>
            <tr>
                <td class="colomntepi"></td>
                <td colspan="6"></td>
                <td class="colomntepi"></td>
            </tr>
            <tr>
                <td class="colomntepi"></td>
                <td colspan="3" style="text-align: center; width: 540px;">Daftar Pejabat/Pegawai Yang Ditugaskan</td>
                <td class="colomntepi"></td>
            </tr>
            <tr>
                <td class="colomntepi"></td>
                <td colspan="6"></td>
                <td class="colomntepi"></td>
            </tr>
        </thead>
    </table>

    <table width="100%" cellpadding="2" border="0">
        <thead>
            <tr>
                <th class="no2"></th>
                <th class="no">No.</th>
                <th class="nama">Nama</th>
                <th class="nip2">NIP</th>
                <th class="namax">Golongan</th>
                <th class="nama">Jabatan</th>
                <th class="nama">Satuan Kerja</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $html3 = '';
            $no = 1;
            $x = 3;
            foreach ($dataPegawai->result_array() as $val) {
                $html3 .= '<tr>' .
                '<td class="no2"></td>' .
                '<td class="no">' . $no++ . '</td>' .
                '<td class="nama">' . $val['nama'] . '</td>' .
                '<td class="nip2">' . $val['nip'] . '</td>' .
                '<td class="namax">' . $val['golongan_pegawai'] . '</td>' .
                '<td class="nama">' . $val['jenis_tenaga_kerja'] . '</td>' .
                '<td class="nama">' . $val['satuan_kerja'] . '</td>' .
                '</tr>';
                if($no%10==0){
                    $html3.='</tbody>
                    </table><br pagebreak="true"/>
                    <table width="100%" cellpadding="1" border="0">
                    <thead>
                    <tr>
                    <td class="colomntepi"></td>
                    <td style="width: 80px;"></td>
                    <td colspan="3" style="text-align: center; width: 350px;">3</td>
                    <td colspan="2" style="text-align: center; width: 72px;"> </td>
                    <td style="width: 180px;"></td>
                    <td class="colomntepi"></td>
                    </tr>
                    <tr>
                    <td class="colomntepi"></td>
                    <td colspan="6"></td>
                    <td class="colomntepi"></td>
                    </tr>
                    </thead>
                    </table>
                    <table width="100%" cellpadding="2" border="0">
                    <thead>
                    <tr>
                    <th class="no2"></th>
                    <th class="no">No.</th>
                    <th class="nama">Nama</th>
                    <th class="nip2">NIP</th>
                    <th class="namax">Golongan</th>
                    <th class="nama">Jabatan</th>
                    <th class="nama">Satuan Kerja</th>
                    </tr>
                    </thead>';
                }
            }
            echo $html3;
            ?>
        </tbody>
    </table>
    <table width="100%" cellpadding="1" border="0" height="100">
        <thead>
            <tr>
                <td class="colomntepi"></td>
                <td colspan="3"></td>
                <?php if ($dataTandaTanganUnit['JABATAN'] != 'Direktur Utama') { ?>
                <td colspan="3" class="center"><?php echo $dataTandaTanganUnit['JABATAN']; ?>,</td>
                <?php } else {?>
                <td colspan="3" class="center">Direktur Utama</td>
                <?php }?>
            </tr>
            <tr>
                <td class="colomntepi"></td>
                <td colspan="3"></td>
                <td colspan="3" class="center"></td>
            </tr>
            <tr>
                <td class="colomntepi"></td>
                <td colspan="3"></td>
                <td colspan="3" class="left bold"><?php echo $dataTandaTanganUnit['NAMA_KA'] != " " ? str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataTandaTanganUnit['NAMA_KA'])) : 'dr. ENIARTI M.Sc., Sp.KJ, M.M.R.';?></td>
            </tr>
            <tr>
                <td class="colomntepi"></td>
                <td colspan="3"></td>
                <td colspan="3" class="left"><?php echo '<br>NIP ';echo!empty($dataTandaTanganUnit['NIP']) ? str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataTandaTanganUnit['NIP'])) : '196901102001122002';?></td>
            </tr>
        </thead>
    </table>
<?php }} else{
?>























<table width="100%" cellpadding="1" border="0">
    <thead>
    <tr>
        <td colspan="8">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="8">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="8">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="8">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="8">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="8">&nbsp;</td>
    </tr>
    <tr>
        <?php $tglSuratTugas = explode(' ', $dataSuratTugas['tanggal_surat_tugas_text']) ?>
        <td class="colomntepi"></td>
        <td style="width: 80px;">Nomor</td>
        <td colspan="3" style="text-align: left; width: 340px;">
        : <?php echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataSuratTugas['no_surat_tugas'])); ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;/<?php echo date('Y'); ?></td>
        <td colspan="2" style="text-align: right; width: 150px;"><span style="color:blue">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> <?php echo $tglSuratTugas[1].' '.$tglSuratTugas[4];?></td>
        <td class="colomntepi"></td>
    </tr>
    <tr>
        <td class="colomntepi"></td>
        <td>Hal</td>
        <td colspan="3" style="text-align: left">
        : Pemberian Ijin</td>
        <td colspan="2" style="text-align: right"></td>
        <td class="colomntepi"></td>
    </tr>
    <tr>
        <td class="colomntepi"></td>
        <td colspan="6">&nbsp;</td>
        <td class="colomntepi"></td>
    </tr>
    <tr>
        <td class="colomntepi"></td>
        <td colspan="6">&nbsp;</td>
        <td class="colomntepi"></td>
    </tr>
    <tr>
        <td class="colomntepi"></td>
        <td colspan="6">&nbsp;</td>
        <td class="colomntepi"></td>
    </tr>
    <tr>
        <td class="colomntepi"></td>
        <td colspan="6"><?php
            echo 'Yth. ';
            echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataSuratTugas['tujuan'])) . '<br>';
            ?>
        </td>
        <td class="colomntepi"></td>
    </tr>
    <tr>
        <td class="colomntepi"></td>
        <td colspan="6">&nbsp;</td>
        <td class="colomntepi"></td>
    </tr>
    <tr>
        <td class="colomntepi"></td>
        <td colspan="6">&nbsp;</td>
        <td class="colomntepi"></td>
    </tr>
    <tr>
        <td class="colomntepi"></td>
        <td colspan="6" style="text-align: justify;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <?php
            echo 'Sehubungan dengan surat '. $dataSuratTugas['asal_surat_undangan'] .' nomor : ';
            echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataSuratTugas['no_surat_undangan']));
            echo ' tanggal ';
            echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataSuratTugas['tanggal_surat_undangan_text']));
            echo ' dengan ini disampaikan bahwa Direksi RSUP ' . RS_NAMA . ' mengizinkan : ';
            ?>
        </td>
        <td class="colomntepi"></td>
    </tr>
    <tr>
        <td class="colomntepi"></td>
        <td colspan="6"></td>
        <td class="colomntepi"></td>
    </tr>
    <?php
    if (count($dataPegawai->result_array()) > 1) {
        ?>
       <tr>
            <td class="colomntepi"></td>
            <td></td>
            <td colspan="1"></td>
            <td colspan="4">&nbsp;<b>(Nama dan NIP Terlampir)</b></td>
            <td class="colomntepi"></td>
        </tr>
        <?php
    } else {
        $val = $dataPegawai->row_array();
        ?>
        <tr>
            <td class="colomntepi"></td>
            <td></td>
            <td colspan="1">nama</td>
            <td colspan="4">&nbsp;: <b><?php echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $val['nama'])); ?></b></td>
            <td class="colomntepi"></td>
        </tr>
        <tr>
            <td class="colomntepi"></td>
            <td></td>
            <td colspan="1">NIP</td>
            <td colspan="4">&nbsp;: <b><?php echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $val['nip'])); ?></b></td>
            <td class="colomntepi"></td>
        </tr>
        <tr>
            <td class="colomntepi"></td>
            <td></td>
            <td colspan="1">pangkat/golongan</td>
            <td colspan="4">&nbsp;: <b><?php echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $val['jenis_tenaga_kerja']));?></b></td>
            <td class="colomntepi"></td>
        </tr>
        <?php
    }
    ?>
        <tr>
            <td class="colomntepi"></td>
            <td colspan="6"></td>
            <td class="colomntepi"></td>
        </tr>
        <tr>
            <td class="colomntepi"></td>
            <td colspan="6" style="text-align: justify;">
                <?php
                    $val3 = $dataPegawai->row_array();
                    echo "<br>";
                    echo 'Untuk menghadiri acara ';
                    echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataSuratTugas['perihal_surat_tugas']));
                    echo ' yang awalnya pada tanggal ';
                    echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataSuratTugas['tanggal_mulai_selesai_undangan']));
                    echo ' selesai pada tanggal ';
                    echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataSuratTugas['tanggalPerubahan']));
                    echo ' di ';
                    echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataSuratTugas['lokasi']));
                    echo '.';
                    if ($dataSuratTugas['alokasiBiaya']!='6') {                      
                        echo "<br>";
                        echo 'Setelah kegiatan untuk menyusun laporan dan dilampiri surat ijin ke Unit Gratifikasi ' . RS_NAMA . ' (Bagian SDM) paling lambat 7 hari kerja terhitung sejak sponsorship diterima. ';
                    }
                    else{
                        echo '';
                    }
                ?>
            </td>
            <td class="colomntepi"></td>
        </tr>
        <tr>
            <td class="colomntepi"></td>
            <td colspan="6"></td>
            <td class="colomntepi"></td>
        </tr>
        <tr>
            <td class="colomntepi"></td>
            <td colspan="6" style="text-align: justify;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <?php
                echo 'Atas perhatian dan kerja sama yang baik kami ucapkan terimakasih';
                ?>
            </td>
            <td class="colomntepi"></td>
        </tr>
        <tr>
            <td class="colomntepi"></td>
            <td colspan="6"></td>
            <td class="colomntepi"></td>
        </tr>
            <?php $tglCetak = explode(' ', dateIndonesiaLable(date("d-m-Y"))) ?>
        <tr>
            <td class="colomntepi"></td>
            <td colspan="3"></td>
            <td colspan="3" class="left"><span style="color:blue">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> <?php echo $tglCetak[1].' '.$tglCetak[2];?></td>
            <td class="colomntepi"></td>
        </tr>
        <tr>
            <td class="colomntepi"></td>
            <td colspan="3"></td>
            <?php if ($dataTandaTanganUnit['JABATAN'] != 'Direktur Utama') { ?>
            <td colspan="5" class="left"><?php echo $dataTandaTanganUnit['JABATAN']; ?>,</td>
            <?php } else {?>
            <td colspan="5" class="left"><?php echo $dataTandaTanganUnit['JABATAN']; ?>,</td>
            <?php }?>
            <!-- <td class="colomntepi"></td> -->
        </tr>
        <tr>
            <td class="colomntepi"></td>
            <td colspan="3"></td>
            <td colspan="3" class="center">
                <br/>
                <br/>
                <br/>
                <br/>
            </td>
            <td class="colomntepi"></td>
        </tr>
        <tr>
            <td class="colomntepi"></td>
            <td colspan="3"></td>
            <td colspan="3" class="left bold"><?php
                echo $dataTandaTanganUnit['NAMA_KA'] != " " ? str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataTandaTanganUnit['NAMA_KA'])) : 'dr. ENIARTI M.Sc., Sp.KJ, M.M.R.';
                ?>
            </td>
            <td class="colomntepi"></td>
        </tr>
        <tr>
            <td class="colomntepi"></td>
            <td colspan="3"></td>
            <td colspan="3" class="left"><?php
                echo '<br>NIP ';
                echo!empty($dataTandaTanganUnit['NIP']) ? str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataTandaTanganUnit['NIP'])) : '196901102001122002';
                ?>
            </td>
            <td class="colomntepi"></td>
        </tr>
        <?php
        $tt = $dataTembusanSuratTugas->num_rows();
        if ($tt > 0) {
            $cc = $dataTembusanSuratTugas->result_array();
            echo '<tr><td colspan="8"></td></tr>';
            echo '<tr>';
            echo '<td class="colomntepi"></td>';
            echo '<td colspan="6" class="left">';
            echo 'Tembusan :';
            $i = 0;
            while ($i < count($cc)) {
                echo '<br>' . ($i + 1) . '. Kepala ' . str_replace("\n", "<br/>", str_replace('<', "&lt;", $cc[$i]['unit_tembusan_text']));
                $i++;
            }
            echo '</td>';
            echo '<td class="colomntepi"></td>';
            echo '</tr>';
        }
        ?>
    </thead>
</table>
<?php
$x = 1;
if (count($dataPegawai->result_array()) > 1) {
    ?>
    <br pagebreak="true"/>
    <table width="100%" cellpadding="1" border="0">
        <thead>
            <tr>
                <td class="colomntepi"></td>
                <td style="width: 80px;"></td>
                <td colspan="3" style="text-align: center; width: 350px;">-2-</td>
                <td colspan="2" style="text-align: center; width: 72px;"> </td>
                <td style="width: 180px;"></td>
                <td class="colomntepi"></td>
            </tr>
            <tr>
                <td class="colomntepi"></td>
                <td colspan="6"></td>
                <td class="colomntepi"></td>
            </tr>
            <tr>
                <td class="colomntepi"></td>
                <td style="width: 80px;"></td>
                <td colspan="3" style="text-align: left; width: 200px;"></td>
                <td colspan="2" style="text-align: left; width: 72px;">Lampiran </td>
                <td style="width: 180px;"> : Pemberian Ijin</td>
                <td class="colomntepi"></td>
            </tr>
            <tr>
                <td class="colomntepi"></td>
                <td style="width: 80px;"></td>
                <td colspan="3" style="text-align: left; width: 200px;"></td>
                <td colspan="2" style="text-align: left; width: 72px;">Tanggal </td>
                <td style="width: 180px;"> : <?php  echo $dataSuratTugas['tanggal_surat_tugas_text']; ?></td>
                <td class="colomntepi"></td>
            </tr>
            <tr>
                <td class="colomntepi"></td>
                <td style="width: 80px;"></td>
                <td colspan="3" style="text-align: left; width: 200px;"></td>
                <td colspan="2" style="text-align: left; width: 72px;">Nomor </td>
                <td style="width: 180px;"> : <?php echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataSuratTugas['no_surat_tugas'])); ?></td>
                <td class="colomntepi"></td>
            </tr>
            <tr>
                <td class="colomntepi"></td>
                <td colspan="6"></td>
                <td class="colomntepi"></td>
            </tr>
            <tr>
                <td class="colomntepi"></td>
                <td colspan="3" style="text-align: center; width: 540px;">Daftar Pejabat/Pegawai Yang Ditugaskan</td>
                <td class="colomntepi"></td>
            </tr>
            <tr>
                <td class="colomntepi"></td>
                <td colspan="6"></td>
                <td class="colomntepi"></td>
            </tr>
        </thead>
    </table>

    <table width="100%" cellpadding="2" border="0">
        <thead>
            <tr>
                <th class="no2"></th>
                <th class="no">No.</th>
                <th class="nama">Nama</th>
                <th class="nip2">NIP</th>
                <th class="namax">Golongan</th>
                <th class="nama">Jabatan</th>
                <th class="nama">Satuan Kerja</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $html3 = '';
            $no = 1;
            $x = 3;
            foreach ($dataPegawai->result_array() as $val) {
                $html3 .= '<tr>' .
                '<td class="no2"></td>' .
                '<td class="no">' . $no++ . '</td>' .
                '<td class="nama">' . $val['nama'] . '</td>' .
                '<td class="nip2">' . $val['nip'] . '</td>' .
                '<td class="namax">' . $val['golongan_pegawai'] . '</td>' .
                '<td class="nama">' . $val['jenis_tenaga_kerja'] . '</td>' .
                '<td class="nama">' . $val['satuan_kerja'] . '</td>' .
                '</tr>';
                if($no%10==0){
                    $html3.='</tbody>
                    </table><br pagebreak="true"/>
                    <table width="100%" cellpadding="1" border="0">
                    <thead>
                    <tr>
                    <td class="colomntepi"></td>
                    <td style="width: 80px;"></td>
                    <td colspan="3" style="text-align: center; width: 350px;">3</td>
                    <td colspan="2" style="text-align: center; width: 72px;"> </td>
                    <td style="width: 180px;"></td>
                    <td class="colomntepi"></td>
                    </tr>
                    <tr>
                    <td class="colomntepi"></td>
                    <td colspan="6"></td>
                    <td class="colomntepi"></td>
                    </tr>
                    </thead>
                    </table>
                    <table width="100%" cellpadding="2" border="0">
                    <thead>
                    <tr>
                    <th class="no2"></th>
                    <th class="no">No.</th>
                    <th class="nama">Nama</th>
                    <th class="nip2">NIP</th>
                    <th class="namax">Golongan</th>
                    <th class="nama">Jabatan</th>
                    <th class="nama">Satuan Kerja</th>
                    </tr>
                    </thead>';
                }
            }
            echo $html3;
            ?>
        </tbody>
    </table>
    <table width="100%" cellpadding="1" border="0" height="100">
        <thead>
            <tr>
                <td class="colomntepi"></td>
                <td colspan="3"></td>
                <?php if ($dataTandaTanganUnit['JABATAN'] != 'Direktur Utama') { ?>
                <td colspan="3" class="center"><?php echo $dataTandaTanganUnit['JABATAN']; ?>,</td>
                <?php } else {?>
                <td colspan="3" class="center">Direktur Utama</td>
                <?php }?>
            </tr>
            <tr>
                <td class="colomntepi"></td>
                <td colspan="3"></td>
                <td colspan="3" class="center"></td>
            </tr>
            <tr>
                <td class="colomntepi"></td>
                <td colspan="3"></td>
                <td colspan="3" class="left bold"><?php echo $dataTandaTanganUnit['NAMA_KA'] != " " ? str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataTandaTanganUnit['NAMA_KA'])) : 'dr. ENIARTI M.Sc., Sp.KJ, M.M.R.';?></td>
            </tr>
            <tr>
                <td class="colomntepi"></td>
                <td colspan="3"></td>
                <td colspan="3" class="left"><?php echo '<br>NIP ';echo!empty($dataTandaTanganUnit['NIP']) ? str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataTandaTanganUnit['NIP'])) : '196901102001122002';?></td>
            </tr>
        </thead>
    </table>
<?php }}}
?>