<h4>Manajemen Master Verifikator Lab</h4>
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


<!-- Tab links -->
<ul id="tabs" class="nav nav-tabs" data-tabs="tabs">
    <li id=tombolred class="active"><a href="#red" data-toggle="tab">Verifikator Non Lab</a></li>
    <li id=tombolorange class=""><a href="#orange" data-toggle="tab">Verifikator Lab</a></li>
</ul>

<!-- Tab content -->
<div id="my-tab-content" class="tab-content">
    <div class="tab-pane active" id="red">
        <div class="btn-group">
            <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('518','A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
            <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('518','E'); ?> ><i class="icon-edit"></i> Ubah</button>
            <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('518','D'); ?> ><i class="icon-trash"></i> Hapus</button>
        </div>
        <form class="well form-horizontal" method="post" id="formVerifikatorLab" action="<?php echo site_url('master/mst_verifikator_lab/save'); ?>">
        <div class="row-fluid">
            <div class="span6">
                <div class="control-group">
                    <label class="control-label" for="inputKode">Kode</label>
                    <div class="controls">
                        <input type="hidden" id="aksi" name="aksi" disabled="">
                        <input type="text" id="inputKode" name="kode" placeholder=""><i class="icon-asterisk" ></i>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="inputInstalasi">Nama Instalasi</label>
                    <div class="controls">
                        <select id="inputInstalasi" name="instalasi" style="width:215px">
                            <?php
                            echo '<option value=" ">- pilih instalasi -</option>';
                            foreach ($list_instalasi->result() as $row) {
                                echo '<option value="'.$row->MINS_KODE.'">'.$row->MINS_KODE.' '.$row->MINS_NAMA.'</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div> 
                <div class="control-group">
                    <label class="control-label" for="inputStatus">Status Verifikator Lab</label>
                    <div class="controls">
                        <select id="inputStatus" name="status" style="width:215px">
                            <option selected="selected" value="1">Verifikator Aplikasi</option>
                            <option value="2">Verifikator Cetak</option>
                            <option value="0">semua</option>
                        </select>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="inputNamaPegawai">Nama Pegawai</label>
                    <div class="controls">
                        <select id="inputNamaPegawai" name="namapegawai" style="width:215px">
                            <?php
                            echo '<option value=" ">- pilih pegawai -</option>';
                            foreach ($list_namapegawai->result() as $row) {
                                echo '<option value="'.$row->MPG_KODE.'">'.$row->MPG_NAMA.'</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div> 
                <div class="control-group">
                    <label class="control-label" for="inputIsAktif">Aktif?</label>
                    <div class="controls">
                        <input type="checkbox" id="inputIsAktif" name="inputisaktif" onChange="setCheckValue(this)">
                    </div>
                </div>
                <div class="control-group">
                    <div class="controls">
                        <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
                        <button type="button" class="btn" id="btn-reset" disabled>Reset</button>
                        <button type="button" class="btn btn-danger" id="btn-batal" disabled>Batal</button>
                    </div>
                </div>
            </div>
        </div>
        </form>
        <div class="bs-docs-example">
            <input class="input-medium" id="kataKunci" placeholder="Cari Instalasi" type="text" name="key">
            <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
            <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
            <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
                <thead>
                    <tr>
                        <th><center>Kode</center></th>
                        <th><center>Nama Instalasi</center></th>
                        <th><center>Status Verifikator Lab</center></th>
                        <th><center>Nama Pegawai</center></th>
                        <th><center>Aktif?</center></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($verifikatorlab)) {
                        foreach ($verifikatorlab->result() as $row) {
                            if ($row->MVLAB_IS_AKTIF == 0) {
                                $isaktif = '<span class="label label-important">Nonaktif</span>';
                            } else {
                                $isaktif = '<span class="label label-success">Aktif</span>';
                            }
                            if ($row->MVLAB_STATUS == 1) {
                                $status = 'Verifikator Aplikasi';
                            } else if ($row->MVLAB_STATUS == 2) {
                                $status = 'Verifikator Cetak';
                            } else {
                                $status = 'semua';
                            }
                            echo '<tr id="" class="value">';
                            echo '<td id="'. $row->MVLAB_KODE .'" class="value">' . $row->MVLAB_KODE . '</td>';
                            echo '<td id="'. $row->MVLAB_KODE .'" class="value">' . $row->MINS_NAMA . '</td>';
                            echo '<td id="'. $row->MVLAB_KODE .'" class="value">' . $status . '</td>';
                            echo '<td id="'. $row->MVLAB_KODE .'" class="value">' . $row->MPG_NAMA . '</td>';
                            echo '<td id="'. $row->MVLAB_KODE .'" class="value">' . $isaktif . '</td>';
                            echo '</tr>';
                        }
                    }
                   ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="tab-pane" id="orange">
        <div class="row-fluid">
            <div class="control-aksi span9" style="text-align: left;">
                <div class="overlay-protector hide"></div>
                <form id="searchForm">
                <div class="input-prepend">
                    <span class="add-on" style="margin-top: 0; width: 80px;">Instalasi</span>
                    <select id="searchInstalasi" name="search_instalasi" class="input " disabled="">
                        <option value="0403">Laboratorium Klinik</option>
                    </select>
                </div>
                <div class="input-prepend">
                    <span class="add-on" style="margin-top: 0; width: 80px;">Sub Instalasi</span>
                    <select id="searchSubInstalasi" name="search_sub_instalasi">
                        <?php
                        foreach ($list_sub_lab->result() as $row) {
                            echo '<option value="'.$row->MINS_KODE.'">'.$row->MINS_KODE.' '.$row->MINS_NAMA.'</option>';
                        }
                        ?>
                    </select>
                </div>
                <br>
                <div class="input-prepend">
                    <span class="add-on" style="margin-top: 0; width: 80px;">Tahun</span>
                    <select id="cariTahun" name="caritahun">
                        <option value="2020">2020</option>
                        <option selected="selected" value="2021">2021</option>
                        <option value="2022">2022</option>
                        <option value="2023">2023</option>
                    </select>
                </div>
                <div class="input-prepend">
                    <span class="add-on" style="margin-top: 0; width: 80px;">Bulan</span>
                    <select id="cariBulan" name="caribulan">
                        <option selected="selected" value="01">Januari</option>
                        <option value="02">Februari</option>
                        <option value="03">Maret</option>
                        <option value="04">April</option>
                        <option value="05">Mei</option>
                        <option value="06">Juni</option>
                        <option value="07">Juli</option>
                        <option value="08">Agustus</option>
                        <option value="09">September</option>
                        <option value="10">Oktober</option>
                        <option value="11">November</option>
                        <option value="12">Desember</option>
                    </select>
                </div>
                </form>
                <div class="btn-group">
                    <button id="btnTambah" type="button" class="btn btn-medium btn-primary"><i class="fa fa-plus-circle fa-lg"></i>&nbsp;Tambah</button>
                    <button id="btnTampil" type="button" class="btn btn-medium btn-info"><i class="fa fa-list-alt fa-lg"></i>&nbsp;Tampilkan Dokter</button>
                    <button class="btn btn-warning" type="button" id="btn-ubah-lab" <?php echo checkPriviledge('518','E'); ?> ><i class="icon-edit"></i> Ubah</button>
                    <button class="btn btn-danger" type="button" id="btn-hapus-lab" <?php echo checkPriviledge('518','D'); ?> ><i class="icon-trash"></i> Hapus</button>
                </div>
            </div>
        </div>

        <div class="bs-docs-example">
            <table>
                <tbody>
                    <tr>
                        <td style="vertical-align: top;">
                            <form method="post" id="formVerifikatorLab2" action="<?php echo site_url('master/mst_verifikator_lab/save2'); ?>">
                            <div class="row-fluid">
                                <div class="span6">
                                    <div class="control-group">
                                        <label class="control-label" for="inputKodeLab">Kode</label>
                                        <div class="controls">
                                            <input type="hidden" id="aksilab" name="aksilab" disabled="">
                                            <input type="text" id="inputKodeLab" name="kodelab" placeholder="">
                                        </div>
                                    </div>
                                    <div class="control-group">
                                        <label class="control-label" for="inputInstalasiLab" style="display:none">Nama Instalasi</label>
                                        <div class="controls">
                                            <select id="inputInstalasiLab" name="instalasilab" style="width:215px;display:none">
                                                <option selected="selected" value="0403" style="display:none"">Instalasi Laboratorium Klinik</option>
                                            </select>
                                        </div>
                                    </div> 
                                    <div class="control-group">
                                        <label class="control-label" for="inputStatusLab">Status Verifikator Lab</label>
                                        <div class="controls">
                                            <select id="inputStatusLab" name="statuslab" style="width:215px">
                                                <option selected="selected" value="1">Verifikator Aplikasi</option>
                                                <option value="2">Verifikator Cetak</option>
                                                <option value="0">semua</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="control-group">
                                        <label class="control-label" for="inputJenisLab" style="display:none">Jenis Lab Klinik </label>
                                        <div class="controls">
                                            <select id="inputJenisLab" name="jenislab" style="width:215px;display:none"">
                                                <?php
                                                echo '<option value="" style="display:none">- pilih jenis lab -</option>';
                                                foreach ($list_jenislab->result() as $row) {
                                                    echo '<option value="'.$row->RJLK_KODE.'" style="display:none">'.$row->RJLK_KODE.' '.$row->RJLK_NAMA.'</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div> 
                                    <div class="control-group">
                                        <label class="control-label" for="inputNamaPegawaiLab" style="display:none">Nama Pegawai</label>
                                        <div class="controls">
                                            <select id="inputNamaPegawaiLab" name="namapegawailab" style="width:215px;display:none"">
                                                <?php
                                                echo '<option value=" " style="display:none">- pilih pegawai -</option>';
                                                foreach ($list_namapegawai->result() as $row) {
                                                    echo '<option value="'.$row->MPG_KODE.'" style="display:none">'.$row->MPG_NAMA.'</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="control-group">
                                        <label class="control-label" for="inputTanggalLab" style="display:none"">Tanggal</label>
                                        <div class="controls">
                                            <div id="datePickerVerifikatorLab" class="input-append date">
                                                <input type="text" id="inputTanggalLab" name="tanggallab" disabled readonly style="display:none"">
                                                
                                            </div>
                                        </div>
                                    </div>
                                    <div class="control-group">
                                        <label class="control-label" for="inputIsAktifLab">Aktif?</label>
                                        <div class="controls">
                                            <input type="checkbox" id="inputIsAktifLab" name="inputisaktiflab" onChange="setCheckValue(this)">
                                        </div>
                                    </div>
                                    <div class="control-group">
                                        <div class="controls">
                                            <button type="submit" class="btn btn-success" id="btn-submit-lab" disabled>Simpan</button>
                                            <button type="button" class="btn" id="btn-reset-lab" disabled>Reset</button>
                                            <button type="button" class="btn btn-danger" id="btn-batal-lab" disabled>Batal</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </form>

                            <form id="formDaftarDokter">
                                <table id="tabeldokter" class="table table-bordered" style="cursor: pointer;">
                                    <thead>
                                        <tr>
                                            <th style="min-width:200px">Nama Dokter</th>
                                            <th><i class="fa fa-trash-o fa-lg"></i></th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </form>
                            <form id="formNewDokter">
                                <label class="control-label" for="cariDokter">Tambah Dokter</label>
                                <div class="controls">
                                    <select id="cariDokter" name="caridokter" style="width:215px">
                                        <?php
                                        echo '<option value=" ">- pilih pegawai -</option>';
                                        foreach ($list_namapegawai->result() as $row) {
                                            echo '<option value="'.$row->MPG_KODE.'">'.$row->MPG_NAMA.'</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="btn-group" id="actionBtn" >
                                    <button id="btnSimpanDokter" type="button" class="btn btn-medium btn-success"><i class="fa fa-save fa-lg"></i>&nbsp;Simpan</button>
                                    <button id="btnCancelDokter" type="button" class="btn btn-medium btn-danger"><i class="fa fa-ban fa-lg" style="margin-top:-2px"></i>&nbsp;Batal</button>
                                </div>
                            </form>
                        </td>
                        <td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp</td>
                        <td style="vertical-align: top;">
                            <table id="tabelhematologi" class="table table-bordered table-hover" style="cursor: pointer;">
                                <thead>
                                    <tr>
                                        <th colspan="3"><center>HEMATOLOGI</center></th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </td>
                        <td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp</td>
                        <td style="vertical-align: top;">
                            <table id="tabelkimiaklinik" class="table table-bordered table-hover" style="cursor: pointer;">
                                <thead>
                                    <tr>
                                        <th colspan="3"><center>KIMIA KLINIK</center></th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </td>
                        <td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp</td>
                        <td style="vertical-align: top;">
                            <table id="tabelmpi" class="table table-bordered table-hover" style="cursor: pointer;">
                                <thead>
                                    <tr>
                                        <th colspan="3"><center>MPI</center></th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </td>
                        <td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp</td>
                        <td style="vertical-align: top;">
                            <table id="tabeluptd" class="table table-bordered table-hover" style="cursor: pointer;">
                                <thead>
                                    <tr>
                                        <th colspan="3"><center>UPTD</center></th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </td>
                        <td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp</td>
                        <td style="vertical-align: top;">
                            <table id="tabellabicc" class="table table-bordered table-hover" style="cursor: pointer;">
                                <thead>
                                    <tr>
                                        <th colspan="3"><center>LAB ICC</center></th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </td>
                        <td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp</td>
                        <td style="vertical-align: top;">
                            <table id="" class="" style="">
                                <thead>
                                    <tr>
                                        <th colspan="2">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td id="" class="Keterangan" style="background-color:orange"><center>&nbsp&nbsp&nbsp&nbsp</center></td>
                                        <td>&nbspVerifikator Aplikasi</td>
                                    </tr>
                                    <tr>
                                        <td id="" class="Keterangan" style="background-color:yellow"><center>&nbsp&nbsp&nbsp&nbsp</center></td>
                                        <td>&nbspVerifikator Cetak</td>
                                    </tr>
                                    <tr>
                                        <td id="" class="Keterangan" style="background-color:green"><center>&nbsp&nbsp&nbsp&nbsp</center></td>
                                        <td>&nbspVerifikator semua</td>
                                    </tr>
                                    <tr>
                                        <td id="" class="Keterangan" style="background-color:red"><center>&nbsp&nbsp&nbsp&nbsp</center></td>
                                        <td>&nbspNonaktif</td>
                                    </tr>
                                    <tr>
                                        <td id="" class="Keterangan" style="background-color:#B5E5CF"><center>&nbsp&nbsp&nbsp&nbsp</center></td>
                                        <td>&nbspSedang dipilih</td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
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
            clearForm('formVerifikatorLab');
            enableForm('formVerifikatorLab');
            $.ajax({
                type: "get",
                url: "<?php echo site_url('master/mst_verifikator_lab/sekarang'); ?>",
                dataType: 'json',
                success: function (str){
                    $('#inputTanggal').val(str['tanggal']);
                }
            });
            $.ajax({
                type: "get",
                url: "<?php echo site_url('master/mst_verifikator_lab/get_last_kode'); ?>",
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(str['kode']);
                }
            });
            $("#inputKode").prop('disabled', true);
            $('#inputStatus').val('1').change();
            $('#inputNamaPegawai').val('').change();
            $('#inputIsAktif').prop('checked',true);
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            $('#aksi').val('create');
            $('#inputInstalasi').val('').change();
        });
        $(document).on("click", "button#btn-tambah-lab", function() {
            clearForm('formVerifikatorLab2');
            enableForm('formVerifikatorLab2');
            $.ajax({
                type: "get",
                url: "<?php echo site_url('master/mst_verifikator_lab/sekarang'); ?>",
                dataType: 'json',
                success: function (str){
                    $('#inputTanggalLab').val(str['tanggal']);
                }
            });
            $.ajax({
                type: "get",
                url: "<?php echo site_url('master/mst_verifikator_lab/get_last_kode'); ?>",
                dataType: 'json',
                success: function (str){
                    $('#inputKodeLab').val(str['kode']);
                }
            });
            $("#inputKodeLab").prop('disabled', true);
            $('#inputStatusLab').val('1').change();
            //$('#inputNamaPegawaiLab').val('').change();
            $('#inputIsAktifLab').prop('checked',false);
            $("#btn-submit-lab").prop('disabled', false);
            $("#btn-reset-lab").prop('disabled', false);
            $("#btn-batal-lab").prop('disabled', false);
            $('#inputInstalasiLab').val('0403').change();
            $('#inputJenisLab').val('').change();
            $('#aksilab').val('create2');
        });
        
        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('formVerifikatorLab');
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);
                $('#inputKode').prop('readonly', true);
                $('#aksi').val('update');
            }
        });
        $(document).on("click", "button#btn-ubah-lab", function() {
            if($('#inputKodeLab').val()=='') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('formVerifikatorLab2');
                $("#btn-submit-lab").prop('disabled', false);
                $("#btn-reset-lab").prop('disabled', false);
                $("#btn-batal-lab").prop('disabled', false);
                $('#inputKodeLab').prop('readonly', true);
                $('#aksilab').val('update2');
            }
        });
        
        $(document).on("click", "button#btn-hapus", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#inputKode").val();
                confirm = confirm('anda yakin ingin menghapus data ini?');
                if(confirm == true) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id: kode},
                        url: "<?php echo site_url('master/mst_verifikator_lab/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/mst_verifikator_lab'); ?>";
                        }
                    });
                }
            }
        });
        $(document).on("click", "button#btn-hapus-lab", function() {
            if($('#inputKodeLab').val()=='') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#inputKodeLab").val();
                confirm = confirm('anda yakin ingin menghapus data ini?');
                if(confirm == true) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id: kode},
                        url: "<?php echo site_url('master/mst_verifikator_lab/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/mst_verifikator_lab'); ?>";
                        }
                    });
                }
            }
        });
        
        $(document).on("click", "button#btn-reset", function() {
			clearForm('formVerifikatorLab');
        });
        $(document).on("click", "button#btn-reset-lab", function() {
            clearForm('formVerifikatorLab2');
        });
        $(document).on("click", "button#btn-batal", function() {
			clearForm('formVerifikatorLab');
			disableForm('formVerifikatorLab');
			$("#btn-submit").prop('disabled', true);
			$("#btn-reset").prop('disabled', true);
			$("#btn-batal").prop('disabled', true);
            // reset aksi
            $('#aksi').val('');
        });
        $(document).on("click", "button#btn-batal-lab", function() {
            clearForm('formVerifikatorLab2');
            disableForm('formVerifikatorLab2');
            $("#btn-submit-lab").prop('disabled', true);
            $("#btn-reset-lab").prop('disabled', true);
            $("#btn-batal-lab").prop('disabled', true);
            // reset aksi
            $('#aksi').val('');
            $("#formVerifikatorLab2").hide(200);
        });
        $(document).on('click', '#search', function () {
            var key = $('#kataKunci').val();
            if(!key.length) {
                alert('Kata kunci pencarian harap diisi..');
                return false
            } else {
                $.ajax({
                    url: "<?php echo site_url('master/mst_verifikator_lab/search') ?>",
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
            window.location.href = "<?php echo site_url('master/mst_verifikator_lab'); ?>"; 
        });
		$(document).on("keydown", "input,select,textarea", function(event) {
			if(event.keyCode == 13){
				var formInput = $('#formVerifikatorLab').find('input,select,textarea');
				var idx = formInput.index(this);
				if(idx > -1 && (idx+1 < formInput.length)){
					var nextInput = formInput[idx+1];
					while((nextInput.disabled || nextInput.type == "hidden") && (idx+1 < formInput.length)){
						idx++;
						nextInput = formInput[idx+1];
					}
					nextInput.focus();
				}
				return false;
			}
		});
        $(document).on('click', 'td.value',function() {
            var id = $(this).attr('id');
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_verifikator_lab/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(str['kode']);
                    if(str['isAktif'] == '1') {
                        $('#inputIsAktif').prop('checked',true);
                    }else {
                        $('#inputIsAktif').prop('checked',false);
                    }
                    $('#inputInstalasi').val(str['instalasi']).change();
                    $('#inputStatus').val(str['status']);
                    $('#inputNamaPegawai').val(str['namapegawai']).change();
                }
            });
            disableForm('formVerifikatorLab');
            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);
            $('#aksi').val('');
        });
        $(document).on('click', 'td.labisi',function() {
            $("#formVerifikatorLab2").show(200);
            var id = $(this).attr('id');
            $(".oren").css("background-color", "orange");
            $(".kuning").css("background-color", "yellow");
            $(".ijo").css("background-color", "green");
            $(".nonaktif").css("background-color", "red");
            $(".labkosong").css("background-color", "transparent");
            $(this).css("background-color", "#B5E5CF");
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_verifikator_lab/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKodeLab').val(str['kode']);
                    if(str['isAktif'] == '1') {
                        $('#inputIsAktifLab').prop('checked',true);
                    }else {
                        $('#inputIsAktifLab').prop('checked',false);
                    }
                    $('#inputInstalasiLab').val(str['instalasi']).change();
                    $('#inputStatusLab').val(str['status']).change();
                    $('#inputNamaPegawaiLab').val(str['namapegawai']).change();
                    $('#inputTanggalLab').val(str['tanggal']).change();
                    $('#inputJenisLab').val(str['jenislab']).change();
                }
            });
            disableForm('formVerifikatorLab2');
            $("#btn-submit-lab").prop('disabled', true);
            $("#btn-reset-lab").prop('disabled', true);
            $("#btn-batal-lab").prop('disabled', true);
            $('#aksi').val('');
        });
        $(document).on('click', 'td.labkosong',function() {
            //clearForm('formVerifikatorLab2');
            $("#formVerifikatorLab2").show(200);
            enableForm('formVerifikatorLab2');
            var id = $(this).attr('id');
            $(".oren").css("background-color", "orange");
            $(".kuning").css("background-color", "yellow");
            $(".ijo").css("background-color", "green");
            $(".nonaktif").css("background-color", "red");
            $(".labkosong").css("background-color", "transparent");
            $(this).css("background-color", "#B5E5CF");
            $.ajax({
                type: "get",
                url: "<?php echo site_url('master/mst_verifikator_lab/get_last_kode'); ?>",
                dataType: 'json',
                success: function (str){
                    $('#inputKodeLab').val(str['kode']);
                }
            });
            $("#inputKodeLab").prop('disabled', true);
            $('#inputStatusLab').val('1').change();
            $('#inputIsAktifLab').prop('checked',true);
            $('#inputInstalasiLab').val('0403').change();
            var idtr = $(this).closest('tr').attr('id');
            $('#inputJenisLab').val(idtr).change();
            var temp_kode_nama = $('#cariDokter').val();
            //$('#inputNamaPegawaiLab').val(temp_kode_nama).change();
            var temp_tahun = $('#cariTahun').val();
            var temp_bulan = $('#cariBulan').val();
            var temp_tanggal = id.toString();
            var temp_tanggallab = temp_tanggal.concat("-", temp_bulan, "-", temp_tahun);
            $('#inputTanggalLab').val(temp_tanggallab).change();

            $("#btn-submit-lab").prop('disabled', false);
            $("#btn-reset-lab").prop('disabled', false);
            $("#btn-batal-lab").prop('disabled', false);
            $('#aksilab').val('create2');
        });
        $(document).on('click', 'td.daftar-dokter',function() {
            $("#formVerifikatorLab2").hide(200);
            var tahun = $("#cariTahun").val();
            var bulan = $("#cariBulan").val();
            var kodenama = $(this).attr('id');
            $(".daftar-dokter").css("background-color", "transparent");
            $(this).css("background-color", "#B5E5CF");
            $('#inputNamaPegawaiLab').val(kodenama).change();
            var kodelab1=1;
            var kodelab2=2;        
            var kodelab3=3;
            var kodelab4=4;
            var kodelab5=5;
            $(".lab").empty();
            $.ajax({
                url: "<?php echo site_url('master/mst_verifikator_lab/get_verifikator_lab'); ?>",
                type: "post",
                data: {kodenama:kodenama,kodelab:kodelab1,tahun:tahun,bulan:bulan},
                success: function (html){
                    $("#tabelhematologi").append(html);
                }
            });
            $.ajax({
                url: "<?php echo site_url('master/mst_verifikator_lab/get_verifikator_lab'); ?>",
                type: "post",
                data: {kodenama:kodenama,kodelab:kodelab2,tahun:tahun,bulan:bulan},
                success: function (html){
                    $("#tabelkimiaklinik").append(html);
                }
            });
            $.ajax({
                url: "<?php echo site_url('master/mst_verifikator_lab/get_verifikator_lab'); ?>",
                type: "post",
                data: {kodenama:kodenama,kodelab:kodelab3,tahun:tahun,bulan:bulan},
                success: function (html){
                    $("#tabelmpi").append(html);
                }
            });
            $.ajax({
                url: "<?php echo site_url('master/mst_verifikator_lab/get_verifikator_lab'); ?>",
                type: "post",
                data: {kodenama:kodenama,kodelab:kodelab4,tahun:tahun,bulan:bulan},
                success: function (html){
                    $("#tabeluptd").append(html);
                }
            });
            $.ajax({
                url: "<?php echo site_url('master/mst_verifikator_lab/get_verifikator_lab'); ?>",
                type: "post",
                data: {kodenama:kodenama,kodelab:kodelab5,tahun:tahun,bulan:bulan},
                success: function (html){
                    $("#tabellabicc").append(html);
                }
            });
        });
        $(document).on('click', 'td.hapus-dokter',function() {
            var kode = $(this).attr('id');
            var tahun = $("#cariTahun").val();
            var bulan = $("#cariBulan").val();
            confirm = confirm('anda yakin ingin menghapus data dokter ini?');
            if(confirm == true) {
                $.ajax
                ({
                    type: 'post',
                    data: {kode:kode,tahun:tahun,bulan:bulan},
                    url: "<?php echo site_url('master/mst_verifikator_lab/delete_dokter'); ?>",
                    success: function()
                    {
                        window.location.href = "<?php echo site_url('master/mst_verifikator_lab'); ?>";
                    }
                });
            }
        });
        
        $(document).on("click", "button#btnTampil", function() {
            $("#formVerifikatorLab2").hide(200);
            var kodeinstalasi = $("#search_sub_instalasi").val();
            var tahun = $("#cariTahun").val();
            var bulan = $("#cariBulan").val();
            $(".daftar-dokter").empty();
            $(".hapus-dokter").empty();
            $.ajax({
                url: "<?php echo site_url('master/mst_verifikator_lab/nama_dokter'); ?>",
                type: "post",
                data: {kodeinstalasi:kodeinstalasi,tahun:tahun,bulan:bulan},
                success: function (html){
                    $("#tabeldokter").append(html);
                }
            });
        });
        $(document).on("click", "button#btnTambah", function() {
            $("#formNewDokter").show(200);
        });
        $(document).on("click", "button#btnCancelDokter", function() {
            $("#formNewDokter").hide(200);
        });
        $(document).on("click", "button#btnSimpanDokter", function() {
            var html = '<tr id="" class="daftar-dokter"><td id="';
            html += $('#cariDokter').val();
            html += '" class="daftar-dokter">';
            html += $('#cariDokter option:selected').text();
            html += '</td><td id="" class="hapus-dokter"><i class="fa fa-trash-o fa-lg"></i></td></tr>';
            $("#tabeldokter").append(html);
            $("#formNewDokter").hide(200);
        });
        $(function() {
            $('#datePickerVerifikatorLab').datetimepicker({
              format: "dd-MM-yyyy",
              pickTime: false,
            });
        });

        $('#inputInstalasi').select2();
        $('#inputStatus').select2();
        $('#inputNamaPegawai').select2();
        $('#inputStatusLab').select2();
        $('#cariDokter').select2();
        $('a[data-toggle="tab"]').click(function (e) {
            e.preventDefault();
            $(this).tab('show');
        });
        $('a[data-toggle="tab"]').on("shown.bs.tab", function (e) {
            var id = $(e.target).attr("href");
            localStorage.setItem('selectedTab', id)
        });

        var selectedTab = localStorage.getItem('selectedTab');
        if (selectedTab != null) {
            $('a[data-toggle="tab"][href="' + selectedTab + '"]').tab('show');
        }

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
        var group = document.getElementById(id);
		for (var i = 0; i < group.elements.length; i++){
           if ('submit' != group.elements[i].type && 'reset' != group.elements[i].type && 'radio' != group.elements[i].type){
               group.elements[i].checked = false;
               group.elements[i].value = '';
               group.elements[i].selectedIndex = 0;
           }
       }
    }
	function setCheckValue(obj){
		if(obj.checked){
			obj.value = '1';
		}else{
			obj.value = '0';
		}
	}
    window.onload = disableForm('formVerifikatorLab');
    window.onload = disableForm('formVerifikatorLab2');
    window.onload = $("#formNewDokter").hide(200);
    window.onload = $("#formVerifikatorLab2").hide(200);
    window.onload = $.ajax({
        type: "get",
        url: "<?php echo site_url('master/mst_verifikator_lab/last_lab_add'); ?>",
        dataType: 'json',
        success: function (str){
            $('#cariTahun').val(str['tahun']).change();
            $('#cariBulan').val(str['bulan']).change();
            var kodedokter = str['kodedokter'];

            var kodeinstalasi = $("#search_sub_instalasi").val();
            var tahun = $("#cariTahun").val();
            var bulan = $("#cariBulan").val();
            $(".daftar-dokter").empty();
            $(".hapus-dokter").empty();
            $.ajax({
                url: "<?php echo site_url('master/mst_verifikator_lab/nama_dokter_awal'); ?>",
                type: "post",
                data: {kodeinstalasi:kodeinstalasi,tahun:tahun,bulan:bulan,kodedokter:kodedokter},
                success: function (html){
                    $("#tabeldokter").append(html);

                    $("#formVerifikatorLab2").hide(200);
                    var tahun = $("#cariTahun").val();
                    var bulan = $("#cariBulan").val();
                    var kodenama = kodedokter;
                    $(".daftar-dokter").css("background-color", "transparent");
                    $(this).css("background-color", "#B5E5CF");
                    $('#inputNamaPegawaiLab').val(kodenama).change();
                    var kodelab1=1;
                    var kodelab2=2;        
                    var kodelab3=3;
                    var kodelab4=4;
                    var kodelab5=5;
                    $(".lab").empty();
                    $.ajax({
                        url: "<?php echo site_url('master/mst_verifikator_lab/get_verifikator_lab'); ?>",
                        type: "post",
                        data: {kodenama:kodenama,kodelab:kodelab1,tahun:tahun,bulan:bulan},
                        success: function (html){
                            $("#tabelhematologi").append(html);
                        }
                    });
                    $.ajax({
                        url: "<?php echo site_url('master/mst_verifikator_lab/get_verifikator_lab'); ?>",
                        type: "post",
                        data: {kodenama:kodenama,kodelab:kodelab2,tahun:tahun,bulan:bulan},
                        success: function (html){
                            $("#tabelkimiaklinik").append(html);
                        }
                    });
                    $.ajax({
                        url: "<?php echo site_url('master/mst_verifikator_lab/get_verifikator_lab'); ?>",
                        type: "post",
                        data: {kodenama:kodenama,kodelab:kodelab3,tahun:tahun,bulan:bulan},
                        success: function (html){
                            $("#tabelmpi").append(html);
                        }
                    });
                    $.ajax({
                        url: "<?php echo site_url('master/mst_verifikator_lab/get_verifikator_lab'); ?>",
                        type: "post",
                        data: {kodenama:kodenama,kodelab:kodelab4,tahun:tahun,bulan:bulan},
                        success: function (html){
                            $("#tabeluptd").append(html);
                        }
                    });
                    $.ajax({
                        url: "<?php echo site_url('master/mst_verifikator_lab/get_verifikator_lab'); ?>",
                        type: "post",
                        data: {kodenama:kodenama,kodelab:kodelab5,tahun:tahun,bulan:bulan},
                        success: function (html){
                            $("#tabellabicc").append(html);
                        }
                    });
                }
            });
        }
    });
</script>
