<?php echo init_bootstrap_table(); 
/**
 * Created 06/04/2021
 * taufik ardiansyah
 */
?>

<style>
    .date.lining { display: inline-block; height: 30px; }
    .tanggal_cari { width: 100px; }
</style>



<!-- <div class="panel-heading">
    <h3 class="panel-title"><span class="blinker"><?php echo strtoupper($title); ?></span></h3>
</div>
<div class="panel-body"> -->
    <div class="row full-width outspace">
        <div class="panel panel-info">
            <div class="panel-heading">
                <h3 class="panel-title">INPUT DATA DASHBOARD PARKIR</h3>
            </div>
            <div class="panel-body">
                <form method="post" action="" id="form" class="form-horizontal" ><br>
                    <div class="row justify-content-md-center">
                        <div class="col-sm-6 text-center">
                            <input type="hidden" name="segment" id="segment" value="parkir">
                            <input type="hidden" name="input_id" id="input_id" value="">
                            <input type="hidden" name="input_act" id="input_act" value="">
                            <div class="form-group form-group-sm">
                                <label for="input_tgl" class="col-sm-3 control-label">Tanggal</label>
                                <div class="col-sm-6">
                                    <div class="date date-container" style="width:100%">
                                        <input type='text' id="input_tgl" name="input_tgl" class="form-control input-date class-disabled" data-date-format="DD-MM-YYYY" placeholder="(dd-mm-YYYY)"/>
                                        <!-- <span class="input-group-addon"><span class="fa fa-calendar"></span></span> -->
                                    </div>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_jenis" class="col-sm-3 control-label">Jenis Parkir</label>
                                <div class="col-sm-6">
                                    <select name="input_jenis" id="input_jenis" class="form-control class-disabled" disabled="disabled">
                                        <option value="1">Reguler</option>
                                        <option value="2">Valet</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_kendaraan" class="col-sm-3 control-label">Jenis Kendaraan</label>
                                <div class="col-sm-6">
                                    <select name="input_kendaraan" id="input_kendaraan" class="form-control class-disabled" disabled="disabled">
                                        <option value="1">Mobil</option>
                                        <option value="2">Motor</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 text-center">
                            <div class="form-group form-group-sm">
                                <label for="input_jml_masuk" class="col-sm-3 control-label">Jumlah Masuk</label>
                                <div class="col-sm-6">
                                    <input type="number" name="input_jml_masuk" min="0" id="input_jml_masuk" class="form-control class-disabled" disabled="disabled">
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_jml_keluar" class="col-sm-3 control-label">Jumlah Keluar</label>
                                <div class="col-sm-6">
                                    <input type="number" name="input_jml_keluar" min="0" id="input_jml_keluar" class="form-control class-disabled" disabled="disabled">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 text-center">
                            <br>
                            <?php if($detail_akses[0]['AKSES_INPUT'] == '1'){ ?>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-info btn-sm" id="btn_add_data"><i class="fa fa-plus"></i> TAMBAH</button>
                                    <button type="button" class="btn btn-success btn-sm class-disabled" id="btn_save_data" disabled="disabled"><i class="fa fa-save"></i> SIMPAN</button>
                                    <button type="button" class="btn btn-danger btn-sm" id="btn_reset_data" onclick="reset_form()"><i class="fa fa-refresh"></i> BATAL</button>
                                </div>
                            <?php } ?>
                        </div>
                </div>
                </form>
            </div>
        </div>
    </div>

    <div class="row full-width outspace">
        <div class="panel panel-info">
            <div class="panel-heading">
                <h3 class="panel-title">DATA PARKIR</h3>
            </div>
            <div class="panel-body">
                <div class="col-sm-10 text-center">
                    <div class="input-group">
                        <span class="input-group-addon">Tanggal</span>
                        <form autocomplete="off">
                        <div class="date date-container" style="width:100%">
                            <input type='text' id="tgl_search" name="tgl_search" class="form-control input-date" data-date-format="DD-MM-YYYY" placeholder="(dd-mm-YYYY)"/>
                            <!-- <span class="input-group-addon"><span class="fa fa-calendar"></span></span> -->
                        </div>
                        </form>
                        <!-- <input class="datepicker form-control" style="margin: 0; border-radius: 0;" data-inputmask="'alias': 'date'" type="text" data-date-format="DD-MM-YYYY" id="tgl_search" name="tgl_search"> -->
                        <span class="input-group-addon">Jenis</span>
                        <select name="jenis_search" id="jenis_search" class="form-control">
                            <option value="999">Semua Jenis</option>
                            <option value="1">Reguler</option>
                            <option value="2">Valet</option>
                        </select>
                        <span class="input-group-addon">Status Verif</span>
                        <select name="verif_search" id="verif_search" class="form-control">
                            <option value="999">Semua</option>
                            <option value="1">Sudah Verif</option>
                            <option value="0">Belum Verif</option>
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
                    data-url="<?php echo site_url('main/input_dashboard/load_data?segment=parkir'); ?>"
                    data-search="true"
                    data-toolbar="#toolbarAction"
                    data-pagination="true"
                    data-toggle="table"
                >
                    <thead>
                        <tr>
                            <th data-field="LJPRS_ID">ID</th>
                            <th data-field="TGL" data-sortable="true">TANGGAL</th>
                            <th data-field="LJPRS_JML_MASUK" data-sortable="true">JUMLAH MASUK</th>
                            <th data-field="LJPRS_JML_KELUAR" data-sortable="true">JUMLAH KELUAR</th>
                            <th data-field="LJPRS_JENIS_PARKIR" data-sortable="true" data-formatter="formatter_jenis" data-align="center" >JENIS</th>
                            <th data-field="LJPRS_JENIS_KENDARAAN" data-sortable="true" data-formatter="formatter_kendaraan" data-align="center" >KENDARAAN</th>
                            <th data-field="LJPRS_IS_VERIF" data-sortable="true" data-formatter="formatter_verif" data-align="center" >VERIF</th>
                            <th data-field="TGL_VERIF" data-sortable="true">TANGGAL VERIF</th>
                            <th data-field="LJPRS_ID" data-formatter="formatter_act" data-events="event_act" data-align="center">MANAGE</th>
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

