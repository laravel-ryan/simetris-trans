<?php echo init_bootstrap_table(); 
/*
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 *             Nanang           File created
 * 25-08-2022  Devita           Penambahan fitur upload lewat scan barcode (6027)   
 * 01-09-2022  Devita           Penambahan pencarian berdasarkan kode ruang 
 */
?>
<style type="text/css">
	#main-window-container {
		width: 80%;
	}
	.to-select2 {
		width: 100%;
	}
	#imagePreview {
		text-align: center;
		padding: 20px;
	}

	#modalImagePreview {
		top: 30%;
	}
</style>
<div class="row-fluid">
	<span class="blinker right"><?php echo $title; ?></span>

</div>

<div class="row-fluid">
	<div class="well">
		<div class="span6">
			<form method="post" action="" id="formSearchDataRuang">
				<table width="100%">
					<tr>
						<td>Kode Ruang</td>
						<td><input type="text" name="searchKodeRuang" id="searchKodeRuang"></td>
					</tr>
					<tr>
						<td>Nama Ruang</td>
						<td><input type="text" name="searchNamaRuang" id="searchNamaRuang"></td>
					</tr>
					<tr>
						<td>Gedung</td>
						<td>
							<select name="searchKodeGedung" id="searchKodeGedung" style="width:100%;">
								<option value=""></option>
								<?php foreach($data_gedung as $searchGedung): ?>
									<option value="<?php echo $searchGedung->MPGE_KODE; ?>"><?php echo $searchGedung->MPGE_NAMA; ?></option>
								<?php endforeach; ?>
							</select>
						</td>
					</tr>
					<tr>
						<td>Fungsi Ruang</td>
						<td>
							<select name="searchKodeFungsiRuang" id="searchKodeFungsiRuang">
								<option value=""></option>
								<?php foreach($data_fungsi_ruang as $search_fungsi_ruang): ?>
									<option value="<?php echo $search_fungsi_ruang->RFR_KODE; ?>"><?php echo $search_fungsi_ruang->RFR_NAMA; ?></option>
								<?php endforeach; ?>
							</select>
						</td>
					</tr>
					<tr>
						<td>Unit</td>
						<td>
							<select name="searchKodeUnit" id="searchKodeUnit" style="width: 100%;">
								<option value=""></option>
								<?php foreach($data_unit_kerja as $searchUnit): ?>
									<option value="<?php echo $searchUnit->KODE; ?>"><?php echo $searchUnit->NAMA; ?></option>
								<?php endforeach; ?>
							</select>
						</td>
					</tr>
					<tr>
						<td>Status Aktif</td>
						<td>
							<select name="searchStatusAktif" id="searchStatusAktif">
								<option value="1">Aktif</option>
								<option value="0">Tidak Aktif</option>
							</select>
						</td>
					</tr>
					<tr>
						<td>&nbsp;</td>
						<td>
							<button type="button" class="btn btn-info" id="buttonSearchDataRuang">CARI</button>
							<button type="submit" class="btn btn-warning">Reset</button>
						</td>
					</tr>
				</table>
			</form>
		</div>
		<div style="clear: both;"></div>
	</div>
</div> <br>

<div class="row-fluid">
	<div class="well">
		<div id="toolbar"><button type="button" class="btn btn-primary" id="buttonInputMasterRuang"><i class="fa fa-plus"></i> TAMBAH DATA</button></div>
		<table class="table" id="tableMasterRuang" data-toolbar="#toolbar" data-url="<?php echo site_url('master/mst_ruang_rs/get_data_master_ruang'); ?>" data-show-refresh="true" data-pagination="true">
		</table>
	</div>
</div>

