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
	<span class="blinker right" style="padding-bottom: 5px;">SDM - TRANSAKSI PERSETUJUAN <i>(APPROVAL)</i> CUTI</span>
</div>
<!--<div class="row-fluid">
	<div class="btn-group">
			<button type="button" id="btnTambahUsulanCuti" class="btn btn-primary"><i class="fa fa-lg fa-plus"></i> Tambah Data Cuti</button>
	</div>
</div>-->
<?php if($isUserSupervisorCuti):?>
<ul class="nav nav-tabs nav-well" id="tabAksiCuti">
	<li class="active"><a href="#approvalCuti" data-toggle="tab">Approval Cuti</a></li>
	<li><a href="#sinkronCuti" data-toggle="tab">Sinkron Cuti Ropeg</a></li>
	<li><a href="#sinkronCutiExcel" data-toggle="tab">Sinkron Cuti Excel</a></li>
</ul>
<?php endif; ?>

<div class="tab-content" style="display: inline;">
	<div class="tab-pane active" id="approvalCuti">
		<!-- Konten Approval Cuti -->
		<div class="row-fluid well">
			<form id="frmFilterUsulanCuti" onsubmit="return false;">
				<div class="span4">
					<table id="tblFilterCariDataUsulanCutiPegawai" style="margin-top: 5px;">
						<tr>
							<td class="nowrap"><label for="satkerCariDataRiwayatUsulanCuti">Satker</label></td>
							<td>
								<?php showDropdownSatkerByUserPrivilege('name="satkerCariDataRiwayatUsulanCuti[]" id="selectSatkerCariDataRiwayatUsulanCuti" multiple style="width: 217px;" placeholder="-- Pilih Satker --"'); ?>
							</td>
						</tr>
						<tr>					
							<td class="nowrap"><label for="statusPegawai">Status Pegawai</label></td>
							<td>
								<?php dropdownRefStatusPegawai('id="statusPegawai" name="statusPegawai" class=""'); ?>
							</td>
						</tr>
						<tr>
							<td class="nowrap"><label for="inputNamaCariDataRiwayatUsulanCuti">Nama</label></td>
							<td>
								<input type="text" id="inputNamaCariDataRiwayatUsulanCuti" name="namaCariDataRiwayatUsulanCuti" class="">
							</td>
						</tr>
						<tr>					
							<td class="nowrap"><label for="inputHandKeyCariDataRiwayatUsulanCuti">Pin Handkey</label></td>
							<td>
								<input type="text" id="inputHandKeyCariDataRiwayatUsulanCuti" name="handKeyCariDataRiwayatUsulanCuti" class="input-date">
							</td>
						</tr>
						<tr>
							<td class="nowrap"><label for="jenisCuti">Jenis Cuti</label></td>
							<td>
								<?php dropdownRefJenisCuti('id="jenisCuti" name="jenisCuti" class=""', array('emptyFirstOption' => TRUE)); ?>
							</td>
						</tr>
					</table>
				</div>
				<div class="span4">
						<table>
							<tr>
								<td class="nowrap"><label for="jenisCuti">Status Verif PJ</label></td>
								<td>
									<select id="statusVerifPj" name="statusVerifPj" class="">
										<option value="">...</option>
										<option value="0">Belum Verif</option>
										<option value="1">Sudah Verif</option>
									</select>
								</td>
							</tr>
							<tr>
								<td class="nowrap"><label for="jenisCuti">Status Disetujui</label></td>
								<td>
									<select id="statusDisetujui" name="statusDisetujui" class="">
										<option value="">...</option>
										<option value="0">Belum Disetujui</option>
										<option value="1">Sudah Disetujui</option>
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
									<?php dropdownBulan('id="selectBulanCariDataRiwayatusulanCuti" name="bulanCariDataRiwayatusulanCuti" class="input-small"'); ?>
									<?php dropdownTahun('id="selectTahunCariDataRiwayatusulanCuti" name="tahunCariDataRiwayatusulanCuti" class="input-small"', array('addYear' => 1), date("Y")); ?>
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
									<button type="button" id="btnCariUsulanCuti" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Cari</button>
								</td>
							</tr>
						</table>
				</div>
			</form>
		</div>

		<div class="row-fluid well" style="margin-bottom: 25px;">
			<div class="row-fluid wrapper-judul">
				<div class="span3">
					<h4 class="judul">DAFTAR USULAN CUTI PEGAWAI</h4>
				</div>
				<div class="span9">
					<div class="btn-group right" style="margin-top: 6px; ">
						<?php if($isUserSupervisorCuti):?>
							<button type="button" id="btnSimpanAllSetuju" class="btn btn-success"><i class="fa fa-lg fa-save"></i> Simpan Persetujuan <i>(checklist)</i></button>
						<?php endif; ?>

						<button type="button" id="btnInfoPersentaseCuti" class="btn btn-info"><i class="fa fa-lg fa-info-circle"></i> Info Persentase Cuti</button>
					</div>
				</div>
			</div>
			<table id="tblUsulanCuti" class="table table-bordered">
				<thead>
					<tr>
						<th rowspan="2">NO.</th>
						<th rowspan="2">CETAK</th>
						<!-- <th colspan="2" class="dt-center">VERIFIKASI</th> -->
						<th rowspan="2">VERIFIKASI PJ</th>
						<th rowspan="2" style="line-height: 2;">KETERANGAN<br>VERIF DOKUMEN</th>
						<th colspan="3" class="dt-center">PERSETUJUAN</th>
						

						<th rowspan="2">PIN HK</th>
						<th rowspan="2">NAMA</th>
						<th rowspan="2">SATKER</th>
						<th rowspan="2">TGL. PENGAJUAN</th>
						<th rowspan="2">TGL. AWAL</th>
						<th rowspan="2">TGL. AKHIR</th>
						<th rowspan="2">JENIS CUTI</th>
						<th rowspan="2">ALASAN CUTI</th>
						<th rowspan="2">KET. CUTI</th>
						<th rowspan="2">ALAMAT KETIKA CUTI</th>
					</tr>
					<tr>
						<!-- <th>VERIF</th> -->
						<!-- <th>BATAL</th> -->
						<th><label class="no-margin-bottom"><input type="checkbox" id="chkAllSetuju" <?php echo ($isUserSupervisorCuti)? '': 'disabled';?>>&nbsp;<b class="v-align-middle">ALL</label></th>
						<th>SETUJU</th>
						<th>BATAL</th>
					</tr>
				</thead>
			</table>
			<div style="margin-top: 12px;">
				<span>Keterangan: </span>
				<span class="label usulan-belum-verifikasi">Belum Diproses</span>
				<span class="label usulan-verif-pj">Sudah diverif PJ SDM</span>
				<span class="label usulan-verif-atasan-langsung">Sudah Ditandatangani Atasan Langsung</span>
				<span class="label usulan-disetujui">Disetujui</span>
				<span class="label usulan-tidak-disetujui">Tidak Disetujui</span>
				<!--<span class="label currentRow">Sedang dipilih</span>-->
			</div>
		</div>
	</div>
	<div class="tab-pane" id="sinkronCuti">
		<!-- Konten Sinkron Cuti -->
		<?php if($isUserSupervisorCuti):?>
		<?php $this->load->view('sdm/view_content_sinkron_cuti'); ?>
		<?php endif; ?>
	</div>
	<div class="tab-pane" id="sinkronCutiExcel">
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
const loginAsSuperAdmin = '<?php echo $loginAsSuperAdmin; ?>';
const isGroupSupervisorCuti = '<?php echo $isGroupSupervisorCuti; ?>';
const isUserSupervisorCuti = '<?php echo $isUserSupervisorCuti; ?>';
const arrCutiTanpaEsign = $.parseJSON('<?php echo $arrCutiTanpaEsign; ?>');

