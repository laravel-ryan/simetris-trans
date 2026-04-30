<h4>Manajemen Master PPK dan RS</h4>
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

<style>
    .uppercase {
        text-transform: uppercase;
    }

    body {
        /*padding-bottom: 10px;*/
    }

    .handsontable .currentRow {
        /*background-color: rgba(82, 168, 236, 0.8);*/
        /*background-color: rgba(203, 77, 53, 0.98);*/
        background-color: rgba(186, 74, 222, 0.88) !important
    }

    .init-top {
        margin-top: -239px !important;
    }

    div.wrapper-judul {
        background-color: #333;
        color: #FFFFFF;
        margin: 0px;
        text-align: justify;
        /*width: 1250px;*/
        width: 100%;
    }

    h4.judul {
        display: inline-block;
        margin: 10px;
        padding: 0px;
        color: #FFFFFF;
    }

    .input-small-cs {
        width: 60px;
    }

    .select-small {
        width: 170px !important;
    }

    .toggle-place-holder {
        position: absolute;
        border: 1px solid rgba(98, 148, 197, 0.63);
        height: 20px;
        width: 213px;
        background-color: rgba(185, 215, 99, 0.69);
        margin-top: -43px;
        color: black;
        text-align: center;
        font-size: 13px;
        padding-bottom: 0px;
    }

    .place-holder-text {
        margin-top: 2px;
    }

    .add-on {
        margin-top: 0px !important;
    }

    table.frm-container tr td:first-child {
        width: 120px;
    }

    .input-date {
        width: 59px;
    }

    /**********************
     * Styles for DataTable
     **********************/
    .ui-widget-header {
        font-weight: normal;
    }

    table.dataTable tr.odd td.sorting_1,
    table.dataTable tr.even td.sorting_1 {
        background-color: inherit;
    }

    table.dataTable tr {
        cursor: pointer;
    }

    table.dataTable tr.odd {
        background-color: #eeeeee;
    }

    div.header_caption {
        text-align: center;
        font-weight: bold;
        padding: 0 5px;
        height: 30px;
        line-height: 30px;
        border-width: 0 0 1px 0;
        border-style: solid;
    }

    .dataTables_length select {
        width: 49px;
    }

    .dataTables_wrapper th {
        background-color: #f6f6f6;
        text-align: center;
    }

    .dataTable thead th {
        vertical-align: middle;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current, .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        color: #333333 !important;
        border: 1px solid #cacaca;
        background-color: white;
    }

    table.dataTable td.col-center {
        text-align: center;
    }

    table.dataTable td.col-right {
        text-align: right;
    }

    table.dataTable tr.selectedRow {
        background-color: #0088CC;
    }

    /*****END OF DATATABLE\'S STYLE***/

    .modal-medium-width {
        width: 850px !important;
        /* must be half of the width */
        margin-left: -425px;
    }

    .input-prepend .left-col {
        width: 120px;
        margin-bottom: 2px;
        text-align: left;
    }

    .input-prepend .checkbox {
        margin-top: 5px;
        margin-right: 7px;
        margin-left: 5px;
    }

    .input-prepend i.icon-calendar {
        margin-top: -1px;
    }

    .add-on-textarea-body {
        height: 33px;
        resize: none;
    }

    .input-prepend .add-on-textarea {
        height: 33px;
    }

    .after-fluid-area {
        margin-top: -7px;
    }

    .input-prepend .right-col {
        width: 70px;
        margin-bottom: 2px;
        text-align: left;
    }

    #containerInfoJmlStokDarah input[type="text"] {
        text-align: right;
    }

    input[type="text"].volumeLabuDarahManualMasked {
        text-align: right;
    }

    .controls {
        margin-left: 160px;
    }

    .control-label {
        width: 120px;
    }

    th { font-size: 11px; }
    td { font-size: 10px; }
</style>
<div class="btn-group">
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('513', 'A'); ?> ><i
                class="icon-plus"></i> Tambah Baru
    </button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('513', 'E'); ?> ><i
                class="icon-edit"></i> Ubah
    </button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('513', 'D'); ?> ><i
                class="icon-trash"></i> Hapus
    </button>
    <button class="btn btn-success" type="button" id="btn-cari" <?php echo checkPriviledge('513', 'D'); ?> ><i
                class="icon-search"></i> Cari
    </button>
