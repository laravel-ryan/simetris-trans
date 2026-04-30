<style type="text/css">
    div[id^="container"][class^="span"] {
        /*background-color: cyan;*/
        margin-bottom: 10px;
        padding-bottom: 0;
    }

    div.wrapper-judul {
        background-color: #333;
        color: #FFF !important;
        margin: 0px;
        text-align: justify;
        /*padding: 10px;*/
    }

    h4.judul {
        float: left;
        margin: 10px;
        /*text-align: center;*/
        padding: 0px;
    }

    div.wrapper-judul>button {
        margin: 5px;
    }

    .fl-right {
        float: right;
    }

    #inputContentPelayananFasilitas {
        width: 100%;
    }
</style>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span>
    </div>
</div>

<div class="row-fluid">
    <span class="blinker right">SETTING PERAWATAN FASILITAS</span>
</div>

<div class="row-fluid">
    <div class="bs-docs-example">
        <form id="inputFormPencarian" method="POST">
            <input type="text" name="key" placeholder="Cari Unit Instalasi" id="kataKunci" class="input-medium">
            <button style="margin-top: -0px;" class="btn" id="search" type="button">Cari</button>
            <button style="margin-top: -0px;" class="btn" id="refresh" type="button">Refresh</button>
        </form>
    </div>
</div>

<div class="row-fluid">
    <div id="notifikasi" class="alert alert-info hide">
        <button type="button" class="close">&times;</button>
        <h4>
            <p id="notifJudul"></p>
        </h4>
        <p id="notifTeks"></p>
    </div>
</div>

<div class="row-fluid">
    <form method="post">

        <div class="row-fluid">
            <div class="btn-group">
                <button type="button" id="inputTambahData" class="btn btn-primary">
                    <i class="icon-white fa fa-plus"></i>Tambah
                </button>
                <button type="button" id="inputUbahData" class="btn btn-warning">
                    <i class="icon-white fa fa-pencil"></i>Ubah
                </button>
                <button type="button" id="inputBatal" class="btn btn-danger" disabled="">
                    <i class="icon-white fa fa-times"></i>Batal
                </button>
                <button type="submit" id="inputSimpan" class="btn btn-success" disabled="">
                    <i class="icon-white fa fa-floppy-o"></i>Simpan
                </button>
            </div>
        </div>
        <br>
        <div class="row-fluid">
            <div class="row-fluid wrapper-judul btn-success">
                <h4 class="judul" style="color:#FFFFFF">Rincian Perawatan Fasilitas</h4>
                <div style="clear:both;"></div>
            </div>
        </div>

        <div class="row-fluid">
            <div id="hotPerawatanFasilitas"></div>
        </div>

        <br><br>

    </form>
</div>

