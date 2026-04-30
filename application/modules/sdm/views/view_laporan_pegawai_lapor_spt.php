<link href="<?php echo base_url('assets/css/bootstrap-multiselect.css') ?>" rel="stylesheet">
<?php
if (empty($bootstrap3)) {

    echo '<link href="' . base_url("assets/css/bootstrap-multiselect-ext-bs2.css") . '" rel="stylesheet">';
}
?>
<style type="text/css">
    div.control-group span.add-on {
        margin-top: 0px;
    }

    table.dataTable thead {
        background-color: #EEE;
    }

    .select2-container .select2-choice abbr {
        top: 0;
        margin-top: 3px;
    }

    select#satuanKerja {
        width: 200px;
    }

    .nowrap {
        white-space: nowrap;
    }
    h4.judul {
		display: inline-block;
		margin: 10px;
		padding: 0px;
		text-shadow: 2px 2px 8px #EEE;
	}
</style>
<div class="row-fluid">
    <span class="blinker right">SDM - LAPORAN PEGAWAI LAPOR SPT</span>
</div>


<div class="row-fluid well">
    <form id="frmFilterPegawaiLaporSpt" class="form-horizontal" onsubmit="return false;">
        <div class="span6">
            <div class="control-group">
                <label class="control-label">Tanggal</label>
                <div class="controls">
                    <div id="dateTanggalAwal" class="input-append date">
                        <input class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAwal" id="tanggalAwal" data-placement="bottom">
                        <span class="add-on">
                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                        </span>
                    </div>
                    <span style="margin: 0px 2px 0px 2px">s/d</span>
                    <div id="dateTanggalAkhir" class="input-append date">
                        <input class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAkhir" id="tanggalAkhir" data-placement="bottom">
                        <span class="add-on">
                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="satuanKerja">Satuan Kerja</label>
                <div class="controls">
                    <?php showDropdownSatkerByUserPrivilege('name="satuanKerja[]" id="satuanKerja" multiple placeholder="-- Pilih Satuan Kerja --" style="width: 200px; height: 21px;"'); ?>
                </div>
            </div>
            <br />
            <div class="control-group">
                <label class="control-label" for=""></label>
                <div class="controls">
                    <button type="button" id="btnSubmitFilter" class="btn btn-primary"><i class="fa fa-lg fa-search"></i> Tampilkan</button>
                </div>
            </div>
        </div>
    </form>
</div>
<div class="row-fluid well">
    <div class="wrapper-judul row-fluid">
        <div class="span6">
            <h4 class="judul">Laporan Pegawai Lapor SPT</h4>
        </div>
        <div class="span6">
            <div class="btn-group right" style="margin-top: 6px;">
                <button type="button" id="downloadAllFiles" class="btn btn-warning"><i class="icon-file icon-white"></i>Unduh Semua Berkas</button>
                <button type="button" id="downloadExcel" class="btn btn-success"><i class="icon-download icon-white"></i>Excel</button>
            </div>
        </div>
    </div>
    <table id="tblLaporanPegawaiLaporSpt" class="table table-bordered" style="width: 100%;"></table>
</div>

