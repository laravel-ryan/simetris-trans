<script type="text/javascript" src="<?php echo base_url('assets/js/tinymce-6/tinymce.min.js'); ?>"></script>
<!-- <script type="text/javascript" src="<?php //echo base_url('assets/js/tinymce/jquery.tinymce.min.js'); ?>"></script>
 -->
<div id="mdlVerifInputIkt" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #7CB342; color: #FFFFFF;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><strong><span class="settingMasterTitle"></span>VERIFIKASI INPUT IKT</strong></h4>
      </div>
      <div class="modal-body">
        <form class="form-horizontal" id="frmVerifIkt">
			<input type="hidden" name="idTransIkt" id="idTransIkt">
			<div class="form-group">
		    <label for="statusVerif" class="control-label col-sm-3">Status Verif :  </label>
		    <div class="col-sm-9">
		    	<label class="radio-inline">
				  <input type="radio" name="statusVerif" id="statusVerif0" value="0"> Belum Verif
				</label>
				<label class="radio-inline">
				  <input type="radio" name="statusVerif" id="statusVerif1" value="1"> Terima
				</label>
				<label class="radio-inline">
				  <input type="radio" name="statusVerif" id="statusVerif2" value="2"> Tolak
				</label>
		  	</div>
		  </div>
		  <div class="form-group">
		    <label for="catatanVerif" class="control-label col-sm-3">Catatan Verif : </label>
		    <div class="col-sm-9">
		    	<textarea name="catatanVerif" id="catatanVerif" class="form-control input-sm"></textarea>
		  	</div>
		  </div>
		</form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">BATAL</button>
        <button type="button" class="btn btn-primary" id="btnSimpanVerifIkt">SIMPAN</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


<div id="mdlJustifikasiInputIkt" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #7CB342; color: #FFFFFF;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><strong><span class="settingMasterTitle"></span>JUSTIFIKASI INPUT IKT</strong></h4>
      </div>
      <div class="modal-body">
	        <form class="form-horizontal" id="frmJustifikasiIkt">
	        	<hr>
						<input type="hidden" name="idTransIktForJustifikasi" id="idTransIktForJustifikasi">
					  <div class="form-group">
					    <label for="catatanJustifikasi" class="control-label col-sm-3">Catatan Justifikasi : </label>
					    <div class="col-sm-9" id="catatanJustifikasiWrapper">
					    	<!-- <textarea name="catatanJustifikasi" id="catatanJustifikasi" class="form-control input-sm"></textarea> -->
					  	</div>
					  </div>
					  <div class="form-group">
					    <label for="statusVerif" class="control-label col-sm-3">File : </label>
					    <div class="col-sm-9">
					    	<input type="file" name="fileJustifikasi" id="fileJustifikasi">
					  	</div>
					  </div>
					</form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" id="closeMdlJustifikasiInputIkt">TUTUP</button>
        <button type="button" class="btn btn-primary" id="btnSimpanJustifikasiIkt">SIMPAN</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div id="mdlViewFileKamusIndikator" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #7CB342; color: #FFFFFF;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title text-center"><strong>VIEW FILE</strong></h4>
      </div>
      <div class="modal-body">
      		<form class="form-horizontal">
				<div class="col-sm-12" id="imgFileViewKamusIndikator" style="margin-bottom: 10px;">
					
				</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">TUTUP</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div id="mdlViewJustifikasiInputIkt" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #7CB342; color: #FFFFFF;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><strong><span class="settingMasterTitle"></span>VIEW JUSTIFIKASI</strong></h4>
      </div>
      <div class="modal-body">
      		<form class="form-horizontal">
	 				  <div class="form-group">
					    <label for="catatanJustifikasiView" class="control-label col-sm-3"><strong>Catatan Justifikasi :</strong> </label>
					    <div class="col-sm-9">
					    	<div class="form-control-static" id="catatanJustifikasiView">
					    		
					    	</div>
					  	</div>
					  </div>
					  <div class="form-group">
					    <label for="pembuatJustifikasi" class="control-label col-sm-3"><strong>Pembuat Justifikasi : </strong></label>
					    <div class="col-sm-9">
					    	<p class="form-control-static" id="pembuatJustifikasi"></p>
					  	</div>
					  </div>
					  <div class="form-group">
					    <label for="fileView" class="control-label col-sm-3"><strong>File View : </strong></label>
					    <div class="col-sm-9">
					  	</div>
					  </div>
					</form>
					<div class="col-sm-12" id="imgJustifikasiView" style="margin-bottom: 10px;">
						
					</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">TUTUP</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


