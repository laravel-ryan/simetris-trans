<style>
    .uppercase {
        text-transform: uppercase;
    }
    body {
        /*padding-bottom: 10px;*/
    }
    .handsontable .currentRow {
        /*background-color: rgba(82, 168, 236, 0.8);*/
        /*background-color: rgba(203, 77, 53, 0.98);*/
        background-color: rgba(186, 74, 222, 0.88) !important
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
    #spanTengah {
        padding-top: 320px;
        text-align: center;
    }
    @media (max-width: 767px) {
        #spanTengah {
            padding-top: 0px;
        }
    }
    button.inputPeserta {
        white-space: nowrap;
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
    /*****END OF DATATABLE\'S STYLE***/

    .modal-medium-width{
        width: 850px !important;
        /* must be half of the width */
        margin-left: -425px;
    }
    #myModalCariPasien table span.add-on {
        margin-top: 5px !important;
    }
    .nowrap {
        white-space: nowrap;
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
	div.row-fluid div.fit-content-height {
		min-height: 0px;
	}
</style>

<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;">UPTD - TRANSAKSI PEMERIKSAAN AWAL</span>
</div>
<div class="row-fluid">
    <div class="btn-group">
        <button type="button" id="btnCari" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Cari</button>
        <button type="button" id="btnUbah" class="btn btn-warning" disabled><i class="fa fa-lg fa-edit"></i> Ubah</button>
        <button type="button" id="btnSimpan" class="btn btn-success" disabled><i class="fa fa-lg fa-save"></i> Simpan</button>
        <button type="button" id="btnBatal" class="btn btn-danger" disabled><i class="fa fa-lg fa-times"></i> Batal</button>
        <button type="button" id="btnShowSetDefaultVal" class="btn btn-info"><i class="fa fa-lg fa-gear"></i> Pengaturan Nilai <i>Default</i></button>
    </div>
</div>
<div class="row-fluid well">
    <h4>DATA PENDONOR</h4>
    <div class="row-fluid">
        <form id="frmRegDonor" class="form-inline">

            <!-- left column -->
            <div class="span4">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputTglDaftar">Tanggal Registrasi</label>
                    </span>
                    <input id="inputTglDaftar" type="text" name="tglDaftar" class="date-masked input-date" readonly>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputNoKartuDonor">No. Kartu Donor</label>
                    </span>
                    <input id="inputNoKartuDonor" type="text" name="noKartuDonor" class="input-medium" readonly>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputNamaDonor">Nama Donor</label>
                    </span>
                    <input id="inputNamaDonor" type="text" name="namaDonor" disabled>
                </div>

                <div class="row-fluid">
                    <div class="span7">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputTanggalLahir">Tanggal Lahir</label>
                            </span>
                            <input type="text" id="inputTanggalLahir" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalLahir" data-placement="bottom" disabled>
                        </div>
                    </div>
                    <div class="span5">
                        <div class="input-prepend">
                            <span class="add-on">
                                <label for="inputUmurDonor">Umur</label>
                            </span>
                            <input id="inputUmurDonor" type="text" name="umurDonor" class="input-date" readonly>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<div class="row-fluid well">
    <h4>PEMERIKSAAN FISIK & DARAH</h4>
    <div class="row-fluid">
        <form id="frmPeriksaDarah" class="form-inline">
            <div class="span4">
                <!--
                -- HIDDEN INPUT
                -->
                <input type="hidden" id="hiddenNoKartuDonorPeriksaDarah" name="hiddenNoKartuDonorPeriksaDarah">
                <input type="hidden" id="hiddenTrIdPeriksaDarah" name="hiddenTrIdPeriksaDarah">
                <input type="hidden" id="hiddenBarcodeKantongDarah" name="hiddenBarcodeKantongDarah">
                <input type="hidden" id="aksi" name="aksi">

                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputTanggalDonasiTerakhir">Tgl. Donasi Terakhir</label>
                    </span>
                    <div id="dateTanggalDonasiTerakhir" class="input-append date">
                        <input type="text" id="inputTanggalDonasiTerakhir" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalDonasiTerakhir" data-placement="bottom">
                        <span class="add-on">
                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                        </span>
                    </div>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputDonasiKe">Pengambilan Darah ke-</label>
                    </span>
                    <input id="inputDonasiKe" type="text" name="donasiKe" class="input-date integer-masked">
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="selectTempatDonasiTerakhir">Tempat Donasi Terakhir</label>
                    </span>
					<?php dropdownMstUptd('id="selectTempatDonasiTerakhir" name="tempatDonasiTerakhir"'); ?>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="selectKelompokDonorDarah">Lokasi Ambil Darah</label>
                    </span>
					<?php dropdownKelompokDonorDarah('id="selectKelompokDonorDarah" name="kelompokDonorDarah"'); ?>
                </div>
                <div class="row-fluid">
                    <div class="span7 fit-content-height">
                        <div class="input-prepend input-append">
                            <span class="add-on left-col">
                                <label for="inputBeratBadan">Berat Badan</label>
                            </span>
                            <input id="inputBeratBadan" type="text" name="beratBadan" class="input-date integer-masked">
                            <span class="add-on">Kg</span>
                        </div>
                    </div>
                    <div class="span3 fit-content-height">
                        <div class="input-prepend input-append">
                            <span class="add-on right-col">
                                <label for="inputTinggiBadan">Tinggi Badan</label>
                            </span>
                            <input id="inputTinggiBadan" type="text" name="tinggiBadan" class="input-date integer-masked">
                            <span class="add-on">cm</span>
                        </div>
                    </div>
                </div>
				<div class="row-fluid">
					<div class="span7 fit-content-height">
						<div class="input-prepend input-append">
							<span class="add-on left-col">
								<label for="inputSistole">Sistole</label>
							</span>
							<input id="inputSistole" type="text" name="sistole" class="input-date integer-masked">
							<span class="add-on">mmHg</span>
						</div>
					</div>
					<div class="span3 fit-content-height">
						<div class="input-prepend input-append">
							<span class="add-on right-col">
								<label for="inputDiastole">Diastole</label>
							</span>
							<input id="inputDiastole" type="text" name="diastole" class="input-date integer-masked">
							<span class="add-on">mmHg</span>
						</div>
					</div>
				</div>
                <div class="input-prepend input-append">
                    <span class="add-on left-col">
                        <label>Hemoglobin</label>
                    </span>
                    <input id="inputHb" type="text" name="hb" class="input-date decimal-masked">
                    <span class="add-on">g/dl</span>
                </div>				
            </div>
            <div class="span4">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label>Jenis Donor</label>
                    </span>
                    <label class="checkbox">
                        <input id="radioJenisDonorSukarela" type="radio" name="jenisDonor" value="1" checked> Sukarela
                    </label>
                    <label class="checkbox">
                        <input id="radioJenisDonorPengganti" type="radio" name="jenisDonor" value="2"> Pengganti
                    </label>
					<label class="checkbox">
                        <input id="radioJenisDonorSuspect" type="radio" name="jenisDonor" value="3"> <i>Suspect</i>
                    </label>					
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label>Peruntukan</label>
                    </span>
                    <label class="checkbox">
                        <input id="radioTujuanInternal" type="radio" name="tempatTujuanDonor" value="0" checked> Internal Rumah Sakit
                    </label>
                    <label class="checkbox">
                        <input id="radioTujuanEksternal" type="radio" name="tempatTujuanDonor" value="1"> Eksternal
                    </label>
                </div>
                <div id="donorPengganticontainer">
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputNoRmPasien">No. RM Pasien</label>
                        </span>
                        <input id="inputNoRmPasien" type="text" name="noRmPasien" class="input-medium">
                    </div>
                    <button id="btnCariPasien" type="button" class="btn btn-success" data-toggle="modal" data-target="#myModalCariPasien" style="margin-top: -2px;"><i class="fa fa-lg fa-search"></i> Cari</button>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputNamaPasien">Nama Pasien</label>
                        </span>
                        <input id="inputNamaPasien" type="text" name="namaPasien">
                    </div>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputRsPenerima">Rumah Sakit</label>
                        </span>
                        <input type="text" id="inputRsPenerima" name="rsPenerima">
                    </div>
                </div>
				<div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="cbApheresis">Donor <i>Apheresis</i></label>
                    </span>
                    <label class="checkbox">
                        <input id="cbApheresis" type="checkbox" name="apheresis" value="1">
                    </label>
					<?php dropdownJenisDarah('id="selectJenisDarah" name="jenisDarah" class="hide input-medium"', "", FALSE, array(array('column' => 'RJDRH_IS_METODE_APHERESIS', 'value' => '1', 'type' => 'AND'))); ?>
                </div>				
            </div>
            <div class="span4">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="selectGolonganDarah">Golongan Darah</label>
                    </span>
					<?php showDropdownGolongandarah('name="golonganDarahPeriksa" id="selectGolonganDarahPeriksa" required'); ?>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label>Rhesus</label>
                    </span>
                    <label class="checkbox">
                        <input id="radioRhesusPositif" type="radio" name="rhesus" value="1" checked> Positif
                    </label>
                    <label class="checkbox">
                        <input id="radioRhesusNegatif" type="radio" name="rhesus" value="2"> Negatif
                    </label>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label>Status Diterima</label>
                    </span>
                    <label class="checkbox">
                        <input id="cbStatusDiterima" type="checkbox" name="statusDiterima" value="1"> Ya
                    </label>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="selectAlasanDitolak">Alasan Ditolak</label>
                    </span>
					<?php echo dropdownAlasanDitolakUptd('id="selectAlasanDitolak" name="alasanDitolak"', '', TRUE, array('ralsKode' => '13')); ?>
                </div>				
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputKeteranganDitolak">Keterangan Ditolak</label>
                    </span>
                    <input type="text" id="inputKeteranganDitolak" name="keteranganDitolak" required>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="selectDokterUptd">Dokter Pemeriksa</label>
                    </span>
					<?php dropdownDokterUptd('id="selectDokterUptd" name="dokterPemeriksa"'); ?>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <input type="checkbox" id="cbDokterResiden" name="cbDokterResiden" value="1">
                        <label for="cbDokterResiden">Dokter Residen</label>
                    </span>
                    <input type="text" id="inputDokterResiden" name="dokterResiden">
                </div>
            </div>
        </form>
    </div>
</div>
<div class="row-fluid well" style="margin-bottom: 20px;">
    <div class="row-fluid">
        <div class="row-fluid wrapper-judul">
            <div class="span3">
                <h4 class="judul">DAFTAR KUNJUNGAN HARI INI</h4>
            </div>
            <div class="span9">
                <div class="btn-group right" style="margin-top: 6px; ">
                    <button type="button" id="btnReload" class="btn btn-success"><i class="fa fa-lg fa-refresh"></i> Muat Ulang</button>
                </div>
            </div>
        </div>
    </div>
    <div class="row-fluid">
        <div style="position: relative">
            <div class="header_caption ui-widget-header ui-corner-top"></div>
            <div id="tblLoadingAnimationDaftarKunjunganDonor" class="small-spinner" style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
        </div>
        <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
            <table id="tblDaftarKunjunganDonor">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Waktu Registrasi</th>
                        <th>No. Kartu Donor</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Golongan Darah</th>
                        <th>Tanggal Lahir / Umur</th>
                        <th>Status Periksa Darah</th>
                        <th>Alasan Ditolak</th>
                        <th>Alamat Rumah</th>
                        <th>No. HP</th>
                    </tr>
                </thead>
                <tbody id="tbdDaftarKunjunganDonor"></tbody>
            </table>
        </div>
    </div>
</div>

<div id="mdlSetDefaultVal" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="mdlSetDefaultValLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlSetDefaultValLabel">Pengaturan Nilai <i>Default</i></h3>
    </div>
    <div class="modal-body">
        <form id="frmSetDefaultVal" method="POST" action="#" class="form-inline">
            <div class="inputContainer">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="selectKelompokDonorDarahDefault">Lokasi Ambil Darah</label>
                    </span>
					<?php dropdownKelompokDonorDarah('id="selectKelompokDonorDarahDefault" name="kelompokDonorDarahDefault"'); ?>
                </div>
            </div>
        </form>
    </div>
    <div class="modal-footer">
        <div id="containerBtnAksiCariKunjunganDonor">
            <button id="btnSimpanSetDefaultVal" class="btn btn-success"><i class="fa fa-lg fa-save"></i> Simpan</button>
            <button id="btnBatalSetDefaultVal" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
        </div>
    </div>
</div> <!--END OF MODAL-->

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false" data-default-loading-modal="">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="loading-notif" class="label label-important">Sedang memproses data. Mohon tunggu.</span>
    </div>
</div>

<?php $this->load->view('uptd/view_modal_cari_kunjungan_donor'); ?>
<?php
$data['exclude'] = array('04');
$this->load->view('pelayanan/view_pencarian_pasien', $data);
?>

<script type="text/javascript">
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

		var defaultKdd = '<?php echo $this->session->userdata('defaultKdd'); ?>';

		// window init
		initFormPeriksaDarah();
		$('.date-masked').inputmask('d-m-y');
		$('.date').datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			autoclose: true
		});
		$('.integer-masked').inputmask('integer');
		$('.decimal-masked').inputmask('decimal');

		function initFormPeriksaDarah() {

			clearFields('frmRegDonor');
			clearFields('frmPeriksaDarah');
			resetValidationForm('frmPeriksaDarah');
			disableForm('frmPeriksaDarah');

			if (defaultKdd) {
				$('#selectKelompokDonorDarah').val(defaultKdd);
			}

			$('#aksi').val('create');
			$('#inputNoKartuDonor').prop('readonly', true);
			$('#btnUbah').prop('disabled', true);
			$('#btnSimpan').prop('disabled', true);
			$('#btnBatal').prop('disabled', true);

			var $selectJenisDarah = $('#selectJenisDarah');
			var $selectJenisDarahOption = $('#selectJenisDarah').find('option');

			if ($selectJenisDarahOption.length <= 1) {
				$selectJenisDarah.hide();
			} else {
				$selectJenisDarah.show();
			}
		}

		var $tblDaftarKunjunganDonor = $('#tblDaftarKunjunganDonor').DataTable({
			scrollY: "320px",
			scrollX: false,
			//scrollCollapse: true,
			paging: false,
			dom: 'ft',
			ajax: {
				url: '<?php echo site_url('uptd/trans_reg_donor/load_data_reg_today'); ?>',
				type: 'post',
				data: function () {
					return $('#frmFilter').serializeObject();
				}
			},
			columns: [
				{data: null, name: "no"},
				{data: "tglRegKunjungan", className: 'col-center nowrap'},
				{data: "noKartu", className: 'col-center'},
				{data: "namaDonor", className: 'nowrap'},
				{data: "jenisKelamin"},
				{data: "golonganDarahNama"},
				{data: "tglLahirUmur", className: 'nowrap'},
				{
					data: null,
					name: 'statusDiterimaTeks',
					className: '',
					render: function (data, type, full, meta) {
						var addClass = '';
						if (data.statusDiterimaKode == '1') {
							addClass = 'label-success';
						} else if (data.statusDiterimaKode == '0') {
							addClass = 'label-important';
						} else {
							addClass = 'label-info';
						}

						var html = '<span class="labelStatusPeriksa label ' + addClass + '">' + data.statusDiterimaTeks + '</span>';
						return html;
					}
				},
				{data: "keteranganDitolak"},
				{data: "alamat", className: 'nowrap'},
				{data: "noHp", className: 'nowrap'},
				{data: "noKartu", visible: false}
			],
			rowCallback: function (row, data, index) {
				var no = index + 1;

				$(row).find('td:eq(0)').html(no);
			}
		});

		$(document).on('click', '#btnCari', function () {
			$('#mdlCariKunjunganDonor').modal('show');
		});

		$('#btnSimpan').on('click', function () {
			if ($('#frmPeriksaDarah').valid()) {

				// get the complete form include the disabled element
				var form = $('#frmPeriksaDarah').serializeObjectDisabledElement();

				$.ajax({
					url: '<?php echo site_url('uptd/trans_periksa_darah/simpan'); ?>',
					type: 'post',
					dataType: 'json',
					data: form,
					beforeSend: function () {
						showLoadingNotification("Sedang menyimpan. Mohon tunggu..");
					},
					success: function (response) {

						if (response.status) {
							disableForm('frmPeriksaDarah');
							clearFields('frmPeriksaDarah', 'input:hidden');

							// set data to the form
							setDataToFrmPeriksaDarah(response.data);

							$('#btnSimpan').prop('disabled', true);
							$('#btnBatal').prop('disabled', true);

							// reload data kunjungan
							$('#btnReload').click();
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
		});

		$(document).on('click', '#btnReload', function () {
			showLoadingNotification();
			$tblDaftarKunjunganDonor.ajax.reload(function () {

				$tblDaftarKunjunganDonor.columns.adjust();
				hideLoadingNotification();
			});
		});

		$(document).on('click', '#btnBatal', function () {
			initFormPeriksaDarah();
		});

		$(document).on('click', '#btnUbah', function () {

			$.ajax({
				url: "<?php echo site_url('uptd/trans_periksa_darah/editAllowed'); ?>",
				type: 'post',
				dataType: 'json',
				data: {
					hiddenTrIdPeriksaDarah: $('#hiddenTrIdPeriksaDarah').val()
				},
				beforeSend: function () {
					showLoadingNotification("Sedang mengecek izin perubahan data. Mohon tunggu..");
				},
				success: function (response) {
					$('#aksi').val('update');
					enableForm('frmPeriksaDarah');
					$('#btnSimpan').prop('disabled', false);

					if ($('[name="jenisDonor"]:checked').val() == '1' || $('[name="jenisDonor"]:checked').val() == '3') {
							$('#inputNoRmPasien').prop('disabled', true);
							$('#btnCariPasien').prop('disabled', true);
							$('#inputNamaPasien').prop('disabled', true);
					} else {

						$('#inputNoRmPasien').prop('disabled', false);
						$('#btnCariPasien').prop('disabled', false);
						$('#inputNamaPasien').prop('disabled', false);
					}

					if ($('[name="tempatTujuanDonor"]:checked').val() == '1') {

						$('#inputNoRmPasien').prop('disabled', true);
						$('#btnCariPasien').prop('disabled', true);

						$('#inputRsPenerima').prop('disabled', false);
					} else {

						$('#inputRsPenerima').prop('disabled', true);

					}

					if ($('#hiddenBarcodeKantongDarah').val() === '') {
						if ($('[name="statusDiterima"]').is(':checked')) {
							$('#selectAlasanDitolak').prop('disabled', true);
							$('#inputKeteranganDitolak').prop('disabled', true);
						} else {
							$('#selectAlasanDitolak').prop('disabled', false);
							$('#inputKeteranganDitolak').prop('disabled', false);
						}
					} else {
						// jika sudah diterima transaksi di aftap (ada barcode), tidak boleh diubah
						$('[name="statusDiterima"]').prop('disabled', true);
						$('#selectAlasanDitolak').prop('disabled', true);
						$('#inputKeteranganDitolak').prop('disabled', true);
					}


					if ($('[name="cbDokterResiden"]').is(':checked')) {
						$('#inputDokterResiden').prop('disabled', false);
						$('#selectDokterUptd').prop('disabled', true);

					} else {
						$('#selectDokterUptd').prop('disabled', false);
						$('#inputDokterResiden').prop('disabled', true);
					}
					
					if(response.sudahAftap == '1') {
						$('#cbApheresis').prop('disabled', true);
						$('#selectJenisDarah').prop('disabled', true);
					}
				},
				error: function () {
					bootbox.alert("Terjadi kesalahan saat menghubungi server. Hubungi administrator untuk bantuan.");
				},
				complete: function () {
					hideLoadingNotification();
				}
			});			
		});

		$('#tblHasilCariKunjunganDonor tbody').on('click', 'tr', function (e) {
			e.preventDefault();

			var currentTr = $(this);

			// Check if table instance exists
			if (typeof $tblHasilCariKunjunganDonor === 'undefined') {
				console.error('$tblHasilCariKunjunganDonor is not defined');
				return;
			}

			var data = $tblHasilCariKunjunganDonor.row(currentTr).data();

			console.log('Row clicked in trans_periksa_darah, data:', data);

			// Check for no_kartu and tr_id_periksa_darah
			if (data && typeof data.no_kartu !== 'undefined' && data.no_kartu && data.tr_id_periksa_darah) {
				ajaxLoadDataPendonorPeriksaDarah(data.tr_id_periksa_darah);
				$('#mdlCariKunjunganDonor').modal('hide');
			} else {
				console.warn('No valid data in row');
			}

		});

		$(document).on('click', '#tbdDaftarKunjunganDonor tr', function () {
			var currentTr = $(this)
					;

			var rowData = $tblDaftarKunjunganDonor.row(currentTr).data();

			ajaxLoadDataPendonorPeriksaDarah(rowData.trIdPeriksaDarah);
		});

		function ajaxLoadDataPendonorPeriksaDarah(trIdPeriksaDarah) {
			$.ajax({
				url: '<?php echo site_url('uptd/trans_periksa_darah/loadDataPendonorPeriksaDarahById'); ?>',
				type: 'post',
				dataType: 'json',
				data: {
					trIdPeriksaDarah: trIdPeriksaDarah
				},
				beforeSend: function () {
					showLoadingNotification("Sedang memuat data. Mohon tunggu..");
				},
				success: function (response) {
					if (response.status) {
						// prepare the form
						resetValidationForm('frmPeriksaDarah');
						clearFields('frmPeriksaDarah');
						clearFields('frmRegDonor');

						if (response.kunjunganUlang) {

							// set data form info donor
							$('#inputTglDaftar').val(response.data.tglRegKunjungan);
							$('#inputNoKartuDonor').val(response.data.noKartu);
							$('#inputNamaDonor').val(response.data.namaDonor);
							$('#inputTanggalLahir').val(response.data.tglLahir);
							$('#inputUmurDonor').val(response.data.umur);

							// set data form periksa darah
							$('#hiddenNoKartuDonorPeriksaDarah').val(response.data.noKartu);
							$('#hiddenTrIdPeriksaDarah').val(response.data.trIdPeriksaDarah);
							$('#hiddenBarcodeKantongDarah').val(response.data.barcodeKantongDarah);
							$('#aksi').val('create');
							$('#radioJenisDonorSukarela').prop('checked', true);
							$('#selectGolonganDarahPeriksa').val(response.data.golonganDarahKode);

							setDataToFrmPeriksaDarah(response.data);

							// set required / not required
							onChangeStatusDiterima();

							// disable/enable form
							if (!response.data.statusDiterimaKode) {
								enableForm('frmPeriksaDarah');
								$('#btnUbah').prop('disabled', true);
								$('#btnSimpan').prop('disabled', false);
								disableForm('donorPengganticontainer');

								// set default tanggal donasi terakhir untuk data pemeriksaan dengan status belum diproses
								$('#inputTanggalDonasiTerakhir').val(response.data.tglTerimaDarahSebelumnya);
								// set default jumlah donasi terakhir+1 untuk data pemeriksaan dengan status belum diproses
								$('#inputDonasiKe').val(response.data.jmlDonorDarahSebelumnya);
								// set default kelompok donor darah
								if (defaultKdd) {
									$('#selectKelompokDonorDarah').val(defaultKdd);
								}

							} else {

								disableForm('frmPeriksaDarah');
								$('#btnUbah').prop('disabled', false);
								$('#btnSimpan').prop('disabled', true);
							}

							$('#inputTanggalDonasiTerakhir').focus();
						}

						$('#btnBatal').prop('disabled', false);
					} else {
						$('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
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

		$(document).on('change', '[name="jenisDonor"]', function () {
			var $this = $(this);

			if ($this.prop('id') == 'radioJenisDonorSukarela') {
				if ($this.is(':checked')) {
					disableForm('donorPengganticontainer');
					clearFields('donorPengganticontainer');
				}
			} else if ($this.prop('id') == 'radioJenisDonorPengganti' || $this.prop('id') == 'radioJenisDonorSuspect') {
				if ($this.is(':checked')) {
					if ($('#radioTujuanInternal').is(':checked')) {
						initRadioTujuanInternal();
					} else if ($('#radioTujuanEksternal').is(':checked')) {
						initRadioTujuanEksternal();
					}
				}
			}
		});

		$(document).on('change', '[name="tempatTujuanDonor"]', function () {
			var $this = $(this);

			if ($this.prop('id') == 'radioTujuanInternal') {
				if ($('#radioJenisDonorPengganti').is(':checked') || $('#radioJenisDonorSuspect').is(':checked')) {
					initRadioTujuanInternal();
				}
			} else if ($this.prop('id') == 'radioTujuanEksternal') {
				if ($('#radioJenisDonorPengganti').is(':checked') || $('#radioJenisDonorSuspect').is(':checked')) {
					initRadioTujuanEksternal();
				}
			}
		});

		function initRadioTujuanInternal() {
			$('#inputNoRmPasien').prop('disabled', false);
			$('#btnCariPasien').prop('disabled', false);
			$('#inputNamaPasien').prop('disabled', false);
			$('#inputRsPenerima').prop('disabled', true);
			$('#inputNamaPasien').val('');
			$('#inputRsPenerima').val('');

			$('#inputNoRmPasien').focus();
		}

		function initRadioTujuanEksternal() {
			$('#inputNoRmPasien').prop('disabled', true);
			$('#btnCariPasien').prop('disabled', true);
			$('#inputNamaPasien').prop('disabled', false);
			$('#inputRsPenerima').prop('disabled', false);

			$('#inputNoRmPasien').val('');
			$('#inputNamaPasien').val('');

			$('#inputNamaPasien').focus();
		}

		$(document).on('change', '#cbStatusDiterima', function () {
			onChangeStatusDiterima();
		});

		function onChangeStatusDiterima() {
			var $this = $('#cbStatusDiterima');

			if ($this.is(':checked')) {
				$('#selectAlasanDitolak').prop('disabled', true);
				$('#selectAlasanDitolak').prop('required', false);
				$('#selectAlasanDitolak').val('');

				$('#inputKeteranganDitolak').prop('disabled', true);
				$('#inputKeteranganDitolak').prop('required', false);
				$('#inputKeteranganDitolak').val('');
			} else {
				$('#selectAlasanDitolak').prop('disabled', false);
				$('#selectAlasanDitolak').prop('required', true);

				$('#inputKeteranganDitolak').prop('disabled', false);
				$('#inputKeteranganDitolak').prop('required', true);
			}
		}


		$(document).on('click', 'tbody#data_cari_kunjungan_pasien tr', function () {
			var $this = $(this)
					, noRm = $this.attr('norm')
					, namaPasien = $this.find('td:eq(4)').text()
					;

			$('#inputNoRmPasien').val(noRm);
			$('#inputNamaPasien').val(namaPasien);

			$('#myModalCariPasien').modal('hide');

		});

		$('#myModalCariPasien').ajaxStart(function () {
			showLoadingNotification('Sedang memuat data. Mohon tunggu..');
		});

		// AKSI LOAD/CHECK RM ON KEYDOWN
		$(document).on("keydown", "#inputNoRmPasien", function (event) {
			if (event.keyCode == 13) {
				var val = $('#inputNoRmPasien').val();
				if (val.length) {
					var rm = rmFormater(val);

					loadDataPasien(rm);

					event.preventDefault();
					return false;
				}
			}
		});

		function loadDataPasien(noRm) {
			$.ajax({
				url: "<?php echo site_url('registrasi/reg_rawat_jalan/loadDataPasien'); ?>",
				type: 'post',
				data: {key: noRm},
				dataType: 'json',
				beforeSend: function () {
					showLoadingNotification("Sedang memuat data. Mohon tunggu..");
				},
				error: function (xhr, status) {
					bootbox.alert('No. RM tidak ditemukan');
					var getRm = $("#inputNormPasien").val();
					var newVal = setRmSeparator(getRm);
					$("#inputNoRmPasien").val(newVal);
					$("#inputNoRmPasien").focus();
				},
				success: function (str) {
					if (str != '') {

						var getRm = str['norm']
								, newVal = setRmSeparator(getRm)
								;

						$('#inputNoRmPasien').val(newVal);
						$("#inputNamaPasien").val(str['nama']);

					} else {
						bootbox.alert('Nomor RM tidak ditemukan', function (event) {
							var getRm = $("#inputNoRmPasien").val();

							var pad = "00000000";
							var paddedRm = pad.substring(0, pad.length - getRm.length) + getRm;

							newVal = setRmSeparator(paddedRm);
							$("#inputNoRmPasien").val(newVal);
							$('#inputNoRmPasien').focus();
						});
					}
				},
				complete: function () {
					hideLoadingNotification();
				}
			});
		}

		function setDataToFrmPeriksaDarah(data) {
			$('#inputTanggalDonasiTerakhir').val(data.tglDonasiTerakhir);
			$('#inputDonasiKe').val(data.donasiKe);
			$('#selectTempatDonasiTerakhir').val(data.tempatDonasiTerakhirKode);
			$('#selectKelompokDonorDarah').val(data.kelompokDonorDarahKode);
			$('#inputBeratBadan').val(data.beratBadan);
			$('#inputTinggiBadan').val(data.tinggiBadan);
			$('#inputSistole').val(data.sistole);
			$('#inputDiastole').val(data.diastole);

			if (data.jenisDonor == '1') {
				$('#radioJenisDonorSukarela').prop('checked', true);
			} else {
				if (data.jenisDonor == '2') {
					$('#radioJenisDonorPengganti').prop('checked', true);
				} else if ((data.jenisDonor == '3')) {
					$('#radioJenisDonorSuspect').prop('checked', true);
				}

				$('#inputNoRmPasien').prop('disabled', false);
				$('#btnCariPasien').prop('disabled', false);
			}

			if (data.isLuarRs == '1') {
				$('#radioTujuanEksternal').prop('checked', true);
				$('#inputNoRmPasien').prop('disabled', true);
				$('#btnCariPasien').prop('disabled', true);

				$('#inputNamaPasien').prop('disabled', false);
				$('#inputRsPenerima').prop('disabled', false);
			} else {
				$('#radioTujuanInternal').prop('checked', true);
				$('#inputNamaPasien').prop('disabled', true);
				$('#inputRsPenerima').prop('disabled', true);

			}
			$('#inputNoRmPasien').val(data.noRmPasien);
			$('#inputNamaPasien').val(data.namaPasien);
			$('#inputRsPenerima').val(data.rsPenerima);
			$('#inputHb').val(data.hb);

			$('#selectGolonganDarahPeriksa').val(data.golonganDarahPeriksaKode);

			if (data.rhesus == '1') {
				$('#radioRhesusPositif').prop('checked', true);
			} else {
				$('#radioRhesusNegatif').prop('checked', true);
			}

			if (data.statusDiterimaKode == '1') {
				$('#cbStatusDiterima').prop('checked', true);
				$('#selectAlasanDitolak').prop('disabled', true);
				$('#inputKeteranganDitolak').prop('disabled', true);
			} else {
				$('#selectAlasanDitolak').prop('disabled', false);
				$('#inputKeteranganDitolak').prop('disabled', false);
			}

			$('#selectAlasanDitolak').val(data.alasanDitolak);
			$('#inputKeteranganDitolak').val(data.keteranganDitolak);
			if (data.isResidenPeriksaDarah == '1') {
				$('#cbDokterResiden').prop('checked', true);
				$('#inputDokterResiden').val(data.namaDokterPeriksaDarah);
				$('#inputDokterResiden').prop('disabled', false);
				$('#selectDokterUptd').prop('disabled', true);

			} else {
				$('#selectDokterUptd').val(data.kodeDokterPeriksaDarah);
				$('#selectDokterUptd').prop('disabled', false);
				$('#inputDokterResiden').prop('disabled', true);
			}
			if (data.statusApheresis == '1') {
				$('#cbApheresis').prop('checked', true);
			} else {
				$('#cbApheresis').prop('checked', false);
			}

			if (data.jenisDarahKode) {
				$('#selectJenisDarah').val(data.jenisDarahKode);
			} else {
				$('#selectJenisDarah').val($('#selectJenisDarah option:first').val());
			}
		}

		$(document).on('change', '#selectDokterUptd', function () {
			$('#cbDokterResiden').prop('checked', false);

			$('#inputDokterResiden').val('');
			$('#inputDokterResiden').prop('disabled', true);
		});

		$(document).on('change', '#cbDokterResiden', function () {
			var $this = $(this);
			if ($this.is(':checked')) {
				$('#selectDokterUptd').val($('#selectDokterUptd option:first').val());
				$('#selectDokterUptd').prop('disabled', true);
				$('#inputDokterResiden').prop('disabled', false);
				$('#inputDokterResiden').focus();

			} else {
				$('#selectDokterUptd').prop('disabled', false);
				$('#inputDokterResiden').prop('disabled', true);
				$('#inputDokterResiden').focus();
			}

		});

		$(document).on('click', '#btnShowSetDefaultVal', function () {
			$('#mdlSetDefaultVal').modal('show');

			// set current default to the form
			$('#selectKelompokDonorDarahDefault').val(defaultKdd);
		});

		$(document).on('click', '#btnSimpanSetDefaultVal', function () {
			$.ajax({
				url: '<?php echo site_url('uptd/trans_periksa_darah/setDefaultVal'); ?>',
				type: 'post',
				data: $('#frmSetDefaultVal').serializeObject(),
				success: function (response) {
					window.location = '<?php echo site_url('uptd/trans_periksa_darah') ?>';
				}
			});

		});

		$(document).on('click', '#cbApheresis', function () {
			var $this = $(this)
					;

			if ($this.is(':checked')) {
				$('#selectJenisDarah').prop('required', true);
			} else {
				$('#selectJenisDarah').prop('required', false);
			}
		});

		$(document).on('change', '#selectJenisDarah', function () {
			var $this = $(this)
					;

			if ($this.val()) {
				$('#cbApheresis').prop('checked', true);
			} else {
				$('#cbApheresis').prop('checked', false);
			}
		});

	}); // end of document ready
</script>
<script type="text/css" src="<?php echo base_url() ?>assets/css/global/global-function.css"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>