<h4>Master Kelompok Ruang</h4>
<?php

/**
 * View Master Kelompok Ruang
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 27-01-2021  Devita S         Initial
 */

$success = $this->session->flashdata('success');
$error = $this->session->flashdata('error');
if (!empty($success)) {
    ?>
    <div class="alert alert-success">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo $success; ?>
    </div>
    <?php
} if (!empty($error)) {
    ?>
    <div class="alert alert-error">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo $error; ?>
    </div>
    <?php
}
?>
<style>
     @media (min-width: 980px) {
      .modal-xl {
        left: 31%;
        /* left: 0%; */
        width: 95%;
       max-width:1300px;
       align
      }
    }
    @media (max-width:1480px) {
        .modal-xl {
            left: 25%;
            width: 95%;
        }
    }
    @media (max-width: 979px) {
      .modal-xl {
        width: 95%;
        left: 0%;
      }
    }
    .help-block{
        color:red;
    }

    

</style>

<!-- Bootstrap modal Ruangan -->
<div class="modal fade modal-xl" role="dialog" id="modal_form_ruangan" role="dialog">
    <div class="modal-dialog"  role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h3>Master Kelompok Ruang Form</h3>
            </div>
            <div class="modal-body form">
                <form action="#"  class="well form-horizontal" name="thisForm" method="post" id="thisForm">
                    <div class="row-fluid" >
                        <div class="span8">
                            <div class="control-group">
                                <label class="control-label" for="inputKode">Kode</label>
                                <div class="controls">
                                    <input type="hidden" id="aksi" name="aksi" disabled>
                                    <input type="text" id="inputKode" name="kode" placeholder="" disabled required><i class="icon-asterisk"></i>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="inputNama">Nama Kelompok Ruang</label>
                                <div class="controls">
                                    <input type="text" id="inputNama" name="nama" placeholder="" disabled>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="isAktif">Aktif?</label>
                                <div class="controls">
                                    <input type="hidden" name="isAktifValue" id="isAktifValue" >
                                    <input type="checkbox" name="isAktif" id="isAktif" disabled value="1"/>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row-fluid">
                        <div class="offset5">
                            <button type="button" class="btn btn-success"  id="btn-submit" onclick="save_ruangan()" disabled>Simpan</button>
                            <button type="reset" class="btn" id="btn-reset" disabled>Reset</button>
                            <button type="button" class="btn btn-danger" id="btn-batal" disabled>Batal</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


<!-- <div id="btnUtamaRuangan"> -->
<div class="bs-docs-example">
    <h4>Tabel Master Kelompok Ruang</h4>
        <div class="bs-docs-example">
            <div class="row-fluid">
                <form id="formFilterRuang" method="POST">
                    <legend><h5>FILTER PENCARIAN</h5></legend>
                    <div class="span6">
                        <table>
                            
                            <tr>
                                <td><label for="cekKelompokRuang"><input type="checkbox" id="cekKelompokRuang"/> Kelompok Ruang</label></td>
                                <td><select name="KelompokRuang" id="KelompokRuang"></select></td>
                            </tr>
                            <tr>
                                <td><label for="cekRuangRawat"><input type="checkbox" id="cekRuangRawat"/> Ruang Rawat</label></td>
                                <td><select name="ruangRawat" id="ruangRawat"></select></td>
                            </tr>
                        </table>
                    </div>
                    <div class="span4">
                        <table>
                            <tr>
                                <td><label for="cekAktifDataRuang"><input type="checkbox" id="cekAktifDataRuang"/> Status Aktif</label></td>
                                <td><select name="ruangRawatAktif" id="ruangRawatAktif">
                                    <option value="">...</option>
                                    <option value="1">Aktif</option>
                                    <option value="0">NonAktif</option>
                                </select></td>
                            </tr>
                            <tr>
                                <td>
                                <div class="btn-group">
									<button type="button" id="btncariKamarSrc" class="btn btn-info" style="width:75px"><i class="icon-white icon-search"></i> Cari</button>
								</div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </form>
            </div>
            <br>
            
       
        </div>
        <legend><h5>DETAIL DATA</h5></legend>
    <div class="btn-group">
        <button class="btn btn-primary" type="button" id="btn-tambah" ><i class="icon-plus"></i> Tambah Baru</button>
        <button class="btn btn-success" type="button" onclick="reload_tabl_kelruang()" id="refresh"><i class="icon-refresh"></i> Refresh</button>
    </div>
    <br>
    <br>
   
    <table id="table" class="table table-bordered" style="cursor: pointer;" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Kelompok Ruang</th>
                <th>Aktif?</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
        
    </table>
</div>

<!-- tabel kamar -->
<div class="bs-docs-example" id='divTabelRuang' style="display:none">
    <h4>Tabel Master Detail Kelompok Ruang</h4>
    <div class="btn-group">
        <button class="btn btn-primary" type="button" id="btn-tambah-kamar"  ><i class="icon-plus"></i> Tambah Baru</button>
        <button class="btn btn-success" type="button" id="refresh-kamar" onclick="reload_table_detkelruang()"><i class="icon-refresh"></i> Refresh</button>
    </div>
    <br>
    <br>
    <table id="tableKamarRawat" class="table table-bordered" style="cursor: pointer;" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Kode Ruang</th>
                <th>Nama Ruang</th>
                <td>Kode Kelompok Ruang</td>
                <td>Kelompok Ruang</td>
                <td>Aktif?</td>
                <td>Layanan Asing</td>
                <td>Layanan Lokal</td>
                <td>Layanan Anak</td>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
</div>


<!-- tabel bed -->
<div class="bs-docs-example" id='divTabelKelas'  style="display:none">
    <h4>Tabel Master Kelas Ruang</h4>
    <div class="btn-group">
        <button class="btn btn-primary" type="button" id="btn-tambah-kelas"><i class="icon-plus"></i> Tambah Baru</button>
        <button class="btn btn-success" type="button" id="refresh-bed" onclick="reload_table_kelas()" ><i class="icon-refresh"></i> Refresh</button>
    </div>
    <br>
    <br>
    <table id="tableRuangKelas" class="table table-bordered" style="cursor: pointer;" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Kode Kelas</th>
                <th>Nama Kelas</th>
                <td>Aktif?</td>
                <td>Action</td>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
</div>


<!-- modall pup up+ -->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
    </div>
</div>

<div id="modalImagePreview" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div id="imagePreview"></div>
	<div class="modal-footer">
		<button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
	</div>
</div>

