<style>
    .uppercase {
        text-transform: uppercase;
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
    #containerInfoJmlStokDarah input[type="text"] {
        text-align: right;
    }
    input[type="text"].volumeLabuDarahManualMasked{
        text-align: right;
    }
</style>

<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;">UPTD - TRANSAKSI PENGOLAHAN DARAH</span>
</div>

<div class="row-fluid">
    <div class="btn-group">
        <button type="button" id="btnCari" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Cari</button>
        <button type="button" id="btnSimpan" class="btn btn-success" disabled><i class="fa fa-lg fa-save"></i> Simpan</button>
        <button type="button" id="btnBatal" class="btn btn-danger" disabled><i class="fa fa-lg fa-times"></i> Batal</button>
    </div>
</div>

<div class="row-fluid well">
    <div class="row-fluid">
        <div class="span4">
            <form id="frmFilter" class="form-inline">

                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputBarcodeKantongDarah">No. <i>Barcode</i></label>
                    </span>
                    <input id="inputBarcodeKantongDarah" type="text" name="barcodeKantongDarah" class="input-medium" required>
					<input id="hiddenIsTambahKantong" type="hidden" name="isTambahKantong" class="input-medium" required>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputNoKantongDarah">No. Kantong</label>
                    </span>
                    <input id="inputNoKantongDarah" type="text" name="noKantongDarah" class="input-medium" readonly>
                </div>
                <!-- <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputBarcodeKantongDarah">Jenis Kantong Darah</label>
                    </span>
					<?php //dropdownJenisKantongDarah('id="selectJenisKantongDarah" name="jenisKantongDarah" style="width: 160px;" disabled'); ?>
					<input type="text" id="inputJenisKantongDarah" name="jenisKantongDarah" class="input-medium" readonly>
                </div> -->
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputJenisDarah">Jenis Komponen Darah</label>
                    </span>
					<input id="inputJenisDarah" type="text" name="jenisDarah" class="input-medium" readonly>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputDurasiAftap">Durasi Aftap (menit)</label>
                    </span>
					<input id="inputDurasiAftap" type="text" name="durasiAftap" class="input-medium" readonly>
                </div>
            </form>
        </div>
        <div class="span4">
        </div>
    </div>
</div>
<div class="row-fluid well">
    <div class="row-fluid">
        <div class="row-fluid wrapper-judul">
            <div class="span3">
                <h4 class="judul">DATA DETAIL DARAH</h4>
            </div>
            <div class="span9">
                <div class="btn-group right" style="margin-top: 6px; ">
                    <button type="button" id="btnTambahKantong" class="btn btn-primary" disabled><i class="fa fa-lg fa-plus"></i> Tambah</button>
                    <!-- <button type="button" id="btnCetakLabelBesar" class="btn btn-success"><i class="fa fa-lg fa-print"></i> Cetak</button> -->
                    <button type="button" id="btnCetakLabelKecil" class="btn btn-success"><i class="fa fa-lg fa-print"></i> Cetak</button>
                    <button type="button" id="btnCetakLabelSuperKecil" class="btn btn-info"><i class="fa fa-lg fa-print"></i> Cetak Label Kecil</button>
                </div>
            </div>
        </div>
    </div>
    <div class="row-fluid">
        <form id="frmSimpanOlahDarah">
            <div style="position: relative">
                <div class="header_caption ui-widget-header ui-corner-top"></div>
                <div id="tblLoadingAnimationDaftarKunjunganDonor" class="small-spinner" style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
            </div>
            <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
                <table id="tblDaftarKantongDarah">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>No. <i>Barcode</i></th>
                            <th>No. Kantong Darah</th>
                            <th>Jenis Komponen Darah</th>
                            <!-- <th>Volume Kantong</th> -->
                            <th>Status Pengolahan</th>
                            <th>Tanggal Pengolahan</th>
                            <th>Golongan Darah & Rhesus</th>
                            <th>Tanggal Terima</th>
                            <th>Cetak?</th>
                        </tr>
                    </thead>
                    <tbody id="tbdDaftarKunjunganDonor"></tbody>
                </table>
            </div>
        </form>
    </div>
