<?php echo init_bootstrap_table(); 
/**
 * Master Template Queri Perhitungan iki Pegawai
 * Created 27/04/2021
 * rivai
 */
?>

<style>
    .date.lining { display: inline-block; height: 30px; }
    .tanggal_cari { width: 100px; }
    .tebal { font-weight: bold; }
    .control-label { width: 15%; }
    /* .curr { text-align: right !important; } */
    th { text-align: center !important; }
    /* .panel-body { padding: 5px 10px 5px 10px; } */
</style>


<div class="row full-width">
    <div class="col-xs-12 subheader">
        <span class="blinker"><?php echo strtoupper($title); ?></span>
    </div>
</div>

<div class="row full-width">

    <div class="form-group form-group-sm">
            <div class="btn-group">                            
                <button type="button" class="btn btn-info btn-sm" id="buttonTambah"><i class="fa fa-plus"></i> TAMBAH</button>
                <button type="button" class="btn btn-warning btn-sm class-disabled" id="buttonUbah"><i class="fa fa-pencil"></i> UBAH</button>
                <button type="button" class="btn btn-danger btn-sm" id="buttonHapus"><i class="fa fa-trash"></i> HAPUS</button>
            </div>
    </div>
</div>
<div class="row full-width outspace">
    <div class="panel panel-info">
        <div class="panel-heading">
            <h3 class="panel-title tebal">INPUT <?php echo strtoupper($title); ?></h3>
        </div>
        <div class="panel-body">
            <form method="post" action="" id="thisForm" class="form-horizontal" ><br>
                <div class="row">
                    <div class="col-sm-6">
                        <input type="hidden" name="aksi" id="aksi" value="">
                        <input type="hidden" name="inputId" id="inputId" value="">
                        <div class="form-group form-group-sm">
                        <label class="col-sm-4 control-label">Kode</label>
                            <div class="col-sm-8">
                                <input maxlength="3" name="kdtemp" id="kdtemp" class="form-control class-disabled curr" disabled required/>    
                            </div>
                        </div>
                        <div class="form-group form-group-sm">
                            <label class="col-sm-4 control-label">Nama</label>
                            <div class="col-sm-8">
                                <input name="nmaTemp" id="nmaTemp" class="form-control class-disabled curr" disabled required />
                            </div>
                        </div>
                        <div class="form-group form-group-sm">
                            <label class="col-sm-4 control-label">Aktif?</label>
                            <div class="col-sm-8">
                                <input type="checkbox" name="isAktif" id="isAktif" value="1" checked="checked" disabled="disabled" class="class-disabled"> Aktif
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group form-group-sm">
                            <label class="col-sm-4 control-label">Nama Fungsi</label>
                            <div class="col-sm-8">
                                <input name="nmaFuncQuery" id="nmaFuncQuery" class="form-control class-disabled curr" disabled required />
                            </div>
                        </div>
                        <div class="form-group ">
                            <label class="col-sm-4 control-label">Query?</label>
                            <div class="col-sm-8">
                                <textarea name="queryTemp" id="queryTemp" cols="30" rows="7" class="form-control" disabled required></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group form-group-sm">
                        <div class="col-sm-offset-4 col-sm-4">
                            <div class="btn-group">                            
                                <button type="submit" class="btn btn-success btn-sm class-disabled" id="buttonSimpan"><i class="fa fa-save"></i> Simpan</button>
                                <button type="button" class="btn btn-warning btn-sm" id="buttonReset"><i class="fa fa-refresh"></i> Reset</button>
                                <button type="button" class="btn btn-danger btn-sm" id="buttonBatal" ><i class="fa fa-refresh"></i> Batal</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="row full-width outspace" id='divTabelJenisBKU'>
    <div class="panel panel-info">
        <div class="panel-heading">
            <h3 class="panel-title">DATA TEMPLATE QUERY IKI</h3>
        </div>
        <div class="panel-body">

           <table id="tableDataJenisBKU" class="table table-bordered table-striped table-hover" style="cursor: pointer;" >
		        <thead>
		            <tr>
		                <th>KODE</th>
                        <th>NAMA</th>
		                <th>NAMA FUNGSI</th>
		                <th>Query?</th>
		                <th style="text-align:center">AKTIF</th>
		            </tr>
		        </thead>
		        <tbody>
		        </tbody>
    		</table>
        </div>
    </div>
