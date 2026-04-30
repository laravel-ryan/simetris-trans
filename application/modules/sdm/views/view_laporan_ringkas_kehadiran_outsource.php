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
	p.pTitleCenter {
		text-align: center;
		margin: 10px 0px 10px 0px;
	}
	table.custom-head td{
		border: 1px solid #dddddd;
	}
	.table thead td {
		text-align: center;
		vertical-align: middle;
	}
</style>

<form id="frmPreviewLaporan">
	<div class="btn-group">
	</div>

	<span class="blinker right">SDM - LAPORAN RINGKAS KEHADIRAN PEGAWAI/KARYAWAN</span>
	<div class="row-fluid well">
		<table>
			<tr>
				<td style="width: 100px;">Jenis <i> Outsourcing</i></td>
				<td>
					<?php dropdownStatusPegawai('name="statusPegawai" id="selectStatusPegawai" style="width: 350px;" multiple', array('isOutsource' => '1')); ?>
				</td>
				<td style="padding-left: 20px; padding-right: 5px">Periode</td>
				<td colspan="2">
					<select class="input-small" id="selectBulan" name="bulan">
						<option value="01">Januari</option>
						<option value="02">Februari</option>
						<option value="03">Maret</option>
						<option value="04">April</option>
						<option value="05">Mei</option>
						<option value="06">Juni</option>
						<option value="07">Juli</option>
						<option value="08">Agustus</option>
						<option value="09">September</option>
						<option value="10">Oktober</option>
						<option value="11">November</option>
						<option value="12">Desember</option>
					</select>
					<select id="selectTahun" name="tahun" class="input-small">
						<?php echo $optionTahun; ?>
					</select>

				</td>
				<td style="padding-left: 20px; padding-right: 5px">
					<button type="button" id="btnPreview" class="btn btn-primary"><i class="icon-file icon-white"></i>Preview</button>
				</td>
				<td style="padding-left: 20px; padding-right: 5px">
					<div class="btn-group">
						<button type="button" id="btnCetakLaser" class="btn btn-danger"><i class="icon-print icon-white"></i>Cetak PDF</button>
						<button type="button" id="btnCetak" class="btn btn-primary"><i class="icon-print icon-white"></i>Cetak LX</button>
						<button type="button" id="btnDownloadExcel" class="btn btn-success"><i class="icon-white icon-download-alt"></i> Unduh Excel</button>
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
		<p><b>Keterangan:</b></p>
		<table>
			<tr>
				<td>SD</td>
				<td>: Sakit Dengan Surat Keterangan Dokter</td>
			</tr>
			<tr>
				<td>IR</td>
				<td>: Ijin Resmi per Surat Pribadi/Keluarga</td>
			</tr>
			<tr>
				<td>A</td>
				<td>: Alpa/Tanpa Keterangan</td>
			</tr>
			<tr>
				<td>CR</td>
				<td>: Cuti Resmi</td>
			</tr>
			<tr>
				<td>TR</td>
				<td>: Tugas Resmi Ditunjukkan Dengan Surat Tugas Untuk Kepentingan Dinas</td>
			</tr>
			<tr>
				<td>LA</td>
				<td>: Lain-lain</td>
			</tr>
		</table>
	</div>
</form>

<!--BEGIN LOADING MODAL------------------------------------------------------------------------------------------------------------->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading-notif" class="label label-important">Menyimpan</span>
	</div>
</div>
<!--END OF LOADING MODAL------------------------------------------------------------------------------------------------------------->

