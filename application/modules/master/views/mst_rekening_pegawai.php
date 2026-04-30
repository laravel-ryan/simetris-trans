<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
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

#main-window-container{
	width: 80% !important;
}

.add-on {
	margin-top: 0px !important;
}

.select2-container .select2-choice {
	height: 22px !important; 
}

label.label-jenis-rekening {
	display: inline-block !important;
}

.jenis-rekening-green {
	color: green !important;
	font-weight: bold;
	text-transform: uppercase;
}

.jenis-rekening-red {
	color: red !important;
	font-weight: bold;
	text-transform: uppercase;
}
#modalInputRekeningPegawai {
	width: 35%;
}
</style>


<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
    </div>
</div>

<div class="row-fluid">
    <span class="blinker right">MASTER REKENING PEGAWAI</span>
</div>

<div class="row-fluid">
	<div class="bs-docs-example">
		<form method="post" action="">
			<div class="input-group">
				<input type="text" class="form-control" id="kataKunci" placeholder="Cari Nama Pegawai ">
				<span class="input-group-btn">
					<button class="btn btn-primary" type="button" id="btnSearch">Cari</button>
					<button class="btn btn-info" type="button" id="btnRefresh">Refresh</button>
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
		    <button type="button" id="btnTambah" class="btn btn-primary">
		        <i class="icon-white fa fa-plus"></i>Tambah
		    </button>
		    <button type="button" id="btnImport" class="btn btn-info">
		        <i class="icon-white fa fa-upload"></i>Import Excel
		    </button>

		    <!-- <button type="button" id="btnUbah" class="btn btn-info">
		        <i class="icon-white fa fa-pencil"></i>Ubah
		    </button>

		    <button type="button" id="btnSimpan" class="btn btn-success" disabled>
		        <i class="icon-white fa fa-floppy-o"></i>Simpan
		    </button>
		    
		    <button type="button" id="btnBatal" class="btn btn-danger" disabled>
		        <i class="icon-white fa fa-times"></i>Batal
		    </button> -->

		    <button type="button" id="btnDownload" class="btn btn-inverse">
		        <i class="icon-white fa fa-download"></i>Download Excel
		    </button>
		     <a href="" id="btnDownloadContoh" class="btn">
		        <i class="icon-white fa fa-download"></i>Download Contoh Excel
		    </a>
		</div>
	</div>
	<br>
	<div class="row-fluid">
		<div class="row-fluid wrapper-judul btn-success">
	    	<h4 class="judul" style="color:#FFFFFF">Master Rekening Pegawai</h4>
	        <div style="clear:both;"></div>
	    </div>
	</div>

	<div class="row-fluid">
		<div id="hotRekeningPegawai"></div>
	</div>
	<br><br>
	<hr>
	<div class="row-fluid">
		<div style="color:blue;">Keterangan : Data yang muncul pada download excel adalah rekening pegawai yang aktif dan masih berlaku</div>
	</div>

	<br><br>
</form>

