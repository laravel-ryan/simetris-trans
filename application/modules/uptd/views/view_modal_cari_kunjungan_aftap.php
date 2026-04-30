<div id="mdlCariAftap" class="modal hide fade modal-medium-width" tabindex="-1" role="dialog" aria-labelledby="mdlCariAftapLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlCariAftapLabel">Cari Data</h3>
    </div>
    <div class="modal-body">
        <form id="frmCariAftap" method="POST" action="#" class="form-inline">
            <div class="row-fluid">
                <div class="span6">
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariTglRegDonorAftap" name="cbCariTglRegDonor">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariTglRegDonorAftap">Tanggal Registrasi</label>
                            </span>
                            <div id="dateCariTglRegDonorAftap" class="input-append date">
                                <input type="text" id="inputCariTglRegDonorAftap" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tglAwal" data-placement="bottom">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </div>
                        <span>s/d</span>
                        <div id="dateCariTglRegDonorAkhirAftap" class="input-append date" style="margin-top: -1px;">
                            <input type="text" id="inputCariTglRegDonorAkhirAftap" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tglAkhir" data-placement="bottom">
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                            </span>
                        </div>                
                    </div>            
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariNoKartuDonorAftap" name="cbCariNoKartuDonor">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariNoKartuDonorAftap">No. Kartu Donor</label>
                            </span>
                            <input id="inputCariNoKartuDonorAftap" type="text" name="cariNoKartuDonor">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariNamaDonorAftap" name="cbCariNamaDonor" checked>  
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariNamaDonorAftap">Nama Donor</label>
                            </span>
                            <input id="inputCariNamaDonorAftap" type="text" name="cariNamaDonor">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariApheresis" name="cbCariApheresis" value="1">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="cbCariApheresis">Donor Apheresis</label>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="span6">                              
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariAlamatDonorAftap" name="cbCariAlamatDonor">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariAlamatDonorAftap">Alamat</label>
                            </span>
                            <input id="inputCariAlamatDonorAftap" type="text" name="cariAlamatDonor">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariBarcodeKantongDarah" name="cbCariBarcodeKantongDarah">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariBarcodeKantongDarah"><i>Barcode</i></label>
                            </span>
                            <input id="inputCariBarcodeKantongDarah" type="text" name="cariBarcodeKantongDarah">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariNoKantongDarah" name="cbCariNoKantongDarah">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariNoKantongDarah">No. Kantong Darah</label>
                            </span>
                            <input id="inputCariNoKantongDarah" type="text" name="cariNoKantongDarah">
                        </div>
                    </div>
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
                            <button type="button" id="btnSubmitCariAftap" class="btn btn-success"><i class="fa fa-lg fa-search"></i> Cari</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row-fluid">
                <div style="position: relative">
                    <div class="header_caption ui-widget-header ui-corner-top"></div>
                    <div id="tblLoadingAnimationHasilCariAftap" class="small-spinner" style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
                </div>
                <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
                    <table id="tblHasilCariAftap">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>No. Kartu Donor</th>
                                <th>Tgl. Registrasi</th>
                                <th>Nama</th>
                                <th>Jenis Kelamin</th>
                                <th>Golongan Darah</th>
                                <th><i>Barcode</i></th>
                                <th>Tanggal Lahir / Umur</th>
                                <th>Alamat Rumah</th>
                                <th>No. HP</th>
                            </tr>
                        </thead>
                        <tbody id="tbdHasilCariAftap"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <div id="containerBtnAksiCariAftap">
            <button id="btnBatalCariAftap" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
        </div>
    </div>
</div> <!--END OF MODAL-->

<script type="text/javascript">

    $(document).ready(function () {

        // set to global variable
        window.$tblHasilCariAftap = $('#tblHasilCariAftap').DataTable({
            scrollY: "400px",
            scrollX: false,
            //scrollCollapse: true,
            paging: false,
            dom: 't',
            ajax: {
                url: '<?php echo site_url('uptd/trans_aftap/cariDataKunjunganAftap'); ?>',
                type: 'post',
                data: function () {
                    return $('#frmCariAftap').serializeObject();
                }
            },
            columns: [
                {data: null, name: "no"},
                {data: "noKartu", className: 'col-center'},
                {data: "tglRegKunjungan", className: 'col-center', orderData: 9},
                {data: "namaDonor"},
                {data: "jenisKelamin"},
                {data: "golonganDarahNama"},
                {data: "barcodeKantongDarah"},
                {data: "tglLahirUmur", orderData: 10},
                {data: "alamat"},
                {data: "noHp"},
                {data: "sortTglRegKunjungan", visible: false}
            ],
            rowCallback: function (row, data, index) {
                var no = index + 1;

                $(row).find('td:eq(0)').html(no);
            }
        });

        $(document).on('shown', '#mdlCariAftap', function () {
            $('#cbCariNamaDonorAftap', '#mdlCariAftap').prop('checked', true);
            $('#cbCariTglRegDonorAftap', '#mdlCariAftap').prop('checked', true);
            $('#inputCariNamaDonorAftap', '#mdlCariAftap').focus();
            $('input.date-masked', '#mdlCariAftap').val(getServerDate());
            
            $tblHasilCariAftap.columns.adjust();

        });

        $(document).on('hidden', '#mdlCariAftap', function () {
            clearFields('frmCariAftap');
            $tblHasilCariAftap.clear().draw();
        });

        $(document).on('click', '#btnSubmitCariAftap', function () {

            $('#tblLoadingAnimationHasilCariAftap').show();
            $tblHasilCariAftap.ajax.reload(function (response) {
                if (!response.status) {
                    toastr.error(response.msg);
                }

                $('#tblLoadingAnimationHasilCariAftap').hide();
            });
        });

        $('#frmCariAftap').find('input, select, textarea').each(function () {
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
                        $('#btnSubmitCariAftap').click();
                    }
                });
            }
        });

    }); // end of document ready
</script>