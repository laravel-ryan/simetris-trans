<table class="fixedCol">
        <tr>
                <td>Warga Negara</td>
                <td>
                        <div class="control-group">
                                <label for="rdoWni" class="checkbox inline">
                                        <input type="radio" id="rdoWni" name="isWna" value="0" checked> Indonesia
                                </label>
                                <label for="rdoWna" class="checkbox inline">
                                        <input type="radio" id="rdoWna" name="isWna" value="1"> Asing
                                </label>
                        </div>
                </td>
        </tr>
        <tr>
                <td>Kewarganegaraan</td>    
                <td>
                        <?php showDropdownReferensiNegara('id="selectNegara" name="negara"') ?>
                </td>
        </tr>
        <tr>
                <td>Alamat Sekarang</td>
                <td>
                        <textarea id="txtAlamatSekarang" name="alamatSekarang" class="uppercase" style="resize: none;"></textarea>
                </td>
        </tr>
        <tr>
                <td>RT/RW</td>
                <td>
                        <input type="text" id="inputRt" class="input-small" name="rt"> &nbsp;/&nbsp;
                        <input type="text" id="inputRw" class="input-small" name="rw">
                </td>
        </tr>
        <tr>
                <td>Propinsi</td>
                <td><?php showDropdownReferensiPropinsi('id="selectPropinsi" name="propinsi" required') ?></td>
        </tr>
        <tr>
                <td>Kabupaten/Kotamadya</td>
                <td>
                        <select id="selectKabupaten" name="kabupaten" required>        
                        </select>
                </td>
        </tr>
        <tr>
                <td>Kecamatan</td>
                <td>
                        <select id="selectKecamatan" name="kecamatan" required>        
                        </select>
                </td>
        </tr>
        <tr>
                <td>Kelurahan</td>
                <td>
                        <select id="selectKelurahan" name="kelurahan" required>
                        </select>
                </td>
        </tr>
        <tr>
                <td>Kode Pos</td>
                <td>
                        <input type="text" id="inputKodePos" name="kodePos" class="input-small">
                </td>
        </tr>
        <tr>
                <td>No. Telpon/No. Hp</td>
                <td>
                        <input type="text" id="inputNoTelp" name="noTelp" class="input-small">
                        &nbsp;/&nbsp;
                        <input type="text" id="inputNoHp" name="noHp" class="input-small">
                </td>
        </tr>
        <tr>
                <td>No. Kontak Alternatif</td>
                <td>
                        <input type="text" id="inputNoHp2" name="noHp2">
                </td>
        </tr>
        <tr>
                <td>Alamat Email</td>
                <td>
                        <input type="text" id="inputEmail" name="email">
                </td>
        </tr>
        <tr>
                <td>Email Instansi</td>
                <td>
                        <input type="text" id="inputEmailInstansi" name="emailInstansi">
                        <span id="btnResetEmail"></span>
                </td>
        </tr>
</table>