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
    .currentRow, .handsontable .currentRow {
        /*background-color: rgba(82, 168, 236, 0.8);*/
        /*background-color: rgba(203, 77, 53, 0.98) !important;*/
        /*background-color: rgba(186, 74, 222, 0.88) !important*/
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

    #tblUsulanCuti tbody td:nth-child(n+7):nth-last-child(n+8) {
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

	#tblUsulanCuti label {
		margin-top: 1px;
		margin-bottom: 0px;
	}
</style>
<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;">SDM - <i>MONITORING</i> CUTI</span>
</div>
<!--<div class="row-fluid">
        <div class="btn-group">
                <button type="button" id="btnTambahUsulanCuti" class="btn btn-primary"><i class="fa fa-lg fa-plus"></i> Tambah Data Cuti</button>
        </div>
</div>-->

<div class="row-fluid well">
    <div class="span12">
        <form id="frmFilterMonitoringCuti" onsubmit="return false;">
            <table id="tblFilterCariDataUsulanCutiPegawai" style="margin-top: 5px;">
                <tr>
                    <td><label for="inputNamaCariDataRiwayatUsulanCuti">Nama</label></td>
                    <td>
                        <input type="text" id="inputNamaCariDataRiwayatUsulanCuti" name="namaCariDataRiwayatUsulanCuti">
                    </td>
                    <td><label for="inputHandKeyCariDataRiwayatUsulanCuti">Pin Handkey</label></td>
                    <td>
                        <input type="text" id="inputHandKeyCariDataRiwayatUsulanCuti" name="handKeyCariDataRiwayatUsulanCuti" class="input-date">
                    </td>
                    <td><label for="satkerCariDataRiwayatUsulanCuti">Satuan Kerja</label></td>
                    <td>
						<?php showDropdownSatkerByUserPrivilege('name="satkerCariDataRiwayatUsulanCuti[]" id="selectSatkerCariDataRiwayatUsulanCuti" multiple placeholder="-- Pilih Satker --"'); ?>
                    </td>
                    <td>Periode</td>
                    <td>
						<?php dropdownBulan('id="selectBulanCariDataRiwayatusulanCuti" name="bulanCariDataRiwayatusulanCuti" class="input-small"'); ?>
                    </td>
                    <td>
						<?php dropdownTahun('id="selectTahunCariDataRiwayatusulanCuti" name="tahunCariDataRiwayatusulanCuti" class="input-small"', array('addYear' => 1), date("Y")); ?>
                    </td>
                    <td>
                        <button type="button" id="btnCariUsulanCuti" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Cari</button>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

<div class="row-fluid well">
    <div class="row-fluid wrapper-judul">
        <div class="span3">
            <h4 class="judul">MONITORING CUTI PEGAWAI</h4>
        </div>
        <div class="span9">
            <div class="btn-group right" style="margin-top: 6px; ">
            </div>
        </div>
    </div>
    <table id="tblUsulanCuti" class="table table-bordered" style="width: 100%;"></table>
    <div style="margin-top: 12px;">
        <span>Keterangan: </span>
        <span class="label usulan-belum-verifikasi">Menunggu Persetujuan</span>
        <span class="label usulan-disetujui">Disetujui</span>
	</div>	
</div>

