<table class="table table-bordered" id="tblInfoWorkOrder"></table>

<script type="text/javascript">
	var $tblInfoWorkOrder = null;
	var tblInfoWorkOrderOptions = (function () {

		return {
			formId: 'frmInfoDataPasien'
		};
	}());

	$(document).ready(function () {
		window.$tblInfoWorkOrder = $('#tblInfoWorkOrder').DataTable({
			scrollY: "70px",
			scrollX: true,
			autoWidth: false,
			//scrollCollapse: true,
			paging: false,
			ordering: false,
			dom: 't',
			ajax: {
				url: '<?php echo site_url('uptd/trans_uji_serasi/loadInfoJmlKomponenDarahTerpenuhi'); ?>',
				type: 'post',
				data: function () {
					return $('#' + tblInfoWorkOrderOptions.formId).serializeObject();
				}
			},
			columns: [
				{data: null, name: "no", title: 'No.', className: '', width: "23px"},
				{data: "jenisDarahNama", name: "jenisDarahNama", title: 'Komponen Darah', className: ''},
				{data: "jumlahPermintaan", name: "jumlahPermintaan", title: 'Jumlah Permintaan', className: '', width: "40px"},
				{data: "jumlahTerpenuhi", name: "jumlahTerpenuhi", title: 'Jumlah Terpenuhi', className: '', width: "40px"}
			],
			rowCallback: function (row, data, index) {
				var no = index + 1;
				$(row).find('td:eq(0)').html(no);
			}
		});
	});
</script>