<div id="mdlViewFileKKP" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #7CB342; color: #FFFFFF;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title text-center"><strong><span class="settingMasterTitle"></span>VIEW FILE KKP</strong></h4>
      </div>
      <div class="modal-body">
					<div class="col-sm-12" id="imgKKPView" style="margin-bottom: 10px;">
						
					</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">TUTUP</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<form class="form-horizontal" id="frm_input_ikt_rs_default">
	<input type="hidden" name="id_mst_ikt_rs" id="id_mst_ikt_rs" value="<?php echo $id_mst_ikt_rs; ?>">
	<input type="hidden" name="hidden_status_ambil_data" id="hidden_status_ambil_data" value="<?php echo $status_ambil_data['STATUS_AMBIL_DATA']; ?>">
	<input type="hidden" name="hidden_waktu_pelaporan" id="hidden_waktu_pelaporan" value="<?php echo $waktu_pelaporan['WAKTU_PELAPORAN_KODE']; ?>">
	<input type="hidden" name="id_trans_ikt_rs" id="id_trans_ikt_rs" value="">
	<div class="form-group">
		<label class="col-sm-2 control-label">Waktu Pelaporan</label>
		<div class="col-sm-10">
		  <p class="form-control-static"><?php echo $waktu_pelaporan['WAKTU_PELAPORAN_TEXT']; ?></p>
		</div>
	</div>
	<div class="form-group">
		<label class="col-sm-2 control-label">Cara Ambil Nilai</label>
		<div class="col-sm-10">
		  <p class="form-control-static"><?php echo strtoupper($status_ambil_data['STATUS_AMBIL_DATA_TEXT']); ?></p>
		</div>
	</div>
	<?php
	$label_bulan_ikt = 'Bulan IKT';
	if($kategori_ikt == '7' OR $kategori_ikt == '8'){
		$label_bulan_ikt = 'Bulan';
	}

	if($waktu_pelaporan['WAKTU_PELAPORAN_KODE'] == '1'){
		echo '<input type="hidden" name="bulan_ikt" id="bulan_ikt" value="tahunan"/>';
	}
	elseif($waktu_pelaporan['WAKTU_PELAPORAN_KODE'] == '2'){
	?>
		<div class="form-group">
		<label for="bulanikt" class="col-sm-2 control-label"><?php echo $label_bulan_ikt; ?></label>
		<div class="col-sm-10">
			<select class="form-control" name="bulan_ikt" id="bulan_ikt" disabled>
				<option value="semester1" selected>Semester 1</option>
				<option value="semester2">Semester 2</option>
			</select>
		</div>
		</div>
	<?php
	}
	elseif($waktu_pelaporan['WAKTU_PELAPORAN_KODE'] == '3'){
	?>
		<div class="form-group">
		<label for="bulanikt" class="col-sm-2 control-label"><?php echo $label_bulan_ikt; ?></label>
		<div class="col-sm-10">
			<select class="form-control" name="bulan_ikt" id="bulan_ikt" disabled>
				<option value="triwulan1" selected>Triwulan 1</option>
				<option value="triwulan2">Triwulan 2</option>
				<option value="triwulan3">Triwulan 3</option>
				<option value="triwulan4">Triwulan 4</option>
			</select>
		</div>
		</div>
	<?php
	}
	elseif($waktu_pelaporan['WAKTU_PELAPORAN_KODE'] == '4'){
	?>
		<div class="form-group">
		<label for="bulanikt" class="col-sm-2 control-label"><?php echo $label_bulan_ikt; ?></label>
		<div class="col-sm-10">

		<!-- <div class="input-group date no-border-radius datetimepickerMY" style="margin: 0;">
												<input class="form-control no-border-radius inputmaskMY" style="margin: 0;" type="text"
												       name="bulan_ikt" id="bulan_ikt" value="<?php echo date('m-Y'); ?>"/>
												<span class="input-group-addon no-border-radius" style="padding: 8px 6px;">
													<span class="glyphicon glyphicon-calendar"></span>
												</span>
											</div> -->

			<input class="form-control no-border-radius datetimepickerMY" style="margin: 0;" type="text"
												       name="bulan_ikt" id="bulan_ikt" value="<?php echo date('m-Y'); ?>"/>

		  	<!-- <div class="input-group date no-border-radius datetimepickerMY" style="margin: 0;">
				<input class="form-control no-border-radius inputmaskMY" style="margin: 0;" type="text"
				       name="bulan_ikt" id="bulan_ikt" value="" disabled/>
				<span class="input-group-addon no-border-radius" style="padding: 8px 6px;">
					<span class="glyphicon glyphicon-calendar"></span>
				</span>
			</div> -->
		</div>
		</div>
	<?php
	}

	if($status_ambil_data['STATUS_AMBIL_DATA'] == '1'){
	?>
  <div class="form-group">
    <label for="nilai" class="col-sm-2 control-label">Nilai</label>
    <div class="col-sm-10">
		<p id="pNilai" class="form-control-static"></p>
	</div>
  </div>
	<?php
	}
	else{
	?>
  <div class="form-group">
    <label for="nilai" class="col-sm-2 control-label">Nilai</label>
    <div class="col-sm-10">
      <input type="number" class="form-control" id="nilai_ikt" name="nilai_ikt" placeholder="Input Nilai" disabled>
    </div>
  </div>
	<?php
	}
	?>
  <div class="form-group">
    <label for="file_kkp" class="col-sm-2 control-label">File KKP</label>
    <div class="col-sm-10">
      <input type="file" class="form-control" id="file_kkp_ikt" name="file_kkp_ikt" disabled>
    </div>
  </div>
  <div class="form-group">
    <div class="col-sm-offset-2 col-sm-10">
      <button id="btnTambahInputIktRsDefault" class="btn btn-xs btn-primary">Tambah</button>
      <button id="btnUbahInputIktRsDefault" class="btn btn-xs btn-warning">Ubah</button>
      <button id="btnSimpanInputIktRsDefault" class="btn btn-xs btn-success">Simpan</button>
      <button id="btnBatalInputIktRsDefault" class="btn btn-xs btn-danger">Batal</button>
    </div>
  </div>
