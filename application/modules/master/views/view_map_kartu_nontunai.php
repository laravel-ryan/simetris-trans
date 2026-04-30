<?php

/**
 * View for Mapping Kartu Non Tunai
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 04-04-2016   Tri Adi         Initial
 */

?>

<script type="text/javascript">
    var link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href = "<?php echo base_url() ?>assets/css/global/trans_farmasi.css";
    $("head").append(link);
</script>
<style type="text/css">
    .container{
        width: 90% !important;
    }
    div[id^="container"][class^="span"]{
        /*background-color: cyan;*/
        margin-bottom: 10px;
        padding-bottom: 0;
    }
    #hotData{
        /*background-color: green;*/
        width: 100%;
        overflow: auto;
    }
    .handsontable td {
        white-space: nowrap;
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
        <span class="blinker">MAPPING KARTU NON TUNAI</span>
    </div>
    <div class="control-aksi span4" style="text-align: center;">
        <div class="input-prepend input-append">
            <span class="add-on" style="margin-top: 0; width: 60px;">Keywords</span>
            <input id="inputCariData" name="inputCariData" type="text" class="input-medium" value="">
            <button id="btnProses" type="button" class="btn btn-success" style="width: 60px; height: 21px; font-size: 11px;" <?php echo checkPriviledge('549', 'V'); ?>><i class="icon-search icon-white"></i>&nbsp;Cari</button>
        </div>
    </div>
    <div class="control-aksi btn-group span4" style="text-align: right;">
        <button class="btn btn-success" type="button" id="btnAksiSimpan" <?php echo checkPriviledge('549', 'A'); ?>><i class="icon-white icon-download-alt"></i>&nbsp;<u>S</u>impan</button>
    </div>
</div>
<div class="form-wrapper" style="width:95%">
    <div id="wrapperReadonly"></div>
    <!-- content goes here -->
    <div class="row-fluid">
        <div id="container">
            <div class="wrapper-judul">
                <h4 class="judul">Kartu Non Tunai</h4>
                <button id="btnHapusData" type="button" class="btn fl-right" disabled><i class="icon-minus"></i></button>
                <button id="btnTambahData" type="button" class="btn fl-right" disabled><i class="icon-plus"></i></button>
            </div>
            <div id="hotData" class="">
                <!-- handsontable goes here -->
            </div>
        </div>
    </div>
    <!-- end of content -->
</div>
<!-- Main section end -->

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
    
    var listBank = <?php getAllBank('echo', 'array'); ?>;
    var listBankObj = <?php getAllBank('echo', 'assoc'); ?>;
    var listTipe = <?php getTipeKartu('echo', 'array'); ?>;
    var listTipeObj = <?php getTipeKartu('echo', 'assoc'); ?>;
    
    var hotDataPos = [];
    var $hotData = $('#hotData');
    var $hotDataInstance;

    function hotRenderer(instance, td, row, col, prop, value, cellProperties) {
        if (cellProperties.type === 'checkbox') {
            Handsontable.CheckboxCell.renderer.apply(this, arguments);
        } else if (cellProperties.type === 'numeric') {
            Handsontable.NumericCell.renderer.apply(this, arguments);
        } else if (cellProperties.type === 'autocomplete') {
            Handsontable.AutocompleteCell.renderer.apply(this, arguments);
            td.title = 'Ketik untuk menampilkan pilihan...';
            return true;
        } else if (cellProperties.type === 'date') {
            Handsontable.DateCell.renderer.apply(this, arguments);
            return true;
        } else {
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

    function initHotData() {
        if ($hotDataInstance) {
            $hotDataInstance.destroy();
        }
        
        $('#btnHapusData').prop('disabled', true);

        $hotData.html('');
        $hotData.handsontable({
            data: [],
            scrollH: 'auto',
            scrollV: 'auto',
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
                ;
            },
            enterBeginsEditing: false,
            width: function() {
                return $hotData.width();
            },
            height: function() {
                return $(window).height() - 250;
            },
            dataSchema: {
                ID_MAP: null,
                NAMA_MAP: null,
                ID_BANK: null,
                NAMA_BANK: null,
                ID_TIPE: null,
                NAMA_TIPE: null,
                IS_PERSEN: null,
                NOM_BANK_SAMA: null,
                NOM_BANK_BEDA: null,
                PERSEN_BANK_SAMA: null,
                PERSEN_BANK_BEDA: null,
                IS_AKTIF: null,
                NO_KARTU_MAND: null,
                NO_REF_MAND: null,
                diubah: false
            },
            colHeaders: [
                'BANK PENERBIT EDC',
                'TIPE KARTU',
                'NAMA MAPPING',
                'NOMINAL BANK SAMA',
                'NOMINAL BANK BEDA',
                'PERSEN BANK SAMA',
                'PERSEN BANK BEDA',
                'PERSENTASE?',
                'AKTIF?',
                'NO KARTU WAJIB?',
                'NO REF WAJIB?'
            ],
            columns: [
                {
                    data: 'NAMA_BANK',
                    type: 'autocomplete',
                    editor: Handsontable.AutocompleteEditor,
                    source: listBank,
                    strict: true
                },
                {
                    data: 'NAMA_TIPE',
                    type: 'autocomplete',
                    editor: Handsontable.AutocompleteEditor,
                    source: listTipe,
                    strict: true
                },
                {data: 'NAMA_MAP', type: 'text'},
                {data: 'NOM_BANK_SAMA', type: 'numeric', format: '0,0.00'},
                {data: 'NOM_BANK_BEDA', type: 'numeric', format: '0,0.00'},
                {data: 'PERSEN_BANK_SAMA', type: 'numeric', format: '0,0.00'},
                {data: 'PERSEN_BANK_BEDA', type: 'numeric', format: '0,0.00'},
                {data: "IS_PERSEN", type: 'checkbox', align: 'center'},
                {data: "IS_AKTIF", type: 'checkbox', align: 'center'},
                {data: "NO_KARTU_MAND", type: 'checkbox', align: 'center'},
                {data: "NO_REF_MAND", type: 'checkbox', align: 'center'}
            ],
            colWidths: [150, 70, 150, 100, 100, 100, 100, 100, 50, 70, 70],
            cells: function(row, col, prop) {
                this.renderer = hotRenderer;
            },
            afterChange: function(chg, src) {
                
                if ((src === 'edit') && chg[0][2] !== chg[0][3]) {
                    $hotData.handsontable('setDataAtRowProp',chg[0][0],'diubah',true);
                }
                if (src === 'edit') {
                    if (chg) {
                        if(chg[0][1] === 'NAMA_BANK' && chg[0][2] !== chg[0][3]) {
                            var temp_shift = chg[0][3];
                            $.each(listBankObj, function(index, val) {
                                if(val === temp_shift) {
                                    $hotData.handsontable('setDataAtRowProp',chg[0][0],'ID_BANK',index);
                                    return false;
                                };
                            });
                        } else if(chg[0][1] === 'NAMA_TIPE' && chg[0][2] !== chg[0][3]) {
                            var temp_shift = chg[0][3];
                            $.each(listTipeObj, function(index, val) {
                                if(val === temp_shift) {
                                    $hotData.handsontable('setDataAtRowProp',chg[0][0],'ID_TIPE',index);
                                    return false;
                                };
                            });
                        }
                    }
                }
                
            },
            afterSelection: function(r, c, r2, c2) {
                hotDataPos = $hotData.handsontable('getSelected');
            }
        });

        $hotDataInstance = $hotData.handsontable('getInstance');
    }

    function cariData() {
        $('#loading-notif').text('Mengambil data...');
        $('#loading').modal('show');
        $.ajax({
            url: "<?php echo site_url('master/map_kartu_nontunai/loadData') ?>",
            type: 'POST',
            dataType: 'json',
            data: {
                key: $('#inputCariData').val()
            }
        })
        .done(function(respon) {
            $('#btnHapusData').prop('disabled', true);
            $('#btnTambahData').prop('disabled', false);
            if (respon) {
                $hotDataInstance.loadData(respon);
                $hotData.handsontable('render');
            }
        })
        .fail(function(jqXHR, textStatus) {
            $('p#notifTeks').text('Gagal mengambil data');
            $('p#notifJudul').text('Informasi');
            $('#notifikasi').fadeIn('500');
            window.setTimeout("$('#notifikasi').fadeOut('500')", 3000);
        })
        .always(function() {
            $('#loading').modal('hide');
        });
    }

    function simpanData() {
        $('#loading-notif').text('Menyimpan...');
        $('#loading').modal('show');
        $.ajax({
            url: "<?php echo site_url('master/map_kartu_nontunai/simpanData') ?>",
            type: 'POST',
            dataType: 'json',
            data: {
                dataDet: $hotDataInstance.getData()
            }
        })
        .done(function(respon) {
            if (respon.status) {
                cariData();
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
    
    $(document).ready(function() {
        initHotData();

        $('#btnAksiSimpan').on('click', function(evt) {
            simpanData();
        });

        $('#btnProses').on('click', function(event) {
            cariData();
        });

        $('#btnTambahData').on('click', function(event) {
            event.preventDefault();
            $hotDataInstance.alter('insert_row');
            $hotDataInstance.selectCell($hotData.handsontable('countRows') - 1, $hotData.handsontable('propToCol', 'NAMA_LENGKAP'));
        });

        $('#btnHapusData').on('click', function(event) {
            event.preventDefault();
            bootbox.dialog('Apakah anda yakin akan menghapus baris ini?',
                [
                 {"label" : "Ya", "class" : "btn-success",
                  "callback": function(res) {
                    if(res) {
                        $hotDataInstance.alter('remove_row', hotDataPos[0]);
                        $('#btnHapusData').prop('disabled',true);
                    }
                  }
                 },
                 {"label" : "Tidak", "class" : "btn-danger"}
                ],
                { headerClass:'btn-danger', headerTitle:'Konfirmasi Hapus'}
               );
        });

        $('#inputCariData').on('keydown', function(event) {
            if (event.keyCode === 13 && '<?php echo checkPriviledge('549', 'V'); ?>' === '') {
                event.preventDefault();
                $('#btnProses').trigger('click');
            }
        });

        $('#inputCariData').focus();
    });
    
</script>