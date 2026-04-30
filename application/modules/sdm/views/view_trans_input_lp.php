<?php
/**
 * View for Input Nominal Lauk Pauk
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 27-09-2017   Tri Adi         Initial
 * 14-02-2022   Tri Adi         Bisa menyimpan data LP tanpa gaji
 */
?>

<!-- CSS -->
<style>
    .container{
        width: 80% !important;
    }
    .title{
        width:30%;
        color: #000000;
    }
    .title-cari{
        width:20%;
        color: #000000;
    }
    .tanggal{
        width:40px;
        margin-top: 5px;
    }
    thead th{
        text-align: center !important;
    }
    h4.judul{
        display: inline-block;
        margin: 10px;
        padding: 0px;
        color: #FFFFFF;
    }
    div.wrapper-judul{
        background-color: #5bb75b;
        color:#FFFFFF;
        margin: 0px;
        text-align: justify;
        width: 100%;
    }
    .handsontable .hot-bg-green {
        background-color: #A0F783 !important;
    }
    .handsontable .hot-bg-yellow {
        background-color: #FFFD8F !important;
    }
    .handsontable .hot-bg-red {
        background-color: #F08080 !important;
        font-weight: bold !important;
        color: #40474F !important;
    }
    .handsontable .hot-current-row {
        background-color: #C4EFF2 !important;
    }
    .handsontable .hot-bold {
        font-weight: bold !important;
        color: #40474F !important;
        background-color: #CACACA !important;
    }
    .handsontable .readOnly{
    }
    .custom-width{
        width: 500px;
        margin-left: -375px;
    }
</style>

<!-- Style bootbox -->
<style>
    .bootbox{
        width: 300px !important;
        margin-left: -150px !important;
    }

    .bootbox .btn{
        height: 16px !important;
        width: 48px !important;
        padding-top: 5px;
    }
</style>

<!-- popup loading -->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
    </div>
</div>

<!--popup Konfirmasi Password-->
<div id="modalKonfirmasiPassword" class="modal hide fade custom-width" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="labelKonfirmasiPassword" aria-hidden="true">
    <div class="modal-header btn-danger">
        <div style="float:right"><button type="button" class="btn" data-dismiss="modal" aria-hidden="true"><i class="icon-remove"></i></button></div>
        <h3 id="labelKonfirmasiPassword" style="text-align: center;">Ubah Nominal LP</h3>
    </div>
    <div class="modal-body">
        <form class="form-horizontal" id="formKonfirmasiPassword">
            <input type="hidden" id="konfirmIdTrans" name="konfirmIdTrans" value="0">
            <input type="hidden" id="konfirmInputKhusus" name="konfirmInputKhusus" value="0">
            <input type="hidden" id="konfirmBulan" name="konfirmBulan" value="">
            <input type="hidden" id="konfirmKodePeg" name="konfirmKodePeg" value="0">
            <div class="control-group">
                <label class="control-label" for="konfirmNominal">Nominal LP</label>
                <div class="controls">
                    <input type="text" class="input-medium" id="konfirmNominal" name="konfirmNominal" value="" required>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="konfirmKet">Keterangan</label>
                <div class="controls">
                    <input type="text" class="input-medium" id="konfirmKet" name="konfirmKet" value="" required>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="konfirmUser">Username</label>
                <div class="controls">
                    <input type="text" class="input-medium" id="konfirmUser" name="konfirmUser" value="" required>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="konfirmPassword">Password</label>
                <div class="controls">
                    <input type="password" class="input-medium" id="konfirmPassword" name="konfirmPassword" value="" required>
                </div>
            </div>
            <div class="controls">
                <span class="alert-error" id="konfirmError" name="konfirmError"></span>
            </div>
        </form>
    </div>
    <div class="modal-footer">
        <button class="btn btn-success" id="konfirmYa" <?php echo checkPriviledge('941', 'E'); ?>><i class="icon-ok"></i> Konfirmasi</button>
        <button type="button" class="btn btn-danger" data-dismiss="modal" aria-hidden="true"><i class="icon-remove"></i> Batal</button>
    </div>
</div>

