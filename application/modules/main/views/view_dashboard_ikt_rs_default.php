<div id="mdlViewJustifikasiInputIkt" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #7CB342; color: #FFFFFF;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title text-center"><strong><span class="settingMasterTitle"></span>LIHAT JUSTIFIKASI</strong></h4>
      </div>
      <div class="modal-body">
      		<form>
	 				  <div class="form-group">
					    <label for="catatanJustifikasiView" class="control-label"><strong>Catatan Justifikasi :</strong> </label>
					    <div>
					    	<div class="form-control-static" id="catatanJustifikasiView">
					    		
					    	</div>
					  	</div>
					  </div>
					  <div class="form-group">
					    <label for="pembuatJustifikasi" class="control-label"><strong>Pembuat Justifikasi : </strong></label>
					    <div>
					    	<p class="form-control-static" id="pembuatJustifikasi"></p>
					  	</div>
					  </div>
					  <div class="form-group">
					    <label for="fileView" class="control-label"><strong>File View : </strong></label>
					    <div>
					  	</div>
					  </div>
					</form>
					<div class="col-sm-12" id="imgJustifikasiView" style="margin-bottom: 10px;">
						
					</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">TUTUP</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


<div class="row">
	<div class="col-sm-10" id="containerChartData">
		<form class="form-horizontal" id="frm_input_ikt_rs_default">
			<input type="hidden" name="id_mst_ikt_rs" id="id_mst_ikt_rs" value="<?php echo $id_mst_ikt_rs; ?>">
		</form>
		<div id="chartData"></div>
	</div>
	<div class="col-sm-2">
		<table class="table table-bordered">
			<thead>
				<tr>
					<th colspan="3" class="text-center"><span>TARGET NILAI</span></th>
				</tr>
				<tr>
					<th>Waktu</th>
					<th>Nilai</th>
					<th>Justifikasi</th>
				</tr>
			</thead>
			<tbody>
				<?php
				foreach ($standart_ikt as $key => $value) {
					echo "<tr>
						<td>".$value['label']."</td>
						<td>".$value['nilai']."</td>
						<td> <button class=\"btn btn-warning\" onClick='view_justifikasi(".$value['id_tiktrs_justifikasi'].");'><span class=\"glyphicon glyphicon-eye-open\" aria-hidden=\"true\"></span></button></td>
					</tr>";
				}
				?>
			</tbody>
		</table>
	</div>
