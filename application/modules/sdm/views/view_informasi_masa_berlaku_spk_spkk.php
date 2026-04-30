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
    <span class="blinker right" style="padding-bottom: 5px;">SDM - Info Masa Berlaku SPK/SPKK</span>
</div>
<div class="row">
	<form id="frmFilterMasaAktifSpk" class="well">
		<table cellpadding="5">
		<tr>
			<td style="padding-right: 5px;">Jenis Tenaga Kerja</td>
			<td colspan="2">
				<!-- <label class="checkbox inline"> -->
				<!-- <label>
					<input type="radio" id="radNakerDokter" name="tipeNaker" value="1" checked> <span>Dokter</span>
				</label>
				&nbsp;
				&nbsp; -->
				<label>
					<input type="radio" id="radNakerPerawat" name="tipeNaker" value="3" checked> <span>Perawat</span>
				</label>
				&nbsp;
				&nbsp;
				<label>
					<input type="radio" id="radNakerLain" name="tipeNaker" value="4"> <span>Tenaga Medis Lainnya</span>
				</label>
				<input type="hidden" id="pilihanDokterIjinSSK" name="pilihanIjinSSK" value="" checked>
			</td>
		</tr>
		<tr>
			<td>Satker</td>
			<td colspan="2">
				<?php showDropdownSatkerByUserPrivilege('name="satker[]" id="satker" multiple style="width: 217px;"'); ?>
			</td>
		</tr>
		<tr>
			<td>Nama Pegawai</td>
			<td colspan="2">
				<select id="pegawai" name="pegawai" style="width: 217px;">
					<option value="">...</option>
				</select>
			</td>
		</tr>
		<tr>
			<td>KFK / KKF</td>
			<td colspan="2">
				<?php 
					$arrParamsGetJenisKfk = array(
						// 'emptyFirstOpt' => FALSE,
					);
					dropdownKfk('id="jenisKfk" name="jenisKfk"', $arrParamsGetJenisKfk);
				?>
			</td>
		</tr>
		<tr>
			<td>&nbsp;</td>
			<td style="padding-right: 5px">
				<div class="btn-group">
					<button type="button" id="btnPreviewMasaAktifSpk" class="btn btn-primary"><i class="icon-file icon-white"></i>Preview</button>
					<button type="button" id="downloadExcel" class="btn btn-success" ><i class="icon-print icon-white"></i>Cetak Excel</button>
				</div>
			</td>
		</tr>
		</table>
	</form>				
	<div class="wrapper-judul">
		<h4 class="judul">Daftar SPK/SPKK  <span id="statusNakerText"></span >  Yang Akan Habis Masa Berlaku (Jumlah Data: <span id="numRowsInfoSpk"></span>)</h4>
	</div>
	<div class="" style="margin-left: 0px; margin-bottom: 20px;">
		<div id="htContentMasaAktifSpk"></div>
	</div>

</div>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading-notif" class="label label-important">Sistem sedang memproses data, silakan tunggu sejenak...</span>
	</div>
</div>



