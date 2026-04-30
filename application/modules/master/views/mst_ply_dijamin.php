<script type="text/javascript">
	var hash = window.location.hash;
</script>
<?php
$success = $this->session->flashdata('success');
$error = $this->session->flashdata('error');

if (!empty($success)) {
    ?>
    <div class="alert alert-success">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo $success; ?>
    </div>
    <?php
}
if (!empty($error)) {
    ?>
    <div class="alert alert-error">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo $error; ?>
    </div>
    <?php
}
?>

<style type="text/css">
div[id^="container"][class^="span"]{
	/*background-color: cyan;*/
	margin-bottom: 10px;
	padding-bottom: 0;
}

div.wrapper-judul{
	background-color: #333;
	color: #FFF !important;
	margin: 0px;
	text-align: justify;
	/*padding: 10px;*/
}
h4.judul{
	float: left;
	margin: 10px;
	/*text-align: center;*/
	padding: 0px;
}
div.wrapper-judul > button{
	margin: 5px;
}
.fl-right{
	float: right;
}

#inputContentPelayananDijamin {
	width: 100%;
}

</style>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
    </div>
</div>

<div class="row-fluid">
    <span class="blinker right">SETTING PELAYANAN DIJAMIN</span>
</div>

<div class="row-fluid">
	<div class="bs-docs-example">
		<form id="inputFormPencarian" method="POST">
			<input type="text" name="key" placeholder="Cari Cara Bayar" id="kataKunci" class="input-medium">
			<button style="margin-top: -0px;" class="btn" id="search" type="submit">Cari</button>
			<button style="margin-top: -0px;" class="btn" id="refresh" type="submit">Refresh</button>
		</form>
	</div>
</div>

<div class="row-fluid">
	<div id="notifikasi" class="alert alert-info hide">
		<button type="button" class="close">&times;</button>
		<h4><p id="notifJudul"></p></h4>
		<p id="notifTeks"></p>
	</div>
</div>

<div class="row-fluid">
	<form method="post">

		<div class="row-fluid">
			<div class="btn-group">
			    <button type="submit" id="inputTambahData" class="btn btn-primary">
			        <i class="icon-white fa fa-plus"></i>Tambah
			    </button>
			    <button type="button" id="inputUbahData" class="btn btn-warning">
			        <i class="icon-white fa fa-pencil"></i>Ubah
			    </button>
			    <button type="button" id="inputBatal" class="btn btn-danger">
			        <i class="icon-white fa fa-times"></i>Batal
			    </button>
			    <button type="submit" id="inputSimpan" class="btn btn-success">
			        <i class="icon-white fa fa-floppy-o"></i>Simpan
			    </button>
			</div>
		</div>
		<br>
		<div class="row-fluid">
			<div class="row-fluid wrapper-judul btn-success">
		    	<h4 class="judul" style="color:#FFFFFF">Rincian Pelayanan Dijamin</h4>
		        <div style="padding:5px;text-align:right;">
		           <!--  <button id="btnHapusRow" type="button" class="btn" disabled><i class="icon-minus"></i></button> -->
		        </div>

		        <div style="clear:both;"></div>
		    </div>
		</div>
	

		<div class="row-fluid">
			<div id="inputContentPelayananDijamin"></div> 
		</div>

		

	</form>

<div class="row-fluid">
		<div id="paging"></div>
</div>
</div>
<br /><br />
<br /><br />

<script type="text/javascript">

var $hotPlyDijaminInstance;
var $hotPlyDijamin = $('#inputContentPelayananDijamin');
var globalDelete = [];	
var status_jamin = ["Seluruhnya","Harian"];
var status_jamin_obj = {"0":"Seluruhnya","1":"Harian"};
var arrCaraBayar = <?php echo $arrCaraBayar; ?>;
var objCaraBayar = <?php echo $objCaraBayar; ?>;
var arrInstalasi = <?php echo $arrInstalasi;?>;
var objInstalasi = <?php echo $objInstalasi;?>;
var arrPelayanan = <?php echo $arrPelayanan; ?>;
var objPelayanan = <?php echo $objPelayanan; ?>;
var setUnReadOnly = true;
var afterSave = false;


