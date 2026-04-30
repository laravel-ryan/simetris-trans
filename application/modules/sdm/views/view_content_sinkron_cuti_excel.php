<div class="row-fluid well">
    <form id="frmFilterExcel" class="form-horizontal" onsubmit="return false;">
        <div class="span6">
            <div class="control-group">
                <label class="control-label" for="fileExcel">File Excel</label>
                <div class="controls">
                    <input type="file" id="fileExcel" name="fileExcel" placeholder="Pilih File Excel">
                </div>
                <div class="controls">
                    <button type="button" id="btnImportExcel" class="btn btn-info"><i class="fa fa-lg fa-file-excel-o"></i> Impor Excel</button>
                    <button type="button" id="btnGetExcelTemplate" class="btn btn-success"><i class="fa fa-lg fa-download"></i> Unduh Template</button>
                </div>
            </div>
        </div>
        <div class="span6">
            <h4>Format dan Urutan Kolom Header Excel yang Diterima:</h4>
            <ol>
                <li>Nama Pegawai</li>
                <li>NIP</li>
                <li>Jenis Cuti</li>
                <li>Tanggal Awal</li>
                <li>Tanggal Akhir</li>
                <li>Alasan</li>
                <li>Alamat</li>
            </ol>
            <p>Template bisa didapatkan melalui klik tombol "Unduh Template".</p>
            <p><span class="label label-warning">Perhatian!:</span> Data baris pertama adalah header dan data konten dimulai dari baris kedua.</p>
        </div>
    </form>
</div>
<div class="row-fluid well">
    <div class="row-fluid wrapper-judul">
        <div class="span6">
            <h4 class="judul">DAFTAR CUTI DARI EXCEL</h4>
        </div>
        <div class="span6">
            <div class="btn-group right" style="margin-top: 6px; ">
                <button type="button" id="btnSinkronExcel" class="btn btn-success"><i class="fa fa-lg fa-refresh"></i> Sinkron Cuti</button>
                <button type="button" id="btnGetExcelGagalSinkronExcel" class="btn btn-danger"><i class="fa fa-lg fa-download"></i> Unduh Data Gagal Sinkron</button>
            </div>
        </div>
    </div>
    <table id="tblSinkronCutiExcel" class="table table-bordered" style="width: 100%">
        <thead>
            <tr>
                <th>No</th>
                <th><label><input type="checkbox" id="select_all_sinkron_excel"></label></th>
                <th>Nama Pegawai</th>
                <th><?=strtoupper(LABEL_NIP)?></th>
                <th>Jenis Cuti</th>
                <th>Tanggal Awal</th>
                <th>Tanggal Akhir</th>
                <th>Alasan</th>
                <th>Alamat</th>
                <th>Ket. Sinkron</th>
            </tr>
        </thead>
    </table>
</div>

