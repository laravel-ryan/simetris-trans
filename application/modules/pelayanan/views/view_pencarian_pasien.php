<?php
$width_popup = !empty($widthPopUp) ? $widthPopUp : '1000px';
$margin_pupup = '-' . (intval($width_popup) / 2) . 'px';
?>
<style>
    .tanggal_cari{
        margin-top: 5px;
        width:60px;
    }
    .modal-extra-width{
        margin-left: <?php echo $margin_pupup; ?>;
        width:  <?php echo $width_popup; ?>;
    }
</style>

<!-- THML FORM -->
<div id="myModalCariPasien" class="modal hide fade modal-extra-width" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-header btn-info">
        <button type="button" class="close close-pencarian-pasien">x</button>
        <h3 id="myModalLabel">Pencarian Data Pasien</h3>
    </div>
    <div class="modal-body">
        <form class="well form-horizontal" method="post" id="form_cari_pasien">
            <div style="float: left; width: 48%">
                <table>
                    <tr>
                        <td class="title">
                            <input type="checkbox" id="cek_tgl_reg" name="cek_tgl_reg" checked="">&nbsp;Tanggal Registrasi</td>
                        <td>
                            <div id="date_tgl_reg_awal" class="input-append date">
                                <input class="tanggal_cari" data-format="dd-MM-yyyy" type="text" name="cari_tgl_reg_awal" id="cari_tgl_reg_awal" readonly="" value="<?php echo tglsekarang(); ?>">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
                                </span>
                            </div>
                            <span>s/d</span>
                            <div id="date_tgl_reg_akhir" class="input-append date">
                                <input class="tanggal_cari" data-format="dd-MM-yyyy" type="text" name="cari_tgl_reg_akhir" id="cari_tgl_reg_akhir" readonly="" value="<?php echo tglsekarang(); ?>">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
                                </span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="title"><input type="checkbox" id="cek_no_rm" name="cek_no_rm" >&nbsp;No. RM</td>
                        <td><input type="text" id="cari_no_rm" name="cari_no_rm" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="title"><input type="checkbox" id="cek_no_reg" name="cek_no_reg" >&nbsp;No. Registrasi</td>
                        <td><input type="text" id="cari_no_reg" name="cari_no_reg" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="title"><input type="checkbox" id="cek_nama" name="cek_nama"  >&nbsp;Nama Pasien</td>
                        <td><input type="text" id="cari_nama" name="cari_nama" placeholder=""></td>
                    </tr>
                    <tr id="filterNoOrderLab" style="display: none">
                        <td class="title"><input type="checkbox" id="cek_no_order" name="cek_no_order" >&nbsp;No Order / No PA</td>
                        <td><input type="text" id="cari_no_order" name="cari_no_order" placeholder=""></td>
                    </tr>
                </table>
            </div>
            <div style="float: right; width: 48%">
                <table>
                    <tr>
                        <td class="title"><input type="checkbox" id="cek_jenis_pelayanan" name="cek_jenis_pelayanan" disabled="" checked="">&nbsp;Jenis Pelayanan</td>
                        <td><select name="cari_kode_jenis_pelayanan" id="cari_kode_jenis_pelayanan" required><?php
                                if (empty($exclude)) {
                                    $exclude = array('');
                                }
                                $default_cari_pelayanan = !empty($default_cari_pelayanan) ? $default_cari_pelayanan : '';
                                echo showDropdownJenisPelayananVersiOption($default_cari_pelayanan, $exclude);
                                ?></select></td>
                    </tr>
                    <tr>
                        <td class="title"><input type="checkbox" id="cek_poliklinik" name="cek_poliklinik" >&nbsp;Poliklinik / Ruangan</td>
                        <td><select name="cari_kode_poliklinik" id="cari_kode_poliklinik"></select></td>
                    </tr>
                    <tr>
                        <td class="title"><input type="checkbox" id="cek_sub_poliklinik" name="cek_sub_poliklinik" >&nbsp;Detail Sub Pelayanan</td>
                        <td><select name="cari_kode_sub_poliklinik" id="cari_kode_sub_poliklinik"><option value="">...</option></select></td>
                    </tr>
                    <tr>
                        <td class="title"><input type="checkbox" id="cek_status_bayar" name="cek_status_bayar" >&nbsp;Status Pembayaran</td>
                        <td><select name="cari_kode_status_bayar" id="cari_kode_status_bayar"><?php echo option_status_bayar_pencarian_pasien(); ?></select></td>
                    </tr>
                    <tr id="filterStatusPelayananPencarianPasien" style="display: none">
                        <td class="title"><input type="checkbox" id="cek_status_pelayanan" name="cek_status_pelayanan" >&nbsp;Status Pelayanan</td>
                        <td><select name="cari_kode_status_pelayanan" id="cari_kode_status_pelayanan"><?php echo option_status_pelayanan_pencarian_pasien(); ?></select></td>
                    </tr>
                    <tr>
                        <td colspan="2" align="right">
                            <button type="submit" class="btn btn-info" id="btn_cari_pasien"><i class="icon-search"></i>Cari</button>
                        </td>
                    </tr>
                </table>
            </div>
            <div style="clear: both"></div>
        </form>
        <br>
        <table id="table_cari_data_kunjungan" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal Registrasi</th>
                    <th>No. Registrasi</th>
                    <th>No. RM</th>
					<?php
                    if (!empty($showNoOrderLab) && $showNoOrderLab === true) {
                        echo '<th>No SOD / No PA</th>';
                    }
                    ?>
                    <th>Nama Pasien</th>
                    <th>Jenis Pelayanan</th>
                    <th>Ruang / Poli</th>
                    <?php
                    if (!empty($showProsedurMasuk) && $showProsedurMasuk === true) {
                        echo '<th>Prosedur Masuk</th>';
                    }
                    ?>
                    <?php
                    if (!empty($showJenisHC) && $showJenisHC === true) {
                        echo '<th>Jenis Homecare</th>';
                    }
                    ?>
                    <th>Status Pelayanan</th>
                    <th>Status Pembayaran</th>
                    <?php
                    if (!empty($showStop) && $showStop === true) {
                        echo '<th>Status Stop Hari Rawat</th>';
                    }
                    ?>
                </tr>
            </thead>
            <tbody id="data_cari_kunjungan_pasien">
            </tbody>
        </table>
    </div>
    <div class="modal-footer">
        <button id="closePencarianKunjungan" type="button" class="btn close-pencarian-pasien"><i class="icon-white icon-remove"></i>&nbsp;Tutup</button>
    </div>
