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
    <span class="blinker right">SETTING PERAWATAN DIJAMIN</span>
</div>

<div class="row-fluid">
	<div class="bs-docs-example">
		<form id="inputFormPencarian" method="POST">
			<input type="text" name="key" placeholder="Cari Unit Instalasi" id="kataKunci" class="input-medium">
			<button style="margin-top: -0px;" class="btn" id="search" type="button">Cari</button>
			<button style="margin-top: -0px;" class="btn" id="refresh" type="button">Refresh</button>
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
			    <button type="button" id="inputTambahData" class="btn btn-primary">
			        <i class="icon-white fa fa-plus"></i>Tambah
			    </button>
			    <button type="button" id="inputUbahData" class="btn btn-warning">
			        <i class="icon-white fa fa-pencil"></i>Ubah
			    </button>
			    <button type="button" id="inputBatal" class="btn btn-danger" disabled="">
			        <i class="icon-white fa fa-times"></i>Batal
			    </button>
			    <button type="submit" id="inputSimpan" class="btn btn-success" disabled="">
			        <i class="icon-white fa fa-floppy-o"></i>Simpan
			    </button>
			</div>
		</div>
		<br>
		<div class="row-fluid">
			<div class="row-fluid wrapper-judul btn-success">
		    	<h4 class="judul" style="color:#FFFFFF">Rincian Perawatan Dijamin</h4>
		        <div style="clear:both;"></div>
		    </div>
		</div>

		<div class="row-fluid">
			<div id="hotPerawatanDijamin"></div> 
		</div>

		<br><br>

	</form>
</div>

<script type="text/javascript">

var $hotPerawatanDijamin = $('#hotPerawatanDijamin');
var $hotPerawatanDijaminInstance;

var btnTambah = $('button#inputTambahData');
var btnSimpan = $('button#inputSimpan');
var btnBatal = $('button#inputBatal');
var btnUbah = $('button#inputUbahData');
var btnRefresh = $('button#refresh');
var btnSearch = $('button#search');

var kataKunci = $('#kataKunci').val();
var refGolonganPeserta = <?php echo $refGolonganPeserta; ?>;
var arrGolonganPeserta = <?php echo $arrGolonganPeserta; ?>;
var refKelas = <?php echo $refKelas; ?>;
var arrKelas = <?php echo $arrKelas; ?>;
var refCaraBayar = <?php echo $refCaraBayar;?>;
var refUnitInstalasi = <?php echo $refUnitInstalasi; ?>;

var setReadOnlyCells = true;

var dataSchema = {
					MPLYD_KODE:null,
					RCB_NAMA:null,
	                MINS_NAMA:null,
	                RGP_NAMA:null,
	                RKLS_NAMA:null,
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
					MPLYD_NOMINAL_JPANESTHESI:0,
					MPLYD_NOMINAL_JPPARAMEDIK:0,
					KODE_CARA_BAYAR:null,
					KODE_UNIT_INSTALASI:null,
					KODE_GOLONGAN_PESERTA:null,
					KODE_KELAS_PERAWATAN:null,
					EDITED:null,
					NEW_ROW:'1',
					CELLS_MODE: null
				};
var colHeaders = [
	                'CARA BAYAR',
	                'UNIT INSTALASI',
	                'GOL PESERTA',
	                'KELAS PERAWATAN',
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
					'Rp JP.PRMDK'
	            ];
var columns =	[					
					{
						data: 'RCB_NAMA',
						type: 'autocomplete',
						readOnly:true,
						source: refCaraBayar,
						strict:true               
					},	
					{
						data: 'MINS_NAMA',
						type: 'autocomplete',
						readOnly:true,
						source: refUnitInstalasi,
						strict:true               
					},					
					{
						data: 'RGP_NAMA', 
						type: 'autocomplete',
						readOnly: true,
						source: arrGolonganPeserta,
						strict:true
					},
					{
						data: 'RKLS_NAMA', 
						type: 'autocomplete',
						readOnly:true,
						source: arrKelas,
						strict:true
					},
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
					{data: 'MPLYD_NOMINAL_JPPARAMEDIK', type: 'numeric',language:'id',format:'0,0.00',readOnly:true}
				]	

