<style>
        .tanggal_cari{
                width:60px;
        }
        .modal-extra-width{
                left: 28%;
                width: 80%;
        }

        .sectionPad {
                padding-bottom: 10px;
        }

        table.fixedCol td:first-child {
                width: 140px;
                text-align: right;
                padding-right: 10px;
        }
        .uppercase {
                text-transform: uppercase;
        }
        body {
                padding-bottom: 10px;
        }
        .handsontable .currentRow {
                background-color: rgba(82, 168, 236, 0.8);
        }
        .init-top {
                margin-top: -239px !important;
        }
        div.wrapper-judul{
                background-color: #333;
                color:#FFFFFF;
                margin: 0px;
                text-align: justify;
                /*width: 1250px;*/
                width: 100%;
        }
        h4.judul{
                display: inline-block;
                margin: 10px;
                padding: 0px;
                color: #FFFFFF;
        }
</style>

<div class="row-fluid" style="margin-bottom: 10px;">
    <div class="well">
        <form id="formCariKompetensi" method="POST">
            <div class="span6">
                <table width="100%">
                    <tr>
                        <td style="width:30%;">Tipe Pegawai</td>
                        <td style="width:70%;">
                            <select name="cariTipePegawaiKompetensi" id="cariTipePegawaiKompetensi" class="form-control">
                                <option value="">...</option>
                                <?php 
                                        if(isset($lv_type)){
                                                foreach($lv_type as $key){
                                                        echo '<option value="'.$key['KODE'].'">'.$key['NAMA'].'</option>';
                                                }
                                        }
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:30%;">Sub Tipe Pegawai</td>
                        <td style="width:70%;">
                           <select name="cariSubTipePegawaiKompetensi" id="cariSubTipePegawaiKompetensi" class="form-control">
                                <option value="">...</option>
                                <?php 
                                        if(isset($lv_sub_type)){
                                                foreach($lv_sub_type as $key){
                                                        echo '<option value="'.$key['KODE'].'">'.$key['NAMA'].'</option>';
                                                }
                                        }
                                ?>
                        </select>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="span6">
                <table width="100%">
                    <tr>
                        <td style="width:30%;">Jenis Ketenagakerjaan</td>
                        <td style="width:70%;">
                            <select name="cariKetenagakerjaanKompetensi" id="cariKetenagakerjaanKompetensi" class="form-control">
                                <?php 
                                    if(isset($ketenagakerjaan)){
                                        echo '<option value="">..</option>';
                                        foreach($ketenagakerjaan as $key => $v){
                                            echo '<option value="'.$v["id"].'">'.$v["nama"].'</option>';
                                        }
                                    }
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:30%;">Nama Kompetensi</td>
                        <td style="width:70%;"><input type="text" name="cariNamaKompetensi" id="cariNamaKompetensi" class="form-control" /></td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <div class="btn-group">
                                    <button type="button" class="btn btn-info btn-sm" id="btnCariKompetensi"><i class="fa fa-search"></i> SEARCH</button>
                                    <button type="button" class="btn btn-success btn-sm" id="btnResetCariKompetensi"><i class="fa fa-refresh"></i> RESET</button>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
        </form>
        <div style="clear:both;"></div>
    </div>
</div>
<div id="jenisKompetensi" class="row-fluid">
        <div class="row-fluid wrapper-judul">
                <div class="span3">
                        <h4 class="judul"></h4>
                </div>
                <div class="span9">
                        <div class="btn-group right" style="margin-top: 6px; margin-bottom: 6px;">
                                <button type="button" id="btnTambahKat" class="btn-sm btn btn-primary" disabled><i class="fa fa-lg fa-plus"></i> Tambah</button>
                                <button type="button" id="btnUbahKat" class="btn-sm btn btn-warning"><i class="fa fa-lg fa-edit"></i> Ubah</button>
                                <button type="button" id="btnBatalKat" class="btn-sm btn btn-danger" disabled><i class="fa fa-lg fa-undo"></i> Batal</button>
                                <button type="button" id="btnSimpanKat" class="btn-sm btn btn-success" disabled><i class="fa fa-lg fa-save"></i> Simpan</button>
                        </div>
                </div>
        </div>        
        <div id="hotContent"></div>
</div>

