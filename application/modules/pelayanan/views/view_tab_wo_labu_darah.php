<?php
$this->load->helper('reg_rawat_inap');
// $jenisDarah dan $jenisIndikasiTransfusi di-pass dari controller Trans_permintaan::index()
?>
<style type="text/css">
	.t_fixed_header_caption .btn{
		color: #fff;
	}
	div.t_fixed_header.ui .body td.text-center{
		text-align: center;
	}
	.btn-remove-row-wo-labu-darah, .btn-remove-row-sample-wo-labu-darah{
		color: #fff;
	}
	/*    #dataWOLabuDarah input, #dataSampleWOLabuDarah input{
			padding: 4px;
			vertical-align: baseline;
			min-height: 22px;
			}*/
	#dataWOLabuDarah textarea {
		padding: 4px;
		resize: none;
		line-height: 12px;
		border: none;
		box-shadow: none;
	}
	#dataSampleWOLabuDarah button{
		min-height: 22px;
	}

	#dataWOLabuDarah input.span12, #dataWOLabuDarah select.span12, #dataWOLabuDarah textarea.span12, #dataWOLabuDarah button.span12, #dataWOLabuDarah div.span12,
	#dataWOLabuDarah input.span8, #dataWOLabuDarah select.span8, #dataWOLabuDarah button.span8, #dataWOLabuDarah div.span8,
	#dataWOLabuDarah input.span6, #dataWOLabuDarah select.span6, #dataWOLabuDarah button.span6, #dataWOLabuDarah div.span6,
	#dataWOLabuDarah input.span4, #dataWOLabuDarah select.span4, #dataWOLabuDarah button.span4, #dataWOLabuDarah div.span4
	{
		min-height: 22px;
	}

	#dataWOLabuDarah .select2-container .select2-choice {
		height: 20px !important;
		line-height: inherit;
		color: #000;
	}
	#dataWOLabuDarah .select2-container .select2-choice abbr {
		top: 3px;
	}
	#dataWOLabuDarah .select2-container .select2-choice div b {
		margin-top: -4px;
	}
	.loading-wo-labu-darah,
	.loading-sample-wo-labu-darah
	.loading-distribusi-wo-labu-darah {
		color: #9e9e9e;
		margin-left: 4px;
		margin-top: 1px;
	}
	.panel-tabel {
		width: 35%;
		float: left;
	}
	.panel-tabel2 {
		width: 65%;
		float: left;
	}
	tr.row-wo-labu-darah.active {
		background-color: #d4df85;
	}
	tr.row-wo-labu-darah.batal {
		background-color: #ff0000;
		/*background-color: #b94a48;*/
	}
	ul.myErrorClass, input.myErrorClass, textarea.myErrorClass, select.myErrorClass {
		border-width: 1px !important;
		border-style: solid !important;
		border-color: #cc0000 !important;
		background-color: #f3d8d8 !important;
		/*background-image: url(http://goo.gl/GXVcmC) !important;*/
		background-position: 50% 50% !important;
		background-repeat: repeat !important;
	}
	ul.myErrorClass input {
		color: #666 !important;
	}
	label.myErrorClass {
		color: red;
		font-size: 11px;
		position: absolute;
		display: block;
	}
	#formWoLabuDarah .popover {
		display: none;
	}
	div.select2-container.myErrorClass {
		border: 1px red solid;
		border-radius: 5px;
	}
	div.t_fixed_header .popover-content {
		padding: 9px 14px;
	}
	form#formWOLabuDarah table select.select_status_batal {
		width: 85px;
	}
	form#formWOLabuDarah table select.select_alasan_batal {
		width: 150px;
	}
	td.wo_labu_darah_is_wash input[type=checkbox] {
		margin-bottom: 8px;
	}
	.labuDarahSudahDistribusi {
		background-color: #87bd87;
	}
	.labelLabuDarahSudahDistribusi {
		color: #87bd87;
	}
</style>

<!--tabel wo labu darah utama-->
<div class="row-fluid">
	<div class="span12 well height330">
		<div class="row-fluid">
			<div class="span12">
				<form id="formWOLabuDarah">
					<input type="hidden" id="hiddenKodeGolonganDarah">
					<input type="hidden" id="hiddenKodeRhesus">
					<table id="inputTableListWOLabuDarah" class="table table-bordered">
						<thead>
							<tr>
								<th>&nbsp;</th>
								<th>Sample</th>
								<th>Tgl. & No. SPKD</th>
								<th>Ruang</th>
								<th>Residen</th>
								<th>Dokter</th>
								<th>Cito</th>
								<th>Pemeriksaan</th>
								<th>Gol. Darah</th>
								<th>Gol. Darah UPTD</th>
								<th>Jenis Darah</th>
								<!-- <th>Wash</th> is_wash-->
								<th>Qty</th>
								<th>Jml. Donor</th>
								<th>Satuan</th>
								<th>Vol.</th>
								<th>Aksi</th>
								<th>Tgl. Pakai</th>
								<th>Indikasi Transfusi</th>
								<th>Terpenuhi</th>
								<th>Distribusi</th>
								<th>Catatan</th>
								<th>Status WO</th>
								<th>Catatan UPTD</th>
								<th>Status Batal</th>
								<th>Alasan Batal</th>
								<th>Keterangan Batal</th>
								<!--<th>Keterangan Reaktif</th>-->
								<!--<th>Keterangan Diagnosa</th>-->
							</tr>
						</thead>
						<tbody id="dataWOLabuDarah">
						</tbody>
					</table>
				</form>
			</div>
		</div>
		<div class="row-fluid">
			<!--<div class="span6">-->
			<div id="panelSampel" class="panel-tabel">
				<!--<div class="">-->
				<form id="formSampleWOLabuDarah">
					<input type="hidden" id="idTransLabuDarahSample" name="idTransLabuDarahSample">
					<!--tabel sample wo labu darah utama-->
					<table id="inputTableSampleWOLabuDarah" class="table table-bordered" style="width: 100%;">
						<thead>
							<tr>
								<th>No.</th>
								<th>No. Sample</th>
								<th>Tgl. Ambil</th>
								<th>Status</th>
								<th>Cetak</th>
							</tr>
						</thead>
						<tbody id="dataSampleWOLabuDarah">
						</tbody>
					</table>
				</form>
			</div>
			<!--			</div>
			<div class="span6">-->
			<div id="panelDetailWo" class="panel-tabel2">
				<!--<div class="">-->
				<!--tabel detail wo labu darah utama-->
				<table id="tableDetailWOLabuDarah" class="table table-bordered">
					<thead>
						<tr>
							<th>No.</th>
							<th>Tgl. Cross Match</th>
							<th>Jenis Darah</th>
							<th>Hasil Cross Match</th>
							<th>Tgl. Exp</th>
							<th>No. Barcode</th>
							<th>Mayor</th>
							<th>Minor</th>
							<th>Auto Control</th>
							<th>No. Kantong</th>
							<th>Tgl. Distribusi</th>
							<th>No. Distribusi</th>
							<th>Retur</th>
						</tr>
					</thead>
					<tbody id="dataDetailWOLabuDarah">
					</tbody>
				</table>
				<table>
					<tbody>
						<tr><td>Keterangan: </td></tr>
						<tr><td><i class="fa fa-square fa-1x" aria-hidden="true" style="color: orangered;">&nbsp; Labu darah PRC atau TC sudah expired</i></td></tr>
						<tr><td><i class="fa fa-square fa-1x" aria-hidden="true" style="color: orange;">&nbsp; Labu darah akan expired kurang dari 24 jam (PRC) atau 12 jam (TC)</i></td></tr>
						<tr><td><i class="fa fa-square fa-1x labelLabuDarahSudahDistribusi" aria-hidden="true">&nbsp; Labu darah sudah didistribusikan</i></td></tr>
					</tbody>
				</table>
			</div>
			<!--</div>-->
		</div>
	</div>
</div>

