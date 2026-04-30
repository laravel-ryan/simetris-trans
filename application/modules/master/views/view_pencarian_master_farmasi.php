<style>
    .tanggal_cari{
        margin-top: 5px;
        width:60px;
    }
    .modal-extra-width{
        margin-left: -470px;
        width: 950px;
    }
</style>

<div id="myModalCariPasien" class="modal hide fade modal-extra-width" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-header">
        <h3 id="myModalLabel">Pencarian Data Pasien</h3>
    </div>
    <div class="modal-body">
        <form class="well form-horizontal" method="post" id="form_cari_pasien">
            <table>
                <tr>
                    <td class="title">
                        <input type="checkbox" id="cek_tgl_reg" name="cek_tgl_reg" checked="">&nbsp;Tanggal Registrasi</td>
                    <td>
                        <div id="date_tgl_reg_awal" class="input-append date">
                            <input class="tanggal_cari" data-format="dd-MM-yyyy" type="text" name="cari_tgl_reg_awal" id="cari_tgl_reg_awal" value="<?php echo tglsekarang(); ?>"></input>
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
                            </span>
                        </div>
                        <span>s/d</span>
                        <div id="date_tgl_reg_akhir" class="input-append date">
                            <input class="tanggal_cari" data-format="dd-MM-yyyy" type="text" name="cari_tgl_reg_akhir" id="cari_tgl_reg_akhir" value="<?php echo tglsekarang(); ?>"></input>
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
                            </span>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="title"><input type="checkbox" id="cek_no_reg" name="cek_no_reg" >&nbsp;No. Registrasi</td>
                    <td><input type="text" id="cari_no_reg" name="cari_no_reg" placeholder=""></td>
                </tr>
                <tr>
                    <td class="title"><input type="checkbox" id="cek_no_rm" name="cek_no_rm" >&nbsp;No. RM</td>
                    <td><input type="text" id="cari_no_rm" name="cari_no_rm" placeholder=""></td>
                </tr>
                <tr>
                    <td class="title"><input type="checkbox" id="cek_nama" name="cek_nama" >&nbsp;Nama Pasien</td>
                    <td><input type="text" id="cari_nama" name="cari_nama" placeholder=""></td>
                </tr>
                <tr>
                    <td class="title"><input type="checkbox" id="cek_jenis_pelayanan" name="cek_jenis_pelayanan" >&nbsp;Jenis Pelayanan</td>
                    <td><select name="cari_kode_jenis_pelayanan" id="cari_kode_jenis_pelayanan"><?php echo showDropdownJenisPelayananVersiOption(); ?></select></td>
                </tr>
                <tr>
                    <td class="title"><input type="checkbox" id="cek_poliklinik" name="cek_poliklinik" >&nbsp;Poliklinik / Ruangan</td>
                    <td id="poliklinik"><select name="cari_kode_poliklinik" id="cari_kode_poliklinik"><option value="">...</option></select></td>
                </tr>
                <tr>
                    <td class="title"><input type="checkbox" id="cek_sub_poliklinik" name="cek_sub_poliklinik" >&nbsp;Detail Sub Pelayanan</td>
                    <td id="sub_poliklinik"><select name="cari_kode_sub_poliklinik" id="cari_kode_sub_poliklinik"><option value="">...</option></select></td>
                </tr>
                <tr>
                    <td colspan="2" align="right">
                        <button type="button" class="btn btn-success" id="btn_cari_pasien">Cari</button>
                    </td>
                </tr>
            </table>
        </form>
        <br>
        <!--<div style="width: 100%; max-height: 200px; overflow-y: scroll;" >-->
            <table id="table_cari_data_kunjungan" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Registrasi</th>
                        <th>No. Registrasi</th>
                        <th>No. RM</th>
                        <th>Nama Pasien</th>
                        <th>Jenis Pelayanan</th>
                        <th>Ruang / Poli</th>
                        <th>Status Pelayanan</th>
                        <th>Status Pembayaran</th>
                    </tr>
                </thead>
                <tbody id="data_cari_kunjungan_pasien">
                    <tr>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                </tbody>
            </table>
        <!--</div>-->
    </div>
    <div class="modal-footer">
        <button type="button" class="btn" data-dismiss="modal" aria-hidden="true">Tutup</button>
    </div>
</div>