<div id="modalSetDefaultIsianJenisKompetensi" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="modalLabelSetDefault" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-header btn-success">
        <h4 id="modalLabelSetDefault">Set Default Entri</h4>
    </div>
    <div class="modal-body">
        <form class="well form-horizontal" method="post" id="formSetDefaultEntriIsianJenisKompetensi">
            <table>
                <tr>
                    <td>Tipe Pegawai</td>
                    <td>
                        <select name="inputSetDefaultTipePegawai" id="inputSetDefaultTipePegawai">
                        <?php foreach($lv_type as $tipe): ?>
                            <option value="<?php echo $tipe['KODE']; ?>"><?php echo $tipe['NAMA']; ?></option>
                        <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Sub Tipe Pegawai</td>
                    <td>
                        <select name="inputSetDefaultSubTipePegawai" id="inputSetDefaultSubTipePegawai">
                            <?php foreach($lv_sub_type as $sub_tipe): ?>
                                <option value="<?php echo $sub_tipe['KODE']; ?>"><?php echo $sub_tipe['NAMA']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Jenis Ketenagakerjaan</td>
                    <td>
                        <select id="inputSetDefaultJenisKetenagaKerjaan" name="inputSetDefaultJenisKetenagaKerjaan" style="width:100%;">
                            <?php foreach($ketenagakerjaan as $tngkerja): ?>
                                <option value="<?php echo $tngkerja['id']; ?>"><?php echo $tngkerja['nama']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
            </table>
        </form>
    </div>
    <div class="modal-footer">
        <a type="button" id="buttonSimpanSetDefaultIsianJenisKompetensi" class="btn btn-success">Simpan</a>
        <a type="button" id="closeSetDefaultBox" class="btn" data-dismiss="modal" aria-hidden="true">Tutup</a>
    </div>
</div>

