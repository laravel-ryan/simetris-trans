<style type="text/css">
    fieldset{
        width: inherit;
    }
</style>

<h4>Manajemen Master Setting User Simetris Online</h4>
<?php
$success = $this->session->flashdata('success');
$error = $this->session->flashdata('error');
if (!empty($success)) {
    ?>
    <div class="alert alert-success">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo $success; ?>
    </div>
    <?php
} if (!empty($error)) {
    ?>
    <div class="alert alert-error">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo $error; ?>
    </div>
    <?php
}
?>
<div class="row-fluid">
    <div class="span12 ">
        <div class="btn-group">
            <button class="btn btn-primary" type="button" id="btn-tambah"><i class="icon-plus"></i> Tambah User</button>
            <!-- <button class="btn btn-warning" type="button" id="btn-ubah"><i class="icon-edit"></i> Ubah</button>
            <button class="btn btn-danger" type="button" id="btn-hapus" ><i class="icon-trash"></i> Hapus</button> -->
        </div>
    </div>
</div>
<div class="row-fluid form-input-edit hide">
    <div class="span12 well ">
        <form class="form-horizontal" id="thisForm">
            <input type="hidden" name="aksi" id="aksi" placeholder="aksi">
            <input type="hidden" name="inp_id" id="inp_id" placeholder="inp_id">
            <div class="row-fluid">
                <div class="span6">
                    <div class="control-group">
                        <label class="control-label" for="inputKode">Username</label>
                        <div class="controls">
                            <select name="srcPegawai" id="srcPegawai" style="width: 100%">
                                <?php
                                echo '<option value=" ">...</option>';
                                foreach ($unit_user->result() as $row) {
                                    echo '<option value="' . $row->MU_USERID . '">' . $row->MU_USERNAME . ' [ '.$row->MU_NAMALENGKAP.' ] - '.$row->MG_NAMEGROUP.'</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label"  for="inputFileUpload">File Upload</label>
                        <div class="controls">
                            <input type="file" id="inputFileUpload" name="inputFileUpload">
                        </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label" for="inpaktif">Status Aktif</label>
                        <div class="controls">
                    <!-- <input type="radio" name="inpaktif" id="isAktif" disabled value="0"/>Aktif
                    <input type="radio" name="inpaktif" id="isNonAktif" disabled value="1"/>Blokir -->
                    <div class="icheck-success d-inline checkbox disabled">
                        <input type="checkbox" data-toggle="toggle" data-onstyle="success" data-offstyle="danger" id="inpaktif" name="inpaktif" value="0" data-on="Aktif" data-off="Tidak Aktif" checked onclick="my_inpaktif()">
                    </div>
                </div>
            </div>
            <div class="control-group" id="div_inpAlasan" style="display: none;">
                <label class="control-label" for="inpAlasan">Alasan Blokir</label>
                <div class="controls" style="margin-right: 20px">
                 <textarea name="inpAlasan" id="inpAlasan" cols="30" rows="4" style="width: 100%;"></textarea>
             </div>
         </div>
         <div class="control-group">
            <div class="controls">
                <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
                <button type="reset" class="btn" id="btn-reset" disabled>Reset</button>
                <button type="button" class="btn btn-danger" id="btn-batal" disabled>Batal</button>
            </div>
        </div>
    </div>
</div>

</form>
</div>
</div>

<div class="bs-docs-example">
    <button class="btn btn-default pull-right" onclick="reload_table()" id="refresh" class="btn" style="margin-top: -10px; margin-bottom: 10px;"><i class="glyphicon glyphicon-refresh"></i> Reload</button>
    <!-- tabel data -->
    <!-- <table id="example1" class="table table-bordered display" style="cursor: pointer;" cellspacing="0" width="100%"> -->
        <table id="example1" class="table table-striped table-bordered "  style="cursor: pointer;" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>no</th>
                    <th>Username</th>
                    <th>Nama Pegawai</th>
                    <th>Tgl Awal</th>
                    <th>Tgl Akhir</th>
                    <th>File Pernyataan</th>
                    <th>Status</th>
                    <th>User input</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

<!-- <script type="text/javascript" src="<?php echo base_url('assets/js/jquery.validate.js'); ?>"></script> -->
<script type="text/javascript">
    var tblListdata;

    var xhrp_save;
    var xhrp_edit;
    var xhrp_edit_tr;


    $(document).ready(function() {
        $('#pegawaiMPGkodePJ').select2({ width: $('#pegawaiMPGkodePJ').width() + 5});

        // $('#inpaktif').bootstrapToggle({
        //     on: 'Aktif',
        //     off: 'Tidak Aktif',
        // });

        $("#srcPegawai").select2({
            minimumInputLength: 3,
            language: {
                inputTooShort: function() {
                    return 'Please Add More Text(min 3 character)';
                }
            },
            theme: 'bootstrap4'
        });

        tblListdata = $("#example1").DataTable({
            "responsive": true, "lengthChange": true, "autoWidth": false,
            dom: 'Bflrtip',
            "order": [[ 0, "desc" ]],
            "columnDefs": [
                { targets: -1 },
            ],
            ajax: {
                url:  "<?php echo site_url('master/mst_user_online/loadtabel');?>",
                type: 'post',
                dataType: 'json',
                beforeSend: function() {
                }
            },
            columns: [
                {"data": "TRAAL_ID"},
                {"data": "MU_USERNAME"},
                {"data": "MU_NAMALENGKAP"},
                {"data": "TRAAL_TGL_AWAL"},
                {"data": "TRAAL_TGL_AKHIR"},
                {"data": "TRAAL_NAMA_FILE"},
                {
                    "data": null,
                    render: function (data, type, full, meta) {
                        var ikon_hiu;

                        if(data.TRAAL_IS_BLOKIR == '1'){
                            ikon_hiu = '<span class="badge btn-danger">Blokir</span>';
                        }else{
                            ikon_hiu = '<span class="badge btn-success">Aktif</span>';
                        }
                        return ikon_hiu;
                    },
                    "width":"75px"
                },
                {"data": "TRAAL_USERINSERT"},
                {
                    data: null,
                    render: function (data, type, full, meta) {
                        var ikon_hiu = '';
                        var ikon_blok = 'Block';
                        var ikon_blok_st = 'class="btn btn-warning"';
                        if(data.TRAAL_IS_BLOKIR == '1'){
                            ikon_blok = 'Aktifkan';
                            ikon_blok_st = 'class="btn btn-success"';
                        }else{
                            ikon_blok = 'Block';
                            ikon_blok_st = 'class="btn btn-warning"';
                        }

                        ikon_hiu += '<div class="btn-group btn-group-sm">';
                        ikon_hiu += '<button onClick="dataview('+data.TRAAL_ID+')" type="button" class="btn btn-warning"> <i class="icon-file"></i><span class="d-none d-sm-inline-block"> View </span></button>';
                        ikon_hiu += '<button onClick="dataedit('+data.TRAAL_ID+')" type="button" class="btn btn-primary"> <i class="icon-edit"></i><span class="d-none d-sm-inline-block"> Edit </span></button>';
                        ikon_hiu += '<button onClick="datahapus('+data.TRAAL_ID+')" type="button" class="btn btn-danger"> <i class="icon-trash"></i><span class="d-none d-sm-inline-block"> Delete </span></button>';
                        ikon_hiu += '<button onClick="datablok('+data.TRAAL_ID+')" type="button" '+ikon_blok_st+'> <i class="icon-edit"></i><span class="d-none d-sm-inline-block" id="spam_data_block'+data.TRAAL_ID+'">'+ikon_blok+'</span></button>';
                        ikon_hiu += '</div>';

                        return ikon_hiu;
                    },
                    "width": "130px",
                    orderable: false
                },
            ],
            rowCallback: function (row, data, index) {
            },
            initComplete: function (settings, json) {
                // hideLoadingNotification();
            },
            drawCallback: function () {
                // hideLoadingNotification();
            },
        });
        // .buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
        

        $(document).on("click", "button#btn-tambah", function() {
            $(".form-input-edit").show();
            $('#srcPegawai').val('').trigger('change');
            clearForm('thisForm');
            enableForm('thisForm');

            $('#inpaktif').prop('checked', true);
            document.getElementById("inputFileUpload").value = "";
            my_inpaktif();

            // remove disabled properties
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            // set aksi
            $('#aksi').val('create');
        });

        $(document).on("click", "button#btn-reset", function() {
            $('#srcPegawai').val('').trigger('change');
            clearForm('thisForm');
            enableForm('thisForm');

            $('#inpaktif').prop('checked', true);
            document.getElementById("inputFileUpload").value = "";
            my_inpaktif();

            // remove disabled properties
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);

            // set aksi
            $('#aksi').val('create');
        });

        $(document).on("click", "button#btn-ubah", function() {
            var inp_id = $('#inp_id').val();
            var srcPegawai_text = $("#srcPegawai option:selected").text();
            if (typeof inp_id != 'undefined' && inp_id) {
                enableForm('thisForm');
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);
                // set aksi
                $('#aksi').val('update');
            } else {
                toastr.warning('Error delete data '+srcPegawai_text+' , harap refresh halaman atau menghubungi administrator');
            }
        });

        $(document).on("click", "button#btn-hapus", function() {
            var inp_id = $('#inp_id').val();
            if (typeof inp_id != 'undefined' && inp_id) {
                datahapus(inp_id);
            }else{
                toastr.warning('Harap memilih data yang ingin dihapus dahulu');
            }
        });

        $(document).on("click", "button#btn-batal", function() {
            $('#srcPegawai').val('').trigger('change');
            clearForm('thisForm');
            disableForm('thisForm');

            $('#inpaktif').prop('checked', true);
            document.getElementById("inputFileUpload").value = "";
            my_inpaktif();

            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);
        });


        $(document).on('click', '#refresh', function() {
            $("#example1").DataTable().ajax.reload();
        });

        $(document).on('submit', '#thisForm', function(event) {
            event.preventDefault();

            var  idp = document.getElementById("srcPegawai").value;
            var  aksi = document.getElementById("inp_id").value;

            if ($('#inpaktif').is(":checked")) {
                inp_batal = 0;
            } else {
                alasan = $('#inpAlasan').val();
                if (typeof alasan != 'undefined' && alasan) {
                    inp_batal = 0;
                }else{
                    inp_batal = 1;
                }
            }

            if(inp_batal == 0 ){
                if (typeof idp != 'undefined' && idp) {
                    if (typeof aksi != 'undefined' && aksi) {
                        var srcPegawai_text = $("#srcPegawai option:selected").text();
                        if (confirm('anda yakin ingin memperbaharui data user '+srcPegawai_text+' ini ?')) {
                            datasave();
                        }
                    }else{
                        datasave();
                    }
                }else{
                    toastr.warning('Mohon maaf harap memasukkan username pegawai terlebih dahulu');
                }
            }else{
                toastr.warning('Alasan Blok akun harus diisi');
            }
        });

        // $('#example1 tbody').on('click', 'tr', function () {
        //     $('#divTabelbed').attr("style","display:block");

        //     var id = tblListdata.row(this).data();
        //     console.log(id['TRAAL_ID']);
        //     dataedit_tr(id['TRAAL_ID']);
        // });
        
    });

