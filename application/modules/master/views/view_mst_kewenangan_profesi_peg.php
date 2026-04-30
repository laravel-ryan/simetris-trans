<style type="text/css">
.padding-top-bottom10{
	padding: 10px 0px 10px 0px;
}
.padding-left-right10{
	padding: 0px 10px 0px 10px;
}
.select2-container {
	width: 273px;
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
.panel{
	padding: 0px;
}
.handsontable td.merah{
	background-color: #f4c1bc;
}
.handsontable td.hijau{
	background-color: #cbe1ba;
}
.handsontable td{
	border-bottom: 1px solid #CCCCCC;
}

#infoKewenanganAktif{
	background-color: #d9831f;
    color: #ffffff;
    text-align: center;
}
div#hotKewenangan {
    width: 100%;
}

.panel-body.panel-body-nopadding {
    padding: 0px 0px 15px 0px;
    height: 269px;
}

.col-md-12.col-nopadding {
    padding: 0px;
}
#hotKewenangan, #hotLogBook, #hotProduk{

}
.btn-plus-minus-right{
	float: right;
	margin-top: -17px;
}
/*.select2-container, .select2-drop, .select2-search, .select2-search input {
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
    box-sizing: border-box;
    width: 100%;
}
.select2-container .select2-choice {
    height: 34px;
}
.select2-container .select2-choice .select2-arrow {
    display: none;
}*/
</style>
<div id="notifikasi" class="alert alert-info hide">
	<button type="button" class="close">&times;</button>
	<h4><p id="notifJudul"></p></h4>
	<p id="notifTeks"></p>
</div>
<div class="container-fluid padding-top-bottom10">
	<div class="row">
		<div class="col-md-12">
			<div id="panel-input-master" class="panel panel-data panel-info">
				<div class="panel-heading">
					<h3 class="panel-title">INPUT MASTER</h3>
				</div>
				<div class="panel-body">
					<div class="col-md-12">
						<form class="form-inline" role="form">
							<div class="form-group">
								<label for="jenis_tenaga_kerja_label">Jenis Tenaga Kerja</label>
									<input type="hidden" name="id" id="id">
		    						<?php dropdownJenisTengaKerja('id="selectJenisTenagaKerjaInput"  class="form-control custom-select" name="jenisKetenagakerjaanInput" required', FALSE);?>
							</div>
							<div class="form-group">
								<label for="kategori_kewenangan_label">Kategori Kewenangan</label>
								<select name="kategori_kewenangan" id="kategori_kewenangan" class="form-control custom-select" required></select>
							</div>
							<button id="cariMstKewenangan" type="submit" class="btn btn-info"><i class="fa fa-search"></i> CARI</button>
							<button id="simpanMstKewenangan" type="submit" class="btn btn-success"><i class="fa fa-floppy-o"></i> SIMPAN</button>
						</form>
					</div>
				</div>
			</div> <!-- id="panel-data-kewenangan" -->
		</div>
	</div>
</div>

<div class="container-fluid padding-top-bottom10">
	<div class="row">
		<div class="col-md-4">
			<div id="panel-kewenangan-klinis" class="panel panel-data panel-info">
				<div class="panel-heading clearfix">
			      <h4 class="panel-title pull-left" style="padding-top: 7.5px;">KEWENANGAN KLINIS</h4>
			      <div class="pull-right">
			        <button type="button" id="btnTambahKewenangan" class="btn btn-sm btn-default" disabled><i class="fa fa-plus"></i> </button>
					<button type="button" id="btnHapusKewenangan" class="btn btn-sm btn-default" disabled><i class="fa fa-minus"></i> </button>
			      </div>
			    </div>
