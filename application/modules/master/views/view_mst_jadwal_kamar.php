<?php
$optRuang = "";
$ruang = json_decode($ruang);
if (count($ruang) > 1) {
    $optRuang .= '<option value="">...</option>';
}
foreach ($ruang as $key => $value) {
    $optRuang .= '<option value="' . $value->KODE . '">' . $value->NAMA . '</option>';
}
?>

<style>
    div.wrapper{
        background-color: #333;
        color:#FFFFFF;
        margin: 0px;
        text-align: justify;
        width: 100%;
    }
    h4.judul{
        display: inline-block;
        margin: 10px;
        padding: 0px;
        color: #FFFFFF;
    }
    .active-row-handsontable{
        background-color: #e8ffd2 !important ;
        font-style: initial !important;
        color: #0000ff !important;
    }
    #modal_hari{
        margin-left: -13%;
        width: 23%;
    }
</style>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
    </div>
</div>
<div class="row-fluid">
    <span class="blinker right">SETTING JADWAL KAMAR OPERASI</span>
</div>
<br>


<!--part modal hari-->
<div id="modal_hari" class=" modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-header btn-primary">
        <button class="close" type="button" data-dismiss="modal" aria-hidden="true"><i class="icon-remove icon-white"></i></button>
        <h4 id="myModalLabel">DAFTAR HARI</h4>
    </div>
    <div class="modal-body">
        <div class="row-fluid">
            <table id="table_hari" class="table">
                <thead>
                    <tr>
                        <th><label for="cbx_all_hari"><input type="checkbox" id="cbx_all_hari">&nbsp;PILIH</label></th>
                        <th><label>NAMA HARI</label></th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" id="btn_ambil_hari" class="btn btn-warning"><i class="icon-white fa fa-floppy-o"></i>Ambil</button>
        <button class="btn" data-dismiss="modal" aria-hidden="true"><i class="icon-white icon-remove"></i>Tutup</button>
    </div>
</div>


<div class="row-fluid">
    <div class="row-fluid">
        <form id="form_cari" method="POST">
            <legend><h4>FILTER PENCARIAN</h4></legend>
            <div class="input-prepend">
                <span class="add-on" style="margin-top: 0px; width: 80px; height: 15px;">Kamar Operasi</span>
                <select id="slct_kode_ruang" name="slct_kode_ruang" style="height: 25px;" required="">
                    <?php echo $optRuang; ?>
                </select>
            </div>
            <button type="button" id="btn_refresh" class="btn btn-success" style="margin-top: -6px;"><i class="icon-white icon-refresh"></i>Refresh</button>
        </form> 
    </div>
    <div class="row-fluid">
        <div class="span3">
            <div class="row-fluid wrapper">
                <h4 class="judul">MASTER KAMAR</h4>
            </div>
            <div class="row-fluid">
                <div id="content_kamar">
                </div>  
            </div>
        </div>
        <div class="span9">
            <form id="form_jadwal" method="POST">
                <div class="row-fluid wrapper">
                    <div class="span8"><h4 class="judul">SETTING JADWAL</h4></div>
                    <div class="span4">
                        <div style="float: right;" class="btn-group">
                            <button type="button" id="btn_tambah_jadwal" class="btn btn-primary" disabled><i class="icon-white icon-plus"></i>Tambah</button>
                            <button type="submit" id="btn_simpan_jadwal" class="btn btn-success" disabled><i class="icon-white fa fa-floppy-o"></i>Simpan</button>
                            <button type="button" id="btn_batal_jadwal" class="btn btn-danger" disabled><i class="icon-white icon-remove"></i>Batal</button>
                        </div>
                    </div>
                </div>
                <div class="row-fluid">
                    <div id="content_jadwal">
                    </div>  
                </div>
            </form>
        </div>
    </div>
</div>
<br><br>



