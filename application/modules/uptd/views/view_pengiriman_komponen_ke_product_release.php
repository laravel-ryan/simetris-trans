<!--part css-->
<style>
    /**********************
    * Styles for DataTable
    **********************/
    .ui-widget-header {
        font-weight: normal;
    }

    /*****END OF DATATABLE\'S STYLE***/
    h4{
        color: black;
    }
    .add-on{
        margin-top: 0px !important;
    }
    .td-title{
        width: 10%;
    }
    div.wrapper-judul{
        background-color: #333;
        color:#FFFFFF;
        margin: 0px;
        text-align: justify;
        width: 100%;
    }
    h4.judul{
        display: inline-block;
        margin: 10px;
        padding: 0px;
        color: #FFFFFF;
    }
    .center {
        text-align: center;
    }
    .input-medium{
       width: 80%;
    }
    .text-underline{
        text-decoration: line-through !important;
    }
    .col-full-border{
        border: 1px solid #cccccc;
        text-align: center;
        background-color: whitesmoke;
        font-weight: 700;
    }
 
    #listHasil th{
        border: 1px solid #ccc;
        text-align: center;
        background: lightblue;
        border-color: white;
    }
    .hasBorder {
        border: 1px solid #ccc;
        text-align: center;
        background: #ddd;
        border-color: white;
    }
    .modal-large{
        width: 80%;
    }
    .input-prepend .left-col {
        width: 120px;
        margin-bottom: 2px;
        text-align: left;
    }
</style>


<!--part loading-->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
    </div>
</div>

<!--part cari data-->
<div id="modalCariList" class=" modal hide fade modal-center modal-large" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-header btn-info">
        <button class="close " type="button" data-dismiss="modal" aria-hidden="true"><i class="icon-remove icon-white"></i></button>
        <h4 id="myModalLabel"  style="color: white;">PENCARIAN DATA PENGIRIMAN KOMPONEN KE PRODUCT RELEASE</h4>
    </div>
    <div class="modal-body">
        <div class="row-fluid">
            <form id="formListTransaksi" method="POST" class="form-inline">
                <div class="inputContainer">
                    <input type="checkbox" id="cbxListTglPeriksa">
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputCariTglAftap">Tanggal Aftap</label>
                        </span>
                        <div id="dateCariTglRegDonorAftap" class="input-append date tgl">
                            <input type="text" id="tglAwal" class="input-mini input-date date-masked" data-autoclose="true" data-format="dd-MM-yyyy" type="text" name="tglAwal" data-placement="bottom">
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                            </span>
                        </div>
                    </div>
                    <span>s/d</span>
                    <div id="dateCariTglRegDonorAftapAkhir" class="input-append date tgl" style="margin-top: -1px;">
                        <input type="text" id="tglAkhir" class="input-mini input-date date-masked" data-autoclose="true" data-format="dd-MM-yyyy" type="text" name="tglAkhir" data-placement="bottom">
                        <span class="add-on">
                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                        </span>
                    </div>
                </div>

                <div class="inputContainer">
                    <input type="checkbox" id="cbxNoRegister"/>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="noRegisterKirim">No. Register</label>
                        </span>
                        <input type="text" id="noRegisterKirim" name="noRegisterKirim">
                    </div>
                </div>
                <div class="inputContainer">
                    <input type="checkbox" id="cbxNoBarcode">
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="noBarcodeKirim">No. Barcode Kantong</label>
                        </span>
                        <input id="noBarcodeKirim" type="text" name="noBarcodeKirim">
                    </div>
                </div>
                <div class="inputContainer">                        
                    <div class="btn-group" style="margin-left: 16px;">
                        <button type="button" id="btnRefreshTransaksi" class="btn btn-success"><i class="icon-white icon-refresh"></i>Reresh</button>
                        <button type="button" id="btnCariTransaksi" class="btn btn-info"><i class="icon-white icon-search"></i>Cari</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="row-fluid well">
            <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
                <table id="tableListTransaksi" class="table table-hover" >
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>No. Register</th>
                            <th>Tgl&Jam Input</th> 
                            <th>Dikirim</th>
                            <th>Dicek</th> 
                            <th>Jumlah Item</th>                       
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button class="btn" data-dismiss="modal" aria-hidden="true"><i class=" icon-remove"></i>Tutup</button>
    </div>
</div>

