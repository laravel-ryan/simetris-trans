<style type="text/css">
	div.wrapper-judul{
        background-color: #333;
        color:#FFFFFF;
        margin: 0px;
        text-align: justify;
        width: 100%;
    }
  	h4.judul-custom{
        display: inline-block;
        margin: 10px;
        padding: 0px;
        color: #FFFFFF;
    }
    .center {
        text-align: center;
    }
	#modalhistory{width: 70%;}
    #modalDetailRuang{width: 80%;}
</style>
<h4>Manajemen Master Profile Rumah Sakit</h4>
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
} if (!empty($error)) {
    ?>
    <div class="alert alert-error">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo $error; ?>
    </div>
    <?php
}
?>

<style type="text/css">
	#responseSuggest, #suggestPegawaiId{
		position: absolute;
		top:22px;
		left:0px;
		display: none;
		z-index: 99999;
	}

	#responseSuggest .result_suggest{
		padding: 2px;
		min-width: 200px;
		max-width: 300px;
		background: #FFFFFF;
		border-bottom: 1px solid #EEEEEE;
		cursor: pointer;
	}

	#responseSuggest .result_suggest:hover,
	#suggestPegawaiId .result_suggest_pegawai:hover {
		background: #B5F1FF;
		text-decoration: underline;
	}

	#suggestPegawaiId .result_suggest_pegawai{
		padding: 2px;
		min-width: 200px;
		max-width: 300px;
		background: #FFFFFF;
		border-bottom: 1px solid #EEEEEE;
		cursor: pointer;
	}

</style>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span>
    </div>
</div>
<div id="modalhistory" class=" modal hide fade modal-center" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="modal-header btn-info">
	    <button class="close " type="button" data-dismiss="modal" aria-hidden="true"><i class="icon-remove icon-white"></i></button>
	    <h4 id="myModalLabel">HISTORY UBAH DATA MASTER RS</h4>
	</div>
	<div class="modal-body">
	    <div class="row-fluid">
	        <table id="tableHistUbah" class="table table-hover table-bordered  " >
	            <thead>
	                <tr>
	                    <th>No</th>
	                    <th>Tanggal Ubah</th>
	                    <th>SK Ubah</th>
	                    <th>Tanggal Sk Ubah</th>
	                    <th>File SK Ubah</th>
	                    <th>Ket SK Ubah</th>
						<th>Detail</th>

	                </tr>
	            </thead>
	        </table>
	        <hr>
				<br><h1>Detail Ubah Data</h1>
				<table id="tableDetailUbah" class="table table-hover table-bordered  " >
					<thead>
					<tr>
						<th>No</th>
						<th>Field</th>
						<th>Data Lama</th>
						<th>Data Baru</th>
					</tr>
				</thead>
			</table>
	    </div>
	</div>
	<div class="modal-footer">
	    <button class="btn" data-dismiss="modal" aria-hidden="true"><i class="icon-remove"></i>Tutup</button>
	</div>

</div>
<div id="modalDetailRuang" class=" modal hide fade modal-center" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="modal-header btn-info">
	    <button class="close " type="button" data-dismiss="modal" aria-hidden="true"><i class="icon-remove icon-white"></i></button>
	    <h4 id="detailRuangTitle">Rincian Detail Ruang Tempat Tidur</h4>
	</div>
	<div class="modal-body">
	    <div class="row-fluid " >
	    	<div class="span12">			
	    		<input type="hidden" id="ruangTerpilih"></input>
	    		<hr>
		    	<div id="fieldDetailRuang" style="margin-top: 15px;">
		    		
		    	</div>
	    	</div>
	    </div>
	</div>
	<div class="modal-footer">
		<button class="btn btn-success" id="btn-simpan-detTT"><i class="fa fa-floppy-o"></i> Simpan Data</button>
	    <button class="btn" data-dismiss="modal" aria-hidden="true"><i class="icon-remove"></i>Tutup</button>
	</div>

</div>
<div id="modalKonfirmasi" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<form id="form-konfirmasi" class="form-horizontal" method="POST" enctype="multipart/form-data">
	<div class="modal-header btn-info">
	    <button class="close " type="button" data-dismiss="modal" aria-hidden="true"><i class="icon-remove icon-white"></i></button>
	    <h4 id="myModalLabel">Sertakan SK Perubahan <small style="color: red;">(tidak wajib)</small></h4>
	</div>
	<div class="modal-body">
	    <div class="row-fluid">
			<div class="span12">
				<div class="control-group">
					<label class="control-label" for="noSKRuang">No SK Perubahan</label>
					<div class="controls">
						<input type="text" id="noSKUbah" name="noSKUbah">
					</div>
				</div>
				<div class="control-group">
					<label class="control-label" for="tglSKUbah">Tanggal SK Perubahan</label>
					<div class="controls">
						<div id="" class="input-append date dateforForm ">
							<input type="text" id="tglSKUbah" class="input-date date-masked input-mini " data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tglSKUbah" data-placement="bottom" placeholder="dd-mm-yyyy" style=" width: 100%;">
								<span class="add-on" style="margin-top: 0px;">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
								</span>
						</div>
					</div>
				</div>
				<div class="control-group">
					<label class="control-label" for="fileSKRuang">File SK Perubahan</label>
					<div class="controls">
						<input type="file" id="fileSKUbah" name="fileSKUbah" >
					</div>
				</div>
				<div class="control-group">
					<label class="control-label" for="ketSKUbah">Keterangan SK Perubahan</label>
					<div class="controls">
						<textarea  id="ketSKUbah" name="ketSKUbah"></textarea>
					</div>
				</div>
			</div>
	    </div>
	</div>
	<div class="modal-footer">
			<button class="btn btn-success" id="btn-simpan-ubah"><i class="fa fa-floppy-o"></i>Simpan Perubahan</button>
	    <button class="btn" data-dismiss="modal" aria-hidden="true"><i class=" icon-remove"></i>Tutup</button>
	</div>
</form>
</div>
<div id="notifikasi" class="alert alert-success hide">
	<button type="button" class="close">&times;</button>
	<h4><p id="notifJudul"></p></h4>
	<p id="notifTeks"></p>
</div>

<div id="error" class="alert alert-danger hide">
	<button type="button" class="close">&times;</button>
	<h4><p id="notifJudul"></p></h4>
	<p id="notifTeks"></p>
</div>
<div style="padding-bottom: 20px;" >
	<button class="btn btn-info pull-right " type="button" id="btn-history" ><i class="fa fa-list"></i> History Ubah</button>
