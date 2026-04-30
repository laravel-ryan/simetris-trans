<style type="text/css">
     .modal-large-width{
        width: 1100px !important;
        /* must be half of the width */
        margin-left: -30%;
    }
</style>
<div id="mdlCariRegOnlineDonor" class="modal hide fade modal-large-width" tabindex="-1" role="dialog" aria-labelledby="mdlCariRegOnlineDonorLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlCariRegOnlineDonorLabel">Cari Data Registrasi Online Pendonor</h3>
    </div>
    <div class="modal-body">
        <form id="frmCariRegOnlineDonor" method="POST" action="#" class="form-inline" >
           <div class="row-fluid">
                <div class="span6">
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariTglRencanaOnlineDonor" name="cb_cari_tgl_rencana_donor" checked>
                        <input id="inputFrommdlCariRencanaOnlineDonor" type="hidden" name="input_frommdl_cari_rencana_online_donor" value="1">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariTglRencanaDonor">Tanggal Rencana</label>
                            </span>
                            <div id="dateCariTglRencanaDonor" class="input-append date">
                                <input type="text" id="inputCariTglRencanaRegOnlineDonorAwal" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="cari_tgl_rencana_donor_awal" data-placement="bottom">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </div>
                        <span>s/d</span>
                         <div class="input-prepend">
                            
                            <div id="dateCariTglRencanaDonor" class="input-append date">
                                <input type="text" id="inputCariTglReqRencanaOnlineDonorAkhir" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="cari_tgl_rencana_donor_akhir" data-placement="bottom">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                     <div class="inputContainer">
                        <input type="checkbox" id="cbCariTglReqRegOnlineDonor" name="cb_cari_tgl_req_donor">
                        <input id="inputFrommdlCariRegOnlineDonor" type="hidden" name="inputFrommdlCariRegOnlineDonor">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariTglReqDonor">Tanggal Registrasi</label>
                            </span>
                            <div id="dateCariTglLahirDonor" class="input-append date">
                                <input type="text" id="inputCariTglReqRegOnlineDonorAwal" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="cari_tgl_req_donor_awal" data-placement="bottom">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </div>
                        <span>s/d</span>
                         <div class="input-prepend">
                            
                            <div id="dateCariTglLahirDonor" class="input-append date">
                                <input type="text" id="inputCariTglReqRegOnlineDonorAkhir" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="cari_tgl_req_donor_akhir" data-placement="bottom">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariKegiatanOnlineDonor" name="cb_cari_kegiatan_online_donor" checked>
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariKegiatanr">Nama Kegiatan</label>
                            </span>
                            <select id="inputCariKegiatan" name="cari_kegiatan_donor">
                                
                            </select>
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariNoKartuRegOnlineDonor" name="cb_cari_no_kartu_donor_reg_online">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariNoKartuDonorOnline">No. Kartu Donor</label>
                            </span>
                            <input id="inputCariNoKartuDonorOnline" type="text" name="cari_no_kartu_donor">
                        </div>
                    </div>
                </div>
                <div class="span6">
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariNamaRegOnlineDonor" name="cb_cari_nama_donor_reg_online" >
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariNamaDonor">Nama Donor</label>
                            </span>
                            <input id="inputCariNamaRegOnlineDonor" type="text" name="cari_nama_donor">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariTglLahirRegOnlineDonor" name="cb_cari_tgl_lahir_donor_reg_online">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariTglLahirDonor">Tanggal Lahir</label>
                            </span>
                            <div id="dateCariTglLahirDonor" class="input-append date">
                                <input type="text" id="inputCariTglLahirRegOnlineDonor" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="cari_tgl_lahir_donor" data-placement="bottom">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariAlamatRegOnlineDonor" name="cb_cari_alamat_donor_reg_online">
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariAlamatRegOnlineDonor">Alamat</label>
                            </span>
                            <input id="inputCariAlamatRegOnlineDonor" type="text" name="cari_alamat_donor">
                        </div>
                    </div>
                    <div class="inputContainer">
                        <input type="checkbox" id="cbCariStatusRegOnlineDonor" name="cbCariStatusDonorRegOnline" checked>
                        <div class="input-prepend">
                            <span class="add-on left-col">
                                <label for="inputCariStatusDonor">Status Data</label>
                            </span>
                            <select id="inputCariStatusDonor" name="cari_status_donor">
                                <option value="1">Belum diambil</option>
                                <option value="2">Sudah diambil</option>
                                <option value="3">Tampilkan Semua</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <div class="row-fluid well">
            <div class="row-fluid">
                <div class="row-fluid wrapper-judul">
                    <div class="span6">
                        <h4 class="judul">HASIL PENCARIAN</h4>
                    </div>
                    <div class="span6">
                        <div class="btn-group right" style="margin-top: 6px; ">
                            <button type="button" id="btnSubmitCariRequest" class="btn btn-success"><i class="fa fa-lg fa-search"></i> Cari</button>
                        </div>
                    </div>
                </div>
            </div>    
            <div class="row-fluid">
                <div style="position: relative">
                    <div class="header_caption ui-widget-header ui-corner-top"></div>
                    <div id="tblLoadingAnimationHasilCariRegOnlineDonor" class="small-spinner" style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
                </div>
                <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
                    <table id="tblHasilCariRegOnlineDonor" width="100%">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Tgl Rencana</th>
                                <th>Tgl Registrasi</th>
                                <th>Identitas</th>
                                <th>NIK/No. HP</th>
                                <th>Gender/Goldar</th>
                                <th>Tgl Lahir / Umur</th>
                                <th>Alamat Rumah</th>
                                <th>Kegiatan</th>
                            </tr>
                        </thead>
                        <tbody id="tbdHasilCariRegOnlineDonor"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <div id="containerBtnAksiCariDonor">
            <button id="btnBatalCariRegOnlineDonor" class="btn btn-danger" data-dismiss="modal">Tutup</button>
        </div>
    </div>
