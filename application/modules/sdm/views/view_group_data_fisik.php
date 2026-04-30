<table class="fixedCol">
        <tr>
                <td>Tinggi Badan</td>
                <td>
                        <input type="text" id="inputTinggiBadan" name="tinggiBadan">&nbsp;Cm
                </td>
        </tr>
        <tr>
                <td>Berat Badan</td>
                <td>
                        <input type="text" id="inputBeratBadan" name="beratBadan">&nbsp;Kg
                </td>
        </tr>
        <tr>
                <td>Bentuk Rambut</td>    
                <td>
                        <?php dropdownBentukRambut('id="selectBentukRambut" name="bentukRambut"') ?>
                </td>
        </tr>
        <tr>
                <td>Bentuk Muka</td>    
                <td>
                        <?php dropdownBentukMuka('id="selectBentukMuka" name="bentukMuka"') ?>
                </td>
        </tr>
        <tr>
                <td>Warna Kulit</td>    
                <td>
                        <?php dropdownWarnaKulit('id="selectWarnaKulit" name="warnaKulit"') ?>
                </td>
        </tr>
        <tr>
                <td>Ciri-ciri Khusus</td>
                <td>
                        <input type="text" id="inputCiriKhusus" name="ciriKhusus" class="uppercase">
                </td>
        </tr>
        <tr>
                <td>Cacat Tubuh</td>
                <td>
                        <input type="text" id="inputCacatTubuh" name="cacatTubuh" class="uppercase">
                </td>
        </tr>
        <tr>
                <td>Keterangan</td>
                <td>
                        <textarea id="txtKeterangan" name="keterangan" class="uppercase" rows="5" style="resize: none;"></textarea>
                </td>
        </tr>
        <tr>
                <td>Petugas Input</td>
                <td>
                        <input type="text" id="inputPetugas" name="petugas" readonly value="<?php echo strtoupper($username); ?>">
                </td>
        </tr>
</table>