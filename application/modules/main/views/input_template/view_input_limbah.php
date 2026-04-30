<?php echo init_bootstrap_table();
/**
 * Created 06/04/2021
 * taufik ardiansyah
 */
?>

<style>
    .date.lining {
        display: inline-block;
        height: 30px;
    }

    .tanggal_cari {
        width: 100px;
    }
</style>



<!-- <div class="panel-heading">
    <h3 class="panel-title"><span class="blinker"><?php echo strtoupper($title); ?></span></h3>
</div>
<div class="panel-body"> -->
<div class="row full-width outspace">
    <div class="panel panel-info">
        <div class="panel-heading">
            <h3 class="panel-title">INPUT DATA DASHBOARD PENGOLAHAN LIMBAH</h3>
        </div>
        <div class="panel-body">
            <form method="post" action="" id="form" class="form-horizontal"><br>
                <div class="row justify-content-md-center">
                    <div class="col-sm-6 text-center">
                        <input type="hidden" name="segment" id="segment" value="limbah">
                        <input type="hidden" name="input_id" id="input_id" value="">
                        <input type="hidden" name="input_act" id="input_act" value="">
                        <div class="form-group form-group-sm">
                            <label for="input_tgl" class="col-sm-5 control-label">Tanggal</label>
                            <div class="col-sm-6">
                                <div class="date date-container" style="width:100%">
                                    <input type='text' id="input_tgl" name="input_tgl" class="form-control input-date class-disabled" data-date-format="DD-MM-YYYY" placeholder="(dd-mm-YYYY)" />
                                    <!-- <span class="input-group-addon"><span class="fa fa-calendar"></span></span> -->
                                </div>
                            </div>
                        </div>
                        <div class="form-group form-group-sm">
                            <label for="input_jml_limbah_cair" class="col-sm-5 control-label">Jumlah Limbah Cair (m3<sup>3</sup>)</label>
                            <div class="input-group col-sm-6">
                                <input type="number" name="input_jml_limbah_cair" min="0" id="input_jml_limbah_cair" class="form-control class-disabled" disabled="disabled">
                                <span class="input-group-addon">m3<sup>3</sup></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 text-center">
                        <div class="form-group form-group-sm">
                            <label for="input_jml_limbah_padat_domestik" class="col-sm-5 control-label">Jumlah Limbah Padat Domestik (m3<sup>3</sup>)</label>
                            <div class="input-group col-sm-6">
                                <input type="number" name="input_jml_limbah_padat_domestik" min="0" id="input_jml_limbah_padat_domestik" class="form-control class-disabled" disabled="disabled">
                                <span class="input-group-addon">m3<sup>3</sup></span>
                            </div>
                        </div>
                        <div class="form-group form-group-sm">
                            <label for="input_jml_limbah_padat_infeksius" class="col-sm-5 control-label">Jumlah Limbah Padat Infeksius (kg)</label>
                            <div class="input-group col-sm-6">
                                <input type="number" name="input_jml_limbah_padat_infeksius" min="0" id="input_jml_limbah_padat_infeksius" class="form-control class-disabled" disabled="disabled">
                                <span class="input-group-addon">kg</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 text-center">
                        <br>
                        <?php if ($detail_akses[0]['AKSES_INPUT'] == '1') { ?>
                            <div class="btn-group">
                                <button type="button" class="btn btn-info btn-sm" id="btn_add_data"><i class="fa fa-plus"></i> TAMBAH</button>
                                <button type="button" class="btn btn-success btn-sm class-disabled" id="btn_save_data" disabled="disabled"><i class="fa fa-save"></i> SIMPAN</button>
                                <button type="button" class="btn btn-danger btn-sm" id="btn_reset_data" onclick="reset_form()"><i class="fa fa-refresh"></i> BATAL</button>
                                <button type="button" class="btn btn-default btn-sm" id="btn_api_limbah" onclick="api_limbah()"><i class="fa fa-cloud"></i> API</button>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 text-center" id="wResponseApiLimbah">

                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="row full-width outspace">
    <div class="panel panel-info">
        <div class="panel-heading">
            <h3 class="panel-title">DATA PENGOLAHAN LIMBAH</h3>
        </div>
        <div class="panel-body">
            <div class="col-sm-6 text-center">
                <div class="input-group">
                    <span class="input-group-addon">Tanggal</span>
                    <form autocomplete="off">
                        <div class="date date-container" style="width:100%">
                            <input type='text' id="tgl_search" name="tgl_search" class="form-control input-date" data-date-format="DD-MM-YYYY" placeholder="(dd-mm-YYYY)" />
                            <!-- <span class="input-group-addon"><span class="fa fa-calendar"></span></span> -->
                        </div>
                    </form>
                    <span class="input-group-addon">Status Verif</span>
                    <select name="verif_search" id="verif_search" class="form-control">
                        <option value="999">Semua</option>
                        <option value="1">Sudah Verif</option>
                        <option value="0">Belum Verif</option>
                    </select>
                </div>
            </div>
            <div class="col-sm-6 text-left">
                <div class="btn-group">
                    <button type="button" class="btn btn-info btn-sm" id="btn_search"><i class="fa fa-search"></i> SEARCH</button>
                    <button type="button" class="btn btn-success btn-sm" id="btn_search_reset"><i class="fa fa-refresh"></i> RESET</button>
                </div>
            </div>

            <div id="toolbarAction" style="margin-bottom: 10px;">
                <!-- <button id="buttonInputGroupLinen" class="btn btn-info btn-sm"><i class="fa fa-plus"></i> Tambah Data</button> -->&nbsp;
            </div>
            <table id="table_data" data-url="<?php echo site_url('main/input_dashboard/load_data?segment=limbah'); ?>" data-search="true" data-toolbar="#toolbarAction" data-pagination="true" data-toggle="table">
                <thead>
                    <tr>
                        <th data-field="LJPL_ID">ID</th>
                        <th data-field="TGL" data-sortable="true">TANGGAL</th>
                        <th data-field="LJPL_JML_LIMBAH_CAIR" data-sortable="true">CAIR (m3<sup>3</sup>)</th>
                        <th data-field="LJPL_JML_LIMBAH_PADAT_DOMESTIK" data-sortable="true">PADAT DOMESTIK (m3<sup>3</sup>)</th>
                        <th data-field="LJPL_JML_LIMBAH_PADAT_INFEKSIU" data-sortable="true">PADAT INFEKSIUS (kg)</th>
                        <th data-field="LJPL_IS_VERIF" data-sortable="true" data-formatter="formatter_verif" data-align="center">VERIF</th>
                        <th data-field="TGL_VERIF" data-sortable="true">TANGGAL VERIF</th>
                        <th data-field="LJPL_ID" data-formatter="formatter_act" data-events="event_act" data-align="center">MANAGE</th>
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

    $(document).ready(function() {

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

        $(document).on('focus', '.date-container', function() {
            $(this).mask("99-99-9999");
        });

        $('#input_tgl').val(getServerDate()).prop('disabled', true);
        $('#tgl_search').val(getServerDate());
    });

    $("#btn_search").on("click", function(e) {
        segment = $('#segment').val();
        tgl = $('#tgl_search').val();
        verif = $('#verif_search').val();
        param = '?segment=' + segment + '&tgl=' + tgl + '&verif=' + verif;
        $table_data.bootstrapTable("refresh", {
            url: "<?php echo site_url('main/input_dashboard/search_data'); ?>" + param
        });
    });

    $("#btn_search_reset").on("click", function(e) {
        $('#tgl_search').val(getServerDate());
        $('#verif_search').val('999').trigger('change');
        segment = $('#segment').val();
        param = '?segment=' + segment;
        $table_data.bootstrapTable("refresh", {
            url: "<?php echo site_url('main/input_dashboard/load_data'); ?>" + param
        });
    });

    $("#btn_add_data").on("click", function(e) {
        $('.class-disabled').prop('disabled', false);
        $('#input_act').val('CREATE');
        segment = $('#segment').val();

        xhr_get_new_id && xhr_get_new_id.abort();
        xhr_get_new_id = $.ajax({
                type: "post",
                url: "<?php echo site_url('main/input_dashboard/get_new_id'); ?>",
                data: {
                    segment: segment
                },
                dataType: 'json',
                beforeSend: function() {

                }
            })
            .done(function(data) {
                $('#input_id').val(data['newCode']);
            })
            .fail(function(jqXHR) {
                console.log('Error:', jqXHR);
            })
            .always(function() {

            });

    });

    $("#btn_save_data").on("click", function(e) {
        xhr_save_data && xhr_save_data.abort();
        xhr_save_data = $.ajax({
                url: "<?php echo site_url('main/input_dashboard/save'); ?>",
                type: "post",
                dataType: "json",
                data: $('#form').serialize(),
                beforeSend: function() {
                    $('#loadingbar').modal('show');
                }
            })
            .done(function(response) {
                if (response.status == 1) {
                    $table_data.bootstrapTable('refresh');
                    reset_form();
                }
                $('#loadingbar').modal('hide');
                bootbox.alert(response.msg);
            })
            .fail(function(jqXHR) {
                console.log('Error:', jqXHR);
                $('#loadingbar').modal('hide');
            })
            .always(function() {

            });
    });

    var formatter_act = function(value, row, index) {
        var btn_act = '';
        var allow_deleted = '';
        if (row.LJPL_IS_VERIF == 0) {
            <?php if ($detail_akses[0]['AKSES_VERIF'] == '1') { ?>
                btn_act += '<button type="button" class="btn btn-success btn-xs btn_verif"><i class="fa fa-check-circle"></i> VERIF</button> ';
            <?php } ?>
            <?php if ($detail_akses[0]['AKSES_INPUT'] == '1') { ?>
                btn_act += '<button type="button" class="btn btn-primary btn-xs btn_edit"><i class="fa fa-pencil"></i> EDIT</button> ';
                btn_act += '<button type="button" class="btn btn-danger btn-xs btn_delete"' + allow_deleted + '><i class="fa fa-times"></i> HAPUS</button>';
            <?php } ?>
        }
        return btn_act;
    }


    var formatter_verif = function(value, row, index) {
        if (row.LJPL_IS_VERIF == 1) {
            return '<span class="label label-success">Sudah Verif</span>';
        } else {
            return '<span class="label label-warning">Belum Verif</span>';
        }
    }


    var reset_form = function() {
        $('#input_tgl').val(getServerDate()).prop('disabled', true);
        $('#input_jml_limbah_cair').val('').prop('disabled', true);
        $('#input_jml_limbah_padat_domestik').val('').prop('disabled', true);
        $('#input_jml_limbah_padat_infeksius').val('').prop('disabled', true);
        $('#btn_save_data').prop('disabled', true);
    }

    var api_limbah = function() {
        let tgl_awal = $('#input_tgl').val();
        let tgl_akhir = $('#input_tgl').val();

        $.ajax({
            url: '<?php echo site_url('main/input_dashboard/getDataLimbah'); ?>',
            type: 'post',
            dataType: 'json',
            data: {
                tgl_awal : tgl_awal,
                tgl_akhir : tgl_akhir,
            },
            //processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
            //contentType: false,
            cache: false,
            beforeSend: function (jqXHR) {
                $('#loadingbar').modal('show');
            },
            success: function(response) {
                if(response.status){
                    let data_limbah = '';
                    
                    $.each(response.data, function( index, value ) {
                        alert( index + ": " + value );
                    });
                    // $.isEmptyObject
                    $('#wResponseApiLimbah').html(response.data);
                }
                else{
                    bootbox.alert(response.msg);
                }
                $('#loadingbar').modal('hide');
                
            },
            error: function (jqXHR) {
                bootbox.alert('Terjadi Kesalahan Saat Menghubungkan Dengan Server API Limbah.');
            },
            complete: function (jqXHR) {
                $('#loadingbar').modal('hide');
            }
        });
    }

    window.event_act = {
        'click .btn_verif': function(e, value, row, index) {
            bootbox.confirm("Apakah yakin akan memverifikasi data ini?", function(result) {
                if (result) {
                    segment = $('#segment').val();
                    $.post("<?php echo site_url('main/input_dashboard/verif'); ?>", {
                        id: row.LJPL_ID,
                        segment: segment
                    }, function(status) {
                        if (status == 1) {
                            bootbox.alert('<div class="alert alert-success">Data Dashboard Berhasil Diverifikasi</div>');
                            $table_data.bootstrapTable("refresh");
                        } else {
                            bootbox.alert('<div class="alert alert-danger">Data Dashboard Gagal Diverifikasi</div>');
                        }
                    });
                }
            });
        },
        'click .btn_edit': function(e, value, row, index) {
            $('#input_act').val('UPDATE');
            $('#input_id').val(row.LJPL_ID);
            $('#input_tgl').val(row.TGL);
            $('#input_jml_limbah_cair').val(row.LJPL_JML_LIMBAH_CAIR);
            $('#input_jml_limbah_padat_domestik').val(row.LJPL_JML_LIMBAH_PADAT_DOMESTIK);
            $('#input_jml_limbah_padat_infeksius').val(row.LJPL_JML_LIMBAH_PADAT_INFEKSIU);

            $('.class-disabled').prop("disabled", false);
            //$('#btn_reset_data').prop("disabled", false);
        },
        'click .btn_delete': function(e, value, row, index) {
            bootbox.confirm("Apakah yakin akan menghapus data ini?", function(result) {
                if (result) {
                    segment = $('#segment').val();
                    $.post("<?php echo site_url('main/input_dashboard/delete'); ?>", {
                        id: row.LJPL_ID,
                        segment: segment
                    }, function(status) {
                        if (status == 1) {
                            bootbox.alert('<div class="alert alert-success">Data Dashboard Berhasil Dihapus</div>');
                            $table_data.bootstrapTable("refresh");
                        } else {
                            bootbox.alert('<div class="alert alert-danger">Data Dashboard Gagal Dihapus</div>');
                        }
                    });
                }
            });
        }
    }
</script>