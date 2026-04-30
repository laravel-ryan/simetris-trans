<?php echo init_bootstrap_table(); 
/**
 * Created 23/10/2023
 */
?>
<style>
    .date.lining { display: inline-block; height: 30px; }
    .tanggal_cari { width: 100px; }
</style>

<!--
<div class="panel-body"> -->
    <div class="row full-width outspace">
        <div class="panel panel-info">
            <div class="panel-heading">
                <h3 class="panel-title">INPUT DATA <?php if(isset($title_sub)){ echo strtoupper($title_sub); } ?></h3>
            </div>
            <div class="panel-body">
                <form method="post" action="" id="form" class="form-horizontal" ><br>
                    <div class="row justify-content-md-center">
                        <div class="col-sm-6 text-center">
                            <input type="hidden" name="segment" id="segment" value="jenis">
                            <input type="hidden" name="input_id" id="input_id" value="">
                            <input type="hidden" name="input_act" id="input_act" value="">
                            
                            <div class="form-group form-group-sm">
                                <label for="input_type" class="col-sm-3 control-label">Tipe Pegawai</label>
                                <div class="col-sm-6">
                                    <select name="input_type" id="input_type" class="form-control class-disabled" disabled="disabled" required onchange="jtype(this)">
                                        <?php 
                                            if(isset($lv_type)){
                                                foreach($lv_type as $key => $v){
                                                    echo '<option value="'.$key.'">'.$v.'</option>';
                                                }
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_sub_type" class="col-sm-3 control-label">Sub Tipe Pegawai</label>
                                <div class="col-sm-6">
                                    <select name="input_sub_type" id="input_sub_type" class="form-control class-disabled" disabled="disabled" required onchange="sub_jketenagakerjaan(this)">
                                        <option value="">..</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_ketenagakerjaan" class="col-sm-3 control-label">Jenis Ketenagakerjaan</label>
                                <div class="col-sm-6">
                                    <select name="input_ketenagakerjaan[]" id="input_ketenagakerjaan" class="form-control class-disabled js-example-basic-multiple" disabled="disabled" multiple="multiple" required>
                                        <option value="">..</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 text-center">
                            <div class="form-group form-group-sm">
                                <label for="input_nama" class="col-sm-3 control-label">Nama</label>
                                <div class="col-sm-6">
                                    <input type="text" name="input_nama" id="input_nama" class="form-control class-disabled" disabled="disabled" autocomplete="off" required>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_kategori" class="col-sm-3 control-label">Kategori</label>
                                <div class="col-sm-6">
                                    <select name="input_kategori" id="input_kategori" class="form-control class-disabled" disabled="disabled" required onchange="fc_kategoriparent(this)">
                                        <?php 
                                            if(isset($lv_jenis)){
                                                // echo '<option value="">..</option>';
                                                foreach($lv_jenis as $key => $v){
                                                    echo '<option value="'.$key.'">'.$v.'</option>';
                                                }
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_parent" class="col-sm-3 control-label">Parent</label>
                                <div class="col-sm-6">
                                    <select name="input_parent" id="input_parent" class="form-control class-disabled" disabled="disabled" required>
                                        <option value="">..</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_aktif" class="col-sm-3 control-label">Aktif</label>
                                <div class="col-sm-6">
                                    <input type="checkbox" id="input_aktif" name="input_aktif" value="1" class="class-disabled"  disabled="disabled">
                                    <label for="input_aktif"> is aktif?</label><br>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 text-center">
                            <br>
                            <div class="btn-group">
                                <button type="button" class="btn btn-info btn-sm" id="btn_add_data"><i class="fa fa-plus"></i> TAMBAH</button>
                                <button type="button" class="btn btn-success btn-sm class-disabled" id="btn_save_data" disabled="disabled"><i class="fa fa-save"></i> SIMPAN</button>
                                <button type="button" class="btn btn-danger btn-sm" id="btn_reset_data" onclick="reset_form()"><i class="fa fa-refresh"></i> BATAL</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="row full-width outspace">
        <div class="panel panel-info">
            <div class="panel-heading">
                <h3 class="panel-title">DATA <?php if(isset($title_sub)){ echo strtoupper($title_sub); } ?></h3>
            </div>
            <div class="panel-body">
                <div class="col-sm-10 text-center">
                    <div class="input-group">
                        <span class="input-group-addon">Tipe Pegawai</span>
                        <select name="type_search" id="type_search" class="form-control">
                            <?php 
                                if(isset($lv_type)){
                                    foreach($lv_type as $key => $v){
                                        echo '<option value="'.$key.'">'.$v.'</option>';
                                    }
                                }
                            ?>
                        </select>
                        <span class="input-group-addon">Sub Tipe Pegawai</span>
                        <select name="sub_type_search" id="sub_type_search" class="form-control">
                            <?php 
                                if(isset($lv_sub_type)){
                                    foreach($lv_sub_type as $key => $v){
                                        echo '<option value="'.$key.'">'.$v.'</option>';
                                    }
                                }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-sm-2 text-center">
                    <div class="btn-group">
                        <button type="button" class="btn btn-info btn-sm" id="btn_search"><i class="fa fa-search"></i> SEARCH</button>
                        <button type="button" class="btn btn-success btn-sm" id="btn_search_reset"><i class="fa fa-refresh"></i> RESET</button>
                    </div>
                </div>

                <div id="toolbarAction" style="margin-bottom: 10px;">
                    <!-- <button id="buttonInputGroupLinen" class="btn btn-info btn-sm"><i class="fa fa-plus"></i> Tambah Data</button> -->&nbsp;
                </div>
                <table id="table_data"
                    data-url="<?php echo site_url('master/Input_kompetensi/load_data?segment=jenis'); ?>"
                    data-search="true"
                    data-toolbar="#toolbarAction"
                    data-pagination="true"
                    data-toggle="table"
                >
                    <thead>
                        <tr>
                            <!-- <th data-field="RJKPRS_KODE">ID</th> -->
                            <!-- <th data-field="RJKPRS_NAMA" data-sortable="true" >NAMA</th> -->
                            <th data-field="RJKPRS_NAMA" data-sortable="true"  data-formatter="formatter_name_tree">NAMA</th>
                            <th data-field="TIPE_PEGAWAI_TEXT" data-sortable="true">TYPE PEGAWAI</th>
                            <th data-field="SUB_TIPE_PEGAWAI_TEXT" data-sortable="true">SUB TYPE PEGAWAI</th>
                            <th data-field="RJKPRS_JENIS_KETENAGAKERJAAN_TEXT" data-formatter="formatter_jenis_ketenegakerjaan" data-sortable="true">JENIS KETENAGAKERJAAN</th>
                            <th data-field="ISAKTIF" data-sortable="true" data-formatter="formatter_status" data-align="center" >STATUS</th>
                            <th data-field="RJKPRS_KODE" data-formatter="formatter_act" data-events="event_act" data-align="center">MANAGE</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
<!-- </div> -->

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
var $table_data = $('#table_data');
var xhr_get_new_id;
var xhr_save_data;
var xhrl_ketenagakerjaan;
var xhrl_parent;

$(document).ready(function(){
    jketenagakerjaan();
    getSelectSubTipePegawai();
    $('#input_ketenagakerjaan').select2();
    $('#input_act').val('');
    $('#input_id').val('');

    $('.date-container').datetimepicker({
        language: 'en',
        dateFormat: 'DD-MM-YYYY',
        pickTime: false,
        autoclose: true,
        endDate: new Date(),
        useCurrent: false
    });

    $(document).on('focus', '.date-container', function () {
        $(this).mask("99-99-9999");
    });
});

$("#btn_search").on("click", function(e){
    segment = $('#segment').val();
    type = $('#type_search').val();
    subtype = $('#sub_type_search').val();
    param = '?segment='+segment+'&type='+type+'&subtype='+subtype;
    $table_data.bootstrapTable("refresh", { url: "<?php echo site_url('master/input_kompetensi/search_data'); ?>"+param});
});

$("#btn_search_reset").on("click", function(e){
    $('#type_search').val('A').trigger('change');
    $('#sub_type_search').val('A').trigger('change');
    segment = $('#segment').val();
    param = '?segment='+segment;
    $table_data.bootstrapTable("refresh", { url: "<?php echo site_url('master/input_kompetensi/load_data'); ?>"+param});
});

$("#btn_add_data").on("click", function(e){
    $('.class-disabled').prop('disabled', false);
    $('#input_act').val('CREATE');
    segment = $('#segment').val();

    xhr_get_new_id && xhr_get_new_id.abort();
    xhr_get_new_id = $.ajax({
        type: "post",
        url: "<?php echo site_url('master/input_kompetensi/get_new_id'); ?>",
        data: {
            segment:segment
        },
        dataType: 'json',
        beforeSend: function() {

        }
    })
    .done(function (data){
        $('#input_id').val(data['newCode']);
    })
    .fail(function (jqXHR){
        console.log('Error:', jqXHR);
    })
    .always(function (){ });
});

$("#btn_save_data").on("click", function(e){
    xhr_save_data && xhr_save_data.abort();
    xhr_save_data = $.ajax({
        url:"<?php echo site_url('master/input_kompetensi/save'); ?>",
        type:"post",
        dataType:"json",
        data:$('#form').serialize(),
        beforeSend:function(){
            $('#loadingbar').modal('show');
        }
    })
    .done(function (response){
        if(response.status == 1){
            $table_data.bootstrapTable('refresh');
            reset_form();
            jketenagakerjaan();
        }
        $('#loadingbar').modal('hide');
        bootbox.alert(response.msg);
    })
    .fail(function (jqXHR){
        console.log('Error:', jqXHR);
        $('#loadingbar').modal('hide');
    })
    .always(function (){ });
});

var formatter_act = function(value,row,index){
    var btn_act = '';
    btn_act += '<button type="button" class="btn btn-primary btn-xs btn_edit"><i class="fa fa-pencil"></i> EDIT</button> ';
    btn_act += '<button type="button" class="btn btn-danger btn-xs btn_delete"><i class="fa fa-times"></i> HAPUS</button>';
    return btn_act;
}

var formatter_status = function(value,row,index){
    if(row.ISAKTIF == 1){
        return '<span class="label label-success">aktif</span>';
    }else{
        return '<span class="label label-warning">tidak aktif</span>';
    }
}

var formatter_jenis_ketenegakerjaan = function(value,row,index){
    var btn_act = '';
    if (typeof row.RJKPRS_JENIS_KETENAGAKERJAAN_TEXT != 'undefined' && row.RJKPRS_JENIS_KETENAGAKERJAAN_TEXT) {
        if(Array.isArray(row.RJKPRS_JENIS_KETENAGAKERJAAN_TEXT)){
            $.each(row.RJKPRS_JENIS_KETENAGAKERJAAN_TEXT, function(key,val) {    
                btn_act += val.RJKTK_NAMA+', ';
            });
        }
    }
    return btn_act.substring(0,100);
}

var formatter_name_tree = function(value,row,index){
    var btn_act = '';
    if (typeof row.RJKPRS_NAMA != 'undefined' && row.RJKPRS_NAMA) {
        if (typeof row.JENIS != 'undefined' && row.JENIS) {
            if(row.JENIS == '3'){
                btn_act = '<b>--></b>';
            }else if(row.JENIS == '2'){
                btn_act = '<b>-></b>';
            }
        }
        btn_act +=row.RJKPRS_NAMA;
    }
    return btn_act.substring(0,100);
}

var reset_form = function()
{
    $('#input_act').val('');
    $('#input_id').val('');
    $('#input_type').val('').trigger('change').prop('disabled',true);
    $('#input_sub_type').val('').trigger('change').prop('disabled',true);
    $('#input_ketenagakerjaan').val('').select2().trigger('change').prop('disabled',true);
    $('#input_nama').val('').prop('disabled',true);
    $('#input_aktif').val('').prop('disabled',true);
    document.getElementById("input_aktif").checked = false;
}

window.event_act = {
    'click .btn_edit':function(e, value, row, index){
        $('#input_act').val('UPDATE');
        $('#input_id').val(row.RJKPRS_KODE);
        $('#input_nama').val(row.RJKPRS_NAMA);
        $('#input_kategori').val(row.JENIS);
        f_kategoriparent(row.JENIS, row.PARENT);

        $('#input_type').val(row.RJKPRS_TIPE_PEGAWAI);
        if (typeof row.RJKPRS_TIPE_PEGAWAI != 'undefined' &&  row.RJKPRS_TIPE_PEGAWAI) {
            getSelectSubTipePegawai( row.RJKPRS_TIPE_PEGAWAI, row.RJKPRS_SUB_TIPE_PEGAWAI, row.RJKPRS_TIPE_PEGAWAI);
        }else{
            getSelectSubTipePegawai('', '', row.RJKPRS_TIPE_PEGAWAI)
        }

        if (typeof row.ISAKTIF != 'undefined' &&  row.ISAKTIF) {
            if(row.ISAKTIF == 1){
                document.getElementById("input_aktif").checked = true;
            }else{
                document.getElementById("input_aktif").checked = false;
            }
        }else{
            document.getElementById("input_aktif").checked = false;
        }
        if (typeof row.RJKPRS_JENIS_KETENAGAKERJAAN != 'undefined' &&  row.RJKPRS_JENIS_KETENAGAKERJAAN) {
            jketenagakerjaan(row.RJKPRS_TIPE_PEGAWAI, row.RJKPRS_JENIS_KETENAGAKERJAAN);
        }else{
            jketenagakerjaan(row.RJKPRS_TIPE_PEGAWAI);
        }
        $('.class-disabled').prop("disabled", false);
    },
    'click .btn_delete':function(e, value, row, index){
        bootbox.confirm("Apakah yakin akan menghapus data ini?", function(result){
            if(result){
                segment = $('#segment').val();
                $.post("<?php echo site_url('master/input_kompetensi/delete'); ?>",{id:row.RJKPRS_KODE, segment:segment},function(status){
                    if(status==1){
                        bootbox.alert('<div class="alert alert-success">Data Jenis Kompetensi Berhasil Dihapus</div>');
                        $table_data.bootstrapTable("refresh");
                    }else{
                        bootbox.alert('<div class="alert alert-danger">Data Jenis Kompetensi Gagal Dihapus</div>');
                    }
                });
            }
        });
    }
}

function jtype(el){
    jketenagakerjaan(el.value);
    getSelectSubTipePegawai(el.value);
}
function jketenagakerjaan(vjenis = '', vvalue=''){
    var html ='';
    var jenis = $('#input_type').val();
    if (typeof vjenis != 'undefined' && vjenis) {
        jenis = vjenis;
    }
    xhrl_ketenagakerjaan && xhrl_ketenagakerjaan.abort();
    xhrl_ketenagakerjaan = $.ajax({
        url:"<?php echo site_url('master/input_kompetensi/load_jenis_ketenagakerjaan'); ?>",
        type:"post",
        dataType : 'json',
        data : {jenis:jenis},
        beforeSend:function(){
            $('#loadingbar').modal('show');
        }
    })
    .done(function (response){
        if(response.status){
            html += '<option value="" >&nbsp;</option>';
            $.each(response.data, function(key,val) {    
                html += '<option value='+val.id+'>'+val.nama+'</option>';
            });   
            $('#input_ketenagakerjaan').html(html);
            if (typeof vvalue != 'undefined' &&  vvalue) {
                jenis_toarr = vvalue.split("|");
                if(jenis_toarr.length>0){
                    $('#input_ketenagakerjaan').val(jenis_toarr).select2().trigger('change');
                }
            }
        }
        $('#loadingbar').modal('hide');
    })
    .fail(function (jqXHR){
        console.log('Error:', jqXHR);
        $('#loadingbar').modal('hide');
    })
    .always(function (){ });
}

function sub_jketenagakerjaan(el){
    var html ='';
    var jenis = $('#input_type').val();
    xhrl_ketenagakerjaan && xhrl_ketenagakerjaan.abort();
    xhrl_ketenagakerjaan = $.ajax({
        url:"<?php echo site_url('master/input_kompetensi/load_sub_jenis_ketenagakerjaan'); ?>",
        type:"post",
        dataType : 'json',
        data : {
            jenis:jenis,
            sub: $(el).val(),
        },
        beforeSend:function(){
            $('#loadingbar').modal('show');
        }
    })
    .done(function (response){
        if(response.status){
            html += '<option value="" >&nbsp;</option>';
            $.each(response.data, function(key,val) {    
                html += '<option value='+val.id+'>'+val.nama+'</option>';
            });   
            $('#input_ketenagakerjaan').html(html);
            if (typeof vvalue != 'undefined' &&  vvalue) {
                jenis_toarr = vvalue.split("|");
                if(jenis_toarr.length>0){
                    $('#input_ketenagakerjaan').val(jenis_toarr).select2().trigger('change');
                }
            }
        }
        $('#loadingbar').modal('hide');
    })
    .fail(function (jqXHR){
        console.log('Error:', jqXHR);
        $('#loadingbar').modal('hide');
    })
    .always(function (){ });
}

function getSelectSubTipePegawai(jenis_tenaga='', value_jenis = '') {
    var obj_non = {
        "A": "All",
        "2.1": "Non Medis"
    };
    var obj_medis = {
        "A": "All",
        "1.1": "Dokter",
        "1.2": "Perawat/Bidan",
        "1.3": "Nakes Lain",
        "1.4": "Penunjang Medis"
    };
    var obj_all = {
        "A": "All",
        "1.1": "Dokter",
        "1.2": "Perawat/Bidan",
        "1.3": "Nakes Lain",
        "1.4": "Penunjang Medis",
        "2.1": "Non Medis"
    };

    if(jenis_tenaga == 2){
        obj = obj_non;
    }else if(jenis_tenaga == 1){
        obj = obj_medis;
    }else{
        obj = obj_all;
    }
    html = '';
    html += '<option value="">..</option>';
        $.each( obj, function( key, value ) {
            if(value_jenis == key){
                html += '<option value="'+key+'" selected>'+value+'</option>';
            }else{
                html += '<option value="'+key+'">'+value+'</option>';
            }
        });
    $('#input_sub_type').html(html);
}

function fc_kategoriparent(el){
    c_val = el.value;
    f_kategoriparent(c_val);
}

function f_kategoriparent(c_val, par = ''){
    var html ='';
    if(c_val == '1'){
        html = '<option value="">..</option>';
        $('#input_parent').html(html);
        document.getElementById("input_parent").setAttribute("disabled", "disabled");
    }else{
        document.getElementById("input_parent").removeAttribute("disabled");
        xhrl_parent && xhrl_parent.abort();
        xhrl_parent = $.ajax({
            url:"<?php echo site_url('master/input_kompetensi/load_kategoriparent'); ?>",
            type:"post",
            dataType : 'json',
            data : {kategori: c_val -1 },
            beforeSend:function(){
                $('#loadingbar').modal('show');
            }
        })
        .done(function (response){
            if(response.status){
                console.log(response);
                html += '<option value="" >&nbsp;..</option>';
                $.each(response.data, function(key,val) {    
                    html += '<option value='+val.id+'>'+val.nama+'</option>';
                });   
                $('#input_parent').html(html);
            }
            $('#loadingbar').modal('hide');
        })
        .fail(function (jqXHR){
            console.log('Error:', jqXHR);
            $('#loadingbar').modal('hide');
        })
        .always(function (){ 
            if (typeof par != 'undefined' &&  par) {
                $('#input_parent').val(par);
            }
        });
    }
}

</script>