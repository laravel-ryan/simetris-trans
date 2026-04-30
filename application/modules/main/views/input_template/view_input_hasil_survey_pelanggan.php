<?php echo init_bootstrap_table(); 
/**
 * Created 06/04/2021
 * taufik ardiansyah
 */
?>

<style>
    .date.lining { display: inline-block; height: 30px; }
    .tanggal_cari { width: 100px; }
    .required-label { color:red; }
    #table_data tbody tr td:nth-child(9){
        width: 700px;
    }
</style>



<!-- <div class="panel-heading">
    <h3 class="panel-title"><span class="blinker"><?php echo strtoupper($title); ?></span></h3>
</div>
<div class="panel-body"> -->
    <div class="row full-width outspace">
        <div class="panel panel-info">
            <div class="panel-heading">
                <h3 class="panel-title">INPUT DATA <?= strtoupper($title); ?> </h3>
            </div>
            <div class="panel-body">
                <form method="post" action="" id="form" class="form-horizontal" ><br>
                    <div class="row justify-content-md-center">
                        <div class="col-sm-6 text-center">
                            <input type="hidden" name="segment" id="segment" value="hasil_survey_pelanggan">
                            <input type="hidden" name="input_id" id="input_id" value="">
                            <input type="hidden" name="input_act" id="input_act" value="">
                            <div class="form-group form-group-sm">
                                <label for="input_tgl" class="col-sm-3 control-label">Tanggal<span class="required-label"> *</span></label>
                                <div class="col-sm-6">
                                    <div class="date date-container" style="width:100%">
                                        <input type='text' id="input_tgl" name="input_tgl" class="form-control input-date class-disabled" data-date-format="MM-YYYY" placeholder="(mm-YYYY)"/>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_jenis_unit" class="col-sm-3 control-label">Jenis Unit<span class="required-label"> *</span></label>
                                <div class="col-sm-6">
                                    <select name="input_jenis_unit" id="input_jenis_unit" class="form-control class-disabled" disabled="disabled" onchange="msater_jenis()">
                                        <option value="1">Master Unit</option>
                                        <option value="2">Master Instansi</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_mst_unit" class="col-sm-3 control-label"><span id="dtitle_mst_unit_msu">Master Unit</span><span class="required-label"> *</span></label>
                                <div class="col-sm-6" id="div_mst_unit_msu">
                                    <select name="mst_unit_msu" id="mst_unit_msu" class="form-control class-disabled" disabled="disabled">
                                    </select>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_ikm" class="col-sm-3 control-label">Nilai IKM Kumulatif</label>
                                <div class="col-sm-6">
                                    <input type='number' id="input_ikm" name="input_ikm" class="form-control input-date class-disabled" disabled="disabled"  min="0"/>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_mutu_text" class="col-sm-3 control-label">Nilai Mutu</label>
                                <div class="col-sm-6">
                                    <input type='text' id="input_mutu_text" name="input_mutu_text" class="form-control input-date" readonly/>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_kinerja_text" class="col-sm-3 control-label">Nilai Kinerja</label>
                                <div class="col-sm-6">
                                    <input type='text' id="input_kinerja_text" name="input_kinerja_text" class="form-control input-date" readonly/>
                                </div>
                            </div>
                            <!-- <div class="form-group form-group-sm">
                                <label for="input_mutu" class="col-sm-3 control-label">Nilai Mutu</label>
                                <div class="col-sm-6">
                                    <input type='number' id="input_mutu" name="input_mutu" class="form-control input-date class-disabled" disabled="disabled"  min="0"/>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_kinerja" class="col-sm-3 control-label">Nilai Kinerja</label>
                                <div class="col-sm-6">
                                    <input type='number' id="input_kinerja" name="input_kinerja" class="form-control input-date class-disabled" disabled="disabled"  min="0"/>
                                </div>
                            </div> -->

                            <div class="form-group form-group-sm">
                                <label for="input_responden" class="col-sm-3 control-label">Jumlah Responden</label>
                                <div class="col-sm-6">
                                    <input type='number' id="input_responden" name="input_responden" class="form-control input-date class-disabled" disabled="disabled"  min="0"/>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_persyaratan" class="col-sm-3 control-label">Nilai Persyaratan</label>
                                <div class="col-sm-6">
                                    <input type='number' id="input_persyaratan" name="input_persyaratan" class="form-control input-date class-disabled" disabled="disabled"  min="0"/>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 text-center">
                            <div class="form-group form-group-sm">
                                <label for="input_prosedur" class="col-sm-3 control-label">Nilai Prosedur</label>
                                <div class="col-sm-6">
                                    <input type='number' id="input_prosedur" name="input_prosedur" class="form-control input-date class-disabled" disabled="disabled"  min="0"/>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_kecepatan" class="col-sm-3 control-label">Nilai Kecepatan</label>
                                <div class="col-sm-6">
                                    <input type='number' id="input_kecepatan" name="input_kecepatan" class="form-control input-date class-disabled" disabled="disabled"  min="0" />
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_biaya" class="col-sm-3 control-label">Nilai Biaya</label>
                                <div class="col-sm-6">
                                    <input type='number' id="input_biaya" name="input_biaya" class="form-control input-date class-disabled" disabled="disabled"  min="0"/>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_sesuaiproduk" class="col-sm-3 control-label">Nilai Sesuai Produk</label>
                                <div class="col-sm-6">
                                    <input type='number' id="input_sesuaiproduk" name="input_sesuaiproduk" class="form-control input-date class-disabled" disabled="disabled"  min="0"/>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_kopetensi_plks" class="col-sm-3 control-label">Nilai Kopetensi PLKS</label>
                                <div class="col-sm-6">
                                    <input type='number' id="input_kopetensi_plks" name="input_kopetensi_plks" class="form-control input-date class-disabled" disabled="disabled"  min="0"/>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_perilakuproduk" class="col-sm-3 control-label">Nilai Perilaku PLKS</label>
                                <div class="col-sm-6">
                                    <input type='number' id="input_perilakuproduk" name="input_perilakuproduk" class="form-control input-date class-disabled" disabled="disabled"  min="0"/>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_penanganan_saran" class="col-sm-3 control-label">Nilai Penanganan Saran</label>
                                <div class="col-sm-6">
                                    <input type='number' id="input_penanganan_saran" name="input_penanganan_saran" class="form-control input-date class-disabled" disabled="disabled"  min="0"/>
                                </div>
                            </div>
                            <div class="form-group form-group-sm">
                                <label for="input_sarana_prasarana" class="col-sm-3 control-label">Nilai Sarana Prasarana</label>
                                <div class="col-sm-6">
                                    <input type='number' id="input_sarana_prasarana" name="input_sarana_prasarana" class="form-control input-date class-disabled" disabled="disabled"  min="0"/>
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
                <h3 class="panel-title text-left">DATA <?= strtoupper($title); ?></h3>
            </div>
            <div class="panel-body">
                <div class="col-sm-10 text-center">
                    <div class="input-group">
                        <span class="input-group-addon">Tanggal Awal</span>
                        <form autocomplete="off">
                            <div class="date date-container" style="width:100%">
                                <input type='text' id="tgl_search" name="tgl_search" class="form-control input-date" data-date-format="MM-YYYY" placeholder="(mm-YYYY)"/>
                            </div>
                        </form>
                        <span class="input-group-addon">Tanggal Akhir</span>
                        <form autocomplete="off">
                            <div class="date date-container" style="width:100%">
                                <input type='text' id="tgl_search_akhir" name="tgl_search_akhir" class="form-control input-date" data-date-format="MM-YYYY" placeholder="(mm-YYYY)"/>
                            </div>
                        </form>
                        
                    </div>
                </div>
                <div class="col-sm-2 text-center">
                    <div class="btn-group">
                        <button type="button" class="btn btn-info btn-sm" id="btn_search"><i class="fa fa-search"></i> SEARCH</button>
                        <button type="button" class="btn btn-success btn-sm" id="btn_search_reset"><i class="fa fa-refresh"></i> RESET</button>
                    </div>
                </div>
                <div class="col-sm-10 text-center">
                    <div class="input-group">
                        <span class="input-group-addon">Jenis</span>
                        <select name="jenis_search" id="jenis_search" class="form-control" onchange="msater_jenis('mst_unit_msu_search')">
                            <option value="999">Semua Jenis</option>
                            <option value="1">Master Unit</option>
                            <option value="2">Master Instansi</option>
                        </select>
                        <span class="input-group-addon" id="dtitle_mst_unit_search">Master Unit</span>
                        <select name="mst_unit_msu_search" id="mst_unit_msu_search" class="form-control">
                            <option value="">...</option>
                        </select>
                    </div>
                </div>
                <div class="col-sm-2 text-center">
                    <div class="btn-group">
                        <button type="button" class="btn btn-default btn-sm" id="btn_cetak_excel"><i class="fa fa-file-excel-o"></i> DOWNLOAD EXCEL</button>
                    </div>
                </div>
                <div id="toolbarAction" style="margin-bottom: 10px;">
                    <!-- <button id="buttonInputGroupLinen" class="btn btn-info btn-sm"><i class="fa fa-plus"></i> Tambah Data</button> -->&nbsp;
                </div>
                <table id="table_data"
                    data-url="<?php echo site_url('main/input_dashboard/load_data?segment=hasil_survey_pelanggan'); ?>"
                    data-search="true"
                    data-toolbar="#toolbarAction"
                    data-pagination="true"
                    data-toggle="table"
                >
                    <thead>
                        <tr>
                            <th data-field="ID" data-formatter="formatter_act" data-events="event_act" data-align="center" >MANAGE</th>
                            <!-- <th data-field="ID">ID</th> -->
                            <th data-field="TGL_TEXT" data-sortable="false" data-align="center">BULAN</th>
                            <th data-field="TAHUN_TEXT" data-sortable="false" data-align="center">TAHUN</th>
                            <th data-field="JENIS_UNIT_NAME" data-formatter="formatter_center" data-sortable="false" data-align="center">JENIS</th>
                            <th data-field="UNIT_NAME" data-sortable="false" data-align="center">MASTER UNIT</th>
                            <th data-field="LHSP_NILAI_IKM_KUMULATIF" data-sortable="false" data-align="center">IKM<br>Kumulatif</th>
                            <th data-field="LHSP_NILAI_MUTU_TEXT" data-sortable="false" data-align="center">Mutu</th>
                            <th data-field="LHSP_NILAI_KINERJA_TEXT" data-sortable="false" data-align="center">Kinerja</th>
                            <th data-field="LHSP_JML_RESPONDEN" data-sortable="false" data-align="center">Responden</th>
                            <th data-field="LHSP_NILAI_PERSYARATAN" data-sortable="false" data-align="center">Persyaratan</th>
                            <th data-field="LHSP_NILAI_PROSEDUR" data-sortable="false" data-align="center">Prosedur<br>pelayanan</th>
                            <th data-field="LHSP_NILAI_KECEPATAN" data-sortable="false" data-align="center">Kecepatan<br>waktu</th>
                            <th data-field="LHSP_NILAI_BIAYA" data-sortable="false" data-align="center">Biaya/tarif</th>
                            <th data-field="LHSP_NILAI_SESUAI_PRODUK" data-sortable="false" data-align="center">Kesesuaian<br>produk</th>
                            <th data-field="LHSP_NILAI_KOMPETENSI_PLKS" data-sortable="false" data-align="center">Kompetensi<br>pelaksana</th>
                            <th data-field="LHSP_NILAI_PERILAKU_PLKS" data-sortable="false" data-align="center">Perilaku<br>pelaksana</th>
                            <th data-field="LHSP_NILAI_PENANGANAN_SARAN" data-sortable="false" data-align="center">Penanganan<br>pengaduan, saran,<br>dan masukan</th>
                            <th data-field="LHSP_NILAI_SARANA_PRASARANA" data-sortable="false" data-align="center">Sarana<br>prasarana</th>
                            <th data-field="TGL_UPDATE" data-sortable="false" data-align="center">TANGGAL<br>UPDATE</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
    <div class="row full-width outspace">
        <div class="panel panel-info">
            <div class="panel-heading">
                <h3 class="panel-title text-left">Print Barcode Grafik</h3>
            </div>
            <div class="panel-body">
                <div class="row justify-content-md-center">
                    <div class="col-sm-6 text-center">
                        <div class="form-group form-group-sm">
                            <label for="print_jenis_unit" class="col-sm-3 control-label">Jenis Unit<span class="required-label"> *</span></label>
                            <div class="col-sm-6">
                                <select name="print_jenis_unit" id="print_jenis_unit" class="form-control class-disabled" onchange="msater_print_jenis()">
                                    <option value="1">Master Unit</option>
                                    <option value="2">Master Instansi</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 text-center">
                        <div class="form-group form-group-sm">
                            <label for="print_mst_unit" class="col-sm-3 control-label"><span id="dtitle_print_mst_unit_msu">Master Unit</span><span class="required-label"> *</span></label>
                            <div class="col-sm-6" id="div_print_mst_unit_msu">
                                <select name="print_mst_unit_msu" id="print_mst_unit_msu" class="form-control class-disabled" >
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 text-center">
                        <div class="btn-group">
                            <button type="button" class="btn btn-danger btn-sm" id="btn_print" onclick="print_barcode()"><i class="fa fa-print"></i> Cari & Cetak</button>
                        </div>
                    </div>
                </div>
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

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script type="text/javascript">
var $table_data = $('#table_data');
var xhr_get_new_id;
var xhr_save_data;
var xhr_jenis_mst;
var xhrp_jenis_mst;
var xhrp_barcode;

