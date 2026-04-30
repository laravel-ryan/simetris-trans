<form id="frmPenugasanDalamRs">
	<table>
		<input type="hidden" id="hiddenKodePegawaiPenugasanDalamRs" name="hiddenKodePegawaiPenugasanDalamRs" value="">
		<input type="hidden" id="hiddenIdTransPenugasanDalamRs" name="hiddenIdTransPenugasanDalamRs" value="">
		<tr>
			<td class="standartTdWidth">Jenis Jabatan</td>
			<td>
				<select id="selectJenisJabatanPenugasanDalamRs" style="width:160px;" name="jenisJabatanPenugasanDalamRs" disabled>
					<option value="1">Panitia</option>
					<option value="2">Tim</option>
				</select>
			</td>
			<td class="standartTdWidth">Tgl. Ditetapkan SK</td>
			<td>
				<div id="dateTanggalSkPenugasanDalamRs" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width:82%;" class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalSkPenugasanDalamRs" name="tanggalSkPenugasanDalamRs" data-placement="bottom" disabled>
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
			<td class="standartTdWidth">No. SK</td>
			<td>
				<input type="text" id="inputNoSkPenugasanDalamRs" class="standartInputWidth" name="noSkPenugasanDalamRs" disabled>
			</td>
		</tr>
		<tr>
			<td class="standartTdWidth">Nama Jabatan</td>
			<td>
				<input type="text" id="inputNamaJabatanPenugasanDalamRs" class="standartInputWidth" name="namaJabatanPenugasanDalamRs" disabled>
			</td>
			<td class="standartTdWidth">Tgl. SK Mulai</td>
			<td>
				<div id="dateTanggalMulaiSkPenugasanDalamRs" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width:82%;" class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalMulaiSkPenugasanDalamRs" name="tanggalMulaiSkPenugasanDalamRs" data-placement="bottom" disabled>
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
			<td class="standartTdWidth">Dokumen SK</td>
			<td>
				<input class="standartInputWidth" type="file" id="inputFileSkPenugasanDalamRs" name="fileSkPenugasanDalamRs" accept=".pdf">
			</td>

		</tr>
		<tr>
			<td  class="standartTdWidth">Perihal</td>
			<td>
				<textarea type="text" class="standartInputWidth" style="resize:vertical;" id="textPerihalPenugasanDalamRs" name="perihalPenugasanDalamRs" rows="3" spellcheck="false"></textarea>
			</td>
			<td class="standartTdWidth">Tgl. SK Selesai</td>
			<td>
				<div id="dateTanggalSelesaiSkPenugasanDalamRs" class="input-append date standartInputWidth" style="margin-top: 0px">
					<input style="width:82%;" class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalSelesaiSkPenugasanDalamRs" name="tanggalSelesaiSkPenugasanDalamRs" data-placement="bottom" disabled>
					<span class="add-on" style="margin-top: 0px">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
			</td>
			<td class="standartTdWidth">Status Aktif</td>
			<td>
				<label class="inline">
					<input type="radio" id="radioStatusAktifYaPenugasanDalamRs" name="statusAktifPenugasanDalamRs" value="1" disabled>&nbsp;Ya
				</label>
				<label class="inline">
					<input type="radio" id="radioStatusAktifTidakPenugasanDalamRs" name="statusAktifPenugasanDalamRs" value="0" checked disabled>&nbsp;Tidak
				</label>
			</td>
			
		</tr>
		<tr>
			<td colspan="3"></td>
			<td>
				<div class="btn-group" style="padding-top: 5px;">
					<button type="button" id="btnTambahPenugasanDalamRs" class="btn btn-primary">Tambah</button>
					<button type="button" id="btnUbahPenugasanDalamRs" class="btn btn-warning" disabled>Ubah</button>
					<button type="button" id="btnSimpanPenugasanDalamRs" class="btn btn-success" disabled>Simpan</button>
					<button type="button" id="btnBatalPenugasanDalamRs" class="btn btn-danger" disabled>Batal</button>
				</div>
			</td>
		</tr>                        
	</table>
