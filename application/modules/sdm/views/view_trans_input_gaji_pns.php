<?php
/**
 * View for Trans Input Gaji PNS
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 24-05-2017  Tri Adi          Initial
 */
?>
<!-- style -->
<style>
    .container{
        width: 85% !important;
    }
    .title{
        width:30%;
        color: #000000;
    }
    title-cari{
        width:40%;
        color: #000000;
    }
    .contentRow1{
        min-height:200px !important;
        max-height:200px !important;
    }
    .tanggal{
        width:60px;
        margin-top: 5px;
    }
    h4.judul{
        display: inline-block;
        margin: 10px;
        padding: 0px;
        color: #FFFFFF;
    }
    div.wrapper-judul{
        background-color: #5bb75b;
        color:#FFFFFF;
        margin: 0px;
        text-align: justify;
        width: 100%;
    }
    .divDate{
        margin-top: -5px!important;
        margin-bottom: 1px!important;
    }
    .handsontable .hot-current-row {
        background-color: #C4EFF2;
    }
    .handsontable .hot-bg-green {
        background-color: #A0F783;
    }
    .handsontable .hot-bg-yellow {
        background-color: #FFFD8F;
    }
    .handsontable .hot-bold {
        font-weight: bold !important;
        color: #40474F !important;
        background-color: #CACACA !important;
    }
    .handsontable .readOnly{
        background-color: #E7E8EF;
    }
    .td-no{
        text-align: center !important; 
    }
    .td-curr{
        text-align: right !important; 
    }
    .modalHapus{
        margin-left: -200px;
        width: 400px;
    }
    .bulan{
        width:80px;
    }
    .tahun{
        width:60px;
    }
    .modalImport{
       width: 850px; 
    }
    .modalCari{
       width: 450px; 
    }
    .divHeight2{
        min-height:250px !important;
    }
</style>

<!-- style bootbox -->
<style>
    .bootbox{
        width: 300px !important;
        margin-left: -150px !important;
    }

    .bootbox .btn{
        height: 16px !important;
        width: 48px !important;
        padding-top: 5px !important;
    }
</style>

<!-- loading -->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
    </div>
</div>

<!-- HTML botton TOP -->
<div class="row-fluid" style="margin-top: -8px;">
    <div class="btn-group">
        <div class="btn-group">
            <button type="button" id="btnTambahInput" class="btn btn-success" <?php echo checkPriviledge('939', 'V'); ?>><i class="icon-plus"></i> Tambah Data Baru</button>
            <button type="button" id="btnListInput" class="btn btn-info" <?php echo checkPriviledge('939', 'V'); ?>><i class="icon-search"></i> Cari Data Gaji</button>
        </div>
    </div>
    <span class="blinker right">TRANSAKSI IMPORT GAJI PNS</span>
</div>

<!-- HTML Main -->
<div>
    <div class="row-fluid" style="margin-top: 3px;">
        <div class="span5 well contentRow1">
            <legend><b>Pencarian Data Gaji PNS</b></legend>
            <div class="row-fluid" style="margin: -5px 0 0 10px;">
                <div class="span12">
                    <input type="hidden" id="inputJmlGaji" value="">
                    <form id="formCariInput">
                        <table width="90%" style="margin-left: 5px">
                            <tr>
                                <td class="title-cari">Satuan kerja</td>
                                <td>
                                    <?php
                                        echo showDropdownSatkerByUnitGroup('class="input-select2 input-xlarge" name="cariSatker" id="cariSatker"><option value="0">Semua</option');
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td>Nama Pegawai</td>
                                <td>
                                    <input type="text" name="cariPegawai" id="cariPegawai" class="input-xlarge">
                                    <input type="hidden" name="cariPegawaiUnit" id="cariPegawaiUnit" >
                                </td>
                            </tr>
                            <tr>
                                <td>Jenis Gaji</td>
                                <td>
                                    <?php
                                        echo form_dropdown('cariJenisGaji', $optionsJenisGaji, '', 'class="input-large" id="cariJenisGaji"');
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td>Periode Gaji</td>
                                <td nowrap>
                                    <?php
                                    echo form_dropdown('cariBlnGaji', $optionsBln, '', 'id="cariBlnGaji" class="bulan"');
                                    echo form_dropdown('cariThnGaji', $optionsThn, '', 'id="cariThnGaji" class="tahun"');
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2" align="right">
                                    <div style="margin-top: 10px;">
                                        <br>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-success" id="btnResetData"><i class="icon-refresh"></i> Reset</button>
                                            <button type="button" class="btn btn-info" id="btnCariData"><i class="icon-search"></i> Cari Data</button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="row-fluid success" style="margin-top: 3px;">
        <div class="span12">
            <div class="row-fluid wrapper-judul">
                <div class="span4">
                    <h4 class="judul">LIST DATA GAJI PNS</h4>
                </div>
                <div class="span8" style="margin-top: 8px; color: #FFFFFF; text-align: right;">
                    <div id="btnCariList" style="float:right;">
                        <div class="btn-group">
                            <input id="inputSearchDetail" title="Cari pegawai berdasarkan nama" type="text" class="input-medium" />
                            <button id="btnSearchDetail" type="button" class="btn btn-info"><i class="icon-search"></i> Cari</button>
                        </div>
                        &nbsp;&nbsp;
                    </div>
                    <div id="btnTambahGroup" style="display: none; float:right;">
                        <div class="btn-group">
                        <?php
                            echo form_dropdown('tambahBlnGaji', $optionsBln, '', 'id="tambahBlnGaji" class="bulan"');
                            echo form_dropdown('tambahThnGaji', $optionsThn, '', 'id="tambahThnGaji" class="tahun"');
                        ?>
                            <button type="button" class="btn btn-info" id="btnExportTemplate"><i class="icon-download"></i> Export Template</button>
                        </div>
                        &nbsp;&nbsp;
                        <div class="btn-group">
                            <button type="button" class="btn btn-inverse" id="btnImportTemplate"><i class="icon-white icon-upload"></i> Import Template</button>
                            <button type="button" class="btn btn-primary" id="btnSimpanTemplate"><i class="icon-white icon-edit"></i> <span >Simpan</span></button>
                        </div>
                        &nbsp;&nbsp;
                    </div>
                    <div id="btnCariGroup" style="float:right;">
                        <div class="btn-group">
                            <button type="button" class="btn btn-danger" id="btnHapusInput" disabled><i class="icon-white icon-remove"></i> Hapus </button>
                            <button type="button" class="btn btn-primary" id="btnSimpanInput" disabled><i class="icon-white icon-upload"></i> <span>Simpan</span></button>
                        </div>
                        &nbsp;&nbsp;
                    </div>
                </div>
            </div>
            <div class="" id="dataDetailTrans"></div>
        </div>
    </div>