$(document).ready(function(){
    $('#input_act').val('');
    $('#input_id').val('');

    $('.date-container').datetimepicker({
        format: "mm-yyyy",
        startView: "months", 
        minViewMode: "months"
    });

    $(document).on('focus', '.date-container', function () {
        $(this).mask("99-99-9999");
    });

    $('#input_tgl').val(getServerDate().slice(3, 10)).prop('disabled',true);
    $('#tgl_search').val(getServerDate().slice(3, 10));
    $('#tgl_search_akhir').val(getServerDate().slice(3, 10));

    msater_jenis();
    msater_print_jenis();

    $('#input_ikm').on('input', function(e) {
        var nilai_input_ikm = $(this).val();
        ubahFormNilaiMutuDanKinerja(nilai_input_ikm);
    });
});

function ubahFormNilaiMutuDanKinerja(nilai_input_ikm) {
    if(nilai_input_ikm <=64.99){
        if(nilai_input_ikm == ''){
            $('#input_mutu_text').val('');
            $('#input_kinerja_text').val('');
        }
        else{
            $('#input_mutu_text').val('D');
            $('#input_kinerja_text').val('Tidak Baik');
        }
    }
    else if(nilai_input_ikm >=65 && nilai_input_ikm <=76.60){
        $('#input_mutu_text').val('C');
        $('#input_kinerja_text').val('Kurang Baik');
    }
    else if(nilai_input_ikm >=76.61 && nilai_input_ikm <=88.30){
        $('#input_mutu_text').val('B');
        $('#input_kinerja_text').val('Baik');
    }
    else if(nilai_input_ikm >=88.31 && nilai_input_ikm <=100){
        $('#input_mutu_text').val('A');
        $('#input_kinerja_text').val('Sangat Baik');
    }
    else if(nilai_input_ikm > 100){
        $('#input_mutu_text').val('Nilai IKM maximal 100');
        $('#input_kinerja_text').val('Nilai IKM maximal 100');
    }
    else{
        $('#input_mutu_text').val('');
        $('#input_kinerja_text').val('');
    }
}

