<?php
/*
 * Wendy
 * 06-05-2021
 */
?>
<style type="text/css">
    .input-prepend .left-col {
        margin-top: 1px !important;
        width: 120px;
        text-align: left;
    }
    .input-prepend .right-col {
        margin-top: 1px !important;
    }
    .input-prepend {
        margin-top: 1px !important;
    }
    .input-date {
        margin-top: 1px !important;
        width: 105px;
    }
    .add-on {
        margin-top: 1px !important;
    }
    .goldar {
        width: 90px;
        margin-top: 5px;
    }
    .table-middle{
        vertical-align: middle !important;
        text-align: center !important;
    }
    .table-middle-row{
        vertical-align: middle !important;
        text-align: center !important;  
    }
    .tanggalRegistrasi{
        width: 75px;
        text-align: center; 
    }
    .control-label{
        width: 100px !important;
    }
    .controls{
        margin-left: 115px !important;
    }
    .dropdown-laporan{
        width: 180px !important;    
        margin-top: 5px;
    }

    .handsontable .htDimmed{
        color: #030000;
        font-size: 9pt; 
    }

    .handsontable .wtBorder {
        display: none !important;
    }

    .handsontable table.htCore{
        border-collapse: collapse !important;
    }
    div.wrapper-judul {
        margin: 0px;
        text-align: left;
        background-image: -moz-linear-gradient(top, #770000, #FF0000);
        background-image: -webkit-linear-gradient(top, #770000, #FF0000);
        background-image: linear-gradient(to bottom, #770000, #FF0000);
    }
    h4.judul {
        display: inline-block;
        margin: 10px;
        padding: 0px;
        text-shadow: 2px 2px 8px palevioletred;
    }
    .table-hover tbody tr:hover > td, .table-hover tbody tr:hover > th {
        background-color: #fee97d;
    }
    .row{
        margin-left: 0px;
    }
    .kriteria{
        display: inline;
    }
    .kriteria-label{
        display: inline-block;
        width: 100px !important;
    }
    .kriteria-input{
        display: inline-block;
        width: 270px;
    }
    .kriteria-input-pelayanan{
        display: inline-block;
        width: 200px;
    }
    thead{
        border-color: black !important;
    }
    select[name="tabelRawatInap_length"]{
        width: 50px;
    }
    div.dataTables_filter{
        display: none !important;
    }

</style>
<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;">UPTD - LAPORAN PENERIMAAN KANTONG DARAH DI PENGOLAHAN</span>
</div>
<div class="row-fluid well" >
    <form id="form" class="form-inline">
        <div class="row">
            <div class="input-prepend">                
                <span class="add-on left-col">
                    <label>Tanggal Penerimaan</label>
                </span>
                <div class="kriteria-input">
                    <div class="input-append date">
                        <input id="inputCariTglAwalPenerimaan" class="input-date date-masked tanggalPenerimaan" type="text" name="inputCariTglAwalPenerimaan" data-format="dd-MM-yyyy hh:mm" readonly/>
                        <span class="add-on">
                            <i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
                        </span>
                    </div> s/d
                    <div class="input-append date">
                        <input id="inputCariTglAkhirPenerimaan" class="input-date date-masked tanggalPenerimaan" type="text" name="inputCariTglAkhirPenerimaan" data-format="dd-MM-yyyy hh:mm" readonly/>
                        <span class="add-on">
                            <i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
                        </span>
                    </div>                      
                </div>
            </div>
        </div>
        <div class="row">
            <div class="input-prepend">
                <span class="add-on left-col">
                    <label for="inputCariKodePegawaiPenerima">Pegawai penerima</label>
                </span>
                <select id="inputCariKodePegawaiPenerima" name="inputCariKodePegawaiPenerima" class="right-col">
                    <option value="">...</option>
                    <?php 
                        if($pegawai_penerima->num_rows() > 0): 
                            foreach($pegawai_penerima->result() as $pegawai):
                    ?>
                                <option value="<?php echo $pegawai->KODE_PEGAWAI; ?>"><?php echo $pegawai->NAMA_PEGAWAI; ?></option>
                    <?php 
                            endforeach;
                        endif; 
                    ?>
                </select>
            </div>
        </div>
        <div class="row">
            <div class="inputContainer">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputCariNoRegistrasiPenerimaan">No. Reg Penerimaan</label>
                    </span>
                    <input id="inputCariNoRegistrasiPenerimaan" type="text" name="inputCariNoRegistrasiPenerimaan" class="right-col">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="inputContainer">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputCariNoBarcodePenerimaan">No. Barcode</label>
                    </span>
                    <input id="inputCariNoBarcodePenerimaan" type="text" name="inputCariNoBarcodePenerimaan" class="right-col">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="kriteria" style="margin-left: 120px;">
                <button type="button" id="cariKantongTerima" class="btn btn-primary" style="margin-top: 5px; width: 64px; font-size: 12px;"><i class="icon-white icon-search"></i>Cari</button>
                <button type="button" id="downloadExcel" class="btn btn-success" style="margin-top: 5px; font-size: 12px;"><i class="icon-white icon-download-alt"></i>Download Laporan</button>
            </div>
        </div>
    </form>
</div>
<div class="row-fluid well">        
    <div class="wrapper-judul">
        <h4 class="judul">LAPORAN PENERIMAAN LABU DARAH</h4>
    </div>
    <div id="tabelKantongDarah" style="margin-bottom: 14px;"></div>
</div>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="loading-notif" class="label label-important">Sistem sedang memproses data, silakan tunggu sejenak...</span>
    </div>
</div>
<script type="text/javascript">

    var $tabelKantongDarahInstance = null;

    $(document).ready(function () {
        initHansontableTable();
        function initHansontableTable(response) {
            $('#tabelKantongDarah').addClass('table-hover');
            var data = response;
            $("#tabelKantongDarah").handsontable({
                data: data,
                enterBeginsEditing: false,
                startRows: 5,
                scrollH: 'auto',
                stretchH: 'all',
                height: 350,
                columnSorting: true,
                // colWidths: [8, 8, 30, 8, 8, 8, 8, 30, 8, 10, 30, 30, 10, 20, 30, 30],
                colHeaders: [
                    '<b>No.</b>',
                    '<b>No. Registrasi Penerimaan</b>',
                    '<b>Tanggal Terima</b>',
                    '<b>Jam</b>',
                    '<b>No. Barcode</b>',
                    '<b>No. Kantong</b>',
                    '<b>Golongan Darah</b>',
                    '<b>Jenis Komponen Darah</b>',
                    '<b>Jenis Kantong</b>',
                    '<b>Volume Darah</b>',
                    '<b>Kondisi Kantong</b>',
                    '<b>Suhu Kantong (<sup>o</sup>C)</b>',
                    '<b>Petugas Penerima</b>',
                ],
                columns: [
                    {
                        data: 'NO',
                        type: 'text',
                        align: 'center',
                        readOnly: true
                    },
                    {
                        data: 'NO_REG_PENERIMAAN',
                        type: 'text',
                        align: 'center',
                        readOnly: true
                    },
                    {
                        data: 'TGL_PENERIMAAN_TGL',
                        type: 'text',
                        align: 'center',
                        readOnly: true
                    },
                    {
                        data: 'TGL_PENERIMAAN_JAM',
                        type: 'text',
                        align: 'center',
                        readOnly: true
                    },
                    {
                        data: 'NO_BARCODE',
                        type: 'text',
                        align: 'center',
                        readOnly: true
                    },
                    {
                        data: 'NO_KANTONG',
                        type: 'text',
                        align: 'center',
                        readOnly: true
                    },
                    {
                        data: 'GOLONGAN_DARAH_RHESUS',
                        type: 'text',
                        align: 'center',
                        readOnly: true
                    },
                    {
                        data: 'JENIS_KOMPONEN',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'JENIS_KANTONG',
                        type: 'text',
                        align: 'center',
                        readOnly: true
                    },
                    {
                        data: 'VOLUME_DARAH',
                        type: 'text',
                        align: 'center',
                        readOnly: true
                    },
                    {
                        data: 'KONDISI_KEMASAN_TERIMA',
                        type: 'text',
                        align: 'center',
                        readOnly: true
                    },
                    {
                        data: 'SUHU_KEMASAN_TERIMA',
                        type: 'text',
                        align: 'center',
                        readOnly: true
                    },
                    {
                        data: 'NAMA_PEGAWAI_PENERIMA',
                        type: 'text',
                        readOnly: true
                    }
                ],
                rowHeaders: true,
                readOnly: true
            });
            $tabelKantongDarahInstance = $('#tabelKantongDarah').handsontable('getInstance');
        };

        $('.tanggalPenerimaan').val($('.clockdate').html() + ' 00:00')
        
        $('.date').datetimepicker({
            language: 'pt-BR',
            pickTime: true,
            format: 'dd-MM-yyyy hh:mm',
            autoclose: true,
            endDate: new Date()
        });

        function cariKantong() {
            $.ajax({
                url: "<?php echo site_url('uptd/laporan_penerimaan_kantong_darah/cariKantongDarah') ?>",
                type: 'POST',
                dataType: 'JSON',
                data: $('#form').serialize(),
                beforeSend: function () {
                    $('#loading').modal('show');
                },
                success: function (response) {
                    // console.log(response['detail_data']);
                    if (response.length) {
                        initHansontableTable(response);

                    } else {
                        toastr.info('Data tidak ditemukan, silakan ulangi pencarian');
                    }
                },
                complete: function () {
                    $('#loading').modal('hide');
                }
            });
        }

        $(document).on('click', '#cariKantongTerima', function () {
            cariKantong();
        });
    });

    $('#downloadExcel').on('click', function() {
       var urldownload = "<?php echo site_url('uptd/laporan_penerimaan_kantong_darah/exportExcel') ?>";
        $.fileDownload(urldownload, {
            preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
            failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>",
            httpMethod: "POST",
            data: $('#form').serialize()
        });
        return false;
    });

</script>
