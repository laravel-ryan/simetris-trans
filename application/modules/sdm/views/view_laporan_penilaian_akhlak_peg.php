<link href="<?php echo base_url('assets/css/bootstrap-multiselect.css') ?>" rel="stylesheet">
<style type="text/css">
    .divTitleSection {
        background-color: #4A4A4A;
        color: #FFFFFF;
        margin: 0px 0px 10px 0px;
        text-align: left;
    }

    .titleSection {
        display: inline-block;
        margin: 11px;
        padding: 0px;
        font-size: 16px;
    }

    .float-right {
        float: right;
        margin-right: 5px;
    }

    #btnGroupAksi {
        height: 19px;
        font-size: 12px;
        padding-top: 0px;
        margin-top: 0px;
        margin-right: 7px;
        float: right;
        outline: 0 !important;
    }

    table.tbl_laporan_penilaian_akhlak_pegawai thead tr th{
        text-align: center;
    }
    button.multiselect {
        height: 32px;
    }
</style>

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



<div style="margin-bottom: 30px;">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <h4 style="font-size: 14px;"><strong>Filter Pencarian</strong></h4>
                <hr />
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <form class="form-horizontal" id="frm_filter">
                    <div class="form-group">
                        <label for="kategori_penilaian" class="col-sm-2 control-label">Kategori</label>
                        <div class="col-sm-4">
                            <?php dropdownKategoriPenilaianAkhlak($attr = 'class="form-control" id="kategori_penilaian" name="kategori_penilaian"'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="bulan_penilaian" class="col-sm-2 control-label">Bulan</label>
                        <div class="col-sm-4">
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
                    </div>
                    <div class="form-group">
                        <label for="tahun_penilaian" class="col-sm-2 control-label">Tahun</label>
                        <div class="col-sm-4">
                            <select type="text" class="form-control" id="tahun_penilaian" name="tahun_penilaian">
                                <option value=""></option>
                                <?php
                                for ($i = $tahun_active; $i > ($tahun_active - 7); $i--) {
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
                    <div class="form-group">
						<label for="satker" class="col-sm-2 control-label">Satker</label>
					    <div class="col-sm-4">
						<?php showDropdownSatkerByUserPrivilege('name="selectCariSatuanKerja[]" id="selectCariSatuanKerja" style="width: 321px; height: 22px;" multiple'); ?>
						<i id="satkerSpinner" class="fa fa-lg fa-spinner fa-spin" style="position: absolute; margin-top: 5px;"></i>
							
					    </div>

                        <div class="col-sm-3">
                            <div class="btn-group" role="group" aria-label="btn_group_filter">
                                <button class="btn btn-success" id="btn_cari"><span class="glyphicon glyphicon-search"></span> Cari</button>
                                <button class="btn btn-warning" id="btn_clear"><span class="glyphicon glyphicon-refresh"></span> Clear Filter</button>
                            </div>
                        </div>
					</div>
                </form>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12" style="margin-top:10px;">
                <div class="divTitleSection" style="height: 47px;margin-top: -9px; padding-top: 5px; padding-left: 6px;">
                    <h4 class="titleSection"><strong>LAPORAN PENILAIAN AKHLAK PEGAWAI</strong></h4>
                    <div class="btn-group" id="btnGroupAksi" role="group" aria-label="...">
                        <button class="btn btn-success" id="btn_cetak_excel">Download Excel</button>
                    </div>
                </div>
            </div>
            <div class="col-sm-12" style="margin-bottom: 10px;">
                <table id="tbl_laporan_penilaian_akhlak_pegawai" class="table table-bordered tbl_laporan_penilaian_akhlak_pegawai" style="margin-top:0px; width: 100%;"></table>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/global/global-function.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<script type="text/javascript">
    var tbl_laporan_penilaian_akhlak_pegawai = '';
    var $selectUnitKerja = $('#selectCariSatuanKerja');
    var bulan_active = "<?php echo $bulan_active; ?>";
    var tahun_active = "<?php echo $tahun_active; ?>";

    $(document).ready(function() {
        initMultiSelectSatker();
        initTblLaporanPenilaianAkhlakPegawai({});
        $('#btn_cari').on('click', function(e) {
           e.preventDefault();
           loadDataRtlKasatker();
        });

        $('#btn_clear').on('click', function(e) {
           e.preventDefault();
           console.log(bulan_active);
           $('#kategori_penilaian').val('');
           $('#bulan_penilaian').val(bulan_active);
           $('#tahun_penilaian').val(tahun_active);
           $('#selectCariSatuanKerja').val('');
           $('#selectCariSatuanKerja').multiselect('refresh');
           loadDataRtlKasatker();
        });

        $(document).on('click', '#btn_cetak_excel', function () {
            let data = $('#frm_filter').serializeArray(); // convert form to array

            // $.ajax({
            //     url: '<?php echo site_url('sdm/laporan_penilaian_akhlak_peg/downloadExcel/print'); ?>',
            //     type: 'post',
            //     dataType: 'json',
            //     data: $.param(data),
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

			var urldownload = "<?php echo site_url('sdm/laporan_penilaian_akhlak_peg/downloadExcel/print') ?>";
			$.fileDownload(urldownload, {
				preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
				failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
				httpMethod: "POST",
				// data:  $('#frmFilterMasaAktifStr').serializeObject(),
				// data:  $('#frm_filter').serialize(),
                data: $.param(data)
			});
			return false;
		});
    });

    function initMultiSelectSatker() {
		$('#selectCariSatuanKerja').multiselect({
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
                        $selectUnitKerja.multiselect('select', arrChkVal);
                    }
                }
            },
            onInitialized: function(select, container) {
                $('#satkerSpinner').hide();
            }
        });
	}

    function loadDataRtlKasatker() {
        let kategori_penilaian = $('#kategori_penilaian').val();
        let bulan = $('#bulan_penilaian').val();
        let tahun = $('#tahun_penilaian').val();
        let arr_satker = $selectUnitKerja.val();

        $.ajax({
        url: '<?php echo site_url('sdm/laporan_penilaian_akhlak_peg/getRtlKasatker'); ?>',
        type: 'post',
        dataType: 'json',
        data: {
            kategori_penilaian:kategori_penilaian,
            bulan : bulan,
            tahun : tahun,
            arr_satker : arr_satker
        },
        beforeSend: function() {
            $('#loading').modal('show');
            // $('#loading').show();
        },
        success: function(response, textStatus, jqXHR) {
            if(response.msg != ''){
                bootbox.alert(response.msg);
            }
            tbl_laporan_penilaian_akhlak_pegawai.clear().draw();
            tbl_laporan_penilaian_akhlak_pegawai.rows.add(response.data).draw();
            
            // if(!response.status){

            // }
        },
        error: function(jqXHR) {
            bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
        },
        complete: function(jqXHR) {
            $('#loading').modal('hide');
            // $('#loading').hide();
        }
        });
    }


    function initTblLaporanPenilaianAkhlakPegawai(dataSet) {
        tbl_laporan_penilaian_akhlak_pegawai = $('#tbl_laporan_penilaian_akhlak_pegawai').DataTable({
            scrollY: "460px",
            scrollX: "700px",
            bSort: false,
            // scrollCollapse: true,
            paging: false,
            dom: 't',
            data: dataSet,
            columns: [
                {
                    data: "BULAN_PENILAIAN",
                    title: "BULAN"
                },
                {
                    data: "NAMA_PEGAWAI",
                    title: "NAMA"
                },
                {
                    data: "NIP_PEGAWAI",
                    title: "NIP"
                },
                {
                    data: "SATKER_TEXT",
                    title: "SATKER"
                },
                {
                    data: "JABATAN",
                    title: "JABATAN"
                },
                {
                    data: "JENIS_DAN_STATUS_PENILAIAN",
                    title: "JENIS DAN STATUS PENILAIAN"
                },
                {
                    data: "RTL_KASATKER",
                    title: "RTL KASATKER"
                },
                {
                    data: "RTL_SDM",
                    title: "RTL SDM"
                }
            ],
            // responsive: {
            //     details: {
            // 		display: $.fn.dataTable.Responsive.display.childRowImmediate,
            // 			//type: ''
            //     }
            // },
            rowCallback: function(row, data) {
                $(row).attr('id', data.ID);
            }
        });
    }
</script>