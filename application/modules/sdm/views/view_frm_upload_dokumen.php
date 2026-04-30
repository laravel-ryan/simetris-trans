
	<form id="frmUploadDokumen">
		<table>
			<input type="hidden" id="hiddenIdUploadDokumen" name="hiddenIdUploadDokumen" value="">
			<tr>
				<td class="standartTdWidth">Jenis File</td>
				<td>
					<?php dropdownJenisFileUploadDokumen('id="selectJenisFileUploadDokumen" name="JenisFileUploadDokumen" style="width: 160px;" required disabled') ?>
				</td>
				<td class="standartTdWidth">File</td>
				<td>
					<input type="file" id="inputFileUploadDokumen" class="standartInputWidth" name="FileUploadDokumen" disabled>
				</td>
			</tr>
			<tr>
				<td class="standartTdWidth">Keterangan</td>
				<td>
					<textarea id="KeteranganFileUploadDokumen" name="KeteranganFileUploadDokumen" style="width: 151px;" disabled></textarea>
				</td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td colspan="3"></td>
				<td>
					<div class="btn-group" style="padding-top: 5px;">
						<button type="button" id="btnTambahUploadDokumen" class="btn btn-primary">Tambah</button>
						<button type="button" id="btnUbahUploadDokumen" class="btn btn-warning" disabled>Ubah</button>
						<button type="button" id="btnSimpanUploadDokumen" class="btn btn-success" disabled>Simpan</button>
						<button type="button" id="btnBatalUploadDokumen" class="btn btn-danger" disabled>Batal</button>
					</div>
				</td>
			</tr>                        
		</table>
	</form>