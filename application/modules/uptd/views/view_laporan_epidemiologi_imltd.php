<?php echo init_bootstrap_table(1); ?>
<style type="text/css">
	div.wrapper-judul {
        background-color: #333 !important;
        color:#FFFFFF;
        margin: 0px;
        text-align: justify;
	}
	h4.judul {
		display: inline-block;
		margin: 10px;
		padding: 0px;
        color: #FFFFFF;
	}
    .add-on {
        margin-top: 0px !important;
    }
    .fixed-table-container {
        background-color: #FFFFFF !important;
    }
    .input-tanggal{
        width: 110px;
    }
    th{
        text-align: center !important;
        vertical-align: middle !important;
    }
    .highlight {
        background-color: #9ED8D8;
    }
    .aligncenter {
        text-align: center;
    }
    .btn-clear-form {
        cursor: pointer;
    }
    .hidden{
        display:none;
        visibility:hidden;
    }
	#main-window-container {
		width: 95%;
	}
    .fixed-table-container thead th .th-inner {
        line-height: 10px !important;
    }
</style>
<div class="main-section">
	<div class="row">
		<span class="blinker right" style="padding-bottom: 5px;">
			<?php echo strtoupper($menu['title']) ?>
		</span>
	</div>
	<div class="row-fluid well">
        <div class="bs-docs-example" style="margin: 0px;">
            <div class="row-fluid">
                <div class="span2"><legend><h4>FILTER PENCARIAN</h4></legend></div>
            </div>
            <div class="row-fluid" style="margin-bottom: 5px;">
                <form id="form_filter" class="form-inline" style="line-height: 2;">
                    <div class="span4">
                        <table width="100%">
                            <tr>
                                <td width="20%">Tanggal Aftap</td>
                                <td width="80%">
                                    <div id="date_tanggal_aftap_awal" class="input-append date">
                                        <input type="text" id="tanggal_aftap_awal" name="tanggal_aftap_awal" class="input-tanggal input-tanggal-awal" value="">
                                        <span class="add-on"><i data-date-icon="icon-calendar"></i></span>
                                    </div>&nbsp;&nbsp;s/d&nbsp;
                                    <div id="date_tanggal_aftap_akhir" class="input-append date">
                                        <input type="text" id="tanggal_aftap_akhir" name="tanggal_aftap_akhir" class="input-tanggal input-tanggal-akhir" value="">
                                        <span class="add-on"><i data-date-icon="icon-calendar"></i></span>
                                    </div>
                                    &nbsp;<a class="btn-clear-form"><i class="fa fa-lg fa-close"></i></a>
                                </td>
                            </tr>
                            <tr>
                                <td>Tanggal Skrining</td>
                                <td>
                                    <div id="date_tanggal_skrining_awal" class="input-append date">
                                        <input type="text" id="tanggal_skrining_awal" name="tanggal_skrining_awal" class="input-tanggal input-tanggal-awal" value="">
                                        <span class="add-on"><i data-date-icon="icon-calendar"></i></span>
                                    </div>&nbsp;&nbsp;s/d&nbsp;
                                    <div id="date_tanggal_skrining_akhir" class="input-append date">
                                        <input type="text" id="tanggal_skrining_akhir" name="tanggal_skrining_akhir" class="input-tanggal input-tanggal-akhir" value="">
                                        <span class="add-on"><i data-date-icon="icon-calendar"></i></span>
                                    </div>
                                    &nbsp;<a class="btn-clear-form"><i class="fa fa-lg fa-close"></i></a>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="span4">
                        <table width="100%">
                            <tr>
                                <td width="20%">Golongan Darah</td>
                                <td width="80%">
                                    <select id="goldar" name="goldar"><?php echo $goldar?></select>
                                    &nbsp;<a class="btn-clear-form"><i class="fa fa-lg fa-close"></i></a>
                                </td>
                            </tr>
                            <tr>
                                <td>Rhesus</td>
                                <td>
                                    <select id="rhesus" name="rhesus">
                                    	<option value="">- SEMUA -</option>
                                    	<option value="1">Positif</option>
                                    	<option value="2">Negatif</option>
                                    </select>
                                    &nbsp;<a class="btn-clear-form"><i class="fa fa-lg fa-close"></i></a>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="span4">
                        <table width="100%">
                            <tr>
                                <td width="20%">Jenis Kelamin</td>
                                <td width="80%">
                                    <select id="jenis_kelamin" name="jenis_kelamin">
                                    	<option value="">- SEMUA -</option>
                                    	<option value="L">Laki-Laki</option>
                                    	<option value="P">Perempuan</option>
                                    </select>
                                    &nbsp;<a class="btn-clear-form"><i class="fa fa-lg fa-close"></i></a>
                                </td>
                            </tr>
                            <tr>
                                <td></td>
                                <td colspan="2" style="text-align: left;">
                                    <button type="button" class="btn btn-lg btn-info" id="btn_cari"><i class="fa fa-lg fa-search"></i>&nbsp;CARI</button>
                                </td>
                            </tr>
                        </table>
                    </div>
                </form>
            </div>
            <div class="row-fluid wrapper-judul">
                <h4 class="judul">PENDONOR SUKARELA</h4>
                    <a href="#" onclick="exportExcel(this,'tabel_laporan_sukarela','laporan_epidemiologi_imltd_sukarela')">
                        <div class="btn-group pull-right" style="margin-top: 5px; margin-right: 5px;">
                            <button type="button" class="btn btn-lg btn-success" id="btn_download_sukarela">
                                <i class="fa fa-lg fa-download"></i>&nbsp;DOWNLOAD
                            </button>
                        </div>
                    </a>
            </div>
            <div class="row-fluid" style="margin-bottom: 5px;">
                <div class="table table-hover">
                    <table id="tabel_laporan_sukarela" data-toggle="table" data-height="175" data-method="post" data-content-type="application/x-www-form-urlencoded">
                        <thead>
                            <tr>
                                <th rowspan="4" data-field="KELOMPOK_USIA_NAMA" data-align="left" data-width="">Kel. Umur</th>
                                <th rowspan="4" data-field="JUMLAH" data-align="center" data-width="">Jumlah</th>
                                <th colspan="14" data-field="" data-align="center" data-width="">Baru</th>
                                <th colspan="14" data-field="" data-align="center" data-width="">Ulang</th>
                            </tr>
                            <tr>
                                <th colspan="4" data-field="" data-align="center" data-width="">HBsAg</th>
                                <th colspan="4" data-field="" data-align="center" data-width="">HCV</th>
                                <th colspan="4" data-field="" data-align="center" data-width="">HIV</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">Sifilis</th>
                                <th colspan="4" data-field="" data-align="center" data-width="">HBsAg</th>
                                <th colspan="4" data-field="" data-align="center" data-width="">HCV</th>
                                <th colspan="4" data-field="" data-align="center" data-width="">HIV</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">Sifilis</th>
                            </tr>
                            <tr>
                                <th colspan="2" data-field="" data-align="center" data-width="">CLIA</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">NAT</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">CLIA</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">NAT</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">CLIA</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">NAT</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">CLIA</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">CLIA</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">NAT</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">CLIA</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">NAT</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">CLIA</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">NAT</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">CLIA</th>
                            </tr>
                            <tr>
                                <th data-field="BARU_HBSAG_REAKTIF" data-align="center" data-width="">Reaktif</th>
                                <th data-field="BARU_HBSAG_REPEATED_REAKTIF" data-align="center" data-width="">Repeated</th>
                                <th data-field="BARU_HBSAG_UTRIO_REAKTIF" data-align="center" data-width="">Utrio</th>
                                <th data-field="BARU_DHBV_REAKTIF" data-align="center" data-width="">dHBV</th>
                                <th data-field="BARU_HCV_REAKTIF" data-align="center" data-width="">Reaktif</th>
                                <th data-field="BARU_HCV_REPEATED_REAKTIF" data-align="center" data-width="">Repeated</th>
                                <th data-field="BARU_HCV_UTRIO_REAKTIF" data-align="center" data-width="">Utrio</th>
                                <th data-field="BARU_DHCV_REAKTIF" data-align="center" data-width="">dHCV</th>
                                <th data-field="BARU_HIV_REAKTIF" data-align="center" data-width="">Reaktif</th>
                                <th data-field="BARU_HIV_REPEATED_REAKTIF" data-align="center" data-width="">Repeated</th>
                                <th data-field="BARU_HIV_UTRIO_REAKTIF" data-align="center" data-width="">Utrio</th>
                                <th data-field="BARU_DHIV_REAKTIF" data-align="center" data-width="">dHIV</th>
                                <th data-field="BARU_SIFILIS_REAKTIF" data-align="center" data-width="">Reaktif</th>
                                <th data-field="BARU_SIFILIS_REPEATED_REAKTIF" data-align="center" data-width="">Repeated</th>
                                <th data-field="ULANG_HBSAG_REAKTIF" data-align="center" data-width="">Reaktif</th>
                                <th data-field="ULANG_HBSAG_REPEATED_REAKTIF" data-align="center" data-width="">Repeated</th>
                                <th data-field="ULANG_HBSAG_UTRIO_REAKTIF" data-align="center" data-width="">Utrio</th>
                                <th data-field="ULANG_DHBV_REAKTIF" data-align="center" data-width="">dHBV</th>
                                <th data-field="ULANG_HCV_REAKTIF" data-align="center" data-width="">Reaktif</th>
                                <th data-field="ULANG_HCV_REPEATED_REAKTIF" data-align="center" data-width="">Repeated</th>
                                <th data-field="ULANG_HCV_UTRIO_REAKTIF" data-align="center" data-width="">Utrio</th>
                                <th data-field="ULANG_DHCV_REAKTIF" data-align="center" data-width="">dHCV</th>
                                <th data-field="ULANG_HIV_REAKTIF" data-align="center" data-width="">Reaktif</th>
                                <th data-field="ULANG_HIV_REPEATED_REAKTIF" data-align="center" data-width="">Repeated</th>
                                <th data-field="ULANG_HIV_UTRIO_REAKTIF" data-align="center" data-width="">Utrio</th>
                                <th data-field="ULANG_DHIV_REAKTIF" data-align="center" data-width="">dHIV</th>
                                <th data-field="ULANG_SIFILIS_REAKTIF" data-align="center" data-width="">Reaktif</th>
                                <th data-field="ULANG_SIFILIS_REPEATED_REAKTIF" data-align="center" data-width="">Repeated</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
            <div class="row-fluid wrapper-judul">
                <h4 class="judul">PENDONOR PENGGANTI</h4>
                    <a href="#" onclick="exportExcel(this,'tabel_laporan_pengganti','laporan_epidemiologi_imltd_pengganti')">
                        <div class="btn-group pull-right" style="margin-top: 5px; margin-right: 5px;">
                            <button type="button" class="btn btn-lg btn-success" id="btn_download_pengganti">
                                <i class="fa fa-lg fa-download"></i>&nbsp;DOWNLOAD
                            </button>
                        </div>
                    </a>
            </div>
            <div class="row-fluid" style="margin-bottom: 5px;">
                <div class="table table-hover">
                    <table id="tabel_laporan_pengganti" data-toggle="table" data-height="175" data-method="post" data-content-type="application/x-www-form-urlencoded">
                        <thead>
                            <tr>
                                <th rowspan="4" data-field="KELOMPOK_USIA_NAMA" data-align="left" data-width="">Kel. Umur</th>
                                <th rowspan="4" data-field="JUMLAH" data-align="center" data-width="">Jumlah</th>
                                <th colspan="14" data-field="" data-align="center" data-width="">Baru</th>
                                <th colspan="14" data-field="" data-align="center" data-width="">Ulang</th>
                            </tr>
                            <tr>
                                <th colspan="4" data-field="" data-align="center" data-width="">HBsAg</th>
                                <th colspan="4" data-field="" data-align="center" data-width="">HCV</th>
                                <th colspan="4" data-field="" data-align="center" data-width="">HIV</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">Sifilis</th>
                                <th colspan="4" data-field="" data-align="center" data-width="">HBsAg</th>
                                <th colspan="4" data-field="" data-align="center" data-width="">HCV</th>
                                <th colspan="4" data-field="" data-align="center" data-width="">HIV</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">Sifilis</th>
                            </tr>
                            <tr>
                                <th colspan="2" data-field="" data-align="center" data-width="">CLIA</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">NAT</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">CLIA</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">NAT</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">CLIA</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">NAT</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">CLIA</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">CLIA</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">NAT</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">CLIA</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">NAT</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">CLIA</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">NAT</th>
                                <th colspan="2" data-field="" data-align="center" data-width="">CLIA</th>
                            </tr>
                            <tr>
                                <th data-field="BARU_HBSAG_REAKTIF" data-align="center" data-width="">Reaktif</th>
                                <th data-field="BARU_HBSAG_REPEATED_REAKTIF" data-align="center" data-width="">Repeated</th>
                                <th data-field="BARU_HBSAG_UTRIO_REAKTIF" data-align="center" data-width="">Utrio</th>
                                <th data-field="BARU_DHBV_REAKTIF" data-align="center" data-width="">dHBV</th>
                                <th data-field="BARU_HCV_REAKTIF" data-align="center" data-width="">Reaktif</th>
                                <th data-field="BARU_HCV_REPEATED_REAKTIF" data-align="center" data-width="">Repeated</th>
                                <th data-field="BARU_HCV_UTRIO_REAKTIF" data-align="center" data-width="">Utrio</th>
                                <th data-field="BARU_DHCV_REAKTIF" data-align="center" data-width="">dHCV</th>
                                <th data-field="BARU_HIV_REAKTIF" data-align="center" data-width="">Reaktif</th>
                                <th data-field="BARU_HIV_REPEATED_REAKTIF" data-align="center" data-width="">Repeated</th>
                                <th data-field="BARU_HIV_UTRIO_REAKTIF" data-align="center" data-width="">Utrio</th>
                                <th data-field="BARU_DHIV_REAKTIF" data-align="center" data-width="">dHIV</th>
                                <th data-field="BARU_SIFILIS_REAKTIF" data-align="center" data-width="">Reaktif</th>
                                <th data-field="BARU_SIFILIS_REPEATED_REAKTIF" data-align="center" data-width="">Repeated</th>
                                <th data-field="ULANG_HBSAG_REAKTIF" data-align="center" data-width="">Reaktif</th>
                                <th data-field="ULANG_HBSAG_REPEATED_REAKTIF" data-align="center" data-width="">Repeated</th>
                                <th data-field="ULANG_HBSAG_UTRIO_REAKTIF" data-align="center" data-width="">Utrio</th>
                                <th data-field="ULANG_DHBV_REAKTIF" data-align="center" data-width="">dHBV</th>
                                <th data-field="ULANG_HCV_REAKTIF" data-align="center" data-width="">Reaktif</th>
                                <th data-field="ULANG_HCV_REPEATED_REAKTIF" data-align="center" data-width="">Repeated</th>
                                <th data-field="ULANG_HCV_UTRIO_REAKTIF" data-align="center" data-width="">Utrio</th>
                                <th data-field="ULANG_DHCV_REAKTIF" data-align="center" data-width="">dHCV</th>
                                <th data-field="ULANG_HIV_REAKTIF" data-align="center" data-width="">Reaktif</th>
                                <th data-field="ULANG_HIV_REPEATED_REAKTIF" data-align="center" data-width="">Repeated</th>
                                <th data-field="ULANG_HIV_UTRIO_REAKTIF" data-align="center" data-width="">Utrio</th>
                                <th data-field="ULANG_DHIV_REAKTIF" data-align="center" data-width="">dHIV</th>
                                <th data-field="ULANG_SIFILIS_REAKTIF" data-align="center" data-width="">Reaktif</th>
                                <th data-field="ULANG_SIFILIS_REPEATED_REAKTIF" data-align="center" data-width="">Repeated</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
	</div>
