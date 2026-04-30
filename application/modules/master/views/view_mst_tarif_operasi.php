<script type="text/javascript">
	var link=document.createElement('link');
	link.rel='stylesheet';
	link.href="<?php echo base_url() ?>assets/css/global/trans_farmasi.css";
	$("head").append(link);
</script>
<style type="text/css">
div[id^="container"][class^="span"]{
	/*background-color: cyan;*/
	margin-bottom: 10px;
	padding-bottom: 0;
}
#hotTarif{
	/*background-color: green;*/
	width: 100%;
	overflow: auto;
}
div.wrapper-judul{
	margin: 0px;
	text-align: justify;
	/*padding: 10px;*/
}
h4.judul{
	display: inline-block;
	margin: 10px;
	/*text-align: center;*/
	padding: 0px;
}
div.wrapper-judul > button{
	margin: 5px;
}
.fl-right{
	float: right;
}
</style>

<!-- Main section -->
	<div id="notifikasi" class="alert alert-info hide">
		<button type="button" class="close">&times;</button>
		<h4><p id="notifJudul"></p></h4>
		<p id="notifTeks"></p>
	</div>
	<div class="row-fluid">
		<div class="subheader span3" style="text-align: left;">
			<span class="blinker">TAMBAH TARIF OPERASI</span>
		</div>
		<div class="control-aksi span7" style="text-align: left;">
			<!-- <form class="form-inline" style="text-align: center;"> -->
			<div class="input-prepend">
				<span class="add-on" style="margin-top: 0; width: 90px;">Parent Tindakan</span>
				<select id="searchProduk" name="search_produk" class="input-large" value="">
					<?php foreach ($produk as $val) : ?>
					<option value="<?php echo $val->MPRO_KODE; ?>"><?php echo $val->MPRO_NAMA; ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="input-prepend">
				<span class="add-on" style="margin-top: 0; width: 60px;">Klasifikasi</span>
				<select id="searchKlasifikasi" name="search_klasifikasi" class="input-medium" value="">
					<?php foreach ($klasifikasi as $val) : ?>
					<option value="<?php echo $val->RKTIND_KODE; ?>" <?php if($val->RKTIND_KODE === '0') echo ' selected'; ?>><?php echo $val->RKTIND_NAMA; ?></option>
					<?php endforeach; ?>
				</select>
			</div><!-- 
			<button id="btnProses" type="button" class="btn btn-info" style="margin-bottom: 5.5px; width: 60px; height: 21px; font-size: 11px;"><i class="icon-search icon-white"></i>&nbsp;Cari</button>
			<div id="loadingTarif" class="small-spinner spinner-white" style="margin-bottom: 5.5px; display: none;"></div> -->
		</div>
		<div class="control-aksi btn-group span2" style="text-align: right;">
			<button class="btn btn-success" type="button" id="btnAksiSimpan"><i class="icon-white icon-download-alt"></i>&nbsp;<u>S</u>impan</button>
		</div>
	</div>
	<div class="form-wrapper">
		<div id="wrapperReadonly"></div>
		<!-- content goes here -->
		<div class="row-fluid">
			<div id="containerTarif" class="span12">
				<div class="wrapper-judul">
					<h4 class="judul">Tarif</h4>
					<!-- <button type="button" class="btnDump btn btn-inverse fl-right" data-table-id="hotTarif"><i class="icon-white icon-wrench"></i>&nbsp;Dump Data</button> -->
				</div>
				<form id="formTarif" class="form-horizontal">
					<div id="hotTarif" class="">
						<!-- handsontable goes here -->
					</div>
				</form>
			</div>
		</div>
		<!-- end of content -->
	</div>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/trans_farmasi.js"></script>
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
	var hotTarifPos = [];
	var $hotTarif = $('#hotTarif');
	var $hotTarifInstance;
	var savedState = false;
	var editedState = false;

	function hotRenderer(instance, td, row, col, prop, value, cellProperties) {
		if (cellProperties.type === 'checkbox') {
			Handsontable.CheckboxCell.renderer.apply(this, arguments);
		}
		else if (cellProperties.type === 'numeric') {
			Handsontable.NumericCell.renderer.apply(this, arguments);
		}
		else if (cellProperties.type === 'autocomplete') {
			Handsontable.AutocompleteCell.renderer.apply(this, arguments);
			td.title = 'Ketik untuk menampilkan pilihan...';
		}
		else if (cellProperties.type === 'date') {
			Handsontable.DateCell.renderer.apply(this, arguments);
			return true;
		}
		else{
			Handsontable.TextCell.renderer.apply(this, arguments);
		};

		if (cellProperties.readOnly) {
			td.style.backgroundColor = '#eee';
		};
		// styling center
		if (cellProperties.align === 'center') {
			td.style.textAlign = 'center';
		};
		// styling custom class
		if (cellProperties.class) {
			td.className += ' '+cellProperties.class;
		};
		// styling bg color
		if (cellProperties.backgroundColor) {
			td.style.backgroundColor = cellProperties.backgroundColor;
		};

		td.style.fontWeight = 'bold';
		td.style.color = 'black';

	}; // end of hotRenderer

	function updateLineTotalByRow(row) {
		var value = $hotTarifInstance.getDataAtRow(row);
		line_total = value.jasa_rs + value.jasa_bhp + value.jasa_alat + value.jasa_operator + value.jasa_anesthesi + value.jasa_paramedik;
		$hotTarifInstance.setDataAtRowProp(row,'total_tarif',line_total,'update_line');
	}; // end of updateLineTotalByRow

	function initHotTarif() {
		if($hotTarifInstance){
			$hotTarifInstance.destroy();
		};

		$hotTarif.html('');
		$hotTarif.handsontable({
			autoWrapRow: true,
			data: [],
			scrollH: 'auto',
			scrollV: 'auto',
			stretchH: 'all',
			fillHandle: false,
			multiSelect: false,
			removeRowPlugin: true,
			rowHeaders: false,
			enterMoves: function(evt) {
				if (evt.ctrlKey || evt.altKey) {
					return {row: 0,col: 0};
				} else{
					return {row: 0,col: 1};
				};
			},
			enterBeginsEditing: false,
			width: function () {
				return $hotTarif.width();
			},
			height: function () {
				return $(window).height() - 250;
			},
			colWidths: [70,50,50,50,50,50,50,50,50,50,20],
			dataSchema: {
				rkls_kode: null,
				kelas: '',
				total_tarif: 0,
				jasa_rs: 0,
				jasa_bhp: 0,
				jasa_alat: 0,
				jasa_operator: 0,
				jasa_anesthesi: 0,
				jasa_paramedik: 0,
				is_aktif: true,
				tgl_awal: '<?php echo date("d/m/Y"); ?>',
				tgl_akhir: ''
			},
			colHeaders: [
				'Kelas',
				'Total Tarif',
				'Jasa RS',
				'Jasa BHP',
				'Jasa Alat',
				'Jasa Operator',
				'Jasa Anesthesi',
				'Jasa Paramedik',
				'Tgl Awal',
				'Tgl Akhir',
				'Tambah'
			],
			columns: [
				{data: 'kelas', type: 'text', readOnly: true},
				{data: 'total_tarif', type: 'numeric', format: '0,0.00', readOnly: true},
				{data: 'jasa_rs', type: 'numeric', format: '0,0.00'},
				{data: 'jasa_bhp', type: 'numeric', format: '0,0.00'},
				{data: 'jasa_alat', type: 'numeric', format: '0,0.00'},
				{data: 'jasa_operator', type: 'numeric', format: '0,0.00'},
				{data: 'jasa_anesthesi', type: 'numeric', format: '0,0.00'},
				{data: 'jasa_paramedik', type: 'numeric', format: '0,0.00'},
				{data: 'tgl_awal', type: 'date', dateFormat: 'dd/mm/yy'},
				{data: 'tgl_akhir', type: 'date', dateFormat: 'dd/mm/yy'},
				{data: 'is_aktif', type: 'checkbox', align: 'center'},
			],
			cells: function (row, col, prop) {
				this.renderer = hotRenderer;
			},
			afterChange: function(chg, src) {
				if (src === 'edit') {
					if (chg) {
						editedState = true;
						$hotTarif.handsontable('setDataAtRowProp',chg[0][0],'is_aktif',true,'pilih_row');
						updateLineTotalByRow(chg[0][0]);
					};
				};
			},
			afterSelection: function (r, c, r2, c2) {
				hotTarifPos = $hotTarif.handsontable('getSelected');
			},
		});
		
		$hotTarifInstance = $hotTarif.handsontable('getInstance');
	};

	function loadDataTarif() {
		savedState = false;
		editedState = false;
		$('#loading-notif').text('Mengambil data tarif yang belum diset...')
		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('master/mst_tarif_operasi/load_tarif_terakhir') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				mpro_kode: $('#searchProduk').val(),
				rktind_kode: $('#searchKlasifikasi').val(),
			},
		})
		.done(function(respon) {
			if (respon) {
				initHotTarif();
				$hotTarifInstance.loadData(respon);
				$hotTarifInstance.selectCell(0,0);
			};
		})
		.fail(function(jqXHR, textStatus) {
			$('p#notifTeks').text('Gagal mengambil data');
			$('p#notifJudul').text('Informasi');
			$('#notifikasi').fadeIn('500');
			window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
		})
		.always(function() {
			$('#loading').modal('hide');
		});
	};

	function simpanTarif() {
		$('#loading-notif').text('Menyimpan...')
		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('master/mst_tarif_operasi/simpan') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				tarif: $hotTarifInstance.getData(),
				parent_mpro_kode: $('#searchProduk').val(),
				rktind_kode: $('#searchKlasifikasi').val(),
			},
		})
		.done(function(respon) {
			if (respon.status) {
				loadDataTarif();
			}
			$('p#notifTeks').html(respon.msg);
		})
		.fail(function(jqXHR, textStatus) {
			$('p#notifTeks').text('Gagal mengupdate data!');
		})
		.always(function() {
			$('p#notifJudul').text('Informasi');
			$('#notifikasi').fadeIn('500');
			$('#loading').modal('hide');
			window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
		});
	};

	$(document).ready(function() {
		initHotTarif();
		loadDataTarif();

		$('#btnProses').on('click', function(event) {
			initHotTarif();
			loadDataTarif();
		});

		$('#btnAksiSimpan').on('click', function(evt) {
			if (confirm('Anda yakin akan menyimpan data?')) {
				simpanTarif();
			};
		});

		$('.btnDump').on('click', function(event) {
			var $tempData = $('#'+$(this).data('tableId')).handsontable('getInstance');
			console.log($tempData.getData());
		});

		$('#searchProduk,#searchKlasifikasi').on('change', function(event) {
			if (!savedState && editedState) {
				if (confirm('Data belum disimpan. Yakin akan mengubah '+$(this).parent().find('span').text()+'?')) {
					loadDataTarif();
				};
			}
			else {
				loadDataTarif();
			};
		});
	});

</script>