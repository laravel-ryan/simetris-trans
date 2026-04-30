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
    <div class="span9">
        <h4 class="judul">VERIFIKASI BERKAS PENGAJUAN KREDENSIAL</h4>
    </div>
    <div class="span3">
        <!-- <div class="btn-group right" style="margin-top: 6px; ">
            <button type="button" id="btnSimpanAllSetuju_kompetensi" class="btn btn-success"><i class="fa fa-lg fa-save"></i> Simpan Verifikasi Berkas<i>(checklist)</i></button> -->
            <!-- <button type="button" id="btnInfoPersentase_" class="btn btn-info"><i class="fa fa-lg fa-info-circle"></i> Info File <?= ucfirst($dtitle); ?></button> -->
        <!-- </div> -->
    </div>
</div>
<div class="row-fluid wrapper-info" style="margin-top:10px; margin-bottom:10px">
	<div class="span4">
		<table>
			<tbody>
				<tr>
					<td class="title-detail">Nama Pegawai</td>
					<td><input type="text" value="<?php echo trim(set_value('nama', isset($d['NAMA_PEGAWAI']) ? $d['NAMA_PEGAWAI'] : '')); ?>" readonly="" /></td>
				</tr>
				<tr>
					<td class="title-detail">NIP</td>
					<td><input type="text" value="<?php echo trim(set_value('nama', isset($d['NIP']) ? $d['NIP'] : '')); ?>" readonly="" /></td>
				</tr>
				<tr>
					<td class="title-detail">Tempat</td>
					<td><input type="text" value="<?php echo trim(set_value('nama', isset($d['TMP_LAHIR']) ? $d['TMP_LAHIR'] : '')); ?>" readonly="" /></td>
				</tr>
				<tr>
					<td class="title-detail">Tgl Lahir</td>
					<td><input type="text" value="<?php echo trim(set_value('nama', isset($d['TGL_LAHIR']) ? $d['TGL_LAHIR'] : '')); ?>" readonly="" /></td>
				</tr>
				<tr>
					<td class="title-detail">Satuan Kerja</td>
					<td><input type="text" value="<?php echo trim(set_value('nama', isset($d['MSU_NAMA']) ? $d['MSU_NAMA'] : '')); ?>" readonly="" /></td>
				</tr>
				<tr>
					<td class="title-detail">Jenis Pegawai</td>
					<td><input type="text" value="<?php echo trim(set_value('nama', isset($d['JENIS_PEGAWAI']) ? $d['JENIS_PEGAWAI'] : '')); ?>" readonly="" /></td>
				</tr>
                <tr>
					<td class="title-detail">Status Verif Berkas</td>
					<td>
                        <select id="File_svBerkas" name="File_svBerkas" readonly>
                            <option value="0">...</option>							
							<option value="1">Lengkap</option>
                            <option value="2">Belum lengkap/perlu diperbaiki</option>
						</select>
                    </td>
				</tr>
			</tbody>
		</table>
	</div>
	<div class="span4">
		<table>
			<tbody>
				<tr>
					<td class="title-detail">Alamat Rumah</td>
					<td><input type="text" value="<?php echo trim(set_value('nama', isset($d['ALAMAT']) ? $d['ALAMAT'] : '')); ?>" readonly="" /></td>
				</tr>
				<tr>
					<td class="title-detail">Propinsi</td>
					<td><input type="text" value="<?php echo trim(set_value('nama', isset($d['NAMA_PROP']) ? $d['NAMA_PROP'] : '')); ?>" readonly="" /></td>
				</tr>
				<tr>
					<td class="title-detail">Kota/Kabupaten</td>
					<td><input type="text" value="<?php echo trim(set_value('nama', isset($d['NAMA_KOTA']) ? $d['NAMA_KOTA'] : '')); ?>" readonly="" /></td>
				</tr>
				<tr>
					<td class="title-detail">Kecamatan</td>
					<td><input type="text" value="<?php echo trim(set_value('nama', isset($d['NAMA_KEC']) ? $d['NAMA_KEC'] : '')); ?>" readonly="" /></td>
				</tr>
				<tr>
					<td class="title-detail">Kelurahan</td>
					<td><input type="text" value="<?php echo trim(set_value('nama', isset($d['NAMA_KEL']) ? $d['NAMA_KEL'] : '')); ?>" readonly="" /></td>
				</tr>
				<tr>
					<td class="title-detail">No. Telp</td>
					<td>
						<input type="text" value="<?php echo trim(set_value('nama', isset($d['TELP']) ? $d['TELP'] : '')); ?>" readonly="" class="input-small" style="width: 79px;"/>
						&nbsp;Hp&nbsp;
						<input type="text" value="<?php echo trim(set_value('nama', isset($d['HP']) ? $d['HP'] : '')); ?>" readonly="" class="input-small"/>
					</td>
				</tr>
                <tr>
					<td class="title-detail">Keterangan Status Verif berkas</td>
					<td>
                        <textarea name="File_svBerkasKeterangan" id="File_svBerkasKeterangan" cols="30" rows="5" readonly><?php echo trim(set_value('File_svBerkasKeterangan', isset($d['SDM_ST_VR_BERKAS_KET']) ? $d['SDM_ST_VR_BERKAS_KET'] : '')); ?></textarea>
                    </td>
				</tr>
			</tbody>
		</table>
	</div>
	<div class="span4">
		<table>
			<tbody>
			<tr>
				<td class="title-detail">Nomor STR Baru</td>
					<td><input type="text" value="<?php echo trim(set_value('nama', isset($d['NO_STR_TERAKHIR']) ? $d['NO_STR_TERAKHIR'] : '')); ?>" readonly="" /></td>
				</tr>
				<tr>
					<td class="title-detail">Nomor SIP Baru</td>
					<td><input type="text" value="<?php echo trim(set_value('nama', isset($d['NO_SIP_TERAKHIR']) ? $d['NO_SIP_TERAKHIR'] : '')); ?>" readonly="" /></td>
				</tr>
				<tr>
					<td class="title-detail">Pendidikan Terakhir</td>
					<td><input type="text" value="<?php echo trim(set_value('nama', isset($d['NAMA_PENDIDIKAN']) ? $d['NAMA_PENDIDIKAN'] : '')); ?>" readonly="" /></td>
				</tr>
				<tr>
					<td class="title-detail">Nomor Ijazah</td>
					<td><input type="text" value="<?php echo trim(set_value('nama', isset($d['NO_IJAZAH']) ? $d['NO_IJAZAH'] : '')); ?>" readonly="" /></td>
				</tr>
				<tr>
					<td class="title-detail">Tanggal Ijazah</td>
					<td><input type="text" value="<?php echo trim(set_value('nama', isset($d['TGL_IJAZAH']) ? $d['TGL_IJAZAH'] : '')); ?>" readonly="" /></td>
				</tr>
				<tr>
					<td class="title-detail">Institusi Pendidikan</td>
					<td><input type="text" value="<?php echo trim(set_value('nama', isset($d['NAMA_INSTITUSI']) ? $d['NAMA_INSTITUSI'] : '')); ?>" readonly="" /></td>
				</tr>
			</tbody>
		</table>
	</div>
    <div class="span12 text-center">
        <div class="btn-group" style="margin-top: 20px; ">
            <button type="button" id="btnSimpanAllSetuju_kompetensi" class="btn btn-success"><i class="fa fa-lg fa-save"></i> Simpan Verifikasi Berkas<i>(checklist)</i></button>
        </div>
    </div>
