<h4>Manajemen Master Generik Barang Medis</h4>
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
    <button class="btn btn-primary" type="button" id="btn-tambah"><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah"><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus"><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" method="post" id="thisForm" action="<?php echo site_url('referensi/ref_generik_barang_medis/save'); ?>">
    <div class="control-group">
        <label class="control-label" for="inputKode">Kode</label>
        <div class="controls">
            <input type="hidden" id="aksi" name="aksi" disabled>
            <input type="text" id="inputKode" name="kode" placeholder="" disabled required><i class="icon-asterisk"></i>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="inputNama">Nama</label>
        <div class="controls">
            <input type="text" id="inputNama" name="nama" placeholder="" disabled required><i class="icon-asterisk"></i>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="inputSatuan">Satuan Barang</label>
        <div class="controls">
           <select name="inputSatuan" id="inputSatuan">
               <option value=""></option>
               <?php
                if (!empty($data_satuan)) {
                    foreach ($data_satuan->result() as $row) {
                        echo '<option value="' . $row->RSBRG_KODE . '">' . $row->RSBRG_NAMA . '</option>';
                    }
                }
                ?>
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
        <div class="controls">
            <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
            <button type="button" class="btn" id="btn-reset" disabled>Reset</button>
            <button type="button" class="btn btn-danger" id="btn-batal" disabled>Batal</button>
        </div>
    </div>
</form>
<div class="bs-docs-example">
    <input class="input-medium" id="kataKunci" placeholder="Cari nama Generik Barang Medis" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <div class="btn-group" style="float: right">
        <button type="submit" id="refresh" class="btn btn-primary" style="margin-top: -10px;">Refresh</button>
        <button type="button" id="btncetak_pdf" class="btn btn-success" style="margin-top: -10px;">cetak Excel </button>
    </div>

    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Satuan</th>
                <th>Aktif</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($data)) {
                foreach ($data->result() as $row) {
                    if ($row->RGBRGM_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
                    echo '<tr id="' . $row->RGBRGM_KODE . '" class="value">';
                    echo '<td>' . $row->RGBRGM_KODE . '</td>';
                    echo '<td>' . $row->RGBRGM_NAMA . '</td>';
                    echo '<td>' . $row->RSBRG_NAMA . '</td>';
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
            $("#isAktif").prop("checked", true);
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            $('#inputKode').prop('readonly', true);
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
                $('#inputKode').prop('readonly', true);
                // set aksi
                $('#aksi').val('update');
            }
        });
        
        $(document).on("click", "button#btn-hapus", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#inputKode").val();
                if(confirm('anda yakin ingin menghapus data ini?')) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id: kode},
                        url: "<?php echo site_url('referensi/ref_generik_barang_medis/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('referensi/ref_generik_barang_medis'); ?>";
                        }
                    });
                }
            }
        });
        $(document).on("click", "button#btn-reset", function() {
            $('#inputKode').val('');
            $('#inputNama').val('');
            $('#isAktif').prop('checked', false);
            $('#inputSatuan').val('');
            $('#isNonAktif').prop('checked', false);
        });
        
        $(document).on("click", "button#btn-batal", function() {
            $('#inputKode').val('');
            $('#inputNama').val('');
            $('#isAktif').prop('checked', false);
            $('#inputSatuan').val('');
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
                url: "<?php echo site_url('referensi/ref_generik_barang_medis/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id);
                    $('#inputNama').val(str['nama']);
                    $('#inputSatuan').val(str['satuan']);
                    if(str.isaktif == 1) {
                        $('#isAktif').prop('checked', true);
                        $('#isNonAktif').prop('checked', false);
                    }
                    else {
                        $('#isNonAktif').prop('checked', true);
                        $('#isAktif').prop('checked', false);
                    }
                }
            });
        });
        
        $(document).on('click', '#search', function () {
            var key = $('#kataKunci').val();
            if(!key.length) {
                alert('Kata kunci pencarian harap diisi..');
                return false
            } else {
                $.ajax({
                    url: "<?php echo site_url('referensi/ref_generik_barang_medis/search'); ?>",
                    type: 'post',
                    data: {key : key},
                    success: function(html) {
                        $(".value").empty();
                        $("#list-data").append(html);
                    }
                });
            }
        });
        
        $(document).on('click', '#refresh', function() {
            window.location.href = "<?php echo site_url('referensi/ref_generik_barang_medis'); ?>"; 
        });
    });

    $(document).on('click', '#btncetak_pdf', function () {
        var urldownload = "<?php echo site_url('referensi/ref_generik_barang_medis/downloadExcel/print') ?>";
        $.fileDownload(urldownload, {
            preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
            failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
            httpMethod: "POST",
            // data:  $('#frmFilterMasaAktifStr').serializeObject(),
            // data:  $('#frmFilterMasaAktifStr').serialize(),
        });
        return false;
    });
</script>

<script type="text/javascript">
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
        
    function clearForm(id) {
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
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