<div id="modalInputRekeningPegawai" class="modal modal-center hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="true">
    <div class="modal-header btn-info">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="judul-modal">INPUT REKENING PEGAWAI</h4>
    </div>

    <div class="modal-body">
        <form method="post" id="formInputRekeningPegawai" action="" class="well">
        	<input type="hidden" name="inputRekeningId" id="inputRekeningId" value="">
        	<table width="100%">
        		<tr>
        			<td width="30%">Nama Pegawai <span style="color:red;">*</span></td>
        			<td width="70%">
        				<select name="inputKodePegawai" id="inputKodePegawai" style="width:100%;">
        					<option value=""></option>	
        					<?php foreach($pegawai->result() as $peg): ?>
        						<option value="<?php echo $peg->KODE; ?>" data-nip="<?php echo $peg->NIP; ?>" data-namapegawai="<?php echo $peg->NAMA_PEGAWAI; ?>"><?php echo $peg->NAMA; ?> - <?php echo $peg->NIP; ?> - <?php echo $peg->KODE; ?></option>
        					<?php endforeach; ?>
        				</select">
        			</td>
        		</tr>
        		<tr>
        			<td><?=ucwords(LABEL_NIP)?> Pegawai</td>
        			<td><input type="text" name="inputNipPegawai" id="inputNipPegawai" readonly></td>
        		</tr>
        		<tr>
        			<td>Nama Bank <span style="color:red;">*</span></td>
        			<td>
        				<select name="inputKodeBank" id="inputKodeBank" style="width:100%;">
        					<option value=""></option>
        					<?php foreach($bank->result() as $bnk): ?>
        						<option value="<?php echo $bnk->KODE; ?>"><?php echo $bnk->NAMA; ?></option>
        					<?php endforeach; ?>
        				</select>
        			</td>
        		</tr>
        		<tr>
        			<td>Nomor Rekening <span style="color:red;">*</span></td>
        			<td><input type="text" name="inputNomorRekening" id="inputNomorRekening"></td>
        		</tr>
        		<tr>
        			<td>Nama Pemilik Rekening</td>
        			<td><input type="text" name="inputNamaPemilikRekening" id="inputNamaPemilikRekening"></td>
        		</tr>
        		 <tr>
        			<td>Bulan Awal <span style="color:red;">*</span></td>
        			<td>
        				<select id="inputBulanAwal" name="inputBulanAwal" style="width: 150px;">
        					<option value="01">Januari</option>
        					<option value="02">Februari</option>
        					<option value="03">Maret</option>
        					<option value="04">April</option>
        					<option value="05">Mei</option>
        					<option value="06">Juni</option>
        					<option value="07">Juli</option>
        					<option value="08">Agustus</option>
        					<option value="09">September</option>
        					<option value="10">Oktober</option>
        					<option value="11">November</option>
        					<option value="12">Desember</option>
        				</select>
        				<select id="inputTahunAwal" name="inputTahunAwal" style="width: 63px;">
        					<?php for($i=date('Y');$i>=2014;$i--): ?>
        						<option value="<?php echo $i; ?>"><?php echo $i; ?></option>
        					<?php endfor; ?>
        				</select>
        			</td>
        		</tr>
        		 <tr>
        			<td>Bulan Akhir <span style="color:red;">*</span></td>
        			<td>
        				<select id="inputBulanAkhir" name="inputBulanAkhir" style="width: 150px;">
        					<option value="01">Januari</option>
        					<option value="02">Februari</option>
        					<option value="03">Maret</option>
        					<option value="04">April</option>
        					<option value="05">Mei</option>
        					<option value="06">Juni</option>
        					<option value="07">Juli</option>
        					<option value="08">Agustus</option>
        					<option value="09">September</option>
        					<option value="10">Oktober</option>
        					<option value="11">November</option>
        					<option value="12">Desember</option>
        				</select>
        				<select id="inputTahunAkhir" name="inputTahunAkhir" style="width: 63px;">
        					<?php for($i=(date('Y')+5);$i>=(date('Y')-1);$i--): ?>
        						<option value="<?php echo $i; ?>"><?php echo $i; ?></option>
        					<?php endfor; ?>
        				</select>
        			</td>
        		</tr>
        		<!-- <tr>
        			<td>Tanggal Awal <span style="color:red;">*</span></td>
        			<td>
        				<div id="dateTglAwal" class="input-append date">
							<input type="text" id="inputTglAwal" name="inputTglAwal" class="input-date date-masked" value="<?php echo date('d-m-Y'); ?>" data-format="dd-mm-yyyy" type="text" readonly>
							<span class="add-on">
								<i data-date-icon="icon-calendar" class="icon-calendar"></i>
							</span>
						</div>
        			</td>
        		</tr>
        		<tr>
        			<td>Tanggal Akhir <span style="color:red;">*</span></td>
        			<td>
        				<div id="dateTglAkhir" class="input-append date">
							<input type="text" id="inputTglAkhir" name="inputTglAkhir" class="input-date date-masked" value="31-12-2025" data-format="dd-mm-yyyy" type="text" readonly>
							<span class="add-on">
								<i data-date-icon="icon-calendar" class="icon-calendar"></i>
							</span>
						</div>
        			</td>
        		</tr> -->
        		<tr>
        			<td>Jenis Rekening</td>
        			<td>
        				<label class="label-jenis-rekening"><input type="checkbox" class="jenis-rekening" name="inputJenisRekGaji" id="inputJenisRekGaji" value="1" > Gaji</label>
        				<label class="label-jenis-rekening"><input type="checkbox" class="jenis-rekening" name="inputJenisRekRemun" id="inputJenisRekRemun" value="1" > Remun</label>
        				<label class="label-jenis-rekening"><input type="checkbox" class="jenis-rekening" name="inputJenisRekLP" id="inputJenisRekLP" value="1" > LP</label>
        				<label class="label-jenis-rekening"><input type="checkbox" class="jenis-rekening" name="inputJenisRekTaspen" id="inputJenisRekTaspen" value="1" > Taspen</label>
        			</td>
        		</tr>
        		<tr>
        			<td>Status Aktif</td>
        			<td>
        				<label class="label-jenis-rekening"><input type="checkbox" name="inputStatusAktif" id="inputStatusAktif" value="1" checked> Aktif</label>
        			</td>
        		</tr>
        	</table>
        </form><br>
        <span style="color:red;">*</span>) Harus diisi.
    </div>

    <div class="modal-footer">
        <a href="javascript:void(0)" onClick="javascript:saveRekeningPegawai();" class="btn btn-success"> Simpan</a>
        <a href="javascript:void(0)" onClick="javascript:saveRekeningPegawai(true);" class="btn btn-info"> Simpan dan tutup</a>
        <a href="javascript:void(0)" onClick="$('#modalInputRekeningPegawai').modal('hide')" class="btn btn-danger"> Tutup</a>
    </div>
