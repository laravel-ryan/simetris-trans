<style>
        .tanggal_cari{
                width:60px;
        }
        .modal-extra-width{
                left: 28%;
                width: 80%;
        }
        td > label{
                display: inline;
        }
        .table thead th {
                text-align: center;
                vertical-align: middle;
        }

        .sectionPad {
                padding-bottom: 10px;
        }

        table.fixedCol td:first-child {
                width: 140px;
                text-align: right;
                padding-right: 10px;
        }
        .uppercase {
                text-transform: uppercase;
        }
        body {
                padding-bottom: 10px;
        }
        .handsontable .currentRow{
                background-color: rgba(82, 168, 236, 0.8);
        }
        .init-top {
                margin-top: -239px !important;
        }
        div.wrapper-judul{
                background-color: #333;
                color:#FFFFFF;
                margin: 0px;
                text-align: justify;
                /*width: 1250px;*/
                width: 100%;
        }
        h4.judul{
                display: inline-block;
                margin: 10px;
                padding: 0px;
                color: #FFFFFF;
        }
        .modal-medium-width {
            width: 800px;
            left: 44%;
        }
</style>

<div class="row-fluid" style="margin-bottom: 10px;">
    <div class="well">
        <div class="span6">
            <table width="100%">
                <tr>
                    <td width="30%">Jenis Ketenagakerjaan</td>
                    <td width="70%">
                        <select name="input_ketenagakerjaan" id="input_ketenagakerjaan" class="span8 form-control class-disabled" required>
                            <?php 
                                if(isset($ketenagakerjaan)){
                                    echo '<option value="">..</option>';
                                    foreach($ketenagakerjaan as $key => $v){
                                        echo '<option value="'.$v["id"].'">'.$v["nama"].'</option>';
                                    }
                                }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Level Perawat</td>
                    <td>
                        <select name="input_level_perawat" id="input_level_perawat" class="span8 form-control class-disabled" required>
                            <?php 
                                if(isset($perawat)){
                                    echo '<option value="">..</option>';
                                    foreach($perawat as $key => $v){
                                        echo '<option value="'.$v["ID"].'">'.$v["NAMA"].'</option>';
                                    }
                                }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Nama Kfk</td>
                    <td>
                        <select name="input_kfk" id="input_kfk" class="span8 form-control class-disabled" required>
                            <?php
                            if( !empty($kfk) ){
                                echo '<option value="">..</option>';
                                foreach($kfk as $row){
                                    echo '<option value="'.$row["ID"].'">'.$row["NAMA"].'</option>';
                                }
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Jenjang Jabfung</td>
                    <td>
                        <select name="input_jabfung" id="input_jabfung" class="form-control class-disabled" required>
                            <?php
                            if( !empty($jenjang) ){
                                echo '<option value="">..</option>';
                                foreach($jenjang as $row){
                                    echo '<option value="'.$row["ID"].'">'.$row["NAMA"].'</option>';
                                }
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td>
                        <div class="btn-group">
                            <button type="button" id="cariMappingKewenanganKompetensi" class="btn btn-success"><i class="fa fa-zoom-o"></i> CARI DATA</button>
                            <button type="button" class="btn btn-info btn-sm" id="btnPreviewMappingPDF"><i class="fa fa-file"></i> Preview</button>
                        </div>
                    </td>
                </tr>

            </table>
        </div>
        <div class="span6">
            
        </div>  
        <div style="clear:both;"></div>
    </div>
</div>
<div id="mappingKewenangan" class="row-fluid">
    <div class="span5">
        <div class="row-fluid wrapper-judul">
                <div class="span6">
                    <h4 class="judul">Jenis Kompetensi</h4>
                </div> 
                <div class="span6">
                    <div class="btn-group" style="margin:1px 5px 0 0; float:right;">
                        <input id="inputSearchKompetensi" title="Cari nama kompetensi" style="margin-top:4px;" type="text" class="input-small">
                        <button id="btnSearchKompetensi" type="button" class="btn btn-primary" style="margin-top:4px;"><i class="icon-search icon-white"></i> Cari</button>
                    </div>
                </div>               
        </div>
        <div id="hotRefKomp"></div>
    </div>
    <div class="span7"> 
        <div class="row-fluid wrapper-judul">
                <div class="span2">
                        <h4 class="judul">Kewenangan</h4>
                </div>
                <div class="span8">
                    <div style="margin-top: 9px;">
                        <span id="labelNamaKompetensi"></span>
                        <input type="hidden" name="kodeKompetensi" id="kodeKompetensi" value="">
                        <input type="hidden" name="kodeKetenagakerjaan" id="kodeKetenagakerjaan" value="">
                        <input type="hidden" name="kodeSubTipePegawai" id="kodeSubTipePegawai" value="">
                    </div>
                </div>
                <div class="span2">
                    <div class="right" style="margin-top: 6px; margin-bottom: 6px;">
                        <div class="btn-group">
                            <input type="text" name="hot_search_nama_kewenangan" id="hot_search_nama_kewenangan" class="form-control" disabled placeholder="Nama Kewenangan">
                            <select name="hot_search_kfk" id="hot_search_kfk" class="form-control class-disabled" disabled>
                                <?php
                                if( !empty($kfk) ){
                                    echo '<option value="">-pilih kfk-</option>';
                                    foreach($kfk as $row){
                                        echo '<option value="'.$row["ID"].'">'.$row["NAMA"].'</option>';
                                    }
                                }
                                ?>
                            </select>
                            <button type="button" id="btnTambahMapping" class="btn-sm btn btn-primary" disabled><i class="fa fa-lg fa-plus"></i> Tambah</button>
                        </div>
                    </div>
                </div>
        </div>
        <div id="hotMappingKew"></div>
    </div>
</div>

<div id="modalTambahMapping" class="modal hide fade modal-medium-width" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <form id="formMapping" method="POST">
        <input type="hidden" name="inputSelectedKfk" id="inputSelectedKfk" value="">
        <div class="modal-header">
            <h4>Mapping Kewenangan Kompetensi</h4>
        </div>
        <div class="modal-body">
            <table>
                <tr>
                    <td style="width:25%;">Tanggal Awal</td>
                    <td><input type="hidden" class="input-small" id="inputKodeMapping" name="inputKodeMapping"/>
                        <div id="divTanggalAwal" class="input-append date">
                            <input class="form-control" data-format="dd-MM-yyyy" placeholder="(dd-mm-YYYY)" type="text" name="inputTanggalAwal" id="inputTanggalAwal" required/>
                            <span class="add-on" style="margin-top: 0px !important;">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
                            </span>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>Tanggal Akhir</td>
                    <td><div id="divTanggalAkhir" class="input-append date">
                            <input class="form-control" data-format="dd-MM-yyyy" placeholder="(dd-mm-YYYY)" type="text" name="inputTanggalAkhir" id="inputTanggalAkhir" required/>
                            <span class="add-on" style="margin-top: 0px !important;">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
                            </span>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="title">Jenis Ketenagakerjaan</td>
                    <td>
                        <select name="inputKetenagakerjaan" id="inputKetenagakerjaan" class="form-control class-disabled" style="width: 243px;" disabled required>
                            <?php 
                                if(isset($ketenagakerjaan)){
                                    echo '<option value="">..</option>';
                                    foreach($ketenagakerjaan as $key => $v){
                                        echo '<option value="'.$v["id"].'">'.$v["nama"].'</option>';
                                    }
                                }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td class="title">Jenis Kompetensi</td>
                    <td>
                        <select name="inputKompetensi" id="inputKompetensi" class="form-control class-disabled" style="width: 600px;"disabled required>
                            <?php 
                                if(isset($jenis)){
                                    echo '<option value="">..</option>';
                                    foreach($jenis as $key => $v){
                                        echo '<option value="'.$v["id"].'">'.$v["nama"].'</option>';
                                    }
                                }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td class="title">Kewenangan Kompetensi</td>
                    <td>
                        <input type="text" id="inputKewenangan" name="inputKewenangan" class="form-control" style="width: 600px;" data-placeholder="ketik kewenangan.." required/>
                    </td>
                </tr>
                <tr>
                    <td class="title">SMF</td>
                    <td>
                        <select name="inputSMF[]" id="inputSMF" class="form-control class-disabled inputSMF" multiple="multiple">
                            <?php 
                                if(isset($smf)){
                                    foreach($smf as $key => $v){
                                        echo '<option value="'.$v["ID"].'">'.$v["NAMA"].'</option>';
                                    }
                                }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td class="title">Area Klinis</td>
                    <td>
                        <select name="inputAreaKlinis[]" id="inputAreaKlinis" class="form-control class-disabled inputAreaKlinis" style="width: 100%;" multiple="multiple">
                        <?php 
                            if(isset($areaKlinis)){
                                foreach($areaKlinis->result_array() as  $v){
                                    echo '<option value="'.$v["KODE"].'">'.$v["NAMA"].'</option>';
                                }
                            }
                        ?>                            
                        </select>
                    </td>
                </tr>
                <tr>
                    <td class="title">KFK</td>
                    <td>
                        <!-- <div class="kfk-list"></div> -->
                        <select name="inputDataKFK[]" id="inputKFK" class="form-control class-disabled inputKFK" multiple="multiple"> 
                        <?php
                        if( isset($dataKfk) ){
                            foreach($dataKfk as $kdKlinis => $kfks){
                                foreach($kfks as $kfk){
                                    $disabled = ( $kfk['is_disabled'] == 1 )?' disabled':'';
                                    echo '<option class="ak-' .$kdKlinis. '" value="'.$kfk["id"].'" '.$disabled.'>'.$kfk["text"].'</option>';
                                }
                            }
                        }
                        ?>                          
                        </select>
                    </td>
                </tr>
                <tr>
                    <td class="title">Level Perawat</td>
                    <td>
                        <select name="inputPerawat[]" id="inputPerawat" class="form-control class-disabled inputPerawat" multiple="multiple">
                            <?php 
                                if(isset($perawat)){
                                    foreach($perawat as $key => $v){
                                        echo '<option value="'.$v["ID"].'">'.$v["NAMA"].'</option>';
                                    }
                                }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td class="title">Jenjang Jabatan Fungsional</td>
                    <td>
                        <select name="inputJenjang[]" id="inputJenjang" class="form-control class-disabled inputJenjang" multiple="multiple">
                            <?php 
                                if(isset($jenjang)){
                                    foreach($jenjang as $key => $v){
                                        echo '<option value="'.$v["ID"].'">'.$v["NAMA"].'</option>';
                                    }
                                }
                            ?>
                        </select>
                    </td>
                </tr>
            </table>
        </div>
        <div class="modal-footer">
            <div class="btn-group right" style="margin-top: 6px; margin-bottom: 6px;">
            <button type="button" class="btn btn-success" id="btnSimpanMapping"><i class="fa fa-lg fa-save"></i> Simpan</button>
            <button type="button" class="btn btn-warning" id="btnUbahMapping"><i class="fa fa-lg fa-edit"></i> Ubah</button>
            <button type="button" class="btn btn-danger" data-dismiss="modal" aria-hidden="true" id="btnTutupMapping">Tutup</button>
            </div>
        </div>
    </form>
</div>

<script type="text/javascript">
    var areaKlinis = <?php echo json_encode($dataAreaKlinis); ?>;
    var masterKfk = <?php echo json_encode($dataKfk); ?>;

    if (typeof window.showLoadingNotification !== 'function') {
            function showLoadingNotification(msg) {
                    if (msg == '' || msg == undefined) {
                            msg = 'Loading...';
                    }

                    $('#loading-notif').text(msg);
                    $('#loading').modal('show');
            }
    }

    if (typeof window.hideLoadingNotification !== 'function') {
            function hideLoadingNotification() {
                    $('#loading').modal('hide');
            }
    }


     function getAreaKlinis(kdTenagaKerja, kdSelected){
        $.post('<?php echo site_url('master/input_kompetensi/get_area_klinis'); ?>',{ketenagakerjaan:kdTenagaKerja}, function(response){
            if(response.status == 1 && response.data.length > 0){
                var options = '';
                $.each(response.data,function(i,row){
                    let selected = ( kdSelected == row.kode )?' selected' : '';
                    options += '<option value="' +row.kode+ '"' +selected+ '>' +row.nama+ '</option>';
                })
                $('#inputAreaKlinis').html(options);
            }
        },"json");
    }

    $(document).ready(function () {
            /***************************************************************************
             * GLOBAL VAR
             ***************************************************************************/
            var $hotRefKomp = $('#hotRefKomp')
                , $hotInstanceRefKomp = $hotRefKomp.handsontable('getInstance')
                , $hotMappingKew = $('#hotMappingKew')
                , $hotInstanceMappingKew = $hotMappingKew.handsontable('getInstance')
                , globalTipePegawai = [{KODE:"A", NAMA:"All"},
                                        {KODE:"1", NAMA:"Medis/Paramedis"},
                                        {KODE:"2", NAMA:"Non Medis"}]
                , globalSubTipePegawai = [{KODE:"A", NAMA:"All"},
                                        {KODE:"1.1", NAMA:"Dokter"},
                                        {KODE:"1.2", NAMA:"Perawat/Bidan"},
                                        {KODE:"1.3", NAMA:"Nakes Lain"},
                                        {KODE:"1.4", NAMA:"Penunjang Medis"},
                                        {KODE:"2.1", NAMA:"Non Medis"}]  
                , globalSubTipePegawaiMedis = [{KODE:"1.1", NAMA:"Dokter"},
                                        {KODE:"1.2", NAMA:"Perawat/Bidan"},
                                        {KODE:"1.3", NAMA:"Nakes Lain"},
                                        {KODE:"1.4", NAMA:"Penunjang Medis"}]
                , globalSubTipePegawaiNonMedis = [{KODE:"2.1", NAMA:"Non Medis"}]
                , globalJenisKetenagakerjaan = <?php echo $jenisKetenagakerjaan; ?>
                
                

            initTable();
            initTableMapping();
            initKewenangan();

            $('#divTanggalAwal, #divTanggalAkhir').datetimepicker({
                language: 'pt-BR',
                autoclose: true,
                pickTime: false,
                useCurrent: false
            });

            $('#inputTanggalAwal, #inputTanggalAkhir').inputmask("datetime",{
                mask: "1-2-y",
                placeholder: "__-__-____",
                leapday: "29-02-",
                separator: "-",
                alias: "dd-mm-yyyy"
            });

            $('#input_ketenagakerjaan').select2({
                width: 325,
                placeholder: 'Select value...',
            });

            $('#input_kfk').select2({
                width: 325,
                placeholder: 'Select value...',
            });

            $('#input_level_perawat').select2({
                width: 325,
                placeholder: 'Select value...',
            });

            $('#input_jabfung').select2({
                width: 325,
                placeholder: 'Select value...',
            });            

            $('#inputSMF').select2({
                width: 600
            });

            $('#inputPerawat').select2({
                width: 600
            });

            $('#inputJenjang').select2({
                width: 600
            });

            $('#inputAreaKlinis').select2({
                width:600
            });

            $('#inputKFK').select2({
                width: 600,
                placeholder:'Pilih data kfk'
            });

            $('#input_ketenagakerjaan').on("change", function(){
                var ketenagakerjaan = $('#input_ketenagakerjaan').val();

                $('#input_level_perawat').val(null).trigger('change');
                $('#input_kfk').val(null).trigger('change');
                $('#input_jabfung').val(null).trigger('change');
                if ($('#input_ketenagakerjaan').val() !== '<?php echo RJKTK_KODE_PERAWAT; ?>' && $('#input_ketenagakerjaan').val() !== '<?php echo RJKTK_KODE_BIDAN; ?>') {
                    $('#input_level_perawat').prop('disabled', true);
                    $('#input_kfk').prop('disabled', true);
                } else {
                    $('#input_level_perawat').prop('disabled', false);
                    $('#input_kfk').prop('disabled', false);
                }
            });

            $('#cariMappingKewenanganKompetensi').on("click", function(){
                ajaxLoadDataKompetensi();
            });

            $('#btnTambahMapping').on('click', function (e) {
                var kompetensi = $('#kodeKompetensi').val();
                var ketenagakerjaan = $('#input_ketenagakerjaan').val();
                var subTipePegawai = $('#kodeSubTipePegawai').val();

                initKewenangan(ketenagakerjaan);
                enableForm();
                $('#inputKompetensi').val(kompetensi);
                $('#inputKetenagakerjaan').val(ketenagakerjaan);
                $('#btnSimpanMapping').prop('disabled', false);
                $('#btnUbahMapping').prop('disabled', true);

                getAreaKlinis(ketenagakerjaan);
                $('#modalTambahMapping').modal('show');
                $('#inputTanggalAwal').val('01-01-2024');
                $('#inputTanggalAkhir').val('31-12-2035');
                e.preventDefault();
            });

            $('#btnUbahMapping').on('click', function (e) {
                enableForm();
                $('#btnUbahMapping').prop('disabled', true);
                $('#btnSimpanMapping').prop('disabled', false);
                e.preventDefault();
            });

            $('#btnTutupMapping').on('click', function () {
                resetForm();
            });

            $('#btnPreviewMappingPDF').on('click', function () {
                var ketenagakerjaan = $('#input_ketenagakerjaan').val();
                var kode_kfk = $('#input_kfk').val();
                var level_perawat = $('#input_level_perawat').val();
                var kode_jabfung = $('#input_jabfung').val();
                previewMappingPDF(ketenagakerjaan, kode_kfk, level_perawat, kode_jabfung);
            });

            $('#btnSimpanMapping').on('click', function (e) {
                if ($('#formMapping').valid()) {
                    var disabled = $('#formMapping').find(':disabled');
                    disabled.each(function (i, val) {
                        $(val).prop('disabled', false);
                    });
                    var submitForm = $('#formMapping').serializeObject();
                    disabled.each(function (i, val) {
                        $(val).prop('disabled', true);
                    });
                    saveMappingKewenanganKompetensi(submitForm);
                } else {
                    showToast('error', 'Silakan melengkapi isian form Mapping Kewenangan Kompetensi.');
                }
                e.preventDefault();
            });

          

            var currenSelectedKFK = []
            // $('#inputAreaKlinis').on('change.select2', function (e) {

            //     //var data = e.params;
            //     var selectedKfk = $('#inputKFK').val();
            //     if( selectedKfk != '' ){
            //         currenSelectedKFK.push(selectedKfk);
            //     }
            //     var ketenagakerjaan = $('#inputKetenagakerjaan').val();
            //     var listAreaKlinis = areaKlinis[ketenagakerjaan];
            //     var dataSelected = e.val;
            //     var dataAdded = [];


            //     if( listAreaKlinis != undefined ){
            //         let selecetdAreaKlinis = $('#inputAreaKlinis').select2('data');
            //         let listOptionKfk = [];
            //         if( selecetdAreaKlinis.length > 0 ){
            //             $.each(selecetdAreaKlinis, function(i,rw){
            //                 listOptionKfk.push(masterKfk[rw.id])
            //             });
            //         }

            //         let objKfk = [];
            //         let optionKfk = '';
            //         for(let i=0; i<listOptionKfk.length; i++)
            //         {
            //             $.each(listOptionKfk[i], function(i, kfk){
            //                 objKfk.push(kfk);
            //                 let disabled = ( kfk.is_disabled == 1 )?' disabled': '';
            //                 //optionKfk += '<label class="lbl-' +kfk.id+ '"><input type="checkbox" name="inputKFK[]" value="' +kfk.id+ '"' +disabled+ '> ' +kfk.text+'</label>';
            //                 optionKfk += '<option value="' +kfk.id+ '">'+kfk.text+'</option>';
            //             })
            //         }

            //         console.log(listOptionKfk);
            //         //$('.kfk-list').append(optionKfk);
            //         $('#inputKFK').html(optionKfk);

            //     }else{
            //         console.log('undefined');
            //     }

            // });
              //$('#inputKFK').chosen({width:'100%'});

            // $('#inputAreaKlinis').on('select2:unselect', function (e) {
            //     console.log( $(this).val() );
            // });

            // $('#inputKFK').on('change.select2', function (e) {
            //     var kfk = localStorage.getItem("kfk");
            //     var val = $(this).val();
            //     if( val ){
            //         x.push(val);
            //         localStorage.setItem('kfk', x);
            //     }



            //     console.log( kfk );


            //     // var hiddenKfk = $('#inputSelectedKfk').val();
            //     // let selectedKfk = $('#inputSelectedKfk').val();
            //     // let joinSelectedKfk = selectedKfk.join(',',selectedKfk);
            //     // let expHiddenKfk = hiddenKfk.split(',');

            //     // $('#inputSelectedKfk').val(joinSelectedKfk);

            //     // let currentSelectedKfk = $('#inputSelectedKfk').val();
            //     // if( currentSelectedKfk == '' ){
            //     //     var expKfk = [];
            //     // }else{
            //     //     var expKfk = currentSelectedKfk.split(',');
            //     // }
               

            //     // if( e.added != undefined )
            //     // {
            //     //     let idKfk = e.added.id; 
            //     //     expKfk.push(idKfk);
            //     //     let idx = expKfk.join(',');
            //     //     $('#inputSelectedKfk').val(idx);
            //     // }


            //     // console.log(expKfk);
            //     // /inputSelectedKfk
            // })

            // $('#inputAreaKlinis').on("change", function(e){

            //     let ketenagakerjaan = $('#inputKetenagakerjaan').val();
                
            //     var listAreaKlinis = areaKlinis[ketenagakerjaan];
            //     if( typeof listAreaKlinis != 'undefined' )
            //     {
            //         let option = '';
            //         $.each(listAreaKlinis, function(i,row){
            //             option += '<option value="' +row.id+ '">' +row.text+ '</option>';
            //         })
            //         $('#inputAreaKlinis').empty().html(option);

            //         let selecetdAreaKlinis = $('#inputAreaKlinis').select2('data');
            //         let listOptionKfk = [];
            //         if( selecetdAreaKlinis.length > 0 ){
            //             $.each(selecetdAreaKlinis, function(i,rw){
            //                 listOptionKfk.push(masterKfk[rw.id])
            //             });
            //         }

            //          let optionKfk = '';
            //         for(let i=0; i<listOptionKfk.length; i++)
            //         {
            //             $.each(listOptionKfk[i], function(i, kfk){
            //                 let disabled = ( kfk.is_disabled == 1 )?' disabled': '';
            //                 optionKfk += '<option value="' +kfk.id+ '"' +disabled+ '>' +kfk.text+ '</option>';
            //             })
            //         }
            //         $('#inputKFK').empty().html(optionKfk);
            //         //$('#inputKFK').select2({width:600}).trigger('change');
            //     }
                
                
            // });

            function loadDataKfk(ketenagakerjaan,kdAreaKlinis){
                $.post('<?php echo site_url('master/input_kompetensi/load_data_kfk'); ?>',{kdAreaKlinis:kdAreaKlinis,ketenagakerjaan:ketenagakerjaan}, function(response){
                    var options = '';
                    if(response.status == 1 && response.data.length > 0){
                       // options += '<option value="">...</option>';
                        $.each(response.data,function(i,row){
                            let disabled = (row.tampil == '0')?' disabled' : '';
                            options += '<option value="' +row.kode+ '"' +disabled+ '>' +row.nama+ '</option>';
                        })
                    }
                    $('#inputKFK').html(options);
                },"json");
            }

            $('#hot_search_kfk').on("change", function(){
                var kodeKompetensi = $('#kodeKompetensi').val();
                var kodeKfk = $('#hot_search_kfk').val();
                var namaKewenangan = $('#hot_search_nama_kewenangan').val();
                ajaxLoadDataMappingKewenangan(kodeKompetensi, kodeKfk, namaKewenangan );
            })

            $('#hot_search_nama_kewenangan').on("keydown", function(){
                var kodeKompetensi = $('#kodeKompetensi').val();
                var kodeKfk = $('#hot_search_kfk').val();
                var namaKewenangan = $('#hot_search_nama_kewenangan').val();
                ajaxLoadDataMappingKewenangan(kodeKompetensi, kodeKfk, namaKewenangan );
            })


            // $('#inputKFK').on("select2:open", function(){
            //     console.log('kakakaka');
            // })

            /***********************************************************************
             * HT SECTION
             **********************************************************************/
            function initTable() {
                    $hotRefKomp.handsontable({
                            data: [],
                            rowHeaders:true,
                            fillHandle: false,
                            autoWrapRow: false,
                            currentRowClassName: 'currentRow',
                            multiSelect :false,
                            height:250,
                            width: function () {
                                return $hotRefKomp.width();
                            },
                            dataSchema: {
                                    KODE: null,
                                    NAMA: null,
                                    JENIS_KODE: null,
                                    PARENT_KODE: null,
                                    KODE_TIPE_PEGAWAI: null,
                                    TIPE_PEGAWAI: null,
                                    KODE_SUB_TIPE_PEGAWAI: null,
                                    SUB_TIPE_PEGAWAI: null,
                                    KODE_JENIS_KETENAGAKERJAAN: null,
                                    JENIS_KETENAGAKERJAAN: null,
                                    ISAKTIF: null,
                                    // KODE_JENJANG: null,
                                    // NAMA_JENJANG: null,
                                    BATAL: null,
                                    EDIT: null,
                                    NEW_ROW: 'false'
                            },
                            colHeaders: [
                                    '<b>KODE</b>',
                                    '<b>JENIS KOMPETENSI</b>',
                                    '<b>JENIS KETENAGAKERJAAN</b>'
                            ],
                            columns: [
                                    {
                                        data: 'KODE',
                                        type: 'text',
                                        width: 50
                                    },
                                    {
                                        data: 'NAMA',
                                        type: 'text',
                                        width: 200
                                    },
                                    {
                                        data: 'JENIS_KETENAGAKERJAAN',
                                        type: 'text',
                                        width: 300
                                    }
                            ],
                            cells: function (row, col, prop) {
                                    this.renderer = tabelRender
                            },
                            // afterChange: function (chg, src) {
                            //     hotRefKompAfterChange(chg, src);
                            // },
                            afterSelectionEnd: function(r, c, r2, c2) {
                                $('#hot_search_kfk').val('');
                                $('#hot_search_nama_kewenangan').val('');
                                hotRefKompAfterSelection(r, c, r2, c2);                                                  
                            }
                    });
                    $hotInstanceRefKomp = $hotRefKomp.handsontable('getInstance');
            }

            // RENDER HANDS ON TABLE
            function tabelRender(instance, td, row, col, prop, value, cellProperties) {
                    if (cellProperties.type === 'checkbox') {
                            Handsontable.CheckboxCell.renderer.apply(this, arguments);
                    }
                    else if (cellProperties.type === 'numeric') {
                            Handsontable.NumericCell.renderer.apply(this, arguments);
                    }
                    else if (cellProperties.type === 'date') {
                            Handsontable.DateCell.renderer.apply(this, arguments);
                    }
                    else if (cellProperties.type === 'autocomplete') {
                            Handsontable.AutocompleteCell.renderer.apply(this, arguments);
                            td.title = 'Ketik untuk menampilkan pilihan...';
                    }
                    else {
                            Handsontable.TextCell.renderer.apply(this, arguments);
                    }
                    ;

                    // styling readonly
                    if (cellProperties.readOnly === true) {
                            td.className = 'readOnly';
                    }
                    ;
                    // styling center
                    if (cellProperties.align === 'center') {
                            td.style.textAlign = 'center';
                    }
                    ;
                    // styling center
                    if (cellProperties.align === 'right') {
                            td.style.textAlign = 'right';
                    }
                    ;

                    if (cellProperties.class) {
                                td.className += ' ' + cellProperties.class;
                    }
                    ;
                    // styling bg color
                    if (cellProperties.backgroundColor) {
                            td.style.backgroundColor = cellProperties.backgroundColor;
                    }
                    ;

                    if (prop == 'NAMA') {
                            var parentKode = instance.getDataAtRowProp(row, 'PARENT_KODE')
                                            , jenisKode = instance.getDataAtRowProp(row, 'JENIS_KODE')
                                            ;

                            if (parentKode) {
                                if (jenisKode === '2'){
                                    td.style.paddingLeft = '50px';
                                } else {
                                    td.style.paddingLeft = '100px';
                                }
                            }

                    }

            }

            function hotRefKompAfterSelection(r, c, r2, c2) {
                var dataSelect = $hotRefKomp.handsontable('getDataAtRow', r);
                var kodeKfk = $('#hot_search_kfk').val();
                var namaKewenangan = $('#hot_search_nama_kewenangan').val();
                ajaxLoadDataMappingKewenangan(dataSelect.KODE, kodeKfk,namaKewenangan, dataSelect.KODE_SUB_TIPE_PEGAWAI );
                $('#labelNamaKompetensi').html('(' + dataSelect.NAMA + ')');
            }

            function initTableMapping() {
                    $hotMappingKew.handsontable({
                            data: [],
                            readOnly: true,
                            startRows: 1,
                            height: 350,
                            currentRowClassName: 'currentRow',
                            scrollH: 'auto',
                            scrollV: 'auto',
                            stretchH: 'all',
                            rowHeaders: true,
                            multiSelect: false,
                            fillHandle: false,
                            removeRowPlugin: true,
                            enterMoves: {row: 0, col: 1},
                            enterBeginsEditing: false,
                            dataSchema: {
                                    ID: null,
                                    KODE_KOMPETENSI: null,
                                    NAMA_KOMPETENSI: null,
                                    KODE_KEWENANGAN: null,
                                    NAMA_KEWENANGAN: null,
                                    KET_KEWENANGAN: null,
                                    KODE_SMF: null,
                                    NAMA_SMF: null,
                                    KODE_KFK: null,
                                    NAMA_KFK: null,
                                    KODE_LEVEL_PK_PERAWAT: null,
                                    NAMA_LEVEL_PK_PERAWAT: null,
                                    TGL_AWAL: null,
                                    TGL_AKHIR: null,
                                    JENIS_TK_RJ: null,
                                    JENIS_TK_MKK: null,
                                    KODE_JENJANG: null,
                                    NAMA_JENJANG: null,
                                    KODE_SUB_TIPE_PEGAWAI: null,
                                    EDIT: null,
                                    NEW_ROW: 'false'
                            },
                            colWidths: [50, 50, 150, 100, 100, 100, 100, 100],
                            colHeaders: [
                                    'AKSI',
                                    'ID',
                                    'NAMA KEWENANGAN',
                                    'JENJANG JABATAN',
                                    'SMF',
                                    'AREA KLINIS',
                                    'KFK',
                                    'LEVEL PERAWAT',
                            ],
                            columns: [
                                {
                                    data: 'AKSI',
                                    type: 'text'
                                },
                                {
                                    data: 'ID',
                                    type: 'text'
                                },
                                {
                                    data: 'NAMA_KEWENANGAN',
                                    type: 'text'
                                },
                                {
                                    data: 'NAMA_JENJANG',
                                    type: 'text'
                                },
                                {
                                    data: 'NAMA_SMF',
                                    type: 'text'
                                },
                                {
                                    data: 'NAMA_AREA_KLINIS',
                                    type: 'text'
                                },
                                {
                                    data: 'NAMA_KFK',
                                    type: 'text'
                                },
                                
                                {
                                    data: 'NAMA_LEVEL_PK_PERAWAT',
                                    type: 'text'
                                }

                            ],
                            cells: function (row, col, prop) {
                                    this.renderer = tabelRenderMapping
                            },
                            afterChange: function (chg, src) {
                                hotMappingKewAfterChange(chg, src);
                            },
                            afterSelectionEnd: function(r, c, r2, c2) {

                                

                                var row = $hotMappingKew.handsontable('getDataAtRow', r);
                                var idMapping = row.ID;
                                var kdKompetensi = row.KODE_KOMPETENSI;
                                if(c != 0){
                                    editDataMappingKewenanganById(kdKompetensi,idMapping);
                                }
                                
                                //hotMappingKewAfterSelection(r, c, r2, c2);                                                  
                            }
                    });
                    $hotInstanceMappingKew = $hotMappingKew.handsontable('getInstance');
            }

            // RENDER HANDS ON TABLE
            function tabelRenderMapping(instance, td, row, col, prop, value, cellProperties) {
                    if (cellProperties.type === 'checkbox') {
                            Handsontable.CheckboxCell.renderer.apply(this, arguments);
                    }
                    else if (cellProperties.type === 'numeric') {
                            Handsontable.NumericCell.renderer.apply(this, arguments);
                    }
                    else if (cellProperties.type === 'date') {
                            Handsontable.DateCell.renderer.apply(this, arguments);
                    }
                    else if (cellProperties.type === 'autocomplete') {
                            Handsontable.AutocompleteCell.renderer.apply(this, arguments);
                            td.title = 'Ketik untuk menampilkan pilihan...';
                    }
                    else {
                            Handsontable.TextCell.renderer.apply(this, arguments);
                    }
                    ;

                    // styling readonly
                    if (cellProperties.readOnly === true) {
                            td.className = 'readOnly';
                    }
                    ;
                    // styling center
                    if (cellProperties.align === 'center') {
                            td.style.textAlign = 'center';
                    }
                    ;
                    // styling center
                    if (cellProperties.align === 'right') {
                            td.style.textAlign = 'right';
                    }
                    ;

                    // styling bg color
                    if (cellProperties.backgroundColor) {
                            td.style.backgroundColor = cellProperties.backgroundColor;
                    }
                    ;

                    if( prop == 'AKSI' ){

                        td.style.textAlign = 'center';
                        td.style.cursor = 'pointer';

                        $(td).empty().append('<i class="fa fa-trash"></i>').addClass('btn-danger');
                        $(td).on('click',function(e){
                            var selected = $hotMappingKew.handsontable('getSelected');
                            var row_id = selected[0];
                            var dataSelect = $hotMappingKew.handsontable('getDataAtRow', row_id);
                    
                            bootbox.confirm("Yakin akan hapus data ini?", function(result){
                                if(result){
                                    let idMapping = dataSelect.ID;
                                    $.post("<?php echo site_url("master/input_kompetensi/delete_mapping_kewenangan"); ?>",{idMapping:idMapping},function(response){
                                        if(response.status == 1 ){
                                            var kodeKfk = $('#hot_search_kfk').val();
                                            var namaKewenangan = $('#hot_search_nama_kewenangan').val();
                                            ajaxLoadDataMappingKewenangan(dataSelect.KODE_KOMPETENSI, kodeKfk,namaKewenangan );
                                        }
                                    },"json");
                                }
                            })

                            e.stopImmediatePropagation();
                        });
                    }

            }

            function hotMappingKewAfterChange(chg, src) {
                if (src === 'edit') {
                    if (chg[0][1] === 'TIPE_PEGAWAI') {
                        var pilihNama = chg[0][3];
                        var pilihKode = null;
                        var ketemu = false;
                        if (globalTipePegawai) {
                            $.each(globalTipePegawai, function () {
                                if (this.NAMA.trim() === pilihNama.trim()) {
                                    ketemu = true;
                                    pilihKode = this.KODE;
                                }
                            });
                        }
                        if (ketemu === false) {
                            $hotInstanceMappingKew.setDataAtRowProp(chg[0][0], 'KODE_TIPE_PEGAWAI', '', 'manual');
                            $hotInstanceMappingKew.setDataAtRowProp(chg[0][0], 'TIPE_PEGAWAI', '', 'manual');
                        } else {
                            $hotInstanceMappingKew.setDataAtRowProp(chg[0][0], 'KODE_TIPE_PEGAWAI', pilihKode, 'manual');
                            $hotInstanceMappingKew.setDataAtRowProp(chg[0][0], 'KODE_SUB_TIPE_PEGAWAI', '', 'manual');
                            $hotInstanceMappingKew.setDataAtRowProp(chg[0][0], 'SUB_TIPE_PEGAWAI', '', 'manual');
                        }
                    }

                    if (chg[0][1] === 'SUB_TIPE_PEGAWAI') {
                        var pilihNama = chg[0][3];
                        var pilihKode = null;
                        var ketemu = false;
                        var kodeTipePegawaiSlct =  $hotInstanceMappingKew.getDataAtRowProp(chg[0][0], 'KODE_TIPE_PEGAWAI');
                        var subTipePegawai = '';                                                    
                        
                        if (kodeTipePegawaiSlct === '1') {
                            subTipePegawai = globalSubTipePegawaiMedis;
                        }else if (kodeTipePegawaiSlct === '2') {
                            subTipePegawai = globalSubTipePegawaiNonMedis;
                        } else {
                            subTipePegawai = globalSubTipePegawai;
                        }

                        if (subTipePegawai) {
                            $.each(subTipePegawai, function () {
                                if (this.NAMA.trim() === pilihNama.trim()) {
                                    ketemu = true;
                                    pilihKode = this.KODE;
                                }
                            });
                        }
                        if (ketemu === false) {
                            $hotInstanceMappingKew.setDataAtRowProp(chg[0][0], 'KODE_SUB_TIPE_PEGAWAI', '', 'manual');
                            $hotInstanceMappingKew.setDataAtRowProp(chg[0][0], 'SUB_TIPE_PEGAWAI', '', 'manual');
                        } else {
                            $hotInstanceMappingKew.setDataAtRowProp(chg[0][0], 'KODE_SUB_TIPE_PEGAWAI', pilihKode, 'manual');
                        }
                    }

                    if (chg[0][1] === 'JENIS_KETENAGAKERJAAN') {
                        var pilihNama = chg[0][3];
                        var pilihKode = null;
                        var ketemu = false;
                        if (globalJenisKetenagakerjaan) {
                            $.each(globalJenisKetenagakerjaan, function () {
                                if (this.NAMA.trim() === pilihNama.trim()) {
                                    ketemu = true;
                                    pilihKode = this.KODE;
                                }
                            });
                        }
                        if (ketemu === false) {
                            $hotInstanceMappingKew.setDataAtRowProp(chg[0][0], 'KODE_JENIS_KETENAGAKERJAAN', '', 'manual');
                            $hotInstanceMappingKew.setDataAtRowProp(chg[0][0], 'JENIS_KETENAGAKERJAAN', '', 'manual');
                        } else {
                            $hotInstanceMappingKew.setDataAtRowProp(chg[0][0], 'KODE_JENIS_KETENAGAKERJAAN', pilihKode, 'manual');
                        }
                    }
                    console.log('test', $hotInstanceMappingKew.getData());

                    if (chg[0][2] !== chg[0][3]) {
                        $hotInstanceMappingKew.setDataAtRowProp(chg[0][0], 'EDIT', '1', 'manual');
                    }
                    // fix bad value on checkbox delete/backspace
                    $cellmeta = $hotInstanceMappingKew.getCellMeta(chg[0][0], $hotInstanceMappingKew.propToCol(chg[0][1]));
                    if (typeof $cellmeta.checkedTemplate !== 'undefined') {
                        if (chg[0][3] === '') {
                            $hotInstanceMappingKew.setDataAtRowProp(chg[0][0], chg[0][1], $cellmeta.uncheckedTemplate, 'on_empty');
                        }
                    }
                }
            }

            function hotMappingKewAfterSelection(r, c, r2, c2) {
                var dataSelect = $hotMappingKew.handsontable('getDataAtRow', r);

                $('#inputKodeMapping').val(dataSelect.ID);
                $('#inputTanggalAwal').val(dataSelect.TGL_AWAL);
                $('#inputTanggalAkhir').val(dataSelect.TGL_AKHIR);
                $('#inputKetenagakerjaan').val(dataSelect.JENIS_TK_MKK);
                $('#inputKompetensi').val(dataSelect.KODE_KOMPETENSI);

                getAreaKlinis(dataSelect.JENIS_TK_RJ, dataSelect.KODE_AREA_KLINIS);
                $('#inputAreaKlinis').trigger('change');

                if (dataSelect.KODE_SMF !== null) {
                    $('#inputSMF').val(dataSelect.KODE_SMF.split(",")).trigger('change');

                }else{
                    $('#inputSMF').val('').trigger('change');
                }

                if (dataSelect.KODE_KFK !== null) {
                    $('#inputKFK').val(dataSelect.KODE_KFK.split(",")).change();
                    //$('#inputKFK').select2('val',dataSelect.KODE_KFK.split(",")).change();
                }else{
                    $('#inputKFK').val('').trigger('change');
                }

                if (dataSelect.KODE_LEVEL_PK_PERAWAT !== null) {
                    $('#inputPerawat').val(dataSelect.KODE_LEVEL_PK_PERAWAT.split(",")).trigger('change');
                }else{
                    $('#inputPerawat').val('').trigger('change');
                }


                if (dataSelect.KODE_JENJANG !== null) {
                    $('#inputJenjang').val(dataSelect.KODE_JENJANG.split(",")).trigger('change');
                }else{
                    $('#inputJenjang').val('').trigger('change');
                }

                // if (dataSelect.KODE_AREA_KLINIS !== null) {
                //     $('#inputAreaKlinis').val(dataSelect.KODE_AREA_KLINIS);
                // }

                $('#inputKewenangan').select2("data", {id: dataSelect.KODE_KEWENANGAN, text: dataSelect.NAMA_KEWENANGAN});
                $('#modalTambahMapping').modal('show').prop('disabled', true);
                //$('#btnSimpanMapping').prop('disabled', true);
                $('#btnUbahMapping').prop('disabled', false);
            }

            /***********************************************************************
             * FUNGSI
             **********************************************************************/


            function ajaxLoadDataKompetensi() {

                if( $('#input_ketenagakerjaan').val() == '' ){
                    bootbox.alert("Jenis Ketenagakerjaan harus diisi");
                    return false;
                }
                // if( $('#input_level_perawat').val() == '' ){
                //     bootbox.alert("Level perawat harus diisi");
                //     return false;
                // }

                    $.ajax({
                            url: '<?php echo site_url('master/input_kompetensi/load_map_kewenangan'); ?>',
                            type: 'post',
                            dataType: 'json',
                            data: {
                                kode_jenis_ketenagakerjaan: $('#input_ketenagakerjaan').val(),
                                kode_kfk: $('#input_kfk').val(),
                                input_level_perawat: $('#input_level_perawat').val(),
                                kode_jabfung: $('#input_jabfung').val(),
                            },
                            beforeSend: function () {
                                    showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                                    $hotInstanceRefKomp.destroy();
                                    initTable();
                            },
                            success: function (response) {

                                $hotInstanceRefKomp.loadData(response.data);

                                var idx = -1;
                                for (var i=0;i<response['data'].length;i++) {
                                    tempCari.push(response['data'][i]['NAMA'] + '#' + response['data'][i]['KODE'] + '#');
                                    if (response['data'][i]['KODE'] === $('#tmpKode').val()) {
                                        idx = i;
                                    }
                                }

                                if (idx >= 0) {
                                    $hotRefKomp.handsontable("selectCell", idx, 0);
                                    tempIdx = idx;
                                }

                                $hotRefKomp.handsontable({readOnly: true});
                            },
                            error: function () {
                                    bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                            },
                            complete: function () {
                                    hideLoadingNotification();
                            }
                    });
            }

            var tempCari = [];
            var tempIdx = -1;
            var tempSearch = '';
            $('#btnSearchKompetensi').on('click', function() {
                var len = tempCari.length;
                var src = $('#inputSearchKompetensi').val().toLowerCase();
                if (src.length === 0) return false;
                
                src = src.toLowerCase();
                var ketemu = false;
                var nama= '';
                var idx = -1, i = 0;
                if (src !== tempSearch) {
                    tempIdx = -1;
                    tempSearch = src;
                } else {
                    i = tempIdx + 1;
                }

                while (!ketemu && i < len) {
                    nama = tempCari[i].toLowerCase();
                    if ( nama.search(src) >= 0) {
                        ketemu = true;
                        idx = i;
                    }
                    i++;
                }

                if (!ketemu) {
                    $hotRefKomp.handsontable("selectCell", 0, 0);
                    bootbox.alert('Data tidak ditemukan.');
                    tempIdx = -1;
                } else {
                    $hotRefKomp.handsontable("selectCell", idx, 0);
                    tempIdx = idx;
                }

            });

            function ajaxLoadDataMappingKewenangan(kodeKompetensi, kodeKfk, namaKewenangan, kodeSubTipePegawai='') {
                $.ajax({
                        url: '<?php echo site_url('master/input_kompetensi/load_detail_mapping_kewenangan'); ?>',
                        type: 'post',
                        dataType: 'json',
                        data: {
                            kode_jenis_kompetensi: kodeKompetensi,
                            kode_kfk: kodeKfk,
                            nama_kewenangan: namaKewenangan
                        },
                        beforeSend: function () {
                                $hotInstanceMappingKew.destroy();
                                initTableMapping();
                        },
                        success: function (response) {
                                $hotInstanceMappingKew.loadData(response.data);
                                $hotMappingKew.handsontable({readOnly: true});
                                $('#btnTambahMapping').prop('disabled', false);
                                $('#hot_search_kfk').prop('disabled', false);
                                $('#hot_search_nama_kewenangan').prop('disabled', false);
                                $('#kodeKompetensi').val(kodeKompetensi);
                                $('#kodeSubTipePegawai').val(kodeSubTipePegawai);
                                $('#kodeKetenagakerjaan').val($('#input_ketenagakerjaan').val());
                        },
                        error: function () {
                                bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                        },
                        complete: function () {
                                hideLoadingNotification();
                        }
                });
            }

            function editDataMappingKewenanganById(kodeKompetensi,idMappingKewenangan) 
            {
                $('#modalTambahMapping').modal("show");

                $.ajax({
                    url: '<?php echo site_url('master/input_kompetensi/load_detail_mapping_kewenangan'); ?>',
                    type: 'post',
                    dataType: 'json',
                    data: {
                        kode_jenis_kompetensi:kodeKompetensi,
                        id_mapping_kewenangan: idMappingKewenangan
                    },
                    beforeSend: function () {
                        
                    },
                    success: function (response) {

                       var master = response['master'];

                        //$('#inputSMF').select2("data", master['smf']);
                        //$('#inputAreaKlinis').select2("data", master['areaklinis']).trigger('change');
                       // $('#inputKFK').select2("data", master['kfk']);
                        //$('#inputPerawat').select2("data", master['levelperawat']);
                        //$('#inputJenjang').select2("data", master['jenjang']);
                        // var listAreaKlinis = areaKlinis[response.KODE_JENIS_KETENAGAKERJAAN];
                        // if( typeof listAreaKlinis != 'undefined' )
                        // {
                        //     let option = '';
                        //     $.each(listAreaKlinis, function(i,row){
                        //         option += '<option value="' +row.id+ '">' +row.text+ '</option>';
                        //     })
                        //     $('#inputAreaKlinis').empty().html(option);

                        //     if( response.EXP_AREA_KLINIS != null && response.EXP_AREA_KLINIS.length > 0 )
                        //     {
                        //         let selecetdAreaKlinis = response.EXP_AREA_KLINIS;
                        //         let listOptionKfk = [];
                        //         if( selecetdAreaKlinis.length > 0 ){
                        //             $.each(selecetdAreaKlinis, function(i,kdArklin){
                        //                 listOptionKfk.push(masterKfk[kdArklin])
                        //             });
                        //         }

                        //         let optionKfk = '';
                        //         for(let i=0; i<listOptionKfk.length; i++)
                        //         {
                        //             $.each(listOptionKfk[i], function(i, kfk){
                        //                 let disabled = ( kfk.is_disabled == 1 )?' disabled': '';
                        //                 optionKfk += '<option value="' +kfk.id+ '"' +disabled+ '>' +kfk.text+ '</option>';
                        //             })
                        //         }
                               
                        //         $('#inputKFK').empty().html(optionKfk);
                        //     }
                        //     else
                        //     {
                        //         $('#inputKFK').empty().html('');
                        //     }
                        // }
                        // else
                        // {
                        //     //$('#inputKFK').empty().html('');

                        // }



                       // console.log(listAreaKlinis);
                        //getAreaKlinis(response.KODE_JENIS_KETENAGAKERJAAN, response.KODE_AREA_KLINIS);
                        //loadDataKfk(response.KODE_JENIS_KETENAGAKERJAAN, response.EXP_AREA_KLINIS );
                        $('#inputKodeMapping').val(response.ID);
                        $('#inputTanggalAwal').val(response.TGL_AWAL);
                        $('#inputTanggalAkhir').val(response.TGL_AKHIR);
                        $('#inputKetenagakerjaan').val(response.KODE_JENIS_KETENAGAKERJAAN);
                        $('#inputKompetensi').val(response.KODE_KOMPETENSI);
                        $('#inputKewenangan').select2("data", {id: response.KODE_KEWENANGAN, text: response.NAMA_KEWENANGAN});
                        //$('#inputAreaKlinis').select2("data",listAreaKlinis);



                        $('#inputSMF').val(response.EXP_SMF).trigger('change');
                        $('#inputAreaKlinis').val(response.EXP_AREA_KLINIS).trigger('change');
                        $('#inputKFK').val(response.EXP_KFK).trigger('change');
                        $('#inputPerawat').val(response.EXP_LEVEL_PERAWAT).trigger('change');
                        $('#inputJenjang').val(response.EXP_KODE_JENJANG).trigger('change');


                        //$('#inputSMF').val(response.EXP_SMF).trigger("change");
                        //$('#inputAreaKlinis').val(response.EXP_AREA_KLINIS).trigger("change");
                        //$('#inputKFK').val(response.EXP_KFK).trigger("change");
                        //$('#inputPerawat').val(response.EXP_LEVEL_PERAWAT).trigger("change");
                        //$('#inputJenjang').val(response.EXP_KODE_JENJANG).trigger("change");
                        if (response.KODE_SUB_TIPE_PEGAWAI == '<?php echo KODE_SUB_TIPE_PEGAWAI_NAKES_LAIN; ?>') {
                            $('#inputSMF').prop('disabled', true);
                            $('#inputKFK').prop('disabled', true);
                            $('#inputPerawat').prop('disabled', true);
                            $('#inputAreaKlinis').select2('enable', false);
                        } else {
                            $('#inputSMF').prop('disabled', false);
                            $('#inputKFK').prop('disabled', false);
                            $('#inputPerawat').prop('disabled', false);
                            $('#inputAreaKlinis').select2('enable', true);
                        }
                    },
                    error: function () {
                        bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                    },
                    complete: function () {
                        
                    }
                });
            }

            function initKewenangan(ketenagakerjaan) {
                $('#inputKewenangan').select2({
                    placeholder: 'Pilih kewenangan...',
                    minimumInputLength: 0,
                    allowClear: true,
                    width: 'resolve',
                    ajax: {
                        url: "<?php echo site_url('master/input_kompetensi/loadDataKewenanganbyKetenagakerjaan'); ?>",
                        dataType: 'json',
                        data: function (term, page) {
                            return {
                                nama_kewenangan: term,
                                ketenagakerjaan: ketenagakerjaan
                            };
                        },
                        results: function (data, page) {
                            return {results: data.data};
                        }
                    }
                });
            };

            function saveMappingKewenanganKompetensi(submitForm) {
                    $.ajax({
                            url: '<?php echo site_url('master/input_kompetensi/saveMappingKewenanganKompetensi'); ?>',
                            type: 'post',
                            dataType: 'json',
                            data: {
                                params: submitForm
                            },
                            beforeSend: function () {
                                    //$('#btnSimpanMapping').prop('disabled', true)
                                showLoadingNotification("Menyimpan data. Mohon tunggu..");
                            },
                            success: function (response) {
                                    $('#btnTutupMapping').trigger('click');
                                    ajaxLoadDataMappingKewenangan(response.kodeKompetensi);
                            },
                            error: function () {
                                    bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                            },
                            complete: function () {
                                    hideLoadingNotification();
                            }
                    });
            }

            function previewMappingPDF(ketenagakerjaan) {
                    $.ajax({
                            url: '<?php echo site_url('master/input_kompetensi/saveMappingKewenanganKompetensi'); ?>',
                            type: 'post',
                            dataType: 'json',
                            data: {
                                params: submitForm
                            },
                            beforeSend: function () {
                                    $('#btnSimpanMapping').prop('disabled', true)
                            },
                            success: function (response) {
                                    $('#btnTutupMapping').trigger('click');
                                    ajaxLoadDataMappingKewenangan(response.kodeKompetensi);
                            },
                            error: function () {
                                    bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                            },
                            complete: function () {
                                    hideLoadingNotification();
                            }
                    });
            }

            function previewMappingPDF(ketenagakerjaan, kode_kfk, level_perawat, kode_jabfung) {
                    var url = "<?php echo site_url('master/input_kompetensi/previewMappingPDF') ?>" + "?" + 'kode_jenis_ketenagakerjaan=' + ketenagakerjaan+'&kode_kfk='+kode_kfk+'&level_perawat='+level_perawat+'&kode_jabfung='+kode_jabfung;
                    var windowName = 'Kewenangan Kompetensi';
                    window.open(url, windowName, "height=900,width=900");
            }

            function resetForm() {
                $('#inputKodeKompetensi').val('');
                $('#inputKodeMapping').val('');
                $('#inputTanggalAwal').val('');
                $('#inputTanggalAkhir').val('');
                $('#inputKetenagakerjaan').val(null).trigger('change');
                $('#inputKompetensi').val(null).trigger('change');
                $('#inputKewenangan').val(null).trigger('change');
                $('#inputSMF').val(null).trigger('change');
                $('#inputKFK').val(null).trigger('change');
                $('#inputPerawat').val(null).trigger('change');
                $('#inputJenjang').val(null).trigger('change');
                $('#inputAreaKlinis').val(null).trigger('change');
            }

            function disableForm() {
                $('#inputTanggalAwal').prop('disabled', true);
                $('#inputTanggalAkhir').prop('disabled', true);
                $('#inputSMF').prop('disabled', true);
                $('#inputKFK').prop('disabled', true);
                $('#inputPerawat').prop('disabled', true);
                $('#inputJenjang').prop('disabled', true);
                $('#inputKewenangan').select2('enable', false);
                $('#inputAreaKlinis').select2('enable', false);
            }

            function enableForm() {
                $('#inputTanggalAwal').prop('disabled', false);
                $('#inputTanggalAkhir').prop('disabled', false);
                if ($('#kodeSubTipePegawai').val() == '<?php echo KODE_SUB_TIPE_PEGAWAI_NAKES_LAIN; ?>') {
                    $('#inputSMF').prop('disabled', true);
                    $('#inputKFK').prop('disabled', true);
                    $('#inputPerawat').prop('disabled', true);
                    $('#inputAreaKlinis').select2('enable', false);
                } else {
                    $('#inputSMF').prop('disabled', false);
                    $('#inputKFK').prop('disabled', false);
                    $('#inputPerawat').prop('disabled', false);
                    $('#inputAreaKlinis').select2('enable', true);
                }               
                $('#inputJenjang').prop('disabled', false);
                $('#inputKewenangan').select2('enable', true);                
            }

            function getMaster(kdKetenagakerjaan,kdAreaKlinis){
                var jqxhr = $.ajax({
                    type: 'post',       
                    url: "<?php echo site_url('master/input_kompetensi/load_select2_data'); ?>/"+name,
                    data: {
                        kd_ketenagakerjaan: kdKetenagakerjaan,
                        kd_area_klinis:kdAreaKlinis
                    },
                    dataType: 'json',
                    async:false,
                    success: function(data) {
                        return data;
                    }
                }).responseText;
                return JSON.parse(jqxhr);
            }

    }); // end of document ready
    
</script>
<?php $this->load->view('sdm/view_general'); ?>