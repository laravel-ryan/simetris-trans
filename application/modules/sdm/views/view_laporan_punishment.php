<style>
    .tanggal{
        width:60px;
        margin-top: 5px;
    }
    .title{
        width:20%;
    }
    div.wrapper-judul{
        background-color: #333;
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
    <span class="blinker right">LAPORAN PUNISHMENT</span>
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
	        <form id="formLaporanPunishment" method="POST">
	            <div class="row-fluid">
	                <legend><h4>FILTER PENCARIAN</h4></legend>
	                <div>
	                    <table width="100%">
	                        <tr>
	                            <td class="title" width="20%">Tahun</td>
	                            <td width="80%">
	                                <select name="inputTahun" id="inputTahun">
	                                	<?php for($i=date('Y');$i>=2000;$i--){ ?>
	                                		<option value="<?=$i?>"><?=$i?></option>
	                                	<?php } ?>
	                                </select>
	                            </td>
	                        </tr>
                            <tr>
                                <td class="title">Jenis Hukuman</td>
                                <td>
                                    <select name="inputJenisHukuman" id="inputJenisHukuman">
                                        <option value="all" selected>-- Semua --</option>
                                        <?php foreach($hukuman as $el){ ?>
                                            <option value="<?php echo $el['KODE'] ?>"><?php echo $el['NAMA'] ?></option>
                                        <?php } ?>
                                    </select>
                                </td>
                            </tr>
	                        <tr>
	                            <td class="title">&nbsp;</td>
	                            <td>
	                                <button type="submit" id="inputCariLaporanPunishment" class="btn btn-info"><i class="icon-white icon-search"></i>Cari</button>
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
	    <h4 class="judul">LAPORAN PUNISHMENT</h4>
	    <div class="btn-group right" style="margin-top: 6px;">    	
	    	<button type="button" class="btn btn-success" id="refreshLaporanPunishment"><i class="fa fa-refresh"></i> Refresh</button>
	    	<button type="button" class="btn btn-success" id="cetakLaporanPunishmentPDF"><i class="fa fa-print fa-lg"></i> Cetak PDF</button>
	    	<button type="button" class="btn btn-success" id="cetakLaporanPunishmentExcel"><i class="fa fa-print fa-lg"></i> Cetak Excel</button>
	    </div>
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
    loadDataLaporanPunishment();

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

$(document).on('click','#inputCariLaporanPunishment',function(){
	loadDataLaporanPunishment();
	return false;
});

$(document).on('click','#refreshLaporanPunishment',function(){
    loadDataLaporanPunishment();
    return false;
});

$(document).on('click','#cetakLaporanPunishmentExcel',function(){
    var urldownload = "<?php echo site_url('sdm/laporan_reward_punishment/cetak_data_excel') ?>" + "?" + $('#formLaporanPunishment').serialize();
    console.log(urldownload);
    $.fileDownload(urldownload, {
        preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
        failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>",
        successCallback: function (url) {
           console.log("Sukses downlaod file : "+url);
        },failCallback: function (html, url) {
           console.log(url);
        }
    });
});

$(document).on('click','#cetakLaporanPunishmentPDF',function(){
    var urldownload = "<?php echo site_url('sdm/laporan_reward_punishment/export_pdf_punishment') ?>" + "?" + $('#formLaporanPunishment').serialize();
    console.log(urldownload);
    window.open(urldownload, '_blank').focus();
    // $.fileDownload(urldownload, {
    //     preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
    //     failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>",
    //     successCallback: function (url) {
    //         console.log("Sukses downlaod file : "+url);
    //     },failCallback: function (html, url) {
    //         console.log(url);
    //     }
    // });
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
        height: 550,
        width: function(){
        	$hot.width();
        },
        colWidths:
        [
        	80,
        	130, 	// nip
        	230,	   //nama
        	160,    //jabatan
            50,  //status
        	200,   //jenis pelanggaran
        	200,   //rencana tindak lanjut
        	200   //keterangan,
        ],
        columnSorting: false,
        dataSchema: 
        {
        	kode_pegawai:null,
        	nip:null,
        	nama:null,
        	jabatan:null,
        	status:null,
        	jenis_pelanggaran:null,
        	rencana_tindak_lanjut:null,
        	keterangan:null
        },
        colHeaders: 
        [
        	"ID PEGAWAI",
        	"NIP",
        	"NAMA PEGAWAI",
        	"JABATAN",
        	"STATUS",
        	"JENIS PELANGGARAN",
        	"RENCANA TINDAK LANJUT",
        	"KETERANGAN"
        ],
        columns: 
        [
        	{data:'kode_pegawai',type:'text',readOnly:true},
        	{data:'nip',type:'text',readOnly:true},
        	{data:'nama',type:'text',readOnly:true},
        	{data:'jabatan',type:'text',readOnly:true},
        	{data:'status',type:'text',readOnly:true},
        	{data:'jenis_pelanggaran',type:'text',readOnly:true},
        	{data:'rencana_tindak_lanjut',type:'text',readOnly:true},
        	{data:'keterangan',type:'text',readOnly:true}

        ],
        cells: function(row, col, prop) {
           // this.renderer = hotRender;
        }
    });
    $hotInstance = $hot.handsontable('getInstance');
}

function loadDataLaporanPunishment()
{
	$.ajax({
        url: "<?php echo site_url('sdm/laporan_reward_punishment/load_data_punishment') ?>",
        type: 'post',
        data: $('#formLaporanPunishment').serialize(),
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