<div id="mdlSetStatus" class="modal hide fade modal-center modal-mini" tabindex="-1" role="dialog" aria-labelledby="mdlSetStatus" aria-hidden="true" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="judulSetStatus">Tanggal </h3>
    </div>
    <div class="modal-body">
        <div class="row-fluid well">
            <form id="frmSetStatus" class="form-inline" onsubmit="return false;">
                <table>
                    <tr>
                        <td>Tanggal</td>
                        <td>
							<input type="hidden" id="jenisStatus" name="jenisStatus">
							<input type="hidden" id="nilaiStatus" name="nilaiStatus">
							<div id="dateTanggalStatus" class="input-append date">
								<input class="input-date date-masked" value="" data-autoclose="false" data-format="dd-mm-yyyy" type="text" name="tanggalStatus" id="inputTanggalStatus" data-placement="bottom" required>
								<span class="add-on">
									<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
								</span>
							</div>
                        </td>
                        <td style="text-align: right;">
                            <button type="button" id="btnSimpanStatus" name="simpanStatus" class="btn btn-primary"><i class="fa fa-lg fa-save"></i> Simpan</button>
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
<script type="text/javascript">
    let loginAsSuperAdmin = '<?php echo $loginAsSuperAdmin; ?>';
    let loginAsSupervisorCuti = '<?php echo $loginAsSupervisorCuti; ?>';
    let userBatalCuti = '<?php echo $userBatalCuti; ?>';
    let globalCurrentSelectedRow = null;
    let $tblUsulanCuti = null;

    $(document).ready(function () {

		// window init 
		$('.date-masked').val(getServerDate());
		$('.date').datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			autoclose: true
		});

		let tblUsulanCutiInitialized = false;
		$tblUsulanCuti = $('#tblUsulanCuti').DataTable({
			scrollY: "520px",
			scrollX: true,
			paging: false,
			//order: [[0, "asc"]],
			dom: 't',
			ajax: {
			url: '<?php echo site_url('sdm/monitoring_cuti/loadDataRiwayatUsulanCuti'); ?>',
			type: 'post',
			dataType: 'json',
			data: function (data, settings) {

				// to prevent to be executed on document ready
				if (tblUsulanCutiInitialized) {
				let frm = $('#frmFilterMonitoringCuti').serializeObject()
					, result = $.extend({}, frm, data);
				;
				return result;
				}
			}
			},
			columns: [
				{data: null, title: "", className: 'dt-center nowrap', orderable: false},
				{data: "TANGGAL_PENGAJUAN", title: "<b>TANGGAL<br>PENGAJUAN</b>", className: 'dt-center nowrap', orderData: 13},
				{
					data: 'STATUS_SAMPAI_SDM',
					title: "BERKAS<br>SAMPAI",
					className: 'dt-left nowrap',
					orderable: false,
					render: function (data, type, row, meta) {
						let attr = '';
						let tanggal = '';
						
						if(data == '1') {
							attr = ' checked';
						}

						if(row.TANGGAL_SAMPAI_SDM) {
							tanggal = row.TANGGAL_SAMPAI_SDM;
						}
						let html = "";
						if(row.KODE_STATUS_VERIF == '1') {
							html = '<label><input type="checkbox" class="chkIsSampaiSdm"' + attr + '> ' + tanggal + '</label> ';
						}
						return html;
					}
				},
				{
					data: 'STATUS_SETUJU_DIR',
					title: "APPROVE<br>DIR. SDM",
					className: 'dt-left nowrap',
					orderable: false,
					render: function (data, type, row, meta) {
						let attr = '';
						let tanggal = '';

						if(data == '1') {
							attr = ' checked';
						}

						if(row.TANGGAL_SETUJU_DIR) {
							tanggal = row.TANGGAL_SETUJU_DIR;
						}
						let html = "";
						if(row.KODE_STATUS_VERIF == '1') {
							html = '<label><input type="checkbox" class="chkIsApprovedDir"' + attr + '> ' + tanggal + '</label>';
						}
						return html;
					}
				},
				{data: "TANGGAL_KIRIM", title: "<b>TANGGAL<br>KIRIM</b>", className: 'dt-center nowrap', orderData: 16},
				{
					data: 'STATUS_FEEDBACK',
					title: "UMPAN BALIK <br>(FEEDBACK)",
					className: 'dt-left nowrap',
					orderable: false,
					render: function (data, type, row, meta) {
						let attr = '';
						let tanggal = '';

						if(data == '1') {
							attr = ' checked';
						}

						if(row.TANGGAL_FEEDBACK) {
							tanggal = row.TANGGAL_FEEDBACK;
						}						
						let html = "";
						if(row.KODE_STATUS_VERIF == '1') {
							html = '<label><input type="checkbox"  class="chkIsFeedback"' + attr + '> ' + tanggal + '</label>';
						}
						return html;
					}
				},
				{
					data: null,
					title: "PENGANTAR CUTI",
					className: 'dt-left nowrap',
					orderable: false,
					render: function (data, type, row, meta) {
						let attr = '';

						let html = "";
						if(row.KODE_STATUS_VERIF == '1' && ['<?php echo RSA_CUTI_ALASAN_PENTING; ?>', '<?php echo RSA_CUTI_TAHUNAN; ?>'].indexOf(row.KODE_JENIS_CUTI)) {
							<?php // KODE_JENIS_CUTI = 24: cuti alasan penting; ?>
							html = '<button class="btn btn-primary btnPengantarCuti" ' + attr + '><i class="fa fa-lg fa-print"></i> Pengantar Cuti</button>';
						}
						return html;
					}
				},
				{
					data: null,
					title: "IZIN SEMENTARA",
					className: 'dt-left nowrap',
					orderable: false,
					render: function (data, type, row, meta) {
						let attr = '';

						let html = "";
						if(row.KODE_STATUS_VERIF == '1' && ['<?php echo RSA_CUTI_ALASAN_PENTING; ?>', '<?php echo RSA_CUTI_TAHUNAN; ?>'].indexOf(row.KODE_JENIS_CUTI)) {
							<?php // KODE_JENIS_CUTI = 24: cuti alasan penting; ?>
							html = '<button class="btn btn-warning btnIzinSementara" ' + attr + '><i class="fa fa-lg fa-print"></i> Izin Sementara</button>';
						}
						return html;
					}
				},
				{data: "NAMA_PEGAWAI", title: "<b>NAMA</b>", className: 'nowrap'},
				{data: "NAMA_UNIT", title: "<b>SATKER</b>", className: 'nowrap'},
				{data: "TANGGAL_MULAI", title: "<b>TGL. AWAL</b>", className: 'dt-center nowrap', orderData: 14},
				{data: "TANGGAL_SELESAI", title: "<b>TGL. AKHIR</b>", className: 'dt-center nowrap', orderData: 15},
				{data: "NAMA_JENIS_CUTI", title: "<b>JENIS CUTI</b>", className: 'nowrap'},
				{data: "NAMA_ALASAN_CUTI", title: "<b>ALASAN CUTI</b>", className: 'nowrap'},
				{data: "KETERANGAN", title: "<b>KET. CUTI</b>", className: 'nowrap'},
				{data: "TANGGAL_PENGAJUAN_SORT", visible: false}, // column 13th - start from 0
				{data: "TANGGAL_MULAI_SORT", visible: false},
				{data: "TANGGAL_SELESAI_SORT", visible: false},
				{data: "TANGGAL_KIRIM_SORT", visible: false}
			],
			rowCallback: function (row, data, index) {
				let no = index + 1;

				$(row).find('td:eq(0)').html(no);

				let statusVerif = data.KODE_STATUS_VERIF;
				let statusVerifPj = data.KODE_STATUS_VERIF_PJ;
				let saveMe = data.SAVEME;
				let transIdAbsensiPegawai = data.TAP_ID;
				let statusBatal = data.STATUS_BATAL;

				if (statusVerif == '0') {
					$(row).css({backgroundColor: '#5BC0DE'});
				} else if (statusVerif == '1') {
					if (transIdAbsensiPegawai) {
					// jika data lama, tampilkan hijau
					$(row).css({backgroundColor: '#0FE09A'});
					} else {
					$(row).css({backgroundColor: '#5BC0DE'});
					}

				} else {
					$(row).css({backgroundColor: '#BD362F'});
				}
			},
			initComplete: function (settings, json) {
				tblUsulanCutiInitialized = true;
			}
		}); // $tblUsulanCuti


		// event checkbox in #tblUsulanCuti
		$(document).on('click', '#tblUsulanCuti input:checkbox', function (e) {
			let currentProp = $(this);
			let currentTr = currentProp.closest('tr');
			let currentCol = currentProp.closest('td');
			let currentColIndex = currentCol.index();
			let data = $tblUsulanCuti.row(currentTr).data();
			let kodeTrans = data.TR_ID;
			let statusBatal = data.STATUS_BATAL;
			let statusVerif = data.KODE_STATUS_VERIF;
			let statusVerifPj = data.KODE_STATUS_VERIF_PJ;
			let namaPegawai = data.NAMA_PEGAWAI;
			let tanggalMulai = data.TANGGAL_MULAI;
			let tanggalSelesai = data.TANGGAL_SELESAI;
			let $currentHeaderCol = $('div#tblUsulanCuti_wrapper div.dataTables_scrollHead thead tr th').eq(currentColIndex);
			let currentHeaderText = $currentHeaderCol.html();
			


			// set global let globalCurrentSelectedRow
			globalCurrentSelectedRow = currentTr;

			currentHeaderText = currentHeaderText.replace('<br>', " ");
			$('#judulSetStatus').text(currentHeaderText);

			let nilaiStatus = 1;
			$('#nilaiStatus').val(nilaiStatus);

			if (currentProp.hasClass('chkIsSampaiSdm')) {
				$('#jenisStatus').val('datang');
				$('#mdlSetStatus').modal('show');
				
				return false;

			} // end of chkIsSampaiSdm
			else if (currentProp.hasClass('chkIsApprovedDir')) {
				$('#jenisStatus').val('setuju_dir');
				$('#mdlSetStatus').modal('show');
				
				return false;

			} // end of chkIsApprovedDir
			else if (currentProp.hasClass('chkIsFeedback')) {
				$('#jenisStatus').val('umpan_balik');
				$('#mdlSetStatus').modal('show');
				
				return false;

			} // end of chkIsFeedback

			e.stopImmediatePropagation();
		});

		$(document).on('click', '#tblUsulanCuti button', function() {
			let $this = $(this);
			let $currentTr = $this.closest('tr');
			let rowData = $tblUsulanCuti.row($currentTr).data();
			let trId = rowData.TR_ID;
			
			if($this.hasClass('btnPengantarCuti')) {
				window.open('<?php echo site_url('sdm/monitoring_cuti/printPengantarCuti'); ?>?trId=' + trId, "PrintWindow", "width=800 height=900,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
			} else if ($this.hasClass('btnIzinSementara')) {
				window.open('<?php echo site_url('sdm/monitoring_cuti/printIzinSementara'); ?>?trId=' + trId, "PrintWindow", "width=800 height=900,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
			} else {
				// do nothing
			}
		});

		$(document).on('click', '#btnSimpanStatus', function (event) {
			let dataCuti = $tblUsulanCuti.row(globalCurrentSelectedRow).data();
			let jenisStatus = $('#jenisStatus').val();
			let checked = '0';

			if(jenisStatus == 'datang'){
				checked = dataCuti.STATUS_SAMPAI_SDM;
			} else if(jenisStatus == 'setuju_dir') {
				checked = dataCuti.STATUS_SETUJU_DIR;
			} else if(jenisStatus == 'umpan_balik') {
				checked = dataCuti.STATUS_FEEDBACK;
			}
			
			if(checked == '1') {
				bootbox.confirm("Apakah Anda yakin akan mengubah tanggal?", function(confirm) {
					if(confirm) {
						ajaxSimpanStatus(dataCuti);
					}
				});
			} else {
				ajaxSimpanStatus(dataCuti);
			}

			event.stopImmediatePropagation();
		});	

		$('#btnCariUsulanCuti').on('click', function () {
			showLoadingNotification('Sedang memuat data. Mohon tunggu...');
			$tblUsulanCuti.ajax.reload(function (response) {
				hideLoadingNotification();
			});
		});

		$('input, textarea', '#frmFilterMonitoringCuti').on('keypress', function (event) {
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
			buttonWidth: '350px',
			buttonText: function (options, select) {

				if (options.length === 0) {
					return '-- Silakan pilih --';
				} else {
					let labels = [];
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
					let currentMsuKode = element.val();
					if (checked) {
					let arrChkElm = []
						, arrChkVal = []
						;
					$('ul.multiselect-container input[type="checkbox"]').each(function (i, val) {
						let regex = new RegExp('^' + currentMsuKode + '.*'); // LIKE VAR%
						let $currentVal = $(val)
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

    }); // end of document ready


	function ajaxSimpanStatus(dataCuti) {
		$.ajax({
				url: '<?php echo site_url('sdm/monitoring_cuti/simpanStatus'); ?>',
				type: 'post',
				dataType: 'json',
				data: {
					dataCuti: dataCuti,
					dataMonitoring: $('#frmSetStatus').serializeObject()

				},
				beforeSend: function () {
					showLoadingNotification('Sedang meminta data. Mohon tunggu..');
				},
				success: function (response) {
					if (response.status) {
					$tblUsulanCuti.ajax.reload(function () {
						if(response.status) {
							toastr.success(response.msg);
							$('#mdlSetStatus').modal('hide');

						} else {
							toastr.error(response.msg);
						}
					}, false); // reset paging false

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

</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<?php $this->load->view('sdm/view_general'); ?>