$(document).ready(function(){
	$('button#inputSimpan, button#inputBatal').prop('disabled',true);    
	
	loadDataSettingPelayananDijamin();
	initHotSettingPelayananDijamin();
	
	$('button#inputBatal').on('click',function(){
		$('#kataKunci').val('');
		setUnReadOnly = true;
		loadDataSettingPelayananDijamin('');
		$(this).prop('disabled',true);
		$('#inputSimpan').prop('disabled',true);
	});

	$('button#refresh').click(function(){
		$('#kataKunci').val('');

		if( $('#inputBatal').prop('disabled') == false ){
			$('#inputBatal').prop('disabled',true);
		}

		if( $('#inputSimpan').prop('disabled') == false ){
			$('#inputSimpan').prop('disabled',true);
		}

		loadDataSettingPelayananDijamin('',1);
		return false;	
	});
	
	$('button#search').click(function(){
		var key = $('#kataKunci').val();

		if( $('#inputBatal').prop('disabled') == false ){
			$('#inputBatal').prop('disabled',true);
		}

		if(	key != '' || typeof(key) != 'undefined' ){
			loadDataSettingPelayananDijamin(key);
			return false;	
		}
	});
	
	$('#inputTambahData').on('click', function(event) {
		$('button#inputBatal').prop('disabled',false);
		event.preventDefault();
		var key = $('#kataKunci').val();
		//$hotPlyDijaminInstance.alter('insert_row',0,1);
		// $hotPlyDijaminInstance.selectCell($hotPlyDijamin.handsontable('countRows') - 1, $hotPlyDijamin.handsontable('propToCol','IS_EDIT'));
		loadNewData(key);
		//addRow();
	});

	$('#inputUbahData').on('click',function(){
		var keyword = $('#kataKunci').val();
		setUnReadOnly = false;
		//$('button#inputBatal').prop('disabled',false);
		loadDataSettingPelayananDijamin(keyword,1);
	});
	
	// Simpan data 
	$('#inputSimpan').on('click',function(){
		
		var kataKunci = $('#kataKunci').val();
		afterSave = true;
		$.ajax({
			url: '<?php echo site_url('master/mst_ply_dijamin/savePlyDijamin'); ?>',
			data:{ply_dijamin: $hotPlyDijaminInstance.getData(),key:kataKunci},
			type:'POST',
			dataType:"json",
			beforeSend: function() {
				$('#loading').modal('show');
			},
			success: function(response)
			{
				if( response.status == 1){
					$('#inputSimpan, #inputBatal').prop('disabled',true);
					$('#notifikasi').removeClass('alert-danger').removeClass('alert-info').addClass('alert-success');
					$('p#notifTeks').text(response.msg);					
				}else{
					$('#inputSimpan, #inputBatal').prop('disabled',true);
					$('#notifikasi').removeClass('alert-info').addClass('alert-danger');
					$('p#notifTeks').text(response.msg);
				}
				if( response.refresh == 1 ){
					loadDataSettingPelayananDijamin(kataKunci,response.is_edit);
				}
			},
			complete: function() {
				$('#loading').modal('hide');
			}
		}).always(function() {
			$('p#notifJudul').text('Informasi');
			$('#notifikasi').fadeIn('500');
			$('#loading').modal('hide');
			window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
		});;	
		setUnReadOnly = true;
		return false;
	});
});


function hotRenderPelayananDijamin(instance, td, row, col, prop, value, cellProperties) 
{
	td.style.color = 'black';
	if (cellProperties.type === 'checkbox'){
		Handsontable.CheckboxCell.renderer.apply(this, arguments);
	}
	else if (cellProperties.type === 'numeric'){
		Handsontable.NumericCell.renderer.apply(this, arguments);
	}
	else if (cellProperties.type === 'autocomplete'){
		Handsontable.AutocompleteCell.renderer.apply(this, arguments);
		td.title = 'Ketik untuk menampilkan pilihan...';
	}else if (cellProperties.type === 'date') {
		Handsontable.DateCell.renderer.apply(this, arguments);
	}else{
		Handsontable.TextCell.renderer.apply(this, arguments);
	};

	if (cellProperties.readOnly === true) {
		td.style.backgroundColor = '#FAFAFA';
	};

	if( prop === 'MPLYD_NOMINAL_DIJAMIN' ){
		td.style.backgroundColor = '#DDDDDD';
	}

	if( prop !== 'RCB_NAMA' && prop !== 'MINS_NAMA' && prop !== 'RKPL_NAMA' && prop !== 'MPLYD_KODE' ){
	 	cellProperties.readOnly = setUnReadOnly;
	}

	var hData = $hotPlyDijamin.handsontable('getDataAtRowProp',row,'IS_NEW');
	var edited = $hotPlyDijamin.handsontable('getDataAtRowProp',row,'AFTER_EDIT');

	if( hData === '1' && prop !== 'MPLYD_NOMINAL_DIJAMIN' && prop !== 'MPLYD_KODE' ){		
		cellProperties.readOnly = false;
		td.style.backgroundColor = '#FEFDC2';
	}

	if( hData === 1 ){
		cellProperties.readOnly = false;
	}else{		
		//cellProperties.readOnly = true;
		if( prop !== 'RCB_NAMA' && prop !== 'MINS_NAMA' && prop !== 'RKPL_NAMA' && prop !== 'MPLYD_KODE' ){
		 	cellProperties.readOnly = setUnReadOnly;

		 	if( edited === 1 || edited === 0 ){
				cellProperties.readOnly = setUnReadOnly;
			}
		}else{
			cellProperties.readOnly = true;
		}


	}

	if( prop === 'MPLYD_NOMINAL_DIJAMIN' ){
		cellProperties.readOnly = true;
	}
	
};