</div>

<div id="modalImportRekeningPegawai" class="modal modal-center hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="true">
	<form method="post" action="" enctype="multipart/form-data" id="formImportRekeningPegawai" style="margin-bottom: 0px;">
    <div class="modal-header btn-info">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="judul-modal">IMPORT DATA REKENING PEGAWAI</h4>
    </div>

    <div class="modal-body">
    	<div  class="well">
			<table width="100%">
				<tr>
					<td width="35%">Default Tanggal Awal dan Akhir</td>
					<td width="65%">
						<div id="dateDefaultTglAwal" class="input-append" style="float:left; width: 150px;">
							<input type="text" id="inputDefaultTglAwal" name="inputDefaultTglAwal" class="input-date date-masked" value="<?php echo date('d-m-Y'); ?>" data-format="dd-mm-yyyy" type="text" readonly style="width:100px;">
							<span class="add-on">
								<i data-date-icon="icon-calendar" class="icon-calendar"></i>
							</span>
						</div>
						s/d
						<div id="dateDefaultTglAkhir" class="input-append" style="float:right; width: 150px;">
							<input type="text" id="inputDefaultTglAkhir" name="inputDefaultTglAkhir" class="input-date date-masked" value="31-12-2025" data-format="dd-mm-yyyy" type="text" readonly style="width:100px;">
							<span class="add-on">
								<i data-date-icon="icon-calendar" class="icon-calendar"></i>
							</span>
						</div>
					</td>
				</tr>
				<tr>
					<td>File Excel</td>
					<td><input type="file" name="inputDefaultFileExcel" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" /></td>
				</tr>
			</table>
		</div>
		<div style="color:red; padding-top: 15px;">
			Untuk sementara waktu. Fasilitas import rekening pegawai hanya bisa digunakan untuk input rekening pegawai baru.
		</div>
    </div>

    <div class="modal-footer">
        <button type="submit" id="buttonSaveImportRekening" class="btn btn-success"> Simpan</button>
        <a href="javascript:void(0)" onClick="$('#modalImportRekeningPegawai').modal('hide')" class="btn btn-danger"> Tutup</a>
    </div>
    </form>
</div>

<script type="text/javascript" src="<?php echo base_url('assets/js/jquery.form.js'); ?>"></script>
<script type="text/javascript">

var $hotRekeningPegawai = $('#hotRekeningPegawai');
var $hotRekeningPegawaiInstance;

var o_bank 		= <?php //echo $o_bank; ?>{};
var r_bank 		= <?php //echo $r_bank; ?>{};
var o_pegawai 	= <?php //echo $o_pegawai; ?>{};
var r_pegawai	= <?php //echo $r_pegawai; ?>{};

