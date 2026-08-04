<?php 
/**
 * Modal for Transaksi Distribusi Labu Darah
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 17-01-2017  Tri Adi          Initial
 */
?>

<div id="mdlPencarianPasienPermintaanDarah" class="modal hide fade modal-medium-width modal-center" tabindex="-1" role="dialog" aria-labelledby="mdlCariPaseinPermintaanDarah" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlCariPaseinPermintaanDarah"><span id="judulWo">Pencarian Data WO</span></h3>
    </div>
    <div class="modal-body">
        <div class="row-fluid">
            <form id="frmPencarian" method="POST" action="#" class="form-inline">
                <div class="span6">
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariTglReg" name="cbCariTglReg" checked disabled>
                        <div class="input-prepend">
                            <span class="add-on left-col col-small">
                                <label for="inputCariTglRegAwal">Tgl Registrasi</label>
                            </span>
                            <div id="dateTglRegAwal" class="input-append date">
                                <input type="text" id="inputCariTglRegAwal" class="input-date date-masked" value="" 
                                       data-format="dd-mm-yyyy" type="text" name="inputCariTglRegAwal" readonly>
                                <span class="add-on" id="pickTglRegAwal">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                            <div class="add-on">s/d</div>
                            <div id="dateTglRegAkhir" class="input-append date">
                                <input type="text" id="inputCariTglRegAkhir" class="input-date date-masked" value="" 
                                       data-format="dd-mm-yyyy" type="text" name="inputCariTglRegAkhir" readonly>
                                <span class="add-on" id="pickTglRegAkhir">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariNoRm" name="cbCariNoRm">  
                        <div class="input-prepend">
                            <span class="add-on left-col col-small">
                                <label for="inputCariNoRm">No. RM</label>
                            </span>
                            <input id="inputCariNoRm" type="text" name="inputCariNoRm" class="noRm">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariNoReg" name="cbCariNoReg">
                        <div class="input-prepend">
                            <span class="add-on left-col col-small">
                                <label for="inputCariNoReg">No. Registrasi</label>
                            </span>
                            <input id="inputCariNoReg" type="text" name="inputCariNoReg">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariNama" name="cbCariNama">
                        <div class="input-prepend">
                            <span class="add-on left-col col-small">
                                <label for="inputCariNama">Nama Pasien</label>
                            </span>
                            <input id="inputCariNama" type="text" name="inputCariNama">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariNoRm" name="cbCariNoRm">  
                        <div class="input-prepend">
                            <span class="add-on left-col col-small">
                                <label for="inputNoBarcode">No. Barcode</label>
                            </span>
                            <input id="inputNoBarcode" type="text" name="inputNoBarcode" />
                        </div>
                    </div>
                </div>
                <div class="span6">
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariPelayanan" name="cbCariPelayanan">
                        <div class="input-prepend">
                            <span class="add-on left-col col-small">
                                <label for="inputCariPelayanan">Pelayanan</label>
                            </span>
                            <select id="inputCariPelayanan" name="inputCariPelayanan">
                                <?php echo showDropdownJenisPelayananVersiOption("02", array("04","05","06")); ?>
                            </select>
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariInstalasi" name="cbCariInstalasi">  
                        <div class="input-prepend">
                            <span class="add-on left-col col-small">
                                <label for="inputCariInstalasi">Instalasi</label>
                            </span>
                            <select id="inputCariInstalasi" name="inputCariInstalasi">
                                <option value="">...</option>
                            </select>
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariPoli" name="cbCariPoli">  
                        <div class="input-prepend">
                            <span class="add-on left-col col-small">
                                <label for="inputCariPoli">Ruang / Poli</label>
                            </span>
                            <select id="inputCariPoli" name="inputCariPoli">
                                <option value="">...</option>
                            </select>
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariKamar" name="cbCariKamar">  
                        <div class="input-prepend">
                            <span class="add-on left-col col-small">
                                <label for="inputCariKamar">Kamar</label>
                            </span>
                            <select id="inputCariKamar" name="inputCariKamar">
                                <option value="">...</option>
                            </select>
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariNoWo" name="cbCariNoWo">  
                        <div class="input-prepend">
                            <span class="add-on left-col col-small">
                                <label for="inputNoWo">No. WO</label>
                            </span>
                            <input id="inputNoWo" type="text" name="inputNoWo" />
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="row-fluid well">
            <div class="row-fluid">
                <div class="row-fluid wrapper-judul">
                    <div class="span6">
                        <h4 class="judul">HASIL PENCARIAN</h4>
                    </div>
                    <div class="span6">
                        <div class="btn-group right" style="margin-top: 6px; ">
                            <button type="button" id="btnSubmitPencarian" class="btn btn-success"><i class="fa fa-lg fa-search"></i> Cari</button>
                            <button type="button" id="btnSubmitTambah" class="btn btn-success" style="display: none;"><i class="fa fa-lg fa-search"></i> Cari</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row-fluid">
                <div style="position: relative">
                    <div class="header_caption ui-widget-header ui-corner-top"></div>
                    <div id="tblLoadingAnimationHasilPencarian" class="small-spinner" style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
                </div>
                <div class="ui-widget-header ui-corner-all ui-helper-clearfix" id="divHasilPencarian">
                    <table id="tblHasilPencarianPasienPermintaanDarah">
                        <thead>
                            <tr>
                                <th width="10">No.</th>
                                <th width="100">No. Registrasi</th>
                                <th width="50">Tgl. WO</th>
                                <th width="50">Nomor WO</th>
                                <th width="50">No. RM</th>
                                <th>Nama</th>
                
                            </tr>
                        </thead>
                        <tbody id="tbodyHasilPencarianPasienPermintaanDarah"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <div id="containerBtnAksiPencarian">
            <button id="btnBatalPencarian" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
        </div>
    </div>
