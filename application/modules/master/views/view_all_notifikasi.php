<style type="text/css">
	.bootboxNotification {
		/*	width: auto !important;
			left:48% !important;*/
	}
</style>
<?php 
if( !empty($bootstrap3) && $bootstrap3 === TRUE )
{
?>
<div class="modal fade" tabindex="-1" role="dialog" id="modalAllNotifikasiSistem">
	<div class="modal-dialog" role="document">
		<div class="modal-content">

			<div class="modal-body">
				<div class="content-notification"></div>
			</div>

			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<?php
}
else
{
?>
<div id="modalAllNotifikasiSistem" class="modal hide fade modal-center" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-body">
		<div class="content-notification"></div>
	</div>

	<div class="modal-footer">
		<button class="btn" data-dismiss="modal" aria-hidden="true">Close</button>
	</div>
</div>
<?php 
}
?>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script type="text/javascript">
	var statusModalShow = false;
	var gTmpModalContent = "";
	var supportToastr2 =  toastr;
	var option2 = {
		positionClass : "toast-top-right",
		closeButton : false,
		debug : false,
		newestOnTop : false,
		progressBar : false,
		preventDuplicates : false,
		onclick : null,
		showDuration: "300",
		hideDuration: "0",
		timeOut: "10000",
		extendedTimeOut: "5000",
		showEasing: "swing", 
		hideEasing: "linear", 
		showMethod: "fadeIn", 
		hideMethod: "fadeOut", 
		tapToDismiss: true,
		"onclick": function () {

			return false;
		},
		onShown: function () {
		},
		onHidden: function () {
		}
	};

	function getPopUpNotification(params)
	{
		loadDataAllNotification();
	}

	function loadDataAllNotification(params, group_id, module_id, formName, formValue)
	{
		$.ajax({
			url: '<?= site_url('master/mst_notifikasi/get_all_notification') ?>',
			type: 'post',
			dataType: 'json',
			data: {},
			beforeSend: function () {
				//bootbox.classes('bootboxNotification');
				//bootbox.hideAll();
				$('#modalAllNotifikasiSistem').modal("hide");
				// $('.modal-backdrop').remove();
				//$('.modal-scrollable').remove();
			},
			success: function (response) {
				if (response['status'] == 1) {
					if (response['show_notif'] == 1) {
						supportToastr2.info('',response['message_toastr'],options);
					}
				} else {
					//bootbox.classes('bootboxNotification');
					$('#modalAllNotifikasiSistem').modal("hide");
				}
			},
			error: function () {
				console.log("Error load data notifications");
			}
		});
	}

	function createNotification(txt) {
		$('.content-notification').empty().html(txt);
		$('#modalAllNotifikasiSistem').modal("show");
	}

	function downloadNotifikasi(query, header, notif_id)
	{
		//bootbox.hideAll();
		$('#modalAllNotifikasiSistem').modal("hide");
		$.fileDownload('<?= site_url('master/mst_notifikasi/download') ?>', {
			preparingMessageHtml: "Sedang melakukan proses download...",
			failMessageHtml: "Terjadi kesalahan saat download data. Silahkan hubungi Administrator",
			httpMethod: "POST",
			data: {query: query, header: header, notif_id: notif_id}
		});
	}

	function showDetailNotifikasi()
	{
		createNotification(gTmpModalContent);
	}

	$(document).ready(function () {
		//if( params['VAR_NAME'] == null){
			loadDataAllNotification();
			//console.log("oke");
		//}

		setInterval(function (e) {
			var statusModalShow = $('#modalAllNotifikasiSistem').is(':visible');
			if( statusModalShow == false ){
				loadDataAllNotification();
			}else{
				console.log("Modal all notifikasi masih tampil");
			}
		}, 600000); // 600000 -- 10 menit

		$('#modalAllNotifikasiSistem').on("hidden", function(){
			// $('.modal-backdrop').remove();
		});
	});

</script>
