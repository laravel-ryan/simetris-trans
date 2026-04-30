<style>
	div.wrapper-judul {
		background-color: #333;
		color: #FFF;
		margin: 0px;
		text-align: left;
	}
	h4.judul {
		display: inline-block;
		margin: 10px;
		color:#FFFFFF;
		padding: 0px;
	}
	.add-on {
		margin-top: 0px !important;
		text-align: left !important;
		cursor: pointer;
	}
	.btnClearForm {
		cursor: pointer;
	}
	.center {
		text-align: center;
	}
</style>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading-notif" class="label label-important">Sistem sedang memproses data, silakan tunggu sejenak...</span>
	</div>
</div>

<div class="row">
	<span class="blinker pull-right" style="padding: 10px;">LAPORAN REAKSI TRANSFUSI</span>
</div>

<div class="span12 well">
	<div class="bs-docs-example">
		<div class="row-fluid">
			<form id="formFilter">
				<div class="span6">
					<table width="100%">
						<tr>
							<td width="20%"><label>Tanggal Transfusi</label></td>
							<td width="80%">
								<div id="tanggalAwal" class="input-append date">
									<input type="text" id="inputTglAwal" name="inputTglAwal" class="input-mini" data-format="dd-MM-yyyy"></input>
									<span class="add-on"><i data-time-icon="icon-time" class="icon-calendar"></i></span>
								</div>
								s/d
								<div id="tanggalAkhir" class="input-append date">
									<input type="text" id="inputTglAkhir" name="inputTglAkhir" class="input-mini" data-format="dd-MM-yyyy"></input>						
									<span class="add-on"><i data-time-icon="icon-time" class="icon-calendar"></i></span>
								</div>
								&nbsp;<a class="btnClearForm"><i class="fa fa-lg fa-close"></i></a>
							</td>
						</tr>
						<tr>
							<td></td>
							<td>
								<button type="button" class="btn btn-lg btn-info" id="btnCari"><i class="fa fa-lg fa-search"></i>&nbsp;CARI</button>
								<button type="button" class="btn btn-lg btn-inverse" id="btnDownload"><i class="fa fa-lg fa-download"></i>&nbsp;DOWNLOAD</button>
							</td>
						</tr>
					</table>
				</div>
			</form>
		</div>
		<br>
		<div class="row-fluid">
			<div class="wrapper-judul">
				<h4 class="judul">DETAIL DATA</h4>
                <a href="#" onclick="exportExcel(this,'table_download','laporan_keluar_pasien_inap')">
                    <div class="btn-group pull-right" style="margin-top: 5px; margin-right: 5px;">
                        <button type="button" class="btn btn-lg btn-success" id="btnDownloadLaporanDetail" disabled><i class="fa fa-lg fa-download"></i>&nbsp;DOWNLOAD</button>
                    </div>
                </a>
			</div>		
			<div>
				<table id="table_laporan" class="display" style="cursor: pointer;">
					<thead>
						<tr>
							<th rowspan="2">NO</th>
							<th rowspan="2">Tgl. Diterima</th>
							<th rowspan="2">Tgl. Diterima Sort</th>
							<th rowspan="2">Tgl. Pemakaian</th>
							<th rowspan="2">Tgl. Pemakaian Sort</th>
							<th rowspan="2">Nama Pasien</th>
							<th rowspan="2">Noreg</th>
							<th rowspan="2">No. RM</th>
							<th rowspan="2">Goldar</th>
							<th rowspan="2">Ruang</th>
							<th rowspan="2">Jenis Darah</th>
							<th colspan="3">Reaksi</th>
							<th colspan="3">Pelapor</th>
							<th rowspan="2">DPJP</th>
							<th rowspan="2">No. Kantong</th>
							<th rowspan="2">No. Barcode</th>
							<th rowspan="2">Identitas</th>
							<th rowspan="2">Tgl. Crossmatch</th>
							<th rowspan="2">Tgl. Crossmatch Sort</th>
							<th rowspan="2">Noreg Crossmatch</th>
							<th rowspan="2">No. Sampel</th>
							<th rowspan="2">Goldar Uji</th>
							<th rowspan="2">Goldar Sampel</th>
							<th rowspan="2">Uji Serasi</th>
						</tr>
						<tr>
							<th>15 Menit</th>
							<th>1 Jam</th>
							<th>4 Jam</th>
							<th>15 Menit</th>
							<th>1 Jam</th>
							<th>4 Jam</th>
						</tr>
					</thead>
				</table>
			</div>
			<div style="display: none;">
				<table id="table_download" class="table" border="1">
					<style>
						th {
							text-align: center;
						}
					</style>
					<thead>
						<tr>
							<th rowspan="2">NO</th>
							<th rowspan="2">Tgl. Diterima</th>
							<th rowspan="2">Tgl. Pemakaian</th>
							<th rowspan="2">Nama Pasien</th>
							<th rowspan="2">Noreg</th>
							<th rowspan="2">No. RM</th>
							<th rowspan="2">Goldar</th>
							<th rowspan="2">Ruang</th>
							<th rowspan="2">Jenis Darah</th>
							<th colspan="3">Reaksi</th>
							<th colspan="3">Pelapor</th>
							<th rowspan="2">DPJP</th>
							<th rowspan="2">No. Kantong</th>
							<th rowspan="2">No. Barcode</th>
							<th rowspan="2">Identitas</th>
							<th rowspan="2">Tgl. Crossmatch</th>
							<th rowspan="2">Noreg Crossmatch</th>
							<th rowspan="2">No. Sampel</th>
							<th rowspan="2">Goldar Uji</th>
							<th rowspan="2">Goldar Sampel</th>
							<th rowspan="2">Uji Serasi</th>
						</tr>
						<tr>
							<th>15 Menit</th>
							<th>1 Jam</th>
							<th>4 Jam</th>
							<th>15 Menit</th>
							<th>1 Jam</th>
							<th>4 Jam</th>
						</tr>
					</thead>
					<tbody id="table_body_download"></tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	var tabelLaporan;
	$(document).ready(function() {
		$('#tanggalAwal, #tanggalAkhir').datetimepicker({
			language: 'pt-BR',
			autoclose: true,
			pickTime: false
		});

		$('#inputTglAwal, #inputTglAkhir').val(getServerDate());

		$(document).on('focus', '#inputTglAwal, #inputTglAkhir', function () {
			$(this).mask("99-99-9999");
		});

        $(document).on('click', '.btnClearForm', function() {
            $(this).closest('tr').find('input, select').val('');
        });

		tabelLaporan = $('#table_laporan').DataTable({
			scrollY: true,
			scrollX: true,
			scrollCollapse: true,
			pagingType: 'full_numbers',
			pageLength: 20,
			bLengthChange: false,
			bFilter: true,
			keys: true,
			deferRender: true,
			searching: false,
	        columnDefs: [
				{targets: [1], orderData: [2]},
				{targets: [3], orderData: [4]},
				{targets: [21], orderData: [22]}
			],
			columns: [
				{data: null, class: 'center', sorting: false},
				{data: 'TGL_DITERIMA', class: 'center'},
				{data: 'TGL_DITERIMA_SORT', visible: false},
				{data: 'TGL_PEMAKAIAN', class: 'center'},
				{data: 'TGL_PEMAKAIAN_SORT', visible: false},
				{data: 'NAMA_PASIEN'},
				{data: 'NOREG', class: 'center'},
				{data: 'NO_RM', class: 'center'},
				{data: 'GOLDAR', class: 'center'},
				{data: 'RUANG'},
				{data: 'JENIS_DARAH'},
				{data: 'REAKSI2', class: 'center'},
				{data: 'REAKSI3', class: 'center'},
				{data: 'REAKSI4', class: 'center'},
				{data: 'PELAPOR2'},
				{data: 'PELAPOR3'},
				{data: 'PELAPOR4'},
				{data: 'DPJP'},
				{data: 'NO_KANTONG', class: 'center'},
				{data: 'NO_BARCODE', class: 'center'},
				{data: 'IS_IDENTITAS_SESUAI', class: 'center'},
				{data: 'TGL_UJI', class: 'center'},
				{data: 'TGL_UJI_SORT', visible: false},
				{data: 'NOREG_UJI', class: 'center'},
				{data: 'KODE_SAMPEL', class: 'center'},
				{data: 'GOLDAR_UJI_KANTONG', class: 'center'},
				{data: 'GOLDAR_UJI_SAMPEL', class: 'center'},
				{data: 'HASIL_UJI_SERASI', class: 'center'},
			],
			rowCallback: function (row, data, index) {
				var page_info = tabelLaporan.page.info();
				var page = page_info.page;
				var start = page_info.start;
				var no = start + index + 1;
				$(row).find('td:eq(0)').html(no);
				$('td', row).attr('nowrap', 'nowrap');
			}
		});

		$('#table_laporan').on('click', 'tr', function () {
			if ($(this).hasClass('selected')) {
				$(this).removeClass('selected');
			} else {
				tabelLaporan.$('tr.selected').removeClass('selected');
				$(this).addClass('selected');
			}
		});

		$(document).on('click', '#btnCari', function() {
			loadLaporan();
		});
	});

	function loadLaporan() {
		$.ajax({
			url: "<?php echo site_url('uptd/laporan_reaksi_transfusi/loadLaporan') ?>",
			type: 'post',
			data: $('#formFilter').serializeObject(),
			dataType: 'json',
			beforeSend: function () {
				$('#loading').modal('show');
				tabelLaporan.clear().draw();
				$('#table_body_download').html('');
				$('#btnDownloadLaporanDetail').prop('disabled', true);
			},
			success: function (response) {
				if (response.status) {
					tabelLaporan.rows.add(response.data).draw();
					generateTabelDownload(response.data);
					$('#btnDownloadLaporanDetail').prop('disabled', false);
				} else {
					if (response.msg) {
						bootbox.alert(response.msg);
					}
				}
			},
			complete: function () {
				$('#loading').modal('hide');
			}
		});
	}

    function exportExcel(button, idTabel, fileName) {
        var html = document.getElementById(idTabel).outerHTML;
        var url = 'data:application/vnd.ms-excel,' + escape(html); 
        button.setAttribute('href', url);
        button.setAttribute('download', fileName + '.xls');
        return false;
    }

    function generateTabelDownload(data) {
    	$('#table_body_download').html('');
    	var html = '';
    	$.each(data, function (i, val) {
    		html += '<tr>';
    		html += '<td style="text-align: center;">' + (i + 1) + '</td>';
    		html += '<td style="text-align: center;">' + ((val.TGL_DITERIMA) ? val.TGL_DITERIMA : '') + '</td>';
    		html += '<td style="text-align: center;">' + ((val.TGL_PEMAKAIAN) ? val.TGL_PEMAKAIAN : '') + '</td>';
    		html += '<td>' + ((val.NAMA_PASIEN) ? val.NAMA_PASIEN : '') + '</td>';
    		html += '<td style="text-align: center;">' + ((val.NOREG) ? val.NOREG.toString() : '') + '</td>';
    		html += '<td style="text-align: center;">' + ((val.NO_RM) ? val.NO_RM.toString() : '') + '</td>';
    		html += '<td style="text-align: center;">' + ((val.GOLDAR) ? val.GOLDAR : '') + '</td>';
    		html += '<td>' + ((val.RUANG) ? val.RUANG : '') + '</td>';
    		html += '<td>' + ((val.JENIS_DARAH) ? val.JENIS_DARAH : '') + '</td>';
    		html += '<td style="text-align: center;">' + ((val.REAKSI2) ? val.REAKSI2 : '') + '</td>';
    		html += '<td style="text-align: center;">' + ((val.REAKSI3) ? val.REAKSI3 : '') + '</td>';
    		html += '<td style="text-align: center;">' + ((val.REAKSI4) ? val.REAKSI4 : '') + '</td>';
    		html += '<td>' + ((val.PELAPOR2) ? val.PELAPOR2 : '') + '</td>';
    		html += '<td>' + ((val.PELAPOR3) ? val.PELAPOR3 : '') + '</td>';
    		html += '<td>' + ((val.PELAPOR4) ? val.PELAPOR4 : '') + '</td>';
    		html += '<td>' + ((val.DPJP) ? val.DPJP : '') + '</td>';
    		html += '<td style="text-align: center;">' + ((val.NO_KANTONG) ? val.NO_KANTONG : '') + '</td>';
    		html += '<td style="text-align: center;">' + ((val.NO_BARCODE) ? val.NO_BARCODE : '') + '</td>';
    		html += '<td style="text-align: center;">' + ((val.IS_IDENTITAS_SESUAI) ? val.IS_IDENTITAS_SESUAI : '') + '</td>';
    		html += '<td style="text-align: center;">' + ((val.TGL_UJI) ? val.TGL_UJI : '') + '</td>';
    		html += '<td style="text-align: center;">' + ((val.NOREG_UJI) ? val.NOREG_UJI : '') + '</td>';
    		html += '<td style="text-align: center;">' + ((val.KODE_SAMPEL) ? val.KODE_SAMPEL : '') + '</td>';
    		html += '<td style="text-align: center;">' + ((val.GOLDAR_UJI_KANTONG) ? val.GOLDAR_UJI_KANTONG : '') + '</td>';
    		html += '<td style="text-align: center;">' + ((val.GOLDAR_UJI_SAMPEL) ? val.GOLDAR_UJI_SAMPEL : '') + '</td>';
    		html += '<td style="text-align: center;">' + ((val.HASIL_UJI_SERASI) ? val.HASIL_UJI_SERASI : '') + '</td>';
    		html += '</tr>';
    	});
		$('#table_body_download').html(html);
    }
</script>