<div id="modalFormDataRuang" class="modal hide fade modal-center" data-backdrop="static" data-keyboard="true">
	<form method="post" action="" id="formInputRuangRs" enctype="multipart/form-data">
	<div class="modal-header btn-info">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
		<h4>INPUT DATA RUANG</h4>
	</div>

	<div class="modal-body">
		<div class="well">
				<input type="hidden" name="inputHiddenType" id="inputHiddenType" value="" />
				<input type="hidden" name="inputHiddenKodeRuang" id="inputHiddenKodeRuang" value="" />
				<table width="100%">
				<tr>
					<td>Kode Ruang</td>
					<td><input type="text" name="inputKodeRuang" id="inputKodeRuang"></td>
				</tr>
				<tr>
					<td>Nama Ruang</td>
					<td><input type="text" name="inputNamaRuang" id="inputNamaRuang"></td>
				</tr>
				<tr>
					<td>Kode Bagian</td>
					<td><input type="text" name="inputKodeBagian" id="inputKodeBagian"></td>
				</tr>
				<tr>
					<td>Kode Inventaris</td>
					<td><input type="text" name="inputKodeInventaris" id="inputKodeInventaris"></td>
				</tr>
				<tr>
					<td>Gedung</td>
					<td>
						<select name="inputGedungId" id="inputGedungId" class="to-select2">
							<option value=""></option>
							<?php foreach($data_gedung as $gedung): ?>
								<option value="<?php echo $gedung->MPGE_KODE; ?>"><?php echo $gedung->MPGE_NAMA; ?></option>
							<?php endforeach; ?>
						</select>
					</td>
				</tr>
				<tr>
					<td>Lantai</td>
					<td><input type="number" name="inputLantai" id="inputLantai"></td>
				</tr>
				<tr>
					<td>Fungsi Ruang</td>
					<td>
						<select name="inputFungsiRuangId" id="inputFungsiRuangId" class="to-select2">
							<option value=""></option>
							<?php foreach($data_fungsi_ruang as $fungsi_ruang): ?>
								<option value="<?php echo $fungsi_ruang->RFR_KODE; ?>"><?php echo $fungsi_ruang->RFR_NAMA; ?></option>
							<?php endforeach; ?>
						</select>
					</td>
				</tr>
				<tr>
					<td>Unit Kerja</td>
					<td>
						<select name="inputSatkerId" id="inputSatkerId" class="to-select2">
							<option value=""></option>
							<?php foreach($data_unit_kerja as $unit_kerja): ?>
								<option value="<?php echo $unit_kerja->KODE; ?>"><?php echo $unit_kerja->NAMA; ?></option>
							<?php endforeach; ?>
						</select>
					</td>
				</tr>
				<tr>
					<td>PJ</td>
					<td>
						<select name="inputPjId" id="inputPjId" class="to-select2">
							
						</select>
					</td>
				</tr>
				<tr>
					<td>Kepala</td>
					<td>
						<select name="inputPegawaiKepalaId" id="inputPegawaiKepalaId" class="to-select2">
							
						</select>
					</td>
				</tr>
				<tr>
					<td>Kapasitas Ruangan</td>
					<td><input type="text" name="inputKapasitasRuang" id="inputKapasitasRuang"></td>
				</tr>
				<tr>
					<td>Photo</td>
					<td>
						<div class="input-hidden">
							<input type="hidden" name="inputHiddenFileGambar1" id="inputHiddenFileGambar1" value="">	
							<input type="hidden" name="inputFileName" id="inputFileName" value="">						
						</div>
						<table  class="table table-bordered">
							<tr>
								<td  style="width:150px !important">									
									<input type="file" name="inputPhoto" id="inputPhoto" accept="image/png,image/gif,image/jpeg,image/jpg"  style="width:150px !important">																	
								</td>
								<td id="dokumenRttVerifikasi" rowspan="4">
									<div id="resultPhoto"></div>
									<span class="delete-current-image image-1"><a href="javascript:void(0)" onclick="removeImages()"><i class="fa fa-times"></i></a></span>
									<img class="previewFileGambar image-preview type-scan no-image" onclick="previewImageUpload(this)" data-imgid="1" id="previewScanFileGambar" src="<?php echo base_url('assets/img/no-image-found.jpg'); ?>" style="width:150px;">
								</td>
							</tr>

							<tr>
								<td>
									<input type="hidden" id="inputHiddenKodeQrCode">
									<div class="qrcodePreview"></div>									
								</td>
							</tr>
							<tr>
								<td>									
									<input type="text" id="inputCodeScanBerkas" class="inputCodeScanBerkas" data-imageid="1" style="width:94%;" placeholder="Kode scan..." maxlength="5">
									<input type="hidden" name="inputImageScan" id="inputImageScan" value="">
								</td>
							</tr>
							<tr>
								<td>
									<span class="btn btn-danger" id="btnHapusImage"><i class="fa fa-remove onclick="""></i> Hapus</span>
								</td>
							</tr>
						</table>
						
					</td>
				</tr>
				<tr>
					<td>Status</td>
					<td><label><input type="checkbox" name="inputStatusRuang" id="inputStatusRuang" value="1" checked />  Aktif</label></td>
				</tr>
				</table>
			
		</div>
	</div>
	
	<div class="modal-footer">
		<button class="btn btn-info" id="buttonSimpanDataRuang" type="submit">Simpan</button>
		<button class="btn" data-dismiss="modal" aria-hidden="true">Tutup</button>
	</div>
	</form>
