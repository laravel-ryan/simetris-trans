<style>
	#slideContainer {
		min-height: 500px;
	}
	.item {
		padding: 10px 10px 10px 10px;
	}
	.main-table {
		margin: auto;
		width: 100%;
	}
	th {
		text-align: center !important;
		vertical-align: middle !important;
		font-size: 1.4em;
		color: #FFF;
		background-color: #333;
	}
	td {
		font-size: 1.4em;
		line-height: 1.1em !important;
		font-weight: bold;
	}
	td:nth-child(5),
	td:nth-child(6),
	td:nth-child(7) {
		text-align: center;
	}
	td:nth-child(4),
	td:nth-child(8),
	td:nth-child(9) {
		white-space: nowrap;
	}
	.even {
		background-color: #C5E8F8;
	}
	#jamDigital{
		font-family: 'Verdana', serif;
		font-size: 220px;
		text-align: center;
		font-weight: bold;
		position: fixed;
		top: 350px;
		width: 100%;
		opacity: 0.2;
	}
	.halaman{
		padding: 10px 0;
		font-size: 1.4em;
		font-style: italic;
		font-weight: bold;
	}

	.isian{
		padding: 3px !important;
		border-right: 1px solid #
	}

	.card-body .card {
		display: inline-block;
		padding: 1px 5px;
		/* font-size: 9.35px; */
		/* padding: 4px 12px; */
		/* margin-bottom: 0; */
		/* font-size: 11px; */
		/* line-height: 13px; */
		text-align: center;
		/* vertical-align: middle; */
		/* cursor: pointer; */
		/* color: #333333; */
		/* text-shadow: 0 1px 1px rgba(255, 255, 255, 0.75); */
		/* background-color: #f5f5f5; */
		/* background-image: -webkit-gradient(linear, 0 0, 0 100%, from(#ffffff), to(#e6e6e6)); */
		/* background-image: -webkit-linear-gradient(top, #ffffff, #e6e6e6); */
		/* background-image: linear-gradient(to bottom, #ffffff, #e6e6e6); */
		/* background-repeat: repeat-x; */

		/* background-image: -moz-linear-gradient(top, #ffffff, #e6e6e6);
		background-image: -o-linear-gradient(top, #ffffff, #e6e6e6); */

		filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#ffffffff', endColorstr='#ffe6e6e6', GradientType=0);
		/* border-color: #e6e6e6 #e6e6e6 #bfbfbf; */
		/* border-color: rgba(0, 0, 0, 0.1) rgba(0, 0, 0, 0.1) rgba(0, 0, 0, 0.25); */
		filter: progid:DXImageTransform.Microsoft.gradient(enabled = false);
		/* border: 1px solid #cccccc; */
		/* border-bottom-color: #b3b3b3; */
		/* -webkit-border-radius: 4px; */
		-moz-border-radius: 4px;
		/* border-radius: 4px; */
		/* -webkit-box-shadow: inset 0 1px 0 rgba(255, 255, 255, .2), 0 1px 2px rgba(0, 0, 0, .05); */
		-moz-box-shadow: inset 0 1px 0 rgba(255, 255, 255, .2), 0 1px 2px rgba(0, 0, 0, .05);
		/* box-shadow: inset 0 1px 0 rgba(255, 255, 255, .2), 0 1px 2px rgba(0, 0, 0, .05); */
	}

	.card-header{
		color: #006600 !important;
		font-weight: 900 !important;
	}
	
	.text-legend{
		padding:5px;
		color:white;
	}

	#jamDigitalOnHeader{
		font-size: 2vw !important;
	}

	.main-row:after {
		content: "";
		display: table;
		clear: both;
	}

</style> 

<span class='fa fa-gear' style='color:white;font-size:20px;height:17px !important;position:absolute;top:70px;right:60px;cursor:pointer' data-toggle="modal" data-target="#modalSetting"></span>
<div id="slideContainer" class=""> 
	<div id="slideContainerInner" class="" style="width: 100%; height: 88vh; overflow-y: scroll;">
	</div>
</div>

