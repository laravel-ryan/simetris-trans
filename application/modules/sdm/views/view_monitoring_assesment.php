<script type="text/javascript">
    var link=document.createElement('link');
    link.rel='stylesheet';
    link.href="<?php echo base_url() ?>assets/css/global/trans_bs_simplex.css";
    $("head").append(link);
    var link=document.createElement('link');
    link.rel='stylesheet';
    link.href="<?php echo base_url() ?>assets/css/global/trans_keuangan_v3.css";
    $("head").append(link);
</script>

<style type="text/css">
	.dataTables_filter {
        display: none;  
    }
    .body-cell-right {
        text-align: right;
        vertical-align: middle;
    } 
    .label-row-belum-selesai {
        background-color: #FFFFFF !important;
    }
    .label-row-selesai-belum-kirim {
        background-color: #def0c4 !important;
    }
    .label-row-selesai-sudah-kirim {
        background-color: #EEEEEE !important;
    }
    .form-section {
        margin-bottom: 20px;
    }
    .form-subsection {
        margin-left: 37px;
        margin-bottom: 15px;
    }
    .form-field {
        margin-left: 40px;
        margin-bottom: 15px;
    }
    .form-title {
        font-weight: bold;
        margin-bottom: 10px;
    } 
    .form-subtitle {
        margin-left: 20px;
        /* font-weight: bold; */
        margin-bottom: 10px;
    }
    .radio-group {
        margin-left: 20px;
    }
    .inline-input{
        display: inline-block;
        width: auto;
    }
    .parentheses {
        font-style: italic;
        color: #555;
    }

     
</style>
 
 
<?php $this->load->view('akuntansi/view_akuntansi'); ?>

<div id="idModalKonfirmasiTes" class="modal fade" role="dialog" data-backdrop="static" data-keyboard="false">
	<div class="modal-dialog modal-sm">
		<div class="modal-content">
			<div class="modal-header btn-success">
				<h4 class="modal-title">Pengiriman data Tes</h4>
			</div>
			<div class="modal-body">
                <form class="form-horizontal">
                    <div class="control-group">
                        <label class="control-label">Mohon pilih Lokasi Aplikasi MMPI-2 : </label>
                        <div class="controls">
                            <?php
                                $cnt= 1;
                                foreach ($listIpMmpi as $key) {
                                    if ($cnt == 1) {
                                        echo '<input type="radio" name="ipKomputer" value="' . $key . '" checked>&nbsp;&nbsp;'.$key.'<br>';
                                    }else{
                                        echo '<input type="radio" name="ipKomputer" value="' . $key . '">&nbsp;&nbsp;'.$key.'<br>';
                                    }
                                    $cnt++;
                                }
                            ?>
                        </div>
                    </div>
                    <br>
                    <br>
                    <div class="control-group">
                        <label class="control-label">Kirim data Tes untuk pasien ?</label>
                    </div>
                </form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn close-modal-confirm" data-dismiss="modal">Tutup</button>
				<button type="button" class="btn btn-primary btn-post-tes">Proses</button>
			</div>
		</div>
	</div>
</div>

<div id="idModalAddKeteranganTes" class="modal fade" role="dialog" data-backdrop="static" data-keyboard="false">
	<div class="modal-dialog modal-sm">
		<div class="modal-content">
			<div class="modal-header btn-warning">
				<h4 class="modal-title">Tambah Keterangan Tes</h4>
			</div>
			<div class="modal-body">
				<form>
					<textarea class="form-control" name="KETERANGAN_VERIF" id="idKeteranganVerif" rows="4"></textarea>
                </form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn" data-dismiss="modal">Tutup</button>
				<button type="button" class="btn btn-success" id="btnAddKeteranganVerif" >Simpan</button>
			</div>
		</div>
	</div>
</div>

<div id="idModalMessageError" class="modal fade" role="dialog" data-backdrop="static" data-keyboard="false">
	<div class="modal-dialog modal-sm">
		<div class="modal-content">
			<div class="modal-header btn-warning">
				<h4 class="modal-title">Pesan Kesalahan</h4>
			</div>
			<div class="modal-body">
				<form>
					<table id="table_error_message" class="table-condensed"> </table>
                </form>
			</div>
			<br>
			<div class="modal-footer">
				<button type="button" class="btn" data-dismiss="modal">Tutup</button>
			</div>
		</div>
	</div>
</div>

<div id="idModalHelpWawancara" class="modal fade" role="dialog" data-backdrop="static" data-keyboard="false">
	<div class="modal-dialog modal-sm">
		<div class="modal-content">
			<div class="modal-header btn-warning">
				<h4 class="modal-title">Tambah Keterangan Tes</h4>
			</div>
			<div class="modal-body">
				<table class="table table-bordered table-condensed" style="margin-bottom:0;">
                    <thead>
                        <tr>
                            <th class="header-cell">Skor</th>
                            <th class="header-cell">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>17 – 20</td>
                            <td>Baik</td>
                        </tr>
                        <tr>
                            <td>9  – 16</td>
                            <td>Cukup</td>
                        </tr>
                        <tr>
                            <td>0 – 8</td>
                            <td>Kurang</td>
                        </tr>
                    </tbody> 
                </table>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn" data-dismiss="modal">Tutup</button> 
			</div>
		</div>
	</div>
</div>

 
 
