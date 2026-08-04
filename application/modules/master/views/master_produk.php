<h4>Manajemen Master Produk</h4>
<?php
$success = $this->session->flashdata('success');
$error = $this->session->flashdata('error');
if (!empty($success)) {
    ?>
    <script language="Javascript"> alert("<?php echo $success; ?>");</script>
    <?php
} if (!empty($error)) {
    ?>
    <script language="Javascript"> alert("<?php echo $error; ?>");</script>
    <?php
}
?>
<script type="text/javascript" src="<?php echo base_url('assets/js/sweetalert/sweetalert.min.js');?>"></script>
<!-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> -->
<style>
    .table a{
        color: #000000;
        text-decoration: none;
        font-style: normal;
    }
    .table a:hover{
        color: #0000FF; 
        text-decoration: none;
        font-style: normal;
    }
    
    .ClassProdukPly{
        background:orange;
    }
</style>
<div class="btn-group">
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo check_priviledge('502', 'A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo check_priviledge('502', 'E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo check_priviledge('502', 'D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" name="produk" method="post" id="formProduk" action="<?php echo site_url('master/mst_produk/save'); ?>">
    <div class="row-fluid">
        <div class="span5">
            <div class="control-group">
                <label class="control-label" for="inputKode">Kode</label>
                <div class="controls">
                    <input type="hidden" id="aksi" name="aksi" disabled>
                    <input type="text" id="inputKode" name="kode" placeholder="" disabled required><i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputNama">Nama</label>
                <div class="controls">
                    <input type="text" id="inputNama" name="nama" placeholder="" disabled required><i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputNamaIng">Nama di inggris</label>
                <div class="controls">
                    <input type="text" id="inputNamaIng" name="namaIng" placeholder="" disabled></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputDeskripsi">Kategori Pelayanan</label>
                <div class="controls">
                    <?php showDropdownKategori('name="pelayanan" id="pelayanan"'); ?><i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputParent">Parent</label>
                <div class="controls">
                    <?php showDropdownParent('name="parent" id="inputParent"' ); ?>
                    <!-- <select name="parent" id="inputParent" class=""><option value="0">...</option></select> -->
                    <!-- <input style="width: 206px;" type="text" class="parent" name="parent" id="inputParent" placeholder="Ketik no/nama produk" /> -->
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="tindakan"></label>
                <div class="controls">
                    <?php showDropdownTindakan(); ?>                    
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="tindakan">Tipe Tindakan</label>
                <div class="controls">
                    <?php showDropdownTipeTindakan(); ?>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="tindakan">Jenis Ketenaga Kerjaan</label>
                <div class="controls">
                    <?php showDropdownJenisKetenagakerjaan(); ?>
                </div>
            </div>
        </div>
        <div class="span4">
            <div class="control-group">
                <label class="control-label" for="isAktif">Aktif</label>
                <div class="controls">
                    <input type="radio" name="isAktif" id="isAktif" disabled value="1" disabled/>Ya
                    <input type="radio" name="isAktif" id="IsNonAktif" disabled value="0"disabled/>Tidak
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="tindakan">Formasi Tindakan</label>
                <div class="controls">
                        <?php showDropdownFormasiTindakan1(); ?>
                        
                </div>
            </div>

            <div class="control-group">
                <label class="control-label" for="tindakan">Waktu Tindakan</label>
                <div class="controls">
                    <?php showDropdownWaktuTindakan(); ?>
                    
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="tindakan">Kegiatan Logbook</label>
                <div class="controls">
                    <?php showDropdownKegiatanLogbook(); ?>
                    
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="tindakan">Komponen Tarif</label>
                <div class="controls">
                    <?php showDropdownKomponenTarif(); ?>
                    
                </div>
            </div>

        </div>
        <div class="span3">
            <div class="control-group">
                <label class="control-label" for="isGeneral">General</label>
                <div class="controls">
                    <input type="radio" name="isGeneral" id="isGeneral" disabled value="1" disabled/>Ya
                    <input type="radio" name="isGeneral" id="IsNonGeneral" disabled value="0" disabled/>Tidak
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="isGroup">Group</label>
                <div class="controls">
                    <input type="radio" name="isGroup" id="isGroup" disabled value="1" disabled/>Ya
                    <input type="radio" name="isGroup" id="IsNotGroup" disabled value="0" disabled/>Tidak
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="isManual">Manual Tarif</label>
                <div class="controls">
                    <input type="radio" name="isManual" id="isManual" disabled value="1" disabled/>Ya
                    <input type="radio" name="isManual" id="isNotManual" disabled value="0" disabled/>Tidak
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="isAdjustJSRS">Adjust Jasa RS</label>
                <div class="controls">
                    <input type="radio" name="isAdjustJSRS" id="isAdjustJSRS" disabled value="1" disabled/>Ya
                    <input type="radio" name="isAdjustJSRS" id="isNotAdjustJSRS" disabled value="0" disabled/>Tidak
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="isAdjustJSBHP">Adjust Jasa BHP</label>
                <div class="controls">
                    <input type="radio" name="isAdjustJSBHP" id="isAdjustJSBHP" disabled value="1" disabled/>Ya
                    <input type="radio" name="isAdjustJSBHP" id="isNotAdjustJSBHP" disabled value="0" disabled/>Tidak
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="isAdjustJSALAT">Adjust Jasa Alat</label>
                <div class="controls">
                    <input type="radio" name="isAdjustJSALAT" id="isAdjustJSALAT" disabled value="1" disabled/>Ya
                    <input type="radio" name="isAdjustJSALAT" id="isNotAdjustJSALAT" disabled value="0" disabled/>Tidak
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="isAdjustJSOperator">Adjust Jasa Operator</label>
                <div class="controls">
                    <input type="radio" name="isAdjustJSOperator" id="isAdjustJSOperator" disabled value="1" disabled/>Ya
                    <input type="radio" name="isAdjustJSOperator" id="isNotAdjustJSOperator" disabled value="0" disabled/>Tidak
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="isAdjustJSAnesthesi">Adjust Jasa Anesthesi</label>
                <div class="controls">
                    <input type="radio" name="isAdjustJSAnesthesi" id="isAdjustJSAnesthesi" disabled value="1" disabled/>Ya
                    <input type="radio" name="isAdjustJSAnesthesi" id="isNotAdjustJSAnesthesi" disabled value="0" disabled/>Tidak
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="isAdjustJSParamedik">Adjust Jasa Paramedik</label>
                <div class="controls">
                    <input type="radio" name="isAdjustJSParamedik" id="isAdjustJSParamedik" disabled value="1" disabled/>Ya
                    <input type="radio" name="isAdjustJSParamedik" id="isNotAdjustJSParamedik" disabled value="0" disabled/>Tidak
                </div>
            </div>
            
        </div>
    </div>
    <div class="row-fluid">
        <div class="offset5">
            <button type="submit" class="btn btn-success" id="btn-submit"  disabled>Simpan</button>
            <button type="reset" class="btn" id="btn-reset" disabled>Reset</button>
            <button type="button" class="btn btn-danger" id="btn-batal" disabled>Batal</button>
            <!-- <button type="button" class="btn btn-danger" id="btn-batal" onclick="nonaktif('');" disabled>Batal</button> -->
        </div>
    </div>
</form>

<div class="row-fluid">
    <div class="bs-docs-example span4">
        <h4>Kategori Pelayanan</h4>
        <table id="listPelayanan" class="table table-bordered" style="cursor: pointer;">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                </tr>
            </thead>
            <tbody id="bodyProdukPly">
                <?php
                echo '<tr id="idAllProduk" class="valuePly ClassProdukPly" onClick="getProdukPly()">';
                    echo '<td> - </td>';
                    echo '<td  class="text-center" >Tampilkan Semua Kategori</td>';
                echo '</tr>';

                if (!empty($kategoriPly)) {
                    foreach ($kategoriPly->result() as $row) {
                        echo '<tr id="' . $row->RKPL_KODE . '" class="valuePly" onClick="getProdukPly(' . $row->RKPL_KODE . ')">';
                        echo '<td>' . $row->RKPL_KODE . '</td>';
                        echo '<td>' . $row->RKPL_NAMA . '</td>';
                        echo '</tr>';
                    }
                }
                ?>
            </tbody>
        </table>
        <form id="formPelayanan" method="post" action="<?php echo site_url("master/mst_produk/get_produk_by_ply"); ?>">
            <input type="hidden" name="idPelayanan" id="idPelayanan" value="">
        </form>
        
    </div>
    <div class="bs-docs-example span8">
        <!-- <button class="btn btn-default" onclick="reload_table()"><i class="glyphicon glyphicon-refresh"></i> Reload</button>
        <br>
        <br> -->
        <!-- data table -->
        <table id="table"  class="table table-bordered display" style="cursor: pointer;" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Name</th>
                    <th>Active</th>
                    <th>Kategori Pelayanan</th>
                    <th>Kategori Tindakan</th>
                </tr>
            </thead>
            <tbody>
            </tbody>

            <tfoot>
            <tr>
                <th>Kode</th>
                <th>Name</th>
                <th>Active</th>
                <th>Kategori Pelayanan</th>
                <th>Kategori Tindakan</th>
            </tr>
            </tfoot>
        </table>
    </div>
</div>

<script type="text/javascript">
    var save_method; //for save method string
    var table;

    $(document).ready(function() {

        //datatables
        table = $('#table').DataTable({ 

            "processing": true, //Feature control the processing indicator.
            "serverSide": true, //Feature control DataTables' server-side processing mode.
            "order": [], //Initial no order.

            // Load data for the table's content from an Ajax source
            "ajax": {
                "url": "<?php echo site_url('master/mst_produk/ajax_list')?>",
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

        //datepicker
        $('.datepicker').datepicker({
            autoclose: true,
            format: "yyyy-mm-dd",
            todayHighlight: true,
            orientation: "top auto",
            todayBtn: true,
            todayHighlight: true,  
        });

        //set input/textarea/select event when change value, remove class error and remove text help block 
        $("input").change(function(){
            $(this).parent().parent().removeClass('has-error');
            $(this).next().empty();
        });
        $("textarea").change(function(){
            $(this).parent().parent().removeClass('has-error');
            $(this).next().empty();
        });
        $("select").change(function(){
            $(this).parent().parent().removeClass('has-error');
            $(this).next().empty();
        });

    });

    function reload_table()
    {
        table.ajax.reload(null,false); //reload datatable ajax 
    }
</script>

<script type="text/javascript">
    $(document).ready(function() {
        // clearForm('formProduk');
        $('#jenisKetenagaKerjaan').select2({ width: $('#jenisKetenagaKerjaan').width() + 5});
        $('#kegiatanLogbook').select2({ width: $('#kegiatanLogbook').width() + 5});

        //#for pagination
        var options = {
            optionsForRows : [10,20,50],
            rowsPerPage : 5,
            firstArrow : (new Image()).src="<?php echo base_url('assets/img/firstBlue.gif'); ?>",
            prevArrow : (new Image()).src="<?php echo base_url('assets/img/prevBlue.gif'); ?>",
            lastArrow : (new Image()).src="<?php echo base_url('assets/img/lastBlue.gif'); ?>",
            nextArrow : (new Image()).src="<?php echo base_url('assets/img/nextBlue.gif'); ?>",
            topNav : false
        }
        $('table#list-data').tablePagination(options);

        //#AKSI BUTTON TAMBAH
        $(document).on("click", "button#btn-tambah", function() {
            $('#jenisKetenagaKerjaan').val(null).trigger('change');
            $('#kegiatanLogbook').val(null).trigger('change');

            // remove disabled properties
            enableForm('formProduk');
            clearForm('formProduk');
           
                       
            $('#inputKode').prop('readonly', false);
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);

            $('#inputParent').select2("enable", true);
            $('#aksi').val('create');
        });

        //#AKSI BUTTON UBAH
        $(document).on("click", "button#btn-ubah", function() {
            if ($('#inputKode').val() =='') {
                alert('Pilih dahulu data yang akan diubah');
            }else{
                enableForm('formProduk');
                $('#inputKode').prop('readonly', true);
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);

                //set aksi
                $('#aksi').val('update');
            }
        });

        //AKSI HAPUS
        $(document).on("click", "button#btn-hapus", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#inputKode").val();
                if(confirm('anda yakin ingin menghapus data ini?')) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id: kode},
                        url: "<?php echo site_url('master/mst_produk/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/mst_produk'); ?>";
                        }
                    });
                }
            }
        });

        //#BATAL UBAH
        $(document).on("click", "button#btn-batal", function() {
            clearForm('formProduk');
            disableForm('formProduk');
            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);
        });


        //#SELECT TABEL DATA
        $('#table tbody').on('click', 'tr', function () {
            $('#jenisKetenagaKerjaan').val(null).trigger('change');
            $('#kegiatanLogbook').val(null).trigger('change');
            var id = table.row( this ).data();
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_produk/get_form_values'); ?>",
                data: {id: id[0]},
                dataType: 'json',
                success: function(str) {
                    $('#inputKode').val(id[0]);
                    $('#inputNama').val(str['nama']);
                    $('#inputNamaIng').val(str['namaIng']);

                    $('#tindakan').val(str['tindakan']); //dropdown
                    $('#pelayanan').val(str['pelayanan']);
                    $('#inputParent').val(str['parent']);
                    // formasi tindakan
                    $('#formasiTindakan1').val(str['formasiTindakan1']);
                    $('#tipeTindakan').val(str['tipeTindakan']);
                    $('#jenisKetenagaKerjaan').val(str['jenisKetenagaKerjaan']);
                    $("#jenisKetenagaKerjaan").select2("val", str['jenisKetenagaKerjaan']);

                    $('#waktuTindakan').val(str['waktuTindakan']);
                    $('#kegiatanLogbook').val(str['kegiatanLogbook']);
                    $("#kegiatanLogbook").select2("val", str['kegiatanLogbook']);
                    $('#komponenTarif').val(str['komponenTarif']);

                    // statusis Aktif
                    if(str['isAktif']  == 1) {
                        $('#isAktif').prop('checked', true); 
                        $('#IsNonAktif').prop('checked', false); 
                    } else {
                        $('#isAktif').prop('checked', false);
                        $('#IsNonAktif').prop('checked', true);
                    }
                    // statusis General
                    if(str['isGeneral']  == 1) {
                        $('#isGeneral').prop('checked', true); 
                        $('#IsNonGeneral').prop('checked', false); 
                    } else {
                        $('#isGeneral').prop('checked', false);
                        $('#IsNonGeneral').prop('checked', true);
                    }
                    // statusis Group
                    if(str['isGroup']  == 1) {
                        $('#isGroup').prop('checked', true); 
                        $('#IsNotGroup').prop('checked', false); 
                    } else {
                        $('#isGroup').prop('checked', false);
                        $('#IsNotGroup').prop('checked', true);
                    }
                    // statusis Manual Tarif
                    if(str['isManual']  == 1) {
                        $('#IsYesAktif').prop('checked', true); 
                        $('#isNotManual').prop('checked', false); 
                    } else {
                        $('#IsYesAktif').prop('checked', false);
                        $('#isNotManual').prop('checked', true);
                    }
                    // statusis Adjust Jasa RS
                    if(str['isAdjustJSRS'] == 1) {
                        $('#isAdjustJSRS').prop('checked', true); 
                        $('#isNotAdjustJSRS').prop('checked', false); 
                    } else {
                        $('#isAdjustJSRS').prop('checked', false);
                        $('#isNotAdjustJSRS').prop('checked', true);
                    }
                    // statusis Adjust Jasa BHP
                    if(str['isAdjustJSBHP'] == 1) {
                        $('#isAdjustJSBHP').prop('checked', true); 
                        $('#isNotAdjustJSBHP').prop('checked', false); 
                    } else {
                        $('#isAdjustJSBHP').prop('checked', false);
                        $('#isNotAdjustJSBHP').prop('checked', true);
                    }
                    // statusis Adjust Jasa Alat
                    if(str['isAdjustJSALAT'] == 1) {
                        $('#isAdjustJSALAT').prop('checked', true); 
                        $('#isNotAdjustJSALAT').prop('checked', false); 
                    } else {
                        $('#isAdjustJSALAT').prop('checked', false);
                        $('#isNotAdjustJSALAT').prop('checked', true);
                    }
                    // statusis Adjust JSOperator
                    if(str['isAdjustJSOperator'] == 1) {
                        $('#isAdjustJSOperator').prop('checked', true); 
                        $('#isNotAdjustJSOperator').prop('checked', false); 
                    } else {
                        $('#isAdjustJSOperator').prop('checked', false);
                        $('#isNotAdjustJSOperator').prop('checked', true);
                    }
                    // statusis Adjust JSAnesthesi
                    if(str['isAdjustJSAnesthesi'] == 1) {
                        $('#isAdjustJSAnesthesi').prop('checked', true); 
                        $('#isNotAdjustJSAnesthesi').prop('checked', false); 
                    } else {
                        $('#isAdjustJSAnesthesi').prop('checked', false);
                        $('#isNotAdjustJSAnesthesi').prop('checked', true);
                    }
                    // statusis Adjust JSParamedik
                    if(str['isAdjustJSParamedik'] == 1) {
                        $('#isAdjustJSParamedik').prop('checked', true); 
                        $('#isNotAdjustJSParamedik').prop('checked', false); 
                    } else {
                        $('#isAdjustJSParamedik').prop('checked', false);
                        $('#isNotAdjustJSParamedik').prop('checked', true);
                    }

                    // clearForm('formProduk');
                    disableForm('formProduk');
                    $("#btn-submit").prop('disabled', true);
					$("#btn-reset").prop('disabled', true);
					$("#btn-batal").prop('disabled', true);

                    $('#inputParent').select2("enable", false);
                }
            });
        });
        
        //#AKSI BUTTON REFRESH
        $(document).on('click', '#refresh', function() {
            // window.location.href = "<?php echo site_url('master/mst_produk'); ?>";
            table.ajax.reload(null,false); //reload datatable ajax 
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
		for (var i = 0; i < group.elements.length; i++){
           if ('submit' != group.elements[i].type && 'reset' != group.elements[i].type && 'radio' != group.elements[i].type){
               group.elements[i].checked = false;
               group.elements[i].value = '';
               group.elements[i].selectedIndex = 0;
           }
       }
    }

    function getProdukPly(keys) {
        
        $('#listPelayanan>tbody>tr.ClassProdukPly').removeClass('ClassProdukPly');
        //datatables
        var url ;
        if(keys=='' || keys == null){
            url ="<?php echo site_url('master/mst_produk/ajax_list')?>";
            $('#idAllProduk').addClass("ClassProdukPly");
        }else{
            url ="<?php echo site_url('master/mst_produk/ajax_list2/')?>"+ keys;
            $('#'+keys).addClass("ClassProdukPly");
           
        }

        table = $('#table').DataTable({ 
        "destroy": true,
        "processing": true, //Feature control the processing indicator.
        "serverSide": true, //Feature control DataTables' server-side processing mode.
        "order": [], //Initial no order.

        // Load data for the table's content from an Ajax source
        "ajax": {
            "url": url,
            "type": "POST",
            // "data": {key : key},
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

    window.onload = disableForm('formProduk');
</script>

<script>

    // function save()
    // {
    //     // console.log($('#formProduk').serialize());
    //     url = "<?php //echo site_url('master/mst_produk/save')?>";
    //     $.ajax({
    //         url : url,
    //         type: "post",
    //         data: $('#formProduk').serialize(),
    //         dataType: "JSON",
    //         success: function(data)
    //         {   
    //             console.log(data);
    //             if(data.status) //if success close modal and reload ajax table
    //             {
    //                 reload_table();
    //                 swal("Poof! Yur data success full saved", {
    //                   icon: "success",
    //                 });
    //             }
    //             else
    //             {
    //                 swal("Please filled data has be required", {
    //                   icon: "warning",
    //                 });
    //             }

    //         },
    //         error: function (jqXHR, textStatus, errorThrown)
    //         {
                
    //         }
    //     });
    // }


</script>
<!-- di sublim cek_hapus -->
