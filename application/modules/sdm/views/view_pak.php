<form id="frmPAK" enctype="multipart/form-data">
    <input type="hidden" id="idTransPAK" name="idTransPAK" value="">
    <table>
        <tr>
            <td class="standartTdWidth">
                No SK
            </td>
            <td>
                <input type="text" name="noSkPAK" class="standartInputWidth" id="noSkPAK" disabled>
            </td>
            <td class="standartTdWidth">Tgl. Sk</td>
            <td>
                <div id="dateTglSKPAK" class="input-append date standartInputWidth" style="margin-top: 0px">
                    <input style="width: 82%;" class="input-small date-masked"  value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tglSkPAK" name="tglSkPAK" data-placement="bottom" required disabled>
                    <span class="add-on" style="margin-top: 0px">
                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                    </span>
                </div>
            </td>
            <td class="standartTdWidth">Status Pengesah</td>
            <td>
                <label class="inline">
                    <input type="checkbox" id="pengesahDalam" name="statusPengesah" value="1" checked disabled>Dalam
                </label>
            </td>
        </tr>
        <tr>
            <td class="standartTdWidth">Masa Penilaian Awal</td>
            <td>
                <div id="dateTglPenilaianAwalPAK" class="input-append date standartInputWidth" style="margin-top: 0px">
                    <input style="width: 82%;" class="input-small date-masked"  value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tglPenilaianAwalPAK" name="tglPenilaianAwalPAK" data-placement="bottom" required disabled>
                    <span class="add-on" style="margin-top: 0px">
                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                    </span>
                </div>
            </td>

            <td class="standartTdWidth">Masa Penilaian Akhir</td>
            <td>
                <div id="dateTglPenilaianAkhirPAK" class="input-append date standartInputWidth" style="margin-top: 0px">
                    <input style="width: 82%;" class="input-small date-masked"  value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tglPenilaianAkhirPAK" name="tglPenilaianAkhirPAK" data-placement="bottom" required disabled>
                    <span class="add-on" style="margin-top: 0px">
                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                    </span>
                </div>
            </td>
            <td class="standartTdWidth">Nama Pejabat</td>
            <td>
                <input type="text" id="inputNamaPejabatPAK" name="namaPejabatPenugasan" class="inputWidthDropDown pengesahDalamx" disabled >
                <input type="text" name="inputNamaPejabatPAKLuar" class="standartInputWidth pengesahLuarx" id="inputNamaPejabatPAKLuar" disabled>
            </td>
        </tr>
        <tr>
            <td class="standartTdWidth"><br></td>
            <td>
            </td>
            <td class="standartTdWidth">File PAK</td>
            <td><input class="standartInputWidth" type="file" name="filePAK" disabled></td>
            </td>
            <td class="standartTdWidth">Jabatan</td>
            <td>
                <select class="inputWidthDropDown pengesahDalamx" id="selectJabatanPAK" name="jabatanPenugasan" disabled>
                </select>
                <input type="text" name="jabatanPenugasanLuar" class="standartInputWidth pengesahLuarx" id="jabatanPenugasanLuar" disabled>
            </td>
        </tr>
        <tr>
            <td class="standartTdWidth"><br></td>
            <td>
            </td>
            <td class="standartTdWidth"></td>
            <td>
            </td>
            <td class="standartTdWidth"></td>
            <td>
            </td>
        </tr>
