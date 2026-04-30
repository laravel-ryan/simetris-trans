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

.toupper {
	text-transform: uppercase;
}
</style>

<!-- Loader -->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
    </div>
</div>
<!-- end loader -->

<div class="row-fluid">
    <span class="blinker right toupper">Seting Pelayanan Perawatan Fasilitas</span>
</div>

<div class="row-fluid">
	<div class="bs-docs-example">
		<form id="inputFormPencarian" method="POST">
			<input type="text" name="key" placeholder="Cari Jenis Pegawai" id="kataKunci" class="input-medium">
			<button style="margin-top: -0px;" class="btn" id="btnSearch" type="button">Cari</button>
			<button style="margin-top: -0px;" class="btn" id="btnRefresh" type="button">Refresh</button>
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
			    <button type="button" id="btnTambah" class="btn btn-primary">
			        <i class="icon-white fa fa-plus"></i>Tambah
			    </button>
			    <button type="button" id="btnUbah" class="btn btn-warning">
			        <i class="icon-white fa fa-pencil"></i>Ubah
			    </button>
			    <button type="button" id="btnBatal" class="btn btn-danger" disabled="">
			        <i class="icon-white fa fa-times"></i>Batal
			    </button>
			    <button type="button" id="btnSimpan" class="btn btn-success" disabled="">
			        <i class="icon-white fa fa-floppy-o"></i>Simpan
			    </button>
			</div>
		</div>
		<br>
		<div class="row-fluid">
			<div class="row-fluid wrapper-judul btn-success">
		    	<h4 class="judul" style="color:#FFFFFF">Seting Pelayanan Perawatan Fasilitas</h4>
		        <div style="clear:both;"></div>
		    </div>
		</div>

		<div class="row-fluid">
			<div id="hotPerawatanFasilitas"></div> 
		</div>

		<br><br>

	</form>
</div>

<script type="text/javascript">
<?php 
/**
 * Init variabel array dan object
 * @type {[type]}
 */
foreach($var as $namaVariabel=>$value){
	echo " var $namaVariabel = $value; \n";
}
?>

var btnSearch 	= $('button#btnSearch');
var btnTambah 	= $('button#btnTambah');
var btnUbah 	= $('button#btnUbah');
var btnSimpan 	= $('button#btnSimpan');
var btnBatal	= $('button#btnBatal');
var btnRefresh 	= $('button#btnRefresh');

var $hotPerawatanFasilitas = $('#hotPerawatanFasilitas');
var $hotPerawatanFasilitasInstance;

var count = 0;

var dataSchema = {
					MPLYF_KODE:null,
					RCB_NAMA:null,
					RCB_KODE:null,
					MINS_NAMA:null,
					MINS_KODE:null,
					RJPG_NAMA:null,
					RJPG_KODE:null,
					RGPG_NAMA:null,
					RGPG_KODE:null,
					RHPST_NAMA:null,
					RHPST_KODE:null,
					RKLS_NAMA:null,
					RKLS_KODE:null,
					RKPL_NAMA:null,
					RKPL_KODE:null,
					MPLYF_TGL_AWAL:null,
					MPLYF_TGL_AKHIR:null,
					MPLYF_PERSEN_JSRS:null,
					MPLYF_PERSEN_JSBHP:null,
					MPLYF_PERSEN_JSALAT:null,
					MPLYF_PERSEN_JPPARAMEDIK:null,
					MPLYF_PERSEN_JPOPERATOR:null,
					MPLYF_PERSEN_JPANESTHESI:null,
					EDITED:null,
					MODE:'grid'
				 }
var columnHeaders = [
						'CARA BAYAR',
						'UNIT INSTALASI',
						'JENIS PEGAWAI',
						'GOLONGAN PEGAWAI',
						'HUBUNGAN PESERTA',
						'KELAS FASILITAS',
						'JENIS PELAYANAN',
						'TANGGAL AWAL',
						'TANGGAL AKHIR',
						'% FAS JS.RS',
						'% FAS JS.BHP',
						'% FAS JS.ALAT',
						'% FAS JP.OPR',
						'% FAS JP.ANS',
						'% FAS JP.PRMDK'
					]
