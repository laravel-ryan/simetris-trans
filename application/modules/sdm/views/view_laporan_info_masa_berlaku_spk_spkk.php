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
</style>
<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;">SDM - Laporan Info Masa Berlaku SPK/SPKK</span>
</div>
<div class="row">
	<!-- <ul id="myTab" class="nav nav-tabs nav-well">
		<li id="RegistrasiDonorLi" class="active"><a href="#lapRegistrasiDonor" id="RegistrasiDonor" class="" data-toggle="tab">LAPORAN SPK/SPKK</a></li>	    
	</ul> -->
	<div id="myTabContent" class="tab-content well">

		<div class="tab-pane active" id="lapRegistrasiDonor">
			<form id="frmFilterMasaAktifSpk">
				<table cellpadding="5">
				<tr>
					<td>Akan berakhir dalam</td>
					<td colspan="2">
					<select id="selectPeriodeFilterMasaAktifSpk" name="periodeFilter">
						<option value="beluminput" selected>Belum Input</option>
						<option value="3">3 Bulan</option>
						<option value="6">6 Bulan</option>
						<option value="12">12 Bulan</option>
					</select>
					</td>
					<!-- <td style="padding-left: 2px; padding-right: 5px">
					<button type="button" id="btnPreviewMasaAktifSpk" class="btn btn-primary"><i class="icon-file icon-white"></i>Preview</button>
					</td> -->
					<td style="padding-left: 20px; padding-right: 5px">
						<div class="btn-group">
							<button type="button" id="btnPreviewMasaAktifSpk" class="btn btn-primary"><i class="icon-file icon-white"></i>Preview</button>
							<button type="button" id="downloadExcel" class="btn btn-success" ><i class="icon-print icon-white"></i>Cetak Excel</button>
						</div>
					</td>
				</tr>
				<tr>
					<td style="padding-right: 5px;">Jenis Info Laporan</td>
					<td colspan="2">
						<!-- <label class="checkbox inline"> -->
						<label>
							<input type="radio" id="radNakerDokter" name="tipeNaker" value="1" checked disabled> <span>Dokter</span>
						</label>
						&nbsp;
						&nbsp;
						<label>
							<input type="radio" id="radNakerPerawat" name="tipeNaker" value="3" disabled> <span>Perawat</span>
						</label>
						&nbsp;
						&nbsp;
						<label>
							<input type="radio" id="radNakerLain" name="tipeNaker" value="4" disabled> <span>Tenaga Medis Lainnya</span>
						</label>
						<input type="hidden" id="pilihanDokterIjinSSK" name="pilihanIjinSSK" value="" checked>
					</td>
				</tr>
				</table>
			</form>				
			<div class="wrapper-judul">
			<h4 class="judul">Daftar SPK/SPKK  <span id="statusNakerText"></span >  Yang Akan Habis Masa Berlaku (Jumlah Data: <span id="numRowsInfoSpk"></span>)</h4>
			</div>
			<div id="tabelKinerjaUserAftap"></div>
			<div id="tabelKinerjaUserAftap2"></div>
			<div class="" style="margin-left: 0px; margin-bottom: 20px;">
				<div id="htContentMasaAktifSpk"></div>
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


<script  type="text/javascript">
	var optionLaporan;

    $(document).ready(function () {
		// global var _mMasaAktifSpk defined in view_trans_penugasan_pegawai_remake
		_mMasaAktifSpk = new mMasaAktifSpk;

		_mMasaAktifSpk.initTable();
		_mMasaAktifSpk.ajaxLoadMasaAktifSpk(function (response) {
			var $elm = $('[name="tipeNaker"]:checked');
			optionLaporan=1;
			var statusText = $elm.next('span').text();
			$('#statusNakerText').text(statusText);
			document.getElementById("pilihanDokterIjinSSK").value = statusText;
			$('#numRowsInfoSpk').text(response.numRows);
			
			_mMasaAktifSpk.$htInstance.selectCell(0, 0);
			_mMasaAktifSpk.$htInstance.loadData(response.data);
			$('a#tabMasaAktifSpk').addClass('blinkTab label-warning');
			
		});


		$(document).on('change', '#selectPeriodeFilterMasaAktifSpk', function (e) {
			var periode_filter = $(this).val();
			if(periode_filter == 'beluminput'){
				$('input[name="tipeNaker"]').prop('disabled', true);
			}
			else{
				$('input[name="tipeNaker"]').prop('disabled', false);
			}
		});

		$(document).on('click', '#btnPreviewMasaAktifSpk', function () {
			_mMasaAktifSpk.ajaxLoadMasaAktifSpk(function (response) {
				optionLaporan=2;
				var $elm = $('[name="tipeNaker"]:checked');
				var statusText = $elm.next('span').text();
				$('#statusNakerText').text(statusText);
				document.getElementById("pilihanDokterIjinSSK").value = statusText;
				$('#numRowsInfoSpk').text(response.numRows);
				
				_mMasaAktifSpk.$htInstance.selectCell(0, 0);
				_mMasaAktifSpk.$htInstance.loadData(response.data);
			});
			
		});

		$(document).on('click', '#downloadExcel', function () {
			var $elm = $('[name="tipeNaker"]:checked');
			var statusText = $elm.next('span').text();
			document.getElementById("pilihanDokterIjinSSK").value = statusText;
			var urldownload = "<?php echo site_url('sdm/laporan_info_masa_berlaku_spk_spkk/downloadExcel/print') ?>";
			$.fileDownload(urldownload, {
				preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
				failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
				httpMethod: "POST",
				// data:  $('#frmFilterMasaAktifSpk').serializeObject(),
				data:  $('#frmFilterMasaAktifSpk').serialize(),
			});
			return false;
		});

    }); // end of document ready

    var mMasaAktifSpk = function () {
	var self = this;
	this.$htContent = $('#htContentMasaAktifSpk');
	this.$htInstance = null;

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
				window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileSpk'); ?>?' + params, "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
			}
		}

		event.stopImmediatePropagation();
	    });
	};

	this.ajaxLoadMasaAktifSpk = function (callback) {
		var periode_filter = $('#selectPeriodeFilterMasaAktifStr').val();
		if(periode_filter == 'beluminput'){
			$('span#titleTbl').text('Yang Belum Input Data');
		}
		else{
			$('span#titleTbl').text('Yang Akan Habis Masa Berlaku');	
		}

	    $.ajax({
			url: "<?php echo site_url('sdm/laporan_info_masa_berlaku_spk_spkk/loadDataMasaAktifSpk'); ?>",
			type: 'post',
			dataType: 'json',
			data: $('#frmFilterMasaAktifSpk').serializeObject(),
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
				_mMasaAktifSpk.$htContent.handsontable({readOnly: true});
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
