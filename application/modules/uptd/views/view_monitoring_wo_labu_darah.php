<?php echo init_bootstrap_table(2); ?>
<style type="text/css">
	#main-window-container {
		width: 75%;
	}

	#tableMonitoringWoLabuDarah {
		background-color: white;
		border-radius: 0;
		-webkit-border-radius: 0;
	}
	.add-on {
		margin-top: 0px !important;
	}

	.input-date{
		width: 80px;
	}

	#loader-div{
	    position: relative;
	}
	.loader{
	    position: absolute;
	    top:0px;
	    right:0px;
	    width:100%;
	    height:100%;
	    background-color:#fbfbfb;
	    background-image:url('<?php echo base_url('assets/img/spinner-128.gif'); ?> ');
	    background-size: 50px;
	    background-repeat:no-repeat;
	    background-position:center;
	    z-index:10000000;
	    opacity: 0.4;
	    filter: alpha(opacity=40);
	}

</style>
<div class="row-fluid">
    <span class="blinker right">UPTD - MONITORING WORK ORDER LABU DARAH</span>
</div>
<br>
<div class="row-fluid">
	<div class="well">
		<form method="post" action="" id="formMonitoring">
			<div class="span6">
				<table width="100%">
					<tr>
						<td style="width:30%">Tanggal</td>
						<td style="width:70%">
							<div id="dateTglAwal" class="input-append date">
                                <input type="text" id="inputTglAwal" class="input-date date-masked" value="<?php echo date('d-m-Y'); ?>" data-format="dd-mm-yyyy" type="text" name="inputTglAwal" readonly>
                                <span class="add-on" id="pickTglRegAwal">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                            <div id="dateTglAkhir" class="input-append date">
                                <input type="text" id="inputTglAkhir" class="input-date date-masked" value="<?php echo date('d-m-Y'); ?>" data-format="dd-mm-yyyy" type="text" name="inputTglAkhir" readonly>
                                <span class="add-on" id="pickTglRegAkhir">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
						</td>
					</tr>
					<tr>
						<td>Jenis Pelayanan</td>
						<td>
							<select class="form-control" id="searchJenisPelayanan" name="searchJenisPelayanan">
								<option value="">-semua-</option>
								<option value="<?php echo JNS_PLY_JALAN; ?>">PELAYANAN RAWAT JALAN</option>
								<option value="<?php echo JNS_PLY_INAP; ?>">PELAYANAN RAWAT INAP</option>
								<option value="<?php echo JNS_PLY_DARURAT; ?>">PELAYAAN RAWAT DARURAT</option>
							</select>
						</td>
					</tr>
					<tr>
						<td>Poliklinik</td>
						<td>
							<select class="form-control" id="searchPoliklinik" name="searchPoliklinik">
								
							</select>
						</td>
					</tr>
					<tr>
						<td>Sub Poliklinik</td>
						<td>
							<select class="form-control" id="searchSubPoliklinik" name="searchSubPoliklinik">
								
							</select>
						</td>
					</tr>
					<tr>
						<td>Auto refresh</td>
						<td>
							<input type="checkbox" id="isautorefresh" value="1" checked> Ya
						</td>
					</tr>
					<tr>
						<td>Durasi</td>
						<td>
							<select class="form-control" id="autorefresh">
								<option value="300000" data-jml-detik="300" selected="">5 Menit</option>
								<option value="120000" data-jml-detik="120">2 Menit</option>
								<option value="60000" data-jml-detik="60">1 Menit</option>
							</select>
						</td>
					</tr>
				</table>
			</div>
			<div class="span6 text-left">
				<div style="padding-top:25px;">
					<div id="countdown"></div> 
				</div>
			</div>
			<div style="clear: both;"></div>
		</form>
	</div>
</div>
<div class="row-fluid">
	<div class="well" id="loader-div">
		<div class="loader" style="display:none;"></div>
		<table id="tableMonitoringWoLabuDarah" data-toggle="table">
			<thead>
				<tr>
					<th data-field="NO">NO.</th>
					<th data-field="TGL_PERMINTAAN" data-align="center">TANGGAL<br>PERMINTAN<br>DARAH</th>
					<th data-field="RUANG_RAWAT">RUANGAN</th>
					<th data-field="DOKTER_DPJP">DOKTER DPJP</th>
					<th data-field="GOLONGAN_DARAH" data-align="center">GOLONGAN <br>DARAH</th>
					<th data-field="JENIS_KOMPONEN_DARAH" data-align="center">JENIS<br>KOMPONEN<br>DARAH</th>
					<th data-field="TGL_PAKAI" data-align="center">TANGGAL<br>PEMAKAIAN<br>DARAH</th>
					<th data-field="INDIKASI_TRANSFUSI" data-align="center">INDIKASI<br>TRANFUSI</th>
					<th data-field="JML_PERMINTAAN" data-align="center">JUMLAH<br>PERMINTAAN</th>
					<th data-field="JML_TERPENUHI" data-align="center">TERPENUHI / <br>TERSEDIA</th>
					<th data-field="JML_DISTRIBUSI" data-align="center" data-formatter="formatterDistribusi">DISTRIBUSI <br>( SUDAH TRANSFUSI )</th>
				</tr>
			</thead>
		</table>
	</div>
