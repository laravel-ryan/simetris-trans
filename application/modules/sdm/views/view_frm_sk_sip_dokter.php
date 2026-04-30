<form id="frmSipDokter" enctype="multipart/form-data">
	<input type="hidden" id="inputIdTransSipDokter" name="idTransSipDokter" value="">
	<table>
		<tr>
			<td class="standartTdWidth">No. SK</td>
			<td>
				<input type="text" class="standartInputWidth" id="inputNoSkSipDokter" name="noSkSipDokter" disabled required>
			</td>
			<td class="standartTdWidth">Tgl. Ditetapkan SK</td>
			<td>
				<div id="dateTanggalDitetapkanSipDokter" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width:82%;" class="input-small input-date" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalDitetapkanSipDokter" name="tanggalDitetapkanSipDokter" data-placement="bottom">
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
			<td class="standartTdWidth">Status Aktif</td>
			<td>
				<input type="radio" name="statusAktifSipDokter" value="1" id="inputStatusSipDokterYa" checked/><label for="inputStatusSipDokterYa" style="margin-right: 10px;">Ya</label>
				<input type="radio" name="statusAktifSipDokter" value="0" id="inputStatusSipDokterTidak"/><label for="inputStatusSipDokterTidak">Tidak</label>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">Tgl. Awal Berlaku</td>
			<td>
				<div id="dateTanggalAwalBerlakuSkDokter" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width:82%;" class="input-small input-date" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalAwalBerlakuSipDokter" name="tanggalAwalBerlakuSipDokter" data-placement="bottom">
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
				<!-- change request default value for inputTanggalAwalBerlakuSipDokter on 4 nov 2015 by indriyani -->
				<!--<input class="input-small" value="01-01-2014" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalAwalBerlakuSipDokter" name="tanggalAwalBerlakuSipDokter" data-placement="bottom" readonly>-->
			</td>
			<td class="standartTdWidth">Spesialis</td>
			<td>
				<?php dropdownAllJenisDokterSpesialis('id="idJenisDokterSpesialis" style="width:160px;" name="jenisDokterSpesialis" disabled', TRUE); ?>
			</td>
			<td class="standartTdWidth">Dokumen SIP/SIK</td>
			<td>
				<input type="file" id="fileDokumenSip" class="standartInputWidth" name="fileDokumenSip" style="margin-top: 4px;">
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">Tgl. Akhir Berlaku</td>
			<td>
				<div id="dateTanggalAkhirBerlakuSkDokter" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width:82%;" class="input-small input-date" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalAkhirBerlakuSipDokter" name="tanggalAkhirBerlakuSipDokter" data-placement="bottom">
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>				
			</td>
			<td class="standartTdWidth">Nama KSM</td>
			<td>
				<?php dropdownAllSmf('id="idSmf" name="kodeSmf" style="width:160px;" disabled', FALSE); ?>
			</td>
			<td class="standartTdWidth">No. Surat Verif</td>
			<td><input class="standartInputWidth" type="text" name="noSuratVerif" id="noSuratVerif" disabled></td>
		</tr>
		<tr>
			<td></td>
			<td></td>
			<td class="standartTdWidth">Sub. KSM</td>
			<td>
				<select style="width: 160px;" id="selectSubSmf" name="kodeSubSmf" disabled>
					<option value="">...</option>
				</select>
			</td>
			<td class="standartTdWidth">Dokumen Verif</td>
			<td>
				<input type="file" id="fileDokumenVerifSip" class="standartInputWidth" name="fileDokumenVerifSip" style="margin-top: 4px;">
			</td>
		</tr>
		<tr>
			<td colspan="3"></td>
			<td>
				<div class="btn-group" style="padding-top: 5px;">
					<button type="button" id="btnTambahSipDokter" class="btn btn-primary">Tambah</button>
					<button type="button" id="btnUbahSipDokter" class="btn btn-warning" disabled>Ubah</button>
					<button type="button" id="btnSimpanSipDokter" class="btn btn-success" disabled>Simpan</button>
					<button type="button" id="btnBatalSipDokter" class="btn btn-danger" disabled>Batal</button>
				</div>
			</td>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
		</tr>
	</table>
</form>
<hr>
<!-- <div class="row-fluid">
	<div class="span6">
	</div> -->
	<div style="text-align: right;">
		<p class="badge badge-important" style="font-size: 11px; font-weight: normal; ">Untuk dokter baru mohon setelah menginputkan SIP harap hubungi INSTI untuk bisa dilakukan pelayanan</p>
	</div>
<!-- </div> -->