<style>
    .handsontable .readOnly{
        background-color: #eeeeee !important;
    }

    .input-date {
        width: 179px;
    }
</style>

<div class="row-fluid wrapper-judul">
    <div class="span3">
        <!-- <h4 class="judul">FILE<?= strtoupper($dtitle); ?></h4> -->
    </div>
    <div class="span9">
        <div class="btn-group right" style="margin-top: 6px;" id="div_kompetensi_file_btn">
            <button type="button" id="btnSimpanBerkasKredensial" class="btn btn-success"><i class="fa fa-lg fa-save"></i>Simpan</button>
            <button type="button" id="btnCetakPDFBeritaAcara" class="btn btn-warning"><i class="fa fa-lg fa-print"></i> Berita Acara </button>
            <button type="button" id="btnCetakPDFRekomendasiSPK" class="btn btn-info"><i class="fa fa-lg fa-print"></i> Rekomendasi SPK </button>
        </div>
    </div>
</div>
<div class="row-fluid" style="margin-bottom: 10px;">
    <form id="form_ba_kredensial" class="form-horizontal">
       <!--  <input type="hidden" name="vitalSignId" id="vitalSignId" value="" /> -->
        <div class="span6">
            <br><br>            
            <fieldset id="fBeritaAcara">  
                <legend><h5><strong>BERITA ACARA</strong></h5></legend>
                <div class=" span12">
                    <label class="span2">Nomor</label>
                    <div class="span10">
                        <input type="text" class="form-control" name="no_ba_kredensial" id="no_ba_kredensial" required>
                    </div>
                </div>
                <div class=" span12">
                    <label class="span2">Tanggal</label>
                    <div class="span10">
                        <div id="date_tgl_ba_kredensial" class="input-append date">
                            <input class="input-date date-masked" value="" data-autoclose="false" data-format="dd-mm-yyyy" type="text" name="tgl_ba_kredensial" id="tgl_ba_kredensial" data-placement="bottom" required>
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class=" span12">
                    <label class="span2">Status Kelayakan</label>
                    <div class="span10">
                        <div class="input-group">
                            <select id="status_layak_ba_kredensial" name="status_layak_ba_kredensial" class="form-control">
                                <option value="">...</option>
                                <option value="1">Layak</option>
                                <option value="2">Tidak Layak</option>
                            </select>
                            <!-- <label class="radio-inline"><input type="radio" id="layak_ba_kredensial" name="is_layak_ba_kredensial" value="1" required>Layak</label>
                            <label class="radio-inline"><input type="radio" id="tidak_layak_ba_kredensial" name="is_layak_ba_kredensial" value="0" required>Tidak Layak</label> -->
                        </div>
                    </div>
                </div>
            </fieldset>
        </div>
        <div class="span6">
            <br><br>            
            <fieldset id="fRekomendasiSPK">  
                <legend><h5><strong>REKOMENDASI SPK</strong></h5></legend>
                <div class=" span12">
                    <label class="span2">Nomor</label>
                    <div class="span10">
                        <input type="text" class="form-control" name="no_rek_spk_kredensial" id="no_rek_spk_kredensial" required>
                    </div>
                </div>
                <div class=" span12">
                    <label class="span2">Tanggal</label>
                    <div class="span10">
                        <div id="date_tgl_ba_kredensial" class="input-append date">
                            <input class="input-date date-masked" value="" data-autoclose="false" data-format="dd-mm-yyyy" type="text" name="tgl_rek_spk_kredensial" id="tgl_rek_spk_kredensial" data-placement="bottom" required>
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class=" span12">
                    <label class="span2">Kesimpulan</label>
                    <div class="span10">
                        <textarea class="form-control" name="kesimpulan_rek_spk_kredensial" id="kesimpulan_rek_spk_kredensial" required></textarea>
                    </div>
                </div>
            </fieldset>
            <br><br><br><br>
        </div>
       <!--  <div class="span12"> -->
            <br><br><br><br>          
            <fieldset id="fTimKredensial">  
                <legend><h5><strong>TIM KREDENSIAL</strong></h5></legend>
                <div>
                    <div class="btn-group left span12" style="margin-top: 6px; margin-bottom: 6px;">
                        <button type="button" id="btnTambahTimKredensial" class="btn-sm btn btn-primary"><i class="fa fa-lg fa-plus"></i> Tambah</button>
                        <button type="button" id="btnBatalTimKredensial" class="btn-sm btn btn-danger"><i class="fa fa-lg fa-undo"></i> Batal</button>
                        <button type="button" id="btnSimpanTimKredensial" class="btn btn-success"><i class="fa fa-lg fa-save"></i> Simpan</button>                      
                    </div>
                    <div class="span12" style="margin-left: 0px;">
                        <div id="hotAnggotaAppTim"></div>
                    </div>
                </div>
            </fieldset>
        <!-- </div> -->
    </form>
