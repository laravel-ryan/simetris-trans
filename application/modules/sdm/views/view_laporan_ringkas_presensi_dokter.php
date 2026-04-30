<?php
/**
 * View for Laporan Ringkas Presensi Dokter
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 23-04-2019  Tri Adi          Initial
 */
?>

<link href="<?php echo base_url('assets/css/bootstrap-multiselect.css') ?>" rel="stylesheet">
<?php
if (empty($bootstrap3)) {
    echo '<link href="' . base_url("assets/css/bootstrap-multiselect-ext-bs2.css") . '" rel="stylesheet">';
}
?>
<style>
    .table thead th {
        text-align: center;
        vertical-align: middle;
        font-weight: bold;
        background-color: #EEE;
        line-height: 3px;
    }
</style>

<!-- JUDUL -->
<div class="row-fluid">
    <span class="blinker right">LAPORAN RINGKAS PRESENSI DOKTER</span>
</div>
<br>
<!-- FORM UTAMA -->
<form id="frmPreviewLaporan">
    <div class="row-fluid well">
        <table width="100%">
            <tr>
                <td style="width:6%;">Nama KSM</td>
                <td style="width:30%;">
                    <?php dropdownAllSmf('name="selectKsm" id="selectKsm" multiple', TRUE); ?>
                </td>
                <td style="width:5%; text-align:right;">Periode&nbsp;&nbsp;</td>
                <td style="width:16%;">
                    <select class="input-small" id="selectBulan" name="bulan">
                        <option value="01">Januari</option>
                        <option value="02">Februari</option>
                        <option value="03">Maret</option>
                        <option value="04">April</option>
                        <option value="05">Mei</option>
                        <option value="06">Juni</option>
                        <option value="07">Juli</option>
                        <option value="08">Agustus</option>
                        <option value="09">September</option>
                        <option value="10">Oktober</option>
                        <option value="11">November</option>
                        <option value="12">Desember</option>
                    </select>
                    <select id="selectTahun" name="tahun" class="input-small">
                        <?php echo $optionTahun; ?>
                    </select>
                </td>
                <td style="width:7%; text-align:right;">Status Pegawai&nbsp;&nbsp;</td>
                <td style="width:8%;">
                    <select class="input-small" id="jenis" name="jenis">
                        <option value="">Semua</option>
                        <option value="3">PNS</option>
                        <option value="6">BKO</option>
                        <option value="7">BKO Ked Gigi</option>
                        <option value="20">BLU Tetap</option>
                        <option value="22">BLU Tidak Tetap</option>
                        <option value="dtt">Dokter Tidak Tetap</option>
                        <option value="1">Outsourching</option>
                    </select>
                </td>
                <td style="width:7%; text-align:center;">
                    <button type="button" id="btnPreview" class="btn btn-primary" <?php echo checkPriviledge('9595', 'V'); ?>><i class="icon-file icon-white"></i> Preview</button>
                </td>
                <td style="text-align:center;">
                    <div class="btn-group">
                        <button type="button" id="btnCetakLaser" class="btn btn-danger" <?php echo checkPriviledge('9595', 'P'); ?>><i class="icon-print icon-white"></i> Cetak PDF</button>
                        <button type="button" id="btnDownloadExcel" class="btn btn-info" <?php echo checkPriviledge('9595', 'P'); ?>><i class="icon-download-alt icon-white"></i> Cetak Excel</button>
                    </div>
                </td>
            </tr>
        </table> 
    </div>
    <div class="row-fluid well">
        <ul id="divTabMenu" class="nav nav-tabs">
            <li id="tabKegiatanResume" class="tabMenu active in"><a href="#divContentResume" data-toggle="tab">Resume</a></li>
            <li id="tabKegiatanDetail" class="tabMenu"><a href="#divContentDetail" data-toggle="tab">Detail</a></li>
        </ul>
        <div id="divTabContent" class="tab-content contentHeight">
            <div class="tabContent tab-pane active in" id="divContentResume">
                <br>
                <div class="row-fluid">
                    <div class="span12">
                        <table id="tableResume" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
                            <thead>
                                <tr>
                                    <th rowspan="2"></th>
                                    <th rowspan="2"><?=strtoupper(LABEL_NIP)?></th>
                                    <th rowspan="2">Nama Pegawai</th>
                                    <th rowspan="2">Status Pegawai</th>
                                    <th rowspan="2">Total Dinas</th>
                                    <th colspan="2">Hadir di Hari</th>
                                </tr>
                                <tr>
                                    <th>Kerja</th>
                                    <th>Libur</th>
                                </tr>
                            </thead>
                            <tbody id="bodyResume"></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="tabContent tab-pane" id="divContentDetail">
                <br>
                <div class="row-fluid">
                    <div class="span12">
                        <table id="tableDetail" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th><?=strtoupper(LABEL_NIP)?></th>
                                    <th>Nama Pegawai</th>
                                    <th>Hari, Tanggal</th>
                                    <th>Jam Presensi</th>
                                    <th>Lokasi</th>
                                </tr>
                            </thead>
                            <tbody id="bodyDetail"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <br><br>
    </div>
