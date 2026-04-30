<style>
    html,body {
        height: 90%;
        margin: 0;
    }
	.tanggal_cari{
		width:60px;
	}
	.modal-extra-width{
		left: 30%;
		width: 80%;
	}
	td > label{
		display: inline;
	}
	.table thead th {
		text-align: center;
		vertical-align: middle;
	}

	.sectionPad {
		padding-bottom: 10px;
	}

	table.fixedCol td:first-child {
		width: 125px;
	}
	.uppercase {
		text-transform: uppercase;
	}
	.handsontable .currentRow {
		background-color: #B8B8CE;
	}
	.handsontable .current {
		background-color: #B8B8CE;
	}
	.handsontable td.deletedRow {
		background:#FF6767  ; 
		/*background:#98D4A3; */
	}
	body {
		padding-bottom: 40px;
	}
	div.wrapper-judul{
		background-color: #333;
		color:#FFFFFF;
		margin: 0px;
		text-align: justify;
		/*width: 1250px;*/
		width: 100%;
	}
	h4.judul{
		display: inline-block;
		margin: 10px;
		padding: 0px;
		color: #FFFFFF;
	}
	.input-num {
		width: 160px;
	}
    table.dataTable td.col-center {
        text-align: center;
    }
    table.dataTable tr{
        background-color: transparent !important;
    }
    table.dataTable tbody tr:hover {
        background-color: #eee !important;
    }
    table.dataTable tbody tr.selected {
        background-color: #fff !important;
    }
    table.dataTable tr {
        cursor: pointer;
    }


	.tabs-left {
	  border-bottom: none;
	  padding-top: 2px;
	}

	.tabs-left>li, .tabs-right>li {
	  float: none;
	  margin-bottom: 2px;
	}
	.tabs-left>li {
	  margin-right: -1px;
	  height: 30px;
	}

	.tabs-left>li.active>a,
	.tabs-left>li.active>a:hover,
	.tabs-left>li.active>a:focus {
	  border-bottom-color: #ddd;
	  border-right-color: transparent;
	}

	.tabs-left>li>a {
	  border-radius: 4px 0 0 4px;
	  margin-right: 0;
	  display:block;
	}
</style>
<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;">SDM - LAPORAN RIWAYAT PEGAWAI</span>
</div>

<div class="span12">
	<div class="row-fluid well" style="padding:15px;">
	    <h4>LAPORAN RIWAYAT PEGAWAI</h4>
	    <div class="row-fluid">
			<form id="frmFilterPegawai">
		        <table>
		            <tr>
		                <td style="width: 100px;">Satuan Kerja</td>
		                <td>
							<?php
								showDropdownSatkerByUserPrivilege('class="form-control input-select2 input-xlarge" id="satuanKerja" name="satuanKerja"><option value="0">-  pilih satuan kerja  -</option');
							?>
		                </td>
		                <td style="padding-left: 20px; padding-right: 5px">Status Pegawai</td>
		                <td>
		                    <?php
		                    	dropdownRefStatusPegawai('class="form-control input-select2 input-xlarge" id="statusPegawai" name="statusPegawai" style="width: 220px;"');
		                    ?>                
		                </td>                
		                <td style="padding-left: 20px; padding-right: 5px">Nama Pegawai</td>
		                <td>
		                    <div style="display: inline-block">
		                        <select id="selectKodePegawai" name="kodePegawai" style="width: 270px;">
		                            <option>--</option>
		                        </select>
		                    </div>
		                </td>
                        <td style="width:80px;text-align:right;">
                            <button type="button" id="btnCari" class="btn btn-primary"><i class="icon-file icon-white"></i>Cari</button>
                        </td>
		            </tr>
		        </table>
			</form>
	    </div>
	</div>
</div>
<div class="span2" style="margin-right: 5px;margin-top:5px">
	<div class="row-fluid well" style="padding:15px;">
        <ul class="nav nav-tabs tabs-left">
            <li id="tabIdentitasPribadi" class="active"><a href="#identitasPribadi" data-toggle="tab">Identitas Pribadi</a></li>
            <li><a href="#kepegawaian" data-toggle="tab">Kepegawaian</a></li>
            <li><a href="#tempatKerja" data-toggle="tab">Tempat Kerja</a></li>
            <li><a href="#riwayatPegawai" data-toggle="tab">Riwayat Pegawai</a></li>
        </ul>
    </div>
