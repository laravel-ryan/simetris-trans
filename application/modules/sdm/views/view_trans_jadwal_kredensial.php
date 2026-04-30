<link href="<?php echo base_url('assets/css/bootstrap-multiselect.css') ?>" rel="stylesheet">
<?php
// if (empty($bootstrap3)) {
// 	echo '<link href="' . base_url("assets/css/bootstrap-multiselect-ext-bs2.css") . '" rel="stylesheet">';
// }
?>
<style>
	.segment-tab {
		cursor: pointer;
		background-color: #DDDDDD;
		color: #000;
	}

	.active-segment-tab {
		cursor: pointer;
		background-color: #29abe0 !important;
		color: #fff !important;
	}

	.uppercase {
		text-transform: uppercase;
	}

	body {
		padding-bottom: 10px;
	}

	.init-top {
		margin-top: -239px !important;
	}

	div.wrapper-judul {
		background-color: #333;
		color: #FFFFFF;
		margin: 0px;
		text-align: justify;
		/*width: 1250px;*/
		width: 100%;
	}

	div.wrapper-info {
		background-color: #F8F7EF;
		color: #000000;
		margin: 0px;
		text-align: justify;
		width: 100%;
	}

	.title-detail {
		width: 30%;
		color: #000000;
	}

	h4.judul {
		display: inline-block;
		margin: 10px;
		padding: 0px;
		color: #FFFFFF;
	}

	.input-small-cs {
		width: 60px;
	}

	.select-small {
		width: 170px !important;
	}

	.toggle-place-holder {
		position: absolute;
		border: 1px solid rgba(98, 148, 197, 0.63);
		height: 20px;
		width: 213px;
		background-color: rgba(185, 215, 99, 0.69);
		margin-top: -43px;
		color: black;
		text-align: center;
		font-size: 13px;
		padding-bottom: 0px;
	}

	.place-holder-text {
		margin-top: 2px;
	}

	.add-on {
		margin-top: 0px !important;
	}

	table.frm-container tr td:first-child {
		width: 120px;
	}

	.input-date {
		width: 59px;
	}

	#tblFilterCariDataUsulanPegawai td:nth-child(even) {
		padding-right: 15px;
	}

	.usulan-belum-verifikasi {
		background-color: #5BC0DE;
	}

	.usulan-disetujui {
		background-color: #0FE09A;
	}

	.usulan-tidak-disetujui {
		background-color: #BD362F;
	}

	.input-prepend .checkbox {
		margin-top: 5px;
		margin-right: 7px;
		margin-left: 5px;
	}

	#tblSetujuUsulan tr td {
		padding-bottom: 5px;
	}

	.nowrap {
		white-space: nowrap;
	}

	table.dataTable tbody th,
	table.dataTable tbody td {
		padding-top: 0px;
		padding-right: 6px;
		padding-bottom: 0px;
		padding-left: 6px;
		height: 22px;
		line-height: 21px;
	}

	#tblUsulan tbody td:nth-child(n+1):nth-last-child(n+10) {
		padding-top: 0px;
		padding-right: 0px;
		padding-bottom: 0px;
		padding-left: 0px;
		height: 22px;
		line-height: 21px;
	}

	table.dataTable tbody td button {
		width: 100%;
		height: 100%;
	}

	table.dataTable thead th {
		vertical-align: middle;
	}

	label.no-margin-bottom {
		margin-bottom: 0px;
	}

	b.v-align-middle {
		vertical-align: middle;
	}

	div.div-notif span.label {
		display: inline;
		padding: 4px 4px;
	}

	span#loading-notif::after {
		content: '\A';
		white-space: pre;
	}

	#divJadwal {
		overflow: visible !important;
	}
	#divTim {
		overflow: visible !important;
	}
	.modal {
		width: 800px;
		/*margin-top: -500px !important;*/
		margin-left: -400px;
	}

	.handsontable .readOnly{
        background-color: #eeeeee !important;
    }
    .handsontable .luar-rs{
        background-color: #eeeeee !important;
    }
    .handsontable .dalam-rs{
        background-color: #FFF !important;
    }
</style>
<?php
$cek_msg = $this->session->flashdata('cek_msg');
if (!empty($cek_msg)) {
?>
	<script language="Javascript">
		alert("<?php echo $cek_msg; ?>");
	</script>
<?php
}
?>
<!-- Modal Cari Data Pegawai -->
<div id="modalTemplateKredensial" class="modal hide fade" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="cariModalLabel" aria-hidden="true">
    <div class="modal-header btn-info">
	    <div style="float:right"><button type="button" class="btn" data-dismiss="modal" aria-hidden="true"><i class="icon-remove"></i></button></div>
	    <center><h4 class="judul-modal">TEMPLATE TIM KREDENSIAL</h4></center>
	</div>
	<div class="modal-body">
	    <?php $this->load->view('sdm/view_template_tim_kredensial'); ?>
	</div>
	<div class="modal-footer">
	    <div class="btn-group">
	        <button class="btn btn-success" id="btnPilihTemplateKredensial"><i class="icon-check"></i> Pilih</button>
	        <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true"><i class="icon-remove"></i> Batal</button>
	    </div>
	</div>
</div>

<div class="row-fluid">
	<span class="blinker right" style="padding-bottom: 5px;">SDM - <?= strtoupper($dtitle); ?></span>