<script type="text/javascript">
	$(document).ready(function () {
		/***************************************************************************
		 * GLOBAL VAR
		 ***************************************************************************/
		var $htContent = $('#htContent'),
				$htInstance = $htContent.handsontable('getInstance'),
				$selectStatusPegawai = $('#selectStatusPegawai'),
				$selectBulan = $('#selectBulan'),
				$selectTahun = $('#selectTahun'),
				colHeaders = '<?php echo $colHeaders; ?>',
				dataRingkasKehadiran = [],
				setDefaultSatkerOpt = '<?php echo $setDefaultSatkerOpt; ?>'
				;

		var date_validator_regexp = /^\d{2}\/\d{2}\/\d{4}$/,
				time_validator_regexp = /^\d{2}\:\d{2}$/
				;

		$("#inputTanggal").val(getServerDate());

		$('.date').datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			endDate: currentDate(getServerDate()),
			autoclose: true
		});

		function currentDate(strDate) {
			splitDate = strDate.split('-');
			d = splitDate[0];
			m = splitDate[1];
			y = splitDate[2];

			dNumber = parseInt(d);
			mNumber = parseInt(m) - 1;


			return new Date(y, mNumber, dNumber, 23, 59, 59);
		}

		// INIT
		$('#selectStatusPegawai').multiselect({
			includeSelectAllOption: false,
			enableFiltering: true,
			enableCaseInsensitiveFiltering: true,
			maxHeight: 200,
			buttonClass: 'btn',
			buttonWidth: '350px',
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
						$selectStatusPegawai.multiselect('select', arrChkVal);
					}
				}
			}
		});
		initTable();

		//        $("#htContent th").empty();
		$("#htContent thead").html(colHeaders);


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

		$(document).on('click', '#btnPreview', function () {
			showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');

			$.ajax({
				url: "<?php echo site_url('sdm/laporan_ringkas_kehadiran_outsource/previewLaporan'); ?>",
				type: 'post',
				dataType: 'json',
				data: {
					statusPegawaiKode: $selectStatusPegawai.val(),
					bulan: $selectBulan.val(),
					tahun: $selectTahun.val()
				},
				success: function (response) {
					//console.log(response);
					dataRingkasKehadiran = response['dataRingkasKehadiran'];
					$htInstance.selectCell(0, 0);
					$htInstance.loadData(dataRingkasKehadiran);
				},
				error: function (jqXHR) {
					console.log('statusText: ' + jqXHR.statusText);
					bootbox.alert("Data belum berhasil dimuat. Mohon ulangi kembali.");
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
			$htContent.handsontable({readOnly: true});
		});

		$(document).on('click', '#btnCetak', function (event) {
			bootbox.confirm("Anda yakin ingin mencetak?", function (confirm) {
				if (confirm) {
					$.ajax({
						url: '<?php echo site_url('sdm/laporan_ringkas_kehadiran_outsource/printLaporan') ?>',
						type: 'post',
						dataType: 'json',
						data: {
							statusPegawaiKode: $selectStatusPegawai.val(),
							unitText: $('#selectStatusPegawai option:selected').text(),
							bulan: $selectBulan.val(),
							tahun: $selectTahun.val()
						},
						beforeSend: function (jqXHR) {
							showLoadingNotification("Sedang meminta data data dari server");
						},
						success: function (response) {
							bootbox.alert(response['message']);
						},
						error: function (jqXHR) {
							console.log('statusText: ' + jqXHR.statusText);
						},
						complete: function (jqXHR) {
							hideLoadingNotification();
							//console.log('statusText: '+jqXHR.statusText);
						}
					});
				}
				event.stopImmediatePropagation();
			});
		});

		$(document).on('click', '#btnCetakLaser', function () {
			var statusPegawaiKode = $selectStatusPegawai.val(),
					bulan = $selectBulan.val(),
					tahun = $selectTahun.val()
					;

			bootbox.dialog("Silakan pilih ukuran kertas untuk mencetak", [{
					"label": "Folio (F4)",
					"class": "btn-success",
					"callback": function () {
						var ukuranKertas = 'F4';
						doPrintLaporanPdf(statusPegawaiKode, bulan, tahun, ukuranKertas);
					}
				}, {
					"label": "A4",
					"class": "btn-primary",
					"callback": function () {
						var ukuranKertas = 'A4';
						doPrintLaporanPdf(statusPegawaiKode, bulan, tahun, ukuranKertas);
					}
				}
			]);
		});


		function doPrintLaporanPdf(statusPegawaiKode, bulan, tahun, ukuranKertas) {

			var strStatusPegawaiKode = '',
					countStatusPegawaiKode = statusPegawaiKode.length;
			;

			$.each(statusPegawaiKode, function (i, val) {
				strStatusPegawaiKode += 'statusPegawaiKode[]=' + val;

				if (i < countStatusPegawaiKode - 1) {
					strStatusPegawaiKode += '&';
				}
			});

			window.open('<?php echo site_url('sdm/laporan_ringkas_kehadiran_outsource/printLaporanPdf'); ?>?' + strStatusPegawaiKode + '&bulan=' + bulan + '&tahun=' + tahun + '&ukuranKertas=' + ukuranKertas, "PrintWindow", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
		}

		/***********************************************************************
		 * HT SECTION
		 **********************************************************************/
		function initTable() {
			$htContent.handsontable({
				data: dataRingkasKehadiran,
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
					namaPegawai: null,
					totalDinas: null,
					hadirKerja: null,
					hadirLibur: null,
					sd: null,
					ir: null,
					a: null,
					cr: null,
					tr: null,
					la: null,
					terlambat: null,
					pulangCepat: null,
					jamEfektif: null
				},
				//colWidths: [5, 15, 8, 8],
				//                colHeaders: [
				//                    '<b>NIP/NIK</b>',
				//                    '<b>NAMA PEGAWAI</b>',
				//                    '<b>TOTAL DINAS</b>',
				//                    '<b>JAM</b>',
				//                    '<b>STATUS</b>',
				//                    '<b>READER</b>',
				//                    '<b>AKTIF</b>',
				//                ],
				columns: [
					{
						data: 'nip',
						type: 'text',
						readOnly: true
					},
					{
						data: 'namaPegawai',
						type: 'text',
						readOnly: true
					},
					{
						data: 'namaSatker',
						type: 'text',
						readOnly: true
					},
					{
						data: 'statusVerif',
						type: 'text',
						readOnly: true
					},
					{
						data: 'totalDinas',
						type: 'text',
						readOnly: true
					},
					{
						data: 'hadirKerja',
						type: 'text',
						readOnly: true
					},
					{
						data: 'hadirLibur',
						type: 'text',
						readOnly: true
					},
					{
						data: 'sd',
						type: 'text',
						readOnly: true
					},
					{
						data: 'ir',
						type: 'text',
						readOnly: true
					},
					{
						data: 'a',
						type: 'text',
						readOnly: true
					},
					{
						data: 'cr',
						type: 'text',
						readOnly: true
					},
					{
						data: 'tr',
						type: 'text',
						readOnly: true
					},
					{
						data: 'la',
						type: 'text',
						readOnly: true
					},
					{
						data: 'terlambat',
						type: 'text',
						readOnly: true
					},
					{
						data: 'pulangCepat',
						type: 'text',
						readOnly: true
					},
					{
						data: 'jamEfektif',
						type: 'text',
						readOnly: true
					}
				],
				cells: function (row, col, prop) {
					this.renderer = tabelRender
				},
				beforeKeyDown: function (event) {
					//beforeKeyDown(event);
				},
				afterChange: function (chg, src) {
					afterChange(chg, src);
				},
				onSelection: function (chg, src) {
					//                tabelTindakanOnSelec(chg, src);
				},
				afterLoadData: function (row, col, prop, cellProperties) {
					//tabelTindakanAffterLoadData(row, col, prop, cellProperties);
				}
			});
			//            $htContent.handsontable({readOnly: true});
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
		}

		function afterChange(chg, src) {
			if (src === 'edit') {
				if (chg) {
					// fix bad value on checkbox delete/backspace
					$cellmeta = $htInstance.getCellMeta(chg[0][0], $htInstance.propToCol(chg[0][1]));
					if (typeof $cellmeta.checkedTemplate !== 'undefined') {
						if (chg[0][3] == '') {
							$htInstance.setDataAtRowProp(chg[0][0], chg[0][1], $cellmeta.uncheckedTemplate, 'manual');
						}
						;
					}
					;
				}
				;
			}
			;
		}

		$(document).on('click', '#btnDownloadExcel', function () {
			var urldownload = "<?php echo site_url('sdm/laporan_ringkas_kehadiran_outsource/exportExcel') ?>" + "?r=" + Math.random();
			
			$.fileDownload(urldownload, {
				preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
				// failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
				failCallback: function (responseHtml, url) {
					bootbox.alert(responseHtml);
				},
				httpMethod: "post",
				data: $('#frmPreviewLaporan').serialize()
			});
			return false;
		});
	}); // end of document ready
</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<?php $this->load->view('sdm/view_general'); ?>