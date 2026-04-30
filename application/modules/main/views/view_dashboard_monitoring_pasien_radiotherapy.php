<style>
	.container{
		width: 100%;
		height: 100%;
	}
	.sidebar{
		height:100%;
		position: fixed;
	}
	.queue{
		border: 2px solid #000000;
		/* background-color: #000000; */

	}
	table{
		font-weight: bold;

	}
	.table th, .table td{
		border-top: 1px solid #88B04B;
		cursor: pointer;
	}
	h5{
		font-size: 14px;
	}
	#header_menu{
		background-color: #88B04B;
		color: #FFFFFF;
		font-size: 18px;
		border: 1px solid #000000;
		text-align: center;
	}

	.title_queue{
		color: rgb(243, 156, 18);
	}
	.enrolled-patients{
		/* background-color: #dd4b39; */
		font-weight: bold;
		font-size: 30px;
		color: #FFFFFF;
		/* height: 85px; */
		/* border: 1px solid #000; */
	}
	.enrolled-patients-loading-time{
		background-color: #dd4b39;
		font-weight: bold;
		font-size: 12px;
		color: #FFFFFF;
		height: 50px;
		border: 1px solid #000;
	}
	.underserved-patients{
		background-color: #88B04B;
		font-weight: bold;
		font-size: 60px;
		color: #FFFFFF;
		/* height: 100px; */
		border: 1px solid #000;
	}
	.underserved-patients_bar{
		height: 20px;
	}
	#content-status img {
		-webkit-filter : hue-rotate(509deg);
		filter : hue-rotate(509deg);
	}
	.number_pasien{
		/* margin-top: 25px; */
		padding-right: 10px;
	}
	.number_pasien_jam{
		/* margin-top: 10px; */
		padding-right: 10px;
	}

	.div_center_text_title{
		/* min-height: 30px;
		display: inline-flex;
		align-items: center; */

		line-height: 30px;
        border: 1px solid #000;
        display: inline-block;
        vertical-align: middle;
		background-color:white;
		font-weight: bold;
		font-size:20px
	}
	.div_center_text_conten{
		line-height: 50px;
        border: 1px solid #000;
        display: inline-block;
        vertical-align: middle;
		background-color:white;
	}
	.div_center_text_conten_v2{
		line-height: 45px;
        /* border: 1px solid #000; */
        display: inline-block;
        vertical-align: middle;
		background-color:white;
	}

	#jamDigital { font-family: 'Verdana', serif; font-size: 4vw; text-align: right; font-weight: bold; position: fixed; top: 40px; width: 100%; opacity: 0.8; right: 150px; }

	.div_span2{
		background-color: #556e9f;
		border: 1px solid #556e9f; 
	}
	.div_span2_border{
		border: 1px solid #556e9f;
	}
</style>
<br>

<!-- start contoh raw -->
<div class="container-fluid" id="data_monitoring">

</div>


<div class="modalContainer">
	<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
		<div class="spinner"></div>
		<div class="div-notif">
			<span id="loading-notif" class="label label-important">Mengupdate data ...</span>
		</div>
	</div>