<!-- js ruangan start -->
<script type="text/javascript">
    var save_method_ruangan; //for save method string
    var table;
    var tableKamarRawat;   
    var tableRuangKelas; 
    var table='';
    var tableKamarRawat='';
    var tableRuangKelas='';

    

    $(document).ready(function() {
        $('#inKodeKelRuangHidden').val('');
        $('#inKodeDetKelRuangHidden').val(''); 
        $('#inAktifKelRuangHidden').val(''); 
        $('#inAktifDetKelRuangHidden').val('');
		getKelompokRuang();
		$('#cekKelompokRuang').prop('checked', true);
      
        table = $('#table').DataTable({
			scrollCollapse: true,
			pagingType: 'full_numbers',
			bFilter: true,
			deferRender: true,
			searching: true,
			rowCallback: function (row, data, index) {
			}
		});


        tableKamarRawat = $('#tableKamarRawat').DataTable({
            scrollCollapse: true,
            pagingType: 'full_numbers',
            bFilter: true,
            deferRender: true,
            searching: true,
            rowCallback: function (row, data, index) {
            }
        });

        tableRuangKelas = $('#tableRuangKelas').DataTable({
            scrollCollapse: true,
            pagingType: 'full_numbers',
            bFilter: true,
            deferRender: true,
            searching: true,
            rowCallback: function (row, data, index) {
            }
        });


        $('#scrRuangRawat').keyup( function() {
            var min =$('#scrRuangRawat').val();
            if ( table.column(1).search() !== min) {
                table
                    .column(1)
                    .search( min)
                    .draw();
            }
        } );

        $("#cActive").click(function() {
            var vActive='Nonaktif';
            if(document.getElementById("cActive").checked == true){
                vActive='Nonaktif';
            }else{
                vActive='Aktif';
            }
            table
                    .column(9)
                    .search( vActive)
                    .draw();
        });

        // Event listener to the two range filtering inputs to redraw on input

        $(document).on("click", "button#btn-tambah", function() {
            toModalKelRuang();
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_kelompok_ruang/get_newCode_kelRuang'); ?>",
                dataType: 'json',
                beforeSend: function() {

                },
                success: function(str) {
                    $('#inputKode').val(str['newCodeKelRuang']);  
                },
                error: function (jqXHR, textStatus, errorThrown)
                {
                    toastr.error("Error get data from ajax");
                    // alert('Error get data from ajax');
                }  
            });  
            // remove disabled properties
            clearForm('thisForm');
            enableForm('thisForm');
			$('#inputKode').prop('readonly',true);
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);

            // set aksi
            $('#aksi').val('create');
        });
        
        $(document).on("click", "button#btn-batal", function() {
            clearForm('thisForm');
            disableForm('thisForm');
            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);

            $('#modal_form_ruangan').modal('hide');
        });
        
        $('#table tbody').on('click', 'tr', function () {
            
            var otable = $('#table').DataTable();
            otable.rows({ page: 'current' }).every(function(rowIdx, tableLoop, rowLoop) {
                $('#table tbody tr').css('background', '#FFFFFF');
            });
            $(this).css('background', '#ccffcc');
            var id = table.row( this ).data();
            dataTabelAjaxKmar(id[0]);
            $('#inKodeKelRuangHidden').val(id[0]);
            $('#inAktifKelRuangHidden').val(id[2]);
            $('#divTabelRuang').attr("style","display:block");
            $('#divTabelKelas').attr("style","display:none");
        });

        //cek aktif
        const iaRuang = document.querySelector('#isAktif');
        iaRuang.onclick = () => {
            const result = $("#isAktif").is(':checked');
            if(result == true){
                document.getElementById("isAktifValue").value = "1";
            }else{
                document.getElementById("isAktifValue").value = "0";
            }
        };

        //start rf fiture cari ruang
        $(document).on('change', '#cekKelompokRuang', function () {
            if ($(this).is(':checked')) {
                $('#KelompokRuang').focus();
            } else {
                $('#KelompokRuang').val('');
            }
        });

        $(document).on('change', '#KelompokRuang', function () {
            if ($(this).val() !== '') {
                $('#cekKelompokRuang').prop('checked', true);
                getRuangRawat($(this).val());
            } else {
                $('#cekKelompokRuang, #cekRuangRawat').prop('checked', false);
                $('#ruangRawat').empty().append('<option value="">...</option>');
            }
        });

        $(document).on('change', '#cekRuangRawat', function () {
            if ($(this).is(':checked')) {
                $('#ruangRawat').focus();
            } else {
                $('#ruangRawat').val('');
            }
        });

        $(document).on('change', '#ruangRawatAktif', function () {
            if ($(this).val()) {
                $('#cekAktifDataRuang').prop('checked', true);
            } else {
                $('#cekAktifDataRuang').prop('checked', false);
            }
        });
        $(document).on('change', '#cekAktifDataRuang', function () {
            if ($(this).is(':checked')) {
                $('#ruangRawatAktif').focus();
            } else {
                $('#ruangRawatAktif').val('');
            }
        });

        $(document).on('change', '#ruangRawat', function () {
            if ($(this).val()) {
                $('#cekRuangRawat').prop('checked', true);
            } else {
                $('#cekRuangRawat').prop('checked', false);
            }
        });

        $('#btncariKamarSrc').on('click', function () {
            var KelRuang = document.getElementById("KelompokRuang").value;
            $('#inKodeKelRuangHidden').val(KelRuang);
            $('#inKodeDetKelRuangHidden').val(''); 
            $('#inAktifKelRuangHidden').val(''); 
            $('#inAktifDetKelRuangHidden').val(''); 
            load_dataFilterRuang();            
            $('#divTabelKelas').attr("style","display:none");
        });
        //end rf fiture cari ruang
		
	});
    //end  $(document).ready_function

    //start func fiture cari ruang
    function load_dataFilterRuang() {
        $.ajax({
            url: "<?php echo site_url('master/mst_kelompok_ruang/ajax_list') ?>",
            type: 'post',
            data: $('#formFilterRuang').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $("#loading").modal('show');
                table.clear().draw();
            },
            success: function (response) {
                showDropdownKelompokRuang();
                showDropdownRuangRawat();
                showDropdownDetKelompokRuang();
                showDropdownKelas();
                table.rows.add(response.data).draw();
                if (response['msg']) {
                    bootbox.alert(response['msg']);
                }
                $('#divTabelRuang').attr("style","display:block");
            },
            complete: function () {
                $("#loading").modal('hide');
            }
        });

        
        $.ajax({
            url: "<?php echo site_url('master/mst_kelompok_ruang/ajax_list_detKelRuang') ?>",
            type: 'post',
            data: $('#formFilterRuang').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $("#loading").modal('show');
                tableKamarRawat.clear().draw();
            },
            success: function (response) {
                //alert('sukses');
                tableKamarRawat.rows.add(response.data).draw();
                if (response['msg']) {
                    bootbox.alert(response['msg']);
                }
                
            },
            complete: function () {
                $("#loading").modal('hide');
            }
        });

    }

    function getKelompokRuang() {
		$.ajax({
			url: "<?php echo site_url('master/mst_kelompok_ruang/loadKelompokRuangSearch') ?>",
			type: 'post',
			error: function (xhr, ajaxOptions, thrownError) {
				bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
			},
			beforeSend: function () {
				$("#KelompokRuang").empty();
			},
			success: function (response) {
				$("#KelompokRuang").append(response);
			},
			complete: function () {
			}
		});
	}

    function getRuangRawat(kode_unit) {
		$.ajax({
			url: "<?php echo site_url('master/mst_kelompok_ruang/loadRuangRawat') ?>",
			type: 'post',
			data: {
				key: kode_unit,
				type: ''
			},
			beforeSend: function () {
				$("#ruangRawat").empty();
			},
			success: function (respon) {
				$("#ruangRawat").html(respon);
			}
		});
	}

   
    //end func fiture cari ruang
    
    function toModalKelRuang(){
        //clear select2 ruang
      
        $('#thisForm')[0].reset(); // reset form on modals
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string
        $('#modal_form_ruangan').modal('show'); // show bootstrap modal
    }

    function editBtnKelRuang(id){
        if(id==''||id==null) {
            alert('Pilih dahulu data yang akan diubah');
        } else {
            toModalKelRuang();

            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_kelompok_ruang/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                beforeSend: function() {
                    clearForm('thisForm');
                    enableForm('formDetKelompokRuang');
                },
                success: function (str){
                    $('#inputKode').val(id);
                    $('#inputNama').val(str['nama']);
                    
                    // isaktif
                    $('#isAktifValue').val(str['isaktif']);
                    if(str.isaktif == 1) {
                        $('#isAktif').prop('checked', true);
                    }
                    else {
                        $('#isAktif').prop('checked', false);
                    }
                    
                    $('#btn-submit, #btn-reset, #btn-batal').prop('disabled', false);
                    $('#btn-reset').prop('disabled', true);
                    $('#inputKode').prop('readonly',true);
                    enableForm('thisForm');
                    
                    // set aksi
                    $('#aksi').val('update');
                }
            });
        }
    }

    function hapusBtnKelRuang(id){
        if(id==''||id==null) {
            alert('Pilih dahulu data yang akan dihapus');
        } else {
            if(confirm('anda yakin ingin menghapus data ini?')) {
                $.ajax
                ({
                    type: 'post',
                    data: {id: id},
                    url: "<?php echo site_url('master/mst_kelompok_ruang/del'); ?>",
                    beforeSend: function() {
                        $('#loading').modal('show'); 
                    },
                    success: function()
                    {
                        getKelompokRuang();
                        reload_tabl_kelruang();
                        $('#loading').modal('hide'); 
                        toastr.success("data berhasil dihapus");
                        $('#divTabelRuang').attr("style","display:none");
                    },
                    complete: function(xhr) {
                        $('#loading').modal('hide'); 
                    }
                });
            }
        }
    }

    function save_ruangan(){
        $('#btn-submit').text('saving...'); //change button text
        $('#btn-submit').attr('disabled',true); //set button disable 

        // ajax adding data to database
        $.ajax({
            url : "<?php echo site_url('master/mst_kelompok_ruang/ajax_save_kelRuang')?>",
            type: "POST",
            data: $('#thisForm').serialize(),
            dataType: "JSON",
            success: function(data)
            {   
                if(data.status) //if success close modal and reload ajax table
                {
                    if(data.status_creat==3){
                        alert('Kode ruangan Sudah dipakai');
                        toastr.warning("Kode ruangan Sudah dipakai");
                        $('#btn-submit').attr('disabled',false);
                         
                    }else{
                        reload_tabl_kelruang();
                        getKelompokRuang();
                        clearForm('thisForm');
                        disableForm('thisForm');
                        // location.reload();
                        $('#btn-submit, #btn-reset, #btn-batal').prop('disabled', true);
                        // alert('data berhasil di simpan');
                        $('#modal_form_ruangan').modal('hide');

                        toastr.success("Data berhasil disimpan");
                        $('#divTabelRuang').attr("style","display:none");
                    }
                }
                else
                {
                    for (var i = 0; i < data.inputerror.length; i++) 
                    {
                        $('[name="'+data.inputerror[i]+'"]').parent().parent().addClass('has-error'); //select parent twice to select div form-group class and add has-error class
                        $('[name="'+data.inputerror[i]+'"]').next().text(data.error_string[i]); //select span help-block class set text error string
                    }
                    $('#btn-submit').attr('disabled',false);
                }
                $('#btn-submit').text('save'); //change button text
            },
            error: function (jqXHR, textStatus, errorThrown)
            {
                // console.log(jqXHR, textStatus, errorThrown);
                toastr.error("Error adding, kode kamar sudah terpakai");
                // alert('Error adding, kode kamar sudah terpakai');
                $('#btn-submit').text('save'); //change button text
                $('#btn-submit').attr('disabled',false); //set button enable 
            }
        });
    }

    function reload_tabl_kelruang(){
        // table.ajax.reload(null,false);
        // table.clear().draw();
        load_dataFilterRuang();
    }

    // window.onload = disableForm('thisForm');
