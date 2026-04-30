<link href="<?php echo base_url('assets/css/bootstrap-multiselect.css') ?>" rel="stylesheet">
<?php
if (empty($bootstrap3)) {
	echo '<link href="' . base_url("assets/css/bootstrap-multiselect-ext-bs2.css") . '" rel="stylesheet">';
}
?>
<style type="text/css">
.checkbox-inline, .radio-inline {
    position: relative;
    display: inline-block;
    padding-left: 20px;
    margin-bottom: 0;
    font-weight: 400;
    vertical-align: middle;
    cursor: pointer;
}
label {
    display: inline-block;
    max-width: 100%;
    margin-bottom: 5px;
    font-weight: 700;
}
</style>

<!-- hidden modals go here -->
<div class="modalContainer">
	<?php $this->load->view('farmasi/modals/view_modal_setup_print'); ?>
	<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
		<div class="spinner"></div>
		<div class="div-notif">
			<span id="loading-notif" class="label label-info">Mengambil data ...</span>
		</div>
		<div class="div-notif">
			<div class="progress progress-striped">
			  <div class="bar" style="width: 0%;"></div>
			</div>
<!-- 			
			<div id="loading-progress" class="progress progress-info progress-striped active hide">
				<div class="bar" style="width: 0"></div>
			</div> -->
		</div>
	</div>
</div>

<div id="mdlPilihanExcel" class="modal hide fade">
  <div class="modal-body">
  	<p>Pilih laporan yang akan didownload :</p>
  	<form class="form-horizontal">
  		<input type="hidden" name="isCsvOrExcel" id="isCsvOrExcel">
		<div class="control-group">
		<div class="controls">
		<label class="checkbox">
		  <input type="checkbox" value="1" name="cbxDataPegawai" id="cbxDataPegawai">
		  Data Pegawai
		</label>
		</div>
		</div>
	    
		<div class="control-group">
		<div class="controls">
		<label class="checkbox">
		  <input type="checkbox" value="1" name="cbxDataPelatihanPegawai" id="cbxDataPelatihanPegawai">
		  Data Pelatihan Pegawai
		</label>
		</div>
		</div>
	</form>
  </div>
  <div class="modal-footer">
  	<button class="btn btn-success" id="btnCetakExcelEksekusi">Cetak</button>
  	<button class="btn btn-inverse" id="btnBatalCetak">Batal Cetak</button>
  </div>
</div>

<form id="frmPreviewLaporan">
	<div class="btn-group">
	</div>

	<span class="blinker right">SDM - LAPORAN DATA PEGAWAI/KARYAWAN</span>
	<div class="row-fluid well">
		<table>
			<tr>
				<td style="width: 100px;">Unit Kerja</td>
				<td>
					<label class="radio-inline">
					      <input type="radio" name="jenis_pilihan" value="semua" checked> Semua (Satker dan tanpa satker)
					    </label>
					
				</td>
				<td>
					<label class="radio-inline">
						<input type="radio" name="jenis_pilihan" value="nyontreng"> Pilih Satker :
					</label>
					
					<?php 
					showDropdownSatkerTree('name="satker" id="satker" style="width: 350px;" multiple placeholder="-- Pilih Satker --" disabled');
					?>
				</td>
				<td style="padding-left: 20px; padding-right: 5px">Status</td>
				<td colspan="2">
									<?php dropdownStatusPegawai($attributes = 'id="status" name="status"', $arrParams = array()); ?>
				</td>
				<td style="padding-left: 20px; padding-right: 5px">
					<button type="button" id="btnPreview" class="btn btn-primary"><i class="icon-file icon-white"></i>Cari</button>
				</td>
				<td style="padding-left: 20px; padding-right: 5px">
					<div class="btn-group">
