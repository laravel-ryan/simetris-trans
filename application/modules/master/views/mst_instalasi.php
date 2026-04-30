<style type="text/css">
    fieldset{
        width: inherit;
    }
</style>

<h4>Manajemen Master Unit Instalasi</h4>
<?php
$success = $this->session->flashdata('success');
$error = $this->session->flashdata('error');
if (!empty($success)) {
    ?>
    <div class="alert alert-success">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo $success; ?>
    </div>
    <?php
} if (!empty($error)) {
    ?>
    <div class="alert alert-error">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo $error; ?>
    </div>
    <?php
}
?>
<div class="btn-group">
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('501', 'A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('501', 'E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('501', 'D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" method="post" id="thisForm" enctype='multipart/form-data' action="<?php echo site_url('master/mst_instalasi/save'); ?>">
    <div class="row-fluid">
        <div class="span4">
            <fieldset>
                <div class="control-group">
                    <label class="control-label"  for="inputKode">Kode</label>
                    <div class="controls">
                        <input type="hidden" id="aksi" name="aksi" disabled>
                        <input type="text" class="input-small" id="inputKode" name="kode" placeholder="" disabled required><i class="icon-asterisk"></i>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="parentInstalasi">Parent Instalasi</label>
                    <div class="controls">
                        <?php showDropdownInstalasiExcludeLevel3(); ?>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="inputNama">Instalasi</label>
                    <div class="controls">
                        <input type="text" class="input-medium" id="inputNama" name="nama" placeholder="" disabled required><i class="icon-asterisk"></i>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="labelInstalasi">Label Instalasi</label>
                    <div class="controls">
                        <input type="text" id="labelInstalasi" name="labelInstalasi" placeholder="" disabled required>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="deskripsiInstalasi">Deskripsi Instalasi</label>
                    <div class="controls">
                        <textarea type="text" id="deskripsiInstalasi" name="deskripsiInstalasi" disabled></textarea>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="resetNoKunjungan">Reset No. Kunjungan</label>
                    <div class="controls">
                        <input type="radio" name="resetNoKunjungan" id="kunjunganTahunan" disabled value="tahunan"/>Tahunan
                        <input type="radio" name="resetNoKunjungan" id="kunjunganBulanan" disabled value="bulanan"/>Bulanan
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="resetNoKwitansi">Reset No. Kwitansi</label>
                    <div class="controls">
                        <input type="radio" name="resetNoKwitansi" id="kwitansiTahunan" disabled value="tahunan"/>Tahunan
                        <input type="radio" name="resetNoKwitansi" id="kwitansiBulanan" disabled value="bulanan"/>Bulanan
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="gudangBarangMedis">Gudang Barang Medis</label>
                    <div class="controls">
                        <?php showDropdownGudangBarangMedis(); ?>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="caraBayarRCBKode">Cara Bayar</label>
                    <div class="controls">
                        <?php showDropdownCaraBayarRCBKode(); ?>
                    </div>
                </div>
                <!-- +++ -->
                <div class="control-group" id="radioReservasiNonUmum" >
                    <label class="control-label" for="reservasiNonUmum">Reservasi non Umum</label>
                    <div class="controls">
                        <input type="radio" name="reservasiNonUmum" id="reservasiNonUmumYa" disabled value="1"/>Ya
                        <input type="radio" name="reservasiNonUmum" id="reservasiNonUmumTidak" disabled value="0"/>Tidak
                    </div>
                </div>
                <div class="control-group" id="radioStatusByrOto" >
                    <label class="control-label" for="statusByrOto">Status Bayar Otomatis</label>
                    <div class="controls">
                        <input type="radio" name="statusByrOto" id="statusByrOtoYa" disabled value="1"/>Ya
                        <input type="radio" name="statusByrOto" id="statusByrOtoTidak" disabled value="0"/>Tidak
                    </div>
                </div>
                
                <div class="control-group">
                    <label class="control-label" for="noTelpPelayanan">No Telp Pelayanan</label>
                    <div class="controls">
                        <input type="text" id="noTelpPelayanan" name="noTelpPelayanan" placeholder="" disabled>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="kodeAHS">Kode AHS</label>
                    <div class="controls">
                        <input type="text" id="kodeAHS" name="kodeAHS" placeholder="" require disabled>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="statusCetakSKDP">Status Cetak SKDP</label>
                    <div class="controls">
                        <?php showDropdownStatusCetakSKDP(); ?>   
                    </div>
                </div>
                <div class="control-group" >
                    <label class="control-label" for="statusNoUrutTampil">Status No Urut Tampil</label>
                    <div class="controls">
                        <?php showDropdownStatusNoUrutTampil(); ?>
                    </div>
                </div>
                <div class="control-group" id="radioIsTujuanSisrute" >
                    <label class="control-label" for="isTujuanSisrute">Tujuan SISRUTE</label>
                    <div class="controls">
                        <input type="radio" name="isTujuanSisrute" id="isTujuanSisruteYa" disabled value="1"/>Ya
                        <input type="radio" name="isTujuanSisrute" id="isTujuanSisruteTidak" disabled value="0"/>Tidak
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="ipAntrian">IP ANTRIAN</label>
                    <div class="controls">
                        <input type="text" id="ipAntrian" name="ipAntrian" placeholder="" disabled>
                    </div>
                </div>
            </fieldset>
        </div>
        <div class="span4">				
            
            <div class="control-group">
                <label class="control-label" for="levelInstalasi">Level Instalasi</label>
                <div class="controls">
                    <select name="levelInstalasi" id="levelInstalasi">
                        <option>...</option>
                        <option value="1">Instalasi</option>
                        <option value="2">Sub Instalasi</option>
                        <option value="3">Detail Sub Instalasi</option>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="isAktif">Aktif</label>
                <div class="controls">
                    <input type="radio" name="isAktif" id="isAktif" disabled value="1"/>Ya
                    <input type="radio" name="isAktif" id="isNonAktif" disabled value="0"/>Tidak
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputBackDateRujukan">Back date rujukan </label>
                <div class="controls">
                    <input type="text" class="input-mini" id="inputBackDateRujukan" name="backDateRujukan" maxlength="3" data-rule-number="" disabled> hari
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="maxBackdatePly">Max Backdate Ply</label>
                <div class="controls">
                    <input type="text" id="maxBackdatePly" name="maxBackdatePly" placeholder="" disabled>
                </div>
            </div>
            
            <div class="control-group">
                <label class="control-label" for="noUrutTampil">No Urut Tampil</label>
                <div class="controls">
                    <input type="text" id="noUrutTampil" name="noUrutTampil" placeholder="" disabled>
                </div>
            </div>
            <div class="control-group" id="radioPilihDokter" >
                <label class="control-label" for="pilihDokter">Pilih Dokter</label>
                <div class="controls">
                    <input type="radio" name="pilihDokter" id="pilihDokterYa" disabled value="1" />Ya
                    <input type="radio" name="pilihDokter" id="pilihDokterTidak" disabled value="0"/>Tidak
                </div>
            </div>
            <div class="control-group" id="radioJenisShift" >
                <label class="control-label" for="jenisShift">Jenis Shift</label>
                <div class="controls">
                    <input type="radio" name="jenisShift" id="jenisShiftPagi" disabled value="1"/>Pagi
                    <input type="radio" name="jenisShift" id="jenisShiftSiang" disabled value="2"/>Siang
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="locKode">Loc Kode</label>
                <div class="controls">
                    <textarea name="locKode" id="locKode" disabled></textarea>
                </div>
            </div>
            <div class="control-group" id="radioIsLihatJadwal" >
                <label class="control-label" for="islihatJadwal">Lihat Jadwal</label>
                <div class="controls">
                    <input type="radio" name="islihatJadwal" id="islihatJadwalYa" disabled value="1"/>Ya
                    <input type="radio" name="islihatJadwal" id="islihatJadwalTidak" disabled value="0"/>Tidak
                </div>
            </div>
            <div class="control-group" id="radioIsDokterTampil" >
                <label class="control-label" for="isDokterTampil">DokterTampil</label>
                <div class="controls">
                    <input type="radio" name="isDokterTampil" id="isDokterTampilYa" disabled value="1"/>Ya
                    <input type="radio" name="isDokterTampil" id="isDokterTampilTidak" disabled value="0"/>Tidak
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="maxRegIRJwithRes">Max Regis IRJ with Reservasi</label>
                <div class="controls">
                    <input type="number" min="1" id="maxRegIRJwithRes" name="maxRegIRJwithRes" placeholder="" disabled>
                </div>
            </div>
            <div class="control-group" id="radioIsTampilNoUrutRSV" >
                <label class="control-label" for="isTampilNoUrutRSV">Tampil no Urut RSV</label>
                <div class="controls">
                    <input type="radio" name="isTampilNoUrutRSV" id="isTampilNoUrutRSVYa" disabled value="1"/>Ya
                    <input type="radio" name="isTampilNoUrutRSV" id="isTampilNoUrutRSVTidak" disabled value="0"/>Tidak
                </div>
            </div>
            <div class="control-group" id="radioIsTransTgRujuk" >
                <label class="control-label" for="isTransTgRujuk">Transfer Tag Rujukan</label>
                <div class="controls">
                    <input type="radio" name="isTransTgRujuk" id="isTransTgRujukYa" disabled value="1"/>Ya
                    <input type="radio" name="isTransTgRujuk" id="isTransTgRujukTidak" disabled value="0"/>Tidak
                </div>
            </div>
            <div class="control-group" >
                <label class="control-label" for="statusGantiDokterRSV">Status Ganti Dokter RSV</label>
                <div class="controls">
                    <?php showDropdownStatusGantiDokterRSV(); ?>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="namaEn">Nama Eng</label>
                <div class="controls">
                    <input type="text" id="namaEn" name="namaEn" placeholder="" disabled>
                </div>
            </div>
            <div class="control-group" id="radioIsEMR" >
                <label class="control-label" for="isEMR">is EMR</label>
                <div class="controls">
                    <input type="radio" name="isEMR" id="isEMRYa" disabled value="1"/>Ya
                    <input type="radio" name="isEMR" id="isEMRTidak" disabled value="0"/>Tidak
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="pegawaiMPGkodePJ">Pegawai MPG PJ</label>
                <div class="controls" >
                    <?php showDropdownPegawaiMPGkodePJ('name="pegawaiMPGkodePJ" id="pegawaiMPGkodePJ"'); ?>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="locKodeDef">Loc Kode DEFAULT</label>
                <div class="controls">
                    <textarea name="locKodeDef" id="locKodeDef" disabled></textarea>
                </div>
            </div>
            
        </div>
        <div class="span4">
            <div class="control-group">
                <label class="control-label" for="minsGambar">Gambar</label>
                <div class="controls">
                    <input type="hidden" id="minsGambarHidden" name="minsGambarHidden">
                    <input type="file" name="minsGambar" disabled>
                    <img id="imgMINSGambar" alt="" width="107" height="98">
                </div>
            </div>
            <div class="control-group" id="comboSmf" style="display:none">
                <label class="control-label" for="dropdownSmf">SMF</label>
                <div class="controls" >
                    <?php showDropdownSMF(); ?>
                </div>
            </div>
            <div class="control-group" id="radioBackdateReg" style="display:none">
                <label class="control-label" for="backdateReg">Backdate Registrasi</label>
                <div class="controls">
                    <input type="radio" name="backdateReg" id="backdateRegYa" disabled value="1"/>Ya
                    <input type="radio" name="backdateReg" id="backdateRegTidak" disabled value="0"/>Tidak
                </div>
            </div>
            <div class="control-group" id="radioBackdatePly" style="display:none">
                <label class="control-label" for="backdatePly">Backdate Pelayanan</label>
                <div class="controls">
                    <input type="radio" name="backdatePly" id="backdatePlyYa" disabled value="1"/>Ya
                    <input type="radio" name="backdatePly" id="backdatePlyTidak" disabled value="0"/>Tidak
                </div>
            </div>                
            <div class="control-group" id="radioBackdateByr" style="display:none">
                <label class="control-label" for="backdateByr">Backdate Pembayaran</label>
                <div class="controls">
                    <input type="radio" name="backdateByr" id="backdateByrYa" disabled value="1"/>Menyesuaikan Tanggal Pelayanan
                    <br/><br/>
                    <input type="radio" name="backdateByr" id="backdateByrTidak" disabled value="2"/>Tidak Menyesuaikan
                </div>
            </div>
            <div class="control-group" id="radioValidateByr" style="display:none">
                <label class="control-label" for="validateByr">Validasi Pembayaran</label>
                <div class="controls">
                    <input type="radio" name="validateByr" id="validateByrYa" disabled value="1"/>Ya
                    <br/><br/>
                    <input type="radio" name="validateByr" id="validateByrTidak" disabled value="0"/>Tidak
                </div>
            </div>
            <div class="control-group" id="radioStatusByr" style="display:none">
                <label class="control-label" for="statusByr">Status Pembayaran</label>
                <div class="controls">
                    <input type="radio" name="statusByr" id="statusByrSekali" disabled value="1"/>Sekali
                    <br/><br/>
                    <input type="radio" name="statusByr" id="statusByrBerulang" disabled value="2"/>Berulang
                </div>
            </div>
            <div class="control-group" id="radioStatusBridging" style="display:none">
                <label class="control-label" for="statusBridging">Status Bridging</label>
                <div class="controls">
                    <input type="radio" name="statusBridging" id="statusBridgingYa" disabled value="1"/>Ya
                    <br/><br/>
                    <input type="radio" name="statusBridging" id="statusBridgingTidak" disabled value="0"/>Tidak
                </div>
            </div>
        </div>
    </div>
    <div class="row-fluid">
        <div class="offset2">
            <div class="control-group">
                <div class="controls">
                    <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
                    <button type="reset" class="btn" id="btn-reset" disabled>Reset</button>
                    <button type="button" class="btn btn-danger" id="btn-batal" disabled>Batal</button>
                </div>
            </div>
        </div>
    </div>
</form>

<div class="bs-docs-example">
    <!-- <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button> -->
    <button class="btn btn-default" onclick="reload_table()" id="refresh" class="btn" style="margin-top: -10px;"><i class="glyphicon glyphicon-refresh"></i> Reload</button>

    <!-- tabel data -->
    <table id="table"  class="table table-bordered display" style="cursor: pointer;" cellspacing="0" width="100%">
        <thead>
            <tr>
            <th style="text-align:center" widthwidth="5%">Kode</th>
            <th style="text-align:center" widthwidth="10%">Instalasi</th>
            <th style="text-align:center" widthwidth="10%">Label Instalasi</th>
            <th style="text-align:center" widthwidth="10%">Deskripsi Instalasi</th>
            <th style="text-align:center" widthwidth="5%">Level</th>
            <th style="text-align:center" widthwidth="5%">Reset No. Kunj</th>
            <th style="text-align:center" widthwidth="5%">Reset No. Kwi</th>
            <th style="text-align:center" widthwidth="10%">Nama SMF</th>
            <th style="text-align:center" widthwidth="5%">Bc.date Rujukan</th>
            <th style="text-align:center" widthwidth="5%">Bc.date Reg</th>
            <th style="text-align:center" widthwidth="5%">Bc.date Ply</th>
            <th style="text-align:center" widthwidth="5%">Bc.date Byr</th>
            <th style="text-align:center" widthwidth="5%">Val Byr</th>
            <th style="text-align:center" widthwidth="5%">Sts Byr</th>
            <th style="text-align:center" widthwidth="5%">Sts Bridging</th>
            <th style="text-align:center" widthwidth="5%">Aktif?</th>
            </tr>
        </thead>
        <tbody>
        </tbody>

        <tfoot>
        <tr>
            <th style="text-align:center" widthwidth="5%">Kode</th>
            <th style="text-align:center" widthwidth="10%">Instalasi</th>
            <th style="text-align:center" widthwidth="10%">Label Instalasi</th>
            <th style="text-align:center" widthwidth="10%">Deskripsi Instalasi</th>
            <th style="text-align:center" widthwidth="5%">Level</th>
            <th style="text-align:center" widthwidth="5%">Reset No. Kunj</th>
            <th style="text-align:center" widthwidth="5%">Reset No. Kwi</th>
            <th style="text-align:center" widthwidth="10%">Nama SMF</th>
            <th style="text-align:center" widthwidth="5%">Bc.date Rujukan</th>
            <th style="text-align:center" widthwidth="5%">Bc.date Reg</th>
            <th style="text-align:center" widthwidth="5%">Bc.date Ply</th>
            <th style="text-align:center" widthwidth="5%">Bc.date Byr</th>
            <th style="text-align:center" widthwidth="5%">Val Byr</th>
            <th style="text-align:center" widthwidth="5%">Sts Byr</th>
            <th style="text-align:center" widthwidth="5%">Sts Bridging</th>
            <th style="text-align:center" widthwidth="5%">Aktif?</th>
        </tr>
        </tfoot>
    </table>
</div>


<script type="text/javascript">
    $(document).ready(function() {
        $('#pegawaiMPGkodePJ').select2({ width: $('#pegawaiMPGkodePJ').width() + 5});

        $(document).on("click", "button#btn-tambah", function() {
            $('#pegawaiMPGkodePJ').val(null).trigger('change');
            clearForm('thisForm');
            enableForm('thisForm');

            document.getElementById("radioBackdateReg").style.display = "none";
            document.getElementById("radioBackdatePly").style.display = "none";
            document.getElementById("radioBackdateByr").style.display = "none";
            document.getElementById("radioValidateByr").style.display = "none";
            document.getElementById("radioStatusByr").style.display = "none";
            document.getElementById("radioStatusBridging").style.display = "none";
            $('#inputKode').val('');
            $('#inputNama').val('');
            $('#labelInstalasi').val('');
            $('#deskripsiInstalasi').val('');
            $('#kwitansiTahunan').prop('checked', false);
            $('#kwitansiBulanan').prop('checked', false);
            $('#kunjunganTahunan').prop('checked', false);
            $('#kunjunganBulanan').prop('checked', false);
            $('#isAktif').prop('checked', false);
            $('#isNonAktif').prop('checked', false);
            // remove disabled properties
            
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            $("#inputKode").prop('readonly', true);
            $("#levelInstalasi").prop('disabled', true);
            // set aksi
            $('#aksi').val('create');
        });

        $(document).on("click", "button#btn-ubah", function() {
            if ($('#inputKode').val() == '') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('thisForm');
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);

                // set aksi
                $('#aksi').val('update');
            }
        });

        $(document).on("click", "button#btn-hapus", function() {
            if ($('#inputKode').val() == '') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#inputKode").val();
                var linkFile = $("#minsGambarHidden").val();
                if (confirm('anda yakin ingin menghapus data ini?')) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id: kode, linkFile:linkFile},
                        url: "<?php echo site_url('master/mst_instalasi/del'); ?>",
                        success: function()
                        {
                            reload_table()
                        },error: function (jqXHR, textStatus, errorThrown)
                        {
                            alert('Error delete data, cek data chill');
                        }
                    });
                }
            }
        });

        $(document).on("click", "button#btn-batal", function() {
            clearForm('thisForm');
            disableForm('thisForm');


            $('#inputKode').val('');
            $('#inputNama').val('');
            $('#labelInstalasi').val('');
            $('#deskripsiInstalasi').val('');
            $('#maxRegIRJwithRes').val('');
            $('#pegawaiMPGkodePJ').val(null).trigger('change');

            
            // $('#kwitansiTahunan').prop('checked', false);
            // $('#kwitansiBulanan').prop('checked', false);
            // $('#kunjunganTahunan').prop('checked', false);
            // $('#kunjunganBulanan').prop('checked', false);
            // $('#isAktif').prop('checked', false);
            // $('#isNonAktif').prop('checked', false);
            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);
        });


        $('#table tbody').on('click', 'tr', function () {
            $('#pegawaiMPGkodePJ').val(null).trigger('change');

            var id = table.row( this ).data();
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_instalasi/get_form_values'); ?>",
                data: {id: id[0]},
                dataType: 'json',
                success: function(str) {
                    console.log(str);
                    $('#inputKode').val(id[0]);
                    $('#inputNama').val(str['nama']);
                    $('#labelInstalasi').val(str['labelInstalasi']);
                    $('#deskripsiInstalasi').val(str['deskripsiInstalasi']);

                    // parent instalasi
                    if (str['instalasi'] != '0') {
                        $('#instalasi').val(str['instalasi']);
                    } else {
                        $('#instalasi').val('..');
                    }
                    $('#levelInstalasi').val(str['levelInstalasi']);


                    // reset no kunjungan
                    if (str.resetNoKunjungan == 'tahunan' || str.resetNoKunjungan == 'TAHUNAN') {
                        $('#kunjunganBulanan').prop('checked', false);
                        $('#kunjunganTahunan').prop('checked', true);
                    }
                    if (str.resetNoKunjungan == 'bulanan' || str.resetNoKunjungan == 'BULANAN') {
                        $('#kunjunganBulanan').prop('checked', true);
                        $('#kunjunganTahunan').prop('checked', false);
                    }
                    // reset kwitansi
                    if (str['resetNoKwitansi'] == 'tahunan' || str['resetNoKwitansi'] == 'TAHUNAN') {
                        $('#kwitansiTahunan').prop('checked', true);
                        $('#kwitansiBulanan').prop('checked', false);
                    }
                    if (str['resetNoKwitansi'] == 'bulanan' || str['resetNoKwitansi'] == 'BULANAN') {
                        $('#kwitansiBulanan').prop('checked', true);
                        $('#kwitansiTahunan').prop('checked', false);
                    }

                    // isaktif
                    if (str.isaktif == 1) {
                        $('#isAktif').prop('checked', true);
                        $('#isNonAktif').prop('checked', false);
                    }
                    if (str.isaktif == 0) {
                        $('#isNonAktif').prop('checked', true);
                        $('#isAktif').prop('checked', false);
                    }
                    $('#inputBackDateRujukan').val(str['backDateRujukan']);
                    if (str.levelInstalasi != '3') {
                        document.getElementById("comboSmf").style.display = "none";
                        document.getElementById("radioBackdateReg").style.display = "none";
                        document.getElementById("radioBackdatePly").style.display = "none";
                        document.getElementById("radioBackdateByr").style.display = "none";
                        document.getElementById("radioValidateByr").style.display = "none";
                        document.getElementById("radioStatusByr").style.display = "none";
                        document.getElementById("radioStatusBridging").style.display = "none";
                    } else {
                        document.getElementById("comboSmf").style.display = "block";
                        $('#inputsmf').val(str['smfInstalasi']);
                        document.getElementById("radioBackdateReg").style.display = "block";
                        document.getElementById("radioBackdatePly").style.display = "block";
                        document.getElementById("radioBackdateByr").style.display = "block";
                        document.getElementById("radioValidateByr").style.display = "block";
                        document.getElementById("radioStatusByr").style.display = "block";
                        document.getElementById("radioStatusBridging").style.display = "block";
                        // Backdate Registrasi
                        if (str.backdateReg == 1) {
                            $('#backdateRegYa').prop('checked', true);
                            $('#backdateRegTidak').prop('checked', false);
                        }
                        if (str.backdateReg == 0) {
                            $('#backdateRegTidak').prop('checked', true);
                            $('#backdateRegYa').prop('checked', false);
                        }
                        // Backdate Pelayanan
                        if (str.backdatePly == 1) {
                            $('#backdatePlyYa').prop('checked', true);
                            $('#backdatePlyTidak').prop('checked', false);
                        }
                        if (str.backdatePly == 0) {
                            $('#backdatePlyTidak').prop('checked', true);
                            $('#backdatePlyYa').prop('checked', false);
                        }
                        // Backdate Pembayaran
                        if (str.backdateByr == 1) {
                            $('#backdateByrYa').prop('checked', true);
                            $('#backdateByrTidak').prop('checked', false);
                        }
                        if (str.backdateByr == 2) {
                            $('#backdateByrTidak').prop('checked', true);
                            $('#backdateByrYa').prop('checked', false);
                        }
                        // Validasi Pembayaran saat registrasi
                        if (str.validateByr == 1) {
                            $('#validateByrYa').prop('checked', true);
                            $('#validateByrTidak').prop('checked', false);
                        }
                        if (str.validateByr == 0) {
                            $('#validateByrTidak').prop('checked', true);
                            $('#validateByrYa').prop('checked', false);
                        }
                        // Status Pembayaran
                        if (str.statusByr == 1) {
                            $('#statusByrSekali').prop('checked', true);
                            $('#statusByrBerulang').prop('checked', false);
                        }
                        if (str.statusByr == 2) {
                            $('#statusByrBerulang').prop('checked', true);
                            $('#statusByrSekali').prop('checked', false);
                        }
                        // status bridging saat registrasi
                        if (str.statusBridging == 1) {
                            $('#statusBridgingYa').prop('checked', true);
                            $('#statusBridgingTidak').prop('checked', false);
                        }
                        if (str.statusBridging == 0) {
                            $('#statusBridgingTidak').prop('checked', true);
                            $('#statusBridgingYa').prop('checked', false);
                        }
                    }

                    //tambah
                    $('#gudangBarangMedis').val(str['gudangBarangMedis']);
                    $('#caraBayarRCBKode').val(str['caraBayarRCBKode']);
                    // Reservasi non Umum
                    if (str.reservasiNonUmum == 1) {
                        $('#reservasiNonUmumYa').prop('checked', true);
                        $('#reservasiNonUmumTidak').prop('checked', false);
                    }
                    if (str.reservasiNonUmum == 0) {
                        $('#reservasiNonUmumTidak').prop('checked', true);
                        $('#reservasiNonUmumYa').prop('checked', false);
                    }
                    // Status Bayar Otomatis
                    if (str.statusByrOto == 1) {
                        $('#statusByrOtoYa').prop('checked', true);
                        $('#statusByrOtoTidak').prop('checked', false);
                    }
                    if (str.statusByrOto == 0) {
                        $('#statusByrOtoTidak').prop('checked', true);
                        $('#statusByrOtoYa').prop('checked', false);
                    }
                    //images
                    // $('#minsGambar').val(str['minsGambar']);
                    if(str['minsGambar'] == null || str['minsGambar'] == ''){
                        $("#imgMINSGambar").attr("src", "");
                    }else{
                        $("#imgMINSGambar").attr("src", "<?php echo base_url(); ?>"+ str['minsGambar']);
                    }
                    $('#minsGambarHidden').val(str['minsGambar']);
                    $('#noTelpPelayanan').val(str['noTelpPelayanan']);
                    $('#kodeAHS').val(str['kodeAHS']);
                    $('#statusCetakSKDP').val(str['statusCetakSKDP']);
                    $('#statusNoUrutTampil').val(str['statusNoUrutTampil']);
                    // Tujuan SISRUTE
                    if (str.isTujuanSisrute == 1) {
                        $('#isTujuanSisruteYa').prop('checked', true);
                        $('#isTujuanSisruteTidak').prop('checked', false);
                    }
                    if (str.isTujuanSisrute == 0) {
                        $('#isTujuanSisruteTidak').prop('checked', true);
                        $('#isTujuanSisruteYa').prop('checked', false);
                    }
                    $('#ipAntrian').val(str['ipAntrian']);
                    $('#maxBackdatePly').val(str['maxBackdatePly']);
                    $('#noUrutTampil').val(str['noUrutTampil']);
                        // Pilih Dokter
                        if (str.pilihDokter == 1) {
                        $('#pilihDokterYa').prop('checked', true);
                        $('#pilihDokterTidak').prop('checked', false);
                    }
                    if (str.pilihDokter == 0) {
                        $('#pilihDokterTidak').prop('checked', true);
                        $('#pilihDokterYa').prop('checked', false);
                    }
                        // Jenis Shift
                        if (str.jenisShift == 1) {
                        $('#jenisShiftPagi').prop('checked', true);
                        $('#jenisShiftSiang').prop('checked', false);
                    }
                    if (str.jenisShift == 0) {
                        $('#jenisShiftSiang').prop('checked', true);
                        $('#jenisShiftPagi').prop('checked', false);
                    }
                    $('#locKode').val(str['locKode']);
                    // Lihat Jadwal
                    if (str.islihatJadwal == 1) {
                        $('#islihatJadwalYa').prop('checked', true);
                        $('#islihatJadwalTidak').prop('checked', false);
                    }
                    if (str.islihatJadwal == 0) {
                        $('#islihatJadwalTidak').prop('checked', true);
                        $('#islihatJadwalYa').prop('checked', false);
                    }
                    // Lihat Jadwal
                    if (str.isDokterTampil == 1) {
                        $('#isDokterTampilYa').prop('checked', true);
                        $('#isDokterTampilTidak').prop('checked', false);
                    }
                    if (str.isDokterTampil == 0) {
                        $('#isDokterTampilTidak').prop('checked', true);
                        $('#isDokterTampilYa').prop('checked', false);
                    }
                    $('#maxRegIRJwithRes').val(str['maxRegIRJwithRes']);
                        //Tampil no Urut RSV
                        if (str.isTampilNoUrutRSV == 1) {
                        $('#isTampilNoUrutRSVYa').prop('checked', true);
                        $('#isTampilNoUrutRSVTidak').prop('checked', false);
                    }
                    if (str.isTampilNoUrutRSV == 0) {
                        $('#isTampilNoUrutRSVTidak').prop('checked', true);
                        $('#isTampilNoUrutRSVYa').prop('checked', false);
                    }
                    //Transfer Tag Rujukan
                    if (str.isTransTgRujuk == 1) {
                        $('#isTransTgRujukYa').prop('checked', true);
                        $('#isTransTgRujukTidak').prop('checked', false);
                    }
                    if (str.isTransTgRujuk == 0) {
                        $('#isTransTgRujukTidak').prop('checked', true);
                        $('#isTransTgRujukYa').prop('checked', false);
                    }
                    $('#statusGantiDokterRSV').val(str['statusGantiDokterRSV']);
                    $('#namaEn').val(str['namaEn']);
                    //Transfer Tag Rujukan
                    if (str.isEMR == 1) {
                        $('#isEMRYa').prop('checked', true);
                        $('#isEMRTidak').prop('checked', false);
                    }
                    if (str.isEMR == 0) {
                        $('#isEMRTidak').prop('checked', true);
                        $('#isEMRYa').prop('checked', false);
                    }
                    $('#pegawaiMPGkodePJ').val(str['pegawaiMPGkodePJ']);
                    $("#pegawaiMPGkodePJ").select2("val", str['pegawaiMPGkodePJ']);
                    $('#locKodeDef').val(str['locKodeDef']);
                    disableForm('thisForm');
                    $("#btn-submit").prop('disabled', true);
                    $("#btn-reset").prop('disabled', true);
                    $("#btn-batal").prop('disabled', true);
                }
            });
        });


        $(document).on('change', '#instalasi', function() {
            var key = $('#instalasi').val();
            $.ajax({
                url: "<?php echo site_url('master/mst_instalasi/getLevel') ?>",
                type: 'post',
                data: {key: key},
                success: function(html) {
                    var next_level = parseInt(html) + 1;
                    $("#levelInstalasi").val(next_level);
                    if (next_level == 3)
                    {
                        document.getElementById("comboSmf").style.display = "block";
                        document.getElementById("radioBackdateReg").style.display = "block";
                        document.getElementById("radioBackdatePly").style.display = "block";
                        document.getElementById("radioBackdateByr").style.display = "block";
                        document.getElementById("radioValidateByr").style.display = "block";
                        document.getElementById("radioStatusByr").style.display = "block";
                        document.getElementById("radioStatusBridging").style.display = "block";
                    } else
                    {
                        document.getElementById("comboSmf").style.display = "none";
                        document.getElementById("radioBackdateReg").style.display = "none";
                        document.getElementById("radioBackdatePly").style.display = "none";
                        document.getElementById("radioBackdateByr").style.display = "none";
                        document.getElementById("radioValidateByr").style.display = "none";
                        document.getElementById("radioStatusByr").style.display = "none";
                        document.getElementById("radioStatusBridging").style.display = "none";
                    }
                    var level = $('#levelInstalasi').val();
                    $.ajax({
                        url: "<?php echo site_url('master/mst_instalasi/getKodeUnitInstalasi') ?>",
                        type: 'post',
                        data: {key: key, level: level},
                        success: function(html) {
                            $("#inputKode").val(html);
                        }
                    });
                }
            });
        })

        $(document).on('click', '#refresh', function() {
            window.location.href = "<?php echo site_url('master/mst_instalasi'); ?>";
        });
    });