</div>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
    </div>
</div>

<div id="modalImagePreview" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div id="imagePreview"></div>
	<div class="modal-footer">
		<button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
	</div>
</div>

<script type="text/javascript" src="<?php echo base_url('assets/js/jquery.form.js'); ?>"></script>
<script type="text/javascript">
var MasterRuang = function(){
	var self = this;
	this.baseUrl = '<?php echo base_url(); ?>';
	this.dataPegawai = <?php echo $json_data_pegawai; ?>;
	this.tableMasterRuang = $('#tableMasterRuang');
	this.modalFormDataRuang = $('#modalFormDataRuang');
	this.buttonInputMasterRuang = $('#buttonInputMasterRuang');
	this.modalImagePreview = $('#modalImagePreview');
	this.imagePreview = $('#imagePreview');
	this.formSearchDataRuang = $('#formSearchDataRuang');
	this.buttonSearchDataRuang = $('#buttonSearchDataRuang');

	this.formInputRuangRs = $('#formInputRuangRs');
	this.inputKodeRuang = $('#inputKodeRuang');
	this.inputNamaRuang = $('#inputNamaRuang');
	this.inputKodeInventaris = $('#inputKodeInventaris');
	this.inputGedungId = $('#inputGedungId');
	this.inputLantai = $('#inputLantai');
	this.inputFungsiRuangId = $('#inputFungsiRuangId');
	this.inputSatkerId = $('#inputSatkerId');
	this.inputPjId = $('#inputPjId');
	this.inputPegawaiKepalaId = $('#inputPegawaiKepalaId');
	this.inputKapasitasRuang = $('#inputKapasitasRuang');
	this.inputPhoto = $('#inputPhoto');
	this.inputStatusRuang = $('#inputStatusRuang');
	this.buttonSimpanDataRuang = $('#buttonSimpanDataRuang');
	this.inputHiddenType = $('#inputHiddenType');
	this.inputHiddenKodeRuang = $('#inputHiddenKodeRuang');
	this.loading = $('#loading');
	this.resultPhoto = $('#resultPhoto');
	this.inputCodeScanBerkas = $('#inputCodeScanBerkas');
	this.inputImageScan = $('#inputImageScan');
	this.inputFileName = $('#inputFileName');

	this.inputKodeBagian = $('#inputKodeBagian');
	
	this.urlSaveDataRuang = '<?php echo site_url('master/mst_ruang_rs/save_ruang'); ?>';
	this.urlGetDataRuang = '<?php echo site_url('master/mst_ruang_rs/get_data_master_ruang'); ?>';

	/*this.dataKepalaSatker = <?php echo $json_data_kepala_satker; ?>;
	this.dataPJSdm = <?php echo $json_data_pj_sdm; ?>;*/

	var intervalLoadImage;



	this.setup = function(){
		this.initGrid();
		$('#inputGedungId').select2({allowClear :true,placeholder:'Pilih Gedung'});
		$('#inputFungsiRuangId').select2();
		$('#inputSatkerId').select2({/*minimumInputLength:3,*/allowClear :true,placeholder:'Pilih Unit Kerja'});
		$('#inputPjId').select2({allowClear :true,placeholder:'Pilih Pegawai'});
		$('#inputPegawaiKepalaId').select2({allowClear :true,placeholder:'Pilih Pegawai'});
		$('#searchKodeGedung').select2({allowClear :true,placeholder:'Pilih Gedung'});
		$('#searchKodeUnit').select2({allowClear :true,placeholder:'Pilih Unit Kerja'});

		this.buttonInputMasterRuang.on("click", function(){
			self.resetForm();
			
			self.inputHiddenType.val('new');
			self.modalFormDataRuang.modal("show");
			self.inputFileName.val('');
		});

		this.inputSatkerId.on("change", function(){
			
			var unitVal = self.inputSatkerId.val();
			self.changeInputSatker(unitVal, null, null);			
			
			
		});

		$('#formInputRuangRs').ajaxForm({
			url:self.urlSaveDataRuang,
			beforeSend: function() {
				self.loading.modal('show');
			},
			uploadProgress: function(event, position, total, percentComplete) {
				
			},
			success: function(response) {
				self.loading.modal('hide');
				var responseData = jQuery.parseJSON( response );
				bootbox.alert(responseData.msg);

				if(responseData.status == 1){
					self.tableMasterRuang.bootstrapTable("refresh");
					self.resetForm();
					self.modalFormDataRuang.modal("hide");
				}
				
			},
			complete: function(xhr) {
				self.loading.modal('hide');
			}
		});

		this.modalFormDataRuang.on("hidden", function(){
			self.resetForm();
		});

		this.buttonSearchDataRuang.on("click", function(){
			self.tableMasterRuang.bootstrapTable("refresh");
		});
	};

	this.initGrid = function(){
		this.tableMasterRuang.bootstrapTable({
			contentType:'application/x-www-form-urlencoded',
			method:"post",
			columns:[
				//{
				//	field:'KODE',
				//	title:'KODE'
				//},
				{
					field:'KODE_INVENTARIS',
					title:'KODE RUANG'
				},
				{
					field:'NAMA_RUANG',
					title:'NAMA RUANG'
				},
				{
					field:'NAMA_UNIT',
					title:'KETERANGAN RUANG'
				},
				{
					field:'NAMA_FUNGSI_RUANG',
					title:'TIPE RUANG'
				},
				{
					field:'LUAS_RUANG',
					title:'LUAS RUANG'
				},
				{
					field:'PHOTO',
					title:'PHOTO',
					align:'center',
					formatter:function(value,row,index){
						if(row.PHOTO != null){
							var photo = self.baseUrl+'master/mst_ruang_rs/get_file?fileName='+row.PHOTO+'&rand='+Math.random();						
							return '<img src="'+photo+'" style="width:50px;" class="img-polaroid" onClick="previewImage(\'' + row.PHOTO + '\')" />';
						}else{
							var photo = self.baseUrl+'assets/img/building.png?'+Math.random();
							return '<img src="'+photo+'" style="width:50px;" class="img-polaroid" onClick="previewImage(null)" />';
						}
						
					}
				},
				{
					field:'ACTION',
					title:'ACTION',
					align:'center',
					formatter:function(value,row,index){
						return '<div class="btn-group"><button class="btn btn-warning btn-edit" type="button"><i class="fa fa-pencil"></i> EDIT</button></div>';
					},
					events:{
						'click .btn-edit': function (e, value, row, index) {
							self.resetForm();
							self.inputHiddenType.val('edit');
							self.modalFormDataRuang.modal("show");
							self.inputKodeRuang.val(row.KODE).prop('readonly',true);
							self.inputHiddenKodeRuang.val(row.KODE);
							self.inputNamaRuang.val(row.NAMA_RUANG);
							self.inputKodeInventaris.val(row.KODE_INVENTARIS);
							self.inputGedungId.select2('val',row.KODE_GEDUNG);
							self.inputLantai.val(row.LANTAI);
							self.inputFungsiRuangId.select2('val',row.KODE_FUNGSI_RUANG);							
							self.inputSatkerId.select2('val',row.KODE_UNIT);													
							self.changeInputSatker(row.KODE_UNIT, row.KODE_PEGAWAI_KEPALA , row.KODE_PEGAWAI_PJ);
							self.inputKapasitasRuang.val(row.KAPASITAS);
							self.inputFileName.val('');
							self.inputKodeBagian.val(row.KODE_BAGIAN);

							if(row.PHOTO != null){
								var siteUrl = '<?php echo site_url(); ?>';
								var img = '<img src="' +self.baseUrl+ 'master/mst_ruang_rs/get_file?fileName='+row.PHOTO+'&rand='+Math.random()+'" style="width:150px;" class="img-polaroid" />';
								img += '<input type="hidden" name="inputFileName" id="inputFileName" value="' +row.PHOTO+ '" />';						
								
								$('.previewFileGambar').attr('src',self.baseUrl+ 'master/mst_ruang_rs/get_file?fileName='+row.PHOTO+'&rand='+Math.random());	
								$('.image-1').show();						
								$('#inputFileName').val(row.PHOTO);
							}else{
								let imgSrc = '<?php echo base_url('assets/img/no-image-found.jpg'); ?>';
								$('.previewFileGambar').removeClass('image-dropped');
								$('.previewFileGambar').attr('src',imgSrc);
								$('#inputImageScan').val('');
								$('.image-1').hide();
								$('input[data-imageid="1"]').val('');
								$('#inputHiddenFileGambar1').val('');
								$('#previewScanFileGambar').addClass('no-image');
							}

							if(row.STATUS == 1){
								self.inputStatusRuang.prop('checked',true);
							}else{
								self.inputStatusRuang.prop('checked',false);
							}
						}
					}
				}
			],
			queryParams:function(params){
				formData = self.formSearchDataRuang.serialize();
				return formData;
			},
		});
	};

	this.resetForm = function(){
		this.inputHiddenType.val('new');
		
		this.inputKodeRuang.val('').prop('readonly',false);
		this.inputHiddenKodeRuang.val('');
		this.inputNamaRuang.val('');
		this.inputKodeInventaris.val('');
		this.inputGedungId.select2('val','');
		this.inputLantai.val('');
		this.inputFungsiRuangId.select2('val','');
		this.inputSatkerId.select2('val','').trigger("change");
		this.inputPjId.select2('val','');
		this.inputPegawaiKepalaId.select2('val','');
		this.inputKapasitasRuang.val('');
		this.inputStatusRuang.prop('checked',true);
		this.inputPhoto.val('');
		this.resultPhoto.html('');
		this.inputCodeScanBerkas.val(''); 
        this.inputImageScan.val('');    
        this.inputKodeBagian.val('');   
        removeImages();
	};

	this.changeInputSatker = function(unit, kepala, pj){
		if ((unit != '')&&(unit != null)){

			$.ajax({
	            url: "<?php echo site_url('master/mst_ruang_rs/get_kepala_pj') ?>",
	            type: 'POST',
	            dataType: 'JSON',
	            data: {
	                kode : unit
	            },
	            error: function(xhr, ajaxOptions, thrownError) {
	                bootbox.alert('Ada kesalahan sistem, silahkan refresh halaman');
	            },
	            beforeSend: function() {
	               
	            },
	            success: function(response) {
	            	var option = '<option value="">...</option>';
	            	self.inputPegawaiKepalaId.html(option);
					self.inputPjId.html(option);
					self.inputPegawaiKepalaId.select2('val','');
					self.inputPjId.select2('val','');
	                
	                if (response['status'] === 1) {
	                	console.log(response['dataKepala']);
	                	var option_kepala_satker = '<option value="">...</option>';
	                	$.each(response['dataKepala'],function(n,v){
							option_kepala_satker += '<option value="' +v['KODE_PEGAWAI']+ '">' +v['NAMA_PEGAWAI']+ '</option>';
						});    

						var option_pj_sdm = '<option value="">...</option>';
						$.each(response['dataPj'],function(n,v){
							option_pj_sdm += '<option value="' +v['KODE_PEGAWAI']+ '">' +v['NAMA_PEGAWAI']+ '</option>';
						});

						self.inputPegawaiKepalaId.html(option_kepala_satker);
						self.inputPjId.html(option_pj_sdm);
	                } 
	                console.log(kepala);
	                self.inputPegawaiKepalaId.select2('val',kepala);
					self.inputPjId.select2('val',pj);
	            },
	            complete: function() {
	             
	            }
	        });

		}
		

	}
}



