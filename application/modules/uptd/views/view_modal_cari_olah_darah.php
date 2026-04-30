<div id="mdlCariKantongDarah" class="modal hide fade modal-medium-width" tabindex="-1" role="dialog" aria-labelledby="mdlCariKantongDarahLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlCariKantongDarahLabel">Cari Data</h3>
    </div>
    <div class="modal-body">
        <form id="frmCariKantongDarah" method="POST" action="#" class="form-inline">
            <div class="inputContainer">
                <input type="checkbox" id="cbCariTglAftap" name="cbCariTglAftap">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputCariTglAftap">Tanggal Aftap</label>
                    </span>
                    <div id="dateCariTglRegDonorAftap" class="input-append date">
                        <input type="text" id="inputCariTglAftap" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tglAwalAftap" data-placement="bottom">
                        <span class="add-on">
                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                        </span>
                    </div>
                </div>
                <span>s/d</span>
                <div id="dateCariTglRegDonorAftapAkhir" class="input-append date" style="margin-top: -1px;">
                    <input type="text" id="inputCariTglAftapAkhir" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tglAkhirAftap" data-placement="bottom">
                    <span class="add-on">
                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                    </span>
                </div>
            </div>
            <div class="inputContainer">
                <input type="checkbox" id="cbCariBarcodeKantongDarah" name="cbCariBarcodeKantongDarah">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputCariBarcodeKantongDarah"><i>Barcode</i></label>
                    </span>
                    <input id="inputCariBarcodeKantongDarah" type="text" name="barcodeKantongDarah">
                </div>
            </div>
            <div class="inputContainer">
                <input type="checkbox" id="cbCariNoKantongDarah" name="cbCariNoKantongDarah">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputCariNoKantongDarah">No. Kantong Darah</label>
                    </span>
                    <input id="inputCariNoKantongDarah" type="text" name="noKantongDarah">
                </div>
            </div>
            <div class="inputContainer">
                <input type="checkbox" id="cbCariJenisDarahKode" name="cbCariJenisDarahKode">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="selectCariJenisDarahKode">Jenis Komponen Darah</label>
                    </span>
                    <select id="selectCariJenisDarahKode"  class="" name="jenisDarahKode"></select>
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
                            <button type="button" id="btnSubmitCariKantongDarah" class="btn btn-success"><i class="fa fa-lg fa-search"></i> Cari</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row-fluid">
                <div style="position: relative">
                    <div class="header_caption ui-widget-header ui-corner-top"></div>
                    <div id="tblLoadingAnimationHasilCariKantongDarah" class="small-spinner" style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
                </div>
                <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
                    <table id="tblHasilCariKantongDarah">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>No. <i>Barcode</i></th>
                                <th>No. Kantong Darah</th>
                                <th>Jenis Komponen Darah</th>
                                <th>Tanggal Pengolahan</th>
                                <th>Golongan Darah</th>
                                <th>Tanggal Terima</th>
                            </tr>
                        </thead>
                        <tbody id="tbdHasilCariKantongDarah"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <div id="containerBtnAksiCariKantongDarah">
            <button id="btnBatalCariKantongDarah" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
        </div>
    </div>
</div> <!--END OF MODAL-->

<script type="text/javascript">

    $(document).ready(function () {

        // set to global variable
        window.$tblHasilCariKantongDarah = $('#tblHasilCariKantongDarah').DataTable({
            scrollY: "400px",
            scrollX: false,
            //scrollCollapse: true,
            paging: false,
            dom: 't',
            ajax: {
                url: '<?php echo site_url('uptd/trans_olah_darah/cariDataKantongDarah'); ?>',
                type: 'post',
                data: function () {
                    return $('#frmCariKantongDarah').serializeObject();
                }
            },
            columns: [
                {data: null, name: "no", className: 'col-right nowrap'},
                {
                    data: "barcodeKantongDarah",
                    name: "barcodeKantongDarah",
                    className: 'col-center nowrap'
                },
                {
                    data: "noKantongDarah",
                    name: "noKantongDarah",
                    className: 'col-center nowrap'
                },
                {
                    data: "jenisDarahNama",
                    name: "jenisDarahNama",
                    className: 'col-center nowrap'
                },
                {data: "tanggalOlahDarah", name: "tanggalOlahDarah", className: 'col-center nowrap', orderData: 7},
                {data: "golonganDarahNama", name: "golonganDarahNama", className: 'col-center nowrap'},
                {data: "tanggalTerima", name: "tanggalTerima", className: 'col-center nowrap', orderData: 8},
                {data: "sortTanggalOlahDarah", visible: false},
                {data: "sortTanggalTerima", visible: false}
            ],
            rowCallback: function (row, data, index) {
                var no = index + 1;

                $(row).find('td:eq(0)').html(no);
            }
        });

        $(document).on('shown', '#mdlCariKantongDarah', function () {
            $('#cbCariNamaDonorKantongDarah').prop('checked', true);
            $('#inputCariNamaDonorKantongDarah').focus();
            $tblHasilCariKantongDarah.columns.adjust();

        });

        $(document).on('hidden', '#mdlCariKantongDarah', function () {
            clearFields('frmCariKantongDarah');
            $tblHasilCariKantongDarah.clear().draw();
        });

        $(document).on('click', '#btnSubmitCariKantongDarah', function () {
            $('#tblLoadingAnimationHasilCariKantongDarah').show();
            $tblHasilCariKantongDarah.ajax.reload(function (response) {
                if (!response.status) {
                    toastr.error(response.msg);
                }

                $('#tblLoadingAnimationHasilCariKantongDarah').hide();
            });
        });

        $('#frmCariKantongDarah').find('input, select, textarea').each(function () {
            var $this = $(this);

            if ($this.is('[type="checkbox"]')) {
                $this.on('change', function () {
                    if ($this.is(':checked')) {
                        $this.next().find('input').focus();
                    } else {
                        $this.next().find('input').val('');
                    }
                });
            } else {
                $this.on('focus', function () {
                    $this.closest('div.inputContainer').find('[type="checkbox"]').prop('checked', true);
                });

                $this.on('keydown', function (e) {
                    if (e.keyCode == 13) {
                        $('#btnSubmitCariKantongDarah').click();
                    }
                });
            }
        });
        
        var optionsJenisDarah = jsonToOptions(<?php jsonJenisDarah(TRUE); ?>);
        $('#selectCariJenisDarahKode').html(optionsJenisDarah);
        

    }); // end of document ready
</script>