<!-- HTML -->
<div class="row-fluid">
    <span class="blinker right">TRANSAKSI HITUNG TUNJANGAN LP</span>
</div>
<br>
<div class="row-fluid">
    <div class="row-fluid">
        <div class="well span5">
            <div style="margin-top: 5px;margin-left: 5px;">
                <h4>Filter Pencarian</h4>
                <form id="formCariPegawai" class="form form-inline">
                    <table width="95%" style="margin-left: 5px;" cellpadding="2">
                        <tr>
                            <td class="title-cari">Periode LP</td>
                            <td width="40%">
                                <div class="input-append divMonth">
                                    <input class="tanggal classBln" data-format="MM-yyyy" type="text" name="cariTglAwal" id="cariTglAwal" data-placement="bottom" required value="<?php echo date("m-Y"); ?>"/>
                                    <span class="add-on">
                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
                                    </span>
                                </div>
                                s/d
                                <div class="input-append divMonth">
                                    <input class="tanggal classBln" data-format="MM-yyyy" type="text" name="cariTglAkhir" id="cariTglAkhir" data-placement="bottom" required value="<?php echo date("m-Y"); ?>"/>
                                    <span class="add-on">
                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
                                    </span>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="title-cari">Status Pegawai</td>
                            <td>
                                <?php
                                    echo form_dropdown('cariStatus', $optionsStatPeg, '', 'class="input-select input-medium" id="cariStatus"');
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="title-cari">Periode Rapel LP</td>
                            <td width="40%">
                                <div class="input-append divMonth">
                                    <input class="tanggal classBln" data-format="MM-yyyy" type="text" name="cariTglRapelAwal" id="cariTglRapelAwal" data-placement="bottom" value=""/>
                                    <span class="add-on">
                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
                                    </span>
                                </div>
                                s/d
                                <div class="input-append divMonth">
                                    <input class="tanggal classBln" data-format="MM-yyyy" type="text" name="cariTglRapelAkhir" id="cariTglRapelAkhir" data-placement="bottom" value=""/>
                                    <span class="add-on">
                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
                                    </span>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="title-cari">Satuan kerja</td>
                            <td>
                                <?php
                                    echo showDropdownSatkerByUnitGroup('class="input-select2 input-xlarge" name="cariSatker" id="cariSatker"><option value="0">Semua</option');
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="title-cari">Nama Pegawai</td>
                            <td>
                                <input type="text" name="cariPegawai" id="cariPegawai" class="input-xlarge">
                                <input type="hidden" name="cariPegawaiUnit" id="cariPegawaiUnit" >
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" align="right">
                                <div class="btn-group" style="margin-top: 10px;">
                                    <button type="button" id="btnCariData" class="btn btn-info" <?php echo checkPriviledge('941', 'V'); ?>><i class="icon-search"></i> Cari</button>
                                    <button type="button" id="btnHitung" class="btn btn-warning" disabled><i class="icon-refresh"></i> Hitung</button>
                                    <button type="button" id="btnSimpanData" class="btn btn-success" disabled><i class="icon-check"></i> Simpan</button>
                                </div>
                            </td>
                        </tr>
                    </table> 
                </form>
            </div>
        </div>
    </div>
    <div class="row-fluid" style="margin-top: 5px;">
        <div class="span12 well">
            <div class="row-fluid wrapper-judul">
                <div class="span4">
                    <h4 class="judul">Informasi Perhitungan LP</h4>
                </div>
                <div class="span8" style="margin-top: 8px; color: #FFFFFF; text-align: right;">
                    <div id="btnCariList" style="float:right;">
                        <div class="btn-group">
                            <button id="btnUpdNominal" type="button" class="btn btn-primary"><i class="icon icon-white icon-edit"></i> Penyesuaian Nominal LP</button>
                            <button id="btnDownloadExcel" type="button" class="btn btn-inverse"><i class="icon icon-white icon-download"></i> Download Excel</button>
                        </div>
                        <div class="btn-group">
                            <input id="inputSearchDetail" title="Cari pegawai berdasarkan nama" type="text" class="input-medium" />
                            <button id="btnSearchDetail" type="button" class="btn btn-info"><i class="icon-search"></i> Cari</button>
                        </div>
                        &nbsp;&nbsp;
                    </div>
                </div>
            </div>
            <div id="dataInfo"></div>
            <br>
            <div>
                <table style="font-size:10px;">
                    <tr>
                        <td>&nbsp;<t style="background-color:#A0F783;">&nbsp; &nbsp; &nbsp; </t>&nbsp;<b>Sudah input LP</b>&nbsp;</td>
                        <td>&nbsp;<t style="background-color:#FFFD8F;">&nbsp; &nbsp; &nbsp; </t>&nbsp;<b>Belum ada payroll</b>&nbsp;</td>
                        <td>&nbsp;<t style="background-color:#F08080;">&nbsp; &nbsp; &nbsp; </t>&nbsp;<b>Sudah rekap remunerasi</b>&nbsp;</td>
                    </tr>
                    <tr>
                        <td colspan="3">&nbsp;<br><b>* Data yang bisa disimpan hanya data yang sudah ada payroll dan belum rekap</b>&nbsp;&nbsp;</td>
                    </tr>
                </table>
            </div>
            <br>
        </div>
    </div>
