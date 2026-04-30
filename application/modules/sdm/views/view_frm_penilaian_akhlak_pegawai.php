<form id="frmPenilaianAkhlakPegawai">
    <input type="hidden" name="id_penilaian_akhlak_pegawai" id="id_penilaian_akhlak_pegawai" />
<table>
    <tr>
        <td class="standartTdWidth">RTL SDM</td>
        <td>
            <textarea name="rtl_sdm_penilaian_akhlak_pegawai" id="rtl_sdm_penilaian_akhlak_pegawai" class="standartInputWidth" required disabled></textarea>
        </td>
    </tr>
    <tr>
        <td colspan="3"></td>
        <td>
            <div class="btn-group" style="padding-top: 5px;">
                <button type="button" id="btn_ubah_penilaian_akhlak_pegawai" class="btn btn-warning" disabled>Ubah</button>
                <button type="button" id="btn_simpan_penilaian_akhlak_pegawai" class="btn btn-success" disabled>Simpan</button>
                <button type="button" id="btn_batal_penilaian_akhlak_pegawai" class="btn btn-danger" disabled>Batal</button>
            </div>
        </td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
    </tr>
</table>
</form>
<script>
var $htContentPenilaianAkhlakPegawai = null
, $htInstancePenilaianAkhlakPegawai = null;
$(document).ready(function () {
    $(document).on('click', '#btn_ubah_penilaian_akhlak_pegawai', function () {
        enableForm('frmPenilaianAkhlakPegawai');
        $("#btn_ubah_penilaian_akhlak_pegawai").prop('disabled', true);
        $("#btn_simpan_penilaian_akhlak_pegawai").prop('disabled', false);
        $("#btn_batal_penilaian_akhlak_pegawai").prop('disabled', false);
    });

    $(document).on('click', '#btn_batal_penilaian_akhlak_pegawai', function () {
        initFormPenilaianAkhlakPegawai();
    });

    $(document).on('click', '#btn_simpan_penilaian_akhlak_pegawai', function () {
        simpan_penilaian_akhlak_pegawai();
    });
    
    $htContentPenilaianAkhlakPegawai = $('#htContentPenilaianAkhlakPegawai');
});

function initFormPenilaianAkhlakPegawai() {
    var kodePegawai = $('#hiddenKodePegawai').val();
    ajaxHistoryPenilaianAkhlakPegawai(kodePegawai, function (response) {
        $htInstancePenilaianAkhlakPegawai.loadData(response.data);
    });

    clearForm('frmPenilaianAkhlakPegawai');
    disableForm('frmPenilaianAkhlakPegawai');

    $("#btn_ubah_penilaian_akhlak_pegawai").prop('disabled', true);
    $("#btn_simpan_penilaian_akhlak_pegawai").prop('disabled', true);
    $("#btn_batal_penilaian_akhlak_pegawai").prop('disabled', true);
}

function simpan_penilaian_akhlak_pegawai() {
    var kodePegawai = $('#hiddenKodePegawai').val();
    var form = $('#frmPenilaianAkhlakPegawai')[0];
    var data = new FormData(form);

    data.append('kodePegawai', kodePegawai);

    $.ajax({
        url: "<?php echo site_url('sdm/trans_penugasan_pegawai/simpanRtlSdmPenilaianAkhlakPegawai'); ?>",
        type: 'post',
        dataType: 'json',
        enctype: 'multipart/form-data',
        processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
        contentType: false,
        cache: false,
        data: data,
        beforeSend: function () {
            showLoadingNotification("Sedang mengambil data. Mohon tunggu..");
        },
        success: function (response) {
            if(response.status) {
                disableForm('frmPenilaianAkhlakPegawai');
                initFormPenilaianAkhlakPegawai();
                $htInstancePenilaianAkhlakPegawai.loadData(response.historyPenilaianAkhlakPegawai);
            }
            
            bootbox.alert(response.msg);
        },
        error: function () {
            bootbox.alert("Terjadi kesalahan saat menghubungi server.");
        },
        complete: function () {
            hideLoadingNotification();
            ;
        }
    });
}

