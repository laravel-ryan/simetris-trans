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
    <span class="blinker right">DISPENSASI FASILITAS PEGAWAI</span>
</div>

<div class="row-fluid">
	<div class="bs-docs-example">
		<form method="post" action="">
			<div class="input-group">
				<input type="text" class="form-control" id="kataKunci" placeholder="Cari Jenis Pegawai ">
				<span class="input-group-btn">
					<button class="btn btn-primary" type="button" id="inputSearch">Cari</button>
					<button class="btn btn-info" type="button" id="inputRefresh">Refresh</button>
				</span>
			</div>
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

<form method="post">
	<div class="row-fluid">
		<div class="btn-group">
		    <button type="button" id="inputTambah" class="btn btn-primary">
		        <i class="icon-white fa fa-plus"></i>Tambah
		    </button>

		    <button type="button" id="inputUbah" class="btn btn-info">
		        <i class="icon-white fa fa-pencil"></i>Ubah
		    </button>

		    <button type="button" id="inputSimpan" class="btn btn-success" disabled>
		        <i class="icon-white fa fa-floppy-o"></i>Simpan
		    </button>
		    
		    <button type="button" id="inputBatal" class="btn btn-danger" disabled>
		        <i class="icon-white fa fa-times"></i>Batal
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
		<div id="hotFasilitasPegawai"></div>
	</div>

	<br><br>
</form>


<script type="text/javascript">

var btnTambah 	= $('#inputTambah');
var btnSimpan 	= $('#inputSimpan');
var btnUbah 	= $('#inputUbah');
var btnBatal 	= $('#inputBatal');
var btnSearch 	= $('#inputSearch');
var btnRefresh 	= $('#inputRefresh');

var $hotFasilitasPegawai = $('#hotFasilitasPegawai');
var $hotFasilitasPegawaiInstance;

var r_caraBayar 		= <?php echo $r_caraBayar; ?>;
var o_caraBayar 		= <?php echo $o_caraBayar; ?>;
var r_jenisPegawai 		= <?php echo $r_jenisPegawai; ?>;
var o_jenisPegawai 		= <?php echo $o_jenisPegawai; ?>;
var r_hubunganPeserta 	= <?php echo $r_hubunganPeserta; ?>;
var o_hubunganPeserta 	= <?php echo $o_hubunganPeserta; ?>;
var r_golonganPegawai 	= <?php echo $r_golonganPegawai; ?>;
var o_golonganPegawai 	= <?php echo $o_golonganPegawai; ?>;
var r_refKelas 			= <?php echo $r_refKelas; ?>;
var o_refKelas 			= <?php echo $o_refKelas; ?>;

var isReadOnly = true;
var count = 0;

var hotDataSchema = {
						MDFAS_KODE:null,
						RCB_KODE:null,
						RCB_NAMA:null,
						RJPG_KODE:null,
						RJPG_NAMA:null,
						RHPST_KODE:null,
						RHPST_NAMA:null,
						RGPG_KODE:null,
						RGPG_NAMA:null,
						RKLS_KODE:null,
						RKLS_NAMA:null,
						MDFAS_TGL_AWAL:null,
						MDFAS_TGL_AKHIR:null,
						MDFAS_PROSENTASE:null,
						MODE:null,
						DO_EDIT:null
					}
var hotColHeaders = [
						'Cara Bayar',
						'Jenis Pegawai',
						'Hubungan Peserta',
						'Golongan Peserta',
						'Kelas Perawatan',
						'Tanggal Awal',
						'Tanggal Akhir',
						'% Persen'
					]
var hotColumns	=	[
						{
							data:'RCB_NAMA',
							type:'autocomplete',
							readOnly:true,
							source: r_caraBayar,
							strict: true
						},{
							data:'RJPG_NAMA',
							type:'autocomplete',
							readOnly:true,
							source:r_jenisPegawai,
							strict: true
						},{
							data:'RHPST_NAMA',
							type:'autocomplete',
							readOnly:true,
							source:r_hubunganPeserta,
							strict: true
						},{
							data:'RGPG_NAMA',
							type:'autocomplete',
							readOnly:true,
							source:r_golonganPegawai,
							strict: true
						},{
							data:'RKLS_NAMA',
							type:'autocomplete',
							readOnly:true,
							source: r_refKelas,
							strict: true
						},{
							data:'MDFAS_TGL_AWAL',
							type:'date',
							dateFormat: 'dd-mm-yy',
							readOnly:true,
						},{
							data:'MDFAS_TGL_AKHIR',
							type:'date',
							dateFormat: 'dd-mm-yy',
							readOnly:true,
						},{
							data:'MDFAS_PROSENTASE',
							type:'text',
							readOnly:true,
						}
					]