</div>

<!-- Modal Import File -->
<div id="modalImportTransaksi" class="modal hide fade modalImport" data-backdrop="static" data-keyboard="false" role="dialog" aria-labelledby="importModalLabel" aria-hidden="true">
    <?php $this->load->view('sdm/modal/modal_import_data_input_gaji'); ?>
</div>

<!-- Modal Cari Data Pegawai -->
<div id="modalCariPegawai" class="modal hide fade modalCari" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="cariModalLabel" aria-hidden="true">
    <?php $this->load->view('sdm/modal/modal_data_peg'); ?>
</div>

<!-- Loading Progress Bar -->
<div id="loading_progress" class="modal progress progress-success progress-striped active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="bar" id="persen_progress" style="width:1%;"><b>0%</b></div>
    <div style="margin-top: 20px;">
        <span id="notif_progress" class="label label-success">Data sedang diproses..</span> 
    </div>
</div>


<!-- JS download -->
<script type="text/javascript" src="<?php echo base_url('assets/js/global/jquery.fileDownload.js') ?>"></script>

<!-- JS General -->
<script>
    /*
     * <p>Fungsi konversi string ke number</p>
     */
    function toNumber(val) {
        var valueTmp = val.replace(/\./g, '');
        valueTmp = valueTmp.replace(',', '.');
        return new Number(valueTmp);
    }

    /*
     * <p>Fungsi konversi number(xxx.xx) ke string(xxx,xx)</p>
     */
    function toChar(val) {
        var valueTmp = val + "";
        valueTmp = valueTmp.replace(/\./g, ',');
        return valueTmp;
    }

    /*
     * <p>Fungsi format desimal (xx.xxx)</p>
     */
    function formatNo(val) {
        var format = val + "";
        if (format.indexOf('.') < 0) {
            format = val.toFixed(2);
            format = format.replace('.', ',');
        } else {
            format = format.replace('.', ',');
        }
        format = format.replace(/(\d)(?=(\d{3})+\,)/g, "$1.");
        return format = format.substring(0, format.indexOf(','));
    }
    
</script>

<!-- JS button Top -->
<script>
    /*
     * btn tambah
     */
    $(document).on('click', '#btnTambahInput', function () {
        clearFormCari();
        disableFormCari();
        $('#btnTambahGroup').show();
        $('#btnCariGroup').hide();
        $('#checkAllData').prop('checked', false);
        isEditDetail = false;
        initDetailTrans();
        hotDetailTransInstance.loadData([]);
        tempDataDetail = [];
    });

    /*
     * btn list
     */
    $(document).on('click', '#btnListInput', function () {
        clearFormCari();
        enableFormCari();
        disableForm();
        $('#btnCariGroup').show();
        $('#btnTambahGroup').hide();
        $('#checkAllData').prop('checked', false);
        isEditDetail = false;
        initDetailTrans();
        hotDetailTransInstance.loadData([]);
        tempDataDetail = [];
    });

</script>

