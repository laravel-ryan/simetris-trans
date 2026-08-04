<style type="text/css">
	#tablePencarianDistribusi tr td {
		cursor: pointer !important;
	}
</style>
<div id="modalPencarianDistribusi" class="modal hide fade modal-medium-width modal-center" tabindex="-1" role="dialog" aria-labelledby="modalPencarianDistribusiLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
		<h3 id="modalPencarianDistribusiLabel"><span id="judulWo">Pencarian Data Distribusi</span></h3>
	</div>
	<div class="modal-body">
		<div class="row-fluid">
			<div class="well">
				<form id="frmPencarianDistribusi" method="POST" action="#" class="form-inline">
					<div class="span6">
						<div class="inputContainer">
							<input type="checkbox" id="cbCariTglDist" name="cbCariTglDist" checked>
							<div class="input-prepend">
								<span class="add-on left-col col-small">
									<label for="inputCariTglDistAwal">Tgl Distribusi</label>
								</span>
								<div id="dateTglDistAwal" class="input-append date">
									<input type="text" id="inputCariTglDistAwal" class="input-date date-masked" value="<?php echo date('d-m-Y'); ?>" 
										   data-format="dd-mm-yyyy" type="text" name="inputCariTglDistAwal">
									<span class="add-on" id="pickTglDistAwal">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
								<div class="add-on">s/d</div>
								<div id="dateTglDistAkhir" class="input-append date">
									<input type="text" id="inputCariTglDistAkhir" class="input-date date-masked" value="<?php echo date('d-m-Y'); ?>" 
										   data-format="dd-mm-yyyy" type="text" name="inputCariTglDistAkhir">
									<span class="add-on" id="pickTglDistAkhir">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</div>
						</div>
						<div class="inputContainer">
							<input type="checkbox" id="cbCariTglRegDist" name="cbCariTglRegDist">
							<div class="input-prepend">
								<span class="add-on left-col col-small">
									<label for="inputCariTglRegAwalDistribusi">Tgl Registrasi</label>
								</span>
								<div id="dateTglRegAwal" class="input-append date">
									<input type="text" id="inputCariTglRegAwalDistribusi" class="input-date date-masked" value="" 
										   data-format="dd-mm-yyyy" type="text" name="inputCariTglRegAwalDistribusi">
									<span class="add-on" id="pickTglRegAwal">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
								<div class="add-on">s/d</div>
								<div id="dateTglRegAkhir" class="input-append date">
									<input type="text" id="inputCariTglRegAkhirDistribusi" class="input-date date-masked" value="" 
										   data-format="dd-mm-yyyy" type="text" name="inputCariTglRegAkhirDistribusi">
									<span class="add-on" id="pickTglRegAkhir">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</div>
						</div>
						
						<div class="inputContainer">
							<input type="checkbox" id="cbCariNoWo" name="cbCariNoWo">  
							<div class="input-prepend">
								<span class="add-on left-col col-small">
									<label for="inputCariNoWoDistribusi">No. WO</label>
								</span>
								<input id="inputCariNoWoDistribusi" type="text" name="inputCariNoWoDistribusi">
							</div>
						</div>
						<div class="inputContainer">
							<input type="checkbox" id="cbCariNoRm" name="cbCariNoRm">  
							<div class="input-prepend">
								<span class="add-on left-col col-small">
									<label for="inputCariNoRmDistribusi">No. RM</label>
								</span>
								<input id="inputCariNoRmDistribusi" type="text" name="inputCariNoRmDistribusi" class="noRm">
							</div>
						</div>
						<div class="inputContainer">
							<input type="checkbox" id="cbCariNoReg" name="cbCariNoReg">
							<div class="input-prepend">
								<span class="add-on left-col col-small">
									<label for="inputCariNoRegDistribusi">No. Registrasi</label>
								</span>
								<input id="inputCariNoRegDistribusi" type="text" name="inputCariNoRegDistribusi">
							</div>
						</div>
						<div class="inputContainer">
							<input type="checkbox" id="cbCariNama" name="cbCariNama">
							<div class="input-prepend">
								<span class="add-on left-col col-small">
									<label for="inputCariNamaDistribusi">Nama Pasien</label>
								</span>
								<input id="inputCariNamaDistribusi" type="text" name="inputCariNamaDistribusi">
							</div>
						</div>
					</div>
					<div class="span6">
						<div class="inputContainer">
							<input type="checkbox" id="cbCariPelayanan" name="cbCariPelayanan">
							<div class="input-prepend">
								<span class="add-on left-col col-small">
									<label for="inputCariPelayananDistribusi">Pelayanan</label>
								</span>
								<select id="inputCariPelayananDistribusi" name="inputCariPelayananDistribusi">
									<?php echo showDropdownJenisPelayananVersiOption("02", array("04","05","06")); ?>
								</select>
							</div>
						</div>
						<div class="inputContainer">
							<input type="checkbox" id="cbCariInstalasi" name="cbCariInstalasi">  
							<div class="input-prepend">
								<span class="add-on left-col col-small">
									<label for="inputCariInstalasiDistribusi">Instalasi</label>
								</span>
								<select id="inputCariInstalasiDistribusi" name="inputCariInstalasiDistribusi">
									<option value="">...</option>
								</select>
							</div>
						</div>
						<div class="inputContainer">
							<input type="checkbox" id="cbCariPoli" name="cbCariPoli">  
							<div class="input-prepend">
								<span class="add-on left-col col-small">
									<label for="inputCariPoliDistribusi">Ruang / Poli</label>
								</span>
								<select id="inputCariPoliDistribusi" name="inputCariPoliDistribusi">
									<option value="">...</option>
								</select>
							</div>
						</div>
						<div class="inputContainer">
							<input type="checkbox" id="cbCariKamar" name="cbCariKamar">  
							<div class="input-prepend">
								<span class="add-on left-col col-small">
									<label for="inputCariKamarDistribusi">Kamar</label>
								</span>
								<select id="inputCariKamarDistribusi" name="inputCariKamarDistribusi">
									<option value="">...</option>
								</select>
							</div>
						</div>
						<div class="inputContainer">
							<input type="checkbox" id="cbCariNoBarcode" name="cbCariNoBarcode">
							<div class="input-prepend">
								<span class="add-on left-col col-small">
									<label for="inputCariNoBarcodeDistribusi">No. Barcode</label>
								</span>
								<input id="inputCariNoBarcodeDistribusi" type="text" name="inputCariNoBarcodeDistribusi">
							</div>
						</div>
					</div>
					<div style="clear:both;"></div>
				</form>
			</div>
		</div>

		<div class="row-fluid">
			<div class="well">
				<div class="row-fluid wrapper-judul">
	                    <div class="span6">
	                        <h4 class="judul">HASIL PENCARIAN</h4>
	                    </div>
	                    <div class="span6">
	                        <div class="btn-group right" style="margin-top: 6px; ">
	                            <button id="btnSubmitPencarianDistribusi" type="button" class="btn btn-success"><i class="fa fa-search"></i> Cari</button>
	                        </div>
	                    </div>
	                </div>
				<table width="100%" id="tablePencarianDistribusi" data-pagination="true">
					<thead>
						<tr>
							<th data-field="no_distribusi">NO DISTRIBUSI</th>
							<th data-field="tgl_distribusi">TGL DISTRIBUSI</th>
							<th data-field="norm">NO RM</th>
							<th data-field="noreg">NO REGISTRASI</th>
							<th data-field="nama">NAMA PASIEN</th>
							<!-- <th data-field="ruang">RUANG</th>
							<th data-field="kamar">KAMAR</th>
							<th data-field="kelas">KELAS</th> -->
						</tr>
					</thead>
				</table>
			</div>
		</div>
	</div>
	<div class="modal-footer">
		<div id="containerBtnAksiPencarianDistribusi">
			<button id="btnBatalPencarianDistribusi" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
		</div>
	</div>
