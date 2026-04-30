<style>
    /* Tabs panel */
    .tabbable-panel {
        border: 1px solid #eee;
        padding: 10px;
    }

    /* Default mode */
    .tabbable-line>.nav-tabs {
        border: none;
        margin: 0px;
    }

    .tabbable-line>.nav-tabs>li {
        margin-right: 2px;
    }

    .tabbable-line>.nav-tabs>li>a {
        border: 0;
        margin-right: 0;
        color: #737373;
    }

    .tabbable-line>.nav-tabs>li>a>i {
        color: #a6a6a6;
    }

    .tabbable-line>.nav-tabs>li.open,
    .tabbable-line>.nav-tabs>li:hover {
        border-bottom: 4px solid #a0d5ef;
    }

    .tabbable-line>.nav-tabs>li.open>a,
    .tabbable-line>.nav-tabs>li:hover>a {
        border: 0;
        background: none !important;
        color: #333333;
    }

    .tabbable-line>.nav-tabs>li.open>a>i,
    .tabbable-line>.nav-tabs>li:hover>a>i {
        color: #a6a6a6;
    }

    .tabbable-line>.nav-tabs>li.open .dropdown-menu,
    .tabbable-line>.nav-tabs>li:hover .dropdown-menu {
        margin-top: 0px;
    }

    .tabbable-line>.nav-tabs>li.active {
        border-bottom: 4px solid #40abdf;
        position: relative;
    }

    .tabbable-line>.nav-tabs>li.active>a {
        border: 0;
        color: #333333;
    }

    .tabbable-line>.nav-tabs>li.active>a>i {
        color: #404040;
    }

    .tabbable-line>.tab-content {
        margin-top: -3px;
        background-color: #fff;
        border: 0;
        border-top: 1px solid #eee;
        padding: 15px 0;
    }

    .portlet .tabbable-line>.tab-content {
        padding-bottom: 0;
    }
    .border-grey{
        border: 1px solid #eee;
    }
    .mapping_title {
        height: 34px;
        margin: 0px;
        padding: 10px 0px 10px 10px;
    }
    .text-white{
        /* color: #ffffff; */
    }

    .panel-body.panel-body-nopadding {
        padding: 0px 0px 15px 0px;
        height: 269px;
    }

    .col-md-12.col-nopadding {
        padding: 0px;
    }
