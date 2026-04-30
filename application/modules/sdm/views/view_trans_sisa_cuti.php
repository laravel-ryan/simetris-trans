<link href="<?php echo base_url('assets/css/bootstrap-multiselect.css') ?>" rel="stylesheet">
<?php
if (empty($bootstrap3)) {

    echo '<link href="' . base_url("assets/css/bootstrap-multiselect-ext-bs2.css") . '" rel="stylesheet">';
}
?>
<style>
    .info-total-data{
        width:60px;
    }
    .modal-extra-width{
        left: 30%;
        width: 80%;
    }
    .modal-medium-width{
        width: 850px !important;
        /* must be half of the width */
        margin-left: -425px;
    }        
    td > label{
        display: inline;
    }
    .sectionPad {
        padding-bottom: 10px;
    }

    table.fixedCol td:first-child {
        width: 125px;
    }
    .uppercase {
        text-transform: uppercase;
    }
    .handsontable .currentRow {
        background-color: #B8B8CE;
    }
    .handsontable .current {
        background-color: #B8B8CE;
    }
    .handsontable td.deletedRow {
        background:#FF6767  ; 
        /*background:#98D4A3; */
    }
    body {
        padding-bottom: 40px;
    }
    p.pTitleCenter {
        text-align: center;
        margin: 10px 0px 10px 0px;
    }
    table.custom-head td{
        border: 1px solid #dddddd;
    }
    .table thead td {
        text-align: center;
        vertical-align: middle;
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
    .input-prepend {
        margin-bottom: 0px !important;
    }
    .input-prepend > span.add-on {
        margin-top: 0px !important;
        margin-bottom: 0px !important;
    }
</style>

<form id="frmLoadData">
    <div class="btn-group">
    </div>

    <span class="blinker right">SDM - TRANSAKSI SISA CUTI PEGAWAI</span>
    <div class="row-fluid well">
        <table>
            <tr>
                <td style="width: 55px;">Unit Kerja</td>
                <td>
                    <?php showDropdownSatkerByUserPrivilege('name="satker[]" id="satker" style="width: 350px;" multiple'); ?>
                </td>
                <td style="padding-left: 15px; padding-right: 5px">Tahun</td>
                <td colspan="2">
                    <select id="selectTahun" name="tahun" class="input-small">
                        <?php echo $optionTahun; ?>
                    </select>
                </td>
                <td style="padding-left: 15px; padding-right: 5px">Jenis Cuti</td>
                <td colspan="2">
                    <select id="selectStatusAbsen" name="kodeStatusAbsen" class="input-small">
                        <option value="<?php echo RSA_CUTI_TAHUNAN; ?>">Cuti Tahunan</option>
                        <option value="<?php echo RSA_CUTI_BERSAMA; ?>">Cuti Bersama</option>
                    </select>
                </td>
                <td style="padding-left: 15px; padding-right: 5px">
                    <button type="button" id="btnLoadData" class="btn btn-primary"><i class="fa fa-lg fa-search"></i> Tampilkan</button>
                </td>
                <td style="padding-left: 15px; padding-right: 5px">
                    <div class="btn-group">
                    </div>
                </td>
            </tr>
        </table> 
    </div>
    <div class="row-fluid well">
        <fieldset>
            <div class="row-fluid wrapper-judul">
                <div class="span5">
                    <h4 class="judul">DAFTAR SISA CUTI PEGAWAI <span id="infoTahun"></span></h4>
                </div>
                <div class="span7">
                    <div class="btn-group right" style="margin-top: 6px; ">
                        <button type="button" id="btnBatalHotSisaCutiPegawai" class="btn btn-danger" disabled><i class="fa fa-lg fa-undo"></i> Batal</button>
                        <button type="button" id="btnUbahHotSisaCutiPegawai" class="btn btn-warning" disabled><i class="fa fa-lg fa-edit"></i> Ubah</button>
                        <button type="button" id="btnSimpanHotSisaCutiPegawai" class="btn btn-success" disabled><i class="fa fa-lg fa-save"></i> Simpan</button>
                    </div>
                </div>
            </div>
            <div class="row-fluid">
                <div id="htContent"></div>
            </div>
        </fieldset>
        <div class="row-fluid" style="margin-top: 5px;">
            <div class="input-prepend">
                <span class="add-on">Total Data</span>
                <input type="text" id="infoTotalData" class="info-total-data" readonly>
            </div>
        </div>
    </div>
</form>

<script type="text/javascript">
    var $htContent = null,
            $htInstance = null,
            allowedUserId = '<?php echo in_array($this->session->userdata('userid'), explode("|", USER_SUPERVISOR_CUTI))? TRUE: FALSE; ?>',
            gSelectedStatusAbsen = null
            ;
    
    $(document).ready(function () {
        /***************************************************************************
         * GLOBAL VAR
         ***************************************************************************/
        $htContent = $('#htContent');
        var $selectUnitKerja = $('#satker');
        var $selectTahun = $('#selectTahun');
        var setDefaultSatkerOpt = $.parseJSON('<?php echo json_encode($setDefaultSatkerOpt); ?>');
        var splitServerDate = getServerDate().split('-');
        var currentYear = splitServerDate[2];

        var date_validator_regexp = /^\d{2}\/\d{2}\/\d{4}$/,
                time_validator_regexp = /^\d{2}\:\d{2}$/
                ;

        // INIT
        $('#satker').multiselect({
            includeSelectAllOption: false,
            enableFiltering: true,
            enableCaseInsensitiveFiltering: true,
            maxHeight: 200,
            buttonClass: 'btn',
            buttonWidth: '350px',
            buttonText: function (options, select) {

                if (options.length === 0) {
                    return '-- Silakan pilih --';
                } else {
                    var labels = [];
                    options.each(function () {
                        if ($(this).attr('label') !== undefined) {
                            labels.push($(this).attr('label').trim());
                        } else {
                            labels.push($(this).text().trim());
                        }
                    });
                    return labels.join(', ') + '';
                }
            },
            templates: {
                filter: '<li class="multiselect-item filter"><div class="input-group"><span class="input-group-addon"><i class="fa fa-lg fa-search"></i></span><input class="form-control multiselect-search" type="text"></div></li>',
                filterClearBtn: '<span class="input-group-btn"><button class="btn btn-default multiselect-clear-filter" type="button"><i class="fa fa-lg fa-times-circle"></i></button></span>',
            },
            onChange: function (element, checked) {
                if (element) {
                    var currentMsuKode = element.val();
                    if (checked) {
                        var arrChkElm = []
                                , arrChkVal = []
                                ;

                        $('ul.multiselect-container input[type="checkbox"]').each(function (i, val) {
                            var regex = new RegExp('^' + currentMsuKode + '.*'); // LIKE VAR%
                            var $currentVal = $(val)
                                    ;


                            if ($currentVal.val().match(regex)) {
                                arrChkElm.push($currentVal);

                                arrChkVal.push($(val).val());
                            }
                        });
                        $selectUnitKerja.multiselect('select', arrChkVal);
                    }
                }
            }
        });

        // $('#satker').multiselect('select', setDefaultSatkerOpt);
        $('#selectTahun').val(currentYear);
        
        initTable();

        toastr.options = {
            "closeButton": false,
            "debug": false,
            "newestOnTop": false,
            "progressBar": false,
            "positionClass": "toast-bottom-full-width",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };

        $(document).on('click', '#btnLoadData', function () {
            // set gSelectedStatusAbsen
            gSelectedStatusAbsen = $('#selectStatusAbsen option:selected').val();
            ajaxLoadData();
        });

        /***********************************************************************
         * HT SECTION
         **********************************************************************/
        function initTable() {
            $htContent.handsontable({
                data: [],
                readOnly: true,
                startRows: 1,
                minRows: 15,
                height: 370,
                currentRowClassName: 'currentRow',
                scrollH: 'auto',
                scrollV: 'auto',
                stretchH: 'all',
                rowHeaders: true,
                multiSelect: false,
                copyRowsLimit: 5000,
                fillHandle: false,
                removeRowPlugin: true,
                enterMoves: {row: 0, col: 1},
                enterBeginsEditing: false,
                //manualColumnResize: true,
                dataSchema: {
                    kodePegawai: null,
                    nip: null,
                    namaPegawai: null,
                    sisaHakCuti: null
                },
                colWidths: [3, 10, 2, 1, 1],
                colHeaders: [
                    '<b><?=strtoupper(LABEL_NIP)?>/NIK</b>',
                    '<b>NAMA PEGAWAI</b>',
                    '<b>JENIS CUTI</b>',
                    '<b>HAK CUTI</b>',
                    '<b>SISA CUTI</b>',
                ],
                columns: [
                    {
                        data: 'nip',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'namaPegawai',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'namaJenisCuti',
                        type: 'text',
                        readOnly: true
                    },
                    {
                        data: 'hakCuti',
                        type: 'text',
                        align: 'right',
                        readOnly: true
                    },
                    {
                        data: 'sisaHakCuti',
                        type: 'text',
                        align: 'right',
//                        readOnly: false
                    },
                ],
                cells: function (row, col, prop) {
                    this.renderer = tabelRender
                },
                afterChange: function (chg, src) {
                    afterChange(chg, src);
                },
            });

            $htInstance = $htContent.handsontable('getInstance');
        }

        // RENDER HANDS ON TABLE
        function tabelRender(instance, td, row, col, prop, value, cellProperties) {
            Handsontable.TextCell.renderer.apply(this, arguments);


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
            
        }

        function afterChange(chg, src) {
            if (src === 'edit') {
                if (chg) {
                    if (chg[0][1]) {
                        //chg[0][0] = baris
                        //chg[0][1] = nama colom
                        //chg[0][2] = value sebelum
                        //chg[0][3] = value sekarang
                        $htInstance.setDataAtRowProp(chg[0][0], 'saveMe', '1', 'manual');
                    }
                    ;

                    // fix bad value on checkbox delete/backspace
                    $cellmeta = $htInstance.getCellMeta(chg[0][0], $htInstance.propToCol(chg[0][1]));
                    if (typeof $cellmeta.checkedTemplate !== 'undefined') {
                        if (chg[0][3] == '') {
                            $htInstance.setDataAtRowProp(chg[0][0], chg[0][1], $cellmeta.uncheckedTemplate, 'manual');
                        }
                        ;
                    }
                    ;
                }
                ;
            }
            ;
        }

        $(document).on('click', '#btnBatalHotSisaCutiPegawai', function () {
            ajaxLoadData();
        });

        $(document).on('click', '#btnUbahHotSisaCutiPegawai', function () {
            $htContent.handsontable({readOnly: false});
            $('#btnBatalHotSisaCutiPegawai, #btnSimpanHotSisaCutiPegawai').prop('disabled', false);
            $('#btnUbahHotSisaCutiPegawai').prop('disabled', true);
        });

        $(document).on('click', '#btnSimpanHotSisaCutiPegawai', function () {
            ajaxSimpan();
        });

    }); // end of document ready

    function ajaxLoadData() {
        $.ajax({
            url: "<?php echo site_url('sdm/trans_sisa_cuti/loadData'); ?>",
            type: 'post',
            dataType: 'json',
            data: $('#frmLoadData').serializeObject(),
            beforeSend: function () {
                showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
                
                $('#btnUbahHotSisaCutiPegawai').prop('disabled', true);
            },
            success: function (response) {

                $htInstance.loadData([]);
                $('#infoTotalData').val('');
                
                if (response.status) {
                    var data = response.data;

                    $htInstance.selectCell(0, 0);
                    
                    data = data.map(function(currentVal) {
                        // if transIdHakCuti is null
                        if(!currentVal.transIdHakCuti) {
                            currentVal.kodeStatusAbsen = gSelectedStatusAbsen;
                        }
                        
                        return currentVal;
                    });
                    
                    $htInstance.loadData(data);

                    var totalData = data.length;

                    $('#infoTotalData').val(totalData);
                    var selectedTahun = $('#selectTahun option:selected').text();
                    $('#infoTahun').text("TAHUN " + selectedTahun);
                    
                    if(allowedUserId) {
                        $('#btnUbahHotSisaCutiPegawai').prop('disabled', false);
                    }
                } else {
                    toastr["error"](response.msg);
                }
            },
            error: function (jqXHR) {

                bootbox.alert("Data belum berhasil dimuat. Mohon ulangi kembali.");
            },
            complete: function (jqXHR) {
                hideLoadingNotification();
                $htContent.handsontable({readOnly: true});
                $('#btnBatalHotSisaCutiPegawai, #btnSimpanHotSisaCutiPegawai').prop('disabled', true);
            }
        });
    }

    function ajaxSimpan() {
        $.ajax({
            url: '<?php echo site_url('sdm/trans_sisa_cuti/simpan'); ?>',
            type: 'post',
            dataType: 'json',
            data: {
                filter: $('#frmLoadData').serializeObject(),
                data: $htInstance.getData()
            },
            beforeSend: function () {
                hideLoadingNotification('Sedang meminta data. Mohon tunggu..');
            },
            success: function (response) {
                if (response.status) {
                    $htInstance.loadData(response.data);
                    $htContent.handsontable({readOnly: true});

                    $('#btnBatalHotSisaCutiPegawai').prop('disabled', true);
                    $('#btnUbahHotSisaCutiPegawai').prop('disabled', false);
                    $('#btnSimpanHotSisaCutiPegawai').prop('disabled', true);
                }

                bootbox.alert(response.msg);
            },
            error: function () {
                bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
            },
            complete: function () {
                hideLoadingNotification();
            }
        });
    }
</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<?php $this->load->view('sdm/view_general'); ?>