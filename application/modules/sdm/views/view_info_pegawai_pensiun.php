<style type="text/css">
.input-append .add-on, .input-prepend .add-on{
	text-align: left;      
	margin-top: 0px;
}
.input-append .active, .input-prepend .active{
	background-color: #eeeeee;
	border-color: #ccc;	
}
.input-append, .input-prepend{
	margin-bottom: 3px;
}
/*mdlAlasanPenonaktifan style*/
.add-on-custom-w {
    width: 100px !important;
    text-align: right !important;
}
.add-on-custom-w2 {
    width: 140px !important;
    text-align: right !important;
}
.input-date {
    width: 179px;
}
.labelEstimasi {
    background-color: #5BC0DE;
}
.labelTetap {
    background-color: #0FE09A;
}
form#frmPersiapanPensiun .add-on-textarea {
    height: 55px;
}
input.input-datemy {
	width: 50px;
}
td:nth-child(3) {
	padding: 0px 5px 0px 30px;
}
</style>
<div class="row-fluid">
	<span class="blinker right">SDM - INFO PEGAWAI AKAN PENSIUN</span>
</div>
<div class="row-fluid well">
<form id="frmFilterPegawaiPensiun" class="form-inline">
	<table cellpadding="">
	<tr>
		<td style="padding-right: 5px;">Jenis Tenaga/Profesi</td>
		<td>
		<select id="tipeNaker" name="tipeNaker">
			<option value="">-- Semua --</option>
			<option value="1">Dokter</option>
			<option value="2">Non Medis</option>
			<option value="3">Perawat</option>
			<option value="4">Tenaga Medis Lainnya</option>
		</select>
		<!--<label class="checkbox inline">-->
		<!-- <label>
			<input type="radio" id="radNakerDokter" name="tipeNaker" value="1" checked> <span>Dokter</span>
		</label>
		&nbsp;
		&nbsp;
		<label>
			<input type="radio" id="radNakerNonMedis" name="tipeNaker" value="2" checked> <span>Non Medis</span>
		</label>
		&nbsp;
		&nbsp;
		<label>
			<input type="radio" id="radNakerPerawat" name="tipeNaker" value="3"> <span>Perawat</span>
		</label>
		&nbsp;
		&nbsp;
		<label>
			<input type="radio" id="radNakerLain" name="tipeNaker" value="4"> <span>Tenaga Medis Lainnya</span>
		</label> -->
		</td>
		<td>Range Waktu</td>
		<td>
			<div class="input-append dateMMyyyy">
				<input class="input-datemy" value="" data-autoclose="true" data-format="mm-yyyy" type="text" name="tglMulaiRangePencarian" id="tglMulaiRangePencarian" data-placement="bottom">
	            <span class="add-on">
	                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
	            </span>
	        </div>
	        s/d
			<div class="input-append dateMMyyyy">
				<input class="input-datemy" value="" data-autoclose="true" data-format="mm-yyyy" type="text" name="tglSelesaiRangePencarian" id="tglSelesaiRangePencarian" data-placement="bottom">
	            <span class="add-on">
	                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
	            </span>
	        </div>
		</td>
		<td>
			&nbsp;
		</td>
	</tr>
	<tr>
		<td>Akan berakhir dalam</td>
		<td>
			<select id="selectPeriodeFilterPegawaiPensiun" name="periodeFilter">
				<option value="">...</option>
				<option value="3">3 Bulan</option>
				<option value="6">6 Bulan</option>
			</select>
		</td>
		<td>Jenis Pensiun</td>
		<td>
			<select id="jenisTglMulaiPensiun" name="jenisTglMulaiPensiun">
				<option value="">-- Semua --</option>
				<option value="estimasi">Estimasi</option>
				<option value="tetap">Tetap</option>
			</select>
		</td>
		<td style="padding-left: 2px; padding-right: 5px">
		<button type="button" id="btnPreviewPegawaiPensiun" class="btn btn-primary"><i class="icon-file icon-white"></i>Preview</button>
		</td>
	</tr>
	</table>