</form>
<hr />

<div class="row">
	<div class="col-sm-6">
		<span class="label label-info"><span class="glyphicon glyphicon-info-sign"></span> Klik baris lalu pilih tombol ubah untuk edit</span>
	    <table id="tblInputIktRsDefault" class="table table-responsive" style="width: 100%; cursor: pointer;"></table>
	</div>
	<div class="col-sm-6">
		<div>
			<!-- Nav tabs -->
			<ul class="nav nav-tabs" role="tablist" id="tabInfoInputIktRs">
			<li role="presentation" class="active"><a href="#kamusIndikator" aria-controls="kamusIndikator" role="tab" data-toggle="tab">Kamus Indikator</a></li>
			<li role="presentation"><a href="#grafikCapaian" aria-controls="grafikCapaian" role="tab" data-toggle="tab">Grafik Capaian</a></li>
			</ul>

			<!-- Tab panes -->
			<div class="tab-content">
				<div role="tabpanel" class="tab-pane active" id="kamusIndikator">
					<iframe id="iframeKamusIndikator" src="<?php echo site_url('main/mst_ikt_rs/viewKamusIndikator').'/'.$id_mst_ikt_rs; ?>" frameborder="0" width="100%" height="400px"></iframe>
				</div>
				<div role="tabpanel" class="tab-pane" id="grafikCapaian">
					<div class="col-sm-12" id="containerChartData"></div>
				</div>
			</div>

		</div>
	</div>
</div>