</div>
<div class="row-fluid wrapper-judul">
    <div class="span9">
        <h4 class="judul">DAFTAR BERKAS PENGAJUAN KREDENSIAL</h4>
    </div>
    <div class="span3">
        <div class="btn-group right" style="margin-top: 6px;" id="div_kompetensi_file_btn">
            <!-- <button type="button" id="btnSimpanAllSetuju_kompetensi" class="btn btn-success"><i class="fa fa-lg fa-save"></i> Simpan Persetujuan <i>(checklist)</i></button> -->
        </div>
    </div>
</div>
<table id="tblFileAproval" class="table table-bordered" style="width: 100%;">
    <thead>
        <tr>
            <th rowspan="2"><b>NO.</b></th>
            <th rowspan="2"><b>DESKRIPSI</b></th>
            <th rowspan="2"><b>DOKUMENT</b></th>
            <th rowspan="2"><b>TGL.INPUT</b></th>
            <th colspan="2" class="dt-center"><b>APPROVAL SDM</b></th>
           <!--  <th rowspan="2"><b>CATATAN</b></th> -->
            <th colspan="3" class="dt-center"><b>VERIF</b></th>
        </tr>
        <tr>
            <th><b>SETUJU<br><label class="no-margin-bottom"><input type="checkbox" id="chkAllSetuju" value="all" onchange="fcheckbox_kompetensi(this)">&nbsp;ALL<b class="v-align-middle"></b></label></b></b></th>
            <th><b>CATATAN</b></th>
            <th><b>STATUS</b></th>
            <th><b>TGL.VERIF</b></th>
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

	$(document).ready(function () {
        id_kidensial_detail(cons_id_detail);
        if(loginAsSuperpage_file != 'sdm'){
            $('#div_kompetensi_file_btn').html('');
            document.getElementById("chkAllSetuju").disabled = true;
        }

        if(loginAsSuperpage_file == 'sdm'){
            $('#File_svBerkas').removeAttr("readonly").prop("disabled",false);
            $('#File_svBerkasKeterangan').removeAttr("readonly").prop("disabled",false);
            $('#File_svBerkas, #File_svBerkasKeterangan').prop("required",true);
        }

        $('select[name="File_svBerkas"]').val('<?php echo trim(set_value('File_svBerkas', isset($d['SDM_ST_VR_BERKAS']) ? $d['SDM_ST_VR_BERKAS'] : '')); ?>');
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
                    url: '<?php echo site_url('sdm/approval_kredensial_sdm/loadKompetensi_file'); ?>',
                    type: 'post',
                    dataType: 'json',
                    data : {id_detail:id_detail},
                },
                columns: [
                    {data: null, className: 'dt-center nowrap', orderable: false, width:"150px"},
                    {data: "JUDUL", className: 'nowrap'},
					{
						data: null,
						className: 'dt-center nowrap',
						orderable: false,
						render: function (data, type, row, meta) {
                            var attr = 'disabled'; 
                            if (typeof data.TFPE_ID != 'undefined' && data.TFPE_ID) {
                                attr='';
                            }
							var html = '<button type="button" class="btn_view_doc btn btn-warning" '+attr+'><i class="fa fa-lg fa-print"></i> Preview Detail</button>';
							return html;
						}
					},
                    {data: "TGL_UPLOAD", className: 'nowrap'},
					{
                        data: null,
                        className: 'dt-center nowrap',
                        orderable: false,
                        render: function (data, type, row, meta) {
                            var addClass = '';
                            var attr_checked = '';
                            var v_sdm = '';
                            var num_id = '';
                            var v_value = '';
                            var attr = 'disabled';
                            var attrBatal = 'disabled'; 

                            if (data.STATUS_VERIF_BERKAS == '0') {
                                if (typeof data.TFPE_STATUS_VERIF_FILE != 'undefined' && data.TFPE_STATUS_VERIF_FILE != '0') {
                                    if(loginAsSuperpage_file == 'sdm' && data.IS_BELUM_VERIF == '1') {
                                        attrBatal = '';
                                    }
                                } else {
                                     if (typeof data.TFPE_ID != 'undefined' && data.TFPE_ID) {
                                        if(loginAsSuperpage_file == 'sdm'){
                                            attr='';
                                        }
                                        num_id = data.TFPE_ID;
                                    }
                                }
                            }
                            
                            if (typeof data.ID_DETAL != 'undefined' && data.ID_DETAL) {
                                v_value = data.ID_DETAL
                            }

                            var btn = '<button type="button" class="btn btn-small btn-success btnSetujuAccFile" ' + attr +'><i class="fa fa-lg fa-thumbs-up"></i> Setujui</button>';
                            btn += '&nbsp;<button type="button" class="btn btn-small btn-danger btnTolakAccFile" ' + attr +'><i class="fa fa-lg fa-times"></i> Tolak</button>'; 
                            btn += '&nbsp;<button type="button" class="btn btn-small btn-warning btnBatalAccFile" ' + attrBatal +'><i class="fa fa-lg fa-undo"></i> Batal</button>';
                            return btn;
                            // var html = ' <input type="checkbox" class="class_kompetensi_status" id="inp_kompetensi_status'+num_id+'" '+attr+' name="inp_kompetensi_status'+num_id+'" ' + attr + ' value="1" '+attr_checked+'>&nbsp;';
                            // html += ' <input type="hidden" name="inp_id[]" value="'+num_id+'" '+attr+'>';
                            // return html;
                        }
                    },
                    // {
                    //     data: null,
                    //     className: 'dt-center nowrap',
                    //     orderable: false,
                    //     render: function (data, type, row, meta) {
                    //         var addClass = 'btn-danger';
                    //         var attr = 'disabled'; 
                    //         if (typeof data.TFPE_ID != 'undefined' && data.TFPE_ID) {
                    //             if(loginAsSuperpage_file == 'sdm'){
                    //                 attr='';
                    //             }
                    //         }
                    //         var html = '<button type="button" '+attr+' class="btnBatalSetuju_file btn ' + addClass + '">&nbsp;<i class="fa fa-lg fa-times-circle-o"></i> Batal Approval</button>';
                    //         return html;
                    //     }
                    // },
                    {
                        data: null,
                        className: 'dt-center nowrap',
                        orderable: false,
                        render: function (data, type, row, meta) {
                            var v_value = '';
                            var v_id = '';
                            var attr = 'disabled'; 
                            if (typeof data.TFPE_ID != 'undefined' && data.TFPE_ID) {
                                v_id = data.TFPE_ID
                                if(loginAsSuperpage_file == 'sdm'){
                                    attr='';
                                }
                            }
                            if (typeof data.TFPE_KET_VERIF != 'undefined' && data.TFPE_KET_VERIF) {
                                v_value = data.TFPE_KET_VERIF
                            }
                           
                            var html = '<input type="text" name="inp_keterangan'+v_id+'" class="inp_keterangan" value="'+v_value+'" '+attr+'>';
                            return html;
                        }
                    },
                    {
                        data: null,
                        className: 'dt-center nowrap',
                        orderable: false,
                        render: function (data, type, row, meta) {
                            var buttons = '';
                            if (typeof data.TFPE_ID != 'undefined' && data.TFPE_ID) {
                                if (typeof data.TFPE_STATUS_VERIF_FILE != 'undefined' && data.TFPE_STATUS_VERIF_FILE) {
                                    if(data.TFPE_STATUS_VERIF_FILE == 2){
                                        buttons = '&nbsp;<span class="badge bg-danger">Tidak disetujui</span>';
                                    }else if(data.TFPE_STATUS_VERIF_FILE == 1){
                                        buttons = '&nbsp;<span class="badge bg-success">Disetujui</span>';
                                    }else{
                                        buttons = '&nbsp;<span class="badge bg-info">Dalam Proses</span>';
                                    }
                                }else{
                                    buttons = '&nbsp;<span class="badge bg-info">Dalam Proses</span>';
                                }
                            }else{
                                buttons = '&nbsp;<span class="badge bg-info">Belum upload</span>';
                            }
                            
                            return buttons;
                        }
                    },
                    {data: "TFPE_TGL_VERIF", className: 'nowrap'},
                    {data: "NAMA_PEGAWAI_VERIF", className: 'nowrap'},
                ],
                rowCallback: function (row, data, index) {
                    // console.log(index);
                    var no = index + 1;
                    $(row).find('td:eq(0)').html(no);
                    var statusVerif = data.TFPE_STATUS_VERIF_FILE;

                    if (statusVerif == '1') {
                        $(row).css({backgroundColor: '#0FE09A'});
                    } else if (statusVerif == '2') {
                        $(row).css({backgroundColor: '#BD362F'});
                    }
                },
                initComplete: function (settings, json) {
                    tblUsulanInitialized = true;
                    console.log(json);
                }
            });
        }
    }

    $(document).on('click', '#tblFileAproval .btnSetujuAccFile', function (e) {
        var currentProp = $(this);
        var currentTr = currentProp.closest('tr');
        var data = $tblFileAproval.row(currentTr).data();
        var kodeTrans = data.TFPE_ID;

        xhr_simpan && xhr_simpan.abort();
        xhr_simpan = $.ajax({
            url: "<?php echo site_url('sdm/approval_kredensial_sdm/simpan_kridensial_file_batal'); ?>",
            method : "POST",
            data: {
                'id_page':$("#id_elpage").val(),
                'status_batal':'1',
                'id':kodeTrans,
                'id_detail':$('#input_detail_id').val(),
            },
            async : true,
            dataType : 'json',
            success: function (response) {
                if(response.status){
                    toastr.success(response.msg);
                }else{
                    toastr.warning(response.msg);
                }
                showLoadingNotification('Sedang memuat data. Mohon tunggu...');
                $tblFileAproval.ajax.reload(function (response) {
                    hideLoadingNotification();
                });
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
        e.stopImmediatePropagation();
    });

    $(document).on('click', '#tblFileAproval .btnTolakAccFile', function (e) {
		var row = $(this).closest('tr');
        var kodeTrans = $tblFileAproval.row(row).data().TFPE_ID;
        var keterangan = $(row).find('.inp_keterangan').val();

        if (keterangan != '') {
    		xhr_simpan && xhr_simpan.abort();
    		xhr_simpan = $.ajax({
    			url: "<?php echo site_url('sdm/approval_kredensial_sdm/simpan_kridensial_file_batal'); ?>",
    			method : "POST",
    			data: {
    				id_page: $("#id_elpage").val(),
    				status_batal: '2',
    				id: kodeTrans,
    				id_detail: $('#input_detail_id').val(),
                    keterangan: keterangan
    			},
    			async : true,
    			dataType : 'json',
    			success: function (response) {
    				if(response.status){
    					toastr.success(response.msg);
    				}else{
    					toastr.warning(response.msg);
    				}
    				showLoadingNotification('Sedang memuat data. Mohon tunggu...');
    				$tblFileAproval.ajax.reload(function (response) {
    					hideLoadingNotification();
    				});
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
            bootbox.alert('Silakan mengisi Catatan untuk menolak berkas pengajuan kredensial.');
        }
		e.stopImmediatePropagation();
	});

    $(document).on('click', '#tblFileAproval .btnBatalAccFile', function (e) {
        var currentProp = $(this);
        var currentTr = currentProp.closest('tr');
        var data = $tblFileAproval.row(currentTr).data();
        var kodeTrans = data.TFPE_ID;

        xhr_simpan && xhr_simpan.abort();
        xhr_simpan = $.ajax({
            url: "<?php echo site_url('sdm/approval_kredensial_sdm/simpan_kridensial_file_batal'); ?>",
            method : "POST",
            data: {
                id_page:$("#id_elpage").val(),
                status_batal:'0',
                id:kodeTrans,
                id_detail:$('#input_detail_id').val(),
            },
            async : true,
            dataType : 'json',
            success: function (response) {
                if(response.status){
                    toastr.success(response.msg);
                }else{
                    toastr.warning(response.msg);
                }
                showLoadingNotification('Sedang memuat data. Mohon tunggu...');
                $tblFileAproval.ajax.reload(function (response) {
                    hideLoadingNotification();
                });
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
        e.stopImmediatePropagation();
    });

	function fcheckbox_kompetensi(el){
        let isChecked = el.checked;
        $(document).find('#tblFileAproval input:checkbox:enabled.class_kompetensi_status').each(function(i, elm) {
            $(elm).prop('checked', isChecked);
        });
    }

	$('#btnSimpanAllSetuju_kompetensi').on('click', function (e) {
        e.preventDefault();
        var val_detal = '';
        var inp_detail = $("#input_detail_id").val();
        var inp_file_berkas_status = $("#File_svBerkas").val();
        var inp_file_berkas_keterangan = $("#File_svBerkasKeterangan").val();
        var inp_detail = $("#input_detail_id").val();
        if (typeof inp_detail != 'undefined' && inp_detail) {
            val_detal = inp_detail;
        }
        var formData = $tblFileAproval.$('input, select, checkbox').serialize();
        var additionalData = '&id_detail='+val_detal;
        additionalData += '&id_page=sdm';
        additionalData += '&inp_file_berkas_status='+inp_file_berkas_status;
        additionalData += '&inp_file_berkas_keterangan='+inp_file_berkas_keterangan;
        var serializedData = formData + additionalData;

        xhr_simpan && xhr_simpan.abort();
        xhr_simpan = $.ajax({
            url: "<?php echo site_url('sdm/approval_kredensial_sdm/simpan_kridensial_file'); ?>",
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

    $(document).on('click', '.btn_view_doc', function (e) {
		var currentProp = $(this);
		var currentTr = currentProp.closest('tr');
		var data = $tblFileAproval.row(currentTr).data();
		var kodeTrans = data.TR_ID;

        var params = '';
        // if (typeof data.EL_NAMA_FUNGSI != 'undefined' && data.EL_NAMA_FUNGSI) {
            var el_nama_fungsi = data.EL_NAMA_FUNGSI;
            if(el_nama_fungsi == 'fc_search_ijasah_dokter_umum'){
                params+='TPENPEG_ID='+data.TFPE_NAMA_FILE;
                window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileIjazah'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
            }
            else if(el_nama_fungsi == 'fc_search_str_berlaku'){
                params+='TSTRP_ID='+data.TFPE_NAMA_FILE;
				window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileStr'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
			}
            else if(el_nama_fungsi == 'fc_search_sip_berlaku'){
                params+='idTrans='+data.TFPE_NAMA_FILE;
				window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileSipDokter'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
			}
            else if(el_nama_fungsi == 'fc_search_sk_pengangkatan' || el_nama_fungsi == 'fc_search_sk_terakhir'){
                params+='idTrans='+data.TFPE_NAMA_FILE;
                window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileSKKenaikanPangkat'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
            }
            else if(el_nama_fungsi == 'fc_search_sk_jabfung'){
                params+='TJFPEG_ID='+data.TFPE_NAMA_FILE;
                window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileSKJabfung'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
            }
            else if(el_nama_fungsi == 'fc_search_spk_spkk'){
                params+='TKTK_ID='+data.TFPE_NAMA_FILE;
                window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileSkKetenagakerjaan'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
            }
            else if(el_nama_fungsi == 'fc_search_spmt' || el_nama_fungsi == 'fc_search_uraian_tugas' || el_nama_fungsi == 'fc_search_etik'){
                params+='idTransUploadDokumen='+data.TFPE_NAMA_FILE+'&mpg_kode=738';
                window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/viewUploadDokumen'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
            // }
            }else{
                params+='TFPE_ID='+data.TFPE_ID;
                window.open('<?php echo site_url('sdm/approval_kredensial_sdm/previewFileKridensial'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
            }
    });
</script>