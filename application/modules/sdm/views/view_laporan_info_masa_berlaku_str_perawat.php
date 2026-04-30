<link href="<?php echo base_url('assets/css/bootstrap-multiselect.css') ?>" rel="stylesheet">
<?php
if (empty($bootstrap3)) {

    echo '<link href="' . base_url("assets/css/bootstrap-multiselect-ext-bs2.css") . '" rel="stylesheet">';
}
?>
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
	div.wrapper-judul {
		margin: 0px;
		text-align: left;
		background-image: -moz-linear-gradient(top, #770000, #FF0000);
		background-image: -webkit-linear-gradient(top, #770000, #FF0000);
		background-image: linear-gradient(to bottom, #770000, #FF0000);
	}
	h4.judul {
		display: inline-block;
		margin: 10px;
		padding: 0px;
		text-shadow: 2px 2px 8px palevioletred;
	}
	span#loading-notif::after {
		content: '\A';
		white-space: pre;
	}
.input-append .add-on, .input-prepend .add-on {
	margin-top: 0px;
}

</style>
<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;">SDM - Laporan Info Masa Berlaku STR/SIP/SIK Perawat</span>
</div>
<div class="row">
	<!-- <ul id="myTab" class="nav nav-tabs nav-well">
		<li id="RegistrasiDonorLi" class="active"><a href="#lapRegistrasiDonor" id="RegistrasiDonor" class="" data-toggle="tab">LAPORAN UPTD</a></li>	    
	</ul> -->
	<div id="myTabContent" class="tab-content well">

		<div class="tab-pane active" id="lapRegistrasiDonor">
			<form id="frmFilterMasaAktifStr">
				<table cellpadding="5">
				<tr>
					<td style="padding-right: 5px;">Jenis Info Laporan</td>
					<td colspan="2">
					<!--<label class="checkbox inline">-->
					<!-- <label>
						<input type="radio" id="radNakerDokter" name="tipeNaker" value="1" checked> <span>Dokter</span>
					</label>
					&nbsp;
					&nbsp;
					<label>
						<input type="radio" id="radNakerPerawat" name="tipeNaker" value="3"> <span>Perawat</span>
					</label>
					&nbsp;
					&nbsp;
					<label>
						<input type="radio" id="radNakerLain" name="tipeNaker" value="4"> <span>Tenaga Medis Lainnya</span>
					</label> -->
					<input type="hidden" id="radNakerDokter" name="tipeNaker" value="3" checked>
					<input type="hidden" id="pilihanDokterIjinSSK" name="pilihanIjinSSK" value="perawat" checked>

						<label>
							<input type="radio" id="radLapSTR" name="tipeLaporan" value="1" checked> <span>STR</span>
						</label>
						&nbsp;
						&nbsp;
						<label>
							<input type="radio" id="radLapSIP" name="tipeLaporan" value="2"> <span>SIP/SIK</span>
						</label>
					</td>
				</tr>
				<tr>
					<td>
						<label>
							<input type="radio" name="tipePeriode" value="periodeMasaAktif" checked>
							&nbsp;Akan berakhir dalam
						</label>
						</td>
					<td colspan="2">
					<select id="selectPeriodeFilterMasaAktifStr" name="periodeFilter">
						<option value="" selected>--Semua--</option>
						<option value="beluminput">Belum Input</option>
						<option value="3">3 Bulan</option>
						<option value="6">6 Bulan</option>
					</select>
					</td>
					<!-- <td style="padding-left: 2px; padding-right: 5px">
					<button type="button" id="btnPreviewMasaAktifStr" class="btn btn-primary"><i class="icon-file icon-white"></i>Preview</button>
					</td> -->
					<td>
					</td>
				</tr>
				<tr>
					<td>
						<label>
							<input type="radio" name="tipePeriode" value="periodeTanggal">
							&nbsp;Tanggal Aktif
						</label>
						</td>
					<td colspan="2">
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
					</td>
					<!-- <td style="padding-left: 2px; padding-right: 5px">
					<button type="button" id="btnPreviewMasaAktifStr" class="btn btn-primary"><i class="icon-file icon-white"></i>Preview</button>
					</td> -->
					<td style="padding-left: 20px; padding-right: 5px">
						<div class="btn-group">
							<button type="button" id="btnPreviewMasaAktifStr" class="btn btn-primary"><i class="icon-file icon-white"></i>Preview</button>
							<button type="button" id="downloadExcel" class="btn btn-success" ><i class="icon-print icon-white"></i>Cetak Excel</button>
							<button type="button" id="downloadAllFiles" class="btn btn-warning" ><i class="icon-file icon-white"></i>Download File</button>
						</div>
					</td>
				</tr>
				</table>
			</form>				
			<div class="wrapper-judul">
			<h4 class="judul">Daftar <span id="statusNakerText"></span> <span id="titleTbl">Yang Akan Habis Masa Berlaku</span> (Jumlah Data: <span id="numRowsInfoStr"></span>)</h4>
			</div>
			<div id="tabelKinerjaUserAftap"></div>
			<div id="tabelKinerjaUserAftap2"></div>
			<div class="" style="margin-left: 0px; margin-bottom: 20px;">
				<div id="htContentMasaAktifStr"></div>
			</div>
		</div>	            

	</div>
</div>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading-notif" class="label label-important">Sistem sedang memproses data, silakan tunggu sejenak...</span>
	</div>
</div>
<!-- <script src="https://handsontable.com/docs/8.2.0/scripts/jquery.min.js"></script> -->
<!-- <script src="https://cdn.jsdelivr.net/npm/handsontable@8.2.0/dist/handsontable.full.min.js"></script> -->
<!-- <script type="text/javascript" src="<?=base_url()?>assets/handsontable.full.min.js" ></script> -->
<!-- <link type="text/css" rel="stylesheet" href="https://cdn.jsdelivr.net/npm/handsontable@8.2.0/dist/handsontable.full.min.css"> -->

<!-- <link type="text/css" rel="stylesheet" href="https://cdn.jsdelivr.net/npm/handsontable/dist/handsontable.full.min.css">
<script src="https://cdn.jsdelivr.net/npm/handsontable/dist/handsontable.full.min.js"></script> -->


<script  type="text/javascript">
	var optionLaporan;

    $(document).ready(function () {
		// global var _mMasaAktifStr defined in view_trans_penugasan_pegawai_remake
		_mMasaAktifStr = new mMasaAktifStr;

		_mMasaAktifStr.initTable();
		// _mMasaAktifStr.ajaxLoadMasaAktifStr(function (response) {
		// 	var $elm = $('[name="tipeLaporan"]:checked');
		// 	optionLaporan=1;
		// 	var statusText = $elm.next('span').text();
		// 	$('#statusNakerText').text(statusText);
		// 	$('#numRowsInfoStr').text(response.numRows);
			
		// 	_mMasaAktifStr.$htInstance.selectCell(0, 0);
		// 	_mMasaAktifStr.$htInstance.loadData(response.data);
		// 	$('a#tabMasaAktifStr').addClass('blinkTab label-warning');
			
		// });


		$(document).on('click', '#btnPreviewMasaAktifStr', function () {
			var value = $('input:radio[name="tipeLaporan"]:checked').val();

			if(value == 2){
				_mMasaAktifStr.ajaxLoadMasaAktifSipDokter(function (response) {
					// historyTitleMasaAktifSipDokter(response['jumlahData']);

					// $htInstanceMasaAktifSipDokter.selectCell(0, 0);
					// $htInstanceMasaAktifSipDokter.loadData(response['data']);
					optionLaporan=2;
					var $elm = $('[name="tipeLaporan"]:checked');
					var statusText = $elm.next('span').text();
					$('#statusNakerText').text(statusText);
					$('#numRowsInfoStr').text(response.numRows);
					
					_mMasaAktifStr.$htInstance.selectCell(0, 0);
					_mMasaAktifStr.$htInstance.loadData(response.data);
				});
			}else{
				_mMasaAktifStr.ajaxLoadMasaAktifStr(function (response) {
					optionLaporan=1;
					var $elm = $('[name="tipeLaporan"]:checked');
					var statusText = $elm.next('span').text();
					$('#statusNakerText').text(statusText);
					$('#numRowsInfoStr').text(response.numRows);
					
					_mMasaAktifStr.$htInstance.selectCell(0, 0);
					_mMasaAktifStr.$htInstance.loadData(response.data);
				});
			}
		});

		$(document).on('click', '#downloadExcel', function () {
			var urldownload = "<?php echo site_url('sdm/laporan_info_masa_berlaku_str_sip_sik_perawat/downloadExcel/print') ?>";
			$.fileDownload(urldownload, {
				preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
				failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
				httpMethod: "POST",
				// data:  $('#frmFilterMasaAktifStr').serializeObject(),
				data:  $('#frmFilterMasaAktifStr').serialize(),
			});
			return false;
		});

		$(document).on('click', '#downloadAllFiles', function () {
			let data = _mMasaAktifStr.$htInstance.getData();
			downloadSingleFile(data);
			
		});

		function downloadSingleFile(data, currentIdx) {
			if(typeof currentIdx === 'undefined') {
				currentIdx = 0;
				showLoadingNotification('Sedang memproses data. Mohon tunggu.. ');
				$('div#loading span#loading-notif').after('<span id="percentInfo" class="label label-important">0%</span>');
			}

			let currentNumData = currentIdx+1;
			let dataLength = data.length;
			let form = $('#frmFilterMasaAktifStr').serializeObject();
			let params = {};
			if($('[name=tipeLaporan]:checked').val() == '1') {
				params = $.extend(form, {idTrans: data[currentIdx].id});
			} else {
				params = $.extend(form, {idTrans: data[currentIdx].idTransSipDokter});
			}

			if(typeof data.mainPath !== 'undefined') {
				params = $.extend(form, {mainPath: data.mainPath});
			}

			// let namaDetailJenisNaker = $('#detailJenisNaker option:selected').text();
			// params = $.extend(form, {namaDetailJenisNaker: namaDetailJenisNaker});

			$.ajax({
				url: "<?php echo site_url('sdm/laporan_info_masa_berlaku_str_sip_sik_perawat/downloadSingleFile'); ?>",
				type: 'post',
				dataType: 'json',
				data: params,
				beforeSend: function () {
					showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
				},
				success: function(response) {
					let mainPath = response.mainPath;

					// set mainPath to data
					data.mainPath = mainPath;
					
					if(currentIdx < (dataLength-1)) {
						downloadSingleFile(data, currentIdx+1);
					} else {
						_mMasaAktifStr.mainPathDownloadFile = response.mainPath;
						_mMasaAktifStr.tipeLaporanDownloadFile = response.tipeLaporan;
						
						getZipFiles();
						hideLoadingNotification();
						$('#percentInfo').remove();
					}
				},
				error: function (jqXHR) {
					bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");

					hideLoadingNotification();
					$('#percentInfo').remove();
				},
				complete: function (jqXHR) {
					let percent = Math.round((currentNumData/dataLength) * 100);
					$('#percentInfo').text(percent + "% (" + currentNumData + ' dari ' + dataLength + ')');

					_mMasaAktifStr.mainPathDownloadFile = '';
					_mMasaAktifStr.tipeLaporanDownloadFile = '';
				}
			});
		}

		function getZipFiles() {
			var urldownload = "<?php echo site_url('sdm/laporan_info_masa_berlaku_str_sip_sik_dokter/getZipStrSip') ?>";

			let form = $('#frmFilterMasaAktifStr').serializeObject();
			let params = {};

			let namaDetailJenisNaker = $('#detailJenisNaker option:selected').text();
			params = $.extend(form, {
				namaDetailJenisNaker: namaDetailJenisNaker,
				mainPath:_mMasaAktifStr.mainPathDownloadFile,
				tipeLaporan:_mMasaAktifStr.tipeLaporanDownloadFile,

			});

			$.fileDownload(urldownload, {
				preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
				failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
				httpMethod: "POST",
				// data:  $('#frmFilterMasaAktifStr').serializeObject(),
				data: params,
			});
			
			return false;
		}

		$('.date-masked').val(getServerDate());
		$('.date-masked').inputmask('dd-mm-yyyy');
		$('.date').datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			autoclose: true
		});

    }); // end of document ready


    var mMasaAktifStr = function () {
	var self = this;
	this.$htContent = $('#htContentMasaAktifStr');
	this.$htInstance = null;
	this.mainPathDownloadFile = '';
	this.tipeLaporanDownloadFile = '';

	// init table -> called in fn loadTabsWhenShown
	this.initTable = function () {
	    self.$htContent.handsontable({
		data: [],
		readOnly: true,
		startRows: 1,
		height: 350,
		currentRowClassName: 'currentRow',
		scrollH: 'auto',
		scrollV: 'auto',
		stretchH: 'all',
		rowHeaders: true,
		multiSelect: true,
		copyRowsLimit: 5000,
		fillHandle: false,
		removeRowPlugin: true,
		enterMoves: {row: 0, col: 1},
		enterBeginsEditing: false,
		//manualColumnResize: true,
		dataSchema: {
		    nip: null,
		    nama: null,
		    profesiSpesialis: null,
		    smf: null,
		    tglAwal: null,
		    tglAkhir: null,
		    statusAktif: null,
		    sisaMasaAktif: null,
		    fileSkSipDokter: null
		},
		//colWidths: [5, 15, 8, 8],
		colHeaders: [
		    '<b><?=strtoupper(LABEL_NIP)?></b>',
		    '<b>NAMA</b>',
		    '<b>PROFESI/SPESIALIS</b>',
		    '<b>KSM</b>',
		    '<b>TGL. AWAL</b>',
		    '<b>TGL. AKHIR</b>',
		    '<b>STATUS</b>',
		    '<b>SISA MASA<BR>AKTIF (HARI)</b>',
		    '<b>FILE</b>'
		],
		columns: [
		    {
			data: 'nip',
			type: 'text',
			readOnly: true
		    },
		    {
			data: 'nama',
			type: 'text',
			readOnly: true
		    },
		    {
			data: 'spesialis',
			type: 'text',
			readOnly: true
		    },
		    {
			data: 'smf',
			type: 'text',
			readOnly: true
		    },
		    {
			data: 'tglAwal',
			type: 'text',
			readOnly: true
		    },
		    {
			data: 'tglAkhir',
			type: 'text',
			readOnly: true
		    },
		    {
			data: 'statusAktif',
			type: 'text',
			readOnly: true
		    },
		    {
			data: 'sisaMasaAktif',
			type: 'text',
			readOnly: true
		    },
		    {
			data: 'fileSk',
			type: 'text',
			readOnly: true
			// renderer: "html"
		    }
		],
		cells: function (row, col, prop) {
		    this.renderer = tabelRender;
		},
		beforeKeyDown: function (event) {
		    //beforeKeyDown(event);
		},
		onSelection: function (chg, src) {
		    //onSelection(chg, src);
		},
		afterLoadData: function (row, col, prop, cellProperties) {
		    //afterLoadData(row, col, prop, cellProperties);
		}
	    });

	    self.$htContent.handsontable({readOnly: true});
	    self.$htInstance = self.$htContent.handsontable('getInstance');
	};

	// RENDER HANDS ON TABLE
	function tabelRender(instance, td, row, col, prop, value, cellProperties) {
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

	    if (prop == 'fileSk') {
		var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
		$(td).empty().append($icon);
		$(td).css({'cursor': 'pointer', 'text-align': 'center'});
		$(td).addClass('btn-warning');
	    }

//		$(td).on('dblclick', function (event) {
//		    var selectedCell = $htInstanceMasaAktifSipDokter.getSelected();
//		    var selectedRow = selectedCell[0];
//		    var selectedData = $htInstanceMasaAktifSipDokter.getDataAtRow(selectedRow);
//
//		    var params = {};
//		    var kodePegawai = selectedData.kodePegawai;
//
//		    params.kodePegawai = kodePegawai;
//		    params.nip = selectedData.nip;
//		    params.nama = selectedData.nama;
//		    params.jenisKelamin = selectedData.jenisKelamin;
//		    params.pangkat = selectedData.pangkat;
//		    params.golongan = selectedData.golongan;
//		    params.tempatLahir = selectedData.tempatLahir;
//		    params.tanggalLahir = selectedData.tanggalLahir;
//		    params.umur = selectedData.umur;
//		    params.kodeAgama = selectedData.kodeAgama;
//		    params.noHp = selectedData.noHp;
//		    params.noTelp = selectedData.noTelp;
//		    params.jenisKetenagakerjaan = selectedData.jenisKetenagakerjaan;
//
//		    $('#tabSkSipDokter').tab('show');
//		    setDataPegawai(params);
//
//		    event.stopImmediatePropagation();
//		});

	    $(td).on('click', function (event) {
		var selectedCell, selectedRow, selectedCol, selectedProp, selectedData, idTrans, kodePegawai ='';
		selectedCell = self.$htInstance.getSelected();
		selectedRow = selectedCell[0];
		selectedCol = selectedCell[1];
		selectedProp = instance.colToProp(selectedCol);
		selectedData = self.$htInstance.getDataAtRow(selectedRow);
		if(optionLaporan==2){
			// sip view doc
			idTrans = selectedData.idTransSipDokter;
			kodePegawai = selectedData.kodePegawai;
			if (selectedProp == 'fileSk') {
				var params = '';
				params += 'idTrans=' + idTrans;
				params += '&';
				params += 'kodePegawai=' + kodePegawai;
				window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileSipDokter'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");	
			}
			//end sipview doc
		}else{
			//str view doc
			idTrans = selectedData.id;
			if (selectedProp == 'fileSk') {
				var params = '';
				params += 'TSTRP_ID=' + idTrans;
				window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileStr'); ?>?' + params, "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
			}
		}

		event.stopImmediatePropagation();
	    });
	};

	this.ajaxLoadMasaAktifStr = function (callback) {
		var periode_filter = $('#selectPeriodeFilterMasaAktifStr').val();
		if(periode_filter == 'beluminput'){
			$('span#titleTbl').text('Yang Belum Input Data');
		}
		else{
			$('span#titleTbl').text('Yang Akan Habis Masa Berlaku');	
		}
	    $.ajax({
			url: "<?php echo site_url('sdm/laporan_info_masa_berlaku_str_sip_sik_perawat/loadDataMasaAktifStr'); ?>",
			type: 'post',
			dataType: 'json',
			data: $('#frmFilterMasaAktifStr').serializeObject(),
			beforeSend: function () {
				showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
				self.$htInstance.loadData([]);
			},
			success: callback,
			error: function (jqXHR) {
				console.log('statusText: ' + jqXHR.statusText);
			},
			complete: function (jqXHR) {
				hideLoadingNotification();
				_mMasaAktifStr.$htContent.handsontable({readOnly: true});
			}
	    });
	};

	
    
	this.ajaxLoadMasaAktifSipDokter = function (callback) {
		var periode_filter = $('#selectPeriodeFilterMasaAktifStr').val();
		if(periode_filter == 'beluminput'){
			$('span#titleTbl').text('Yang Belum Input Data');
		}
		else{
			$('span#titleTbl').text('Yang Akan Habis Masa Berlaku');	
		}
	    $.ajax({
			url: "<?php echo site_url('sdm/laporan_info_masa_berlaku_str_sip_sik_perawat/loadDataMasaAktifsip'); ?>",
			type: 'post',
			dataType: 'json',
			data: $('#frmFilterMasaAktifStr').serializeObject(),
			beforeSend: function () {
				showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
				self.$htInstance.loadData([]);
			},
			success: callback,
			error: function (jqXHR) {
				console.log('statusText: ' + jqXHR.statusText);
			},
			complete: function (jqXHR) {
				hideLoadingNotification();
				_mMasaAktifStr.$htContent.handsontable({readOnly: true});
			}
	    });
	};

};

</script>

<script>
		/***********************************************************************
		 * GLOBAL FUNCTIONS
		 ***********************************************************************/
		function showLoadingNotification(msg) {
			if (msg == '' || msg == undefined) {
				msg = 'Loading...';
			}

			$('#loading-notif').text(msg);
			$('#loading').modal('show');
		}

		function hideLoadingNotification() {
			$('#loading').modal('hide');
		}
</script>

<!-- =================================== -->
