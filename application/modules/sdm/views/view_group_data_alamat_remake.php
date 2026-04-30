<div class="control-group">
	<label class="control-label" for="Warga Negara">Warga Negara</label>
    <div class="controls">
      	<label class="radio">
		  <input type="radio" id="rdoWni" name="isWna" value="0" checked> Indonesia
		</label>
		<label class="radio">
		  <input type="radio" id="rdoWna" name="isWna" value="1"> Asing
		</label>
    </div>
</div>
<div class="control-group">
	<label class="control-label" for="Kewarganegaraan">Kewarganegaraan</label>
    <div class="controls">
      	<?php showDropdownReferensiNegara('id="selectNegara" name="negara"') ?>
    </div>
</div>
<div class="control-group">
	<label class="control-label" for="Alamat Sekarang">Alamat Sekarang</label>
    <div class="controls">
      	<textarea id="txtAlamatSekarang" name="alamatSekarang" class="uppercase" style="resize: none;"></textarea>
    </div>
</div>
<div class="control-group">
	<label class="control-label" for="RT / RW">RT / RW</label>
    <div class="controls">
      	<input type="text" id="inputRt" class="input-small" name="rt"> &nbsp;/&nbsp;
        <input type="text" id="inputRw" class="input-small" name="rw">
    </div>
</div>
<div class="control-group">
	<label class="control-label" for="Propinsi">Propinsi</label>
    <div class="controls">
      	<?php showDropdownReferensiPropinsi('id="selectPropinsi" name="propinsi" required') ?>
    </div>
</div>
<div class="control-group">
	<label class="control-label" for="Kabupaten / Kotamadya">Kabupaten / Kotamadya</label>
    <div class="controls">
      	<select id="selectKabupaten" name="kabupaten" required>        
                        </select>
    </div>
</div>
<div class="control-group">
	<label class="control-label" for="Kecamatan">Kecamatan</label>
    <div class="controls">
      	<select id="selectKecamatan" name="kecamatan" required>        
                        </select>
    </div>
</div>
<div class="control-group">
	<label class="control-label" for="Kelurahan">Kelurahan</label>
    <div class="controls">
      	<select id="selectKelurahan" name="kelurahan" required>
                        </select>
    </div>
</div>
<div class="control-group">
	<label class="control-label" for="Kode Pos">Kode Pos</label>
    <div class="controls">
      	<input type="text" id="inputKodePos" name="kodePos">
    </div>
</div>
<div class="control-group">
	<label class="control-label" for="No Telp / No HP">No Telp / No HP</label>
    <div class="controls">
      	<input type="text" id="inputNoTelp" name="noTelp" class="input-small">
        &nbsp;/&nbsp;
        <input type="text" id="inputNoHp" name="noHp" class="input-small">
    </div>
</div>
<div class="control-group">
	<label class="control-label" for="No Kontak Alternatif">No Kontak Alternatif</label>
    <div class="controls">
      	 <input type="text" id="inputNoHp2" name="noHp2">
    </div>
</div>
<div class="control-group">
	<label class="control-label" for="Alamat Email">Alamat Email</label>
    <div class="controls">
      	<input type="text" id="inputEmail" name="email">
    </div>
</div>
<div class="control-group">
  <label class="control-label" for="Alamat Email">Alamat Email Instansi</label>
    <div class="controls">
        <input type="text" id="emailInstansiDIP" name="emailInstansiDIP">
    </div>
</div>