<!--part transaksi-->
<div class="row-fluid">
    <span class="blinker right"><?php echo $kodeMapping['title_menu'] ?></span>
</div>
<br>
<div class="row-fluid">
    <div class="btn-group">
        <button type="button" id="btnModalCari" class="btn btn-info"><i class="icon-white icon-search"></i>Cari</button>
        <button type="button" id="btnTambah" class="btn btn-primary"><i class="icon-white icon-plus"></i>Tambah Baru</button>        
        <button type="button" id="btnSimpan" class="btn btn-success" disabled=""><i class="icon-white fa fa-floppy-o"></i>Simpan</button>
        <button type="button" id="btnBatal" class="btn btn-danger" disabled=""><i class="icon-white icon-remove"></i>Batal</button>
        <button type="button" id="btnUbah" class="btn btn-warning" disabled=""><i class="icon-white icon-edit"></i>Ubah</button>
        <button type="button" id="btnDownload" class="btn btn-info" disabled=""><i class="fa fa-print"></i> Cetak</button>
    </div>
</div>
<div class="row-fluid well" style="margin-bottom: 100px;" >
    <form id="formKirimKomponen" method="POST">
    <div class="row-fluid">
        <div>
         <div class="span9">
            </div>
            <div class="span3">
                <div class="btn-group right" style="margin-top: 6px; ">
                  
                </div>
            </div>
        </div>
        <div class=" ui-corner-all ui-helper-clearfix">
            <div class="span6">
                <table>
                    <tr>
                        <td><label >Tgl & Jam Pengiriman</label></td>
                        <td><input type="hidden" id="inputIdTransaksi" name="inputIdTransaksi" class="input-large" readonly="" value="" />
                            <input type="text" id="inputDatetimePeriksa" name="inputDatetimePeriksa" class="input-large" readonly="" value="" />
                        </td>
                    </tr>
                    <tr>
                        <td><label >No. Registrasi Pengiriman</label></td>
                        <td><input type="text" id="inputNoRegister" name="inputNoRegister" class="input-large" readonly=""/></td>
                    </tr>
                      
                </table>
            </div>
            <div class="span6">
                <table>
                   
                      <tr>
                        <td><label >Petugas Pengirim</label></td>
                        <td>  <select  id="inputKodePetugasPengiriman" name="inputKodePetugasPengiriman" required >
                            <option></option>
                            <?php
                            foreach ($namapegawai->result() as $row) {
                                 echo '<option value="'.$row->kode.'">'.$row->mpg_gelar_depan;
                                if ($row->mpg_gelar_depan != null) {
                                    echo ' ';
                                }
                                echo $row->mpg_nama.' '.$row->mpg_gelar_belakang.' - '.$row->mpg_nip.'</option>';
                            }
                            ?>
                            
                        </select> </td>
                    </tr>   
                     <tr>
                        <td><label >Dicek Oleh</label></td>
                        <td>  <select  id="inputKodePetugasPengecek" name="inputKodePetugasPengecek" required >
                            <option></option>
                            <?php
                            foreach ($namapegawai->result() as $row) {
                                 echo '<option value="'.$row->kode.'">'.$row->mpg_gelar_depan;
                                if ($row->mpg_gelar_depan != null) {
                                    echo ' ';
                                }
                                echo $row->mpg_nama.' '.$row->mpg_gelar_belakang.' - '.$row->mpg_nip.'</option>';
                            }
                            ?>
                            
                        </select> </td>
                    </tr> 
                </table>
            </div>
         </div>
    </div>
    <div class="row-fluid wrapper-judul" style="margin-top: 15px;margin-bottom: 15px;">
        <div class="span9">
           <h4 class="judul">DATA HASIL PENGOLAHAN KOMPONEN DARAH DAN STATUS KIRIM</h4>
        </div>
        <div class="span3">
            <div class="btn-group right" style="margin-top: 6px; ">
                <button type="button" id="btnAddForm" class="btn btn-info"  disabled="" ><i class="icon-white fa fa-plus"></i>Tambah</button>
            </div>
        </div>
    </div>
    <div class="form-inline" style="margin-top: -10px;">
        <label for="searchInput">Search</label>
        <input type="text" id="searchInput" name="searchInput" class="form-control input-lg" >
    </div>
   
    <div class="row-fluid">
        <div class=" ui-corner-all ui-helper-clearfix">
           <div class="span12">
                <table id="listHasil">
                <thead style="width: 100%;">
                    <tr>
                    <th class="center" style=" width:50px;"><label >No</label></th>
                    <th class="center" style="width: 120px;"><label >No Barcode</label></th>
                    <th class="center" style="width: 120px;"><label >No Kantong</label></th>
                    <th class="center" style="width: 120px;"><label >Tgl & Jam Aftap</label></th>
                    <th class="center" style="width: 80px;"><label >Durasi Aftap</label></th>
                    <th class="center" style="width: 120px;"><label >Tgl & Jam Olah</label></th>
                    <th class="center" style="width: 80px;"><label >Gol. Darah</label></th>
                    <th class="center" style="width: 200px;"><label >Komponen Darah</label></th>                   
                    <th class="center" style="width: 80px;"><label >Pemeriksaan Fisik Produk </label><input type="checkbox" id="checkfisik"></input></th>
                    <th class="center" style="width: 120px;"><label >Status</label></th>
                    <th class="center" style="width: 120px;"><label >Keterangan Reject</label></th>
                    <th class="center" style="width: 50px;"></th>
                    </tr>
                    
                </thead>   
                <tbody id="fieldForm">
                </tbody>
                </table>
            </div>

        </div>
       
    </div>
     </form>