function datasave(){
    if ($('#inpaktif').is(":checked")) {
        inpaktif = 0;
    } else {
        inpaktif = 1;
    }

    var form = $('#thisForm')[0];
    var postData = new FormData(form);
    postData.append('inpaktif', inpaktif);

    xhrp_save && xhrp_save.abort();
    xhrp_save = $.ajax({
        url : "<?php echo site_url('master/Mst_user_online/save')?>",
        type: "POST",
        dataType: "JSON",
        data: postData,
        enctype: 'multipart/form-data',
        processData: false,
        contentType: false,
        beforeSend: function() {
        }
    })
    .done(function(data) {
        if(data.status){
            toastr.success('Data berhasil di simpan');

            $('#srcPegawai').val('').trigger('change');
            clearForm('thisForm');
            disableForm('thisForm');

            $('#inpaktif').prop('checked', true);
            document.getElementById("inputFileUpload").value = "";
            my_inpaktif();

            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);
        }else{
            if (typeof data.msg != 'undefined' && data.msg) {
                toastr.warning(data.msg);
            }else{
                toastr.warning('Maaf, Data belum berhasil di simpan');
            }
        }
    })
    .fail(function(reason) {
        toastr.warning('Mohon maaf terjadi kesalahan, refresh halaman atau hubungi Administator');
    })
    .always(function() {
        $("#example1").DataTable().ajax.reload();
    });

}

