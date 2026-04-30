<?php
/**
 * View for Usulan Kegiatan
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 16-04-2024  Devita		Initial 
 */
?>

<div class="modal-header btn-success">
    <div style="float:right"><button type="button" class="btn" data-dismiss="modal" aria-hidden="true"><i class="icon-remove"></i></button></div>
    <h3 id="labelPassphrase" style="text-align: center;">Form Konfirmasi Passphrase</h3>
</div>
<div class="modal-body">
    <form class="form-horizontal" id="formPassphrase">
        <div class="control-group">
            <p id="msgPassphrase" style="line-height: 1.5; text-align: center;"></p>
                <input id="passphrase" type="password" name="passphrase" class="input-block-level" required placeholder="Silakan masukkan passphrase anda">
        </div>
        
    </form>
</div>
<div class="modal-footer">
    <button type="button" class="btn" data-dismiss="modal" aria-hidden="true" id="btnTutupPassphrase"><i class="fa fa-lg fa-close"></i> Batal</button>
    <button type="button" class="btn btn-primary"  aria-hidden="true" id="btnConfirmPassphrase" ><i class="fa fa-lg fa-unlock-alt"></i> OK</button>
</div>
