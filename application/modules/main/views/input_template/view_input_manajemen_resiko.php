<?php echo init_bootstrap_table(); ?>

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
                <h3 id="panel_title_input" class="panel-title">INPUT MANAJEMEN RISIKO</h3>
            </div>
            <div class="panel-body">
                <form method="post" action="" id="form" class="form-horizontal" ><br>
                    <div class="row justify-content-md-center">
                        <div class="col-sm-12 text-center">
                            <input type="hidden" name="segment" id="segment" value="<?php echo $segment; ?>">
                            <input type="hidden" name="input_id" id="input_id" value="">
                            <input type="hidden" name="input_act" id="input_act" value="">
                            <div class="form-group form-group-sm">
                                <label for="pernyataan_resiko" class="col-sm-3 control-label">Pernyataan Risiko</label>
                                <div class="col-sm-6">
                                    <textarea id="pernyataan_resiko" name="pernyataan_resiko" class="form-control class-disabled" disabled="disabled"></textarea>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="tahun_resiko" class="col-sm-3 control-label">Tahun Risiko</label>
                                <div class="col-sm-6">
                                    <select id="tahun_resiko" name="tahun_resiko" class="form-control class-disabled" disabled="disabled">
                                        <option value="">...</option>
                                        <?php
                                            $tahun = date("Y");
                                            $tahun_awal = (int)$tahun - 3;
                                            $tahun_akhir = (int)$tahun + 3;
                                            for ($i=$tahun_awal; $i <= $tahun_akhir; $i++) { 
                                                echo '<option value="'.$i.'">'.$i.'</option>';
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="unit_instalasi" class="col-sm-3 control-label">Satker</label>
                                <div class="col-sm-6">
                                    <select id="unit_instalasi" name="unit_instalasi" class="form-control class-disabled" disabled="disabled">
                                        
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-1"></div>
                        <div class="col-sm-2 text-center" style="border-right: 1px dotted blue;">
                            <h4>Inputan Skor</h4> <span class="label label-info">Risiko Awal</span>
                            <hr />
                            <div class="form-group form-group-sm">
                                <label for="skor_dampak_awal" class="col-sm-6 control-label">Dampak</label>
                                <div class="col-sm-6">
                                    <input type="number" id="skor_dampak_awal" name="skor_dampak_awal" class="form-control class-disabled" disabled="disabled" min="1" max="5" oninput="validity.valid||(value='');"/>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="skor_probabilitas_awal" class="col-sm-6 control-label">Probabilitas</label>
                                <div class="col-sm-6">
                                    <input type="number" id="skor_probabilitas_awal" name="skor_probabilitas_awal" class="form-control class-disabled" disabled="disabled" min="1" max="5" oninput="validity.valid||(value='');"/>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-2 text-center" style="border-right: 1px dotted blue;">
                            <h4>Inputan Skor</h4> <span class="label label-info">TW 1</span>
                            <hr />
                            <div class="form-group form-group-sm">
                                <label for="skor_dampak_tw1" class="col-sm-6 control-label">Dampak</label>
                                <div class="col-sm-6">
                                    <input type="number" id="skor_dampak_tw1" name="skor_dampak_tw1" class="form-control class-disabled" disabled="disabled" min="1" max="5" oninput="validity.valid||(value='');"/>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="skor_probabilitas_tw1" class="col-sm-6 control-label">Probabilitas</label>
                                <div class="col-sm-6">
                                    <input type="number" id="skor_probabilitas_tw1" name="skor_probabilitas_tw1" class="form-control class-disabled" disabled="disabled" min="1" max="5" oninput="validity.valid||(value='');"/>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-2 text-center" style="border-right: 1px dotted blue;">
                            <h4>Inputan Skor</h4> <span class="label label-info">TW 2</span>
                            <hr />
                            <div class="form-group form-group-sm">
                                <label for="skor_dampak_tw2" class="col-sm-6 control-label">Dampak</label>
                                <div class="col-sm-6">
                                    <input type="number" id="skor_dampak_tw2" name="skor_dampak_tw2" class="form-control class-disabled" disabled="disabled" min="1" max="5" oninput="validity.valid||(value='');"/>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="skor_probabilitas_tw2" class="col-sm-6 control-label">Probabilitas</label>
                                <div class="col-sm-6">
                                    <input type="number" id="skor_probabilitas_tw2" name="skor_probabilitas_tw2" class="form-control class-disabled" disabled="disabled" min="1" max="5" oninput="validity.valid||(value='');"/>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-2 text-center" style="border-right: 1px dotted blue;">
                            <h4>Inputan Skor</h4> <span class="label label-info">TW 3</span>
                            <hr />
                            <div class="form-group form-group-sm">
                                <label for="skor_dampak_tw3" class="col-sm-6 control-label">Dampak</label>
                                <div class="col-sm-6">
                                    <input type="number" id="skor_dampak_tw3" name="skor_dampak_tw3" class="form-control class-disabled" disabled="disabled" min="1" max="5" oninput="validity.valid||(value='');"/>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="skor_probabilitas_tw3" class="col-sm-6 control-label">Probabilitas</label>
                                <div class="col-sm-6">
                                    <input type="number" id="skor_probabilitas_tw3" name="skor_probabilitas_tw3" class="form-control class-disabled" disabled="disabled" min="1" max="5" oninput="validity.valid||(value='');"/>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-2 text-center">
                            <h4>Inputan Skor</h4> <span class="label label-info">TW 4</span>
                            <hr />
                            <div class="form-group form-group-sm">
                                <label for="skor_dampak_tw4" class="col-sm-6 control-label">Dampak</label>
                                <div class="col-sm-6">
                                    <input type="number" id="skor_dampak_tw4" name="skor_dampak_tw4" class="form-control class-disabled" disabled="disabled" min="1" max="5" oninput="validity.valid||(value='');"/>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="skor_probabilitas_tw4" class="col-sm-6 control-label">Probabilitas</label>
                                <div class="col-sm-6">
                                    <input type="number" id="skor_probabilitas_tw4" name="skor_probabilitas_tw4" class="form-control class-disabled" disabled="disabled" min="1" max="5" oninput="validity.valid||(value='');"/>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-1"></div>
                    </div>
                    <div class="row">
                        <div class="col-sm-1"></div>
                        <div class="col-sm-11"><p class="text-danger">(* Skor antara 1-5</p></div>
                    </div>
                    <div class="row">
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
                <h3 class="panel-title">DATA MANAJEMEN RISIKO</h3>
            </div>
            <div class="panel-body">
                <div class="col-sm-12 text-center">
                <form class="form-inline">
                    <div class="form-group">
                        <label class="sr-only" for="tahun_resiko_search">Tahun</label>
                        <div class="input-group">
                        <div class="input-group-addon">Tahun</div>
                            <select id="tahun_resiko_search" name="tahun_resiko_search" class="form-control">
                                <option value="">...</option>
                                <?php
                                    $tahun = date("Y");
                                    $tahun_awal = (int)$tahun - 3;
                                    $tahun_akhir = (int)$tahun + 3;
                                    for ($i=$tahun_awal; $i <= $tahun_akhir; $i++) { 
                                        echo '<option value="'.$i.'">'.$i.'</option>';
                                    }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="sr-only" for="satker_search">Satker</label>
                        <div class="input-group">
                        <div class="input-group-addon">Satker</div>
                        <div style="width:317px;">
                        <select name="satker_search" id="satker_search" class="form-control">
                        </select>
                        </div>
                        </div>
                    </div>
                    <div class="btn-group">
                        <button type="button" class="btn btn-info btn-sm" id="btn_search"><i class="fa fa-search"></i> SEARCH</button>
                        <button type="button" class="btn btn-success btn-sm" id="btn_search_reset"><i class="fa fa-refresh"></i> RESET</button>
                        <!-- <button type="button" class="btn btn-default btn-sm" id="btn_cetak_excel"><i class="fa fa-file-excel-o"></i> DOWNLOAD EXCEL</button> -->
                    </div>
                </form>
                </div>
            
                <div class="col-sm-12 text-center" style="margin-top: 10px;">
                    
                </div>

                <div id="toolbarAction" style="margin-bottom: 10px;">
                    <!-- <button id="buttonInputGroupLinen" class="btn btn-info btn-sm"><i class="fa fa-plus"></i> Tambah Data</button> -->&nbsp;
                </div>
                <table id="table_data"
                    data-url="<?php echo site_url('main/input_dashboard/load_data?segment='.$segment); ?>"
                    data-search="true"
                    data-toolbar="#toolbarAction"
                    data-pagination="true"
                    data-toggle="table"
                >
                    <thead>
                        <tr>
                            <th data-field="PERNYATAAN_RESIKO" rowspan="2" data-valign="middle">PERNYATAAN RISIKO</th>
                            <th data-field="SATKER_TEXT" rowspan="2" data-valign="middle">UNIT</th>
                            <th data-field="TAHUN_RESIKO" rowspan="2" data-valign="middle">TAHUN RISIKO </th>
                            <th colspan="3" data-align="center" data-valign="middle">RISIKO AWAL</th>
                            <th colspan="3" data-align="center" data-valign="middle">TW 1</th>
                            <th colspan="3" data-align="center" data-valign="middle">TW 2</th>
                            <th colspan="3" data-align="center" data-valign="middle">TW 3</th>
                            <th colspan="3" data-align="center" data-valign="middle">TW 4</th>
                            <th data-field="ID" data-formatter="formatter_act" data-events="event_act" data-align="center" data-valign="middle" rowspan="2">MANAGE</th>
                        </tr>
                        <tr>
                            <th data-field="SKOR_DAMPAK_AWAL">DAMPAK </th>
                            <th data-field="SKOR_PROBABILITAS_AWAL">PROBABILITAS </th>
                            <th data-field="SKORING_AWAL">SKORING </th>
                            <th data-field="SKOR_DAMPAK_TW1">DAMPAK </th>
                            <th data-field="SKOR_PROBABILITAS_TW1">PROBABILITAS </th>
                            <th data-field="SKORING_TW1">SKORING </th>
                            <th data-field="SKOR_DAMPAK_TW2">DAMPAK </th>
                            <th data-field="SKOR_PROBABILITAS_TW2">PROBABILITAS </th>
                            <th data-field="SKORING_TW2">SKORING </th>
                            <th data-field="SKOR_DAMPAK_TW3">DAMPAK </th>
                            <th data-field="SKOR_PROBABILITAS_TW3">PROBABILITAS </th>
                            <th data-field="SKORING_TW3">SKORING </th>
                            <th data-field="SKOR_DAMPAK_TW4">DAMPAK </th>
                            <th data-field="SKOR_PROBABILITAS_TW4">PROBABILITAS </th>
                            <th data-field="SKORING_TW4">SKORING </th>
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

        $('#unit_instalasi').select2({
			ajax: {
				url: '<?php echo site_url("sdm/trans_pengajuan_lembur_pegawai/s2_unit") ?>',
				data: function (params) {
					var query = {
						search: params.term,
					}
					return query;
				},
				dataType: 'json',
			},
			theme: "bootstrap",
			width: '100%'
		});

        $('#satker_search').select2({
			ajax: {
				url: '<?php echo site_url("sdm/trans_pengajuan_lembur_pegawai/s2_unit") ?>',
				data: function (params) {
					var query = {
						search: params.term,
					}
					return query;
				},
				dataType: 'json',
			},
			theme: "bootstrap",
			width: '100%',
            placeholder: "Pilih Unit Instalasi",
            allowClear: true
		});
});