<script type="text/javascript">
    let mSinkronCutiExcel = null;

    $(document).ready(function () {
        mSinkronCutiExcel = (function () {
            let $tableInstance = null;
            let $pegawai = null;

            let initTable = function () {
                $tableInstance = $('#tblSinkronCutiExcel').DataTable({
                    scrollY: "460px",
                    scrollX: true,
                    //scrollCollapse: true,
                    paging: false,
                    dom: 't',
                    columns: [
                        {data: null, className: 'nowrap'},
                        {
                            data: null,
                            className: 'nowrap dt-center',
                            render: function (data, type, full, meta) {
                                return '<label class="no-margin-bottom"><input type="checkbox" class="checkbox selectCuti"></label>';
                            },
                            orderable: false
                        },
                        {data: "nama", className: 'nowrap'},
                        {data: "nip_baru", className: 'nowrap'},
                        {data: "jns_cuti", className: 'nowrap'},
                        {
                            data: null,
                            className: 'nowrap',
                            // targets: 9,
                            render: function (data, type, full, meta) {
                                return full.mulai_cuti.split('-').reverse().join('-');
                            },

                        },
                        {
                            data: null,
                            className: 'nowrap',
                            // targets: 10,
                            render: function (data, type, full, meta) {
                                return full.selesai_cuti.split('-').reverse().join('-');
                            },
                        },
                        {data: "alasan"},
                        {data: "alamat"},
                        {
                            data: "keterangan_sinkron",
                            className: 'nowrap',
                        },
                    ],
                    rowCallback: function (row, data, index) {
                        let no = index + 1;
                        $(row).find('td:eq(0)').html(no);

                        if(typeof data.status_sinkron !== 'undefined') {
                            if (data.status_sinkron) {
                                $(row).removeClass('error success').addClass('success');
                            } else {
                                $(row).removeClass('error success').addClass('error');
                            }
                        }
                    },
                    initComplete: function (settings, json) {
                    }
                }); // end of DataTable
            };

            let importExcel = function () {
                showLoadingNotification();
                $('#select_all_sinkron_excel').prop('checked', false);

                let $form = new FormData();
                $form.append('fileExcel', $('#fileExcel')[0].files[0]);

                $.ajax({
                    url: '<?php echo site_url('sdm/trans_sinkron_cuti/importExcel'); ?>',
                    type: 'post',
                    data: $form,
                    dataType: 'json',
                    processData: false,
                    contentType: false,
                    enctype: 'multipart/form-data',
                }).done(function (response) {
                    $tableInstance.clear().draw();

                    if (response.status) {
                        $('#fileExcel').val('');
                        $tableInstance.rows.add(response.data).draw();
                        
                    } else {
                        bootbox.alert(response.msg);
                    }
                }).always(function () {
                    hideLoadingNotification();
                });
            };

            let sinkronExcel = function (data, current, successCount, failCount) {
                let total = data.length;

                if (typeof current === 'undefined') {
                    showLoadingNotification('Sedang memproses data. Mohon tunggu.. ');
                    $('div#loading #loading-notif').after('<span id="percentInfo" class="label label-important">0%</span>');
                    current = 0;
                    successCount = 0;
                    failCount = 0;
                }

                if (current >= total) {
                    hideLoadingNotification();
                    bootbox.alert('Sinkronisasi selesai.<br>Berhasil: ' + successCount + ', Gagal: ' + failCount);
                    $('#percentInfo').remove();
                    $('#select_all_sinkron_excel').prop('checked', false);

                    return;
                }

                $.ajax({
                    url: '<?php echo site_url('sdm/trans_sinkron_cuti/sinkronDataCutiExcelRow'); ?>',
                    type: 'post',
                    data: data[current],
                    dataType: 'json',
                }).done(function (response) {
                    if (response.status) {
                        successCount++;
                    } else {
                        failCount++;
                    }

                    let rowId = data[current].DT_RowId;
                    let $rowElm = $tableInstance.row('#' + rowId).nodes().to$();

                    data[current].status_sinkron = response.status;
                    data[current].keterangan_sinkron = response.msg;
                    $tableInstance.row($rowElm).data(data[current]).draw();

                    current++;
                    sinkronExcel(data, current, successCount, failCount);

                }).fail(function () {
                    failCount++;
                    bootbox.alert('Terjadi kesalahan saat sinkronisasi.');
                    hideLoadingNotification();
                    $('#percentInfo').remove();
                }).always(function () {
                    let percent = Math.round((current / total) * 100);
                    $('#percentInfo').text(percent + "% (" + current + ' dari ' + total + ')');
                });
            }

            let getExcelTemplate = function () {
                var urldownload = "<?php echo site_url('sdm/trans_sinkron_cuti/getExcelTemplate') ?>";
                $.fileDownload(urldownload, {
                    preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
                    failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
                    httpMethod: "POST",
                    // data:  $('#frmFilter').serialize(),
                });
                
                return false;
            }

            let getExcelGagalSinkron = function () {
                let data = $tableInstance.rows().data().toArray();
                let tmpData = [];

                $.each(data, function (i, item) {
                    if (!item.status_sinkron) {
                        tmpData.push(item);
                    }
                });

                if (tmpData.length > 0) {
                    var urldownload = "<?php echo site_url('sdm/trans_sinkron_cuti/getExcelGagalSinkron') ?>";
                    $.fileDownload(urldownload, {
                        preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
                        failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
                        httpMethod: "POST",
                        data: {data: tmpData},
                    });

                } else {
                    bootbox.alert('Tidak ada data gagal sinkron untuk diunduh.');
                }

                return false;
            }

            // execute
            initTable();

            return {
                dataTable: $tableInstance,
                importExcel: importExcel,
                sinkronExcel: sinkronExcel,
                getExcelTemplate: getExcelTemplate,
                getExcelGagalSinkron: getExcelGagalSinkron,
            };
        })();
    }); // end of document ready 

    $(document).ready(function () {
        // window init
        $('.date-masked').val(getServerDate());
        $('.date-masked').inputmask('dd-mm-yyyy');
        $('.date').datetimepicker({
            format: 'dd-MM-yyyy',
            pickTime: false,
            autoclose: true
        });

        $(document).on('click', '#btnImportExcel', function () {
            mSinkronCutiExcel.importExcel();
        });

        $(document).on('click', '#btnGetExcelTemplate', function () {
            mSinkronCutiExcel.getExcelTemplate();
        });

        $(document).on('click', '#btnGetExcelGagalSinkronExcel', function () {
            mSinkronCutiExcel.getExcelGagalSinkron();
        });

        $(document).on('click', '#btnSinkronExcel', function (event) {
            let dataCuti = [];

            $('#tblSinkronCutiExcel .selectCuti:enabled:checked').each(function(i, elm) {
                let $currentTr = $(elm).closest('tr');

                dataCuti.push(mSinkronCutiExcel.dataTable.row($currentTr).data());
            });

            if(dataCuti.length <= 0) {
                bootbox.alert('Silakan pilih data cuti yang akan disinkronkan!');
                return false;
            }

            bootbox.confirm("Anda yakin akan melakukan sinkron data cuti yang dipilih/dicentang (" + dataCuti.length + " data)?", function(confirm) {
                if(confirm) {
                    mSinkronCutiExcel.sinkronExcel(dataCuti);
                }
            });
            event.stopImmediatePropagation();
        });

        $(document).on('click', '#select_all_sinkron_excel', function () {
            let checked = $(this).is(':checked');
            $('#tblSinkronCutiExcel .selectCuti').prop('checked', checked);
        });

        $(document).on('click', '#tblSinkronCutiExcel .selectCuti', function () {
            let checked = true;
            $('#tblSinkronCutiExcel .selectCuti').each(function () {
                if (!$(this).is(':checked')) {
                    checked = false;
                }
            });

            $('#select_all_sinkron_excel').prop('checked', checked);
        });

    }); // end of document ready
</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>