var columns = [
				{
					data: 'RCB_NAMA',
					type: 'autocomplete',
					readOnly:true,
					source: r_caraBayar,
					strict:true 
				},{
					data: 'MINS_NAMA',
					type: 'autocomplete',
					readOnly:true,
					source: r_unitInstalasi,
					strict:true 
				},{
					data: 'RJPG_NAMA',
					type: 'autocomplete',
					readOnly:true,
					source: r_jenisPegawai,
					strict:true 
				},{
					data: 'RGPG_NAMA',
					type: 'autocomplete',
					readOnly:true,
					source: r_golonganPegawai,
					strict:true 
				},{
					data: 'RHPST_NAMA',
					type: 'autocomplete',
					readOnly:true,
					source: r_hubunganPeserta,
					strict:true 
				},{
					data: 'RKLS_NAMA',
					type: 'autocomplete',
					readOnly:true,
					source: r_kelas,
					strict:true 
				},{
					data: 'RKPL_NAMA',
					type: 'autocomplete',
					readOnly:true,
					source: r_kategoriPelayanan,
					strict:true 
				},{
					data: 'MPLYF_TGL_AWAL',
					type: 'date',
					dateFormat: 'dd-mm-yy',
					readOnly:true,
					allowInvalid: false
				},{
					data: 'MPLYF_TGL_AKHIR',
					type: 'date',
					dateFormat: 'dd-mm-yy',
					readOnly:true,
					allowInvalid: false
				},{
					data: 'MPLYF_PERSEN_JSRS', 
					type: 'text',
					readOnly:true
				},{
					data: 'MPLYF_PERSEN_JSBHP', 
					type: 'text',
					readOnly:true
				},{
					data: 'MPLYF_PERSEN_JSALAT', 
					type: 'text',
					readOnly:true
				},{
					data: 'MPLYF_PERSEN_JPOPERATOR', 
					type: 'text',
					readOnly:true
				},{
					data: 'MPLYF_PERSEN_JPANESTHESI', 
					type: 'text',
					readOnly:true
				},{
					data: 'MPLYF_PERSEN_JPPARAMEDIK', 
					type: 'text',
					readOnly:true
				}
			 ]

$(document).ready(function(){

	initHotPerawatanFasilitas();
	loadDataPerawatanFasilitas();

	//Triger tambah data
	btnTambah.on('click',function(){
		btnBatal.prop('disabled',false);
		$hotPerawatanFasilitas.handsontable('alter','insert_row',0,1);
	});

	//Triger Ubah data
	btnUbah.on('click',function(){
		count = 0;
		var kataKunci = $('#kataKunci').val();
		loadDataPerawatanFasilitas(kataKunci,'edit');		
	});

	//Triger Simpan data
	btnSimpan.on('click',function(){
		count = 0;
		savePerawatanFasilitas();
		return false;
	});

	//Triger Batal operasi
	btnBatal.on('click',function(){
		count = 0;
		var kataKunci = $('#kataKunci').val();
		loadDataPerawatanFasilitas(kataKunci,'grid');
		btnBatal.prop('disabled',true);
		btnSimpan.prop('disabled',true);
	});

	//Triger Search Data
	btnSearch.on('click',function(){
		count = 0;
		var kataKunci = $('#kataKunci').val();
		if( kataKunci !== '' ){
			loadDataPerawatanFasilitas(kataKunci);
		}
	});

	//Triger refresh data
	btnRefresh.on('click',function(){
		loadDataPerawatanFasilitas();
		return false;
	});

});

/**
 * Init Handsontable
 * @return
 */