</div>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.countdown360.js"></script> 
<script type="text/javascript">


var Monitoring_wo_labu = function(){
	var $this = this;
	this.urlLoadData = '<?php echo site_url('uptd/monitoring_work_order_labu_darah/load_data'); ?>';
	this.countDown = '';
	this.ajaxStatus = 200;

	this.init = function(){
		this.initDatepicker();
		this.initCountDown();
		this.loadData();
	};


	this.initDatepicker = function(){
		$('.date').datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			autoclose: true
		}).on("changeDate", function(){
			$this.loadData();
		});
	};

	this.loadData = function(){

		// if( $this.ajaxStatus != 200 ){
		// 	console.log($this.ajaxStatus);
		// 	console.log('pending...');
		// 	return false;
		// }

		var ajaxRequest = $.ajax({
			url: $this.urlLoadData,
			type:'post',
			dataType: 'json',
			data: $('#formMonitoring').serialize(),
			//async:true,
			beforeSend:function(){
				$('.loader').show();
			}
		}).done(function(response){
			$('.loader').hide();
			$('#tableMonitoringWoLabuDarah').bootstrapTable("load",response);
		}).fail(function(){
			$('.loader').hide();
			bootbox.alert("Error load data. Terjadi kesalahan sistem");
		});

		$this.ajaxStatus = ajaxRequest.status;
	};

	this.initCountDown = function(){
		var seconds = $('#autorefresh option:selected').val()
		this.countDown = $("#countdown").countdown360({
			radius: 30,
			seconds: $('#autorefresh option:selected').data('jml-detik'),
			label: ['detik', 'detik'],
			fontColor: '#FFFFFF',
			autostart: $('#isautorefresh').is(':checked'),
			smooth: true,
			onComplete: function () {
				if ( $('#isautorefresh').is(':checked') == true) {
					$this.countDown.start();
					$this.loadData();
				}else{
					$this.countDown.stop();
				}
			}
		})
	};

}

var Monlab = new Monitoring_wo_labu;
$(document).ready(function(){
	Monlab.init();

	$('#autorefresh').on("change", function(){
		Monlab.countDown.stop();
		Monlab.countDown.settings.seconds = $('#autorefresh option:selected').data('jml-detik');
		Monlab.countDown.start();
		console.log(Monlab);
	});

	$('#isautorefresh').on("change", function(){
		if( $(this).is(':checked') == true )
		{
			var seconds = $('#autorefresh option:selected').data('jml-detik');
			$('#autorefresh').prop('disabled',false);			
		}else{
			var seconds = 0;
			$('#autorefresh').prop('disabled',true);
		}

		Monlab.countDown.stop();
		Monlab.countDown.settings.seconds = seconds;
		Monlab.countDown.start();
	});

	$('#searchJenisPelayanan').on("change", function(){
		var urlLoadPoli = "<?php echo site_url('pelayanan/pelayanan_ambulan/loadPoliklinik'); ?>";
		var key = $(this).val();

		$.post(urlLoadPoli,{key:key}, function(response){
			$('#searchPoliklinik').html(response);
		});

		Monlab.loadData();
	});

	$("#searchPoliklinik").on("change", function(){
		var urlLoadSubPoli = "<?php echo site_url('pelayanan/pelayanan_ird/loadSubPoliklinik'); ?>";
		var key = $(this).val();

		$.post(urlLoadSubPoli,{key:key}, function(response){
			$('#searchSubPoliklinik').html(response);
		});
		Monlab.loadData();
	});

	$("#searchSubPoliklinik").on("change", function(){
		Monlab.loadData();
	});

});




function formatterDistribusi(value, row, index, field)
{
	if( row.JML_DISTRIBUSI > 0 && row.JML_DISTRIBUSI < row.JML_PERMINTAAN ){
		return '<span class="label label-warning">Distribusi Sebagian</span>'
	}else if( row.JML_DISTRIBUSI > 0 && row.JML_DISTRIBUSI >= row.JML_PERMINTAAN ){
		return '<span class="label label-success">Distribusi</span>';
	}else{
		return '<span class="label label-info">Belum distribusi</span>';
	}
}

</script>












