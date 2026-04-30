<link href="<?php echo base_url('assets/css/bootstrap-multiselect.css') ?>" rel="stylesheet">
<?php
if (empty($bootstrap3)) {

        echo '<link href="' . base_url("assets/css/bootstrap-multiselect-ext-bs2.css") . '" rel="stylesheet">';
}
?>
<style>
    .tanggal_cari{
            width:60px;
    }
    .modal-extra-width{
            left: 30%;
            width: 80%;
    }
    .table thead th {
            text-align: center;
            vertical-align: middle;
    }

    .sectionPad {
            padding-bottom: 10px;
    }

    table.fixedCol td:first-child {
            width: 125px;
    }
    .uppercase {
            text-transform: uppercase;
    }
    .handsontable .currentRow {
            background-color: #B8B8CE;
    }
    .handsontable .current {
            background-color: #B8B8CE;
    }
    .handsontable td.deletedRow {
            background:#FF6767  ; 
            /*background:#98D4A3; */
    }
    body {
            padding-bottom: 40px;
    }
    th.nowrap, td.nowrap {
        white-space: nowrap;
    }
    table.dataTable tbody {
        cursor: pointer;
    }
    table.dataTable tbody th, table.dataTable tbody td {
        padding-top: 0px;
        padding-right: 6px;
        padding-bottom: 0px;
        padding-left: 6px;
        height: 22px;
        line-height: 21px;
    }
    label.no-margin-bottom {
        margin-bottom: 0px;
    }
    span#loading-notif::after {
        content: '\A';
        white-space: pre;
    }
</style>

<form id="frmPreviewLaporan" onsubmit="return false;">
    <div class="btn-group">
    </div>

    <span class="blinker right">SDM - LAPORAN DETAIL KEHADIRAN PEGAWAI PER PERIODE</span>
    <div class="row-fluid well">
        <table>
            <tr>
                <td style="padding-left: 10px; padding-right: 5px">Periode</td>
                <td colspan="2">
                    <?php dropdownBulan('id="bulan" name="bulan" class="input-small"', date("m") - 1); ?>
                    <?php dropdownTahun('id="tahun" name="tahun" class="input-small"', array(), date("Y")); ?>
                </td>                           
                <td style="padding-left: 2px; padding-right: 5px">
                    <button type="button" id="btnPreview" class="btn btn-primary"><i class="icon-file icon-white"></i>Preview</button>
                </td>
                <td style="padding-left: 2px;">
                    <div class="btn-group">
                        <!-- <button type="button" id="btnVerif" class="btn btn-primary" name="setVerifLap" value="1" disabled><i class="icon-white icon-ok-sign"></i> Verif</button> -->
                        <!-- <button type="button" id="btnBatalVerif" class="btn btn-danger" name="setVerifLap" value="0" disabled><i class="icon-white icon-remove-sign"></i> Batal Verif</button> -->
                        <button type="button" id="btnDownloadExcel" class="btn btn-success" disabled><i class="icon-white icon-download-alt"></i> Unduh Excel</button>
                    </div>
                </td>
            </tr>
        </table> 
    </div>
    <div class="row-fluid well">
        <div class="span12">
            <table id="tableVerifLap" style="width: 100%;">
                <thead>
                    <tr>
                        <th rowspan="2">NO.</TH>
                        <th rowspan="2">
                            <?php if($isGroupSupervisorSdm): ?>
                            <label class="no-margin-bottom"><input type="checkbox" id="chkVerifLapAll" disabled>&nbsp;<b class="v-align-middle">VERIF LAP.</b></label>
                            <?php endif; ?>
                        </th>
                        <th rowspan="2">DAFTAR PEGAWAI</th>
                        <th rowspan="2">NAMA SATKER</th>
                        <th rowspan="2">JML. PEGAWAI</th>
                        <th colspan="2">STATUS VERIF SINKRON</th>
                    </tr>
                    <tr>
                        <th>JML. VERIF</th>
                        <th>JML. BELUM VERIF</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    <div class="row-fluid well">
        <div class="span12">
            <table id="tableDetail" style="width: 100%;">
                <thead>
                    <tr>
                        <?php
                        if (!empty($header)) {
                            foreach ($header as $value) {
                                echo '<th>' . $value . '</th>';
                            }
                        }
                        ?>
                    </tr>
                </thead>
                <tbody id="body_lap"></tbody>
            </table>
        </div>
    </div>
</form>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
        <div class="spinner"></div>
        <div class="div-notif">
                <span id="loading-notif" class="label label-important">Sedang memuat data. Mohon tunggu..</span>
        </div>
