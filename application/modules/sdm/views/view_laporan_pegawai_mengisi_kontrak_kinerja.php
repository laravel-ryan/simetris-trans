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

    table tr th {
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

    .dt-nowrap {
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

    td.w5 {
        width: 5px;
    }

    td.w200 {
        width: 200px;
    }

    td.w100 {
        width: 100px;
    }
    .form-horizontal .control-label {
        padding-right: 2px;
        padding-left: 2px;
        font-weight: bolder;
    }
    button.multiselect {
        height: 32px;
    }
</style>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="loading-notif" class="label label-important" style="color:black; background-color:#59dfdf;">Sedang melakukan proses, silakan tunggu.</span>
    </div>
</div>

<div id="mdlViewFile" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #7CB342; color: #FFFFFF;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title text-center"><strong><span class="settingMasterTitle"></span>VIEW FILE <span id="title_view_file"></span></strong></h4>
      </div>
      <div class="modal-body">
					<div class="col-sm-12" id="containerViewFile" style="margin-bottom: 10px;">
						
					</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">TUTUP</button>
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
            <div class="col-md-12" style="margin-bottom: -7px;">
                <div class="panel panel-default">
                    <div class="panel-body">
                        <strong>Filter Pencarian : </strong><br /><br />
                        <form id="frm_filter">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputName2">Nama</label>
                                    <input type="text" class="form-control input-sm" id="filter_nama" name="filter_nama" placeholder="Filter Nama">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputName2">Satker</label>
                                    <div style="width:100%;">
                                    <?php showDropdownSatkerByUserPrivilege('name="filter_satker[]" id="filter_satker" style="width: 321px; height: 22px;" multiple'); ?>
                                    <i id="satkerSpinner" class="fa fa-lg fa-spinner fa-spin" style="position: absolute; margin-top: 5px;"></i>
                                    </div>                            
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputName2">Nip</label>
                                    <input type="text" class="form-control input-sm" id="filter_nip" name="filter_nip" placeholder="Filter Nip">
                                </div>
                            </div>


                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputName2">Tahun</label>
                                    <select class="form-control input-sm" id="filter_tahun" name="filter_tahun">
                                    <?php
                                        $year = date('Y');
                                        $tahun_awal = (int)$year - 5;
                                        $tahun_akhir = (int)$year + 5;
                                        for ($i=$tahun_awal; $i <= $tahun_akhir ; $i++) { 
                                            $selected ='';
                                            if($i == $year){
                                                $selected = 'selected';
                                            }
                                            echo '<option value="'.$i.'" '.$selected.'>'.$i.'</option>';
                                        }
                                    ?>
                                    </select>
                                    
                                </div>
                            </div>

                            <div class="col-md-12">
                                <button id="btn_cari" class="btn btn-sm btn-success">Tampilkan</button>
                                <button id="btn_cetak_excel" class="btn btn-sm btn-success">Download Excel Sesuai Filter</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <!-- <div class="col-lg-12 col-md-12 col-sm-12" style="margin-bottom:-12px;">
                <div class="divTitleSection" style="height: 34px; margin-top: -10px; padding-top: 5px; padding-left: 20px; font-size: large;">
                    List Nara Sumber
                </div>
            </div> -->
            <div class="col-lg-12 col-md-12 col-sm-12" >
                <div class="table-responsive">
                    <table id="table_pegawai_mengisi_kontrak_kinerja" style="width: 100%;" class="display table table-condensed table-bordered">
                        <thead>
                            <tr>
                                <th>NAMA</th>
                                <th>NIP</th>
                                <th>SATKER</th>
                                <th>FILE</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/global/global-function.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<script type="text/javascript">
    var table_pegawai_mengisi_kontrak_kinerja;

    $(document).ready(function() {
        initMultiSelectSatker();
        initTablePegawaiMengisiKontrakKinerja();
        $('#btn_cari').click(function(e){
            e.preventDefault();
            table_pegawai_mengisi_kontrak_kinerja.ajax.reload();
        });

        $(document).on('click', '#btn_cetak_excel', function () {
            let filter_nama = $('#filter_nama').val();
            let filter_satker = $('#filter_satker').val();
            let filter_nip = $('#filter_nip').val();
            let filter_tahun = $('#filter_tahun').val();

            // $.ajax({
            //     url: '<?php echo site_url('sdm/laporan_pegawai_mengisi_kontrak_kinerja/downloadExcel/print'); ?>',
            //     type: 'post',
            //     dataType: 'json',
            //     data:{
            //         filter_nama : filter_nama,
            //         filter_satker : filter_satker,
            //         filter_nip : filter_nip,
            //         filter_tahun : filter_tahun
            //     }, 
            //     // $.param(data),
            //     // data: $('#frm_filter').serialize(),
            //     // {
            //     //   bulan : bulan,
            //     //   tahun : tahun 
            //     // },
            //     beforeSend: function() {
            //         $('#loading').modal('show');
            //     },
            //     success: function(response, textStatus, jqXHR) {
            //         $('#nama_pegawai').val(response.NAMA);
            //         $('#jabatan_pegawai').val(response.JABATAN);
            //         $('#nip_pegawai').val(response.NIP);
            //         $('#unit_kerja').val(response.MSU_NAMA);
            //         $('#wKepalaUnit').html(response.NAMA_KEPALA);
            //         // disableRadioPenyakitKerja();
            //         // disableRadioPersonalGrooming();
            //     },
            //     error: function(jqXHR) {
            //         bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
            //     },
            //     complete: function(jqXHR) {
            //         $('#loading').modal('hide');
            //     }
            // });

            // let data = $('#frm_filter').serializeArray(); // convert form to array

			var urldownload = "<?php echo site_url('sdm/laporan_pegawai_mengisi_kontrak_kinerja/downloadExcel/print') ?>";
			$.fileDownload(urldownload, {
				preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
				failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
				httpMethod: "POST",
                data: {
                    filter_nama : filter_nama,
                    filter_satker : filter_satker,
                    filter_nip : filter_nip,
                    filter_tahun : filter_tahun
                }
                // data: $.param(data)
			});
			return false;
		});
    });

    function lihatFile(id){
        $('#containerViewFile').empty();
        let iframe = '';

        iframe = '<iframe src="<?php echo site_url('sdm/laporan_pegawai_mengisi_kontrak_kinerja/viewFile'); ?>/' + id + '" frameborder="0" width="100%" height="500px"></iframe>';

        $('#containerViewFile').html(iframe);
        
        $('#mdlViewFile').modal('show');
    }

    function initTablePegawaiMengisiKontrakKinerja(){    
        table_pegawai_mengisi_kontrak_kinerja = $('#table_pegawai_mengisi_kontrak_kinerja').DataTable({
            responsive: true,
            scrollCollapse: true,
            "scrollY": "350px",
            scrollX: true,
            paging: true,
            searching: true,
            ordering: false,
            dom: 'tp',
            processing: true,
            serverSide: true,
            "pageLength": 10,
            ajax: {
                url: '<?php echo site_url('sdm/laporan_pegawai_mengisi_kontrak_kinerja/getDt'); ?>',
                type: 'post',
                data: function (d) {
                    d.filter_nama = $('#filter_nama').val();
                    d.filter_satker = $('#filter_satker').val();
                    d.filter_nip = $('#filter_nip').val();
                    d.filter_tahun = $('#filter_tahun').val();
                },
                beforeSend: function() {
                    $('#loading').modal('show');
                },
                error: function(jqXHR, textStatus, errorThrown) {

                    bootbox.alert('Terjadi Kesalahan : '+jqXHR.responseText);

                    $('#loading').modal('hide');

                },
                complete: function() {

                    $('#loading').modal('hide');

                }
            },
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
                    data: 'NAMA_LENGKAP',
                    className: 'text-center dt-nowrap',
                },
                {
                    data: 'NIP',
                    className: 'text-center dt-nowrap',
                },
                {
                    data: 'SATKER_TEXT',
                    className: 'text-center dt-nowrap',
                },
                {
                    data: null,
                    className: 'text-center dt-nowrap',
                    render: function(data, type, full, meta) {
                        let file = '';

                        let IDS_FILE = data.IDS_FILE;
                        let ARR_IDS_FILE = '';
                        if(IDS_FILE != ''){
                            ARR_IDS_FILE = IDS_FILE.split(";");
                            ARR_IDS_FILE.forEach(function(element, index, arr) {
                                file += '<button type="button" onclick="lihatFile(\''+element+'\');" class="btn btn-primary btn-sm"><i class="fa fa-eye"></i>&nbsp;</button> &nbsp;&nbsp;';
                            });
                        }

                        return file;
                    },
                    orderable: false
                }
            ],
            rowCallback: function(row, data) {
                // $(row).attr('id', data.ID);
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
                    return '-- Silakan pilih --';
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
				// console.log(element);
				// console.log(checked);
				// console.log('fasdf');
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
                        $('#filter_satker').multiselect('select', arrChkVal);
                    }
                }
            },
            onInitialized: function(select, container) {
                $('#satkerSpinner').hide();
            }
        });
	}
</script>