<script type="text/javascript">
	var mInputIktRsDefault = (function() {

		function init_date() {
			$('.datetimepickerMY').datetimepicker({
				format: 'MM-YYYY',
				language: 'en-EN',
				keepOpen: true,
				pickTime: false,
				viewMode: "months", 
	    		minViewMode: "months",
				endDate: new Date()
			});

			$('.inputmaskMY').inputmask({mask: 'm-y'});
		}
		
		function initform(){
			$('#id_trans_ikt_rs').val('');
			if($('#bulan_ikt').val() != 'tahunan'){
				$('#bulan_ikt').val('');
			}
			$('#nilai_ikt').val('');
			disableForm('#frm_input_ikt_rs_default');
			$('#btnTambahInputIktRsDefault').prop('disabled', false);
			$('#btnUbahInputIktRsDefault').prop('disabled', true);
			$('#btnSimpanInputIktRsDefault').prop('disabled', true);
			$('#btnBatalInputIktRsDefault').prop('disabled', true);
		}

		function initBtnTambah() {
			initform();
			$('#bulan_ikt').val('<?php echo date('m-Y'); ?>');
			enableForm('#frm_input_ikt_rs_default');
			$('#btnTambahInputIktRsDefault').prop('disabled', true);
			$('#btnSimpanInputIktRsDefault').prop('disabled', false);
			$('#btnBatalInputIktRsDefault').prop('disabled', false);
		}

		function enableForm(container, notSelector) {
			$(container).find('input, select, textarea').not(notSelector).each(function (i, val) {
				$(this).prop('disabled', false);
			});
		}

		function disableForm(container) {
			$(container).find('input, select, textarea').each(function (i, val) {
				$(this).prop('disabled', true);
			});
		}

		function simpan() {
			var tahun = $('a.active_nav_year').data('year');
			var form = $('#frm_input_ikt_rs_default')[0];
			var data = new FormData(form);
			data.append("tahun", tahun);

			var status_ambil_data = $('#hidden_status_ambil_data').val();
			if(status_ambil_data == '1'){
				var nilai_ikt = $('p#pNilai').text();
				data.append("nilai_ikt", nilai_ikt);
			}
			
			$.ajax({
				url: '<?php echo site_url('main/input_ikt_rs/simpanInputIktRsDefault'); ?>',
				type: 'post',
				dataType: 'json',
				data: data,
				enctype: 'multipart/form-data',
				processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
				contentType: false,
				async: false,
				//cache: false,		
				beforeSend: function () {
				   $('#template-body').addClass('panel-loading');
				},
				success: function(response){
					if(response.status){
						$tableInstance.clear().rows.add(response.data).draw();
						initform();
						$('ul#tabInfoInputIktRs li a[href="#kamusIndikator"]').click();
						loadLine();
					}						
					bootbox.alert(response.msg);
					
				},
				error: function (jqXHR) {
				    if (jqXHR.responseText.indexOf("submitLogin") > 0) {
						bootbox.alert("Sesi Anda telah habis. Silakan login kembali.", function () {
					    window.location.href = '<?php echo site_url('info/login'); ?>';
					});
				    } else {
						bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
				    }
				},
				complete: function (jqXHR) {
				    $('#template-body').removeClass('panel-loading');
				}
			});
		}

		var $tableInstance = null;
		var initTable = function () {
		    $tableInstance = $('#tblInputIktRsDefault').DataTable({
			scrollY: "460px",
			scrollX: true,
			bSort:false,
			scrollCollapse: true,
			paging: false,
			dom: 't',
			ajax: {
			    url: '<?php echo site_url('main/input_ikt_rs/loadDTTransIkt'); ?>',
			    type: 'post',
			    dataType: 'json',
			    data: {
			    	id_mst_ikt_rs : $('#id_mst_ikt_rs').val(),
			    	tahun: $('a.active_nav_year').data('year')
			    },
			    error: function (jqXHR, textStatus, errorThrown) {

			    }
			},
			columns: [
				{data: "BULAN_TEXT_TERKATEGORI", title: "BULAN"},
				{data: "NILAI", title: "NILAI"},
				{data: "TGL_INPUT", title: "TGL INPUT"},
				{data: "CATATAN_VERIF", title: "CATATAN VERIF"},
				{
					data: null,
					title: 'FILE KKP',
					className: 'nowrap tdViewKKP',
					render: function (data, type, full, meta) {
					    var buttons = '';
					    var disabled = 'disabled';
					    if(data.FILE_KKP != '' && data.FILE_KKP != null && data.FILE_KKP != 'undefined'){
					    	disabled = '';
					    }
					    buttons = '<button type="button" class="btn btn-success btn-sm" onClick="mInputIktRsDefault.lihatKKP(this)" data-trans-id="' + data.ID + '" '+disabled+'><span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span></button>';
					    return buttons;
					}
				},
				{
					data: null,
					title: 'STATUS VERIF',
					className: 'nowrap',
					render: function (data, type, full, meta) {
					    var buttons = '';
					    if(data.STATUS_VERIF == '1'){
					    	buttons += '<span class="label label-success">TERVERIF</span>';				    	
					    }
					    else if(data.STATUS_VERIF == '2'){
					    	buttons += '<span class="label label-danger">DITOLAK</span>';		
					    }
					    else{
					   		buttons += '<span class="label label-warning">BELUM VERIF</span>';		
					    }
					    return buttons;
					}
				},
			 //    {
				// data: null,
				// title: '',
				// className: 'nowrap',
				// render: function (data, type, full, meta) {
				//     var buttons = '';
				//     buttons += '<button type="button" class="btn btn-warning btn-sm editTransIktRsDefault" data-trans-id="' + data.ID + '"><span class="glyphicon glyphicon-edit" aria-hidden="true"></i> Edit</button>';
				//     return buttons;
				// },
				// orderable: false
			 //    }
			],
			// responsive: {
			//     details: {
			// 		display: $.fn.dataTable.Responsive.display.childRowImmediate,
			// 			//type: ''
			//     }
			// },
			rowCallback: function (row, data) {
			    $(row).attr('id', data.ID);
			}
		    });
		};
		initTable();

		function setBar(data_series, kategori, title) {
		    Highcharts.chart('chartData', {
		        chart: {
		            type: 'column',
		            height: '500',
		            events: {
				      load: function() {
				        var axis = this.xAxis[0] 
				        var ticks = axis.ticks
				        var points = this.series[0].points
				        var tooltip = this.tooltip

				        points.forEach(function(point, i) {
				          
				        })
				      }
				    }
		        },
		        title: {
		            text: title
		        },
		        subtitle: {
		            text: ''
		        },
		        xAxis: {
		            categories: kategori,
		            title: {
		                text: null
		            }
		        },
		        yAxis: {
		            min: 0,
		            title: {
		                text: 'Nilai',
		                align: 'high'
		            },
		            labels: {
		                overflow: 'justify'
		            }
		        },
		        tooltip: {
		            formatter: function() {
		                    var s = '<span style="font-size:10px; align: center;"><b>'+this.x+'</b></span><table>',
		                        sum = 0;
		                    
		                    var count = $(this.points).length;

		                    $.each(this.points, function(i, point) {
		                        yFmtd = number_unit(point.y);
		                        s += '<tr><td style="color:'+point.series.color+';padding:0">'+point.series.name+' : </td>'+
		                '<td style="padding:0">'+yFmtd+'</td></tr>';
		                        sum += point.y;
		                        // if (i+1 === count) {
		                        //     s += '<br/>Total : '+number_unit(sum)+'</table>';
		                        // }
		                    });
		                    
		                    
		                    
		                    return s;
		            },
		            shared: true,
		            useHTML: true
		        },
		        plotOptions: {
		            column: {
						dataLabels: {
	                        enabled: true
	                    }
		                //pointPadding: 0.9,
		                //borderWidth: 0
		                //stacking: 'normal',
		            },
		            // series: {
		            //     pointWidth: 5,
		            //     groupPadding: 3,
		            // },
		            bar: {
		                dataLabels: {
		                    enabled: true,
		                    // formatter: function() {
		                    //  console.log(this.point);
		                    //  var s= points.y+'('+points.percentage+':'+.1f+' %)';
		              //               var s = '<span style="font-size:10px; align: center;"><b>'+this.x+'</b></span><table>',
		              //                   sum = 0;
		                            
		              //               var count = $(this.points).length;

		              //               $.each(this.points, function(i, point) {
		              //                   yFmtd = number_unit(point.y);
		              //                   s += '<tr><td style="color:'+point.series.color+';padding:0">'+point.series.name+' : </td>'+
		              //           '<td style="padding:0">'+yFmtd+'</td></tr>';
		              //                   sum += point.y;
		              //                   if (i+1 === count) {
		                    //              s += '<br/>Total : '+number_unit(sum)+'</table>';
		                    //          }
		              //               });
		                            
		                            
		                            
		              //               return '';
		              //       },
		                },
		            }
		        },
		        // legend: {
		        //     layout: 'horizontal',
		     //        align: 'center',
		     //        verticalAlign: 'bottom'
		        // },
		        credits: {
		            enabled: false
		        },
		        series: data_series
		    });
		}

		function loadBar() {
			$.ajax({
				url: '<?php echo site_url('main/input_ikt_rs/loadDataHcIktByMstIkt'); ?>',
				type: 'post',
				dataType: 'json',
				data: {
					id_mst_ikt_rs : $('#id_mst_ikt_rs').val(),
					tahun: $('a.active_nav_year').data('year')
				},	
				beforeSend: function () {
				   $('#containerChartData').addClass('panel-loading');
				},
				success: function(response){
					setBar(response.data_series, response.categories, response.title);
					if(response.msg != ''){
						bootbox.alert(response.msg);
					}					
				},
				error: function (jqXHR) {
				    if (jqXHR.responseText.indexOf("submitLogin") > 0) {
						bootbox.alert("Sesi Anda telah habis. Silakan login kembali.", function () {
					    window.location.href = '<?php echo site_url('info/login'); ?>';
					});
				    } else {
						bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
				    }
				},
				complete: function (jqXHR) {
				    $('#containerChartData').removeClass('panel-loading');
				}
			});
			
		}

		function setLine(data_series, categories, title, subtitle = '') {

				Highcharts.chart('containerChartData', {
			    chart: {
			        zoomType: 'xy'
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
			    		pointWidth: 10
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
				url: '<?php echo site_url('main/input_ikt_rs/loadDataHcLineIktByMstIkt'); ?>',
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
						bootbox.alert(response.msg);
					}					
				},
				error: function (jqXHR) {
				    if (jqXHR.responseText.indexOf("submitLogin") > 0) {
						bootbox.alert("Sesi Anda telah habis. Silakan login kembali.", function () {
					    window.location.href = '<?php echo site_url('info/login'); ?>';
					});
				    } else {
						bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
				    }
				},
				complete: function (jqXHR) {
				    $('#containerChartData').removeClass('panel-loading');
				}
			});
			
		}

		function number_unit(x) {
			x.toString();
			x = String(x);
			xlen = x.length;
			final = 0;
			if(xlen == 4){
				final = substr_replace(x, '.', 1, 0);
			}
			if(xlen < 4){
				final = x;
			}
			if(xlen > 4){
				xfloor = Math.floor(xlen/3);
				if((xlen%3) == 0){
					xfloor -= 1;
				}
				final = x;
				for (var i = 1; i <= xfloor ; i++) {
					final = substr_replace(final, '.', -(i*3)-(i-1), 0);
				}
			}
			return final;
		}

		function substr_replace (str, replace, start, length) {
			if (start < 0) {
			start = start + str.length
			}
			length = length !== undefined ? length : str.length
			if (length < 0) {
			length = length + str.length - start
			}

			return [
			str.slice(0, start),
			replace.substr(0, length),
			replace.slice(length),
			str.slice(start + length)
			].join('')
		}

		function lihatKKP(elem) {
			var data = mInputIktRsDefault.dataTable.row( $(elem).parents('tr') ).data();
			
			$('#imgKKPView').empty();
			var iframe = '<iframe src="<?php echo site_url('main/input_ikt_rs/viewFileKKP'); ?>/' + data.ID + '" frameborder="0" width="100%" height="500px"></iframe>';
			$('#imgKKPView').html(iframe);

			$('#mdlViewFileKKP').modal('show');
		}

		function getNilaiByProsesStatusAmbilData(data) {
			$.ajax({
				url: '<?php echo site_url('main/input_ikt_rs/getNilaiByProsesStatusAmbilData') ?>',
				type: 'post',
				dataType: 'json',
				data: {
					tahun : data['tahun'],
					bulan_ikt : data['bulan_ikt'],
					id_mst_ikt : data['id_mst_ikt']
				},
				//processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
				//contentType: false,
				cache: false,
				beforeSend: function (jqXHR) {
					$('#template-body').addClass('panel-loading');
				},
				success: function(response) {
					if(response.status){
						var status_ambil_data= $('#hidden_status_ambil_data').val();
						if(status_ambil_data == '1'){
							$("p#pNilai").text(response.nilai);
						}
						else{
							$('#nilai_ikt').val(response.nilai);
						}
					}
					else{
						bootbox.alert(response.msg);
					}
					$('#template-body').removeClass('panel-loading');
				},
				error: function (jqXHR) {
					bootbox.alert('');
				},
				complete: function (jqXHR) {
					$('#template-body').removeClass('panel-loading');
				}
			});
		}

		function reloadIframeKamusIndikator() {
			var iframe = document.getElementById('iframeKamusIndikator');
				iframe.src = iframe.src;
		}

		function loadNilai(elem){
			var data_lokal= [];
			data_lokal['tahun'] = $('a.active_nav_year').data('year');
			data_lokal['bulan_ikt'] = $(elem).val();
			data_lokal['id_mst_ikt'] = $('#id_mst_ikt_rs').val();
			data_lokal['waktu_pelaporan'] = $('#hidden_waktu_pelaporan').val();
			getNilaiByProsesStatusAmbilData(data_lokal);
		}

		var _static = {
		    dataTable: $tableInstance,
		    init_date: init_date,
		    initform: initform,
		    initBtnTambah: initBtnTambah,
		    enableForm: enableForm,
		    disableForm:disableForm,
		    simpan: simpan,
		    setBar: setBar,
		    loadBar: loadBar,
		    setLine: setLine,
			loadLine: loadLine,
		    number_unit: number_unit,
		    lihatKKP: lihatKKP,
			getNilaiByProsesStatusAmbilData: getNilaiByProsesStatusAmbilData,
			reloadIframeKamusIndikator : reloadIframeKamusIndikator,
			loadNilai : loadNilai
		};

		return _static;
	})();
	$(document).ready(function(){
		<?php
		if($waktu_pelaporan['WAKTU_PELAPORAN_KODE'] == '4'){
		?>
			mInputIktRsDefault.init_date();	
		<?php
		}
		?>

		mInputIktRsDefault.initform();
		mInputIktRsDefault.dataTable.columns.adjust();
		$('#btnTambahInputIktRsDefault').on('click', function(e) {
			e.preventDefault();
			mInputIktRsDefault.initBtnTambah();
			mInputIktRsDefault.init_date();
		});
		$('#btnSimpanInputIktRsDefault').on('click', function(e) {
			e.preventDefault();
			mInputIktRsDefault.simpan();
			mInputIktRsDefault.loadLine();
		});
		$('#btnBatalInputIktRsDefault').on('click', function(e) {
			mInputIktRsDefault.initform();
		});
		
		$('#tblInputIktRsDefault tbody').on('click', 'tr td', function (e) {
			mInputIktRsDefault.disableForm('#frm_input_ikt_rs_default');
			$('#btnUbahInputIktRsDefault').prop('disabled', true);
			var data = mInputIktRsDefault.dataTable.row( $(this).parents('tr') ).data();
			var isViewKKP =  $(this).hasClass('tdViewKKP');
			var status_ambil_data = $('#hidden_status_ambil_data').val();
			if(data.STATUS_VERIF != '1'){
				$('#id_trans_ikt_rs').val(data.ID);
				$('#bulan_ikt').val(data.BULAN);
				if(data.WAKTU_PELAPORAN == '1'){
					$('#bulan_ikt').val('tahunan');
				}
				else if(data.WAKTU_PELAPORAN == '2'){
					if(data.BULAN_TEXT_TERKATEGORI == 'SEMESTER 1'){
						$('#bulan_ikt').val('semester1');
					}
					else if(data.BULAN_TEXT_TERKATEGORI == 'SEMESTER 2'){
						$('#bulan_ikt').val('semester2');
					}
				}
				else if(data.WAKTU_PELAPORAN == '3'){
					if(data.BULAN_TEXT_TERKATEGORI == 'TRIWULAN 1'){
						$('#bulan_ikt').val('triwulan1');
					}
					else if(data.BULAN_TEXT_TERKATEGORI == 'TRIWULAN 2'){
						$('#bulan_ikt').val('triwulan2');
					}
					else if(data.BULAN_TEXT_TERKATEGORI == 'TRIWULAN 3'){
						$('#bulan_ikt').val('triwulan3');
					}
					else if(data.BULAN_TEXT_TERKATEGORI == 'TRIWULAN 4'){
						$('#bulan_ikt').val('triwulan4');
					}
				}
				else if(data.WAKTU_PELAPORAN == '4'){
					$('#bulan_ikt').val(data.BULAN);
				}
				if(status_ambil_data == '1'){
					$('p#pNilai').text(data.NILAI);
				}
				else{
					$('#nilai_ikt').val(data.NILAI);
				}
				$('#btnTambahInputIktRsDefault').prop('disabled', false);
				$('#btnUbahInputIktRsDefault').prop('disabled', false);
				$('#btnSimpanInputIktRsDefault').prop('disabled', true);
				$('#btnBatalInputIktRsDefault').prop('disabled', true);
			}
			else{
				if(!isViewKKP){
					bootbox.alert('Nilai IKT yang sudah terverif tidak bisa di ubah.');
				}
			}
		});
		$('#btnUbahInputIktRsDefault').on('click', function(e) {
			e.preventDefault();
			$('#btnUbahInputIktRsDefault').prop('disabled', true);
			$('#btnSimpanInputIktRsDefault').prop('disabled', false);
			$('#btnBatalInputIktRsDefault').prop('disabled', false);
			mInputIktRsDefault.enableForm('#frm_input_ikt_rs_default');
			mInputIktRsDefault.init_date();
		});
		$('#btnLoadBarHcTriWulan').on('click', function(event) {
			mInputIktRsDefault.loadBar('triWulan');
		});
		$('#btnLoadBarHcSemester').on('click', function(event) {
			mInputIktRsDefault.loadBar('semester');
		});
		mInputIktRsDefault.loadLine();
		<?php
		
		if(($status_ambil_data['STATUS_AMBIL_DATA'] == '1' || $status_ambil_data['STATUS_AMBIL_DATA'] == '2') ){
			if($waktu_pelaporan['WAKTU_PELAPORAN_KODE'] == '4'){
		?>
				$('#bulan_ikt').on('dp.change', function (e) {
					e.preventDefault();
					mInputIktRsDefault.loadNilai(this);
				});
		<?php
			}
			else{
		?>
				$('#bulan_ikt').on('change', function (e) {
					e.preventDefault();
					mInputIktRsDefault.loadNilai(this);
				});
		<?php		
			}
		}
		?>

		$('ul#tabInfoInputIktRs a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
			//e.target // newly activated tab
			//e.relatedTarget // previous active tab
			var id = $(this).attr('id');
			if(id == 'kamusIndikator'){
				mInputIktRsDefault.reloadIframeKamusIndikator
			}
			if(id == 'grafikCapaian'){
				mInputIktRsDefault.loadLine();
			}
		});
	});
</script>