<!--JS Pencarian -->
<script type="text/javascript">
    /*
     * menyimpan status rekap baru yang baru saja dibuat
     * dan belum pernah load data rekap lain 
     * dan refresh halaman
     * akan bernilai true jika tambah rekap baru
     * dan bernilai false jika ambil list rekap/refresh halaman
     * @type Boolean
     */
    var globalStatusBaru = false;
    $(document).ready(function () {
        $('.divTanggal').datetimepicker({
            language: 'pt-BR',
            pickTime: false,
            autoclose: true,
            endDate: new Date()
        });
        $(document).on('focus', '.classTgl', function () {
            $(this).mask("99-99-9999");
        });
        
        $('.input-select2').select2();
        clearFormCari();
        enableFormCari();
        clearForm();
        disableForm();
        
        $("#cariPegawai").select2({
            placeholder: 'Semua',
            minimumInputLength: 3,
            ajax: {
                url: "<?php echo site_url('keuangan/lap_rekap_remun/loadMstPegawai'); ?>",
                dataType: 'json',
                type: 'post',
                data: function (params) {
                    return {
                        nama: params,
                        unit: $('#cariPegawaiUnit').val()
                    };
                },
                results: function (data) {
                    return {results: data};
                }
            }
        });
        
    });
    
    /*
     *  notClearDetail = status hapus data detail rekap (defaultnya dihapus)
     * @param {type} notClearDetail
     * @returns {undefined}
     */
    function clearForm() {
        $('#inputJmlGaji').val('0');
        isEditDetail = false;
        initDetailTrans();
        hotDetailTransInstance.loadData([]);
        tempDataDetail = [];
    }

    function disableForm() {
        $('#btnSimpanInput').prop('disabled', true);
        $('#btnHapusInput').prop('disabled', true);
    }

    function enableForm() {
        if ('<?php echo checkPriviledge('939', 'A'); ?>' === '') {
            $('#btnSimpanInput').prop('disabled', false);
        }
        if ('<?php echo checkPriviledge('939', 'D'); ?>' === '') {
            $('#btnHapusInput').prop('disabled', false);
        }
    }

    /** Clear Form. */
    function clearFormCari() {
        $('#cariSatker').select2('val','0');
        $('#cariPegawaiUnit').val('');
        $('#cariPegawai').val('');
        $('#cariPegawai').select2('val','');
        $('#cariJenisGaji').val('<?php echo JENIS_REKAP_REGULER; ?>');
        $('#cariBlnGaji').val($('#cariBlnGaji option:first').val());
        $('#cariThnGaji').val($('#cariThnGaji option:first').val());
        
        $('#inputSearchDetail').val('');
    }

    function disableFormCari() {
        $('#cariSatker').select2('enable', false);
        $('#cariPegawai').select2('enable', false);
        $('#cariJenisGaji').prop('disabled', true);
        $('#cariBlnGaji').prop('disabled', true);
        $('#cariThnGaji').prop('disabled', true);
        $('#btnCariData').prop('disabled', true);
        $('#btnResetData').prop('disabled', true);
    }

    function enableFormCari() {
        $('#cariSatker').select2('enable', true);
        $('#cariPegawai').select2('enable', true);
        $('#cariJenisGaji').prop('disabled', false);
        $('#cariBlnGaji').prop('disabled', false);
        $('#cariThnGaji').prop('disabled', false);
        $('#btnCariData').prop('disabled', false);
        $('#btnResetData').prop('disabled', false);
    }

    /*
     * perubahan satker
     */
    $(document).on('change', '#cariSatker', function() {
        var kode = $(this).val();
        $.ajax({
            type: 'POST',
            url: "<?php echo site_url('sdm/trans_input_gaji_pns/options_pegawai_by_satker') ?>",
            data: {kode: kode},
            beforeSend: function() {
                $("#loading").modal('show');
                $('#cariPegawai').val('');
                $('#cariPegawai').select2('val','');
            },
            error: function(xhr, status) {
                $("#loading").modal('hide');
                bootbox.alert("Terjadi kesalahan saat request data, Harap Hubungi INSTI");
            },
            success: function(resp) {
                $("#loading").modal('hide');
                $('#cariPegawaiUnit').val(kode);
            }
        });
    });
    
    /*
     * btn cari
     */
    $(document).on('click', '#btnCariData', function () {
        clearForm();
        initDetailTrans();
        hotDetailTransInstance.loadData([]);
        $('#checkAllData').prop('checked', false);
        $('#checkAllData').prop('disabled', true);
        $.ajax({
            type: 'POST',
            url: "<?php echo site_url('sdm/trans_input_gaji_pns/getDataInput') ?>",
            data: $('#formCariInput').serialize(),
            dataType: 'json',
            timeout: 300000,
            beforeSend: function () {
                $("#loading").modal('show');
                disableForm();
            },
            error: function (xhr, status) {
                $("#loading").modal('hide');
                bootbox.alert("Terjadi kesalahan sistem saat request data, Harap Hubungi INSTI");
            },
            success: function (resp) {
                $("#loading").modal('hide');
                if (resp['data'] !== null) {
                    isEditDetail = false;
                    isHapusDetail = false;
                    hotDetailTransInstance.loadData(resp['data']);
                    hotDetailTrans.handsontable('render');
                    globalStatusBaru = false;
                    hitungTotalGaji();
                    
                    var isEnabled = 0;
                    for (var i=0;i<resp['data'].length;i++) {
                        tempDataDetail.push(resp['data'][i]['NAMA_PEG']);
                        if (resp['data'][i]['IS_EDIT'] === '1') {
                            isEnabled = 1;
                        }
                    }
                    if (isEnabled === 1) {
                        enableForm();
                    }
                } else {
                    if (!(isEditDetail || isHapusDetail)) {
                        bootbox.alert(resp['message']);
                    }
                    isEditDetail = false;
                    isHapusDetail = false;
                }
            }
        });
    });

    /*
     * btn reset
     */
    $(document).on('click', '#btnResetData', function () {
        clearFormCari();
        enableFormCari();
    });

    /* 
     * <p>Fungsi klik tombol cari pegawai</p> 
     */
    var tempDataDetail = [];
    var tempIdxDataDetail = -1;
    var tempSearchDetail = '';
    $(document).on('click', '#btnSearchDetail', function() {
        var len = tempDataDetail.length;
        var src = $('#inputSearchDetail').val().toLowerCase();
        if (src !== tempSearchDetail) {
            tempIdxDataDetail = -1;
            tempSearchDetail = src;
        }
        
        if (len === 0) {
            bootbox.alert('Harap mencari data gaji pegawai terlebih dahulu.');
        } else if (src !== '') {
            src = src.replace(/\./g, '');
            var ketemu = false;
            var nama= '';
            var idx = -1, i = 0;
            while (!ketemu && i < len) {
                nama = tempDataDetail[i].toLowerCase();
                if ( nama.search(src) >= 0 && i > tempIdxDataDetail ) {
                    ketemu = true;
                    idx = i;
                }
                i++;
            }
            
            if (!ketemu) {
                bootbox.alert('Data tidak ditemukan.');
                tempIdxDataDetail = -1;
            } else {
                hotDetailTrans.handsontable("selectCell", idx, 3);
                tempIdxDataDetail = idx;
            }
        }
    });

    /* 
     * <p>Fungsi klik enter pada input cari pegawai</p> 
     */
    $('#inputSearchDetail').keyup(function(event) {
        if (event.keyCode === 13) {
            $('#btnSearchDetail').click();
        }
    });
    
