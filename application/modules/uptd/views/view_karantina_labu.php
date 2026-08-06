<?php
$dropdown_status_labu = '<option value="">...</option>';
if (!empty($option_status_labu)) {
	foreach ($option_status_labu as $value) {
		$dropdown_status_labu .= '<option value="' . $value['kode'] . '" data-status-labu="' . $value['status_labu'] . '" data-lokasi-labu="' . $value['lokasi_labu'] . '">' . $value['nama'] . '</option>';
	}
}
?>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.countdown360.js"></script>   
<style>
    h4{
        text-decoration: underline;
    }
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
    #tableLaporan .no{
        background-color: #EEE; 
    }
    /* BEGIN HUGE DATATABLE*/
    table.dataTable{
        width: 100% !important;
        border-collapse:collapse;
    }
    table.dataTable thead{
        background-color: #eee !important; 
    }    
    .text-center{
        text-align: center !important;
    }
    #tableMonitoring tbody tr.reaktif > td{
        color: red !important; 
    }
    #tableMonitoring tbody tr.tidak-reaktif > td{
        color: green !important; 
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
<div class="row-fluid" style="font-weight: bold;">
    <div class="span1">
        <div id="countdown" ></div> 
    </div>
    <div class="span2">
        <h4>Keterangan:</h4>
        <table>
            <tr>
                <td><i class="fa fa-question-circle-o fa-2x text-center" aria-hidden="true"></i></td>
                <td>Belum ada hasil Skrining</td>
            </tr>
            <tr>
                <td class="text-center" style="color: green;"><i class="fa fa-check-circle fa-2x" aria-hidden="true"></i></td>
                <td>Non Reaktif</td>
            </tr>
            <tr>
                <td class="text-center" style="color: red;"><i class="fa fa-times-circle fa-2x" aria-hidden="true"></i></td>
                <td>Reaktif</td>
            </tr>
        </table>
    </div>
</div>
<legend></legend>
<div class="row-fluid">
    <table>
        <tr>
            <td class="title">Auto Refresh</td>
            <td>
                <select id="scltAutoRefresh" name="scltAutoRefresh" class="input-small">
                    <option value="" data-jml-detik="0" selected>0 (tidak)</option>
                    <option value="10000" data-jml-detik="10" >10 detik</option>
                    <option value="20000" data-jml-detik="20" >20 detik</option>
                    <option value="30000" data-jml-detik="30" >30 detik</option>
                </select> &nbsp;
                <button type="button" id="btnAutoRefresh" class="btn btn-success"><i class="icon-refresh icon-white"></i>Refresh</button>
            </td>
        </tr>
    </table>
</div>

<div class="row-fluid wrapper-judul" style="margin-top: 15px;">
    <h4 class="judul">LIST <?php echo $kodeMapping['titleMenu'] ?></h4>
</div>
<div class="row-fluid" style="margin-bottom: 20px;">
    <table id="tableMonitoring" class="table table-bordered">
        <thead>
            <tr>
                <th>No.</th>
                <th>No. Barcode</th>
                <th>No. Kantong</th>
                <th>Tgl. Registrasi</th>
                <th>Tgl. Penerimaan</th>
                <th>Tgl. Skrining</th>
                <th>Gol. Darah</th>
                <th>Status Skrining</th>
                <!-- backup 2021-06-08 -->
                <!-- <th>Aksi</th> -->
            </tr>
        </thead>
    </table>
</div>


