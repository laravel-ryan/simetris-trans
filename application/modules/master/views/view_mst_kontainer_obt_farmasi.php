<style type="text/css">
    fieldset{
        width: inherit;
    }
</style>

<h4>Manajemen Master Kontainer Obat Farmasi</h4>
<?php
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
<div class="btn-group">
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('501', 'A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('501', 'E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('501', 'D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<!-- <form class="well form-horizontal" method="post" id="thisForm" enctype='multipart/form-data' action="<?php echo site_url('master/Mst_kontainer_obt_farmasi/save'); ?>"> -->
<form class="well form-horizontal" method="post" id="thisForm" enctype='multipart/form-data' >
    <div class="row-fluid">
        <div class="span6">
        
            <div class="control-group">
                <label class="control-label"  for="inputKodeKon">Kode Kontainer</label>
                <div class="controls">
                    <input type="hidden" id="aksi" name="aksi" disabled>
                    <input type="text" maxlength="5" class="input-medium" id="inputKodeKon" name="inputKodeKon" placeholder="[KODE GUDANG] + [LABEL]" disabled required><i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="parentGudang">Kode Gudang</label>
                <div class="controls">
                    <?php showDropdownKontainerFarGudangP($attribut = 'class="input-small" id="parentGudang" name="parentGudang" placeholder="" disabled required style="width: 50%"'); ?>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="namaKontainer">Nama Kontainer</label>
                <div class="controls">
                    <input type="text" id="namaKontainer" name="namaKontainer" placeholder="" disabled required><i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="labelKontainer">Label Kontainer</label>
                <div class="controls">
                    <input type="text" maxlength="2" id="labelKontainer" name="labelKontainer" placeholder="" disabled required><i class="icon-asterisk"></i>
                </div>
            </div>
           
        </div>
        <div class="span6">	
            <div class="control-group">
                <label class="control-label" for="noUrutKon">No Urut</label>
                <div class="controls">
                    <input type="text" id="noUrutKon" name="noUrutKon" placeholder="" disabled required><i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="maxKontainer">Max Kontainer</label>
                <div class="controls">
                    <input type="text" id="maxKontainer" name="maxKontainer" placeholder="" disabled required><i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="isAktif">Aktif</label>
                <div class="controls">
                    <input type="radio" name="isAktif" id="isAktif" disabled value="1"/>Ya
                    <input type="radio" name="isAktif" id="isNonAktif" disabled value="0"/>Tidak
                </div>
            </div>            
        </div>
    </div>
    <div class="row-fluid">
        <div class="offset2">
            <div class="control-group">
                <div class="controls">
                    <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
                    <button type="reset" class="btn" id="btn-reset" disabled>Reset</button>
                    <button type="button" class="btn btn-danger" id="btn-batal" disabled>Batal</button>
                </div>
            </div>
        </div>
    </div>
</form>

<div class="bs-docs-example">
    <!-- <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button> -->
    <button class="btn btn-default" onclick="reload_table()" id="refresh" class="btn" style="margin-top: -10px;"><i class="glyphicon glyphicon-refresh"></i> Reload</button>

    <!-- tabel data -->
    <table id="table"  class="table table-bordered display" style="cursor: pointer;" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th style="text-align:center" widthwidth="10%">KODE Kontainer</th>
                <th style="text-align:center" widthwidth="10%">KODE Gudang</th>
                <th style="text-align:center" widthwidth="20%">Nama Gudang</th>
                <th style="text-align:center" widthwidth="25%">Nama Kontainer</th>
                <th style="text-align:center" widthwidth="20%">Label Kontainer</th>
                <th style="text-align:center" widthwidth="5%">No Urut</th>
                <th style="text-align:center" widthwidth="5%">Max isi</th>
                <th style="text-align:center" widthwidth="5%">Aktif?</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
        <tfoot>
            <tr>
                <th style="text-align:center" widthwidth="10%">KODE Kontainer</th>
                <th style="text-align:center" widthwidth="10%">KODE Gudang</th>
                <th style="text-align:center" widthwidth="20%">Nama Gudang</th>
                <th style="text-align:center" widthwidth="25%">Nama Kontainer</th>
                <th style="text-align:center" widthwidth="20%">Label Kontainer</th>
                <th style="text-align:center" widthwidth="5%">No Urut</th>
                <th style="text-align:center" widthwidth="5%">Max isi</th>
                <th style="text-align:center" widthwidth="5%">Aktif?</th>
            </tr>
        </tfoot>
    </table>
</div>


<script type="text/javascript">
    $(document).ready(function() {

        $('#parentGudang').select2({ width: $('#parentGudang').width() + 5});
        $('#parentGudang').val(null);

        $(document).on("click", "button#btn-tambah", function() {
            $('#parentGudang').val(null).trigger('change');
            clearForm('thisForm');

            enableForm('thisForm');
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
        
            // set aksi
            $('#aksi').val('create');
        });

        $(document).on("click", "button#btn-ubah", function() {
            if ($('#inputKodeKon').val() == '') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('thisForm');
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);

                // set aksi
                $('#aksi').val('update');
            }
        });

        $("#thisForm").submit(function (event) {
            var form = $('#thisForm')[0];
			var postData = new FormData(form);
            $.ajax({
                type: "POST",
                url: "<?php echo site_url('master/mst_kontainer_obt_farmasi/save'); ?>",
                data: postData,
                dataType: "json",
                enctype: 'multipart/form-data',
				processData: false,
				contentType: false,
            })
            .done(function (data) {
                if(data.status){
                    if(data.stsIns == 0){
                        alert('kode kontainer, sudah di gunakan');
                    }else if(data.stsIns == 1){
                        alert('Data berhasil di simpan');
                    }else if(data.stsIns == 2){
                        alert('Data berhasil di Update');
                    }
                   
                    $('#aksi').val('');
                    $('#parentGudang').val(null).trigger('change');
                    clearForm('thisForm');
                    disableForm('thisForm');
                }
            })
            .fail(function(jqXHR, textStatus) {
                alert('Ada ganguan pada aplikasi, silahkan refresh halaman')
		    })
            .always(function() {
                reload_table();
		    });

            event.preventDefault();
        });

        $(document).on("click", "button#btn-hapus", function() {
            if ($('#inputKode').val() == '') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#inputKodeKon").val();
                if (confirm('anda yakin ingin menghapus data ini?')) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id: kode},
                        url: "<?php echo site_url('master/mst_kontainer_obt_farmasi/del'); ?>",
                        success: function(){
                            $('#aksi').val('');
                            $('#parentGudang').val(null).trigger('change');
                            clearForm('thisForm');
                            disableForm('thisForm');
                            reload_table()
                        },error: function (jqXHR, textStatus, errorThrown){
                            alert('Error delete data, cek data chill');
                        }
                    });
                }
            }
        });

        $(document).on("click", "button#btn-batal", function() {
            clearForm('thisForm');
            disableForm('thisForm');

            $('#aksi').val('');
           
            $('#parentGudang').val(null).trigger('change');

            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);
        });


        $('#table tbody').on('click', 'tr', function () {
            $('#parentGudang').val(null).trigger('change');
            var id = table.row( this ).data();
            console.log(id);
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_kontainer_obt_farmasi/get_form_values'); ?>",
                data: {id: id[0]},
                dataType: 'json',
                success: function(str) {
                    console.log(str);
                    $('#inputKodeKon').val(id[0]);
                    $('#namaKontainer').val(str['namaKon']);
                    $('#labelKontainer').val(str['labelKon']);
                    $('#noUrutKon').val(str['noUrutKon']);
                    $('#maxKontainer').val(str['maxKon']);
                    
                    // isaktif
                    if (str.aktifKon == 1) {
                        $('#isAktif').prop('checked', true);
                        $('#isNonAktif').prop('checked', false);
                    }
                    if (str.aktifKon == 0) {
                        $('#isNonAktif').prop('checked', true);
                        $('#isAktif').prop('checked', false);
                    }

                    $('#parentGudang').val(str['kodeGd']);
                    $("#parentGudang").select2("val", str['kodeGd']);

                    disableForm('thisForm');
                    $("#btn-submit").prop('disabled', true);
                    $("#btn-reset").prop('disabled', true);
                    $("#btn-batal").prop('disabled', true);
                }
            });
        });

    });
</script>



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
        $("input:radio").removeAttr("checked");
        var group = document.getElementById(id);
        var inputs = group.querySelectorAll("input[type=text]");
        var selects = group.getElementsByTagName("select");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].value = '';
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].value = '';
        }
    }

    window.onload = disableForm('thisForm');
</script>



<!-- start tabel data -->
<script type="text/javascript">
    var table;

    $(document).ready(function() {
        //datatables
        table = $('#table').DataTable({ 

            "processing": true, //Feature control the processing indicator.
            "serverSide": true, //Feature control DataTables' server-side processing mode.
            "order": [], //Initial no order.

            // Load data for the table's content from an Ajax source
            "ajax": {
                "url": "<?php echo site_url('master/mst_kontainer_obt_farmasi/ajax_list')?>",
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


    });

    function reload_table() {
        table.ajax.reload(null,false); //reload datatable ajax 
    }


</script>