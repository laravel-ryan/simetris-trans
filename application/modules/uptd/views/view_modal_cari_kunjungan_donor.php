<?php
// Determine which controller to use based on current URI
$current_controller = $this->router->fetch_class();
$ajax_url_kunjungan = '';

if ($current_controller == 'trans_reg_donor') {
    // When used in trans_reg_donor, both controllers have the same method
    $ajax_url_kunjungan = site_url('uptd/trans_periksa_darah/cari_data_kunjungan_donor');
} else {
    // For trans_periksa_darah, trans_pemeriksaan_darah, etc.
    $ajax_url_kunjungan = site_url('uptd/trans_periksa_darah/cari_data_kunjungan_donor');
}
?>
<div id="mdlCariKunjunganDonor" class="modal hide fade modal-medium-width" tabindex="-1" role="dialog" aria-labelledby="mdlCariKunjunganDonorLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static" data-ajax-url="<?php echo $ajax_url_kunjungan; ?>">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlCariKunjunganDonorLabel">Daftar Kunjungan</h3>
    </div>
    <div class="modal-body">
        <form id="frmCariKunjunganDonor" method="POST" action="#" class="form-inline">
            <div class="row-fluid">
                <div class="span6">
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariTglRegDonor" name="cb_cari_tgl_reg_donor">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariTglRegDonor">Tanggal Registrasi</label>
                            </span>
                            <div id="dateCariTglRegDonor" class="input-append date">
                                <input type="text" id="inputCariTglRegDonor" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tgl_awal" data-placement="bottom">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </div>
                        <span>s/d</span>
                        <div id="dateCariTglRegDonorAkhir" class="input-append date" style="margin-top: -1px;">
                            <input type="text" id="inputCariTglRegDonorAkhir" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tgl_akhir" data-placement="bottom">
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                            </span>
                        </div>                
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariNoKartuKunjunganDonor" name="cb_cari_no_kartu_donor">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariNoKartuKunjunganDonor">No. Kartu Donor</label>
                            </span>
                            <input id="inputCariNoKartuKunjunganDonor" type="text" name="cari_no_kartu_donor">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariNamaKunjunganDonor" name="cb_cari_nama_donor">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariNamaKunjunganDonor">Nama Donor</label>
                            </span>
                            <input id="inputCariNamaKunjunganDonor" type="text" name="cari_nama_donor">
                        </div>
                    </div>
                </div>
                <div class="span6">
                     
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariTglLahirKunjunganDonor" name="cb_cari_tgl_lahir_donor">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariTglLahirKunjunganDonor">Tanggal Lahir</label>
                            </span>
                            <div id="dateCariTglLahirKunjunganDonor" class="input-append date">
                                <input type="text" id="inputCariTglLahirKunjunganDonor" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="cari_tgl_lahir_donor" data-placement="bottom">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariAlamatKunjunganDonor" name="cb_cari_alamat_donor">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariAlamatKunjunganDonor">Alamat</label>
                            </span>
                            <input id="inputCariAlamatKunjunganDonor" type="text" name="cari_alamat_donor">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariRhesusKunjunganDonor" name="cb_cari_rhesus">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="cbCariRhesusKunjunganDonor">Rhesus</label>
                            </span>
                            <label class="checkbox">
                                <input id="rhesusPositifKunjunganDonor" type="radio" name="cari_rhesus" value="1" checked> Positif
                            </label>
                            <label class="checkbox">
                                <input id="rhesusNegatifKunjunganDonor" type="radio" name="cari_rhesus" value="2"> Negatif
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
                            <button type="button" id="btnSubmitCariKunjunganDonor" class="btn btn-success"><i class="fa fa-lg fa-search"></i> Cari</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row-fluid">
                <div style="position: relative">
                    <div class="header_caption ui-widget-header ui-corner-top"></div>
                    <div id="tblLoadingAnimationHasilCariKunjunganDonor" class="small-spinner" style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
                </div>
                <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
                    <table id="tblHasilCariKunjunganDonor">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>No. Kartu Donor</th>
                                <th>Tanggal Registrasi</th>
                                <th>Nama</th>
                                <th>Jenis Kelamin</th>
                                <th>Golongan Darah</th>
                                <th>Tanggal Lahir / Umur</th>
                                <th>Alamat Rumah</th>
                                <th>No. HP</th>
                            </tr>
                        </thead>
                        <tbody id="tbdHasilCariKunjunganDonor"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <div id="containerBtnAksiCariKunjunganDonor">
            <button id="btnBatalCariKunjunganDonor" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
        </div>
    </div>
