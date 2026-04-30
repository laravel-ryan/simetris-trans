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
        <button class="btn btn-danger" type="button"><i class="icon-trash"></i> Hapus</button>
    </div>
    <div class="well">
        <h3 id="formPosition">Tambah/Ubah Grup</h3>
        <form class="form-horizontal" action="<?php echo site_url('administrasi/master/mst_group') ?>" method="post" id="formGroup">
            <input type="hidden" name="idGroup" id="idGroup" value="asdasd">
            <input type="hidden" name="formaction" id="formAction" value="">
            <div class="control-group">
                <label class="control-label" for="inputNamaGrup">Nama Grup</label>
                <div class="controls">
                    <input type="text" id="inputNamaGrup" placeholder="Nama Grup" name="groupname"> <i class="icon-asterisk"></i>
                </div>
            </div>
			
			<div class="control-group">
                <label class="control-label" for="inputDeskripsi">Instalasi</label>
                <div class="controls">
                   <?php showDropdownInstalasi(); ?>
                </div>
            </div>
			<div class="control-group">
                <label class="control-label" for="inputDeskripsi">Application</label>
                <div class="controls">
                   <?php showDropdownApplication(); ?>
                </div>
            </div>
			<div class="control-group">
                <label class="control-label" for="inputDeskripsi">Deskripsi</label>
                <div class="controls">
                    <textarea id="inputDeskripsi" name="groupdescription"></textarea>
                </div>
            </div>
			<div class="control-group">
                <label class="control-label" for="inputDeskripsi">Pelayanan</label>
                <div class="controls">
                   <input type="checkbox" name="isPelayanan"/>
                </div>
            </div>
            <h4>Hak Akses Grup</h4>
            <table class="table table-bordered table-hover">
                <tbody>
                    <?php
                    if (!empty($list_apps)) {
                        foreach ($list_apps as $la) {
                            echo '<tr class="info"><td colspan="6 ">APLIKASI ' . $la->MA_NAMA . '</td>';
//                  echo '<td><input type="checkbox" class="mast_view_'.$la->MA_ID.'" onchange="toggleCheckbox('.$la->MA_ID.',\'view\'); return false;">View</td>
//                          <td><input type="checkbox" class="mast_add_'.$la->MA_ID.'" onchange="toggleCheckbox('.$la->MA_ID.',\'add\'); return false;">Add</td>
//                          <td><input type="checkbox" class="mast_edit_'.$la->MA_ID.'" onchange="toggleCheckbox('.$la->MA_ID.',\'edit\'); return false;">Edit</td>
//                          <td><input type="checkbox" class="mast_delete_'.$la->MA_ID.'" onchange="toggleCheckbox('.$la->MA_ID.',\'delete\'); return false;">Delete</td>';
                            echo '</tr>';
                            $modul = getListModul($la->MA_ID);
                            foreach ($modul as $m) {
                                $submodul = getListSubModul($m->MM_MODULID);
                                $count = count($submodul);
                                $rowspan = 'rowspan="' . ($count + 1) . '"';
                                echo '<tr>
                          <td ' . $rowspan . '>' . $m->MM_NAMA . '</td>
                          <td>&nbsp;</td>
                          <td><input type="checkbox" name="' . $la->MA_ID . '_' . $m->MM_MODULID . '_VIEW" class="view_' . $la->MA_ID . '" id="parent_' . $m->MM_MODULID . '"></td>
                          <td><input type="checkbox" name="' . $la->MA_ID . '_' . $m->MM_MODULID . '_ADD" class="add_' . $la->MA_ID . '" id="parent_' . $m->MM_MODULID . '"></td>
                          <td><input type="checkbox" name="' . $la->MA_ID . '_' . $m->MM_MODULID . '_EDIT" class="edit_' . $la->MA_ID . '" id="parent_' . $m->MM_MODULID . '"></td>
                          <td><input type="checkbox" name="' . $la->MA_ID . '_' . $m->MM_MODULID . '_DELETE" class="delete_' . $la->MA_ID . '" id="parent_' . $m->MM_MODULID . '"></td>
                          ';
                                foreach ($submodul as $sm) {
                                    echo '<tr>
                          <td>' . $sm->MM_NAMA . '</td>
                          <td><input type="checkbox" name="' . $la->MA_ID . '_' . $sm->MM_MODULID . '_VIEW" class="view_' . $la->MA_ID . '" id="child_' . $m->MM_MODULID . '">View</td>
                          <td><input type="checkbox" name="' . $la->MA_ID . '_' . $sm->MM_MODULID . '_ADD" class="add_' . $la->MA_ID . '" id="child_' . $m->MM_MODULID . '">Add</td>
                          <td><input type="checkbox" name="' . $la->MA_ID . '_' . $sm->MM_MODULID . '_EDIT" class="edit_' . $la->MA_ID . '" id="child_' . $m->MM_MODULID . '">Edit</td>
                          <td><input type="checkbox" name="' . $la->MA_ID . '_' . $sm->MM_MODULID . '_DELETE" class="delete_' . $la->MA_ID . '" id="child_' . $m->MM_MODULID . '">Delete</td>
                        </tr>
                        ';
                                }
                            }
                        }
                    }
                    ?>
                </tbody>
            </table>
            <input class="btn btn-success" type="submit" value="Simpan">
            <button class="btn" type="button" id="reset">Reset</button>
            <button class="btn btn-danger" type="button" id="cancel">Batal</button>
        </form>
    </div>
    <form class="form-search">
        <input type="text" class="input-medium search-query" placeholder="Nama Group">
        <button type="submit" class="btn">Search</button>
    </form>
    <table class="table table-bordered table-hover" id="tableGroup">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Grup</th>
                <th>Deskripsi Grup</th>
                <th>Aplikasi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($list_group)) {
                $number = 0;
                foreach ($list_group as $lg) {
                    $number++;
                    echo '<tr id="' . $lg->MG_ID . '">
				          <td>' . $number . '</td>
				          <td>' . $lg->MG_NAMEGROUP . '</td>
				          <td>' . $lg->MG_KETGROUP . '</td>
				          <td>' . $lg->MA_NAMA . '</td>
				        </tr>';
                }
            }
            ?>
        </tbody>
    </table>
