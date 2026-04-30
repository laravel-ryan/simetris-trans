<h4 style="padding-top: 5px;">MASA BERLAKU STR DOKTER/TENAGA MEDIS LAIN</h4>
<hr>
<form id="frmFilterMasaAktifStr">
    <table cellpadding="5">
	<tr>
	    <td style="padding-right: 5px;">Jenis Tenaga/Profesi</td>
	    <td colspan="2" style="">
		<!--<label class="checkbox inline">-->
		<label>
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
		</label>
	    </td>
	</tr>
	<tr>
	    <td>Akan berakhir dalam</td>
	    <td colspan="2" style="">
		<select id="selectPeriodeFilterMasaAktifStr" name="periodeFilter">
		    <option value="3">3 Bulan</option>
		    <option value="6">6 Bulan</option>
		</select>
	    </td>
	    <td style="padding-left: 2px; padding-right: 5px">
		<button type="button" id="btnPreviewMasaAktifStr" class="btn btn-primary"><i class="icon-file icon-white"></i>Preview</button>
	    </td>
	</tr>
    </table>
</form>
<div class="row-fluid wrapper-judul">
    <h4 class="judul">Daftar STR <span id="statusNakerText"></span> Yang Akan Habis Masa Berlaku (Jumlah Data: <span id="numRowsInfoStr"></span>)</h4>
</div>
<div class="" style="margin-left: 0px; margin-bottom: 20px;">
    <div id="htContentMasaAktifStr"></div>
</div>

<script  type="text/javascript">
    $(document).ready(function () {
	// global var _mMasaAktifStr defined in view_trans_penugasan_pegawai_remake
	_mMasaAktifStr = new mMasaAktifStr;

	_mMasaAktifStr.initTable();
	_mMasaAktifStr.ajaxLoadMasaAktifStr(function (response) {
	    var $elm = $('[name="tipeNaker"]:checked');
	    var statusText = $elm.next('span').text();
	    $('#statusNakerText').text(statusText);
	    $('#numRowsInfoStr').text(response.numRows);
	    
	    _mMasaAktifStr.$htInstance.selectCell(0, 0);
	    _mMasaAktifStr.$htInstance.loadData(response.data);
	    $('a#tabMasaAktifStr').addClass('blinkTab label-warning');
	    
	});


	$(document).on('click', '#btnPreviewMasaAktifStr', function () {
	    _mMasaAktifStr.ajaxLoadMasaAktifStr(function (response) {
		var $elm = $('[name="tipeNaker"]:checked');
		var statusText = $elm.next('span').text();
		$('#statusNakerText').text(statusText);
		$('#numRowsInfoStr').text(response.numRows);
		
		_mMasaAktifStr.$htInstance.selectCell(0, 0);
		_mMasaAktifStr.$htInstance.loadData(response.data);
	    });
	});
    }); // end of document ready


    var mMasaAktifStr = function () {
	var self = this;
	this.$htContent = $('#htContentMasaAktifStr');
	this.$htInstance = null;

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
		    '<b>NIP</b>',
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
			data: 'profesiSpesialis',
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
		var selectedCell = self.$htInstance.getSelected();
		var selectedRow = selectedCell[0];
		var selectedCol = selectedCell[1];
		var selectedProp = instance.colToProp(selectedCol);
		var selectedData = self.$htInstance.getDataAtRow(selectedRow);
		var idTrans = selectedData.id;

		if (selectedProp == 'fileSk') {
		    var params = '';
		    params += 'TSTRP_ID=' + idTrans;

		    window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileStr'); ?>?' + params, "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
		}

		event.stopImmediatePropagation();
	    });
	}

	this.ajaxLoadMasaAktifStr = function (callback) {
	    $.ajax({
		url: "<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataMasaAktifStr'); ?>",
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
		    //_mMasaAktifStr.$htContent.handsontable({readOnly: true});
		}
	    });
	};
    };
</script>