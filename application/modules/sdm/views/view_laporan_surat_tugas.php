<style>
    .tanggal{
        width:60px;
        margin-top: 5px;
    }
    .title{
        width:20%;
    }
    .title2{
        width:17%;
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
    <span class="blinker right">LAPORAN SURAT TUGAS</span>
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
	        <form id="form" method="POST">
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
                        </table>
                        <table width="100%">
	                        <tr>
                                <td style="width: 20px;">
                                    <input type="checkbox" id="checkboxUnit" name="checkboxUnit" value="checkboxUnit">
                                </td>
	                            <td class="title2">Unit bagian</td>
	                            <td>
	                               <?= showDropdownSatkerByUserPrivilege() ?>
	                            </td>
	                        </tr>
                            <tr>
                                <td style="width: 20px;">
                                    <input type="checkbox" id="checkboxKsm" name="checkboxKsm" value="checkboxKsm">
                                </td>
                                <td class="title2">KSM</td>
                                <td>
                                    <select name="KSM" id="KSM" style="width:200px">
                                        <option value="00">SEMUA</option>
                                        <?php foreach($KSM as $k => $v) { ?>
                                            <option value="<?=$v['MST_UNIT_MSU_KODE']?>"><?=$v['MSMF_NAMA']?></option>
                                        <?php } ?>
                                    </select>
                                </td>
                            </tr>
                        </table>
                        <table width="100%">
	                        <tr>
                                <td>
                    <button type="button" id="cari" class="btn btn-info" style="width: 340px"><i
                                class="fa fa-lg fa-search"></i> Cari
                    </button>	                            </td>
	                        </tr>
	                        
	                    </table>                    
	                </div>
	            </div>
	        </form>
	    </div>
	    <br>
	</div>
</div>

<div class="row-fluid well">
    <div class="row-fluid">
        <div class="row-fluid wrapper-judul">
            <div class="span3">
                <h4 class="judul"></h4>
            </div>
            <div class="span9">
                <div class="btn-group right" style="margin-top: 6px; ">
                    <button type="button" id="btnCetakExcel" class="btn btn-primary"><i
                                class="fa fa-lg fa-print"></i> Cetak Excel
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div>
        <div style="position: relative">
            <div class="header_caption ui-widget-header ui-corner-top"></div>
            <div id="tblLoadingAnimation" class="small-spinner"
                 style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
        </div>
        <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
            <table id="tblSuratTugas">
                <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal Awal</th>
                    <th>Tanggal Akhir</th>
                    <th>Lama Dinas</th>
                    <th>No Surat Tugas</th>
                    <th>Kategori</th>
                    <th>Nama</th>
                    <th><?=ucfirst(LABEL_NIP)?></th>
                    <th>Acara</th>
                    <th>Lokasi</th>
                    <th>Tanggal Surat Tugas</th>
                    <th>Tanggal Order</th>
                    <th>Tanggal Selesai</th>
                    <th>Jenis Surat Tugas</th>
                    <th>Alokasi</th>
                    <th>Status Absen</th>
                    <th>Satker(KSM)</th>
                </tr>
                </thead>
                <tbody id="tbdSuratTugas"></tbody>
            </table>
        </div>
    </div>
</div>
<br><br><br><br>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script type="text/javascript">
var $hot = $('#hotLaporan');
var $hotInstance;

$(document).ready(function(){
        var $tblSuratTugas = $('#tblSuratTugas').DataTable({
            scrollY: "400px",
            scrollX: true,
            //scrollCollapse: true,
            paging: false,
            dom: 't',
            ajax: {
                url: '<?php echo site_url('sdm/laporan_surat_tugas/load_data'); ?>',
                type: 'post',
                data: function () {
                    return $('#form').serializeObject();
                }
            },
            columns: [
                {
                    data: null,
                    name: 'no',
                    className: 'col-center'
                },
                {"data": "tanggalAwal"},
                {"data": "tanggalAkhir"},
                {"data": "lamaDinas"},
                {"data": "noSuratTugas"},
                {"data": "kategori"},
                {"data": "namaPegawai"},
                {"data": "nip"},
                {"data": "acara"},
                {"data": "lokasi"},
                {"data": "tglSuratTugas"},
                {"data": "tglOrder"},
                {"data": "tglSelesai"},
                {"data": "jenisSUratTugas"},
                {"data": "alokasi"},
                {"data": "statusPresensi"},
                {"data": "satker"},
            ],
            rowCallback: function (row, data, index) {
                var no = index + 1;

                $(row).find('td:eq(0)').html(no);
            }
        });


        $('#cari').on('click', function () {
            showLoadingNotification();

            $tblSuratTugas.ajax.reload(function () {

                $tblSuratTugas.columns.adjust();
                hideLoadingNotification();
            });
        });
	

    $('#satker').select2();
    $('#satker').prepend('<option value="">- all -</option>');
    $('#KSM').select2();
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

$(document).on('click','#btnCetakExcel',function(){
    var urldownload = "<?php echo site_url('sdm/laporan_surat_tugas/cetak_data_excel') ?>" + "?" + $('#form').serialize();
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

</script>
<?php $this->load->view('view_general');