var MR = new MasterRuang();
$(function(){
	MR.setup();
});

var previewImage = function(img){
	if(img != null){
		var photo = MR.baseUrl+'master/mst_ruang_rs/get_file?fileName='+img+'&rand='+Math.random();
		var preview = '<img src="' +photo+ '" class="img-polaroid"/>';
		MR.imagePreview.html(preview);
		MR.modalImagePreview.modal('show');
	}
}

var loadQrCode = function(){
	var countDownScan = new Date().getTime();
	clearInterval(MR.intervalLoadImage);

	$.get("<?php echo site_url('emr/ajax/qrcode'); ?>",{t:countDownScan,type:'json'}, function(response){
		var rsp = jQuery.parseJSON(response);
		var imgSrc = '<img src="' +rsp.img+'" style="width:205px;border:1px solid #CCCCCC;cursor:pointer;" title="Klik untuk refresh Qr Code" class="refresh-qrcode"/>';
		$('.qrcodePreview').empty().html(imgSrc);

		MR.intervalLoadImage = setInterval(function(){
			loadImage(rsp.code);
		},5000);
	});
};

var loadImage = function(kode){
	$.post("<?php echo site_url('emr/ajax/scanned/'); ?>"+kode+"/json",{}, function(response){
		if(response.status == true && typeof response.data['image'] != 'undefined' )
		{	
			let imgSrc = 'data:image/png;base64, '+response.data['image'];
			let noImage = $('.no-image').length;
			

			$('.previewFileGambar').removeClass('no-image');
			$('.previewFileGambar').attr('src',imgSrc);
			$('#inputImageScan').val(response.data['image']);
			$('.refresh-qrcode').click();
			$('.image-1').show();
			$('#inputPhoto').val(''); 
		}

	},'json');
};

