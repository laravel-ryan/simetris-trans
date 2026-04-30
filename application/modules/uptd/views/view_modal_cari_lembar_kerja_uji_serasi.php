<div id="mdlCariLembarKerjaUjiSerasi" class="modal hide fade modal-medium-width" tabindex="-1" role="dialog" aria-labelledby="mdlCariLembarKerjaUjiSerasiLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlCariLembarKerjaUjiSerasiLabel">Cari Lembar Kerja <i>Cross Match</i></h3>
    </div>
    <div class="modal-body">
        <form id="frmCariLembarKerjaUjiSerasi" class="form-inline">
            <div class="row-fluid">
                <div class="span6">
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariTglLembarKerja" name="cbCariTglLembarKerja">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputTanggalAwalLembarKerja">Tgl. Lembar Kerja</label>
                            </span>
                            <div id="dateTanggalAwalLembarKerja" class="input-append datetime">
                                <input type="text" id="inputTanggalAwalLembarKerja" class="input-small datetime-masked" data-autoclose="true" type="text" name="tanggalAwalLembarKerja" data-placement="bottom">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                            <span class="add-on left-col" style="width: 16px;">
                                <label for="inputTanggalAkhirLembarKerja">s/d</label>
                            </span>
                            <div id="dateTanggalAkhirLembarKerja" class="input-append datetime">
                                <input type="text" id="inputTanggalAkhirLembarKerja" class="input-small datetime-masked" data-autoclose="true" type="text" name="tanggalAkhirLembarKerja" data-placement="bottom">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariTglRegLembarKerja" name="cbCariTglReg">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputTanggalAwalRegLembarKerja">Tgl. Registrasi</label>
                            </span>
                            <div id="dateTanggalAwalRegLembarKerja" class="input-append date">
                                <input type="text" id="inputTanggalAwalRegLembarKerja" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAwalReg" data-placement="bottom">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                            <span class="add-on left-col" style="width: 16px;">
                                <label for="inputTanggalAkhirRegLembarKerja">s/d</label>
                            </span>
                            <div id="dateTanggalAkhirRegLembarKerja" class="input-append date">
                                <input type="text" id="inputTanggalAkhirRegLembarKerja" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAkhirReg" data-placement="bottom">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariNoRmLembarKerja" name="cbCariNoRm">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariNoRmLembarKerja">Nomor RM</label>
                            </span>
                            <input id="inputCariNoRmLembarKerja" type="text" name="noRm">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariNoRegLembarKerja" name="cbCariNoReg">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariNoRegLembarKerja">Nomor Registrasi</label>
                            </span>
                            <input id="inputCariNoRegLembarKerja" type="text" name="noReg">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariNamaLembarKerja" name="cbCariNama">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariNamaLembarKerja">Nama</label>
                            </span>
                            <input id="inputCariNamaLembarKerja" type="text" name="nama">
                        </div>
                    </div>
                </div>
                <div class="span6">
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariJenisPelayananLembarKerja" name="cbCariJenisPelayanan">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="selectCariJenisPelayananLembarKerja">Jenis Pelayanan</label>
                            </span>
                            <select id="selectCariJenisPelayananLembarKerja" name="jenisPelayanan" required>
                                <?php
                                $exclude = array('04', '05', '06');
                                echo showDropdownJenisPelayananVersiOption('02', $exclude);
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariPoliklinikLembarKerja" name="cbCariPoliklinik">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="selectCariPoliklinikLembarKerja">Poliklinik</label>
                            </span>
                            <select id="selectCariPoliklinikLembarKerja" name="poliklinik"></select>
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariSubPoliklinikLembarKerja" name="cbCariSubPoliklinik">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="selectCariSubPoliklinikLembarKerja">Sub Poliklinik</label>
                            </span>
                            <select id="selectCariSubPoliklinikLembarKerja" name="subPoliklinik"></select>
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariBarcodeKantongDarahLembarKerja" name="cbCariBarcodeKantongDarah">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariBarcodeKantongDarahLembarKerja">Barcode Kantong</label>
                            </span>
                            <input id="inputCariBarcodeKantongDarahLembarKerja" type="text" name="barcodeKantongDarah"></input>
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
                            <button type="button" id="btnSubmitCariLembarKerjaUjiSerasi" class="btn btn-success"><i class="fa fa-lg fa-search"></i> Cari</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row-fluid">
                <div style="position: relative">
                    <div class="header_caption ui-widget-header ui-corner-top"></div>
                    <div id="tblLoadingAnimationHasilCariLembarKerjaUjiSerasi" class="small-spinner" style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
                </div>
                <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
                    <table id="tblHasilCariLembarKerjaUjiSerasi">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>No. Lembar Kerja</th>
                                <th>Tanggal Registrasi</th>
                                <th>ID Sampel</th>
                                <th>No. RM</th>
                                <th>No. Registrasi</th>
                                <th>Nama</th>
                                <th>Jenis Pelayanan</th>
                                <th>Poliklinik</th>
                                <th>Sub Poliklinik</th>
                            </tr>
                        </thead>
                        <tbody id="tbdHasilCariLembarKerjaUjiSerasi"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <div id="containerBtnAksiCariLembarKerjaUjiSerasi">
            <button id="btnBatalCariLembarKerjaUjiSerasi" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
        </div>
    </div>
