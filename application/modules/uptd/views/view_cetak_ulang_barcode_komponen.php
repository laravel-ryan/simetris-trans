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
    #tableLaporan .no{
        background-color: #EEE; 
    }
    /* BEGIN HUGE DATATABLE*/
    table.dataTable tbody tr.selected{
        background-color: #B0BED9 !important;
    }
    table.dataTable{
        width: 100% !important;
        border-collapse:collapse;
    }
    table.dataTable thead{
        background-color: #EEE !important; 
    }
    table.dataTable thead tr th{
        border-bottom: none !important;
        border-left: 1px solid #ccc !important;
        border-right: 1px solid #ccc !important;
        border-top: 1px solid #ccc  !important;
    }
    table.dataTable td{
        padding: 3px 10px !important;
        border: 1px solid #CCC !important;
    }
    table.dataTable tr.odd{
        background-color: #FCFAF0 ;
    } 
    .dataTables_wrapper .dataTables_filter {
        float:none;
        text-align:left;
        padding:10px 0px;
    }
</style>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
    </div>
</div>
<div class="row-fluid">
    <span class="blinker right">Cetak Ulang Barcode Komponen</span>
</div>
<br>
<div class="row-fluid well">
    <form id="formCari" method="POST">
        <legend><h4>FILTER PENCARIAN</h4></legend>
        <div class="span5">
            <table>
				<tr>
                    <td><label for="cbxNoBarcode"><input type="checkbox" id="cbxNoBarcode" />&nbsp;No. Barcode</label></td>
                    <td><input type="text" id="inputNoBarcode" name="inputNoBarcode" class="input-large"/></td>
                </tr>
                <tr>
                    <td><label for="cbxNoKantong"><input type="checkbox" id="cbxNoKantong" />&nbsp;No.Kantong</label></td>
                    <td><input type="text" id="inputNoKantong" name="inputNoKantong" class="input-large"/></td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <div class="btn-group">
                            <button type="button" id="btnRefresh" class="btn btn-success"><i class="icon-white icon-refresh"></i>Refresh</button>
                            <button type="submit" id="btnCari" class="btn btn-info"><i class="icon-white icon-search"></i>Cari</button>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </form>
</div>
<div class="row-fluid well">
        <div class="row-fluid wrapper-judul">
        	<div class="span3">
        		<h4 class="judul"><?php echo $kodeMapping['titleMenu']; ?></h4>
        	</div>
            <div class="span9">
                <div class="btn-group right" style="margin-top: 6px; ">
                    <button type="button" id="btnCetak" class="btn btn-success"><i class="fa fa-lg fa-print"></i> Cetak</button>
                </div>
            </div>
        </div>
        <div class="row-fluid">
            <table id="tableDataDarah" class="">
                <thead>
                    <tr>
						<?php
						if (!empty($header)) {
							foreach ($header as $value) {
								echo '<th>' . $value . '</th>';
							}
						}
						?>
                    </tr>
                </thead>
                <tbody id="body_lap"></tbody>
            </table>
        </div>