</div>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.countdown360.js"></script> 
<script>
	var row_interval = 3000; // per seribu detik
	var reload_interval = 20000; // per seribu detik
	var reload_interval_at_end = 4000; // per seribu detik
	var reload_page_interval = 600000; // per seribu detik
	var enable_auto_reload = false;
	var servertime = <?php echo time(); ?>;
	var maxpage = 1;
	var maskHeight = $(document).height();
	var maskWidth = $('#header-table').width();
	var ydiff = rnum = 0;

	
	var date = '<?php echo date("d-m-Y"); ?>';
	var hg = 0;
	var xhr_data;

	$(document).ready(function () {
		$("#jamDigital").clock({"calendar":"false","format":"24","langSet":"simrs","timestamp":(servertime*1000)});

		setTimeout(scrollSmoothToBottom(0) , 1000);

		load_data();
		setInterval(function() {
			load_data()
		},
		60000);
	});

	function scrollSmoothToBottom (id) {
		hg = id + 100;
		var scrollingElement = (document.scrollingElement || document.body)
		$(scrollingElement).animate({
			scrollTop: hg
		}, 500);

		if((window.pageYOffset + $('body').outerHeight()) < $('#content-status').height()){
			setTimeout(function() { scrollSmoothToBottom(window.pageYOffset);}, row_interval);
		}else{
			setTimeout(function() { scrollSmoothToBottom(0);}, row_interval);
		}
	}

	function load_data() {
		xhr_data && xhr_data.abort();
		xhr_data = $.ajax({
			url : "<?php echo site_url('main/dashboard/load_monitoring_pasien_radiotherapy');?>",
			method : "POST",
			dataType : 'json',
			beforeSend: function() {
				
			}
		})
		.done(function(data) {
			var html = '';
			if(data.status){ 
				countAlat = data.data.length;
				var dataOnProcess = [];
				var dataNextProcess = [];
				var itemOnProcess = [];
				var itemNextProcess = [];
				var icoOnProcess = '';
				var icoNextProcess = '';
				var stringArray;
 
				$.each(data.data, function (index, item) {
					var conten_onprocess_color = 'progress-success';
					var conten_onprocess_color_black= 'width: 100%; padding: 20px;';
					var conten_onprocess_color_font = 'color:white;font-size: 35px;font-weight:bold';
					var conten_onprocess_waktu = '';
					var conten_onprocess_initial = '';
					var conten_onprocess_nama = '';
					var conten_onprocess_tiket = '';
					var conten_onprocess_bar = '';
					

					var conten_nextprocess_color = 'progress-warning';
					var conten_nextprocess_color_black = 'width: 100%; padding: 20px;';
					var conten_nextprocess_color_font = 'color:black;font-size: 35px;font-weight:bold';
					var conten_nextprocess_waktu = '';
					var conten_nextprocess_initial = '';
					var conten_nextprocess_nama = '';
					var conten_nextprocess_tiket = '';
					var conten_nextprocess_bar = '';
  

					if ((index+1) === 1) {
						html += '<div id="content-status4" class="row-fluid" style="float: left; margin: 0 auto; display: inline-block; text-align: center;  margin: 0 auto 10px;" >';
					}
					 
					var add_info_size = 45;
					var add_info_html = '';
					var add_info_html1 = '';
					var add_info_html_inbar = ''; 
					
					if(item.DETAIL != null){
						dataOnProcess = $.grep(item.DETAIL,function(n,i){
							return n.IS_PROSES_SINAR == 1;
						});
						dataNextProcess = $.grep(item.DETAIL,function(n,i){
							return n.IS_NEXT_PROSES == 1;
						});

						if(dataOnProcess) itemOnProcess = dataOnProcess[0];
						if(dataNextProcess) itemNextProcess = dataNextProcess[0]; 

						if(itemOnProcess){						
							if(dataOnProcess.MPAS_GENDER == 'P'){
								icoOnProcess = 'Patient_Female_icon-icons.com_75052.ico';
							}else{
								icoOnProcess = 'Patient_Male_icon-icons.com_75053.ico';
							} 

							str   = itemOnProcess.MPAS_NAMA.toUpperCase();
							stringArray = str.split(/(\s+)/);
							conten_onprocess_initial = '';
							$.each(stringArray, function (index2, value2) {
								if(typeof value2 != 'undefined' && value2 && index2 >= 3){
									if(value2 != ' '){
										conten_onprocess_initial += value2.substr(0, 1);
									}
								}
							});

							conten_onprocess_bar = "bar"; 
							conten_onprocess_initial = stringArray[0] + " " + (stringArray[2]?stringArray[2]:"") + " " + conten_onprocess_initial;
							conten_onprocess_nama = itemOnProcess.MPAS_NAMA;
							conten_onprocess_tiket = itemOnProcess.NOMOR_TICKET; 
						}
						
						if(itemNextProcess){
							if(dataNextProcess.MPAS_GENDER == 'P'){
								icoNextProcess = 'Patient_Female_icNext-icNexts.com_75052.ico';
							}else{
								icoNextProcess = 'Patient_Male_icNext-icNexts.com_75053.ico';
							}
						
							str   = itemNextProcess.MPAS_NAMA.toUpperCase();
							stringArray = str.split(/(\s+)/);
							conten_nextprocess_initial = '';
							$.each(stringArray, function (index2, value2) {
								if(typeof value2 != 'undefined' && value2 && index2 >= 3){
									if(value2 != ' '){
										conten_nextprocess_initial += value2.substr(0, 1);
									}
								}
							});

							conten_nextprocess_bar = "bar";
							conten_nextprocess_initial = stringArray[0] + " " + (stringArray[2]?stringArray[2]:"") + " " + conten_nextprocess_initial;
							conten_nextprocess_nama = itemNextProcess.MPAS_NAMA;
							conten_nextprocess_tiket = itemNextProcess.NOMOR_TICKET;
						}
					}
					
					html+= '<div class="span4 queue div_span2">';
					html+= '	<div class="row-fluid div_span2_border">';
					html+= '		<div class="span6 div_center_text_title div_span2_border">Sedang Proses</div>';
					html+= '		<div class="span6 div_center_text_title div_span2_border">Proses Berikutnya</div>';
					html+= '	</div>';
					html+= '	<div class="row-fluid">';
					html+= '		<div class="span6 div_span2_border">';
					html+= '			<div class="progress '+conten_onprocess_color+' " style="height: 200px;">';
					html+= '				<div class="'+ conten_onprocess_bar +' div_center_text_conten_v2" style="'+conten_onprocess_color_black+'">';
					html+= '					<p style="margin-top: 7px; '+conten_onprocess_color_font+'" title="'+ conten_onprocess_nama +'">'+ conten_onprocess_initial +'</p>';
					// // // html+= '					<p class="span4"><img width="80%;" src="<?php echo base_url()?>/assets/img/'+icoOnProcess+'"></p>';
					html+= '				</div>'; 

					html+= '			</div>';
					html+= '		</div>';
					html+= '		<div class="span6 div_span2_border">';
					html+= '			<div class="progress '+conten_nextprocess_color+' " style="height: 200px; ">';
					html+= '				<div class="'+ conten_nextprocess_bar +' div_center_text_conten_v2" style="'+conten_nextprocess_color_black+'">';
					html+= '					<p style="margin-top: 7px; '+conten_nextprocess_color_font+'" title="'+ conten_nextprocess_nama +'">'+ conten_nextprocess_initial +'</p>';
					// // // html+= '	 				<p class="span4"><img width="80%;" src="<?php echo base_url()?>/assets/img/'+icoNextProcess+'"></p>';
					html+= '				</div>';
					html+= '			</div>';
					html+= '		</div>';
					html+= '	</div>';
					html+= '	<div class="row-fluid underserved-patients_bar " style="margin-top: 2px; margin-bottom:7px">';
					
					html+= '		<div class="span12 enrolled-patients" style="min-height:1px">';
					html+= '			<div><h1>'+item.OBJ_ALAT_MEDIS.toUpperCase() +'</h1></div>';
					html+= '		</div>';
					html+= '	</div>';
					html+= '</div>';
					
					if ((((index+1) % 3) === 0 )&& ((index+1) !== 1)) {
						html += '</div><div id="content-status4" class="row-fluid" style="float: left; margin: 0 auto; display: inline-block; text-align: center;  margin: 20px auto 10px;" >';
					}else if(index === countAlat){
						html += '</div>';
					}
				});
				 
				$('#data_monitoring').html(html);
			}

			if (data.date != date) {
				location.reload();
			}
		})
		.fail(function(reason) {
			toastr.warning('Mohon maaf terjadi kesalahan, refresh halaman atau hubungi Administator');
		})
		.always(function() {
		});
	}

</script>	