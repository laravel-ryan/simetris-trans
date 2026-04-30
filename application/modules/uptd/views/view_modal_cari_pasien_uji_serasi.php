<div id="mdlCariPasienUjiSerasi" class="modal hide fade modal-medium-width" tabindex="-1" role="dialog" aria-labelledby="mdlCariPasienUjiSerasiLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlCariPasienUjiSerasiLabel">Cari Data <i>W.O.</i></h3>
    </div>
    <div class="modal-body">
        <form id="frmCariPasienUjiSerasi" class="form-inline">
            <div class="row-fluid">
                <div class="span6">
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariTglReg" name="cbCariTglReg">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputTanggalAwal">Tgl. Registrasi</label>
                            </span>
                            <div id="dateTanggalAwal" class="input-append date">
                                <input type="text" id="inputTanggalAwal" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAwal" data-placement="bottom">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                            <span class="add-on left-col" style="width: 16px;">
                                <label for="inputTanggalAkhir">s/d</label>
                            </span>
                            <div id="dateTanggalAkhir" class="input-append date">
                                <input type="text" id="inputTanggalAkhir" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAkhir" data-placement="bottom">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariNoRm" name="cbCariNoRm">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariNoRm">Nomor RM</label>
                            </span>
                            <input id="inputCariNoRm" type="text" name="noRm">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariNoReg" name="cbCariNoReg">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariNoReg">Nomor Registrasi</label>
                            </span>
                            <input id="inputCariNoReg" type="text" name="noReg">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariNama" name="cbCariNama">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariNama">Nama</label>
                            </span>
                            <input id="inputCariNama" type="text" name="nama">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariSpkd" name="cbCariNoSpkd">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariNoSpkd">No. SPKD</label>
                            </span>
                            <input id="inputCariNoSpkd" type="text" name="noSpkd">
                        </div>
                    </div>					
                </div>
                <div class="span6">
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariJenisPelayanan" name="cbCariJenisPelayanan">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="selectCariJenisPelayanan">Jenis Pelayanan</label>
                            </span>
                            <select id="selectCariJenisPelayanan" name="jenisPelayanan" required>
                                <?php
                                $exclude = array('04', '05', '06');
                                echo showDropdownJenisPelayananVersiOption('02', $exclude);
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariPoliklinik" name="cbCariPoliklinik">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="selectCariPoliklinik">Poliklinik</label>
                            </span>
                            <select id="selectCariPoliklinik" name="poliklinik"></select>
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariSubPoliklinik" name="cbCariSubPoliklinik">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="selectCariSubPoliklinik">Sub Poliklinik</label>
                            </span>
                            <select id="selectCariSubPoliklinik" name="subPoliklinik"></select>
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
                            <button type="button" id="btnSubmitCariPasienUjiSerasi" class="btn btn-success"><i class="fa fa-lg fa-search"></i> Cari</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row-fluid">
                <div style="position: relative">
                    <div class="header_caption ui-widget-header ui-corner-top"></div>
                    <div id="tblLoadingAnimationHasilCariPasienUjiSerasi" class="small-spinner" style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
                </div>
                <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
                    <table id="tblHasilCariPasienUjiSerasi">
                        <thead>
                            <tr>
                                <th>No.</th>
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
                        <tbody id="tbdHasilCariPasienUjiSerasi"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <div id="containerBtnAksiCariPasienUjiSerasi">
            <button id="btnBatalCariPasienUjiSerasi" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
        </div>
    </div>
</div> <!--END OF MODAL-->

<script type="text/javascript">

    $(document).ready(function () {

        // set to global variable
        window.$tblHasilCariPasienUjiSerasi = $('#tblHasilCariPasienUjiSerasi').DataTable({
            scrollY: "400px",
            scrollX: true,
            //scrollCollapse: true,
            paging: false,
            dom: 't',
            ajax: {
                url: '<?php echo site_url('uptd/trans_uji_serasi/cariPasien'); ?>',
                type: 'post',
                data: function () {
                    return $('#frmCariPasienUjiSerasi').serializeObject();
                }
            },
            columns: [
                {data: null, name: "no", className: 'col-right nowrap'},
				{data: "tanggalReg", name: "tanggalReg", className: 'col-center nowrap', orderData: 9},
                {data: "noSampel", name: "noSampel", className: 'col-center nowrap'},
                {data: "noRm", name: "noRm", className: 'col-center nowrap'},
                {data: "noReg", name: "noReg", className: 'col-center nowrap'},
                {data: "nama", name: "nama", className: 'nowrap'},
                {data: "jenisPelayananNama", name: "jenisPelayananNama", className: 'nowrap'},
                {data: "poliklinikNama", name: "poliklinikNama", className: 'nowrap'},
                {data: "subPoliklinikNama", name: "subPoliklinikNama", className: 'nowrap'},
                {data: "sortTanggalReg", visible: false},
				{data: "noPermintaanKomponen", visible: false}
            ],
            rowCallback: function (row, data, index) {
                var no = index + 1;

                $(row).find('td:eq(0)').html(no);
            }
        });

        $(document).on('shown', '#mdlCariPasienUjiSerasi', function () {

            $('#cbCariTglReg').prop('checked', true);
            $('#cbCariJenisPelayanan').prop('checked', true);
            $('#cbCariNoRm').prop('checked', true);
            $('#inputCariNoRm').focus();
            $tblHasilCariPasienUjiSerasi.columns.adjust();

            $('#inputTanggalAwal').val(getServerDate());
            $('#inputTanggalAkhir').val(getServerDate());

            var jenisPelayanan = '02';
            $('#selectCariJenisPelayanan').val(jenisPelayanan);
            getPoliklinik(jenisPelayanan);
        });

        $(document).on('hidden', '#mdlCariPasienUjiSerasi', function () {
            clearFields('frmCariPasienUjiSerasi');
            $tblHasilCariPasienUjiSerasi.clear().draw();
        });

        $(document).on('click', '#btnSubmitCariPasienUjiSerasi', function () {

            $('#tblLoadingAnimationHasilCariPasienUjiSerasi').show();
            $tblHasilCariPasienUjiSerasi.ajax.reload(function (response) {
                if (!response.status) {
                    toastr.error(response.msg);
                }

                $('#tblLoadingAnimationHasilCariPasienUjiSerasi').hide();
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

        $('#frmCariPasienUjiSerasi').find('input, select, textarea').each(function () {
            var $this = $(this);

            if ($this.is('[type="checkbox"]')) {
                $this.on('change', function () {
                    if ($this.is(':checked')) {
                        $this.next().find('input').focus();
                    } else {
                        $this.next().find('input:not(.date-masked), select').val('');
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

                        $('#btnSubmitCariPasienUjiSerasi').click();
                        e.preventDefault();
                    }
                });
            }
        });

        $(document).on('change', '#selectCariJenisPelayanan', function () {
            var key = $(this).val();

            getPoliklinik(key);
        });

        $(document).on('change', '#selectCariPoliklinik', function () {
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

                        $("#selectCariPoliklinik").html(jsonToOptions(response));
                        $("#selectCariSubPoliklinik").html('<option value="">...</option>');
                    }
                });
            } else {
                $("#selectCariPoliklinik").html('<option value="">...</option>');
                $("#selectCariSubPoliklinik").html('<option value="">...</option>');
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

                        $("#selectCariSubPoliklinik").html(jsonToOptions(response));
                    }
                });
            } else {
                $("#selectCariSubPoliklinik").html('<option value="">...</option>');
            }
        }

    }); // end of document ready
</script>