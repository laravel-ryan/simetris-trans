<link href="<?php echo base_url('assets/css/bootstrap-multiselect.css') ?>" rel="stylesheet">
<?php
if (empty($bootstrap3)) {

echo '<link href="' . base_url("assets/css/bootstrap-multiselect-ext-bs2.css") . '" rel="stylesheet">';
}
?>
<style>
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
	color:#FFFFFF;
	margin: 0px;
	text-align: justify;
	/*width: 1250px;*/
	width: 100%;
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
#tblFilterCariDataUsulanCutiPegawai td:nth-child(even) {
	padding-right: 15px;
}
.usulan-belum-verifikasi {
	background-color: #5BC0DE;
}
.usulan-verif-pj {
	background-color: #E5EC8A;
	color: #555;
}
.usulan-verif-atasan-langsung {
	background-color: #F3B664;
	color: #555;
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
#tblSetujuUsulanCuti tr td {
	padding-bottom: 5px;
}
.nowrap {
	white-space: nowrap;
}

table.dataTable tbody th, table.dataTable tbody td {
	padding-top: 0px;
	padding-right: 6px;
	padding-bottom: 0px;
	padding-left: 6px;
	height: 22px;
	line-height: 21px;
}

#tblUsulanCuti tbody td:nth-child(n+1):nth-last-child(n+10) {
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
</style>
<div class="row-fluid">
	<span class="blinker right" style="padding-bottom: 5px;">SDM - MONITORING PENGAJUAN KREDENSIAL</span>
</div>

<ul class="nav nav-tabs nav-well" id="tabAksiKredensial">
	<li class="active"><a href="#monKredensial" data-toggle="tab">Monitoring Kredensial</a></li>
	<li><a href="#kirimKredensial" data-toggle="tab">Kirim Persetujuan Kredensial</a></li>
</ul>

<div class="tab-content" style="display: inline;">
	<div class="tab-pane active" id="monKredensial">
		<!-- Konten Monitoring Kredensial -->
		<div class="row-fluid well">
			<form id="frmFilterPengajuanKredensial" onsubmit="return false;">
				<input type="hidden" class="form-control" id="id_elpage" name="id_elpage" placeholder="id_elpage" value="mon">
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
									<input type="radio" id="tipePeriodeBulan" name="tipePeriode" value="bulan" checked>
									Bulan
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
									Tanggal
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
					<h4 class="judul">DAFTAR PENGAJUAN KREDENSIAL</h4>
				</div>
				<div class="span7">
					<div class="btn-group right" style="margin-top: 6px; ">
						<button type="button" id="btnInfoPersentase" class="btn btn-info"><i class="fa fa-lg fa-info-circle"></i> Info Daftar <?= ucfirst($dtitle); ?></button>
					</div>
				</div>
			</div>
			<table id="tblUsulan" class="table table-bordered">
				<thead>
					<tr>
						<th rowspan="2"><b>NO.</b></th>
						<th rowspan="2"><b>TGL.PENGAJUAN</b></th>
						<th rowspan="2"><b>JENIS KRIDENSIAL</b></th>
						<th rowspan="2"><b>NIP</b></th>
						<th rowspan="2"><b>NAMA PEGAWAI</b></th>
						<th rowspan="2"><b>KSM</b></th>
						<th colspan="5" class="dt-center"><b>PERSETUJUAN APROVAL SDM</b></th>
						<th colspan="5" class="dt-center"><b>PERSETUJUAN APROVAL TIM</b></th>
						<th colspan="3" class="dt-center"><b>DIREKT</b></th>
					</tr>
					<tr>
						<th><b>STATUS</b></th>
						<th><b>TGL</b></th>
						<th><b>NAMA</b></th>
						<th><b>APPROVAL</b></th>
						<th><b>TOLAK APPV</b></th>
						<th><b>STATUS</b></th>
						<th><b>TGL</b></th>
						<th><b>NAMA</b></th>
						<th><b>APPROVAL</b></th>
						<th><b>TOLAK APPV</b></th>
						<th><b>NO SK</b></th>
						<th><b>TGL</b></th>
						<th><b>NAMA</b></th>
					</tr>
				</thead>
			</table>
			<div style="margin-top: 12px;">
				<span>Keterangan: </span>
				<span class="label usulan-belum-verifikasi">Belum Diproses</span>
				<span class="label usulan-disetujui">Disetujui</span>
				<span class="label usulan-tidak-disetujui">Tidak Disetujui</span>
			</div>
		</div>
	</div>
	<div class="tab-pane" id="kirimKredensial">
		<!-- Konten Pengajuan SK Kredensial -->
		<?php $this->load->view('sdm/view_kirim_persetujuan_kredensial'); ?>
	</div>
	<div class="tab-pane" id="kirimKredensialExcel">
		<!-- Konten Sinkron Cuti -->
		<?php if($isUserSupervisorCuti):?>
		<?php $this->load->view('sdm/view_content_sinkron_cuti_excel'); ?>
		<?php endif; ?>
	</div>
