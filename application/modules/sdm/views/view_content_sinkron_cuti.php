<div class="row-fluid well">
    <form id="frmFilterRopeg" class="form-horizontal" onsubmit="return false;">
        <div class="span6">
            <div class="control-group">
                <label class="control-label" for="pegawai">Nama Pegawai</label>
                <div class="controls">
                    <input type="hidden" id="pegawai" name="pegawai" placeholder="Pilih Pegawai">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label">
                    <!-- <input type="radio" id="periodeBulanTahun" name="periode" value="periodeBulanTahun" checked>&nbsp; -->
                    Bulan/Tahun
                </label>
                <div class="controls">
                    <div class="input-prepend">
                    <!--<span class="add-on">Bulan</span>-->
                        <select id="bulan" name="bulan" class="input-small">
                            <?php
                            $arrBulan = arrayBulanIndonesia();
                            foreach ($arrBulan as $key => $value) {
                                if ($key == date('m')) {
                                    echo '<option value="' . $key . '" selected>' . $value . '</option>';
                                } else {
                                    echo '<option value="' . $key . '">' . $value . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <span style="margin: 0px 2px 0px 2px"></span>
                    <div class="input-prepend">
                            <!--<span class="add-on">Tahun</span>-->
                        <?php dropdownTahun('id="tahun" name="tahun" class="input-small"', $options = array('startYear' => 2024, 'addYear' => 1), date("Y")); ?>
                    </div>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="jenisCutiSinkron">Jenis Cuti</label>
                <div class="controls">
                    <?php dropdownRefJenisCuti('id="jenisCutiSinkron" name="jenisCuti"', array('emptyFirstOption' => TRUE, 'emptyFirstOptionText' => '--Tampilkan Semua--')); ?>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="statusDisetujuiSinkron">Status Persetujuan</label>
                <div class="controls">
                    <select id="statusDisetujuiSinkron" name="statusDisetujui" class="">
                        <option value="">--Tampilkan Semua--</option>
                        <option value="0">Belum Disetujui</option>
                        <option value="1" selected>Sudah Disetujui</option>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for=""></label>
                <div class="controls">
                    <button type="button" id="btnSubmitFilterRopeg" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Tampilkan</button>
                </div>
            </div>
        </div>
    </form>
</div>
<div class="row-fluid well">
    <div class="row-fluid wrapper-judul">
        <div class="span6">
            <h4 class="judul">HASIL PENCARIAN DATA CUTI ROPEG</h4>
        </div>
        <div class="span6">
            <div class="btn-group right" style="margin-top: 6px; ">
                <button type="button" id="btnSinkron" class="btn btn-success"><i class="fa fa-lg fa-refresh"></i> Sinkron Cuti</button>
                <button type="button" id="btnGetExcelGagalSinkron" class="btn btn-danger"><i class="fa fa-lg fa-download"></i> Unduh Data Gagal Sinkron</button>
            </div>
        </div>
    </div>
    <table id="tblSinkronCuti" class="table table-bordered" style="width: 100%">
        <thead>
            <tr>
                <th>No</th>
                <th><label><input type="checkbox" id="select_all"></label></th>
                <th>Nama Pegawai</th>
                <th><?=strtoupper(LABEL_NIP)?></th>
                <th>Tanggal Awal</th>
                <th>Tanggal Akhir</th>
                <th>Lama Cuti (Hari)</th>
                <th>Jenis Cuti</th>
                <th>Status Persetujuan Ropeg</th>
                <th>Alasan</th>
                <th>Ket. Sinkron</th>
            </tr>
        </thead>
    </table>
</div>

<script type="text/javascript">
    let mSinkronCuti = null;

    $(document).ready(function () {
        mSinkronCuti = (function () {
            let $tableInstance = null;
            let $pegawai = null;

            let initTable = function () {
                $tableInstance = $('#tblSinkronCuti').DataTable({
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
                        {
                            data: null,
                            className: 'nowrap',
                            targets: 9,
                            render: function (data, type, full, meta) {
                                return full.mulai_cuti.split('-').reverse().join('-');
                            },

                        },
                        {
                            data: null,
                            className: 'nowrap',
                            targets: 10,
                            render: function (data, type, full, meta) {
                                return full.selesai_cuti.split('-').reverse().join('-');
                            },
                        },
                        {data: "lama_cuti", className: 'nowrap dt-center'},
                        {data: "jns_cuti", className: 'nowrap'},
                        {
                            data: null,
                            className: 'nowrap',
                            targets: 10,
                            render: function (data, type, full, meta) {
                                return full.status_tte_pejabat == '1' ? 'Sudah Disetujui': 'Belum Disetujui';
                            },
                        },
                        {data: "alasan"},
                        {
                            data: "keterangan_sinkron",
                            className: 'nowrap',
                        },
                        {data: "mulai_cuti", className: 'nowrap', visible: false},
                        {data: "selesai_cuti", className: 'nowrap', visible: false}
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

            function initSelectPegawai() {
                $pegawai = $('#pegawai').select2({
                    placeholder: "--Tampilkan Semua--",
                    minimumInputLength: 2,
                    allowClear: true,
                    width: '350px',
                    ajax: {
                        url: "<?php echo site_url('sdm/trans_sinkron_cuti/getPegawaiNipByParams'); ?>",
                        type: 'post',
                        dataType: 'json',
                        quietMillis: 250,
                        data: function (term, page) { // page is the one-based page number tracked by Select2
                            return {
                                key: term, //search term
                            };
                        },
                        results: function (data, page) {
                            return {results: data.data};
                        }
                    },
                });
            }

            let submitFilter = function () {
                showLoadingNotification();
                $('#select_all').prop('checked', false);

                $.ajax({
                    url: '<?php echo site_url('sdm/trans_sinkron_cuti/loadData'); ?>',
                    type: 'post',
                    data: $('#frmFilterRopeg').serializeObject(),
                    dataType: 'json',
                }).done(function (response) {
                    $tableInstance.clear().draw();

                    if (response.status) {
                        $tableInstance.rows.add(response.data).draw();
                        
                    } else {
                        bootbox.alert(response.msg);
                    }
                }).always(function () {
                    hideLoadingNotification();
                });
            };

            let sinkronRopeg = function (data, current, successCount, failCount) {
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
                    $('#select_all').prop('checked', false);

                    return;
                }

                $.ajax({
                    url: '<?php echo site_url('sdm/trans_sinkron_cuti/sinkronDataCutiRow'); ?>',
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
                    sinkronRopeg(data, current, successCount, failCount);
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
            initSelectPegawai();

            return {
                dataTable: $tableInstance,
                submitFilter: submitFilter,
                sinkronRopeg: sinkronRopeg,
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

        $(document).on('click', '#btnSubmitFilterRopeg', function () {
            mSinkronCuti.submitFilter();
        });

        $(document).on('click', '#btnSinkron', function (event) {
            let dataCuti = [];

            $('#tblSinkronCuti .selectCuti:enabled:checked').each(function(i, elm) {
                let $currentTr = $(elm).closest('tr');

                dataCuti.push(mSinkronCuti.dataTable.row($currentTr).data());
            });

            if(dataCuti.length <= 0) {
                bootbox.alert('Silakan pilih data cuti yang akan disinkronkan!');
                return false;
            }

            bootbox.confirm("Anda yakin akan melakukan sinkron data cuti yang dipilih/dicentang (" + dataCuti.length + " data)?", function(confirm) {
                if (confirm) {
                    mSinkronCuti.sinkronRopeg(dataCuti);
                }
            });
            event.stopImmediatePropagation();
        });

        $(document).on('click', '#select_all', function () {
            let checked = $(this).is(':checked');
            $('#tblSinkronCuti .selectCuti').prop('checked', checked);
        });

        $(document).on('click', '#tblSinkronCuti .selectCuti', function () {
            let checked = true;
            $('#tblSinkronCuti .selectCuti').each(function () {
                if (!$(this).is(':checked')) {
                    checked = false;
                }
            });

            $('#select_all').prop('checked', checked);
        });

        $(document).on('click', '#btnGetExcelGagalSinkron', function () {
            mSinkronCuti.getExcelGagalSinkron();
        });

    }); // end of document ready
</script>