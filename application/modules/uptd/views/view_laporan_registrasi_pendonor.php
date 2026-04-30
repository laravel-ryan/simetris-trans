<?php
/**
 * @author Fajaris Ridho Al Haris
 * @author Dody Naftali (Packages = PACK_UPTD.LAP_REG_DONOR)
 * @update no.mantis 0002160: Laporan Registrasi Pendonor tambah Gol Darah (Fajaris 08-08-2017)
 * @since 31/07/2017
 */
?>
<style type="text/css">
    .input-prepend .left-col {
	    width: 83px;
	    text-align: left;
    }
    .goldar {
    	width: 90px;
	    margin-top: 5px;
    }
	.table-middle{
		vertical-align: middle !important;
		text-align: center !important;
	}
	.table-middle-row{
		vertical-align: middle !important;
		text-align: center !important;	
	}
	.tanggalRegistrasiAwal{
		width: 125px;
		text-align: center;	
	}
	.tanggalRegistrasiAkhir{
		width: 125px;
		text-align: center;	
	}
	.control-label{
		width: 100px !important;
	}
	.controls{
		margin-left: 115px !important;
	}
	.dropdown-laporan{
		width: 180px !important;	
		margin-top: 5px;
	}

	.handsontable .htDimmed{
		color: #030000;
		font-size: 9pt;	
	}

	.handsontable .wtBorder {
		display: none !important;
	}

	.handsontable table.htCore{
		border-collapse: collapse !important;
	}
	div.wrapper-judul {
		margin: 0px;
		text-align: left;
		background-image: -moz-linear-gradient(top, #770000, #FF0000);
		background-image: -webkit-linear-gradient(top, #770000, #FF0000);
		background-image: linear-gradient(to bottom, #770000, #FF0000);
	}
	h4.judul {
		display: inline-block;
		margin: 10px;
		padding: 0px;
		text-shadow: 2px 2px 8px palevioletred;
	}
	.table-hover tbody tr:hover > td, .table-hover tbody tr:hover > th {
		background-color: #fee97d;
	}
	.row{
		margin-left: 0px;
	}
	.kriteria{
		display: inline;
	}
	.kriteria-label{
		display: inline-block;
		width: 100px !important;
	}
	.kriteria-input{
		display: inline-block;
		width: 370px;
	}
	.kriteria-input-pelayanan{
		display: inline-block;
		width: 200px;
	}
	thead{
		border-color: black !important;
	}
	select[name="tabelRawatInap_length"]{
		width: 50px;
	}
	div.dataTables_filter{
		display: none !important;
	}

</style>
<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;">UPTD - LAPORAN REGISTRASI PENDONOR</span>
</div>
<div class="row">
	<ul id="myTab" class="nav nav-tabs nav-well">
		<li id="RegistrasiDonorLi" class="active"><a href="#lapRegistrasiDonor" id="RegistrasiDonor" class="" data-toggle="tab">Registrasi Donor</a></li>
		<li id="RegistrasiOnlineLi"><a href="#lapRegistrasiOnline" id="RegistrasiOnline" class="" data-toggle="tab">Registrasi Donor Online</a></li>	    
	</ul>
	<div id="myTabContent" class="tab-content well">

		<div class="tab-pane active" id="lapRegistrasiDonor">
			<form id="formRegistrasiDonor" class="form-inline">		
				<div class="row">
					<div class="kriteria-label">Tanggal Registrasi</div>
					<div class="kriteria-input">
						<div id="inputTanggalRegistrasi1" class="input-append date">
							<input id="tanggalRegistrasi1" class="tanggalRegistrasiAwal" data-autoclose="false" style="margin-top: 5px;" type="text" name="tanggalRegistrasi1" data-format="dd-MM-yyyy hh:mm" readonly/>
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
							</span>
						</div> s/d
						<div id="inputTanggalRegistrasi2" class="input-append date">
							<input id="tanggalRegistrasi2" class="tanggalRegistrasiAkhir" data-autoclose="false" style="margin-top: 5px;" type="text" name="tanggalRegistrasi2" data-format="dd-MM-yyyy hh:mm" readonly/>
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
							</span>
						</div>						
					</div>

					<div class="input-prepend">
					<span class="add-on left-col">
						<label for="selectGolonganDarah">Golongan Darah</label>
					</span>
					<?php showDropdownGolongandarah('name="golonganDarah" id="selectGolongandarah" class="goldar"'); ?>
					</div>

					<div class="input-prepend">
						<span class="add-on left-col"><label for="selectUsia">Umur</label></span>
						<select name="usia" id="selectUsia" class="goldar">
							<option value="">...</option>
							<option value="0 AND 17">18th</option>
							<option value="18 AND 23">18th - 24th</option>
							<option value="25 AND 42">25th - 44th</option>
							<option value="45 AND 58">45th - 59th</option>
							<option value="60 AND 150">60th</option>
						</select>					
					</div>
					<div class="input-prepend">
						<span class="add-on left-col"><label for="selectStatus">Status Terima</label></span>
						<select name="status" id="selectStatus" class="goldar">
							<option value="">...</option>
							<option value="= 1">Diterima</option>
							<option value="= 0">Ditolak</option>
							<option value="IS NULL">Belum Diproses</option>
						</select>					
					</div>

					<div class="kriteria" style="margin-left: 30px;">
						<button type="button" id="carilapRegistrasiDonor" class="btn btn-primary" style="margin-top: 5px; width: 64px; font-size: 12px;"><i class="icon-white icon-search"></i>Cari</button>
						<button type="button" id="downloadExcel" class="btn btn-success" style="margin-top: 5px; font-size: 12px;"><i class="icon-white icon-download-alt"></i>Download</button>							
					</div>
				</div>			
			</form>
			<div class="wrapper-judul">
				<h4 class="judul">LAPORAN REGISTRASI PENDONOR</h4>
			</div>
			<div id="tabelRegistrasiDonor" style="margin-bottom: 14px;"></div>
		</div>

		<div class="tab-pane" id="lapRegistrasiOnline">
			<form id="formRegistrasiOnline" class="form-inline">			
				<div class="row">
					<div class="kriteria-label">Tanggal Rencana Kegiatan</div>
					<div class="kriteria-input">
						<div id="inputTanggalRegistrasi1Online" class="input-append date">
							<input id="tanggalRegistrasi1Online" class="tanggalRegistrasiAwal" data-autoclose="false" style="margin-top: 5px;" type="text" name="tanggalRegistrasi1Online" data-format="dd-MM-yyyy hh:mm" readonly/>
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
							</span>
						</div> s/d
						<div id="inputTanggalRegistrasi2Online" class="input-append date">
							<input id="tanggalRegistrasi2Online" class="tanggalRegistrasiAkhir" data-autoclose="false" style="margin-top: 5px;" type="text" name="tanggalRegistrasi2Online" data-format="dd-MM-yyyy hh:mm" readonly/>
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
							</span>
						</div>		

					</div>

				<!-- 	<div class="input-prepend">
					<span class="add-on left-col">
						<label for="selectGolonganDarahOnline">Golongan Darah</label>
					</span>
					<?php showDropdownGolongandarah('name="golonganDarahOnline" id="selectGolongandarahOnline" class="goldar"'); ?>
					</div> -->

					<div class="input-prepend">
						<span class="add-on left-col"><label for="inputCariKegiatan">Kegiatan</label></span>
						<select name="cariKegiatanDonor" id="inputCariKegiatan" class="goldar">
							
						</select>					
					</div>
					<div class="input-prepend">
						<span class="add-on left-col"><label for="selectStatusOnline">Status Pendonor</label></span>
						<select name="status" id="selectStatusOnline" class="goldar">
							<option value="">...</option>
							<option value="2">Sudah Di Ambil</option>
							<option value="1">Belum Di Ambil</option>
						</select>					
					</div>

					<div class="kriteria" style="margin-left: 30px;">
						<button type="button" id="carilapRegistrasiOnline" class="btn btn-primary" style="margin-top: 5px; width: 64px; font-size: 12px;"><i class="icon-white icon-search"></i>Cari</button>
						<button type="button" id="downloadExcelOnline" class="btn btn-success" style="margin-top: 5px; font-size: 12px;"><i class="icon-white icon-download-alt"></i>Download</button>							
					</div>
				</div>			
			</form>
			<div class="wrapper-judul">
				<h4 class="judul">LAPORAN REGISTRASI DONOR ONLINE</h4>
			</div>
			<div id="tabelRegistrasiOnline" style="margin-bottom: 14px;"></div>
		</div>
	</div>
</div>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading-notif" class="label label-important">Sistem sedang memproses data, silakan tunggu sejenak...</span>
	</div>
</div>
<script type="text/javascript">

	var $tabelRegistrasiDonorInstance = null;
	var $tabelRegistrasiOnlineInstance = null;

	$(document).ready(function () {

		initHansontableTable1();
		initHansontableTable2();
		setOptionKegiatanDonor();
		function initHansontableTable1(response) {
			$('#tabelRegistrasiDonor').addClass('table-hover');
			var data = response;
			$("#tabelRegistrasiDonor").handsontable({
				data: data,
				enterBeginsEditing: false,
				startRows: 5,
				scrollH: 'auto',
				stretchH: 'all',
				height: 350,
				columnSorting: true,
				// colWidths: [8, 8, 30, 8, 8, 8, 8, 30, 8, 10, 30, 30, 10, 20, 30, 30],
				colHeaders: [
					'<b>No.Kartu Donor</b>',
					'<b>Tgl. Registrasi</b>',
					'<b>Nama Pendonor</b>',
					'<b>Jenis Kelamin</b>',
					'<b>Golongan Darah</b>',
					'<b>Tanggal Lahir</b>',
					'<b>Umur</b>',
					'<b>Alamat Rumah</b>',
					'<b>No.HP</b>',
					'<b>HB</b>',
					'<b>STATUS KANTONG</b>',
					'<b>KET. STATUS KANTONG</b>',
					'<b>BB</b>',
					'<b>STATUS DONOR</b>',
					'<b>STATUS TERIMA</b>',
					'<b>KET. STATUS TERIMA</b>',
				],
				columns: [
					{
						data: 'noKartu',
						type: 'text',
						readOnly: true
					},
					{
						data: 'tgl_registrasi',
						type: 'text',
						readOnly: true
					},
					{
						data: 'namaPendonor',
						type: 'text',
						readOnly: true
					},
					{
						data: 'gender',
						type: 'text',
						readOnly: true
					},
					{
						data: 'golonganDarah',
						type: 'text',
						readOnly: true
					},
					{
						data: 'tglLahir',
						type: 'text',
						readOnly: true
					},
					{
						data: 'umur',
						type: 'text',
						readOnly: true
					},
					{
						data: 'alamat',
						type: 'text',
						readOnly: true
					},
					{
						data: 'noTlp',
						type: 'text',
						readOnly: true
					},
					{
						data: 'hb',
						type: 'text',
						align: 'center',
						readOnly: true
					},
					{
						data: 'status_kantong',
						type: 'text',
						readOnly: true
					},
					{
						data: 'ket_status_kantong',
						type: 'text',
						readOnly: true
					},
					{
						data: 'bb',
						type: 'text',
						readOnly: true
					},
					{
						data: 'status_donor',
						type: 'text',
						readOnly: true
					},
					{
						data: 'status_terima',
						type: 'text',
						readOnly: true
					},
					{
						data: 'ket_status_terima',
						type: 'text',
						readOnly: true
					}
				],
				rowHeaders: true,
				readOnly: true
			});
			$tabelRegistrasiDonorInstance = $('#tabelRegistrasiDonor').handsontable('getInstance');
		};

		function initHansontableTable2(response) {
			$('#tabelRegistrasiOnline').addClass('table-hover');
			var data = response;
			$("#tabelRegistrasiOnline").handsontable({
				data: data,
				enterBeginsEditing: false,
				startRows: 5,
				scrollH: 'auto',
				stretchH: 'all',
				height: 350,
				columnSorting: true,
				// colWidths: [8, 8, 30, 8, 8, 8, 8, 30, 8, 10, 30, 30, 10, 20, 30, 30],
				colHeaders: [
					'<b>Tgl Rencana</b>',
					'<b>NIK</b>',
					'<b>Nama Pendonor</b>',
					'<b>Jenis Kelamin</b>',
					'<b>Golongan Darah</b>',
					'<b>Tanggal Lahir</b>',
					'<b>Umur</b>',
					'<b>Alamat Rumah</b>',
					'<b>No.HP</b>',
					'<b>Donor Ke</b>',
					'<b>Tgl Donor Terakhir</b>',
					'<b>Nama Kegiatan</b>',
					'<b>Lokasi</b>',
					'<b>Tgl Mendaftar</b>'
				],
				columns: [
					{
						data: 'tglRencana',
						type: 'text',
						readOnly: true
					},
					{
						data: 'nik',
						type: 'text',
						readOnly: true
					},
					{
						data: 'namaPendonor',
						type: 'text',
						readOnly: true
					},
					{
						data: 'gender',
						type: 'text',
						readOnly: true
					},
					{
						data: 'golonganDarah',
						type: 'text',
						readOnly: true
					},
					{
						data: 'tglLahir',
						type: 'text',
						readOnly: true
					},
					{
						data: 'umur',
						type: 'text',
						readOnly: true
					},
					{
						data: 'alamat',
						type: 'text',
						readOnly: true
					},
					{
						data: 'noTlp',
						type: 'text',
						readOnly: true
					},
					{
						data: 'donorKe',
						type: 'text',
						align: 'center',
						readOnly: true
					},
					{
						data: 'tglDonorTerakhir',
						type: 'text',
						readOnly: true
					},
					{
						data: 'namaKegiatan',
						type: 'text',
						readOnly: true
					},
					{
						data: 'lokasi',
						type: 'text',
						readOnly: true
					},
					{
						data: 'tglMendaftar',
						type: 'text',
						readOnly: true
					}
				],
				rowHeaders: true,
				readOnly: true
			});
			$tabelRegistrasiOnlineInstance = $('#tabelRegistrasiOnline').handsontable('getInstance');
		};

		$('.tanggalRegistrasiAwal').val(getServerDate() + ' 00:00')
		$('.tanggalRegistrasiAkhir').val(getServerDate() + ' 23:59')

		$('.date').datetimepicker({
			language: 'pt-BR',
			pickTime: true,
			format: 'dd-MM-yyyy hh:mm',
			autoclose: true
		});

		function cari_laporan() {
			$.ajax({
				url: "<?php echo site_url('uptd/laporan_registrasi_pendonor/cari_laporan') ?>",
				type: 'POST',
				dataType: 'JSON',
				data: $('#formRegistrasiDonor').serialize(),
				beforeSend: function () {
					$('#loading').modal('show');
				},
				success: function (response) {
					// console.log(response['detail_data']);
					if (response['detail_data'].length) {
						initHansontableTable1(response['detail_data']);

					} else {
						initHansontableTable1([]);
						toastr.info('Data tidak ditemukan, silakan ulangi pencarian');
					}
				},
				complete: function () {
					$('#loading').modal('hide');
				}
			});
		}

		$(document).on('click', '#carilapRegistrasiDonor', function () {

			cari_laporan();
		});

		function cari_laporan_online() {
			$.ajax({
				url: "<?php echo site_url('uptd/laporan_registrasi_pendonor/cari_laporan_online') ?>",
				type: 'POST',
				dataType: 'JSON',
				data: $('#formRegistrasiOnline').serialize(),
				beforeSend: function () {
					$('#loading').modal('show');
				},
				success: function (response) {
					// console.log(response['detail_data']);
					if (response['detail_data'].length) {
						initHansontableTable2(response['detail_data']);

					} else {
						initHansontableTable2([]);
						toastr.info('Data tidak ditemukan, silakan ulangi pencarian');
					}
				},
				complete: function () {
					$('#loading').modal('hide');
				}
			});
		}

		$(document).on('click', '#carilapRegistrasiOnline', function () {

			cari_laporan_online();
		});

	});
	function setOptionKegiatanDonor(){
        $.ajax({
            url: "<?php echo site_url('uptd/trans_reg_donor/get_kegiatan_donor') ?>",
            type: 'get',
            dataType: 'json',
            success: function (response) {
                if (response['status']) {
                    
                    let optionKegiatan = '<option value="0">TAMPILKAN SEMUA</option>';
                    $.each(response['data'], function (index, value) {
                        optionKegiatan += '<option value="'+value['id']+'">'+value['nama_kegiatan_uptd']+'</option>'; 
                    });
                    
                    $('#inputCariKegiatan').append(optionKegiatan);
                }
            }
        });
    }
	$(document).on('click', '#downloadExcel', function () {
		var urldownload = "<?php echo site_url('uptd/laporan_registrasi_pendonor/download_excel/print') ?>";
		$.fileDownload(urldownload, {
			preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
			failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
			httpMethod: "POST",
			data: $('#formRegistrasiDonor').serialize()
		});
		return false;
	});

	$(document).on('click', '#downloadExcelOnline', function () {
		var urldownload = "<?php echo site_url('uptd/laporan_registrasi_pendonor/download_excel_online/print') ?>";
		$.fileDownload(urldownload, {
			preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
			failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
			httpMethod: "POST",
			data: $('#formRegistrasiOnline').serialize()
		});
		return false;
	});
</script>
