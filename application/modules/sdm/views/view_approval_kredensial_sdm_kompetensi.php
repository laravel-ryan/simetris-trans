<div class="row-fluid wrapper-judul">
    <div class="span3">
        <!-- <h4 class="judul">FILE<?= strtoupper($dtitle); ?></h4> -->
    </div>
    <div class="span9">
        <div class="btn-group right" style="margin-top: 6px;" id="div_kompetensi_file_btn">
            <button type="button" id="btnSimpanAllSetuju_kompetensi" class="btn btn-success"><i class="fa fa-lg fa-save"></i> Simpan Persetujuan <i>(checklist)</i></button>
            <button type="button" id="btnInfoPersentase_" class="btn btn-info"><i class="fa fa-lg fa-info-circle"></i> Info File <?= ucfirst($dtitle); ?></button>
        </div>
    </div>
</div>
<table id="tblFileAproval" class="table table-bordered">
    <thead>
        <tr>
            <th rowspan="2"><b>NO.</b></th>
            <th rowspan="2"><b>TGL.INPUT</b></th>
            <th rowspan="2"><b>DESKRIPSI</b></th>
            <th rowspan="2"><b>LEVEL</b></th>
            <th rowspan="2"><b>JENIS KEWENANGAN</b></th>
            <th colspan="2"><b>APROVAL</th>
            <th rowspan="2"><b>CATATAN</b></th>
            <th colspan="4" class="dt-center"><b>APPROVAL TIM ADHOC KREDENSIAL</b></th>
            <th colspan="3" class="dt-center"><b>APPROVAL SDM</b></th>
            <th colspan="3" class="dt-center"><b>APPROVAL MEDIK</b></th>
        </tr>
        <tr>
            <th><b>SETUJU<br><label class="no-margin-bottom"><input type="checkbox" id="chkAllSetuju" value="all" onchange="fcheckbox_kompetensi(this)" <?php echo ($isUserSupervisor)? '': 'disabled';?>>ALL<b class="v-align-middle"></b></label></b></b></th>
            <th><b>TOLAK</b></th>
            <th><b>JENIS APPROVAL</b></th>
            <th><b>STATUS</b></th>
            <th><b>TGL</b></th>
            <th><b>NAMA</b></th>
            <th><b>STATUS</b></th>
            <th><b>TGL</b></th>
            <th><b>NAMA</b></th>
            <th><b>STATUS</b></th>
            <th><b>TGL</b></th>
            <th><b>NAMA</b></th>
        </tr>
    </thead>
</table>

