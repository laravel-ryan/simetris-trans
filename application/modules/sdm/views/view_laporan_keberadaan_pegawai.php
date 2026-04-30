
<!-- /**
 * @author Fajaris Ridho Al Haris
 * @author Rakhmad Kurniawan (Query)
 * @since 04/08/2017
 */ -->

<style>
    .alert {
        margin-bottom: -30px;
        padding: 0px 35px 19px 30px;
    }
    .blinker {
        color: #673AB7;
    }
    .alert, .alert h4 {
        color: #673AB7;
    }
    .btn {
        line-height: 17px;    
    }

    .tanggal{
        width:60px;
        margin-top: 5px;
    }
    .title{
        width:20%;
    }
    div.wrapper-judul{
        background-image: linear-gradient(to bottom, #7e5db9, #4c09c5);
        color: #FFF;
        margin: 0px;
        text-align: justify;
        width: 100%;
        /*padding: 10px;*/
    }
    h4.judul{
        display: inline-block;
        margin: 10px;
        /*text-align: center;*/
        padding: 0px;
        color: #FFF !important;
        text-shadow: 2px 2px 8px aqua;
    }
    .mainContent{
        background-color: #333  !important;
    }
    .active-row-handsontable{
        background-color: #e8ffd2 !important ;
        font-style: initial !important;
        font-size: 11px !important;
        color: #0000ff !important;
    }
    .parent{
        background-color: #99FF99 !important;
    }
    .child{
        background-color: #CCFF99 !important;
    }
    .classModalKamarOperasi{
        margin-left: -196px;
        margin-top: 0;
        top: 192px !important;
        width: 18% ;
    }
    #partCostumMain{
        max-width: 1163px;
        max-height: 800px;
        height: auto;
        overflow: scroll;
        /*overflow-x: scroll;*/
        /*overflow-y: scroll;*/
        color: #000000 !important;
    }

    .span12 {
        width: 1200px !important;
    }
    .tooltip-inner{
        max-width: 600px !important;
        text-align: left;
    }

    #modalPerawat, #modalOperatorBedah {
        width: 790px !important;
        margin-left: -25% !important;
    }

</style>

<div class="row-fluid">
    <span class="blinker right">SDM - LAPORAN KEBERADAAN PEGAWAI</span>
</div><br>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
    </div>
</div>

<div class="row-fluid">
	<div class="alert alert-well">
	    <div class="bs-docs-example">
	        <form id="formLaporanKeberadaanPegawai" method="POST">
	            <div class="row-fluid">
	                <legend><h4>FILTER PENCARIAN</h4></legend>
	                <div class="span8">
	                    <table width="100%">
	                        <tr>
	                            <td class="title" width="20%">Bulan / Tahun</td>
	                            <td width="80%">
	                                <select name="inputBulan" id="inputBulan" style="width:100px">
	                                	<?php foreach($arrbulan as $k=>$v): ?>
	                                		<option value="<?=$k?>" <?= ($k==$current_bulan)?'selected':'' ?>><?=$v?></option>
	                                	<?php endforeach; ?>
	                              
	                                </select>
	                                &nbsp;
	                                <select name="inputTahun" id="inputTahun" style="width:80px;">
	                                	<?php for($i=date('Y');$i>=2000;$i--){ ?>
	                                		<option value="<?=$i?>"><?=$i?></option>
	                                	<?php } ?>
	                                </select>
	                            </td>
	                        </tr>
	                        <tr>
	                            <td class="title">Unit bagian</td>
	                            <td>
	                               <?= showDropdownSatkerByUserPrivilege() ?>
	                            </td>
	                        </tr>
	                        <tr>
	                            <td class="title">&nbsp;</td>
	                            <td>	                               
                                   <div class="btn-group" style="margin-top: 6px;">   
                                   <button type="submit" id="inputCari" class="btn btn-info"><i class="icon-white icon-search"></i>Cari</button>   
                                   <button type="button" class="btn btn-success" id="downloadLaporan"><i class="fa fa-print fa-lg"></i> Download Excel</button>        
                                   </div>
	                            </td>
	                        </tr>
	                        
	                    </table>                    
	                </div>
	            </div>
	        </form>
	    </div>
	    <br>
	</div>
</div>

<div class="row-fluid">
	<div class="wrapper-judul">					
	    <h4 class="judul">LAPORAN KEBERADAAN PEGAWAI</h4>
	    <!-- <div class="btn-group right" style="margin-top: 6px;">    	
	    	<button type="button" class="btn btn-success" id="downloadLaporan"><i class="fa fa-print fa-lg"></i> Download Excel</button>    	
	    </div> -->
	</div>
	<div id="hotLaporan"></div>

