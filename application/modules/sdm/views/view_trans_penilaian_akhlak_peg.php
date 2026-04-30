<style type="text/css">
  
  /* table penyakit kerja dan personal grooming */
  table#tblPenyakitKerja, table#tblPersonalGrooming{
    font-family: "Fraunces", serif;
    font-size: 125%;
    white-space: nowrap;
    margin: 0;
    border: none;
    border-collapse: separate;
    border-spacing: 0;
    table-layout: fixed;
    border: 1px solid #dddddd;
  }

  table#tblPenyakitKerja td,table#tblPersonalGrooming td,
  table#tblPenyakitKerja th, table#tblPersonalGrooming th {
    border: 1px solid #dddddd;
    padding: 0.5rem 1rem;
  }

  table#tblPenyakitKerja thead th, table#tblPersonalGrooming thead th {
    padding: 3px;
    position: sticky;
    top: 0;
    z-index: 1;
    width: 250px;
    background: white;
  }

  table#tblPenyakitKerja td, table#tblPersonalGrooming td{
    background: #fff;
    /* padding: 4px 5px; */
    text-align: center;
  }

  table#tblPenyakitKerja tbody th, table#tblPersonalGrooming tbody th {
    font-weight: 100;
    font-style: italic;
    text-align: left;
    position: relative;
  }

  /* table thead th:first-child{
  position: sticky;
  left: 0;
  z-index: 2;
  width: 450px;
} */

  table#tblPenyakitKerja thead th:first-child, table#tblPersonalGrooming thead th:first-child{
    position: sticky;
    left: 0;
    z-index: 2;
    width: 80px;
  }

  table#tblPenyakitKerja thead th:nth-child(2), table#tblPersonalGrooming thead th:nth-child(2) {
    position: sticky;
    left: 80px;
    z-index: 2;
    width: 450px;
  }

  table#tblPenyakitKerja tbody th:first-child, table#tblPersonalGrooming tbody th:first-child {
    position: sticky;
    left: 0;
    background: white;
    z-index: 1;
  }

  table#tblPenyakitKerja tbody th:nth-child(2), table#tblPersonalGrooming tbody th:nth-child(2) {
    position: sticky;
    left: 80px;
    background: white;
    z-index: 1;
  }


  table#tblPenyakitKerja tr th, table#tblPersonalGrooming tr th {
    text-align: center;
  }

  /* END table penyakit kerja dan personal grooming */

  table tr td.nowrap {
    white-space: nowrap;
  }
  table{
    border: 1px solid #dddddd;
  }

  table th{
    text-align: center;
    border: 1px solid #dddddd;
  }

  table td{
    border: 1px solid #dddddd;
  }

  table.dataTable thead th, table.dataTable thead td{
    border-bottom: 1px solid #dddddd;
  }

  .divTitleSection {
    background-color: #4A4A4A;
    color: #FFFFFF;
    margin: 0px 0px 10px 0px;
    text-align: left;
  }

  .divTitleSectionSmall {
    height: 32px; 
    padding-top: 5px; 
    padding-left: 6px;
    background-color: #000000;
    color: #FFFFFF;
    margin: 0px 0px 0px 0px;
    text-align: left;
  }

  .titleSection {
    display: inline-block;
    margin: 7px;
    padding: 0px;
    font-size: 12px;
  }

  .titleSectionSmall {
    display: inline-block;
    margin: 7px;
    padding: 0px;
    font-size: 12px;
  }

  #btnGroupAksi {
    height: 19px;
    font-size: 12px;
    padding-top: 0px;
    margin-top: -34px;
    margin-right: 7px;
    float: right;
    outline: 0 !important;
  }

  #btnGroupAksi2 {
    height: 19px;
    font-size: 12px;
    padding-top: 0px;
    margin-top: -34px;
    margin-right: 500px;
    float: right;
    outline: 0 !important;
  }

  #btnGroupAksi3{
    height: 19px;
    font-size: 12px;
    padding-top: 0px;
    margin-top: -34px;
    margin-right: 618px;
    float: right;
    outline: 0 !important;
  }

  .panel-heading-nav {
    border-bottom: 0;
    padding: 10px 0 0;
  }

  .panel-heading-nav .nav {
    padding-left: 10px;
    padding-right: 10px;
  }

  .panel-default>.panel-heading {
    background-color: #f5f5f5;
    border-color: #dddddd;
    color: #fff;
  }

  .fw-bold {
    font-weight: bold;
  }

  #wTablePenyakitKerja {
    margin-top: 20px;
  }

  #wTablePersonalGrooming {
    margin-top: 20px;
  }

  /*make textarea enable to sizing*/
  .boxsizingBorder {
      -webkit-box-sizing: border-box;
        -moz-box-sizing: border-box;
              box-sizing: border-box;
  }

  .float-right{
    float: right;
    margin-right: 5px;
  }
</style>

<!-- HTML to write -->
<!-- <a href="#" data-toggle="tooltip" title="Some tooltip text!">Hover over me</a> -->

<!-- Generated markup by the plugin -->
<!-- <div class="tooltip top" role="tooltip">
  <div class="tooltip-arrow"></div>
  <div class="tooltip-inner">
    Some tooltip text!
  </div>
</div> -->

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
  <div class="spinner"></div>
  <div class="div-notif">
    <span id="loading-notif" class="label label-important">Sedang melakukan proses, silakan tunggu.</span>
  </div>
</div>

<div style="margin-bottom: 10px;">
  <div class="row full-width">
    <div class="col-xs-12 subheader">
      <h3 class="panel-title"><span class="blinker"><?php echo $title ?></span></h3>
    </div>
  </div>
</div>

