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

<style>
    .tanggal {
        width:60px;
        margin-top: 5px;
    }
    .formInput .control-group {
        margin: 3px;
    }
</style>    

<!--judul [s]-->
<div class="row-fluid">
    <div class="span8">
        <div class="btn-group">
            <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('516', 'A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
            <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('516', 'E'); ?> ><i class="icon-edit"></i> Ubah</button>
            <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('516', 'D'); ?> ><i class="icon-trash"></i> Hapus</button>
        </div>
    </div>
    <div class="span4"><span class="blinker right">MAPPING REKENING UNIT</span></div>
</div>
<!--judul [e]-->

<form class="well form-horizontal" method="post" id="formRekUnit" action="<?php echo site_url('master/map_rek_unit/save'); ?>">
    <div class="row-fluid formInput">
        <div class="span5">
            <input type="hidden" id="aksi" name="aksi">
            <input type="hidden" id="inputKode" name="kode" placeholder="">
            <div class="control-group">
                <label class="control-label" for="inputOpsi">Opsi</label>
                <div class="controls">
                    <select name="opsi" id="inputOpsi">
                        <option value="1">INSTALASI</option>
                        <option value="2">RUANG RAWAT</option>
                    </select>
                </div>
            </div>
            <div class="control-group" id="rekUnit">
                <label class="control-label" for="instalasi">Unit Instalasi</label>
                <div class="controls">
                    <?php showDropdownInstalasi() ?> <i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group" id="rekRuang" style="display:none">
                <label class="control-label" for="inputRuang">Ruang Rawat</label>
                <div class="controls">
                    <?php showDropdownMasterRuang() ?> <i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputRekening">Rekening</label>
                <div class="controls">
                    <?php showDropdownMasterRekening(true) ?> <i class="icon-asterisk"></i>
                </div>
            </div>
        </div>
        <div class="span5">
            <div class="control-group">
                <label class="control-label" for="inputNoUrut">No. Urut</label>
                <div class="controls">
                    <input type="text" id="inputNoUrut" name="noUrut" value="1" maxlength="2" disabled required> <i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputNoUrut">Tanggal Berlaku</label>
                <div class="controls">
                    <div id="divTanggalAwal" class="input-append date">
                        <input class="tanggal classTgl clockdate" data-format="dd-MM-yyyy" type="text" name="inputTglAwal" id="inputTglAwal"/>
                        <span class="add-on">
                            <i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
                        </span>
                    </div>
                    &nbsp;s/d&nbsp;
                    <div id="divTanggalAkhir" class="input-append date">
                        <input class="tanggal classTgl clockdate" data-format="dd-MM-yyyy" type="text" name="inputTglAkhir" id="inputTglAkhir"/>
                        <span class="add-on">
                            <i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="isAktif">Aktif?</label>
                <div class="controls">
                    <input type="checkbox" id="inputIsAktif" name="isAktif" onChange="setCheckValue(this)">
                </div>
            </div>
        </div>
    </div>
    <br>
    <div class="row-fluid">
        <div class="offset3">
            <div class="control-group">
                <div class="controls">
                    <button type="submit" class="btn btn-success" id="btn-submit" disabled><i class="icon-ok"></i> Simpan</button>
                    <button type="button" class="btn btn-info" id="btn-reset" disabled><i class="icon-refresh"></i> Reset</button>
                    <button type="button" class="btn btn-danger" id="btn-batal" disabled><i class="icon-remove"></i> Batal</button>
                </div>
            </div>
        </div>
    </div>
</form>

<div class="bs-docs-example">
    <table id="tableRek" class="table table-bordered table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Unit Instalasi</th>
                <th>Ruang</th>
                <th>Rekening</th>
                <th>Opsi</th>
                <th>No. Urut</th>
                <th>Tgl Awal</th>
                <th>Tgl Akhir</th>
                <th>Aktif?</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($map)) {
                foreach ($map->result() as $row) {
                    if ($row->MRUNIT_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
                    if ($row->MRUNIT_OPSI == 2) {
                        $opsi = 'RUANG RAWAT';
                    } else {
                        $opsi = 'INSTALASI';
                    }
                    echo '<tr id="' . $row->MRUNIT_ID . '" class="value">';
                    echo '<td>' . $row->MRUNIT_ID . '</td>';
                    echo '<td>' . $row->MINS_NAMA . '</td>';
                    echo '<td>' . $row->MSR_NAMA . '</td>';
                    echo '<td>' . $row->MREK_NOREK . ' - ' . $row->MBA_NAMA . '</td>';
                    echo '<td>' . $opsi . '</td>';
                    echo '<td>' . (!empty($row->MRUNIT_NOURUT) ? $row->MRUNIT_NOURUT : 1) . '</td>';
                    echo '<td>' . $row->TGL_AWAL . '</td>';
                    echo '<td>' . $row->TGL_AKHIR . '</td>';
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
        
        $('#divTanggalAwal').datetimepicker({
            language: 'pt-BR',
            autoclose: true
        });

        $('#divTanggalAkhir').datetimepicker({
            language: 'pt-BR',
            autoclose: true
        });
        
        $('#inputTglAwal').val(getServerDate());
        var picker = $('#divTanggalAwal').data('datetimepicker');
        picker.setDate(getServerDate());
        $('#inputTglAkhir').val(getServerDate());
        var picker2 = $('#divTanggalAkhir').data('datetimepicker');
        picker2.setDate(getServerDate());
        
        // for pagination & search
        $('#tableRek').dataTable({
            "sDom": "<'row-fluid'<'span6'l><'span6'f>r>t<'row-fluid'<'span6'i><'span6'p>>",
            "sPaginationType": "full_numbers"
        });
        
        $(document).on("click", "button#btn-tambah", function() {
            // remove disabled properties
            enableForm('formRekUnit');
            clearForm('formRekUnit');
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            $('#inputTglAwal').val(getServerDate());
            var picker = $('#divTanggalAwal').data('datetimepicker');
            picker.setDate(getServerDate());
            $('#inputTglAkhir').val(getServerDate());
            var picker2 = $('#divTanggalAkhir').data('datetimepicker');
            picker2.setDate(getServerDate());

            // set aksi
            $('#aksi').val('create');
        });

        $(document).on("click", "button#btn-ubah", function() {
            if ($('#inputKode').val() == '') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('formRekUnit');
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
                confirm = confirm('anda yakin ingin menghapus data ini?');
                if (confirm == true) {
                    $.ajax
                            ({
                                type: 'post',
                                data: {id: kode},
                                url: "<?php echo site_url('master/map_rek_unit/del'); ?>",
                                success: function()
                                {
                                    window.location.href = "<?php echo site_url('master/map_rek_unit'); ?>";
                                }
                            });
                }
            }
        });

        $(document).on("click", "button#btn-reset", function() {
            clearForm('formRekUnit');
        });

        $(document).on("click", "button#btn-batal", function() {
            clearForm('formRekUnit');
            disableForm('formRekUnit');
            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);

            // reset aksi
            $('#aksi').val('');
        });

        $(document).on('click', 'tr.value', function() {
            var id = $(this).attr('id');
            disableForm('formRekUnit');
            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);
            // set aksi
            $('#aksi').val('');

            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/map_rek_unit/get_form_values'); ?>",
                data: {id: id},
                dataType: 'json',
                success: function(str) {
                    $('#inputKode').val(id);
                    if (str['isAktif'] === '1') {
                        $('#inputIsAktif').prop('checked', true);
                    } else {
                        $('#inputIsAktif').prop('checked', false);
                    }
                    $('#inputRuang').val(str['ruang']);
                    $('#inputRekening').val(str['rekening']);
                    $('#inputOpsi').val(str['opsi']);
                    $('#inputNoUrut').val(str['noUrut']);
                    if (str['opsi'] === '1') { //rekening instalasi
                        $('#rekUnit').show();
                        $('#rekRuang').hide();
                        $('#inputRuang').val('');
                        $('#instalasi').val(str['instalasi']);
                    } else { //rekening ruang rawat
                        $('#instalasi').val('');
                        $('#inputRuang').val(str['ruang']);
                        $('#rekUnit').hide();
                        $('#rekRuang').show();
                    }
                    $('#inputTglAwal').val(str['tglAwal']);
                    var picker = $('#divTanggalAwal').data('datetimepicker');
                    picker.setDate(str['tglAwal']);
                    $('#inputTglAkhir').val(str['tglAkhir']);
                    var picker2 = $('#divTanggalAkhir').data('datetimepicker');
                    picker2.setDate(str['tglAkhir']);

                }
            });
        });

        $(document).on('click', '#search', function() {
            var key = $('#kataKunci').val();
            if (!key.length) {
                alert('Kata kunci pencarian harap diisi..');
                return false
            } else {
                $.ajax({
                    url: "<?php echo site_url('master/map_rek_unit/search') ?>",
                    type: 'post',
                    data: {key: key},
                    success: function(html) {
                        $(".value").empty();
                        $("#list-data").append(html);
                    }
                });
            }
        });

        $(document).on('click', '#refresh', function() {
            window.location.href = "<?php echo site_url('master/map_rek_unit'); ?>";
        });

        $(document).on("keydown", "input,select,textarea", function(event) {
            if (event.keyCode == 13) {
                var formInput = $('#formRekUnit').find('input,select,textarea');
                var idx = formInput.index(this);
                if (idx > -1 && (idx + 1 < formInput.length)) {
                    var nextInput = formInput[idx + 1];
                    while ((nextInput.disabled || nextInput.type == "hidden") && (idx + 1 < formInput.length)) {
                        idx++;
                        nextInput = formInput[idx + 1];
                    }
                    nextInput.focus();
                }
                return false;
            }
        });

        $(document).on('change', '#inputOpsi', function() {
            if($(this).val() === '1') { //rekening instalasi
                $('#rekUnit').show();
                $('#rekRuang').hide();
                $('#inputRuang').val('');
            } else { //rekening ruang rawat
                $('#rekUnit').hide();
                $('#rekRuang').show();
                $('#instalasi').val('0');
            }
        });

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
        for (var i = 0; i < group.elements.length; i++) {
            if ('submit' != group.elements[i].type && 'reset' != group.elements[i].type && 'radio' != group.elements[i].type) {
                group.elements[i].checked = false;
                group.elements[i].value = '';
                group.elements[i].selectedIndex = 0;
            }
        }
    }

    function setCheckValue(obj) {
        if (obj.checked) {
            obj.value = '1';
        } else {
            obj.value = '0';
        }
    }

    window.onload = disableForm('formRekUnit');
</script>