</style>
<div class="main-section">
    <div class="row">
        <div class="subheader col-md-12">
            <span class="blinker">
                <?php echo strtoupper($menu['title']) ?>
            </span>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default border-grey">
                <div class="panel-body">
                    <form class="form-inline">
                        <div class="form-group">
                            <label for="pilihan_jenjang">Pilih Jenjang</label>
                            <select class="form-control" id="pilihan_jenjang" name="pilihan_jenjang"></select>
                        </div>
                        <input type="hidden" name="kode_jenjang" id="kode_jenjang" />
                        <button type="button" id="btn_proses_jenjang" class="btn btn-info"><i class="fa fa-check"></i> Proses Mapping Jenjang</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="tabbable-panel">
                <div class="mapping_title text-white bg-info">
                    <span>MAPPING</span> <span style="font-weight: bold;" id="info_pilihan_jenjang"></span>
                </div>
                <div class="tabbable-line">
                    <ul class="nav nav-tabs " id="tab_mapping">
                        <li class="active">
                            <a href="#tab_jabfung" data-toggle="tab">
                                Map Jabatan Fungsional </a>
                        </li>
                        <li>
                            <a href="#tab_golongan" data-toggle="tab">
                                Map Golongan Pegawai </a>
                        </li>
                        <li>
                            <a href="#tab_set_angka_kredit" data-toggle="tab">
                                Set Angka Kredit </a>
                        </li>
						<li>
                            <a href="#tab_set_koef_predikat" data-toggle="tab">
                                Set Koef Predikat </a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab_jabfung">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="panel panel-info">
                                            <div class="panel-heading clearfix">
                                                <h3 class="panel-title pull-left">Jabatan Fungsional <span id="additional_title_map_jab_fung"></span></h3>
                                                <div class="pull-right">
                                                    <button type="button" id="btn_tambah_jab_fung" class="btn btn-sm btn-default" disabled=""><i class="fa fa-plus"></i> </button>
                                                    <button type="button" id="btn_hapus_jab_fung" class="btn btn-sm btn-default" disabled=""><i class="fa fa-minus"></i> </button>
                                                    <button type="button" id="btn_simpan_jab_fung" class="btn btn-sm btn-success" disabled=""><i class="fa fa-save"></i> Simpan</button>
                                                </div>
                                            </div>
                                            <div class="panel-body panel-body-nopadding">
                                                <div class="col-md-12 col-nopadding">
                                                    <div id="hot_jab_fung" class="">
                                                    <!-- handsontable goes here -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="tab-pane" id="tab_golongan">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="panel panel-info">
                                            <div class="panel-heading clearfix">
                                                <h3 class="panel-title pull-left">Golongan Pegawai <span id="additional_title_map_golongan"></span></h3>
                                                <div class="pull-right">
                                                    <button type="button" id="btn_tambah_golongan" class="btn btn-sm btn-default" disabled=""><i class="fa fa-plus"></i> </button>
                                                    <button type="button" id="btn_hapus_golongan" class="btn btn-sm btn-default" disabled=""><i class="fa fa-minus"></i> </button>
                                                    <button type="button" id="btn_simpan_golongan" class="btn btn-sm btn-success" disabled=""><i class="fa fa-save"></i> Simpan</button>
                                                </div>
                                            </div>
                                            <div class="panel-body panel-body-nopadding">
                                                <div class="col-md-12 col-nopadding">
                                                    <div id="hot_golongan" class="">
                                                    <!-- handsontable goes here -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="tab_set_angka_kredit">
							<div class="container">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="panel panel-info">
                                            <div class="panel-heading clearfix">
                                                <h3 class="panel-title pull-left">Set Angka Kredit <span id="additional_title_set_angka_kredit"></span></h3>
                                                <div class="pull-right">
                                                    <!-- <button type="button" id="btn_tambah_set_angka_kredit" class="btn btn-sm btn-default" disabled=""><i class="fa fa-plus"></i> </button>
                                                    <button type="button" id="btn_hapus_set_angka_kredit" class="btn btn-sm btn-default" disabled=""><i class="fa fa-minus"></i> </button> -->
                                                </div>
                                            </div>
                                            <div class="panel-body">
                                                <div class="row">
													<div class="col-md-12">
													<form class="form-horizontal" id="frm_set_angka_kredit">
														<div class="form-group">
															<label for="angka_kredit_kepangkatan" class="col-sm-4 control-label">Angka Kredit Kepangkatan</label>
															<div class="col-sm-8">
															<input type="text" class="form-control" id="angka_kredit_kepangkatan" name="angka_kredit_kepangkatan" placeholder="Angka Kredit Kepangkatan" disabled>
															</div>
														</div>
														<div class="form-group">
															<label for="angka_kredit_jenjang" class="col-sm-4 control-label">Angka Kredit Jenjang</label>
															<div class="col-sm-8">
															<input type="text" class="form-control" id="angka_kredit_jenjang" name="angka_kredit_jenjang" placeholder="Angka Kredit Jenjang" disabled>
															</div>
														</div>
														<div class="form-group">
															<div class="col-sm-offset-4 col-sm-8">
															<div class="checkbox">
																<label>
																<input type="checkbox" name="status_aktif_set_angka_kredit" id="status_aktif_set_angka_kredit" disabled> Is Aktif ? 
																</label>
															</div>
															</div>
														</div>
														<div class="form-group">
															<div class="col-sm-offset-4 col-sm-8">
																<button type="button" id="btn_simpan_set_angka_kredit" class="btn btn-sm btn-success" disabled=""><i class="fa fa-save"></i> Simpan</button>
																<button type="button" id="btn_ubah_set_angka_kredit" class="btn btn-sm btn-warning" disabled=""><i class="fa fa-pencil"></i> Ubah</button>
																<button type="button" id="btn_batal_set_angka_kredit" class="btn btn-sm btn-danger" disabled=""><i class="fa fa-refresh"></i> Batal</button>
															</div>
														</div>
													</form>
													</div>
												</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
						<div class="tab-pane" id="tab_set_koef_predikat">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="panel panel-info">
                                            <div class="panel-heading clearfix">
                                                <h3 class="panel-title pull-left">Set Koef Predikat <span id="additional_title_set_koef_predikat"></span></h3>
                                                <div class="pull-right">
                                                    <button type="button" id="btn_tambah_set_koef_predikat" class="btn btn-sm btn-default" disabled=""><i class="fa fa-plus"></i> </button>
                                                    <button type="button" id="btn_hapus_set_koef_predikat" class="btn btn-sm btn-default" disabled=""><i class="fa fa-minus"></i> </button>
                                                    <button type="button" id="btn_simpan_set_koef_predikat" class="btn btn-sm btn-success" disabled=""><i class="fa fa-save"></i> Simpan</button>
                                                </div>
                                            </div>
                                            <div class="panel-body panel-body-nopadding">
                                                <div class="col-md-12 col-nopadding">
                                                    <div id="hot_set_koef_predikat" class="">
                                                    <!-- handsontable goes here -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- BEGIN LOADING MODAL -->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading-notif" class="label label-important">Menyimpan</span>
	</div>