</script>

<!-- JS HOT Detail Transaksi -->
<script>
    var hotDetailTransInstance;
    var hotDetailTrans = $('#dataDetailTrans');
    var isEditDetail = false;
    var isHapusDetail = false;
    $(document).ready(function () {
        initDetailTrans();
        // If Header Checked, then check all data. 
        $(document).on('change', '#checkAllData', function (event) {
            var state = 0;
            var isEdit = 0;
            if ($(this).is(':checked')) {
                state = 1;
            }
            if (hotDetailTransInstance) {
                $.each(hotDetailTransInstance.getData(), function (index, val) {
                    isEdit = parseInt(val.IS_EDIT);
                    if (isEdit === 1 &&(isEditDetail || isHapusDetail || !val.ID_TRANS)) { //transfer hanya bisa diubah saat edit
                        val.IS_INPUT = state;
                    }
                });
                $('#checkAllData').prop('checked',(state===1?true:false));
            }
            
            isAllChecked();
            hitungTotalGaji();
            event.preventDefault();
        });
    });

    /** Set Report. */
    function initDetailTrans() {
        if (hotDetailTransInstance) {
            hotDetailTransInstance.destroy();
        }
        hotDetailTrans.html('');
        hotDetailTrans.handsontable({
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
            currentRowClassName: 'hot-current-row',
            manualColumnResize: false,
            enterMoves: function (evt) {
                if (evt.ctrlKey || evt.altKey) {
                    return {row: 1, col: 0};
                } else {
                    return {row: 1, col: 0};
                }
            },
            enterBeginsEditing: false,
            columnSorting: false,
            height: 280,
            width: function () {
                return hotDetailTrans.width();
            },
            dataSchema: {
                IS_INPUT: 0,
                JENIS_PAYROLL: null,
                BULAN_PAYROLL: null,
                BULAN_PAYROLL_KODE: null,
                STATUS_PEG: null,
                STATUS_PEG_KODE: null,
                KODE_KAWIN: null,
                KODE_PEG: null,
                NIP: null,
                NAMA_PEG: null,
                NO_NPWP: null,
                HANDKEY: null,
                GAPOK: null,
                TUNJ_ISTRI: null,
                TUNJ_ANAK: null,
                GAJI_BRUTO: null,
                TUNJ_PNS: null,
                TUNJ_STRUKTURAL: null,
                TUNJ_FUNGSIONAL: null,
                TUNJ_DAERAH: null,
                TUNJ_PENCIL: null,
                TUNJ_LAIN: null,
                TUNJ_KOMPEN: null,
                PEMBULATAN: null,
                TUNJ_BERAS: null,
                TUNJ_PPH: null,
                TUNJ_BPJS_TK: null,
                TUNJ_BPJS_KES: null,
                BIAYA_JAB: null,
                IURAN_PENSIUN: null,
                POT_PPH_GAPOK: null,
                POT_PPH_PEMERINTAH: null,
                POT_BPJS_KES: null,
                POT_BPJS_TK: null,
                POT_BPJS_KK: null,
                POT_PFK_BULAN: null,
                POT_PFK2: null,
                POT_SWRUM: null,
                POT_KELBTJ: null,
                POT_LAIN: null,
                POT_TABRUM: null,
                GAJI_NETTO: null,
                KODE_GOL: null,
                KODE_SANDI: null,
                MASA_KERJA: null,
                IS_EDIT: null,
                IS_UBAH: null,
                IS_UPDATE: null,
                ID_TRANS: null
            },
            colHeaders: [
                '<input type="checkbox" class="checker" id="checkAllData"> All',
                'Bulan Payroll',
                '<?=strtoupper(LABEL_NIP)?>',
                'Nama Pegawai',
                'Kode Pegawai',
                'Status',
                'Kode Golongan',
                'Gaji Pokok',
                'Tunj. Istri',
                'Tunj. Anak',
                'Gaji Bruto',
                'Tunj. PNS',
                'Tunj. Struktural',
                'Tunj. Fungsional',
                'Tunj. Daerah',
                'Tunj. Pena',
                'Tunj. Lain',
                'Tunj. Kompensasi',
                'Pembulatan',
                'Tunj. Beras',
                'Tunj. PPh',
                'Pot. PFK Bulan',
                'Pot. PFK2',
                'Pot. PFK10',
                'Pot. PPh',
                'Pot. SWRUM',
                'Pot. KELBTJ',
                'Pot. Lain',
                'Pot. TABRUM',
                'Gaji Bersih',
                'Kode Sandi',
                'Kode Kawin',
                'Tunj. BPJS',
                'Biaya Jabatan',
                'Iuran Pensiun',
                'Pot. BPJS'
            ],
            columns: [
                {data: 'IS_INPUT', type: 'checkbox', align: 'center', readOnly: false, checkedTemplate: 1, uncheckedTemplate: 0},
                {data: 'BULAN_PAYROLL', type: 'text', align: 'left', readOnly: true},
                {data: 'NIP', type: 'text', align: 'left', readOnly: true},
                {data: 'NAMA_PEG', type: 'text', align: 'left', readOnly: true},
                {data: 'KODE_PEG', type: 'text', align: 'center', readOnly: true},
                {data: 'STATUS_PEG', type: 'text', align: 'center', readOnly: true},
                {data: 'KODE_GOL', type: 'text', align: 'center', readOnly: true},
                {data: 'GAPOK', type: 'text', align: 'right', readOnly: false},
                {data: 'TUNJ_ISTRI', type: 'text', align: 'right', readOnly: false},
                {data: 'TUNJ_ANAK', type: 'text', align: 'right', readOnly: false},
                {data: 'GAJI_BRUTO', type: 'text', align: 'right', readOnly: true},
                {data: 'TUNJ_PNS', type: 'text', align: 'right', readOnly: false},
                {data: 'TUNJ_STRUKTURAL', type: 'text', align: 'right', readOnly: false},
                {data: 'TUNJ_FUNGSIONAL', type: 'text', align: 'right', readOnly: false},
                {data: 'TUNJ_DAERAH', type: 'text', align: 'right', readOnly: false},
                {data: 'TUNJ_PENCIL', type: 'text', align: 'right', readOnly: false},
                {data: 'TUNJ_LAIN', type: 'text', align: 'right', readOnly: false},
                {data: 'TUNJ_KOMPEN', type: 'text', align: 'right', readOnly: false},
                {data: 'PEMBULATAN', type: 'text', align: 'right', readOnly: false},
                {data: 'TUNJ_BERAS', type: 'text', align: 'right', readOnly: false},
                {data: 'TUNJ_PPH', type: 'text', align: 'right', readOnly: false},
                {data: 'POT_PFK_BULAN', type: 'text', align: 'right', readOnly: false},
                {data: 'POT_PFK2', type: 'text', align: 'right', readOnly: false},
                {data: 'POT_PPH_GAPOK', type: 'text', align: 'right', readOnly: false},
                {data: 'POT_PPH_PEMERINTAH', type: 'text', align: 'right', readOnly: false},
                {data: 'POT_SWRUM', type: 'text', align: 'right', readOnly: false},
                {data: 'POT_KELBTJ', type: 'text', align: 'right', readOnly: false},
                {data: 'POT_LAIN', type: 'text', align: 'right', readOnly: false},
                {data: 'POT_TABRUM', type: 'text', align: 'right', readOnly: false},
                {data: 'GAJI_NETTO', type: 'text', align: 'right', readOnly: false},
                {data: 'KODE_SANDI', type: 'text', align: 'center', readOnly: true},
                {data: 'KODE_KAWIN', type: 'text', align: 'center', readOnly: true},
                {data: 'TUNJ_BPJS_KES', type: 'text', align: 'right', readOnly: false},
                {data: 'BIAYA_JAB', type: 'text', align: 'right', readOnly: false},
                {data: 'IURAN_PENSIUN', type: 'text', align: 'right', readOnly: false},
                {data: 'POT_BPJS_KES', type: 'text', align: 'right', readOnly: false}
            ],
            cells: function (row, col, prop) {
                this.renderer = hotRenderer;
            },
            afterChange: function (chg, src) {
                hotAfterChange(chg, src);
            }
        });
        hotDetailTransInstance = hotDetailTrans.handsontable('getInstance');
    }

    /** Format render. */
    function hotRenderer(instance, td, row, col, prop, value, cellProperties) {
        var currentRowData = instance.getDataAtRow(row);
        var isInput = parseInt(currentRowData.IS_INPUT);
        var isEdit = parseInt(currentRowData.IS_EDIT);
        var sudahInput = currentRowData.ID_TRANS;
        var tot = currentRowData.KODE_GOL;
        var addClass = '';
        if (tot === 'TOTAL') {
            addClass = ' hot-bold';
        } else if (isInput === 1) {
            if (sudahInput) {//sudah diinputkan
                addClass = ' hot-bg-green';
            } else {
                addClass = ' hot-bg-yellow';
            }
        }
        td.className += addClass;
        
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

        if (prop === 'IS_INPUT') {
            if ((isEditDetail || isHapusDetail) && isEdit === 1) { //hanya bisa diubah saat klik edit & row bisa diedit
                cellProperties.readOnly = false;
            } else {
                cellProperties.readOnly = true;
            }
        } else if (prop !== 'BULAN_PAYROLL' && prop !== 'NIP' && prop !== 'NAMA_PEG' && prop !== 'KODE_PEG' 
                && prop !== 'STATUS_PEG' && prop !== 'KODE_GOL' && prop !== 'GAJI_BRUTO') {
            if (isEditDetail && isEdit === 1) { //hanya bisa diubah saat klik edit & row bisa diedit
                cellProperties.readOnly = false;
            } else {
                cellProperties.readOnly = true;
            }
        }

        if (cellProperties.readOnly === true) {
            td.className += ' readonly';
        }

        if (cellProperties.align === 'center') {
            td.style.textAlign = 'center';
        }

        if (cellProperties.align === 'right') {
            td.style.textAlign = 'right';
        }

        if (cellProperties.class) {
            td.className += ' ' + cellProperties.class;
        }

        if (cellProperties.backgroundColor) {
            td.style.backgroundColor = cellProperties.backgroundColor;
        }

    }

    //aksi setelah perubahan data cell
    function hotAfterChange(chg, src) {
        if (src === 'edit') {
            if (chg[0][2] !== chg[0][3]) {
                hotDetailTransInstance.setDataAtRowProp(chg[0][0], 'IS_UBAH', 1, 'manual');
                if (chg[0][1] === 'IS_INPUT') {
                    hotDetailTransInstance.setDataAtRowProp(chg[0][0], 'IS_INPUT', chg[0][3], 'manual');
                } else if (chg[0][1] === 'GAPOK' || chg[0][1] === 'TUNJ_ISTRI' || chg[0][1] === 'TUNJ_ANAK') {
                    var gapok = toNumber(hotDetailTransInstance.getDataAtRowProp(chg[0][0], 'GAPOK'));
                    var tunjIstri = toNumber(hotDetailTransInstance.getDataAtRowProp(chg[0][0], 'TUNJ_ISTRI'));
                    var tunjAnak = toNumber(hotDetailTransInstance.getDataAtRowProp(chg[0][0], 'TUNJ_ANAK'));
                    var bruto = gapok + tunjIstri + tunjAnak;
                    hotDetailTransInstance.setDataAtRowProp(chg[0][0], 'GAJI_BRUTO', toChar(bruto), 'manual');
                    if (chg[0][3] === '') {
                        hotDetailTransInstance.setDataAtRowProp(chg[0][0], chg[0][1], '0', 'manual');
                    }
                    hotDetailTransInstance.setDataAtRowProp(chg[0][0], 'IS_INPUT', 1, 'manual');
                } else if (chg[0][1] !== 'BULAN_PAYROLL' && chg[0][1] !== 'NIP' && chg[0][1] !== 'NAMA_PEG' && chg[0][1] !== 'KODE_PEG' 
                        && chg[0][1] !== 'STATUS_PEG' && chg[0][1] !== 'KODE_GOL' && chg[0][1] !== 'GAJI_BRUTO') {
                    if (chg[0][3] === '') {
                        hotDetailTransInstance.setDataAtRowProp(chg[0][0], chg[0][1], '0', 'manual');
                    }
                    hotDetailTransInstance.setDataAtRowProp(chg[0][0], 'IS_INPUT', 1, 'manual');
                }
                
                isAllChecked();
                hitungTotalGaji();
            }

            // fix bad value on checkbox delete/backspace
            $cellmeta = hotDetailTransInstance.getCellMeta(chg[0][0], hotDetailTransInstance.propToCol(chg[0][1]));
            if (typeof $cellmeta.checkedTemplate !== 'undefined') {
                if (chg[0][3] === '') {
                    hotDetailTransInstance.setDataAtRowProp(chg[0][0], chg[0][1], $cellmeta.uncheckedTemplate, 'on_empty');
                }
            }
        } else if (src === 'paste') {
            if (chg[0][2] !== chg[0][3]) {
                if (chg[0][1] !== 'BULAN_PAYROLL' && chg[0][1] !== 'NIP' && chg[0][1] !== 'NAMA_PEG' && chg[0][1] !== 'KODE_PEG' 
                        && chg[0][1] !== 'STATUS_PEG' && chg[0][1] !== 'KODE_GOL' && chg[0][1] !== 'GAJI_BRUTO' && chg[0][1] !== 'IS_INPUT') {
                    hotDetailTransInstance.setDataAtRowProp(chg[0][0], 'IS_UBAH', 1, 'manual');
                    hotDetailTransInstance.setDataAtRowProp(chg[0][0], 'IS_INPUT', 1, 'manual');
                }
                
                isAllChecked();
                hitungTotalGaji();
            }
        }
    }

    /** Set Checked All = True, if all data checked. */
    function isAllChecked() {
        var status = false;
        var numRows = hotDetailTrans.handsontable('countRows')-1;
        var selectedCount = 0;
        if (hotDetailTransInstance) {
            $.each(hotDetailTransInstance.getData(), function (index, val) {
                if (parseInt(val.IS_INPUT) === 1) {
                    selectedCount++;
                }
            });
        }
        
        if (selectedCount >= numRows) {
            status = true;
        }
        
        hotDetailTrans.handsontable('render');
        $('#checkAllData').prop('checked', status);
        
        return status;
    }

    /** hitung rekap */
    function hitungTotalGaji() {
        var jumlahPilih = 0;
        if (hotDetailTransInstance) {
            $.each(hotDetailTransInstance.getData(), function (index, val) {
                if (parseInt(val.IS_INPUT) === 1) {
                    jumlahPilih++;
                }
            });
        }
        $('#inputJmlGaji').val(jumlahPilih + '');
    }

    /** tambah row HOT */
    function addRow(data) {
        var arrData = hotDetailTrans.handsontable('getData');
        for (var i=0;i<data.length;i++) {
            tempDataDetail.push(data[i]['NAMA_PEG']);
            arrData.push(data[i]);
        }
        
        hotDetailTransInstance.loadData([]);
        hotDetailTransInstance.loadData(arrData);
        hotDetailTrans.handsontable('render');
    }

