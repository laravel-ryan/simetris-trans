<style type="text/css">
    div.wrapper-judul {
        background-color: #333;
        color: #FFFFFF;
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
    .input-append {
        margin-top: -5px !important;
        margin-bottom: 0px !important;
    }

    .input-prepend {
        margin-bottom: 0px !important;
    }

    .input-prepend > span.add-on {
        margin-top: 0px !important;
        margin-bottom: 0px !important;
    }

    .tblFilter td:not(:first-child) {
        padding-left: 20px;
    }

    .add-on-custom-w {
        width: 100px !important;
        text-align: right !important;
    }

    .add-on-custom-w2 {
        width: 140px !important;
        text-align: right !important;
    }

    .input-date {
        width: 181px;
    }
    #tblPenghargaan{
    	height: 500px;
    }

    /**********************
     * Styles for DataTable
     **********************/
    .ui-widget-header {
        font-weight: normal;
    }

    table.dataTable tr.odd td.sorting_1,
    table.dataTable tr.even td.sorting_1 {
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

    .dataTables_length select {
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


    table.dataTable td.col-center {
        text-align: center;
    }

    table.dataTable td.col-right {
        text-align: right;
    }

    table.dataTable tr.selectedRow {
        background-color: #0088CC;
    }

	.dataTables_wrapper .dataTables_scroll div.dataTables_scrollBody th, .dataTables_wrapper .dataTables_scroll div.dataTables_scrollBody td {
	     vertical-align: top; 
	}

    /*****END OF DATATABLE\'S STYLE***/
    table.tblFrmPenghargaan tbody{
    	max-width: 100%;
    }
    tbody#tbdPenghargaan td.text-center{
    	text-align: center;
    }

    table.tblFrmPenghargaan td.standartTdWidth{
    	width : 100px;
    }

    table.tblFrmPenghargaan tr > td.standartTdWidth:not(:first-of-type)
	{
	    padding-left: 14px;
	}
	textarea#keterangan{
		height: 41px;
	}
</style>

<div id="viewPage" class="row-fluid well">
	<div class="row-fluid">
	    <form id="frmPenghargaan">
	        <table class="tblFrmPenghargaan">
	            <tbody>
	            <tr>
	                <td class="standartTdWidth">
	                	Pegawai 
	                </td>
	                <td>
	                	<input type="hidden" name="idPeng" id="idPeng">
	                    <input type="text" id="pegawai" name="pegawai" style="width: 215px" disabled>
	                </td>
	               	<td class="standartTdWidth">
	               		Penghargaan
	                </td>
	                <td>
	                	<?php dropdownPenghargaan('id="penghargaan" name="penghargaan" disabled'); ?>
	                </td>
	               	<td class="standartTdWidth">
	            		Keterangan
	            	</td>
	            	<td rowspan="2">
	            		<textarea id="keterangan" name="keterangan" disabled></textarea>
	            		<!-- <input type="text" id="keterangan" name="keterangan" disabled> -->
	            	</td>
	            </tr>
	            <tr>
	            	<td class="standartTdWidth">
	            		No SK
	            	</td>
	            	<td>
	            		<input type="text" id="noSkPenghargaan" name="noSkPenghargaan" disabled>
	            	</td>
	            	<td class="standartTdWidth">
	            		Tgl SK
	            	</td>
	            	<td>
	            			<div id="dateTanggalAwalFilter" class="input-append date">
	                            <input class="input-date date-masked" style="top:5px; width: 180px;" value="" data-autoclose="true"
	                                   data-format="dd-mm-yyyy" type="text" name="tglSK"
	                                   id="tglSK" data-placement="bottom" disabled>
	                            <span class="add-on">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar"
	                                       class="icon-calendar"></i>
									</span>
	                        </div>
	            	</td>
	            </tr>
<!-- 	            <tr>
	                <td>
	                	
	                </td>
	            </tr> -->

	            </tbody>
	        </table>
        	<div class="text-center" style="margin-top: 10px;">
                <button type="button" id="btnTambah" class="btn btn-primary"> Tambah
                </button>
               	<button type="button" id="btnUbah" class="btn btn-warning" disabled> Ubah
                </button>
                <button type="button" id="btnSimpan" class="btn btn-success" disabled> Simpan
                </button>
                <button type="button" id="btnBatal" class="btn btn-danger" disabled> Batal
                </button>
            </div>
	    </form>
	</div>
    <div class="row-fluid">
        <div class="row-fluid wrapper-judul">
            <div class="span3">
                <h4 class="judul">TRANS PENGHARGAAN PEGAWAI</h4>
            </div>
