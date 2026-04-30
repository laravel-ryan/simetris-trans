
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
    <span class="blinker right">SDM - LAPORAN KEPEGAWAIAN RSS</span>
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
	        <form id="formLaporankepegawaian">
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
	                            <td class="title">Jenis Laporan</td>
	                            <td>
                                    <select name="inputJenis" id="inputJenis" style="width:200px;">
                                    <?php foreach($arrjenis as $k=>$v): ?>
	                                		<option value="<?=$k?>"><?=$v?></option>
	                                	<?php endforeach; ?>
                                    </select>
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

<!-- Golongan -->
<!-- <div class="row-fluid" id="row_fluid_esellon">
	<div class="wrapper-judul">					
	    <h4 class="judul">LAPORAN KEPEGAWAIAN RSS JENIS GOLONGAN</h4> -->
	    <!-- <div class="btn-group right" style="margin-top: 6px;">    	
	    	<button type="button" class="btn btn-success" id="downloadLaporan"><i class="fa fa-print fa-lg"></i> Download Excel</button>    	
	    </div> -->
	<!-- </div>
	<div id="hotLaporanEsellon"></div>
</div> -->

<!-- GOLONGAN -->
<div class="row-fluid" id="row_fluid_golongan" >
	<div class="wrapper-judul">					
	    <h4 class="judul">LAPORAN KEPEGAWAIAN RSS JENIS GOLONGAN</h4>
	</div>
	<div id="hotLaporanGolongan_div">
        <br>
        <table id="hotLaporanGolongan" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Golongan Pegawai</th>
                    <th>PNS</th>
                    <th>PPPK</th>
                    <th>BKO</th>
                    <th>Non PNS Tetap</th>
                    <th>Non PNS  Kontrak</th>
                    <th>Dokter Mitra</th>
                    <th>PKWT</th>
                    <th>OS</th>
                    <th>Grand Total</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
            <tfoot>
                <tr>
                    <th>Total</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- JENIS KELAMIN -->
<div class="row-fluid" id="row_fluid_jk" style="display: none;">
	<div class="wrapper-judul">					
	    <h4 class="judul">LAPORAN KEPEGAWAIAN RSS JENIS KELAMIN</h4>
	</div>
	<div id="hotLaporanJK_div">
        <br>
        <table id="hotLaporanJK" class="table table-bordered table-striped">
            <thead style="text-align: center;">
                <tr>
                    <th rowspan="2">Keterangan</th>
                    <th rowspan="2">Jumlah</th>
                    <th colspan="2">Kemenkes</th>
                    <th rowspan="2">FK UGM</th>
                    <th rowspan="2">FKG</th>
                    <th colspan="5">Non PNS</th>
                </tr>
                <tr>
                    <th>PNS</th>
                    <th>PPPK</th>
                    <th>Tetap</th>
                    <th>Kontrak</th>
                    <th>Mitra</th>
                    <th>PKWT</th>
                    <th>OS</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
            <tfoot>
                <tr>
                    <th>TOTAL</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- JENIS PENDIDIKAN -->
<div class="row-fluid" id="row_fluid_pendidikan" style="display: none;">
	<div class="wrapper-judul">					
	    <h4 class="judul">LAPORAN KEPEGAWAIAN RSS MAP PENDIDIKAN</h4>
	</div>
	<div id="hotLaporanPendidikan_div">
        <br>
        <table id="hotLaporanPendidikan" class="table table-bordered table-striped">
            <thead style="text-align: center;">
                <tr>
                    <th rowspan="2">No</th>
                    <th rowspan="2">Keterangan</th>
                    <th rowspan="2">Jumlah</th>
                    <th colspan="2">Kemenkes</th>
                    <th rowspan="2">FK UGM</th>
                    <th rowspan="2">FKG</th>
                    <th colspan="5">Non PNS</th>
                </tr>
                <tr>
                    <th>PNS</th>
                    <th>PPPK</th>
                    <th>Tetap</th>
                    <th>Kontrak</th>
                    <th>Mitra</th>
                    <th>PKWT</th>
                    <th>OS</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
            <tfoot>
                <tr>
                    <th></th>
                    <th>TOTAL</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- JENIS UMUR -->