</section>

<script type="text/javascript">
    $(function () {
        $("#tableGroup tr").click(function (e) {
            var id = $(this).attr("id");
            $.ajax({
                type: "POST",
                url: "<?php echo site_url('administrasi/master/getgroup');   ?>",
                data: "id="+ id,
                success: function(data){
                    var json = $.parseJSON(data);
                    $("#inputNamaGrup").val(json.MG_NAMEGROUP);
                    $("#inputDeskripsi").val(json.MG_KETGROUP);
                    $("#idGroup").val(json.MG_ID);
                    disableForm('formGroup');
                }
            });
        });
    });
    //
    $(function () {
        $("#addbutton").click(function (e) {
            enableForm('formGroup');   
            $("#formAction").val('add');
            $("#formPosition").html('Tambah Group');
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
            $("#idGroup").val('');
            $('input:checkbox').prop("checked", false);
            disableForm('formGroup');
        });
    });

    function toggleCheckbox(id,act){
        var class_check = act+"_"+id;
        var mast_class_check = ".mast_"+act+"_"+id;
        var lastCheckbox = $('input:checkbox.'+class_check);
        if ($(mast_class_check+":checked").length) {
            lastCheckbox.prop("checked", true);
        } else {
            lastCheckbox.prop("checked", false);
        }
    }
    
    
</script>

<script type="text/javascript">
        function disableForm(id) {
            var group = document.getElementById(id);
            var inputs = group.getElementsByTagName("input");
            var textareas = group.getElementsByTagName("textarea");
            for (var i = 0; i < inputs.length; i++) {
                inputs[i].disabled = true;
            }
            for (var i = 0; i < textareas.length; i++) {
                textareas[i].disabled = true;
            }
        }
    
        function enableForm(id) {
            var group = document.getElementById(id);
            var inputs = group.getElementsByTagName("input");
            var textareas = group.getElementsByTagName("textarea");
            for (var i = 0; i < inputs.length; i++) {
                inputs[i].disabled = false;
            }
            for (var i = 0; i < textareas.length; i++) {
                textareas[i].disabled = false;
            }
        }

        window.onload = disableForm('formGroup');
</script>