var removeImages = function(){

		let imgSrc = '<?php echo base_url('assets/img/no-image-found.jpg'); ?>';
		$('.previewFileGambar').removeClass('image-dropped');
		$('.previewFileGambar').attr('src',imgSrc);
		$('#inputImageScan').val('');
		$('.image-1').hide();
		$('input[data-imageid="1"]').val('');
		$('#inputHiddenFileGambar1').val('');
		$('#previewScanFileGambar').addClass('no-image');
		$('#inputFileName').val('');		

}

var previewImageUpload = function(obj){
	let imgsrc = $(obj).attr('src');
	MR.imagePreview.html('<img src="'+imgsrc+'" />');
	MR.modalImagePreview.modal('show');
}

$(document).ready(function(){
	$(document).on('shown','#modalFormDataRuang', function(){
		loadQrCode();
	});

	$(document).on("click",".refresh-qrcode",function(){
		loadQrCode();
	});

	$(document).on("change","#inputPhoto", function(){
		var imagePreview = URL.createObjectURL(this.files[0]);
		$('.previewFileGambar').attr('src',imagePreview);
		$('#inputCodeScanBerkas').val('');
		$('#inputImageScan').val('');
		
	});

	$(document).on("keyup",".inputCodeScanBerkas", function(e){
		let imgid = $(this).data('imageid');
		let imgCode = $(this).val();
		
		if(imgCode.length == 5){
			$.post("<?php echo site_url('emr/ajax/scanned/'); ?>"+imgCode+"/json?single=true",{}, function(response){
				if(response.status == true && typeof response.data['image'] != 'undefined' )
				{
					let imgSrc = 'data:image/png;base64, '+response.data['image'];
					$('.previewFileGambar').addClass('image-dropped');
					$('.previewFileGambar').attr('src',imgSrc);
					$('#inputImageScan').val(response.data['image']);
					$('.previewFileGambar').removeClass('no-image');
					$('.image-1').show();
				}
			},'json');
		}
		$('#inputPhoto').val(''); 
	});

	$(document).on('click', '#btnHapusImage', function() {
        removeImages();
        $('#inputCodeScanBerkas').val(''); 
        $('#inputImageScan').val('');
        $('#inputPhoto').val('');

    }); 

});
</script>