<script type="text/javascript">
    var tblLaporanPegawaiLaporSpt = '';
    var tblInitComplete = false;
    var mainPathDownloadFile = '';
    $(document).ready(function(e) {
        initTable();

        $(document).on('click', '#downloadAllFiles', function () {
            downloadSingleFile();
            
        });

        $(document).on('click', '#downloadExcel', function () {
            var data = $('form#frmFilterPegawaiLaporSpt').serialize(); 
			var urldownload = "<?php echo site_url('sdm/laporan_pegawai_lapor_spt/downloadExcel') ?>";
			$.fileDownload(urldownload, {
				preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
				failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
				httpMethod: "POST",
				// data:  $('#frmFilterMasaAktifStr').serializeObject(),
				data:  data,
			});
			return false;
		});

        $(document).on('click', '#btnSubmitFilter', function() {
            showLoadingNotification();
            tblLaporanPegawaiLaporSpt.ajax.reload(function(response) {
                if (!response.status) {
                    bootbox.alert(response.msg);
                }

                hideLoadingNotification();
            });
        });

        $('.date-masked').val(getServerDate());
        $('.date-masked').inputmask('dd-mm-yyyy');
        $('.date').datetimepicker({
            format: 'dd-MM-yyyy',
            pickTime: false,
            autoclose: true
        });
        $('#satuanKerja').multiselect({
            includeSelectAllOption: false,
            enableFiltering: true,
            enableCaseInsensitiveFiltering: true,
            includeResetOption: true,
            includeResetDivider: true,
            maxHeight: 200,
            buttonClass: 'btn',
            buttonWidth: '350px',
            buttonText: function(options, select) {

                if (options.length === 0) {
                    return '-- Silakan pilih --';
                } else {
                    var labels = [];
                    options.each(function() {
                        if ($(this).attr('label') !== undefined) {
                            labels.push($(this).attr('label').trim());
                        } else {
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
            onChange: function(element, checked) {
                if (element) {
                    var currentMsuKode = element.val();
                    if (checked) {
                        var arrChkElm = [],
                            arrChkVal = [];

                        $('ul.multiselect-container input[type="checkbox"]').each(function(i, val) {
                            var regex = new RegExp('^' + currentMsuKode + '.*'); // LIKE VAR%
                            var $currentVal = $(val);


                            if ($currentVal.val().match(regex)) {
                                arrChkElm.push($currentVal);

                                arrChkVal.push($(val).val());
                            }
                        });
                        $('#satuanKerja').multiselect('select', arrChkVal);
                    }
                    // getPegawaiByUnit();
                }
            }
        });
    });

    function downloadSingleFile(currentIdx) {
        if(typeof currentIdx === 'undefined') {
            currentIdx = 0;
            showLoadingNotification('Sedang memproses data. Mohon tunggu.. ');
            $('div#loading span#loading-notif').after('<span id="percentInfo" class="label label-important">0%</span>');
        }

        var paramMainPath = '';
        if(mainPathDownloadFile != ''){
            paramMainPath = mainPathDownloadFile;
        }

        let data = tblLaporanPegawaiLaporSpt.rows().data();

        let currentNumData = currentIdx+1;
        let dataLength = data.length;

        let param = {
            id : data[currentIdx].ID_FILE,
            mainPath : paramMainPath
        };

        $.ajax({
            url: "<?php echo site_url('sdm/laporan_pegawai_lapor_spt/downloadSingleFile'); ?>",
            type: 'post',
            dataType: 'json',
            data: param,
            beforeSend: function () {
                showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
            },
            success: function(response) {
                if(response.status){
                    mainPathDownloadFile = response.mainPath;
                    if(currentIdx < (dataLength-1)) {
                        downloadSingleFile(currentIdx+1);
                    } else {
                        getZipFiles();
                        hideLoadingNotification();
                        $('#percentInfo').remove();
                    }
                }else{
                    bootbox.alert(response.msg);
                    hideLoadingNotification();
                    $('#percentInfo').remove();
                }
            },
            error: function (jqXHR) {
                mainPathDownloadFile = '';
                bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");

                hideLoadingNotification();
                $('#percentInfo').remove();
            },
            complete: function (jqXHR) {
                let percent = Math.round((currentNumData/dataLength) * 100);
                $('#percentInfo').text(percent + "% (" + currentNumData + ' dari ' + dataLength + ')');

                mainPathDownloadFile = '';
            }
        });
    }

    function getZipFiles() {
        var urldownload = "<?php echo site_url('sdm/laporan_pegawai_lapor_spt/getZipFileLaporanSpt') ?>";
        $.fileDownload(urldownload, {
            preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
            failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
            httpMethod: "POST",
            // data:  $('#frmFilterMasaAktifStr').serializeObject(),
            data: {
                mainPath: mainPathDownloadFile
            },
        });
        
        return false;
    }

    function initTable() {
        tblLaporanPegawaiLaporSpt = $('#tblLaporanPegawaiLaporSpt').DataTable({
            scrollY: "460px",
            scrollX: true,
            // scrollCollapse: true,
            paging: false,
            dom: 't',
            ajax: {
                url: '<?php echo site_url('sdm/laporan_pegawai_lapor_spt/loadData'); ?>',
                type: 'post',
                data: function(data, settings) {
                    // to prevent to be executed on document ready
                    if (tblInitComplete) {
                        var frm = $('#frmFilterPegawaiLaporSpt').serializeObject(),
                            result = $.extend({}, frm, data);
                        return result;
                    }
                }
            },
            columns: [{
                    data: null,
                    title: "No",
                    className: 'nowrap'
                },
                {
                    data: "NAMA",
                    title: "NAMA",
                    className: 'nowrap'
                },
                {
                    data: "NIP",
                    title: "NIP",
                    className: 'nowrap'
                },
                {
                    data: "SATKER",
                    title: "SATKER",
                    className: 'nowrap'
                },
                {
                    data: "TGL_LAPOR",
                    title: "TGL LAPOR",
                    className: 'nowrap'
                }

                // {data: "NAMA_SATKER", title: "Satuan Kerja", className: 'nowrap'},
                // {
                //     data: "TANGGAL",
                //     title: "Tanggal",
                //     className: 'nowrap',
                //     targets: 8

                // },
                // {data: "NAMA_STATUS_PRESENSI", title: "Status Presensi", className: 'nowrap'},
                // {data: "HANDKEY", title: "Handkey", className: 'nowrap'},
                // {data: "NAMA_PEGAWAI", title: "Nama Pegawai", className: 'nowrap'},
                // {data: "NAMA_JENIS_TENAGA", title: "Jenis Tenaga", className: 'nowrap'},
                // {data: "NAMA_MESIN", title: "Nama Mesin", className: 'nowrap'},
                // {data: "NAMA_LOKASI", title: "Lokasi", className: 'nowrap'},
                // {data: "TANGGAL_SORT", title: "", className: 'nowrap', visible: false}
                /*
                {
                data: null,
                title: '',
                className: 'nowrap',
                render: function (data, type, full, meta) {
                return '<button type="button" class="btn btn-success selectCariPegawai"><i class="fa fa-lg fa-check"></i> Ambil</button>';
                },
                orderable: false
                },
                */
            ],
            rowCallback: function(row, data, index) {
                var no = index + 1;
                $(row).find('td:eq(0)').html(no);
            },
            initComplete: function(settings, json) {
                tblInitComplete = true;
            }
        }); // end of DataTable
    };
</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<?php $this->load->view('sdm/view_general'); ?>