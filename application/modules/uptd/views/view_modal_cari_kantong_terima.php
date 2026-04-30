<div id="mdlCariKantongKirim" class="modal hide fade modal-medium-width" tabindex="-1" role="dialog" aria-labelledby="mdlCariKantongKirim" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlCariKantongKirimLabel">Daftar Kantong Kirim</h3>
    </div>
    <div class="modal-body">
        <form id="frmCariKantongKirim" method="POST" action="#" class="form-inline">
            <div class="inputContainer">
                <input type="checkbox" id="cbCariTglKantongKirim" name="cbCariTglKantongKirim">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputCariTglKantongKirim">Tanggal Registrasi</label>
                    </span>
                    <div id="dateCariTglKantongKirimAwal" class="input-append date">
                        <input type="text" id="inputCariTglRegDonorAwal" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tglAwal" data-placement="bottom">
                        <span class="add-on">
                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                        </span>
                    </div>
                </div>
                <span>s/d</span>
                <div id="dateCariTglKantongKirimAkhir" class="input-append date" style="margin-top: -1px;">
                    <input type="text" id="inputCariTglRegDonorAkhir" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tglAkhir" data-placement="bottom">
                    <span class="add-on">
                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                    </span>
                </div>                
            </div>
            <div class="inputContainer">
                <input type="checkbox" id="cbCariBarcodeKantongKirim" name="cbCariBarcodeKantongKirim">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputCariBarcodeKantongKirim">No. <i>Barcode</i></label>
                    </span>
                    <input id="inputCariBarcodeKantongKirim" type="text" name="barcodeKantongKirim">
                </div>
            </div>
        </form>

        <div class="row-fluid well">
            <div class="row-fluid">
                <div class="row-fluid wrapper-judul">
                    <div class="span6">
                        <h4 class="judul">HASIL PENCARIAN</h4>
                    </div>
                    <div class="span6">
                        <div class="btn-group right" style="margin-top: 6px; ">
                            <button type="button" id="btnSubmitCariKantongKirim" class="btn btn-success"><i class="fa fa-lg fa-search"></i> Cari</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row-fluid">
                <div style="position: relative">
                    <div id="tblLoadingAnimationHasilCariKantongKirim" class="small-spinner" style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
                </div>
                <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
                    <table id="tblHasilCariKantongKirim">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>No. <i>Barcode</i></th>
                                <th>No. Kantong Darah</th>
                                <th>Golongan Darah</th>
                                <th>Jenis Komponen Darah</th>
                                <th>Jenis Kantong</th>
                                <th>Volume Darah (ml)</th>
                                <th>Kondisi Kantong</th>
                                <th>Suhu Kantong Darah (<sup>o</sup>C)</th>
                            </tr>
                        </thead>
                        <tbody id="tbdHasilCariKantongKirim"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <div id="containerBtnAksiCariKunjunganDonor">
            <button id="btnBatalCariKantongKirim" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
        </div>
    </div>
</div> <!--END OF MODAL-->

<script type="text/javascript">

    $(document).ready(function () {

        // set to global variable
        window.tblHasilCariKantongKirim = $('#tblHasilCariKantongKirim').DataTable({
            scrollY: "400px",
            scrollX: false,
            //scrollCollapse: true,
            paging: false,
            dom: 't',
            ajax: {
                url: '<?php echo site_url('uptd/trans_penerimaan_pengolahan/cariKantongKirim'); ?>',
                type: 'post',
                data: function () {
                    return $('#frmCariKantongKirim').serializeObject();
                }
            },
            columns: [
                {data: null, name: "no"},
                {data: "noBarcode", className: 'col-center'},
                {data: "noKantong"},
                {data: "namaGolonganDarah"},
                {data: "namaJenisDarah"},
                {data: "namaJenisKantong"},
                {data: "namaVolumeLabu"},
                {data: "namaKondisiKemasanKirim"},
                {data: "suhuKemasanKirim"},
                {data: "idKirim", visible: false},
            ],
            rowCallback: function (row, data, index) {
                var no = index + 1;
                $(row).find('td:eq(0)').html(no);
            }
        });

        $(document).on('shown', '#mdlCariKantongKirim', function () {
            $('#cbCariTglKantongKirim').prop('checked', true);
            $('.date-masked', '#mdlCariKantongKirim').val(getServerDate());
            tblHasilCariKantongKirim.clear().draw();
            tblHasilCariKantongKirim.columns.adjust();
        });

        $(document).on('hidden', '#mdlCariKantongKirim', function () {
            clearFields('frmCariKantongKirim');
            tblHasilCariKantongKirim.clear().draw();
        });

        $(document).on('click', '#btnSubmitCariKantongKirim', function () {
            $('#tblLoadingAnimationHasilCariKantongKirim').show();
            tblHasilCariKantongKirim.ajax.reload(function (response) {
                if (!response.status) {
                    toastr.error(response.msg);
                }
                $('#tblLoadingAnimationHasilCariKantongKirim').hide();
            });
        });

        $('#frmCariKunjunganDonor').find('input, select, textarea').each(function () {
            var $this = $(this);

            if ($this.is('[type="checkbox"]')) {
                $this.on('change', function () {
                    if ($this.is(':checked')) {
                        $this.next().find('input').focus();
                    } else {
                        $this.next().find('input').not('.date-masked').val('');
                    }
                });
            } else {
                $this.on('focus', function () {
                    $this.closest('div.inputContainer').find('[type="checkbox"]').prop('checked', true);
                });

                $this.on('keydown', function (e) {
                    if (e.keyCode == 13) {
                        $('#btnSubmitCariKunjunganDonor').click();
                    }
                });
            }
        });

    }); // end of document ready
</script>