</div> <!--END OF MODAL-->

<script type="text/javascript">
    function setOptionKegiatanDonor(){
        $.ajax({
            url: "<?php echo site_url('uptd/trans_reg_donor/get_kegiatan_donor') ?>",
            type: 'get',
            dataType: 'json',
            success: function (response) {
                if (response['status']) {
                    
                    let optionKegiatan = '<option value="0">TAMPILKAN SEMUA</option>';
                    $.each(response['data'], function (index, value) {
                        optionKegiatan += '<option value="'+value['id']+'">'+value['nama_kegiatan_uptd']+'</option>'; 
                    });
                    
                    $('#inputCariKegiatan').append(optionKegiatan);
                }
            }
        });
    }

    $(document).ready(function () {
        setOptionKegiatanDonor();
        // set to global variable
        window.$tblHasilCariRegOnlineDonor = $('#tblHasilCariRegOnlineDonor').DataTable({
            scrollY: "500px",
            scrollX: false,
            paging: false,
            dom: 'ft',
            deferLoading: 0,  // CRITICAL: Don't auto-load!
            ajax: {
                url: '<?php echo site_url('uptd/trans_reg_donor/cari_data_reg_online_donor'); ?>',
                type: 'post',
                data: function () {
                    return $('#frmCariRegOnlineDonor').serializeObject();
                }
            },
            columns: [
                {data: null, name: "no"},
                {data: "tgl_rencana", class: "dt-center"},
                {data: "tgl_registrasi_online", class: "dt-center"},
                {data: null,title: 'Identitas Pendonor', name: 'noIdentitas',
                  render: function (data, type, full, meta) {
                    var addClass = '';var statusLabel = '';
                    if (data.kode_donor_sudah_diambil) {
                        addClass = 'label-success';
                        statusLabel = 'Sudah diambil';
                    } else{
                        addClass = 'label-warning';
                        statusLabel = 'Belum diambil';
                    }   
                    let noDonor = '';
                    if(data.no_kartu){
                        noDonor = '<span class="badge  success">'+data.no_kartu+ '</span>';
                    }
                    var html = '<span class="labelStatusPeriksa label ' + addClass + '">' + statusLabel + '</span>';
                    var text = '<b>'+data.nama_donor+'</b><br> '+html+'<br>'+noDonor;
                    return text;
                  }
                },
                {data: null,title: 'NIK /HP', name: 'noIdentitas',
                  render: function (data, type, full, meta) {
                    var text = ''+data.no_identitas+'<br><hr>('+data.no_hp+')';
                    return text;
                  }
                },

                {data: null,title: 'Gender / Goldar', name: 'jenisKelamin',
                  render: function (data, type, full, meta) {
                    var addClass = '';
                    if (data.jenis_kelamin == 'L') {
                        addClass = 'label-info';
                    } else if(data.jenis_kelamin == 'P') {
                        addClass = 'label-important';
                    
                    }else{
                        addClass = 'label-inverse';
                    }
                    var classkhusus = '';
                    if (data.golongan_darah_nama == 'O') {
                        classkhusus = 'badge-success';
                    } else if(data.golongan_darah_nama == 'A') {
                        classkhusus = 'badge-important';
                    }else if(data.golongan_darah_nama == 'B') {
                        classkhusus = 'badge-warning';
                    }else if(data.golongan_darah_nama == 'AB') {
                        classkhusus = 'badge-info';
                    }else{
                        classkhusus = 'badge-inverse';
                    }
                    let goldar =  data.golongan_darah_nama;
                    if( data.golongan_darah_nama == 'TIDAK TAHU'){
                        goldar = '-';
                    }
                    var html = '<span class="label ' + addClass + '">' + data.jenis_kelamin  + '</span> | <span class="badge ' + classkhusus + '">' + goldar  + '</span>';
                    return html;
                  }
                },
               
                {data: "tgl_lahir_umur"},
                {data: "alamat"},
                {data: "nama_agendan_uptd"}
            ],
            rowCallback: function (row, data, index) {
                var no = index + 1;

                $(row).find('td:eq(0)').html(no);
            }
        });

        $(document).on('shown', '#mdlCariRegOnlineDonor', function () {
            // Set default: search by Tanggal Rencana
            $('#cbCariTglRencanaOnlineDonor').prop('checked', true);
            $('#cbCariTglReqRegOnlineDonor').prop('checked', false);
            $('#cbCariKegiatanOnlineDonor').prop('checked', true);
            $('#cbCariStatusRegOnlineDonor').prop('checked', true);

            $('#inputFrommdlCariRencanaOnlineDonor').val(1);

            // Only fill default date fields (Tanggal Rencana)
            $('#inputCariTglRencanaRegOnlineDonorAwal').val(getServerDate());
            $('#inputCariTglReqRencanaOnlineDonorAkhir').val(getServerDate());

            // Clear other date fields
            $('#inputCariTglReqRegOnlineDonorAwal').val('');
            $('#inputCariTglReqRegOnlineDonorAkhir').val('');
            $('#inputCariTglLahirRegOnlineDonor').val('');

            $tblHasilCariRegOnlineDonor.columns.adjust();
        });

        $(document).on('hidden', '#mdlCariRegOnlineDonor', function () {
            clearFields('frmCariRegOnlineDonor');
            $tblHasilCariRegOnlineDonor.clear().draw();
        });

        $(document).on('click', '#btnSubmitCariRequest', function () {
            // Clear values for unchecked search criteria before submit
            $('#frmCariRegOnlineDonor').find('.inputContainer').each(function() {
                var $container = $(this);
                var $checkbox = $container.find('input[type="checkbox"]');

                if ($checkbox.length > 0 && !$checkbox.is(':checked')) {
                    // Clear all input and select fields in this container
                    $container.find('input:not([type="checkbox"]), select').val('');
                }
            });

            $('#tblLoadingAnimationHasilCariRegOnlineDonor').show();
            $tblHasilCariRegOnlineDonor.ajax.reload(function (response) {
                if (!response.status) {
                    toastr.error(response.msg);
                }
                $('#tblLoadingAnimationHasilCariRegOnlineDonor').hide();
            });
        });
        $(document).on('shown', '#frmCariRegOnlineDonor', function () {
            $tblHasilCariRegOnlineDonor.columns.adjust();
        });
        $('#frmCariRegOnlineDonor').find('input, select, textarea').each(function () {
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
                        $('#btnSubmitCariRequest').click();
                    }
                });
            }
        });

    }); // end of document ready
</script>