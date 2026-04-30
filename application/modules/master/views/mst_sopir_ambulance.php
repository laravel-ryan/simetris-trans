<h4>Master Sopir Ambulance</h4>
<?php

 /*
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
.labelPadding{
    text-align: right;
}
.paddingForm{
    padding-left: 50px;
}

</style>

<div class="btn-group">
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('1920','A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('1920','E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('1920','D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well paddingForm" name="produk" method="post" id="formSopirAmbulance" action="<?php echo site_url('master/mst_sopir_ambulance/save'); ?>">
    <div class="row-fluid">
        <table>
            <tr>
                    <td class="labelPadding"><label class="control-label" for="inputKode">Kode</label></td>
                    <td class="inputPadding">
                        <input type="hidden" id="aksi" name="aksi" disabled>
                        <input type="text" id="inputKode" name="kode" placeholder="" disabled required><i class="icon-asterisk"></i>
                    </td>
            </tr>
            <tr>
                    <td class="labelPadding"><label class="control-label" for="isAktif">Pegawai</label></td>
                    <td class="inputPadding">
                        <input type="checkbox" name="pegaktif" id="pegawaiAktif" disabled onclick="pegAktifAction()">
                    </td>
            </tr>
            <tr>   
                    <td class="labelPadding"><label class="control-label" for="inputNama">Nama</label></td>
                    <td class="inputPadding">
                       <input type="text" id="inputNama" name="nama" placeholder="" disabled required><i class="icon-asterisk"></i>
                    </td>
            </tr>
            <tr>    
                    <td class="labelPadding"><label class="control-label" for="inputNamaSopirDropdown"></label></td>
                    <td class="inputPadding">
                        <select name="inputNama2" id="inputNamaSopirDropdown" disabled required>
                            <?php
                            echo '<option value=" ">...</option>';
                            foreach ($list_pegawai->result() as $row) {
                                echo '<option value="'.$row->MPG_KODE.'">'.$row->MPG_NAMA.'</option>';
                            }
                            ?>
                        </select>
                    </td>  
            </tr>
            <tr>    
                    <td class="labelPadding"><label class="control-label" for="isAktif">Aktif</label></td>
                    <td class="inputPadding">
                    	<input type="checkbox" name="aktif" id="inputAktif" disabled>
                    </td>
            </tr>
            <tr>
                    <td colspan="2">&nbsp</td>                    
            </tr>
            <tr>
                    <td colspan="2">
                        <center>
                            <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
                            <button type="reset" class="btn" id="btn-reset" onclick="reset('');" disabled>Reset</button>
                            <button type="reset" class="btn btn-danger" id="btn-batal" onclick="nonaktif('');"   disabled>Batal</button>
                        </center>
                    </td>
            </tr> 
        </table>
    </div>
</form>
    
	
<div class="bs-docs-example">
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Pegawai</th>
                <th>Aktif</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($sopirambulance)) {
                foreach ($sopirambulance->result() as $row) {
                    if ($row->MSAMBUL_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }

                    if ($row->MSAMBUL_IS_PEGAWAI == 0) {
                        $isPegawai = 'Tidak';
                    } else {
                        $isPegawai = 'Ya';
                    }
                    echo '<tr id="' . $row->MSAMBUL_KODE . '" class="value">';
                    echo '<td>' . $row->MSAMBUL_KODE . '</td>';
                    echo '<td>' . $row->MSAMBUL_NAMA . '</td>';
                    echo '<td>' . $isPegawai. '</td>';
                    echo '<td>' . $isaktif . '</td>';
                    echo '</tr>';
                }
            }
            ?>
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
       
        disableForm('formSopirAmbulance');
        $("#btn-submit").prop('disabled', true);
        $("#btn-reset").prop('disabled', true);
        $("#btn-batal").prop('disabled', true);
        
        $('#aksi').val('create');
       
        
        $('table#list-data').dataTable().fnDestroy();
        $('table#list-data').dataTable({
            "aLengthMenu": [[5, 10, 25, 50, 100], [5, 10, 25, 50, 100]],
            "sDom": "<'row-fluid'<'span6'l><'span6'f>r>t<'row-fluid'<'span6'i><'span6'p>>",
            "sPaginationType": "full_numbers",
            "iDisplayLength": 10,
            "sWrapper": "dataTables_wrapper form-inline",
        });

        $('#inputNamaSopirDropdown').select2({
            width: $('#inputNamaSopirDropdown').width() + 5
        });        
            
        $(document).on("click", "button#btn-tambah", function() {
          
            enableForm('formSopirAmbulance');
            $('#inputNama').val('');
            $('#inputNamaSopirDropdown').select2('val','');
            $("#inputKode").prop('readonly', true);
            $('#inputKode').val('');

             $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_sopir_ambulance/get_new_code'); ?>",
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(str.newCode);         
                }
            });

            $('#pegawaiAktif').prop('checked',false);
            $('#inputAktif').prop('checked',false);
           
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            $("#inputNamaSopirDropdown").prop('disabled', true);
            $('#aksi').val('create');
         
        });
        
        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('formSopirAmbulance');
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);
                $("#inputKode").prop('readonly', true);
                $('#aksi').val('update');
            }

            var checkBox = document.getElementById("pegawaiAktif");

            if (checkBox.checked == true){
                $("#inputNama").prop('disabled', true);
                $("#inputNamaSopirDropdown").prop('disabled', false);
            }else{
                $("#inputNama").prop('disabled', false);
                $("#inputNamaSopirDropdown").prop('disabled', true);
            }

        });
		
       
        $(document).on("click", "button#btn-hapus", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#inputKode").val();
                confirm = confirm('anda yakin ingin menghapus data ini?');
                if(confirm == true) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id: kode},
                        url: "<?php echo site_url('master/mst_sopir_ambulance/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/mst_sopir_ambulance'); ?>";
                        }
                    });
                }
            }
        });
				
        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
           
		    $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_sopir_ambulance/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputNama').val('');
                    $('#inputNamaSopirDropdown').select2('val','');
                    $('#inputKode').val(id);
                    $('#inputAktif').prop('disabled',true);
                    $('#pegawaiAktif').prop('disabled',true);
                    $("#inputNama").prop('disabled', true);
                     $("#inputNamaSopirDropdown").prop('disabled', true);

                   if(str.isaktif == 1) {
                        $('#inputAktif').prop('checked',true);
                    } else {
                        if($('#inputAktif').attr('checked',true))
                            $('#inputAktif').prop('checked',false);
                    }
                    if(str.pegaktif == 1) {
                        $('#pegawaiAktif').prop('checked',true);
                        $('#inputNamaSopirDropdown').select2('val',str['idpeg']);
                       
                    } else {
                        if($('#pegawaiAktif').attr('checked',true))
                            $('#pegawaiAktif').prop('checked',false);
                            $('#inputNama').val(str['nama']);
                          
                    }
                }
            });
        });
        
		$(document).on('click', '#search', function () {
            var key = $('#kataKunci').val();
            if(!key.length) {
                alert('Kata kunci pencarian harap diisi..');
                return false
            } else {
                $.ajax({
                    url: "<?php echo site_url('master/mst_sopir_ambulance/search') ?>",
                    type: 'post',
                    data: {key : key},
                    success: function(html) {
                        $(".value").empty();
                        $("#list-data").append(html);
                    }
                });
            }
        });
        
        $(document).on('click', '#refresh', function() {
            window.location.href = "<?php echo site_url('master/mst_sopir_ambulance'); ?>"; 
        });
    });
		
    function pegAktifAction() {
        var checkBox = document.getElementById("pegawaiAktif");

        if (checkBox.checked == true){
            $("#inputNamaSopirDropdown").prop('disabled', false);
             $("#inputNama").prop('disabled', true);
             $('#inputNama').val('');
        } else {
              $("#inputNamaSopirDropdown").prop('disabled', true);
              $('#inputNamaSopirDropdown').select2('val','');
              $("#inputNama").prop('disabled', false);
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
        

    function nonaktif(){
        disableForm('formSopirAmbulance');
        $("#btn-submit").prop('disabled', true);
        $("#btn-reset").prop('disabled', true);
        $("#btn-batal").prop('disabled', true);

        $('#inputKode').val('');
        $('#pegawaiAktif').prop('checked',false);
        $('#inputNamaSopirDropdown').select2('val','');
        $('#inputNama').val('');
        $('#inputAktif').prop('checked',false);
    
    }

    function reset(){
        $('#inputKode').val('');
        $('#pegawaiAktif').prop('checked',false);
        $('#inputNamaSopirDropdown').select2('val','');
        $('#inputNama').val('');
        $('#inputAktif').prop('checked',false);
       
    }
   
     
</script>



