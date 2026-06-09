<style>
    /* FIX: Remove gray placeholder when DataTable is empty */
    .dataTables_scrollBody {
        min-height: auto !important;
    }
    .dataTables_empty {
        padding: 20px !important;
    }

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
    .rowReaktif {
    	background-color: tomato !important;
    }
    
    /* Custom Select2 styling for v3.x */
    .select2-container .select2-choice {
        height: 30px;
        line-height: 30px;
    }
    .select2-container .select2-choice > .select2-chosen {
        line-height: 28px;
    }
    .select2-container .select2-choice .select2-arrow {
        border-left: 1px solid #aaa;
        background: #ccc;
    }
</style>
<link rel="stylesheet" href="<?php echo base_url() ?>assets/css/global/global-function.css">

<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;">UPTD - TRANSAKSI REGISTRASI</span>
</div>
<div class="row-fluid">
    <div class="btn-group">
        <button type="button" id="btnTambah" class="btn btn-primary"><i class="fa fa-lg fa-plus"></i> Tambah</button>
        <button type="button" id="btnCari" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Cari Pendonor</button>
        <button type="button" id="btnCariKunjunganDonor" class="btn btn-inverse"><i class="fa fa-lg fa-list"></i> Cari Data Registrasi</button>
        <button type="button" id="btnUbah" class="btn btn-warning"><i class="fa fa-lg fa-save"></i> Ubah Data Pendonor</button>
        <button type="button" id="btnSimpan" class="btn btn-success"><i class="fa fa-lg fa-save"></i> Simpan</button>
        <button type="button" id="btnCariOnline" class="btn btn-info"  data-toggle="modal" data-target="#mdlCariRegOnlineDonor"><i class="fa fa-lg fa-search"></i> Ambil Reg Online</button>
        <!-- <input type="text" id="tempFoto" name="tempfoto"> -->
    </div>

</div>
<div class="row-fluid well">
	<?php $this->load->view('uptd/view_form_data_donor'); ?>
</div>
<div class="row-fluid well" style="margin-bottom: 20px;">
    <div class="row-fluid">
        <div class="row-fluid wrapper-judul">
            <div class="span3">
                <h4 class="judul">DAFTAR DONOR HARI INI</h4>
            </div>
            <div class="span9">
                <div class="btn-group right" style="margin-top: 6px; ">
                    <button type="button" id="btnReload" class="btn btn-success"><i class="fa fa-lg fa-refresh"></i> Muat Ulang</button>
                </div>
            </div>
        </div>
    </div>    
    <div class="row-fluid">
        <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
            <table id="tblDaftarDonor">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Waktu Registrasi</th>
                        <th>Waktu Pemeriksaan</th>
                        <th>No. Kartu Donor</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Golongan Darah</th>
                        <th>Tanggal Lahir / Umur</th>
                        <th>Kegiatan</th>
                        <th>No. Antrean</th>
                        <th>Alamat Rumah</th>
                        <th>No. HP</th>
                    </tr>
                </thead>
                <tbody id="tbdDaftarDonor"></tbody>
            </table>
        </div>
    </div>
</div>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false" data-default-loading-modal="">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="loading-notif" class="label label-important">Sedang memproses data. Mohon tunggu.</span>
    </div>
</div>

<?php
$this->load->view('uptd/view_modal_cari_donor');
$this->load->view('uptd/view_modal_cari_donor_online');
$this->load->view('uptd/view_modal_cari_kunjungan_donor');
?>
<div id="mdlRiwayatDonor" class="modal hide fade modal-medium-width" tabindex="-1" role="dialog" aria-labelledby="mdlCariDonorLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlCariDonorLabel">Riwayat Donor</h3>
    </div>
    <div class="modal-body">
        <div class="row-fluid well">
            <div class="row-fluid">
                <div class="row-fluid wrapper-judul">
                    <div class="span6">
                        <h4 class="judul">HASIL PENCARIAN</h4>
                    </div>
		            <div class="span6">
		                <div class="btn-group right" style="margin-top: 6px; ">
		                    <button type="button" id="btnRiwayatReload" class="btn btn-success"><i class="fa fa-lg fa-refresh"></i> Muat Ulang</button>
		                </div>
		            </div>
                </div>
            </div>    
            <div class="row-fluid">
                <div style="position: relative" class="ui-widget-header ui-corner-all ui-helper-clearfix">
		            <table id="tblDaftarHistoryDonor">
		                <thead></thead>
		                <tbody id="tbdDaftarHistoryDonor"></tbody>
		            </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <div id="containerBtnAksiCariDonor">
            <button id="btnBatalCariDonor" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
        </div>
    </div>
