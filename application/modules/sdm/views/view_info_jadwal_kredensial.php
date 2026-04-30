<style>
    .title{
        width:100px;
    }

    .tanggal{
        width:60px;
        margin-top: 5px;
    }
</style>

<!-- HTML -->
<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;">SDM - <?= strtoupper($dtitle); ?></span>
</div>
<div class="row-fluid">
    <div class="span12 well">
        <form action="" method="POST" class="form-inline" id="formIJK">
            <div>
                <table>
                    <tbody>
                        <tr>
                            <td class="title">Tanggal</td>
                            <td style="width: 400px;">
                                <div id="datePickerTanggalAwalIJK" class="input-append date">
                                    <input class="tanggal" data-format="dd-MM-yyyy" type="text" name="tanggalAwalIJK" id="tanggalAwalIJK" style="width: 102.5px;" data-placement="bottom" required value="<?php echo!empty($defaultTanggalAwal) ? $defaultTanggalAwal : tglsekarang(); ?>"/>
                                    <span class="add-on">
                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
                                    </span>
                                </div>
                                 s/d 
                                <div id="datePickerTanggalAkhirIJK" class="input-append date">
                                    <input class="tanggal" data-format="dd-MM-yyyy" type="text" name="tanggalAkhirIJK" id="tanggalAkhirIJK" style="width: 102.5px;" data-placement="bottom" required value="<?php echo!empty($defaultTanggalAkhir) ? $defaultTanggalAkhir : tglsekarang(); ?>"/>
                                    <span class="add-on">
                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
                                    </span>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="title">Tim Kredensial</td>
                            <td><?php dropdownTimKredensialPegawai('id="timIJK" name="timIJK" style="width: 300px;"', TRUE)?></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td class="title">Profesi</td>
                            <td><?php dropdownJenisTengaKerja('id="profesiIJK" name="profesiIJK" style="width: 300px;"', FALSE)?></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td style="text-align: right;">
                                <br>
                                <!-- <input class="btn" type="reset" name="reset" value="Reset">
                                <input class="btn btn-success" type="submit" name="submit" value="Tampilkan"> -->
                                <button type="button" id="btnTampilkanIJK" class="btn btn-success"><i class="fa fa-lg fa-print"></i> Tampilkan</button>
                            </td>
                        </tr>
                    </tbody>
                </table> 
            </div>
            <div style="clear: both"></div>
        </form>
    </div>
</div>

<div class="row-fluid" style="margin-top:2px">
    <div class="span12 well" style="height:600px">
        <iframe id="frameJadwalIJK" src="" width="100%" height="100%" scrolling="NO" frameborder="0" ></iframe>
    </div>
</div>
<br/>
<br/>
<script type="text/javascript">
    $(document).ready(function() {
        $('.date').datetimepicker({
            format: 'dd-MM-yyyy',
            pickTime: false,
            autoclose: true
        });

        $('#profesiIJK').select2({ width: $('#timIJK').width() + 4});

        $('#btnTampilkanIJK').on('click', function(e) {
            var tanggal_awal = $('#tanggalAwalIJK').val();
            var tanggal_akhir = $('#tanggalAkhirIJK').val();
            var kode_tim = $('#timIJK').val();
            var kode_profesi = $('#profesiIJK').val();
            var url = "<?php echo site_url('sdm/info_jadwal_kredensial/cetak_pdf_info_jadwal_kredensial') ?>" + "?tanggal_awal=" + tanggal_awal + "&tanggal_akhir=" + tanggal_akhir + "&kode_tim=" + kode_tim + "&kode_profesi=" + kode_profesi;
            $('#frameJadwalIJK').attr('src', url);
        });
    });
</script>