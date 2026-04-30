<script type="text/javascript">
    var link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href = "<?php echo base_url() ?>assets/css/global/trans_farmasi.css";
    $("head").append(link);
</script>
<style type="text/css">
    div[id^="container"][class^="span"]{
        /*background-color: cyan;*/
        margin-bottom: 10px;
        padding-bottom: 0;
    }
    #hotUser,
    #hotKasir{
        /*background-color: green;*/
        width: 100%;
        overflow: auto;
    }
    div.wrapper-judul{
        background-color: #333;
        color: #FFF;
        margin: 0px;
        text-align: justify;
        /*padding: 10px;*/
    }
    h4.judul{
        display: inline-block;
        margin: 10px;
        /*text-align: center;*/
        padding: 0px;
    }
    div.wrapper-judul > button{
        margin: 5px;
    }
    .fl-right{
        float: right;
    }
    .warnakuning > td{
        background-color: yellow;
    }
</style>

<!-- Main section -->
<div id="notifikasi" class="alert alert-info hide">
    <button type="button" class="close">&times;</button>
    <h4><p id="notifJudul"></p></h4>
    <p id="notifTeks"></p>
</div>
<div class="row-fluid">
    <div class="subheader span4" style="text-align: left;">
        <span class="blinker">MASTER USER KASIR</span>
    </div>
    <div class="control-aksi span4" style="text-align: center;">
        <div class="input-prepend input-append">
            <span class="add-on" style="margin-top: 0; width: 60px;" title="Kosongkan untuk melihat user supervisor">User Kasir</span>
            <input id="searchKasir" name="search_kasir" type="text" class="input-medium" value="" title="Kosongkan untuk melihat user supervisor">
            <button id="btnProses" type="button" class="btn btn-success" style="width: 60px; height: 21px; font-size: 11px;"><i class="icon-search icon-white"></i>&nbsp;Cari</button>
        </div>
    </div>
    <div class="control-aksi btn-group span4" style="text-align: right;">
        <button class="btn btn-success" type="button" id="btnAksiSimpan"><i class="icon-white icon-download-alt"></i>&nbsp;<u>S</u>impan</button>
    </div>
</div>
<div class="form-wrapper">
    <div id="wrapperReadonly"></div>
    <!-- content goes here -->
    <div class="row-fluid">
        <div id="containerUser" class="span6">
            <div class="wrapper-judul">
                <h4 class="judul">User Kasir</h4>
            </div>
            <form id="formUser" class="form-horizontal">
                <div id="hotUser" class="">
                    <!-- handsontable goes here -->
                </div>
            </form>
        </div>
        <div id="container" class="span6">
            <div class="wrapper-judul">
                <h4 id="teksSpv" class="judul">User Kasir dibawah</h4>
                <div id="loadingKasir" class="small-spinner spinner-white" style="display: none;"></div>
                <button id="btnHapusUser" type="button" class="btn fl-right" disabled><i class="icon-minus"></i></button>
                <button id="btnTambahUser" type="button" class="btn fl-right" disabled><i class="icon-plus"></i></button>
            </div>
            <form id="formKasir" class="form-horizontal">
                <div id="hotKasir" class="">
                    <!-- handsontable goes here -->
                </div>
            </form>
        </div>
    </div>
    <!-- end of content -->
</div>
<!-- -->
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/trans_farmasi.js"></script>
<!-- -->
<!-- hidden modals go here -->
<div class="modalContainer">
    <div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
        <div class="spinner"></div>
        <div class="div-notif">
            <span id="loading-notif" class="label label-important">Menyimpan</span>
        </div>
    </div>
</div>