<div class="container">
    <div class="row">
        <div class="col-sm-2 col-md-2 col-lg-2">
            <div class="panel panel-default-simrs">
                <div class="panel-heading">
                    <div class="btn-group pull-right" style="margin: -10px -15px 0 0;">
                        <button type="button" id="btnReset" class="btn btn-warning"><i class="icon-white icon-refresh"></i>Reset</button>
                        <button type="button" id="btnSearch" class="btn btn-info" <?php echo checkPriviledge($modulid, 'V'); ?>><i class="icon-white icon-search"></i>Tampilkan</button>
                    </div>
                    <h3 class="panel-title"><i class="glyphicon glyphicon-search"></i>&nbsp;&nbsp;<span >CARI</span>
                    </h3>
                </div>
                <div class="panel-body"> 
                    <form  id="formSearchTest" autocomplete="off">  
                        <div class="form-group">
							<label>Tanggal Tes</label>
							<div class="input-group">
                                <input class="datepicker form-control date-masked" style="margin: 0; border-radius: 0;" data-inputmask="'alias': 'date'" type="text" data-date-format="DD-MM-YYYY" id="idTglAwalInputTest" name="tglAwalInputTest" value="<?php echo date('d-m-Y'); ?>">
                                <span class="input-group-addon">s/d</span>
                                <input class="datepicker form-control date-masked" style="margin: 0; border-radius: 0;" data-inputmask="'alias': 'date'" type="text" data-date-format="DD-MM-YYYY" id="idTglAkhirInputTest" name="tglAkhirInputTest" value="<?php echo date('d-m-Y'); ?>">
                                <span class="input-group-addon">
                                    <input id="idCheckTanggalInputTes" type="checkbox" checked name="checkTanggalInputTes">             
                                </span>
							</div> 
						</div> 
						<div class="form-group">
							<label>No RM</label>
							<input type="text" class="form-control" name="noRm">
						</div>
						<div class="form-group">
							<label>No Registrasi</label>
							<input type="text" class="form-control" name="noRegistrasi">
						</div>
                        <div class="form-group">
							<label>Nama Pasien</label>
							<input type="text" class="form-control" name="namaPasien">
						</div> 
						<div class="form-group">
							<label>Status</label>
							<select class="form-control" name="statusTes">
                                <option value="">...</option>
                                <option value="1">Belum Selesai</option>
                                <option value="2">Selesai (Belum Kirim)</option>
                                <option value="3">Selesai (Sudah Kirim)</option>
                            </select>
						</div>
                    </form>   
                </div>
            </div>
            <div class="alert alert-info">
            <b>Perhatian!</b><br>
            Apabila data Tes yang dikirimkan berhasil tapi tidak muncul di <b>Aplikasi MMPI-2</b>, mohon buka-tutup dan lakukan pencarian kembali by ID Number atau Nama.
            </div>
            <div class="panel panel-default-simrs">
                <div class="panel-heading">
                    <h3 class="panel-title"><i class="glyphicon glyphicon-info-sign"></i>&nbsp;&nbsp;<span>KETERANGAN</span></h3>
                </div>
                <div class="panel-body">
                    Data yang ditampilkan adalah data tes yang sudah mulai dikerjakan oleh peserta di aplikasi MMPI-2.
                    <br><br>
                    <ul class="list-group">
                        <li class="list-group-item label-row-belum-selesai">Belum Selesai</li> 
                        <li class="list-group-item label-row-selesai-belum-kirim" >Selesai (Belum Kirim)</li>
                        <li class="list-group-item label-row-selesai-sudah-kirim" >Selesai (Sudah Kirim)</li>
                    </ul>   
                    <b>Durasi</b> adalah waktu mulai pengerjaan Pertanyaan Pertama sampai selesai pengerjaan Pertanyaan Terakhir.
                    <br><br>
                    <b>Verified</b> adalah status default yang otomatis setelah data Tes dikirimkan. Status ini bisa diubah menjadi <b>Invalid</b> jika hasil Tes tidak bisa terbaca.
                </div>
            </div>
        </div>
        <div class="col-sm-10 col-md-10 col-lg-10">
            <div class="panel panel-default-simrs">
                <div class="panel-heading">
                    <h3 class="panel-title"><i class="glyphicon glyphicon-search"></i>&nbsp;&nbsp;<span >MONITORING DATA TES</span>
                    </h3>
                </div>
                <div class="panel-body" style="padding:0px 0px 0px 0px"> 
                    <table id="table_assesment" class="table compact" style="width: 100%;"> 
						<thead>
                            <tr>
								<th class="header-cell">PILIH</th>
								<th class="header-cell">TGL KIRIM</th>
								<th class="header-cell">KIRIM</th>
								<th class="header-cell">ID NUMBER</th>
								<th class="header-cell">VERIFIED ?</th>
								<th class="header-cell">IP KOMP.</th>
                                <th class="header-cell">TGL TES</th>
                                <th class="header-cell">NO RM</th>
                                <th class="header-cell">NAMA PASIEN</th>
                                <th class="header-cell">TGL LAHIR</th>
                                <th class="header-cell">NO REGISTRASI</th> 
                                <th class="header-cell">MARITAL</th>
                                <th class="header-cell">KETERANGAN TES</th>
                                <th class="header-cell">SOAL/DIJAWAB</th>  
                                <th class="header-cell">MULAI</th> 
                                <th class="header-cell">SELESAI</th> 
                                <th class="header-cell">DURASI</th> 
                                <th class="header-cell">STATUS</th> 
                            </tr>
                        </thead> 
					</table> 
                </div>
            </div> 

            <ul class="nav nav-tabs" id="assesmentTabs" role="tablist" style="display: flex; align-items: center;">
                <li class="active">
                    <a href="#tab-detail-jawaban" role="tab" data-toggle="tab">
                        <i class="glyphicon glyphicon-list-alt"></i> DETAIL JAWABAN
                    </a>
                </li>
                <li>
                    <a href="#tab-input-hasil-tes" role="tab" data-toggle="tab">
                        <i class="glyphicon glyphicon-file"></i> INPUT HASIL TES MMPI
                    </a>
                </li> 
                <li>
                    <a href="#tab-laporan-hasil-tes" role="tab" data-toggle="tab">
                        <i class="glyphicon glyphicon-book"></i> HASIL TES MMPI DAN WAWANCARA
                    </a>
                </li> 
                <span class="badge" style="margin-left: auto; font-weight: bold;font-size: large;" id="idTextNamaDipilih"></span>
            </ul>
            <div class="tab-content" style="margin-top: 10px;">
                <div class="tab-pane fade in active" id="tab-detail-jawaban">
                    <div class="panel panel-default-simrs panel-detail-jawaban">
                        <div class="panel-heading">
                            <h3 class="panel-title">
                                <i class="glyphicon glyphicon-pencil"></i>&nbsp;&nbsp;
                                <span>DETAIL PENGERJAAN</span>
                            </h3>
                        </div>
                        <div class="panel-body" style="padding:0px 0px 0px 15px">
                            <table id="table_detail_assesment" class="table compact" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th class="header-cell">ID NUMBER</th>
                                        <th class="header-cell">NO URUT</th>
                                        <th class="header-cell">SOAL</th>
                                        <th class="header-cell">JAWABAN</th>
                                        <th class="header-cell">TIMESTAMP</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div> 
                <div class="tab-pane fade" id="tab-input-hasil-tes">
                    <div class="panel panel-default-simrs panel-laporan-hasil-tes">
                        <div class="panel-heading">
                            <h3 class="panel-title">
                                <i class="glyphicon glyphicon-pencil"></i>&nbsp;&nbsp;
                                <span>INPUT HASIL TES MMPI DAN WAWANCARA</span>
                            </h3>
                        </div>
                        <div class="panel-body" style="padding:0px 0px 0px 15px">
                           <div class="col-md-10 col-md-offset-1" style="font-size: 15px;"> 
                                <form>
                                    <br> 
                                    <div class="form-section">
                                        <div class="form-title"><b>I. NARASI MMPI</b></div>
                                        <div class="form-subtitle"> ❖ Sikap Terhadap Tes</div>
                                        <div class="form-subsection">
                                            <p>Responden mengisi tes dengan lengkap, 
                                                <select class="form-control inline-input input-sm">
                                                    <option>KURANG</option>
                                                    <option>CUKUP</option>
                                                </select> 
                                                konsisten dalam merespon materi tes; melaporkan dengan berusaha 
                                                <select class="form-control inline-input input-sm">
                                                    <option>MENUNJUKKAN</option>
                                                    <option>TIDAK MENUNJUKKAN</option>
                                                </select> 
                                                kesan yang baik dalam tes.
                                            </p> 
                                            <p>
                                                ( VRIN = <select class="form-control inline-input input-sm">
                                                    <option>0</option>
                                                    <option>1</option>
                                                    <option>2</option>
                                                </select>; 
                                                TRIN = <select class="form-control inline-input input-sm">
                                                    <option>0</option>
                                                    <option>1</option>
                                                    <option>2</option>
                                                </select> ; 
                                                L = <select class="form-control inline-input input-sm">
                                                    <option>0</option>
                                                    <option>1</option>
                                                    <option>2</option>
                                                </select> )  
                                                <button type="button" class="btn btn-info btn-xs btn-help-skor">
                                                    <i class="glyphicon glyphicon-question-sign"></i> 
                                                </button>
                                            </p>
                                        </div>
                                        <div class="form-subtitle"> ❖ Deskripsi Kepribadian</div>
                                        <div class="form-subsection"> 
                                                <p>
                                                    Profil kepribadian saat ini <select class="form-control inline-input input-sm">
                                                        <option>ADA</option>
                                                        <option>TIDAK ADA</option></select> peninggian; jika ada peninggian ada pada skala: 
                                                    <input type="text" class="form-control inline-input input-sm" style="width: 50px;">, 
                                                    <input type="text" class="form-control inline-input input-sm" style="width: 50px;">, 
                                                    <input type="text" class="form-control inline-input input-sm" style="width: 50px;">
                                                    <span class="parentheses"> ( Angka di Sumbu Y > 65) </span>
                                                </p>
                                                <p> 
                                                    Saat ini <select class="form-control inline-input input-sm">
                                                        <option>ADA</option>
                                                        <option>TIDAK ADA</option></select>
                                                    stressor atau konflik di dalam diri responden 
                                                    <span class="parentheses"> ( Angka di Sumbu Y > 65 )</span>
                                                </p>
                                                <p>
                                                    Pengamatan terhadap ciri kepribadian Responden merupakan seorang 
                                                    yang <select class="form-control inline-input input-sm">
                                                        <option>MEMILIKI</option>
                                                        <option>KURANG MEMILIKI</option>
                                                    </select> kepedulian dan tanggung jawab sosial; 
                                                    ia <select class="form-control inline-input input-sm">
                                                        <option>PEDULI</option>
                                                        <option>KURANG PEDULI</option>
                                                    </select> pada lingkungannya dan <select class="form-control inline-input input-sm">
                                                        <option>PROAKTIF</option>
                                                        <option>KURANG PROAKTIF</option>
                                                    </select> membantu orang lain yang membutuhkan bantuannya.
                                                    ( Hs = <select class="form-control inline-input input-sm">
                                                        <option>0</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                    </select>; Pd = <select class="form-control inline-input input-sm">
                                                        <option>0</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                    </select> ; Re = <select class="form-control inline-input input-sm">
                                                        <option>0</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                    </select> ) 
                                                </p>
                                                <p>
                                                    Keinginan berkembang saat ini <select class="form-control inline-input input-sm">
                                                        <option>KURANG</option>
                                                        <option>CUKUP</option>
                                                    </select> tinggi; responden <select class="form-control inline-input input-sm">
                                                        <option>MEMILIKI</option>
                                                        <option>KURANG MEMILIKI</option>
                                                    </select> motivasi dan ambisi mencapai apa yang diinginkan dan merancang masa depannya.
                                                    ( Do = <select class="form-control inline-input input-sm">
                                                        <option>0</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                    </select> ; TPA = <select class="form-control inline-input input-sm">
                                                        <option>0</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                    </select> ; Anx = <select class="form-control inline-input input-sm">
                                                        <option>0</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                    </select> ) 
                                                </p>
                                                <p>
                                                    Kemampuan responden bekerja sendiri <select class="form-control inline-input input-sm">
                                                        <option>CUKUP</option>
                                                        <option>KURANG</option>
                                                    </select> dan kemampuannya bekerja dalam kelompok <select class="form-control inline-input input-sm">
                                                        <option>CUKUP</option>
                                                        <option>KURANG</option>
                                                    </select>.
                                                    ( WRK = <select class="form-control inline-input input-sm">
                                                        <option>0</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                    </select> ; RC3 = <select class="form-control inline-input input-sm">
                                                        <option>0</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                    </select> ; RC4 = <select class="form-control inline-input input-sm">
                                                        <option>0</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                    </select> ) 
                                                </p>
                                                <p>
                                                    Dalam pergaulan dan pengambilan keputusan ia bersikap <select class="form-control inline-input input-sm">
                                                        <option>DAPAT</option>
                                                        <option>KURANG DAPAT</option>
                                                    </select> mempertimbangkan pendapat orang lain.
                                                    ( RC3 = <select class="form-control inline-input input-sm">
                                                        <option>0</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                    </select> ; RC4 = <select class="form-control inline-input input-sm">
                                                        <option>0</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                    </select> ; Ma = <select class="form-control inline-input input-sm">
                                                        <option>0</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                    </select> ) 
                                                </p>
                                                <p>
                                                    Minat, kegiatan, atau hobinya <select class="form-control inline-input input-sm">
                                                        <option>MEMBUTUHKAN</option>
                                                        <option>TIDAK MEMBUTUHKAN</option>
                                                    </select> pemikiran yang mendalam dan kehalusan/ketelitian dan <select class="form-control inline-input input-sm">
                                                        <option>TIDAK MENYUKAI</option>
                                                        <option>MENYUKAI</option>
                                                    </select> aktivitas yang membutuhkan kecekatan motorik dan bersifat kompetitif.
                                                    ( Ma(low score) = <select class="form-control inline-input input-sm">
                                                        <option>0</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                    </select> ; Do = <select class="form-control inline-input input-sm">
                                                        <option>0</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                    </select> ; Es = <select class="form-control inline-input input-sm">
                                                        <option>0</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                    </select> ) OBS? 
                                                </p>
                                                <p>
                                                    Daya tahan mentalnya <select class="form-control inline-input input-sm">
                                                        <option>CUKUP</option>
                                                        <option>KURANG</option>
                                                    </select> baik, ia <select class="form-control inline-input input-sm">
                                                        <option>MAMPU</option>
                                                        <option>KURANG MAMPU</option>
                                                    </select> menghadapi tekanan yang tertuju padanya.
                                                    ( Es = <select class="form-control inline-input input-sm">
                                                        <option>0</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                    </select> ; Do = <select class="form-control inline-input input-sm">
                                                        <option>0</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                    </select> ; Re = <select class="form-control inline-input input-sm">
                                                        <option>0</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                    </select> )  
                                                </p> 
                                        </div>
                                        <div class="form-subtitle">
                                            <div class="form-group">
                                                ❖ <b>Nilai MMPI : </b> 
                                                <input type="number" class="form-control inline-input input-sm" style="width: 100px;" value="0"  min="0" max="100" oninput="if(this.value > 100) this.value = 100;"> 
                                                <button type="button" class="btn btn-info btn-xs" id="btnHelpMmpi">
                                                    <i class="glyphicon glyphicon-question-sign"></i>
                                                </button>
                                            </div> 
                                        </div>
                                       
                                    </div>
                                     
                                    <div class="form-section">
                                        <div class="form-title"><b>II. WAWANCARA</b></div>
                                        <div class="form-subtitle"> ❖ Data demografi 
                                            <select class="form-control inline-input input-sm">
                                                <option>0</option>
                                                <option>1</option>
                                                <option>2</option>
                                            </select>
                                        </div>
                                        <div class="form-subtitle"> ❖ Motivasi
                                            <select class="form-control inline-input input-sm">
                                                <option>0</option>
                                                <option>1</option>
                                                <option>2</option>
                                            </select>
                                        </div>
                                        <div class="form-subtitle"> ❖ Perkembangan kepribadian dari kecil hingga dewasa
                                            <select class="form-control inline-input input-sm">
                                                <option>0</option>
                                                <option>1</option>
                                                <option>2</option>
                                            </select>
                                        </div>
                                        <div class="form-subtitle"> ❖ Pengalaman stres, bagaimana menghadapi, kapan harus mencari bantuan	
                                            <select class="form-control inline-input input-sm">
                                                <option>0</option>
                                                <option>1</option>
                                                <option>2</option>
                                            </select>
                                        </div>
                                        <div class="form-subtitle"> ❖ Riwayat gangguan jiwa	
                                            <select class="form-control inline-input input-sm">
                                                <option>0</option>
                                                <option>1</option>
                                                <option>2</option>
                                            </select>
                                        </div>
                                        <div class="form-subtitle"> ❖ Pengalaman kerja, organisasi, prestasi akademik dan non akademik
                                            <select class="form-control inline-input input-sm">
                                                <option>0</option>
                                                <option>1</option>
                                                <option>2</option>
                                            </select>
                                        </div>
                                        <div class="form-subtitle"> ❖ Pengalaman relasi interpersonal	
                                            <select class="form-control inline-input input-sm">
                                                <option>0</option>
                                                <option>1</option>
                                                <option>2</option>
                                            </select>
                                        </div>
                                        <div class="form-subtitle"> ❖ Strength & weakness	
                                            <select class="form-control inline-input input-sm">
                                                <option>0</option>
                                                <option>1</option>
                                                <option>2</option>
                                            </select>
                                        </div>
                                        <div class="form-subtitle"> ❖ First taker atau retaker (Apa yang menyebabkan gagal, apa yang sudah diperbaiki dan disiapkan saat ini)	
                                            <select class="form-control inline-input input-sm">
                                                <option>0</option>
                                                <option>1</option>
                                                <option>2</option>
                                            </select>
                                        </div> 
                                        <div class="form-subtitle">  
                                            <div class="form-group">
                                                ❖ <b>Nilai Wawancara : </b> 
                                                <input type="number" class="form-control inline-input input-sm" style="width: 100px; margin-right: 10px;" value="0" min="0" max="100" oninput="if(this.value > 100) this.value = 100;">
                                                <button type="button" class="btn btn-info btn-xs" id="btnHelpWawancara">
                                                    <i class="glyphicon glyphicon-question-sign"></i> 
                                                </button>
                                            </div> 
                                        </div>
                                    </div>
                                    <br>
                                    <div class="form-title"><b>TOTAL</b> <input type="number" readonly class="form-control inline-input input-sm" style="width: 100px; margin-right: 10px;" value="0" min="0" max="100"></div>
                                    <table class="table table-bordered table-condensed">
                                        <thead>
                                            <tr>
                                                <th class="header-cell">Keterangan</th>
                                                <th class="header-cell">Nilai MMPI</th>
                                                <th class="header-cell">Nilai Wawancara</th>
                                                <th class="header-cell">Jumlah</th>
                                                <th class="header-cell">HASIL</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Baik</td>
                                                <td>10 – 12</td>
                                                <td>17 – 20</td>
                                                <td>27 - 32</td>
                                                <td>Direkomendasikan</td>
                                            </tr>
                                            <tr>
                                                <td>Cukup</td>
                                                <td>4 – 9</td>
                                                <td>19 – 16</td>
                                                <td>13 – 26</td>
                                                <td>Masih dapat direkomendasikan dengan pertimbangan tertentu</td>
                                            </tr>
                                            <tr>
                                                <td>Kurang</td>
                                                <td>0 – 3</td>
                                                <td>0 – 8</td>
                                                <td>0 – 12</td>
                                                <td>Tidak dapat direkonendasikan</td>
                                            </tr>
                                        </tbody> 
                                    </table> 
                                    <div class="form-group text-center">
                                        <button type="button" class="btn btn-primary">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="tab-laporan-hasil-tes">
                    <div class="panel panel-default-simrs panel-laporan-hasil-tes">
                        <div class="panel-heading">
                            <h3 class="panel-title">
                                <i class="glyphicon glyphicon-pencil"></i>&nbsp;&nbsp;
                                <span>HASIL TES MMPI DAN WAWANCARA</span>
                            </h3>
                        </div>
                        <div class="panel-body" style="padding:0px 0px 0px 15px">
                           <div class="col-md-10 col-md-offset-1" style="font-size: 15px;"> 
                                <form>
                                     <iframe id="idFrameIsiBerkas" 
                                        src="" 
                                        height="70%" 
                                        width="100%">
                                    </iframe>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <script>
                // Ensure tab works if not already initialized
                $(function () {
                    $('#assesmentTabs a').click(function (e) {
                        e.preventDefault();
                        if ($(this).attr('href') === '#tab-laporan-hasil-tes') {  
                            let url = '<?php echo site_url('sdm/monitoring_assesment/getDokumenMmpi'); ?>?ID_KUNJUNGAN=' + $objInputTest.ID_KUNJUNGAN;
                            let el = document.getElementById('idFrameIsiBerkas');
					        el.src = url;
                        }
                        $(this).tab('show');
                    });
                });
            </script>
        </div> 
    </div>
 
