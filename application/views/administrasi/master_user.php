<!-- Overview
================================================== -->
<section id="overview">
    <?php
    if (!empty($message)) {
        switch ($message[0]) {
            case '0':
                echo'<div class="alert alert-error">
    						' . $message[1] . '
    					</div>';
                break;

            case '1':
                echo'<div class="alert alert-success">
    						' . $message[1] . '
    					</div>';
                break;
        }
    }
    ?>
    <div class="btn-group">
        <button class="btn btn-primary" type="button" id="addbutton"><i class="icon-plus"></i> Tambah Baru</button>
        <button class="btn btn-warning" type="button" id="editbutton"><i class="icon-edit"></i> Ubah</button>
        <button class="btn btn-danger" type="button" id="delbutton"><i class="icon-trash"></i> Hapus</button>
    </div>
    <div class="well">
        <h3 id="formPosition">Tambah/Ubah User</h3>
        <form class="form-horizontal" action="<?php echo site_url('administrasi/master/mst_user') ?>" method="post" id="formUser">
            <input type="hidden" name="id" id="idUser" value="">
            <input type="hidden" name="formaction" id="formAction" value="">
            <div class="control-group">
                <label class="control-label" for="inputUsername">Username</label>
                <div class="controls">
                    <input type="text" id="inputUsername" placeholder="Username" name="username" required> <i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputNamaLengkap">Nama Lengkap</label>
                <div class="controls">
                    <input type="text" id="inputNamaLengkap" placeholder="Nama Lengkap" name="namalengkap" required> <i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputGrup">Grup User</label>
                <div class="controls">
                    <?php show_dropdown_list_group() ?> <i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputUnit">Unit</label>
                <div class="controls">
                    <?php show_dropdown_list_unit() ?> <i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputEmail">Email User</label>
                <div class="controls">
                    <input type="email" required id="inputEmail" placeholder="Email" name="email"> <i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputPassword">Password</label>
                <div class="controls">
                    <input type="text" id="inputPassword" name="password"> <i class="icon-asterisk"></i>
                    <p class="help-block"></p>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputConfPass">Konfirmasi Password</label>
                <div class="controls">
                    <input type="text" id="inputConfPass" name="passwordconf" data-validation-match-match="password"> <i class="icon-asterisk"></i>
                    <p class="help-block"></p>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputIsAktif">Is Aktif</label>
                <div class="controls">
                    <input type="radio" id="inputIsAktif" name="aktif" value="1"> Ya
                    <input type="radio" id="inputIsAktif" name="aktif" value="0"> Tidak
                </div>
            </div>

            <input class="btn btn-success" type="submit" value="Simpan">
            <button class="btn" type="button" id="reset">Reset</button>
            <button class="btn btn-danger" type="button" id="cancel">Batal</button>
        </form>
    </div>
    <form class="form-search">
        <input type="text" class="input-medium search-query" placeholder="Nama Group">
        <button type="submit" class="btn">Search</button>
    </form>
    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Username</th>
                <th>Nama Lengkap</th>
                <th>Nama Group</th>
                <th>Is Active</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($list_user)) {
                $number = 0;
                foreach ($list_user as $lu) {
                    switch ($lu->MU_ISAKTIF) {
                        case TRUE:
                            $isaktif = '<span class="label label-success">Aktif</span>';
                            break;

                        case FALSE:
                            $isaktif = '<span class="label label-important">In Aktif</span>';
                            break;
                    }
                    $number++;
                    echo '<tr id="' . $lu->MU_USERID . '">
				          <td>' . $number . '</td>
				          <td>' . $lu->MU_USERNAME . '</td>
				          <td>' . $lu->MU_NAMALENGKAP . '</td>
				          <td>' . $lu->MG_NAMEGROUP . '</td>
				          <td>' . $isaktif . '</td>
				        </tr>';
                }
            }
            ?>
        </tbody>
    </table>
</section>

<script type="text/javascript">
    $(function () {
        $("table tr").click(function (e) {
            var id = $(this).attr("id");
            $.ajax({
                type: "POST",
                url: "<?php echo site_url('administrasi/master/getuser'); ?>",
                data: "id="+ id,
                success: function(data){
                    var json = $.parseJSON(data);
                    disableForm('formUser');
                    $("#inputUsername").val(json.MU_USERNAME);
                    $("#inputNamaLengkap").val(json.MU_NAMALENGKAP);
                    $("#inputGrup").val(json.MST_GROUP_MG_ID);
                    $("#inputUnit").val(json.MST_UNIT_MSU_KODE);
                    $("#inputEmail").val(json.MU_EMAIL);
                    $("#idUser").val(json.MU_USERID);
                }
            });
        });

        $("#addbutton").click(function (e) {
            enableForm('formUser');   
            $("#formAction").val('add');
            $("#formPosition").html('Tambah User');
        });

        $("#editbutton").click(function (e) {
            enableForm('formUser');
            $("#formAction").val('edit');
            $("#formPosition").html('Edit User');
        });
    
        $(document).on("click", "button#delbutton", function() {
            if($('#idUser').val()=='') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                id = $('#idUser').val();
                confirm = confirm('anda yakin ingin menghapus data ini?');
                if(confirm == true) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id : id},
                        url: "<?php echo site_url('administrasi/master/del_user'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('administrasi/master/mst_user'); ?>";
                        },
                        error: function() {
                            alert('stuck!');
                        }
                    });
                } else {
                }
            }
        });

        $("#reset").click(function (e) {
            $("#inputUsername").val('');
            $("#inputNamaLengkap").val('');
            $("#inputGrup").val('');
            $("#inputUnit").val('');
            $("#inputEmail").val('');
            $("#inputPassword").val('');
            $("#inputConfPass").val('');
        });

        $("#cancel").click(function (e) {
            $("#inputUsername").val('');
            $("#inputNamaLengkap").val('');
            $("#inputGrup").val('');
            $("#inputUnit").val('');
            $("#inputEmail").val('');
            $("#inputPassword").val('');
            $("#inputConfPass").val('');
            disableForm('formUser');
            document.getElementById('inputPassword').required = false;
            document.getElementById('inputConfPass').required = false;
        });
    });
    
    function disableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = true;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = true;
        }
    }

    function enableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = false;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = false;
        }
    }

    window.onload = disableForm('formUser');
</script>