</script>

<!-- JS button aksi -->
<script>
    /*
     * btn export template input
     */
    $(document).on('click', '#btnExportTemplate', function() {
        var bulan = $('#tambahBlnGaji option:selected').val();
        var tahun = $('#tambahThnGaji option:selected').val();
        if (bulan.length && tahun.length) {
            var urldownload = "<?php echo site_url('sdm/trans_input_gaji_pns/exportXlsx'); ?>";
            urldownload += '/' + bulan;
            urldownload += '/' + tahun;
            $.fileDownload(urldownload, {
                preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu ...</p>",
                failCallback: function (responseHtml, url) {
                    bootbox.alert(responseHtml);
                }
            });
            return false;
        } else {
            bootbox.alert("Silahkan lakukan pencarian tambah rekap terlebih dahulu");
        }
    });

    /*
     * btn import template input
     */
    $(document).on('click', '#btnImportTemplate', function () {
        $('#btnUpdStat').show();
        $('#btnUpdNip').hide();
        $('#btnUpdNip').prop('disabled',true);
        $('#txtUpdNip').show();
        $('#modalImportTransaksi').modal('show');
    });

    /*
     * simpan rekap
     */
    $(document).on('click', '#btnSimpanInput', function () {
        if ($('#inputJmlGaji').val() === '0') {
            bootbox.alert('Mohon pilih data terlebih dahulu.');
        } else {
            if (isHapusDetail) {
                bootbox.confirm("Anda akan menghapus data gaji " + $('#inputJmlGaji').val() + " pegawai.<br>Lanjutkan?", function (confirm) {
                    if (confirm) {
                        simpanData();
                    } else {}
                });
            } else {
                simpanData();
            }
        }
    });
    
    $(document).on('click', '#btnSimpanTemplate', function () {
        if ($('#inputJmlGaji').val() === '0') {
            bootbox.alert('Mohon pilih data terlebih dahulu.');
        } else {
            simpanData();
        }
    });
    
    var countAll = 0;
    var persen = 0;
    var countPerPost = 100;
    function simpanData() {
        $("#loading").modal('show');
        var detInput = [];
        if ($('#checkAllData').is(':checked')) {
            detInput = hotDetailTransInstance.getData();
        } else {
            $.each(hotDetailTransInstance.getData(), function (index, val) {
                if (parseInt(val.IS_INPUT) === 1) {
                    detInput.push(val);
                }
            });
        }
            
        countAll = detInput.length;
        if (countAll > 0) {
            currPost = 0;
            persen = Math.floor(100 / Math.ceil(Math.ceil(countAll / 100) * 100 / countPerPost));
            kirimData(detInput);
        } else {
            bootbox.alert('Tidak ada data remun');
            $("#loading").modal('hide');
        }
    }
    
    var currPost = 0;
    var currPersen = 0;
    function kirimData(dataInput) {
        
        var startRow = currPost;
        var isEnd = false;
        var endRow = (startRow + countPerPost);
        if (endRow >= countAll) {
            endRow = countAll;
            isEnd = true;
        }
        var dataPost = dataInput.slice(startRow, endRow);
        currPost = endRow;
        currPersen += persen;

        $.ajax({
            type: 'POST',
            url: "<?php echo site_url('sdm/trans_input_gaji_pns/simpanData'); ?>",
            data: {
                detailInput: dataPost,
                statusBaru: globalStatusBaru,
                statusHapus: isHapusDetail
            },
            dataType: 'json',
            timeout: 300000,
            beforeSend: function () {
                $('#persen_progress').css("width", "" + currPersen.toString() + "%");
                $('#persen_progress').html('<b>' + currPersen + '%</b>');
                $('#notif_progress').html('Proses ' + currPost + ' dari ' + countAll + ' data ...');
                $('#loading_progress').modal('show');
            },
            error: function (xhr, status) {
                $("#loading").modal('hide');
                $("#loading_progress").modal('hide');
                if (status === 'timeout') {
                    bootbox.alert("Proses menyimpan data lebih lama dari biasanya. Harap hubungi INSTI.");
                } else {
                    bootbox.alert("Terjadi kesalahan sistem saat menyimpan data. Harap hubungi INSTI.");
                }
            },
            success: function (resp) {
                
                if (isEnd) {
                    $("#loading").modal('hide');
                    $("#loading_progress").modal('hide');
                    if (resp['status'] === true) {
                        if (isEditDetail === true || isHapusDetail === true) {
                            $('#btnCariData').click();
                        }
                        isEditDetail = false;
                        isHapusDetail = false;
                        hotDetailTrans.handsontable('render');
                    }
                    bootbox.alert(resp['message']);
                    detInput = [];
                    currPersen = 0;
                    currPost = 0;
                    $('#btnSimpanTemplate').prop('disabled',true);
                } else {
                    kirimData(dataInput);
                    $('#persen_progress').css("width", "" + currPersen.toString() + "%");
                    $('#persen_progress').html('<b>' + currPersen + '%</b>');
                    $('#notif_progress').html('Proses ' + currPost + ' dari ' + countAll + ' data ...');
                }
                
            }
        });
    }

    /*
     * btn ubah
     */
    $(document).on('click', '#btnUbahInput', function () {
        isEditDetail = true;
        isHapusDetail = false;
        hotDetailTrans.handsontable('render');
    });

    /*
     * btn hapus
     */
    $(document).on('click', '#btnHapusInput', function () {
        isEditDetail = false;
        isHapusDetail = true;
        hotDetailTrans.handsontable('render');
        $('#checkAllData').prop('disabled', false);
    });