<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global_pelayanan.js"></script>
<script type="text/javascript">

    var $hot_kamar = $('#content_kamar');
    var $hot_kamar_instance;
    var $hot_jadwal = $('#content_jadwal');
    var $hot_jadwal_instance;

    var kode_kamar_selected = '';
    var nama_kamar_selected = '';
    var global_delete = [];
    var row_jadwal = '';

    $(document).ready(function() {

        init_kamar();
        init_jadwal();
        load_data_kamar('');

        $(document).on('change', '#slct_kode_ruang', function() {
            var kode_ruang = $(this).val();
            load_data_kamar(kode_ruang);
        });

        $(document).on('click', '#btn_refresh', function() {
            clear_form('form_cari');
            disable_form('form_jadwal');
            $hot_kamar_instance.loadData([]);
            $hot_jadwal_instance.loadData([]);
            load_data_kamar('');
        });

        function init_kamar() {
            if ($hot_kamar_instance) {
                $hot_kamar_instance.destroy();
            }
            ;
            $hot_kamar.html('');
            $hot_kamar.handsontable({
                data: [],
                rowHeaders: false,
                readOnly: true,
                autoWrapRow: true,
                minRows: 0,
                scrollH: false,
                minSpareRows: 0,
                fillHandle: false,
                multiSelect: true,
                removeRowPlugin: true,
                currentRowClassName: 'active-row-handsontable',
                manualColumnResize: false,
                contextMenu: true,
                stretchH: 'all',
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
                    return $hot_kamar.width();
                },
                columnSorting: false,
                dataSchema: {
                    KODE: null,
                    NAMA: null
                },
                colHeaders: [
                    'KODE',
                    'NAMA'
                ],
                columns: [
                    {data: 'KODE', type: 'text', readOnly: true},
                    {data: 'NAMA', type: 'text', readOnly: true}
                ],
                cells: function(row, col, prop) {
                    this.renderer = render_kamar;
                }
            });
            $hot_kamar_instance = $hot_kamar.handsontable('getInstance');
        }
        ;

        function render_kamar(instance, td, row, col, prop, value, cellProperties) {
            td.style.color = 'black';
            Handsontable.TextCell.renderer.apply(this, arguments);
            $(td).css('cursor', 'pointer');
            $(td).on('click', function(event) {
                var selected = $hot_kamar.handsontable('getSelected');
                var row = selected[0];
                var data = $hot_kamar.handsontable('getDataAtRow', row);
                var kode = data.KODE;
                var nama = data.NAMA;
                load_jadwal_kamar(kode, nama);
                event.stopImmediatePropagation();
            });
        }
        ;

        function load_data_kamar(kode_ruang) {
            $.ajax({
                type: 'POST',
                url: "<?php echo site_url('master/mst_jadwal_kamar/load_data_kamar') ?>",
                data: {
                    kode_ruang: kode_ruang
                },
                dataType: 'json',
                error: function(xhr, ajaxOptions, thrownError) {
                    bootbox.alert('Kesalahan belum teridentifikasi, silahkan melakukan refresh halaman');
                },
                beforeSend: function() {
                    $('#loading').modal('show');
                    disable_form('form_jadwal');
                },
                success: function(response) {
                    $hot_kamar_instance.loadData(response['data']);
                    if (response['msg']) {
                        bootbox.alert(response['msg']);
                    }
                },
                complete: function() {
                    init_jadwal();
                    $('#loading').modal('hide');
                }
            });
        }

        function load_jadwal_kamar(kode_kamar, nama_kamar) {
            kode_kamar_selected = kode_kamar;
            nama_kamar_selected = nama_kamar;
            $.ajax({
                url: "<?php echo site_url('master/mst_jadwal_kamar/load_jadwal_kamar') ?>",
                type: 'post',
                data: {
                    kode_kamar: kode_kamar
                },
                dataType: 'json',
                beforeSend: function() {
                    $('#loading').modal('show');
                    global_delete = [];
                    row_jadwal = '';
                    enable_form('form_jadwal');
                },
                success: function(response) {
                    $hot_jadwal_instance.loadData(response['data']);
                    if (response['msg']) {
                        bootbox.alert(response['msg']);
                    }
                },
                complete: function() {
                    $('#loading').modal('hide');
                }
            });
        }

        function init_jadwal() {
            if ($hot_jadwal_instance) {
                $hot_jadwal_instance.destroy();
            }

            ;
            $hot_jadwal.html('');
            $hot_jadwal.handsontable({
                data: [],
                rowHeaders: false,
                autoWrapRow: true,
                minRows: 0,
                scrollH: false,
                minSpareRows: 0,
                fillHandle: false,
                multiSelect: true,
                removeRowPlugin: true,
                currentRowClassName: 'active-row',
                manualColumnResize: false,
                contextMenu: true,
                stretchH: 'all',
                enterMoves: function(evt) {
                    if (evt.ctrlKey || evt.altKey) {
                        return {row: 0, col: 0};
                    } else {
                        return {row: 0, col: 1};
                    }
                    ;
                },
                afterChange: function(chg, src) {
                    after_change_jadwal(chg, src);
                },
                enterBeginsEditing: false,
                width: function() {
                    return $hot_jadwal.width();
                },
                columnSorting: false,
                dataSchema: {
                    KODE_TRANSAKSI: null,
                    KODE_KAMAR: null,
                    NAMA_KAMAR: null,
                    TGL_AWAL: null,
                    TGL_AKHIR: null,
                    JAM_MULAI: null,
                    JAM_AKHIR: null,
                    IS_TOLERANSI: '0',
                    IS_AKTIF: '0',
                    TGL_UPDATE: null,
                    USER_UPDATE: null,
                    KODE_HARI: null,
                    NAMA_HARI: null,
                    IS_UBAH: '0',
                    AKSI_HAPUS: null
                },
                colHeaders: [
                    'KODE KAMAR',
                    'NAMA KAMAR',
                    'TANGGAL AWAL',
                    'TANGGAL AKHIR',
                    'JAM MULAI',
                    'JAM AKHIR',
                    'HARI',
                    'TOLERANSI',
                    'AKTIF',
                    'USER ID',
                    ''
                ],
                columns: [
                    {data: 'KODE_KAMAR', type: 'text', readOnly: true},
                    {data: 'NAMA_KAMAR', type: 'text', readOnly: true},
                    {data: 'TGL_AWAL', align: 'center', type: 'date', dateFormat: 'dd-mm-yy'},
                    {data: 'TGL_AKHIR', align: 'center', type: 'date', dateFormat: 'dd-mm-yy'},
                    {data: 'JAM_MULAI', type: 'date', align: 'center', dateFormat: 'hh:ii:ss', hidePicker: true},
                    {data: 'JAM_AKHIR', type: 'date', align: 'center', dateFormat: 'hh:ii:ss', hidePicker: true},
                    {data: 'NAMA_HARI', type: 'text', readOnly: true},
                    {data: 'IS_TOLERANSI', type: 'checkbox', align: 'center', checkedTemplate: '1', uncheckedTemplate: '0'},
                    {data: 'IS_AKTIF', type: 'checkbox', align: 'center', checkedTemplate: '1', uncheckedTemplate: '0'},
                    {data: 'USER_UPDATE', type: 'text', readOnly: true},
                    {data: 'AKSI_HAPUS', type: 'text', readOnly: true}
                ],
                cells: function(row, col, prop) {
                    this.renderer = render_jadwal;
                }
            });
            $hot_jadwal_instance = $hot_jadwal.handsontable('getInstance');
        }
        ;

        function render_jadwal(instance, td, row, col, prop, value, cellProperties) {
            td.style.color = 'black';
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

            if (prop === 'AKSI_HAPUS') {
                var $icon = $('<i></i>');
                $(td).css('cursor', 'pointer');
                $(td).css({
                    textAlign: 'center'
                });
                $icon.addClass("icon-white icon-trash");
                $(td).empty().append($icon);
                $(td).addClass('btn-danger');
                $(td).on('click', function(event) {
                    var selected = $hot_jadwal.handsontable('getSelected');
                    row_jadwal = selected[0];
                    var data = $hot_jadwal.handsontable('getDataAtRow', row_jadwal);
                    var kode_transaksi = data.KODE_TRANSAKSI;
                    if (kode_transaksi) {
                        bootbox.confirm('Data sudah tersimpan di database, apakah Anda yakin ingin menghapus?', function(result) {
                            if (result === true) {
                                global_delete.push(kode_transaksi);
                                $hot_jadwal_instance.alter('remove_row', row_jadwal);
                            }
                        });
                    } else {
                        $hot_jadwal_instance.alter('remove_row', row_jadwal);
                    }
                    event.stopImmediatePropagation();
                });
            }

            if (prop === 'NAMA_HARI') {
                $(td).css('cursor', 'pointer');
                $(td).on('click', function(event) {
                    var selected = $hot_jadwal.handsontable('getSelected');
                    row_jadwal = selected[0];
                    var data = $hot_jadwal.handsontable('getDataAtRow', row_jadwal);
                    var kode_hari = data.KODE_HARI;
                    $('#modal_hari').modal('show');
                    load_data_hari(kode_hari);
                    event.stopImmediatePropagation();
                });
            }
        }
        ;

        function after_change_jadwal(chg, src) {
            if (src === 'edit' || src === 'paste') {
                if (chg) {
                    var row = chg[0][0];
                    var prop = chg[0][1];
                    var data = $hot_jadwal.handsontable('getDataAtRow', row);
                    if (prop === 'TGL_AKHIR' || prop === 'JAM_AKHIR') {
                        var tgl_awal = data.TGL_AWAL + ' ' + data.JAM_MULAI;
                        var tgl_akhir = data.TGL_AKHIR + ' ' + data.JAM_AKHIR;
                        if (valiDate(tgl_awal, tgl_akhir) === false) {
                            $hot_jadwal_instance.setDataAtRowProp(row, 'TGL_AKHIR', '', 'manual');
                            $hot_jadwal_instance.setDataAtRowProp(row, 'JAM_AKHIR', '', 'manual');
                            bootbox.alert('Tanggal akhir harus lebih besar dari tanggal awal');
                        }
                    }
                    $hot_jadwal_instance.setDataAtRowProp(row, 'IS_UBAH', '1', 'manual');
                }
                ;
            }
            ;
        }
        ;

        $(document).on('click', '#btn_tambah_jadwal', function() {
            var arrTglAkhir = $hot_jadwal_instance.getDataAtCol(3);
            var maxTglAkhir = '';
            var idx = 0;
            $.each(arrTglAkhir, function(index, value) {
                if (value) {
                    var tglSelected = parseInt(value.substr(5, 5) + value.substr(3, 2) + value.substr(0, 2));
                    if (idx > tglSelected) {
                        maxTglAkhir = value;
                    }
                    idx = tglSelected;
                }
            });

            $hot_jadwal_instance.alter('insert_row');
            var row = $hot_jadwal_instance.countRows();
            $hot_jadwal_instance.setDataAtRowProp(row - 1, 'TGL_AWAL', maxTglAkhir, 'manual');
            $hot_jadwal_instance.setDataAtRowProp(row - 1, 'KODE_KAMAR', kode_kamar_selected, 'manual');
            $hot_jadwal_instance.setDataAtRowProp(row - 1, 'NAMA_KAMAR', nama_kamar_selected, 'manual');
            $hot_jadwal_instance.setDataAtRowProp(row - 1, 'IS_UBAH', '1', 'manual');
        });

        $(document).on('click', '#btn_batal_jadwal', function() {
            load_jadwal_kamar(kode_kamar_selected, nama_kamar_selected);
        });

        function load_data_hari(kode_hari) {
            $.ajax({
                type: 'POST',
                url: "<?php echo site_url('master/mst_jadwal_kamar/load_data_hari') ?>",
                data: {},
                dataType: 'json',
                error: function(xhr, ajaxOptions, thrownError) {
                    bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
                },
                beforeSend: function() {
                    $('#loading').modal('show');
                },
                success: function(response) {
                    var arr_kode_hari = [];
                    if (kode_hari) {
                        arr_kode_hari = kode_hari.split('|');
                    }

                    var data = '';
                    $.each(response['data'], function(index, value) {
                        var is_class = '';
                        var is_checked = '';
                        if ($.inArray(value.KODE_HARI, arr_kode_hari) !== -1) {
                            is_class = 'success';
                            is_checked = 'checked';
                        }
                        data += '<tr class="' + is_class + '"><td><input type="checkbox" class="cbx_hari" value="' + value.KODE_HARI + '" ' + is_checked + '/></td><td>' + value.NAMA_HARI + '</td></tr>';
                    });

                    $('#table_hari tbody').empty().append(data);
                },
                complete: function() {
                    $('#loading').modal('hide');
                }
            });
        }

        $(document).on('change', '.cbx_hari', function() {
            if ($(this).is(':checked')) {
                $(this).closest("tr").addClass("success");

                var is_all = true;
                $('.cbx_hari').each(function(index, value) {
                    var is_checked = $(this).is(':checked');
                    if (is_checked === false) {
                        is_all = false;
                    }
                });
                if (is_all) {
                    $('#cbx_all_hari').prop('checked', true);
                }
            } else {
                $(this).closest("tr").removeClass("success");
                $('#cbx_all_hari').prop('checked', false);
            }
        });

        $(document).on('change', '#cbx_all_hari', function() {
            if ($(this).is(':checked')) {
                $('#table_hari tbody tr').addClass("success");
                $('#table_hari tbody .cbx_hari').prop('checked', true);
            } else {
                $('#table_hari tbody tr').removeClass("success");
                $('#table_hari tbody .cbx_hari').prop('checked', false);
            }
        });

        $(document).on('click', '#btn_ambil_hari', function() {
            var arr_kode_hari = [];
            var arr_nama_hari = [];
            $('.cbx_hari').each(function(index, value) {
                var is_checked = $(this).is(':checked');
                if (is_checked === true) {
                    arr_kode_hari.push($(this).val());
                    arr_nama_hari.push($(this).parent().parent().find('td:eq(1)').html());
                }
            });

            var kode_hari = '';
            var nama_hari = '';
            $(arr_kode_hari).each(function(index, value) {
                if (index === 0) {
                    kode_hari += value;
                    nama_hari += arr_nama_hari[index];
                } else {
                    kode_hari += '|' + value;
                    nama_hari += ', ' + arr_nama_hari[index];
                }
            });

            $hot_jadwal_instance.setDataAtRowProp(row_jadwal, 'KODE_HARI', kode_hari, 'manual');
            $hot_jadwal_instance.setDataAtRowProp(row_jadwal, 'NAMA_HARI', nama_hari, 'manual');
            $hot_jadwal_instance.setDataAtRowProp(row_jadwal, 'IS_UBAH', '1', 'manual');
            $('#modal_hari').modal('hide');
        });

        $('#form_jadwal').validate({
            submitHandler: function(form) {
                $.ajax({
                    type: "POST",
                    url: "<?php echo site_url('master/mst_jadwal_kamar/save_jadwal_kamar') ?>",
                    data: {
                        data: $hot_jadwal.handsontable('getData'),
                        delete: global_delete
                    },
                    dataType: 'json',
                    beforeSend: function(xhr) {
                        $("#loading").modal('show');
                    },
                    success: function(response) {
                        if (response['sukses'] === true) {
                            load_jadwal_kamar(kode_kamar_selected, nama_kamar_selected);
                        }
                        if (response['msg']) {
                            bootbox.alert(response['msg']);
                        }
                    },
                    complete: function() {
                        $("#loading").modal('hide');
                    }
                });
                return false;
            }
        });

        function valiDate(waktuAwal, waktuAkhir) {
            var tglAwal = waktuAwal.substring(0, 10);
            var jamAwal = waktuAwal.substring(11, 19);
            var arrTglAwal = tglAwal.split('-');
            var numberJamAwal = jamAwal.replace(/\:/g, '');
            var numberTglAwal = arrTglAwal[2] + arrTglAwal[1] + arrTglAwal[0] + numberJamAwal;
            var tglAkhir = waktuAkhir.substring(0, 10);
            var jamAkhir = waktuAkhir.substring(11, 19);
            var arrTglAkhir = tglAkhir.split('-');
            var numberJamAkhir = jamAkhir.replace(/\:/g, '');
            var numberTglAkhir = arrTglAkhir[2] + arrTglAkhir[1] + arrTglAkhir[0] + numberJamAkhir;
            if (numberTglAkhir < numberTglAwal) {
                return false;
            } else {
                return true;
            }
        }

    });




</script>