<!-- 				<div class="panel-heading">
					<h3 class="panel-title pull-left" style="padding-top: 7.5px;">KEWENANGAN KLINIS</h3>
					<div class="btn-plus-minus-right">
						<button type="button" class="btn btn-sm btn-default"><i class="fa fa-plus"></i> </button>
						<button type="button" class="btn btn-sm btn-default"><i class="fa fa-minus"></i> </button>
					</div>
				</div> -->
				<div class="panel-body panel-body-nopadding">
					<div class="col-md-12 col-nopadding">
						<div id="hotKewenangan" class="">
						<!-- handsontable goes here -->
						</div>
					</div>
				</div>
			</div> <!-- id="panel-data-kewenangan" -->
		</div>
		<div class="col-md-4">
			<div id="panel-kegiatan-logbook" class="panel panel-data panel-info">
				<div class="panel-heading clearfix">
			      <h4 class="panel-title pull-left" style="padding-top: 7.5px;">KEGIATAN LOGBOOK</h4>
			      <div class="pull-right">
			        <button type="button" id="btnTambahLogBook" class="btn btn-sm btn-default" disabled><i class="fa fa-plus"></i> </button>
					<button type="button" id="btnHapusLogBook" class="btn btn-sm btn-default" disabled><i class="fa fa-minus"></i> </button>
			      </div>
			    </div>
				<div class="panel-body panel-body-nopadding">
					<div class="col-md-12 col-nopadding">
						<div id="hotLogBook" class="">
						<!-- handsontable goes here -->
						</div>
					</div>
				</div>
			</div> <!-- id="panel-data-kewenangan" -->
		</div>
		<div class="col-md-4">
			<div id="panel-produk" class="panel panel-data panel-info">
				<div class="panel-heading clearfix">
			      <h4 class="panel-title pull-left" style="padding-top: 7.5px;">PRODUK</h4>
			      <div class="pull-right">
			        <button type="button" id="btnTambahProduk" class="btn btn-sm btn-default" disabled><i class="fa fa-plus"></i> </button>
					<button type="button" id="btnHapusProduk" class="btn btn-sm btn-default" disabled><i class="fa fa-minus"></i> </button>
			      </div>
			    </div>
				<div class="panel-body panel-body-nopadding">
					<div class="col-md-12 col-nopadding">
						<div id="hotProduk" class="">
						<!-- handsontable goes here -->
						</div>
					</div>
				</div>
			</div> <!-- id="panel-data-kewenangan" -->
		</div>
	</div>
</div>

<div class="container-fluid">
	<div class="col-md-12">
		<div id="infoKewenanganAktif" class="panel panel-danger">
		  <div class="panel-body">
		    JENIS TENAGA KERJA : <span class="label label-default infoJenisTenagaKerja"> - </span> || KATEGORI KEWENANGAN : <span class="label label-default infoKategoriKewenangan"> - </span> || KEWENANGAN : <span class="label label-default infoKewenangan"> - </span>
		  </div>
		</div>
	</div>
</div>

<!-- BEGIN LOADING MODAL -->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading-notif" class="label label-important">Menyimpan</span>
	</div>
</div>
<!-- END OF LOADING MODAL -->