function initHotPerawatanFasilitas()
{
	$hotPerawatanFasilitas.handsontable(
	{
		data: [],
        rowHeaders: true,
        readOnly: false,
        autoWrapRow: true,
        minRows: 0,
        scrollV: 'auto',
        stretchH :'all',
        minSpareRows: 0,
        fillHandle: false,
        multiSelect: false,
        removeRowPlugin: true,
        currentRowClassName: 'currentRow',
        colWidths: [200,200,180,140,200,150,100,90,90,80,80,80,80,80,80],
        enterMoves: function(evt) {
            if (evt.ctrlKey || evt.altKey) {
                return {row: 0, col: 0};
            } else {
                return {row: 0, col: 1};
            };
        },
        afterChange: function(chg, src) {
        	afterChangeAction(chg, src);
        },
        afterSelection: function (r, c, r2, c2) {
			hotPerawatanFasilitas = $hotPerawatanFasilitas.handsontable('getSelected');
		},
		afterCreateRow: function(index,num){
			count+=1;			
			for(i=0;i<count;i++)
			{
				$hotPerawatanFasilitas.handsontable('getCellMeta',i,0).readOnly = false;
				$hotPerawatanFasilitas.handsontable('getCellMeta',i,1).readOnly = false;
				$hotPerawatanFasilitas.handsontable('getCellMeta',i,2).readOnly = false;
				$hotPerawatanFasilitas.handsontable('getCellMeta',i,3).readOnly = false;
				$hotPerawatanFasilitas.handsontable('getCellMeta',i,4).readOnly = false;
				$hotPerawatanFasilitas.handsontable('getCellMeta',i,5).readOnly = false;
				$hotPerawatanFasilitas.handsontable('getCellMeta',i,6).readOnly = false;
				$hotPerawatanFasilitas.handsontable('getCellMeta',i,7).readOnly = false;
				$hotPerawatanFasilitas.handsontable('getCellMeta',i,8).readOnly = false;
				$hotPerawatanFasilitas.handsontable('getCellMeta',i,9).readOnly = false;
				$hotPerawatanFasilitas.handsontable('getCellMeta',i,10).readOnly = false;
				$hotPerawatanFasilitas.handsontable('getCellMeta',i,11).readOnly = false;
				$hotPerawatanFasilitas.handsontable('getCellMeta',i,12).readOnly = false;
				$hotPerawatanFasilitas.handsontable('getCellMeta',i,13).readOnly = false;
				$hotPerawatanFasilitas.handsontable('getCellMeta',i,14).readOnly = false;
				$hotPerawatanFasilitas.handsontable('setDataAtRowProp',i,'MODE','new','manual');
			}			
		},
		enterBeginsEditing: false,
        height: 380,
        width: function(){
        	return $hotPerawatanFasilitas.width();
        },
        columnSorting: false,
        dataSchema: dataSchema,
        colHeaders: columnHeaders,
        columns: columns,
        cells: function(row, col, prop) {
            this.renderer = renderHotPerawatanFasilitas;
        }
	});
	$hotPerawatanFasilitasInstance = $hotPerawatanFasilitas.handsontable('getInstance');
}

/**
 * Load data dari db
 * @param  String key  Kata kunci pencarian
 * @param  String mode Mode reload data 'edit' => Ubah data, 'grid' => Load grid data
 * @return Json 
 */
function loadDataPerawatanFasilitas(key,mode)
{
	if( typeof(key) != 'undefined' ){
		var keyword = key;
	}else{
		var keyword = '';
	}

	if( typeof(mode) == 'undefined' || mode == '' ){
		mode = 'grid';
	}

	$.ajax({
		url:'<?php echo site_url('master/mst_plyrwt_fasilitas/loadDataPerawatanFasilitas'); ?>',
		type:'post',
		dataType:'json',
		data:'keyword='+keyword+'&mode='+mode,
		beforeSend: function() {
			$('#loading').modal('show');
		},
		success: function(response) {			
			if (response['valid'] === true){
				$hotPerawatanFasilitasInstance.loadData(response['data']);	
			} else {
				$hotPerawatanFasilitasInstance.loadData([]);
				bootbox.alert('Data tidak valid, silahkan mengulangi pencarian');
			}					
		},
		complete: function() {
			$('#loading').modal('hide');
		}
	});
}

