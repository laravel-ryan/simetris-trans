<?php
/**
 * View for Transaksi Distribusi Labu Darah
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 17-01-2017  Tri Adi          Initial
 */
?>

<!--style-->
<style>
    .uppercase {
        text-transform: uppercase;
    }
    .handsontable .currentRow {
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
        width: 100%;
    }
    h4.judul {
        display: inline-block;
        margin: 10px;
        padding: 0px;
        color: #FFFFFF;
    }
    .input-num {
        text-align: right;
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
    /*****END OF DATATABLE\'S STYLE***/

    .modal-medium-width{
        width: 850px !important;
        /* must be half of the width */
        margin-left: -425px;
    }
    .modal-large-width{
        width: 1280px !important;
        /* must be half of the width */
        margin-left: -640px;
    }
    .nowrap {
        white-space: nowrap;
    }

    .input-prepend .left-col {
        margin-bottom: 2px;
        text-align: left;
    }
    .col-small {
        width: 80px !important;
    }
    .col-medium {
        width: 100px !important;
    }
    .col-large {
        width: 130px !important;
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

	div.div-flexbox {
		display: -webkit-flex;
		display: -ms-flexbox;
		display: flex;
	}
	.div-flexbox .col:first-child {
		width: 100%;
		/*height: 200px;*/
		margin: auto;
	}	
	.div-flexbox .col:not(first-child) {
		width: 100%;
		margin-left: 20px;
	}
</style>

<!--judul-->
<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;">UPTD - TRANSAKSI PERMINTAAN LABU DARAH</span>
</div>

<div class="row-fluid">
    <div class="btn-group">
        <button type="button" id="btnCari" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Cari Data Pasien</button>
        <button type="button" id="btnCariWo" class="btn btn-success"><i class="fa fa-lg fa-search"></i> Cari Data WO</button>
    </div>
</div>
<div class="row-fluid well">
    <h4>DATA PASIEN</h4>
    <div class="row-fluid">
		<div class="div-flexbox">
			<div class="span9">
				<form id="frmPasien" class="form-inline">
					<div class="span6">
						<div class="input-prepend">
							<span class="add-on left-col col-large">
								<label for="inputNoReg">No. Registrasi</label>
							</span>
							<input type="text" id="inputNoReg" name="inputNoReg" class="input-medium" readonly>
							<input type="hidden" id="inputNoWo" name="inputNoWo" readonly>
							<input type="hidden" id="inputIdWo" name="inputIdWo"  readonly>
							<input type="hidden" id="input_general_norm" name="input_general_norm"  readonly>
							<input type="hidden" id="input_general_kode_kunjungan" name="input_general_kode_kunjungan" readonly>
							<input type="hidden" id="input_general_noreg" name="input_general_noreg" readonly>
							<input type="hidden" id="input_general_kode_poli" name="input_general_kode_poli" readonly>
							<input type="hidden" id="input_general_nama_poli" name="input_general_nama_poli" readonly>
							<input type="hidden" id="input_general_kode_ruang_rawat" name="input_general_kode_ruang_rawat" readonly>
							<input type="hidden" id="InputKodeGolonganDarah" name="InputKodeGolonganDarah" readonly>
						</div>
						<div class="input-prepend">
							<span class="add-on left-col col-large">
								<label for="inputTglReg">Tanggal Registrasi</label>
							</span>
							<input id="inputTglReg" type="text" name="inputTglReg" class="input-date" readonly>
							&nbsp;&nbsp;
							<input id="inputJamReg" type="text" name="inputJamReg" class="input-date" readonly>
						</div>
						<div class="input-prepend">
							<span class="add-on left-col col-large">
								<label for="inputNoRm">No. RM / Nama Pasien</label>
							</span>
							<input id="inputNoRm" type="text" name="inputNoRm" class="input-date" readonly>
							&nbsp;&sol;&nbsp;
							<input id="inputNamaPasien" type="text" name="inputNamaPasien" class="input-medium" readonly>
						</div>
						<div class="input-prepend">
							<span class="add-on left-col col-large">
								<label for="inputUmur">Tgl Lahir / Umur</label>
							</span>
							<input id="inputTglLahir" type="text" name="inputTglLahir" class="input-date" readonly>
							&nbsp;&sol;&nbsp;
							<input id="inputUmur" type="text" name="inputUmur" class="input-small" readonly>
						</div>
						<div class="input-prepend">
							<span class="add-on left-col col-large">
								<label for="inputGolDarah">Gol. Darah / Rhesus</label>
							</span>
							<?php showDropdownGolongandarah('name="inputGolDarah" id="inputGolDarah" class="input-mini" disabled'); ?>
							&nbsp;&sol;&nbsp;
							<input id="inputRhesus" type="text" name="inputRhesus" class="input-mini" readonly>
						</div>				

					</div>
					<div class="span6">
						<div class="input-prepend">
							<span class="add-on left-col col-large">
								<label for="inputDokterDpjp">Dokter DPJP</label>
							</span>
							<input id="inputDokterDpjp" type="text" name="inputDokterDpjp" class="input-xlarge" readonly>
							<input id="inputKodeDokterDpjp" type="hidden" name="inputKodeDokterDpjp"value="" >
						</div>
						<div class="input-prepend">
							<span class="add-on left-col col-large">
								<label for="inputCaraBayar">Cara Bayar</label>
							</span>
							<input id="inputCaraBayar" type="text" name="inputCaraBayar" class="input-xlarge" readonly>
						</div>
						<div class="input-prepend">
							<span class="add-on left-col col-large">
								<label for="inputRuanganTerakhir">Ruangan Terakhir</label>
							</span>
							<input id="inputRuanganTerakhir" type="text" name="inputRuanganTerakhir" class="input-xlarge" readonly>
						</div>
						<div class="input-prepend">
							<span class="add-on left-col col-large">
								<label for="inputAlamat">Alamat</label>
							</span>
							<input id="inputAlamat" type="text" name="inputAlamat" class="input-xlarge" readonly>
						</div>
					</div>
				</form>
			</div>
			<!-- <div class="col">
				<form id="frmTransWo" class="form-inline">
					<div class="input-prepend">
						<span class="add-on left-col col-large">
							<label for="inputRuang">Ruangan</label>
						</span>
						<select id="inputRuang" type="text" name="inputRuang" class="input-large" disabled>
							<?php //echo showDropdownPoliklinikByLevel('3', '...'); ?>
						</select>
					</div>
					<div class="input-prepend">
						<span class="add-on left-col col-large">
							<label for="inputDokter">Dokter Pengirim</label>
						</span>
						<?php //echo form_dropdown('inputDokter', getDataDokter('', '...'), '', ' class="input-large" id="inputDokter" disabled'); ?>
					</div>
				</form>
			</div> -->
			<div class="span3">
				<div id="containerInfoReaksi" class="alert alert-block alert-success hide">
					<h4 class="alert-heading">Info Reaksi Transfusi</h4>
					<p id="teksInfoReaksi" style="margin-top: 10px;">Tidak ada reaksi</p>
				</div>			
			</div>
		</div>
	</div>
</div>
<div class="row-fluid well">
	<?php $this->load->view('uptd/view_tab_wo_labu_darah.php') ?>
</div>

<!--modal loading-->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false" data-default-loading-modal="">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="loading-notif" class="label label-important">Sedang memproses data. Mohon tunggu.</span>
    </div>
</div>
<!--modal cari pasien-->
<?php $this->load->view('uptd/view_modal_cari_wo_distribusi'); ?>
<!--modal cari wo-->
<?php $this->load->view('uptd/view_modal_cari_wo_distribusi_by_wo'); ?>

<?php $this->load->view('uptd/view_notif_cito_tanpa_crossmatch'); ?>
<!--script utama-->
<script type="text/javascript">

	var $tblHasil;
	var toastr;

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

		initForm();
		$('.date-masked').inputmask('d-m-y');
		$('.date').datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			autoclose: true
		});
		$('.hour').datetimepicker({
			format: 'hh:mm:ss',
			pickDate: false,
			autoclose: true
		});
		$(document).on('focus', '.date-masked', function () {
			$(this).mask("99-99-9999");
		});
		$(document).on('focus', '.hour-masked', function () {
			$(this).mask("99:99:99");
		});

		function initForm() {
			clearFields('frmPasien');
			$('#btnTambahWOLabuDarah').prop('disabled', true);
			$('#btnSimpanWOLabuDarah').prop('disabled', true);
		}

	}); // end of document ready

	$(document).on('blur', '.noRm', function () {
		if($(this).val()) {
			$(this).val(setRmSeparator(rmFormater($(this).val().split('.').join(''))));
		}
	});

	$(document).on('click', '#btnCari', function () {
		$('#judulWo').text('Pencarian Data Pasien');
		$('#mdlPencarian').modal('show');
	});

	$(document).on('click', '#btnCariWo', function () {
		$('#mdlPencarianWo').modal('show');
	});