<script type="text/javascript">
    var $hotPerawatanFasilitas = $('#hotPerawatanFasilitas');
    var $hotPerawatanFasilitasInstance;

    var btnTambah = $('button#inputTambahData');
    var btnSimpan = $('button#inputSimpan');
    var btnBatal = $('button#inputBatal');
    var btnUbah = $('button#inputUbahData');
    var btnRefresh = $('button#refresh');
    var btnSearch = $('button#search');

    var kataKunci = $('#kataKunci').val();
    var refHubunganPeserta = <?php echo $refHubunganPeserta; ?>;
    var arrHubunganPeserta = <?php echo $arrHubunganPeserta; ?>;
    var refKelas = <?php echo $refKelas; ?>;
    var arrKelas = <?php echo $arrKelas; ?>;
    var refCaraBayar = <?php echo $refCaraBayar; ?>;
    var refUnitInstalasi = <?php echo $refUnitInstalasi; ?>;

    var setReadOnlyCells = true;

    var dataSchema = {
        MPLYF_KODE,
        MPLYF_TGL_AWAL,
        MPLYF_TGL_AKHIR,
        MPLYF_PERSEN_JSRS,
        MPLYF_PERSEN_JSBHP,
        MPLYF_PERSEN_JSALAT,
        MPLYF_PERSEN_JPOPERATOR,
        MPLYF_PERSEN_JPANESTHESI,
        MPLYF_PERSEN_JPPARAMEDIK,
        MPLYF_LASTUPDATE,
        MPLYF_USERUPDATE,
        REF_CARA_BAYAR_RCB_KODE,
        RCB_NAMA,
        MST_UNIT_INSTALASI_MINS_KODE,
        MINS_NAMA,
        REF_KATEGORI_PLY_RKPL_KODE,
        RKPL_NAMA,
        REF_JENIS_Perawatan_RJPG_KODE,
        RJPG_NAMA,
        REF_HUB_PST_RHPST_KODE,
        RHPST_KODE,
        REF_GOLONGAN_Perawatan_RGPG_KODE,
        RGPG_NAMA,
        REF_KELAS_RKLS_KODE,
        RKLS_NAMA,
        MPLYF_IS_FASILITAS,
        EDITED: null,
        NEW_ROW: '1',
        CELLS_MODE: null
    };
    var colHeaders = [
        'Cara Bayar',
        'Instalasi',
        'Kategori Pelayanan',
        'Golongan Pegawai',
        'Hubungan Peserta',
        'Jenis Pegawai',
        'Kelas', 
        'TANGGAL AWAL',
        'TANGGAL AKHIR',
        'Rp JS.RS',
        'Rp JS.BHP',
        'Rp JS.ALAT',
        'Rp JP.OPR',
        'Rp JP.ANS',
        'Rp JP.PRMDK',
        'Fasilitas'
    ];
    var columns = [
        {
            data: 'RCB_NAMA',
            type: 'autocomplete',
            readOnly: true,
            source: refCaraBayar,
            strict: true
        },
        {
            data: 'MINS_NAMA',
            type: 'autocomplete',
            readOnly: true,
            source: refUnitInstalasi,
            strict: true
        },
        
        {
            data: 'RKPL_NAMA',
            type: 'autocomplete',
            readOnly: true,
            source: refKategoriPelayanan,
            strict: true
        }, 

        {
            data: 'RGPG_NAMA',
            type: 'autocomplete',
            readOnly: true,
            source: refGolonganPegawai,
            strict: true
        },
        {
            data: 'RHPST_NAMA',
            type: 'autocomplete',
            readOnly: true,
            source: refHubunganPeserta,
            strict: true
        },
        {
            data: 'RJPG_NAMA',
            type: 'autocomplete',
            readOnly: true,
            source: refJenisPegawai,
            strict: true
        },
        {
            data: 'RKLS_NAMA',
            type: 'autocomplete',
            readOnly: true,
            source: refKelas,
            strict: true
        }, 

        {
            data: 'MPLYD_TGL_AWAL',
            type: 'date',
            dateFormat: 'dd-mm-yy',
            readOnly: true,
            allowInvalid: false
        },
        {
            data: 'MPLYD_TGL_AKHIR',
            type: 'date',
            dateFormat: 'dd-mm-yy',
            readOnly: true
        }, 
        {
            data: 'MPLYD_NOMINAL_JSRS',
            type: 'numeric',
            language: 'id',
            format: '0,0.00',
            readOnly: true
        },
        {
            data: 'MPLYD_NOMINAL_JSBHP',
            type: 'numeric',
            language: 'id',
            format: '0,0.00',
            readOnly: true
        },
        {
            data: 'MPLYD_NOMINAL_JSALAT',
            type: 'numeric',
            language: 'id',
            format: '0,0.00',
            readOnly: true
        },
        {
            data: 'MPLYD_NOMINAL_JPOPERATOR',
            type: 'numeric',
            language: 'id',
            format: '0,0.00',
            readOnly: true
        },
        {
            data: 'MPLYD_NOMINAL_JPANESTHESI',
            type: 'numeric',
            language: 'id',
            format: '0,0.00',
            readOnly: true
        },
        {
            data: 'MPLYD_NOMINAL_JPPARAMEDIK',
            type: 'numeric',
            language: 'id',
            format: '0,0.00',
            readOnly: true
        },
        {data: 'MPLYF_IS_FASILITAS', type: 'checkbox', align: 'center', checkedTemplate: 1, uncheckedTemplate: 0, readOnly: true},
			 
    ]

    $(document).ready(function() {

        initHotPerawatanFasilitas();
        loadDataPerawatanFasilitas();

        btnUbah.on('click', function() {
            var kataKunci = $('#kataKunci').val();
            loadDataPerawatanFasilitas(kataKunci, 1, false);
            btnBatal.prop('disabled', false);
        });

        btnBatal.on('click', function() {
            loadDataPerawatanFasilitas(kataKunci, 0, false);
            btnBatal.prop('disabled', true);
            btnSimpan.prop('disabled', true);
        });

        btnSimpan.on('click', function() {
            var kataKunci = $('#kataKunci').val();
            saveDataPerawatanFasilitas(kataKunci, 0, false);
            return false;
        });

        btnTambah.on('click', function() {
            var kataKunci = $('#kataKunci').val();
            loadDataPerawatanFasilitas(kataKunci, 0, true);
        });

        btnRefresh.on('click', function() {
            $('#kataKunci').val('');
            loadDataPerawatanFasilitas('', 0, false);
            return false;
        });

        btnSearch.on('click', function() {
            var kataKunci = $('#kataKunci').val();
            loadDataPerawatanFasilitas(kataKunci);
            return false;
        });
    });



    /**
     * Aksi onchange Handsontable cells
     * @param  {[type]} chg [description]
     * @param  {[type]} src [description]
     * @return {[type]}     [description]
     */
    function afterChangeAction(chg, src) {
        if (src === 'edit') {
            btnSimpan.prop('disabled', false);
            btnBatal.prop('disabled', false);

            if (chg) {
                var field = chg[0][1];
                var row = chg[0][0];
                var value = chg[0][3];

                switch (field) {
                    case 'RCB_NAMA':
                        var exp = value.split(' | ');
                        var caraBayarId = exp[1];
                        $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'KODE_CARA_BAYAR', caraBayarId, 'manual');
                        break;

                    case 'MINS_NAMA':
                        var exp = value.split(' | ');
                        var unitInstalasiId = exp[1];
                        $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'KODE_UNIT_INSTALASI', unitInstalasiId, 'manual');
                        break;

                    case 'RGP_NAMA':
                        var golPesertaId = refHubunganPeserta[value];
                        $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'KODE_GOLONGAN_PESERTA', golPesertaId, 'manual');
                        break;

                    case 'RKLS_NAMA':
                        var refKelasId = refKelas[value];
                        $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'KODE_KELAS_Perawatan', refKelasId, 'manual');
                        break;

                    case 'MPLYD_PERSEN_SUBSIDI':

                        if (value == '') {
                            var persen = 0;
                        } else if (value > 100) {
                            var persen = 100;
                        } else {
                            var persen = value;
                        }

                        $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'MPLYD_PERSEN_SUBSIDI', persen, 'manual');
                        $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'MPLYD_NOMINAL_SUBSIDI', 0, 'manual');

                        break;

                    case 'MPLYD_NOMINAL_SUBSIDI':
                        if (value > 0) {
                            $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'MPLYD_PERSEN_SUBSIDI', 0, 'manual');
                            $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'MPLYD_NOMINAL_SUBSIDI', value, 'manual');
                        }
                        break;

                    case 'MPLYD_PERSEN_CS':
                        if (value == '') {
                            var persen = 0;
                        } else if (value > 100) {
                            var persen = 100;
                        } else {
                            var persen = value;
                        }

                        $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'MPLYD_PERSEN_CS', persen, 'manual');
                        $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'MPLYD_NOMINAL_CS', 0, 'manual');
                        break;

                    case 'MPLYD_NOMINAL_CS':
                        if (value > 0) {
                            $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'MPLYD_PERSEN_CS', 0, 'manual');
                            $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'MPLYD_NOMINAL_CS', value, 'manual');
                        }
                        break;


                    case 'MPLYD_PERSEN_SUBSIDI':
                        if (value == '') {
                            var persen = 0;
                        } else if (value > 100) {
                            var persen = 100;
                        } else {
                            var persen = value;
                        }

                        $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'MPLYD_PERSEN_SUBSIDI', persen, 'manual');
                        $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'MPLYD_NOMINAL_SUBSIDI', 0, 'manual');
                        break;

                    case 'MPLYD_NOMINAL_SUBSIDI':
                        if (value > 0) {
                            $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'MPLYD_PERSEN_SUBSIDI', 0, 'manual');
                            $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'MPLYD_NOMINAL_SUBSIDI', value, 'manual');
                        }
                        break;

                    case 'MPLYD_PERSEN_FASILITAS ':
                        if (value == '') {
                            var persen = 0;
                        } else if (value > 100) {
                            var persen = 100;
                        } else {
                            var persen = value;
                        }

                        $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'MPLYD_PERSEN_FASILITAS ', persen, 'manual');
                        $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'MPLYD_NOMINAL_FASILITAS ', 0, 'manual');

                        $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'MPLYD_NOMINAL_JSRS', 0, 'manual');
                        $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'MPLYD_NOMINAL_JSBHP', 0, 'manual');
                        $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'MPLYD_NOMINAL_JSALAT', 0, 'manual');
                        $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'MPLYD_NOMINAL_JPOPERATOR', 0, 'manual');
                        $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'MPLYD_NOMINAL_JPANESTHESI', 0, 'manual');
                        $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'MPLYD_NOMINAL_JPPARAMEDIK', 0, 'manual');

                        break;

                    case 'MPLYD_NOMINAL_JSRS':
                    case 'MPLYD_NOMINAL_JSBHP':
                    case 'MPLYD_NOMINAL_JSALAT':
                    case 'MPLYD_NOMINAL_JPOPERATOR':
                    case 'MPLYD_NOMINAL_JPANESTHESI':
                    case 'MPLYD_NOMINAL_JPPARAMEDIK':

                        var tot = 0;
                        var s = $hotPerawatanFasilitas.handsontable('getDataAtRowProp', row, 'MPLYD_NOMINAL_JSRS');
                        var p = $hotPerawatanFasilitas.handsontable('getDataAtRowProp', row, 'MPLYD_NOMINAL_JSBHP');
                        var t = $hotPerawatanFasilitas.handsontable('getDataAtRowProp', row, 'MPLYD_NOMINAL_JSALAT');
                        var r = $hotPerawatanFasilitas.handsontable('getDataAtRowProp', row, 'MPLYD_NOMINAL_JPOPERATOR');
                        var i = $hotPerawatanFasilitas.handsontable('getDataAtRowProp', row, 'MPLYD_NOMINAL_JPANESTHESI');
                        var k = $hotPerawatanFasilitas.handsontable('getDataAtRowProp', row, 'MPLYD_NOMINAL_JPPARAMEDIK');

                        tot += parseInt(s) + parseInt(p) + parseInt(t) + parseInt(r) + parseInt(i) + parseInt(k);

                        $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'MPLYD_NOMINAL_FASILITAS ', tot, 'manual');
                        if (tot > 0) {
                            $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'MPLYD_PERSEN_FASILITAS ', 0, 'manual');
                        }

                        break;
                }

                var isNewRow = $hotPerawatanFasilitas.handsontable('getDataAtRowProp', row, 'NEW_ROW');
                if (isNewRow != 1) {
                    $hotPerawatanFasilitas.handsontable('setDataAtRowProp', row, 'EDITED', 1, 'manual');
                }
            }
        }
    }

    /**
     * Load JSON Perawtan fasilitas
     * @param  string key
     * @param  int edit
     */
    function loadDataPerawatanFasilitas(key, edit, new_row) {
        if (new_row === true) {
            var is_new = '1';
        } else {
            var is_new = '';
        }

        $.ajax({
            url: "<?php echo site_url('master/mst_prwt_fasilitas/loadPerawatanFasilitas') ?>",
            type: 'post',
            dataType: 'json',
            data: 'key=' + key + '&edit=' + edit + '&new_row=' + is_new,
            beforeSend: function() {
                $('#loading').modal('show');
            },
            success: function(response) {
                if (response['valid'] === true) {
                    $hotPerawatanFasilitasInstance.loadData(response['data']);
                } else {
                    $hotPerawatanFasilitasInstance.loadData([]);
                    bootbox.alert('Data tidak valid, silahkan mengulangi pencarian');
                }
            },
            complete: function() {
                $('#loading').modal('hide');
            }
        });
    }


    function saveDataPerawatanFasilitas() {
        var kataKunci = $('#kataKunci').val();
        $.ajax({
            url: '<?php echo site_url('master/mst_prwt_fasilitas/savePerawatanFasilitas'); ?>',
            data: {
                data_fasilitas: $hotPerawatanFasilitasInstance.getData(),
                key: kataKunci
            },
            type: 'POST',
            dataType: "json",
            beforeSend: function() {
                $('#loading').modal('show');
            },
            success: function(response) {
                if (response.status == 1) {
                    $('#inputSimpan, #inputBatal').prop('disabled', true);
                    $('#notifikasi').removeClass('alert-danger').removeClass('alert-info').addClass('alert-success');
                    $('p#notifTeks').text(response.msg);
                    loadDataPerawatanFasilitas(kataKunci, 0);
                } else {
                    $('#inputSimpan, #inputBatal').prop('disabled', true);
                    $('#notifikasi').removeClass('alert-info').addClass('alert-danger');
                    $('p#notifTeks').text(response.msg);
                    if (response.refresh == 1) {
                        loadDataPerawatanFasilitas(kataKunci, 0);
                    }
                }

            },
            complete: function() {
                $('#loading').modal('hide');
            }
        }).always(function() {
            $('p#notifJudul').text('Informasi');
            $('#notifikasi').fadeIn('500');
            $('#loading').modal('hide');
            window.setTimeout("$('#notifikasi').fadeOut('500')", 3000);
        });
    }

    /**
     * Inisialisasi Handsontable
     * @return 
     */
    function initHotPerawatanFasilitas() {
        $hotPerawatanFasilitas.handsontable({
            data: [],
            rowHeaders: true,
            readOnly: false,
            autoWrapRow: true,
            minRows: 0,
            scrollV: 'auto',
            stretchH: 'all',
            minSpareRows: 0,
            fillHandle: false,
            multiSelect: false,
            removeRowPlugin: true,
            currentRowClassName: 'currentRow',
            colWidths: [250, 300, 200, 180, 100, 100, 100, 100, 100, 100, 100, 100, 100, 100, 100, 100, 100, 100],
            enterMoves: function(evt) {
                if (evt.ctrlKey || evt.altKey) {
                    return {
                        row: 0,
                        col: 0
                    };
                } else {
                    return {
                        row: 0,
                        col: 1
                    };
                };
            },
            afterChange: function(chg, src) {
                afterChangeAction(chg, src);
            },
            afterSelection: function(r, c, r2, c2) {
                hotPerawatanFasilitas = $hotPerawatanFasilitas.handsontable('getSelected');
            },
            enterBeginsEditing: false,
            height: 380,
            width: function() {
                return $hotPerawatanFasilitas.width();
            },
            columnSorting: false,
            dataSchema: dataSchema,
            colHeaders: colHeaders,
            columns: columns,
            cells: function(row, col, prop) {
                this.renderer = renderHotPerawatanFasilitas;
            }
        });
        $hotPerawatanFasilitasInstance = $hotPerawatanFasilitas.handsontable('getInstance');
    }

    /**
     * [renderHotPerawatanFasilitas description]
     * @param  instance       [description]
     * @param  td             [description]
     * @param  row            [description]
     * @param  col            [description]
     * @param  prop           [description]
     * @param  value          [description]
     * @param  cellProperties [description]
     */
    function renderHotPerawatanFasilitas(instance, td, row, col, prop, value, cellProperties) {
        td.style.color = 'black';
        if (cellProperties.type === 'checkbox') {
            Handsontable.CheckboxCell.renderer.apply(this, arguments);
        } else if (cellProperties.type === 'numeric') {
            Handsontable.NumericCell.renderer.apply(this, arguments);
        } else if (cellProperties.type === 'autocomplete') {
            Handsontable.AutocompleteCell.renderer.apply(this, arguments);
            td.title = 'Ketik untuk menampilkan pilihan...';
        } else if (cellProperties.type === 'date') {
            Handsontable.DateCell.renderer.apply(this, arguments);
        } else {
            Handsontable.TextCell.renderer.apply(this, arguments);
        };
        if (cellProperties.readOnly === true) {
            td.style.backgroundColor = '#FAFAFA';
        };

        if (prop === 'MPLYD_NOMINAL_FASILITAS ') {
            td.style.backgroundColor = '#DDDDDD';
        }

        var cellsMode = $hotPerawatanFasilitas.handsontable('getDataAtRowProp', row, 'CELLS_MODE');
        var isNewRow = $hotPerawatanFasilitas.handsontable('getDataAtRowProp', row, 'NEW_ROW');

        if (isNewRow === 1 && prop !== 'MPLYD_NOMINAL_FASILITAS ') {
            cellProperties.readOnly = false;
            td.style.backgroundColor = '#FEFDC2';
        } else {
            cellProperties.readOnly = true;
        }

        if (prop !== 'RCB_NAMA' && prop !== 'MINS_NAMA' && prop !== 'RKLS_NAMA' && prop != 'RGP_NAMA' && prop != 'MPLYD_NOMINAL_FASILITAS ') {
            if (cellsMode == 'edit') {
                cellProperties.readOnly = false;
            }
        }

    }
</script>