</div>
<!--END OF MODAL-->

<!--script global-->
<script type="text/javascript">
    
    var $tblHasilPencarianPasienPermintaanDarah;

    $(document).ready(function () {
        
        // Initialize DataTable (data hanya diload saat tombol Cari diklik)
        $tblHasilPencarianPasienPermintaanDarah = $('#tblHasilPencarianPasienPermintaanDarah').DataTable({
            scrollY: "200px",
            scrollX: false,
            paging: false,
            bFilter: true,
            dom: 't',
            columns: [
                {data: null, name: "no"},
                {data: "noreg", className: 'col-center'},
                {data: "tgl_reg", className: 'col-center'},
                {data: "no_wo", className: 'col-center'},
                {data: "norm", className: 'col-center'},
                {data: "nama"},
                {data: "ruang", "visible": false},
                {data: "kamar", "visible": false},
                {data: "kelas", "visible": false},
                {data: "id_kunj", "visible": false},
                {data: "id_wo", "visible": false},
                {data: "tgl_wo", "visible": false},
                {data: "jam_wo", "visible": false},
                {data: "tgl_lahir", "visible": false},
                {data: "umur", "visible": false},
                {data: "alamat", "visible": false},
                {data: "goldar", "visible": false},
                {data: "rhesus", "visible": false},
                {data: "komp_darah", "visible": false},
                {data: "jml_req", "visible": false},
                {data: "jml_dist", "visible": false},
                {data: "ruang_kode", "visible": false},
                {data: "dokter", "visible": false},
                {data: "tgl_dist", "visible": false},
                {data: "jam_dist", "visible": false},
                {data: "pengambil", "visible": false}
            ],
            rowCallback: function (row, data, index) {
                var no = index + 1;
                $(row).find('td:eq(0)').html(no);
            }
        });

        $(document).on('shown', '#mdlPencarianPasienPermintaanDarah', function () {
            clearFields('frmPencarian');
            $tblHasilPencarianPasienPermintaanDarah.clear().draw();
            $tblHasilPencarianPasienPermintaanDarah.columns.adjust();
            
            $('#cbCariTglReg').prop('checked', true);
            $('#inputCariTglRegAwal').val(getServerDate());
            $('#inputCariTglRegAkhir').val(getServerDate());
            $('#inputCariTglRegAwal').focus();
            $("#inputCariPelayanan").val("02").change();
            $('#cbCariPelayanan').prop("checked",true);
        });

        $(document).on('hidden', '#mdlPencarianPasienPermintaanDarah', function () {
            clearFields('frmPencarian');
            $tblHasilPencarianPasienPermintaanDarah.clear().draw();
        });

        $(document).on('click', '#btnSubmitPencarian', function () {
            $('#tblLoadingAnimationHasilPencarian').show();

            $.ajax({
                url: '<?php echo site_url('uptd/trans_permintaan/cariDataPasien'); ?>',
                type: 'post',
                data: $('#frmPencarian').serializeObject(),
                dataType: 'json',
                success: function (response) {
                    $tblHasilPencarianPasienPermintaanDarah.clear();
                    if (response.status && response.data) {
                        $tblHasilPencarianPasienPermintaanDarah.rows.add(response.data);
                    } else {
                        toastr.error(response.msg);
                    }
                    $tblHasilPencarianPasienPermintaanDarah.draw();

                    $('#tblLoadingAnimationHasilPencarian').hide();
                },
                error: function () {
                    toastr.error('Terjadi masalah saat ambil data Pasien. Silahkan cek kembali');
                    $('#tblLoadingAnimationHasilPencarian').hide();
                }
            });
        });

        // $(document).on('click', '#tblHasilPencarianPasienPermintaanDarah tr', function () {
        //     var $tr = $(this);
        //     var data = $tblHasilPencarianPasienPermintaanDarah.row($tr).data();

        //     if (data && typeof data.id_kunj !== 'undefined') {
        //         clearFields('frmPasien');
        //         $('#btnTambahWOLabuDarah').prop('disabled', false);

        //         saveDataPasien(data);

        //         $('#inputDokterDpjp').val(data.dokter_dpjp);
        //         $('#inputRuanganTerakhir').val(data.ruang_terakhir);
        //         $('#inputNamaPasien').val(data.nama);
        //         $('#inputUmur').val(data.umur);
        //         $('#inputTglLahir').val(data.tgl_lahir);
        //         $('#inputAlamat').val(data.alamat_lengkap);
        //         $('#inputNoRm').val(data.norm);

        //         $('#inputDokterDpjp').val(data.dokter_dpjp);
        //         $('#inputKodeDokterDpjp').val(data.kode_pegawai_dpjp);

        //         $('#inputCaraBayar').val(data.cara_bayar);

        //         $('#inputIdWo').val(data.id_wo);
        //         $('#inputNoWo').val(data.no_wo);
        //         $('#inputNoReg').val(data.noreg);

        //         var register = data.tgl_jam_reg ? data.tgl_jam_reg.split(' ') : '';
        //         var tglReg = register ? register[0] : '';
        //         var jamReg = register ? register[1] : '';
        //         $('#inputTglReg').val(tglReg);
        //         $('#inputJamReg').val(jamReg);
        //         $('#inputGolDarah').val(data.goldar);
        //         $('#inputRhesus').val(data.rhesus_nama);

        //         $('#inputRuang').val(data.ruang_kode);
        //         $('#inputDokter').val(data.dokter);

        //         $('#input_general_norm').val(data.norm);
        //         $('#input_general_kode_kunjungan').val(data.id_kunj);
        //         $('#input_general_noreg').val(data.noreg);
        //         $('#input_general_nama_poli').val(data.ruang);
        //         $('#input_general_kode_poli').val(data.ruang_kode);
        //         $('#input_general_kode_ruang_rawat').val(data.id_tr_ruang_rawat);
        //         $('#InputKodeGolonganDarah').val(data.goldar);
        //         $('#hiddenKodeGolonganDarah').val(data.goldar);
        //         $('#hiddenKodeRhesus').val(data.rhesus);

        //         setDataWo();
        //         if (parseInt(data.id_wo) > 0) {
        //             $('#inputTglDistribusi').val((data.tgl_dist === null) ? getServerDate() : data.tgl_dist);
        //             $('#inputJamDistribusi').val((data.jam_dist === null) ? getServerTime() : data.jam_dist);
        //         } else {
        //             $('#inputKomponenDarah').val('');
        //             $('#inputJmlPermintaan').val('0');
        //             $('#inputJmlDistribusi').val('0');
        //         }
        //     }

        //     $('#mdlPencarianPasienPermintaanDarah').modal('hide');
        // });
        
        $(document).on('change', '#inputCariPelayanan', function() {
            $.ajax({
                url: "<?php echo site_url('uptd/trans_distribusi/getPoliklinikByParent') ?>",
                type: 'post',
                data: {key: $(this).val()},
                success: function(html) {
                    $("#inputCariInstalasi").empty();
                    $("#inputCariInstalasi").append(html);
                    $("#inputCariPoli").empty();
                    $("#inputCariKamar").empty();
                }
            });
        });
        
        $(document).on('change', '#inputCariInstalasi', function() {
            $.ajax({
                url: "<?php echo site_url('uptd/trans_distribusi/getPoliklinikByParent') ?>",
                type: 'post',
                data: {key: $(this).val()},
                success: function(html) {
                    $("#inputCariPoli").empty();
                    $("#inputCariPoli").append(html);
                    $("#inputCariKamar").empty();
                }
            });
        });
        
        $(document).on('change', '#inputCariPoli', function() {
            $.ajax({
                url: "<?php echo site_url('uptd/trans_distribusi/getKamarByRuang') ?>",
                type: 'post',
                data: {key: $(this).val()},
                success: function(html) {
                    $("#inputCariKamar").empty();
                    $("#inputCariKamar").append(html);
                }
            });
        });
        
        $('#frmPencarian').find('input, select, textarea').each(function () {
            var $this = $(this);

            if ($this.is('[type="checkbox"]')) {
                $this.on('change', function () {
                    if ($this.is(':checked')) {
                        $this.next().find('input').focus();
                    } else {
                        $this.next().find('input').val('');
                    }
                });
            } else {
                $this.on('focus', function () {
                    $this.closest('div.inputContainer').find('[type="checkbox"]').prop('checked', true);
                });

                $this.on('keydown', function (e) {
                    if (e.keyCode == 13) {
                        $('#btnSubmitPencarian').click();
                    }
                });
            }
        });

        $(document).on('click', '#cbCariTglReg', function () {
            if ($(this).prop("checked") === false) {
                $('#inputCariTglRegAwal').val('');
                $('#inputCariTglRegAkhir').val('');
            }
        });

        $(document).on('click', '#cbCariNoRm', function () {
            if ($(this).prop("checked") === false) {
                $('#inputCariNoRm').val('');
            }
        });

        $(document).on('click', '#cbCariNoReg', function () {
            if ($(this).prop("checked") === false) {
                $('#inputCariNoReg').val('');
            }
        });

        $(document).on('click', '#cbCariNama', function () {
            if ($(this).prop("checked") === false) {
                $('#inputCariNama').val('');
            }
        });

        $(document).on('click', '#cbCariPelayanan', function () {
            if ($(this).prop("checked") === false) {
                $('#inputCariPelayanan').val($('#inputCariPelayanan option:first').val());
            }
        });

        $(document).on('click', '#cbCariInstalasi', function () {
            if ($(this).prop("checked") === false) {
                $('#inputCariInstalasi').val($('#inputCariInstalasi option:first').val());
            }
        });

        $(document).on('click', '#cbCariPoli', function () {
            if ($(this).prop("checked") === false) {
                $('#inputCariPoli').val($('#inputCariPoli option:first').val());
            }
        });

    });
    
</script>
