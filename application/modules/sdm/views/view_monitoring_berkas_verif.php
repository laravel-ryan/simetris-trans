<style>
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
</style>
<div class="span12">
	<div class="row-fluid">
	    <span class="blinker right" style="padding-bottom: 5px;">SDM - MONITORING VERIFIKASI BERKAS</span>
	</div>
</div>
<div class="span12">
	<div class="row-fluid well">
	    <h4>FORM PENCARIAN BERKAS BELUM DIVERIFIKASI</h4>
	    <div class="row-fluid">
			<form id="frmFilterMasaAktifStr">
			    <table cellpadding="5">
				<tr>
				    <td style="padding-right: 5px;">Jenis Tenaga/Profesi</td>
				    <td style="">
						<label>
						    <input type="radio" id="radioBerkasSipSik" name="jenisBerkas" value="sipsik" checked> <span>SIP / SIK</span>
						</label>
					</td>
					<td>
						<label>
						    <input type="radio" id="radioBerkasStr" name="jenisBerkas" value="str"> <span>STR</span>
						</label>
					</td>
					<td>
						<label>
						    <input type="radio" id="radioBerkasDataPendidikan" name="jenisBerkas" value="pendidikan"> <span>Data Pendidikan</span>
						</label>
					    </td>
				    </td>
				    <td style="padding-left: 2px; padding-right: 5px">
						<button type="button" id="btnLoadKategori" class="btn btn-primary"><i class="icon-file icon-white"></i>Preview</button>
                        <button type="button" id="btnExportExcel" class="btn btn-success"><i class="icon-print icon-white"></i>Export Excel</button>
				    </td>
				</tr>
			    </table>
			</form>
	    </div>
	</div>
</div>
<div class="span3">
	<div class="row-fluid well" style="margin-bottom: 20px;">
	    <div class="row-fluid">
	        <div class="row-fluid wrapper-judul">
	        	<h4 class="judul">KATEGORI BERKAS</h4>
	        </div>
	    </div>
        <div id="daftarKategori" class="row-fluid" hidden>
            <div class="">
                <table id="tblDaftarKategori">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
	</div>
</div>
<div class="span9">
	<div class="row-fluid well" style="margin-bottom: 20px;">
	    <div class="row-fluid">
	        <div class="row-fluid wrapper-judul">
	        	<h4 id="judulTabel" class="judul">DAFTAR BERKAS BELUM DIVERIFIKASI</h4>
	        </div>
	    </div>
	    <div class="row-fluid">
            <div id="daftarBerkasSipSik" hidden>
            </div>
            <div id="daftarBerkasStr" hidden>
            </div>
            <div id="daftarBerkasPendidikan" hidden>
            </div>
	    </div>
	</div>
</div>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false" data-default-loading-modal="">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="loading-notif" class="label label-important">Sedang memproses data. Mohon tunggu.</span>
    </div>
</div>