</div>


<div id="mdlBatalUsulanCuti" class="modal hide fade modal-center" tabindex="-1" role="dialog" aria-labelledby="mdlBatalUsulanCuti" aria-hidden="true" data-keyboard="false">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
		<h3>Form Batal Cuti</h3>
	</div>
	<div class="modal-body">
		<div class="row-fluid well">
			<form id="frmBatalUsulanCuti" onsubmit="return false;">
				<table style="width: 100%;">
					<tr>
						<td>Alasan Batal</td>
						<td>
							<input type="hidden" id="hiddenKodeTransBatal" name="hiddenKodeTransBatal">
							<?php dropdownRefAlasan($attributes = 'id="selectRefAlasan" name="refAlasan" required'); ?>
						</td>
					</tr>
					<tr>
						<td>Keterangan Batal</td>
						<td>
							<input type="text" id="inputKeteranganBatalUsulanCuti" name="keteranganBatalUsulanCuti" required>
						</td>
					</tr>
					<tr>
						<td></td>
						<td>
							<label><input type="checkbox" id="chkBatalPerTanggal" name="chkBatalPerTanggal" value="1">&nbsp;Pilih Tanggal</label>
						</td>
					</tr>				
					<tr id="trDetailBatalPerTanggal" class="hide">
						<td colspan="2">
							<table id="tblDetailTanggalBatal" class="table-striped" style="width: 100%;">
							</table>
						</td>
					</tr>
					<tr>
						<td></td>
						<td></td>
						<!-- <td style="text-align: right;">
							<button type="button" id="btnSubmitBatalUsulanCuti" name="submitUsulanCuti" class="btn btn-primary"><i class="fa fa-lg fa-save"></i> OK</button>
						</td> -->
					</tr>										
				</table>
			</form>
		</div>
	</div>
	<div class="modal-footer">
		<button type="button" id="btnSubmitBatalUsulanCuti" name="submitUsulanCuti" class="btn btn-primary"><i class="fa fa-lg fa-save"></i> OK</button>
		<button type="button" class="btn btn-danger" data-dismiss="modal" aria-hidden="true"><i class="fa fa-lg fa-arrow-circle-o-left"></i> Tutup</button>
	</div>
</div>