</div>

<script type="text/javascript">
var btnFind = $('.show-modal-search-distribusi');
var $tablePencarianDistribusi = $('#tablePencarianDistribusi');

var SearchDistribusi = function(){

	this.urlSearchDistribusi			= '<?php echo site_url('uptd/trans_distribusi/loadDataDistribusi'); ?>';
	this.urlGetDataPelayanan			= '<?php echo site_url('uptd/trans_distribusi/getPoliklinikByParent') ?>';
	this.urlGetDataSubPelayanan			= '<?php echo site_url('uptd/trans_distribusi/getPoliklinikByParent') ?>';
	this.urlGetDataPoliklinik 			= '<?php echo site_url('uptd/trans_distribusi/getKamarByRuang') ?>';
	this.urlGetDataHasilDistribusi		= '<?php echo site_url('uptd/trans_distribusi/getHasilDistribusi') ?>';
	this.urlGetHistoryDistribusi		= '<?php echo site_url('uptd/trans_distribusi/loadDataHistoryDistribusi') ?>';

	this.formCariDistribusi				= $('#frmPencarianDistribusi');
	this.checkboxCariTglDistribusi 		= $('#cbCariTglDist');
	this.checkboxCariTglRegDistribusi 	= $('#cbCariTglRegDist');
	this.checkboxCariNoRm 				= $('#cbCariNoRm');
	this.checkboxCariNoReg 				= $('#cbCariNoReg');
	this.checkboxCariNama 				= $('#cbCariNama');
	this.checkboxCariPelayanan 			= $('#cbCariPelayanan');
	this.checkboxCariInstilasi 			= $('#cbCariInstalasi');
	this.checkboxCariPoli 				= $('#cbCariPoli');
	this.checkboxCariKamar 				= $('#cbCariKamar');

	this.inputCariTglDistAwal 			= $('#inputCariTglDistAwal');
	this.inputCariTglDistAkhir 			= $('#inputCariTglDistAkhir');
	this.inputCariTglRegAwalDistribusi	= $('#inputCariTglRegAwalDistribusi');
	this.inputCariTglRegAkhirDistribusi	= $('#inputCariTglRegAkhirDistribusi');
	this.inputCariNoRmDistribusi		= $('#inputCariNoRmDistribusi');
	this.inputCariNoRegDistribusi		= $('#inputCariNoRegDistribusi');
	this.inputCariNamaDistribusi		= $('#inputCariNamaDistribusi');
	this.inputCariPelayananDistribusi	= $('#inputCariPelayananDistribusi');
	this.inputCariInstalasiDistribusi	= $('#inputCariInstalasiDistribusi');
	this.inputCariPoliDistribusi		= $('#inputCariPoliDistribusi');
	this.inputCariKamarDistribusi		= $('#inputCariKamarDistribusi');

	this.tablePencarianDistribusi		= $('#tablePencarianDistribusi');
	this.buttonShowModalSearch			= $('.show-modal-search-distribusi');
	this.modalPencarianDistribusi 		= $('#modalPencarianDistribusi');
	this.btnSubmitPencarianDistribusi	= $('#btnSubmitPencarianDistribusi');
	this.tableGrid;

	this.btnReloadHasil					= $('#btnReloadHasil');
	this.inputStatusWNA					= $('#inputStatusWNA');
	this.inputKodeKelas					= $('#inputKodeKelas');
	this.inputTglReg					= $('#inputTglReg');
	this.inputNoWo						= $('#inputNoWo');
	this.noWo							= $('#noWo');
	this.inputTransRuangRawatId			= $('#inputTransRuangRawatId');
	this.inputNoPermintaan				= $('#inputNoPermintaan');
	this.inputTglPermintaan				= $('#inputTglPermintaan');
	this.inputJamPermintaan				= $('#inputJamPermintaan');
	this.inputNoRm						= $('#inputNoRm');
	this.inputNamaPasien				= $('#inputNamaPasien');
	this.inputTglLahir					= $('#inputTglLahir');
	this.inputNoRegistrasi				= $('#inputNoRegistrasi');
	this.inputUmur						= $('#inputUmur');
	this.inputAlamat					= $('#inputAlamat');
	this.inputNoDistribusi				= $('#inputNoDistribusi');
	this.inputGolDarah					= $('#inputGolDarah');
	this.inputRhesus					= $('#inputRhesus');
	this.inputRuang						= $('#inputRuang');
	this.inputDokter					= $('#inputDokter');
	this.inputNamaPengambil				= $('#inputNamaPengambil');
	this.currentAction					= $('#currentAction');

	var $this = this;

	this.initGrid = function(){
		this.tableGrid = this.tablePencarianDistribusi.bootstrapTable({
			url: this.urlSearchDistribusi,
	        contentType:'application/x-www-form-urlencoded',
	        method:"post",
	        queryParams: function (p) {
	        	var formData = $this.formCariDistribusi.serializeObject();
	        	formData.statusDistribusi = '1';
			    return formData;
			},
			onClickRow:function(row,$element){
				clearFields('frmPencarianDistribusi');
				$this.btnReloadHasil.prop('disabled',true);
				$this.setInformasiDataPasien(row);
				$this.modalPencarianDistribusi.modal("hide");
				$this.setDataHasilDistribusi(row);
				_transDistribusi.hiddenLoadFrom.val(row.putfrom);
				_transDistribusi.hiddenCurrentStatus.val(row.status_wo);
				_transDistribusi.hiddenIdWo.val(row.id_wo);
				_transDistribusi.hiddenNomorWo.val(row.nomor_wo);
				_transDistribusi.hiddenStatusWna.val(row.is_wna);
				_transDistribusi.hiddenIdKelasRawat.val(row.kode_kelas);
				_transDistribusi.hiddenIdRuangRawat.val(row.trrwt_id);
				_transDistribusi.hiddenIdKunjungan.val(row.tkpas_id);
				_transDistribusi.hiddenTglRegistrasi.val(row.tgl_reg);

				_transDistribusi.inputNoRegTujuan.val(row.noreg);
				_transDistribusi.inputRuanganPoliTujuan.val(row.ruang);
				_transDistribusi.inputTglRegistrasiTujuan.val(row.tgl_reg);
				_transDistribusi.inputTkpasIdTujuan.val(row.tkpas_id);

				if(row.status_wo == 'batal'){
					_transDistribusi.btnUbahDistribusi.prop('disabled',true);
					_transDistribusi.btnCetakPdfDistribusi.prop('disabled',true);
				}else{
					_transDistribusi.btnUbahDistribusi.prop('disabled',false);
					_transDistribusi.btnCetakPdfDistribusi.prop('disabled',false);
				}
			}
		});
	};

	this.setInformasiDataPasien = function(data){
		this.inputStatusWNA			.val( data.is_wna );
		this.inputKodeKelas			.val( data.kode_kelas );
		this.inputTglReg 			.val( data.tgl_reg );
		this.inputNoWo				.val( data.nomor_wo );
		this.noWo 					.val( data.nomor_wo );
		this.inputTransRuangRawatId	.val( data.trrwt_id );
		this.inputNoPermintaan		.val( data.no_permintaan );
		this.inputTglPermintaan		.val( data.tgl_wo );
		this.inputJamPermintaan		.val( data.jam_wo );
		this.inputNoRm 				.val( data.norm );
		this.inputNamaPasien		.val( data.nama );
		this.inputTglLahir			.val( data.tgl_lahir );
		this.inputNoRegistrasi		.val( data.noreg );
		this.inputUmur				.val( data.umur );
		this.inputAlamat			.val( data.alamat );
		this.inputNoDistribusi		.val( data.no_distribusi );
		this.inputGolDarah			.val( data.goldar );
		this.inputRhesus			.val( data.rhesus );
		this.inputRuang				.val( data.ruang_kode );
		this.inputDokter			.val( data.dokter );
		this.inputNamaPengambil		.val( data.pengambil );
		this.currentAction			.val('2');
	};

	this.setDataHasilDistribusi = function(data){
		this.loadDataLabuDarah(data.nomor_wo,data.id_distribusi);
		_transDistribusi.loadInformasiDistribusi(data.nomor_wo,data.id_distribusi, true);
		_transDistribusi.loadInformasiKomponenDarahTerpenuhi();
		//_transDistribusi.setDisableFormReaksi();
		//_transDistribusi.setDisableFormBatal();
	};

	this.reloadGrid = function(){
		this.tableGrid.bootstrapTable('refreshOptions', {
            onLoadSuccess:function(response, status, jxhr){
                if (response.data.length == 0){
                    toastr.warning(response.msg);
                }
            },
		});
	};

	this.loadDataLabuDarah = function( noWo,idDistribusi ){
		$.ajax({
			url: $this.urlGetHistoryDistribusi,
			type: 'post',
			dataType: 'json',
			data: {
				no_wo: noWo,
				id_distribusi:idDistribusi
			},
			beforeSend: function(){
				_transDistribusi.showLoading('show');
				_transDistribusi.tbodyTableLabuDarah.empty();
			},
			success: function(response) {
				_transDistribusi.setHtmlDataLabu(response);
				_transDistribusi.showLoading('hide');
				$('#btnCetakDotMatrix').prop("disabled", false);
			},
			error:function(){
				_transDistribusi.showLoading('hide');
			}
		});
	};

	this.getDataPelayanan = function(id){
		$.ajax({
			url: $this.urlGetDataPelayanan,
			type: 'post',
			data: {key: id},
			success: function(html) {
				$this.inputCariInstalasiDistribusi.empty();
				$this.inputCariInstalasiDistribusi.append(html);
				$this.inputCariPoliDistribusi.empty();
				$this.inputCariKamarDistribusi.empty();
			}
		});
	};

	this.getDataInstalasi = function(id){
		$.ajax({
			url: $this.urlGetDataSubPelayanan,
			type: 'post',
			data: {key: id},
			success: function(html) {
				$this.inputCariPoliDistribusi.empty();
				$this.inputCariPoliDistribusi.append(html);
				$this.inputCariKamarDistribusi.empty();
			}
		});
	};

	this.getDataPoliklinik = function(id){
		$.ajax({
			url: $this.urlGetDataPoliklinik,
			type: 'post',
			data: {key: id},
			success: function(html) {
				$this.inputCariKamarDistribusi.empty();
				$this.inputCariKamarDistribusi.append(html);
			}
		});
	};
};

