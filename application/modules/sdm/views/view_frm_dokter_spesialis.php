<h4 style="padding-top: 5px;">SPESIALISASI DOKTER</h4>
<hr>
<form id="frmDokterSpesialis">
	<table>
		<input type="hidden" id="hiddenAksiDokterSpesialis" name="hiddenAksiDokterSpesialis" value="create">
		<input type="hidden" id="hiddenIdTransDokterSpesialis" name="hiddenIdTransDokterSpesialis" value="">
		<input type="hidden" id="hiddenIdUserVerif" name="hiddenIdUserVerif" value="">
		<tr>
			<td class="standartTdWidth">No. SK</td>
			<td>
				<input type="text" class="standartInputWidth" id="inputNoSkDokterSpesialis" name="noSkDokterSpesialis" required disabled>
			</td>
			<td class="standartTdWidth">Tgl. Ditetapkan SK</td>
			<td>
				<div id="dateTanggalDitetapkanDokterSpesialis" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width: 82%;" class="input-small" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalDitetapkanDokterSpesialis" name="tanggalDitetapkanDokterSpesialis" data-placement="bottom" readonly>
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
			<td class="standartTdWidth">Spesialisasi</td>
			<td>
				<?php dropdownAllJenisDokterSpesialis('id="selectSpesialisasiDokterSpesialis" style="width:160px;" name="spesialisasiDokterSpesialis" required disabled'); ?>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">Spesialiasi Utama</td>
			<td>
				<label class="radio inline">
					<input type="radio" id="radSpesialisasiUtamaYaDokterSpesialis" name="spesialisasiUtamaDokterSpesialis" value="1" disabled> Ya
				</label>
				<label class="radio inline">
					<input type="radio" id="radSpesialisasiUtamaTidakDokterSpesialis" name="spesialisasiUtamaDokterSpesialis" value="0" checked disabled> Tidak
				</label>
			</td>
			<td class="standartTdWidth">Tanggal Mulai Berlaku</td>
			<td>
				<div id="dateTanggalAwalDokterSpesialis" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width: 82%;" class="input-small" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalAwalDokterSpesialis" name="tanggalAwalDokterSpesialis" data-placement="bottom" readonly>
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>                                                 
			</td>
			<td class="standartTdWidth">Tgl. Verif</td>
			<td>
				<div id="dateTanggalVerifDokterSpesialis" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width:82%;" class="input-small"value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalVerifDokterSpesialis" name="tanggalVerifDokterSpesialis" data-placement="bottom" readonly>
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">SMF</td>
			<td>
				<?php dropdownAllSmf('id="selectSmfDokterSpesialis" style="width:160px;" name="smfDokterSpesialis" required disabled'); ?>
			</td>
			<td class="standartTdWidth">Sudah Terverifikasi?</td>
			<td>
				<label class="radio inline">
					<input type="radio" id="radStatusVerifYaDokterSpesialis" name="statusVerifDokterSpesialis" value="1" disabled> Ya
				</label>
				<label class="radio inline">
					<input type="radio" id="radStatusVerifTidakDokterSpesialis" name="statusVerifDokterSpesialis" value="0" checked disabled> Tidak
				</label>
			</td>                                          
			<td style="width: 100px;">&nbsp;</td>
			<td>&nbsp;</td>
			<td></td>
			<td></td>
		</tr>
		<tr>
			<td colspan="3"></td>
			<td>
			</td>
		</tr>                        
	</table>
</form>
<div class="row-fluid wrapper-judul">
	<h4 class="judul">Histori Spesialisasi Dokter</h4>
</div>
<div class="span12" style="margin-left: 0px;">
	<div id="htContentDokterSpesialis"></div>
</div>