$('#btn_cetak_excel').on('click', function(e) {
    e.preventDefault();
        var msg = '';
        var tgl_search_awal = $('#tgl_search_awal').val();
        var tgl_search_akhir = $('#tgl_search_akhir').val();
        
        if(tgl_search_awal == '' || tgl_search_akhir == ''){
            msg = 'tgl awal dan akhir pencarian harus diisi.';
        }
        else{
            var dmy_awal = tgl_search_awal.split('-');
            var obj_dmy_awal = new Date(dmy_awal[2], dmy_awal[1] - 1, dmy_awal[0]);
            var dmy_akhir = tgl_search_akhir.split('-');
            var obj_dmy_akhir = new Date(dmy_akhir[2], dmy_akhir[1] - 1, dmy_akhir[0]);
            var date_diff = Math.round((obj_dmy_akhir - obj_dmy_awal) / (1000 * 60 * 60 * 24));
            if(date_diff >= 94){
                msg = 'maksimal range pencarian adalah 3x31 hari';
            }
        }
        if(msg != ''){
            bootbox.alert(msg);
        }
        else{
            var urldownload = "<?php echo site_url('main/input_dashboard/exportExcel') ?>";
            // $.ajax({
            //     type: "post",
            //     url: urldownload,
            //     data: {
            //         tgl_search_awal : $('#tgl_search_awal').val(),
            //         tgl_search_akhir : $('#tgl_search_akhir').val(),
            //         media_pengaduan_search : $('#media_pengaduan_search').val(),
            //         jenis_pengaduan_search : $('#jenis_pengaduan_search').val(),
            //         grading_pengaduan_search : $('#grading_pengaduan_search').val(),
            //         status_selesai_pengaduan_search : $('#status_selesai_pengaduan_search').val(),
            //         satker_search : $('#satker_search').val()	
            //     },
            //     // dataType: 'json',
            //     beforeSend: function() {

            //     },
            //     success: function(str) {
            //         // $('#input_id').val(str['newCode']);
            //     },
            //     error: function (jqXHR, textStatus, errorThrown)
            //     {
            //         toastr.error("Error get data from ajax");
            //     }
            // });
            $.fileDownload(urldownload, {
                preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
                failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
                httpMethod: "post",
                data: {
                    tgl_search_awal : $('#tgl_search_awal').val(),
                    tgl_search_akhir : $('#tgl_search_akhir').val(),
                    media_pengaduan_search : $('#media_pengaduan_search').val(),
                    jenis_pengaduan_search : $('#jenis_pengaduan_search').val(),
                    grading_pengaduan_search : $('#grading_pengaduan_search').val(),
                    status_selesai_pengaduan_search : $('#status_selesai_pengaduan_search').val(),
                    satker_search : $('#satker_search').val()	
                },
            });
        }
    return false;
});