<script>
    $(document).ready(function(){
        var options = {
                optionsForRows: [10, 20, 50],
                rowsPerPage: 5,
                firstArrow: (new Image()).src = "<?php echo base_url('assets/img/firstBlue.gif'); ?>",
                prevArrow: (new Image()).src = "<?php echo base_url('assets/img/prevBlue.gif'); ?>",
                lastArrow: (new Image()).src = "<?php echo base_url('assets/img/lastBlue.gif'); ?>",
                nextArrow: (new Image()).src = "<?php echo base_url('assets/img/nextBlue.gif'); ?>",
                topNav: false
            };
            
            //fungsi on lost focus input norm
                $(document).on('blur', '#cari_no_rm', function(){
                    var val = $(this).val();
                        if (val.length) {
                            rm = rmFormater(val);
                            setRmSeparator(rm);
                        }
                });
                    //fungsi set separator
                    function setRmSeparator(getRm) {
                        if(getRm.indexOf('.') === -1 && getRm.length){
                            s1 = getRm.substring(0,2);
                            s2 = getRm.substring(2,4);
                            s3 = getRm.substring(4,6);
                            s4 = getRm.substring(6,8);
                            newVal = s1+'.'+s2+'.'+s3+'.'+s4;
                            $('#cari_no_rm').val(newVal);
                        }
                    }
               
            
            //fungsi format no rm
                function rmFormater(noRm) {
                    length = noRm.length;
                    result = '';
                    for (i = length; i < 8; i++) {
                        result += '0';
                    }
                    return result + noRm;
                }
            
            $(document).on('click', '#btn_cari_pasien', function() {
                /*
                 * proses pencarian pasien
                 */
                /*
                 * cek apakah dropdown pelayanan disabled
                 */
                var is_disable_pelayanan = false;
                var cek_tgl_reg = '1';
                if ($("#cari_kode_jenis_pelayanan").is(":disabled")) {
                    $("#cari_kode_jenis_pelayanan").attr('disabled', false);
                    is_disable_pelayanan = true;
                }

                if ($('#cek_tgl_reg').is(":checked")) {
                    var cek_tgl_reg = '1';
                } else {
                    var cek_tgl_reg = '0';
                }
                if ($('#cek_no_reg').is(":checked")) {
                    var cek_no_reg = '1';
                } else {
                    var cek_no_reg = '0';
                }
                if ($('#cek_no_rm').is(":checked")) {
                    var cek_no_rm = '1';
                } else {
                    var cek_no_rm = '0';
                }
                if ($('#cek_nama').is(":checked")) {
                    var cek_nama = '1';
                } else {
                    var cek_nama = '0';
                }
                if ($('#cek_jenis_pelayanan').is(":checked")) {
                    var cek_jenis_pelayanan = '1';
                } else {
                    var cek_jenis_pelayanan = '0';
                }
                if ($('#cek_poliklinik').is(":checked")) {
                    var cek_poliklinik = '1';
                } else {
                    var cek_poliklinik = '0';
                }

                if ($('#cek_sub_poliklinik').is(":checked")) {
                    var cek_sub_poliklinik = '1';
                } else {
                    var cek_sub_poliklinik = '0';
                }

                var cari_tgl_reg_awal = $('#cari_tgl_reg_awal').val();
                var cari_tgl_reg_akhir = $('#cari_tgl_reg_akhir').val();
                var cari_no_reg = $('#cari_no_reg').val();
                var cari_no_rm = $('#cari_no_rm').val();
                var cari_nama = $('#cari_nama').val();
                var cari_kode_jenis_pelayanan = $('#cari_kode_jenis_pelayanan').val();
                var cari_kode_poliklinik = $('#cari_kode_poliklinik').val();
                var cari_kode_sub_poliklinik = $('#cari_kode_sub_poliklinik').val();

                if ((cari_tgl_reg_awal.length) || (cari_tgl_reg_akhir.length) || (cari_no_reg.length) ||
                        (cari_no_rm.length) || (cari_nama.length) || (cari_kode_jenis_pelayanan.length) || (cari_kode_poliklinik.length) || (cari_kode_sub_poliklinik.length)) {
                    $.ajax({
                        url: "<?php echo site_url('pelayanan/pelayanan_ambulan/cariPasien') ?>",
                        type: 'post',
                        data: {
                            cari_tgl_reg_awal: cari_tgl_reg_awal,
                            cari_tgl_reg_akhir: cari_tgl_reg_akhir,
                            cari_no_reg: cari_no_reg,
                            cari_no_rm: cari_no_rm,
                            cari_nama: cari_nama,
                            cari_kode_jenis_pelayanan: cari_kode_jenis_pelayanan,
                            cari_kode_poliklinik: cari_kode_poliklinik,
                            cari_kode_sub_poliklinik: cari_kode_sub_poliklinik,
                            cek_tgl_reg: cek_tgl_reg,
                            cek_no_reg: cek_no_reg,
                            cek_no_rm: cek_no_rm,
                            cek_nama: cek_nama,
                            cek_jenis_pelayanan: cek_jenis_pelayanan,
                            cek_poliklinik: cek_poliklinik,
                            cek_sub_poliklinik: cek_sub_poliklinik
                        },
                        success: function(respon) {
                            if (respon !== '') {
                                $("#data_cari_kunjungan_pasien").html(respon);
                                $('table#table_cari_data_kunjungan').tablePagination(options);
                            } else {
                                $("#data_cari_kunjungan_pasien").html('');
                                alert("Tidak ada data kunjungan");
                            }
                            if (is_disable_pelayanan === true) {
                                $("#cari_kode_jenis_pelayanan").attr('disabled', true);
                            }
                        }
                    });
                }
            });
    });
    
    $(document).on("keydown", "input,select,textarea", function(event) {
        if (event.keyCode === 13) {
            /*
             * FITUR FORM ENTER
             * @type @exp;@call;$@call;find
             */
            var formInput = $('#form_cari_pasien').find('input,select,textarea');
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

    /**
     * fungsi pop up pencarian
     */

    // aksi form di dalam modal pencarian list kunjungan 
    $(document).on('change', '#cari_tgl_reg_awal, #cari_tgl_reg_akhir', function() {
        if ($(this).val() !== '') {
            $('#cek_tgl_reg').prop('checked', true);
        } else {
            $('#cek_tgl_reg').prop('checked', false);
        }
    });
    $(document).on('change', '#cari_no_reg', function() {
        if ($(this).val() !== '') {
            $('#cek_no_reg').prop('checked', true);
        } else {
            $('#cek_no_reg').prop('checked', false);
        }
    });
    $(document).on('change', '#cari_no_rm', function() {
        if ($(this).val() !== '') {
            $('#cek_no_rm').prop('checked', true);
        } else {
            $('#cek_no_rm').prop('checked', false);
        }
    });
    $(document).on('change', '#cari_nama', function() {
        if ($(this).val() !== '') {
            $('#cek_nama').prop('checked', true);
        } else {
            $('#cek_nama').prop('checked', false);
        }
    });
    $(document).on('change', '#cari_kode_jenis_pelayanan', function() {
        if ($(this).val() !== '') {
            $('#cek_jenis_pelayanan').prop('checked', true);
        } else {
            $('#cek_jenis_pelayanan').prop('checked', false);
        }
    });
    $(document).on('change', '#cari_kode_poliklinik', function() {
        if ($(this).val() !== '') {
            $('#cek_poliklinik').prop('checked', true);
        } else {
            $('#cek_poliklinik').prop('checked', false);
        }
    });
    $(document).on('change', '#cari_kode_sub_poliklinik', function() {
        if ($(this).val() !== '') {
            $('#cek_sub_poliklinik').prop('checked', true);
        } else {
            $('#cek_sub_poliklinik').prop('checked', false);
        }
    });


    $(function() {
        /*
         * aktifakan input tanggal registrasi
         */
        $('#date_tgl_reg_awal').datetimepicker({
            language: 'pt-BR',
            autoclose: true,
            endDate: new Date()
        });
            $(document).on('focus', '#cari_tgl_reg_awal', function() {
                $(this).mask("99-99-9999");
            });
        
    });

    $(function() {
        /*
         * aktifakan input tanggal registrasi
         */
        $('#date_tgl_reg_akhir').datetimepicker({
            language: 'pt-BR',
            autoclose: true,
            endDate: new Date()
        });
            $(document).on('focus', '#cari_tgl_reg_akhir', function() {
                $(this).mask("99-99-9999");
            });
    });

    $(document).on('change', '#cari_kode_jenis_pelayanan', function() {
        /*
         * aksi ketika perubahan jenis pelayanan
         * @type @exp;@call;$@call;val
         */
        get_poliklinik($(this).val());
    });

    function get_poliklinik(kode_pelayanan) {
        /*
         * ambil data poliklinik
         */
        var val = kode_pelayanan;
        if (val.length) {
            $.ajax({
                url: "<?php echo site_url('pelayanan/pelayanan_ambulan/loadPoliklinik') ?>",
                type: 'post',
                data: {key: val, type: ''},
                success: function(respon) {
                    
                    $("#cari_kode_poliklinik").html(respon);
                    $("#cari_kode_sub_poliklinik").html('<option value="">...</option>');
                }
            });
        } else {
            $("#cari_kode_poliklinik").html('<option value="">...</option>');
            $("#cari_kode_sub_poliklinik").html('<option value="">...</option>');
        }
    }

    $(document).on('change', '#cari_kode_poliklinik', function() {
        /*
         * aksi ketika perubahan poliklinik
         */
        get_sub_poliklinik($(this).val());
    });

    function get_sub_poliklinik(kode_poliklinik) {
        var val = kode_poliklinik;
        if (val.length) {
            $.ajax({
                url: "<?php echo site_url('pelayanan/pelayanan_ambulan/loadSubPoliklinik') ?>",
                type: 'post',
                data: {key: val, type: ''},
                success: function(respon) {
                    $("#cari_kode_sub_poliklinik").html(respon);
                }
            });
        } else {
            $("#cari_kode_sub_poliklinik").html('<option value="">...</option>');
        }
    }

    
</script>