<div id="mdlSetujuUsulanCuti" class="modal hide fade modal-center" tabindex="-1" role="dialog" aria-labelledby="mdlSetujuUsulanCuti" aria-hidden="true" data-keyboard="false">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
		<h3>Form Persetujuan Usulan Cuti</h3>
	</div>
	<div class="modal-body">
		<div class="row-fluid well">
			<form id="frmSetujuUsulanCuti" class="form-inline" onsubmit="return false;">
				<table id="tblSetujuUsulanCuti">
					<tr>
						<td>Status</td>
						<td>
							<label class="checkbox">
								<input type="radio" id="radStatusSetujuYa" name="statusSetuju" value="1" checked> Setujui
							</label>
							<label class="checkbox">
								<input type="radio" id="radStatusSetujuTidak" name="statusSetuju" value="2"> Tidak Setuju
							</label>
						</td>
					</tr>
					<tr>
						<td>Keterangan Status</td>
						<td>
							<input type="text" id="inputKeteranganStatusSetuju" name="keteranganStatusSetuju"/>
						</td>
					</tr>
					<tr>
						<td></td>
						<td style="text-align: right;">
							<button type="button" id="btnSimpanCutiRow" name="simpanRowUsulanCuti" class="btn btn-primary"><i class="fa fa-lg fa-save"></i> Simpan</button>
						</td>
					</tr>
				</table>
			</form>
		</div>
	</div>
	<div class="modal-footer">
		<button type="button" class="btn btn-danger" data-dismiss="modal" aria-hidden="true"><i class="fa fa-lg fa-arrow-circle-o-left"></i> Tutup</button>
	</div>
</div>

<div id="mdlInfoPersentaseCuti" class="modal hide fade modal-center modal-extra-width" tabindex="-1" role="dialog" aria-labelledby="mdlInfoPersentaseCuti" aria-hidden="true" data-keyboard="false" data-backdrop="static">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
		<h3>Info Persentase Pegawai Cuti</h3>
	</div>
	<div class="modal-body">
		<div class="row-fluid well">
			<form id="frmPersentaseCuti" class="form-horizontal" onsubmit="return false;">
		<div class="control-group">
			<label class="control-label" for="selectPeriodePersentaseCuti">Periode</label>
			<div class="controls">
			<?php dropdownBulan('id="selectBulanPersentaseCuti" name="bulanPersentaseCuti" class="input-small"'); ?>
			<?php dropdownTahun('id="selectTahunPersentaseCuti" name="tahunPersentaseCuti" class="input-small"', array('addYear' => 1), date("Y")); ?>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="selectSatkerPersentaseCuti">Satuan Kerja</label>
			<div class="controls">
			<div class="btn-group">
				<?php showDropdownSatkerByUserPrivilege('name="satkerPersentaseCuti[]" id="selectSatkerPersentaseCuti" multiple placeholder="-- Pilih Satker --"'); ?>
				<button type="button" id="btnResetSatkerPersentaseCuti" class="btn btn-danger"><i class="fa fa-lg fa-times-circle-o"></i></button>
			</div>
			</div>
		</div>
		<div class="control-group">
			<div class="controls">
			<button type="button" id="btnTampilPersentaseCuti" class="btn btn-primary"><i class="fa fa-lg fa-info-circle"></i> Tampilkan</button>
			</div>
		</div>
			</form>
		</div>
		<div class="row-fluid well">
			<table id="tblPersentaseCuti" class="table table-striped"></table>
		</div>
	</div>
	<div class="modal-footer">
		<button type="button" class="btn btn-danger" data-dismiss="modal" aria-hidden="true"><i class="fa fa-lg fa-arrow-circle-o-left"></i> Tutup</button>
	</div>
</div>

<div id="mdlVerifPjUsulanCuti" class="modal hide fade modal-center" tabindex="-1" role="dialog" aria-labelledby="mdlVerifPjUsulanCuti" aria-hidden="true" data-keyboard="false">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
		<h3>Form Verifikasi Usulan Cuti</h3>
	</div>
	<div class="modal-body">
		<div class="row-fluid well">
			<form id="frmVerifPjUsulanCuti" class="form-inline" onsubmit="return false;">
				<table id="tblVerifPjUsulanCuti">
					<tr>
						<td style="width: 160px;">Status</td>
						<td>
							<label class="checkbox">
								<input type="radio" id="radStatusVerifPjYa" name="statusVerifPj" value="1" checked> Verif
							</label>
							<label class="checkbox">
								<input type="radio" id="radStatusVerifPjTidak" name="statusVerifPj" value="0"> Revisi
							</label>
						</td>
					</tr>
					<tr>
						<td>Keterangan Verif/Revisi</td>
						<td>
							<input type="text" id="inputKeteranganStatusVerifPj" name="keteranganStatusVerifPj"/>
						</td>
					</tr>
					<tr>
						<td></td>
						<td style="text-align: right;">
							<button type="button" id="btnSimpanVerifPj" name="simpanVerifPj" class="btn btn-primary"><i class="fa fa-lg fa-save"></i> Simpan</button>
						</td>
					</tr>
				</table>
			</form>
		</div>
	</div>
	<div class="modal-footer">
		<button type="button" class="btn btn-danger" data-dismiss="modal" aria-hidden="true"><i class="fa fa-lg fa-arrow-circle-o-left"></i> Tutup</button>
	</div>
