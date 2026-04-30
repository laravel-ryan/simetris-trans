<link href="<?php echo base_url('assets/css/bootstrap-multiselect.css') ?>" rel="stylesheet">
<style>
    .container {
		width: 100%;
		margin: 0;
		position: relative;
	}

    .divTitleSection {
        background-color: #4A4A4A;
        color: #FFFFFF;
        margin: 0px 0px 10px 0px;
        text-align: left;
    }

    table.dataTable thead .sorting,
    table.dataTable thead .sorting_asc,
    table.dataTable thead .sorting_desc {
        background: none;
    }

    #table_list_pegawai_wrapper table tr th {
        white-space: nowrap;
        text-align: center;
    }

    #table_penetapan_angka_kredit_wrapper table tr th {
        white-space: nowrap;
        text-align: center;
    }

    table tr.tr_penilaian_angka_kredit td{
        text-align: center;
    }

    .wrapper_datetimepickerDMY {
        width: 72%;
        padding-left: 15px !important;
    }

    @media (min-width: 768px) {
        .modal-xl {
            width: 90%;
            max-width: 1200px;
        }
    }

    .dt-nowrap{
        white-space: nowrap;
    }
    .visuallyhidden {
	    border: 0;
	    clip: rect(0 0 0 0);
	    height: 1px;
	    margin: -1px;
	    overflow: hidden;
	    padding: 0;
	    position: absolute;
	    width: 1px;
	}
    td.w5{
        width: 5px;
    }
    td.w200{
        width: 200px;
    }
    td.w100{
        width: 100px;
    }
</style>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="loading-notif" class="label label-important" style="color:black; background-color:tomato;">Sedang melakukan proses, silakan tunggu.</span>
    </div>
</div>

<div id="mdl_pilih_penilaian" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #7CB342; color: #FFFFFF;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title text-center"><strong>Pilih Penilaian Yang Akan Dilakukan Penetapan</strong></h4>
            </div>
            <div class="modal-body">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="table-responsive">
                        <table id="table_pilih_penilaian"  style="width: 100%;" class="display table table-condensed table-bordered">
                            <thead>
                                <tr>
                                    <!-- <th>No</th>
                                    <th>Nama</th> -->
                                    <th>Unit Hitung</th>
                                    <!-- <th>Tahun Hitung</th> -->
                                    <th>Bulan Awal</th>
                                    <th>Bulan Akhir</th>
                                    <th>Penilaian</th>
                                    <th>Status Verif</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="mdl_form_input" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #7CB342; color: #FFFFFF;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title text-center"><strong><span id="ubah_tambah_title"></span></strong> Penetapan Angka Kredit</h4>
            </div>
            <div class="modal-body">
                <div style="margin-bottom: 10px;">
                    <h4 class="text-center">PENETAPAN ANGKA KREDIT</h4>
                    <h4 class="text-center">NOMOR : </h4>
                    <br />
                    <div style="text-align:left;">
                    Instansi : Kementerian Kesehatan RI
                        <!-- <span style="float:right;">  -->
                            <form id="frm_bulan_awal_akhir">
                                <input type="hidden" name="id_penetapan_angka_kredit" id="id_penetapan_angka_kredit" />
                                <div class="form-group col-sm-2">
                                    <label for="bulan_awal">Bulan Awal</label>
                                    <div class="input-group date no-border-radius datetimepickerMY" style="margin: 0;">
                                        <input class="form-control no-border-radius inputmaskMY" style="margin: 0;" type="text"
                                                name="bulan_awal" id="bulan_awal" value="<?php echo date('m-Y'); ?>"/>
                                        <span class="input-group-addon no-border-radius" style="padding: 8px 6px;">
                                            <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                                    </div>
                                </div>
                                <div class="form-group  col-sm-2">
                                    <label for="bulan_akhir">Bulan Akhir</label>
                                    <div class="input-group date no-border-radius datetimepickerMY" style="margin: 0;">
                                        <input class="form-control no-border-radius inputmaskMY" style="margin: 0;" type="text"
                                                name="bulan_akhir" id="bulan_akhir" value="<?php echo date('m-Y'); ?>"/>
                                        <span class="input-group-addon no-border-radius" style="padding: 8px 6px;">
                                            <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                                    </div>
                                </div>
                                <div class="form-group col-sm-4">
                                    <label for="pegawai_sk">Pembuat SK</label>
                                    <select class="form-control" id="pegawai_sk" name="pegawai_sk"></select>
                                </div>
                                <div class="form-group  col-sm-2">
                                    <label for="tgl_sk">Tgl SK</label>
                                    <div class="input-group date no-border-radius datetimepickerDMY">
                                        <input class="form-control no-border-radius inputmaskDMY" type="text"
                                                name="tgl_sk" id="tgl_sk" value=""/>
                                        <span class="input-group-addon no-border-radius" style="padding: 8px 6px;">
                                            <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                                    </div>
                                </div>
                                <div class="form-group  col-sm-2">
                                    <label for="file_sk">File SK</label>
                                    <input type="file" class="form-control" id="file_sk" name="file_sk"/>
                                </div>
                                <!-- <button class="btn btn-primary" id="proses_penilaian">Proses</button> -->
                            </form>
                        <!-- </span> -->
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <form id="frm_penetapan_angka_kredit">
                            <table class="table table-bordered" id="tbl_penetapan_angka_kredit">
                                <tr>
                                    <td class="w5"><strong>I</strong></td>
                                    <td colspan ="5" class="text-center"><strong>JABATAN FUNGSIONAL YANG DINILAI</strong></td>
                                </tr>
                                <tr>
                                    <td class="w5">1.</td>
                                    <td class="w200">Nama</td>
                                    <td colspan ="4"><select class="form-control input-sm" id="pegawai" name="pegawai"></select></td>
                                </tr>
                                <tr>
                                    <td class="w5">2.</td>
                                    <td class="w200">Nip</td>
                                    <td colspan ="4" id="td_nip"></td>
                                </tr>
                                <tr>
                                    <td class="w5">3.</td>
                                    <td class="w200">Tempat dan Tanggal Lahir</td>
                                    <td colspan ="4" id="td_ttl"></td>
                                </tr>
                                <tr>
                                    <td class="w5">4.</td>
                                    <td class="w200">Jenis Kelamin</td>
                                    <td colspan ="4" id="td_jk"></td>
                                </tr>
                                <tr>
                                    <td class="w5">5.</td>
                                    <td class="w200">Pendidikan</td>
                                    <td colspan ="4" id="td_pendidikan"></td>
                                </tr>
                                <tr>
                                    <td class="w5">6.</td>
                                    <td class="w200">Pangkat / Gol.Ruang / TMT</td>
                                    <td colspan ="4" id="golongan_pegawai">
                                        <?php 
                                            // dropdownGolonganPegawaiByLevel($attributes = 'id="golongan_pegawai" class="form-control input-sm" name="golongan_pegawai" disabled = disabled"', $emptyFirstOpt = FALSE, $params = array('level' => array())); 
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="w5">7.</td>
                                    <td class="w200">Jabatan</td>
                                    <td colspan ="4"><?php dropdownJenisJabatanFungsional($attributes = 'id="jabatan_pegawai" class="form-control input-sm" name="jabatan_pegawai" disabled = disabled"', $emptyFirstOpt = FALSE, $additional_where_string = "WHERE RJJABF_ISAKTIF = '1' AND RJJABF_JENIS_JABATAN = 'JFU'"); ?></td>
                                </tr>
                                <tr>
                                    <td class="w5">8.</td>
                                    <td class="w200">Unit Kerja</td>
                                    <td colspan ="4"><?php echo RS_NAMA_LONG.' '.RS_KOTA ?></td>
                                    <!-- <td colspan ="4"><?php showDropdownSatkerTree('id="unit_hitung" name="unit_hitung" class="form-control input-sm" disabled = disabled"') ?></td> -->
                                </tr>
                                <tr>
                                    <td colspan="6" class="text-center"><strong>HASIL PENILAIAN ANGKA KREDIT</strong></td>
                                </tr>
                                <tr>
                                    <td class="text-center"><strong>II</strong></td>
                                    <td class="text-center"><strong>Penetapan Angka Kredit</strong></td>
                                    <td class="text-center"><strong>Lama</strong></td>
                                    <td class="text-center"><strong>Baru</strong></td>
                                    <td class="text-center"><strong>Jumlah</strong></td>
                                    <td class="text-center"><strong>Keterangan</strong></td>
                                </tr>
                                <tr class="tr_before_tr_penetapan">
                                    <td class="text-center">1</td>
                                    <td class="text-center">2</td>
                                    <td class="text-center">3</td>
                                    <td class="text-center">4</td>
                                    <td class="text-center">5</td>
                                    <td class="text-center">6</td>
                                </tr>
                            </table>
                        </form>
                    </div>
                    <!-- <div class="col-md-12 table-responsive">
                        <table class="table table-bordered"> 
                        </table>
                    </div> -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="btn_simpan" class="btn btn-success">Simpan</button>
                <button type="button" id="btn_batal"  class="btn btn-danger">Tutup</button>
                <!-- <button type="button" data-dismiss="modal" class="btn btn-danger">Batal</button> -->
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div style="margin-bottom: 10px;">
    <div class="row full-width">
        <div class="col-xs-12 subheader">
            <h3 class="panel-title"><span class="blinker"><?php echo $title ?></span></h3>
        </div>
    </div>