</div>

<form class="well form-horizontal" method="post" id="formPPKRS"
      action="<?php echo site_url('master/mst_ppkrs/save'); ?>">
    <div class="row-fluid">
        <div class="span6">
            <div class="control-group">
                <label class="control-label" for="bpjs">BPJS</label>
                <div class="controls" style="padding-top: 5px;">
                    <input type="checkbox" id="inputBPJS" name="bpjs" onChange="setCheckValue(this)" onclick="showKodeMessage()">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputKode">Kode</label>
                <div class="controls">
                    <input type="hidden" id="aksi" name="aksi" disabled>
                        <input type="hidden" id="inputID" name="kodeid" placeholder="" disabled />
                    <input type="text" id="inputKode" name="kode" placeholder="" disabled required><i class="icon-asterisk"></i>
                    <p id="textKode" style="display:none">Sesuai Kode BPJS</p>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputNama">Nama</label>
                <div class="controls">
                    <input type="text" id="inputNama" name="nama" placeholder="" disabled/>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputAlamat">Alamat</label>
                <div class="controls">
                    <textarea type="text" id="inputAlamat" name="alamat" disabled></textarea>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputTelp">No. Telepon</label>
                <div class="controls">
                    <input type="text" id="inputTelp" name="telp" placeholder="" disabled/>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputEmail">Email</label>
                <div class="controls">
                    <input type="text" id="inputEmail" name="email" disabled />
                </div>
            </div>
        </div>
        <div class="span6">
            <div class="control-group">
                <label class="control-label" for="inputCp">Contact Person</label>
                <div class="controls">
                    <input type="text" id="inputCp" name="cp" placeholder="" disabled/>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputJenisPPK">Jenis PPK</label>
                <div class="controls">
                    <select id="inputJenisPPK" name="jenisPPK" disabled>
                        <?php
                        echo '<option value=" ">...</option>';
                        foreach ($jenisPPK->result() as $row) {
                            echo '<option value="' . $row->RJPPK_KODE . '">' . $row->RJPPK_NAMA . '</option>';
                        }
                        ?>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputPropinsi">Propinsi</label>
                <div class="controls">
                    <?php showDropdownReferensiPropinsi('id="inputPropinsi" name="propinsi"'); ?>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputKabupaten">Kota Kabupaten</label>
                <div class="controls">
                    <?php showDropdownReferensiKabupaten('id="inputKabupaten" name="kabupaten"'); ?>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputKodeKemenkes">Kode Kemenkes</label>
                <div class="controls">
                    <input type="text" id="inputKodeKemenkes" name="kodeKemenkes" placeholder="" disabled/>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputKodeAhs">Kode AHS</label>
                <div class="controls">
                    <input type="text" id="inputKodeAhs" name="kodeAhs" placeholder="" disabled/>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="isAktif">Aktif?</label>
                <div class="controls" style="padding-top: 5px;">
                    <input type="checkbox" id="inputIsAktif" name="isAktif" onChange="setCheckValue(this)">
                </div>
            </div>
        </div>
    </div>
    <div class="row-fluid">
        <div class="offset2">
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

<div style="position: relative">
    <div class="header_caption ui-widget-header ui-corner-top"></div>
    <div id="tblForm" class="small-spinner"
         style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
</div>