function dataedit(id){
    if (typeof id != 'undefined' && id) {
        $(".form-input-edit").show();
        xhrp_edit && xhrp_edit.abort();
        xhrp_edit = $.ajax({
            url : "<?php echo site_url('master/Mst_user_online/edit')?>",
            method : "POST",
            dataType : 'json',
            data : {id:id},
            beforeSend: function() {
                $('#srcPegawai').val('').trigger('change');
                document.getElementById("inputFileUpload").value = "";
                clearForm('thisForm');
                enableForm('thisForm');
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);
                    // set aksi
                $('#aksi').val('update');
                $('#inpaktif').prop('checked', true);
            }
        })
        .done(function(data) {
            if(data.status){
                console.log(data);
                $('#inp_id').val(data.data[0].TRAAL_ID);
                $('#srcPegawai').val(data.data[0].MST_USER_MU_ID).trigger('change');

                if(data.data[0].TRAAL_IS_BLOKIR == '0'){
                    document.getElementById("inpaktif").checked = true;
                    my_inpaktif();
                    $('#inpAlasan').text('');
                }else{
                    document.getElementById("inpaktif").checked = false;
                    my_inpaktif();
                    $('#inpAlasan').text(data.data[0].TRAAL_ALASAN_BLOKIR);
                }
            }else{
                toastr.warning('Mohon maaf terjadi kesalahan, refresh halaman atau hubungi Administator1');
            }
        })
        .fail(function(reason) {
            toastr.warning('Mohon maaf terjadi kesalahan, refresh halaman atau hubungi Administator2');
        })
        .always(function() {
            $("#example1").DataTable().ajax.reload();
        });
    }else{
        toastr.warning('Mohon maaf data tidak diketahui, refresh halaman atau hubungi Administator3');
    }
}