</form>
</div>
<div class="row-fluid well">
	<table id="tblInfoPegawaiPensiun" style="width: 100%;" class="table table-striped"></table>
	<div style="margin-top: 12px;">
        <span>Keterangan: </span>
        <span class="label labelEstimasi">Estimasi Pensiun</span>
        <span class="label labelTetap">Pensiun Tetap</span>
    </div>
</div>

<div id="mdlPersiapanPensiun" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="mdlAPersiapanPensiun" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
       	<!-- <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button> -->
        <h3 id="mdlAPersiapanPensiun">Form Persiapan Pensiun</h3>
    </div>
    <div class="modal-body">
        <form id="frmPersiapanPensiun" method="POST" action="#">
        	<input type="hidden" name="kodePegawai" id="kodePegawai">
        	<input type="hidden" name="penandaUpdate" id="penandaUpdate">
            <table>
                <tbody>
                    <tr>
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2">Tgl Mulai Pensiun</span>
                                <div id="divTglMulai" class="input-append date">
                                    <input class="input-date" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tglMulaiPenonaktifan" id="tglMulaiPenonaktifan" data-placement="bottom">
                                    <span class="add-on">
                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                    </span>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2">Tgl Pengajuan</span>
                                <div id="divTglPengajuan" class="input-append date">
                                    <input class="input-date" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tglPengajuanPenonaktifan" id="tglPengajuanPenonaktifan" data-placement="bottom">
                                    <span class="add-on">
                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                    </span>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2">No Surat</span>
                                <input type="text" name="noSuratPenonaktifan" id="noSuratPenonaktifan">
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2">File Surat</span>
                            	<input type="file" id="fileSuratPenonaktifan" name="fileSuratPenonaktifan">
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </form>
    </div>
    <div class="modal-footer">
        <div id="containerBtnAksiPenonaktifan">
            <button id="btnBatalPersiapanPensiun" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Batal</button>
            <button id="btnSimpanPersiapanPensiun" class="btn btn-success">Simpan</button>
        </div>
    </div>
</div>

