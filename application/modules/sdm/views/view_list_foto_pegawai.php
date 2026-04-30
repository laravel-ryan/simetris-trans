<link href="<?php echo base_url('assets/css/bootstrap-multiselect.css') ?>" rel="stylesheet">
<link href="<?php echo base_url('assets/css/bootstrap-multiselect-ext-bs2.css') ?>" rel="stylesheet">
<script type="text/javascript">
	var link=document.createElement('link');
	link.rel='stylesheet';
	link.href="<?php echo base_url() ?>assets/css/global/trans_farmasi.css";
	$("head").append(link);
</script>
<style type="text/css">
.detil-container { margin-top: -1px; position: relative; z-index: 10; }
.input-prepend > .add-on,
.input-append > .add-on {
	margin-top: 0;
}
.input-prepend > textarea,
.input-append > textarea {
	border-top-left-radius: 0;
}
.handsontable table td {
	white-space: pre-wrap;
}
.handsontable td.padding4 {
	padding: 4px;
}
.btn-circle {
	border-radius: 50%;
	width: 30px;
	height: 30px;
	padding: 10px;
	margin-bottom: 3px;
	line-height: 4em;
}
</style>

<!-- Main section -->
	<div class="row-fluid">
	<div class="control-aksi btn-group span6">
		<button class="btn btn-info" type="button" id="btnAksiRefresh"><i class="fa fa-lg fa-reload"></i>&nbsp;Refresh</button>
	</div>
	<div class="subheader span6">
		<span class="blinker">SDM - FOTO PEGAWAI</span>
	</div>
	</div>
	<div class="form-wrapper">
	<div id="wrapperReadonly"></div>
	<div class="row-fluid">
		<form id="formFilter" autocomplete="off" class="form-horizontal">
			<div class="span12 well">
			<h4>Filter</h4>
			<div class="control-group">
				<label class="control-label" for="filter_nip">Unit Kerja</label>
				<div class="controls">
				<?php showDropdownSatkerByUserPrivilege('name="" id="filter_satker" style="width: 216px;" multiple'); ?>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="filter_nip"><?=strtoupper(LABEL_NIP)?></label>
				<div class="controls">
					<input type="text" id="filter_nip" placeholder="" name="nip">
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="filter_nama">Nama Pegawai</label>
				<div class="controls">
					<input type="text" id="filter_nama" placeholder="" name="nama">
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="filter_handkey">Handkey</label>
				<div class="controls">
					<input type="text" id="filter_handkey" placeholder="" name="handKey">
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="filter_has_foto">Foto Pegawai</label>
				<div class="controls">
					<select id="filter_has_foto" name="hasfoto">
						<option value="all">-- Semua Pegawai --</option>
						<option value="1">Hanya yang punya foto</option>
						<option value="0">Hanya yang <strong>belum</strong> punya foto</option>
					</select>
				</div>
			</div>
			<hr>
			<div class="control-group">
				<div class="controls">
				<button class="btn btn-primary" type="button" id="btnAksiCari" style="vertical-align: top;"><i class="fa fa-lg fa-search"></i>&nbsp;Cari</button>
				<button class="btn btn-info btn-download" type="button" id="btnAksiDownloadFoto" style="vertical-align: top;" disabled><i class="fa fa-lg fa-search"></i>&nbsp;Download Foto (zip)</button>
				<button class="btn btn-info btn-download" type="button" id="btnAksiDownloadExcel" style="vertical-align: top;" disabled><i class="fa fa-lg fa-search"></i>&nbsp;Download Excel</button>
				</div>
			</div>
			</div>
		</form>
	</div>
	<div class="progress progress-info progress-striped active">
		<div id="pb" class="bar" style="width: 0"></div>
	</div>
	
	<!-- detil section -->
	<div class="row-fluid">
		<div class="span12 detil-container">
		<div id="detilTransaksi">
			<!-- detil goes here by ajax call -->
		</div>
		</div>
	</div>
	</div>
<script type="text/javascript" src="<?php echo base_url('assets/js/global/trans_farmasi.js') ?>"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jszip.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jszip-utils.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/FileSaver.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
	<!-- hidden modals go here -->
	<div class="modalContainer">
	<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
		<div class="spinner"></div>
		<div class="div-notif">
		<span id="loading-notif" class="label label-important">Menyimpan</span>
		</div>
	</div>
	</div>
	
