<div class="row-fluid well">
    <form id="frmFilterKirimKredensialKK" class="form-horizontal" onsubmit="return false;">
        <input type="hidden" class="form-control" id="id_elpage_kk" name="id_elpage" placeholder="id_elpage" value="<?php echo trim(set_value('id', isset($loginAsSuperpage) ? $loginAsSuperpage : '')); ?>">
        <div class="span6">
            <div class="control-group">
                <label class="control-label" for="jenisSubTipePegawaiKK">Sub Tipe Pegawai Medis</label>
                <div class="controls">
                    <select id="jenisSubTipePegawaiKK" name="jenisSubTipePegawai" class="">
                        <option value="" selected="">-- Semua --</option>
                        <option value="1">Dokter</option>
                        <option value="3">Perawat/Bidan</option>
                        <option value="4">Nakes Lain</option>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for=""></label>
                <div class="controls">
                    <button type="button" id="btnCariFilterKK" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Tampilkan</button>
                </div>
            </div>
        </div>
    </form>
</div>
<div class="row-fluid well">
    <div class="row-fluid wrapper-judul">
        <div class="span6">
            <h4 class="judul">PENGAJUAN KREDENSIAL YANG TELAH DISETUJUI</h4>
        </div>
        <div class="span6">
            <div class="btn-group right" style="margin-top: 6px; ">
                <button type="button" id="btnKirimKredensial" class="btn btn-success"><i class="fa fa-lg fa-send"></i> Kirim Persetujuan</button>
            </div>
        </div>
    </div>
    <table id="tblKirimKredensial" class="table table-bordered" style="width: 100%">
        <thead>
            <tr>
                <th>No</th>
                <th><label><input type="checkbox" id="select_all"></label></th>
                <th>Tanggal Pengajuan</th>
                <th>Jenis Pengajuan</th>
                <th>NIP</th>
                <th>Nama Pegawai</th>
                <th>Satuan Kerja</th>
            </tr>
        </thead>
    </table>
</div>

<script type="text/javascript">
    let _kirimKredensial = null;

    $(document).ready(function () {
        _kirimKredensial = (function () {
            let $tableInstance = null;

            let initTable = function () {
                $tableInstance = $('#tblKirimKredensial').DataTable({
                    scrollY: "460px",
                    scrollX: true,
                    //scrollCollapse: true,
                    paging: false,
                    dom: 't',
                    columns: [
                        {data: null, className: 'dt-center nowrap'},
                        {
                            data: null,
                            className: 'nowrap dt-center',
                            render: function (data, type, full, meta) {
                                return '<label class="no-margin-bottom"><input type="checkbox" class="checkbox selectPersetujuanKredensial"></label>';
                            },
                            orderable: false
                        },
                        {
                            data: "TANGGAL_PENGAJUAN",
                            className: 'dt-center nowrap',
                            orderData: 1
                        },
                        {
                            data: "JENIS_PENGAJUAN",
                            className: 'dt-center nowrap'
                        },
                        {
                            data: "MPG_NIP",
                            className: 'dt-center nowrap'
                        },
                        {
                            data: "NAMA_PEGAWAI",
                            className: 'nowrap'
                        },
                        {
                            data: "MSU_NAMA",
                            className: 'nowrap'
                        }
                    ],
                    rowCallback: function (row, data, index) {
                        let no = index + 1;
                        $(row).find('td:eq(0)').html(no);
                    },
                    initComplete: function (settings, json) {
                    }
                }); // end of DataTable
            };

            let submitFilter = function () {
                showLoadingNotification();
                $('#select_all').prop('checked', false);

                $.ajax({
                    url: '<?php echo site_url('sdm/approval_kredensial_mitra_bestari/loadData'); ?>',
                    type: 'post',
                    data: $('#frmFilterKirimKredensialKK').serializeObject(),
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

            let kirimPersetujuanKredensial = function (data) {
                let total = data.length;

                // if (typeof current === 'undefined') {
                //     showLoadingNotification('Sedang memproses data. Mohon tunggu.. ');
                //     $('div#loading #loading-notif').after('<span id="percentInfo" class="label label-important">0%</span>');
                //     current = 0;
                //     successCount = 0;
                //     failCount = 0;
                // }

                // if (current >= total) {
                //     hideLoadingNotification();
                //     bootbox.alert('Sinkronisasi selesai.<br>Berhasil: ' + successCount + ', Gagal: ' + failCount);
                //     $('#percentInfo').remove();
                //     $('#select_all').prop('checked', false);

                //     return;
                // }
                console.log(data);
                $.ajax({
                    url: '<?php echo site_url('sdm/monitoring_pengajuan_kredensial/submitPersetujuanKredensial'); ?>',
                    type: 'post',
                    data:  {
                        dataKredensial: data
                    },
                    dataType: 'json',
                    success: function (response) {
                        if(response.status){
                            submitFilter();
                            toastr.success(response.msg);
                        }else{
                            toastr.warning(response.msg);
                        }
                    },
                    error: function (jqXHR) {
                        console.log("status: " + jqXHR.statusText);
                    },
                    beforeSend: function () {
                        $("#selectPegawaiSpinner").show();
                    },
                    complete: function () {
                        $("#selectPegawaiSpinner").hide();
                    },
                })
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
            // initSelectPegawai();

            return {
                dataTable: $tableInstance,
                submitFilter: submitFilter,
                kirimPersetujuanKredensial: kirimPersetujuanKredensial,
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

        $(document).on('click', '#btnCariFilterKK', function () {
            _kirimKredensial.submitFilter();
        });

        $(document).on('click', '#btnKirimKredensial', function (event) {
            let dataKredensial = [];

            $('#tblKirimKredensial .selectPersetujuanKredensial:enabled:checked').each(function(i, elm) {
                let $currentTr = $(elm).closest('tr');

                dataKredensial.push(_kirimKredensial.dataTable.row($currentTr).data());
            });

            if(dataKredensial.length <= 0) {
                bootbox.alert('Silakan pilih data Pengajuan Kredensial yang akan dikirim!');
                return false;
            }

            bootbox.confirm("Anda yakin akan mengirim data Persetujuan yang dipilih/dicentang (" + dataKredensial.length + " data)?", function(confirm) {
                if (confirm) {
                    _kirimKredensial.kirimPersetujuanKredensial(dataKredensial);
                }
            });
            event.stopImmediatePropagation();
        });

        $(document).on('click', '#select_all', function () {
            let checked = $(this).is(':checked');
            $('#tblKirimKredensial .selectPersetujuanKredensial').prop('checked', checked);
        });

        $(document).on('click', '#tblKirimKredensial .selectPersetujuanKredensial', function () {
            let checked = true;
            $('#tblKirimKredensial .selectPersetujuanKredensial').each(function () {
                if (!$(this).is(':checked')) {
                    checked = false;
                }
            });

            $('#select_all').prop('checked', checked);
        });

        $(document).on('click', '#btnGetExcelGagalSinkron', function () {
            _kirimKredensial.getExcelGagalSinkron();
        });

    }); // end of document ready
</script>