<div class="row-fluid" id="row_fluid_Umur" style="display: none;">
	<div class="wrapper-judul">					
	    <h4 class="judul">LAPORAN KEPEGAWAIAN RSS BERDASARKAN UMUR</h4>
	</div>
	<div id="hotLaporanUmur_div">
        <br>
        <table id="hotLaporanUmur" class="table table-bordered table-striped">
            <thead style="text-align: center;">
                <tr>
                    <th>No</th>
                    <th>Jenis Tenaga</th>
                    <th>< 20</th>
                    <th>20 - 25</th>
                    <th>26 - 30</th>
                    <th>31 - 35</th>
                    <th>36 - 40</th>
                    <th>41 - 45</th>
                    <th>46 - 50</th>
                    <th>51 - 55</th>
                    <th>56 - 60</th>
                    <th>> 60</th>
                    <th>JUMLAH</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
            <tfoot>
                <tr>
                    <th ></th>
                    <th ></th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- JENIS JABATAN -->
<div class="row-fluid" id="row_fluid_jabatan" style="display: none;">
	<div class="wrapper-judul">					
	    <h4 class="judul">LAPORAN KEPEGAWAIAN RSS MAP JABATAN</h4>
	</div>
	<div id="hotLaporanJabatan_div">
        <br>
        <table id="hotLaporanJabatan" class="table table-bordered table-striped">
            <thead style="text-align: center;">
                <tr>
                    <th>NO</th>
                    <th>KODE</th>
                    <th>Kelompok dan Nama Jabatan</th>
                    <th>PNS</th>
                    <th>PPPK</th>
                    <th>NON PNS TETAP</th>
                    <th>NON PNS KONTRAK</th>
                    <th>MITRA</th>
                    <th>BKO FK</th>
                    <th>BKO FKG</th>
                    <th>PKWT</th>
                    <th>OS</th>
                    <th>JML ORGANIK</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
            <tfoot>
                <tr>
                    <th></th>
                    <th>TOTAL</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                    <th >0</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>


<br><br><br><br>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script type="text/javascript">
var $hot = $('#hotLaporanGolongan');
var $hotInstance;

var tblListdata_golongan;
var tblListdata_jk;
var tblListdata_pendidikan;
var tblListdata_umur;

