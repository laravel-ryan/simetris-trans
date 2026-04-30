<style>
    .bg-success {
        background-color: #51a351;
    }
    .bg-danger {
        background-color: #bd362f;
    }

    #tblFileAproval_wrapper > div > div.DTFC_LeftWrapper > div.DTFC_LeftHeadWrapper > table {
        background-color: #f8f7ef;
    }
</style>
<div class="row-fluid wrapper-judul">
    <div class="span3">
        <!-- <h4 class="judul">FILE<?= strtoupper($dtitle); ?></h4> -->
    </div>
    <div class="span9">
        <div class="btn-group right" style="margin-top: 6px;" id="div_kompetensi_file_btn">
            <button type="button" id="btnSimpanAllSetuju_kompetensi" class="btn btn-success hide"><i class="fa fa-lg fa-save"></i> Simpan Persetujuan <i>(checklist)</i></button>
            <button type="button" id="btnInfoPersentase_" class="btn btn-info"><i class="fa fa-lg fa-info-circle"></i> Info File <?= ucfirst($dtitle); ?></button>
        </div>
    </div>
</div>
<table id="tblFileAproval" class="table table-bordered" style="width: 100%;">
    <thead>
        <tr id="headerAppKredensial1">
            <!-- <th rowspan="2" class="dt-center"><b>NO.</b></th> -->
            <th rowspan="2" class="dt-center"><b>DESKRIPSI</b></th>
            <th rowspan="2" class="dt-center"><b>JENIS<br>KEWENANGAN</b></th>
            <th colspan="3" class="dt-center"><b>APPROVAL</th>           
            <th colspan="4" class="dt-center mitra1"><b>APPROVAL MITRA BESTARI I</b></th>
            <th colspan="4" class="dt-center mitra2"><b>APPROVAL MITRA BESTARI II</b></th>
            <th colspan="4" class="dt-center appAnggota"><b>APPROVAL ANGGOTA TIM ADHOC KREDENSIAL</b></th>
            <th colspan="4" class="dt-center appTim"><b>APPROVAL TIM ADHOC KREDENSIAL</b></th>
        </tr>
        <tr id="headerAppKredensial2">
            <th><b>JENIS APPROVAL</b></th>
            <th><b>SETUJU<br><label class="no-margin-bottom"><input type="checkbox" id="chkAllSetuju" value="all" onchange="fcheckbox_kompetensi(this)" <?php echo ($isUserSupervisor)? '': 'disabled';?>> ALL<b class="v-align-middle"></b></label></b></b></th>
            <th><b>CATATAN</b></th>
            <th class="mitra1"><b>STATUS</b></th>
            <th class="mitra1"><b>JENIS</b></th>
            <th class="mitra1"><b>TGL</b></th>
            <th class="mitra1"><b>NAMA</b></th>
            <th class="mitra2"><b>STATUS</b></th>
            <th class="mitra2"><b>JENIS</b></th>
            <th class="mitra2"><b>TGL</b></th>
            <th class="mitra2"><b>NAMA</b></th>
            <th class="appAnggota"><b>STATUS</b></th>
            <th class="appAnggota"><b>JENIS</b></th>
            <th class="appAnggota"><b>TGL</b></th>
            <th class="appAnggota"><b>NAMA</b></th>
            <th class="appTim"><b>STATUS</b></th>
            <th class="appTim"><b>JENIS</b></th>
            <th class="appTim"><b>TGL</b></th>
            <th class="appTim"><b>NAMA</b></th>
        </tr>
    </thead>
</table>