$(document).ready(function(){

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

        $('#input_tgl').val(getServerDate()).prop('disabled',true);
        $('#tgl_search').val(getServerDate());
});

$("#btn_search").on("click", function(e){
    segment = $('#segment').val();
    tgl = $('#tgl_search').val();
    jenis = $('#jenis_search').val();
    verif = $('#verif_search').val();
    param = '?segment='+segment+'&tgl='+tgl+'&jenis='+jenis+'&verif='+verif;
    $table_data.bootstrapTable("refresh", { url: "<?php echo site_url('main/input_dashboard/search_data'); ?>"+param});
});

$("#btn_search_reset").on("click", function(e){
    $('#tgl_search').val(getServerDate());
    $('#jenis_search').val('999').trigger('change');
    $('#verif_search').val('999').trigger('change');
    segment = $('#segment').val();
    param = '?segment='+segment;
    $table_data.bootstrapTable("refresh", { url: "<?php echo site_url('main/input_dashboard/load_data'); ?>"+param});
});

$("#btn_add_data").on("click", function(e){
    $('.class-disabled').prop('disabled', false);
    $('#input_act').val('CREATE');
    segment = $('#segment').val();

    xhr_get_new_id && xhr_get_new_id.abort();
    xhr_get_new_id = $.ajax({
        type: "post",
        url: "<?php echo site_url('main/input_dashboard/get_new_id'); ?>",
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
    .always(function (){

    });
    // $.ajax({
    //     type: "post",
    //     url: "<?php echo site_url('main/input_dashboard/get_new_id'); ?>",
    //     data: {
    //         segment:segment
    //     },
    //     dataType: 'json',
    //     beforeSend: function() {

    //     },
    //     success: function(str) {
    //         $('#input_id').val(str['newCode']);
    //     },
    //     error: function (jqXHR, textStatus, errorThrown)
    //     {
    //         toastr.error("Error get data from ajax");
    //     }
    // });

});

$("#btn_save_data").on("click", function(e){
    xhr_save_data && xhr_save_data.abort();
    xhr_save_data = $.ajax({
        url:"<?php echo site_url('main/input_dashboard/save'); ?>",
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

    // $.ajax({
    //     url:"<?php echo site_url('main/input_dashboard/save'); ?>",
    //     type:"post",
    //     dataType:"json",
    //     data:$('#form').serialize(),
    //     beforeSend:function(){
    //         $('#loadingbar').modal('show');
    //     },
    //     success: function(response){
    //         if(response.status == 1){
    //             $table_data.bootstrapTable('refresh');
    //             reset_form();
    //         }
    //         $('#loadingbar').modal('hide');
    //         bootbox.alert(response.msg);
    //     },
    //     error: function(){
    //         $('#loadingbar').modal('hide');
    //     }
    // });
});

var formatter_act = function(value,row,index){
    var btn_act = '';
    var allow_deleted = '';
    if(row.LJPRS_IS_VERIF == 0){
        <?php if($detail_akses[0]['AKSES_VERIF'] == '1'){ ?>
            btn_act += '<button type="button" class="btn btn-success btn-xs btn_verif"><i class="fa fa-check-circle"></i> VERIF</button> ';
        <?php } ?>
        <?php if($detail_akses[0]['AKSES_INPUT'] == '1'){ ?>
            btn_act += '<button type="button" class="btn btn-primary btn-xs btn_edit"><i class="fa fa-pencil"></i> EDIT</button> ';
            btn_act += '<button type="button" class="btn btn-danger btn-xs btn_delete"'+allow_deleted+'><i class="fa fa-times"></i> HAPUS</button>';
        <?php } ?>
    }
    return btn_act;
}

var formatter_jenis = function(value,row,index){
    if(row.LJPRS_JENIS_PARKIR == 1){
        return '<span class="label label-success">Reguler</span>';
    }else{
        return '<span class="label label-primary">Valet</span>';
    }
}

var formatter_kendaraan = function(value,row,index){
    if(row.LJPRS_JENIS_KENDARAAN == 1){
        return '<span class="label label-success">Mobil</span>';
    }else{
        return '<span class="label label-primary">Motor</span>';
    }
}

var formatter_verif = function(value,row,index){
    if(row.LJPRS_IS_VERIF == 1){
        return '<span class="label label-success">Sudah Verif</span>';
    }else{
        return '<span class="label label-warning">Belum Verif</span>';
    }
}


var reset_form = function()
{
    $('#input_tgl').val(getServerDate()).prop('disabled',true);
    $('#input_jml_masuk').val('').prop('disabled',true);
    $('#input_jml_keluar').val('').prop('disabled',true);
    $('#input_jenis').val('1').trigger('change').prop('disabled',true);
    $('#input_kendaraan').val('1').trigger('change').prop('disabled',true);
    $('#btn_save_data').prop('disabled',true);
}

window.event_act = {
    'click .btn_verif':function(e, value, row, index){
        bootbox.confirm("Apakah yakin akan memverifikasi data ini?", function(result){
            if(result){
                segment = $('#segment').val();
                $.post("<?php echo site_url('main/input_dashboard/verif'); ?>",{id:row.LJPRS_ID, segment:segment},function(status){
                    if(status==1){
                        bootbox.alert('<div class="alert alert-success">Data Dashboard Parkir Berhasil Diverifikasi</div>');
                        $table_data.bootstrapTable("refresh");
                    }else{
                        bootbox.alert('<div class="alert alert-danger">Data Dashboard Parkir Gagal Diverifikasi</div>');
                    }
                });
            }
        });
    },
    'click .btn_edit':function(e, value, row, index){
        $('#input_act').val('UPDATE');
        $('#input_id').val(row.LJPRS_ID);
        $('#input_tgl').val(row.TGL);
        $('#input_jml_masuk').val(row.LJPRS_JML_MASUK);
        $('#input_jml_keluar').val(row.LJPRS_JML_KELUAR);
        $('#input_jenis').val(row.LJPRS_JENIS_PARKIR).trigger('change');
        $('#input_kendaraan').val(row.LJPRS_JENIS_KENDARAAN).trigger('change');

        $('.class-disabled').prop("disabled", false);
        //$('#btn_reset_data').prop("disabled", false);
    },
    'click .btn_delete':function(e, value, row, index){
        bootbox.confirm("Apakah yakin akan menghapus data ini?", function(result){
            if(result){
                segment = $('#segment').val();
                $.post("<?php echo site_url('main/input_dashboard/delete'); ?>",{id:row.LJPRS_ID, segment:segment},function(status){
                    if(status==1){
                        bootbox.alert('<div class="alert alert-success">Data Dashboard Parkir Berhasil Dihapus</div>');
                        $table_data.bootstrapTable("refresh");
                    }else{
                        bootbox.alert('<div class="alert alert-danger">Data Dashboard Parkir Gagal Dihapus</div>');
                    }
                });
            }
        });
    }
}


</script>