$(document).ready(function(){

	initHotPerawatanDijamin();
	loadDataPerawatanDijamin();

	btnUbah.on('click',function(){
		var kataKunci = $('#kataKunci').val();
		loadDataPerawatanDijamin(kataKunci,1,false);
		btnBatal.prop('disabled',false);
	});

	btnBatal.on('click',function(){
		loadDataPerawatanDijamin(kataKunci,0,false);
		btnBatal.prop('disabled',true);
		btnSimpan.prop('disabled',true);
	});

	btnSimpan.on('click',function(){
		var kataKunci = $('#kataKunci').val();
		saveDataPerawatanDijamin(kataKunci,0,false);
		return false;
	});

	btnTambah.on('click',function(){
		var kataKunci = $('#kataKunci').val();
		loadDataPerawatanDijamin(kataKunci,0,true);
	});

	btnRefresh.on('click',function(){
		$('#kataKunci').val('');
		loadDataPerawatanDijamin('',0,false);
		return false;
	});

	btnSearch.on('click',function(){
		var kataKunci = $('#kataKunci').val();
		loadDataPerawatanDijamin(kataKunci);
		return false;
	});
});



/**
 * Aksi onchange Handsontable cells
 * @param  {[type]} chg [description]
 * @param  {[type]} src [description]
 * @return {[type]}     [description]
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
					var exp = value.split(' | ');
					var caraBayarId = exp[1];
					$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'KODE_CARA_BAYAR',caraBayarId,'manual');
				break;

				case 'MINS_NAMA':
					var exp = value.split(' | ');
					var unitInstalasiId = exp[1];
					$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'KODE_UNIT_INSTALASI',unitInstalasiId,'manual');
				break;

				case 'RGP_NAMA':
					var golPesertaId = refGolonganPeserta[value];
					$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'KODE_GOLONGAN_PESERTA',golPesertaId,'manual');
				break;

				case 'RKLS_NAMA':
					var refKelasId = refKelas[value];
					$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'KODE_KELAS_PERAWATAN',refKelasId,'manual');
				break;

				case 'MPLYD_PERSEN_SUBSIDI':

					if( value == '' ){
						var persen = 0;
					}else if( value > 100 ){
						var persen = 100;
					}else{
						var persen = value;
					}

					$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'MPLYD_PERSEN_SUBSIDI',persen,'manual');
					$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_SUBSIDI',0,'manual');

				break;

				case 'MPLYD_NOMINAL_SUBSIDI':
					if( value > 0 )
					{
						$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'MPLYD_PERSEN_SUBSIDI',0,'manual');
						$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_SUBSIDI',value,'manual');
					}
				break;

				case 'MPLYD_PERSEN_CS':
					if( value == '' ){
						var persen = 0;
					}else if( value > 100 ){
						var persen = 100;
					}else{
						var persen = value;
					}

					$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'MPLYD_PERSEN_CS',persen,'manual');
					$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_CS',0,'manual');
				break;

				case 'MPLYD_NOMINAL_CS':
					if( value > 0 )
					{
						$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'MPLYD_PERSEN_CS',0,'manual');
						$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_CS',value,'manual');
					}
				break;


				case 'MPLYD_PERSEN_SUBSIDI':
					if( value == '' ){
						var persen = 0;
					}else if( value > 100 ){
						var persen = 100;
					}else{
						var persen = value;
					}

					$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'MPLYD_PERSEN_SUBSIDI',persen,'manual');
					$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_SUBSIDI',0,'manual');
				break;

				case 'MPLYD_NOMINAL_SUBSIDI':
					if( value > 0 )
					{
						$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'MPLYD_PERSEN_SUBSIDI',0,'manual');
						$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_SUBSIDI',value,'manual');
					}
				break;

				case 'MPLYD_PERSEN_DIJAMIN':
					if( value == '' ){
						var persen = 0;
					}else if( value > 100 ){
						var persen = 100;
					}else{
						var persen = value;
					}

					$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'MPLYD_PERSEN_DIJAMIN',persen,'manual');
					$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_DIJAMIN',0,'manual');

					$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_JSRS',0,'manual');
					$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_JSBHP',0,'manual');
					$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_JSALAT',0,'manual');
					$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_JPOPERATOR',0,'manual');
					$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_JPANESTHESI',0,'manual');
					$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_JPPARAMEDIK',0,'manual');

				break;

				case 'MPLYD_NOMINAL_JSRS':
				case 'MPLYD_NOMINAL_JSBHP':
				case 'MPLYD_NOMINAL_JSALAT':
				case 'MPLYD_NOMINAL_JPOPERATOR':
				case 'MPLYD_NOMINAL_JPANESTHESI':
				case 'MPLYD_NOMINAL_JPPARAMEDIK':

					var tot = 0;
					var s = $hotPerawatanDijamin.handsontable('getDataAtRowProp',row,'MPLYD_NOMINAL_JSRS');
					var p = $hotPerawatanDijamin.handsontable('getDataAtRowProp',row,'MPLYD_NOMINAL_JSBHP');
					var t = $hotPerawatanDijamin.handsontable('getDataAtRowProp',row,'MPLYD_NOMINAL_JSALAT');
					var r = $hotPerawatanDijamin.handsontable('getDataAtRowProp',row,'MPLYD_NOMINAL_JPOPERATOR');
					var i = $hotPerawatanDijamin.handsontable('getDataAtRowProp',row,'MPLYD_NOMINAL_JPANESTHESI');
					var k = $hotPerawatanDijamin.handsontable('getDataAtRowProp',row,'MPLYD_NOMINAL_JPPARAMEDIK');

					tot += parseInt(s)+parseInt(p)+parseInt(t)+parseInt(r)+parseInt(i)+parseInt(k);

					$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'MPLYD_NOMINAL_DIJAMIN',tot,'manual');
					if(tot > 0){
						$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'MPLYD_PERSEN_DIJAMIN',0,'manual');
					}

				break;
			}

			var isNewRow = $hotPerawatanDijamin.handsontable('getDataAtRowProp',row,'NEW_ROW');
			if( isNewRow != 1 ){
				$hotPerawatanDijamin.handsontable('setDataAtRowProp',row,'EDITED',1,'manual');
			}
		}
	}
}

/**
 * Load JSON Perawtan dijamin
 * @param  string key
 * @param  int edit
 */
