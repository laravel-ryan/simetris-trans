<?php

// $dataRS = getDataRS();

$tgl_cetak = date("Y/m/d");

?>

<style>
    .head {
        text-align: center;
        font-weight: bold;
    }
    .bold {
        text-align: left;
        font-weight: bold;
    }

    .head-no-bold {
        text-align: center;
    }

    .number {
        text-align: center;
    }

    .currency {
        text-align: right;
    }

    .table th {
        vertical-align: middle;
        text-align: center;
        font-weight: bold;
    }

    .span5 {
        width: 41.667%;
    }

    .span6 {
        width: 50%;
    }

    .span7 {
        width: 58.333%;
    }

    p::first-letter {
        color: #ff0000;
        font-size: xx-large;
        margin-left: 28px
    }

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
</style>
<?php  if($revisiTanggal=='1') {?>
<div>
    <br>
    <br>
    <br>
    <br>
    <p class="head">SURAT TUGAS</p>
    <?php if($dataPelatihan['noSurat']=='-'){
        ?><p class="head-no-bold">NOMOR : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
        <?php
    } else{?>
    <p class="head-no-bold">NOMOR : <?php echo $dataPelatihan['noSurat']; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;/<?php echo date('Y'); ?></p>
    <?php
    }
    ?>
    <br>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sehubungan dengan surat <?php echo $dataPelatihan['penyelenggara'] ?> nomor: <?php echo $dataSuratTugas['no_surat_undangan']; ?> tanggal <?php echo $dataSuratTugas['tanggal_surat_undangan_text'] ?>, dengan ini kami menugaskan kepada:
    <br>
    <?php
    $html = $html2 = $html7 = '';
    if (count($dataPegawai->result_array()) > 1) {
        ?>
        <table class="table" border="0">
            <tbody>
                <br>
                <br>
                <?php
                $html .= '<tr>' . '<td colspan="1" style="width: 270px;"></td>' . '<td colspan="4" style="width: 400px;">&nbsp; daftar nama terlampir</td>' . '</tr>';
                echo $html;
                ?>
            </tbody>
        </table>
        <?php
    } else {
        ?>
        <table class="table" border="0" cellpadding="2" style="width: 100%;">
            <tbody>
                <?php
                $val = $dataPegawai->row_array();
                $html .= '<tr>' .
                '<td class="nip"></td><td class="nip">nama</td><td>: ' . $val['pengganti'] . '</td>' .
                '</tr>' .
                '<tr>' .
                '<td class="nip"></td><td class="nip">NIP</td><td>: ' . $val['nip'] . '</td>' .
                '</tr>' .
                '<tr>' .
                '<td class="nip"></td><td class="nip">pangkat/golongan</td><td>: ' . $val['golongan_pegawai'] . '</td>' .
                '</tr>' .
                '<tr>' .
                '<td class="nip"></td><td class="nip">satuan kerja</td><td>: ' . $val['satuan_kerja'] . '</td>' .
                '</tr>';

                echo $html;

                ?>
            </tbody>
        </table>
        <?php
    }
    ?>

    <?php
    if ($rekamKehadiran == 1) {
        ?>
        <table class="table" border="0">
            <tbody>
                <br>
                <br>
                <?php
                $xxx = '';
                if($dataPelatihan['lokasi']){
                    $xxx = ', di '.$dataPelatihan['lokasi'] .'';
                }
                $html2 .= '<tr>' .
                '<td class="bates">Untuk: </td><td class="no2">1. </td><td class="bates2">Mengikuti ' . $dataPelatihan['namaPelatihan'] . ''.$x.';</td>' .
                '</tr>' .
                '<tr>' .
                '<td class="bates"></td><td class="no2">2. </td><td class="bates2">Melaksanakan tugas tersebut dengan seksama dan penuh tanggung jawab;</td>' .
                '</tr>' .
                '<tr>' .
                '<td class="bates"></td><td class="no2">3. </td><td class="bates2">Melaporkan hasil kegiatan secara tertulis kepada atasan;</td>' .
                '</tr>' .
                '<tr>' .
                '<td class="bates"></td><td class="no2">4. </td><td class="bates2">Surat Tugas ini berlaku pada tanggal ' . $dataPelatihan['tanggal_mulai_selesai_latih'] . ';</td>' .
                '</tr>' .
                '<tr>' .
                '<td class="bates"></td><td class="no2">5. </td><td class="bates2">Tetap melakukan rekam kehadiran pada tanggal tersebut</td>' .
                '</tr>';

                echo $html2;

                ?>
            </tbody>
        </table>
        <br>
        <br>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Agar yang bersangkutan melaksanakan tugas dengan baik dan penuh tanggung jawab.
        <?php
    } else {
        ?>
        <table class="table" border="0">
            <tbody>
                <br>
                <br>
                <?php
                $html2 .= '<tr>' .
                '<td class="bates">Untuk: </td><td class="no2">1. </td><td class="bates2">Mengikuti ' . $dataPelatihan['namaPelatihan'] . ', di '.$dataPelatihan['lokasi'] .';</td>' .
                '</tr>' .
                '<tr>' .
                '<td class="bates"></td><td class="no2">2. </td><td class="bates2">Melaksanakan tugas tersebut dengan seksama dan penuh tanggung jawab;</td>' .
                '</tr>' .
                '<tr>' .
                '<td class="bates"></td><td class="no2">3. </td><td class="bates2">Melaporkan hasil kegiatan secara tertulis kepada atasan;</td>' .
                '</tr>' .
                '<tr>' .
                '<td class="bates"></td><td class="no2">4. </td><td class="bates2">Surat Tugas ini berlaku pada tanggal ' . $dataPelatihan['tanggal_mulai_selesai_latih'] . ';</td>' .
                '</tr>' .
                '<tr>' .
                '<td class="bates"></td><td class="no2">5. </td><td class="bates2">Tidak melakukan rekam kehadiran pada tanggal tersebut</td>' .
                '</tr>';

                echo $html2;

                ?>
            </tbody>
        </table>
        <br>
        <br>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Agar yang bersangkutan melaksanakan tugas dengan baik dan penuh tanggung jawab.
        <?php
    }
    ?>
    <br>

    <div>
        <table width="100%" class="table">
            <tbody>
                <tr>
                    <td class="span7">&nbsp;</td>
                    <td class="span4">
                        <table width="90%" class="table" border="0">
                            <tbody>
                                <?php if ($isDarwito == '01') { ?>
                                <tr>
                                    <td><?php echo $dataSuratTugas['tanggal_surat_tugas_text']; ?></td>
                                </tr>
                                <tr>
                                    <td>a.n. Sekretaris Direktorat Jendral Pelayanan Kesehatan</td>
                                </tr>
                                <tr>
                                    <td>Direktur Utama</td>
                                </tr>
                                <tr>
                                    <td><br><br><br><br></td>
                                </tr>
                                <tr>
                                    <td>dr. Eniarti M.Sc., Sp.KJ, M.M.R.</td>
                                </tr>
                                <tr>
                                    <td>NIP 196901102001122002 </td>
                                </tr>
                                <?php } else { ?>
                                <tr>
                                    <td><?php echo $dataSuratTugas['tanggal_surat_tugas_text']; ?></td>
                                </tr>
                                <?php if ($dataTandaTanganUnit['JABATAN'] != 'Direktur Utama') { ?>
                                <tr>
                                    <td></td>
                                </tr>
                                <?php } ?>
                                <tr>
                                    <td><?php echo $dataTandaTanganUnit['JABATAN']; ?>,</td>
                                </tr>
                                <tr>
                                    <td><br><br><br><br></td>
                                </tr>
                                <tr>
                                    <td class="bold"><?php echo $dataTandaTanganUnit['NAMA_KA']; ?></td>
                                </tr>
                                <tr>
                                    <td>NIP <?php echo $dataTandaTanganUnit['NIP']; ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <?php 

    $tt = $dataTembusanSuratTugas->num_rows();
    // print_r($tt); die();
    if ($tt > 0) { ?>
    <div>
        <table class="table" border="0">
            <tbody>
                <br>
                <br>
                <?php
                $html7 .= 'Tembusan';
                echo $html7;
                $cc = $dataTembusanSuratTugas->result_array();
                $i = 0;
                while ($i < count($cc)) {
                    echo '<br>' . ($i + 1) . '. Kepala ' . str_replace("\n", "<br/>", str_replace('<', "&lt;", $cc[$i]['unit_tembusan_text']));
                    $i++;
                }
            }
            else{?>
                <div>
        <table class="table" border="0">
            <tbody>
                <br>
                <br>
                <?php
            }
            ?>
            </tbody>
        </table>
    </div>
</div>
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
                <td colspan="3" style="text-align: left; width: 200px;"></td>
                <td colspan="2" style="text-align: left; width: 72px;">Lampiran </td>
                <td style="width: 180px;"> : <?php echo $x; ?></td>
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
                <td style="width: 180px;"> : <?php echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataPelatihan['noSurat'])); ?></td>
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
            foreach ($dataPegawai->result_array() as $val) {
                $html3 .= '<tr>' .
                    '<td class="no2"></td>' .
                    '<td class="no">' . $no++ . '</td>' .
                    '<td class="nama">' . $val['pengganti'] . '</td>' .
                    '<td class="nip2">' . $val['nip'] . '</td>' .
                    '<td class="namax">' . $val['golongan_pegawai'] . '</td>' .
                    '<td class="nama">' . $val['jenis_tenaga_kerja'] . '</td>' .
                    '<td class="nama">' . $val['satuan_kerja'] . '</td>' .
                    '</tr>';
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
                <td colspan="3" class="center">a.n Direktur Utama<br>&nbsp;<?php echo $dataTandaTanganUnit['JABATAN']; ?></td>
                <?php } else {?>
                <td colspan="3" class="center">Direktur Utama</td>
                <?php }?>
                <td class="colomntepi"></td>
            </tr>
            <tr>
                <td class="colomntepi"></td>
                <td colspan="3"></td>
                <td colspan="3" class="center">
                    <br/>
                    <br/>
                </td>
                <td class="colomntepi"></td>
            </tr>
            <tr>
                <td class="colomntepi"></td>
                <td colspan="3"></td>
                <td colspan="4" class="center bold"><?php
                echo!empty($dataTandaTanganUnit['NAMA_KA']) ? str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataTandaTanganUnit['NAMA_KA'])) : '.............................................';
                echo '<br>NIP ';
                echo!empty($dataTandaTanganUnit['NIP']) ? str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataTandaTanganUnit['NIP'])) : '.....................................';
                ?>
            </td>
            <td class="colomntepi"></td>
        </tr>
    </tbody>
