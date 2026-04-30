<div id="mdlCariStokKantong" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="mdlCariStokKantongLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlCariStokKantongLabel">Cari berdasarkan..</h3>
    </div>
    <div class="modal-body">
        <form id="frmCariStokKantong" method="POST" action="#" class="form-inline">
            <div class="inputContainer">
                <input type="checkbox" id="cbCariBarcodeKantongDarah" name="cbCariBarcodeKantongDarah">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputCariBarcodeKantongDarah"><i>Barcode</i> Kantong Darah</label>
                    </span>
                    <input id="inputCariBarcodeKantongDarah" type="text" name="barcodeKantongDarah">
                </div>
            </div>
            <div class="inputContainer">
                <input type="checkbox" id="cbCariNoKantongDarah" name="cbCariNoKantongDarah">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputCariNoKantongDarah">No. Kantong Darah</label>
                    </span>
                    <input id="inputCariNoKantongDarah" type="text" name="noKantongDarah">
                </div>
            </div>
            <div class="inputContainer">
                <input type="checkbox" id="cbCariGolDarah" name="cbCariGolDarah">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="selectCariGolDarah">Golongan Darah</label>
                    </span>
					<?php showDropdownGolongandarah('name="golDarah" id="selectCariGolDarah" required'); ?>
                </div>
            </div>
            <div class="inputContainer">
                <input type="checkbox" id="cbCariTanggalTerima" name="cbCariTanggalTerima">
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="inputTanggalAwal">Berdasarkan Tgl. Terima</label>
					</span>
					<div id="dateTanggalAwal" class="input-append date">
						<input type="text" id="inputTanggalAwal" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAwal" data-placement="bottom">
						<span class="add-on">
							<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
						</span>
					</div>
					<span class="add-on left-col" style="width: 16px;">
						<label for="inputTanggalAkhir">s/d</label>
					</span>
					<div id="dateTanggalAkhir" class="input-append date">
						<input type="text" id="inputTanggalAkhir" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAkhir" data-placement="bottom">
						<span class="add-on">
							<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
						</span>
					</div>
				</div>
            </div>
            <div class="inputContainer">
                <input type="checkbox" id="cbCariKomponenDarah" name="cbCariKomponenDarah">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="selectCariKomponenDarah">Komponen Darah</label>
                    </span>
                    <select id="selectCariKomponenDarah" name="komponenDarah"></select>
                </div>
            </div>
            <div class="inputContainer">
                <input type="checkbox" id="cbStatusLokasi" name="cbStatusLokasi">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="selectCariStatusLokasi">Status Lokasi</label>
                    </span>
                    <select id="selectStatusLokasi" name="selectStatusLokasi">
                    	<option value="">...</option>
                    	<option value="3">Penyimpanan</option>
                    	<option value="4">Crossmatch</option>
                    </select>
                </div>
            </div>
        </form>
    </div>
    <div class="modal-footer">
        <div id="containerBtnAksiCariStokKantong">
            <button id="btnBatalCariStokKantong" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
			<div class="btn-group">
				<button id="resetFrmCariStokKantong" type="button" class="btn btn-warning"><i class="fa fa-lg fa-undo"></i> <i>Reset</i></button>
				<button id="btnSubmitCari" type="button" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Cari</button>
			</div>
        </div>
    </div>
</div> <!--END OF MODAL-->

<script type="text/javascript">

	$(document).ready(function () {

		/*$(document).on('shown', '#mdlCariStokKantong', function () {
			$('#cbCariBarcodeKantongDarah').prop('checked', true);
			$('#inputCariBarcodeKantongDarah').focus();
			$('.date-masked', '#mdlCariStokKantong').val(getServerDate());

		});*/

		$(document).on('hidden', '#mdlCariStokKantong', function () {
			//clearFields('frmCariStokKantong');
		});

		$('#frmCariStokKantong').find('input, select, textarea').each(function () {
			var $this = $(this);

			if ($this.is('[type="checkbox"]')) {
				$this.on('change', function () {
					if ($this.is(':checked')) {
						$this.next().find('input').focus();
					} else {
						$this.next().find('input, select').not('.date-masked').val('');
					}
				});
			} else {
				$this.on('focus', function () {
					$this.closest('div.inputContainer').find('[type="checkbox"]').prop('checked', true);
				});

				$this.on('keydown', function (e) {
					if (e.keyCode == 13) {
						$('#btnSubmitCari').click();
					}
				});
			}
		});
		
		$(document).on('click', '#resetFrmCariStokKantong', function() {
			clearFields('frmCariStokKantong');
			$('.date-masked', '#mdlCariStokKantong').val(getServerDate());
			$('#cbCariBarcodeKantongDarah').prop('checked', true);
			$('#inputCariBarcodeKantongDarah').focus();
		});
		
		$('#dateTanggalAwal, #dateTanggalAkhir').on('changeDate', function() {
			$('#cbCariTanggalTerima').prop('checked', true);
		});

		var jenisDarahOptions = jsonToOptions(<?php jsonJenisDarah(TRUE); ?>);
		$('#selectCariKomponenDarah').html(jenisDarahOptions);

	}); // end of document ready
</script>