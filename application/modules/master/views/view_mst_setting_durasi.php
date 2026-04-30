<?php
$success = $this->session->flashdata('success');
$error = $this->session->flashdata('error');

if (!empty($success)) {
	?>
	<div class="alert alert-success">
		<button type="button" class="close" data-dismiss="alert">&times;</button>
		<?php echo $success; ?>
	</div>
	<?php
}
if (!empty($error)) {
	?>
	<div class="alert alert-error">
		<button type="button" class="close" data-dismiss="alert">&times;</button>
		<?php echo $error; ?>
	</div>
	<?php
}
?>

<!--part css-->
<style>
    .tanggal{
        width:74px;
    }
    div.wrapper-judul{
        background-color: #333;
        color:#FFFFFF;
        margin: 0px;
        text-align: justify;
        width: 1147px;
    }
    h4.judul{
        display: inline-block;
        margin: 10px;
        padding: 0px;
        color: #FFFFFF;
    }
    .active-row-handsontable{
        background-color: #e8ffd2 !important ;
        font-style: initial !important;
        color: #0000ff !important;
    }
    .title{
        width:39%;
        color: #000000;
    }
    .btn{
        line-height: 19px !important;
    }
</style>

<!-- part loading  -->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
    </div>
</div>

<!--part title-->
<div class="row-fluid">
    <span class="blinker right">SETTING DURASI PRODUK OPERASI & CATCHLAB</span>
</div>
<br>

<div class="span12 alert alert-well">
    <div class="bs-docs-example" style="width:98%;">
        <div class="row-fluid">
            <form id="inputFormPencarian" method="POST">
                <legend><h4>FILTER PENCARIAN</h4></legend>
                <div class="input-prepend">
                    <span class="add-on" style="margin-top: 5px; width: 100px; height: 18px; margin-right: -4px;">Nama/Kode Produk</span>
                </div>
                <input type="hidden" id="inputKodeProduk"  name="kodeProduk" class="input-large" data-placeholder="Ketik kode/nama produk..">
                &nbsp;&nbsp;
                <div class="input-prepend">
                    <span class="add-on" style="margin-top: 5px; width: 60px; height: 18px;">Status</span>
                    <select id="inputStatusSetting" name="statusSetting"  class="input-medium" style="height: 28px; margin-top: 5px; ">
                        <option value="">...</option>
                        <option value="1">Sudah Tersetting</option>
                        <option value="0">Belum Tersetting</option>
                    </select>
                </div>
                <button type="button" id="inputCari" class="btn btn-info"><i class="icon-white icon-search"></i>Cari&nbsp;&nbsp;&nbsp;&nbsp;</button>

            </form> 
        </div>
        <div class="row-fluid">
            <form id="inputFormContent" method="POST" >
                <div class="row-fluid wrapper-judul">
                    <h4 class="judul">SETTING DURASI</h4>
                    <div class="btn-group offset4" style="margin-left: 74%; margin-bottom: 3px;">
                        <button type="button" id="inputRefresh" class="btn btn-primary"><i class="icon-white icon-refresh"></i>Refresh</button>
                        <button type="submit" id="inputSimpan" class="btn btn-success" disabled><i class="icon-white fa fa-floppy-o"></i>Simpan</button>
                    </div>
                </div>
                <div class="row-fluid">
                    <div id="inputContentSettingDurasi">
                    </div>  
                </div>
            </form>
        </div>
        <br><br><br><br>
    </div>
</div>
<br>
<br>

