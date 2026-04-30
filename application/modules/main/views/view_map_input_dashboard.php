<style>
</style>
<?php echo init_bootstrap_table();
/**
 * Created 06/04/2021
 * taufik ardiansyah
 */
?>

<div class="row full-width">
    <div class="col-xs-12 subheader">
        <h3 class="panel-title"><span class="blinker"><?php echo $title ?></span></h3>
    </div>
</div>
<div class="panel panel-data panel-info">
    <div class="panel-heading">
        <h3 class="panel-title"><span class="blinker">MAP HAK AKSES INPUT DASHBOARD</span></h3>
    </div>
    <div class="panel-body">
        <div class="row justify-content-md-center">
            <div class="col-sm-6 text-center">
                <div class="col-sm-8 text-center">
                    <div class="input-group">
                        <span class="input-group-addon">Nama Grup</span>
                        <input type='text' id="nama_grup_search" name="nama_grup_search" class="form-control"/>
                    </div>
                </div>
                <div class="col-sm-4 text-center">
                    <div class="btn-group">
                        <button type="button" class="btn btn-info btn-sm" id="btn_search"><i class="fa fa-search"></i> SEARCH</button>
                        <button type="button" class="btn btn-success btn-sm" id="btn_search_reset"><i class="fa fa-refresh"></i> RESET</button>
                    </div>
                </div>
                <div class="col-sm-12 text-center">
                    <table id="table_data_grup"
                        data-url="<?php echo site_url('main/input_dashboard/load_data_grup?filter=all'); ?>"
                        data-search="false"
                        data-toolbar="#toolbarAction"
                        data-pagination="true"
                        data-toggle="table"
                    >
                        <thead>
                            <tr>
                                <th data-field="ID">ID</th>
                                <th data-field="NAMA_GRUP" data-sortable="true">NAMA GRUP</th>
                                <th data-field="ID" data-formatter="formatter_act" data-events="event_act" data-align="center">SETTING</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
            <div class="col-sm-6 text-center">
                <input type="hidden" name="id_grup" id="id_grup" value="">
                <div class="col-sm-8 text-center">
                    <div class="input-group">
                        <span class="input-group-addon">Nama Grup</span>
                        <input type='text' id="nama_grup" name="nama_grup" class="form-control" disabled="disabled"/>
                    </div>
                </div>
                <div class="col-sm-4 text-center">
                    <div class="btn-group">
                        <button type="button" class="btn btn-success btn-sm" id="btn_save" disabled="disabled"><i class="fa fa-save"></i> SIMPAN</button>
                    </div>
                </div>
                <div class="col-sm-12 text-center">
                    <table id="table_data_akses"
                        data-url="<?php echo site_url('main/input_dashboard/load_data_akses?ID=all'); ?>"
                        data-search="false"
                        data-toolbar="#toolbarAction"
                        data-pagination="false"
                        data-toggle="table"
                    >
                        <thead>
                            <tr>
                                <th data-field="ID_DASHBOARD">ID</th>
                                <th data-field="NAMA_DASHBOARD">NAMA DASHBOARD</th>
                                <th data-field="AKSES_INPUT" data-formatter="input_act">AKSES INPUT</th>
                                <th data-field="AKSES_VERIF" data-formatter="verif_act">AKSES VERIF</th>
                                <th data-field="STATUS" data-formatter="status_act">STATUS AKTIF</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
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
var $table_data_grup = $('#table_data_grup');
var $table_data_akses = $('#table_data_akses');
var xhr_edit_akses;
var xhr_save_data;

$(document).ready(function(){

});

var formatter_act = function(value,row,index){
    var btn_act = '';
    btn_act += '<button type="button" class="btn btn-primary btn-xs btn_edit"><i class="fa fa-pencil"></i> EDIT</button> ';
    return btn_act;
}

var input_act = function(value,row,index){
    var btn_act = '';
    var id = row.ID_DASHBOARD;
    if(row.AKSES_INPUT == '1'){
        btn_act += '<input type="checkbox" id="input-'+id+'" checked data-toggle="toggle">';
    }else{
        btn_act += '<input type="checkbox" id="input-'+id+'" data-toggle="toggle">';
    }

    return btn_act;
}

var verif_act = function(value,row,index){
    var btn_act = '';
    var id = row.ID_DASHBOARD;
    if(row.AKSES_VERIF == '1'){
        btn_act += '<input type="checkbox" id="verif-'+id+'" checked data-toggle="toggle">';
    }else{
        btn_act += '<input type="checkbox" id="verif-'+id+'" data-toggle="toggle">';
    }

    return btn_act;
}

var status_act = function(value,row,index){
    var btn_act = '';
    var id = row.ID_DASHBOARD;
    if(row.STATUS == '1'){
        btn_act += '<input type="checkbox" id="status-'+id+'" checked data-toggle="toggle">';
    }
    else if(row.STATUS == '0'){
        btn_act += '<input type="checkbox" id="status-'+id+'" data-toggle="toggle">';
    }
    else{
        btn_act += '<input type="checkbox" id="status-'+id+'" checked data-toggle="toggle">';
    }

    return btn_act;
}

window.event_act = {
    'click .btn_edit':function(e, value, row, index){
        id = row.ID;
        nama = row.NAMA_GRUP;
        $('#id_grup').val(id);
        $('#nama_grup').val(nama);
        $('#btn_save').prop('disabled', false);
        $table_data_akses.bootstrapTable("refresh", { url: "<?php echo site_url('main/input_dashboard/load_data_akses?ID='); ?>"+id});
    }
}

$('#btn_save').on("click", function(){
    var id_grup = $('#id_grup').val();
    var input_data = [];
    var akses_data = $table_data_akses.bootstrapTable('getData');
    akses_data.forEach(function(entry) {
        var temp = [];
        temp.push(entry.ID_DASHBOARD);
        if($('#input-'+entry.ID_DASHBOARD).is(':checked')){
            temp.push('1');
        }
        else{
            temp.push('0');
        }

        if($('#verif-'+entry.ID_DASHBOARD).is(':checked')){
            temp.push('1');
        }
        else{
            temp.push('0');
        }

        if($('#status-'+entry.ID_DASHBOARD).is(':checked')){
            temp.push('1');
        }
        else{
            temp.push('0');
        }

        input_data.push(temp);
    });

    xhr_save_data && xhr_save_data.abort();
    xhr_save_data = $.ajax({
        url:"<?php echo site_url('main/input_dashboard/save_hak_akses'); ?>",
        type:"post",
        dataType:"json",
        data:{
            id_grup: id_grup,
            data: input_data
        },
        beforeSend:function(){
            $('#loadingbar').modal('show');
        }
    })
    .done(function (response){
        if(response.status == 1){
            $table_data_akses.bootstrapTable("refresh", { url: "<?php echo site_url('main/input_dashboard/load_data_akses?ID='); ?>"+id_grup});
        }
        $('#loadingbar').modal('hide');
        bootbox.alert(response.msg);
    })
    .fail(function (jqXHR){
        console.log('Error:', jqXHR);
        $('#loadingbar').modal('hide');
    })
    .always(function (){

    });
});

$("#btn_search").on("click", function(e){
    nama_grup = $('#nama_grup_search').val();
    param = '?filter='+nama_grup;
    $table_data_grup.bootstrapTable("refresh", { url: "<?php echo site_url('main/input_dashboard/load_data_grup'); ?>"+param});
});

$("#btn_search_reset").on("click", function(e){
    param = '?filter=all';
    $table_data_grup.bootstrapTable("refresh", { url: "<?php echo site_url('main/input_dashboard/load_data_grup'); ?>"+param});
});

</script>