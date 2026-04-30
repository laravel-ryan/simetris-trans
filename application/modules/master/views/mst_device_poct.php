

<h4>Master Device POCT</h4>
<?php

/**
 * View Master Device POCT
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 20-01-2021  Devita S         Initial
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
    padding-left: 5px;
    padding-bottom: 5px;

}
</style>
<br>
<form class="well form-horizontal" method="post" id="formSearch">
    <legend><h5>FILTER PENCARIAN</h5></legend>
    <div class="row-fluid">
        <div class="span4">    
             <table> 
                <tr>
                    <td><label for="cekNama"><input type="checkbox" id="checkboxNama" onclick="cekNamaAction()" /> Nama</label></td>
                    <td class="inputPadding"> <select name="cekNama" id="cekNama" disabled>
                        <?php
                        echo '<option value="">...</option>';
                        foreach ($listdevice->result() as $row) {
                            echo '<option value="'.$row->MDP_KODE.'">'.$row->MDP_KODE.' - '.$row->MDP_NAMA.'</option>';
                        }
                        ?>
                        </select></td>
                </tr>
            </table>
        </div>
        <div class="span4">  
            <table>
                <tr>
                    <td><label for="cekVendor"><input type="checkbox" id="checkboxVendor" onclick="cekVendorAction()"/> Vendor Aplikasi</label></td>
                    <td class="inputPadding"><select name="cekVendor" id="cekVendor" disabled>
                        <?php
                        echo '<option value="">...</option>';
                        foreach ($listvendor->result() as $row) {
                            echo '<option value="'.$row->MVA_KODE.'">'.$row->MVA_KODE.' - '.$row->MVA_NAMA.'</option>';
                        }
                        ?>
                    </select></td>
                </tr>
                <tr>
                    <td>&nbsp</td>
                </tr>
                <tr>  
                    <td colspan="2"><center><button class="btn btn-info" type="button" id="buttonCariNomorSurat"><i class="icon-white icon-search"></i> Cari</button></center></td>
                </tr>
             </table>
        </div>
        <div class="span4"> 

            <table>
                            
                <tr>
                    <td><label for="cekUnitAsal"><input type="checkbox" id="checkboxUnitAsal" onclick="cekUnitAsalAction()"/> Unit Instansi Asal</label></td>
                    <td class="inputPadding"> <select name="cekUnitAsal" id="cekUnitAsal" disabled>
                        <?php
                        echo '<option value="">...</option>';
                        foreach ($listunitinstalasi->result() as $row) {
                            echo '<option value="'.$row->MINS_KODE.'">'.$row->MINS_KODE.' - '.$row->MINS_NAMA.'</option>';
                        }
                        ?>
                    </select></td>
                </tr>
            </table>

        </div>
    </div>
    
</form>

<br>
<br>
<br>



<div class="btn-group">
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('1956','A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('1956','E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('1956','D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" name="produk" method="post" id="formMstDevicePoct" action="<?php echo site_url('master/mst_device_poct/save'); ?>">
    <div class="row-fluid">

        <div class="span6">    
            	<div class="control-group">
                    <label class="control-label" for="inputKode">Kode</label>
                    <div class="controls inputPadding">
                        <input type="hidden" id="aksi" name="aksi" disabled>
                        <input type="text" id="inputKode" name="inputKode" placeholder="" disabled required>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="inputNama">Nama</label>
                    <div class="controls inputPadding">
                       <input type="text" id="inputNama" name="inputNama" placeholder="" disabled required><i class="icon-asterisk"></i>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label" for="inputVendorAplikasi">Vendor Aplikasi</label>
                    <div class="controls inputPadding">
                        <select name="inputVendorAplikasi" id="inputVendorAplikasi" disabled required><i class="icon-asterisk"></i>
                            <?php
                            echo '<option value=" ">...</option>';
                            foreach ($listvendor->result() as $row) {
                                echo '<option value="'.$row->MVA_KODE.'">'.$row->MVA_KODE.' - '.$row->MVA_NAMA.'</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label" for="inputUnitInstalasi">Unit Instalasi Penunjang</label>
                    <div class="controls inputPadding">
                        <select name="inputUnitInstalasi" id="inputUnitInstalasi" disabled>
                            <?php
                            echo '<option value=" ">...</option>';
                            foreach ($listunitinstalasipenunjang->result() as $row) {
                                echo '<option value="'.$row->MINS_KODE.'">'.$row->MINS_KODE.' - '.$row->MINS_NAMA.'</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>
        </div>       
        <div class="span6"> 
                <div class="control-group">
                    <label class="control-label" for="inputVersi">Versi</label>
                    <div class="controls inputPadding">
                       <input type="text" id="inputVersi" name="inputVersi" placeholder="" disabled>
                    </div>
                </div>

                 <div class="control-group">
                    <label class="control-label" for="isAktif">Aktif</label>
                    <div class="controls inputPadding">
                        <input type="checkbox" name="isAktif" id="isAktif" disabled>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label" for="inputUnitInstalasiAsal">Unit Instalasi Asal</label>
                    <div class="controls inputPadding">
                        <select name="inputUnitInstalasiAsal" id="inputUnitInstalasiAsal" disabled>
                            <?php
                            echo '<option value=" ">...</option>';
                            foreach ($listunitinstalasi->result() as $row) {
                                echo '<option value="'.$row->MINS_KODE.'">'.$row->MINS_KODE.' - '.$row->MINS_NAMA.'</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label" for="inputKodeAlat">Kode Alat</label>
                    <div class="controls inputPadding">
                       <input type="text" id="inputKodeAlat" name="inputKodeAlat" placeholder="" disabled>
                    </div>
                </div>
        </div>      
    </div>
    <br>
    <div class="control-group">
        <center>
            <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
            <button type="button" class="btn" id="btn-reset" onclick="clearForm();" disabled>Reset</button>
            <button type="reset" class="btn btn-danger" id="btn-batal" onclick="nonaktif('');"   disabled>Batal</button>
        </center>
    </div>
</form>
    
	
<div class="bs-docs-example">
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Kode Vendor</th>
                <th>Nama Vendor</th>
                <th>Kode Unit Instalasi</th>
                <th>Unit Instalasi</th>
                <th>Versi</th>
                <th>Aktif</th>
                <th>Kode Unit Instalasi Asal</th>
                <th>Unit Instalasi Asal</th>
                <th>Kode Alat</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($devicetpoct)) {
                foreach ($devicetpoct->result() as $row) {
                    if ($row->MDP_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
                    echo '<td>' . $row->MDP_KODE . '</td>';
                    echo '<td>' . $row->MDP_NAMA . '</td>';
                    echo '<td>' . $row->MST_VENDOR_APP_MVA_KODE . '</td>';
                    echo '<td>' . $row->MVA_NAMA . '</td>';
                    echo '<td>' . $row->MST_UNIT_INST_MINS_KODE . '</td>';
                    echo '<td>' . $row->NAMA_INSTALASI . '</td>';
                    echo '<td>' . $row->MDP_SW_VERSION . '</td>';
                    echo '<td>' . $isaktif . '</td>';
                    echo '<td>' . $row->MST_UNIT_INST_MINS_KODE_ASAL . '</td>';
                    echo '<td>' . $row->NAMA_INSTALASI_ASAL . '</td>';
                    echo '<td>' . $row->MDP_KODE_ALAT . '</td>';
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
       
        disableForm('formMstDevicePoct');
        $("#btn-submit").prop('disabled', true);
        $("#btn-reset").prop('disabled', true);
        $("#btn-batal").prop('disabled', true);
        $('#aksi').val('create');
        
        oTable=$('#list-data').DataTable({
            "aLengthMenu": [[5, 10, 25, 50, 100], [5, 10, 25, 50, 100]],
            "sDom": "<'row-fluid'<'span6'l><'span6'f>r>t<'row-fluid'<'span6'i><'span6'p>>",
            "sPaginationType": "full_numbers",
            "iDisplayLength": 10,
            "sWrapper": "dataTables_wrapper form-inline",
            "processing": true, //Feature control the processing indicator.
        });
    
        $('#inputVendorAplikasi').select2({
            width: $('#inputVendorAplikasi').width() + 5
        });    

        $('#inputUnitInstalasi').select2({
            width: $('#inputUnitInstalasi').width() + 5
        });    

        $('#inputUnitInstalasiAsal').select2({
            width: $('#inputUnitInstalasiAsal').width() + 5
        });  

        $('#cekNama').select2({
            width: $('#cekNama').width() + 5
        });

        $('#cekVendor').select2({
            width: $('#cekVendor').width() + 5
        });

        $('#cekUnitAsal').select2({
            width: $('#cekUnitAsal').width() + 5
        });  

        

        $(document).on("click", "button#btn-tambah", function() {
            
            enableForm('formMstDevicePoct');
            clearForm();
            $('#inputKode').val('');
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_device_poct/get_new_code'); ?>",
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(str['devKode']);             
                }
            });
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            $("#inputKode").prop('readonly', true);
            $('#aksi').val('create');
            
        });
        
        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('formMstDevicePoct');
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
                        url: "<?php echo site_url('master/mst_device_poct/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/mst_device_poct'); ?>";
                        }
                    });
                }
            }
        });
				
               
        
        $('#list-data tbody').on('click', 'tr',function() {
            var id = oTable.row( this ).data();
            disableForm('formMstDevicePoct');
		    $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_device_poct/get_form_values'); ?>",
                data: {id : id[0]},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id[0]);               
                    $('#inputNama').val(str['devNama']);
                    $('#inputVendorAplikasi').select2('val',str['venKode']);
                    $('#inputUnitInstalasi').select2('val',str['instKode']);
                    $('#inputUnitInstalasiAsal').select2('val',str['instAsalKode']);
                    $('#inputKodeAlat').val(str['devKodeAlat']);
                    $('#inputVersi').val(str['devVersi']);
                    if(str.isAktif == 1) {
                        $('#isAktif').prop('checked',true);
                    } else {
                        $('#isAktif').prop('checked',false);
                    }

                    
                   
                }
            });
        });

        
        
        $(document).on('click', '#refresh', function() {
            window.location.href = "<?php echo site_url('master/mst_device_poct'); ?>"; 
        });
    });

    $('#buttonCariNomorSurat').on('click', function () {
            load_dataFilter();
    });

    function load_dataFilter() {
        
        oTable = $('#list-data').DataTable({ 
        "destroy": true,
        "aLengthMenu": [[5, 10, 25, 50, 100], [5, 10, 25, 50, 100]],
        "sDom": "<'row-fluid'<'span6'l><'span6'f>r>t<'row-fluid'<'span6'i><'span6'p>>",
        "sPaginationType": "full_numbers",
        "iDisplayLength": 10,
        "sWrapper": "dataTables_wrapper form-inline",
        "processing": true,
        "ajax": {
                    "url": "<?php echo site_url('master/mst_device_poct/load_filterdevice'); ?>",
                    "type": "post",
                    "data": function(d){
                        var frm_data =  $('#formSearch').serializeArray();
                        $.each(frm_data, function(key, val){
                            d[val.name] = val.value;
                        });
                     },
                    "dataType": 'json',
                },
        "columnDefs": [
            { 
                "targets": [ -1 ], //last column
                "orderable": false, //set not orderable
            },
        ],

        });
    }
		
    function cekNamaAction() {
            var checkBox = document.getElementById("checkboxNama");

            if (checkBox.checked == true){
                $("#cekNama").prop('disabled', false);
            } else {
                  $("#cekNama").prop('disabled', true);
                  $('#cekNama').select2('val','');
            }
        }
    function cekVendorAction() {
        var checkBox = document.getElementById("checkboxVendor");

        if (checkBox.checked == true){
            $("#cekVendor").prop('disabled', false);
        } else {
              $("#cekVendor").prop('disabled', true);
              $('#cekVendor').select2('val','');
        }
    }
    function cekUnitAsalAction() {
        var checkBox = document.getElementById("checkboxUnitAsal");

        if (checkBox.checked == true){
            $("#cekUnitAsal").prop('disabled', false);
        } else {
              $("#cekUnitAsal").prop('disabled', true);
              $('#cekUnitAsal').select2('val','');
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
       
    function clearForm() {
        $('#inputNama').val('');
        $('#inputVendorAplikasi').select2('val','');
        $('#inputUnitInstalasi').select2('val','');
        $('#inputUnitInstalasiAsal').select2('val','');
        $('#inputKodeAlat').val('');
        $('#inputVersi').val('');
        $('#isAktif').prop('checked',false);
         
    }

    function nonaktif(){
        disableForm('formMstDevicePoct');
        $("#btn-submit").prop('disabled', true);
        $("#btn-reset").prop('disabled', true);
        $("#btn-batal").prop('disabled', true);
        clearForm();
        $('#inputKode').val('');
        
    }

    
    
  
</script>