<script type="text/javascript">
    var $tblFileAproval = null;
    var tblFileAprovalInitialized = false;
    var cons_id_detail = $('#input_detail_id').val();
    var xhr_simpan;
    var xhr_simpanAcc;
    var loginAsSuperpage_file = $("#id_elpage").val();
    var attr_kompetensi = 'disabled';
    var test = [    
                    {data: null,
                            className: '',
                            orderable: false,
                            render: function (data, type, row, meta) {
                                var html = '';
                                html += '<div class="span12" style="min-width: 400px;">';
                                html += '<div class="span2" style="text-align:center;">';
                                html += (meta.row+1) + '.';
                                html += '</div>';
                                html += '<div class="span10" style="text-align: justify;">';
                                html += data.NAMA_KOMPETENSI;
                                html += '</div>';
                                html += '</div>';
                                return html;
                            }
                    },
                    // {data: null, className: 'dt-center nowrap', orderable: false, width:"150px"},
                    // {data: "NAMA_KOMPETENSI", className: 'nowrap', orderData: 1},
                    {data: "JENIS_NAME", className: 'dt-center nowrap'},
                    {
                        data: null,
                        className: 'dt-center nowrap',
                        orderable: false,
                        render: function (data, type, row, meta) {
                            $arr_jenis = {
                                'M':'Mandiri',
                                'S':'Di bawah Supervisi',
                                'T':'Tidak Sesuai',
                            };
                            var html = '';
                            var tim_jenis = '';
                            var selected = '';
                            var attr = 'disabled';
                            var tipe_mitra = $('#input_tipe_mitra').val();
                            var appMitra = '';

                            if (loginAsSuperpage_file == 'mitra') {
                                if (data.IS_JADWAL == '0' && (data.IS_APPROVED_BY_MITRA_1 == '1' || data.IS_APPROVED_BY_MITRA_2 == '1')) {
                                    if (tipe_mitra == 'mitra_1') {
                                        if (data.IS_APPROVED_BY_MITRA_1 == '1') {
                                            tim_jenis = data.MITRA_JENIS;
                                        } else {
                                            attr = '';
                                        }                                        
                                    } else if (tipe_mitra == 'mitra_2') {                                       
                                        if (data.IS_APPROVED_BY_MITRA_2 == '1') {
                                            tim_jenis = data.MITRA_2_JENIS;
                                        } else {
                                            attr = '';
                                        }
                                    }
                                } else if (data.IS_JADWAL == '0' && data.IS_APPROVED_BY_MITRA_1 !== '1' && data.IS_APPROVED_BY_MITRA_2 !== '1') {
                                    attr = '';
                                } else {
                                    if (tipe_mitra == 'mitra_1') {
                                        tim_jenis = data.MITRA_JENIS;
                                    } else if (tipe_mitra == 'mitra_2') {
                                        tim_jenis = data.MITRA_2_JENIS;
                                    }
                                }
                            } else if (loginAsSuperpage_file == 'anggota') {
                                if (data.TIM_TGL == null && data.IS_JADWAL == '1' && data.IS_ANGGOTA == '1' && tipe_mitra == 'anggota') {
                                    if (data.ANGGOTA_TGL == null) {
                                        attr = '';
                                    } else {
                                        tim_jenis = data.ANGGOTA_JENIS;
                                    }
                                    
                                } else if (tipe_mitra == 'anggota') {
                                    tim_jenis = data.ANGGOTA_JENIS;
                                }
                            } else if (loginAsSuperpage_file == 'tim') {
                                if (data.IS_PENGAJUAN_SK !== '1') {
                                    if (data.TIM_TGL == null) {
                                        attr = '';
                                    } else {
                                        tim_jenis = data.TIM_JENIS;
                                    }
                                    
                                } else {
                                    tim_jenis = data.TIM_JENIS;
                                }
                            }                      
                          
                            html += '<select id="inp_kompetensi_jenis_'+data.ID_DETAL+'" name="inp_kompetensi_jenis[]" class="form-control inp_kompetensi_jenis" style="width: 100%" '+attr+'>';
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
                            var statusVerifPj = null;
                            var attr_checked = '';
                            var v_sdm = '';
                            var attr = 'disabled';
                            var attrBatal = 'disabled';
                            var tipe_mitra = $('#input_tipe_mitra').val();

                            if (loginAsSuperpage_file == 'mitra') {
                                if (data.IS_JADWAL == '0' && (data.IS_APPROVED_BY_MITRA_1 == '1' || data.IS_APPROVED_BY_MITRA_2 == '1')) {
                                    if (tipe_mitra == 'mitra_1') {
                                        if (data.IS_APPROVED_BY_MITRA_1 == '1') {
                                            attrBatal = '';
                                        } else {
                                            attr = '';
                                        }                                        
                                    } else if (tipe_mitra == 'mitra_2') {                                       
                                        if (data.IS_APPROVED_BY_MITRA_2 == '1') {
                                            attrBatal = '';
                                        } else {
                                            attr = '';
                                        }
                                    }
                                } else if (data.IS_JADWAL == '0' && data.IS_APPROVED_BY_MITRA_1 !== '1' && data.IS_APPROVED_BY_MITRA_2 !== '1') {
                                    attr = '';
                                }
                            } else if (loginAsSuperpage_file == 'anggota') {
                                if (data.TIM_TGL == null && data.IS_JADWAL == '1' && data.IS_ANGGOTA == '1' && tipe_mitra == 'anggota') {
                                    if (data.ANGGOTA_TGL == null) {
                                        attr = '';
                                    } else {
                                        attrBatal = '';
                                    }
                                    
                                } 
                            } else if (loginAsSuperpage_file == 'tim') {
                                if (data.IS_PENGAJUAN_SK !== '1') {
                                    if (data.TIM_TGL == null) {
                                        attr = '';
                                    } else {
                                        attrBatal = '';
                                    }
                                    
                                }
                            }

                            var v_value = '';
                            if (typeof data.ID_DETAL != 'undefined' && data.ID_DETAL) {
                                v_value = data.ID_DETAL
                            }

                            var btn = '<button type="button" class="btn btn-small btn-success btnSetujuAccKompetensi" ' + attr +'><i class="fa fa-lg fa-thumbs-up"></i> Setujui</button>';
                            btn += '&nbsp;<button type="button" class="btn btn-small btn-danger btnTolakAccKompetensi" ' + attr +'><i class="fa fa-lg fa-times"></i> Tolak</button>'; 
                            btn += '&nbsp;<button type="button" class="btn btn-small btn-warning btnBatalAccKompetensi" ' + attrBatal +'><i class="fa fa-lg fa-undo"></i> Batal</button>';
                            return btn;
                        }
                    },
                    {
                        data: null,
                        className: 'dt-center nowrap',
                        orderable: false,
                        render: function (data, type, row, meta) {
                            var v_catatan = '';
                            var attr = 'disabled';
                            var tipe_mitra = $('#input_tipe_mitra').val();
                            var tglAppMitra = '';

                            if (typeof data.KETERANGAN != 'undefined' && data.KETERANGAN) {
                                v_catatan = data.KETERANGAN;
                            }

                            if (loginAsSuperpage_file == 'mitra') {
                                if (data.IS_JADWAL == '0' && (data.IS_APPROVED_BY_MITRA_1 == '1' || data.IS_APPROVED_BY_MITRA_2 == '1')) {
                                    if (tipe_mitra == 'mitra_1') {
                                        if (data.IS_APPROVED_BY_MITRA_1 != '1') {
                                            attr = '';
                                        } else {
                                            if (typeof data.MITRA_KETERANGAN != 'undefined' && data.MITRA_KETERANGAN) {
                                                v_catatan = data.MITRA_KETERANGAN;
                                            }
                                        }                                       
                                    } else if (tipe_mitra == 'mitra_2') {                                       
                                        if (data.IS_APPROVED_BY_MITRA_2 != '1') {
                                            attr = '';
                                        } else {
                                            if (typeof data.MITRA_2_KETERANGAN != 'undefined' && data.MITRA_2_KETERANGAN) {
                                                v_catatan = data.MITRA_2_KETERANGAN;
                                            }
                                        }
                                    }
                                } else if (data.IS_JADWAL == '0' && data.IS_APPROVED_BY_MITRA_1 !== '1' && data.IS_APPROVED_BY_MITRA_2 !== '1') {
                                    attr = '';
                                } else {
                                    if (tipe_mitra == 'mitra_1') {
                                        if (typeof data.MITRA_KETERANGAN != 'undefined' && data.MITRA_KETERANGAN) {
                                            v_catatan = data.MITRA_KETERANGAN;
                                        }
                                    } else if (tipe_mitra == 'mitra_2') {
                                        if (typeof data.MITRA_2_KETERANGAN != 'undefined' && data.MITRA_2_KETERANGAN) {
                                            v_catatan = data.MITRA_2_KETERANGAN;
                                        }
                                    }
                                }
                            } else if (loginAsSuperpage_file == 'anggota') {
                                if (data.TIM_TGL == null && data.IS_JADWAL == '1' && data.IS_ANGGOTA == '1' && tipe_mitra == 'anggota') {
                                    if (data.ANGGOTA_TGL == null) {
                                        attr = '';
                                    } else {
                                        if (typeof data.ANGGOTA_KETERANGAN != 'undefined' && data.ANGGOTA_KETERANGAN) {
                                            v_catatan = data.ANGGOTA_KETERANGAN;
                                        }
                                    }
                                } else if (tipe_mitra == 'anggota') {
                                    if (typeof data.ANGGOTA_KETERANGAN != 'undefined' && data.ANGGOTA_KETERANGAN) {
                                        v_catatan = data.ANGGOTA_KETERANGAN;
                                    }
                                }
                            } else if (loginAsSuperpage_file == 'tim') {
                                if (data.IS_PENGAJUAN_SK !== '1') {
                                    if (data.TIM_TGL == null) {
                                        attr = '';
                                    } else {
                                        if (typeof data.TIM_KETERANGAN != 'undefined' && data.TIM_KETERANGAN) {
                                            v_catatan = data.TIM_KETERANGAN;
                                        }
                                    }
                                } else {
                                    if (typeof data.TIM_KETERANGAN != 'undefined' && data.TIM_KETERANGAN) {
                                        v_catatan = data.TIM_KETERANGAN;
                                    }
                                }
                            }

                            var html = ' <input type="text" name="inp_kompetensi_ket[]" class="inp_kompetensi_ket" value="'+v_catatan+'" '+attr+'>';
                            return html;
                        }
                    },
                    {
                        data: null,
                        className: 'dt-center nowrap',
                        orderable: false,
                        render: function (data, type, row, meta) {
                            var buttons = '';

                            if (typeof data.SDM_STATUS != 'undefined' && data.SDM_STATUS) {
                                if(data.SDM_STATUS == 2){
                                    buttons = '&nbsp;<span class="badge bg-danger">Tidak disetujui</span>';
                                }else if(data.SDM_STATUS == 1){
                                    buttons = '&nbsp;<span class="badge bg-success">Disetujui</span>';
                                }else{
                                    buttons = '&nbsp;<span class="badge bg-info">Dalam Proses</span>';
                                }
                            }else{
                                buttons = '&nbsp;<span class="badge bg-info">Dalam Proses</span>';
                            }
                            return buttons;
                        }
                    },
                    {
                        data: "MITRA_JENIS_NAME",
                        className: 'dt-center nowrap',
                    },
                    {
                        data: "SDM_TGL",
                        className: 'nowrap',
                    },
                    {
                        data: "SDM_NAMA_PEGAWAI",
                        className: 'nowrap',
                    },
                    {
                        data: null,
                        className: 'dt-center nowrap',
                        orderable: false,
                        render: function (data, type, row, meta) {
                            var buttons = '';

                            if (typeof data.MITRA_2_STATUS != 'undefined' && data.MITRA_2_STATUS) {
                                if(data.MITRA_2_STATUS == 2){
                                    buttons = '&nbsp;<span class="badge bg-danger">Tidak disetujui</span>';
                                }else if(data.MITRA_2_STATUS == 1){
                                    buttons = '&nbsp;<span class="badge bg-success">Disetujui</span>';
                                }else{
                                    buttons = '&nbsp;<span class="badge bg-info">Dalam Proses</span>';
                                }
                            }else{
                                buttons = '&nbsp;<span class="badge bg-info">Dalam Proses</span>';
                            }
                            return buttons;
                        }
                    },
                    {
                        data: "MITRA_2_JENIS_NAME",
                        className: 'dt-center nowrap',
                    },
                    {
                        data: "MITRA_2_TGL",
                        className: 'nowrap',
                    },
                    {
                        data: "MITRA_2_NAMA_PEGAWAI",
                        className: 'nowrap',
                    },
                    {
                        data: null,
                        className: 'dt-center nowrap',
                        orderable: false,
                        render: function (data, type, row, meta) {
                            var buttons = '';
                            if (typeof data.ANGGOTA_STATUS != 'undefined' && data.ANGGOTA_STATUS) {
                                if(data.ANGGOTA_STATUS == 2){
                                    buttons = '&nbsp;<span class="badge bg-danger">Tidak disetujui</span>';
                                }else if(data.ANGGOTA_STATUS == 1){
                                    buttons = '&nbsp;<span class="badge bg-success">Disetujui</span>';
                                }else{
                                    buttons = '&nbsp;<span class="badge bg-info">Dalam Proses</span>';
                                }
                            }else{
                                buttons = '&nbsp;<span class="badge bg-info">Dalam Proses</span>';
                            }
                            return buttons;
                        }
                    },
                    {data: "ANGGOTA_JENIS_NAME", className: 'dt-center nowrap'},
                    {data: "ANGGOTA_TGL", className: 'nowrap'},
                    {data: "ANGGOTA_NAMA_PEGAWAI", className: 'nowrap'},
                    {
                        data: null,
                        className: 'dt-center nowrap',
                        orderable: false,
                        render: function (data, type, row, meta) {
                            var buttons = '';
                            if (typeof data.TIM_STATUS != 'undefined' && data.TIM_STATUS) {
                                if(data.TIM_STATUS == 2){
                                    buttons = '&nbsp;<span class="badge bg-danger">Tidak disetujui</span>';
                                }else if(data.TIM_STATUS == 1){
                                    buttons = '&nbsp;<span class="badge bg-success">Disetujui</span>';
                                }else{
                                    buttons = '&nbsp;<span class="badge bg-info">Dalam Proses</span>';
                                }
                            }else{
                                buttons = '&nbsp;<span class="badge bg-info">Dalam Proses</span>';
                            }
                            return buttons;
                        }
                    },
                    {data: "TIM_JENIS_NAME", className: 'dt-center nowrap'},
                    {data: "TIM_TGL", className: 'nowrap'},
                    {data: "TIM_NAMA_PEGAWAI", className: 'nowrap'}
                ];
    

    $(document).ready(function () {
        if (loginAsSuperpage_file !== 'tim') {
            id_kidensial_detail(cons_id_detail);
        } else {
            load_anggota_tim_kredensial(cons_id_detail);
        }                        
    });
    
    function load_anggota_tim_kredensial(kodePengajuan) {
        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: '<?php echo site_url('sdm/approval_kredensial_mitra_bestari/loadAnggotaTimKredensial') ?>',
            data: {
                kodePengajuan: kodePengajuan
            },
            beforeSend: function () {
            },
            success: function (response) {
                if (response.data && loginAsSuperpage_file === 'tim') {
                    var htmlHeader1 = "";
                    var htmlHeader2 = "";
                    $.each(response.data, function (i, val) {
                        test.push({
                            data: null,
                            className: 'dt-center nowrap',
                            orderable: false,
                            render: function (data, type, row, meta) {
                                var buttons = '';
                                if (typeof data.appAnggota[i] != 'undefined' && data.appAnggota[i]) {
                                    if(data.appAnggota[i]['TUKEP_STATUS']== 2){
                                        buttons = '&nbsp;<span class="badge bg-danger">Tidak disetujui</span>';
                                    }else if(data.appAnggota[i]['TUKEP_STATUS']== 1){
                                        buttons = '&nbsp;<span class="badge bg-success">Disetujui</span>';
                                    }else{
                                        buttons = '&nbsp;<span class="badge bg-info">Dalam Proses</span>';
                                    }
                                }else{
                                    buttons = '&nbsp;<span class="badge bg-info">Dalam Proses</span>';
                                }
                                return buttons;
                            }
                        });
                        test.push({
                            data: null,
                            className: 'dt-center nowrap',
                            orderable: false,
                            render: function (data, type, row, meta) {
                                var tglAppAnggota = '';
                                if (typeof data.appAnggota[i] != 'undefined' && data.appAnggota[i]) {
                                    tglAppAnggota = data.appAnggota[i]['TUKEP_JENIS_NAME'];
                                }
                                return tglAppAnggota;
                            }
                        });
                        test.push({
                            data: null,
                            className: 'dt-center nowrap',
                            orderable: false,
                            render: function (data, type, row, meta) {
                                var tglAppAnggota = '';
                                if (typeof data.appAnggota[i] != 'undefined' && data.appAnggota[i]) {
                                    tglAppAnggota = data.appAnggota[i]['TUKEP_TGL'];
                                }
                                return tglAppAnggota;
                            }
                        });
                        test.push({
                            data: null,
                            className: 'dt-center nowrap',
                            orderable: false,
                            render: function (data, type, row, meta) {
                                var tglAppAnggota = '';
                                if (typeof data.appAnggota[i] != 'undefined' && data.appAnggota[i]) {
                                    tglAppAnggota = data.appAnggota[i]['TUKEP_TGL'];
                                }
                                return tglAppAnggota;
                            }
                        });
                        htmlHeader1 += '<th colspan="4" class="dt-center appHideAnggota"><b>APPROVAL<br>' + val.NAMA_ANGGOTA_TIM +'</b></th>';
                        htmlHeader2 += '<th class="appHideAnggota"><b>STATUS</b></th>';
                        htmlHeader2 += '<th class="appHideAnggota"><b>JENIS</b></th>';
                        htmlHeader2 += '<th class="appHideAnggota"><b>TGL</b></th>';
                        htmlHeader2 += '<th class="appHideAnggota"><b>NAMA</b></th>';
                        
                    });
                    $('#headerAppKredensial1').append(htmlHeader1);
                    $('#headerAppKredensial2').append(htmlHeader2);
                }
            },
            error: function () {
                showToast('error', 'Kesalahan belum teridentifikasi, silahkan refresh halaman.');
            },
            complete: function () {
                id_kidensial_detail(kodePengajuan);
                hideLoadingNotification();
            }
        });
    }

    function id_kidensial_detail(id_detail='') {
        if (typeof id_detail != 'undefined' && id_detail) {
            $tblFileAproval = $('#tblFileAproval').DataTable({
                destroy: true,
                scrollY: "320px",
                scrollX: true,
                paging: false,
                fixedColumns: true,
                dom: 't',
                ajax: {
                    url: '<?php echo site_url('sdm/approval_kredensial_mitra_bestari/loadKompetensi'); ?>',
                    type: 'post',
                    dataType: 'json',
                    data : {id_detail:id_detail},
                },
                columns: test,
                rowCallback: function (row, data, index) {
                    var no = index + 1;
                    // $(row).find('td:eq(0)').html(no);

                    var statusVerif = null;
                    if(loginAsSuperpage_file == 'mitra'){
                        var tipe_mitra = $('#input_tipe_mitra').val();
                        if (tipe_mitra == 'mitra_2') {
                            statusVerif = data.MITRA_2_STATUS;
                            $(row).find('td:eq(5)').addClass('hide');
                            $(row).find('td:eq(6)').addClass('hide');
                            $(row).find('td:eq(7)').addClass('hide');
                            $(row).find('td:eq(8)').addClass('hide');
                            $('.mitra1').addClass('hide');
                        } else if (tipe_mitra == 'mitra_1'){
                            statusVerif = data.SDM_STATUS;
                            $(row).find('td:eq(9)').addClass('hide');
                            $(row).find('td:eq(10)').addClass('hide');
                            $(row).find('td:eq(11)').addClass('hide');
                            $(row).find('td:eq(12)').addClass('hide');
                            $('.mitra2').addClass('hide');
                        } else {
                            $(row).find('td:eq(5)').addClass('hide');
                            $(row).find('td:eq(6)').addClass('hide');
                            $(row).find('td:eq(7)').addClass('hide');
                            $(row).find('td:eq(8)').addClass('hide');
                            $(row).find('td:eq(9)').addClass('hide');
                            $(row).find('td:eq(10)').addClass('hide');
                            $(row).find('td:eq(11)').addClass('hide');
                            $(row).find('td:eq(12)').addClass('hide');
                            $('.mitra1').addClass('hide');
                            $('.mitra2').addClass('hide');
                        }
                        $(row).find('td:eq(13)').addClass('hide');
                        $(row).find('td:eq(14)').addClass('hide');
                        $(row).find('td:eq(15)').addClass('hide');
                        $(row).find('td:eq(16)').addClass('hide');
                        $(row).find('td:eq(17)').addClass('hide');
                        $(row).find('td:eq(18)').addClass('hide');
                        $(row).find('td:eq(19)').addClass('hide');
                        $(row).find('td:eq(20)').addClass('hide');
                        $('.appAnggota').addClass('hide');
                        $('.appTim').addClass('hide');
                    } else if (loginAsSuperpage_file == 'anggota') {
                        statusVerif = data.ANGGOTA_STATUS;
                        $(row).find('td:eq(5)').addClass('hide');
                        $(row).find('td:eq(6)').addClass('hide');
                        $(row).find('td:eq(7)').addClass('hide');
                        $(row).find('td:eq(8)').addClass('hide');
                        $(row).find('td:eq(9)').addClass('hide');
                        $(row).find('td:eq(10)').addClass('hide');
                        $(row).find('td:eq(11)').addClass('hide');
                        $(row).find('td:eq(12)').addClass('hide');
                        $(row).find('td:eq(17)').addClass('hide');
                        $(row).find('td:eq(18)').addClass('hide');
                        $(row).find('td:eq(19)').addClass('hide');
                        $(row).find('td:eq(20)').addClass('hide');
                        $('.mitra1').addClass('hide');
                        $('.mitra2').addClass('hide');
                        $('.appTim').addClass('hide');                    
                    } else if (loginAsSuperpage_file == 'tim') {
                        statusVerif = data.TIM_STATUS;
                        if (data.IS_PERLU_MITRA_BESTARI !== '1') {
                            $(row).find('td:eq(5)').addClass('hide');
                            $(row).find('td:eq(6)').addClass('hide');
                            $(row).find('td:eq(7)').addClass('hide');
                            $(row).find('td:eq(8)').addClass('hide');
                            $(row).find('td:eq(9)').addClass('hide');
                            $(row).find('td:eq(10)').addClass('hide');
                            $(row).find('td:eq(11)').addClass('hide');
                            $(row).find('td:eq(12)').addClass('hide');
                            $('.mitra1').addClass('hide');
                            $('.mitra2').addClass('hide');
                            $('.appAnggota').addClass('hide');
                        } else if (data.IS_MITRA_BESTARI_2 !== '1') {
                            $(row).find('td:eq(9)').addClass('hide');
                            $(row).find('td:eq(10)').addClass('hide');
                            $(row).find('td:eq(11)').addClass('hide');
                            $(row).find('td:eq(12)').addClass('hide');
                            $('.mitra2').addClass('hide');
                        }
                    }
                    if (statusVerif == '1') {
                        $(row).css({backgroundColor: '#0FE09A'});
                    } else if (statusVerif == '2') {
                        $(row).css({backgroundColor: '#BD362F'});
                    }
                },
                initComplete: function (settings, json) {
                    tblFileAprovalInitialized = true;
                    $tblFileAproval.columns.adjust().draw();
                }
            });
        }
    }

    $(document).on('change', '.inp_kompetensi_jenis', function() {
        var row = $(this).closest('tr');
        var jenisKewenangan = $(row).find('.inp_kompetensi_jenis').val();

        if (jenisKewenangan == 'T') {
            $(row).find('.btnSetujuAccKompetensi').prop('disabled', true);
        } else {
            $(row).find('.btnSetujuAccKompetensi').prop('disabled', false);
        }
    });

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
            url: "<?php echo site_url('sdm/approval_kredensial_mitra_bestari/simpan_kompetensi'); ?>",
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
    
    $(document).on('click', '.btnSetujuAccKompetensi', function(e) {
        var row = $(this).closest('tr');
        var dataKompetensi = $tblFileAproval.row(row).data();
        var kodeKompetensi = $tblFileAproval.row(row).data().ID_DETAL;
        var jenisKewenangan = $(row).find('.inp_kompetensi_jenis').val();
        
        if (jenisKewenangan != '') {
            xhr_simpanAcc && xhr_simpanAcc.abort();
            xhr_simpanAcc = $.ajax({
                url: "<?php echo site_url('sdm/approval_kredensial_mitra_bestari/simpan_approve_kompetensi'); ?>",
                method : "POST",
                data: {
                    id_page: loginAsSuperpage_file,
                    kodeKompetensi: kodeKompetensi,
                    dataKompetensi: dataKompetensi,
                    status: '1',
                    id_detail: cons_id_detail,
                    jenisKewenangan: jenisKewenangan,
                    tipe_mitra: $('#input_tipe_mitra').val(),
                    kode_pegawai_mitra_1: $('#input_kode_pegawai_mitra_1').val(),
                    kode_pegawai_mitra_2: $('#input_kode_pegawai_mitra_2').val(),
                },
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
        } else {
            bootbox.alert('Silakan pilih Jenis Approval untuk menyetujui rincian kewenangan yang diajukan.');
        }
        e.preventDefault();
    });

    $(document).on('click', '.btnTolakAccKompetensi', function(e) {
        var row = $(this).closest('tr');
        var dataKompetensi = $tblFileAproval.row(row).data();
        var kodeKompetensi = $tblFileAproval.row(row).data().ID_DETAL;
        var keterangan = $(row).find('.inp_kompetensi_ket').val();

        if (keterangan != '') {
            xhr_simpanAcc && xhr_simpanAcc.abort();
            xhr_simpanAcc = $.ajax({
                url: "<?php echo site_url('sdm/approval_kredensial_mitra_bestari/simpan_approve_kompetensi'); ?>",
                method : "POST",
                data: {
                    id_page: loginAsSuperpage_file,
                    kodeKompetensi: kodeKompetensi,
                    dataKompetensi: dataKompetensi,
                    status: '2',
                    id_detail: cons_id_detail,
                    jenisKewenangan: 'T',
                    keterangan: keterangan,
                    tipe_mitra: $('#input_tipe_mitra').val(),
                    kode_pegawai_mitra_1: $('#input_kode_pegawai_mitra_1').val(),
                    kode_pegawai_mitra_2: $('#input_kode_pegawai_mitra_2').val(),
                },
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
        } else {
            bootbox.alert('Silakan mengisi Catatan untuk menolak kewenangan klinis yang diajukan.');
        }
        e.preventDefault();
    });

    $(document).on('click', '.btnBatalAccKompetensi', function(e) {
        var row = $(this).closest('tr');
        var dataKompetensi = $tblFileAproval.row(row).data();
        var kodeKompetensi = $tblFileAproval.row(row).data().ID_DETAL;

        xhr_simpanAcc && xhr_simpanAcc.abort();
        xhr_simpanAcc = $.ajax({
            url: "<?php echo site_url('sdm/approval_kredensial_mitra_bestari/simpan_approve_kompetensi'); ?>",
            method : "POST",
            data: {
                id_page: loginAsSuperpage_file,
                kodeKompetensi: kodeKompetensi,
                dataKompetensi: dataKompetensi,
                status: '0',
                id_detail: cons_id_detail,
                tipe_mitra: $('#input_tipe_mitra').val(),
                kode_pegawai_mitra_1: $('#input_kode_pegawai_mitra_1').val(),
                kode_pegawai_mitra_2: $('#input_kode_pegawai_mitra_2').val(),
            },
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
        e.preventDefault();
    });


    function fcheckbox_kompetensi(el){
        let isChecked = el.checked;
        $(document).find('#tblFileAproval input:checkbox:enabled.class_kompetensi_status').each(function(i, elm) {
            $(elm).prop('checked', isChecked);
        });
    }


</script>