$('#btn_cetak_excel').on('click', function(e) {
    e.preventDefault();
        var msg = '';
        var tgl = $('#tgl_search').val();
        var tgl_akhir = $('#tgl_search_akhir').val();
        var jenis = $('#jenis_search').val();
        var verif = $('#mst_unit_msu_search').val();
        
        if(tgl == '' || tgl_akhir == ''){
            msg = 'tgl awal dan akhir pencarian harus diisi.';
        }else{
            var dmy_awal = tgl.split('-');
            var obj_dmy_awal = new Date('01', dmy_awal[1] - 1, dmy_awal[0]);
            var dmy_akhir = tgl_akhir.split('-');
            var obj_dmy_akhir = new Date('01', dmy_akhir[1] - 1, dmy_akhir[0]);
            var date_diff = Math.round((obj_dmy_akhir - obj_dmy_awal) / (1000 * 60 * 60 * 24));
            if(date_diff >= 36){
                msg = 'maksimal range pencarian adalah 3 tahun';
            }
        }
        if(msg != ''){
            bootbox.alert(msg);
        }
        else{
            var urldownload = "<?php echo site_url('main/input_dashboard/exportExcel_surveyPelanggan') ?>";
            $.fileDownload(urldownload, {
                preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
                failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
                httpMethod: "post",
                data: {
                    tgl : $('#tgl_search').val(),
                    tgl_akhir : $('#tgl_search_akhir').val(),
                    jenis : $('#jenis_search').val(),
                    jenis_text : $('#jenis_search option:selected').text(),
                    verif : $('#mst_unit_msu_search').val(),
                    verif_text : $('#mst_unit_msu_search option:selected').text(),
                },
            });
        }
    return false;
});
$("#btn_search").on("click", function(e){
    $( "tr" ).css( "background-color", "#fff" );
    segment = $('#segment').val();
    tgl = $('#tgl_search').val();
    tgl_akhir = $('#tgl_search_akhir').val();
    jenis = $('#jenis_search').val();
    verif = $('#mst_unit_msu_search').val();
    param = '?segment='+segment+'&tgl='+tgl+'&tgl_akhir='+tgl_akhir+'&jenis='+jenis+'&verif='+verif;
    $table_data.bootstrapTable("refresh", { url: "<?php echo site_url('main/input_dashboard/search_data'); ?>"+param});
});

