<div id="modalPencarianKunjungan" class="modal hide fade modal-medium-width modal-center" tabindex="-1" role="dialog" aria-labelledby="modalPencarianDistribusiLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
		<h3><span id="judulCariKunjungan">Pencarian Data Kunjungan Pasien</span></h3>
	</div>
	<div class="modal-body">
		<div class="row-fluid">
			<div class="well">
				<form id="formSearchDataKunjungan" method="POST" action="#" class="form-inline">
					<div class="span6">
						<div class="inputContainer">
							<div class="input-prepend">
		                        <span class="add-on left-col col-small">
		                            <label for="inputSearchTglRegAwal">Tgl Registrasi</label>
		                        </span>
		                        <div id="dateInputTglRegAwal" class="input-append date-kunjungan">
		                            <input type="text" id="inputSearchTglRegAwal" class="input-date date-masked" value="<?php echo date('d-m-Y'); ?>" data-format="dd-mm-yyyy" type="text" name="inputSearchTglRegAwal" readonly>
		                            <span class="add-on" id="pickTglRegAwal">
		                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
		                            </span>
		                        </div>
		                        <div class="add-on">s/d</div>
		                        <div id="dateInputTglRegAkhir" class="input-append date-kunjungan">
		                            <input type="text" id="inputSearchTglRegAkhir" class="input-date date-masked" value="<?php echo date('d-m-Y'); ?>" data-format="dd-mm-yyyy" type="text" name="inputSearchTglRegAkhir" readonly>
		                            <span class="add-on" id="pickTglRegAkhir">
		                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
		                            </span>
		                        </div>
		                    </div>
		                </div>

		                <div class="inputContainer">
		                    <div class="input-prepend">
		                        <span class="add-on left-col col-small">
		                            <label for="inputSearchNoReg">Norm</label>
		                        </span>
		                        <input id="inputSearchNorm" type="text" name="inputSearchNorm" readonly>
		                    </div>
		                </div>

		                <div class="inputContainer">
		                    <div class="input-prepend">
		                        <span class="add-on left-col col-small">
		                            <label for="inputSearchNoReg">No. Registrasi</label>
		                        </span>
		                        <input id="inputSearchNoReg" type="text" name="inputSearchNoReg">
		                    </div>
		                </div>
	               </div>
	               <div class="span6">
	               		<div class="inputContainer">
	                        <div class="input-prepend">
	                            <span class="add-on left-col col-small">
	                                <label for="inputSearchPelayanan">Pelayanan</label>
	                            </span>
	                            <select id="inputSearchPelayanan" name="inputSearchPelayanan">
	                                <?php echo showDropdownJenisPelayananVersiOption("02", array("04","05","06")); ?>
	                            </select>
	                        </div>
	                    </div>
	                    <div class="inputContainer"> 
	                        <div class="input-prepend">
	                            <span class="add-on left-col col-small">
	                                <label for="inputSearchInstalasi">Instalasi</label>
	                            </span>
	                            <select id="inputSearchInstalasi" name="inputSearchInstalasi">
	                                <option value="">...</option>
	                            </select>
	                        </div>
	                    </div>
	                    <div class="inputContainer"> 
	                        <div class="input-prepend">
	                            <span class="add-on left-col col-small">
	                                <label for="inputSearchPoli">Ruang / Poli</label>
	                            </span>
	                            <select id="inputSearchPoli" name="inputSearchPoli">
	                                <option value="">...</option>
	                            </select>
	                        </div>
	                    </div>
	               </div>
				</form>
				<div style="clear:both;"></div>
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
	                            <button id="btnSubmitPencarianDataKunjungan" type="button" class="btn btn-success"><i class="fa fa-search"></i> Cari</button>
	                        </div>
	                    </div>
	                </div>
				<table width="100%" id="tablePencarianDataKunjungan" data-pagination="true">
					<thead>
						<tr>
							<th data-field="TGL_REGISTRASI">TGL REGISTRASI</th>
							<th data-field="NOREG">NOREG</th>
							<th data-field="NAMA_PASIEN">NAMA PASIEN</th>
							<th data-field="NAMA_RUANG">RUANG/POLI</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
	</div>
	<div class="modal-footer">
		<div id="containerBtnAksiPencarianDistribusi">
			<button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
		</div>
	</div>