</div>
<div class="span10" style="margin-top: 5px;">
    <div class="row-fluid well" style="padding-top:10px;padding-left:15px;padding-right:10px;padding-bottom:15px;">
        <div class="tab-content" style="height:560px;">
            <div class="tab-pane active" id="identitasPribadi">
                <div class="row-fluid">
                    <div class="span10"><h3>Data Identitas Pribadi</h3></div>
                    <button type="button" id="btnExcelIdentitasPribadi" class="btn btn-success"><i class="icon-print icon-white"></i> Export Excel</button>
                    <div id="daftarIdentitasPribadi">
                    </div>
                </div>
            </div>
            <div class="tab-pane" id="kepegawaian">
                <div class="row-fluid">
                    <div class="span10"><h3>Data Kepegawaian</h3></div>
                    <button type="button" id="btnExcelKepegawaian" class="btn btn-success"><i class="icon-print icon-white"></i> Export Excel</button>
                    <div id="daftarKepegawaian">
                    </div>
                </div>
            </div>
            <div class="tab-pane" id="tempatKerja">
                <div class="row-fluid">
                    <div class="span10"><h3>Data Tempat Kerja</h3></div>
                    <button type="button" id="btnExcelTempatKerja" class="btn btn-success"><i class="icon-print icon-white"></i> Export Excel</button>
                    <div id="daftarTempatKerja">
                    </div>
                </div>
            </div>
            <div class="tab-pane" id="riwayatPegawai">
                <div class="row-fluid">
                    <ul class="nav nav-tabs tabs-top">
                        <li id="tabDiklatTeknis" class="active"><a href="#diklatTeknis" data-toggle="tab">Diklat Teknis</a></li>
                        <li id="tabPenghargaan"><a href="#penghargaan" data-toggle="tab">Penghargaan</a></li>
                        <li id="tabSuamiIstri"><a href="#suamiIstri" data-toggle="tab">Suami Istri</a></li>
                        <li id="tabKgb"><a href="#kgb" data-toggle="tab">KGB</a></li>
                        <li id="tabKinerja"><a href="#kinerja" data-toggle="tab">Kinerja</a></li>
                    </ul>
                    <div class="tab-content" style="height:520px;">
                        <div class="tab-pane active" id="diklatTeknis">
                            <div class="row-fluid">
                                <div class="span9"><h3>Diklat Teknis</h3></div>
                                <button type="button" id="btnExcelDiklatTeknis" class="btn btn-success"><i class="icon-print icon-white"></i> Export Excel</button>
                                <div id="daftarDiklatTeknis">
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="penghargaan">
                            <div class="row-fluid">
                                <div class="span9"><h3>Penghargaan</h3></div>
                                <button type="button" id="btnExcelPenghargaan" class="btn btn-success"><i class="icon-print icon-white"></i> Export Excel</button>
                                <div id="daftarPenghargaan">
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="suamiIstri">
                            <div class="row-fluid">
                                <div class="span10"><h3>Suami / Istri</h3></div>
                                <button type="button" id="btnExcelSuamiIstri" class="btn btn-success"><i class="icon-print icon-white"></i> Export Excel</button>
                                <div id="daftarSuamiIstri">
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="kgb">
                            <div class="row-fluid">
                                <div class="span10"><h3>KGB</h3></div>
                                <button type="button" id="btnExcelKgb" class="btn btn-success"><i class="icon-print icon-white"></i> Export Excel</button>
                                <div id="daftarKgb">
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="kinerja">
                            <div class="row-fluid">
                                <div class="span10"><h3>Kinerja</h3></div>
                                <button type="button" id="btnExcelKinerja" class="btn btn-success"><i class="icon-print icon-white"></i> Export Excel</button>
                                <div id="daftarKinerja">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="clearfix"></div>
</div>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false" data-default-loading-modal="">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="loading-notif" class="label label-important">Sedang memproses data. Mohon tunggu.</span>
    </div>