var btnTambah 	= $('button#btnTambah');
var btnSimpan 	= $('button#btnSimpan');
var btnUbah 	= $('button#btnUbah');
var btnBatal 	= $('button#btnBatal');
var btnSearch	= $('button#btnSearch');
var btnRefresh	= $('button#btnRefresh');

var count = 0;

var hotDataSchema = {
						REKENING_ID:null,
						PEGAWAI_ID:null,
						NAMA_PEGAWAI:null,
						GAJI:'0',
						REMUN:'0',
						LP:'0',
						BANK_ID:null,
						NAMA_BANK:null,
						NOMOR_REKENING:null,
						NAMA_PEMILIK:null,
						TANGGAL_AWAL:null,
						TANGGAL_AKHIR:null,
						AKTIF:null,
						MODE:'grid',
						EDITED:null,
						AKSI:null,
                        UPDATE_TGL_AKHIR:null
					}
var hotColHeaders = [
                        'ID',
                        'KODE <br>PEGAWAI',
						'NAMA PEGAWAI',
						'<?=strtoupper(LABEL_NIP)?>',
						'JENIS REKENING',
						'NAMA BANK',
						'NOMOR REKENING',
						'NAMA PEMILIK REKENING',
						'TGL AWAL',
						'TGL AKHIR',
						'AKTIF',
						'AKSI'
					]
var hotColumns	=	[
						{
                            data:'REKENING_ID',
                            type:'text',
                            readOnly:true
                        },{
							data:'PEGAWAI_ID',
							type:'text',
                            readOnly:true
						},{
							data:'NAMA_LENGKAP_PEGAWAI',
							type:'text',
                            readOnly:true
						},{
							data:'NIP_PEGAWAI',
							type:'text',
                            readOnly:true
						},{
							data:'GAJI',
							type:'text',
                            readOnly:true
						},{
							data:'REMUN',
							type:'text',
                            readOnly:true
						},{
							data:'LP',
							type:'text',
                            readOnly:true
						},{
							data:'TASPEN',
							type:'text',
                            readOnly:true
						},{
							data:'NAMA_BANK',
							type:'text',
                            readOnly:true
						},{
							data:'NOMOR_REKENING',
							type:'text',
							readOnly:true
						},{
							data:'NAMA_PEMILIK',
							type:'text',
                            readOnly:true
						},{
							data:'TANGGAL_AWAL',
							type:'text',
                            readOnly:true
						},{
							data:'TANGGAL_AKHIR',
							type:'text',
                            readOnly:true
						},{
							data:'AKTIF',
							type:'text',
                            readOnly:true
						},{
							data:'AKSI',
							type:'text',
                            readOnly:false
						}
					]

var header = '';
header += '<tr>';
header += '<th rowspan="2"></th>';
header += '<th rowspan="2">ID</th>';
header += '<th rowspan="2">KODE PEG</th>';
header += '<th rowspan="2">NAMA PEGAWAI</th>';
header += '<th rowspan="2"><?=strtoupper(LABEL_NIP)?></th>';
header += '<th colspan="4">JENIS REKENING</th>';
header += '<th rowspan="2">NAMA BANK</th>';
header += '<th rowspan="2">NOMOR REKENING</th>';
header += '<th rowspan="2">NAMA PEMILIK REKENING</th>';
header += '<th rowspan="2">TANGGAL AWAL</th>';
header += '<th rowspan="2">TANGGAL AKHIR</th>';
header += '<th rowspan="2">AKTIF</th>';
header += '<th rowspan="2">AKSI</th>';
header += '</tr>';
header += '<tr>';
header += '<th>Gaji</th>';
header += '<th>Remun</th>';
header += '<th>LP</th>';
header += '<th>Taspen</th>';
header += '</tr>';


/**
 * Inisialisasi Handsontable
 * @return {[type]} [description]
 */