</div>
<form class="well form-horizontal" method="post" id="thisForm" name="thisForm" action="">
	<div class="row-fluid">
		<div class="span4">

			<div class="control-group" style="display:none;">
				<label class="control-label" for="inputIdRumahSakit">ID Rumah Sakit</label>
				<div class="controls">
					<input type="text" id="inputIdRumahSakit" name="inputIdRumahSakit" value="<?php echo $rs->MRS_ID;?>" class="undisabled" disabled >
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputKodeRumahSakit">Kode Rumah Sakit (BPJS) <span style="color:red">*</span></label>
				<div class="controls">
					<input type="text" id="inputKodeRumahSakit" name="inputKodeRumahSakit" value="<?php echo $rs->MRS_KODE;?>" class="todisabled" disabled required >
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputKodeLainRumahSakit">Kode Rumah Sakit (INACBG)</label>
				<div class="controls">
					<input type="text" id="inputKodeLainRumahSakit" name="inputKodeLainRumahSakit" value="<?php echo $rs->MRS_KODE_LAIN;?>" class="todisabled" disabled >
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputNamaRumahSakit">Nama Rumah Sakit <span style="color:red">*</span></label>
				<div class="controls">
					<input type="text" id="inputNamaRumahSakit" name="inputNamaRumahSakit" value="<?php echo $rs->MRS_NAMA;?>" class="todisabled" disabled required >
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputAlamatRumahSakit">Alamat <span style="color:red">*</span></label>
				<div class="controls">
					<textarea name="inputAlamatRumahSakit" id="inputAlamatRumahSakit" disabled class="todisabled" required><?php echo $rs->MRS_ALAMAT;?></textarea>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="inputFax1">Propinsi <span style="color:red">*</span></label>
				<div class="controls">
					<select name="inputPropinsi" id="inputPropinsi" class="todisabled" disabled>
						<?php foreach($propinsi->result() as $prop): ?>
							<option value="<?php echo $prop->RPR_KODE;?>" <?php echo (($rs->REF_PROPINSI_RPR_KODE == $prop->RPR_KODE)?' selected':'') ?>><?php echo $prop->RPR_NAMA;?></option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="inputFax1">Kota <span style="color:red">*</span></label>
				<div class="controls">
					<select name="inputKota" id="inputKota" class="todisabled" disabled>
							<option value="">...</option>
						<?php foreach($dataKota as $kota): ?>
							<option value="<?php echo $kota['id']; ?>" class="options opt-<?php echo $kota['id_propinsi']; ?>" <?php echo (($rs->REF_KOTAKAB_RKO_KODE == $kota['id'])?' selected':'') ?>><?php echo $kota['label']; ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="inputKotaRumahSakit">Nama Kota <span style="color:red">*</span></label>
				<div class="controls">
					<input type="text" id="inputKotaRumahSakit" name="inputKotaRumahSakit" value="<?php echo $rs->MRS_KOTA;?>" class="todisabled" disabled required >
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputKelurahanRumahSakit">Kelurahan</label>
				<div class="controls" style="position:relative;">
					<input id="suggestKelurahan" name="suggestKelurahan" value="<?php echo $nmKel; ?>" class="todisabled" type="text" disabled>
					<span id="responseSuggest"></span>
					<input type="hidden" name="inputKelurahanRumahSakit" id="inputKelurahanRumahSakit" value="<?php echo $rs->REF_KELURAHAN_RKL_KODE;?>">
				</div>
			</div>


			<div class="control-group">
				<label class="control-label" for="inputNoTelp1">No Telepon 1 <span style="color:red">*</span></label>
				<div class="controls">
					<input type="text" id="inputNoTelp1" name="inputNoTelp1" value="<?php echo $rs->MRS_TELP1;?>" class="todisabled" disabled required>
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputNoTelp2">No Telepon 2</label>
				<div class="controls">
					<input type="text" id="inputNoTelp2" name="inputNoTelp2" value="<?php echo $rs->MRS_TELP2;?>" class="todisabled" disabled >
				</div>
			</div>


		</div>

		<div class="span4">
			<div class="control-group">
				<label class="control-label" for="inputFax1">Fax 1 <span style="color:red">*</span></label>
				<div class="controls">
					<input type="text" id="inputFax1" name="inputFax1" value="<?php echo $rs->MRS_FAX1;?>" class="todisabled" required disabled >
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputFax2">Fax 2</label>
				<div class="controls">
					<input type="text" id="inputFax2" name="inputFax2" value="<?php echo $rs->MRS_FAX2;?>" class="todisabled" disabled >
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputEmail">Email</label>
				<div class="controls">
					<input type="text" id="inputEmail" name="inputEmail" value="<?php echo $rs->MRS_EMAIL;?>" class="todisabled" disabled >
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputWebsite">Website</label>
				<div class="controls">
					<input type="text" id="inputWebsite" name="inputWebsite" value="<?php echo $rs->MRS_WEBSITE;?>" class="todisabled" disabled >
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputSKRs">Nomor SK Rumah Sakit <span style="color:red">*</span></label>
				<div class="controls">
					<input type="text" id="inputSKRs" name="inputSKRs" value="<?php echo $rs->MRS_SK_RS;?>" class="todisabled" disabled required>
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputTglSKRs">Tanggal SK Rumah Sakit <span style="color:red">*</span></label>
				<div class="controls">

					<div id="inputDateTanggalSKRs" class="input-append date">
                        <input type="text" id="inputTglSKRs" name="inputTglSKRs" class="tanggal todisabled" data-format="dd-MM-yyyy" required disabled="" value="<?php echo $rs->MRS_TGL_SKRS;?>" />
                        <span class="add-on tgl-rs" style="margin-top: 0px;">
                            <i data-date-icon="icon-calendar"></i>
                        </span>
                    </div>

				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputKdPegDirekturRs">Direktur Rumah Sakit <span style="color:red">*</span></label>
				<div class="controls" style="position: relative;">
					<input type="text" id="suggestNamaPegawai" name="suggestNamaPegawai" value="<?php echo $pegawai->MPG_NAMA;?>" class="todisabled" disabled required >
					<span id="suggestPegawaiId"></span>
					<input type="hidden" name="inputPegawaiId" id="inputPegawaiId" value="<?php echo $rs->MST_PEGAWAI_MPG_KODE; ?>">
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputSKPengangkatanDir">SK Pengangkatan <span style="color:red">*</span></label>
				<div class="controls">
					<input type="text" id="inputSKPengangkatanDir" name="inputSKPengangkatanDir" value="<?php echo $rs->MRS_SK_DIR;?>" class="todisabled" disabled required >
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputTglSKPengangkatanDir">Tanggal SK Pengangkatan <span style="color:red">*</span></label>
				<div class="controls">

					<div id="inputDateSkPengangkatanDirektur" class="input-append date">
                        <input type="text" id="inputTglSKPengangkatanDir" name="inputTglSKPengangkatanDir" class="tanggal todisabled" data-format="dd-MM-yyyy" required disabled="" value="<?php echo $rs->MRS_TGL_SKDIR;?>" />
                        <span class="add-on tgl-rs" style="margin-top: 0px;">
                            <i data-date-icon="icon-calendar"></i>
                        </span>
                    </div>

				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputKodeJenisRS">Jenis Rumah Sakit</label>
				<div class="controls">

					<select id="inputKodeJenisRS" name="inputKodeJenisRS" class="todisabled" disabled="">
						<?php
							foreach((array)$kodeJenisRS as $kode=>$name)
							{
								$selected = ($kode==$rs->REF_JENIS_RS_RJRS_KODE)?' selected':'';
						?>
							<option value="<?php echo $kode; ?>"<?php echo $selected;?>><?php echo $name; ?></option>
						<?php
							}
						?>
					</select>

				</div>
			</div>



		</div>

		<div class="span4">

			<div class="control-group">
				<label class="control-label" for="inputKodeKlasifikasiRS">Klasifikasi Rumah Sakit</label>
				<div class="controls">
					<select id="inputKodeKlasifikasiRS" name="inputKodeKlasifikasiRS" class="todisabled" disabled="">
						<?php
							foreach((array)$klasifikasiRs as $klKode=>$klName)
							{
								$kSelected = ($klKode==$rs->REF_KELAS_RS_RKRS_KODE)?' selected':'';
						?>
							<option value="<?php echo $klKode; ?>"<?php echo $kSelected;?>><?php echo $klName; ?></option>
						<?php
							}
						?>
					</select>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="inputJmlSMF">Jumlah SMF</label>
				<div class="controls">
					<input type="text" id="inputJmlSMF" name="inputJmlSMF" value="<?php echo $rs->MRS_JML_SMF;?>" class="todisabled" disabled >
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="inputJmlInstalasi">Jumlah Instalasi</label>
				<div class="controls">
					<input type="text" id="inputJmlInstalasi" name="inputJmlInstalasi" value="<?php echo $rs->MRS_JML_INSTALASI;?>" class="todisabled" disabled >
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="inputSKOleh">SK Diterbitkan Oleh</label>
				<div class="controls">
					<input type="text" id="inputSKOleh" name="inputSKOleh" value="<?php echo $rs->MRS_SK_OLEH;?>" class="todisabled" disabled >
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="inputSKSifat">Sifat SK</label>
				<div class="controls">
					<input type="text" id="inputSKSifat" name="inputSKSifat" value="<?php echo $rs->MRS_SK_SIFAT;?>" class="todisabled" disabled >
				</div>
			</div>
						<div class="control-group">
				<label class="control-label" for="inputSKBerlaku">Masa Berlaku SK</label>
				<div class="controls">
					<input type="text" id="inputSKBerlaku" name="inputSKBerlaku" value="<?php echo $rs->MRS_SK_MASA_BERLAKU;?>" class="todisabled" disabled >
				</div>
			</div>
						<div class="control-group">
				<label class="control-label" for="inputTlpHumas">No Telepon Humas</label>
				<div class="controls">
					<input type="text" id="inputTlpHumas" name="inputTlpHumas" value="<?php echo $rs->MRS_TELP_HUMAS;?>" class="todisabled" disabled >
				</div>
			</div>
						<div class="control-group">
				<label class="control-label" for="inputLuasBangunan">Luas Bangunan</label>
				<div class="controls">
					<input type="text" id="inputLuasBangunan" name="inputLuasBangunan" value="<?php echo $rs->MRS_LUAS_BANGUNAN;?>" class="todisabled" disabled >
				</div>
			</div>
						<div class="control-group">
				<label class="control-label" for="inputLuasTanah">Luas Tanah</label>
				<div class="controls">
					<input type="text" id="inputLuasTanah" name="inputLuasTanah" value="<?php echo $rs->MRS_LUAS_TANAH;?>" class="todisabled" disabled >
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="inputLogoRumahSakit">Logo Rumah Sakit</label>
				<div class="controls">

				<div id="logors">
					<?php
					if( $rs->MRS_FILE_LOGO && file_exists("assets/img/".$rs->MRS_FILE_LOGO) ){
					?>

						<img src="<?php echo base_url('assets/img/'.$rs->MRS_FILE_LOGO); ?>" width="50">
					<?php
					}
					?>
				</div><br>

					<input type="file" id="inputLogoRumahSakit" name="inputLogoRumahSakit" class="todisabled" disabled>

				</div>
			</div>
		</div>

	</div>

	<div class="row-fluid">
		<div class="text-center">
			<div class="btn-group">
				<button class="btn btn-warning" type="button" id="btn-ubah" >
				<i class="icon-edit"></i> Ubah</button>

				<button class="btn btn-success" type="submit" id="btn-simpan" disabled >
				<i class="icon-white fa fa-floppy-o"></i>Simpan</button>

				<button class="btn btn-danger" type="button" id="btn-batal" disabled >
				<i class="icon-white fa fa-times"></i>Batal</button>
			</div>
		</div>
	</div>