<!-- <div class="row-fluid" style="margin-bottom: 10px;">
    
</div> -->
</div>

<script type="text/javascript">
    var $tblFileAproval = null;
    var tblFileAprovalInitialized = false;
    var kodePengajuan = $('#input_detail_id').val();
    var kodeJadwalKredensial = $('#input_kode_jadwal').val();
    var xhr_simpan;
    var loginAsSuperpage_file = $("#id_elpage").val();
    var attr_kompetensi = 'disabled';
    var $hotAnggotaAppTim = $('#hotAnggotaAppTim');
    var $hotInstanceAnggotaAppTim;

    dataPegawaiJson = null;
    namaPegawaiJson = null;
    get_selected_tim_approval = null;

    $(document).ready(function () {
        loadBerkasKredensial(kodeJadwalKredensial);
        loadMstAnggotaTimKredensialBK(kodeJadwalKredensial);
        $('.date').datetimepicker({
            format: 'dd-MM-yyyy hh:mm',
            autoclose: true,
            pickSeconds: false,
            useCurrent: false,
            minDate: new Date()
        });

        $('#tgl_ba_kredensial, #tgl_rek_spk_kredensial').inputmask("datetime",{
            mask: "1-2-y h:s",
            placeholder: "__-__-____ __:__",
            leapday: "29-02-",
            separator: "-",
            alias: "dd-mm-yyyy hh:mm"
        });

        $('#btnTambahTimKredensial').on('click', function () {
            rows = $hotInstanceAnggotaAppTim.countRows();
            $hotInstanceAnggotaAppTim.alter('insert_row', rows, 1);
            $hotInstanceAnggotaAppTim.setDataAtRowProp(rows, 'NEW_ROW', 'true');
            $hotInstanceAnggotaAppTim.setDataAtRowProp(rows, 'IS_LUAR_LIST', 'true');
        });

        $('#btnSimpanBerkasKredensial').on('click', function(e) {
            var data = $('#form_ba_kredensial').serializeObject();

            console.log(data, kodeJadwalKredensial);
            if (kodeJadwalKredensial !== '' && kodeJadwalKredensial !== undefined) {
                $.ajax({
                    url: '<?php echo site_url('sdm/approval_kredensial_tim/simpan_berkas_kredensial') ?>',
                    type: 'post',
                    dataType: 'json',
                    data: {
                        dataBA: $('#form_ba_kredensial').serializeObject(),
                        kodeJadwalKredensial: kodeJadwalKredensial,
                        trans: 'approval'
                    },
                    beforeSend: function (xhr) {
                        showLoadingNotification('Sedang menyimpan data..');
                    },
                    success: function (response) {
                        bootbox.alert(response.msg);
                        loadBerkasKredensial(kodeJadwalKredensial);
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
        
        $('#btnCetakPDFBeritaAcara').on('click', function(e) {
            if (kodePengajuan === ''){
                alert('Tidak dapat menemukan data pengajuan kredensial.\nSilakan refresh halaman.');
            } else {
                var url = "<?php echo site_url('sdm/approval_kredensial_tim/cetak_pdf_berita_acara') ?>" + "?id_pengajuan=" + kodePengajuan + "&kodeJadwalKredensial=" + kodeJadwalKredensial;
                var windowName = "Cetak Berita Acara";
                window.open(url, windowName, "height=600,width=900");
            }
        });

        $('#btnCetakPDFRekomendasiSPK').on('click', function(e) {
            if (kodePengajuan === ''){
                alert('Tidak dapat menemukan data pengajuan kredensial.\nSilakan refresh halaman.');
            } else {
                var url = "<?php echo site_url('sdm/approval_kredensial_tim/cetak_pdf_rekomendasi_spk') ?>" + "?id_pengajuan=" + kodePengajuan + "&kodeJadwalKredensial=" + kodeJadwalKredensial;
                var windowName = "Cetak Berita Acara";
                window.open(url, windowName, "height=600,width=900");
            }
        });
    });

    function fcheckbox_kompetensi(el){
        let isChecked = el.checked;
        $(document).find('#tblFileAproval input:checkbox:enabled.class_kompetensi_status').each(function(i, elm) {
            $(elm).prop('checked', isChecked);
        });
    }

    function loadBerkasKredensial(kodeJadwalKredensial) {
        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: '<?php echo site_url('sdm/approval_kredensial_tim/loadBerkasKredensial') ?>',
            data: {
                kodeJadwalKredensial: kodeJadwalKredensial
            },
            beforeSend: function () {
                showLoadingNotification('Sedang memuat data. Mohon tunggu...');
            },
            success: function (response) {
                if (response.data) {
                    $('#no_ba_kredensial').val(response.data.NO_BA);
                    $('#tgl_ba_kredensial').val(response.data.TGL_JAM_BA);
                    $('#status_layak_ba_kredensial').val(response.data.STATUS_KELAYAKAN);
                    $('#no_rek_spk_kredensial').val(response.data.NO_REKOMENDASI_SPK);
                    $('#tgl_rek_spk_kredensial').val(response.data.TGL_JAM_REKOMENDASI_SPK);
                    $('#kesimpulan_rek_spk_kredensial').val(response.data.KESIMPULAN);
                    showToast('success', 'Berhasil menampilkan data');
                } else {
                        showToast('error', response.msg);
                }
            },
            error: function () {
                showToast('error', 'Kesalahan belum teridentifikasi, silahkan refresh halaman.');
            },
            complete: function () {
                hideLoadingNotification();
            }
        });
    }

    function loadTimKredensialBK(kodeJadwalKredensial) {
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
                        $hotInstanceAnggotaAppTim.loadData(response.data);
                } else {
                        $hotInstanceAnggotaAppTim.loadData(response.data);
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

    function loadMstAnggotaTimKredensialBK(kodeJadwalKredensial) {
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
                initTableBK();
                loadTimKredensialBK(kodeJadwalKredensial);
                hideLoadingNotification();
            }
        });
    }

    function initTableBK() {
            if ($hotInstanceAnggotaAppTim) {
                $hotInstanceAnggotaAppTim.destroy();
            }

            $hotAnggotaAppTim.html('');
            $hotAnggotaAppTim.handsontable({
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
                            IS_TTD: null,
                            KODE_PEGAWAI: null,
                            NAMA_PEGAWAI: null,
                            JABATAN_PEGAWAI: null,
                            EDIT: null,
                            NEW_ROW: 'false'
                    },
                    colWidths: [50, 50, 200, 75, 50, 50, 25],
                    colHeaders: [
                            '<b>LUAR LIST</b>',
                            '<b>LUAR RS</b>',
                            '<b>NAMA</b>',
                            '<b>JABATAN</b>',                            
                            '<b>HADIR</b>',
                            '<b>TTD</b>',
                            '<b></b>'
                    ],
                    columns: [
                            // {
                            //     data: 'NAMA_PEGAWAI',
                            //     type: 'text',
                            //     readOnly: false,
                            // },
                            {
                                data: 'IS_LUAR_LIST',
                                type: 'checkbox',
                                readOnly: true,
                                align: 'center'
                            },
                            {
                                data: 'IS_LUAR_RS',
                                type: 'checkbox',
                                readOnly: true,
                                align: 'center'
                            },
                            {
                                data: 'NAMA_PEGAWAI',
                                type: 'autocomplete',
                                strict: true,
                                source: function (query, process) {
                                    if (get_selected_tim_approval !== null) {
                                        var isLuarRS =  $hotAnggotaAppTim.handsontable('getDataAtRowProp', get_selected_tim_approval[0], 'IS_LUAR_RS');

                                        if (isLuarRS !== true && isLuarRS !== 'true'){
                                            process(namaPegawaiJson);                                    
                                        }else{
                                            process([]);
                                        }
                                    } else {
                                        process([]);
                                    }
                                    
                                },
                                readOnly: true
                            },
                            {
                                data: 'JABATAN_PEGAWAI',
                                align: 'left',
                                type: 'autocomplete',
                                source: ['Ketua','Sekretaris','Anggota'],
                                strict: false,
                                readOnly: true
                            },
                            {
                                data: 'IS_HADIR',
                                type: 'checkbox',
                                readOnly: false,
                                align: 'center'
                            },
                            {
                                data: 'IS_TTD',
                                type: 'checkbox',
                                readOnly: true,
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
                            var isNewRow = $hotAnggotaAppTim.handsontable('getDataAtRowProp', row, 'NEW_ROW');
                            var isLuarRS = $hotAnggotaAppTim.handsontable('getDataAtRowProp', row, 'IS_LUAR_RS');
                            var isHadir = $hotAnggotaAppTim.handsontable('getDataAtRowProp', row, 'IS_HADIR');
                            var isTTD = $hotAnggotaAppTim.handsontable('getDataAtRowProp', row, 'IS_TTD');
                            var cellProperties = {};
                            
                            if (prop === 'NAMA_PEGAWAI' || prop === 'JABATAN_PEGAWAI' || prop === 'IS_LUAR_RS') {
                                if (isNewRow === 'true') {
                                    if (prop === 'JABATAN_PEGAWAI') {
                                        if (isLuarRS === 'true' || isLuarRS === true) {
                                            console.log(isLuarRS);
                                            cellProperties.readOnly = false;
                                        } else {
                                            cellProperties.readOnly = true;
                                        }
                                    } else {
                                        cellProperties.readOnly = false;
                                    }
                                } else {
                                    cellProperties.readOnly = true;                                   
                                }
                            }

                            if (prop === 'IS_TTD') {
                                if (isHadir === 'true' || isHadir === true) {
                                    cellProperties.readOnly = false;
                                } else {
                                    cellProperties.readOnly = true;
                                }
                            }

                            return cellProperties;
                    },
                    afterChange: function (chg, src) {
                        hotAnggotaAppTimAfterChange(chg, src);
                    },
                    afterSelection: function(r, c, r2, c2) {
                        get_selected_tim_approval = $hotAnggotaAppTim.handsontable('getSelected');
                                      
                    },
            });
            $hotInstanceAnggotaAppTim = $hotAnggotaAppTim.handsontable('getInstance');
    }

    // RENDER HANDS ON TABLE
    function tabelRender(instance, td, row, col, prop, value, cellProperties) {
            var currentRowData = instance.getDataAtRow(row);
            var kodePegawai = currentRowData.KODE_PEGAWAI;
            var kodeTransaksi = currentRowData.KODE;
            var isNewRow = currentRowData.NEW_ROW;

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

            // if (kodeTransaksi !== null) {
            //     if (prop == 'JABATAN_PEGAWAI' || prop == 'IS_LUAR_RS') {
            //     }
            // }

            // if (kodePegawai !== null) {
            //     if (prop == 'IS_HADIR') {
            //         cellProperties.readOnly = false;
            //     } else {
            //         cellProperties.readOnly = false;
            //     }
            // } else {
            //     if (prop == 'JABATAN_PEGAWAI' || prop == 'IS_LUAR_RS') {
            //         cellProperties.readOnly = false;
            //     }
            // }
            // if(isNewRow === 'true') {
            //     if (prop == 'NAMA_PEGAWAI' || prop == 'JABATAN_PEGAWAI' || prop == 'IS_LUAR_RS' || prop == 'IS_LUAR_LIST') {
            //         cellProperties.readOnly = true;
            //     }
            // } else {
            //     cellProperties.readOnly = false;
            // }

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

            // if (prop == 'JENIS_KETENAGAKERJAAN') {
            //         $(td).addClass('btn-jenis-ketenagakerjaan').data('row', row);
            // }
    }

    function hotAnggotaAppTimAfterChange(chg, src) {                    
        if (src === 'edit') {
            if (chg[0][1] === 'NAMA_PEGAWAI') {
                var pilihNama = chg[0][3];
                var pilihKode = null;
                var pilihJabatan = null;
                var ketemu = false;
                var isLuarRS = $hotInstanceAnggotaAppTim.getDataAtRowProp(chg[0][0], 'IS_LUAR_RS');

                if (dataPegawaiJson) {
                    $.each(dataPegawaiJson, function () {
                        if (this.NAMA_PEGAWAI.trim() === pilihNama.trim()) {
                            ketemu = true;
                            pilihKode = this.KODE_PEGAWAI;
                            pilihJabatan = this.JABATAN_PEGAWAI;

                        }
                    });
                }

                if (isLuarRS === true || isLuarRS === 'true') {
                    $hotInstanceAnggotaAppTim.setDataAtRowProp(chg[0][0], 'KODE_PEGAWAI', '', 'manual');
                } else if (ketemu === false) {
                    $hotInstanceAnggotaAppTim.setDataAtRowProp(chg[0][0], 'KODE_PEGAWAI', '', 'manual');
                    $hotInstanceAnggotaAppTim.setDataAtRowProp(chg[0][0], 'NAMA_PEGAWAI', '', 'manual');
                    $hotInstanceAnggotaAppTim.setDataAtRowProp(chg[0][0], 'JABATAN_PEGAWAI', '', 'manual');
                } else {
                    $hotInstanceAnggotaAppTim.setDataAtRowProp(chg[0][0], 'KODE_PEGAWAI', pilihKode);
                    $hotInstanceAnggotaAppTim.setDataAtRowProp(chg[0][0], 'JABATAN_PEGAWAI', pilihJabatan);
                }
            }

            if (chg[0][1] === 'IS_LUAR_RS') {
                $hotInstanceAnggotaAppTim.setDataAtRowProp(chg[0][0], 'KODE_PEGAWAI', '', 'manual');
                $hotInstanceAnggotaAppTim.setDataAtRowProp(chg[0][0], 'NAMA_PEGAWAI', '', 'manual');
                $hotInstanceAnggotaAppTim.setDataAtRowProp(chg[0][0], 'JABATAN_PEGAWAI', '', 'manual');
            }

            if (chg[0][1] === 'IS_HADIR') {
                $hotInstanceAnggotaAppTim.setDataAtRowProp(chg[0][0], 'IS_TTD', null, 'manual');
            }

            if (chg[0][2] !== chg[0][3]) {
                $hotInstanceAnggotaAppTim.setDataAtRowProp(chg[0][0], 'EDIT', '1', 'manual');
            }
            // fix bad value on checkbox delete/backspace
            $cellmeta = $hotInstanceAnggotaAppTim.getCellMeta(chg[0][0], $hotInstanceAnggotaAppTim.propToCol(chg[0][1]));
            if (typeof $cellmeta.checkedTemplate !== 'undefined') {
                if (chg[0][3] === '') {
                    $hotInstanceAnggotaAppTim.setDataAtRowProp(chg[0][0], chg[0][1], $cellmeta.uncheckedTemplate, 'on_empty');
                }
            }
        }
    }

</script>