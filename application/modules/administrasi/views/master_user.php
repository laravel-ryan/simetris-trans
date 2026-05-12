<style>


    #progressBar {
        height: 4px;
        width: 50%;
        margin-top: 0.6em;
        border-radius:50px;
        border:2px solid #ddd
    }

    .progress{
        margin: 5px;
        width: 66%;
        height: 4px;
    }

    #progress-bar-pwd {
        width: 0%;
        height: 100%;
        transition: width 500ms linear;
        border-radius:50px;
        box-shadow:0px 1px 5px #555
    }

    .progress-bar-danger {
        background: #d00 !important;
    }

    .progress-bar-warning {
        background: #f50 !important;
    }

    .progress-bar-info {
        background: #b5ff00 !important;
    }

    .progress-bar-success {
        background: #79d979 !important;
    }

    ul {list-style-type:none;}
    #main_ul_satker {
        margin-left: -24px;
    }
    #tableUser td {
        vertical-align: middle;
    }
    label {
        display: inline;
    }
    .radio input[type="radio"], .checkbox input[type="checkbox"] {
        float: none;
    }
    .field-icon {
      float: right;
      margin-left: -25px;
      margin-top: -25px;
      position: relative;
      z-index: 2;
  }

  .control-group {
    margin-bottom: 8px !important;
}
.control-group input{
    padding: 8px;
    font-size: 12px;
}

input.btn.btn-success, button.btn {
    padding: 6px;
    font-size: 11px;
}

.control-group label{
    font-size: 11px;
}

.well{
    padding: 15px;
}
.btn-group{
    margin-bottom: 10px!important;
}
#validPasswordRe{
    margin-top: 2px;
}
.alert-block {
    line-height: 2;
}
</style>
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
        <form class="form-horizontal" action="<?php echo site_url('administrasi/mst/mst_user') ?>" method="post" id="formUser">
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
                    <input type="hidden" name="group" id="inputGrup" class="span8">
                    <?php //showDropdownListGroup(null,'name="group[]" id="inputGrup" multiple="multiple" class="span8"') ?> <i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="satker">Unit</label>
                <div class="controls" id="satkertree">
                    <?php //showMultiSelectUnitByPrivilege(); //showDropdownSatker() //showDropdownListUnit() ?> <!--<i class="icon-asterisk"></i>-->
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="pegawai">Status Pegawai</label>
                <div class="controls">
                    <label class="radio">
                      <input type="radio" name="status_pegawai" class="option-status" id="status_pegawai_rs" value="pegawai" checked>
                      Pegawai RS
                  </label>
                  <label class="radio">
                      <input type="radio" name="status_pegawai" class="option-status" id="status_pegawai_non_rs" value="residen">
                      Pegawai Non RS/Residen
                  </label>
              </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="pegawai">Nama Pegawai</label>
            <div class="controls">
                <input type="text" id="idPegawai" name="pegawai" class="select2 span8"> <i class="icon-asterisk"></i>
            </div>
        </div>
        <div class="control-group">
            <label class="control-label" for="inputEmail">Email User</label>
            <div class="controls">
                <input type="email" id="inputEmail" placeholder="Email" name="email">
            </div>
        </div>


        <div class="control-group">
            <label class="control-label" for="inputPassword">Password</label>
            <div class="controls">
                <div class="row-fluid">
                    <div class="span4">
                        <div class="input-append">
                         <input type="password" id="inputPassword" name="password">
                         <button class="btn btn-eye" onClick="showPassword()" type="button"><i class="icon-eye-open"></i></button>
                     </div>
                     <i class="icon-asterisk"></i>
                     <p class="help-block"></p>
                     <div class="progress progress-danger">
                        <span class="bar" style="width: 0%" id="progress-bar-pwd"></span>
                    </div>
                </div>
                

            </div>
        </div>
    </div>

    <div class="control-group">
        <label class="control-label" for="inputConfPass">Konfirmasi Password</label>
        <div class="controls">
            <div class="row-fluid">
                <div class="span4">
                 <div class="input-append">
                  <input type="password" id="inputConfPass" name="passwordconf" data-validation-match-match="password"> 
                  <button class="btn btn-eye-confirm" onClick="showConfirmPassword()" type="button"><i class="icon-eye-open"></i></button>
              </div>
              <i class="icon-asterisk"></i>
              <p class="help-block"></p>
               <span id="validPasswordRe" class=""></span>
          </div>

        
    </div>
</div>
</div>
<div class="control-group">
    <label class="control-label" for="inputIsAktif">Is Aktif ?</label>
    <div class="controls">
        <input type="checkbox" id="inputIsAktif" name="aktif">
    </div>
</div>
<div class="control-group">

    <div class="controls">
        <input class="btn btn-success" type="submit" value="Simpan">
        <button class="btn" type="button" id="reset">Reset</button>
        <button class="btn btn-danger" type="button" id="cancel">Batal</button>
    </div>