<script type="text/javascript">
	var tempPos = [],
	$tabelDetil, $tabelDetilInstance,
	is_checked = false
	;

	// handsontable goes here
	function init_main_hot() {
	// inisialiasi tabel
	$tabelDetil.handsontable({
		autoWrapRow: true,
		data: [],
		minRows: 0,
		scrollH: 'auto',
		scrollV: 'auto',
		stretchH: 'all',
		fillHandle: false,
		multiSelect: true,
		removeRowPlugin: true,
		rowHeaders: true,
		enterBeginsEditing: false,
		enterMoves: {row: 0,col: 0},
		width: function () {
		return $tabelDetil.width();
		},
		height: function () {
		return $(window).height() - 400;
		},
		dataSchema: {
		is_pilih: is_checked,
		nip: '',
		nama: '',
		pinHandKey: '',
		tempatLahir: '',
		tanggalLahirUmur: '',
		alamat: '',
		unit: '',
		foto_url: '',
		html_foto: '',
		download_foto_url: '',
		kodePegawai: '',
		},
		colHeaders: [
		'<input type="checkbox" id="filter_checkall" onchange="checkAll()">',
		'<?=strtoupper(LABEL_NIP)?>',
		'NAMA PEGAWAI',
		'NAMA KARTU',
		'HANDKEY',
		'TEMPAT, <br>TANGGAL LAHIR',
		'ALAMAT',
		'UNIT/SATKER',
		'FOTO',
		'AKSI',
		],
		columns: [
		{data: 'is_pilih', width: 30, type: 'checkbox', align: 'center'},
		{data: 'nip', width: 150, type: 'text', align: 'center', readOnly: true},
		{data: 'nama', width: 150, type: 'text', readOnly: true},
		{data: 'nama_kartu', width: 150, type: 'text', readOnly: true},
		{data: 'pinHandKey', width: 60, type: 'text', align: 'center', readOnly: true},
		{data: 'ttl', width: 120, type: 'text', readOnly: true},
		{data: 'alamat', width: 200, type: 'text', readOnly: true},
		{data: 'unit', width: 120, type: 'text', readOnly: true},
		{data: 'foto', width: 120, type: 'text', readOnly: true, class: 'padding4'},
		{data: 'edit_btn', width: 60, type: 'text', readOnly: true, class: 'padding4', html: true},
		],
		cells: function (row, col, prop) {
		this.renderer = tabelDetilRenderer;
		},
		afterSelection: function (r, c, r2, c2) {
		tempPos = $tabelDetil.handsontable('getSelected');
		},
		beforeKeyDown: function(evt) {
		tabelDetilBeforeKeydown(evt);
		},
	});
	
	$tabelDetilInstance = $tabelDetil.handsontable('getInstance');
	};

	function tabelDetilRenderer(instance, td, row, col, prop, value, cellProperties) {
		if (cellProperties.type === 'checkbox') {
			Handsontable.CheckboxCell.renderer.apply(this, arguments);
		}
		else if (cellProperties.type === 'numeric') {
			Handsontable.NumericCell.renderer.apply(this, arguments);
		}
		else if (cellProperties.type === 'date') {
			Handsontable.DateCell.renderer.apply(this, arguments);
		}
		else if (cellProperties.type === 'autocomplete') {
			Handsontable.AutocompleteCell.renderer.apply(this, arguments);
			td.style.fontStyle = 'italic';
			td.title = 'Ketik untuk menampilkan pilihan...';
		}
		else{
			Handsontable.TextCell.renderer.apply(this, arguments);
		};
		var rowdata = instance.getDataAtRow(row);

		if (cellProperties.html) {
			$(td).html(value);
		}
		// styling center
		if (cellProperties.align) {
			td.style.textAlign = cellProperties.align;
		};
		// styling custom class
		if (cellProperties.class) {
			td.className += ' '+cellProperties.class;
		};
		// styling bg color
		if (cellProperties.backgroundColor) {
			td.style.backgroundColor = cellProperties.backgroundColor;
		};
		td.style.color = 'black';

		if (prop == 'foto') {
			$(td).html(rowdata.download_foto_url);
		};
		}; // end of tabelDetilRenderer

		function tabelDetilBeforeKeydown(evt) {
		// enter di nama barang
		if (!evt.ctrlKey && evt.keyCode === 13 && tempPos[1] == 0) {
			cetakFaktur(tempPos[0]);
		};
		// esc key
		if (evt.keyCode === 27) {
			$('#filterNoRm').select();
			$tabelDetilInstance.deselectCell();
		};
	};

	function getPegawai() {
		$('#loading-notif').text('Mengambil data-data faktur...')
		$('#loading').modal('show');
		$('.btn-download').prop('disabled', true);
		$('#pb').css('width', '0');
		var data = $('#formFilter').serializeObject();
		if (data.nip.length > 0) {
			data.filter = 'nip';
		} else if (data.nama.length > 0) {
			data.filter = 'nama';
		} else if (data.handKey.length > 0) {
			data.filter = 'handKey';
		} else {
			data.filter = 'all';
		}
		data.satker = $('#filter_satker').val();
		$.ajax({
			url: "<?php echo site_url('sdm/mst_pegawai/searchDataPegawai') ?>",
			type: 'POST',
			dataType: 'json',
			data: data
		})
		.done(function(respon) {
			$tabelDetilInstance.destroy();
			init_main_hot();
			if(respon.status == 1) {
			$tabelDetilInstance.loadData(respon.dataPegawai);
			$tabelDetilInstance.selectCell(0,0);
			$('.btn-download').prop('disabled', false);
			showToast('info',respon.msg);
			}
			else {
			showToast('warning',respon.msg);
			};
		})
		.fail(function() {
			showToast('error', 'Error mengambil data faktur');
		})
		.always(function() {
			$('#loading').modal('hide');
		});
	
	};

	function checkAll() {
		is_checked = $('#filter_checkall').prop('checked');
		var hotdata = $tabelDetilInstance.getData();
		var newdata = [];
		for (var i = hotdata.length - 1; i >= 0; i--) {
			newdata.push([i, 'is_pilih', is_checked]);
		}
		$tabelDetilInstance.setDataAtRowProp(newdata, 'checkall');
		$tabelDetilInstance.updateSettings({
			colHeaders: [
			'<input type="checkbox" id="filter_checkall" '+(is_checked ? 'checked' : '')+' onchange="checkAll()">',
			'<?=strtoupper(LABEL_NIP)?>',
			'NAMA PEGAWAI',
			'NAMA KARTU',
			'HANDKEY',
			'TEMPAT, <br>TANGGAL LAHIR',
			'ALAMAT',
			'UNIT/SATKER',
			'FOTO',
			'AKSI',
			],
		});
	}

	$(document).ready(function() {
		$tabelDetil = $('#detilTransaksi');
		init_main_hot();

		$('#filter_satker').multiselect({
			includeSelectAllOption: false,
			enableFiltering: true,
			enableCaseInsensitiveFiltering: true,
			maxHeight: 200,
			buttonClass: 'btn',
			buttonWidth: '216px',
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
					var $currentVal = $(val);

					if ($currentVal.val().match(regex)) {
					arrChkElm.push($currentVal);
					arrChkVal.push($(val).val());
					}
				});
				$('#filter_satker').multiselect('select', arrChkVal);
				}
			}
			}
		});
		<?php if (!empty($unitSatkerUser)) : ?>
		//$('#filter_satker').multiselect('select', <?php echo $unitSatkerUser ?>);
		<?php endif; ?>
		
		$('#btnAksiRefresh').on('click', function(evt) {
			window.location.href=window.location.href.replace('#','');
		});
		
		$('#btnAksiCari').on('click', function(evt) {
			getPegawai();
		});

		$('#btnAksiDownloadExcel').on('click', function(event) {
			var url_download = "<?php echo site_url('sdm/mst_pegawai/download/xlsx') ?>";
			$.fileDownload(url_download, {
				preparingMessageHtml: "Memproses laporan ...",
				failMessageHtml: "Terjadi kesalahan saat memproses laporan, silahkan hubungi administrator IT.",
				httpMethod: "POST",
				data: { 
					satker: $('#filter_satker').val().join('-'),
					detil: JSON.stringify($tabelDetilInstance.getData()) 
				}
			});
		});
		
		$(document).on('click', '.btn-refresh-foto', function(evt) {
			var $theFoto = $(this).parent('td').prev().find('.imgFoto')
			var url_foto = $theFoto.prop('src');
			$theFoto.prop('src','');
			setTimeout(function() {
			$theFoto.prop('src', url_foto+'?r='+Math.random());
			},500);
		});

		$('#loading').on('hidden', function(event) {
			$('#loading-notif').text('');
		});

		$('#filter_nama').focus().select();

		function urlToPromise(url,ttl) {
			return new Promise(function(resolve, reject) {
			JSZipUtils.getBinaryContent(url, function (err, data) {
				if(err) {
				reject(err);
				} else {
				resolve(data);
				}
			});
			});
		}

		if(!JSZip.support.blob) {
			showToast('error',"Mohon update browser anda biar ga ketinggalan jaman!");
			return;
		}

		var $form = $("#btnAksiDownloadFoto").on("click", function () {

			// resetMessage();

			var zip = new JSZip();
			$('#pb').css('width', '0');
			data = $tabelDetilInstance.getData();
			var time = 500;
			$.each(data, function(index, val) {
				if (val.is_pilih && val.has_foto) {
					var filename = slugify(val.nama)+'_'+val.nip+'.png';
					var url_download = val.foto_url+'/'+filename;
					zip.file(filename, urlToPromise(url_download, time), {binary:true});
					time += 500;
				}
			});

			// var filename = 'Data Pegawai.xlsx';
			// var url_download = <?php echo site_url('sdm/mst_pegawai/download/xlsx') ?>;
			// zip.file(filename, urlToPromise(url_download, time), {binary:true});
			// time += 500;

			// when everything has been downloaded, we can trigger the dl
			zip.generateAsync({type:"blob"}, function updateCallback(metadata) {
			var msg = "progression : " + metadata.percent.toFixed(2) + " %";
			if(metadata.currentFile) {
				msg += ", current file = " + metadata.currentFile;
			}
			$('#pb').css('width', metadata.percent+'%');
			})
			.then(function callback(blob) {

			// see FileSaver.js
			saveAs(blob, "Foto-Pegawai-"+$.now()+".zip");

			showToast('success',"Mission Completed!");
			}, function (e) {
			console.log(e);
			});

			return false;
		});
	});

</script>