$("#btn_search").on("click", function(e){
    segment = $('#segment').val();
    tahun_resiko_search = $('#tahun_resiko_search').val();
    satker_search = $('#satker_search').val();
    if(satker_search == null){
        satker_search ='';
    }

    param = '?segment='+segment+'&tahun_resiko_search='+tahun_resiko_search+'&satker_search='+satker_search;
    $table_data.bootstrapTable("refresh", { url: "<?php echo site_url('main/input_dashboard/search_data'); ?>"+param});
});

$("#btn_search_reset").on("click", function(e){
    $('#tahun_resiko_search').val('');
    $('#masa_resiko_search').val('');
    $('#satker_search').val('').trigger('change');

    segment = $('#segment').val();
    param = '?segment='+segment;
    $table_data.bootstrapTable("refresh", { url: "<?php echo site_url('main/input_dashboard/load_data'); ?>"+param});
});

$("#btn_add_data").on("click", function(e){
    $('.class-disabled').prop('disabled', false);
    clearForm('form');
    $('#segment').val('<?php echo $segment; ?>');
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
});

var formatter_act = function(value,row,index){
    var btn_act = '';
    <?php if($detail_akses[0]['AKSES_INPUT'] == '1'){ ?>
        btn_act += '<button type="button" class="btn btn-primary btn-xs btn_edit"><i class="fa fa-pencil"></i> EDIT</button> ';
    <?php } ?>
    return btn_act;
}