function dataedit_tr(id){
    if (typeof id != 'undefined' && id) {
        xhrp_edit_tr && xhrp_edit_tr.abort();
        xhrp_edit_tr = $.ajax({
            url : "<?php echo site_url('master/Mst_user_online/edit')?>",
            method : "POST",
            dataType : 'json',
            data : {id:id},
            beforeSend: function() {
                $('#srcPegawai').val('').trigger('change');
                document.getElementById("inputFileUpload").value = "";
                clearForm('thisForm');
                disableForm('thisForm');
                $('#inpaktif').prop('checked', true);
            }
        })
        .done(function(data) {
            if(data.status){
                $('#inp_id').val(data.data[0].TRAAL_ID);
                $('#srcPegawai').val(data.data[0].MST_USER_MU_ID).trigger('change');

                if(data.data[0].TRAAL_IS_BLOKIR == '0'){
                    document.getElementById("inpaktif").checked = true;
                        // $('#inpaktif').prop('checked', true); 
                    my_inpaktif();
                    $('#inpAlasan').text('');
                }else{
                    document.getElementById("inpaktif").checked = false;
                        // $('#inpaktif').prop('checked', false); 
                    my_inpaktif();
                    $('#inpAlasan').text(data.data[0].TRAAL_ALASAN_BLOKIR);
                }
            }else{
                toastr.warning('Mohon maaf terjadi kesalahan, refresh halaman atau hubungi Administator');
            }
        })
        .fail(function(reason) {
            toastr.warning('Mohon maaf terjadi kesalahan, refresh halaman atau hubungi Administator');
        })
        .always(function() {
            $("#example1").DataTable().ajax.reload();
        });
    }else{
        toastr.warning('Mohon maaf data tidak diketahui, refresh halaman atau hubungi Administator');
    }
}