</div>

<?php
$urlPoli = site_url('pelayanan/pelayanan_ambulan/loadPoliklinik');
$urlSubPoli = site_url('pelayanan/pelayanan_ambulan/loadSubPoliklinik');
$urlCari = site_url('pelayanan/pelayanan_ambulan/cariPasien');

if (!empty($allUserPoli)) {
    $urlPoli = site_url('pelayanan/pelayanan_ambulan/loadPoliklinikAllUser');
    $urlSubPoli = site_url('pelayanan/pelayanan_ambulan/loadSubPoliklinikAllUser');
}
if (!empty($url_cari)) {
    $urlCari = $url_cari;
}
?>

<!-- FUNCTION GLOBAL -->
<script>

    function clearOnChange() {
        $('#cek_tgl_reg').prop('checked', false);
        $('#cari_tgl_reg_awal').val('');
        $('#cari_tgl_reg_akhir').val('');
        $('#cari_tgl_reg_awal').change();
    }

    //fungsi set separator
    function setRmSeparatorPencarian(getRm) {
        if (getRm.indexOf('.') === -1 && getRm.length) {
            var s1 = getRm.substring(0, 2);
            var s2 = getRm.substring(2, 4);
            var s3 = getRm.substring(4, 6);
            var s4 = getRm.substring(6, 8);
            var newVal = s1 + '.' + s2 + '.' + s3 + '.' + s4;
            $('#cari_no_rm').val(newVal);
        }
    }


    //fungsi format no rm
    function rmFormaterPencarian(noRm) {
        var length = noRm.length;
        var result = '';
        for (var i = length; i < 8; i++) {
            result += '0';
        }
        return result + noRm;
    }

    /*
     * menhapus dat input form pencarian
     * @param {type} id
     * @returns {undefined}
     */
    function clearFieldsPencarian(id) {
        $('input,select,textarea', '#' + id).not('[id=cari_kode_jenis_pelayanan],[id=cek_jenis_pelayanan]').each(function(i) {
            if ($(this).attr('type') === 'checkbox') {
                $(this).prop('checked', false);
            }
            if ($(this).attr('type') !== 'radio' && $(this).attr('type') !== 'checkbox') {
                $(this).val('');
            }
        });
    }

    /*
     * menambah atribut required tag input
     * @param {type} containerId = grup form
     * @param {type} notId = data not set, exp = #id1,#id2,.class1
     * @returns {undefined} */
    function setRequiredPencarian(containerId, notId) {
        var strNotId = '';
        if (notId !== undefined && notId !== '') {
            strNotId = strNotId + ', ' + notId;
        }
        $('input,select,textarea', '#' + containerId).not('.select2-input, [id^=s2id_]' + strNotId).each(function() {
            $(this).prop('required', true);
        });
    }

    /*
     * hapus atribut required tag input
     * @param {type} containerId = grup form
     * @param {type} notId = data not set, exp = #id1,#id2,.class1
     * @returns {undefined}
     */
    function removeRequiredPencarian(containerId, notId) {
        var strNotId = '';
        if (notId !== undefined && notId !== '') {
            strNotId = strNotId + ', ' + notId;
        }
        $('input,select,textarea', '#' + containerId).not('.select2-input, [id^=s2id_]' + strNotId).each(function() {
            $(this).prop('required', false);
        });
    }

    /*
     * menghapus alert validation
     * @param {type} containerId = grup form
     * @param {type} notId = data not set, exp = #id1,#id2,.class1
     * @returns {undefined}
     */
    function resetValidationFormPencarian(containerId, notId) {
        $("div[class*=popover]", '#' + containerId).not('.popover-inner, .popover-content').each(function() {
            $(this).remove();
        });
        var strNotId = '';
        if (notId !== undefined && notId !== '') {
            strNotId = strNotId + ', ' + notId;
        }
        $('input,select,textarea', '#' + containerId).not(".select2-input, [id^=s2id_]" + strNotId).each(function() {
            $(this).removeClass('error');
            var divError = $(this).parents("div[class*=error]").eq(0);
            divError.removeClass('error');
        });
    }

    /*
     * 
     * @param {type} identitas
     * @returns {undefined}menghapus pesan error validasi berdasarkan identitas tag tertentu
     */
    function resetErrorValidationFieldPencarian(identitas) {
        var parent = $(identitas).parent();
        //parent.find('div[class*=popover]').not('.popover-inner, .popover-content').remove();
        parent.find('div[class*=popover]').not('.popover-inner, .popover-content').hide();
        $(identitas).removeClass('error');
        var divError = $(identitas).parents("div[class*=error]").eq(0);
        divError.removeClass('error');
    }