<!--                                                 <button type="button" id="btnCetakLaser" class="btn btn-danger"><i class="icon-print icon-white"></i>Cetak PDF</button> -->
						<button type="button" id="btnCetakExcel" class="btn btn-success"><i class="icon-print icon-white"></i>Cetak Excel</button>
						<button type="button" id="btnCetakCSV" class="btn btn-success"><i class="icon-print icon-white"></i>Cetak CSV</button>
					</div>
				</td>
			</tr>
		</table> 
	</div>
	<div class="row-fluid well">
		<fieldset>
			<!--<legend>Laporan Ringkas Kehadiran Karyawan/Pegawai</legend>-->

			<div class="span12" style="margin-left: 0px;">
				<div id="htContent"></div>
			</div>
		</fieldset>
	</div>
</form>
<script type="text/javascript">
	var $selectUnitKerja = $('#satker');
	var $htContent = $('#htContent');
	var $htInstance = null;
	var arr_kode_ins = [];
	var aj_proses ;
	var last_index = 0;
	var tmpname = '';
	var tmpnamePelatihan = '';
	var isCheckedCbxDataPegawai = false;
	var isCheckedCbxDataPelatihanPegawai = false;
	$(document).ready(function() {
		$('#btnCetakLaser').on('click', function () {

					var status = $("#status").val(),
					satker = $("#satker").val();

		    bootbox.dialog("Silakan pilih ukuran kertas untuk mencetak", [{
			"label" : "Folio (F4)",
			"class" : "btn-success",
			"callback": function() {
			    var ukuranKertas = 'F4';
			    doPrintLaporanPdf(satker, status, ukuranKertas);
			}
		    }, {
			"label" : "A4",
			"class" : "btn-primary",
			"callback": function() {
			    var ukuranKertas = 'A4';
			    doPrintLaporanPdf(satker, status, ukuranKertas);
			}
		    }
		    ]);
	});

		$('#btnPreview').on('click', function(e) {
			loadLaporan(function(response) {
				if(response.msg != ''){
					bootbox.alert(response.msg);
				}
				$htInstance.loadData(response.data);
			});
		});

	$(document).on('click', '#btnCetakCSV', function () {
		$('input#cbxDataPegawai').prop('checked', false);
		$('input#cbxDataPelatihanPegawai').prop('checked', false);
		isCheckedCbxDataPegawai = false;
		isCheckedCbxDataPelatihanPegawai = false;
		$('#isCsvOrExcel').val('csv');
		$('#mdlPilihanExcel').modal('show');
	});

	$(document).on('click', '#btnCetakExcel', function () {
	 	$('input#cbxDataPegawai').prop('checked', false);
		$('input#cbxDataPelatihanPegawai').prop('checked', false);
	 	isCheckedCbxDataPegawai = false;
		isCheckedCbxDataPelatihanPegawai = false;
		$('#isCsvOrExcel').val('excel');
	 	$('#mdlPilihanExcel').modal('show');
	});

	$(document).on('click', '#btnCetakExcelEksekusi', function () {
		var isCsvOrExcel = $('#isCsvOrExcel').val();
		isCheckedCbxDataPegawai = $('input#cbxDataPegawai').is(':checked');
		isCheckedCbxDataPelatihanPegawai = $('input#cbxDataPelatihanPegawai').is(':checked');

		console.log(isCheckedCbxDataPegawai);
		console.log(isCheckedCbxDataPelatihanPegawai);

		if(!isCheckedCbxDataPegawai && !isCheckedCbxDataPelatihanPegawai){
			bootbox.alert('Mohon pilih data yang akan dicetak.');
		}else{
			$('#mdlPilihanExcel').modal('hide');
			if(isCsvOrExcel == 'excel'){
				var x = $('input[name="jenis_pilihan"]:checked').val();
				console.log(x);
				if(x == 'semua' && isCheckedCbxDataPelatihanPegawai){
					bootbox.dialog('Untuk cetak semua PEGAWAI satker dan semua data PELATIHAN file akan berformat CSV. CSV dapat diolah menjadi excel. Apakah anda akan melanjutkan cetak?', [{
							"label": "Ya",
							"class": "btn-warning",
							"callback": function(e) {
								$.ajax({
									url: '<?php echo site_url('sdm/laporan_data_pegawai/getInstalasi') ?>',
									type: 'post',
									dataType: 'json',
									beforeSend: function (jqXHR) {
										//showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
										$('#loading-notif').text('Mohon tunggu... Mengambil data instalasi...');
										$('#loading').modal('show');
										$('#loading-progress').show();
									},
									success: function(response) {
										arr_kode_ins = response.data;
										//arr_kode_ins = ['021904', '0312'];
										//console.log(arr_kode_ins);
										rekapDataPegawai();
									},
									error: function (jqXHR) {
										bootbox.alert('Gagal mengambil data. Terjadi kesalahan saat proses.');
										hideLoadingNotification();
									},
									complete: function (jqXHR) {
										hideLoadingNotification();
									}
								});
							}
						},
						{
							"label": "Tidak",
							"class": "btn-primary",
							"callback": function(e) {
								console.log('do nothing');
							}
						}
					]);
				}else{
					var urldownload = "<?php echo site_url('sdm/laporan_data_pegawai/exportExcel/print/1') ?>";
					    $.fileDownload(urldownload, {
						preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
						failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
						httpMethod: "post",
						data: {
									status: $("#status").val(),
									satker: $("#satker").val(),
									jenis_pilihan: $('input[name="jenis_pilihan"]:checked').val(),
									is_data_pegawai : isCheckedCbxDataPegawai,
									is_data_pelatihan : isCheckedCbxDataPelatihanPegawai,	
						},
				    });
				    return false;
				}
			}else{
				var x = $('input[name="jenis_pilihan"]:checked').val();
				if(x == 'semua'){
					$.ajax({
						url: '<?php echo site_url('sdm/laporan_data_pegawai/getInstalasi') ?>',
						type: 'post',
						dataType: 'json',
						beforeSend: function (jqXHR) {
							//showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
							$('#loading-notif').text('Mohon tunggu... Mengambil data instalasi...');
							$('#loading').modal('show');
							$('#loading-progress').show();
						},
						success: function(response) {
							arr_kode_ins = response.data;
							//arr_kode_ins = ['021904', '0312'];
							//console.log(arr_kode_ins);
							rekapDataPegawai();
						},
						error: function (jqXHR) {
							bootbox.alert('Gagal mengambil data. Terjadi kesalahan saat proses.');
							hideLoadingNotification();
						},
						complete: function (jqXHR) {
							hideLoadingNotification();
						}
					});
				}else{
					arr_kode_ins = $("#satker").val();
					//arr_kode_ins = ['021904', '0312'];
					//console.log(arr_kode_ins);
					rekapDataPegawai();
				}
			}
		}

	});

	$(document).on('click', '#btnBatalCetak', function () {
		//$(this).parent().parent().modal('hide');
		$('#mdlPilihanExcel').modal('hide');
	});

	$("input[type='radio'][name='jenis_pilihan']").on('click',function() {
	    $('#satker').multiselect("clearSelection");
	    var value = $(this).val();
	    if(value == 'nyontreng'){
		$('#satker').multiselect("enable");
		//$('#satker').attr('disabled', false);
	    }
	    if(value == 'semua'){
		$('#satker').multiselect("disable");
		//$('#satker').attr('disabled', true);
	    }
	});

	initTable();
	$('#satker').multiselect({
		includeSelectAllOption: true,
		enableFiltering: true,
		includeResetOption: true,
		includeResetDivider: true,
		enableCaseInsensitiveFiltering: true,
		maxHeight: 200,
		buttonClass: 'btn',
		buttonWidth: '350px',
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
						resetButton: '<li class="multiselect-reset text-center"><div class="input-group"><a class="btn btn-danger" style="width: 100%;"></a></div></li>'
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
					$selectUnitKerja.multiselect('select', arrChkVal);
				}
			}
		},
		afterSelect: function(values){
			console.log('xzc');
			console.log(values);
			//alert("Select value: "+values);
		},
	});	
	});

    function doPrintLaporanPdf(satker, status, ukuranKertas) {

	    var strSatker = '',
		    countSatker = satker.length;
	    ;

	    $.each(satker,function(i, val) {
		    strSatker += 'satker[]='+val;

		    if(i < countSatker-1) {
			    strSatker += '&';
		    }
	    });

			window.open('<?php echo site_url('sdm/laporan_data_pegawai/printLaporanPdfAllFilterResult'); ?>?' + strSatker + '&status=' + status + '&ukuranKertas=' + ukuranKertas, "PrintWindow", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");              
    }

	function loadLaporan(callback) {
		$.ajax({
			url: '<?php echo site_url('sdm/laporan_data_pegawai/loadLaporan') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				status: $("#status").val(),
				satker: $("#satker").val(),
				jenis_pilihan: $('input[name="jenis_pilihan"]:checked').val()
			},
			beforeSend: function (jqXHR) {
				showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
			},
			success: callback,
			error: function (jqXHR) {
			},
			complete: function (jqXHR) {
				hideLoadingNotification();
			}
		});
	}

	function initTable() {
		$htContent.handsontable({
			data: [],
			readOnly: true,
			startRows: 1,
			height: 500,
			currentRowClassName: 'currentRow',
			scrollH: 'auto',
			scrollV: 'auto',
			stretchH: 'all',
			rowHeaders: true,
			multiSelect: false,
			fillHandle: false,
			removeRowPlugin: true,
			enterMoves: {row: 0, col: 1},
			enterBeginsEditing: false,
			dataSchema: {
				JENIS_TENAGA : null,
				KELOMPOK_KETENAGAKERJAAN : null,
				TIPE_PEGAWAI_TEXT: null,
				NIP_BARU : null,
				NIP_LAMA : null,
				GELAR_DEPAN : null,
				NAMA : null,
				GELAR_BELAKANG : null,
				STATUS : null,
				GOLONGAN : null,
				TGL_AWAL_MASUK_RS : null,
				STRATA : null,
				PENDIDIKAN : null,
				NAMA_JABATAN_SIMKA : null,
				NAMA_JABATAN_RS : null,
				NAMA_JABATAN_STRUKTURAL : null,
				NAMA_JABATAN_FUNGSIONAL : null,
				NAMA_JABATAN_PELAKSANA : null,
				SATKER : null,
				LOKASI : null,
				EMAIL : null,
				NOKTP : null,
				HP : null,
				ALAMAT : null,
				TGL_LAHIR : null,
				TMP_LAHIR : null,
				AGAMA : null,
				JENIS_KELAMIN : null,
				NOSK_STR : null,
				TGL_AWAL_STR : null,
				TGL_AKHIR_STR : null,
				NOSK_SIP : null,
				TGL_AWAL_SIP : null,
				TGL_AKHIR_SIP : null,
				STATUS_PERKAWINAN : null,
				TGL_MENIKAH : null,
				JML_ANAK : null,
				SUAMI_OR_ISTRI : null,
				NAMA_SUAMI_ISTRI : null,
				TGL_LAHIR_SUAMI_ISTRI : null,
				PEKERJAAN_SUAMI_ISTRI : null,
				USIA_PEGAWAI : null,
				RANGE_UMUR_PEGAWAI : null,
				HANDKEY : null,
				JURUSAN : null
			},
			colHeaders: [
				'<b>AKSI</b>',
				'<b>JENIS TENAGA (REMUN)</b>',
				'<b>KELOMPOK KETENAGAKERJAAN</b>',
				'<b>TIPE</b>',
				'<b><?=strtoupper(LABEL_NIP)?> BARU</b>',
				'<b><?=strtoupper(LABEL_NIP)?> LAMA</b>',
				'<b>GELAR DEPAN</b>',
				'<b>NAMA</b>',
				'<b>GELAR BELAKANG</b>',
				'<b>STATUS</b>',
				'<b>ESELON</b>',
				'<b>GOLONGAN</b>',
				'<b>TMT KP</b>',
				'<b>TMT CPNS</b>',
				'<b>TMT PNS</b>',
				'<b>TMT MASUK RS</b>',
				'<b>TMT_TETAP</b>',
				'<b>TMT_PINDAH</b>',
				'<b>STRATA</b>',
				'<b>PENDIDIKAN</b>',
				'<b>JABATAN SIMKA (KEMENKES)</b>',
				'<b>JABATAN RS</b>',
				'<b>JABATAN STRUKTURAL</b>',
				'<b>JABATAN FUNGSIONAL</b>',
				'<b>JABATAN PELAKSANA</b>',
				'<b>SATUAN KERJA BARU</b>',
				'<b>LOKASI (SUB)</b>',
				'<b>DIREKTORAT</b>',
				'<b>NO KARPEG</b>',
				'<b>EMAIL</b>',
				'<b>NIK</b>',
				'<b>NO HP</b>',
				'<b>ALAMAT RUMAH</b>',
				'<b>TANGGAL LAHIR</b>',
				'<b>TEMPAT LAHIR</b>',
				'<b>AGAMA</b>',
				'<b>JENIS KELAMIN</b>',
				'<b>NO_SK_SPK</b>',
				'<b>TGL_AWAL_SPK</b>',
				'<b>TGL_AKHIR_SPK</b>',
				'<b>NO STR</b>',
				'<b>TGL TERBIT STR</b>',
				'<b>TGL HABIS STR</b>',
				'<b>NO SIP</b>',
				'<b>TGL TERBIT SIP</b>',
				'<b>TGL HABIS SIP</b>',
				'<b>STATUS PERKAWINAN</b>',
				'<b>TGL PERKAWINAN</b>',
				'<b>JML ANAK</b>',
				'<b>ISTRI / SUAMI</b>',
				'<b>NAMA ISTRI / SUAMI</b>',
				'<b>TGL LAHIR ISTRI / SUAMI</b>',
				'<b>PEKERJAAN</b>',
				'<b>USIA PEGAWAI</b>',
				'<b>RENTANG USIA PEGAWAI</b>',
				'<b>HANDKEY</b>',
				'<b>GOLDAR</b>',
			],
			columns: [
				{
					data: 'aksi',
					type: 'text',
					readOnly: true
				},
				{
					data: 'JENIS_TENAGA',
					type: 'text',
					readOnly: true
				},
				{
					data: 'KELOMPOK_KETENAGAKERJAAN',
					type: 'text',
					readOnly: true
				},
				{
					data: 'TIPE_PEGAWAI_TEXT',
					type: 'text',
					readOnly: true
				},
				{
					data: 'NIP_BARU',
					type: 'text',
					readOnly: true
				},
				{
					data: 'NIP_LAMA',
					type: 'text',
					readOnly: true
				},
				{
					data: 'GELAR_DEPAN',
					type: 'text',
					readOnly: true
				},
				{
					data: 'NAMA',
					type: 'text',
					readOnly: true
				},
				{
					data: 'GELAR_BELAKANG',
					type: 'text',
					readOnly: true
				},
				{
					data: 'STATUS',
					type: 'text',
					readOnly: true
				},
				{
					data: 'ESELON',
					type: 'text',
					readOnly: true
				},
				{
					data: 'GOLONGAN',
					type: 'text',
					readOnly: true
				},
				{
					data: 'TMT_KP',
					type: 'text',
					readOnly: true	
				},
				{
					data: 'TMT_CPNS',
					type: 'text',
					readOnly: true	
				},
				{
					data: 'TMT_PNS',
					type: 'text',
					readOnly: true	
				},
				{
					data: 'TGL_AWAL_MASUK_RS',
					type: 'text',
					readOnly: true
				},
				{
					data: 'TMT_TETAP',
					type: 'text',
					readOnly: true	
				},
				{
					data: 'TMT_PINDAH',
					type: 'text',
					readOnly: true	
				},
				{
					data: 'STRATA',
					type: 'text',
					readOnly: true
				},
				{
					data: 'PENDIDIKAN',
					type: 'text',
					readOnly: true
				},
				{
					data: 'NAMA_JABATAN_SIMKA',
					type: 'text',
					readOnly: true
				},
				{
					data: 'NAMA_JABATAN_RS',
					type: 'text',
					readOnly: true
				},
				{
					data: 'NAMA_JABATAN_STRUKTURAL',
					type: 'text',
					readOnly: true
				},
				{
					data: 'NAMA_JABATAN_FUNGSIONAL',
					type: 'text',
					readOnly: true
				},
				{
					data: 'NAMA_JABATAN_PELAKSANA',
					type: 'text',
					readOnly: true
				},
				{
					data: 'SATKER',
					type: 'text',
					readOnly: true
				},
				{
					data: 'LOKASI',
					type: 'text',
					readOnly: true
				},
								{
					data: 'DIREKTORAT',
					type: 'text',
					readOnly: true
				},
								{
					data: 'NO_KARPEG',
					type: 'text',
					readOnly: true
				},

								{
					data: 'EMAIL',
					type: 'text',
					readOnly: true
				},
								{
					data: 'NOKTP',
					type: 'text',
					readOnly: true
				},
								{
					data: 'HP',
					type: 'text',
					readOnly: true
				},
								{
					data: 'ALAMAT',
					type: 'text',
					readOnly: true
				},
								{
					data: 'TGL_LAHIR',
					type: 'text',
					readOnly: true
				},
								{
					data: 'TMP_LAHIR',
					type: 'text',
					readOnly: true
				},
								{
					data: 'AGAMA',
					type: 'text',
					readOnly: true
				},
								{
					data: 'JENIS_KELAMIN',
					type: 'text',
					readOnly: true
				},
				{
					data: 'NO_SK_SPK',
					type: 'text',
					readOnly: true
				},
				{
					data: 'TGL_AWAL_SPK',
					type: 'text',
					readOnly: true
				},
				{
					data: 'TGL_AKHIR_SPK',
					type: 'text',
					readOnly: true
				},

								{
					data: 'NOSK_STR',
					type: 'text',
					readOnly: true
				},
								{
					data: 'TGL_AWAL_STR',
					type: 'text',
					readOnly: true
				},
				{
					data: 'TGL_AKHIR_STR',
					type: 'text',
					readOnly: true
				},
								{
					data: 'NOSK_SIP',
					type: 'text',
					readOnly: true
				},
								{
					data: 'TGL_AWAL_SIP',
					type: 'text',
					readOnly: true
				},
				{
					data: 'TGL_AKHIR_SIP',
					type: 'text',
					readOnly: true
				},
								{
					data: 'STATUS_PERKAWINAN',
					type: 'text',
					readOnly: true
				},
								{
					data: 'TGL_MENIKAH',
					type: 'text',
					readOnly: true
				},
								{
					data: 'JML_ANAK',
					type: 'text',
					readOnly: true
				},
				{
					data: 'SUAMI_OR_ISTRI',
					type: 'text',
					readOnly: true
				},
								{
					data: 'NAMA_SUAMI_ISTRI',
					type: 'text',
					readOnly: true
				},
								{
					data: 'TGL_LAHIR_SUAMI_ISTRI',
					type: 'text',
					readOnly: true
				},
								{
					data: 'PEKERJAAN_SUAMI_ISTRI',
					type: 'text',
					readOnly: true
				},
								{
					data: 'USIA_PEGAWAI',
					type: 'text',
					readOnly: true
				},
								{
					data: 'RANGE_UMUR_PEGAWAI',
					type: 'text',
					readOnly: true
				},
				{
					data: 'HANDKEY',
					type: 'text',
					readOnly: true
				},
				{
					data: 'GOLDAR_TEXT',
					type: 'text',
					readOnly: true
				},
			],
			cells: function (row, col, prop) {
				this.renderer = tabelRender;
			},
			beforeKeyDown: function (event) {
				//beforeKeyDown(event);
			},
			afterChange: function (chg, src) {

			},
			afterSelectionEnd: function (row, col, row2, col2) {
				afterSelectionEnd(row, col, row2, col2)
			},
			afterLoadData: function (row, col, prop, cellProperties) {
				//tabelTindakanAffterLoadData(row, col, prop, cellProperties);
			}
		});
		$htInstance = $htContent.handsontable('getInstance');
	}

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

		let data_row = instance.getDataAtRow(row);

		if(prop == 'PENDIDIKAN'){
			if(data_row.JURUSAN != ''){
				$(td).text(data_row.JURUSAN);
			}
		}

		if(prop == 'aksi'){
			var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Riwayat';
			$(td).empty().append($icon);
			$(td).css({'cursor': 'pointer', 'text-align': 'center'});
			$(td).addClass('btn-warning');
		}

		$(td).on('click', function (e) {
			var selected = instance.getSelected()
						, currentRow = selected[0]
						, currentCol = selected[1]
						, currentProp = instance.colToProp(currentCol)
						, kode_baris = instance.getDataAtRowProp(currentRow, 'MPG_KODE');
						var params = '';
						params+='kode_baris='+kode_baris;
			if(currentProp == 'aksi') {
				window.open('<?php echo site_url('sdm/laporan_data_pegawai/previewRiwayat'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
			}
			e.stopImmediatePropagation();
		});

	}

	function afterSelectionEnd(row, col, row2, col2) {

	}

	function rekapDataPegawai() {
		if (typeof arr_kode_ins !== 'undefined' && arr_kode_ins.length > 0) {
			if(aj_proses){
				aj_proses.abort();
			}
		    aj_proses = $.ajax({
				url: '<?php echo site_url('sdm/laporan_data_pegawai/rekapDataPegawai') ?>',
				type: 'post',
				dataType: 'json',
				data: {
					kode_inst : arr_kode_ins[last_index],
					status: $("#status").val(),
					tmpname : tmpname,
					tmpnamePelatihan : tmpnamePelatihan,
					is_data_pegawai : isCheckedCbxDataPegawai,
					is_data_pelatihan : isCheckedCbxDataPelatihanPegawai
				},
				beforeSend: function (jqXHR) {
					var percent_done = Math.round((last_index+1) * 100 / arr_kode_ins.length);
					//showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
					$('#loading-notif').text('Mohon tunggu... Mengambil data instalasi...');
					$('#loading').modal('show');
					$('div.bar').css('width',percent_done+'%');
					$('#loading-progress').show();

				},
				success: function(response) {
					last_index += 1;
					console.log(last_index);
					if(last_index != arr_kode_ins.length){
						tmpname = response.tmpname;
						tmpnamePelatihan = response.tmpnamePelatihan;
						rekapDataPegawai();
					}
					else{
						if(response.tmpname){
							downloadFile(response.fileurl, 'LAPORAN DATA PEGAWAI.csv', response.tmpname);
						}
						if(response.tmpnamePelatihan){
							downloadFile(response.fileurlPelatihan, 'LAPORAN DATA PELATIHAN PEGAWAI.csv', response.tmpnamePelatihan);
						}
						tmpname = '';
						tmpnamePelatihan = '';
						last_index = 0;
						hideLoadingNotification();
					}
				},
				error: function (jqXHR) {
					bootbox.alert('Gagal mengambil data. Terjadi kesalahan saat proses.');
					hideLoadingNotification();
				},
				complete: function (jqXHR) {
					//hideLoadingNotification();

				}
			});
		}
	}

	function downloadFile(url, filename, tmpname) {
		var a = document.createElement("a");
		a.setAttribute("download", filename);
		a.href = url;
		a.click();
		if (typeof tmpname == 'string') {
			unlinkFile(tmpname);
		}
		$(a).remove();
	}

	function unlinkFile (tmpname) {
		$.ajax({
			url: "<?php echo site_url('sdm/laporan_data_pegawai/delete_tmp') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				tmpname: tmpname+'.csv',
			}
		})
		.done(function(res) {
			console.log('File temporary '+tmpname+' berhasil dihapus');
		})
		.fail(function() {
			showToast('error','Terjadi error saat menghapus temporary. Harap hubungi administrator IT.');
		})
		.always(function() {
		});
	}

</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<?php $this->load->view('sdm/view_general'); ?>