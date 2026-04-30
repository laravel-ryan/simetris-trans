<div class="control-group">
	<label class="control-label" for="Nama Lengkap">Nama Lengkap</label>
	<div class="controls">
	  <input type="text" id="inputNamaLengkap" name="namaLengkap" class="uppercase">
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Nama Panggilan">Nama Panggilan</label>
	<div class="controls">
		<input type="text" id="inputNamaPanggilan" name="namaPanggilan" class="uppercase input-small">
		&nbsp;Inisial&nbsp;
		<input type="text" id="inputInisial" name="inisial" class="uppercase input-small">
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Nama Kartu Pegawai">Nama Kartu Pegawai</label>
	<div class="controls">
	  <input type="text" id="inputNamaKartuPegawai" name="namaKartuPegawai" class="uppercase">
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Gelar Depan / Belakang">Gelar Depan / Belakang</label>
	<div class="controls">
	  	<input type="text" id="inputGelarDepanDIP" class="input-small" name="gelarDepanDIP">&nbsp;/&nbsp; 
		<input type="text" id="inputGelarBelakangDIP" class="input-small" name="gelarBelakangDIP">
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Tempat Lahir">Tempat Lahir</label>
	<div class="controls">
	  <input type="text" id="inputTempatLahir" class="uppercase" name="tempatLahir">
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Tanggal Lahir">Tanggal Lahir</label>
	<div class="controls">
	  	<div id="dateTanggalLahir" class="input-append date" style="margin-top: 0px">
			<input type="text" id="inputTanggalLahir" class="input-small date-masked" name="tanggalLahir">
			<span class="add-on" style="margin-top: 0px">
				<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
			</span>
		</div>
		&nbsp; Umur &nbsp;
		<input type="text" id="inputUmur" name="umur" style="width: 30%" readonly>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Jenis Kelamin">Jenis Kelamin</label>
    <div class="controls">
      	<label class="radio">
		  <input type="radio" id="rdoGenderL" name="jenisKelamin" value="L" checked> Laki-laki
		</label>
		<label class="radio">
		  <input type="radio" id="rdoGenderP" name="jenisKelamin" value="P"> Perempuan
		</label>
    </div>
</div>
<div class="control-group">
	<label class="control-label" for="Nama Kartu Pegawai">Nama Ibu Kandung</label>
	<div class="controls">
	  <input type="text" id="namaIbuDIP" name="namaIbuDIP" class="uppercase">
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Agama">Agama</label>
	<div class="controls">
	  <?php showDropdownAgama('id="selectAgama" name="agama"') ?>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Golongan Darah">Golongan Darah</label>
	<div class="controls">
	  <?php showDropdownGolongandarah('id="selectGolonganDarah" name="golonganDarah"') ?>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Status Perkawinan">Status Perkawinan</label>
	<div class="controls">
	  <?php showDropdownStatusPerkawinan('id="selectStatusPerkawinan" name="statusPerkawinan"') ?>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Hobi">Hobi</label>
	<div class="controls">
	  <textarea id="txtHobi" name="hobi" class="uppercase" style="resize: none" rows="5"></textarea>
	</div>
</div>