function initHotRekeningPegawai()
{
	$hotRekeningPegawai.handsontable(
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
        //colWidths: [30,100,100,100,100,60,60,30],
        colWidths: [25,40,100,100,30,30,30,30,100,70,100,50,50,40,30],
        enterMoves: function(evt) {
            if (evt.ctrlKey || evt.altKey) {
                return {row: 0, col: 0};
            } else {
                return {row: 0, col: 1};
            };
        },
        afterChange: function(chg, src) {       	
        	afterChangeAction(chg, src);
        	//$hotRekeningPegawai.handsontable('render'); 
        },
        afterSelection: function (r, c, r2, c2) {
			hotRekeningPegawai = $hotRekeningPegawai.handsontable('getSelected');
		},
		enterBeginsEditing: false,
        height: 380,
        width: function(){
        	return $hotRekeningPegawai.width();
        },
        columnSorting: false,
        dataSchema: hotDataSchema,
        colHeaders: hotColHeaders,
        columns: hotColumns,
        cells: function(row, col, prop) {
            this.renderer = renderHotRekeningPegawai;
        }
	});
	$hotRekeningPegawaiInstance = $hotRekeningPegawai.handsontable('getInstance');
	$hotRekeningPegawai.find('.htCore').each(function(){
		$(this).prop('id','tableRekeningPegawai');
	});
}

function afterChangeAction(chg,src)
{
	if( src === 'edit' )
	{
		if(chg)
		{
			var field 	= chg[0][1];
			var row 	= chg[0][0];
			var value 	= chg[0][3];
		}
	}
}


/**
 * Load data Rekening Pegawai
 * @param  String keyword Kata kunci pencarian
 * @param  String mode    Mode penampilan data, edit -> Ubah data, grid -> data grid readonly
 * @return
 */
function loadDataRekeningPegawai(keyword,mode)
{
	if( typeof(keyword) != 'undefined' ){
		var search = keyword;
	}else{
		var search = '';
	}

	if( typeof(mode) != 'undefined' ){
		var inMode = mode;
	}else{
		var inMode = 'grid';
	}

	$.ajax({
		url:'<?php echo site_url('master/mst_rekening_pegawai/get_rekening_pegawai'); ?>',
		type:'post',
		dataType:'json',
		data:'keyword='+search+'&mode='+inMode,
		beforeSend: function() {
			$('#loading').modal('show');
		},
		success: function(response) {			
			if (response['valid'] === true){
				$hotRekeningPegawaiInstance.loadData(response['data']);	
			} else {
				$hotRekeningPegawaiInstance.loadData([]);
				bootbox.alert(response.msg);
			}					
		},
		complete: function() {
			$('#loading').modal('hide');
		}
	});
}

/**
 * Simpan data rekening pegawai
 * @return
 */
function saveRekeningPegawai( saveAndClose )
{
	var keyword = $('#kataKunci').val();
	$.ajax({
		url:'<?php echo site_url('master/mst_rekening_pegawai/save_rekening_pegawai');?>',
		data:$('#formInputRekeningPegawai').serialize(),
		type:'post',
		dataType:'json',
		beforeSend: function() {
			$('#loading').modal('show');
		},
		success: function(response)
		{
			if( response.status == 1){
				if( $('#inputRekeningId').val() == '' ){
					resetFormRekeningPegawai();
				}
				loadDataRekeningPegawai( $('#kataKunci').val() );
				if(saveAndClose){
					$('#modalInputRekeningPegawai').modal('hide');
				}
			}
			bootbox.alert(response.msg);
			$('#loading').modal('hide');
		},
        error: function(){
            $('#notifikasi').removeClass('alert-success').removeClass('alert-info').addClass('alert-danger');
            $('p#notifTeks').text("Terjadi kesalahan saat simpan data. Silahkan hubungi administrator.");
        },
		complete: function() {
			$('#loading').modal('hide');
		}
	}).always(function() {
		$('#loading').modal('hide');
	});;
}

/**
 * Reder Cells Handsontable
 * @param  {[type]} instance       [description]
 * @param  {[type]} td             [description]
 * @param  {[type]} row            [description]
 * @param  {[type]} col            [description]
 * @param  {[type]} prop           [description]
 * @param  {[type]} value          [description]
 * @param  {[type]} cellProperties [description]
 * @return {[type]}                [description]
 */