<!-- 		<tr>
                <td class="standartTdWidth">Nilai Unsur Lama <br> SK PAK Sebelumnya</td>
                <td>
                        <input type="text" name="unsurLamaPAKSebelumnya" class="standartInputWidth" id="unsurLamaPAKSebelumnya" disabled>
                </td>
                <td class="standartTdWidth">Nilai Unsur Baru <br> SK PAK Sebelumnya</td>
                <td>
                        <input type="text" name="unsurBaruPAKSebelumnya" class="standartInputWidth" id="unsurBaruPAKSebelumnya" disabled>
                </td>
                <td class="standartTdWidth">Keterangan <br> SK PAK Sebelumnya</td>
                <td>
                        <input type="text" name="keteranganPAKSebelumnya" class="standartInputWidth" id="keteranganPAKSebelumnya" disabled>
                </td>
        </tr> -->
        <tr>
            <td class="standartTdWidth"><br></td>
            <td>
            </td>
            <td class="standartTdWidth"></td>
            <td>
            </td>
            <td class="standartTdWidth"></td>
            <td>
            </td>
        </tr>
        <tr>
            <td class="standartTdWidth">Nilai Unsur Lama <br> Utama</td>
            <td>
                <input type="text" name="unsurLamaPAKUtama" class="standartInputWidth" id="unsurLamaPAKUtama" disabled>
            </td>
            <td class="standartTdWidth">Nilai Unsur Baru <br> Utama</td>
            <td>
                <input type="text" name="unsurBaruPAKUtama" class="standartInputWidth" id="unsurBaruPAKUtama" disabled>
            </td>
            <td class="standartTdWidth">Keterangan <br> Utama</td>
            <td>
                <input type="text" name="keteranganPAKUtama" class="standartInputWidth" id="keteranganPAKUtama" disabled>
            </td>
        </tr>
        <tr>
            <td class="standartTdWidth"><br></td>
            <td>
            </td>
            <td class="standartTdWidth"></td>
            <td>
            </td>
            <td class="standartTdWidth"></td>
            <td>
            </td>
        </tr>
        <tr>
            <td class="standartTdWidth">Nilai Unsur Lama <br> Penunjang</td>
            <td>
                <input type="text" name="unsurLamaPAKPenunjang" class="standartInputWidth" id="unsurLamaPAKPenunjang" disabled>
            </td>
            <td class="standartTdWidth">Nilai Unsur Baru <br> Penunjang</td>
            <td>
                <input type="text" name="unsurBaruPAKPenunjang" class="standartInputWidth" id="unsurBaruPAKPenunjang" disabled>
            </td>
            <td class="standartTdWidth">Keterangan <br> Penunjang</td>
            <td>
                <input type="text" name="keteranganPAKPenunjang" class="standartInputWidth" id="keteranganPAKPenunjang" disabled>
            </td>
        </tr>
        <tr>
            <td colspan="3"></td>
            <td>
                <div class="btn-group" style="padding-top: 5px;">
                    <button type="button" id="btnTambahPAK" class="btn btn-primary">Tambah</button>
                    <button type="button" id="btnUbahPAK" class="btn btn-warning" disabled>Ubah</button>
                    <button type="button" id="btnSimpanPAK" class="btn btn-success" disabled>Simpan</button>
                    <button type="button" id="btnBatalPAK" class="btn btn-danger" disabled>Batal</button>
                </div>
            </td>
        </tr>      
    </table>
</form>

