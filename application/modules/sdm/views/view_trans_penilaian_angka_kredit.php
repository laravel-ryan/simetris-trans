<link href="<?php echo base_url('assets/css/bootstrap-multiselect.css') ?>" rel="stylesheet">
<style>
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

    #table_penilaian_angka_kredit tr th {
        white-space: nowrap;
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

    table tr.tr_penilaian_angka_kredit td{
        text-align: center;
    }

    input[type="checkbox"].cbx_is_verif {
        width: 20px;
        height: 20px;
    }
</style>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="loading-notif" class="label label-important" style="color:black; background-color:tomato;">Sedang melakukan proses, silakan tunggu.</span>
    </div>
</div>

<div id="mdl_form_input" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #7CB342; color: #FFFFFF;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title text-center"><strong><span id="ubah_tambah_title"></span></strong> Penilaian Angka Kredit</h4>
            </div>
            <div class="modal-body">
                <div style="margin-bottom: 10px;">
                    <h4 class="text-center">KONVERSI PREDIKAT KINERJA KE ANGKA KREDIT</h4>
                    <h4 class="text-center">NOMOR : </h4>
                    <br />
                    <div style="text-align:left;">
                    Instansi : Kementerian Kesehatan RI
                        <!-- <span style="float:right;">  -->
                            <form id="frm_bulan_awal_akhir">
                                <input type="hidden" name="id_penilaian_angka_kredit" id="id_penilaian_angka_kredit" />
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
                                <div class="form-group col-sm-2">
                                    <label for="bulan_akhir">Bulan Akhir</label>
                                    <div class="input-group date no-border-radius datetimepickerMY" style="margin: 0;">
                                        <input class="form-control no-border-radius inputmaskMY" style="margin: 0;" type="text"
                                                name="bulan_akhir" id="bulan_akhir" value="<?php echo date('m-Y'); ?>"/>
                                        <span class="input-group-addon no-border-radius" style="padding: 8px 6px;">
                                            <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                                    </div>
                                </div>
                                <div class="form-group col-sm-2">
                                    <label for="bulan_akhir">Status Verif</label>
                                    <select class="form-control" id="status_verif" name="status_verif">
                                        <option value="1" selected>Verif</option>
                                        <option value="0" selected>Belum Verif</option>
                                    </select>
                                </div>
                                <!-- <div class="form-group col-sm-2">
                                    <label class="checkbox-inline" style="margin-top: 20px;">
                                        <input type="checkbox" id="is_verif" value="1" class="cbx_is_verif"> Is Verif
                                    </label>
                                </div> -->
                                &nbsp;
                                <!-- <button class="btn btn-primary" id="proses_penilaian">Proses</button> -->
                            </form>
                        <!-- </span> -->
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <form id="frm_penilaian_angka_kredit">
                            <table class="table table-bordered" id="tbl_penilaian_angka_kredit">
                                <tr>
                                    <td class="w5"><strong>I</strong></td>
                                    <td colspan ="3" class="text-center"><strong>JABATAN FUNGSIONAL YANG DINILAI</strong></td>
                                </tr>
                                <tr>
                                    <td class="w5">1.</td>
                                    <td class="w200">Nama</td>
                                    <td colspan ="2"><select class="form-control input-sm" id="pegawai" name="pegawai"></select></td>
                                </tr>
                                <tr>
                                    <td class="w5">2.</td>
                                    <td class="w200">Nip</td>
                                    <td colspan ="2" id="td_nip"></td>
                                </tr>
                                <tr>
                                    <td class="w5">3.</td>
                                    <td class="w200">Tempat dan Tanggal Lahir</td>
                                    <td colspan ="2" id="td_ttl"></td>
                                </tr>
                                <tr>
                                    <td class="w5">4.</td>
                                    <td class="w200">Jenis Kelamin</td>
                                    <td colspan ="2" id="td_jk"></td>
                                </tr>
                                <tr>
                                    <td class="w5">5.</td>
                                    <td class="w200">Pendidikan</td>
                                    <td colspan ="2" id="td_pendidikan"></td>
                                </tr>
                                <tr>
                                    <td class="w5">6.</td>
                                    <td class="w200">Pangkat / Gol.Ruang / TMT</td>
                                    <td colspan ="2" id="golongan_pegawai"></td>
                                </tr>
                                <tr>
                                    <td class="w5">7.</td>
                                    <td class="w200">Jabatan</td>
                                    <td colspan ="2"><?php dropdownJenisJabatanFungsional($attributes = 'id="jabatan_pegawai" class="form-control input-sm" name="jabatan_pegawai" disabled = disabled"', $emptyFirstOpt = FALSE, $additional_where_string = "WHERE RJJABF_ISAKTIF = '1' AND RJJABF_JENIS_JABATAN = 'JFU'"); ?></td>
                                </tr>
                                <tr>
                                    <td class="w5">8.</td>
                                    <td class="w200">Unit Kerja</td>
                                    <td colspan ="2"><?php echo RS_NAMA_LONG.' '.RS_KOTA ?></td>
                                    <!-- <td colspan ="2"><?php showDropdownSatkerTree('id="unit_hitung" name="unit_hitung" class="form-control input-sm" disabled = disabled"') ?></td> -->
                                </tr>

                                <tr>
                                    <td colspan="4" class="text-center"><strong>HASIL PENILAIAN ANGKA KREDIT</strong></td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="text-center"><strong>HASIL PENILAIAN KINERJA</strong></td>
                                    <td rowspan="2" class="text-center" style="vertical-align:middle">KOEFISIEN PER TAHUN</td>
                                    <td class="text-center" style="vertical-align:middle">ANGKA KREDIT YANG DIDAPAT</td>
                                </tr>
                                <tr>
                                    <td class="text-center">PREDIKAT</td>
                                    <td class="text-center">PROSENTASE</td>
                                    <td class="text-center">(Kolom 2 x Kolom 3)</td>
                                </tr>
                                <tr>
                                    <td class="w200 text-center">1</td>
                                    <td class="text-center">2</td>
                                    <td class="text-center">3</td>
                                    <td class="text-center">4</td>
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

