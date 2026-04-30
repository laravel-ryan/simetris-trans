<h4>Manajemen Wilayah</h4>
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
<form class="well form-horizontal" method="POST" action="<?php echo site_url('referensi/ref_wilayah/save'); ?>" id="formWilayah">
    <div class="control-group">
        <label class="control-label" for="kode">Kode</label>
        <div class="controls">
            <input type="hidden" name="aksi" id="aksi">
            <input type="hidden" name="tw" id="tw" title="pr" value="pr">
            <input type="hidden" name="cw" id="cw">
            <input type="hidden" name="rkey" id="rkey">
            <input type="text" name="kode" id="inputKode" disabled required><i class="icon-asterisk"></i>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="nama">Nama</label>
        <div class="controls">
            <input type="text" name="nama" id="inputNama" disabled required><i class="icon-asterisk"></i>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label" for="aktif">Aktif?</label>
        <div class="controls">
            <input type="checkbox" name="aktif" id="inputAktif" disabled>
        </div>
    </div>
    <div class="control-group">
        <div class="controls">
            <button type="submit" id="inputSubmit" class="btn btn-success" disabled>Simpan</button>
        </div>
    </div>
</form>
<div class="bs-docs-example">
    <!--<form method="POST" action="<?php // echo site_url('referensi/ref_wilayah/search');                  ?>">-->
    <!--        <form method="POST" action="#">-->
    <select name="wilayah" id="selectWilayah">
        <option value="1">Propinsi</option>
        <option value="2">Kota/Kabupaten</option>
        <option value="3">Kecamatan</option>
        <option value="4">Kelurahan</option>
    </select>
    <input class="input-medium" id="kataKunci" placeholder="Cari Wilayah" type="text" name="kata_kunci">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
    <!--        </form>-->
    <ul id="myTab" class="nav nav-tabs">
        <li class="active"><a href="#tab-propinsi" data-toggle="tab" id="pr">Propinsi</a></li>
        <li><a href="#tab-kota" data-toggle="tab" id="ko">Kabupaten/Kota</a></li>
        <li><a href="#tab-kecamatan" data-toggle="tab" id="kc">Kecamatan</a></li>
        <li><a href="#tab-kelurahan" data-toggle="tab" id="kl">Kelurahan</a></li>
    </ul>
    <div id="myTabContent" class="tab-content">
        <div class="tab-pane fade in active" id="tab-propinsi">
            <table id="list-propinsi" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
                <thead>
                <th>Kode</th>
                <th>Nama</th>
                <th>Aktif?</th>
                </thead>
                <?php