</script>
<!-- js ruangan end -->

<!-- Fungsion js support -->
<script type="text/javascript">
    function disableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        var textareas = group.getElementsByTagName("textarea");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = true;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = true;
        }
        for (var i = 0; i < textareas.length; i++) {
            textareas[i].disabled = true;
        }
        
    }

    function enableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        var textareas = group.getElementsByTagName("textarea");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = false;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = false;
        }
        for (var i = 0; i < textareas.length; i++) {
            textareas[i].disabled = false;
        }
    }
        
    function clearForm(id) {
        removeError();
        $("input:radio").removeAttr("checked");
        var group = document.getElementById(id);
		for (var i = 0; i < group.elements.length; i++){
           if ('submit' != group.elements[i].type && 'reset' != group.elements[i].type && 'radio' != group.elements[i].type){
               group.elements[i].checked = false;
               group.elements[i].value = '';
               group.elements[i].selectedIndex = 0;
           }
       }
    }
</script>
<!-- End Fungsion js support -->
<!-- ================================================ -->

<!-- Bootstrap modal Kamar -->
<div class="modal fade modal-xl" role="dialog" id="modal_form_kamar" role="dialog">
    <div class="modal-dialog"  role="document">
        <div class="modal-content">
            <div class="modal-header">
                <!--<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>-->
                <h3>Master Detail Kelompok Ruang Form</h3>
                <input type="hidden" id="inKodeKelRuangHidden" nama="inKodeKelRuangHidden">
                <input type="hidden" id="inAktifKelRuangHidden" nama="inAktifKelRuangHidden">
            </div>
            <div class="modal-body form">
                <form action="#"  class="well form-horizontal" name="formDetKelompokRuang" method="post" id="formDetKelompokRuang" enctype="multipart/form-data">
                    <div class="row-fluid">
                        <div class="span6">
                            <div class="control-group">
                                <label class="control-label" for="inputKode">Kode</label>
                                <div class="controls">
                                    <input type="hidden" id="aksiKamar" name="aksiKamar" disabled>
                                    <input type="text" id="inputKodeKamar" name="kodeKamar" placeholder="" disabled required style="width:187px;">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="inputKelompokRuang">Kelompok Ruang</label>
                                <div class="controls">
                                    <td><select name="inputKelompokRuang" id="inputKelompokRuang"></select></td>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="inputRuangRawat">Ruang Rawat</label>
                                <div class="controls">
                                     <td><select name="inputRuangRawat" id="inputRuangRawat"></select></td>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="isAktifDet">Aktif</label>
                                <div class="controls" id="pakker">
                                    <input type="checkbox" value="1" name="isAktifDet" id="isAktifDet" disabled>
                                    <input type="hidden" name="isAktifDetValue" id="isAktifDetValue" disabled>
                                </div>
                            </div>
                            
                        </div>  
                        <div class="span6">
                            <div class="control-group">
                                <label class="control-label" for="isLayananAsingDet">Layanan Asing</label>
                                <div class="controls" id="pakker">
                                    <input type="checkbox" value="1" name="isLayananAsingDet" id="isLayananAsingDet" disabled>
                                    <input type="hidden" name="isLayananAsingDetValue" id="isLayananAsingDetValue" disabled>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="isLayananLokalDet">Layanan Lokal</label>
                                <div class="controls" id="pakker">
                                    <input type="checkbox" value="1" name="isLayananLokalDet" id="isLayananLokalDet" disabled>
                                    <input type="hidden" name="isLayananLokalDetValue" id="isLayananLokalDetValue" disabled>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="isLayananAnakDet">Layanan Anak</label>
                                <div class="controls" id="pakker">
                                    <input type="checkbox" value="1" name="isLayananAnakDet" id="isLayananAnakDet" disabled>
                                    <input type="hidden" name="isLayananAnakDetValue" id="isLayananAnakDetValue" disabled>
                                </div>
                            </div>
                         </div>   
                    </div>
                    <br>
                    <div class="row-fluid">
                        <div class="offset5">
                            <button type="submit"  id="btn-submit-kamar" class="btn btn-success" disabled>Simpan</button>
                            <!-- <button type="button"  id="btn-submit-kamar"   onclick="save_kamar()" class="btn btn-success" disabled>Simpan</button> -->
                            <button type="reset" class="btn" id="btn-reset-kamar"  disabled>Reset</button>
                            <button type="button" class="btn btn-danger" id="btn-batal-kamar" disabled>Batal</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <!--<button type="button" class="btn btn-danger" id="btn-batal-kamar" data-dismiss="modal">Cancel</button>-->
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