</form>
<div class="row-fluid wrapper-judul">
	<h4 class="judul">Histori Penugasan Dalam RS</h4>
</div>
<div class="span12" style="margin-left: 0px;">
	<div id="htContentPenugasanDalamRs"></div>
</div>

<script type="text/javascript">
    var hotDaftarPenugasanDalamRs = $('#htContentPenugasanDalamRs');
    var hotDaftarPenugasanDalamRsInstance;

	$(document).ready(function() {
		initHotDaftarPenugasanDalamRs();

		$(document).on('click', '#btnTambahPenugasanDalamRs', function() {
			if ($('#hiddenKodePegawai').val() != '') {
				clearForm('frmPenugasanDalamRs', '#hiddenKodePegawaiPenugasanDalamRs');
				$('#radioStatusAktifYaPenugasanDalamRs').prop('checked', false);
				$('#radioStatusAktifTidakPenugasanDalamRs').prop('checked', true);
				enableForm('frmPenugasanDalamRs');
				$('#hiddenIdTransPenugasanDalamRs').val('');
				$('#btnTambahPenugasanDalamRs').prop('disabled', true);
				$('#btnUbahPenugasanDalamRs').prop('disabled', true);
				$('#btnSimpanPenugasanDalamRs').prop('disabled', false);
				$('#btnBatalPenugasanDalamRs').prop('disabled', false);
			}
		});

		$(document).on('click', '#btnUbahPenugasanDalamRs', function() {
			enableForm('frmPenugasanDalamRs');
			$('#btnTambahPenugasanDalamRs').prop('disabled', true);
			$('#btnUbahPenugasanDalamRs').prop('disabled', true);
			$('#btnSimpanPenugasanDalamRs').prop('disabled', false);
			$('#btnBatalPenugasanDalamRs').prop('disabled', false);
		});

		$(document).on('click', '#btnBatalPenugasanDalamRs', function() {
			disableForm('frmPenugasanDalamRs');
			clearForm('frmPenugasanDalamRs', '#hiddenKodePegawaiPenugasanDalamRs');
			$('#radioStatusAktifYaPenugasanDalamRs').prop('checked', false);
			$('#radioStatusAktifTidakPenugasanDalamRs').prop('checked', true);
			$('#btnTambahPenugasanDalamRs').prop('disabled', false);
			$('#btnUbahPenugasanDalamRs').prop('disabled', true);
			$('#btnSimpanPenugasanDalamRs').prop('disabled', true);
			$('#btnBatalPenugasanDalamRs').prop('disabled', true);
		});

		$(document).on('click', '#btnSimpanPenugasanDalamRs', function() {
			ajaxSimpanPenugasanDalamRs();
		});
	})

    function initHotDaftarPenugasanDalamRs() {
        hotDaftarPenugasanDalamRs.handsontable({
            data: [],
            height: 500,
            startRows: 3,
            minRows: 0,
            currentRowClassName: 'currentRow',
            scrollH: 'auto',
            scrollV: 'auto',
            rowHeaders : true,
            className: 'htCenter',
            multiSelect: false,
            fillHandle: false,
            removeRowPlugin: true,
            enterMoves: {row: 1, col: 0},
            enterBeginsEditing: false,
            rowHeaders: true,
            dataSchema: {
                ID_PENUGASAN:'',
                JENIS_JABATAN_KODE:'',
                JENIS_JABATAN_NAMA:'',
                KODE_PEGAWAI:'',
                NAMA_FILE:'',
                NAMA_JABATAN:'',
                NO_SK:'',
                STATUS_AKTIF:'',
                TGL_MULAI:'',
                TGL_SELESAI:'',
                TGL_SK:''
            },
            colHeaders: [
                'TGL. SK',
                'JENIS JABATAN',
                'NAMA JABATAN',
                'NO. SK',
                'FILE',
                'AKTIF'
            ],
            columns: [
                {data: 'TGL_SK', width: 100, type: 'text', readOnly: true},
                {data: 'JENIS_JABATAN_NAMA', width: 130, type: 'text', readOnly: true},
                {data: 'NAMA_JABATAN', width: 300, type: 'text', readOnly: true},
                {data: 'NO_SK', width: 180, type: 'text', readOnly: true},
                {data: 'NAMA_FILE', width: 75, type: 'text', readOnly: true},
                {data: 'STATUS_AKTIF', width: 75, type: 'text', readOnly: true}
            ],
            cells: function (row, col, prop) {
                this.renderer = tabelRenderDaftarPenugasanDalamRs;
            },
            afterSelectionEnd: function (row, col, row2, col2) {
				afterSelectionEndPenugasanDalamRs(row, col, row2, col2);
			}
        });
        hotDaftarPenugasanDalamRsInstance = hotDaftarPenugasanDalamRs.handsontable('getInstance');
    };

	function tabelRenderDaftarPenugasanDalamRs(instance, td, row, col, prop, value, cellProperties) {
		Handsontable.TextCell.renderer.apply(this, arguments);
		var data = instance.getDataAtRow(row);
		if (prop == 'STATUS_AKTIF'){
			if (data.STATUS_AKTIF == '1'){
				var $icon = 'AKTIF';
				$(td).empty().append($icon);
				$(td).css({'background-color':'rgb(91, 183, 91)', 'color':'#ffffff', 'text-align': 'center'});
			} else {
				var $icon = 'TIDAK AKTIF';
				$(td).empty().append($icon);
				$(td).css({'background-color':'rgb(218, 79, 73)', 'color':'#ffffff', 'text-align': 'center'});
			}
		}
		if (prop == 'NAMA_FILE') {
			var $icon = '<i class="fa fa-lg fa-file-text-o"></i>&nbsp;Lihat';
			$(td).empty().append($icon);
			$(td).attr('onclick', 'viewSkPenugasanDalamRs(\'' + data.ID_PENUGASAN + '\')')
			$(td).css({'background-color':'rgb(91, 183, 91)', 'color':'#ffffff', 'cursor': 'pointer', 'text-align': 'center'});
			$(td).addClass('btn-warning filejabfung');
		}
	}

	function afterSelectionEndPenugasanDalamRs(row, col, row2, col2) {
		disableForm('frmPenugasanDalamRs');
		clearForm('frmPenugasanDalamRs', '#hiddenKodePegawaiPenugasanDalamRs');
		$('#btnTambahPenugasanDalamRs').prop('disabled', false);
		$('#btnUbahPenugasanDalamRs').prop('disabled', false);
		$('#btnSimpanPenugasanDalamRs').prop('disabled', true);
		$('#btnBatalPenugasanDalamRs').prop('disabled', true);
		var kodePegawai = hotDaftarPenugasanDalamRsInstance.getDataAtRowProp(row, 'KODE_PEGAWAI');
		var idPenugasan = hotDaftarPenugasanDalamRsInstance.getDataAtRowProp(row, 'ID_PENUGASAN');
		var kodeJenisJabatan = hotDaftarPenugasanDalamRsInstance.getDataAtRowProp(row, 'JENIS_JABATAN_KODE');
		var namaJabatan = hotDaftarPenugasanDalamRsInstance.getDataAtRowProp(row, 'NAMA_JABATAN');
		var tglSk = hotDaftarPenugasanDalamRsInstance.getDataAtRowProp(row, 'TGL_SK');
		var tglMulai = hotDaftarPenugasanDalamRsInstance.getDataAtRowProp(row, 'TGL_MULAI');
		var tglSelesai = hotDaftarPenugasanDalamRsInstance.getDataAtRowProp(row, 'TGL_SELESAI');
		var noSk = hotDaftarPenugasanDalamRsInstance.getDataAtRowProp(row, 'NO_SK');
		var statusAktif = hotDaftarPenugasanDalamRsInstance.getDataAtRowProp(row, 'STATUS_AKTIF');
		var perihal = hotDaftarPenugasanDalamRsInstance.getDataAtRowProp(row, 'PERIHAL');
		$('#hiddenKodePegawaiPenugasanDalamRs').val(kodePegawai);
		$('#hiddenIdTransPenugasanDalamRs').val(idPenugasan);
		$('#selectJenisJabatanPenugasanDalamRs').val(kodeJenisJabatan);
		$('#inputNamaJabatanPenugasanDalamRs').val(namaJabatan);
		$('#inputTanggalSkPenugasanDalamRs').val(tglSk);
		$('#inputTanggalMulaiSkPenugasanDalamRs').val(tglMulai);
		$('#inputTanggalSelesaiSkPenugasanDalamRs').val(tglSelesai);
		$('#inputNoSkPenugasanDalamRs').val(noSk);
		if (statusAktif == '1') {
			$('#radioStatusAktifYaPenugasanDalamRs').prop('checked', true);
			$('#radioStatusAktifTidakPenugasanDalamRs').prop('checked', false);
		} else {
			$('#radioStatusAktifYaPenugasanDalamRs').prop('checked', false);
			$('#radioStatusAktifTidakPenugasanDalamRs').prop('checked', true);
		}
		$('#textPerihalPenugasanDalamRs').val(perihal);
	}

    function ajaxHistoryPenugasanDalamRs(kodePegawai) {
		disableForm('frmPenugasanDalamRs');
		clearForm('frmPenugasanDalamRs');
		$('#radioStatusAktifYaPenugasanDalamRs').prop('checked', false);
		$('#radioStatusAktifTidakPenugasanDalamRs').prop('checked', true);
		$('#btnTambahPenugasanDalamRs').prop('disabled', false);
		$('#btnUbahPenugasanDalamRs').prop('disabled', true);
		$('#btnSimpanPenugasanDalamRs').prop('disabled', true);
		$('#btnBatalPenugasanDalamRs').prop('disabled', true);
    	if (kodePegawai != '') {
    		$('#hiddenKodePegawaiPenugasanDalamRs').val(kodePegawai);
    	} else {
    		$('#hiddenKodePegawaiPenugasanDalamRs').val('');
    	}
		hotDaftarPenugasanDalamRsInstance.updateSettings({data: []});
        $.ajax({
            url: "<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistoryPenugasanDalamRs') ?>",
            type: 'post',
            data: {kodePegawai: kodePegawai},
            dataType: 'json',
            beforeSend: function () {
                showLoadingNotification();
            },
            success: function (response) {
                if (response.status) {
                	hotDaftarPenugasanDalamRsInstance.loadData(response.dataHistoryPenugasanDalamRs);
                } else {
                }
            },
            complete: function () {
                hideLoadingNotification();
            }
        });
    }

    function ajaxSimpanPenugasanDalamRs() {
        var data = new FormData($('#frmPenugasanDalamRs')[0]);
        $.ajax({
            url: "<?php echo site_url('sdm/trans_penugasan_pegawai/simpanDataPenugasanDalamRs') ?>",
            dataType: 'json',
            type: 'POST',
            enctype: 'multipart/form-data',
            processData: false,
            contentType: false,
            cache: false,
            data: data,
            beforeSend: function (xhr) {
                showLoadingNotification();
            },
            success: function (response) {
                if (response.status) {
                	ajaxHistoryPenugasanDalamRs($('#hiddenKodePegawaiPenugasanDalamRs').val());
                } else {
                	bootbox.alert(response.msg);
                }
            },
            error: function (xhr) {
            },
            complete: function (jqXHR) {
                hideLoadingNotification();
            }
        });
    }

    function viewSkPenugasanDalamRs(idPenugasan) {
        params = 'id=' + idPenugasan;
        window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/viewSkPenugasanDalamRs'); ?>?' + params , "Preview", "width=600 height=800,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
    }
</script>