</div>
<div class="row-fluid well">
	<form id="frmFilterUsulan" onsubmit="return false;">
		<input type="hidden" class="form-control" id="id_elpage" name="id_elpage" placeholder="id_elpage" value="<?php echo trim(set_value('id', isset($loginAsSuperpage) ? $loginAsSuperpage : '')); ?>">
		<div class="span4">
			<table id="tblFilterCariDataUsulanPegawai" style="margin-top: 5px;">
				<tr>
					<td class="nowrap"><label for="satkerCariDataRiwayatUsulan">Satker</label></td>
					<td>
						<?php
						showDropdownSatkerByUserPrivilege('name="satkerCariDataRiwayatUsulan[]" id="selectSatkerCariDataRiwayatUsulan" multiple style="width: 217px;" placeholder="-- Pilih Satker --"');
						?>
					</td>
				</tr>
				<tr>
					<td class="nowrap"><label for="inputNamaCariDataRiwayatUsulan">Nama</label></td>
					<td>
						<select id="selectPegawai" name="pegawai"></select>
						<span id="selectPegawaiSpinner" class="small-spinner" style="display: none;"></span>
					</td>
				</tr>
			</table>
		</div>
		<div class="span4">
			<table>
				<tr>
					<td class="nowrap"><label for="jenis">Status Disetujui</label></td>
					<td>
						<select id="statusDisetujui" name="statusDisetujui" class="">
							<option value="99">...</option>
							<option value="0">Belum Disetujui</option>
							<option value="1">Sudah Disetujui</option>
							<option value="2">Ditolak Disetujui</option>
						</select>
					</td>
				</tr>
				<tr>
					<td>
						<label>
							<input type="radio" id="tipePeriodeBulan" name="tipePeriode" value="bulan">
							Bulan Pengajuan
						</label>
					</td>
					<td>
						<?php dropdownBulan('id="selectBulanCariDataRiwayatusulan" name="bulanCariDataRiwayatusulan" class="input-small"'); ?>
						<?php dropdownTahun('id="selectTahunCariDataRiwayatusulan" name="tahunCariDataRiwayatusulan" class="input-small"', array('addYear' => 1), date("Y")); ?>
					</td>
				</tr>
				<tr>
					<td>
						<label>
							<input type="radio" id="tipePeriodeTanggal" name="tipePeriode" value="tanggal">
							Tanggal Pengajuan
						</label>
					</td>
					<td>
						<div id="dateTanggalAwal" class="input-append date">
							<input class="input-date date-masked" value="" data-autoclose="false" data-format="dd-mm-yyyy" type="text" name="tanggalAwal" id="inputTanggalAwal" data-placement="bottom" required>
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
							</span>
						</div>&nbsp;s/d&nbsp;
						<div id="dateTanggalAkhir" class="input-append date">
							<input class="input-date date-masked" value="" data-autoclose="false" data-format="dd-mm-yyyy" type="text" name="tanggalAkhir" id="inputTanggalAkhir" data-placement="bottom" required>
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
							</span>
						</div>
					</td>
				</tr>
				<tr>
					<td>
						<label>
							<input type="radio" id="tipeTanggalRencana" name="tipePeriode" value="rencana" checked>
							Tanggal Rencana
						</label>
					</td>
					<td>
						<div id="dateTanggalAwalRencana" class="input-append date">
							<input class="input-date date-masked" value="" data-autoclose="false" data-format="dd-mm-yyyy" type="text" name="tanggalAwalRencana" id="inputTanggalAwalRencana" data-placement="bottom" required>
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
							</span>
						</div>&nbsp;s/d&nbsp;
						<div id="dateTanggalAkhirRencana" class="input-append date">
							<input class="input-date date-masked" value="" data-autoclose="false" data-format="dd-mm-yyyy" type="text" name="tanggalAkhirRencana" id="inputTanggalAkhirRencana" data-placement="bottom" required>
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
							</span>
						</div>
					</td>
				</tr>
				<tr>
					<td></td>
					<td>
						<button type="button" id="btnCariUsulan" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Cari</button>
					</td>
				</tr>
			</table>
		</div>
	</form>
</div>

<div class="row-fluid well" style="margin-bottom: 25px;">
	<div class="row-fluid wrapper-judul">
		<div class="span5">
			<h4 class="judul">DAFTAR <?= strtoupper($dtitle); ?></h4>
		</div>
		<div class="span7">
			<div class="btn-group right" style="margin-top: 6px; ">
				<!-- <button type="button" id="btnInfoPersentase" class="btn btn-info"><i class="fa fa-lg fa-info-circle"></i> Info Daftar</button> -->
			</div>
		</div>
	</div>
	<table id="tblUsulan" class="table table-bordered" style="width: 100%;">
		<thead>
			<tr>
				<th><b>NO.</b></th>
				<th><b>JADWAL</b></th>
				<th><b>TIM</b></th>
				<th><b>UNDANGAN</b></th>
				<th><b>TGL. RENCANA</b></th>
				<th><b>NIP</b></th>
				<th><b>NAMA PEGAWAI</b></th>
				<th><b>ANGGOTA TIM</b></th>
				<th><b>TGL. PENGAJUAN</b></th>
				<th><b>JENIS KRIDENSIAL</b></th>
				<th><b>KSM</b></th>				
			</tr>
		</thead>
	</table>
</div>