</form>
<div style="margin-top: 15px;">
	<div class="row-fluid">
	<div id="content" class="">
		<ul id="tabs" class="nav nav-tabs" data-tabs="tabs">
			<li class="active"><a href="#akreditas-tab" data-toggle="tab">Akreditasi</a></li>
			<li><a href="#sk-ruang-tab" data-toggle="tab">SK Ruangan</a></li>
		</ul>
		<div id="my-tab-content" class="tab-content well">
			<div class="tab-pane active" id="akreditas-tab" style="padding-top: 15px;">
				<div class="span12 ">
					<h4 class="judul">Data Akreditasi</h4>
						<div class="span12">
							<form id="form-akreditasi" class="form-horizontal" method="POST" enctype="multipart/form-data">
							<div class="row-fluid" style="padding-bottom: 15px;">
								<div class="text-center">
									<div class="btn-group">
										<button class="btn btn-info" type="button" id="btn-tambah-akreditasi" ><i class="icon-white icon-plus"></i> Tambah</button>
										<button class="btn btn-warning" type="button" id="btn-ubah-akreditasi" disabled><i class="icon-white icon-edit"></i> Ubah</button>
										<button class="btn btn-success" type="submit" id="btn-simpan-akreditasi"  disabled><i class="icon-white fa fa-floppy-o"></i>Simpan</button>
										<button class="btn btn-danger" type="button" id="btn-batal-akreditasi"  disabled><i class="icon-white fa fa-times"></i>Batal</button>
									</div>
								</div>
							</div>
							<div class="span12">
								<div class="span6">
									<div class="control-group">
										<label class="control-label" for="jenisAkreditasi">Jenis Akreditasi</label>
										<div class="controls">
											<input type="hidden" id="idAkreditasi" name="idAkreditasi">
											<input type="hidden" id="oldFileAkreditasi" name="oldFileAkreditasi" >
											<select  id="jenisAkreditasi" name="jenisAkreditasi" class="todisabledAkreditasi" disabled>
												<?php echo $jenisAkreditasi; ?>
											</select>
										</div>
									</div>
									<div class="control-group">
										<label class="control-label" for="namaAkreditasi">Nama Akreditasi</label>
										<div class="controls">
											<input type="text" id="namaAkreditasi" name="namaAkreditasi" class="todisabledAkreditasi" disabled  >
										</div>
									</div>
									<div class="control-group">
										<label class="control-label" for="tahunAkreditasi">Tahun</label>
										<div class="controls">
											<div id="" class="input-append date yearforForm">
						                        <input type="text" id="tahunAkreditasi" class="input-date date-masked input-mini todisabledAkreditasi" disabled data-autoclose="true" data-format="yyyy" type="text" name="tahunAkreditasi" data-placement="bottom" placeholder="yyyy" style=" width: 100%;">
						                        <span class="add-on" style="margin-top: 0px;">
						                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
						                        </span>
					                    	</div>
										</div>
									</div>
									<div class="control-group">
										<label class="control-label" for="tglAwalAkreditasi">Tanggal Awal</label>
										<div class="controls">
											<div id="" class="input-append date dateforForm">
						                        <input type="text" id="tglAwalAkreditasi" class="input-date date-masked input-mini todisabledAkreditasi" disabled data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tglAwalAkreditasi" data-placement="bottom" placeholder="dd-mm-yyyy" style=" width: 100%;">
						                        <span class="add-on" style="margin-top: 0px;">
						                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
						                        </span>
					                    	</div>
										</div>
									</div>
									<div class="control-group">
										<label class="control-label" for="tglAkhirAkreditasi">Tanggal Akhir</label>

										<div class="controls">
											<div id="" class="input-append date dateforForm">
						                        <input type="text" id="tglAkhirAkreditasi" class="input-date date-masked input-mini todisabledAkreditasi" disabled data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tglAkhirAkreditasi" data-placement="bottom" placeholder="dd-mm-yyyy" style=" width: 100%;">
						                        <span class="add-on" style="margin-top: 0px;">
						                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
						                        </span>
					                    	</div>
										</div>
									</div>
								</div>
								<div class="span6">
									<div class="control-group">
										<label class="control-label" for="noPenetapan">No Penetapan</label>
										<div class="controls">
											<input type="text" id="noPenetapan" name="noPenetapan" class="todisabledAkreditasi" disabled  >
										</div>
									</div>
									<div class="control-group">
										<label class="control-label" for="statusPenetapan">Status Penetapan</label>
										<div class="controls">
											<select id="statusPenetapan" name="statusPenetapan" required class="todisabledAkreditasi" disabled>
												<option>Pilih Status</option>
												<option value="1">Penuh</option>
												<option value="2">Bersyarat</option>
												<option value="3">Gagal</option>
											</select>
										</div>
									</div>
									<div class="control-group">
										<label class="control-label" for="tglAkhirPenetapan">Tanggal Akhir Penetapan</label>
										<div class="controls">
											<div id="" class="input-append date dateforForm">
						                        <input type="text" id="tglAkhirPenetapan" class="input-date date-masked input-mini todisabledAkreditasi" disabled  data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tglAkhirPenetapan" data-placement="bottom" placeholder="dd-mm-yyyy" style=" width: 100%;">
						                        <span class="add-on" style="margin-top: 0px;">
						                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
						                        </span>
					                    	</div>
										</div>
									</div>
									<div class="control-group">
										<label class="control-label" for="fileAkreditasi">File Akreditasi</label>
										<div class="controls">
											<input type="file" id="fileAkreditasi" name="fileAkreditasi"  class="todisabledAkreditasi" disabled >
										</div>
									</div>

								</div>
							</div>

							</form>
						</div>

						<div class="span12" style="background-color: white;margin-left: 0px;">
							<div class="row-fluid wrapper-judul" style="margin-bottom: 15px;margin-top: 15px;">
						        <div class="span12 center">
						           <h4 class="judul-custom ">RIWAYAT</h4>
						        </div>

						    </div>
							<table id="tabelAkreditasi" class="table table-hover table-bordered tableScroll">
								<thead>
									<tr>
										<th>No</th>
										<th>Jenis Akreditasi</th>
										<th>Nama Akreditasi</th>
										<th>Tahun</th>
										<th>Tanggal Awal</th>
										<th>Tanggal Akhir</th>
										<th>No Penetapan</th>
										<th>Status Penetapan</th>
										<th>Tanggal Akhir SK Penetapan</th>
										<th>File Akreditasi</th>
									</tr>
								</thead>
								<input type="hidden" id="da_aksi" required="" name="aksi" value="insert">
								<tbody id="tabelPerPoli"></tbody>
							</table>
						</div>
				</div>
			</div>
			<div class="tab-pane" id="sk-ruang-tab" style="padding-top: 15px;">
				<div class="span12 ">
					<h4 class="judul">Data SK Ruangan</h4>
					<form id="form-sk-ruangan" class="form-horizontal" method="POST" enctype="multipart/form-data">
						<div class="span6">
							<div class="row-fluid" style="padding-bottom: 15px;">
								<div class="text-center">
									<div class="btn-group">
										<button class="btn btn-info" type="button" id="btn-tambah-ruang" ><i class="icon-white icon-plus"></i> Tambah</button>
										<button class="btn btn-warning" type="button" id="btn-ubah-ruang" disabled ><i class="icon-white icon-edit"></i> Ubah</button>
										<button class="btn btn-success" type="submit" id="btn-simpan-ruang" disabled ><i class="icon-white fa fa-floppy-o"></i>Simpan</button>
										<button class="btn btn-danger" type="button" id="btn-batal-ruang" disabled ><i class="icon-white fa fa-times"></i>Batal</button>
									</div>
								</div>
							</div>

							<div class="control-group">
								<label class="control-label" for="noSKRuang">No SK</label>
								<div class="controls">
									<input type="text" id="noSKRuang" name="noSKRuang" class="todisabledruang" disabled >
								</div>
							</div>

							<div class="control-group">
								<label class="control-label" for="tglSKRuang">Tanggal SK</label>
								<div class="controls">
									<div id="" class="input-append date dateforForm ">
				            <input type="text" id="tglSKRuang" class="input-date date-masked input-mini todisabledruang" disabled ata-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tglSKRuang" data-placement="bottom" placeholder="dd-mm-yyyy" style=" width: 100%;">
                      <span class="add-on" style="margin-top: 0px;">
                          <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                      </span>
                	</div>
								</div>
							</div>
							<div class="control-group">
								<label class="control-label" for="fileSKRuang">File SK</label>
								<div class="controls">
									<input type="hidden" id="oldfileSKRuang" name="oldfileSKRuang"   >
									<input type="file" id="fileSKRuang" name="fileSKRuang" class="todisabledruang" disabled  >
								</div>
							</div>
							<div class="control-group">
								<label class="control-label" for="ketSKRuang">Keterangan SK</label>
								<div class="controls">
									<textarea  id="ketSKRuang" name="ketSKRuang" disabled class="todisabledruang"></textarea>
								</div>
							</div>
							<div class="control-group">
								<label class="control-label" for="statusSKRuang">Status</label>
								<div class="controls">
									<input type="hidden" id="statusSKRuang" name="statusSKRuang"  >
									<input type="checkbox" class="todisabledruang" disabled id="statusSKRuangCbox" name="statusSKRuangCbox"  >
									<label id="labelStatus" style="display: contents;">Tidak Aktif</label>
								</div>
							</div>
							<div style="background-color:#e5e5e5;margin-right: 20px;margin-left: 20px;">
								 <div class="row-fluid" style="padding-top: 5px;padding-bottom: 15px;">
							        <div class=" ui-corner-all ui-helper-clearfix">

							           <div class="span11">
							                <table id="listHasil" style="width: 100%;">
							                <thead style="width: 100%;">
							                    <tr>
							                    <th class="center" style=" width:180px;"><b >Jenis Kamar</b></th>
							                    <th class="center" style="width: 50px;"><b >Jumlah Tempat Tidur</b></th>
							                    <th class="center" style="width: 50px;"></th>
												<th class="center" style="width: 50px;"></th>
							                    </tr>

							                </thead>
							                <tbody id="fieldForm">
							                </tbody>
							                </table>
							            </div>
							            <div class="span1">
								            <div class="btn-group right" style="margin-top: 6px; ">
								                <button type="button" id="btnAddForm" class="btn btn-info hideFormAction"> <i class="icon-white fa fa-plus"></i></button>
								            </div>
								        </div>

							        </div>

							    </div>

							</div>
						</div>
						</form>
						<div class="span6" style="background-color: white;margin-left: 0px;margin-bottom: 35px;">
							<div class="row-fluid wrapper-judul" style="margin-bottom: 15px;">
						        <div class="span12 center">
						           <h4 class="judul-custom">RIWAYAT</h4>
						        </div>

						    </div>
							<table id="tabelSKRuangan" class="table table-hover table-bordered " >
								<thead>
									<tr>
										<th>No</th>
										<th>No SK</th>
										<th>Tanggal SK</th>
										<th>File SK</th>
										<th>Keterangan SK</th>
										<th>Status</th>
									</tr>
								</thead>


							</table>
							<div style="padding-bottom: 10px;padding-top: 10px;"></div>
							<div class="row-fluid " style="margin-bottom: 15px;background-color: gray;">
						        <div class="span12 center">
						           <h4 class="judul-custom">INFO JENIS KAMAR & JUMLAH TEMPAT TIDUR</h4>
						           <br>
						           <h4 class="judul-custom" id="showNoSKRuang"> </h4>
						        </div>

						    </div>
							<table id="tabelJumlahKamar" class="table table-hover table-bordered" style="margin-bottom:50px;">
							</table>
						</div>

				</div>
			</div>
		</div>
	</div>