<!-- // js kamar rawat start -->
<script type="text/javascript">

    window.onload = disableForm('formDetKelompokRuang');
    var save_method_kamar; //for save method string
    //var tableKamarRawat;
    

    $(document).ready(function() {
        showDropdownKelompokRuang();
        showDropdownRuangRawat();

        $('#inputKelompokRuang').select2({ width: $('#inputKelompokRuang').width() + 5});
        $('#inputRuangRawat').select2({ width: $('#inputRuangRawat').width() + 5});
		document.getElementById("isLayananAsingDetValue").value = "0";
		document.getElementById("isLayananLokalDetValue").value = "0";
		document.getElementById("isLayananAnakDetValue").value = "0";
        
        $(document).on("click", "button#btn-tambah-kamar", function() {
            
            var inKodeKelRu = document.getElementById("inKodeKelRuangHidden").value;
            var inAktifKelRu = document.getElementById("inAktifKelRuangHidden").value;
            inAktifKelRu=inAktifKelRu.replace( /(<([^>]+)>)/ig, '');

            if(inKodeKelRu=='') {
                alert('Silahkan pilih kelompok ruang terlebih dulu');
            }else if (inAktifKelRu=='Nonaktif'){
                 alert('Kelompok ruang yang dipilih tidak aktif');
            }else{

                toModalDetKelRuang();
                
                // remove disabled properties
                clearForm('formDetKelompokRuang');
                enableForm('formDetKelompokRuang');    
                $("#inputKelompokRuang").select2("val", inKodeKelRu);
                //$('#inputKelompokRuang').change();
                //$("#inputKelompokRuang").val(inKodeKelRu).trigger('change');
               
                $.ajax({
                    type: "post",
                    url: "<?php echo site_url('master/mst_kelompok_ruang/get_newCode_detKelRuang'); ?>",
                    dataType: 'json',
                    beforeSend: function() {

                    },
                    success: function(str) {
                        $('#inputKodeKamar').val(str['newCodeDetKelRuang']);  
                    },
                    error: function (jqXHR, textStatus, errorThrown)
                    {
                        toastr.error("Error get data from ajax");
                        // alert('Error get data from ajax');
                    }  
                });  

                $('#inputKodeKamar').prop('readonly',true);
                $("#btn-submit-kamar").prop('disabled', false);
                $("#btn-reset-kamar").prop('disabled', false);
                $("#btn-batal-kamar").prop('disabled', false);
                // set aksi
                save_method_kamar='add';
                $('#aksiKamar').val('create');

            }
            
        });

        $(document).on("click", "button#btn-batal-kamar", function() {
            default_form_kamar();
            clearForm('formDetKelompokRuang');
            disableForm('formDetKelompokRuang');
            $("#btn-submit-kamar").prop('disabled', true);
            $("#btn-reset-kamar").prop('disabled', true);
            $("#btn-batal-kamar").prop('disabled', true);

            $('#modal_form_kamar').modal('hide');
            showDropdownKelompokRuang();
            showDropdownRuangRawat();


        });

        $('#tableKamarRawat tbody').on('click', 'tr', function () {
            $('#divTabelKelas').attr("style","display:block");

            var otable = $('#tableKamarRawat').DataTable();
            otable.rows({ page: 'current' }).every(function(rowIdx, tableLoop, rowLoop) {
                $('#tableKamarRawat tbody tr').css('background', '#FFFFFF');
            });
            $(this).css('background', '#ccffcc');

            var id = tableKamarRawat.row(this).data();
            dataTabelKelas(id[0]);
            $('#inKodeDetKelRuangHidden').val(id[0]);    
            $('#inAktifDetKelRuangHidden').val(id[5]);    
        });

        //cek aktif
        const cbAktifDet = document.querySelector('#isAktifDet');
        cbAktifDet.onclick = () => {
            const result = $("#isAktifDet").is(':checked');
            if(result == true){
                document.getElementById("isAktifDetValue").value = "1";
            }else{
                document.getElementById("isAktifDetValue").value = "0";
            }
        };

        const cbLayanAsing = document.querySelector('#isLayananAsingDet');
        cbLayanAsing.onclick = () => {
            const result = $("#isLayananAsingDet").is(':checked');
            if(result == true){
                document.getElementById("isLayananAsingDetValue").value = "1";
            }else{
                document.getElementById("isLayananAsingDetValue").value = "0";
            }
        };

        const cbLayanLokal = document.querySelector('#isLayananLokalDet');
        cbLayanLokal.onclick = () => {
            const result = $("#isLayananLokalDet").is(':checked');
            if(result == true){
                document.getElementById("isLayananLokalDetValue").value = "1";
            }else{
                document.getElementById("isLayananLokalDetValue").value = "0";
            }
        };

        const cbLayanAnak = document.querySelector('#isLayananAnakDet');
        cbLayanAnak.onclick = () => {
            const result = $("#isLayananAnakDet").is(':checked');
            if(result == true){
                document.getElementById("isLayananAnakDetValue").value = "1";
            }else{
                document.getElementById("isLayananAnakDetValue").value = "0";
            }
        };


        $('#formDetKelompokRuang').submit(function(e){

                $('#loading').modal('show'); 
                $('#btn-submit-kamar').text('saving...'); //change button text
                $('#btn-submit-kamar').attr('disabled',true); //set button disable 
                
            // return new Promise(function(resolve, reject) {
             // ajax adding data to database
                //alert($("#inputKelompokRuang").val());
                e.preventDefault(); 
                $.ajax({
                    url:"<?php echo site_url('master/mst_kelompok_ruang/ajax_save_detKelRuang')?>",
                    type:"post",
                    data:new FormData(this),
                    dataType: "JSON",
                    processData:false,
                    contentType:false,
                    cache:false,
                    async:false,
                    beforeSend: function() {
                        $('#loading').modal('show'); 
                    },
                    
                    success: function(data)
                    {   
                        // console.log(data.status);
                        $('#loading').modal('hide');
                        if(data.status) //if success close modal and reload ajax table
                        {   
                            if(data.status_creat==3){
                                alert('Kode kamar Sudah dipakai');
                                toastr.warning("Kode kamar Sudah dipakai");
                                $('#btn-submit-kamar').attr('disabled',false);
                                
                            }else{
                                //reload_table_detkelruang();
								load_dataFilterRuang();
                                clearForm('formDetKelompokRuang');
                                // location.reload();
                                // alert('data berhasil di simpan');
                                toastr.success("File berhasil disimpan");

                                $('#btn-submit-kamar, #btn-reset-kamar, #btn-batal-kamar').prop('disabled', true);
                                $('#modal_form_kamar').modal('hide');
                                toastr.success("data berhasil disimpan");
                                $('#divTabelKelas').attr("style","display:none");
                            }
                        }else{
                            for (var i = 0; i < data.inputerror.length; i++) 
                            {
                                $('[name="'+data.inputerror[i]+'"]').parent().parent().addClass('has-error'); //select parent twice to select div form-group class and add has-error class
                                $('[name="'+data.inputerror[i]+'"]').next().text(data.error_string[i]); //select span help-block class set text error string
                            }
                        }
                        $('#btn-submit-kamar').text('save'); //change button text                
                    },
                    complete: function(xhr) {
                        $('#loading').modal('hide'); 
                    },
                    error: function (jqXHR, textStatus, errorThrown)
                    {
                        // console.log(jqXHR, textStatus, errorThrown);
                        toastr.error("Error adding / update data");
                        // alert('Error adding / update data');
                        $('#loading').modal('hide');
                        $('#btn-submit-kamar').text('save'); //change button text
                        $('#btn-submit-kamar').attr('disabled',false); //set button enable 
                    }
                });
        });
       
    });

    function showDropdownKelompokRuang(){
        $.ajax({
            url: "<?php echo site_url('master/mst_kelompok_ruang/loadKelompokRuang') ?>",
            type: 'post',
            error: function (xhr, ajaxOptions, thrownError) {
                bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
            },
            beforeSend: function () {
                $("#inputKelompokRuang").empty();
                $("#loading").modal('show');
            },
            success: function (response) {
                $("#inputKelompokRuang").append(response);
            },
            complete: function () {
                $("#loading").modal('hide');
            }
        });
    }

    function showDropdownRuangRawat(){
        $.ajax({
            url: "<?php echo site_url('master/mst_kelompok_ruang/loadRuangRawatPopUp') ?>",
            type: 'post',
            error: function (xhr, ajaxOptions, thrownError) {
                bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
            },
            beforeSend: function () {
                $("#inputRuangRawat").empty();
                $("#loading").modal('show');
            },
            success: function (response) {
                $("#inputRuangRawat").append(response);
            },
            complete: function () {
                $("#loading").modal('hide');
            }
        });
    }
    

    
    function toModalDetKelRuang(){
        
        $('#formDetKelompokRuang')[0].reset(); // reset form on modals
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string
        $('#modal_form_kamar').modal('show'); // show bootstrap modal
        
        $('#inputKelompokRuang').val(null).trigger('change');
        $('#inputRuangRawat').val(null).trigger('change');
    }


    function editBtnDetKelRuang(id){
        if(id==''||id==null) {
            alert('Pilih dahulu data yang akan diubah');
        } else {
            toModalDetKelRuang();
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_kelompok_ruang/get_form_values_detKelRuang'); ?>",
                data: {id : id},
                dataType: 'json',
                beforeSend: function() {
                    clearForm('formDetKelompokRuang');
                },
                success: function(str) {
                    default_form_kamar();

                    $('#inputKodeKamar').val(id);
                    
                    $("#inputKelompokRuang").select2("val", str['namaKel']);
                    //$("#inputKelompokRuang").val(str['namaKel']).trigger('change');
                    $("#inputKelompokRuang option:selected").prop('disabled', false);
                    $("#inputRuangRawat").select2("val", str['namaRuang']);
                    $("#inputRuangRawat option:selected").prop('disabled', false);
                    //$("#inputRuangRawat").val(str['namaRuang']).trigger('change');
                    
                    $('#isAktifDetValue').val(str['isAktif']);
                    if (parseInt(str.isAktif) === 1) {
                        $('#isAktifDet').prop('checked', true);
                    }

                    $('#isLayananAsingDetValue').val(str['layanAsing']);
                    if (parseInt(str.layanAsing) === 1) {
                        $('#isLayananAsingDet').prop('checked', true);
                    }

                    $('#isLayananLokalDetValue').val(str['layanLokal']);
                    if (parseInt(str.layanLokal) === 1) {
                        $('#isLayananLokalDet').prop('checked', true);
                    }

                    $('#isLayananAnakDetValue').val(str['layanAnak']);
                    if (parseInt(str.layanAnak) === 1) {
                        $('#isLayananAnakDet').prop('checked', true);
                    }

                    // $('#btn-ubah-kamar, #btn-hapus-kamar').prop('disabled', false);
                    $('#btn-submit-kamar, #btn-reset-kamar, #btn-batal-kamar').prop('disabled', false);
                    $('#btn-reset-kamar').prop('disabled', true);
                    $('#inputKodeKamar').prop('readonly',true);
                    enableForm('formDetKelompokRuang');

                    // set aksi
                    $('#aksiKamar').val('update');
                    
                },
                error: function (jqXHR, textStatus, errorThrown)
                {
                    toastr.error("Error get data from ajax");
                    // alert('Error get data from ajax');
                }
            });

        }
    }

    function hapusBtnDetKelRuang(id){
        if(id==''||id==null) {
            alert('Pilih dahulu data yang akan dihapus');
        } else {
            if(confirm('anda yakin ingin menghapus data ini?')) {
                $.ajax
                ({
                    type: 'post',
                    data: {id: id},
                    dataType: 'json',
                    url: "<?php echo site_url('master/mst_kelompok_ruang/del_detKelRuang'); ?>",
                    beforeSend: function() {
                        $('#loading').modal('show'); 
                        //alert(id);
                    },
                    success: function(data)
                    {
                        if(data.status.status ==1 || data.status == 1){
                             // alert('data berhasil dihapus');
                            load_dataFilterRuang();
                            default_form_kamar();
                            clearForm('formDetKelompokRuang');
                            toastr.success("Data berhasil di hapus");
                            $('#divTabelKelas').attr("style","display:none");
                        }else{
                            alert(data.status.exc+"\n"+data.status.msg);
                        }
                        $('#loading').modal('hide'); 
                    },
                    complete: function(xhr) {
                        $('#loading').modal('hide'); 
                    },
                    error: function (jqXHR, textStatus, errorThrown)
                    {
                        $('#loading').modal('hide');
                        // console.log(jqXHR, textStatus, errorThrown)
                        toastr.error("Error get data from ajax");
                        alert('Error get data from ajax');
                    }
                });
            }
        }
    }

    function save_kamar2(){
        $('#loading').modal('show'); 
    }

    function save_kamar()
    {
        $('#btn-submit-kamar').text('saving...'); //change button text
        $('#btn-submit-kamar').attr('disabled',true); //set button disable 
  
        // ajax adding data to database
        $.ajax({
            url : "<?php echo site_url('master/mst_ruang/ajax_save_detKelRuang')?>",
            type: "POST",
            data: $('#formDetKelompokRuang').serialize(),
            dataType: "JSON",
            success: function(data)
            {   
                if(data.status) //if success close modal and reload ajax table
                {   
                    if(data.status_creat==3){
                        alert('Kode kamar Sudah dipakai');
                        toastr.warning("Kode kamar Sudah dipakai");
                        $('#btn-submit-kamar').attr('disabled',false);
                         
                    }else{
                        reload_table_detkelruang();
                        clearForm('formDetKelompokRuang');
                        // alert('data berhasil di simpan');
                        toastr.success("Data berhasil di simpan");
                        $('#btn-submit-kamar, #btn-reset-kamar, #btn-batal-kamar').prop('disabled', true);
                        $('#modal_form_kamar').modal('hide');
                        //showDropdownKamarRawatBedJS();
                        $('#divTabelKelas').attr("style","display:none");
                    }
                }
                else
                {
                    for (var i = 0; i < data.inputerror.length; i++) 
                    {
                        $('[name="'+data.inputerror[i]+'"]').parent().parent().addClass('has-error'); //select parent twice to select div form-group class and add has-error class
                        $('[name="'+data.inputerror[i]+'"]').next().text(data.error_string[i]); //select span help-block class set text error string
                    }
                }
                $('#btn-submit-kamar').text('save'); //change button text                
            },
            error: function (jqXHR, textStatus, errorThrown)
            {
                // console.log(jqXHR, textStatus, errorThrown);
                toastr.error("Error adding / update data");
                // alert('Error adding / update data');
                $('#btn-submit-kamar').text('save'); //change button text
                $('#btn-submit-kamar').attr('disabled',false); //set button enable 
            }
        });
    }

    function dataTabelAjaxKmar(id){

        $.ajax({
            url: "<?php echo site_url('master/mst_kelompok_ruang/ajax_list_detKelRuang_click') ?>",
            type: 'post',
            data: {id : id},
            dataType: 'json',
            beforeSend: function () {
                $("#loading").modal('show');
                tableKamarRawat.clear().draw();
            },
            success: function (response) {
                //alert('sukses');
                tableKamarRawat.rows.add(response.data).draw();
                if (response['msg']) {
                    bootbox.alert(response['msg']);
                }
                
            },
            complete: function () {
                $("#loading").modal('hide');
            }
        });
    }

    function disable_form(id, exclude_id) {
        if (id) {
            if (exclude_id !== undefined) {
                exclude_id = '[id=' + exclude_id + ']';
            } else {
                exclude_id = '';
            }
            $('input,select,textarea,button', '#' + id).not(exclude_id).each(function(i) {
                $(this).prop('disabled', true);
            });
        }
    }

    function reload_table_detkelruang(){
        //tableKamarRawat.ajax.reload(null,false);
        load_dataFilterRuang();
    }

    function disable_form(id, exclude_id) {
        if (id) {
            if (exclude_id !== undefined) {
                exclude_id = '[id=' + exclude_id + ']';
            } else {
                exclude_id = '';
            }
            $('input,select,textarea,button', '#' + id).not(exclude_id).each(function(i) {
                $(this).prop('disabled', true);
            });
        }
    }

    function enable_form(id, exclude_id) {
        if (id) {
            if (exclude_id !== undefined) {
                exclude_id = '[id=' + exclude_id + ']';
            } else {
                exclude_id = '';
            }
            $('input,select,textarea,button', '#' + id).not(exclude_id).each(function(i) {
                $(this).prop('disabled', false);
            });
        }
    }

    function default_form_kamar(){
        clearForm('formDetKelompokRuang');
        disableForm('formDetKelompokRuang');
        $("#btn-submit-kamar").prop('disabled', true);
        $("#btn-reset-kamar").prop('disabled', true);
        $("#btn-batal-kamar").prop('disabled', true);
    }
