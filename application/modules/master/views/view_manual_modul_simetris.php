<style type="text/css">
    .alert { margin-top: 40px; margin-bottom: 0px; position:inherit; width:inherit;}
</style>
<script type="text/javascript">
    var link=document.createElement('link');
    link.rel='stylesheet';
    link.href="<?php echo base_url() ?>assets/css/global/trans_farmasi.css";
    $("head").append(link);
</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/dropzone.js"></script>
<div id="actions" class="row">
    <div class="span12">
        <div class="btn-group">
            <span class="btn btn-success fileinput-button">
            <i class="glyphicon glyphicon-plus"></i>
            <span>Add files...</span>
            </span>
            <button type="submit" class="btn btn-primary start">
            <i class="glyphicon glyphicon-upload"></i>
            <span>Start all upload</span>
            </button>
            <button type="reset" class="btn btn-warning cancel">
            <i class="glyphicon glyphicon-ban-circle"></i>
            <span>Cancel all upload</span>
            </button>
        </div>
    </div>
</div>
<div id="notifikasi" class="alert alert-info hide">
    <button type="button" class="close">&times;</button>
    <h4><p id="notifJudul"></p></h4>
    <p id="notifTeks"></p>
</div>
<div class="row">
    <div class="span12">
        <div class="files" id="previews">
            <div id="template" class="file-row">
                <!-- This is used as the file preview template -->
                <div>
                    <span class="preview"><img data-dz-thumbnail /></span>
                </div>
                <div>
                    <p class="name" data-dz-name></p>
                    <strong class="error text-danger" data-dz-errormessage></strong>
                </div>
                <div>
                    <p class="size" data-dz-size></p>
                    <div class="progress progress-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                        <div class="progress-bar progress-bar-success bar" style="width:0%;" data-dz-uploadprogress></div>
                    </div>
                </div>
                <div>
                    <table class="table table-bordered">
                        <tr>
                            <td>Nama Manual</td>
                            <td><input type="text" name="manual_name" class="input-manual-name"></td>
                        </tr>
                        <tr>
                            <td>Modul Aplikasi</td>
                            <td>
                                <select name="manual_application" class="input-manual-application">
                                <?php
                                    if (!empty($listApplication)) {
                                        foreach ($listApplication as $key => $value) {
                                            echo '<option value="'.$value->MA_ID.'">'.$value->MA_NAMA.'</option>';
                                        }
                                    }
                                ?>
                                </select>
                            </td>
                        </tr>
                    </table>
                </div>
                <div> 
                    <div class="btn-group start-upload-per-item">
                        <button class="btn btn-primary start">
                        <i class="glyphicon glyphicon-upload"></i>
                        <span>Start</span>
                        </button>
                        <button data-dz-remove class="btn btn-warning cancel">
                        <i class="glyphicon glyphicon-ban-circle"></i>
                        <span>Cancel</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>
<div class="row-fluid">
    <div class="subheader span4" style="text-align: left;">
        <span class="blinker">MASTER MANUAL MODUL SIMRS</span>
    </div>
    <div class="control-aksi span4" style="text-align: center;">
        <div class="input-prepend input-append" title="No Reg / No RM / Nama Pasien">
            <span class="add-on" style="margin-top: 0; width: 60px;">Kata Kunci</span>
            <input id="keyword" name="search_status_pas" type="text" class="input-medium" value="">
            <button id="btnProses" type="button" class="btn btn-success" style="width: 60px; height: 21px; font-size: 11px;"><i class="icon-ok icon-white"></i>&nbsp;Cari</button>
        </div>
    </div>
    <div class="control-aksi btn-group span4" style="text-align: right;">
        <button class="btn btn-success" type="button" id="btnAksiSimpan" <?php //if(empty($modul_privileges['add']) && empty($modul_privileges['edit'])) echo ' disabled '; ?>><i class="fa fa-lg fa-save"></i>&nbsp;<u>S</u>impan</button>
    </div>
