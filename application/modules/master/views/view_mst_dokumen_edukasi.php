<style type="text/css">
      div.wrapper-judul{
        background-color: #333;
        color:#FFFFFF;
        margin: 0px;
        text-align: justify;
        width: 100%;
    }
     div.wrapper-header{
        background-color: #0088cc;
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
    .file-folder{
        font-size: 15px;
        color: #f89406;
    }
    .file-text{
        font-size: 20px;
        color: #3b78e5;;
    }
    .file-video{
        font-size: 20px;
        color: #044014;
    }
    .back-action{
         font-size: 15px;
        padding-left: 7px;
        color: #ffffff;
        text-align: center;
    }
    .header-style-file{
        padding-top: 7px;
        display: inline-block;
        padding-left: 10px;
        font-size: 12px;
        /*font-weight: bold;*/
    }
    .cursor-on{cursor: pointer;}
    div#s2id_inputUnit {
        width: 100%!important;
    }
    div#s2id_instalasi {
        width: 100%!important;
    }
</style>
<h4>Manajemen Master Dokumen Edukasi</h4>
<br>
<div class="row-fluid">
    <div class="btn-group">
        <button type="button" id="btnTambah" class="btn btn-primary"><i class="icon-white icon-plus"></i>Tambah Baru</button>        
        <button type="button" id="btnSimpan" class="btn btn-success" disabled="" ><i class="icon-white fa fa-floppy-o"></i>Simpan</button>
        <button type="button" id="btnBatal" class="btn btn-danger" disabled=""><i class="icon-white icon-remove"></i>Batal</button>
        <button type="button" id="btnUbah" class="btn btn-warning" disabled=""><i class="icon-white icon-edit"></i>Ubah</button>
    </div>
</div>
<div class="row-fluid well" >
    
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
            <form id="formDokumenEdukasi" method="POST" enctype="multipart/form-data">
            <div class="span6">
                <table>
                    <tr>
                        <td><label >Nama</label></td>
                        <td><input type="hidden" id="idTransaksi" name="idTransaksi" class="input-large" readonly="" value="" />
                            <input type="hidden" id="oldFileName" name="oldFileName" class="input-large" readonly="" value="create" />
                            <input type="hidden" id="aksi" name="aksi" class="input-large" readonly="" value="create" />
                            <input type="text" id="nama" name="nama" class="input-large" required="" />  </td>
                    </tr> 
                    <tr>
                        <td><label >Unit</label></td>
                        <td><?php showDropdownListUnit();?></td>
                    </tr>
                    <tr>
                        <td><label >Unit Instalasi</label></td>
                        <td><?php showDropdownInstalasi(); ?></td>
                    </tr>  
                </table>
            </div>
            <div class="span6">
                <table> 
                    <tr>
                        <td><label >Parent</label></td>
                        <td><select id="parent" name="parent" class="input-large"></select>  </td>
                    </tr>   
                    <tr>
                        <td><label >Jenis</label></td>
                        <td><select id="jenisFile"><option value="0">File Folder</option><option value="1">File</option></select>   </td>
                    </tr>   
                    <tr id="uploadFile">
                        <td><label >File</label></td>
                        <td><input type="file" id="namaFile" name="namaFile" class="input-large" accept=".pdf,video/*,.jpg, .png"/>   </td>
                    </tr>   
                    
                    
                </table>
            </div>
            </form>
         </div>
    </div>
</div>
<div class="row-fluid well" style="margin-top: 15px;" >

      <div class="row-fluid wrapper-judul" style="margin-top: 15px;margin-bottom: 15px;">
        <div class="span12">
           <h4 class="judul">Kumpulan Dokumen Edukasi</h4>
        </div>

    </div>
    <div class="row-fluid">
        <div class="span12">
            <div style="background-color:white;">
                <div class="row-fluid wrapper-header"><div class="header-style-file"  id="back" ></div><div class="header-style-file"  id="address" ></div></div>   
                <table class="table table-hover">
                    <thead>
                        <th>Name</th>
                        <th>Date Modified</th>
                        <th>Type</th>
                        <th>Information</th>
                        <th>Action</th>
                    </thead>
                    <tbody id="listDokumen">
                    </tbody>
                    
                </table>
            </div>
        </div>
    </div>
</div>    

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
    </div>
</div>
<div id="myModal" class="modal hide">
    <div class="modal-header btn-warning">
        <h3>Perhatian</h3>
    </div>
    <div class="modal-body" id="warning-msg">

    </div>
    <div class="modal-footer notifikasi">  
        <a class="btn btn-danger" id="hapusData">Hapus Data</a>   
        <a class="btn " data-dismiss="modal">Batalkan</a>
    </div>
