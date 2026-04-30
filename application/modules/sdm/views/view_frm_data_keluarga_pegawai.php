<form id="frmDataKeluargaPegawai" enctype="multipart/form-data">
	<input type="hidden" id="idTransDataKeluargaPegawai" name="idTransDataKeluargaPegawai" value="">
	<table>
		<tr>
			<td class="standartTdWidth">Hubungan Keluarga</td>
			<td><?php showDropdownHubunganKeluarga('id="hubungan_keluarga_dakepeg" style="width:160px;" name="hubungan_keluarga_dakepeg" disabled required', TRUE); ?></td>
			<td class="standartTdWidth">Nama</td>
			<td>
				<input class="standartInputWidth" type="text" name="nama_keluarga_dakepeg" id="nama_keluarga_dakepeg" required disabled>
			</td>
			<td class="standartTdWidth">Tgl Lahir</td>
			<td>
				<div id="dateTglLahir" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width:82%;" class="input-small input-date" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tgl_lahir_dakepeg" name="tgl_lahir_dakepeg" data-placement="bottom" disabled>
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">Tempat Lahir</td>
			<td>
				<input class="standartInputWidth" type="text" name="tempat_lahir_dakepeg" id="tempat_lahir_dakepeg" disabled>
			</td>
			<td class="standartTdWidth">Jenis Kelamin</td>
			<td>
				<input type="radio" name="jenis_kelamin_dakepeg" id="jenis_kelamin_dakepeg_p" value="P" checked="checked" /> Perempuan
  				<input type="radio" name="jenis_kelamin_dakepeg" id="jenis_kelamin_dakepeg_l" value="L" /> Laki-Laki
			</td>
			<td class="standartTdWidth">Agama</td>
			<td><?php showDropdownAgama('id="agama_dakepeg" style="width:160px;" name="agama_dakepeg" disabled', TRUE); ?></td>
		</tr>
		<tr>
			<td class="standartTdWidth">Status Pernikahan</td>
			<td><?php showDropdownMarital('id="status_kawin_dakepeg" style="width:160px;" name="status_kawin_dakepeg" disabled', TRUE); ?></td>
			<td class="standartTdWidth">Golongan Darah</td>
			<td><?php showDropdownGoldar('id="goldar_dakepeg" style="width:160px;" name="goldar_dakepeg" disabled', TRUE); ?></td>
			<td class="standartTdWidth">No KTP</td>
			<td>
				<input class="standartInputWidth" type="text" name="no_ktp_dakepeg" id="no_ktp_dakepeg" disabled>
					
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">Pekerjaan</td>
			<td><?php showDropdownPekerjaan('id="pekerjaan_dakepeg" style="width:160px;" name="pekerjaan_dakepeg" disabled', TRUE); ?></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
		</tr>
		<tr>
			<td class="standartTdWidth">Alamat</td>
			<td>
				<textarea name="alamat_dakepeg" id="alamat_dakepeg" class="standartInputWidth" disabled></textarea>
			</td>
			<td class="standartTdWidth">RT / RW</td>
			<td>
				<div class="standartInputWidth">
					<input type="text" name="rt_dakepeg" id="rt_dakepeg" style="width:65px;" disabled> / 
					<input type="text" name="rw_dakepeg" id="rw_dakepeg" style="width:65px;" disabled>
				</div>
			</td>
			<td class="standartTdWidth">Kode Pos</td>
			<td>
				<input class="standartInputWidth" type="text" name="kode_post_dakepeg" id="kode_post_dakepeg" disabled>
			</td>
			
		</tr>
		<tr>
			<td class="standartTdWidth">Kewarganegaraan</td>
			<td><?php showDropdownNegara('id="kewarganegaraan_dakepeg" style="width:160px;" name="kewarganegaraan_dakepeg" disabled', TRUE); ?></td>
			<td class="standartTdWidth">Propinsi</td>
			<td>
				<select id="propinsi_dakepeg" style="width:160px;" name="propinsi_dakepeg" disabled>
					<option value="">== Pilih Propinsi ==</option>
				</select>
			</td>
			<td class="standartTdWidth">Kabupaten</td>
			<td>
				<select id="kabupaten_dakepeg" style="width:160px;" name="kabupaten_dakepeg" disabled>
					<option value="">== Pilih Kabupaten ==</option>
				</select>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">Kecamatan</td>
			<td>
				<select id="kecamatan_dakepeg" style="width:160px;" name="kecamatan_dakepeg" disabled>
					<option value="">== Pilih Kecamatan ==</option>
				</select>
			</td>
			<td class="standartTdWidth">Kelurahan</td>
			<td>
				<select id="kelurahan_dakepeg" style="width:160px;" name="kelurahan_dakepeg" disabled>
					<option value="">== Pilih Kelurahan ==</option>
				</select>
			</td>
			<td class="standartTdWidth">No Telp</td>
			<td>
				<input class="standartInputWidth" type="text" name="notelp_dakepeg" id="notelp_dakepeg" disabled>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">No HP</td>
			<td>
				<input class="standartInputWidth" type="text" name="nohp_dakepeg" id="nohp_dakepeg" disabled>
			</td>
			<td class="standartTdWidth">No Kontak Alternatif</td>
			<td>
				<input class="standartInputWidth" type="text" name="nolain_dakepeg" id="nolain_dakepeg" disabled>
			</td>
			<td class="standartTdWidth">Email</td>
			<td>
				<input class="standartInputWidth" type="text" name="email_dakepeg" id="email_dakepeg" disabled>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">Dijamin</td>
			<td>
				<input type="radio" name="is_dijamin" id="is_dijamin_1" value="1" checked="checked" /> Ya
  				<input type="radio" name="is_dijamin" id="is_dijamin_0" value="0" /> Tidak
			</td>
			<td class="standartTdWidth">Meninggal</td>
			<td>
				<input type="radio" name="is_meninggal" id="is_meninggal_1" value="1" /> Ya
  				<input type="radio" name="is_meninggal" id="is_meninggal_0" value="0" checked="checked" /> Belum
			</td>
			<td class="standartTdWidth">Keterangan</td>
			<td>
				<textarea name="keterangan_dakepeg" id="keterangan_dakepeg" class="standartInputWidth" disabled></textarea>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">Foto</td>
			<td>
				<input type="file" name="foto_keluarga" id="foto_keluarga" disabled>
			</td>
			<td class="standartTdWidth">KTP</td>
			<td>
				<input type="file" name="file_identitas_dakepeg" id="file_identitas_dakepeg" disabled>
			</td>
			<td class="standartTdWidth">Akta Kelahiran</td>
			<td>
				<input type="file" name="file_akta_kelahiran_dakepeg" id="file_akta_kelahiran_dakepeg" disabled>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">BPJS</td>
			<td>
				<input type="file" name="file_bpjs_dakepeg" id="file_bpjs_dakepeg" disabled>
			</td>
			<td class="standartTdWidth">Akta Nikah</td>
			<td>
				<input type="file" name="file_akta_nikah_dakepeg" id="file_akta_nikah_dakepeg" disabled>
			</td>
			<td class="standartTdWidth">NPWP</td>
			<td>
				<input type="file" name="file_npwp_dakepeg" id="file_npwp_dakepeg" disabled>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">Komorbid</td>
			<td colspan="5">
				<!-- <input type="text" id="peny_komorbid_dakepeg" name="peny_komorbid_dakepeg" style="width: 757px;" disabled > -->
				<?php dropdownPenyakitKomorbid('multiple="multiple" id="peny_komorbid_dakepeg" name="peny_komorbid_dakepeg[]" style="width: 757px;" disabled', TRUE); ?>
				<!-- <select multiple="multiple" type="text" id="peny_komorbid_dakepeg" name="peny_komorbid_dakepeg" style="width: 757px;" disabled>
					
				</select> -->
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">Pernah Vaksin</td>
			<td>
				<input type="radio" name="is_vaksin_dakepeg" id="is_vaksin_dakepeg_1" value="1" /> Pernah
  				<input type="radio" name="is_vaksin_dakepeg" id="is_vaksin_dakepeg_0" value="0" checked="checked" /> Belum
			</td>
			<td class="standartTdWidth">Nama Vaksin Covid</td>
			<td>
				<?php dropdownVaksinCovid('id="vaksin_covid_dakepeg" style="width:160px;" name="vaksin_covid_dakepeg" disabled', TRUE); ?>
			</td>
			<td class="standartTdWidth">Tanggal Vaksin Covid 1</td>
			<td>
			<div id="dateTglVaksinDakepeg1" class="input-append date standartInputWidth">
				<input style="width:82%;" class="input-small input-date" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tgl_vaksin_dakepeg1" name="tgl_vaksin_dakepeg[]"  data-placement="bottom" disabled>
				<span class="add-on">
					<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
				</span>
			</div>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">No RM (jika ada)</td>
			<td><input class="standartInputWidth" type="text" name="no_rm_dakepeg" id="no_rm_dakepeg" disabled></td>
			<td></td>
			<td></td>
			<td class="standartTdWidth">Tanggal Vaksin Covid 2</td>
			<td>
			<div id="dateTglVaksinDakepeg2" class="input-append date standartInputWidth">
				<input style="width:82%;" class="input-small input-date" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tgl_vaksin_dakepeg2" name="tgl_vaksin_dakepeg[]"  data-placement="bottom" disabled>
				<span class="add-on">
					<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
				</span>
			</div>
			</td>
		</tr>
		<tr>
			<td colspan="3"></td>
			<td>
				<div class="btn-group" style="padding-top: 5px;">
					<button type="button" id="btnTambahDakepeg" class="btn btn-primary">Tambah</button>
					<button type="button" id="btnUbahDakepeg" class="btn btn-warning" disabled>Ubah</button>
					<button type="button" id="btnSimpanDakepeg" class="btn btn-success" disabled>Simpan</button>
					<button type="button" id="btnBatalDakepeg" class="btn btn-danger" disabled>Batal</button>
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