function addRow()
{
	$('#inputContentPelayananDijamin').handsontable('alter','insert_row');
	var htLIne = $('#inputContentPelayananDijamin').handsontable('getInstance');
	var jumlah = htLIne.countRows();
	$('#inputContentPelayananDijamin').handsontable('selectCell',jumlah-1,2);
	var e=$hotPlyDijamin.handsontable('getDataAtRowProp',jumlah-1,'IS_NEW');
}


function myAutocompleteRenderer(instance, td, row, col, prop, value, cellProperties) {
	Handsontable.AutocompleteCell.renderer.apply(this, arguments);
	td.title = 'Silakan tulis untuk mencari';
}

//Init Handsontable
function initHotSettingPelayananDijamin()
{
	if ($hotPlyDijaminInstance) {
        $hotPlyDijaminInstance.destroy();
    }
	
	$hotPlyDijamin.html('');
	$hotPlyDijamin.handsontable({
            data: [],
            rowHeaders: true,
            readOnly: false,
            autoWrapRow: true,
            minRows: 0,
           // scrollH: true,
            scrollV: 'auto',
            stretchH :'all',
            minSpareRows: 0,
            fillHandle: false,
            multiSelect: false,
            removeRowPlugin: true,
            currentRowClassName: 'currentRow',
           // manualColumnResize: false,
            //contextMenu: true,
           // colWidths: [200, 300,200,200,200,200,200,200,200,200,200,200,200,200,200,200,200,200],
           colWidths: [300, 300,150,100,100,100,100,100,100,100,100,100,100,100,100,100,100,150],
            enterMoves: function(evt) {
                if (evt.ctrlKey || evt.altKey) {
                    return {row: 0, col: 0};
                } else {
                    return {row: 0, col: 1};
                };
            },
            afterChange: function(chg, src) { 
			 	if(src === 'edit')
				{
					$('button#inputSimpan, button#inputBatal').prop('disabled',false);
					if(chg)
					{
						var codeField = chg[0][1];
						var row = chg[0][0];
						var changedName = chg[0][3];
						switch(codeField)
						{
							case 'MPLYD_STATUS_JAMIN':
								if(changedName == 'Harian'){
									var n = 1;	
								}else{
									var n = 0;	
								}
								$hotPlyDijamin.handsontable('setDataAtRowProp',row,'STATUS_JAMIN_KODE',n,'manual');
							break;
							
							case 'RCB_NAMA':
								$.each(objCaraBayar, function(index, val) {
		
									if(val == changedName) {
										$hotPlyDijamin.handsontable('setDataAtRowProp',row,'CARA_BAYAR_KODE',index,'manual');
										return false;
									}
									// else
									// {
									// 	var cellVal = objCaraBayar['01'];
									// 	$hotPlyDijamin.handsontable('setDataAtRowProp',row,'CARA_BAYAR_KODE','01','manual');
									// 	$hotPlyDijamin.handsontable('setDataAtRowProp',row,'RCB_NAMA',cellVal,'manual');
										
									// 	return false;
									// }
								});
							break;
							
							case 'MINS_NAMA':
								$.each(objInstalasi, function(index, val) {
									if(val == changedName) {
										$hotPlyDijamin.handsontable('setDataAtRowProp',row,'INSTALASI_KODE',index,'manual');
										return false;
									}
									// else
									// {
									// 	$hotPlyDijamin.handsontable('setDataAtRowProp',row,'INSTALASI_KODE','02','manual');
									// 	$hotPlyDijamin.handsontable('setDataAtRowProp',row,'MINS_NAMA',objInstalasi['02'],'manual');
									// 	return false;
									// }
								});
							break;

							case 'RKPL_NAMA':
								$.each(objPelayanan, function(index, val) {
									if(val == changedName) {
										$hotPlyDijamin.handsontable('setDataAtRowProp',row,'PELAYANAN_KODE',index,'manual');
										return false;
									}
									// else
									// {
									// 	$hotPlyDijamin.handsontable('setDataAtRowProp',row,'PELAYANAN_KODE','1','manual');
									// 	$hotPlyDijamin.handsontable('setDataAtRowProp',row,'RKPL_NAMA',objPelayanan['1'],'manual');
									// 	return false;
									// }
								});
							break;	

							case 'MPLYD_PERSEN_DIJAMIN':
								if( isFloatNumber(changedName) )
								{
									if( changedName > 100 ){
										var newValue = 100;
									}else if( changedName == '' ){
										var newValue = 0;
									}else{
										var newValue = changedName;
									}
								}else{
									var newValue = 0;
								}
								$hotPlyDijamin.handsontable('setDataAtRowProp',row,'MPLYD_PERSEN_DIJAMIN',newValue,'manual');
								if( newValue > 0 )
								{
									$hotPlyDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_DIJAMIN',0,'manual');
									$hotPlyDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_JSRS',0,'manual');
									$hotPlyDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_JSBHP',0,'manual');
									$hotPlyDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_JSALAT',0,'manual');
									$hotPlyDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_JPOPERATOR',0,'manual');
									$hotPlyDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_JPANESTHESI',0,'manual');
									$hotPlyDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_JPPARAMEDIK',0,'manual');
								}
							break;

							case 'MPLYD_PERSEN_SUBSIDI':
								if( isFloatNumber(changedName) )
								{
									if( changedName > 100 ){
										var newValue = 100;
									}else if( changedName == '' ){
										var newValue = 0;
									}else{
										var newValue = changedName;
									}
								}else{
									var newValue = 0;
								}
								$hotPlyDijamin.handsontable('setDataAtRowProp',row,'MPLYD_PERSEN_SUBSIDI',newValue,'manual');
								$hotPlyDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_SUBSIDI',0,'manual');
							break;

							case 'MPLYD_NOMINAL_SUBSIDI':
								$hotPlyDijamin.handsontable('setDataAtRowProp',row,'MPLYD_PERSEN_SUBSIDI',0,'manual');
								$hotPlyDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_SUBSIDI',changedName,'manual');
							break;

							case 'MPLYD_PERSEN_CS':
								if( isFloatNumber(changedName) )
								{
									if( changedName > 100 ){
										var newValue = 100;
									}else if( changedName == '' ){
										var newValue = 0;
									}else{
										var newValue = changedName;
									}
								}else{
									var newValue = 0;
								}
								$hotPlyDijamin.handsontable('setDataAtRowProp',row,'MPLYD_PERSEN_CS',newValue,'manual');
								$hotPlyDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_CS',0,'manual');
							break;

							case 'MPLYD_NOMINAL_CS':
								$hotPlyDijamin.handsontable('setDataAtRowProp',row,'MPLYD_PERSEN_CS',0,'manual');
								$hotPlyDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_CS',changedName,'manual');
							break;

							case 'MPLYD_NOMINAL_JSRS':
							case 'MPLYD_NOMINAL_JSBHP':
							case 'MPLYD_NOMINAL_JSALAT':
							case 'MPLYD_NOMINAL_JPOPERATOR':
							case 'MPLYD_NOMINAL_JPANESTHESI':
							case 'MPLYD_NOMINAL_JPPARAMEDIK':
								//var t = 0;
								var jsrs = $hotPlyDijamin.handsontable('getDataAtRowProp',row,'MPLYD_NOMINAL_JSRS');
								var jbhp = $hotPlyDijamin.handsontable('getDataAtRowProp',row,'MPLYD_NOMINAL_JSBHP');
								var jalt = $hotPlyDijamin.handsontable('getDataAtRowProp',row,'MPLYD_NOMINAL_JSALAT');
								var jopt = $hotPlyDijamin.handsontable('getDataAtRowProp',row,'MPLYD_NOMINAL_JPOPERATOR');
								var jant = $hotPlyDijamin.handsontable('getDataAtRowProp',row,'MPLYD_NOMINAL_JPANESTHESI');
								var jpar = $hotPlyDijamin.handsontable('getDataAtRowProp',row,'MPLYD_NOMINAL_JPPARAMEDIK');
								var nSub = $hotPlyDijamin.handsontable('getDataAtRowProp',row,'MPLYD_NOMINAL_SUBSIDI');
								var nDjm = $hotPlyDijamin.handsontable('getDataAtRowProp',row,'MPLYD_NOMINAL_DIJAMIN');

								t = parseInt(jsrs)+parseInt(jbhp)+parseInt(jalt)+parseInt(jopt)+parseInt(jant)+parseInt(jpar);
								
								$hotPlyDijamin.handsontable('setDataAtRowProp',chg[0][0],'MPLYD_NOMINAL_DIJAMIN',t,'manual');
								$hotPlyDijamin.handsontable('setDataAtRowProp',chg[0][0],'RP_NOMINAL_DIJAMIN',t,'manual');
								if( t > 0 ){
									$hotPlyDijamin.handsontable('setDataAtRowProp',chg[0][0],'MPLYD_PERSEN_DIJAMIN',0,'manual');
								}
							break;
						}
						$hotPlyDijamin.handsontable('setDataAtRowProp',chg[0][0],'IS_EDIT',1,'manual');						
					}
				}
            },
			afterSelection: function (r, c, r2, c2) {
				hotPlyDijamin = $hotPlyDijamin.handsontable('getSelected');
			},	
            enterBeginsEditing: false,
            height: 380,
            width: function(){
            	return $hotPlyDijamin.width();
            },
            columnSorting: false,
            dataSchema: {
                MPLYD_KODE:null,
                RCB_NAMA:null,
                MINS_NAMA:null,
                RKPL_NAMA:null,
                MPLYD_TGL_AWAL:null,
                MPLYD_TGL_AKHIR:null,
                MPLYD_PERSEN_DIJAMIN:0,
				MPLYD_NOMINAL_DIJAMIN:0,
				MPLYD_PERSEN_CS:0,
				MPLYD_NOMINAL_CS:0,
				MPLYD_PERSEN_SUBSIDI:0,
				MPLYD_NOMINAL_SUBSIDI:0,
				MPLYD_NOMINAL_JSRS:0,
				MPLYD_NOMINAL_JSBHP:0,
				MPLYD_NOMINAL_JSALAT:0,
				MPLYD_NOMINAL_JPOPERATOR:0,
				MPLYD_NOMINAL_JPANESTHESI:0,
				MPLYD_NOMINAL_JPPARAMEDIK:0,
				MPLYD_STATUS_JAMIN:null,
				STATUS_JAMIN_KODE:null,
				CARA_BAYAR_KODE:null,
				INSTALASI_KODE:null,
				PELAYANAN_KODE:null,
				RP_NOMINAL_DIJAMIN:null,
				IS_EDIT:null,
				IS_NEW:'1',
				AFTER_EDIT: null
            },
            colHeaders: [
                //'ID',
                'CARA BAYAR',
                'UNIT INSTALASI',
                'JENIS PELAYANAN',
                'TANGGAL AWAL',
                'TANGGAL AKHIR',
                '% DIJAMIN',
				'Rp DIJAMIN',
				'% CS',
				'Rp CS',
				'% SUBSIDI',
				'Rp SUBSIDI',
				'Rp JS.RS',
				'Rp JS.BHP',
				'Rp JS.ALAT',
				'Rp JP.OPR',
				'Rp JP.ANS',
				'Rp JP.PRMDK',
				'STATUS JAMIN'
            ],
            columns: [
                //{data: 'MPLYD_KODE', type: 'text', readOnly: true},
                {data: 'RCB_NAMA', type: 'autocomplete',source:arrCaraBayar,readOnly:true,strict:true},                
                {data: 'MINS_NAMA', type: 'autocomplete',source:arrInstalasi,readOnly:true,strict:true},
                {data: 'RKPL_NAMA', type: 'autocomplete',source:arrPelayanan,readOnly:true,strict:true},
                {data: 'MPLYD_TGL_AWAL', type: 'date',dateFormat: 'dd-mm-yy',readOnly:true,allowInvalid: false},
                {data: 'MPLYD_TGL_AKHIR', type: 'date',dateFormat: 'dd-mm-yy',readOnly:true},
                {data: 'MPLYD_PERSEN_DIJAMIN', type: 'text',readOnly:true},
				{data: 'MPLYD_NOMINAL_DIJAMIN',  type: 'numeric',language:'id',format:'0,0.00',readOnly:true},
				{data: 'MPLYD_PERSEN_CS', type: 'text',readOnly:true},
				{data: 'MPLYD_NOMINAL_CS', type: 'numeric',language:'id',format:'0,0.00',readOnly:true},
				{data: 'MPLYD_PERSEN_SUBSIDI', type: 'text',readOnly:true},
				{data: 'MPLYD_NOMINAL_SUBSIDI', type: 'numeric',language:'id',format:'0,0.00',readOnly:true},
				{data: 'MPLYD_NOMINAL_JSRS', type: 'numeric',language:'id',format:'0,0.00',readOnly:true},
				{data: 'MPLYD_NOMINAL_JSBHP', type: 'numeric',language:'id',format:'0,0.00',readOnly:true},
				{data: 'MPLYD_NOMINAL_JSALAT', type: 'numeric',language:'id',format:'0,0.00',readOnly:true},
				{data: 'MPLYD_NOMINAL_JPOPERATOR', type: 'numeric',language:'id',format:'0,0.00',readOnly:true},
				{data: 'MPLYD_NOMINAL_JPANESTHESI', type: 'numeric',language:'id',format:'0,0.00',readOnly:true},
				{data: 'MPLYD_NOMINAL_JPPARAMEDIK', type: 'numeric',language:'id',format:'0,0.00',readOnly:true},
				{data: 'MPLYD_STATUS_JAMIN', type: 'autocomplete',source:status_jamin,strict: false,readOnly:true}
            ],
            cells: function(row, col, prop) {
                this.renderer = hotRenderPelayananDijamin;
            }
        });
        $hotPlyDijaminInstance = $hotPlyDijamin.handsontable('getInstance');
}

