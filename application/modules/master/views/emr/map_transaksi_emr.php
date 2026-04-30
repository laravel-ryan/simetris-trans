<style>
    .container {
        width: 95%;
        margin: auto;
        position: relative;
    }

    th { font-size: 11px; }
    td { font-size: 10px; }
</style>

<div  class="row">
    <span class="blinker right"><?php echo $info['title'] ?></span>
</div>
<br>

<div class="row" id="contentTemplate">
    <div class="col-xs-12">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h3 class="panel-title">&nbsp;Map Transaksi EMR</h3>
                <div style="position: relative">
                    <div id="loadingParent" class="small-spinner" style="position: absolute; top: -17px; z-index: 2; display: none; float: next; left: 12%;"></div>
                </div>
            </div>
            <div class="panel-body">
                <form id="formMappingTransaksiEMR" method="POST" class="form form-horizontal">
                    <input type="hidden" name="inputIdMapping" id="inputIdMapping" value="" />
                    <div class="row-fluid">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="inputJenisPelayanan" class="col-xs-12 col-sm-5 col-md-4 col-lg-4 control-label" style="text-align: left;">Jenis Pelayanan</label>
                                <div class="col-xs-12 col-sm-7 col-md-8 col-lg-8">
                                    <select id="inputJenisPelayanan" name="inputJenisPelayanan" class="form-control">
                                        <?php
                                        if (!empty($jenisPelayanan)) {
                                            foreach ($jenisPelayanan as $row) {
                                                echo '<option value="' . $row->RJPLY_KODE . '">' . $row->RJPLY_NAMA. '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inputInstalasi" class="col-xs-12 col-sm-4 col-md-4 col-lg-4 control-label" style="text-align: left;">Instalasi</label>
                                <div class="col-xs-12 col-sm-7 col-md-7 col-lg-8">
                                    <select id="inputInstalasi" name="inputInstalasi" class="form-control">
                                        <?php
                                        if (!empty($instalasi)) {
                                            foreach ($instalasi as $row) {
                                                echo '<option value="' . $row->MINS_KODE . '">'  . $row->MINS_KODE . " " . '&nbsp &nbsp &nbsp &nbsp &nbsp'. $row->MINS_NAMA. '</option>';
                                                // echo '<option value="' . $row->MINS_KODE . '">' . $row->MINS_NAMA. '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inputTransaksiEMR" class="col-sx-12 col-sm-4 col-md-4 col-lg-4 control-label" style="text-align: left;">Transaksi EMR</label>
                                <div class="col-xs-12 col-sm-7 col-md-8 col-lg-8">
                                    <select id="inputTransaksiEMR" name="inputTransaksiEMR" class="form-control">
                                        <?php
                                        if (!empty($transaksiEMR)) {
                                            foreach ($transaksiEMR as $row) {
                                                echo '<option value="' . $row->RTE_KODE . '">' . $row->RTE_NAMA. '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="col-lg-5 control-label" style="text-align: left;">Form Dinamis</label>
                                <!-- <div class="col-xs-12 col-sm-7 col-md-8 col-lg-8">
                                    <input type="text" id="inputFormDinamis" name="inputFormDinamis" class="form-control" required="" maxlength="100" />
                                </div> -->
                                <label for = "inputFormDinamisYa" class = "col-lg-2 radio-inline" style = "text-align: left;">
                                    <div class = "">
                                        <input type="radio" id="inputFormDinamisYa" name="inputFormDinamisYa" onChange="setCheckValue(this)" class=""/>Ya
                                    </div>
                                </label>
                                <label for = "inputFormDinamisTidak" class = "col-lg-2 radio-inline" style = "text-align: left;">
                                    <div class = "">
                                        <input type="radio" id="inputFormDinamisTidak" name="inputFormDinamisTidak" onChange="setCheckValue(this)" class=""/>Tidak
                                    </div>
                                </label>

                            </div>
                            <div class="form-group">
                                <label for="inputKategoriEMR" class="col-xs-12 col-sm-4 col-md-4 col-lg-4 control-label" style="text-align: left;">Kategori EMR</label>
                                <div class="col-lg-6" style= "padding-right: 0;">
                                    <select id="inputKategoriEMR" name="inputKategoriEMR" class="form-control">
                                        <?php
                                        if (!empty($kategoriEMR)) {
                                            foreach ($kategoriEMR as $row) {
                                                if ($row->PARENT == $row->CHILD) {
                                                    echo '<option value="' . $row->CHILD . '">' . $row->CHILD. "&nbsp &nbsp" .  $row->MKEMR_LABEL. '</option>';
                                                } else{
                                                    echo '<option value="' . $row->CHILD . '">' . $row->CHILD. "&nbsp &nbsp &nbsp &nbsp" .  $row->MKEMR_LABEL. '</option>';
                                                }
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-lg-2" style="padding-left: 0;">
                                    <button type="button" id="clearKategoriEMR" name="clearKategoriEMR" class="btn btn-danger">X</button>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inputNamaFile" class="col-sx-12 col-sm-4 col-md-4 col-lg-4 control-label" style="text-align: left;">Nama File</label>
                                <div class="col-lg-6" style= "padding-right: 0;">
                                    <input type="text" id="inputNamaFile" name="inputNamaFile" class="form-control" />
                                </div>
                                <div class="col-lg-2" style="padding-left: 0;">
                                    <button type="button" id="clearNamaFile" name="clearNamaFile" class="btn btn-danger">X</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="inputDivisi" class="col-xs-12 col-sm-4 col-md-4 col-lg-4 control-label" style="text-align: left;">Divisi</label>
                                <div class="col-lg-6" style= "padding-right: 0;">
                                    <select id="inputDivisi" name="inputDivisi" class="form-control">
                                        <?php
                                        if (!empty($divisi)) {
                                            foreach ($divisi as $row) {
                                                echo '<option value="' . $row->MDPLY_KODE . '">' . $row->MST_UNIT_INS_MINS_KODE. "&nbsp &nbsp" . $row->MDPLY_NAMA. '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                 <div class="col-lg-2" style="padding-left: 0;">
                                    <button type="button" id="clearDivisi" name="clearDivisi" class="btn btn-danger">X</button>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inputLihatNamaFile" class="col-xs-12 col-sm-4 col-md-4 col-lg-4 control-label" style="text-align: left;">Lihat Nama File</label>
                                <div class="col-lg-6" style= "padding-right: 0;">
                                    <input type="text" id="inputLihatNamaFile" name="inputLihatNamaFile" class="form-control" />
                                </div>
                                 <div class="col-lg-2" style="padding-left: 0;">
                                    <button type="button" id="clearLihatNamaFile" name="clearLihatNamaFile" class="btn btn-danger">X</button>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inputModul" class="col-xs-12 col-sm-4 col-md-4 col-lg-4 control-label" style="text-align: left;">Modul</label>
                                <div class="col-lg-6" style= "padding-right: 0;">
                                    <select id="inputModul" name="inputModul" class="form-control">
                                        <?php
                                        if (!empty($modul)) {
                                            foreach ($modul as $row) {
                                                echo '<option value="' . $row->MM_MODULID . '">' . $row->MM_MODULID. "&nbsp &nbsp". $row->MM_NAMA. '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                 <div class="col-lg-2" style="padding-left: 0;">
                                    <button type="button" id="clearModul" name="clearModul" class="btn btn-danger">X</button>
                                </div>
                            </div>
                            <div class="col-lg-5">
                                <div class="form-group">                                                                  
                                    <input type="checkbox" id="inputIsRequired" name="inputIsRequired" onChange="setCheckValue(this)" class="" />
                                    <label for="inputIsRequired" class="control-label">Required</label>                        
                                </div>
                            </div>
                            <div class="col-lg-5">
                                <div class="form-group">
                                    <input type="checkbox" id="inputIsAktif" name="inputIsAktif" onChange="setCheckValue(this)" class="" />
                                    <label for="inputIsAktif" class="control-label">Status Aktif</label>                               
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 text-center">
                        <div class="form-group">
                            <button type="button" id="btn-tambah" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i>&nbsp;Tambah</button>
                            <button type="button" id="btn-ubah" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i> Ubah</button>
                            <button type="submit" id="btn-simpan" class="btn btn-success btn-sm"><i class="fa fa-floppy-o"></i>&nbsp;Simpan</button>
                            <button type="button" id="btn-batal" class="btn btn-default btn-sm"><i class="fa fa-refresh"></i> Batal</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="panel panel-success">
            <div class="panel-heading">
                <h3 class="panel-title">&nbsp;Data Map Transaksi EMR</h3>
            </div>
            <div class="panel-body">
                <div class="row-fluid">
                    <div class="col-lg-12">
                        <table class="table table-bordered dt-responsive" id="tableMapTransaksiEMR" cellspacing="0" width="100%" >
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    var TP = function () {
        var $this = this;
        this.dtList;

        /*
         * general
         */
        this.addSeparatorTitik = function (strUang) {
            var uang = '' + strUang;
            if (uang.length > 3) {
                return $this.addSeparatorTitik(uang.substring(0, uang.length - 3)) + '.' + uang.substring(uang.length - 3, uang.length);
            } else {
                return uang;
            }
        };

        this.afterShowModal = function (time, callbackFunction) {
            setTimeout(function () {
                if (callbackFunction && typeof callbackFunction == 'function') {
                    callbackFunction();
                }
            }, time);
        };

        /*
         * end general
         */
        this.initListTemplate = function () {
            $this.dtList = $('#tableMapTransaksiEMR').DataTable({
                responsive: true,
                data: <?php echo $transaksi ?>,
                columnDefs: [
                    { orderable: false, targets: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11] }
                ],
                //order: [[1, 'asc']],
                columns: [
                    {name: 'MTE_KODE', data: 'MTE_KODE', title: 'NO', visible: true},
                    {name: 'RJPLY_NAMA', data: 'RJPLY_NAMA', title: 'JENIS PELAYANAN', visible: true},
                    {name: 'MINS_NAMA', data: 'MINS_NAMA', title: 'INSTALASI', visible: true},
                    {name: 'RTE_NAMA', data: 'RTE_NAMA', title: 'TRANSAKSI EMR', visible: true},
                    {name: 'MKEMR_LABEL', data: 'MKEMR_LABEL', title: 'KATEGORI EMR', visible: true},
                    {name: 'FORM_DINAMIS', data: 'FORM_DINAMIS', title: 'FORM', visible: true},
                    {name: 'MTE_FILE_NAME', data: 'MTE_FILE_NAME', title: 'NAMA_FILE', visible: true},
                    {name: 'MDPLY_NAMA', data: 'MDPLY_NAMA', title: 'DIVISI', visible: true},
                    {name: 'MTE_FILE_NAME_VIEW', data: 'MTE_FILE_NAME_VIEW', title: 'LIHAT NAMA FILE', visible: true},
                    {name: 'MM_NAMA', data: 'MM_NAMA', title: 'MODUL', visible: true},
                    {name: 'MTE_IS_REQUIRED', data: 'MTE_IS_REQUIRED', title: 'REQUIRED?', className: 'dt-center',
                        render: function (data, type, full, meta) {
                            var html = '';
                            if (data === '1') {
                                html += 'Required';
                            } else {
                                html += 'Tidak Required';
                            }
                            return html;
                        }
                    },
                    {name: 'MTE_ISAKTIF', data: 'MTE_ISAKTIF', title: 'AKTIF?', className: 'dt-center',
                        render: function (data, type, full, meta) {
                            var html = '';
                            if (data === '1') {
                                html += 'Aktif';
                            } else {
                                html += 'Tidak Aktif';
                            }
                            return html;
                        }
                    }
                ]
            });
        };
    };

</script>

<script>
    var _tp = new TP();

    function disableFormTemplate() {
        $('#inputIdMapping').prop('disabled', true);
        $('#inputJenisPelayanan').prop('disabled', true);
        $('#inputInstalasi').prop('disabled', true);
        $('#inputTransaksiEMR').prop('disabled', true);        
        //$('#inputFormDinamis').prop('disabled', true);
        $('#inputFormDinamisYa').prop('disabled', true);
        $('#inputFormDinamisTidak').prop('disabled', true);
        $('#inputKategoriEMR').prop('disabled', true);
        $('#inputNamaFile').prop('disabled', true);
        $('#inputDivisi').prop('disabled', true);
        $('#inputLihatNamaFile').prop('disabled', true);
        $('#inputModul').prop('disabled', true);
        $('#inputIsRequired').prop('disabled', true);
        $('#inputIsAktif').prop('disabled', true);

        $('#clearKategoriEMR').prop('disabled', true);
        $('#clearNamaFile').prop('disabled', true);
        $('#clearDivisi').prop('disabled', true);
        $('#clearLihatNamaFile').prop('disabled', true);
        $('#clearModul').prop('disabled', true);

        $('#btn-tambah').prop('disabled', false);
        $('#btn-ubah').prop('disabled', true);
        $('#btn-simpan').prop('disabled', true);
        $('#btn-batal').prop('disabled', true);
    }

    function enableFormTemplate() {
        $('#inputIdMapping').prop('disabled', false);
        $('#inputJenisPelayanan').prop('disabled', false);
        $('#inputInstalasi').prop('disabled', false);
        $('#inputTransaksiEMR').prop('disabled', false);        
        $('#inputFormDinamisYa').prop('disabled', false);
        $('#inputFormDinamisTidak').prop('disabled', false);
        $('#inputDivisi').prop('disabled', false);
        $('#inputLihatNamaFile').prop('disabled', false);
        $('#inputModul').prop('disabled', false);
        $('#inputIsRequired').prop('disabled', false);
        $('#inputIsAktif').prop('disabled', false);

        $('#clearDivisi').prop('disabled', false);
        $('#clearLihatNamaFile').prop('disabled', false);
        $('#clearModul').prop('disabled', false);

        $('#btn-tambah').prop('disabled', true);
        $('#btn-ubah').prop('disabled', true);
        $('#btn-simpan').prop('disabled', false);
        $('#btn-batal').prop('disabled', false);
    }

    function clearFormTemplate() {
        $('#inputIdMapping').val('');
        $('#inputJenisPelayanan').val('');
        $('#inputInstalasi').val(null).trigger('change');
        $('#inputTransaksiEMR').val(null).trigger('change');        
        $('#inputFormDinamisYa').prop('checked', false);
        $('#inputFormDinamisTidak').prop('checked', false);
        $('#inputKategoriEMR').val(null).trigger('change');
        $('#inputNamaFile').val('');       
        $('#inputDivisi').val(null).trigger('change');
        $('#inputLihatNamaFile').val('');
        $('#inputModul').val(null).trigger('change');
        $('#inputIsRequired').prop('checked', false);
        $('#inputIsAktif').prop('checked', false);
    }

    function setCheckValue(obj){
        if(obj.checked) {
            obj.value = '1';
        } else {
            obj.value = '0';
        }
    }

    function loadDataMappingTransaksiEMRById(params) {
        clearFormTemplate();
        disableFormTemplate();

        $.ajax({
            url: "<?php echo site_url('master/emr/map_transaksi_emr/load_mapping_by_id'); ?>",
            type: 'POST',
            dataType: 'json',
            data: {
                params: params
            },
            beforeSend: function (xhr) {
                $("#loading").modal('show');
            }
        }).done(function (res) {
            $("#loading").modal('hide');

            if (res.data) {
                $('#inputIdMapping').val(res.data[0].MTE_KODE);
                $('#inputJenisPelayanan').val(res.data[0].REF_JENIS_PELAYANAN_RJPLY_KODE);
                $('#inputInstalasi').val(res.data[0].MST_UNIT_INSTALASI_MINS_KODE).trigger('change');
                $('#inputTransaksiEMR').val(res.data[0].REF_TRANS_EMR_RTE_KODE).trigger('change');
                $('#inputKategoriEMR').val(res.data[0].MST_KAT_EMR_MKEMR_KODE).trigger('change');
                $('#inputNamaFile').val(res.data[0].MTE_FILE_NAME);
                $('#inputDivisi').val(res.data[0].MST_DIV_PLY_MDPLY_KODE).trigger('change');
                $('#inputLihatNamaFile').val(res.data[0].MTE_FILE_NAME_VIEW);
                $('#inputModul').val(res.data[0].MST_MODUL_MM_ID).trigger('change');
                
                if (res.data[0].MST_KAT_EMR_MKEMR_KODE !== null && res.data[0].MTE_FILE_NAME === null) {
                    $('#inputFormDinamisYa').prop('checked', true);
                    $('#inputFormDinamisTidak').prop('checked', false);
                } else if (res.data[0].MST_KAT_EMR_MKEMR_KODE === null && res.data[0].MTE_FILE_NAME === null) {
                    $('#inputFormDinamisYa').prop('checked', false);
                    $('#inputFormDinamisTidak').prop('checked', false);
                } else {
                    $('#inputFormDinamisYa').prop('checked', false);
                    $('#inputFormDinamisTidak').prop('checked', true);
                }

                if (res.data[0].MTE_IS_REQUIRED === '1') {
                    $('#inputIsRequired').prop('checked', true);
                } else {
                    $('#inputIsRequired').prop('checked', false);
                }

                if (res.data[0].MTE_ISAKTIF === '1') {
                    $('#inputIsAktif').prop('checked', true);
                } else {
                    $('#inputIsAktif').prop('checked', false);
                }

                $('#btn-tambah').prop('disabled', false);
                $('#btn-simpan').prop('disabled', true);
                $('#btn-ubah').prop('disabled', false);
                $('#btn-batal').prop('disabled', true);
            } else {
                showToast('error', res.msg);
            }
        }).fail(function (jqXHR, textStatus, errorThrown) {
            if (jqXHR.aborted) {
                showToast('error', 'Terjadi error saat request data template');
            }
            $("#loading").modal('hide');
        }).always(function () {
            $("#loading").modal('hide');
        });
    }

    function loadListTemplate () {
        $.ajax({
            url: "<?php echo site_url('master/emr/map_transaksi_emr/load_mapping'); ?>",
            type: 'POST',
            dataType: 'json',
            beforeSend: function (xhr) {
                $("#loading").modal('show');
                _tp.dtList.clear().draw();
                _tp.dtList.columns.adjust();
            }
        }).done(function (res) {
            $("#loading").modal('hide');
            if (res.data) {
                _tp.dtList.rows.add(res.data).draw();
            } else {
                showToast('error', res.msg);
            }
        }).fail(function (jqXHR, textStatus, errorThrown) {
            if (jqXHR.aborted) {
                showToast('error', 'Terjadi error saat request list template');
            }
            $("#loading").modal('hide');
        }).always(function () {
            $("#loading").modal('hide');
        });
    }

    $(document).ready(function () {
        _tp.initListTemplate();
        disableFormTemplate();

        $('#inputInstalasi').select2({
            width: $('#inputInstalasi').width() + 25
        });

        $('#inputTransaksiEMR').select2({
            width: $('#inputTransaksiEMR').width() + 25
        });

        $('#inputKategoriEMR').select2({
            width: $('#inputKategoriEMR').width() + 25
        });

        $('#inputDivisi').select2({
            width: $('#inputDivisi').width() + 25
        });

        $('#inputModul').select2({
            width: $('#inputModul').width() + 25
        });

        $(document).on('change', '#inputJenisPelayanan', function () {
           var val = $('#inputJenisPelayanan').val();
           if (val.length) {
                $.ajax({
                   url: "<?php echo site_url('master/emr/map_transaksi_emr/load_instalasi') ?>",
                   type: 'post',
                   data: {key: val, type: ''},
                   beforeSend: function () {
                    //console.log(val);
                       $("#inputInstalasi").empty();
                   },
                   success: function (html) {
                    //console.log(html);
                       $("#inputInstalasi").append(html);
                   }
                });
            }
        });

        $(document).on('change', '#inputInstalasi', function () {
           var val = $('#inputInstalasi').val();
           if (val != null) {
                var huruf=val.length;
                $.ajax({
                   url: "<?php echo site_url('master/emr/map_transaksi_emr/load_divisi') ?>",
                   type: 'post',
                   data: {key: val, huruf, type: ''},
                   beforeSend: function () {
                        console.log(val.length);
                       $("#inputDivisi").empty();
                   },
                   success: function (html) {
                    console.log(huruf);
                       $("#inputDivisi").append(html);
                   }
                });
           }
        });

        $(document).on('click', '#clearKategoriEMR', function () {
            $('#inputKategoriEMR').val(null).trigger('change');
        });

        $(document).on('click', '#clearNamaFile', function () {
            $('#inputNamaFile').val('');
        });

        $(document).on('click', '#clearDivisi', function () {
            $('#inputDivisi').val(null).trigger('change');
        });

        $(document).on('click', '#clearLihatNamaFile', function () {
            $('#inputLihatNamaFile').val('');
        });

        $(document).on('click', '#clearModul', function () {
            $('#inputModul').val(null).trigger('change');
        });

        $(document).on('click', '#inputFormDinamisYa', function () {
            $('#inputFormDinamisTidak').prop('checked', false);
            $('#inputNamaFile').val('');
            $('#inputNamaFile').prop('disabled', true);
            $('#clearNamaFile').prop('disabled', true);            
            $('#inputKategoriEMR').prop('disabled', false);
            $('#clearKategoriEMR').prop('disabled', false);          
            $('#inputKategoriEMR').val(null).trigger('change');
        });

        $(document).on('click', '#inputFormDinamisTidak', function () {            
            $('#inputFormDinamisYa').prop('checked', false);
            $('#inputKategoriEMR').val(null).trigger('change');
            $('#inputKategoriEMR').prop('disabled', true);
            $('#clearKategoriEMR').prop('disabled', true);
            $('#inputNamaFile').prop('disabled', false);
            $('#clearNamaFile').prop('disabled', false);                        
            $('#inputNamaFile').val('');
        });

        $(document).on('click', '#btn-tambah', function () {
            enableFormTemplate();
            clearFormTemplate();
            $('#inputIsAktif').prop('checked', true);

            $('#btn-tambah').prop('disabled', true);
            $('#btn-ubah').prop('disabled', true);
            $('#btn-simpan').prop('disabled', false);
            $('#btn-batal').prop('disabled', false);
        });

        $(document).on('click', '#btn-ubah', function (res) {
            enableFormTemplate();

            if ($('#inputKategoriEMR').val() != null){
                $('#inputKategoriEMR').prop('disabled', false);
                $('#clearKategoriEMR').prop('disabled', false);
            };
            if ($('#inputNamaFile').val() != ''){
                $('#inputNamaFile').prop('disabled', false);
                $('#clearNamaFile').prop('disabled', false);
            };    

            $('#btn-tambah').prop('disabled', true);
            $('#btn-simpan').prop('disabled', false);
            $('#btn-ubah').prop('disabled', true);
            $('#btn-batal').prop('disabled', false);
        });

        $(document).on('click', '#btn-batal', function () {
            
            disableFormTemplate();
            clearFormTemplate();
        });

        $(document).on('click', '#tableMapTransaksiEMR tbody tr', function () {
            var row = _tp.dtList.row(this).data();
            if (row) {
                $('#tableMapTransaksiEMR tbody tr').removeClass('selected');
                $(this).addClass('selected');
                var params = {
                    idMap: row.MTE_KODE
                };
                loadDataMappingTransaksiEMRById(params);
            } else {
                bootbox.alert('Identitas order kosong');
            }
        });

        $('#formMappingTransaksiEMR').validate({
            submitHandler: function (form) {
                $.ajax({
                    url: "<?php echo site_url('master/emr/map_transaksi_emr/save_mapping_emr'); ?>",
                    type: 'post',
                    dataType: 'json',
                    data: {
                        temp: $('#formMappingTransaksiEMR').serializeObject()
                    },
                    beforeSend: function (xhr) {
                        $("#loading").modal('show');
                    }
                }).done(function (res) {

                    $("#loading").modal('hide');
                    if (res.status === 1) {
                        showToast('success', res.msg);
                        loadListTemplate();
                        disableFormTemplate();
                    } else {
                        showToast('error', res.msg);
                    }
                }).fail(function (jqXHR, textStatus, errorThrown) {
                    if (jqXHR.aborted) {
                        showToast('error', 'Terjadi error saat proses simpan, silahkan ulangi');
                    }
                    $("#loading").modal('hide');
                }).always(function () {
                    $("#loading").modal('hide');
                });
                return false;
            }
        });
    });

</script>