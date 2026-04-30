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
                <h3 class="panel-title">INPUT PKPT</h3>
            </div>
            <div class="panel-body">
                <form method="post" action="" id="form" class="form-horizontal" ><br>
                    <div class="row justify-content-md-center">
                        <div class="col-sm-6 text-center">
                            <input type="hidden" name="segment" id="segment" value="pkpt">
                            <input type="hidden" name="input_id" id="input_id" value="">
                            <input type="hidden" name="input_act" id="input_act" value="">
                            <div class="form-group form-group-sm">
                                <label for="select_pkpt" class="col-sm-3 control-label">PKPT</label>
                                <div class="col-sm-6">
                                    <?php dropdownPKPT('id="select_pkpt" name="select_pkpt" class="form-control class-disabled" disabled="disabled"'); ?>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_tgl" class="col-sm-3 control-label">Tanggal LHP</label>
                                <div class="col-sm-6">
                                    <div class="date date-container" style="width:100%">
                                        <input type='text' id="input_tgl" name="input_tgl" class="form-control input-date class-disabled" data-date-format="DD-MM-YYYY" placeholder="(dd-mm-YYYY)"/>
                                        <!-- <span class="input-group-addon"><span class="fa fa-calendar"></span></span> -->
                                    </div>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="temuan" class="col-sm-3 control-label">Temuan</label>
                                <div class="col-sm-6">
                                    <textarea rows="6" style="height:100%;" name="temuan" id="temuan" class="form-control class-disabled" disabled="disabled"></textarea>
                                </div>
                            </div>
                            <!-- <div class="form-group form-group-sm">
                                <label for="rekomendasi_temuan" class="col-sm-3 control-label">Rekomendasi Temuan</label>
                                <div class="col-sm-6">
                                    <button class="btn btn-info btn_kelola_rekomendasi form-control class-disabled" disabled="disabled">Kelola Rekomendasi</button><br />
                                    <span id="jumlah_rekomendasi" class="label label-primary">Total Rekomendasi : 0</span>
                                    <span style="margin-left:2px;" id="jumlah_rekomendasi_selesai" class="label label-success">Telah Selesai : 0</span>
                                </div>
                            </div> -->
                            <!-- <div class="col-md-12" id="wrapperTblKelolaRekomendasi">
                            <table id="tbl_kelola_rekomendasi" class="table table-responsive" style="width: 100%; cursor: pointer;"></table>
                            </div> -->
                            <div class="form-group form-group-sm">
                                <label for="unit_instalasi" class="col-sm-3 control-label">Satker PIC</label>
                                <div class="col-sm-6">
                                    <select id="unit_instalasi" name="unit_instalasi" class="form-control class-disabled" disabled="disabled">
                                        
                                    </select>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="status_selesai" class="col-sm-3 control-label">Status</label>
                                <div class="col-sm-6">
                                    <select name="status_selesai" id="status_selesai" class="form-control class-disabled" disabled="disabled">
                                        <option value="">...</option>
                                        <option value="1">Selesai</option>
                                        <option value="2">Belum Selesai</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group form-group-sm divPelengkapStatusSelesai" style="display: none;">
                                <label for="keterangan_selesai" class="col-sm-3 control-label">Keterangan Selesai</label>
                                <div class="col-sm-6">
                                <textarea rows="6" style="height:100%;" name="keterangan_selesai" id="keterangan_selesai" class="form-control class-disabled" disabled="disabled"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 text-center">
                            <!-- <div class="form-group form-group-sm">
                                <label for="upload_lhp" class="col-sm-3 control-label">Upload LHP</label>
                                <div class="col-sm-6">
                                    <input type="file" name="upload_lhp" id="upload_lhp" class="form-control class-disabled" disabled="disabled">
                                </div>
                            </div> -->
                            <div class="form-group form-group-sm">
                                <label for="upload_tinjut_spi" class="col-sm-3 control-label">Upload Tindak Lanjut SPI</label>
                                <div class="col-sm-6">
                                    <input type="file" name="upload_tinjut_spi" id="upload_tinjut_spi" class="form-control class-disabled" disabled="disabled">
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="upload_tinjut_pic" class="col-sm-3 control-label">Upload Tindak Lanjut PIC</label>
                                <div class="col-sm-6">
                                    <input type="file" name="upload_tinjut_pic" id="upload_tinjut_pic" class="form-control class-disabled" disabled="disabled">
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
                <h3 class="panel-title">DATA LIST PKPT</h3>
            </div>
            <div class="panel-body">
                <div class="col-sm-12 text-center">
                <form class="form-inline">
                    <div class="form-group">
                        <label class="sr-only" for="tgl_mulai">Tanggal</label>
                        <div class="input-group">
                        <div class="input-group-addon">Tanggal</div>
                        <div class="date date-container" style="width:100%">
                            <input type='text' id="tgl_search_awal" name="tgl_search_awal" class="form-control input-date" data-date-format="DD-MM-YYYY" placeholder="(dd-mm-YYYY)"/>
                            <!-- <span class="input-group-addon"><span class="fa fa-calendar"></span></span> -->
                        </div>
                        <div class="input-group-addon">s/d</div>
                        <div class="date date-container" style="width:100%">
                            <input type='text' id="tgl_search_akhir" name="tgl_search_akhir" class="form-control input-date" data-date-format="DD-MM-YYYY" placeholder="(dd-mm-YYYY)"/>
                            <!-- <span class="input-group-addon"><span class="fa fa-calendar"></span></span> -->
                        </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="sr-only" for="select_pkpt_search">PKPT</label>
                        <div class="input-group">
                        <div class="input-group-addon">PKPT</div>
                        <?php dropdownPKPT('id="select_pkpt_search" name="select_pkpt_search" class="form-control"'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="sr-only" for="status_selesai_search">STATUS SELESAI</label>
                        <div class="input-group">
                        <div class="input-group-addon">STATUS SELESAI</div>
                        <select id="status_selesai_search" name="status_selesai_search" class="form-control">
                                <option value="">...</option>
                                <option value="1">Selesai</option>
                                <option value="2">Belum Selesai</option>
                        </select>
                        </div>
                    </div>
                    
                </form>
                </div>
                <div class="col-sm-12 text-center" style="margin-top: 10px;">
                    <form class="form-inline">
                        <div class="form-group">
                            <label class="sr-only" for="satker_search">Satker</label>
                            <div class="input-group">
                            <div class="input-group-addon">Satker</div>
                            <div style="width:317px;">
                            <select name="satker_pic_search" id="satker_pic_search" class="form-control">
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
                    data-url="<?php echo site_url('main/input_dashboard/load_data?segment=pkpt'); ?>"
                    data-search="true"
                    data-toolbar="#toolbarAction"
                    data-pagination="true"
                    data-toggle="table"
                >
                    <thead>
                        <tr>
                            <!-- <th data-field="TGL" data-sortable="true">TGL KOMPLAIN</th> -->
                            <th data-field="TGL">TGL TEMUAN</th>
                            <th data-field="PKPT_TEXT">SUMBER PKPT</th>
                            <th data-field="TEMUAN">TEMUAN</th>
                            <th data-field="SATKER_PIC_TEXT">SATKER PIC</th>
                            <!-- <th data-field="STATUS_SELESAI" data-formatter="formatter_status" data-align="center" >STATUS</th> -->
                            <th data-field="ID" data-formatter="formatter_rekomendasi" data-events="event_rekomendasi">REKOMENDASI</th>
                            <th data-field="ID" data-formatter="formatter_file" data-events="event_file" data-align="center" >FILE</th>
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

<div id="mdlViewFile" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #40abdf; color: #FFFFFF;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title text-center"><strong>VIEW FILE</strong></h4>
      </div>
      <div class="modal-body">
      		<form class="form-horizontal">
				<div class="col-sm-12" id="imgViewFile" style="margin-bottom: 10px;">
					
				</div>
            </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">TUTUP</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div id="mdlKelolaRekomendasi" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #40abdf; color: #FFFFFF;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title text-center"><strong>Kelola Rekomendasi</strong></h4>
      </div>
      <div class="modal-body">
            <div class="col-md-12">
                <button id="tambahRekomendasiRow" class="btn btn-primary"><i class="fa fa-plus-circle"></i> Tambah Rekomendasi</button>
                <form>
                    <input type="hidden" id="id_temuan_kelola_rekomendasi" name="id_temuan_kelola_rekomendasi"/>
                <table id="tbl_kelola_rekomendasi" class="table table-responsive" style="width: 100%; cursor: pointer;"></table>
                </form>
            </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" id="simpan_kelola_rekomendasi">SIMPAN</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">TUTUP</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div id="mdlEditRekomendasi" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #40abdf; color: #FFFFFF;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title text-center"><strong>Edit Rekomendasi</strong></h4>
      </div>
      <div class="modal-body">
            <div class="col-md-12">
                <form id="frmEditRekomendasi" class="form-horizontal">
                    <input type="hidden" name="id_rekomendasi" id="id_rekomendasi"/>
                    <div class="form-group">
                        <label for="edit_rekomendasi" class="col-sm-2 control-label">Rekomendasi</label>
                        <div class="col-sm-10">
                        <textarea class="form-control" id="edit_rekomendasi" name="edit_rekomendasi"></textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="edit_status" class="col-sm-2 control-label">Status</label>
                        <div class="col-sm-10">
                            <select class="form-control" id="edit_status" name="edit_status">
                                <option value="">...</option>
                                <option value="1">Selesai</option>
                                <option value="2">Belum Selesai</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="edit_keterangan" class="col-sm-2 control-label">Keterangan</label>
                        <div class="col-sm-10">
                        <textarea class="form-control" id="edit_keterangan" name="edit_keterangan"></textarea>
                        </div>
                    </div>
                </form>
            </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" id="simpan_edit_rekomendasi">SIMPAN</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">BATAL</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<script type="text/javascript">
var $table_data = $('#table_data');
var $tbl_kelola_rekomendasi = '';
var tambah_rekomendasi_row_template = [{"REKOMENDASI":
    "<textarea class=\"form-control frm_dt_rekomendasi\"></textarea>",
    "STATUS_TEXT":"<select class=\"form-control frm_dt_status\">"+
    "<option value=\"1\">Selesai</option>"+
    "<option value=\"2\">Belum Selesai</option>"+
    "</select>",
    "KETERANGAN":"<textarea class=\"form-control frm_dt_keterangan\"></textarea>",
    "":"<button type=\"button\" class=\"btn btn-warning btn_edit_form_dt_rekomendasi\"><i class=\"fa fa-pencil\"></i> Edit</button>"+
    "<button type=\"button\" class=\"btn btn-danger btn_hapus_form_dt_rekomendasi\"><i class=\"fa fa-trash\"></i> Hapus</button>"}
];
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
        $('#tgl_search_awal').val(getServerDate());
        $('#tgl_search_akhir').val(getServerDate());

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

        $('#satker_pic_search').select2({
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
            placeholder: "Pilih satker",
            allowClear: true
		});

        $('#status_selesai').on('change', function(e) {
            var status_selesai = $(this).val();
            if(status_selesai == '1'){
                $('div.divPelengkapStatusSelesai').show();
            }
            else{
                $('div.divPelengkapStatusSelesai').hide();
                $('#keterangan_selesai').val('');
            }
        });
        setTblKelolaRekomendasi();

        $('#tambahRekomendasiRow').on('click',function(e) {
            $tbl_kelola_rekomendasi.rows.add(tambah_rekomendasi_row_template).draw(false);
        });

        $('#tbl_kelola_rekomendasi tbody').on( 'click', 'button.btn_edit_form_dt_rekomendasi', function (e) {
            e.preventDefault();
            var jumlah_textarea = $(this).parents('tr').find('td textarea').length;
            if(jumlah_textarea > 0){
                
            }
            else{
                var data = $tbl_kelola_rekomendasi.row( $(this).parents('tr') ).data();
                
                $('#id_rekomendasi').val(data.ID);
                $('#edit_rekomendasi').val(data.REKOMENDASI);
                $('#edit_status').val(data.STATUS);
                $('#edit_keterangan').val(data.KETERANGAN);

                $('#mdlEditRekomendasi').modal('show');
            }
        });
        $('#tbl_kelola_rekomendasi tbody').on( 'click', 'button.btn_hapus_form_dt_rekomendasi', function (e) {
            e.preventDefault();
            var jumlah_textarea = $(this).parents('tr').find('td textarea').length;
            if(jumlah_textarea > 0){
                $tbl_kelola_rekomendasi.row( $(this).parents('tr') ).remove().draw();
            }
            else{
                var tr = $(this).parents('tr');
                var data = $tbl_kelola_rekomendasi.row( tr ).data();
                bootbox.confirm("Anda yakin akan mengapus data?", function(confirm_hapus_rekomendasi){
                    if (confirm_hapus_rekomendasi==true){
                        $.ajax({
                            url:"<?php echo site_url('main/input_dashboard/hapusRekomendasiTemuan'); ?>",
                            type:"post",
                            dataType:"json",
                            data: {
                                id_rekomendasi : data.ID
                            },
                            beforeSend:function(){
                                $('#loadingbar').modal('show');
                            }
                        })
                        .done(function (response){
                            if(response.status == 1){
                                $tbl_kelola_rekomendasi.row( tr ).remove().draw();
                            }
                            bootbox.alert(response.msg);
                            $('#loadingbar').modal('hide');
                        })
                        .fail(function (jqXHR){
                            console.log('Error:', jqXHR);
                            bootbox.alert('Terjadi kesalahan saat hapus.');
                            $('#loadingbar').modal('hide');
                        })
                        .always(function (){
                            $('#loadingbar').modal('hide');
                        });
                    }
                });
            }
        });

        $('#simpan_kelola_rekomendasi').on('click', function(e) {
            e.preventDefault();
            var data_simpan = [];
            var is_not_valid = false;
            $('#tbl_kelola_rekomendasi tr').each(function(index) {
                var jumlah_textarea = $(this).find('td textarea').length;
                if(jumlah_textarea > 0){
                    var rekomendasi = $(this).find('td .frm_dt_rekomendasi').val();
                    if(rekomendasi ==''){
                        data_simpan = [];
                        is_not_valid = true;
                        bootbox.alert('Rekomendasi tidak boleh kosong');
                        $(this).find('td .frm_dt_rekomendasi').focus(function() {
                            
                        });
                        return false;
                    }
                    var status = $(this).find('td .frm_dt_status').val();
                    if(status ==''){
                        data_simpan = [];
                        is_not_valid = true;
                        $(this).find('td .frm_dt_status').focus(function() {
                            
                        });
                        bootbox.alert('Status harus dipilih');
                        return false;
                    }
                    var keterangan = $(this).find('td .frm_dt_keterangan').val();
                    if(keterangan ==''){
                    }

                    var data_per_row = {
                        'REKOMENDASI':rekomendasi,
                        'STATUS':status,
                        'KETERANGAN':keterangan
                    };
                    data_simpan.push(data_per_row);
                }
            });
            if(data_simpan.length>0){
                $.ajax({
                    url:"<?php echo site_url('main/input_dashboard/simpanRekomendasiTemuan'); ?>",
                    type:"post",
                    dataType:"json",
                    data: {
                        data : data_simpan,
                        id_temuan : $('#id_temuan_kelola_rekomendasi').val()
                    },
                    beforeSend:function(){
                        $('#loadingbar').modal('show');
                    }
                })
                .done(function (response){
                    if(response.status == 1){
                        $tbl_kelola_rekomendasi.clear().draw();
                        $tbl_kelola_rekomendasi.rows.add(response.data).draw();
                        var segment = $('#segment').val();
                        var param = '?segment='+segment;
                        $table_data.bootstrapTable("refresh", { url: "<?php echo site_url('main/input_dashboard/load_data'); ?>"+param});
                    }
                    $('#loadingbar').modal('hide');
                    bootbox.alert(response.msg);
                })
                .fail(function (jqXHR){
                    console.log('Error:', jqXHR);
                    bootbox.alert('Terjadi kesalahan saat simpan.');
                    $('#loadingbar').modal('hide');
                })
                .always(function (){

                });
            }
            else{
                if(!is_not_valid){
                    bootbox.alert('Belum ada data yang akan disimpan.');
                }
            }
        });

        $('#simpan_edit_rekomendasi').on('click', function(e) {
            e.preventDefault();
            var id_rekomendasi = $('#id_rekomendasi').val();
            var form = $('#frmEditRekomendasi')[0];
            var data = new FormData(form);

            $.ajax({
                url: '<?php echo site_url('main/input_dashboard/simpanEditRekomendasi') ?>',
                type: 'post',
                dataType: 'json',
                data: data,
                processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
                contentType: false,
                cache: false,
                beforeSend: function (jqXHR) {
                    $('#loadingbar').modal('show');
                },
                success: function(response) {
                    if(response.status){
                        $tbl_kelola_rekomendasi.row($('tr#'+id_rekomendasi)).data(response.data);
                        $('#mdlEditRekomendasi').modal('hide');
                        var segment = $('#segment').val();
                        var param = '?segment='+segment;
                        $table_data.bootstrapTable("refresh", { url: "<?php echo site_url('main/input_dashboard/load_data'); ?>"+param});
                    }
                    $('#loadingbar').modal('hide');
                    bootbox.alert(response.msg);
                },
                error: function (jqXHR) {
                    bootbox.alert('Terjadi kesalahan. Data gagal disimpan.');
                },
                complete: function (jqXHR) {
                    $('#loadingbar').modal('hide');
                }
            });
        });
});