$("#btn_search_reset").on("click", function(e){
    $( "tr" ).css( "background-color", "#fff" );
    $('#tgl_search').val(getServerDate().slice(3, 10));
    $('#jenis_search').val('999').trigger('change');
    $('#mst_unit_msu_search').val('').trigger('change');
    segment = $('#segment').val();
    param = '?segment='+segment;
    $table_data.bootstrapTable("refresh", { url: "<?php echo site_url('main/input_dashboard/load_data'); ?>"+param});
});

$("#btn_add_data").on("click", function(e){
    $( "tr" ).css( "background-color", "#fff" );
    $('.class-disabled').prop('disabled', false);
    $('#input_act').val('CREATE');
    segment = $('#segment').val();

    $('#input_tgl').val(getServerDate().slice(3, 10));
    $('#input_jenis_unit').val('1');
    $('#mst_unit_msu').val('').trigger('change');
    $('#input_ikm').val('');
    $('#input_mutu').val('');
    $('#input_kinerja').val('');
    $('#input_responden').val('');
    $('#input_persyaratan').val('');
    $('#input_prosedur').val('');
    $('#input_kecepatan').val('');
    $('#input_biaya').val('');
    $('#input_sesuaiproduk').val('');
    $('#input_kopetensi_plks').val('');
    $('#input_perilakuproduk').val('');
    $('#input_penanganan_saran').val('');
    $('#input_sarana_prasarana').val('');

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
});

