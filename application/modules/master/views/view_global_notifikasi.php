<style type="text/css">
	.bootboxNotification {
		/*	width: auto !important;
			left:48% !important;*/
	}
</style>
<div id="modalNotifikasiSistem" class="modal hide fade modal-center" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-body">
		<div class="notification-content"></div>
	</div>

	<div class="modal-footer">
		<button class="btn" data-dismiss="modal" aria-hidden="true">Close</button>
	</div>
</div>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script type="text/javascript">
	var params = <?= $params ?>;
	var module_id = <?= $module_id ?>;
	var group_id = <?= $group_id ?>;
	var expired = <?= $expired ?>;
	var showNotif = false;
	var varname = <?= $varname ?>;
	var inputFormName = null;
	var inputFormValue = null;
	var isModalShow = 0;

	function getPopUpNotification(params)
	{
		if( params['VAR_NAME'] != null )
		{
			$.each(varname, function (index, inputan) {
				if ($('#' + inputan['name']).length > 0)
				{
					if (inputan['type'] == 'dropdown')
					{
						var inputFormName = inputan['name'];
						var inputFormValue = $('#' + inputan['name']).val();
						if (inputFormValue != '' || inputFormValue != undefined) {
							loadDataNotification(params, params['GROUP_ID'], params['MODUL_ID'], inputFormName, inputFormValue);
						}
						//return false;
					} else if (inputan['type'] == 'select2')
					{
						var inputFormName = inputan['name'];
						var inputFormValue = $('#' + inputan['name']).val();
						if (inputFormValue != '' || inputFormValue != undefined) {
							loadDataNotification(params, params['GROUP_ID'], params['MODUL_ID'], inputFormName, inputFormValue);
						}
						//return false;
					}
				}
			});
		}else{
			loadDataNotification(params, params['GROUP_ID'], params['MODUL_ID'], null, null);
		}
	}

	function loadDataNotification(params, group_id, module_id, formName, formValue)
	{
		$.ajax({
			url: '<?= site_url('master/mst_notifikasi/get_notification') ?>',
			type: 'post',
			dataType: 'json',
			data: {params: params, group_id: group_id, module_id: module_id, inputFormName: formName, inputFormValue: formValue},
			beforeSend: function () {
				//bootbox.classes('bootboxNotification');
				//bootbox.hideAll();
				$('#modalNotifikasiSistem').modal("hide");
				$('.modal-backdrop').remove();
				//$('.modal-scrollable').remove();
			},
			success: function (response) {
				if (response['status'] == 1) {
					if (response['show_notif'] == 1) {
						generateNotification(response['message']);
					}
				} else {
					//bootbox.classes('bootboxNotification');
					$('#modalNotifikasiSistem').modal("hide");
				}
			},
			error: function () {
				console.log("Error load data notifications");
			}
		});
	}

	function generateNotification(txt) {
		//bootbox.alert(txt);
		$('.notification-content').empty().html(txt);
		$('#modalNotifikasiSistem').modal("show");
	}

	function downloadNotifikasi(query, header, notif_id)
	{
		//bootbox.hideAll();
		$('#modalNotifikasiSistem').modal("hide");
		$.fileDownload('<?= site_url('master/mst_notifikasi/download') ?>', {
			preparingMessageHtml: "Sedang melakukan proses download...",
			failMessageHtml: "Terjadi kesalahan saat download data. Silahkan hubungi Administrator",
			httpMethod: "POST",
			data: {query: query, header: header, notif_id: notif_id}
		});
	}

	$(document).ready(function () {
		//if( params['VAR_NAME'] == null){
			loadDataNotification(params,group_id,module_id);
			//console.log("oke");
		//}
		$.each(varname, function (index, inputan) {
			if (inputan['type'] == 'dropdown')
			{
				$('#' + inputan['name']).change(function () {
					var inputFormName = inputan['name'];
					var inputFormValue = $(this).val();
					if (inputFormValue != '' || inputFormValue != undefined) {
						loadDataNotification(params, params['GROUP_ID'], params['MODUL_ID'], inputan['name'], $(this).val());
					}
					//return false;
				});
			} else if (inputan['type'] == 'select2') {
				$('#' + inputan['name']).on('change', function (e) {
					var inputFormName = inputan['name'];
					var inputFormValue = e.val;
					if (inputFormValue != '' || inputFormValue != undefined) {
						loadDataNotification(params, params['GROUP_ID'], params['MODUL_ID'], inputan['name'], e.val);
					}
					//return false;
				});
			} else {
				loadDataNotification(params, group_id, module_id);
			}
		});

		setInterval(function (e) {
			var isModalShow = $('#modalNotifikasiSistem').is(':visible');
			if( isModalShow == false ){
				getPopUpNotification(params);
			}else{
				console.log("Modal masih tampil");
			}
		}, expired);

		// if (params['IS_TAMPIL'] == 2) {
		// 	var notif = setInterval(function (e) {
		// 		var isModalShow = $('#modalNotifikasiSistem').is(':visible');
		// 		if( !isModalShow ){
		// 			getPopUpNotification(params);
		// 		}else{
		// 			console.log("Modal masih tampil");
		// 		}
		// 	}, expired);
		// }else{
		// 	console.log("IS_TAMPIL = 0");
		// }
	});

</script>
