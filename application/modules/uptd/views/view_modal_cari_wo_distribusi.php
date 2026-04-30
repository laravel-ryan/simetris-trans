<?php 
/**
 * Modal for Transaksi Distribusi Labu Darah
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 17-01-2017  Tri Adi          Initial
 */
?>

<div id="mdlPencarian" class="modal hide fade modal-medium-width modal-center" tabindex="-1" role="dialog" aria-labelledby="mdlPencarianLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlPencarianLabel"><span id="judulWo">Pencarian Data WO</span></h3>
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
                    <table id="tblHasilPencarian">
                        <thead>
                            <tr>
                                <th width="10">No.</th>
                                <th width="100">No. Registrasi</th>
                                <th width="50">Tgl. WO</th>
                                <th width="50">Nomor WO</th>
                                <th width="50">No. RM</th>
                                <th>Nama</th>
                                <th width="100">Ruang</th>
                                <th width="40">Kamar</th>
                                <th width="70">Kelas</th>
                            </tr>
                        </thead>
                        <tbody id="tbdHasilPencarian"></tbody>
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
    
    $(document).ready(function () {
        
        $(document).on('shown', '#mdlPencarian', function () {
            clearFields('frmPencarian');
            $tblHasilPencarian.clear().draw();
            $tblHasilPencarian.columns.adjust();
            
            $('#cbCariTglReg').prop('checked', true);
            $('#inputCariTglRegAwal').val(getServerDate());
            $('#inputCariTglRegAkhir').val(getServerDate());
            $('#inputCariTglRegAwal').focus();
            $("#inputCariPelayanan").val("02").change();
            $('#cbCariPelayanan').prop("checked",true);
        });

        $(document).on('hidden', '#mdlPencarian', function () {
            clearFields('frmPencarian');
            $tblHasilPencarian.clear().draw();
        });
        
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
