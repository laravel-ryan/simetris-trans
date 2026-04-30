<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global_pelayanan.js"></script>
<script type="text/javascript">
    var link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href = "<?php echo base_url() ?>assets/css/global/global_pelayanan.css";
    $("head").append(link);
</script>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
    </div>
</div>
<div class="row-fluid">
    <span class="blinker right"><?php echo $kode_mapping['title_menu']; ?></span>
</div>
<br>

<style>

    .add-on{
        margin-top: 0px !important;
    }

    div.wrapper-judul{
        background-color: #333;
        color:#FFFFFF;
        margin: 0px;
        text-align: justify;
        width: 1250px;
    }

    h4.judul{
        display: inline-block;
        margin: 10px;
        padding: 0px;
        color: #FFFFFF;
    }

    .is-non-aktif{
        background-color: #F5DEB3 !important;
        color: #B8860B !important;
    }

    .is-mapping{
        background-color: #6BB200 !important;
        color: #000000 !important;
    }
</style>



<!--part modal data master produk-->
<style>
    #modal_master_produk{
        margin-left: -28% !important;
        width: 880px !important;
    }
</style>
<div id="modal_master_produk" class="modal hide fade " tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-header btn-info">
        <button class="close close-pencarian-pasien" type="button" data-dismiss="modal" aria-hidden="true"><i class="icon-remove icon-white"></i></button>
        <h4 id="myModalLabel">DATA MASTER PRODUK</h4>
    </div>
    <div class="modal-body">
        <div class="row-fluid">
            <form id="form_cari_master_produk" method="POST">
                <input type="hidden" id="input_cari_kode_produk" name="input_cari_kode_produk" style="width: 450px;">
                <button type="submit" id="btn_cari_produk" class="btn btn-info"><i class="icon-white icon-search"></i>Cari Produk</button>
            </form>
        </div>
        <div class="row-fluid well">
            <div class="row-fluid text-right">
                Keterangan Warna: <span style="padding:0 5px 0 5px;; background-color: #6BB200; "> &nbsp;</span>&nbsp;&nbsp;Sudah Mapping
            </div>
            <br>
            <div class="row-fluid">
                <div id="content_master_produk" class="testtost">
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button class="btn" data-dismiss="modal" aria-hidden="true"><i class="icon-white icon-remove"></i>Tutup</button>
    </div>
</div>


<!--part modal data master icd9cm-->
<style>
    #modal_master_icd9cm{
        margin-left: -28% !important;
        width: 880px !important;
    }
</style>
<div id="modal_master_icd9cm" class=" modal hide fade " tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-header btn-info">
        <button class="close close-pencarian-pasien" type="button" data-dismiss="modal" aria-hidden="true"><i class="icon-remove icon-white"></i></button>
        <h4 id="myModalLabel">DATA MASTER ICD 9 CM</h4>
    </div>
    <div class="modal-body">
        <div class="row-fluid">
            <form id="form_cari_master_icd9cm" method="POST">
                <input type="hidden" id="input_cari_kode_icd9cm" name="input_cari_kode_icd9cm" style="width: 450px;">
                <button type="submit" id="btn_cari_icd9cm" class="btn btn-info"><i class="icon-white icon-search"></i>Cari ICD9 CM</button>
            </form>
        </div>
        <div class="row-fluid well">
            <div class="row-fluid text-right">
                Keterangan Warna: <span style="padding:0 5px 0 5px;; background-color: #6BB200; "> &nbsp;</span>&nbsp;&nbsp;Sudah Mapping
            </div>
            <br>
            <div class="row-fluid">
                <div id="content_master_icd9cm">
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button class="btn" data-dismiss="modal" aria-hidden="true"><i class="icon-white icon-remove"></i>Tutup</button>
    </div>
</div>



