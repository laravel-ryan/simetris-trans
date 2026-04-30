<?php
/**
 * Modal for Import Update Nominal LP
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 19-06-2020  Tri Adi          Initial
 */
?>

<div id="modalUploadUbahData" class="modal hide fade modalImport" data-backdrop="static" data-keyboard="false" role="dialog" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-header btn-success">
        <div style="float:right"><button type="button" id="btnTutupUpload1" class="btn" data-dismiss="modal" aria-hidden="true"><i class="icon-remove"></i></button></div>
        <h3 id="labelImportTrans" style="text-align: center;">Ubah Data LP</h3>
    </div>
    <div class="modal-body">
        <div style="width: 100%;">
            <form id="formUploadNominal" class="form-horizontal" action="" method="POST" enctype="multipart/form-data">
                <div class="control-group">
                    <label class="control-label">File Excel</label>
                    <div class="controls">
                        <input type="file" id="uploadFile" name="uploadFile" class="btn" <?php echo checkPriviledge('983', 'E'); ?> /> &nbsp;&nbsp;&nbsp;
                        <button type="submit" id="btnProsesUpload" class="btn btn-success"><i class="icon-white icon-check"></i>&nbsp;Proses</button>
                    </div>
                </div>
            </form>
        </div>
        <br>
        <div style="width: 100%;">
            <div id="invalidTable">
                <legend><b>Data tidak valid :</b></legend>
                <table id="table_invalid" width="100%">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode</th>
                            <th>NIP</th>
                            <th>Nama Pegawai</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody id="body_invalid"></tbody>
                </table>
            </div>
        </div>
        <br>
    </div>
    <div class="modal-footer">
        <input type="hidden" id="cntErrStat" value="0">
        <input type="hidden" id="cntErrDobel" value="0">
        <button type="button" id="btnTutupUpload2" class="btn btn-danger" data-dismiss="modal" aria-hidden="true"><i class="icon-remove"></i> Tutup</button>
    </div>
</div>

<!--fungsi upload-->
<script type="text/javascript">

    var table_invalid;

    $(document).ready(function() {

        $('#modalUploadUbahData').on('shown', function() {
            $('#uploadFile').val('');
            $('#uploadFile').prop('disabled', false);
            $('#btnProsesUpload').prop('disabled', false);
            $('#invalidTable').hide();
        });
        
        table_invalid = $('#table_invalid').DataTable({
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
                {data: 'KET'}
            ]
        });

        $(document).on('click', '#btnTutupUpload1, #btnTutupUpload2', function() {
            $('#btnSimpanTemplate').prop('disabled',false);
        });
        
        $("#formUploadNominal").on('submit', (function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: "<?php echo site_url('sdm/trans_input_lp/upload_nominal_lp') ?>",
                data: new FormData(this),
                dataType: 'json',
                timeout: 300000,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $("#loading").modal('show');
                    $('#invalidTable').hide();
                    table_invalid.clear();
                    table_invalid.draw();
                },
                error: function(xhr, status) {
                    if (status === 'timeout') {
                        bootbox.alert("Proses membaca file lebih lama dari biasanya. Harap hubungi INSTI.");
                    } else {
                        bootbox.alert("Terjadi kesalahan sistem saat menyimpan data. Harap hubungi INSTI.");
                    }
                },
                success: function(resp) {
                    if (resp['status'] === 1) {
                        $('#cntErrStat').val(resp['error']);
                        if (resp['error'] > 0) {
                            $('#invalidTable').show();
                            table_invalid.rows.add(resp['errorArr']).draw();
                        } else {
                            $('#btnTutupUpload2').click();
                        }
                        
                        if (resp['data'] !== null) {
                            hotDataInstance.loadData(resp['validArr']);
                            hotData.handsontable('render');

                            for (var i=0;i<resp['validArr'].length;i++) {
                                tempDataDetail.push(resp['validArr'][i]['NAMA_PEG']);
                            }
                        }
                    }
                    bootbox.alert(resp['msg']);
                }
            })
            .always(function() {
                $("#loading").modal('hide');
            });
        }));

    });

</script>