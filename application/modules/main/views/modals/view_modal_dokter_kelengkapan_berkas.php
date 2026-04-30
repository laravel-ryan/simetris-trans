<style type="text/css">
#modalDokterNotifKelengkapanBerkas { min-width: fit-content; margin-left: auto; margin-right: auto; left: 0; right: 0; }
#modalDokterNotifKelengkapanBerkas .modal-dialog { width: 800px !important }
#mdbnkTabel a { color: blue; text-decoration: underline; }
#mdbnkTabel tr td:first-child { white-space: nowrap; }
</style>
<div id="modalDokterNotifKelengkapanBerkas" class="modal hide fade modalCustom"  data-backdrop="static" data-keyboard="false">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				<h3>Notifikasi Kelengkapan Berkas EMR</h3>
			</div>
			<div class="modal-body">
				<div class="row-fluid">
					<h4 id="mdbnkHeader"></h4>
					<table id="mdbnkTabel" class="table table-bordered table-stripped">
						<thead>
							<tr>
								<th>Tgl Registrasi</th>
								<th>No RM</th>
								<th>Nama Pasien</th>
								<th>Mohon Dilengkapi</th>
							</tr>
						</thead>
						<tbody>
						</tbody>
					</table>
					<h4 id="mdbnkHeaderRekap">JUMLAH BERKAS BELUM LENGKAP</h4>
					<div id="mdbnkContentRekap" style="min-height: 20px;"></div>
				</div>
			</div>
			<div class="modal-footer">
				<button class="btn btn-default btn-large" data-dismiss="modal">Tutup</button>
			</div>
		</div>
	</div>
</div>
<script>
function getDataDNKB(thn_bln_reg, rekap) {
	if (rekap) {
		gShowLoading({id: 'mdbnkContentRekap'})
	} else {
		gShowLoading({id: 'modalDokterNotifKelengkapanBerkas'})
	}
	$.ajax({
		url: "<?php echo site_url('/emr/ajax/get_berkas_belum_lengkap') ?>",
		type: 'POST',
		dataType: 'json',
		data: {
			thn_bln: thn_bln_reg, // YYYY_MM
			rekap: rekap
		},
	})
	.done(function(res) {
		var table = '';
		if (res.status == 1) {
			if (rekap) {
				buttons = ''
				$.each(res.data, function(index, val) {
					buttons += `<button type="button" class="btn btn-info mdbnk-btn-rekap" style="margin: 0 5px 5px 0" data-thnbln="${val.thn_bln}">`;
					buttons += `${val.string_bln} (${val.jml_reg})`;
					buttons += '</button>';
				});
				$('#mdbnkContentRekap').html(buttons);
			} else {
				$('#mdbnkHeader').text('DATA BERKAS BELUM LENGKAP BULAN '+res.string_bulan)
				$.each(res.data, function(index, val) {
					table += '<tr>';
					table += `<td>${val.tgl_reg}</td>`;
					table += `<td>${val.no_rm}</td>`;
					table += `<td><a href="<?php echo site_url('/emr/form') ?>?noreg=${val.no_reg}" target="_self">${val.nama_pasien}</a></td>`;
					table += `<td>${val.keterangan}</td>`;
					table += '</tr>';
				});
				$('#mdbnkTabel tbody').html(table);
			}
		};
		if (thn_bln_reg === 0) {
			getDataDNKB(null, 1)
		}
	})
	.fail(function() {
		console.log("error get notif kelengkapan berkas untuk dokter");
	})
	.always(function() {
		if (rekap) {
			gHideLoading({id: 'mdbnkContentRekap'})
		} else {
			gHideLoading({id: 'modalDokterNotifKelengkapanBerkas'})
		}
	});
}

$(document).ready(function() {
	$('#modalDokterNotifKelengkapanBerkas').on('shown', function(event) {
		getDataDNKB(0, 0)
	});
	<?php if ($this->session->userdata('afterlogin') == 1) : ?>
	<?php $this->session->set_userdata('afterlogin', 0); ?>
	$('#modalDokterNotifKelengkapanBerkas').modal('show')
	<?php endif ?>

	$(document).on('click', '.mdbnk-btn-rekap', function(event) {
		event.preventDefault();
		$('.mdbnk-btn-rekap').removeClass('active')
		$(this).addClass('active')
		thn_bln_reg = $(this).data('thnbln')
		getDataDNKB(thn_bln_reg, 0)
	});
});

</script>