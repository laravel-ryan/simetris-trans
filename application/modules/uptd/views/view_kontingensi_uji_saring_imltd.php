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
    #divContentKontingensi{
        color: #000000;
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
    .reactive{background-color: #DE9090;}
	.input-tanggal {
		width: 105px;
	}
	.table th {
	  text-align: center;
	}
</style>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
    </div>
</div>
<div class="row-fluid">
    <span class="blinker right"><?php echo $kodeMapping['titleMenu'] ?></span>
</div>
<br>
<div id="divContentKontingensi" class="span12 well">
    <div class="bs-docs-example">
        <div class="row-fluid">
            <form id="formCari" method="POST">
            	<legend><h4>FILTER PENCARIAN</h4></legend>
            	<div class="span5">
	            	<table>
		            	<tr>
		                    <td><label for="cbxTglAFTAPKontingensi"><input type="checkbox" id="cbxTglAFTAPKontingensi" />&nbsp;Tgl. AFTAP</label></td>
		                    <td>
		                        <div id="dateTglAwalAFTAPKontingensi" class="input-append date">
		                            <input type="text" id="inputTglAwalAFTAPKontingensi" name="inputTglAwalAFTAPKontingensi" class="input-tanggal" data-format="dd-MM-yyyy hh:mm:ss"/>
		                            <span class="add-on"><i data-date-icon="icon-calendar"></i></span>
		                        </div> &nbsp;s/d
		                        <div id="dateTglAkhirAFTAPKontingensi" class="input-append date">
		                            <input type="text" id="inputTglAkhirAFTAPKontingensi" name="inputTglAkhirAFTAPKontingensi" class="input-tanggal" data-format="dd-MM-yyyy hh:mm:ss"/>
		                            <span class="add-on"><i data-date-icon="icon-calendar"></i></span>
		                        </div>
		                    </td>
		                </tr>
		                <tr>
		                    <td><label for="cbxTglSkrinningKontingensi"><input type="checkbox" id="cbxTglSkrinningKontingensi" />&nbsp;Tgl. Skrining</label></td>
		                    <td>
		                        <div id="dateTglAwalSkrinningKontingensi" class="input-append date">
		                            <input type="text" id="inputTglAwalSkrinningKontingensi" name="inputTglAwalSkrinningKontingensi" class="input-tanggal" data-format="dd-MM-yyyy hh:mm:ss"/>
		                            <span class="add-on"><i data-date-icon="icon-calendar"></i></span>
		                        </div> &nbsp;s/d
		                        <div id="dateTglAkhirSkrinningKontingensi" class="input-append date">
		                            <input type="text" id="inputTglAkhirSkrinningKontingensi" name="inputTglAkhirSkrinningKontingensi" class="input-tanggal" data-format="dd-MM-yyyy hh:mm:ss"/>
		                            <span class="add-on"><i data-date-icon="icon-calendar"></i></span>
		                        </div>
		                    </td>
		                </tr>
		                <tr>
		                	<td><label for="cbxGoldarKontingensi"><input type="checkbox" id="cbxGoldarKontingensi" />&nbsp;Golongan Darah</label></td>
		                	<td><?php showDropdownGolongandarah('id="inputGoldarKontingensi" name="inputGoldarKontingensi"'); ?></td>
		                </tr>
		                <tr>
		                	<td><label for="cbxRhesusKontingensi"><input type="checkbox" id="cbxRhesusKontingensi" />&nbsp;Rhesus</label></td>
		                	<td>
		                		<select name="inputRhesusKontingensi" id="inputRhesusKontingensi">
							        <option value="">...</option>
							        <option value="1">Positif</option>
							        <option value="2">Negatif</option>
							   	</select>
		                	</td>
		                </tr>
	            	</table>
	            </div>
	            <div class="span5">
	            	<table>
	            		<tr>
		                	<td><label for="cbxJenisKelaminKontingensi"><input type="checkbox" id="cbxJenisKelaminKontingensi" />&nbsp;Jenis Kelamin</label></td>
		                	<td>
		                		<select name="inputJenisKelaminKontingensi" id="inputJenisKelaminKontingensi">
							        <option value="">...</option>
							        <option value="L">Laki-Laki</option>
							        <option value="P">Perempuan</option>
							   	</select>
		                	</td>
		                </tr>
		                <tr>
		                	<td><label for="cbxUsiaKontingensi"><input type="checkbox" id="cbxUsiaKontingensi" />&nbsp;Usia</label></td>
		                	<td>
		                		<select name="inputUsiaKontingensi" id="inputUsiaKontingensi">
							        <option value="">...</option>
							        <option value="<18">&lt;18 th</option>
							        <option value="18-24">18-24 th</option>
							        <option value="25-44">25-44 th</option>
							        <option value="45-59">45-59 th</option>
							        <option value=">=60">&gt;60 th</option>
							   	</select>
		                	</td>
		                </tr>
		                <tr>
		                	<td><label for="cbxDonorKontingensi"><input type="checkbox" id="cbxDonorKontingensi" />&nbsp;Jenis Donor</label></td>
		                	<td>
		                		<select name="inputDonorKontingensi" id="inputDonorKontingensi">
							        <option value="">...</option>
							        <option value="1">Sukarela</option>
							        <option value="2">Pengganti</option>
							   	</select>
		                	</td>
		                </tr>
		                <tr>
		                	<td><label for="cbxPendonorKontingensi"><input type="checkbox" id="cbxPendonorKontingensi" />&nbsp;Jenis Pendonor</label></td>
		                	<td>
		                		<select name="inputPendonorKontingensi" id="inputPendonorKontingensi">
							        <option value="">...</option>
							        <option value="1">Baru</option>
							        <option value="2">Ulang</option>
							   	</select>
		                	</td>
		                </tr>
		                <tr>
                            <td></td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" id="btnRefreshKontingensi" class="btn btn-success"><i class="icon-white icon-refresh"></i>Refresh</button>
                                    <!-- <button type="button" id="btnExcelKontingensi" class="btn btn-inverse"><i class="icon-white icon-download-alt"></i>Download</button> -->
                                    <button type="submit" id="btnCariKontingensi" class="btn btn-info"><i class="icon-white icon-search"></i>Cari</button>
                                </div>
                            </td>
                        </tr>
	            	</table>
	            </div>
            </form>
        </div>
        <br><br>
        <div class="row-fluid wrapper-judul">
            <h4 class="judul"><?php echo $kodeMapping['titleMenu']; ?></h4>
        </div>
        <div class="row-fluid">
        	
	        <div class="span4">
	        	<br><br>
	        	<h4>Tabel Kontingensi antara CLIA dan NAT</h4>
	        	<h4>(Ultrio & Diskriminatori terpisah)</h4>
				<table id="tableHBsAg1" class="table">
					<thead>
					    <tr>
					      <th rowspan="3" colspan="2" class="header">Hepatitis B</th>
					      <th colspan="4">NAT</th>
					    </tr>
					    <tr>
					      <th colspan="2">Ultrio</th>
					      <th colspan="2">dHBV</th>
					    </tr>
					    <tr>
					      <th>NR</th>
					      <th>R</th>
					      <th>NR</th>
					      <th>R</th>
					    </tr>
					</thead>
				</table>
				<br>
				<br>
				<table id="tableHCV1" class="table">
					<thead>
					    <tr>
					      <th rowspan="3" colspan="2" class="header">Hepatitis C</th>
					      <th colspan="4">NAT</th>
					    </tr>
					    <tr>
					      <th colspan="2">Ultrio</th>
					      <th colspan="2">dHCV</th>
					    </tr>
					    <tr>
					      <th>NR</th>
					      <th>R</th>
					      <th>NR</th>
					      <th>R</th>
					    </tr>
					</thead>
				</table>
				<br>
				<br>
				<table id="tableHIV1" class="table">
					<thead>
					    <tr>
					      <th rowspan="3" colspan="2" class="header" style="min-width: 57px;">HIV</th>
					      <th colspan="4">NAT</th>
					    </tr>
					    <tr>
					      <th colspan="2">Ultrio</th>
					      <th colspan="2">dHIV</th>
					    </tr>
					    <tr>
					      <th>NR</th>
					      <th>R</th>
					      <th>NR</th>
					      <th>R</th>
					    </tr>
					</thead>
				</table>					
			</div>
			<div class="span4">
	        	<br><br>
	        	<h4>Tabel Kontingensi antara CLIA dan NAT</h4>
	        	<h4>(Ultrio & Diskriminatori jadi satu)</h4>
				<table id="tableHBsAg2" class="table">
					<thead>
					    <tr>
					      <th rowspan="3" colspan="2" class="header">Hepatitis B</th>
					      <th colspan="4">NAT</th>
					    </tr>
					    <tr>
					      <th colspan="4">Ultrio & dHBV</th>
					    </tr>
					    <tr>
					      <th>NR & NR</th>
					      <th>R & NR</th>
					      <th>NR & R</th>
					      <th>R & R</th>
					    </tr>
					</thead>
				</table>
				<br><br>
				<table id="tableHCV2" class="table">
					<thead>
					    <tr>
					      <th rowspan="3" colspan="2">Hepatitis C</th>
					      <th colspan="4">NAT</th>
					    </tr>
					    <tr>
					      <th colspan="4">Ultrio & dHCV</th>
					    </tr>
					    <tr>
					      <th>NR & NR</th>
					      <th>R & NR</th>
					      <th>NR & R</th>
					      <th>R & R</th>
					    </tr>
					</thead>
				</table>
				<br><br>
				<table id="tableHIV2" class="table">
					<thead>
					    <tr>
					      <th rowspan="3" colspan="2" style="min-width: 57px;">HIV</th>
					      <th colspan="4">NAT</th>
					    </tr>
					    <tr>
					      <th colspan="4">Ultrio & dHCV</th>
					    </tr>
					    <tr>
					      <th>NR & NR</th>
					      <th>R & NR</th>
					      <th>NR & R</th>
					      <th>R & R</th>
					    </tr>
					</thead>
				</table>
			</div>
			<div class="span4">
	        	<br><br>
	        	<h4>Tabel Kontingensi antara Ultrio dan Diskriminatori</h4>
	        	<h4> </h4>
				<table id="tableHBsAg3" class="table">
					<thead>
					    <tr>
					      <th rowspan="2" colspan="2">Hepatitis B</th>
					      <th colspan="2">NAT Ultrio</th>
					    </tr>
					    <tr>
					      <th>NR</th>
					      <th>R</th>
					    </tr>
					</thead>
				</table>
				<br><br><br><br>
				<table id="tableHCV3" class="table">
					<thead>
					    <tr>
					      <th rowspan="3" colspan="2">Hepatitis C</th>
					      <th colspan="4">NAT Ultrio</th>
					    </tr>
					    <tr>
					      <th>NR</th>
					      <th>R</th>
					    </tr>
					</thead>
				</table>
				<br><br>
				<table id="tableHIV3" class="table">
					<thead>
					    <tr>
					      <th rowspan="3" colspan="2" style="min-width: 57px;">HIV</th>
					      <th colspan="4">NAT Ultrio</th>
					    </tr>
					    <tr>
					      <th>NR</th>
					      <th>R</th>
					    </tr>
					</thead>
				</table>
			</div>
        </div>       
    </div>
</div>


<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global_pelayanan.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/js/bootstrap-table2/bootstrap-table.css">
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/bootstrap-table2/bootstrap-table.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/bootstrap-table2/locale/bootstrap-table-en-US.js"></script>

<script>

	

	$(document).ready(function () {
		$('.date').datetimepicker({
			language: 'pt-BR',
			autoclose: true,
			format: 'dd-MM-yyyy hh:mm:ss',
			endDate: new Date(),
			pickTime: true
		});

		$('#cbxTglAFTAPKontingensi').prop('checked', true);

		$('#inputTglAwalAFTAPKontingensi').val(getServerDate() + ' 00:00:00');
		$('#inputTglAkhirAFTAPKontingensi').val(getServerDate() + ' 23:59:59');

		$('#formCari').validate({
			submitHandler: function (form) {
				load_data();
				return  false;
			}

		});

	});

	$(document).on('change', '#selectMetode', function () {
		checkMetode();
	});
	function checkMetode(){
		var nilai = parseInt($('#selectMetode').val());
		if(nilai === 1){$('#nat').hide();$('#chlia').show();}
		else{$('#nat').show();$('#chlia').hide();};
		
	}
	// function declareTable(){
	// 	$('#tableLaporanHasilChlia').bootstrapTable({
	// 		height: 450,
	// 		pagination: false,
 //  			search: true,
	// 		columns:
	// 		[
	// 			[
	// 				{field:'NO',title:'NO',rowspan:2},
	// 				{field:'TGL_SKRINNING',title:'TGL SKRINNING',rowspan:2},
	// 				{field:'JAM_SKRINNING',title:'JAM',rowspan:2},
	// 				{field:'KODE_LABU',title:'NO. BARCODE',rowspan:2},
	// 				{field:'NO_FISIK',title:'NO. KANTONG',rowspan:2},
	// 				{field:'GOLDAR',title:'GOLDAR',rowspan:2},
	// 				{title:'SIFILIS',colspan:2, align:'center'},
	// 				{title:'HBsAg', colspan:2, align:'center'},	
	// 				{title:'ANTI HCV',colspan:2, align:'center'},
	// 				{title:'HIV Ab/Ab',colspan:2, align:'center'},

	// 				{field:'DIPERIKSA_OLEH',title:'DIPERIKSA OLEH',rowspan:2},
	// 				{field:'DICEK_OLEH',title:'DICEK OLEH',rowspan:2},
	// 			],
	// 			[
	// 				//diurutkan berdasar urutan REF_SKRINING_TES_DARAH
	// 				{field:'NILAI1',title:'S/CO'}, //sifilis
	// 				{field:'HASIL1',title:'HASIL'},
	// 				{field:'NILAI2',title:'S/CO'}, //hbsag
	// 				{field:'HASIL2',title:'HASIL'},
	// 				{field:'NILAI3',title:'S/CO'}, //hcv
	// 				{field:'HASIL3',title:'HASIL'},
	// 				{field:'NILAI4',title:'S/CO'}, //hiv
	// 				{field:'HASIL4',title:'HASIL'},

	// 			]
	// 		]
	// 	});
	// 	$('#tableLaporanHasilNat').bootstrapTable({
	// 		height: 450,
	// 		pagination: false,
 //  			search: true,
	// 		columns:
	// 		[
	// 			[
	// 				{field:'NO',title:'NO',rowspan:2},
	// 				{field:'TGL_SKRINNING',title:'TGL SKRINNING',rowspan:2},
	// 				{field:'JAM_SKRINNING',title:'JAM',rowspan:2},
	// 				{field:'KODE_LABU',title:'NO. BARCODE',rowspan:2},
	// 				{field:'NO_FISIK',title:'NO. KANTONG',rowspan:2},
	// 				{field:'GOLDAR',title:'GOLDAR',rowspan:2},
	// 				{title:'Ultrio Elite', colspan:2, align:'center'},
	// 				{title:'dHIV',colspan:2, align:'center'},
	// 				{title:'dHBV',colspan:2, align:'center'},
	// 				{title:'dHCV',colspan:2, align:'center'},
	// 				{field:'DIPERIKSA_OLEH',title:'DIPERIKSA OLEH',rowspan:2},
	// 				{field:'DICEK_OLEH',title:'DICEK OLEH',rowspan:2},
	// 			],
	// 			[
	// 			//diurutkan berdasar urutan REF_SKRINING_TES_DARAH
	// 				{field:'NILAI1',title:'S/CO'},
	// 				{field:'HASIL1',title:'HASIL'},
	// 				{field:'NILAI2',title:'S/CO'},
	// 				{field:'HASIL2',title:'HASIL'},
	// 				{field:'NILAI3',title:'S/CO'},
	// 				{field:'HASIL3',title:'HASIL'},
	// 				{field:'NILAI4',title:'S/CO'},
	// 				{field:'HASIL4',title:'HASIL'},
	// 			]
	// 		]
	// 	});
	// }
	$(document).on('focus', '#inputTglAwalAFTAPKontingensi, #inputTglAkhirAFTAPKontingensi, #inputTglAwalSkrinningKontingensi, #inputTglAkhirSkrinningKontingensi', function () {
		$(this).mask("99-99-9999 99:99:99");
	});

	$(document).on('change', '#cbxTglAFTAPKontingensi', function () {
		if ($(this).is(':checked')) {
			$('#inputTglAwalAFTAPKontingensi').val(getServerDate() + ' 00:00:00');
			$('#inputTglAkhirAFTAPKontingensi').val(getServerDate() + ' 23:59:59');
		} else {
			$('#inputTglAwalAFTAPKontingensi, #inputTglAkhirAFTAPKontingensi').val('');
		}
	});

	$(document).on('change', '#cbxTglSkrinningKontingensi', function () {
		if ($(this).is(':checked')) {
			$('#inputTglAwalSkrinningKontingensi').val(getServerDate() + ' 00:00:00');
			$('#inputTglAkhirSkrinningKontingensi').val(getServerDate() + ' 23:59:59');
		} else {
			$('#inputTglAwalSkrinningKontingensi, #inputTglAkhirSkrinningKontingensi').val('');
		}
	});

	$(document).on('change', '#cbxGoldarKontingensi', function () {
		if ($(this).is(':checked')) {
			$('#inputGoldarKontingensi').focus();
		} else {
			$('#inputGoldarKontingensi').val('');
		}
	});

	$(document).on('change', '#cbxRhesusKontingensi', function () {
		if ($(this).is(':checked')) {
			$('#inputRhesusKontingensi').focus();
		} else {
			$('#inputRhesusKontingensi').val('');
		}
	});
	$(document).on('change', '#cbxJenisKelaminKontingensi', function () {
		if ($(this).is(':checked')) {
			$('#inputJenisKelaminKontingensi').focus();
		} else {
			$('#inputJenisKelaminKontingensi').val('');
		}
	});
	$(document).on('change', '#cbxUsiaKontingensi', function () {
		if ($(this).is(':checked')) {
			$('#inputUsiaKontingensi').focus();
		} else {
			$('#inputUsiaKontingensi').val('');
		}
	});
	$(document).on('change', '#cbxDonorKontingensi', function () {
		if ($(this).is(':checked')) {
			$('#inputDonorKontingensi').focus();
		} else {
			$('#inputDonorKontingensi').val('');
		}
	});

	$(document).on('change', '#cbxPendonorKontingensi', function () {
		if ($(this).is(':checked')) {
			$('#inputPendonorKontingensi').focus();
		} else {
			$('#inputPendonorKontingensi').val('');
		}
	});

	$(document).on('focus', '#inputGoldarKontingensi', function () {
		$('#cbxGoldarKontingensi').prop('checked', true);
	});

	$(document).on('focus', '#inputRhesusKontingensi', function () {
		$('#cbxRhesusKontingensi').prop('checked', true);
	});

	$(document).on('focus', '#inputJenisKelaminKontingensi', function () {
		$('#cbxJenisKelaminKontingensi').prop('checked', true);
	});

	$(document).on('focus', '#inputUsiaKontingensi', function () {
		$('#cbxUsiaKontingensi').prop('checked', true);
	});

	$(document).on('focus', '#inputDonorKontingensi', function () {
		$('#cbxDonorKontingensi').prop('checked', true);
	});

	$(document).on('focus', '#inputPendonorKontingensi', function () {
		$('#cbxPendonorKontingensi').prop('checked', true);
	});

	$(document).on('blur', '#inputGoldarKontingensi', function () {
		if ($(this).val() === '') {
			$('#cbxGoldarKontingensi').prop('checked', false);
		}
	});

	$(document).on('blur', '#inputRhesusKontingensi', function () {
		if ($(this).val() === '') {
			$('#cbxRhesusKontingensi').prop('checked', false);
		}
	});

	$(document).on('blur', '#inputJenisKelaminKontingensi', function () {
		if ($(this).val() === '') {
			$('#cbxJenisKelaminKontingensi').prop('checked', false);
		}
	});

	$(document).on('blur', '#inputUsiaKontingensi', function () {
		if ($(this).val() === '') {
			$('#cbxUsiaKontingensi').prop('checked', false);
		}
	});

	$(document).on('blur', '#inputDonorKontingensi', function () {
		if ($(this).val() === '') {
			$('#cbxDonorKontingensi').prop('checked', false);
		}
	});

	$(document).on('blur', '#inputPendonorKontingensi', function () {
		if ($(this).val() === '') {
			$('#cbxPendonorKontingensi').prop('checked', false);
		}
	});

	$(document).on('change', '#inputNoBarcode, #inputNoKantongDonor, #inputNoKartuDonor, #inputNamaDonor, #inputAlamatDonor', function () {
		var noBarcode = $('#inputNoBarcode').val();
		var noKantong = $('#inputNoKantongDonor').val();
		var noKartu = $('#inputNoKartuDonor').val();
		var namaDonor = $('#inputNamaDonor').val();
		var alamatDonor = $('#inputAlamatDonor').val();
		if (noBarcode !== '' || noKantong !== '' || noKartu !== '' || namaDonor !== '' || alamatDonor !== '') {
			$('#cbxTglSkrinning').prop('checked', false);
		} else {
			$('#cbxTglSkrinning').prop('checked', true);
		}
		$('#cbxTglSkrinning').change();
	});

	$(document).on('click', '#btnRefreshKontingensi', function () {
		clear_form('formCari');
		$('#cbxTglAFTAPKontingensi').prop('checked', true).change();
		//$('#inputTglAwalSkrinning, #inputTglAkhirSkrinning').val(getServerDate() + ' 00:00');
	});

	function load_data() {		
		$.ajax({
			url: "<?php echo site_url('uptd/kontingensi_uji_saring_imltd/load_data') ?>",
			type: 'post',
			data: $('#formCari').serialize(),
			dataType: 'json',
			beforeSend: function () {
				$("#loading").modal('show');
				$('#tableHBsAg1 tbody').empty();
				$('#tableHCV1 tbody').empty();
				$('#tableHIV1 tbody').empty();
				$('#tableHBsAg2 tbody').empty();
				$('#tableHCV2 tbody').empty();
				$('#tableHIV2 tbody').empty();
				$('#tableHBsAg3 tbody').empty();
				$('#tableHCV3 tbody').empty();
				$('#tableHIV3 tbody').empty();
			},
			success: function (response) {
				html1 = '<tbody>' +
						 '<tr>' +
					      '<th rowspan="2">CLIA HBsAg</th>' +
					      '<th>NR</th>' +
					      '<th>' + response.data.KON_1 +'</th>' +
					      '<th>' + response.data.KON_2 +'</th>' +
					      '<th>' + response.data.KON_13 +'</th>' +
					      '<th>' + response.data.KON_14 +'</th>' +
					    '</tr>' +
					    '<tr>' +
					      '<th>R</th>' +
					      '<th>' + response.data.KON_3 +'</th>' +
					      '<th>' + response.data.KON_4 +'</th>' +
					      '<th>' + response.data.KON_15 +'</th>' +
					      '<th>' + response.data.KON_16 +'</th>' +
					    '</tr>' +
					'</tbody>';
				html2 = '<tbody>' +
					 '<tr>' +
				      '<th rowspan="2">CLIA HCV</th>' +
				      '<th>NR</th>' +
				      '<th>' + response.data.KON_5 +'</th>' +
					  '<th>' + response.data.KON_6 +'</th>' +
				      '<th>' + response.data.KON_17 +'</th>' +
					  '<th>' + response.data.KON_18 +'</th>' +
				    '</tr>' +
				    '<tr>' +
				      '<th>R</th>' +
				      '<th>' + response.data.KON_7 +'</th>' +
					  '<th>' + response.data.KON_8 +'</th>' +
				      '<th>' + response.data.KON_19 +'</th>' +
					  '<th>' + response.data.KON_20 +'</th>' +
				    '</tr>' +
				'</tbody>';
				html3 = '<tbody>' +
					 '<tr>' +
				      '<th rowspan="2">CLIA HIV</th>' +
				      '<th>NR</th>' +
				      '<th>' + response.data.KON_9 +'</th>' +
					  '<th>' + response.data.KON_10 +'</th>' +
				      '<th>' + response.data.KON_21 +'</th>' +
					  '<th>' + response.data.KON_22 +'</th>' +
				    '</tr>' +
				    '<tr>' +
				      '<th>R</th>' +
				      '<th>' + response.data.KON_11 +'</th>' +
					  '<th>' + response.data.KON_12 +'</th>' +
				      '<th>' + response.data.KON_23 +'</th>' +
					  '<th>' + response.data.KON_24 +'</th>' +
				    '</tr>' +
				'</tbody>';
				html4 = '<tbody>' +
						 '<tr>' +
					      '<th rowspan="2">CLIA HBsAg</th>' +
					      '<th>NR</th>' +
					      '<th>' + response.data.KON_25 +'</th>' +
					      '<th>' + response.data.KON_26 +'</th>' +
					      '<th>' + response.data.KON_27 +'</th>' +
					      '<th>' + response.data.KON_28 +'</th>' +
					    '</tr>' +
					    '<tr>' +
					      '<th>R</th>' +
					      '<th>' + response.data.KON_29 +'</th>' +
					      '<th>' + response.data.KON_30 +'</th>' +
					      '<th>' + response.data.KON_31 +'</th>' +
					      '<th>' + response.data.KON_32 +'</th>' +
					    '</tr>' +
					'</tbody>';
				html5 = '<tbody>' +
					 '<tr>' +
				      '<th rowspan="2">CLIA HCV</th>' +
				      '<th>NR</th>' +
				      '<th>' + response.data.KON_33 +'</th>' +
					  '<th>' + response.data.KON_34 +'</th>' +
				      '<th>' + response.data.KON_35 +'</th>' +
					  '<th>' + response.data.KON_36 +'</th>' +
				    '</tr>' +
				    '<tr>' +
				      '<th>R</th>' +
				      '<th>' + response.data.KON_37 +'</th>' +
					  '<th>' + response.data.KON_38 +'</th>' +
				      '<th>' + response.data.KON_39 +'</th>' +
					  '<th>' + response.data.KON_40 +'</th>' +
				    '</tr>' +
				'</tbody>';
				html6 = '<tbody>' +
					 '<tr>' +
				      '<th rowspan="2">CLIA HIV</th>' +
				      '<th>NR</th>' +
				      '<th>' + response.data.KON_41 +'</th>' +
					  '<th>' + response.data.KON_42 +'</th>' +
				      '<th>' + response.data.KON_43 +'</th>' +
					  '<th>' + response.data.KON_44 +'</th>' +
				    '</tr>' +
				    '<tr>' +
				      '<th>R</th>' +
				      '<th>' + response.data.KON_45 +'</th>' +
					  '<th>' + response.data.KON_46 +'</th>' +
				      '<th>' + response.data.KON_47 +'</th>' +
					  '<th>' + response.data.KON_48 +'</th>' +
				    '</tr>' +
				'</tbody>';
				html7 = '<tbody>' +
						 '<tr>' +
					      '<th rowspan="2">NAT dHBV</th>' +
					      '<th>NR</th>' +
					      '<th>' + response.data.KON_49 +'</th>' +
					      '<th>' + response.data.KON_50 +'</th>' +
					    '</tr>' +
					    '<tr>' +
					      '<th>R</th>' +
					      '<th>' + response.data.KON_51 +'</th>' +
					      '<th>' + response.data.KON_52 +'</th>' +
					    '</tr>' +
					'</tbody>';
				html8 = '<tbody>' +
					 '<tr>' +
				      '<th rowspan="2">NAT dHCV</th>' +
				      '<th>NR</th>' +
				      '<th>' + response.data.KON_53 +'</th>' +
					  '<th>' + response.data.KON_54 +'</th>' +
				    '</tr>' +
				    '<tr>' +
				      '<th>R</th>' +
				      '<th>' + response.data.KON_55 +'</th>' +
					  '<th>' + response.data.KON_56 +'</th>' +
				    '</tr>' +
				'</tbody>';
				html9 = '<tbody>' +
					 '<tr>' +
				      '<th rowspan="2">NAT dHIV</th>' +
				      '<th>NR</th>' +
				      '<th>' + response.data.KON_57 +'</th>' +
					  '<th>' + response.data.KON_58 +'</th>' +
				    '</tr>' +
				    '<tr>' +
				      '<th>R</th>' +
				      '<th>' + response.data.KON_59 +'</th>' +
					  '<th>' + response.data.KON_60 +'</th>' +
				    '</tr>' +
				'</tbody>';
				$('#tableHBsAg1').append(html1);
				$('#tableHCV1').append(html2);
				$('#tableHIV1').append(html3);
				$('#tableHBsAg2').append(html4);
				$('#tableHCV2').append(html5);
				$('#tableHIV2').append(html6);
				$('#tableHBsAg3').append(html7);
				$('#tableHCV3').append(html8);
				$('#tableHIV3').append(html9);
				if (response['msg']) {
					bootbox.alert(response['msg']);
				}

			},
			complete: function () {
				$("#loading").modal('hide');
			}
		});
	}

	$(document).on('click', '#btnExcelKontingensi', function () {
		var url = "<?php echo site_url('uptd/kontingensi_uji_saring_imltd/load_data_excel') ?>" + "?" + $('#formCari').serialize();
		$.fileDownload(url, {
			preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
			failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>"
		});
		return false;
	});

</script>