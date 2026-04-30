<div class="control-group">
	<label class="control-label" for="Nama Kartu Pegawai">No RM</label>
	<div class="controls">
	  <input type="text" id="noRmDIP" class="uppercase" name="noRmDIP">
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="isKomorbid0">Mempunyai Komorbid?</label>
	<div class="controls">
		<label class="radio">
			<input type="radio" id="isKomorbid1" name="isKomorbid" value="1" checked> Ya
		</label>
		<label class="radio">
			<input type="radio" id="isKomorbid0" name="isKomorbid" value="0"> Tidak
		</label>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Agama">Jenis Komorbid</label>
	<div class="controls">
		<?php dropdownPenyakitKomorbid('multiple="multiple" id="penyakitKomorbid" style="width:217px;" name="penyakitKomorbid[]" disabled', TRUE); ?>
	</div>
</div>
<u>Vaksin Covid</u><br/>
<div class="control-group">
	<label class="control-label" for="isVaksin0">Sudah Vaksin Covid-19?</label>
	<div class="controls">
		<label class="radio">
			<input type="radio" id="isVaksin1" name="isVaksin" value="1" checked> Ya, Sudah
		</label>
		<label class="radio">
			<input type="radio" id="isVaksin0" name="isVaksin" value="0"> Belum
		</label>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Agama">Jenis Vaksin</label>
	<div class="controls">
	  <?php dropdownVaksinCovid('name="jenisVaksin[]"', TRUE); ?>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="tanggalVaksin">Tanggal Vaksin</label>
	<div class="controls">
	  	<div id="dateTanggalVaksin" class="input-append date" style="margin-top: 0px">
			<input type="text" class="date-masked" name="tanggalVaksin[]">
			<span class="add-on" style="margin-top: 0px">
				<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
			</span>
		</div>
	</div>
</div>
<hr />
<div class="control-group">
	<label class="control-label" for="Agama">Jenis Vaksin</label>
	<div class="controls">
	  <?php dropdownVaksinCovid('name="jenisVaksin[]"', TRUE); ?>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="tanggalVaksin">Tanggal Vaksin</label>
	<div class="controls">
	  	<div id="dateTanggalVaksin2" class="input-append date" style="margin-top: 0px">
			<input type="text" class="date-masked" name="tanggalVaksin[]">
			<span class="add-on" style="margin-top: 0px">
				<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
			</span>
		</div>
	</div>
</div>
<hr />
<div class="control-group">
	<label class="control-label" for="Agama">Jenis Vaksin</label>
	<div class="controls">
	  <?php dropdownVaksinCovid('name="jenisVaksin[]"', TRUE); ?>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="tanggalVaksin">Tanggal Vaksin</label>
	<div class="controls">
	  	<div id="dateTanggalVaksin2" class="input-append date" style="margin-top: 0px">
			<input type="text" class="date-masked" name="tanggalVaksin[]">
			<span class="add-on" style="margin-top: 0px">
				<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
			</span>
		</div>
	</div>
</div>
<hr />
<div class="control-group">
	<label class="control-label" for="Agama">Jenis Vaksin</label>
	<div class="controls">
	  <?php dropdownVaksinCovid('name="jenisVaksin[]"', TRUE); ?>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="tanggalVaksin">Tanggal Vaksin</label>
	<div class="controls">
	  	<div id="dateTanggalVaksin2" class="input-append date" style="margin-top: 0px">
			<input type="text" class="date-masked" name="tanggalVaksin[]">
			<span class="add-on" style="margin-top: 0px">
				<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
			</span>
		</div>
	</div>
</div>
<u>Vaksin Hepatitis B</u><br/>
<div class="control-group">
	<label class="control-label" for="tanggalVaksin">Vaksin 1</label>
	<div class="controls">
	  	<div class="input-append date" style="margin-top: 0px">
			<input type="text" class="date-masked" name="tanggalVaksinHepatitisB[]">
			<span class="add-on" style="margin-top: 0px">
				<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
			</span>
		</div>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="tanggalVaksin">Vaksin 2</label>
	<div class="controls">
	  	<div class="input-append date" style="margin-top: 0px">
			<input type="text" class="date-masked" name="tanggalVaksinHepatitisB[]">
			<span class="add-on" style="margin-top: 0px">
				<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
			</span>
		</div>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="tanggalVaksin">Vaksin 3</label>
	<div class="controls">
	  	<div class="input-append date" style="margin-top: 0px">
			<input type="text" class="date-masked" name="tanggalVaksinHepatitisB[]">
			<span class="add-on" style="margin-top: 0px">
				<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
			</span>
		</div>
	</div>
</div>