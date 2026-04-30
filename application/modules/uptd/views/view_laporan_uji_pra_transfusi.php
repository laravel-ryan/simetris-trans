<style>
	.add-on{
		margin-top: 0px !important;
	}
	div.wrapper-judul{
		background-color: #333;
		color:#FFFFFF;
		margin: 0px;
		text-align: justify;
		width: 100%;
	}
	h4.judul{
		display: inline-block;
		margin: 10px;
		padding: 0px;
		color: #FFFFFF;
	}
	#divContentLaporan{
		color: #000000;
	}
	.reactive{background-color: #DE9090;}
	.input-tanggal {
		width: 95px;
	}
	#formCari td {
		white-space: nowrap !important;
	}
	.fixed-table-container {
		background-color: #FFFFFF !important;
	}
	th{
		text-align: center !important;
		vertical-align: middle !important;
	}
	#tableLaporanHasilChlia_wrapper .dataTables_length, #tableLaporanHasilNat_wrapper .dataTables_length {
		padding-top: 0.25em !important;
		margin-left: 50px;
	}
	#tableLaporanHasilChlia_wrapper .dataTables_length select, #tableLaporanHasilNat_wrapper .dataTables_length select {
		width: 75px !important;
	}
	.nowrap {
		white-space: nowrap !important;
	}
	.col-left {
		text-align: left !important;
	}
	.col-center {
		text-align: center !important;
	}
	.col-right {
		text-align: right !important;
	}
</style>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
	</div>
</div>
<div class="row-fluid">
	<span class="blinker right"><?php echo $kodeMapping['titleMenu'] ?></span>