</div>

</form>
<div class="alert alert-block">            
    <span class="badge badge-warning">Aturan Password :</span><br>
    <span class="">- Berjumlah 8 karakter atau lebih.</span><br>
    <span class="">- Terdiri dari kombinasi huruf besar, huruf kecil, dan angka.</span><br>
    <span class="">- Menggunakan karakter tanda baca Contoh: !@#$%^&*()-=_+<>? " '{} dan sejenisnya.</span><br>
    <span class="">- (Apabila tidak menggunakan karakter tanda baca maka jumlah karakter pada password minimal berjumlah 10 karakter.)</span><br>
</div>
</div>

<div class="bs-docs-example">
    <table class="table table-bordered table-hover" id="tableUser">
        <thead>
            <tr>
                <th>#</th>
                <th>Username</th>
                <th>Nama Lengkap</th>
                <th>Nama Group</th>
                <th>Tipe Pegawai</th>
                <th>Is Active</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($list_user)) {
                $number = 0;
                foreach ($list_user as $lu) {
                    switch ($lu->mu_isaktif) {
                        case TRUE:
                        $isaktif = '<span class="label label-success">Aktif</span>';
                        break;

                        case FALSE:
                        $isaktif = '<span class="label label-important">In Aktif</span>';
                        break;
                    }
                    $number++;
                    $tipe_pegawai = ($lu->mu_is_resident) ? 'Residen' : '';

                    echo '<tr id="' . $lu->mu_userid . '">
                    <td>' . $number . '</td>
                    <td>' . $lu->mu_username . ' - '. $lu->mu_userid .'</td>
                    <td>' . $lu->mu_namalengkap . '</td>
                    <td>' . $lu->mg_namegroup . '</td>
                    <td>' . $tipe_pegawai . '</td>
                    <td>' . $isaktif . '</td>
                    </tr>';
                }
            }
            ?>
        </tbody>
    </table>
</div>
</section>

<div class="modalContainer">
    <div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
        <div class="spinner"></div>
        <div class="div-notif">
            <span id="loading-notif" class="label label-important">Loading Data</span>
        </div>
    </div>
</div>

<link rel="stylesheet" href="<?php echo base_url('assets/css/jquery.bonsai.css') ?>">
<script type="text/javascript" src="<?php echo base_url('assets/js/jquery.bonsai.js') ?>"></script>
<script type="text/javascript" src="<?php echo base_url('assets/js/jquery.qubit.js') ?>"></script>
<script type="text/javascript" src="<?php echo base_url('assets/js/jquery.json-list.js') ?>"></script>