<div id="templateContainer" class="hide">
	<div id="item_slider_0" class="item" data-tipe="item_slider" data-interval="20000"> 
		<table class=""> 
			<tr class="to-filled"> 
			</tr>
		</table>
	</div>
</div>

<div class="modal fade" id="modalSetting" data-backdrop='static' tabindex="-1" role="dialog"
    aria-labelledby="modalSetting">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="">Pengaturan</h4>
            </div>
            <div class="modal-body">
 
				<div class="border border-1">
					<label for="settingJumlahKolom" class="form-label hide" style="margin-top:10px">Jumlah Kolom <b class="info-number"></b> px</label>
					<input type="range" class="form-range hide" min="1" max="20" id="settingJumlahKolom" style="width:100%" value="7"/>

					<label for="settingTindakan" class="form-label" >Tindakan <b class="info-number"></b></label>
					<select id="settingTindakan">
						<option value="all">--Semua--</option>
						<option value="ct">CT</option>
						<option value="sinar">Sinar</option>
					</select>

					<label for="settingAlat" class="form-label" style="margin-top:10px">Alat <b class="info-number"></b></label>
					<select  class="form-control" id="settingAlat"></select>
									
					<!-- <table width="100%" style="">
						<tr>
							<td style="width:85%;font-size:12px !important;font-weight:Normal !important">
								<select  class="form-control" id="settingAlat"></select>
							</td>
							<td style="width:15%;font-size:12px !important;font-weight:Normal !important">
								<span class="btn btn-success" onclick="loadItemSlider()" style="height: 20px;width: 50px;padding:5px">Terapkan</span>
							</td> 
					</table> -->
				</div>
				<hr>
				<div class="border border-1">
					<label for="settingImgWidth" class="form-label" style="margin-top:10px">Lebar Gambar <b class="info-number"></b> %</label>
					<input type="range" class="form-range" min="1" max="100" id="settingImgWidth" style="width:100%" value="90"/>

					<label for="settingFontSizeTiket" class="form-label" style="margin-top:10px">Font-Size Tiket <b class="info-number"></b> px</label>
					<input type="range" class="form-range" min="0" max="100" id="settingFontSizeTiket" style="width:100%" value="32"/>
					
					<label for="settingFontSizeNoRm" class="form-label" style="margin-top:10px">Font-Size NO-RM <b class="info-number"></b> px</label>
					<input type="range" class="form-range" min="0" max="100" id="settingFontSizeNoRm" style="width:100%" value="17"/>

					<label for="settingTinggiBalok" class="form-label" style="margin-top:10px">Tinggi Balok <b class="info-number"></b> px</label>
					<input type="range" class="form-range" min="0" max="100" id="settingTinggiBalok" style="width:100%" value="64"/>
					
					<label for="settingLebarBalok" class="form-label" style="margin-top:10px">Lebar Balok <b class="info-number"></b> px</label>
					<input type="range" class="form-range" min="0" max="500" id="settingLebarBalok" style="width:100%" value="168"/>
					
					<label for="settingMarginBalok" class="form-label" style="margin-top:10px">Margin Balok <b class="info-number"></b> px</label>
					<input type="range" class="form-range" min="0" max="30" id="settingMarginBalok" style="width:100%" value="3"/>

					<label for="settingJeda" class="form-label" style="margin-top:10px">Jeda <b class="info-number"></b> Detik</label>
					<input type="range" class="form-range" min="0" max="60" id="settingJeda" style="width:100%" value="60000"/>
				</div>
            </div>
            <div class="modal-footer">
				<button type="button" class="btn btn-primary"  onclick="location.reload();">Reload</button>
				<button type="button" class="btn btn-default" onclick="resetParamSetting({isReload:false});">Reset</button>
                <button type="button" class="btn btn-succes" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<link href="<?php echo base_url() ?>assets/css/select2-403.min.css" rel="stylesheet">