</div>
<br>
<br>

<!-- Modal Import File -->
<?php $this->load->view('sdm/modal/modal_import_nominal_lp'); ?>

<!-- JS download -->
<script type="text/javascript" src="<?php echo base_url('assets/js/global/jquery.fileDownload.js') ?>"></script>

<!-- Loading Progress Bar -->
<div id="loading_progress" class="modal progress progress-success progress-striped active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="bar" id="persen_progress" style="width:1%;"><b>0%</b></div>
    <div style="margin-top: 20px;">
        <span id="notif_progress" class="label label-success">Data sedang diproses..</span> 
    </div>
</div>


<!-- JS General -->
<script>
    /*
     * <p>Fungsi format number (xxxx,00) ke desimal (xx.xxx,00)</p>
     */
    function formatNo(val) {
        val = val.toString().replace(".", "").replace(",", ".");
        var format = Number(val).toFixed(2).replace(".", ",");
        return format.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
    }
</script>

<!-- JS pencarian -->
<script type="text/javascript">
    $(document).ready(function () {
        $('#cariSatker').select2('val','0');
        $('.input-select2').select2();
        $('.divDate').datetimepicker({
            language: 'pt-BR',
            pickTime: false,
            autoclose: true,
            endDate: new Date()
        });
        $('.divMonth').datetimepicker({
            language: 'pt-BR',
            pickTime: false,
            viewMode: 'months',
            autoclose: true,
            endDate: new Date()
        });
        $(document).on('focus', '.classBln', function() {
            $(this).mask("99-9999");
        });
        
        $('#cariTglRapelAwal').val('<?php echo $tglAwalRapel; ?>');
        $('#cariTglRapelAkhir').val('<?php echo $tglAkhirRapel; ?>');
        
        $("#cariPegawai").select2({
            placeholder: 'Semua',
            minimumInputLength: 3,
            ajax: {
                url: "<?php echo site_url('keuangan/lap_rekap_remun/loadMstPegawai'); ?>",
                dataType: 'json',
                type: 'post',
                data: function (params) {
                    return {
                        nama: params,
                        unit: $('#cariPegawaiUnit').val()
                    };
                },
                results: function (data) {
                    return {results: data};
                }
            }
        });
        
    });

    /*
     * perubahan status
     */
    $(document).on('change', '#cariStatus', function() {
        var kode = $(this).val();
        $.ajax({
            type: 'POST',
            url: "<?php echo site_url('sdm/trans_input_lp/getPeriodeRapel') ?>",
            data: {kode: kode},
            dataType: 'json',
            beforeSend: function() {
                $("#loading").modal('show');
            },
            error: function(xhr, status) {
                bootbox.alert("Terjadi kesalahan saat request data, Harap Hubungi INSTI");
                $('#cariSatker').select2('val','0');
                $('#cariPegawai').val('');
                $('#cariPegawai').select2('val','');
            },
            success: function(response) {
                $('#cariTglRapelAwal').val(response['tglAwalRapel']);
                $('#cariTglRapelAkhir').val(response['tglAkhirRapel']);
            }
        })
        .always(function() {
            $("#loading").modal('hide');
        });
    });
    
    /*
     * perubahan satker
     */
    $(document).on('change', '#cariSatker', function() {
        var kode = $(this).val();
        $.ajax({
            type: 'POST',
            url: "<?php echo site_url('keuangan/trans_input_rapel/options_pegawai_by_satker') ?>",
            data: {kode: kode},
            beforeSend: function() {
                $("#loading").modal('show');
                $('#cariPegawai').val('');
                $('#cariPegawai').select2('val','');
            },
            error: function(xhr, status) {
                bootbox.alert("Terjadi kesalahan saat request data, Harap Hubungi INSTI");
            },
            success: function(resp) {
                $('#cariPegawaiUnit').val(kode);
            }
        })
        .always(function() {
            $("#loading").modal('hide');
        });
    });
    
    $(document).on('click', '#btnCariData', function () {
        $.ajax({
            type: 'POST',
            url: "<?php echo site_url('sdm/trans_input_lp/loadData'); ?>",
            data: $('#formCariPegawai').serialize(),
            dataType: 'json',
            timeout: 300000,
            beforeSend: function () {
                $("#loading").modal('show');
                initData();
                tempDataDetail = [];
                $('#btnSimpanData').prop('disabled',true);
            },
            error: function (xhr, status) {
                bootbox.alert("Terjadi masalah saat request data. Harap Hubungi INSTI");
            },
            success: function (response) {
                if (response['data'] !== null) {
                    hotDataInstance.loadData(response['data']);
                    hotData.handsontable('render');
                    
                    for (var i=0;i<response['data'].length;i++) {
                        tempDataDetail.push(response['data'][i]['NAMA_PEG']);
                    }
                    if ('<?php echo checkPriviledge('941', 'E'); ?>' === '') {
                        $('#btnHitung').prop('disabled',false);
                    }
                } else {
                    bootbox.alert(response['message']);
                }
            }
        })
        .always(function() {
            $("#loading").modal('hide');
        });
    });

    $(document).on('click', '#btnHitung', function () {
        var cntHitung = 0;
        var cntGol = 0;
        $.each(hotDataInstance.getData(), function (index, val) {
            if (val.IS_INPUT === '0' && val.GOL_CEK !== '0') { //hitung hanya data yg blm disimpan & cek golongan OK
                var totLp = (val.SET_LP * val.JML_HARI) - val.SELISIH_NOM_CEK;
                val.TOT_LP = formatNo((totLp < 0) ? 0 : totLp);
                if (val.JML_HARI_RAPEL !== '0') { //hitung hanya data yg mempunyai rapel
                    val.TOT_RAPEL_LP = val.SELISIH_RAPEL_LP * val.JML_HARI_RAPEL;
                }
                cntHitung++;
            } else if (val.UNIT === 'TOTAL') {
                val.TOT_LP = val.SET_LP;
                val.TOT_RAPEL_LP = val.JML_HARI_RAPEL;
            } else if (val.GOL_CEK === '0') {
                cntGol++;
            }
        });
        hotData.handsontable('render');
        if (cntGol > 0) {
            bootbox.alert("LP tidak bisa dihitung karena sebagian / semua data gaji bulan berikutnya belum diupload.");
        }
        if ('<?php echo checkPriviledge('941', 'A'); ?>' === '' && cntHitung > 0) {
            $('#btnSimpanData').prop('disabled',false);
        }
    });

    var countAll = 0;
    var persen = 0;
    var countPerPost = 100;
    $(document).on('click', '#btnSimpanData', function () {
        $("#loading").modal('show');
        var detInput = [];
        $.each(hotDataInstance.getData(), function (index, val) {
            if (val.IS_INPUT === '0' && val.GOL_CEK !== '0') { //simpan hanya data yg blm disimpan & cek golongan OK
                detInput.push(val);
            }
        });
            
        countAll = detInput.length;
        if (countAll > 0) {
            currPost = 0;
            persen = Math.floor(100 / Math.ceil(Math.ceil(countAll / 100) * 100 / countPerPost));
            kirimData(detInput);
        } else {
            bootbox.alert('Tidak ada data remun');
            $("#loading").modal('hide');
        }
    });
    
    var currPost = 0;
    var currPersen = 0;
    function kirimData(dataInput) {
        
        var startRow = currPost;
        var isEnd = false;
        var endRow = (startRow + countPerPost);
        if (endRow >= countAll) {
            endRow = countAll;
            isEnd = true;
        }
        var dataPost = dataInput.slice(startRow, endRow);
        currPost = endRow;
        currPersen += persen;

        $.ajax({
            type: 'POST',
            url: "<?php echo site_url('sdm/trans_input_lp/simpanData'); ?>",
            data: {
                detailInput: dataPost
            },
            dataType: 'json',
            timeout: 300000,
            beforeSend: function () {
                $('#persen_progress').css("width", "" + currPersen.toString() + "%");
                $('#persen_progress').html('<b>' + currPersen + '%</b>');
                $('#notif_progress').html('Proses ' + currPost + ' dari ' + countAll + ' data ...');
                $('#loading_progress').modal('show');
            },
            error: function (xhr, status) {
                $("#loading").modal('hide');
                $("#loading_progress").modal('hide');
                if (status === 'timeout') {
                    bootbox.alert("Proses menyimpan data lebih lama dari biasanya. Harap hubungi INSTI.");
                } else {
                    bootbox.alert("Terjadi kesalahan sistem saat menyimpan data. Harap hubungi INSTI.");
                }
            },
            success: function (resp) {
                
                if (isEnd) {
                    $("#loading").modal('hide');
                    $("#loading_progress").modal('hide');
                    if (resp['status'] === true) {
                        $('#btnCariData').click();
                        hotData.handsontable('render');
                    }
                    bootbox.alert(resp['message']);
                    detInput = [];
                    currPersen = 0;
                    currPost = 0;
                    $('#btnSimpanData').prop('disabled',true);
                } else {
                    $('#persen_progress').css("width", "" + currPersen.toString() + "%");
                    $('#persen_progress').html('<b>' + currPersen + '%</b>');
                    $('#notif_progress').html('Proses ' + currPost + ' dari ' + countAll + ' data ...');
                    kirimData(dataInput);
                }
                
            }
        });
    }

    $(document).on('click', '#btnDownloadExcel', function() {
        var urldownload = "<?php echo site_url('sdm/trans_input_lp/downloadExcel'); ?>";
        urldownload += '/' + (($('#cariTglAwal').val() === '') ? '0' : $('#cariTglAwal').val());
        urldownload += '/' + (($('#cariTglAkhir').val() === '') ? '0' : $('#cariTglAkhir').val());
        urldownload += '/' + $('#cariStatus option:selected').val().replace('#','0');
        urldownload += '/' + (($('#cariTglRapelAwal').val() === '') ? '0' : $('#cariTglRapelAwal').val());
        urldownload += '/' + (($('#cariTglRapelAkhir').val() === '') ? '0' : $('#cariTglRapelAkhir').val());
        urldownload += '/' + (($('#cariSatker option:selected').val() === '') ? '0' : $('#cariSatker option:selected').val());
        urldownload += '/' + (($('#cariPegawai').select2('val') === '') ? '0' : $('#cariPegawai').select2('val'));
        $.fileDownload(urldownload, {
            preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu ...</p>",
            failCallback: function (responseHtml, url) {
                bootbox.alert(responseHtml);
            }
        });
        return false;
    });
    
    $(document).on('click', '#btnUpdNominal', function() {
        $('#modalUploadUbahData').modal('show');
    });
    
    /* 
     * <p>Fungsi klik tombol cari pegawai</p> 
     */
    var tempDataDetail = [];
    var tempIdxDataDetail = -1;
    var tempSearchDetail = '';
    $(document).on('click', '#btnSearchDetail', function() {
        var len = tempDataDetail.length;
        var src = $('#inputSearchDetail').val().toLowerCase();
        if (src !== tempSearchDetail) {
            tempIdxDataDetail = -1;
            tempSearchDetail = src;
        }
        
        if (len === 0) {
            bootbox.alert('Harap mencari data pegawai terlebih dahulu.');
        } else if (src !== '') {
            src = src.replace(/\./g, '');
            var ketemu = false;
            var nama= '';
            var idx = -1, i = 0;
            while (!ketemu && i < len) {
                nama = tempDataDetail[i].toLowerCase();
                if ( nama.search(src) >= 0 && i > tempIdxDataDetail ) {
                    ketemu = true;
                    idx = i;
                }
                i++;
            }
            
            if (!ketemu) {
                bootbox.alert('Data tidak ditemukan.');
                tempIdxDataDetail = -1;
            } else {
                hotData.handsontable("selectCell", idx, 2);
                tempIdxDataDetail = idx;
            }
        }
    });

    /* 
     * <p>Fungsi klik enter pada input cari pegawai</p> 
     */
    $('#inputSearchDetail').keyup(function(event) {
        if (event.keyCode === 13) {
            $('#btnSearchDetail').click();
        }
    });
    
    $(document).on('shown', '#modalKonfirmasiPassword', function(event) {
        $('#konfirmError').text('');
        $('#konfirmPassword').val('');
        $('#konfirmUser').val('');
        $('#konfirmUser').focus();
        event.preventDefault();
    });
    
    $(document).on('blur', '#konfirmNominal', function() {
        $(this).val(formatNo($(this).val()));
    });

    $(document).on('click', '#konfirmYa', function(event) {
        if ($('#konfirmKet').val() === '') {
            bootbox.alert('Keterangan harap diisi');
            $('#konfirmKet').focus();
            return false;
        }
        if ($('#konfirmUser').val() !== '<?php echo $this->session->userdata('username'); ?>') {
            $('#konfirmError').text('Username harus sama dengan user yang login');
            $('#konfirmUser').focus();
            return false;
        }
        if ($('#konfirmUser').val() === '') {
            bootbox.alert('Username harap diisi');
            $('#konfirmUser').focus();
            return false;
        }
        if ($('#konfirmPassword').val() === '') {
            bootbox.alert('Password harap diisi');
            $('#konfirmPassword').focus();
            return false;
        }

        $("#konfirmYa").attr('disabled', true);
        var form = $('#formKonfirmasiPassword');
        $.ajax({
            type: 'POST',
            url: "<?php echo site_url('sdm/trans_input_lp/konfirmasiUser') ?>",
            data: form.serialize(),
            beforeSend: function () {
                $("#loading").modal('show');
            },
            error: function (xhr, status) {
                if (status === 'timeout') {
                    bootbox.alert("Proses lebih lama dari biasanya. Harap hubungi INSTI.");
                } else {
                    bootbox.alert("Terjadi kesalahan sistem saat menyimpan data. Harap hubungi INSTI.");
                }
            },
            success: function(resp) {
                if (resp === '1') {
                    updateNominalLp();
                } else {
                    $('#konfirmError').text('Password tidak valid. Silakan Coba Lagi');
                    $('#konfirmPassword').focus();
                }
                $("#konfirmYa").attr('disabled', false);
            }
        })
        .always(function() {
            $("#loading").modal('hide');
        });
        event.preventDefault();

    });
    
    /* 
     * <p>Fungsi update nominal LP</p> 
     */
    function updateNominalLp() {
        
        $.ajax({
            type: 'POST',
            url: "<?php echo site_url('sdm/trans_input_lp/updateData'); ?>",
            data: {
                idTrans: $("#konfirmIdTrans").val(),
                nominal: $("#konfirmNominal").val(),
                inputKhusus: $("#konfirmInputKhusus").val(),
                bulan: $("#konfirmBulan").val(),
                kodePeg: $("#konfirmKodePeg").val(),
                ket: $("#konfirmKet").val()
            },
            dataType: 'json',
            timeout: 300000,
            beforeSend: function () {
                $("#loading").modal('show');
            },
            error: function (xhr, status) {
                if (status === 'timeout') {
                    bootbox.alert("Proses menyimpan data lebih lama dari biasanya. Harap hubungi INSTI.");
                } else {
                    bootbox.alert("Terjadi kesalahan sistem saat menyimpan data. Harap hubungi INSTI.");
                }
            },
            success: function (resp) {
                bootbox.alert(resp['message']);
                if (resp['status'] === true) {
                    $('#btnCariData').click();
                    hotData.handsontable('render');
                    $('#modalKonfirmasiPassword').modal('hide');
                    $('#konfirmNominal').val('0');
                    $('#konfirmKet').val('');
                    $('#konfirmIdTrans').val('0');
                    $('#konfirmInputKhusus').val('0');
                    $('#konfirmBulan').val('');
                    $('#konfirmKodePeg').val('0');
                }
                $('#btnSimpanData').prop('disabled',true);
            }
        })
        .always(function() {
            $("#loading").modal('hide');
        });
    }
    