function renderHotRekeningPegawai(instance, td, row, col, prop, value, cellProperties)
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

	if( prop != 'AKSI' ){
		cellProperties.readOnly = true;
	}


	if( prop == 'GAJI' )
	{
		var statusGaji = $hotRekeningPegawai.handsontable('getDataAtRowProp',row,'IS_GAJI');
		if(statusGaji == 1){
			$(td).addClass('jenis-rekening-green').empty().html('<i class="fa fa-check"></i>');
		}else{
			$(td).addClass('jenis-rekening-red').empty().html('<i class="fa fa-times"></i>');
		};
	}

	if( prop == 'REMUN' )
	{
		var statusRemun = $hotRekeningPegawai.handsontable('getDataAtRowProp',row,'IS_REMUN');
		if(statusRemun == 1){
			$(td).addClass('jenis-rekening-green').empty().html('<i class="fa fa-check"></i>');
		}else{
			$(td).addClass('jenis-rekening-red').empty().html('<i class="fa fa-times"></i>');
		}
	}

	if( prop == 'LP' )
	{
		var statusLP = $hotRekeningPegawai.handsontable('getDataAtRowProp',row,'IS_LP');
		if(statusLP == 1){
			$(td).addClass('jenis-rekening-green').empty().html('<i class="fa fa-check"></i>');
		}else{
			$(td).addClass('jenis-rekening-red').empty().html('<i class="fa fa-times"></i>');
		}
	}

	if( prop == 'TASPEN' )
	{
		var statusLP = $hotRekeningPegawai.handsontable('getDataAtRowProp',row,'IS_TASPEN');
		if(statusLP == 1){
			$(td).addClass('jenis-rekening-green').empty().html('<i class="fa fa-check"></i>');
		}else{
			$(td).addClass('jenis-rekening-red').empty().html('<i class="fa fa-times"></i>');
		}
	}

	if( prop == 'AKTIF' )
	{
		var statusAktif = $hotRekeningPegawai.handsontable('getDataAtRowProp',row,'STATUS_AKTIF');
		if(statusAktif == 1){
			$(td).addClass('jenis-rekening-green');
		}else{
			$(td).addClass('jenis-rekening-red');
		}
	}


	if( prop === 'AKSI' )
	{
		
		var $icon = $('<div style="text-align:center; color:white;"><i class="fa fa-edit"></i> UBAH</div>');
        $(td).empty().append($icon);
        $(td).css('cursor', 'pointer');

        $(td).addClass('btn-danger');

        $(td).on('click', function(event) {
        	resetFormRekeningPegawai();
        	var selected = $hotRekeningPegawai.handsontable('getSelected');
	        var row_selected = selected[0];
	        var idData =  $hotRekeningPegawai.handsontable('getDataAtRowProp',row_selected,'REKENING_ID');
	        $.post('<?php echo site_url('master/mst_rekening_pegawai/load_detail_rekening'); ?>',{id:idData},function(response){
	        	if(response.status == 1){
	        		$('#modalInputRekeningPegawai').modal('show');
	        		$('#inputRekeningId').val(response.data['REKENING_ID']);
					$('#inputKodePegawai').select2('val', response.data['KODE_PEGAWAI']);
					$('#inputNipPegawai').val(response.data['NIP_PEGAWAI']);
					$('#inputKodeBank').select2('val', response.data['KODE_BANK']);
					$('#inputNomorRekening').val( response.data['NOMOR_REKENING']);
					$('#inputNamaPemilikRekening').val( response.data['NAMA_PEMILIK_REKENING']);
					//$('#inputTglAwal').val(  response.data['TANGGAL_AWAL'] );
					//$('#inputTglAkhir').val( response.data['TANGGAL_AKHIR']);

					$('#inputBulanAwal').val(response.data['BULAN_AWAL_REKENING']);
					$('#inputTahunAwal').val(response.data['TAHUN_AWAL_REKENING']);
					$('#inputBulanAkhir').val(response.data['BULAN_AKHIR_REKENING']);
					$('#inputTahunAkhir').val(response.data['TAHUN_AKHIR_REKENING']);

					var checkedGAJI = (response.data['GAJI'] == 1)? true : false;
					var checkedREMUN = (response.data['REMUN'] == 1)? true : false;
					var checkedLP = (response.data['LP'] == 1)? true : false;
					var checkedTaspen = (response.data['TASPEN'] == 1)? true : false;
					var checkedSTATUS_AKTIF = (response.data['STATUS_AKTIF'] == 1)? true : false;

					$('#inputJenisRekGaji').prop('checked', checkedGAJI);
					$('#inputJenisRekRemun').prop('checked', checkedREMUN);
					$('#inputJenisRekLP').prop('checked', checkedLP);
					$('#inputJenisRekTaspen').prop('checked', checkedTaspen);
					$('#inputStatusAktif').prop('checked', checkedSTATUS_AKTIF);
					
	        	}
	        },'json');
	        event.stopImmediatePropagation() ;
        });
	}

	if( prop == 'GAJI' || prop == 'REMUN' || prop == 'LP' || prop == 'TANGGAL_AWAL' || prop == 'TANGGAL_AKHIR' || prop == 'AKTIF' )
	{
		$(td).css('textAlign','center');
	}

	var statAktif = $hotRekeningPegawai.handsontable('getDataAtRowProp',row,'STATUS_AKTIF');
	if( prop != 'AKSI' && statAktif == 0){
		$(td).css('background','#ffc0c0');
	}
}

