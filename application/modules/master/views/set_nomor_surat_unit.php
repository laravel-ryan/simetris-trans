<h4>Setting Nomor Surat Unit</h4>
<?php
/**
 * View Set Nomor Surat Unit
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 14-01-2021  Devita S         Initial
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
.inputPadding{
    padding-left: 20px;
    padding-bottom: 5px;
    

}
.input-append .add-on, .input-prepend .add-on{
    margin-top: 0px;
    text-align:left;
}
.input-append, .input-prepend{
    margin-bottom: 2px;
}

</style>
<br>
<form class="well form-horizontal" method="post" id="formSearch" name="formSearch">
    <legend><h5>FILTER PENCARIAN</h5></legend>
    <div class="row-fluid">
        <div class="span6">    

             <table>
                            
                <tr>
                    <td><label for="cekUnitInstalasi"><input type="checkbox" id="checkboxUnitInstalasi" onclick="cekUnitInstalasiAction()" /> Unit Instalasi</label></td>
                    <td class="inputPadding"> <select name="cekUnitInstalasi" id="cekUnitInstalasi" >
                        <?php
                        echo '<option value="">...</option>';
                        foreach ($list_unitinstalasi->result() as $row) {
                            echo '<option value="'.$row->MINS_KODE.'">'.$row->MINS_KODE.' - '.$row->MINS_NAMA.'</option>';
                        }
                        ?>
                    </select></td>
                </tr>
                <tr>
                    <td><label for="cekSatuanKerja"><input type="checkbox" id="checkboxSatuanKerja" onclick="cekSatuanKerjaAction()"/> Satuan Kerja</label></td>
                    <td class="inputPadding"><select name="cekSatuanKerja" id="cekSatuanKerja" >
                        <?php
                        echo '<option value="">...</option>';
                        foreach ($list_satuankerja->result() as $row) {
                            echo '<option value="'.$row->MSU_KODE.'">'.$row->MSU_KODE.' - '.$row->MSU_NAMA.'</option>';
                        }
                        ?>
                    </select></td>
                </tr>
                <tr>
                    <td><label for="cekKategoriSurat"><input type="checkbox" id="checkboxKategoriSurat" onclick="cekKategoriSuratAction()"/> Kategori Surat</label></td>
                    <td class="inputPadding"><select name="cekKategoriSurat" id="cekKategoriSurat"  >
                        <?php
                        echo '<option value="">...</option>';
                        foreach ($list_kategorisurat->result() as $row) {
                            echo '<option value="'.$row->MKNS_KODE.'">'.$row->MKNS_KODE.' - '.$row->MKNS_NAMA.'</option>';
                        }
                        ?>
                    </select></td>
                </tr>
            </table>

        </div>
        <div class="span6"> 

            <table>
                            
                <tr>
                    <td><label for="cekRteKode"><input type="checkbox" id="checkboxtRteKode" onclick="cekRTEKodeAction()"/> Ref Transaksi EMR</label></td>
                    <td class="inputPadding"> <select name="cekRteKode" id="cekRteKode" >
                        <?php
                        echo '<option value="">...</option>';
                        foreach ($list_reftransaksiemr->result() as $row) {
                            echo '<option value="'.$row->RTE_KODE.'">'.$row->RTE_KODE.' - '.$row->RTE_NAMA.'</option>';
                        }
                        ?>
                    </select></td>
                </tr>
                <tr>
                    <td><label for="cekStatusAktif"><input type="checkbox" id="checkboxStatusAktif" onclick="cekStatusAktifAction()"/> Status Aktif</label></td>
                    <td class="inputPadding"><select name="cekStatusAktif" id="cekStatusAktif">
                                    <option value=""></option>
                                    <option value="1">Aktif</option>
                                    <option value="0">NonAktif</option>
                    </select></td>
                </tr>
                <tr>
                </tr>
                <tr>
                    <td><button class="btn btn-info" type="button" id="buttonCariNomorSurat"><i class="icon-white icon-search"></i> Cari</button></td>
                    <td></td>
                </tr>
            </table>

        </div>
    </div>
    
</form>

<br>
<br>
<br>
<div class="btn-group">
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('1925','A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('1925','E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('1925','D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>
<form class="well form-horizontal" name="produk" method="post" id="formSetNomorSuratUnit" onsubmit="return validasi_input(this)" action="<?php echo site_url('master/set_nomor_surat_unit/save'); ?>">
    <div class="row-fluid">
        <div class="span4">    
            <table>
                    <tr>
                            <td class="inputPadding"><input type="hidden" id="aksi" name="aksi" disabled>
                                <input type="hidden" id="inputKode" name="kode" placeholder="" readonly="">
                            </td>
                    </tr>
                    <tr>
                            <td class="title">Unit Instalasi</td>
                            <td class="inputPadding">
                                <select name="inputUnitInstalasi" id="inputUnitInstalasi" disabled>
                                    <?php
                                    echo '<option value=" ">...</option>';
                                    foreach ($list_unitinstalasi->result() as $row) {
                                        echo '<option value="'.$row->MINS_KODE.'">'.$row->MINS_KODE.' - '.$row->MINS_NAMA.'</option>';
                                    }
                                    ?>
                                </select>
                            </td>
                    </tr>
                    <tr>
                            <td class="title">Satuan Kerja</td>
                            <td class="inputPadding">
                                <select name="inputSatuanKerja" id="inputSatuanKerja" disabled>
                                    <?php
                                    echo '<option value=" ">...</option>';
                                    foreach ($list_satuankerja->result() as $row) {
                                        echo '<option value="'.$row->MSU_KODE.'">'.$row->MSU_KODE.' - '.$row->MSU_NAMA.'</option>';
                                    }
                                    ?>
                                </select>
                            </td>
                    </tr>
                    <tr>
                            <td class="title">Modul</td>
                            <td class="inputPadding">
                                <select name="inputModul" id="inputModul" disabled required>
                                    <?php
                                    echo '<option value="">...</option>';
                                    foreach ($list_modul->result() as $row) {
                                        echo '<option value="'.$row->MM_MODULID.'">'.$row->MM_MODULID.' - '.$row->MM_NAMA.'</option>';
                                    }
                                    ?>
                                </select></span><i class="icon-asterisk"></i>
                            </td>
                    </tr>
                    <tr>
                        <td class="title">Kategori Surat</td>
                        <td class="inputPadding">
                            <select name="inputKategoriSurat" id="inputKategoriSurat" disabled required>
                                <?php
                                echo '<option value="">...</option>';
                                foreach ($list_kategorisurat->result() as $row) {
                                    echo '<option value="'.$row->MKNS_KODE.'">'.$row->MKNS_KODE.' - '.$row->MKNS_NAMA.'</option>';
                                }
                                ?>
                            </select><i class="icon-asterisk"></i>
                        </td>
                    </tr>
                    

             </table>   
        </div>
        <div class="span4"> 
            <table>
                
                <tr>
                    <td class="title">Tanggal Awal</td>
                    <td class="inputPadding">
                        
                        <div id="datePickerSK" class="input-append date" >
                            <input type="text" id="tanggalAwal" name="tanggalAwal" disabled required>
                            <span class="add-on"><i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i></span>
                        </div>
                        <i class="icon-asterisk"></i>
                    </td>
                </tr>
                <tr>
                    <td class="title">Tanggal Akhir</td>
                    <td class="inputPadding">
                        
                        <div id="datePickerSK2" class="input-append date" >
                            <input type="text" id="tanggalAkhir" name="tanggalAkhir" disabled required>
                            <span class="add-on"><i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i></span>

                        </div>
                        <i class="icon-asterisk"></i>
                    </td>
                </tr>
                <tr>
                        <td class="title">Label</td>
                        <td class="inputPadding">
                            <input type="text" id="inputLabel" name="inputLabel" placeholder="" disabled required><i class="icon-asterisk"></i>
                        </td>
                </tr>
                <tr>
                        <td class="title">Aktif</td>
                        <td class="inputPadding">
                            <input type="checkbox" name="isAktif" id="isAktif" disabled>
                        </td>
                </tr>
                
                <tr>
                        <td class="title">Pelayanan Pasien</td>
                        <td class="inputPadding">
                           <input type="checkbox" name="isPelayananPasien" id="isPelayananPasien" disabled>
                        </td>
                </tr>

            </table>          
        </div>

        <div class="span4"> 
            
            <table>
                <tr>
                        <td class="title">Via EMR</td>
                        <td class="inputPadding">
                             <input type="checkbox" name="isViaEmr" id="isViaEmr" disabled onclick="viaEMRAction()">
                        </td>
                </tr>
                <tr>
                        <td class="title">Ref Transaksi EMR</td>
                        <td class="inputPadding">
                            <select name="inputRteKode" id="inputRteKode" disabled>
                                <?php
                                echo '<option value=" ">...</option>';
                                foreach ($list_reftransaksiemr->result() as $row) {
                                    echo '<option value="'.$row->RTE_KODE.'">'.$row->RTE_KODE.' - '.$row->RTE_NAMA.'</option>';
                                }
                                ?>
                            </select>
                        </td>
                </tr>

                <tr>
                        <td class="title">Id Parent</td>
                        <td class="inputPadding">
                             <input type="text" onkeypress="return hanyaAngka(event)" id="inputIdParent" name="inputIdParent" placeholder="" disabled>
                        </td>
                </tr>
                <tr>
                        <td class="title">Reset No. Kunjungan</td>
                        <td class="inputPadding">
                            <input type="radio" name="resetNoKunjungan" id="kunjunganTahunan" disabled required value="tahunan"/>Tahunan
                            <input type="radio" name="resetNoKunjungan" id="kunjunganBulanan" disabled required value="bulanan"/>Bulanan
                        </td>
                </tr>
                
           
            </table>

        </div>


    </div>
    
    <div class="row-fluid">
        <div class="offset2">

            <div class="control-group">
                    <div class="span4"> 
                    </div>
                    <div class="span4" style="align=center"> 
                        <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
                        <button type="reset" class="btn" id="btn-reset" onclick="clearForm();" disabled>Reset</button>
                        <button type="reset" class="btn btn-danger" id="btn-batal" onclick="nonaktif('');"   disabled>Batal</button>
                    </div>
                    <div class="span4"> 
                    </div>
            </div>
        </div>
    </div>
</form>
    
	
<div class="bs-docs-example">
    <table id="table" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>ID</th>
                <th>ID Unit Instalasi</th>
                <th>Unit Instalasi</th>
                <th>ID Satuan Kerja</th>
                <th>Satuan Kerja</th>
                <th>Modul</th>
                <th>Tanggal Awal</th>
                <th>Tanggal Akhir</th>
                <th>Aktif</th>
                <th>ID Kategori Surat</th>
                <th>Kategori Surat</th>
                <th>Label</th>
                <th>Reset No</th>
                <th>Ref Transaksi EMR</th>
                <th>Id Parent</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
</div>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="loading-notif" class="label label-important">Menyimpan</span>
    </div>
</div>

<script type="text/javascript">

    $(document).ready(function() {
       
        disableForm('formSetNomorSuratUnit');
        $("#btn-submit").prop('disabled', true);
        $("#btn-reset").prop('disabled', true);
        $("#btn-batal").prop('disabled', true);

        $('#aksi').val('create');

        table = $('#table').DataTable({ 
            "aLengthMenu": [[5, 10, 25, 50, 100], [5, 10, 25, 50, 100]],
            "sDom": "<'row-fluid'<'span6'l><'span6'f>r>t<'row-fluid'<'span6'i><'span6'p>>",
            "sPaginationType": "full_numbers",
            "iDisplayLength": 10,
            "sWrapper": "dataTables_wrapper form-inline",
            "processing": true, //Feature control the processing indicator.

            // Load data for the table's content from an Ajax source
            "ajax": {
                "url": "<?php echo site_url('master/set_nomor_surat_unit/load_data'); ?>",
                "type": "POST"
            },

            //Set column definition initialisation properties.
            "columnDefs": [
            { 
                "targets": [ -1 ], //last column
                "orderable": false, //set not orderable
            },
            ],

        });

        $(document).on('change', '#cekUnitInstalasi', function () {
            if ($(this).val() !== '') {
                $('#checkboxUnitInstalasi').prop('checked', true);
            } else {
                $('#checkboxUnitInstalasi').prop('checked', false);
            }
        });

        const chUnitInstalasi = document.querySelector('#checkboxUnitInstalasi');
        chUnitInstalasi.onclick = () => {
            const result = $("#checkboxUnitInstalasi").is(':checked');
            if(result == false){
                $('#cekUnitInstalasi').select2('val','');
            }
        };


        $(document).on('change', '#cekSatuanKerja', function () {
            if ($(this).val() !== '') {
                $('#checkboxSatuanKerja').prop('checked', true);
            } else {
                $('#checkboxSatuanKerja').prop('checked', false);
            }
        });

        const chSatuanKerja = document.querySelector('#checkboxSatuanKerja');
        chSatuanKerja.onclick = () => {
            const result = $("#checkboxSatuanKerja").is(':checked');
            if(result == false){
                $('#cekSatuanKerja').select2('val','');
            }
        };

        $(document).on('change', '#cekKategoriSurat', function () {
            if ($(this).val() !== '') {
                $('#checkboxKategoriSurat').prop('checked', true);
            } else {
                $('#checkboxKategoriSurat').prop('checked', false);
            }
        });

        const chKategoriSurat = document.querySelector('#checkboxKategoriSurat');
        chKategoriSurat.onclick = () => {
            const result = $("#checkboxKategoriSurat").is(':checked');
            if(result == false){
                $('#cekKategoriSurat').select2('val','');
            }
        };

        $(document).on('change', '#cekRteKode', function () {
            if ($(this).val() !== '') {
                $('#checkboxtRteKode').prop('checked', true);
            } else {
                $('#checkboxtRteKode').prop('checked', false);
            }
        });

        const chRteKode = document.querySelector('#checkboxtRteKode');
        chRteKode.onclick = () => {
            const result = $("#checkboxtRteKode").is(':checked');
            if(result == false){
                $('#cekRteKode').select2('val','');
            }
        };

        $(document).on('change', '#cekStatusAktif', function () {
            if ($(this).val() !== '') {
                $('#checkboxStatusAktif').prop('checked', true);
            } else {
                $('#checkboxStatusAktif').prop('checked', false);
            }
        });

        const chStatusAktif = document.querySelector('#checkboxStatusAktif');
        chStatusAktif.onclick = () => {
            const result = $("#checkboxStatusAktif").is(':checked');
            if(result == false){
                $('#cekStatusAktif').val('');
            }
        };



        $('#inputUnitInstalasi').select2({
            width: $('#inputUnitInstalasi').width() + 5
        });    

        $('#inputSatuanKerja').select2({
            width: $('#inputSatuanKerja').width() + 5
        }); 

        $('#inputModul').select2({
            width: $('#inputModul').width() + 5
        });

        $('#inputKategoriSurat').select2({
            width: $('#inputKategoriSurat').width() + 5
        });   

        $('#inputRteKode').select2({
            width: $('#inputRteKode').width() + 5
        });

        $('#cekUnitInstalasi').select2({
            width: $('#cekUnitInstalasi').width() + 5
        });   

        $('#cekSatuanKerja').select2({
            width: $('#cekSatuanKerja').width() + 5
        });   

        $('#cekKategoriSurat').select2({
            width: $('#cekKategoriSurat').width() + 5
        }); 

        $('#cekRteKode').select2({
            width: $('#cekRteKode').width() + 5
        }); 
            
        $(document).on("click", "button#btn-tambah", function() {
            
            enableForm('formSetNomorSuratUnit');
            clearForm();
            $('#inputKode').val('');
            $("#inputRteKode").prop('disabled', true);
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            $('#aksi').val('create');
            
        });
        
        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('formSetNomorSuratUnit');
                $("#inputRteKode").prop('disabled', true);
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', true);
                $("#btn-batal").prop('disabled', false);
                $("#inputKode").prop('readonly', true);
                $('#aksi').val('update');
            }

        });
		
       
        $(document).on("click", "button#btn-hapus", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#inputKode").val();

                konfirmasi = confirm('anda yakin ingin menghapus data ini?');
                if(konfirmasi == true) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id: kode},
                        url: "<?php echo site_url('master/set_nomor_surat_unit/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/set_nomor_surat_unit'); ?>";
                        }
                    });
                }
            }
        });
				
        $('#table tbody').on('click', 'tr',function() {
            var id = table.row( this ).data();
            disableForm('formSetNomorSuratUnit');
		    $.ajax({
                type: "post",
                url: "<?php echo site_url('master/set_nomor_surat_unit/get_form_values'); ?>",
                data: {id : id[0]},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id[0]);
                    $('#inputUnitInstalasi').select2('val',str['unitInstalasi']);
                    $('#inputSatuanKerja').select2('val',str['satker']);
                    $('#inputModul').select2('val',str['modul']);                 
                    $('#tanggalAwal').val(str['tanggalAwal']);
                    $('#tanggalAkhir').val(str['tanggalAkhir']);

                   if(str.isaktif == 1) {
                        $('#isAktif').prop('checked',true);
                    } else {
                        $('#isAktif').prop('checked',false);
                    }

                    $('#inputKategoriSurat').select2('val',str['inputKategoriSurat']);
                    $('#inputLabel').val(str['inputLabel']);

                    if (str.resetNoKunjungan == 'tahunan' || str.resetNoKunjungan == 'TAHUNAN') {
                        $('#kunjunganBulanan').prop('checked', false);
                        $('#kunjunganTahunan').prop('checked', true);
                    }else if (str.resetNoKunjungan == 'bulanan' || str.resetNoKunjungan == 'BULANAN') {
                        $('#kunjunganBulanan').prop('checked', true);
                        $('#kunjunganTahunan').prop('checked', false);
                    }

                    if(str.isViaEmr == 1) {
                        $('#isViaEmr').prop('checked',true);
                    } else {
                        $('#isViaEmr').prop('checked',false);
                    }

                    $('#inputRteKode').select2('val',str['RteKode']);
                    $('#inputIdParent').val(str['IdParent']);

                    if(str.isPelayananPasien == 1) {
                        $('#isPelayananPasien').prop('checked',true);
                    } else {
                        $('#isPelayananPasien').prop('checked',false);
                    }
                }
            });
        });
        
        
        $(document).on('click', '#refresh', function() {
            window.location.href = "<?php echo site_url('master/set_nomor_surat_unit'); ?>"; 
        });
    });
		
    function hanyaAngka(evt) {
          var charCode = (evt.which) ? evt.which : event.keyCode
           if (charCode > 31 && (charCode < 48 || charCode > 57))

            return false;
          return true;
    }

    $('#buttonCariNomorSurat').on('click', function () {
            load_dataFilter();
        });

    function load_dataFilter() {
        
        table = $('#table').DataTable({ 
        "destroy": true,
        "aLengthMenu": [[5, 10, 25, 50, 100], [5, 10, 25, 50, 100]],
        "sDom": "<'row-fluid'<'span6'l><'span6'f>r>t<'row-fluid'<'span6'i><'span6'p>>",
        "sPaginationType": "full_numbers",
        "iDisplayLength": 10,
        "sWrapper": "dataTables_wrapper form-inline",
        "processing": true,
        "processing": true, //Feature control the processing indicator.
        // Load data for the table's content from an Ajax source
        "ajax": {
            url: "<?php echo site_url('master/set_nomor_surat_unit/load_filter_surat'); ?>",
            "type": "post",
            "data": function(d){
                var frm_data =  $('#formSearch').serializeArray();
                $.each(frm_data, function(key, val){
                    d[val.name] = val.value;
                });
             }, 
        "dataType": 'json',
        },

        //Set column definition initialisation properties.
        "columnDefs": [
        { 
            "targets": [ -1 ], //last column
            "orderable": false, //set not orderable
        },
        ],

        });
    }

    function viaEMRAction() {
        var checkBox = document.getElementById("isViaEmr");

        if (checkBox.checked == true){
            $("#inputRteKode").prop('disabled', false);
        } else {
              $("#inputRteKode").prop('disabled', true);
              $('#inputRteKode').select2('val','');
        }
    }

    function cekUnitInstalasiAction() {
        var checkBox = document.getElementById("checkboxUnitInstalasi");

        if (checkBox.checked == true){
            $("#cekUnitInstalasi").prop('disabled', false);
        } else {
              $("#cekUnitInstalasi").prop('disabled', true);
              $('#cekUnitInstalasi').select2('val','');
        }
    }

    function cekSatuanKerjaAction() {
        var checkBox = document.getElementById("checkboxSatuanKerja");

        if (checkBox.checked == true){
            $("#cekSatuanKerja").prop('disabled', false);
        } else {
              $("#cekSatuanKerja").prop('disabled', true);
              $('#cekSatuanKerja').select2('val','');
        }
    }

    function cekKategoriSuratAction() {
        var checkBox = document.getElementById("checkboxKategoriSurat");

        if (checkBox.checked == true){
            $("#cekKategoriSurat").prop('disabled', false);
        } else {
              $("#cekKategoriSurat").prop('disabled', true);
              $('#cekKategoriSurat').select2('val','');
        }
    }

    function cekRTEKodeAction() {
        var checkBox = document.getElementById("checkboxtRteKode");

        if (checkBox.checked == true){
            $("#cekRteKode").prop('disabled', false);
        } else {
              $("#cekRteKode").prop('disabled', true);
              $('#cekRteKode').select2('val','');
        }
    }

    function cekStatusAktifAction() {
        var checkBox = document.getElementById("checkboxStatusAktif");

        if (checkBox.checked == true){
            $("#cekStatusAktif").prop('disabled', false);
        } else {
              $("#cekStatusAktif").prop('disabled', true);
              $('#cekStatusAktif').val('');
        }
    }

    function disableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = true;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = true;
        }
    }

    function enableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = false;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = false;
        }
    }

    $(function() {
            $('#datePickerSK').datetimepicker({
              format: "dd-MM-yyyy",
              pickTime: false,
              autoclose: true,
            });
        });

    $(function() {
            $('#datePickerSK2').datetimepicker({
              format: "dd-MM-yyyy",
              pickTime: false,
              autoclose: true,
            });
        });
        
    function clearForm() {
        $('#inputUnitInstalasi').select2('val','');
        $('#inputSatuanKerja').select2('val','');
        $('#inputModul').select2('val','');
        $('#inputKategoriSurat').select2('val','');
        $('#tanggalAwal').val('');
        $('#tanggalAkhir').val('');
        $('#inputRteKode').select2('val','');
        $('#inputIdParent').val('');
        $('#inputLabel').val('');
        $('#isAktif').prop('checked',false);
        $('#isViaEmr').prop('checked',false);
        $('#isPelayananPasien').prop('checked',false);
        $('#kunjunganTahunan').prop('checked', false);
        $('#kunjunganBulanan').prop('checked', false);
    }

    function validasi_input(form){
       pola=/^[0-9]+$/;
       if (form.inputIdParent.value!=''){
            if (!pola.test(form.inputIdParent.value)){
                alert ('Id Parent hanya boleh diisi angka!');
                form.inputIdParent.focus();
                return false;
             }
       }
       

        if (form.inputModul.value=='')
        {
          alert ('Modul harus diisi!');
          form.inputModul.focus();
          return false;
        }

        if (form.inputModul.value=='')
        {
          alert ('Kategori surat harus diisi!');
          form.inputModul.focus();
          return false;
        }

        if (form.tanggalAwal.value=='')
        {
          alert ('Tanggal awal harus diisi!');
          form.tanggalAwal.focus();
          return false;
        }


        return (true);
    }

    function nonaktif(){
        disableForm('formSetNomorSuratUnit');
        $("#btn-submit").prop('disabled', true);
        $("#btn-reset").prop('disabled', true);
        $("#btn-batal").prop('disabled', true);
        clearForm();
        $('#inputKode').val('');
    }
    
    $(document).on("keydown", "input,select,textarea", function(event) {
        if(event.keyCode == 13){
            var formInput = $('#formSetNomorSuratUnit').find('input,select,textarea');
            var idx = formInput.index(this);
            if(idx > -1 && (idx+1 < formInput.length)){
                var nextInput = formInput[idx+1];
                while((nextInput.disabled || nextInput.type == "hidden") && (idx+1 < formInput.length)){
                    idx++;
                    nextInput = formInput[idx+1];
                }
                nextInput.focus();
            }
            return false;
        }
    });
  
</script>



