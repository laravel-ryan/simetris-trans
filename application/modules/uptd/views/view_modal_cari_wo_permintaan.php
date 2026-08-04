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
<div id="mdlPencarianWoPermintaan" class="modal hide fade modal-large-width" tabindex="-1" role="dialog" aria-labelledby="mdlPencarianWoPermintaanLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlPencarianWoPermintaanLabel"><span>Pencarian Data WO</span></h3>
    </div>
    <div class="modal-body">
        <div class="row-fluid">
            <form id="frmPencarianWoPermintaan" method="POST" action="#" class="form-inline">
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
                    <table id="tblHasilPencarianWoPermintaan">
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
        
        $(document).on('shown', '#mdlPencarianWoPermintaan', function () {
            $tblHasilPencarianWoPermintaan.clear().draw();
            $tblHasilPencarianWoPermintaan.columns.adjust();

            // $('#cbCariTglReq').prop('checked', true);
            // $('#inputCariTglReqAwal').val(getServerDate());
            // $('#inputCariTglReqAkhir').val(getServerDate());
            $('#cbCariTglRegWo').prop("checked",true);
            $('#cbCariNoRmWo').prop("checked",true);
            $('#inputCariNoRmWo').focus();
            $('.date-masked', '#frmPencarianWoPermintaan').val(getServerDate());
            $('#jenisKunjungan').multiselect('deselectAll', false);
            $('#jenisKunjungan').multiselect('updateButtonText');
        });

        $(document).on('hidden', '#mdlPencarianWoPermintaan', function () {
            clearFields('frmPencarianWoPermintaan');
            $tblHasilPencarianWoPermintaan.clear().draw();
            $('#jenisKunjungan').multiselect('deselectAll', false);
            $('#jenisKunjungan').multiselect('updateButtonText');
        });

        $('#frmPencarianWoPermintaan').find('input, select, textarea').not().each(function () {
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

    var $tblHasilPencarianWoPermintaan;

    $(document).ready(function () {
        // set to global variable
        $tblHasilPencarianWoPermintaan = $('#tblHasilPencarianWoPermintaan').DataTable({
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
                    return $('#frmPencarianWoPermintaan').serializeObject();
                }
            },
            columns: [
                {data: null, name: "no", className: 'col-center', width:'5%'},
                {data: "no_wo", className: 'col-center', width:'5%'},
                {data: "tgl_req", className: 'col-center', width:'5%'},
                {data: "no_rm", className: 'col-center', width:'5%'},
                {data: "nama_pasien", className: '', width:'10%'},
                {data: "no_registrasi", className: 'col-center', width:'10%'},
                {data: "nama_ruang", className: '', width:'10%'},
                {data: "nama_dokter", className: '', width:'10%'},
                {data: "jenis_darah", className: '', width:'5%'},
                {data: "gol_darah_rhesus", className: '', width:'5%'},
                {data: "jumlah_permintaan", className: 'col-center', width:'5%'},
                {data: "no_sampel", className: 'col-center', width:'10%'},
                {data: "tanggal_pakai", className: 'col-center', width:'5%'},
                {data: "jenis_indikasi_transfusi", className: '', width:'10%'},
                {data: "no_telp", className: '', width:'10%'},
                {data: "id_kunj", "visible": false},
                {data: "tanggal_registrasi", "visible": false},
                {data: "tanggaljam_registrasi", "visible": false},
                {data: "tanggal_lahir", "visible": false},
                {data: "umur", "visible": false},
                {data: "alamat", "visible": false},
                {data: "id_wo", "visible": false},
                {data: "no_wo", "visible": false},
                {data: "kode_ruang", "visible": false},
                {data: "gol_darah", "visible": false},
                {data: "rhesus", "visible": false},
                {data: "rhesus_kode", "visible": false},
                {data: "jam_pakai", "visible": false},
                {data: "gol_darah_kode_mpas", "visible": false},
                {data: "rhesus_mpas", "visible": false},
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
        $tblHasilPencarianWoPermintaan.ajax.reload(function (response) {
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