</script>



<script type="text/javascript">
    function disableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        var textareas = group.getElementsByTagName("textarea");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = true;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = true;
        }
        for (var i = 0; i < textareas.length; i++) {
            textareas[i].disabled = true;
        }
    }

    function enableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        var textareas = group.getElementsByTagName("textarea");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = false;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = false;
        }
        for (var i = 0; i < textareas.length; i++) {
            textareas[i].disabled = false;
        }
    }

    function clearForm(id) {
        $("input:radio").removeAttr("checked");
        var group = document.getElementById(id);
        var inputs = group.querySelectorAll("input[type=text]");
        var selects = group.getElementsByTagName("select");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].value = '';
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].value = '';
        }
    }

    window.onload = disableForm('thisForm');
</script>



<!-- start tabel data -->
<script type="text/javascript">
    var table;

    $(document).ready(function() {
        //datatables
        table = $('#table').DataTable({ 

            "processing": true, //Feature control the processing indicator.
            "serverSide": true, //Feature control DataTables' server-side processing mode.
            "order": [], //Initial no order.

            // Load data for the table's content from an Ajax source
            "ajax": {
                "url": "<?php echo site_url('master/mst_instalasi/ajax_list')?>",
                "type": "POST"
            },

            //Set column definition initialisation properties.
            "columnDefs": [
            { 
                "targets": [ -1 ], //last column
                "orderable": false, //set not orderable
            },
            ],

        });


    });

    function reload_table()
    {
        table.ajax.reload(null,false); //reload datatable ajax 
    }


</script>