</div>


<div class="modal" id="loadingbar" tabindex="-1" role="dialog" style="margin-top: 100px !important;">
    <div class="modal-dialog text-center" role="document">
        <div class="text-center">
            <div class="col-md-4 col-sm-offset-4 text-center">
                <div class="well text-center">
                    <i class="fa fa-spinner fa-pulse fa-2x fa-fw"></i> <br> Loading...
                </div>
            </div>
        </div>
    </div>
</div>


<script type="text/javascript">
    var $tableDataJenisBKU = $('#tableDataJenisBKU');
    $(document).ready(function(){
        tableDataJenisBKU = $('#tableDataJenisBKU').DataTable({
            "paging":   true,
            "sPaginationType": "full_numbers",
            "searching": true,
            "ordering": true,
            "autoWidth": false,
            "scrollX" : true,
            columnDefs: [{
                            targets: [3,4],
                            className: 'dt-body-center'
                        },
                        {
                            width: "100", targets: 4
                        }]
        });
        dataTabelAjaxJenisBKU();


        $('#tableDataJenisBKU tbody').on('click', 'tr', function () {
            var id = tableDataJenisBKU.row( this ).data();
            $.ajax({
                type: "post",
                url: "<?php echo site_url('sdm/mst_template_kueri_ikipeg/get_form_values'); ?>",
                data: {id: id[0]},
                dataType: 'json',
                success: function(str) {
                    console.log(str);
                    $('#inputId').val(id[0]);
                    $('#kdtemp').val(id[0]);
                    $('#nmaTemp').val(str['nama']);
                    $('#nmaFuncQuery').val(str['namaFungsi']);
                    $('#queryTemp').val(str['queryTemp']);
                    
                    // isaktif
                    if (str.isAktif == 1) {
                        $('#isAktif').prop('checked', true);
                    }
                    if (str.isAktif == 0) {
                        $('#isAktif').prop('checked', false);
                    }

                    disableForm('thisForm');
                    $("#buttonBatal").prop('disabled', true);
                    $("#buttonSimpan").prop('disabled', true);
                    $("#buttonReset").prop('disabled', true);
                }
            });
        });

        $(document).on("click", "button#buttonReset", function() {
            enableForm('thisForm');
    
            $('#nmaFuncQuery').val('');
            $('#nmaTemp').val('');
            $('#queryTemp').val('');
            $('#isAktif').prop('checked', true);
            $('#aksi').val('update');
            $("#kdtemp").prop('disabled', true);
           
            $("#buttonBatal").prop('disabled', false);
            $("#buttonSimpan").prop('disabled', false);
            $("#buttonReset").prop('disabled', false);
        });

        $(document).on("click", "button#buttonBatal", function() {
            clearForm('thisForm');
            defaultForm();
            disableForm('thisForm');

            $('#aksi').val('');
           
            $("#buttonBatal").prop('disabled', true);
            $("#buttonSimpan").prop('disabled', true);
            $("#buttonReset").prop('disabled', true);
        });

        $(document).on("click", "button#buttonTambah", function() {
            clearForm('thisForm');
            defaultForm();
            enableForm('thisForm');

            $('#aksi').val('add');
           
            $("#buttonBatal").prop('disabled', false);
            $("#buttonSimpan").prop('disabled', false);
            $("#buttonReset").prop('disabled', false);
        });

        $(document).on("click", "button#buttonUbah", function() {
            xkd = document.getElementById("inputId").value;
            if(xkd == '' || xkd == null){
                toastr.warning("Pilih dahulu data yang akan diubah");
            }else{
                enableForm('thisForm');
                $('#aksi').val('update');
                $("#kdtemp").prop('disabled', true);
            
                $("#buttonBatal").prop('disabled', false);
                $("#buttonSimpan").prop('disabled', false);
                $("#buttonReset").prop('disabled', false);
            }
        });

        $(document).on("click", "button#buttonHapus", function() {
            if ($('#inputId').val() == '') {
                toastr.warning("Pilih dahulu data yang akan dihapus");
            } else {
                var kode = $("#inputId").val();
                if (confirm('anda yakin ingin menghapus data ini?')) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id: kode},
                        url: "<?php echo site_url('sdm/mst_template_kueri_ikipeg/del'); ?>",
                        beforeSend: function() {
                            $('#loading').modal('show'); 
                        },
                        success: function(){
                            dataTabelAjaxJenisBKU();
                            $('#loading').modal('hide'); 
                            toastr.success("data berhasil dihapus");

                            $('#aksi').val('');
                            clearForm('thisForm');
                            disableForm('thisForm');
                        },
                        complete: function(xhr) {
                            $('#loading').modal('hide'); 
                            defaultForm();
                        },
                        error: function (jqXHR, textStatus, errorThrown){
                            toastr.warning("data berhasil dihapus");
                        }
                    });
                }
            }
        });

        $("#thisForm").submit(function (event) {
        // $(document).on("click", "button#buttonSimpan", function() {
            event.preventDefault();
            var form = $('#thisForm')[0];
			var postData = new FormData(form);

            if ($('#kdtemp').val() == '' && $('#inputId').val() == '') {
                toastr.warning("Lengkapi dahulu data yang akan disimpan");
            } else {
                var kode = $("#kdtemp").val();
                if (confirm('anda yakin ingin menyimpan data ini?')) {
                    $.ajax({
                        type: "POST",
                        url: "<?php echo site_url('sdm/mst_template_kueri_ikipeg/save'); ?>",
                        data: postData,
                        dataType: "json",
                        enctype: 'multipart/form-data',
                        processData: false,
                        contentType: false,
                        beforeSend: function() {
                            $('#loading').modal('show'); 
                        },
                        success: function(data){
                            if(data.status){
                                if(data.stsIns == 0){
                                    toastr.warning("kode kontainer, sudah di gunakan");
                                }else{
                                    if(data.stsIns == 1){
                                        toastr.success("Data berhasil di simpan");
                                    }else if(data.stsIns == 2){
                                        toastr.success("Data berhasil di Update");
                                    }
                                    $('#aksi').val('');
                                    clearForm('thisForm');
                                    disableForm('thisForm');
                                    defaultForm();
                                }
                            
                                $('#loading').modal('hide');    
                            }
                        },
                        complete: function(xhr) {
                            $('#loading').modal('hide'); 
                            dataTabelAjaxJenisBKU();
                        },
                        error: function (jqXHR, textStatus, errorThrown){
                            toastr.warning("Ada ganguan pada aplikasi, silahkan refresh halaman");
                        }
                    });
                }
            }
        });


    });

    function dataTabelAjaxJenisBKU(){
        $.ajax({
            url: "<?php echo site_url('sdm/mst_template_kueri_ikipeg/load_data_tmp') ?>",
            type: 'post',
            dataType: 'json',
            beforeSend: function () {
                $("#loading").modal('show');
                tableDataJenisBKU.clear().draw();
            },
            success: function (response) {
                console.log(response);
                tableDataJenisBKU.rows.add(response.data).draw();
                if (response['msg']) {
                    bootbox.alert(response['msg']);
                }
            },
            complete: function () {
                $("#loading").modal('hide');
            }
        });
    }
</script>

 <!-- function global -->
<script type="text/javascript">
    function defaultForm(){
        $('#kdtemp').val('');
        $('#inputId').val('');
        $('#nmaTemp').val('');
        $('#queryTemp').val('');
        $('#nmaFuncQuery').val('');
        $('#isAktif').prop('checked', true);
    } 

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
        $("input:radio").removeAttr("checked");
        var group = document.getElementById(id);
        var inputs = group.querySelectorAll("input[type=text]");
        var selects = group.getElementsByTagName("select");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].value = '';
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].value = '';
        }
    }

    window.onload = disableForm('thisForm');
</script>