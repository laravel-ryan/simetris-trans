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

    th { font-size: 10.5px; }
    td { font-size: 9.5px; }
</style>

<h4>Manajemen Kamar Covid RS</h4>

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
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('517','A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('517','E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('517','D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" method="post" id="formKamarCovid" action="<?php echo site_url('master/map_kamar_covid_rs/save'); ?>">
    <div class="row-fluid">
        <div class="span6">
            <div class="control-group">
                <label class="control-label" for="inputKode" id="inputLabel">Kode</label>
                <div class="controls" id="controlLabel">
                    <input type="hidden" id="aksi" name="aksi" disabled>
                    <input type="text" id="inputKode" name="kode" placeholder="" disabled>
                    <i class="fa fa-asterisk" id="iconRequired"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputAlamat" id="inputLabel">Mulai Tanggal</label>
                <div class="controls" id="controlLabel">
                    <div id="divMulaiTanggal" class="input-append date">
                        <input class="tanggal classTgl clockdate" data-format="dd-mm-yyyy" type="text" name="mulaitanggal" id="inputMulaiTanggal" />
                        <span class="add-on" style="margin-top: 0; padding: 3px 3px 5px 6px;">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar" style="margin: unset;"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputJenisKamar" id="inputLabel">Jenis Kamar</label>
                <div class="controls" id="controlLabel">
                    <select name="jeniskamar" id="inputJenisKamar" disabled>
                        <?php
                            echo '<option value="" selected>...</option>';
                            if (!empty($jeniskamar)) {
                                foreach ($jeniskamar as $row) {
                                    if($row->RJKK_ISAKTIF == '1') {
                                        echo '<option value="' . $row->RJKK_KODE . '">' . $row->RJKK_NAMA . ' - ' . $row->RJKK_KODE . '</option>';
                                    } else {
                                        echo '<option value="' . $row->RJKK_KODE . '" disabled="disabled">' . $row->RJKK_NAMA . ' - ' . $row->RJKK_KODE . '</option>';
                                    }
                                }
                            }
                        ?>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputRuangRawat" id="inputLabel">Ruang Rawat</label>
                <div class="controls" id="controlLabel">
                    <select name="ruangrawat" id="inputRuangRawat" disabled>
                        <?php
                            echo '<option value="" selected>...</option>';
                            if (!empty($ruangrawat)) {
                                foreach ($ruangrawat as $row) {
                                    echo '<option value="' . $row->MSR_KODE . '">' . $row->MSR_NAMA . ' - ' . $row->MSR_KODE . '</option>';
                                }
                            }
                        ?>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputKamarRawat" id="inputLabel">Kamar Rawat</label>
                <div class="controls" id="controlLabel">
                    <?php showDropdownKamarRawat(); ?>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputBedRawat" id="inputLabel">Bed Rawat</label>
                <div class="controls" id="controlLabel">
                    <?php showDropdownAllBedRawat('name="bedrawat" id="inputBedRawat"'); ?>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="isAktif" id="inputLabel">Aktif?</label>
                <div class="controls" id="controlLabel" style="padding-top: 5px;">
                    <input type="checkbox" id="inputIsAktif" name="isaktif" onChange="setCheckValue(this)">
                </div>
            </div>
        </div>
    </div>
    <div class="row-fluid">
        <div class="control-group">
            <div class="offset4">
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
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
        <tr>
            <th>Kode</th>
            <th>Mulai Tanggal</th>
            <th>Jenis Kamar Kemkes</th>
            <th>Ruang Rawat</th>
            <th>Kamar Rawat</th>
            <th>Bed Rawat</th>
            <th>Aktif?</th>
        </tr>
        </thead>
        <tbody>
        <?php
        if (!empty($kamarcovid)) {
            foreach ($kamarcovid as $row) {
                if ($row->MKCR_ISAKTIF == '0') {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }

                echo '<tr id="' . $row->MKCR_ID . '" class="value">';
                echo '<td>' . $row->MKCR_ID . '</td>';
                echo '<td>' . $row->MKCR_TGL_MULAI . '</td>';
                echo '<td>' . $row->RJKK_NAMA . '</td>';
                echo '<td>'  . $row->MSR_NAMA . '</td>';
                echo '<td>' . $row->MKRWT_NAMA . '</td>';
                echo '<td>' . $row->MBRWT_NO . '</td>';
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
        $('table#list-data').dataTable().fnDestroy();
        $('table#list-data').dataTable({
            "aLengthMenu": [[5, 10, 25, 50, 100], [5, 10, 25, 50, 100]],
            "sDom": "<'row-fluid'<'span6'l><'span6'f>r>t<'row-fluid'<'span6'i><'span6'p>>",
            "sPaginationType": "full_numbers",
            "iDisplayLength": 20,
            "sWrapper": "dataTables_wrapper form-inline"
        });

        $('#divMulaiTanggal').datetimepicker({
            format: 'dd-MM-yyyy',
            language: 'pt-BR',
            autoclose: true
        });

        $('#inputJenisKamar').select2({
            width: $('#inputKode').width() + 13
        });

        $('#inputRuangRawat').select2({
            width: $('#inputKode').width() + 13
        });

        $('#inputKamarRawat').select2({
            width: $('#inputKode').width() + 13
        });

        $(document).on('change', '#inputRuangRawat', function () {
           var val = $('#inputRuangRawat').val();
           if (val.length) {
               $.ajax({
                   url: "<?php echo site_url('master/map_kamar_covid_rs/load_kamar_rawat') ?>",
                   type: 'POST',
                   data: {key: val, type: ''},
                   beforeSend: function () {
                       $("#inputKamarRawat").select2('val', '');
                       $("#inputKamarRawat").empty();
                   },
                   success: function (html) {
                       $("#inputKamarRawat").append(html);
                   }
               });
           }
        });

        $(document).on('change', '#inputKamarRawat', function () {
            var val = $('#inputKamarRawat').val();
            if (val.length) {
                $.ajax({
                    url: "<?php echo site_url('master/map_kamar_covid_rs/load_bed_rawat') ?>",
                    type: 'POST',
                    data: {key: val, type: ''},
                    beforeSend: function () {
                        $("#inputBedRawat").empty();
                    },
                    success: function (html) {
                        $("#inputBedRawat").append(html);
                    }
                });
            }
        });

        $(document).on("click", "button#btn-tambah", function() {
            // remove disabled properties
            enableForm('formKamarCovid');
            clearForm('formKamarCovid');
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            $('#inputKode').prop('readonly', true);

            // set aksi
            $('#aksi').val('create');
        });

        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputKode').val()==='') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('formKamarCovid');
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);
                $('#inputKode').prop('readonly', true);

                // set aksi
                $('#aksi').val('update');
            }
        });

        $(document).on("click", "button#btn-hapus", function() {
            if($('#inputKode').val()==='') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#inputKode").val();
                var linkFile = $("#logoHidden").val();
                confirm = confirm('anda yakin ingin menghapus data ini?');
                if(confirm === true) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id: kode, linkFile},
                        url: "<?php echo site_url('master/map_kamar_covid_rs/delete'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/map_kamar_covid_rs'); ?>";
                        }
                    });
                }
            }
        });

        $(document).on("click", "button#btn-reset", function() {
            clearForm('formKamarCovid');
        });

        $(document).on("click", "button#btn-batal", function() {
            clearForm('formKamarCovid');
            disableForm('formKamarCovid');
            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);
            // reset aksi
            $('#aksi').val('');

        });

        $(document).on('click', 'tr',function() {
            var id = $(this).attr('id');
            disableForm('formKamarCovid');
            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);
            // set aksi
            $('#aksi').val('');

            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/map_kamar_covid_rs/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    console.log(str);
                    $('#inputKode').val(id);
                    if(str['isaktif'] === '1'){
                        $('#inputIsAktif').prop('checked',true);
                    }else{
                        $('#inputIsAktif').prop('checked',false);
                    }

                    $('#inputMulaiTanggal').val(str['mulaitanggal']);
                    $('#inputJenisKamar').select2('val', str['jeniskamar']);
                    $('#inputRuangRawat').select2('val', str['ruangrawat']);
                    $('#inputKamarRawat').select2('val', str['kamarrawat']);
                    $('#inputBedRawat').val(str['bedrawat']);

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
                    url: "<?php echo site_url('master/map_kamar_covid_rs/search') ?>",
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
            window.location.href = "<?php echo site_url('master/map_kamar_covid_rs'); ?>";
        });

        $(document).on("keydown", "input,select,textarea", function(event) {
            if(event.keyCode === 13){
                var formInput = $('#formKamarCovid').find('input,select,textarea');
                var idx = formInput.index(this);
                if(idx > -1 && (idx+1 < formInput.length)){
                    var nextInput = formInput[idx+1];
                    while((nextInput.disabled || nextInput.type === "hidden") && (idx+1 < formInput.length)){
                        idx++;
                        nextInput = formInput[idx+1];
                    }
                    nextInput.focus();
                }
                return false;
            }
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
        var group = document.getElementById(id);
        for (var i = 0; i < group.elements.length; i++){
            if ('submit' !== group.elements[i].type && 'reset' !== group.elements[i].type && 'radio' !== group.elements[i].type){
                group.elements[i].checked = false;
                group.elements[i].value = '';
                group.elements[i].selectedIndex = 0;
            }
        }

        $('#inputJenisKamar').select2('val', '');
        $('#inputRuangRawat').select2('val', '');
        $('#inputKamarRawat').select2('val', '');
    }

    function setCheckValue(obj){
        if(obj.checked){
            obj.value = '1';
        }else{
            obj.value = '0';
        }
    }

    window.onload = disableForm('formKamarCovid');
</script>