</script>

<!--fungsi upload-->
<script type="text/javascript">

    var table_file_template;

    $(document).ready(function() {

        $("#formUploadTemplate").on('submit', (function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: "<?php echo site_url('sdm/trans_input_gaji_pns/uploadFileTemplateXslx') ?>",
                data: new FormData(this),
                dataType: 'json',
                timeout: 300000,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $("#loading").modal('show');
                    $('#invalidTable').hide();
                    table_file_template.clear();
                    table_file_template.draw();
                    hotDetailTransInstance.loadData([]);
                    tempDataDetail = [];
                },
                error: function(xhr, status) {
                    $("#loading").modal('hide');
                    if (status === 'timeout') {
                        bootbox.alert("Proses membaca file lebih lama dari biasanya. Harap hubungi INSTI.");
                    } else {
                        bootbox.alert("Terjadi kesalahan sistem saat menyimpan data. Harap hubungi INSTI.");
                    }
                },
                success: function(resp) {
                    $("#loading").modal('hide');
                    if (resp['status'] === 1) {
                        if (resp['valid'].length > 0) {
                            isEditDetail = true;
                            globalStatusBaru = true;
                            hotDetailTransInstance.loadData(resp['valid']);
                            for (var i=0;i<resp['valid'].length;i++) {
                                tempDataDetail.push(resp['valid'][i]['NAMA_PEG']);
                            }
                            isAllChecked();
                            hitungTotalGaji();
                            $('#btnSimpanTemplate').prop('disabled',false);
                        } else {
                            $('#btnSimpanTemplate').prop('disabled',true);
                        }
                        
                        if (resp['cntErrStat'] === 0) {
                            $('#cntErrStat').val('0');
                            $('#btnUpdStat').prop('disabled',true);
                        } else {
                            $('#cntErrStat').val(resp['cntErrStat']);
                            $('#btnUpdStat').prop('disabled',false);
                        }
                        
                        $('#cntErrDobel').val(resp['cntErrDobel']);
                        
                        if (resp['error'].length > 0) {
                            $('#invalidTable').show();
                            table_file_template.rows.add(resp['error']).draw();
                        } else {
                            $('#modalImportTransaksi').modal('hide');
                        }
                    } else {
                        bootbox.alert(resp['msg']);
                    }
                }
            });
        }));

    });

</script>