<div class="bs-docs-example">
    <input class="input-medium" id="kataKunci" placeholder="Cari nama ppkrs" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
        <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>No. Telepon</th>
            <th>Email</th>
            <th>Contact Person</th>
            <th>Propinsi</th>
            <th>Kabupaten</th>
            <th>Alamat</th>
            <th>Jenis PPK</th>
            <th>Kode Kemenkes</th>
            <th>Kode AHS</th>
            <th>BPJS?</th>
            <th>Aktif?</th>
        </tr>
        </thead>
        <tbody>
        <?php
        if (!empty($ppkrs)) {
            foreach ($ppkrs->result() as $row) {
                if ($row->MPPKRS_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                if ($row->MPPKRS_IS_BPJS == 0) {
                    $isbpjs = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isbpjs = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->MPPKRS_KODE . '" class="value">';
                echo '<td>' . $row->MPPKRS_KODE . '</td>';
                echo '<td>' . $row->MPPKRS_NAMA . '</td>';
                echo '<td>' . $row->MPPKRS_NOTELP . '</td>';
                echo '<td>' . $row->MPPKRS_EMAIL . '</td>';
                echo '<td>' . $row->MPPKRS_CP . '</td>';
                echo '<td>' . $row->RPR_NAMA . '</td>';
                echo '<td>' . $row->RKO_NAMA . '</td>';
                echo '<td>' . $row->MPPKRS_ALAMAT . '</td>';
                echo '<td>' . $row->RJPPK_NAMA . '</td>';
                echo '<td>' . $row->MPPKRS_KODE_KEMENKES . '</td>';
                echo '<td>' . $row->MPPKRS_KODE_AHS . '</td>';
                echo '<td>' . $isbpjs . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
        }
        ?>
        </tbody>
    </table>
</div>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global_pelayanan.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<?php $this->load->view('master/modal_mst_ppkrs'); ?>
<script type="text/javascript">


    $(document).ready(function () {
        // for pagination
        var options = {
            optionsForRows: [10, 20, 50],
            rowsPerPage: 10,
            firstArrow: (new Image()).src = "<?php echo base_url('assets/img/firstBlue.gif'); ?>",
            prevArrow: (new Image()).src = "<?php echo base_url('assets/img/prevBlue.gif'); ?>",
            lastArrow: (new Image()).src = "<?php echo base_url('assets/img/lastBlue.gif'); ?>",
            nextArrow: (new Image()).src = "<?php echo base_url('assets/img/nextBlue.gif'); ?>",
            topNav: false
        }
        $('table#list-data').tablePagination(options);

        $(document).on('change', '#inputPropinsi', function () {
            var val = $('#inputPropinsi').val();
            if (val.length) {
                $.ajax({
                    url: "<?php echo site_url('registrasi/reg_rawat_jalan/loadKabupaten') ?>",
                    type: 'post',
                    data: {key: val, type: ''},
                    success: function (html) {
                        $("#inputKabupaten").empty();
                        $("#inputKabupaten").append(html);
                    }
                });
            }
        });

        $(document).on("click", "#btn-tambah", function () {
            // remove disabled properties
            enableForm('formPPKRS');
            clearForm('formPPKRS');
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            $('#inputKode').prop('readonly', false);

            // set aksi
            $('#aksi').val('create');
        });

        $('#inputKode').keyup(function () {
            var nomor = $('#inputKode').val();
            var checkBox = document.getElementById("inputBPJS");
            if (checkBox.checked && nomor.length === 8) {
                ajaxLoadDariBPJS(nomor);
            }
        });

        // $('#inputKode').keyup(function () {
        //     var nomor = $('#inputKode').val();
        //     if (nomor.length == 8) {
        //         ajaxLoadDariBPJS(nomor);
        //     }
        // });

        function ajaxLoadDariBPJS(kode) {
            $.ajax({
                url: '<?php echo site_url('master/mst_ppkrs/byId'); ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    kode: kode
                },
                beforeSend: function () {
                    $('#inputKode').blur();
                    $('#tblForm').show();
                },
                success: function (response) {
                    console.log(response);
                    if (response.responseCode == 200) {
                        setDataForm(response.data);
                    } else {
                        bootbox.alert(response.message);
                        $('#inputKode').val('');
                        disableForm('formPPKRS');
                    }
                },
                error: function () {
                    bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                },
                complete: function () {
                    $('#tblForm').hide();
                }
            });
        }


        function ajaxLoadDariBPJS2(kode) {
            $.ajax({
                url: '<?php echo site_url('master/mst_ppkrs/byId'); ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    kode: kode
                },
                beforeSend: function () {
                    $('#inputKode').blur();
                    $('#tblForm').show();
                },
                success: function (response) {
                    if (response.responseCode === 200) {
                        bootbox.alert('data kode sama dengan di bpjs');
                    } else {
                        bootbox.alert(response.message);
                        // $('#inputKode').val('');
                        // disableForm('formPPKRS');
                    }
                },
                error: function () {
                    bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                },
                complete: function () {
                    $('#tblForm').hide();
                }
            });
        }

        $(document).on("click", "#btn-ubah", function () {
            if ($('#inputKode').val() === '') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('formPPKRS');
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);
                $('#inputKode').prop('readonly', false);

                showKodeMessage();
                // set aksi
                $('#aksi').val('update');
            }
        });

        function setDataForm(data) {
            console.log(data);
            $('#inputKode').prop('readonly', false);
            $('#inputKode').val(data[0].kode);
            $('#inputNama').prop('readonly', true);
            $('#inputNama').val(data[0].nama);
            $('#inputAlamat').val(data[0].alamat);
            $('#inputBPJS').prop('checked', true);
            $('#aksi').val('create');
        }

        $(document).on('click', '#btn-cari', function (e) {
            $('#frmCari').trigger("reset");
            $('#mdlCari').modal('show');
            e.preventDefault();
        });

        $(document).on("click", "#btn-hapus", function () {
            if ($('#inputKode').val() === '') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#inputKode").val();
                confirm = confirm('anda yakin ingin menghapus data ini?');
                if (confirm === true) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id: kode},
                        url: "<?php echo site_url('master/mst_ppkrs/del'); ?>",
                        success: function () {
                            window.location.href = "<?php echo site_url('master/mst_ppkrs'); ?>";
                        }
                    });
                }
            }
        });

        $(document).on("click", "#btn-reset", function () {
            clearForm('formPPKRS');
        });

        $(document).on("click", "#btn-batal", function () {
            clearForm('formPPKRS');
            disableForm('formPPKRS');
            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);
            // reset aksi
            $('#aksi').val('');
        });

        $(document).on('click', 'tr.value', function () {
            var id = $(this).attr('id');
            disableForm('formPPKRS');
            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);
            // set aksi
            $('#aksi').val('');

            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_ppkrs/get_form_values'); ?>",
                data: {id: id},
                dataType: 'json',
                success: function (str) {
                    $('#inputKode').val(id);
                    if (str['isAktif'] === '1') {
                        $('#inputIsAktif').prop('checked', true);
                    } else {
                        $('#inputIsAktif').prop('checked', false);
                    }
                    if (str['bpjs'] === '1') {
                        ajaxLoadDariBPJS2(id);
                        $('#inputBPJS').prop('checked', true);
                    } else {
                        $('#inputBPJS').prop('checked', false);
                    }
                    $('#inputID').val(str['kodeid']);
                    $('#inputNama').val(str['nama']);
                    $('#inputAlamat').val(str['alamat']);
                    $('#inputTelp').val(str['telp']);
                    $('#inputCp').val(str['cp']);
                    $('#inputJenisPPK').val(str['jenisPPK']);
                    $('#inputEmail').val(str['email']);
                    $('#inputPropinsi').val(str['propinsi']);
                    $('#inputKabupaten').val(str['kabupaten']);
                    $('#inputKodeKemenkes').val(str['kodeKemenkes']);
                    $('#inputKodeAhs').val(str['kodeAhs']);
                }
            });
        });

        $(document).on('click', '#search', function () {
            var key = $('#kataKunci').val();
            if (!key.length) {
                alert('Kata kunci pencarian harap diisi..');
                return false
            } else {
                $.ajax({
                    url: "<?php echo site_url('master/mst_ppkrs/search') ?>",
                    type: 'post',
                    data: {key: key},
                    success: function (html) {
                        $(".value").empty();
                        $("#list-data").append(html);
                    }
                });
            }
        });

        $(document).on('click', '#refresh', function () {
            window.location.href = "<?php echo site_url('master/mst_ppkrs'); ?>";
        });

        $(document).on("keydown", "input,select,textarea", function (event) {
            if (event.keyCode === 13) {
                var formInput = $('#formPPKRS').find('input,select,textarea');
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
            if ('submit' !== group.elements[i].type && 'reset' !== group.elements[i].type && 'radio' !== group.elements[i].type) {
                group.elements[i].checked = false;
                group.elements[i].value = '';
                group.elements[i].selectedIndex = 0;
            }
        }

        showKodeMessage();
    }

    function setCheckValue(obj) {
        if (obj.checked) {
            obj.value = '1';
        } else {
            obj.value = '0';
        }
    }

    function showKodeMessage() {
        var checkBox = document.getElementById("inputBPJS");
        var text = document.getElementById("textKode");

        if (checkBox.checked){
            text.style.display = "block";
        } else {
            text.style.display = "none";
        }
    }

    window.onload = disableForm('formPPKRS');
</script>