</script>

<!-- JS Hasil Pencarian Pasien -->
<script>
    var hotDataInstance;
    var hotData = $('#dataInfo');

    $(document).ready(function () {
        initData();
    });

    /** Set Report. */
    function initData() {
        if (hotDataInstance) {
            hotDataInstance.destroy();
        }
        hotData.html('');
        hotData.handsontable({
            rowHeaders: true,
            autoWrapRow: true,
            data: [],
            minRows: 0,
            scrollV: true,
            stretchH: 'all',
            fillHandle: false,
            multiSelect: false,
            removeRowPlugin: true,
            currentRowClassName: 'hot-current-row',
            manualColumnResize: false,
            enterMoves: function (evt) {
                if (evt.ctrlKey || evt.altKey) {
                    return {row: 1, col: 0};
                } else {
                    return {row: 1, col: 0};
                }
            },
            enterBeginsEditing: false,
            columnSorting: false,
            height: 335,
            width: function () {
                return hotData.width();
            },
            dataSchema: {
                ID_TRANS: null,
                ID_REKAP: null,
                BULAN_PRESENSI: null,
                BULAN_CEK: null,
                KODE_PEG: null,
                NAMA_PEG: null,
                NIP: null,
                UNIT: null,
                JML_HARI: 0,
                SET_LP: 0,
                SELISIH_NOM_CEK: 0,
                TOT_LP: 0,
                JML_BLN_RAPEL: 0,
                JML_HARI_RAPEL: 0,
                SELISIH_RAPEL_LP: 0,
                TOT_RAPEL_LP: 0,
                IS_INPUT: 0,
                IS_EDIT: 0,
                INPUT_KHUSUS: 0,
                EDIT: ''
            },
            colHeaders: [
                "BULAN PRESENSI",
                "KODE PEGAWAI",
                "NAMA PEGAWAI",
                "<?=strtoupper(LABEL_NIP)?>",
                "UNIT KERJA",
                "JUMLAH HARI MASUK",
                "NOMINAL LP",
                "JUMLAH BULAN RAPEL LP",
                "NOMINAL RAPEL LP",
                "EDIT"
            ],
            columns: [
                {data: 'BULAN_PRESENSI', type: 'text', align: 'left', readOnly: true},
                {data: 'KODE_PEG', type: 'text', align: 'left', readOnly: true},
                {data: 'NAMA_PEG', type: 'text', align: 'left', readOnly: true},
                {data: 'NIP', type: 'text', align: 'left', readOnly: true},
                {data: 'UNIT', type: 'text', align: 'left', readOnly: true},
                {data: 'JML_HARI', type: 'numeric', align: 'right', readOnly: true},
                {data: 'TOT_LP', type: 'text', align: 'right', readOnly: true},
                {data: 'JML_BLN_RAPEL', type: 'numeric', align: 'right', readOnly: true},
                {data: 'TOT_RAPEL_LP', type: 'text', align: 'right', readOnly: true},
                {data: 'EDIT', type: 'text', align: 'center', readOnly: true}
            ],
            cells: function (row, col, prop) {
                this.renderer = hotRenderer;
            },
            afterChange: function(chg, src) {
                hotAfterChange(chg, src);
            }
        });
        hotDataInstance = hotData.handsontable('getInstance');
    }

    /** Format render. */
    function hotRenderer(instance, td, row, col, prop, value, cellProperties) {

        if (cellProperties.type === 'checkbox') {
            Handsontable.CheckboxCell.renderer.apply(this, arguments);
        }
        else if (cellProperties.type === 'numeric') {
            Handsontable.NumericCell.renderer.apply(this, arguments);
        }
        else if (cellProperties.type === 'autocomplete') {
            Handsontable.AutocompleteCell.renderer.apply(this, arguments);
            td.title = 'Ketik untuk menampilkan pilihan...';
            return true;
        }
        else if (cellProperties.type === 'date') {
            Handsontable.DateCell.renderer.apply(this, arguments);
            return true;
        }
        else {
            Handsontable.TextCell.renderer.apply(this, arguments);
        }
        
        if (cellProperties.readOnly === true) {
            td.className += ' readonly';
        }

        if (cellProperties.align === 'center') {
            td.style.textAlign = 'center';
        }

        if (cellProperties.align === 'right') {
            td.style.textAlign = 'right';
        }

        if (cellProperties.class) {
            td.className += ' ' + cellProperties.class;
        }

        if (cellProperties.backgroundColor) {
            td.style.backgroundColor = cellProperties.backgroundColor;
        }

        var currentRowData = instance.getDataAtRow(row);
        var isRekap = parseInt(currentRowData.ID_REKAP);
        var isInput = parseInt(currentRowData.IS_INPUT);
        var isTrans = parseInt(currentRowData.ID_TRANS);
        var inputKhusus = parseInt(currentRowData.INPUT_KHUSUS);
        var tot = currentRowData.UNIT;
        
        if (tot === 'TOTAL') {
            td.className = ' hot-bold';
        } else if (isRekap !== 0) { //sudah rekap
            td.className = ' hot-bg-red';
            cellProperties.readOnly = true;
        } else if (isTrans === 0) { //blm ada input gaji/remun
            td.className = ' hot-bg-yellow';
            cellProperties.readOnly = true;
        } else if (isInput !== 0) { //sudah input LP
            td.className = ' hot-bg-green';
            cellProperties.readOnly = true;
        } else{
            $(td).removeClass('hot-bg-red');
            $(td).removeClass('hot-bg-yellow');
            $(td).removeClass('hot-bg-green');
            if (prop === 'TOT_LP' || prop === 'TOT_RAPEL_LP') { //hanya bisa diubah jika belum disimpan
                cellProperties.readOnly = false;
            }
        }
        
        if (prop === 'EDIT') {
            var $icon = $('<i></i>');
            $icon.addClass("icon-white icon-edit");
            $(td).append($icon);
            $(td).css({textAlign: 'center', cursor:'pointer'});

            if (isRekap === 0 && (isInput !== 0 || inputKhusus !== 0)) {
                $(td).addClass('btn-success');
                $(td).on('click', function(event) {
                    editNominalLp();
                    event.stopImmediatePropagation();
                });
            } else {
                $(td).addClass('btn-silver');
            }
        }

    }

    //aksi setelah perubahan data cell
    function hotAfterChange(chg, src) {
        if (src === 'edit' || src === 'paste') {
            if (chg[0][2] !== chg[0][3]) {
                if (chg[0][1] === 'TOT_LP' || chg[0][1] === 'TOT_RAPEL_LP') {
                    hotDataInstance.setDataAtRowProp(chg[0][0], chg[0][1], formatNo(chg[0][3]), 'manual');
                }
            }
            
        }
    }
    
    //aksi klik timbol edit
    function editNominalLp() {
        var dataSelect = hotData.handsontable('getSelected');
        var row = hotData.handsontable('getDataAtRow', dataSelect[0]);
        var isRekap = parseInt(row.ID_REKAP);
        var isInput = parseInt(row.IS_INPUT);
        var inputKhusus = parseInt(row.INPUT_KHUSUS);
        
        if (isRekap === 0 && (isInput !== 0 || inputKhusus !== 0)) {
            var idTrans = row.ID_TRANS;
            var totLp = row.TOT_LP;
            var bln = row.TAHUN;
            var kodePeg = row.KODE_PEG;

            $('#konfirmNominal').val(totLp);
            $('#konfirmIdTrans').val(idTrans);
            $('#konfirmInputKhusus').val(inputKhusus);
            $('#konfirmBulan').val(bln);
            $('#konfirmKodePeg').val(kodePeg);
            $('#modalKonfirmasiPassword').modal('show');
        } else {
            return false;
        }
    }
</script>