<!--part content-->
<div class="row-fluid well">

    <!--part pencarian-->
    <div class="row-fluid">
        <legend><h4>FILTER PENCARIAN</h4></legend>
        <form id="form_cari" method="POST">
            <div class="span4">
                <table>
                    <tr>
                        <td class="title">
                            <label id="" for="cbx_tanggal_awal"><input type="checkbox" id="cbx_tanggal_awal" name="cbx_tanggal_awal" >&nbsp;Tanggal Aktif</label>
                        </td>
                        <td>
                            <div id="date_tanggal_awal" class="input-append date">
                                <input type="text" id="input_tanggal_awal" name="input_tanggal_awal" class="input-mini" data-format="dd-MM-yyyy"/>
                                <span class="add-on"><i data-date-icon="icon-calendar"></i></span>
                            </div> s/d
                            <div id="date_tanggal_akhir" class="input-append date">
                                <input type="text" id="input_tanggal_akhir" name="input_tanggal_akhir" class="input-mini" data-format="dd-MM-yyyy"/>
                                <span class="add-on"><i data-date-icon="icon-calendar"></i></span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="title">
                            <label id="" for="cbx_kode_produk"><input type="checkbox" id="cbx_kode_produk" name="cbx_kode_produk" >&nbsp;Nama Produk</label>
                        </td>
                        <td>
                            <input type="text"  id="input_kode_produk" name="input_kode_produk" style="height:20px; max-width:218px;" data-placeholder="Ketik kode./nama produk.." />
                        </td>
                    </tr>
                </table>
            </div>
            <div class="span4">
                <table>
                    <tr>
                        <td class="title">
                            <label id="" for="cbx_kode_icd9cm"><input type="checkbox" id="cbx_kode_icd9cm" name="cbx_kode_icd9cm" >&nbsp;Nama ICD9 CM</label>
                        </td>
                        <td>
                            <input type="text"  id="input_kode_icd9cm" name="input_kode_icd9cm" style="height:20px; max-width:218px;" data-placeholder="Ketik kode./nama icd9cm.." />
                        </td>
                    </tr>
                </table>
                <br>
                <div class="btn-group" style="margin-left: 59%;" >
                    <button type="button" id="btn_refresh" class="btn btn-success" title="alt+r atau ctrl+r"><i class="icon-white icon-refresh"></i>Refresh</button>
                    <button type="submit" id="btn_cari" class="btn btn-info" title="alt+f atau ctrl+f"><i class="icon-white icon-search"></i>Cari</button>
                </div>
            </div>
        </form>
    </div>

    <!--part content title-->
    <br>
    <div class="row-fluid">
        <div class="row-fluid wrapper-judul">
            <div class="span6">
                <h4 class="judul"><?php echo $kode_mapping['title_list']; ?></h4>
            </div>
            <div class="span6 text-right">
                <div class="btn-group" style="margin-top: 5px !important;">
                    <button type="button" id="btn_tambah" class="btn btn-primary" title="alt+t atau ctrl+t"><i class="icon-white icon-plus"></i>Tambah</button>
                    <button type="button" id="btn_simpan" class="btn btn-success" title="alt+s atau ctrl+s"><i class="icon-white fa fa-floppy-o"></i>Simpan</button>
                    <button type="button" id="btn_batal" class="btn btn-danger" title="alt+b atau ctrl+b"><i class="icon-white icon-remove"></i>Batal</button>
                </div>
            </div>
        </div>
    </div>

    <!--part content data-->
    <div class="row-fluid">
        <div id="content_data">
        </div>
    </div>
    <br>
    <br>
</div>
<br>
<br>
<br>

