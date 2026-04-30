<div class="control-group">
	<label class="control-label" for="Tinggi Badan">Tinggi Badan</label>
	<div class="controls">
	  <input type="text" id="inputTinggiBadan" name="tinggiBadan">&nbsp;Cm
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Berat Badan">Berat Badan</label>
	<div class="controls">
	  <input type="text" id="inputBeratBadan" name="beratBadan">&nbsp;Kg
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Bentuk Rambut">Bentuk Rambut</label>
	<div class="controls">
	  <?php dropdownBentukRambut('id="selectBentukRambut" name="bentukRambut"') ?>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Bentuk Muka">Bentuk Muka</label>
	<div class="controls">
	  <?php dropdownBentukMuka('id="selectBentukMuka" name="bentukMuka"') ?>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Warna Kulit">Warna Kulit</label>
	<div class="controls">
	  <?php dropdownWarnaKulit('id="selectWarnaKulit" name="warnaKulit"') ?>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Ciri Cir Khusus">Ciri - Ciri Khusus</label>
	<div class="controls">
	  <input type="text" id="inputCiriKhusus" name="ciriKhusus" class="uppercase">
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Cacat Tubuh">Cacat Tubuh</label>
	<div class="controls">
		<input type="text" id="inputCacatTubuh" name="cacatTubuh" class="uppercase">
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Keterangan">Keterangan</label>
	<div class="controls">
	  <textarea id="txtKeterangan" name="keterangan" class="uppercase" rows="5" style="resize: none;"></textarea>
	</div>
</div>