</form>

<!-- LOADING -->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="loading-notif" class="label label-important">Menyimpan</span>
    </div>
</div>

<!-- JS GLOBAL -->
<script type="text/javascript">
    
    $(document).ready(function () {
        
        $('.date').datetimepicker({
                format: 'dd-MM-yyyy',
                pickTime: false,
                endDate: currentDate(getServerDate()),
                autoclose: true
        });

    });
    
    function currentDate(strDate) {
            splitDate = strDate.split('-');
            d = splitDate[0];
            m = splitDate[1];
            y = splitDate[2];

            dNumber = parseInt(d);
            mNumber = parseInt(m) - 1;


            return new Date(y, mNumber, dNumber, 23, 59, 59);
    }

    function showLoadingNotification(msg) {
        if (msg === '' || msg === undefined) {
            msg = 'Loading...';
        }

        $('#loading-notif').text(msg);
        $('#loading').modal('show');
    }

    function hideLoadingNotification() {
        $('#loading').modal('hide');
    }

</script>

<!-- JS PREVIEW -->
<script type="text/javascript">
    
    var tableResume, tableDetail;
    
    $(document).ready(function () {
        
        var selectKsm = $('#selectKsm'),
            selectBulan = $('#selectBulan'),
            selectTahun = $('#selectTahun'),
            selectJenis = $('#jenis'),
            selectLapDetail = '0'
            ;

        $('#selectKsm').multiselect({
            includeSelectAllOption: false,
            enableFiltering: true,
            enableCaseInsensitiveFiltering: true,
            maxHeight: 200,
            buttonClass: 'btn',
            buttonWidth: '350px',
            buttonText: function (options, select) {
                if (options.length === 0) {
                    return '-- Silakan pilih --';
                } else {
                    var labels = [];
                    options.each(function () {
                        if ($(this).attr('label') !== undefined) {
                            labels.push($(this).attr('label').trim());
                        } else {
                            labels.push($(this).text().trim());
                        }
                    });
                    return labels.join(', ') + '';
                }
            },
            templates: {
                filter: '<li class="multiselect-item filter"><div class="input-group"><span class="input-group-addon"><i class="fa fa-lg fa-search"></i></span><input class="form-control multiselect-search" type="text"></div></li>',
                filterClearBtn: '<span class="input-group-btn"><button class="btn btn-default multiselect-clear-filter" type="button"><i class="fa fa-lg fa-times-circle"></i></button></span>',
            },
            onChange: function (element, checked) {}
        });

        tableResume = $('#tableResume').DataTable({
            scrollY: "300px",
            scrollX: false,
            scrollCollapse: true,
            ordering : false,
            paging : false,
            bLengthChange: false,
            bFilter: false,
            bInfo: false,
            autoWidth: false,
            columns: [
                {data: 'NO', type: 'text', className: 'dt-body-center', width: '5%'},
                {data: 'NIP', type: 'text', className: 'dt-body-center', width: '15%'},
                {data: 'NAMA_PEG', type: 'text', align: 'left', width: '25%'},
                {data: 'STATUS_PEG', type: 'text', className: 'dt-body-center', width: '15%'},
                {data: 'TOT_DINAS', type: 'text', className: 'dt-body-right', width: '10%'},
                {data: 'TOT_KERJA', type: 'text', className: 'dt-body-right', width: '10%'},
                {data: 'TOT_LIBUR', type: 'text', className: 'dt-body-right', width: '10%'}
            ]
        });
        tableResume.clear();
        tableResume.draw();
        
        tableDetail = $('#tableDetail').DataTable({
            scrollY: "300px",
            scrollX: false,
            scrollCollapse: true,
            ordering : false,
            paging : false,
            bLengthChange: false,
            bFilter: false,
            bInfo: false,
            autoWidth: false,
            columns: [
                {data: 'NO', type: 'text', className: 'dt-body-center', width: '3%'},
                {data: 'NIP', type: 'text', className: 'dt-body-center', width: '20%'},
                {data: 'NAMA_PEG', type: 'text', width: '30%'},
                {data: 'TGL', type: 'text', className: 'dt-body-right', width: '15%'},
                {data: 'JAM', type: 'text', width: '12%'},
                {data: 'LOKASI', type: 'text', width: '20%'}
            ]
        });
        tableDetail.clear();
        tableDetail.draw();
        
        $(document).on('click', '#tabKegiatanResume', function () {
            tableResume.draw();
            selectLapDetail = '0';
        });
        
        $(document).on('click', '#tabKegiatanDetail', function () {
            tableDetail.draw();
            selectLapDetail = '1';
        });

        $(document).on('click', '#btnPreview', function () {
            $.ajax({
                url: "<?php echo site_url('sdm/laporan_ringkas_presensi_dokter/previewLaporan'); ?>",
                type: 'post',
                dataType: 'json',
                data: {
                    kodeKsm: selectKsm.val(),
                    bulan: selectBulan.val(),
                    tahun: selectTahun.val(),
                    jenis: selectJenis.val()
                },
                beforeSend: function () {
                    showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
                    tableResume.clear();
                    tableDetail.clear();
                },
                success: function (response) {
                    if (response['status'] === '1') {
                        tableResume.rows.add(response['resume']).draw();
                        tableDetail.rows.add(response['detail']).draw();
                    } else {
                        bootbox.alert(response['message']);
                    }
                },
                error: function (jqXHR) {
                    console.log('statusText: ' + jqXHR.statusText);
                    bootbox.alert("Data belum berhasil dimuat. Mohon ulangi kembali.");
                },
                complete: function (jqXHR) {
                    hideLoadingNotification();
                }
            });
        });

        $(document).on('click', '#btnDownloadExcel', function () {
            var urldownload = "<?php echo site_url('sdm/laporan_ringkas_presensi_dokter/exportExcel/print/1') ?>";
            $.fileDownload(urldownload, {
                preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
                failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
                httpMethod: "post",
                data: {
                    kodeKsm: selectKsm.val(),
                    bulan: selectBulan.val(),
                    tahun: selectTahun.val(),
                    jenis: selectJenis.val(),
                    lapDetail: selectLapDetail
                }
            });
            return false;
        });

        $(document).on('click', '#btnCetakLaser', function () {
            bootbox.dialog("Silakan pilih ukuran kertas untuk mencetak", [{
                "label" : "Folio (F4)",
                "class" : "btn-success",
                "callback": function() {
                    var ukuranKertas = 'F4';
                    doPrintLaporanPdf(ukuranKertas);
                }
            }, {
                "label" : "A4",
                "class" : "btn-primary",
                "callback": function() {
                    var ukuranKertas = 'A4';
                    doPrintLaporanPdf(ukuranKertas);
                }
            }
            ]);
        });

        function doPrintLaporanPdf(ukuranKertas) {
            var strKsmKode = '';
            if (selectKsm.val() !== null) {
                var kodeKsm = selectKsm.val();
                var countKsmKode = kodeKsm.length;
                $.each(kodeKsm, function(i, val) {
                    strKsmKode += 'kodeKsm[]='+val;
                    if(i < countKsmKode-1) {
                        strKsmKode += '&';
                    }
                });
            } else {
                strKsmKode += 'kodeKsm=';
            }

            window.open(
                '<?php echo site_url('sdm/laporan_ringkas_presensi_dokter/printLaporanPdf'); ?>'
                + '?' + strKsmKode 
                + '&bulan=' + selectBulan.val() 
                + '&tahun=' + selectTahun.val() 
                + '&jenis=' + selectJenis.val() 
                + '&lapDetail=' + selectLapDetail 
                + '&ukuranKertas=' + ukuranKertas
                , "PrintWindow", "width=800 height=800,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes"
            );
        }

    });
    
</script>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<?php $this->load->view('sdm/view_general'); ?>