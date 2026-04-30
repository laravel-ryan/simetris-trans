
<?php

/**
 * View for Master Virtual Account
 */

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
<!--judul [s]-->
<div class="row-fluid">
    <div class="span8">
        <div class="btn-group">
            <button class="btn btn-inverse"type="button" id="btn-download"  <?php echo checkPriviledge('4303', 'V'); ?> ><i class="icon-white fafa-download"></i>Download Excel</button>
        </div>
    </div>
    <div class="span4"><span class="blinker right">MASTER VIRTUAL ACCOUNT</span></div>
</div>

<!-- <form class="well form-horizontal" method="post" id="formRekening" action="<?php echo site_url('master/mst_virtual_account/save'); ?>">
    <div class="row-fluid">
        <div class="span6">
            <div class="control-group">
                <label class="control-label" for="inputKeterangan">Keterangan Account</label>
                <div class="controls">                    
                    <input type="text" id="inputKeterangan" name="keterangan" placeholder="" disabled />
                </div>
            </div>
            <div class="control-group">
                <input type="hidden" id="aksi" name="aksi" disabled>
                <label class="control-label" for="inputNomor">Nomor Virtual Account</label>
                <div class="controls">
                    <input type="text" id="inputNomor" name="nomor" placeholder="" disabled required readonly><i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputNama">Nama Account</label>
                <div class="controls">
                    <input type="text" id="inputNama" name="nama" placeholder="" disabled />
                </div>
            </div>
        </div>
        <div class="span6">
            <div class="control-group">
                <label class="control-label" for="inputBank">Nama Bank</label>
                <div class="controls">
                    <select name="bank" id="inputBank" disabled/>
                    <?php
                    foreach ($bank->result() as $row) {
                        echo '<option value="' . $row->MBA_KODE . '">' . $row->MBA_NAMA . '</option>';
                    }
                    ?>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputJenis">Jenis Virtual Account</label>
                <div class="controls">
                    <select name="jenis" id="inputJenis" disabled/>
                    <?php
                    foreach ($jenis->result() as $row) {
                        echo '<option value="' . $row->RJVA_KODE . '">' . $row->RJVA_NAMA . '</option>';
                    }
                    ?>
                    </select>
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
    <div class="row-fluid">
        <div class="offset5">
            <button type="submit" class="btn btn-success" id="btn-submit" disabled><i class="icon-ok"></i> Simpan</button>
            <button type="button" class="btn" id="btn-reset" disabled><i class="icon-refresh"></i> Reset</button>
            <button type="button" class="btn btn-danger" id="btn-batal" disabled><i class="icon-remove"></i> Batal</button>
        </div>
    </div>
</form> -->

<div class="bs-docs-example">
    <table id="tableRek" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>Keterangan Account</th>
                <th>Nama Bank</th>
                <th>Nomor Virtual Account</th>
                <th>Nama Account</th>
                <th>Jenis Virtual Account</th>
                <th>Aktif?</th>
            </tr>
        </thead>
        <tbody>
            <?php
                if (!empty($dataRek)) {
                    foreach ($dataRek->result() as $row) {
                        if ($row->MVA_STATUS_BATAL == 1) {
                            $isaktif = '<span class="label label-important">Nonaktif</span>';
                        } else {
                            $isaktif = '<span class="label label-success">Aktif</span>';
                        }
                        echo '<tr id="' . $row->MVA_NO . '" class="value">';
                        echo '<td>' . $row->MVA_KETERANGAN_ACCOUNT . '</td>';
                        echo '<td>' . $row->MBA_NAMA . '</td>';
                        echo '<td>' . $row->MVA_NO . '</td>';
                        echo '<td>' . $row->MVA_NAMA_ACCOUNT . '</td>';
                        echo '<td>' . $row->RJVA_NAMA . '</td>';
                //$strRek .= '<td>' . $this->optStatRek[$row->MREK_STATUS_REK] . '</td>';
                //$strRek .= '<td>' . $this->optJnsRek[$row->MREK_JENIS_REK] . '</td>';
                        echo '<td>' . $isaktif . '</td>';
                        echo '</tr>';
                    }
                }
            ?>
        </tbody>
    </table>
</div>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>