</div>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global_pelayanan.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script>

	var $tableLaporan = '';

	$(document).ready(function () {

		$tableLaporan = $('#tableDataDarah').DataTable({
			scrollY: true,
			scrollX: true,
			scrollCollapse: true,
			pagingType: 'full_numbers',
			pageLength: 50,
			bLengthChange: false,
			bFilter: true,
			columns: [
				{data: null, name: 'NO'},
				{data: 'KODE_LABU', name: 'KODE_LABU'},
				{data: 'KODE_FISIK', name: 'KODE_FISIK'},
				{data: 'GOLDAR', name: 'GOLDAR'},
				{data: 'JENIS_DARAH', name: 'JENIS_DARAH'},
				{data: 'TGL_AFTAF', name: 'TGL_AFTAF'},
				{
					data: 'CETAK',
					name: "pilihCetak",
					className: 'col-center nowrap',
					render: function (data, type, row, meta) {
						var value = row.barcodeKantongDarah;

						var html = '';
						html += data;

						return html;
					}
				},
			],
			rowCallback: function (row, data, index) {
				var page_info = $tableLaporan.page.info();
				var start = page_info.start;
				var no = start + index + 1;
				$(row).find('td:eq(0)').html(no);
				$('td', row).attr('nowrap', 'nowrap');
			}
		});

		// $('#dateTglAwalPengolahan, #dateTglAkhirPengolahan').datetimepicker({
		// 	language: 'pt-BR',
		// 	autoclose: true,
		// 	pickTime: false
		// });

		// $('#cbxTglPengolahan').prop('checked', true);

		// $('#inputTglAwalPengolahan, #inputTglAkhirPengolahan').val(getServerDate());

		$('#formCari').validate({
			submitHandler: function (form) {
				load_data();
				return  false;
			}

		});

	});

	function load_data() {
		$.ajax({
			url: "<?php echo site_url('uptd/cetak_ulang_barcode_komponen/load_data') ?>",
			type: 'post',
			data: $('#formCari').serialize(),
			dataType: 'json',
			beforeSend: function () {
				$("#loading").modal('show');
				$tableLaporan.clear().draw();
			},
			success: function (response) {
				$tableLaporan.rows.add(response['data']).draw();
				if (response['msg']) {
					bootbox.alert(response['msg']);
				}
			},
			complete: function () {
				$("#loading").modal('hide');
			}
		});
	}

	// $(document).on('focus', '#inputTglAwalPengolahan, #inputTglAkhirPengolahan', function () {
	// 	$(this).mask("99-99-9999");
	// });

	// $(document).on('change', '#cbxTglPengolahan', function () {
	// 	if ($(this).is(':checked')) {
	// 		$('#inputTglAwalPengolahan, #inputTglAkhirPengolahan').val(getServerDate());
	// 	} else {
	// 		$('#inputTglAwalPengolahan, #inputTglAkhirPengolahan').val('');
	// 	}
	// });

	$(document).on('change', '#cbxNoBarcode', function () {
		if ($(this).is(':checked')) {
			$('#inputNoBarcode').focus();
		} else {
			$('#inputNoBarcode').val('');
		}
	});

	$(document).on('change', '#cbxNoKantong', function () {
		if ($(this).is(':checked')) {
			$('#inputNoKantong').focus();
		} else {
			$('#inputNoKantong').val('');
		}
	});

	$(document).on('focus', '#inputNoBarcode', function () {
		$('#cbxNoBarcode').prop('checked', true);
	});

	$(document).on('focus', '#inputNoKantong', function () {
		$('#cbxNoKantong').prop('checked', true);
	});


	$(document).on('blur', '#inputNoBarcode', function () {
		if ($(this).val() === '') {
			$('#cbxNoBarcode').prop('checked', false);
		}
	});

	$(document).on('blur', '#inputNoKantong', function () {
		if ($(this).val() === '') {
			$('#cbxNoKantong').prop('checked', false);
		}
	});


	$(document).on('click', '#btnCetak', function () {
			var arrBarcodeKantongDarah = [];
			var isChecked = false;

			$('.cbPilihCetak').each(function (i, row) {
				if ($(row).is(':checked')) {
					var $thisTr = $(row).closest('tr');

					var barcodeKantongDarah = $tableLaporan.cell($thisTr.index(), 'KODE_LABU:name').data();
					if (barcodeKantongDarah) {
						arrBarcodeKantongDarah.push(barcodeKantongDarah);
					}

					isChecked = true;
				}
			});
			// for(var i in arrBarcodeKantongDarah){
			// 	console.log(i+" > ");
			// 	console.log(arrBarcodeKantongDarah[i]);
			// }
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

	/* $(document).on('change', '#inputNoBarcode, #inputNoKantong', function () {
	// 	var noBarcode = $('#inputNoBarcode').val();
	// 	var noKantong = $('#inputNoKantong').val();
	// 	if (noBarcode !== '' || noKantong !== '') {
	// 		$('#cbxTglPengolahan').prop('checked', false);
	// 	} else {
	// 		$('#cbxTglPengolahan').prop('checked', true);
	// 	}
	// 	$('#cbxTglPengolahan').change();
	// }); */

	// $(document).on('click', '#btnRefresh', function () {
	// 	clear_form('formCari');
	// 	$('#cbxTglPengolahan').prop('checked', true);
	// 	$('#inputTglAwalPengolahan, #inputTglAkhirPengolahan').val(getServerDate());
	// 	$tableLaporan.clear().draw();
	// });


	/*$('#tableLaporan tbody').on('click', 'tr', function () {
		if ($(this).hasClass('selected')) {
			$(this).removeClass('selected');
		} else {
			$tableLaporan.$('tr.selected').removeClass('selected');
			$(this).addClass('selected');
		}
	});*/

	/*$(document).on('click', '#btnExcel', function () {
		var url = "<?php //echo site_url('uptd/laporan_pengolahan_darah/load_data_excel') ?>" + "?" + $('#formCari').serialize();
		$.fileDownload(url, {
			preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
			failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>"
		});
		return false;
	});*/

</script>
<script type="text/css" src="<?php echo base_url() ?>assets/css/global/global-function.css"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>