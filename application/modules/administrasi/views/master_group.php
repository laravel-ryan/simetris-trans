<link href="<?php echo base_url() ?>assets/css/font-awesome.css" rel="stylesheet">
<style>
ul { list-style-type: none; }
li { padding: 1px 0; }

/*input[type="radio"], input[type="checkbox"] {margin:-4px 0 0 0;}*/
i { cursor: pointer; margin: 1px 0 0 0; position: relative; top: 1px; }
.left-sidebar { max-height: 300px; overflow-y: scroll; }
label { display: inline; }

/********************************************************************/

/* hide input */
input.big:empty { margin-left: -99999px; }

/* style label */
input.big:empty ~ label { position: relative; float: left; line-height: 2.5em; text-indent: 3.25em; margin-top: .3em; cursor: pointer; -webkit-user-select: none; -moz-user-select: none; -ms-user-select: none; user-select: none; }
input.big:empty ~ label:before { position: absolute; display: block; top: 0; bottom: 0; left: 0; content: ''; width: 2.5em; background: #FFF; border-radius: 3px; }

/* toggle hover V*/
input.big-V:empty ~ label:before { position: absolute; display: block; top: 0; bottom: 0; left: 0; content: 'V'; width: 2.5em; background: #FFF; border-radius: 3px; text-indent: .9em; color: #C2C2C2; }
input.big-V:hover:not(:checked) ~ label:before { content: 'V'; text-indent: .9em; color: #7E7A7A; }
input.big-V:hover:not(:checked) ~ label { color: #888; }

/* toggle on */
input.big-V:checked ~ label:before { content: 'V'; text-indent: .9em; color: #fff; background-color: #BB15FF; }
input.big-V:checked ~ label { color: #777; }

/* toggle hover A*/
input.big-A:empty ~ label:before { position: absolute; display: block; top: 0; bottom: 0; left: 0; content: 'A'; width: 2.5em; background: #FFF; border-radius: 3px; text-indent: .9em; color: #C2C2C2; }
input.big-A:hover:not(:checked) ~ label:before { content: 'A'; text-indent: .9em; color: #7E7A7A; }
input.big-A:hover:not(:checked) ~ label { color: #888; }

/* toggle on */
input.big-A:checked ~ label:before { content: 'A'; text-indent: .9em; color: #fff; background-color: #0059CC; }
input.big-A:checked ~ label { color: #777; }

/* toggle hover E*/
input.big-E:empty ~ label:before { position: absolute; display: block; top: 0; bottom: 0; left: 0; content: 'E'; width: 2.5em; background: #FFF; border-radius: 3px; text-indent: .9em; color: #C2C2C2; }
input.big-E:hover:not(:checked) ~ label:before { content: 'E'; text-indent: .9em; color: #7E7A7A; }
input.big-E:hover:not(:checked) ~ label { color: #888; }

/* toggle on */
input.big-E:checked ~ label:before { content: 'E'; text-indent: .9em; color: #fff; background-color: #F99F1E; }
input.big-E:checked ~ label { color: #777; }

/* toggle hover D*/
input.big-D:empty ~ label:before { position: absolute; display: block; top: 0; bottom: 0; left: 0; content: 'D'; width: 2.5em; background: #FFF; border-radius: 3px; text-indent: .9em; color: #C2C2C2; }
input.big-D:hover:not(:checked) ~ label:before { content: 'D'; text-indent: .9em; color: #7E7A7A; }
input.big-D:hover:not(:checked) ~ label { color: #888; }

/* toggle on */
input.big-D:checked ~ label:before { content: 'D'; text-indent: .9em; color: #fff; background-color: #CD433D; }
input.big-D:checked ~ label { color: #777; }

/* toggle hover P*/
input.big-P:empty ~ label:before { position: absolute; display: block; top: 0; bottom: 0; left: 0; content: 'P'; width: 2.5em; background: #FFF; border-radius: 3px; text-indent: .9em; color: #C2C2C2; }
input.big-P:hover:not(:checked) ~ label:before { content: 'P'; text-indent: .9em; color: #7E7A7A; }
input.big-P:hover:not(:checked) ~ label { color: #888; }

/* toggle on */
input.big-P:checked ~ label:before { content: 'P'; text-indent: .9em; color: #fff; background-color: #8E8E8E; }
input.big-P:checked ~ label { color: #777; }

/* toggle hover O*/
input.big-O:empty ~ label:before { position: absolute; display: block; top: 0; bottom: 0; left: 0; content: '\2714'; width: 2.5em; background: #FFF; border-radius: 3px; text-indent: .9em; color: #C2C2C2; }
input.big-O:hover:not(:checked) ~ label:before { content: '\2714'; text-indent: .9em; color: #7E7A7A; }
input.big-O:hover:not(:checked) ~ label { color: #888; }

/* toggle on */
input.big-O:checked ~ label:before { content: '\2714'; text-indent: .9em; color: #fff; background-color: #04BD33; }
input.big-O:checked ~ label { color: #777; }

/* toggle hover N*/
input.big-N:empty ~ label:before { position: absolute; display: block; top: 0; bottom: 0; left: 0; content: 'X'; width: 2.5em; background: #FFF; border-radius: 3px; text-indent: .9em; color: #C2C2C2; }
input.big-N:hover:not(:checked) ~ label:before { content: 'X'; text-indent: .9em; color: #7E7A7A; }
input.big-N:hover:not(:checked) ~ label { color: #888; }

/* toggle on */
input.big-N:checked ~ label:before { content: 'X'; text-indent: .9em; color: #fff; background-color: #303030; }
input.big-N:checked ~ label { color: #777; }

/* radio focus */
input.big:focus ~ label:before { box-shadow: 0 0 0 3px #999; }
label.blank { min-width: inherit !important; margin-right: -7px; }
.table-hover tbody tr:hover > td, .table-hover tbody tr:hover > th { background-color: #DAD4CB !important; }
.checkboxdiv { float: left; }
#modultree ol li ol { float: left; margin-left: 1em; }
#modultree li .thumb { margin: 1em 0 0 -1.2em; }
#modultree .alert { padding: 0px 35px 0px 14px; }
.child-label { font-weight: 800; }
.check-all-button .checkboxdiv { margin-top: -4px; }
.btn-save-privileges { float: right; margin-top: -23px; margin-right: 16px; }
.accordion-toggle { background-color: #000; color: #fff; }
a:hover, a:focus { color: #FFCB00; text-decoration: underline; }
.customtooltip { display: inline; position: relative; z-index: 999; }

/* Gap filler */
.customtooltip::after { content: ''; position: absolute; width: 100%; height: 20px; bottom: 100%; left: 50%; pointer-events: none; -webkit-transform: translateX(-50%); transform: translateX(-50%); }
.customtooltip:hover::after, .customtooltip.hovered::after { pointer-events: auto; }

/* customTooltip */
.customtooltip-content { position: absolute; z-index: 9999; width: 226px; left: 50%; bottom: 100%; font-size: 16px; line-height: 1.4; text-align: center; font-weight: 400; color: #fffaf0; background: transparent; opacity: 0; margin: 0 0 20px -113px; cursor: default; pointer-events: none; font-family: cursive; -webkit-font-smoothing: antialiased; -webkit-transition: opacity 0.3s 0.3s; transition: opacity 0.3s 0.3s; }
.customtooltip:hover .customtooltip-content, .customtooltip.hovered .customtooltip-content { opacity: 1; pointer-events: auto; -webkit-transition-delay: 0s; transition-delay: 0s; }
.customtooltip-content span { display: block; }
.customtooltip-text { border-bottom: 10px solid #81CF81; overflow: hidden; -webkit-transform: scale3d(0, 1, 1); transform: scale3d(0, 1, 1); -webkit-transition: -webkit-transform 0.3s 0.3s; transition: transform 0.3s 0.3s; }
.customtooltip:hover .customtooltip-text, .customtooltip.hovered .customtooltip-text { -webkit-transition-delay: 0s; transition-delay: 0s; -webkit-transform: scale3d(1, 1, 1); transform: scale3d(1, 1, 1); }
.customtooltip-inner { background: rgb(88, 176, 88); padding: 20px; -webkit-transform: translate3d(0, 100%, 0); transform: translate3d(0, 100%, 0); webkit-transition: -webkit-transform 0.3s; transition: transform 0.3s; }
.customtooltip:hover .customtooltip-inner, .customtooltip.hovered .customtooltip-inner { -webkit-transition-delay: 0.3s; transition-delay: 0.3s; -webkit-transform: translate3d(0, 0, 0); transform: translate3d(0, 0, 0); }

/* Arrow */
.customtooltip-content::after { content: ''; bottom: -20px; left: 50%; border: solid transparent; height: 0; width: 0; position: absolute; pointer-events: none; border-color: transparent; border-top-color: #81CF81; border-width: 10px; margin-left: -10px; }
@-moz-document url-prefix() {
  .checkboxdiv { margin-right: 30px; }
  label.blank { white-space: nowrap; }
  #modultree ol li ol { float: none; margin-left: 0; margin-top: 40px; }
}
.text-save-privileges { font-weight: bolder; }
</style>

<span class="blinker right">MANAJEMEN GROUP</span>
<div id="loading" class="modal progress progress-striped active hide" role="dialog" aria-hidden="false">
    <div class="bar" style="width: 100%;"></div>
</div>
<div class="btn-group">
    <!-- <button class="btn btn-info" type="button" data-toggle="modal" data-target="#modalListGroup"><i class="icon-search"></i> Cari Data Group</button> -->
    <a href="<?php echo site_url('administrasi/mst/mst_group') ?>" class="btn btn-primary" type="button" id="addbutton"><i class="icon-plus"></i> Tambah Baru</a>
    <button class="btn btn-warning" type="button" id="editbutton"><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="delbutton"><i class="icon-trash"></i> Hapus</button>
</div>
<div class="well">
    <h3 id="formPosition" class="hide">Tambah/Ubah Grup</h3>
    <form class="form-horizontal" method="post" id="formGroup">
        <input type="hidden" name="idGroup" id="idGroup" value="">
        <input type="hidden" name="formaction" id="formAction" value="add">
        <div class="control-group">
            <label class="control-label" for="inputNamaGrup">Nama Grup</label>
            <div class="controls">
                <input type="text" id="inputNamaGrup" placeholder="Nama Grup" name="groupname" required> <i class="icon-asterisk"></i>
            </div>
        </div>
        <input type="hidden" name="application" id="application" value="31">
        <!-- <div class="control-group">
            <label class="control-label" for="inputDeskripsi">Application Default</label>
            <div class="controls">
                <?php //showDropdownApplication(); ?>
            </div>
        </div> -->
        <div class="control-group">
            <label class="control-label" for="inputDeskripsi">Deskripsi</label>
            <div class="controls">
                <textarea id="inputDeskripsi" name="groupdescription"></textarea>
            </div>
        </div>
        <div class="control-group">
            <label class="control-label" for="isPelayanan">Pelayanan ?</label>
            <div class="controls">
                <input type="checkbox" name="isPelayanan" id="isPelayanan"/>
            </div>
        </div>
        <div class="control-group hide" id="dropdownInstalasi">
            <label class="control-label">List Dropdown Instalasi</label>
            <div class="controls">
                <div id="unittree"></div>
            </div>
            <label class="control-label">Instalasi Default</label>
            <div class="controls">
                <?php show_dropdown_instalasi('id="instalasiDefault" name="instalasiDefault"'); ?>
            </div>
        </div>
        <div class="control-group" id="dropdownSatker">
            <label class="control-label">Satuan Kerja</label>
            <div class="controls">
                <div id="satkertree"></div>
            </div>
            <label class="control-label">Satker Default</label>
            <div class="controls">
                <?php show_dropdown_satker('id="satkerDefault" name="satkerDefault"'); ?>
            </div>
        </div>
        
        <a class="btn btn-success" id="submitFormGroup">Simpan</a>
        <button class="btn" type="button" id="reset">Reset</button>
        <button class="btn btn-danger" type="button" id="cancel">Batal</button>
    
        <div class="accordion" id="accordion2">
            <div class="accordion-group">
                <div class="accordion-heading">
                    <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion2" href="#collapseTwo">
                        Hak Akses Group
                    </a>
                    <a class="customtooltip btn btn-success btn-save-privileges" id="savePrivileges" data-app-id="">
                        <span class="text-save-privileges">Simpan Hak Akses</span>
                        <span class="customtooltip-content">
                            <span class="customtooltip-text">
                                <span class="customtooltip-inner">Klik disini untuk menyimpan perubahan hak akses.</span>
                            </span>
                        </span>
                    </a>
                </div>
                <div id="collapseTwo" class="accordion-body">
                    <div class="accordion-inner">
                        <div class="row">
                            <div class="span3">
                                <div class="left-sidebar">
                                    <table class="table table-bordered table-hover">
                                        <tbody id="listMstApp">
                                            <?php
                                            if (!empty($list_apps)) {
                                                foreach ($list_apps as $la) {
                                                    echo '<tr class="sidebar"><td colspan="10" data-maid="' . $la->ma_id . '" data-name="' . $la->ma_nama . '" class="sidebarLink">' . $la->ma_nama . '</td></tr>';
                                                    echo '</tr>';
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="span9">
                                <div class="check-all-button">
                                    <div class="checkboxdiv"><input type="checkbox" id="check_all_V" class="big big-V check_all_modul" data-privileges="V"><label class="blank" title="View" for="check_all_V">&nbsp;</label></div>
                                    <div class="checkboxdiv"><input type="checkbox" id="check_all_A" class="big big-A check_all_modul" data-privileges="A"><label class="blank" title="Add" for="check_all_A">&nbsp;</label></div>
                                    <div class="checkboxdiv"><input type="checkbox" id="check_all_E" class="big big-E check_all_modul" data-privileges="E"><label class="blank" title="Edit" for="check_all_E">&nbsp;</label></div>
                                    <div class="checkboxdiv"><input type="checkbox" id="check_all_D" class="big big-D check_all_modul" data-privileges="D"><label class="blank" title="Delete" for="check_all_D">&nbsp;</label></div>
                                    <div class="checkboxdiv"><input type="checkbox" id="check_all_P" class="big big-P check_all_modul" data-privileges="P"><label class="blank" title="Print" for="check_all_P">&nbsp;</label></div>
                                    <div class="checkboxdiv"><input type="checkbox" id="check_all_O" class="big big-O check_all_modul" data-privileges="O"><label class="blank" title="Validate" for="check_all_O">&nbsp;</label></div>
                                    <div class="checkboxdiv"><input type="checkbox" id="check_all_N" class="big big-N check_all_modul" data-privileges="N"><label class="blank" title="Cancel Validation" for="check_all_N">&nbsp;</label></div>
                                </div>
                                <div id="modulPrivilegesForm">
                                    <div id="modultree"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<div class="bs-docs-example">
    <table class="table table-bordered table-hover" id="tableGroup">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Grup</th>
                <th>Aplikasi</th>
                <th>Deskripsi Grup</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($list_group)) {
                $number = 0;
                foreach ($list_group as $lg) {
                    $number++;
                    echo '<tr id="' . $lg->mg_id . '">
                              <td>' . $number . '</td>
                              <td>' . $lg->mg_namegroup . '</td>
                              <td>' . $lg->ma_nama . '</td>
                              <td>' . $lg->mg_ketgroup . '</td>
                            </tr>';
                }
            }
            ?>
        </tbody>
    </table>
</div>

<link rel="stylesheet" href="<?php echo base_url('assets/css/jquery.bonsai.css') ?>">
<script type="text/javascript" src="<?php echo base_url('assets/js/jquery.bonsai.js') ?>"></script>
<script type="text/javascript" src="<?php echo base_url('assets/js/jquery.qubit.js') ?>"></script>
<script type="text/javascript" src="<?php echo base_url('assets/js/jquery.json-list.js') ?>"></script>

<script type="text/javascript">
    var privilegeSelection = {};

    function initializePrivilegeSelection() {
        privilegeSelection = {};
        $('#modultree input[type="checkbox"][name]').each(function(){
            privilegeSelection[this.name] = $(this).is(':checked');
        });
    }

    $(document).ready(function() {

        $('#tableGroup').dataTable({
            "aLengthMenu": [[5, 10, 25, 50], [5, 10, 25, 50]],
            "aoColumns": [{ sWidth: '20px' },null,null,null],
            "sDom": "<'row-fluid'<'span6'l><'span6'f>r>t<'row-fluid'<'span6'i><'span6'p>>",
            "sPaginationType": "full_numbers",
            "iDisplayLength": 10,
            "sWrapper": "dataTables_wrapper form-inline",
            "fnDrawCallback": function() {
                
            }
        });

        loadDropdownTree();

        $('.check_all_modul').click(function(){
            var privileges = $(this).data('privileges');
            if($(this).is(':checked')){
                $('#modultree .toggle-'+privileges).prop('checked',true).trigger('change');
            } else {
                $('#modultree .toggle-'+privileges).prop('checked',false).trigger('change');
            }
        });

        $(document).on('change', '#modultree input[type="checkbox"][name]', function(){
            privilegeSelection[this.name] = $(this).is(':checked');
        });

        window.setTimeout(function() {
            $('#savePrivileges').toggleClass("hovered");
            window.setTimeout(function() {
                $('#savePrivileges').toggleClass("hovered");
            }, 6000);
        }, 2000);
    });

    $(document).on('change', "#unittree", function() {
        changeIndeterminate('#unittree');
    });

    $(document).on('change', "#satkertree", function() {
        changeIndeterminate('#satkertree');
    });


    $("#tableGroup tbody").on('click', 'tr', function (e) {
        var id = $(this).attr("id");
        $.ajax({
            type: "POST",
            url: "<?php echo site_url('administrasi/mst/getgroup'); ?>",
            data: "id="+ id,
            success: function(data){
                var json = $.parseJSON(data);
                console.log(json);
                $("#inputNamaGrup").val(json.data.mg_namegroup);
                $("#inputDeskripsi").val(json.data.mg_ketgroup);
                $("#idGroup").val(json.data.mg_id);
                $("#application").val(json.data.mst_application_ma_id);
                if(json.data.mg_is_instalasi_ply === '1'){

                    $("#isPelayanan").prop("checked", true);
                    $("#instalasiDefault").val(json.data.mst_instalasi_mins_kode_def);
                    $("#dropdownInstalasi").show();
                    $("#dropdownSatker").hide();

                }else{
                    $("#isPelayanan").prop("checked", false);
                    $("#satkerDefault").val(json.data.mst_unit_msu_kode_def);
                    $("#dropdownInstalasi").hide();
                    $("#dropdownSatker").show();

                }

                loadDropdownTree(json.data.mg_id, json.data.mg_is_instalasi_ply);

                disableForm('formGroup');
                $('#modultree').html('');
                $('#savePrivileges').html('Simpan Hak Akses');
            }
        });

    });
    
    $('#isPelayanan').on('change', function() { 
        if (!this.checked) {
            $("#dropdownInstalasi").hide();
            disableForm("dropdownInstalasi");
            $("#instalasiDefault").prop('disabled', true);
            $("#dropdownSatker").show();
            enableForm("dropdownSatker");
        }else{
            $("#dropdownInstalasi").show();
            enableForm("dropdownInstalasi");
            $("#instalasiDefault").prop('disabled', false);
            $("#dropdownSatker").hide();
            disableForm("dropdownSatker");
        }
    });

    $('#savePrivileges').on('click', function(){
        savePrivileges($(this).data('app-id'));
    });

    $('.sidebarLink').on('click', function(){
        var text_default = $('#savePrivileges').text();
        var groupname = ' Group '+$('#inputNamaGrup').val();
        var appid = $(this).data('maid');
        var appname = $(this).data('name');
        
        var old_tr = $('#listMstApp').find('tr.info');
        old_td = old_tr.find('td.sidebarLink');
        old_appid = old_td.data('maid');
        old_appname = old_td.data('name');

        $('tr.sidebar').removeClass('info');
        $(this).closest('tr').addClass('info');
        $('#savePrivileges').data('app-id',appid);

        var isDisabled = $('#inputNamaGrup').prop('disabled');
        var id_group_aktif = $('#idGroup').val();

        $('.text-save-privileges').html('Simpan Perubahan Hak Akses '+groupname+' Modul '+$(this).data('name'));
        if ((text_default === 'Simpan Hak Akses' && (id_group_aktif == '' || isDisabled))
            ||
            appid === old_appid
            ||
            (appid !== old_appid && (id_group_aktif == '' || isDisabled))
            ||
            (old_appid == null && (id_group_aktif == '' || isDisabled))) {
            loadModulTree(appid);
        } else {
            bootbox.dialog(
                'Simpan data hak akses modul '+old_appname+' sebelum melanjutkan ke modul '+appname+'?',
                [
                    {
                        "label" : "Ya",
                        "class" : "btn-success",
                        "callback": function(res) {
                            if(res) {
                                savePrivileges(old_appid,appid);
                            }
                        }
                    },
                    {
                        "label" : "Tidak",
                        "class" : "btn-danger",
                        "callback": function(res) {
                            loadModulTree(appid);
                        }
                    },
                    {
                        "label" : "Tutup",
                        "class" : "btn"
                    }
                ],
                {
                    headerClass:'btn-info',
                    headerTitle:'Konfirmasi Simpan',
                }
            );
        }
    });


    $(function () {
        $("#submitFormGroup").click(function (e) {
            saveGroup();
        });
    });
    
    $(function () {
        $("#editbutton").click(function (e) {
            enableForm('formGroup');
            $("#formAction").val('edit');
            $("#formPosition").html('Edit Group');
        });
    });
    
    $(function () {
        $("#reset").click(function (e) {
            $("#inputNamaGrup").val('');
            $("#inputDeskripsi").val('');
            $("#idGroup").val('');
            $('input:checkbox').prop("checked", false);
        });
    });
    
    $(function () {
        $("#cancel").click(function (e) {
            $("#inputNamaGrup").val('');
            $("#inputDeskripsi").val('');
            $("#application").val('');
            $("#idGroup").val('');
            $("#instalasiDefault").val('');
            $("#satkerDefault").val('');
            $('input:checkbox').prop("checked", false);
            disableForm('formGroup');
        });
    });

    $(document).on("click", "button#delbutton", function() {
        if($('#idGroup').val()==='') {
            alert('Pilih dahulu data yang akan dihapus');
        } else {
            var id = $('#idGroup').val();
            var name = $('#inputNamaGrup').val();
            if(confirm('anda yakin ingin menghapus grup '+name+'?')) {
                $.ajax
                ({
                    type: 'post',
                    data: {id : id},
                    url: "<?php echo site_url('administrasi/mst/del_group'); ?>",
                    success: function()
                    {
                        window.location.href = "<?php echo site_url('administrasi/mst/mst_group'); ?>";
                    },
                    error: function() {
                        alert('Grup belum terhapus');
                    }
                });
            } else {
            }
        }
    });

    function toggleCheckbox(id,act){
        var class_check = act+"_"+id;
        var mast_class_check = ".mast_"+act+"_"+id;
        var lastCheckbox = $('input:checkbox.'+class_check);
        if ($(mast_class_check+":checked").length) {
            lastCheckbox.prop("indeterminate", false);
            lastCheckbox.prop("checked", true);
        } else {
            lastCheckbox.prop("checked", false);
        }
    }
</script>

<script type="text/javascript">
    function changeIndeterminate(el) {
        var uncheckedIndeterminate = $(el + " [type=checkbox]:not(:checked):indeterminate");
        uncheckedIndeterminate.each(function() {
            var current = $(this);
            current.prop("indeterminate", false);
            current.prop("checked", true);
        })
    }

    function disableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var textareas = group.getElementsByTagName("textarea");
        var selects = group.getElementsByTagName("select");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = true;
        }
        for (var i = 0; i < textareas.length; i++) {
            textareas[i].disabled = true;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = true;
        }
    }
    
    function enableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var textareas = group.getElementsByTagName("textarea");
        var selects = group.getElementsByTagName("select");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = false;
        }
        for (var i = 0; i < textareas.length; i++) {
            textareas[i].disabled = false;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = false;
        }
    }

    function jsonModulToChecboxList (json) {
      var ol = '<ol>',i,val;
      $.each(json, function(i, val) {
        if (typeof val === 'object' && val) {
          var attr,privileges,checked_V,checked_A,checked_E,checked_D,checked_P,checked_O,checked_N;
          if (typeof val['value'] !== 'undefined' ) {
            attr += 'data-value="'+val['value']+'"';
          }
          if (typeof val['checked'] !== 'undefined' ) {
            attr += 'data-checked="'+val['checked']+'"';
          }
          if (typeof val['name'] !== 'undefined' ) {
            attr += 'data-name="'+val['name']+'"';
          }
          if (typeof val['hak'] !== 'undefined' && val['hak']) {
            var akses = val['hak'].split('|');
            checked_V = ($.inArray('V',akses) !== -1) ? 'checked="checked"' : '';
            checked_A = ($.inArray('A',akses) !== -1) ? 'checked="checked"' : '';
            checked_E = ($.inArray('E',akses) !== -1) ? 'checked="checked"' : '';
            checked_D = ($.inArray('D',akses) !== -1) ? 'checked="checked"' : '';
            checked_P = ($.inArray('P',akses) !== -1) ? 'checked="checked"' : '';
            checked_O = ($.inArray('O',akses) !== -1) ? 'checked="checked"' : '';
            checked_N = ($.inArray('N',akses) !== -1) ? 'checked="checked"' : '';
          }

          if (typeof val['last_child'] !== 'undefined' && val['last_child']) {
            privileges_form = '<div class="checkboxdiv"><input type="checkbox" '+checked_V+' id="checkbox_V_'+val['id']+'" name="'+val['id']+'_V" class="big big-V toggle-V"><label class="blank" title="View" for="checkbox_V_'+val['id']+'">&nbsp;</label></div>';
            privileges_form += '<div class="checkboxdiv"><input type="checkbox" '+checked_A+' id="checkbox_A_'+val['id']+'" name="'+val['id']+'_A" class="big big-A toggle-A"><label class="blank"  title="Add" for="checkbox_A_'+val['id']+'">&nbsp;</label></div>';
            privileges_form += '<div class="checkboxdiv"><input type="checkbox" '+checked_E+' id="checkbox_E_'+val['id']+'" name="'+val['id']+'_E" class="big big-E toggle-E"><label class="blank"  title="Edit" for="checkbox_E_'+val['id']+'">&nbsp;</label></div>';
            privileges_form += '<div class="checkboxdiv"><input type="checkbox" '+checked_D+' id="checkbox_D_'+val['id']+'" name="'+val['id']+'_D" class="big big-D toggle-D"><label class="blank"  title="Delete" for="checkbox_D_'+val['id']+'">&nbsp;</label></div>';
            privileges_form += '<div class="checkboxdiv"><input type="checkbox" '+checked_P+' id="checkbox_P_'+val['id']+'" name="'+val['id']+'_P" class="big big-P toggle-P"><label class="blank"  title="Print" for="checkbox_P_'+val['id']+'">&nbsp;</label></div>';
            privileges_form += '<div class="checkboxdiv"><input type="checkbox" '+checked_O+' id="checkbox_O_'+val['id']+'" name="'+val['id']+'_O" class="big big-O toggle-O"><label class="blank"  title="Validate" for="checkbox_O_'+val['id']+'">&nbsp;</label></div>';
            privileges_form += '<div class="checkboxdiv"><input type="checkbox" '+checked_N+' id="checkbox_N_'+val['id']+'" name="'+val['id']+'_N" class="big big-N toggle-N"><label class="blank"  title="Cancel Validation" for="checkbox_N_'+val['id']+'">&nbsp;</label></div>';
            ol += '<li '+attr+'><div class="child-label">'+val['label']+'</div>'+privileges_form+jsonModulToChecboxList(val['child'])+'</li>';
          } else {
            first_privileges_form = '<div class="checkboxdiv"><input type="checkbox" '+checked_V+' id="checkbox_V_'+val['id']+'" name="'+val['id']+'_V" class="big big-V toggle-V"><label class="blank alert alert-success" title="View" for="checkbox_V_'+val['id']+'">'+val['label']+'</label></div>';
            ol += '<li '+attr+'><div>'+first_privileges_form+'</div>'+jsonModulToChecboxList(val['child'])+'</li>';
          }

        }
      });
      ol += '</ol>';
      return ol;
    }

    function savePrivileges(appid,newappid){
        $('#loading').modal('show');

        // Kirim hanya hak akses dari tree aplikasi yang sedang aktif. Mengirim
        // seluruh form juga membawa ratusan checkbox satker/unit yang tidak
        // berkaitan dengan privileges dan menyulitkan verifikasi payload.
        var privilegeData = [
            {name: 'idGroup', value: $('#idGroup').val()},
            {name: 'appid', value: appid},
            {name: 'client_revision', value: 'privileges-state-v3'}
        ];
        Object.keys(privilegeSelection).sort().forEach(function(name){
            if (privilegeSelection[name] === true) {
                privilegeData.push({name: name, value: 'on'});
            }
        });

        $.ajax({
            url: "<?php echo site_url('administrasi/mst/save_privileges') ?>",
            type: 'POST',
            dataType: 'json',
            data: $.param(privilegeData),
        })
        .done(function(respon) {
            if (respon.status === 1) {
                if (typeof newappid !== 'undefined') {
                    loadModulTree(newappid);
                } else {
                    // Tampilkan kembali status yang sudah dibaca dari database,
                    // bukan mempertahankan state checkbox lokal.
                    loadModulTree(appid);
                }
            } else {
                $('tr.sidebar').removeClass('info');
                var old_td = $("td[data-maid='"+appid+"']");
                old_td.closest('tr').addClass('info');
            }
            bootbox.alert(respon.message);
        })
        .fail(function(jqXHR, textStatus) {
            
        })
        .always(function() {
            $('#loading').modal('hide');
        });
    }

    function saveGroup(){
        $('#loading').modal('show');
        $.ajax({
            url: "<?php echo site_url('administrasi/mst/save_group') ?>",
            type: 'POST',
            dataType: 'json',
            data: $('#formGroup').serialize()
        })
        .done(function(respon) {
            bootbox.alert(respon.message, function(){
                location.reload();
            });
        })
        .fail(function(jqXHR, textStatus) {
        })
        .always(function() {
            $('#loading').modal('hide');
        });
    }

    function loadModulTree(appid){
        $('#loading').modal('show');
        $.ajax({
            url: "<?php echo site_url('administrasi/mst/load_form_privileges') ?>",
            type: 'POST',
            dataType: 'json',
            data: {appid:appid,idGroup:$('#idGroup').val()},
        })
        .done(function(respon) {
            if (respon.status === 1) {
                var jsonModul = buildJsonTree(respon.list_module,'1000');
                var jsonModulTree = jsonModulToChecboxList(jsonModul);
                if (jsonModulTree.length < 10) {
                    jsonModul = buildJsonTree(respon.list_module,'0');
                    var jsonModulTree = jsonModulToChecboxList(jsonModul);
                };
                $('#modultree').html(jsonModulTree).find('> ol').bonsai({
                    expandAll: false, // expand all items
                    expand: null, // optional function to expand an item
                    collapse: null, // optional function to collapse an item
                    addExpandAll: true, // add a link to expand all items
                    addSelectAll: false, // add a link to select all checkboxes
                    selectAllExclude: null, // a filter selector or function for selectAll
                    idAttribute: 'id', // which attribute of the list items to use as an id
                    checkboxes: false,
                    handleDuplicateCheckboxes: true
                });
                initializePrivilegeSelection();
            };
        })
        .fail(function(jqXHR, textStatus) {
            
        })
        .always(function() {
            $('#loading').modal('hide');
        });
    }

    function loadDropdownTree(group_id, jenis){
        // $('#loading').modal('show');
        $.ajax({
            url: "<?php echo site_url('administrasi/mst/load_dropdown_tree') ?>",
            type: 'POST',
            dataType: 'json',
            data: {group_id:group_id},
        })
            .done(function(response) {
                console.log(response);
                listSatkerJSON = $.parseJSON(response.list_satker_json);
                listUnitJSON = $.parseJSON(response.list_unit_json);

                var jsonTree = buildJsonTree(listSatkerJSON,'00');
                var jsonUnitTree = buildJsonTree(listUnitJSON,'0');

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

                $('#unittree').html(jsonToChecboxList(jsonUnitTree)).find('> ol').bonsai({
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

                if (jenis === '0') {
                    changeIndeterminate('#satkertree');
                } else if (jenis === '1') {
                    changeIndeterminate('#unittree');
                }
            })
            .fail(function(jqXHR, textStatus) {

            })
            .always(function() {
                // $('#loading').modal('hide');
            });
    }
</script>

