<div id="mdlCitoTanpaCrossmatch" class="modal hide fade modal-medium-width" tabindex="-1" role="dialog" aria-labelledby="mdlCitoTanpaCrossmatchLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlCitoTanpaCrossmatchLabel">Wo Labu Darah Cito Tanpa <i>Cross Match</i></h3>
    </div>
    <div class="modal-body">
        <div class="row-fluid well">
            <div class="row-fluid">
                <div class="row-fluid wrapper-judul">
                    <div class="span6">
                        <h4 class="judul">DATA WO LABU DARAH CITO TANPA <i>CROSS MATCH</i></h4>
                    </div>
                    <div class="span6">
                    </div>
                </div>
            </div>
            <div class="row-fluid">
                <div style="position: relative">
                    <div class="header_caption ui-widget-header ui-corner-top"></div>
                    <div id="tblLoadingAnimationHasilCitoTanpaCrossmatch" class="small-spinner" style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
                </div>
                <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
                    <table id="tblHasilCitoTanpaCrossmatch">
                        <!-- <thead>
                            <tr>
                                <th>No.</th>
                                <th>Tanggal Registrasi</th>
                                <th>No. Sampel</th>
                                <th>No. RM</th>
                                <th>No. Registrasi</th>
                                <th>Nama</th>
                                <th>Jenis Pelayanan</th>
                                <th>Poliklinik</th>
                                <th>Sub Poliklinik</th>
                                <th>Status</th>
                            </tr>
                        </thead> -->
                        <tbody id="tbdHasilCitoTanpaCrossmatch"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <div id="containerBtnAksiCitoTanpaCrossmatch">
            <button id="btnBatalCitoTanpaCrossmatch" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
        </div>
    </div>
</div> <!--END OF MODAL-->

<script type="text/javascript">
    let mNotifCitoTanpaCrossmatch = null;

    $(document).ready(function() {
        mNotifCitoTanpaCrossmatch = (function() {
            let self = this;
            let $tableInstance = null;
            let data = [];
            let notifInterval = 5 * 60 * 1000; // ms

            let initTable = function () {
                $tableInstance = $('#tblHasilCitoTanpaCrossmatch').DataTable({
                    scrollY: "400px",
                    scrollX: true,
                    //scrollCollapse: true,
                    paging: false,
                    dom: 'ft',
                    columns: [
                        {data: null, name: "no", title: "No.", className: 'col-right nowrap'},
                        {data: "tanggalReg", name: "tanggalReg", title: "Tanggal Registrasi", className: 'col-center nowrap', orderData: 10},
                        {data: "noSampel", name: "noSampel", title: "No. Sampel", className: 'col-center nowrap'},
                        {data: "noRm", name: "noRm", title: "No. RM", className: 'col-center nowrap'},
                        {data: "noReg", name: "noReg", title: "No. Registrasi", className: 'col-center nowrap'},
                        {data: "nama", name: "nama", title: "Nama", className: 'nowrap'},
                        {data: "jenisPelayananNama", name: "jenisPelayananNama", title: "Jenis Pelayanan", className: 'nowrap'},
                        {data: "poliklinikNama", name: "poliklinikNama", title: "Poliklinik", className: 'nowrap'},
                        {data: "subPoliklinikNama", name: "subPoliklinikNama", title: "Sub Poliklinik", className: 'nowrap'},
                        {data: "statusWoNama", name: "statusWoNama", title: "Status", className: 'nowrap'},
                        {data: "sortTanggalReg", visible: false},
                        {data: "noPermintaanKomponen", name: "noPermintaanKomponen", visible: false}
                    ],
                    rowCallback: function (row, data, index) {
                        var no = index + 1;

                        $(row).find('td:eq(0)').html(no);
                    }
                });

            }

            let reload = function () {
                let data = {};
                $.ajax({
                    url: '<?php echo site_url('uptd/trans_uji_serasi/loadDataCitoTanpaCrossmatch'); ?>',
                    type: 'post',
                    dataType: 'json',
                    data: data,
                    beforeSend: function () {
                        //showLoadingNotification("Sedang menyimpan. Mohon tunggu..");
                    },
                    success: function (response) {
                        $tableInstance.clear().draw();
                        if(response.status) {
                            data = response.data;

                            $tableInstance.rows.add(response.data).draw();

                            toastr.options = {
                                closeButton: false,
                                debug: false,
                                newestOnTop: true,
                                progressBar: true,
                                positionClass: "toast-top-right",
                                preventDuplicates: true,
                                showDuration: "300",
                                hideDuration: "1000",
                                timeOut: 60000,
                                extendedTimeOut: 20000,
                                showEasing: "swing",
                                hideEasing: "linear",
                                showMethod: "fadeIn",
                                hideMethod: "fadeOut",
                                heading: 'Informasi',
                                icon: 'info',
                            };

                            var msg = '';
                            msg += response.msg + '<br><br>';
                            msg += '<div style="width: 100%; text-align: center";>';
                            msg += '<button type="button" id="btnShowMdlCitoTanpaCrossmatch" class="btn btn-info"><i class="fa fa-lg fa-list-alt"></i> <b>Lihat Data</b></button>';
                            msg += '</div>';

                            toastr.warning(msg, "<h4>Informasi:</h4>");
                        }

                    },
                    error: function () {

                        // bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                    },
                    complete: function () {

                        //hideLoadingNotification();
                        setTimeout(reload, notifInterval);
                    }
                });
            }

            initTable();

            return {
                dataTable: $tableInstance,
                reload: reload,
                data: data
            };

        })();
    });

    $(document).ready(function () {

        $(document).on('shown', '#mdlCitoTanpaCrossmatch', function () {
            mNotifCitoTanpaCrossmatch.dataTable.columns.adjust();
        });

        $(document).on('click', '#btnShowMdlCitoTanpaCrossmatch', function () {
            $('#mdlCitoTanpaCrossmatch').modal('show');
        });

        mNotifCitoTanpaCrossmatch.reload();

    }); // end of document ready
</script>