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
<div class="row-fluid" style="width:95%">
    <div class="subheader span4" style="text-align: left;">
        <span class="blinker">MASTER SHIFT KASIR</span>
    </div>
    <div class="control-aksi span4" style="text-align: center;">
        <div class="input-prepend input-append">
            <span class="add-on" style="margin-top: 0; width: 60px;">User Kasir</span>
            <input id="searchKasir" name="search_kasir" type="text" class="input-medium" value="">
            <button id="btnProses" type="button" class="btn btn-success" style="width: 60px; height: 21px; font-size: 11px;"><i class="icon-search icon-white"></i>&nbsp;Cari</button>
        </div>
    </div>
    <div class="control-aksi btn-group span4" style="text-align: right;">
        <button class="btn btn-success" type="button" id="btnAksiSimpan"><i class="icon-white icon-download-alt"></i>&nbsp;<u>S</u>impan</button>
    </div>
</div>
<div class="form-wrapper" style="width:95%">
    <div id="wrapperReadonly"></div>
    <!-- content goes here -->
    <div class="row-fluid">
        <div id="container">
            <div class="wrapper-judul">
                <h4 class="judul">Shift Kasir </h4>
                <h4 id="teksKasir" class="judul"></h4>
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
    
    var listUserNameObj = <?php getAllUser('echo', 'username'); ?>;
    var listUserGroupObj = <?php getAllUser('echo', 'group'); ?>;
    var listKasirObj = <?php getAllKasir('echo', 'assoc', 'aktif'); ?>;
    var listKasir = <?php getAllKasir('echo', 'array', 'aktif'); ?>;
    var mapJenisKasirObj = <?php getAllKasir('echo', 'jenis'); ?>;
    var mapUserKasirObj = <?php getAllKasir('echo', 'user'); ?>;
    var listJenisKasir = <?php getJenisKasir('echo'); ?>;
    var listJenisShiftObj = <?php getShiftKasir('echo', 'assoc'); ?>;
    var listJenisShift = <?php getShiftKasir('echo'); ?>;
    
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
        ;
        // styling readonly
        if (cellProperties.readOnly == true) {
            td.className += ' readonly';
        }
        // styling center
        if (cellProperties.align === 'center') {
            td.style.textAlign = 'center';
        }
        ;
        // styling custom class
        if (cellProperties.class) {
            td.className += ' ' + cellProperties.class;
        }
        ;
        // styling bg color
        if (cellProperties.backgroundColor) {
            td.style.backgroundColor = cellProperties.backgroundColor;
        }
        ;

        $(td).parent('tr').removeClass('warnakuning');
        if (instance.getDataAtRowProp(row, 'diubah')) {
            $(td).parent('tr').addClass('warnakuning');
        }
    }
    ; // end of hotRenderer

    function hotAfterChange(chg, src) {
        if (src === 'edit') {
            if (chg) {

            }
            ;
        }
        ;
    }
    ; // end of hotAfterChange

    function hotBeforeKeydown(evt) {

    }
    ; // end of hotBeforeKeydown

    function initHotKasir() {
        if ($hotKasirInstance) {
            $hotKasirInstance.destroy();
        }
        ;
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
                ;
            },
            enterBeginsEditing: false,
            width: function() {
                return $hotKasir.width();
            },
            height: function() {
                return $(window).height() - 250;
            },
            colWidths: [100, 220, 160, 150, 255, 150, 150],
            dataSchema: {
                id_shift: null,
                id_kasir: null,
                id_user: null,
                nama_lengkap: null,
                nama_group: null,
                jns_kasir: null,
                kode_shift: null,
                nama_shift: null,
                tgl_awal: null,
                tgl_akhir: null,
                diubah: false
            },
            colHeaders: [
                'User ID',
                'Nama Lengkap',
                'Nama Group',
                'Jenis Kasir',
                'Shift',
                'Tanggal Awal',
                'Tanggal Akhir'
            ],
            columns: [
                {data: 'id_user', type: 'text', readOnly: true},
                {
                    data: 'nama_lengkap',
                    type: 'autocomplete',
                    editor: Handsontable.AutocompleteEditor,
                    source: listKasir,
                    readOnly: true,
                    strict: true
                },
                {data: 'nama_group', type: 'text', readOnly: true},
                {
                    data: 'jns_kasir',
                    type: 'autocomplete',
                    editor: Handsontable.AutocompleteEditor,
                    source: listJenisKasir,
                    readOnly: true,
                    strict: true
                },
                {
                    data: 'nama_shift',
                    type: 'autocomplete',
                    editor: Handsontable.AutocompleteEditor,
                    source: listJenisShift,
                    strict: true
                },
                {data: 'tgl_awal', type: 'date', dateFormat: 'dd/mm/yy'},
                {data: 'tgl_akhir', type: 'date', dateFormat: 'dd/mm/yy'}
            ],
            cells: function(row, col, prop) {
                this.renderer = hotRenderer;
                if (prop === 'nama_lengkap') {
                    var cellProperties = {};
                    if ($hotKasir.handsontable('getDataAtRowProp', row, prop)  && $hotKasir.handsontable('getDataAtRowProp', row, 'id_shift')) {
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
                        if(chg[0][1] === 'nama_lengkap' && chg[0][2] !== chg[0][3]) {
                            var temp_user = chg[0][3];
                            var temp_id_user = '';
                            var temp_id_kasir = '';
                            $.each(listKasirObj, function(index, val) {
                                if(val === temp_user) {
                                    $hotKasir.handsontable('setDataAtRowProp',chg[0][0],'id_kasir',index);
                                    temp_id_kasir = index;
                                    return false;
                                };
                            });
                            $.each(mapUserKasirObj, function(index, val) {
                                if(index === temp_id_kasir) {
                                    $hotKasir.handsontable('setDataAtRowProp',chg[0][0],'id_user',val);
                                    temp_id_user = val;
                                    return false;
                                };
                            });
                            $.each(listUserGroupObj, function(index, val) {
                                if(index === temp_id_user) {
                                    $hotKasir.handsontable('setDataAtRowProp',chg[0][0],'nama_group',val);
                                    return false;
                                };
                            });
                            $.each(mapJenisKasirObj, function(index, val) {
                                if(index === temp_id_kasir) {
                                    $hotKasir.handsontable('setDataAtRowProp',chg[0][0],'jns_kasir',val);
                                    return false;
                                };
                            });
                        } 
                        else if(chg[0][1] === 'nama_shift' && chg[0][2] !== chg[0][3]) {
                            var temp_shift = chg[0][3];
                            $.each(listJenisShiftObj, function(index, val) {
                                if(val === temp_shift) {
                                    $hotKasir.handsontable('setDataAtRowProp',chg[0][0],'kode_shift',index);
                                    return false;
                                };
                            });
                        }
                    }
                }
                
            },
            afterSelection: function(r, c, r2, c2) {
                hotKasirPos = $hotKasir.handsontable('getSelected');
                if ($hotKasir.handsontable('getDataAtRowProp', r, 'id_shift')) {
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
                                };
                              }
                             },
                             {"label" : "Tidak", "class" : "btn-danger"}
                            ],
                            {headerClass:'btn-danger', headerTitle:'Konfirmasi Hapus'}
                           );
                    }
                    ;
                }
                ;
            }
        });

        $hotKasirInstance = $hotKasir.handsontable('getInstance');
    }
    ;

    function cariDataKasir() {
        $('#loading-notif').text('Mengambil data kasir...');
        $('#loading').modal('show');
        $.ajax({
            url: "<?php echo site_url('master/map_shift_kasir/load_kasir') ?>",
            type: 'POST',
            dataType: 'json',
            data: {
                key: $('#searchKasir').val()
            }
        })
        .done(function(respon) {
            $('#btnTambahUser').prop('disabled', false);
            if (respon) {
                $hotKasirInstance.loadData(respon);
            }
            ;
        })
        .fail(function(jqXHR, textStatus) {
            $('p#notifTeks').text('Gagal mengambil data Kasir');
            $('p#notifJudul').text('Informasi');
            $('#notifikasi').fadeIn('500');
            window.setTimeout("$('#notifikasi').fadeOut('500')", 3000);
        })
        .always(function() {
            $('#loading').modal('hide');
        });
    }
    ;

    function simpanKasir() {
        $('#loading-notif').text('Menyimpan...');
        $('#loading').modal('show');
        $.ajax({
            url: "<?php echo site_url('master/map_shift_kasir/simpan') ?>",
            type: 'POST',
            dataType: 'json',
            data: {
                kasir: $hotKasirInstance.getData()
            }
        })
        .done(function(respon) {
            if (respon.status) {
                cariDataKasir();
            }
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
    ;

    // reinisialisasi jquery class
    function docReady() {

    };

    $(document).ready(function() {
        docReady();
        initHotKasir();

        $('#btnAksiSimpan').on('click', function(evt) {
            simpanKasir();
        });

        $('#btnProses').on('click', function(event) {
            cariDataKasir();
        });

        $('#btnTambahUser').on('click', function(event) {
            event.preventDefault();
            $hotKasirInstance.alter('insert_row');
            $hotKasirInstance.selectCell($hotKasir.handsontable('countRows') - 1, $hotKasir.handsontable('propToCol', 'nama_lengkap'));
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
                { headerClass:'btn-danger', headerTitle:'Konfirmasi Hapus'}
               );
        });

        $('#searchKasir').on('keydown', function(event) {
            if (event.keyCode == 13) {
                event.preventDefault();
                $('#btnProses').trigger('click');
            }
            ;
        });

        $('#searchKasir').focus();
    });
    

</script>