<style type="text/css">
	div#accordion_hasil_pemeriksaan div.accordion-group div.accordion-heading{
		background-color: #006d27;
	}
	div#accordion_hasil_pemeriksaan div.accordion-group div.accordion-heading a{
		color: #ffffff;
		text-decoration: none;
	}
	div#accordion_hasil_pemeriksaan div.accordion-group{
		border: 1px solid #490909;
	}
	div#accordion_hasil_pemeriksaan .accordion-group .accordion-heading a:after {
	    display: inline-block;
	    width: 0;
	    height: 0;
	    margin-left: 9px;
	    border-color: transparent;
	    border-left-color: #cccccc;
	    border-style: solid;
	    border-width: 5px 0 5px 5px;
	    content: " ";
	}
	div#accordion_hasil_pemeriksaan .accordion-group .accordion-heading a.showed:after {
	    display: inline-block;
	    width: 0;
	    height: 0;
	    margin-left: 9px;
	    border-color: transparent;
	    border-top-color: #cccccc;
	    border-style: solid;
	    border-width: 5px 5px 0 5px;
	    content: " ";
	}
	.fs-12{
		font-size: 12px;
	}
	.accordion-inner{
		min-height: 431px;
	}

	table#tblHasilLab{
		width: 50%;
	}

	table#tblHasilLab tr td{ 
		border:none;
	}
	#contentRangkumanHasilPeriksa{
		font-size: 13px;
		line-height: 15px;
	}
</style>

<div id="mdlRangkumanHasilPemeriksaan" class="modal ide fade modal-extra-width" tabindex="-1" role="dialog" aria-labelledby="mdlRangkumanHasilPemeriksaanLabel" aria-hidden="true"  data-backdrop="static">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
		<h3 id="mdlRangkumanHasilPemeriksaanLabel"></h3>
	</div>
	<div class="modal-body">
		<div id="contentRangkumanHasilPeriksa" class="row-fluid">
			
		</div>
	</div>
	<div class="modal-footer">
		<button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
	</div>
</div> 

<div id="mdlTelaahKesehatanLuar" class="modal ide fade modal-extra-width" tabindex="-1" role="dialog" aria-labelledby="mdlTelaahKesehatanLuarLabel" aria-hidden="true"  data-backdrop="static">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
		<h3 id="mdlTelaahKesehatanLuarLabel"></h3>
	</div>
	<div class="modal-body">
		<form class="form-horizontal">
			<div class="control-group">
				<label style="font-size: 40px;" class="control-label" for="tgl_telaah">Tgl Telaah</label>
				<div class="controls">
				<div style="font-size:40px;" id="p_tgl_telaah"></div>
				</div>
			</div>
			<div class="control-group">
				<label style="font-size: 40px;" class="control-label" for="kesimpulan">Kesimpulan</label>
				<div class="controls">
				<div style="font-size:40px;" id="p_kesimpulan_telaah"></div>
				</div>
			</div>
			<div class="control-group">
				<label style="font-size: 40px;" class="control-label" for="rekomendasi">Rekomendasi</label>
				<div class="controls">
				<div style="font-size:40px;" id="p_rekomendasi_telaah"></div>
				</div>
			</div>
			<div id="iframeFileTelaah">

			</div>
		</form>
	</div>
	<div class="modal-footer">
		<button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
	</div>
</div> 

<div class="accordion" id="accordion_hasil_pemeriksaan">
  <div class="accordion-group">
    <div class="accordion-heading">
      <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion_hasil_pemeriksaan" href="#ahp_pemeriksaan_kesehatan">
        PEMERIKSAAN KESEHATAN
      </a>
    </div>
    <div id="ahp_pemeriksaan_kesehatan" class="accordion-body collapse">
      <div class="accordion-inner">
      		<div>
		      	<div class="wrapper-judul">
					<h4 class="judul">Histori Pemeriksaan Kesehatan</h4>
				</div>

				<div class="span12" style="margin-left: 0px;">
					<div id="htContentPemeriksaanKesehatan"></div>
				</div>
			</div>
			<div style="margin-top:180px;">
				<div class="wrapper-judul">
					<h4 class="judul">Histori Pemeriksaan Kesehatan di Luar RSS</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentPemeriksaanLuarPegawai"></div>
				</div>
			</div>
      </div>
    </div>
  </div>
  <div class="accordion-group">
    <div class="accordion-heading">
      <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion_hasil_pemeriksaan" href="#ahp_psikotes">
        PSIKOTES
      </a>
    </div>
    <div id="ahp_psikotes" class="accordion-body collapse">
      <div class="accordion-inner">



      	<form id="frmHasilPemeriksaanPegawai" enctype="multipart/form-data">
			<table>
				<tr>
					<td class="standartTdWidth">Tanggal Pemeriksaan</td>
					<td>
						<div id="dateTglPemeriksaanPegawai" class="input-append date standartInputWidth" style="margin-top: 0px">
							<input type="text"  id="tglPemeriksaanPegawai" name="tglPemeriksaanPegawai" style="width: 82%;" class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy"data-placement="bottom" disabled required>
							<span class="add-on" style="margin-top: 0px">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
							</span>
						</div>
					</td>
		  			<td class="standartTdWidth">File Pemeriksaan</td>
					<td><input class="standartInputWidth" type="file" id="filePemeriksaanPegawai" name="filePemeriksaanPegawai" disabled required></td>

				</tr>
				<tr>
					<td colspan="3"></td>
					<td>
						<div class="btn-group" style="padding-top: 5px;">
							<button type="button" id="btnTambahHasilPemeriksaanPegawai" class="btn btn-primary">Tambah</button>
							<button type="button" id="btnUbahHasilPemeriksaanPegawai" class="btn btn-warning" disabled>Ubah</button>
							<button type="button" id="btnSimpanHasilPemeriksaanPegawai" class="btn btn-success" disabled>Simpan</button>
							<button type="button" id="btnBatalHasilPemeriksaanPegawai" class="btn btn-danger" disabled>Batal</button>
						</div>
					</td>
				</tr>
			</table>
		</form>
		<div class="row-fluid wrapper-judul">
			<h4 class="judul">Histori Psikotes Pegawai</h4>
		</div>
		<div class="span12" style="margin-left: 0px;">
			<div id="htContentHasilPsikotesPegawai"></div>
		</div>
		<hr>
      </div>
    </div>
  </div>
  <div class="accordion-group">
    <div class="accordion-heading">
      <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion_hasil_pemeriksaan" href="#ahp_donor_darah">
        DONOR DARAH
      </a>
    </div>
    <div id="ahp_donor_darah" class="accordion-body collapse">
      <div class="accordion-inner">
      	<div class="label label-warning fs-12">Jumlah Sukarela : <span id="jumlah_donor_sukarela"></span></div>
      	<div class="label label-warning fs-12">Jumlah Pengganti : <span id="jumlah_donor_pengganti"></span></div>
      	<div class="label label-warning fs-12">Donor Selanjutnya : <span id="donor_selanjutnya"></span></div>
      	<div style="margin-bottom: 10px;"></div>
        	<div class="row-fluid wrapper-judul">
				<h4 class="judul">Histori Donor Darah</h4>
			</div>
			<div class="span12" style="margin-left: 0px;">
				<div id="htContentDonorDarahPegawai"></div>
			</div>
      </div>
    </div>
  </div>
