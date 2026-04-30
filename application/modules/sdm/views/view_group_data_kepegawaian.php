<table class="fixedCol">
        <tr>
                <td>Status Meninggal:</td>
                <td style="width: 453px;">
                        <div class="control-group">
                                <label class="checkbox inline">
                                        <input type="radio" id="inputStatusMeninggalFalse" name="isMeninggal" value="0" checked>&nbsp;Belum
                                </label>                                                          
                                <label class="checkbox inline">
                                        <input type="radio" id="inputStatusMeninggalTrue" name="isMeninggal" value="1">&nbsp;Sudah Meninggal
                                </label>
                        </div>
                </td>
        </tr>
        <tr>
                <td>Kode Pegawai</td>
                <td>
                        <input type="text" id="infoKodePegawai" name="infoKodePegawai" style="float: left;" readonly>
                </td>
        </tr>
        <tr>
                <td>NIP</td>
                <td>
                        <input type="text" id="inputNip" name="nip" maxlength="18" style="float: left;" required>
                        <span id="spinnerInputNip" class="small-spinner" style="float: left; width: 30px; display: none;"></span>
                        <span id="errorInputNip" style="color: red"></span>
                </td>
        </tr>
        <tr>
                <td>No. Hand Key</td>
                <td>
                        <input type="text" id="inputHandKey" name="handKey" class="input-medium" maxlength="18" required>
                        <button type="button" id="btnUbahHandKey" class="btn" style="display: none;">Ubah Pin</button>
                </td>
        </tr>
        <tr>
                <td>Kelompok Jenis Tenaga</td>
                <td>
                        <div class="control-group">
                                <label class="checkbox inline">
                                        <input type="radio" id="rdoKesehatan" name="jenisTenaga" value="1" checked> Kesehatan
                                </label>
                                <label class="checkbox inline">
                                        <input type="radio" id="rdoNonKesehatan" name="jenisTenaga" value="2"> Non Kesehatan
                                </label>
                        </div>
                </td>
        </tr>
        <tr>
                <td>KSM</td>
                <td>
                        <?php dropdownAllSmf('id="selectSmfPegawai" name="smfPegawai"'); ?>
                </td>
        </tr>
        <tr>
                <td>Sub KSM</td>
                <td>
					<select id="selectSubSmfPegawai" name="subSmfPegawai">
						<option value="">...</option>	
					</select>
                </td>
        </tr>
        <tr>
                <td>Status Kepegawaian</td>
                <td>
                        <?php dropdownStatusPegawai('id="selectStatusPegawai" name="statusPegawai"'); ?>
                </td>
        </tr>
        <tr>
                <td>Jenis Fasilitas Pegawai</td>
                <td>
                        <?php dropdownJenisFasilitasPegawai('id="selectJenisFasilitasPegawai" name="jenisFasilitasPegawai"'); ?>
                </td>
        </tr>
        <tr>
                <td>No. KTP</td>
                <td>
                        <input type="text" id="inputNoKtp" name="noKtp">
                </td>
        </tr>
        <tr>
                <td>No. Asuransi Kesehatan</td>
                <td>
                        <input type="text" id="inputNoAsuransiKesehatan" name="noAsuransiKesehatan">
                </td>
        </tr>
        <tr>
                <td>No. NPWP</td>
                <td>
                        <input type="text" id="inputNoNpwp" name="noNpwp">
                </td>
        </tr>
        <tr>
                <td>File Pemberkasan</td>
                <td>
                        <input type="file" id="filePemberkasan" name="filePemberkasan">
                </td>
        </tr>
        <tr>
                <td>Lihat Pemberkasan</td>
                <td>
                        <button class="btn btn-info" data-lihatPemberkasan="" id="lihatPemberkasan">Lihat Berkas</button>
                </td>
        </tr>
</table>