</div>
<script type="text/javascript">
var GridCariKunjungan = function(){
	var self = this;

	this.datePicker = $('.date-kunjungan');
	this.tablePencarianDataKunjungan = $('#tablePencarianDataKunjungan');
	this.btnSubmitPencarianDataKunjungan = $('#btnSubmitPencarianDataKunjungan');
	this.urlSearchDataKunjungan = '<?php echo site_url('uptd/trans_distribusi/cari_data_kunjungan'); ?>';
	this.formSearchDataKunjungan = $('#formSearchDataKunjungan');

	this.inputSearchTglRegAwal = $('#inputSearchTglRegAwal');
	this.inputSearchTglRegAkhir = $('#inputSearchTglRegAkhir');
	this.inputSearchNorm = $('#inputSearchNorm');
	this.inputSearchNoReg = $('#inputSearchNoReg');
	this.inputSearchPelayanan = $('#inputSearchPelayanan');
	this.inputSearchInstalasi = $('#inputSearchInstalasi');
	this.inputSearchPoli = $('#inputSearchPoli');

	this.init = function(){
		this.initDataKunjungan();
	};

	this.initDatepicker = function(startDate){
		this.datePicker.datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			autoclose: true,
			startDate: new Date(startDate)
		});

		let thn = startDate.substring(0, 4);
		let bln = startDate.substring(5, 7);
		let tgl = startDate.substring(8, 10);
		let tanggal = tgl+'-'+bln+'-'+thn;

		this.inputSearchTglRegAwal.val(tanggal);
		//this.inputSearchTglRegAkhir.val(tanggal);

	};

	this.initDataKunjungan = function(){
		this.tablePencarianDataKunjungan.bootstrapTable({
			url: this.urlSearchDataKunjungan,
	        contentType:'application/x-www-form-urlencoded',
	        method:"post",
	        queryParams: function (p) {
	        	var formData = self.formSearchDataKunjungan.serialize()+'&inputSearchNorm='+$('#inputNoRm').val()+'&inputSearchTglRegistrasi='+$('#hiddenTglRegistrasi').val()+'&inputSearchIdWo='+$('#hiddenIdWo').val();
			    return formData;
			},
			onClickRow:function(row,$element){
				var idDistribusi = _transDistribusi.hiddenIdDistribusi.val();
				if( idDistribusi == '' )
				{
					_transDistribusi.inputNoRegTujuan.val(row.NOREG);
					_transDistribusi.inputTkpasIdTujuan.val(row.TKPAS_ID);
					_transDistribusi.inputTppasIdTujuan.val(row.TPPAS_ID);
					_transDistribusi.inputRuanganPoliTujuan.val(row.NAMA_RUANG);
					_transDistribusi.inputTglRegistrasiTujuan.val(row.TGL_REGISTRASI);
					_transDistribusi.modalPencarianKunjungan.modal("hide");
				}
				else
				{
					$.post("<?php echo site_url('uptd/trans_distribusi/cek_data_tagihan'); ?>",{id_distribusi:idDistribusi}, function(response){
						console.log(response);
						if(response.status == false)
						{
							_transDistribusi.inputNoRegTujuan.val(row.NOREG);
							_transDistribusi.inputTkpasIdTujuan.val(row.TKPAS_ID);
							_transDistribusi.inputTppasIdTujuan.val(row.TPPAS_ID);
							_transDistribusi.inputRuanganPoliTujuan.val(row.NAMA_RUANG);
							_transDistribusi.inputTglRegistrasiTujuan.val(row.TGL_REGISTRASI);
							
							_transDistribusi.buttonSaveDataKunjungan.prop("disabled", false);
						}
						else
						{
							bootbox.alert(response.message);
						}

						_transDistribusi.modalPencarianKunjungan.modal("hide");
						
						
					},'json');
				}
			}
		});
	};

	this.reloadGrid = function(){
		this.tablePencarianDataKunjungan.bootstrapTable("refresh");
	};

	this.getStartDate = function(){
		var startDate = $('#hiddenTglRegistrasi').val();
		var exp = startDate.split(" ");
		var date = exp[0];
		var hours = exp[1];
		var expDate = date.split("-");
		return expDate[2]+'-'+expDate[1]+'-'+expDate[0]+' '+hours;
	};

	this.setFormDefault = function(){
		this.inputSearchNorm.val( $('#inputNoRm').val() );
		this.inputSearchNoReg.val('');
		this.inputSearchPelayanan.val('02').change()
		this.inputSearchInstalasi.val('');
		this.inputSearchPoli.val('');
		this.tablePencarianDataKunjungan.bootstrapTable("load",[]);
	};
};


var CariKunjungan = new GridCariKunjungan;
$(document).ready(function(){
	CariKunjungan.init();
});

$(document).on('change', '#inputSearchPelayanan', function() {
    $.ajax({
        url: "<?php echo site_url('uptd/trans_distribusi/getPoliklinikByParent') ?>",
        type: 'post',
        data: {key: $(this).val()},
        success: function(html) {
            $("#inputSearchInstalasi").empty();
            $("#inputSearchInstalasi").append(html);
            $("#inputSearchPoli").empty();
            $("#inputSearchKamar").empty();
        }
    });
});

$(document).on('show','#modalPencarianKunjungan',function(){
	CariKunjungan.setFormDefault();
	var startDate = CariKunjungan.getStartDate();
	CariKunjungan.initDatepicker(startDate);
});

$(document).on('change', '#inputSearchInstalasi', function() {
    $.ajax({
        url: "<?php echo site_url('uptd/trans_distribusi/getPoliklinikByParent') ?>",
        type: 'post',
        data: {key: $(this).val()},
        success: function(html) {
            $("#inputSearchPoli").empty();
            $("#inputSearchPoli").append(html);
            $("#inputSearchKamar").empty();
        }
    });
});

$(document).on('change', '#inputSearchPoli', function() {
    $.ajax({
        url: "<?php echo site_url('uptd/trans_distribusi/getKamarByRuang') ?>",
        type: 'post',
        data: {key: $(this).val()},
        success: function(html) {
            $("#inputSearchKamar").empty();
            $("#inputSearchKamar").append(html);
        }
    });
});

$(document).on("click","#btnSubmitPencarianDataKunjungan", function(){
	CariKunjungan.reloadGrid();
});

</script>