<script type="text/javascript">
    $(document).ready(function() {
        // for pagination & search
        $('#tableRek').dataTable({
            "sDom": "<'row-fluid'<'span6'l><'span6'f>r>t<'row-fluid'<'span6'i><'span6'p>>",
            "sPaginationType": "full_numbers"
        });
        
        // $(document).on("click", "button#btn-tambah", function() {
        //     // remove disabled properties
        //     enableForm('formRekening');
        //     clearForm('formRekening');
        //     $("#btn-submit").prop('disabled', false);
        //     $("#btn-reset").prop('disabled', false);
        //     $("#btn-batal").prop('disabled', false);
        //     $('#inputNomor').prop('readonly', false);

        //     // set aksi
        //     $('#aksi').val('create');
        // });

        // $(document).on("click", "button#btn-ubah", function() {
        //     if ($('#inputNomor').val() == '') {
        //         alert('Pilih dahulu data yang akan diubah');
        //     } else {
        //         enableForm('formRekening');
        //         $("#btn-submit").prop('disabled', false);
        //         $("#btn-reset").prop('disabled', false);
        //         $("#btn-batal").prop('disabled', false);
        //         $('#inputKode').prop('readonly', true);

        //         // set aksi
        //         $('#aksi').val('update');
        //     }
        // });

        // $(document).on("click", "button#btn-hapus", function() {
        //     if ($('#inputNomor').val() == '') {
        //         alert('Pilih dahulu data yang akan dihapus');
        //     } else {
        //         var nomor = $("#inputNomor").val();
        //         confirm = confirm('anda yakin ingin menghapus data ini?');
        //         if (confirm == true) {
        //             $.ajax
        //                     ({
        //                         type: 'post',
        //                         data: {id: nomor},
        //                         url: "<?php echo site_url('master/mst_virtual_account/del'); ?>",
        //                         success: function()
        //                         {
        //                             window.location.href = "<?php echo site_url('master/mst_virtual_account'); ?>";
        //                         }
        //                     });
        //         }
        //     }
        // });

        // $(document).on("click", "button#btn-reset", function() {
        //     clearForm('formRekening');
        // });

        // $(document).on("click", "button#btn-batal", function() {
        //     clearForm('formRekening');
        //     disableForm('formRekening');
        //     $("#btn-submit").prop('disabled', true);
        //     $("#btn-reset").prop('disabled', true);
        //     $("#btn-batal").prop('disabled', true);
        //     // reset aksi
        //     $('#aksi').val('');
        // });

        // $(document).on('click', 'tr.value', function() {
        //     var id = $(this).attr('id');
        //     disableForm('formRekening');
        //     $("#btn-submit").prop('disabled', true);
        //     $("#btn-reset").prop('disabled', true);
        //     $("#btn-batal").prop('disabled', true);
        //     // set aksi
        //     $('#aksi').val('');

        //     $.ajax({
        //         type: "post",
        //         url: "<?php echo site_url('master/mst_virtual_account/get_form_values'); ?>",
        //         data: {id: id},
        //         dataType: 'json',
        //         success: function(str) {
        //             $('#inputNomor').val(id);
        //             if (str['isAktif'] === '0') {
        //                 $('#inputIsAktif').prop('checked', true);
        //             } else {
        //                 $('#inputIsAktif').prop('checked', false);
        //             }
        //             $('#inputKeterangan').val(str['keterangan']);
        //             $('#inputBank').val(str['bank']);
        //             $('#inputNama').val(str['nama']);
        //             $('#inputJenis').val(str['jenis']);
        //             // $('#inputStatus').val(str['status']);
        //             // $('#inputJenis').val(str['jenis']);
        //         }
        //     });
        // });

        $(document).on('click', '#search', function() {
            var key = $('#kataKunci').val();
            if (!key.length) {
                alert('Kata kunci pencarian harap diisi..');
                return false
            } else {
                $.ajax({
                    url: "<?php echo site_url('master/mst_virtual_account/search') ?>",
                    type: 'post',
                    data: {key: key},
                    success: function(html) {
                        $(".value").empty();
                        $("#tableRek").append(html);
                    }
                });
            }
        });

        $(document).on('click', '#refresh', function() {
            window.location.href = "<?php echo site_url('master/mst_virtual_account'); ?>";
        });

        $(document).on("keydown", "input,select,textarea", function(event) {
            if (event.keyCode == 13) {
                var formInput = $('#formRekening').find('input,select,textarea');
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

        $(document).on("click", "button#btn-download", function(e){
            var urldownload = "<?php echo site_url('master/mst_virtual_account/export_excel'); ?>";
            $.fileDownload(urldownload, {
                preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
                failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>"
            });
            return false;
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

    window.onload = disableForm('formRekening');
</script>
