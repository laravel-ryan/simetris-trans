<style>
	#slideContainer {
		min-height: 500px;
	}
	.row {
		width: 100%;
		margin: 0;
	}
	.item {
		padding: 10px 40px;
	}
	.span6 {
		width: 46%;
	}
	.main-table {
		margin: auto;
		width: 100%;
		table-layout: fixed;
	}
	.status-resep-left,
	.status-resep-right {
		width: 100%;
	}
	th {
		text-align: center !important;
		vertical-align: middle !important;
		font-size: 1.13vw;
		color: #FFF;
		background-color: #333;
		white-space: nowrap;
	}
	td {
		font-size: 1.13vw;
		line-height: 1.1em !important;
		font-weight: bold;
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
	}
	td:nth-child(1),
	td:nth-child(4),
	td:nth-child(5) {
		text-align: center;
	}
	.even {
		background-color: #C5E8F8;
	}
	#jamDigital{
		font-family: 'Verdana', serif;
		font-size: 220px;
		text-align: center;
		font-weight: bold;
		position: fixed;
		top: 350px;
		width: 100%;
		opacity: 0.2;
	}
	.halaman{
		padding: 10px 0;
		font-size: 1.13vw;
		font-style: italic;
		font-weight: bold;
	}

	.dme-panel-container {
		display: flex;
		flex-direction: row;
		flex-wrap: wrap;
		width: 99% !important;
		padding: 0 0 0 10px;
	}
	.ews-flex-auto {
		flex: 0 0 350px;
		padding: 0 10px 20px 5px;
	}
	.panel-ews {
		display: block;
		min-height: 75px;
		background: #fff;
		width: 100%;
		box-shadow: 1px 1px 1px rgba(0,0,0,0.1);
		border-radius: 2px;
	}
	.panel-ews-skor {
		border-radius: 2px 0 0 2px;
		display: block;
		float: left;
		height: 120px;
		width: 100px;
		text-align: center;
		font-size: 18px;
		color: #FFFFFF;
		background: rgba(0,0,0,0.2);
	}
	.panel-ews-skor > .inner-skor {
		line-height: 60px;
		height: 60px;
	}
	.panel-ews-skor > .inner-note {
		height: 30px;
		line-height: 30px;
		font-size: .8rem;
	}
	.panel-ews-detail {
		padding: 10px;
		margin-left: 100px;
		height: 100px;
		background-color: #FAFAFA;
	}
	.panel-ews-content-top, .panel-ews-content-bottom {
		display: flex;
		margin-bottom: 5px;
	}
	.panel-ews-vs2 {
		flex: 0 0 auto;
		width: 50%;
		height: 40px;
	}
	.panel-ews-vs3 {
		flex: 0 0 auto;
		width: 33.3333%;
	}
	.vs-title {
		font-size: .6rem;
		line-height: 25px;
	}
	.vs-content {
		font-size: 1.25rem;
	}
	.panel-ews-header {
		font-size: .8rem;
		padding-bottom: 5px;
	}
	.panel-ews-number { font-size: 40px; }
	.panel-ews-blue { background-color: #64B5F6; }
	.panel-ews-red { background-color: #EF5350; }
	.panel-ews-pink { background-color: #F48FB1; }
	.panel-ews-yellow { background-color: #FFE082; }
	.panel-ews-green { background-color: #9CCC65; }

	.bg-ews-blue { background-color: #BBDEFB !important; }
	.bg-ews-red { background-color: #FFCDD2 !important; }
	.bg-ews-pink { background-color: #FCE4EC !important; }
	.bg-ews-yellow { background-color: #FFECB3 !important; }
	.bg-ews-green { background-color: #DCEDC8 !important; }

	.blinker-offtime {
		animation: blinker 3s linear infinite;
		background-color: #FFCDD2;
	}
</style>

<div id="dmeModalAmbilBangsal" class="modal fade bs-example-modal-md" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
	<div class="modal-dialog modal-md" role="document">
		<div class="modal-content">
			<div class="modal-header btn-info">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title" id="myModalLabel">Pilih Bangsal</h4>
			</div>
			<div class="modal-body">
				<form class="form-horizontal" role="form" id="vmb_form">
					<div class="form-group">
						<label class="control-label col-sm-3" for="dmeOpsiRuang">Ruang: </label>
						<div class="input-group col-sm-6">
							<select class="form-control form-select2" name="dmeOpsiRuang" id="dmeOpsiRuang">
								<option value="0">-- Ruang --</option>
								<?php foreach ($opsi_ruang as $row): ?>
									<option value="<?php echo $row->MINS_KODE ?>"><?php echo $row->MINS_NAMA ?></option>
								<?php endforeach ?>
							</select>
						</div>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" id="dmeBtnPilih" class="btn btn-success">Pilih</button>
			</div>
		</div>
	</div>
</div>

<div class="container-fluid" style="margin-top: 20px;">
	<div style="display: flex; padding-right: 50px; padding-left: 30px; margin-bottom: 20px; align-items: center; float: right;">
		<button id="dmeBtnGantiRuang" class="btn btn-large btn-info"><i class="fa fa-edit"></i>&nbsp;Pilih Ruang</button>
	</div>
	<div id="dmeDataMonitoring"></div>
</div>

<div id="templateContainer" class="hide">

</div>

<link href="<?php echo base_url() ?>assets/css/font-awesome-5.10.1.min.css" rel="stylesheet">
<script>
	var selectedRuang = '<?php echo $ruang ?>';
	var selectedNamaRuang = '<?php echo $nama_ruang ?>';
	var ajLoad = '';

	function replaceUrl(ruang) {
		var queryString = window.location.search;
		var urlParams = new URLSearchParams(queryString);
		urlParams.set('ruang', ruang);
		history.replaceState([], "", '<?php echo site_url('main/dashboard/monitoring_ews') ?>?' + urlParams.toString());
		window.location.reload();
	}
	function getEwsPasienBangsal(ruang) {
		if (ruang !== '') {
			if (ajLoad) {
				ajLoad.abort();
			}
			ajLoad = $.ajax({
				url: "<?php echo site_url('main/dashboard/load_ews_pasien_bangsal') ?>",
				type: 'POST',
				data: {kode_ruang: ruang},
				dataType: 'json',
				beforeSend: function () {
					$('#loading').modal('show');
				},
				success: function (response) {
					if(response.status){
						setEwsPasienBangsal(response.data);
					}
				},
				complete: function () {
					$('#loading').modal('hide');
					$('#dmeModalAmbilBangsal').modal('hide');
				}
			});
		}
	}

	function setEwsPasienBangsal(data) {
		if (data.length > 0) {
			var counter = 0;
			var html = '<div class="dme-panel-container">';
			$.each(data, function (idx, val) {
				var kodeWarna = '';
				var skorEws = '';
				var offTime = '';
				var str   = val.NAMA_PASIEN.toUpperCase();
				var stringArray = str.split(/(\s+)/);
				var inisial = '';
				$.each(stringArray, function (index2, value2) {
					if(typeof value2 != 'undefined' && value2){
						if(value2 !== ' '){
							inisial += value2.slice(0, 1);
						}
					}
				});

				if (val.KODE_WARNA !== null) {
					kodeWarna += ' panel-ews-' + val.KODE_WARNA;
				}
				if (val.OFFTIME === '1') {
					offTime += ' blinker-offtime';
				}
				if (val.SKOR_EWS === '999') {
					skorEws = '<i class="fa fa-heartbeat fa-3x" style="vertical-align: middle;"></i>';
				} else if (val.SKOR_EWS === null) {
					skorEws = '<span class="panel-ews-number"></span>';
				} else {
					skorEws = '<span class="panel-ews-number">' + val.SKOR_EWS + '</span>';
				}
				html += '<div class="ews-flex-auto">';
				html += '<div class="panel-ews">';
				html += '<div class="panel-ews-skor' + kodeWarna + '">';
				html += '<div class="inner-note">'+ val.NAMA_KAMAR + '</div>';
				html += '<div class="inner-skor">';
				html += skorEws;
				html += '</div>';
				html += '<div class="inner-note">No Bed: '+ val.NO_BED +'</div>';
				html += '</div>';

				html += '<div class="panel-ews-detail'+ offTime +'">';
				html += '<div class="panel-ews-header">';
				html += '<span class="info-box-text"><b>' + inisial + '-' + val.NORM + '</b></span>';

				if (val.NEXT_PEMANTAUAN !== null) {
					html += '<span class="info-box-text" style="float: right">' + val.NEXT_PEMANTAUAN + '</span>';
				} else {
					html += '<span class="info-box-text" style="float: right"></span>';
				}
				html += '</div>';

				html += '<div class="panel-ews-content-top">';
				/* Tekanan Darah */
				html += '<div class="panel-ews-vs2">';
				html += '<div class="vs-title">Tekanan Darah</div>';
				if (val.SISTOLE !== null && val.DIASTOLE !== null) {
					html += '<div class="vs-content">' + val.SISTOLE + '/' + val.DIASTOLE + '</div>';
				} else {
					html += '<div class="vs-content">-</div>';
				}
				html += '</div>';
				/* End Tekanan Darah */

				/* Tekanan Suhu */
				html += '<div class="panel-ews-vs2">';
				html += '<div class="vs-title">Suhu</div>';
				if (val.SUHU !== null) {
					html += '<div class="vs-content">' + val.SUHU + ' &deg;C</div>';
				} else {
					html += '<div class="vs-content">-</div>';
				}
				html += '</div>';
				/* End Suhu */

				html += '</div>';
				html += '<div class="panel-ews-content-bottom">';
				/* Nadi */
				html += '<div class="panel-ews-vs3">';
				html += '<div class="vs-title">Nadi</div>';
				if (val.NADI !== null) {
					html += '<div class="vs-content">' + val.NADI + '</div>';
				} else {
					html += '<div class="vs-content">-</div>';
				}
				html += '</div>';
				/* End Nadi */

				/* Respirasi */
				html += '<div class="panel-ews-vs3">';
				html += '<div class="vs-title">Respirasi</div>';
				if (val.RESPIRASI !== null) {
					html += '<div class="vs-content">' + val.RESPIRASI + '</div>';
				} else {
					html += '<div class="vs-content">-</div>';
				}
				html += '</div>';
				/* End Respirasi */

				/* SPO2 */
				html += '<div class="panel-ews-vs3">';
				html += '<div class="vs-title">SPO2</div>';
				if (val.SPO2 !== null) {
					html += '<div class="vs-content">' + val.SPO2 + '</div>';
				} else {
					html += '<div class="vs-content">-</div>';
				}
				html += '</div>';
				/* End SPO2 */
				html += '</div>';

				html += '</div>';

				html += '</div>';
				html += '</div>';
			});

			html += '</div>';

			$('#dmeDataMonitoring').html(html);
		}
	}

	$(document).ready(function () {
		if (selectedRuang === '') {
			$('#dmeModalAmbilBangsal').modal('show');
		} else {
			getEwsPasienBangsal(selectedRuang);
		}

		$(document).on('shown', '#dmeModalAmbilBangsal', function () {
			$('#dmeOpsiRuang').select2({});
		});

		$(document).on('click', '#dmeBtnGantiRuang', function (event) {
			$('#dmeModalAmbilBangsal').modal('show');

			event.preventDefault();
		});

		$(document).on('click', '#dmeBtnPilih', function (event) {
			selectedRuang = $('#dmeOpsiRuang').val();
			selectedNamaRuang = $('#dmeOpsiRuang :selected').text();

			if (selectedRuang !== '') {
				replaceUrl(selectedRuang);
			}

			event.preventDefault();
		});

	});
</script>