$(document).ready(function(){	

	initHotFasilitasPegawai();
	loadDataFasilitasPegawai();	

	btnSearch.on('click',function(){
		var kataKunci = $('#kataKunci').val();
		loadDataFasilitasPegawai(kataKunci);
		return false;
	});

	btnRefresh.on('click',function(){
		loadDataFasilitasPegawai('');
		$('#kataKunci').val('');
		return false;
	});

	btnTambah.on('click',function(){
		$hotFasilitasPegawai.handsontable('alter','insert_row',0,1);
		btnSimpan.prop('disabled',false);
		return false;
	});

	btnUbah.on('click',function(){
		btnBatal.prop('disabled',false);		
		var kataKunci = $('#kataKunci').val();
		loadDataFasilitasPegawai(kataKunci,'edit');
		// var countRows = $hotFasilitasPegawai.handsontable('countRows');
		// for(j=0;j<countRows;j++)
		// {
		// 	$hotFasilitasPegawai.handsontable('getCellMeta',j,5).readOnly = false;
		// 	$hotFasilitasPegawai.handsontable('getCellMeta',j,6).readOnly = false;
		// 	$hotFasilitasPegawai.handsontable('getCellMeta',j,7).readOnly = false;
		// 	$hotFasilitasPegawai.handsontable('setDataAtRowProp',j,'MODE','edit','manual');
		// }
		return false;
	});

	btnSimpan.on('click',function(){
		saveFasilitasPegawai();
		return false;
	});

	btnBatal.on('click',function(){
		btnBatal.prop('disabled',true);
		btnSimpan.prop('disabled',true);
		loadDataFasilitasPegawai();
	});

});

/**
 * Init Handsontable Fasilitas Pegawai
 * @return
 */
function initHotFasilitasPegawai()
{
	$hotFasilitasPegawai.handsontable(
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
        colWidths: [200, 150,200,100,100,100,100,80],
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
			hotFasilitasPegawai = $hotFasilitasPegawai.handsontable('getSelected');
		},
		afterCreateRow: function(index,num){
			count+=1;			
			for(i=0;i<count;i++)
			{
				$hotFasilitasPegawai.handsontable('getCellMeta',i,0).readOnly = false;
				$hotFasilitasPegawai.handsontable('getCellMeta',i,1).readOnly = false;
				$hotFasilitasPegawai.handsontable('getCellMeta',i,2).readOnly = false;
				$hotFasilitasPegawai.handsontable('getCellMeta',i,3).readOnly = false;
				$hotFasilitasPegawai.handsontable('getCellMeta',i,4).readOnly = false;
				$hotFasilitasPegawai.handsontable('getCellMeta',i,5).readOnly = false;
				$hotFasilitasPegawai.handsontable('getCellMeta',i,6).readOnly = false;
				$hotFasilitasPegawai.handsontable('getCellMeta',i,7).readOnly = false;
				$hotFasilitasPegawai.handsontable('setDataAtRowProp',i,'MODE','new','manual');
			}			
		},
		enterBeginsEditing: false,
        height: 380,
        width: function(){
        	return $hotFasilitasPegawai.width();
        },
        columnSorting: false,
        dataSchema: hotDataSchema,
        colHeaders: hotColHeaders,
        columns: hotColumns,
        cells: function(row, col, prop) {
            this.renderer = renderHotFasilitasPegawai;
        }
	});
	$hotFasilitasPegawaiInstance = $hotFasilitasPegawai.handsontable('getInstance');
}

/**
 * [renderHotFasilitasPegawai description]
 * @param  {[type]} instance       [description]
 * @param  {[type]} td             [description]
 * @param  {[type]} row            [description]
 * @param  {[type]} col            [description]
 * @param  {[type]} prop           [description]
 * @param  {[type]} value          [description]
 * @param  {[type]} cellProperties [description]
 * @return {[type]}                [description]
 */
