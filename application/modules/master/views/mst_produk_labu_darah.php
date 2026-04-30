<h4>Master Produk Labu Darah</h4>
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
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('1920','A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('1920','E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('1920','D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well paddingForm" name="produk" method="post" id="formMstProdukLabuDarah" action="<?php echo site_url('master/mst_produk_labu_darah/save'); ?>">
    <div class="row-fluid">
        <table>    
        	
                <tr>
                    <td><input type="hidden" id="aksi" name="aksi" disabled></td>
                    <td class="inputPadding"><input type="hidden" id="inputKode" name="inputKode" placeholder="" disabled></td>
                </tr>    
                <tr>
                    <td class="labelPadding"><label for="inputNamaProduk" class="control-label">Nama Produk</label></td>
                    <td class="inputPadding"><input type="text" id="inputNamaProduk" name="inputNamaProduk" data-placeholder="Ketik nama/kode produk.."/></td>
                </tr>               
                <tr>
                    <td class="labelPadding"><label class="control-label" for="inputNoUrut">No Urut</label></td>               
                    <td class="inputPadding"><input type="text" id="inputNoUrut" name="inputNoUrut" placeholder="" disabled></td>
                </tr>    
                <tr>
                    <td class="labelPadding"><label class="control-label" for="isDetail">Detail</label></td>
                    <td class="inputPadding"><input type="checkbox" name="isDetail" id="isDetail" disabled></td>
                </tr>    
                <tr>
                    <td class="labelPadding"><label class="control-label" for="isAktif">Aktif</label></td>
                    <td class="inputPadding"><input type="checkbox" name="isAktif" id="isAktif" disabled></td>
                </tr>    
                <tr>
                    <td class="labelPadding"><label class="control-label" for="inputRefJenisDarah">Ref Jenis Darah</label></td>
                    <td class="inputPadding"><select name="inputRefJenisDarah" id="inputRefJenisDarah" disabled>
                        <?php
                        echo '<option value=" ">...</option>';
                        foreach ($list_refdarah->result() as $row) {
                            echo '<option value="'.$row->RJDRH_KODE.'">'.$row->RJDRH_KODE.' - '.$row->RJDRH_NAMA.'</option>';
                        }
                        ?>
                    </select></td>
                </tr>
                <tr>
                    <td colspan="2">&nbsp</td>                    
                </tr>
                <tr>
                    <td colspan="2">
                        <center>
                            <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
                            <button type="reset" class="btn" id="btn-reset" onclick="clearForm();" disabled>Reset</button>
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
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>No Urut</th>
                <th>Detail</th>
                <th>Aktif</th>
                <th>Kode Ref Jenis Darah</th>
                <th>Ref Jenis Darah</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($prod_labudarah)) {
                foreach ($prod_labudarah->result() as $row) {
                    if ($row->MPLABU_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }

                    if ($row->MPLABU_IS_DETAIL == 0) {
                        $isdetail = 'Non Detail';
                    } else {
                        $isdetail = 'Detail';
                    }

                    echo '<tr id="' . $row->MPLABU_MPRO_KODE . '" class="value">';
                    echo '<td>' . $row->MPLABU_MPRO_KODE . '</td>';
                    echo '<td>' . $row->MPRO_NAMA . '</td>';
                    echo '<td>' . $row->MPLABU_NOURUT . '</td>';
                    echo '<td>' . $isdetail . '</td>';
                    echo '<td>' . $isaktif . '</td>';   
                    echo '<td>' . $row->REF_JENIS_DARAH_RJDRH_KODE . '</td>';
                    echo '<td>' . $row->RJDRH_NAMA . '</td>';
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

            $('#inputNamaProduk').select2({
            minimumInputLength: 3,
            width: $('#inputNamaProduk').width() + 10,
            allowClear: true,
            placeholder: "...",
            dropdownAutoWidth: true,
            ajax: {
                url: "<?php echo site_url('master/mst_produk_labu_darah/loadMstProduk'); ?>",
                dataType: 'json',
                data: function (term, page) {
                    return {
                        kode_nama_produk: term
                    };
                },
                results: function (data, page) {
                    return {results: data};
                }
            }
        });
       
        disableForm('formMstProdukLabuDarah');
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
            "aaSorting": [],
        });
    

        $('#inputRefJenisDarah').select2({
            width: $('#inputRefJenisDarah').width() + 5
        }); 


        
            
        $(document).on("click", "button#btn-tambah", function() {
        

            enableForm('formMstProdukLabuDarah');
            clearForm();
            $('#inputKode').val('');
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            $("#inputNamaProduk").select2('readonly', false);
            $("#inputNamaProduk").select2('disabled', false);
            $('#aksi').val('create');
            
        });
        
        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputNamaProduk').val()=='') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('formMstProdukLabuDarah');
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', true);
                $("#btn-batal").prop('disabled', false);
                $("#inputNamaProduk").select2('readonly', true);
                $('#aksi').val('update');
            }

        });
		

       
        $(document).on("click", "button#btn-hapus", function() {
            if($('#inputNamaProduk').val()=='') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#inputNamaProduk").val();
                konfirmasi = confirm('anda yakin ingin menghapus data ini?');
                if(konfirmasi == true) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id: kode},
                        url: "<?php echo site_url('master/mst_produk_labu_darah/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/mst_produk_labu_darah'); ?>";
                        }
                    });
                }
            }
        });
				
        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
            disableForm('formMstProdukLabuDarah');
            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);
		    $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_produk_labu_darah/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id);      
                    $('#inputNamaProduk').select2('val', '');
                    $('#inputNamaProduk').select2('data', {id:str['prodKode'], text:str['prodKode']+' - '+str['prodNama']});
                    if(str.prodDetail == 1) {
                        $('#isDetail').prop('checked',true);
                    } else {
                        $('#isDetail').prop('checked',false);
                    }

                    if(str.prodAktif == 1) {
                        $('#isAktif').prop('checked',true);
                    } else {
                        $('#isAktif').prop('checked',false);
                    }

                    $('#inputNoUrut').val(str['prodNoUrut']);
                    $('#inputRefJenisDarah').select2('val',str['prodRefDarahKode']);

                }
            });
        });

        
        
        $(document).on('click', '#refresh', function() {
            window.location.href = "<?php echo site_url('master/mst_produk_labu_darah'); ?>"; 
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
        $('#inputNamaProduk').select2('val','');
        $('#inputRefJenisDarah').select2('val','');
        $('#inputNoUrut').val('');
        $('#isAktif').prop('checked',false);
        $('#isDetail').prop('checked', false);
    }

    function nonaktif(){
        disableForm('formMstProdukLabuDarah');
        $("#btn-submit").prop('disabled', true);
        $("#btn-reset").prop('disabled', true);
        $("#btn-batal").prop('disabled', true);
        clearForm();
        $('#inputKode').val('');
    }
    
  
</script>