<script type="text/javascript">
    var listUserObj = <?php getAllUser('echo', 'assoc'); ?>;
    var listUserNameObj = <?php getAllUser('echo', 'username'); ?>;
    var listUser = <?php getAllUser('echo', 'namalengkap'); ?>;
    var listKasirObj = <?php getAllKasir('echo', 'assoc'); ?>;
    var listKasir = <?php getAllKasir('echo'); ?>;
    var listJenisKasirObj = <?php getJenisKasir('echo', 'assoc'); ?>;
    var listJenisKasir = <?php getJenisKasir('echo'); ?>;
    
    var hotUserPos = [];
    var $hotUser = $('#hotUser');
    var $hotUserInstance;

    var hotKasirPos = [];
    var $hotKasir = $('#hotKasir');
    var $hotKasirInstance;

    function hotRenderer(instance, td, row, col, prop, value, cellProperties) {
        if (cellProperties.type === 'checkbox') {
            Handsontable.CheckboxCell.renderer.apply(this, arguments);
        }
        else if (cellProperties.type === 'numeric') {
            Handsontable.NumericCell.renderer.apply(this, arguments);
        }
        else if (cellProperties.type === 'autocomplete') {
            Handsontable.AutocompleteCell.renderer.apply(this, arguments);
            td.title = 'Ketik untuk menampilkan pilihan...';
            return true;
        }
        else if (cellProperties.type === 'date') {
            Handsontable.DateCell.renderer.apply(this, arguments);
            return true;
        }
        else {
            Handsontable.TextCell.renderer.apply(this, arguments);
        }
        
        // styling readonly
        if (cellProperties.readOnly === true) {
            td.className += ' readonly';
        }
        // styling center
        if (cellProperties.align === 'center') {
            td.style.textAlign = 'center';
        }
        
        // styling custom class
        if (cellProperties.class) {
            td.className += ' ' + cellProperties.class;
        }
        
        // styling bg color
        if (cellProperties.backgroundColor) {
            td.style.backgroundColor = cellProperties.backgroundColor;
        }
        

        $(td).parent('tr').removeClass('warnakuning');
        if (instance.getDataAtRowProp(row, 'diubah')) {
            $(td).parent('tr').addClass('warnakuning');
        }
    }
    // end of hotRenderer

    function hotAfterChange(chg, src) {
        if (src === 'edit') {
            if (chg) { }
        }
    }
    // end of hotAfterChange

    function hotBeforeKeydown(evt) {

    }
    // end of hotBeforeKeydown

    function initHotUser() {
        if ($hotUserInstance) {
            $hotUserInstance.destroy();
        }

        $hotUser.html('');
        $hotUser.handsontable({
            autoWrapRow: true,
            data: [],
            minRows: 0,
            scrollH: true,
            scrollV: true,
            stretchH: 'all',
            fillHandle: false,
            multiSelect: false,
            removeRowPlugin: true,
            rowHeaders: false,
            currentRowClassName: 'hot-current-row',
            enterMoves: function(evt) {
                if (evt.ctrlKey || evt.altKey) {
                    return {row: 0, col: 0};
                } else {
                    return {row: 0, col: 1};
                }
            },
            enterBeginsEditing: false,
            width: function() {
                return $hotUser.width();
            },
            height: function() {
                return $(window).height() - 250;
            },
            colWidths: [55, 185, 185, 120],
            dataSchema: {
                id_kasir: null,
                id_user: null,
                nama_lengkap: null,
                nama_spv: null,
                nama_group: null
            },
            colHeaders: [
                'User ID',
                'Nama Lengkap',
                'Nama Supervisor',
                'Group'
            ],
            columns: [
                {data: 'id_user', type: 'text', readOnly: true},
                {data: 'nama_lengkap', type: 'text', readOnly: true},
                {data: 'nama_spv', type: 'text', readOnly: true},
                {data: 'nama_group', type: 'text', readOnly: true}
            ],
            cells: function(row, col, prop) {
                this.renderer = hotRenderer;
            },
            afterChange: function(chg, src) {
                hotAfterChange(chg, src);
            },
            afterSelection: function(r, c, r2, c2) {
                if (hotUserPos[0] !== r) {
                    initHotKasir();
                    $('#teksSpv').html('User Kasir dibawah : ' + $hotUser.handsontable('getDataAtRowProp', r, 'nama_lengkap'));
                    loadDataKasir($hotUser.handsontable('getDataAtRowProp', r, 'id_user'));
                }
                ;
                hotUserPos = $hotUser.handsontable('getSelected');
            },
            beforeKeyDown: function(evt) {
                hotBeforeKeydown(evt);
                // pilih baris
                if (!evt.ctrlKey && evt.keyCode === 13 && $.trim($hotUser.handsontable('getDataAtRowProp', hotUserPos[0], 'id_user')) !== '') {
                    $hotUser.handsontable('deselectCell');
                    var row;
                    if ($hotKasirInstance.countRows() <= 0) {
                        $hotKasirInstance.alter('insert_row');
                        row = 0;
                    }
                    else {
                        row = $hotKasirInstance.countRows() - 1;
                    }
                    ;
                    $hotKasirInstance.selectCell(row, 0);
                    $('#btnHapusUser').prop('disabled', false);
                }
            }
        });

        $hotUserInstance = $hotUser.handsontable('getInstance');
    }

    function initHotKasir() {
        if ($hotKasirInstance) {
            $hotKasirInstance.destroy();
        }
        
        $('#btnHapusUser').prop('disabled', true);

        $hotKasir.html('');
        $hotKasir.handsontable({
            data: [],
            scrollH: 'auto',
            scrollV: 'auto',
            // stretchH: 'all',
            fillHandle: false,
            multiSelect: false,
            removeRowPlugin: true,
            rowHeaders: false,
            currentRowClassName: 'hot-current-row',
            enterMoves: function(evt) {
                if (evt.ctrlKey || evt.altKey) {
                    return {row: 0, col: 0};
                } else {
                    return {row: 0, col: 1};
                }
            },
            enterBeginsEditing: false,
            width: function() {
                return $hotKasir.width();
            },
            height: function() {
                return $(window).height() - 300;
            },
            colWidths: [55, 200, 100, 200, 50],
            dataSchema: {
                id_kasir: null,
                id_user: null,
                nama_kasir: null,
                id_jns_kasir: null,
                jns_kasir: null,
                id_spv: null,
                nama_spv: null,
                is_aktif: true,
                diubah: false
            },
            colHeaders: [
                'User ID',
                'Nama Lengkap',
                'Jenis Kasir',
                'Nama Supervisor',
                'Aktif'
            ],
            columns: [
                {data: 'id_user', type: 'text', readOnly: true},
                {
                    data: 'nama_kasir',
                    type: 'autocomplete',
                    editor: Handsontable.AutocompleteEditor,
                    source: listUser,
                    readOnly: true,
                    strict: true
                },
                {
                    data: 'jns_kasir',
                    type: 'autocomplete',
                    editor: Handsontable.AutocompleteEditor,
                    source: listJenisKasir,
                    readOnly: true,
                    strict: true
                },
                {
                    data: 'nama_spv',
                    type: 'autocomplete',
                    editor: Handsontable.AutocompleteEditor,
                    source: listKasir,
                    strict: true
                },
                {data: 'is_aktif', type: 'checkbox', align: 'center'}
            ],
            cells: function(row, col, prop) {
                this.renderer = hotRenderer;
                if (prop === 'nama_kasir' || prop === 'jns_kasir') {
                    var cellProperties = {};
                    if ($hotKasir.handsontable('getDataAtRowProp', row, prop)  && $hotKasir.handsontable('getDataAtRowProp', row, 'id_kasir')) {
                        cellProperties.readOnly = true;
                    }
                    else {
                        cellProperties.readOnly = false;
                    }
                    ;
                    return cellProperties;
                }
            },
            afterChange: function(chg, src) {
                hotAfterChange(chg, src);
                if ((src === 'edit') && chg[0][2] !== chg[0][3]) {
                    $hotKasir.handsontable('setDataAtRowProp',chg[0][0],'diubah',true);
                };
                if (src === 'edit') {
                    if (chg) {
                        if(chg[0][1] === 'nama_kasir' && chg[0][2] !== chg[0][3]) {
                            var temp_user = chg[0][3];
                            var temp_id = '';
                            $.each(listUserObj, function(index, val) {
                                if(val === temp_user) {
                                    $hotKasir.handsontable('setDataAtRowProp',chg[0][0],'id_user',index);
                                    temp_id = index;
                                    return false;
                                };
                            });
                            $.each(listUserNameObj, function(index, val) {
                                if(index === temp_id) {
                                    $hotKasir.handsontable('setDataAtRowProp',chg[0][0],'nama_user',val);
                                    return false;
                                };
                            });
                        }
                        else if(chg[0][1] === 'jns_kasir' && chg[0][2] !== chg[0][3]) {
                            var temp_text = chg[0][3];
                            $.each(listJenisKasirObj, function(index, val) {
                                if(val === temp_text) {
                                    $hotKasir.handsontable('setDataAtRowProp',chg[0][0],'id_jns_kasir',index);
                                    temp_id = index;
                                    return false;
                                };
                            });
                        }
                        else if(chg[0][1] === 'nama_spv' && chg[0][2] !== chg[0][3]) {
                            var temp_text = chg[0][3];
                            $.each(listKasirObj, function(index, val) {
                                if(val === temp_text) {
                                    $hotKasir.handsontable('setDataAtRowProp',chg[0][0],'id_spv',index);
                                    temp_id = index;
                                    return false;
                                };
                            });
                        }
                    }
                }
                
            },
            afterSelection: function(r, c, r2, c2) {
                hotKasirPos = $hotKasir.handsontable('getSelected');
                if ($hotKasir.handsontable('getDataAtRowProp', r, 'id_kasir')) {
                    $('#btnHapusUser').prop('disabled', true);
                }
                else {
                    $('#btnHapusUser').prop('disabled', false);
                }
                ;
            },
            beforeKeyDown: function(evt) {
                hotBeforeKeydown(evt);
                if (evt.ctrlKey && evt.keyCode === 13) {
                    $hotKasir.handsontable('alter', 'insert_row');
                    $hotKasir.handsontable('selectCell', $hotKasir.handsontable('countRows') - 1, $hotKasir.handsontable('propToCol', 'nama_kasir'));
                }
                ;
                // del hapus baris
                if (evt.ctrlKey && evt.keyCode === 46) {
                    if ($hotKasirInstance.countRows() > 1) {
                        bootbox.dialog('Apakah anda yakin akan menghapus baris ini?',
                            [
                             {"label" : "Ya", "class" : "btn-success",
                              "callback": function(res) {
                                if(res) {
                                    $hotKasirInstance.alter('remove_row', hotKasirPos[0]);
                                    $('#btnHapusUser').prop('disabled',true);
                                };
                              }
                             },
                             {"label" : "Tidak", "class" : "btn-danger"}
                            ],
                            {headerClass:'btn-danger', headerTitle:'Konfirmasi Hapus'}
                           );
                    }
                }
            }
        });

        $hotKasirInstance = $hotKasir.handsontable('getInstance');
    }

    function loadDataKasir(id_user) {
        $('#loadingKasir').fadeIn('fast');
        $.ajax({
            url: "<?php echo site_url('master/mst_kasir/load_kasir') ?>",
            type: 'POST',
            dataType: 'json',
            data: {
                id_user: id_user
            }
        })
        .done(function(respon) {
            $('#btnTambahUser').prop('disabled', false);
            if (respon) {
                $hotKasirInstance.loadData(respon);
            }
        })
        .fail(function(jqXHR, textStatus) {
            $('p#notifTeks').text('Gagal mengambil data Kasir');
            $('p#notifJudul').text('Informasi');
            $('#notifikasi').fadeIn('500');
            window.setTimeout("$('#notifikasi').fadeOut('500')", 3000);
        })
        .always(function() {
            $('#loadingKasir').fadeOut('fast');
        });
    }

    function cariDataKasir() {
        $('#loading-notif').text('Mengambil data kasir...');
        $('#loading').modal('show');
        $.ajax({
            url: "<?php echo site_url('master/mst_kasir/load_user') ?>",
            type: 'POST',
            dataType: 'json',
            data: {
                key: $('#searchKasir').val()
            }
        })
        .done(function(respon) {
            $('#btnTambahUser').prop('disabled', false);
            if (respon === 0) {
                $('#loading').modal('hide');
                initHotKasir();
                $('#teksSpv').html('User Supervisor');
                loadDataKasir('');
            } else {
                initHotUser();
                $hotUserInstance.loadData(respon);
                $hotUserInstance.selectCell(0, 0);
                initHotKasir();
                if ($hotUser.handsontable('countRows') > 0) {
                    $('#teksSpv').html('User Kasir dibawah : ' + $hotUser.handsontable('getDataAtRowProp', 0, 'nama_lengkap'));
                } else {
                    $('#teksSpv').html('User Supervisor');
                }
                loadDataKasir($hotUserInstance.getDataAtRowProp(0, 'id_user'));
            }
        })
        .fail(function(jqXHR, textStatus) {
            $('p#notifTeks').text('Gagal mengambil data user');
            $('p#notifJudul').text('Informasi');
            $('#notifikasi').fadeIn('500');
            window.setTimeout("$('#notifikasi').fadeOut('500')", 3000);
        })
        .always(function() {
            $('#loading').modal('hide');
        });
    }

    function simpanKasir() {
        $('#loading-notif').text('Menyimpan data kasir...');
        $('#loading').modal('show');
        $.ajax({
            url: "<?php echo site_url('master/mst_kasir/simpan') ?>",
            type: 'POST',
            dataType: 'json',
            data: {
                spv: $hotUserInstance.getDataAtRow(hotUserPos[0]),
                kasir: $hotKasirInstance.getData()
            }
        })
        .done(function(respon) {
            if (respon.status) {
                $hotUserInstance.selectCell(hotUserPos[0], hotUserPos[1]);
                $('#teksSpv').html('User Kasir dibawah : ' + $hotUser.handsontable('getDataAtRowProp', 0, 'nama_lengkap'));
                loadDataCombo();
            }
            $('#loading').modal('hide');
            $('p#notifTeks').html(respon.msg);
        })
        .fail(function(jqXHR, textStatus) {
            $('p#notifTeks').text('Gagal mengupdate data!');
        })
        .always(function() {
            $('p#notifJudul').text('Informasi');
            $('#notifikasi').fadeIn('500');
            $('#loading').modal('hide');
            window.setTimeout("$('#notifikasi').fadeOut('500')", 3000);
        });
    }

    function loadDataCombo() {
        $.ajax({
            url: "<?php echo site_url('master/mst_kasir/load_combo') ?>",
            type: 'POST',
            dataType: 'json',
            data: {},
            success: function(html) { 
                listKasirObj = html['listKasirObj'];
                listKasir = html['listKasir'];
                cariDataKasir();
            }
        });
    }

    $(document).ready(function() {
        initHotUser();
        initHotKasir();

        $('#btnAksiSimpan').on('click', function(evt) {
            simpanKasir();
        });

        $('#btnProses').on('click', function(event) {
            initHotUser();
            initHotKasir();
            cariDataKasir();
        });

        $('#btnTambahUser').on('click', function(event) {
            event.preventDefault();
            $hotKasirInstance.alter('insert_row');
            $hotKasirInstance.selectCell($hotKasir.handsontable('countRows') - 1, $hotKasir.handsontable('propToCol', 'nama_kasir'));
            if ($hotUser.handsontable('countRows') > 0) {
                var idSpv = $hotUser.handsontable('getDataAtRowProp', hotUserPos[0], 'id_kasir');
                var namaSpv = $hotUser.handsontable('getDataAtRowProp', hotUserPos[0], 'nama_lengkap');
                $hotKasir.handsontable('setDataAtRowProp',$hotKasir.handsontable('countRows') - 1,'id_spv',idSpv);
                $hotKasir.handsontable('setDataAtRowProp',$hotKasir.handsontable('countRows') - 1,'nama_spv',namaSpv);
            }
            $hotKasir.handsontable('setDataAtRowProp',$hotKasir.handsontable('countRows') - 1,'id_jns_kasir','1'); //default kasir RS
            $hotKasir.handsontable('setDataAtRowProp',$hotKasir.handsontable('countRows') - 1,'jns_kasir',listJenisKasirObj[1]);
        });

        $('#btnHapusUser').on('click', function(event) {
            event.preventDefault();
            bootbox.dialog('Apakah anda yakin akan menghapus baris ini?',
                [
                 {"label" : "Ya", "class" : "btn-success",
                  "callback": function(res) {
                    if(res) {
                     $hotKasirInstance.alter('remove_row', hotKasirPos[0]);
                     $('#btnHapusUser').prop('disabled',true);
                    };
                  }
                 },
                 {"label" : "Tidak", "class" : "btn-danger"}
                ],
                {headerClass:'btn-danger', headerTitle:'Konfirmasi Hapus'}
               );
        });

        $('#searchKasir').on('keydown', function(event) {
            if (event.keyCode === 13) {
                event.preventDefault();
                $('#btnProses').trigger('click');
            }
        });

        $('#searchKasir').focus();
    });

</script>