<script type="text/javascript">
	var $hotKewenanganPos = [];
	var isBtnHapusKewenanganClicked = false;
	var $hotKewenangan = $('#hotKewenangan');
	var $hotKewenanganInstance;

	var listLogBookObj = <?php echo $listLogBookObj; ?>;
	var listLogBook = <?php echo $listLogBook; ?>;
	var $hotLogBookPos = [];
	var $hotLogBook = $('#hotLogBook');
	var $hotLogBookInstance;

	var listProdukObj = <?php echo $listProdukObj; ?>;
	var listProduk = <?php echo $listProduk; ?>;
	var $hotProdukPos = [];
	var $hotProduk = $('#hotProduk');
	var $hotProdukInstance;

	var $jenisTenagaKerja = '';
	var $kategoriKewenangan = '';

	$(document).ready(function(e) {
		$('#kategori_kewenangan').select2({
			theme: "bootstrap",
			width: '275px',
	  		placeholder: 'Pilih Kategori Kewenangan',
			//containerCssClass : "form-control custom-select",
			//dropdownParent: $("#mdlFrmKewenangan"),
			minimumInputLength: 1,
			ajax: {
				url: "<?php echo site_url('sdm/ref_kat_kewenangan_profesi/listParentKategoriKewenangan'); ?>",
				type: 'post',
				dataType: 'json',
				data: function (term, page) {
					return {
						q: term,
						idKategoriKewenangan : '',
					};
				},
				processResults: function (data, page) {
					return {
						results: data
					};
				}
			}
		});

		$('#cariMstKewenangan').on('click', function(e) {
			e.preventDefault();	
			$jenisTenagaKerja = $('#selectJenisTenagaKerjaInput').val();
			$kategoriKewenangan = $('#kategori_kewenangan').val();
			var jenis_tenaga_kerja_text = $( "#selectJenisTenagaKerjaInput option:selected" ).text();
			var kategori_kewenangan_text = $('#kategori_kewenangan').find(':selected').text();
			$(".infoJenisTenagaKerja").text(jenis_tenaga_kerja_text);
			$(".infoKategoriKewenangan").text(kategori_kewenangan_text);
			$('.infoKewenangan').text('-');
			initHotKewenangan();
			loadDataKewenangan();
			$hotLogBookInstance.loadData([]);
			$hotProdukInstance.loadData([]);
		});

		initHotKewenangan();
		initHotLogBook();
		initHotProduk();

		$('#btnTambahKewenangan').on('click', function(event) {
			event.preventDefault();
			$hotKewenanganInstance.alter('insert_row');
			$hotKewenanganInstance.selectCell($hotKewenangan.handsontable('countRows') - 1, $hotKewenangan.handsontable('propToCol','nama_kewenangan'));
			$hotKewenanganInstance.setDataAtCell($hotKewenangan.handsontable('countRows') - 1, $hotKewenangan.handsontable('propToCol','is_aktif'), true);
			$hotLogBookInstance.loadData([]);
			$hotProdukInstance.loadData([]);
		});

		$('#btnHapusKewenangan').on('click', function(event) {
			event.preventDefault();
			var dataKewenangan = $hotKewenangan.handsontable('getDataAtRow', $hotKewenanganPos[0]);
			if(dataKewenangan.id_kewenangan == null){
				$hotKewenanganInstance.alter('remove_row', $hotKewenanganPos[0]);
				isBtnHapusKewenanganClicked = true;
				// var ret = confirm('Anda yakin akan menghapus baris ini?');
				// if (ret) {
				// 	$hotKewenanganInstance.alter('remove_row', $hotKewenanganPos[0]);
				// 	isBtnHapusKewenanganClicked = true;
				// };
			}
			else{
				bootbox.alert('Kewenangan yang sudah disimpan tidak dapat dihapus, hanya dapat diubah atau di non aktifkan dengan menghilangkan centang kolom aktif lalu tekan simpan.');
			}
		});

		$('#btnTambahLogBook').on('click', function(event) {
			event.preventDefault();
			$hotLogBookInstance.alter('insert_row');
			$hotLogBookInstance.selectCell($hotLogBook.handsontable('countRows') - 1, $hotKewenangan.handsontable('propToCol','nama_log_book'));
		});

		$('#btnHapusLogBook').on('click', function(event) {
			event.preventDefault();
			var ret = confirm('Anda yakin akan menghapus baris ini?');
			if (ret) {
				$hotLogBookInstance.alter('remove_row', $hotLogBookPos[0]);
			};
		});

		$('#btnTambahProduk').on('click', function(event) {
			event.preventDefault();
			$hotProdukInstance.alter('insert_row');
			$hotProdukInstance.selectCell($hotProduk.handsontable('countRows') - 1, $hotKewenangan.handsontable('propToCol','nama_produk'));
		});

		$('#btnHapusProduk').on('click', function(event) {
			event.preventDefault();
			var ret = confirm('Anda yakin akan menghapus baris ini?');
			if (ret) {
				$hotProdukInstance.alter('remove_row', $hotProdukPos[0]);
			};
		});

		$('#simpanMstKewenangan').on('click', function(event) {
			simpanDataKewenangan();
		});

	});

	function simpanDataKewenangan() {
		event.preventDefault();
		$dataKewenangan = $hotKewenanganInstance.getDataAtRow($hotKewenanganPos[0]);
		$dataLogBook = $hotLogBookInstance.getData();
		$dataProduk = $hotProdukInstance.getData();
		if($dataKewenangan != undefined){
			if($dataKewenangan['nama_kewenangan'] != ''){
				$('#loading-notif').text('Menyimpan...')
				$('#loading').modal('show');
				$.ajax({
					url: "<?php echo site_url('master/mst_kewenangan_profesi_peg/simpanDataKewenangan') ?>",
					type: 'POST',
					dataType: 'json',
					data: {
						jenisTenagaKerja : $jenisTenagaKerja,
						kategoriKewenangan : $kategoriKewenangan,
						kewenangan : $dataKewenangan,
						logbook : $dataLogBook,
						produk : $dataProduk,
					},
				})
				.done(function(respon) {
					if (respon.status) {
						loadDataKewenangan();
					}
					bootbox.alert(respon.msg);
					$('#loading').modal('hide');
				})
				.fail(function(jqXHR, textStatus) {
					bootbox.alert('Gagal mengupdate data!');
					$('#loading').modal('hide');
				});
			}
			else{
				bootbox.alert('Nama kewenangan harus diisi.');
			}
		}
		else{
			bootbox.alert('Belum ada kewenangan dipilih.');
		}
	};

	function loadDataKewenangan() {
		$('#loading-notif').text('Mengambil data Kewenangan...')
		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('master/mst_kewenangan_profesi_peg/loadDataKewenangan') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				jenisTenagaKerja: $jenisTenagaKerja,
				kategoriKewenangan: $kategoriKewenangan,
			},
		})
		.done(function(respon) {
			initHotKewenangan();
			if (respon) {
				$hotKewenanganInstance.loadData(respon);
				var jenis_tenaga_kerja_kode = $( "#selectJenisTenagaKerjaInput" ).val();
				var kategori_kewenangan_kode = $('#kategori_kewenangan').val();		
				if(jenis_tenaga_kerja_kode == '' || kategori_kewenangan_kode == null){
					$('#btnTambahKewenangan').prop('disabled', true);
					$('#btnHapusKewenangan').prop('disabled', true);
				}
				else{
					$('#btnTambahKewenangan').prop('disabled', false);
					$('#btnHapusKewenangan').prop('disabled', false);
				}
				$hotKewenanganPos = [];
				if(respon.length == 0){
					$('#btnTambahLogBook').prop('disabled', true);
					$('#btnHapusLogBook').prop('disabled', true);
					$('#btnTambahProduk').prop('disabled', true);
					$('#btnHapusProduk').prop('disabled', true);
				}
				else{
					$('#btnTambahLogBook').prop('disabled', false);
					$('#btnHapusLogBook').prop('disabled', false);
					$('#btnTambahProduk').prop('disabled', false);
					$('#btnHapusProduk').prop('disabled', false);
					//$hotKewenanganPos = [0,0,0,0];
					$hotKewenanganInstance.selectCell(0,0); 
				}
			};
		})
		.fail(function(jqXHR, textStatus) {
			$('p#notifTeks').text('Gagal mengambil data Kewenangan');
			$('p#notifJudul').text('Informasi');
			$('#notifikasi').fadeIn('500');
			window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
		})
		.always(function() {
			$('#loading').modal('hide');
		});
	};

	function hotRendererKewenangan(instance, td, row, col, prop, value, cellProperties) {
		if (cellProperties.type === 'checkbox') {
			console.log(value);
			Handsontable.CheckboxCell.renderer.apply(this, arguments);
		}
		else if (cellProperties.type === 'numeric') {
			Handsontable.NumericCell.renderer.apply(this, arguments);
		}
		else if (cellProperties.type === 'autocomplete') {
			Handsontable.AutocompleteCell.renderer.apply(this, arguments);
			td.title = 'Ketik untuk menampilkan pilihan...';
			return true;
		}
		else if (cellProperties.type === 'date') {
			Handsontable.DateCell.renderer.apply(this, arguments);
			return true;
		}
		else{
			Handsontable.TextCell.renderer.apply(this, arguments);
		};
		// styling readonly
		if (cellProperties.readOnly == true) {
			td.className += ' readonly';
		}
		// styling center
		if (cellProperties.align === 'center') {
			td.style.textAlign = 'center';
		};
		// styling custom class
		if (cellProperties.class) {
			td.className += ' '+cellProperties.class;
		};
		// styling bg color
		if (cellProperties.backgroundColor) {
			td.style.backgroundColor = cellProperties.backgroundColor;
		};
	}; // end of hotRendererKewenangan

	function hotAfterChangeKewenangan(chg, src) {
		if(chg != null && chg[0][1] == 'is_aktif' && src=='edit'){
			$hotKewenangan.handsontable('selectCell',chg[0][0], $hotKewenangan.handsontable('propToCol','nama_kewenangan'));
		}
		if (src === 'edit') {
			if (chg) {

			};
		};
	}; // end of hotAfterChangeKewenangan

	function hotBeforeKeydownKewenangan(evt) {

	}; // end of hotBeforeKeydownKewenangan

	function initHotKewenangan() {
		if($hotKewenanganInstance){
			$hotKewenanganInstance.destroy();
		};

		$hotKewenangan.html('');
		$hotKewenangan.handsontable({
			autoWrapRow: true,
			data: [],
			minRows: 0,
			scrollH: true,
			scrollV: true,
			stretchH: 'all',
			fillHandle: false,
			multiSelect: false,
			removeRowPlugin: true,
			rowHeaders: false,
			currentRowClassName: 'hot-current-row',
			enterMoves: function(evt) {
				if (evt.ctrlKey || evt.altKey) {
					return {row: 0,col: 0};
				} else{
					return {row: 0,col: 1};
				};
			},
			enterBeginsEditing: false,
			width: function () {
				return $hotKewenangan.width()-1;
			},
			height: function () {
				return 269; //$(window).height() - 500
			},
			colWidths: [90,90,20],
			dataSchema: {
				id_kewenangan : null,
				nama_kewenangan: null,
				keterangan_kewenangan: null,
				is_aktif: false,
			},
			colHeaders: [
				'NAMA',
				'KETERANGAN',
				'AKTIF',
			],
			columns: [
				{data: 'nama_kewenangan', type: 'text'},
				{data: 'keterangan_kewenangan', type: 'text', align: 'center'},
				{data: 'is_aktif', type: 'checkbox', align: 'center'},
			],
			cells: function (row, col, prop) {
				this.renderer = hotRendererKewenangan;
			},
			afterChange: function(chg, src) {
				hotAfterChangeKewenangan(chg, src);
			},
			afterSelection: function (r, c, r2, c2) {
				if ($hotKewenanganPos[0] != r) {
					//initHotLogBook();
					//initHotProduk();
					var dataKewenangan = $hotKewenangan.handsontable('getDataAtRow', r);
					$('.infoKewenangan').text(dataKewenangan.nama_kewenangan);
					loadDataLogBook($hotKewenangan.handsontable('getDataAtRowProp',r,'id_kewenangan'));
					loadDataProduk($hotKewenangan.handsontable('getDataAtRowProp',r,'id_kewenangan'));
					$('#btnTambahLogBook').prop('disabled', false);
					$('#btnHapusLogBook').prop('disabled', false);
					$('#btnTambahProduk').prop('disabled', false);
					$('#btnHapusProduk').prop('disabled', false);
				};
				$hotKewenanganPos = $hotKewenangan.handsontable('getSelected');
			},
			beforeKeyDown: function(evt) {
				hotBeforeKeydownKewenangan(evt);
				// pilih baris
				if (!evt.ctrlKey && evt.keyCode === 13 && $.trim($hotKewenangan.handsontable('getDataAtRowProp',$hotKewenanganPos[0],'nama_kewenangan')) != '') {
					$hotKewenangan.handsontable('deselectCell');
					var rowLogBook;
					var rowProduk;
					if ($hotLogBookInstance.countRows() <= 0) {
						$hotLogBookInstance.alter('insert_row');
						rowLogBook = 0;
					}
					else {
						rowLogBook = $hotLogBookInstance.countRows() - 1;
					};
					if ($hotProdukInstance.countRows() <= 0) {
						$hotProdukInstance.alter('insert_row');
						rowProduk = 0;
					}
					else {
						rowProduk = $hotProdukInstance.countRows() - 1;
					};
					$hotLogBookInstance.selectCell(rowLogBook, 0);
					$hotProdukInstance.selectCell(rowProduk, 0);
					$('#btnTambahLogBook,#btnHapusLogBook').prop('disabled', false);
					$('#btnTambahProduk,#btnHapusProduk').prop('disabled', false);
				};
			},
			// afterCreateRow: function(index) {
   //                      if (handsontable != undefined) {
   //                          var data = $("#hsTable").data('handsontable').getData();
   //                          data[index - 1].(dataSchemaField)= true;
   //                      }
   //          },
		});
		
		$hotKewenanganInstance = $hotKewenangan.handsontable('getInstance');
	};

	function loadDataLogBook(idKewenangan) {
		$('#loading-notif').text('Mengambil data LOGBOOK...')
		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('master/mst_kewenangan_profesi_peg/loadDataLogBook') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				idKewenangan: idKewenangan
			},
		})
		.done(function(respon) {
			//initHotLogBook();
			if (respon) {
				$hotLogBookInstance.loadData(respon);
			};
		})
		.fail(function(jqXHR, textStatus) {
			$('p#notifTeks').text('Gagal mengambil data LOGBOOK');
			$('p#notifJudul').text('Informasi');
			$('#notifikasi').fadeIn('500');
			window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
		})
		.always(function() {
			$('#loading').modal('hide');
		});
	};

	function hotBeforeKeydownLogBook(evt) {
		// body...
	}

	function hotAfterChangeLogbook(chg, src) {
		if (src === 'edit') {
			if (chg) {

			};
		};
	};

	function hotRendererLogBook(instance, td, row, col, prop, value, cellProperties) {
		if (cellProperties.type === 'checkbox') {
			Handsontable.CheckboxCell.renderer.apply(this, arguments);
		}
		else if (cellProperties.type === 'numeric') {
			Handsontable.NumericCell.renderer.apply(this, arguments);
		}
		else if (cellProperties.type === 'autocomplete') {
			Handsontable.AutocompleteCell.renderer.apply(this, arguments);
			td.title = 'Ketik untuk menampilkan pilihan...';
			return true;
		}
		else if (cellProperties.type === 'date') {
			Handsontable.DateCell.renderer.apply(this, arguments);
			return true;
		}
		else{
			Handsontable.TextCell.renderer.apply(this, arguments);
		};
		// styling readonly
		if (cellProperties.readOnly == true) {
			td.className += ' readonly';
		}
		// styling center
		if (cellProperties.align === 'center') {
			td.style.textAlign = 'center';
		};
		// styling custom class
		if (cellProperties.class) {
			td.className += ' '+cellProperties.class;
		};
		// styling bg color
		if (cellProperties.backgroundColor) {
			td.style.backgroundColor = cellProperties.backgroundColor;
		};
	}; // end of hotRendererKewenangan

	function initHotLogBook() {
		if($hotLogBookInstance){
			$hotLogBookInstance.destroy();
		};
		//$('#btnHapusTindakan').prop('disabled', true);

		$hotLogBook.html('');
		$hotLogBook.handsontable({

			autoWrapRow: true,
			data: [],
			scrollH: 'auto',
			scrollV: 'auto',
			stretchH: 'all',
			fillHandle: false,
			multiSelect: false,
			removeRowPlugin: true,
			rowHeaders: false,
			currentRowClassName: 'hot-current-row',
			enterMoves: function(evt) {
				if (evt.ctrlKey || evt.altKey) {
					return {row: 0,col: 0};
				} else{
					return {row: 0,col: 1};
				};
			},
			enterBeginsEditing: false,
			width: function () {
				return $hotLogBook.width()-1;
			},
			height: function () {
				return 269; //$(window).height() - 500
			},
			colWidths: [100,100],
			dataSchema: {
				id_log_book: null,
				nama_log_book: null,
			},
			colHeaders: [
				'ID',
				'NAMA LOGBOOK',
			],
			columns: [
				{data: 'id_log_book', type: 'text', align: 'center', readOnly: true},
				{
					data: 'nama_log_book', 
					type: 'autocomplete',
					editor: Handsontable.AutocompleteEditor,
					source: listLogBook,
					strict: true,
				},
			],
			cells: function (row, col, prop) {
				this.renderer = hotRendererLogBook;
			},
			afterChange: function(chg, src) {
				hotAfterChangeLogbook(chg, src);
				if (src === 'edit') {
					if (chg) {
						if(chg[0][1] == 'nama_log_book') {
							var temp_status_text = chg[0][3];
							$.each(listLogBookObj, function(index, val) {
								if(val == temp_status_text) {
									$hotLogBook.handsontable('setDataAtRowProp',chg[0][0],'id_log_book',index);
									return false;
								};
							});
						};
					};
				};
			},
			afterSelection: function (r, c, r2, c2) {
				hotLogBookPos = $hotLogBook.handsontable('getSelected');
			},
			beforeKeyDown: function(evt) {
				hotBeforeKeydownLogBook(evt);
				if (evt.ctrlKey && evt.keyCode === 13) {
					$hotLogBook.handsontable('alter','insert_row');
					$hotLogBook.handsontable('selectCell',$hotLogBook.handsontable('countRows') - 1, $hotLogBook.handsontable('propToCol','nama_log_book'));
				};
				// del hapus baris
				if (evt.ctrlKey && evt.keyCode === 46) {
					var ret = confirm('Anda yakin akan menghapus baris ini?');
					if (ret) {
						$hotLogBookInstance.alter('remove_row', hotTindakanPos[0]);
					};
				};
			},
		});
		
		$hotLogBookInstance = $hotLogBook.handsontable('getInstance');
	};

	function hotBeforeKeydownProduk(evt) {
		// body...
	}
	function hotRendererProduk(instance, td, row, col, prop, value, cellProperties) {
		if (cellProperties.type === 'checkbox') {
			Handsontable.CheckboxCell.renderer.apply(this, arguments);
		}
		else if (cellProperties.type === 'numeric') {
			Handsontable.NumericCell.renderer.apply(this, arguments);
		}
		else if (cellProperties.type === 'autocomplete') {
			Handsontable.AutocompleteCell.renderer.apply(this, arguments);
			td.title = 'Ketik untuk menampilkan pilihan...';
			return true;
		}
		else if (cellProperties.type === 'date') {
			Handsontable.DateCell.renderer.apply(this, arguments);
			return true;
		}
		else{
			Handsontable.TextCell.renderer.apply(this, arguments);
		};
		// styling readonly
		if (cellProperties.readOnly == true) {
			td.className += ' readonly';
		}
		// styling center
		if (cellProperties.align === 'center') {
			td.style.textAlign = 'center';
		};
		// styling custom class
		if (cellProperties.class) {
			td.className += ' '+cellProperties.class;
		};
		// styling bg color
		if (cellProperties.backgroundColor) {
			td.style.backgroundColor = cellProperties.backgroundColor;
		};
	}; // end of hotRendererKewenangan

	function hotAfterChangeProduk(chg, src) {
		if (src === 'edit') {
			if (chg) {

			};
		};
	};

	function loadDataProduk(idKewenangan) {
		$('#loading-notif').text('Mengambil data PRODUK...')
		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('master/mst_kewenangan_profesi_peg/loadDataProduk') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				idKewenangan: idKewenangan
			},
		})
		.done(function(respon) {
			//initHotLogBook();
			if (respon) {
				$hotProdukInstance.loadData(respon);
			};
		})
		.fail(function(jqXHR, textStatus) {
			$('p#notifTeks').text('Gagal mengambil data PRODUK');
			$('p#notifJudul').text('Informasi');
			$('#notifikasi').fadeIn('500');
			window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
		})
		.always(function() {
			$('#loading').modal('hide');
		});
	};

	function initHotProduk() {
		if($hotProdukInstance){
			$hotProdukInstance.destroy();
		};
		//$('#btnHapusTindakan').prop('disabled', true);

		$hotProduk.html('');
		$hotProduk.handsontable({
			autoWrapRow: true,
			data: [],
			scrollH: 'auto',
			scrollV: 'auto',
			stretchH: 'all',
			fillHandle: false,
			multiSelect: false,
			removeRowPlugin: true,
			rowHeaders: false,
			currentRowClassName: 'hot-current-row',
			enterMoves: function(evt) {
				if (evt.ctrlKey || evt.altKey) {
					return {row: 0,col: 0};
				} else{
					return {row: 0,col: 1};
				};
			},
			enterBeginsEditing: false,
			width: function () {
				return $hotProduk.width()-1;
			},
			height: function () {
				return 269; //$(window).height() - 500
			},
			colWidths: [100,100],
			dataSchema: {
				id_produk: null,
				nama_produk: null,
			},
			colHeaders: [
				'ID',
				'NAMA PRODUK',
			],
			columns: [
				{data: 'id_produk', type: 'text', align: 'center', readOnly: true},
				{
					data: 'nama_produk', 
					type: 'autocomplete',
					editor: Handsontable.AutocompleteEditor,
					source: listProduk,
					strict: true,
				},
			],
			cells: function (row, col, prop) {
				this.renderer = hotRendererProduk;
			},
			afterChange: function(chg, src) {
				hotAfterChangeProduk(chg, src);
				if (src === 'edit') {
					if (chg) {
						if(chg[0][1] == 'nama_produk') {
							var temp_status_text = chg[0][3];
							$.each(listProdukObj, function(index, val) {
								if(val == temp_status_text) {
									$hotProduk.handsontable('setDataAtRowProp',chg[0][0],'id_produk',index);
									return false;
								};
							});
						};
					};
				};
			},
			afterSelection: function (r, c, r2, c2) {
				$hotProdukPos = $hotProduk.handsontable('getSelected');
			},
			beforeKeyDown: function(evt) {
				hotBeforeKeydownProduk(evt);
				if (evt.ctrlKey && evt.keyCode === 13) {
					$hotProduk.handsontable('alter','insert_row');
					$hotProduk.handsontable('selectCell',$hotProduk.handsontable('countRows') - 1, $hotProduk.handsontable('propToCol','nama_produk'));
				};
				// del hapus baris
				if (evt.ctrlKey && evt.keyCode === 46) {
					var ret = confirm('Anda yakin akan menghapus baris ini?');
					if (ret) {
						$hotProdukInstance.alter('remove_row', $hotProdukPos[0]);
					};
				};
			},
		});
		
		$hotProdukInstance = $hotProduk.handsontable('getInstance');
	};

</script>