</div>
<br>

<br><br><br><br>

<script type="text/javascript" src="<?php echo base_url('assets/js/global/jquery.fileDownload.js'); ?>"></script>
<script type="text/javascript" src="<?php echo base_url('assets/js/global/trans_akuntansi.js'); ?>"></script>

<script type="text/javascript">


	var $objInputTest = {};
    
	var isCheckedAllSep = false; 
	var isModeSelectedAllSep = false;
	var UPDATE_MODE = false;
	var BATCH_FROM_XLS = false;


	var $table_assesment;
	var $table_detail_assesment;

	var $listProsesKunj = [];
    var msg='';
    var $errorMessage = [];
    var $totalData = 0;
    var temp = [];
    var $chunk = 1;
    var div = 0;
    var $currentProgress = 0;
    var percentage = 0;
	$('.progress .bar').css('width', percentage+'%'); 
 

	$(document).ready(function () {
  
		$('.datepicker').datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			endDate: new Date(),
			autoclose: true
		}); 

		$('.input-select2').select2();

		clearFormSearch();

		$table_assesment = $('#table_assesment').DataTable({
            scrollY: true,
            scrollX: true,
            scrollCollapse: true,
            pagingType: 'full_numbers',
            pageLength: 10,
			bLengthChange: false,
			bPaginate: true,
            bFilter: false,
			bSort : false,
            bInfo: true,
            // autoWidth: true,
            dom: 'Bfrtip',
            buttons: [
                'copy', 'csv', 'excel' 
            ],
            columns: [
                {
					data: 'ID_INPUT_TEST',
					name: 'ID_INPUT_TEST',
					render: function(data, type, row, meta) {

                        let txtLabel = "";
                        let btn ="";
                        if (row.KODE_STATUS_VERIF != '2') {
                            btn = '<div style="display: flex; gap: 5px; align-items: center;">';
                            btn += '<button type="button" class="btn btn-xs btn-pilih-tes btn-info" title="Lihat Detail"><i class="icon icon-white glyphicon glyphicon-ok"></i></button>';
                            btn += '</div>';
                        }

                        return btn;
					}
				}, 
				{
					data: 'ID_INPUT_TEST',
					name: 'ID_INPUT_TEST',
					render: function(data, type, row, meta) {
                        let txtBtn = "<i>Kirim Jawaban</i>";
                        let txtLabel = "";
                        let btn ="";
                        if (row.KODE_STATUS_VERIF != '2') { 
                            if (!isEmpty(row.TGL_VERIFIKASI)) {
                                txtBtn = "<i>Kirim Ulang</i>";
                                if (row.TGL_VERIFIKASI) {
                                    var tglJam = row.TGL_VERIFIKASI.split(' ');
                                    if (tglJam.length === 2) {
                                        txtLabel = tglJam[0] + '<br>' + tglJam[1] + '<br>';
                                    } else {
                                        txtLabel = row.TGL_VERIFIKASI + '<br>';
                                    }
                                }
                            } 
                            btn = txtLabel;
                        }

                        return btn;
					}
				}, 
                {
					data: 'ID_INPUT_TEST',
					name: 'ID_INPUT_TEST',
					render: function(data, type, row, meta) {
                        let txtBtn = "Kirim Jawaban";
                        let txtLabel = "";
                        let btn ="";
                        if (row.KODE_STATUS_VERIF != '2') { 
                            if (!isEmpty(row.TGL_VERIFIKASI)) {
                                txtBtn = "Kirim Ulang";
                            }
                            
                            btn = '<div style="display: flex; gap: 5px; align-items: center;">';
                            btn += '<button type="button" class="btn btn-xs btn-kirim-tes btn-primary" title="'+txtBtn+'"><i class="icon icon-white glyphicon glyphicon-send"></i></button>';
                            btn += '</div>';
                        }

                        return btn;
					}
				}, 
                {data: 'ID_INPUT_TEST', name: 'ID_INPUT_TEST', visible: true},
                {
                    data: 'NAMA_STATUS_VERIF', 
                    name: 'NAMA_STATUS_VERIF', 
                    visible: true,
                    render: function(data, type, row, meta) {
                        let btn = data;
                        if (row.KODE_STATUS_VERIF == '1') { // 0: belum verif, 1: sudah verif, 2: tidak valid
                            btn = '<span style="color: black; font-weight: bold;">' + data + '</span>&nbsp;<button type="button" class="btn btn-xs btn-remove-verify btn-danger"><i class="icon icon-white glyphicon glyphicon-remove"></i></button>';
                        }else if (row.KODE_STATUS_VERIF == '2') {
                            btn = '<span style="color: red;">' + data + '</span>';
                        }
                        return btn;
					}
                },
                {data: 'IP_KOMPUTER', name: 'IP_KOMPUTER', visible: true},
                {data: 'TGL_INPUT', name: 'TGL_INPUT', visible: true},
                {data: 'NO_RM', name: 'NO_RM', visible: true},
                {data: 'NAMA_PASIEN', name: 'NAMA_PASIEN', visible: true},
                {data: 'TGL_LAHIR', name: 'TGL_LAHIR', visible: true},
                {data: 'NO_REGISTRASI', name: 'NO_REGISTRASI', visible: true},
                {data: 'STATUS_MENIKAH', name: 'STATUS_MENIKAH', visible: true},
                {
                    data: 'KETERANGAN_VERIF', 
                    name: 'KETERANGAN_VERIF', 
                    visible: true,
                    render: function(data, type, row, meta) {
                        let keterangan = '';
                        if (!isEmpty(data)) {
                            keterangan = data;
                        }
                        let btn = '<button type="button" class="btn btn-xs btn-keterangan-tes btn-warning" title="Ubah Keterangan Tes"><i class="icon icon-white glyphicon glyphicon-pencil"></i></button>&nbsp;&nbsp;'+keterangan;
                        return btn;
                    }
                
                },
                // {data: 'JML_SOAL', name: 'JML_SOAL', visible: true},
                {
                    data: 'JML_SOAL_DIJAWAB', 
                    name: 'JML_SOAL_DIJAWAB', 
                    visible: true,
                    render: function(data, type, row, meta) {
                        let txtLabel = row.JML_SOAL+"/ "+data;
                        let jmlDijawab = parseFloat(data);
                        if (jmlDijawab > 0) {
                            txtLabel = row.JML_SOAL+"/ <b>"+data+"</b>";
                        }
                        return txtLabel;
                    }
                },
                {data: 'JAM_MULAI', name: 'JAM_MULAI', visible: true},
                {data: 'JAM_SELESAI', name: 'JAM_SELESAI', visible: true},
                {data: 'TOTAL_WAKTU_PENGERJAAN', name: 'TOTAL_WAKTU_PENGERJAAN', visible: true},
                {
                    data: 'ID_INPUT_TEST',
					name: 'ID_INPUT_TEST',
					render: function(data, type, row, meta) {
                        let txtLabel = "Tidak Ada";
                        let jmlSoal = parseFloat(row.JML_SOAL);
                        let jmlSoalDijawab = parseFloat(row.JML_SOAL_DIJAWAB);
                        if (jmlSoalDijawab < 1) {
                            txtLabel = "<i>Belum Dijawab</i>";
                        }
                        if (jmlSoal > jmlSoalDijawab) {
                            txtLabel = "<i>Belum Selesai</i>"; 
                        }
                        if (jmlSoal <= jmlSoalDijawab) {
                            if (isEmpty(row.TGL_VERIFIKASI)) {
                                txtLabel = "<i>Selesai (Belum Kirim)</i>"; 
                            } else {
                                txtLabel = "<b>Selesai (Sudah Kirim)</b>";
                            }
                        }
                        return txtLabel;
					}
				},  
            ],
			rowCallback: function (row, data, index) {
				// $('td', row).attr('nowrap', 'nowrap');
                $node = this.api().row(row).nodes().to$(); 

                $node.removeClass('label-row-selesai-belum-kirim');
                $node.removeClass('label-row-selesai-sudah-kirim');
                let jmlSoal = parseFloat(data.JML_SOAL);
                let jmlSoalDijawab = parseFloat(data.JML_SOAL_DIJAWAB);

                if (jmlSoal <= jmlSoalDijawab) {
                    if (!isEmpty(data.TGL_VERIFIKASI)) {
                        $node.addClass('label-row-selesai-sudah-kirim');
                    }else{
                        $node.addClass('label-row-selesai-belum-kirim');
                    }
                } 
			}
        });

        $table_detail_assesment = $('#table_detail_assesment').DataTable({
            paging: false,
			scrollY: true,
			scrollY: '580px',
			scrollCollapse: true,
			pagingType: 'full_numbers', 
			bLengthChange: false,
            bFilter: false,
			bSort : false,
            bInfo: false,
            searching: true,
            processing: false,
            deferRender: false,
            autoWidth: true, 
            columns: [
				 
                {data: 'ID_INPUT_TEST', width: '5%', name: 'ID_INPUT_TEST', visible: false},
                {data: 'NO_URUT', width: '5%', name: 'NO_URUT', visible: true},
                {data: 'TEXT_SOAL', width: '60%', name: 'TEXT_SOAL', visible: true},
                {data: 'TEXT_JAWABAN', width: '15%',name: 'TEXT_JAWABAN', visible: true},
                {data: 'LASTUPDATE', width: '25%',name: 'LASTUPDATE', visible: true} 
            ],
			rowCallback: function (row, data, index) {
				// $('td', row).attr('nowrap', 'nowrap');
                $node = this.api().row(row).nodes().to$(); 
                // $node.removeClass('label-row-selesai-belum-kirim');
                // if (isEmpty(data.TEXT_JAWABAN)) {
                //     $node.addClass('label-row-selesai-belum-kirim');
                // }  
			}
        });
		 

        getDataInputTest();

        $('.btn-help-skor').on('click', function(e){
            e.preventDefault();
            let msg = '<div class="text-left">';
                msg += '<table class="table table-condensed">';
            msg += '<thead>';
            msg += '<tr> <th>SKOR</th> <th>KETERANGAN</th> </tr>';
            msg += '</thead>';
            msg += '<tbody>';
            msg += '<tr> <td>2</td> <td>Baik</td> </tr>';
            msg += '<tr> <td>1</td> <td>Cukup</td> </tr>';
            msg += '<tr> <td>0</td> <td>Kurang</td> </tr>';
            msg += '</tbody>'; 
            msg += '</table>';
            msg += '</div';

            bootbox.alert({
                message: msg,
                size: 'small',
                backdrop: true
            });
        });
        
        $('#btnHelpMmpi').on('click', function(e){
            e.preventDefault();
            let msg = '<div class="text-left">';
            msg += '<table class="table table-condensed">';
            msg += '<thead>';
            msg += '<tr> <th>SKOR</th> <th>KETERANGAN</th> </tr>';
            msg += '</thead>';
            msg += '<tbody>';
            msg += '<tr> <td>10 – 12</td> <td>Baik</td> </tr>';
            msg += '<tr> <td>4 – 9</td> <td>Cukup</td> </tr>';
            msg += '<tr> <td>0 – 3</td> <td>Kurang</td> </tr>';
            msg += '</tbody>'; 
            msg += '</table>';
            msg += '</div>';

            bootbox.alert({
                message: msg,
                size: 'small',
                backdrop: true
            });
        });

        $('#btnHelpWawancara').on('click', function(e){
            e.preventDefault();
            let msg = '<div class="text-left">';
            msg += '<table class="table table-condensed">';
            msg += '<thead>';
            msg += '<tr> <th>SKOR</th> <th>KETERANGAN</th> </tr>';
            msg += '</thead>';
            msg += '<tbody>';
            msg += '<tr> <td>17 – 20</td> <td>Baik</td> </tr>';
            msg += '<tr> <td>9  – 16</td> <td>Cukup</td> </tr>';
            msg += '<tr> <td>0 – 8</td> <td>Kurang</td> </tr>';
            msg += '</tbody>'; 
            msg += '</table>';
            msg += '</div>';

            bootbox.alert({
                message: msg,
                size: 'small',
                backdrop: true
            });
        });
        
     
	});

	 



    $(document).on('change', '#idCheckTanggalInputTes', function() {
        activateFieldDateTime('#idTglAwalInputTest', getServerDate(), $(this).prop('checked'));
        activateFieldDateTime('#idTglAkhirInputTest', getServerDate(), $(this).prop('checked'));
	});

  
    $(document).on("click", "#btnReset", function(event) {
        event.preventDefault();

        clearFormSearch();
        getDataInputTest(); 
    });

    $(document).on("click", "#btnSearch", function(event) {
        event.preventDefault();

        $('idTextNamaDipilih').text('');
        $table_detail_assesment.clear().draw();
        getDataInputTest();  
    });


    $(document).on("click", "#btnAddKeteranganVerif", function(event) {
        event.preventDefault();

        if (isEmpty($('#idKeteranganVerif').val())) {
            bootbox.alert('Keterangan Tes tidak boleh kosong');
            return; 
        }

        let msg = 'Simpan Keterangan Tes ?';
        bootbox.confirm({
            message: msg,
            buttons: {
                confirm: {
                    label: 'Ya',
                    className: 'btn-success'
                },
                cancel: {
                    label: 'Tidak',
                    className: 'btn'
                }
            },
            callback: function (result) {
                if (result) { 
                    $.ajax({
                        url: "<?php echo site_url('sdm/monitoring_assesment/addKeteranganTest') ?>",
                        type: 'post',
                        async: true,
                        data: {
                            ID_INPUT_TEST: $objInputTest.ID_INPUT_TEST,
                            KETERANGAN_VERIF: $('#idKeteranganVerif').val()
                        },
                        dataType: 'json',
                        error: function(xhr, status) {
                            $('#loading').modal('hide');
                            bootbox.alert("Proses Gagal");
                        },
                        beforeSend: function() {    
                            $("#loading").modal('show');
                        },
                        success: function(response) {

                            $("#loading").modal('hide'); 
                            if(response.status){
                                $('#idModalAddKeteranganTes').modal('hide');
                                bootbox.alert(response.msg, 
                                    function() {
                                        getDataInputTest(); 
                                    }
                                );
                            }else{
                                showNotification('error', response.msg);
                            }
                        }
                    });
                }   
            }
        });

    });
 

    $(document).on("click", ".btn-keterangan-tes", function(event) {
        event.preventDefault();
		
		let row = $(this).closest('tr');	
		$objInputTest = $table_assesment.row(row).data();

        $('#idModalAddKeteranganTes').modal('show');
        $('#idKeteranganVerif').val($objInputTest.KETERANGAN_VERIF);  
    });


    $(document).on("click", ".btn-remove-verify", function(event) {
        event.preventDefault();
		
		let row = $(this).closest('tr');	
		$objInputTest = $table_assesment.row(row).data(); 

        let msg = 'Data Tes akan dibatalkan dan <b>tidak bisa dikirimkan</b> lagi.<br>Apakah anda yakin ?';
        msg += '<br><br>Pembatalan boleh dilakukan ketika Hasil Jawaban tidak valid.';
        bootbox.confirm({
            message: msg,
            buttons: {
                confirm: {
                    label: 'Ya',
                    className: 'btn-danger'
                },
                cancel: {
                    label: 'Tidak',
                    className: 'btn'
                }
            },
            callback: function (result) {
                if (result) { 
                    $.ajax({
                        url: "<?php echo site_url('sdm/monitoring_assesment/removeVerifyTest') ?>",
                        type: 'post',
                        async: true,
                        data: {
                            ID_INPUT_TEST: $objInputTest.ID_INPUT_TEST
                        },
                        dataType: 'json',
                        error: function(xhr, status) {
                            $('#loading').modal('hide');
                            bootbox.alert("Proses Gagal");
                        },
                        beforeSend: function() {    
                            $("#loading").modal('show');
                        },
                        success: function(response) {

                            $("#loading").modal('hide'); 
                            if(response.status){
                                bootbox.alert(response.msg, 
                                    function() {
                                        getDataInputTest(); 
                                    }
                                );
                            }else{
                                showNotification('error', response.msg);
                            }
                        }
                    });
                }   
            }
        });
    });

    $(document).on("click", ".btn-kirim-tes", function(event) {
        event.preventDefault();
		
		let row = $(this).closest('tr');	
		$objInputTest = $table_assesment.row(row).data();

        if ($objInputTest.JML_SOAL_DIJAWAB < $objInputTest.JML_SOAL) {
            bootbox.alert('<b>PERINGATAN.</b><br><br>Pengerjaan Tes belum selesai, data tidak bisa dikirimkan.');
        } else { 
            $('#idModalKonfirmasiTes').modal('show'); 
        } 
    });

    $(document).on("click", ".btn-pilih-tes", function(event) {
        event.preventDefault();

        let row = $(this).closest('tr');	
		$objInputTest = $table_assesment.row(row).data();

        $('#idTextNamaDipilih').html( $objInputTest.NAMA_PASIEN );
        $.ajax({
            url: "<?php echo site_url('sdm/monitoring_assesment/getDetailInputTest') ?>",
            type: 'post',
            async: true,
            data: $objInputTest,
            dataType: 'json',
            error: function(xhr, status) {
                $('#loading').modal('hide');
                bootbox.alert("Proses Gagal");
            },
            beforeSend: function() {
                $table_detail_assesment.clear().draw();
                $("#loading").modal('show');
            },
            success: function(response) {
                $("#loading").modal('hide');
                if (response['status']) {	
					$table_detail_assesment.rows.add(response.data).draw();
				}else{
					showNotification('error', response.msg);
				}
            }
        }); 
    });

    
    $(document).on("click", ".btn-post-tes", function(event) {
        event.preventDefault();
		 
        const ipValue = $('input[name="ipKomputer"]:checked').val(); 
        $objInputTest.IP_KOMPUTER = ipValue;

        $.ajax({
            url: "<?php echo site_url('sdm/monitoring_assesment/postInputTest') ?>",
            type: 'post',
            async: true,
            data: $objInputTest,
            dataType: 'json',
            error: function(xhr, status) {
                $('#loading').modal('hide');
                bootbox.alert("Proses Gagal");
            },
            beforeSend: function() {    
                $("#loading").modal('show');
            },
            success: function(response) {
                $("#loading").modal('hide');
                if(response.status){
                    $objInputTest = {};
                    bootbox.alert(response.msg, 
                        function() {
                            $('#idModalKonfirmasiTes').modal('hide'); 
                            getDataInputTest();
                        }
                    );
                }else{
                    showNotification('error', response.msg);
                }
            }
        }); 
    });


    $(document).on("click", ".close-modal-confirm", function(event) {
        event.preventDefault();
        $objInputTest = {};
    });

  
	function getDataInputTest(params) {
		if (isEmpty(params)) {
			params = $('#formSearchTest').serialize();
		}
  
		$.ajax({
			type: 'POST',
			url: "<?php echo site_url('sdm/monitoring_assesment/getDataInputTest'); ?>",
			data: params,
			dataType: 'json',
			beforeSend: function () {
                $("#loading").modal('show');
                $table_assesment.clear().draw();
                $('#idTextNamaDipilih').text('');
                $table_detail_assesment.clear().draw();
                $objInputTest = {};
			},
			error: function (xhr, status) {
				$('#loading').modal('hide');
				bootbox.alert("Terjadi masalah saat request data. Hubungi Administrator");
			},
			success: function (response) {
				$("#loading").modal('hide');
				if (response['status']) {	
					$table_assesment.rows.add(response.data).draw();
				}else{
					showNotification('error', response.msg);
				}
			}
		});
	};

	  
	function clearFormSearch(){

        $("#formSearchTest").trigger("reset");

        $('#idCheckTanggalInputTes').prop('checked', true);
        activateFieldDateTime('#idTglAwalInputTest', getServerDate(), $('#idCheckTanggalInputTes').prop('checked'));
        activateFieldDateTime('#idTglAkhirInputTest',getServerDate(), $('#idCheckTanggalInputTes').prop('checked'));

    };
 
   
</script>