</div> <!--END OF MODAL-->

<script type="text/javascript">

    $(document).ready(function () {

        // Get AJAX URL from modal data attribute (dynamic based on controller)
        var ajaxUrlKunjungan = $('#mdlCariKunjunganDonor').data('ajax-url');

        // Only fill default date fields (Tanggal Registrasi range)
            $('#inputCariTglRegDonor').val(getServerDate());
            $('#inputCariTglRegDonorAkhir').val(getServerDate());

        // set to global variable
        window.$tblHasilCariKunjunganDonor = $('#tblHasilCariKunjunganDonor').DataTable({
            scrollY: "400px",
            scrollX: false,
            //scrollCollapse: true,
            paging: false,
            dom: 't',
            deferLoading: 0,  // CRITICAL: Don't auto-load!
            ajax: {
                url: ajaxUrlKunjungan,
                type: 'post',
                data: function () {
                    return $('#frmCariKunjunganDonor').serializeObject();
                }
            },
            columns: [
                {data: null, name: "no"},
                {data: "no_kartu", className: 'col-center'},
                {data: "tgl_reg_kunjungan", orderData: 9},
                {data: "nama_donor"},
                {data: "jenis_kelamin"},
                {data: "golongan_darah_nama"},
                {data: "tgl_lahir_umur", orderData: 10},
                {data: "alamat"},
                {data: "no_hp"},
                {data: "sort_tgl_reg_kunjungan", visible: false},
                {data: "sort_tgl_lahir", visible: false}
            ],
            rowCallback: function (row, data, index) {
                var no = index + 1;
                $(row).find('td:eq(0)').html(no);
                if(data.hasilSkriningStatus && data.hasilSkriningStatus.match(/1/g)) {
                    $(row).addClass('rowReaktif');
                }
            }
        });

        $(document).on('shown', '#mdlCariKunjunganDonor', function () {
            // Set default: search by Tanggal Registrasi
            $('#cbCariTglRegDonor').prop('checked', true);
            $('#cbCariNoKartuKunjunganDonor').prop('checked', false);
            $('#cbCariNamaKunjunganDonor').prop('checked', false);
            $('#cbCariTglLahirKunjunganDonor').prop('checked', false);
            $('#cbCariAlamatKunjunganDonor').prop('checked', false);
            $('#cbCariRhesusKunjunganDonor').prop('checked', false);

            // Only fill default date fields (Tanggal Registrasi range)
            $('#inputCariTglRegDonor').val(getServerDate());
            $('#inputCariTglRegDonorAkhir').val(getServerDate());

            // Clear other fields
            $('#inputCariTglLahirKunjunganDonor').val('');
            $('#inputCariNoKartuKunjunganDonor').val('');
            $('#inputCariNamaKunjunganDonor').val('');
            $('#inputCariAlamatKunjunganDonor').val('');

            $tblHasilCariKunjunganDonor.columns.adjust();

        });

        $(document).on('hidden', '#mdlCariKunjunganDonor', function () {
            clearFields('frmCariKunjunganDonor');
            $tblHasilCariKunjunganDonor.clear().draw();
        });

        $(document).on('click', '#btnSubmitCariKunjunganDonor', function () {
            // Clear values for unchecked search criteria before submit
            $('#frmCariKunjunganDonor').find('.inputContainer').each(function() {
                var $container = $(this);
                var $checkbox = $container.find('input[type="checkbox"]');

                if ($checkbox.length > 0 && !$checkbox.is(':checked')) {
                    // Clear all input and select fields in this container
                    $container.find('input:not([type="checkbox"]):not([type="radio"]), select').val('');
                }
            });

            $('#tblLoadingAnimationHasilCariKunjunganDonor').show();
            $tblHasilCariKunjunganDonor.ajax.reload(function (response) {
                if (!response.status) {
                    toastr.error(response.msg);
                }

                $('#tblLoadingAnimationHasilCariKunjunganDonor').hide();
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