</script>

<!-- JS DEFAULT -->
<script>

    var optionsTablePencarian = {
        optionsForRows: [10, 20, 50],
        rowsPerPage: 5,
        firstArrow: (new Image()).src = "<?php echo base_url('assets/img/firstBlue.gif'); ?>",
        prevArrow: (new Image()).src = "<?php echo base_url('assets/img/prevBlue.gif'); ?>",
        lastArrow: (new Image()).src = "<?php echo base_url('assets/img/lastBlue.gif'); ?>",
        nextArrow: (new Image()).src = "<?php echo base_url('assets/img/nextBlue.gif'); ?>",
        topNav: false
    };

    var varKonstantaTabelSubPoli = "<?php echo!empty($varKonstantaTabelSubPoli) ? $varKonstantaTabelSubPoli : ''; ?>";
    var modalCariPasien = function () {
		var self = this;

		this.getSessionGroupAllMstUnit = function (param) {
			if(param.kode_unit_parent){
				$.ajax({
					type: 'POST',
					url: '<?php echo site_url('pelayanan/global_pelayanan/get_session_group_gll_mst_unit') ?>',
					data: {
						kode_unit_parent: param.kode_unit_parent
					},
					dataType: 'json', error: function (xhr, ajaxOptions, thrownError) {
						showToast('error', 'Kesalahan belum teridentifikasi, silahkan refresh halaman.');
					},
					beforeSend: function () {
						$('#loading').modal('show');
					},
					success: function (response) {
						var data = '';
						if (response.data.length === 0 || response.data.length > 1) {
							data += '<option value="">...</option>';
						}
						$.each(response.data, function (index, value) {
							data += '<option value="' + value.KODE_UNIT + '">' + value.NAMA_UNIT + '</option>';
						});
						$('#' + param.destination).empty().append(data);
						if (response.data.length === 1) {
							$('#' + param.destination).val(response['data'][0]['KODE_UNIT']).change();
						} else if (typeof param.destination !== 'undefined') {
							$('#' + param.destination).val(param.kode_unit).change();
						}
					},
					complete: function () {
						$('#loading').modal('hide');
					}
				});
			}else{
				$('#' + param.destination).empty().append('<option value="">...</option>');
			}
		};

	};

	var _modalcaripasien = new modalCariPasien;
    $(document).ready(function() {

        $(document).on("keydown", "input,select", function(event) {
            if (event.keyCode === 13) {
                /*
                 * FITUR FORM ENTER
                 * @type @exp;@call;$@call;find
                 */
                var formInput = $('#form_cari_pasien').find('input,select');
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

        $('#date_tgl_reg_awal, #date_tgl_reg_akhir').datetimepicker({
            language: 'pt-BR',
            autoclose: true,
            endDate: new Date()
        });

        $(document).on('focus', '#cari_tgl_reg_awal, #cari_tgl_reg_akhir', function() {
            $(this).mask("99-99-9999");
        });

        $(document).on('click', '#cek_no_rm', function() {
            if ($(this).is(':checked')) {
                $('#cari_no_rm').attr('required', true);
            } else {
                $('#cari_no_rm').val('');
                $('#cari_no_rm').removeAttr('required');
                resetErrorValidationFieldPencarian('#cari_no_rm');
            }
        });

        $(document).on('change', '#cari_no_rm', function() {
            clearOnChange();
            var norm = set_norm_pencarian($(this).val(), 'cari_no_rm');
            $(this).val(norm);
            if (norm) {
                $('#cek_no_rm').prop('checked', true);
                $('#btn_cari_pasien').click();
            } else {
                $('#cek_no_rm').prop('checked', false);
                $(this).removeAttr('required');
                resetErrorValidationFieldPencarian('#cari_no_rm');
            }
        });

        function set_norm_pencarian($no_rm, $id) {
            var $norm = $no_rm.replace(/\./g, '');
            if ($norm !== '' && $id !== '') {
                if ($.isNumeric($norm) === true)
                {
                    var length = $norm.length;
                    var result = '';
                    for (var i = length; i < 8; i++) {
                        result += '0';
                    }
                    var newNorm = result + $norm;
                    if (newNorm.indexOf('.') === -1 && newNorm.length) {
                        var s1 = newNorm.substring(0, 2);
                        var s2 = newNorm.substring(2, 4);
                        var s3 = newNorm.substring(4, 6);
                        var s4 = newNorm.substring(6, 8);
                        var newVal = s1 + '.' + s2 + '.' + s3 + '.' + s4;
                        return newVal;
                    }
                } else
                {
                    return $no_rm;
                    bootbox.alert('Nomor RM harus Angka');
                }

            } else {
                return $no_rm;
                console.log('not valid parameter');
            }
        }
    });


    /*
     * ambil data poliklinik $urlPoli
     */
    function get_poliklinik(kode_pelayanan) {
        var val = kode_pelayanan;
        if (val.length) {
            $.ajax({
                url: "<?php echo $urlPoli; ?>",
                type: 'post',
                data: {key: val, varKonstantaTabelSubPoli: varKonstantaTabelSubPoli},
                success: function(respon) {
                    $("#cari_kode_poliklinik").html(respon);
                    $("#cari_kode_sub_poliklinik").html('<option value="">...</option>');
                    $("#cari_kode_poliklinik").change();
                }
            });
        } else {
            $("#cari_kode_poliklinik").html('<option value="">...</option>');
            $("#cari_kode_poliklinik").change();
            $("#cari_kode_sub_poliklinik").html('<option value="">...</option>');
            $("#cari_kode_sub_poliklinik").change();
        }
    }

    /*
     * mengambil option sub poliklinik
     * @param {type} kode_poliklinik
     * @returns {undefined} */
    function get_sub_poliklinik(kode_poliklinik) {
        var val = kode_poliklinik;
        if (val.length) {
            $.ajax({
                url: "<?php echo $urlSubPoli; ?>",
                type: 'post',
                data: {key: val, varKonstantaTabelSubPoli: varKonstantaTabelSubPoli},
                success: function(respon) {
                    $("#cari_kode_sub_poliklinik").html(respon);
                    $("#cari_kode_sub_poliklinik").change();
                }
            });
        } else {
            $("#cari_kode_sub_poliklinik").html('<option value="">...</option>');
            $("#cari_kode_sub_poliklinik").change();
        }
    }
</script>

<script>
    /*
     * aksi form di dalam modal pencarian pasien
     */
    $(document).on('click', '#cek_tgl_reg', function() {
        if ($(this).is(':checked')) {
            $('#cari_tgl_reg_awal').val(getServerDate());
            $('#cari_tgl_reg_awal').attr('required', true);
            $('#cari_tgl_reg_akhir').val(getServerDate());
            $('#cari_tgl_reg_akhir').attr('required', true);
        } else {
            $('#cari_tgl_reg_awal').val('');
            $('#cari_tgl_reg_awal').removeAttr('required');
            resetErrorValidationFieldPencarian('#cari_tgl_reg_awal');
            $('#cari_tgl_reg_akhir').val('');
            $('#cari_tgl_reg_akhir').removeAttr('required');
            resetErrorValidationFieldPencarian('#cari_tgl_reg_akhir');
        }
    });
    $(document).on('change', '#cari_tgl_reg_awal,#cari_tgl_reg_akhir', function() {
        if ($(this).val() !== '') {
            $('#cek_tgl_reg').prop('checked', true);
        } else {
            $('#cek_tgl_reg').prop('checked', false);
            $('#cari_tgl_reg_awal').removeAttr('required');
            resetErrorValidationFieldPencarian('#cari_tgl_reg_awal');
            $('#cari_tgl_reg_akhir').removeAttr('required');
            resetErrorValidationFieldPencarian('#cari_tgl_reg_akhir');
        }
    });
    $(document).on('changeDate', '#date_tgl_reg_awal', function() {
        if ($('#cari_tgl_reg_awal').val() !== '') {
            $('#cek_tgl_reg').prop('checked', true);
        } else {
            $('#cek_tgl_reg').prop('checked', false);
            $('#cari_tgl_reg_awal').removeAttr('required');
            resetErrorValidationFieldPencarian('#cari_tgl_reg_awal');
            $('#cari_tgl_reg_akhir').removeAttr('required');
            resetErrorValidationFieldPencarian('#cari_tgl_reg_akhir');
        }
    });
    $(document).on('changeDate', '#date_tgl_reg_akhir', function() {
        if ($('#cari_tgl_reg_akhir').val() !== '') {
            $('#cek_tgl_reg').prop('checked', true);
        } else {
            $('#cek_tgl_reg').prop('checked', false);
            $('#cari_tgl_reg_awal').removeAttr('required');
            resetErrorValidationFieldPencarian('#cari_tgl_reg_awal');
            $('#cari_tgl_reg_akhir').removeAttr('required');
            resetErrorValidationFieldPencarian('#cari_tgl_reg_akhir');
        }
    });

    $(document).on('click', '#cek_no_reg', function() {
        if ($(this).is(':checked')) {
            $('#cari_no_reg').attr('required', true);
        } else {
            $('#cari_no_reg').val('');
            $('#cari_no_reg').removeAttr('required');
            resetErrorValidationFieldPencarian('#cari_no_reg');
        }
    });
    $(document).on('change', '#cari_no_reg', function() {
        if ($(this).val() !== '') {
            clearOnChange();
            $('#cek_no_reg').prop('checked', true);
            $('#btn_cari_pasien').click();
        } else {
            $('#cek_no_reg').prop('checked', false);
            $(this).removeAttr('required');
            resetErrorValidationFieldPencarian('#cari_no_reg');
        }
    });
    $(document).on('click', '#cek_nama', function() {
        if ($(this).is(':checked')) {
            $('#cari_nama').attr('required', true);
        } else {
            $('#cari_nama').val('');
            $('#cari_nama').removeAttr('required');
            resetErrorValidationFieldPencarian('#cari_nama');
        }
    });
    $(document).on('change', '#cari_nama', function() {
        if ($(this).val() !== '') {
            clearOnChange();

            $('#cek_tgl_reg').prop('checked', true);
            $('#cari_tgl_reg_awal').val(getServerDate());
            $('#cari_tgl_reg_akhir').val(getServerDate());
	    
            $('#cek_nama').prop('checked', true);
            $('#btn_cari_pasien').click();
        } else {
            $('#cek_nama').prop('checked', false);
            $(this).removeAttr('required');
            resetErrorValidationFieldPencarian('#cari_nama');
        }
    });

    $(document).on('click', '#cek_no_order', function() {
        if ($(this).is(':checked')) {
            $('#cari_no_order').attr('required', true);
        } else {
            $('#cari_no_order').val('');
            $('#cari_no_order').removeAttr('required');
            resetErrorValidationFieldPencarian('#cari_no_order');
        }
    });
    $(document).on('change', '#cari_no_order', function() {
        if ($(this).val() !== '') {
            clearOnChange();
            $('#cek_no_order').prop('checked', true);
            $('#btn_cari_pasien').click();
        } else {
            $('#cek_no_order').prop('checked', false);
            $(this).removeAttr('required');
            resetErrorValidationFieldPencarian('#cari_no_order');
        }
    });

    $(document).on('click', '#cek_poliklinik', function() {
        if ($(this).is(':checked')) {
            $('#cari_kode_poliklinik').attr('required', true);
        } else {
            $('#cari_kode_poliklinik').val('');
            $('#cari_kode_poliklinik').removeAttr('required');
            resetErrorValidationFieldPencarian('#cari_kode_poliklinik');
        }
    });
    $(document).on('change', '#cari_kode_poliklinik', function() {
        if ($(this).val() !== '') {
            $('#cek_poliklinik').prop('checked', true);
        } else {
            if (setCekPoliklinik !== '1') {
                $('#cek_poliklinik').prop('checked', false);
                $(this).removeAttr('required');
                resetErrorValidationFieldPencarian('#cari_kode_poliklinik');
            } else {
                $('#cari_kode_poliklinik').attr('required', true);
            }
        }
    });
    $(document).on('click', '#cek_sub_poliklinik', function() {
        if ($(this).is(':checked')) {
            $('#cari_kode_sub_poliklinik').attr('required', true);
        } else {
            $('#cari_kode_sub_poliklinik').val('');
            $('#cari_kode_sub_poliklinik').removeAttr('required');
            resetErrorValidationFieldPencarian('#cari_kode_sub_poliklinik');
        }
    });
    $(document).on('change', '#cari_kode_sub_poliklinik', function() {
        if ($(this).val() !== '') {
            $('#cek_sub_poliklinik').prop('checked', true);
        } else {
            if (setCekSubPoliklinik !== '1') {
                $('#cek_sub_poliklinik').prop('checked', false);
                $(this).removeAttr('required');
                resetErrorValidationFieldPencarian('#cari_kode_sub_poliklinik');
            } else {
                $('#cari_kode_sub_poliklinik').attr('required', true);
            }
        }
    });
    $(document).on('click', '#cek_status_bayar', function() {
        if ($(this).is(':checked')) {
            $('#cari_kode_status_bayar').attr('required', true);
        } else {
            $('#cari_kode_status_bayar').val('');
            $('#cari_kode_status_bayar').removeAttr('required');
            resetErrorValidationFieldPencarian('#cari_kode_status_bayar');
        }
    });
    $(document).on('change', '#cari_kode_status_bayar', function() {
        if ($(this).val() !== '') {
            $('#cek_status_bayar').prop('checked', true);
        } else {
            $('#cek_status_bayar').prop('checked', false);
            $(this).removeAttr('required');
            resetErrorValidationFieldPencarian('#cari_kode_status_bayar');
        }
    });
    $(document).on('click', '#cek_status_pelayanan', function() {
        if ($(this).is(':checked')) {
            $('#cari_kode_status_pelayanan').attr('required', true);
        } else {
            $('#cari_kode_status_pelayanan').val('');
            $('#cari_kode_status_pelayanan').removeAttr('required');
            resetErrorValidationFieldPencarian('#cari_kode_status_pelayanan');
        }
    });
    $(document).on('change', '#cari_kode_status_pelayanan', function() {
        if ($(this).val() !== '') {
            $('#cek_status_pelayanan').prop('checked', true);
        } else {
            $('#cek_status_pelayanan').prop('checked', false);
            $(this).removeAttr('required');
            resetErrorValidationFieldPencarian('#cari_kode_status_pelayanan');
        }
    });

    /*
     * aksi ketika perubahan jenis pelayanan
     * @type @exp;@call;$@call;val
     */
    $(document).on('change', '#cari_kode_jenis_pelayanan', function() {
    	_modalcaripasien.getSessionGroupAllMstUnit({
    		kode_unit_parent: $(this).val(),
    		destination:'cari_kode_poliklinik'
    	});
       /* get_poliklinik($(this).val());*/
    });

    /*
     * aksi ketika perubahan poliklinik
     */
    $(document).on('change', '#cari_kode_poliklinik', function() {
    	_modalcaripasien.getSessionGroupAllMstUnit({
    		kode_unit_parent: $(this).val(),
    		destination:'cari_kode_sub_poliklinik'
    	});
        /*get_sub_poliklinik($(this).val());*/
    });

</script>

<!-- Aksi Pencarian -->
<script>
    /*
     *  status menampilkan tag status pelayanan, 
     *  $showStatusPelayanan dideklarasikan di file pengambil
     * @type String
     */
    var isShowStatusPelayanan = "<?php echo!empty($showStatusPelayanan) ? '1' : '0'; ?>";
    var isShowNoOrderLab = "<?php echo!empty($showNoOrderLab) ? '1' : '0'; ?>";
    var isShowStatus = false;//sebagai status on show pop up pencarian (untuk mendeteksi sudah shown)
    var defaultJenisPelayanan = "<?php echo!empty($defaultJenisPelayanan) ? $defaultJenisPelayanan : ''; ?>";
    var setCekPoliklinik = "<?php echo!empty($setCekPoliklinik) ? '1' : '0'; ?>";
    var setCekSubPoliklinik = "<?php echo!empty($setCekSubPoliklinik) ? '1' : '0'; ?>";
    /*
     * ketika pop up pencariantampil
     */
    $(document).on('shown', '#myModalCariPasien', function() {
        if (isShowStatus === false) {
            if (isShowStatusPelayanan === '1') {
                $('#filterStatusPelayananPencarianPasien').show();
            } else if (isShowStatusPelayanan === '0') {
                $('#filterStatusPelayananPencarianPasien').hide();
            }
            if (isShowNoOrderLab === '1') {
                $('#filterNoOrderLab').show();
            } else if (isShowNoOrderLab === '0') {
                $('#filterNoOrderLab').hide();
            }
            isShowStatus = true;
            clearFieldsPencarian('form_cari_pasien');
            removeRequiredPencarian('form_cari_pasien', '#cek_jenis_pelayanan, #cari_kode_jenis_pelayanan');
            resetValidationFormPencarian('form_cari_pasien');
            $('#cari_tgl_reg_awal').val(getServerDate());
            $('#cari_tgl_reg_akhir').val(getServerDate());
            $('#cari_tgl_reg_akhir').change();
            $('#cek_jenis_pelayanan').prop('checked', true);
            if (defaultJenisPelayanan !== '') {
                $('#cari_kode_jenis_pelayanan').val(defaultJenisPelayanan);
            }
            if (setCekPoliklinik === '1') {
                $('#cek_poliklinik').prop('checked', true);
                $('#cek_poliklinik').prop('disabled', true);
            }
            if (setCekSubPoliklinik === '1') {
                $('#cek_sub_poliklinik').prop('checked', true);
                $('#cek_sub_poliklinik').prop('disabled', true);
            }
            $('#cari_kode_jenis_pelayanan').attr('required', true);
            _modalcaripasien.getSessionGroupAllMstUnit({
	    		kode_unit_parent: $('#cari_kode_jenis_pelayanan').val(),
	    		destination:'cari_kode_poliklinik'
	    	});
            /*get_poliklinik($('#cari_kode_jenis_pelayanan').val());*/
            $('#data_cari_kunjungan_pasien').html('');
            $('#table_cari_data_kunjungan').tablePagination(optionsTablePencarian);
            $("#cari_no_rm").focus();
        }
    });

    /*
     * close pop up pencarian
     */
    $(document).on('click', '.close-pencarian-pasien', function() {
        $('#myModalCariPasien').modal('hide');
        isShowStatus = false;
    });

    $(document).on('click', 'tr.cari', function() {
        isShowStatus = false;
    });

    /*
     * proses pencarian pasien
     */
    $(document).on('click', '#btn_cari_pasien', function() {
        /*
         * cek apakah dropdown disabled
         */
        $("#cek_jenis_pelayanan").attr('disabled', false);
        var isDisablePelayanan = false;
        if ($("#cari_kode_jenis_pelayanan").is(":disabled")) {
            $("#cari_kode_jenis_pelayanan").attr('disabled', false);
            isDisablePelayanan = true;
        }
        var isDisableCheckPoli = false;
        if ($("#cek_poliklinik").is(":disabled")) {
            $("#cek_poliklinik").attr('disabled', false);
            isDisableCheckPoli = true;
        }
        var isDisablePoli = false;
        if ($("#cari_kode_poliklinik").is(":disabled")) {
            $("#cari_kode_poliklinik").attr('disabled', false);
            isDisablePoli = true;
        }
        var isDisableCheckSubPoli = false;
        if ($("#cek_sub_poliklinik").is(":disabled")) {
            $("#cek_sub_poliklinik").attr('disabled', false);
            isDisableCheckSubPoli = true;
        }
        var isDisableSubPoli = false;
        if ($("#cari_kode_sub_poliklinik").is(":disabled")) {
            $("#cari_kode_sub_poliklinik").attr('disabled', false);
            isDisableSubPoli = true;
        }
        var isDisableCheckStatusBayar = false;
        if ($("#cek_status_bayar").is(":disabled")) {
            $("#cek_status_bayar").attr('disabled', false);
            isDisableCheckStatusBayar = true;
        }
        var isDisableStatusBayar = false;
        if ($("#cari_kode_status_bayar").is(":disabled")) {
            $("#cari_kode_status_bayar").attr('disabled', false);
            isDisableStatusBayar = true;
        }
        var isDisableCheckStatusPelayanan = false;
        if ($("#cek_status_pelayanan").is(":disabled")) {
            $("#cek_status_pelayanan").attr('disabled', false);
            isDisableCheckStatusPelayanan = true;
        }
        var isDisableStatusPelayanan = false;
        if ($("#cari_kode_status_pelayanan").is(":disabled")) {
            $("#cari_kode_status_pelayanan").attr('disabled', false);
            isDisableStatusPelayanan = true;
        }
        $('#form_cari_pasien').validate({
            submitHandler: function(form) {
                $.ajax({
                    beforeSend: function() {
                        $("#loading").modal('show');
                        $("#cek_jenis_pelayanan").attr('disabled', false);
                        $("#cari_kode_jenis_pelayanan").attr('disabled', false);
                    },
                    type: 'POST',
                    url: "<?php echo $urlCari; ?>",
                    data: $('#form_cari_pasien').serialize() + '&varKonstantaTabelSubPoli=' + varKonstantaTabelSubPoli + '&varShowStopHariRawat=' + <?php echo!empty($showStop) ? $showStop : 0 ?> + '&varShowJenisHC=' + <?php echo!empty($showJenisHC) ? 1 : 0 ?> + '&varShowProsedurMasuk=' + <?php echo!empty($showProsedurMasuk) ? 1 : 0 ?>+ '&cari_produk_hasil_manual=' + <?php echo!empty($isProdukHasilManual) ? 1 : 0 ?>+ '&varShowSod=' + isShowNoOrderLab,
                    dataType: 'json',
                    error: function(xhr, status) {
                        /*
                         * disable jenis pelayanan
                         */
                        $("#cek_jenis_pelayanan").attr('disabled', true);
                        if (isDisablePelayanan === true) {
                            $("#cari_kode_jenis_pelayanan").attr('disabled', true);
                        }
                        if (isDisableCheckPoli === true) {
                            $("#cek_poliklinik").attr('disabled', true);
                        }
                        if (isDisablePoli === true) {
                            $("#cari_kode_poliklinik").attr('disabled', true);
                        }
                        if (isDisableCheckSubPoli === true) {
                            $("#cek_sub_poliklinik").attr('disabled', true);
                        }
                        if (isDisableSubPoli === true) {
                            $("#cari_kode_sub_poliklinik").attr('disabled', true);
                        }
                        if (isDisableCheckStatusBayar === true) {
                            $("#cek_status_bayar").attr('disabled', true);
                        }
                        if (isDisableStatusBayar === true) {
                            $("#cari_kode_status_bayar").attr('disabled', true);
                        }
                        if (isDisableCheckStatusPelayanan === true) {
                            $("#cek_status_pelayanan").attr('disabled', true);
                        }
                        if (isDisableStatusPelayanan === true) {
                            $("#cari_kode_status_pelayanan").attr('disabled', true);
                        }
                        $("#loading").modal('hide');
                        alert(status);
                    },
                    success: function(response) {
                        $("#loading").modal('hide');
                        if (response['data'] !== null) {
                            $("#data_cari_kunjungan_pasien").html(response['data']);
                            $('#table_cari_data_kunjungan').tablePagination(optionsTablePencarian);
                        } else {
                            alert(response['message']);
                            $("#data_cari_kunjungan_pasien").html('');
                            $('#table_cari_data_kunjungan').tablePagination(optionsTablePencarian);
                        }
                        /*
                         * disable jenis pelayanan
                         */
                        $("#cek_jenis_pelayanan").attr('disabled', true);
                        if (isDisablePelayanan === true) {
                            $("#cari_kode_jenis_pelayanan").attr('disabled', true);
                        }
                        if (isDisableCheckPoli === true) {
                            $("#cek_poliklinik").attr('disabled', true);
                        }
                        if (isDisablePoli === true) {
                            $("#cari_kode_poliklinik").attr('disabled', true);
                        }
                        if (isDisableCheckSubPoli === true) {
                            $("#cek_sub_poliklinik").attr('disabled', true);
                        }
                        if (isDisableSubPoli === true) {
                            $("#cari_kode_sub_poliklinik").attr('disabled', true);
                        }
                        if (isDisableCheckStatusBayar === true) {
                            $("#cek_status_bayar").attr('disabled', true);
                        }
                        if (isDisableStatusBayar === true) {
                            $("#cari_kode_status_bayar").attr('disabled', true);
                        }
                        if (isDisableCheckStatusPelayanan === true) {
                            $("#cek_status_pelayanan").attr('disabled', true);
                        }
                        if (isDisableStatusPelayanan === true) {
                            $("#cari_kode_status_pelayanan").attr('disabled', true);
                        }
                    }
                });
            }
        });
    });
</script>