</div>
<hr />

<!-- <div style="margin-bottom: 30px;"> -->
    <!-- <div class="container-fluid"> -->
        <!-- <div class="row"> -->
            <div class="col-md-12">
                <form class="form-inline">
                    <!-- <div class="form-group">
                        <label for="filter_bulan_awal">Bulan : </label>
                        <div class="input-group input-group-sm date no-border-radius datetimepickerMY">
                            <input class="form-control no-border-radius inputmaskMY" type="text" name="filter_bulan_awal" id="filter_bulan_awal" value="" />
                            <span class="input-group-addon no-border-radius" style="padding: 6px 6px;">
                                <span class="glyphicon glyphicon-calendar"></span>
                            </span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="filter_bulan_akhir">S / D</label>
                        <div class="input-group input-group-sm date no-border-radius datetimepickerMY">
                            <input class="form-control no-border-radius inputmaskMY" type="text" name="filter_bulan_akhir" id="filter_bulan_akhir" value="" />
                            <span class="input-group-addon no-border-radius" style="padding: 6px 6px;">
                                <span class="glyphicon glyphicon-calendar"></span>
                            </span>
                        </div>
                    </div> -->
                    <div class="form-group">
                        <label for="filter_unit_hitung">Satker : </label>
                        <?php showDropdownSatkerTree('id="filter_unit_hitung" name="filter_unit_hitung" class="form-control"', array(), '', TRUE) ?>
                    </div>
                    <!-- <div class="form-group">
						<label for="filter_satker">Satker</label>
						<?php showDropdownSatkerByUserPrivilege('name="filter_satker[]" id="filter_satker" class="form-control" multiple'); ?>
						<i id="satkerSpinner" class="fa fa-lg fa-spinner fa-spin" style="position: absolute; margin-top: 5px;"></i>
					</div> -->
                    &nbsp;&nbsp;<button id="btn_cari_pegawai_satker" class="btn btn-success">Tampilkan</button>
                </form>
                <br />
            </div>
        <!-- </div> -->
        <!-- <div class="row"> -->
            <div class="col-lg-4 col-md-4 col-sm-4">
                <!-- <div class="col-lg-12 col-md-12 col-sm-12">
                    
                </div> -->
                <div class="divTitleSection" style="height: 47px;margin-top: -9px; padding-top: 10px; padding-left: 6px; font-size:large">
                        List Pegawai
                </div>
                <!-- <div class="col-lg-12 col-md-12 col-sm-12">
                    
                </div> -->
                <div class="table-responsive">
                    <table id="table_list_pegawai" style="width: 100%;" class="display table table-condensed table-bordered">
                        <thead>
                            <tr>
                                <!-- <th>No</th> -->
                                <th>Nama / NIP</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
                <form id="frm_list_pegawai">
                    <input type="hidden" name="id_pegawai" id="id_pegawai" />
                </form>
            </div>
            <div class="col-lg-8 col-md-8 col-sm-8">
                <!-- <div class="col-lg-12 col-md-12 col-sm-12">
                    
                </div> -->
                <div class="divTitleSection" style="height: 47px;margin-top: -9px; padding-top: 10px; padding-left: 6px;">
                    <span style="font-size:large;" id='wNamaPegawai'></span>
                    <div style="float: right; margin-top:-5px; margin-right:5px;" class="btn-group" id="btnGroupAksi" role="group" aria-label="...">
                        <button class="btn btn-primary" id="btn_tambah"><span class="glyphicon glyphicon-plus"></span> Tambah</button>
                    </div>
                </div>
                <!-- <div class="col-lg-12 col-md-12 col-sm-12">
                    
                </div> -->
                <div class="table-responsive">
                        <table id="table_penetapan_angka_kredit"  style="width: 100%;" class="display table table-condensed table-bordered">
                            <thead>
                                <tr>
                                    <th>Pegawai</th>
                                    <th>Tahun Hitung</th>
                                    <th>Bulan</th>
                                    <!-- <th>Bulan Akhir</th> -->
                                    <th>Penilaian</th>
                                    <th>Status Verif</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
            </div>
        <!-- </div> -->
    <!-- </div> -->
