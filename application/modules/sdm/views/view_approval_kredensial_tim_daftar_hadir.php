<style>
    .handsontable .readOnly{
        background-color: #eeeeee !important;
    }
</style>

<div class="row-fluid wrapper-judul">
    <div class="span3">
        <!-- <h4 class="judul">FILE<?= strtoupper($dtitle); ?></h4> -->
    </div>
    <div class="span9">
        <div class="btn-group right" style="margin-top: 6px;" id="div_kompetensi_file_btn">
            <button type="button" id="btnSimpanAllSetuju_kompetensi" class="btn btn-success"><i class="fa fa-lg fa-save"></i> Simpan Daftar Hadir </button>
            <!-- <button type="button" id="btnCetakPDFBeritaAcara" class="btn btn-warning"><i class="fa fa-lg fa-print"></i> Berita Acara </button>
            <button type="button" id="btnCetakPDFRekomendasiSPK" class="btn btn-warning"><i class="fa fa-lg fa-print"></i> Rekomendasi SPK </button> -->
        </div>
    </div>
</div>
<div class="row-fluid" style="margin-bottom: 10px;">
    <div>
        <div class="btn-group left span12" style="margin-top: 6px; margin-bottom: 6px;">
            <button type="button" id="btnTambahTimKredensial" class="btn-sm btn btn-primary"><i class="fa fa-lg fa-plus"></i> Tambah</button>
            <button type="button" id="btnBatalTimKredensial" class="btn-sm btn btn-danger"><i class="fa fa-lg fa-undo"></i> Batal</button>
            <button type="button" id="btnSimpanTimKredensial" class="btn btn-success"><i class="fa fa-lg fa-save"></i> Simpan</button>                      
        </div>
        <div class="span12" style="margin-left: 0px;">
            <div id="hotContent"></div>
        </div>
    </div>
</div>