<script type="text/javascript">
    var oTable;
    function showPassword(){
        var $pwd = $("#inputPassword");
        if ($pwd.attr('type') === 'password') {
            $pwd.attr('type', 'text');
            $(".btn-eye").html('<i class="icon-eye-close"></i>');
        } else {
            $pwd.attr('type', 'password');
            $(".btn-eye").html('<i class="icon-eye-open"></i>');
        }
    };

    function showConfirmPassword(){
        var $pwd = $("#inputConfPass");
        if ($pwd.attr('type') === 'password') {
            $pwd.attr('type', 'text');
            $(".btn-eye-confirm").html('<i class="icon-eye-close"></i>');
        } else {
            $pwd.attr('type', 'password');
            $(".btn-eye-confirm").html('<i class="icon-eye-open"></i>');
        }
    };


    $( document ).ready(function() {


        $(document).on('change', "#satkertree", function() {
            changeIndeterminate('#satkertree');
        });
        loadDropdownTree();

        var $inputGroup = $('#inputGrup').select2({
            minimumInputLength: 1,
            multiple: true,
            ajax: {
                url: "<?php echo site_url('administrasi/mst/listgroup'); ?>",
                dataType: 'json',
                data: function(term, page) {
                    return {
                        q: term
                    };
                },
                results: function(data, page) {
                    return {
                        results: data
                    };
                }
            }
        });

        $('#status_pegawai_rs').click();

        gShowLoading('Loading')
        $.ajax({
            url: '<?php echo site_url('administrasi/mst/listuser') ?>',
            type: 'GET',
            dataType: 'json',
            data: {},
        }).done(function(res) {
            oTable = $('#tableUser').dataTable({
                "data": res,
                "columns": [
                    {
                        data: null,
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        } 
                    },
                    {
                        data: 'mu_username',
                        render: function (data, type, row, meta) {
                            return data+' - '+row.MU_USERID;
                        } 
                    },
                    { data: 'mu_namalengkap' },
                    { data: 'mg_namegroup' },
                    { 
                        data: 'mu_is_resident',
                        render: function (data, type, row, meta) {
                            if (data == '1') {
                                return 'Residen';
                            } else {
                                return '';
                            }
                        } 
                    },
                    {
                        data: 'mu_isaktif',
                        render: function (data, type, row, meta) {
                            if (data == '1') {
                                return '<span class="label label-success">Aktif</span>';
                            } else {
                                return '<span class="label label-important">Inaktif</span>';
                            }
                        } 
                    },

                ],
                // "aLengthMenu": [[5, 10, 25, 50], [5, 10, 25, 50]],
                // "aoColumns": [{ sWidth: '20px' },null,null,null,null,null],
                // "sDom": "<'row-fluid'<'span6'l><'span6'f>r>t<'row-fluid'<'span6'i><'span6'p>>",
                // "sPaginationType": "full_numbers",
                // "iDisplayLength": 10,
                // "sWrapper": "dataTables_wrapper form-inline",
                "fnDrawCallback": function() {
                    $("table tr").click(function (e) {
                        var data = oTable.fnGetData( $(this) );
                        var id = data.mu_userid;
                        $.ajax({
                            type: "POST",
                            url: "<?php echo site_url('administrasi/mst/getuser'); ?>",
                            data: "id="+ id,
                            success: function(data){
                                var json = $.parseJSON(data);

                                disableForm('formUser');
                                $("#inputUsername").val(json.mu_username);
                                $("#inputNamaLengkap").val(json.mu_namalengkap);
                                
                                // $inputGroup.data(json.group_list).trigger("change");
                                $inputGroup.select2("data",json.group_list);

                                $("#satker").val(json.mst_unit_msu_kode);
                                $("#inputEmail").val(json.mu_email);
                                $("#idUser").val(json.mu_userid);
                                
                                if (json.mu_is_resident == '1') {
                                    $('#status_pegawai_non_rs').prop('checked',true);
                                    $('#status_pegawai_non_rs').click();
                                    if (json.mst_peg_res_mpres_kode != null) {
                                        $("#idPegawai").select2("data", {id: json.mst_peg_res_mpres_kode, text: json.nama_residen});  
                                    }
                                } else {
                                    $('#status_pegawai_rs').prop('checked',true);
                                    $('#status_pegawai_rs').click();
                                    if (json.mst_peg_mpg_kode != null) {
                                        $('#idPegawai').select2("data", {id: json.mst_peg_mpg_kode, text: json.nama_pegawai});
                                    };
                                }

                                groupPrivilege = json.mst_unit_user;
                                arrGroupPrivilege = new Array();
                                if(groupPrivilege != null) {
                                    arrGroupPrivilege = groupPrivilege.split('#');
                                }
                                
                                loadDropdownTree(json.mu_userid);

                                if(json.mu_isaktif == 1){
                                    $("#inputIsAktif").prop("checked", true);
                                }else{
                                    $("#inputIsAktif").prop("checked", false);
                                }
                            }
                        });
                        e.stopImmediatePropagation();
                    });
                }
            });
        }).fail(function() {
        }).always(function() {
            gHideLoading()
        });
        

        $("#addbutton").click(function (e) {
            $("#inputUsername").val('');
            $("#inputNamaLengkap").val('');
            $("#inputGrup").val('');
            $("#satker").val('');
            $("#inputEmail").val('');
            $("#idUser").val('');
            $('#idPegawai').select2("val", "");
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
                var id = $('#idUser').val();
                var username = $('#inputUsername').val();
                if(confirm('anda yakin ingin menghapus user '+username+'?')) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id : id},
                        url: "<?php echo site_url('administrasi/mst/del_user'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('administrasi/mst/mst_user'); ?>";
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
            $("#satker").val('');
            $("#inputEmail").val('');
            $("#inputPassword").val('');
            $("#inputConfPass").val('');
            $('#idPegawai').select2("val", "");
        });

        $("#cancel").click(function (e) {
            $("#inputUsername").val('');
            $("#inputNamaLengkap").val('');
            $("#inputGrup").val('');
            $("#satker").val('');
            $("#inputEmail").val('');
            $("#inputPassword").val('');
            $("#inputConfPass").val('');
            $('#idPegawai').select2("val", "");
            disableForm('formUser');
            document.getElementById('inputPassword').required = false;
            document.getElementById('inputConfPass').required = false;
        });

        $('.option-status').on('click', function(){
            var value = $(this).val();
            $("#idPegawai").select2({
                placeholder: "Ketik Nama Pegawai atau Nomor NIP",
                minimumInputLength: 1,
                ajax: {
                    url: "<?php echo site_url('administrasi/mst/get_list_pegawai') ?>",
                    dataType: 'json',
                    type: 'POST',
                    data: function (term) {
                        return {
                            q: term, // search term
                            status : value,
                        };
                    },
                    results: function (data) {
                        console.log(data);
                        return {results: data};
                    }
                },
            });
        });
    });

    function loadDropdownTree(user_id){
        $.ajax({
            url: "<?php echo site_url('administrasi/mst/load_dropdown_tree_user') ?>",
            type: 'POST',
            dataType: 'json',
            data: {user_id:user_id},
        })
        .done(function(response) {
            listSatkerJSON = $.parseJSON(response.listSatkerJSON);
            
            var jsonTree = buildJsonTree(listSatkerJSON,'00');

            $('#satkertree').html(jsonToChecboxList(jsonTree)).find('> ol').bonsai({
                expandAll: false, // expand all items
                expand: null, // optional function to expand an item
                collapse: null, // optional function to collapse an item
                addExpandAll: true, // add a link to expand all items
                addSelectAll: false, // add a link to select all checkboxes
                selectAllExclude: null, // a filter selector or function for selectAll
                idAttribute: 'id', // which attribute of the list items to use as an id
                createInputs: 'checkbox',
                checkboxes: true,
                handleDuplicateCheckboxes: false
            });
            changeIndeterminate('#satkertree');
        })
        .fail(function(jqXHR, textStatus) {

        })
        .always(function() {

        });
    }

    function changeIndeterminate(el) { <?php // disabled by request from Mas Amir http://mantis.simetris.net/bt/view.php?id=5070 ?>
        // var uncheckedIndeterminate = $(el + " [type=checkbox]:not(:checked):indeterminate");
        // uncheckedIndeterminate.each(function() {
        //     var current = $(this);
        //     current.prop("indeterminate", false);
        //     current.prop("checked", true);
        // })
    }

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
        var elmSelect2 = $("div[id^=s2id]");
        if (elmSelect2.length) {
            elmSelect2.each(function() {
                $(this).select2('enable',false);
            });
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
        var elmSelect2 = $("div[id^=s2id]");
        if (elmSelect2.length) {
            elmSelect2.each(function() {
                $(this).select2('enable',true);
            });
        }
    }

    window.onload = disableForm('formUser');

    var gScore = 0;
    jQuery.strength = function(element, password) {
        var desc = [{'width':'0px'}, {'width':'20%'}, {'width':'40%'}, {'width':'60%'}, {'width':'80%'}, {'width':'100%'}];
        var descClass = ['', 'progress-bar-danger', 'progress-bar-danger', 'progress-bar-warning', 'progress-bar-warning', 'progress-bar-success'];
        var score = 0;

        //Jika Password Lebih Dari 6 Karakter Tambah Skor
        if(password.length >= 8){ 
            score++;
        }

        //Jika Password Terdapat Huruf Kecil dan Besar Tambah Skor
        if ((password.match(/[a-z]/))){ 
            score++;
        }

        //Jika Password Terdapat Huruf Kecil dan Besar Tambah Skor
        if ((password.match(/[A-Z]/))){ 
            score++;
        }

        //Jika Password Terdiri dari Angka
        if(password.match(/\d+/)){
            score++;
        }

        //Jika Password Terdapat Simbol
        if(password.match(/.[!,@,#,$,%,^,&,*,?,_,~,-,(,)]/)){
            score++;
        }

        //Jika Password Lebih dari 10 Karakter  
        if (password.length >= 10){
            score++;
        }

        gScore = score;

        element.removeClass('progress-bar-danger');
        element.removeClass('progress-bar-warning');
        element.removeClass('progress-bar-info');
        element.removeClass('progress-bar-success');
        element.addClass(descClass[score] ).css(desc[score]);
    };

    jQuery(function() {
        jQuery("#inputPassword").keyup(function() {
            jQuery.strength(jQuery("#progress-bar-pwd"), jQuery(this).val());
        });
    });

    jQuery("#inputConfPass, #inputPassword").keyup(function() {
        var pwd = $('#inputPassword').val();
        var pwdRe = $('#inputConfPass').val();
        if(pwdRe.length > 0){
            if(pwd == pwdRe){               
                $('#validPasswordRe').html('<span class="badge badge-success">Password sesuai</span>');
            }else{
                $('#validPasswordRe').html('<span class="badge badge-warning">Password tidak sesuai</span>');
            }
        }else{
            $('#validPasswordRe').html('<span class=""></span>');
        }
    });

    $(document).ready(function () {
        $('#formUser').submit(function () {
            var pwd = $('#inputPassword').val();
            var pwdRe = $('#inputConfPass').val();
            if(pwd.length > 0){
                if(pwdRe.length > 0){
                    if(pwd != pwdRe){
                        bootbox.alert('Password dan Konfirmasi Password tidak sesuai');
                        return false;
                    }
                }else{
                    bootbox.alert('Konfirmasi Password kosong');
                    return false;
                }
                if(gScore < 5){
                    bootbox.alert('Password Lemah, silahkan ganti');
                    return false;
                }
            }
        });

        // $('#btnInfoPwd').popover();
    });

</script> 