<div id="divJadwalKredensial" class="row-fluid hide">	
	<ul class="nav nav-tabs nav-well">
		<li class="active"><a href="#containerJadwalKredensial" role="tab" data-toggle="tab" data-id="containerJadwalKredensial">Jadwal Kredensial</a></li>
	</ul>
	<div id="divJadwal" class="tab-content">
		<input type="hidden" class="form-control" id="kodePengajuan" name="kodePengajuan">
		<div class="tab-pane active" id="containerJadwalKredensial">
			<div class="row-fluid well" style="margin-bottom: 10px;">
				<form id="formJadwalKredensial" onsubmit="return false;">
					<input type="hidden" class="form-control" id="kodeJadwalKredensial" name="kodeJadwalKredensial" readonly>
					<div class="btn-group left span12" style="margin-top: 6px; margin-bottom: 6px; margin-left: 0px;">
						<button type="button" id="btnUbahJadwalKredensial" class="btn-sm btn btn-warning"><i class="fa fa-lg fa-edit"></i> Ubah</button>
						<button type="button" id="btnSimpanJadwalKredensial" class="btn btn-success"><i class="fa fa-lg fa-save"></i> Simpan</button>
						<button type="button" id="btnBatalJadwalKredensial" class="btn-sm btn btn-danger"><i class="fa fa-lg fa-undo"></i> Batal</button>
					</div>
					<div class="span4" style="margin-left: 5px;">
						<table>
							<tr>
								<td style="width: 150px;"><label>Tim Kredensial</label></td>
								<td style="width: 500px;">:
									<?php dropdownTimKredensialPegawai('id="inputTimKredensial" name="inputTimKredensial" required', TRUE)?>
								</td>
							</tr>
							<tr>
								<td style="width: 150px;"><label>Tanggal Rencana</label></td>
								<td>:
									<div class="input-group input-append" id="divTanggalRencana">
										<input type="text" id="inputTanggalRencana" name="inputTanggalRencana" class="form-control" style="width: 89px" data-date-format="dd-mm-yyyy" required=""/>
										<span class="add-on"><span class="fa fa-calendar"></span></span>
									</div>
									<div class="input-append" id="divJamRencana">
										<input type="text" id="inputJamRencana" name="inputJamRencana" class="form-control" style="width: 50px" data-date-format="hh:mm" required="" />
										<span class="add-on"><span class="fa fa-clock-o glyphicon glyphicon-time"></span></span>
									</div>
								</td>
							</tr>
							<tr>
								<td style="width: 150px;"><label>Tempat</label></td>
								<td>:
									<input type="hidden" id="inputKodeRuang" name="inputKodeRuang" style="width: 217px">
									<!-- <select id="inputKodeRuang" name="inputKodeRuang" class="form-control"></select> -->
								</td>
							</tr>
							<tr>
								<td style="width: 150px;"><label>Keterangan</label></td>
								<td>:
									<input type="text" id="inputKeterangan" name="inputKeterangan" style="width: 206px">
								</td>
							</tr>
							<!-- <tr>
								<td class="nowrap"><label>Tanggal Realisasi</label></td>
								<td>
									<div id="dateTanggalRealisasi" class="input-append date">
										<input class="input-date date-masked" value="" data-autoclose="false" data-format="dd-mm-yyyy" type="text" name="inputTanggalRealisasi" id="inputTanggalRealisasi" data-placement="bottom">
										<span class="add-on">
											<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
										</span>
									</div>
								</td>
							</tr> -->
							<tr>
								<td class="nowrap"><label>Status Batal</label></td>
								<td>:
									<select id="inputStatusBatal" name="inputStatusBatal" class="" style="width: 96px;">
										<option value="0" selected>Tidak</option>
										<option value="1">Ya</option>
									</select>
								</td>
							</tr>
							<tr>
								<td class="nowrap"><label>Keterangan Batal</label></td>
								<td>:
									<textarea id="inputKeteranganBatal" name="inputKeteranganBatal"></textarea>
								</td>
							</tr>
						</table>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<div id="divTimKredensial" class="row-fluid hide">	
	<ul class="nav nav-tabs nav-well">
		<li class="active"><a href="#containerTimKredensial" role="tab" data-toggle="tab" data-id="containerTimKredensial">Tim Kredensial</a></li>
	</ul>
	<div id="divTim" class="tab-content">
		<input type="hidden" class="form-control" id="kodeJadwal" name="kodeJadwal" readonly>
		<div class="tab-pane active" id="containerTimKredensial">
			<div class="row-fluid well" style="margin-bottom: 10px;">
				<div>
					<div class="btn-group left span12" style="margin-top: 6px; margin-bottom: 6px;">
						<button type="button" id="btnTambahTimKredensial" class="btn-sm btn btn-primary"><i class="fa fa-lg fa-plus"></i> Tambah</button>
						<button type="button" id="btnAmbilTemplate" class="btn-sm btn btn-info"><i class="fa fa-lg fa-search"></i> Ambil Template</button>
						<button type="button" id="btnBatalTimKredensial" class="btn-sm btn btn-danger"><i class="fa fa-lg fa-undo"></i> Batal</button>
						<button type="button" id="btnSimpanTimKredensial" class="btn btn-success"><i class="fa fa-lg fa-save"></i> Simpan</button>						
					</div>
					<div class="span12" style="margin-left: 0px;">
						<div id="hotContent"></div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
	
	<!-- <div class="row-fluid" id="containerJadwalKredensial">
		
	</div> -->