</div>
<div class="form-wrapper">
    <div id="wrapperReadonly"></div>
    <!-- content goes here -->
    <div class="row-fluid">
        <div id="containerManualModul" class="span12">
            <div class="wrapper-judul">
                <h4 class="judul">Tabel Manual Modul Simetris</h4>
            </div>
            <form id="formManualModul" class="form-horizontal">
                <div id="hotManualModul" class="">
                    <!-- handsontable goes here -->
                </div>
            </form>
        </div>
    </div>
    <!-- end of content -->
</div>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/trans_farmasi.js"></script>
<!-- hidden modals go here -->
<div class="modalContainer">
    <div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
        <div class="spinner"></div>
        <div class="div-notif">
            <span id="loading-notif" class="label label-important">Menyimpan</span>
        </div>
    </div>
</div>

<script>
    // Get the template HTML and remove it from the doumenthe template HTML and remove it from the doument
    var previewNode = document.querySelector("#template");
    previewNode.id = "";
    var previewTemplate = previewNode.parentNode.innerHTML;
    previewNode.parentNode.removeChild(previewNode);
    
    var myDropzone = new Dropzone(document.body, { // Make the whole body a dropzone
      url: "<?php echo site_url('master/manual_modul_simetris/upload'); ?>", // Set the url
      thumbnailWidth: 80,
      thumbnailHeight: 80,
      parallelUploads: 20,
      previewTemplate: previewTemplate,
      autoQueue: false, // Make sure the files aren't queued until manually added
      previewsContainer: "#previews", // Define the container to display the previews
      clickable: ".fileinput-button" // Define the element that should be used as click trigger to select files.
    });
    
    myDropzone.on("addedfile", function(file) {
      // Hookup the start button
      file.previewElement.querySelector(".start").onclick = function() { myDropzone.enqueueFile(file); };
    });
    
    myDropzone.on("sending", function(file, xhr, formData) {
      var manual_name = file.previewElement.querySelector(".input-manual-name").value;
      var manual_application = file.previewElement.querySelector(".input-manual-application").value;
      formData.append('manual_name', manual_name);
      formData.append('manual_application', manual_application);
      // And disable the start button
      file.previewElement.querySelector(".start").setAttribute("disabled", "disabled");
    });

    myDropzone.on("success", function(file,response) {
      var response = JSON && JSON.parse(response) || $.parseJSON(response);
      if (response.status == 1) {
        var html = '<button data-dz-remove class="btn btn-danger delete"><i class="glyphicon glyphicon-trash"></i><span>Delete</span></button><span class="server_file" data-id="'+response.attachment_id+'"></span>';
        html += '<button class="btn btn-warning" onclick="$(this).parent().remove();">Close</button>';
        file.previewElement.querySelector(".start-upload-per-item").style.display = 'none';
        $(file.previewTemplate).append(html);
        var html = '<div class="alert alert-success">'+response.message+'</div>';
        $(file.previewTemplate).prepend(html);
      } else {
        var html = '<div class="alert alert-danger">'+response.message+'</div>';
        $(file.previewTemplate).prepend(html);
      }
    });
  
    myDropzone.on("removedfile", function(file) {
      var id_attachment = $(file.previewTemplate).children('.server_file').data('id');
      $.ajax({
            url: "<?php echo site_url('master/manual_modul_simetris/remove') ?>",
            type: 'POST',
            dataType: 'json',
            data: {
              id: id_attachment
            },
          })
          .done(function(respon) {
            if (respon.length > 0) {
              console.log('id '+id_attachment+' deleted');  
            }
          })
          .fail(function(jqXHR, textStatus) {})
          .always(function() {});
    });
    
    // Setup the buttons for all transfers
    // The "add files" button doesn't need to be setup because the config
    // `clickable` has already been specified.
    document.querySelector("#actions .start").onclick = function() {
      myDropzone.enqueueFiles(myDropzone.getFilesWithStatus(Dropzone.ADDED));
    };
    document.querySelector("#actions .cancel").onclick = function() {
      myDropzone.removeAllFiles(true);
    };

    var listRefAktifObj = {"1":"Aktif","2":"Disabled"},
        listRefAktif = ["Aktif","Disabled"],
        listRefAppObj = <?php echo json_encode($listApplicationModul['assoc']) ?>,
        listRefApp = <?php echo json_encode($listApplicationModul['array']) ?>,
        $hotManualModul = $('#hotManualModul'),
        hotManualModulPos = [],
        updatedData = [],
        $hotManualModulInstance;

    function hotRenderer(instance, td, row, col, prop, value, cellProperties) {
        if (cellProperties.type === 'checkbox') {
            Handsontable.CheckboxCell.renderer.apply(this, arguments);
        }
        else if (cellProperties.type === 'numeric') {
            Handsontable.NumericCell.renderer.apply(this, arguments);
        }
        else if (cellProperties.type === 'autocomplete') {
            Handsontable.AutocompleteCell.renderer.apply(this, arguments);
            td.title = 'Ketik untuk menampilkan pilihan...';
        }
        else if (cellProperties.type === 'date') {
            Handsontable.DateCell.renderer.apply(this, arguments);
        }
        else{
            Handsontable.TextCell.renderer.apply(this, arguments);
        };
        // styling readonly
        if (cellProperties.readOnly == true) {
            td.className += ' readonly';
        }
        // styling center
        if (cellProperties.align === 'center') {
            td.style.textAlign = 'center';
        };
        // styling custom class
        if (cellProperties.class) {
            td.className += ' '+cellProperties.class;
        };
        // styling bg color
        if (cellProperties.backgroundColor) {
            td.style.backgroundColor = cellProperties.backgroundColor;
        };

        $(td).parent('tr').removeClass('warnahijau');
        $(td).parent('tr').removeClass('warnakuning');
        $(td).parent('tr').removeClass('warnamerah');
        $(td).parent('tr').removeClass('warnabiru');
        if (instance.getDataAtRowProp(row,'ref_status_kunj_kode_byr') === '08') {
            $(td).parent('tr').addClass('warnamerah');
        }
        else if (instance.getDataAtRowProp(row,'ref_status_kunj_kode_byr') === '09') {
            $(td).parent('tr').addClass('warnakuning');
        }
        else if (instance.getDataAtRowProp(row,'ref_status_kunj_kode_byr') === '10') {
            $(td).parent('tr').addClass('warnahijau');
        }
        else if (instance.getDataAtRowProp(row,'ref_status_kunj_kode_byr') === '17') {
            $(td).parent('tr').addClass('warnabiru');
        };
        td.style.color = 'black';
        td.style.fontWeight = 'bold';
    }; // end of hotRenderer

    function hotAfterChange(chg, src) {
        if (src === 'edit') {
            if (chg) {

            };
        };
    }; // end of hotAfterChange

    function initHotManualModul() {
        updatedData = [];
        if($hotManualModulInstance){
            $hotManualModulInstance.destroy();
        };
        $('#btnHapusManualModul').prop('disabled', true);

        $hotManualModul.html('');
        $hotManualModul.handsontable({
            autoWrapRow: true,
            data: [],
            scrollH: 'auto',
            scrollV: 'auto',
            stretchH: 'all',
            fillHandle: false,
            multiSelect: false,
            removeRowPlugin: true,
            rowHeaders: false,
            currentRowClassName: 'hot-current-row',
            enterMoves: function(evt) {
                if (evt.ctrlKey || evt.altKey) {
                    return {row: 0,col: 0};
                } else{
                    return {row: 0,col: 1};
                };
            },
            enterBeginsEditing: false,
            width: function () {
                return $hotManualModul.width();
            },
            height: function () {
                return $(window).height() - 250;
            },
            colWidths: [10,100,100,30,80],
            dataSchema: {
                mmms_kode: null,
                mmms_nama: null,
                mmms_file: null,
                mmms_isaktif: null,
                mmms_kode_isaktif: null,
                mst_application_ma_id: null,
                mst_application_ma_nama: null,
            },
            colHeaders: [
                'No',
                'Nama Manual',
                'Nama File',
                'Status Aktif',
                'Modul Aplikasi'
            ],
            columns: [
                {data: 'mmms_kode', type: 'text', align: 'center', readOnly: true},
                {data: 'mmms_nama', type: 'text', align: 'left', readOnly: false},
                {data: 'mmms_file', type: 'text', align: 'left', readOnly: true},
                {
                    data: 'mmms_isaktif', 
                    type: 'autocomplete',
                    editor: Handsontable.AutocompleteEditor,
                    source: listRefAktif,
                    strict: true,
                },
                {
                    data: 'mst_application_ma_nama', 
                    type: 'autocomplete',
                    editor: Handsontable.AutocompleteEditor,
                    source: listRefApp,
                    strict: true,
                }
            ],
            cells: function (row, col, prop) {
                this.renderer = hotRenderer;
            },
            afterChange: function(chg, src) {
                hotAfterChange(chg, src);
                if (src === 'edit') {
                    if (chg && chg[0][2] != chg[0][3]) {
                        if(chg[0][1] == 'mmms_isaktif') {
                            var temp_status_text = chg[0][3];
                            $.each(listRefAktifObj, function(index, val) {
                                if(val == temp_status_text) {
                                    $hotManualModul.handsontable('setDataAtRowProp',chg[0][0],'mmms_kode_isaktif',index,'ubah_status');
                                    return false;
                                };
                            });
                        };
                        if(chg[0][1] == 'mst_application_ma_nama') {
                            var temp_status_text = chg[0][3];
                            $.each(listRefAppObj, function(index, val) {
                                if(val == temp_status_text) {
                                    $hotManualModul.handsontable('setDataAtRowProp',chg[0][0],'mst_application_ma_id',index,'ubah_status');
                                    return false;
                                };
                            });
                        };

                        if(chg[0][1] == 'mmms_isaktif' || chg[0][1] == 'mst_application_ma_nama' || chg[0][1] == 'mmms_nama') {
                            updatedData[chg[0][0]] = $hotManualModul.handsontable('getDataAtRow',chg[0][0]);
                        };
                    };
                };
            },
            afterSelection: function (r, c, r2, c2) {
                hotManualModulPos = $hotManualModul.handsontable('getSelected');
            },
        });
        
        $hotManualModulInstance = $hotManualModul.handsontable('getInstance');
        <?php if(!$modul_privileges['add'] || !$modul_privileges['edit']) : ?>
        //$hotManualModul.handsontable({readOnly: true});
        <?php endif; ?>
    };

    function loadDataManualModul() {
        $('#loading-notif').text('Mengambil data...')
        $('#loading').modal('show');
        $.ajax({
            url: "<?php echo site_url('master/manual_modul_simetris/load_manual') ?>",
            type: 'POST',
            dataType: 'json',
            data: {
                q: $('#keyword').val(),
            },
        })
        .done(function(respon) {
            if (respon) {
                initHotManualModul();
                $hotManualModulInstance.loadData(respon);
                $hotManualModulInstance.selectCell(0,0);
            };
        })
        .fail(function(jqXHR, textStatus) {
            $('p#notifTeks').text('Error mengambil data manual modul');
            $('p#notifJudul').text('Informasi');
            $('#notifikasi').fadeIn('500');
            window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
        })
        .always(function() {
            $('#loading').modal('hide');
        });
    };

    function simpanManualModul() {
        $('#loading-notif').text('Menyimpan...')
        $('#loading').modal('show');
        $.ajax({
            url: "<?php echo site_url('master/manual_modul_simetris/save_manual') ?>",
            type: 'POST',
            dataType: 'json',
            data: {
                manual_modul: updatedData,
            },
        })
        .done(function(respon) {
            $('p#notifTeks').html(respon.msg);
        })
        .fail(function(jqXHR, textStatus) {
            $('p#notifTeks').text('Gagal mengupdate data!');
        })
        .always(function() {
            $('p#notifJudul').text('Informasi');
            $('#notifikasi').fadeIn('500');
            $('#loading').modal('hide');
            window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
        });
    };

    $('#btnProses').on('click', function(event) {
        initHotManualModul();
        loadDataManualModul();
    });

    $(document).ready(function() {
        initHotManualModul();

        $('#btnAksiSimpan').on('click', function(evt) {
            simpanManualModul();
        });
    });
</script>