</div>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading-notif" class="label label-important"></span>
	</div>
</div>

<script type="text/javascript">
    var tabel_laporan_sukarela = $('#tabel_laporan_sukarela');
    var tabel_laporan_pengganti = $('#tabel_laporan_pengganti');

	$(document).ready(function() {
        $('.date').datetimepicker({
			language: 'pt-BR',
            format: 'dd-MM-yyyy hh:mm:ss',
            pickTime: true,
            autoclose: true
        });

        $('#tanggal_aftap_awal').val('<?php echo date('d-m-Y') ?>' + ' 00:00:00');
        $('#tanggal_aftap_akhir').val('<?php echo date('d-m-Y') ?>' + ' 23:59:59');

        $('#tanggal_aftap_awal').inputmask({mask: 'd-m-y h:s:s'});
        $('#tanggal_aftap_akhir').inputmask({mask: 'd-m-y h:s:s'});
        $('#tanggal_skrining_awal').inputmask({mask: 'd-m-y h:s:s'});
        $('#tanggal_skrining_akhir').inputmask({mask: 'd-m-y h:s:s'});

        $(document).on('click', '.btn-clear-form', function() {
            $(this).closest('tr').find('input, select').val('');
        });

        $(document).on('click', '#btn_cari', function() {
			loadDataLaporan();
        });
	})

    function loadDataLaporan() {
        var dataform = $('#form_filter').serializeObject();
        $.ajax({
            url: "<?php echo site_url('uptd/laporan_epidemiologi_imltd/load_laporan') ?>",
            type: 'POST',
            dataType: 'JSON',
            data: dataform,
            beforeSend: function () {
                tabel_laporan_sukarela.bootstrapTable('showLoading');
                tabel_laporan_pengganti.bootstrapTable('showLoading');
            },
            success: function (response) {
                if (response.status) {
                    tabel_laporan_sukarela.bootstrapTable('load', response.data_sukarela);
                    tabel_laporan_pengganti.bootstrapTable('load', response.data_pengganti);
                    $('#tabel_laporan_sukarela tr').each(function(i, item) {
                        if (i !== 0) {
                            var result = $(item).find('td:eq(0)').text();
                            console.log(result);
                            if (result === 'JUMLAH') {
                                $(item).closest('tr').css('font-weight', 'bold');
                            } else if (result === '< 18 tahun') {
                                $(item).find('td:eq(0)').attr('title', '0 - 17 tahun');
                                $(item).find('td:eq(1)').attr('title', '0 - 17 tahun');
                            }
                        }
                    });
                    $('#tabel_laporan_pengganti tr').each(function(i, item) {
                        if (i !== 0) {
                            var result = $(item).find('td:eq(0)').text();
                            console.log(result);
                            if (result === 'JUMLAH') {
                                $(item).closest('tr').css('font-weight', 'bold');
                            } else if (result === '< 18 tahun') {
                                $(item).find('td:eq(0)').attr('title', '0 - 17 tahun');
                                $(item).find('td:eq(1)').attr('title', '0 - 17 tahun');
                            }
                        }
                    });
                } else {
                    toastr.warning(response.msg);
                }
            },
            complete: function () {
                tabel_laporan_sukarela.bootstrapTable('hideLoading');
                tabel_laporan_pengganti.bootstrapTable('hideLoading');
            }
        });
    }

    function exportExcel(button, idTabel, fileName) {
        var html = document.getElementById(idTabel).outerHTML;
        var html1 = html.replace(/th style="text-align: left/g, 'th style="text-align: center');
        var html2 = html1.replace(/th style="text-align: right/g, 'th style="text-align: center');
        var url = 'data:application/vnd.ms-excel,' + escape(html2); 
        button.setAttribute('href', url);
        button.setAttribute('download', fileName + '.xls');
        return false;
    }
</script>