var formatter_act = function(value,row,index){
    var btn_act = '';
    var allow_deleted = '';
    <?php if($detail_akses[0]['AKSES_INPUT'] == '1'){ ?>
        btn_act += '<div style="white-space: nowrap;">';
        btn_act += '<button type="button" class="btn btn-primary btn-xs btn_edit"><i class="fa fa-pencil"></i> EDIT</button> ';
        btn_act += '<button type="button" class="btn btn-danger btn-xs btn_delete"'+allow_deleted+'><i class="fa fa-times"></i> HAPUS</button>';
        btn_act += '</div>'
    <?php } ?>
    return btn_act;
}
var formatter_center = function(value,row,index){
    var btn_act = '';
        btn_act += '<div style="white-space: nowrap;">';
        btn_act += value;
        btn_act += '</div>'
    return btn_act;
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
    $( "tr" ).css( "background-color", "#fff" );
    $('#input_tgl').val(getServerDate().slice(3, 10)).prop('disabled',true);
    $('#input_jenis_unit').val('1').prop('disabled',true);
    $('#mst_unit_msu').val('').trigger('change').prop('disabled',true);

    $('#input_ikm').val('').prop('disabled',true);
    $('#input_mutu').val('').prop('disabled',true);
    $('#input_kinerja').val('').prop('disabled',true);
    $('#input_responden').val('').prop('disabled',true);
    $('#input_persyaratan').val('').prop('disabled',true);
    $('#input_prosedur').val('').prop('disabled',true);
    $('#input_kecepatan').val('').prop('disabled',true);
    $('#input_biaya').val('').prop('disabled',true);
    $('#input_sesuaiproduk').val('').prop('disabled',true);
    $('#input_kopetensi_plks').val('').prop('disabled',true);
    $('#input_perilakuproduk').val('').prop('disabled',true);
    $('#input_penanganan_saran').val('').prop('disabled',true);
    $('#input_sarana_prasarana').val('').prop('disabled',true);

    $('#btn_save_data').prop('disabled',true);
}