<!--             <div class="span9">
                <div class="btn-group right" style="margin-top: 6px; ">
                    <button type="button" id="btnTambah" class="btn btn-primary"><i class="fa fa-lg fa-plus"></i> Tambah
                    </button>
                </div>
            </div> -->
        </div>
    </div>
    <div class="row-fluid">
<!--         <div style="position: relative">
            <div class="header_caption ui-widget-header ui-corner-top"></div>
            <div id="tblLoadingAnimation" class="small-spinner"
                 style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
        </div>-->
        <div class="ui-widget-header ui-corner-all ui-helper-clearfix"> 
            <table id="tblPenghargaan" class="table">
                <thead>
                <tr>
                	<th>No</th>
                	<th>Nama Pegawai</th>
                	<th>NIP</th>
                	<th>Penghargaan</th>
                	<th>Kategori</th>
                	<th>No SK Penghargaan</th>
                	<th>Tgl SK Penghargaan</th>
                	<th>Keterangan</th>
                </tr>
                </thead>
                <tbody id="tbdPenghargaan"></tbody>
            </table>
        </div>
    </div>
    <div class="row-fluid">
        <div class="span4">
            <p style="margin-top: 3px;">** Klik pada baris di tabel untuk menampilkan edit.</p>
        </div>
    </div>
</div>