</div>



<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global_pelayanan.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script>
// Declaration
   var optionStatusReject = '<option value="">...</option><option value="0">Kirim</option><option value="1">Reject</option>';
   var optionKetReject = '<?php
                                echo '<option value="">...</option>';
                                foreach ($ketReject->result() as $row) {
                                    echo '<option value="'.$row->kode.'">'.$row->nama.'</option>';
                                }
                            ?>'
   var formCount=0; var countFieldForm = formCount;var $tableListTransaksi = ''; var uniqueBarcode = [];
// Onload Function
   $(document).ready(function () {
        $('#cbxListTglPeriksa').prop('checked', true);
        $('#inputDatetimePeriksa').val( getServerDateTime());
        $('#tglAwal, #tglAkhir').val(getServerDate());
        $('.tgl ').datetimepicker({
            language: 'en',
            autoclose: true,
            format: 'dd-MM-yyyy',
            endDate: new Date(),
            pickTime: false,
            autoclose: true
        });
        $tableListTransaksi = $('#tableListTransaksi').DataTable({
            scrollY: false,
            scrollX: false,
            paging: true,
            pagingType: 'full_numbers',
            pageLength: 25,
            columns: [
                {data: null, name: 'no'},
                {data: 'no_dokumen_kirim', name: 'no_dokumen_kirim'},
                {data: 'tgl_dokumen_kirim', name: 'tgl_dokumen_kirim'},
                {data: 'pegawai_kirim', name: 'pegawai_kirim'},
                {data: 'pegawai_cek', name: 'pegawai_cek'},
                {data: 'jml_item', name: 'jml_item'},
            ],
            rowCallback: function (row, data, index) {
                var page_info = $tableListTransaksi.page.info();
                var start = page_info.start;
                var no = start + index + 1;
                $(row).find('td:eq(0)').html(no);
            }
        });
        $('#searchInput').on('input', function() {
        let searchTerm = $(this).val().toLowerCase().trim();

        // Iterate over each row in the table body
        $('#listHasil tbody tr').each(function() {
            let row = $(this);
            let noBarcode = row.find('input[name^="noBarcode"]').val().toLowerCase();
            let noKantong = row.find('input[name^="noKantong"]').val().toLowerCase();
            let goldar = row.find('input[name^="goldar"]').val().toLowerCase();
            let kompDarah = row.find('input[name^="kompDarah"]').val().toLowerCase();
            

            // Check if any of the columns match the search term
            if (
                noBarcode.includes(searchTerm) ||
                noKantong.includes(searchTerm) ||
                goldar.includes(searchTerm)||
                kompDarah.includes(searchTerm)
            ) {
                row.show(); // Show row if it matches
            } else {
                row.hide(); // Hide row if it doesn't match
            }
        });
    });
   });
