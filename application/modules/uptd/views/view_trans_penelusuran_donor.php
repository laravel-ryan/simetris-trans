<style>
    .uppercase {
        text-transform: uppercase;
    }
    body {
        /*padding-bottom: 10px;*/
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
	table.dataTable tbody tr.rowReaktif {
		background-color: #DE9090;
	}	
</style>
<link rel="stylesheet" href="<?php echo base_url() ?>assets/css/global/global-function.css">

<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;">UPTD - TRANSAKSI PENELUSURAN PENDONOR</span>
</div>
<div class="row-fluid">
    <div class="btn-group">
        <button type="button" id="btnCari" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Cari Pendonor</button>
    </div>
</div>
<div class="row-fluid well">
	<?php $this->load->view('uptd/view_form_data_donor_penelusuran'); ?> 
</div>
<div class="row-fluid well" style="margin-bottom: 20px;">
    <div class="row-fluid">
        <div class="row-fluid wrapper-judul">
            <div class="span3">
                <h4 class="judul">RIWAYAT KUNJUNGAN PENDONOR</h4>
            </div>
            <div class="span9">
                <div class="btn-group right" style="margin-top: 6px; ">
                    <button type="button" id="btnReload" class="btn btn-success"><i class="fa fa-lg fa-refresh"></i> Muat Ulang</button>
                </div>
            </div>
        </div>
    </div>    
    <div class="row-fluid">
        <div style="position: relative">
            <div class="header_caption ui-widget-header ui-corner-top"></div>
            <div id="tblLoadingAnimation" class="small-spinner" style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
        </div>
        <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
            <table id="tblDaftarHistoryDonor">
                <thead></thead>
                <tbody id="tbdDaftarHistoryDonor"></tbody>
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

<?php $this->load->view('uptd/view_modal_cari_donor'); ?>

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
		initFormPenelusuranDonor();

		window.$tblDaftarRiwayatDonor = $('#tblDaftarHistoryDonor').DataTable({
			scrollY: "400px",
			scrollX: false,
			//scrollCollapse: true,
			paging: false,
			dom: 'ft',
			ajax: {
				url: '<?php echo site_url('uptd/trans_penelusuran_donor/loadDataHistoryPendonorById'); ?>',
				type: 'post',
				data: function () {
					return $('#frmRegDonor').serializeObjectDisabledElement();
				}
			},
			columns: [
				{data: null, name: "no", title: "No."},
				{data: "tglRegKunjungan", className: 'col-center', title: "Tgl. Kunjungan"},
				{data: "jenisDonorTeks", className: 'col-center', title: "Jenis Donor"},
				{data: "namaPasien", className: 'col-center', title: "Nama Pasien"},
				{data: "barcodeKantongDarah", className: 'col-center', title: "Barcode Kantong"},
				{data: "noKantongDarah", className: 'col-center', title: "No. Kantong Darah"},
				{data: "tglTerimaDarah", className: 'col-center', title: "Tgl. Terima Darah", orderData: 9},
//				{data: "reaktifNama", className: 'col-center', title: "Reaktif"},
//              {data: "hasilSkriningStatus", className: 'col-center', title: "Hasil Skrining"},
				{data: "hasilSkrining", className: 'col-center', title: "HCV | HBsAg | HIV | SIFILIS"},
				{data: "sortTglTerimaDarah", visible: false}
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

		$(document).on('click', '#btnCari', function () {
			$('#mdlCariDonor').modal('show');
		});

		$(document).on('click', '#btnReload', function () {
			showLoadingNotification();
			$tblDaftarRiwayatDonor.ajax.reload(function () {

				$tblDaftarRiwayatDonor.columns.adjust();
				hideLoadingNotification();
			});
		});

		$(document).on('click', '#tblHasilCariDonor tr', function () {
			var $tr = $(this)
					, data = $tblHasilCariDonor.row($tr).data()
					;
			if (data && typeof data.no_kartu !== 'undefined') {

				ajaxLoadDataPendonorById(data.no_kartu);
				$('#mdlCariDonor').modal('hide');
			}

		});

	}); // end of document ready
</script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/global/global-function.js"></script>