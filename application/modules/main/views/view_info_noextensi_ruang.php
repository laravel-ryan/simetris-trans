<?php
$success = $this->session->flashdata('success');
$error = $this->session->flashdata('error');

if (!empty($success)) {
    ?>
    <div class="alert alert-success">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo $success; ?>
    </div>
    <?php
}
if (!empty($error)) {
    ?>
    <div class="alert alert-error">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo $error; ?>
    </div>
    <?php
}
?>


<!--part css-->
<style>
    .tanggal{
        width:70px;
        margin-top: 5px;
    }
    .title{
        width:39%;
        color: #000000;
    }
    div.wrapper-judul{
        background-color: #333;
        color:#FFFFFF;
        margin: 0px;
        text-align: justify;
        width: 1145px;
    }
    h4.judul{
        display: inline-block;
        margin: 10px;
        padding: 0px;
        color: #FFFFFF;
    }
    .mainContent{
        background-color: powderblue   !important;
    }
    .handsontable .hot-current-row{
        background-color: powderblue   !important;
    }
    .number{
        background-color: #DCDCDC !important;
    }
    .styleCenter{
        text-align: center !important;
    }
    .level2{
        padding-left: 20px !important;
    }
    .level3{
        padding-left: 30px !important;
    }
    .inActive{
        color: #ff0000 !important;
    }
</style>

<!-- part loading  -->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
    </div>
</div>

<!--part title-->
<div class="row-fluid">
    <span class="blinker right">INFORMASI NO. EXTENSI RUANGAN</span>
</div>
<br>

<div class="span12 alert alert-well">
    <div class="bs-docs-example" style="width:98%;">
        <form id="inputFormNoExtensi" method="POST">
            <div class="row-fluid">
                <div class="span5">
                    <legend><h4>FILTER PENCARIAN</h4></legend>
                    <table>
                        <tr>
                            <td class="title">Nama Unit</td>
                            <td><select id="inputKodeUnit" name="kodeUnit"><?php showDroDownIntalasiHierarchy(); ?></select></td>
                        </tr>
                        <tr>
                            <td class="title">Nama Satuan</td>
                            <td><input type="text" id="inputNamaSatuan" name="namaSatuan"/></td>
                        </tr>
                    </table>
                </div>
            </div>
            <br>
            <div class="row-fluid">
                <div class="btn-group" style="margin-left: 20%">
                    <button type="button" id="inputRefresNoExtensi" class="btn btn-primary"><i class="icon-white icon-refresh"></i>Refresh</button>
                    <button type="submit" id="inputCariNoExtensi" class="btn btn-info"><i class="icon-white icon-search"></i>Cari</button>
                </div>
            </div>
        </form>
        <div class="row-fluid">
            <div class="row-fluid wrapper-judul">
                <h4 class="judul">NO. EXTENSI & NO. TELP RUANG</h4>
            </div>
            <div class="row-fluid">
                <div id="inputContentNoExtensi">
                </div>  
            </div>
            <br><br>
        </div>
        <br><br><br><br>
    </div>
</div>
<br>
<br>

<script type="text/javascript">
    var $hotProdukInstance;
    var $hotProduk = $('#inputContentNoExtensi');

    $(document).ready(function() {
        initHotProduk();
        $('#inputFormNoExtensi').validate({
            submitHandler: function(form) {
                $.ajax({
                    url: "<?php echo site_url('main/info_noextensi_ruang/loadNoExtensiRuangan') ?>",
                    type: 'post',
                    data: $('#inputFormNoExtensi').serialize(),
                    dataType: 'json',
                    beforeSend: function() {
                        $("#loading").modal('show');
                        $hotProdukInstance.loadData([]);
                    },
                    success: function(response) {
                        if (response['valid'] === true && response['dataExtensi'] !== null) {
                            initHotProduk();
                            $hotProdukInstance.loadData(response['dataExtensi']);
                        }
                    },
                    complete: function() {
                        $("#loading").modal('hide');
                    }
                });
                return  false;
            }

        });
    });

    function initHotProduk() {
        if ($hotProdukInstance) {
            $hotProdukInstance.destroy();
        }
        ;
        $hotProduk.html('');
        $hotProduk.handsontable({
            rowHeaders: true,
            autoWrapRow: true,
            readOnly: true,
            data: [],
            minRows: 0,
            scrollV: true,
            stretchH: 'all',
            fillHandle: false,
            multiSelect: true,
            removeRowPlugin: true,
            currentRowClassName: 'hot-current-row',
            manualColumnResize: true,
            enterMoves: function(evt) {
                if (evt.ctrlKey || evt.altKey) {
                    return {row: 0, col: 0};
                } else {
                    return {row: 0, col: 1};
                }
                ;
            },
            enterBeginsEditing: false,
            columnSorting: true,
            height: 500,
            width: 1145,
            dataSchema: {
                kodeUnit: null,
                namaUnit: null,
                kodeJabSat: null,
                namaJabSat: null,
                noext: null,
                notelp: null,
                statusAktif: null,
                kodeStatusAktif: null,
                kodeLevel: null
            },
            colHeaders: [
                'NAMA UNIT',
                'NAMA SATUAN',
                'NO. EXTENSI',
                'NO. TELP',
                'STATUS AKTIF'
            ],
            columns: [
                {data: 'namaUnit', type: 'numeric'},
                {data: 'namaJabSat', type: 'text'},
                {data: 'noext', type: 'text'},
                {data: 'notelp', type: 'text'},
                {data: 'statusAktif', type: 'text', align: 'center'}
            ],
            cells: function(row, col, prop) {
                this.renderer = hotRenderer;
            }
        });
        $hotProdukInstance = $hotProduk.handsontable('getInstance');
    }
    ;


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

        if (cellProperties.readOnly === true) {
            td.className += ' readonly';
        }
        ;

        var dataBaris = $hotProduk.handsontable('getDataAtRow', row);
        var kodeLevel = dataBaris.kodeLevel;
        var kodeStatusAktif = dataBaris.kodeStatusAktif;

        if (prop !== 'noext' && prop !== 'notelp' && prop !== 'statusAktif') {
            if (kodeLevel === '4') {
                td.className += ' level2';
            } else if (kodeLevel === '6') {
                td.className += ' level3';
            }
        }

        if (kodeStatusAktif === '0') {
            td.className += ' inActive';
        }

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

        if (prop === 'no') {
            if (cellProperties.readOnly === true) {
                td.className += ' number';
            }
        }

    }
    ;

    $(document).on('click', '#inputRefresNoExtensi', function() {
        $('#inputKodeUnit').val('');
        $('#inputNamaSatuan').val('');
        $hotProdukInstance.loadData([]);
    });
</script>