<script type="text/javascript">

    $(document).ready(function() {
        var exclude_key_code = [
            8, // backspace
            90, // z undo
            88, // x cut
            67, // c copy
            86, // v paste
            37, // left
            38, // up
            39, // right
            40, // bottom
            33, // pg-up
            34, // pg-down
            35, // end
            36, // home
            45, // insert
            46, // delete
            112, 113, 114, 115, 116, 117, 118, 119, 120, 121, 122, 123 // F1-F12
        ];


        $(document).on('keydown', function(evt) {

            // disable fungsi default browser utk tombol ctrl dan alt
            if ((evt.ctrlKey || evt.altKey) && $.inArray(evt.keyCode, exclude_key_code) === -1) {
                evt.preventDefault();

                // alt+r or ctrl+r
                if (evt.keyCode === 82) {
                    $('#btn_refresh').trigger('click');
                }
                ;

                // alt+f or ctrl+f
                if (evt.keyCode === 70) {
                    load_data_map_produk_icd9();

                }
                ;

                // alt+t or ctrl+t
                if (evt.keyCode === 84) {
                    $('#btn_tambah').trigger('click');
                }
                ;

                // alt+s or ctrl+s
                if (evt.keyCode === 83) {
                    $('#btn_simpan').trigger('click');
                }
                ;

                // alt+b or ctrl+b
                if (evt.keyCode === 66) {
                    $('#btn_batal').trigger('click');
                }
                ;

            }
            ;
        });

        var $kode_mapping = {
            kode_user: ' <?php echo $kode_mapping['kode_user'] ?>',
            row_selected: ''
        };

        $('#date_tanggal_awal, #date_tanggal_akhir').datetimepicker({
            language: 'pt-BR',
            autoclose: true,
            pickTime: false
        });

        $('#cbx_tanggal_awal').prop('checked', true);

        $('#input_tanggal_awal, #input_tanggal_akhir').val(getServerDate());

        $(document).on('focus', '#input_tanggal_awal, #input_tanggal_akhir', function() {
            $(this).mask("99-99-9999");
        });

        $(document).on('change', '#cbx_tanggal_awal', function() {
            if ($(this).is(':checked')) {
                $('#input_tanggal_awal, #input_tanggal_akhir').prop('required', true);
                $('#input_tanggal_awal, #input_tanggal_akhir').val(getServerDate());
            } else {
                $('#input_tanggal_awal, #input_tanggal_akhir').prop('required', false);
                $('#input_tanggal_awal, #input_tanggal_akhir').val('');
            }
        });

        $(document).on('change', '#input_tanggal_awal, #input_tanggal_akhir', function() {
            $('#cbx_tanggal_awal').prop('checked', true);
            $('#cbx_tanggal_awal').change();
        });

        $(document).on('hide', '#date_tanggal_awal, #date_tanggal_akhir', function() {
            $('#cbx_tanggal_awal').prop('checked', true);
        });

        $(document).on('change', '#cbx_kode_produk', function() {
            if ($(this).is(':checked')) {
                $('#input_kode_produk').prop('required', true);
            } else {
                $('#input_kode_produk').prop('required', false);
                $('#input_kode_produk').select2('val', '');
            }
        });

        $('#input_kode_produk').select2({
            minimumInputLength: 3,
            ajax: {
                url: "<?php echo site_url('master/map_produk_icd9cm/load_data_master_produk'); ?>",
                dataType: 'json',
                data: function(term, page) {
                    return {
                        kode_produk: term
                    };
                },
                results: function(data, page) {
                    return {
                        results: data['data_produk']
                    };
                }
            }
        });

        $('#input_cari_kode_produk').select2({
            minimumInputLength: 3,
            ajax: {
                url: "<?php echo site_url('master/map_produk_icd9cm/load_data_master_produk'); ?>",
                dataType: 'json',
                data: function(term, page) {
                    return {
                        kode_produk: term
                    };
                },
                results: function(data, page) {
                    return {
                        results: data['data_produk']
                    };
                }
            }
        });




        $(document).on('change', '#input_kode_produk', function() {
            if ($(this).val()) {
                $('#cbx_kode_produk').prop('checked', true);
            } else {
                $('#cbx_kode_produk').prop('checked', false);
            }
            $('#cbx_kode_produk').change();
        });

        $(document).on('change', '#cbx_kode_icd9cm', function() {
            if ($(this).is(':checked')) {
                $('#input_kode_icd9cm').prop('required', true);
            } else {
                $('#input_kode_icd9cm').prop('required', false);
                $('#input_kode_icd9cm').select2('val', '');
            }
        });

        $('#input_kode_icd9cm').select2({
            minimumInputLength: 3,
            ajax: {
                url: "<?php echo site_url('master/map_produk_icd9cm/load_data_master_icd9cm'); ?>",
                dataType: 'json',
                data: function(term, page) {
                    return {
                        kode_icd9cm: term
                    };
                },
                results: function(response, page) {
                    return {
                        results: response['data']
                    };
                }
            }
        });

        $('#input_cari_kode_icd9cm').select2({
            minimumInputLength: 3,
            ajax: {
                url: "<?php echo site_url('master/map_produk_icd9cm/load_data_master_icd9cm'); ?>",
                dataType: 'json',
                data: function(term, page) {
                    return {
                        kode_icd9cm: term
                    };
                },
                results: function(response, page) {
                    return {
                        results: response['data']
                    };
                }
            }
        });

        $(document).on('change', '#input_kode_icd9cm', function() {
            if ($(this).val()) {
                $('#cbx_kode_icd9cm').prop('checked', true);
            } else {
                $('#cbx_kode_icd9cm').prop('checked', false);
            }
            $('#cbx_kode_icd9cm').change();
        });

        $(document).on('click', '#btn_refresh', function() {
            clear_form('form_cari');
            $('#input_kode_produk').select2('val', '');
            $('#input_kode_icd9cm').select2('val', '');
            $('#cbx_tanggal_awal').prop('checked', true);
            $('#cbx_tanggal_awal').change();
            $kode_mapping['row_selected'] = '';
            init_data();
        });

        $('#form_cari').validate({
            submitHandler: function(form) {
                load_data_map_produk_icd9();
                return false;
            }
        });

        $(document).on('click', '#btn_batal', function() {
            load_data_map_produk_icd9();
        });

        function load_data_map_produk_icd9() {
            $.ajax({
                type: 'POST',
                url: "<?php echo site_url('master/map_produk_icd9cm/load_data_map_produk_icd9') ?>",
                data: $('#form_cari').serialize(),
                dataType: 'json',
                error: function(xhr, ajaxOptions, thrownError) {
                    bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
                },
                beforeSend: function() {
                    $('#loading').modal('show');
                    $kode_mapping['row_selected'] = '';
                },
                success: function(response) {
                    init_data();
                    $hot_data_intance.loadData(response['data']);
                    $hot_data_intance.selectCell(0, 0);
                    if (response['msg']) {
                        bootbox.alert(response['msg']);
                    }
                },
                complete: function() {
                    $('#loading').modal('hide');
                }
            });
        }

        var $hot_data_intance;
        var $hot_data = $('#content_data');

        init_data();

        function init_data() {
            $hot_data.handsontable({
                rowHeaders: true,
                autoWrapRow: true,
                readOnly: false,
                data: [],
                minRows: 0,
                scrollV: true,
                stretchH: 'all',
                fillHandle: false,
                multiSelect: true,
                removeRowPlugin: true,
                currentRowClassName: '',
                manualColumnResize: true,
                enterMoves: function(evt) {
                    if (evt.ctrlKey || evt.altKey) {
                        return {row: 0, col: 0};
                    } else {
                        return {row: 0, col: 1};
                    }
                    ;
                },
                afterChange: function(chg, src) {
                    after_change(chg, src);
                },
                beforeKeyDown: function(event) {
                    if (event.keyCode === 13) {
                        var selected = $hot_data.handsontable('getSelected');
                        var prop = $hot_data_intance.colToProp(selected[1]);
                        var row = selected[0];
                        if (prop === 'ADD_PRODUK') {
                            $kode_mapping['row_selected'] = row;
                            $('#modal_master_produk').modal('show');
                        } else if (prop === 'ADD_ICD9') {
                            $kode_mapping['row_selected'] = row;
                            $('#modal_master_icd9cm').modal('show');
                        } else if (prop === 'DEL_MAPPING') {

                        }
                        event.stopImmediatePropagation();
                    }
                },
                enterBeginsEditing: false,
                columnSorting: true,
                height: 500,
                width: 1250,
                colWidths: [65, 10, 65, 10, 15, 15, 7, 8, 10],
                dataSchema: {
                    KODE_TRANSAKSI: null,
                    TANGGAL_AWAL: null,
                    TANGGAL_AKHIR: null,
                    KODE_PRODUK: null,
                    NAMA_PRODUK: null,
                    KODE_ICD9: null,
                    KETERANGAN_ICD9: null,
                    KODE_USER: null,
                    KODE_STATUS_AKTIF: '1',
                    KODE_STATUS_UBAH: '1',
                    IS_AKTIF: true,
                    ADD_PRODUK: null,
                    ADD_ICD9: null,
                    DEL_MAPPING: null
                },
                colHeaders: [
                    'Keterangan ICD9CM',
                    '',
                    'Nama Produk',
                    '',
                    'Tanggal Awal',
                    'Tanggal Akhir',
                    'Aktif',
                    'User ID',
                    'Aksi'
                ],
                columns: [
                    {data: 'KETERANGAN_ICD9', type: 'text', readOnly: true},
                    {data: 'ADD_ICD9', type: 'text', readOnly: true},
                    {data: 'NAMA_PRODUK', type: 'text', readOnly: true},
                    {data: 'ADD_PRODUK', type: 'text', readOnly: true},
                    {data: 'TANGGAL_AWAL', type: 'date', align: 'center', dateFormat: 'dd-mm-yy', hidePicker: false},
                    {data: 'TANGGAL_AKHIR', type: 'date', align: 'center', dateFormat: 'dd-mm-yy', hidePicker: false},
                    {data: 'IS_AKTIF', type: 'checkbox', align: 'center'},
                    {data: 'KODE_USER', type: 'text', readOnly: true},
                    {data: 'DEL_MAPPING', type: 'text', readOnly: true}
                ], cells: function(row, col, prop) {
                    this.renderer = render_data;
                }
            });
            $hot_data_intance = $hot_data.handsontable('getInstance');
        }
        ;

        function render_data(instance, td, row, col, prop, value, cellProperties) {
            $data = $hot_data.handsontable('getDataAtRow', row);
            var kode_status_aktif = $data.KODE_STATUS_AKTIF;
            var kode_transaksi = $data.KODE_TRANSAKSI;
            if (parseInt(kode_status_aktif) === 1) {

            } else {
                td.className += ' is-non-aktif';
            }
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

            if (cellProperties.readOnly === true) {
                td.className += ' readonly';
            }
            ;

            if (cellProperties.align === 'center') {
                td.style.textAlign = 'center';
            }
            ;
            if (cellProperties.align === 'right') {
                td.style.textAlign = 'right';
            }
            ;

            if (cellProperties.class) {
                td.className += ' ' + cellProperties.class;
            }
            ;

            if (cellProperties.backgroundColor) {
                td.style.backgroundColor = cellProperties.backgroundColor;
            }
            ;

            if (prop === 'ADD_PRODUK') {
                var $icon = $('<i></i>');
                $(td).css('cursor', 'pointer');
                $(td).css({textAlign: 'center'});
                $icon.addClass("icon-white icon-search");
                $(td).empty().append($icon);
                $(td).addClass('btn-info');
                $(td).on('click', function(event) {
                    var selected = $hot_data.handsontable('getSelected');
                    $kode_mapping['row_selected'] = selected[0];
                    $('#modal_master_produk').modal('show');
                    event.stopImmediatePropagation();
                });
            }

            if (prop === 'ADD_ICD9') {
                var $icon = $('<i></i>');
                $(td).css('cursor', 'pointer');
                $(td).css({textAlign: 'center'});
                $icon.addClass("icon-white icon-search");
                $(td).empty().append($icon);
                $(td).addClass('btn-info');
                $(td).on('click', function(event) {
                    var selected = $hot_data.handsontable('getSelected');
                    $kode_mapping['row_selected'] = selected[0];
                    $('#modal_master_icd9cm').modal('show');
                    event.stopImmediatePropagation();
                });
            }

            if (prop === 'DEL_MAPPING') {
                var $icon = $('<i></i>');
                $(td).css('cursor', 'pointer');
                $(td).css({textAlign: 'center'});
                $icon.addClass("icon-white icon-trash");
                $(td).empty().append($icon);
                if (kode_transaksi) {
                    $(td).addClass('btn-silver');
                } else {
                    $(td).addClass('btn-danger');
                    $(td).on('click', function(event) {
                        $selected = $hot_data.handsontable('getSelected');
                        var row_selected = $selected[0];
                        $hot_data_intance.alter('remove_row', row_selected);
                        event.stopImmediatePropagation();
                    });
                }
            }

        }
        ;

        $(document).on('click', '#btn_tambah', function() {
            $hot_data_intance.alter('insert_row', 0, 1);
            $row = $hot_data_intance.countRows();
            $selected_row = 0;
            var $data = [];
            $data.push([$selected_row, 'TANGGAL_AWAL', getServerDate()]);
            $data.push([$selected_row, 'TANGGAL_AKHIR', getServerDate()]);
            $data.push([$selected_row, 'KODE_USER', $kode_mapping['kode_user']]);
            $hot_data_intance.setDataAtRowProp($data);
            $hot_data_intance.selectCell($selected_row, 0);
        });

        function after_change(chg, src) {
            if (src === 'edit' || src === 'paste') {
                if (chg) {
                    $current_row = chg[0][0];
                    $current_prop = chg[0][1];
                    $data = $hot_data.handsontable('getDataAtRow', $current_row);

                    if ($current_prop === 'IS_AKTIF') {
                        $kode_mapping['row_selected'] = $current_row;
                        var is_aktif = $data.IS_AKTIF;
                        if (is_aktif) {
                            $hot_data_intance.setDataAtRowProp($current_row, 'KODE_STATUS_AKTIF', '1', 'manual');
                        } else {
                            $hot_data_intance.setDataAtRowProp($current_row, 'KODE_STATUS_AKTIF', '0', 'manual');
                        }
                        $hot_data_intance.setDataAtRowProp($current_row, 'KODE_STATUS_UBAH', '1', 'manual');
                    }

                    if ($current_prop === 'TANGGAL_AWAL') {
                        $kode_mapping['row_selected'] = $current_row;
                        var kode_produk = $data.KODE_PRODUK;
                        var kode_icd9cm = $data.KODE_ICD9;
                        if ((kode_produk !== null && kode_produk !== '') && (kode_icd9cm !== null && kode_icd9cm !== '')) {
                            check_validasi_tanggal_aktif();
                        }
                        $hot_data_intance.setDataAtRowProp($current_row, 'KODE_STATUS_UBAH', '1', 'manual');
                    }

                    if ($current_prop === 'TANGGAL_AKHIR') {
                        $kode_mapping['row_selected'] = $current_row;
                        var tanggal_awal = $data.TANGGAL_AWAL;
                        var tanggal_akhir = $data.TANGGAL_AKHIR;
                        if (check_validation_date(tanggal_awal, tanggal_akhir) === true) {

                        } else {
                            bootbox.alert('Tanggal akhir tidak boleh lebih awal dari Tanggal awal');
                            $hot_data_intance.setDataAtRowProp($current_row, 'TANGGAL_AKHIR', tanggal_awal, 'manual');
                        }
                        $hot_data_intance.setDataAtRowProp($current_row, 'KODE_STATUS_UBAH', '1', 'manual');
                    }

                }
            }
        }

        $(document).on('click', '#btn_simpan', function() {
            $.ajax({
                type: 'POST',
                url: "<?php echo site_url('master/map_produk_icd9cm/save_map_produk_icd9cm') ?>",
                data: {
                    data: $hot_data.handsontable('getData'),
                    server_time: getServerTime()
                },
                dataType: 'json',
                beforeSend: function() {
                    $('#loading').modal('show');
                },
                success: function(response) {
                    if (response['sukses'] === true) {
                        load_data_map_produk_icd9();
                    }
                    if (response['msg']) {
                        bootbox.alert(response['msg']);
                    }
                },
                complete: function() {
                    $('#loading').modal('hide');
                }
            });
        });

        function check_validasi_tanggal_aktif() {
            $data = $hot_data.handsontable('getDataAtRow', $kode_mapping['row_selected']);
            var $param = {
                row: $kode_mapping['row_selected'],
                kode_produk: $data.KODE_PRODUK,
                kode_icd9cm: $data.KODE_ICD9
            };
            if (($param['kode_produk'] !== '' && $param['kode_produk'] !== null) && ($param['kode_icd9cm'] !== '' && $param['kode_icd9cm'] !== null)) {
                var max_tanggal_mulai = 0;
                var next_tanggal_mulai = '';
                var data_kode_produk = [];
                var data_kode_icd9cm = [];
                var data_tanggal_akhir = [];
                var data_kode_status_aktif = [];

                $hot_data_intance.getData().map(function(items) {
                    data_kode_produk.push(items.KODE_PRODUK);
                    data_kode_icd9cm.push(items.KODE_ICD9);
                    data_tanggal_akhir.push(items.TANGGAL_AKHIR);
                    data_kode_status_aktif.push(items.KODE_STATUS_AKTIF);
                });

                $.each(data_kode_produk, function(index, value) {
                    if (value === $param['kode_produk'] && data_kode_icd9cm[index] === $param['kode_icd9cm'] && index !== $param['row'] && parseInt(data_kode_status_aktif[index]) === 1) {
                        var tanggal_akhir = data_tanggal_akhir[index];
                        if (tanggal_akhir) {
                            var split_tanggal_akhir = tanggal_akhir.split('-');
                            var set_max_tanggal_akhir = parseInt(split_tanggal_akhir[2] + split_tanggal_akhir[1] + split_tanggal_akhir[0]);
                            if (set_max_tanggal_akhir > max_tanggal_mulai) {
                                max_tanggal_mulai = set_max_tanggal_akhir;
                                next_tanggal_mulai = tanggal_akhir;
                            }
                        }
                    }
                });

                $.ajax({
                    type: 'POST',
                    url: "<?php echo site_url('master/map_produk_icd9cm/check_validasi_tanggal_aktif') ?>",
                    data: {
                        kode_produk: $param['kode_produk'],
                        next_tanggal_mulai: next_tanggal_mulai,
                        max_tanggal_mulai: max_tanggal_mulai
                    },
                    dataType: 'json',
                    error: function(xhr, ajaxOptions, thrownError) {
                        bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
                    },
                    beforeSend: function() {
                        $('#loading').modal('show');
                    },
                    success: function(response) {
                        if (response['tanggal']) {
                            var tanggal = response['tanggal'];
                        } else {
                            var tanggal = getServerDate();
                        }
                        $hot_data_intance.setDataAtRowProp($param['row'], 'TANGGAL_AWAL', tanggal, 'manual');
                        $hot_data_intance.setDataAtRowProp($param['row'], 'TANGGAL_AKHIR', tanggal, 'manual');
                    },
                    complete: function() {
                        $('#loading').modal('hide');
                    }
                });
            }
        }



        //javascript modal master produk
        var $hot_data_master_produk_intance;
        var $hot_data_master_produk = $('#content_master_produk');

        init_data_master_produk();

        function init_data_master_produk() {
            if ($hot_data_master_produk_intance) {
                $hot_data_master_produk_intance.destroy();
            }
            ;
            $hot_data_master_produk.html('');
            $hot_data_master_produk.handsontable({
                rowHeaders: true,
                autoWrapRow: true,
                readOnly: true,
                data: [],
                minRows: 0,
                scrollV: true,
                scrollH: false,
                stretchH: 'all',
                fillHandle: false,
                multiSelect: true,
                removeRowPlugin: true,
                currentRowClassName: '',
                manualColumnResize: true,
                enterMoves: function(evt) {
                    if (evt.ctrlKey || evt.altKey) {
                        return {row: 0, col: 0};
                    } else {
                        return {row: 0, col: 1};
                    }
                    ;
                },
                afterChange: function(chg, src) {
                },
                beforeKeyDown: function(event) {
                    if (event.keyCode === 13) {
                        var selected = $hot_data_master_produk.handsontable('getSelected');
                        var prop = $hot_data_master_produk_intance.colToProp(selected[1]);
                        if (prop === 'KODE_PRODUK' || prop === 'NAMA_PRODUK') {
                            var row = selected[0];
                            $data = $hot_data_master_produk.handsontable('getDataAtRow', row);
                            var $param = {
                                kode_produk: $data.KODE_PRODUK,
                                nama_produk: $data.NAMA_PRODUK
                            };
                            if ($param['kode_produk']) {
                                $hot_data_intance.setDataAtRowProp($kode_mapping['row_selected'], 'KODE_PRODUK', $param['kode_produk'], 'manual');
                                $hot_data_intance.setDataAtRowProp($kode_mapping['row_selected'], 'NAMA_PRODUK', $param['nama_produk'], 'manual');
                                $hot_data_intance.setDataAtRowProp($kode_mapping['row_selected'], 'KODE_STATUS_UBAH', '1', 'manual');
                                check_validasi_tanggal_aktif();
                                $('#modal_master_produk').modal('hide');
                            } else {
                                bootbox.alert('Data tidak valid');
                            }
                        }
                        event.stopImmediatePropagation();
                    }
                },
                enterBeginsEditing: false,
                columnSorting: true,
                height: 200,
                colWidths: [100, 600],
                dataSchema: {
                    KODE_PRODUK: null,
                    NAMA_PRODUK: null,
                    KODE_TRANSAKSI_MAP: null,
                    TANGGAL_AWAL: null,
                    TANGGAL_AKHIR: null
                },
                colHeaders: [
                    'Kode Produk',
                    'Nama Produk'
                ],
                columns: [
                    {data: 'KODE_PRODUK', type: 'text'},
                    {data: 'NAMA_PRODUK', type: 'text'}
                ], cells: function(row, col, prop) {
                    this.renderer = render_data_master_produk;
                }
            });
            $hot_data_master_produk_intance = $hot_data_master_produk.handsontable('getInstance');
        }
        ;

        function render_data_master_produk(instance, td, row, col, prop, value, cellProperties) {
            $data = $hot_data_master_produk.handsontable('getDataAtRow', row);
            var kode_transaksi = $data.KODE_TRANSAKSI;
            if (kode_transaksi !== null && typeof kode_transaksi !== 'undefined') {
                td.className += ' is-mapping';
            }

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

            if (cellProperties.readOnly === true) {
                td.className += ' readonly';
            }
            ;

            if (cellProperties.align === 'center') {
                td.style.textAlign = 'center';
            }
            ;
            if (cellProperties.align === 'right') {
                td.style.textAlign = 'right';
            }
            ;

            if (cellProperties.class) {
                td.className += ' ' + cellProperties.class;
            }
            ;

            if (cellProperties.backgroundColor) {
                td.style.backgroundColor = cellProperties.backgroundColor;
            }
            ;

            if (prop === 'KODE_PRODUK' || prop === 'NAMA_PRODUK') {
                $(td).css('cursor', 'pointer');
                $(td).on('click', function(event) {
                    var selected = $hot_data_master_produk.handsontable('getSelected');
                    var $data = $hot_data_master_produk.handsontable('getDataAtRow', selected[0]);
                    var $param = {
                        kode_produk: $data.KODE_PRODUK,
                        nama_produk: $data.NAMA_PRODUK
                    };
                    if ($param['kode_produk']) {
                        $hot_data_intance.setDataAtRowProp($kode_mapping['row_selected'], 'KODE_PRODUK', $param['kode_produk'], 'manual');
                        $hot_data_intance.setDataAtRowProp($kode_mapping['row_selected'], 'NAMA_PRODUK', $param['nama_produk'], 'manual');
                        $hot_data_intance.setDataAtRowProp($kode_mapping['row_selected'], 'KODE_STATUS_UBAH', '1', 'manual');
                        check_validasi_tanggal_aktif();
                        $('#modal_master_produk').modal('hide');
                    } else {
                        bootbox.alert('Data tidak valid');
                    }
                    event.stopImmediatePropagation();
                });
            }
        }
        ;

        $(document).on('click', '#input_cari_kode_produk', function() {
            if ($(this).val()) {
                $('#btn_cari_produk').click();
            }
        });

        $(document).on('shown', '#modal_master_produk', function() {
            $hot_data.handsontable('deselectCell');
            $('#input_cari_kode_produk').select2('focus');
            $hot_data_master_produk.handsontable('render');
        });

        $('#form_cari_master_produk').validate({
            submitHandler: function(form) {
                var $data_selected = $hot_data.handsontable('getDataAtRow', $kode_mapping['row_selected']);
                var kode_icd9cm = $data_selected.KODE_ICD9;
                $.ajax({
                    type: 'POST',
                    url: "<?php echo site_url('master/map_produk_icd9cm/load_cari_master_produk') ?>",
                    data: {
                        kode_produk: $('#input_cari_kode_produk').val(),
                        kode_icd9cm: kode_icd9cm
                    },
                    dataType: 'json',
                    error: function(xhr, ajaxOptions, thrownError) {
                        bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
                    },
                    beforeSend: function() {
                        $('#loading').modal('show');
                    },
                    success: function(response) {
                        init_data_master_produk();
                        $hot_data_master_produk_intance.loadData(response['data']);
                        $hot_data_master_produk_intance.selectCell(0, 0);
                    },
                    complete: function() {
                        $('#loading').modal('hide');
                    }
                });
                return false;
            }
        });

        $(document).on('hide', '#modal_master_produk', function() {
            $hot_data_intance.selectCell($kode_mapping['row_selected'], 3);
            clear_form('form_cari_master_produk');
            $('#input_cari_kode_produk').select2('val', '');
            $hot_data_master_produk_intance.loadData([]);
        });




        //javascript modal master icd9cm
        var $hot_data_master_icd9cm_intance;
        var $hot_data_master_icd9cm = $('#content_master_icd9cm');

        init_data_master_icd9cm();

        function init_data_master_icd9cm() {
            if ($hot_data_master_icd9cm_intance) {
                $hot_data_master_icd9cm_intance.destroy();
            }
            ;
            $hot_data_master_icd9cm.html('');
            $hot_data_master_icd9cm.handsontable({
                rowHeaders: true,
                autoWrapRow: true,
                readOnly: true,
                data: [],
                minRows: 0,
                scrollV: true,
                scrollH: false,
                stretchH: 'all',
                fillHandle: false,
                multiSelect: true,
                removeRowPlugin: true,
                currentRowClassName: '',
                manualColumnResize: true,
                enterMoves: function(evt) {
                    if (evt.ctrlKey || evt.altKey) {
                        return {row: 0, col: 0};
                    } else {
                        return {row: 0, col: 1};
                    }
                    ;
                },
                afterChange: function(chg, src) {

                },
                beforeKeyDown: function(event) {
                    if (event.keyCode === 13) {
                        var selected = $hot_data_master_icd9cm.handsontable('getSelected');
                        var prop = $hot_data_master_icd9cm_intance.colToProp(selected[1]);
                        if (prop === 'KODE_ICD9CM' || prop === 'KET_MICD9CM') {
                            var row = selected[0];
                            $data = $hot_data_master_icd9cm.handsontable('getDataAtRow', row);
                            var $param = {
                                kode_icd9cm: $data.KODE_ICD9CM,
                                ket_icd9cm: $data.KET_MICD9CM
                            };
                            if ($param['kode_icd9cm']) {
                                $hot_data_intance.setDataAtRowProp($kode_mapping['row_selected'], 'KODE_ICD9', $param['kode_icd9cm'], 'manual');
                                $hot_data_intance.setDataAtRowProp($kode_mapping['row_selected'], 'KETERANGAN_ICD9', $param['ket_icd9cm'], 'manual');
                                $hot_data_intance.setDataAtRowProp($kode_mapping['row_selected'], 'KODE_STATUS_UBAH', '1', 'manual');
                                check_validasi_tanggal_aktif();
                                $('#modal_master_icd9cm').modal('hide');
                            } else {
                                bootbox.alert('Data tidak valid');
                            }
                        }
                        event.stopImmediatePropagation();
                    }
                },
                enterBeginsEditing: false,
                columnSorting: true,
                height: 200,
                colWidths: [100, 600],
                dataSchema: {
                    KODE_ICD9CM: null,
                    KET_MICD9CM: null,
                    KODE_TRANSAKSI_MAP: null,
                    TANGGAL_AWAL: null,
                    TANGGAL_AKHIR: null
                },
                colHeaders: [
                    'Kode ICD9 CM',
                    'Keterangan ICD9 CM'
                ],
                columns: [
                    {data: 'KODE_ICD9CM', type: 'text'},
                    {data: 'KET_MICD9CM', type: 'text'}
                ], cells: function(row, col, prop) {
                    this.renderer = render_data_master_icd9cm;
                }
            });
            $hot_data_master_icd9cm_intance = $hot_data_master_icd9cm.handsontable('getInstance');
        }
        ;

        function render_data_master_icd9cm(instance, td, row, col, prop, value, cellProperties) {
            $data = $hot_data_master_icd9cm.handsontable('getDataAtRow', row);
            var kode_transaksi = $data.KODE_TRANSAKSI;
            if (kode_transaksi !== null && typeof kode_transaksi !== 'undefined') {
                td.className += ' is-mapping';
            }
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

            if (cellProperties.readOnly === true) {
                td.className += ' readonly';
            }
            ;

            if (cellProperties.align === 'center') {
                td.style.textAlign = 'center';
            }
            ;
            if (cellProperties.align === 'right') {
                td.style.textAlign = 'right';
            }
            ;

            if (cellProperties.class) {
                td.className += ' ' + cellProperties.class;
            }
            ;

            if (cellProperties.backgroundColor) {
                td.style.backgroundColor = cellProperties.backgroundColor;
            }
            ;

            if (prop === 'KODE_ICD9CM' || prop === 'KET_MICD9CM') {
                $(td).css('cursor', 'pointer');
                $(td).on('click', function(event) {
                    var selected = $hot_data_master_icd9cm.handsontable('getSelected');
                    var $data_selected = $hot_data_master_icd9cm.handsontable('getDataAtRow', selected[0]);
                    var $param = {
                        kode_icd9cm: $data_selected.KODE_ICD9CM,
                        ket_icd9cm: $data_selected.KET_MICD9CM
                    };
                    if ($param['kode_icd9cm']) {
                        $hot_data_intance.setDataAtRowProp($kode_mapping['row_selected'], 'KODE_ICD9', $param['kode_icd9cm'], 'manual');
                        $hot_data_intance.setDataAtRowProp($kode_mapping['row_selected'], 'KETERANGAN_ICD9', $param['ket_icd9cm'], 'manual');
                        $hot_data_intance.setDataAtRowProp($kode_mapping['row_selected'], 'KODE_STATUS_UBAH', '1', 'manual');
                        check_validasi_tanggal_aktif();
                        $('#modal_master_icd9cm').modal('hide');
                    }
                    event.stopImmediatePropagation();
                });
            }
        }
        ;

        $(document).on('shown', '#modal_master_icd9cm', function() {
            $hot_data.handsontable('deselectCell');
            $hot_data_master_icd9cm.handsontable('render');
            $('#input_cari_kode_icd9cm').select2('focus');
        });

        $('#form_cari_master_icd9cm').validate({
            submitHandler: function(form) {
                var $data_selected = $hot_data.handsontable('getDataAtRow', $kode_mapping['row_selected']);
                var kode_produk = $data_selected.KODE_PRODUK;
                $.ajax({
                    type: 'POST',
                    url: "<?php echo site_url('master/map_produk_icd9cm/load_cari_master_icd9cm') ?>",
                    data: {
                        kode_icd9cm: $('#input_cari_kode_icd9cm').val(),
                        kode_produk: kode_produk
                    },
                    dataType: 'json',
                    error: function(xhr, ajaxOptions, thrownError) {
                        bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
                    },
                    beforeSend: function() {
                        $('#loading').modal('show');
                    },
                    success: function(response) {
                        init_data_master_icd9cm();
                        $hot_data_master_icd9cm_intance.loadData(response['data']);
                        $hot_data_master_icd9cm_intance.selectCell(0, 0);
                    },
                    complete: function() {
                        $('#loading').modal('hide');
                    }
                });
                return false;
            }
        });

        $(document).on('hide', '#modal_master_icd9cm', function() {
            $hot_data_intance.selectCell($kode_mapping['row_selected'], 1);
            clear_form('form_cari_master_icd9cm');
            $('#input_cari_kode_icd9cm').select2('val', '');
            $hot_data_master_icd9cm_intance.loadData([]);
        });

        $(document).on('click', '#input_cari_kode_icd9cm', function() {
            if ($(this).val()) {
                $('#btn_cari_icd9cm').click();
            }
        });

    });

</script>