function resetFormRekeningPegawai()
{
	$('#inputRekeningId').val('');
	$('#inputKodePegawai').select2('val','');
	$('#inputKodeBank').select2('val','');
	$('#inputNomorRekening').val('');
	$('#inputNamaPemilikRekening').val('');
	$('#inputNipPegawai').val('');
	//$('#inputTglAwal').val( getServerDate() );
	//$('#inputTglAkhir').val('31-12-2025');

	$('#inputBulanAwal').val('<?php echo date('m'); ?>');
	$('#inputTahunAwal').val('<?php echo date('Y'); ?>');
	$('#inputBulanAkhir').val('<?php echo date('m'); ?>');
	$('#inputTahunAkhir').val('<?php echo (date('Y')+5); ?>');

	$('#inputJenisRekGaji').prop('checked', true);
	$('#inputJenisRekRemun').prop('checked', true);
	$('#inputJenisRekLP').prop('checked', true);
	$('#inputJenisRekTaspen').prop('checked', true);

	$('#inputStatusAktif').prop('checked', true);
	//$('input.jenis-rekening').prop('disabled',true);
}

function checkRekening(obj,jenisRekening)
{
	if( $(obj).is(':checked') )
	{
		var idRekening = $('#inputRekeningId').val();
		var idPegawai = $('#inputKodePegawai').val();
		var norek = $('#inputNomorRekening').val();

		$.post("<?php echo site_url('master/mst_rekening_pegawai/validate_jenis_rekening'); ?>",{rid:idRekening,pid:idPegawai,norek:norek,jenis:jenisRekening},function(response){
			if(response.status == 1){
				bootbox.alert(response.msg);
				if( jenisRekening == 'GAJI' ){
					$('#inputJenisRekGaji').prop('checked', false);
				}
				if( jenisRekening == 'REMUN' ){
					$('#inputJenisRekRemun').prop('checked', false);
				}
				if( jenisRekening == 'LP' ){
					$('#inputJenisRekLP').prop('checked', false);
				}			}
		},'json');
	}
}

