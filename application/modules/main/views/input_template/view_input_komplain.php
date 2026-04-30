<?php echo init_bootstrap_table(); ?>

<style>
    .date.lining {
        display: inline-block;
        height: 30px;
    }

    .tanggal_cari {
        width: 100px;
    }
</style>


<div id="mdlAlasanHapusKomplain" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #7CB342; color: #FFFFFF;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title text-center"><strong>Alasan Hapus</strong></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <form id="frm_alasan_hapus">
                            <div class="form-group">
                                <label for="alasan_hapus">Alasan Hapus</label>
                                <textarea class="form-control" name="alasan_hapus" id="alasan_hapus"></textarea>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" id="btn_eksekusi_hapus">LANJUT HAPUS</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">BATAL</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<!-- <div class="panel-heading">
    <h3 class="panel-title"><span class="blinker"><?php echo strtoupper($title); ?></span></h3>
</div>
<div class="panel-body"> -->
<div class="row full-width outspace">
    <div class="panel panel-info">
        <div class="panel-heading">
            <h3 id="panel_title_input_komplain" class="panel-title">INPUT KOMPLAIN</h3>
        </div>
        <div class="panel-body">
            <form method="post" action="" id="form" class="form-horizontal"><br>
                <div class="row justify-content-md-center">
                    <div class="col-sm-6 text-center">
                        <input type="hidden" name="segment" id="segment" value="komplain">
                        <input type="hidden" name="input_id" id="input_id" value="">
                        <input type="hidden" name="input_act" id="input_act" value="">
                        <div class="form-group form-group-sm">
                            <label for="input_tgl" class="col-sm-3 control-label">Tanggal Komplain</label>
                            <div class="col-sm-6">
                                <div class="date date-container" style="width:100%">
                                    <input type='text' id="input_tgl" name="input_tgl" class="form-control input-date class-disabled" data-date-format="DD-MM-YYYY" placeholder="(dd-mm-YYYY)" />
                                    <!-- <span class="input-group-addon"><span class="fa fa-calendar"></span></span> -->
                                </div>
                            </div>
                        </div>
                        <div class="form-group form-group-sm">
                            <label for="media_pengaduan" class="col-sm-3 control-label">Media</label>
                            <div class="col-sm-6">
                                <?php dropdownMediaPengaduan('id="media_pengaduan" name="media_pengaduan" class="form-control class-disabled" disabled="disabled"'); ?>
                            </div>
                        </div>
                        <div class="form-group form-group-sm">
                            <label for="jenis_pengaduan" class="col-sm-3 control-label">Jenis Pengaduan</label>
                            <div class="col-sm-6">
                                <?php dropdownJenisPengaduan('id="jenis_pengaduan" name="jenis_pengaduan" class="form-control class-disabled" disabled="disabled"'); ?>
                            </div>
                        </div>
                        <div class="form-group form-group-sm">
                            <label for="unit_instalasi" class="col-sm-3 control-label">Satker Terkait</label>
                            <div class="col-sm-6">
                                <select id="unit_instalasi" name="unit_instalasi" class="form-control class-disabled" disabled="disabled">

                                </select>
                            </div>
                        </div>
                        <div class="form-group form-group-sm">
                            <label for="nama_pic" class="col-sm-3 control-label">Nama PIC</label>
                            <div class="col-sm-6">
                                <select id="nama_pic" name="nama_pic" class="form-control class-disabled" disabled="disabled">

                                </select>
                            </div>
                        </div>
                        <div class="form-group form-group-sm">
                            <label for="status_pengadu" class="col-sm-3 control-label">Status Pengadu</label>
                            <div class="col-sm-6">
                                <select id="status_pengadu" name="status_pengadu" class="form-control class-disabled" disabled="disabled">
                                    <option value="">...</option>
                                    <option value="1">Pasien</option>
                                    <option value="2">Pengunjung</option>
                                    <option value="3">Lainnya</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group form-group-sm" id="fgCaraBayar" style="display:none;">
                            <label for="cara_bayar" class="col-sm-3 control-label">Cara Bayar</label>
                            <div class="col-sm-6">
                                <select id="cara_bayar" name="cara_bayar" class="form-control class-disabled" disabled="disabled">
                                    <option value="">...</option>
                                    <option value="1">BPJS</option>
                                    <option value="2">Asuransi Non BPJS</option>
                                    <option value="3">Umum</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group form-group-sm">
                            <label for="nama_pengadu" class="col-sm-3 control-label">Nama Pengadu</label>
                            <div class="col-sm-6">
                                <input type="text" name="nama_pengadu" id="nama_pengadu" class="form-control class-disabled" disabled="disabled" />
                            </div>
                        </div>
                        <div class="form-group form-group-sm">
                            <label for="no_hp_pengadu" class="col-sm-3 control-label">No Hp</label>
                            <div class="col-sm-6">
                                <input type="text" name="no_hp_pengadu" id="no_hp_pengadu" class="form-control class-disabled" disabled="disabled" />
                            </div>
                        </div>
                        <div class="form-group form-group-sm">
                            <label for="grading_pengaduan" class="col-sm-3 control-label">Input Grading</label>
                            <div class="col-sm-6">
                                <select name="grading_pengaduan" id="grading_pengaduan" class="form-control class-disabled" disabled="disabled">
                                    <option value="">...</option>
                                    <option value="1">Merah</option>
                                    <option value="2">Kuning</option>
                                    <option value="3">Hijau</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 text-center">
                        <div class="form-group form-group-sm">
                            <label for="uraian_pengaduan" class="col-sm-3 control-label">Uraian</label>
                            <div class="col-sm-6">
                                <textarea rows="6" style="height:100%;" name="uraian_pengaduan" id="uraian_pengaduan" class="form-control class-disabled" disabled="disabled"></textarea>
                            </div>
                        </div>
                        <div class="form-group form-group-sm">
                            <label for="status_selesai_pengaduan" class="col-sm-3 control-label">Status</label>
                            <div class="col-sm-6">
                                <select name="status_selesai_pengaduan" id="status_selesai_pengaduan" class="form-control class-disabled" disabled="disabled">
                                    <option value="">...</option>
                                    <option value="1">Selesai</option>
                                    <option value="2">Belum Selesai</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group form-group-sm divPelengkapStatusSelesai" style="display: none;">
                            <label for="tgl_selesai_pengaduan" class="col-sm-3 control-label">Tgl Selesai</label>
                            <div class="col-sm-6">
                                <div class="date date-container" style="width:100%">
                                    <input type='text' id="tgl_selesai_pengaduan" name="tgl_selesai_pengaduan" class="form-control input-date class-disabled" data-date-format="DD-MM-YYYY" placeholder="(dd-mm-YYYY)" />
                                    <!-- <span class="input-group-addon"><span class="fa fa-calendar"></span></span> -->
                                </div>
                            </div>
                        </div>
                        <div class="form-group form-group-sm divPelengkapStatusSelesai" style="display: none;">
                            <label for="keterangan_selesai_pengaduan" class="col-sm-3 control-label">Keterangan Tindak Lanjut</label>
                            <div class="col-sm-6">
                                <textarea rows="6" style="height:100%;" name="keterangan_selesai_pengaduan" id="keterangan_selesai_pengaduan" class="form-control class-disabled" disabled="disabled"></textarea>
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
                                <button type="button" class="btn btn-warning btn-sm class-disabled" id="btn_hapus_data" onclick="hapus_data()" disabled="disabled"><i class="fa fa-trash"></i> HAPUS</button>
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
            <h3 class="panel-title">DATA LIST KOMPLAIN</h3>
        </div>
        <div class="panel-body">
            <div class="col-sm-12 text-center">
                <form class="form-inline">
                    <div class="form-group">
                        <label class="sr-only" for="tgl_mulai">Tanggal</label>
                        <div class="input-group">
                            <div class="input-group-addon">Tanggal</div>
                            <div class="date date-container" style="width:100%">
                                <input type='text' id="tgl_search_awal" name="tgl_search_awal" class="form-control input-date" data-date-format="DD-MM-YYYY" placeholder="(dd-mm-YYYY)" />
                                <!-- <span class="input-group-addon"><span class="fa fa-calendar"></span></span> -->
                            </div>
                            <div class="input-group-addon">s/d</div>
                            <div class="date date-container" style="width:100%">
                                <input type='text' id="tgl_search_akhir" name="tgl_search_akhir" class="form-control input-date" data-date-format="DD-MM-YYYY" placeholder="(dd-mm-YYYY)" />
                                <!-- <span class="input-group-addon"><span class="fa fa-calendar"></span></span> -->
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="sr-only" for="media_pengaduan_search">Media</label>
                        <div class="input-group">
                            <div class="input-group-addon">Media</div>
                            <?php dropdownMediaPengaduan('id="media_pengaduan_search" name="media_pengaduan_search" class="form-control"'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="sr-only" for="jenis_pengaduan_search">Jenis</label>
                        <div class="input-group">
                            <div class="input-group-addon">Jenis</div>
                            <?php dropdownJenisPengaduan('id="jenis_pengaduan_search" name="jenis_pengaduan_search" class="form-control"'); ?>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-sm-12 text-center" style="margin-top: 10px;">
                <form class="form-inline">
                    <div class="form-group">
                        <label class="sr-only" for="grading_pengaduan_search">Grading</label>
                        <div class="input-group">
                            <div class="input-group-addon">Grading</div>
                            <select name="grading_pengaduan_search" id="grading_pengaduan_search" class="form-control">
                                <option value="">...</option>
                                <option value="1">Merah</option>
                                <option value="2">Kuning</option>
                                <option value="3">Hijau</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="sr-only" for="status_selesai_pengaduan_search">Status</label>
                        <div class="input-group">
                            <div class="input-group-addon">Status</div>
                            <select name="status_selesai_pengaduan_search" id="status_selesai_pengaduan_search" class="form-control">
                                <option value="">...</option>
                                <option value="1">Selesai</option>
                                <option value="2">Belum Selesai</option>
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
                        <button type="button" class="btn btn-default btn-sm" id="btn_cetak_excel"><i class="fa fa-file-excel-o"></i> DOWNLOAD EXCEL</button>
                    </div>
                </form>
            </div>

            <div class="col-sm-12 text-center" style="margin-top: 10px;">

            </div>

            <div id="toolbarAction" style="margin-bottom: 10px;">
                <!-- <button id="buttonInputGroupLinen" class="btn btn-info btn-sm"><i class="fa fa-plus"></i> Tambah Data</button> -->&nbsp;
            </div>
            <table id="table_data" data-url="<?php echo site_url('main/input_dashboard/load_data?segment=komplain'); ?>" data-search="true" data-toolbar="#toolbarAction" data-pagination="true" data-toggle="table" data-height="700">
                <thead>
                    <tr>
                        <!-- <th data-field="TGL" data-sortable="true">TGL KOMPLAIN</th> -->
                        <th data-field="TGL">TGL KOMPLAIN</th>
                        <th data-field="MEDIA_PENGADUAN_TEXT">MEDIA</th>
                        <th data-field="JENIS_PENGADUAN_TEXT">JENIS</th>
                        <th data-field="UNIT_TEXT">SATKER TERKAIT</th>
                        <th data-field="NAMA_PIC_TEXT">PIC</th>
                        <th data-field="STATUS_PENGADU_TEXT">STATUS PENGADU</th>
                        <th data-field="CARA_BAYAR_TEXT">CARA BAYAR</th>
                        <th data-field="NAMA_PENGADU">NAMA PENGADU</th>
                        <th data-field="NO_HP_PENGADU">NO HP PENGADU</th>
                        <th data-field="URAIAN_PENGADUAN" data-align="center">URAIAN</th>
                        <th data-field="GRADING_PENGADUAN_TEXT" data-align="center">GRADING</th>
                        <th data-field="STATUS_SELESAI_PENGADUAN" data-formatter="formatter_status" data-align="center">STATUS</th>
                        <th data-field="TGL_SELESAI_PENGADUAN" data-align="center">TGL SELESAI</th>
                        <th data-field="KETERANGAN_SELESAI_PENGADUAN" data-align="center">KETERANGAN SELESAI</th>
                        <th data-field="ID" data-formatter="formatter_act" data-events="event_act" data-align="center">MANAGE</th>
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
        $('#tgl_search').val('');

        $('#status_selesai_pengaduan').on('change', function(e) {
            var status_selesai = $(this).val();
            if (status_selesai == '1') {
                $('div.divPelengkapStatusSelesai').show();
            } else {
                $('div.divPelengkapStatusSelesai').hide();
                $('#tgl_selesai_pengaduan').val('');
                $('#keterangan_selesai_pengaduan').val('');
            }
        });

        $('#unit_instalasi').select2({
            ajax: {
                url: '<?php echo site_url("sdm/trans_pengajuan_lembur_pegawai/s2_unit") ?>',
                data: function(params) {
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

        $('#nama_pic').select2({
            ajax: {
                url: '<?php echo site_url("main/input_dashboard/s2_pegawai_unit") ?>',
                data: function(params) {
                    var query = {
                        search: params.term,
                        unit: $('#unit_instalasi').val()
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
                data: function(params) {
                    var query = {
                        search: params.term,
                    }
                    return query;
                },
                dataType: 'json',
            },
            theme: "bootstrap",
            width: '100%',
            placeholder: "Pilih satker",
            allowClear: true
        });

        $('#status_pengadu').on('change', function(e) {
            var status_pengadu = $(this).val();
            if (status_pengadu == '1') {
                $('#fgCaraBayar').show();
            } else {
                $('#cara_bayar').val('');
                $('#fgCaraBayar').hide();
            }
        });

        $('#mdlAlasanHapusKomplain').on('shown.bs.modal', function(e) {
            $('#alasan_hapus').focus();
        });
        $('#mdlAlasanHapusKomplain').on('hidden.bs.modal', function(e) {
            $('#alasan_hapus').val('');
        });
    });

    $('#btn_cetak_excel').on('click', function(e) {
        e.preventDefault();
        var msg = '';
        var tgl_search_awal = $('#tgl_search_awal').val();
        var tgl_search_akhir = $('#tgl_search_akhir').val();

        if (tgl_search_awal == '' || tgl_search_akhir == '') {
            msg = 'tgl awal dan akhir pencarian harus diisi.';
        } else {
            var dmy_awal = tgl_search_awal.split('-');
            var obj_dmy_awal = new Date(dmy_awal[2], dmy_awal[1] - 1, dmy_awal[0]);
            var dmy_akhir = tgl_search_akhir.split('-');
            var obj_dmy_akhir = new Date(dmy_akhir[2], dmy_akhir[1] - 1, dmy_akhir[0]);
            var date_diff = Math.round((obj_dmy_akhir - obj_dmy_awal) / (1000 * 60 * 60 * 24));
            if (date_diff >= 94) {
                msg = 'maksimal range pencarian adalah 3x31 hari';
            }
        }
        if (msg != '') {
            bootbox.alert(msg);
        } else {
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
                    tgl_search_awal: $('#tgl_search_awal').val(),
                    tgl_search_akhir: $('#tgl_search_akhir').val(),
                    media_pengaduan_search: $('#media_pengaduan_search').val(),
                    jenis_pengaduan_search: $('#jenis_pengaduan_search').val(),
                    grading_pengaduan_search: $('#grading_pengaduan_search').val(),
                    status_selesai_pengaduan_search: $('#status_selesai_pengaduan_search').val(),
                    satker_search: $('#satker_search').val()
                },
            });
        }
        return false;
    });

    $("#btn_search").on("click", function(e) {
        segment = $('#segment').val();
        tgl_search_awal = $('#tgl_search_awal').val();
        tgl_search_akhir = $('#tgl_search_akhir').val();
        media_pengaduan = $('#media_pengaduan_search').val();
        jenis_pengaduan = $('#jenis_pengaduan_search').val();
        grading_pengaduan = $('#grading_pengaduan_search').val();
        status_selesai_pengaduan = $('#status_selesai_pengaduan_search').val();
        satker_search = $('#satker_search').val();
        param = '?segment=' + segment + '&tgl_search_awal=' + tgl_search_awal + '&tgl_search_akhir=' + tgl_search_akhir + '&media_pengaduan=' + media_pengaduan + '&jenis_pengaduan=' + jenis_pengaduan + '&grading_pengaduan=' + grading_pengaduan + '&status_selesai_pengaduan=' + status_selesai_pengaduan + '&satker_search=' + satker_search;
        $table_data.bootstrapTable("refresh", {
            url: "<?php echo site_url('main/input_dashboard/search_data'); ?>" + param
        });
    });

    $("#btn_search_reset").on("click", function(e) {
        $('#tgl_search_awal').val('');
        $('#tgl_search_akhir').val('');
        $('#media_pengaduan_search').val('');
        $('#jenis_pengaduan_search').val('');
        $('#grading_pengaduan_search').val('');
        $('#status_selesai_pengaduan_search').val('');
        $('#satker_search').val('').trigger('change');

        segment = $('#segment').val();
        param = '?segment=' + segment;
        $table_data.bootstrapTable("refresh", {
            url: "<?php echo site_url('main/input_dashboard/load_data'); ?>" + param
        });
    });

    $("#btn_add_data").on("click", function(e) {
        $('.class-disabled').prop('disabled', false);
        $('#btn_hapus_data').prop('disabled', true);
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

    $('#btn_eksekusi_hapus').on('click', function(e) {
        var frm_alasan_hapus = $('form#frm_alasan_hapus');
        var form = frm_alasan_hapus[0];
        var data = new FormData(form);

        var id = $('#input_id').val();
        data.append('id', id);

        $.ajax({
            url: '<?php echo site_url('main/input_dashboard/hapus_komplain') ?>',
            type: 'post',
            dataType: 'json',
            enctype: 'multipart/form-data',
            processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
            contentType: false,
            cache: false,
            data: data,
            beforeSend: function(xhr) {
                $('#loadingbar').modal('show')
            },
            success: function(response) {
                if (response.status == 1) {
                    $table_data.bootstrapTable('refresh');
                    reset_form();
                    $('#alasan_hapus').val('');
                    $('#mdlAlasanHapusKomplain').modal('hide');
                }
                $('#loadingbar').modal('hide');
                bootbox.alert(response.msg);
            },
            error: function(xhr) {
                console.log('Error:', xhr);
                $('#loadingbar').modal('hide');
            },
            complete: function(jqXHR) {
                hideLoadingNotification();
            }
        });
    });

    var formatter_status = function(value, row, index) {
        if (row.STATUS_SELESAI_PENGADUAN == 1) {
            return '<span class="label label-success">Selesai</span>';
        } else {
            return '<span class="label label-warning">Belum Selesai</span>';
        }
    }
    var formatter_act = function(value, row, index) {
        var btn_act = '';
        <?php if ($detail_akses[0]['AKSES_INPUT'] == '1') { ?>
            btn_act += '<button type="button" class="btn btn-primary btn-xs btn_edit"><i class="fa fa-pencil"></i> EDIT</button> ';
        <?php } ?>
        return btn_act;
    }


    var reset_form = function() {
        $('#input_tgl').val(getServerDate()).prop('disabled', true);
        $('#media_pengaduan').val('').prop('disabled', true);
        $('#jenis_pengaduan').val('').prop('disabled', true);
        $('#unit_instalasi').val('').trigger('change');
        $('#unit_instalasi').prop('disabled', true);
        $('#nama_pic').val('').trigger('change');
        $('#nama_pic').prop('disabled', true);
        $('#status_pengadu').val('').prop('disabled', true);
        $('#cara_bayar').val('').prop('disabled', true);
        $('#nama_pengadu').val('').prop('disabled', true);
        $('#no_hp_pengadu').val('').prop('disabled', true);
        $('#grading_pengaduan').val('').prop('disabled', true);
        $('#status_selesai_pengaduan').val('').prop('disabled', true);
        $('#uraian_pengaduan').val('').prop('disabled', true);
        $('#tgl_selesai_pengaduan').val('').prop('disabled', true);
        $('#keterangan_selesai_pengaduan').val('').prop('disabled', true);
        $('#btn_save_data').prop('disabled', true);
        $('#btn_hapus_data').prop('disabled', true);

        $('.divPelengkapStatusSelesai').hide();
    }

    var hapus_data = function() {
        $('#mdlAlasanHapusKomplain').modal('show');
    }

    window.event_act = {
        'click .btn_edit': function(e, value, row, index) {
            $('#input_act').val('UPDATE');
            $('#input_id').val(row.ID);
            $('#input_tgl').val(row.TGL);
            $('#media_pengaduan').val(row.MEDIA_PENGADUAN);
            $('#jenis_pengaduan').val(row.JENIS_PENGADUAN);
            $('#status_pengadu').val(row.STATUS_PENGADU);
            if (row.STATUS_PENGADU == '1') {
                $('#fgCaraBayar').show();
                $('#cara_bayar').val(row.CARA_BAYAR_KODE);
            } else {
                $('#cara_bayar').val('');
                $('#fgCaraBayar').hide();
            }
            $('#nama_pengadu').val(row.NAMA_PENGADU);
            $('#no_hp_pengadu').val(row.NO_HP_PENGADU);
            if ($('#unit_instalasi').find("option[value='" + row.UNIT_KODE + "']").length) {
                $('#unit_instalasi').val(row.UNIT_KODE).trigger('change');
            } else {
                if (row.UNIT_KODE == null) {
                    $('#unit_instalasi').val('').trigger('change');
                } else {
                    // Create a DOM Option and pre-select by default
                    var newOption = new Option(row.UNIT_TEXT, row.UNIT_KODE, true, true);
                    // Append it to the select
                    $('#unit_instalasi').append(newOption).trigger('change');
                }
            }
            if ($('#nama_pic').find("option[value='" + row.NAMA_PIC + "']").length) {
                $('#nama_pic').val(row.NAMA_PIC).trigger('change');
            } else {
                if (row.NAMA_PIC == null) {
                    $('#nama_pic').val('').trigger('change');
                } else {
                    // Create a DOM Option and pre-select by default
                    var newOption = new Option(row.NAMA_PIC_TEXT, row.NAMA_PIC, true, true);
                    // Append it to the select
                    $('#nama_pic').append(newOption).trigger('change');
                }
            }
            $('#grading_pengaduan').val(row.GRADING_PENGADUAN);
            $('#status_selesai_pengaduan').val(row.STATUS_SELESAI_PENGADUAN);
            if (row.STATUS_SELESAI_PENGADUAN == '1') {
                $('div.divPelengkapStatusSelesai').show();
                $('#tgl_selesai_pengaduan').val(row.TGL_SELESAI_PENGADUAN);
                $('#keterangan_selesai_pengaduan').val(row.KETERANGAN_SELESAI_PENGADUAN);
            } else {
                $('div.divPelengkapStatusSelesai').hide();
            }
            $('#uraian_pengaduan').val(row.URAIAN_PENGADUAN);

            $('.class-disabled').prop("disabled", false);
            //$('#btn_reset_data').prop("disabled", false);
            $('html, body').animate({
                scrollTop: $("#panel_title_input_komplain").offset().top
            }, 900);
        }
    }
</script>