function initTablePenilaianAkhlakPegawai() {
    $htContentPenilaianAkhlakPegawai.handsontable({
        data: [],
        readOnly: true,
        startRows: 1,
        height: 350,
        currentRowClassName: 'currentRow',
        scrollH: 'auto',
        scrollV: 'auto',
        stretchH: 'all',
        colWidths: [120, 120, 120, 120],
        colHeaders: true,
        rowHeaders: true,
        multiSelect: false,
        fillHandle: false,
        removeRowPlugin: true,
        enterMoves: {row: 0, col: 1},
        enterBeginsEditing: false,
        dataSchema: {
            id : null,
            TPAP_ID : null,
            BULAN_PENILAIAN: null,
            MPG_KODE : null,
            NAMA_PEGAWAI : null,
            JENIS_DAN_STATUS_PENILAIAN : null,
            RTL_KASATKER : null,
            RTL_SDM : null
        },
        
        colHeaders: [
            '<b>BULAN</b>',
            '<b>JENIS DAN STATUS</b>',
            '<b>RTL KASATKER</b>',
            '<b>RTL SDM</b>'
        ],
        columns: [
            {
                data: 'BULAN_PENILAIAN',
                type: 'text',
                readOnly: true
            },
            {
                data: 'JENIS_DAN_STATUS_PENILAIAN',
                type: 'text',
                readOnly: true
            },
            {
                data: 'RTL_KASATKER',
                type: 'text',
                readOnly: true
            },
            {
                data: 'RTL_SDM',
                type: 'text',
                readOnly: true
            }
            
        ],
        cells: function (row, col, prop) {
            this.renderer = tabelRenderPenilaianAkhlakPegawai;
        },
        beforeKeyDown: function (event) {
            //beforeKeyDown(event);
        },
        afterSelectionEnd: function (row, col, row2, col2) {
            <?php
                if(!isset($tabPenilaianAkhlakPegawai)){
                    echo 'afterSelectionEndPenilaianAkhlakPegawai(row, col, row2, col2)';
                }
                elseif($tabPenilaianAkhlakPegawai){
                    echo 'afterSelectionEndPenilaianAkhlakPegawai(row, col, row2, col2)';
                }
            ?>
        },
        afterLoadData: function (row, col, prop, cellProperties) {
            
        }
    });
    $htInstancePenilaianAkhlakPegawai = $htContentPenilaianAkhlakPegawai.handsontable('getInstance');
}

// RENDER HANDS ON TABLE
function tabelRenderPenilaianAkhlakPegawai(instance, td, row, col, prop, value, cellProperties) {
    if (cellProperties.type === 'checkbox') {
        Handsontable.CheckboxCell.renderer.apply(this, arguments);
    } else if (cellProperties.type === 'numeric') {
        Handsontable.NumericCell.renderer.apply(this, arguments);
    } else if (cellProperties.type === 'date') {
        Handsontable.DateCell.renderer.apply(this, arguments);
    } else if (cellProperties.type === 'autocomplete') {
        Handsontable.AutocompleteCell.renderer.apply(this, arguments);
        td.title = 'Ketik untuk menampilkan pilihan...';
    } else {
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
}

function afterSelectionEndPenilaianAkhlakPegawai(row, col, row2, col2) {
    // STRICT: multiSelect must be turned OFF (set to FALSE)          
    var rowData = $htInstancePenilaianAkhlakPegawai.getDataAtRow(row);
    $("#id_penilaian_akhlak_pegawai").val(rowData.TPAP_ID);
    $("#rtl_sdm_penilaian_akhlak_pegawai").val(rowData.RTL_SDM);

    disableForm('frmPenilaianAkhlakPegawai');
    $('#btn_simpan_penilaian_akhlak_pegawai').prop('disabled', true);
    $('#btn_batal_penilaian_akhlak_pegawai').prop('disabled', true);
    $('#btn_ubah_penilaian_akhlak_pegawai').prop('disabled', false);
}

function ajaxHistoryPenilaianAkhlakPegawai(kodePegawai, callback) {
    $.ajax({
        url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistoryPenilaianAkhlakPegawai') ?>',
        type: 'post',
        dataType: 'json',
        data: {
            kodePegawai: kodePegawai
        },
        beforeSend: function (jqXHR) {
            showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
        },
        success: callback,
        error: function (jqXHR) {
        },
        complete: function (jqXHR) {
            hideLoadingNotification();
        }
    });
}
</script>