<h4>Manajemen Master Dokter Spesialis</h4>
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
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('505','ADD'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('505','EDIT'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('505','DELETE'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" method="post" id="thisForm" action="<?php echo site_url('master/mst_dok_spesialis/save'); ?>">
    <div class="control-group">
        <label class="control-label" for="inputKode">Kode</label>
        <div class="controls">
            <input type="hidden" id="aksi" name="aksi" disabled>
            <input type="hidden" id="inputKdSpes">
            <input type="text" id="inputKode" name="kode" placeholder="" disabled required><i class="icon-asterisk"></i>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="inputNama">Nama Dokter</label>
        <div class="controls">
            <input type="text" id="inputNama" name="nama" placeholder="" disabled required><i class="icon-asterisk"></i>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="gelarDepan">Gelar Depan</label>
        <div class="controls">
            <input type="text" id="gelarDepan" name="gelarDepan" placeholder="" disabled>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="gelarBelakang">Gelar Belakang</label>
        <div class="controls">
            <input type="text" id="gelarBelakang" name="gelarBelakang" placeholder="" disabled>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="agama">Agama</label>
        <div class="controls">
            <?php showDropdownAgama(); ?>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="jenisKelamin">Jenis Kelamin</label>
        <div class="controls">
            <input type="radio" id="jenisKelaminL" name="jenisKelamin" disabled value="L"/> Laki-laki
            <input type="radio" id="jenisKelaminP" name="jenisKelamin" disabled value="P"/> Perempuan
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="statusPegawai">Status Pegawai</label>
        <div class="controls">
            <select id="statusPegawai" name="statusPegawai" disabled required>
                <?php
                while ($row = oci_fetch_array($statusPegawai, OCI_RETURN_LOBS)) {
                    echo '<option  value="' . $row['RJPG_KODE'] . '">' . $row['RJPG_NAMA'] . '</option>';
                }
                ?>
            </select>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="nip">NIP</label>
        <div class="controls">
            <input type="text" id="nip" name="nip" placeholder="" disabled>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="noKtp">No. KTP</label>
        <div class="controls">
            <input type="text" id="noKtp" name="noKtp" placeholder="" disabled>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="noAskes">No. Askes</label>
        <div class="controls">
            <input type="text" id="noAskes" name="noAskes" placeholder="" disabled>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="alamat">Alamat</label>
        <div class="controls">
            <input type="text" id="alamat" name="alamat" placeholder="" disabled>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="propinsi">Propinsi</label>
        <div class="controls" id="selectPropinsi">
            <?php showDropdownReferensiPropinsi(''); ?>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="kabupaten">Kabupaten</label>
        <div class="controls" id="selectKabupaten">
            <?php showDropdownReferensiKabupaten(''); ?>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="kecamatan">Kecamatan</label>
        <div class="controls" id="selectKecamatan">
            <?php showDropdownReferensiKecamatan(''); ?>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="kelurahan">Kelurahan</label>
        <div class="controls" id="selectKelurahan">
            <?php showDropdownReferensiKelurahan(''); ?>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="kodePos">Kode Pos</label>
        <div class="controls">
            <input type="text" name="kodePos" id="kodePos" disabled />
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="noHp">No. HP</label>
        <div class="controls">
            <input type="text" name="noHp" id="noHp" disabled />
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="smf">SMF</label>
        <div class="controls">
            <?php showDropdownSmf(''); ?>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="spesialis">Spesialis</label>
        <div class="controls">
            <select name="spesialis" id="spesialis">
                <?php
                while ($row = oci_fetch_array($spesialis, OCI_RETURN_LOBS)) {
                    echo '<option value="' . $row['RPPS_KODE'] . '">' . $row['RPPS_NAMA'] . '</option>';
                }
                ?>
            </select>
        </div>
    </div>
    <div class="control-group">
        <div class="controls">
            <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
            <button type="reset" class="btn" id="btn-reset" disabled>Reset</button>
            <button type="button" class="btn btn-danger" id="btn-batal" disabled>Batal</button>
        </div>
    </div>
</form>
<div class="bs-docs-example">
    <form action="<?php echo site_url('master/mst_dok_spesialis/search'); ?>" method="POST">
        <input class="input-medium" id="kataKunci" placeholder="Cari nama dokter" type="text" name="key">
        <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    </form>
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Dokter</th>
                <th>Alamat</th>
                <th>No. HP</th>
                <th>SMF</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($data)) {
                $gelarDepan = '';
                $gelarBelakang = '';
                while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {
                    if (!empty($row['MPG_GELAR_DEPAN'])) {
                        $gelarDepan = $row['MPG_GELAR_DEPAN'] . '. ';
                    }
                    if (!empty($row['MPG_GELAR_BELAKANG'])) {
                        $gelarBelakang = ', ' . $row['MPG_GELAR_BELAKANG'];
                    }

                    echo '<tr id="' . $row['MST_PEGAWAI_MPG_KODE'] . '|' . $row['REF_SPESIALIS_RPPS_KODE'] . '" class="value">';
                    echo '<td>' . $row['MPG_KODE'] . '</td>';
                    echo '<td>' . $gelarDepan . $row['MPG_NAMA'] . $gelarBelakang . '</td>';
                    echo '<td>' . $row['MPG_ALAMAT'] . ', ' . $row['RKL_NAMA'] . ', ' . $row['RKC_NAMA'] . ', ' . $row['RKO_NAMA'] . ', ' . $row['RPR_NAMA'] . '</td>';
                    echo '<td>' . $row['MPG_HP'] . '</td>';
                    echo '<td>' . $row['MSMF_NAMA'] . '</td>';
                    echo '</tr>';
                }
            }
            ?>
        </tbody>
    </table>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        // for pagination
        var options = {
            optionsForRows : [10,20,50],
            rowsPerPage : 5,
            firstArrow : (new Image()).src="<?php echo base_url('assets/img/firstBlue.gif'); ?>",
            prevArrow : (new Image()).src="<?php echo base_url('assets/img/prevBlue.gif'); ?>",
            lastArrow : (new Image()).src="<?php echo base_url('assets/img/lastBlue.gif'); ?>",
            nextArrow : (new Image()).src="<?php echo base_url('assets/img/nextBlue.gif'); ?>",
            topNav : false
        }
        $('table#list-data').tablePagination(options);
        
        $(document).on("click", "button#btn-tambah", function() {
            // remove disabled properties
            clearForm('thisForm');
            enableForm('thisForm');
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            
            // set aksi
            $('#aksi').val('create');
        });
        
        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputKode').val()=='') {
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
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#inputKode").val();
                var kdSpes = $('#inputKdSpes').val();
                if(confirm('anda yakin ingin menghapus data ini?')) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id: kode, kdSpes: kdSpes},
                        url: "<?php echo site_url('master/mst_dok_spesialis/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/mst_dok_spesialis'); ?>";
                        }
                    });
                }
            }
        });
        
        $(document).on("click", "button#btn-batal", function() {
            clearForm('thisForm');
            disableForm('thisForm');
            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);
        });
        
        $(document).on('click', 'a[name="detail"]',function() {
            var id = $(this).attr('id');
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_dok_spesialis/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#spesNamaDokter').empty();
                    $('#spesNamaDokter').append('Nama Dokter: '+str['nama']);
                }
            });
        });
        
        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_dok_spesialis/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(str['kode']);
                    $('#inputKdSpes').val(id);
                    $('#inputNama').val(str['nama']);
                    $('#gelarDepan').val(str['gelarDepan']);
                    $('#gelarBelakang').val(str['gelarBelakang']);
                    $('#inputAgama').val(str['agama']);
                    if(str['jenisKelamin'] == 'L') {
                        $('#jenisKelaminL').prop('checked', true);
                        $('#jenisKelaminP').prop('checked', false);
                    } else {
                        $('#jenisKelaminL').prop('checked', false);
                        $('#jenisKelaminP').prop('checked', true);
                    }
                    $('#statusPegawai').val(str['statusPegawai']);
                    $('#nip').val(str['nip']);
                    $('#noKtp').val(str['noKtp']);
                    $('#noAskes').val(str['noAskes']);
                    $('#alamat').val(str['alamat']);
                    $('#inputPropinsi').val(str['propinsi']);
                    changeProp(str['propinsi'],str['kotakab']);
                    changeKab(str['kotakab'],str['kecamatan']);
                    changeKec(str['kecamatan'], str['kelurahan']);
                    $('#kodePos').val(str['kodePos']);
                    $('#noHp').val(str['noHp']);
                    $('#inputSmf').val(str['smf']);
                    $('#spesialis').val(str['kdSpesialis']);
					disableForm('thisForm');
                }
            });
        });
    });
    
    $(document).on('change', '#inputPropinsi', function () {
        var val = $('#inputPropinsi').val();
        if(val.length) {
            $.ajax({
                url: "<?php echo site_url('master/mst_dok_spesialis/loadKabupaten') ?>",
                type: 'post',
                data: {key : val, type : ''},
                success: function(html) {
                    $("#selectKabupaten").empty();
                    $("#selectKabupaten").append(html);
                }
            });
        }
    });
		
    $(document).on('change', '#inputKabupaten', function () {
        var val = $('#inputKabupaten').val();
        if(val.length) {
            $.ajax({
                url: "<?php echo site_url('master/mst_dok_spesialis/loadKecamatan') ?>",
                type: 'post',
                data: {key : val, type : ''},
                success: function(html) {
                    $("#selectKecamatan").empty();
                    $("#selectKecamatan").append(html);
                }
            });
        }
    });
		
    $(document).on('change', '#inputKecamatan', function () {
        var val = $('#inputKecamatan').val();
        if(val.length) {
            $.ajax({
                url: "<?php echo site_url('master/mst_dok_spesialis/loadKelurahan') ?>",
                type: 'post',
                data: {key : val, type : ''},
                success: function(html) {
                    $("#selectKelurahan").empty();
                    $("#selectKelurahan").append(html);
                }
            });
        }
    });
		
    function changeProp(val,setVal) {
        if(val.length) {
            $.ajax({
                url: "<?php echo site_url('master/mst_dok_spesialis/loadKabupaten') ?>",
                type: 'post',
                data: {key : val, type : ''},
                success: function(html) {
                    $("#selectKabupaten").empty();
                    $("#selectKabupaten").append(html);
                    $('#inputKabupaten').val(setVal);
                    $('#inputKabupaten').prop('disabled',true);
                }
            });
        }
    }
		
    function changeKab(val,setVal) {
        if(val.length) {
            $.ajax({
                url: "<?php echo site_url('master/mst_dok_spesialis/loadKecamatan') ?>",
                type: 'post',
                data: {key : val, type : ''},
                success: function(html) {
                    $("#selectKecamatan").empty();
                    $("#selectKecamatan").append(html);
                    $('#inputKecamatan').val(setVal);
                    $('#inputKecamatan').prop('disabled',true);
                }
            });
        }
    }
		
    function changeKec(val,setVal) {
        if(val.length) {
            $.ajax({
                url: "<?php echo site_url('master/mst_dok_spesialis/loadKelurahan') ?>",
                type: 'post',
                data: {key : val, type : ''},
                success: function(html) {
                    $("#selectKelurahan").empty();
                    $("#selectKelurahan").append(html);
                    $('#inputKelurahan').val(setVal);
                    $('#inputKelurahan').prop('disabled',true);
                }
            });
        }
    }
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
        var group = document.getElementById(id);
        var inputs = group.querySelectorAll("input[type=text]");
        var selects = group.getElementsByTagName("select");
        var textareas = group.getElementsByTagName("textarea");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].value = '';
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].value = '';
        }
        for (var i = 0; i < textareas.length; i++) {
            textareas[i].value = '';
        }
    }

    window.onload = disableForm('thisForm');
</script>