function setTblKelolaRekomendasi(dataSet=[]) {
    $tbl_kelola_rekomendasi = $('#tbl_kelola_rekomendasi').DataTable({
        data: dataSet,
        paging: false,
        dom:'ft',
        columns: [
            { data:'REKOMENDASI' ,title: 'Rekomendasi' },
            { data:'STATUS_TEXT' ,title: 'Status' },
            { data:'KETERANGAN' ,title: 'Keterangan' },
            {
                data: null,
                title: 'Manage',
                className: 'nowrap',
                render: function (data, type, full, meta) {
                    var btn_aksi = '';
                    btn_aksi = '<button type="button" class="btn btn-warning btn-xs btn_edit_form_dt_rekomendasi"><i class="fa fa-pencil"></i> Edit</button>';
                    btn_aksi += '<button style="margin-left:3px;" type="button" class="btn btn-danger btn-xs btn_hapus_form_dt_rekomendasi"><i class="fa fa-trash"></i> Hapus</button>';
                    return btn_aksi;
                }
            }
        ],
        'createdRow': function( row, data, dataIndex ) {
            $(row).attr('id', data.ID);
        }
    });
}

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
            var urldownload = "<?php echo site_url('main/input_dashboard/exportExcelPkpt') ?>";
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
                    select_pkpt_search: $('#select_pkpt_search').val(),
                    satker_pic_search: $('#satker_pic_search').val(),
                    status_selesai_search: $('#status_selesai_search').val()	
                },
            });
        }
    return false;
});