</div>
<hr>


<!-- /***************************************************************************
 * status pegawai
 ***************************************************************************/ -->
<script type="text/javascript">
	var hotDonorDarahPegawai =  $('#htContentDonorDarahPegawai');
	var hotDonorDarahPegawaiInstance;

	var hotPemeriksaanKesehatan = $('#htContentPemeriksaanKesehatan');
	var hotPemeriksaanKesehatanInstance;

	var hotPemeriksaanLuarPegawai = $('#htContentPemeriksaanLuarPegawai');
	var hotPemeriksaanLuarPegawaiInstance;

    var hotDaftarPemeriksaanPegawai = $('#htContentHasilPsikotesPegawai');
    var hotDaftarPemeriksaanPegawaiInstance;

	var idHasilPemeriksaanPegawai = '';

	var select_kunjungan_lab = '';

	var select_kunjungan_radiologi = '';

	$(document).ready(function() {
		$('#accordion_hasil_pemeriksaan').on('shown', function () {			
			// $('#accordion .in').prev().find('a').addClass('showed');
			var x = $('#accordion_hasil_pemeriksaan .in').prev().find('a').addClass('showed');
		});

		$('#accordion_hasil_pemeriksaan').on('hidden', function () {
			$('#accordion_hasil_pemeriksaan a.accordion-toggle').removeClass('showed');
		});


		//========
		//pemeriksaan kesehatan
		//=======
		init_hot_daftarPemeriksaanKesehatan();

		//========
		//pemeriksaan luar pegawai
		//=======
		init_hot_pemeriksaanLuarPegawai();

		//========
		//psikotes pemeriksaan pegawai
		//=======
		disableForm('frmHasilPemeriksaanPegawai');
		init_hot_daftarPemerikaanPegawai();

		$(document).on('click', '#btnTambahHasilPemeriksaanPegawai', function () {
			// aksi_status_pegawai = 'create';
			idHasilPemeriksaanPegawai = '';
			var kodePegawai = $('#hiddenKodePegawai').val();
			if(kodePegawai != ''){
				enableForm('frmHasilPemeriksaanPegawai');
				clearForm('frmHasilPemeriksaanPegawai');
				$('#btnTambahHasilPemeriksaanPegawai').prop('disabled', true);
				$('#btnUbahHasilPemeriksaanPegawai').prop('disabled', true);
				$('#btnSimpanHasilPemeriksaanPegawai').prop('disabled', false);
				$('#btnBatalHasilPemeriksaanPegawai').prop('disabled', false);
			}
			else{
				bootbox.alert("Pilih Pegawai Terlebih Dahulu");
			}
		});

		$(document).on('click', '#btnUbahHasilPemeriksaanPegawai', function () {
			// aksi_status_pegawai = 'edit';
			if(idHasilPemeriksaanPegawai != ''){
				enableForm('frmHasilPemeriksaanPegawai');
				$('#filePemeriksaanPegawai').val('');
				// clearForm('frmHasilPemeriksaanPegawai');
				$('#btnTambahHasilPemeriksaanPegawai').prop('disabled', true);
				$('#btnUbahHasilPemeriksaanPegawai').prop('disabled', true);
				$('#btnSimpanHasilPemeriksaanPegawai').prop('disabled', false);
				$('#btnBatalHasilPemeriksaanPegawai').prop('disabled', false);
			}
			else{
				bootbox.alert("Pilih Pemeriksaan Terlebih Dahulu");
			}
		});

		$(document).on('click', '#btnBatalHasilPemeriksaanPegawai', function () {
			clearForm('frmHasilPemeriksaanPegawai');
			resetValidationForm('frmHasilPemeriksaanPegawai');
			disableForm('frmHasilPemeriksaanPegawai');
			$('#btnTambahHasilPemeriksaanPegawai').prop('disabled', false);
			$('#btnUbahHasilPemeriksaanPegawai').prop('disabled', true);
			$('#btnSimpanHasilPemeriksaanPegawai').prop('disabled', true);
			$('#btnBatalHasilPemeriksaanPegawai').prop('disabled', true);
		});

		$(document).on('click', '#btnSimpanHasilPemeriksaanPegawai', function () {
			if (idHasilPemeriksaanPegawai == '') {
				$('#filePemeriksaanPegawai').prop('required', true);
			} else {
				$('#filePemeriksaanPegawai').prop('required', false);
			}
			if ($('#frmHasilPemeriksaanPegawai').valid()) {
				var kodePegawai = $('#hiddenKodePegawai').val();
                var data = new FormData($('#frmHasilPemeriksaanPegawai')[0]);
				data.append('kodePegawai', kodePegawai);
				data.append('idHasilPemeriksaanPegawai', idHasilPemeriksaanPegawai);
				
				$.ajax({
					url: "<?php echo site_url('sdm/trans_penugasan_pegawai/simpanHasilPemeriksaanPegawai'); ?>",
                    dataType: 'json',
                    type: 'POST',
                    enctype: 'multipart/form-data',
                    processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
                    contentType: false,
                    cache: false,
                    data: data,
					beforeSend: function () {
						showLoadingNotification("Sedang menyimpan data. Mohon ditunggu.");
					},
					success: function (response) {
						if(response.status) {
							clearForm('frmHasilPemeriksaanPegawai');
							disableForm('frmHasilPemeriksaanPegawai');
							$('#btnTambahHasilPemeriksaanPegawai').prop('disabled', false);
							$('#btnUbahHasilPemeriksaanPegawai').prop('disabled', true);
							$('#btnSimpanHasilPemeriksaanPegawai').prop('disabled', true);
							$('#btnBatalHasilPemeriksaanPegawai').prop('disabled', true);
						}
						bootbox.alert(response.msg);
						ajaxHistoryPemeriksaanPegawai(kodePegawai);
					},
					error: function () {
						bootbox.alert("Terjadi kesalahan saat menghubungi server.");
					},
					complete: function () {
						hideLoadingNotification();
					}
				});
			}
		});

		//========
		//donor darah
		//========
		init_hot_donorDarahPegawai();
	});

	function initOnChangePilihKunjunganLab() {
		$(document).off('change.pilihKunjunganLab');
		$(document).on('change.pilihKunjunganLab','select#pilih_kunjungan_lab',function(e) {
			e.preventDefault();
			var id = $(this).val();
			$.ajax({
				url: "<?php echo site_url('emr/form/hasil_lab'); ?>",
				type: 'post',
				dataType: 'html',
				data: {
					'pasien[tkpas_id]': id
				},
				beforeSend: function() {
					showLoadingNotification();
				},
				success: function (response) {
					$('#contentRangkumanHasilPeriksa').html(select_kunjungan_lab+response);
					$('#mdlRangkumanHasilPemeriksaan').modal('hide');
					$('#mdlRangkumanHasilPemeriksaan').modal('show');
				},
				error: function (jqXHR) {
					bootbox.alert('Terjadi kesalahan saat mengambil.');
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
		});
	}

	function initOnChangePilihKunjunganRadiologi() {
		$(document).off('change.pilihKunjunganRadiologi');
		$(document).on('change.pilihKunjunganRadiologi','select#pilih_kunjungan_radiologi',function(e) {
			e.preventDefault();

            var idKunj = $(this).val().split('~')[0];
            var idDetWo = $(this).val().split('~')[1];
            var namaProduk = $(this).val().split('~')[2];
            if (idKunj != '' && idDetWo != '') {
            
				$.ajax({
					url: "<?php echo site_url('emr/form/hasil_radiologi'); ?>",
					type: 'post',
					dataType: 'html',
					data: {
						'pasien[tkpas_id]': idKunj, 
						'pasien[hide_photo]': '1'
					},
					beforeSend: function() {
						showLoadingNotification();
					},
					success: function (response) {
						$('#contentRangkumanHasilPeriksa').html(select_kunjungan_radiologi+response);
						$('#mdlRangkumanHasilPemeriksaan').modal('hide');
						$('#mdlRangkumanHasilPemeriksaan').modal('show');
					},
					error: function (jqXHR) {
						bootbox.alert('Terjadi kesalahan saat mengambil.');
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
			}
		});
	}


	function init_hot_daftarPemerikaanPegawai() {
        hotDaftarPemeriksaanPegawai.handsontable({
            data: [],
            height: 400,
            startRows: 3,
            minRows: 0,
            currentRowClassName: 'currentRow',
            scrollH: 'auto',
            scrollV: 'auto',
			stretchH: 'all',
            rowHeaders : true,
            className: 'htCenter',
            multiSelect: false,
            fillHandle: false,
            removeRowPlugin: true,
            enterMoves: {row: 1, col: 0},
            enterBeginsEditing: false,
            rowHeaders: true,
            dataSchema: {
                thppId:'',
                kodePegawai:'',
                jenisPemeriksaanKode:'',
                jenisPemeriksaanNama:'',
                tanggalPemeriksaan:'',
                namaFile:'',
                button:''
            },
            colHeaders: [
                'Tgl. Pemeriksaan',
                'Lihat',
            ],
            columns: [
                {
                	data: 'tanggalPemeriksaan',
                	type: 'text', 
                	readOnly: true
                },
                {
                	data: 'button' , 
                	type: 'text', 
                	readOnly: true
                },
            ],
            cells: function (row, col, prop) {
            	this.renderer = tabelRenderHasilPemeriksaanPegawai;
            },
            afterSelectionEnd: function (row, col, row2, col2) {
				<?php
					if(!isset($tabHasilPemeriksaanPegawai)){
						echo 'afterSelectionEndHasilPemeriksaanPegawai(row, col, row2, col2)';
					}
					else if ($tabHasilPemeriksaanPegawai){
						echo 'afterSelectionEndHasilPemeriksaanPegawai(row, col, row2, col2)';
					}
				?>
            }
        });
        hotDaftarPemeriksaanPegawaiInstance = hotDaftarPemeriksaanPegawai.handsontable('getInstance');
	}

	function ajaxHistoryPemeriksaanPegawai(kodePegawai) {
        $.ajax({
            url: "<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistoryPemeriksaanPegawai') ?>",
            type: 'POST',
            dataType: 'json',
            data: {kodePegawai:kodePegawai},
            beforeSend: function() {
                showLoadingNotification();
            }
        })
        .done(function(response) {
            if (response.status == true) {
                hotDaftarPemeriksaanPegawaiInstance.loadData(response.data);
            };
            hideLoadingNotification();
        });
    }

    function afterSelectionEndHasilPemeriksaanPegawai(row, col, row2, col2) {
    	disableForm('frmHasilPemeriksaanPegawai');
		$('#filePemeriksaanPegawai').val('');
		idHasilPemeriksaanPegawai = hotDaftarPemeriksaanPegawaiInstance.getDataAtRowProp(row, 'thppId');
		$('#tglPemeriksaanPegawai').val(hotDaftarPemeriksaanPegawaiInstance.getDataAtRowProp(row, 'tanggalPemeriksaan'));
		$('#btnTambahHasilPemeriksaanPegawai').prop('disabled', false);
		$('#btnUbahHasilPemeriksaanPegawai').prop('disabled', false);
		$('#btnSimpanHasilPemeriksaanPegawai').prop('disabled', true);
		$('#btnBatalHasilPemeriksaanPegawai').prop('disabled', true);
    }

    function tabelRenderHasilPemeriksaanPegawai(instance, td, row, col, prop, value, cellProperties) {
		if (cellProperties.type === 'checkbox') {
			Handsontable.CheckboxCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'numeric') {
			Handsontable.NumericCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'date') {
			Handsontable.DateCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'autocomplete') {
			Handsontable.AutocompleteCell.renderer.apply(this, arguments);
			td.title = 'Ketik untuk menampilkan pilihan...';
		} else {
			Handsontable.TextCell.renderer.apply(this, arguments);
		}
		;

		// styling readonly
		if (cellProperties.readOnly === true) {
			td.className = 'readOnly';
		}
		;
		// styling center
		if (cellProperties.align === 'center') {
			td.style.textAlign = 'center';
		}
		;
		// styling center
		if (cellProperties.align === 'right') {
			td.style.textAlign = 'right';
		}
		;

		// styling bg color
		if (cellProperties.backgroundColor) {
			td.style.backgroundColor = cellProperties.backgroundColor;
		}

    	var data = instance.getDataAtRow(row);
		if(prop == 'button'){
			if(data.namaFile == ''){
			}else{
				var $icon = '<i class="fa fa-lg fa-eye"></i> Lihat';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-success');
			}
		}
		$(td).on('click', function (e) {
			var selected = instance.getSelected();
			if(selected != undefined){
				var currentRow = selected[0]
				, currentCol = selected[1]
				, currentProp = instance.colToProp(currentCol)
				, thppId = instance.getDataAtRowProp(currentRow, 'thppId');
		        params = 'thppId=' + thppId;
		        console.log(params);
		        console.log(currentProp);
				if(currentProp == 'button'){
			        window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/viewHasilPemeriksaanPegawai'); ?>?' + params , "Preview", "width=600 height=800,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
				}			
				e.stopImmediatePropagation();
			}
		});
    }



    function init_hot_daftarPemeriksaanKesehatan() {
        hotPemeriksaanKesehatan.handsontable({
            data: [],
            height: 150,
            startRows: 3,
            minRows: 0,
            currentRowClassName: 'currentRow',
            scrollH: 'auto',
            scrollV: 'auto',
			stretchH: 'all',
            rowHeaders : true,
            className: 'htCenter',
            multiSelect: false,
            fillHandle: false,
            removeRowPlugin: true,
            enterMoves: {row: 1, col: 0},
            enterBeginsEditing: false,
            rowHeaders: true,
            dataSchema: {
                TGL_KUNJUNGAN:'',
                POLI:''
            },
            colHeaders: [
                'Tgl. Kunjungan',
                'Poli Tujuan',
				'Diagnosa',
				'Lab',
				'Radiologi',
				'Tindakan',
				'Telaah'
            ],
            columns: [
                {
                	data: 'TGL_KUNJUNGAN',
                	type: 'text', 
                	readOnly: true
                },
				{
                	data: 'POLI' , 
                	type: 'text', 
                	readOnly: true
                },
				{
                	data: 'BTN_DIAGNOSA' , 
                	type: 'text', 
                	readOnly: true
                },
				{
                	data: 'BTN_LAB' , 
                	type: 'text', 
                	readOnly: true
                },
				{
                	data: 'BTN_RADIOLOGI' , 
                	type: 'text', 
                	readOnly: true
                },
				{
                	data: 'BTN_TINDAKAN' , 
                	type: 'text', 
                	readOnly: true
                },
				{
                	data: 'VIEW_TELAAH' , 
                	type: 'text', 
                	readOnly: true
                },
            ],
            cells: function (row, col, prop) {
            	this.renderer = tabelRenderPemeriksaanKesehatan;
            },
            afterSelectionEnd: function (row, col, row2, col2) {
				<?php
					if(!isset($tabPemeriksaanKesehatan)){
						echo 'afterSelectionEndPemeriksaanKesehatan(row, col, row2, col2)';
					}
					else if ($tabPemeriksaanKesehatan){
						echo 'afterSelectionEndPemeriksaanKesehatan(row, col, row2, col2)';
					}
				?>
            }
        });
        hotPemeriksaanKesehatan = hotPemeriksaanKesehatan.handsontable('getInstance');
	}

    function afterSelectionEndPemeriksaanKesehatan(row, col, row2, col2) {

    }

    function tabelRenderPemeriksaanKesehatan(instance, td, row, col, prop, value, cellProperties) {
		if (cellProperties.type === 'checkbox') {
			Handsontable.CheckboxCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'numeric') {
			Handsontable.NumericCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'date') {
			Handsontable.DateCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'autocomplete') {
			Handsontable.AutocompleteCell.renderer.apply(this, arguments);
			td.title = 'Ketik untuk menampilkan pilihan...';
		} else {
			Handsontable.TextCell.renderer.apply(this, arguments);
		}
		;

		// styling readonly
		if (cellProperties.readOnly === true) {
			td.className = 'readOnly';
		}
		;
		// styling center
		if (cellProperties.align === 'center') {
			td.style.textAlign = 'center';
		}
		;
		// styling center
		if (cellProperties.align === 'right') {
			td.style.textAlign = 'right';
		}
		;

		// styling bg color
		if (cellProperties.backgroundColor) {
			td.style.backgroundColor = cellProperties.backgroundColor;
		}

		var data = instance.getDataAtRow(row);
	
		if(prop == 'BTN_DIAGNOSA'){
			var $icon = 'Diagnosa';
			$(td).empty().append($icon);
			if(data.IS_DIAGNOSA == '1'){
				$(td).addClass('btn-inverse');
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
			}
			else{
				$(td).css({'cursor': 'not-allowed', 'text-align': 'center', 'background-color':'#cccccc', 'border':'1px solid #999999', 'color':'#666666'});
			}
		}
		if(prop == 'BTN_LAB'){
			var $icon = 'Lab';
			$(td).empty().append($icon);
			if(data.IS_LAB == '1'){
				$(td).addClass('btn-success');
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
			}
			else{
				$(td).css({'cursor': 'not-allowed', 'text-align': 'center', 'background-color':'#cccccc', 'border':'1px solid #999999', 'color':'#666666'});
			}
		}
		if(prop == 'BTN_RADIOLOGI'){
			var $icon = 'Radiologi';
			$(td).empty().append($icon);
			if(data.IS_RADIOLOGI == '1'){
				$(td).addClass('btn-info');
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
			}
			else{
				$(td).css({'cursor': 'not-allowed', 'text-align': 'center', 'background-color':'#cccccc', 'border':'1px solid #999999', 'color':'#666666'});
			}
		}
		if(prop == 'BTN_TINDAKAN'){
			var $icon = 'Tindakan';
			$(td).empty().append($icon);
			if(data.IS_TINDAKAN == '1'){
				$(td).addClass('btn-warning');
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
			}
			else{
				$(td).css({'cursor': 'not-allowed', 'text-align': 'center', 'background-color':'#cccccc', 'border':'1px solid #999999', 'color':'#666666'});
			}
		}
		if(prop == 'VIEW_TELAAH'){
			var $icon = 'Lihat Telaah';
			$(td).empty().append($icon);
			console.log(data.ID_TELAAH);
			if(data.ID_TELAAH != null){
				$(td).addClass('btn-primary');
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
			}
			else{
				$(td).css({'cursor': 'not-allowed', 'text-align': 'center', 'background-color':'#cccccc', 'border':'1px solid #999999', 'color':'#666666'});
			}
		}
		$(td).on('click', function (e) {
			var selected = instance.getSelected();
			if(selected != undefined){
				var currentRow = selected[0]
				, currentCol = selected[1]
				, currentProp = instance.colToProp(currentCol)
				,IS_DIAGNOSA = instance.getDataAtRowProp(currentRow, 'IS_DIAGNOSA')
				,IS_LAB = instance.getDataAtRowProp(currentRow, 'IS_LAB')
				,IS_RADIOLOGI = instance.getDataAtRowProp(currentRow, 'IS_RADIOLOGI')
				,IS_TINDAKAN = instance.getDataAtRowProp(currentRow, 'IS_TINDAKAN')
				,ID_TELAAH = instance.getDataAtRowProp(currentRow, 'ID_TELAAH')
				,id = instance.getDataAtRowProp(currentRow, 'ID_KUNJUNGAN');
				// , kodePegawai = $('#hiddenKodePegawai').val()
		        // , params = 'id=' + id +'&kodePegawai='+kodePegawai;
				if(currentProp == 'BTN_DIAGNOSA'){
					if(IS_DIAGNOSA == '1'){
						$.ajax({
							url: "<?php echo site_url('emr/form/load_diagnosa_dokter'); ?>",
							type: 'post',
							dataType: 'json',
							data: {
								kode_kunjungan : id
							},
							beforeSend: function() {
								showLoadingNotification();
								$('#contentRangkumanHasilPeriksa').empty();
							},
							success: function (response) {
								var template_diagnosa = '<table class="table table-bordered">';
								template_diagnosa += '<tr>'+
								'<th style="text-align: center;">JENIS DIAGNOSA</th>'+
								'<th style="text-align: center;">KETERANGAN</th>'+
								'<th style="text-align: center;">NAMA ICD10</th>'+
								'<th style="text-align: center;">KODE ICD10</th>'+
								'</tr>';
								if(response.data){
									$.each(response.data,function(index, value){
										
										var NAMA_JENIS_DIAGNOSA_DKT = value.NAMA_JENIS_DIAGNOSA_DKT;
										if(NAMA_JENIS_DIAGNOSA_DKT == null){
											NAMA_JENIS_DIAGNOSA_DKT = '';
										}
										var KET_DIAG = value.KET_DIAG;
										if(KET_DIAG == null){
											KET_DIAG = '';
										}
										var NAMA_ICD10 = value.NAMA_ICD10;
										if(NAMA_ICD10 == null){
											NAMA_ICD10 = '';
										}
										var KODE_ICD10 = value.KODE_ICD10;
										if(KODE_ICD10 == null){
											KODE_ICD10 = '';
										}
										template_diagnosa += '<tr>';
										template_diagnosa += '<td>'+NAMA_JENIS_DIAGNOSA_DKT+'</td>';
										template_diagnosa += '<td>'+KET_DIAG+'</td>';
										template_diagnosa += '<td>'+NAMA_ICD10+'</td>';
										template_diagnosa += '<td>'+KODE_ICD10+'</td>';
										template_diagnosa += '</tr>';
									});
								}
								template_diagnosa += '</table>';
								$('#contentRangkumanHasilPeriksa').append(template_diagnosa);
								$('#mdlRangkumanHasilPemeriksaanLabel').html('Diagnosa');
								$('#mdlRangkumanHasilPemeriksaan').modal('show');
							},
							error: function (jqXHR) {
								bootbox.alert('Terjadi kesalahan saat mengambil.');
							},
							complete: function (jqXHR) {
								hideLoadingNotification();
							}
						});
					}
				}	
				if(currentProp == 'BTN_LAB'){
					if(IS_LAB == '1'){
						$.ajax({
							url: "<?php echo site_url('sdm/trans_penugasan_pegawai/getKunjunganLab'); ?>",
							type: 'post',
							dataType: 'json',
							data: {
								id : id
							},
							beforeSend: function() {
								showLoadingNotification();
								$('#contentRangkumanHasilPeriksa').empty();
							},
							success: function (response) {
								select_kunjungan_lab = '<div id="containerPilihKunjunganLab" class="text-center"><strong>Pilih Kunjungan</strong><br />';
								select_kunjungan_lab += '<select id="pilih_kunjungan_lab">';
								select_kunjungan_lab +='<option value="">Pilih Kunjungan</option>';
								if(response.data){
									$.each(response.data,function(index, value){
										select_kunjungan_lab +='<option value="'+value.TKPAS_ID+'">'+value.NOREG+' ('+value.TGL+')'+'</option>';
									});
								}
								select_kunjungan_lab += '</select></div>';
								$('#contentRangkumanHasilPeriksa').html(select_kunjungan_lab);
								$('#mdlRangkumanHasilPemeriksaanLabel').html('Lab');
								$('#mdlRangkumanHasilPemeriksaan').modal('show');
								initOnChangePilihKunjunganLab();
							},
							error: function (jqXHR) {
								bootbox.alert('Terjadi kesalahan saat mengambil.');
							},
							complete: function (jqXHR) {
								hideLoadingNotification();
							}
						});
					}
				}	
				if(currentProp == 'BTN_RADIOLOGI'){
					if(IS_RADIOLOGI == '1'){
						$.ajax({
							url: "<?php echo site_url('sdm/trans_penugasan_pegawai/getKunjunganRadiologi'); ?>",
							type: 'post',
							dataType: 'json',
							data: {
								id : id
							},
							beforeSend: function() {
								showLoadingNotification();
								$('#contentRangkumanHasilPeriksa').empty();
							},
							success: function (response) {
								select_kunjungan_radiologi = '<div id="containerPilihKunjunganRadiologi" class="text-center"><strong>Pilih Kunjungan</strong><br />';
								select_kunjungan_radiologi += '<select id="pilih_kunjungan_radiologi">';
								select_kunjungan_radiologi +='<option value="">Pilih Kunjungan</option>';
								if(response.data){
									$.each(response.data,function(index, value){
										select_kunjungan_radiologi +='<option value="'+value.TKPAS_ID+'~'+value.TDWPEN_ID+
										'~'+value.MPRO_NAMA+'">'+value.NOREG+' ('+value.MPRO_NAMA+')'+'</option>';
									});
								}
								select_kunjungan_radiologi += '</select></div>';


								$('#contentRangkumanHasilPeriksa').html(select_kunjungan_radiologi);
								$('#mdlRangkumanHasilPemeriksaan').modal('show');
								$('#mdlRangkumanHasilPemeriksaanLabel').html('Radiologi');
								initOnChangePilihKunjunganRadiologi();
							},
							error: function (jqXHR) {
								bootbox.alert('Terjadi kesalahan saat mengambil.');
							},
							complete: function (jqXHR) {
								hideLoadingNotification();
							}
						});
					}
				}	
				if(currentProp == 'BTN_TINDAKAN'){
					if(IS_TINDAKAN == '1'){
						$.ajax({
							url: "<?php echo site_url('sdm/trans_input_telaah_pemeriksaan_pegawai/get_tindakan'); ?>",
							type: 'post',
							dataType: 'json',
							data: {
								id : id,
								kodePegawai:kodePegawai
							},
							beforeSend: function() {
								showLoadingNotification();
								$('#contentRangkumanHasilPeriksa').empty();
							},
							success: function (response) {
								$('#contentRangkumanHasilPeriksa').empty();
								var template_tindakan = '<table class="table table-bordered">';
								template_tindakan += '<tr>'+
								'<th style="text-align: center;">WAKTU</th>'+
								'<th style="text-align: center;">INSTALASI</th>'+
								'<th style="text-align: center;">TINDAKAN</th>'+
								'<th style="text-align: center;">PELAKSANA</th>'+
								'</tr>';
								if(response.data){
									$.each(response.data,function(index, value){
										
										var TGL_PELAYANAN = '';
										if(value.TGL_PELAYANAN){
											TGL_PELAYANAN = value.TGL_PELAYANAN+' ';
										}
										if(value.JAM_PELAYANAN){
											TGL_PELAYANAN += value.JAM_PELAYANAN;
										}
										var INSTALASI = value.NAMA_UNIT_INSTALASI;
										if(INSTALASI == null){
											INSTALASI = '';
										}
										var TINDAKAN = value.NAMA_PRODUK;
										if(TINDAKAN == null){
											TINDAKAN = '';
										}
										var PELAKSANA = value.PELAKSANA_TEXT;
										if(PELAKSANA == null){
											PELAKSANA = '';
										}
										template_tindakan += '<tr>';
										template_tindakan += '<td>'+TGL_PELAYANAN+'</td>';
										template_tindakan += '<td>'+INSTALASI+'</td>';
										template_tindakan += '<td>'+TINDAKAN+'</td>';
										template_tindakan += '<td>'+PELAKSANA+'</td>';
										template_tindakan += '</tr>';
									});
								}
								template_tindakan += '</table>';
								$('#contentRangkumanHasilPeriksa').append(template_tindakan);
								$('#mdlRangkumanHasilPemeriksaanLabel').html('Tindakan');
								$('#mdlRangkumanHasilPemeriksaan').modal('show');
							},
							error: function (jqXHR) {
								bootbox.alert('Terjadi kesalahan saat mengambil.');
							},
							complete: function (jqXHR) {
								hideLoadingNotification();
							}
						});
					}
				}
				if(currentProp == 'VIEW_TELAAH') {
					if(ID_TELAAH != null){
						window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileTelaah'); ?>?id_telaah=' + ID_TELAAH , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
					}
				}			
				e.stopImmediatePropagation();
			}
		});
    }

    function ajaxHistoryPemeriksaanKesehatan(kodePegawai) {
        $.ajax({
            url: "<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistoryPemeriksaanKesehatan') ?>",
            type: 'POST',
            dataType: 'json',
            data: {kodePegawai:kodePegawai},
            beforeSend: function() {
                showLoadingNotification();
            }
        })
        .done(function(response) {
            if (response.status == true) {
                hotPemeriksaanKesehatan.loadData(response.data);
            };
            hideLoadingNotification();
        });
    }

    //===========//
    //pemeriksaan luar pegawai
    function init_hot_pemeriksaanLuarPegawai() {
        hotPemeriksaanLuarPegawai.handsontable({
            data: [],
            height: 150,
            startRows: 3,
            minRows: 0,
            currentRowClassName: 'currentRow',
            scrollH: 'auto',
            scrollV: 'auto',
			stretchH: 'all',
            rowHeaders : true,
            className: 'htCenter',
            multiSelect: false,
            fillHandle: false,
            removeRowPlugin: true,
            enterMoves: {row: 1, col: 0},
            enterBeginsEditing: false,
            rowHeaders: true,
            dataSchema: {
                tglPeriksa:'',
                poliPeriksa:'',
                keteranganPeriksa:'',
                hasilPeriksa:'',
				idTelaah:''
            },
            colHeaders: [
                'Tgl. Periksa',
                'Poli Periksa',
                'Keterangan',
                'Hasil Periksa',
				'Telaah'
            ],
            columns: [
                {
                	data: 'tglPeriksa',
                	type: 'text', 
                	readOnly: true
                },
                {
                	data: 'poliPeriksa' , 
                	type: 'text', 
                	readOnly: true
                },
                {
                	data: 'keteranganPeriksa' , 
                	type: 'text', 
                	readOnly: true
                },
                {
                	data: 'hasilPeriksa' , 
                	type: 'text', 
                	readOnly: true
                },
				{
                	data: 'idTelaah' , 
                	type: 'text', 
                	readOnly: true
                },

            ],
            cells: function (row, col, prop) {
            	this.renderer = tabelRenderPemeriksaanLuarPegawai;
            },
            afterSelectionEnd: function (row, col, row2, col2) {
				<?php
					if(!isset($tabPemeriksaanKesehatan)){
						echo 'afterSelectionEndPemeriksaanLuarPegawai(row, col, row2, col2)';
					}
					else if ($tabPemeriksaanKesehatan){
						echo 'afterSelectionEndPemeriksaanLuarPegawai(row, col, row2, col2)';
					}
				?>
            }
        });
        hotPemeriksaanLuarPegawai = hotPemeriksaanLuarPegawai.handsontable('getInstance');
	}

    function afterSelectionEndPemeriksaanLuarPegawai(row, col, row2, col2) {

    }

    function tabelRenderPemeriksaanLuarPegawai(instance, td, row, col, prop, value, cellProperties) {
		if (cellProperties.type === 'checkbox') {
			Handsontable.CheckboxCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'numeric') {
			Handsontable.NumericCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'date') {
			Handsontable.DateCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'autocomplete') {
			Handsontable.AutocompleteCell.renderer.apply(this, arguments);
			td.title = 'Ketik untuk menampilkan pilihan...';
		} else {
			Handsontable.TextCell.renderer.apply(this, arguments);
		}
		;

		// styling readonly
		if (cellProperties.readOnly === true) {
			td.className = 'readOnly';
		}
		;
		// styling center
		if (cellProperties.align === 'center') {
			td.style.textAlign = 'center';
		}
		;
		// styling center
		if (cellProperties.align === 'right') {
			td.style.textAlign = 'right';
		}
		;

		// styling bg color
		if (cellProperties.backgroundColor) {
			td.style.backgroundColor = cellProperties.backgroundColor;
		}
		var data = instance.getDataAtRow(row);
		if(prop == 'hasilPeriksa'){
			if(data.namaFile == ''){
			}else{
				var $icon = '<i class="fa fa-lg fa-eye"></i> Lihat';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-success');
			}
		}
		if(prop == 'idTelaah'){
			var $icon = 'Lihat Telaah';
			$(td).empty().append($icon);
			console.log(data.ID_TELAAH);
			if(data.idTelaah != null){
				$(td).addClass('btn-primary');
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
			}
			else{
				$(td).css({'cursor': 'not-allowed', 'text-align': 'center', 'background-color':'#cccccc', 'border':'1px solid #999999', 'color':'#666666'});
			}
		}
		$(td).on('click', function (e) {
			var selected = instance.getSelected();
			if(selected != undefined){
				var currentRow = selected[0]
				, currentCol = selected[1]
				, currentProp = instance.colToProp(currentCol)
				, id = instance.getDataAtRowProp(currentRow, 'id')
				, id_telaah = instance.getDataAtRowProp(currentRow, 'idTelaah')
				, tglTelaah = instance.getDataAtRowProp(currentRow, 'tglTelaah')
				, kesimpulanTelaah = instance.getDataAtRowProp(currentRow, 'kesimpulanTelaah')
				, rekomendasiTelaah = instance.getDataAtRowProp(currentRow, 'rekomendasiTelaah')
				, kodePegawai = $('#hiddenKodePegawai').val()
		        , params = 'id=' + id +'&kodePegawai='+kodePegawai
				, params_iframe_telaah = 'id_telaah=' + id_telaah;
				if(currentProp == 'hasilPeriksa'){
			        window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/viewFilePemeriksaanLuarPegawai'); ?>?' + params , "Preview", "width=600 height=800,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
				}			
				e.stopImmediatePropagation();

				if(currentProp == 'idTelaah') {
					console.log(id_telaah);
					if(id_telaah != null){
						$('#p_tgl_telaah').text(tglTelaah);
						$('#p_kesimpulan_telaah').text(kesimpulanTelaah);
						$('#p_rekomendasi_telaah').text(rekomendasiTelaah);

						$('#iframeFileTelaah').empty();
						var iframe = '<iframe src="<?php echo site_url('sdm/trans_penugasan_pegawai/viewFileTelaah'); ?>/' + params_iframe_telaah + '" frameborder="0" width="100%" height="500px"></iframe>';
						$('#iframeFileTelaah').html(iframe);

						$('#mdlTelaahKesehatanLuar').modal('show');
					}
				}
			}
		});
    }

    function ajaxHistoryPemeriksaanLuarPegawai(kodePegawai) {
        $.ajax({
            url: "<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHasilPemeriksaanLuarPegawai') ?>",
            type: 'POST',
            dataType: 'json',
            data: {kodePegawai:kodePegawai},
            beforeSend: function() {
                showLoadingNotification();
            }
        })
        .done(function(response) {
            if (response.status == true) {
                hotPemeriksaanLuarPegawai.loadData(response.data);
            }
            hideLoadingNotification();
        });
    }
    //pemeriksaan luar pegawai
    //===========//

    function init_hot_donorDarahPegawai() {
        hotDonorDarahPegawai.handsontable({
            data: [],
            height: 400,
            startRows: 3,
            minRows: 0,
            currentRowClassName: 'currentRow',
            scrollH: 'auto',
            scrollV: 'auto',
			stretchH: 'all',
            rowHeaders : true,
            className: 'htCenter',
            multiSelect: false,
            fillHandle: false,
            removeRowPlugin: true,
            enterMoves: {row: 1, col: 0},
            enterBeginsEditing: false,
            rowHeaders: true,
            dataSchema: {
                TGL_DONOR:'',
                SELISIH_HARI:'',
				JENIS_DONOR:'',
				JENIS_DONOR_TEXT:'',
            },
            colHeaders: [
                'Tgl Donor',
                'Selisih Hari Sebelumnya',
                'Jenis Donor'
            ],
            columns: [
                {
                	data: 'TGL_DONOR',
                	type: 'text', 
                	readOnly: true
                },
                {
                	data: 'SELISIH_HARI',
                	type: 'text', 
                	readOnly: true
                },
                {
                	data: 'JENIS_DONOR_TEXT',
                	type: 'text', 
                	readOnly: true
                }
            ],
            cells: function (row, col, prop) {
            	this.renderer = tabelRenderDonorDarahPegawai;
            },
            afterSelectionEnd: function (row, col, row2, col2) {
				<?php
					if(!isset($tabDonorDarahPegawai)){
						echo 'afterSelectionEndDonorDarahPegawai(row, col, row2, col2)';
					}
					else if ($tabDonorDarahPegawai){
						echo 'afterSelectionEndDonorDarahPegawai(row, col, row2, col2)';
					}
				?>
            }
        });
        hotDonorDarahPegawai = hotDonorDarahPegawai.handsontable('getInstance');
	}

    function afterSelectionEndDonorDarahPegawai(row, col, row2, col2) {

    }

    function tabelRenderDonorDarahPegawai(instance, td, row, col, prop, value, cellProperties) {
		if (cellProperties.type === 'checkbox') {
			Handsontable.CheckboxCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'numeric') {
			Handsontable.NumericCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'date') {
			Handsontable.DateCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'autocomplete') {
			Handsontable.AutocompleteCell.renderer.apply(this, arguments);
			td.title = 'Ketik untuk menampilkan pilihan...';
		} else {
			Handsontable.TextCell.renderer.apply(this, arguments);
		}
		;

		// styling readonly
		if (cellProperties.readOnly === true) {
			td.className = 'readOnly';
		}
		;
		// styling center
		if (cellProperties.align === 'center') {
			td.style.textAlign = 'center';
		}
		;
		// styling center
		if (cellProperties.align === 'right') {
			td.style.textAlign = 'right';
		}
		;

		// styling bg color
		if (cellProperties.backgroundColor) {
			td.style.backgroundColor = cellProperties.backgroundColor;
		}
    }

    function ajaxHistoryDonorDarahPegawai(kodePegawai) {
        $.ajax({
            url: "<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistoryDonorDarahPegawai') ?>",
            type: 'POST',
            dataType: 'json',
            data: {kodePegawai:kodePegawai},
            beforeSend: function() {
                showLoadingNotification();
            }
        })
        .done(function(response) {
            if (response.status == true) {
                hotDonorDarahPegawai.loadData(response.data);
            };
            if(isInt(response.jumlah_donor_sukarela)){
            	var jumlah_donor_sukarela = response.jumlah_donor_sukarela;
            }
            else{
            	var jumlah_donor_sukarela = 0;
            }
            $('#jumlah_donor_sukarela').text(jumlah_donor_sukarela);
            if(isInt(response.jumlah_donor_pengganti)){
            	var jumlah_donor_pengganti = response.jumlah_donor_pengganti;
            }
            else{
            	var jumlah_donor_pengganti = 0;
            }
            $('#jumlah_donor_pengganti').text(jumlah_donor_pengganti);

            if(response.donor_selanjutnya){
            	var donor_selanjutnya = response.donor_selanjutnya;
            }
            else{
            	var donor_selanjutnya = '-';
            }
            $('#donor_selanjutnya').text(donor_selanjutnya);
            hideLoadingNotification();
        });
    }

    function isInt(value) {
	  var x;
	  if (isNaN(value)) {
	    return false;
	  }
	  x = parseFloat(value);
	  return (x | 0) === x;
	}
</script>