function renderHotFasilitasPegawai(instance, td, row, col, prop, value, cellProperties)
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

	var cellsMode = $hotFasilitasPegawai.handsontable('getDataAtRowProp',row,'MODE');
	if( cellsMode === 'edit' ){
		if( prop !== 'RCB_NAMA' && prop !== 'RJPG_NAMA' && prop !== 'RHPST_NAMA' && prop !== 'RKLS_NAMA' && prop != 'RGPG_NAMA' ){
			cellProperties.readOnly = false;
		}
	}
	if( cellsMode === 'new' ){
		cellProperties.readOnly = false;
	}

	if( cellsMode === 'grid' ){
		cellProperties.readOnly = true;
	}
	
}


/**
 * After change action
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
					var caraBayarId = o_caraBayar[value];
					$hotFasilitasPegawai.handsontable('setDataAtRowProp',row,'RCB_KODE',caraBayarId,'manual');
				break;

				case 'RJPG_NAMA':
					var jenisPegawaiId = o_jenisPegawai[value];
					$hotFasilitasPegawai.handsontable('setDataAtRowProp',row,'RJPG_KODE',jenisPegawaiId,'manual');
				break;

				case 'RHPST_NAMA':
					var hubunganPesertaId = o_hubunganPeserta[value];
					$hotFasilitasPegawai.handsontable('setDataAtRowProp',row,'RHPST_KODE',hubunganPesertaId,'manual');
				break;

				case 'RGPG_NAMA':
					var golonganPegawaiId = o_golonganPegawai[value];
					$hotFasilitasPegawai.handsontable('setDataAtRowProp',row,'RGPG_KODE',golonganPegawaiId,'manual');
				break;

				case 'RKLS_NAMA':
					var kelasId = o_refKelas[value];
					$hotFasilitasPegawai.handsontable('setDataAtRowProp',row,'RKLS_KODE',kelasId,'manual');
				break;

				case 'MDFAS_PROSENTASE':

					if( value == '' || !isFloatNumber(value) ){
						var persen = 0;
					}else if( value > 100 ){
						var persen = 100;
					}else{
						var persen = value;
					}

					$hotFasilitasPegawai.handsontable('setDataAtRowProp',row,'MDFAS_PROSENTASE',persen,'manual');
				break;
			}

			var mode = $hotFasilitasPegawai.handsontable('getDataAtRowProp',row,'MODE');
			if( mode !== 'new' ){
				$hotFasilitasPegawai.handsontable('setDataAtRowProp',row,'DO_EDIT',1,'manual');
			}
		}
	}
}

/**
 * Load request data to controller
 * @param  (string)  key        Kata kunci pencarian
 * @param  {Boolean} mode    	Mode edit atau new row.
 * @return {Json}               Ouput berupa Json
 */
function loadDataFasilitasPegawai(key, mode)
{
	if( typeof(key) != 'undefined' ){
		var keyword = key;
	}else{
		var keyword = '';
	}

	$.ajax({
		url:'<?php echo site_url('master/mst_fasilitas_pegawai/getMasterFasilitasPegawai'); ?>',
		type:'post',
		dataType:'json',
		data:'keyword='+keyword+'&mode='+mode,
		beforeSend: function() {
			$('#loading').modal('show');
		},
		success: function(response) {			
			if (response['valid'] === true){
				$hotFasilitasPegawaiInstance.loadData(response['data']);	
			} else {
				$hotFasilitasPegawaiInstance.loadData([]);
				bootbox.alert('Data tidak valid, silahkan mengulangi pencarian');
			}					
		},
		complete: function() {
			$('#loading').modal('hide');
		}
	});
}


/**
 * Simpan perubahan / penambahana data 
 * @return {[type]} [description]
 */
function saveFasilitasPegawai()
{
	$.ajax({
		url:'<?php echo site_url('master/mst_fasilitas_pegawai/saveFasilitasPegawai');?>',
		data:{ post:$hotFasilitasPegawaiInstance.getData() },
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
				loadDataFasilitasPegawai();					
			}else{
				$('#notifikasi').removeClass('alert-info').addClass('alert-danger');
				$('p#notifTeks').text(response.msg);
				if( response.refresh == 1 ){
					loadDataFasilitasPegawai();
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
	});;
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

function strip_tags(string){	
	return string.replace(/(<([^>]+)>)/ig,"");
}

</script>