var reset_form = function()
{
    $('#pernyataan_resiko').val('').prop('disabled',true);
    $('#tahun_resiko').val('').prop('disabled',true);
    $('#unit_instalasi').val('').trigger('change');
    $('#unit_instalasi').prop('disabled',true);
    $('#skor_dampak_awal').val('').prop('disabled',true);
    $('#skor_probabilitas_awal').val('').prop('disabled',true);
    $('#skor_dampak_tw1').val('').prop('disabled',true);
    $('#skor_probabilitas_tw1').val('').prop('disabled',true);
    $('#skor_dampak_tw2').val('').prop('disabled',true);
    $('#skor_probabilitas_tw2').val('').prop('disabled',true);
    $('#skor_dampak_tw3').val('').prop('disabled',true);
    $('#skor_probabilitas_tw3').val('').prop('disabled',true);
    $('#skor_dampak_tw4').val('').prop('disabled',true);
    $('#skor_probabilitas_tw4').val('').prop('disabled',true);
    $('#btn_save_data').prop('disabled',true);
}

window.event_act = {
    'click .btn_edit':function(e, value, row, index){
        $('#input_act').val('UPDATE');
        $('#input_id').val(row.ID);
        $('#pernyataan_resiko').val(row.PERNYATAAN_RESIKO);
        $('#tahun_resiko').val(row.TAHUN_RESIKO);
        if ($('#unit_instalasi').find("option[value='" + row.SATKER + "']").length) {
            $('#unit_instalasi').val(row.SATKER).trigger('change');
        } else {
            if(row.SATKER == null){
                $('#unit_instalasi').val('').trigger('change');
            }
            else{
                // Create a DOM Option and pre-select by default
                var newOption = new Option(row.SATKER_TEXT, row.SATKER, true, true);
                // Append it to the select
                $('#unit_instalasi').append(newOption).trigger('change');
            }
        } 
        $('#skor_dampak_awal').val(row.SKOR_DAMPAK_AWAL);
        $('#skor_probabilitas_awal').val(row.SKOR_PROBABILITAS_AWAL);
        $('#skor_dampak_tw1').val(row.SKOR_DAMPAK_TW1);
        $('#skor_probabilitas_tw1').val(row.SKOR_PROBABILITAS_TW1);
        $('#skor_dampak_tw2').val(row.SKOR_DAMPAK_TW2);
        $('#skor_probabilitas_tw2').val(row.SKOR_PROBABILITAS_TW2);
        $('#skor_dampak_tw3').val(row.SKOR_DAMPAK_TW3);
        $('#skor_probabilitas_tw3').val(row.SKOR_PROBABILITAS_TW3);
        $('#skor_dampak_tw4').val(row.SKOR_DAMPAK_TW4);
        $('#skor_probabilitas_tw4').val(row.SKOR_PROBABILITAS_TW4);
        


        $('.class-disabled').prop("disabled", false);
        $('html, body').animate({
            scrollTop: $("#panel_title_input").offset().top
        }, 900);
    }
}


</script>