</div>
<br><br><br><br>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script type="text/javascript">
var $hot = $('#hotLaporan');
var $hotInstance;

$(document).ready(function(){
	initHot();
	

	$('#satker').select2();
	$('#satker').prepend('<option value="">- all -</option>');
});

$('#inputBulan').on('change',function(){
    var bBulan = $('#inputBulan').val();
    var bTahun = $('#inputTahun').val();

    var bFilterDate = new Date(bTahun+'-'+bBulan).getTime();
    var bCurrentDate = new Date("<?=date('Y-m')?>").getTime();
    var bSelectedYear = (bTahun-1);

    if( bFilterDate > bCurrentDate ){
        $('#inputTahun option[value="'+bSelectedYear+'"]').prop('selected',true);
    }
});

$('#inputTahun').on('change',function(){
    var tBulan = $('#inputBulan').val();
    var tTahun = $('#inputTahun').val();

    var tFilterDate = new Date(tTahun+'-'+tBulan).getTime();
    var tCurrentDate = new Date("<?=date('Y-m')?>").getTime();
    var tSelectedYear = (tTahun-1);

    if( tFilterDate > tCurrentDate ){
        $('#inputTahun option[value="'+tSelectedYear+'"]').prop('selected',true);
    }
});

$(document).on('click','#inputCari',function(){
	loadDataKeberadaanPegawai();
	return false;
});

$(document).on('click','#downloadLaporan',function(){
    var urldownload = "<?php echo site_url('sdm/laporan_keberadaan_pegawai/download_excel') ?>" + "?" + $('#formLaporanKeberadaanPegawai').serialize();

    $.fileDownload(urldownload, {
        preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
        failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>",
        successCallback: function (url) {
        },failCallback: function (html, url) {
           console.log(url);
        }
    });

});

function initHot()
{
	if($hotInstance){$hotInstance.destroy();};
	$hot.html('');

	$hot.handsontable({
        data: [],
        rowHeaders: false,
        readOnly: true,
        autoWrapRow: true,
        minRows: 0,
        scrollH: false,
        minSpareRows: 0, //always keep at least 1 spare row at the bottom
        fillHandle: false,
        multiSelect: true,
        removeRowPlugin: true,
        currentRowClassName: 'aktifrow',
        manualColumnResize: false,
        contextMenu: true,
        enterMoves: function(evt) {
            if (evt.ctrlKey || evt.altKey) {
                return {row: 0, col: 0};
            } else {
                return {row: 0, col: 1};
            }
            ;
        },
        afterChange: function(chg, src)
        {

        },
        enterBeginsEditing: false,
        height: 350,
        width: function(){
        	$hot.width();
        },
        colWidths: 
        [
        	
        	150, 	// nip
        	390,	   //nama
        	200,    //jml_terlambat_menit
        	200,    //jml_pulang_cepat_menit
        	150,   //jml_terlambat   	
        	150   //jml_pulang_cepat
        ],
        columnSorting: false,
        dataSchema: 
        {
            nip:null,
        	nama:null,        	
        	jml_terlambat_menit:null,
        	jml_pulang_cepat_menit:null,
        	jml_terlambat:null,
        	jml_pulang_cepat:null,
        },
        colHeaders: 
        [
            "<?=strtoupper(LABEL_NIP)?>",
        	"NAMA PEGAWAI",        	
        	"JUMLAH TERLAMBAT MENIT",
        	"JUMLAH PULANG CEPAT MENIT",
        	"JUMLAH TERLAMBAT",
        	"JUMLAH PULANG CEPAT"
        ],
        columns: 
        [
            {data:'nip',type:'text',readOnly:true},
        	{data:'nama',type:'text',readOnly:true},        	
        	{data:'jml_terlambat_menit',type:'text',readOnly:true},
        	{data:'jml_pulang_cepat_menit',type:'text',readOnly:true},
        	{data:'jml_terlambat',type:'text',readOnly:true},
        	{data:'jml_pulang_cepat',type:'text',readOnly:true}
        ],
        cells: function(row, col, prop) {
           // this.renderer = hotRender;
        }
    });
    $hotInstance = $hot.handsontable('getInstance');
}

function loadDataKeberadaanPegawai()
{
	$.ajax({
        url: "<?php echo site_url('sdm/laporan_keberadaan_pegawai/load_data') ?>",
        type: 'post',
        data: $('#formLaporanKeberadaanPegawai').serialize(),
        dataType: 'json',
        beforeSend: function() {
            $("#loading").modal('show');
        },
        success: function(response) {
            if( response['status'] == 0 ){
                bootbox.alert('Data tidak ditemukan'); 
            }
            $hotInstance.loadData(response['data']);
        },
        complete: function() {
            $("#loading").modal('hide');
        }
    });
}

</script>