<script type="text/javascript">

        if (typeof window.showLoadingNotification !== 'function') {
                function showLoadingNotification(msg) {
                        if (msg == '' || msg == undefined) {
                                msg = 'Loading...';
                        }

                        $('#loading-notif').text(msg);
                        $('#loading').modal('show');
                }
        }

        if (typeof window.hideLoadingNotification !== 'function') {
                function hideLoadingNotification() {
                        $('#loading').modal('hide');
                }
        }

        $(document).ready(function () {


                /*
                    n_n
                    02/09/2024
                    Add logic untuk handling set default tipe pegawau, sub tipe pegawai dan jenis ketenaga kerjaan
                */
                var defaultTipePegawai = '';
                var defaultSubTipePegawai = '';
                var defaultJenisKetenagaKerjaan = '';

                <?php if($showPopupDefaultEntri): ?>

                    var lv_type = <?php echo json_encode($lv_type); ?>;
                    var lv_sub_type = <?php echo json_encode($lv_sub_type); ?>;
                    var lv_sub_type_medis = <?php echo json_encode($lv_sub_type_medis); ?>;
                    var lv_sub_type_non_medis = <?php echo json_encode($lv_sub_type_non_medis); ?>;

                    $('#inputSetDefaultTipePegawai').on("change", function(){
                        let tipePegawaiVal = $(this).val();
                        if( tipePegawaiVal == 'A' ){
                            var listOptions = lv_sub_type;
                        }else if( tipePegawaiVal == '1' ){
                            var listOptions = lv_sub_type_medis;
                        }else if( tipePegawaiVal == '2' ){
                            var listOptions = lv_sub_type_non_medis;
                        }

                        var options = '';
                        $.each(listOptions, function(key,val){
                            options += '<option value="' +val['KODE']+ '">'+val['NAMA']+'</option>';
                        })

                        $('#inputSetDefaultSubTipePegawai').html(options);
                    });

                    $('#buttonSimpanSetDefaultIsianJenisKompetensi').on("click",function(){
                        $.ajax({
                            url: "<?php echo site_url('master/input_kompetensi/save_default_entri'); ?>",
                            type: "post",
                            dataType: "json",
                            data:{
                                tab:'inputJenisKompetensi',
                                tipePegawai: $('#inputSetDefaultTipePegawai').val(),
                                subTipePegawai: $('#inputSetDefaultSubTipePegawai').val(),
                                jenisKetenagaKerjaan: $('#inputSetDefaultJenisKetenagaKerjaan').val(),
                            },
                            beforeSend:function(){
                                showLoadingNotification('Menyimpan data..');
                            }
                        }).done(function(response){
                            if(response.status == 1){
                                $('#jenis').click();
                                $('#modalSetDefaultIsianJenisKompetensi').modal('hide');
                            }
                        }).fail(function(){
                            bootbox.alert("Error save session entry");
                        }).always(function(){
                            hideLoadingNotification();
                        })
                    });

                    $('#inputSetDefaultJenisKetenagaKerjaan').select2();
                    $('#modalSetDefaultIsianJenisKompetensi').modal('show');
                <?php endif; ?>

                /* n_n */

                /***************************************************************************
                 * GLOBAL VAR
                 ***************************************************************************/
                var $hotContent = $('#hotContent')
                    , $hotInstance = $hotContent.handsontable('getInstance')
                    , globalTipePegawai = [{KODE:"A", NAMA:"All"},
                                            {KODE:"1", NAMA:"Medis/Paramedis"},
                                            {KODE:"2", NAMA:"Non Medis"}]
                    , globalSubTipePegawai = [{KODE:"A", NAMA:"All"},
                                            {KODE:"1.1", NAMA:"Dokter"},
                                            {KODE:"1.2", NAMA:"Perawat/Bidan"},
                                            {KODE:"1.3", NAMA:"Nakes Lain"},
                                            {KODE:"1.4", NAMA:"Penunjang Medis"},
                                            {KODE:"2.1", NAMA:"Non Medis"}]  
                    , globalSubTipePegawaiMedis = [{KODE:"1.1", NAMA:"Dokter"},
                                            {KODE:"1.2", NAMA:"Perawat/Bidan"},
                                            {KODE:"1.3", NAMA:"Nakes Lain"},
                                            {KODE:"1.4", NAMA:"Penunjang Medis"}]
                    , globalSubTipePegawaiNonMedis = [{KODE:"2.1", NAMA:"Non Medis"}]
                    , globalJenisKetenagakerjaan = <?php echo $jenisKetenagakerjaan; ?>;
                    
                    

                initTable();
                ajaxLoadHotData();

                $('#cariKetenagakerjaanKompetensi').select2({
                    width: 325
                });

                $('#btnCariKompetensi').on('click', function (e) {
                        var tipePegawai = $('#cariTipePegawaiKompetensi').val();
                        var subTipePegawai = $('#cariSubTipePegawaiKompetensi').val();
                        var ketenagakerjaan = $('#cariKetenagakerjaanKompetensi').val();
                        var namaKompetensi  = $('#cariNamaKompetensi').val();

                        $('#btnTambahKat, #btnBatalKat, #btnSimpanKat').prop('disabled', true);
                        $('#btnUbahKat').prop('disabled', false);

                        ajaxLoadHotData(tipePegawai, subTipePegawai, ketenagakerjaan, namaKompetensi);
                        e.preventDefault();
                });

                $('#btnResetCariKompetensi').on('click', function (e) {
                        $('#btnTambahKat, #btnBatalKat, #btnSimpanKat').prop('disabled', true);
                        $('#btnUbahKat').prop('disabled', false);

                        ajaxLoadHotData();
                        e.preventDefault();
                });

                $('#btnTambahKat').on('click', function () {
                        $hotInstance.alter('insert_row', 0, 1);
                        $hotInstance.setDataAtRowProp(0, 'NEW_ROW', 'true');
                        $hotInstance.setDataAtRowProp(0, 'JENIS_KODE', '1');
                        $hotInstance.setDataAtRowProp(0, 'ISAKTIF', 'true');

                        <?php if( !$showPopupDefaultEntri ): ?>
                            <?php if( !empty($defaultTipePegawai) ): ?>
                                $hotInstance.setDataAtRowProp(0, 'TIPE_PEGAWAI', '<?php echo $defaultTipePegawai; ?>');
                            <?php endif; ?>
                            <?php if( !empty($defaultSubTipePegawai) ): ?>
                                $hotInstance.setDataAtRowProp(0, 'SUB_TIPE_PEGAWAI', '<?php echo $defaultSubTipePegawai; ?>');
                            <?php endif; ?>
                            <?php if( !empty($defaultJenisKetenagaKerjaan) ): ?>
                                $hotInstance.setDataAtRowProp(0, 'JENIS_KETENAGAKERJAAN', '<?php echo $defaultJenisKetenagaKerjaan; ?>');
                            <?php endif; ?>
                        <?php endif; ?>

                });

                $('#btnUbahKat').on('click' , function () {
                        $('#btnTambahKat, #btnBatalKat, #btnSimpanKat').prop('disabled', false);
                        $('#btnUbahKat').prop('disabled', true);

                        $hotContent.handsontable({readOnly: false});
                });

                $( '#btnBatalKat').on('click', function () {
                        $('#btnTambahKat, #btnBatalKat, #btnSimpanKat').prop('disabled', true);
                        $('#btnUbahKat').prop('disabled', false);

                        ajaxLoadHotData();
                });

                $( '#btnSimpanKat').on('click', function () {

                        $.ajax({
                                url: '<?php echo site_url('master/input_kompetensi/saveJenisKompetensi') ?>',
                                type: 'post',
                                dataType: 'json',
                                data: {data: $hotInstance.getData()},
                                beforeSend: function (xhr) {
                                        showLoadingNotification('Sedang menyimpan data..');
                                },
                                success: function (response) {

                                        if (response.status) {
                                                $('#btnTambahKat, #btnBatalKat, #btnSimpanKat').prop('disabled', true);
                                                $('#btnUbahKat').prop('disabled', false);

                                                ajaxLoadHotData();
                                        }

                                        bootbox.alert(response.msg);
                                },
                                error: function (xhr) {
                                        bootbox.alert('Terjadi kesalahan saat memproses ke server. Data belum berhasil disimpan.');
                                },
                                complete: function (jqXHR) {
                                        hideLoadingNotification();
                                }
                        });
                });

                /***********************************************************************
                 * HT SECTION
                 **********************************************************************/
                function initTable() {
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
                                        NAMA: null,
                                        JENIS_KODE: null,
                                        PARENT_KODE: null,
                                        KODE_TIPE_PEGAWAI: null,
                                        TIPE_PEGAWAI: null,
                                        KODE_SUB_TIPE_PEGAWAI: null,
                                        SUB_TIPE_PEGAWAI: null,
                                        KODE_JENIS_KETENAGAKERJAAN: null,
                                        JENIS_KETENAGAKERJAAN: null,
                                        ISAKTIF: null,
                                        IS_PARENT: null,
                                        IS_MAPPED: null,
                                        ADD_SUB: null,
                                        BATAL: null,
                                        EDIT: null,
                                        NEW_ROW: 'false'
                                },
                                colWidths: [150, 50, 50, 65, 30, 75, 25],
                                colHeaders: [
                                        // '<b>KODE</b>',
                                        '<b>NAMA</b>',
                                        '<b>TIPE<br>PEGAWAI</b>',
                                        '<b>SUB TIPE<br>PEGAWAI</b>',
                                        '<b>JENIS<br>KETENAGAKERJAAN</b>',
                                        '<b>ISAKTIF</b>',
                                        '<b></b>',
                                        '<b></b>'
                                ],
                                columns: [
                                        // {
                                        //         data: 'KODE',
                                        //         type: 'text',
                                        //         readOnly: true
                                        // },
                                        {
                                                data: 'NAMA',
                                                type: 'text'
                                        },
                                        {
                                                data: 'TIPE_PEGAWAI',
                                                align: 'left',
                                                type: 'autocomplete',
                                                source: ['All', 'Medis/Paramedis','Non Medis'],
                                                strict: true,
                                                allowInvalid: false
                                        },
                                        {
                                                data: 'SUB_TIPE_PEGAWAI',
                                                align: 'left',
                                                type: 'autocomplete',
                                                source: function (query, process) {
                                                    var tipePegawaiSlct = $hotContent.handsontable('getDataAtRowProp',get_selected_jenis_kompetensi[0],'TIPE_PEGAWAI');
                                                    var data = ['All', 'Dokter', 'Perawat/Bidan', 'Nakes Lain', 'Penunjang Medis', 'Non Medis'];                                                    
                                                    
                                                    if (tipePegawaiSlct === 'Medis/Paramedis') {
                                                        data = ['Dokter', 'Perawat/Bidan', 'Nakes Lain', 'Penunjang Medis'];
                                                    }else if (tipePegawaiSlct === 'Non Medis') {
                                                         data = ['Non Medis'];
                                                    }

                                                    process(data);
                                                }
                                        },
                                        {
                                            data:'JENIS_KETENAGAKERJAAN',
                                            align: 'left',
                                            type:'autocomplete',
                                            source: function (query, process) {
                                                var subTipePegawai = $hotContent.handsontable('getDataAtRowProp',get_selected_jenis_kompetensi[0],'KODE_SUB_TIPE_PEGAWAI');

                                                $.ajax({
                                                  url: "<?= site_url('master/input_kompetensi/get_jenis_ketenagakerjaan') ?>",
                                                  dataType: 'json',
                                                  data: {
                                                    subTipePegawai: subTipePegawai
                                                  },
                                                  success: function (response) {                          
                                                      process(response.data);
                                                      globalJenisKetenagakerjaan = response.option;
                                                  }
                                                });
                                            }
                                        },
                                        {
                                                data: 'ISAKTIF',
                                                type: 'checkbox',
                                                align: 'center'
                                        },
                                        {
                                                data: 'ADD_SUB',
                                                type: 'text',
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
                                },
                                afterChange: function (chg, src) {
                                    hotContentAfterChange(chg, src);
                                },
                                afterSelection: function(r, c, r2, c2) {
                                    get_selected_jenis_kompetensi = $hotContent.handsontable('getSelected');
                                                  
                                },
    //                                afterSelectionEndByProp: function (r1, p1, r2, p2) {
    //                                        afterSelectionEndByProp(r1, p1, r2, p2);
    //                                }
                        });
            //            $hotContent.handsontable({readOnly: true});
                        $hotInstance = $hotContent.handsontable('getInstance');
                }

            // RENDER HANDS ON TABLE
            function tabelRender(instance, td, row, col, prop, value, cellProperties) {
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

                    if (prop == 'NAMA' || prop == 'KODE') {
                            var parentKode = instance.getDataAtRowProp(row, 'PARENT_KODE')
                                            , jenisKode = instance.getDataAtRowProp(row, 'JENIS_KODE')
                                            ;

                            if (parentKode) {
                                if (jenisKode === '2'){
                                    td.style.paddingLeft = '50px';
                                } else {
                                    td.style.paddingLeft = '100px';
                                }
                            }

                    }

                    if (prop == 'ADD_SUB') {
                            var newRow = instance.getDataAtRowProp(row, 'NEW_ROW')
                                            , jenisKode = instance.getDataAtRowProp(row, 'JENIS_KODE')
                                            , jenisKompetensiCol = instance.propToCol('NAMA')
                                            , cellMeta = instance.getCellMeta(row, jenisKompetensiCol)
                                            ;
                            // jika tidak mempunyai parentKode --> adl induk
                            if (jenisKode === '1') {
                                    var $icon = '&nbsp;&nbsp;&nbsp;<i class="fa fa-lg fa-plus"></i> <b>&nbsp;Tambah Sub Kat.</b>';
                                    $(td).empty().append($icon);
                                    $(td).addClass('btn-tambah-sub').data('row', row);;
                                    $(td).css('cursor', 'pointer');
                                    $(td).css('text-align', 'left');

                                    if (cellMeta.isWritable) {
                                            // baris belum disimpan
                                            if (newRow == 'true') {
                                                    $(td).css({background: '#eeeeee'});
                                            } else {
                                                    $(td).addClass('btn-primary btnSub');
                                            }
                                    } else {
                                            $(td).css({background: '#eeeeee'});
                                    }
                            } else if (jenisKode === '2') {
                                    var $icon = '&nbsp;&nbsp;&nbsp;<i class="fa fa-lg fa-plus"></i> <b>&nbsp;Tambah Sub Sub Kat.</b>';
                                    $(td).empty().append($icon);
                                    $(td).addClass('btn-tambah-sub').data('row', row);;
                                    $(td).css('cursor', 'pointer');
                                    $(td).css('text-align', 'left');

                                    if (cellMeta.isWritable) {
                                            // baris belum disimpan
                                            if (newRow == 'true') {
                                                    $(td).css({background: '#eeeeee'});
                                            } else {
                                                    $(td).addClass('btn-warning btnSub');
                                            }
                                    } else {
                                            $(td).css({background: '#eeeeee'});
                                    }
                            }

                    }

                    if (prop == 'BATAL') {
                            var $icon = '<i class="fa fa-lg fa-trash"></i>';
                            $(td).empty().append($icon);
                            $(td).addClass('btn-hapus-kompetensi').data('row', row);;
                            $(td).css('cursor', 'pointer');
                            var newRow = instance.getDataAtRowProp(row, 'NEW_ROW');
                            var isParent = instance.getDataAtRowProp(row, 'IS_PARENT');
                            var isMapped = instance.getDataAtRowProp(row, 'IS_MAPPED');
                            var jenisKompetensiCol = instance.propToCol('NAMA');
                            var cellMeta = instance.getCellMeta(row, jenisKompetensiCol);

                            // tidak batal dan belum diverifikasi
                            if (cellMeta.isWritable) {
                                if (newRow == 'true' || (isParent == '0' && isMapped == '0')) {
                                        $(td).addClass('btn-danger');
                                } else {
                                        $(td).css({background: '#eeeeee'});
                                }
                            } else {
                                $(td).css({background: '#eeeeee'});
                            }

                    }

                    // $(td).on('click', function (evt) {
                    //         if (prop == 'BATAL') {

                    //                 var getSelected = instance.getSelected()
                    //                                 , currentRow = getSelected[0]
                    //                                 , currentCol = getSelected[1]
                    //                                 , newRow = instance.getDataAtRowProp(row, 'NEW_ROW')
                    //                                 , kodeKompetensi = instance.getDataAtRowProp(row, 'KODE')
                    //                                 , isMapped = instance.getDataAtRowProp(row, 'IS_MAPPED')
                    //                                 ;

                    //                 if (newRow == 'true' || isMapped == '0') {
                    //                     bootbox.confirm("Anda yakin ingin menghapus baris ini?", function (res) {
                    //                         if (res) {
                    //                             if (newRow == 'true') {
                    //                                 instance.alter('remove_row', currentRow);
                    //                             } else if (isMapped == '0') {
                    //                                 $.post("<?php echo site_url("master/input_kompetensi/delete_kompetensi"); ?>",{kodeKompetensi:kodeKompetensi},function(response){
                    //                                     if(response.status == 1 ){
                    //                                         var tipePegawai = $('#cariTipePegawaiKompetensi').val();
                    //                                         var subTipePegawai = $('#cariSubTipePegawaiKompetensi').val();
                    //                                         var ketenagakerjaan = $('#cariKetenagakerjaanKompetensi').val();
                    //                                         var namaKompetensi  = $('#cariNamaKompetensi').val();
                    //                                         ajaxLoadHotData(tipePegawai, subTipePegawai, ketenagakerjaan, namaKompetensi);
                    //                                     }
                    //                                 },"json");
                    //                             }
                    //                         }
                    //                     });
                    //                 }
                    //         }

                    //         if (prop == 'ADD_SUB') {

                    //                 var getSelected = instance.getSelected()
                    //                                 , currentRow = getSelected[0]
                    //                                 , currentCol = getSelected[1]
                    //                                 , trId = instance.getDataAtRowProp(currentRow, 'KODE')
                    //                                 , jenisKode = instance.getDataAtRowProp(currentRow, 'JENIS_KODE')
                    //                                 , newRow = instance.getDataAtRowProp(currentRow, 'NEW_ROW')

                    //                                 // isWriteable flag
                    //                                 , jenisKompetensiCol = instance.propToCol('NAMA')
                    //                                 , cellMeta = instance.getCellMeta(row, jenisKompetensiCol)
                    //                                 ;

                    //                 // jika sudah dalam mode ubah data
                    //                 if (cellMeta.isWritable && jenisKode !== '3') {
                    //                         // hanya dilakukan jika baris udah disimpan
                    //                         if (newRow != 'true') {
                    //                                 var nextSubRow = currentRow + 1;

                    //                                 instance.alter('insert_row', nextSubRow, 1);
                    //                                 instance.setDataAtRowProp(nextSubRow, 'PARENT_KODE', trId);
                    //                                 instance.setDataAtRowProp(nextSubRow, 'NEW_ROW', 'true');
                    //                                 //set jenis kode baru
                    //                                 if (jenisKode === '1') {
                    //                                     instance.setDataAtRowProp(nextSubRow, 'JENIS_KODE', '2');
                    //                                 } else if (jenisKode === '2') {
                    //                                     instance.setDataAtRowProp(nextSubRow, 'JENIS_KODE', '3');
                    //                                 }

                    //                                  <?php if( !$showPopupDefaultEntri ): ?>
                    //                                     <?php if( !empty($defaultTipePegawai) ): ?>
                    //                                         instance.setDataAtRowProp(nextSubRow, 'TIPE_PEGAWAI', '<?php echo $defaultTipePegawai; ?>');
                    //                                     <?php endif; ?>
                    //                                     <?php if( !empty($defaultSubTipePegawai) ): ?>
                    //                                         instance.setDataAtRowProp(nextSubRow, 'SUB_TIPE_PEGAWAI', '<?php echo $defaultSubTipePegawai; ?>');
                    //                                     <?php endif; ?>
                    //                                     <?php if( !empty($defaultJenisKetenagaKerjaan) ): ?>
                    //                                         instance.setDataAtRowProp(nextSubRow, 'JENIS_KETENAGAKERJAAN', '<?php echo $defaultJenisKetenagaKerjaan; ?>');
                    //                                     <?php endif; ?>
                    //                                 <?php endif; ?>

                    //                         }
                    //                 }

                    //         }

                    //         evt.stopImmediatePropagation();
                    // });

            }

            function hotContentAfterChange(chg, src) {                    
                if (src === 'edit') {
                    if (chg[0][1] === 'TIPE_PEGAWAI') {
                        var pilihNama = chg[0][3];
                        var pilihKode = null;
                        var ketemu = false;
                        if (globalTipePegawai) {
                            $.each(globalTipePegawai, function () {
                                if (this.NAMA.trim() === pilihNama.trim()) {
                                    ketemu = true;
                                    pilihKode = this.KODE;
                                }
                            });
                        }
                        if (ketemu === false) {
                            $hotInstance.setDataAtRowProp(chg[0][0], 'KODE_TIPE_PEGAWAI', '', 'manual');
                            $hotInstance.setDataAtRowProp(chg[0][0], 'TIPE_PEGAWAI', '', 'manual');
                        } else {
                            $hotInstance.setDataAtRowProp(chg[0][0], 'KODE_TIPE_PEGAWAI', pilihKode, 'manual');
                            $hotInstance.setDataAtRowProp(chg[0][0], 'KODE_SUB_TIPE_PEGAWAI', '', 'manual');
                            $hotInstance.setDataAtRowProp(chg[0][0], 'SUB_TIPE_PEGAWAI', '', 'manual');
                            $hotInstance.setDataAtRowProp(chg[0][0], 'KODE_JENIS_KETENAGAKERJAAN', '', 'manual');
                            $hotInstance.setDataAtRowProp(chg[0][0], 'JENIS_KETENAGAKERJAAN', '', 'manual');
                        }
                    }

                    if (chg[0][1] === 'SUB_TIPE_PEGAWAI') {
                        var pilihNama = chg[0][3];
                        var pilihKode = null;
                        var ketemu = false;
                        var kodeTipePegawaiSlct =  $hotInstance.getDataAtRowProp(chg[0][0], 'KODE_TIPE_PEGAWAI');
                        var subTipePegawai = '';                                                    
                        
                        if (kodeTipePegawaiSlct === '1') {
                            subTipePegawai = globalSubTipePegawaiMedis;
                        }else if (kodeTipePegawaiSlct === '2') {
                            subTipePegawai = globalSubTipePegawaiNonMedis;
                        } else {
                            subTipePegawai = globalSubTipePegawai;
                        }

                        if (subTipePegawai) {
                            $.each(subTipePegawai, function () {
                                if (this.NAMA.trim() === pilihNama.trim()) {
                                    ketemu = true;
                                    pilihKode = this.KODE;
                                }
                            });
                        }
                        if (ketemu === false) {
                            $hotInstance.setDataAtRowProp(chg[0][0], 'KODE_SUB_TIPE_PEGAWAI', '', 'manual');
                            $hotInstance.setDataAtRowProp(chg[0][0], 'SUB_TIPE_PEGAWAI', '', 'manual');
                        } else {
                            $hotInstance.setDataAtRowProp(chg[0][0], 'KODE_SUB_TIPE_PEGAWAI', pilihKode, 'manual');
                            $hotInstance.setDataAtRowProp(chg[0][0], 'KODE_JENIS_KETENAGAKERJAAN', '', 'manual');
                            $hotInstance.setDataAtRowProp(chg[0][0], 'JENIS_KETENAGAKERJAAN', '', 'manual');
                        }
                    }

                    if (chg[0][1] === 'JENIS_KETENAGAKERJAAN') {

                        var pilihNama = chg[0][3];
                        var pilihKode = null;
                        var ketemu = false;
                        if (globalJenisKetenagakerjaan) {
                            $.each(globalJenisKetenagakerjaan, function () {
                                if (this.NAMA.trim() === pilihNama.trim()) {
                                    ketemu = true;
                                    pilihKode = this.KODE;
                                }
                            });
                        }
                        if (ketemu === false) {
                            $hotInstance.setDataAtRowProp(chg[0][0], 'KODE_JENIS_KETENAGAKERJAAN', '', 'manual');
                            $hotInstance.setDataAtRowProp(chg[0][0], 'JENIS_KETENAGAKERJAAN', '', 'manual');
                        } else {
                            $hotInstance.setDataAtRowProp(chg[0][0], 'KODE_JENIS_KETENAGAKERJAAN', pilihKode, 'manual');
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

            function ajaxLoadHotData(tipePegawai, subTipePegawai, ketenagakerjaan, namaKompetensi) {
                    $.ajax({
                            url: '<?php echo site_url('master/input_kompetensi/loadHotData'); ?>',
                            type: 'post',
                            dataType: 'json',
                            data: {
                                tipe_pegawai: tipePegawai,
                                sub_tipe_pegawai: subTipePegawai,
                                ketenagakerjaan: ketenagakerjaan,
                                namaKompetensi: namaKompetensi
                            },
                            beforeSend: function () {
                                    showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                            },
                            success: function (response) {
                                    if (response.data.length > 0) {
                                            $hotInstance.loadData(response.data);
                                    } else {
                                            $hotInstance.loadData(response.data);
                                            bootbox.alert("Tidak ada data untuk ditampilkan.");
                                            $('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
                                    }
                                    $hotContent.handsontable({readOnly: true});
                            },
                            error: function () {
                                    bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                            },
                            complete: function () {
                                    hideLoadingNotification();
                            }
                    });
            }

            $(document).on('click', '.btn-hapus-kompetensi', function () {
                var row = $(this).data('row');
                var data =  $hotContent.handsontable('getDataAtRow', row);
                var newRow = data.NEW_ROW;
                var kodeKompetensi = data.KODE;
                var isParent = data.IS_PARENT;
                var isMapped = data.IS_MAPPED;
                
                if (newRow == 'true' || (isParent == '0' && isMapped == '0')) {
                    bootbox.confirm("Anda yakin ingin menghapus baris ini?", function (res) {
                        if (res) {
                            if (newRow == 'true') {
                                $hotInstance.alter('remove_row', row);
                            } else if (isMapped == '0') {
                                $.post("<?php echo site_url("master/input_kompetensi/delete_kompetensi"); ?>",{kodeKompetensi:kodeKompetensi},function(response){
                                    if(response.status == 1 ){
                                        var tipePegawai = $('#cariTipePegawaiKompetensi').val();
                                        var subTipePegawai = $('#cariSubTipePegawaiKompetensi').val();
                                        var ketenagakerjaan = $('#cariKetenagakerjaanKompetensi').val();
                                        var namaKompetensi  = $('#cariNamaKompetensi').val();
                                        ajaxLoadHotData(tipePegawai, subTipePegawai, ketenagakerjaan, namaKompetensi);
                                    }
                                },"json");
                            }
                        }
                    });
                }
            });

            $(document).on('click', '.btn-tambah-sub', function () {
                var row = $(this).data('row');
                var data =  $hotContent.handsontable('getDataAtRow', row);
                var newRow = data.NEW_ROW;
                var kodeKompetensi = data.KODE;
                var jenisKode = data.JENIS_KODE;
                // isWriteable flag
                var jenisKompetensiCol = $hotInstance.propToCol('NAMA');
                var cellMeta = $hotInstance.getCellMeta(row, jenisKompetensiCol);

                if (cellMeta.isWritable && jenisKode !== '3') {
                    if (newRow != 'true') {
                        var nextSubRow = row + 1;

                        $hotInstance.alter('insert_row', nextSubRow, 1);
                        $hotInstance.setDataAtRowProp(nextSubRow, 'PARENT_KODE', kodeKompetensi);
                        $hotInstance.setDataAtRowProp(nextSubRow, 'NEW_ROW', 'true');
                        //set jenis kode baru
                        if (jenisKode === '1') {
                            $hotInstance.setDataAtRowProp(nextSubRow, 'JENIS_KODE', '2');
                        } else if (jenisKode === '2') {
                            $hotInstance.setDataAtRowProp(nextSubRow, 'JENIS_KODE', '3');
                        }

                         <?php if( !$showPopupDefaultEntri ): ?>
                            <?php if( !empty($defaultTipePegawai) ): ?>
                                $hotInstance.setDataAtRowProp(nextSubRow, 'TIPE_PEGAWAI', '<?php echo $defaultTipePegawai; ?>');
                            <?php endif; ?>
                            <?php if( !empty($defaultSubTipePegawai) ): ?>
                                $hotInstance.setDataAtRowProp(nextSubRow, 'SUB_TIPE_PEGAWAI', '<?php echo $defaultSubTipePegawai; ?>');
                            <?php endif; ?>
                            <?php if( !empty($defaultJenisKetenagaKerjaan) ): ?>
                                $hotInstance.setDataAtRowProp(nextSubRow, 'JENIS_KETENAGAKERJAAN', '<?php echo $defaultJenisKetenagaKerjaan; ?>');
                            <?php endif; ?>
                        <?php endif; ?>
                    }
                }

            });

        });
</script>
<?php $this->load->view('sdm/view_general'); ?>