/**
 * Simpan Data baru/Perubahan Perawatan Fasilitas
 * @return
 */
function savePerawatanFasilitas()
{
	var kataKunci = $('#kataKunci').val();
	$.ajax({
		url:'<?php echo site_url('master/mst_plyrwt_fasilitas/savePerawatanFasilitas');?>',
		data:{ post:$hotPerawatanFasilitasInstance.getData() },
		type:'post',
		dataType:'json',
		beforeSend: function() {
			$('#loading').modal('show');
		},
		success: function(response)
		{
			if( response.status == 1){
				btnBatal.prop('disabled',true);
				btnSimpan.prop('disabled',true);
				$('#notifikasi').removeClass('alert-danger').removeClass('alert-info').addClass('alert-success');
				$('p#notifTeks').text(response.msg);
				loadDataPerawatanFasilitas(kataKunci,'grid');					
			}else{
				$('#notifikasi').removeClass('alert-info').addClass('alert-danger');
				$('p#notifTeks').text(response.msg);
				if( response.refresh == 1 ){
					loadDataPerawatanFasilitas();
				}
			}			
		},
		complete: function() {
			$('#loading').modal('hide');
		}
	}).always(function() {
		$('p#notifJudul').text('Informasi');
		$('#notifikasi').fadeIn('500');
		$('#loading').modal('hide');
		window.setTimeout("$('#notifikasi').fadeOut('500')",5000);
	});
	return false;
}

/**
 * After Change Action
 * @param  Array chg 
 * @param  String src
 * @return 
 */
function afterChangeAction(chg,src)
{
	if( src === 'edit' )
	{
		btnSimpan.prop('disabled',false);
		btnBatal.prop('disabled',false);

		if( chg )
		{
			var field 	= chg[0][1];
			var row 	= chg[0][0];
			var value 	= chg[0][3];

			switch(field)
			{
				case 'RCB_NAMA':
					var explode = value.split(' | ');
					var caraBayarId = explode[1];
					$hotPerawatanFasilitas.handsontable('setDataAtRowProp',row,'RCB_KODE',caraBayarId,'manual');
				break;

				case 'MINS_NAMA':
					var unitInstalasiId = o_unitInstalasi[value];
					$hotPerawatanFasilitas.handsontable('setDataAtRowProp',row,'MINS_KODE',unitInstalasiId,'manual');
				break;

				case 'RJPG_NAMA':
					var jenisPegawaiId = o_jenisPegawai[value];
					$hotPerawatanFasilitas.handsontable('setDataAtRowProp',row,'RJPG_KODE',jenisPegawaiId,'manual');
				break;

				case 'RGPG_NAMA':
					var golonganPegawaiId = o_golonganPegawai[value];
					$hotPerawatanFasilitas.handsontable('setDataAtRowProp',row,'RGPG_KODE',golonganPegawaiId,'manual');
				break;

				case 'RHPST_NAMA':
					var hubunganPesertaId = o_hubunganPeserta[value];
					$hotPerawatanFasilitas.handsontable('setDataAtRowProp',row,'RHPST_KODE',hubunganPesertaId,'manual');
				break;				

				case 'RKLS_NAMA':
					var kelasId = o_kelas[value];
					$hotPerawatanFasilitas.handsontable('setDataAtRowProp',row,'RKLS_KODE',kelasId,'manual');
				break;

				case 'RKPL_NAMA':
					var kategoriPelayananId = o_kategoriPelayanan[value];
					$hotPerawatanFasilitas.handsontable('setDataAtRowProp',row,'RKPL_KODE',kategoriPelayananId,'manual');
				break;

				case 'MPLYF_PERSEN_JSRS':
					if( value == '' || !isFloatNumber(value) ){
						var persen = 0;
					}else if( value > 100 ){
						var persen = 100;
					}else{
						var persen = value;
					}
					$hotPerawatanFasilitas.handsontable('setDataAtRowProp',row,'MPLYF_PERSEN_JSRS',persen,'manual');

				break;

				case 'MPLYF_PERSEN_JSBHP':
					if( value == '' || !isFloatNumber(value) ){
						var persen = 0;
					}else if( value > 100 ){
						var persen = 100;
					}else{
						var persen = value;
					}
					$hotPerawatanFasilitas.handsontable('setDataAtRowProp',row,'MPLYF_PERSEN_JSBHP',persen,'manual');
				break;

				case 'MPLYF_PERSEN_JSALAT':
					if( value == '' || !isFloatNumber(value) ){
						var persen = 0;
					}else if( value > 100 ){
						var persen = 100;
					}else{
						var persen = value;
					}
					$hotPerawatanFasilitas.handsontable('setDataAtRowProp',row,'MPLYF_PERSEN_JSALAT',persen,'manual');
				break;

				case 'MPLYF_PERSEN_JPOPERATOR':
					if( value == '' || !isFloatNumber(value) ){
						var persen = 0;
					}else if( value > 100 ){
						var persen = 100;
					}else{
						var persen = value;
					}
					$hotPerawatanFasilitas.handsontable('setDataAtRowProp',row,'MPLYF_PERSEN_JPOPERATOR',persen,'manual');
				break;

				case 'MPLYF_PERSEN_JPANESTHESI':
					if( value == '' || !isFloatNumber(value) ){
						var persen = 0;
					}else if( value > 100 ){
						var persen = 100;
					}else{
						var persen = value;
					}
					$hotPerawatanFasilitas.handsontable('setDataAtRowProp',row,'MPLYF_PERSEN_JPANESTHESI',persen,'manual');
				break;

				case 'MPLYF_PERSEN_JPPARAMEDIK':
					if( value == ''  || !isFloatNumber(value) ){
						var persen = 0;
					}else if( value > 100 ){
						var persen = 100;
					}else{
						var persen = value;
					}
					$hotPerawatanFasilitas.handsontable('setDataAtRowProp',row,'MPLYF_PERSEN_JPPARAMEDIK',persen,'manual');
				break;
				
			}

			var mode = $hotPerawatanFasilitas.handsontable('getDataAtRowProp',row,'MODE');
			if( mode !== 'new' ){
				$hotPerawatanFasilitas.handsontable('setDataAtRowProp',row,'EDITED',1,'manual');
			}
		}
	}
}

