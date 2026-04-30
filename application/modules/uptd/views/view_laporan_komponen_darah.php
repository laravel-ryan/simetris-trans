<script type="text/javascript">
	var link=document.createElement('link');
	link.rel='stylesheet';
	link.href="<?php echo base_url() ?>assets/css/global/trans_farmasi.css";
	$("head").append(link);
</script>
<style type="text/css">
	#inputDetilLaporan{
		width: 100%;
	}
	.detil-header h4{
		text-align: center;
	}
	.detil-header table{
		margin-left: 40%;
	}
	.btn {
		padding: 3px 10px;
	}
	.tanggal_cari{
		width: 125px;
	}
	.text-right{
		text-align: right;
	}
	td.title{
		min-width: 10px;
	}
</style>

<!-- Main section -->
	<div id="notifikasi" class="alert alert-info hide">
		<button type="button" class="close">&times;</button>
		<h4><p id="notifJudul"><?php echo $notifikasi['judul'] ?></p></h4>
		<p id="notifTeks"><?php echo $notifikasi['teks'] ?></p>
	</div>
	<div class="row-fluid">
		<div class="subheader span6 offset6">
			<span class="blinker"><?php echo $kodeMapping['title_menu'] ?></span>
		</div>
	</div>
	<div class="form-wrapper">
		<div id="wrapperReadonly"></div>
		<!-- filter -->
		<div class="row-fluid">
			<form id="formMainLaporan" class="form-horizontal" autocomplete="off">
				<div class="span12">
					<table style="width:100%">
						<tr>

							<td><input type="checkbox" id="filterDistribusi" checked="checked" name="filterDistribusi"></td>
							<td class="title"><label for="filterDistribusi">Tanggal Distribusi </label></td>
							<td>:</td>
							<td colspan="2">
								<div id="tglAwal" class="input-append date lining">
									<input class="tanggal_cari range-periode inputmask input-small" data-inputmask="'mask': '99-99-9999 99:99'" data-format="dd-MM-yyyy hh:mm" type="text" name="tgl_awal_distribusi" id="tgl_awal_distribusi" value="<?php echo date('d-m-Y') . ' 00:00'; ?>"></input>
									<span class="add-on">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
									</span>
								</div>
								<span>s/d</span>
								<div id="tglAkhir" class="input-append date lining">
									<input class="tanggal_cari range-periode inputmask input-small" data-inputmask="'mask': '99-99-9999 99:99'" data-format="dd-MM-yyyy hh:mm" type="text" name="tgl_akhir_distribusi" id="tgl_akhir_distribusi" value="<?php echo date('d-m-Y') . ' 00:00'; ?>"></input>
									<span class="add-on">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
									</span>
								</div>
							</td>
							<td><input type="checkbox" id="filterPermintaan" name="filterPermintaan"></td>
							<td class="title"><label for="filterPermintaan">Tanggal Permintaan</label></td>
							<td>:</td>
							<td colspan="2">
								<div id="tglAwal" class="input-append date lining">
									<input class="tanggal_cari range-pakai inputmask input-small" data-inputmask="'mask': '99-99-9999 99:99'" data-format="dd-MM-yyyy hh:mm" type="text" name="tgl_awal_permintaan" id="tgl_awal_permintaan" value="<?php echo date('d-m-Y') . ' 00:00'; ?>" disabled="disabled"></input>
									<span class="add-on">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
									</span>
								</div>
								<span>s/d</span>
								<div id="tglAkhir" class="input-append date lining">
									<input class="tanggal_cari range-pakai inputmask input-small" data-inputmask="'mask': '99-99-9999 99:99'" data-format="dd-MM-yyyy hh:mm" type="text" name="tgl_akhir_permintaan" id="tgl_akhir_permintaan" value="<?php echo date('d-m-Y') . ' 00:00'; ?>" disabled="disabled"></input>
									<span class="add-on">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
									</span>
								</div>
							</td>
							<td class="text-right">
								<button id="btnProses" type="button" class="btn btn-success"><i class="fa fa-refresh"></i>&nbsp;&nbsp;PROSES</button>
							</td>
						</tr>
						<tr>

							<td></td>
							<td class="title"><label for="filterGolonganDarah">Golongan Darah </label></td>
							<td>:</td>
							<td colspan="2">
								<?php showDropdownGolongandarah('id="golonganDarah" name="golonganDarah" class="input-medium"'); ?>
							</td>
							<td colspan="6"></td>
						</tr>
					</table>
				</div>
			</form>
		</div>
		
		<!-- detil section -->
		<div class="row-fluid preview-container">
			<div class="span12">
				<div id="detilLaporan">
					<div class="row-fluid">
						<div class="wrapper-judul">
							<h4 class="judul">Data Laporan Distribusi Komponen Darah</h4>
							<div class="btn-group right" style="margin-top: 6px;">
								<button class="btn" type="button" id="btnAksiDownload" title="Alt+D / Ctrl+D" disabled><i class="fa fa-download"></i><strong>&nbsp;<u>D</u>ownload (Excel)</strong></button>
							</div>
						</div>
					</div>
					<div id="previewLaporan" class="paper-container hide">
						<div class="detil-header" style="text-align:center">
							<br>
							<h4>LAPORAN DISTRIBUSI KOMPONEN DARAH</h4>
							<h5 id="lapDistribusi">Tanggal Distribusi : <span id="lapTglAwal"></span>&nbsp;s.d&nbsp;<span id="lapTglAkhir"></span></h5>
							<h5  id="lapPermintaan">Tanggal Permintaan : <span id="lapTglAwalPermintaan"></span>&nbsp;s.d&nbsp;<span id="lapTglAkhirPermintaan"></span></h5>
							<h5  id="infoFilterGolonganDarah">Golongan Darah : <span id="txtInfoFilterGolonganDarah"></span></h5>
							<br>

						</div>
						<div id="inputDetilLaporan" class="">
							<!-- handsontable goes here -->
							<!-- Custom Filter -->
						   <table>
						     <tr>
						       <td>
						         <select id="filterByJenisDarah">
									<option value="">Semua Jenis Darah</option>
									<option value="2">(WB) Whole Blood</option>
									<option value="3">(PRC) Packed Red Cells</option>
									<option value="4">(TC) Thrombocyte Concentrate</option>
									<option value="5">(FFP) Fresh Frozen Plasma</option>
									<option value="7">(WRC) Washed Red Cell</option>
									<option value="8">(PK) Plasma Konvalesen</option>
									<option value="6">Apheresis</option>
									<option value="9">PRC leukodepleted</option>
								</select>
						       </td>
						       <td>
						         <select id='searchByRuang'>
						         </select>
						       </td>
						     </tr>
						   </table>
							<table id="table_komponen" class="table table-bordered" style="cursor: pointer;width: 100%;"><thead class="text-primary"></thead><tbody></tbody><tfoot class="text-primary"></tfoot></table>
						</div>
						<div class="row-fluid">
							<div class="span3 legend">
								<span>
									<small>
									</small>
								</span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<!-- hidden modals go here -->
	<div class="modalContainer">
		<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
			<div class="spinner"></div>
			<div class="div-notif">
				<span id="loading-notif" class="label label-important">Mengambil data ... </span>
			</div>
		</div>
	</div>
	
	<div class="sembunyi">
		
	</div>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/trans_farmasi.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script type="text/javascript">
	var $tbl_komponen;
	$(document).ready(function () {
		$tbl_komponen = $('#table_komponen').DataTable({
			scrollY: true,
			scrollX: true,
			scrollCollapse: true,
			bLengthChange: false,
			bFilter: true,
			keys: true,
			deferRender: true,
			searching: true,
			paging: true,
			pagingType: 'full_numbers',
			pageLength: 10,
			columns: [
				{
					title: 'No.',
					data: 'ROWNUMBER',
					name: 'NO',
					searchable: false 
				},
				{
					title: 'RUANG',
					data: 'RUANG',
					name: 'RUANG',
					searchable: true 
				},
				{
					title: 'WB',
					data: 'WHOLE_BLOOD',
					name: 'WB',
					searchable: false 
				},
				{
					title: 'PRC',
					data: 'PACKED_RED_CELLS',
					name: 'PRC',
					searchable: false 
				},
				{
					title: 'TC',
					data: 'THROMBOCYTE_CONCENTRATE',
					name: 'TC',
					searchable: false 
				},
				{
					title: 'FFP',
					data: 'FRESH_FROZEN_PLASMA',
					name: 'FFP',
					searchable: false 
				},
				{
					title: 'APHERESIS',
					data: 'APHERESIS',
					name: 'APHERESIS',
					searchable: false 
				},
				{
					title: 'WRC',
					data: 'WASHED_RED_CELL',
					name: 'WRC',
					searchable: false 
				},
				{
					title: 'PK',
					data: 'PLASMA_KONVALESEN',
					name: 'PK',
					searchable: false 
				},
				{
					title: 'PRC LEUCODEPLETED',
					data: 'PRC_LEUCODEPLETED',
					name: 'PRC_LEUCODEPLETED',
					searchable: false 
				},
				{
					title: 'TOTAL',
					data: 'TOTAL',
					name: 'TOTAL',
					searchable: false 
				},

			],
			rowCallback: function(row, data, index) {
				var page_info = $tbl_komponen.page.info();
				var start = page_info.start;
				var no = start + index + 1;
				$(row).find('td:eq(0)').html(no);
				$('td', row).attr('nowrap', 'nowrap');
			},
			initComplete: function () {
				$('#tfooter').append('<td></td>');
	            this.api()
	                .columns()
	                .every(function () {
	                    var column = this;
	                    var select = $('<select><option value=""></option></select>')
	                        .appendTo($(column.footer()).empty())
	                        .on('change', function () {
	                            var val = $.fn.dataTable.util.escapeRegex($(this).val());
	 
	                            column.search(val ? '^' + val + '$' : '', true, false).draw();
	                        });
	 
	                    column
	                        .data()
	                        .unique()
	                        .sort()
	                        .each(function (d, j) {
	                            select.append('<option value="' + d + '">' + d + '</option>');
	                        });
	                });
	        },
	         colReorder: true,
	        footerCallback: function ( row, data, start, end, display ) {
	            var api = this.api(), data;
	            
	        }
		});

		$('#golonganDarah option:first').text('Semua Golongan Darah');
	});
	

	$(document).ready(function() {
		$('#btnProses').off('click', function() {});
		$('#btnProses').on('click', function(event) {
			if(!$('#filterDistribusi').is(':checked') && !$('#filterPermintaan').is(':checked')) {
				bootbox.alert("Mohon pilih salah satu filter tanggal (Tanggal Distribusi/Tanggal Permintaan)");

				return false;
			}
			if(checkDatesRange()){
				getDetilLaporan();
			}else{
				bootbox.alert("Maksimal jarak pengambilan data adalah 2 bulan, perbaiki tanggal anda!");
			}			
			
		});
		$('#btnAksiDownload').off('click', function() {});
		$('#btnAksiDownload').on('click', function(event) {
			if(!$('#filterDistribusi').is(':checked') && !$('#filterPermintaan').is(':checked')) {
				bootbox.alert("Mohon pilih salah satu filter tanggal (Tanngal Distribusi/Tanggal Permintaan)");
				return false;
			}
			if(checkDatesRange()){
				var url_download = "<?php echo site_url('uptd/laporan_komponen_darah/load_data_excel') ?>";
				$.fileDownload(url_download, {
					preparingMessageHtml: "Memproses laporan ...",
					failMessageHtml: "Terjadi kesalahan saat memproses laporan, silahkan hubungi administrator IT.",
					httpMethod: "POST",
					data: $('#formMainLaporan').serializeObject()
				});
			}else{
				bootbox.alert("Maksimal jarak pengambilan data adalah 2 bulan, perbaiki tanggal anda!");
			}			
		});
		$('#searchByRuang').off('change', function() {});
		$('#searchByRuang').on('change', function() {		  
		    let params = $('#searchByRuang').val();
		    $tbl_komponen.search(params).draw();
	 	});
	 	$('#filterByJenisDarah').off('change', function() {});
		$('#filterByJenisDarah').on('change', function() {
			let params = $('#filterByJenisDarah').val();
			if(params){
				params = parseInt(params);
				for (var i = 2 ; i <= 10; i++) {
					if (params !== i){
						var column = $tbl_komponen.column(i);	  
		   				column.visible(false);
					}else{
						var column = $tbl_komponen.column(i);	  
		   				column.visible(true);
					}
				}
			}else{
				for (var i = 2 ; i <= 10; i++) {
					var column = $tbl_komponen.column(i);	  
	   				column.visible(true);
				}
			}
		 	
	 	});
	 	$('#filterDistribusi').off('change', function() {});
		$('#filterDistribusi').on('change', function() {
			if ($(this).is(':checked')){
				$('.range-periode').prop('disabled',false);
			} else {
				$('.range-periode').prop('disabled',true);
			}
		});
		$('#filterPermintaan').off('change', function() {});
		$('#filterPermintaan').on('change', function() {
			if ($(this).is(':checked')){
				$('.range-pakai').prop('disabled',false);
			} else {
				$('.range-pakai').prop('disabled',true);
			}
		});
	}); // end of custom function wrapper
	function checkDatesRange(){
		status1 = true;
		status2 = true;
		//Check if date range more than two month, stop transactions
		if ($('#filterDistribusi').is(':checked')){
			let datetime1 = $('#tgl_awal_distribusi').val().split(" ");
			let datetime2 = $('#tgl_akhir_distribusi').val().split(" ");
			date1 = new Date(datetime1[0].split("-").reverse().join("-") + 'T' + datetime1[1] + ':00');
			date2 = new Date(datetime2[0].split("-").reverse().join("-") + 'T' + datetime2[1] + ':00');
			var Difference_In_Time = date2.getTime() - date1.getTime();
			// To calculate the no. of days between two dates
			var Difference_In_Days = Difference_In_Time / (1000 * 3600 * 24);
			if (parseInt(Difference_In_Days) > 62){ status1 = false;  }
		}
		if ($('#filterPermintaan').is(':checked')){
			let datetime1 = $('#tgl_awal_permintaan').val().split(" ");
			let datetime2 = $('#tgl_akhir_permintaan').val().split(" ");
			date1 = new Date(datetime1[0].split("-").reverse().join("-") + 'T' + datetime1[1] + ':00');
			date2 = new Date(datetime2[0].split("-").reverse().join("-") + 'T' + datetime2[1] + ':00');
			var Difference_In_Time = date2.getTime() - date1.getTime();
			// To calculate the no. of days between two dates
			var Difference_In_Days = Difference_In_Time / (1000 * 3600 * 24);
			if (Difference_In_Days > 62){ status2 = false;  }
		}
		finalStatus = (status1 && status2);			
		return finalStatus;
	}
	function getDetilLaporan() {
		$('#loading-notif').text('Mengambil detil laporan...')
		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('uptd/laporan_komponen_darah/get_detail') ?>",
			type: 'POST',
			dataType: 'JSON',
			data: $('#formMainLaporan').serializeObject()
		})
		.done(function(respon) {
			if (respon) {
				$('#previewLaporan').slideDown('slow');
				if ($('#filterDistribusi').is(':checked')){
					$('#lapTglAwal').text($('#tgl_awal_distribusi').val());
					$('#lapTglAkhir').text($('#tgl_akhir_distribusi').val());
					$('#lapDistribusi').show();
				}else{
					$('#lapDistribusi').hide();
				}

				if ($('#filterPermintaan').is(':checked')){
					$('#lapTglAwalPermintaan').text($('#tgl_awal_permintaan').val());
					$('#lapTglAkhirPermintaan').text($('#tgl_akhir_permintaan').val());
					$('#lapPermintaan').show();
				}else{
					$('#lapPermintaan').hide();
				}
				$tbl_komponen.clear().draw();
				$tbl_komponen.rows.add(respon).draw();
				$tbl_komponen.columns.adjust().draw();
				selectBuilder(respon, 'searchByRuang');
				$("html, documentElement").animate({scrollTop: $(document).innerHeight()}, 3000);
				$('#btnAksiDownload').prop('disabled', false);
				$('#txtInfoFilterGolonganDarah').text($('#golonganDarah option:selected').text());
			}
			else {
				$('#btnAksiDownload').prop('disabled', true);
				$('#previewLaporan').slideUp('slow');
				$('p#notifTeks').text('Tidak menemukan data, silahkan ubah filter pencarian.');
				$('p#notifJudul').text('Informasi');
				$('#notifikasi').fadeIn('500');
				window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
			};
		})
		.fail(function(jqXHR, textStatus) {
			$('p#notifTeks').text('Error mengambil data detil laporan');
			$('p#notifJudul').text('Informasi');
			$('#notifikasi').fadeIn('500');
			window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
		})
		.always(function() {
			$('#loading').modal('hide');
		});
	}
	function selectBuilder(data, idPointer){
        if (data) {
            text = '<option value="">Semua Ruang</option>'
            $.each(data, function(key, value) {
                text += '<option value="' + value.RUANG + '" >' + value.RUANG + '</option>';
            });
            $('#' + idPointer + '').empty().html(text);
            return true;
        }
        return false;
    }

</script>