</table>
<br/>
<br/>
<?php } } else{ ?>

<div>
    <br>
    <br>
    <br>
    <br>
    <p class="head">SURAT TUGAS REVISI</p>
    <?php if($dataPelatihan['noSurat']=='-'){
        ?><p class="head-no-bold">NOMOR : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
        <?php
    } else{?>
    <p class="head-no-bold">NOMOR : <?php echo $dataPelatihan['noSurat']; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;/<?php echo date('Y'); ?></p>
    <?php
    }
    ?>
    <br>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sehubungan dengan surat <?php echo $dataPelatihan['penyelenggara'] ?> nomor: <?php echo $dataSuratTugas['no_surat_undangan']; ?> tanggal <?php echo $dataSuratTugas['tanggal_surat_undangan_text'] ?>, dengan ini kami menugaskan kepada:
    <br>
    <?php
    $html = $html2 = $html7 = '';
    if (count($dataPegawai->result_array()) > 1) {
        ?>
        <table class="table" border="0">
            <tbody>
                <br>
                <br>
                <?php
                $html .= '<tr>' . '<td colspan="1" style="width: 270px;"></td>' . '<td colspan="4" style="width: 400px;">&nbsp; daftar nama terlampir</td>' . '</tr>';
                echo $html;
                ?>
            </tbody>
        </table>
        <?php
    } else {
        ?>
        <table class="table" border="0" cellpadding="2" style="width: 100%;">
            <tbody>
                <?php
                $val = $dataPegawai->row_array();
                $html .= '<tr>' .
                '<td class="nip"></td><td class="nip">nama</td><td>: ' . $val['pengganti'] . '</td>' .
                '</tr>' .
                '<tr>' .
                '<td class="nip"></td><td class="nip">NIP</td><td>: ' . $val['nip'] . '</td>' .
                '</tr>' .
                '<tr>' .
                '<td class="nip"></td><td class="nip">pangkat/golongan</td><td>: ' . $val['golongan_pegawai'] . '</td>' .
                '</tr>' .
                '<tr>' .
                '<td class="nip"></td><td class="nip">satuan kerja</td><td>: ' . $val['satuan_kerja'] . '</td>' .
                '</tr>';

                echo $html;

                ?>
            </tbody>
        </table>
        <?php
    }
    ?>

    <?php
    if ($rekamKehadiran == 1) {
        ?>
        <table class="table" border="0">
            <tbody>
                <br>
                <br>
                <?php
                $xxx = '';
                if($dataPelatihan['lokasi']){
                    $xxx = ', di '.$dataPelatihan['lokasi'] .'';
                }
                $val3 = $dataPegawai->row_array();
                $html2 .= '<tr>' .
                '<td class="bates">Untuk: </td><td class="no2">1. </td><td class="bates2">Mengikuti ' . $dataPelatihan['namaPelatihan'] . ''.$x.';</td>' .
                '</tr>' .
                '<tr>' .
                '<td class="bates"></td><td class="no2">2. </td><td class="bates2">Melaksanakan tugas tersebut dengan seksama dan penuh tanggung jawab;</td>' .
                '</tr>' .
                '<tr>' .
                '<td class="bates"></td><td class="no2">3. </td><td class="bates2">Melaporkan hasil kegiatan secara tertulis kepada atasan;</td>' .
                '</tr>' .
                '<tr>' .
                '<td class="bates"></td><td class="no2">4. </td><td class="bates2">Surat Tugas yang sebelumnya berlaku pada tanggal ' . $dataPelatihan['tanggal_mulai_selesai_latih'] . ';</td>' .
                '</tr>' .
                '<tr>' .
                '<td class="bates"></td><td class="no2">4. </td><td class="bates2">Menjadi selesai tanggal ' . $val3['tanggalPerubahan'] . ';</td>' .
                '</tr>' .
                '<tr>' .
                '<td class="bates"></td><td class="no2">5. </td><td class="bates2">Tetap melakukan rekam kehadiran pada tanggal tersebut</td>' .
                '</tr>';

                echo $html2;

                ?>
            </tbody>
        </table>
        <br>
        <br>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Agar yang bersangkutan melaksanakan tugas dengan baik dan penuh tanggung jawab.
        <?php
    } else {
        ?>
        <table class="table" border="0">
            <tbody>
                <br>
                <br>
                <?php
                $html2 .= '<tr>' .
                '<td class="bates">Untuk: </td><td class="no2">1. </td><td class="bates2">Mengikuti ' . $dataPelatihan['namaPelatihan'] . ', di '.$dataPelatihan['lokasi'] .';</td>' .
                '</tr>' .
                '<tr>' .
                '<td class="bates"></td><td class="no2">2. </td><td class="bates2">Melaksanakan tugas tersebut dengan seksama dan penuh tanggung jawab;</td>' .
                '</tr>' .
                '<tr>' .
                '<td class="bates"></td><td class="no2">3. </td><td class="bates2">Melaporkan hasil kegiatan secara tertulis kepada atasan;</td>' .
                '</tr>' .
                '<tr>' .
                '<td class="bates"></td><td class="no2">4. </td><td class="bates2">Surat Tugas yang sebelumnya berlaku pada tanggal ' . $dataPelatihan['tanggal_mulai_selesai_latih'] . ';</td>' .
                '</tr>' .
                '<tr>' .
                '<td class="bates"></td><td class="no2">4. </td><td class="bates2">Menjadi selesai tanggal ' . $val3['tanggalPerubahan'] . ';</td>' .
                '</tr>' .
                '<tr>' .
                '<td class="bates"></td><td class="no2">5. </td><td class="bates2">Tidak melakukan rekam kehadiran pada tanggal tersebut</td>' .
                '</tr>';

                echo $html2;

                ?>
            </tbody>
        </table>
        <br>
        <br>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Agar yang bersangkutan melaksanakan tugas dengan baik dan penuh tanggung jawab.
        <?php
    }
    ?>
    <br>

    <div>
        <table width="100%" class="table">
            <tbody>
                <tr>
                    <td class="span7">&nbsp;</td>
                    <td class="span4">
                        <table width="90%" class="table" border="0">
                            <tbody>
                                <?php if ($isDarwito == '01') { ?>
                                <tr>
                                    <td><?php echo $dataSuratTugas['tanggal_surat_tugas_text']; ?></td>
                                </tr>
                                <tr>
                                    <td>a.n. Sekretaris Direktorat Jendral Pelayanan Kesehatan</td>
                                </tr>
                                <tr>
                                    <td>Direktur Utama</td>
                                </tr>
                                <tr>
                                    <td><br><br><br><br></td>
                                </tr>
                                <tr>
                                    <td>dr. Eniarti M.Sc., Sp.KJ, M.M.R.</td>
                                </tr>
                                <tr>
                                    <td>NIP 196901102001122002 </td>
                                </tr>
                                <?php } else { ?>
                                <tr>
                                    <td><?php echo $dataSuratTugas['tanggal_surat_tugas_text']; ?></td>
                                </tr>
                                <?php if ($dataTandaTanganUnit['JABATAN'] != 'Direktur Utama') { ?>
                                <tr>
                                    <td></td>
                                </tr>
                                <?php } ?>
                                <tr>
                                    <td><?php echo $dataTandaTanganUnit['JABATAN']; ?>,</td>
                                </tr>
                                <tr>
                                    <td><br><br><br><br></td>
                                </tr>
                                <tr>
                                    <td class="bold"><?php echo $dataTandaTanganUnit['NAMA_KA']; ?></td>
                                </tr>
                                <tr>
                                    <td>NIP <?php echo $dataTandaTanganUnit['NIP']; ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <?php 

    $tt = $dataTembusanSuratTugas->num_rows();
    // print_r($tt); die();
    if ($tt > 0) { ?>
    <div>
        <table class="table" border="0">
            <tbody>
                <br>
                <br>
                <?php
                $html7 .= 'Tembusan';
                echo $html7;
                $cc = $dataTembusanSuratTugas->result_array();
                $i = 0;
                while ($i < count($cc)) {
                    echo '<br>' . ($i + 1) . '. Kepala ' . str_replace("\n", "<br/>", str_replace('<', "&lt;", $cc[$i]['unit_tembusan_text']));
                    $i++;
                }
            }
            else{?>
                <div>
        <table class="table" border="0">
            <tbody>
                <br>
                <br>
                <?php
            }
            ?>
            </tbody>
        </table>
    </div>
</div>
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
                <td colspan="3" style="text-align: left; width: 200px;"></td>
                <td colspan="2" style="text-align: left; width: 72px;">Lampiran </td>
                <td style="width: 180px;"> : <?php echo $x; ?></td>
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
                <td style="width: 180px;"> : <?php echo str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataPelatihan['noSurat'])); ?></td>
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
                <th class="nip3">NIP</th>
                <th class="nip3">Tanggal Selesai Awal</th>
                <th class="nip3">Tanggal Selesai Revisi</th>
            </tr>
            </thead>
            <tbody>
            <?php
            $html3 = '';
            $no = 1;
            foreach ($dataPegawai->result_array() as $val) {
                $html3 .= '<tr>' .
                    '<td class="no2"></td>' .
                    '<td class="no">' . $no++ . '</td>' .
                    '<td class="nama">' . $val['pengganti'] . '</td>' .
                    '<td class="nip2">' . $val['nip'] . '</td>' .
                    '<td class="nip3">' . $val['tanggalAkhirAsli'] . '</td>' .
                    '<td class="nip3">' . $val['tanggalPerubahan'] . '</td>' .
                    '</tr>';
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
                <td colspan="3" class="center">a.n Direktur Utama<br>&nbsp;<?php echo $dataTandaTanganUnit['JABATAN']; ?></td>
                <?php } else {?>
                <td colspan="3" class="center">Direktur Utama</td>
                <?php }?>
                <td class="colomntepi"></td>
            </tr>
            <tr>
                <td class="colomntepi"></td>
                <td colspan="3"></td>
                <td colspan="3" class="center">
                    <br/>
                    <br/>
                </td>
                <td class="colomntepi"></td>
            </tr>
            <tr>
                <td class="colomntepi"></td>
                <td colspan="3"></td>
                <td colspan="4" class="center bold"><?php
                echo!empty($dataTandaTanganUnit['NAMA_KA']) ? str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataTandaTanganUnit['NAMA_KA'])) : '.............................................';
                echo '<br>NIP ';
                echo!empty($dataTandaTanganUnit['NIP']) ? str_replace("\n", "<br/>", str_replace('<', "&lt;", $dataTandaTanganUnit['NIP'])) : '.....................................';
                ?>
            </td>
            <td class="colomntepi"></td>
        </tr>
    </tbody>
</table>
<br/>
<br/>
<?php } } ?>