<!-- </div> -->

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<script type="text/javascript">
    var $selectUnitKerja = $('#filter_satker');
    var table_penetapan_angka_kredit = '';
    var table_list_pegawai = ''; 
    var table_pilih_penilaian = '';
    $(document).ready(function(e) {
        initDate();
        initMultiSelectSatker();
        initTableListPegawai({});
        initTablePenetapanAngkaKredit({});
        initTablePilihPenilaian({});

        $('#filter_unit_hitung').select2({
            placeholder: "- pilih satker -",
            theme: "bootstrap",
            allowClear: true,
        });

        $('#btn_cari_pegawai_satker').on('click', function(e) {
            e.preventDefault();
            loadListPegawai();
        });

        $('#btn_tambah_backup').on('click', function(e) {
            e.preventDefault();
            let nama_pegawai = $('#wNamaPegawai').text();
            let kode_pegawai = $('#id_pegawai').val();

            if(kode_pegawai == ''){
                bootbox.alert('Pilih Pegawai Sebelum Melakukan Proses Tambah');
                return false;
            }

            loadDataPilihPenilaian();
            $('#mdl_pilih_penilaian').modal('show');
        });

        $('#btn_tambah').on('click', function(e) {
            e.preventDefault();
            let nama_pegawai = $('#wNamaPegawai').text();
            let kode_pegawai = $('#id_pegawai').val();

            if(kode_pegawai == ''){
                bootbox.alert('Pilih Pegawai Sebelum Melakukan Proses Tambah');
                return false;
            }

            $('#ubah_tambah_title').text('Tambah');
            $('tr.tr_penetapan_angka_kredit').remove();

            clearForm('frm_bulan_awal_akhir');
            $('#pegawai_sk').val('').trigger('change');
            clearForm('frm_penetapan_angka_kredit');

            $('#pegawai').val('').trigger('change');

            $('#td_nip').html('');
            $('#td_ttl').html('');
            $('#td_jk').html('');
            $('#td_pendidikan').html('');

            if ($('#pegawai').find("option[value='" + kode_pegawai + "']").length) {
                $('#pegawai').val(kode_pegawai).trigger('change');
            } else { 
                // Create a DOM Option and pre-select by default
                var newOption = new Option(nama_pegawai, kode_pegawai, true, true);
                // Append it to the select
                $('#pegawai').append(newOption).trigger('change');
            } 
            // $("#pegawai").val(data.MST_PEGAWAI_MPG_KODE);
            $('#pegawai').prop('disabled', true);
            $('#bulan_awal').prop('disabled', false);
            $('#bulan_akhir').prop('disabled', false);

            let params = {
                kode_pegawai: kode_pegawai
            };
            getRowPenetapan(params);

            $('#mdl_form_input').modal('show');
        });

        $(document).on('click', '#btn_batal', function(e) {
            e.preventDefault();
            $('#mdl_form_input').modal('hide');
        });

        $(document).on('input', '.input_nilai_lama', function(e) {
            let penjumlahan_nilai_lama = 0;
            let nilai_lama = ''; 
            let this_val = 0;

            //menghitung ke bawah
            $('.input_nilai_lama').each(function() {
                this_val = $(this).val();
                nilai_lama = stringKeFloat(this_val);
                penjumlahan_nilai_lama+=nilai_lama;
            });

            if(penjumlahan_nilai_lama == 0){
                penjumlahan_nilai_lama = ' ';
            }else{
                penjumlahan_nilai_lama = floatKeString(penjumlahan_nilai_lama);
            }

            $('#td_jumlah_kumulatif_lama').text(penjumlahan_nilai_lama);

            //menghitung ke samping

            let nilai_baru = $(this).closest('td').next('td').find('input').val();
            nilai_lama = $(this).val();
            let penjumlahan_nilai_kesamping = 0;

            nilai_lama = nilai_lama==''?0:nilai_lama;
            nilai_baru = nilai_baru==''?0:nilai_baru;

            nilai_lama = stringKeFloat(nilai_lama);
            nilai_baru = stringKeFloat(nilai_baru);

            penjumlahan_nilai_kesamping = nilai_lama + nilai_baru;
            penjumlahan_nilai_kesamping = floatKeString(penjumlahan_nilai_kesamping);

            $(this).closest('td').next('td').next('td').find('input').val(penjumlahan_nilai_kesamping);

            //perhitungan kolom jumlah
            let penjumlahan_jumlah = 0;
            let jumlah = ''; 

            $('.input_jumlah').each(function() {
                jumlah = $(this).val();
                jumlah = stringKeFloat(jumlah);
                penjumlahan_jumlah+=jumlah;
            });

            if(penjumlahan_jumlah == 0){
                penjumlahan_jumlah = ' ';
            }else{
                penjumlahan_jumlah = floatKeString(penjumlahan_jumlah);
            }
            

            $('#td_jumlah_kumulatif_total').text(penjumlahan_jumlah);

            //menghitung dan mereplace ulang kelebihan kekurangan angka kredit
            let min_angka_kredit_kepangkatan = $('#min_angka_kredit_kepangkatan').text();
            let min_angka_kredit_jenjang = $('#min_angka_kredit_jenjang').text();

            min_angka_kredit_kepangkatan = stringKeFloat(min_angka_kredit_kepangkatan);
            min_angka_kredit_jenjang = stringKeFloat(min_angka_kredit_jenjang);

            penjumlahan_nilai_lama = stringKeFloat(penjumlahan_nilai_lama);

            penjumlahan_jumlah = stringKeFloat(penjumlahan_jumlah);

            let kelebihan_kekurangan_jenjang = penjumlahan_jumlah - min_angka_kredit_jenjang;

            kelebihan_kekurangan_jenjang = floatKeString(kelebihan_kekurangan_jenjang);
            $('#kekurangan_angka_kredit_jabatan').text(kelebihan_kekurangan_jenjang);
        });

        $(document).on('input', '.input_nilai_baru', function(e) {
            let penjumlahan_nilai_baru = 0;
            let nilai_baru = ''; 

            $('.input_nilai_baru').each(function() {
                let this_val = $(this).val();
                nilai_baru = stringKeFloat(this_val);
                penjumlahan_nilai_baru+=nilai_baru;
            });

            if(penjumlahan_nilai_baru == 0){
                penjumlahan_nilai_baru = ' ';
            }else{
                penjumlahan_nilai_baru = floatKeString(penjumlahan_nilai_baru);
            }

            $('#td_jumlah_kumulatif_baru').text(penjumlahan_nilai_baru);

            //menghitung ke samping

            nilai_baru = $(this).val();
            let nilai_lama = $(this).closest('td').prev('td').find('input').val();
            let penjumlahan_nilai_kesamping = 0;

            nilai_lama = nilai_lama==''?0:nilai_lama;
            nilai_baru = nilai_baru==''?0:nilai_baru;

            nilai_lama = stringKeFloat(nilai_lama);
            nilai_baru = stringKeFloat(nilai_baru);

            penjumlahan_nilai_kesamping = nilai_lama + nilai_baru;
            penjumlahan_nilai_kesamping = floatKeString(penjumlahan_nilai_kesamping);

            $(this).closest('td').next('td').find('input').val(penjumlahan_nilai_kesamping);

            //perhitungan kolom jumlah
            let penjumlahan_jumlah = 0;
            let jumlah = ''; 

            $('.input_jumlah').each(function() {
                jumlah = $(this).val();
                jumlah = stringKeFloat(jumlah);
                penjumlahan_jumlah+=jumlah;
            });

            if(penjumlahan_jumlah == 0){
                penjumlahan_jumlah = ' ';
            }else{
                penjumlahan_jumlah = floatKeString(penjumlahan_jumlah);
            }

            $('#td_jumlah_kumulatif_total').text(penjumlahan_jumlah);

            //menghitung dan mereplace ulang kelebihan kekurangan angka kredit
            let min_angka_kredit_kepangkatan = $('#min_angka_kredit_kepangkatan').text();
            let min_angka_kredit_jenjang = $('#min_angka_kredit_jenjang').text();

            min_angka_kredit_kepangkatan = stringKeFloat(min_angka_kredit_kepangkatan);
            min_angka_kredit_jenjang = stringKeFloat(min_angka_kredit_jenjang);

            penjumlahan_nilai_baru = stringKeFloat(penjumlahan_nilai_baru);

            penjumlahan_jumlah = stringKeFloat(penjumlahan_jumlah);

            let kelebihan_kekurangan_kepangkatan = penjumlahan_nilai_baru - min_angka_kredit_kepangkatan;
            let kelebihan_kekurangan_jenjang = penjumlahan_jumlah - min_angka_kredit_jenjang;

            kelebihan_kekurangan_kepangkatan = floatKeString(kelebihan_kekurangan_kepangkatan);

            kelebihan_kekurangan_jenjang = floatKeString(kelebihan_kekurangan_jenjang);

            // console.log('min_angka_kredit_kepangkatan '+min_angka_kredit_kepangkatan);
            // console.log('min_angka_kredit_jenjang '+min_angka_kredit_jenjang);
            // console.log('penjumlahan_nilai_baru '+penjumlahan_nilai_baru);
            // console.log('penjumlahan_jumlah '+penjumlahan_jumlah);

            $('#kekurangan_angka_kredit_pangkat').text(kelebihan_kekurangan_kepangkatan);
            $('#kekurangan_angka_kredit_jabatan').text(kelebihan_kekurangan_jenjang);
        });

        $(document).on('input', '.input_jumlah', function(e) {
            let penjumlahan_jumlah = 0;
            let jumlah = ''; 

            $('.input_jumlah').each(function() {
                jumlah = $(this).val();
                jumlah = stringKeFloat(jumlah);
                penjumlahan_jumlah+=jumlah;
            });

            if(penjumlahan_jumlah == 0){
                penjumlahan_jumlah = ' ';
            }else{
                penjumlahan_jumlah = floatKeString(penjumlahan_jumlah);
            }

            $('#td_jumlah_kumulatif_total').text(penjumlahan_jumlah);
        });


        $(document).on('click', '#btn_simpan', function(e) {
            e.preventDefault();

            let bulan_awal = $('#bulan_awal').val();
            let bulan_akhir = $('#bulan_akhir').val();
            let id_penetapan_angka_kredit = $('#id_penetapan_angka_kredit').val();
            let pegawai = $('#pegawai').val();
            let pegawai_sk = $('#pegawai_sk').val();
            let tgl_sk = $('#tgl_sk').val();
            let file_sk = $('#file_sk')[0].files[0];

            //validasi max 8mb
            let fileSize = 0;
            let fileInput = $('input[type="file"][name="file_sk"]')[0]; // Sesuaikan dengan nama input file Anda
            if (fileInput && fileInput.files.length > 0) {
                for (var i = 0; i < fileInput.files.length; i++) {
                    fileSize += fileInput.files[i].size;
                }
            }
            
            var maxUploadSize = 8 * 1024 * 1024; // 8 MB 

            if (fileSize > maxUploadSize) {
                bootbox.alert('Tidak bisa lanjut proses. Ukuran File SK melebihi batas maksimal ' + (maxUploadSize / (1024 * 1024)) + 'MB.');
                return; 

            if(bulan_awal == ''){
                bootbox.alert('Bulan Awal Mohon Diisi');
                $('#bulan_awal').focus();
                return FALSE;
            }
            if(bulan_akhir == ''){
                bootbox.alert('Bulan Akhir Mohon Diisi');
                $('#bulan_akhir').focus();
                return FALSE;
            }

            let form = $('#frm_penetapan_angka_kredit')[0];
			let data_penilaian = new FormData(form);

			data_penilaian.append('bulan_awal', bulan_awal);
            data_penilaian.append('bulan_akhir', bulan_akhir);
            data_penilaian.append('id_penetapan_angka_kredit', id_penetapan_angka_kredit);
            data_penilaian.append('pegawai', pegawai);
            data_penilaian.append('pegawai_sk', pegawai_sk);
            data_penilaian.append('tgl_sk', tgl_sk);
            data_penilaian.append('file_sk', file_sk);

            $.ajax({
                url: '<?php echo site_url('sdm/trans_penetapan_angka_kredit/simpanPenetapanAngkaKredit'); ?>',
                type: 'post',
                dataType: 'json',
                enctype: 'multipart/form-data',
                processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
                contentType: false,
                cache: false,
                data: data_penilaian,
                beforeSend: function (jqXHR) {
                    $('#loading').modal('show');
                },
                success: function (response) {
                    if(response.status){
                        loadDataPenetapan();
                        $('#mdl_form_input').modal('hide');
                    }
                    bootbox.alert(response.msg);
                    $('#loading').modal('hide');
                },
                error: function (jqXHR) {
                    bootbox.alert('Gagal Simpan. Terjadi kesalahan saat proses simpan penetapan');
                },
                complete: function (jqXHR) {
                    $('#loading').modal('hide');
                }
            });

        });

        $('#pegawai_sk').select2({
            placeholder: "- cari nama pegawai -",
            dropdownParent: $("#mdl_form_input"),
            allowClear: true,
            placeholder: '--Pilih--',
            minimumInputLength: 3,
            ajax: {
                url: '<?php echo site_url("sdm/trans_penetapan_angka_kredit/loadNamaPegawai") ?>',
                dataType: 'json',
                type: 'POST',
                data: function(params) {
                    return {
                        search: params.term
                    }
                }
            },
            theme: "bootstrap",
            width: '100%'
        })

    });

    function floatKeString(nilai, is_fixed_comma = true, jumlah_fixed_comma = 3){
        if(is_fixed_comma){
            nilai = nilai.toFixed(jumlah_fixed_comma);
        }
        nilai = nilai.toString();
        nilai = nilai.replace(".",",");
        return nilai;
    }

    function stringKeFloat(nilai){
        nilai = nilai.toString();
        nilai = nilai.replace(",",".");
        nilai = parseFloat(nilai)||0;
        return nilai;
    }

    function ubah_penetapan_angka_kredit(id) {
        $.ajax({
            url: '<?php echo site_url('sdm/trans_penetapan_angka_kredit/get') ?>',
            type: 'post',
            dataType: 'json',
            data: {
                'id': id
            },
            beforeSend: function(xhr) {
                $('#loading').modal('show');
            },
            success: function(response) {
                let data = response.data;

                let dataln = Object.keys(data).length;

                if(dataln > 0){
                    $('#pegawai_sk').val('').trigger('change');

                    if ($('#pegawai_sk').find("option[value='" + data.MST_PEGAWAI_MPG_KODE_SK + "']").length) {
                        $('#pegawai_sk').val(data.MST_PEGAWAI_MPG_KODE_SK).trigger('change');
                    } else { 
                        // Create a DOM Option and pre-select by default
                        var newOption = new Option(data.NAMA_LENGKAP_PEGAWAI_SK, data.MST_PEGAWAI_MPG_KODE_SK, true, true);
                        // Append it to the select
                        $('#pegawai_sk').append(newOption).trigger('change');
                    }

                    $("#tgl_sk").val(data.TGL_SK_DD_MM_YYYY);

                    $("#id_penetapan_angka_kredit").val(data.TRAKP_ID);
                    // Set the value, creating a new option if necessary
                    if ($('#pegawai').find("option[value='" + data.MST_PEGAWAI_MPG_KODE + "']").length) {
                        $('#pegawai').val(data.MST_PEGAWAI_MPG_KODE).trigger('change');
                    } else { 
                        // Create a DOM Option and pre-select by default
                        var newOption = new Option(data.NAMA_LENGKAP_PEGAWAI, data.MST_PEGAWAI_MPG_KODE, true, true);
                        // Append it to the select
                        $('#pegawai').append(newOption).trigger('change');
                    } 
                    // $("#pegawai").val(data.MST_PEGAWAI_MPG_KODE);
                    $('#pegawai').prop('disabled', true);

                    if ($('#jabatan_pegawai').find("option[value='" + data.JABATAN_FUNGSIONAL + "']").length) {
                        $('#jabatan_pegawai').val(data.JABATAN_FUNGSIONAL).trigger('change');
                    } else { 
                        // Create a DOM Option and pre-select by default
                        var newOption = new Option(data.JABATAN_FUNGSIONAL_TEXT, data.JABATAN_FUNGSIONAL, true, true);
                        // Append it to the select
                        $('#jabatan_pegawai').append(newOption).trigger('change');
                    } 
                    let pangkat_golongan_tmt = data.NAMA_PANGKAT+' / '+data.GOLONGAN_TEXT+' / '+data.TGL_TMT_TEXT
                    $("td#golongan_pegawai").html(pangkat_golongan_tmt);
                    // if ($('#golongan_pegawai').find("option[value='" + data.GOLONGAN + "']").length) {
                    //     $('#golongan_pegawai').val(data.GOLONGAN).trigger('change');
                    // } else { 
                    //     // Create a DOM Option and pre-select by default
                    //     var newOption = new Option(data.GOLONGAN_TEXT, data.GOLONGAN, true, true);
                    //     // Append it to the select
                    //     $('#golongan_pegawai').append(newOption).trigger('change');
                    // }
                    
                    $("#bulan_awal").val(data.BULAN_AWAL_MM_YYYY);
                    $("#bulan_akhir").val(data.BULAN_AKHIR_MM_YYYY);
                    $("#bulan_awal").prop('disabled', true);
                    $("#bulan_akhir").prop('disabled', true);

                    $('tr.tr_penetapan_angka_kredit').remove();

                    let params = {
                        id_penetapan_angka_kredit: data.TRAKP_ID
                    };
                    getRowPenetapan(params);

                    $('#ubah_tambah_title').text('Ubah');
                    $('#mdl_form_input').modal('show');
                }
                else{
                    bootbox.alert('Terjadi error. Data tidak ditemukan. Mohon muat ulang halaman dan coba kembali.');
                }
            },
            error: function(xhr) {
                bootbox.alert('Terjadi error.');
            },
            complete: function(jqXHR) {
                $('#loading').modal('hide');
            }
        });  
    }

    function loadDataPilihPenilaian() {
        let id_pegawai = $('#id_pegawai').val();
        $.ajax({
            url: '<?php echo site_url('sdm/trans_penetapan_angka_kredit/getPilihPenilaian') ?>',
            type: 'post',
            dataType: 'json',
            data: {
                id_pegawai : id_pegawai
            },
            //processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
            //contentType: false,
            cache: false,
            beforeSend: function (jqXHR) {
                $('#loading').modal('show');
            },
            success: function(response) {
                table_pilih_penilaian.clear().draw();
                if(response.status){
                    table_pilih_penilaian.rows.add(response.data).draw();
                }
                $('#loading').modal('hide');
            },
            error: function (jqXHR) {
                bootbox.alert('Terjadi kesalahan saat load data penilaian.');
                $('#loading').modal('hide');
            },
            complete: function (jqXHR) {
                $('#loading').modal('hide');
            }
        });
    }

    function initTablePilihPenilaian(dataset) {
        table_pilih_penilaian = $('#table_pilih_penilaian').DataTable({
            responsive: true,
            scrollCollapse: true,
            "scrollY": "350px",
            scrollX: true,
            paging: false,
            ordering: false,
            dom: 't',
            data:dataset,
            columns: [
                // {
                //     "data": null,
                //     "width": '20px',
                //     className: 'dt-nowrap text-center',
                //     render: function(data, type, row, meta) {
                //         return meta.row + meta.settings._iDisplayStart + 1;
                //     }
                // },
                // {
                //     data: 'NAMA_LENGKAP_PEGAWAI',className: 'dt-nowrap',
                // },
                {
                    data: 'NAMA_UNIT_HITUNG', className: 'dt-nowrap',
                },
                // {
                //     data: 'TAHUN_PENILAIAN'
                // },
                {
                    data: 'BULAN_AWAL_MONTH_YYYY'
                },
                {
                    data: 'BULAN_AKHIR_MONTH_YYYY'
                },
                {
                    data: null,
                    className: 'dt-nowrap',
                    render: function(data, type, full, meta) {
                        let penilaian_text = 'Predikat : <span class="label label-default">'+data.NAMA_KOEF_PREDIKAT+'</span><br /><br />';
                        penilaian_text += 'Prosentase Koef : <span class="label label-default">'+data.PROSENTASE_KOEF_PREDIKAT+' %</span><br /><br />';
                        penilaian_text += 'Nilai Koef : <span class="label label-default">'+data.TPAK_NILAI_KOEF+'</span><br /><br />';
                        penilaian_text += 'Angka Kredit : <span class="label label-default">'+data.TPAK_ANGKA_KREDIT_DIDAPAT+'</span><br /><br />';

                        return penilaian_text;
                    },
                    orderable: false
                },
                {
                    data: null,
                    className: 'dt-nowrap',
                    render: function(data, type, full, meta) {
                        let status_text = '';

                        if (data.TPAK_STATUS_VERIF == 1) {
                            status_text = '<p class="bg-danger">Sudah Verif</p>';
                        } else{
                            status_text = '<p class="bg-danger">Belum Verif</p>';
                        }


                        return status_text;
                    },
                    orderable: false
                },
                {
                    data: null,
                    className: 'text-center dt-nowrap',
                    render: function(data, type, full, meta) {
                        let disabled = '';
                        if(data.TPAK_STATUS_VERIF == 1){
                            disabled='disabled';
                        }

                        let aksi = '';

                        aksi = '<button type="button" onclick="ubah_penilaian_angka_kredit(\'' + data.TPAK_ID + '\');" class="btn btn-warning btn-sm" '+disabled+'>Ubah</button>';


                        return aksi;
                    },
                    orderable: false
                }
            ],
            rowCallback: function(row, data) {
                $(row).attr('id', data.ID);
            }
        });
    }

    function loadDataPenetapan() {
        let id_pegawai = $('#id_pegawai').val();
        $.ajax({
            url: '<?php echo site_url('sdm/trans_penetapan_angka_kredit/get') ?>',
            type: 'post',
            dataType: 'json',
            data: {
                id_pegawai : id_pegawai
            },
            //processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
            //contentType: false,
            cache: false,
            beforeSend: function (jqXHR) {
                $('#loading').modal('show');
            },
            success: function(response) {
                table_penetapan_angka_kredit.clear().draw();
                if(response.status){
                    table_penetapan_angka_kredit.rows.add(response.data).draw();
                    table_penetapan_angka_kredit.columns.adjust().draw();
                }
                $('#loading').modal('hide');
            },
            error: function (jqXHR) {
                bootbox.alert('Terjadi kesalahan saat load data penetapan.');
                $('#loading').modal('hide');
            },
            complete: function (jqXHR) {
                $('#loading').modal('hide');
            }
        });
    }

    function loadListPegawai() {
        let filter_unit_hitung = $('#filter_unit_hitung').val();
        $.ajax({
            url: '<?php echo site_url('sdm/trans_penetapan_angka_kredit/getPegawaiBySatker') ?>',
            type: 'post',
            dataType: 'json',
            data: {
                filter_satker : filter_unit_hitung
            },
            //processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
            //contentType: false,
            cache: false,
            beforeSend: function (jqXHR) {
                $('#loading').modal('show');
            },
            success: function(response) {
                if(response.status){
                    table_list_pegawai.clear().draw();
                    table_list_pegawai.rows.add(response.data).draw();
                }
                else{
                    bootbox.alert(response.msg);
                }
                $('#loading').modal('hide');
            },
            error: function (jqXHR) {
                bootbox.alert('Terjadi kesalahan saat load data penetapan.');
                $('#loading').modal('hide');
            },
            complete: function (jqXHR) {
                $('#loading').modal('hide');
            }
        });
    }

    function initTablePenetapanAngkaKredit(dataset) {
        table_penetapan_angka_kredit = $('#table_penetapan_angka_kredit').DataTable({
            responsive: true,
            scrollCollapse: true,
            "scrollY": "350px",
            scrollX: true,
            paging: false,
            ordering: false,
            dom: 't',
            data:dataset,
            columns: [
                // {
                //     "data": null,
                //     "width": '20px',
                //     className: 'dt-nowrap text-center',
                //     render: function(data, type, row, meta) {
                //         return meta.row + meta.settings._iDisplayStart + 1;
                //     }
                // },
                // {
                //     data: 'NAMA_LENGKAP_PEGAWAI',className: 'dt-nowrap',
                // },
                {
                    data: null,
                    // className: '',
                    render: function(data, type, full, meta) {
                        let kepegawaian_text = 'Unit Hitung : '+data.NAMA_UNIT_HITUNG+'<br /><br />';
                        kepegawaian_text += 'Jabatan : '+data.JABATAN_FUNGSIONAL_TEXT+'<br /><br />';
                        kepegawaian_text += 'Golongan : '+data.GOLONGAN_TEXT;

                        return kepegawaian_text;
                    },
                    orderable: false
                },
                {
                    data: 'TAHUN_HITUNG'
                },
                {
                    data: null,
                    className: 'dt-nowrap',
                    render: function(data, type, full, meta) {
                        let penilaian_text = data.BULAN_AWAL_MONTH_YYYY+' - '+data.BULAN_AKHIR_MONTH_YYYY

                        return penilaian_text;
                    },
                    orderable: false
                },
                {
                    data: null,
                    className: 'dt-nowrap',
                    render: function(data, type, full, meta) {
                        let penilaian_text = 'Nilai Lama : <span class="label label-default">'+data.NILAI_LAMA+'</span><br /><br />';
                        penilaian_text += 'Nilai Baru : <span class="label label-default">'+data.NILAI_BARU+'</span><br /><br />';
                        penilaian_text += 'Nilai Total : <span class="label label-default">'+data.NILAI_TOTAL+'</span><br /><br />';

                        return penilaian_text;
                    },
                    orderable: false
                },
                {
                    data: null,
                    className: 'dt-nowrap',
                    render: function(data, type, full, meta) {
                        let status_text = '';

                        if (data.TRAKP_STATUS_VERIF == 1) {
                            status_text = '<p class="bg-danger">Sudah Verif</p>';
                        } else{
                            status_text = '<p class="bg-danger">Belum Verif</p>';
                        }


                        return status_text;
                    },
                    orderable: false
                },
                {
                    data: null,
                    className: 'text-center dt-nowrap',
                    render: function(data, type, full, meta) {
                        let disabled = '';
                        if(data.IS_BISA_UBAH != '1' || data.TRAKP_STATUS_VERIF == 1){
                            disabled='disabled';
                        }

                        let aksi = '';

                        aksi = '<button type="button" onclick="ubah_penetapan_angka_kredit(\'' + data.TRAKP_ID + '\');" class="btn btn-warning btn-sm" '+disabled+'>Ubah</button>';


                        return aksi;
                    },
                    orderable: false
                }
            ],
            rowCallback: function(row, data) {
                $(row).attr('id', data.ID);
            }
        });
    }

    function initTableListPegawai(dataset) {
        table_list_pegawai = $('#table_list_pegawai').DataTable({
            responsive: true,
            scrollCollapse: true,
            "scrollY": "350px",
            scrollX: true,
            paging: false,
            searching: true,
            ordering: false,
            dom: 'ft',
            data:dataset,
            columns: [
                // {
                //     "data": null,
                //     "width": '20px',
                //     className: 'dt-nowrap text-center',
                //     render: function(data, type, row, meta) {
                //         return meta.row + meta.settings._iDisplayStart + 1;
                //     }
                // },
                {
                    data: null,
                    className: 'dt-nowrap',
                    render: function(data, type, full, meta) {
                        let nama_nip = '<strong>'+data.NAMA_LENGKAP_PEGAWAI+'</strong> <br/> '+data.NIP;

                        return nama_nip;
                    },
                    orderable: false
                },
                {
                    data: null,
                    className: 'text-center dt-nowrap',
                    render: function(data, type, full, meta) {
                        let aksi = '';

                        aksi = '<button type="button" onclick="load_penetapan_angka_kredit(\'' + data.KODE_PEGAWAI + '\', \''+data.NAMA_LENGKAP_PEGAWAI+'\');" class="btn btn-primary btn-sm">Penetapan</button>';


                        return aksi;
                    },
                    orderable: false
                }
            ],
            rowCallback: function(row, data) {
                $(row).attr('id', data.ID);
            }
        });
    }

    $('#pegawai').on('change', function (e) {
            let val = $(this).val();
            // console.log(val);
            if(val != null && val != ''){
                let kode_pegawai = val;

                $.ajax({
                    url: '<?php echo site_url('sdm/trans_penetapan_angka_kredit/loadDataPegawai') ?>',
                    type: 'post',
                    dataType: 'json',
                    data: {
                        kode_pegawai : kode_pegawai
                    },
                    //processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
                    //contentType: false,
                    cache: false,
                    beforeSend: function (jqXHR) {
                        $('#loading').modal('show');
                    },
                    success: function(response) {
                        if(response.status){
                            $("#td_nip").html(response.data.NIP);
                            $("#td_ttl").html(response.data.TEMPAT_LAHIR+' / '+response.data.TGL_LAHIR);
                            $("#td_jk").html(response.data.JK_TEXT);
                            $("#td_pendidikan").html(response.data.PENDIDIKAN);
                            $("#jabatan_pegawai").val(response.data.JABATAN).trigger('change');
                            let pangkat_golongan_tmt = response.data.NAMA_PANGKAT+' / '+response.data.GOLONGAN_TEXT+' / '+response.data.TGL_TMT_TEXT
                            $("td#golongan_pegawai").html(pangkat_golongan_tmt);
                            // $("#golongan_pegawai").val(response.data.GOLONGAN).trigger('change');
                        }
                        else{
                            bootbox.alert(response.msg);
                        }
                        $('#loading').modal('hide');
                    },
                    error: function (jqXHR) {
                        bootbox.alert('Terjadi kesalahan saat mengambil data pegawai.');
                        $('#loading').modal('hide');
                    },
                    complete: function (jqXHR) {
                        $('#loading').modal('hide');
                    }
                });

            }
            else{
                $("#jabatan_pegawai").val(null).trigger('change');
                $("#golongan_pegawai").html('');
            }
    });

    function getRowPenetapan(params = {}) {
        $.ajax({
            url: '<?php echo site_url('sdm/trans_penetapan_angka_kredit/getRowPenetapan') ?>',
            type: 'post',
            dataType: 'html',
            data: params,
            //processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
            //contentType: false,
            cache: false,
            beforeSend: function (jqXHR) {
                $('#loading').modal('show');
            },
            success: function(response) {
                $('#tbl_penetapan_angka_kredit tbody').append(response);
                $('#loading').modal('hide');
            },
            error: function (jqXHR) {
                bootbox.alert('Terjadi kesalahan saat membuat baris penetapan.');
                $('#loading').modal('hide');
            },
            complete: function (jqXHR) {
                $('#loading').modal('hide');
            }
        });
    }

    function initMultiSelectSatker() {
		$('#filter_satker').multiselect({
            includeSelectAllOption: true,
            enableFiltering: true,
            enableHTML: true,
            includeResetOption: true,
            includeResetDivider: true,
            enableCaseInsensitiveFiltering: true,
            maxHeight: 200,
            buttonClass: 'btn',
            // buttonWidth: '321px',
            buttonWidth: '100%',
            buttonText: function (options, select) {
                if (options.length === 0) {
                    return '-- Pilih Satker --';
                }
                else {
                    var labels = [];
                    options.each(function () {
                        if ($(this).attr('label') !== undefined) {
                            labels.push($(this).attr('label').trim());
                        }
                        else {
                            labels.push($(this).text().trim());
                        }
                    });
                    return labels.join(', ') + '';
                }
            },
            templates: {
                filter: '<li class="multiselect-item filter"><div class="input-group"><span class="input-group-addon"><i class="fa fa-lg fa-search"></i></span><input class="form-control multiselect-search" type="text"></div></li>',
                filterClearBtn: '<span class="input-group-btn"><button class="btn btn-default multiselect-clear-filter" type="button"><i class="fa fa-lg fa-times-circle"></i></button></span>',
                resetButton: '<li class="multiselect-reset text-center"><div class="input-group"><a class="btn btn-danger" style="width: 100%;"></a></div></li>'
            },
            onChange: function (element, checked) {
                if (element) {
                    var currentMsuKode = element.val();
                    if (checked) {
                        var arrChkElm = [];
                        var arrChkVal = [];
                        $('ul.multiselect-container input[type="checkbox"]').each(function (i, val) {
                            var regex = new RegExp('^' + currentMsuKode + '.*'); // LIKE VAR%
                            var $currentVal = $(val);
                            if ($currentVal.val().match(regex)) {
                                arrChkElm.push($currentVal);
                                arrChkVal.push($(val).val());
                            }
                        });
                        $selectUnitKerja.multiselect('select', arrChkVal);
                    }
                }
            },
            onInitialized: function(select, container) {
                $('#satkerSpinner').hide();
            }
        });
	}

    function initDate() {
		$('.datetimepickerDMY').datetimepicker({
			format: 'DD-MM-YYYY',
			language: 'en-EN',
			keepOpen: false,
			pickTime: false,
			endDate: new Date()
		});

 		$('.datetimepickerMY').datetimepicker({
			format: 'MM-YYYY',
			language: 'en-EN',
			keepOpen: false,
			pickTime: false,
			viewMode: "months", 
			minViewMode: "months",
			endDate: new Date()
		});

		$('.inputmaskDMY').inputmask({mask: 'd-m-y'});
		$('.inputmaskMY').inputmask({mask: 'm-y'});
		$('.inputmaskHM').inputmask("hh:mm", {
			placeholder: "__:__", 
			insertMode: false, 
			showMaskOnHover: true,
			hourFormat: "24"
		});
	}

    function load_penetapan_angka_kredit(kode_pegawai, nama_lengkap_pegawai) {
        $('#wNamaPegawai').html(nama_lengkap_pegawai);
        $('#id_pegawai').val(kode_pegawai);
        loadDataPenetapan();
    }

    function clearForm(container, notSelector) {
        $('#' + container).find('input, hidden, select, textarea').not(notSelector).each(function(i, val) {
            $this = $(this);
            if ($this.prop('tagName').toLowerCase() == 'select') {
                $this.val($(this).find('option').eq(0).val());
            } else if ($this.prop('tagName').toLowerCase() == 'input') {
                if ($this.prop('type').toLowerCase() == 'text' || $this.prop('type').toLowerCase() == 'file' || $this.prop('type').toLowerCase() == 'hidden' || $this.prop('type').toLowerCase() == 'number') {
                    $this.val('');
                }
            } else {
                $this.val('');
            }
        });
    }
</script>