<link href="<?php echo base_url() ?>assets/css/select2-403-bootstrap3.css" rel="stylesheet">
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/select2-403.full.min.js"></script>
<script>
 
	var reload_interval = 20000; // per seribu detik
	var reload_page_interval = 600000; // per seribu detik
	var enable_auto_reload = false;
	var servertime = <?php echo time(); ?>;
	var queryString = window.location.search;
	var urlParams = new URLSearchParams(queryString);
	var alatDefault = "<?php echo RADIOTHERAPY_ALAT_SINAR_CT_DEFAULT; ?>";
	alatDefault = alatDefault.replaceAll("'","");
	alatDefault = alatDefault.split(",");
	self.isFirstLoad = true;

	var tindakanList = {
		"all" : "<?php echo RADIOTHERAPY_ALL_WITHOUT_BRACHY; ?>",
		"ct" : "<?php echo RADIOTHERAPY_CT; ?>",
		"sinar" : "<?php echo RADIOTHERAPY_SINAR; ?>"
	}
	 
	$(document).ready(function() {		

		var legendText = `<div class='span12' style='margin-left:10px;position:relative;bottom:20px;width:100% !important'>      
				<div style='width:100%'>           
					<card><span class='text-legend' style='background-color:#b3b3b3;margin-left:5px'>Belum Datang</span></card>
					<card><span class='text-legend' style='background-color:#80bfff;margin-left:5px'>Datang</span></card>
					<card><span class='text-legend' style='background-color:#009933;margin-left:5px'>Proses Sinar</span></card>
					<card><span class='text-legend' style='background-color:#b3b300;margin-left:5px'>Antrian Berikutnya</span></card>
					<card><span class='text-legend' style='background-color:#1a75ff;margin-left:5px'>Selesai Sinar</span></card>
					<card><span class='text-legend' style='background-color:#ff8080;margin-left:5px'>Batal</span></card>            
				</div>
			</div>`;

		$("#jumbotron").append(legendText);
		
		
		$(document).on('change', '#settingJumlahKolom', function() {
			if(!self.isFirstLoad) updateItemSlider();
		});

		$(document).on('change', '[type=range]', function() {
			var id = $(this).attr("id");
			var value =  $(this).val();
			var targetElm = $(`[for=${id}]`).find(".info-number");
			$(targetElm).text(`${value}`);
			
			// if(!self.isFirstLoad) updateCardStyle();
			if(!self.isFirstLoad && id!="settingJumlahKolom") updateCardStyle();
		});

		$(document).on('change', '#settingTindakan', function() {
			var id = $(this).attr("id");
			var value =  $(this).val();
			if(!value) return;

			var tindakan = tindakanList[value];

			tindakan = tindakan.replaceAll("'", "");
			
			$.ajax({
				url: "<?php echo site_url('main/dashboard/getAlat'); ?>" ,
				type: 'post',
				dataType: 'json',
				data: {alat:tindakan.split(",")},
				beforeSend: function() {
					// $("#settingAlat").empty();
					// $("#settingAlat").val("").select2({data:null});
				},
				success: function(response) {
					if (response.status == 1) {
						$("#settingAlat").select2(
								{
									multiple: true,
									data: response.data,
									width: "100%",
									allowClear: true,
								}
							);
						
						var alat = response.data.map(item => parseInt(item.id));
						if(getParamSetting().alat){
							alat = getParamSetting().alat;
						}
						$("#settingAlat").val(alat).change();	
						updateItemSlider();	
						updateCardStyle();
						loadItemSlider();					

					} else {
						showToast('error',"Data tidak ditemukan"); 
					}
				},
				complete: function() { 
				}
			}); // end of ajax
 
		});

		$(document).on('change', '#settingAlat', function() {			
			// // loadItemSlider(); 
			updateCardStyle();
		});

		$('#settingTindakan').select2({
			minimumResultsForSearch: -1
		});		 
		
        var paramSetting = localStorage.getItem('paramSetting');
		
		resetParamSetting({paramSetting: JSON.parse(paramSetting), isReload:false});

		self.isFirstLoad = false;
	});

	var maskHeight = $(document).height();
	var maskWidth = $('#header-table').width();

	function setValueSelect2(element, id, text) {
		var isThere = $(element).find("option[value='" + id + "']").length > 0;
		if (!isThere)
			$(element).append("<option value='" + id + "'>" + text + "</option>");

		$(element).val(id).change();
	}

	function getParamSetting(){
        var paramSetting = localStorage.getItem('paramSetting');
		paramSetting = JSON.parse(paramSetting);
		return paramSetting;
	}

	function resetParamSetting(param){     
		var paramSetting = {};
		
		self.lengthTotal;
 
		if(!param.paramSetting){
			
			paramSetting.tindakan = "all";
			paramSetting.alat = alatDefault;
			paramSetting.imgWidth = 90; 
			paramSetting.marginBalok = 2;
			paramSetting.fontSizeTiket = 21;
			paramSetting.fontSizeNoRm = 18;
			paramSetting.height = 50;
			paramSetting.width = 295;
			paramSetting.settingJeda = 60;
		}else{
			paramSetting = param.paramSetting;
			paramSetting.jeda = paramSetting.jeda ?? 60;
		}

		// Menyimpan data ke Local Storage
		localStorage.setItem('paramSetting', JSON.stringify(paramSetting));
		
		$("#settingTindakan").val(paramSetting.tindakan).change();
		updateParamSetting();
		
		setInterval(() => {				
			updateItemSlider();	
			updateCardStyle();
			loadItemSlider();					
		}, parseInt(paramSetting.jeda) * 1000);

		

		if(param.isReload == true) location.reload();
	}

	function updateParamSetting(){
        var paramSetting = localStorage.getItem('paramSetting');
		paramSetting = JSON.parse(paramSetting);
		
		$("#settingTindakan").val(paramSetting.tindakan);
		if(!self.isFirstLoad) $("#settingAlat").val(paramSetting.alat).change();
		$("#settingImgWidth").val(paramSetting.imgWidth); 
		$("#settingMarginBalok").val(paramSetting.marginBalok);
		$("#settingFontSizeTiket").val(paramSetting.fontSizeTiket);
		$("#settingFontSizeNoRm").val(paramSetting.fontSizeNoRm);
		$("#settingTinggiBalok").val(paramSetting.height);
		$("#settingLebarBalok").val(paramSetting.width);
		$("#settingJeda").val(paramSetting.settingJeda);
		return paramSetting;
	}
	
	function updateCardStyle(){
		var tindakan = $("#settingTindakan").val();
		var alat = $("#settingAlat").val();
		var imgWidth = $("#settingImgWidth").val(); 
		var marginBalok =  $("#settingMarginBalok").val();
		var fontSizeTiket = $("#settingFontSizeTiket").val();
		var fontSizeNoRm = $("#settingFontSizeNoRm").val();
		var height = $("#settingTinggiBalok").val();
		var width = $("#settingLebarBalok").val();
		var settingJeda = $("#settingJeda").val();

		$("#slideContainerInner").find(".card-body img").css({"width": `${imgWidth}px`});
		$("#slideContainerInner").find(".card-body .card").css({"height": height, "width": `${width}px`});
		$("#slideContainerInner").find(".card-body div.nomor-tiket").css({"font-size": fontSizeTiket + "px", "padding": `${fontSizeTiket/3}px`});
		$("#slideContainerInner").find(".card-body div.nama-norm").css({"font-size": fontSizeNoRm + "px", "padding-top": `${fontSizeNoRm-(fontSizeNoRm/1.5)}px`});
		$("#slideContainerInner").find(".card-body .card").css({"margin": `${marginBalok}px`});		

		paramSetting = {};
		paramSetting.tindakan = tindakan;
		paramSetting.alat = alat;
		paramSetting.imgWidth = imgWidth; 
		paramSetting.marginBalok = marginBalok;
		paramSetting.fontSizeTiket = fontSizeTiket;
		paramSetting.fontSizeNoRm = fontSizeNoRm;
		paramSetting.height = height;
		paramSetting.width = width;
		paramSetting.settingJeda = settingJeda;

		// Menyimpan data ke Local Storage
		localStorage.setItem('paramSetting', JSON.stringify(paramSetting));	
		return paramSetting;
	}	 

	function updateItemSlider() {
		var data = self.mainData;
		if(!data) return;

		var dataLength = data.length; 

		var itemSliderShowNumber = 1;
		var itemSliderHideNumber = 0;
		var container = $('#slideContainerInner');
		container.empty();
 
		var toFilledHtml = "";
		var length = 0;
		self.lengthTotal = 0;
		
		$.each(data, function(i, val) {
			self.lengthTotal += val.DETAIL ? val.DETAIL.length : 0;
		});

		$.each(data, function(i, val) {
			length = val.DETAIL ? val.DETAIL.length/self.lengthTotal*100 : 0;
			toFilledHtml += `<div class="isian" id="isian_${i+1}" style="width:${length-1}%;float: left;">${generateViewTiket(val.DETAIL)}</div>`;
		});
 
		container.append(toFilledHtml);

	}
	
	function loadItemSlider() {
        var alat = $('#settingAlat').val();
		if(!alat) return;
		
		// // // clearInterval(slideItem);
		// // // clearInterval(slideNext);

		$.ajax({
			url: "<?php echo site_url('main/dashboard/load_antrian_radiotherapy'); ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				alat: alat
			},
			cache: false,
		})
		.done(function(respon) {
			if (respon) {
				self.mainData = respon.data;
				// updateCardStyle();
				// updateItemSlider();
			};
		})
		.always(function() {
			$("[type=range]").change();
			// // // updateParamSetting();
		}); 
	}
		
	var generateViewTiket = function(data) {
		var html = ""; 
		var tiket = "";
		var color = "";

		
		var str = "";
		var stringArray = [];
		var initialName = "";
		var ico = "";

        var currentColumn = 0;
		var maxColumn = parseInt($("#settingJumlahKolom").val());
        
        var rowHtml = "";
        var trHtml = "";

		if(data){  
			       
			$.each(data, function(key, val) {			 

				str   = val.NAMA_PASIEN.toUpperCase();
				stringArray = str.split(/(\s+)/);
				initialName = '';
				$.each(stringArray, function (index2, value2) {
					if(typeof value2 != 'undefined' && value2){
						if(value2 != ' '){
							initialName += value2.substr(0, 1);
						}
					}
				});
				val.initialName = initialName.substring(0,4);
                
				
				if(val.GENDER == 'P'){
					ico = 'Patient_Female_icon-icons.com_75052.ico';
				}else{
					ico = 'Patient_Male_icon-icons.com_75053.ico';
				}
				
				container = `<a class='card' 
                                style=' 
                                        color:white; 
                                        background-color:${generateColorTiket(val)} !important
                                    ' 
								href='<?php echo site_url('register/trans_tindakan_berulang?trpkId=')?>${val.TRPK_ID}&norm=${val.NOMR}&thrId=${val.THR_ID}'
								target='_blank' 
								title='${val.NAMA_PASIEN}'>
								<div class='row-fluid'>
                                    <div class='span3'><img width='90%;' src='<?php echo base_url()?>/assets/img/${ico}'></div>
									<div class='span9'>
										<div class="nomor-tiket" style='height:100%;border-bottom:solid 1pt white;'>
                                            <b>${val.NOMOR_TICKET}</b>
										</div>
										<div class="nama-norm" style='font-family:"Monaco"'>
											<b>${val.initialName} / ${val.NOMR}</b>
										</div>
									</div>
								</div>
							</a>`;

                rowHtml += `<div style="float: left;">${container}</div>`
                currentColumn++;

				trHtml += rowHtml;
				rowHtml = "";

			});
			
			html += `
					<div class="main-card card">
						<div class="card-header" style="font-weight:bold;font-size:20px;height:22px"><center style="margin-top:5px">${data[0].NAMA_ALAT_MEDIS}</center></div>
						<div class="card-body">${trHtml}</div>
					</div>
				`;
		}

		return html;
	}

	
	var generateColorTiket = function(data) {
		var html = ""; 
		if(data.IS_BATAL == "1") {
            return  "#ff8080";
        } else {
            if(data.THR_IS_SINAR_SELESAI=="1"){
                return "#1a75ff";
            }else if(data.IS_PROSES_SINAR =="1"){ 
                return "#009933";
            }else if(data.IS_PROSES_SINAR_NEXT=="1"){ 
                return "#b3b300";
            }else if(data.IS_DATANG== "1"){
                return "#80bfff";
            }else {
                return "#b3b3b3";
            }
		}
		return html;
	}

	
 
</script>