<div id="mdlInfoIndikatorPenilaianAkhlak" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #000000; color: #FFFFFF;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title text-center"><strong><span class="settingMasterTitle"></span>INFO INDIKATOR PENILAIAN</strong></h4>
      </div>
      <div class="modal-body">
					<div class="col-sm-12" id="file_indikator_penilaian_akhlak" style="margin-bottom: 10px;">
						
					</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">TUTUP</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div id="mdl_rtl_kasatker" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #000000; color: #FFFFFF;">
        <button style="color:#FFFFFF" type="button" class="close tutup_mdl_rtl_kasatker" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title text-center">RTL Kasatker <span id="w_mdl_title_rtl_kasatker" style="font-weight: bold;"></span></h4>
      </div>
      <div class="modal-body">
          <div id="w_check_filter_rtl_kasatker">
            <span style="margin-right: 20px;"><strong>RTL Kasatker&nbsp;&nbsp;:</strong></span>
            <label class="radio-inline">
              <input type="radio" name="filter_status_rtl_kasatker" value="semua" checked> Semua
            </label>
            <label class="radio-inline">
              <input type="radio" name="filter_status_rtl_kasatker" value="sudah"> Sudah Ada RTL
            </label>
            <!-- <label class="radio-inline">
              <input type="radio" name="filter_status_rtl" value="0"> Tidak Dinilai
            </label> -->
            <label class="radio-inline">
              <input type="radio" name="filter_status_rtl_kasatker" value="belum"> Belum Ada RTL
            </label>
          </div>
          <div id="w_check_filter_rtl_sdm" style="margin-bottom: 20px;">
            <span style="margin-right: 20px;"><strong>RTL SDM&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</strong></span>
            <label class="radio-inline">
              <input type="radio" name="filter_status_rtl_sdm" value="semua" checked> Semua
            </label>
            <label class="radio-inline">
              <input type="radio" name="filter_status_rtl_sdm" value="sudah"> Sudah Ada RTL
            </label>
            <!-- <label class="radio-inline">
              <input type="radio" name="filter_status_rtl" value="0"> Tidak Dinilai
            </label> -->
            <label class="radio-inline">
              <input type="radio" name="filter_status_rtl_sdm" value="belum"> Belum Ada RTL
            </label>
          </div>
          <div class="divTitleSectionSmall">
            <h4 class="titleSectionSmall"><strong>Tabel RTL Kasatker</strong></h4>
            <div class="btn-group btn-group-xs float-right" role="group" aria-label="...">
            <button class="btn btn-warning" id="btn_ubah_rtl_kasatker"><span class="glyphicon glyphicon-edit"></span> Ubah</button>
            <button class="btn btn-success" id="btn_simpan_rtl_kasatker" disabled><span class="glyphicon glyphicon-floppy-disk"></span> Simpan</button>
            <button class="btn btn-danger" id="btn_batal_rtl_kasatker" disabled><span class="glyphicon glyphicon-remove-sign"></span> Batal</button>
            <button class="btn btn-info" id="btn_refresh_rtl_kasatker"><span class="glyphicon glyphicon-refresh"></span> Refresh</button>
            </div>
          </div>
					<div style="margin-bottom: 10px;">
            <table id="tbl_rtl_kasatker" class="table" style="margin-top:0px; width: 100%;"></table>
					</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default tutup_mdl_rtl_kasatker">TUTUP</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div style="margin-bottom: 30px;">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12">
        <h4 style="font-size: 12px;"><strong>DATA PEGAWAI</strong></h4>
        <hr />
      </div>
    </div>
    <div class="row">
      <div class="col-lg-8 col-md-8 col-sm-8">
        <form class="form-horizontal" id="frm_data_pegawai">
          <div class="form-group">
            <label for="nama_pegawai" class="col-sm-2 control-label">Nama</label>
            <div class="col-sm-4">
              <input type="text" class="form-control input-sm" id="nama_pegawai" name="nama_pegawai">
            </div>
            <label for="jabatan_pegawai" class="col-sm-2 control-label">Jabatan</label>
            <div class="col-sm-4">
              <input type="text" class="form-control input-sm" id="jabatan_pegawai" name="jabatan_pegawai">
            </div>
          </div>
          <div class="form-group">
            <label for="nip_pegawai" class="col-sm-2 control-label">NIP</label>
            <div class="col-sm-4">
              <input type="text" class="form-control input-sm" id="nip_pegawai" name="nip_pegawai">
            </div>
            <label for="unit_kerja" class="col-sm-2 control-label">Unit Kerja</label>
            <div class="col-sm-4">
              <input type="text" class="form-control input-sm" id="unit_kerja" name="unit_kerja">
            </div>
          </div>
        </form>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-4">
        <blockquote>
          <p>Kepala Unit : <span id="wKepalaUnit"></span></p>
        </blockquote>
      </div>
    </div>
    <div class="row">
      <div class="col-sm-12" style="margin-top:10px;">
        <div class="divTitleSection">
          <h4 class="titleSection"><strong>PENILAIAN AKHLAK PEGAWAI</strong></h4>
        </div>
        <div class="divTitleSection" style="height: 47px;margin-top: -9px; padding-top: 5px; padding-left: 6px;">
          <span>
            <form class="form-inline">
              <div class="form-group">
                <label class="sr-only" for="bulan_penilaian"></label>
                <div class="input-group">
                  <div class="input-group-addon">Bulan</div>
                  <select type="text" class="form-control" id="bulan_penilaian" name="bulan_penilaian">
                    <option value=""></option>
                    <?php
                    foreach ($arr_bulan as $key => $value) {
                      $selected = '';
                      if ($key == $bulan_active) {
                        $selected = 'selected';
                      }
                      echo '<option value="' . $key . '" ' . $selected . '>' . $value . '</option>';
                    }
                    ?>
                  </select>
                </div>

                <label class="sr-only" for="tahun_penilaian"></label>
                <div class="input-group">
                  <div class="input-group-addon">Tahun</div>
                  <select type="text" class="form-control" id="tahun_penilaian" name="tahun_penilaian">
                    <option value=""></option>
                    <?php
                    $tahun_active_penilaian = date('Y');
                    for ($i = $tahun_active_penilaian; $i > ($tahun_active_penilaian - 7); $i--) {
                      $selected = '';
                      if ($i == $tahun_active) {
                        $selected = 'selected';
                      }
                      echo '<option value="' . $i . '" ' . $selected . '>' . $i . '</option>';
                    }
                    ?>
                  </select>
                </div>
              </div>
            </form>
          </span>
          <div class="btn-group" id="btnGroupAksi3" role="group" aria-label="...">
            <!-- <button class="btn btn-primary" id="btn_rtl_kasatker"> RTL Kasatker  &nbsp;<span class="badge" id="w_jumlah_belum_rtl">0</span></button> -->
            <button class="btn btn-primary" id="info_indikator_penilaian_akhlak"><span class="glyphicon glyphicon-info-sign"></span> Indikator  &nbsp;</button>
          </div>
          <div class="btn-group" id="btnGroupAksi2" role="group" aria-label="...">
            <!-- <button class="btn btn-primary" id="btn_rtl_kasatker"> RTL Kasatker  &nbsp;<span class="badge" id="w_jumlah_belum_rtl">0</span></button> -->
            <button class="btn btn-primary" id="btn_rtl_kasatker"> RTL Kasatker  &nbsp;</button>
          </div>
          <div class="btn-group" id="btnGroupAksi" role="group" aria-label="...">
            <button class="btn btn-warning" id="btn_ubah"><span class="glyphicon glyphicon-edit"></span> Ubah</button>
            <button class="btn btn-success" id="btn_simpan" disabled><span class="glyphicon glyphicon-floppy-disk"></span> Simpan</button>
            <button class="btn btn-danger" id="btn_batal" disabled><span class="glyphicon glyphicon-remove-sign"></span> Batal</button>
            <button class="btn btn-primary" id="btn_cetak_pdf"><span class="glyphicon glyphicon-print"></span> Pdf</button>
            <button class="btn btn-primary" id="btn_cetak_pdf_all"><span class="glyphicon glyphicon-print"></span> Pdf All</button>
            <button class="btn btn-info" id="btn_refresh"><span class="glyphicon glyphicon-refresh"></span> Refresh</button>
          </div>
        </div>

        <!-- <table id="tblSetMstIktRs" class="table table-responsive" style="width: 100%;"></table> -->
      </div>
      <div class="col-sm-12">


        <div class="panel panel-default" style="max-height: 623px;">
          <div class="panel-heading panel-heading-nav">
            <ul id="tab_penilaian" class="nav nav-tabs">
              <li role="presentation" class="active">
                <a href="#tab_penyakit_kerja" aria-controls="tab_penyakit_kerja" role="tab" data-toggle="tab">Penyakit Kerja</a>
              </li>
              <li role="presentation">
                <a href="#tab_personal_grooming" aria-controls="tab_personal_grooming" role="tab" data-toggle="tab">Personal Grooming</a>
              </li>
            </ul>
          </div>
          <div class="panel-body">
            <div class="tab-content">
              <div role="tabpanel" class="tab-pane fade in active" id="tab_penyakit_kerja">
                <div id="w_check_all_penyakit_kerja" style="display: inline-block;">
                  <span style="margin-right: 20px;"><strong>SET SEMUA PILIHAN : </strong></span>
                  <label class="radio-inline">
                    <input type="radio" name="check_all_penyakit_kerja" value="1" disabled> Ya
                  </label>
                  <label class="radio-inline">
                    <input type="radio" name="check_all_penyakit_kerja" value="2" disabled> Tidak
                  </label>
                  <!-- <label class="radio-inline">
                    <input type="radio" name="check_all_penyakit_kerja" value="0" disabled> Tidak Dinilai
                  </label> -->
                  <label class="radio-inline">
                    <input type="radio" name="check_all_penyakit_kerja" value="clear" disabled> Clear All
                  </label>
                </div>
                <div id="wTablePenyakitKerja">

                </div>
              </div>
              <div role="tabpanel" class="tab-pane fade" id="tab_personal_grooming">
                <div id="w_check_all_personal_grooming" style="display: inline-block;">
                  <div id="w_check_all_personal_grooming">
                    <span style="margin-right: 20px;"><strong>SET SEMUA PILIHAN : </strong></span>
                    <label class="radio-inline">
                      <input type="radio" name="check_all_personal_grooming" value="1" disabled> Ya
                    </label>
                    <label class="radio-inline">
                      <input type="radio" name="check_all_personal_grooming" value="2" disabled> Tidak
                    </label>
                    <!-- <label class="radio-inline">
                      <input type="radio" name="check_all_personal_grooming" value="0" disabled> Tidak Dinilai
                    </label> -->
                    <label class="radio-inline">
                      <input type="radio" name="check_all_personal_grooming" value="clear" disabled> Clear All
                    </label>
                  </div>
                </div>
                <div id="wTablePersonalGrooming">

                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/global/global-function.js"></script>
