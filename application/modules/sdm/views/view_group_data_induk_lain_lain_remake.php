<div class="control-group">
	<label class="control-label" for="Tanda Tangan">Tanda Tangan</label>
	<div class="controls">
	  	<div class="" style="padding: 0px; position: relative;">								
			<div style="min-height: 82px; width: 216px; margin: 0; background: #FFFFFF; border: 1px solid #CACACA;">
				<img id="imgParaf" src="<?php echo site_url('sdm/trans_penugasan_pegawai/load_image_by_kode_pegawai/paraf') ?>" alt="" width="100%" height="auto">
			</div>
		</div>
		<input type="file" id="btnBrowseParaf" name="paraf" accept="image/jpg">
		<input type="hidden" id="hiddenBase64ImageDataParaf" name="base64ImageDataParaf" accept="image/jpg">
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Alasan Ubah">Alasan Ubah</label>
	<div class="controls">
	  <?php dropdownRefAlasan($attributes = 'id="selectRefAlasan" name="refAlasan"'); ?>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Keterangan Ubah">Keterangan Ubah</label>
	<div class="controls">
	  <textarea id="txtAlasanUbah" name="alasanUbah" style="resize: none;" required></textarea>
	</div>
</div>
<div class="control-group">
	<label class="control-label" for="Petugas Input">Petugas Input</label>
	<div class="controls">
	  <input type="text" id="inputPetugas" name="petugas" readonly value="<?php echo strtoupper($username); ?>">
	</div>
</div>