</div>
<?php $this->load->view('sdm/view_mdl_cari_data_pegawai'); ?>

<script type="text/javascript">
	var loginAsSuperpage = $("#id_elpage").val();
	var $tblUsulan = null;
	var $selectPegawai = $('#selectPegawai');
	tmpSelectedPegawai = null;

	var load_template;
	var xhr_simpan;

	$(document).ready(function() {
		$('.date-masked').val(getServerDate());
		$('.date').datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			autoclose: true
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
			scrollY: "520px",
			scrollX: true,
			paging: false,
			//order: [[0, "asc"]],
			dom: 't',
			ajax: {
				url: '<?php echo site_url('sdm/approval_kredensial_mitra_bestari/loadData'); ?>',
				type: 'post',
				dataType: 'json',
				data: function(data, settings) {
					// to prevent to be executed on document ready
					var frm = $('#frmFilterPengajuanKredensial').serializeObject(),
						result = $.extend({}, frm, data);;
					return result;
				}
			},
			columns: [{
					data: null,
					className: 'dt-center nowrap',
					orderable: false,
					width: "150px"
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
					data: "MPG_NIP",
					className: 'dt-center nowrap'
				},
				{
					data: "NAMA_PEGAWAI",
					className: 'nowrap'
				},
				{
					data: "MSU_NAMA",
					className: 'nowrap'
				},
				{
					data: null,
					className: 'dt-center nowrap',
					orderable: false,
					render: function(data, type, row, meta) {
						var buttons = '';
						if (typeof data.SDM_APPROVAL != 'undefined' && data.SDM_APPROVAL) {
							if (data.SDM_APPROVAL == 2) {
								buttons = '&nbsp;<span class="badge bg-warning">Tidak disetujui</span>';
							} else if (data.SDM_APPROVAL == 1) {
								buttons = '&nbsp;<span class="badge bg-success">Setujui</span>';
							} else {
								buttons = '&nbsp;<span class="badge bg-info">Dalam Proses</span>';
							}
						} else {
							buttons = '&nbsp;<span class="badge bg-info">Dalam Proses</span>';
						}
						return buttons;
					}
				},
				{
					data: "SDM_TGL",
					className: 'nowrap'
				},
				{
					data: "SDM_NAMA",
					className: 'nowrap'
				},
				{
					data: null,
					className: 'dt-center nowrap',
					orderable: false,
					render: function(data, type, row, meta) {
						var num_id = '';
						var v_value = '';
						var attr = 'disabled';
						var attr_checked = '';
						var id_inp_tbl = '';
						var id_hidden_tbl = '';

						if (typeof data.TPE_ID != 'undefined' && data.TPE_ID) {
							num_id = data.TPE_ID;
						}
						if (loginAsSuperpage == 'sdm') {
							attr = '';
							id_inp_tbl = 'id="tblKridensial_inp_status' + num_id + '"  name="tblKridensial_inp_status' + num_id + '"';
							id_hidden_tbl = 'name="tblKridensial_inp_id[]"';
						}
						if (typeof data.SDM_APPROVAL != 'undefined' && data.SDM_APPROVAL) {
							if (data.SDM_APPROVAL == '1') {
								attr_checked = 'checked';
							}
						}

						var html = ' <input type="checkbox" class="tblKridensial_class_status" ' + attr + ' ' + id_inp_tbl + ' ' + attr + ' value="1" ' + attr_checked + ' onchange="fc_approval_kidensial(this)">&nbsp;';
						html += ' <input type="hidden" ' + id_hidden_tbl + ' value="' + num_id + '" ' + attr + '>';
						return html;
					}
				},
				{
					data: null,
					className: 'dt-center nowrap',
					orderable: false,
					render: function(data, type, row, meta) {
						var addClass = 'btn-danger';
						var attr = 'disabled';
						if (loginAsSuperpage == 'sdm') {
							attr = '';
						}
						var html = '<button type="button" ' + attr + ' class="tblKridensial_btnBatalSetuju btn ' + addClass + '">&nbsp;<i class="fa fa-lg fa-times-circle-o"></i> Tolak Approval</button>';
						return html;
					}
				},
				{
					data: null,
					className: 'dt-center nowrap',
					orderable: false,
					render: function(data, type, row, meta) {
						var buttons = '';
						if (typeof data.TIM_APPROVAL != 'undefined' && data.TIM_APPROVAL) {
							if (data.TIM_APPROVAL == 2) {
								buttons = '&nbsp;<span class="badge bg-warning">Tidak disetujui</span>';
							} else if (data.TIM_APPROVAL == 1) {
								buttons = '&nbsp;<span class="badge bg-success">Setujui</span>';
							} else {
								buttons = '&nbsp;<span class="badge bg-info">Dalam Proses</span>';
							}
						} else {
							buttons = '&nbsp;<span class="badge bg-info">Dalam Proses</span>';
						}
						return buttons;
					}
				},
				{
					data: "TIM_TGL",
					className: 'nowrap'
				},
				{
					data: "TIM_NAMA",
					className: 'nowrap'
				},
				{
					data: null,
					className: 'dt-center nowrap',
					orderable: false,
					render: function(data, type, row, meta) {
						var num_id = '';
						var v_value = '';
						var attr = 'disabled';
						var attr_checked = '';
						var id_inp_tbl = '';
						var id_hidden_tbl = '';

						if (typeof data.TPE_ID != 'undefined' && data.TPE_ID) {
							num_id = data.TPE_ID;
						}
						if (typeof data.SDM_APPROVAL != 'undefined' && data.SDM_APPROVAL) {
							if (data.SDM_APPROVAL == '1') {
								if (loginAsSuperpage == 'tim') {
									attr = '';
									id_inp_tbl = 'id="tblKridensial_inp_status' + num_id + '"  name="tblKridensial_inp_status' + num_id + '"';
									id_hidden_tbl = 'name="tblKridensial_inp_id[]"';
								}
							}
						}
						if (typeof data.TIM_APPROVAL != 'undefined' && data.TIM_APPROVAL) {
							if (data.TIM_APPROVAL == '1') {
								attr_checked = 'checked';
							}
						}

						var html = ' <input type="checkbox" class="tblKridensial_class_status" ' + attr + ' ' + id_inp_tbl + ' ' + attr + ' value="1" ' + attr_checked + ' onclick="fc_approval_kidensial(this)">&nbsp;';
						html += ' <input type="hidden" ' + id_hidden_tbl + ' value="' + num_id + '" ' + attr + '>';
						return html;
					}
				},
				{
					data: null,
					className: 'dt-center nowrap',
					orderable: false,
					render: function(data, type, row, meta) {
						var addClass = 'btn-danger';
						var attr = 'disabled';
						if (typeof data.SDM_APPROVAL != 'undefined' && data.SDM_APPROVAL) {
							if (data.SDM_APPROVAL == '1') {
								if (loginAsSuperpage == 'tim') {
									attr = '';
								}
							}
						}
						var html = '<button type="button" ' + attr + ' class="tblKridensial_btnBatalSetuju btn ' + addClass + '">&nbsp;<i class="fa fa-lg fa-times-circle-o"></i> Tolak Approval</button>';
						return html;
					}
				},
				{
					data: "DIREKT_NOSK",
					className: 'nowrap'
				},
				{
					data: "DIREKT_TGL",
					className: 'nowrap'
				},
				{
					data: "DIREKT_NAMA",
					className: 'nowrap'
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

		var tblFileAprovalInitialized = false;
		$(document).on('click', '#tblUsulan .btnCetakPdf', function(e) {
			var currentProp = $(this);
			var currentTr = currentProp.closest('tr');
			var data = $tblUsulan.row(currentTr).data();

			var kodeTrans = data.TPE_ID;
			console.log('tblUsulan');
			console.log(kodeTrans);
			if (typeof kodeTrans != 'undefined' && kodeTrans) {
				document.getElementById("input_detail_id").value = kodeTrans;
				fid_kidensial_detail(kodeTrans);
			} else {
				document.getElementById("input_detail_id").value = '';
				reset_kidensial_detail();
			}
			e.stopImmediatePropagation();
		});

		$(document).on('click', '#tblUsulan .tblKridensial_btnBatalSetuju', function(e) {
			var currentProp = $(this);
			var currentTr = currentProp.closest('tr');
			var data = $tblUsulan.row(currentTr).data();
			var kodeTrans = data.TPE_ID;

			xhr_simpan && xhr_simpan.abort();
			xhr_simpan = $.ajax({
				url: "<?php echo site_url('sdm/approval_kredensial_mitra_bestari/simpan_kridensial_status'); ?>",
				method: "POST",
				data: {
					'id_elpage': $("#id_elpage").val(),
					'status_batal': '2',
					'id': data.TPE_ID,
				},
				async: true,
				dataType: 'json',
				success: function(response) {
					if (response.status) {
						toastr.success(response.msg);
					} else {
						toastr.warning(response.msg);
					}
					showLoadingNotification('Sedang memuat data. Mohon tunggu...');
					$tblUsulan.ajax.reload(function(response) {
						hideLoadingNotification();
					});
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
			e.stopImmediatePropagation();
		});

		$('#btnCariUsulan').on('click', function() {
			showLoadingNotification('Sedang memuat data. Mohon tunggu...');
			$tblUsulan.ajax.reload(function(response) {
				hideLoadingNotification();
			});
		});
	}); // end of document ready

	async function fid_kidensial_detail(id_detail = '') {
		var val_detal = '';
		var inp_detail = $("#input_detail_id").val();
		if (typeof id_detail != 'undefined' && id_detail) {
			val_detal = id_detail;
		} else {
			val_detal = inp_detail;
		}
		if (typeof val_detal != 'undefined' && val_detal) {
			$.ajax({
				url: "<?php echo site_url('sdm/approval_kredensial_sdm/loadDetail'); ?>",
				type: "post",
				dataType: "json",
				data: {
					id_detail: val_detal,
				},
				success: function(response) {
					if (response.status) {
						$('html, body').animate({scrollTop: $("#detailPengajuanKredensial").offset().top}, 1000);
						if (typeof response.data.MPG_NIP != 'undefined' && response.data.MPG_NIP) {
							document.getElementById("input_nip").value = response.data.MPG_NIP;
						} else {
							document.getElementById("input_nip").value = '';
						}
						if (typeof response.data.NAMA_PEGAWAI != 'undefined' && response.data.NAMA_PEGAWAI) {
							document.getElementById("input_nama").value = response.data.NAMA_PEGAWAI;
						} else {
							document.getElementById("input_nama").value = '';
						}
						if (typeof response.data.MSU_NAMA != 'undefined' && response.data.MSU_NAMA) {
							document.getElementById("input_instalasi").value = response.data.MSU_NAMA;
						} else {
							document.getElementById("input_instalasi").value = '';
						}
						if (typeof response.data.NAMA_JABFUNG != 'undefined' && response.data.NAMA_JABFUNG) {
							document.getElementById("input_jabfung").value = response.data.NAMA_JABFUNG;
						} else {
							document.getElementById("input_jabfung").value = '';
						}
						if (typeof response.data.JENIS_PENGAJUAN != 'undefined' && response.data.JENIS_PENGAJUAN) {
							document.getElementById("input_jenis").value = response.data.JENIS_PENGAJUAN;
						} else {
							document.getElementById("input_jenis").value = '';
						}

						document.getElementById("btnApprove_proses").disabled = false;
						document.getElementById("btnApprove_setuju").disabled = false;
						document.getElementById("btnApprove_tidak").disabled = false;
					} else {
						reset_kidensial_detail();
						bootbox.alert("data tidak ditemukan. silahkan refresh halaman atau untuk bantuan, silakan hubungi administrator.");
					}
				},
				error: function(jqXHR) {
					console.log("status: " + jqXHR.statusText);
					bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
				},
				beforeSend: function() {
					$("#selectPegawaiSpinner").show();
				},
				complete: function() {
					$("#selectPegawaiSpinner").hide();
					page_detail();
				},
			});
		}
	}

	function reset_kidensial_detail() {
		document.getElementById("input_nip").value = '';
		document.getElementById("input_nama").value = '';
		document.getElementById("input_instalasi").value = '';
		document.getElementById("input_jabatan").value = '';

		document.getElementById("btnApprove_proses").disabled = true;
		document.getElementById("btnApprove_setuju").disabled = true;
		document.getElementById("btnApprove_tidak").disabled = true;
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

	function page_detail(optionsData = '') {
		$('#page_kompetensi').removeClass('segment-tab').addClass('active-segment-tab');
		var template_url = "/sdm/approval_kredensial_mitra_bestari/template_kompetensi";
		var parameters = true;
		get_template(template_url, parameters);
	}

	$("#page_kompetensi").on("click", function(e) {
		$(this).removeClass('segment-tab').addClass('active-segment-tab');
		$(this).parent().siblings().children().removeClass('active-segment-tab').addClass('segment-tab');
		var template_url = "/sdm/approval_kredensial_mitra_bestari/template_kompetensi";
		var parameters = true;
		get_template(template_url, parameters);
	});

	function get_template(url, parameters) {
		if (load_template) {
			load_template.abort();
		}
		load_template = $.ajax({
			url: '<?php echo rtrim(site_url(), '/') ?>' + url,
			type: 'POST',
			dataType: 'html',
			data: {
				params: parameters,
				id: $("#input_detail_id").val(),
				kode: loginAsSuperpage
			},
			beforeSend: function() {
				$('#template-body').addClass('panel-loading').html('');
			}
		}).done(function(res) {
			$('#template-body').html(res);
		}).fail(function(request, textStatus, errorThrown) {
			if (request.statusText != 'abort') {
				showToast('error', 'Terjadi error saat mengambil template');
			}
		}).always(function() {
			$('#template-body').removeClass('panel-loading');
		});
	}

	function fc_approval_kidensial(el, isbatal = '') {
		let isChecked = el.checked;
		let isApproval = '0';
		if (el.checked) {
			isApproval = '1';
		}

		xhr_simpan && xhr_simpan.abort();
		xhr_simpan = $.ajax({
			url: "<?php echo site_url('sdm/approval_kredensial_mitra_bestari/simpan_kridensial_status'); ?>",
			method: "POST",
			data: {
				'id_elpage': $("#id_elpage").val(),
				'status': isApproval,
				'id': el.id,
			},
			async: true,
			dataType: 'json',
			success: function(response) {
				if (response.status) {
					toastr.success(response.msg);
				} else {
					toastr.warning(response.msg);
				}
				showLoadingNotification('Sedang memuat data. Mohon tunggu...');
				$tblUsulan.ajax.reload(function(response) {
					hideLoadingNotification();
				});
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
</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<?php $this->load->view('sdm/view_general'); ?>