<script type="text/javascript">

	var $hotSettingDurasiInstance;
	var $hotSettingDurasi = $('#inputContentSettingDurasi');
	var globalDelete = [];

	$(document).ready(function () {

		$('#inputKodeProduk').select2({
			minimumInputLength: 3,
			ajax: {
				url: "<?php echo site_url('master/mst_setting_durasi/cariNamaTindakanOp'); ?>",
				dataType: 'json',
				data: function (term, page) {
					return {
						key: term
					};
				},
				results: function (data, page) {
					return {results: data};
				}
			}
		});



		initHotSettingDurasi();
		globalDelete = [];

		function initHotSettingDurasi() {
			if ($hotSettingDurasiInstance) {
				$hotSettingDurasiInstance.destroy();
			}
			;
			$hotSettingDurasi.html('');
			$hotSettingDurasi.handsontable({
				data: [],
				rowHeaders: true,
				readOnly: false,
				autoWrapRow: true,
				minRows: 0,
				scrollH: false,
				minSpareRows: 0,
				fillHandle: false,
				multiSelect: true,
				removeRowPlugin: true,
				currentRowClassName: 'active-row-handsontable',
				manualColumnResize: false,
				contextMenu: true,
				enterMoves: function (evt) {
					if (evt.ctrlKey || evt.altKey) {
						return {row: 0, col: 0};
					} else {
						return {row: 0, col: 1};
					}
					;
				},
				afterChange: function (chg, src) {
					afterChangeSetting(chg, src);
				},
				enterBeginsEditing: false,
				height: 500,
				width: 1147,
				colWidths: [80, 400, 220, 220, 90, 40, 40],
				columnSorting: true,
				dataSchema: {
					kodeSetting: null,
					kodeProduk: null,
					namaProduk: null,
					nama: null,
					keterangan: null,
					estimasi: null,
					isAktif: false,
					lastUpdate: null,
					userUpdate: null,
					statusEdit: null
				},
				colHeaders: [
					'KODE PRODUK',
					'NAMA PRODUK',
					'NAMA',
					'KETERANGAN',
					'WAKTU (menit)',
					'AKTIF',
					'USER'
				],
				columns: [
					{data: 'kodeProduk', type: 'text', readOnly: true},
					{data: 'namaProduk', type: 'text', readOnly: true},
					{data: 'nama', type: 'text'},
					{data: 'keterangan', type: 'text'},
					{data: 'estimasi', type: 'numeric'},
					{data: 'isAktif', type: 'checkbox', align: 'center'},
					{data: 'userUpdate', type: 'text', align: 'center', readOnly: true}
				],
				cells: function (row, col, prop) {
					this.renderer = hotRenderSettingDurasi;
				}
			});
			$hotSettingDurasiInstance = $hotSettingDurasi.handsontable('getInstance');
		}
		;

		function hotRenderSettingDurasi(instance, td, row, col, prop, value, cellProperties) {
			td.style.color = 'black';
			if (cellProperties.type === 'checkbox') {
				Handsontable.CheckboxCell.renderer.apply(this, arguments);
			} else if (cellProperties.type === 'numeric') {
				Handsontable.NumericCell.renderer.apply(this, arguments);
			} else if (cellProperties.type === 'autocomplete') {
				Handsontable.AutocompleteCell.renderer.apply(this, arguments);
				td.title = 'Ketik untuk menampilkan pilihan...';
				return true;
			} else if (cellProperties.type === 'date') {
				Handsontable.DateCell.renderer.apply(this, arguments);
				return true;
			} else {
				Handsontable.TextCell.renderer.apply(this, arguments);
			}
			;

			if (cellProperties.readOnly === true) {
				td.className += ' readonly';
			}
			;

			if (cellProperties.align === 'center') {
				td.style.textAlign = 'center';
			}
			;
			if (cellProperties.align === 'right') {
				td.style.textAlign = 'right';
			}
			;

			if (cellProperties.class) {
				td.className += ' ' + cellProperties.class;
			}
			;

			if (cellProperties.backgroundColor) {
				td.style.backgroundColor = cellProperties.backgroundColor;
			}
			;



		}
		;



		$(document).on('click', '#inputCari', function () {
			loadDataSettingDurasiProduk();
		});

		$(document).on('change', '#inputKodeProduk', function () {
			if ($(this).val() !== '') {
				$('#inputStatusSetting').val('');
				loadDataSettingDurasiProduk();
			}
		});

		function loadDataSettingDurasiProduk() {
			$.ajax({
				url: "<?php echo site_url('master/mst_setting_durasi/loadSettingDurasiProdukOperasi') ?>",
				type: 'post',
				data: $('#inputFormPencarian').serialize(),
				dataType: 'json',
				beforeSend: function () {
					$('#loading').modal('show');
				},
				success: function (response) {
					if (response['valid'] === true) {
						$('#inputHapus').prop('disabled', false);
						$('#inputSimpan').prop('disabled', false);
						$hotSettingDurasiInstance.loadData(response['data']);
					} else {
						$('#inputHapus').prop('disabled', true);
						$('#inputSimpan').prop('disabled', true);
						$hotSettingDurasiInstance.loadData([]);
						bootbox.alert('Data tidak valid, silahkan mengulangi pencarian');
					}
				},
				complete: function () {
					$('#loading').modal('hide');
				}
			});
		}

		$(document).on('click', '#inputRefresh', function () {
			clearForm('inputFormPencarian');
			$('#inputKodeProduk').select2('val', '');
			globalDelete = [];
			$hotSettingDurasiInstance.loadData([]);
		});

		$('#inputFormContent').validate({
			submitHandler: function (form) {
				$.ajax({
					type: "POST",
					url: "<?php echo site_url('master/mst_setting_durasi/saveSettingDurasi') ?>",
					data: {
						data: $hotSettingDurasi.handsontable('getData')
					},
					dataType: 'json',
					beforeSend: function (xhr) {
						$("#loading").modal('show');
					},
					success: function (response) {
						if (response['valid'] === true) {
							if (response['sukses'] === true) {
								loadDataSettingDurasiProduk($('#inputKodeProduk').val());
								bootbox.alert('Data berhasil disimpan/diubah');
							} else {
								bootbox.alert('Data gagal disimpan/diubah');
							}
						} else if (response['valid'] === false) {
							bootbox.alert('Data tidak valid');
						} else {
							bootbox.alert('Kesalahan belum teridentifikasi, silahkan menghubungi Administrator');
						}
					},
					complete: function () {
						$("#loading").modal('hide');
					}
				});
				return false;
			}
		});

		function afterChangeSetting(chg, src) {
			if (src === 'edit') {
				if (chg) {
					if (chg[0][1] === 'nama' || chg[0][1] === 'keterangan' || chg[0][1] === 'estimasi' || chg[0][1] === 'isAktif') {
						$hotSettingDurasiInstance.setDataAtRowProp(chg[0][0], 'statusEdit', '1', 'manual');
					}
				}
				;
			}
			;
		}

		function clearForm(id) {
			$('input,select,textarea', '#' + id).not('').each(function (i) {
				if ($(this).attr('type') === 'checkbox') {
					$(this).prop('checked', false);
				}
				if ($(this).attr('type') !== 'radio' && $(this).attr('type') !== 'checkbox') {
					$(this).val('');
				}
			});
		}

	});
</script>