</script>


<!-- Bootstrap modal bed -->
<div class="modal fade modal-xl" role="dialog" id="modal_form_bed" role="dialog">
    <div class="modal-dialog"  role="document">
        <div class="modal-content">
            <div class="modal-header">
                <!--<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>-->
                <h3>Master Kelas Ruang Form</h3>
                <input type="hidden" id="inKodeDetKelRuangHidden" nama="inKodeDetKelRuangHidden">
                <input type="hidden" id="inAktifDetKelRuangHidden" nama="inAktifDetKelRuangHidden">
            </div>
            <div class="modal-body form">
                <form action="#"  class="well form-horizontal" name="formKelas" method="post" id="formKelas">
                    <div class="row-fluid">
                        <div class="control-group">
                            <label class="control-label" for="inputKodeKelas">Kode</label>
                            <div class="controls">
                                <input type="hidden" id="aksiBed" name="aksiBed" disabled>
                                <input type="text" id="inputKodeKelas" name="inputKodeKelas" placeholder="" disabled required>
                                <i class="icon-asterisk"></i>
                                <span class="help-block"></span>                             
                            </div>
                        </div>
                        <div class="control-group">
                            <label class="control-label" for="inputDetKelompokRuang">Detail Kelompok Ruang</label>
                            <div class="controls">
                                <td><select name="inputDetKelompokRuang" id="inputDetKelompokRuang"></select></td>
                            </div>
                        </div>
                        <div class="control-group">
                            <label class="control-label" for="inputKelas">Kelas</label>
                            <div class="controls">
                                <td><select name="inputKelas" id="inputKelas"></select></td>
                            </div>
                        </div>
                        <div class="control-group">
                            <label class="control-label" for="isAktif">Aktif</label>
                            <div class="controls">
                                <input type="hidden" name="isAktifKelasValue" id="inputisAktifKelasValue" disabled>
                                <input type="checkbox" name="isAktifKelas" id="inputisAktifKelas" disabled>
                            </div>
                        </div>

                    </div>
                    <div class="row-fluid">
                        <div class="control-group">
                        <br>
                            <div class="controls">
                                <button type="button" class="btn btn-success" id="btn-submit-bed" onclick="save_kelas()" disabled>Simpan</button>
                                <button type="reset" class="btn" id="btn-reset-kelas" disabled>Reset</button>
                                <button type="reset" class="btn btn-danger" id="btn-batal-kelas" disabled>Batal</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <!--<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>-->
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