var globalCurrentSelectedRow = null;
var $tblUsulanCuti = null;
var $tblPersentaseCuti = null;
var $tblDetailTanggalBatal = null;

$(document).ready(function () {

	// window init 
	disableForm('frmApprovalCuti');

	$('.date-masked').val(getServerDate());
	$('.date').datetimepicker({
		format: 'dd-MM-yyyy',
		pickTime: false,
		autoclose: true
	});

	$(document).on('click', '#btnTambahUsulanCuti', function () {
		$('#mdlCariDataPegawai').modal('show');
	});

	let coldefs = [
		{data: null, className: 'dt-center nowrap', orderable: false},
		{
			data: null,
			//title: "CETAK",
			className: 'dt-center nowrap',
			orderable: false,
			render: function (data, type, row, meta) {
				var statusBatal = data.STATUS_BATAL;
				var statusVerifPj = data.KODE_STATUS_VERIF_PJ;
				var addClass = '';
				var attr = '';

				// tidak batal dan sudah diverifikasi
				// if (statusBatal == 'false' && statusVerifPj == '1') {
				if (statusBatal == 'false') {
					addClass += 'btn-warning';
				} else {
					attr += ' disabled';
				}

				var html = '<button type="button" class="btnCetakPdf btn ' + addClass + '"' + attr + '><i class="fa fa-lg fa-print"></i> PDF</button>';
				return html;
			}
		},
		{
			data: null,
			//title: "VERIF",
			className: 'dt-center nowrap',
			orderable: false,
			render: function (data, type, row, meta) {
				var statusVerif = data.KODE_STATUS_VERIF;
				var statusVerifPj = data.KODE_STATUS_VERIF_PJ;
				var addClass = '';
				var attr = '';

				// belum disetujui dan  belum diverifikasi pj
				if (statusVerif == '0' && statusVerifPj == '0') {
					if (isGroupSupervisorCuti || loginAsSuperAdmin || isUserSupervisorCuti) {
						addClass += 'btn-primary';
					}
				} else {
					attr += ' disabled';
				}

				var html = '<button type="button"  class="btnVerifPj btn ' + addClass + '"' + attr + '><i class="fa fa-lg fa-check-circle-o"></i> Verif</button>';
				return html;
			}
		},
		{data: "KETERANGAN_VERIF_DOK", className: 'dt-center nowrap'},
		// {
		// 	data: null,
		// 	//title: "BATAL<br>VERIFIKASI",
		// 	className: 'dt-center nowrap',
		// 	orderable: false,
		// 	render: function (data, type, row, meta) {
		// 		var statusVerif = data.KODE_STATUS_VERIF;
		// 		var statusVerifPj = data.KODE_STATUS_VERIF_PJ;
		// 		var addClass = '';
		// 		var attr = '';

		// 		// belum disetujui dan sudah diverifikasi pj
		// 		if (statusVerif == '0' && statusVerifPj == '1') {
		// 			if (isGroupSupervisorCuti || loginAsSuperAdmin || isUserSupervisorCuti) {
		// 			addClass += 'btn-danger';
		// 			}
		// 		} else {
		// 			attr += ' disabled';
		// 		}

		// 		attr = ' disabled';

		// 		var html = '<button type="button" class="btnBatalVerifPj btn ' + addClass + '"' + attr + '><i class="fa fa-lg fa-undo"></i> Batal</button>';
		// 		return html;
		// 	}
		// },
		{
			data: null,
			//title: "PERSETUJUAN",
			className: 'dt-center nowrap',
			orderable: false,
			render: function (data, type, row, meta) {
				var statusVerif = data.KODE_STATUS_VERIF;
				var statusVerifPj = data.KODE_STATUS_VERIF_PJ;
				var addClass = '';
				var attr = '';

				// belum disetujui dan sudah diverifikasi pj
				if (statusVerif == '0' && statusVerifPj == '1') {
					if (!isUserSupervisorCuti) {
						attr += ' disabled';
					}
				} else {
					attr += ' disabled';
					
					if(statusVerif == '1') {
						attr += ' checked';
					}
				}

				var html = '<label class="no-margin-bottom"><input type="checkbox" class="chkSetuju btn ' + addClass + '"' + attr + '></label>';
				return html;
			}
		},
		{
			data: null,
			//title: "PERSETUJUAN",
			className: 'dt-center nowrap',
			orderable: false,
			render: function (data, type, row, meta) {
				var statusVerif = data.KODE_STATUS_VERIF;
				var statusVerifPj = data.KODE_STATUS_VERIF_PJ;
				var addClass = '';
				var attr = '';

				// belum disetujui dan sudah diverifikasi pj
				if (statusVerif == '0' && statusVerifPj == '1') {
					if (isGroupSupervisorCuti || loginAsSuperAdmin || isUserSupervisorCuti) {
						addClass += 'btn-success';
					}
				} else {
					attr += ' disabled';
				}

				var html = '<button type="button" class="btnSetuju btn ' + addClass + '"' + attr + '><i class="fa fa-lg fa-thumbs-o-up"></i> Setujui</button>';
				return html;
			}
		},
		{
			data: null,
			//title: "BATAL<br>PERSETUJUAN",
			className: 'dt-center nowrap',
			orderable: false,
			render: function (data, type, row, meta) {
				var addClass = 'btn-danger';

				var html = '<button type="button" class="btnBatalSetuju btn ' + addClass + '"><i class="fa fa-lg fa-times-circle-o"></i> Batal</button>';
				return html;
			}
		},
		{data: "PIN_HANDKEY", className: 'dt-center nowrap'},
		{data: "NAMA_PEGAWAI", className: 'nowrap'},
		{data: "NAMA_UNIT", className: 'nowrap'},
		{data: "TANGGAL_PENGAJUAN", className: 'dt-center nowrap', orderData: isUserSupervisorCuti? 20: 19},
		{data: "TANGGAL_MULAI", className: 'dt-center nowrap', orderData: isUserSupervisorCuti? 18: 17},
		{data: "TANGGAL_SELESAI", className: 'dt-center nowrap', orderData: isUserSupervisorCuti? 19: 18},
		{data: "NAMA_JENIS_CUTI", className: 'nowrap'},
		{data: "NAMA_ALASAN_CUTI", className: 'nowrap'},
		{data: "KETERANGAN", className: 'nowrap'},
		{data: "ALAMAT_CUTI", className: 'nowrap'},
		{data: "TANGGAL_MULAI_SORT", visible: false}, // column 17th - start from 0
		{data: "TANGGAL_SELESAI_SORT", visible: false}, // 18th
		{data: "TANGGAL_PENGAJUAN_SORT", visible: false} // 19th
	];

	if(isUserSupervisorCuti) {

		let colGenerateUlangPdf = {
			data: null,
			className: 'dt-center nowrap',
			orderable: false,
			render: function (data, type, row, meta) {
				var statusVerif = data.KODE_STATUS_VERIF;
				var statusBatal = data.STATUS_BATAL;
				var statusVerifPj = data.KODE_STATUS_VERIF_PJ;
				var addClass = '';
				var attr = '';
				var html = '';

				// tidak batal dan sudah diverifikasi
				// if (statusBatal == 'false' && statusVerifPj == '1') {
				if (statusBatal == 'false' && statusVerif == '0') {
					addClass += 'btn-inverse';
					html = '<button type="button" class="btnRegeneratePdfCuti btn ' + addClass + '"' + attr + '><i class="fa fa-lg fa-print"></i> Generate Ulang PDF</button>';
				}

				return html;
			}
		};

		let exp = coldefs.splice(2, 0, colGenerateUlangPdf);
		let elmColHeaderGenerateUlangPdf = '<th rowspan="2">GENERATE<br>ULANG PDF</th>';
		$('#tblUsulanCuti thead th:eq(1)').after(elmColHeaderGenerateUlangPdf);
	}

	var tblUsulanCutiInitialized = false;
	$tblUsulanCuti = $('#tblUsulanCuti').DataTable({
		scrollY: "520px",
		scrollX: true,
		paging: false,
		//order: [[0, "asc"]],
		dom: 't',
		ajax: {
			url: '<?php echo site_url('sdm/trans_approval_cuti/loadDataRiwayatUsulanCuti'); ?>',
			type: 'post',
			dataType: 'json',
			data: function (data, settings) {

				// to prevent to be executed on document ready
				if (tblUsulanCutiInitialized) {
				var frm = $('#frmFilterUsulanCuti').serializeObject()
					, result = $.extend({}, frm, data);
				;
				return result;
				}
			}
		},
		columns: coldefs,
		rowCallback: function (row, data, index) {
			var no = index + 1;

			$(row).find('td:eq(0)').html(no);

			var statusVerif = data.KODE_STATUS_VERIF;
			var statusVerifPj = data.KODE_STATUS_VERIF_PJ;
			var isSignedAtasanLangsung = data.IS_SIGNED_ATASAN_LANGSUNG;
			var saveMe = data.SAVEME;
			var statusBatal = data.STATUS_BATAL;

			if (statusVerif == '0') {
				$(row).css({backgroundColor: '#5BC0DE'});
				if(statusVerifPj == '1') {

					$(row).css({backgroundColor: '#E5EC8A'});
					if(isSignedAtasanLangsung == '1') {
						$(row).css({backgroundColor: '#F3B664'});
					}
				}
			} else if (statusVerif == '1') {
				$(row).css({backgroundColor: '#0FE09A'});

			} else {
				$(row).css({backgroundColor: '#BD362F'});
			}
		},
		initComplete: function (settings, json) {
			tblUsulanCutiInitialized = true;
		}
	}); // $tblUsulanCuti

	$(document).on('click', '#tblUsulanCuti button', function (e) {
		var currentProp = $(this);
		var currentTr = currentProp.closest('tr');
		var data = $tblUsulanCuti.row(currentTr).data();
		var kodeTrans = data.TR_ID;
		var statusBatal = data.STATUS_BATAL;
		var statusVerif = data.KODE_STATUS_VERIF;
		var statusVerifPj = data.KODE_STATUS_VERIF_PJ;
		var namaPegawai = data.NAMA_PEGAWAI;
		var tanggalMulai = data.TANGGAL_MULAI;
		var tanggalSelesai = data.TANGGAL_SELESAI;
		;

		if (currentProp.hasClass('btnCetakPdf')) {
			// tidak batal dan SUDAH diverifikasi
			// if (statusBatal == 'false' && statusVerifPj == '1') {
			if (statusBatal == 'false') {
				window.open('<?php echo site_url('sdm/trans_approval_cuti/printPdf'); ?>?trId=' + kodeTrans, "PrintWindow", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
			}

		} // end of btnCetakPDF
		else if (currentProp.hasClass('btnRegeneratePdfCuti')) {

			if (isUserSupervisorCuti) {
				$.ajax({
					url: '<?php echo site_url('sdm/trans_approval_cuti/regeneratePdfCuti'); ?>',
					type: 'post',
					dataType: 'json',
					data: {
					id_data: kodeTrans
					},
					beforeSend: function () {
						showLoadingNotification('Sedang meminta data. Mohon tunggu..');
					},
					success: function (response) {
						if (response.status) {
							toastr.success(response.msg);
						} else {
							toastr.error(response.msg);
						}
					},
					error: function () {
						bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
					},
					complete: function () {
						hideLoadingNotification();
					}
				});
			} else {
				toastr.warning("User tidak memiliki hak akses untuk menggunakan fitur ini.");
			}

		} 
		else if (currentProp.hasClass('btnVerifPj')) {
			// belum disetujui dan belum diverifikasi pj 
			if (statusVerif == '0' && statusVerifPj == '0') {
				// if (isGroupSupervisorCuti || loginAsSuperAdmin || isUserSupervisorCuti) {
				// 	$.ajax({
				// 		url: '<?php echo site_url('sdm/trans_approval_cuti/verifPj'); ?>',
				// 		type: 'post',
				// 		dataType: 'json',
				// 		data: {
				// 			trIdUsulanCuti: kodeTrans
				// 		},
				// 		beforeSend: function () {
				// 			showLoadingNotification('Sedang meminta data. Mohon tunggu..');
				// 		},
				// 		success: function (response) {
				// 			if (response.status) {
				// 				$tblUsulanCuti.ajax.reload(function () {
				// 				toastr.success(response.msg);
				// 				}, false); // reset paging false
				// 			} else {
				// 				toastr.error(response.msg);
				// 			}

				// 		},
				// 		error: function () {
				// 			bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
				// 		},
				// 		complete: function () {
				// 			hideLoadingNotification();
				// 		}
				// 	});
				// } else {
				// 	toastr.warning("User tidak memiliki hak akses untuk melakukan verif pengajuan cuti.");
				// }

				if (isGroupSupervisorCuti || loginAsSuperAdmin || isUserSupervisorCuti) {
					clearFields('mdlVerifPjUsulanCuti');
					resetValidationForm('frmVerifPjUsulanCuti');

					$('#mdlVerifPjUsulanCuti').modal('show');

					// set global var globalCurrentSelectedRow
					globalCurrentSelectedRow = currentTr;
				} else {
					toastr.warning("User tidak memiliki hak akses untuk melakukan verifikasi pengajuan cuti.");
				}

			}
		} // end of btnVerifPj
		else if (currentProp.hasClass('btnBatalVerifPj')) {
			// belum disetujui dan sudah verif pj
			if (statusVerifPj == '1' && statusVerif == '0') {
				bootbox.confirm("Apakah Anda yakin akan membatalkan verifikasi pengajuan cuti <b>" + namaPegawai + "</b> tanggal " + tanggalMulai + " s/d " + tanggalSelesai, function (confirm) {
				if (confirm) {
					if (isGroupSupervisorCuti || loginAsSuperAdmin || isUserSupervisorCuti) {
					$.ajax({
						url: '<?php echo site_url('sdm/trans_approval_cuti/batalVerifPj'); ?>',
						type: 'post',
						dataType: 'json',
						data: {
						trIdUsulanCuti: kodeTrans
						},
						beforeSend: function () {
							showLoadingNotification('Sedang meminta data. Mohon tunggu..');
						},
						success: function (response) {
							if (response.status) {
								$tblUsulanCuti.ajax.reload(function () {
								toastr.success(response.msg);
								}, false); // reset paging false
							} else {
								toastr.error(response.msg);
							}
						},
						error: function () {
							bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
						},
						complete: function () {
							hideLoadingNotification();
						}
					});
					} else {
						toastr.warning("User tidak memiliki hak akses untuk melakukan verif pengajuan cuti.");
					}
				}
				});
			} // end of if (statusVerifPj == '1')
		} // end of btnBatalVerifPj
		else if (currentProp.hasClass('btnSetuju')) {
			// tidak batal dan belum diverifikasi
			if (statusVerifPj == '1' && statusVerif == '0') {

				let approveCutiBersama = false;
				if(data.KODE_JENIS_CUTI == '<?php echo RSA_CUTI_BERSAMA; ?>') {
					if (isGroupSupervisorCuti || loginAsSuperAdmin) {
						approveCutiBersama = true;
					}

				}
				if (isUserSupervisorCuti || approveCutiBersama) {
					clearFields('frmSetujuUsulanCuti');
					resetValidationForm('frmSetujuUsulanCuti');

					$('#mdlSetujuUsulanCuti').modal('show');

					// set global var globalCurrentSelectedRow
					globalCurrentSelectedRow = currentTr;
				} else {
					toastr.warning("User tidak memiliki hak akses untuk melakukan persetujuan cuti.");
				}
			}
		} // end of btnSetuju                
		else if (currentProp.hasClass('btnBatalSetuju')) {

			let batalCutiBersama = false;
			if(data.KODE_JENIS_CUTI == '<?php echo RSA_CUTI_BERSAMA; ?>') {
				if (isGroupSupervisorCuti || loginAsSuperAdmin) {
					batalCutiBersama = true;
				}

			}
			// if (isUserSupervisorCuti || batalCutiBersama) {
				clearFields('frmBatalUsulanCuti');
				resetValidationForm('frmBatalUsulanCuti');

				$('#hiddenKodeTransBatal').val(kodeTrans);
				$('#trDetailBatalPerTanggal').hide();

				// load data tanggal batal
				showLoadingNotification('Sedang memproses form batal usulan cuti.');
				$tblDetailTanggalBatal.ajax.reload(function () {
					$('#mdlBatalUsulanCuti').modal('show');
					hideLoadingNotification();
				}, false); // reset paging false

			// } else {
			// 	toastr.warning("User tidak memiliki hak akses untuk membatalkan cuti.");
			// }
		} // end of btnBatalSetuju
		else if (currentProp.hasClass('btnViewLampiran')) {
			// tidak batal
			if (statusBatal == 'false') {
				window.open('<?php echo site_url('sdm/trans_approval_cuti/viewLampiranCuti'); ?>?trId=' + kodeTrans, "PrintWindow", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
			}
		} // end of btnBatalSetuju

		e.stopImmediatePropagation();
	});

	$('#btnCariUsulanCuti').on('click', function () {
		showLoadingNotification('Sedang memuat data. Mohon tunggu...');
		$tblUsulanCuti.ajax.reload(function (response) {
			hideLoadingNotification();
		});
	});

	$('input, textarea', '#frmFilterUsulanCuti').on('keypress', function (event) {
		if (event.keyCode == 13) {
			$('#btnCariUsulanCuti').click();
		}
		event.stopImmediatePropagation();
	});

	$('#selectSatkerCariDataRiwayatUsulanCuti').multiselect({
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
					$('#selectSatkerCariDataRiwayatUsulanCuti').multiselect('select', arrChkVal);
				}
			}
		}
	});

	$('#selectStatusVerifikasi').on('change', function () {
		var $this = $(this)
		;

		if ($this.val() == '1') {
			$('#inputKeteranganVerif').prop('disabled', true);
		} else {
			$('#inputKeteranganVerif').prop('disabled', false);
		}
	});

	$('#btnSubmitBatalUsulanCuti').on('click', function (event) {
		var $form = $('#frmBatalUsulanCuti')

			;
		if ($form.valid()) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_approval_cuti/batalApprovalCuti'); ?>',
				type: 'post',
				dataType: 'json',
				data: $form.serializeObject(),
				beforeSend: function () {
					showLoadingNotification('Sedang memproses permintaan batal usulan cuti.');
				},
				success: function (response) {
					if (response.status) {
						$tblUsulanCuti.ajax.reload(function () {
						toastr.success(response.msg);
						}, false); // reset paging false
					}

					$('#mdlBatalUsulanCuti').modal('hide');

					bootbox.alert(response.msg);

				},
				error: function () {
					bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
				},
				complete: function () {
					hideLoadingNotification();
				}
			});
		} else {
			return false;
		}

		event.stopImmediatePropagation();
	});

	$(document).on('click', '#btnSimpanCutiRow', function (event) {
		$.ajax({
			url: '<?php echo site_url('sdm/trans_approval_cuti/simpanCutiRow'); ?>',
			type: 'post',
			dataType: 'json',
			data: {
				dataCuti: $tblUsulanCuti.row(globalCurrentSelectedRow).data(),
				dataApproval: $('#frmSetujuUsulanCuti').serializeObject()

			},
			beforeSend: function () {
				showLoadingNotification('Sedang meminta data. Mohon tunggu..');
			},
			success: function (response) {
				if (response.status) {
				$tblUsulanCuti.ajax.reload(function () {
					toastr.success(response.msg);
				}, false); // reset paging false

				$('#mdlSetujuUsulanCuti').modal('hide');
				}

				bootbox.alert(response.msg);
			},
			error: function () {
				bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
			},
			complete: function () {
				hideLoadingNotification();
			}
		});

		event.stopImmediatePropagation();
	});

	$(document).on('click', '#btnSimpanVerifPj', function (event) {
		let dataCuti = $tblUsulanCuti.row(globalCurrentSelectedRow).data();

		// cuti tanpa e-sign
		if((arrCutiTanpaEsign.indexOf(dataCuti.KODE_JENIS_CUTI) > -1)) {
			ajaxSimpanVerifPj();
		} else {
			if((!dataCuti.IS_SIGNED || dataCuti.IS_SIGNED == '0') && $('#radStatusVerifPjYa').is(':checked')) {
				bootbox.confirm("Apakah Anda yakin memverifikasi cuti yang belum ditandatangani secara digital<br>oleh pemohon cuti?", function(result) {
					if(result) {
						ajaxSimpanVerifPj();
					}

					event.stopImmediatePropagation();
				});
			} else {
				ajaxSimpanVerifPj();
			}
		}

		event.stopImmediatePropagation();
	});

	function ajaxSimpanVerifPj() {
		$.ajax({
			url: '<?php echo site_url('sdm/trans_approval_cuti/verifPj'); ?>',
			type: 'post',
			dataType: 'json',
			data: {
				dataCuti: $tblUsulanCuti.row(globalCurrentSelectedRow).data(),
				dataVerif: $('#frmVerifPjUsulanCuti').serializeObject()

			},
			beforeSend: function () {
				showLoadingNotification('Sedang meminta data. Mohon tunggu..');
			},
			success: function (response) {
				if (response.status) {
				$tblUsulanCuti.ajax.reload(function () {
					toastr.success(response.msg);
				}, false); // reset paging false

				$('#mdlVerifPjUsulanCuti').modal('hide');
				}

				bootbox.alert(response.msg);
			},
			error: function () {
				bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
			},
			complete: function () {
				hideLoadingNotification();
			}
		});
	}


	$('#selectSatkerPersentaseCuti').multiselect({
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
			$('#selectSatkerPersentaseCuti').multiselect('select', arrChkVal);

			}
		}
		}
	});

	$(document).on('click', '#btnInfoPersentaseCuti', function () {
		$('#selectSatkerPersentaseCuti').multiselect('deselectAll', false);
		$('#selectSatkerPersentaseCuti').multiselect('updateButtonText');
		$tblPersentaseCuti.clear().draw();
		// var selectedSatkers = $('#selectSatkerCariDataRiwayatUsulanCuti option:selected').map(function(index, item){return item.value;});
		var selectedSatkers = [];
		$('#selectSatkerCariDataRiwayatUsulanCuti option:selected').each(function (index, item) {
		selectedSatkers.push($(item).prop('value'));
		});
		$('#selectSatkerPersentaseCuti').multiselect('select', selectedSatkers);
		//$('#selectSatkerPersentaseCuti').multiselect('refresh');

		$('#selectBulanPersentaseCuti').val($('#selectBulanCariDataRiwayatusulanCuti option:selected').val());
		$('#selectTahunPersentaseCuti').val($('#selectTahunCariDataRiwayatusulanCuti option:selected').val());

		$('#mdlInfoPersentaseCuti').modal('show');
	});

	$(document).on('click', '#btnResetSatkerPersentaseCuti', function () {
		$('#selectSatkerPersentaseCuti').multiselect('deselectAll', false);
		$('#selectSatkerPersentaseCuti').multiselect('updateButtonText');
	});

	$(document).on('click', '#btnTampilPersentaseCuti', function () {
		showLoadingNotification("Sedang memuat data. Mohon tunggu...");
		$tblPersentaseCuti.ajax.reload(function (response) {
			$tblPersentaseCuti.order([0, 'asc']).draw();
			hideLoadingNotification();
			if (!response.status) {
				bootbox.alert(response.msg);
		}
		});
	});

	$tblPersentaseCuti = $('#tblPersentaseCuti').DataTable({
		scrollY: "340px",
		scrollX: false,
		paging: false,
		//order: [[0, "asc"]],
		dom: 't',
		ajax: {
		url: '<?php echo site_url('sdm/trans_approval_cuti/loadDataPersentaseCuti'); ?>',
		type: 'post',
		dataType: 'json',
		data: function (data, settings) {
			var frm = $('#frmPersentaseCuti').serializeObject()
				, result = $.extend({}, frm, data);
			;
			return result;
		}
		},
		columns: [
			{data: "TANGGAL", title: "Tanggal", className: 'dt-center nowrap'},
			{data: "JML_PEGAWAI_CUTI", title: "Jml. Pegawai Cuti", className: 'dt-center nowrap'},
			{data: "JML_CUTI_TAHUNAN", title: "Cuti Tahunan", className: 'dt-center nowrap'},
			{data: "JML_CUTI_SAKIT", title: "Cuti Sakit", className: 'dt-center nowrap'},
			{data: "JML_CUTI_PENTING", title: "Cuti Alasan Penting", className: 'dt-center nowrap'},
			{data: "JML_CUTI_BERSAMA", title: "Cuti Bersama", className: 'dt-center nowrap'},
			{data: "JML_CUTI_BESAR", title: "Cuti Besar", className: 'dt-center nowrap'},
			{data: "JML_CUTI_MELAHIRKAN", title: "Cuti Melahirkan", className: 'dt-center nowrap'},
			{data: "PERSENTASE_PEGAWAI_CUTI", title: "% Pegawai Cuti", className: 'dt-center nowrap'}
		],
		rowCallback: function (row, data, index) {
		//var no = index + 1;

		//$(row).find('td:eq(0)').html(no);
		}
	});

	$('#mdlInfoPersentaseCuti').on('shown', function () {
		$tblPersentaseCuti.columns.adjust();
	});

	$(document).on('change', '#chkAllSetuju', function() {
		let $this = $(this);
		let isChecked = $this.is(':checked');

		$(document).find('#tblUsulanCuti input:checkbox:enabled.chkSetuju').each(function(i, elm) {
			$(elm).prop('checked', isChecked);
		});
	});

	$(document).on('click', '#btnSimpanAllSetuju', function() {
		let dataCuti = [];

		$('.chkSetuju:enabled:checked').each(function(i, elm) {
			let $currentTr = $(elm).closest('tr');

			dataCuti.push($tblUsulanCuti.row($currentTr).data());
		});

		if(dataCuti.length <= 0) {
			bootbox.alert("Tidak ada data yang dipilih untuk disetujui. Silakan pilih data pada daftar usulan cuti");
			return false;
		}

		bootbox.confirm("Anda yakin akan menyetujui semua cuti yang telah dipilih/dicentang (" + dataCuti.length + " data)?", function(confirm) {
			if(confirm) {
				simpanCutiBatchSequential(dataCuti);
			}
		})

		event.stopImmediatePropagation();
	});


	$(document).on('change', '.chkSetuju:enabled', function() {
		let tmpStatus = null;
		$('.chkSetuju:enabled').each(function(i, elm) {
			tmpStatus = $(elm).is(':checked');

			if(!tmpStatus) {
				return false;
			}
		});

		if(typeof tmpStatus !== 'null') {
			$('#chkAllSetuju').prop('checked', tmpStatus);
		} else {
			$('#chkAllSetuju').prop('checked', false);
		}
	});

	$('#chkBatalPerTanggal').on('change', function() {
		let $this = $(this);
		if($this.is(':checked')) {
			$('#trDetailBatalPerTanggal').show();
		} else {
			$('#trDetailBatalPerTanggal').hide();
			$('#tblDetailTanggalBatal').find('input:checkbox').each(function(i, val) {
				$(val).prop('checked', false);
			});
		}
	});

	let tblDetailTanggalBatalInitialized = false;
	$tblDetailTanggalBatal = $('#tblDetailTanggalBatal').DataTable({
		scrollY: 250,
		scrollCollapse: true,		
		scrollX: false,
		paging: false,
		ordering: false,
		//order: [[0, "asc"]],
		dom: 't',
		ajax: {
			url: '<?php echo site_url('sdm/trans_approval_cuti/loadTanggalCutiById'); ?>',
			type: 'post',
			dataType: 'json',
			data: function (data, settings) {
				// to prevent to be executed on document ready
				if (tblDetailTanggalBatalInitialized) {
					let frm = $('#frmBatalUsulanCuti').serializeObject()
						, result = $.extend({}, frm, data);
					;
					return result;
				}
			}
		},
		columns: [
			{
				data: null,
				title: "Silakan Pilih tanggal yang ingin dibatalkan:",
				className: 'dt-left nowrap',
				orderable: false,
				render: function (data, type, row, meta) {
					let html = '<label style="margin-top: 5px; margin-left: 12px;"><input type="checkbox" name="idDetTransTanggalBatal[]" value="' + data.TR_ID_DET_CUTI + '">&nbsp;' + data.TGL_CUTI + '</label>';
					return html;
				}
			}
		],
		initComplete: function (settings, json) {
			tblDetailTanggalBatalInitialized = true;
		}
	}); // $tblDetailTanggalBatal

	<?php if($isUserSupervisorCuti): ?>
	$('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
		var target = $(e.target).attr("href"); // Mendapatkan href dari tab yang ditampilkan

		if (target === '#sinkronCuti') {
			if(typeof mSinkronCuti.dataTable !== 'undefined') {
				mSinkronCuti.dataTable.columns.adjust().draw();
			}
		}
		if (target === '#sinkronCutiExcel') {
			if(typeof mSinkronCutiExcel.dataTable !== 'undefined') {
				mSinkronCutiExcel.dataTable.columns.adjust().draw();
			}
		}
	});
	<?php endif; ?>

}); // end of document ready


