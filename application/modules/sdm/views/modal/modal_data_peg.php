
<div class="modal-header btn-success">
    <div style="float:right"><button type="button" class="btn" data-dismiss="modal" aria-hidden="true"><i class="icon-remove"></i></button></div>
    <center><h4 class="judul-modal">UPDATE DATA PEGAWAI</h4></center>
</div>
<div class="modal-body">
    <div class="well">
        <div class="row-fluid">
            <table width="100%">
                <tr>
                    <td>
                        <input type="hidden" id="idErrPeg" name="idErrPeg">
                        Nama &nbsp; <input type="text" class="input-large" id="namaPegawai" name="namaPegawai">
                        <button class="btn btn-info" id="btnCariPegawai"><i class="icon-search"></i> Cari</button>
                    </td>
                </tr>
            </table>
        </div>
        <div class="row-fluid divHeight2">
            <div id="contentDataPeg"></div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <div class="btn-group">
        <button class="btn btn-success" id="btnPilihPegawai"><i class="icon-check"></i> Pilih</button>
        <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true"><i class="icon-remove"></i> Batal</button>
    </div>
</div>

<script>
    
    var hotPegawai = $('#contentDataPeg');
    var hotInstancePegawai;
    var getSelectedPegawai;
    
    function initDataPegawai() {
        if (hotInstancePegawai) {
            hotInstancePegawai.destroy();
        }
        hotPegawai.html('');
        hotPegawai.handsontable({
            data: [],
            rowHeaders: false,
            fillHandle: false,
            autoWrapRow: true,
            readOnly: true,
            stretchH: 'all',
            currentRowClassName: 'hot-current-row',
            multiSelect: false,
            height: 240,
            width: function () {
                return hotPegawai.width();
            },
            dataSchema: {
                KODE_PEG: null,
                NAMA_PEG: null,
                NIP: null
            },
            columns:
                    [
                        {data: 'KODE_PEG', type: 'text'},
                        {data: 'NAMA_PEG', type: 'text'},
                        {data: 'NIP', type: 'text'}
                    ],
            colHeaders:
                    [
                        'KODE',
                        'NAMA',
                        'NIP'
                    ],
            colWidths: [40, 120, 80],
            afterSelection: function(r, c, r2, c2) {
                getSelectedPegawai = hotPegawai.handsontable('getSelected');
            },
            beforeKeyDown: function(evt) {
                if (evt.keyCode === 13) {
                    $('#btnPilihPeg').click();
                }
            },
            cells: function(row, col, prop) {
                this.renderer = hotRenderer;
            }
        });

        hotInstancePegawai = hotPegawai.handsontable('getInstance');
    }

    $(document).on('click', '#btnCariPegawai', function() {
        
        $.ajax({
            url: "<?php echo site_url('sdm/trans_input_gaji_pns/cariPegawai') ?>",
            type: 'POST',
            dataType: 'JSON',
            data: {
                nama: $('#namaPegawai').val()
            },
            error: function(xhr, ajaxOptions, thrownError) {
                bootbox.alert('Ada kesalahan sistem, silahkan refresh halaman');
            },
            beforeSend: function() {
                $("#loading").modal('show');
                hotInstancePegawai.loadData([]);
            },
            success: function(response) {
                if (response['status'] === 1) {
                    hotInstancePegawai.loadData(response['data']);
                    hotInstancePegawai.selectCell(0, 0);
                    hotPegawai.handsontable('render');
                } else {
                    bootbox.alert(response['msg']);
                }
            }
        })
        .always(function() {
            $("#loading").modal('hide');
        });

    });

    $(document).on('click', '#btnPilihPegawai', function() {
        var row = getSelectedPegawai[0];
        var nama = hotInstancePegawai.getDataAtRowProp(row, 'NAMA_PEG');
        bootbox.confirm("Anda akan mengubah data pegawai :<br>" + nama + "<br>Lanjutkan?", function (confirm) {
            if (confirm) {
                var kode = hotInstancePegawai.getDataAtRowProp(row, 'KODE_PEG');
                var btn = $('#'+$('#idErrPeg').val()).parents('tr');
                var data = table_file_template.row(btn).data();
                data['KODE_PEG'] = kode;
                
                //insert data input
                addRow(new Array(data));
                
                //hapus data invalid
                table_file_template.row(btn).remove().draw();
                
                if (table_file_template.rows().count() - toNumber($('#cntErrDobel').val()) === 0) {
                    $('#btnTutupImport1').prop('disabled',false);
                    $('#btnTutupImport2').prop('disabled',false);
                    $('#btnSimpanTemplate').prop('disabled',false);
                }
                    
                $('#modalCariPegawai').modal('hide');
            } else { }
        });
    });

    $('#modalCariPegawai').on('shown', function() {
        initDataPegawai();
        hotPegawai.handsontable('render');
        $('#namaPegawai').val('');
    });
    
</script>