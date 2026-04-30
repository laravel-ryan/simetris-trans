<h4>Master Vendor Aplikasi</h4>
<?php

 /*
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 *   -01-2021  Devita S         Initial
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
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('1955','A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('1955','E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('1955','D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" name="produk" method="post" id="formMstVendorApp" action="<?php echo site_url('master/mst_vendor_app/save'); ?>">
    <div class="row-fluid">
        <table>   
            <tr> 
                <td class="labelPadding">
                    <label class="control-label" for="inputKode">Kode</label>
                </td>
                <td class="inputPadding">
                    <input type="hidden" id="aksi" name="aksi" disabled>
                    <input type="text" id="inputKode" name="inputKode" placeholder="" disabled readonly required><i class="icon-asterisk"></i>
                </td>    
            </tr>
            <tr>
                <td class="labelPadding">
                    <label class="control-label" for="inputNama">Nama</label>
                </td>
                <td class="inputPadding">
                   <input type="text" id="inputNama" name="inputNama" placeholder="" disabled required><i class="icon-asterisk"></i>
                </td>
            </tr>
            <tr>
                <td class="labelPadding">
                    <label class="control-label" for="isAktif">Aktif</label>
                </td> 
                <td class="inputPadding">
                    <input type="checkbox" name="isAktif" id="isAktif" disabled>
                </td>
            </tr> 
            <tr>
                <td class="labelPadding">
                    <label class="control-label" for="inputKunjunganPasien">Field Kunjungan Pasien</label>
                </td> 
                <td class="inputPadding">
                   <input type="text" id="inputKunjunganPasien" name="inputKunjunganPasien" placeholder="" disabled>
                </td>
            </tr>
            <tr>
                <td class="labelPadding">
                    <label class="control-label" for="statusKirimUpdate">Status Kirim Update</label>
                </td>
                <td class="inputPadding">
                    <input type="radio" name="statusKirimUpdate" id="statusAll" disabled value="A"/>All
                    <input type="radio" name="statusKirimUpdate" id="statusSebagian" disabled value="S"/>Sebagian
                </td> 
            </tr>
            <tr>
                <td class="labelPadding">
                    <label class="control-label" for="inputKeterangan">Keterangan</label>
                </td>    
                <td class="inputPadding">
                   <input type="text" id="inputKeterangan" name="inputKeterangan" placeholder="" disabled>
                </td>
            </tr>
            <tr>
                    <td colspan="2">&nbsp</td>                    
            </tr>
            <tr>
                    <td></td>
                    <td class="inputPadding">
                            <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
                            <button type="reset" class="btn" id="btn-reset" onclick="clearForm();" disabled>Reset</button>
                            <button type="reset" class="btn btn-danger" id="btn-batal" onclick="nonaktif('');"   disabled>Batal</button>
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
                <th>Aktif</th>
                <th>Kunj Pas</th>
                <th>Status Kirim Update</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($vendorapp)) {
                foreach ($vendorapp->result() as $row) {
                    if ($row->MVA_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }

                    if ($row->MVA_STATUS_KIRIM_UPDATE == 'A') {
                        $statusKirim = 'All';
                    } else if ($row->MVA_STATUS_KIRIM_UPDATE == 'S'){
                        $statusKirim = 'Sebagian';
                    } else {
                        $statusKirim = '';
                    }

                    echo '<tr id="' . $row->MVA_KODE . '" class="value">';
                    echo '<td>' . $row->MVA_KODE . '</td>';
                    echo '<td>' . $row->MVA_NAMA . '</td>';
                    echo '<td>' . $isaktif . '</td>';
                    echo '<td>' . $row->MVA_FIELD_KUNJ_PAS . '</td>';
                    echo '<td>' . $statusKirim . '</td>';
                    echo '<td>' . $row->MVA_KETERANGAN . '</td>';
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
       
        disableForm('formMstVendorApp');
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
    
            
        $(document).on("click", "button#btn-tambah", function() {
            
            enableForm('formMstVendorApp');
            clearForm();
            $('#inputKode').val('');
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            $('#aksi').val('create');
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_vendor_app/get_new_code'); ?>",
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(str.newCode);         
                }
            });
            
        });
        
        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('formMstVendorApp');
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
                        url: "<?php echo site_url('master/mst_vendor_app/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/mst_vendor_app'); ?>";
                        }
                    });
                }
            }
        });
				
        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
            disableForm('formMstVendorApp');
		    $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_vendor_app/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id);               
                    $('#inputNama').val(str['venNama']);
                    $('#inputKunjunganPasien').val(str['venKunjPas']);
                    $('#inputKeterangan').val(str['venKeterangan']);
                    if(str.venAktif == 1) {
                        $('#isAktif').prop('checked',true);
                    } else {
                        $('#isAktif').prop('checked',false);
                    }

                    if (str.venStatusKirim == 'A' || str.venStatusKirim == 'a') {
                        $('#statusAll').prop('checked', true);
                        $('#statusSebagian').prop('checked', false);
                    }else if (str.venStatusKirim == 'S' || str.venStatusKirim == 's') {
                        $('#statusAll').prop('checked', false);
                        $('#statusSebagian').prop('checked', true);
                    }
                   
                }
            });
        });

        
        
        $(document).on('click', '#refresh', function() {
            window.location.href = "<?php echo site_url('master/mst_vendor_app'); ?>"; 
        });
    });
		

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
       
    function clearForm() {
        $('#inputKode').val('');
        $('#inputNama').val('');
        $('#inputKunjunganPasien').val('');
        $('#inputKeterangan').val('');
        $('#isAktif').prop('checked',false);
        $('#statusAll').prop('checked', false);
        $('#statusSebagian').prop('checked', false);
    }

    function nonaktif(){
        disableForm('formMstVendorApp');
        $("#btn-submit").prop('disabled', true);
        $("#btn-reset").prop('disabled', true);
        $("#btn-batal").prop('disabled', true);
        clearForm();
        $('#inputKode').val('');
    }
    
  
</script>



