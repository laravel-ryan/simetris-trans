<div id="mdlCariDonor" class="modal hide fade modal-medium-width" tabindex="-1" role="dialog" aria-labelledby="mdlCariDonorLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlCariDonorLabel">Cari Data</h3>
    </div>
    <div class="modal-body">
        <form id="frmCariDonor" method="POST" action="#" class="form-inline">
            <div class="row-fluid">
                <div class="span6">
                    <div class="inputContainer">
                        <input type="checkbox" id="cb_cari_no_kartu_donor" name="cb_cari_no_kartu_donor">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariNoKartuDonor">No. Kartu Donor</label>
                            </span>
                            <input id="inputCariNoKartuDonor" type="text" name="cari_no_kartu_donor">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cb_cari_nik" name="cb_cari_nik">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariNik">NIK</label>
                            </span>
                            <input id="inputCariNik" type="text" name="cari_nik" class="number-masked">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cb_cari_nama_donor" name="cb_cari_nama_donor" checked>
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariNamaDonor">Nama Donor</label>
                            </span>
                            <input id="inputCariNamaDonor" type="text" name="cari_nama_donor">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cb_cari_tgl_lahir_donor" name="cb_cari_tgl_lahir_donor">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="input_cari_tgl_lahir_donor">Tanggal Lahir</label>
                            </span>
                            <div id="dateCariTglLahirDonor" class="input-append date">
                                <input type="text" id="input_cari_tgl_lahir_donor" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="cari_tgl_lahir_donor" data-placement="bottom">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cb_cari_alamat_donor" name="cb_cari_alamat_donor">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariAlamatDonor">Alamat</label>
                            </span>
                            <input id="inputCariAlamatDonor" type="text" name="cari_alamat_donor">
                        </div>
                    </div>
                </div>
                <div class="span6">
                    <div class="inputContainer">
                        <input type="checkbox" id="cb_cari_no_kantong" name="cb_cari_no_kantong">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariNoKantong">No. Kantong Fisik</label>
                            </span>
                            <input id="inputCariNoKantong" type="text" name="cari_no_kantong">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cb_cari_barcode_kantong" name="cb_cari_barcode_kantong">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariBarcodeKantong">No. Barcode Kantong</label>
                            </span>
                            <input id="inputCariBarcodeKantong" type="text" name="cari_barcode_kantong">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cb_cari_rhesus" name="cb_cari_rhesus">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="cb_cari_rhesus">Rhesus</label>
                            </span>
                            <label class="checkbox">
                                <input id="rhesusPositif" type="radio" name="cari_rhesus" value="1" checked> Positif
                            </label>
                            <label class="checkbox">
                                <input id="rhesusNegatif" type="radio" name="cari_rhesus" value="2"> Negatif
                            </label>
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
                            <button type="button" id="btnSubmitCari" class="btn btn-success"><i class="fa fa-lg fa-search"></i> Cari</button>
                        </div>
                    </div>
                </div>
            </div>    
            <div class="row-fluid">
                <div style="position: relative">
                    <div class="header_caption ui-widget-header ui-corner-top"></div>
                    <div id="tblLoadingAnimationHasilCariDonor" class="small-spinner" style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
                </div>
                <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
                    <table id="tblHasilCariDonor">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>No. Kartu Donor</th>
                                <th>Nama</th>
                                <th>Jenis Kelamin</th>
                                <th>Golongan Darah</th>
                                <th>Tanggal Lahir / Umur</th>
                                <th>Alamat Rumah</th>
                                <th>No. HP</th>
                            </tr>
                        </thead>
                        <tbody id="tbdHasilCariDonor"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <div id="containerBtnAksiCariDonor">
            <button id="btnBatalCariDonor" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
        </div>
    </div>
</div> <!--END OF MODAL-->

<script type="text/javascript">

    $(document).ready(function () {

        // LAZY INIT: Only initialize DataTable when modal is shown for first time
        //$('.number-masked', '#mdlCariDonor').inputmask('integer', {rightAlign: false});
            if (!window.$tblHasilCariDonor) {
                window.$tblHasilCariDonor = $('#tblHasilCariDonor').DataTable({
                    scrollY: "400px",
                    scrollX: false,
                    //scrollCollapse: true,
                    paging: false,
                    dom: 't',
                    deferLoading: 0,  // CRITICAL: Don't auto-load on init!
                    ajax: {
                        url: '<?php echo site_url('uptd/trans_reg_donor/cari_data_donor'); ?>',
                        type: 'post',
                        data: function () {
                            return $('#frmCariDonor').serializeObject();
                        }
                    },
                    columns: [
                        {data: null, name: "no"},
                        {data: "no_kartu", className: 'col-center'},
                        {data: "nama_donor"},
                        {data: "jenis_kelamin"},
                        {data: "golongan_darah_nama"},
                        {data: "tgl_lahir_umur"},
                        {data: "alamat"},
                        {data: "no_hp"}
                    ],
                    rowCallback: function (row, data, index) {
                        var no = index + 1;

                        $(row).find('td:eq(0)').html(no);
                    }
                });
            }

        $(document).on('shown', '#mdlCariDonor', function () {
            $('#cb_cari_nama_donor').prop('checked', true);
            $('#inputCariNamaDonor').focus();
            $('.date-masked', '#mdlCariDonor').val(getServerDate());
            $tblHasilCariDonor.columns.adjust();
        });

        $(document).on('hidden', '#mdlCariDonor', function () {
            clearFields('frmCariDonor');
            $tblHasilCariDonor.clear().draw();
        });

        $(document).on('click', '#btnSubmitCari', function () {

            $('#tblLoadingAnimationHasilCariDonor').show();
            $tblHasilCariDonor.ajax.reload(function (response) {
                if (!response.status) {
                    toastr.error(response.msg);
                }
                $('#tblLoadingAnimationHasilCariDonor').hide();
            });
        });

        $('#frmCariDonor').find('input, select, textarea').each(function () {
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
                        $('#btnSubmitCari').click();
                    }
                });
            }
        });

    }); // end of document ready
</script>