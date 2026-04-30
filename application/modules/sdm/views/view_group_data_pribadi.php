<table class="fixedCol">
        <tr>
                <td>Nama Lengkap</td>
                <td>
                        <input type="text" id="inputNamaLengkap" name="namaLengkap" class="uppercase">
                </td>
        </tr>
        <tr>
                <td>Nama Panggilan</td>
                <td>
                        <input type="text" id="inputNamaPanggilan" name="namaPanggilan" class="uppercase input-small">
                        &nbsp;Inisial&nbsp;
                        <input type="text" id="inputInisial" name="inisial" class="uppercase input-small">
                </td>
        </tr>
        <tr>
                <td>Gelar Depan/Belakang</td>
                <td>
                        <input type="text" id="inputGelarDepan" class="input-small" name="gelarDepan">&nbsp;/&nbsp; 
                        <input type="text" id="inputGelarBelakang" class="input-small" name="gelarBelakang">
                </td>
        </tr>
        <tr>
                <td>Tempat Lahir</td>
                <td>
                        <input type="text" id="inputTempatLahir" class="uppercase" name="tempatLahir">
                </td>
        </tr>
        <tr>
                <td>Tanggal Lahir</td>
                <td>
                        <div id="dateTanggalLahir" class="input-append date" style="margin-top: 0px">
                                <input type="text" id="inputTanggalLahir" class="input-small date-masked" name="tanggalLahir">
                                <span class="add-on" style="margin-top: 0px">
                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                        </div>
                        &nbsp; Umur &nbsp;
                        <input type="text" id="inputUmur" name="umur" style="width: 30%" readonly>
                </td>
        </tr>
        <tr>
                <td>Jenis Kelamin</td>
                <td>
                        <div class="control-group">
                                <label for="rdoGenderL" class="checkbox inline">
                                        <input type="radio" id="rdoGenderL" name="jenisKelamin" value="L" checked> Laki-laki
                                </label>
                                <label for="rdoGenderP" class="checkbox inline">
                                        <input type="radio" id="rdoGenderP" name="jenisKelamin" value="P"> Perempuan
                                </label>
                        </div>
                </td>
        </tr>
        <tr>
                <td>Agama</td>
                <td>
                        <?php showDropdownAgama('id="selectAgama" name="agama"') ?>
                </td>
        </tr>
        <tr>
                <td>Golongan Darah</td>
                <td>
                        <?php showDropdownGolongandarah('id="selectGolonganDarah" name="golonganDarah"') ?>
                </td>
        </tr>
        <tr>
                <td>Status Perkawinan</td>
                <td>
                        <?php showDropdownStatusPerkawinan('id="selectStatusPerkawinan" name="statusPerkawinan"') ?>
                </td>
        </tr>
        <tr>
                <td>No RM</td>
                <td>
                       <input type="text" id="noRmDIP" class="uppercase" name="noRmDIP">
                </td>
        </tr>
        <tr>
                <td>Hobi</td>
                <td>
                        <textarea id="txtHobi" name="hobi" class="uppercase" style="resize: none" rows="5"></textarea>
                </td>
        </tr>
</table>