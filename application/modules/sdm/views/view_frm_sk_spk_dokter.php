<form id="frmSpkDokter" enctype="multipart/form-data">
	<input type="hidden" id="inputIdTransSpkDokter" name="idTransSpkDokter" value="">
	<table>
		<tr>
			<td  class="standartTdWidth">No. SK</td>
			<td>
				<input type="text" class="standartInputWidth" id="inputNoSkSpkDokter" name="noSkSpkDokter" disabled required>
			</td>
			<td class="standartTdWidth">Tgl. Ditetapkan SK</td>
			<td>
				<div id="dateTanggalDitetapkanSpkDokter" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width: 82%;" class="input-small input-date" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalDitetapkanSpkDokter" name="tanggalDitetapkanSpkDokter" data-placement="bottom">
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
			<td class="standartTdWidth">Spesialis</td>
			<td>
				<?php dropdownAllJenisDokterSpesialis('id="idJenisDokterSpesialisSpkDokter" style="width:160px;" name="jenisDokterSpesialisSpkDokter" disabled', TRUE); ?>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">Tgl. Awal Berlaku</td>
			<td>
				<div id="dateTanggalAwalBerlakuSkSpkDokter" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width:82%;" class="input-small input-date" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalAwalBerlakuSpkDokter" name="tanggalAwalBerlakuSpkDokter" data-placement="bottom">
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
			<td class="standartTdWidth">Nama KSM</td>
			<td>
				<?php dropdownAllSmf('id="idSmfSpkDokter" style="width: 160px;" name="kodeSmfSpkDokter" required disabled', TRUE); ?>
			</td>
			<td class="standartTdWidth">Status Aktif</td>
			<td>
				<input type="radio" name="statusAktifSpkDokter" value="1" id="inputStatusSpkDokterYa" checked/><label for="inputStatusSpkDokterYa" style="margin-right: 10px;">Ya</label>
				<input type="radio" name="statusAktifSpkDokter" value="0" id="inputStatusSpkDokterTidak"/><label for="inputStatusSpkDokterTidak">Tidak</label>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">Tgl. Akhir Berlaku</td>
			<td>
				<div id="dateTanggalAkhirBerlakuSkDokter" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width:82%;" class="input-small input-date" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalAkhirBerlakuSpkDokter" name="tanggalAkhirBerlakuSpkDokter" data-placement="bottom">
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>				
			</td>
			<td class="standartTdWidth">Sub. KSM</td>
			<td>
				<select id="selectSubSmfSpkDokter" style="width: 160px;" name="kodeSubSmfSpkDokter" required disabled>
					<option value="">...</option>
				</select>
			</td>
			<td class="standartTdWidth">Dokumen SPK</td>
			<td>
				<input type="file" id="fileDokumenSpkDokter" class="standartInputWidth" name="fileDokumenSpkDokter" style="margin-top: 4px;">
			</td>
		</tr>
		<tr>
			<td colspan="3"></td>
			<td>
				<div class="btn-group" style="padding-top: 5px;">
					<button type="button" id="btnTambahSpkDokter" class="btn btn-primary">Tambah</button>
					<button type="button" id="btnUbahSpkDokter" class="btn btn-warning" disabled>Ubah</button>
					<button type="button" id="btnSimpanSpkDokter" class="btn btn-success" disabled>Simpan</button>
					<button type="button" id="btnBatalSpkDokter" class="btn btn-danger" disabled>Batal</button>
				</div>
			</td>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
		</tr>
	</table>
</form>
<hr>
<div class="row-fluid">
	<div class="span6">
	</div>
<!--	<div class="span6" style="text-align: right;">
		<p class="badge badge-important" style="font-size: 11px; font-weight: normal; ">Untuk dokter baru mohon setelah menginputkan SIP harap hubungi INSTI untuk bisa dilakukan pelayanan</p>
	</div>-->
</div>