<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<script type="text/javascript">
	var optionLaporan;

	$(document).ready(function () {

		// global var _mMasaAktifSpk defined in view_trans_penugasan_pegawai_remake
		_mMasaAktifSpk = new mMasaAktifSpk;

		_mMasaAktifSpk.initTable();
		_mMasaAktifSpk.getPegawaiByUnit();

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
			var urldownload = "<?php echo site_url('sdm/informasi_masa_berlaku_spk_spkk/downloadExcel/print') ?>";
			$.fileDownload(urldownload, {
				preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
				failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
				httpMethod: "POST",
				// data:  $('#frmFilterMasaAktifSpk').serializeObject(),
				data:  $('#frmFilterMasaAktifSpk').serialize(),
			});
			return false;
		});

		$(document).on('change', '[name=tipeNaker]', function() {
			_mMasaAktifSpk.getPegawaiByUnit();
			_mMasaAktifSpk.getKfkByParams();
			_mMasaAktifSpk.$htInstance.loadData([]);
			_mMasaAktifSpk.$satker.multiselect('deselectAll', false);
			_mMasaAktifSpk.$satker.multiselect('refresh');
			_mMasaAktifSpk.$jenisKfk.val('');
		});

		// $('#satker option:first').text('');
		$('#satker').multiselect({
			includeSelectAllOption: false,
			enableFiltering: true,
			enableCaseInsensitiveFiltering: true,
			maxHeight: 200,
			buttonClass: 'btn',
			buttonWidth: '217px',
			buttonText: function (options, select) {

			if (options.length === 0) {
				return '-- Silakan pilih --';
			} else {
				var labels = [];
				options.each(function () {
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
			},
			onChange: function (element, checked) {
				if (element) {
					var currentMsuKode = element.val();
					if (checked) {
						var arrChkElm = []
							, arrChkVal = []
							;
						$('ul.multiselect-container input[type="checkbox"]').each(function (i, val) {
							var regex = new RegExp('^' + currentMsuKode + '.*'); // LIKE VAR%
							var $currentVal = $(val)
								;
							if ($currentVal.val().match(regex)) {
								arrChkElm.push($currentVal);
								arrChkVal.push($(val).val());
							}
						});
						$('#satker').multiselect('select', arrChkVal);
					}
				}
			}
		});

		$(document).on('change', '#satker', function (event) {
			_mMasaAktifSpk.gTmpSelectedPegawai = $(this).val();

			_mMasaAktifSpk.getPegawaiByUnit();
		});


	}); // end of document ready

	var mMasaAktifSpk = function () {
		var self = this;
		this.$htContent = $('#htContentMasaAktifSpk');
		this.$htInstance = null;
		this.gTmpSelectedPegawai = '';
		this.$satker = $('#satker');
		this.$pegawai = $('#pegawai');
		this.$tipeNaker = $('[name=tipeNaker]');
		this.$jenisKfk = $('#jenisKfk');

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
				fileSk: null,
				fileVerifSk: null
			},
			//colWidths: [5, 15, 8, 8],
			colHeaders: [
				'<b>NIP</b>',
				'<b>NAMA</b>',
				'<b>PROFESI/SPESIALIS</b>',
				'<b>SATKER</b>',
				'<b>KSM</b>',
				'<b>TGL. AWAL</b>',
				'<b>TGL. AKHIR</b>',
				'<b>STATUS</b>',
				'<b>SISA MASA<BR>AKTIF (HARI)</b>',
				'<b>DOKUMEN SK</b>',
				'<b>DOK. REKOMENDASI </b>',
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
				data: 'namaSatker',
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
				},
				{
				data: 'fileVerifSk',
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

			if (prop == 'fileVerifSk') {
				var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-warning');
			}

			$(td).on('click', function (event) {
				let selectedCell, selectedRow, selectedCol, selectedProp, selectedData, idTrans, kodePegawai ='';
				selectedCell = self.$htInstance.getSelected();
				selectedRow = selectedCell[0];
				selectedCol = selectedCell[1];
				selectedProp = instance.colToProp(selectedCol);
				selectedData = self.$htInstance.getDataAtRow(selectedRow);
				idTrans = selectedData.id;
				kodePegawai = selectedData.kodePegawai;
				
				if (selectedProp == 'fileSk') {
					var params = '';
					params += 'TKTK_ID=' + idTrans;
					params += '&';
					params += 'kodePegawai=' + kodePegawai;
					window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileSkKetenagakerjaan'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");	
				} else if (selectedProp == 'fileVerifSk') {
					var params = '';
					params += 'TKTK_ID=' + idTrans;
					params += '&';
					params += 'kodePegawai=' + kodePegawai;
					window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileVerifKetenagakerjaan'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");	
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
				url: "<?php echo site_url('sdm/informasi_masa_berlaku_spk_spkk/loadDataMasaAktifSpk'); ?>",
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

		this.getPegawaiByUnit = function() {
			let idUnit = _mMasaAktifSpk.$satker.val();

			let data = {
				idUnit: idUnit
			};

			data = $.extend(data, $('#frmFilterMasaAktifSpk').serializeObject());
			$.ajax({
				url: "<?php echo site_url('sdm/trans_status_shift_absensi/getPegawaiByUnit'); ?>",
				type: "post",
				dataType: 'json',
				data: data,
				success: function (response) {
					_mMasaAktifSpk.$pegawai.empty();

					let paramsOpt = {
						emptyFirstOption: true,
						keyValueDef: {id: 'pegawaiKode', text: 'pegawaiText'},
					};
					_mMasaAktifSpk.$pegawai.html(jsonToOptions(response.dataPegawai, '', paramsOpt));
					if(_mMasaAktifSpk.gTmpSelectedPegawai) {
						_mMasaAktifSpk.$pegawai.val(_mMasaAktifSpk.gTmpSelectedPegawai);
					}

					_mMasaAktifSpk.$pegawai.select2();
				},
				error: function (jqXHR) {
					console.log('status: ' + jqXHR.statusText);
				}
			});
		}

		this.getKfkByParams = function() {
			var $checkedTipeNaker = $('[name="tipeNaker"]:checked');

			if($checkedTipeNaker.val() == '3') {
				jenisKfk = '1';
			} else {
				jenisKfk = '0';
			}

			$.ajax({
				url: "<?php echo site_url('sdm/informasi_masa_berlaku_spk_spkk/getKfkByParams'); ?>",
				type: "post",
				dataType: 'json',
				data: {
					jenisKfk: jenisKfk
				},
				success: function (response) {
					_mMasaAktifSpk.$jenisKfk.empty();

					let paramsOpt = {
						emptyFirstOption: true,
						keyValueDef: {id: 'KODE_KFK', text: 'NAMA_KFK'},
					};
					_mMasaAktifSpk.$jenisKfk.html(jsonToOptions(response.data, '', paramsOpt));
				},
				error: function (jqXHR) {
					console.log('status: ' + jqXHR.statusText);
				}
			});
		}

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
