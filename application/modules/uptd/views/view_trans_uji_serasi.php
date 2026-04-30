<style>
    .uppercase {
        text-transform: uppercase;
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
    /**********************
     * Styles for DataTable
     **********************/
    .ui-widget-header {
        font-weight: normal;
    }
    table.dataTable tr.odd td.sorting_1,
    table.dataTable tr.even td.sorting_1{
        background-color: inherit;
    }
    table.dataTable tr {
        cursor: pointer;
    }
    table.dataTable tr.odd {
        background-color: #eeeeee;
    }
    div.header_caption {
        text-align: center;
        font-weight: bold;
        padding: 0 5px;
        height: 30px;
        line-height: 30px;
        border-width: 0 0 1px 0;
        border-style: solid;
    }
    .dataTables_length select{
        width: 49px;
    }
    .dataTables_wrapper th {
        background-color: #f6f6f6;
        text-align: center;
    }
    .dataTable thead th {
        vertical-align: middle;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current, .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        color: #333333 !important;
        border: 1px solid #cacaca;
        background-color: white;
    }
    table.dataTable td.col-center {
        text-align: center;
    }
    table.dataTable td.col-right {
        text-align: right;
    }
    table.dataTable tr.selectedRow {
        background-color: #0088CC;
    }

    table.DTFC_Cloned thead th, table.dataTable.no-footer {
        border-bottom: none;
    }

    table.dataTable thead th {
        border-bottom: none; 
    }    
    /*****END OF DATATABLE\'S STYLE***/

    .modal-medium-width{
        width: 920px !important;
        /* must be half of the width */
        margin-left: -451px;
    }

    .input-prepend .left-col {
        width: 120px;
        margin-bottom: 2px;
        text-align: left;
    }
    .input-prepend .checkbox {
        margin-top: 5px;
        margin-right: 7px;
        margin-left: 5px;
    }
    .input-prepend i.icon-calendar {
        margin-top: -1px;
    }
    .add-on-textarea-body {
        height: 33px;
        resize: none;
    }
    .input-prepend .add-on-textarea {
        height: 33px;
    }
    .after-fluid-area {
        margin-top: -7px;
    }
    .input-prepend .right-col {
        width: 70px;
        margin-bottom: 2px;
        text-align: left;
    }
    input[type="checkbox"].cls-cb-status-grade{
        margin-top: 4px;
    }
    .nowrap {
        white-space: nowrap;
    }
    .info-sampel-container {
        display: inline-block;
        white-space: nowrap;
    }
    form.form-inline {
        margin-bottom: 0px;
    }
    label.label-inline {
        display: inline;
    }
    .DTFC_LeftBodyLiner {
        display: inline;
    }
    .DTFC_LeftBodyLiner td {
        vertical-align: middle;
    }
	textarea.txtKeterangan {
		resize: none;

	}
	.infoSampel {
		margin-top: 4px;
		font-weight: bold;
	}
	.blinker.blinker-warning {
		animation-duration: 1.5s;
		-webkit-animation-duration: 1.5s;
	}
</style>

<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;">UPTD - TRANSAKSI UJI PRA TRANSFUSI</span>
</div>
<div class="row-fluid">
    <div class="btn-group">
        <button type="button" id="btnCariPasien" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Cari <i>W.O.</i></button>
        <button type="button" id="btnCariLembarKerja" class="btn btn-primary"><i class="fa fa-lg fa-list-alt"></i> Cari Lembar Kerja</button>
    </div>
</div>
<div class="row-fluid well">
    <form id="frmInfoDataPasien" class="form-inline">
        <hr>
        <div class="row-fluid">
            <div class="span7">
				<h4>Info Lembar Kerja</h4>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputInfoNoCrossMatch">Nomor Lembar Kerja</label>
                    </span>
                    <input id="inputInfoNoCrossMatch" type="text" name="noCrossMatch" class="input-large" readonly>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputInfoNoSampel">No. Sampel</label>
                    </span>
                    <input id="inputInfoNoSampel" type="text" name="noSampel" class="input-large" readonly>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputInfoNoWoOrder">No. <i>Work Order</i></label>
                    </span>
                    <input id="inputInfoNoPermintaanKomponen" type="text" name="noPermintaanKomponen" class="inputlarge" readonly>
                </div>
            </div>
			<div class="span5">
				<div id="containerInfoReaksi" class="alert alert-block alert-success hide">
					<h4 class="alert-heading">Info Reaksi Transfusi</h4>
					<p id="teksInfoReaksi" style="margin-top: 10px;">Tidak ada reaksi</p>
				</div>
				<div id="containerInfoCitoTanpaCrossmatch" class="alert alert-block alert-danger hide">
					<h4 class="alert-heading blinker blinker-warning"><i class="fa fa-lg fa-warning"></i> <i>Cito</i> Tanpa <i>Crossmatch</i></h4>
				</div>
			</div>
        </div>
        <hr>
        <div class="row-fluid">
			<div class="span7">
				<h4>Info Data Pasien</h4>
				<div class="row-fluid">
					<div class="span7">
						<input type="hidden" id="idWo" name="idWo">
						<input type="hidden" id="idWoSampel" name="idWoSampel">
						<input type="hidden" id="tkpasId" name="tkpasId">
						<input type="hidden" id="trIdCrossMatch" name="trIdCrossMatch">
						<input type="hidden" id="idPenerimaDarah" name="idPenerimaDarah">
						<input type="hidden" id="aksi" name="aksi">
                        <input type="hidden" id="id_infosubPoliklinikNama" name="infosubPoliklinikNama">
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="inputInfoNoRm">Nomor RM</label>
							</span>
							<input id="inputInfoNoRm" type="text" name="noRm" class="input-small" readonly>
						</div>
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="inputInfoNoReg">Nomor Registrasi</label>
							</span>
							<input id="inputInfoNoReg" type="text" name="noReg" readonly>
						</div>				
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="inputInfoNama">Nama Pasien</label>
							</span>
							<input id="inputInfoNama" type="text" name="nama" readonly>
						</div>
						<div class="row-fluid">
							<div class="span7">
								<div class="input-prepend">
									<span class="add-on left-col">
										<label for="inputInfoTanggalLahir">Tanggal Lahir</label>
									</span>
									<input type="text" id="inputInfoTanggalLahir" class="input-date" type="text" name="infoTanggalLahir" readonly>
                                    <input type="hidden" id="inputInfoTempatLahir" type="text" name="infoTempatLahir" readonly>
								</div>
							</div>
							<div class="span5">
								<div class="input-prepend">
									<span class="add-on">
										<label for="inputInfoUmur">Umur</label>
									</span>
									<input id="inputInfoUmur" type="text" name="infoUmur" class="input-date" readonly>
								</div>
							</div>
						</div>
					</div>
					<div class="span5">
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="inputInfoGolDarah">Gol. Darah</label>
							</span>
							<input id="inputInfoGolDarahKode" type="hidden" name="golDarahKode" class="input-small" readonly>
							<input id="inputInfoGolDarah" type="text" name="golDarah" class="input-small" readonly>
						</div>
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="inputInfoRhesus"><i>Rhesus</i></label>
							</span>
							<input id="inputInfoRhesus" type="text" name="rhesus" class="input-small" readonly>
                            <input type="hidden" id="id_rhesus" name="rhesus_kode">
						</div>
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="inputInfoStatusWoNama">Status <i>Work Order</i></label>
							</span>
							<input id="inputInfoStatusWoNama" type="text" name="statusWoNama" class="input-small" readonly>
						</div>
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="inputInfoStatusDistribusi">Status Distribusi</label>
							</span>
							<input id="inputInfoStatusDistribusi" type="text" name="statusDistribusi" class="input-small" readonly>
						</div>
					</div>
				</div>
			</div>
			<div class="span5">
				<h4>Info Permintaan Komponen Darah</h4>
				<?php $this->load->view('uptd/view_tbl_info_permintaan_darah'); ?>
			</div>
        </div>
    </form>
</div>

<ul class="nav nav-tabs nav-well">
    <li class="active"><a id="lnkUjiGolonganDarah" href="#tabUjiGolonganDarah" data-toggle="tab">Golongan Darah</a></li>
    <li><a id="lnkUjiSerasi" href="#tabUjiSerasi" data-toggle="tab">Uji Cocok Serasi</a></li>
</ul>

<div class="row-fluid well" style="margin-bottom: 20px;">
    <div class="tab-content">
        <div class="tab-pane active" id="tabUjiGolonganDarah">
            <div class="row-fluid">
                <div class="row-fluid">
                    <div class="row-fluid wrapper-judul">
                        <div class="span8">
                            <h4 class="judul">PEMERIKSAAN GOLONGAN DARAH</h4>
                        </div>
                        <div class="span4">
                            <div class="btn-group right" style="margin-top: 6px; ">
                                <button type="button" id="btnTambahKantongUjiGolDarah" class="btn btn-success" disabled><i class="fa fa-lg fa-plus"></i> Tambah Kantong</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row-fluid">
                    <form id="frmUjiGolDarah">
                        <div style="position: relative">
                            <div class="header_caption ui-widget-header ui-corner-top"></div>
                            <div id="tblLoadingAnimationUjiGolonganDarah" class="small-spinner" style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
                        </div>
                        <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
                            <table id="tblUjiGolonganDarah" class="table table-bordered">
                                <thead id="theadUjiGolonganDarah">
                                </thead>
                                <tbody id="tbdUjiGolonganDarah"></tbody>
                            </table>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div id="tabUjiSerasi" class="tab-pane">
            <div class="row-fluid">
                <div class="row-fluid">
                    <div class="row-fluid wrapper-judul">
                        <div class="span8">
                            <h4 class="judul">UJI COCOK SERASI</h4>
                        </div>
                        <div class="span4">
                            <!--
							<div class="btn-group right" style="margin-top: 6px; ">
                                <button type="button" id="btnTambahKantongUjiSerasi" class="btn btn-success" disabled><i class="fa fa-lg fa-plus"></i> Tambah Kantong</button>
                            </div>
							-->
                        </div>
                    </div>
                </div>
                <div class="row-fluid">
                    <form id="frmUjiSerasi">
                        <div style="position: relative">
                            <div class="header_caption ui-widget-header ui-corner-top"></div>
                            <div id="tblLoadingAnimationDaftarKunjunganDonor" class="small-spinner" style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
                        </div>
                        <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
                            <table id="tblUjiSerasi" class="table table-bordered">
                                <thead id="theadUjiSerasi">
                                </thead>
                                <tbody id="tbdUjiSerasi"></tbody>
                            </table>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div id="containerKeteranganPengujian" class="row-fluid">
		<div class="span9">
			<form id="frmPetugasUji" class="form-inline">
				<div class="input-prepend">
					<span class="add-on">
						<label for="inputPetugasPemeriksa">Petugas Pemeriksa</label>
					</span>
					<input id="hiddenPetugasPemeriksaKode" type="hidden" name="petugasPemeriksaKode">
					<input id="inputPetugasPemeriksa" type="text" name="petugasPemeriksa" class="input-medium" readonly>
				</div>
				<div class="input-prepend">
					<span class="add-on">
						<label for="selectPengecek">Dicek Oleh</label>
					</span>
					<?php dropdownPegawaiUptd('id="selectPengecek" name="pengecek" class="input-medium"'); ?>
				</div>
				<div class="input-prepend">
					<span class="add-on">
						<label for="selectPenanggungJawab">Penanggung Jawab</label>
					</span>
					<?php dropdownDokterUptd('id="selectPenanggungJawab" name="penanggungJawab" class="input-medium" required'); ?>
				</div>
				|
				<input id="cbVerifWorkSheet" type="checkbox" name="verifWorkSheet" class="input-medium">
				<div class="input-append">
					<span class="add-on">
						<label for="cbVerifWorkSheet"><i class="fa fa-lg fa-star-o"></i> Verif</label>
					</span>
				</div>
			</form>
		</div>
		<div class="span3">
			<div class="btn-group right">
                <button type="button" id="btnCetakLabelUjiSerasi" class="btn btn-info"><i class="fa fa-lg fa-print"></i> Cetak</button>
				<button type="button" id="btnResetUjiGolDarah" class="btn btn-danger"><i class="fa fa-lg fa-undo"></i> Reset</button>
				<button type="button" id="btnSimpanUjiGolDarah" class="btn btn-success"><i class="fa fa-lg fa-save"></i> Simpan</button>
			</div>        
		</div>
    </div>
</div>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false" data-default-loading-modal="">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="loading-notif" class="label label-important">Sedang memproses data. Mohon tunggu.</span>
    </div>
</div>
<div id="mdlCetakHasilUjiSerasi" class="modal hide fade modal-medium-width" tabindex="-1" role="dialog" aria-labelledby="mdlCetakHasilUjiSerasiLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlCetakHasilUjiSerasiLabel">Cetak Data <i>Uji Serasi</i></h3>
    </div>
    <div class="modal-body">
        <h4>Sample mana yang akan anda cetak?  <input id="idCetakLabelUjiSemua" type="checkbox" class="input-medium" value='1'> Pilih Semua</h4>       
        <div class="row-fluid well">
            <div class="row-fluid" >
                <form id="frmCetakPasienUjiSerasi" class="form-inline"></form>
            </div>
        </div>
        
    </div>
    <div class="modal-footer">
        <div id="containerBtnAksiCetakPasienUjiSerasi">
            <button id="btnBatalCetakPasienUjiSerasi" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
            <button id="btnCetakUjiSerasiViaModal" class="btn btn-success" data-dismiss="modal" aria-hidden="true">Cetak</button>
        </div>
    </div>
</div> <!--END OF MODAL-->

<?php $this->load->view('uptd/view_modal_cari_pasien_uji_serasi'); ?>
<?php $this->load->view('uptd/view_modal_cari_lembar_kerja_uji_serasi'); ?>
<?php $this->load->view('uptd/view_notif_cito_tanpa_crossmatch'); ?>


<script type="text/javascript">
	var $tblUjiGolonganDarah = null;
	var $tblUjiSerasi = null;
	var $tblInfoWorkOrder = null;
    var $dataPasienTemp = new Array();
    var $dataCetaklabelTemp = new Array();
	let gradeUjiSerasiTanpaCrossmatch = '07';

	$(document).ready(function () {

		toastr.options = {
			"closeButton": false,
			"debug": false,
			"newestOnTop": false,
			"progressBar": false,
			"positionClass": "toast-bottom-full-width",
			"preventDuplicates": false,
			"onclick": null,
			"showDuration": "300",
			"hideDuration": "1000",
			"timeOut": "5000",
			"extendedTimeOut": "1000",
			"showEasing": "swing",
			"hideEasing": "linear",
			"showMethod": "fadeIn",
			"hideMethod": "fadeOut"
		};

		var arrUserData = <?php echo $userData; ?>;
		var kodePegawaiUser = arrUserData.kodePegawai;
		var namaLengkapUser = arrUserData.namaLengkap;
		var arrHeaderUjiGolonganDarah = <?php echo $arrHeaderUjiGolonganDarah; ?>;
		var arrHeaderUjiSerasi = <?php echo $arrHeaderUjiSerasi; ?>;
		var arrGradeUjiGolDarah = <?php echo $arrGradeUjiGolDarah; ?>;
		var arrGradeUjiSerasi = <?php echo $arrGradeUjiSerasi; ?>;
		var arrDeleteUjiGolDarah = [];
		var arrDeleteUjiSerasi = [];

		// set header to the table
		var strTheadUjiGolonganDarah = buildStrHeader(arrHeaderUjiGolonganDarah);
		$('#theadUjiGolonganDarah').html(strTheadUjiGolonganDarah);

		var strTheadUjiSerasi = buildStrHeaderUjiSerasi(arrHeaderUjiSerasi);
		$('#theadUjiSerasi').html(strTheadUjiSerasi);

		/*
		 * TAB TRANS UJI GOLONGAN DARAH
		 */
		function buildStrHeader(arrHeader) {
			var strHeaderRow1 = '';
			var strHeaderRow2 = '';
			var strHeaderRow3 = '';

			strHeaderRow1 += '<th rowspan="3"><i>Barcode</i> Sampel Darah</th>';
			strHeaderRow1 += '<th rowspan="3">Jenis Komponen Darah</th>';

			$.each(arrHeader, function (i, row) {
				var numOfChild = row.child.length;
				var colspan = numOfChild;

				var strColspan = '';
				if (colspan > 1) {
					strColspan = ' colspan="' + colspan + '"';
				}
				strHeaderRow1 += '<th' + strColspan + '>' + row.namaKategori + '</th>';

				var index = 0;
				while (index < numOfChild) {

					strHeaderRow2 += '<th>' + row.child[index].namaUjiSampel1 + '</th>';
					strHeaderRow3 += '<th>' + row.child[index].namaUjiSampel2 + '</th>';

					index++;
				}

			});

			strHeaderRow1 += '<th rowspan="3">Baca Hasil</th>';
			strHeaderRow1 += '<th rowspan="3">Kesimpulan Gol. Darah</th>';
			strHeaderRow1 += '<th rowspan="3">Kesimpulan Rhesus</th>';
			//strHeaderRow1 += '<th rowspan="3">Kesimpulan Hasil</th>';

			return '<tr>' + strHeaderRow1 + '</tr><tr>' + strHeaderRow2 + '</tr>' + '<tr>' + strHeaderRow3 + '</tr>';
		}

		function generateColDefs(arrHeader) {
			var colDefs = [];

			var objFirstCol = generateFirstColSetting('fieldSampelKantong');
			colDefs.push(objFirstCol);

			var objJenisDarahCol = generateJenisDarahColSetting('fieldJenisDarahNama');
			colDefs.push(objJenisDarahCol);

			$.each(arrHeader, function (i, row) {
				var numOfChild = row.child.length;
				var index = 0;
				while (index < numOfChild) {

					var colName = 'ujiSample_' + row.kodeKategori + '_' + row.child[index].kodeUjiSampel;
					var objUjiSampel1 = generateColSetting(colName);
					colDefs.push(objUjiSampel1);

					index++;
				}
			});

			var objResumeCol = generateResumeColSetting('fieldHasilUjiGolDarah');
			colDefs.push(objResumeCol);

			var objFinalGolDarahCol = generateFinalGolDarahColSetting('fieldKesimpulanGolDarah');
			colDefs.push(objFinalGolDarahCol);

			var objFinalRhesusCol = generateFinalRhesusColSetting('fieldKesimpulanRhesus');
			colDefs.push(objFinalRhesusCol);

			//var objFinalHasilCol = generateFinalHasilColSetting('fieldKesimpulanHasil');
			//colDefs.push(objFinalHasilCol);

			return colDefs;
		} // end of generate colDefs

		function generateFirstColSetting(colName) {

			var obj = {
				data: null,
				name: colName,
				className: 'nowrap',
				render: function (data, type, full, meta) {

					var html = '';
					var readonly = '';
					var noSampel = '';
					var noFisik = '';
					var parentTrId = '';
					var detTrId = '';

					if (data.fieldSampelKantong) {
						noSampel = data.fieldSampelKantong;
					}
					if (data.fieldNoFisikKantongDarah) {
						noFisik = data.fieldNoFisikKantongDarah;
					}
					if (data.fieldDetTrIdSampelKantong) {
						detTrId = data.fieldDetTrIdSampelKantong;
					}

					if (data.fieldParentTrIdUjiGolDarah) {
						parentTrId = data.fieldParentTrIdUjiGolDarah;
					}

					html += '<input type="hidden" name="fieldParentTrIdUjiGolDarah[]" value="' + parentTrId + '">';
					html += '<input type="hidden" name="fieldDetTrIdSampelKantong[]" class="input-small" value="' + detTrId + '">';
					html += '<input type="text" name="' + colName + '[]" class="input-small inputNoSampel" value="' + noSampel + '" ' + readonly + '>';

					if(noFisik) {
						html += '<p class="infoSampel">No. Kantong: '+ noFisik + '</p>';
					}
					return html;
				}
			};

			return obj;
		}

		function generateJenisDarahColSetting(colName) {

			var obj = {
				data: colName,
				name: colName,
				className: 'col-center'
			};

			return obj;
		}

		function generateColSetting(colName) {

			var obj = {
				data: null,
				name: colName,
				className: 'col-center nowrap',
				render: function (data, type, full, meta) {

					var splitName = colName.split('_');
					var strDetTrId = 'detTrIdTblUji_' + splitName[1] + '_' + splitName[2];
					var strStatusBaca = 'statusBaca_' + splitName[1] + '_' + splitName[2];
					var strRefGrade = 'refGrade_' + splitName[1] + '_' + splitName[2];

					var detTrId = data[strDetTrId];
					var statusBaca = data[strStatusBaca];
					var refGrade = data[strRefGrade];

					var html = '';
					var checked = '';
					if (statusBaca == '1') {
						checked = 'checked';
					}

					html += '<label class="checkbox">';
					html += '<input type="hidden" name="fieldDetTrIdTblUji[][' + colName + ']" value="' + detTrId + '">';
					html += '<input type="hidden" name="fieldStatusGrade[][' + colName + ']" value="0">';
					html += '<input type="checkbox" class="cbStatusGradeUjiGolDarah cls-cb-status-grade" name="fieldStatusGrade[][' + colName + ']" value="1" ' + checked + '>';
					html += '<select class="selectGradeUjiGolDarah input-small" name="fieldSelectGrade[][' + colName + ']">';
					html += jsonToOptions(arrGradeUjiGolDarah, refGrade);
					html += '</select>';
					html += '</label>';
					return html;
				}
			};

			return obj;
		}

		function generateResumeColSetting(colName) {

			var obj = {
				data: null,
				name: colName,
				className: 'col-center nowrap',
				render: function (data, type, full, meta) {

					var html = '';
					var checked = '';
					var detTrId = '';

					if (data.fieldHasilUjiGolDarah == '1') {
						checked = 'checked';
					}
					if (data.fieldDetTrIdHasilUjiGolDarah) {
						detTrId = data.fieldDetTrIdHasilUjiGolDarah;
					}

					html += '<input type="hidden" name="fieldDetTrIdHasilUjiGolDarah[]" value="' + detTrId + '">';
					html += '<input type="hidden" name="' + colName + '[]" value="0">';
					html += '<input type="checkbox" class="cbResumeGradeUjiGolDarah" name="' + colName + '[]" value="1"' + checked + '>';
					return html;
				}
			};

			return obj;
		}

		function generateFinalGolDarahColSetting(colName) {

			var obj = {
				data: null,
				name: colName,
				className: 'col-center nowrap',
				render: function (data, type, full, meta) {

					var html = '';

					html += '<select class="selectKesimpulanGolDarah input-small" name="' + colName + '[]" required>';
					html += jsonToOptions(<?php jsonGolonganDarah(TRUE); ?>, data.kesimpulanGolDarahKode);
					html += '</select>';
					return html;
				}
			};

			return obj;
		}

		function generateFinalRhesusColSetting(colName) {

			var obj = {
				data: null,
				name: colName,
				className: 'col-center nowrap',
				render: function (data, type, full, meta) {

					var html = '';
					var checkedPositif = '';
					var checkedNegatif = '';

					if (data.kesimpulanRhesusKode == '2') {
						checkedNegatif = 'checked';
					} else if (data.kesimpulanRhesusKode == '1') {
						checkedPositif = 'checked';
					}

					html += '<label class="label-inline">';
					html += '<input type="radio" class="radioKesimpulanRhesus cls-cb-status-grade" name="' + colName + '[]" value="1" ' + checkedPositif + '> Positif';
					html += '</label>';
					html += '&nbsp';
					html += '<label class="label-inline">';
					html += '<input type="radio" class="radioKesimpulanRhesus cls-cb-status-grade" name="' + colName + '[]" value="2" ' + checkedNegatif + '> Negatif';
					html += '</label>';
					return html;
				}
			};

			return obj;
		}


		// $.getScript('<?php //echo base_url() ?>assets/js/dataTables.fixedColumns.min.js').done(function (script, textStatus) {
		if (arrHeaderUjiGolonganDarah.length) {
			$tblUjiGolonganDarah = $('#tblUjiGolonganDarah').DataTable({
				scrollY: "300px",
				scrollX: true,
				autoWidth: false,
				//scrollCollapse: true,
				paging: false,
				ordering: false,
				/*fixedColumns: {
				 leftColumns: 1
				 },*/
				dom: 't',
				/*ajax: {
				 url: '',
				 type: 'post',
				 data: function () {
				 return $('#frmFilter').serializeObject();
				 }
				 },*/
				columns: generateColDefs(arrHeaderUjiGolonganDarah),
				rowCallback: function (row, data, index) {
					var no = index + 1;
					var $currentRow = $(row);
					
					var isExistDistribusi = false;
					var getTblData = $tblUjiGolonganDarah.data();
					if(getTblData.length) {
						$.each(getTblData, function(i, val) {
							if(val.isDistribusi == '1') {
								isExistDistribusi = true;
							}
						});
					}
					
					$currentRow.find('input, select, textarea').each(function (i, val) {
						var elmName = $(val).prop('name');
						var str = elmName.replace(/\[\d*?\]/g, '[' + index + ']');

						$(val).prop('name', str);
						
						if(data.isDistribusi && data.isDistribusi == '1') {
							$(val).prop('disabled', true);
						} else {
							$(val).removeAttr('disabled');
						}
						
						if(index == 0) {
							if(isExistDistribusi) {
								$(val).prop('disabled', true);
							}
						}

					});
					//$(row).find('td:eq(0)').html(no);

					$currentRow.find('input.inputNoSampel').each(function (i, val) {
						if (index != 0) {
							var btn = '<button type="button" class="btn btn-danger btnHapusBarisUjiGolDarah"><i class="fa fa-lg fa-times"></i></button>';

							if ($(val).next('.btnHapusBarisUjiGolDarah').length == 0) {
								if(!data.isDistribusi || (data.isDistribusi && data.isDistribusi == '0')) {
									$(val).after(btn);
								}
							}
							$(val).prop('readonly', false);
						} else {
							$(val).prop('readonly', true);
						}
					});
				}
			});

			$tblUjiGolonganDarah.columns.adjust();
		}

		if (arrHeaderUjiSerasi.length) {
			$tblUjiSerasi = $('#tblUjiSerasi').DataTable({
				scrollY: "300px",
				scrollX: true,
				autoWidth: false,
				//scrollCollapse: true,
				paging: false,
				ordering: false,
				dom: 't',
				columns: generateColDefsUjiSerasi(arrHeaderUjiSerasi),
				rowCallback: function (row, data, index) {
					var no = index + 1;
					var $currentRow = $(row);
					
					var isExistDistribusi = false;
					var getTblData = $tblUjiGolonganDarah.data();
					if(getTblData.length) {
						$.each(getTblData, function(i, val) {
							if(val.isDistribusi == '1') {
								isExistDistribusi = true;
							}
						});
					}

					$currentRow.find('input, select, textarea').each(function (i, val) {
						var elmName = $(val).prop('name');

						var str = elmName.replace(/\[\d*?\]/g, '[' + index + ']');

						$(val).prop('name', str);
						
						if(data.isDistribusi && data.isDistribusi == '1') {
							$(val).prop('disabled', true);
						} else {
							$(val).removeAttr('disabled');
						}
						
						if(index == 0) {
							if(isExistDistribusi) {
								$(val).prop('disabled', true);
							}
						}						

					});

					//$(row).find('td:eq(0)').html(no);

					$currentRow.find('input.inputNoSampel').each(function (i, val) {
						var btn = '<button type="button" class="btn btn-danger btnHapusBarisUjiSerasi"><i class="fa fa-lg fa-times"></i></button>';

						if ($(val).next('.btnHapusBarisUjiSerasi').length == 0) {
							if(!data.isDistribusi || (data.isDistribusi && data.isDistribusi == '0')) {							
								$(val).after(btn);
							}
						}
					});

					var tmpChkKesimpulanInkubasi = true;
					var tmpChkKesimpulanCentrifuge = true;
					var tmpChkKesimpulanReaksi = true;
					
					var getTblData = $tblUjiSerasi.data();
					if(getTblData.length) {
						$.each(getTblData, function(i, val) {
							if(typeof val.kesimpulanInkubasi === 'undefined' || (typeof val.kesimpulanInkubasi !== 'undefined' && val.kesimpulanInkubasi == '0')) {
								tmpChkKesimpulanInkubasi = false;
								return false;
							}
						});
						
						$.each(getTblData, function(i, val) {
							if(typeof val.kesimpulanCentrifuge === 'undefined' || (typeof val.kesimpulanCentrifuge !== 'undefined' && val.kesimpulanCentrifuge == '0')) {
								tmpChkKesimpulanCentrifuge = false;
								return false;
							}
						});
						$.each(getTblData, function(i, val) {
							if(typeof val.kesimpulanReaksi === 'undefined' || (typeof val.kesimpulanReaksi !== 'undefined' && val.kesimpulanReaksi == '0')) {
								tmpChkKesimpulanReaksi = false;
								return false;
							}
						});
					} else {
						tmpChkKesimpulanInkubasi = false;
						tmpChkKesimpulanCentrifuge = false;
						tmpChkKesimpulanReaksi = false;
					}

					$('#cbKesimpulanInkubasiCheckAll').prop('checked', tmpChkKesimpulanInkubasi);
					$('#cbKesimpulanCentrifugeCheckAll').prop('checked', tmpChkKesimpulanCentrifuge);
					$('#cbKesimpulanReaksiCheckAll').prop('checked', tmpChkKesimpulanReaksi);
				}
			});
		}

		// set value from the clonned elm to the original elm 
		/*$(document).on('keyup', 'table.DTFC_Cloned tbody input.inputNoSampel', function () {
			var $this = $(this)
					, rowIndex = $this.closest('tr').index()
					, elmVal = $this.val()
					;

			$('table#tblUjiGolonganDarah tbody#tbdUjiGolonganDarah').find('tr').eq(rowIndex).find('td:first').find('input.inputNoSampel').val(elmVal);
		});
		*/
		// }); END OF GET SCRIPT

		// window init
		initFrmUjiGolDarah();

		$('.date-masked').inputmask('d-m-y');
		$('.date-masked').val(getServerDate());
		$('.date').datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			autoclose: true
		});

		$('.datetime').datetimepicker({
			format: 'dd-MM-yyyy hh:mm',
			pickTime: true,
			autoclose: true
		});

		function initFrmUjiGolDarah() {

			clearFields('frmUjiGolDarah');
			resetValidationForm('frmUjiGolDarah');

            $('#btnCetakLabelUjiSerasi').prop('disabled', false);
			$('#btnSimpanUjiGolDarah').prop('disabled', true);
			$('#btnResetUjiGolDarah').prop('disabled', true);
		}

		$('#btnSimpanUjiGolDarah').on('click', function (event) {
			if ($('#frmUjiGolDarah').valid()) {
				simpanUjiGolDarah();
			}

			event.preventDefault();
		});

		function simpanUjiGolDarah(params) {
			let data = {
				frmUjiGolDarah: $('#frmUjiGolDarah').serializeObjectDisabledElement(),
				frmUjiSerasi: $('#frmUjiSerasi').serializeObjectDisabledElement(),
				frmInfoDataPasien: $('#frmInfoDataPasien').serializeObject(),
				frmPetugasUji: $('#frmPetugasUji').serializeObject(),
				deleteUjiGolDarah: arrDeleteUjiGolDarah,
				deleteUjiSerasi: arrDeleteUjiSerasi
			};

			if(typeof params !== 'undefined') {
				$.extend(data, params);
			}
			
			$.ajax({
				url: '<?php echo site_url('uptd/trans_uji_serasi/simpanUjiGolDarah'); ?>',
				type: 'post',
				dataType: 'json',
				data: data,
				beforeSend: function () {
					showLoadingNotification("Sedang menyimpan. Mohon tunggu..");
				},
				success: function (response) {

					if (response.status) {
						if ($('#aksi').val() == 'create') {
							//$('#btnSimpanUjiGolDarah').prop('disabled', true);

							$('#inputInfoNoCrossMatch').val(response.noCrossMatch);

							$('#trIdCrossMatch').val(response.trIdCrossMatch);
							$('#inputInfoNoCrossMatch').val(response.noCrossMatch);
							
							disableForm('frmUjiGolDarah');
							disableForm('frmUjiSerasi');
							disableForm('frmPetugasUji');
							$('#btnTambahKantongUjiGolDarah').prop('disabled', true);
							$('#btnResetUjiGolDarah').prop('disabled', true);
							$('#btnSimpanUjiGolDarah').prop('disabled', true);
							$('#btnCetakLabelUjiSerasi').prop('disabled', false);

						}

						// load info jumlah komponen darah terpenuhi
						$tblInfoWorkOrder.ajax.reload(function (response) {
							if (!response.status) {
								toastr.error(response.msg);
							}
						});
					} else {
						setTimeout(function() {
							$('div.bootbox div.modal-body').css({color: '#da4f49'});
						}, 350);
					}

					if(response.bedaGolDarah) {
						bootbox.confirm(response.msg, function(confirm) {
							if(confirm) {
								let paramsConfirm = {
									confirmBedaGolDarah: '1'
								};

								simpanUjiGolDarah(paramsConfirm);
							}
						})
					} else {
						bootbox.alert(response.msg);
					}
				},
				error: function () {

					bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
				},
				complete: function () {

					hideLoadingNotification();
				}
			});
		}

		$(document).on('click', '#btnResetUjiGolDarah', function () {
			ajaxLoadDataUjiGolDarah(function (response) {

				if (response.status) {
					if ($tblUjiGolonganDarah) {
						$tblUjiGolonganDarah.clear();
						$tblUjiGolonganDarah.rows.add(response.dataUjiGolDarah).draw();
					}

					if ($tblUjiSerasi) {
						$tblUjiSerasi.clear();
						$tblUjiSerasi.rows.add(response.dataUjiSerasi).draw();
					}

				} else {
					var setSampleData = [{
							fieldSampelKantong: $('#inputInfoNoSampel').val(),
							fieldJenisDarahNama: ''
						}];

					if ($tblUjiGolonganDarah) {
						$tblUjiGolonganDarah.clear();
						$tblUjiGolonganDarah.rows.add(setSampleData).draw();
					}

					if ($tblUjiSerasi) {
						$tblUjiSerasi.clear().draw();
						$('#cbKesimpulanInkubasiCheckAll').prop('checked', false);
						$('#cbKesimpulanCentrifugeCheckAll').prop('checked', false);
						$('#cbKesimpulanReaksiCheckAll').prop('checked', false);
					}
				}
			});
			
			// load info jumlah komponen darah terpenuhi
			$tblInfoWorkOrder.ajax.reload(function (response) {
				if (!response.status) {
					toastr.error(response.msg);
				}
			});
		});

		$(document).on('click', '#btnCariPasien', function () {
			$('#mdlCariPasienUjiSerasi').modal('show');
		});

		$(document).on('click', '#btnCariLembarKerja', function () {
			$('#mdlCariLembarKerjaUjiSerasi').modal('show');
		});

		$('a[data-toggle="tab"]').on('shown', function (e) {
			switch ($(e.target).prop('id')) {
				case 'lnkUjiSerasi':
					if ($tblUjiSerasi) {
						$tblUjiSerasi.columns.adjust();
					}
					break;
				case 'lnkUjiGolonganDarah':
					if ($tblUjiGolonganDarah) {
						$tblUjiGolonganDarah.columns.adjust();
					}
					break;
			}
			//e.relatedTarget; // previous tab
		});

		$(document).on('click', '#tbdHasilCariPasienUjiSerasi tr', function () {
			var data = $tblHasilCariPasienUjiSerasi.row(this).data();
            $dataPasienTemp = [];
            $dataPasienTemp = data;
			clearFields('frmInfoDataPasien');
			clearFields('frmPetugasUji');
			$('#inputInfoNoSampel').val(data.noSampel);
			$('#inputInfoNoRm').val(data.noRm);
			$('#inputInfoNama').val(data.nama);
			$('#inputInfoTanggalLahir').val(data.tanggalLahir);
			$('#inputInfoUmur').val(data.umur);
			$('#inputInfoNoReg').val(data.noReg);
			$('#inputInfoGolDarahKode').val(data.golonganDarahKode);
			$('#inputInfoGolDarah').val(data.golonganDarahNama);
			$('#inputInfoRhesus').val(data.namaRhesus);
			$('#inputInfoJumlahPermintaan').val(data.jumlahPermintaan);
			$('#inputInfoStatusWoNama').val(data.statusWoNama);
            $('#id_rhesus').val(data.rhesus);
            $('#inputInfoTempatLahir').val(data.tempatLahir);
            $('#id_infosubPoliklinikNama').val(data.subPoliklinikNama);
			$('#aksi').val('create');
			$('#idWo').val(data.idWo);
			$('#idWoSampel').val(data.idWoSampel);
			$('#tkpasId').val(data.tkpasId);
			$('#trIdCrossMatch').val(''); // lembar kerja baru, set nomor crossmatch ke string kosong
			$('#inputInfoNoPermintaanKomponen').val(data.noPermintaanKomponen);

			$tblUjiGolonganDarah.clear().draw();
			$tblUjiSerasi.clear().draw();
			$('#cbKesimpulanInkubasiCheckAll').prop('checked', false).prop('disabled', false);
			$('#cbKesimpulanCentrifugeCheckAll').prop('checked', false).prop('disabled', false);
			$('#cbKesimpulanReaksiCheckAll').prop('checked', false).prop('disabled', false);

			// load info jumlah komponen darah terpenuhi
			$tblInfoWorkOrder.ajax.reload(function (response) {
				if (response.status) {
					let statusTerpenuhi = true;
					$.each(response.data, function (i, row) {
						if (parseInt(row.jumlahTerpenuhi) < parseInt(row.jumlahPermintaan)) {
							statusTerpenuhi = false;

							return false;
						}
					});

					if (statusTerpenuhi) {
						let statusDistribusi = true;
						$.each(response.data, function (i, row) {
							if (row.isDistribusi == '0') {
								statusDistribusi = false;

								return false;
							}
						});

						if(statusDistribusi) {
							$('#btnTambahKantongUjiGolDarah').prop('disabled', true);
							$('#btnTambahKantongUjiSerasi').prop('disabled', true);

							disableForm('containerKeteranganPengujian');

							bootbox.alert("Permintaan kantong darah pasien <b>" + data.nama + "</b> sudah terpenuhi semua dan sudah didistribusi.");
							$('#btnCetakLabelUjiSerasi').prop('disabled', false);
						}

					} else {
						var setSampleData = [{
								fieldSampelKantong: data.noSampel,
								fieldJenisDarahNama: ''
							}];
						$tblUjiGolonganDarah.rows.add(setSampleData).draw();

						$('#btnTambahKantongUjiGolDarah').prop('disabled', false);
						$('#btnTambahKantongUjiSerasi').prop('disabled', false);
						$('#hiddenPetugasPemeriksaKode').val(kodePegawaiUser);
						$('#inputPetugasPemeriksa').val(namaLengkapUser);

						enableForm('containerKeteranganPengujian');

					}
				} else {
					toastr.error(response.msg);
				}

				$('#mdlCariPasienUjiSerasi').modal('hide');
			});

			ajaxLoadInfoReaksiTransfusi(data);

			$('#containerInfoCitoTanpaCrossmatch').hide();
			
			_mLembarKerjaUjiSerasi.isCitoTanpaCrossmatch = data.isCitoTanpaCrossmatch;
			if(data.isCitoTanpaCrossmatch == '1') {
				$('#containerInfoCitoTanpaCrossmatch').show();
			}

		});

		$(document).on('click', '#tbdHasilCariLembarKerjaUjiSerasi tr', function () {
			var data = $tblHasilCariLembarKerjaUjiSerasi.row(this).data();
            $dataPasienTemp = [];
            $dataPasienTemp = data;
			clearFields('frmInfoDataPasien');
			clearFields('frmPetugasUji');
			$('#inputInfoNoSampel').val(data.noSampel);
			$('#inputInfoNoRm').val(data.noRm);
			$('#inputInfoNama').val(data.nama);
			$('#inputInfoTanggalLahir').val(data.tanggalLahir);
			$('#inputInfoUmur').val(data.umur);
			$('#inputInfoNoReg').val(data.noReg);
			$('#inputInfoGolDarahKode').val(data.golonganDarahKode);
			$('#inputInfoGolDarah').val(data.golonganDarahNama);
			$('#inputInfoRhesus').val(data.namaRhesus);
			$('#inputInfoJumlahPermintaan').val(data.jumlahPermintaan);
			$('#inputInfoStatusWoNama').val(data.statusWoNama);
            $('#id_rhesus').val(data.rhesus);
            $('#inputInfoTempatLahir').val(data.tempatLahir);
            $('#id_infosubPoliklinikNama').val(data.subPoliklinikNama);
			$('#aksi').val('update');
			$('#idWo').val(data.idWo);
			$('#idWoSampel').val(data.idWoSampel);
			$('#tkpasId').val(data.tkpasId);
			$('#trIdCrossMatch').val(data.trIdCrossMatch);
			$('#inputInfoNoCrossMatch').val(data.noCrossMatch);
			$('#inputInfoNoPermintaanKomponen').val(data.noPermintaanKomponen);

			$('#hiddenPetugasPemeriksaKode').val(data.petugasPemeriksaKode);
			$('#inputPetugasPemeriksa').val(data.petugasPemeriksaNama);
			$('#selectPengecek').val(data.petugasPengecekKode);
			$('#selectPenanggungJawab').val(data.penanggungJawabKode);

			ajaxLoadDataUjiGolDarah(function (response) {

				if (response.status) {
					if ($tblUjiGolonganDarah) {
						$tblUjiGolonganDarah.clear();
						$tblUjiGolonganDarah.rows.add(response.dataUjiGolDarah).draw();
					}

					if ($tblUjiSerasi) {

						$tblUjiSerasi.clear();
						$tblUjiSerasi.rows.add(response.dataUjiSerasi).draw();
					}

				} else {
					var setSampleData = [{
							fieldSampelKantong: data.noSampel,
							fieldJenisDarahNama: ''
						}];

					if ($tblUjiGolonganDarah) {

						$tblUjiGolonganDarah.clear();
						$tblUjiGolonganDarah.rows.add(setSampleData).draw();

					}

					if ($tblUjiSerasi) {

						$tblUjiSerasi.clear().draw();
						$('#cbKesimpulanInkubasiCheckAll').prop('checked', false).prop('disabled', false);
						$('#cbKesimpulanCentrifugeCheckAll').prop('checked', false).prop('disabled', false);
						$('#cbKesimpulanReaksiCheckAll').prop('checked', false).prop('disabled', false);
					}
				}
			});
			$('#btnCetakLabelUjiSerasi').prop('disabled', false);
			$('#btnResetUjiGolDarah').prop('disabled', false);
			$('#btnSimpanUjiGolDarah').prop('disabled', false);


			$('#mdlCariLembarKerjaUjiSerasi').modal('hide');

			// load info jumlah komponen darah terpenuhi
			$tblInfoWorkOrder.ajax.reload(function (response) {
				if (response.status) {
					let statusTerpenuhi = true;
					$.each(response.data, function (i, row) {
						if (parseInt(row.jumlahTerpenuhi) < parseInt(row.jumlahPermintaan)) {
							statusTerpenuhi = false;

							return false;
						}
					});

					if (statusTerpenuhi) {
						let statusDistribusi = true;
						$.each(response.data, function (i, row) {
							if (row.isDistribusi == '0') {
								statusDistribusi = false;

								return false;
							}
						});

						if(statusDistribusi) {
							$('#btnTambahKantongUjiGolDarah').prop('disabled', true);
							$('#btnTambahKantongUjiSerasi').prop('disabled', true);

							disableForm('containerKeteranganPengujian');

							bootbox.alert("Permintaan kantong darah pasien <b>" + data.nama + "</b> sudah terpenuhi semua dan sudah didistribusi.");
							$('#btnCetakLabelUjiSerasi').prop('disabled', false);
						}						

					} else {
						$('#btnTambahKantongUjiGolDarah').prop('disabled', false);
						$('#btnTambahKantongUjiSerasi').prop('disabled', false);
						enableForm('containerKeteranganPengujian');
					}

				} else {
					toastr.error(response.msg);
				}
			});

			ajaxLoadInfoReaksiTransfusi(data);

			$('#containerInfoCitoTanpaCrossmatch').hide();
			
			_mLembarKerjaUjiSerasi.isCitoTanpaCrossmatch = data.isCitoTanpaCrossmatch;
			if(data.isCitoTanpaCrossmatch == '1') {
				$('#containerInfoCitoTanpaCrossmatch').show();
			}

		});

		$(document).on('change', '.selectGradeUjiGolDarah', function () {
			var $this = $(this)
					, $cbStatusGradeUjiGolDarah = $this.prevAll('input[type="checkbox"].cbStatusGradeUjiGolDarah')
					;

			if ($this.val()) {
				$cbStatusGradeUjiGolDarah.prop('checked', true);
			} else {
				$cbStatusGradeUjiGolDarah.prop('checked', false);
			}
		});

		$(document).on('change', '.cbStatusGradeUjiGolDarah', function () {
			var $this = $(this)
					;

			if (!$this.is(':checked')) {
				$this.next('.selectGradeUjiGolDarah').val('');
			}
		});

		$(document).on('click', '#btnTambahKantongUjiGolDarah', function (e) {
			if ($tblUjiGolonganDarah) {
				$tblUjiGolonganDarah.row.add({isSample: '0', fieldJenisDarahNama: ''}).draw();
				$('#tbdUjiGolonganDarah tr:last').find('input.inputNoSampel').focus();
			}

			e.preventDefault();
		});

		$(document).on('click', '.btnHapusBarisUjiGolDarah', function () {
			var $this = $(this)
					, $currentTr = $this.closest('tr')
					, prevTrIndex = parseInt($currentTr.index())-1
					, $trUjiSerasi = $('#tbdUjiSerasi tr').eq(prevTrIndex);
					;
			$tblUjiGolonganDarah.row($currentTr).remove().draw();
			$tblUjiSerasi.row($trUjiSerasi).remove().draw();

			var parentTrIdUjiGolDarahDelete = $currentTr.find('input[name^="fieldParentTrIdUjiGolDarah"]').val();
			if (parentTrIdUjiGolDarahDelete) {
				arrDeleteUjiGolDarah.push(parentTrIdUjiGolDarahDelete);
			}
			
			var parentTrIdUjiSerasiDelete = $trUjiSerasi.find('input[name^="fieldParentTrIdUjiSerasi"]').val();
			if (parentTrIdUjiSerasiDelete) {
				arrDeleteUjiSerasi.push(parentTrIdUjiSerasiDelete);
			}
		});

		function ajaxLoadDataUjiGolDarah(callback) {
			$.ajax({
				url: '<?php echo site_url('uptd/trans_uji_serasi/loadDataUjiGolDarah') ?>',
				type: 'post',
				dataType: 'json',
				data: $('#frmInfoDataPasien').serializeObject(),
				beforeSend: function () {
					$('#cbKesimpulanInkubasiCheckAll').prop('checked', false);
					$('#cbKesimpulanCentrifugeCheckAll').prop('checked', false);
					$('#cbKesimpulanReaksiCheckAll').prop('checked', false);

					showLoadingNotification("Sedang menyimpan. Mohon tunggu..");
				},
				success: callback,
				error: function () {

					bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
				},
				complete: function () {

					// reset global var
					arrDeleteUjiGolDarah = [];
					arrDeleteUjiSerasi = [];

					hideLoadingNotification();
				}
			});
		}

		/*
		 * TAB TRANS UJI SERASI
		 */
		$(document).on('click', '#btnTambahKantongUjiSerasi', function (e) {
			var $this = $(this)
					;

			if ($tblUjiGolonganDarah) {

				var ujiGolDarahLen = $tblUjiGolonganDarah.rows().data().length;
				var ujiSerasiLen = $tblUjiSerasi.rows().data().length;

				// minus 1: sample row
				if (ujiGolDarahLen - 1 > ujiSerasiLen) {
					$tblUjiSerasi.row.add({isSample: '0'}).draw();
				} else {
					bootbox.alert("Jumlah uji serasi tidak dapat lebih besar dari jumlah uji golongan darah.");
				}
			}

			e.preventDefault();
		});

		function buildStrHeaderUjiSerasi(arrHeader) {
			var strHeaderRow1 = '';
			var strHeaderRow2 = '';
			var strHeaderRow3 = '';

			strHeaderRow1 += '<th rowspan="3"><i>Barcode</i> Sampel Darah</th>';
			strHeaderRow1 += '<th rowspan="3">Jenis KomponenDarah</th>';
			strHeaderRow1 += '<th rowspan="3">No. Lot</th>';

			$.each(arrHeader, function (i, row) {
				var numOfChild = row.child.length;
				var colspan = numOfChild;

				var strColspan = '';
				if (colspan > 1) {
					strColspan = ' colspan="' + colspan + '"';
				}
				strHeaderRow1 += '<th' + strColspan + '>' + row.namaKategori + '</th>';

				var index = 0;
				while (index < numOfChild) {

					strHeaderRow2 += '<th>' + row.child[index].namaUjiSampel1 + '</th>';
					strHeaderRow3 += '<th>' + row.child[index].namaUjiSampel2 + '</th>';

					index++;
				}

			});

			strHeaderRow1 += '<th rowspan="2">Inkubasi 37 derajat selama 15 menit</th>';
			strHeaderRow1 += '<th rowspan="2">Putar dengan kecepatan 1000rpm dengan ID <i>Centrifuge</i> selama 10 menit</th>';
			strHeaderRow1 += '<th rowspan="2">Baca Reaksi</th>';

			strHeaderRow3 += '<th><label style="white-space: nowrap;"><input type="checkbox" id="cbKesimpulanInkubasiCheckAll"> Check All</label></th>';
			strHeaderRow3 += '<th><label style="white-space: nowrap;"><input type="checkbox" id="cbKesimpulanCentrifugeCheckAll"> Check All</label></th>';
			strHeaderRow3 += '<th><label style="white-space: nowrap;"><input type="checkbox" id="cbKesimpulanReaksiCheckAll"> Check All</label></th>';

			strHeaderRow1 += '<th rowspan="3">Kesimpulan Hasil</th>';

			return '<tr>' + strHeaderRow1 + '</tr><tr>' + strHeaderRow2 + '</tr>' + '<tr>' + strHeaderRow3 + '</tr>';
		}

		function generateColDefsUjiSerasi(arrHeader) {
			var colDefs = [];

			var objFirstCol = generateFirstColSettingUjiSerasi('fieldSampelKantong');
			colDefs.push(objFirstCol);
			
			var objJenisDarahCol = generateJenisDarahColSettingUjiSerasi('fieldJenisDarahNama');
			colDefs.push(objJenisDarahCol);

			var objLotCol = generateLotColSettingUjiSerasi('fieldNoLot');
			colDefs.push(objLotCol);

			$.each(arrHeader, function (i, row) {
				var numOfChild = row.child.length;
				var index = 0;
				while (index < numOfChild) {

					var colName = 'ujiSample_' + row.kodeKategori + '_' + row.child[index].kodeUjiSampel;
					var objUjiSampel1 = generateColSettingUjiSerasi(colName);
					colDefs.push(objUjiSampel1);

					index++;
				}
			});

			var objFinalInkubasiCol = generateFinalInkubasiColSettingUjiSerasi('fieldKesimpulanInkubasi');
			colDefs.push(objFinalInkubasiCol);

			var objFinalCentrifugeCol = generateFinalCentrifugeColSettingUjiSerasi('fieldKesimpulanCentrifuge');
			colDefs.push(objFinalCentrifugeCol);

			var objFinalReaksiCol = generateFinalReaksiColSettingUjiSerasi('fieldKesimpulanReaksi');
			colDefs.push(objFinalReaksiCol);

			var objFinalHasilCol = generateFinalHasilColSettingUjiSerasi('fieldKesimpulanHasil');
			colDefs.push(objFinalHasilCol);

			return colDefs;
		} // end of generate colDefs		

		function generateFirstColSettingUjiSerasi(colName) {

			var obj = {
				data: null,
				name: colName,
				className: 'nowrap',
				render: function (data, type, full, meta) {

					var html = '';
					var readonly = 'readonly';
					var noSampel = '';
					var noFisik = '';
					var parentTrId = '';
					var detTrId = '';

					if (full.fieldSampelKantong) {
						noSampel = full.fieldSampelKantong;
					}
					if (data.fieldNoFisikKantongDarah) {
						noFisik = data.fieldNoFisikKantongDarah;
					}					
					if (full.fieldDetTrIdSampelKantong) {
						detTrId = full.fieldDetTrIdSampelKantong;
					}

					if (full.fieldParentTrIdUjiSerasi) {
						parentTrId = full.fieldParentTrIdUjiSerasi;
					}

					html += '<input type="hidden" name="fieldParentTrIdUjiSerasi[]" value="' + parentTrId + '">';
					html += '<input type="hidden" name="fieldDetTrIdSampelKantong[]" class="input-small" value="' + detTrId + '">';
					html += '<input type="text" name="' + colName + '[]" class="input-small inputNoSampel" data-barcode-baru="' + noSampel + '" value="' + noSampel + '" ' + readonly + '>';

					if(noFisik) {
						html += '<p class="infoSampel">No. Kantong: '+ noFisik + '</p>';
					}
					return html;
				}
			};

			return obj;
		}

		function generateLotColSettingUjiSerasi(colName) {

			var obj = {
				data: null,
				name: colName,
				className: 'col-right nowrap',
				render: function (data, type, full, meta) {

					var html = '';
					var noLot = '';

					if (data.fieldNoLot) {
						noLot = data.fieldNoLot;
					}

					html += '<input type="text" name="' + colName + '[]" class="input-small" value="' + noLot + '" >';
					return html;
				}
			};

			return obj;
		}
		
		function generateJenisDarahColSettingUjiSerasi(colName) {

			var obj = {
				data: colName,
				name: colName,
				className: 'col-center'
			};

			return obj;
		}		

		function generateColSettingUjiSerasi(colName) {

			var obj = {
				data: null,
				name: colName,
				className: 'col-center nowrap',
				render: function (data, type, full, meta) {

					var splitName = colName.split('_');
					var strDetTrId = 'detTrIdTblUji_' + splitName[1] + '_' + splitName[2];
					var strStatusBaca = 'statusBaca_' + splitName[1] + '_' + splitName[2];
					var strRefGrade = 'refGrade_' + splitName[1] + '_' + splitName[2];

					var detTrId = data[strDetTrId];
					var statusBaca = data[strStatusBaca];
					var refGrade = data[strRefGrade];

					var html = '';
					var checked = '';
					if (statusBaca == '1') {
						checked = 'checked';
					}

					if(_mLembarKerjaUjiSerasi.isCitoTanpaCrossmatch == '1') {
						checked = 'checked';
						refGrade = gradeUjiSerasiTanpaCrossmatch; // set grade uji serasi tanpa crossmatch
					}

					html += '<label class="checkbox">';
					html += '<input type="hidden" name="fieldDetTrIdTblUji[][' + colName + ']" value="' + detTrId + '">';
					html += '<input type="hidden" name="fieldStatusGrade[][' + colName + ']" value="0">';
					html += '<input type="checkbox" class="cbStatusGradeUjiSerasi cls-cb-status-grade" name="fieldStatusGrade[][' + colName + ']" value="1" ' + checked + '>';
					html += '<select class="selectGradeUjiSerasi input-small" name="fieldSelectGrade[][' + colName + ']">';
					html += jsonToOptions(arrGradeUjiSerasi, refGrade);
					html += '</select>';
					html += '</label>';
					return html;
				}
			};

			return obj;
		}

		function generateResumeColSettingUjiSerasi(colName) {

			var obj = {
				data: null,
				name: colName,
				className: 'col-center nowrap',
				render: function (data, type, full, meta) {

					var html = '';
					var checked = '';
					var detTrId = '';

					if (data.fieldHasilUjiSerasi == '1') {
						checked = 'checked';
					}
					if (data.fieldDetTrIdHasilUjiSerasi) {
						detTrId = data.fieldDetTrIdHasilUjiSerasi;
					}

					html += '<input type="hidden" name="fieldDetTrIdHasilUjiSerasi[]" value="' + detTrId + '">';
					html += '<input type="hidden" name="' + colName + '[]" value="0">';
					html += '<input type="checkbox" class="cbResumeGradeUjiSerasi" name="' + colName + '[]" value="1"' + checked + '>';
					return html;
				}
			};

			return obj;
		}

		function generateFinalInkubasiColSettingUjiSerasi(colName) {

			var obj = {
				data: null,
				name: colName,
				className: 'col-center',
				render: function (data, type, full, meta) {

					var html = '';
					var checked = '';

					if (data.kesimpulanInkubasi == '1') {
						checked = 'checked';
					}

					html += '<input type="hidden" name="' + colName + '[]" value="0">';
					html += '<input type="checkbox" class="cbKesimpulanInkubasi" name="' + colName + '[]" value="1"' + checked + '>';
					return html;
				}
			};

			return obj;
		}

		function generateFinalCentrifugeColSettingUjiSerasi(colName) {

			var obj = {
				data: null,
				name: colName,
				className: 'col-center',
				render: function (data, type, full, meta) {

					var html = '';
					var checked = '';

					if (data.kesimpulanCentrifuge == '1') {
						checked = 'checked';
					}

					html += '<input type="hidden" name="' + colName + '[]" value="0">';
					html += '<input type="checkbox" class="cbKesimpulanCentrifuge" name="' + colName + '[]" value="1"' + checked + '>';
					return html;
				}
			};

			return obj;
		}

		function generateFinalReaksiColSettingUjiSerasi(colName) {

			var obj = {
				data: null,
				name: colName,
				className: 'col-center nowrap',
				render: function (data, type, full, meta) {

					var html = '';
					var checked = '';

					if (data.kesimpulanReaksi == '1') {
						checked = 'checked';
					}

					html += '<input type="hidden" name="' + colName + '[]" value="0">';
					html += '<input type="checkbox" class="cbKesimpulanReaksi" name="' + colName + '[]" value="1"' + checked + '>';
					return html;
				}
			};

			return obj;
		}

		function generateFinalHasilColSettingUjiSerasi(colName) {

			var obj = {
				data: null,
				name: colName,
				className: 'col-center nowrap',
				render: function (data, type, full, meta) {

					var html = '';
					var checkedCompatible = '';
					var checkedIncompatible = '';

					if (data.kesimpulanHasil == '1') {
						checkedCompatible = 'checked';
					} else if (data.kesimpulanHasil == '2'){
						checkedIncompatible = 'checked';
					}

					var kesimpulanKeterangan = '';
					if (data.kesimpulanKeterangan) {
						kesimpulanKeterangan = data.kesimpulanKeterangan;
					}

					if(_mLembarKerjaUjiSerasi.isCitoTanpaCrossmatch == '1') {
						checkedCompatible = 'checked';
					}

					html += '<label class="label-inline">';
					html += '<input type="radio" class="radioKesimpulanHasilCompatible cls-cb-status-grade" name="fieldKesimpulanHasil[]" value="1" ' + checkedCompatible + '> <i>Compatible</i>';
					html += '</label>';
					html += '&nbsp';
					html += '<label class="label-inline">';
					html += '<input type="radio" class="radioKesimpulanHasilIncompatible cls-cb-status-grade" name="fieldKesimpulanHasil[]" value="2" ' + checkedIncompatible + '> <i>Incompatible</i>';
					html += '</label>';
					html += '<br>';
					html += '<br>';
					html += '<textarea name="fieldKesimpulanKeterangan[]" class="txtKeterangan">' + kesimpulanKeterangan + '</textarea>';

					return html;
				}
			};

			return obj;
		}

		$(document).on('click', '.btnHapusBarisUjiSerasi', function () {
			var $this = $(this)
					, $currentTr = $this.closest('tr')
					, nextTrIndex = parseInt($currentTr.index())+1
					, $trUjiGolDarah = $('#tbdUjiGolonganDarah tr').eq(nextTrIndex);
					;
			$tblUjiSerasi.row($currentTr).remove().draw();
			$tblUjiGolonganDarah.row($trUjiGolDarah).remove().draw();

			var parentTrIdUjiSerasiDelete = $currentTr.find('input[name^="fieldParentTrIdUjiSerasi"]').val();
			if (parentTrIdUjiSerasiDelete) {
				arrDeleteUjiSerasi.push(parentTrIdUjiSerasiDelete);
			}
			
			var parentTrIdUjiGolDarahDelete = $trUjiGolDarah.find('input[name^="fieldParentTrIdUjiGolDarah"]').val();
			if (parentTrIdUjiGolDarahDelete) {
				arrDeleteUjiGolDarah.push(parentTrIdUjiGolDarahDelete);
			}
		});

        $(document).on('change', '#cbKesimpulanInkubasiCheckAll', function () {
            if($('#cbKesimpulanInkubasiCheckAll').is(':checked')){
                $('.cbKesimpulanInkubasi').prop('checked', true);
            }else{
                $('.cbKesimpulanInkubasi').prop('checked', false);
            }
        });

        $(document).on('change', '.cbKesimpulanInkubasi', function () {
            if($(this.id).is(':checked')){
                $('#bKesimpulanInkubasiCheckAll').prop('checked', true);
            }else{
                $('#cbKesimpulanInkubasiCheckAll').prop('checked', false);
            }
        });

        $(document).on('change', '#cbKesimpulanCentrifugeCheckAll', function () {
            if($('#cbKesimpulanCentrifugeCheckAll').is(':checked')){
                $('.cbKesimpulanCentrifuge').prop('checked', true);
            }else{
                $('.cbKesimpulanCentrifuge').prop('checked', false);
            }
        });

        $(document).on('change', '.cbKesimpulanCentrifuge', function () {
            if($(this.id).is(':checked')){
                $('#bKesimpulanCentrifugeCheckAll').prop('checked', true);
            }else{
                $('#cbKesimpulanCentrifugeCheckAll').prop('checked', false);
            }
        });

        $(document).on('change', '#cbKesimpulanReaksiCheckAll', function () {
            if($('#cbKesimpulanReaksiCheckAll').is(':checked')){
                $('.cbKesimpulanReaksi').prop('checked', true);
            }else{
                $('.cbKesimpulanReaksi').prop('checked', false);
            }
        });

        $(document).on('change', '.cbKesimpulanReaksi', function () {
            if($(this.id).is(':checked')){
                $('#bKesimpulanReaksiCheckAll').prop('checked', true);
            }else{
                $('#cbKesimpulanReaksiCheckAll').prop('checked', false);
            }
        });

		$(document).on('change', '.selectGradeUjiSerasi', function () {
			var $this = $(this)
					, $cbStatusGradeUjiSerasi = $this.prevAll('input[type="checkbox"].cbStatusGradeUjiSerasi')
					;

			if ($this.val()) {
				$cbStatusGradeUjiSerasi.prop('checked', true);
			} else {
				$cbStatusGradeUjiSerasi.prop('checked', false);
			}
		});

		$(document).on('change', '.cbStatusGradeUjiSerasi', function () {
			var $this = $(this)
					;

			if (!$this.is(':checked')) {
				$this.next('.selectGradeUjiSerasi').val('');
			}
		});

		$(document).on('keydown', 'input.inputNoSampel', function (event) {
			if (event.keyCode == 13) {
				var $this = $(this)
						, currentTblId = $this.closest('table').prop('id')
						;

				var params = {};

				if (currentTblId == 'tblUjiGolonganDarah') {
					params.tipeUji = 'uji_golongan_darah';
				} else if (currentTblId == 'tblUjiSerasi') {
					params.tipeUji = 'uji_serasi';
				}
				loadKantongDarahInfo($this, params);
				event.stopImmediatePropagation();
			}
		});

		$(document).on('focus', 'input.inputNoSampel', function (e) {
			var $this = $(this)
					, currentTblId = $this.closest('table').prop('id')
					, currentVal = $this.val()
					, params = {}
			;

			// replace only when the value is not empty
			if ($this.val()) {
				// set data attribute
				$this.data('oldVal', currentVal);
			}

			if (currentTblId == 'tblUjiGolonganDarah') {
				params.tipeUji = 'uji_golongan_darah';
			} else if (currentTblId == 'tblUjiSerasi') {
				params.tipeUji = 'uji_serasi';
			}

			$this.inputmask({
				mask: "99999999x9",
				definitions: {
					'x': {
						validator: "[A-Za-z]|[0-9]",
						casing: "upper" //auto uppercasing 
					},
				},
				oncomplete: function (e) {
					var barcodeKantongDarah = $this.val()
							, oldVal = $this.data('oldVal')
							;

					if (barcodeKantongDarah != oldVal) {
						loadKantongDarahInfo($this, params);
						e.stopImmediatePropagation();
					}
				}
			});

		});

		function loadKantongDarahInfo($currentBarcodeInput, params) {

			if ($currentBarcodeInput) {
				var currentVal = $currentBarcodeInput.val();
				var $currentTable = $currentBarcodeInput.closest('table');
				var tipeUji = '';
				if (typeof params !== 'undefined') {
					if (typeof params.tipeUji !== 'undefined') {
						tipeUji = params.tipeUji;
					}
				}

				var barcodeDuplikat = false;
				$currentTable.find('tr').each(function (i, row) {
					$(row).find('td:eq(0)').find('.inputNoSampel').each(function (j, elm) {
						var $elm = $(elm);

						// jika bukan dirinya sendiri, lakukan pengecekan nilai 
						if ($elm.prop('name') != $currentBarcodeInput.prop('name')) {
							if ($elm.val() == currentVal) {
								barcodeDuplikat = true;

								return false;
							}
						}
					});
				});

				if (!barcodeDuplikat) {
					$.ajax({
						url: "<?php echo site_url('uptd/trans_uji_serasi/loadKantongDarahInfo'); ?>",
						type: 'post',
						dataType: 'json',
						data: {
							barcodeKantongDarah: $currentBarcodeInput.val(),
							idWo: $('#idWo').val(),
							tipeUji: tipeUji
						},
						beforeSend: function () {
							showLoadingNotification("Sedang mengambil data. Mohon tunggu..");
						},
						success: function (response) {
							var $currentTr = $currentBarcodeInput.closest('tr')
									, $currentTbody = $currentTr.closest('tbody').prop('id')
									, data = response.data
									, fieldJenisDarahNama = ''
									, barcodeKantongDarah = ''
									, noKantongDarah = ''
									;
							if (response.status) {
								fieldJenisDarahNama = data.jenisDarahNama;
								barcodeKantongDarah = data.barcodeKantongDarah;
								noKantongDarah = data.noKantongDarah;


								let golonganDarahKode = data.golonganDarahKode;
								let rhesusKode = data.rhesusKode;

								let pasienNoRm = $('#inputInfoNoRm').val();
								let pasienGolonganDarahKode = $('#inputInfoGolDarahKode').val();
								let pasienGolonganDarahNama = $('#inputInfoGolDarah').val();
								let pasienRhesusKode = $('#id_rhesus').val();
								let pasienRhesusNama = $('#inputInfoRhesus').val();

								if((golonganDarahKode != pasienGolonganDarahKode) || (rhesusKode != pasienRhesusKode)) {
									bootbox.confirm(
										`<p>Barcode kantong darah <strong>${barcodeKantongDarah}</strong> yang diinputkan tidak sesuai dengan golongan darah pasien (No. RM ${pasienNoRm}).</p>
										<p>Darah pasien: <strong>${pasienGolonganDarahNama} ${pasienRhesusNama}</strong></p>
										<p>Kantong darah: <strong>${data.golonganDarahNama} ${data.rhesus}</strong></p>
										<p>Apakah Anda yakin ingin melanjutkan?</p>`
										,function (result) {
										if (!result) {
											// reset value
											$currentTr.find('input.inputNoSampel').val('');
											$currentTr.find('input.inputNoSampel').focus();
											$currentTr.find('p.infoSampel').remove();
											$currentTr.find('td:eq(1)').text("");
										}

									});
								}
								
							} else {
								$currentBarcodeInput.val('');
								bootbox.alert(response.msg, function () {
									$currentBarcodeInput.focus();
								});
							}

							if ($currentTbody == 'tbdUjiGolonganDarah') {
								// update tbl uji golongan darah
								//$tblUjiGolonganDarah.cell($currentTr, 'fieldJenisDarahNama:name').data(fieldJenisDarahNama);
								var rowUjiGolonganDarah = $tblUjiGolonganDarah.row($currentTr).data();
								rowUjiGolonganDarah.fieldSampelKantong = barcodeKantongDarah;
								rowUjiGolonganDarah.fieldJenisDarahNama = fieldJenisDarahNama;
								rowUjiGolonganDarah.fieldNoFisikKantongDarah = noKantongDarah;

								$tblUjiGolonganDarah.row($currentTr).data(rowUjiGolonganDarah).draw();
								$tblUjiGolonganDarah.draw();
								
								if(barcodeKantongDarah) {
									// get current row index on tbl uji serasi
									var indexTrUjiSerasi = $currentTr.index()-1;
									// get current row data tbl uji serasi
									var rowUjiSerasi = $tblUjiSerasi.row(indexTrUjiSerasi).data();
									
									// if new input barcode != barcode in tbl uji serasi, then update the data in tbl uji serasi
									if(rowUjiSerasi) {
										// set data in tbl uji serasi
										rowUjiSerasi.fieldSampelKantong = barcodeKantongDarah;
										rowUjiSerasi.fieldJenisDarahNama = fieldJenisDarahNama;
										rowUjiSerasi.fieldNoFisikKantongDarah = noKantongDarah;
										
										$tblUjiSerasi.row(indexTrUjiSerasi).data(rowUjiSerasi).draw();
									} else {
										$tblUjiSerasi.row.add({
											isSample: '0',
											fieldSampelKantong: barcodeKantongDarah,
											fieldJenisDarahNama: fieldJenisDarahNama,
											fieldNoFisikKantongDarah: noKantongDarah
										}).draw();
									}	
								}
							}
						},
						error: function () {

						},
						complete: function () {
							hideLoadingNotification();
						}
					});
				} else {
					bootbox.alert('Barcode kantong darah sudah digunakan pada baris lain. Input berulang dengan <i>barcode</i> yang sama tidak diizinkan.', function () {
						//reset value
						$currentBarcodeInput.val('');
						$currentBarcodeInput.focus();
					});
				}
			}
		}

//		$(document).on('change', '#tbdUjiGolonganDarah input, select, textarea', function () {
//			var $this = $(this)
//				, currentVal = $this.val()
//				, $currentRow = $this.closest('tr')
//			;
//			
//			// replace only when the value is not empty
//			if ($this.val()) {
//				// set data attribute
//				$this.data('oldVal', currentVal);
//			}			
//			
//			if($currentRow.index() != 0) {
//				cekStatusDistribusi($currentRow, function (response) {
//					if(response.isDistribusi) {
//						var oldVal = $this.data('oldVal');
//						// reset value to the old 
//						$this.val(oldVal);
//						return false;
//					}
//				});
//			}
//			
//			
//		});

		function cekStatusDistribusi($elm, successCallback) {


			var tkpasId = $('#tkpasId').val(),
					barcodeKantongDarah = $elm.find('input.inputNoSampel').val()
					;
			$.ajax({
				url: "<?php echo site_url('uptd/trans_uji_serasi/cekStatusDistribusi'); ?>",
				type: 'post',
				dataType: 'json',
				data: {
					tkpasId: tkpasId,
					barcodeKantongDarah: barcodeKantongDarah
				},
				beforeSend: function () {
					showLoadingNotification("Sedang mengambil data. Mohon tunggu..");
				},
				success: successCallback,
				error: function () {

				},
				complete: function () {
					hideLoadingNotification();
					;
				}
			});
		}

		function ajaxLoadInfoReaksiTransfusi(obj) {

			if (typeof obj.noRm === 'undefined') {
				obj.noRm = '';
			}

			$.ajax({
				url: "<?php echo site_url('uptd/trans_uji_serasi/loadInfoReaksiTransfusi'); ?>",
				type: 'post',
				dataType: 'json',
				data: obj,
				beforeSend: function () {
					showLoadingNotification("Sedang memproses data. Mohon tunggu..");
				},
				success: function (response) {
					var $containerInfoReaksi = $('#containerInfoReaksi');
					var $teksInfoReaksi = $('#teksInfoReaksi');

					$teksInfoReaksi.text(response.msg);
					if (response.status) {
						$containerInfoReaksi.removeClass('alert-success').addClass('alert-danger');
						$containerInfoReaksi.show();
					} else {
						$containerInfoReaksi.hide();
					}
				},
				error: function () {

				},
				complete: function () {
					hideLoadingNotification();
					;
				}
			});
		}
        $(document).on('click', '#idCetakLabelUjiSemua', function(){
            if(document.querySelector('#idCetakLabelUjiSemua').checked){
                $.each($("input[name='nameCetakLabelUji[]']"), function(){
                  $(this).prop('checked',true);
                });
            }else{
                $.each($("input[name='nameCetakLabelUji[]']"), function(){
                  $(this).prop('checked',false);
                });
            }
           
        })
        $(document).on('click', '#btnCetakLabelUjiSerasi', function () {
            $dataCetaklabelTemp = [];
            ajaxLoadDataUjiGolDarah(function (response) {
                let dataUji = response.dataUjiSerasi;
                if(dataUji.length > 0){
                    let infoPasien = $('#frmInfoDataPasien').serializeObject();
                    let dataLabelCetak = {
                        ...infoPasien,
                        'sample' : dataUji
                    };
                    $dataCetaklabelTemp = dataLabelCetak;
                    $('#mdlCetakHasilUjiSerasi').modal('show');
                    let htmlItem = '';
                    $.each( response.dataUjiSerasi, function( key, value ) {
                        htmlItem += '<input id="idCetakLabelUji_'+key+'" type="checkbox" name="nameCetakLabelUji[]" class="input-medium" value='+key+'> '+value.fieldSampelKantong+' ';
                    });
                    $('#frmCetakPasienUjiSerasi').empty().html(htmlItem);
                }else{
                    bootbox.alert('Silakan simpan data uji cocok serasi anda, untuk melanjutkan cetak label');
                }
                

            })
        });
        $(document).on('click', '#btnCetakUjiSerasiViaModal', function () {
            // check checklisted data
            let selectedLabel = [];
            let selectedData = false;
            $.each($("input[name='nameCetakLabelUji[]']:checked"), function(){
                selectedData = true;
                selectedLabel.push($dataCetaklabelTemp['sample'][$(this).val()]);
            });
            $dataCetaklabelTemp['sample'] = selectedLabel;
            console.log($dataCetaklabelTemp);
            if(selectedData){
                CetakLabelUjiSerasi($dataCetaklabelTemp);   
            }else{
                bootbox.alert('Silakan pilih data yang mau dicetak terlebih dahulu ');
            }
                     
        });

        function CetakLabelUjiSerasi(data){
            if(data){
                $.ajax({
                    url: "<?php echo site_url('uptd/trans_uji_serasi/CetakLabelUjiSerasi'); ?>",
                    type: 'post',
                    dataType: 'json',
                    data: {
                        dataLabelCetak: data
                    },
                    beforeSend: function () {
                        $("#loading").modal('show');
                    },
                    success: function (response) {
                        if (response.status) {
                            bootbox.alert(response.msg);
                        } else {
                            bootbox.alert(response.msg);
                        }
                    },
                    error: function () {
                        bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan silakan hubungi administrator.");
                    },
                    complete: function () {
                        $("#loading").modal('hide');
                    }
                });
            }
        }

	}); // end of document ready

    let mLembarKerjaUjiSerasi = function() {
        let self = this;
        self.isCitoTanpaCrossmatch = '0';
    }

    let _mLembarKerjaUjiSerasi = new mLembarKerjaUjiSerasi;
   
</script>
<script type="text/css" src="<?php echo base_url() ?>assets/css/global/global-function.css"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>