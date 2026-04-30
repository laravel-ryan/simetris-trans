<?php 
/**
 * Modal for Transaksi Distribusi Labu Darah
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 15-10-2019  Rully WB          Initial
 */
?>
<link href="<?php echo base_url('assets/css/bootstrap-multiselect.css') ?>" rel="stylesheet">
<div id="mdlPencarianWo" class="modal hide fade modal-large-width" tabindex="-1" role="dialog" aria-labelledby="mdlPencarianWoLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlPencarianWoLabel"><span>Pencarian Data WO</span></h3>
    </div>
    <div class="modal-body">
        <div class="row-fluid">
            <form id="frmPencarianWo" method="POST" action="#" class="form-inline">
                <div class="span6">
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariTglReq" name="cbCariTglReq" checked>
                        <div class="input-prepend">
                            <span class="add-on left-col col-large">
                                <label for="inputCariTglReqAwal">Tgl. WO</label>
                            </span>
                            <div id="dateTglReqAwal" class="input-append date">
                                <input type="text" id="inputCariTglReqAwal" class="input-date date-masked" value="" 
                                       data-format="dd-mm-yyyy" type="text" name="inputCariTglReqAwal">
                                <span class="add-on" id="pickTglReqAwal">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                            <div class="add-on">s/d</div>
                            <div id="dateTglReqAkhir" class="input-append date">
                                <input type="text" id="inputCariTglReqAkhir" class="input-date date-masked" value="" 
                                       data-format="dd-mm-yyyy" type="text" name="inputCariTglReqAkhir">
                                <span class="add-on" id="pickTglReqAkhir">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariTglRencanaTransfusi" name="cbCariTglRencanaTransfusi">
                        <div class="input-prepend">
                            <span class="add-on left-col col-large">
                                <label for="inputCariTglRencanaTransfusiAwal">Tgl. Rencana Transfusi</label>
                            </span>
                            <div id="dateTglReqAwal" class="input-append date">
                                <input type="text" id="inputCariTglRencanaTransfusiAwal" class="input-date date-masked" value="" 
                                       data-format="dd-mm-yyyy" type="text" name="inputCariTglRencanaTransfusiAwal">
                                <span class="add-on" id="pickTglRencanaTransfusiAwal">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                            <div class="add-on">s/d</div>
                            <div id="dateTglRencanaTransfusiAkhir" class="input-append date">
                                <input type="text" id="inputCariTglRencanaTransfusiAkhir" class="input-date date-masked" value="" 
                                       data-format="dd-mm-yyyy" type="text" name="inputCariTglRencanaTransfusiAkhir">
                                <span class="add-on" id="pickTglRencanaTransfusiAkhir">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariJenisIndikasiTransfusi" name="cbCariJenisIndikasiTransfusi">  
                        <div class="input-prepend">
                            <span class="add-on left-col col-large">
                                <label for="selectJenisIndikasiTransfusi">Indikasi Transfusi</label>
                            </span>
                            <!-- <input id="inputCariNoRegistrasi" type="text" name="inputCariNoRegistrasi"> -->
                            <select id="selectJenisIndikasiTransfusi" name="selectJenisIndikasiTransfusi" class="">
                                <option value="">...</option>
                                <?php
                                foreach($jenisIndikasiTransfusi as $row) {
                                    echo '<option value="' . $row->id . '">' . $row->text . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariNoSpkd" name="cbCariNoSpkd">  
                        <div class="input-prepend">
                            <span class="add-on left-col col-large">
                                <label for="inputCariNoSpkd">No. SPKD</label>
                            </span>
                            <input id="inputCariNoSpkd" type="text" name="inputCariNoSpkd">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariNoSampel" name="cbCariNoSampel">  
                        <div class="input-prepend">
                            <span class="add-on left-col col-large">
                                <label for="inputCariNoSampel">No. Sampel</label>
                            </span>
                            <input id="inputCariNoSampel" type="text" name="inputCariNoSampel">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCetakKhususInst" name="cbCetakKhususInst">
                        <div class="input-prepend">
                            <span class="add-on left-col col-large">
                                <label for="cetakKhususInst">Khusus Instalasi</label>
                            </span>
                            <select id="cetakKhususInst" type="text" name="cetakKhususInst">
                                <option value="">...</option>
                                <?php
                                if (!empty($poliklinik)) {
                                    $unitDefault = $this->session->userdata('unit_default');
                                    foreach ($poliklinik as $pkey => $pval) {
                                        $selected = '';
                                        if (substr($pval->kode, 0, 4) == substr($unitDefault, 0, 4)) {
                                            $selected = 'selected="selected"';
                                        }
                                        echo '<option value="' . $pval->kode . '" ' . $selected . '>' . $pval->nama . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbJenisKunjungan" name="cbJenisKunjungan" class="cbFilter">
                        <div class="input-prepend">
                            <span class="add-on left-col col-large">
                                <label for="jenisKunjungan">Jenis Kunjungan</label>
                            </span>
                            <select id="jenisKunjungan" name="jenisKunjungan[]" class="filter-multiselect" multiple>
                                <?php
                                if ($jenisKunjungan->num_rows() > 0) {
                                    foreach ($jenisKunjungan->result_array() as $value) {
                                        echo '<option value="' . $value['kode'] . '">' . $value['nama'] . '</option>';
                                    }
                                }
                                ?>	
                            </select>
                            <i id="jenisKunjunganSpinner" class="fa fa-lg fa-spinner fa-spin" style="position: absolute; margin-top: 5px;"></i>
                        </div>
                    </div>
                </div>
                <div class="span6">
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariTglRegWo" name="cbCariTglRegWo" checked>
                        <div class="input-prepend">
                            <span class="add-on left-col col-large">
                                <label for="inputCariTglRegAwalWo">Tgl. Registrasi</label>
                            </span>
                            <div id="dateTglRegAwalWo" class="input-append date">
                                <input type="text" id="inputCariTglRegAwalWo" class="input-date date-masked" value="" 
                                       data-format="dd-mm-yyyy" type="text" name="inputCariTglRegAwalWo" readonly>
                                <span class="add-on" id="pickTglRegAwal">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                            <div class="add-on">s/d</div>
                            <div id="dateTglRegAkhirWo" class="input-append date">
                                <input type="text" id="inputCariTglRegAkhirWo" class="input-date date-masked" value="" 
                                       data-format="dd-mm-yyyy" type="text" name="inputCariTglRegAkhirWo" readonly>
                                <span class="add-on" id="pickTglRegAkhir">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariNoRmWo" name="cbCariNoRmWo">  
                        <div class="input-prepend">
                            <span class="add-on left-col col-large">
                                <label for="inputCariNoRmWo">No. RM</label>
                            </span>
                            <input id="inputCariNoRmWo" type="text" name="inputCariNoRmWo" class="noRm">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariNoRegistrasi" name="cbCariNoRegistrasi">  
                        <div class="input-prepend">
                            <span class="add-on left-col col-large">
                                <label for="inputCariNoRegistrasi">No. Registrasi</label>
                            </span>
                            <input id="inputCariNoRegistrasi" type="text" name="inputCariNoRegistrasi">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariNamaPasienWo" name="cbCariNamaPasienWo">  
                        <div class="input-prepend">
                            <span class="add-on left-col col-large">
                                <label for="inputCariNamaPasienWo">Nama Pasien</label>
                            </span>
                            <input id="inputCariNamaPasienWo" type="text" name="inputCariNamaPasienWo">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbNoHpPasienWo" name="cbNoHpPasienWo">  
                        <div class="input-prepend">
                            <span class="add-on left-col col-large">
                                <label for="noHpPasienWo">No. <i>Handphone</i></label>
                            </span>
                            <input id="noHpPasienWo" type="text" name="noHpPasienWo">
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
                            <button type="button" id="btnSubmitPencarianWo" class="btn btn-success"><i class="fa fa-lg fa-search"></i> Cari</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row-fluid">
                <div style="position: relative">
                    <div id="tblLoadingAnimationHasilPencarianWo" class="small-spinner" style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
                </div>
                <div class="ui-widget-header ui-corner-all ui-helper-clearfix" id="divHasilPencarianWo">
                    <table id="tblHasilPencarianWo">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No.<br>Permintaan</th>
                                <th>Tgl.<br>WO</th>
                                <th>No.<br>RM</th>
                                <th>Nama<br>Pasien</th>
                                <th>No.<br>Registrasi</th>
                                <th>Ruang</th>
                                <th>Dokter</th>
                                <!-- <th>No. Permintaan</th> no_wo-->
                                <th>Jenis<br>Darah</th>
                                <th>Gol.<br>Darah</th>
                                <th>Jml.</th>
                                <th>No.<br>Sampel</th>
                                <th>Tgl.<br>Pakai</th>
                                <th>Indikasi<br>Transfusi</th>
                                <th>No. HP</th>
                            </tr>
                        </thead>
                        <tbody id="tbdHasilPencarianWo"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <div id="containerBtnAksiPencarianWo">
            <button id="btnBatalPencarianWo" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
        </div>
    </div>
</div>
<!--END OF MODAL-->

<!--script global-->
<script type="text/javascript">
    
    $(document).ready(function () {
        
        $(document).on('shown', '#mdlPencarianWo', function () {
            $tblHasilPencarianWo.clear().draw();
            $tblHasilPencarianWo.columns.adjust();

            // $('#cbCariTglReq').prop('checked', true);
            // $('#inputCariTglReqAwal').val(getServerDate());
            // $('#inputCariTglReqAkhir').val(getServerDate());
            $('#cbCariTglRegWo').prop("checked",true);
            $('#cbCariNoRmWo').prop("checked",true);
            $('#inputCariNoRmWo').focus();
            $('.date-masked', '#frmPencarianWo').val(getServerDate());
            $('#jenisKunjungan').multiselect('deselectAll', false);
            $('#jenisKunjungan').multiselect('updateButtonText');
        });

        $(document).on('hidden', '#mdlPencarianWo', function () {
            clearFields('frmPencarianWo');
            $tblHasilPencarianWo.clear().draw();
            $('#jenisKunjungan').multiselect('deselectAll', false);
            $('#jenisKunjungan').multiselect('updateButtonText');
        });

        $('#frmPencarianWo').find('input, select, textarea').not().each(function () {
            var $this = $(this);

            if ($this.is('[type="checkbox"]')) {
                $this.on('change', function () {
                    if ($this.is(':checked')) {
                        let $input = $this.next().find('input:text');

                        if($input.hasClass('date-masked')) {
                            $input.val(getServerDate());
                        } else {
                            $this.next().find('input:text').focus();
                        }

                    } else {
                        let $elmFilter = $this.next().find('input:text,select');
                        if($elmFilter.prop('tagName') !== 'undefined') {
                            let tagName = $elmFilter.prop('tagName').toLowerCase();
                            
                            if(tagName == 'input') {
                                $elmFilter.val('');

                            } else if(tagName == 'select') {
                                if($elmFilter.hasClass('filter-multiselect')) {
                                    $('#' + $elmFilter.prop('id')).multiselect('clearSelection');
                                } else {
                                    $elmFilter.val($elmFilter.find('option:first').val());
                                }
                            }
                        } 
                    }
                });
            } else {
                $this.on('focus', function () {
                    $this.closest('div.inputContainer').find('[type="checkbox"]').prop('checked', true);
                });

                $this.on('keydown', function (e) {
                    if (e.keyCode == 13) {
                        $('#btnSubmitPencarianWo').click();
                    }
                });
            }
        });

        $(document).on('change', 'ul[class^=multiselect] input:checkbox', function() {
            let $this = $(this);
            let $cb = $this.closest('div.inputContainer').find('input:checkbox.cbFilter');
            
            $cb.prop('checked', true);
        });

        $(document).on('click', '#cbCariTglReq', function () {
            if ($(this).prop("checked") === false) {
                $('#inputCariTglReqAwal').val('');
                $('#inputCariTglReqAkhir').val('');
            }
        });

        $(document).on('click', '#cbCariNoRmWo', function () {
            if ($(this).prop("checked") === false) {
                $('#inputCariNoRmWo').val('');
            }
        });

    });

    var $tblHasilPencarianWo;

    $(document).ready(function () {
        // set to global variable
        $tblHasilPencarianWo = $('#tblHasilPencarianWo').DataTable({
            scrollY: "200px",
            scrollX: true,
            scrollCollapse: false,
            paging: false,
            bFilter: true,
            ordering: false,
            searching: false,
            autoWidth: false,
            // dom: 't',
            ajax: {
                url: '<?php echo site_url('uptd/trans_permintaan/cariDataTransWo2'); ?>',
                type: 'post',
                data: function () {
                    return $('#frmPencarianWo').serializeObject();
                }
            },
            columns: [
                {data: null, name: "no", className: 'col-center', width:'5%'},
                {data: "noWo", className: 'col-center', width:'5%'},
                {data: "tglReq", className: 'col-center', width:'5%'},
                {data: "noRm", className: 'col-center', width:'5%'},
                {data: "namaPasien", className: '', width:'10%'},
                {data: "noRegistrasi", className: 'col-center', width:'10%'},
                {data: "namaRuang", className: '', width:'10%'},
                {data: "namaDokter", className: '', width:'10%'},
                // {data: "noWoLabu", className: 'col-center', width:'5%'},// no_wo
                {data: "jenisDarah", className: '', width:'5%'},
                {data: "golDarahRhesus", className: '', width:'5%'},
                {data: "jumlahPermintaan", className: 'col-center', width:'5%'},
                {data: "noSampel", className: 'col-center', width:'10%'},
                {data: "tanggalPakai", className: 'col-center', width:'5%'},
                {data: "jenisIndikasiTransfusi", className: '', width:'10%'},
                {data: "noTelp", className: '', width:'10%'},
                {data: "idKunj", "visible": false},
                {data: "tanggalRegistrasi", "visible": false},
                {data: "tanggaljamRegistrasi", "visible": false},
                {data: "tanggalLahir", "visible": false},
                {data: "umur", "visible": false},
                {data: "alamat", "visible": false},
                {data: "idWo", "visible": false},
                {data: "noWo", "visible": false},
                {data: "kodeRuang", "visible": false},
                {data: "golDarah", "visible": false},
                {data: "rhesus", "visible": false},
                {data: "rhesusKode", "visible": false},
                {data: "jamPakai", "visible": false},
                {data: "golDarahKodeMpas", "visible": false},
                {data: "rhesusMpas", "visible": false},
            ],
            rowCallback: function (row, data, index) {
                var no = index + 1;
                $(row).find('td:eq(0)').html(no);
            }
        });


        let $jenisKunjungan = $('#jenisKunjungan');

        $jenisKunjungan.multiselect({
            includeSelectAllOption: true,
            enableFiltering: true,
            enableCaseInsensitiveFiltering: true,
            maxHeight: 300,
            buttonClass: 'btn',
            buttonWidth: '220px',
            buttonText: function (options, select) {

                if (options.length === 0) {
                    return '-- Silakan pilih --';
                } else {
                    var labels = [];
                    options.each(function () {
                        if ($(this).attr('label') !== undefined) {
                            labels.push($(this).attr('label').trim());
                        } else {
                            labels.push($(this).text().trim());
                        }
                    });
                    return labels.join(', ') + '';
                }
            },
            templates: {
                filter: '<li class="multiselect-item filter"><div class="input-group"><span class="input-group-addon"><i class="fa fa-lg fa-search"></i></span><input class="form-control multiselect-search" type="text"></div></li>',
                filterClearBtn: '<span class="input-group-btn"><button class="btn btn-default multiselect-clear-filter" type="button"><i class="fa fa-lg fa-times-circle"></i></button></span>',
                resetButton: '<li class="multiselect-reset text-center"><div class="input-group"><a class="btn btn-danger" style="width: 100%;"></a></div></li>'
            },
            onChange: function (element, checked) {
                if (element) {
                    var currentVal = element.val();
                    if (checked) {
                        var arrChkElm = []
                                , arrChkVal = []
                                ;

                        $('ul.multiselect-container input[type="checkbox"]').each(function (i, val) {
                            // var regex = new RegExp('^' + currentVal + '.*'); // LIKE VAR%
                            var regex = val // LIKE VAR%
                            var $currentVal = $(val);

                            if ($currentVal.val().match(regex)) {
                                arrChkElm.push($currentVal);
                                arrChkVal.push($(val).val());
                            }
                        });
                        $jenisKunjungan.multiselect('select', arrChkVal);
                    }
                }
            },
            onInitialized: function (select, container) {
                $('#jenisKunjunganSpinner').hide();
            }
        });
    });

    $(document).on('click', '#btnSubmitPencarianWo', function () {
        $('#tblLoadingAnimationHasilPencarianWo').show();
        $tblHasilPencarianWo.ajax.reload(function (response) {
            if (!response.status) {
                toastr.error(response.msg);
            }

            $('#tblLoadingAnimationHasilPencarianWo').hide();
        });
    });

    function ajaxLoadInfoReaksiTransfusi(obj) {

        if (typeof obj.noRm === 'undefined') {
            obj.noRm = '';
        }

        $.ajax({
            url: "<?php echo site_url('uptd/trans_uji_serasi/loadInfoReaksiTransfusi'); ?>",
            type: 'post',
            dataType: 'json',
            data: obj,
            beforeSend: function () {
                showLoadingNotification("Sedang memproses data. Mohon tunggu..");
            },
            success: function (response) {
                var $containerInfoReaksi = $('#containerInfoReaksi');
                var $teksInfoReaksi = $('#teksInfoReaksi');

                $teksInfoReaksi.text(response.msg);
                if (response.status) {
                    $containerInfoReaksi.removeClass('alert-success').addClass('alert-danger');
                    $containerInfoReaksi.show();
                } else {
                    $containerInfoReaksi.hide();
                }
            },
            error: function () {

            },
            complete: function () {
                hideLoadingNotification();
                ;
            }
        });
    }
    
</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>