</div> <!--END OF MODAL-->

<script type="text/javascript">

    $(document).ready(function () {

        // set to global variable
        window.$tblHasilCariLembarKerjaUjiSerasi = $('#tblHasilCariLembarKerjaUjiSerasi').DataTable({
            scrollY: "400px",
            scrollX: true,
            //scrollCollapse: true,
            paging: false,
            dom: 't',
            ajax: {
                url: '<?php echo site_url('uptd/trans_uji_serasi/cariLembarKerjaUjiSerasi'); ?>',
                type: 'post',
                data: function () {
                    return $('#frmCariLembarKerjaUjiSerasi').serializeObject();
                }
            },
            columns: [
                {data: null, name: "no", className: 'col-right nowrap'},
                {data: "noCrossMatch", name: "noCrossMatch", className: 'col-center nowrap'},
                {data: "tanggalReg", name: "tanggalReg", className: 'col-center nowrap', orderData: 10},
                {data: "noSampel", name: "noSampel", className: 'col-center nowrap'},
                {data: "noRm", name: "noRm", className: 'col-center nowrap'},
                {data: "noReg", name: "noReg", className: 'col-center nowrap'},
                {data: "nama", name: "nama", className: 'nowrap'},
                {data: "jenisPelayananNama", name: "jenisPelayananNama", className: 'nowrap'},
                {data: "poliklinikNama", name: "poliklinikNama", className: 'nowrap'},
                {data: "subPoliklinikNama", name: "subPoliklinikNama", className: 'nowrap'},
                {data: "sortTanggalReg", visible: false},
                {data: "noPermintaanKomponen", name: "noPermintaanKomponen", visible: false}
            ],
            rowCallback: function (row, data, index) {
                var no = index + 1;

                $(row).find('td:eq(0)').html(no);
            }
        });

        $(document).on('shown', '#mdlCariLembarKerjaUjiSerasi', function () {

            $('#cbCariTglLembarKerja').prop('checked', true);
            $('#cbCariJenisPelayananLembarKerja').prop('checked', true);
            $tblHasilCariLembarKerjaUjiSerasi.columns.adjust();

            $('#inputTanggalAwalLembarKerja').val(getServerDate() + '00:00');
            $('#inputTanggalAkhirLembarKerja').val(getServerDate() + '23:59');

            var jenisPelayanan = '02';
            $('#selectCariJenisPelayananLembarKerja').val(jenisPelayanan);
            getPoliklinik(jenisPelayanan);
        });

        $(document).on('hidden', '#mdlCariLembarKerjaUjiSerasi', function () {
            clearFields('frmCariLembarKerjaUjiSerasi');
            $tblHasilCariLembarKerjaUjiSerasi.clear().draw();
        });

        $(document).on('click', '#btnSubmitCariLembarKerjaUjiSerasi', function () {

            $('#tblLoadingAnimationHasilCariLembarKerjaUjiSerasi').show();
            $tblHasilCariLembarKerjaUjiSerasi.ajax.reload(function (response) {
                if (!response.status) {
                    toastr.error(response.msg);
                }

                $('#tblLoadingAnimationHasilCariLembarKerjaUjiSerasi').hide();
            });
        });

        $(document).on({
            'blur': function () {
                var $this = $(this);
                formatRm($this);
            },
            'focus': function () {
                var $this = $(this)
                        , currentVal = $this.val()
                        ;
                if (currentVal) {
                    $this.get(0).setSelectionRange(0, currentVal.length);
                }
            }
        }, '#inputCariNoRm');

        $('#frmCariLembarKerjaUjiSerasi').find('input, select, textarea').each(function () {
            var $this = $(this);

            if ($this.is('[type="checkbox"]')) {
                $this.on('change', function () {
                    if ($this.is(':checked')) {
                        $this.next().find('input').focus();
                    } else {
                        $this.next().find('input:not(.date-masked,datetime-masked), select').val('');
                    }
                });
            } else {
                $this.on('focus', function () {
                    $this.closest('div.inputContainer').find('[type="checkbox"]').prop('checked', true);
                });

                $this.on('keydown', function (e) {
                    if (e.keyCode == 13) {

                        if ($this.prop('id') == 'inputCariNoRm') {
                            formatRm($this);
                        }

                        $('#btnSubmitCariLembarKerjaUjiSerasi').click();
                        e.preventDefault();
                    }
                });
            }
        });

        $(document).on('change', '#selectCariJenisPelayananLembarKerja', function () {
            var key = $(this).val();

            getPoliklinik(key);
        });

        $(document).on('change', '#selectCariPoliklinikLembarKerja', function () {
            var key = $(this).val();

            getSubPoliklinik(key);
        });

        function formatRm($elm) {
            var currentVal = $elm.val().split('.').join('')
                    ;

            if (currentVal) {
                var newVal = setRmSeparator(rmFormater(currentVal));

                // set new val
                $elm.val(newVal);
            }
        }

        function getPoliklinik(kodePelayanan) {

            if (kodePelayanan.length) {
                $.ajax({
                    url: "<?php echo site_url('uptd/trans_uji_serasi/getPoliklinik'); ?>",
                    type: 'post',
                    dataType: 'json',
                    data: {
                        key: kodePelayanan
                    },
                    success: function (response) {

                        $("#selectCariPoliklinikLembarKerja").html(jsonToOptions(response));
                        $("#selectCariSubPoliklinikLembarKerja").html('<option value="">...</option>');
                    }
                });
            } else {
                $("#selectCariPoliklinikLembarKerja").html('<option value="">...</option>');
                $("#selectCariSubPoliklinikLembarKerja").html('<option value="">...</option>');
            }
        }

        function getSubPoliklinik(kodePoliklinik) {

            if (kodePoliklinik.length) {
                $.ajax({
                    url: "<?php echo site_url('uptd/trans_uji_serasi/getSubPoliklinik'); ?>",
                    type: 'post',
                    dataType: 'json',
                    data: {
                        key: kodePoliklinik
                    },
                    success: function (response) {

                        $("#selectCariSubPoliklinikLembarKerja").html(jsonToOptions(response));
                    }
                });
            } else {
                $("#selectCariSubPoliklinikLembarKerja").html('<option value="">...</option>');
            }
        }

        $('#inputTanggalAwalLembarKerja, #inputTanggalAkhirLembarKerja').inputmask("99-99-9999 99:99");

    }); // end of document ready
</script>