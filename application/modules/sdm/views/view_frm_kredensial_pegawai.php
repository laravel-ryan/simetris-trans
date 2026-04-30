<form id="frmKredensialPegawai" enctype="multipart/form-data">
	<input type="hidden" id="hiddenIdKredensialPegawai" name="idKredensialPegawai" value="">
	<table>
		<tr>
			<td class="standartTdWidth">Tanggal Kredensial</td>
			<td>
				<div id="dateTglKredensialPegawai" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width: 82%;" class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tglKredensialPegawai" name="tglKredensialPegawai" data-placement="bottom" disabled required>
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
			<td class="standartTdWidth">Tim Kredensial</td>
			<td>
				<?php dropdownTimKredensialPegawai('id="selectTimKredensialPegawai" name="timKredensialPegawai"  style="width:160px;" required', TRUE); ?>
			</td>
			<td class="standartTdWidth">Jenis Kredensial</td>
			<td>
				<input type="radio" name="jenisKredensialPegawai" id="jenisKredensialPegawai1" value="1"> Kredensial Pertama
  				<input type="radio" name="jenisKredensialPegawai" id="jenisKredensialPegawai2" value="2"> Rekredensial
  			</td>
		</tr>
		<tr>
			<td  class="standartTdWidth">Lokasi</td>
			<td>
				<input type="text" id="selectRuangKredensialPegawai" name="ruangKredensialPegawai" class="inputWidthDropDown" disabled >
			</td>
			<td  class="standartTdWidth">Alasan Kredensial</td>
			<td>
				<select id="selectAlasanKredensialPegawai" name="alasanKredensialPegawai"  style="width:160px;" required>
					<option value="">...</option>
					<option value="1">Pegawai baru</option>
					<option value="2">Pindahan RS Lain</option>
					<option value="3">Rotasi</option>
					<option value="4">Kenaikan jenjang PK</option>
					<option value="5">Perpanjangan SPK karena STR ED</option>
					<option value="0">Lainnya</option>
				</select>
			</td>
			<td class="standartTdWidth">File Kredensial</td>
			<td><input class="standartInputWidth" type="file" name="fileKredensialPegawai" disabled></td>
		</tr>
		<tr>
			<td class="standartTdWidth">No Rekomendasi</td>
  			<td><input class="standartInputWidth" type="text" name="noRekomendasiKredensialPegawai" id="noRekomendasiKredensialPegawai" disabled></td>
			<td class="standartTdWidth">Alasan Lain</td>
  			<td><input class="standartInputWidth" type="text" name="alasanLainKredensialPegawai" id="alasanLainKredensialPegawai" disabled></td>
			<td></td>
			<td></td>
		</tr>
		<tr>
			<td class="standartTdWidth">Tgl. Rekomendasi</td>
			<td>
				<div id="dateTglIjazah" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width: 82%;" class="input-small date-masked"  value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tglRekomendasiKredensialPegawai" name="tglRekomendasiKredensialPegawai" data-placement="bottom" disabled>
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
			<td class="standartTdWidth">File Rekomendasi</td>
			<td><input class="standartInputWidth" type="file" name="fileRekomendasiKredensialPegawai" disabled></td>
		</tr>
		<tr>
			<td colspan="3"></td>
			<td>
				<div class="btn-group" style="padding-top: 5px;">
					<button type="button" id="btnTambahKredensialPegawai" class="btn btn-primary">Tambah</button>
					<button type="button" id="btnUbahKredensialPegawai" class="btn btn-warning" disabled>Ubah</button>
					<button type="button" id="btnSimpanKredensialPegawai" class="btn btn-success" disabled>Simpan</button>
					<button type="button" id="btnBatalKredensialPegawai" class="btn btn-danger" disabled>Batal</button>
				</div>
			</td>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
		</tr>
	</table>
</form>