//                foreach ($propinsi as $row) {
//                    if ($row->RPR_ISAKTIF == 0) {
//                        $isaktif = '<span class="label label-important">Nonaktif</span>';
//                    } else {
//                        $isaktif = '<span class="label label-success">Aktif</span>';
//                    }
//                    echo '<tr id="' . $row->RPR_KODE . '" class="propinsi">';
//                    echo '<td>' . $row->RPR_KODE . '</td>';
//                    echo '<td>' . $row->RPR_NAMA . '</td>';
//                    echo '<td>' . $isaktif . '</td>';
//                    echo '</tr>';
//                }
                while ($row = oci_fetch_array($propinsi, OCI_RETURN_LOBS)) {
                    if ($row['RPR_ISAKTIF'] == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
                    echo '<tr id="' . $row['RPR_KODE'] . '" class="propinsi">';
                    echo '<td>' . $row['RPR_KODE'] . '</td>';
                    echo '<td>' . $row['RPR_NAMA'] . '</td>';
                    echo '<td>' . $isaktif . '</td>';
                    echo '</tr>';
                }
                ?>
            </table>
        </div>
        <div class="tab-pane fade" id="tab-kota">
            <table id="list-kota" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
                <thead>
                <td>silakan pilih propinsi lebih dahulu</td>
                </thead>
            </table>
        </div>
        <div class="tab-pane fade" id="tab-kecamatan">
            <table id="list-kecamatan" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
                <thead>
                <td>silakan pilih kabupaten/kota lebih dahulu</td>
                </thead>
            </table>
        </div>
        <div class="tab-pane fade" id="tab-kelurahan">
            <table id="list-kelurahan" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
                <thead>
                <td>silakan pilih kecamatan lebih dahulu</td>
                </thead>
            </table>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function()
    {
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
        $('#list-propinsi').tablePagination(options);
        var del_url = '';
        // get data kota from propinsi
        $(document).on("click", ".propinsi", function()
        {
            var id = $(this).attr('id');
            var post_url = "<?php echo site_url('referensi/ref_wilayah/get_kotakab'); ?>/" + id;
            del_url = "<?php echo site_url('referensi/ref_wilayah/del_propinsi'); ?>/" + id;
            // ajax to display table
            $.ajax
            ({
                type: "POST",
                url: post_url,
                cache: false,
                success: function(html)
                {   
                    $("#list-kota").empty();
                    $(".tab-content #list-kota").append(html);
                    $('#list-kota').tablePagination(options);
                }
            });
                
            var post_url_form = "<?php echo site_url('referensi/ref_wilayah/get_propinsi_json'); ?>/"+ id;
            // ajax to display form value
            setFormValues(post_url_form);
        });
        // get data kecamatan from kota
        $(document).on("click", ".kota", function()
        {
            var id = $(this).attr('id');
            var post_url = "<?php echo site_url('referensi/ref_wilayah/get_kecamatan'); ?>/" + id;
            del_url = "<?php echo site_url('referensi/ref_wilayah/del_kotakab'); ?>/" + id;
            //
            $.ajax
            ({
                type: "POST",
                url: post_url,
                cache: false,
                success: function(html)
                {   
                    $("#list-kecamatan").empty();
                    $(".tab-content #list-kecamatan").append(html);
                    $('#list-kecamatan').tablePagination(options);
                }
            });
                
            var post_url_form = "<?php echo site_url('referensi/ref_wilayah/get_kotakab_json'); ?>/"+ id;
            // ajax to display form value
            setFormValues(post_url_form);
        });
        // get data kecamatan from kota
        $(document).on("click", ".kecamatan", function()
        {
            var id = $(this).attr('id');
            //            var dataString = 'id='+ id;
            var post_url = "<?php echo site_url('referensi/ref_wilayah/get_kelurahan'); ?>/" + id;
            del_url = "<?php echo site_url('referensi/ref_wilayah/del_kecamatan'); ?>/" + id;
            //
            $.ajax
            ({
                type: "POST",
                url: post_url,
                cache: false,
                success: function(html)
                {   
                    $("#list-kelurahan").empty();
                    $(".tab-content #list-kelurahan").append(html);
                    $('#list-kelurahan').tablePagination(options);
                }
            });
                
            var post_url_form = "<?php echo site_url('referensi/ref_wilayah/get_kecamatan_json'); ?>/"+ id;
            // ajax to display form value
            setFormValues(post_url_form);
        });
        $(document).on("click", ".kelurahan", function()
        {
            var id = $(this).attr('id');
            var post_url_form = "<?php echo site_url('referensi/ref_wilayah/get_kelurahan_json'); ?>/"+ id;
            del_url = "<?php echo site_url('referensi/ref_wilayah/del_kelurahan'); ?>/" + id;
            // ajax to display form value
            setFormValues(post_url_form);
        });
        
        function setFormValues(urlPost) {
            $.ajax
            ({
                url: urlPost,
                dataType: 'json',
                success: function(data)
                {   
                    $("#inputKode").val(data.KODE);
                    $("#inputNama").val(data.NAMA);
                    // set cw
                    $('#cw').val(data.KODE);
                    $('#rkey').val(data.RKODE)
                    if(data.ISAKTIF == 1) {
                        $('#inputAktif').prop('checked',true);
                    } else {
                        if($('#inputAktif').attr('checked',true))
                            $('#inputAktif').prop('checked',false);
                    }
                }
            });
        }
        
        $(document).on("click", "button#btn-tambah", function() {
            // remove disabled properties
            $("#inputKode").prop("disabled", false);
            $("#inputNama").prop("disabled", false);
            $("#inputAktif").prop("disabled", false);
            $("#inputSubmit").prop("disabled", false);
            
            // set empty values
            $("#inputKode").val('');
            $("#inputNama").val('');
            
            // set aksi
            $('#aksi').val('create');
        });
        
        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                $("#inputKode").prop("disabled", false);
                $("#inputNama").prop("disabled", false);
                $("#inputAktif").prop("disabled", false);
                $("#inputSubmit").prop("disabled", false);
                
                // set aksi
                $('#aksi').val('update');
            }
        });
        
        $(document).on("click", "button#btn-hapus", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                id_del = $('#inputKode');
                tw = $('#tw').attr('title');
                kode = $("#inputKode").val();
                confirm = confirm('anda yakin ingin menghapus data ini?');
                if(confirm == true) {
                    $.ajax
                    ({
                        url: "<?php echo site_url('referensi/ref_wilayah/del'); ?>/"+tw+"/"+kode,
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('referensi/ref_wilayah'); ?>";
                        }
                    });
                }
            }
        });
        
        $(document).on("click", "#pr", function() {
            // set tw
            $('#tw').val('pr');
            $('#tw').attr('title','pr');
        });
        $(document).on("click", "#ko", function() {
            // set tw
            $('#tw').val('ko');
            $('#tw').attr('title','ko');
        });
        $(document).on("click", "#kc", function() {
            // set tw
            $('#tw').val('kc');
            $('#tw').attr('title','kc');
        });
        $(document).on("click", "#kl", function() {
            // set tw
            $('#tw').val('kl');
            $('#tw').attr('title','kl');
        });
        
        $(document).on("click", "#search", function() {
            selected_wilayah = $('#selectWilayah option:selected').val();
            key = $('#kataKunci').val();
            if(key == '') {
                alert('Kata kunci pencarian harap diisi..');
                return false
            }
            else {
                $.ajax({
                    url: "<?php echo site_url('referensi/ref_wilayah/search'); ?>",
                    data: {wilayah: selected_wilayah, key: key},
                    type: "POST",
                    cache: false,
                    success: function(html)
                    {   
                        if(selected_wilayah == 2) {
                            $("#list-kota").empty();
                            $('#ko').click();
                            $(".tab-content #list-kota").append(html);
                        } else if(selected_wilayah == 3) {
                            $("#list-kecamatan").empty();
                            $('#kc').click();
                            $(".tab-content #list-kecamatan").append(html);
                        } else if(selected_wilayah == 4) {
                            $("#list-kelurahan").empty();
                            $('#kl').click();
                            $(".tab-content #list-kelurahan").append(html);
                        } else {
                            $("#list-propinsi").empty();
                            $('#pr').click();
                            $(".tab-content #list-propinsi").append(html);
                        }
                    }
                }); // end of ajax
            }
        });
        
        $(document).on('click', '#refresh', function() {
            window.location.href = "<?php echo site_url('referensi/ref_wilayah'); ?>";
        });
    }); //end of document
</script>