// Action Function
    $(document).on('click', '#checkfisik', function () {
        if ($(this).is(':checked')) {
            $('.checkboxPeriksaFisik').prop('checked', true);
        } else {
            $('.checkboxPeriksaFisik').prop('checked', false);
        }
    });
    $(document).on('click', '#btnAddForm', function () {
        formBuilder();
    });
    $(document).on('click', '#btnTambah', function () {
        $('#btnTambah,#btnDownload').prop('disabled', true); 
        $('#btnAddForm, #btnSimpan,#btnBatal').prop('disabled', false); 
        countFieldForm = formCount;
        clear_form_default();     
        $('#inputDatetimePeriksa').val( getServerDateTime());
        uniqueBarcode = [];
    });
    $(document).on('click', '#btnBatal', function () {
        clear_form_default();
        $('#btnTambah').prop('disabled', false); 
        $('#btnAddForm, #btnSimpan,#btnBatal,#btnDownload').prop('disabled', true); 
        uniqueBarcode = [];
    });
    $(document).on('click', '#btnUbah', function () {
        $('#btnUbah,#btnTambah').prop('disabled', true);
        $('#btnAddForm,#btnSimpan,#btnBatal').prop('disabled', false); 
    });
    $(document).on('click', '#btnSimpan', function () {
        let kodePengirim = $('#inputKodePetugasPengiriman').val();
        let kodePengecek = $('#inputKodePetugasPengecek').val();
        if (!kodePengirim || !kodePengecek || kodePengirim === '0' || kodePengecek === '0') {
            bootbox.alert('Petugas tidak boleh kosong, silahkan dilengkapi.');
            return false;
        }
        $('#btnAddForm,#btnSimpan,#btnBatal').prop('disabled', true); 
        $('#btnTambah, #btnUbah,#btnDownload').prop('disabled', false); 
        save_data();
    });
    $(document).on('click', '#btnModalCari', function () {
        if ($('#cbxListTglPeriksa').is(':checked')) {
            $('#tglAwal, #tglAkhir').val(getServerDate());
        } else {
            $('#tglAwal, #tglAkhir').val('');
        }
        $('#modalCariList').modal('show');
    });
    $(document).on('change', '#cbxNoRegister', function () {
        if ($(this).is(':checked')) {
            $('#noRegisterKirim').focus();
        } else {
            $('#noRegisterKirim').val('');
        }
    });
    $(document).on('change', '#cbxNoBarcode', function () {
        if ($(this).is(':checked')) {
            $('#noBarcodeKirim').focus();
        } else {
            $('#noBarcodeKirim').val('');
        }
    });
    $(document).on('change', '#cbxListTglPeriksa', function () {
       if ($(this).is(':checked')) {
            $('#tglAwal, #tglAkhir').val(getServerDate());
        } else {
            $('#tglAwal, #tglAkhir').val('');
        }
    });
    $(document).on('change', '.statusReject', function (event) {
        var row = $(this).closest('tr');
        var isReject = $(row).find('.statusReject').val();

        if (isReject == '1') {
            $(row).find('.ketReject').prop('disabled', false);
        } else {
            $(row).find('.ketReject').val('');
            $(row).find('.ketReject').prop('disabled', true);
        }
    });
    $(document).on('focus', '#noRegisterKirim', function () {
        $('#cbxNoRegister').prop('checked', true);
    });
    $(document).on('focus', '#noBarcodeKirim', function () {
        $('#cbxNoBarcode').prop('checked', true);
    });
    $(document).on('click','#btnRefreshTransaksi',function(){
         $tableListTransaksi.clear().draw();
    });
    $(document).on('click', '#btnCariTransaksi', function(){
        search_data_transaksi();
    });
    $(document).on('click', '#btnDownload', function () {
        getExcelFile();
    });
// Table action
    $(document).on('click', '#tableListTransaksi tr', function () {
        var row = $(this).closest('tr');
        var data = $tableListTransaksi.row(row).data();
        var id = data.id;
        if (id) {
            autofill_form(data);
            $('#modalCariList').modal('hide');
            load_transaksi_detail(data.id);
         
        } else {
            bootbox.alert('Data tidak valid, silahkan refresh modal');
        }
        $('#btnUbah,#btnBatal,#btnDownload').prop('disabled', false);
        $('#btnTambah,#btnRemoveForm,#btnAddForm,#btnSimpan,#btnBatalSimpan').prop('disabled', true); 
    }); 
