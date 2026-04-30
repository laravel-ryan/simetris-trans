<h4>Manajemen Jadwal Makan</h4>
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
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php // echo checkPriviledge('411', 'A');         ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php // echo checkPriviledge('411', 'E');         ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php // echo checkPriviledge('411', 'D');         ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" method="post" id="thisForm" action="<?php echo site_url('referensi/ref_jadwal_makan/save'); ?>">
    <div class="control-group">
        <label class="control-label" for="inputKode">Kode</label>
        <div class="controls">
            <input type="hidden" id="aksi" name="aksi">
            <input type="text" id="inputKode" name="kode" placeholder="" disabled maxlength="5" required><i class="icon-asterisk"></i>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="inputNama">Jenis Waktu Makan</label>
        <div class="controls">
            <input type="text" id="inputNama" name="nama" placeholder="" disabled required><i class="icon-asterisk"></i>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="inputSingkatan">Singkatan</label>
        <div class="controls">
            <input type="text" id="inputSingkatan" name="singkatan" placeholder="" maxlength="5" disabled>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="inputJamAwal">Jam Awal</label>
        <div class="controls" id="appendJamAwal">
            <input type="text" id="inputJamAwal" name="jamAwal" data-format="hh:mm:ss" placeholder="" disabled required>
            <span class="add-on"><i class="icon-time"></i></span>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="inputJamAkhir">Jam Akhir</label>
        <div class="controls" id="appendJamAkhir">
            <input type="text" id="inputJamAkhir" name="jamAkhir" data-format="hh:mm:ss" placeholder="" disabled required>
            <span class="add-on"><i class="icon-time"></i></span>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="selectStatusHari">Status Hari</label>
        <div class="controls">
            <select id="selectStatusHari" name="statusHari" disabled required>
                <option value="1">Hari Ini</option>
                <option value="2">Besok</option>
            </select><i class="icon-asterisk"></i>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="isAktif">Aktif</label>
        <div class="controls">
            <input type="checkbox" name="isAktif" id="isAktif" disabled value="1"/>
        </div>
    </div>
    <div class="control-group">
        <div class="controls">
            <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
            <button type="button" class="btn" id="btn-reset" disabled>Reset</button>
            <button type="button" class="btn btn-danger" id="btn-batal" disabled>Batal</button>
        </div>
    </div>
</form>
<div class="bs-docs-example">
    <table id="listData" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Jenis Waktu Makan</th>
                <th>Singkatan</th>
                <th>Jam Awal</th>
                <th>Jam Akhir</th>
                <th>Status Hari</th>
                <th>Aktif</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($data)) {
                foreach ($data->result() as $row) {
                    if ($row->RJDWM_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
                    
                    if($row->RJDWM_STATUS_HARI == '1') {
                        $statusHari = 'Hari Ini';
                    } else {
                        $statusHari = 'Besok';
                    }
                    echo '<tr id="' . $row->RJDWM_KODE . '" class="value">';
                    echo '<td>' . $row->RJDWM_KODE . '</td>';
                    echo '<td>' . $row->RJDWM_NAMA . '</td>';
                    echo '<td>' . $row->RJDWM_SINGKATAN . '</td>';
                    echo '<td>' . $row->RJDWM_JAM_AWAL . '</td>';
                    echo '<td>' . $row->RJDWM_JAM_AKHIR . '</td>';
                    echo '<td>' . $statusHari . '</td>';
                    echo '<td>' . $isaktif . '</td>';
                    echo '</tr>';
                }
            }
            ?>
        </tbody>
    </table>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        $('#appendJamAwal, #appendJamAkhir').datetimepicker({
            autoclose: true,    
            pickDate: false,
        });
        
        $('#inputJamAwal, #inputJamAkhir').mask('99:99:99');
        
        $('table#listData').dataTable();
        
        $(document).on("click", "button#btn-tambah", function() {
            // remove disabled properties
            clearForm('thisForm');
            enableForm('thisForm');
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            $('#inputKode').prop('readonly', false);
            // set aksi
            $('#aksi').val('create');
        });
        
        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputKode').val()=='') {
                bootbox.alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('thisForm');
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);
                $('#inputKode').prop('readonly', true);
                // set aksi
                $('#aksi').val('update');
            }
        });
        
        $(document).on("click", "button#btn-hapus", function() {
            if($('#inputKode').val()=='') {
                bootbox.alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#inputKode").val();
                if (confirm('Anda yakin ingin menghapus data ini?')) {
                    $.ajax({
                        type: 'post',
                        data: {id: kode},
                        url: "<?php echo site_url('referensi/ref_jadwal_makan/del'); ?>",
                        success: function() {
                            window.location.href = "<?php echo site_url('referensi/ref_jadwal_makan'); ?>";
                        }
                    });
                }
            }
        });
        $(document).on("click", "button#btn-reset", function() {
            $('#inputKode').val('');
            $('#inputNama').val('');
            $('#jenisBarangMedis').val('');
            $('#isAktif').prop('checked', false);
            $('#isNonAktif').prop('checked', false);
        });
        
        $(document).on("click", "button#btn-batal", function() {
            $('#inputKode').val('');
            $('#inputNama').val('');
            $('#jenisBarangMedis').val('');
            $('#isAktif').prop('checked', false);
            $('#isNonAktif').prop('checked', false);
            disableForm('thisForm');
            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);
        });
        
        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
            $.ajax({
                type: "post",
                url: "<?php echo site_url('referensi/ref_jadwal_makan/getFormValues'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id);
                    $('#inputNama').val(str['nama']);
                    $('#inputSingkatan').val(str['singkatan']);
                    $('#selectStatusHari').val(str['statusHari']);
                    $('#inputJamAwal').val(str['jamAwal']);
                    $('#inputJamAkhir').val(str['jamAkhir']);
                    
                    if(str['isAktif'] == 1) {
                        $('#isAktif').prop('checked', true);
                    }
                    else {
                        $('#isAktif').prop('checked', false);
                    }
                }
            });
        });
        
        function disableForm(id) {
            $('input,select,textarea,button', '#' + id).each(function(i) {
                $(this).prop('disabled', true);
            });
        }
        
        function enableForm(id) {
            $('input,select,textarea,button', '#' + id).each(function(i) {
                $(this).prop('disabled', false);
            });
        }
        
        function clearForm(id) {
            $('input,select,textarea', '#' + id).each(function(i) {
                $(this).val('');
            });
        }
    
    });    
</script>