<script language="javascript">
	var new_row_number = 0,
			new_row_sample_number = 0,
			incremented_instance_number = 1,
			arrDeleteWoLabuDarahId = []
			;
	var from = '';
	var idLabuDipilih = '';

	//fix table list wo
	$(document).ready(function () {
		$('#inputTableListWOLabuDarah').fixheadertable({
			caption: '<div class="btn-group pull-left"><button type="button" class="btn btn-primary" id="btnTambahWOLabuDarah"><i class="fa fa-plus" disabled></i>&nbsp;Tambah</button><button type="button" class="btn btn-success" id="btnSimpanWOLabuDarah"><i class="fa fa-floppy-o"></i>&nbsp;Simpan</button></div><div class="pull-left loading-wo-labu-darah"><i id="loading_wo_labu_darah" class="fa fa-cog fa-lg"></i>&nbsp;<span id="message_wo_labu_darah" class="hide">Memproses...</span></div><div class="table-input-wo-labu-darah">INFORMASI WORK ORDER LABU DARAH</div>',
			showhide: false,
			height: 220,
			colratio: [40, 110, 140, 40, 50, 160, 110, 90, 100, 100, 120, /*50,is_wash*/ 45, 60, 60, 45, 40, 110, 110, 50, 50, 130, 70, 130, 60, 120, 130]
		});

		$('#inputTableSampleWOLabuDarah').fixheadertable({
			caption: '<div class="btn-group pull-left"><button type="button" class="btn btn-primary" id="btnTambahSampleWOLabuDarah" disabled><i class="fa fa-plus"></i>&nbsp;Tambah</button><button type="button" class="btn btn-success" id="btnSimpanSampleWOLabuDarah" disabled><i class="fa fa-floppy-o"></i>&nbsp;Simpan</button></div><div class="pull-left loading-sample-wo-labu-darah"><i id="loading_sample_wo_labu_darah" class="fa fa-cog fa-lg"></i>&nbsp;<span id="message_sample_wo_labu_darah" class="hide">Proses...</span></div><div class="table-input-sample-wo-labu-darah">SAMPLE WORK ORDER LABU DARAH</div>',
			showhide: false,
			height: 140,
			colratio: [40, 80, 120, 90, 60]
		});

		$('#tableDetailWOLabuDarah').fixheadertable({
			caption: '<div class="pull-left loading-distribusi-wo-labu-darah"><i id="loading_distribusi_wo_labu_darah" class="fa fa-cog fa-lg"></i>&nbsp;<span id="message_distribusi_wo_labu_darah" class="hide">Proses...</span></div><div>DETAIL WORK ORDER LABU DARAH</div>',
			showhide: false,
			height: 140,
			colratio: [40, 120, 130, 130, 120, 100, 75, 75, 85, 100, 120, 100, 100]
		});

		$('#btnTambahWOLabuDarah').on('click', function () {
			addNewRowWOLabuDarah();
			$('table#inputTableListWOLabuDarah tr:last td:eq(1)').find('input[id^="input_wo_labu_darah_tgl_wo"]').focus();
		});

		$('#btnTambahSampleWOLabuDarah').on('click', function () {
			addNewRowSampleWOLabuDarah();
		});

		$('#btnSimpanWOLabuDarah').on('click', function () {
			$(this).prop('disabled', true);
			var validFormWOLabuDarah = $("#formWOLabuDarah").validate({
				ignore: [], //to include select2
				onkeyup: false,
				errorClass: "myErrorClass",
				//put error message behind each form element
				errorPlacement: function (error, element) {
					var elem = $(element);
					// error.insertAfter(element);
				},
				//When there is an error normally you just add the class to the element.
				// But in the case of select2s you must add it to a UL to make it visible.
				// The select element, which would otherwise get the class, is hidden from
				// view.
				highlight: function (element, errorClass, validClass) {
					var elem = $(element);
					if (elem.hasClass("select2-offscreen")) {
						$("#s2id_" + elem.attr("id")).addClass(errorClass);
					} else {
						elem.addClass(errorClass);
					}
				},
				//When removing make the same adjustments as when adding
				unhighlight: function (element, errorClass, validClass) {
					var elem = $(element);
					if (elem.hasClass("select2-offscreen")) {
						$("#s2id_" + elem.attr("id")).removeClass(errorClass);
					} else {
						elem.removeClass(errorClass);
					}
				}
			});
			if (validFormWOLabuDarah.form()) {
				saveWOLabuDarah();
			} else {
				$(this).prop('disabled', false);
			}
		});

		$('#btnSimpanSampleWOLabuDarah').on('click', function () {
			$(this).prop('disabled', true);
			var validFormSampleWOLabuDarah = $("#formSampleWOLabuDarah").validate({
				ignore: [], //to include select2
				onkeyup: false,
				errorClass: "myErrorClass",
				//put error message behind each form element
				errorPlacement: function (error, element) {
					var elem = $(element);
					// error.insertAfter(element);
				},
				//When there is an error normally you just add the class to the element.
				// But in the case of select2s you must add it to a UL to make it visible.
				// The select element, which would otherwise get the class, is hidden from
				// view.
				highlight: function (element, errorClass, validClass) {
					var elem = $(element);
					if (elem.hasClass("select2-offscreen")) {
						$("#s2id_" + elem.attr("id")).addClass(errorClass);
					} else {
						elem.addClass(errorClass);
					}
				},
				//When removing make the same adjustments as when adding
				unhighlight: function (element, errorClass, validClass) {
					var elem = $(element);
					if (elem.hasClass("select2-offscreen")) {
						$("#s2id_" + elem.attr("id")).removeClass(errorClass);
					} else {
						elem.removeClass(errorClass);
					}
				}
			});
			if (validFormSampleWOLabuDarah.form()) {
				saveSampleWOLabuDarah();
			} else {
				$(this).prop('disabled', false);
			}
		});

		//fungsi format tanggal tindakan
		$(document).on('focus', '.wo_labu_darah_tanggal', function () {
			$(this).inputmask("d-m-y", {"placeholder": "dd-mm-yyyy"});
		});

		//fungsi format jam tindakan
		$(document).on('focus', '.wo_labu_darah_jam', function () {
			$(this).inputmask("99:99", {"placeholder": "hh:mm"});
		});

		//fungsi format tanggal tindakan
		$(document).on('focus', '.wo_labu_darah_tanggal_pakai', function () {
			$(this).inputmask("d-m-y", {"placeholder": "dd-mm-yyyy"});
		});

		//fungsi format jam tindakan
		$(document).on('focus', '.wo_labu_darah_jam_pakai', function () {
			$(this).inputmask("99:99", {"placeholder": "hh:mm"});
		});
		//fungsi format integer positif
		$(document).on('focus', '.input-integer-post', function () {
			$(this).inputmask({"mask": "9", "repeat": 3, "greedy": false});
		});

		$(document)
				.on('focus.autoExpand', 'textarea.autoExpand', function () {
					var savedValue = this.value;
					this.value = '';
					this.baseScrollHeight = this.scrollHeight;
					this.value = savedValue;
				})
				.on('input.autoExpand', 'textarea.autoExpand', function () {
					var minRows = this.getAttribute('data-min-rows') | 0, rows;
					this.rows = minRows;
					rows = Math.ceil((this.scrollHeight - this.baseScrollHeight) / 17);
					this.rows = minRows + rows;
				});

		$(document).on('click', '.btnTambahJenisDarah', function () {
			var $this = $(this)
					, currentTr = $this.closest('tr')
					, referenceTd = currentTr.find('td[id^="cell_wo_labu_darah_jenis_darah"]')
					//, inputElm = referenceTd.find('input[name^="input_wo_labu_darah_jumlah_permintaan"]')
					, rowGroup = referenceTd.prop('id').match(/\d+/g)
					;
			var noWoLabu = referenceTd.find('input[name^="input_wo_labu_darah_no_wo_labu"]').val();

			var param = {
				noWoLabu: noWoLabu,
				new: '1'
			};

			addNewRowJenisDarah(rowGroup, param);

			currentTr.find('td:eq(7)').find('[id^="input_wo_labu_darah_jenis_darah"]').focus();
		});

		$(document).on('click', '.btnHapusJenisDarah', function () {
			var $this = $(this);
			removeNewRowJenisDarah($this);
		});

		$(document).on('change', 'select[name^=input_wo_labu_darah_jenis_darah]', function () {
			var $this = $(this)
				, selectedVal = $this.val()
				, currentTr = $this.closest('tr')
				, referenceTd = currentTr.find('td[id^="cell_wo_labu_darah_jenis_darah"]')
				// , referenceTdIsWash = currentTr.find('td[id^="cell_wo_labu_darah_is_wash"]') //is_wash
				, selectsElm = referenceTd.find('select[name^=input_wo_labu_darah_jenis_darah]')
				;

			if (selectedVal) {

				// validasi tidak boleh ada option jenis darah yg sama dalam satu WO
				var optionAvailable = true;
				selectsElm.not($this).each(function (i, elm) {
					if ($(elm).val() == selectedVal) {
						optionAvailable = false;

						return false;
					}
				});

				if (!optionAvailable) {
					$this.val('');
					bootbox.alert("Jenis komponen darah tidak dapat dipilih karena sudah dipilih pada baris yang lain.", function () {
						$this.focus();
					});
				} else {
					// validasi disable/enable isWash
					// var tmpElmIndex = 0;
					// selectsElm.each(function (i, elm) {
					// 	if ($(elm).get(0) == $this.get(0)) {
					// 		tmpElmIndex = i;

					// 		return false;
					// 	}
					// });

					// var disableIsWash = true;
					// var checkboxElm = referenceTdIsWash.find('input:checkbox[name^=input_wo_labu_darah_is_wash]').eq(tmpElmIndex);
					// if ($this.find('option:selected').data('kodeWash')) {
					// 	disableIsWash = false;
					// } else {
					// 	checkboxElm.prop('checked', false);
					// }
					// checkboxElm.prop({disabled: disableIsWash}); //is_wash
				}
			}
		});

		$(document).on('change', '.select_status_batal', function () {
			var $this = $(this)
					, currentTr = $this.closest('tr')
					, elmAlasanBatal = currentTr.find('[id^="cell_wo_labu_darah_alasan_batal"] select')
					, elmKeteranganBatal = currentTr.find('[id^="cell_wo_labu_darah_keterangan_batal"] textarea')
					;

			if ($this.val() == '1') {
				elmAlasanBatal.prop('disabled', false);
				elmAlasanBatal.prop('required', true);
				elmKeteranganBatal.prop('disabled', false);
				elmKeteranganBatal.prop('required', true);

			} else {
				elmAlasanBatal.val('');
				elmKeteranganBatal.val('');
				elmAlasanBatal.prop('disabled', true);
				elmAlasanBatal.prop('required', false);
				elmKeteranganBatal.prop('disabled', true);
				elmKeteranganBatal.prop('required', false);
			}
		});

		$(document).on('change', 'select[name^=input_wo_labu_darah_satuan]', function () {
			var $this = $(this)
				,selectedVal = $this.val()
				,thisClass = $this.attr('class')
				,splittedClass = thisClass.split(' ')
				,currentTr = $this.closest('tr')
				,referenceTd = currentTr.find('td[id^="cell_wo_labu_darah_volume"]')
				,inputElms = referenceTd.find('input[name^=input_wo_labu_darah_volume]');
			// console.log(splittedClass[0]);
			// console.log(inputElms.hasClass('splittedClass[0]'));
			inputElms.each(function (i, elm) {
				if ($(elm).hasClass(splittedClass[0])) {
					if (selectedVal == '2') {
						$(elm).prop('disabled', false);
						$(elm).prop('required', true);
					} else {
						$(elm).val('1');
						$(elm).val('');
						$(elm).prop('required', false);
						$(elm).prop('disabled', true);
					}
				}
			});
		});

		$(document).on('change', 'input[name^=input_wo_labu_darah_tgl_wo]', function() {
			var splitted_tgl_wo = $(this).val().split('-');
			var inputDate = new Date(splitted_tgl_wo[2], splitted_tgl_wo[1] - 1, splitted_tgl_wo[0], 0, 0, 0, 0);
			var nowString = getServerDate();
			var splitted_now = nowString.split('-');
			var nowDate = new Date(splitted_now[2], splitted_now[1] - 1, splitted_now[0], 0, 0, 0, 0);
			// $(this).val(splitted_tgl_wo[0]);
			console.log(inputDate);
			console.log(nowDate);
			if (+inputDate == +nowDate) {
				// console.log('sama');
			} else if (inputDate < nowDate) {
				// console.log('input kurang dari sekarang');
				alert('Tanggal yang dimasukkan telah terlewat. Harap masukkan tanggal yang sesuai.')
				$(this).val(nowString);
			} else if (inputDate > nowDate) {
				// console.log('input lebih dari sekarang');
			} else {
				// console.log('tidak ditentukan');
			}
		});

		$(document).on('change', 'input[name^=input_wo_labu_darah_tgl_pakai]', function() {
			var splitted_tgl_wo = $(this).val().split('-');
			var inputDate = new Date(splitted_tgl_wo[2], splitted_tgl_wo[1] - 1, splitted_tgl_wo[0], 0, 0, 0, 0);
			var nowString = getServerDate();
			var splitted_now = nowString.split('-');
			var nowDate = new Date(splitted_now[2], splitted_now[1] - 1, splitted_now[0], 0, 0, 0, 0);
			if (+inputDate == +nowDate) {
				// console.log('sama');
			} else if (inputDate < nowDate) {
				// console.log('input kurang dari sekarang');
				alert('Tanggal yang dimasukkan telah terlewat. Harap masukkan tanggal yang sesuai.')
				// $(this).val(nowString);
				$(this).val('');
			} else if (inputDate > nowDate) {
				// console.log('input lebih dari sekarang');
			} else {
				// console.log('tidak ditentukan');
			}
		});

		$(document).on('change', 'input[name^=input_wo_labu_darah_is_residen]', function () {
			var $this = $(this)
					, rowNumId = $this.prop('id').match(/\d+/);
			$('#input_wo_labu_darah_dokter' + rowNumId).select2("data", {id: "0", text: ""});
			if ($this.is(':checked')) {
				$('#input_wo_labu_darah_dokter' + rowNumId).val("");
				var selectData = $('#input_wo_labu_darah_dokter' + rowNumId).select2('data');
				console.log(selectData);
				if (selectData && !selectData.id) {
					$('#input_wo_labu_darah_nama_residen_manual' + rowNumId).val(selectData.text);
				}
			} else {
				$('#input_wo_labu_darah_dokter' + rowNumId).val("");
				$('#input_wo_labu_darah_dokter' + rowNumId).prop("required", true);
			}
		});

		$(document).on('change', 'input[name^=input_wo_labu_darah_dokter]', function () {
			var $this = $(this)
					, rowNumId = $this.prop('id').match(/\d+/);
			var selectData = $('#input_wo_labu_darah_dokter' + rowNumId).select2('data');
			console.log(selectData);
			if ($('#input_wo_labu_darah_is_residen' + rowNumId).prop("checked") == false) {
				$('#input_wo_labu_darah_dokter' + rowNumId).prop("required", true);
				$('#input_wo_labu_darah_nama_residen_manual' + rowNumId).removeAttr("required");
			} else {
				$('#input_wo_labu_darah_dokter' + rowNumId).select2("data", {id: selectData.id, text: selectData.text});
				if (selectData && selectData.id) {
					$('#input_wo_labu_darah_dokter' + rowNumId).prop("required", true);
					$('#input_wo_labu_darah_nama_residen_manual' + rowNumId).removeAttr("required");
					$('#input_wo_labu_darah_nama_residen_manual' + rowNumId).val(selectData.text);
				} else {
					$('#input_wo_labu_darah_dokter' + rowNumId).removeAttr("required");
					$('#input_wo_labu_darah_nama_residen_manual' + rowNumId).prop("required", true);
					$('#input_wo_labu_darah_nama_residen_manual' + rowNumId).val(selectData.text);
				}
			}
		});

	}); // end of document ready

	function generateSelectJenisDarah(row_number, instance_number, row_type) {

		var jenisDarah = <?php echo!empty($jenisDarah) ? json_encode($jenisDarah) : 'null' ?>;
		if (typeof row_type === 'undefined') {
			row_type = 'parent';
		}

		var row_id = '';
		switch (row_type) {
			case 'parent':
				row_id = row_number;
				break;
			case 'child':
				row_id = row_number + '_' + instance_number;
				break;
			default:
				row_id = row_number;
				break;
		}

		var option = '<select id="input_wo_labu_darah_jenis_darah' + row_id + '" class="wo_labu_darah_jenis_darah_instance' + instance_number + ' span12" name="input_wo_labu_darah_jenis_darah[' + row_number + '][]" value="" required>';
		for (var i = 0; i < jenisDarah.length; i++) {
			var kodeWash = '';
			if (jenisDarah[i]['KODE_WASH']) {
				kodeWash = jenisDarah[i]['KODE_WASH'];
			}
			option += '<option value="' + jenisDarah[i]['KODE'] + '" data-kode-wash="' + kodeWash + '">' + jenisDarah[i]['NAMA'] + '</option>';
		}
		option += '</select>';
		return option;
	}
	function generateSelectJenisIndikasiTransfusi(row_number, instance_number, row_type) {

		var jenisIndikasiTransfusi = <?php echo!empty($jenisIndikasiTransfusi) ? json_encode($jenisIndikasiTransfusi) : 'null' ?>;
		if (typeof row_type === 'undefined') {
			row_type = 'parent';
		}

		var row_id = '';
		switch (row_type) {
			case 'parent':
				row_id = row_number;
				break;
			case 'child':
				row_id = row_number + '_' + instance_number;
				break;
			default:
				row_id = row_number;
				break;
		}

		var option = '<select id="input_wo_labu_darah_jenis_indikasi_transfusi' + row_id + '" class="wo_labu_darah_jenis_indikasi_transfusi_instance' + instance_number + ' span12 wo_labu_darah_jenis_darah_instance' + incremented_instance_number + '" name="input_wo_labu_darah_jenis_indikasi_transfusi[' + row_number + '][]" value="">';
		option += '<option value="">...</option>';
		for (var i = 0; i < jenisIndikasiTransfusi.length; i++) {
			option += '<option value="' + jenisIndikasiTransfusi[i]['id'] + '" >' + jenisIndikasiTransfusi[i]['text'] + '</option>';
		}
		option += '</select>';
		// $('#input_wo_labu_darah_jenis_indikasi_transfusi' + row_id).val('');
		return option;
	}
	function generateSatuan(row_number, instance_number, row_type) {
		if (typeof row_type === 'undefined') {
			row_type = 'parent';
		}

		var row_id = '';
		switch (row_type) {
			case 'parent':
				row_id = row_number;
				break;
			case 'child':
				row_id = row_number + '_' + instance_number;
				break;
			default:
				row_id = row_number;
				break;
		}

		var option = '<select id="input_wo_labu_darah_satuan' + row_id + '" class="wo_labu_darah_jenis_darah_instance' + instance_number + ' span12" name="input_wo_labu_darah_satuan[' + row_number + '][]" value="">';
		option += '<option value="">...</option>';
		option += '<option value="1" selected>Kolf</option>';
		option += '<option value="2">ml</option>';
		option += '</select>';
		return option;
	}

	//part wo labu darah
	function addNewRowWOLabuDarah(param) {
		new_row_number++;
		var rowWOLabuDarah = '<tr id="row' + new_row_number + '" class="row-wo-labu-darah">';
		rowWOLabuDarah += '<td class="text-center" id="deleteButtonCell' + new_row_number + '"><button type="button" class="btn btn-danger btn-remove-row-wo-labu-darah span12" onclick="$(this).closest(\'tr\').remove();"><i class="fa fa-trash-o"></i></button></td>';
		rowWOLabuDarah += '<td><button type="button" id="sampleDetailButton' + new_row_number + '" onclick="showDetailSampleWOLabuDarah($(\'#input_wo_labu_darah_id' + new_row_number + '\').val(),' + new_row_number + ')" class="btn btn-info span12 alwaysEnable">' + ((from == 'trans_permintaan') ? 'Sample & Detail' : 'Detail WO') + '</button><p><button type="button" id="cetakSpkdButton' + new_row_number + '" onclick="cetakSpkd($(\'#input_wo_labu_darah_no_wo_labu' + new_row_number + '\').val(),' + new_row_number + ')" class="btn btn-warning span12 alwaysEnable">SPKD</button><p><button type="button" id="ambilDarahButton' + new_row_number + '" onclick="bukaModalAmbilDarah($(\'#input_wo_labu_darah_id' + new_row_number + '\').val(),' + new_row_number + ')" class="btn btn-success span12 alwaysEnable">Ambil Darah</button>  </td>';
		rowWOLabuDarah += '<td><input type="text" id="input_wo_labu_darah_tgl_wo' + new_row_number + '" name="input_wo_labu_darah_tgl_wo[' + new_row_number + '][]" class="span8 wo_labu_darah_tanggal" placeholder="dd-mm-yyyy" required><input type="text" id="input_wo_labu_darah_jam_wo' + new_row_number + '" name="input_wo_labu_darah_jam_wo[' + new_row_number + '][]" class="span4 wo_labu_darah_jam" placeholder="hh:ii" required><p><input type="text" id="input_wo_labu_darah_no_permintaan' + new_row_number + '" name="input_wo_labu_darah_no_permintaan[' + new_row_number + '][]" class="span12 input_wo_labu_darah_no_permintaan"></td>';
		rowWOLabuDarah += '<td><input type="hidden" id="input_wo_labu_darah_ruang' + new_row_number + '" name="input_wo_labu_darah_ruang[' + new_row_number + '][]" class="span12" disabled><input type="hidden" id="input_wo_labu_darah_trans_ruang_rawat_id' + new_row_number + '" name="input_wo_labu_darah_trans_ruang_rawat_id[' + new_row_number + '][]"></td>';
		rowWOLabuDarah += '<td class="text-center"><input type="checkbox" id="input_wo_labu_darah_is_residen' + new_row_number + '" name="input_wo_labu_darah_is_residen[' + new_row_number + '][]" class="" value="1"></td>';
		rowWOLabuDarah += '<td>';
		// default value "input_wo_labu_darah_dokter" perlu diisi agar trigger on change bs berjalan ketika input nama residen secara manual 
		rowWOLabuDarah += '<input type="hidden" id="input_wo_labu_darah_dokter' + new_row_number + '" name="input_wo_labu_darah_dokter[' + new_row_number + '][]" class="span12" value="0" required>';
		rowWOLabuDarah += '<input type="hidden" id="input_wo_labu_darah_nama_residen_manual' + new_row_number + '" name="input_wo_labu_darah_nama_residen_manual[' + new_row_number + '][]" class="">';
		rowWOLabuDarah += '</td>';
		// rowWOLabuDarah += '<td class="text-center"><input type="checkbox" id="input_wo_labu_darah_is_cito' + new_row_number + '" name="input_wo_labu_darah_is_cito[' + new_row_number + '][]" class="" value="1"></td>';
		rowWOLabuDarah += '<td class="text-center"><select id="input_wo_labu_darah_is_cito' + new_row_number + '" name="input_wo_labu_darah_is_cito[' + new_row_number + '][]" class="span12">'
		+ '<option value="">---</option>'
		+ '<option value="1">Cito dengan Crossmatch</option>'
		+ '<option value="2">Cito Tanpa Crossmatch</option>'
		+ '</select>'
		+ '</td>';
		let opt_pemeriksaan = '<?php if(!empty(LIST_PEMERIKSAAN_WO_LABU_DARAH)) {
			foreach(LIST_PEMERIKSAAN_WO_LABU_DARAH as $key => $val) {
				echo '<option value="' . $key . '">';
				echo $val;
				echo '</option>';
			}
		} else {
			echo '';
		} ?>';
		rowWOLabuDarah += '<td><select class="span12" id="input_wo_labu_darah_pemeriksaan' + new_row_number + '" name="input_wo_labu_darah_pemeriksaan[' + new_row_number + '][]"><option value="">---</option>' + opt_pemeriksaan + '</select></td>';
		rowWOLabuDarah += '<td>';
		// rowWOLabuDarah += '<select class="span12" id="input_wo_labu_darah_goldar' + new_row_number + '" name="input_wo_labu_darah_goldar[' + new_row_number + '][]"><option value="">---</option><option value="5">Tidak Tahu</option><option value="1">A</option><option value="3">AB</option><option value="2">B</option><option value="4">O</option></select>';
		rowWOLabuDarah += generateSelectGolonganDarah('input_wo_labu_darah_goldar[' + new_row_number + '][]', 'input_wo_labu_darah_goldar' + new_row_number + '', 'span12');
		rowWOLabuDarah += '<p><select class="span12" id="input_wo_labu_darah_rhesus' + new_row_number + '" name="input_wo_labu_darah_rhesus[' + new_row_number + '][]"><option value="">---</option><option value="1">Positif</option><option value="2">Negatif</option></select></td>';
		rowWOLabuDarah += '<td>';
		// rowWOLabuDarah += '<select class="span12" id="input_wo_labu_darah_goldar_uptd' + new_row_number + '" name="input_wo_labu_darah_goldar_uptd[' + new_row_number + '][]"><option value="">---</option><option value="5">Tidak Tahu</option><option value="1">A</option><option value="3">AB</option><option value="2">B</option><option value="4">O</option></select>';
		rowWOLabuDarah += generateSelectGolonganDarah('input_wo_labu_darah_goldar_uptd[' + new_row_number + '][]', 'input_wo_labu_darah_goldar_uptd' + new_row_number + '', 'span12');
		rowWOLabuDarah += '<p><select class="span12" id="input_wo_labu_darah_rhesus_uptd' + new_row_number + '" name="input_wo_labu_darah_rhesus_uptd[' + new_row_number + '][]"><option value="">---</option><option value="1">Positif</option><option value="2">Negatif</option></select></td>';

		var elmNoWoLabu = '<input type="hidden" id="input_wo_labu_darah_no_wo_labu' + new_row_number + '" name="input_wo_labu_darah_no_wo_labu[' + new_row_number + '][]">';
		rowWOLabuDarah += '<td id="cell_wo_labu_darah_jenis_darah' + new_row_number + '">' + generateSelectJenisDarah(new_row_number, incremented_instance_number) + '<input id="input_wo_labu_darah_id' + new_row_number + '" type="hidden" name="input_wo_labu_darah_id[' + new_row_number + '][]">' + elmNoWoLabu + '</td>';
		// rowWOLabuDarah += '<td id="cell_wo_labu_darah_is_wash' + new_row_number + '" class="text-center wo_labu_darah_is_wash"><input type="checkbox" id="input_wo_labu_darah_is_wash' + new_row_number + '" name="input_wo_labu_darah_is_wash[' + new_row_number + '][]" class="wo_labu_darah_jenis_darah_instance' + incremented_instance_number + '" value="1"></td>'; //is_wash
		rowWOLabuDarah += '<td id="cell_wo_labu_darah_jumlah_permintaan' + new_row_number + '"><input type="text" id="input_wo_labu_darah_jumlah_permintaan' + new_row_number + '" name="input_wo_labu_darah_jumlah_permintaan[' + new_row_number + '][]" class="span12 input-integer-post text-center" required></td>';
		rowWOLabuDarah += '<td id="cell_wo_labu_darah_jumlah_donor_pengganti' + new_row_number + '"><input type="text" id="input_wo_labu_darah_jumlah_donor_pengganti' + new_row_number + '" name="input_wo_labu_darah_jumlah_donor_pengganti[' + new_row_number + '][]" class="span12 text-center" readonly></td>';

		rowWOLabuDarah += '<td id="cell_wo_labu_darah_satuan' + new_row_number + '">' + generateSatuan(new_row_number, incremented_instance_number) + '</td>';
		rowWOLabuDarah += '<td id="cell_wo_labu_darah_volume' + new_row_number + '"><input type="text" id="input_wo_labu_darah_volume' + new_row_number + '" name="input_wo_labu_darah_volume[' + new_row_number + '][]" class="span12 input-integer-post wo_labu_darah_jenis_darah_instance' + incremented_instance_number + '" disabled></td>';

		rowWOLabuDarah += '<td id="cell_wo_labu_darah_aksi_jenis_darah' + new_row_number + '"><button type="button" class="btn btn-success span12 btnTambahJenisDarah"><i class="fa fa-plus"></i></button></td>';
		rowWOLabuDarah += '<td id="cell_wo_labu_darah_tgl_pakai' + new_row_number + '"><input type="text" id="input_wo_labu_darah_tgl_pakai' + new_row_number + '" name="input_wo_labu_darah_tgl_pakai[' + new_row_number + '][]" class="span8 wo_labu_darah_tanggal_pakai" placeholder="dd-mm-yyyy"><input type="text" id="input_wo_labu_darah_jam_pakai' + new_row_number + '" name="input_wo_labu_darah_jam_pakai[' + new_row_number + '][]" class="span4 wo_labu_darah_jam_pakai" placeholder="hh:mm"></td>';
		rowWOLabuDarah += '<td id="cell_wo_labu_darah_jenis_indikasi_transfusi' + new_row_number + '">' + generateSelectJenisIndikasiTransfusi(new_row_number, incremented_instance_number) + '</td>';

		rowWOLabuDarah += '<td id="cell_wo_labu_darah_jumlah_terpenuhi' + new_row_number + '"><input type="text" id="input_wo_labu_darah_jumlah_terpenuhi' + new_row_number + '" name="input_wo_labu_darah_jumlah_terpenuhi[' + new_row_number + '][]" class="span12 input-integer-post" disabled></td>';
		rowWOLabuDarah += '<td id="cell_wo_labu_darah_jumlah_distribusi' + new_row_number + '"><input type="text" id="input_wo_labu_darah_jumlah_distribusi' + new_row_number + '" name="input_wo_labu_darah_jumlah_distribusi[' + new_row_number + '][]" class="span12 input-integer-post" disabled></td>';

		rowWOLabuDarah += '<td id="cell_wo_labu_darah_keterangan_permintaan' + new_row_number + '"><textarea spellcheck="false" id="input_wo_labu_darah_keterangan_permintaan' + new_row_number + '" name="input_wo_labu_darah_keterangan_permintaan[' + new_row_number + '][]" class="autoExpand span12 input_wo_labu_darah_keterangan_permintaan" rows="3" data-min-rows="1"></textarea></td>';
		rowWOLabuDarah += '<td id="info_wo_labu_darah_status_verif' + new_row_number + '"></td>';
		rowWOLabuDarah += '<td id="cell_wo_labu_darah_keterangan_uptd' + new_row_number + '"><textarea spellcheck="false" id="input_wo_labu_darah_keterangan_uptd' + new_row_number + '" name="input_wo_labu_darah_keterangan_uptd[' + new_row_number + '][]" class="autoExpand span12 input_wo_labu_darah_keterangan_uptd" rows="3" data-min-rows="1"></textarea></td>';
		rowWOLabuDarah += '<td><select id="input_wo_labu_darah_status_batal' + new_row_number + '" name="input_wo_labu_darah_status_batal[' + new_row_number + '][]" class="select_status_batal"><option value="0">Tidak</option><option value="1">Ya</option></select></td>';
		rowWOLabuDarah += '<td id="cell_wo_labu_darah_alasan_batal' + new_row_number + '"><select id="input_wo_labu_darah_alasan_batal' + new_row_number + '" name="input_wo_labu_darah_alasan_batal[' + new_row_number + '][]" class="select_alasan_batal" disabled>' + generateOptionAlasanBatalWoLabuDarah() + '</select></td>';
		rowWOLabuDarah += '<td id="cell_wo_labu_darah_keterangan_batal' + new_row_number + '"><textarea spellcheck="false" id="input_wo_labu_darah_keterangan_batal' + new_row_number + '" name="input_wo_labu_darah_keterangan_batal[' + new_row_number + '][]" class="autoExpand span12" rows="1" data-min-rows="1" disabled></textarea></td>';
		// rowWOLabuDarah += '<td><textarea spellcheck="false" id="input_wo_labu_darah_keterangan_diagnosa'+new_row_number+'" name="input_wo_labu_darah_keterangan_diagnosa['+new_row_number+'][]" class="autoExpand span12" rows="1" data-min-rows="1"></textarea></td>';
		rowWOLabuDarah += '</tr>';
		$("#dataWOLabuDarah").append(rowWOLabuDarah);
		wo_labu_darah_add_row_callback(new_row_number, param);
	}

	function addNewRowJenisDarah(row_number, param) {
		incremented_instance_number++;
		var tempTanggal = ''; //getServerDate();
		var tempJam = ''; //getServerTime().substring(0, 5);

		var select_jenis_darah = '<br class="wo_labu_darah_jenis_darah_instance' + incremented_instance_number + '">' + generateSelectJenisDarah(row_number, incremented_instance_number, 'child');
		var select_jenis_indikasi_transfusi = '<br class="wo_labu_darah_jenis_darah_instance' + incremented_instance_number + '">' + generateSelectJenisIndikasiTransfusi(row_number, incremented_instance_number, 'child');
		var hiddenTrIdChild = '<input id="input_wo_labu_darah_id' + row_number + '_' + incremented_instance_number + '" type="hidden" name="input_wo_labu_darah_id[' + row_number + '][]">';
		var elmNoWoLabu = '<input type="hidden" id="input_wo_labu_darah_no_wo_labu' + row_number + '_' + incremented_instance_number + '" name="input_wo_labu_darah_no_wo_labu[' + row_number + '][]">';
		// var field_is_wash = '<br class="wo_labu_darah_jenis_darah_instance' + incremented_instance_number + '"><input type="hidden" name="input_wo_labu_darah_is_wash[' + row_number + '][]" class="wo_labu_darah_jenis_darah_instance' + incremented_instance_number + '" value="0">'; // tricky way to set default value of isWash checkbox
		// field_is_wash += '<input type="checkbox" name="input_wo_labu_darah_is_wash[' + row_number + '][]" class="wo_labu_darah_jenis_darah_instance' + incremented_instance_number + '" value="1">'; //is_wash
		var field_jumlah_permintaan = '<br class="wo_labu_darah_jenis_darah_instance' + incremented_instance_number + '"><input type="text" name="input_wo_labu_darah_jumlah_permintaan[' + row_number + '][]" class="span12 input-integer-post text-center wo_labu_darah_jenis_darah_instance' + incremented_instance_number + '">';
		var field_jumlah_donor_pengganti = '<br class="wo_labu_darah_jenis_darah_instance' + incremented_instance_number + '"><input type="text" name="input_wo_labu_darah_jumlah_donor_pengganti[' + row_number + '][]" class="span12 input-integer-post text-center wo_labu_darah_jenis_darah_instance' + incremented_instance_number + '" readonly>';

		var field_satuan = '<br class="wo_labu_darah_jenis_darah_instance' + incremented_instance_number + '">' + generateSatuan(row_number, incremented_instance_number, 'child');
		var field_volume = '<br class="wo_labu_darah_jenis_darah_instance' + incremented_instance_number + '"><input type="text" name="input_wo_labu_darah_volume[' + row_number + '][]" class="span12 input-integer-post wo_labu_darah_jenis_darah_instance' + incremented_instance_number + '">';

		var field_tanggal_pakai = '<br class="wo_labu_darah_jenis_darah_instance' + incremented_instance_number + '"><input type="text" name="input_wo_labu_darah_tgl_pakai[' + row_number + '][]" class="span8 wo_labu_darah_tanggal_pakai wo_labu_darah_jenis_darah_instance' + incremented_instance_number + '" placeholder="dd-mm-yyyy" value="' + tempTanggal + '"><input type="text" name="input_wo_labu_darah_jam_pakai[' + row_number + '][]" class="span4 wo_labu_darah_jam_pakai wo_labu_darah_jenis_darah_instanceB' + incremented_instance_number + '" placeholder="hh:mm" value="' + tempJam + '">';
		var field_jumlah_terpenuhi = '<br class="wo_labu_darah_jenis_darah_instance' + incremented_instance_number + '"><input type="text" name="input_wo_labu_darah_jumlah_terpenuhi[' + row_number + '][]" class="span12 input-integer-post wo_labu_darah_jenis_darah_instance' + incremented_instance_number + '" disabled>';
		var field_jumlah_distribusi = '<br class="wo_labu_darah_jenis_darah_instance' + incremented_instance_number + '"><input type="text" name="input_wo_labu_darah_jumlah_distribusi[' + row_number + '][]" class="span12 input-integer-post wo_labu_darah_jenis_darah_instance' + incremented_instance_number + '" disabled>';
		var button_hapus_row_jenis_darah = '<br class="wo_labu_darah_jenis_darah_instance' + incremented_instance_number + '"><button type="button" class="btn btn-danger span12 btnHapusJenisDarah wo_labu_darah_jenis_darah_instance' + incremented_instance_number + '" style="margin-left:0s"><i class="fa fa-minus"></i></button>';

		select_jenis_darah += hiddenTrIdChild;
		select_jenis_darah += elmNoWoLabu;
		$('#cell_wo_labu_darah_jenis_darah' + row_number).append(select_jenis_darah);
		$('#cell_wo_labu_darah_jenis_indikasi_transfusi' + row_number).append(select_jenis_indikasi_transfusi);
		// $('#cell_wo_labu_darah_is_wash' + row_number).append(field_is_wash); //is_wash
		$('#cell_wo_labu_darah_jumlah_permintaan' + row_number).append(field_jumlah_permintaan);
		$('#cell_wo_labu_darah_jumlah_donor_pengganti' + row_number).append(field_jumlah_donor_pengganti);
		$('#cell_wo_labu_darah_satuan' + row_number).append(field_satuan);
		$('#cell_wo_labu_darah_volume' + row_number).append(field_volume);

		$('#cell_wo_labu_darah_tgl_pakai' + row_number).append(field_tanggal_pakai);
		$('#cell_wo_labu_darah_jumlah_terpenuhi' + row_number).append(field_jumlah_terpenuhi);
		$('#cell_wo_labu_darah_jumlah_distribusi' + row_number).append(field_jumlah_distribusi);
		$('#cell_wo_labu_darah_aksi_jenis_darah' + row_number).append(button_hapus_row_jenis_darah);
		$('#cell_wo_labu_darah_volume' + row_number).find('input.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).each(function (i2, row) {
			$(row).prop('disabled', true);
		});

		if (param) {

			// if (param.kodeWash) {
			// 	$('#cell_wo_labu_darah_is_wash' + row_number).find('.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).prop('disabled', false);
			// } else {
			// 	$('#cell_wo_labu_darah_is_wash' + row_number).find('.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).prop('disabled', true);
			// } //is_wash

			if (typeof param['statusBatal'] !== 'undefined' && typeof param['kodeStatusVerif'] !== 'undefined') {
				if ((param['statusBatal'] == '1') || (param['kodeStatusVerif'] != '0')) {

					$('#cell_wo_labu_darah_jenis_darah' + row_number).find('select.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).each(function (i2, row) {
						$(row).prop('disabled', true);
					});
					$('#cell_wo_labu_darah_jenis_indikasi_transfusi' + row_number).find('select.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).each(function (i2, row) {
						$(row).prop('disabled', true);
					});

					// $('#cell_wo_labu_darah_is_wash' + row_number).find('input.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).each(function (i2, row) {
					// 	$(row).prop('disabled', true);
					// }); //is_wash

					$('#cell_wo_labu_darah_jumlah_permintaan' + row_number).find('input.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).each(function (i2, row) {
						$(row).prop('disabled', true);
					});

					$('#cell_wo_labu_darah_satuan' + row_number).find('select.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).each(function (i2, row) {
						$(row).prop('disabled', true);
					});

					$('#cell_wo_labu_darah_volume' + row_number).find('input.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).each(function (i2, row) {
						$(row).prop('disabled', true);
					});

					$('#cell_wo_labu_darah_aksi_jenis_darah' + row_number).find('button.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).each(function (i2, row) {
						$(row).prop('disabled', true);
					});

					$('#cell_wo_labu_darah_tgl_pakai' + row_number).find('input.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).each(function (i2, row) {
						$(row).prop('disabled', true);
						$(row).prop('required', false);
					});
					$('#cell_wo_labu_darah_tgl_pakai' + row_number).find('input.wo_labu_darah_jenis_darah_instanceB' + incremented_instance_number).each(function (i2, row) {
						$(row).prop('disabled', true);
						$(row).prop('required', false);
					});
					$('#cell_wo_labu_darah_jumlah_terpenuhi' + row_number).find('input.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).each(function (i2, row) {
						$(row).prop('disabled', true);
					});
					$('#cell_wo_labu_darah_jumlah_distribusi' + row_number).find('input.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).each(function (i2, row) {
						$(row).prop('disabled', true);
					});
				}
			}
			if(param['idLabuDarah'] == idLabuDipilih) {
				$('.row-wo-labu-darah').removeClass('active');
				$('#row' + row_number).addClass('active');
			}
			$('#input_wo_labu_darah_id' + row_number + '_' + incremented_instance_number).val(param.idLabuDarah);
			$('#input_wo_labu_darah_no_wo_labu' + row_number + '_' + incremented_instance_number).val(param.noWoLabu);
			$('#input_wo_labu_darah_jenis_darah' + row_number + '_' + incremented_instance_number).val(param.kodeJenisDarah);
			$('#input_wo_labu_darah_jenis_indikasi_transfusi' + row_number + '_' + incremented_instance_number).val(param.kodeIndikasiTransfusi);
			// if (param.isWash) {
			// 	$('#cell_wo_labu_darah_is_wash' + row_number).find('.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).prop('checked', true);
			// } //is_wash
			$('#cell_wo_labu_darah_jumlah_permintaan' + row_number).find('.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).val(param.jumlahPermintaan);
			$('#cell_wo_labu_darah_satuan' + row_number).find('.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).val(param.satuan);
			$('#cell_wo_labu_darah_volume' + row_number).find('.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).val(param.volume);
			if (param.satuan == '2') {
				$('#cell_wo_labu_darah_volume' + row_number).find('.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).prop('disabled', false);
			} else {
				$('#cell_wo_labu_darah_volume' + row_number).find('.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).prop('disabled', true);
			}
			if (param['new'] == '1') {
				$('#cell_wo_labu_darah_jumlah_permintaan' + row_number).find('input.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).each(function (i2, row) {
					$(row).prop('required', true);
				});
				$('#cell_wo_labu_darah_satuan' + row_number).find('select.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).each(function (i2, row) {
					$(row).val('1');
				});
				if (from == 'trans_permintaan') {
					$('#cell_wo_labu_darah_jenis_indikasi_transfusi' + row_number).find('select.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).each(function (i2, row) {
						$(row).prop('required', false);
					});
					$('#cell_wo_labu_darah_tgl_pakai' + row_number).find('input.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).each(function (i2, row) {
						$(row).prop('required', false);
					});
					$('#cell_wo_labu_darah_tgl_pakai' + row_number).find('input.wo_labu_darah_jenis_darah_instanceB' + incremented_instance_number).each(function (i2, row) {
						$(row).prop('required', false);
					});
				} else if (from == 'pelayanan_irna') {
					$('#cell_wo_labu_darah_jenis_indikasi_transfusi' + row_number).find('select.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).each(function (i2, row) {
						$(row).prop('required', true);
					});
					$('#cell_wo_labu_darah_tgl_pakai' + row_number).find('input.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).each(function (i2, row) {
						$(row).prop('required', true);
					});
					$('#cell_wo_labu_darah_tgl_pakai' + row_number).find('input.wo_labu_darah_jenis_darah_instanceB' + incremented_instance_number).each(function (i2, row) {
						$(row).prop('required', true);
					});
				}
			}


			var temp = incremented_instance_number;
			$.ajax({
				url: '<?php echo site_url('uptd/trans_permintaan/loadInfoJmlKomponenDarahTerdistribusi'); ?>',
				type: 'post',
				dataType: 'json',
				data: {noWo:param.noWoLabu,idWoJenisDarah:param.idLabuDarah},
				beforeSend: function () {
				},
				success: function (response) {
					if (response.data) {
						$('#cell_wo_labu_darah_jumlah_terpenuhi' + row_number).find('.wo_labu_darah_jenis_darah_instance' + temp).val(response.data.jumlahTerpenuhi);
						$('#cell_wo_labu_darah_jumlah_distribusi' + row_number).find('.wo_labu_darah_jenis_darah_instance' + temp).val(response.data.jumlahDistribusi);
					}
				},
				error: function () {
				},
				complete: function () {
				}
			});

			var tgl_pakai = param.tanggalPakai;
			var splitted_tgl_pakai;
			if (tgl_pakai) {
				splitted_tgl_pakai = tgl_pakai.split(' ');
				$('#cell_wo_labu_darah_tgl_pakai' + row_number).find('.wo_labu_darah_jenis_darah_instance' + incremented_instance_number).val(splitted_tgl_pakai[0]);
				$('#cell_wo_labu_darah_tgl_pakai' + row_number).find('.wo_labu_darah_jenis_darah_instanceB' + incremented_instance_number).val(splitted_tgl_pakai[1]);
			}

		}
	}

	//part sample wo labu darah
	function addNewRowSampleWOLabuDarah(param) {
		new_row_sample_number++;
		var statusDisabled = 'disabled';
		if (from == 'trans_permintaan') {
			statusDisabled = '';
		}
		var rowSampleWOLabuDarah = '<tr>';
		rowSampleWOLabuDarah += '<td class="text-center" id="deleteButtonCellSample' + new_row_sample_number + '"><button type="button" class="btn btn-danger btn-remove-row-sample-wo-labu-darah span12" onclick="$(this).closest(\'tr\').remove();"><i class="fa fa-trash-o"></i></button></td>';
		rowSampleWOLabuDarah += '<td><input type="hidden" id="input_sample_wo_labu_darah_id_labu' + new_row_sample_number + '" name="input_sample_wo_labu_darah_id_labu[' + new_row_number + ']"><input type="text" id="input_sample_wo_labu_darah_nomor_sample' + new_row_sample_number + '" name="input_sample_wo_labu_darah_nomor_sample[' + new_row_number + ']" class="span12" readonly="readonly"><input type="hidden" id="input_sample_wo_labu_darah_id_sample' + new_row_sample_number + '" name="input_sample_wo_labu_darah_id_sample[' + new_row_number + ']"></td>';
		rowSampleWOLabuDarah += '<td><input type="text" id="input_sample_wo_labu_darah_tgl_wo' + new_row_sample_number + '" name="input_sample_wo_labu_darah_tgl_wo[' + new_row_number + ']" class="span8 wo_labu_darah_tanggal" placeholder="dd-mm-yyyy" required><input type="text" id="input_sample_wo_labu_darah_jam_wo' + new_row_sample_number + '" name="input_sample_wo_labu_darah_jam_wo[' + new_row_number + ']" class="span4 wo_labu_darah_jam" placeholder="hh:ii" required></td>';
		rowSampleWOLabuDarah += '<td id="info_sample_wo_labu_darah_status_verif' + new_row_sample_number + '" class="text-center"></td>';
		// rowSampleWOLabuDarah += '<td><button type="button" id="cetakSampelButton' + new_row_sample_number + '" onclick="console.log($(\'#input_sample_wo_labu_darah_id_labu' + new_row_sample_number + '\').val()+\' \'+$(\'#input_sample_wo_labu_darah_nomor_sample' + new_row_sample_number + '\').val())" class="btn btn-warning span12 alwaysEnable">Cetak</button></td>';
		rowSampleWOLabuDarah += '<td><button type="button" id="cetakSampelButton' + new_row_sample_number + '" onclick="cetakWORequestKomponenSingle($(\'#input_sample_wo_labu_darah_id_labu' + new_row_sample_number + '\').val(), $(\'#input_sample_wo_labu_darah_nomor_sample' + new_row_sample_number + '\').val())"' + ' class="btn btn-warning span12 alwaysEnable">Cetak</button></td>';
		rowSampleWOLabuDarah += '</tr>';
		$("#dataSampleWOLabuDarah").append(rowSampleWOLabuDarah);
		wo_labu_darah_add_row_sample_callback(new_row_sample_number, param);
	}

	function removeNewRowJenisDarah($thisBtn) {
		var currentTr = $thisBtn.closest('tr')
				, referenceTd = currentTr.find('td[id^="cell_wo_labu_darah_jenis_darah"]')
				, rowGroup = referenceTd.prop('id').match(/\d+/g)
				, classOfSelectedInstanceNum = $thisBtn.prop('class')
				, extractClassInstanceNum = classOfSelectedInstanceNum.match(/(wo_labu_darah_jenis_darah_instance)(\d+)/g)
				, selectedInstanceNum = extractClassInstanceNum[0].match(/(\d+)/g)[0]
				;

		var noWoLabu = referenceTd.find('input#input_wo_labu_darah_id' + rowGroup + '_' + selectedInstanceNum).val();

		if (noWoLabu) {
			arrDeleteWoLabuDarahId.push(noWoLabu);
		}

		$('.wo_labu_darah_jenis_darah_instance' + selectedInstanceNum).remove();
		$('.wo_labu_darah_jenis_darah_instanceB' + selectedInstanceNum).remove();
	}

	function loadDataWOLabuDarah(param) {
		if (from == 'trans_permintaan') {
			$('#hiddenKodeGolonganDarah').val('');
			$('#hiddenKodeRhesus').val('');
		}
		if (param.length) {
			$("#dataWOLabuDarah").empty();
			$('#idTransLabuDarahSample').val('');
			$('#btnTambahSampleWOLabuDarah').prop('disabled', true);
			$('#btnSimpanSampleWOLabuDarah').prop('disabled', true);

			// reset GLOBAL counters/vars on load data
			new_row_number = 0;
			incremented_instance_number = 1;
			arrDeleteWoLabuDarahId = [];

			new_row_sample_number = 0;

			// $('#hiddenKodeGolonganDarah').val(param[0].kodeGoldar);
			// $('#hiddenKodeRhesus').val(param[0].rhesus);

			// tmpNoWoLabu: used as flag to devide group
			var tmpNoWoLabu = '';
			var rowNumChild = 1;
			for (var i = 0; i < param.length; i++) {

				if (param[i].noWoLabu !== tmpNoWoLabu) {
					addNewRowWOLabuDarah(param[i]);
					tmpNoWoLabu = param[i].noWoLabu;
					// reset counter (again) if noWoLabu !== tmpNoWoLabu 
					//incremented_instance_number = 1;
					rowNumChild = new_row_number; // new_row_number incremented in fn addNewRowWOLabuDarah;

				} else {
					addNewRowJenisDarah(rowNumChild, param[i]);
				}
			}
		}
	}

	function loadDataSampleWOLabuDarah(param) {
		if (param.length) {
			$("#dataSampleWOLabuDarah").empty();
			new_row_sample_number = 0;
			for (var i = 0; i < param.length; i++) {
				addNewRowSampleWOLabuDarah(param[i]);
			}
		}
	}

	function wo_labu_darah_add_row_callback(id, param) {
		$('#input_wo_labu_darah_tgl_wo' + id).val(getServerDate());
		$('#input_wo_labu_darah_jam_wo' + id).val(getServerTime().substring(0, 5));
		// $('#input_wo_labu_darah_tgl_pakai' + id).val(getServerDate());
		// $('#input_wo_labu_darah_jam_pakai' + id).val(getServerTime().substring(0, 5));
		// $('#input_wo_labu_darah_tgl_pakai' + id).val(getServerDate());
		// $('#input_wo_labu_darah_jam_pakai' + id).val(getServerTime().substring(0, 5));
		var $paramWOLabuDarah = {
			$kode_kunjungan: $('#input_general_kode_kunjungan').val(),
			$tanggal_tindakan: getServerDate() + ' ' + getServerTime
		};
		// wo_labu_darah_load_back_date_pelayanan($paramWOLabuDarah);
		// $('#input_wo_labu_darah_jenis_darah' + id).select2({
		//     allowClear: true,
		//     placeholder: "Pilih Jenis Darah",
		//     ajax: {
		//         url: "<?php echo site_url('pelayanan/global_pelayanan/load_jenis_darah_by_keyword'); ?>",
		//         dataType: 'json',
		//         data: function(term, page) {
		//             return {
		//                 keyword: term
		//             };
		//         },
		//         results: function(data, page) {
		//             return {results: data};
		//         }
		//     }
		// });
		$('#input_wo_labu_darah_ruang' + id).select2({
			allowClear: true,
			placeholder: "Pilih Ruang",
			minimumInputLength: 2,
			ajax: {
				url: "<?php echo site_url('pelayanan/global_pelayanan/load_sub_instalasi_by_keyword'); ?>",
				dataType: 'json',
				data: function (term, page) {
					return {
						keyword_sub_instalasi: term,
						kode_parent_instalasi: $('#inputJenisPelayanan').val()
					};
				},
				results: function (data, page) {
					return {results: data};
				}
			}
		});
		$('#input_wo_labu_darah_dokter' + id).select2({
			allowClear: true,
			placeholder: "Pilih Dokter",
			minimumInputLength: 2,
			ajax: {
				url: "<?php echo site_url('pelayanan/global_pelayanan/load_master_dokter_unit_instalasi_by_keyword'); ?>",
				dataType: 'json',
				data: function (term, page) {
					return {
						keyword_nama_pegawai: term,
						kode_unit_instalasi: $('#input_wo_labu_darah_ruang' + id).val(),
                                                kode_kunjungan: $('#input_general_kode_kunjungan').val(),
                                                tanggal_registrasi: $('#input_general_tanggal_registrasi').val(),
						is_residen: $('#input_wo_labu_darah_is_residen' + id).is(':checked')
								// tanggal_registrasi: '',
					};
				},
				results: function (data, page) {
					return {results: data};
				}
			}
		});
		$('#input_wo_labu_darah_dokter' + id).val("");
		if (param) {
			var tgl_wo = param['tanggalReg'];
			var splitted_tgl_wo = tgl_wo.split(' ');
			$('#input_wo_labu_darah_tgl_wo' + id).val(splitted_tgl_wo[0]);
			$('#input_wo_labu_darah_jam_wo' + id).val(splitted_tgl_wo[1]);


			$('#input_wo_labu_darah_goldar' + id).val(param['kodeGoldar']);
			$('#input_wo_labu_darah_goldar_uptd' + id).val(param['kodeGoldarKonf']);
			$('#input_wo_labu_darah_rhesus' + id).val(param['rhesus']);
			$('#input_wo_labu_darah_rhesus_uptd' + id).val(param['rhesusKonf']);
			$('#input_wo_labu_darah_id' + id).val(param['idLabuDarah']);
			if(param['idLabuDarah'] == idLabuDipilih) {
				$('.row-wo-labu-darah').removeClass('active');
				$('#row' + id).addClass('active');
			}
			$('#input_wo_labu_darah_no_wo_labu' + id).val(param['noWoLabu']);
			$('#input_wo_labu_darah_jenis_darah' + id).val(param['kodeJenisDarah']);
			$('#input_wo_labu_darah_jenis_indikasi_transfusi' + id).val(param['kodeIndikasiTransfusi']);

			// if (param['kodeWash']) {
			// 	$('#input_wo_labu_darah_is_wash' + id).prop('disabled', false);
			// } else {
			// 	$('#input_wo_labu_darah_is_wash' + id).prop('disabled', true);
			// } //is_wash

			// if (param['isWash']) {
			// 	$('#input_wo_labu_darah_is_wash' + id).prop('checked', true);
			// } //is_wash

			var tgl_pakai = param['tanggalPakai'];
			var splitted_tgl_pakai;
			if(tgl_pakai) {
				splitted_tgl_pakai = tgl_pakai.split(' ');
				$('#input_wo_labu_darah_tgl_pakai' + id).val(splitted_tgl_pakai[0]);
				$('#input_wo_labu_darah_jam_pakai' + id).val(splitted_tgl_pakai[1]);
			}
			$('#input_wo_labu_darah_tgl_pakai' + id).prop('required',false);
			$('#input_wo_labu_darah_jam_pakai' + id).prop('required',false);

			$('#input_wo_labu_darah_jumlah_permintaan' + id).val(param['jumlahPermintaan']);
			if (param['jumlahPermintaan'] < 1) {
				$('#ambilDarahButton' + id).attr('disabled','disabled');
			} else {
				$('#ambilDarahButton' + id).removeAttr('disabled');
			}
			$('#cell_wo_labu_darah_jumlah_donor_pengganti' + id).val(param['jumlahDonorPengganti']);
			$('#input_wo_labu_darah_satuan' + id).val(param['satuan']);
			$('#input_wo_labu_darah_volume' + id).val(param['volume']);
			if (param['satuan'] == '2') {
				$('#input_wo_labu_darah_volume' + id).prop('disabled', false);
			} else {
				$('#input_wo_labu_darah_volume' + id).prop('disabled', true);
			}

			$('#input_wo_labu_darah_trans_ruang_rawat_id' + id).val(param['transRuangRawatId']);
			$('#input_wo_labu_darah_no_permintaan' + id).val(param['noLabuDarah']);
			// $('#input_wo_labu_darah_no_permintaan' + id).val(param['noWoLabu']);
			if(from == 'trans_permintaan' && param['noLabuDarah'] != param['noWoLabu']) {
				$('#input_wo_labu_darah_no_permintaan' + id).prop('disabled', false);
			} else{
				$('#input_wo_labu_darah_no_permintaan' + id).prop('disabled', true);
			}
			$('#input_wo_labu_darah_ruang' + id).select2('data', {id: param['kodeRuang'], text: param['namaRuang']});

			if (param['isResiden'] == '1') {
				$('#input_wo_labu_darah_is_residen' + id).prop('checked', true);

				if (param['namaResidenManual']) {
					$('#input_wo_labu_darah_nama_residen_manual' + id).val(param['namaResidenManual']);
					$('#input_wo_labu_darah_dokter' + id).select2('data', {id: "0", text: param['namaResidenManual']});
				} else {
					$('#input_wo_labu_darah_dokter' + id).select2('data', {id: param['kodePegawaiResiden'], text: param['namaPegawaiResiden']});
				}
			} else {
				$('#input_wo_labu_darah_is_residen' + id).prop('checked', false);

				$('#input_wo_labu_darah_dokter' + id).select2('data', {id: param['kodePegawai'], text: param['namaPegawai']});
			}

			// if (param['isCito'] == '1') {
			// 	$('#input_wo_labu_darah_is_cito' + id).prop('checked', true);
			// } else {
			// 	$('#input_wo_labu_darah_is_cito' + id).prop('checked', false);
			// }
			if (param['isCito']) {
				$('#input_wo_labu_darah_is_cito' + id).val(param['isCito']);
			} else {
				$('#input_wo_labu_darah_is_cito' + id).val('');
			}
			$('#input_wo_labu_darah_pemeriksaan' + id).val(param['jenisPemeriksaan']);

			$('#info_wo_labu_darah_status_verif' + id).html(param['statusVerif']);
			$('#input_wo_labu_darah_status_batal' + id).val(param['statusBatal']);
			$('#input_wo_labu_darah_alasan_batal' + id).val(param['alasanBatal']);
			$('#input_wo_labu_darah_keterangan_batal' + id).val(param['keteranganBatal']);
			$.ajax({
				url: '<?php echo site_url('uptd/trans_permintaan/loadInfoJmlKomponenDarahTerdistribusi'); ?>',
				type: 'post',
				dataType: 'json',
				data: {noWo:param['noWoLabu'],idWoJenisDarah:param['idLabuDarah']},
				beforeSend: function () {
				},
				success: function (response) {
					if (response.data) {
						$('#input_wo_labu_darah_jumlah_terpenuhi' + id).val(response.data.jumlahTerpenuhi);
						$('#input_wo_labu_darah_jumlah_distribusi' + id).val(response.data.jumlahDistribusi);
					}
				},
				error: function () {
				},
				complete: function () {
				}
			});

			$('#input_wo_labu_darah_keterangan_permintaan' + id).html(param['keteranganPermintaan']);
			$('#input_wo_labu_darah_keterangan_uptd' + id).html(param['keteranganUptd']);
			// $('#input_wo_labu_darah_keterangan_diagnosa' + id).html(param['keteranganDiagnosa']);
			/*
			 if (param['keteranganReaktif']) {
			 var length_keterangan = param['keteranganReaktif'].length;
			 var div = Math.floor(length_keterangan / 32);
			 var rem = length_keterangan % 32;
			 var newlines_char = jquery_substr_count(param['keteranganReaktif'], '\n');
			 if (rem) {
			 textarea_rows = div + 1;
			 } else {
			 textarea_rows = div;
			 }
			 $('#input_wo_labu_darah_keterangan_reaktif' + id).attr('rows', textarea_rows + (newlines_char - 1));
			 }
			 if (param['keteranganDiagnosa']) {
			 var length_keterangan_diagnosa = param['keteranganDiagnosa'].length;
			 var div_diagnosa = Math.floor(length_keterangan_diagnosa / 32);
			 var rem_diagnosa = length_keterangan_diagnosa % 32;
			 var newlines_char_diagnosa = jquery_substr_count(param['keteranganDiagnosa'], '\n');
			 if (rem_diagnosa) {
			 textarea_rows_diagnosa = div_diagnosa + 1;
			 } else {
			 textarea_rows_diagnosa = div_diagnosa;
			 }
			 $('#input_wo_labu_darah_keterangan_diagnosa' + id).attr('rows', textarea_rows_diagnosa + (newlines_char_diagnosa - 1));
			 }
			 */
			$('#deleteButtonCell' + id).html(id);
			$('#sampleDetailButton' + id).prop('disabled', false);
			$('#ambilDarahButton' + id).prop('disabled', false);
			$('#cetakSpkdButton' + id).prop('disabled', false);

			var $currentTr = $('table#inputTableListWOLabuDarah tr#row' + id);
			if (param['kodeStatusVerif'] != '0') {

				$currentTr.find('td').each(function (i, td) {
					$(td).find('button:not(.alwaysEnable), input, select, textarea').each(function (i2, row) {
						$(row).prop('disabled', true);
						$(row).select2('enable', false); // select2
					});

				});
			}

			if (param['statusBatal'] == '1') {
				$currentTr.addClass('batal');

				$currentTr.find('td').each(function (i, td) {
					$(td).find('button, input, select, textarea').each(function (i2, row) {
						$(row).prop('disabled', true);
						$(row).select2('enable', false); // select2
					});

				});
			}
		}
		// empty param
		else {
			var trans_ruang_rawat_id = $('#input_general_kode_ruang_rawat').val();
			$('#input_wo_labu_darah_trans_ruang_rawat_id' + id).val(trans_ruang_rawat_id);
			$('#input_wo_labu_darah_ruang' + id).select2('data', {id: $('#input_general_kode_poli').val(), text: $('#input_general_nama_poli').val()});
			if (from == 'trans_permintaan') {
				$('#input_wo_labu_darah_goldar' + id).val('');
				$('#input_wo_labu_darah_rhesus' + id).val('');
				$('#input_wo_labu_darah_goldar' + id).prop('required', false);
				$('#input_wo_labu_darah_rhesus' + id).prop('required', false);
				$('#input_wo_labu_darah_goldar_uptd' + id).prop('required', true);
				$('#input_wo_labu_darah_rhesus_uptd' + id).prop('required', true);
				$('#input_wo_labu_darah_jenis_indikasi_transfusi' + id).prop('required', false);
				// perubahan 2021-12-23, tg pakai mandatory di pelayanan_irna dan trans_permintaan
				// $('#input_wo_labu_darah_tgl_pakai' + id).prop('required',true);
				// $('#input_wo_labu_darah_jam_pakai' + id).prop('required',true);

				// perubahan 2021-12-24 pagi, dikembalikan semula, tidak mandatory dari UPTD
				$('#input_wo_labu_darah_tgl_pakai' + id).prop('required',false);
				$('#input_wo_labu_darah_jam_pakai' + id).prop('required',false);
			} else {
				$.ajax({
					type: 'POST',
					url: "<?php echo site_url('pelayanan/pelayanan_irna/load_goldar_rhesus') ?>",
					data: {kode_kunjungan:_mmain.pasien.KODE_KUNJUNGAN},
					dataType: 'json',
					success: function (response) {
						if (response) {
							$('#input_wo_labu_darah_goldar' + id).val(response.data.REF_GOLDAR_RGD_KODE);
							$('#input_wo_labu_darah_rhesus' + id).val(response.data.MPAS_RHESUS);
						}
					},
				});
				$('#input_wo_labu_darah_goldar_uptd' + id).prop('required', false);
				$('#input_wo_labu_darah_rhesus_uptd' + id).prop('required', false);
				$('#input_wo_labu_darah_jenis_indikasi_transfusi' + id).prop('required', true);
				$('#input_wo_labu_darah_tgl_pakai' + id).prop('required',true);
				$('#input_wo_labu_darah_jam_pakai' + id).prop('required',true);
			}
			$('#input_wo_labu_darah_status_batal' + id).val('0');
			$('#input_wo_labu_darah_status_batal' + id).prop('disabled', true);
			$('#sampleDetailButton' + id).prop('disabled', true);
			$('#ambilDarahButton' + id).prop('disabled', true);
			$('#cetakSpkdButton' + id).prop('disabled', true);
		}
		if (from == 'trans_permintaan') {
			$('#input_wo_labu_darah_keterangan_uptd' + id).prop('disabled', false);
			$('#input_wo_labu_darah_keterangan_permintaan' + id).prop('disabled', true);

			$('#input_wo_labu_darah_goldar' + id).prop('disabled', true);
			$('#input_wo_labu_darah_rhesus' + id).prop('disabled', true);
		} else if (from == 'pelayanan_irna') {
			$('#input_wo_labu_darah_keterangan_uptd' + id).prop('disabled', true);
			if (param) {
				if (param['kodeStatusVerif'] == 'z') {
					$('#input_wo_labu_darah_keterangan_permintaan' + id).prop('disabled', true);
				} else {
					$('#input_wo_labu_darah_keterangan_permintaan' + id).prop('disabled', false);
				}
			} else {
				$('#input_wo_labu_darah_keterangan_permintaan' + id).prop('disabled', false);
			}
			$('#input_wo_labu_darah_no_permintaan' + id).prop('disabled', true);

			$('#input_wo_labu_darah_goldar_uptd' + id).prop('disabled', true);
			$('#input_wo_labu_darah_rhesus_uptd' + id).prop('disabled', true);
		}
	}

	function wo_labu_darah_add_row_sample_callback(id, param) {
		$('#input_sample_wo_labu_darah_tgl_wo' + id).val(getServerDate());
		$('#input_sample_wo_labu_darah_jam_wo' + id).val(getServerTime().substring(0, 5));

		if (param) {
			var tgl_sample_wo = param['tglAmbil'];
			var splitted_tgl_sample_wo = tgl_sample_wo.split(' ');
			$('#input_sample_wo_labu_darah_tgl_wo' + id).val(splitted_tgl_sample_wo[0]);
			$('#input_sample_wo_labu_darah_jam_wo' + id).val(splitted_tgl_sample_wo[1]);
			$('#input_sample_wo_labu_darah_id_labu' + id).val(param['idLabuDarah']);
			$('#input_sample_wo_labu_darah_nomor_sample' + id).val(param['noSample']);
			$('#input_sample_wo_labu_darah_id_sample' + id).val(param['idSample']);
			$('#info_sample_wo_labu_darah_status_verif' + id).text(param['statusVerif']);
			$('#deleteButtonCellSample' + id).html(id);
		}
	}

	//fungsi backdate tanggal tindakan
	function wo_labu_darah_load_back_date_pelayanan($paramWOLabuDarah) {
		$.ajax({
			type: 'POST',
			url: "<?php echo site_url('pelayanan/global_pelayanan/load_general_back_date_pelayanan') ?>",
			data: {
				kode_kunjungan: $paramWOLabuDarah['$kode_kunjungan'],
				tanggal_tindakan: $paramWOLabuDarah['$tanggal_tindakan']
			},
			dataType: 'json',
			error: function (xhr, ajaxOptions, thrownError) {
				bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
			},
			beforeSend: function () {
				$('#loading_wo_labu_darah').addClass('fa-spin');
				$('#message_wo_labu_darah').show();
			},
			success: function (response) {
				if (response['valid'] === true) {
					// if (response['data']['KODE_RUANG_RAWAT']) {

					// }
				}
			},
			complete: function () {
				$('#loading_wo_labu_darah').removeClass('fa-spin');
				$('#message_wo_labu_darah').delay('300').fadeOut('slow');
			}
		});
	}

	function load_list_wo_labu_darah(kode_kunjungan) {
		$('#btnTambahSampleWOLabuDarah').prop('disabled', true);
		$('#btnSimpanSampleWOLabuDarah').prop('disabled', true);
		$.ajax({
			type: 'POST',
			url: "<?php echo site_url('pelayanan/pelayanan_irna/load_list_wo_labu_darah') ?>",
			data: {
				kode_kunjungan: kode_kunjungan
			},
			dataType: 'json',
			error: function (xhr, ajaxOptions, thrownError) {
				bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
			},
			beforeSend: function () {
				if (typeof _mmain !== 'undefined') {
				    showSpinner();
				} else {
				    $('#loading_wo_labu_darah').addClass('fa-spin');
				}
				
				$('#message_wo_labu_darah').show();
				$("#dataWOLabuDarah").empty();
				$("#dataSampleWOLabuDarah").empty();
				$("#dataDetailWOLabuDarah").empty();
			},
			success: function (response) {
				from = response['from'];
				if (from == 'trans_permintaan') {
					$('#panelSampel').css('display', 'block');
					$('#panelDetailWo').css('width', '65%');
				} else {
					$('#panelSampel').css('display', 'none');
					$('#panelDetailWo').css('width', '100%');
				}
				if (response) {
					loadDataWOLabuDarah(response['dataWOLabuDarah']);
				}
			},
			complete: function () {
				$('#message_wo_labu_darah').delay('300').fadeOut('slow');
				if (typeof _mmain !== 'undefined') {
				    if (_mmain.msg !== '') {
						// disable_form('formWOLabuDarah');
						console.log(_mmain.msg);
						$('#btnTambahWOLabuDarah').prop('disabled', true);
						$('#btnSimpanWOLabuDarah').prop('disabled', true);
						$('input[name^=input_wo_labu_darah_dokter]').select2('enable', false);
				    } else {
						$('#btnTambahWOLabuDarah').prop('disabled', false);
						$('#btnSimpanWOLabuDarah').prop('disabled', false);
				    }
				    hideSpinner();
				} else {
				    $('#loading_wo_labu_darah').removeClass('fa-spin');
				}
			}
		});
	}

	function load_list_sample_wo_labu_darah(idLabuDarah) {
		if (from == 'trans_permintaan') {
			$('#btnTambahSampleWOLabuDarah').prop('disabled', false);
			$('#btnSimpanSampleWOLabuDarah').prop('disabled', false);
		} else {
			$('#btnTambahSampleWOLabuDarah').prop('disabled', true);
			$('#btnSimpanSampleWOLabuDarah').prop('disabled', true);
		}
		$.ajax({
			type: 'POST',
			url: "<?php echo site_url('pelayanan/pelayanan_irna/load_list_sample_wo_labu_darah') ?>",
			data: {
				kode_labu_darah: idLabuDarah
			},
			dataType: 'json',
			error: function (xhr, ajaxOptions, thrownError) {
				bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
			},
			beforeSend: function () {
				$('#loading_sample_wo_labu_darah').addClass('fa-spin');
				$('#message_sample_wo_labu_darah').show();
				$('#dataSampleWOLabuDarah').empty();
			},
			success: function (response) {
				if (response) {
					loadDataSampleWOLabuDarah(response['dataSampleWOLabuDarah']);
				}
			},
			complete: function () {
				$('#loading_sample_wo_labu_darah').removeClass('fa-spin');
				$('#message_sample_wo_labu_darah').delay('300').fadeOut('slow');
			}
		});
	}

	function load_list_distribusi_wo_labu_darah(noWoLabuDarah) {
		$.ajax({
			type: 'POST',
			url: "<?php echo site_url('pelayanan/pelayanan_irna/load_list_distribusi_wo_labu_darah') ?>",
			data: {
				no_wo_labu_darah: noWoLabuDarah
			},
			dataType: 'json',
			error: function (xhr, ajaxOptions, thrownError) {
				bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
			},
			beforeSend: function () {
				$('#loading_distribusi_wo_labu_darah').addClass('fa-spin');
				$('#message_distribusi_wo_labu_darah').show();
				$('#dataDetailWOLabuDarah').empty();
			},
			success: function (response) {
				if (response) {
					var row = '';
					var no = 1;
					$.each(response.data, function (i, val) {
						let addTrClass = '';
						if(val.tglDistribusi != '-') {
							addTrClass = ' labuDarahSudahDistribusi';
						}

						row += '<tr class="' + addTrClass + '">';
						row += '<td class="text-center">' + no + '</td>';
						row += '<td>' + val.tanggalCrossmatch + '</td>';
						row += '<td>' + val.jenisDarahTeks + '</td>';
						row += '<td>' + val.hasilTeks + '</td>';
						if (val.tglDistribusi == '-') {
							if (val.KET_KADALUARSA == 'Sudah') {
								row += '<td style="background-color: orangered;">' + val.TGL_KADALUARSA + '</td>';
							} else if (val.KET_KADALUARSA == 'Hampir') {
								row += '<td style="background-color: orange;">' + val.TGL_KADALUARSA + '</td>';
							} else {
								row += '<td>' + val.TGL_KADALUARSA + '</td>';
							}
						} else {
							row += '<td>' + val.TGL_KADALUARSA + '</td>';
						}
						row += '<td>' + val.barcodeKantongDarah + '</td>';
						row += '<td>' + val.mayor + '</td>';
						row += '<td>' + val.minor + '</td>';
						row += '<td>' + val.autoControl + '</td>';
						row += '<td>' + val.noKantongDarah + '</td>';
						row += '<td>' + val.tglDistribusi + '</td>';
						row += '<td>' + val.noDistribusi + '</td>';
						row += '<td>' + val.returTeks + '</td>';
						row += '</tr>';

						no++;
					});

					$("#dataDetailWOLabuDarah").append(row);
				}
			},
			complete: function () {
				$('#loading_distribusi_wo_labu_darah').removeClass('fa-spin');
				$('#message_distribusi_wo_labu_darah').delay('300').fadeOut('slow');
			}
		});
	}

	function saveWOLabuDarah() {
		var strDel = '&delLabuDarahId[]=' + arrDeleteWoLabuDarahId.join('&delLabuDarahId[]=');
		var $frmWOLabuDarah = $('#formWOLabuDarah');

		var disabled = $frmWOLabuDarah.find(':disabled');
		// enable the element temporarily
		disabled.each(function (i, val) {
			$(val).prop('disabled', false);
		});
		// get the complete form include the disabled element
		var submitForm = $('#formWOLabuDarah').serialize();
		// reset to disabled
		disabled.each(function (i, val) {
			$(val).prop('disabled', true);
		});

		$.ajax({
			type: 'POST',
			url: "<?php echo site_url('pelayanan/pelayanan_irna/save_wo_labu_darah') ?>",
			data: submitForm + '&norm=' + $('#input_general_norm').val() + '&kunjId=' + $('#input_general_kode_kunjungan').val() + '&noreg=' + $('#input_general_noreg').val() + '&instalasi=' + $('#input_general_kode_poli').val() + strDel,
			dataType: 'json',
			error: function (xhr, ajaxOptions, thrownError) {
				bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
			},
			beforeSend: function () {
				$('#loading_wo_labu_darah').addClass('fa-spin');
				$('#message_wo_labu_darah').show();
			},
			success: function (response) {
				if (response.status) {
					if(from == 'trans_permintaan') {
						setDataWo();
					} else if(from == 'pelayanan_irna') {
						load_list_wo_labu_darah($('#input_general_kode_kunjungan').val());						
					}
				}
				bootbox.alert(response.msg);
			},
			complete: function () {
				$('#loading_wo_labu_darah').removeClass('fa-spin');
				$('#message_wo_labu_darah').delay('300').fadeOut('slow');
				$('#btnSimpanWOLabuDarah').prop('disabled', false);
			}
		});
	}

	function saveSampleWOLabuDarah() {
		$.ajax({
			type: 'POST',
			url: "<?php echo site_url('pelayanan/pelayanan_irna/save_sample_wo_labu_darah') ?>",
			data: $('#formSampleWOLabuDarah').serialize(),
			dataType: 'json',
			error: function (xhr, ajaxOptions, thrownError) {
				bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
			},
			beforeSend: function () {
				$('#loading_wo_labu_darah').addClass('fa-spin');
				$('#message_wo_labu_darah').show();
			},
			success: function (response) {
				if (response) {
					load_list_sample_wo_labu_darah($('#idTransLabuDarahSample').val());
				}
			},
			complete: function () {
				$('#loading_wo_labu_darah').removeClass('fa-spin');
				$('#message_wo_labu_darah').delay('300').fadeOut('slow');
				$('#btnSimpanSampleWOLabuDarah').prop('disabled', false);
			}
		});
	}

	function cetakWORequestKomponen(idLabuDarah) {
		$.ajax({
			type: 'POST',
				url: "<?php echo site_url('pelayanan/pelayanan_irna/cetak_label_sample_darah') ?>",
			data: {
				kode_labu_darah: idLabuDarah
			},
			dataType: 'json',
			error: function (xhr, ajaxOptions, thrownError) {
				bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
			},
			beforeSend: function () {
			},
			success: function (response) {
				<?php // pesan ditampilkan hanya jika error (status == FALSE); ?>
				if(!response.status) {
					bootbox.alert(response.msg);
				}
			},
			complete: function () {
			}
		});
	}

	function cetakWORequestKomponenSingle(idLabuDarah, noSampel) {
		$.ajax({
			type: 'POST',
				url: "<?php echo site_url('pelayanan/pelayanan_irna/cetak_label_sample_darah_single') ?>",
			data: {
				kode_labu_darah: idLabuDarah,
				no_sampel: noSampel
			},
			dataType: 'json',
			error: function (xhr, ajaxOptions, thrownError) {
				bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
			},
			beforeSend: function () {
			},
			success: function (response) {
				<?php // pesan ditampilkan hanya jika error (status == FALSE); ?>
				if(!response.status) {
					bootbox.alert(response.msg);
				}
			},
			complete: function () {
			}
		});
		console.log(idLabuDarah, noSampel);
	}

	function cetakSpkd(idLabuDarah) {
		console.log(from);
		var url = '';
		if(from == 'trans_permintaan') {
			url = 'trans_permintaan/cetak_spkd/' + idLabuDarah;
		} else if (from == 'pelayanan_irna') {
			url = 'pelayanan_irna/cetak_spkd/' + idLabuDarah;
		}
		var windowName = 'BUKTI PENGIRIMAN KANTONG DARAH';
		window.open(url, windowName, "height=900,width=900");
		console.log(idLabuDarah);
	}

	function showDetailSampleWOLabuDarah(labuDarahId, rowId) {
		$('.row-wo-labu-darah').removeClass('active');
		$('#row' + rowId).addClass('active');
		$('#btnTambahSampleWOLabuDarah').prop('disabled', false);
		$('#btnSimpanSampleWOLabuDarah').prop('disabled', false);
		$('#idTransLabuDarahSample').val(labuDarahId);
		load_list_sample_wo_labu_darah(labuDarahId);

		var noWoLabu = $('#input_wo_labu_darah_no_wo_labu' + rowId).val();
		load_list_distribusi_wo_labu_darah(noWoLabu);

	}

	//fungsi menghitung jumlah karakter tertentu dalam string
	function jquery_substr_count(haystack, needle, offset, length) {
		var cnt = 0;

		haystack += '';
		needle += '';
		if (isNaN(offset)) {
			offset = 0;
		}
		if (isNaN(length)) {
			length = 0;
		}
		if (needle.length === 0) {
			return false;
		}
		offset--;

		while ((offset = haystack.indexOf(needle, offset + 1)) !== -1) {
			if (length > 0 && (offset + needle.length) > length) {
				return false;
			}
			cnt++;
		}

		return cnt;
	}

	function generateOptionAlasanBatalWoLabuDarah() {

		var alasanBatal = <?php jsonAlasanBatalWoLabuDarah(); ?>;

		var option = '';
		$.each(alasanBatal, function (i, val) {
			option += '<option value="' + val.id + '">' + val.text + '</option>';
		});
		return option;
	}

	function generateSelectGolonganDarah(xname = '', xid = '', xclass = '') {
		var tmp = '<?php echo showDropdownGolongandarah('name="xname" id="xid" class="xclass"') ?>';
		tmp = tmp.replace('xname', xname);
		tmp = tmp.replace('xid', xid);
		tmp = tmp.replace('xclass', xclass);
		return tmp;
	}

	function bukaModalAmbilDarah(idLabuDarah) {
		$.ajax({
			type: 'GET',
			url: "<?php echo site_url('pelayanan/pelayanan_irna/getJmlRencanaAmbil/') ?>" + idLabuDarah,
			error: function (xhr, ajaxOptions, thrownError) {
				bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
			},
			beforeSend: function () {
				
			},
			success: function (response) {
				if (response) {
					$('#modal_ambil_darah').modal('show');
					$("#tbodyTableHistoryPengambilan > tbody").html("");
					$('#tlabudrh_id').val(idLabuDarah);
					$.each(response.history, function(i, d) {
						console.log(d);
					   	var row='<tr>';
					   	$.each(d, function(j, e) {
					      	row+='<td>'+e+'</td>';
					   	});
					   	row+='</tr>';
					   	console.log(row)
					   	$('#tbodyTableHistoryPengambilan tbody').append(row);
					});
				}
			},
			complete: function () {
				
			}
		});
	}

	$('#btnSimpanAmbilLabuDarah').on('click', function () {
			$(this).prop('disabled', true);
			var validFormAmbilLabuDarah = $("#form_ambil_darah").validate({
				ignore: [], //to include select2
				onkeyup: false,
				errorClass: "myErrorClass",
				//put error message behind each form element
				errorPlacement: function (error, element) {
					var elem = $(element);
					// error.insertAfter(element);
				},
				//When there is an error normally you just add the class to the element.
				// But in the case of select2s you must add it to a UL to make it visible.
				// The select element, which would otherwise get the class, is hidden from
				// view.
				highlight: function (element, errorClass, validClass) {
					var elem = $(element);
					if (elem.hasClass("select2-offscreen")) {
						$("#s2id_" + elem.attr("id")).addClass(errorClass);
					} else {
						elem.addClass(errorClass);
					}
				},
				//When removing make the same adjustments as when adding
				unhighlight: function (element, errorClass, validClass) {
					var elem = $(element);
					if (elem.hasClass("select2-offscreen")) {
						$("#s2id_" + elem.attr("id")).removeClass(errorClass);
					} else {
						elem.removeClass(errorClass);
					}
				}
			});
			if (validFormAmbilLabuDarah.form()) {
				saveAmbilLabuDarah();
			} else {
				$(this).prop('disabled', false);
			}
		});

	//saveSampleWOLabuDarah
	function saveAmbilLabuDarah() {
		$.ajax({
			type: 'POST',
			url: "<?php echo site_url('pelayanan/pelayanan_irna/insertAmbilWoLabuDarah') ?>",
			data: $('#form_ambil_darah').serialize(),
			dataType: 'json',
			error: function (xhr, ajaxOptions, thrownError) {
				bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
			},
			beforeSend: function () {
				$('#loading_ambil_labu_darah').addClass('fa-spin');
				$('#message_ambil_labu_darah').show();
			},
			success: function (response) {
				if (response) {
					$('#modal_ambil_darah').modal('hide');
					load_list_sample_wo_labu_darah($('#idTransLabuDarahSample').val());
				}
			},
			complete: function () {
				$('#loading_ambil_labu_darah').removeClass('fa-spin');
				$('#message_ambil_labu_darah').delay('300').fadeOut('slow');
				$('#btnSimpanAmbilLabuDarah').prop('disabled', false);
			}
		});
	}
</script>