</script>

<!--script cari pasien-->
<script type="text/javascript">

	var $tblHasilPencarian;

	$(document).ready(function () {
		// set to global variable
		$tblHasilPencarian = $('#tblHasilPencarian').DataTable({
			scrollY: "200px",
			scrollX: false,
			paging: false,
			bFilter: true,
			dom: 't',
			ajax: {
				url: '<?php echo site_url('uptd/trans_permintaan/cariDataPasien'); ?>',
				type: 'post',
				data: function () {
					return $('#frmPencarian').serializeObject();
				}
			},
			columns: [
				{data: null, name: "no"},
				{data: "noreg", className: 'col-center'},
				{data: "tgl_reg", className: 'col-center'},
				{data: "no_wo", className: 'col-center'},
				{data: "norm", className: 'col-center'},
				{data: "nama"},
				{data: "ruang"},
				{data: "kamar"},
				{data: "kelas"},
				{data: "id_kunj", "visible": false},
				{data: "id_wo", "visible": false},
				{data: "no_wo", "visible": false},
				{data: "tgl_wo", "visible": false},
				{data: "jam_wo", "visible": false},
				{data: "tgl_lahir", "visible": false},
				{data: "umur", "visible": false},
				{data: "alamat", "visible": false},
				{data: "goldar", "visible": false},
				{data: "rhesus", "visible": false},
				{data: "komp_darah", "visible": false},
				{data: "jml_req", "visible": false},
				{data: "jml_dist", "visible": false},
				{data: "ruang_kode", "visible": false},
				{data: "dokter", "visible": false},
				{data: "tgl_dist", "visible": false},
				{data: "jam_dist", "visible": false},
				{data: "pengambil", "visible": false}
			],
			rowCallback: function (row, data, index) {
				var no = index + 1;
				$(row).find('td:eq(0)').html(no);
			}
		});
	});

	$(document).on('click', '#btnSubmitPencarian', function () {
		$('#tblLoadingAnimationHasilPencarian').show();
		$tblHasilPencarian.ajax.reload(function (response) {
			if (!response.status) {
				toastr.error(response.msg);
			}

			$('#tblLoadingAnimationHasilPencarian').hide();
		});
	});

	$(document).on('click', '#tblHasilPencarian tr', function () {
		var $tr = $(this);
		var data = $tblHasilPencarian.row($tr).data();

		if (data && typeof data.id_kunj !== 'undefined') {
			clearFields('frmPasien');

			saveDataPasien(data);

			$('#inputDokterDpjp').val(data.dokter_dpjp);
			$('#inputRuanganTerakhir').val(data.ruang_terakhir);
			$('#inputNamaPasien').val(data.nama);
			$('#inputUmur').val(data.umur);
			$('#inputTglLahir').val(data.tgl_lahir);
			$('#inputAlamat').val(data.alamat_lengkap);
			$('#inputNoRm').val(data.norm);

			$('#inputDokterDpjp').val(data.dokter_dpjp);
			$('#inputKodeDokterDpjp').val(data.kode_pegawai_dpjp);

			$('#inputCaraBayar').val(data.cara_bayar);

			$('#inputIdWo').val(data.id_wo);
			$('#inputNoWo').val(data.no_wo);
			$('#inputNoReg').val(data.noreg);

			var register = data.tgl_jam_reg ? data.tgl_jam_reg.split(' ') : '';
			var tglReg = register ? register[0] : '';
			var jamReg = register ? register[1] : '';
			$('#inputTglReg').val(tglReg);
			$('#inputJamReg').val(jamReg);
			$('#inputGolDarah').val(data.goldar);
			$('#inputRhesus').val(data.rhesus_nama);

			$('#inputRuang').val(data.ruang_kode);
			$('#inputDokter').val(data.dokter);

			$('#input_general_norm').val(data.norm);
			$('#input_general_kode_kunjungan').val(data.id_kunj);
			$('#input_general_noreg').val(data.noreg);
			$('#input_general_nama_poli').val(data.ruang);
			$('#input_general_kode_poli').val(data.ruang_kode);
			$('#input_general_kode_ruang_rawat').val(data.id_tr_ruang_rawat);
			$('#InputKodeGolonganDarah').val(data.goldar);
			$('#hiddenKodeGolonganDarah').val(data.goldar);
			$('#hiddenKodeRhesus').val(data.rhesus);

			setDataWo();
			if (parseInt(data.id_wo) > 0) { //sudah ada WO
				$('#inputTglDistribusi').val((data.tgl_dist === null) ? getServerDate() : data.tgl_dist);
				$('#inputJamDistribusi').val((data.jam_dist === null) ? getServerTime() : data.jam_dist);
			} else { //belum ada WO
				$('#inputKomponenDarah').val('');
				$('#inputJmlPermintaan').val('0');
				$('#inputJmlDistribusi').val('0');
			}
			$('#btnTambahWOLabuDarah').prop('disabled', false);
			$('#btnSimpanWOLabuDarah').prop('disabled', false);
			$('#mdlPencarian').modal('hide');

			var paramsInfoReaksi = {
				noRm: data.norm
			};
			ajaxLoadInfoReaksiTransfusi(paramsInfoReaksi);
		}

	});

	function saveDataPasien(data){
		$.ajax({
			url: "<?php echo site_url('uptd/trans_permintaan/save_data_pasien') ?>",
			type: 'post',
			dataType: 'json',
			data: data,
			success: function (resp) {
				console.log(resp);
			}
		});

	}

	function setDataWo() {
		$('#tblLoadingAnimationHasilPencarian').show();
		$.ajax({
			url: "<?php echo site_url('uptd/trans_permintaan/cariDataTransWo') ?>",
			type: 'post',
			dataType: 'json',
			data: {idKunj: $('#input_general_kode_kunjungan').val()},
			success: function (resp) {
				from = resp['from'];
				if (resp['data'].length > 0) {
					$("#dataWOLabuDarah").empty();
					loadDataWOLabuDarah(resp['data']);
					$("#dataSampleWOLabuDarah").empty();
					$("#dataDetailWOLabuDarah").empty();
					if (resp['data'][0]['noreg'].substring(0,2) === '02') {
						cekStatusBayar(resp['data'][0]['strKodeBayar']);						
					}
				} else {

					$("#dataWOLabuDarah").empty();
					$("#dataSampleWOLabuDarah").empty();
					$("#dataDetailWOLabuDarah").empty();
				}

				$('#idTransLabuDarahSample').val('');
				$('#btnTambahSampleWOLabuDarah').prop('disabled', true);
				$('#btnSimpanSampleWOLabuDarah').prop('disabled', true);

				$('#tblLoadingAnimationHasilPencarian').hide();
				$('#tblLoadingAnimationHasilPencarianWo').hide();
			}
		});
	}

	function cekStatusBayar(strKodeBayar) {
		var arrKodeBayar = strKodeBayar.split('|');
		if ($.inArray('10', arrKodeBayar) != -1 || $.inArray('14', arrKodeBayar) != -1) {
			$('#btnTambahWOLabuDarah').prop('disabled', true);
			$('#btnSimpanWOLabuDarah').prop('disabled', true);
		} else {
			$('#btnTambahWOLabuDarah').prop('disabled', false);
			$('#btnSimpanWOLabuDarah').prop('disabled', false);
		}
	}

	$(document).on('click', '#tblHasilPencarianWo tr', function () {
		var $tr = $(this);
		var data = $tblHasilPencarianWo.row($tr).data();

		if (data && typeof data.idKunj !== 'undefined') {
			clearFields('frmPasien');
			$.ajax({
				url: "<?php echo site_url('uptd/trans_permintaan/loadDataPasien2') ?>",
				type: 'post',
				dataType: 'json',
				data: {noRm:data.noRm},
				success: function (resp) {
					$('#inputDokterDpjp').val(resp.dokter_dpjp_terakhir);
					$('#inputRuanganTerakhir').val(resp.ruang_terakhir);
					$('#inputNamaPasien').val(resp.nama);
					$('#inputUmur').val(resp.umur);
					$('#inputTglLahir').val(resp.tgl_lahir);
					$('#inputAlamat').val(resp.alamat);
					$('#inputNoRm').val(resp.no_rm);
				}
			});
			$('#inputCaraBayar').val(data.caraBayar);
			$('#inputIdWo').val(data.idWo);
			idLabuDipilih = data.idWo;
			$('#inputNoWo').val(data.noWo);
			$('#inputNoReg').val(data.noRegistrasi);

			var register = data.tanggaljamRegistrasi ? data.tanggaljamRegistrasi.split(' ') : '';
			var tglReg = register ? register[0] : '';
			var jamReg = register ? register[1] : '';
			$('#inputTglReg').val(tglReg);
			$('#inputJamReg').val(jamReg);
			$('#inputGolDarah').val(data.golDarahKodeMpas);
			$('#inputRhesus').val(data.rhesusMpas);

			$('#inputRuang').val(data.kodeRuang);
			$('#inputDokter').val(data.kodeDokter);

			$('#input_general_norm').val(data.noRm);
			$('#input_general_kode_kunjungan').val(data.idKunj);
			$('#input_general_noreg').val(data.noRegistrasi);
			$('#input_general_nama_poli').val(data.namaRuang);
			$('#input_general_kode_poli').val(data.kodeRuang);
			$('#input_general_kode_ruang_rawat').val(data.kodeRuangRawat);
			$('#InputKodeGolonganDarah').val(data.golDarah);
			$('#hiddenKodeGolonganDarah').val(data.golDarahKode);
			$('#hiddenKodeRhesus').val(data.rhesusKode);
			
			setDataWo();
			if (parseInt(data.idWo) > 0) { //sudah ada WO
				$('#inputTglDistribusi').val((data.tanggalDist === null) ? getServerDate() : data.tanggalDist);
				$('#inputJamDistribusi').val((data.jamDist === null) ? getServerTime() : data.jamDist);
			} else { //belum ada WO
				$('#inputKomponenDarah').val('');
				$('#inputJmlPermintaan').val('0');
				$('#inputJmlDistribusi').val('0');
			}
			$('#btnTambahWOLabuDarah').prop('disabled', false);
			$('#btnSimpanWOLabuDarah').prop('disabled', false);
			$('#mdlPencarianWo').modal('hide');

			var paramsInfoReaksi = {
				noRm: data.noRm
			};
			ajaxLoadInfoReaksiTransfusi(paramsInfoReaksi);
		}
	});

</script>

<!--script tab WO-->

<link rel="stylesheet" href="<?php echo base_url() ?>assets/css/global/global-function.css">
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>