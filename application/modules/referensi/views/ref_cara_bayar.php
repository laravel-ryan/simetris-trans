<style>
    #inputLabel {
        width: 120px;
    }

    #controlLabel {
        margin-left: 160px;
    }

    #iconRequired {
        padding-left: 0;
        font-size: 10px;
    }
</style>

<h4>Tambah/Ubah Cara Bayar</h4>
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
}
if (!empty($error)) {
?>
    <div class="alert alert-error">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo $error; ?>
    </div>
<?php
}
?>
<div class="btn-group">
    <button class="btn btn-primary" type="button" id="btn-tambah"><i class="icon-plus" <?php echo checkPriviledge('314', 'A'); ?>></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah"><i class="icon-edit" <?php echo checkPriviledge('314', 'E'); ?>></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus"><i class="icon-trash" <?php echo checkPriviledge('314', 'D'); ?>></i> Hapus</button>
</div>

<form class="well form-horizontal" name="produk" method="post" id="formCaraBayar" action="<?php echo site_url('referensi/ref_cara_bayar/save'); ?>">
    <div class="row-fluid">
        <div class="span4">
            <div class="control-group">
                <label class="control-label" id="inputLabel">Kode</label>
                <div class="controls" id="controlLabel">
                    <input type="hidden" id="aksi" name="aksi" disabled>
                    <input type="hidden" id="inputKode2" name="kode2">
                    <input type="text" id="inputKode" name="kode" placeholder="" size="10" disabled required>
                    <i class="fa fa-asterisk" id="iconRequired"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputNama" id="inputLabel">Cara Bayar</label>
                <div class="controls" id="controlLabel">
                    <input type="text" id="inputCaraBayar" name="carabayar" placeholder="" disabled required>
                    <i class="fa fa-asterisk" id="iconRequired"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputNama" id="inputLabel">Group</label>
                <div class="controls" id="controlLabel">
                    <select name="groupcarabayar" id="inputGroupCaraBayar">
                        <option value="0" selected>...</option>
                        <option value="1">Umum</option>
                        <option value="2">Fasilitas</option>
                        <option value="3">Jaminan</option>
                    </select>
                    <i class="fa fa-asterisk" id="iconRequired"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputNama" id="inputLabel">Parent</label>
                <div class="controls" id="controlLabel">
                    <select name="dropdowncarabayar" id="inputDropdownCaraBayar">

                    </select>
                    <input type="hidden" id="inputIdLevel" name="idLevel">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputNama" id="inputLabel">Level</label>
                <div class="controls" id="controlLabel">
                    <select name="levelcarabayar" id="inputLevelCaraBayar">
                        <option value="0" selected>...</option>
                        <option value="1">Cara Bayar</option>
                        <option value="2">Jenis Cara Bayar</option>
                        <option value="3">Paket Jaminan</option>
                    </select>
                    <i class="fa fa-asterisk" id="iconRequired"></i>
                </div>
            </div>
            <div class="control-group" id="ComboTglAwal">
                <label class="control-label" id="inputLabel">Tanggal Awal</label>
                <div class="controls" id="controlLabel">
                    <input type="date" id="inputTglAwal" name="tglawal" placeholder="" disabled />
                    <i class="fa fa-asterisk" id="iconRequired"></i>
                </div>
            </div>
            <div class="control-group" id="ComboTglAkhir">
                <label class="control-label" id="inputLabel">Tanggal Akhir</label>
                <div class="controls" id="controlLabel">
                    <input type="date" id="inputTglAkhir" name="tglakhir" placeholder="" disabled />
                    <i class="fa fa-asterisk" id="iconRequired"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="isAktif" id="inputLabel">Aktif</label>
                <div class="controls" id="controlLabel" style="padding-top: 5px;">
                    <input type="checkbox" name="aktif" id="inputAktif" style="padding-top: 5px" disabled>
                </div>
            </div>
        </div>
        <div class="span4">
            <div class="control-group" id="ComboJmnDiakui" style="display: none">
                <label class="control-label" for="inputNama" id="inputLabel">Status Jaminan Diakui</label>
                <div class="controls" id="controlLabel">
                    <select name="jmndiakui" id="inputJmnDiakui">
                        <option value="0" selected>...</option>
                        <option value="1">Dari tanggal registrasi</option>
                        <option value="2">Dari tanggal pelayanan</option>
                    </select>
                    <i class="fa fa-asterisk" id="iconRequired"></i>
                </div>
            </div>
            <div class="control-group" id="ComboJmnHitung" style="display: none">
                <label class="control-label" for="inputNama" id="inputLabel">Status Hitung Jaminan</label>
                <div class="controls" id="controlLabel">
                    <select name="jmnhitung" id="inputJmnHitung">
                        <option value="0" selected>...</option>
                        <option value="1">Dari Total Tagihan</option>
                        <option value="2">Dari Selisih Tagihan</option>
                    </select>
                    <i class="fa fa-asterisk" id="iconRequired"></i>
                </div>
            </div>
            <div class="control-group" id="ComboTipeJam" style="display: none">
                <label class="control-label" for="inputNama" id="inputLabel">Tipe Jaminan</label>
                <div class="controls" id="controlLabel">
                    <select name="jmntipe" id="inputJmnTipe">
                        <option value="0" selected> Tidak Dijamin</option>
                        <option value="1">Paket BPJS</option>
                        <option value="2">Paket RS</option>
                        <option value="3">Maksimal Jaminan</option>
                    </select>
                    <i class="fa fa-asterisk" id="iconRequired"></i>
                </div>
            </div>
            <div class="control-group" id="ComboJenisResv" style="display: none">
                <label class="control-label" for="inputNama" id="inputLabel">Jenis Reservasi</label>
                <div class="controls" id="controlLabel">
                    <select name="jenisresv" id="inputJenisResv">
                        <option value="" selected>...</option>
                        <option value="1">Online</option>
                        <option value="2">Onsite</option>
                        <option value="A">All</option>
                    </select>
                </div>
            </div>
            <div class="control-group" id="ComboStatusRm" style="display: none">
                <label class="control-label" for="inputNama" id="inputLabel">Status RM</label>
                <div class="controls" id="controlLabel">
                    <select name="statusrm" id="inputStatusRm">
                        <?php
                        echo '<option value="">...</option>';
                        foreach ($statusrm as $row) {
                            if ($row->RSR_ISAKTIF == '1') {
                                echo '<option value="' . $row->RSR_KODE . '">' . $row->RSR_NAMA . '</option>';
                            } else {
                                echo '<option value="' . $row->RSR_AKTIF . '" disabled="disabled">' . $row->RSR_NAMA . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
            </div>
            <div class="control-group" id="ComboJenisPenjamin" style="display: none">
                <label class="control-label" for="inputNama" id="inputLabel">Jenis Penjamin</label>
                <div class="controls" id="controlLabel">
                    <select name="jenispenjamin" id="inputJenisPenjamin">
                        <option value="" selected>...</option>
                        <option value="peserta">Peserta</option>
                        <option value="pemberi_kerja">Pemberi Kerja</option>
                        <option value="asuransi_tambahan">Asuransi Tambahan</option>
                    </select>
                </div>
            </div>
            <div class="control-group" id="ComboPenjamin" style="display: none">
                <label class="control-label" for="inputNama" id="inputLabel">Penjamin</label>
                <div class="controls" id="controlLabel" style="padding-top: 5px;">
                    <input type="radio" name="penjamin" id="penjamin1" value="1" checked="checked" /> <label style="display:inline" for="penjamin1"> Perusahaan </label>
                    <input type="radio" name="penjamin" id="penjamin2" value="2" /> <label style="display:inline" for="penjamin2">Asuransi</label>
                </div>
            </div>
            <div class="control-group" id="ComboTransferBayi" style="display: none">
                <label class="control-label" for="inputNama" id="inputLabel">Transfer Bayi</label>
                <div class="controls" id="controlLabel" style="padding-top: 5px;">
                    <input type="radio" name="transferbayi" id="transferbayi1" value="1" /> Ya
                    <input type="radio" name="transferbayi" id="transferbayi0" value="0" checked="checked" /> Tidak
                </div>
            </div>
        </div>
        <div class="span4">
            <div class="control-group" id="ComboJenisBayar" style="display: none">
                <label class="control-label" for="inputNama" id="inputLabel">Jenis Pembayaran</label>
                <div class="controls" id="controlLabel">
                    <select name="jenisbayar" id="inputJenisBayar">
                        <option value="" selected>...</option>
                        <option value="1">Bayar di depan</option>
                        <option value="2">Bayar di belakang</option>
                    </select>
                </div>
            </div>
            <div class="control-group" id="ComboAllowTitip" style="display: none">
                <label class="control-label" for="inputAllowTitip" id="inputLabel">Boleh Titip?</label>
                <div class="controls" id="controlLabel">
                    <select name="allowtitip" id="inputAllowTitip">
                        <option value="" selected>...</option>
                        <option value="1">Boleh</option>
                        <option value="0">Tidak Boleh</option>
                    </select>
                </div>
            </div>
            <div class="control-group" id="ComboMaxTitip" style="display: none">
                <label class="control-label" id="inputLabel">Maksimal Titip</label>
                <div class="controls" id="controlLabel">
                    <input type="number" id="inputMaxTitip" name="maxtitip" placeholder="" disabled />
                </div>
            </div>
            <div class="control-group" id="ComboKodeMapping" style="display: none">
                <label class="control-label" id="inputLabel">Kode Mapping</label>
                <div class="controls" id="controlLabel">
                    <input type="text" id="inputKodeMapping" name="kodemapping" placeholder="" disabled />
                </div>
            </div>
            <div class="control-group" id="ComboNamaEn" style="display: none">
                <label class="control-label" id="inputLabel">Nama English</label>
                <div class="controls" id="controlLabel">
                    <input type="text" id="inputNamaEn" name="namaen" placeholder="" disabled />
                </div>
            </div>
            <div class="control-group" id="ComboNomorUrut" style="display: none">
                <label class="control-label" id="inputLabel">Nomor Urut</label>
                <div class="controls" id="controlLabel">
                    <input type="number" id="inputNomorUrut" name="nomorurut" placeholder="" disabled />
                </div>
            </div>
            <div class="control-group" id="ComboIsGabungTag" style="display: none">
                <label class="control-label" for="gabungTag" id="inputLabel">Gabung Tag</label>
                <div class="controls" id="controlLabel" style="padding-top: 5px;">
                    <input type="checkbox" name="gabungtag" id="inputGabungTag" style="padding-top: 5px" disabled />
                </div>
            </div>
            <div class="control-group" id="ComboAllowReservasi" style="display: none">
                <label class="control-label" for="inputAllowReservasi" id="inputLabel">Allow Reservasi</label>
                <div class="controls" id="controlLabel" style="padding-top: 5px;">
                    <input type="checkbox" name="isallowreservasi" id="inputAllowReservasi" style="padding-top: 5px" disabled />
                </div>
            </div>
            <div class="control-group" id="ComboTampilApm" style="display: none">
                <label class="control-label" for="tampilApm" id="inputLabel">Tampil APM</label>
                <div class="controls" id="controlLabel" style="padding-top: 5px;">
                    <input type="checkbox" name="tampilapm" id="inputTampilApm" style="padding-top: 5px" disabled />
                </div>
            </div>
        </div>
    </div>
    <div class="row-fluid">
        <div class="offset5">
            <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
            <button type="reset" class="btn" id="btn-reset" disabled>Reset</button>
            <button type="reset" class="btn btn-danger" id="btn-batal" onclick="nonaktif('');" disabled>Batal</button>
        </div>
    </div>
</form>
<div class="bs-docs-example">
    <!--    <input class="input-medium" id="kataKunci" placeholder="Cari Cara Bayar" type="text" name="key">-->
    <!--    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>-->
    <!--    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>-->
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th style="text-align:center">Kode</th>
                <th style="text-align:center">Cara Bayar</th>
                <th style="text-align:center">Group</th>
                <th style="text-align:center">Level</th>
                <th style="text-align:center">Status Diakui Jaminan</th>
                <th style="text-align:center">Status Hitung Jaminan</th>
                <th style="text-align:center">Tipe Jaminan</th>
                <th style="text-align:center">Aktif</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($carabayar)) {
                while ($row = oci_fetch_array($carabayar, OCI_RETURN_LOBS)) {
                    $data[] = array(
                        'kode' => $row['RCB_KODE'],
                        'nama' => $row['RCB_NAMA'],
                        'group' => $row['RCB_GROUP'],
                        'parent' => !empty($row['RCB_PARENT']) ? $row['RCB_PARENT'] : ' ',
                        'level' => $row['RCB_LEVEL'],
                        'statusDiakui' => !empty($row['RCB_STATUS_DIAKUI']) ? $row['RCB_STATUS_DIAKUI'] : '-',
                        'statusHitung' => !empty($row['RCB_STATUS_HITUNG']) ? $row['RCB_STATUS_HITUNG'] : '-',
                        'TipeJmn' => !empty($row['RCB_TIPE_JAMINAN']) ? $row['RCB_TIPE_JAMINAN'] : '-',
                        'aktif' => $row['RCB_ISAKTIF']
                    );
                }
                writeArrayTreeCaraBayar($data, $data, 1, 0);
            }
            ?>
        </tbody>
    </table>
</div>


<script type="text/javascript">
    $(document).ready(function() {

        //AKSI PAGINASI
        var options = {
            optionsForRows: [10, 20, 50],
            rowsPerPage: 50,
            firstArrow: (new Image()).src = "<?php echo base_url('assets/img/firstBlue.gif'); ?>",
            prevArrow: (new Image()).src = "<?php echo base_url('assets/img/prevBlue.gif'); ?>",
            lastArrow: (new Image()).src = "<?php echo base_url('assets/img/lastBlue.gif'); ?>",
            nextArrow: (new Image()).src = "<?php echo base_url('assets/img/nextBlue.gif'); ?>",
            topNav: false
        }
        // $('table#list-data').tablePagination(options);

        $('table#list-data').dataTable().fnDestroy();
        $('table#list-data').dataTable({
            "aLengthMenu": [
                [5, 10, 25, 50, 100],
                [5, 10, 25, 50, 100]
            ],
            "sDom": "<'row-fluid'<'span6'l><'span6'f>r>t<'row-fluid'<'span6'i><'span6'p>>",
            "sPaginationType": "full_numbers",
            "iDisplayLength": 20,
            "sWrapper": "dataTables_wrapper form-inline",
            "ordering": false
        });

        $('#inputDropdownCaraBayar').select2({
            width: $('#inputCaraBayar').width() + 13
        });

        //AKSI BUTTON TAMBAH
        $(document).on("click", "button#btn-tambah", function() {
            enableForm('formCaraBayar');
            clearForm('formCaraBayar');
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            $('#aksi').val('create');
            $('#inputLevelCaraBayar').prop('disabled', true);
            // $('#inputKode').prop('readonly', true);
            $('#inputAktif').prop('disabled', false);
        });

        //AKSI BUTTON UBAH
        $(document).on("click", "button#btn-ubah", function() {
            if ($('#inputKode').val() === '') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('formCaraBayar');
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);
                $('#aksi').val('update');
                $('#inputLevelCaraBayar').prop('disabled', true);
                // $('#inputKode').prop('readonly', true);
                $('#inputAktif').prop('disabled', false);
            }
        });

        $(document).on("click", "button#btn-submit", function() {
            $('#inputLevelCaraBayar').prop('disabled', false);
        });

        //AKSI BUTTON HAPUS
        $(document).on("click", "button#btn-hapus", function() {
            if ($('#inputKode').val() === '') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#inputKode").val();
                confirm = confirm('anda yakin ingin menghapus data ini?');
                if (confirm === true) {
                    $.ajax({
                        type: 'post',
                        data: {
                            id: kode
                        },
                        url: "<?php echo site_url('referensi/ref_cara_bayar/del'); ?>",
                        success: function() {
                            window.location.href = "<?php echo site_url('referensi/ref_cara_bayar'); ?>";
                        }
                    });
                }
            }
        });

        //AKSI CLICK EDIT TR
        $(document).on('click', 'tr.value', function() {
            disableForm('formCaraBayar');
            var id = $(this).attr('id');
            $.ajax({
                type: "post",
                url: "<?php echo site_url('referensi/ref_cara_bayar/get_form_values'); ?>",
                data: {
                    id: id
                },
                dataType: 'json',
                success: function(str) {
                    // console.log(str);
                    $('#inputKode').val(id);
                    $('#inputKode2').val(id);
                    $('#inputCaraBayar').val(str['carabayar']);
                    $('#inputGroupCaraBayar').val(str['groupcarabayar']);
                    $.ajax({
                        url: "<?php echo site_url('referensi/ref_cara_bayar/filterByGroup') ?>",
                        type: 'post',
                        data: {
                            key: str['groupcarabayar']
                        },
                        success: function(html) {
                            $("#inputDropdownCaraBayar").html(html);
                            $('#inputDropdownCaraBayar').select2('val', str['showcarabayar']);
                        }
                    });
                    //$('#inputGroupCaraBayar').change();
                    $('#inputDropdownCaraBayar').select2('val', str['showcarabayar']);
                    $('#inputLevelCaraBayar').val(str['levelcarabayar']);
                    $('#inputTglAwal').val(str['tglawal']);
                    $('#inputTglAkhir').val(str['tglakhir']);
                    if (str['levelcarabayar'] === '3') {
                        document.getElementById("ComboJmnDiakui").style.display = "block";
                        document.getElementById("ComboJmnHitung").style.display = "block";
                        document.getElementById("ComboTipeJam").style.display = "block";
                        document.getElementById("ComboJenisResv").style.display = "block";
                        document.getElementById("ComboStatusRm").style.display = "block";
                        document.getElementById("ComboPenjamin").style.display = "block";
                        document.getElementById("ComboJenisPenjamin").style.display = "block";
                        document.getElementById("ComboTransferBayi").style.display = "block";
                        document.getElementById("ComboTampilApm").style.display = "block";
                        document.getElementById("ComboAllowReservasi").style.display = "block";
                        document.getElementById("ComboJenisBayar").style.display = "block";
                        document.getElementById("ComboAllowTitip").style.display = "block";
                        document.getElementById("ComboMaxTitip").style.display = "block";
                        document.getElementById("ComboKodeMapping").style.display = "block";
                        document.getElementById("ComboNamaEn").style.display = "block";
                        document.getElementById("ComboNomorUrut").style.display = "block";
                        // document.getElementById("ComboTglAwal").style.display = "block";
                        // document.getElementById("ComboTglAkhir").style.display = "block";
                        document.getElementById("ComboIsGabungTag").style.display = "block";

                        $('#inputStatusRm').val(str['statusrm']);
                        $('#inputJenisPenjamin').val(str['jenispenjamin']);
                        // $('#inputTampilApm').val(str['tampilapm']);
                        $('#inputAllowTitip').val(str['allowtitip']);
                        $('#inputMaxTitip').val(str['maxtitip']);
                        $('#inputKodeMapping').val(str['kodemapping']);
                        $('#inputNamaEn').val(str['namaen']);
                        $('#inputNomorUrut').val(str['nomorurut']);
                        // $('#inputGabungTag').val(str['gabungtag']);
                        // $('#inputAllowReservasi').val(str['allowreservasi']);

                        if(str.gabungtag == "1"){
                            $('#inputGabungTag').prop('checked', true);
                        } else if(str.gabungtag == "0") {
                            $('#inputGabungTag').prop('checked', false);
                        }

                        if(str.allowreservasi == "1"){
                            $('#inputAllowReservasi').prop('checked', true);
                        } else if(str.transferbayi == "0") {
                            $('#inputAllowReservasi').prop('checked', false);
                        }

                        if(str.transferbayi == "1"){
                            $('#transferbayi1').prop('checked', true);
                        } else if(str.transferbayi == "0") {
                            $('#transferbayi0').prop('checked', true);
                        }

                        if(str.penjamin == "1"){
                            $('#penjamin1').prop('checked', true);
                        } else if(str.penjamin == "2"){
                            $('#penjamin2').prop('checked', true);
                        }

                        if (str.gabungtag === '1') {
                            $('#inputGabungTag').prop('checked', true);
                        } else {
                            $('#inputGabungTag').prop('checked', false);
                        }

                        if (str.tampilapm === '1') {
                            $('#inputTampilApm').prop('checked', true);
                        } else {
                            $('#inputTampilApm').prop('checked', false);
                        }

                        if (str.allowreservasi === '1') {
                            $('#inputAllowReservasi').prop('checked', true);
                        } else {
                            $('#inputAllowReservasi').prop('checked', false);
                        }

                        $('#inputJmnDiakui').val(str['jmndiakui']);
                        $('#inputJmnHitung').val(str['jmnhitung']);
                        $('#inputJmnTipe').val(str['jmntipe'] ? str['jmntipe'] : '0');
                        $('#inputJenisResv').val(str['jenisresv']);
                        $('#inputStatusRm').val(str['statusrm']);
                        $('#inputTransferBayi').val(str['transferbayi']);
                        $('#inputJenisBayar').val(str['jenisbayar']);
                        $('#inputAllowTitip').val(str['allowtitip']);
                        $('#inputMaxTitip').val(str['maxtitip']);
                        $('#inputKodeMapping').val(str['kodemapping']);
                        $('#inputNamaEn').val(str['namaen']);
                        $('#inputNomorUrut').val(str['nomorurut']);
                    } else {
                        document.getElementById("ComboJmnDiakui").style.display = "none";
                        document.getElementById("ComboJmnHitung").style.display = "none";
                        document.getElementById("ComboTipeJam").style.display = "none";
                        document.getElementById("ComboJenisResv").style.display = "none";
                        document.getElementById("ComboStatusRm").style.display = "none";
                        document.getElementById("ComboPenjamin").style.display = "none";
                        document.getElementById("ComboJenisPenjamin").style.display = "none";
                        document.getElementById("ComboTransferBayi").style.display = "none";
                        document.getElementById("ComboTampilApm").style.display = "none";
                        document.getElementById("ComboAllowReservasi").style.display = "none";
                        document.getElementById("ComboJenisBayar").style.display = "none";
                        document.getElementById("ComboAllowTitip").style.display = "none";
                        document.getElementById("ComboMaxTitip").style.display = "none";
                        document.getElementById("ComboKodeMapping").style.display = "none";
                        document.getElementById("ComboNamaEn").style.display = "none";
                        document.getElementById("ComboNomorUrut").style.display = "none";
                        // document.getElementById("ComboTglAwal").style.display = "none";
                        // document.getElementById("ComboTglAkhir").style.display = "none";
                        document.getElementById("ComboIsGabungTag").style.display = "none";

                    }

                    if (str.isaktif === '1') {
                        $('#inputAktif').prop('checked', true);
                    } else {
                        if ($('#inputAktif').attr('checked', true))
                            $('#inputAktif').prop('checked', false);
                    }
                }
            });
        });

        //AKSI BUTTON SEARCH
        $(document).on('click', '#search', function() {
            var key = $('#kataKunci').val();
            if (!key.length) {
                alert('Kata kunci pencarian harap diisi..');
                return false
            } else {
                $.ajax({
                    url: "<?php echo site_url('referensi/ref_cara_bayar/search') ?>",
                    type: 'post',
                    data: {
                        key: key
                    },
                    success: function(html) {
                        $(".value").empty();
                        $("#list-data").append(html);
                    }
                });
            }
        });

        $(document).on('change', '#inputGroupCaraBayar', function() {
            var key = $('#inputGroupCaraBayar').val();
            $.ajax({
                url: "<?php echo site_url('referensi/ref_cara_bayar/filterByGroup') ?>",
                type: 'post',
                data: {
                    key: key
                },
                success: function(html) {
                    $("#inputDropdownCaraBayar").html(html);
                    $("#inputDropdownCaraBayar").select2('val', '0');
                    var level = $("#inputDropdownCaraBayar option:selected").attr("data-level");
                    var next_level = parseInt(level) + 1;
                    $("#inputLevelCaraBayar").val(next_level);
                    if (next_level === 3) {
                        document.getElementById("ComboJmnDiakui").style.display = "block";
                        document.getElementById("ComboJmnHitung").style.display = "block";
                        document.getElementById("ComboTipeJam").style.display = "block";
                        document.getElementById("ComboJenisResv").style.display = "block";
                        document.getElementById("ComboStatusRm").style.display = "block";
                        document.getElementById("ComboPenjamin").style.display = "block";
                        document.getElementById("ComboJenisPenjamin").style.display = "block";
                        document.getElementById("ComboTransferBayi").style.display = "block";
                        document.getElementById("ComboTampilApm").style.display = "block";
                        document.getElementById("ComboAllowReservasi").style.display = "block";
                        document.getElementById("ComboJenisBayar").style.display = "block";
                        document.getElementById("ComboAllowTitip").style.display = "block";
                        document.getElementById("ComboMaxTitip").style.display = "block";
                        document.getElementById("ComboKodeMapping").style.display = "block";
                        document.getElementById("ComboNamaEn").style.display = "block";
                        document.getElementById("ComboNomorUrut").style.display = "block";
                        // document.getElementById("ComboTglAwal").style.display = "block";
                        // document.getElementById("ComboTglAkhir").style.display = "block";
                        document.getElementById("ComboIsGabungTag").style.display = "block";
                    } else {
                        document.getElementById("ComboJmnDiakui").style.display = "none";
                        document.getElementById("ComboJmnHitung").style.display = "none";
                        document.getElementById("ComboTipeJam").style.display = "none";
                        document.getElementById("ComboJenisResv").style.display = "none";
                        document.getElementById("ComboStatusRm").style.display = "none";
                        document.getElementById("ComboPenjamin").style.display = "none";
                        document.getElementById("ComboJenisPenjamin").style.display = "none";
                        document.getElementById("ComboTransferBayi").style.display = "none";
                        document.getElementById("ComboTampilApm").style.display = "none";
                        document.getElementById("ComboAllowReservasi").style.display = "none";
                        document.getElementById("ComboJenisBayar").style.display = "none";
                        document.getElementById("ComboAllowTitip").style.display = "none";
                        document.getElementById("ComboMaxTitip").style.display = "none";
                        document.getElementById("ComboKodeMapping").style.display = "none";
                        document.getElementById("ComboNamaEn").style.display = "none";
                        document.getElementById("ComboNomorUrut").style.display = "none";
                        // document.getElementById("ComboTglAwal").style.display = "none";
                        // document.getElementById("ComboTglAkhir").style.display = "none";
                        document.getElementById("ComboIsGabungTag").style.display = "none";
                    }
                    var kode = $('#inputDropdownCaraBayar').val();
                    var key = $('#inputLevelCaraBayar').val();
                    $.ajax({
                        url: "<?php echo site_url('referensi/ref_cara_bayar/getKodeCaraBayar') ?>",
                        type: 'post',
                        data: {
                            kode: kode,
                            key: key
                        },
                        success: function(html) {
                            $("#inputKode").val(html);
                        }
                    });
                }
            });
        })

        $(document).on('change', '#inputDropdownCaraBayar', function() {
            var level = $("#inputDropdownCaraBayar option:selected").attr("data-level");
            var next_level = parseInt(level) + 1;
            $("#inputLevelCaraBayar").val(next_level);
            if (next_level === 3) {
                document.getElementById("ComboJmnDiakui").style.display = "block";
                document.getElementById("ComboJmnHitung").style.display = "block";
                document.getElementById("ComboTipeJam").style.display = "block";
                document.getElementById("ComboJenisResv").style.display = "block";
                document.getElementById("ComboStatusRm").style.display = "block";
                document.getElementById("ComboPenjamin").style.display = "block";
                document.getElementById("ComboJenisPenjamin").style.display = "block";
                document.getElementById("ComboTransferBayi").style.display = "block";
                document.getElementById("ComboTampilApm").style.display = "block";
                document.getElementById("ComboAllowReservasi").style.display = "block";
                document.getElementById("ComboJenisBayar").style.display = "block";
                document.getElementById("ComboAllowTitip").style.display = "block";
                document.getElementById("ComboMaxTitip").style.display = "block";
                document.getElementById("ComboKodeMapping").style.display = "block";
                document.getElementById("ComboNamaEn").style.display = "block";
                document.getElementById("ComboNomorUrut").style.display = "block";
                // document.getElementById("ComboTglAwal").style.display = "block";
                // document.getElementById("ComboTglAkhir").style.display = "block";
                document.getElementById("ComboIsGabungTag").style.display = "block";
            } else {
                document.getElementById("ComboJmnDiakui").style.display = "none";
                document.getElementById("ComboJmnHitung").style.display = "none";
                document.getElementById("ComboTipeJam").style.display = "none";
                document.getElementById("ComboJenisResv").style.display = "none";
                document.getElementById("ComboStatusRm").style.display = "none";
                document.getElementById("ComboPenjamin").style.display = "none";
                document.getElementById("ComboJenisPenjamin").style.display = "none";
                document.getElementById("ComboTransferBayi").style.display = "none";
                document.getElementById("ComboTampilApm").style.display = "none";
                document.getElementById("ComboAllowReservasi").style.display = "none";
                document.getElementById("ComboJenisBayar").style.display = "none";
                document.getElementById("ComboAllowTitip").style.display = "none";
                document.getElementById("ComboMaxTitip").style.display = "none";
                document.getElementById("ComboKodeMapping").style.display = "none";
                document.getElementById("ComboNamaEn").style.display = "none";
                document.getElementById("ComboNomorUrut").style.display = "none";
                // document.getElementById("ComboTglAwal").style.display = "none";
                // document.getElementById("ComboTglAkhir").style.display = "none";
                document.getElementById("ComboIsGabungTag").style.display = "none";
            }
            var kode = $('#inputDropdownCaraBayar').val();
            var key = $('#inputLevelCaraBayar').val();
            $.ajax({
                url: "<?php echo site_url('referensi/ref_cara_bayar/getKodeCaraBayar') ?>",
                type: 'post',
                data: {
                    kode: kode,
                    key: key
                },
                success: function(html) {
                    console.log(kode);
                    $("#inputKode").val(html);
                }
            });
        })

        $(document).on('change', '#inputLevelCaraBayar', function() {
            var kode = $('#inputDropdownCaraBayar').val();
            var key = $('#inputLevelCaraBayar').val();
            $.ajax({
                url: "<?php echo site_url('referensi/ref_cara_bayar/getKodeCaraBayar') ?>",
                type: 'post',
                data: {
                    kode: kode,
                    key: key
                },
                success: function(html) {
                    $("#inputKode").val(html);
                }
            });
        })

        //AKSI BUTTON REFRESH
        $(document).on('click', '#refresh', function() {
            window.location.href = "<?php echo site_url('referensi/ref_cara_bayar'); ?>";
        });
    });