<script>

	var $tableMonitoring = '';
	var $countdown = '';

	$(document).ready(function () {

		$countdown = $("#countdown").countdown360({
			radius: 40,
			seconds: $('#scltAutoRefresh option:selected').data('jml-detik'),
			label: ['detik', 'detik'],
			fontColor: '#FFFFFF',
			autostart: true,
			smooth: true,
			onComplete: function () {
				var jml_detik = $('#scltAutoRefresh option:selected').data('jml-detik');
				$countdown.start();
				if(parseInt(jml_detik) !== 0){
					$tableMonitoring.draw(false);
				}
			}
		});

		$tableMonitoring = $('#tableMonitoring').DataTable({
			processing: true,
			serverSide: true,
			searching: false,
			pagingType: 'full_numbers',
			pageLength: 10,
			lengthMenu: [ 10, 25],
			ajax: "<?php echo site_url('uptd/karantina_labu/load_data') ?>",
			columns: [
				{data: null, name: 'NO'},
				{data: 'KODE_LABU', name: 'KODE_LABU'},
				{data: 'NO_FISIK', name: 'NO_FISIK'},
				{data: 'TGL_REGISTRASI', name: 'TGL_REGISTRASI'},
				{data: 'TGL_PENERIMAAN', name: 'TGL_PENERIMAAN'},
				{data: 'TGL_SKRINING', name: 'TGL_SKRINING'},
				{data: 'NAMA_GOLDAR', name: 'NAMA_GOLDAR'},
				{
					data: null,
					name: 'IS_SKRINING',
					className: 'text-center',
					render: function (data, type, full, meta) {
						if (parseInt(data.IS_SKRINING) === 1) {
							if (parseInt(data.IS_REAKTIF) === 1) {
								return '<i class="fa fa-times-circle fa-2x" aria-hidden="true"></i>';
							} else {
								return '<i class="fa fa-check-circle fa-2x" aria-hidden="true"></i>';
							}
						} else {
							return '<i class="fa fa-question-circle-o fa-2x" aria-hidden="true"></i>';
						}
					}
				},
				/* backup 2021-06-08
				{
					data: null,
					name: 'AKSI',
					className: 'text-center',
					render: function (data, type, full, meta) {
						if (parseInt(data.IS_SKRINING) === 1) {
							return '<select class="slct_status_labu"><?php echo $dropdown_status_labu; ?></select>' + '<button type="button" class="btn btn-success btn-simpan"><i class="fa fa-floppy-o"></i>Simpan</butoon>';
						} else {
							return '<select class="slct_status_labu" disabled><?php echo $dropdown_status_labu; ?></select>' + '<button type="button" class="btn btn-success btn-simpan" disabled><i class="fa fa-floppy-o"></i>Simpan</butoon>';
						}
					}
				},*/
				{data: 'KODE_TRANS_PENERIMAAN', name: 'KODE_TRANS_PENERIMAAN', visible: false},
				{data: 'STATUS_LABU', name: 'STATUS_LABU', visible: false},
				{data: 'STATUS_LOKASI_LABU', name: 'STATUS_LOKASI_LABU', visible: false},
				{data: 'SORT_TGL_REGISTRASI', name: 'SORT_TGL_REGISTRASI', visible: false},
				{data: 'SORT_TGL_PENERIMAAN', name: 'SORT_TGL_PENERIMAAN', visible: false},
				{data: 'SORT_TGL_SKRINING', name: 'SORT_TGL_SKRINING', visible: false}
			],
			rowCallback: function (row, data, index) {
				var page_info = $tableMonitoring.page.info();
				var start = page_info.start;
				var no = start + index + 1;
				$(row).find('td:eq(0)').html(no);
				$('td', row).attr('nowrap', 'nowrap');
			}
		});

	});

	$(document).on('change', '#scltAutoRefresh', function () {
		$countdown.stop();
		$countdown.settings.seconds = $('#scltAutoRefresh option:selected').data('jml-detik');
		$countdown.start();
	});

	$(document).on('click', '#btnAutoRefresh', function () {
		$tableMonitoring.draw(false);
	});

	$(document).on('change', '.slct_status_labu', function () {
		var row = $(this).closest('tr');
		var data = $tableMonitoring.row(row).data();
		var status_labu = $(row).find('.slct_status_labu option:selected').data('status-labu');
		var lokasi_labu = $(row).find('.slct_status_labu option:selected').data('lokasi-labu');

		var colomn_status_labu = $tableMonitoring.column('STATUS_LABU:name').index();
		var status_lokasi_labu = $tableMonitoring.column('STATUS_LOKASI_LABU:name').index();

		$tableMonitoring.cell(row, colomn_status_labu).data(status_labu);
		$tableMonitoring.cell(row, status_lokasi_labu).data(lokasi_labu);
	});

	$(document).on('click', '.btn-simpan', function () {
		var row = $(this).closest('tr');
		var data = $tableMonitoring.row(row).data();
		$.ajax({
			url: "<?php echo site_url('uptd/karantina_labu/save_data') ?>",
			type: 'post',
			data: {
				data: data
			},
			dataType: 'json',
			beforeSend: function () {
				$("#loading").modal('show');
			},
			success: function (response) {
				if (response.sukses) {
					$tableMonitoring.row(row).remove().draw();
				}
				if (response.msg) {
					bootbox.alert(response.msg);
				}
			},
			complete: function () {
				$("#loading").modal('hide');
			}
		});
	});

</script>
