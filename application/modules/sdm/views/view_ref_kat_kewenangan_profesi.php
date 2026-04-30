<style type="text/css">
.padding-top-bottom10{
	padding: 10px 0px 10px 0px;
}
.padding-left-right10{
	padding: 0px 10px 0px 10px;
}
div.wrapper-judul {
	background-color: #4A4A4A;
	color: #FFF;
	margin: 0px;
	text-align: left;
	/* padding: 10px; */
}
h4.judul {
	display: inline-block;
	margin: 10px;
	/* text-align: center; */
	padding: 0px;
}
.btn{
	font-weight: bold;
}
.handsontable td.merah{
	background-color: #f4c1bc;
}
.handsontable td.hijau{
	background-color: #cbe1ba;
}
.bg-danger{
	background-color: #d9230f;
	color: #ffffff;
}
</style>

<div class="container-fluid padding-top-bottom10">
	<div class="row">
		<div class="col-md-12">
			<div id="panel-data-ref-kewenangan" class="panel panel-data panel-danger">
				<div class="panel-heading">
					<h3 class="panel-title">KATEGORI KEWENANGAN PROFESI PEGAWAI</h3>
				</div>
				<div class="panel-body">
					<div class="col-md-12">
					<form id="frmRefKatKewenangan" class="">
						<input type="hidden" name="idKategoriKewenangan" id="idKategoriKewenangan">
						<div class="row">
							<div class="col-lg-6 col-md-6">
								<div class="form-group">
									<label class="col-form-label" for="inputDefault">Nama Kategori</label>
									<input type="text" id="namaKategoriKewenangan" name="namaKategoriKewenangan" class="form-control input-sm" required disabled>
								</div>
								<div class="form-group">
									<label class="col-form-label" for="inputDefault">Nama Jenis Tenaga Kerja</label>
								    <select name="jenisTenagaKerja[]" id="selectJenisTenagaKerja" class="form-control custom-select" multiple="multiple" disabled></select>
								</div>
							</div>
							<div class="col-lg-6 col-md-6">						
								<div class="form-group">
									<label class="col-form-label" for="inputDefault">Parent</label>
									<div class="input-group">
		          						<div id="hapusParentKategoriKewenangan" class="input-group-addon input-sm bg-danger">
		          							<span class="fa fa-trash"></span>
		          						</div>
										<select name="parentKategoriKewenangan" id="parentKategoriKewenangan" class="form-control custom-select input-sm" disabled></select>
									</div>
									<div class="form-group">
										<label class="col-form-label" for="inputDefault">Is Aktif</label>
										<div class="radio">
											<label>
												<input type="radio" id="radStatusAktifYaKategoriKewenangan" name="statusAktifKategoriKewenangan" value="1" disabled required> Ya
											</label>
											<label>
												<input type="radio" id="radStatusAktifTidakKategoriKewenangan" name="statusAktifKategoriKewenangan" value="0" disabled required> Tidak
											</label>
										</div>

									</div>	
								</div>
							</div>
						</div>

						<div class="text-center">
							<!-- <div class="btn-group"> -->
							<button type="button" id="btnTambahKategoriKewenangan" class="btn btn-xs btn-info">Tambah</button>
							<button type="button" id="btnUbahKategoriKewenangan" class="btn btn-xs btn-danger" disabled>Edit</button>
							<button type="button" id="btnSimpanKategoriKewenangan" class="btn btn-xs btn-success" disabled>Simpan</button>
							<button type="button" id="btnBatalKategoriKewenangan" class="btn btn-xs btn-primary" disabled>Batal</button>
							<!-- </div> -->
						</div>
					</form>
					</div>
					<div class="col-md-12 padding-top-bottom10">
						<div class="wrapper-judul">
							<h4 class="judul">Data Kategori Kewenangan Pegawai</h4>
						</div>		
						<div id="htContentKategoriKewenangan"></div>
						<p class="text-primary" style="font-size: 12px;">(* Klik pada baris untuk mengubah data.</p>
					</div>
				</div>
			</div> <!-- id="panel-data-kewenangan" -->
		</div>
	</div>
</div>

<script type="text/javascript">
	var $htContentKategoriKewenangan = $('#htContentKategoriKewenangan');
	var $htInstanceKategoriKewenangan;
	$('document').ready(function() {
		initTableKategoriKewenangan();
		ajaxKategoriKewenangan(function (response) {
			$htInstanceKategoriKewenangan.loadData(response.dataKategoriKewenangan);
		});

		$('#selectJenisTenagaKerja').select2({
			theme: "bootstrap",
			width: '100%',
			containerCssClass : "form-control custom-select",
			minimumInputLength: 1,
			multiple:true,
			ajax: {
				url: "<?php echo site_url('sdm/ref_kat_kewenangan_profesi/listJenisTenagaKerja'); ?>",
				type: 'post',
				dataType: 'json',
				data: function (term, page) {
					return {
						q: term,
					};
				},
				processResults: function (data, page) {
					return {
						results: data
					};
				}
			}
		});

		$('#parentKategoriKewenangan').select2({
			theme: "bootstrap",
			width: '100%',
			allowClear: true,
	  		placeholder: 'Pilih Kategori Parent',
			containerCssClass : "form-control custom-select",
			minimumInputLength: 1,
			ajax: {
				url: "<?php echo site_url('sdm/ref_kat_kewenangan_profesi/listParentKategoriKewenangan'); ?>",
				type: 'post',
				dataType: 'json',
				data: function (term, page) {
					return {
						q: term,
						idKategoriKewenangan : $('#idKategoriKewenangan').val(),
					};
				},
				processResults: function (data, page) {
					return {
						results: data
					};
				}
			}
		});

		$('#btnTambahKategoriKewenangan').on('click', function() {
			enableForm('frmRefKatKewenangan');
			clearForm('frmRefKatKewenangan');
			$('#parentKategoriKewenangan').val(null).trigger('change');
			$('input:radio[id=radStatusAktifYaKategoriKewenangan]').prop('checked', true);
			$('#selectJenisTenagaKerja').val(null).trigger("change");
			// idKategoriKewenangan

			$('#btnUbahKategoriKewenangan').prop('disabled', true);
			$('#btnSimpanKategoriKewenangan').prop('disabled', false);
			$('#btnBatalKategoriKewenangan').prop('disabled', false);
		});

		$('#btnBatalKategoriKewenangan').on('click', function() {
			disableForm('frmRefKatKewenangan');
			clearForm('frmRefKatKewenangan');
			$('#selectJenisTenagaKerja').val(null).trigger("change");
			$('input:radio[id=radStatusAktifYaKategoriKewenangan]').prop('checked', false);
			$('#btnTambahKategoriKewenangan').prop('disabled', false);
			$('#btnUbahKategoriKewenangan').prop('disabled', true);
			$('#btnSimpanKategoriKewenangan').prop('disabled', true);
			$('#btnBatalKategoriKewenangan').prop('disabled', true);
		});

		$('#btnUbahKategoriKewenangan').on('click', function(e) {
			enableForm('frmRefKatKewenangan');
			$('#btnTambahKategoriKewenangan').prop('disabled', false);
			$('#btnUbahKategoriKewenangan').prop('disabled', true);
			$('#btnSimpanKategoriKewenangan').prop('disabled', false);
			$('#btnBatalKategoriKewenangan').prop('disabled', false);
		});

		$('#btnSimpanKategoriKewenangan').on('click', function() {
			if($('#frmRefKatKewenangan').valid()){
				// radioAktif = $('#isAktif_master_kewenangan_input_aktif').is(':checked')
				// radioTidakAktif = $('#isAktif_master_kewenangan_input_tidak_aktif').is(':checked')
				// if(radioAktif || radioTidakAktif){

				// }
				var form = $('#frmRefKatKewenangan')[0];
				var data = new FormData(form);

				$.ajax({
					url: '<?php echo site_url('sdm/ref_kat_kewenangan_profesi/simpanKategoriKewenangan'); ?>',
					type: 'post',
					dataType: 'json',
					enctype: 'multipart/form-data',
					processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
					contentType: false,
					cache: false,
					data: data,
					beforeSend: function (jqXHR) {
						showLoadingNotification('Sedang menyimpan data. Mohon tunggu.');
					},
					success: function (response) {
						if (response.status == true) {
							$htInstanceKategoriKewenangan.loadData(response.dataKategoriKewenangan);
							disableForm('frmRefKatKewenangan');
							clearForm('frmRefKatKewenangan');
							$('#selectJenisTenagaKerja').val(null).trigger("change");
							$('input:radio[id=radStatusAktifYaKategoriKewenangan]').prop('checked', false);
							$('#btnTambahKategoriKewenangan').prop('disabled', false);
							$('#btnUbahKategoriKewenangan').prop('disabled', true);
							$('#btnSimpanKategoriKewenangan').prop('disabled', true);
							$('#btnBatalKategoriKewenangan').prop('disabled', true);
						}
						bootbox.alert(response.msg);
					},
					error: function (jqXHR) {
						bootbox.alert('Error dengan pesan : '+jqXHR.responseText);
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
			}
		});

		$('#hapusParentKategoriKewenangan').on('click', function() {
			isDisableParentKategoriKewenangan = $('#parentKategoriKewenangan').prop('disabled');
			if(!isDisableParentKategoriKewenangan){
				$('#parentKategoriKewenangan').val(null).trigger('change');
			}
		});
	});

	/*==========================================
	+	handsontable Kategori kewenangan								
	============================================*/
	function initTableKategoriKewenangan() {
		$htContentKategoriKewenangan.handsontable({
			data: [],
			readOnly: true,
			startRows: 1,
			height: 350,
			currentRowClassName: 'currentRow',
			scrollH: 'auto',
			scrollV: 'auto',
			stretchH: 'all',
			columnSorting: true,
			rowHeaders: true,
			multiSelect: false,
			fillHandle: false,
			removeRowPlugin: true,
			enterMoves: {row: 0, col: 1},
			enterBeginsEditing: false,
			dataSchema: {
				id: null,
				rkkp_nama: null,
				rkkp_parent_nama: null,
				rkkp_parent_kode: null,
				jenis_tenaga_kerja_text:null,
				is_aktif:null,
			},
			//colWidths: [5, 15, 8, 8],
			colHeaders: [
				'<b>NAMA KATEGORI</b>',
				'<b>NAMA PARENT</b>',
				'<b>JENIS KETENAGAKERJAAN</b>',
				'<b>IS AKTIF</b>',
			],
			columns: [
				{
					data: 'rkkp_nama',
					type: 'text',
					readOnly: true
				},
				{
					data: 'rkkp_parent_nama',
					type: 'text',
					readOnly: true
				},
				{
					data: 'jenis_tenaga_kerja_text',
					type: 'text',
					readOnly: true
				},
				{
					data: 'is_aktif',
					type: 'text',
					readOnly: true
				},
			],
			cells: function (row, col, prop) {
				this.renderer = tabelRenderKategoriKewenangan;
			},
			afterSelectionEnd: function (row, col, row2, col2) {
				afterSelectionEndKategoriKewenangan(row, col, row2, col2);
			}
		});
		$htInstanceKategoriKewenangan = $htContentKategoriKewenangan.handsontable('getInstance');
	}

	// RENDER HANDS ON TABLE
	function tabelRenderKategoriKewenangan(instance, td, row, col, prop, value, cellProperties) {
		if (cellProperties.type === 'checkbox') {
			Handsontable.CheckboxCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'numeric') {
			Handsontable.NumericCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'date') {
			Handsontable.DateCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'autocomplete') {
			Handsontable.AutocompleteCell.renderer.apply(this, arguments);
			td.title = 'Ketik untuk menampilkan pilihan...';
		} else {
			Handsontable.TextCell.renderer.apply(this, arguments);
		}
		;

		// styling readonly
		if (cellProperties.readOnly === true) {
			td.className = 'readOnly';
		}
		;
		// styling center
		if (cellProperties.align === 'center') {
			td.style.textAlign = 'center';
		}
		;
		// styling center
		if (cellProperties.align === 'right') {
			td.style.textAlign = 'right';
		}
		;

		// styling bg color
		if (cellProperties.backgroundColor) {
			td.style.backgroundColor = cellProperties.backgroundColor;
		}
		;
		var data = instance.getDataAtRow(row);
		if(prop == 'is_aktif'){
			if(data.is_aktif == '1'){
				var $icon = 'Aktif';
				$(td).empty().append($icon);
				$(td).css({'text-align': 'center'});
			}
			else{
				var $icon = 'Tidak Aktif';
				$(td).empty().append($icon);
				$(td).css({'text-align': 'center'});
			}
		}
		if(data.is_aktif == '1') {
			$(td).addClass('hijau');
		}
		else{
			$(td).addClass('merah');	
		}
	}
	function afterSelectionEndKategoriKewenangan(row, col, row2, col2) {
		id = $htInstanceKategoriKewenangan.getDataAtRowProp(row, 'id');
		rkkp_nama = $htInstanceKategoriKewenangan.getDataAtRowProp(row, 'rkkp_nama');
		rkkp_parent_nama = $htInstanceKategoriKewenangan.getDataAtRowProp(row, 'rkkp_parent_nama');
		rkkp_parent_kode = $htInstanceKategoriKewenangan.getDataAtRowProp(row, 'rkkp_parent_kode');
		jenis_ketenagakerjaan_kode = $htInstanceKategoriKewenangan.getDataAtRowProp(row, 'jenis_ketenagakerjaan_kode');
		jenis_tenaga_kerja_text = $htInstanceKategoriKewenangan.getDataAtRowProp(row, 'jenis_tenaga_kerja_text');
		is_aktif = $htInstanceKategoriKewenangan.getDataAtRowProp(row, 'is_aktif');

		$('#idKategoriKewenangan').val(id);
		$('#namaKategoriKewenangan').val(rkkp_nama);
		$('#parentKategoriKewenangan').val(null).trigger('change');
		// Set the value, creating a new option if necessary
		if ($('#parentKategoriKewenangan').find("option[value='" + rkkp_parent_kode + "']").length) {
		    $('#parentKategoriKewenangan').val(rkkp_parent_kode).trigger('change');
		} else if(rkkp_parent_kode != null){ 
		    // Create a DOM Option and pre-select by default
		    var newOption = new Option(rkkp_parent_nama, rkkp_parent_kode, true, true);
		    // Append it to the select
		    $('#parentKategoriKewenangan').append(newOption).trigger('change');
		}
		else{

		}

		if(jenis_ketenagakerjaan_kode == undefined || jenis_ketenagakerjaan_kode == null){
			$('#selectJenisTenagaKerja').val('');
			$('#selectJenisTenagaKerja').trigger('change');
		}
		else{
			arr_jenis_tenaga_kerja_text = jenis_tenaga_kerja_text.split(', ');
			arr_jenis_ketenagakerjaan_kode = jenis_ketenagakerjaan_kode.split('|');
			$.each(arr_jenis_ketenagakerjaan_kode, function(key, value) {
				// Set the value, creating a new option if necessary
				if ($('#selectJenisTenagaKerja').find("option[value='" + value + "']").length < 1) {
				    // Create a DOM Option and pre-select by default
				    var newOption = new Option(arr_jenis_tenaga_kerja_text[key], value, false, false);
				    // Append it to the select
				    $('#selectJenisTenagaKerja').append(newOption).trigger('change');
				}
				$('#selectJenisTenagaKerja').val(arr_jenis_ketenagakerjaan_kode);
				$('#selectJenisTenagaKerja').trigger('change');

			}); 
		}
		
		if(is_aktif == '1'){
			$('input:radio[id=radStatusAktifYaKategoriKewenangan]').prop('checked', true);
		}
		else{
			$('input:radio[id=radStatusAktifTidakKategoriKewenangan]').prop('checked', true);	
		}

		$('#btnUbahKategoriKewenangan').prop('disabled', false);
		$('#btnSimpanKategoriKewenangan').prop('disabled', false);
		$('#btnSimpanKategoriKewenangan').prop('disabled', true);
		$('#btnBatalKategoriKewenangan').prop('disabled', true);
		disableForm('frmRefKatKewenangan');
	}
	/*==========================================
	+	EOL handontable Kategori kewenangan								
	============================================*/

	/*==========================================
	+	ajaxLoadKategoriKewenangan								
	============================================*/

	function ajaxKategoriKewenangan(callback) {
		$.ajax({
			url: '<?php echo site_url('sdm/ref_kat_kewenangan_profesi/loadKategoriKewenangan') ?>',
			type: 'post',
			dataType: 'json',
			data: {
			},
			beforeSend: function (jqXHR) {
				showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
			},
			success: callback,
			error: function (jqXHR) {
				bootbox.alert('Terjadi kesalahan saat load kategori kewenangan.');
			},
			complete: function (jqXHR) {
				hideLoadingNotification();
			}
		});
	}

	/*==========================================
	+	EOL ajaxLoadKategoriKewenangan								
	============================================*/


	/*==========================================
	+	GLOBAL FUNCTION								
	============================================*/
	function showLoadingNotification(msg) {
		if (msg == '' || msg == undefined) {
			msg = 'Loading...';
		}

		$('#loading-notif').text(msg);
		$('#loading').modal('show');
	}

	function hideLoadingNotification() {
		$('#loading').modal('hide');
	}
	function clearForm(container, notSelector) {
		$('#' + container).find('input, hidden, select, textarea').not(notSelector).each(function (i, val) {
			$this = $(this);
			if ($this.prop('tagName').toLowerCase() == 'select') {
				$this.val($(this).find('option').eq(0).val());
			} else if ($this.prop('tagName').toLowerCase() == 'input') {
				if ($this.prop('type').toLowerCase() == 'text' || $this.prop('type').toLowerCase() == 'file' || $this.prop('type').toLowerCase() == 'hidden') {
					$this.val('');
				}
			}
			else{
				$this.val('');
			}
		});
	}

	function enableForm(container, notSelector) {
		$('#' + container).find('input, select, textarea').not(notSelector).each(function (i, val) {
			$(this).prop('disabled', false);
		});
	}

	function disableForm(container) {
		$('#' + container).find('input, select, textarea').each(function (i, val) {
			$(this).prop('disabled', true);
		});
	}
	/*==========================================
	+	EOL GLOBAL FUNCTION								
	============================================*/

</script>