function loadNewData(key)
{
	$.ajax({
		url: "<?php echo site_url('master/mst_ply_dijamin/loadSettingMasterPelayanan') ?>",
		type: 'post',
		dataType: 'json',
		data:'newData=1&key='+key,
		beforeSend: function() {
			$('#loading').modal('show');
		},
		success: function(response) {			
			if (response['valid'] === true){
				$.each(response['data'],function(index,val){
					this.MPLYD_STATUS_JAMIN = status_jamin_obj[val.MPLYD_STATUS_JAMIN]
				});
				$hotPlyDijaminInstance.loadData(response['data']);	
			} else {
				$hotPlyDijaminInstance.loadData([]);
				bootbox.alert('Data tidak valid, silahkan mengulangi pencarian');
			}					
		},
		complete: function() {
			$('#loading').modal('hide');
		}
	});
}

function loadDataSettingPelayananDijamin(key,edit) 
{
	$.ajax({
		url: "<?php echo site_url('master/mst_ply_dijamin/loadSettingMasterPelayanan') ?>",
		type: 'post',
		dataType: 'json',
		data:'key='+key+'&edit='+edit,
		beforeSend: function() {
			$('#loading').modal('show');
		},
		success: function(response) {			
			if (response['valid'] === true){
				$.each(response['data'],function(index,val){
					this.MPLYD_STATUS_JAMIN = status_jamin_obj[val.MPLYD_STATUS_JAMIN]
				});
				$hotPlyDijaminInstance.loadData(response['data']);	
			} else {
				$hotPlyDijaminInstance.loadData([]);
				bootbox.alert('Data tidak valid, silahkan mengulangi pencarian');
			}					
		},
		complete: function() {
			$('#loading').modal('hide');
		}
	});
}

function renderToRupiah(instance, td, row, col, prop, value, cellProperties) {
	return toRp(value);
};

function isFloatNumber(number){    
	var regExp ="^\\d+(\\.\\d+)?$";
	return number.match(regExp);
}

function toRp(v){
    var rev     = parseInt(v, 10).toString().split('').reverse().join('');
    var rev2    = '';
    for(var i = 0; i < rev.length; i++){
        rev2  += rev[i];
        if((i + 1) % 3 === 0 && i !== (rev.length - 1)){
            rev2 += '.';
        }
    }
    return rev2.split('').reverse().join('') + ',00';
}

</script>

