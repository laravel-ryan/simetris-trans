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
    }
    div.wrapper-judul{
        background-color: #333;
        color: #FFF;
        margin: 0px;
        text-align: justify;
        width: 1250px;
        /*padding: 10px;*/
    }
    h4.judul{
        display: inline-block;
        margin: 10px;
        /*text-align: center;*/
        padding: 0px;
        color: #FFFFFF;
    }
    .mainContent{
        background-color: powderblue   !important;
    }
    .handsontable .hot-current-row{
        background-color: powderblue   !important;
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
    <span class="blinker right">INFORMASI DOKTER SPESIALIS</span>
</div>
<br>


<!--part main -->
<div class="row-fluid well">
    <!-- part filter pencarian -->
    <div class="row-fluid">  
        <div class="span4">
            <legend ><h4>Filter Pencarian</h4></legend>
            <form id="inputFormInfoDokter">
                <table>
                    <tr>
                        <td class="title">Nama SMF</td>
                        <td><select id="inputInfoSmf" name="infoSmf" class="input-large"><?php showDroDownAllSmf(); ?></select></td>
                    </tr>
                    <tr>
                        <td class="title">Nama Dokter</td>
                        <td><input id="inputInfoDokter" name="infoDokter" class="input-large"/></td>
                    </tr>
                </table>
                <br>
                <div class="btn-group" style="margin-left: 35%;">
                    <button type="button" id="inputRefreshInfoDokter" class="btn btn-success"><i class="icon-white icon-refresh"></i>Refresh</button>
                    <button type="submit" id="inputCariInfoDokter" class="btn btn-info"><i class="icon-white icon-search"></i>Cari</button>
                </div>
            </form>
        </div>
    </div>
    <!-- part handsontable -->
    <div class="row-fluid">
<!--        <div class="row-fluid wrapper-judul">
            <div class="span10" >
                <h4 class="judul">INFORMASI DOKTER SPESIALIS</h4>
            </div>
        </div>-->
        <!--<div class="row-fluid">-->
            <div id="inputContentInfoDokter">
            </div>  
        <!--</div>-->
    </div>
    
</div>
<br><br><br><br>

<script type="text/javascript">
    var $hotProdukInstance;
    var $hotProduk = $('#inputContentInfoDokter');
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
            fixedColumnsLeft: 2,
            nativeScrollbars: true,
            enterMoves: function(evt) {
                if (evt.ctrlKey || evt.altKey) {
                    return {row: 0, col: 0};
                } else {
                    return {row: 0, col: 1};
                }
                ;
            },
            enterBeginsEditing: false,
            //height:400,
            //width: 1220,
            //colWidths: [30, 110, 60, 130, 100, 60, 120, 240],
            columnSorting: false,
            dataSchema: {
                kodeInfo: null,
                namaSmf: null,
                namaDokter: null,
                noTelp: null,
                nohp: null,
                alamat: null,
                tempatTugas: null
            },
            colHeaders: [
                'NAMA SMF',
                'NAMA DOKTER',
                'NO. TELP',
                'NO. HP',
                'ALAMAT',
                'TEMPAT TUGAS'
            ],
            columns: [
                {data: 'namaSmf', type: 'text'},
                {data: 'namaDokter', type: 'text'},
                {data: 'noTelp', type: 'text'},
                {data: 'nohp', type: 'text'},
                {data: 'alamat', type: 'text'},
                {data: 'tempatTugas', type: 'text'}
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

    }
    ;

    $(document).on('click', '#inputRefreshInfoDokter', function() {
        $hotProdukInstance.loadData([]);
    });

    $(document).ready(function() {
        initHotProduk();

        $('#inputFormInfoDokter').validate({
            submitHandler: function(form) {
                $.ajax({
                    url: "<?php echo site_url('main/info_dokter_spesialis/loadInfoDokterSpesialis') ?>",
                    type: 'post',
                    data: $('#inputFormInfoDokter').serialize(),
                    dataType: 'json',
                    beforeSend: function() {
                        $("#loading").modal('show');
                    },
                    success: function(response) {
                        initHotProduk();
                        $hotProdukInstance.loadData(response);
                    },
                    complete: function() {
                        $("#loading").modal('hide');
                    }
                });
                return false;
            }
        });
    });


</script>