// Data Function
    function save_data(){
        var data = $('#formKirimKomponen').serialize();
        let kodePengirim = $('#inputKodePetugasPengiriman').val();
        let kodePengecek = $('#inputKodePetugasPengecek').val();
        if (!kodePengirim || !kodePengecek || kodePengirim === '0' || kodePengecek === '0') {
            bootbox.alert('Petugas tidak boleh kosong, silahkan dilengkapi.');
            return false;
        }
        
        $.ajax({
            url: "<?php echo site_url('uptd/pengiriman_komponen_ke_product_release/save_data') ?>",
            type: 'post',
            data: data,
            dataType: 'json',
            beforeSend: function () {
                $("#loading").modal('show');
            },
            success: function (response) {
                if (response['msg']) {
                    bootbox.alert(response['msg']);
                }
                if (response['id']){
                    $('#inputIdTransaksi').val(response['id']);
                    load_transaksi_detail(response['id']);
                    $('#inputNoRegister').val(response['idRegister']);
                }
            },
            complete: function () {
                $("#loading").modal('hide');
            }
        });
    }
    function search_data_transaksi() {        
        $.ajax({
            url: "<?php echo site_url('uptd/pengiriman_komponen_ke_product_release/search_kirim_komponen') ?>",
            type: "post",
            dataType: "json",
            data:$('#formListTransaksi').serialize(),
            beforeSend: function(){
                $("#loading").modal("show");
                 $tableListTransaksi.clear().draw();
            }
        }).done(function(response){
            $tableListTransaksi.rows.add(response['data']).draw();

        }).fail(function(){
            bootbox.alert("Gagal ambil data pengiriman labu darah");
        }).always(function(){
             $("#loading").modal("hide");
        });
    }
    function load_transaksi_detail(id){
        $.ajax({
            url: "<?php echo site_url('uptd/pengiriman_komponen_ke_product_release/get_detail_kirim_komponen') ?>",
            type: 'post',
            data: {
                id: id,
            },
            dataType: 'json',
            success: function (response) {
                if (response['valid']=== true) {
                    var countKey = parseInt(response['data'].length)-1;
                    formCount =0; uniqueBarcode= [];
                    for (var i = 0; i <= countKey; i++) {
                        formBuilder();
                        loadDataBuilder(response['data'][i], i+1);
                    }
                }
                if (response['msg']) {
                    bootbox.alert(response['msg']);
                }
            }
        });
    }
    function getPartialDataDarah(barcode,fieldID) {
        $.ajax({
            url: "<?php echo site_url('uptd/pengiriman_komponen_ke_product_release/getPartialDataDarah') ?>",
            type: 'post',
            data: {noBarcode:barcode},
            dataType: 'json',
            beforeSend: function () {
                $("#loading").modal('show');
            },
            success: function (response) {
                if (response['valid']=== true){
                    var statusRelease = response['data'][0]['STATUS_PRODUCT_RELEASE'] || response['data'][0]['status_product_release'];
                    if( statusRelease === 'BELUM RELEASE'){
                       var found = uniqueBarcode.includes(barcode);
                       if(!found){
                            uniqueBarcode.push(barcode);
                            $('#noKantong'+fieldID+'').val(response['data'][0]['tpld_kode_fisik']);
                            $('#tglAftap'+fieldID+'').val(response['data'][0]['tgl_penerimaan']);
                            if (response['data'][0]['tpld_durasi_aftap']){
                                $('#durasiAftap'+fieldID+'').val(response['data'][0]['tpld_durasi_aftap']+' menit');
                            }   
                            $('#tglOlah'+fieldID+'').val(response['data'][0]['tgl_olah_darah']);
                            $('#goldar'+fieldID+'').val(response['data'][0]['goldar_rhesus']);
                            $('#kompDarah'+fieldID+'').val(response['data'][0]['rjdrh_nama']);
                            $('#kodegoldar'+fieldID+'').val(response['data'][0]['goldar_kode']);  
                            $('#koderhesus'+fieldID+'').val(response['data'][0]['rhesus_kode']);  
                            $('#kodekompDarah'+fieldID+'').val(response['data'][0]['ref_jenis_darah_rjdrh_kode']); 
                       }else{
                            errField(fieldID, 'SUDAH DIINPUT');
                       }                      
                    }else{
                        errField(fieldID, statusRelease);
                    }
                  
                }else{
                   errField(fieldID,'Tidak Valid');
                }
                if (response['msg']) {
                    bootbox.alert(response['msg']);
                }

            },
            complete: function () {
                $("#loading").modal('hide');
            }
        });
    }
    function errField(fieldID, stringText){
        $('#noKantong'+fieldID+'').val(stringText);
        $('#tglAftap'+fieldID+'').val(stringText);
        $('#durasiAftap'+fieldID+'').val(stringText);                      
        $('#tglOlah'+fieldID+'').val(stringText);
        $('#goldar'+fieldID+'').val(stringText);
        $('#kompDarah'+fieldID+'').val(stringText);
        $('#periksaFisik'+fieldID+'').prop('checked',false);
        $('#statusReject'+fieldID+'').val('').trigger('change'); 
        $('#noKodeTransaksi'+fieldID+'').val(0);
        $('#kodegoldar'+fieldID+'').val('');
        $('#koderhesus'+fieldID+'').val('');
        $('#kodekompDarah'+fieldID+'').val('');
    }