</div>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false" data-default-loading-modal="">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="loading-notif" class="label label-important">Sedang memproses data. Mohon tunggu.</span>
    </div>
</div>

<?php $this->load->view('uptd/view_modal_cari_olah_darah'); ?>

<script type="text/javascript">
	$(document).ready(function () {
		var _optionsJenisDarah = null;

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

		$(document).on('keydown', '#inputBarcodeKantongDarah', function (event) {
			if (event.keyCode == 13) {
				var $this = $(this)
						;

				reloadTblDaftarKantongDarah();
				event.stopImmediatePropagation();
			}
		});

		function initFormOlahDarah() {

			clearFields('frmFilter');
			resetValidationForm('frmFilter');

			$('#inputBarcodeKantongDarah').focus();

			$('#btnSimpan').prop('disabled', true);
			$('#btnBatal').prop('disabled', true);

			$tblDaftarKantongDarah.clear().draw();
		}



		var $tblDaftarKantongDarah = $('#tblDaftarKantongDarah').DataTable({
			scrollY: "320px",
			scrollX: false,
			//scrollCollapse: true,
			//paging: false,
			dom: 't',
			columns: [
				{data: null, name: "no", className: 'col-right nowrap'},
				{
					data: "barcodeKantongDarah",
					name: "barcodeKantongDarah",
					className: 'col-center nowrap',
					render: function (data, type, row, meta) {
						var value = row.barcodeKantongDarah? row.barcodeKantongDarah: '';
						var html = '<input type="text" class="clsInputBarcodeKantongDarah input-medium" name="field[][barcodeKantongDarah]" value="' + value + '" readonly>';

						return html;
					}
				},
				{
					data: "noKantongDarah",
					name: "noKantongDarah",
					className: 'col-center nowrap',
					render: function (data, type, row, meta) {
						var value = row.noKantongDarah? row.noKantongDarah: '';
						var html = '<input type="text" class="clsInputNoKantongDarah input-medium" name="field[][noKantongDarah]" value="' + value + '" readonly>';

						return html;
					}
				},
				{
					data: null,
					name: "jenisDarahKode",
					className: 'col-center nowrap',
					render: function (data, type, row, meta) {
						var value = row.jenisDarahKode;

						var options = jsonToOptions(_optionsJenisDarah, value);

						var html = '';
						var disabled = '';
						if (row.statusLabuDarahKode !== '1') {
							disabled = ' disabled';
						} else {

							if (parseInt(row.statusLokasiLabuDarahKode) >= 3) {
								disabled = ' disabled';
							}
						}
						html += '<select class="clsJenisDarahKode input-medium" name="field[][jenisDarahKode]" required ' + disabled + '>';
						html += options;
						html += '</select>';

						return html;
					}
				},
				/*{
					data: "volumeLabuDarahManual",
					name: "volumeLabuDarahManual",
					className: 'nowrap',
					render: function (data, type, row, meta) {
						var value = row.volumeLabuDarahManual;

						var html = '';
						var disabled = '';
						if (row.statusLabuDarahKode !== '1') {
							disabled = ' disabled';
						} else {

							if (parseInt(row.statusLokasiLabuDarahKode) >= 3) {
								disabled = ' disabled';
							}
						}

						html += '<input type="text" class="input-small volumeLabuDarahManualMasked" name="field[][volumeLabuDarahManual]" value="' + value + '" ' + disabled + '>';

						return html;
					}
				},*/
				{data: "statusLabuDarahTeks", name: "statusLabuDarahTeks", className: 'col-center nowrap'},
				{data: "tanggalJamOlahDarah", name: "tanggalJamOlahDarah", className: 'col-center nowrap'},
				{data: "golonganDarahRhesusNama", name: "golonganDarahRhesusNama", className: 'col-center nowrap'},
				{data: "tanggalJamTerima", name: "tanggalJamTerima", className: 'col-center nowrap'},
				{
					data: null,
					name: "pilihCetak",
					className: 'col-center nowrap',
					render: function (data, type, row, meta) {
						var value = row.barcodeKantongDarah;

						var html = '';
						html += '<input type="checkbox" class="cbPilihCetak">';

						return html;
					}
				}
			],
			rowCallback: function (row, data, index) {
				var no = index + 1;

				$(row).find('td:eq(0)').html(no);
			}
		});

		$('#btnSimpan').on('click', function () {
			if ($('#frmSimpanOlahDarah').valid()) {
				$.ajax({
					url: '<?php echo site_url('uptd/trans_olah_darah/simpan'); ?>',
					type: 'post',
					dataType: 'json',
					data: {
						//frmSimpanOlahDarah: $('#frmSimpanOlahDarah').serializeObjectDisabledElement(), //Nanank 12/04/2021 
						frmSimpanOlahDarah: $('#frmSimpanOlahDarah').serializeObject(),
						frmFilter: $('#frmFilter').serializeObject()
					},
					beforeSend: function () {
						showLoadingNotification("Sedang menyimpan. Mohon tunggu..");
					},
					success: function (response) {

						if (response.status) {

							reloadTblDaftarKantongDarah();
						}

						bootbox.alert(response.msg, function () {
							$('#inputBarcodeKantongDarah').focus();
						});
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

		$(document).on('click', '#btnCari', function () {
			$('#mdlCariKantongDarah').modal('show');
		});

		$(document).on('click', '#btnBatal', function () {
			initFormOlahDarah();
		});

		$(document).on('click', '#tblHasilCariKantongDarah tr', function () {
			var $tr = $(this)
					, data = $tblHasilCariKantongDarah.row($tr).data()
					;

			if (data && typeof data.barcodeKantongDarah !== 'undefined') {

				$('#inputBarcodeKantongDarah').val(data.barcodeKantongDarah);
				reloadTblDaftarKantongDarah();
				$('#mdlCariKantongDarah').modal('hide');
			}

		});

		var $xhrReloadDaftarKantongDarah = null;
		function reloadTblDaftarKantongDarah() {
			
			if($xhrReloadDaftarKantongDarah) {
				$xhrReloadDaftarKantongDarah.abort();
			}
			
			$xhrReloadDaftarKantongDarah = $.ajax({
				url: "<?php echo site_url('uptd/trans_olah_darah/loadDataKantongDarahByNoBarcode'); ?>",
				type: 'post',
				dataType: 'json',
				data: $('#frmFilter').serializeObject(),
				beforeSend: function () {
					$tblDaftarKantongDarah.clear();
					showLoadingNotification('Sedang memuat data. Silakan tunggu..');
				},
				success: function (response) {
					if (response.status) {
						// set val to the global var
						_optionsJenisDarah = response.dataOptions;

						var dataKey = response.dataKey;
						//$('#selectJenisKantongDarah').val(data.jenisKantongDarahKode);
						$('#inputNoKantongDarah').val(dataKey.noKantongDarah);
						$('#inputJenisKantongDarah').val(dataKey.jenisKantongDarahTeks);
						$('#hiddenIsTambahKantong').val(dataKey.isTambahKantong);
						$('#inputJenisDarah').val(dataKey.jenisDarahNama);
						$('#inputDurasiAftap').val(dataKey.durasiAftap);
						$('#btnSimpan').prop('disabled', false);
						$('#btnBatal').prop('disabled', false);

						if (dataKey.isTambahKantong == '1') {
							$('#btnTambahKantong').prop('disabled', false);
						} else {
							$('#btnTambahKantong').prop('disabled', true);
						}

						$tblDaftarKantongDarah.rows.add(response.data);
						$tblDaftarKantongDarah.columns.adjust();

					} else {
						bootbox.alert(response.msg);
						$('#btnSimpan').prop('disabled', true);
						$('#btnBatal').prop('disabled', true);
					}
				},
				complete: function () {
					$tblDaftarKantongDarah.draw();
					setValidationToTable();

					hideLoadingNotification();
				}
			});
		}

		/*$(document).on('click', '#btnCetakLabelBesar', function () {
			var arrBarcodeKantongDarah = [];
			var isChecked = false;

			$('.cbPilihCetak').each(function (i, row) {
				if ($(row).is(':checked')) {
					var $thisTr = $(row).closest('tr');

					var barcodeKantongDarah = $tblDaftarKantongDarah.cell($thisTr.index(), 'barcodeKantongDarah:name').data();
					if (barcodeKantongDarah) {
						arrBarcodeKantongDarah.push(barcodeKantongDarah);
					}

					isChecked = true;
				}
			});

			if (arrBarcodeKantongDarah.length) {
				$.ajax({
					url: "<?php //echo site_url('uptd/trans_olah_darah/cetakLabelBesarOlahDarahTsc'); ?>",
					type: 'post',
					dataType: 'json',
					data: {
						arrBarcodeKantongDarah: arrBarcodeKantongDarah
					},
					beforeSend: function () {
						showLoadingNotification("Sedang memproses data. Mohon tunggu..");
					},
					success: function (response) {
						if (response.status) {
							toastr.success(response.msg);
						} else {
							toastr.error(response.msg);
						}
					},
					error: function () {
						toastr.error("Terjadi kesalahan saat menghubungi server. Untuk bantuan silakan hubungi administrator.");
					},
					complete: function () {
						hideLoadingNotification();
					}
				});
			} else {
				if (isChecked) {
					bootbox.alert('Tidak dapat mencetak data yang dipilih belum disimpan. Silakan klik simpan dahulu.');
				} else {
					bootbox.alert('Belum ada data yang dipilih. Silakan pilih data yang akan dicetak.');
				}
			}
		});*/

        $(document).on('click', '#btnCetakLabelKecil', function () {
            var arrBarcodeKantongDarah = [];
            var isChecked = false;

            $('.cbPilihCetak').each(function (i, row) {
                if ($(row).is(':checked')) {
                    var $thisTr = $(row).closest('tr');

                    var barcodeKantongDarah = $tblDaftarKantongDarah.cell($thisTr.index(), 'barcodeKantongDarah:name').data();
                    if (barcodeKantongDarah) {
                        arrBarcodeKantongDarah.push(barcodeKantongDarah);
                    }

                    isChecked = true;
                }
            });
            if (arrBarcodeKantongDarah.length) {
                $.ajax({
                    url: "<?php echo site_url('uptd/cetak_ulang_barcode_komponen/cetakLabelKecil'); ?>",
                    type: 'post',
                    dataType: 'json',
                    data: {
                        arrBarcodeKantongDarah: arrBarcodeKantongDarah
                    },
                    beforeSend: function () {
                        showLoadingNotification("Sedang memproses data. Mohon tunggu..");
                    },
                    success: function (response) {
                        if (response.status) {
                            toastr.success(response.msg);
                        } else {
                            toastr.error(response.msg);
                        }
                    },
                    error: function () {
                        toastr.error("Terjadi kesalahan saat menghubungi server. Untuk bantuan silakan hubungi administrator.");
                    },
                    complete: function () {
                        hideLoadingNotification();
                    }
                });
            } else {
                if (isChecked) {
                    bootbox.alert('Tidak dapat mencetak data yang dipilih belum disimpan. Silakan klik simpan dahulu.');
                } else {
                    bootbox.alert('Belum ada data yang dipilih. Silakan pilih data yang akan dicetak.');
                }
            }
        });
        $(document).on('click', '#btnCetakLabelSuperKecil', function () {
            var arrBarcodeKantongDarah = [];
            var isChecked = false;

            $('.cbPilihCetak').each(function (i, row) {
                if ($(row).is(':checked')) {
                    var $thisTr = $(row).closest('tr');

                    var barcodeKantongDarah = $tblDaftarKantongDarah.cell($thisTr.index(), 'barcodeKantongDarah:name').data();
                    if (barcodeKantongDarah) {
                        arrBarcodeKantongDarah.push(barcodeKantongDarah);
                    }

                    isChecked = true;
                }
            });
            if (arrBarcodeKantongDarah.length) {
                $.ajax({
                    url: "<?php echo site_url('uptd/cetak_ulang_barcode_komponen/cetakLabelSuperKecil'); ?>",
                    type: 'post',
                    dataType: 'json',
                    data: {
                        arrBarcodeKantongDarah: arrBarcodeKantongDarah
                    },
                    beforeSend: function () {
                        showLoadingNotification("Sedang memproses data. Mohon tunggu..");
                    },
                    success: function (response) {
                        if (response.status) {
                            toastr.success(response.msg);
                        } else {
                            toastr.error(response.msg);
                        }
                    },
                    error: function () {
                        toastr.error("Terjadi kesalahan saat menghubungi server. Untuk bantuan silakan hubungi administrator.");
                    },
                    complete: function () {
                        hideLoadingNotification();
                    }
                });
            } else {
                if (isChecked) {
                    bootbox.alert('Tidak dapat mencetak data yang dipilih belum disimpan. Silakan klik simpan dahulu.');
                } else {
                    bootbox.alert('Belum ada data yang dipilih. Silakan pilih data yang akan dicetak.');
                }
            }
        });

		// window init
		initFormOlahDarah();
		$('.date-masked').inputmask('d-m-y');
		$('.date-masked').val(getServerDate());
		$('.date').datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			autoclose: true
		});

		$('#inputBarcodeKantongDarah').inputmask({
			mask: "99999999x9",
			definitions: {
				'x': {
					validator: "[A-Za-z]|[0-9]",
					casing: "upper" //auto uppercasing 
				},
			},
			oncomplete: function (e) {
				var $this = $(this)
						, barcodeKantongDarah = $this.val()
						;

				reloadTblDaftarKantongDarah();
				e.stopImmediatePropagation();
			}
		});

		$(document).on('change', '.clsJenisDarahKode', function () {
			var $this = $(this)
					, selectedVal = $this.val()
					;
			if (selectedVal) {
				if ($('#hiddenIsTambahKantong').val() != '1') {
					var optionAvailable = true;
					$('select.clsJenisDarahKode').not($this).each(function (i, elm) {
						if ($(elm).val() == selectedVal) {
							optionAvailable = false;

							return false;
						}
					});

					if (!optionAvailable) {
						$this.val('');
						bootbox.alert("Jenis komponen darah tidak dapat dipilih karena sudah dipilih pada baris yang lain.", function () {
							$this.focus();
						});
					}
				}
			}
		});

		$(document).on('click', '#btnTambahKantong', function (event) {
			$.ajax({
				url: "<?php echo site_url('uptd/trans_olah_darah/tambahKantongDarah'); ?>",
				type: 'post',
				dataType: 'json',
				data: $('#frmFilter').serializeObject(),
				beforeSend: function () {
					showLoadingNotification("Sedang mengambil data. Mohon tunggu..");
				},
				success: function (response) {
					if (response.status) {
						if ($tblDaftarKantongDarah.data().length < 5) {
							$tblDaftarKantongDarah.row.add(response.data).draw();
							setValidationToTable();
						} else {
							bootbox.alert("Kantong tidak dapat ditambahkan lagi. Maksimal kantong yang dibolehkan adalah 5 kantong.");
						}

					} else {
						bootbox.alert(response.msg);
					}
				},
				error: function () {

				},
				complete: function () {
					hideLoadingNotification();
					;
				}
			});
		});

		function setValidationToTable() {
			$('.volumeLabuDarahManualMasked', '#tblDaftarKantongDarah').inputmask({mask: '[999]', greedy: false});
			$('input.volumeLabuDarahManualMasked').on('keydown', function (event) {
				if (event.keyCode == 13) {
					var $this = $(this)
							, $nextTr = $this.closest('tr').next()
							, $nextInput = $nextTr.find('input.volumeLabuDarahManualMasked')
							;

					if ($nextInput) {
						$nextInput.focus();
					}
					event.preventDefault();
				}
			});
		}


	}); // end of document ready
</script>
<script type="text/css" src="<?php echo base_url() ?>assets/css/global/global-function.css"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>