<script type="text/javascript">
    
    function dataTabelKelas(id){
        tableRuangKelas = $('#tableRuangKelas').DataTable({ 
            "destroy": true,
            "processing": true,
            "serverSide": true,
            "searching": true,
            "order": [], 

            "ajax": {
                "url": "<?php echo site_url('master/mst_kelompok_ruang/ajax_list_kelas')?>",
                "data": {id : id},
                "type": "POST"
            },

            "columnDefs": [
            { 
                "targets": [ -1 ],
                "orderable": false,
            },
            ],
        });
    }

    function reload_table_kelas(){
        tableRuangKelas.ajax.reload(null,false);
        showDropdownDetKelompokRuang();
        showDropdownKelas();
    }

    window.onload = disableForm('formKelas');
    var save_method_bed; //for save method string
    var tableRuangKelas;

    $(document).ready(function() {
        showDropdownDetKelompokRuang();
        showDropdownKelas();

        $('#inputDetKelompokRuang').select2({ width: $('#inputDetKelompokRuang').width() + 5});
        $('#inputKelas').select2({ width: $('#inputKelas').width() + 5});

        $(document).on("click", "button#btn-tambah-kelas", function() {
            var inKodeDetKelRu = document.getElementById("inKodeDetKelRuangHidden").value;
            var inAktifDetKelRu = document.getElementById("inAktifDetKelRuangHidden").value;
            inAktifDetKelRu=inAktifDetKelRu.replace( /(<([^>]+)>)/ig, '');

            if(inKodeDetKelRu=='') {
                alert('Silahkan pilih detail kelompok ruang terlebih dulu');
            }else if (inAktifDetKelRu=='Nonaktif'){
                alert('Detail kelompok ruang yang dipilih tidak aktif');
            }else{
                
                toModalKelas();
                // remove disabled properties
                clearForm('formKelas');
                enableForm('formKelas');
                $("#inputDetKelompokRuang").select2("val", inKodeDetKelRu);
                $.ajax({
                    type: "post",
                    url: "<?php echo site_url('master/mst_kelompok_ruang/get_newCode_kelas'); ?>",
                    dataType: 'json',
                    beforeSend: function() {

                    },
                    success: function(str) {

                        $('#inputKodeKelas').val(str['newCodeKelas']);  
                    },
                    error: function (jqXHR, textStatus, errorThrown)
                    {
                        toastr.error("Error get data from ajax");
                        // alert('Error get data from ajax');
                    }  
                });  

                $('#inputKodeKelas').prop('readonly',true);
                $("#btn-submit-bed").prop('disabled', false);
                $("#btn-reset-kelas").prop('disabled', false);
                $("#btn-batal-kelas").prop('disabled', false);

                 // set aksi
                save_method_bed='add';
                $('#aksiBed').val('create');
            }
            
        });


        $(document).on("click", "button#btn-batal-kelas", function() {
            // default_form_kamar();
            clearForm('formKelas');
            disableForm('formKelas');
            $("#btn-submit-bed").prop('disabled', true);
            $("#btn-reset-kelas").prop('disabled', true);
            $("#btn-batal-kelas").prop('disabled', true);

            $('#modal_form_bed').modal('hide');
            showDropdownDetKelompokRuang();
            showDropdownKelas();
        });

        $(document).on("click", "button#btn-reset-kelas", function() {
            clearForm('formKelas');
        });

        //cek aktif
        const cb = document.querySelector('#inputisAktifKelas');
        cb.onclick = () => {
            const result = $("#inputisAktifKelas").is(':checked');
            if(result == true){
                document.getElementById("inputisAktifKelasValue").value = "1";
            }else{
                document.getElementById("inputisAktifKelasValue").value = "0";
            }
        };



    // end redyFunction
    });

    function showDropdownDetKelompokRuang(){
        $.ajax({
            url: "<?php echo site_url('master/mst_kelompok_ruang/loadDetKelompokRuang') ?>",
            type: 'post',
            error: function (xhr, ajaxOptions, thrownError) {
                bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
            },
            beforeSend: function () {
                $("#inputDetKelompokRuang").empty();
            },
            success: function (response) {
                $("#inputDetKelompokRuang").append(response);
            },
            complete: function () {
            }
        });
    }

    function showDropdownKelas(){
        $.ajax({
            url: "<?php echo site_url('master/mst_kelompok_ruang/loadKelas') ?>",
            type: 'post',
            error: function (xhr, ajaxOptions, thrownError) {
                bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
            },
            beforeSend: function () {
                $("#inputKelas").empty();
            },
            success: function (response) {
                $("#inputKelas").append(response);
            },
            complete: function () {
            }
        });
    }

    function editBtnKelas(id){
        
        toModalKelas();
        $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_kelompok_ruang/get_form_values_kelas'); ?>",
                data: {id : id},
                dataType: 'json',
                beforeSend: function() {
                    clearForm('formKelas');
                },
                success: function(str) {
                    // default_form_kamar();
                    $('#inputKodeKelas').val(id);
                    $("#inputDetKelompokRuang").select2("val", str['kodeDetKelru']);
                    //$("#inputDetKelompokRuang").val(str['kodeDetKelru']).trigger('change');
                    $("#inputDetKelompokRuang option:selected").prop('disabled', false);
                    //$("#inputKelas").val(str['kodeKelas']).trigger('change');
                    $("#inputKelas").select2("val", str['kodeKelas']);
                    $("#inputKelas option:selected").prop('disabled', false);
                    $('#inputisAktifKelasValue').val(str['isAktif']);
                    if (parseInt(str.isAktif) === 1) {
                        $('#inputisAktifKelas').prop('checked', true);
                    }
                    
                    $('#btn-submit-bed,#btn-batal-kelas').prop('disabled', false);
                    $('#btn-reset-kelas').prop('disabled', true);
			        $('#inputKodeKelas').prop('readonly',true);
                    enableForm('formKelas');
                },
                error: function (jqXHR, textStatus, errorThrown)
                {
                    // alert('Error get data from ajax');
                    toastr.error("Error get data from ajax");
                }
            });
        

    }

    function hapusBtnKelas(id){
        if(confirm('anda yakin ingin menghapus data ini?')) {
            $.ajax
            ({
                type: 'post',
                data: {id: id},
                url: "<?php echo site_url('master/mst_kelompok_ruang/del_kelas'); ?>",
                beforeSend: function() {
                    $('#loading').modal('show'); 
                },
                success: function(data)
                {
                    // alert('data berhasil dihapus');
                    toastr.success("data berhasil dihapus");
                    disableForm('formKelas')
                    clearForm('formKelas');
                    reload_table_kelas();
                },
                complete: function(xhr) {
                    $('#loading').modal('hide'); 
                },
                error: function (jqXHR, textStatus, errorThrown)
                {
                    toastr.error("Error delete data");
                    // alert('Error delete data');
                }
            });
        }

    }
    
    function toModalKelas(){
        //$('#inputKamarRawatBed').val(null).trigger('change');
        $('#inputKelas').val(null).trigger('change');
        $('#inputDetKelompokRuang').val(null).trigger('change');

        $('#formKelas')[0].reset(); // reset form on modals
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string
        $('#modal_form_bed').modal('show'); // show bootstrap modal
        
    }

    function save_kelas()
    {
        $('#btn-submit-bed').text('saving...'); //change button text
        $('#btn-submit-bed').attr('disabled',true); //set button disable 
        //alert($('#formKelas').serialize());
        // ajax adding data to database
        $.ajax({
            url : "<?php echo site_url('master/mst_kelompok_ruang/ajax_save_kelas')?>",
            type: "POST",
            data: $('#formKelas').serialize(),
            dataType: "JSON",
            success: function(data)
            {   
                if(data.status) //if success close modal and reload ajax table
                {
                    if(data.status_creat==3){
                        toastr.warning("Kode Bed Sudah dipakai"+data.status_creat);
                        alert('Kode Bed Sudah dipakai'+data.status_creat);
                        $('#btn-submit-bed').attr('disabled',false);
                         
                    }else{
                        reload_table_kelas();
                        clearForm('formKelas');
                        disableForm('formKelas');
                        $('#btn-submit-bed, #btn-reset-kelas, #btn-batal-kelas').prop('disabled', true);
                        // alert('data berhasil di simpan');
                        toastr.success("data berhasil simpan");

                        $('#modal_form_bed').modal('hide');
                    }
                }
                else
                {
                    for (var i = 0; i < data.inputerror.length; i++) 
                    {
                        $('[name="'+data.inputerror[i]+'"]').parent().parent().addClass('has-error'); //select parent twice to select div form-group class and add has-error class
                        $('[name="'+data.inputerror[i]+'"]').next().next().text(data.error_string[i]); //select span help-block class set text error string
                    }
                    $('#btn-submit-bed').attr('disabled',false);
                }
                $('#btn-submit-bed').text('save'); //change button text
                // $('#loading').hide();
                
            },
            error: function (jqXHR, textStatus, errorThrown)
            {
                // console.log(jqXHR, textStatus, errorThrown);
                // alert('Error adding, kode kamar sudah terpakai');
                toastr.error("Error adding, kode kamar sudah terpakai");
                $('#btn-submit-bed').text('save'); //change button text
                $('#btn-submit-bed').attr('disabled',false); //set button enable 
                // $('#loading').hide();
            }
        });
    }
    function removeError(){
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string
    }

</script>