</div>
<br>
<div id="divContentLaporan" class="row-fluid well">
	<div class="bs-docs-example" style="margin: 0px;">
		<div class="row-fluid">
				<legend><h4>FILTER PENCARIAN</h4></legend>
			<form id="formCari" method="POST">
				<div class="span4">
					<table>
						<tr>
							<td style="width: 120px;"><label for="cbxTglWo"><input type="checkbox" id="cbxTglWo" name="cbxTglWo" />&nbsp;Tgl. WO</label></td>
							<td>
								<div id="dateTglAwalWo" class="input-append date">
									<input type="text" id="inputTglAwalWo" name="tanggalAwalWo" class="input-tanggal" data-format="dd-MM-yyyy hh:mm"/>
									<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
								</div> &nbsp;s/d
								<div id="dateTglAkhirWo" class="input-append date">
									<input type="text" id="inputTglAkhirWo" name="tanggalAkhirWo" class="input-tanggal" data-format="dd-MM-yyyy hh:mm"/>
									<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
								</div>
							</td>
						</tr>
						<tr>
							<td><label for="cbxTglSample"><input type="checkbox" id="cbxTglSample" name="cbxTglSample" />&nbsp;Tgl. Sample</label></td>
							<td>
								<div id="dateTglAwalSample" class="input-append date">
									<input type="text" id="inputTglAwalSample" name="tanggalAwalSample" class="input-tanggal" data-format="dd-MM-yyyy hh:mm"/>
									<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
								</div> &nbsp;s/d
								<div id="dateTglAkhirSample" class="input-append date">
									<input type="text" id="inputTglAkhirSample" name="tanggalAkhirSample" class="input-tanggal" data-format="dd-MM-yyyy hh:mm"/>
									<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
								</div>
							</td>
						</tr>
						<tr>
							<td><label for="cbxTglLembarKerja"><input type="checkbox" id="cbxTglLembarKerja" name="cbxTglLembarKerja" />&nbsp;Tgl. Lembar Kerja</label></td>
							<td>
								<div id="dateTglAwalLembarKerja" class="input-append date">
									<input type="text" id="inputTglAwalLembarKerja" name="tanggalAwalLembarKerja" class="input-tanggal" data-format="dd-MM-yyyy hh:mm"/>
									<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
								</div> &nbsp;s/d
								<div id="dateTglAkhirLembarKerja" class="input-append date">
									<input type="text" id="inputTglAkhirLembarKerja" name="tanggalAkhirLembarKerja" class="input-tanggal" data-format="dd-MM-yyyy hh:mm"/>
									<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
								</div>
							</td>
						</tr>
						<tr>
							<td><label for="cbxNoWo"><input type="checkbox" id="cbxNoWo" />&nbsp;No. WO</label></td>
							<td><input type="text" id="inputNoWo" name="noWo" class="input-large"/></td>
						</tr>
						<tr>
							<td><label for="cbxNoSampel"><input type="checkbox" id="cbxNoSampel" />&nbsp;No. Sampel</label></td>
							<td><input type="text" id="inputNoSampel" name="noSampel" class="input-large"/></td>
						</tr>
						<tr>
							<td><label for="cbxNoLembarKerja"><input type="checkbox" id="cbxNoLembarKerja" />&nbsp;No. Lembar Kerja</label></td>
							<td><input type="text" id="inputNoLembarKerja" name="noLembarKerja" class="input-large"/></td>
						</tr>
					</table>
				</div>
				<div class="span4">
					<table>
						<tr>
							<td><label for="cbxNoRm"><input type="checkbox" id="cbxNoRm" />&nbsp;No. RM</label></td>
							<td><input type="text" id="inputNoRm" name="noRm" class="input-large"/></td>
						</tr>
						<tr>
							<td style="width: 120px;"><label for="cbxNama"><input type="checkbox" id="cbxNama" />&nbsp;Nama Pasien</label></td>
							<td><input type="text" id="inputNama" name="nama" class="input-large"/></td>
						</tr>
						<tr>
							<td><label for="cbxTglLahir"><input type="checkbox" id="cbxTglLahir" />&nbsp;Tgl. Lahir</label></td>
							<td>
								<div id="dateTglLahir" class="input-append date">
									<input type="text" id="inputTglLahir" name="tanggalLahir" class="input-tanggal" data-format="dd-MM-yyyy"/>
									<span class="add-on"><i data-date-icon="icon-calendar"></i></span>
								</div>
							</td>
						</tr>
						<tr>
							<td><label for="cbxGolonganDarah"><input type="checkbox" id="cbxGolonganDarah" />&nbsp;Gol. Darah</label></td>
							<td>
								<?php showDropdownGolongandarah('id="selectGolonganDarah" name="golonganDarah" class="input-large"'); ?>
							</td>
						</tr>
						<tr>
							<td><label for="cbxRhesus"><input type="checkbox" id="cbxRhesus" />&nbsp;Rhesus</label></td>
							<td>
								<select id="selectRhesus" name="rhesus" class="input-large">
									<option value="">-- Pilih --</option>
									<option value="1">Positif</option>
									<option value="2">Negatif</option>
								</select>
							</td>
						</tr>
						<tr>
							<td><label for="cbxJenisKelamin"><input type="checkbox" id="cbxJenisKelamin" />&nbsp;Jenis Kelamin</label></td>
							<td>
								<select id="selectJenisKelamin" name="jenisKelamin" class="input-large">
									<option value="">-- Pilih --</option>
									<option value="L">Laki-laki</option>
									<option value="P">Perempuan</option>
								</select>
							</td>
						</tr>
					</table>
				</div>
				<div class="span4">
					<table>
						<tr>
							<td><label for="cbxUsia"><input type="checkbox" id="cbxUsia" />&nbsp;Usia (Tahun)</label></td>
							<td>
								<input type="number" id="inputUsiaAwal" name="usiaAwal" class="input-small" placeholder="Dari" min="0" max="150"/>
								&nbsp;s/d&nbsp;
								<input type="number" id="inputUsiaAkhir" name="usiaAkhir" class="input-small" placeholder="Sampai" min="0" max="150"/>
							</td>
						</tr>
						<tr>
							<td><label for="cbxJenisPly"><input type="checkbox" id="cbxJenisPly" />&nbsp;Jenis Pelayanan</label></td>
							<td>
								<select id="inputJenisPly" name="jenisPly" class="capitalize input-large">
									<?php echo dropdownJenisPelayananOption('', array(JNS_PLY_PENUNJANG, JNS_PLY_HOMECARE)); ?>
								</select>	
							</td>
						</tr>
						<tr>
							<td><label for="cbxPoliklinik"><input type="checkbox" id="cbxPoliklinik" />&nbsp;Poliklinik</label></td>
							<td>
								<select id="inputPoliklinik" name="poliklinik" class="input-large">
									<option value="">-- Pilih --</option>
								</select>
							</td></td>
						</tr>
						<tr>
							<td><label for="cbxSubPoliklinik"><input type="checkbox" id="cbxSubPoliklinik" />&nbsp;Sub Poliklinik</label></td>
							<td>
								<select id="inputSubPoliklinik" name="subPoliklinik" class="input-large">
									<option value="">-- Pilih --</option>
								</select>
							</td></td>
						</tr>
						<tr>
							<td><label for="cbxPetugasProses"><input type="checkbox" id="cbxPetugasProses" />&nbsp;Petugas Proses</label></td>
							<td>
								<?php dropdownPegawaiUptd('id="inputPetugasProses" name="petugasProses" class="input-large"'); ?>
							</td>
						</tr>
						<tr>
							<td><label for="cbxHasilCrossMatch"><input type="checkbox" id="cbxHasilCrossMatch" />&nbsp;Hasil Cross Match</label></td>
							<td>
								<select id="inputHasilCrossMatch" name="hasilCrossMatch" class="input-large">
									<option value="">-- Pilih --</option>
									<option value="1">Compatible</option>
									<option value="2">Incompatible</option>
								</select>
							</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>
								<div class="btn-group">
									<button type="submit" id="btnCari" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Cari</button>
									<button type="button" id="btnExcel" class="btn btn-inverse"><i class="fa fa-lg fa-download"></i> Excel</button>
									<button type="button" id="btnReset" class="btn btn-danger"><i class="fa fa-lg fa-undo"></i> Reset</button>
								</div>
							</td>
						</tr>
					</table>	
				</div>
			</form>
		</div>
		<div class="row-fluid wrapper-judul">
			<h4 class="judul"><?php echo $kodeMapping['titleMenu']; ?></h4>
		</div>
		<div class="row-fluid">
			<div class="table table-hover">
				<table id="tableLaporanUjiPraTransfusi">
					<thead>
						<tr>
							<th rowspan="2">NO.</th>
							<th rowspan="2">NAMA PASIEN</th>
							<th rowspan="2">NO. RM</th>
							<th rowspan="2">GOL. DARAH</th>
							<th rowspan="2">RHESUS</th>
							<th rowspan="2">USIA</th>
							<th rowspan="2">GENDER</th>
							<th rowspan="2">NO. WO</th>
							<th rowspan="2">NO. SAMPEL</th>
							<th rowspan="2">NO. LEMBAR KERJA</th>
							<th rowspan="2">TGL. LEMBAR KERJA</th>
							<th rowspan="2">JENIS PELAYANAN</th>
							<th rowspan="2">POLIKLINIK</th>
							<th rowspan="2">SUB KLINIK</th>
							<th colspan="10">JENIS KOMPONEN DARAH</th>
							<th rowspan="2">TOTAL</th>
							<th rowspan="2">HASIL UJI</th>
							<th rowspan="2">PETUGAS PROSES</th>
						</tr>
						<tr>
							<th>WB</th>
							<th>PRC</th>
							<th>TC</th>
							<th>FFP</th>
							<th>AHF</th>
							<th>WRC</th>
							<th>TA</th>
							<th>LP</th>
							<th>PK</th>
							<th>PRC LDP</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global_pelayanan.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>