$(document).ready(function() {
	function getQueryParam(param) {
		let urlParams = new URLSearchParams(window.location.search);
		return urlParams.get(param);
	}

	let tab = getQueryParam('tab');

	if (tab == 'trans_sinkron_cuti') {
		$('.nav-tabs a[href="#sinkronCuti"]').tab('show');
		// Remove the 'tab' query parameter from the URL
		let url = new URL(window.location.href);
		url.searchParams.delete('tab');
		window.history.replaceState({}, document.title, url.toString());
	}
});

function simpanCutiBatchSequential(data, counter) {
	if(typeof counter === 'undefined') {
		counter = 0;
		showLoadingNotification('Sedang memproses data. Mohon tunggu.. ');
		$('div#loading #loading-notif').after('<span id="percentInfo" class="label label-important">0%</span>');
	}

	let currentNumData = counter+1;
	let dataLength = data.length;
	let dataCuti = data[counter];

	$.ajax({
		url: '<?php echo site_url('sdm/trans_approval_cuti/simpanCutiRow'); ?>',
		type: 'post',
		dataType: 'json',
		data: {
			dataCuti: dataCuti,
			dataApproval: {statusSetuju: '1', keteranganStatusSetuju: 'approved by batch'}
		},
		beforeSend: function () {
		},
		success: function (response) {
			counter++;

			if(counter < dataLength) {
				simpanCutiBatchSequential(data, counter);
			}				
			
			// run this at the end of recursion data
			if(counter >= dataLength) {
				$tblUsulanCuti.ajax.reload(function () {
					$('#chkAllSetuju').prop('checked', false);
				}, false); // reset paging false
				
				bootbox.alert(response.msg, function() {
					$('#chkAllSetuju').prop('checked', false);

					hideLoadingNotification();
					$('#percentInfo').remove();
				});
			}
		},
		error: function () {
			bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");

			hideLoadingNotification();
			$('#percentInfo').remove();
		},
		complete: function () {
			let percent = Math.round((currentNumData/dataLength) * 100);
			$('#percentInfo').text(percent + "% (" + currentNumData + ' dari ' + dataLength + ')');
		}
	});
}

</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<?php $this->load->view('sdm/view_general'); ?>