</div>      
<script type="text/javascript">
    var formCount=0; var list =[]; var currentFolder = 0;  var currentFolderName = ['Home > ']; 
    $(document).ready(function () {
        $('#inputUnit').select2();
        $('#instalasi').select2();
        $('#address').empty().html(' <p>'+arrayToString(currentFolderName)+'</p>');
        freshPageData();
        checkJenisInputan();
        $("#btnSimpan").click(function (event) {           
            event.preventDefault();
            sendForm();
            $('#btnTambah').prop('disabled', false); 
            $('#btnSimpan, #btnUbah,#btnBatal').prop('disabled', true);
        });
        $('#btnTambah').click(function (event) {
            $('#btnSimpan,#btnBatal').prop('disabled', false); 
            $('#btnTambah').prop('disabled', true);
            clearForm();
            $('#jenisFile').val(0).change();
            checkJenisInputan();
        });
         $('#btnUbah').click(function (event) {
            $('#btnSimpan,#btnBatal').prop('disabled', false); 
            $('#btnTambah,#btnUbah').prop('disabled', true);
        });
        $('#hapusData').click(function (event) {
            $('#myModal').modal('hide');
            sendForm();
            clearForm();
            $('#jenisFile').val(0).change();
            checkJenisInputan();
            $('#btnTambah').prop('disabled', false); 
            $('#btnSimpan, #btnUbah,#btnBatal').prop('disabled', true);
        });
        $('#btnBatal').click(function (event) {
            clearForm();
            $('#btnTambah').prop('disabled', false); 
            $('#btnSimpan,#btnBatal,#btnUbah').prop('disabled', true); 
            $('#jenisFile').val(0).change();
            checkJenisInputan();
        });
        $('#jenisFile').change(function (event) {            
            checkJenisInputan();
        });
    });
    function arrayToString(dt){
        str = '';
        dt.forEach(function (item, index) {
           str += item;
        });
        return str;
    }
    function sendForm(){
        var form = $('#formDokumenEdukasi')[0];
        var data = new FormData(form);
        $.ajax({
            type: "POST",
            enctype: 'multipart/form-data',
            url: "<?php echo site_url('master/mst_dokumen_edukasi/save') ?>",
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            timeout: 600000,
            dataType: 'json',
            success: function (data) {
                console.log("SUCCESS : ", data);
                if (data['msg']) {
                   bootbox.alert(data['msg']);
                }
                freshPageData();
            },
            error: function (e) {
                console.log("ERROR : ", e);
                if (data['msg']) {
                   bootbox.alert(data['msg']);
                }

            }
        });
    }
    function checkJenisInputan(){
        var kode = parseInt($('#jenisFile').val());
        if(kode == 0){$('#uploadFile').hide();$('#namaFile').val('');}else{$('#uploadFile').show();}
        var idtrx = $('#idTransaksi').val();
        if(idtrx){if(kode == 0){$('#jenisFile').prop('disabled', true);}else{$('#jenisFile').prop('disabled', false);}
        }else{$('#jenisFile').prop('disabled', false);}
    }
    function freshPageData(){
        loadDokumenAll();
        optionFolder();
    }
    function listBuilder(data){
        formCount++;
        var index = formCount-1;
        var newfield = '';
        var show = '';
        if (parseInt(data.PARENT) !== currentFolder){
            show = 'hide';
        }
        newfield += '<tr id="field'+formCount+'" class="'+show+' dtFile" data-parent="'+data.PARENT+'" data-counter="'+formCount+'" >';
        newfield += '<td>'+fileType(data,formCount)+'</td>';
        newfield += '<td>'+data.TGL_UPDATE+'</td>';
        newfield += '<td>'+data.JENIS_FILE+'</td>';
        if(data.NAMA_UNIT && data.NAMA_INSTALASI){
            newfield += '<td>'+data.NAMA_UNIT+' <br> '+data.NAMA_INSTALASI+'</td>';
        }else{
            newfield += '<td></td>';
        }
        newfield += '<td><a class="cursor-on" onclick="loadForm('+formCount+',\'update\')">Edit</a>   ';
        if(data.JENIS == 'N'){
             newfield +='|   <a class="cursor-on" onclick="loadForm('+formCount+',\'delete\')">Delete</a> </td>';
         }       
        newfield += '</tr>';  
        
        if (formCount===1){
            $('#listDokumen').html(newfield);
        }else{
            $('#field'+index+'').after(newfield);
        }
    }
    function fileType(data, index){
        if (data){
            switch (data.JENIS_FILE) {
                 case 'File folder':
                   return '<a onclick="openFolders('+data.ID+','+data.PARENT+','+data.PREV_PARENT+', \''+data.NAMA+' > \')" class="cursor-on "><i class="fa fa-folder-open file-folder"></i> '+data.NAMA+' </a>';
                    break;
                 case 'PDF Document':
                    return '<a onclick="openFiles(\''+data.NAMA_FILE+'\')" class="cursor-on "><i class="fa fa-file-text file-text"></i> '+data.NAMA+' </a>';
                    break;
                 case 'Video':
                    return '<a onclick="openFiles(\''+data.NAMA_FILE+'\')" class="cursor-on "><i class="fa fa-film file-video"></i> '+data.NAMA+' </a>';
                    break; 
                case 'Image':
                    return '<a onclick="openFiles(\''+data.NAMA_FILE+'\')" class="cursor-on "><i class="fa fa-file-image-o file-video"></i> '+data.NAMA+' </a>';
                    break;    
                default:
                    return '<a onclick="openFiles(\''+data.NAMA_FILE+'\')" class="cursor-on "><i class="fa fa-file-text file-folder"></i> '+data.NAMA+' </a>';
                    break;
            }
        }
    }
    function openFolders(id, parent, prevParent, namaFolder = null){
        currentFolder = parseInt(id);
        if(namaFolder){
             currentFolderName.push(namaFolder);
         }else{
            currentFolderName.pop();
         }
       
        back(id, parent, prevParent);
        $('.dtFile').each(function (i) {
            var dtparent = $(this).data('parent');
            var dtcounter = $(this).data('counter');
            if(currentFolder === parseInt(dtparent)){
                $('#field'+dtcounter+'').show();
            }else{
                $('#field'+dtcounter+'').hide();
            }
        });
       
       
    }
    function clearForm(){
        $('#idTransaksi, #oldFileName,#nama,#namaFile ').val('');
        $('#aksi').val('create');
        $('#inputUnit').val('').change();
        $('#instalasi').val('').change();
        $('#parent').val('').change();
    }
    function loadForm(index, action){
        clearForm();
        $('#btnUbah,#btnBatal').prop('disabled', false); 
        $('#btnTambah').prop('disabled', true);
        i = index -1;
        if(index){
            $('#idTransaksi').val(list[i].ID);
            $('#aksi').val(action);
            $('#oldFileName').val(list[i].NAMA_FILE);
            $('#nama').val(list[i].NAMA);
            $('#inputUnit').val(list[i].KODE_UNIT).change();
            $('#instalasi').val(list[i].KODE_INSTALASI).change();
            $('#parent').val(list[i].PARENT).change();
            if(list[i].JENIS == 'T'){ $('#jenisFile').val(0).change();}else{ $('#jenisFile').val(1).change();}           
            checkJenisInputan();
            if(action=='delete'){confirmDelete(list[i].NAMA);}
        }
    }
    function confirmDelete(nama){
        $('#warning-msg').empty().html('<h1> Anda yakin akan menghapus file '+nama+' </h1>');
        $('#myModal').modal('show');
    }
    function back(id, parentID,prevParent){
         $('#address').empty().html(' <p>'+arrayToString(currentFolderName)+'</p>');
        clearForm();
        if(parseInt(id) == 0&& (parseInt(prevParent) == 0) && (parseInt(id) == 0)){
            $('#back').empty().html('');
        }else if( (parseInt(parentID) == 0) && (parseInt(prevParent) == 0) && (parseInt(id) > 0)){    
            $('#back').empty().html(' <a onclick="openFolders(0, '+parentID+', '+prevParent+')" class="cursor-on "><i class="fa  fa-arrow-left back-action"></i></a>');
        }else {
            $('#back').empty().html(' <a onclick="openFolders( '+parentID+', '+prevParent+', 0)" class="cursor-on "><i class="fa  fa-arrow-left back-action"></i></a>'); 
        }
    }
    function loadDokumenAll(){   
            $.ajax({
                url: "<?php echo site_url('master/mst_dokumen_edukasi/getDokumenEdukasiAll') ?>",
                type: 'post',
                dataType: 'json',
                success: function (response) {
                    if (response['valid']=== true) {
                        var countKey = parseInt(response['data'].length)-1;  
                        formCount =0;        
                        list = [];               
                        for (var i = 0; i <= countKey; i++) {
                            listBuilder(response['data'][i]);
                            list.push(response['data'][i]);
                        }
                    }else{
                        if (response['msg']) {
                            bootbox.alert(response['msg']);
                        }
                    }
                   
                }
            });
       
    }
  
    function optionFolder(){
        $.ajax({
            url: "<?php echo site_url('master/mst_dokumen_edukasi/getFolderParent') ?>",
            type: 'get',
            dataType: 'json',
            success: function (response) {
                if (response['valid']=== true) {
                   $('#parent').empty().html(response['data']);
                }else{
                    if (response['msg']) {
                        bootbox.alert(response['msg']);
                    }
                }
               
            }
        });
    }
    function openFiles(filename){
        var myWindow = window.open("<?php echo site_url('master/mst_dokumen_edukasi/show_file'); ?>/"+filename+"", "", "width=800,height=600");
    }
</script>