$(document).ready(function(){
	initHotRekeningPegawai();
	loadDataRekeningPegawai();
	$('table#tableRekeningPegawai thead').html(header);

	$('.date').datetimepicker({
		format: 'dd-MM-yyyy',
		pickTime: false,
		autoclose: true
	});

	$('#dateDefaultTglAwal').datetimepicker({
		format: 'dd-MM-yyyy',
		pickTime: false,
		autoclose: true
	});

	$('#dateDefaultTglAkhir').datetimepicker({
		format: 'dd-MM-yyyy',
		pickTime: false,
		autoclose: true
	});


	$('#inputKodePegawai').select2({
		theme: "classic",
		allowClear: true,
		minimumInputLength: 3
	});

	$('#inputKodeBank').select2({
		theme: "classic",
		allowClear: true,
		minimumInputLength: 3
	});

	$('#inputKodePegawai').on("change",function(){
		var namaPemilikRek = $('#inputKodePegawai option:selected').data('namapegawai');
		$('#inputNamaPemilikRekening').val(namaPemilikRek);
	});

	btnTambah.on('click',function(){
		//$hotRekeningPegawai.handsontable('alter','insert_row',0,1);
		//btnSimpan.prop('disabled',false);
		//btnBatal.prop('disabled',false);
		resetFormRekeningPegawai();
		$('#modalInputRekeningPegawai').modal('show');
	});

	btnUbah.on('click',function(){	
		count = 0;
		btnBatal.prop('disabled',false);
		btnSimpan.prop('disabled',false);	
		var kataKunci = $('#kataKunci').val();
		loadDataRekeningPegawai(kataKunci,'edit');		
		return false;
	});

	btnSimpan.on('click',function(){
		count = 0;
		saveRekeningPegawai();
		return false;
	});

	btnBatal.on('click',function(){
		count = 0;
		var kataKunci = $('#kataKunci').val();
		loadDataRekeningPegawai(kataKunci,'grid');
		$(this).prop('disabled',true);
	});

	btnSearch.on('click',function(){
		$('#kataKunci').focus();
		var kataKunci = $('#kataKunci').val();
		if( kataKunci !== '' ){
			loadDataRekeningPegawai(kataKunci);
		}
	});

	btnRefresh.on('click',function(){
		$('#kataKunci').val('');
		loadDataRekeningPegawai();
		return false;
	});

	$('#kataKunci').on('keypress',function(e){
		if(e.keyCode == 13){
			var kataKunci = $('#kataKunci').val();
			if( kataKunci !== '' ){
				loadDataRekeningPegawai(kataKunci);
			}
			return false;
		}
	});

	$(document).on("click", "#btnDownload", function(e){
		var urldownload = "<?php echo site_url('master/mst_rekening_pegawai/export_excel'); ?>" + "?keyword="+ $('#kataKunci').val();
		$.fileDownload(urldownload, {
			preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
			failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>"
		});
		return false;
	});

	$(document).on("click", "#btnDownloadContoh", function(){
		var urldownload = "<?php echo site_url('master/mst_rekening_pegawai/download_sample'); ?>";
		bootbox.confirm("Mohon untuk tidak mengubah format excel (posisi data) untuk import data. Apakah anda setuju?",function(result){
			if(result == true){
				document.location.href=urldownload;
			}
		});
		return false;
	});

	$('#inputKodePegawai').on("change",function(){
		var nipPegawai = $('#inputKodePegawai option:selected').data("nip");
		$('#inputNipPegawai').val(nipPegawai);
	});
});

// $(document).on("keyup","#inputNomorRekening",function(){
// 	if( $(this).val() != ' ' && $(this).val() != '' && $('#inputKodePegawai').val() != '' ){
// 		$('input.jenis-rekening').prop('disabled',false);
// 	}else{
// 		$('input.jenis-rekening').prop('disabled',true);
// 	}
// 	console.log( $('#inputKodePegawai').val() );
// });

// $(document).on("change","#inputKodePegawai",function(){
// 	if( $(this).val() != '' && $('#inputNomorRekening').val() != '' ){
// 		$('input.jenis-rekening').prop('disabled',false);
// 	}else{
// 		$('input.jenis-rekening').prop('disabled',true);
// 	}
// });
// 


$(document).on("click", "#btnImport", function(){
	$('#modalImportRekeningPegawai').modal('show');
});

$(document).on("click","#buttonSaveImportRekening", function(){
	$('form#formImportRekeningPegawai').ajaxForm({
		url:'<?php echo site_url('master/mst_rekening_pegawai/import_rekening'); ?>',
		//data: $('form#formUploadBerkasKlaim').serializeObject(),
		beforeSend: function() {
			$('#loading').modal('show');
		},
		success: function(response) {
			$('#loading').modal('hide');
			if(response.status == 1){
				$('#modalImportRekeningPegawai').modal('hide');
				var src = $('#kataKunci').val();
				loadDataRekeningPegawai(src, 'grid');
			}
			bootbox.alert(response.message);
		},
		complete: function(xhr) {
			$('#loading').modal('hide');
		}
	}); 
});

function reverseDate(date){
	var tgl = date.split('-');
	return date[2]+'-'+date[1]+'-'+date[0];
}

</script>