window.event_act = {
    'click .btn_verif':function(e, value, row, index){
        bootbox.confirm("Apakah yakin akan memverifikasi data ini?", function(result){
            if(result){
                segment = $('#segment').val();
                $.post("<?php echo site_url('main/input_dashboard/verif'); ?>",{id:row.ID, segment:segment},function(status){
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
        $( "tr" ).css( "background-color", "#fff" );
        $( "tr:eq( "+(index+1)+" )" ).css( "background-color", "#dddddd" );
        $('#loadingbar').modal('show');
        setTimeout(function(){
            $('#loadingbar').modal('hide');
            document.body.scrollTop = 150;
            document.documentElement.scrollTop = 150;
        }, 1500);

        $('#input_act').val('UPDATE');
        $('#input_id').val(row.ID);
        $('#input_tgl').val(row.TGL);

        $('#input_jenis_unit').val(row.JENIS_UNIT_KODE).trigger('change');
        setTimeout(() => {
            $('#mst_unit_msu').val(row.UNIT_KODE).trigger('change');
        }, "1000");

        $('#input_ikm').val(row.LHSP_NILAI_IKM_KUMULATIF);
        ubahFormNilaiMutuDanKinerja(row.LHSP_NILAI_IKM_KUMULATIF)

        
        // $('#input_mutu').val(row.LHSP_NILAI_MUTU);
        // $('#input_kinerja').val(row.LHSP_NILAI_KINERJA);
        $('#input_responden').val(row.LHSP_JML_RESPONDEN);
        $('#input_persyaratan').val(row.LHSP_NILAI_PERSYARATAN);
        $('#input_prosedur').val(row.LHSP_NILAI_PROSEDUR);
        $('#input_kecepatan').val(row.LHSP_NILAI_KECEPATAN);
        $('#input_biaya').val(row.LHSP_NILAI_BIAYA);
        $('#input_sesuaiproduk').val(row.LHSP_NILAI_SESUAI_PRODUK);
        $('#input_kopetensi_plks').val(row.LHSP_NILAI_KOMPETENSI_PLKS);
        $('#input_perilakuproduk').val(row.LHSP_NILAI_PERILAKU_PLKS);
        $('#input_penanganan_saran').val(row.LHSP_NILAI_PENANGANAN_SARAN);
        $('#input_sarana_prasarana').val(row.LHSP_NILAI_SARANA_PRASARANA);

        $('.class-disabled').prop("disabled", false);
        //$('#btn_reset_data').prop("disabled", false);
    },
    'click .btn_delete':function(e, value, row, index){
        bootbox.confirm("Apakah yakin akan menghapus data ini?", function(result){
            if(result){
                segment = $('#segment').val();
                $.post("<?php echo site_url('main/input_dashboard/delete'); ?>",{id:row.ID, segment:segment},function(status){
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

function msater_jenis(id_div = ''){
    var html = '<option value="">...</option>';
    if (typeof id_div != 'undefined' && id_div) { 
        var value = document.getElementById("jenis_search").value;
        var value_text = $('#jenis_search option:selected').text();
    }else{
        var value = document.getElementById("input_jenis_unit").value;
        var value_text = $('#jenis_search option:selected').text();
    }
    xhr_jenis_mst && xhr_jenis_mst.abort();
    xhr_jenis_mst = $.ajax({
        url:"<?php echo site_url('main/input_dashboard/mst_unit'); ?>",
        type:"post",
        dataType:"json",
        data: { jenis: value },
        beforeSend:function(){
            $('#loadingbar').modal('show');
        }
    })
    .done(function (response){
        $('#loadingbar').modal('hide');
        if(response.status){
            $.each(response.data, function (index, value) {
               html += '<option value="'+value.id+'">'+value.nama+'</option>';
            });
        }else{
            bootbox.alert(response.msg);
        }

        if (typeof id_div != 'undefined' && id_div) { 
            $('#'+id_div).html(html);
            $('#dtitle_mst_unit_search').html(value_text);
        }else{
            $('#mst_unit_msu').html(html);
            $('#dtitle_mst_unit_msu').html(value_text);
        }
    })
    .fail(function (jqXHR){
        $('#loadingbar').modal('hide');
    })
    .always(function (){
        if (typeof id_div != 'undefined' && id_div) { 
            // $('#'+id_div).select2({theme: "bootstrap", width: '100%'});
        }else{
            $('#mst_unit_msu').select2({theme: "bootstrap", width: '100%'});
        }
    });
}

function msater_print_jenis(){
    var html = '<option value="">...</option>';
    var value = document.getElementById("print_jenis_unit").value;
    var value_text = $('#print_jenis_unit option:selected').text();
    if (typeof value != 'undefined' && value) { 
        xhrp_jenis_mst && xhrp_jenis_mst.abort();
        xhrp_jenis_mst = $.ajax({
            url:"<?php echo site_url('main/input_dashboard/mst_unit'); ?>",
            type:"post",
            dataType:"json",
            data: { jenis: value },
            beforeSend:function(){
                $('#loadingbar').modal('show');
            }
        })
        .done(function (response){
            $('#loadingbar').modal('hide');
            if(response.status){
                $.each(response.data, function (index, value) {
                html += '<option value="'+value.id+'">'+value.nama+'</option>';
                });
            }else{
                bootbox.alert(response.msg);
            }

            if (typeof id_div != 'undefined' && id_div) { 
                $('#'+id_div).html(html);
                $('#dtitle_print_mst_unit_msu').html(value_text);
            }else{
                $('#print_mst_unit_msu').html(html);
                $('#dtitle_print_mst_unit_msu').html(value_text);
            }
        })
        .fail(function (jqXHR){
            $('#loadingbar').modal('hide');
        })
        .always(function (){
            if (typeof id_div != 'undefined' && id_div) { 
                // $('#'+id_div).select2({theme: "bootstrap", width: '100%'});
            }else{
                $('#print_mst_unit_msu').select2({theme: "bootstrap", width: '100%'});
            }
        });
    }
}

$(document).on('click', '#btn_print', function() {
    var jenis = document.getElementById("print_jenis_unit").value;
    var unit = document.getElementById("print_mst_unit_msu").value;
    if (typeof unit != 'undefined' && unit) {
        var urldownload = "<?php echo site_url('main/input_dashboard/print_barcode'); ?>" + '?jenis=' + $('#print_jenis_unit').val();
        urldownload += '&unit=' + $('#print_mst_unit_msu').val();
        var windowName = "Surat Perjanjian Utang";
        window.open(urldownload, windowName, "height=600,width=900");
    }else{
        bootbox.alert('Harus memilih unit atau instasi dahulu');
    }
});


</script>