<script type="text/javascript">
    var $tblFileAproval = null;
    var tblFileAprovalInitialized = false;
    var cons_id_detail = $('#input_detail_id').val();
    var xhr_simpan;
    var loginAsSuperpage_file = $("#id_elpage").val();
    var attr_kompetensi = 'disabled';

    $(document).ready(function () {
        id_kidensial_detail(cons_id_detail);
        // if(loginAsSuperpage_file != 'tim'){
        //     $('#div_kompetensi_file_btn').html('');
        // }
    });


    function id_kidensial_detail(id_detail='') {
        if (typeof id_detail != 'undefined' && id_detail) {
            $tblFileAproval = $('#tblFileAproval').DataTable({
                destroy: true,
                scrollY: "320px",
                scrollX: true,
                paging: false,
                dom: 't',
                ajax: {
                    url: '<?php echo site_url('sdm/approval_kredensial_sdm/loadKompetensi'); ?>',
                    type: 'post',
                    dataType: 'json',
                    data : {id_detail:id_detail},
                },
                columns: [
                    {data: null, className: 'dt-center nowrap', orderable: false, width:"150px"},
                    {data: "TGL_INPUT", className: 'dt-center nowrap'},
                    {data: "NAMA_KOMPETENSI", className: 'dt-center nowrap', orderData: 1},
                    {data: "LEVEL_NAME", className: 'nowrap'},
                    {data: "JENIS_NAME", className: 'nowrap'},
                    {
                        data: null,
                        className: 'dt-center nowrap',
                        orderable: false,
                        render: function (data, type, row, meta) {
                            $arr_jenis = {
                                'M':'Mandiri',
                                'DS':'Di bawah Supervisi'
                            };
                            var html = '';
                            var tim_jenis = '';
                            var selected = '';
                            var attr = 'disabled';
                            if (typeof data.SDM_TGL != 'undefined' && data.SDM_TGL) {
                                if(loginAsSuperpage_file == 'tim'){
                                    attr='';
                                }
                            }
                            if (typeof data.TIM_JENIS != 'undefined' && data.TIM_JENIS) {
                                tim_jenis = data.TIM_JENIS;
                            }
                          
                            html += '<select id="inp_kompetensi_jenis_'+data.ID_DETAL+'" name="inp_kompetensi_jenis[]" class="form-control" style="width: 100%" '+attr+'>';
                            html += '   <option value="">..</option>';
                            $.each( $arr_jenis, function( i, val ){
                                if(tim_jenis == i){
                                    html += '<option value="'+i+'" selected>'+val+'</option>';
                                }else{
                                    html += '<option value="'+i+'">'+val+'</option>';

                                }
                            })
                            html += '</select>';
                            return html;
                        }
                    },
                    {
                        data: null,
                        className: 'dt-center nowrap',
                        orderable: false,
                        render: function (data, type, row, meta) {
                            var statusVerifPj = data.SDM_STATUS;
                            var addClass = '';
                            var attr = '';
                            var attr_checked = '';
                            var v_sdm = '';
                            var attr = 'disabled';

                            if (typeof data.SDM_TGL != 'undefined' && data.SDM_TGL) {
                                if (typeof data.TIM_TGL != 'undefined' && data.TIM_TGL) {
                                    attr='';
                                }else if(loginAsSuperpage_file == 'tim'){
                                    attr='';
                                }
                            }else{
                                if(loginAsSuperpage_file == 'sdm'){
                                    attr='';
                                }
                            }
                            // tidak batal dan sudah diverifikasi
                            if (statusVerifPj == 1) {
                                attr_checked += 'checked';
                            }

                            var v_value = '';
                            if (typeof data.ID_DETAL != 'undefined' && data.ID_DETAL) {
                                v_value = data.ID_DETAL
                            }
                            var html = ' <input type="checkbox" class="class_kompetensi_status" id="inp_kompetensi_status'+v_value+'" name="inp_kompetensi_status'+v_value+'" ' + attr + ' value="1" '+attr_checked+'>';
                            html += ' <input type="hidden" name="inp_id[]" value="'+v_value+'">';
                            return html;
                        }
                    },
                    {
                        data: null,
                        className: 'dt-center nowrap',
                        orderable: false,
                        render: function (data, type, row, meta) {
                            var addClass = 'btn-danger';
                            var attr = 'disabled';
                            if (typeof data.SDM_TGL != 'undefined' && data.SDM_TGL) {
                                if (typeof data.TIM_TGL != 'undefined' && data.TIM_TGL) {
                                    attr='';
                                }else if(loginAsSuperpage_file == 'tim'){
                                    attr='';
                                }
                            }else{
                                if(loginAsSuperpage_file == 'sdm'){
                                    attr='';
                                }
                            }
                            var html = '<button type="button" class="btnBatalSetuju btn ' + addClass + '" '+attr+'>&nbsp;<i class="fa fa-lg fa-times-circle-o"></i> Batal</button>';
                            return html;
                        }
                    },
                    {
                        data: null,
                        className: 'dt-center nowrap',
                        orderable: false,
                        render: function (data, type, row, meta) {
                            var v_catatan = '';
                            var attr = 'disabled';
                            if (typeof data.KETERANGAN != 'undefined' && data.KETERANGAN) {
                                v_catatan = data.KETERANGAN
                            }

                            if (typeof data.SDM_TGL != 'undefined' && data.SDM_TGL) {
                                if (typeof data.TIM_TGL != 'undefined' && data.TIM_TGL) {
                                    attr='';
                                }else if(loginAsSuperpage_file == 'tim'){
                                    attr='';
                                }
                            }else{
                                if(loginAsSuperpage_file == 'sdm'){
                                    attr='';
                                }
                            }

                            var html = ' <input type="input" name="inp_kompetensi_ket[]" value="'+v_catatan+'" '+attr+'>';
                            return html;
                        }
                    },
                    {
                        data: null,
                        className: 'dt-center nowrap',
                        orderable: false,
                        render: function (data, type, row, meta) {
                            var buttons = '';
                            if (typeof data.TIM_STATUS != 'undefined' && data.TIM_STATUS) {
                                if(data.TIM_STATUS == 2){
                                    buttons = '&nbsp;<span class="badge bg-warning">Tidak disetujui</span>';
                                }else if(data.TIM_STATUS == 1){
                                    buttons = '&nbsp;<span class="badge bg-success">Setujui</span>';
                                }else{
                                    buttons = '&nbsp;<span class="badge bg-info">Dalam Proses</span>';
                                }
                            }else{
                                buttons = '&nbsp;<span class="badge bg-info">Dalam Proses</span>';
                            }
                            return buttons;
                        }
                    },
                    {data: "TIM_TGL", className: 'nowrap'},
                    {data: "TIM_NAMA_PEGAWAI", className: 'nowrap'},
                    {
                        data: null,
                        className: 'dt-center nowrap',
                        orderable: false,
                        render: function (data, type, row, meta) {
                            var buttons = '';
                            if (typeof data.SDM_STATUS != 'undefined' && data.SDM_STATUS) {
                                if(data.SDM_STATUS == 2){
                                    buttons = '&nbsp;<span class="badge bg-warning">Tidak disetujui</span>';
                                }else if(data.SDM_STATUS == 1){
                                    buttons = '&nbsp;<span class="badge bg-success">Setujui</span>';
                                }else{
                                    buttons = '&nbsp;<span class="badge bg-info">Dalam Proses</span>';
                                }
                            }else{
                                buttons = '&nbsp;<span class="badge bg-info">Dalam Proses</span>';
                            }
                            return buttons;
                        }
                    },
                    {data: "SDM_TGL", className: 'nowrap'},
                    {data: "SDM_NAMA_PEGAWAI", className: 'nowrap'},
                    {
                        data: null,
                        className: 'dt-center nowrap',
                        orderable: false,
                        render: function (data, type, row, meta) {
                            var buttons = '';
                            if (typeof data.KOLEG_STATUS != 'undefined' && data.KOLEG_STATUS) {
                                if(data.KOLEG_STATUS == 2){
                                    buttons = '&nbsp;<span class="badge bg-warning">Tidak disetujui</span>';
                                }else if(data.KOLEG_STATUS == 1){
                                    buttons = '&nbsp;<span class="badge bg-success">Setujui</span>';
                                }else{
                                    buttons = '&nbsp;<span class="badge bg-info">Dalam Proses</span>';
                                }
                            }else{
                                buttons = '&nbsp;<span class="badge bg-info">Dalam Proses</span>';
                            }
                            return buttons;
                        }
                    },
                    {data: "KOLEG_TGL", className: 'nowrap'},
                    {data: "KOLEG_NAMA_PEGAWAI", className: 'nowrap'},
                ],
                rowCallback: function (row, data, index) {
                    var no = index + 1;
                    $(row).find('td:eq(0)').html(no);

                    var statusVerif = data.SDM_STATUS;
                    if (statusVerif == '1') {
                        $(row).css({backgroundColor: '#0FE09A'});
                    } else if (statusVerif == '2') {
                        $(row).css({backgroundColor: '#BD362F'});
                    }
                },
                initComplete: function (settings, json) {
                    tblUsulanInitialized = true;
                }
            });
        }
    }

    $('#btnSimpanAllSetuju_kompetensi').on('click', function (e) {
        e.preventDefault();
        var val_detal = '';
        var inp_detail = $("#input_detail_id").val();
        if (typeof inp_detail != 'undefined' && inp_detail) {
            val_detal = inp_detail;
        }
        var formData = $tblFileAproval.$('input, select, checkbox').serialize();
        var additionalData = '&id_detail='+val_detal;
         additionalData += '&id_page='+loginAsSuperpage_file;
        var serializedData = formData + additionalData;

        xhr_simpan && xhr_simpan.abort();
        xhr_simpan = $.ajax({
            url: "<?php echo site_url('sdm/approval_kredensial_sdm/simpan_kompetensi'); ?>",
            method : "POST",
            data: serializedData,
            async : true,
            dataType : 'json',
            success: function (response) {
				if(response.status){
                    id_kidensial_detail(cons_id_detail);
                    toastr.success(response.msg);
                }else{
                    toastr.warning(response.msg);
                }
            },
            error: function (jqXHR) {
                console.log("status: " + jqXHR.statusText);
            },
            beforeSend: function () {
                $("#selectPegawaiSpinner").show();
            },
            complete: function () {
                $("#selectPegawaiSpinner").hide();
            },
        });
    });


    function fcheckbox_kompetensi(el){
        let isChecked = el.checked;
        $(document).find('#tblFileAproval input:checkbox:enabled.class_kompetensi_status').each(function(i, elm) {
            $(elm).prop('checked', isChecked);
        });
    }


</script>