<script type="text/javascript">
	var loginAsSuperpage = $("#id_elpage").val();
	var $tblUsulan = null;
	var $selectPegawai = $('#selectPegawai');
	tmpSelectedPegawai = null;

	var load_template;
	var xhr_simpan;
	var $hotContent = $('#hotContent');
	var $hotInstance;

	dataPegawaiJson = null;
	namaPegawaiJson = null;
	get_selected_anggota_tim = null;

	$(document).ready(function() {
		$('.date-masked').val(getServerDate());
		$('.date').datetimepicker({
			format: 'dd-MM-yyyy',
			autoclose: true,
			pickTime: false,			
			useCurrent: false
		});

		$('#divTanggalRencana').datetimepicker({
			format: 'dd-MM-yyyy',
			autoclose: true,
			pickTime: false,
			useCurrent: false,
			minDate: new Date()
		});
		$('#divJamRencana').datetimepicker({
			format: 'hh:mm',
			autoclose: true,
			pickDate: false,
			useCurrent: false,
		});

		$('#inputTanggalRencana').inputmask("datetime",{
			mask: "1-2-y",
			placeholder: "__-__-____",
			leapday: "29-02-",
			separator: "-",
			alias: "dd-mm-yyyy"
		});

		$('#inputJamRencana').inputmask("datetime",{
			mask: "h:s",
			placeholder: "__:__",
			alias: "hh:mm"
		});

		$('#inputKodeRuang').select2({
            placeholder: "Ketik Ruang...",
            minimumInputLength: 3,
            allowClear: true,
            ajax: {
                url: "<?php echo site_url('sdm/trans_jadwal_kredensial/loadDataRuangKredensial'); ?>",
                dataType: 'json',
                type: 'POST',
                data: function(term, page) {
                    return {
                        kode: term
                    };
                },
                results: function(data, page) {
                    return {
                        results: data.data
                    };
                }
            }
        });

		$('#selectSatkerCariDataRiwayatUsulan').multiselect({
			includeSelectAllOption: false,
			enableFiltering: true,
			enableCaseInsensitiveFiltering: true,
			maxHeight: 200,
			buttonClass: 'btn',
			buttonWidth: '200px',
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
						$('#selectSatkerCariDataRiwayatUsulan').multiselect('select', arrChkVal);
					}
				}
			}
		});

		var tblUsulanInitialized = false;
		$tblUsulan = $('#tblUsulan').DataTable({
			scrollY: "350px",
			scrollX: true,
			paging: false,
			//order: [[0, "asc"]],
			//dom: 't',
			ajax: {
				url: '<?php echo site_url('sdm/trans_jadwal_kredensial/loadData'); ?>',
				type: 'post',
				dataType: 'json',
				data: function(data, settings) {
					// to prevent to be executed on document ready
					var frm = $('#frmFilterUsulan').serializeObject(),
						result = $.extend({}, frm, data);;
					return result;
				},
				beforeSend: function (xhr) {
					$('#divJadwalKredensial').addClass('hide');
					$('#divTimKredensial').addClass('hide');
				}
			},
			columns: [
				{
					data: null,
					className: 'dt-center nowrap',
					width: '20px',
					orderable: false,
				},
				{
					data: null,
					className: 'dt-center nowrap',
					width: '50px',
					orderable: false,
					render: function(data, type, row, meta) {
						var addClass = '';
						var attr = '';

						var html = '<button type="button" class="btnJadwalKredensial btn btn-info' + addClass + '"' + attr + '><i class="fa fa-lg fa-edit"></i></button>';
						return html;
					}
				},
				{
					data: null,
					className: 'dt-center nowrap',
					width: '50px',
					orderable: false,
					render: function(data, type, row, meta) {
						var addClass = '';
						var attr = 'disabled';

						if (typeof data.KODE_JADWAL_KREDENSIAL != 'undefined' && data.KODE_JADWAL_KREDENSIAL) {
							attr = ''
						}

						var html = '<button type="button" class="btnTimKredensial btn btn-warning' + addClass + '"' + attr + '><i class="fa fa-lg fa-edit"></i></button>';
						return html;
					}
				},
				{
					data: null,
					className: 'dt-center nowrap',
					width: '50px',
					orderable: false,
					render: function(data, type, row, meta) {
						var addClass = '';
						var attr = 'disabled';

						if (data.NAMA_ANGGOTA_TIM_KREDENSIAL !== null) {
							attr = ''
						}

						var html = '<button type="button" class="btnCetakPdfUndangan btn btn-inverse' + addClass + '"' + attr + '><i class="fa fa-lg fa-print"></i> Cetak PDF</button>';
						return html;
					}
				},
				{
					data: "TANGGAL_RENCANA_KREDENSIAL",
					className: 'dt-center nowrap'
				},
				{
					data: "MPG_NIP",
					className: 'dt-center nowrap'
				},
				{
					data: "NAMA_PEGAWAI",
					className: 'nowrap'
				},
				{
					data: "NAMA_ANGGOTA_TIM_KREDENSIAL",
					className: 'nowrap'
				},
				{
					data: "TANGGAL_PENGAJUAN",
					className: 'dt-center nowrap',
					orderData: 1
				},
				{
					data: "JENIS_PENGAJUAN",
					className: 'dt-center nowrap'
				},
				{
					data: "MSU_NAMA",
					className: 'nowrap'
				},
				{
					data: "KODE_TIM_KREDENSIAL",
					visible: false
				},
			],
			rowCallback: function(row, data, index) {
				var no = index + 1;
				$(row).find('td:eq(0)').html(no);
				if (loginAsSuperpage == 'sdm') {
					var statusVerif = data.SDM_APPROVAL;
					if (statusVerif == '1') {
						$(row).css({
							backgroundColor: '#0FE09A'
						});
					} else if (statusVerif == '2') {
						$(row).css({
							backgroundColor: '#BD362F'
						});
					}
				} else if (loginAsSuperpage == 'tim') {
					var statusVerif = data.TIM_APPROVAL;
					if (statusVerif == '1') {
						$(row).css({
							backgroundColor: '#0FE09A'
						});
					} else if (statusVerif == '2') {
						$(row).css({
							backgroundColor: '#BD362F'
						});
					}
				}
			},
			initComplete: function(settings, json) {
				tblUsulanInitialized = true;
			}
		});

		$(document).on('click', '#tblUsulan .btnJadwalKredensial', function(e) {
			var row = $(this).closest('tr');
			var kodePengajuan = $tblUsulan.row(row).data().TPE_ID;

			$('#divJadwalKredensial').removeClass('hide');
			$('#divTimKredensial').addClass('hide');
			$('html, body').animate({scrollTop: $("#divJadwalKredensial").offset().top}, 1000);
			loadJadwalKredensial(kodePengajuan);
			e.stopImmediatePropagation();
		});

		$(document).on('click', '#tblUsulan .btnTimKredensial', function(e) {
			var row = $(this).closest('tr');
			var kodeJadwalKredensial = $tblUsulan.row(row).data().KODE_JADWAL_KREDENSIAL;
			var kodeTimKredensial = $tblUsulan.row(row).data().KODE_TIM_KREDENSIAL;

			$('#divTimKredensial').removeClass('hide');
			$('#divJadwalKredensial').addClass('hide');
			$('#kodeJadwal').val(kodeJadwalKredensial);
			$('html, body').animate({scrollTop: $("#divTimKredensial").offset().top}, 1000);
			loadMstAnggotaTimKredensial(kodeTimKredensial, kodeJadwalKredensial);
			e.stopImmediatePropagation();
		});

		$(document).on('click', '#tblUsulan .btnCetakPdfUndangan', function(e) {
			var row = $(this).closest('tr');
			var kodePengajuan = $tblUsulan.row(row).data().TPE_ID;
			var kodeJadwalKredensial = $tblUsulan.row(row).data().KODE_JADWAL_KREDENSIAL;

			if (kodeJadwalKredensial === ''){
                alert('Tidak dapat menemukan data pengajuan kredensial.\nSilakan refresh halaman.');
            } else {
                var url = "<?php echo site_url('sdm/trans_jadwal_kredensial/cetak_pdf_undangan_kredensial') ?>" + "?kode_jadwal_kredensial=" + kodeJadwalKredensial;
                var windowName = "Cetak Undangan Kredensial";
                window.open(url, windowName, "height=600,width=900");
            }
			e.stopImmediatePropagation();
		});

		$('#btnCariUsulan').on('click', function() {
			showLoadingNotification('Sedang memuat data. Mohon tunggu...');
			$tblUsulan.ajax.reload(function(response) {
				hideLoadingNotification();
			});
		});

		$('#inputStatusBatal').on('change', function() {
			if ($('#inputStatusBatal').val() === '1') {
				$('#inputKeteranganBatal').prop('disabled', false);
			} else {
				$('#inputKeteranganBatal').prop('disabled', true);
			}
		});

		$('#btnBatalJadwalKredensial').on('click', function() {
			var kodePengajuan = $('#kodePengajuan').val();

			loadJadwalKredensial(kodePengajuan);
			$('#btnUbahJadwalKredensial').prop('disabled', false);
			$('#btnSimpanJadwalKredensial').prop('disabled', true);
			$('#btnBatalJadwalKredensial').prop('disabled', true);
		});

		$('#btnUbahJadwalKredensial').on('click', function() {
			enableForm('formJadwalKredensial');
			// $('#kodeJadwalKredensial').prop('disabled',false)
			// $('#inputTanggalRencana').prop('disabled', false);
			// $('#inputJamRencana').prop('disabled', false);
			$('#inputKodeRuang').select2('enable', true);
			// $('#inputStatusBatal').prop('disabled', false);
			if ($('#inputStatusBatal').val() === '1') {
				$('#inputKeteranganBatal').prop('disabled', false);
			} else {
				$('#inputKeteranganBatal').prop('disabled', true);
			}

			$('#btnUbahJadwalKredensial').prop('disabled', true);
			// $('#btnSimpanJadwalKredensial').prop('disabled', false);
			// $('#btnBatalJadwalKredensial').prop('disabled', false);
		});

		$('#btnSimpanJadwalKredensial').on('click', function(e) {
			var kodePengajuan = $('#kodePengajuan').val();
			var data = '';
			var ruang = $('#inputKodeRuang').select2('data');

			if ($('#formJadwalKredensial').valid()) {
				$('#inputTimKredensial').prop('disabled', false);
				data = $('#formJadwalKredensial').serializeObject();
				data.namaRuang = ruang.text
				$('#inputTimKredensial').prop('disabled', true);

				$.ajax({
					url: '<?php echo site_url('sdm/trans_jadwal_kredensial/simpanJadwalKredensial') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						dataJadwalKredensial: data,
						kodePengajuan: $('#kodePengajuan').val()
					},
					beforeSend: function (xhr) {
						showLoadingNotification('Sedang menyimpan data..');
					},
					success: function (response) {						
						$('#btnCariUsulan').click();
						$('#divJadwalKredensial').removeClass('hide');
						$('#divTimKredensial').addClass('hide');
						loadJadwalKredensial(kodePengajuan);
						bootbox.alert(response.msg);
					},
					error: function (xhr) {
						bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
			}
		});

		$('#btnTambahTimKredensial').on('click', function () {
			var rows = $hotInstance.countRows();

            $hotInstance.alter('insert_row', rows, 1);
            $hotInstance.setDataAtRowProp(rows, 'NEW_ROW', 'true');
        });

        $('#btnSimpanTimKredensial').on('click', function(e) {
			if ($('#kodeJadwal').val() !== '' && $('#kodeJadwal').val() !== undefined) {
				$.ajax({
					url: '<?php echo site_url('sdm/trans_jadwal_kredensial/simpanTimKredensial') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						dataTimKredensial: $hotInstance.getData(),
						kodeJadwalKredensial: $('#kodeJadwal').val(),
						trans: 'jadwal'
					},
					beforeSend: function (xhr) {
						showLoadingNotification('Sedang menyimpan data..');
					},
					success: function (response) {
						$('#btnCariUsulan').click();
						$('#divJadwalKredensial').addClass('hide');
						$('#divTimKredensial').removeClass('hide');
						bootbox.alert(response.msg);
						loadTimKredensial($('#kodeJadwal').val());
					},
					error: function (xhr) {
						bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
			}
		});

		$(document).on('click', '.btn-hapus-anggota-tim', function () {
            var row = $(this).data('row');
            var data =  $hotContent.handsontable('getDataAtRow', row);
            var newRow = data.NEW_ROW;
            var kodeTimKredensial = data.KODE;
            
            
            bootbox.confirm("Anda yakin ingin menghapus baris ini?", function (res) {
                if (res) {
                    if (newRow == 'true') {
                        $hotInstance.alter('remove_row', row);
                    } else {
                        $.post("<?php echo site_url("sdm/trans_jadwal_kredensial/deleteTimKredensial"); ?>",{kodeTimKredensial:kodeTimKredensial},function(response){
                            if(response.status == 1 ){
                                var kodeJadwalKredensial = $('#kodeJadwal').val();
                                $('#btnCariUsulan').click();
								$('#divJadwalKredensial').addClass('hide');
								$('#divTimKredensial').removeClass('hide');
                                loadTimKredensial(kodeJadwalKredensial);
                            }
                        },"json");
                    }
                }
            });
        });

		$('#btnAmbilTemplate').on('click', function() {
			$('#modalTemplateKredensial').modal('show');
	    });

	    $('#modalTemplateKredensial').on('shown', function() {
	    	var kodeJadwalKredensial = $('#kodeJadwal').val();

        	_templateTim.getTemplateTimKredensial(kodeJadwalKredensial);
			$('#divDetailTemplateTAK').addClass('hide');
			$('#btnTambahTemplateTAK').addClass('hide');
			$('#btnTambahDetTemplateTAK').addClass('hide');
			$('#btnSimpanTemplateTAK').addClass('hide');
			$('#kodeTemplateTAK').val('').prop('disabled', true);
            $('#inputTimKredensialTAK').val('').prop('disabled', true);
            $('#inputNamaTemplateTAK').val('').prop('disabled', true);
            $('#isAktifTAK').prop('checked', false);
            $('#isAktifTAK').prop('disabled', true);
            $('#src_modul').val('jadwal');
			 _templateTim.$tableInstance.columns.adjust().draw();
	    });

	    $(document).on('click', '.btn-hapus-anggota-modal', function () {
            var row = $(this).data('row');
            var data =  _templateTim.$hotContentDetTemplate.handsontable('getDataAtRow', row);
            
            _templateTim.$hotInstanceDetTemplate.alter('remove_row', row);
        });

		$('#btnPilihTemplateKredensial').on('click', function() {
			if( $('#kodeTemplateTAK').val() === '') {
				bootbox.alert('Belum ada template yang dipilih.');
			} else {
				var detTemplate = _templateTim.$hotInstanceDetTemplate.getData();				
				var rows = $hotInstance.countRows();

				$.each(detTemplate, function (i, val) {
					if (val.AKSI === 'true' || val.AKSI === true) {
						var anggota = $hotInstance.getData();
						var isDuplikat = false;
						$.each(anggota, function (index, value) {
							if (val.KODE_PEGAWAI === value.KODE_PEGAWAI) {
								isDuplikat = true;
							}
						});
						if (isDuplikat === false) {
							$hotInstance.alter('insert_row', rows, 1);
				        	$hotInstance.setDataAtRowProp(rows, 'IS_LUAR_RS', val.IS_LUAR_RS);
				        	$hotInstance.setDataAtRowProp(rows, 'KODE_PEGAWAI', val.KODE_PEGAWAI);
				        	$hotInstance.setDataAtRowProp(rows, 'NAMA_PEGAWAI', val.NAMA_PEGAWAI);
				        	$hotInstance.setDataAtRowProp(rows, 'JABATAN_PEGAWAI', val.JABATAN_PEGAWAI);
				        	$hotInstance.setDataAtRowProp(rows, 'NEW_ROW', 'true');
				        	rows++;
						}						
					}			        
				});
				
				$('#modalTemplateKredensial').modal('hide');
			}
	    });
	}); // end of document ready

	function loadJadwalKredensial(kodePengajuan) {
		$.ajax({
			type: 'POST',
			dataType: 'json',
			url: '<?php echo site_url('sdm/trans_jadwal_kredensial/loadJadwalKredensial') ?>',
			data: {
				kodePengajuan: kodePengajuan
			},
			beforeSend: function () {
				showLoadingNotification('Sedang memuat data. Mohon tunggu...');
				clearForm('formJadwalKredensial');
				disableForm('formJadwalKredensial');
				$('#inputKodeRuang').select2('val', '');
				$('#inputKodeRuang').select2('enable', false);
				//$('#inputTimKredensial, #inputTanggalRencana, #inputJamRencana, #inputJamRencana, #inputStatusBatal, #inputKeteranganBatal').prop('disabled', true);
			},
			success: function (response) {
				if (response.status) {
					$('#kodePengajuan').val(response.data.KODE_PENGAJUAN);

					if (response.data.IS_JADWAL === '1') {						
						$('#kodeJadwalKredensial').val(response.data.KODE_JADWAL_KREDENSIAL);
						// $('#inputTimKredensial').val(response.data.KODE_TIM_KREDENSIAL);
						$('#inputTanggalRencana').val(response.data.TGL_RENCANA).trigger('change');
						$('#inputJamRencana').val(response.data.JAM_RENCANA).trigger('change');
						$('#inputKodeRuang').select2("data", {id: response.data.KODE_RUANG, text: response.data.NAMA_RUANG});
						$('#inputKeterangan').val(response.data.KETERANGAN);
						$('#inputStatusBatal').val(response.data.IS_BATAL);
						$('#inputKeteranganBatal').val(response.data.KET_BATAL);
						
						$('#btnUbahJadwalKredensial').prop('disabled', false);
						$('#btnSimpanJadwalKredensial').prop('disabled', true);
						$('#btnBatalJadwalKredensial').prop('disabled', true);
					} else {
						enableForm('formJadwalKredensial');
						$('#inputKodeRuang').select2('val', '');
						$('#inputKodeRuang').select2('enable', true);
						$('#inputStatusBatal').prop('disabled', true);
						$('#inputKeteranganBatal').prop('disabled', true);

						$('#btnUbahJadwalKredensial').prop('disabled', true);
						$('#btnSimpanJadwalKredensial').prop('disabled', false);
						$('#btnBatalJadwalKredensial').prop('disabled', false);
						showToast('warning', response.msg);
					}

					if (response.data.JENIS_PEGAWAI === '3') { //untuk Bidan/Perawat
						$('#inputTimKredensial').val('1');
					} else if (response.data.JENIS_PEGAWAI === '4') { //untuk KTKL
						$('#inputTimKredensial').val('2');
					} else if (response.data.JENIS_PEGAWAI === '1') { //untuk Dokter 
						$('#inputTimKredensial').val('3');
					}
					$('#inputTimKredensial').prop('disabled', true);
				} else {
					$('#btnUbahJadwalKredensial').prop('disabled', true);
					$('#btnSimpanJadwalKredensial').prop('disabled', false);
					$('#btnBatalJadwalKredensial').prop('disabled', false);
					showToast('error', response.msg);
				}
				
			},
			error: function () {
				showToast('error', 'Kesalahan belum teridentifikasi, silahkan refresh halaman.');
			},
			complete: function () {
				hideLoadingNotification();
			}
		});
	}

	function loadTimKredensial(kodeJadwalKredensial) {
		$.ajax({
			type: 'POST',
			dataType: 'json',
			url: '<?php echo site_url('sdm/trans_jadwal_kredensial/loadTimKredensial') ?>',
			data: {
				kodeJadwalKredensial: kodeJadwalKredensial
			},
			beforeSend: function () {
				showLoadingNotification('Sedang memuat data. Mohon tunggu...');
			},
			success: function (response) {
				if (response.data.length > 0) {
                        $hotInstance.loadData(response.data);
                } else {
                        $hotInstance.loadData(response.data);
                        showToast('error', "Tidak ada data untuk ditampilkan.");
                }
                $('#btnTambahTimKredensial').prop('disabled', false);
                $('#btnSimpanTimKredensial').prop('disabled', false);
				$('#btnBatalTimKredensial').prop('disabled', false);
                // $hotContent.handsontable({readOnly: true});
			},
			error: function () {
				showToast('error', 'Kesalahan belum teridentifikasi, silahkan refresh halaman.');
			},
			complete: function () {
				hideLoadingNotification();
			}
		});
	}

	function getPegawaiByUnit(el) {
		var idUnit = el.value;
		if (typeof idUnit != 'undefined' && idUnit) {
			$.ajax({
				url: "<?php echo site_url('sdm/trans_status_shift_absensi/getPegawaiByUnit'); ?>",
				type: "post",
				dataType: "json",
				data: {
					idUnit: idUnit,
					// tglAwal: $("#inputTanggalAwal").val(),
					// tglAkhir: $("#inputTanggalAkhir").val(),
				},
				success: function(response) {
					$selectPegawai.empty();
					$selectPegawai.html(optionsPegawai(response.dataPegawai));
					$selectPegawai.val(tmpSelectedPegawai);
				},
				error: function(jqXHR) {
					console.log("status: " + jqXHR.statusText);
				},
				beforeSend: function() {
					$("#selectPegawaiSpinner").show();
				},
				complete: function() {
					$("#selectPegawaiSpinner").hide();
				},
			});
		}
	}

	function optionsPegawai(optionsData) {
		html = '';
		$.each(optionsData, function(i, v) {
			html += '<option value="' + v.pegawaiKode + '">' + v.pegawaiText + '</option>';
		});
		return html;
	}

	function loadMstAnggotaTimKredensial(kodeTimKredensial, kodeJadwalKredensial) {
		$.ajax({
			type: 'POST',
			dataType: 'json',
			url: '<?php echo site_url('sdm/trans_jadwal_kredensial/loadMstAnggotaTimKredensial') ?>',
			data: {
				kodeTimKredensial: kodeTimKredensial
			},
			beforeSend: function () {
				showLoadingNotification('Sedang memuat data. Mohon tunggu...');
				dataPegawaiJson = null;
				namaPegawaiJson = null;
			},
			success: function (response) {
				dataPegawaiJson = response.dataPegawai;
				namaPegawaiJson = response.namaPegawai;
			},
			error: function () {
			},
			complete: function () {
				initTable();
				loadTimKredensial(kodeJadwalKredensial);
				hideLoadingNotification();
			}
		});
	}

	function initTable() {
			if ($hotInstance) {
				$hotInstance.destroy();
			}

			$hotContent.html('');
            $hotContent.handsontable({
                    data: [],
                    readOnly: true,
                    startRows: 1,
                    height: 350,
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
                            KODE: null,
                            KODE_JADWAL_KREDENSIAL: null,
                            IS_LUAR_RS: null,
                            KODE_PEGAWAI: null,
                            NAMA_PEGAWAI: null,
                            JABATAN_PEGAWAI: null,
                            EDIT: null,
                            NEW_ROW: 'false'
                    },
                    colWidths: [50, 150, 150, 25],
                    colHeaders: [
                    		'<b>LUAR RS</b>',
                            '<b>NAMA</b>',
                            '<b>JABATAN</b>',
                            '<b></b>'
                    ],
                    columns: [
                            // {
                            //     data: 'NAMA_PEGAWAI',
                            //     type: 'text',
                            //     readOnly: false,
                            // },
                            {
                                data: 'IS_LUAR_RS',
                                type: 'checkbox',
                                readOnly: false,
                                align: 'center'
                            },                            
                            {
		                        data: 'NAMA_PEGAWAI',
		                        type: 'autocomplete',
		                        strict: true,
		                        source: function (query, process) {
		                        	if (get_selected_anggota_tim !== null) {
		                        		var isLuarRS =  $hotContent.handsontable('getDataAtRowProp', get_selected_anggota_tim[0], 'IS_LUAR_RS');

		                                if (isLuarRS !== true && isLuarRS !== 'true'){
		                                    process(namaPegawaiJson);                                    
		                                }else{
		                                    process([]);
		                                }
		                        	} else {
		                        		process([]);
		                        	}
	                                
	                            },
		                        readOnly: false
		                    },
                            {
								data: 'JABATAN_PEGAWAI',
								align: 'left',
								type: 'autocomplete',
								source: ['Ketua','Sekretaris','Anggota'],
								strict: false
							},
                            {
                                data: 'BATAL',
                                type: 'text',
                                readOnly: true,
                                align: 'center'
                            }
                    ],
                    cells: function (row, col, prop) {
                            this.renderer = tabelRender;
                            var isLuarRS = $hotContent.handsontable('getDataAtRowProp', row, 'IS_LUAR_RS');
                    		var cellProperties = {};
                    		
                    		if (prop === 'JABATAN_PEGAWAI') {
		                        if (isLuarRS === 'true' || isLuarRS === true) {
		                        	console.log(isLuarRS);
		                            cellProperties.readOnly = false;
		                        } else {
		                            cellProperties.readOnly = true;
		                        }
		                    }

		                    return cellProperties;
                    },
                    afterChange: function (chg, src) {
                        hotContentAfterChange(chg, src);
                    },
                    afterSelection: function(r, c, r2, c2) {
                        get_selected_anggota_tim = $hotContent.handsontable('getSelected');
                                      
                    },
            });
            $hotInstance = $hotContent.handsontable('getInstance');
    }

    // RENDER HANDS ON TABLE
    function tabelRender(instance, td, row, col, prop, value, cellProperties) {
    	var isLuarRS = instance.getDataAtRowProp(row, 'IS_LUAR_RS');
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
                    td.title = 'Ketik untuk menampilkan pilihan...';
            }
            else {
                    Handsontable.TextCell.renderer.apply(this, arguments);
            }
            ;

            // styling readonly
            if (cellProperties.readOnly === true) {
                    td.className = 'readOnly';
            		td.className = 'luar-rs';
            } else {
                	td.className = 'dalam-rs';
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

            if (prop == 'BATAL') {
                    var $icon = '<i class="fa fa-lg fa-trash"></i>';
                    $(td).empty().append($icon);
                    $(td).addClass('btn-hapus-anggota-tim').data('row', row);;
                    $(td).css('cursor', 'pointer');
                    $(td).addClass('btn-danger');
            }

            if (prop == 'JENIS_KETENAGAKERJAAN') {
                    $(td).addClass('btn-jenis-ketenagakerjaan').data('row', row);
            }
    }

    function hotContentAfterChange(chg, src) {                    
        if (src === 'edit') {
            if (chg[0][1] === 'NAMA_PEGAWAI') {
                var pilihNama = chg[0][3];
                var pilihKode = null;
                var pilihJabatan = null;
                var ketemu = false;
                var isLuarRS = $hotInstance.getDataAtRowProp(chg[0][0], 'IS_LUAR_RS');

                if (dataPegawaiJson) {
                    $.each(dataPegawaiJson, function () {
                        if (this.NAMA_PEGAWAI.trim() === pilihNama.trim()) {
                            ketemu = true;
                            pilihKode = this.KODE_PEGAWAI;
                            pilihJabatan = this.JABATAN_PEGAWAI;

                        }
                    });
                }

                if (isLuarRS === true || isLuarRS === 'true') {
                    $hotInstance.setDataAtRowProp(chg[0][0], 'KODE_PEGAWAI', '', 'manual');
                } else if (ketemu === false) {
                    $hotInstance.setDataAtRowProp(chg[0][0], 'KODE_PEGAWAI', '', 'manual');
                    $hotInstance.setDataAtRowProp(chg[0][0], 'NAMA_PEGAWAI', '', 'manual');
                    $hotInstance.setDataAtRowProp(chg[0][0], 'JABATAN_PEGAWAI', '', 'manual');
                } else {
                    $hotInstance.setDataAtRowProp(chg[0][0], 'KODE_PEGAWAI', pilihKode);
                    $hotInstance.setDataAtRowProp(chg[0][0], 'JABATAN_PEGAWAI', pilihJabatan);
                }
            }

            if (chg[0][1] === 'IS_LUAR_RS') {
                $hotInstance.setDataAtRowProp(chg[0][0], 'KODE_PEGAWAI', '', 'manual');
                $hotInstance.setDataAtRowProp(chg[0][0], 'NAMA_PEGAWAI', '', 'manual');
                $hotInstance.setDataAtRowProp(chg[0][0], 'JABATAN_PEGAWAI', '', 'manual');
            }

            if (chg[0][2] !== chg[0][3]) {
                $hotInstance.setDataAtRowProp(chg[0][0], 'EDIT', '1', 'manual');
            }
            // fix bad value on checkbox delete/backspace
            $cellmeta = $hotInstance.getCellMeta(chg[0][0], $hotInstance.propToCol(chg[0][1]));
            if (typeof $cellmeta.checkedTemplate !== 'undefined') {
                if (chg[0][3] === '') {
                    $hotInstance.setDataAtRowProp(chg[0][0], chg[0][1], $cellmeta.uncheckedTemplate, 'on_empty');
                }
            }
        }
    }
</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<?php $this->load->view('sdm/view_general'); ?>