</script>

<script type="text/javascript">
    //AKSI DISABLE FORM
    function disableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = true;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = true;
        }
    }

    //AKSI ENABLE FORM
    function enableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = false;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = false;
        }
    }

    //AKSI CLEARFORM    
    function clearForm(id) {
        var group = document.getElementById(id);
        document.getElementById("ComboJmnDiakui").style.display = "none";
        document.getElementById("ComboJmnHitung").style.display = "none";
        document.getElementById("ComboTipeJam").style.display = "none";
        document.getElementById("ComboJenisResv").style.display = "none";
        document.getElementById("ComboStatusRm").style.display = "none";
        document.getElementById("ComboPenjamin").style.display = "none";
        document.getElementById("ComboJenisPenjamin").style.display = "none";
        document.getElementById("ComboTransferBayi").style.display = "none";
        document.getElementById("ComboTampilApm").style.display = "none";
        document.getElementById("ComboAllowReservasi").style.display = "none";
        document.getElementById("ComboJenisBayar").style.display = "none";
        document.getElementById("ComboAllowTitip").style.display = "none";
        document.getElementById("ComboMaxTitip").style.display = "none";
        document.getElementById("ComboKodeMapping").style.display = "none";
        document.getElementById("ComboNamaEn").style.display = "none";
        document.getElementById("ComboNomorUrut").style.display = "none";
        // document.getElementById("ComboTglAwal").style.display = "none";
        // document.getElementById("ComboTglAkhir").style.display = "none";
        document.getElementById("ComboIsGabungTag").style.display = "none";

        $('#inputDropdownCaraBayar').html('').select2('val', '0');

        for (var i = 0; i < group.elements.length; i++) {
            if ('submit' !== group.elements[i].type && 'reset' !== group.elements[i].type &&
                'radio' !== group.elements[i].type && 'checkbox' !== group.elements[i].type) {
                group.elements[i].checked = false;
                group.elements[i].value = '';
                group.elements[i].selectedIndex = 0;
            }
        }
    }

    window.onload = disableForm('formCaraBayar');
