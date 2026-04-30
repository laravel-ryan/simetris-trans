<div id="mdlAlasanPemusnahan" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="mdlAlasanPemusnahanLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlAlasanPemusnahanLabel">Alasan Pemusnahan</h3>
    </div>
    <div class="modal-body">
        <form id="frmAlasanPemusnahan" method="POST" action="#" class="form-inline">
            <div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="AlasanPemusnahan">Alasan Pemusnahan</label>
                    </span>
                    <select name="alasan_pemusnahan" id="alasan_pemusnahan"></select>
                </div>
            </div>
            <div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="PasswordPemusnahan">Password</label>
                    </span>
                    <input id="password" type="password" name="password">
                </div>
            </div>
        </form>
    </div>
    <div class="modal-footer">
        <div>
            <button class="btn btn-danger batalPemusnahan" data-dismiss="modal" aria-hidden="true">Batal Pemusnahan</button>
            <div class="btn-group">
                <button id="resetFrmAlasanPemusnahan" type="button" class="btn btn-warning"><i class="fa fa-lg fa-undo"></i> <i>Reset</i></button>
                <button id="btnSubmitAlasan" type="button" class="btn btn-danger"><i class="fa fa-lg fa-trash"></i> Musnahkan</button>
            </div>
        </div>
    </div>
</div> <!--END OF MODAL-->

<script type="text/javascript">
$(document).on('click', '#resetFrmAlasanPemusnahan,.batalPemusnahan', function() {
    clearFields('frmAlasanPemusnahan');
    $('#password').val('');
});
getAlasan('02');

function getAlasan(kode_pelayanan) {
    var val = kode_pelayanan;
    if (val.length) {
        $.ajax({
            url: "<?php echo site_url('uptd/trans_simpan_labu/loadAlasan') ?>",
            type: 'post',
            data: {
                key: val,
                type: ''
            },
            success: function (respon) {
                $("#alasan_pemusnahan").html(respon);
            }
        });
    } else {
        $("#alasan_pemusnahan").html('<option value="">...</option>');
    }
}
</script>