<script type="text/javascript">
    var $htContentPAK = null, $htInstancePAK = null;

    $('.pengesahLuarx').hide();
    $('.pengesahLuarx').prop('disabled', true);

    $(document).ready(function () {
        $inputNamaPejabatPAK = $('#inputNamaPejabatPAK'),
                $selectJabatanPAK = $('#selectJabatanPAK'),
                $tglSkPAK = $('#tglSkPAK');

        $('#tglSkPAK').val(getServerDate());

        $inputNamaPejabatPAK.select2({
            minimumInputLength: 1,
            ajax: {
                url: "<?php echo site_url('sdm/trans_penugasan_pegawai/listPejabat'); ?>",
                type: 'post',
                dataType: 'json',
                data: function (term, page) {
                    return {
                        q: term,
                        tglDitetapkanPenugasan: $tglSkPAK.val(),
                        action: $hiddenAksiPenugasan.val()
                    };
                },
                results: function (data, page) {

                    return {
                        results: data
                    };
                }
            }
        });

        $inputNamaPejabatPAK.change(function (event) {
            console.log($inputNamaPejabatPAK.select2('data'));
            // console.log($inputNamaPejabatPAK.select2('data').jabatanText);
            // jabatanKode = $inputNamaPejabatPAK.select2('data').jabatanKode;
            // jabatanText = $inputNamaPejabatPAK.select2('data').jabatanText;

            // $selectJabatanPAK.empty();
            // attr = '<option value="' + jabatanKode + '">' + jabatanText + '</option>';
            // $selectJabatanPAK.html(attr);
            var jabatan = $inputNamaPejabatPAK.select2('data').jabatan;
            var expJabatan = jabatan.split("#");
            $selectJabatanPAK.empty();
            //alert(typeOf(res));
            var attr = "";
            expJabatan.forEach(function (item, index) {
                var expKodeDanTextJabatan = item.split('-');
                attr += '<option value="' + expKodeDanTextJabatan['0'] + '">' + expKodeDanTextJabatan['1'] + '</option>';
            });
            $selectJabatanPAK.html(attr);
        });

        $htContentPAK = $('#htContentPAK');
        disableForm('frmPAK');
        // init
        $('.integer-masked', 'form#frmPAK').inputmask('integer');
        initTablePAK();

        $(document).on('click', '#btnTambahPAK', function () {
            var kodePegawai = $('#hiddenKodePegawai').val();


            $('.pengesahLuarx').hide();
            $('.pengesahLuarx').prop('disabled', true);


            if (kodePegawai != '') {
                $inputNamaPejabatPAK.select2("val", "");
                $inputNamaPejabatPAK.select2("enable", true);

                enableForm('frmPAK');
                clearForm('frmPAK');

                $('#btnSimpanPAK').prop('disabled', false);
                $('#btnUbahPAK').prop('disabled', true);
                $('#btnBatalPAK').prop('disabled', false);
            } else {
                bootbox.alert("Pilih Pegawai Terlebih Dahulu");
            }
        });

        $(document).on('click', '#btnUbahPAK', function () {
            enableForm('frmPAK');
            // $inputNamaPejabatPAK.select2("enable", true);
            $('#btnUbahPAK').prop('disabled', true);
            $('#btnTambahPAK, #btnSimpanPAK, #btnBatalPAK').prop('disabled', false);

        });

        $(document).on('click', '#btnSimpanPAK', function () {
            if ($('#frmPAK').valid()) {

                var link = $('#frmPAK').parent().attr('id');
                var kodePegawai = $('#hiddenKodePegawai').val();
                var form = $('#frmPAK')[0];
                var data = new FormData(form);

                data.append('kodePegawai', kodePegawai);
                data.append('link', link);

                $.ajax({
                    url: "<?php echo site_url('sdm/trans_penugasan_pegawai/simpanPAK'); ?>",
                    type: 'post',
                    dataType: 'json',
                    enctype: 'multipart/form-data',
                    processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
                    contentType: false,
                    cache: false,
                    data: data,
                    beforeSend: function () {
                        showLoadingNotification("Sedang mengambil data. Mohon tunggu..");
                    },
                    success: function (response) {
                        if (response.status) {
                            $htInstancePAK.loadData(response.dataHistoryPAK);
                            initFormPAK();
                        }

                        bootbox.alert(response.msg);
                    },
                    error: function () {
                        bootbox.alert("Terjadi kesalahan saat menghubungi server.");
                    },
                    complete: function () {
                        hideLoadingNotification();
                        ;
                    }
                });
            }
        });

        $(document).on('click', '#btnBatalPAK', function () {
            initFormPAK();
            disableForm('frmPAK');
        });

        $(document).on('change', '#pengesahDalam', function () {
            var $this = $('#pengesahDalam');
            if ($this.is(':checked')) {
                $('.pengesahDalamx').show();
                $('.pengesahLuarx').hide();
                $('.pengesahLuarx').prop('disabled', true);
                $('.pengesahDalamx').prop('disabled', false);
                $inputNamaPejabatPAK.select2("enable", true);
            } else {
                $('.pengesahLuarx').show();
                $('.pengesahDalamx').hide();
                $('.pengesahLuarx').prop('disabled', false);
                $('.pengesahDalamx').prop('disabled', true);
            }
        });
    });

    initFormPAK = function initFormPAK() {
        var kodePegawai = $('#hiddenKodePegawai').val();
        disableForm('frmPAK');
        clearForm('frmPAK');
        resetValidationForm('frmPAK');
        $('#btnBatalPAK').prop('disabled', true);
        $('#btnUbahPAK').prop('disabled', true);
        $('#btnSimpanPAK').prop('disabled', true);
        $('#jenisInput').empty();
        $inputNamaPejabatPAK.select2("val", "");
        $inputNamaPejabatPAK.select2("enable", false);
        $selectJabatanPAK.empty();
        attr = '<option value=""></option>';
        $selectJabatanPAK.html(attr);
        $.ajax({
            url: '<?php echo site_url('sdm/trans_penugasan_pegawai/getDropDownJenisPAK') ?>',
            type: 'post',
            dataType: 'json',
            data: {
                status_pegawai_kode: status_pegawai_kode_global,
            },
            beforeSend: function (jqXHR) {
                showLoadingNotification('Sedang memverifikasi. Mohon tunggu.');
            },
            success: function (response) {
                if (response['status']) {
                    $('#jenisInput').append(response['optJenis']);
                    ajaxHistoryPAK(kodePegawai, function (response) {
                        $htInstancePAK.loadData(response.dataHistoryPAK);
                        // console.log('load history perubahan status pegawai');
                    });
                } else {
                    bootbox.alert(response['msg']);
                }
            },
            error: function (jqXHR) {
            },
            complete: function (jqXHR) {
                hideLoadingNotification();
            }
        });
    }
    function initTablePAK() {
        $htContentPAK.handsontable({
            data: [],
            readOnly: true,
            startRows: 3,
            preventOverflow: 'horizontal',
            nestedRows: true,
            contextMenu: true,
            height: 350,
            currentRowClassName: 'currentRow',
            scrollH: true,
            scrollV: true,
            stretchH: 'all',
            //colWidths: [90, 70, 120, 300, 450, 100, 100, 150, 150, 150, 100, 100, 200, 180, 70],
            colHeaders: false,
            rowHeaders: false,
            multiSelect: true,
            fillHandle: false,
            removeRowPlugin: false,
            enterMoves: {row: 0, col: 1},
            enterBeginsEditing: false,
            dataSchema: {
                id: null,

            },
            colHeaders: [
                '<b>NO SK</b>',
                '<b>Masa Penilaian Awal</b>',
                '<b>Masa Penilaian Akhir</b>',
                '<b>File</b>',
                '<b>Kategori</b>',
                '<b>Lama</b>',
                '<b>Baru</b>',
                '<b>Jumlah</b>',
                '<b>Keterangan</b>',
                '<b>Tanggal SK</b>',
                '<b>Pengesah</b>',
                '<b>Jabatan</b>',
                '<b>Edit</b>',
                '<b>Aksi</b>',
            ],
            columns: [
                {
                    data: 'noSk',
                    type: 'text',
                    readOnly: true
                },
                {
                    data: 'masaPenilaianAwal',
                    type: 'text',
                    readOnly: true
                },
                {
                    data: 'masaPenilaianAkhir',
                    type: 'text',
                    readOnly: true
                },
                {
                    data: 'filePak',
                    type: 'text',
                    readOnly: true
                }, {
                    data: 'category',
                    type: 'text',
                    readOnly: true
                },
                {
                    data: 'lama',
                    type: 'text',
                    readOnly: true
                },
                {
                    data: 'baru',
                    type: 'text',
                    readOnly: true
                },
                {
                    data: 'total',
                    type: 'text',
                    readOnly: true
                },
                {
                    data: 'keterangan',
                    type: 'text',
                    readOnly: true
                },
                {
                    data: 'tglSk',
                    type: 'text',
                    readOnly: true
                },
                {
                    data: 'pengesah',
                    type: 'text',
                    readOnly: true
                },
                {
                    data: 'jabatan',
                    type: 'text',
                    readOnly: true
                },
                {
                    data: 'EDIT',
                    type: 'text',
                    readOnly: true
                },
                {
                    data: 'AKSI',
                    type: 'text',
                    readOnly: true
                }
            ],
            cells: function (row, col, prop) {
                this.renderer = tabelRenderPAK;
            },
            beforeKeyDown: function (event) {
                //beforeKeyDown(event);
            },
            afterSelectionEnd: function (row, col, row2, col2) {
<?php
// if(!isset($tabPAK)){
// 	echo 'afterSelectionEndPAK(row, col, row2, col2)';
// }
// elseif($tabPAK){
// 	echo 'afterSelectionEndPAK(row, col, row2, col2)';
// }
?>
            },
            afterLoadData: function (row, col, prop, cellProperties) {

            }
        });
        $htInstancePAK = $htContentPAK.handsontable('getInstance');
    }

    // RENDER HANDS ON TABLE
    function tabelRenderPAK(instance, td, row, col, prop, value, cellProperties) {
        if (cellProperties.type === 'checkbox') {
            Handsontable.CheckboxCell.renderer.apply(this, arguments);
        } else if (cellProperties.type === 'numeric') {
            Handsontable.NumericCell.renderer.apply(this, arguments);
        } else if (cellProperties.type === 'date') {
            Handsontable.DateCell.renderer.apply(this, arguments);
        } else if (cellProperties.type === 'autocomplete') {
            Handsontable.AutocompleteCell.renderer.apply(this, arguments);
            td.title = 'Ketik untuk menampilkan pilihan...';
        } else {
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

        var data = instance.getDataAtRow(row);

        if (data.isAktif == 0) {
            // Handsontable.renderers.TextRenderer.apply(this, arguments);
            td.style.fontWeight = 'bold';
            td.style.color = '#e7acac';
            td.style.background = '#ef0f0f';
        }

        if (prop == 'filePak') {
            if (data.filePak) {
                var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
                $(td).empty().append($icon);
                $(td).css({'cursor': 'pointer', 'text-align': 'center'});
                $(td).addClass('btn-warning filePAK');
            }
        }

<?php
if (!isset($tabPAK) OR $tabPAK === TRUE) {
    ?>
            if (prop == 'AKSI') {
                if (data.isAktif == 1) {
                    if (data.AKSI != null) {
                        var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
                        $(td).empty().append($icon);
                        $(td).css({'cursor': 'pointer', 'text-align': 'center'});
                        $(td).addClass('btn-danger');
                    }
                }
            }
            if (prop == 'EDIT') {
                if (data.isAktif == 1) {
                    if (data.EDIT != null) {
                        var $icon = '<i class="fa fa-lg fa-file-pencil-o"></i> Edit';
                        $(td).empty().append($icon);
                        $(td).css({'cursor': 'pointer', 'text-align': 'center'});
                        $(td).addClass('btn-warning');
                    }
                }
            }
    <?php
} else {
    ?>
            if (prop == 'AKSI') {
                if (data.isAktif == 1) {
                    var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
                    $(td).empty().append($icon);
                    $(td).css({'background-color': '#eeeeee', 'color': '#868686', 'cursor': 'no-drop', 'text-align': 'center'});
                }
            }
            if (prop == 'EDIT') {
                if (data.isAktif == 1) {
                    var $icon = '<i class="fa fa-lg fa-file-pencil-o"></i> Edit';
                    $(td).empty().append($icon);
                    $(td).css({'background-color': '#eeeeee', 'color': '#868686', 'cursor': 'no-drop', 'text-align': 'center'});
                }
            }
    <?php
}
?>

        $(td).on('click', function (e) {
            var selected = instance.getSelected(), currentRow = selected[0], currentCol = selected[1], currentProp = instance.colToProp(currentCol), filePAK = instance.getDataAtRowProp(currentRow, 'filePak'), idRow = instance.getDataAtRowProp(currentRow, 'idRow'), IS_AKTIF = instance.getDataAtRowProp(currentRow, 'IS_AKTIF')
            var params = '';
            params += 'transId=' + filePAK;
            if (currentProp == 'filePak') {
                window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFilePAK'); ?>?' + params, "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");

            } else if (currentProp == 'AKSI') {
<?php
if (!isset($tabPAK) OR $tabPAK === TRUE) {
    ?>

                    bootbox.dialog("Anda yakin akan menonaktifkan baris yang anda pilih?", [
                        {
                            "label": "Lanjutkan",
                            "class": "btn-success",
                            "callback": function (e) {
                                $.ajax({
                                    url: '<?php echo site_url('sdm/trans_penugasan_pegawai/menonaktifkanPAK') ?>',
                                    type: 'post',
                                    dataType: 'json',
                                    data: {
                                        transId: idRow
                                    },
                                    beforeSend: function (jqXHR) {
                                        showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
                                    },
                                    success: function (response) {
                                        if (response.status) {
                                            initFormPAK();
                                            $htInstancePAK.loadData(response.dataHistoryPAK);
                                        }
                                        bootbox.alert(response.msg);
                                    },
                                    error: function (jqXHR) {
                                    },
                                    complete: function (jqXHR) {
                                        hideLoadingNotification();
                                    }
                                });
                            }
                        },
                        {
                            "label": "Batal",
                            "class": "btn-danger",
                            "callback": function (e) {

                            }
                        }
                    ]);
    <?php
} else {
    ?>
                    bootbox.alert('Pembatalan memiliki akses terbatas. Akun anda tidak memiliki hak akses.');
    <?php
}
?>
            } else if (currentProp == 'EDIT') {
<?php
if (!isset($tabPAK) OR $tabPAK === TRUE) {
    ?>
                    bootbox.dialog("Anda yakin akan mengedit baris yang anda pilih?", [
                        {
                            "label": "Lanjutkan",
                            "class": "btn-success",
                            "callback": function (e) {
                                initFormPAK();
                                disableForm('frmPAK');
                                $.ajax({
                                    url: '<?php echo site_url('sdm/trans_penugasan_pegawai/editPAK') ?>',
                                    type: 'post',
                                    dataType: 'json',
                                    data: {
                                        transId: idRow
                                    },
                                    beforeSend: function (jqXHR) {
                                        showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
                                    },
                                    success: function (response) {
                                        console.log(response[0]);
                                        $('#idTransPAK').val(response[0].IDROW);
                                        $('#tglSkPAK').val(response[0].TGLSK);
                                        $('#noSkPAK').val(response[0].NOSK);
                                        $('#tglPenilaianAwalPAK').val(response[0].MASAPENILAIANAWAL);
                                        $('#tglPenilaianAkhirPAK').val(response[0].MASAPENILAIANAKHIR);
                                        $('#tglPenilaianAkhirPAK').val(response[0].MASAPENILAIANAKHIR);

                                        $('#unsurLamaPAKPenunjang').val(response[0].UNSURLAMAPENUNJANG);
                                        $('#unsurLamaPAKUtama').val(response[0].UNSURLAMAUTAMA);
                                        // $('#unsurLamaPAKSebelumnya').val(response[0].UNSURLAMASEBELUM);

                                        $('#unsurBaruPAKPenunjang').val(response[0].UNSURBARUPENUNJANG);
                                        $('#unsurBaruPAKUtama').val(response[0].UNSURBARUUTAMA);
                                        // $('#unsurBaruPAKSebelumnya').val(response[0].UNSURBARUSEBELUM);

                                        $('#keteranganPAKPenunjang').val(response[0].KETERANGANPENUNJANG);
                                        $('#keteranganPAKUtama').val(response[0].KETERANGANUTAMA);
                                        // $('#keteranganPAKSebelumnya').val(response[0].KETERANGANSEBELUM);


                                        if (response[0].KODEPENGESAH) {
                                            $('#pengesahDalam').prop('checked', true);
                                            $inputNamaPejabatPAK.select2("enable", true);
                                            $('.pengesahDalamx').show();
                                            $('.pengesahLuarx').hide();
                                            $('.pengesahLuarx').prop('disabled', true);
                                            $('.pengesahDalamx').prop('disabled', false);
                                            $inputNamaPejabatPAK.select2("data", {id: response[0].KODEPENGESAH, text: response[0].PENGESAH});
                                            var attr = "";
                                            attr += '<option value="' + response[0].KODEJABATAN + '">' + response[0].JABATAN + '</option>';
                                            $('#selectJabatanPAK').html(attr);
                                        } else {
                                            $('#pengesahDalam').prop('checked', false);
                                            $('.pengesahLuarx').show();
                                            $('.pengesahDalamx').hide();
                                            $('.pengesahLuarx').prop('disabled', false);
                                            $('.pengesahDalamx').prop('disabled', true);
                                            $('#inputNamaPejabatPAKLuar').val(response[0].PENGESAH);
                                            $('#jabatanPenugasanLuar').val(response[0].JABATAN);
                                        }

                                        $('#btnSimpanPAK').prop('disabled', true);
                                        $('#btnBatalPAK').prop('disabled', true);
                                        $('#btnUbahPAK').prop('disabled', false);
                                        $('#btnTambahPAK').prop('disabled', false);
                                    },
                                    error: function (jqXHR) {
                                    },
                                    complete: function (jqXHR) {
                                        hideLoadingNotification();
                                    }
                                });
                            }
                        },
                        {
                            "label": "Batal",
                            "class": "btn-danger",
                            "callback": function (e) {

                            }
                        }
                    ]);
    <?php
} else {
    ?>
                    bootbox.alert('Pembatalan memiliki akses terbatas. Akun anda tidak memiliki hak akses.');
    <?php
}
?>
            }
            e.stopImmediatePropagation();
        });
    }


    function firstRowRenderer(instance, td, row, col, prop, value, cellProperties) {
        Handsontable.renderers.TextRenderer.apply(this, arguments);
        td.style.fontWeight = 'bold';
        td.style.color = 'red';
        td.style.background = '#CEC';
    }


    function afterSelectionEndPAK(row, col, row2, col2) {
        // STRICT: multiSelect must be turned OFF (set to FALSE)          
        var rowData = $htInstancePAK.getDataAtRow(row);

        var id = rowData.id;
        var JENISINPUT = rowData.jenisInput;
        var NOSK = rowData.noSk;
        var TGLSK = rowData.tglSk;
        var MASAPENILAIANAWAL = rowData.masaPenilaianAwal;
        var MASAPENILAIANAKHIR = rowData.masaPenilaianAkhir;
        var TOTALUNSURLAMA = rowData.unsurLama;
        var TOTALUNSURBARU = rowData.unsurBaru;
        var KETERANGAN = rowData.keterangan;
        var PENGESAH = rowData.pengesah;
        var JABATAN = rowData.jabatan;
        var KODEJABATAN = rowData.kodeJabatan;
        var KODEPENGESAH = rowData.kodePengesah;

        $inputNamaPejabatPAK.select2("data", {id: KODEPENGESAH, text: PENGESAH});

        clearForm('frmPAK');
        $('#idTransPAK').val(id);
        $('#tglSkPAK').val(TGLSK);
        $('#noSkPAK').val(NOSK);
        $('#tglPenilaianAwalPAK').val(MASAPENILAIANAWAL);
        $('#tglPenilaianAkhirPAK').val(MASAPENILAIANAKHIR);
        $('#unsurLamaPAKPenunjang').val(TOTALUNSURLAMA);
        $('#unsurLamaPAKUtama').val(TOTALUNSURLAMA);
        // $('#unsurLamaPAKSebelumnya').val(TOTALUNSURLAMA);
        $('#unsurBaruPAKPenunjang').val(TOTALUNSURBARU);
        $('#unsurBaruPAKUtama').val(TOTALUNSURBARU);
        // $('#unsurBaruPAKSebelumnya').val(TOTALUNSURBARU);
        $('#keteranganPAKPenunjang').val(KETERANGAN);
        $('#keteranganPAKUtama').val(KETERANGAN);
        // $('#keteranganPAKSebelumnya').val(KETERANGAN);
        $tglSkPAK.val(TGLSK);
        disableForm('frmPAK');
        $('#btnSimpanPAK').prop('disabled', true);
        $('#btnBatalPAK').prop('disabled', true);
        $('#btnUbahPAK').prop('disabled', false);
        $('#btnTambahPAK').prop('disabled', false);
    }

    function ajaxHistoryPAK(kodePegawai, callback) {
        $.ajax({
            url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataPAK') ?>',
            type: 'post',
            dataType: 'json',
            data: {
                kodePegawai: kodePegawai
            },
            beforeSend: function (jqXHR) {
                showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
            },
            success: callback,
            error: function (jqXHR) {
            },
            complete: function (jqXHR) {
                hideLoadingNotification();
            }
        });
    }


    function isNumberKey(evt)
    {
        var charCode = (evt.which) ? evt.which : event.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))
            return false;

        return true;
    }



</script>