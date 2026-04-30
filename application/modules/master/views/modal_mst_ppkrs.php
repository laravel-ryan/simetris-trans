<div id="mdlCari" class="modal hide fade modal-medium-width" tabindex="-1" role="dialog" aria-labelledby="mdlCariLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlCariLabel">Cari Data Dari Server BPJS</h3>
    </div>
    <div class="modal-body">
        <form id="frmCari" method="POST" action="#" class="form-inline">
            <div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="Kode">Kode</label>
                    </span>
                    <input id="Kode" type="text" name="Kode">
                </div>
            </div>
            <div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="Nama">Nama</label>
                    </span>
                    <input id="Nama" type="text" name="Nama">
                </div>
            </div>
            <div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="tempat">Jenis Faskes</label>
                    </span>
                    <select name="Jenis" id="Jenis" class="dropDown">
                        <option value="">...</option>
                        <option value="1">Faskes Tingkat 1</option>
                        <option value="2">Faskes Tingkat 2</option>
                    </select>
                </div>
            </div>
        </form>
        <div class="row-fluid well">
            <div class="row-fluid">
                <div class="row-fluid wrapper-judul">
                    <div class="span6">
                        <h4 class="judul">HASIL PENCARIAN</h4>
                    </div>
                    <div class="span6">
                        <div class="btn-group right" style="margin-top: 6px; ">
                            <button type="button" id="btnCari" class="btn btn-success"><i class="fa fa-lg fa-search"></i> Cari</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row-fluid">
                <div style="position: relative">
                    <div class="header_caption ui-widget-header ui-corner-top"></div>
                    <div id="tblLoadingAnimationHasilCari" class="small-spinner" style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
                </div>
                <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
                    <table id="tblCari">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Alamat</th>
                            </tr>
                        </thead>
                        <tbody id="tbdCari"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <div id="containerBtnAksiCariAftap">
            <button id="btnBatalCariAftap" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
        </div>
    </div>
</div> <!--END OF MODAL-->

<script type="text/javascript">

$(document).ready(function () {

    window.$tblCari = $('#tblCari').DataTable({
        scrollY: "400px",
        scrollX: false,
            //scrollCollapse: true,
            paging: false,
            dom: 't',
            ajax: {
                url: '<?php echo site_url('master/mst_ppkrs/cari'); ?>',
                type: 'post',
                data: function () {
                    return $('#frmCari').serializeObject();
                }
            },
            columns: [
            {data: null, name: "no", className: 'col-right nowrap'},
            {data: "kode", name: "kode"},
            {data: "nama", name: "nama"},
            {data: "alamat", name: "alamat"},
            ],
            rowCallback: function (row, data, index) {
                var no = index + 1;

                $(row).find('td:eq(0)').html(no);
            }
        });

    $(document).on('click', '#btnCari', function () {
        $('#tblLoadingAnimationHasilCari').show();
        $tblCari.ajax.reload(function (response) {
            if(response.responseCode!=200){
                bootbox.alert(response.message);
            }
            $('#tblLoadingAnimationHasilCari').hide();
        });
    });

    $(document).on('shown', '#mdlCari', function () {
        $tblCari.columns.adjust();

    });

    $(document).on('hidden', '#mdlCari', function () {
        $tblCari.clear().draw();
    });


    $(document).on('click', '#resetCari,.batalRelease', function () {
        clearForm('frmCari');
        $('#Nama').val('');
        $('#Kode').val('');
        $('#Jenis').val('');
    });

}); // end of document ready
</script>