<script type="text/javascript">
    var hotDaftarBerkasSipSik = $('#daftarBerkasSipSik');
    var hotDaftarBerkasSipSikInstance;
    var hotDaftarBerkasStr = $('#daftarBerkasStr');
    var hotDaftarBerkasStrInstance;
    var hotDaftarBerkasPendidikan = $('#daftarBerkasPendidikan');
    var hotDaftarBerkasPendidikanInstance;
    var jenisBerkas = 'sipsik'
    var kategoriBerkas = '';

    $(document).ready(function () {
        toastr.options = {
            "closeButton": false,
            "debug": false,
            "newestOnTop": false,
            "progressBar": false,
            "positionClass": "toast-bottom-full-width",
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

        init_hot_daftarBerkasSipSik();
        init_hot_daftarBerkasStr();
        init_hot_daftarBerkasPendidikan();

        $('input[type=radio][name=jenisBerkas]').change(function() {
            kategoriBerkas = '';
            console.log(kategoriBerkas);
            jenisBerkas = this.value;
            console.log(jenisBerkas);
        });

        $('#btnLoadKategori').on('click', function(){
            kategoriBerkas = '';
            console.log(kategoriBerkas);
            $('#daftarKategori').show();
            if($('#radioBerkasSipSik').prop('checked') == true) {
                tblDaftarKategori.ajax.url("<?php echo site_url('sdm/monitoring_berkas_verif/loadKategoriSipSik'); ?>");
                reloadJudul('sipsik');
                $('#daftarBerkasSipSik').show();
                $('#daftarBerkasStr').hide();
                $('#daftarBerkasPendidikan').hide();
            } else if ($('#radioBerkasStr').prop('checked') == true) {
                tblDaftarKategori.ajax.url("<?php echo site_url('sdm/monitoring_berkas_verif/loadKategoriStr'); ?>");
                reloadJudul('str');
                $('#daftarBerkasSipSik').hide();
                $('#daftarBerkasStr').show();
                $('#daftarBerkasPendidikan').hide();
            } else if ($('#radioBerkasDataPendidikan').prop('checked') == true) {
                tblDaftarKategori.ajax.url("<?php echo site_url('sdm/monitoring_berkas_verif/loadKategoriDataPendidikan'); ?>");
                reloadJudul('pendidikan');
                $('#daftarBerkasSipSik').hide();
                $('#daftarBerkasStr').hide();
                $('#daftarBerkasPendidikan').show();
            }
            tblDaftarKategori.ajax.reload(function (response) {
                tblDaftarKategori.columns.adjust();
            });
        });

        $('#btnExportExcel').on('click', function(){
            var urldownload = "<?php echo site_url('sdm/monitoring_berkas_verif/exportExcel') ?>" + "?jenisBerkas=" + jenisBerkas + "&kategoriBerkas=" + kategoriBerkas;
            $.fileDownload(urldownload, {
                preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
                failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>"
            });
            return false;
        });

        var tblDaftarKategori = $('#tblDaftarKategori').DataTable({
            scrollY: "320px",
            scrollX: false,
            processing: true,
            serverSide: false,
            paging: false,
            bInfo: false,
            select: true,
            order: [[3, "desc"]],
            dom: 'ltipr',
            "columnDefs":[
               {"orderData": 3, "targets": 0},
               {"visible": false, "targets":2}],
            ajax: {
                url: '<?php echo site_url('sdm/monitoring_berkas_verif/loadKategoriSipSik'); ?>',
                type: 'post',
                dataType: 'json',
                data: function (data, settings) {
                    var frmFilter = $('#frmFilter').serializeObject();
                    var result = $.extend({}, frmFilter, data);
                    return result;
                },
                beforeSend: function() {
                    showLoadingNotification();
                }
            },
            columns: [
                {data: "kategoriText", className: 'col-left nowrap', orderable:true, width:300},
                {data: "jumlah", className: 'col-center nowrap', orderable:true, width:60},
                {data: "kategori", visible:false, orderable:true},
                {data: "order", visible:false, orderable:true},
                {data: "berkas", visible:false, orderable:false},
            ],
            rowCallback: function (row, data, index) {
            },
            initComplete: function (settings, json) {
                hideLoadingNotification();
            },
            drawCallback: function () {
                hideLoadingNotification();
            }
        });

        $(document).on('click', '#tblDaftarKategori tr', function () {
            var currentTr = $(this);
            var rowData = tblDaftarKategori.row(currentTr).data();
            kategoriBerkas = rowData.kategori;
            console.log(kategoriBerkas);
            if (rowData.berkas == 'sipsik') {
                loadDataSipSik(rowData.kategori);
            } else if (rowData.berkas == 'str') {
                loadDataStr(rowData.kategori);
            }
            else if (rowData.berkas == 'pendidikan') {
                loadDataPendidikan(rowData.kategori);
            }
            reloadJudul(rowData.berkas,rowData.kategoriText,rowData.jumlah);
        });
    }); // end of document ready

    function init_hot_daftarBerkasSipSik() {
        hotDaftarBerkasSipSik.handsontable({
            data: [],
            height: 500,
            startRows: 3,
            minRows: 0,
            currentRowClassName: 'currentRow',
            scrollH: 'auto',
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
                idTransSipDokter:'',
                kodePegawai:'',
                jenisKetenagakerjaan:'',
                nip:'',
                namaLengkap:'',
                spesialis:'',
                spesialisText:'',
                smf:'',
                smfText:'',
                tglAwal:'',
                tglAkhir:'',
                isVerif:'',
            },
            colHeaders: [
                'NIP',
                'Nama',
                'Spesialis',
                'KSM',
                'Tgl. Akhir',
            ],
            columns: [
                {data: 'nip', width: 150, type: 'text', readOnly: true},
                {data: 'namaLengkap', width: 240, type: 'text', readOnly: true},
                {data: 'spesialisText', width: 200, type: 'text', readOnly: true},
                {data: 'smfText', width: 150, type: 'text', readOnly: true},
                {data: 'tglAkhir', width: 75, type: 'text', readOnly: true},
            ],
            cells: function (row, col, prop) {
                var cellProperties = {};
                return cellProperties;
            },
            afterSelection: function (r, c, r2, c2) {
            },
        });
        hotDaftarBerkasSipSikInstance = hotDaftarBerkasSipSik.handsontable('getInstance');
    };

    function loadDataSipSik(tipeNakes) {
        $.ajax({
            url: "<?php echo site_url('sdm/monitoring_berkas_verif/loadDataSipSik') ?>",
            type: 'POST',
            dataType: 'json',
            data: {tipeNakes:tipeNakes},
            beforeSend: function() {
                showLoadingNotification();
            }
        })
        .done(function(response) {
            if (response.status == true) {
                hotDaftarBerkasSipSikInstance.loadData(response.data);
            };
            if (response.msg != '') {
                toastr.warning(response.msg);
            }
            hideLoadingNotification();
        });
    };

    function init_hot_daftarBerkasStr() {
        hotDaftarBerkasStr.handsontable({
            data: [],
            height: 500,
            startRows: 3,
            minRows: 0,
            currentRowClassName: 'currentRow',
            scrollH: 'auto',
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
                idStr:'',
                kodePegawai:'',
                nip:'',
                namaLengkap:'',
                profesiSpesialis:'',
                ksm:'',
                tglAwal:'',
                tglAkhir:'',
                isVerif:'',
            },
            colHeaders: [
                'NIP',
                'Nama',
                'Spesialis',
                'KSM',
                'Tgl. Akhir',
            ],
            columns: [
                {data: 'nip', width: 150, type: 'text', readOnly: true},
                {data: 'namaLengkap', width: 240, type: 'text', readOnly: true},
                {data: 'profesiSpesialis', width: 200, type: 'text', readOnly: true},
                {data: 'ksm', width: 150, type: 'text', readOnly: true},
                {data: 'tglAkhir', width: 75, type: 'text', readOnly: true},
            ],
            cells: function (row, col, prop) {
                var cellProperties = {};
                return cellProperties;
            },
            afterSelection: function (r, c, r2, c2) {
            },
        });
        hotDaftarBerkasStrInstance = hotDaftarBerkasStr.handsontable('getInstance');
    };

    function loadDataStr(tipeNakes) {
        $.ajax({
            url: "<?php echo site_url('sdm/monitoring_berkas_verif/loadDataStr') ?>",
            type: 'POST',
            dataType: 'json',
            data: {tipeNakes:tipeNakes},
            beforeSend: function() {
                showLoadingNotification();
            }
        })
        .done(function(response) {
            if (response.status == true) {
                hotDaftarBerkasStrInstance.loadData(response.data);
            };
            if (response.msg != '') {
                toastr.warning(response.msg);
            }
            hideLoadingNotification();
        });
    };

    function init_hot_daftarBerkasPendidikan() {
        hotDaftarBerkasPendidikan.handsontable({
            data: [],
            height: 500,
            startRows: 3,
            minRows: 0,
            currentRowClassName: 'currentRow',
            scrollH: 'auto',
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
                isPegawai:'',
                nip:'',
                nama:'',
                jenjangPendidikan:'',
                rpeTingkat:'',
                jenjangPendidikanText:'',
                tempatPendidikan:'',
                tempatPendidikanText:'',
                mpsKode:'',
                kategoriPendidikan:'',
                mpsNama:'',
                isLulus:'',
                isLulusText:'',
                tglSelesai:'',
                noIjazah:'',
                tglIjazah:'',
                isVerif:'',
            },
            colHeaders: [
                'NIP',
                'Nama',
                'Tempat Pendidikan',
                'Tgl. Selesai',
                'No. Ijazah',
                'Tgl. Ijazah',
                'Status Lulus',
                'Status Verif',
            ],
            columns: [
                {data: 'nip', width: 125, type: 'text', readOnly: true},
                {data: 'nama', width: 210, type: 'text', readOnly: true},
                {data: 'tempatPendidikanText', width: 240, type: 'text', readOnly: true},
                {data: 'tglSelesai', width: 75, type: 'text', readOnly: true},
                {data: 'noIjazah', width: 120, type: 'text', readOnly: true},
                {data: 'tglIjazah', width: 75, type: 'text', readOnly: true},
                {data: 'isLulusText', width: 80, type: 'text', readOnly: true},
            ],
            cells: function (row, col, prop) {
                var cellProperties = {};
                return cellProperties;
            },
            afterSelection: function (r, c, r2, c2) {
            },
        });
        hotDaftarBerkasPendidikanInstance = hotDaftarBerkasPendidikan.handsontable('getInstance');
    };

    function loadDataPendidikan(rpeKode) {
        $.ajax({
            url: "<?php echo site_url('sdm/monitoring_berkas_verif/loadDataPendidikan') ?>",
            type: 'POST',
            dataType: 'json',
            data: {rpeKode:rpeKode},
            beforeSend: function() {
                showLoadingNotification();
            }
        })
        .done(function(response) {
            if (response.status == true) {
                hotDaftarBerkasPendidikanInstance.loadData(response.data);
            };
            if (response.msg != '') {
                toastr.warning(response.msg);
            }
            hideLoadingNotification();
        });
    };

    function reloadJudul(tipeBerkas, kategoriText, jumlah) {
        var text = 'DAFTAR ';
        if (tipeBerkas == 'sipsik') {
            text += 'SIP / SIK ';
        } else if (tipeBerkas == 'str') {
            text += 'STR ';
        } else if (tipeBerkas == 'pendidikan') {
            text += 'DATA PENDIDIKAN '
        }
        text += 'BELUM DIVERIFIKASI';
        if (kategoriText) {
            text += ' (';
            text += kategoriText;
            text += ': ';
            text += jumlah;
            text += ')';
        }
        $('#judulTabel').text(text);
    }
</script>
<script type="text/css" src="<?php echo base_url() ?>assets/css/global/global-function.css"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>