/**
 * Render cell
 * @param  {[type]} instance       [description]
 * @param  {[type]} td             [description]
 * @param  {[type]} row            [description]
 * @param  {[type]} col            [description]
 * @param  {[type]} prop           [description]
 * @param  {[type]} value          [description]
 * @param  {[type]} cellProperties [description]
 * @return {[type]}                [description]
 */
function renderHotPerawatanFasilitas(instance, td, row, col, prop, value, cellProperties)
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
		td.style.color='#777777';
	};

	var cellsMode = $hotPerawatanFasilitas.handsontable('getDataAtRowProp',row,'MODE');
	if( cellsMode === 'edit' )
	{
		if( 
			prop === 'MPLYF_PERSEN_JSRS' || 
			prop === 'MPLYF_PERSEN_JSBHP' || 
			prop === 'MPLYF_PERSEN_JSALAT' || 
			prop === 'MPLYF_PERSEN_JPOPERATOR' || 
			prop === 'MPLYF_PERSEN_JPANESTHESI' || 
			prop === 'MPLYF_PERSEN_JPPARAMEDIK' ||
			prop === 'MPLYF_TGL_AWAL' ||
			prop === 'MPLYF_TGL_AKHIR'
		  )
		{
			cellProperties.readOnly = false;
		}else{
			cellProperties.readOnly = true;
		}
	}

	if( cellsMode === 'grid' ){
		cellProperties.readOnly = true;
	}
}

/**
 * Check is float number
 * @param  {int}  number [description]
 * @return {Boolean}        [description]
 */
function isFloatNumber(number){    
	var regExp ="^\\d+(\\.\\d+)?$";
	return number.match(regExp);
}

</script>