</div>
<!-- END OF LOADING MODAL -->
<script type="text/javascript">
    var hot_jab_fung_pos = [];
	var hot_jab_fung = $('#hot_jab_fung');
	var hot_jab_fung_instance;
    var list_jab_fung = <?php echo $list_jab_fung; ?>;
    var list_jab_fung_obj = <?php echo $list_jab_fung_obj; ?>;

    var hot_golongan_pos = [];
	var hot_golongan = $('#hot_golongan');
	var hot_golongan_instance;
    var list_golongan = <?php echo $list_golongan; ?>;
    var list_golongan_obj = <?php echo $list_golongan_obj; ?>;

	var hot_set_koef_predikat_pos = [];
	var hot_set_koef_predikat = $('#hot_set_koef_predikat');
	var hot_set_koef_predikat_instance;
    var list_koef_predikat = <?php echo $list_koef_predikat; ?>;
    var list_koef_predikat_obj = <?php echo $list_koef_predikat_obj; ?>;

	var isFirstLoadTabGolongan = true;

	var isFirstLoadTabSetAngkaKredit = true;

    $(document).ready(function() {
        initHotJabFung();
        // initHotGolongan();

        $(document).on('click', '#btn_proses_jenjang', function(e) {
            // let kode_jenjang = $('#pilihan_jenjang').find(':selected').val();
            let text_jenjang = $('#pilihan_jenjang').find(':selected').text();
            let kode_jenjang = $('#pilihan_jenjang').val();

            $('#info_pilihan_jenjang').text(text_jenjang);

			$('#additional_title_map_jab_fung').text(text_jenjang);
			$('#additional_title_map_golongan').text(text_jenjang);
			$('#additional_title_set_angka_kredit').text(text_jenjang);
			$('#additional_title_set_koef_predikat').text(text_jenjang);
            $('#kode_jenjang').val(kode_jenjang);

            initHotJabFung();
            loadDataJabFung();

			$('a[href=#tab_jabfung]').tab('show');

        });

        $('#pilihan_jenjang').select2({
			width: '275px',
	  		placeholder: 'Pilih Jenjang',
            allowClear:true,
			minimumInputLength: 1,
			ajax: {
				url: "<?php echo site_url('sdm/map_jenjang_jabatan_golongan/s2PilihJenjang'); ?>",
				type: 'post',
				dataType: 'json',
				data: function (term, page) {
					return {
						q: term
					};
				},
				processResults: function (data, page) {
					return {
						results: data
					};
				}
			}
		});

        $('#btn_tambah_jab_fung').on('click', function(event) {
			event.preventDefault();
			hot_jab_fung_instance.alter('insert_row');
			hot_jab_fung_instance.selectCell(hot_jab_fung.handsontable('countRows') - 1, hot_jab_fung.handsontable('propToCol','NAMA_JABATAN'));
			hot_jab_fung_instance.setDataAtCell(hot_jab_fung.handsontable('countRows') - 1, hot_jab_fung.handsontable('propToCol','IS_AKTIF'), true);
		});

        $('#btn_hapus_jab_fung').on('click', function(event) {
			event.preventDefault();
			var ret = confirm('Anda yakin akan menghapus baris ini?');
			if (ret) {
				hot_jab_fung_instance.alter('remove_row', hot_jab_fung_pos[0]);
			};
		});

        $('#btn_simpan_jab_fung').on('click', function(event) {
            event.preventDefault();
            simpanJabFung();
        });

        $('#btn_tambah_golongan').on('click', function(event) {
			event.preventDefault();
			hot_golongan_instance.alter('insert_row');
			hot_golongan_instance.selectCell(hot_golongan.handsontable('countRows') - 1, hot_golongan.handsontable('propToCol','NAMA_GOLONGAN'));
			hot_golongan_instance.setDataAtCell(hot_golongan.handsontable('countRows') - 1, hot_golongan.handsontable('propToCol','IS_AKTIF'), true);
		});

        $('#btn_hapus_golongan').on('click', function(event) {
			event.preventDefault();
			var ret = confirm('Anda yakin akan menghapus baris ini?');
			if (ret) {
				hot_golongan_instance.alter('remove_row', hot_golongan_pos[0]);
			};
		});

        $('#btn_simpan_golongan').on('click', function(event) {
            event.preventDefault();
            simpanGolongan();
        });

		//set koef predikat
		$('#btn_tambah_set_koef_predikat').on('click', function(event) {
			event.preventDefault();
			hot_set_koef_predikat_instance.alter('insert_row');
			hot_set_koef_predikat_instance.selectCell(hot_set_koef_predikat.handsontable('countRows') - 1, hot_set_koef_predikat.handsontable('propToCol','NAMA_KOEF_PREDIKAT'));
			hot_set_koef_predikat_instance.setDataAtCell(hot_set_koef_predikat.handsontable('countRows') - 1, hot_set_koef_predikat.handsontable('propToCol','IS_AKTIF'), true);
		});

        $('#btn_hapus_set_koef_predikat').on('click', function(event) {
			event.preventDefault();
			var ret = confirm('Anda yakin akan menghapus baris ini?');
			if (ret) {
				hot_set_koef_predikat_instance.alter('remove_row', hot_set_koef_predikat_pos[0]);
			};
		});

        $('#btn_simpan_set_koef_predikat').on('click', function(event) {
            event.preventDefault();
            simpanSetKoefPredikat();
        });
		//set koef predikat end

		//set angka kredit
		
		$('#btn_ubah_set_angka_kredit').on('click', function(event) {
            event.preventDefault();
			let kode_jenjang = $('#kode_jenjang').val();
			if(kode_jenjang == ''){
				bootbox.alert('Jenjang belum dipilih. Mohon pilih jenjang dahulu !');
			}
			else{
				enableForm('frm_set_angka_kredit');
				$('#btn_simpan_set_angka_kredit').prop('disabled', false);
				$('#btn_batal_set_angka_kredit').prop('disabled', false);
			}
        });

		$('#btn_batal_set_angka_kredit').on('click', function(event) {
            event.preventDefault();
			loadSetAngkaKredit();
			$('#btn_ubah_set_angka_kredit').prop('disabled', false);
			$('#btn_batal_set_angka_kredit').prop('disabled', true);
			$('#btn_simpan_set_angka_kredit').prop('disabled', true);
        });

		$('#btn_simpan_set_angka_kredit').on('click', function(event) {
            event.preventDefault();
            simpanSetAngkaKredit();
        });

		//set angka kredit

		$('#tab_mapping').on('shown.bs.tab', function (e) {
			// console.log(e.target); // newly activated tab
			// console.log(e.relatedTarget); // previous active tab
			let tab_name = $(e.target).attr('href');
			// if(tab_name == '#tab_golongan' && isFirstLoadTabGolongan){
			if(tab_name == '#tab_golongan'){
				initHotGolongan();
				loadDataGolongan();
				isFirstLoadTabGolongan = false;
			}
			if(tab_name == '#tab_set_koef_predikat'){
				initHotSetKoefPredikat();
				loadDataSetKoefPredikat();
				//isFirstLoadTabSetKoefPredikat = false;
			}
			if(tab_name == '#tab_set_angka_kredit'){
				loadSetAngkaKredit();

				if(kode_jenjang == ''){
					$('#btn_ubah_set_angka_kredit').prop('disabled', true);
					$('#btn_simpan_set_angka_kredit').prop('disabled', true);
					$('#btn_batal_set_angka_kredit').prop('disabled', true);
				}
				else{
					$('#btn_ubah_set_angka_kredit').prop('disabled', false);
					$('#btn_simpan_set_angka_kredit').prop('disabled', true);
					$('#btn_batal_set_angka_kredit').prop('disabled', true);
				}

				// initHotSetAngkaKredit();
				// loadDataSetAngkaKredit();
				// isFirstLoadTabSetAngkaKredit = false;
			}
		});

		// $('.decimal-masked').inputmask('decimal');
		$(".currency-masked").inputmask('decimal', {
			'alias': 'numeric',
			'groupSeparator': '.',
			'autoGroup': true,
			'digits': 2,
			'radixPoint': ",",
			'digitsOptional': true,
			'allowMinus': false,
			// 'prefix': 'Rp ',
			'placeholder': ''
		});
		
    });

	//set koef predikat
	function simpanSetKoefPredikat() {
        let data_set_koef_predikat = hot_set_koef_predikat_instance.getData();
        let kode_jenjang = $('#kode_jenjang').val();
        $.ajax({
            url: '<?php echo site_url('sdm/map_jenjang_jabatan_golongan/simpanMappingSetKoefPredikat') ?>',
            type: 'post',
            dataType: 'json',
            data: {
                data_set_koef_predikat:data_set_koef_predikat,
                kode_jenjang:kode_jenjang
            },
            beforeSend: function (xhr) {
                $('#loading-notif').text('Menyimpan...')
				$('#loading').modal('show');
            },
            success: function (response) {	
                if (response.status) {
                    loadDataSetKoefPredikat();
                }
                bootbox.alert(response.msg);
                $('#loading').modal('hide');
            },
            error: function (xhr) {
                bootbox.alert('Gagal simpan data mapping!');
                $('#loading').modal('hide');
            },
            complete: function (jqXHR) {
                $('#loading').modal('hide');
            }
        });
    }

    function loadDataSetKoefPredikat() {
		$('#loading-notif').text('Mengambil data...')
		$('#loading').modal('show');
        let kode_jenjang = $('#kode_jenjang').val();
		$.ajax({
			url: "<?php echo site_url('sdm/map_jenjang_jabatan_golongan/loadDataSetKoefPredikat') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				kode_jenjang: kode_jenjang
			}
		})
		.done(function(respon) {
			initHotSetKoefPredikat();
			if (respon) {
				hot_set_koef_predikat_instance.loadData(respon);
				let kode_jenjang = $( "#kode_jenjang" ).val();
				if(kode_jenjang == ''){
					$('#btn_tambah_set_koef_predikat').prop('disabled', true);
					$('#btn_hapus_set_koef_predikat').prop('disabled', true);
				}
				else{
					$('#btn_tambah_set_koef_predikat').prop('disabled', false);
					$('#btn_hapus_set_koef_predikat').prop('disabled', false);
                    $('#btn_simpan_set_koef_predikat').prop('disabled', false);
				}
				hot_set_koef_predikat_pos = [];
				// if(respon.length != 0){
				// 	hot_set_koef_predikat_instance.selectCell(0,0); 
				// }
			};
		})
		.fail(function(jqXHR, textStatus) {
			// $('p#notifTeks').text('Gagal mengambil data Kewenangan');
			// $('p#notifJudul').text('Informasi');
			// $('#notifikasi').fadeIn('500');
			// window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
		})
		.always(function() {
			$('#loading').modal('hide');
		});
	};

	//HOT SET KOEF PREDIKAT
	function hotRendererSetKoefPredikat(instance, td, row, col, prop, value, cellProperties) {
		if (cellProperties.type === 'checkbox') {
			Handsontable.CheckboxCell.renderer.apply(this, arguments);
		}
		else if (cellProperties.type === 'numeric') {
			Handsontable.NumericCell.renderer.apply(this, arguments);
		}
		else if (cellProperties.type === 'autocomplete') {
			Handsontable.AutocompleteCell.renderer.apply(this, arguments);
			td.title = 'Ketik untuk menampilkan pilihan...';
			return true;
		}
		else if (cellProperties.type === 'date') {
			Handsontable.DateCell.renderer.apply(this, arguments);
			return true;
		}
		else{
			Handsontable.TextCell.renderer.apply(this, arguments);
		};
		// styling readonly
		if (cellProperties.readOnly == true) {
			td.className += ' readonly';
		}
		// styling center
		if (cellProperties.align === 'center') {
			td.style.textAlign = 'center';
		};
		// styling custom class
		if (cellProperties.class) {
			td.className += ' '+cellProperties.class;
		};
		// styling bg color
		if (cellProperties.backgroundColor) {
			td.style.backgroundColor = cellProperties.backgroundColor;
		};
	}; // end of hotRendererSetKoefPredikat

	function hotAfterChangeSetKoefPredikat(chg, src) {
        if (src === 'edit') {
            if (chg) {
                if(chg[0][1] == 'NAMA_KOEF_PREDIKAT') {
                    let temp_status_text = chg[0][3];
                    $.each(list_koef_predikat_obj, function(index, val) {
                        if(val == temp_status_text) {
                            hot_set_koef_predikat.handsontable('setDataAtRowProp',chg[0][0],'KODE_KOEF_PREDIKAT',index);
                            return false;
                        };
                    });
                };
            };
        };
	}; // end of hotAfterChangeSetKoefPredikat

	function hotBeforeKeydownSetKoefPredikat(evt) {

	}; // end of hotBeforeKeydownSetKoefPredikat

	function initHotSetKoefPredikat() {
		if(hot_set_koef_predikat_instance){
			hot_set_koef_predikat_instance.destroy();
		};

		hot_set_koef_predikat.html('');
		hot_set_koef_predikat.handsontable({
			autoWrapRow: true,
			data: [],
			minRows: 0,
			scrollH: true,
			scrollV: true,
			stretchH: 'all',
			fillHandle: false,
			multiSelect: false,
			removeRowPlugin: true,
			rowHeaders: false,
			currentRowClassName: 'hot-current-row',
			enterMoves: function(evt) {
				if (evt.ctrlKey || evt.altKey) {
					return {row: 0,col: 0};
				} else{
					return {row: 0,col: 1};
				};
			},
			enterBeginsEditing: false,
			width: function () {
				return hot_set_koef_predikat.width()-1;
			},
			height: function () {
				return 269; //$(window).height() - 500
			},
			colWidths: [80,80,40,20],
			dataSchema: {
				KODE_KOEF_PREDIKAT : null,
				NAMA_KOEF_PREDIKAT: null,
				KOEF_PREDIKAT: null,
				IS_AKTIF: false
			},
			colHeaders: [
				'KODE KOEF KINERJA',
				'NAMA KOEF KINERJA',
				'KOEF KINERJA',
				'IS AKTIF',
			],
			columns: [
				{data: 'KODE_KOEF_PREDIKAT', type: 'text', readOnly: true},
                {
					data: 'NAMA_KOEF_PREDIKAT', 
					type: 'autocomplete',
					editor: Handsontable.AutocompleteEditor,
					source: list_koef_predikat,
					strict: true,
				},
				{data: 'KOEF_PREDIKAT', type: 'numeric', align: 'center'},
				{data: 'IS_AKTIF', type: 'checkbox', align: 'center'},
			],
			cells: function (row, col, prop) {
				this.renderer = hotRendererSetKoefPredikat;
			},
			afterChange: function(chg, src) {
				hotAfterChangeSetKoefPredikat(chg, src);
			},
			afterSelection: function (r, c, r2, c2) {
				if (hot_set_koef_predikat_pos[0] != r) {
					//initHotLogBook();
					//initHotProduk();
					let data_set_koef_predikat = hot_set_koef_predikat.handsontable('getDataAtRow', r);
				};
				hot_set_koef_predikat_pos = hot_set_koef_predikat.handsontable('getSelected');
			},
			beforeKeyDown: function(evt) {
				hotBeforeKeydownSetKoefPredikat(evt);
				if (evt.ctrlKey && evt.keyCode === 13) {
					hot_set_koef_predikat.handsontable('alter','insert_row');
					hot_set_koef_predikat.handsontable('selectCell',hot_set_koef_predikat.handsontable('countRows') - 1, hot_set_koef_predikat.handsontable('propToCol','NAMA_KOEF_PREDIKAT'));
				};
				// del hapus baris
				if (evt.ctrlKey && evt.keyCode === 46) {
					var ret = confirm('Anda yakin akan menghapus baris ini?');
					if (ret) {
						hot_set_koef_predikat_instance.alter('remove_row', hot_set_koef_predikat_pos[0]);
					};
				};
			}
		});
		
		hot_set_koef_predikat_instance = hot_set_koef_predikat.handsontable('getInstance');
	};
    //HOT SET KOEF PREDIKAT
	//set koef predikat end

	//set angka kredit
	function simpanSetAngkaKredit() {
		var form = $('#frm_set_angka_kredit');
		form = form[0];
		var data_angka_kredit = new FormData(form);

		let kode_jenjang = $('#kode_jenjang').val();
		data_angka_kredit.append('kode_jenjang', kode_jenjang);

		// console.log(data_angka_kredit);

		$.ajax({
			url: '<?php echo site_url('sdm/map_jenjang_jabatan_golongan/simpanSetAngkaKredit') ?>',
			type: 'post',
			dataType: 'json',
			// enctype: 'multipart/form-data',
			processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
			contentType: false,
			// cache: false,
			data: data_angka_kredit,
			beforeSend: function (xhr) {
				$('#loading-notif').text('Mengambil data...')
				$('#loading').modal('show');
			},
			success: function (response) {	
				if (!response.status) {
					
				}else{
					disableForm('frm_set_angka_kredit');
					$('#btn_ubah_set_angka_kredit').prop('disabled', false);
					$('#btn_batal_set_angka_kredit').prop('disabled', true);
					$('#btn_simpan_set_angka_kredit').prop('disabled', true);
				}
				bootbox.alert(response.msg);
				$('#loading').modal('hide');
			},
			error: function (xhr) {
				bootbox.alert('Error saat simpan set angka kredit !!!');
				$('#loading').modal('hide');
			},
			complete: function (jqXHR) {
				$('#loading').modal('hide');
			}
		});
	}

	function loadSetAngkaKredit() {
		let kode_jenjang = $('#pilihan_jenjang').val();
		if(kode_jenjang != '' && kode_jenjang != null){
			$.ajax({
				url: '<?php echo site_url('sdm/map_jenjang_jabatan_golongan/loadSetAngkaKredit') ?>',
				type: 'post',
				dataType: 'json',
				data: {
					kode_jenjang:kode_jenjang
				},
				beforeSend: function (xhr) {
					$('#loading-notif').text('Mengambil data...')
					$('#loading').modal('show');
				},
				success: function (response) {	
					if (response.status) {
						$('#angka_kredit_kepangkatan').val(response.data.angka_kredit_kepangkatan);
						$('#angka_kredit_jenjang').val(response.data.angka_kredit_jenjang);
						if(response.data.status_aktif =='1'){
							$('#status_aktif_set_angka_kredit').prop("checked", true);
						}else{
							$('#status_aktif_set_angka_kredit').prop("checked", false);
						}
					}else{
						bootbox.alert(response.msg);
					}
					$('#loading').modal('hide');
				},
				error: function (xhr) {
					bootbox.alert('Error saat ambil set angka kredit !!!');
					$('#loading').modal('hide');
				},
				complete: function (jqXHR) {
					$('#loading').modal('hide');
				}
			});
		}
	}
	//set angka kredit

    function simpanGolongan() {
        let data_golongan = hot_golongan_instance.getData();
        let kode_jenjang = $('#kode_jenjang').val();
        $.ajax({
            url: '<?php echo site_url('sdm/map_jenjang_jabatan_golongan/simpanMappingGolongan') ?>',
            type: 'post',
            dataType: 'json',
            data: {
                data_golongan:data_golongan,
                kode_jenjang:kode_jenjang
            },
            beforeSend: function (xhr) {
                $('#loading-notif').text('Menyimpan...')
				$('#loading').modal('show');
            },
            success: function (response) {	
                if (response.status) {
                    loadDataGolongan();
                }
                bootbox.alert(response.msg);
                $('#loading').modal('hide');
            },
            error: function (xhr) {
                bootbox.alert('Gagal simpan data mapping!');
                $('#loading').modal('hide');
            },
            complete: function (jqXHR) {
                $('#loading').modal('hide');
            }
        });
    }

    function loadDataGolongan() {
		$('#loading-notif').text('Mengambil data...')
		$('#loading').modal('show');
        let kode_jenjang = $('#kode_jenjang').val();
		$.ajax({
			url: "<?php echo site_url('sdm/map_jenjang_jabatan_golongan/loadDataGolongan') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				kode_jenjang: kode_jenjang
			}
		})
		.done(function(respon) {
			initHotGolongan();
			if (respon) {
				hot_golongan_instance.loadData(respon);
				let kode_jenjang = $( "#kode_jenjang" ).val();
				if(kode_jenjang == ''){
					$('#btn_tambah_golongan').prop('disabled', true);
					$('#btn_hapus_golongan').prop('disabled', true);
				}
				else{
					$('#btn_tambah_golongan').prop('disabled', false);
					$('#btn_hapus_golongan').prop('disabled', false);
                    $('#btn_simpan_golongan').prop('disabled', false);
				}
				hot_golongan_pos = [];
				// if(respon.length != 0){
				// 	hot_golongan_instance.selectCell(0,0); 
				// }
			};
		})
		.fail(function(jqXHR, textStatus) {
			// $('p#notifTeks').text('Gagal mengambil data Kewenangan');
			// $('p#notifJudul').text('Informasi');
			// $('#notifikasi').fadeIn('500');
			// window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
		})
		.always(function() {
			$('#loading').modal('hide');
		});
	};

    //HOT GOLONGAN
    function hotRendererGolongan(instance, td, row, col, prop, value, cellProperties) {
		if (cellProperties.type === 'checkbox') {
			Handsontable.CheckboxCell.renderer.apply(this, arguments);
		}
		else if (cellProperties.type === 'numeric') {
			Handsontable.NumericCell.renderer.apply(this, arguments);
		}
		else if (cellProperties.type === 'autocomplete') {
			Handsontable.AutocompleteCell.renderer.apply(this, arguments);
			td.title = 'Ketik untuk menampilkan pilihan...';
			return true;
		}
		else if (cellProperties.type === 'date') {
			Handsontable.DateCell.renderer.apply(this, arguments);
			return true;
		}
		else{
			Handsontable.TextCell.renderer.apply(this, arguments);
		};
		// styling readonly
		if (cellProperties.readOnly == true) {
			td.className += ' readonly';
		}
		// styling center
		if (cellProperties.align === 'center') {
			td.style.textAlign = 'center';
		};
		// styling custom class
		if (cellProperties.class) {
			td.className += ' '+cellProperties.class;
		};
		// styling bg color
		if (cellProperties.backgroundColor) {
			td.style.backgroundColor = cellProperties.backgroundColor;
		};
	}; // end of hotRendererGolongan

	function hotAfterChangeGolongan(chg, src) {
        if (src === 'edit') {
            if (chg) {
                if(chg[0][1] == 'NAMA_GOLONGAN') {
                    let temp_status_text = chg[0][3];
                    $.each(list_golongan_obj, function(index, val) {
                        if(val == temp_status_text) {
                            hot_golongan.handsontable('setDataAtRowProp',chg[0][0],'KODE_GOLONGAN',index);
                            return false;
                        };
                    });
                };
            };
        };
	}; // end of hotAfterChangeGolongan

	function hotBeforeKeydownGolongan(evt) {

	}; // end of hotBeforeKeydownGolongan

	function initHotGolongan() {
		if(hot_golongan_instance){
			hot_golongan_instance.destroy();
		};

		hot_golongan.html('');
		hot_golongan.handsontable({
			autoWrapRow: true,
			data: [],
			minRows: 0,
			scrollH: true,
			scrollV: true,
			stretchH: 'all',
			fillHandle: false,
			multiSelect: false,
			removeRowPlugin: true,
			rowHeaders: false,
			currentRowClassName: 'hot-current-row',
			enterMoves: function(evt) {
				if (evt.ctrlKey || evt.altKey) {
					return {row: 0,col: 0};
				} else{
					return {row: 0,col: 1};
				};
			},
			enterBeginsEditing: false,
			width: function () {
				return hot_golongan.width()-1;
			},
			height: function () {
				return 269; //$(window).height() - 500
			},
			colWidths: [90,90,20,20],
			dataSchema: {
				KODE_GOLONGAN : null,
				NAMA_GOLONGAN: null,
				URUTAN: null,
				IS_AKTIF: false
			},
			colHeaders: [
				'KODE GOLONGAN',
				'NAMA GOLONGAN',
				'URUTAN',
				'IS AKTIF',
			],
			columns: [
				{data: 'KODE_GOLONGAN', type: 'text', readOnly: true},
                {
					data: 'NAMA_GOLONGAN', 
					type: 'autocomplete',
					editor: Handsontable.AutocompleteEditor,
					source: list_golongan,
					strict: true,
				},
				{data: 'URUTAN', type: 'numeric', align: 'center'},
				{data: 'IS_AKTIF', type: 'checkbox', align: 'center'},
			],
			cells: function (row, col, prop) {
				this.renderer = hotRendererGolongan;
			},
			afterChange: function(chg, src) {
				hotAfterChangeGolongan(chg, src);
			},
			afterSelection: function (r, c, r2, c2) {
				if (hot_golongan_pos[0] != r) {
					//initHotLogBook();
					//initHotProduk();
					let data_golongan = hot_golongan.handsontable('getDataAtRow', r);
				};
				hot_golongan_pos = hot_golongan.handsontable('getSelected');
			},
			beforeKeyDown: function(evt) {
				hotBeforeKeydownGolongan(evt);
				if (evt.ctrlKey && evt.keyCode === 13) {
					hot_golongan.handsontable('alter','insert_row');
					hot_golongan.handsontable('selectCell',hot_golongan.handsontable('countRows') - 1, hot_golongan.handsontable('propToCol','NAMA_GOLONGAN'));
				};
				// del hapus baris
				if (evt.ctrlKey && evt.keyCode === 46) {
					var ret = confirm('Anda yakin akan menghapus baris ini?');
					if (ret) {
						hot_golongan_instance.alter('remove_row', hot_golongan_pos[0]);
					};
				};
			}
		});
		
		hot_golongan_instance = hot_golongan.handsontable('getInstance');
	};
    //HOT GOLONGAN

    function simpanJabFung() {
        let data_jab_fung = hot_jab_fung_instance.getData();
        let kode_jenjang = $('#kode_jenjang').val();
        $.ajax({
            url: '<?php echo site_url('sdm/map_jenjang_jabatan_golongan/simpanMappingJabFung') ?>',
            type: 'post',
            dataType: 'json',
            data: {
                data_jab_fung:data_jab_fung,
                kode_jenjang:kode_jenjang
            },
            beforeSend: function (xhr) {
                $('#loading-notif').text('Menyimpan...')
				$('#loading').modal('show');
            },
            success: function (response) {	
                if (response.status) {
                    loadDataJabFung();
                }
                bootbox.alert(response.msg);
                $('#loading').modal('hide');
            },
            error: function (xhr) {
                bootbox.alert('Gagal simpan data mapping!');
                $('#loading').modal('hide');
            },
            complete: function (jqXHR) {
                $('#loading').modal('hide');
            }
        });
    }

    function loadDataJabFung() {
		$('#loading-notif').text('Mengambil data...')
		$('#loading').modal('show');
        let kode_jenjang = $('#kode_jenjang').val();
		$.ajax({
			url: "<?php echo site_url('sdm/map_jenjang_jabatan_golongan/loadDataJabfung') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				kode_jenjang: kode_jenjang
			}
		})
		.done(function(respon) {
			initHotJabFung();
			if (respon) {
				hot_jab_fung_instance.loadData(respon);
				let kode_jenjang = $( "#kode_jenjang" ).val();
				if(kode_jenjang == ''){
					$('#btn_tambah_jab_fung').prop('disabled', true);
					$('#btn_hapus_jab_fung').prop('disabled', true);
				}
				else{
					$('#btn_tambah_jab_fung').prop('disabled', false);
					$('#btn_hapus_jab_fung').prop('disabled', false);
                    $('#btn_simpan_jab_fung').prop('disabled', false);
				}
				hot_jab_fung_pos = [];
				// if(respon.length != 0){
				// 	hot_jab_fung_instance.selectCell(0,1); 
				// }
			};
		})
		.fail(function(jqXHR, textStatus) {
			// $('p#notifTeks').text('Gagal mengambil data Kewenangan');
			// $('p#notifJudul').text('Informasi');
			// $('#notifikasi').fadeIn('500');
			// window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
		})
		.always(function() {
			$('#loading').modal('hide');
		});
	};

    function hotRendererJabFung(instance, td, row, col, prop, value, cellProperties) {
		if (cellProperties.type === 'checkbox') {
			Handsontable.CheckboxCell.renderer.apply(this, arguments);
		}
		else if (cellProperties.type === 'numeric') {
			Handsontable.NumericCell.renderer.apply(this, arguments);
		}
		else if (cellProperties.type === 'autocomplete') {
			Handsontable.AutocompleteCell.renderer.apply(this, arguments);
			td.title = 'Ketik untuk menampilkan pilihan...';
			return true;
		}
		else if (cellProperties.type === 'date') {
			Handsontable.DateCell.renderer.apply(this, arguments);
			return true;
		}
		else{
			Handsontable.TextCell.renderer.apply(this, arguments);
		};
		// styling readonly
		if (cellProperties.readOnly == true) {
			td.className += ' readonly';
		}
		// styling center
		if (cellProperties.align === 'center') {
			td.style.textAlign = 'center';
		};
		// styling custom class
		if (cellProperties.class) {
			td.className += ' '+cellProperties.class;
		};
		// styling bg color
		if (cellProperties.backgroundColor) {
			td.style.backgroundColor = cellProperties.backgroundColor;
		};
	}; // end of hotRendererJabFung

	function hotAfterChangeJabFung(chg, src) {
        if (src === 'edit') {
            if (chg) {
                if(chg[0][1] == 'NAMA_JABATAN') {
                    let temp_status_text = chg[0][3];
                    $.each(list_jab_fung_obj, function(index, val) {
                        if(val == temp_status_text) {
                            hot_jab_fung.handsontable('setDataAtRowProp',chg[0][0],'KODE_JABATAN',index);
                            return false;
                        };
                    });
                };
            };
        };

		if(chg != null && chg[0][1] == 'is_aktif' && src=='edit'){
			//$hot.handsontable('selectCell',chg[0][0], $hot.handsontable('propToCol','nama_kewenangan'));
            console.log('x');
		}
		if (src === 'edit') {
			if (chg) {

			};
		};
	}; // end of hotAfterChangeJabFung

	function hotBeforeKeydownJabFung(evt) {

	}; // end of hotBeforeKeydownJabFung

	function initHotJabFung() {
		if(hot_jab_fung_instance){
			hot_jab_fung_instance.destroy();
		};

		hot_jab_fung.html('');
		hot_jab_fung.handsontable({
			autoWrapRow: true,
			data: [],
			minRows: 0,
			scrollH: true,
			scrollV: true,
			stretchH: 'all',
			fillHandle: false,
			multiSelect: false,
			removeRowPlugin: true,
			rowHeaders: false,
			currentRowClassName: 'hot-current-row',
			enterMoves: function(evt) {
				if (evt.ctrlKey || evt.altKey) {
					return {row: 0,col: 0};
				} else{
					return {row: 0,col: 1};
				};
			},
			enterBeginsEditing: false,
			width: function () {
				return hot_jab_fung.width()-1;
			},
			height: function () {
				return 269; //$(window).height() - 500
			},
			colWidths: [90,90,20],
			dataSchema: {
				KODE_JABATAN : null,
				NAMA_JABATAN: null,
				IS_AKTIF: false
			},
			colHeaders: [
				'KODE JABATAN',
				'NAMA JABATAN',
				'IS AKTIF',
			],
			columns: [
				{data: 'KODE_JABATAN', type: 'text', readOnly: true},
                {
					data: 'NAMA_JABATAN', 
					type: 'autocomplete',
					editor: Handsontable.AutocompleteEditor,
					source: list_jab_fung,
					strict: true,
				},
				{data: 'IS_AKTIF', type: 'checkbox', align: 'center'},
			],
			cells: function (row, col, prop) {
				this.renderer = hotRendererJabFung;
			},
			afterChange: function(chg, src) {
				hotAfterChangeJabFung(chg, src);
			},
			afterSelection: function (r, c, r2, c2) {
				if (hot_jab_fung_pos[0] != r) {
					//initHotLogBook();
					//initHotProduk();
					let data_jab_fung = hot_jab_fung.handsontable('getDataAtRow', r);
				};
				hot_jab_fung_pos = hot_jab_fung.handsontable('getSelected');
			},
			beforeKeyDown: function(evt) {
				hotBeforeKeydownJabFung(evt);
				if (evt.ctrlKey && evt.keyCode === 13) {
					hot_jab_fung.handsontable('alter','insert_row');
					hot_jab_fung.handsontable('selectCell',hot_jab_fung.handsontable('countRows') - 1, hot_jab_fung.handsontable('propToCol','NAMA_JABATAN'));
				};
				// del hapus baris
				if (evt.ctrlKey && evt.keyCode === 46) {
					var ret = confirm('Anda yakin akan menghapus baris ini?');
					if (ret) {
						hot_jab_fung_instance.alter('remove_row', hot_jab_fung_pos[0]);
					};
				};
			}
		});
		
		hot_jab_fung_instance = hot_jab_fung.handsontable('getInstance');
	};

	function enableForm(container, notSelector) {
		$('#' + container).find('input, select, textarea').not(notSelector).each(function (i, val) {
			$(this).prop('disabled', false);
		});
	}

	function disableForm(container) {
		$('#' + container).find('input, select, textarea').each(function (i, val) {
			$(this).prop('disabled', true);
		});
	}

	function clearForm(container, notSelector) {
		$('#' + container).find('input, hidden, select, textarea').not(notSelector).each(function (i, val) {
			$this = $(this);
			if ($this.prop('tagName').toLowerCase() == 'select') {
				$this.val($(this).find('option').eq(0).val());
			} else if ($this.prop('tagName').toLowerCase() == 'input') {
				if ($this.prop('type').toLowerCase() == 'text' || $this.prop('type').toLowerCase() == 'file' || $this.prop('type').toLowerCase() == 'hidden'  || $this.prop('type').toLowerCase() == 'number') {
					$this.val('');
				}
			}
			else{
				$this.val('');
			}
		});
	}

</script>