<script type="text/javascript">
    var $tblFileAproval = null;
    var tblFileAprovalInitialized = false;
    var kodePengajuan = $('#input_detail_id').val();
    var kodeJadwalKredensial = $('#input_kode_jadwal').val();
    var xhr_simpan;
    var loginAsSuperpage_file = $("#id_elpage").val();
    var attr_kompetensi = 'disabled';
    var $hotContent = $('#hotContent');
    var $hotInstance;

    dataPegawaiJson = null;
    namaPegawaiJson = null;

    $(document).ready(function () {
        loadMstAnggotaTimKredensial(kodeJadwalKredensial);

        $('#btnTambahTimKredensial').on('click', function () {
            rows = $hotInstance.countRows();
            $hotInstance.alter('insert_row', rows, 1);
            $hotInstance.setDataAtRowProp(rows, 'NEW_ROW', 'true');
            $hotInstance.setDataAtRowProp(rows, 'IS_LUAR_LIST', 'true');
        });

        $('#btnSimpanTimKredensial').on('click', function(e) {
            if (kodeJadwalKredensial !== '' && kodeJadwalKredensial !== undefined) {
                $.ajax({
                    url: '<?php echo site_url('sdm/trans_jadwal_kredensial/simpanTimKredensial') ?>',
                    type: 'post',
                    dataType: 'json',
                    data: {
                        dataTimKredensial: $hotInstance.getData(),
                        kodeJadwalKredensial: kodeJadwalKredensial,
                        trans: 'approval'
                    },
                    beforeSend: function (xhr) {
                        showLoadingNotification('Sedang menyimpan data..');
                    },
                    success: function (response) {
                        bootbox.alert(response.msg);
                        loadTimKredensial(kodeJadwalKredensial);
                    },
                    error: function (xhr) {
                        bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
                    },
                    complete: function (jqXHR) {
                        hideLoadingNotification();
                    }
                });
            }
        });
        
        // $('#btnCetakPDFBeritaAcara').on('click', function(e) {
        //     if (kodePengajuan === ''){
        //         alert('Tidak dapat menemukan data pengajuan kredensial.\nSilakan refresh halaman.');
        //     } else {
        //         var url = "<?php echo site_url('sdm/approval_kredensial_tim/cetak_pdf_berita_acara') ?>" + "?id_pengajuan=" + kodePengajuan;
        //         var windowName = "Cetak Berita Acara";
        //         window.open(url, windowName, "height=600,width=900");
        //     }
        // });

        // $('#btnCetakPDFRekomendasiSPK').on('click', function(e) {
        //     if (kodePengajuan === ''){
        //         alert('Tidak dapat menemukan data pengajuan kredensial.\nSilakan refresh halaman.');
        //     } else {
        //         var url = "<?php echo site_url('sdm/approval_kredensial_tim/cetak_pdf_rekomendasi_spk') ?>" + "?id_pengajuan=" + kodePengajuan;
        //         var windowName = "Cetak Berita Acara";
        //         window.open(url, windowName, "height=600,width=900");
        //     }
        // });
    });

    function fcheckbox_kompetensi(el){
        let isChecked = el.checked;
        $(document).find('#tblFileAproval input:checkbox:enabled.class_kompetensi_status').each(function(i, elm) {
            $(elm).prop('checked', isChecked);
        });
    }

    function loadTimKredensial(kodeJadwalKredensial) {
        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: '<?php echo site_url('sdm/trans_jadwal_kredensial/loadTimKredensial') ?>',
            data: {
                kodeJadwalKredensial: kodeJadwalKredensial
            },
            beforeSend: function () {
                showLoadingNotification('Sedang memuat data. Mohon tunggu...');
            },
            success: function (response) {
                if (response.data.length > 0) {
                        $hotInstance.loadData(response.data);
                } else {
                        $hotInstance.loadData(response.data);
                        showToast('error', "Tidak ada data untuk ditampilkan.");
                }
                $('#btnTambahTimKredensial').prop('disabled', false);
                $('#btnSimpanTimKredensial').prop('disabled', false);
                $('#btnBatalTimKredensial').prop('disabled', false);
            },
            error: function () {
                showToast('error', 'Kesalahan belum teridentifikasi, silahkan refresh halaman.');
            },
            complete: function () {
                hideLoadingNotification();
            }
        });
    }

    function loadMstAnggotaTimKredensial(kodeJadwalKredensial) {
        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: '<?php echo site_url('sdm/trans_jadwal_kredensial/loadMstAnggotaTimKredensial') ?>',
            data: {
                kodeJadwalKredensial: kodeJadwalKredensial
            },
            beforeSend: function () {
                dataPegawaiJson = null;
                namaPegawaiJson = null;
            },
            success: function (response) {
                dataPegawaiJson = response.dataPegawai;
                namaPegawaiJson = response.namaPegawai;
            },
            error: function () {
            },
            complete: function () {
                initTable();
                loadTimKredensial(kodeJadwalKredensial);
                hideLoadingNotification();
            }
        });
    }

    function initTable() {
            if ($hotInstance) {
                $hotInstance.destroy();
            }

            $hotContent.html('');
            $hotContent.handsontable({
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
                            KODE: null,
                            KODE_JADWAL_KREDENSIAL: null,
                            IS_LUAR_LIST: null,
                            IS_LUAR_RS: null,
                            IS_HADIR: null,
                            KODE_PEGAWAI: null,
                            NAMA_PEGAWAI: null,
                            JABATAN_PEGAWAI: null,
                            EDIT: null,
                            NEW_ROW: 'false'
                    },
                    colWidths: [200, 75, 50, 50, 50, 25],
                    colHeaders: [
                            '<b>NAMA</b>',
                            '<b>JABATAN</b>',
                            '<b>LUAR RS</b>',
                            '<b>LUAR LIST</b>',
                            '<b>HADIR</b>',
                            '<b></b>'
                    ],
                    columns: [
                            // {
                            //     data: 'NAMA_PEGAWAI',
                            //     type: 'text',
                            //     readOnly: false,
                            // },
                            {
                                data: 'NAMA_PEGAWAI',
                                type: 'autocomplete',
                                strict: true,
                                source: namaPegawaiJson,
                                readOnly: false
                            },
                            {
                                data: 'JABATAN_PEGAWAI',
                                align: 'left',
                                type: 'autocomplete',
                                source: ['Ketua','Sekretaris','Anggota'],
                                strict: false,
                                readOnly: false
                            },
                            {
                                data: 'IS_LUAR_RS',
                                type: 'checkbox',
                                readOnly: false,
                                align: 'center'
                            },
                            {
                                data: 'IS_LUAR_LIST',
                                type: 'checkbox',
                                readOnly: true,
                                align: 'center'
                            },
                            {
                                data: 'IS_HADIR',
                                type: 'checkbox',
                                readOnly: false,
                                align: 'center'
                            },                            
                            {
                                data: 'BATAL',
                                type: 'text',
                                readOnly: true,
                                align: 'center'
                            }
                    ],
                    cells: function (row, col, prop) {
                            this.renderer = tabelRender
                    },
                    afterChange: function (chg, src) {
                        hotContentAfterChange(chg, src);
                    },
                    afterSelection: function(r, c, r2, c2) {
                        get_selected_jenis_kompetensi = $hotContent.handsontable('getSelected');
                                      
                    },
            });
            $hotInstance = $hotContent.handsontable('getInstance');
    }

    // RENDER HANDS ON TABLE
    function tabelRender(instance, td, row, col, prop, value, cellProperties) {
            var currentRowData = instance.getDataAtRow(row);
            var kodePegawai = currentRowData.KODE_PEGAWAI;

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

            if (kodePegawai !== null) {
                if (prop == 'JABATAN_PEGAWAI' || prop == 'IS_LUAR_RS') {
                    cellProperties.readOnly = true;
                }
            } else {
                if (prop == 'JABATAN_PEGAWAI' || prop == 'IS_LUAR_RS') {
                    cellProperties.readOnly = false;
                }
            }

            if (prop == 'BATAL') {
                    var $icon = '<i class="fa fa-lg fa-trash"></i>';
                    $(td).empty().append($icon);
                    $(td).addClass('btn-hapus-tim').data('row', row);;
                    $(td).css('cursor', 'pointer');
                    var newRow = instance.getDataAtRowProp(row, 'NEW_ROW');
                    var namaPegawaiCol = instance.propToCol('NAMA_PEGAWAI');
                    var cellMeta = instance.getCellMeta(row, namaPegawaiCol);
                    // tidak batal dan belum diverifikasi
                    if (newRow == 'true') {
                            $(td).addClass('btn-danger');
                    } else {
                            $(td).css({background: '#eeeeee'});
                    }

            }

            if (prop == 'JENIS_KETENAGAKERJAAN') {
                    $(td).addClass('btn-jenis-ketenagakerjaan').data('row', row);
            }
    }

    function hotContentAfterChange(chg, src) {                    
        if (src === 'edit') {
            if (chg[0][1] === 'NAMA_PEGAWAI') {
                var pilihNama = chg[0][3];
                var pilihKode = null;
                var pilihJabatan = null;
                var ketemu = false;
                if (dataPegawaiJson) {
                    $.each(dataPegawaiJson, function () {
                        if (this.NAMA_PEGAWAI.trim() === pilihNama.trim()) {
                            ketemu = true;
                            pilihKode = this.KODE_PEGAWAI;
                            pilihJabatan = this.JABATAN_PEGAWAI;

                        }
                    });
                }
                if (ketemu === false) {
                    $hotInstance.setDataAtRowProp(chg[0][0], 'KODE_PEGAWAI', null, 'manual');
                    $hotInstance.setDataAtRowProp(chg[0][0], 'IS_LUAR_RS', 'true');
                } else {
                    $hotInstance.setDataAtRowProp(chg[0][0], 'KODE_PEGAWAI', pilihKode);
                    $hotInstance.setDataAtRowProp(chg[0][0], 'JABATAN_PEGAWAI', pilihJabatan);
                    $hotInstance.setDataAtRowProp(chg[0][0], 'IS_LUAR_RS', null);
                    $hotInstance.getDataAtRowProp(chg[0][0], 'JABATAN_PEGAWAI');
                }
            }

            if (chg[0][2] !== chg[0][3]) {
                $hotInstance.setDataAtRowProp(chg[0][0], 'EDIT', '1', 'manual');
            }
            // fix bad value on checkbox delete/backspace
            $cellmeta = $hotInstance.getCellMeta(chg[0][0], $hotInstance.propToCol(chg[0][1]));
            if (typeof $cellmeta.checkedTemplate !== 'undefined') {
                if (chg[0][3] === '') {
                    $hotInstance.setDataAtRowProp(chg[0][0], chg[0][1], $cellmeta.uncheckedTemplate, 'on_empty');
                }
            }
        }
    }

</script>