var _searchDistribusi = new SearchDistribusi();
$(document).ready(function(){
	_searchDistribusi.initGrid();
	$("div").find( _searchDistribusi.buttonShowModalSearch ).click(function(){
		_searchDistribusi.modalPencarianDistribusi.modal('show');
	});
});

$(document).on('shown', _searchDistribusi.modalPencarianDistribusi , function () {
	clearFields('frmPencarianDistribusi');
	$( _searchDistribusi.checkboxCariTglDistribusi ).prop('checked', true);
	$( _searchDistribusi.inputCariTglDistAwal ).val(getServerDate());
	$( _searchDistribusi.inputCariTglDistAkhir ).val(getServerDate());
	$( _searchDistribusi.inputCariTglDistAwal ).focus();
	_searchDistribusi.tablePencarianDistribusi.bootstrapTable('removeAll');
});

$(document).on('hidden', _searchDistribusi.modalPencarianDistribusi, function () {
	clearFields('frmPencarianDistribusi');
	$( _searchDistribusi.checkboxCariTglDistribusi ).prop('checked', true);
	$( _searchDistribusi.inputCariTglDistAwal ).val(getServerDate());
	$( _searchDistribusi.inputCariTglDistAkhir ).val(getServerDate());
});

$(document).on('change','#inputCariPelayananDistribusi', function() {
	var kdPelayanan = $(this).val();
	_searchDistribusi.getDataPelayanan( kdPelayanan );
});

