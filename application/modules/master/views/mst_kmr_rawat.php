<h4>Tambah/Ubah Kamar Rawat</h4>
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

<div class="btn-group">
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('508', 'A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('508', 'E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('508', 'D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" name="produk" method="post" id="formKamarRawat">
    <div class="row-fluid">
        <div class="span4">
            <div class="control-group">
                <label class="control-label" for="inputKode">Kode</label>
                <div class="controls">
                    <input type="hidden" id="aksi" name="aksi" disabled>
                    <input type="text" id="inputKode" name="kode" placeholder="" disabled required style="width:187px;"><i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputNama">Nama</label>
                <div class="controls">
                    <input type="text" id="inputNama" name="nama" placeholder="" disabled required style="width:187px;"><i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="isAktif">Aktif</label>
                <div class="controls">
                    <input type="checkbox" name="aktif" id="inputAktif" disabled>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputRefKelas">Kelas</label>
                <div class="controls">
                    <select name="refkelas" id="inputRefKelas">
                        <?php
                        echo '<option value=" ">...</option>';
                        foreach ($list_refkelas->result() as $row) {
                            echo '<option value="' . $row->RKLS_KODE . '">' . $row->RKLS_NAMA . '</option>';
                        }
                        ?>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputRefRuang">Ruang</label>
                <div class="controls">
                    <select name="refruang" id="inputRefRuang" style="width:215px;">
                        <?php
                        echo '<option value=" ">...</option>';
                        foreach ($list_refruang->result() as $row) {
                            echo '<option value="' . $row->MSR_KODE . '">' . $row->MSR_NAMA . '</option>';
                        }
                        ?>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="slctCaraBayar">Cara Bayar</label>
                <div class="controls">
                    <select name="slctCaraBayar" id="slctCaraBayar">
                        <?php showDropdownRefCaraBayar(); ?>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="slctJenisBayar">Jenis Bayar</label>
                <div class="controls">
                    <select name="slctJenisBayar" id="slctJenisBayar">
                        <option value="">...</option>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="slctPaketJaminan">Paket Jaminan</label>
                <div class="controls">
                    <select name="slctPaketJaminan" id="slctPaketJaminan">
                        <option value="">...</option>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputStatusInaktif">Status Inaktif</label>
                <div class="controls">
                    <select name="refstatusinaktif" id="inputRefStatusInaktif">
                        <?php
                        echo '<option value=" ">...</option>';
                        foreach ($list_refstatusinaktif->result() as $row) {
                            echo '<option value="' . $row->RSIN_KODE . '">' . $row->RSIN_NAMA . '</option>';
                        }
                        ?>
                    </select>
                </div>
            </div>
        </div>
        <div class="span4">
            <div class="control-group">
                <label class="control-label" for="gender">Gender</label>
                <div class="controls">
                    <select id="inputGender" name="gender">
                        <option value="A">All</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputJmlBed">Jumlah Bed</label>
                <div class="controls">
                    <input type="number" min=0 id="inputJmlBed" name="inputJmlBed" disabled >
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="refKelas">Kelas Lain</label>
                <div class="controls">
                    <?php //showDropdownREFKelasLain(); ?>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="usia">Usia</label>
                <div class="controls">
                    <select id="inputUsia" name="inputUsia">
                        <option value="A">All</option>
                        <option value="D">Dewasa</option>
                        <option value="A2">Anak-Anak</option>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="keteranganKamar">Keteragan Kamar</label>
                <div class="controls">
                    <textarea type="text" id="keteranganKamar"  rows="3" maxlength="100" name="keteranganKamar" disabled></textarea>
                </div>
            </div>
        </div>
        <div class="span4">
            <div class="control-group">
                <label class="control-label" for="SMF">SMF</label>
                <div class="controls">
                    <?php //showDropdownMultiSMF(); ?>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="fungsiRuang">Fungsi Ruangan</label>
                <div class="controls">
                    <?php //showDropdownFungsiRuang(); ?>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="isInfeksius">Infeksius</label>
                <div class="controls">
                    <input type="radio" name="isInfeksius" id="isInfeksius" disabled value="1" disabled/>Ya
                    <input type="radio" name="isInfeksius" id="isNonInfeksius" disabled value="0"disabled/>Tidak
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="isAirbone">Airbone</label>
                <div class="controls">
                    <input type="radio" name="isAirbone" id="isAirbone" disabled value="1" disabled/>Ya
                    <input type="radio" name="isAirbone" id="isNonAirbone" disabled value="0"disabled/>Tidak
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="isTekananNegatif">Tekanan Negatif</label>
                <div class="controls">
                    <input type="radio" name="isTekananNegatif" id="isTekananNegatif" disabled value="1" disabled/>Ya
                    <input type="radio" name="isTekananNegatif" id="isNonTekananNegatif" disabled value="0"disabled/>Tidak
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="isVentilitator">Ada Ventilitator</label>
                <div class="controls">
                    <input type="radio" name="isVentilitator" id="isVentilitator" disabled value="1" disabled/>Ya
                    <input type="radio" name="isVentilitator" id="isNonVentilitator" disabled value="0"disabled/>Tidak
                </div>
            </div>
        </div>
    </div>
    <div class="row-fluid">
        <div class="offset5">
            <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
            <button type="reset" class="btn" id="btn-reset" disabled>Reset</button>
            <button type="button" class="btn btn-danger" id="btn-batal"  onclick="nonaktif('');"  disabled>Batal</button>
        </div>
    </div>
</form>

<div class="bs-docs-example">
    <input class="input-medium" id="kataKunci" placeholder="Cari Kamar Rawat" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Aktif</th>
                <td>Kelas</td>
                <td>Ruang</td>
                <td>Cara Bayar</td>
                <td>Status</td>
                <td>Gender</td>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($kamarrawat)) {
                foreach ($kamarrawat->result() as $row) {
                    if ($row->MKRWT_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
                    if ($row->MKRWT_GENDER == 'A') {
                        $gender = 'All';
                    } else if ($row->MKRWT_GENDER == 'L') {
                        $gender = 'Laki-laki';
                    } else {
                        $gender = 'Perempuan';
                    }
                    echo '<tr id="' . $row->MKRWT_KODE . '" class="value">';
                    echo '<td>' . $row->MKRWT_KODE . '</td>';
                    echo '<td>' . $row->MKRWT_NAMA . '</td>';
                    echo '<td>' . $isaktif . '</td>';
                    echo '<td>' . $row->RKLS_NAMA . '</td>';
                    echo '<td>' . $row->MSR_NAMA . '</td>';
                    echo '<td>' . $row->RCB_NAMA . '</td>';
                    echo '<td>' . $row->RSIN_NAMA . '</td>';
                    echo '<td>' . $gender . '</td>';
                    echo '</tr>';
                }
            }
            ?>
        </tbody>
    </table>
</div>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
    </div>
</div>

<script type="text/javascript">

    window.onload = disable_form('formKamarRawat');

    $(document).ready(function() {

        $('#list-data').dataTable({
            "aLengthMenu": [[5, 10, 25, 50], [5, 10, 25, 50]],
            "aoColumns": [{sWidth: '20px'}, null, null, null, null, null, null, null],
            "sDom": "<'row-fluid'<'span6'l><'span6'f>r>t<'row-fluid'<'span6'i><'span6'p>>",
            "sPaginationType": "full_numbers",
            "iDisplayLength": 10,
            "sWrapper": "dataTables_wrapper form-inline"
        });

        $("#inputRefRuang").select2();
    });

    $(document).on('click', '#btn-submit', function() {
        $.ajax({
            type: 'POST',
            url: "<?php echo site_url('master/mst_kmr_rawat/save') ?>",
            data: $('#formKamarRawat').serialize(),
            dataType: 'json',
            error: function(xhr, ajaxOptions, thrownError) {
                bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
            },
            beforeSend: function() {
                $('#loading').show();
            },
            success: function(response) {
                load_data_kamar_rawat($('#inputKode').val());
                if (response['msg']) {
                    bootbox.alert(response['msg']);
                }
            },
            complete: function() {
                $('#loading').hide();
            }
        });
    });

    $(document).on("click", "button#btn-tambah", function() {
        enable_form('formKamarRawat');
        clear_form('formKamarRawat');
        $('#slctJenisBayar, #slctPaketJaminan').empty().append('<option value="">...</option>');
        $('#btn-ubah, #btn-hapus').prop('disabled', true);
        $('#aksi').val('create');
        $('#inputKode').prop('readonly', false);
    });

    $(document).on("click", "button#btn-ubah", function() {
        if ($('#inputKode').val()) {
            enable_form('formKamarRawat');
            $('#aksi').val('update');
            $('#inputKode').prop('readonly', true);
        } else {
            alert('Pilih dahulu data yang akan diubah');
        }
    });

    $(document).on("click", "#btn-hapus", function() {
        var kode_kamar = $('#inputKode').val();
        if (kode_kamar) {
            confirm = confirm('anda yakin ingin menghapus data ini?');
            if (confirm === true) {
                $.ajax({
                    type: 'POST',
                    url: "<?php echo site_url('master/mst_kmr_rawat/del') ?>",
                    data: {
                        kode_kamar: kode_kamar
                    },
                    dataType: 'json',
                    error: function(xhr, ajaxOptions, thrownError) {
                        bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
                    },
                    beforeSend: function() {
                        $('#loading').show();
                    },
                    success: function(response) {
                        if (response['sukses'] === true) {
                            clear_form('formKamarRawat');
                        }
                        if (response['msg']) {
                            bootbox.alert(response['msg']);
                        }
                    },
                    complete: function() {
                        $('#loading').hide();
                    }
                });
            }
        }
    });

    $(document).on('click', '#refresh', function() {
        window.location.href = "<?php echo site_url('master/mst_kmr_rawat'); ?>";
    });

    $(document).on('change', '#slctCaraBayar', function() {
        var kode_cara_bayar = $(this).val();
        load_data_jenis_bayar(kode_cara_bayar);
    });

    $(document).on('change', '#slctJenisBayar', function() {
        var kode_jenis_bayar = $(this).val();
        load_data_paket_jaminan(kode_jenis_bayar);
    });

    function load_data_jenis_bayar(kode_cara_bayar, kode_jenis_bayar, kode_paket_jaminan) {
        $('#slctJenisBayar, #slctPaketJaminan').empty();
        if (kode_cara_bayar) {
            $.ajax({
                type: 'POST',
                url: "<?php echo site_url('master/mst_kmr_rawat/loadDataRefCaraBayar') ?>",
                data: {
                    kode_parent: kode_cara_bayar
                },
                dataType: 'json',
                error: function(xhr, ajaxOptions, thrownError) {
                    bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
                },
                beforeSend: function() {

                },
                success: function(response) {
                    var data = '';
                    var count_data = response['data'].length;
                    if (count_data > 1 || count_data === 0) {
                        data += '<option value="">...</option>';
                    }
                    if (count_data > 0) {
                        $.each(response['data'], function(index, value) {
                            data += '<option value="' + value.KODE_CARA_BAYAR + '">' + value.NAMA_CARA_BAYAR + '</option>';
                        });
                    }
                    $('#slctJenisBayar').append(data);
                    if (typeof kode_jenis_bayar !== 'undefined' && kode_jenis_bayar !== '') {
                        $('#slctJenisBayar').val(kode_jenis_bayar);
                        load_data_paket_jaminan(kode_jenis_bayar, kode_paket_jaminan);
                    } else if (count_data === 1) {
                        $('#slctJenisBayar').change();
                    } else {
                        $('#slctPaketJaminan').append('<option value="">...</option>');
                    }
                },
                complete: function() {
                }
            });
        } else {
            $('#slctJenisBayar, #slctPaketJaminan').append('<option value="">...</option>');
        }
    }

    function load_data_paket_jaminan(kode_jenis_bayar, kode_paket_jaminan) {
        $('#slctPaketJaminan').empty();
        if (kode_jenis_bayar) {
            $.ajax({
                type: 'POST',
                url: "<?php echo site_url('master/mst_kmr_rawat/loadDataRefCaraBayar') ?>",
                data: {
                    kode_parent: kode_jenis_bayar
                },
                dataType: 'json',
                error: function(xhr, ajaxOptions, thrownError) {
                    bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
                },
                beforeSend: function() {

                },
                success: function(response) {
                    var data = '';
                    var count_data = response['data'].length;
                    if (count_data > 1 || count_data === 0) {
                        data += '<option value="">...</option>';
                    }
                    if (count_data > 0) {
                        $.each(response['data'], function(index, value) {
                            data += '<option value="' + value.KODE_CARA_BAYAR + '">' + value.NAMA_CARA_BAYAR + '</option>';
                        });
                    }
                    $('#slctPaketJaminan').append(data);
                    if (typeof kode_paket_jaminan !== 'undefined' && kode_paket_jaminan !== '') {
                        $('#slctPaketJaminan').val(kode_paket_jaminan);
                    }
                },
                complete: function() {
                }
            });
        } else {
            $('#slctPaketJaminan').append('<option value="">...</option>');
        }
    }

    $(document).on('click', '#search', function() {
        var key = $('#kataKunci').val();
        if (key) {
            $.ajax({
                url: "<?php echo site_url('master/mst_kmr_rawat/search') ?>",
                type: 'post',
                data: {
                    key: key
                },
                success: function(html) {
                    $(".value").empty();
                    $("#list-data").append(html);
                }
            });
        } else {
            alert('Kata kunci pencarian harap diisi..');
            return false;
        }
    });

    function load_data_kamar_rawat(kode_kamar) {
        $.ajax({
            type: "post",
            url: "<?php echo site_url('master/mst_kmr_rawat/get_form_values'); ?>",
            data: {
                id: kode_kamar
            },
            dataType: 'json',
            beforeSend: function() {
                clear_form('formKamarRawat');
                disable_form('formKamarRawat');
            },
            success: function(str) {
                $('#inputKode').val(kode_kamar);
                $('#inputNama').val(str['nama']);
                $('#inputRefKelas').val(str['refkelas']);
                $('#inputRefRuang').val(str['refruang']);
                $('#inputRefStatusInaktif').val(str['refstatusinaktif']);
                if (parseInt(str.isaktif) === 1) {
                    $('#inputAktif').prop('checked', true);
                }
                $('#inputGender').val(str['gender']);
                $('#slctCaraBayar').val(str['kode_cara_bayar']);
                load_data_jenis_bayar(str['kode_cara_bayar'], str['kode_jenis_bayar'], str['kode_paket_jaminan']);
                $('#btn-ubah, #btn-hapus').prop('disabled', false);
            }
        });
    }

    $(document).on('click', 'tr.value', function() {
        load_data_kamar_rawat($(this).attr('id'));
    });

    function disable_form(id, exclude_id) {
        if (id) {
            if (exclude_id !== undefined) {
                exclude_id = '[id=' + exclude_id + ']';
            } else {
                exclude_id = '';
            }
            $('input,select,textarea,button', '#' + id).not(exclude_id).each(function(i) {
                $(this).prop('disabled', true);
            });
        }
    }

    function enable_form(id, exclude_id) {
        if (id) {
            if (exclude_id !== undefined) {
                exclude_id = '[id=' + exclude_id + ']';
            } else {
                exclude_id = '';
            }
            $('input,select,textarea,button', '#' + id).not(exclude_id).each(function(i) {
                $(this).prop('disabled', false);
            });
        }
    }

    function clear_form(id, exclude_id) {
        if (id) {
            if (exclude_id !== undefined) {
                exclude_id = '[id=' + exclude_id + ']';
            } else {
                exclude_id = '';
            }
            $('input,select,textarea', '#' + id).not(exclude_id).each(function(i) {
                if ($(this).attr('type') === 'checkbox') {
                    $(this).prop('checked', false);
                }
                if ($(this).attr('type') !== 'radio' && $(this).attr('type') !== 'checkbox') {
                    $(this).val('');
                }
            });
        }
    }

    $(document).on("keydown", "input,select,textarea", function(event) {
        if (event.keyCode === 13) {
            var formInput = $('#formKamarRawat').find('input,select,textarea');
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

    function nonaktif() {
        disable_form('formKamarRawat');
        clear_form('formKamarRawat');
        $('#slctJenisBayar, #slctPaketJaminan').empty().append('<option value="">...</option>');
    }
                

</script>