// Other Function
    function autofill_form(data){
        $('#inputIdTransaksi').val(parseInt(data.id));
        $('#inputNoRegister').val(data.no_dokumen_kirim);
        $('#inputDatetimePeriksa').val(data.tgl_dokumen_kirim);
        $('#inputKodePetugasPengiriman').val(data.mst_pegawai_mpg_kode_kirim).trigger('change');
        $('#inputKodePetugasPengecek').val(data.mst_pegawai_mpg_kode_cek).trigger('change');
    }
    function loadDataBuilder(data = new Array(), id){
        if (data){  
            uniqueBarcode.push(data.dtkldu_kode_labu); 
            $('#noBarcode'+id+'').val(data.dtkldu_kode_labu);    
            $('#noKodeTransaksi'+id+'').val(data.dtkldu_id);
            (data.dtkldu_isperiksa === "1") ? $('#periksaFisik'+id+'').prop('checked',true) : $('#periksaFisik'+id+'').prop('checked',false);     
            $('#ketReject'+id+'').val(data.RALS_KODE);    
            $('#statusReject'+id+'').val(data.dtkldu_isreject).trigger('change');    
            $('#noKantong'+id+'').val(data.tpld_kode_fisik);    
            $('#tglAftap'+id+'').val(data.tgl_penerimaan);
            if (data.tpld2_durasi_aftap){
                $('#durasiAftap'+id+'').val(data.tpld2_durasi_aftap+' menit');
            }        
            $('#tglOlah'+id+'').val(data.tgl_olah_darah);     
            $('#goldar'+id+'').val(data.goldar_rhesus);              
            $('#kompDarah'+id+'').val(data.rjd_rdrh_nama);
            $('#kodegoldar'+id+'').val(data.goldar_kode);  
            $('#koderhesus'+id+'').val(data.rhesus_kode);  
            $('#kodekompDarah'+id+'').val(data.ref_jenis_darah_rjdrh_kode);

        }
    }
    function getDetailDataDarah(fieldID){
        var word = $('#noBarcode'+fieldID+'').val();
        var existsBefore = false;
        var existsAfter = false;

        // Check previous rows
        for (var i = 1; i < fieldID; i++) {
            var previousWord = $('#noBarcode' + i).val();
            if (previousWord === word) {
                existsBefore = true;
                break; 
            }
        }

        // Check next rows
        for (var j = fieldID + 1; j <= formCount; j++) {
            var nextWord = $('#noBarcode' + j).val();
            if (nextWord === word) {
                existsAfter = true;
                break; 
            }
        }

        // Log results
        if (existsBefore) {
            bootbox.alert("No Barcode "+word+" sudah diinput pada baris sebelumnya");
            $('#noBarcode'+fieldID+'').val('');
        }
        if (existsAfter) {
            bootbox.alert("No Barcode "+word+" sudah diinput pada baris setelahnya");
             $('#noBarcode'+fieldID+'').val('');
        }
        if (!existsBefore && !existsAfter) {
           if(word.length>9){
               var cleanBarcode = word;
               getPartialDataDarah(cleanBarcode, fieldID);
               $('#noBarcode'+fieldID+'').val(cleanBarcode);
            } 
        }
        
    }
    function getServerDateTime(){
        var serverDateTime = getServerDate()+' '+getServerTime();
        return serverDateTime;
    }
    function clear_form_default(){
        clear_form('formKirimKomponen');
        formCount =0;
        formBuilder(formCount);
    }
    function formBuilder(){
        formCount++;
        var newfield = '';
        newfield += '<tr id="field'+formCount+'" class="center"><td class="hasBorder">'+formCount+'</td>';
        newfield += '<td><input type="hidden" id="indexItem'+formCount+'" name="indexItem['+formCount+']" class="input-medium " value="'+formCount+'"/><input type="text" id="noBarcode'+formCount+'" name="noBarcode['+formCount+']" class="input-medium " oninput="getDetailDataDarah('+formCount+')"/>';
        newfield += '<input type="hidden" id="noKodeTransaksi'+formCount+'" name="noKodeTransaksi['+formCount+']" class="input-medium "  value="0"/><input type="hidden" id="isBatal'+formCount+'" name="isBatal['+formCount+']" class="input-medium " value="0"/></td>';
        newfield += '<td><input type="text" id="noKantong'+formCount+'" name="noKantong['+formCount+']" class="input-medium " readonly/></td>';
        newfield += '<td><input type="text" id="tglAftap'+formCount+'" name="tglAftap['+formCount+']" class="input-medium " readonly/></td>';
        newfield += '<td><input type="text" id="durasiAftap'+formCount+'" name="durasiAftap['+formCount+']" class="input-medium " readonly/></td>';
        newfield += '<td><input type="text" id="tglOlah'+formCount+'" name="tglOlah['+formCount+']" class="input-medium " readonly/></td>';
        newfield += '<td><input type="text" id="goldar'+formCount+'" name="goldar['+formCount+']" class="input-medium " readonly/>';
        newfield += '<input type="hidden" id="koderhesus'+formCount+'" name="koderhesus['+formCount+']" class="input-medium " readonly/>';
        newfield += '<input type="hidden" id="kodegoldar'+formCount+'" name="kodegoldar['+formCount+']" class="input-medium " readonly/></td>';
        newfield += '<td><input type="text" id="kompDarah'+formCount+'" name="kompDarah['+formCount+']" class="input-medium " readonly/>';
        newfield += '<input type="hidden" id="kodekompDarah'+formCount+'" name="kodekompDarah['+formCount+']" class="input-medium " readonly/></td>';
        newfield += '<td><input type="checkbox" id="periksaFisik'+formCount+'" name="periksaFisik['+formCount+']" class="input-medium checkboxPeriksaFisik"/></td>';      
        newfield += '<td>'+selectBuilder('statusReject['+formCount+']','statusReject'+formCount+'',  'input-medium statusReject', optionStatusReject )+'</td>'; 
        newfield += '<td>'+selectBuilder('ketReject['+formCount+']','ketReject'+formCount+'',  'input-medium ketReject', optionKetReject )+'</td>'; 
        // newfield += '<td><input type="text" id="ketReject'+formCount+'" name="ketReject['+formCount+']" class="input-medium " /></td>';
        newfield += '<td><button type="button" id="removeField'+formCount+'" name="removeField['+formCount+']" class="btn btn-danger" onclick="removeform('+formCount+')" ><i style="color:white;" class="icon-white icon-trash"></i></button></td> ';
        newfield += '</tr>';  
      
        if (formCount===1){
            $('#fieldForm').html(newfield);
        }else{
            var index = formCount-1;
            $('#field'+index+'').after(newfield);
        }
     
    }
    function removeform(id){
        var index = id-1;
        var trxID = $('#noKodeTransaksi'+id+'').val();
        $('#isBatal'+id+'').val(1);
        $('#field'+id+'').hide();
        // errField(id, '');
        // $('#noBarcode'+id+'').val('');
      
    }
    function selectBuilder(name, id, classes, option){
        var disabled = '';
        if (classes == 'input-medium ketReject') {
            disabled = 'disabled';
        }
        return '<select class="'+classes+'" name="'+name+'" id="'+id+'" '+disabled+'>'+option+'</select>';
    } 
    function getExcelFile(){
        var url = "<?php echo site_url('uptd/pengiriman_komponen_ke_product_release/load_data_excel') ?>" + "?noRegisterKirim=" +$('#inputNoRegister').val()+"&id="+$('#inputIdTransaksi').val();
        $.fileDownload(url, {
            preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
            failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>"
        });
        return false;
    }    
</script>