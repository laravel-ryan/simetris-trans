<style>
        .modal-extra-width {
                margin-left: -640px;
                width: 1290px;
        }
</style>
<div id="mdlCariDataPegawai" class="modal hide fade modal-extra-width" tabindex="-1" role="dialog" aria-labelledby="mdlCariDataPegawaiLabel" aria-hidden="true" data-keyboard="false">
        <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h3 id="mdlCariDataPegawaiLabel">Cari Pegawai</h3>
        </div>
        <div class="modal-body">
                <div class="well">
                        <form id="frmCariDataPegawai">
                                <table id="tblFilterCariDataPegawai">
                                        <tr>
                                                <td style="width: 20px;">
                                                        <input type="radio" id="radNamaCariDataPegawai" name="radCariDataPegawai" value="nama" checked>
                                                </td>
                                                <td style="width: 100px;"><label for="radNamaCariDataPegawai">Nama</label></td>
                                                <td>
                                                        <input type="text" id="inputNamaCariDataPegawai" name="namaCariDataPegawai">
                                                </td>
                                        </tr>
                                        <tr>
                                                <td>
                                                        <input type="radio" id="radHandkeyCariDataPegawai" name="radCariDataPegawai" value="handKey">
                                                </td>
                                                <td><label for="radHandkeyCariDataPegawai">Pin Handkey</label></td>
                                                <td>
                                                        <input type="text" id="inputHandkeyCariDataPegawai" name="handkeyCariDataPegawai">
                                                </td>
                                        </tr>
                                        <tr>
                                                <td>
                                                        <input type="radio" id="radSatkerCariDataPegawai" name="radCariDataPegawai" value="satker">
                                                </td>
                                                <td><label for="radSatkerCariDataPegawai">Satuan Kerja</label></td>
                                                <td>
                                                        <?php showDropdownSatkerByUserPrivilege('name="satkerCariDataPegawai[]" id="selectSatkerCariDataPegawai" multiple placeholder="-- Pilih Satker --"'); ?>
                                                </td>
                                        </tr>
                                        <tr>
                                                <td colspan="2">
                                                </td>
                                                <td>
                                                        <button type="button" id="btnSubmitCariDataPegawai" class="btn btn-success"><i class="fa fa-lg fa-search"></i> Cari</button>
                                                </td>
                                        </tr>
                                </table>
                        </form>
                </div>
                <div class="row-fluid">
                        <div class="wrapper-judul">
                                <h4 class="judul">DAFTAR PEGAWAI AKTIF</h4>
                        </div>
                        <div id="hotPegawaiAktif" data-set-to-form-fn="setDataPegawaiToForm"></div>
                </div>
        </div>
        <div class="modal-footer">
                <div class="row-fluid">
                        <div class="span6" style="text-align: left;">
                                <span class="label" style="background-color: #3a87ad">*) Klik ganda untuk memilih pegawai</span>
                        </div>                
                        <div class="span6">
                                <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Batal</button>
                        </div>
                </div>
        </div>
</div> <!--END OF MODAL-->