</div>

</div>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global_pelayanan.js"></script>
<script src="<?php echo base_url()?>assets/js/jquery.form.js"></script>
<script type="text/javascript">
var formCount=0;var formCountDetailTT=0; var optionsJenisKamar = '<?php echo $jenisKamar; ?>';
var dataTempatTidur=[] ;var dataRuang=[];var dataSKRuang=[]; var dataDetRuang=[];
var $tabelAkreditasi = {};
var $tabelSKRuangan = {} ;
var $tableHistUbah = {};
var $tableDetailUbah = {};

$(document).ready(function(){
	 
    
	$tabelAkreditasi = $('#tabelAkreditasi').DataTable({
	    scrollY: false,
	    scrollX: false,
	    paging: true,
	    pagingType: 'full_numbers',
	    pageLength: 25,
	    columns: [
	        {data: null, name: 'NO'},
	        {data: 'JENIS_AKREDITASI', name: 'JENIS_AKREDITASI'},
	        {data: 'NAMA_AKREDITASI', name: 'NAMA_AKREDITASI'},
	        {data: 'TAHUN', name: 'TAHUN'},
	        {data: 'TGL_AWAL', name: 'TGL_AWAL'},
	        {data: 'TGL_AKHIR', name: 'TGL_AKHIR'},
	        {data: 'NO_PENETAPAN', name: 'NO_PENETAPAN'},
	        {data: 'STATUS', name: 'STATUS'},
	        {data: 'TGL_AKHIR_SK_PENETAPAN', name: 'TGL_AKHIR_SK_PENETAPAN'},
	        {
                data: null,
                name: 'FILE_AKREDITASI',
                className: 'td-aksi',
                render: function (data, type, full, meta) {
                    var aksi = '';
                    aksi += '<div class="btn-group">';
                    if (data.FILE_AKREDITASI) {
                        aksi += '<button type="button" class="btn btn-warning btnShowFile"><i class="icon-white fa fa-file"></i>Lihat Dokumen</button>';
                    } else {
                        aksi += '';
                    }

                    return aksi;
                }
            },
	    ],
	    rowCallback: function (row, data, index) {
	        var page_info = $tabelAkreditasi.page.info();
	        var start = page_info.start;
	        var no = start + index + 1;
	        $(row).find('td:eq(0)').html(no);
	    }
	});
	$tabelSKRuangan = $('#tabelSKRuangan').DataTable({
	    scrollY: false,
	    scrollX: false,
	    paging: true,
	    pagingType: 'full_numbers',
	    pageLength: 25,
	    columns: [
	        {data: null, name: 'NO'},
	        {data: 'MSKTRS_NO_SK', name: 'MSKTRS_NO_SK'},
	        {data: 'MSKTRS_TGL_SK', name: 'MSKTRS_TGL_SK'},
			{
				data: null,
				name: 'MSKTRS_FILE_SK',
				className: 'td-aksi',
				render: function (data, type, full, meta) {
					var aksi = '';
					aksi += '<div class="btn-group">';
					if (data.MSKTRS_FILE_SK) {
						aksi += '<button type="button" class="btn btn-warning btnShowFileSKRuang"><i class="icon-white fa fa-file"></i>Lihat Dokumen</button>';
					} else {
						aksi += '';
					}

					return aksi;
				}
			},
	        {data: 'MSKTRS_KET_SK', name: 'MSKTRS_KET_SK'},
			{
				data: null,
				name: 'STATUS',
				className: 'td-aksi',
				render: function (data, type, full, meta) {
					var aksi = '';
					if (data.STATUS=='AKTIF') {
						aksi += '<span class="label label-success">'+data.STATUS+'</span>';
					} else {
						aksi += '<span class="label label-default">'+data.STATUS+'</span>';
					}

					return aksi;
				}
			},
	    ],
	    rowCallback: function (row, data, index) {
	        var page_info = $tabelSKRuangan.page.info();
	        var start = page_info.start;
	        var no = start + index + 1;
	        $(row).find('td:eq(0)').html(no);
	    }
	});
	$tableDetailUbah = $('#tableDetailUbah').DataTable({
		scrollY: false,
		scrollX: false,
		paging: true,
		pagingType: 'full_numbers',
		pageLength: 5,
		columns: [
			{data: null, name: 'NO'},
			{data: 'DTUMRS_FIELD', name: 'DTUMRS_FIELD'},
			{data: 'DTUMRS_OLD_VALUE', name: 'DTUMRS_OLD_VALUE'},
			{data: 'DTUMRS_NEW_VALUE', name: 'DTUMRS_NEW_VALUE'},
		],
		rowCallback: function (row, data, index) {
			var page_info = $tableDetailUbah.page.info();
			var start = page_info.start;
			var no = start + index + 1;
			$(row).find('td:eq(0)').html(no);
		}
	});
	$tableHistUbah = $('#tableHistUbah').DataTable({
		scrollY: false,
		scrollX: false,
		paging: true,
		pagingType: 'full_numbers',
		pageLength: 5,
		columns: [
			{data: null, name: 'NO'},
			{data: 'TUMRS_TGL_UBAH', name: 'TUMRS_TGL_UBAH'},
			{data: 'TUMRS_SK_UBAH', name: 'TUMRS_SK_UBAH'},
			{data: 'TUMRS_TGL_SK_UBAH', name: 'TUMRS_TGL_SK_UBAH'},
			{
				data: null,
				name: 'TUMRS_FILE_SK_UBAH',
				className: 'td-aksi',
				render: function (data, type, full, meta) {
					var aksi = '';
					aksi += '<div class="btn-group">';
					if (data.TUMRS_FILE_SK_UBAH) {
						aksi += '<button type="button" class="btn btn-warning btnShowFileSKUbah"><i class="icon-white fa fa-file"></i>Dokumen</button>';
					} else {
						aksi += '';
					}

					return aksi;
				}
			},
			{data: 'TUMRS_KET_SK_UBAH', name: 'TUMRS_KET_SK_UBAH'},
			{
				data: null,
				name: 'TUMRS_ID',
				className: 'td-aksi',
				render: function (data, type, full, meta) {
					var aksi = '';
					aksi += '<div class="btn-group">';
					if (data.TUMRS_ID) {
						aksi += '<button type="button" class="btn btn-info btnDetailUbah"><i class="icon-white fa fa-eye"></i>Show</button>';
					} else {
						aksi += '';
					}
					return aksi;
				}
				},
		],
		rowCallback: function (row, data, index) {
			var page_info = $tableHistUbah.page.info();
			var start = page_info.start;
			var no = start + index + 1;
			$(row).find('td:eq(0)').html(no);
		}
	});

	// NN 14/02/2022
	// Bug di firefox instance datatabel undefined
	// Object datatable tidak dikenal sebab belum diinisialisasi tapi sudah dipanggil
	// -------------------------------------- scrpt ini tak taruh bawah setelah object datatable diinit
	// |
	// V
	loadDataAkreditasi();
	loadDataSKRuangan();
	loadDataRuangRS();  

});
$('a[data-toggle="tab"]').on('shown.bs.tab', function(e){
   $($.fn.dataTable.tables(true)).DataTable().columns.adjust();
});
$(document).ready(function(){
	$('.tgl-rs').hide();
	$('#btn-ubah').on('click',function(){
		$('#btn-simpan, #btn-batal, .todisabled').prop('disabled',false);
		$('.tgl-rs').show();
	});

	$('#btn-batal').on('click',function(){
		$('#btn-simpan, .todisabled').prop('disabled',true);
		$(this).prop('disabled',true);
		$('.tgl-rs').hide();
	});

	$('input#suggestKelurahan').on('keyup',function(e){
		e.preventDefault();
		var key = $(this).val();
		if( key == ''){
			$('#responseSuggest').fadeOut(400);
		}else{

			$.ajax({
				url:'<?php echo site_url('master/mst_rs/suggest_kelurahan');?>',
				data:{name: key},
				type:'post',
				success:function(response){
					if(response){
						$('#responseSuggest').fadeIn(400);
						$('span#responseSuggest').html(response);
					}
				}
			});
		}
	});

	$('input#suggestNamaPegawai').on('keyup',function(e){
		e.preventDefault();
		var key = $(this).val();
		if( key == ''){
			$('#suggestPegawaiId').fadeOut(400);
		}else{

			$.ajax({
				url:'<?php echo site_url('master/mst_rs/suggest_pegawai');?>',
				data:{name: key},
				type:'post',
				success:function(response){
					if(response){
						$('#suggestPegawaiId').fadeIn(400);
						$('span#suggestPegawaiId').html(response);
					}
				}
			});
		}
	});

	$('#inputDateSkPengangkatanDirektur, #inputDateTanggalSKRs').datetimepicker({
	    language: 'pt-BR',
	    autoclose: true,
	    endDate: new Date()
	});
	$('.dateforForm').datetimepicker({
	    language: 'pt-BR',
	    format: 'dd-MM-yyyy',
	    pickTime: false,
	    autoclose: true
	});
	$('.yearforForm').datetimepicker({
	    language: 'pt-BR',
	    format: 'yyyy',
	    viewMode: "years",
   		minViewMode: "years",
	    pickTime: false,
	    autoclose: true
	});
	$('form#thisForm').validate({
	 	submitHandler:function(form){
			$('#modalKonfirmasi').modal('show');
	 	}
	 });

		return false;


});

	function putThisKelId(k,n){
		$('span#responseSuggest').fadeOut(300);
		$('input#inputKelurahanRumahSakit').val(k);
		$('input#suggestKelurahan').val(n);
	}

	function putThisPegawaiId(k,n){
		var kode_pegawai = n;
		$('span#suggestPegawaiId').fadeOut(300);
		$('input#inputPegawaiId').val(k);
		$('input#suggestNamaPegawai').val(kode_pegawai);
	}

	$(document).on("change","#inputPropinsi",function(){
		var thisVal = $(this).val();
		$('.options').hide();
		$('.opt-'+thisVal).show();
	});

	$(document).on('click', '#btnAddForm', function () {
		formBuilder();
	});
 	$(document).on('click', '#btn-history', function () {
		$('#modalhistory').modal('show');
		$($.fn.dataTable.tables(true)).DataTable().columns.adjust();
		loadDataHistoryUbah();
	});

	$("#btn-simpan-akreditasi").click(function (event) {
	    event.preventDefault();
	    sendFormAkreditasi();
	    $('#btn-tambah-akreditasi').prop('disabled', false);
	    $('#btn-ubah-akreditasi, #btn-batal-akreditasi,#btn-simpan-akreditasi, .todisabledAkreditasi').prop('disabled', true);
	});
	$("#btn-batal-akreditasi").click(function (event) {
	    event.preventDefault();
	    clear_form('form-akreditasi');
	    $('#btn-tambah-akreditasi').prop('disabled', false);
	    $('#btn-ubah-akreditasi, #btn-batal-akreditasi,#btn-simpan-akreditasi, .todisabledAkreditasi').prop('disabled', true);
	});
	$("#btn-ubah-akreditasi").click(function (event) {
	    event.preventDefault();
	    $('#btn-simpan-akreditasi,#btn-batal-akreditasi, .todisabledAkreditasi').prop('disabled', false);
	    $('#btn-tambah-akreditasi,#btn-ubah-akreditasi').prop('disabled', true);
	});
	$("#btn-tambah-akreditasi").click(function (event) {
	    event.preventDefault();
	    clear_form('form-akreditasi');
	    $('#btn-simpan-akreditasi, #btn-batal-akreditasi, .todisabledAkreditasi').prop('disabled', false);
	    $('#btn-ubah-akreditasi,#btn-tambah-akreditasi').prop('disabled', true);
	});
	$("#btn-simpan-ruang").click(function (event) {
	    event.preventDefault();
	    sendFormSKRuangan();
		clear_form('form-sk-ruangan');
		$('#fieldForm').empty();
		formCount = 0;
	    $('#btn-tambah-ruang').prop('disabled', false);
	    $('#btn-ubah-ruang, #btn-batal-ruang,#btn-simpan-ruang, .todisabledruang').prop('disabled', true);
	});

	$("#btn-batal-ruang").click(function (event) {
		event.preventDefault();
		clear_form('form-sk-ruangan');
		$('#fieldForm').empty();
		formCount = 0;
		$('#btn-tambah-ruang').prop('disabled', false);
		$('#btn-ubah-ruang, #btn-batal-ruang,#btn-simpan-ruang, .todisabledruang').prop('disabled', true);

	});
	$("#btn-ubah-ruang").click(function (event) {
		event.preventDefault();
		$('#btn-simpan-ruang,#btn-batal-ruang, .todisabledruang').prop('disabled', false);
		$('#btn-tambah-ruang,#btn-ubah-ruang').prop('disabled', true);
		$('.hideFormAction').show();
	});
	$("#btn-tambah-ruang").click(function (event) {
		event.preventDefault();
		clear_form('form-ruang');
		$('#fieldForm').empty();
		formCount = 0;
		$('#btn-simpan-ruang, #btn-batal-ruang, .todisabledruang').prop('disabled', false);
		$('#btn-ubah-ruang,#btn-tambah-ruang').prop('disabled', true);
		$('.hideFormAction').show();
	});
	$("#btn-simpan-ubah").click(function (event) {
		event.preventDefault();
		save();
		$('#modalKonfirmasi').modal('hide');

	});
  	function selectBuilder(name, id,  option, kelas = '', style=''){
        return '<select style="'+style+'" class="'+kelas+'" name="'+name+'" id="'+id+'" >'+option+'</select>';
    }
	function formBuilder(){
	    formCount++;
	    var newfield = '';
	    newfield += '<tr id="field'+formCount+'" class="center">';
	    newfield += '<td>'+selectBuilder('jenisKamar['+formCount+']','jenisKamar'+formCount+'', optionsJenisKamar, "todisabledruang" ,"width:90%")+'</td>';
	    newfield += '<td><input type="hidden" id="indexItem'+formCount+'" name="indexItem['+formCount+']" class="input-medium " value="'+formCount+'"/>';
	    newfield += '<input type="hidden" id="idSKRuang'+formCount+'" name="idSKRuang['+formCount+']" class="input-medium "/><input type="hidden" id="isBatal'+formCount+'" name="isBatal['+formCount+']" class="input-medium " value="0"/><input type="text" class="todisabledruang" id="jumlahKamar'+formCount+'" readonly name="jumlahKamar['+formCount+']" style="width:80%" /></td>';
		newfield += '<td><button type="button" id="detRuang'+formCount+'" name="detRuang['+formCount+']" class="btn btn-success hideFormAction" onclick="showDetailRuang('+formCount+')" ><i style="color:white;" class="icon-white fa fa-bed"></i></button></td> ';
	    newfield += '<td><button type="button" id="removeField'+formCount+'" name="removeField['+formCount+']" class="btn btn-danger hideFormAction" onclick="removeform('+formCount+')" ><i style="color:white;" class="icon-white icon-trash"></i></button></td> ';

	    newfield += '</tr>';

	    if (formCount===1){
	        $('#fieldForm').html(newfield);
	    }else{
	        var index = formCount-1;
	        $('#field'+index+'').after(newfield);
	    }

	}
	function removeform(id){
		var index = id-1;
		var trxID = $('#noKodeTransaksi'+id+'').val();
		$('#isBatal'+id+'').val(1);
		$('#field'+id+'').hide();

	}

	function showDetailRuang(id){
		let pilihanKamar = $('#jenisKamar'+id+'').val();
		let idTrx = $('#idSKRuang'+id+'').val();
		if(pilihanKamar!='0'){			
			//cek data baru/ lama
			if(!idTrx){
				bootbox.alert('Simpan jenis ruang terlebih dahulu untuk melanjutkan detail tempat tidur');				
			}else{
				$('#modalDetailRuang').modal('show');
				$('#ruangTerpilih').val(idTrx);
				$('#btn-simpan-detTT').attr('onclick','sendFormTempatTidur('+id+')');
				$('.controlshowdata').hide();
				$('#detailForData'+id+'').show();
			}
		}else{
			bootbox.alert('Ruang tidak boleh kosong');
		}
	}
	function detailRuangBuilder(index,dataEksisting = array()){	
		var dtTable = '';	
		if(dataTempatTidur){
			dataTempatTidur = dataTempatTidur;
			$.each(dataTempatTidur, function(k,v){
				var jumlah = 0;var color = 'lightgrey'; var disabled = ''; var idTrx =0;

				if(dataEksisting.length > 0){
					const findData = dataEksisting.filter(function (entry) {
					    return entry.MST_RUANG_MSR_KODE === v.MSR_KODE;
					});
					if(findData.length > 0){
						jumlah=findData[0].DMSKTRS_JML_TT;
						idTrx=findData[0].DMSKTRS_ID;
						if(parseInt(jumlah)> 0){
							color='#5abecb';
						}
						
					}
				}
				if(v.MSR_ISAKTIF==='0'){color='#ff8181';disabled = 'disabled';}
				formCountDetailTT++;
				let index = k+1;
			    if((index % 7) == 1){ dtTable +='<tr id="fieldTTIndex'+formCountDetailTT+'" >';}
			    dtTable +='<td id="namaTT'+formCountDetailTT+'" style="background-color: '+color+';">'+v.MSR_NAMA+'</td>';
			    dtTable +='<td><input type="hidden" id="idTrxDet'+formCountDetailTT+'" name="idTrxDet['+formCountDetailTT+']" style="width: 35%;"  value="'+idTrx+'"/>';
			    dtTable +='<input type="hidden" id="idxItm'+formCountDetailTT+'" name="idxItm['+formCountDetailTT+']" class="" value="'+formCountDetailTT+'"/>';
			    dtTable +='<input type="hidden" id="idTempatTidur'+formCountDetailTT+'" name="idTempatTidur['+formCountDetailTT+']"  style="width: 35%;" value="'+v.MSR_KODE+'"/>';
			    dtTable +='<input type="hidden" id="ttNonAktif'+formCountDetailTT+'" name="ttNonAktif['+formCountDetailTT+']"  style="width: 35%;" value="'+v.MSR_ISAKTIF+'"/>';
			    dtTable +='<input type="text" '+disabled+' id="jumlahTT'+formCountDetailTT+'" name="jumlahTT['+formCountDetailTT+']" onchange="inputDataMark('+formCountDetailTT+')" style="width: 35%;" value="'+jumlah+'"/></td>';
			    if((index % 7) == 0){ dtTable +='</tr>';}
			});

		}
		$('#detailForData'+index+'').html(dtTable);
		
	}
	function inputDataMark(id){
		$('#namaTT'+id+'').css("background-color", "#5abecb");
	}
	function save(){

		let formDataKonfirmasi = new FormData($("#form-konfirmasi")[0]);
		let formData = new FormData($("#thisForm")[0]);
		for (var pair of formData.entries()) {
		    formDataKonfirmasi.append(pair[0], pair[1]);
		}
		$('#loading').modal('show');
		$.ajax({
			type: "POST",
			enctype: 'multipart/form-data',
			url: "<?php echo site_url('master/mst_rs/save'); ?>",
			data: formDataKonfirmasi,
			processData: false,
			contentType: false,
			cache: false,
			timeout: 600000,
			dataType: 'json',
			success: function (response) {
				$('#loading').modal('hide');
				if(response.status == 1){
					$('#btn-simpan').prop('disabled',true);
					$('.todisabled').prop('disabled',true);
					$('p#notifTeks').text(response.msg);
					$('#logors').html('<img src="'+response.logo+'" width="100">');
					$('#notifikasi').fadeIn('500');
					$('#btn-batal').prop('disabled',true);
					$('.tgl-rs').hide();
					window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
				}else{
					$('p#notifTeks').text(response.msg);
					$('#error').fadeIn('500');
					window.setTimeout("$('#error').fadeOut('500')",3000);
				}
			},
			error: function (e) {
				console.log("ERROR : ", e);
				if (data['msg']) {
					 bootbox.alert(data['msg']);
				}

			}
		});
	}
	function loadDataRuangRS() {
		$.ajax({
            url: "<?php echo site_url('master/mst_rs/getMstRuang') ?>",
            type: "post",
    		async:false,
            dataType: "json"
        }).done(function(response){
        	dataTempatTidur = response.data; 
        }).fail(function(){
            bootbox.alert("Gagal ambil data tempat tidur RS");
        });
    }
	function sendFormAkreditasi(){
        var form = $('#form-akreditasi')[0];
        var data = new FormData(form);
        $.ajax({
            type: "POST",
            enctype: 'multipart/form-data',
            url: "<?php echo site_url('master/mst_rs/save_akreditasi') ?>",
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            timeout: 600000,
            dataType: 'json',
            success: function (data) {
                console.log("SUCCESS : ", data);
                if (data['msg']) {
                   bootbox.alert(data['msg']);
                }
                loadDataAkreditasi();
            },
            error: function (e) {
                console.log("ERROR : ", e);
                if (data['msg']) {
                   bootbox.alert(data['msg']);
                }

            }
        });
    }
    function sendFormSKRuangan(){
        let data = new FormData($("#form-sk-ruangan")[0]);
        $.ajax({
            type: "POST",
            enctype: 'multipart/form-data',
            url: "<?php echo site_url('master/mst_rs/save_skRuang') ?>",
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            timeout: 600000,
            dataType: 'json',
            success: function (response) {
            	dataSKRuang= response['data']['sk'];
            	$tabelSKRuangan.clear().rows.add(dataSKRuang).draw();
                console.log("SUCCESS : ", response);
                if (data['msg']) {
                   bootbox.alert(response['msg']);
                }
            },
            error: function (e) {
                console.log("ERROR : ", e);
                if (data['msg']) {
                   bootbox.alert(data['msg']);
                }

            }
        });
    }
    function sendFormTempatTidur(id){
        let data = new FormData($("#form-detailRuang"+id+"")[0]);
        data.append('idSKRuang', $('#ruangTerpilih').val());
        data.append('noSK', $('#noSKRuang').val());
        $.ajax({
            type: "POST",
            enctype: 'multipart/form-data',
            url: "<?php echo site_url('master/mst_rs/save_tempatTidur') ?>",
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            timeout: 600000,
            dataType: 'json',
            success: function (response) {
            	$('#modalDetailRuang').modal('hide');
            	dataRuang = response['data']['ruang'];
				dataDetRuang = response['data']['detRuang'];
				loadtabelJumlahKamar(dataRuang,$('#noSKRuang').val(), true);
				loadDataFormSKRuang(data);
				$('#btn-batal-ruang,#btn-ubah-ruang').prop('disabled', false);
				$('#btn-simpan-ruang,#btn-tambah-ruang, .todisabledruang').prop('disabled', true);
				$('.hideFormAction').hide();
                console.log("SUCCESS : ", response);
                if (response['msg']) {
                   bootbox.alert(response['msg']);
                }
            },
            error: function (e) {
                console.log("ERROR : ", e);
                if (data['msg']) {
                   bootbox.alert(data['msg']);
                }

            }
        });
    }
    function loadDataAkreditasi() {
        $.ajax({
            url: "<?php echo site_url('master/mst_rs/getDataAkreditasi') ?>",
            type: "post",
            dataType: "json",
            beforeSend: function(){
                $("#loading").modal("show");
            }
        }).done(function(response){
            $tabelAkreditasi.clear().rows.add(response['data']).draw();
        }).fail(function(){
            bootbox.alert("Gagal ambil data akreditasi");
        }).always(function(){
             $("#loading").modal("hide");
        });
    }

    function loadDataSKRuangan() {
        $.ajax({
            url: "<?php echo site_url('master/mst_rs/getDataSKRuang') ?>",
            type: "post",
            dataType: "json",
            beforeSend: function(){
                $("#loading").modal("show");
            }
        }).done(function(response){
			dataSKRuang= response['data']['sk'];
            $tabelSKRuangan.clear().rows.add(dataSKRuang).draw();
        }).fail(function(){
            bootbox.alert("Gagal ambil data akreditasi");
        }).always(function(){
            $("#loading").modal("hide");
        });
    }
    function loadDetailRuangan(sk,data) {
        $.ajax({
            url: "<?php echo site_url('master/mst_rs/getDataDetailRuang') ?>",
            type: "post",
            dataType: "json",
            data:{sk:sk},
            beforeSend: function(){
                $("#loading").modal("show");
            }
        }).done(function(response){
			dataRuang = response['data']['ruang'];
			dataDetRuang = response['data']['detRuang'];
			loadtabelJumlahKamar(dataRuang,sk, true);
			loadDataFormSKRuang(data);
			$('#btn-batal-ruang,#btn-ubah-ruang').prop('disabled', false);
			$('#btn-simpan-ruang,#btn-tambah-ruang, .todisabledruang').prop('disabled', true);
			$('.hideFormAction').hide();
        }).fail(function(){
            bootbox.alert("Gagal ambil data akreditasi");
        }).always(function(){
            $("#loading").modal("hide");
        });
    }
	function loadDataHistoryUbah() {
		$.ajax({
			url: "<?php echo site_url('master/mst_rs/getDataHistori') ?>",
			type: "post",
			dataType: "json",
			beforeSend: function(){
				$("#loading").modal("show");
			}
		}).done(function(response){
			$tableHistUbah.clear().rows.add(response['data']).draw();
		}).fail(function(){
			bootbox.alert("Gagal ambil data histori");
		}).always(function(){
			$("#loading").modal("hide");
		});
	}
	function loadDataDetailHistory(id) {
		$.ajax({
			url: "<?php echo site_url('master/mst_rs/getDataDetHistori') ?>",
			type: "post",
			dataType: "json",
			data: {id:id},
			beforeSend: function(){
				$("#loading").modal("show");
			}
		}).done(function(response){
			$tableDetailUbah.clear().rows.add(response['data']).draw();
		}).fail(function(){
			bootbox.alert("Gagal ambil data detail histori");
		}).always(function(){
			$("#loading").modal("hide");
		});
	}
    function loadtabelJumlahKamar(data, nosk, ubah = false){
		$('#showNoSKRuang').empty().html('SK NO '+nosk+'');
		let dtTable='';
		$.each(data, function(k, v) {
		    let index = k+1;
		    if((index % 4) == 1){ dtTable +='<tr>';}
		    dtTable +='<td style="background-color: lightgrey;">'+v.RJKK_NAMA+'</td>';
		    dtTable +='<td>'+v.MSKTRS_JML_TT+'</td>';
		    if((index % 4) == 0){ dtTable +='</tr>';}		    
		});
		
		$('#tabelJumlahKamar').empty().html(dtTable);
		if(ubah){
			formCount =0;
			formCountDetailTT = 0;
			$('#fieldForm').empty();
			$('#fieldDetailRuang').empty();
			for (var i = 0; i < data.length; i++) {
				let idx = i+1;
				formBuilder();
				loadDataKamarBuilder(data[i], idx);
				$('#fieldDetailRuang').append('<form id="form-detailRuang'+idx+'"><table id="detailForData'+idx+'" class="table table-bordered controlshowdata"></table></form>');	
				const dataDetRuangExist = dataDetRuang.filter(function (component) {
		    		return component.MST_SK_TEMPAT_TDR_RS_MSKTRS_ID === data[i].MSKTRS_ID;
				});				
				detailRuangBuilder(idx, dataDetRuangExist);				
			}
			$('.controlshowdata').hide();
		}
    }
	function loadDataKamarBuilder(data = new Array(), id){
		if (data){
			$('#jenisKamar'+id+'').val(data.REF_JNS_KMR_KEMK_RJKK_KODE).trigger('change');
			$('#jumlahKamar'+id+'').val(data.MSKTRS_JML_TT);
			$('#indexItem'+id+'').val(id);
			$('#idSKRuang'+id+'').val(data.MSKTRS_ID);
			$('#isBatal'+id+'').val(0);
		}
	}
    function loadDataFormAkreditasi(data){
    	$('#idAkreditasi').val(data.ID);
    	$('#namaAkreditasi').val(data.NAMA_AKREDITASI);
    	$('#jenisAkreditasi').val(data.RJARS_KODE).trigger('change');
    	$('#tahunAkreditasi').val(data.TAHUN);
    	$('#tglAwalAkreditasi').val(data.TGL_AWAL);
    	$('#tglAkhirAkreditasi').val(data.TGL_AKHIR);
    	$('#noPenetapan').val(data.NO_PENETAPAN);
    	$('#statusPenetapan').val(data.STATUS_PENETAPAN).trigger('change');
    	$('#tglAkhirPenetapan').val(data.TGL_AKHIR_SK_PENETAPAN);
    	$('#oldFileAkreditasi').val(data.FILE_AKREDITASI);
    }
	function loadDataFormSKRuang(data){
		$('#noSKRuang').val(data.MSKTRS_NO_SK);
		$('#tglSKRuang').val(data.MSKTRS_TGL_SK);
		$('#ketSKRuang').val(data.MSKTRS_KET_SK);
		$('#statusSKRuang').val(data.MSKTRS_ISAKTIF);
		if(data.MSKTRS_ISAKTIF=="1"){
			$('#statusSKRuangCbox').prop('checked', true);
			$('#labelStatus').empty().html('Aktif');
		}else{
			$('#statusSKRuangCbox').prop('checked', false);
			$('#labelStatus').empty().html('Tidak Aktif');
		}
		$('#oldfileSKRuang').val(data.MSKTRS_FILE_SK);
	}
	$(document).on('change', '#statusSKRuangCbox', function () {
		if ($(this).is(':checked')) {
			$('#statusSKRuang').val(1);
			$('#labelStatus').empty().html('Aktif');
		} else {
			$('#statusSKRuang').val(0);
			$('#labelStatus').empty().html('Tidak Aktif');
		}
	});
    $(document).on('click', '#tabelAkreditasi td:not(.td-aksi)', function () {
        var row = $(this).closest('tr');
        var data = $tabelAkreditasi.row(row).data();
        loadDataFormAkreditasi(data);
        $('#btn-simpan-akreditasi,#btn-tambah-akreditasi').prop('disabled',true);
        $('#btn-ubah-akreditasi, #btn-batal-akreditasi').prop('disabled',false);
    });
     $(document).on('click', '.btnShowFile', function () {
        var row = $(this).closest('tr');
        var data = $tabelAkreditasi.row(row).data();
        openFiles(data.FILE_AKREDITASI,"upload_file_master_akreditasi_rs");

    });
	$(document).on('click', '.btnShowFileSKRuang', function () {
		 var row = $(this).closest('tr');
		 var data = $tabelSKRuangan.row(row).data();
		 openFiles(data.MSKTRS_FILE_SK,"upload_file_master_sk_ruang_rs");
 	});
 	$(document).on('click', '.btnShowFileSKUbah', function () {
		var row = $(this).closest('tr');
		var data = $tableHistUbah.row(row).data();
		openFiles(data.TUMRS_FILE_SK_UBAH,"upload_file_master_sk_ubah_rs");
	});
	$(document).on('click', '.btnDetailUbah', function () {
		var row = $(this).closest('tr');
		var data = $tableHistUbah.row(row).data();
		loadDataDetailHistory(data.TUMRS_ID);
	});
    $(document).on('click', '#tabelSKRuangan td:not(.td-aksi)', function () {
        var row = $(this).closest('tr');
        var data = $tabelSKRuangan.row(row).data();
        loadDetailRuangan(data.MSKTRS_NO_SK, data);
    });
    function openFiles(filename, func_name){
        var myWindow = window.open("<?php echo site_url('master/mst_rs/show_file'); ?>/"+filename+"/"+func_name+"", "", "width=800,height=600");
    }
// $(document).on("change","#inputKota", function(){
// 	var textKota = $('#inputKota option:selected').text();
// 	$('#inputKotaRumahSakit').val(textKota);
// });

</script>