</div>
<script type="text/javascript">
	function setLine(data_series, categories, title, subtitle = '') {
		Highcharts.chart('chartData', {
			    chart: {
			        zoomType: 'y'
			    },
			    title: {
		            text: title
		        },
		      subtitle: {
	            text: subtitle
	        },
			    xAxis: {
			        categories: categories
			        //categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
			    },
			    yAxis: [{ // Primary yAxis
			        labels: {
			            format: '{value}',
			            style: {
			                color: Highcharts.getOptions().colors[1]
			            }
			        },
			        title: {
			            text: 'REALISASI',
			            style: {
			                color: Highcharts.getOptions().colors[1]
			            }
			        }
			    }, { // Secondary yAxis
			    		labels: {
			            format: '{value}',
			            style: {
			                color: Highcharts.getOptions().colors[0]
			            }
			        },
			        title: {
			            text: 'TARGET',
			            style: {
			                color: Highcharts.getOptions().colors[0]
			            }
			        }
			    }, 
			    // { 
			    // 		labels: {
			    //         format: '{value}',
			    //         style: {
			    //             color: Highcharts.getOptions().colors[0]
			    //         }
			    //     },
			    //     title: {
			    //         text: 'ANALISA',
			    //         style: {
			    //             color: Highcharts.getOptions().colors[0]
			    //         }
			    //     }
			    // }
			    ],
			    tooltip: {
			        shared: true
			    },
			    plotOptions:{
			    	series: {
			    		connectNulls: true,
			    		pointPadding: 0,
						groupPadding: 0,
						//pointWidth: 100,
						borderWidth: 0,
						opacity: 90
			    	}
			    },
			    legend: {
			        layout: 'vertical',
			        align: 'left',
			        x: 120,
			        verticalAlign: 'top',
			        y: 100,
			        floating: true,
			        backgroundColor:
			            Highcharts.defaultOptions.legend.backgroundColor || // theme
			            'rgba(255,255,255,0.25)'
			    },
			    series: data_series
			});
	}

	function loadLine() {
		$.ajax({
			url: '<?php echo site_url('main/dashboard_ikt_rs/loadDataHcLineIktByMstIkt'); ?>',
			type: 'post',
			dataType: 'json',
			data: {
				id_mst_ikt_rs : $('#id_mst_ikt_rs').val(),
				tahun : $('a.active_nav_year').data('year')
			},	
			beforeSend: function () {
			   $('#containerChartData').addClass('panel-loading');
			},
			success: function(response){
				setLine(response.data_series, response.categories, response.title, response.subtitle);
				if(response.msg != ''){
					alert(response.msg);
				}					
			},
			error: function (jqXHR) {
			    if (jqXHR.responseText.indexOf("submitLogin") > 0) {
					alert("Sesi Anda telah habis. Silakan login kembali.", function () {
				    window.location.href = '<?php echo site_url('info/login'); ?>';
				});
			    } else {
					alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
			    }
			},
			complete: function (jqXHR) {
			    $('#containerChartData').removeClass('panel-loading');
			}
		});
		
	}

	function view_justifikasi(id_trans_ikt_rs){
		if(id_trans_ikt_rs == undefined){
			id_trans_ikt_rs = '';
		}
		$.ajax({
			url: '<?php echo site_url('main/dashboard_ikt_rs/get_trans_ikt_by_trans_id'); ?>',
			type: 'post',
			dataType: 'json',
			data: {
				id_trans_ikt_rs : id_trans_ikt_rs
			},	
			beforeSend: function () {
			   $('#containerChartData').addClass('panel-loading');
			},
			success: function(response){
				if(!response){
					response = {};
					var objResponse = { 
						KETERANGAN_JUSTIFIKASI: '', 
						USERINSERT_JUSTIFIKASI_TEXT: '', 
					};
					Object.assign(response, objResponse);
				}
				$('#catatanJustifikasiView').empty();
				var KETERANGAN_JUSTIFIKASI = 'Belum Ada Justifikasi';
				if(response.KETERANGAN_JUSTIFIKASI != null && response.KETERANGAN_JUSTIFIKASI != '' && response.KETERANGAN_JUSTIFIKASI != 'undefined'){
					$('#catatanJustifikasiView').html(response.KETERANGAN_JUSTIFIKASI);
				}
				else{
					$('#catatanJustifikasiView').html(KETERANGAN_JUSTIFIKASI);					
				}
				var USERINSERT_JUSTIFIKASI_TEXT = ''
				if(response.USERINSERT_JUSTIFIKASI_TEXT == null){
					USERINSERT_JUSTIFIKASI_TEXT = '-';
				}
				else{
					USERINSERT_JUSTIFIKASI_TEXT = response.USERINSERT_JUSTIFIKASI_TEXT
				}
				$('p#pembuatJustifikasi').text(USERINSERT_JUSTIFIKASI_TEXT);
				
				$('#imgJustifikasiView').empty();
				var iframe = '<iframe src="<?php echo site_url('main/dashboard_ikt_rs/viewFileJustifikasi'); ?>/' + id_trans_ikt_rs + '" frameborder="0" width="100%" height="400px"></iframe>';

				$('#imgJustifikasiView').html(iframe);

				$('#mdlViewJustifikasiInputIkt').modal('show');		
			},
			error: function (jqXHR) {
			    if (jqXHR.responseText.indexOf("submitLogin") > 0) {
					alert("Sesi Anda telah habis. Silakan login kembali.", function () {
				    window.location.href = '<?php echo site_url('info/login'); ?>';
				});
			    } else {
					alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
			    }
			},
			complete: function (jqXHR) {
			    $('#containerChartData').removeClass('panel-loading');
			}
		});
	}

	$(document).ready(function(){
		loadLine();

	});

</script>