$(document).ready(function(){
	$('#inputJenis').select2();
    // datatabel_golongan();

    // # START GOLONGAN
    tblListdata_golongan =  $('#hotLaporanGolongan').DataTable( {
        "language": {
            "emptyTable": "Empty Table Data Golongan"
        },
        retrieve: true,
    });
    // # END GOLONGAN

    // # START JK
    tblListdata_jk =  $('#hotLaporanJK').DataTable( {
        "language": {
            "emptyTable": "Empty Table Data Jenis Kelamin"
        },
        retrieve: true,
    });
    // # END JK

    // # START PENDIDIKAN
    tblListdata_pendidikan =  $('#hotLaporanPendidikan').DataTable( {
        "language": {
            "emptyTable": "Empty Table Data Pendidikan"
        },
        retrieve: true,
    });
    // # END PENDIDIKAN

    // # START UMUR
    tblListdata_umur =  $('#hotLaporanUmur').DataTable( {
        "language": {
            "emptyTable": "Empty Table Data Umur"
        },
        retrieve: true,
    });
    // # END UMUR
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

$(document).on('click','#inputCari',async function(){
    event.preventDefault();
    var  jenis = document.getElementById("inputJenis").value;
    if (typeof jenis != 'undefined' && jenis) {
        document.getElementById('row_fluid_golongan').style.display = 'none';
        // document.getElementById('target').style.display = 'none';
        // document.getElementById('target').style.display = 'none';
        document.getElementById('row_fluid_jabatan').style.display = 'none';
        document.getElementById('row_fluid_pendidikan').style.display = 'none';
        document.getElementById('row_fluid_jk').style.display = 'none';
        document.getElementById('row_fluid_Umur').style.display = 'none';

        if(jenis == '1'){
            document.getElementById('row_fluid_golongan').style.display = 'block';
            datatabel_golongan();
        }else if(jenis == '2'){
            // document.getElementById('target').style.display = 'block';
            // datatabel_esellon();
        }else if(jenis == '3'){
            document.getElementById('row_fluid_jabatan').style.display = 'block';
            datatabel_jabatan();
        }else if(jenis == '4'){
            document.getElementById('row_fluid_pendidikan').style.display = 'block';
            datatabel_pendidikan();
        }else if(jenis == '5'){
            document.getElementById('row_fluid_jk').style.display = 'block';
            datatabel_jk();
        }else if(jenis == '6'){
            document.getElementById('row_fluid_Umur').style.display = 'block';
            datatabel_umur();
        }
    }else{
        bootbox.alert("Harap isikan dahulu jenis laporannya");
    }

	// loadDataKeberadaanPegawai();
	// return false;
});

$(document).on('click','#downloadLaporan',function(){
    console.log($('#formLaporankepegawaian').serialize());
    var urldownload = "<?php echo site_url('sdm/laporan_kepegawaian_rss/downloadExcel') ?>" + "?" + $('#formLaporankepegawaian').serialize();

    $.fileDownload(urldownload, {
        preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
        failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>",
        successCallback: function (url) {
        },failCallback: function (html, url) {
           console.log(url);
        }
    });

});


function datatabel_golongan(){
    var form = $('#formLaporankepegawaian')[0];
    var postData = new FormData(form);
    var  bulan = document.getElementById("inputBulan").value;
    var  tahun = document.getElementById("inputTahun").value;
    var  jenis = document.getElementById("inputJenis").value;

    tblListdata_golongan.destroy();
    tblListdata_golongan = $("#hotLaporanGolongan").DataTable({
        "responsive": true, "lengthChange": true, "autoWidth": false,
        retrieve: true,
        "order": [[ 0, "asc" ]],
        "columnDefs": [
        ],
        ajax: {
            url:  "<?php echo site_url('sdm/laporan_kepegawaian_rss/loadtabel_golongan');?>",
            type: 'post',
            dataType: 'json',
            data: function ( d ) {
                d.bulan = bulan
                d.tahun = tahun
                d.jenis = jenis
            },
            beforeSend: function() {
            }
        },
        columns: [
            {"data": "RGPG_PARENT", "width":"50px" },
            {"data": "PNS"},
            {"data": "PPPK"},
            {"data": "BKO"},
            {"data": "BLUT"},
            {"data": "BLUTT"},
            {"data": "DMITRA"},
            {"data": "PKWT"},
            {"data": "OS"},
            {"data": "SUM_TOTAL"},
        ],
        rowCallback: function (row, data, index) { },
        initComplete: function (settings, json) { },
        drawCallback: function () { },
        footerCallback: function (row, data, start, end, display) {
            var api = this.api();
            // converting to interger to find total
            var intVal = function ( i ) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };
 
            // computing column Total of the complete result 
            var t_pns = api .column( 1 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_pppk = api .column( 2 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );      
            var t_bko = api .column( 3 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );      
            var t_bludt = api .column( 4 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );    
            var t_bludtt = api .column( 5 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_dmitra = api .column( 6 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_pkwt = api .column( 7 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_os = api .column( 8 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var gtotal = api .column( 9 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            
            // Update footer by showing the total with the reference of the column index 
            $( api.column( 0 ).footer() ).html('Total');
            $( api.column( 1 ).footer() ).html(t_pns);
            $( api.column( 2 ).footer() ).html(t_pppk);
            $( api.column( 3 ).footer() ).html(t_bko);
            $( api.column( 4 ).footer() ).html(t_bludt);
            $( api.column( 5 ).footer() ).html(t_bludtt);
            $( api.column( 6 ).footer() ).html(t_dmitra);
            $( api.column( 7 ).footer() ).html(t_pkwt);
            $( api.column( 8 ).footer() ).html(t_os);
            $( api.column( 9 ).footer() ).html(gtotal);
        }
    });
}

function datatabel_jk(){
    var form = $('#formLaporankepegawaian')[0];
    var postData = new FormData(form);
    var  bulan = document.getElementById("inputBulan").value;
    var  tahun = document.getElementById("inputTahun").value;
    var  jenis = document.getElementById("inputJenis").value;

    tblListdata_jk.destroy();
    tblListdata_jk = $("#hotLaporanJK").DataTable({
        "responsive": true, "lengthChange": true, "autoWidth": false,
        retrieve: true,
        "order": [[ 0, "asc" ]],
        "columnDefs": [
        ],
        ajax: {
            url:  "<?php echo site_url('sdm/laporan_kepegawaian_rss/loadtabel_jk');?>",
            type: 'post',
            dataType: 'json',
            data: function ( d ) {
                d.bulan = bulan
                d.tahun = tahun
                d.jenis = jenis
            },
            beforeSend: function() {
            }
        },
        columns: [
            {"data": "JK", "width":"100px" },
            {"data": "SUM_TOTAL"},
            {"data": "PNS"},
            {"data": "PPPK"},
            {"data": "FKUGM"},
            {"data": "FKG"},
            {"data": "BLUT"},
            {"data": "BLUTT"},
            {"data": "DMITRA"},
            {"data": "PKWT"},
            {"data": "OS"},
        ],
        rowCallback: function (row, data, index) { },
        initComplete: function (settings, json) { },
        drawCallback: function () { },
        footerCallback: function (row, data, start, end, display) {
            var api = this.api();
            // converting to interger to find total
            var intVal = function ( i ) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };
 
            // computing column Total of the complete result 
            var t_1 = api .column( 1 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_2 = api .column( 2 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_3 = api .column( 3 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_4 = api .column( 4 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_5 = api .column( 5 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_6 = api .column( 6 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_7 = api .column( 7 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_8 = api .column( 8 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_9 = api .column( 9 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_10 = api .column( 10 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            // var t_11 = api .column( 10 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            
            // Update footer by showing the total with the reference of the column index 
            $( api.column( 0 ).footer() ).html('Total');
            $( api.column( 1 ).footer() ).html(t_1);
            $( api.column( 2 ).footer() ).html(t_2);
            $( api.column( 3 ).footer() ).html(t_3);
            $( api.column( 4 ).footer() ).html(t_4);
            $( api.column( 5 ).footer() ).html(t_5);
            $( api.column( 6 ).footer() ).html(t_6);
            $( api.column( 7 ).footer() ).html(t_7);
            $( api.column( 8 ).footer() ).html(t_8);
            $( api.column( 9 ).footer() ).html(t_9);
            $( api.column( 10 ).footer() ).html(t_10);
        }
    });
}


function datatabel_pendidikan(){
    var form = $('#formLaporankepegawaian')[0];
    var postData = new FormData(form);
    var  bulan = document.getElementById("inputBulan").value;
    var  tahun = document.getElementById("inputTahun").value;
    var  jenis = document.getElementById("inputJenis").value;

    tblListdata_pendidikan.destroy();
    tblListdata_pendidikan = $("#hotLaporanPendidikan").DataTable({
        "responsive": true, "lengthChange": true, "autoWidth": false,
        retrieve: true,
        "order": [[ 0, "asc" ]],
        "lengthMenu": [[20, 50, -1], [20, 50, "All"]],
        "columnDefs": [
            {
                "targets": [ 0 ],
                "visible": false,
                "searchable": true
            }
        ],
        ajax: {
            url:  "<?php echo site_url('sdm/laporan_kepegawaian_rss/loadtabel_pendidikan');?>",
            type: 'post',
            dataType: 'json',
            data: function ( d ) {
                d.bulan = bulan
                d.tahun = tahun
                d.jenis = jenis
            },
            beforeSend: function() {
            }
        },
        columns: [
            {"data": "NO_URUT" },
            {"data": "KETERANGAN", "width":"100px" },
            {"data": "SUM_TOTAL"},
            {"data": "PNS"},
            {"data": "PPPK"},
            {"data": "FKUGM"},
            {"data": "FKG"},
            {"data": "BLUT"},
            {"data": "BLUTT"},
            {"data": "DMITRA"},
            {"data": "PKWT"},
            {"data": "OS"},
        ],
        rowCallback: function (row, data, index) { },
        initComplete: function (settings, json) { },
        drawCallback: function () { },
        footerCallback: function (row, data, start, end, display) {
            var api = this.api();
            // converting to interger to find total
            var intVal = function ( i ) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };
 
            // computing column Total of the complete result 
            var t_1 = api .column( 1 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_2 = api .column( 2 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );  
            var t_3 = api .column( 3 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );    
            var t_4 = api .column( 4 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_5 = api .column( 5 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_6 = api .column( 6 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_7 = api .column( 7 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_8 = api .column( 8 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_9 = api .column( 9 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_10 = api .column( 10 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_11 = api .column( 11) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );

            // Update footer by showing the total with the reference of the column index 
            $( api.column( 0 ).footer() ).html('Total');
            $( api.column( 1 ).footer() ).html(t_1);
            $( api.column( 2 ).footer() ).html(t_2);
            $( api.column( 3 ).footer() ).html(t_3);
            $( api.column( 4 ).footer() ).html(t_4);
            $( api.column( 5 ).footer() ).html(t_5);
            $( api.column( 6 ).footer() ).html(t_6);
            $( api.column( 7 ).footer() ).html(t_7);
            $( api.column( 8 ).footer() ).html(t_8);
            $( api.column( 9 ).footer() ).html(t_9);
            $( api.column( 10 ).footer() ).html(t_10);
            $( api.column( 11 ).footer() ).html(t_11);
        }
    });
}

function datatabel_umur(){
    var form = $('#formLaporankepegawaian')[0];
    var postData = new FormData(form);
    var  bulan = document.getElementById("inputBulan").value;
    var  tahun = document.getElementById("inputTahun").value;
    var  jenis = document.getElementById("inputJenis").value;

    tblListdata_umur.destroy();
    tblListdata_umur = $("#hotLaporanUmur").DataTable({
        "responsive": true, "lengthChange": true, "autoWidth": false,
        retrieve: true,
        "order": [[ 0, "asc" ]],
        "columnDefs": [],
        ajax: {
            url:  "<?php echo site_url('sdm/laporan_kepegawaian_rss/loadtabel_umur');?>",
            type: 'post',
            dataType: 'json',
            data: function ( d ) {
                d.bulan = bulan
                d.tahun = tahun
                d.jenis = jenis
            },
            beforeSend: function() {
            }
        },
        columns: [
            {
                "data": null,
                render: function (data, type, full, meta) {
                    return meta.row + 1;
                },
                "width":"10px"
            },
            {"data": "JENIS_KETENAGAKERJAAN"},
            {"data": "A"},
            {"data": "B"},
            {"data": "C"},
            {"data": "D"},
            {"data": "E"},
            {"data": "F"},
            {"data": "G"},
            {"data": "H"},
            {"data": "I"},
            {"data": "J"},
            {"data": "TOTAL"},
        ],
        rowCallback: function (row, data, index) { },
        initComplete: function (settings, json) { },
        drawCallback: function () { },
        footerCallback: function (row, data, start, end, display) {
            var api = this.api();

            // converting to interger to find total
            var intVal = function ( i ) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };
 
            // computing column Total of the complete result 
            var t_1 = api .column( 1 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_2 = api .column( 2 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );  
            var t_3 = api .column( 3 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );    
            var t_4 = api .column( 4 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_5 = api .column( 5 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_6 = api .column( 6 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_7 = api .column( 7 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_8 = api .column( 8 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_9 = api .column( 9 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_10 = api .column( 10 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_11 = api .column( 11) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_12 = api .column( 12 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            
            // Update footer by showing the total with the reference of the column index 
            $( api.column( 0 ).footer() ).html('Total');
            $( api.column( 1 ).footer() ).html(t_1);
            $( api.column( 2 ).footer() ).html(t_2);
            $( api.column( 3 ).footer() ).html(t_3);
            $( api.column( 4 ).footer() ).html(t_4);
            $( api.column( 5 ).footer() ).html(t_5);
            $( api.column( 6 ).footer() ).html(t_6);
            $( api.column( 7 ).footer() ).html(t_7);
            $( api.column( 8 ).footer() ).html(t_8);
            $( api.column( 9 ).footer() ).html(t_9);
            $( api.column( 10 ).footer() ).html(t_10);
            $( api.column( 11 ).footer() ).html(t_11);
            $( api.column( 12 ).footer() ).html(t_12);
        }
    });
}

function datatabel_jabatan(){
    var form = $('#formLaporankepegawaian')[0];
    var postData = new FormData(form);
    var  bulan = document.getElementById("inputBulan").value;
    var  tahun = document.getElementById("inputTahun").value;
    var  jenis = document.getElementById("inputJenis").value;

    tblListdata_pendidikan.destroy();
    tblListdata_pendidikan = $("#hotLaporanJabatan").DataTable({
        "responsive": true, "lengthChange": true, "autoWidth": false,
        retrieve: true,
        // "order": [[ 1, "asc" ]],
        "lengthMenu": [[50, 100, 200, -1], [50, 100, 200, "All"]],
        "columnDefs": [
            // {
            //     "targets": [ 0 ],
            //     "visible": false,
            //     "searchable": false
            // }
        ],
        ajax: {
            url:  "<?php echo site_url('sdm/laporan_kepegawaian_rss/loadtabel_jabatan');?>",
            type: 'post',
            dataType: 'json',
            data: function ( d ) {
                d.bulan = bulan
                d.tahun = tahun
                d.jenis = jenis
            },
            beforeSend: function() {
            }
        },
        columns: [
            // {"data": "NO_URUT" },
            { "data": null,"sortable": false, 
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }  
            },
            {"data": "NO_URUT"},
            {"data": "LABEL_NAMA"},
            {"data": "PNS"},
            {"data": "PPPK"},
            {"data": "BLUT"},
            {"data": "BLUTT"},
            {"data": "DMITRA"},
            {"data": "BKO"},
            {"data": "FKUGM"},
            {"data": "PKWT"},
            {"data": "OS"},
            {"data": "SUM_TOTAL"},
        ],
        rowCallback: function (row, data, index) { },
        initComplete: function (settings, json) { },
        drawCallback: function () { },
        footerCallback: function (row, data, start, end, display) {
            var api = this.api();
            // converting to interger to find total
            var intVal = function ( i ) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };
 
            // computing column Total of the complete result 
            var t_1 = api .column( 1 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_2 = api .column( 2 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );  
            var t_3 = api .column( 3 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );    
            var t_4 = api .column( 4 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_5 = api .column( 5 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_6 = api .column( 6 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_7 = api .column( 7 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_8 = api .column( 8 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_9 = api .column( 9 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_10 = api .column( 10 ) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_11 = api .column( 11) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );
            var t_12 = api .column( 12) .data() .reduce( function (a, b) { return intVal(a) + intVal(b); }, 0 );

            // Update footer by showing the total with the reference of the column index 
            $( api.column( 0 ).footer() ).html('Total');
            $( api.column( 1 ).footer() ).html(t_1);
            $( api.column( 2 ).footer() ).html(t_2);
            $( api.column( 3 ).footer() ).html(t_3);
            $( api.column( 4 ).footer() ).html(t_4);
            $( api.column( 5 ).footer() ).html(t_5);
            $( api.column( 6 ).footer() ).html(t_6);
            $( api.column( 7 ).footer() ).html(t_7);
            $( api.column( 8 ).footer() ).html(t_8);
            $( api.column( 9 ).footer() ).html(t_9);
            $( api.column( 10 ).footer() ).html(t_10);
            $( api.column( 11 ).footer() ).html(t_11);
            $( api.column( 12 ).footer() ).html(t_12);
        }
    });
}

</script>

