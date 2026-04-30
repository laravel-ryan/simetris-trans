<style>
    .modal-pup-up-login{
        margin-left: -150px;
        width: 350px ;
    }
/*    .title{
        width: 10px;
    }*/
</style>
<div id="modalVerifikasiAkses" class="modal hide fade modal-pup-up-login" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-body" style="text-align: center;">
        <form id="formVerifikasiAkses">
            <div class="span6 row-fluid" style="margin-left:-15px; margin-top:-16px;  width:350px; height:180px; border: 1px solid; border-radius: 4px 4px 4px 4px; background-color: #fff;">
                <div class="span12 btn-inverse"><p style="margin: 9px auto auto 10px;">Login Verifikasi</p></div>
                <div class="span12 row-fluid" style="padding-left:18px; padding-top:26px; margin-left:6px">
                    <table>
                        <tr>
                            <td class="title">Username</td>
                            <td><input type="text" name="userVerifikasi" id="userVerifikasi" class="input-medium" required/></td>
                        </tr>
                        <tr>
                            <td class="title">Password</td>
                            <td><input type="password" name="passwordVerifikasi" id="passwordVerifikasi" class="input-medium" required/></td>
                        </tr>
                    </table>
                </div>
                <div class="span12 row-fluid" style="margin-top: 10px;">
                    <input type="submit" id="btnProsesVerifikasi" class="btn btn-login btn-primary" value="Ok" />
                    <input type="button" id="btnbatalVerifikasi" class="btn btn-login" data-dismiss="modal" value="Batal" />
                </div>
                <div>
                    <span id="messageVerifikasi" style="display: none;"></span>
                </div>
            </div>
        </form>

    </div>

</div>

<script>
    $(document).on("keydown", "input,select,textarea", function(event) {
        if (event.keyCode === 13) {
            /*
             * FITUR FORM ENTER
             * @type @exp;@call;$@call;find
             */
            var formInput = $('#formVerifikasiAkses').find('input,select,textarea');
            var idx = formInput.index(this);
            if (idx > -1 && (idx + 1 < formInput.length)) {
                var nextInput = formInput[idx + 1];
                while ((nextInput.disabled || nextInput.type === "hidden") && (idx + 1 < formInput.length)) {
                    idx++;
                    nextInput = formInput[idx + 1];
                }
                nextInput.focus();
            }
            return false;
        }
    });

    $(document).on('show', '#modalVerifikasiAkses', function() {
        $('#userVerifikasi').val('');
        $('#passwordVerifikasi').val('');
        $('#messageVerifikasi').hide();
    });
</script>