$(document).on('change', '#inputCariInstalasiDistribusi', function() {
	var kdSubPelayanan = $(this).val();
	_searchDistribusi.getDataInstalasi( kdSubPelayanan );
});

$(document).on('change', '#inputCariPoliDistribusi', function() {
	var kdPoli = $(this).val();
	_searchDistribusi.getDataPoliklinik( kdPoli );
});

$('#frmPencarianDistribusi').find('input, select, textarea').each(function () {
	var $this = $(this);

	if ($this.is('[type="checkbox"]')) {
		$this.on('change', function () {
			if ($this.is(':checked')) {
				$this.next().find('input').focus();
			} else {
				$this.next().find('input').val('');
			}
		});
	} else {
		$this.on('focus', function () {
			$this.closest('div.inputContainer').find('[type="checkbox"]').prop('checked', true);
		});

		$this.on('keydown', function (e) {
			if (e.keyCode == 13) {
				$('#btnSubmitPencarianDistribusi').click();
			}
		});
	}
});

_searchDistribusi.btnSubmitPencarianDistribusi.on("click", function(){
	_searchDistribusi.reloadGrid();
});

$(document).on('click', '#cbCariTglRegDist', function () {
	if ($(this).prop("checked") === false) {
		_searchDistribusi.inputCariTglRegAwalDistribusi.val('');
		_searchDistribusi.inputCariTglRegAkhirDistribusi.val('');
	}
});

