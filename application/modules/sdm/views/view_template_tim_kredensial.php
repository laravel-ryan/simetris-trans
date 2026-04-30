<style>
    .handsontable .luar-rs{
        background-color: #eeeeee !important;
    }
    .handsontable .dalam-rs{
        background-color: #FFF !important;
    }
    .handsontable .readOnly{
        background-color: #eeeeee !important;
    }
    .currentTemplate{
        background-color: lightgreen !important;
    }
</style>

<div class="row-fluid well" style="margin-bottom: 25px;">
        <div class="row-fluid wrapper-judul">
            <h4 class="judul">DATA TEMPLATE TIM KREDENSIAL</h4>
            <div class="btn-group right" style="margin-top: 6px;" id="div_kompetensi_file_btn">
                <button type="button" id="btnTambahTemplateTAK" class="btn btn-primary"><i class="fa fa-lg fa-save"></i> Tambah Template</i></button>
            </div>
        </div>
        <table id="tblTemplateTimTAK" class="table table-bordered" style="width: 100%;">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Template</th>
                    <th>Tim Kredensial</th>
                    <th>Status Aktif</th>
                    <th>Detail</th>
                </tr>
            </thead>
        </table>
</div>

<div id="divDetailTemplateTAK" class="row-fluid well hide">
    <div class="row-fluid wrapper-judul">
        <h4 class="judul">DETAIL TEMPLATE TIM KREDENSIAL</h4>
        <div class="btn-group right" style="margin-top: 6px;" id="div_kompetensi_file_btn">
            <button type="button" id="btnTambahDetTemplateTAK" class="btn btn-primary"><i class="fa fa-lg fa-save"></i> Tambah Anggota</i></button>
            <button type="button" id="btnSimpanTemplateTAK" class="btn btn-success"><i class="fa fa-lg fa-save"></i> Simpan Template</i></button>
        </div>
    </div>
    <form id="formTemplateTAK">
        <br><br>
        <input type="hidden" class="form-control" id="kodeTemplateTAK" name="kodeTemplateTAK" readonly>
        <input type="hidden" class="form-control" id="src_modul" name="src_modul">
        <div class="span4">
            <table>
                <tr>
                    <td class="nowrap"><label>Nama Template</label></td>
                    <td>:
                        <input type="text" id="inputNamaTemplateTAK" name="inputNamaTemplateTAK" required></textarea>
                    </td>
                </tr>
                <tr>
                    <td style="width: 150px;"><label>Tim Kredensial</label></td>
                    <td>:
                        <?php dropdownTimKredensialPegawai('id="inputTimKredensialTAK" name="inputTimKredensialTAK" disabled', TRUE)?>
                    </td>
                </tr>
                <tr>
                    <td class="nowrap"><label>Aktif</label></td>
                     <td>:
                        <input type="checkbox" name="isAktifTAK" id="isAktifTAK" value="1">
                    </td>
                </tr>                
            </table>
            <br><br>
        </div>
        <div class="span12" style="margin-left: 0px;">
            <div id="hotContentDetTemplate"></div>
        </div>
    </form>
</div>