<div style="margin-bottom: 30px;">
    <div class="container-fluid">
        <div class="row">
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
        </div>
        <div class="row">

            <div class="col-lg-6 col-md-6 col-sm-6">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="divTitleSection" style="height: 47px;margin-top: -9px; padding-top: 10px; padding-left: 6px; font-size:large">
                        List Pegawai
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="table-responsive">
                        <table id="table_list_pegawai" style="width: 100%;" class="display table table-condensed table-bordered">
                            <thead>
                                <tr>
                                    <!-- <th>No</th> -->
                                    <th>Nama</th>
                                    <th>NIP</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <form id="frm_list_pegawai">
                        <input type="hidden" name="id_pegawai" id="id_pegawai" />
                    </form>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="divTitleSection" style="height: 47px;margin-top: -9px; padding-top: 10px; padding-left: 6px;">
                        <span style="font-size:large;" id='wNamaPegawai'></span>
                        <div style="float: right; margin-top:-5px; margin-right:5px;" class="btn-group" id="btnGroupAksi" role="group" aria-label="...">
                            <button class="btn btn-primary" id="btn_tambah"><span class="glyphicon glyphicon-plus"></span> Tambah</button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="table-responsive">
                        <table id="table_penilaian_angka_kredit"  style="width: 100%;" class="display table table-condensed table-bordered">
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
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<script type="text/javascript">
    var table_penilaian_angka_kredit = '';
    var $selectUnitKerja = $('#filter_satker');
    var table_penilaian_angka_kredit = '';
    var table_list_pegawai = '';
    $(document).ready(function(e) {
        initDate();
        initMultiSelectSatker();
        initTableListPegawai({});
        initTablePenilaianAngkaKredit({});
        $('#filter_unit_hitung').select2({
            placeholder: "- pilih satker -",
            theme: "bootstrap",
            allowClear: true,
        });

        $(document).on('click', '#btn_batal', function(e) {
            e.preventDefault();
            $('#mdl_form_input').modal('hide');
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
            $('tr.tr_penilaian_angka_kredit').remove();

            clearForm('frm_bulan_awal_akhir');
            clearForm('frm_penilaian_angka_kredit');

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

            // let bulan_awal = $('#bulan_awal').val();
            // let bulan_akhir = $('#bulan_akhir').val();
            getRowPenilaian();

            $('#mdl_form_input').modal('show');
        });

        $('#pegawai').select2({
            placeholder: "- cari nama pegawai -",
            dropdownParent: $("#mdl_form_input"),
            allowClear: true,
            minimumInputLength: 2,
            ajax: {
                url: '<?php echo site_url("sdm/trans_saldo_awal_angka_kredit/loadNamaPegawai") ?>',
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
        });

        $('#pegawai').on('change', function (e) {
            let val = $(this).val();
            console.log(val);
            if(val != null && val != ''){
                let kode_pegawai = val;

                $.ajax({
                    url: '<?php echo site_url('sdm/trans_penilaian_angka_kredit/loadDataPegawai') ?>',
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

        $('#proses_penilaian').on('click', function(e) {
            e.preventDefault();
            let bulan_awal = $('#bulan_awal').val();
            let bulan_akhir = $('#bulan_akhir').val();
            $.ajax({
                url: '<?php echo site_url('sdm/trans_penilaian_angka_kredit/getRowPenilaian') ?>',
                type: 'post',
                dataType: 'html',
                data: {
                    bulan_awal : bulan_awal,
                    bulan_akhir : bulan_akhir
                },
                //processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
                //contentType: false,
                cache: false,
                beforeSend: function (jqXHR) {
                    $('#loading').modal('show');
                },
                success: function(response) {
                    $('tr.tr_penilaian_angka_kredit').remove();
                    $('#tbl_penilaian_angka_kredit tbody').append(response);

                    $('table#tbl_penilaian_angka_kredit tbody tr td .select_ref_koef').on("change", function(e) {
                        console.log('xxxx');
                    });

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
        });

        
        $(document).on("change", 'table#tbl_penilaian_angka_kredit tbody tr td .select_ref_koef', function(e) {
            let bulan_awal = $('#bulan_awal').val();
            let bulan_akhir = $('#bulan_akhir').val();
            let pegawai = $('#pegawai').val();
            let this_select_ref_koef = $(this);

            if(bulan_awal == ''){
                bootbox.alert('Mohon bulan awal diisi');
                $('#bulan_awal').focus();
            }
            else if(bulan_akhir == ''){
                bootbox.alert('Mohon bulan akhir diisi');
                $('#bulan_akhir').focus();
            }
            // elseif(golongan_pegawai == ''){
            //     bootbox.alert('Golongan Pegawai Belum Terisi. Pilih pegawai. Jika pegawai tidak memiliki golongan mohon setting golongan terlebih dahulu.');
            // }
            else{
                let ref_koef = this_select_ref_koef.val();
                let prosentase_koef = $(this).find(':selected').data('prosentase');

                if(ref_koef == ''){
                    let tr = this_select_ref_koef.closest('tr');
                    tr.find("td:eq(1)").html('');
                    tr.find("td:eq(2)").html('');
                    tr.find("td:eq(3)").html('');

                }
                else{
                    $.ajax({
                        url: '<?php echo site_url('sdm/trans_penilaian_angka_kredit/getDataPenilaianByKoef') ?>',
                        type: 'post',
                        dataType: 'json',
                        data: {
                            ref_koef: ref_koef,
                            pegawai:pegawai,
                            bulan_awal : bulan_awal,
                            bulan_akhir : bulan_akhir
                        },
                        //processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
                        //contentType: false,
                        cache: false,
                        beforeSend: function (jqXHR) {
                            $('#loading').modal('show');
                        },
                        success: function(response) {
                            console.log(response);
                            // $('#tbl_penilaian_angka_kredit tbody').append(response);
                            if(response.status){
                                let tr = this_select_ref_koef.closest('tr');
                                tr.find("td:eq(1)").html(response.data.prosentase);
                                tr.find("td:eq(2)").html(response.data.koefisien);
                                tr.find("td:eq(3)").html(response.data.angka_kredit);
                            }
                            else{
                                bootbox.alert(response.msg);
                            }
                            $('#loading').modal('hide');
                        },
                        error: function (jqXHR) {
                            bootbox.alert('Terjadi kesalahan saat membuat baris penilaian.');
                            $('#loading').modal('hide');
                        },
                        complete: function (jqXHR) {
                            $('#loading').modal('hide');
                        }
                    });
                }
            }
        });

        $(document).on('click', '#btn_simpan', function(e) {
            e.preventDefault();

            let status_verif = $('#status_verif').val();
            let bulan_awal = $('#bulan_awal').val();
            let bulan_akhir = $('#bulan_akhir').val();
            let id_penilaian_angka_kredit = $('#id_penilaian_angka_kredit').val();
            let pegawai = $('#pegawai').val();

            let form = $('#frm_penilaian_angka_kredit')[0];
			let data_penilaian = new FormData(form);

            data_penilaian.append('status_verif', status_verif);
			data_penilaian.append('bulan_awal', bulan_awal);
            data_penilaian.append('bulan_akhir', bulan_akhir);
            data_penilaian.append('id_penilaian_angka_kredit', id_penilaian_angka_kredit);
            data_penilaian.append('pegawai', pegawai);

            $.ajax({
                url: '<?php echo site_url('sdm/trans_penilaian_angka_kredit/simpanPenilaianAngkaKredit'); ?>',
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
                        loadDataPenilaian();
                        $('#mdl_form_input').modal('hide');
                    }
                    bootbox.alert(response.msg);
                    $('#loading').modal('hide');
                },
                error: function (jqXHR) {
                    bootbox.alert('Gagal Simpan. Terjadi kesalahan saat proses simpan penilaian');
                },
                complete: function (jqXHR) {
                    $('#loading').modal('hide');
                }
            });

        });

        $('#btn_cari_pegawai_satker').on('click', function(e) {
            e.preventDefault();
            loadListPegawai();
        });
    });

    function load_penilaian_angka_kredit(kode_pegawai, nama_lengkap_pegawai) {
        $('#wNamaPegawai').html(nama_lengkap_pegawai);
        $('#id_pegawai').val(kode_pegawai);
        loadDataPenilaian();
    }

    function loadListPegawai() {
        let filter_unit_hitung = $('#filter_unit_hitung').val();
        $.ajax({
            url: '<?php echo site_url('sdm/trans_penilaian_angka_kredit/getPegawaiBySatker') ?>',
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
                bootbox.alert('Terjadi kesalahan saat load data penilaian.');
                $('#loading').modal('hide');
            },
            complete: function (jqXHR) {
                $('#loading').modal('hide');
            }
        });
    }
    
    function loadDataPenilaian() {
        let id_pegawai = $('#id_pegawai').val();
        $.ajax({
            url: '<?php echo site_url('sdm/trans_penilaian_angka_kredit/get') ?>',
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
                table_penilaian_angka_kredit.clear().draw();
                if(response.status){
                    table_penilaian_angka_kredit.rows.add(response.data).draw();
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
                    data: 'NAMA_LENGKAP_PEGAWAI',className: 'dt-nowrap',
                },
                {
                    data: 'NIP', className: 'dt-nowrap',
                },
                {
                    data: null,
                    className: 'text-center dt-nowrap',
                    render: function(data, type, full, meta) {
                        let aksi = '';

                        aksi = '<button type="button" onclick="load_penilaian_angka_kredit(\'' + data.KODE_PEGAWAI + '\', \''+data.NAMA_LENGKAP_PEGAWAI+'\');" class="btn btn-primary btn-sm">Penilaian</button>';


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

    function initTablePenilaianAngkaKredit(dataset) {
        table_penilaian_angka_kredit = $('#table_penilaian_angka_kredit').DataTable({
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
                            status_text = '<p class="bg-success">Sudah Verif</p>';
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

    function ubah_penilaian_angka_kredit(id) {
        $.ajax({
            url: '<?php echo site_url('sdm/trans_penilaian_angka_kredit/get') ?>',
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
                    $("#id_penilaian_angka_kredit").val(data.TPAK_ID);
                    // Set the value, creating a new option if necessary
                    if ($('#pegawai').find("option[value='" + data.KODE_PEGAWAI + "']").length) {
                        $('#pegawai').val(data.KODE_PEGAWAI).trigger('change');
                    } else { 
                        // Create a DOM Option and pre-select by default
                        var newOption = new Option(data.NAMA_LENGKAP_PEGAWAI, data.KODE_PEGAWAI, true, true);
                        // Append it to the select
                        $('#pegawai').append(newOption).trigger('change');
                    } 
                    // $("#pegawai").val(data.MST_PEGAWAI_MPG_KODE);
                    $('#pegawai').prop('disabled', true);

                    $("#td_nip").html(response.data.NIP);
                    $("#td_ttl").html(response.data.TEMPAT_LAHIR+' / '+response.data.TGL_LAHIR);
                    $("#td_jk").html(response.data.JK_TEXT);

                    if ($('#jabatan_pegawai').find("option[value='" + data.REF_JN_JB_FNG_RJJABF_KODE + "']").length) {
                        $('#jabatan_pegawai').val(data.REF_JN_JB_FNG_RJJABF_KODE).trigger('change');
                    } else { 
                        // Create a DOM Option and pre-select by default
                        var newOption = new Option(data.NAMA_JABATAN, data.REF_JN_JB_FNG_RJJABF_KODE, true, true);
                        // Append it to the select
                        $('#jabatan_pegawai').append(newOption).trigger('change');
                    }
                    let pangkat_golongan_tmt = data.NAMA_PANGKAT+' / '+data.GOLONGAN_TEXT+' / '+data.TGL_TMT_TEXT
                    $("td#golongan_pegawai").html(pangkat_golongan_tmt);

                    $("#bulan_awal").val(data.BULAN_AWAL_MM_YYYY);
                    $("#bulan_akhir").val(data.BULAN_AKHIR_MM_YYYY);
                    $("#bulan_awal").prop('disabled', true);
                    $("#bulan_akhir").prop('disabled', true);

                    $('tr.tr_penilaian_angka_kredit').remove();

                    let params = {
                        id_penilaian_angka_kredit: data.TPAK_ID
                    };
                    getRowPenilaian(params);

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

    function getRowPenilaian(params = {}) {
        $.ajax({
            url: '<?php echo site_url('sdm/trans_penilaian_angka_kredit/getRowPenilaian') ?>',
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
                $('#tbl_penilaian_angka_kredit tbody').append(response);
                $('#loading').modal('hide');
            },
            error: function (jqXHR) {
                bootbox.alert('Terjadi kesalahan saat membuat baris penilaian.');
                $('#loading').modal('hide');
            },
            complete: function (jqXHR) {
                $('#loading').modal('hide');
            }
        });
    }
</script>