<script type="text/javascript">
  var bulan_active = '<?php echo $bulan_active; ?>';
  var tahun_active = '<?php echo $tahun_active; ?>';
  var list_chk_penyakit_kerja = [];
  var list_chk_personal_grooming = [];
  var tbl_rtl_kasatker = '';
  var is_rtl_sdm = <?php echo $is_rtl_sdm?'1':'0'; ?>
  
  $(document).ready(function(){
    loadInfoPegawai();
    loadPenyakitKerja(bulan_active, tahun_active);
    loadPersonalGrooming(bulan_active, tahun_active);

    $('#bulan_penilaian').on('change', function(e) {
      let bulan = $('#bulan_penilaian').val();
      let tahun = $('#tahun_penilaian').val();

      loadPenyakitKerja(bulan, tahun);
      loadPersonalGrooming(bulan, tahun);
    });

    $('#tahun_penilaian').on('change', function(e) {
      let bulan = $('#bulan_penilaian').val();
      let tahun = $('#tahun_penilaian').val();

      loadPenyakitKerja(bulan, tahun);
      loadPersonalGrooming(bulan, tahun);
    });

    $(document).on('click', '#btn_ubah', function(e) {
      e.preventDefault();
      $('#btn_ubah').prop('disabled', true);
      $('#btn_simpan').prop('disabled', false);
      $('#btn_batal').prop('disabled', false);

      let tab_id = $('div.panel-body div.tab-content div.tab-pane.active').prop('id');
      if (tab_id == 'tab_penyakit_kerja') {
        enableChkSetSemuaPenyakitKerja();
        enableChkPenyakitKerja();
        enableRadioPenyakitKerja();
      } else if (tab_id == 'tab_personal_grooming') {
        enableChkSetSemuaPersonalGrooming();
        enableChkPersonalGrooming();
        enableRadioPersonalGrooming();
      }
    });

    $(document).on('click', '#btn_batal', function(e) {
      e.preventDefault();
      $('#btn_simpan').prop('disabled', true);
      $('#btn_batal').prop('disabled', true);

      $('#btn_ubah').prop('disabled', false);

      let bulan = $('#bulan_penilaian').val();
      let tahun = $('#tahun_penilaian').val();

      // loadDataPenilaian(bulan, tahun);

      let tab_id = $('div.panel-body div.tab-content div.tab-pane.active').prop('id');
      if (tab_id == 'tab_penyakit_kerja') {
        disableClearChkSetSemuaPenyakitKerja();
        list_chk_penyakit_kerja = [];
      } else if (tab_id == 'tab_personal_grooming') {
        disableClearChkSetSemuaPersonalGrooming();
        list_chk_personal_grooming = [];
      }
      loadPenyakitKerja(bulan, tahun);
      loadPersonalGrooming(bulan, tahun);
    });

    $(document).on('click', '#btn_simpan', function(e) {
      let tab_id = $('div.panel-body div.tab-content div.tab-pane.active').prop('id');
      let url = '';
      let form = '';
      let data = '';

      console.log(list_chk_penyakit_kerja);
      console.log(list_chk_personal_grooming);

      if (tab_id == 'tab_penyakit_kerja') {
        // var formData = $('#frmPenilaianPenyakitKerja').serializeArray();
        form = $('#frmPenilaianPenyakitKerja')[0];
        data = new FormData(form);
        data.append("kategori", '01');
        
        url = 'sdm/trans_penilaian_akhlak_peg/simpanPenilaianPenyakitKerja';
        
      } else if (tab_id == 'tab_personal_grooming') {
        form = $('#frmPenilaianPersonalGrooming')[0];
        data = new FormData(form);
        data.append("kategori", '02');

        url = 'sdm/trans_penilaian_akhlak_peg/simpanPenilaianPersonalGrooming';
        
      }

      if (tab_id == 'tab_penyakit_kerja' || tab_id == 'tab_personal_grooming') {
        $('#loading').modal('show');

        let bulan = $('#bulan_penilaian').val();
        let tahun = $('#tahun_penilaian').val();

        data.append("bulan", bulan);
        data.append("tahun", tahun);

        // formData.push({ name: "bulan", value: bulan });
        // formData.push({ name: "tahun", value: tahun });

        // console.log(formData);

        $.ajax({
          url: '<?php echo site_url() ?>/' + url,
          type: 'post',
          dataType: 'json',
          data: data,
          // data: {data:JSON.stringify(formData)},
          processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
          contentType: false,
          cache: false,
          beforeSend: function(jqXHR) {},
          success: function(response) {
            if (response.status) {
              $('#btn_batal').click();
            }
            $('#loading').modal('hide');
            bootbox.alert(response.msg);
          },
          error: function(jqXHR) {
            bootbox.alert('Data belum berhasil disimpan.');
          },
          complete: function(jqXHR) {
            $('#loading').modal('hide');
          }
        });

      }

    });

    $(document).on('click', '#btn_refresh', function(e) {
      e.preventDefault();

      $('#bulan_penilaian').val(bulan_active);
      $('#tahun_penilaian').val(tahun_active);

      loadPenyakitKerja(bulan_active, tahun_active);
      loadPersonalGrooming(bulan_active, tahun_active);

      initBtnToolbar();
    });

    var is_show_executed = false;
    $('#tab_penilaian').on('shown.bs.tab', function(e) {
      if (is_show_executed == true) {
        is_show_executed = false;
      } else {
        let is_ubah = $('#btn_ubah').prop('disabled') ? true : false;
        // console.log(is_ubah);
        if (is_ubah) {
          bootbox.confirm("Anda belum simpan perubahan anda. Perubahan anda tidak akan tersimpan. Apakah yakin akan pindah tabs", function(result) {
            // console.log(result);
            if (result == true) {
              $('#btn_ubah').prop('disabled', false);
              $('#btn_batal').prop('disabled', true);
              $('#btn_simpan').prop('disabled', true);
              is_show_executed = true;
              let bulan = $('#bulan_penilaian').val();
              let tahun = $('#tahun_penilaian').val();
              let tab_id = $('div.panel-body div.tab-content div.tab-pane.active').prop('id');
              loadPenyakitKerja(bulan, tahun);
              loadPersonalGrooming(bulan, tahun);
              $(e.target).tab('show');
            } else {
              is_show_executed = true;
              $(e.relatedTarget).tab('show');
            }
          });
        }
      }
    });

    $('input[type="radio"][name="check_all_penyakit_kerja"]').on('change', function() {
      let value = $('input[type="radio"][name="check_all_penyakit_kerja"]:checked').val();
      let is_ubah = $('#btn_ubah').prop('disabled') ? true : false;

      if (is_ubah) {
        if (value == 'clear') {
          $('table#tblPenyakitKerja tbody tr').each(function(i) {
            $('td', this).each(function(ii) {
              $(this).find('input[type="radio"]').prop('checked', false);
            });
          });
        } else {
          $('table#tblPenyakitKerja tbody tr').each(function(i) {
            $('td', this).each(function(ii) {
              $(this).find('input[type="radio"][value="' + value + '"]').prop('checked', true);
            });

          });
          // $( 'table#tblPenyakitKerja tbody tr td label.radio-inline input[type="radio"][name="penilaian"][value="'+value+'"]').prop('checked', true);
        }
      }
    });

    $('input[type="radio"][name="check_all_personal_grooming"]').on('change', function() {
      let value = $('input[type="radio"][name="check_all_personal_grooming"]:checked').val();
      let is_ubah = $('#btn_ubah').prop('disabled') ? true : false;

      if (is_ubah) {
        if (value == 'clear') {
          $('table#tblPersonalGrooming tbody tr').each(function(i) {
            $('td', this).each(function(ii) {
              $(this).find('input[type="radio"]').prop('checked', false);
            });
          });
        } else {
          $('table#tblPersonalGrooming tbody tr').each(function(i) {
            $('td', this).each(function(ii) {
              $(this).find('input[type="radio"][value="' + value + '"]').prop('checked', true);
            });

          });
        }
      }
    });


    // $('#tab_penilaian a').click(function (e) {
    //   e.preventDefault();

    //   let id_anchor = $(this).prop('aria-controls');

    //   console.log(id_anchor);

    //   let is_ubah = $('#btn_ubah').prop('disabled')?true:false;
    //   console.log(is_ubah);
    //   if(is_ubah){
    //     bootbox.confirm("Anda belum simpan perubahan anda. Perubahan anda tidak akan tersimpan. Apakah yakin akan pindah tabs", function(result){
    //       console.log(result);
    //       if (result == true) {
    //         $(e.target).tab('show')
    //       }
    //       else{
    //         $(e.relatedTarget).tab('show');
    //       } 
    //     });
    //   }

    // });

    $(document).on('click', '#btn_cetak_pdf', function() {
      let tab_id = $('div.panel-body div.tab-content div.tab-pane.active').prop('id');

      let bulan = $('#bulan_penilaian').val();
      let tahun = $('#tahun_penilaian').val();

      var urldownload = "<?php echo site_url('sdm/trans_penilaian_akhlak_peg/export_pdf') ?>" + "?tab=" + tab_id + "&bulan=" + bulan + "&tahun=" + tahun;
      console.log(urldownload);
      window.open(urldownload, '_blank').focus();

      // $.ajax({
      //   url: '<?php echo site_url('sdm/trans_penilaian_akhlak_peg/export_pdf') ?>'+'?tab='+tab_id+'&bulan='+bulan+'&tahun='+tahun,
      //   type: 'get',
      //   dataType: 'json',
      //   beforeSend: function (jqXHR) {
      //     showLoadingNotification('Sedang menyimpan data. Mohon tunggu.');
      //   },
      //   success: function(response) {
      //     if(response.status){
      //       $('#btn_batal').click();
      //     }
      //     hideLoadingNotification();
      //     bootbox.alert(response.msg);
      //   },
      //   error: function (jqXHR) {
      //     bootbox.alert('Data belum berhasil disimpan.');
      //   },
      //   complete: function (jqXHR) {
      //     hideLoadingNotification();
      //   }
      // });
    });

    $(document).on('click', '#btn_cetak_pdf_all', function() {
      let tab_id = $('div.panel-body div.tab-content div.tab-pane.active').prop('id');

      let bulan = $('#bulan_penilaian').val();
      let tahun = $('#tahun_penilaian').val();

      var urldownload = "<?php echo site_url('sdm/trans_penilaian_akhlak_peg/export_pdf_all') ?>" + "?tab=" + tab_id + "&bulan=" + bulan + "&tahun=" + tahun;
      console.log(urldownload);
      window.open(urldownload, '_blank').focus();

      // $.ajax({
      //   url: '<?php echo site_url('sdm/trans_penilaian_akhlak_peg/export_pdf') ?>'+'?tab='+tab_id+'&bulan='+bulan+'&tahun='+tahun,
      //   type: 'get',
      //   dataType: 'json',
      //   beforeSend: function (jqXHR) {
      //     showLoadingNotification('Sedang menyimpan data. Mohon tunggu.');
      //   },
      //   success: function(response) {
      //     if(response.status){
      //       $('#btn_batal').click();
      //     }
      //     hideLoadingNotification();
      //     bootbox.alert(response.msg);
      //   },
      //   error: function (jqXHR) {
      //     bootbox.alert('Data belum berhasil disimpan.');
      //   },
      //   complete: function (jqXHR) {
      //     hideLoadingNotification();
      //   }
      // });
    });

    $(document).on('change', '#headerChkPenyakitKerja', function(e) {
      list_chk_penyakit_kerja = [];
      if ($(this).is(':checked')) {
        $("#tblPenyakitKerja tbody tr").each(function(index) {
          var isDisabled = $(this).find("th:eq(0) > input[type='checkbox']").is(':disabled');
          console.log(isDisabled);
          if (!isDisabled) {
            let idChkBox = $(this).find("th:eq(0) > input[type='checkbox']").data('id');
            if (idChkBox != null && typeof(idChkBox) != 'undefined') {
              list_chk_penyakit_kerja.push(idChkBox);
            }
            $(this).find("th:eq(0) > input[type='checkbox']").prop("checked", true);
          }
        });
      } else {
        $("#tblPenyakitKerja tbody tr").each(function(index) {
          $(this).find("th:eq(0) > input[type='checkbox']").prop("checked", false);
        });
      }

      console.log(list_chk_penyakit_kerja);
    });

    $(document).on('change', '#headerChkPersonalGrooming', function(e) {
      list_chk_personal_grooming = [];
      if ($(this).is(':checked')) {
        $("#tblPersonalGrooming tbody tr").each(function(index) {
          var isDisabled = $(this).find("th:eq(0) > input[type='checkbox']").is(':disabled');
          if (!isDisabled) {
            let idChkBox = $(this).find("th:eq(0) > input[type='checkbox']").data('id');
            if (idChkBox != null && typeof(idChkBox) != 'undefined') {
              list_chk_personal_grooming.push(idChkBox);
            }
            $(this).find("th:eq(0) > input[type='checkbox']").prop("checked", true);
          }
        });
      } else {
        $("#tblPersonalGrooming tbody tr").each(function(index) {
          $(this).find("th:eq(0) > input[type='checkbox']").prop("checked", false);
        });
      }
    });

    $(document).on('click', '#btn_verif_penyakit_kerja', function(e) {
      e.preventDefault();
      $.ajax({
        url: '<?php echo site_url('sdm/trans_penilaian_akhlak_peg/verif'); ?>/',
        type: 'post',
        dataType: 'json',
        data: {
          bulan:$('#bulan_penilaian').val(),
          tahun:$('#tahun_penilaian').val(),
          list_chk_penyakit_kerja : list_chk_penyakit_kerja
        },
        beforeSend: function(jqXHR) {
          $('#loading').modal('show');
        },
        success: function(response) {
          if (response.status) {
            $('#btn_batal').click();
          }
          $('#loading').modal('hide');
          bootbox.alert(response.msg);
        },
        error: function(jqXHR) {
          bootbox.alert('Data belum berhasil disimpan.');
        },
        complete: function(jqXHR) {
          $('#loading').modal('hide');
        }
      });
    });

    $(document).on('click', '#btn_verif_personal_grooming', function(e) {
      e.preventDefault();
      
    });

    $(document).on('click', '#btn_rtl_kasatker', function(e) {
      e.preventDefault();
      let bulan_text = $( "#bulan_penilaian option:selected" ).text();
      let tahun = $( "#tahun_penilaian option:selected" ).text();
      $('#w_mdl_title_rtl_kasatker').text(bulan_text+' '+tahun);

      $('input[type="radio"][name="filter_status_rtl_kasatker"][value="semua"]').prop('checked', true);
      $('input[type="radio"][name="filter_status_rtl_sdm"][value="semua"]').prop('checked', true);
      
      $('#mdl_rtl_kasatker').modal('show');

      tbl_rtl_kasatker.columns.adjust().draw();
      loadDataRtlKasatker();

      $("#btn_ubah_rtl_kasatker").prop('disabled',false);
      $("#btn_simpan_rtl_kasatker").prop('disabled',true);
      $("#btn_batal_rtl_kasatker").prop('disabled',true);
    });

    $('#mdl_rtl_kasatker').on('shown.bs.modal', function (e) {
      // tbl_rtl_kasatker.columns.adjust().draw();
      // loadDataRtlKasatker();
      // console.log('hey shown');
    });

    // $('#mdl_rtl_kasatker').on('hidden.bs.modal', function (e) {
      

    //   console.log('hey hide');
    // });

    initTblRtlKasatker({});

    $('input[type="radio"][name="filter_status_rtl_kasatker"]').on('change', function() {
      // let value = $('input[type="radio"][name="filter_status_rtl_kasatker"]:checked').val();
      loadDataRtlKasatker();
    });

    $('input[type="radio"][name="filter_status_rtl_sdm"]').on('change', function() {
      // let value = $('input[type="radio"][name="filter_status_rtl_sdm"]:checked').val();
      loadDataRtlKasatker();
    });

    $('.tutup_mdl_rtl_kasatker').on('click', function(e) {
      e.preventDefault();
      $('#mdl_rtl_kasatker').modal('hide');
    });

    $('#btn_ubah_rtl_kasatker').on('click', function(e) {

      e.preventDefault();
      if(is_rtl_sdm == '1'){
        $("table#tbl_rtl_kasatker textarea.rtlSdm").prop('disabled', false);
      }
      else if(is_rtl_sdm == '0'){
        $("table#tbl_rtl_kasatker textarea.rtlKasatker").not(".notEditable").prop('disabled', false);
      }
      else{

      }

      $("#btn_ubah_rtl_kasatker").prop('disabled',true);
      $("#btn_simpan_rtl_kasatker").prop('disabled',false);
      $("#btn_batal_rtl_kasatker").prop('disabled',false);
    });

    $('#btn_batal_rtl_kasatker').on('click', function(e) {
      e.preventDefault();
      loadDataRtlKasatker();

      initBtnToolbarRtl();

    });

    $('#btn_refresh_rtl_kasatker').on('click', function(e) {
      e.preventDefault();
      loadDataRtlKasatker();
    });

    $('#btn_simpan_rtl_kasatker').on('click', function(e) {
      e.preventDefault();

      var arrRtlKasatker = [];
      arrRtlKasatker['id'] = [];
      arrRtlKasatker['rtl'] = [];

      var arrRtlSdm = [];
      arrRtlSdm['id'] = [];
      arrRtlSdm['rtl'] = [];

      $("#tbl_rtl_kasatker tr").each(function(index) {
        if(index != 0){
          if(is_rtl_sdm == '0'){
            let isDisabled = $(this).find("td:eq(2) > textarea").is(':disabled');

            if(!isDisabled){
              let data_rtl = tbl_rtl_kasatker.row($(this)).data();
              arrRtlKasatker['id'].push(data_rtl.TPAP_ID);
              arrRtlKasatker['rtl'].push($(this).find("td:eq(2) > textarea").val());
            }
            // console.log(data_rtl);
            // $(this).find("td:eq(2) > textarea").prop('disabled', false);
          }
          else if(is_rtl_sdm =='1'){
            let isDisabled = $(this).find("td:eq(3) > textarea").is(':disabled');
            if(!isDisabled){
              let data_rtl = tbl_rtl_kasatker.row($(this)).data();
              arrRtlSdm['id'].push(data_rtl.TPAP_ID);
              arrRtlSdm['rtl'].push($(this).find("td:eq(3) > textarea").val());
            }
          }
        }
      });

      console.log(arrRtlSdm);

      var paramToSimpan = {};
      paramToSimpan = {
        'id':arrRtlKasatker['id'],
        'rtl':arrRtlKasatker['rtl'],
        'id_sdm':arrRtlSdm['id'],
        'rtl_sdm':arrRtlSdm['rtl']
      };

      // var paramToSimpanRtlSdm = {};
      // paramToSimpanRtlSdm = {
      //   'id':arrRtlSdm['id'],
      //   'rtl':arrRtlSdm['rtl']
      // };

      $.ajax({
        url: '<?php echo site_url('sdm/trans_penilaian_akhlak_peg/simpanRtlKasatker') ?>',
        type: 'post',
        dataType: 'json',
        data: {
          data_rtl:paramToSimpan
        },
        beforeSend: function (xhr) {
          $('#loading').modal('show');
        },
        success: function (response) {	
          loadDataRtlKasatker();
          initBtnToolbarRtl();
        },
        error: function (xhr) {
          bootbox.alert('Terjadi error saat melakukan proses simpan.');
        },
        complete: function (jqXHR) {
          $('#loading').modal('hide');
        }
      });
    });

    $('#info_indikator_penilaian_akhlak').on('click', function(e) {
      e.preventDefault();
      infoIndikatorPenilaianAkhlak();
    });

  });

  function infoIndikatorPenilaianAkhlak() {
    $('#file_indikator_penilaian_akhlak').empty();
    var iframe = '<iframe src="<?php echo site_url('sdm/trans_penilaian_akhlak_peg/infoIndikatorPenilaianAkhlak'); ?>" frameborder="0" width="100%" height="500px"></iframe>';
    $('#file_indikator_penilaian_akhlak').html(iframe);

    $('#mdlInfoIndikatorPenilaianAkhlak').modal('show');
  }

  function loadDataRtlKasatker() {
    let bulan = $('#bulan_penilaian').val();
    let tahun = $('#tahun_penilaian').val();
    let status_rtl_kasatker = $('input[type="radio"][name="filter_status_rtl_kasatker"]:checked').val();
    let status_rtl_sdm = $('input[type="radio"][name="filter_status_rtl_sdm"]:checked').val();

    $.ajax({
      url: '<?php echo site_url('sdm/trans_penilaian_akhlak_peg/getRtlKasatker'); ?>',
      type: 'post',
      dataType: 'json',
      data: {
        bulan : bulan,
        tahun : tahun,
        status_rtl_kasatker : status_rtl_kasatker,
        status_rtl_sdm : status_rtl_sdm
      },
      beforeSend: function() {
        // $('#loading').modal('show');
        // $('#loading').show();
      },
      success: function(response, textStatus, jqXHR) {
        tbl_rtl_kasatker.clear().draw();
        tbl_rtl_kasatker.rows.add(response.data).draw();
        // if(!response.status){

        // }
      },
      error: function(jqXHR) {
        bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
      },
      complete: function(jqXHR) {
        // $('#loading').modal('hide');
        // $('#loading').hide();
      }
    });
  }

  // ajax: {
	// 		    url: '<?php echo site_url('sdm/trans_penilaian_akhlak_peg/getRtlKasatker'); ?>',
	// 		    type: 'post',
	// 		    dataType: 'json',
	// 		    data: {
	// 		    	bulan : $('#bulan_penilaian').val(),
	// 		    	tahun: $('#tahun_penilaian').val()
	// 		    },
	// 		    error: function (jqXHR, textStatus, errorThrown) {

	// 		    }
	// 		},

  function initTblRtlKasatker(dataSet) {
    tbl_rtl_kasatker = $('#tbl_rtl_kasatker').DataTable({
			scrollY: "460px",
			scrollX: "700px",
			bSort:false,
			// scrollCollapse: true,
			paging: false,
      pageLength: 15,
			dom: 't',
      data: dataSet,
			columns: [
				{data: "NAMA_PEGAWAI", title: "NAMA"},
        {data: "JENIS_DAN_STATUS_PENILAIAN", title: "JENIS DAN STATUS PENILAIAN"},
        // {
				// 	data: null,
				// 	title: 'JENIS DAN STATUS PENILAIAN',
				// 	className: '',
				// 	render: function (data, type, full, meta) {
        //       let status_penilaian_text = '-';
        //       if(data.STATUS_PENILAIAN == '1'){
        //         status_penilaian_text = 'Ya';
        //       }
        //       else if(data.STATUS_PENILAIAN == '2'){
        //         status_penilaian_text = 'Tidak';
        //       }
        //       else if(data.STATUS_PENILAIAN == '0'){
        //         status_penilaian_text = 'Tidak Dinilai';
        //       }
				// 	    let input_elem = data.JENIS_TEXT+' ('+status_penilaian_text+')'; 
        //       '<textarea class="form-control" rows="3" readonly>'+data.RTL_KASATKER+'</textarea>';

				// 	    return input_elem;
				// 	}
				// },
				{
					data: null,
					title: 'RTL KASATKER',
					className: '',
					render: function (data, type, full, meta) {
              let rtl_kasatker = '';
              let additional_class = '';

              if(data.RTL_KASATKER != null && data.RTL_KASATKER != ''){
                rtl_kasatker = data.RTL_KASATKER;
              }
              if(data.RTL_SDM != null && data.RTL_SDM != ''){
                additional_class = ' notEditable';
              }
					    let input_elem = '<textarea class="form-control boxsizingBorder rtlKasatker'+additional_class+'" style="width:100%;" rows="3" disabled>'+rtl_kasatker+'</textarea>';

					    return input_elem;
					}
				},
        {
					data: null,
					title: 'RTL SDM',
					className: '',
					render: function (data, type, full, meta) {
              let rtl_sdm = '';
              if(data.RTL_SDM != null && data.RTL_SDM != ''){
                rtl_sdm = data.RTL_SDM;
              }
					    let input_elem = '<textarea class="form-control boxsizingBorder rtlSdm" style="width:100%;" rows="3" disabled>'+rtl_sdm+'</textarea>';

					    return input_elem;
					}
				}
			],
			// responsive: {
			//     details: {
			// 		display: $.fn.dataTable.Responsive.display.childRowImmediate,
			// 			//type: ''
			//     }
			// },
			rowCallback: function (row, data) {
			    $(row).attr('id', data.ID);
			}
		});
  }

  function initBtnToolbar() {
    $('#btn_ubah').prop('disabled', false);
    $('#btn_batal').prop('disabled', true);
    $('#btn_simpan').prop('disabled', true);
  }

  function initBtnToolbarRtl() {
    $("#btn_ubah_rtl_kasatker").prop('disabled',false);
    $("#btn_simpan_rtl_kasatker").prop('disabled',true);
    $("#btn_batal_rtl_kasatker").prop('disabled',true);
  }

  function disableRadioPenyakitKerja() {
    $('#tblPenyakitKerja tbody tr td input[type="radio"]').prop('disabled', true);
  }

  function disableRadioPersonalGrooming() {
    $('#tblPersonalGrooming tbody tr td input[type="radio"]').prop('disabled', true);
  }

  function disableClearChkSetSemuaPenyakitKerja() {
    $('#w_check_all_penyakit_kerja input[type="radio"]').prop('checked', false);
    $('#w_check_all_penyakit_kerja input[type="radio"]').prop('disabled', true);
  }

  function disableClearChkSetSemuaPersonalGrooming() {
    $('#w_check_all_personal_grooming input[type="radio"]').prop('checked', false);
    $('#w_check_all_personal_grooming input[type="radio"]').prop('disabled', true);
  }

  function enableChkSetSemuaPenyakitKerja() {
    $('#w_check_all_penyakit_kerja input[type="radio"]').prop('disabled', false);
  }

  function enableChkSetSemuaPersonalGrooming() {
    $('#w_check_all_personal_grooming input[type="radio"]').prop('disabled', false);
  }

  function enableChkPenyakitKerja() {
    $('#tblPenyakitKerja thead tr th input[type="checkbox"][id="headerChkPenyakitKerja"]').prop('disabled', false);
    $('#tblPenyakitKerja tbody tr th input[type="checkbox"][class="chkPenyakitKerja"]').prop('disabled', false);
  }

  function enableChkPersonalGrooming() {
    $('#tblPersonalGrooming thead tr th input[type="checkbox"][id="headerChkPersonalGrooming"]').prop('disabled', false);
    $('#tblPersonalGrooming tbody tr th input[type="checkbox"][class="chkPersonalGrooming"]').prop('disabled', false);
  }

  function enableRadioPenyakitKerja() {
    $('#tblPenyakitKerja tbody tr td input[type="radio"]').prop('disabled', false);
  }

  function enableRadioPersonalGrooming() {
    $('#tblPersonalGrooming tbody tr td input[type="radio"]').prop('disabled', false);
  }

  function loadInfoPegawai() {
    $.ajax({
      url: '<?php echo site_url('sdm/trans_penilaian_akhlak_peg/getDataPegawai'); ?>',
      type: 'post',
      dataType: 'json',
      // data: {
      //   bulan : bulan,
      //   tahun : tahun 
      // },
      beforeSend: function() {
        $('#loading').modal('show');
      },
      success: function(response, textStatus, jqXHR) {
        $('#nama_pegawai').val(response.NAMA);
        $('#jabatan_pegawai').val(response.JABATAN);
        $('#nip_pegawai').val(response.NIP);
        $('#unit_kerja').val(response.MSU_NAMA);
        $('#wKepalaUnit').html(response.NAMA_KEPALA);
        // disableRadioPenyakitKerja();
        // disableRadioPersonalGrooming();
      },
      error: function(jqXHR) {
        bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
      },
      complete: function(jqXHR) {
        $('#loading').modal('hide');
      }
    });
  }

  function loadPenyakitKerja(bulan, tahun) {
    $.ajax({
      url: '<?php echo site_url('sdm/trans_penilaian_akhlak_peg/getTablePenilaianPenyakitKerja'); ?>',
      type: 'post',
      dataType: 'json',
      data: {
        bulan: bulan,
        tahun: tahun
      },
      beforeSend: function() {
        $('#loading').modal('show');
      },
      success: function(response, textStatus, jqXHR) {
        $('#wTablePenyakitKerja').html(response.table_penyakit_kerja);

        initBtnToolbar();
        disableRadioPenyakitKerja();
      },
      error: function(jqXHR) {
        bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
      },
      complete: function(jqXHR) {
        $('#loading').modal('hide');
      }
    });
  }

  function loadPersonalGrooming(bulan, tahun) {
    $.ajax({
      url: '<?php echo site_url('sdm/trans_penilaian_akhlak_peg/getTablePenilaianPersonalGrooming'); ?>',
      type: 'post',
      dataType: 'json',
      data: {
        bulan: bulan,
        tahun: tahun
      },
      beforeSend: function() {
        $('#loading').modal('show');
      },
      success: function(response, textStatus, jqXHR) {
        $('#wTablePersonalGrooming').html(response.table_personal_grooming);

        initBtnToolbar();
        disableRadioPersonalGrooming();
      },
      error: function(jqXHR) {
        bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
      },
      complete: function(jqXHR) {
        $('#loading').modal('hide');
      }
    });
  }

  function loadDataPenilaian(bulan, tahun) {
    $.ajax({
      url: '<?php echo site_url('sdm/trans_penilaian_akhlak_peg/getTablePenilaian'); ?>',
      type: 'post',
      dataType: 'json',
      data: {
        bulan: bulan,
        tahun: tahun
      },
      beforeSend: function() {
        $('#loading').modal('show');
      },
      success: function(response, textStatus, jqXHR) {
        $('#nama_pegawai').val(response.data_pegawai.NAMA);
        $('#jabatan_pegawai').val(response.data_pegawai.JABATAN);
        $('#nip_pegawai').val(response.data_pegawai.NIP);
        $('#unit_kerja').val(response.data_pegawai.MSU_NAMA);
        $('#wKepalaUnit').html(response.data_pegawai.NAMA_KEPALA);

        $('#wTablePenyakitKerja').html(response.table_penyakit_kerja);
        $('#wTablePersonalGrooming').html(response.table_personal_grooming);

        disableRadioPenyakitKerja();
        disableRadioPersonalGrooming();
      },
      error: function(jqXHR) {
        bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
      },
      complete: function(jqXHR) {
        $('#loading').modal('hide');
      }
    });
  }
</script>