<script type="text/javascript">
        if (typeof window.setDataPegawaiToForm !== 'function') {

                // set default function if not exist yet
                function setDataPegawaiToForm(kodePegawai, tanggalAwal, tanggalAkhir) {

                        $('#mdlCariDataPegawai').modal('hide');
                        $.ajax({
                                url: '<?php echo site_url('sdm/trans_approval_cuti/loadDataPegawaiCutiById'); ?>',
                                type: 'post',
                                dataType: 'json',
                                data: {
                                        kodePegawai: kodePegawai,
                                        tanggalAwal: tanggalAwal,
                                        tanggalAkhir: tanggalAkhir
                                },
                                beforeSend: function () {
                                        showLoadingNotification("Sedang menghubungi server. Mohon tunggu..");
                                },
                                success: function (response) {
                                        // grabbed from assets/global/global-function.js
                                        resetErrorValidationField('#frmApprovalCuti');
                                        clearFields('frmApprovalCuti', '#inputTanggalAwal, #inputTanggalAkhir');
                                        enableForm('frmApprovalCuti');

                                        if (response.data) {
                                                var data = response.data;
                                                $('#hiddenKodePegawai').val(data.KODE_PEGAWAI);
                                                $('#inputNamaPegawai').val(data.NAMA);
                                                $('#inputPinHandKey').val(data.HANDKEY);
                                                $('#inputNip').val(data.NIP);
                                                $('#inputAlamatCuti').val(data.ALAMAT);

                                                if (response.ext) {
                                                        $('#selectRefJenisCuti').val(response.ext.setDefault.JENIS_CUTI);
                                                        $('#inputAmbilCuti').val(response.ext.setDefault.JUMLAH_CUTI);
                                                }

                                                $('#selectStatusVerifikasi').val('1');
                                                $('#selectStatusVerifikasi').trigger('change');
                                                
                                                $('#inputSisaHakCuti').val(response.ext.sisaHakCuti.SISA_HAK_CUTI);
                                                
                                                $('#btnSimpanFrmCuti').prop('disabled', false);
                                                $('#btnBatalFrmCuti').prop('disabled', false);

                                        } else {
                                                bootbox.alert(response.msg);
                                        }
                                },
                                error: function () {
                                        bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                                },
                                complete: function () {
                                        hideLoadingNotification();
                                }
                        });
                }
        }


        $(document).ready(function () {
                var $hotPegawaiAktif = $('#hotPegawaiAktif')
                                , $hotInstancePegawaiAktif = null
                                ;

                initHotPegawaiAktif();



                $('#btnTambahUsulanCuti').click(function () {
                        var tmpHotInstance = $('#hotPegawaiAktif').handsontable('getInstance')
                                        , height = tmpHotInstance.getSettings().height;

                        $('#hotPegawaiAktif').css({"height": height});


                        // grabbed from assets/global/global-function.js
                        clearFields('frmCariDataPegawai');

                        // reset multiselect
                        $('#selectSatkerCariDataPegawai').multiselect('rebuild');

                        // reset table
                        $hotInstancePegawaiAktif.loadData([]);
                });

                $(document).on('shown', '#mdlCariDataPegawai', function () {

                        $('#hotPegawaiAktif').handsontable('render');
                        $('#inputNamaCariDataPegawai').focus();
                });

                $('input[type="text"]', '#tblFilterCariDataPegawai').on('focus', function () {
                        var $this = $(this),
                                        $firstTd = $this.closest('td').siblings('td:first')
                                        ;

                        $firstTd.find('input[type="radio"]').prop('checked', true);

                });

                $('input[type="radio"]', '#tblFilterCariDataPegawai').on('change', function () {
                        var $this = $(this),
                                        $lastTd = $this.closest('td').siblings('td:last')
                                        ;

                        if ($this.is(':checked')) {
                                $lastTd.find('input[type="text"]').focus();
                        }

                });

                $('#selectSatkerCariDataPegawai').multiselect({
                        includeSelectAllOption: false,
                        enableFiltering: true,
                        enableCaseInsensitiveFiltering: true,
                        maxHeight: 200,
                        buttonClass: 'btn',
                        buttonWidth: '350px',
                        buttonText: function (options, select) {

                                if (options.length === 0) {
                                        return '-- Silakan pilih --';
                                }
                                else {
                                        var labels = [];
                                        options.each(function () {
                                                if ($(this).attr('label') !== undefined) {
                                                        labels.push($(this).attr('label').trim());
                                                }
                                                else {
                                                        labels.push($(this).text().trim());
                                                }
                                        });
                                        return labels.join(', ') + '';
                                }
                        },
                        templates: {
                                filter: '<li class="multiselect-item filter"><div class="input-group"><span class="input-group-addon"><i class="fa fa-lg fa-search"></i></span><input class="form-control multiselect-search" type="text"></div></li>',
                                filterClearBtn: '<span class="input-group-btn"><button class="btn btn-default multiselect-clear-filter" type="button"><i class="fa fa-lg fa-times-circle"></i></button></span>',
                        },
                        onChange: function (element, checked) {
                                if (element) {
                                        var currentMsuKode = element.val();
                                        if (checked) {
                                                var arrChkElm = []
                                                                , arrChkVal = []
                                                                ;
                                                $('ul.multiselect-container input[type="checkbox"]').each(function (i, val) {
                                                        var regex = new RegExp('^' + currentMsuKode + '.*'); // LIKE VAR%
                                                        var $currentVal = $(val)
                                                                        ;
                                                        if ($currentVal.val().match(regex)) {
                                                                arrChkElm.push($currentVal);
                                                                arrChkVal.push($(val).val());
                                                        }
                                                });
                                                $('#selectSatkerCariDataPegawai').multiselect('select', arrChkVal);

                                        }
                                }
                        }
                });

                $('#btnSubmitCariDataPegawai').on('click', function () {
                        $.ajax({
                                url: '<?php echo site_url('sdm/trans_approval_cuti/listPegawaiAktif'); ?>',
                                type: 'post',
                                dataType: 'json',
                                data: $('#frmCariDataPegawai').serializeObject(),
                                beforeSend: function () {
                                        showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                                },
                                success: function (response) {
                                        $hotInstancePegawaiAktif.loadData(response.data);
                                },
                                error: function () {
                                        bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                                },
                                complete: function () {
                                        hideLoadingNotification();
                                }
                        });
                });

                function initHotPegawaiAktif() {
                        $hotPegawaiAktif.handsontable({
                                data: [],
                                readOnly: true,
                                startRows: 1,
                                height: 350,
                                currentRowClassName: 'currentRow',
                                scrollH: 'auto',
                                scrollV: 'auto',
                                stretchH: 'all',
                                rowHeaders: true,
                                multiSelect: false,
                                fillHandle: false,
                                removeRowPlugin: true,
                                enterMoves: {row: 0, col: 1},
                                enterBeginsEditing: false,
                                dataSchema: {
                                        KODE_PEGAWAI: null,
                                        NIP: null,
                                        HANDKEY: null,
                                        NAMA: null,
                                        TAMPAT_LAHIR: null,
                                        TANGGAL_LAHIR_UMUR: null,
                                        ALAMAT: null
                                },
                                //colWidths: [5, 15, 8, 8],
                                colHeaders: [
                                        '<b>NIP</b>',
                                        '<b>PIN HANDKEY</b>',
                                        '<b>NAMA</b>',
                                        '<b>TEMPAT LAHIR</b>',
                                        '<b>TANGGAL LAHIR/UMUR</b>',
                                        '<b>ALAMAT</b>'
                                ],
                                columns: [
                                        {
                                                data: 'NIP',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'HANDKEY',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'NAMA',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'TEMPAT_LAHIR',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'TANGGAL_LAHIR_UMUR',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'ALAMAT',
                                                type: 'text',
                                                readOnly: true
                                        }
                                ],
                                cells: function (row, col, prop) {
                                        this.renderer = hotRenderPegawaiAktif
                                }
                        });
                        //            $htContent.handsontable({readOnly: true});
                        $hotInstancePegawaiAktif = $hotPegawaiAktif.handsontable('getInstance');
                }

                function hotRenderPegawaiAktif(instance, td, row, col, prop, value, cellProperties) {
                        if (cellProperties.type === 'checkbox') {
                                Handsontable.CheckboxCell.renderer.apply(this, arguments);
                        }
                        else if (cellProperties.type === 'numeric') {
                                Handsontable.NumericCell.renderer.apply(this, arguments);
                        }
                        else if (cellProperties.type === 'date') {
                                Handsontable.DateCell.renderer.apply(this, arguments);
                        }
                        else if (cellProperties.type === 'autocomplete') {
                                Handsontable.AutocompleteCell.renderer.apply(this, arguments);
                                td.title = 'Ketik untuk menampilkan pilihan...';
                        }
                        else {
                                Handsontable.TextCell.renderer.apply(this, arguments);
                        }
                        ;
                        // styling readonly
                        if (cellProperties.readOnly === true) {
                                td.className = 'readOnly';
                        }
                        ;
                        // styling center
                        if (cellProperties.align === 'center') {
                                td.style.textAlign = 'center';
                        }
                        ;
                        // styling center
                        if (cellProperties.align === 'right') {
                                td.style.textAlign = 'right';
                        }
                        ;
                        // styling bg color
                        if (cellProperties.backgroundColor) {
                                td.style.backgroundColor = cellProperties.backgroundColor;
                        }
                        ;

                        $(td).on('dblclick', function (e) {

                                var selected = instance.getSelected()
                                                , currentRow = selected[0]
                                                , currentCol = selected[1]
                                                , kodePegawai = instance.getDataAtRowProp(currentRow, 'KODE_PEGAWAI')
                                                , tanggalAkhir = getServerDate()
                                                , tanggalAwal = getServerDate()
                                ;

                                var fnName = $('#hotPegawaiAktif').data('set-to-form-fn');

                                window[fnName](kodePegawai, tanggalAwal, tanggalAkhir);

                                e.stopImmediatePropagation();
                        });
                }

                $('input, textarea', '#frmCariDataPegawai').on('keypress', function (event) {
                        if (event.keyCode == 13) {
                                $('#btnSubmitCariDataPegawai').click();
                        }
                });

                $(document).on('focus', 'input.multiselect-search', function () {
                        $('#radSatkerCariDataPegawai').prop('checked', true);
                });
        });
</script>
