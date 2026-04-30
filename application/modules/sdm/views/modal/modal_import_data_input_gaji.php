<?php
/**
 * Modal for Import Template Inputan Gaji
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 24-05-2017  Tri Adi          Initial
 */
?>
<div class="modal-header btn-success">
    <div style="float:right"><button type="button" id="btnTutupImport1" class="btn tutupImport"><i class="icon-remove"></i></button></div>
    <h3 id="labelImportTrans" style="text-align: center;">Import Template Inputan Gaji</h3>
</div>
<div class="modal-body">
    <div style="width: 100%;">
        <form id="formUploadTemplate" class="form-horizontal" action="" method="POST" enctype="multipart/form-data">
            <div class="control-group">
                <label class="control-label">File Excel</label>
                <div class="controls">
                    <input type="file" id="uploadTemplate" name="uploadTemplate" class="btn" <?php echo checkPriviledge('3502', 'E'); ?> /> &nbsp;&nbsp;&nbsp;
                    <button type="submit" id="btnProsesTemplate" class="btn btn-success" disabled><i class="icon-white icon-check"></i>&nbsp;Proses</button>
                </div>
            </div>
        </form>
    </div>
    <br>
    <div style="width: 100%;">
        <div id="invalidTable">
            <legend><b>Data tidak valid :</b></legend>
            <table id="table_file_template" width="100%">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pegawai</th>
                        <th>NIP</th>
                        <th>Kode</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="body_file_template"></tbody>
            </table>
            <br><br>
            <span id="txtUpdNip" style="font-weight:bold;">&#42; Update data NIP akan sekaligus mengubah data status pegawai menjadi PNS</span>
        </div>
    </div>
    <br>
</div>
<div class="modal-footer">
    <input type="hidden" id="cntErrStat" value="0">
    <input type="hidden" id="cntErrDobel" value="0">
    <button type="button" id="btnUpdStat" class="btn btn-warning"><i class="icon-edit"></i> Update Status</button>
    <button type="button" id="btnUpdNip" style="display:none" class="btn btn-warning"><i class="icon-edit"></i> Update NIP</button>
    <button type="button" id="btnTutupImport2" class="btn btn-danger tutupImport"><i class="icon-remove"></i> Tutup</button>
</div>