</script>

<script type="text/javascript">
    function nonaktif() {
        disableForm('formCaraBayar');
        clearForm('formCaraBayar');
        $("#btn-submit").prop('disabled', true);
        $("#btn-reset").prop('disabled', true);
        $("#btn-batal").prop('disabled', true);
        resetForm('formCaraBayar');
    }

    //AKSI RESET ALL INPUT FORM
    function resetForm(myFormId) {
        var myForm = document.getElementById(myFormId);
        $('#inputDropdownCaraBayar').html('').select2('data', '0');

        for (var i = 0; i < myForm.elements.length; i++) {
            if ('submit' !== myForm.elements[i].type && 'reset' !== myForm.elements[i].type) {
                myForm.elements[i].checked = false;
                myForm.elements[i].value = '';
                myForm.elements[i].selectedIndex = 0;
            }
        }
    }

    //AKSI INPUT FORM ENTER
    $(document).on("keydown", "input,select,textarea", function(event) {
        if (event.keyCode === 13) {
            var formInput = $('#formCaraBayar').find('input,select,textarea');
            var idx = formInput.index(this);
            if (idx > -1 && (idx + 1 < formInput.length)) {
                var nextInput = formInput[idx + 1];
                while ((nextInput.disabled || nextInput.type === "hidden") && (idx + 1 < formInput.length)) {
                    idx++;
                    nextInput = formInput[idx + 1];
                }
                nextInput.focus();
            }
            return false;
        }
    });
</script>