</div>
<script type="text/javascript" src="<?php echo base_url('assets/js/global/jquery.fileDownload.js') ?>"></script>
<script type="text/javascript">
    var hotIdentitasPribadi = $('#daftarIdentitasPribadi');
    var hotIdentitasPribadiInstance;

    var hotKepegawaian = $('#daftarKepegawaian');
    var hotKepegawaianInstance;

    var hotTempatKerja = $('#daftarTempatKerja');
    var hotTempatKerjaInstance;

    var hotDiklatTeknis = $('#daftarDiklatTeknis');
    var hotDiklatTeknisInstance;

    var hotPenghargaan = $('#daftarPenghargaan');
    var hotPengahargaanInstance;

    var hotSuamiIstri = $('#daftarSuamiIstri');
    var hotSuamiIstriInstance;

    var hotKgb = $('#daftarKgb');
    var hotKgbInstance;

    var hotKinerja = $('#daftarKinerja');
    var hotKinerjaInstance;

    $(document).ready(function () {
    	$('#satuanKerja').select2();
    	$('#statusPegawai').select2();
    	$('#selectKodePegawai').select2();
        toastr.options = {
            "closeButton": false,
            "debug": false,
            "newestOnTop": false,
            "progressBar": false,
            "positionClass": "toast-bottom-medium-width",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };
        init_hotIdentitasPribadi();
        init_hotKepegawaian();
        init_hotTempatKerja();
        init_hotDiklatTeknis();
        init_hotPenghargaan();
        init_hotSuamiIstri();
        init_hotKgb();
        init_hotKinerja();

        $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
            var target = $(e.target).attr("href");
            if (target == '#identitasPribadi') {
                loadIdentitasPribadi();
            } else if (target == '#kepegawaian') {
                loadKepegawaian();
            } else if (target == '#tempatKerja') {
                loadTempatKerja();
            } else if (target == '#riwayatPegawai') {
                activeTab('#diklatTeknis');
                loadDiklatTeknis();
            } else if (target == '#diklatTeknis') {
                loadDiklatTeknis();
            } else if (target == '#penghargaan') {
                loadPenghargaan();
            } else if (target == '#suamiIstri') {
                loadSuamiIstri();
            } else if (target == '#kgb') {
                loadKgb();
            } else if (target == '#kinerja') {
                loadKinerja();
            }
        });

        $('#satuanKerja').on('change', function (e) {
        	$('#statusPegawai').select2('data', {id:''});
            $('#selectKodePegawai').select2('data', {id:''});
        	ajaxSelectPegawai();
        });

        $('#statusPegawai').on('change', function (e) {
        	if ($('#satuanKerja').val() == 0) {
        		toastr.warning('Silahkan pilih satuan kerja terlebih dahulu.');
        	} else {
        		ajaxSelectPegawai();
        	}
        });

        $('#btnCari').on('click', function (e) {
            activeTab('#identitasPribadi');
            loadIdentitasPribadi();
        });

        $('#btnExcelIdentitasPribadi').on('click', function(){
            var urldownload = "<?php echo site_url('sdm/laporan_riwayat_pegawai/exportExcelIdentitasPribadi') ?>" + "?unit=" + $('#satuanKerja').val() + "&statusPegawai=" + $('#statusPegawai').val() + "&kodePegawai=" + $('#selectKodePegawai').val();
            $.fileDownload(urldownload, {
                preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
                failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>"
            });
            return false;
        });

        $('#btnExcelKepegawaian').on('click', function(){
            var urldownload = "<?php echo site_url('sdm/laporan_riwayat_pegawai/exportExcelKepegawaian') ?>" + "?unit=" + $('#satuanKerja').val() + "&statusPegawai=" + $('#statusPegawai').val() + "&kodePegawai=" + $('#selectKodePegawai').val();
            $.fileDownload(urldownload, {
                preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
                failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>"
            });
            return false;
        });

        $('#btnExcelTempatKerja').on('click', function(){
            var urldownload = "<?php echo site_url('sdm/laporan_riwayat_pegawai/exportExcelTempatKerja') ?>" + "?unit=" + $('#satuanKerja').val() + "&statusPegawai=" + $('#statusPegawai').val() + "&kodePegawai=" + $('#selectKodePegawai').val();
            $.fileDownload(urldownload, {
                preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
                failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>"
            });
            return false;
        });

        $('#btnExcelDiklatTeknis').on('click', function(){
            var urldownload = "<?php echo site_url('sdm/laporan_riwayat_pegawai/exportExcelDiklatTeknis') ?>" + "?unit=" + $('#satuanKerja').val() + "&statusPegawai=" + $('#statusPegawai').val() + "&kodePegawai=" + $('#selectKodePegawai').val();
            $.fileDownload(urldownload, {
                preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
                failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>"
            });
            return false;
        });

        $('#btnExcelPenghargaan').on('click', function(){
            var urldownload = "<?php echo site_url('sdm/laporan_riwayat_pegawai/exportExcelPenghargaan') ?>" + "?unit=" + $('#satuanKerja').val() + "&statusPegawai=" + $('#statusPegawai').val() + "&kodePegawai=" + $('#selectKodePegawai').val();
            $.fileDownload(urldownload, {
                preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
                failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>"
            });
            return false;
        });

        $('#btnExcelSuamiIstri').on('click', function(){
            var urldownload = "<?php echo site_url('sdm/laporan_riwayat_pegawai/exportExcelSuamiIstri') ?>" + "?unit=" + $('#satuanKerja').val() + "&statusPegawai=" + $('#statusPegawai').val() + "&kodePegawai=" + $('#selectKodePegawai').val();
            $.fileDownload(urldownload, {
                preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
                failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>"
            });
            return false;
        });

        $('#btnExcelKgb').on('click', function(){
            var urldownload = "<?php echo site_url('sdm/laporan_riwayat_pegawai/exportExcelKgb') ?>" + "?unit=" + $('#satuanKerja').val() + "&statusPegawai=" + $('#statusPegawai').val() + "&kodePegawai=" + $('#selectKodePegawai').val();
            $.fileDownload(urldownload, {
                preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
                failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>"
            });
            return false;
        });

        $('#btnExcelKinerja').on('click', function(){
            var urldownload = "<?php echo site_url('sdm/laporan_riwayat_pegawai/exportExcelKinerja') ?>" + "?unit=" + $('#satuanKerja').val() + "&statusPegawai=" + $('#statusPegawai').val() + "&kodePegawai=" + $('#selectKodePegawai').val();
            $.fileDownload(urldownload, {
                preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
                failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>"
            });
            return false;
        });
    }); // end of document ready

    function init_hotIdentitasPribadi() {
        hotIdentitasPribadi.handsontable({
            data: [],
            height: 500,
            startRows: 3,
            minRows: 1,
            currentRowClassName: 'currentRow',
            scrollH: true,
            scrollV: 'auto',
            rowHeaders : true,
            className: 'htCenter',
            multiSelect: false,
            fillHandle: false,
            removeRowPlugin: true,
            enterMoves: {row: 1, col: 0},
            enterBeginsEditing: false,
            rowHeaders: true,
            dataSchema: {
                kodePegawai:'',
                nip:'',
                noKartuPegawai:'',
                nik:'',
                npwp:'',
                email:'',
                nama:'',
                gelarDepan:'',
                gelarBelakang:'',
                jenisKelamin:'',
                tempatLahir:'',
                tanggalLahir:'',
                kodeAgama:'',
                agama:'',
                kodeMarital:'',
                marital:'',
                alamat:'',
                rt:'',
                rw:'',
                kodeKelurahan:'',
                kelurahan:'',
                kodeKecamatan:'',
                kecamatan:'',
                kodeKabupaten:'',
                kabupaten:'',
                kodePropinsi:'',
                propinsi:'',
                kodepos:'',
                hp:'',
                kontakDarurat:'',
                foto:'',
            },
            colHeaders: [
                'NIP/NRP Baru',
                'No. Kartu Pegawai',
                'NIK',
                'NPWP',
                'Email',
                'Nama',
                'Gelar Depan',
                'Gelar Belakang',
                'Jenis Kelamin',
                'Tempat Lahir',
                'Tanggal Lahir',
                'Agama',
                'Status Perkawinan',
                'Alamat',
                'RT',
                'RW',
                'Kelurahan',
                'Kecamatan',
                'Kabupaten',
                'Propinsi',
                'Kode Pos',
                'Telp',
                'Kontak Darurat',
            ],
            columns: [
                {data: 'nip'            , type: 'text', readOnly: true},
                {data: 'noKartuPegawai' , type: 'text', readOnly: true},
                {data: 'nik'            , type: 'text', readOnly: true},
                {data: 'npwp'           , type: 'text', readOnly: true},
                {data: 'email'          , type: 'text', readOnly: true},
                {data: 'nama'           , type: 'text', readOnly: true},
                {data: 'gelarDepan'     , type: 'text', readOnly: true},
                {data: 'gelarBelakang'  , type: 'text', readOnly: true},
                {data: 'jenisKelamin'   , type: 'text', readOnly: true},
                {data: 'tempatLahir'    , type: 'text', readOnly: true},
                {data: 'tanggalLahir'   , type: 'text', readOnly: true},
                {data: 'agama'          , type: 'text', readOnly: true},
                {data: 'marital'        , type: 'text', readOnly: true},
                {data: 'alamat'         , type: 'text', readOnly: true},
                {data: 'rt'             , type: 'text', readOnly: true},
                {data: 'rw'             , type: 'text', readOnly: true},
                {data: 'kelurahan'      , type: 'text', readOnly: true},
                {data: 'kecamatan'      , type: 'text', readOnly: true},
                {data: 'kabupaten'      , type: 'text', readOnly: true},
                {data: 'propinsi'       , type: 'text', readOnly: true},
                {data: 'kodepos'        , type: 'text', readOnly: true},
                {data: 'hp'             , type: 'text', readOnly: true},
                {data: 'kontakDarurat'  , type: 'text', readOnly: true},
            ],
            cells: function (row, col, prop) {
                var cellProperties = {};
                return cellProperties;
            },
        });
        hotIdentitasPribadiInstance = hotIdentitasPribadi.handsontable('getInstance');
    }
    function loadIdentitasPribadi() {
        $.ajax({
            url: "<?php echo site_url('sdm/laporan_riwayat_pegawai/getIdentitasPribadi') ?>",
            type: 'POST',
            dataType: 'json',
            data: {
                unit : $('#satuanKerja').val(),
                statusPegawai : $('#statusPegawai').val(),
                kodePegawai: $('#selectKodePegawai').val()
            },
            beforeSend: function() {
                showLoadingNotification();
            }
        })
        .done(function(response) {
            if (response.status == true) {
                hotIdentitasPribadiInstance.loadData(response.data);
            };
            if (response.msg != '') {
                // toastr.warning(response.msg);
            }
            hideLoadingNotification();
        });
    }

    function init_hotKepegawaian() {
        hotKepegawaian.handsontable({
            data: [],
            height: 500,
            startRows: 3,
            minRows: 1,
            currentRowClassName: 'currentRow',
            scrollH: true,
            scrollV: 'auto',
            rowHeaders : true,
            className: 'htCenter',
            multiSelect: false,
            fillHandle: false,
            removeRowPlugin: true,
            enterMoves: {row: 1, col: 0},
            enterBeginsEditing: false,
            rowHeaders: true,
            dataSchema: {
                nip:'',
                kodePegawai:'',
                namaPegawai:'',
                tmtCpns:'',
                tmtPns:'',
                tanggalMasuk:'',
                statusPegawai:'',
                golongan:'',
                tmtGolongan:'',
                masaKerjaGolongan:'',
                tmtKgbTerakhir:'',
                satker:'',
                pendidikanDiangkat:'',
                statusTubel:'',
                fileSKGolonganPegawai:'',
		id_gol:''
            },
            colHeaders: [
                'NIP',
                'Nama',
                'Pendidikan Diangkat',
                'TMT CPNS',
                'TMT PNS',
                'TMT Masuk RS',
                'Status Kepegawaian',
                'Status Tugas Belajar',
                'Golongan Terakhir',
                'TMT Golongan Terakhir',
                'Masa Kerja Golongan',
                'TMT KGB Terakhir',
                'Satuan Kerja',
                'Dokumen',
            ],
            columns: [
                {data: 'nip'                , type: 'text', readOnly: true},
                {data: 'namaPegawai'        , type: 'text', readOnly: true},
                {data: 'pendidikanDiangkat' , type: 'text', readOnly: true},
                {data: 'tmtCpns'            , type: 'text', readOnly: true},
                {data: 'tmtPns'             , type: 'text', readOnly: true},
                {data: 'tanggalMasuk'       , type: 'text', readOnly: true},
                {data: 'statusPegawai'      , type: 'text', readOnly: true},
                {data: 'statusTubel'        , type: 'text', readOnly: true},
                {data: 'golongan'           , type: 'text', readOnly: true},
                {data: 'tmtGolongan'        , type: 'text', readOnly: true},
                {data: 'masaKerjaGolongan'  , type: 'text', readOnly: true},
                {data: 'tmtKgbTerakhir'     , type: 'text', readOnly: true},
                {data: 'satker'             , type: 'text', readOnly: true},
                {data: 'fileSKGolonganPegawai', type: 'text', readOnly: true},
            ],
            cells: function (row, col, prop) {
                // var cellProperties = {};
                // return cellProperties;
                this.renderer = tabelRenderRiwayatKepegawaian;
            },
        });
        hotKepegawaianInstance = hotKepegawaian.handsontable('getInstance');
    }
    // RENDER HANDS ON TABLE
	function tabelRenderRiwayatKepegawaian(instance, td, row, col, prop, value, cellProperties) {
        if (cellProperties.type === 'checkbox') {
            Handsontable.CheckboxCell.renderer.apply(this, arguments);
        } else if (cellProperties.type === 'numeric') {
            Handsontable.NumericCell.renderer.apply(this, arguments);
        } else if (cellProperties.type === 'date') {
            Handsontable.DateCell.renderer.apply(this, arguments);
        } else if (cellProperties.type === 'autocomplete') {
            Handsontable.AutocompleteCell.renderer.apply(this, arguments);
            td.title = 'Ketik untuk menampilkan pilihan...';
        } else {
            Handsontable.TextCell.renderer.apply(this, arguments);
        }
        ;

        // styling readonly
        if (cellProperties.readOnly === true) {
            td.className = 'readOnly';
        }
        ;
        // styling center
        if (cellProperties.align === 'center') {
            td.style.textAlign = 'center';
        }
        ;
        // styling center
        if (cellProperties.align === 'right') {
            td.style.textAlign = 'right';
        }
        ;

        // styling bg color
        if (cellProperties.backgroundColor) {
            td.style.backgroundColor = cellProperties.backgroundColor;
        }
        ;
        
        var data = instance.getDataAtRow(row);
        if(prop == 'fileSKGolonganPegawai'){
			var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
			$(td).empty().append($icon);
			$(td).css({'cursor': 'pointer', 'text-align': 'center'});
			$(td).addClass('btn-warning');
		}

        $(td).on('click', function (e) {
			var selectedCell = hotKepegawaianInstance.getSelected();
            var selectedRow = selectedCell[0];
            var selectedCol = selectedCell[1];
            var selectedProp = instance.colToProp(selectedCol);
            var selectedData = hotKepegawaianInstance.getDataAtRow(selectedRow);
            var idTrans = selectedData.id_gol;

			if(selectedProp == 'fileSKGolonganPegawai') {
                var params = '';
                params += 'idTrans=' + idTrans;
                
                window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileSKKenaikanPangkat'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
            }
			e.stopImmediatePropagation();
		});
    }

    
    function loadKepegawaian() {
        $.ajax({
            url: "<?php echo site_url('sdm/laporan_riwayat_pegawai/getKepegawaian') ?>",
            type: 'POST',
            dataType: 'json',
            data: {
                unit : $('#satuanKerja').val(),
                statusPegawai : $('#statusPegawai').val(),
                kodePegawai: $('#selectKodePegawai').val()
            },
            beforeSend: function() {
                showLoadingNotification();
            }
        })
        .done(function(response) {
            if (response.status == true) {
                hotKepegawaianInstance.loadData(response.data);
            };
            if (response.msg != '') {
                // toastr.warning(response.msg);
            }
            hideLoadingNotification();
        });
    }

    function init_hotTempatKerja() {
        hotTempatKerja.handsontable({
            data: [],
            height: 500,
            startRows: 3,
            minRows: 1,
            currentRowClassName: 'currentRow',
            scrollH: true,
            scrollV: 'auto',
            rowHeaders : true,
            className: 'htCenter',
            multiSelect: false,
            fillHandle: false,
            removeRowPlugin: true,
            enterMoves: {row: 1, col: 0},
            enterBeginsEditing: false,
            rowHeaders: true,
            dataSchema: {
                id:'',
                nip:'',
                kodePegawai:'',
                namaPegawai:'',
                tglTugasUnitKerja:'',
                tglTmt:'',
                Direktorat:'',
                Satker:'',
                SubBagian:'',
                unitKerja:'',
            },
            colHeaders: [
                'NIP',
                'NAMA',
                'Tgl. Tugas di Unit Kerja',
                'TMT Jabatan',
                'Direktorat',
                'Satuan Kerja',
                'Sub Satuan Kerja',
                'Unit Kerja',
            ],
            columns: [
                {data: 'nip'                , type: 'text', readOnly: true},
                {data: 'namaPegawai'        , type: 'text', readOnly: true},
                {data: 'tglTugasUnitKerja'  , type: 'text', readOnly: true},
                {data: 'tglTmt'             , type: 'text', readOnly: true},
                {data: 'Direktorat'         , type: 'text', readOnly: true},
                {data: 'Satker'             , type: 'text', readOnly: true},
                {data: 'SubBagian'          , type: 'text', readOnly: true},
                {data: 'unitKerja'          , type: 'text', readOnly: true},
            ],
            cells: function (row, col, prop) {
                var cellProperties = {};
                return cellProperties;
            },
        });
        hotTempatKerjaInstance = hotTempatKerja.handsontable('getInstance');
    }
    function loadTempatKerja() {
        $.ajax({
            url: "<?php echo site_url('sdm/laporan_riwayat_pegawai/getTempatKerja') ?>",
            type: 'POST',
            dataType: 'json',
            data: {
                unit : $('#satuanKerja').val(),
                statusPegawai : $('#statusPegawai').val(),
                kodePegawai: $('#selectKodePegawai').val()
            },
            beforeSend: function() {
                showLoadingNotification();
            }
        })
        .done(function(response) {
            if (response.status == true) {
                hotTempatKerjaInstance.loadData(response.data);
            };
            if (response.msg != '') {
                // toastr.warning(response.msg);
            }
            hideLoadingNotification();
        });
    }

    function init_hotDiklatTeknis() {
        hotDiklatTeknis.handsontable({
            data: [],
            height: 480,
            startRows: 3,
            minRows: 1,
            colWidths: [70, 120, 170, 250, 300, 120, 120, 120, 100, 70],
            currentRowClassName: 'currentRow',
            scrollH: true,
            scrollV: true,
            rowHeaders : true,
            className: 'htCenter',
            multiSelect: false,
            fillHandle: false,
            removeRowPlugin: true,
            enterMoves: {row: 1, col: 0},
            enterBeginsEditing: false,
            rowHeaders: true,
            dataSchema: {
                id:'',
                nipLama:'',
                nipBaru:'',
                kodePegawai:'',
                namaPegawai:'',
                kategori:'',
                kodeKategori:'',
                kategori:'',
                namaPelatihan:'',
                penyelenggara:'',
                kodeNegara:'',
                negara:'',
                kodeJenisPelatihan:'',
                jenisPelatihan:'',
                tahunSertifikat:'',
                jumlahJam:'',
                fileSertifikat:''
            },
            colHeaders: [
                'NIP Lama',
                'NIP Baru',
                'Nama',
                'Kategori',
                'Nama Pelatihan',
                'Lembaga Pelaksana',
                'Negara Pelaksana',
                'Jenis Pelatihan',
                'Tahun Sertifikat',
                'Jam',
                'Dokumen',
            ],
            columns: [
                {data: 'nipLama'        , type: 'text', readOnly: true},
                {data: 'nipBaru'        , type: 'text', readOnly: true},
                {data: 'namaPegawai'    , type: 'text', readOnly: true},
                {data: 'kategori'       , type: 'text', readOnly: true},
                {data: 'namaPelatihan'  , type: 'text', readOnly: true},
                {data: 'penyelenggara'  , type: 'text', readOnly: true},
                {data: 'negara'         , type: 'text', readOnly: true},
                {data: 'jenisPelatihan' , type: 'text', readOnly: true},
                {data: 'tahunSertifikat', type: 'text', readOnly: true},
                {data: 'jumlahJam'      , type: 'text', readOnly: true},
                {data: 'fileSertifikat', type: 'text', readOnly: true},
            ],
            cells: function (row, col, prop) {
                // var cellProperties = {};
                // return cellProperties;
                this.renderer = tabelRenderRiwayatDiklatTeknis;
            },
        });
        hotDiklatTeknisInstance = hotDiklatTeknis.handsontable('getInstance');
    }
    // RENDER HANDS ON TABLE
	function tabelRenderRiwayatDiklatTeknis(instance, td, row, col, prop, value, cellProperties) {
        if (cellProperties.type === 'checkbox') {
            Handsontable.CheckboxCell.renderer.apply(this, arguments);
        } else if (cellProperties.type === 'numeric') {
            Handsontable.NumericCell.renderer.apply(this, arguments);
        } else if (cellProperties.type === 'date') {
            Handsontable.DateCell.renderer.apply(this, arguments);
        } else if (cellProperties.type === 'autocomplete') {
            Handsontable.AutocompleteCell.renderer.apply(this, arguments);
            td.title = 'Ketik untuk menampilkan pilihan...';
        } else {
            Handsontable.TextCell.renderer.apply(this, arguments);
        }
        ;

        // styling readonly
        if (cellProperties.readOnly === true) {
            td.className = 'readOnly';
        }
        ;
        // styling center
        if (cellProperties.align === 'center') {
            td.style.textAlign = 'center';
        }
        ;
        // styling center
        if (cellProperties.align === 'right') {
            td.style.textAlign = 'right';
        }
        ;

        // styling bg color
        if (cellProperties.backgroundColor) {
            td.style.backgroundColor = cellProperties.backgroundColor;
        }
        ;
        
        var data = instance.getDataAtRow(row);
        if(prop == 'fileSertifikat'){
			var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Berkas';
			$(td).empty().append($icon);
			$(td).css({'cursor': 'pointer', 'text-align': 'center'});
			$(td).addClass('btn-warning');
		}

        $(td).on('click', function (e) {
			var selected = instance.getSelected()
						, currentRow = selected[0]
						, currentCol = selected[1]
						, currentProp = instance.colToProp(currentCol)
						, transId = instance.getDataAtRowProp(currentRow, 'id')
						, transIdDet=instance.getDataAtRowProp(currentRow, 'idDet')
						, tipe=instance.getDataAtRowProp(currentRow, 'constType')
						, allowEdit=instance.getDataAtRowProp(currentRow, 'allowEdit')
						, verif=instance.getDataAtRowProp(currentRow, 'verif');
						var params = '';
					    params += 'transId=' + transId;
					    params += '&transIdDet=' + transIdDet;
					    params += '&tipe=' + tipe;
			if(currentProp == 'fileSertifikat'){
				window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFilePelatihan'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
				// transId=4363&transIdDet=11724&tipe=surtug
			}
			e.stopImmediatePropagation();
		});
    }
    function loadDiklatTeknis() {
        $.ajax({
            url: "<?php echo site_url('sdm/laporan_riwayat_pegawai/getDiklatTeknis') ?>",
            type: 'POST',
            dataType: 'json',
            data: {
                kodePegawai: $('#selectKodePegawai').val()
            },
            beforeSend: function() {
                showLoadingNotification();
            }
        })
        .done(function(response) {
            if (response.status == true) {
                hotDiklatTeknisInstance.loadData(response.data);
            };
            if (response.msg != '') {
                toastr.warning(response.msg);
            }
            hideLoadingNotification();
        });
    }

    function init_hotPenghargaan() {
        hotPenghargaan.handsontable({
            data: [],
            height: 480,
            startRows: 3,
            minRows: 1,
            currentRowClassName: 'currentRow',
            scrollH: true,
            scrollV: 'auto',
            rowHeaders : true,
            className: 'htCenter',
            multiSelect: false,
            fillHandle: false,
            removeRowPlugin: true,
            enterMoves: {row: 1, col: 0},
            enterBeginsEditing: false,
            rowHeaders: true,
            dataSchema: {
                id:'',
                nipLama:'',
                nipBaru:'',
                kodePegawai:'',
                namaPegawai:'',
                kodePelaksana:'',
                namaPelaksana:'',
                kodeJenisPenghargaan:'',
                jenisPenghargaan:'',
                tandaJasa:'',
                noSk:'',
                tglSk:'',
                ket:'',
            },
            colHeaders: [
                'NIP Lama',
                'NIP Baru',
                'Nama',
                'Instansi Pelaksana',
                'Jenis Penghargaan',
                'Tanda Jasa',
                'No. SK',
                'Tanggal SK',
                'Keterangan',
            ],
            columns: [
                {data: 'nipLama'            , type: 'text', readOnly: true},
                {data: 'nipBaru'            , type: 'text', readOnly: true},
                {data: 'namaPegawai'        , type: 'text', readOnly: true},
                {data: 'namaPelaksana'      , type: 'text', readOnly: true},
                {data: 'jenisPenghargaan'   , type: 'text', readOnly: true},
                {data: 'tandaJasa'          , type: 'text', readOnly: true},
                {data: 'noSk'               , type: 'text', readOnly: true},
                {data: 'tglSk'              , type: 'text', readOnly: true},
                {data: 'ket'                , type: 'text', readOnly: true},
            ],
            cells: function (row, col, prop) {
                var cellProperties = {};
                return cellProperties;
            },
        });
        hotPenghargaanInstance = hotPenghargaan.handsontable('getInstance');
    }
    function loadPenghargaan() {
        $.ajax({
            url: "<?php echo site_url('sdm/laporan_riwayat_pegawai/getPenghargaan') ?>",
            type: 'POST',
            dataType: 'json',
            data: {
                kodePegawai: $('#selectKodePegawai').val()
            },
            beforeSend: function() {
                showLoadingNotification();
            }
        })
        .done(function(response) {
            if (response.status == true) {
                hotPenghargaanInstance.loadData(response.data);
            };
            if (response.msg != '') {
                // toastr.warning(response.msg);
            }
            hideLoadingNotification();
        });
    }

    function init_hotSuamiIstri() {
        hotSuamiIstri.handsontable({
            data: [],
            height: 480,
            startRows: 3,
            minRows: 1,
            currentRowClassName: 'currentRow',
            scrollH: true,
            scrollV: 'auto',
            rowHeaders : true,
            className: 'htCenter',
            multiSelect: false,
            fillHandle: false,
            removeRowPlugin: true,
            enterMoves: {row: 1, col: 0},
            enterBeginsEditing: false,
            rowHeaders: true,
            dataSchema: {
                kodePasangan:'',
                nipLama:'',
                nipBaru:'',
                kodePegawai:'',
                namaPegawai:'',
                jenisKelamin:'',
                kodeMarital:'',
                marital:'',
                noKarisKarsu:'',
                namaPasangan:'',
                nikPasangan:'',
                tempatLahirPasangan:'',
                tanggalLahirPasangan:'',
                tanggalPernikahan:'',
                noAktaPernikahan:'',
                alamatPasangan:'',
                hpPasangan:'',
                kodePekerjaanPasangan:'',
                pekerjaanPasangan:'',
                nipPasangan:'',
            },
            colHeaders: [
                'NIP Lama',
                'NIP Baru',
                'Nama',
                'Jenis Kelamin',
                'Status Menikah',
                'No. Karis / Karsu',
                'Nama Suami / Istri',
                'NIK Suami / Istri',
                'Tempat Lahir',
                'Tanggal Lahir',
                'No. Akte Pernikahan',
                'Alamat Suami / Istri',
                'HP Suami / Istri',
                'Pekerjaan',
                'NIP Suami / Istri',
            ],
            columns: [
                {data: 'nipLama'        , type: 'text', readOnly: true},
                {data: 'nipBaru'        , type: 'text', readOnly: true},
                {data: 'namaPegawai'    , type: 'text', readOnly: true},
                {data: 'jenisKelamin'       , type: 'text', readOnly: true},
                {data: 'marital'  , type: 'text', readOnly: true},
                {data: 'noKarisKarsu'  , type: 'text', readOnly: true},
                {data: 'namaPasangan'         , type: 'text', readOnly: true},
                {data: 'nikPasangan' , type: 'text', readOnly: true},
                {data: 'tempatLahirPasangan', type: 'text', readOnly: true},
                {data: 'tanggalLahirPasangan', type: 'text', readOnly: true},
                {data: 'noAktaPernikahan', type: 'text', readOnly: true},
                {data: 'alamatPasangan', type: 'text', readOnly: true},
                {data: 'hpPasangan', type: 'text', readOnly: true},
                {data: 'pekerjaanPasangan', type: 'text', readOnly: true},
                {data: 'nipPasangan', type: 'text', readOnly: true},
            ],
            cells: function (row, col, prop) {
                var cellProperties = {};
                return cellProperties;
            },
        });
        hotSuamiIstriInstance = hotSuamiIstri.handsontable('getInstance');
    }
    function loadSuamiIstri() {
        $.ajax({
            url: "<?php echo site_url('sdm/laporan_riwayat_pegawai/getSuamiIstri') ?>",
            type: 'POST',
            dataType: 'json',
            data: {
                kodePegawai: $('#selectKodePegawai').val()
            },
            beforeSend: function() {
                showLoadingNotification();
            }
        })
        .done(function(response) {
            if (response.status == true) {
                hotSuamiIstriInstance.loadData(response.data);
            };
            if (response.msg != '') {
                // toastr.warning(response.msg);
            }
            hideLoadingNotification();
        });
    }

    function init_hotKgb() {
        hotKgb.handsontable({
            data: [],
            height: 480,
            startRows: 3,
            minRows: 1,
            currentRowClassName: 'currentRow',
            scrollH: true,
            scrollV: 'auto',
            rowHeaders : true,
            className: 'htCenter',
            multiSelect: false,
            fillHandle: false,
            removeRowPlugin: true,
            enterMoves: {row: 1, col: 0},
            enterBeginsEditing: false,
            rowHeaders: true,
            dataSchema: {
                id:'',
                nipLama:'',
                nipBaru:'',
                kodePegawai:'',
                namaPegawai:'',
                jabatan:'',
                eselon:'',
                noSk:'',
                tanggalSk:'',
                tanggalTmt:'',
                tanggalMasukUnit:'',
                pak:'',
                tanggalPak:'',
                instansiBekerja:'',
                organisasiKerja:'',
                satuanKerja:'',
                satuanOrganisasi:'',
            },
            colHeaders: [
                'NIP Lama',
                'NIP Baru',
                'Nama',
                'Jabatan',
                'Eselon',
                'No. SK',
                'Tanggal SK',
                'TMT Jabatan',
                'Tanggal Masuk Unit',
                'PAK',
                'Tanggal PAK',
                'Instansi Bekerja',
                'Organisasi Kerja',
                'Satuan Kerja',
                'Satuan Organisasi',
            ],
            columns: [
                {data: 'nipLama'            , type: 'text', readOnly: true},
                {data: 'nipBaru'            , type: 'text', readOnly: true},
                {data: 'namaPegawai'        , type: 'text', readOnly: true},
                {data: 'jabatan'            , type: 'text', readOnly: true},
                {data: 'eselon'             , type: 'text', readOnly: true},
                {data: 'noSk'               , type: 'text', readOnly: true},
                {data: 'tanggalSk'          , type: 'text', readOnly: true},
                {data: 'tanggalTmt'         , type: 'text', readOnly: true},
                {data: 'tanggalMasukUnit'   , type: 'text', readOnly: true},
                {data: 'pak'                , type: 'text', readOnly: true},
                {data: 'tanggalPak'         , type: 'text', readOnly: true},
                {data: 'instansiBekerja'    , type: 'text', readOnly: true},
                {data: 'organisasiKerja'    , type: 'text', readOnly: true},
                {data: 'satuanKerja'        , type: 'text', readOnly: true},
                {data: 'satuanOrganisasi'   , type: 'text', readOnly: true},
            ],
            cells: function (row, col, prop) {
                var cellProperties = {};
                return cellProperties;
            },
        });
        hotKgbInstance = hotKgb.handsontable('getInstance');
    }
    function loadKgb() {
        $.ajax({
            url: "<?php echo site_url('sdm/laporan_riwayat_pegawai/getKgb') ?>",
            type: 'POST',
            dataType: 'json',
            data: {
                kodePegawai: $('#selectKodePegawai').val()
            },
            beforeSend: function() {
                showLoadingNotification();
            }
        })
        .done(function(response) {
            if (response.status == true) {
                hotKgbInstance.loadData(response.data);
            };
            if (response.msg != '') {
                // toastr.warning(response.msg);
            }
            hideLoadingNotification();
        });
    }

    function init_hotKinerja() {
        hotKinerja.handsontable({
            data: [],
            height: 480,
            startRows: 3,
            minRows: 1,
            currentRowClassName: 'currentRow',
            scrollH: true,
            scrollV: 'auto',
            rowHeaders : true,
            className: 'htCenter',
            multiSelect: false,
            fillHandle: false,
            removeRowPlugin: true,
            enterMoves: {row: 1, col: 0},
            enterBeginsEditing: false,
            rowHeaders: true,
            dataSchema: {
                id:'',
                nipLama:'',
                nipBaru:'',
                kodePegawai:'',
                namaPegawai:'',
                kodeJenis:'',
                jenis:'',
                mulai:'',
                akhir:'',
                nilai:'',
            },
            colHeaders: [
                'NIP Lama',
                'NIP Baru',
                'Nama',
                'Jenis',
                'Tanggal Mulai',
                'Tanggal Selesai',
                'Nilai',
            ],
            columns: [
                {data: 'nipLama'    , type: 'text', readOnly: true},
                {data: 'nipBaru'    , type: 'text', readOnly: true},
                {data: 'namaPegawai', type: 'text', readOnly: true},
                {data: 'jenis'      , type: 'text', readOnly: true},
                {data: 'mulai'      , type: 'text', readOnly: true},
                {data: 'akhir'      , type: 'text', readOnly: true},
                {data: 'nilai'      , type: 'text', readOnly: true},
            ],
            cells: function (row, col, prop) {
                var cellProperties = {};
                return cellProperties;
            },
        });
        hotKinerjaInstance = hotKinerja.handsontable('getInstance');
    }
    function loadKinerja() {
        $.ajax({
            url: "<?php echo site_url('sdm/laporan_riwayat_pegawai/getKinerja') ?>",
            type: 'POST',
            dataType: 'json',
            data: {
                kodePegawai: $('#selectKodePegawai').val()
            },
            beforeSend: function() {
                showLoadingNotification();
            }
        })
        .done(function(response) {
            if (response.status == true) {
                hotKinerjaInstance.loadData(response.data);
            };
            if (response.msg != '') {
                // toastr.warning(response.msg);
            }
            hideLoadingNotification();
        });
    }

    function optionsPegawai(data, allowAll) {
        html = '';
        if (typeof allowAll !== 'undefined' && allowAll == false) {
            html = '<option value="">-- silahkan pilih --</option>';
        } else {
            html = '<option value="">-- semua --</option>';
        }

        $.each(data, function (i, x) {
            html += '<option value="' + x.kodePegawai + '">' + x.namaPegawai + '</option>';
        });

        return html;
    }

    function ajaxSelectPegawai() {
   		$.ajax({
			url: '<?php echo site_url('sdm/laporan_riwayat_pegawai/loadDataPegawaiByUnit') ?>',
			type: 'post',
			dataType: 'json',
			data: { 
				unit : $('#satuanKerja').val(),
				status : $('#statusPegawai').val(),
			},
			beforeSend: function (xhr) {
				showLoadingNotification();
			},
			success: function (response) {
				if(response.status){
					$('#selectKodePegawai').html(optionsPegawai(response.data));
				}
				hideLoadingNotification();
			},
			error: function (xhr) {
				// toastr.warning('Terjadi kesalahan.');
			},
			complete: function (jqXHR) {
				hideLoadingNotification();
			}
		});
    }

    function activeTab(tab){
        $('.nav-tabs a[href="' + tab + '"]').tab('show');
    }
</script>
<script type="text/css" src="<?php echo base_url() ?>assets/css/global/global-function.css"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>