function datahapus(id){
    var srcPegawai_text = '';
    if (typeof id != 'undefined' && id) {
        if (confirm('anda yakin ingin menghapus data user '+srcPegawai_text+' ini ?')) {
            $.ajax
            ({
                type: 'post',
                data: {id: id},
                url: "<?php echo site_url('master/Mst_user_online/get_del'); ?>",
                success: function(){
                    reload_table();

                    $('#srcPegawai').val('').trigger('change');
                    clearForm('thisForm');
                    disableForm('thisForm');

                    $('#inpaktif').prop('checked', true);
                    document.getElementById("inputFileUpload").value = "";
                    my_inpaktif();

                    $("#btn-submit").prop('disabled', true);
                    $("#btn-reset").prop('disabled', true);
                    $("#btn-batal").prop('disabled', true);

                    toastr.success('Data berhasil di hapus');
                },error: function (jqXHR, textStatus, errorThrown)
                {
                    alert('Error delete data, cek data chill');
                }
            });
        }
    }else{
        toastr.warning('Error delete data '+srcPegawai_text+' , harap refresh halaman atau menghubungi administrator');
    }
}

function datablok(id){
    var srcPegawai_text = '';
    var blok_text = document.getElementById('spam_data_block'+id).innerText;

    if (typeof id != 'undefined' && id) {
        if (confirm('anda yakin ingin '+blok_text+' data user '+srcPegawai_text+' ini ?')) {
            $.ajax
            ({
                type: 'post',
                data: {id: id},
                url: "<?php echo site_url('master/Mst_user_online/get_blok'); ?>",
                success: function(){
                    reload_table();

                    $('#srcPegawai').val('').trigger('change');
                    clearForm('thisForm');
                    disableForm('thisForm');

                    $('#inpaktif').prop('checked', true);
                    document.getElementById("inputFileUpload").value = "";
                    my_inpaktif();

                    $("#btn-submit").prop('disabled', true);
                    $("#btn-reset").prop('disabled', true);
                    $("#btn-batal").prop('disabled', true);

                    toastr.success('Data berhasil di blokir');
                },error: function (jqXHR, textStatus, errorThrown)
                {
                    alert('Error blokir data, cek data chill');
                }
            });
        }
    }else{
        toastr.warning('Error blokir data '+srcPegawai_text+' , harap refresh halaman atau menghubungi administrator');
    }
}
function dataview(id){
    if (typeof id != 'undefined' && id) {
        var params = '';
        params+='idTransUploadDokumen='+id;
        window.open('<?php echo site_url('master/Mst_user_online/viewUploadDokumen'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
    }else{
        toastr.warning('Maaf kode data file tidak di temukan');
    }
    event.stopImmediatePropagation();
}

function reload_table(){
    $("#example1").DataTable().ajax.reload();
}

function my_inpaktif(){
    var checkBox = document.getElementById("inpaktif");
    var text = document.getElementById("div_inpAlasan");
    if (checkBox.checked == false){
        text.style.display = "block";
    } else {
        text.style.display = "none";
    }
}
</script>


<!-- JS GLOBAL -->
<script type="text/javascript">
    function disableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        var textareas = group.getElementsByTagName("textarea");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = true;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = true;
        }
        for (var i = 0; i < textareas.length; i++) {
            textareas[i].disabled = true;
        }
    }

    function enableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        var textareas = group.getElementsByTagName("textarea");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = false;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = false;
        }
        for (var i = 0; i < textareas.length; i++) {
            textareas[i].disabled = false;
        }
    }

    function clearForm(id) {
        $('#inpAlasan').text('');
        $("input:radio").removeAttr("checked");
        var group = document.getElementById(id);
        var inputs = group.querySelectorAll("input[type=text]");
        var selects = group.getElementsByTagName("select");
        // var textarea = group.getElementsByTagName("textarea");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].value = '';
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].value = '';
        }
        // for (var i = 0; i < textarea.length; i++) {
        //     textarea[i].value = '';
        // }
    }

    window.onload = disableForm('thisForm');
</script>