</div> <!--END OF MODAL-->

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

		// window init
		$('.date-masked').inputmask('d-m-y');
		initFormRegDonor();

		var $tblDaftarDonor = $('#tblDaftarDonor').DataTable({
			scrollY: "400px",
			scrollX: false,
			scrollCollapse: true, // CRITICAL: Collapse scroll container when empty!
			paging: true,
		pageLength: 50,
			dom: 'frtip',
			deferRender: true,
			processing: true,
			ajax: {
				url: '<?php echo site_url('uptd/trans_reg_donor/load_data_reg_today'); ?>',
				type: 'post',
				data: function () {
					return $('#frmFilter').serializeObject();
				}
			},
			columns: [
				{data: null, name: "no"},
				{data: "tgl_reg_kunjungan", class_name: 'col-center'},
				{data: "tgl_check_up", class_name: 'col-center'},
				{data: "no_kartu", class_name: 'col-center'},
				{data: "nama_donor"},
				{data: "jenis_kelamin"},
				{data: "golongan_darah_nama"},
				{data: "tgl_lahir_umur"},
				{data: "nama_agenda_uptd"},
				{data: "no_antrian"},
				{data: "alamat"},
				{data: "no_hp"}
			],
			rowCallback: function (row, data, index) {
				var no = index + 1;

				$(row).find('td:eq(0)').html(no);
			},
			language: {
				processing: "Memuat data...",
				emptyTable: "Belum ada data donor hari ini",
				zeroRecords: "Data tidak ditemukan",
				info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
				infoEmpty: "Tidak ada data"
			}
		});

		$(document).on('click', '#btnCari', function () {
			$('#mdlCariDonor').modal('show');
		});

		$(document).on('click', '#btnCariKunjunganDonor', function () {
			$('#mdlCariKunjunganDonor').modal('show');
		});

		$(document).on('click', '#btnReload', function () {
			showLoadingNotification();
			$tblDaftarDonor.ajax.reload(function () {

				$tblDaftarDonor.columns.adjust();
				hideLoadingNotification();
			});
		});

		$(document).on('click', '#btnTambah', function () {
			initFormRegDonor();
		});

		$('#btnSimpan').on('click', function () {
			// Validasi field selectPegawai
			var selectPegawai = $('#selectPegawai').val();
			if (!selectPegawai || selectPegawai === '') {
				bootbox.alert('Nama Petugas harus dipilih!');
				$('#selectPegawai').focus();
				return false;
			}
			
			if ($('#frmRegDonor').valid()) {
				var data = $('#frmRegDonor').serializeObjectDisabledElement();
				//var form = $('#frmRegDonor')[0];
				//var data = new FormData(form);
				$.ajax({
					url: '<?php echo site_url('uptd/trans_reg_donor/simpan'); ?>',
					type: 'post',
					dataType: 'json',
					data: data,
					beforeSend: function () {
						showLoadingNotification("Sedang menyimpan. Mohon tunggu..");
					},
					success: function (response) {
						bootbox.alert(response.msg);
						if (response.status) {
							disableForm('frmRegDonor', '#inputNoKartuDonor');

							$('#selectPegawai').select2('enable', false);
							// set data to the form
							setDataToFrmRegDonor(response.data, true);
							$('#textNoKartuUpload').val(response.data.no_kartu);

							if($('#textNoKartuUpload').val() != '') {
								var form2 = $('#frmUpload')[0];
					            var data2 = new FormData(form2);
					            $.ajax({
					                url: '<?php echo site_url('uptd/trans_reg_donor/uploadfoto'); ?>',
					                type: 'post',
					                dataType: 'json',
					                enctype: 'multipart/form-data',
					                processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
					                contentType: false,
					                cache: false,
					                data: data2,
					                success: function (response2) {
					                    //if (response.msg == 'simpan OK') {
					                    	var noKartu = response.data.no_kartu;
					                    	var fileName = response2.fileName;
					                        $.ajax({
					                        	url: '<?php echo site_url('uptd/trans_reg_donor/db_update_foto'); ?>',
					                        	type: 'post',
					                        	dataType: 'json',
					                        	data: {noKartu:noKartu, fileName:fileName},
					                        	success: function (response3) {
											        $.ajax({
											        	url: '<?php echo site_url('uptd/trans_reg_donor/loadfoto2'); ?>',
											        	type: 'POST',
											        	data: {namafoto:fileName},
											        	success: function (result) {
											        		$('#imgFoto').attr('src','data:image/png;base64,' + result);
											        	}
											        });
					                        	}
					                        });
					                }
					            });
							}

							$('#photo').val('');
							$('#photo').prop('disabled', true);
							$('#btnSimpan').prop('disabled', true);
							$('#btnUbah').prop('disabled', true);
							// reload table kunjungan hari ini - direct reload lebih efisien
							$tblDaftarDonor.ajax.reload();

							$('.bootbox div.modal-body').before('<div class="modal-header btn-success"><h4 class=""></h4></div>');
						} else {
							$('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
						}
					},
					error: function () {
						bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
						$('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
					},
					complete: function () {
						hideLoadingNotification();
					}
				});
			}
		});

		$(document).on('click', '#btnUbah', function () {
			enableForm('frmRegDonor');
			enableForm('frmUpload');
			$('#photo').val('');
			$('#inputStatusCekal').prop('disabled', true);

			resetValidationForm('frmRegDonor');
			$('#inputNamaDonor').focus();
			$('#btnSimpan').prop('disabled', false);
			$('#btnUbah').prop('disabled', false);

			$('#selectPegawai').select2('enable', true);

			// set aksi
			$('#aksi').val('update');
		});

		$(document).on('click', '#tblHasilCariDonor tr', function () {
			var $tr = $(this)
					, data = $tblHasilCariDonor.row($tr).data()
					;
			if (data && typeof data.no_kartu !== 'undefined') {
				$('#btnUbah').prop('disabled', false);
				ajaxLoadDataPendonorById(data.no_kartu);
				$('#mdlCariDonor').modal('hide');
			}
		});

		$('#tblHasilCariKunjunganDonor tbody').on('click', 'tr', function (e) {
			e.preventDefault();

			var currentTr = $(this);

			// Check if table instance exists
			if (typeof $tblHasilCariKunjunganDonor === 'undefined') {
				console.error('$tblHasilCariKunjunganDonor is not defined');
				return;
			}

			var rowData = $tblHasilCariKunjunganDonor.row(currentTr).data();

			console.log('Row clicked, data:', rowData);

			if (rowData && typeof rowData.no_kartu !== 'undefined' && rowData.no_kartu) {
				$('#btnUbah').prop('disabled', false);
				ajaxLoadDataPendonorById(rowData.no_kartu, true);
				$('#mdlCariKunjunganDonor').modal('hide');
			} else {
				console.warn('No valid no_kartu in row data');
			}
		});

		$('#tblDaftarDonor tbody').on('click', 'tr', function () {
			var currentTr = $(this)
					;
			var rowData = $tblDaftarDonor.row(currentTr).data();

			if (rowData && typeof rowData.no_kartu !== 'undefined') {
				$('#btnUbah').prop('disabled', false);
				ajaxLoadDataPendonorById(rowData.no_kartu, true);
			}
		});

		// Use changeDate event instead of blur for better compatibility with datepicker
		$(document).on('changeDate', '#dateTanggalLahir', function () {
			// Delay to ensure datepicker value is set
			setTimeout(function() {
				var namaDonor = $('#inputNamaDonor').val();
				var tanggalLahir = $('#inputTanggalLahir').val();

				// Calculate and fill age field
				if (tanggalLahir && tanggalLahir.length === 10) {
					$('#inputUmurDonor').val(calcAge(tanggalLahir));
				}

				// Check for existing donor data if both fields are filled
				if (namaDonor && tanggalLahir) {
					$.ajax({
						url: "<?php echo site_url('uptd/trans_reg_donor/check_exist_before_reg'); ?>",
						type: 'post',
						dataType: 'json',
						data: {
							namaDonor: namaDonor,
							tanggalLahir: tanggalLahir
						},
						beforeSend: function () {
							showLoadingNotification("Sedang mengambil data. Mohon tunggu..");
						},
						success: function (response) {
							if (response.status) {
								$tblHasilCariDonor.rows.add(response.data).draw();
								$tblHasilCariDonor.columns.adjust();
								$('#mdlCariDonor').modal('show');

								bootbox.alert(response.msg);
							}
						},
						error: function () {
							bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
							$('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
						},
						complete: function () {
							hideLoadingNotification();
						}
					});
				}
			}, 100);
		});

		// Also handle manual typing (blur event with delay)
		$(document).on('blur', '#inputTanggalLahir', function () {
			// Delay to avoid conflict with datepicker
			setTimeout(function() {
				var namaDonor = $('#inputNamaDonor').val();
				var tanggalLahir = $('#inputTanggalLahir').val();

				// Calculate and fill age field
				if (tanggalLahir && tanggalLahir.length === 10) {
					$('#inputUmurDonor').val(calcAge(tanggalLahir));
				}

				// Check for existing donor data if both fields are filled
				if (namaDonor && tanggalLahir && tanggalLahir.length === 10) {
					$.ajax({
						url: "<?php echo site_url('uptd/trans_reg_donor/check_exist_before_reg'); ?>",
						type: 'post',
						dataType: 'json',
						data: {
							namaDonor: namaDonor,
							tanggalLahir: tanggalLahir
						},
						beforeSend: function () {
							showLoadingNotification("Sedang mengambil data. Mohon tunggu..");
						},
						success: function (response) {
							if (response.status) {
								$tblHasilCariDonor.rows.add(response.data).draw();
								$tblHasilCariDonor.columns.adjust();
								$('#mdlCariDonor').modal('show');

								bootbox.alert(response.msg);
							}
						},
						error: function () {
							bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
							$('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
						},
						complete: function () {
							hideLoadingNotification();
						}
					});
				}
			}, 200);
		});

		$('#inputTglDaftar').val(getServerDate());
		$('#inputTglDaftar').inputmask('dd-mm-yyyy', {
			oncomplete: function (e) {

			}
		});
		
		$(document).on('blur', '#inputTglDaftar', function() {
			validateBackDate();
		});
		
        $(document).on('shown', '#mdlRiwayatDonor', function () {
            $tblHasilCariDonor.columns.adjust();

        });

		window.$tblDaftarRiwayatDonor = $('#tblDaftarHistoryDonor').DataTable({
			scrollY: "400px",
			scrollX: false,
			//scrollCollapse: true,
			paging: true,
		pageLength: 50,
			dom: 'frtip',
			deferRender: true,
			processing: true,
			deferLoading: 0,  // CRITICAL: Don't auto-load on init - wait for row click!
			ajax: {
				url: '<?php echo site_url('uptd/trans_reg_donor/load_data_history_pendonor_by_id'); ?>',
				type: 'post',
				data: function () {
					return $('#frmRegDonor').serializeObjectDisabledElement();
				}
			},
			columns: [
				{data: null, name: "no", title: "no."},
				{data: "tgl_reg_kunjungan", class_name: 'col-center', title: "tgl. kunjungan", orderData: 2},
				{data: "sort_tgl_reg_kunjungan", visible: false},
				{data: "jenis_donor_teks", class_name: 'col-center', title: "jenis donor"},
				{data: "nama_pasien", class_name: 'col-center', title: "nama pasien"},
				{data: "barcode_kantong_darah", class_name: 'col-center', title: "barcode kantong"},
				{data: "no_kantong_darah", class_name: 'col-center', title: "no. kantong darah"},
				{data: "tgl_terima_darah", class_name: 'col-center', title: "tgl. terima darah", orderData: 8},
				{data: "sort_tgl_terima_darah", visible: false}
				// {data: "hasil_skrining", class_name: 'col-center', title: "hcv | h_bs_ag | hiv | sifilis"},
			],
			rowCallback: function (row, data, index) {
				var no = index + 1;

				$(row).find('td:eq(0)').html(no);
				
				// jika ketemu "1" di dalam string, tambahkan kelas penanda reaktif pada baris terkait
				if(data.hasilSkriningStatus && data.hasilSkriningStatus.match(/1/g)) {
					$(row).addClass('rowReaktif');
				}
			}
		});

		$(document).on('click', '#btnRiwayatReload', function () {
			showLoadingNotification();
			$tblDaftarRiwayatDonor.ajax.reload(function () {
				$tblDaftarRiwayatDonor.columns.adjust();
				hideLoadingNotification();
			});
		});
		$(document).on('click', '#tblHasilCariRegOnlineDonor tr', function () {
			var $tr = $(this), data = $tblHasilCariRegOnlineDonor.row($tr).data();
			if (data && typeof data.no_kartu !== 'undefined' && data.no_kartu) {

				ajaxLoadDataPendonorById(data.no_kartu, false, data);

			} else {
				initRegBaru();
				$('#btnUbah').prop('disabled', true);
				$('#btnSimpan').prop('disabled',false);
				$('#btnCariRiwayatDonor').prop('disabled',true);
				setDataToFrmRegDonor(data);

			}

			$('#mdlCariRegOnlineDonor').modal('hide');
		});

	}); // end of document ready
	
	function validateBackDate() {
		var $this = $('#inputTglDaftar')
				, tglDaftar = $this.val()
				;

		if (!passToday(tglDaftar)) {
			var maxBackDate = 7;
			// tidak diijinkan backdate lebih dari 7 hari
			if (dateDiff(tglDaftar, getServerDate()) > maxBackDate) {

				bootbox.alert('Tidak diizinkan <i>back date</i> lebih dari ' + maxBackDate + ' hari.', function () {
					$this.val(getServerDate());
					$this.focus();
				});
			}
		} else {
			bootbox.alert('Tanggal registrasi tidak diizinkan lebih besar dari hari ini.', function () {
				$this.val(getServerDate());
				$this.focus();
			});
		}	
	}
</script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/global/global-function.js"></script>