<script>
	let tableLaporanUjiPraTransfusi;

	$(document).ready(function () {
		declareTable();

		// Initialize date pickers
		$('#dateTglAwalWo, #dateTglAkhirWo, #dateTglAwalSample, #dateTglAkhirSample, #dateTglAwalLembarKerja, #dateTglAkhirLembarKerja').datetimepicker({
			language: 'pt-BR',
			autoclose: true,
			format: 'dd-MM-yyyy hh:mm',
			pickTime: true
		});

		$('#dateTglLahir').datetimepicker({
			language: 'pt-BR',
			autoclose: true,
			format: 'dd-MM-yyyy',
			pickTime: false
		});

		// Set default date
		$('#inputTglAwalWo').val(getServerDate() + ' 00:00');
		$('#inputTglAkhirWo').val(getServerDate() + ' 23:59');
		$('#cbxTglWo').prop('checked', true);

		$('#formCari').validate({
			submitHandler: function (form) {
				load_data();
				return false;
			}
		});

		// Date mask
		$(document).on('focus', '#inputTglAwalWo, #inputTglAkhirWo, #inputTglAwalSample, #inputTglAkhirSample, #inputTglAwalLembarKerja, #inputTglAkhirLembarKerja', function () {
			$(this).mask("99-99-9999 99:99");
		});

		$(document).on('focus', '#inputTglLahir', function () {
			$(this).mask("99-99-9999");
		});

		// Checkbox change handlers
		$(document).on('change', '#cbxTglWo', function () {
			if ($(this).is(':checked')) {
				$('#inputTglAwalWo').val(getServerDate() + ' 00:00');
				$('#inputTglAkhirWo').val(getServerDate() + ' 23:59');
			} else {
				$('#inputTglAwalWo, #inputTglAkhirWo').val('');
			}
		});

		$(document).on('change', '#cbxTglSample', function () {
			if ($(this).is(':checked')) {
				$('#inputTglAwalSample').val(getServerDate() + ' 00:00');
				$('#inputTglAkhirSample').val(getServerDate() + ' 23:59');
			} else {
				$('#inputTglAwalSample, #inputTglAkhirSample').val('');
			}
		});

		$(document).on('change', '#cbxTglLembarKerja', function () {
			if ($(this).is(':checked')) {
				$('#inputTglAwalLembarKerja').val(getServerDate() + ' 00:00');
				$('#inputTglAkhirLembarKerja').val(getServerDate() + ' 23:59');
			} else {
				$('#inputTglAwalLembarKerja, #inputTglAkhirLembarKerja').val('');
			}
		});

		$(document).on('change', '#cbxTglLahir', function () {
			if (!$(this).is(':checked')) {
				$('#inputTglLahir').val('');
			}
		});

		// Input field handlers
		var inputFields = ['#cbxNoWo', '#cbxNoSampel', '#cbxNoLembarKerja', '#cbxNoRm', '#cbxNama', '#cbxGolonganDarah', '#cbxRhesus', '#cbxJenisKelamin', '#cbxUsia', '#cbxJenisPly', '#cbxPoliklinik', '#cbxSubPoliklinik', '#cbxPetugasProses', '#cbxHasilCrossMatch'];
		var inputTargets = ['#inputNoWo', '#inputNoSampel', '#inputNoLembarKerja', '#inputNoRm', '#inputNama', '#selectGolonganDarah', '#selectRhesus', '#selectJenisKelamin', '#inputUsiaAwal', '#inputJenisPly', '#inputPoliklinik', '#inputSubPoliklinik', '#inputPetugasProses', '#inputHasilCrossMatch'];

		for (let i = 0; i < inputFields.length; i++) {
			$(document).on('change', inputFields[i], function () {
				if ($(this).is(':checked')) {
					$(inputTargets[i]).focus();
				} else {
					if (inputTargets[i].includes('select')) {
						$(inputTargets[i]).val('');
					} else if (inputTargets[i] === '#inputUsiaAwal') {
						$('#inputUsiaAwal, #inputUsiaAkhir').val('');
					} else {
						$(inputTargets[i]).val('');
					}
				}
			});

			$(document).on('focus', inputTargets[i], function () {
				$(inputFields[i]).prop('checked', true);
			});

			$(document).on('blur change', inputTargets[i], function () {
				if ($(this).val() === '') {
					$(inputFields[i]).prop('checked', false);
				}
			});
		}

		// Special handlers for age inputs
		$(document).on('focus', '#inputUsiaAkhir', function () {
			$('#cbxUsia').prop('checked', true);
		});

		$(document).on('blur', '#inputUsiaAkhir', function () {
			if ($('#inputUsiaAwal').val() === '' && $(this).val() === '') {
				$('#cbxUsia').prop('checked', false);
			}
		});

		// Auto-disable date filters when specific search fields are used
		$(document).on('change', '#inputNoWo, #inputNoSampel, #inputNoLembarKerja, #inputNoRm', function () {
			let hasValue = $('#inputNoWo').val() !== '' || $('#inputNoSampel').val() !== '' || 
			               $('#inputNoLembarKerja').val() !== '' || $('#inputNoRm').val() !== '';
			if (hasValue) {
				$('#cbxTglWo, #cbxTglSample, #cbxTglLembarKerja').prop('checked', false);
				$('#inputTglAwalWo, #inputTglAkhirWo, #inputTglAwalSample, #inputTglAkhirSample, #inputTglAwalLembarKerja, #inputTglAkhirLembarKerja').val('');
			} else {
				$('#cbxTglWo').prop('checked', true);
				$('#inputTglAwalWo').val(getServerDate() + ' 00:00');
				$('#inputTglAkhirWo').val(getServerDate() + ' 23:59');
			}
		});

		$(document).on('click', '#btnReset', function () {
			clear_form('formCari');
			$('#cbxTglWo').prop('checked', true);
			$('#inputTglAwalWo').val(getServerDate() + ' 00:00');
			$('#inputTglAkhirWo').val(getServerDate() + ' 23:59');
		});

		$(document).on('click', '#btnExcel', function () {
			exportExcel();
		});

		// Add onChange handler for jenis pelayanan to load sub pelayanan
		$(document).on('change', '#inputJenisPly', function () {
			let selectedValue = $(this).val();
			if (selectedValue !== '') {
				getSubPelayanan(selectedValue);
			} else {
				$('#inputPoliklinik').val('');
				$('#inputSubPoliklinik').val('');
			}
		});

		// Add onChange handler for poliklinik to load ruang rawat
		$(document).on('change', '#inputPoliklinik', function () {
			let selectedValue = $(this).val();
			if (selectedValue !== '') {
				getRuangRawat(selectedValue);
			} else {
				$('#inputSubPoliklinik').val('');
			}
		});
	});

	function declareTable(){
		tableLaporanUjiPraTransfusi = $('#tableLaporanUjiPraTransfusi').DataTable({
			scrollY: '400px',
			scrollX: true,
			lengthMenu: [100, 250, 500],
			pagingType: 'full_numbers',
			dom: 'frt<"bottom"il<"right"p>>',
			orderable: true,
			// searching: false,
			info: true,
			columns: [
				{data: null, name: 'no', className: 'col-center nowrap', orderable: false},
				{data: 'NAMA_PASIEN', className: 'nowrap'},
				{data: 'NORM', className: 'col-center nowrap'},
				{data: 'NAMA_GOL_DARAH', className: 'col-center nowrap'},
				{data: 'NAMA_RHESUS', className: 'col-center nowrap'},
				{data: 'USIA', className: 'col-center nowrap'},
				{data: 'GENDER', className: 'col-center nowrap'},
				{data: 'NO_WO', className: 'col-center nowrap'},
				{data: 'NO_SAMPLE', className: 'col-center nowrap'},
				{data: 'NO_LEMBAR_KERJA', className: 'col-center nowrap'},
				{
					data: 'TGL_LEMBAR_KERJA', 
					className: 'col-center nowrap',
					render: function(data, type, row) {
						if (type === 'sort' || type === 'type') {
							// Convert DD-MM-YYYY HH:MM to YYYYMMDD HHMM for sorting
							if (data && data.length >= 16) {
								let parts = data.split(' ');
								if (parts.length === 2) {
									let datePart = parts[0].split('-');
									let timePart = parts[1].replace(':', '');
									if (datePart.length === 3) {
										return datePart[2] + datePart[1] + datePart[0] + timePart;
									}
								}
							}
							return data || '';
						}
						return data || '';
					}
				},
				{data: 'NAMA_JENIS_PLY', className: 'nowrap'},
				{data: 'NAMA_POLIKLINIK', className: 'nowrap'},
				{data: 'NAMA_SUB_KLINIK', className: 'nowrap'},
				{data: 'WB', className: 'col-center nowrap'},
				{data: 'PRC', className: 'col-center nowrap'},
				{data: 'TC', className: 'col-center nowrap'},
				{data: 'FFP', className: 'col-center nowrap'},
				{data: 'AHF', className: 'col-center nowrap'},
				{data: 'WRC', className: 'col-center nowrap'},
				{data: 'TA', className: 'col-center nowrap'},
				{data: 'LP', className: 'col-center nowrap'},
				{data: 'PK', className: 'col-center nowrap'},
				{data: 'PRC_LDP', className: 'col-center nowrap'},
				{data: 'TOTAL', className: 'col-center nowrap'},
				{data: 'HASIL_RINGKAS', className: 'nowrap'},
				{data: 'NAMA_PEG_PROSES', className: 'nowrap'}
			],
			rowCallback: function(row, data, index) {
				let page_info = tableLaporanUjiPraTransfusi.page.info();
				let page = page_info.page;
				let start = page_info.start;
				let no = start + index + 1;
				$(row).find('td:eq(0)').html(no);
			}
		});
	}

	function load_data() {
		$.ajax({
			url: "<?php echo site_url('uptd/laporan_uji_pra_transfusi/load_data') ?>",
			type: 'post',
			data: $('#formCari').serialize(),
			dataType: 'json',
			beforeSend: function () {
				$("#loading").modal('show');
			},
			success: function (response) {
				tableLaporanUjiPraTransfusi.clear().draw();

				if (response.status !== false) {
					tableLaporanUjiPraTransfusi.rows.add(response.data).draw();
					tableLaporanUjiPraTransfusi.columns.adjust();
				} else {
					bootbox.alert(response.msg || 'Data tidak ditemukan.');
				}
			},
			complete: function () {
				$('#loading').modal('hide');
			}
		});
	}

	function exportExcel() {
		let dataform = $('#formCari').serialize();
		
		$.fileDownload("<?php echo site_url('uptd/laporan_uji_pra_transfusi/download_excel') ?>", {
			httpMethod: "POST",
			data: dataform,
			preparingMessageHtml: "Data sedang diproses. Mohon tunggu...",
			failMessageHtml: "Terjadi error saat mendownload file. Silahkan coba lagi.",
			successCallback: function (url) {
				console.log("File berhasil didownload");
			},
			failCallback: function (responseHtml, url) {
				console.log("Download gagal: " + responseHtml);
			}
		});
	}

	function getSubPelayanan(kode_pelayanan) {
		$.ajax({
			url: "<?php echo site_url('uptd/laporan_uji_pra_transfusi/loadSubPoliklinik') ?>",
			data: {
				key: kode_pelayanan,
				type: ''
			},
			type: 'post',
			error: function (xhr, ajaxOptions, thrownError) {
				bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
			},
			beforeSend: function () {
				$("#inputPoliklinik").empty();
			},
			success: function (response) {
				$("#inputPoliklinik").append(response);
			},
			complete: function () {
			}
		});
	}

	function getRuangRawat(kode_unit) {
		$.ajax({
			url: "<?php echo site_url('uptd/laporan_uji_pra_transfusi/loadRuangRawat') ?>",
			type: 'post',
			data: {
				key: kode_unit,
				type: ''
			},
			beforeSend: function () {
				$("#inputSubPoliklinik").empty();
			},
			success: function (respon) {
				$("#inputSubPoliklinik").html(respon);
			}
		});
	}
</script>