</div>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script type="text/javascript">
        $(document).ready(function () {
                /***************************************************************************
                 * GLOBAL VAR
                 ***************************************************************************/
                var $tableDetail = null,
                    dataDaftarHadir = [],
                    setDefaultSatkerOpt = '<?php echo $setDefaultSatkerOpt; ?>';
                    ;

                $('.date').datetimepicker({
                    format: 'dd-MM-yyyy',
                    pickTime: false,
                    endDate: currentDate(getServerDate()),
                    autoclose: true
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

                function daysInMonth (month, year) {
                    return new Date($selectBulan, $selectTahun, 0).getDate();
                }
            
                function showLoadingNotification(msg) {
                    if (msg == '' || msg == undefined) {
                            msg = 'Loading...';
                    }

                    $('#loading-notif').text(msg);
                    $('#loading').modal('show');
                }

                function hideLoadingNotification() {$('#loading').modal('hide');}

                function optionsPegawai(optionsData) {
                    // html = '<option value="">-- All --</option>';
                    html = '';
                    $.each(optionsData, function (i, v) {
                            html += '<option value="' + v.pegawaiKode + '">' + v.pegawaiText + '</option>';
                    });

                    return html;
                }

                $tableVerifLap = $('#tableVerifLap').DataTable({
                    scrollY: "310px",
                    scrollX: true,
                    scrollCollapse: false,
                    paging: false,
                    // pagingType: 'full_numbers',
                    // pageLength: 10,
                    // lengthChange: true,
                    bFilter: true,
                    dom: 't',
                    columns: [
                        {data: null, className: 'dt-center'},
                        {
                            data: null,
                            //title: "",
                            className: 'dt-center nowrap',
                            orderable: false,
                            render: function (data, type, row, meta) {
                                var verifLap = data.STATUS_VERIF_LAP;
                                var addClass = '';
                                var attr = '';
                                var html = '';
                                var isGroupSupervisorSdm = '<?php echo $isGroupSupervisorSdm ?>';

                                if (verifLap == '1') {
                                    attr += ' checked';
                                }
                                
                                if(isGroupSupervisorSdm) {
                                    html = '<label class="no-margin-bottom"><input type="checkbox" class="chkVerifLap btn"' + attr + '></label>';
                                }
                                return html;
                            }
                        },
                        {
                            data: null,
                            //title: "",
                            className: 'dt-center nowrap',
                            orderable: false,
                            render: function (data, type, row, meta) {
                                var html = '<button type="button" class="btnDetail btn btn-info"><i class="fa fa-lg fa-list"></i> Detail</button>';
                                return html;
                            }
                        },
                        {data: 'NAMA_SATKER', className: "nowrap"},
                        {data: 'JML_PEG', className: 'dt-center nowrap',},
                        {data: 'JML_VERIF_SINKRON', className: 'dt-center nowrap',},
                        {data: 'JML_BELUM_VERIF_SINKRON', className: 'dt-center nowrap',},
                    ],
                    rowCallback: function (row, data, index) {
                        var no = index + 1;
                        $(row).find('td:eq(0)').html(no);

                        var page_info = $tableDetail.page.info();
                        var start = page_info.start;
                        var no = start + index + 1;
                    }
                });

                $(document).on('click', '#btnPreview', function () {
                    $.ajax({
                        url: "<?php echo site_url('sdm/laporan_detail_kehadiran_pegawai/loadDataVerifSatker'); ?>",
                        type: 'post',
                        dataType: 'json',
                        data: $('#frmPreviewLaporan').serializeObject(),
                        beforeSend: function () {
                            $("#loading").modal('show');
                            $tableVerifLap.clear().draw();
                        },
                        success: function (response) {
                            $tableVerifLap.rows.add(response.data).draw();
                            if(response.data.length) {
                                $('#chkVerifLapAll').prop('disabled', false);
                            } else {
                                $('#chkVerifLapAll').prop('disabled', true);
                            }

                            if(response.isVerifLap) {
                                $('#chkVerifLapAll').prop('checked', true);
                                $('#btnDownloadExcel').prop('disabled', false);
                            } else {
                                $('#chkVerifLapAll').prop('checked', false);
                                $('#btnDownloadExcel').prop('disabled', true);
                            }
                        },
                        complete: function () {
                            $("#loading").modal('hide');
                        }
                    });
                });

                $(document).on('click', 'table#tableVerifLap button.btnDetail', function () {
                    let $this = $(this);
                    let $currentTr = $(this).closest('tr');
                    let data = $tableVerifLap.row($currentTr).data();

                    data = $.extend(data, $('#frmPreviewLaporan').serializeObject());

                    $.ajax({
                        url: "<?php echo site_url('sdm/laporan_detail_kehadiran_pegawai/loadDataPegawaiBySatker'); ?>",
                        type: 'post',
                        dataType: 'json',
                        data: data,
                        beforeSend: function () {
                            $("#loading").modal('show');
                            $tableDetail.clear().draw();
                        },
                        success: function (response) {
                            $tableDetail.rows.add(response.data).draw();
                        },
                        complete: function () {
                            $("#loading").modal('hide');
                        }
                    });
                });
                
                $tableDetail = $('#tableDetail').DataTable({
                    scrollY: "552px",
                    scrollX: true,
                    scrollCollapse: false,
                    pagingType: 'full_numbers',
                    pageLength: 31,
                    lengthChange: false,
                    bFilter: true,
                    // dom: 't',
                    columns: [
                        {data: null, className: 'dt-center'},
                        {data: 'BAGIAN', name: 'BAGIAN', className: 'nowrap'},
                        {data: 'SUB_BAGIAN', name: 'SUB_BAGIAN', className: 'nowrap'},
                        {data: 'KODE_PEGAWAI', name: 'KODE_PEGAWAI'},
                        {data: 'NAMA', name: 'NAMA', className: 'nowrap'},
                        {data: 'NIP.', name: 'NIP', className: 'nowrap'},
                        {data: 'TANGGAL', name: 'TANGGAL'},
                        {data: 'HARI', name: 'HARI'},
                        {data: 'RSA_NAMA', name: 'RSA_NAMA'},
                        {data: 'JAM_MASUK', name: 'JAM_MASUK'},
                        {data: 'JAM_KELUAR', name: 'JAM_KELUAR'},
                        {data: 'JAM_MULAI_LEMBUR', name: 'JAM_MULAI_LEMBUR'},
                        {data: 'JAM_AKHIR_LEMBUR', name: 'JAM_AKHIR_LEMBUR'},
                        {data: 'JAM_MULAI_TERLAMBAT', name: 'JAM_MULAI_TERLAMBAT'},
                        {data: 'JAM_AKHIR_TERLAMBAT', name: 'JAM_AKHIR_TERLAMBAT'},
                        {data: 'JAM_MULAI_PC', name: 'JAM_MULAI_PC'},
                        {data: 'JAM_AKHIR_PC', name: 'JAM_AKHIR_PC'},
                        {data: 'JML_LEBIH_KERJA', name: 'JML_LEBIH_KERJA'},
                        {data: 'JML_TERLAMBAT', name: 'JML_TERLAMBAT'},
                        {data: 'JML_PULANG_CEPAT', name: 'JML_PULANG_CEPAT'},
                        {data: 'S', name: 'S'},
                        {data: 'I', name: 'I'},
                        {data: 'A', name: 'A'},
                        {data: 'C', name: 'C'},
                        {data: 'CSC', name: 'CSC'},
                        {data: 'LAIN', name: 'LAIN'},
                        {data: 'ISTERLAMBAT', name: 'ISTERLAMBAT'},
                        {data: 'ISPC', name: 'ISPC'},
                        {data: 'DTPK_ALASAN', name: 'DTPK_ALASAN'},
                        {data: 'VERIF', name: 'VERIF'},
                        {data: 'NAMA_VERIF_LAP', name: 'NAMA_VERIF_LAP'},
                    ],
                    rowCallback: function (row, data, index) {
                        var no = index + 1;
                        $(row).find('td:eq(0)').html(no);

                        var page_info = $tableDetail.page.info();
                        var start = page_info.start;
                        var no = start + index + 1;
                    }
                });

                $('#tableVerifLap tbody').on('click', 'tr', function () {
                    $tableVerifLap.$('tr.selected').removeClass('selected');
                    $(this).addClass('selected');
                });

                $('#tableDetail tbody').on('click', 'tr', function () {
                    $tableDetail.$('tr.selected').removeClass('selected');
                    $(this).addClass('selected');
                });

                $(document).on('click', '#btnDownloadExcel', function () {
                    var urldownload = "<?php echo site_url('sdm/laporan_detail_kehadiran_pegawai/exportExcel') ?>" + "?r=" + Math.random();
                    
                    $.fileDownload(urldownload, {
                        preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
                        failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
                        failCallback: function (responseHtml, url) {
                            bootbox.alert(responseHtml);
                        },                  
                        httpMethod: "post",
                        data: $('#frmPreviewLaporan').serialize()
                    });
                    return false;
                });

                $(document).on('click', '#chkVerifLapAll', function() {
                    let $this = $(this);
                    let isChecked = $this.is(':checked');
                    let statusVerifLap = isChecked? 1: 0;
                    let dataVerif = [];
                    let checkedFilter = '';
                    if(isChecked) {
                        checkedFilter += ':not(:checked)';
                    }
                    $('table#tableVerifLap .chkVerifLap' + checkedFilter).each(function(i, elm) {
                        let $currentTr = $(elm).closest('tr');
                        let data = $tableVerifLap.row($currentTr).data();
                        
                        if(data) {
                            dataVerif.push(data);
                        }
                    });

                    let params = {};
                    params.statusVerifLap = statusVerifLap;
                    params.data = dataVerif;

                    setStatusVerifLapBatch(params);

                });

                $(document).on('click', '#tableVerifLap .chkVerifLap', function() {
                    let $this = $(this);
                    let isChecked = $this.is(':checked');
                    let statusVerifLap = isChecked? 1: 0;
                    let $currentTr = $this.closest('tr');
                    let data = $tableVerifLap.row($currentTr).data();

                    let params = {};
                    params.statusVerifLap = statusVerifLap;
                    params.data = data;

                    setStatusVerifLapBatch(params);

                });

                function setStatusVerifLapBatch(params, counter) {
                    if(typeof counter === 'undefined') {
                        counter = 0;
                        showLoadingNotification('Sedang memproses data. Mohon tunggu.. ');
                        $('#loading-notif').after('<span id="percentInfo" class="label label-important">0%</span>');
                    }

                    let data = params.data;
                    let statusVerifLap = params.statusVerifLap;
                    let currentNumData = counter+1;
                    let dataVerif = null;
                    let dataLength = 1;

                    if($.isArray(data)) {
                        dataLength = data.length;
                        dataVerif = data[counter];
                    } else {
                        dataVerif = data;
                    }

                    // form
                    let form = $('#frmPreviewLaporan').serializeObject();
                    // let params = {
                    //     setVerifLap: $('#chkVerifLapAll').is(':checked')? 1: 0,
                    //     kodeSatker: kodeSatker
                    // };
                    $.extend(form, dataVerif, {statusVerifLap: statusVerifLap});

                    $.ajax({
                        url: "<?php echo site_url('sdm/laporan_detail_kehadiran_pegawai/setStatusVerifLlap'); ?>",
                        type: 'post',
                        dataType: 'json',
                        data: form,
                        beforeSend: function () {
                        },
                        success: function (response) {
                            counter++;
                            // begin of valid
                            // if (response.status) {
                            // 	// do recursion as long as counter < dataLength
                            // 	if(counter < dataLength) {
                            // 		setStatusVerifLapBatch(data, counter);
                                    
                            // 	}
                            // } else {
                            // 	// error handler: stop recursion
                            // 	$tblUsulanCuti.ajax.reload(function () {
                            // 		$('#chkVerifLapAll').prop('checked', false);
                            // 	}, false); // reset paging false

                            // 	bootbox.alert(response.msg, function() {
                            // 		hideLoadingNotification();
                            // 		$('#percentInfo').remove();
                            // 	});

                            // 	return false;
                            // }
                            // end of valid

                            if(counter < dataLength) {
                                setStatusVerifLapBatch(params, counter);
                            }				
                            
                            // run this at the end of recursion data
                            if(counter >= dataLength) {
                                // reload main table
                                $tableVerifLap.clear().rows.add(response.data).draw();
                                let isVerifLap = response.isVerifLap;
                                $('#chkVerifLapAll').prop('checked', isVerifLap);
                                $('#btnDownloadExcel').prop('disabled', !isVerifLap);

                                
                                bootbox.alert(response.msg, function() {

                                    hideLoadingNotification();
                                    $('#percentInfo').remove();
                                });
                            }
                        },
                        error: function () {
                            bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");

                            hideLoadingNotification();
                            $('#percentInfo').remove();
                        },
                        complete: function () {
                            let percent = Math.round((currentNumData/dataLength) * 100);
                            $('#percentInfo').text(percent + "% (" + currentNumData + ' dari ' + dataLength + ')');
                        }
                    });
                }
        }); // end of document ready
</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<?php $this->load->view('sdm/view_general'); ?>