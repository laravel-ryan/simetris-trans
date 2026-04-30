<h4>Manajemen Master Agama</h4>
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
<form class="well form-horizontal">
    <div class="control-group">
        <label class="control-label" for="inputKode">Kode</label>
        <div class="controls">
            <input type="text" id="inputKode" name="kode" placeholder="" disabled required><i class="icon-asterisk"></i>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="inputNama">Nama Agama</label>
        <div class="controls">
            <input type="text" id="inputNama" name="nama" placeholder="" disabled required><i class="icon-asterisk"></i>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="inputNomorUrut">Nomor Urut</label>
        <div class="controls">
            <input type="text" id="inputNomorUrut" name="nomor_urut" placeholder="" disabled required><i class="icon-asterisk"></i>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="isAktif">Aktif</label>
        <div class="controls">
            <input type="radio" name="isAktif" id="IsAktif" checked disabled value="1"/>Ya
            <input type="radio" name="isAktif" id="IsAktif" disabled value="0"/>Tidak
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="isDefault">Default</label>
        <div class="controls">
            <input type="checkbox" name="isDefault" id="IsDefault" disabled/>
        </div>
    </div>
    <div class="control-group">
        <div class="controls">
            <button type="submit" class="btn btn-success" disabled>Simpan</button>
            <button type="button" class="btn" disabled>Reset</button>
            <button type="button" class="btn btn-danger" disabled>Batal</button>
        </div>
    </div>
</form>
<div class="bs-docs-example">
    <!--<form method="POST" action="<?php // echo site_url('referensi/ref_wilayah/search');                ?>">-->
    <!--        <form method="POST" action="#">-->
    <input class="input-medium" id="kataKunci" placeholder="Cari nama agama" type="text" name="kata_kunci">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <!--        </form>-->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Agama</th>
                <th>No Urut</th>
                <th>Aktif?</th>
                <th>Default?</th>
            </tr>
        </thead>
        <tbody>
            <?php
//            if (!empty($list_group)) {
//                $number = 0;
//                foreach ($list_group as $lg) {
//                    $number++;
//                    echo '<tr>
//				          <td>' . $number . '</td>
//				          <td>' . $lg->MG_NAMEGROUP . '</td>
//				          <td>' . $lg->MG_KETGROUP . '</td>
//				          <td>' . $lg->MA_NAMA . '</td>
//				        </tr>';
//                }
//            }
//            
            ?>
        </tbody>
    </table>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        $('input textarea')
    });
</script>