$(document).on('click', '#cbCariTglDist', function () {
	if ($(this).prop("checked") === false) {
		_searchDistribusi.inputCariTglDistAwal.val('');
		_searchDistribusi.inputCariTglDistAkhir.val('');
	}
});

$(document).on('click', '#cbCariNoRmDistribusi', function () {
	if ($(this).prop("checked") === false) {
		inputCariNoRmDistribusi.val('');
	}
});

$(document).on('click', '#cbCariNoRegDistribusi', function () {
	if ($(this).prop("checked") === false) {
		_searchDistribusi.inputCariNoRegDistribusi.val('');
	}
});

$(document).on('click', '#cbCariNamaDistribusi', function () {
	if ($(this).prop("checked") === false) {
		_searchDistribusi.inputCariNamaDistribusi.val('');
	}
});

$(document).on('click', '#cbCariPelayananDistribusi', function () {
	if ($(this).prop("checked") === false) {
		_searchDistribusi.inputCariPelayananDistribusi.val($('#inputCariPelayananDistribusi option:first').val());
	}
});

$(document).on('click', '#cbCariInstalasiDistribusi', function () {
	if ($(this).prop("checked") === false) {
		_searchDistribusi.inputCariInstalasiDistribusi.val($('#inputCariInstalasiDistribusi option:first').val());
	}
});

$(document).on('click', '#cbCariPoliDistribusi', function () {
	if ($(this).prop("checked") === false) {
		_searchDistribusi.inputCariPoliDistribusi.val($('#inputCariPoliDistribusi option:first').val());
	}
});

$(document).on('blur', '.noRm', function () {
	$(this).val(setRmSeparator(rmFormater($(this).val().split('.').join(''))));
});



</script>

