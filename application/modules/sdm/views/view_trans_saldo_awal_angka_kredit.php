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

    #table_saldo_awal_angka_kredit tr th {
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
</style>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="loading-notif" class="label label-important" style="color:black; background-color:tomato;">Sedang melakukan proses, silakan tunggu.</span>
    </div>
</div>

<div id="mdlViewFileSk" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #7CB342; color: #FFFFFF;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title text-center"><strong><span class="settingMasterTitle"></span>FILE SK</strong></h4>
            </div>
            <div class="modal-body">
                <div class="col-sm-12" id="wViewFileSk" style="margin-bottom: 10px;">

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">TUTUP</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div id="mdl_form_input" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #7CB342; color: #FFFFFF;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title text-center"><strong><span id="ubah_tambah_title"></span></strong> Saldo Awal Angka Kredit</h4>
            </div>
            <div class="modal-body">
                <div style="margin-bottom: 10px;">
                    <form class="form-horizontal" id="form_input">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="pegawai" class="col-sm-3 control-label">Nama</label>
                                    <div class="col-sm-7">
                                        <input type="hidden" name="id_saldo_awal_angka_kredit" id="id_saldo_awal_angka_kredit" value="">
                                        <select class="form-control input-sm" id="pegawai" name="pegawai"></select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="jabatan_pegawai" class="col-sm-3 control-label">Jabatan</label>
                                    <div class="col-sm-7">
                                        <?php dropdownJenisJabatanFungsional($attributes = 'id="jabatan_pegawai" class="form-control input-sm" name="jabatan_pegawai" disabled"', $emptyFirstOpt = FALSE, $additional_where_string = "WHERE RJJABF_ISAKTIF = '1' AND RJJABF_JENIS_JABATAN = 'JFU'"); ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="golongan_pegawai" class="col-sm-3 control-label">Golongan</label>
                                    <div class="col-sm-7">
                                        <?php dropdownGolonganPegawaiByLevel($attributes = 'id="golongan_pegawai" class="form-control input-sm" name="golongan_pegawai" disabled"', $emptyFirstOpt = FALSE, $params = array('level' => array())); ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="unit_hitung" class="col-sm-3 control-label">Satker</label>
                                    <div class="col-sm-7">
                                        <?php showDropdownSatkerTree('id="unit_hitung" name="unit_hitung" class="form-control input-sm" disabled"', array(array(''=>'Pilih Satker'))) ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6" style="border-left:1px solid black;">
                                <div class="form-group">
                                    <label for="bulan_awal" class="col-sm-3 control-label">Bulan Awal</label>
                                    <div class="col-sm-9">
                                        <div class="input-group date no-border-radius datetimepickerMY" style="margin: 0;">
                                            <input class="form-control no-border-radius inputmaskMY" style="margin: 0;" type="text"
                                                    name="bulan_awal" id="bulan_awal" value="<?php echo date('m-Y'); ?>"/>
                                            <span class="input-group-addon no-border-radius" style="padding: 8px 6px;">
                                                <span class="glyphicon glyphicon-calendar"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                
                                    <label for="bulan_akhir" class="col-sm-3 control-label">Bulan Akhir</label>
                                    <div class="col-sm-9">
                                        <div class="input-group date no-border-radius datetimepickerMY" style="margin: 0;">
                                            <input class="form-control no-border-radius inputmaskMY" style="margin: 0;" type="text"
                                                    name="bulan_akhir" id="bulan_akhir" value="<?php echo date('m-Y'); ?>"/>
                                            <span class="input-group-addon no-border-radius" style="padding: 8px 6px;">
                                                <span class="glyphicon glyphicon-calendar"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="nilai_angka_kredit_lama" class="col-sm-3 control-label">Angka Kredit Lama</label>
                                    <div class="col-sm-9">
                                        <input type="text" id="nilai_angka_kredit_lama" name="nilai_angka_kredit_lama" class="form-control input-sm" disabled>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="nilai_angka_kredit_baru" class="col-sm-3 control-label">Angka Kredit Baru</label>
                                    <div class="col-sm-9">
                                        <input type="text" id="nilai_angka_kredit_baru" name="nilai_angka_kredit_baru" class="form-control input-sm" disabled>
                                    </div>
                                </div>
                                <div class="form-group">
                                
                                    <label for="nilai_angka_kredit_total" class="col-sm-3 control-label">Angka Kredit Total</label>
                                    <div class="col-sm-9">
                                        <input type="text" id="nilai_angka_kredit_total" name="nilai_angka_kredit_total" class="form-control input-sm" disabled>
                                    </div>
                                </div>
                                <hr />
                                <div class="form-group">
                                    <label for="pegawai_sk" class="col-sm-3 control-label">Pembuat SK</label>
                                    <div class="col-sm-9">
                                        <select class="form-control input-sm" id="pegawai_sk" name="pegawai_sk"></select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="nilai_angka_kredit_total" class="col-sm-3 control-label">Tanggal SK</label>
                                    <div class="col-sm-7 wrapper_datetimepickerDMY input-group input-group-sm date no-border-radius datetimepickerDMY">
                                        <input class="form-control no-border-radius inputmaskDMY" type="text" name="tgl_sk" id="tgl_sk" value="" />
                                        <span class="input-group-addon no-border-radius" style="padding: 6px 6px;">
                                            <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="file_sk" class="col-sm-3 control-label">File SK</label>
                                    <div class="col-sm-9">
                                        <input type="file" class="form-control input-sm" id="file_sk" name="file_sk" />
                                    </div>
                                </div>
                            </div>
                        </div> 
                        <hr />
                        <div class="row">
                            <div class="col-md-12">
                                <div class="btn-group btn-group-xs" role="group" aria-label="...">
                                <button type="button" class="btn btn-primary" id="btn_tambah_det_saldo_awal_angka_kredit">Tambah Baris</button>
                                </div>
                                <div class="table-responsive">
                                    <table id="table_det_saldo_awal_angka_kredit" style="width: 100%;" class="display table table-condensed table-bordered">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th></th>
                                                <th>Penetapan Angka Kredit</th>
                                                <th>Lama</th>
                                                <th>Baru</th>
                                                <th>Jumlah</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="btn_simpan" class="btn btn-success">Simpan</button>
                <button type="button" id="btn_batal"  class="btn btn-danger">Batal</button>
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
                        <?php showDropdownSatkerTree('id="filter_unit_hitung" name="filter_unit_hitung" class="form-control"') ?>
                    </div>
                    <!-- <div class="form-group">
						<label for="filter_satker">Satker</label>
						<?php showDropdownSatkerByUserPrivilege('name="filter_satker[]" id="filter_satker" class="form-control" multiple'); ?>
						<i id="satkerSpinner" class="fa fa-lg fa-spinner fa-spin" style="position: absolute; margin-top: 5px;"></i>
					</div> -->
                    &nbsp;&nbsp;<button id="btn_cari" class="btn btn-success">Tampilkan</button>
                </form>
                <br />
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="divTitleSection" style="height: 47px;margin-top: -9px; padding-top: 5px; padding-left: 6px;">
                    <div class="btn-group" id="btnGroupAksi" role="group" aria-label="...">
                        <button class="btn btn-primary" id="btn_tambah"><span class="glyphicon glyphicon-plus"></span> Tambah</button>
                        <button class="btn btn-warning" id="btn_import_excel"><span class="glyphicon glyphicon-hdd"></span> Import Excel</button>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="table-responsive">
                    <table id="table_saldo_awal_angka_kredit" class="display table table-condensed table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Aksi</th>
                                <th>Nama</th>
                                <th>Unit Hitung</th>
                                <th>Tahun Hitung</th>
                                <th>Bulan Awal</th>
                                <th>Bulan Akhir</th>
                                <th>Angka Kredit Lama</th>
                                <th>Angka Kredit Baru</th>
                                <th>Total Kredit</th>
                                <th>Status Verif</th>
                                <th>Tanggal SK</th>
                                <th>Pembuat SK</th>
                                <th>File SK</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<input type="file" name="excel_saldo_awal_angka_kredit" id="excel_saldo_awal_angka_kredit" class="visuallyhidden">
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<script type="text/javascript">
    var table_saldo_awal_angka_kredit = '';
    var table_det_saldo_awal_angka_kredit = '';
    var year_now = "<?php echo date('Y'); ?>";
    var month_year_now = "<?php echo date('m-Y'); ?>";
    var month_year_prev_3 = "<?php echo date('m-Y', strtotime("-3 Months")); ?>";
    $(document).ready(function() {
        initDate();
        $('#filter_bulan_awal').val(month_year_prev_3);
        $('#filter_bulan_akhir').val(month_year_now);
        initMultiSelectSatker();
        initDate();
        initTableSaldoAwalAngkaKredit();
        initTableDetSaldoAwalAngkaKredit();

        $('#btn_tambah_det_saldo_awal_angka_kredit').on('click', function(e) {
            e.preventDefault();
            let empty_row = [];
                empty_row.push({});
            table_det_saldo_awal_angka_kredit.row.add(empty_row).draw();
        });

        $('#btn_cari').on('click', function(e) {
            e.preventDefault();
            table_saldo_awal_angka_kredit.ajax.reload();
        });

        $('#btn_tambah').on('click', function(e) {
            e.preventDefault();
            clearForm('form_input');
            $('#ubah_tambah_title').text('Tambah');
            $('#mdl_form_input').modal('show');
            $('#pegawai').prop('disabled', false);
            $("#bulan_awal").prop('disabled', false);
            $("#bulan_akhir").prop('disabled', false);
            // table_det_saldo_awal_angka_kredit.ajax.reload();
            table_det_saldo_awal_angka_kredit.columns.adjust().draw();
        });


        $('#btn_simpan').on('click', function(e) {
            e.preventDefault();

            var form = $('#form_input')[0];
            var data = new FormData(form);

            $.ajax({
                url: '<?php echo site_url('sdm/trans_saldo_awal_angka_kredit/simpanSaldoAwalAngkaKredit'); ?>',
                type: 'post',
                dataType: 'json',
                enctype: 'multipart/form-data',
                processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
                contentType: false,
                cache: false,
                data: data,
                beforeSend: function(jqXHR) {
                    $('#loading').modal('show');
                },
                success: function(response) {
                    if (response.status) {
                        initForm();
                        table_saldo_awal_angka_kredit.ajax.reload();
                        $('#mdl_form_input').modal('hide');
                    }
                    bootbox.alert(response.msg);
                },
                error: function(jqXHR) {
                    $('#loading').modal('hide');
                    bootbox.alert('Error dengan pesan : ' + jqXHR.responseText);

                },
                complete: function(jqXHR) {
                    $('#loading').modal('hide');
                }
            });
        });

        $('#pegawai').select2({
            placeholder: "- cari nama pegawai -",
            dropdownParent: $("#mdl_form_input"),
            allowClear: true,
            minimumInputLength: 3,
            ajax: {
                url: '<?php echo site_url("sdm/trans_saldo_awal_angka_kredit/loadNamaPegawai") ?>',
                dataType: 'json',
                type: 'POST',
                data: function(params) {
                    return {
                        search: params.term,
                        isPnsP3k: '1'
                    }
                }
            },
            theme: "bootstrap",
            width: '100%'
        })


        $('#pegawai_sk').select2({
            placeholder: "- cari nama pegawai -",
            dropdownParent: $("#mdl_form_input"),
            allowClear: true,
            placeholder: '--Pilih--',
            minimumInputLength: 3,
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
        })

        $('#jabatan_pegawai').select2({
            placeholder: "- pilih jabatan -",
            dropdownParent: $("#mdl_form_input"),
            minimumInputLength: 3,
            theme: "bootstrap",
            width: '100%',
            allowClear: true
        });
        $('#golongan_pegawai').select2({
            dropdownParent: $("#mdl_form_input"),
            theme: "bootstrap",
            width: '100%',
            allowClear: true,
            placeholder: '- pilih golongan -',
        });
        $('#unit_hitung').select2({
            placeholder: "- pilih satker -",
            dropdownParent: $("#mdl_form_input"),
            theme: "bootstrap",
            width: '100%',
            allowClear: true,
        });

        $(document).on('hidden.bs.modal',"#mdl_form_input", function(){
            clearForm('form_input');
            $('#pegawai').val(null).trigger('change'); 
            $('#pegawai_sk').val(null).trigger('change'); 
            $('#jabatan_pegawai').val(null).trigger('change');  
            $('#golongan_pegawai').val(null).trigger('change');  
            $('#unit_hitung').val(null).trigger('change');
            
            table_det_saldo_awal_angka_kredit.clear().draw();
        });

        $('#filter_unit_hitung').select2({
            placeholder: "- pilih satker -",
            theme: "bootstrap",
            allowClear: true,
        });

        // $('#pegawai').on('select2:select', function(e) {
        //     let pegawai_selected = e.params.data;
        // });

        $('#pegawai').on('change', function (e) {
            let val = $(this).val();
            if(val != null && val != ''){
                let kode_pegawai = val;

                $.ajax({
                    url: '<?php echo site_url('sdm/trans_saldo_awal_angka_kredit/loadDataPegawai') ?>',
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
                            $("#jabatan_pegawai").val(response.data.JABATAN).trigger('change');
                            $("#golongan_pegawai").val(response.data.GOLONGAN).trigger('change');
                            $("#unit_hitung").val(response.data.UNIT).trigger('change');
                        }
                        else{
                            bootbox.alert(response.msg);
                        }
                        $('#loading').modal('hide');
                    },
                    error: function (jqXHR) {
                        bootbox.alert('');
                    },
                    complete: function (jqXHR) {
                        $('#loading').modal('hide');
                    }
                });

            }
            else{
                $("#jabatan_pegawai").val(null).trigger('change');
                $("#golongan_pegawai").val(null).trigger('change');
                $("#unit_hitung").val(null).trigger('change');
            }
        });

        $('#jabatan_pegawai').prop('disabled', true);
        $('#golongan_pegawai').prop('disabled', true);
        $('#unit_hitung').prop('disabled', true);

        $(document).on('change', '.select_ref_jenis_angka_kredit', function(e) {
            let changed_select_ref = $(this);
            let new_val = changed_select_ref.val();
            let tr = changed_select_ref.closest('tr');
            $("#table_det_saldo_awal_angka_kredit tbody tr").not(tr).each(function(index) {
                let exist_select_ref = $(this).find("td:eq(2) .select_ref_jenis_angka_kredit");
                let exist_row_val = exist_select_ref.val();
                if(new_val == exist_row_val){
                    changed_select_ref.val('');
                    bootbox.alert('Item yang anda pilih sudah ada ditabel ini.');
                }
            });
        });

        $(document).on('click', 'button#btn_import_excel', function () {

            $('#excel_saldo_awal_angka_kredit').val('');

            $('#excel_saldo_awal_angka_kredit').click(); 
        });

        $('#excel_saldo_awal_angka_kredit').on('change', function(event) {
            let file_data = $(this).prop('files')[0];   
            let form_data = new FormData();                  
            form_data.append('excel_saldo_awal_angka_kredit', file_data);                           
            $.ajax({
                url: '<?php echo site_url('sdm/trans_saldo_awal_angka_kredit/import_excel'); ?>', // <-- point to server-side PHP script 
                dataType: 'json',  // <-- what to expect back from the PHP script, if anything
                cache: false,
                contentType: false,
                processData: false,
                data: form_data,                         
                type: 'post',
                beforeSend: function () {
                    $('#loading').modal('show');
                },
                error: function () {
                    bootbox.alert('Terjadi kesalahan saat proses import.');
                },
                complete: function () {
                    $('#loading').modal('hide');
                },
                success: function(response){
                    bootbox.alert('Berhasil import data.');
                }
            });
        });

        $(document).on('click', '#btn_batal', function(e) {
            e.preventDefault();
            $('#mdl_form_input').modal('hide');
        });
    });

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

    function hapus_det_saldo_awal_angka_kredit(elem) {
        table_det_saldo_awal_angka_kredit.row($(elem).parents('tr')).remove().draw();
    }

    function view_sk_saldo_awal_angka_kredit(id) {
        $('#wViewFileSk').empty();
        var iframe = '<iframe src="<?php echo site_url('sdm/trans_saldo_awal_angka_kredit/viewFileSk'); ?>/' + id + '" frameborder="0" width="100%" height="500px"></iframe>';
        $('#wViewFileSk').html(iframe);

        $('#mdlViewFileSk').modal('show');
    }

    function ubah_saldo_awal_angka_kredit(id) {
        $.ajax({
            url: '<?php echo site_url('sdm/trans_saldo_awal_angka_kredit/get') ?>',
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
                    $("#id_saldo_awal_angka_kredit").val(data.ID);
                    // Set the value, creating a new option if necessary
                    if ($('#pegawai').find("option[value='" + data.MST_PEGAWAI_MPG_KODE + "']").length) {
                        $('#pegawai').val(data.MST_PEGAWAI_MPG_KODE).trigger('change');
                    } else { 
                        // Create a DOM Option and pre-select by default
                        var newOption = new Option(data.NAMA_PEGAWAI, data.MST_PEGAWAI_MPG_KODE, true, true);
                        // Append it to the select
                        $('#pegawai').append(newOption).trigger('change');
                    } 
                    $("#pegawai").val(data.MST_PEGAWAI_MPG_KODE);
                    $('#pegawai').prop('disabled', true);
                    if ($('#jabatan_pegawai').find("option[value='" + data.REF_JN_JB_FNG_RJJABF_KODE + "']").length) {
                        $('#jabatan_pegawai').val(data.REF_JN_JB_FNG_RJJABF_KODE).trigger('change');
                    } else { 
                        // Create a DOM Option and pre-select by default
                        var newOption = new Option(data.NAMA_JABATAN, data.REF_JN_JB_FNG_RJJABF_KODE, true, true);
                        // Append it to the select
                        $('#jabatan_pegawai').append(newOption).trigger('change');
                    } 
                    if ($('#golongan_pegawai').find("option[value='" + data.REF_GOLONGAN_PEGAWAI_RGPG_KODE + "']").length) {
                        $('#golongan_pegawai').val(data.REF_GOLONGAN_PEGAWAI_RGPG_KODE).trigger('change');
                    } else { 
                        // Create a DOM Option and pre-select by default
                        var newOption = new Option(data.NAMA_GOLONGAN, data.REF_GOLONGAN_PEGAWAI_RGPG_KODE, true, true);
                        // Append it to the select
                        $('#golongan_pegawai').append(newOption).trigger('change');
                    }
                    if ($('#unit_hitung').find("option[value='" + data.MST_UNIT_MSU_KODE_HITUNG + "']").length) {
                        $('#unit_hitung').val(data.MST_UNIT_MSU_KODE_HITUNG).trigger('change');
                    } else { 
                        // Create a DOM Option and pre-select by default
                        var newOption = new Option(data.NAMA_UNIT_HITUNG, data.MST_UNIT_MSU_KODE_HITUNG, true, true);
                        // Append it to the select
                        $('#unit_hitung').append(newOption).trigger('change');
                    } 
                    $("#bulan_awal").val(data.BULAN_AWAL_MM_YYYY);
                    $("#bulan_akhir").val(data.BULAN_AKHIR_MM_YYYY);
                    $("#bulan_awal").prop('disabled', true);
                    $("#bulan_akhir").prop('disabled', true);
                    $("#nilai_angka_kredit_lama").val(data.ANGKA_KREDIT_LAMA);
                    $("#nilai_angka_kredit_baru").val(data.ANGKA_KREDIT_BARU);
                    $("#nilai_angka_kredit_total").val(data.ANGKA_KREDIT_TOTAL);
                    if ($('#pegawai_sk').find("option[value='" + data.MST_PEGAWAI_MPG_KODE_SK + "']").length) {
                        $('#pegawai_sk').val(data.MST_PEGAWAI_MPG_KODE_SK).trigger('change');
                    } else { 
                        // Create a DOM Option and pre-select by default
                        var newOption = new Option(data.PEMBUAT_SK, data.MST_PEGAWAI_MPG_KODE_SK, true, true);
                        // Append it to the select
                        $('#pegawai_sk').append(newOption).trigger('change');
                    }
                    $("#tgl_sk").val(data.TGL_SK);

                    table_det_saldo_awal_angka_kredit.clear().draw();
                    table_det_saldo_awal_angka_kredit.rows.add(data.data_detail).draw();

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

    function initForm() {
        clearForm('form_input');
    }

    function initTableSaldoAwalAngkaKredit() {
        table_saldo_awal_angka_kredit = $('#table_saldo_awal_angka_kredit').DataTable({
            responsive: true,
            // scrollCollapse: true,
            // "scrollY": "350px",
            // scrollX: true
            paging: false,
            ordering: false,
            dom: 't',
            ajax: {
                url: '<?php echo site_url('sdm/trans_saldo_awal_angka_kredit/get'); ?>',
                type: 'post',
                data: function(d) {
                    d.x = 'x';
                    // d.filter_bulan_awal = $('#filter_bulan_awal').val();
                    // d.filter_bulan_akhir = $('#filter_bulan_akhir').val();
                    d.filter_satker = $('#filter_unit_hitung').val();
                },
                beforeSend: function() {
                    $('#loading').modal('show');
                },
                error: function(jqXHR, textStatus, errorThrown) {

                    bootbox.alert('Terjadi Kesalahan : ' + jqXHR.responseText);

                    $('#loading').modal('hide');

                },
                complete: function() {

                    $('#loading').modal('hide');

                }
            },
            columns: [{
                    "data": null,
                    "width": '20px',
                    className: 'dt-nowrap text-center',
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: null,
                    className: 'text-center dt-nowrap',
                    render: function(data, type, full, meta) {
                        let aksi = '';

                        aksi = '<button type="button" onclick="ubah_saldo_awal_angka_kredit(\'' + data.ID + '\');" class="btn btn-warning btn-sm">Ubah</button>';


                        return aksi;
                    },
                    orderable: false
                },
                {
                    data: 'NAMA_PEGAWAI',className: 'dt-nowrap',
                },
                {
                    data: 'NAMA_UNIT_HITUNG', className: 'dt-nowrap',
                },
                {
                    data: 'TAHUN_HITUNG'
                },
                {
                    data: 'BULAN_AWAL'
                },
                {
                    data: 'BULAN_AKHIR'
                },
                {
                    data: 'ANGKA_KREDIT_LAMA'
                },
                {
                    data: 'ANGKA_KREDIT_BARU'
                },
                {
                    data: 'ANGKA_KREDIT_TOTAL'
                },
                {
                    data: null,
                    className: 'dt-nowrap',
                    render: function(data, type, full, meta) {
                        let status_text = '';

                        if (data.STATUS == 1) {
                            status_text = '<p class="bg-danger">Sudah Verif</p>';
                        } else{
                            status_text = '<p class="bg-danger">Belum Verif</p>';
                        }


                        return status_text;
                    },
                    orderable: false
                },
                {
                    data: 'TGL_SK'
                },
                {
                    data: 'PEMBUAT_SK', className: 'dt-nowrap',
                },
                {
                    data: null,
                    className: 'text-center dt-nowrap',
                    render: function(data, type, full, meta) {
                        let aksi = '';

                        aksi = '<button type="button" onclick="view_sk_saldo_awal_angka_kredit(\'' + data.ID + '\');" class="btn btn-success btn-sm btn_view_sk_saldo_awal_angka_kredit"><i class="fa fa-eye"></i></button>';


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

    function initTableDetSaldoAwalAngkaKredit() {
        table_det_saldo_awal_angka_kredit = $('#table_det_saldo_awal_angka_kredit').DataTable({
            responsive: true,
            // scrollCollapse: true,
            // scrollY: "350px",
            // scrollX: true
            paging: false,
            ordering: false,
            serverSide: false,
            // data:[],
            dom: 't',
            // ajax: {
            //     url: '<?php echo site_url('sdm/trans_saldo_awal_angka_kredit/getDet'); ?>',
            //     type: 'post',
            //     data: function (d) {
            //         d.x = 'x';
            //         d.id_saldo_awal_angka_kredit = $('#id_saldo_awal_angka_kredit').val();
            //     },
            //     beforeSend: function () {
            //         $('#loading').modal('show');
            //     },
            //     error: function (jqXHR, textStatus, errorThrown) {
            //         bootbox.alert('Terjadi Kesalahan : ' + jqXHR.responseText);
            //         $('#loading').modal('hide');
            //     },
            //     complete: function () {
            //         $('#loading').modal('hide');
            //     }
            // },
            columnDefs: [
                {
                    targets: 1,
                    createdCell: function (td, cellData, rowData, row, col) {
                        if(rowData.JENIS_HITUNG_ANGKA_KREDIT != '' && rowData.JENIS_HITUNG_ANGKA_KREDIT != undefined){
                            $(td).find('select').val(rowData.JENIS_HITUNG_ANGKA_KREDIT);
                        }
                    }
                }
            ],
            columns: [
                {
                    "data": null,
                    "width": '20px',
                    className: 'dt-nowrap text-center',
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: null,
                    className: 'text-center dt-nowrap',
                    render: function(data, type, full, meta) {
                        let aksi = '';

                        aksi = '<button type="button" onclick="hapus_det_saldo_awal_angka_kredit(this);" class="btn btn-danger btn-sm btn_hapus_det_saldo_awal_angka_kredit"><span class="glyphicon glyphicon-trash" aria-hidden="true"></span></button>';


                        return aksi;
                    },
                    orderable: false
                },
                {
                    data: null,
                    className: 'nowrap',
                    render: function(data, type, full, meta) {
                        let html = '<label><select class="form-control select_ref_jenis_angka_kredit" name="detail['+meta.row+'][jenis_angka_kredit]">';
                            html += '<option value="" selected>...</option>';
                            html += '<?php echo $opt_jenis_angka_kredit ?>';
                            html += '</select></label>';
                        return html;
                    },
                    class: 'text-center',
                    orderable: false
                },
                {
                    data: null,
                    render: function(data, type, row, meta) {
                        let angka_kredit_lama;
                        if(data.ANGKA_KREDIT_LAMA != '' && data.ANGKA_KREDIT_LAMA != undefined){
                            angka_kredit_lama = data.ANGKA_KREDIT_LAMA;
                        }
                        else{
                            angka_kredit_lama = '';
                        }
                        html = '<label><input type="text" class="form-control input_det_lama" name="detail['+meta.row+'][input_det_lama]" value="'+angka_kredit_lama+'"></label>';
                        return html;
                    },
                    class: 'text-center',
                    orderable: false
                },
                {
                    data: null,
                    render: function(data, type, row, meta) {
                        let angka_kredit_baru;
                        if(data.ANGKA_KREDIT_BARU != '' && data.ANGKA_KREDIT_BARU != undefined){
                            angka_kredit_baru = data.ANGKA_KREDIT_BARU;
                        }
                        else{
                            angka_kredit_baru = '';
                        }
                        html = '<label><input type="text" class="form-control input_det_baru" name="detail['+meta.row+'][input_det_baru]" value="' +angka_kredit_baru+ '"></label>';
                        return html;
                    },
                    class: 'text-center',
                    orderable: false
                },
                {
                    data: null,
                    render: function(data, type, row, meta) {
                        let angka_kredit_total;
                        if(data.ANGKA_KREDIT_TOTAL != '' && data.ANGKA_KREDIT_TOTAL != undefined){
                            angka_kredit_total = data.ANGKA_KREDIT_TOTAL;
                        }
                        else{
                            angka_kredit_total = '';
                        }
                        html = '<label><input type="text" class="form-control input_det_total" name="detail['+meta.row+'][input_det_total]" value="' +angka_kredit_total+ '" disabled></label>';
                        return html;
                    },
                    class: 'text-center',
                    orderable: false
                },
                {
                    data: null,
                    render: function(data, type, row, meta) {
                        let ket_det_angka_kredit;
                        if(data.KET_DET_ANGKA_KREDIT != '' && data.KET_DET_ANGKA_KREDIT != undefined){
                            ket_det_angka_kredit = data.KET_DET_ANGKA_KREDIT;
                        }
                        else{
                            ket_det_angka_kredit = '';
                        }
                        html = '<label><textarea type="text" class="form-control input_det_keterangan" name="detail['+meta.row+'][input_det_keterangan]">'+ket_det_angka_kredit+'</textarea></label>';
                        return html;
                    },
                    class: 'text-center',
                    orderable: false
                }
            ],
            createdRow: function (row, data, dataIndex) {
                    $(row).attr('id', data.ID);
                    $(row).find("td:eq(2) .select_ref_jenis_angka_kredit").val(data.JENIS_HITUNG_ANGKA_KREDIT);
                    $(row).find("td:eq(3) .input_det_lama").val(data.ANGKA_KREDIT_LAMA);
                    $(row).find("td:eq(4) .input_det_baru").val(data.ANGKA_KREDIT_BARU);
                    $(row).find("td:eq(5) .input_det_total").val(data.ANGKA_KREDIT_TOTAL);
                    $(row).find("td:eq(6) .input_det_keterangan").val(data.KET_DET_ANGKA_KREDIT);
            },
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

        $('.inputmaskDMY').inputmask({
            mask: 'd-m-y'
        });
        $('.inputmaskMY').inputmask({
            mask: 'm-y'
        });
        $('.inputmaskHM').inputmask("hh:mm", {
            placeholder: "__:__",
            insertMode: false,
            showMaskOnHover: true,
            hourFormat: "24"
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
</script>