function loadDataPerawatanDijamin(key,edit,new_row)
{
	if( new_row === true ){
		var is_new = '1';
	}else{
		var is_new = '';
	}

	$.ajax({
		url: "<?php echo site_url('master/mst_prwt_dijamin/loadPerawatanDijamin') ?>",
		type: 'post',
		dataType: 'json',
		data:'key='+key+'&edit='+edit+'&new_row='+is_new,
		beforeSend: function() {
			$('#loading').modal('show');
		},
		success: function(response) {			
			if (response['valid'] === true){
				$hotPerawatanDijaminInstance.loadData(response['data']);	
			} else {
				$hotPerawatanDijaminInstance.loadData([]);
				bootbox.alert('Data tidak valid, silahkan mengulangi pencarian');
			}					
		},
		complete: function() {
			$('#loading').modal('hide');
		}
	});
}


function saveDataPerawatanDijamin()
{
	var kataKunci = $('#kataKunci').val();
	$.ajax({
		url: '<?php echo site_url('master/mst_prwt_dijamin/savePerawatanDijamin'); ?>',
		data:{data_dijamin: $hotPerawatanDijaminInstance.getData(),key:kataKunci},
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
				loadDataPerawatanDijamin(kataKunci,0);					
			}else{
				$('#inputSimpan, #inputBatal').prop('disabled',true);
				$('#notifikasi').removeClass('alert-info').addClass('alert-danger');
				$('p#notifTeks').text(response.msg);
				if( response.refresh == 1 ){
					loadDataPerawatanDijamin(kataKunci,0);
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
		window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
	});
}

/**
 * Inisialisasi Handsontable
 * @return 
 */
function initHotPerawatanDijamin()
{
	$hotPerawatanDijamin.handsontable(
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
        colWidths: [250, 300,200,180,100,100,100,100,100,100,100,100,100,100,100,100,100,100],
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
			hotPerawatanDijamin = $hotPerawatanDijamin.handsontable('getSelected');
		},
		enterBeginsEditing: false,
        height: 380,
        width: function(){
        	return $hotPerawatanDijamin.width();
        },
        columnSorting: false,
        dataSchema: dataSchema,
        colHeaders: colHeaders,
        columns: columns,
        cells: function(row, col, prop) {
            this.renderer = renderHotPerawatanDijamin;
        }
	});
	$hotPerawatanDijaminInstance = $hotPerawatanDijamin.handsontable('getInstance');
}

/**
 * [renderHotPerawatanDijamin description]
 * @param  instance       [description]
 * @param  td             [description]
 * @param  row            [description]
 * @param  col            [description]
 * @param  prop           [description]
 * @param  value          [description]
 * @param  cellProperties [description]
 */
function renderHotPerawatanDijamin(instance, td, row, col, prop, value, cellProperties)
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
	
	var cellsMode = $hotPerawatanDijamin.handsontable('getDataAtRowProp',row,'CELLS_MODE');
	var isNewRow = $hotPerawatanDijamin.handsontable('getDataAtRowProp',row,'NEW_ROW');

	if( isNewRow === 1 && prop !== 'MPLYD_NOMINAL_DIJAMIN'  ){		
		cellProperties.readOnly = false;
		td.style.backgroundColor = '#FEFDC2';
	}else{
		cellProperties.readOnly = true;
	}

	if( prop !== 'RCB_NAMA' && prop !== 'MINS_NAMA' && prop !== 'RKLS_NAMA' && prop != 'RGP_NAMA' && prop != 'MPLYD_NOMINAL_DIJAMIN' ){
		if( cellsMode == 'edit' ){
			cellProperties.readOnly = false;
		}
	}

}
</script>