<script type="text/javascript">
	$(document).ready(function(){

		$(".date-masked").inputmask("d-m-y", {"placeholder": "dd-mm-yyyy"});
		$('.date').datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			autoclose: true
		});

		$tblPenghargaan = $('#tblPenghargaan').DataTable({
			scrollY: false,
			scrollX: false,
			paging: true,
			pagingType: 'full_numbers',
			pageLength: 10,
			columns: [
				{data: null, name: 'NO'},
				{data: "pegawai", name:'pegawai'},
				{data: "nip", name:'nip'},
				{data: "penghargaan", name:'penghargaan'},
				{data: "kategori_penghargaan", name:'kategori_penghargaan'},
				{data: "noSkPenghargaan", name:'noSkPenghargaan'},
				{data: "tglSkPenghargaan", name:'tglSkPenghargaan'},
				{data: "keterangan", name:'keterangan'},
			],
			rowCallback: function (row, data, index) {
				var page_info = $tblPenghargaan.page.info();
				var start = page_info.start;
				var no = start + index + 1;
				$(row).find('td:eq(0)').html(no);
				$(row).find('td:eq(0)').addClass('text-center');
				$(row).find('td:eq(6)').addClass('text-center');
			}
		});

		loadDataPenghargaanPegawai();

		$('#tblPenghargaan tbody').on( 'click', 'tr', function () {
		    $dataBarisPenghargaan = $tblPenghargaan.row( this ).data();
		    $('#idPeng').val($dataBarisPenghargaan.idTransPeng);
		    $('#pegawai').select2('data', {id: $dataBarisPenghargaan.pegawai_kode, text: $dataBarisPenghargaan.pegawai});
		    $('#penghargaan').val($dataBarisPenghargaan.penghargaan_kode);
		    $('#keterangan').val($dataBarisPenghargaan.keterangan);
		    $('#noSkPenghargaan').val($dataBarisPenghargaan.noSkPenghargaan);
		    $('#tglSK').val($dataBarisPenghargaan.tglSkPenghargaan);
		    $('#btnTambah').prop('disabled', false);
		    $('#btnUbah').prop('disabled', false);
		    $('#btnSimpan').prop('disabled', true);
			$('#btnBatal').prop('disabled', true);
		} );

		$('#btnTambah').on('click', function(e) {
			clearForm('frmPenghargaan');
			enableForm('frmPenghargaan')
			$('#pegawai').select2("enable", true);
			$('#pegawai').select2("val", '');

			$('#btnTambah').prop('disabled', true);
			$('#btnUbah').prop('disabled', true);
			$('#btnSimpan').prop('disabled', false);
			$('#btnBatal').prop('disabled', false);
		});

		$('#btnBatal').on('click', function() {
			clearForm('frmPenghargaan');
			disableForm('frmPenghargaan');
			$('#pegawai').select2("enable", false);
			$('#pegawai').select2("val", '');

			$('#btnTambah').prop('disabled', false);
			$('#btnUbah').prop('disabled', true);
			$('#btnSimpan').prop('disabled', true);
			$('#btnBatal').prop('disabled', true);
		})

		$('#btnUbah').on('click', function() {
			enableForm('frmPenghargaan');
			$('#pegawai').select2("enable", true);
			$('#btnTambah').prop('disabled', false);
			$('#btnUbah').prop('disabled', true);
			$('#btnSimpan').prop('disabled', false);
			$('#btnBatal').prop('disabled', false);
		});

		$('#btnSimpan').on('click', function() {
			if( $('#frmPenghargaan').valid() ){
				var form = $('#frmPenghargaan')[0];
				var data = new FormData(form);

				$.ajax({
					url: '<?php echo site_url('sdm/trans_penghargaan_pegawai/simpanPenghargaanPegawai'); ?>',
					type: 'post',
					dataType: 'json',
					enctype: 'multipart/form-data',
					processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
					contentType: false,
					cache: false,
					data: data,
					beforeSend: function (jqXHR) {
						showLoadingNotification('Sedang menyimpan data. Mohon tunggu.');
					},
					success: function (response) {
						console.log(response);
						if (response['status']) {
							$tblPenghargaan.clear().draw();
							$tblPenghargaan.rows.add(response['data']).draw();
							clearForm('frmPenghargaan');
							$('#pegawai').select2("val", '');
							disableForm('frmPenghargaan');
							$('#pegawai').select2("enable", false);

							$('#btnTambah').prop('disabled', false);
							$('#btnUbah').prop('disabled', true);
							$('#btnSimpan').prop('disabled', true);
							$('#btnBatal').prop('disabled', true);
						}
						bootbox.alert(response.msg);
					},
					error: function (jqXHR) {
						bootbox.alert('Error dengan pesan : '+jqXHR.responseText);
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});

			}
		});

		$('#pegawai').select2({
			minimumInputLength: 1,
			ajax: {
				url: "<?php echo site_url('sdm/trans_penghargaan_pegawai/listPegawai'); ?>",
				type: 'post',
				dataType: 'json',
				data: function (term, page) {
					return {
						q: term,
					};
				},
				results: function (data, page) {

					return {
						results: data
					};
				}
			}
		});



	});

	function loadDataPenghargaanPegawai() {
		$.ajax({
			url: "<?php echo site_url('sdm/trans_penghargaan_pegawai/loadDataPenghargaanPegawai') ?>",
			type: 'post',
			data: function () {
					return $('#frmFilter').serializeObject();
				},
			dataType: 'json',
			beforeSend: function () {
				$("#loading").modal('show');
				$tblPenghargaan.clear().draw();
			},
			success: function (response) {
				$tblPenghargaan.rows.add(response['data']).draw();
				if(response['data'].length < 1){
					bootbox.alert(response['msg']);
				}
			},
			complete: function () {
				$("#loading").modal('hide');
			}
		});
	}

	/*==========================================
	+	GLOBAL FUNCTION								
	============================================*/
	function showLoadingNotification(msg) {
		if (msg == '' || msg == undefined) {
			msg = 'Loading...';
		}

		$('#loading-notif').text(msg);
		$('#loading').modal('show');
	}

	function hideLoadingNotification() {
		$('#loading').modal('hide');
	}
	function clearForm(container, notSelector) {
		$('#' + container).find('input, hidden, select, textarea').not(notSelector).each(function (i, val) {
			$this = $(this);
			if ($this.prop('tagName').toLowerCase() == 'select') {
				$this.val($(this).find('option').eq(0).val());
			} else if ($this.prop('tagName').toLowerCase() == 'input') {
				if ($this.prop('type').toLowerCase() == 'text' || $this.prop('type').toLowerCase() == 'file' || $this.prop('type').toLowerCase() == 'hidden') {
					$this.val('');
				}
			}
			else{
				$this.val('');
			}
		});
	}

	function enableForm(id, notStr) {
		var group = document.getElementById(id);
		var inputs = group.getElementsByTagName("input");
		var buttons = group.getElementsByTagName("button");
		var selects = group.getElementsByTagName("select");
		var textarea = group.getElementsByTagName("textarea");
		for (var i = 0; i < inputs.length; i++) {
			inputs[i].disabled = false;
		}
		for (var i = 0; i < buttons.length; i++) {
			buttons[i].disabled = false;
		}
		for (var i = 0; i < selects.length; i++) {
			selects[i].disabled = false;
		}
		for (var i = 0; i < textarea.length; i++) {
			textarea[i].disabled = false;
		}
		$('#' + id + ' .inputDatePicker').datetimepicker('enable');

		if (typeof notStr !== 'undefined') {
			$(notStr, '#' + id).each(function (i, val) {
				$(val).prop('disabled', true);
			});
		}
	}

	function disableForm(id, stringNot) {
		$('input,select,textarea,button', '#' + id).not(stringNot).each(function (i) {
			$(this).prop('disabled', true);
		});
		$('#' + id + ' .inputDatePicker').datetimepicker('disable');
	}

	/*==========================================
	+	EOL GLOBAL FUNCTION								
	============================================*/
</script>