$("#btn_search").on("click", function(e){
    segment = $('#segment').val();
    tgl_search_awal = $('#tgl_search_awal').val();
    tgl_search_akhir = $('#tgl_search_akhir').val();
    select_pkpt_search = $('#select_pkpt_search').val();
    satker_pic_search = $('#satker_pic_search').val();
    if(satker_pic_search == null){
        satker_pic_search ='';
    }
    console.log(satker_pic_search);	
    status_selesai_search = $('#status_selesai_search').val();	
    param = '?segment='+segment+'&tgl_search_awal='+tgl_search_awal+'&tgl_search_akhir='+tgl_search_akhir+'&select_pkpt_search='+select_pkpt_search+'&satker_pic_search='+satker_pic_search+'&status_selesai_search='+status_selesai_search;
    $table_data.bootstrapTable("refresh", { url: "<?php echo site_url('main/input_dashboard/search_data'); ?>"+param});
});

$("#btn_search_reset").on("click", function(e){
    $('#tgl_search_awal').val('');
    $('#tgl_search_akhir').val('');
    $('#select_pkpt_search').val('');
    $('#satker_pic_search').val('').trigger('change');
    $('#status_selesai_search').val('');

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
});

$("#btn_save_data").on("click", function(e){
    xhr_save_data && xhr_save_data.abort();
    var form = $('#form')[0];
    var data = new FormData(form);
    xhr_save_data = $.ajax({
        url:"<?php echo site_url('main/input_dashboard/save'); ?>",
        type:"post",
        dataType:"json",
        enctype: 'multipart/form-data',
        processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
        contentType: false,
        cache: false,
        data: data,
        //data:$('#form').serialize(),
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

var formatter_status = function(value,row,index){
    if(row.STATUS_SELESAI == 1){
        return '<span class="label label-success">Selesai</span>';
    }else{
        return '<span class="label label-warning">Belum Selesai</span>';
    }
}
var formatter_rekomendasi = function(value,row,index){
    var td_rekomendasi = '<button class="btn btn-info btn_kelola_rekomendasi"><i class="fa fa-pencil"></i> Kelola Rekomendasi</button><br/><br/>'+
                        '<span id="jumlah_rekomendasi" class="label label-primary">Total Rekomendasi : '+row.JML_REKOMENDASI+'</span>'+
                        '<span style="margin-left:2px;" id="jumlah_rekomendasi_selesai" class="label label-success">Telah Selesai : '+row.JML_REKOMENDASI_SELESAI+'</span>';
    return td_rekomendasi;
}
var formatter_act = function(value,row,index){
    var btn_act = '';
    <?php if($detail_akses[0]['AKSES_INPUT'] == '1'){ ?>
        btn_act += '<button type="button" class="btn btn-primary btn-xs btn_edit"><i class="fa fa-pencil"></i> EDIT</button> ';
    <?php } ?>
    return btn_act;
}
var formatter_file = function(value,row,index){
    var btn_file = '';
    // btn_file += '<button style="margin-bottom:5px;" type="button" class="btn btn-warning btn-xs btn_file_lhp"><i class="fa fa-eye"></i> FILE LHP</button> <br />';
    btn_file += '<button style="margin-bottom:5px;" type="button" class="btn btn-warning btn-xs btn_file_spi"><i class="fa fa-eye"></i> FILE SPI</button> <br />';
    btn_file += '<button type="button" class="btn btn-warning btn-xs btn_file_pic"><i class="fa fa-eye"></i> FILE PIC</button> ';
    return btn_file;
}


var reset_form = function()
{
    $('#input_tgl').val(getServerDate()).prop('disabled',true);
    $('#select_pkpt').val('').prop('disabled',true);
    $('#temuan').val('').prop('disabled',true);
    $('#unit_instalasi').val('').trigger('change');
    $('#unit_instalasi').prop('disabled',true);
    $('#status_selesai').val('').prop('disabled',true);
    $('#keterangan_selesai').val('').prop('disabled',true);
    $('#upload_lhp').val('').prop('disabled',true);
    $('#upload_tinjut_spi').val('').prop('disabled',true);
    $('#upload_tinjut_pic').val('').prop('disabled',true);
    $('#btn_save_data').prop('disabled',true);
}

window.event_act = {
    'click .btn_edit':function(e, value, row, index){
        $('#input_act').val('UPDATE');
        $('#input_id').val(row.ID);
        $('#input_tgl').val(row.TGL);
        $('#select_pkpt').val(row.PKPT);
        $('#temuan').val(row.TEMUAN);
        if ($('#unit_instalasi').find("option[value='" + row.SATKER_PIC + "']").length) {
            $('#unit_instalasi').val(row.SATKER_PIC).trigger('change');
        } else {
            if(row.SATKER_PIC == null){
                $('#unit_instalasi').val('').trigger('change');
            }
            else{
                // Create a DOM Option and pre-select by default
                var newOption = new Option(row.SATKER_PIC_TEXT, row.SATKER_PIC, true, true);
                // Append it to the select
                $('#unit_instalasi').append(newOption).trigger('change');
            }
        } 
        $('#status_selesai').val(row.STATUS_SELESAI);
        $('#keterangan_selesai').val(row.KETERANGAN_SELESAI);

        $('.class-disabled').prop("disabled", false);
        //$('#btn_reset_data').prop("disabled", false);
        $('html, body').animate({
            scrollTop: $("#input_tgl").offset().top
        }, 2000);
    }
}

window.event_file = {
    'click .btn_file_lhp':function(e, value, row, index){
        viewFile(value+'~lhp');
    },
    'click .btn_file_spi':function(e, value, row, index){
        viewFile(value+'~tinjut_spi');
    },
    'click .btn_file_pic':function(e, value, row, index){
        viewFile(value+'~tinjut_pic');
    }
}

window.event_rekomendasi = {
    'click .btn_kelola_rekomendasi':function(e, value, row, index){
        $tbl_kelola_rekomendasi.clear().draw();
        $('#mdlKelolaRekomendasi').modal('show');
        $('#id_temuan_kelola_rekomendasi').val(value);
       
        $.ajax({
            url:"<?php echo site_url('main/input_dashboard/getRekomendasiTemuan'); ?>",
            type:"post",
            dataType:"json",
            data: {
                id_temuan : value
            },
            beforeSend:function(){
                $('#loadingbar').modal('show');
            }
        })
        .done(function (response){
            if(response.status == 1){
                if(!jQuery.isEmptyObject(response.data)){
                    $tbl_kelola_rekomendasi.rows.add(response.data).draw();
                }
            }else{
                bootbox.alert(response.msg);
            }
            $('#loadingbar').modal('hide');
        })
        .fail(function (jqXHR){
            console.log('Error:', jqXHR);
            $('#loadingbar').modal('hide');
            bootbox.alert('terjadi kesalahan saat load data rekomendasi.');
        })
        .always(function (){

        });
    }
}

function viewFile(id) {
    $('#imgViewFile').empty();
    var iframe = '<iframe src="<?php echo site_url('main/input_dashboard/viewFile'); ?>/' + id + '" frameborder="0" width="100%" height="400px"></iframe>';
    $('#imgViewFile').html(iframe);

    $('#mdlViewFile').modal('show');
}


</script>