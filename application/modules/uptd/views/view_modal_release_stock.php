<div id="mdlRelease" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="mdlReleaseLabel"
aria-hidden="true" data-keyboard="false" data-backdrop="static">
<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
    <h3 id="mdlReleaseLabel">Alasan Release Stock</h3>
</div>
<div class="modal-body">
    <form id="frmRelease" method="POST" action="#" class="form-inline">
        <input type="hidden" id="hiddenBarcode" name="hiddenBarcode">
        <div>
            <div class="input-prepend">
                <span class="add-on left-col">
                    <label for="AlasanPemusnahan">Alasan Release Stock</label>
                </span>
                <input id="alasan" type="text" name="alasan">
            </div>
        </div>
        <div>
            <div class="input-prepend">
                <span class="add-on left-col">
                    <label for="tempat">Tempat Kembali</label>
                </span>
                <select name="tempat" id="tempat"></select>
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
<!--         <button class="btn btn-submit batalRelease" data-dismiss="modal" aria-hidden="true">Batal Release
        </button> -->
        <div class="btn-group">
            <button id="resetfrmRelease" type="button" class="btn btn-warning"><i class="fa fa-lg fa-undo"></i> <i>Reset</i>
            </button>
            <button id="btnSubmit" type="button" class="btn btn-danger"><i class="fa fa-lg fa-recycle"></i>Release
            </button>
        </div>
    </div>
</div>
</div> <!--END OF MODAL-->

<script type="text/javascript">

$(document).ready(function () {
    $(document).on('click', '#resetfrmRelease,.batalRelease', function () {
        clear_form('frmRelease');
        $('#password').val('');
        $('#alasan').val('');
        $('#tempat').val('');
    });
    }); // end of document ready
</script>