<script type="text/javascript">
    var TemplateTim = function () {
        var self = this;
        this.$tableInstance = '';
        this.$hotContentDetTemplate = $('#hotContentDetTemplate');
        this.$hotInstanceDetTemplate;
        var dataPegawaiJson = null;
        var namaPegawaiJson = null;

        this.initTable = function () {
            self.$tableInstance = $('#tblTemplateTimTAK').DataTable({
                scrollY: "450px",
                scrollX: false,
                scrollCollapse: false,
                searching: true,
                paging: false,
                // dom: 't',
                columns: [
                    {data: null,  width: '50px', className: 'dt-center nowrap'},
                    {
                        data: "NAMA_TEMPLATE",
                        className: 'nowrap'
                    },
                    {
                        data: "NAMA_TIM_KREDENSIAL",
                        className: 'nowrap'
                    },
                    {
                        data: null,
                        width: '100px',
                        className: 'nowrap dt-center',
                        render: function (data, type, full, meta) {
                            var buttons = '';
                            if (data.STATUS_AKTIF === '1') {
                                buttons = '&nbsp;<span class="label label-success">Aktif</span>';
                            }else{
                                buttons = '&nbsp;<span class="label label-default">Tidak Aktif</span>';
                            }
                            return buttons;
                        },
                        orderable: false
                    },
                    {
                    data: null,
                        className: 'dt-center nowrap',
                        width: '100px',
                        orderable: false,
                        render: function(data, type, row, meta) {
                            var html = '<button type="button" class="btnDetTemplateTAK btn btn-info"><i class="fa fa-lg fa-list"></i></button>';
                            return html;
                        }
                    },
                ],
                rowCallback: function (row, data, index) {
                    let no = index + 1;
                    $(row).find('td:eq(0)').html(no);
                },
                initComplete: function (settings, json) {
                }
            });
        };

        this.getTemplateTimKredensial = function (kodeJadwalKredensial = '') {
            //showLoadingNotification('Sedang memuat data. Mohon tunggu...');

            $.ajax({
                url: '<?php echo site_url('sdm/mst_anggota_tim_kredensial/loadTemplateTimKredensial'); ?>',
                type: 'post',
                data: {
                    src: $('#src_modul').val(),
                    kodeJadwalKredensial: kodeJadwalKredensial
                },
                dataType: 'json',
            }).done(function (response) {
                self.$tableInstance.clear().draw();

                if (response.status) {
                    self.$tableInstance.rows.add(response.data).draw();
                    
                }
            }).always(function () {
                hideLoadingNotification();
            });
        };

        this.loadMstAnggotaTimKredensial = function (kodeTimKredensial, isInsert = '') {
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '<?php echo site_url('sdm/trans_jadwal_kredensial/loadMstAnggotaTimKredensial') ?>',
                data: {
                    kodeTimKredensial: kodeTimKredensial,
                    src: 'template'
                },
                beforeSend: function () {
                    showLoadingNotification('Sedang memuat data. Mohon tunggu...');
                    dataPegawaiJson = null;
                    namaPegawaiJson = null;
                },
                success: function (response) {
                    dataPegawaiJson = response.dataPegawai;
                    namaPegawaiJson = response.namaPegawai;
                },
                error: function () {
                },
                complete: function () {         
                    if (isInsert == '1') { 
                        self.initDetTemplate();
                        var rows = self.$hotInstanceDetTemplate.countRows();
                        self.$hotInstanceDetTemplate.alter('insert_row', rows, 1);
                        self.$hotInstanceDetTemplate.setDataAtRowProp(rows, 'NEW_ROW', 'true');
                        self.$hotInstanceDetTemplate.setDataAtRowProp(rows, 'IS_AKTIF', 'true');
                    }
                    hideLoadingNotification();
                }
            });
        }

        this.initDetTemplate = function () {
            if (self.$hotInstanceDetTemplate) {
                self.$hotInstanceDetTemplate.destroy();
            }

            self.$hotContentDetTemplate.html('');
            self.$hotContentDetTemplate.handsontable({
                data: [],
                readOnly: true,
                startRows: 1,
                height: 350,
                currentRowClassName: 'currentRow',
                scrollH: 'auto',
                scrollV: 'auto',
                stretchH: 'all',
                rowHeaders: true,
                multiSelect: false,
                fillHandle: false,
                removeRowPlugin: true,
                enterMoves: {row: 0, col: 1},
                enterBeginsEditing: false,
                dataSchema: {
                    KODE_TEMPLATE: null,
                    KODE_DETAIL_TEMPLATE: null,
                    KODE_TIM_KREDENSIAL: null,
                    NAMA_TIM_KREDENSIAL: null,
                    IS_LUAR_RS: null,
                    KODE_PEGAWAI: null,
                    NAMA_PEGAWAI: null,
                    JABATAN_PEGAWAI: null,
                    IS_AKTIF: null,
                    EDIT: null,
                    NEW_ROW: 'false',
                    AKSI: null,
                },
                colHeaders: [
                    '<b>AKSI</b>',
                    '<b>LUAR RS</b>',
                    '<b>NAMA</b>',
                    '<b>TIM KREDENSIAL</b>',
                    '<b>JABATAN</b>',
                    '<b>AKTIF</b>'                    
                ],
                columns: [
                    {
                        data: 'AKSI',
                        type: 'checkbox',
                        readOnly: true,
                        align: 'center'
                    },
                    {
                        data: 'IS_LUAR_RS',
                        type: 'checkbox',
                        readOnly: false,
                        align: 'center'
                    }, 
                    {
                        data: 'NAMA_PEGAWAI',
                        type: 'autocomplete',
                        strict: true,
                        source: function (query, process) {
                                var isLuarRS =  self.$hotContentDetTemplate.handsontable('getDataAtRowProp', get_selected_det_template[0], 'IS_LUAR_RS');

                                if (isLuarRS === true || isLuarRS === 'true'){
                                    process([]);                                    
                                }else{
                                    process(namaPegawaiJson);
                                }
                            },
                        readOnly: false
                    },
                    {
                        data: 'NAMA_TIM_KREDENSIAL',
                        type: 'text',
                        readOnly: true,
                    }, 
                    {
                        data: 'JABATAN_PEGAWAI',
                        align: 'left',
                        type: 'autocomplete',
                        source: ['Ketua','Sekretaris','Anggota'],
                        strict: false
                    },
                    {
                        data: 'IS_AKTIF',
                        type: 'checkbox',
                        readOnly: false,
                        align: 'center'
                    },                          
                    
                ],
                cells: function(row, col, prop) {
                    this.renderer = self.hotContentDetTemplateRender;
                    var isLuarRS = self.$hotContentDetTemplate.handsontable('getDataAtRowProp', row, 'IS_LUAR_RS');
                    var cellProperties = {};
                    
                    if (prop === 'JABATAN_PEGAWAI') {
                        if (isLuarRS === 'true' || isLuarRS === true) {
                            cellProperties.readOnly = false;
                        } else {
                            cellProperties.readOnly = true;
                        }
                    }

                    if ($('#src_modul').val() === 'jadwal') {
                        if (prop !== 'AKSI') {
                            cellProperties.readOnly = true;
                        } else {
                            cellProperties.readOnly = false;
                        }
                    }

                    return cellProperties;
                },
                afterChange: function (chg, src) {
                    self.hotContentAfterChange(chg, src);
                },
                afterSelection: function(r, c, r2, c2) {
                    get_selected_det_template = self.$hotContentDetTemplate.handsontable('getSelected');                                  
                },
            });
            self.$hotInstanceDetTemplate = self.$hotContentDetTemplate.handsontable('getInstance');
        }

        this.hotContentDetTemplateRender = function (instance, td, row, col, prop, value, cellProperties) {
            var isLuarRS = instance.getDataAtRowProp(row, 'IS_LUAR_RS');

            if (cellProperties.type === 'checkbox') {
                Handsontable.CheckboxCell.renderer.apply(this, arguments);
            }
            else if (cellProperties.type === 'numeric') {
                Handsontable.NumericCell.renderer.apply(this, arguments);
            }
            else if (cellProperties.type === 'date') {
                Handsontable.DateCell.renderer.apply(this, arguments);
            }
            else if (cellProperties.type === 'autocomplete') {
                Handsontable.AutocompleteCell.renderer.apply(this, arguments);
                td.title = 'Ketik untuk menampilkan pilihan...';
            }
            else {
                Handsontable.TextCell.renderer.apply(this, arguments);
            }
            ;

            // styling readonly
            if (cellProperties.readOnly === true) {
                td.className = 'readOnly';
                td.className = 'luar-rs';
            } else {
                td.className = 'dalam-rs';
            }
            ;
            // styling center
            if (cellProperties.align === 'center') {
                td.style.textAlign = 'center';
            }
            ;
            // styling center
            if (cellProperties.align === 'right') {
                td.style.textAlign = 'right';
            }
            ;

            // styling bg color
            if (cellProperties.backgroundColor) {
                td.style.backgroundColor = cellProperties.backgroundColor;
            }
            ;

            if (prop == 'AKSI') {
                console.log('srcccc', $('#src_modul').val());
                if ($('#src_modul').val() == 'jadwal') {
                    // var $icon = '<i class="fa fa-lg fa-times"></i>';
                    // $(td).empty().append($icon);
                    // $(td).addClass('btn-hapus-anggota-modal').data('row', row);;
                    // $(td).css('cursor', 'pointer');
                    // $(td).addClass('btn-danger');
                } else {
                    var $icon = '<i class="fa fa-lg fa-trash"></i>';
                    $(td).empty().append($icon);
                    $(td).addClass('btn-hapus-anggota-template').data('row', row);;
                    $(td).css('cursor', 'pointer');
                    $(td).addClass('btn-danger');
                }
                
            }

            if (prop == 'JENIS_KETENAGAKERJAAN') {
                $(td).addClass('btn-jenis-ketenagakerjaan').data('row', row);
            }
        }

        this.hotContentAfterChange = function(chg, src) {                    
            if (src === 'edit') {
                if (chg[0][1] === 'NAMA_PEGAWAI') {
                    var pilihNama = chg[0][3];
                    var pilihKode = null;
                    var pilihJabatan = null;
                    var pilihKodeTim = null;
                    var pilihNamaTim = null;
                    var ketemu = false;
                    var isLuarRS = self.$hotInstanceDetTemplate.getDataAtRowProp(chg[0][0], 'IS_LUAR_RS');

                    if (dataPegawaiJson) {
                        $.each(dataPegawaiJson, function () {
                            if (this.NAMA_PEGAWAI.trim() === pilihNama.trim()) {
                                ketemu = true;
                                pilihKode = this.KODE_PEGAWAI;
                                pilihJabatan = this.JABATAN_PEGAWAI;
                                pilihKodeTim = this.KODE_TIM_KREDENSIAL;
                                pilihNamaTim = this.NAMA_TIM_KREDENSIAL;
                            }
                        });
                    }
                    
                    if (isLuarRS === true || isLuarRS === 'true') {
                        self.$hotInstanceDetTemplate.setDataAtRowProp(chg[0][0], 'KODE_PEGAWAI', '', 'manual');
                    } else if (ketemu === false) {
                        self.$hotInstanceDetTemplate.setDataAtRowProp(chg[0][0], 'NAMA_PEGAWAI', '', 'manual');
                        self.$hotInstanceDetTemplate.setDataAtRowProp(chg[0][0], 'KODE_PEGAWAI', '', 'manual');
                        self.$hotInstanceDetTemplate.setDataAtRowProp(chg[0][0], 'JABATAN_PEGAWAI', '', 'manual');
                        self.$hotInstanceDetTemplate.setDataAtRowProp(chg[0][0], 'KODE_TIM_KREDENSIAL', '', 'manual');
                        self.$hotInstanceDetTemplate.setDataAtRowProp(chg[0][0], 'NAMA_TIM_KREDENSIAL', '', 'manual');
                    } else {
                        self.$hotInstanceDetTemplate.setDataAtRowProp(chg[0][0], 'KODE_PEGAWAI', pilihKode);
                        self.$hotInstanceDetTemplate.setDataAtRowProp(chg[0][0], 'JABATAN_PEGAWAI', pilihJabatan);
                        self.$hotInstanceDetTemplate.setDataAtRowProp(chg[0][0], 'KODE_TIM_KREDENSIAL', pilihKodeTim);
                        self.$hotInstanceDetTemplate.setDataAtRowProp(chg[0][0], 'NAMA_TIM_KREDENSIAL', pilihNamaTim);
                    }
                }

                if (chg[0][1] === 'IS_LUAR_RS') {
                    self.$hotInstanceDetTemplate.setDataAtRowProp(chg[0][0], 'KODE_PEGAWAI', '', 'manual');
                    self.$hotInstanceDetTemplate.setDataAtRowProp(chg[0][0], 'NAMA_PEGAWAI', '', 'manual');
                    self.$hotInstanceDetTemplate.setDataAtRowProp(chg[0][0], 'JABATAN_PEGAWAI', '', 'manual');
                    self.$hotInstanceDetTemplate.setDataAtRowProp(chg[0][0], 'KODE_TIM_KREDENSIAL', '', 'manual');
                    self.$hotInstanceDetTemplate.setDataAtRowProp(chg[0][0], 'NAMA_TIM_KREDENSIAL', '', 'manual');
                }

                if (chg[0][2] !== chg[0][3]) {
                    self.$hotInstanceDetTemplate.setDataAtRowProp(chg[0][0], 'EDIT', '1', 'manual');
                }
                // fix bad value on checkbox delete/backspace
                $cellmeta = self.$hotInstanceDetTemplate.getCellMeta(chg[0][0], self.$hotInstanceDetTemplate.propToCol(chg[0][1]));
                if (typeof $cellmeta.checkedTemplate !== 'undefined') {
                    if (chg[0][3] === '') {
                        self.$hotInstanceDetTemplate.setDataAtRowProp(chg[0][0], chg[0][1], $cellmeta.uncheckedTemplate, 'on_empty');
                    }
                }
            }
        }

        this.saveTemplateTimKredensial = function (template, detTemplate) {
            $.ajax({
                url: '<?php echo site_url('sdm/mst_anggota_tim_kredensial/saveTemplateTimKredensial') ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    template: template,
                    detTemplate: detTemplate
                },
                beforeSend: function (xhr) {
                    showLoadingNotification('Sedang menyimpan data..');
                },
                success: function (response) {
                    bootbox.alert(response.msg);
                    self.getTemplateTimKredensial();
                    self.loadDetTemplateTimKredensial(response.kode_template)
                    $('#btnSimpanTemplateTAK').prop('disabled', false);
                },
                error: function (xhr) {
                    bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
                },
                complete: function (jqXHR) {
                    hideLoadingNotification();
                }
            });
        };

        this.loadDetTemplateTimKredensial = function (kodeTemplate) {
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '<?php echo site_url('sdm/mst_anggota_tim_kredensial/loadDetTemplateTimKredensial') ?>',
                data: {
                    kodeTemplate: kodeTemplate
                },
                beforeSend: function () {
                    showLoadingNotification('Sedang memuat data. Mohon tunggu...');
                },
                success: function (response) {
                    if (response.data.length > 0) {
                        self.$hotInstanceDetTemplate.loadData(response.data);
                        $('html, body').animate({scrollTop: $("#divDetailTemplateTAK").offset().top}, 1000);
                        $('#inputTimKredensialTAK').prop('disabled', true);
                    } else {
                        showToast('error', "Tidak ada data untuk ditampilkan.");
                    }
                },
                error: function () {
                    showToast('error', 'Kesalahan belum teridentifikasi, silahkan refresh halaman.');
                },
                complete: function () {
                    hideLoadingNotification();
                }
            });
        };
    }

    var _templateTim = new TemplateTim;

    $(document).ready(function () {
        _templateTim.initTable();
        _templateTim.getTemplateTimKredensial();

        $('#btnTambahTemplateTAK').on('click', function () {
            $('.currentTemplate').removeClass('currentTemplate');
            $('#divDetailTemplateTAK').removeClass('hide');
            $('#inputTimKredensialTAK').prop('disabled', false);
            $('#inputTimKredensialTAK').prop('required', true);
            $('#inputTimKredensialTAK').val('');
            $('#kodeTemplateTAK').val('');            
            $('#inputNamaTemplateTAK').val('');            
            $('#isAktifTAK').prop('checked', true);
            $('html, body').animate({scrollTop: $("#divDetailTemplateTAK").offset().top}, 1000);
            _templateTim.initDetTemplate();
        });

        $('#btnTambahDetTemplateTAK').on('click', function () {
            if ($('#inputTimKredensialTAK').val() === '') {
                bootbox.alert('Silakan pilih Tim Kredensial terlebih dahulu');
            } else {
                rows = _templateTim.$hotInstanceDetTemplate.countRows();
            
                _templateTim.$hotInstanceDetTemplate.alter('insert_row', rows, 1);
                _templateTim.$hotInstanceDetTemplate.setDataAtRowProp(rows, 'NEW_ROW', 'true');
                _templateTim.$hotInstanceDetTemplate.setDataAtRowProp(rows, 'IS_AKTIF', 'true');
                // _templateTim.loadMstAnggotaTimKredensial();
            }
            
        });

        $('#inputTimKredensialTAK').on('change', function () {
            var kodeTimKredensial = $(this).val();
            var rows = _templateTim.$hotInstanceDetTemplate.countRows();

            if (rows) {
                bootbox.confirm("Dengan mengubah tim kredensial, maka Anda perlu input ulang detail anggota.<br>Anda yakin ingin mengubah tim kredensial?", function (res) {
                    if (res) {
                        _templateTim.loadMstAnggotaTimKredensial(kodeTimKredensial, '1');
                    }
                });
            } else {
                _templateTim.loadMstAnggotaTimKredensial(kodeTimKredensial, '1');
            }           

        });

        $('#btnSimpanTemplateTAK').on('click', function(e) {
            var template = '';
            var detTemplate = _templateTim.$hotInstanceDetTemplate.getData();
            var isTimDisabled = $('#inputTimKredensialTAK').prop('disabled');

            if (isTimDisabled === true) {
                $('#inputTimKredensialTAK').prop('disabled', false);
            }            
            template = $('#formTemplateTAK').serializeObject();
            if (isTimDisabled === true) {
                $('#inputTimKredensialTAK').prop('disabled', true);
            }

            if ($('#formTemplateTAK').valid() && template !== '' && detTemplate !== '') {
                $('#btnSimpanTemplateTAK').prop('disabled', true);
               _templateTim.saveTemplateTimKredensial(template, detTemplate);
            } else {
                bootbox.alert('Data tidak valid. Silakan lengkapi isian data');
            }
        });

        $(document).on('click', '.btnDetTemplateTAK', function () {
            var row = $(this).closest('tr');
            var data = _templateTim.$tableInstance.row(row).data();

            $('.currentTemplate').removeClass('currentTemplate');
            $(this).closest('tr').addClass('currentTemplate');
            $('#divDetailTemplateTAK').removeClass('hide');
            $('#kodeTemplateTAK').val(data.KODE_TEMPLATE);            
            $('#inputNamaTemplateTAK').val(data.NAMA_TEMPLATE);
            $('#inputTimKredensialTAK').val(data.KODE_TIM_KREDENSIAL);
            if (data.STATUS_AKTIF === '1') {
                $('#isAktifTAK').prop('checked', true);
            } else {
                $('#isAktifTAK').prop('checked', false);
            }

            _templateTim.initDetTemplate();
            _templateTim.loadDetTemplateTimKredensial(data.KODE_TEMPLATE);
            _templateTim.loadMstAnggotaTimKredensial(data.KODE_TIM_KREDENSIAL);
        });

        $(document).on('click', '.btn-hapus-anggota-template', function () {
            var row = $(this).data('row');
            var data =  _templateTim.$hotContentDetTemplate.handsontable('getDataAtRow', row);
            var newRow = data.NEW_ROW;
            var kodeDetTemplate = data.KODE_DETAIL_TEMPLATE;
            
            
            bootbox.confirm("Anda yakin ingin menghapus baris ini?", function (res) {
                if (res) {
                    if (newRow == 'true') {
                       _templateTim.$hotInstanceDetTemplate.alter('remove_row', row);
                    } else {
                        $.post("<?php echo site_url("sdm/mst_anggota_tim_kredensial/deleteDetTemplateTimKredensial"); ?>",{kodeDetTemplate:kodeDetTemplate},function(response){
                            if(response.status == 1 ){
                                var kodeJadwalKredensial = $('#kodeJadwal').val();
                                _templateTim.loadDetTemplateTimKredensial(data.KODE_TEMPLATE);
                            }
                            bootbox.alert(response.message);
                        },"json");
                    }
                }
            });
        });

    });
</script>
<?php $this->load->view('sdm/view_general'); ?>