<div id="mdlViewFileKKP" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #7CB342; color: #FFFFFF;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title text-center"><strong><span class="settingMasterTitle"></span>VIEW FILE KKP</strong></h4>
      </div>
      <div class="modal-body">
					<div class="col-sm-12" id="imgKKPView" style="margin-bottom: 10px;">
						
					</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">TUTUP</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div class="row">
	<div class="col-sm-12">
		<form>
			<input type="hidden" name="id_mst_ikt_rs" id="id_mst_ikt_rs" value="<?php echo $id_mst_ikt_rs; ?>">
		</form>
		<button style="margin-left: 10px;" type="button" class="btn btn-success" id="lihatKamusIndikator">Lihat Kamus Indikator</button>
		<!-- <strong><span style="background-color:#29abe0; color: #ffffff; margin-left:10px; padding:5px;">Verifikasi Input IKT</span></strong> -->
	    <table id="tblVerifInputIktRsDefault" class="table table-responsive" style="width: 100%;"></table>
	</div>
</div>

<script type="text/javascript">
	var mVerifInputIktRsDefault = (function() {

		var isInitializedTinymce = false;
		var imgJustifikasiSrc = '<img src="<?php echo base_url('assets/img/no-image-found.jpg'); ?>" class="img-responsive" alt="Responsive image">';

		function enableForm(container, notSelector) {
			$(container).find('input, select, textarea').not(notSelector).each(function (i, val) {
				$(this).prop('disabled', false);
			});
		}

		function disableForm(container) {
			$(container).find('input, select, textarea').each(function (i, val) {
				$(this).prop('disabled', true);
			});
		}

		function clearForm(container, notSelector) {
			$(container).find('input, select, textarea').not(notSelector).each(function (i, val) {
				$this = $(this);
				if ($this.prop('tagName').toLowerCase() == 'select') {
					$this.val($(this).find('option').eq(0).val());
				} else if ($this.prop('tagName').toLowerCase() == 'input' || $this.prop('tagName').toLowerCase() == 'textarea') {
					$this.val('');
				}
			});
		}

		function simpan() {
			var form = $('#frmVerifIkt')[0];
			var data = new FormData(form);
			var tahun = $('a.active_nav_year').data('year');
			var id_mst_ikt_rs = $('#id_mst_ikt_rs').val();
			var statusVerif = $('input[name="statusVerif"]:checked').val();
			data.append("tahun", tahun);
			data.append("id_mst_ikt_rs", id_mst_ikt_rs);
			data.append("statusVerif", statusVerif);

			
			$.ajax({
				url: '<?php echo site_url('main/input_ikt_rs/verifInputIkt'); ?>',
				type: 'post',
				dataType: 'json',
				data: data,
				enctype: 'multipart/form-data',
				processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
				contentType: false,
				async: false,
				//cache: false,		
				beforeSend: function () {
				   $('#modal-body').addClass('panel-loading');
				},
				success: function(response){
					if(response.status){
						$tableInstance.clear().rows.add(response.data).draw();
						$('#mdlVerifInputIkt').modal('hide');
					}						
					bootbox.alert(response.msg);
					
				},
				error: function (jqXHR) {
				    if (jqXHR.responseText.indexOf("submitLogin") > 0) {
						bootbox.alert("Sesi Anda telah habis. Silakan login kembali.", function () {
					    window.location.href = '<?php echo site_url('info/login'); ?>';
					});
				    } else {
						bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
				    }
				},
				complete: function (jqXHR) {
				    $('#modal-body').removeClass('panel-loading');
				}
			});
		}

		function simpanJustifikasi() {
			var form = $('#frmJustifikasiIkt')[0];
			var data = new FormData(form);
			var catatanJustifikasi = tinyMCE.get('catatanJustifikasi').getContent();
			var tahun = $('a.active_nav_year').data('year');
			var id_mst_ikt_rs = $('#id_mst_ikt_rs').val();
			
			data.delete("catatanJustifikasi");
			data.append("catatanJustifikasi", catatanJustifikasi);
			data.append("tahun", tahun);
			data.append("id_mst_ikt_rs", id_mst_ikt_rs);

			$.ajax({
				url: '<?php echo site_url('main/input_ikt_rs/simpanJustifikasi'); ?>',
				type: 'post',
				dataType: 'json',
				data: data,
				async: false,
				enctype: 'multipart/form-data',
				processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
				contentType: false,
				cache: false,		
				beforeSend: function () {
				  $('#modal-body').addClass('panel-loading');
				},
				success: function(response) {
					bootbox.alert(response.msg);
					if (response.status) {
						$tableInstance.clear().rows.add(response.data).draw();
						// $("textarea#catatanJustifikasi").tinymce().remove();
						$('textarea#catatanJustifikasi').parent().empty();
						$('#mdlJustifikasiInputIkt').modal('hide');
					}
				},
				error: function (jqXHR) {
				    bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
				},
				complete: function (jqXHR) {
				  $('#modal-body').removeClass('panel-loading');
				}
	    });
		}

		function batal(id_trans_ikt) {
			var tahun = $('a.active_nav_year').data('year');
			var id_mst_ikt_rs = $('#id_mst_ikt_rs').val();
			
			$.ajax({
				url: '<?php echo site_url('main/input_ikt_rs/batalVerifInputIkt'); ?>',
				type: 'post',
				dataType: 'json',
				data: {
					tahun : tahun,
					id_mst_ikt_rs : id_mst_ikt_rs,
					id_trans_ikt : id_trans_ikt
				},
				// enctype: 'multipart/form-data',
				// processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
				// contentType: false,
				async: false,
				//cache: false,		
				beforeSend: function () {
				   $(document).addClass('panel-loading');
				},
				success: function(response){
					if(response.status){
						$tableInstance.clear().rows.add(response.data).draw();
					}						
					bootbox.alert(response.msg);
					
				},
				error: function (jqXHR) {
				    if (jqXHR.responseText.indexOf("submitLogin") > 0) {
						bootbox.alert("Sesi Anda telah habis. Silakan login kembali.", function () {
					    window.location.href = '<?php echo site_url('info/login'); ?>';
					});
				    } else {
						bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan muat ulang halaman.");
				    }
				},
				complete: function (jqXHR) {
				    $(document).removeClass('panel-loading');
				}
			});
		}

		var $tableInstance = null;
		var initTable = function () {
		    $tableInstance = $('#tblVerifInputIktRsDefault').DataTable({
			scrollY: "460px",
			scrollX: true,
			bSort:false,
			scrollCollapse: true,
			paging: false,
			dom: 't',
			createdRow: function( row, data, dataIndex){
                if( data.STATUS_VERIF == '1'){
                    $(row).addClass('success');
                }
                else if( data.STATUS_VERIF == '2' ){
                	$(row).addClass('danger');	
                }
                else{
                	$(row).addClass('warning');	
                }
            },
			ajax: {
			    url: '<?php echo site_url('main/input_ikt_rs/loadDTTransIkt'); ?>',
			    type: 'post',
			    dataType: 'json',
			    data: {
			    	id_mst_ikt_rs : $('#id_mst_ikt_rs').val(),
			    	tahun: $('a.active_nav_year').data('year')
			    },
			    error: function (jqXHR, textStatus, errorThrown) {

			    }
			},
			columns: [
				{data: "BULAN_TEXT_TERKATEGORI", title: "BULAN"},
				{data: "NILAI", title: "NILAI"},
				{
					data: null,
					title: 'FILE KKP',
					className: 'nowrap',
					render: function (data, type, full, meta) {
					    var buttons = '';
					    var disabled = 'disabled';
					    if(data.FILE_KKP != '' && data.FILE_KKP != null && data.FILE_KKP != 'undefined'){
					    	disabled = '';
					    }
					    buttons = '<button type="button" class="btn btn-success btn-sm" onClick="mVerifInputIktRsDefault.lihatKKP(this)" data-trans-id="' + data.ID + '" '+disabled+'><span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span></button>';
					    return buttons;
					}
				},
				{data: "TGL_INPUT", title: "TGL INPUT"},
				{data: "CATATAN_VERIF", title: "CATATAN VERIF"},
				{
					data: null,
					title: 'STATUS VERIF',
					className: 'nowrap',
					render: function (data, type, full, meta) {
					    var buttons = '';
					    if(data.STATUS_VERIF == '1'){
					    	buttons += '<span class="label label-success">TERVERIF</span>';				    	
					    }
					    else if(data.STATUS_VERIF == '2'){
					    	buttons += '<span class="label label-danger">DITOLAK</span>';		
					    }
					    else{
					   		buttons += '<span class="label label-warning">BELUM VERIF</span>';		
					    }
					    return buttons;
					}
				},
			  {
				data: null,
				title: 'AKSI',
					render: function (data, type, full, meta) {
					    var buttons = '';
					     buttons += '<button type="button" class="btn btn-success btn-sm" onClick="mVerifInputIktRsDefault.verifTransIktRsDefault(this)" data-trans-id="' + data.ID + '"><span class="glyphicon glyphicon-edit" aria-hidden="true"></i> Ubah Status Verif</button>';	
					    // if(data.STATUS_VERIF == '1'){
					    // buttons += '<button type="button" class="btn btn-danger btn-sm" onClick="batalVerifTransIktRsDefault(this)" data-trans-id="' + data.ID + '"><span class="glyphicon glyphicon-edit" aria-hidden="true"></i> Batal Verif</button>';				    	
					    // }
					    // else{
					    // buttons += '<button type="button" class="btn btn-success btn-sm" onClick="verifTransIktRsDefault(this)" data-trans-id="' + data.ID + '"><span class="glyphicon glyphicon-edit" aria-hidden="true"></i> Verif</button>';		
					    // }
					    return buttons;
					},
					orderable: false
			  },
			  {
				data: null,
				title: 'JUSTIFIKASI',
					render: function (data, type, full, meta) {
					    var buttons = '';
					    if(data.IS_ALLOW_INPUT_JUSTIFIKASI == 1){
					    	buttons = '<button type="button" class="btn btn-success btn-sm" onClick="mVerifInputIktRsDefault.inputJustifikasi(this)" data-trans-id="' + data.ID + '"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Justifikasi</button>';	
					    }
					    
					    // if(data.STATUS_VERIF == '1'){
					    // buttons += '<button type="button" class="btn btn-danger btn-sm" onClick="batalVerifTransIktRsDefault(this)" data-trans-id="' + data.ID + '"><span class="glyphicon glyphicon-edit" aria-hidden="true"></i> Batal Verif</button>';				    	
					    // }
					    // else{
					    // buttons += '<button type="button" class="btn btn-success btn-sm" onClick="verifTransIktRsDefault(this)" data-trans-id="' + data.ID + '"><span class="glyphicon glyphicon-edit" aria-hidden="true"></i> Verif</button>';		
					    // }
					    return buttons;
					},
					orderable: false
				},
					{
					data: null,
					title: 'LIHAT JUSTIFIKASI',
					render: function (data, type, full, meta) {
					    var disabled = 'disabled';
					    var buttons = ''
					    if(data.KETERANGAN_JUSTIFIKASI != '' && data.KETERANGAN_JUSTIFIKASI != null){
					    	disabled = '';
					    }
					    if(data.IS_ALLOW_INPUT_JUSTIFIKASI == 1){
					    	buttons = '<button type="button" class="btn btn-success btn-sm" onClick="mVerifInputIktRsDefault.lihatJustifikasi(this)" data-trans-id="' + data.ID + '" '+disabled+'><span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span> Lihat Justifikasi</button>';	
					    }
					    // if(data.STATUS_VERIF == '1'){
					    // buttons += '<button type="button" class="btn btn-danger btn-sm" onClick="batalVerifTransIktRsDefault(this)" data-trans-id="' + data.ID + '"><span class="glyphicon glyphicon-edit" aria-hidden="true"></i> Batal Verif</button>';				    	
					    // }
					    // else{
					    // buttons += '<button type="button" class="btn btn-success btn-sm" onClick="verifTransIktRsDefault(this)" data-trans-id="' + data.ID + '"><span class="glyphicon glyphicon-edit" aria-hidden="true"></i> Verif</button>';		
					    // }
					    return buttons;
					},
					orderable: false
			  	}
			],
			// responsive: {
			//     details: {
			// 		display: $.fn.dataTable.Responsive.display.childRowImmediate,
			// 			//type: ''
			//     }
			// },
			rowCallback: function (row, data) {
			    $(row).attr('id', data.ID);
			}
		    });
		};
		initTable();

		function verifTransIktRsDefault(elem) {
			$('#mdlVerifInputIkt').modal('show');
			$('input[type=radio][name=statusVerif]').removeAttr('checked');
			var data = mVerifInputIktRsDefault.dataTable.row( $(elem).parents('tr') ).data();
			
			$('#idTransIkt').val(data.ID);
			if(data.STATUS_VERIF == '1'){
		    	$('input[type=radio][name=statusVerif]#statusVerif1').prop('checked', 'checked');
		    	$('#catatanVerif').prop('disabled', false);				    	
		    }
		    else if(data.STATUS_VERIF == '2'){
		    	$('input[type=radio][name=statusVerif]#statusVerif2').prop('checked', 'checked');
		    	$('#catatanVerif').prop('disabled', false);				    	
		    }
		    else{
		    	$('input[type=radio][name=statusVerif]#statusVerif0').prop('checked', 'checked');
		    	$('#catatanVerif').val('');
		    	$('#catatanVerif').prop('disabled', true);				    	
		    }
		    $('#catatanVerif').val(data.CATATAN_VERIF);
		}

		function batalVerifTransIktRsDefault(elem) {
			var data = mVerifInputIktRsDefault.dataTable.row( $(elem).parents('tr') ).data();

			bootbox.dialog({
			    title: '',
			    message: "<strong>Apakah anda yakin akan melanjutkan batal verifikasi ?</strong>",
			    size: 'small',
			    buttons: {
			        cancel: {
			            label: "Tidak",
			            className: 'btn-primary',
			            callback: function(){
			                
			            }
			        },
			        ok: {
			            label: "Ya",
			            className: 'btn-success',
			            callback: function(){
			                mVerifInputIktRsDefault.batal(data.ID);
			            }
			        }
			    }
			});
		}

		function inputJustifikasi(elem){
			var data = mVerifInputIktRsDefault.dataTable.row( $(elem).parents('tr') ).data();

			$('#idTransIktForJustifikasi').val(data.ID);
			$('#fileJustifikasi').val('');
			$('#mdlJustifikasiInputIkt').modal('show');
			$('#catatanJustifikasiWrapper').html('<textarea name="catatanJustifikasi" id="catatanJustifikasi" class="form-control input-sm"></textarea>');
			tinymce.init({
        selector: 'textarea#catatanJustifikasi',
			  // toolbar: 'undo redo | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist | link',
			  toolbar: 'undo redo | bold italic underline | bullist numlist',
			  // setup: function(editor) {
			  //   editor.on('init', function() {
			  //     mVerifInputIktRsDefault.isInitializedTinymce= true;
			  //   });
			  // }
			  plugins: 'wordcount lists advlist',
		   	init_instance_callback: function (editor) {
		      $(editor.getContainer()).find('button.tox-statusbar__wordcount').click();  // if you use jQuery
		   	},
		   	lists_indent_on_tab: false,
		   	setup: function (editor) {
		      editor.on('init', function (e) {
		        editor.setContent(data.KETERANGAN_JUSTIFIKASI);
		      });
		    }
			});
			// console.log(data.KETERANGAN_JUSTIFIKASI);
			// tinymce.activeEditor.setContent(data.KETERANGAN_JUSTIFIKASI);
		}

		function lihatKamusIndikator(){
			var id_mst_ikt_rs = $('#id_mst_ikt_rs').val();
			
			$('#imgFileViewKamusIndikator').empty();
			var iframe = '<iframe src="<?php echo site_url('main/mst_ikt_rs/viewKamusIndikator'); ?>/' + id_mst_ikt_rs + '" frameborder="0" width="100%" height="400px"></iframe>';
			$('#imgFileViewKamusIndikator').html(iframe);

			$('#mdlViewFileKamusIndikator').modal('show');
		}

		function lihatJustifikasi(elem){
			var data = mVerifInputIktRsDefault.dataTable.row( $(elem).parents('tr') ).data();

			$('#catatanJustifikasiView').empty();
			$('#catatanJustifikasiView').html(data.KETERANGAN_JUSTIFIKASI);
			var USERINSERT_JUSTIFIKASI_TEXT = ''
			if(data.USERINSERT_JUSTIFIKASI_TEXT == null){
				USERINSERT_JUSTIFIKASI_TEXT = '-';
			}
			else{
				USERINSERT_JUSTIFIKASI_TEXT = data.USERINSERT_JUSTIFIKASI_TEXT
			}
			$('p#pembuatJustifikasi').text(USERINSERT_JUSTIFIKASI_TEXT);
			
			$('#imgJustifikasiView').empty();
			var iframe = '<iframe src="<?php echo site_url('main/input_ikt_rs/viewFileJustifikasi'); ?>/' + data.ID + '" frameborder="0" width="100%" height="400px"></iframe>';
			$('#imgJustifikasiView').html(iframe);

			$('#mdlViewJustifikasiInputIkt').modal('show');
		}

		function lihatKKP(elem) {
			var data = mVerifInputIktRsDefault.dataTable.row( $(elem).parents('tr') ).data();
			
			$('#imgKKPView').empty();
			var iframe = '<iframe src="<?php echo site_url('main/input_ikt_rs/viewFileKKP'); ?>/' + data.ID + '" frameborder="0" width="100%" height="500px"></iframe>';
			$('#imgKKPView').html(iframe);

			$('#mdlViewFileKKP').modal('show');
		}


		var _static = {
		    dataTable: $tableInstance,
		    enableForm: enableForm,
		    simpan: simpan,
		    simpanJustifikasi : simpanJustifikasi,
		    disableForm:disableForm,
		    clearForm:clearForm,
		    batal:batal,
		    imgJustifikasiSrc: imgJustifikasiSrc,
		    verifTransIktRsDefault : verifTransIktRsDefault,
				batalVerifTransIktRsDefault : batalVerifTransIktRsDefault,
				inputJustifikasi : inputJustifikasi,
				lihatJustifikasi : lihatJustifikasi,
				lihatKKP: lihatKKP,
			lihatKamusIndikator:lihatKamusIndikator
		};

		return _static;
	})();
	// $(document).on('focusin', (e) => {
 //         if (e.target.closest(".tox-tinymce-aux, .moxman-window, .tam-assetmanager-root") !== null) {
 //         e.stopImmediatePropagation();
 //   }
 //  });
	$(document).ready(function(){
		// $('#catatanJustifikasi').tinymce({
		$('#closeMdlJustifikasiInputIkt').on('click', function(e) {
			e.preventDefault();
			// $("textarea#catatanJustifikasi").tinymce().remove();
			$('textarea#catatanJustifikasi').parent().empty();

			$('#mdlJustifikasiInputIkt').modal('hide');
		});

		mVerifInputIktRsDefault.dataTable.columns.adjust();

		$('#btnSimpanJustifikasiIkt').on('click', function(e) {
			e.preventDefault();
			mVerifInputIktRsDefault.simpanJustifikasi();		
		});

		$(document).on('click', '.batalVerifTransIktRsDefault', function(e) {
			e.preventDefault();
			console.log('yes');
		});
		
		$('#mdlVerifInputIkt').on('hide.bs.modal', function() {
			//mVerifInputIktRsDefault.clearForm('#frmVerifIkt', 'input[type=radio][name=statusVerif]');
		});
		$('#btnSimpanVerifIkt').on('click', function(e) {
			e.preventDefault();
			mVerifInputIktRsDefault.simpan();
		});

		$('input[type=radio][name=statusVerif]').on('change', function() {
			var x = $('input[name="statusVerif"]:checked').val();
			if(x == '1'){
				$('#catatanVerif').attr('disabled', false);
			}
			else if(x == '2'){
				$('#catatanVerif').attr('disabled', false);
			}
			else{
				$('#catatanVerif').val('');
				$('#catatanVerif').attr('disabled', true);
			}
		});

		$('#lihatKamusIndikator').on('click', function(e) {
			e.preventDefault();
			mVerifInputIktRsDefault.lihatKamusIndikator();
		});
	}); 

	
</script>

