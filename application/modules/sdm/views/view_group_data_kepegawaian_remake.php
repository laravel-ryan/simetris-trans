<div class="control-group">
	<label class="control-label" for="Status Meninggal">Status Aktif</label>
    <div class="controls">
		<div id="toggleState" class="">
			<input type="hidden" id="hiddenIsAktif" name="isAktif" value="1">

			<div class="btn-group" data-toggle="buttons-radio">
				<input type="button" class="btn btn-success active" class-toggle="btn" id="statusAktif" name="aktif" value="Aktif">
				<input type="button" class="btn" class-toggle="btn-danger" id="statusNonAktif" name="nonAktif" value="Nonaktif">
			</div>
		</div>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Status Meninggal">Status Meninggal</label>
    <div class="controls">
      	<label class="radio">
		  <input type="radio" id="inputStatusMeninggalFalse" name="isMeninggal" value="0" checked>&nbsp;Belum
		</label>
		<label class="radio">
		  <input type="radio" id="inputStatusMeninggalTrue" name="isMeninggal" value="1">&nbsp;Sudah Meninggal
		</label>
    </div>
</div>
<div class="control-group">
	<label class="control-label" for="Kode Pegawai">Kode Pegawai</label>
	<div class="controls">
	  <input type="text" id="infoKodePegawai" name="infoKodePegawai" readonly>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="NIP">NIP</label>
	<div class="controls">
	  	<input type="text" id="inputNip" name="nip" maxlength="18" required>
		<span id="spinnerInputNip" class="small-spinner" style="float: left; width: 30px; display: none;"></span>
		<span id="errorInputNip" style="color: red"></span>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="No Handkey">No Handkey</label>
	<div class="controls">
	  <input type="text" id="inputHandKey" name="handKey" maxlength="18" required>
      <button type="button" id="btnUbahHandKey" class="btn" style="display: none;">Ubah Pin</button>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="No Karpeg">No Karpeg</label>
	<div class="controls">
	  <input type="text" id="inputNoKarPeg" name="noKarPeg">
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="No Karpeg">NIDK/NIDN/NIUP</label>
	<div class="controls">
	  <input type="text" id="inputNIDKNIDNNIUP" name="NIDKNIDNNIUP">
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Kelompok Jenis Tenaga">Kelompok Jenis Tenaga</label>
    <div class="controls">
      	<label class="radio">
		  <input type="radio" id="rdoKesehatan" name="jenisTenaga" value="1" checked> Kesehatan
		</label>
		<label class="radio">
		  <input type="radio" id="rdoNonKesehatan" name="jenisTenaga" value="2"> Non Kesehatan
		</label>

    </div>
</div>
<div class="control-group">
	<label class="control-label" for="sub type pegawai">Sub Tipe Pegawai</label>
    <div class="controls" id="wrapperSelectSubTipePegawai">

    </div>
</div>
<div class="control-group">
	<label class="control-label" for="KSM">KSM</label>
	<div class="controls">
	  <?php dropdownAllSmf('id="selectSmfPegawai" name="smfPegawai"'); ?>
	  <button type="button" id="btnMdlSkSipDokter" class="btn btn-warning"><i class="fa fa-lg fa-file-text-o"></i> Input SIP</button>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Sub KSM">Sub KSM</label>
	<div class="controls">
	 		<select id="selectSubSmfPegawai" name="subSmfPegawai">
				<option value="">...</option>	
			</select>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Status Kepegawaian">Status Kepegawaian</label>
	<div class="controls">
	  <?php dropdownStatusPegawai('id="selectStatusPegawai" name="statusPegawai"'); ?>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Jenis Fasilitas Pegawai">Jenis Fasilitas Pegawai</label>
	<div class="controls">
	  <?php dropdownJenisFasilitasPegawai('id="selectJenisFasilitasPegawai" name="jenisFasilitasPegawai"'); ?>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="No. KTP">No. KTP</label>
	<div class="controls">
	  <input type="number" id="inputNoKtp" name="noKtp" maxlength="16" minlength="16">
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="No Asuransi Kesehatan">No Asuransi Kesehatan</label>
	<div class="controls">
	   <input type="text" id="inputNoAsuransiKesehatan" name="noAsuransiKesehatan">
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="No NPWP">No NPWP</label>
	<div class="controls">
	  <input type="number" id="inputNoNpwp" name="noNpwp" maxlength="16" minlength="15">
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Nama NPWP">Nama NPWP</label>
	<div class="controls">
	  <input type="text" id="inputNamaNpwp" name="namaNpwp">
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="File Pemberkasan">File Pemberkasan</label>
	<div class="controls">
	  <input type="file" id="filePemberkasan" name="filePemberkasan">
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Lihat Pemberkasan">Lihat Pemberkasan</label>
	<div class="controls">
	  <button class="btn btn-info" data-lihatPemberkasan="" id="lihatPemberkasan">Lihat Berkas</button>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Lihat Pemberkasan">Bisa WFH</label>
	<div class="controls">
	  <input type="checkbox" id="bisaWFH" name="bisaWFH" value="1">
	</div>
</div>
