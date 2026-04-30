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
                <div class="panel-title pull-left">INPUT DATA <?php if(isset($title_sub)){ echo strtoupper($title_sub); } ?></div>
                <div class="panel-title pull-right">
                    <button type="button" class="btn btn-success btn-sm" id="btn_add_data"><i class="fa fa-plus"></i> TAMBAH</button>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="panel-body">
                <form method="post" action="" id="form" class="form-horizontal" ><br>
                    <div class="row justify-content-md-center">
                        <div class="col-sm-6 text-center">
                            <input type="hidden" name="segment" id="segment" value="mapkewenangan">
                            <input type="hidden" name="input_id" id="input_id" value="">
                            <input type="hidden" name="input_act" id="input_act" value="">
                            <div class="form-group form-group-sm">
                                <label for="input_tgl_awal" class="col-sm-3 control-label">Tgl Awal</label>
                                <div class="col-sm-6 controls">
                                    <div id="divTanggalAwal" class="input-append date">
                                        <input class="form-control tanggal classTgl clockdate class-disabled" data-date-format="DD-MM-YYYY" placeholder="(dd-mm-YYYY)" type="text" name="input_tgl" id="input_tgl" onchange="fdate(this)"/>
                                        <span class="add-on">
                                            <i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_tgl_akhir" class="col-sm-3 control-label">Tgl Akhir</label>
                                <div class="col-sm-6 controls">
                                    <div id="divTanggalAwal" class="input-append date">
                                        <input class="form-control tanggal classTgl clockdate class-disabled" data-date-format="DD-MM-YYYY" placeholder="(dd-mm-YYYY)" type="text" name="input_tgl_akhir" id="input_tgl_akhir" onchange="fdate(this)"/>
                                        <span class="add-on">
                                            <i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_ketenagakerjaan" class="col-sm-3 control-label">Jenis Ketenagakerjaan</label>
                                <div class="col-sm-6 controls">
                                    <select name="input_ketenagakerjaan" id="input_ketenagakerjaan" class="form-control class-disabled" disabled="disabled" required onchange="oc_jenis_ketenagakerjaan(this, 'input')">
                                    <?php 
                                        if(isset($ketenagakerjaan)){
                                            echo '<option value="">..</option>';
                                            foreach($ketenagakerjaan as $key => $v){
                                                echo '<option value="'.$v["id"].'">'.$v["nama"].'</option>';
                                            }
                                        }
                                    ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_jenis" class="col-sm-3 control-label">Jenis Kompetensi</label>
                                <div class="col-sm-6 controls">
                                    <select name="input_jenis" id="input_jenis" class="form-control class-disabled" disabled="disabled" required >
                                    <?php 
                                        if(isset($jenis)){
                                            echo '<option value="">..</option>';
                                            foreach($jenis as $key => $v){
                                                echo '<option value="'.$v["id"].'">'.$v["nama"].'</option>';
                                            }
                                        }
                                    ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_kewenangan" class="col-sm-3 control-label">Kewenangan Kompetensi</label>
                                <div class="col-sm-6 controls">
                                    <select name="input_kewenangan" id="input_kewenangan" class="form-control class-disabled" disabled="disabled" required >
                                    <?php 
                                        if(isset($kewenangan)){
                                            echo '<option value="">..</option>';
                                            foreach($kewenangan as $key => $v){
                                                echo '<option value="'.$v["id"].'">'.$v["nama"].'</option>';
                                            }
                                        }
                                    ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 text-center">
                            <div class="form-group form-group-sm">
                                <label for="input_smf" class="col-sm-3 control-label">SMF</label>
                                <div class="col-sm-6 controls">
                                    <select name="input_smf[]" id="input_smf" class="form-control class-disabled js-example-basic-multiple" multiple="multiple" disabled="disabled" required >
                                    <?php 
                                        if(isset($smf)){
                                            foreach($smf as $key => $v){
                                                echo '<option value="'.$v["ID"].'">'.$v["NAMA"].'</option>';
                                            }
                                        }
                                    ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_kfk" class="col-sm-3 control-label">KFK</label>
                                <div class="col-sm-6 controls">
                                    <select name="input_kfk[]" id="input_kfk" class="form-control class-disabled js-example-basic-multiple" multiple="multiple" disabled="disabled" required >
                                    <?php 
                                        if(isset($kfk)){
                                            foreach($kfk as $key => $v){
                                                echo '<option value="'.$v["ID"].'">'.$v["NAMA"].'</option>';
                                            }
                                        }
                                    ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_perawat" class="col-sm-3 control-label">Level Perawat</label>
                                <div class="col-sm-6 controls">
                                    <select name="input_perawat[]" id="input_perawat" class="form-control class-disabled js-example-basic-multiple" multiple="multiple" disabled="disabled" required >
                                    <?php 
                                        if(isset($perawat)){
                                            foreach($perawat as $key => $v){
                                                echo '<option value="'.$v["ID"].'">'.$v["NAMA"].'</option>';
                                            }
                                        }
                                    ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 text-center">
                            <br>
                            <div class="btn-group">
                                <button type="button" class="btn btn-info btn-sm" id="btn_add_data_new"><i class="fa fa-plus"></i> TAMBAH BARU</button>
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
                <div class="row justify-content-md-center form-group form-group-sm">
                    <div class="col-sm-6 text-center">
                        <div class="form-group form-group-sm">
                            <label for="search_ketenagakerjaan" class="col-sm-3 control-label">Jenis Ketenagakerjaan</label>
                            <div class="col-sm-6">
                                <select name="search_ketenagakerjaan" id="search_ketenagakerjaan" class="form-control" onchange="oc_jenis_ketenagakerjaan(this, 'search')">
                                    <?php 
                                        if(isset($ketenagakerjaan)){
                                            echo '<option value="">..</option>';
                                            foreach($ketenagakerjaan as $key => $v){
                                                echo '<option value="'.$v["id"].'">'.$v["nama"].'</option>';
                                            }
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 text-center">
                        <div class="form-group form-group-sm">
                            <label for="search_smf" class="col-sm-3 control-label">SMF</label>
                            <div class="col-sm-6 controls">
                                <select name="search_smf" id="search_smf" class="form-control"  >
                                <?php
                                    echo '<option value="">..</option>';
                                    if(isset($smf)){
                                        foreach($smf as $key => $v){
                                            echo '<option value="'.$v["ID"].'">'.$v["NAMA"].'</option>';
                                        }
                                    }
                                ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-md-center form-group form-group-sm">
                    <div class="col-sm-6 text-center">
                        <div class="form-group form-group-sm">
                            <label for="search_jenis" class="col-sm-3 control-label">Jenis Kompetensi</label>
                            <div class="col-sm-9 controls">
                                <select name="search_jenis" id="search_jenis" class="form-control class-disabled"  >
                                <?php 
                                    if(isset($jenis)){
                                        echo '<option value="">..</option>';
                                        foreach($jenis as $key => $v){
                                            echo '<option value="'.$v["id"].'">'.$v["nama"].'</option>';
                                        }
                                    }
                                ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 text-center">
                        <div class="form-group form-group-sm">
                            <label for="search_kfk" class="col-sm-3 control-label">KFK</label>
                            <div class="col-sm-6 controls">
                                <select name="search_kfk" id="search_kfk" class="form-control"  >
                                <?php 
                                    echo '<option value="">..</option>';
                                    if(isset($kfk)){
                                        foreach($kfk as $key => $v){
                                            echo '<option value="'.$v["ID"].'">'.$v["NAMA"].'</option>';
                                        }
                                    }
                                ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row justify-content-md-center form-group form-group-sm">
                    <div class="col-sm-6 text-center">
                        <div class="form-group form-group-sm">
                            <label for="search_kewenangan" class="col-sm-3 control-label">Kewenangan Kompetensi</label>
                            <div class="col-sm-9 controls">
                                <select name="search_kewenangan" id="search_kewenangan" class="form-control class-disabled"  >
                                <?php 
                                    if(isset($kewenangan)){
                                        echo '<option value="">..</option>';
                                        foreach($kewenangan as $key => $v){
                                            echo '<option value="'.$v["id"].'">'.$v["nama"].'</option>';
                                        }
                                    }
                                ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 text-center">
                        <div class="form-group form-group-sm">
                            <label for="search_perawat" class="col-sm-3 control-label">Level Perawat</label>
                            <div class="col-sm-6 controls">
                                <select name="search_perawat" id="search_perawat" class="form-control"  >
                                <?php 
                                    echo '<option value="">..</option>';
                                    if(isset($perawat)){
                                        foreach($perawat as $key => $v){
                                            echo '<option value="'.$v["ID"].'">'.$v["NAMA"].'</option>';
                                        }
                                    }
                                ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-md-center form-group form-group-sm">
                    <div class="col-sm-12 text-center">
                        <div class="btn-group">
                            <button type="button" class="btn btn-info btn-sm" id="btn_search"><i class="fa fa-search"></i> SEARCH</button>
                            <button type="button" class="btn btn-success btn-sm" id="btn_search_reset"><i class="fa fa-refresh"></i> RESET</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="panel-body">
                <div id="toolbarAction" style="margin-bottom: 10px;">
                    <!-- <button id="buttonInputGroupLinen" class="btn btn-info btn-sm"><i class="fa fa-plus"></i> Tambah Data</button> -->&nbsp;
                </div>
                <table id="table_data"
                    data-url="<?php echo site_url('master/Input_kompetensi/load_data?segment=mapkewenangan'); ?>"
                    data-search="true"
                    data-toolbar="#toolbarAction"
                    data-pagination="true"
                    data-minimum-count-columns="2"
                    data-show-pagination-switch="false"
                    data-page-list="[20, 50, 100, ALL]"
                    data-row-style="rowStyle"
                    data-toggle="table"
                    data-show-footer="false"
                    data-show-pagination-switch="false"
                >
                    <thead>
                        <tr>
                            <!-- <th data-field="MKKP_ID" data-sortable="false" data-align="center">ID</th> -->
                            <th data-field="MKKP_TGL_AWAL" data-sortable="true" data-align="center" >Tgl awal</th>
                            <th data-field="MKKP_TGL_AKHIR" data-sortable="true" data-align="center" >Tgl akhir</th>
                            <th data-field="RJKPRS_NAMA" data-sortable="true">Jenis</th>
                            <th data-field="MKKPRS_NAMA_KOMPETENSI" data-sortable="true">Kewenangan</th>
                            <th data-field="MSMF_NAMA" data-sortable="true">SMF</th>
                            <th data-field="MKFK_NAMA" data-sortable="true">KFK</th>
                            <th data-field="RLPKP_NAMA" data-sortable="true">Level</th>
                            <th data-field="MKKP_ID" data-formatter="formatter_act" data-events="event_act" data-align="center">MANAGE</th>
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
var xhrl_subtype;
var xhrl_jenis;
var xhrl_kewenangan;
var v_tgl_awal = '<?php if(isset($_SESSION['input_kompetensi_v_tglawal'])){ echo $this->session->userdata('input_kompetensi_v_tglawal'); } ?>';
var v_tgl_akhir = '<?php if(isset($_SESSION['input_kompetensi_v_tglakhir'])){ echo $this->session->userdata('input_kompetensi_v_tglakhir'); } ?>';
var v_jenis = '<?php if(isset($_SESSION['input_kompetensi_v_jenis'])){ echo $this->session->userdata('input_kompetensi_v_jenis'); } ?>';
var v_kewenangan = '<?php if(isset($_SESSION['input_kompetensi_v_kewenangan'])){ echo $this->session->userdata('input_kompetensi_v_kewenangan'); } ?>';
var v_ketenagakerjaan = '<?php if(isset($_SESSION['input_kompetensi_v_ketenagakerjaan'])){ echo $this->session->userdata('input_kompetensi_v_ketenagakerjaan'); } ?>';

$('#input_smf').select2();
$('#input_kfk').select2();
$('#input_perawat').select2();
var $table_data = $('#table_data');

$(document).ready(function(){
    $('#jenis_search').select2();
    $('#kewenangan_search').select2();

    $('#search_ketenagakerjaan').select2();
    $('#search_jenis').select2();

    $('#search_smf').select2();
    $('#search_kfk').select2();
    $('#search_perawat').select2();
    $('#search_kewenangan').select2();
    $('#search_jenis').select2();

    $('#input_jenis').select2();
    $('#input_kewenangan').select2();
    $('#input_ketenagakerjaan').select2();
    $('#input_act').val('');
    $('#input_id').val('');
    
    $('#divTanggalAwal').datetimepicker({
        // language: 'pt-BR',
        // autoclose: true
        language: 'en',
        dateFormat: 'DD-MM-YYYY',
        pickTime: false,
        autoclose: true,
        endDate: new Date(),
        useCurrent: false
    });

    $(document).on('focus', '.tanggal', function () {
        $(this).mask("99-99-9999");
    });

    if (typeof v_tgl_awal != 'undefined' &&  v_tgl_awal) {
        $('#input_tgl').val(v_tgl_awal).prop('disabled',true);
    }else{
        $('#input_tgl').val(getServerDate()).prop('disabled',true);
    }
    if (typeof v_tgl_akhir != 'undefined' &&  v_tgl_akhir) {
        $('#input_tgl_akhir').val(v_tgl_akhir).prop('disabled',true);
    }else{
        $('#input_tgl_akhir').val(getServerDate()).prop('disabled',true);
    }

    if (typeof v_ketenagakerjaan != 'undefined' &&  v_ketenagakerjaan) {
        $('#input_ketenagakerjaan').val(v_ketenagakerjaan).select2().prop('disabled',true);
    }else{
        $('#input_ketenagakerjaan').val('').prop('disabled',true);
    }
    if (typeof v_jenis != 'undefined' &&  v_jenis) {
        $('#input_jenis').val(v_jenis).trigger('change').prop('disabled',true);
    }else{
        $('#input_jenis').val('').trigger('change').prop('disabled',true);
    }
    if (typeof v_jenis != 'undefined' &&  v_jenis) {
        $('#input_jenis').val(v_jenis).trigger('change').prop('disabled',true);
    }else{
        $('#input_jenis').val('').trigger('change').prop('disabled',true);
    }
    if (typeof v_kewenangan != 'undefined' &&  v_kewenangan) {
        $('#input_kewenangan').val(v_kewenangan).trigger('change').prop('disabled',true);
    }else{
        $('#input_kewenangan').val('').trigger('change').prop('disabled',true);
    }
    $('#tgl_search').val(getServerDate());

    $('#toolbarAction').find('select').change(function () {
        $table_data.bootstrapTable('refreshOptions', {
            exportDataType: $(this).val(),
            exportTypes: ['csv'],
        });
    });
});

$("#btn_search").on("click", function(e){
    segment = $('#segment').val();
    ketenagakerjaan = $('#search_ketenagakerjaan').val();
    jenis = $('#search_jenis').val();
    kewenangan = $('#search_kewenangan').val();
    smf = $('#search_smf').val();
    kfk = $('#search_kfk').val();
    perawat = $('#search_perawat').val();
    param = '?segment='+segment+'&ketenagakerjaan='+ketenagakerjaan+'&jenis='+jenis+'&kewenangan='+kewenangan+'&smf='+smf+'&kfk='+kfk+'&perawat='+perawat;
    $table_data.bootstrapTable("refresh", { url: "<?php echo site_url('master/input_kompetensi/search_data'); ?>"+param});
});

$("#btn_search_reset").on("click", function(e){
    $('#search_ketenagakerjaan').val('').trigger('change');
    $('#search_jenis').val('').trigger('change');
    $('#search_kewenangan').val('').trigger('change');
    $('#search_smf').val('').trigger('change');
    $('#search_kfk').val('').trigger('change');
    $('#search_perawat').val('').trigger('change');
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
$("#btn_add_data_new").on("click", function(e){
    $('.class-disabled').prop('disabled', false);

    $('#input_act').val('CREATE');
    $('#input_tgl').val(getServerDate());
    $('#input_tgl_akhir').val(getServerDate());
    $('#input_ketenagakerjaan').val('').select2().trigger('change');
    $('#input_jenis').val('').select2().trigger('change');
    $('#input_kewenangan').val('').select2().trigger('change');
    $('#input_smf').val('').select2().trigger('change');
    $('#input_kfk').val('').select2().trigger('change');
    $('#input_perawat').val('').select2().trigger('change');
    // document.getElementById('btn_save_data').disabled = false;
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
        $('#loadingbar').modal('hide');
        bootbox.alert(response.msg);
        if(response.status == 1){
            $table_data.bootstrapTable('refresh');
            reset_form('save');
        }       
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

var reset_form = function(el='')
{
    $('#input_act').val('');
    $('#input_id').val('');
    $('#input_tgl').val(getServerDate()).prop('disabled',true);
    $('#input_tgl_akhir').val(getServerDate()).prop('disabled',true);
    $('#input_ketenagakerjaan').val('').select2().trigger('change').prop('disabled',true);
    $('#input_jenis').val('').select2().trigger('change').prop('disabled',true);
    $('#input_kewenangan').val('').select2().trigger('change').prop('disabled',true);
    $('#input_smf').val('').select2().trigger('change').prop('disabled',true);
    $('#input_kfk').val('').select2().trigger('change').prop('disabled',true);
    $('#input_perawat').val('').select2().trigger('change').prop('disabled',true);
    document.getElementById('btn_save_data').disabled = true;
}

window.event_act = {
    'click .btn_edit':function(e, value, row, index){
        $('#input_act').val('UPDATE');
        $('#input_id').val(row.MKKP_ID);
        
        if (typeof row.MKKPRS_JENIS_MKK != 'undefined' &&  row.MKKPRS_JENIS_MKK) {
            $('#input_ketenagakerjaan').val(row.MKKPRS_JENIS_MKK).select2();
        }else if (typeof row.MKKPRS_JENIS_RJ != 'undefined' &&  row.MKKPRS_JENIS_RJ) {
            $('#input_ketenagakerjaan').val(row.MKKPRS_JENIS_RJ).select2();
        }else{
            $('#input_ketenagakerjaan').val('').select2();
        }
        $('#input_tgl').val(row.TGL_AWAL);
        $('#input_tgl_akhir').val(row.TGL_AKHIR);
        $('#input_jenis').val(row.REF_JNS_KOMPT_PEG_RS_RJKPRS_KD).trigger('change');
        $('#input_kewenangan').val(row.MST_KEW_KOMPT_PEG_RS_MKKPRS_KD).trigger('change');

        if (typeof row.MSMF_KODE != 'undefined' &&  row.MSMF_KODE) {
            $("#input_smf").val(row.MSMF_KODE.split("|")).trigger('change');
        }else{
            $("#input_smf").val('').trigger('change');
        }
        if (typeof row.MKFK_KODE != 'undefined' &&  row.MKFK_KODE) {
            $("#input_kfk").val(row.MKFK_KODE.split("|")).trigger('change');
        }else{
            $("#input_kfk").val('').trigger('change');
        }
        if (typeof row.RLPKP_KODE != 'undefined' &&  row.RLPKP_KODE) {
            $("#input_perawat").val(row.RLPKP_KODE.split("|")).trigger('change');
        }else{
            $("#input_perawat").val('').trigger('change');
        }

        $('.class-disabled').prop("disabled", false);
    },
    'click .btn_delete':function(e, value, row, index){
        bootbox.confirm("Apakah yakin akan menghapus data ini?", function(result){
            if(result){
                segment = $('#segment').val();
                $.post("<?php echo site_url('master/input_kompetensi/delete'); ?>",{id:row.MKKP_ID, segment:segment},function(status){
                    if(status==1){
                        bootbox.alert('<div class="alert alert-success">Data Map Kewenangan Kompetensi Berhasil Dihapus</div>');
                        $table_data.bootstrapTable("refresh");
                    }else{
                        bootbox.alert('<div class="alert alert-danger">Data Map Kewenangan Kompetensi Gagal Dihapus</div>');
                    }
                });
            }
        });
    }
}

function fdate(el){
    if (typeof el.value != 'undefined' && el.value) {
        let dateArray = el.value.split("-");
        let dateInput = dateArray[2]+'/'+dateArray[1]+'/'+dateArray[0];
        let dateObj = new Date(dateInput);
        if(isNaN(dateObj)){
            $('#'+el.id).val('');
        }
    }else{
        $('#'+el.id).val(getServerDate());
    }
}

function oc_jenis_ketenagakerjaan(el, ejenis=''){
    func_carijenis(el.value, ejenis);
    func_carikewenangan(el.value, ejenis);
}

function func_carijenis(vJenisKetenagakerjaan='', ejenis=''){
    vjenis = 'input_jenis';
    if (typeof ejenis != 'undefined' &&  ejenis) {
        vjenis = ejenis+'_jenis';
    }
    var html ='';
    xhrl_jenis && xhrl_jenis.abort();
    xhrl_jenis = $.ajax({
        url:"<?php echo site_url('master/input_kompetensi/filter_jenis'); ?>",
        type:"post",
        dataType : 'json',
        data : {
            jenis: vJenisKetenagakerjaan,
        },
        beforeSend:function(){
            $('#loadingbar').modal('show');
        }
    })
    .done(function (response){
        html += '<option value="">..</option>';
        if(response.status){
            $.each(response.data, function(key,val) {    
                html += '<option value='+val.id+'>'+val.nama+'</option>';
            });   
            $('#'+vjenis).html(html);
        }else{
            $('#'+vjenis).html(html);
        }
        $('#loadingbar').modal('hide');
    })
    .fail(function (jqXHR){
        console.log('Error:', jqXHR);
        $('#loadingbar').modal('hide');
    })
    .always(function (){ });
}

function func_carikewenangan(vJenisKetenagakerjaan='', ekewenangan=''){
    vkewenangan = 'input_kewenangan';
    if (typeof ekewenangan != 'undefined' &&  ekewenangan) {
        vkewenangan = ekewenangan+'_kewenangan';
    }
    var html ='';
    xhrl_kewenangan && xhrl_kewenangan.abort();
    xhrl_kewenangan = $.ajax({
        url:"<?php echo site_url('master/input_kompetensi/filter_kewenangan'); ?>",
        type:"post",
        dataType : 'json',
        data : {
            jenis: vJenisKetenagakerjaan,
        },
        beforeSend:function(){
            $('#loadingbar').modal('show');
        }
    })
    .done(function (response){
        html += '<option value="">..</option>';
        if(response.status){
            $.each(response.data, function(key,val) {    
                html += '<option value='+val.id+'>'+val.nama+'</option>';
            });   
            $('#'+vkewenangan).html(html);
        }else{
            $('#'+vkewenangan).html(html);
        }
        $('#loadingbar').modal('hide');
    })
    .fail(function (jqXHR){
        console.log('Error:', jqXHR);
        $('#loadingbar').modal('hide');
    })
    .always(function (){ });
}

</script>