<!--fungsi upload-->
<script type="text/javascript">

    $(document).ready(function() {

        $('#modalImportTransaksi').on('shown', function() {
            $('#uploadTemplate').val('');
            $('#uploadTemplate').prop('disabled', false);
            $('#btnProsesTemplate').prop('disabled', false);
            $('#btnUpdStat').prop('disabled',true);
            $('#btnUpdNip').prop('disabled',true);
            $('#invalidTable').hide();
            table_file_template.clear();
        });
        
        table_file_template = $('#table_file_template').DataTable({
            scrollY: false,
            scrollX: false,
            scrollCollapse: false,
            pagingType: 'full_numbers',
            pageLength: 10,
            bLengthChange: false,
            bFilter: false,
            bInfo: false,
            autoWidth: true,
            columns: [
                {data: 'NO', className: 'number'},
                {data: 'NAMA_PEG'},
                {data: 'NIP'},
                {data: 'KODE_PEG'},
                {data: 'KET'},
                {
                    data: null,
                    name: 'AKSI',
                    className: 'text-center',
                    render: function (data, type, full, meta) {
                        if (parseInt(data.STAT_VER) === 2) { //NIP tidak terdaftar (PNS)
                            return '<button type="button" id="errBtn' +data.NO+ '" class="btnEditNip btn btn-warning"><i class="icon-edit"></i> Update </button>';
                        } else if (parseInt(data.STAT_VER) === 5) { //kode pegawai tidak terdaftar (non PNS)
                            return '<button type="button" id="errBtn' +data.NO+ '" class="btnEditKodePeg btn btn-warning"><i class="icon-edit"></i> Update </button>';
                        } else {
                            return '<button type="button" id="errBtn' +data.NO+ '" class="btn btn-warning" disabled><i class="icon-edit"></i> Update </button>';
                        }
                    }
                },
                {data: 'IS_INPUT', "visible": false},
                {data: 'JENIS_PAYROLL', "visible": false},
                {data: 'BULAN_PAYROLL', "visible": false},
                {data: 'STATUS_PEG_KODE', "visible": false},
                {data: 'STATUS_PEG', "visible": false},
                {data: 'BULAN_PAYROLL_KODE', "visible": false},
                {data: 'KODE_KAWIN', "visible": false},
                {data: 'GAPOK', "visible": false},
                {data: 'TUNJ_ISTRI', "visible": false},
                {data: 'TUNJ_ANAK', "visible": false},
                {data: 'GAJI_BRUTO', "visible": false},
                {data: 'TUNJ_PNS', "visible": false},
                {data: 'TUNJ_STRUKTURAL', "visible": false},
                {data: 'TUNJ_FUNGSIONAL', "visible": false},
                {data: 'TUNJ_DAERAH', "visible": false},
                {data: 'TUNJ_PENCIL', "visible": false},
                {data: 'TUNJ_LAIN', "visible": false},
                {data: 'TUNJ_KOMPEN', "visible": false},
                {data: 'PEMBULATAN', "visible": false},
                {data: 'TUNJ_BERAS', "visible": false},
                {data: 'TUNJ_PPH', "visible": false},
                {data: 'TUNJ_BPJS_KES', "visible": false},
                {data: 'BIAYA_JAB', "visible": false},
                {data: 'IURAN_PENSIUN', "visible": false},
                {data: 'POT_PPH_GAPOK', "visible": false},
                {data: 'POT_PPH_PEMERINTAH', "visible": false},
                {data: 'POT_BPJS_KES', "visible": false},
                {data: 'POT_BPJS_TK', "visible": false},
                {data: 'POT_BPJS_KK', "visible": false},
                {data: 'POT_PFK_BULAN', "visible": false},
                {data: 'POT_PFK2', "visible": false},
                {data: 'POT_SWRUM', "visible": false},
                {data: 'POT_KELBTJ', "visible": false},
                {data: 'POT_LAIN', "visible": false},
                {data: 'POT_TABRUM', "visible": false},
                {data: 'GAJI_NETTO', "visible": false},
                {data: 'KODE_SANDI', "visible": false},
                {data: 'POT_BPJS_KES', "visible": false},
                {data: 'POT_BPJS_KK', "visible": false},
                {data: 'IS_EDIT', "visible": false},
                {data: 'IS_UPDATE', "visible": false}
            ]
        });

        $(document).on('click', '#btnTambahFile', function() {
            $('#uploadIdFile').val('');
            $('#uploadJenisDok').select2('val', '');
            $('#uploadNamaFile').val('');
            $('#uploadKet').val('');
            $('#uploadTemplate').val('');

            $('#btnProsesTemplate').attr('disabled', false);
            $('#uploadJenisDok').attr('disabled', false);
            $('#uploadNamaFile').attr('disabled', false);
            $('#uploadKet').attr('disabled', false);
            $('#uploadTemplate').attr('disabled', false);

        });

        $(document).on('click', '.btnEditNip', function() {
            $('#idErrPeg').val($(this).prop('id'));
            $('#modalCariPegawai').modal('show');
        });

        $(document).on('click', '#btnUpdStat', function() {
            $('#btnUpdStat').attr('disabled', true);
            bootbox.confirm("Anda akan mengubah data status " + $('#cntErrStat').val() + " pegawai.<br>Lanjutkan?", function (confirm) {
                if (confirm) {
                    
                    var data = table_file_template.rows().data();
                    var idxHapus = [];
                    var arrHapus = [];
                    $.each(data, function(index, value) {
                        if (value['STAT_VER'] === '3') { //data status pegawai berbeda
                            idxHapus.push(index);
                            arrHapus.push(value);
                        }
                    });
                    
                    //insert data input
                    addRow(arrHapus);
                    
                    //hapus data invalid
                    for (var i=idxHapus.length;i>0;i--) {
                        var idx = idxHapus[i-1];
                        table_file_template.row(idx).remove();
                    }
                    table_file_template.draw();
                    
                    if (table_file_template.rows().count() - toNumber($('#cntErrDobel').val()) === 0) {
                        $('#btnTutupImport1').prop('disabled',false);
                        $('#btnTutupImport2').prop('disabled',false);
                        $('#btnSimpanTemplate').prop('disabled',false);
                    }
                    
                } else {
                    $('#btnUpdStat').attr('disabled', false);
                }
            });
        });

        $(document).on('click', '.btnEditKodePeg', function() {
            $('#idErrPeg').val($(this).prop('id'));
            $('#modalCariPegawai').modal('show');
        });

        $(document).on('click', '#btnUpdNip', function() {
            $('#btnUpdNip').attr('disabled', true);
            bootbox.confirm("Anda akan mengubah data NIP " + $('#cntErrStat').val() + " pegawai.<br>Lanjutkan?", function (confirm) {
                if (confirm) {
                    var data = table_file_template.rows().data();
                    var idxHapus = [];
                    var arrHapus = [];
                    $.each(data, function(index, value) {
                        if (value['STAT_VER'] === '4') { //data NIP berbeda
                            idxHapus.push(index);
                            arrHapus.push(value);
                        }
                    });
                    
                    //insert data input
                    addRow(arrHapus);
                    
                    //hapus data invalid
                    for (var i=idxHapus.length;i>0;i--) {
                        var idx = idxHapus[i-1];
                        table_file_template.row(idx).remove().draw();
                    }
                    
                    if (table_file_template.rows().count() - toNumber($('#cntErrDobel').val()) === 0) {
                        $('#btnTutupImport1').prop('disabled',false);
                        $('#btnTutupImport2').prop('disabled',false);
                        $('#btnSimpanTemplate').prop('disabled',false);
                    }
                    
                } else {
                    $('#btnUpdNip').attr('disabled', false);
                }
            });
        });

        $(document).on('click', '.tutupImport', function() {
            if (table_file_template.rows().count() > 0) {
                bootbox.confirm("Ada " + table_file_template.rows().count() + " data pegawai yang tidak valid.<br>Lanjutkan?", function (confirm) {
                    if (confirm) {
                        $('#modalImportTransaksi').modal('hide');
                    } else { }
                });
            } else {
                $('#modalImportTransaksi').modal('hide');
            }
        });

    });

</script>