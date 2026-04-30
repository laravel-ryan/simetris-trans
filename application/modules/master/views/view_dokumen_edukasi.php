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
</style>
<h4>Dokumen Edukasi</h4>
<br>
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
                        <th>Information</th>
                       
                    </thead>
                    <tbody id="listDokumen">
                    </tbody>
                    
                </table>
            </div>
        </div>
    </div>
</div>    

    
<script type="text/javascript">
    var formCount=0; var list =[]; var currentFolder = 0; var currentFolderName = ['Home > ']; 
    $(document).ready(function () {
        $('#address').empty().html(' <p>'+arrayToString(currentFolderName)+'</p>');
        loadDokumenAll();
    });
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
        if(data.NAMA_UNIT && data.NAMA_INSTALASI){
            newfield += '<td>'+data.NAMA_UNIT+' <br> '+data.NAMA_INSTALASI+'</td>';
        }else{
            newfield += '<td></td>';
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
    function back(id, parentID,prevParent){
         $('#address').empty().html(' <p>'+arrayToString(currentFolderName)+'</p>');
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
    function arrayToString(dt){
        str = '';
        dt.forEach(function (item, index) {
           str += item;
        });
        return str;
    }
    function openFiles(filename){
        var myWindow = window.open("<?php echo site_url('master/mst_dokumen_edukasi/show_file'); ?>/"+filename+"", "", "width=800,height=600");
    }
</script>