<?php $this->load->view('sdm/view_general'); ?>
<script type="text/javascript" src="<?php echo base_url('assets/js/global/global-function.js'); ?>"></script>
<script  type="text/javascript">
var _mPegawaiPensiun;
	$(document).ready(function () {
		_mPegawaiPensiun = new mPegawaiPensiun;

		_mPegawaiPensiun.initTable();
		$(document).on('click', '#btnPreviewPegawaiPensiun', function () {
			_mPegawaiPensiun.loadDataPegawaiPensiun();
		});

		// $(document).on('change', '#selectPeriodeFilterPegawaiPensiun', function () {
		// 	$('#tglMulaiRangePencarian').val('');
		// 	$('#tglSelesaiRangePencarian').val('');
		// });	

		$(document).off('change', '#tglMulaiRangePencarian');	
		$(document).on('change', '#tglMulaiRangePencarian', function () {
			$('#selectPeriodeFilterPegawaiPensiun').val('');
			console.log('odading mang oleh');
		});		

		// $('#tglMulaiRangePencarian').on('select', function (e) {
		// 	$('#selectPeriodeFilterPegawaiPensiun').val('');
		// 	console.log('odading mang oleh');
		// });	

		$('#mdlPersiapanPensiun').on('hide.bs.modal', function (event) {
			if (event.namespace === 'bs.modal') { //avoid conflict execute function when datetimepicker selected
		        clearForm('frmPersiapanPensiun');
				$('#fileSuratPenonaktifan').val('');
		    }
		});

		$('#btnBatalPersiapanPensiun').on('click', function (event) {
			clearForm('frmPersiapanPensiun');
			$('#fileSuratPenonaktifan').val('');
		});

		// penonaktifan pegawai melalui halaman data induk pegawai
		$('#btnSimpanPersiapanPensiun').on('click', function (event) {
			fileSuratPenonaktifan = document.getElementById("fileSuratPenonaktifan").files.length;
				if($('#tglMulaiPenonaktifan').val() == ''){
					bootbox.alert("Tanggal Mulai Penonaktifan Harus Diisi.", function() {
					});
				}
				else if($('#noSuratPenonaktifan').val() == ''){
					bootbox.alert("No Surat Penonaktifan Harus Diisi.", function() {
					});
				}
				else if(fileSuratPenonaktifan == 0 && $('#penandaUpdate').val() == '0'){
					bootbox.alert("File Penonaktifan Harus Diisi / Unggah.", function() {
					});
				}
				else{
					$frmPersiapanPensiun = $('#frmPersiapanPensiun');
					var form = $frmPersiapanPensiun[0];
					var data = new FormData(form);
					var pesanKonfirmasi = 'Anda yakin melanjutkan proses penyiapan pensiun?';

					bootbox.dialog(pesanKonfirmasi,[
	                    {
	                        "label" : "Lanjutkan",
	                        "class" : "btn-success",
	                        "callback": function(e){
								penonaktifanPegawai(data);
	                        }
	                    },
	                    {
	                        "label" : "Batal",
	                        "class" : "btn-danger",
	                        "callback": function(e){

	                        }   
	                    }
	                ]);
				}
			//$('#mdlAlasanPenonaktifan').modal('hide');
			//bootbox.alert("Penonaktifan <strong>berhasil disimpan</strong> sementara. Proses penonaktifan akan dieksekusi ketika simpan keseluruhan data induk pegawai.");
		});

		$('.input-datemy').inputmask({mask: 'm-y'});

		$('.input-date').inputmask({mask: 'd-m-y'});

		$('.dateMMyyyy').datetimepicker({
			format: 'MM-yyyy',
			pickTime: false,
			minViewMode: 'months',
    		viewMode: 'months',
			//endDate: currentDate(getServerDate()),
			autoclose: true,
			// onChange: function(d,i){
			// 	$(this).change();
			// 	console.log('odading');
			// 	console.log(d);
			// 	console.log(i);
		 //     }
		});

		$('.date').datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			//endDate: currentDate(getServerDate()),
			autoclose: true,
			// onChange: function(d,i){
			// 	$(this).change();
			// 	console.log('odading');
			// 	console.log(d);
			// 	console.log(i);
		 //     }
		});
		

	}); // end of document ready

	function penonaktifanPegawai(data) {
		$.ajax({
			url: '<?php echo site_url('sdm/info_pegawai_pensiun/penonaktifanPegawai') ?>',
			type: 'post',
			dataType: 'json',
			enctype: 'multipart/form-data',
			processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
			contentType: false,
			cache: false,
			data: data,
			beforeSend: function (xhr) {
				showLoadingNotification('Sedang menyimpan data..');
			},
			success: function (response) {
				if(response.status == '1'){
					_mPegawaiPensiun.dataTable.ajax.reload();
				}
				bootbox.alert(response.msg);
			},
			error: function (xhr) {
				bootbox.alert('Penonaktifan pegawai belum berhasil disimpan.');
			},
			complete: function (jqXHR) {
				hideLoadingNotification();
				$('#mdlPersiapanPensiun').modal('hide');
			}
		});
	}

	function persiapkanPensiun(elem) {
    	trElem = $(elem).closest('tr');
    	if (trElem.hasClass('child')) {//Check if the current row is a child row
	        trElem = trElem.prev();//If it is, then point to the row before it (its 'parent')
	    }
		trData = _mPegawaiPensiun.dataTable.row(trElem).data();
		$('#kodePegawai').val(trData.kodePegawai);
		if(trData.isAlreadyPreparedForPensiun == '1'){
			var params = {
				url:'<?php echo site_url('sdm/info_pegawai_pensiun/loadDataNonAktif'); ?>',
				data : {
					'kodePegawai':trData.kodePegawai
				}
			}
			_mPegawaiPensiun.ajax(params, function(response, textStatus, jqXHR) {
				if(response.status){
					dataRes = response.dataForm;
					$('#penandaUpdate').val('1');
					$('#tglMulaiPenonaktifan').val(dataRes.tglMulaiPenonaktifan);
					$('#tglPengajuanPenonaktifan').val(dataRes.tglPengajuanPenonaktifan);
					$('#noSuratPenonaktifan').val(dataRes.noSuratPenonaktifan);
					$('#mdlPersiapanPensiun').modal('show');
				}
				else{
					bootbox.alert(response.msg);
				}
			});
		}
		else{
			$('#penandaUpdate').val('0');
			$('#mdlPersiapanPensiun').modal('show');
		}
	}

	function viewFilePensiun(elem) {
    	trElem = $(elem).closest('tr');
    	if (trElem.hasClass('child')) {//Check if the current row is a child row
	        trElem = trElem.prev();//If it is, then point to the row before it (its 'parent')
	    }
		trData = _mPegawaiPensiun.dataTable.row(trElem).data();
		var params = '';
		params+='id='+trData.idNonAktif;
		window.open('<?php echo site_url('/sdm/info_pegawai_pensiun/viewFilePensiun'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
    }

	var mPegawaiPensiun = function () {
		var self = this;
		this.dataTable = null;
		this.tblInfoPegawaiPensiunInitialized = false;

		this.ajax = function(params, callback) {
		    var async = true;
		    if (typeof params.async !== 'undefined') {
			async = params.async;
		    }

		    $.ajax({
			url: params.url,
			type: 'post',
			dataType: 'json',
			data: params.data,
			async: async,
			beforeSend: function () {
			    showLoadingNotification();
			},
			success: callback,
			error: function (jqXHR) {
				bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
			},
			complete: function (jqXHR) {
			    hideLoadingNotification();
			}
		    });
		}

		// init table -> called in fn loadTabsWhenShown
		this.initTable = function () {
			self.dataTable = $('#tblInfoPegawaiPensiun').DataTable({
				scrollY: "520px",
				scrollX: true,
				paging: false,
				//order: [[0, "asc"]],
				dom: 'ft',
				ajax: {
					url: '<?php echo site_url('sdm/info_pegawai_pensiun/loadDataPegawaiPensiun'); ?>',
					type: 'post',
					dataType: 'json',
					data: function (data, settings) {

						// to prevent to be executed on document ready
						if (self.tblInfoPegawaiPensiunInitialized) {
							var frm = $('#frmFilterPegawaiPensiun').serializeObject()
							, result = $.extend({}, frm, data);
							;
							return result;
						}
					}
				},
				columns: [
					{data: null, title: "", className: 'dt-center nowrap', orderable: false},
					// {
					// 	data: null,
					// 	title: "CETAK",
					// 	className: 'dt-center nowrap',
					// 	orderable: false,
					// 	render: function (data, type, row, meta) {

					// 	var html = '<button type="button" class="btnCetakPdf btn btn-warning"><i class="fa fa-lg fa-print"></i> PDF</button>';
					// 	return html;
					// 	}
					// },
					{data: "nip", title: "<b><?=strtoupper(LABEL_NIP)?></b>", className: 'dt-center nowrap'},
					{data: "nama", title: "<b>Nama</b>", className: 'nowrap'},
					{data: "namaSatkerKsm", title: "<b>Satuan Kerja/KSM</b>", className: 'nowrap'},
					{data: "namaProfesi", title: "<b>Profesi</b>", className: 'dt-center nowrap', orderData: 15},
					{data: "tanggalMulai", title: "<b>Tanggal Diangkat</b>", className: 'dt-center nowrap', orderData: 16},
					{data: "tanggalPensiun", title: "<b>Tanggal Pensiun</b>", className: 'nowrap'},
					{data: "masaBaktiTahun", title: "<b>Masa Bakti (Tahun)</b>", className: 'nowrap'},
					{data: "umur", title: "<b>Umur (Tahun)</b>", className: 'nowrap'},
					{data: "sisaHariAktif", title: "<b>Sisa Hari Aktif</b>", className: 'nowrap'},
					{	
						data: null,
					 	title: "<b>Aksi</b>", 
					 	className: 'nowrap',
					 	render: function (data, type, full, meta) {
					 		if(data.isAlreadyPreparedForPensiun == '0'){
					 			btnAksi = '<button type="button" onclick=persiapkanPensiun(this); class="btn btn-primary btn-sm">PERSIAPKAN PENSIUN</button>';
					 		}
					 		else{
					 			btnAksi = '<button type="button" onclick=persiapkanPensiun(this); class="btn btn-success btn-sm">UBAH PERSIAPAN</button>';
					 		}
						    return btnAksi;
						},
					},
					{
						data: null,
						title: 'File',
						className: "nowrap",
						render: function (data, type, full, meta) {
							btnAksi = '<div class="btn-group">'+
							  '<button type="button" onclick=viewFilePensiun(this); class="btn btn-success btn-sm">Lihat File</button>'+
							'</div>'
						    return btnAksi;
						},
						orderable: false
				    },
					{data: "tanggalMulaiSort", visible: false}, // column 10th - start from 0
					{data: "tanggalPensiunSort", visible: false}, // 11th
					{data: "isAlreadyPreparedForPensiun", visible: false} 
				],
				rowCallback: function (row, data, index) {
					if(data.isAlreadyPreparedForPensiun == '1'){
						$(row).addClass('success');
					}
					else{
						$(row).addClass('info');	
					}

					var no = index + 1;

					$(row).find('td:eq(0)').html(no);
				},
				initComplete: function (settings, json) {
					self.tblInfoPegawaiPensiunInitialized = true;
				}
			}); // $tblInfoPegawaiPensiun

			self.dataTable.columns.adjust();
		};

		// RENDER HANDS ON TABLE
		this.loadDataPegawaiPensiun = function (callback) {
			var selectPeriodeFilterPegawaiPensiun = $('#selectPeriodeFilterPegawaiPensiun').val();
			var tglMulaiRangePencarian = $('#tglMulaiRangePencarian').val();
			var tglSelesaiRangePencarian =$('#tglSelesaiRangePencarian').val();
			var tglMulaiRangePencarianRvs = '';
			var tglSelesaiRangePencarianRvs = '';
			if(tglMulaiRangePencarian != '' || tglSelesaiRangePencarian != ''){
				if(selectPeriodeFilterPegawaiPensiun != ''){
					bootbox.alert("Jika menggunakan range untuk pencarian maka kolom \"Akan Berakhir Dalam\" harus kosong.");
				}
				else{
					if(tglMulaiRangePencarian != '' && tglSelesaiRangePencarian != ''){
						tglMulaiRangePencarianRvs = tglMulaiRangePencarian.split("-").reverse().join("-");
						tglSelesaiRangePencarianRvs = tglSelesaiRangePencarian.split("-").reverse().join("-");
						var d1 = new Date(tglMulaiRangePencarianRvs);
						var d2 = new Date(tglSelesaiRangePencarianRvs);
						if(d1 > d2){
							bootbox.alert("Range awal tidak boleh lebih kecil dari range akhir.");
						}
						else{
							showLoadingNotification();
							self.dataTable.ajax.reload(function(response) {
								var $elm = $('[name="tipeNaker"]:checked');
								var statusText = $elm.next('span').text();
								$('#statusNakerText').text(statusText);
								$('#numRowsInfo').text(response.numRows);

								hideLoadingNotification();
							});
						}
					}
					else{
						bootbox.alert("Jika menggunakan range untuk pencarian maka range awal dan range akhir harus diisi.");
					}
				}
			}else{
				if(selectPeriodeFilterPegawaiPensiun != ''){
					showLoadingNotification();
					self.dataTable.ajax.reload(function(response) {
						var $elm = $('[name="tipeNaker"]:checked');
						var statusText = $elm.next('span').text();
						$('#statusNakerText').text(statusText);
						$('#numRowsInfo').text(response.numRows);

						hideLoadingNotification();
					});
				}else{
					bootbox.alert("Kolom range waktu atau kolom akan berakhir, harus diisi salah satu.");
				}
			}
		};

		// return {
		//     dataTable: self.dataTable
		// };
	};
</script>