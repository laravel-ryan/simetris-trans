<style type="text/css">
	th.th_center{
		text-align: center;
	}
</style>
<form id="frominputsupplier" METHOD="POST" Action="">
	<div class="alert alert-danger hide msgPenerimaan" style="width:80%">
		<p><strong>Anda dapat menambah harga barang dengan cara menambah data pada table di bawah ini.</strong></p>
	</div>
	<div id="table_harga_barang" style="width:100%" class="handsontable"></div>

	<br/>
	<br/>

	<div style="font-size:10px;float:right">
		<!-- <b>Alt+Enter</b>:Tambah Row.  -->
	</div>
	<br/>


	<?php if ($is_admin || !defined('FARMASI_RESTRICT_MASTER_TARIF_OBAT') || FARMASI_RESTRICT_MASTER_TARIF_OBAT === FALSE): ?>
		<div class="btn-group">
			<button class="btn " type="button" onClick="insertRowHargaBarang()" id="tambahHargaBarang" ><i class="icon-plus"></i> Tambah Harga Barang </button>
			<!-- <button class="btn " type="button" id="hapusHargaBarang"><i class="icon-trash"></i> Hapus</button> -->
			<button class="btn simpanHargaBarang" onclick="simpan_tab_harga_barang()" type="button" id="simpanHargaBarang"><i class="icon-envelope"></i> Simpan Harga Barang</button>
		</div>
	<?php endif ?>
	<span class="label label-success"></span>
</form>

<script type="text/javascript">

	var selectedCellTarifBarangMedis = [];
	$(document).ready(function () {
		var objectDataHargaBarang ;
		objectDataHargaBarang = <?php if(!empty($tab_harga_barang)){ echo $tab_harga_barang;}else{ echo '[]';}?>;
		init_handontable_harga_barang(objectDataHargaBarang);


		$(document).on('click', '.clickDeleteTarif', function() {
			let confirmdel = bootbox.confirm("Apakah Anda yakin ingin menghapus data tarif?",function(result){
				if(result){
					sel = selectedCellTarifBarangMedis;
					MTRFBM_KODE = $('#table_harga_barang').handsontable('getDataAtRowProp',sel[0],'MTRFBM_KODE');
					MST_BARANG_MEDIS_MBMDS_KODE = $('#table_harga_barang').handsontable('getDataAtRowProp',sel[0],'MST_BARANG_MEDIS_MBMDS_KODE');
					MTRFBM_TGL_AKHIR = $('#table_harga_barang').handsontable('getDataAtRowProp',sel[0],'MTRFBM_TGL_AKHIR');
					MTRFBM_TGL_AWAL = $('#table_harga_barang').handsontable('getDataAtRowProp',sel[0],'MTRFBM_TGL_AWAL');

					console.log('processing delete tarif....');

					$("#loading").modal("show");
					$.ajax({
						url: "<?php echo site_url('master/mst_farmasi/hapus_tarif_barang_medis') ?>",
						type: 'POST',
						dataType: 'json',
						data: {
							MTRFBM_KODE:MTRFBM_KODE,
							MST_BARANG_MEDIS_MBMDS_KODE:MST_BARANG_MEDIS_MBMDS_KODE,
							MTRFBM_TGL_AKHIR:MTRFBM_TGL_AKHIR,
							MTRFBM_TGL_AWAL:MTRFBM_TGL_AWAL,
						},
					})
					.done(function(res) {
						$("#loading").modal("hide");
						bootbox.alert(res.msg);
						if(res.statusProses==1){
							removeRowTarifBarang();
						}
					})
					.always(function(margin) {
						return false;
						$("#loading").modal("hide");
					});
				}
			});
			
			


		});
	});
	
	function init_handontable_harga_barang(objectDataHargaBarang){
		var select_penyedia;
		select_penyedia = $('#penyedia option:selected').text();
		var nama_petugas; 
		nama_petugas = $('#nama_petugas').val();


		var htTabHargaBarang = $('#table_harga_barang').handsontable('getInstance');
		if(htTabHargaBarang){
			htTabHargaBarang.destroy();
		}
	/* initialization handsontable */
		$("#table_harga_barang").handsontable({
			stretchH: 'all',
			data:  objectDataHargaBarang,
			fillHandle: false,
			<?php if ($is_admin): ?>
				readOnly: false,
			<?php elseif (defined('FARMASI_RESTRICT_MASTER_TARIF_OBAT') && FARMASI_RESTRICT_MASTER_TARIF_OBAT === TRUE) : ?>
				readOnly: true,
			<?php endif ?>
			multiSelect :false,
			rowHeaders:true,
			width: function() {
				return $('#table_harga_barang').width()-50;
			},
			stretchH: 'all',
			dataSchema: {
				REF_PENYEDIA_BARANG: select_penyedia,
				MTRFBM_TGL_AWAL: '',
				MTRFBM_TGL_AKHIR: '',
				MTRFBM_HPP: 0,
				MTRFBM_HARGA_JUAL: 0,
				MTRFBM_HARGA_ASET: 0,
				hargaDasar: 0,
				MTRFBM_DISKON: 0,
				MTRFBM_PERSEN_PPN: <?php echo !empty($persen_ppn) ? $persen_ppn : '0' ?>,
				PERSEN_MARGIN: 0,
				lineTotal: 0,
				MTRFBM_NO_TRANS_AKHIR: null,
				PETUGAS:nama_petugas,
				besaran_margin:0,
				nominal_ppn:0,
				netto:0,
				MTRFBM_ISAKTIF:'0',
				BTN_DELETE_TARIF:''
			},
			columns: [
				{data: 'MTRFBM_TGL_AWAL', width: 70, type: 'date',dateFormat: 'dd/mm/yy'},
				{data: 'MTRFBM_TGL_AKHIR', width: 70, type: 'date',dateFormat: 'dd/mm/yy'},
				{data: 'MTRFBM_HDASAR', width: 70, type: 'numeric', format: '0.00'},
				{data: 'MTRFBM_DISKON', width: 50, type: 'numeric'},
				{data: 'MTRFBM_NETTO', width: 70, type: 'numeric', format: '0.00',readOnly:true},
				{data: 'PERSEN_MARGIN', width: 50, type: 'numeric', readOnly: true},
				{data: 'MTRFBM_MARGIN', width: 70, type: 'numeric', format: '0.00', readOnly: true},
				{data: 'MTRFBM_PERSEN_PPN', width: 50, type: 'numeric', readOnly: true},
				{data: 'MTRFBM_NOMINAL_PPN', width: 50, type: 'numeric', format: '0.00', readOnly: true},
				{data: 'MTRFBM_HARGA_JUAL', width: 70, type: 'numeric', format: '0.00',readOnly:true},
				{data: 'MTRFBM_HARGA_ASET', width: 70, type: 'numeric', format: '0.00'},
				{data: 'MTRFBM_NO_TRANS_AKHIR', width: 120, type: 'numeric',readOnly:true},
				{data: 'PETUGAS', width: 100, type: 'text', readOnly:true, align:'center',readOnly:true},
				{data: 'MTRFBM_ISAKTIF', width: 30, type: 'checkbox', textAlign:'center', checkedTemplate: '1',uncheckedTemplate: '0'},
				<?php if ($is_admin): 
					echo "{data: 'BTN_DELETE_TARIF', width: 50, type: 'text',readOnly:true}";
				endif ?>
				
				
				],
			colHeaders: [
				"Tanggal Awal",
				"Tanggal Akhir",
				"Harga Dasar",
				"% Disc",
				"Netto",
				"% Margin",
				"Margin",
				"% PPN",
				"PPN",
				"Harga Jual",
				"Harga Aset",
				"No Transaksi<br>Penerimaan",
				"Petugas",
				"Aktif",
				<?php if ($is_admin):
					echo "'Hapus'";
				endif ?>
				
				],
			beforeKeyDown : function (event){

				if (event.keyCode === 13 || event.keyCode === 9) {
					/* press enter and tab */
					var sel = ht.getSelected();
					if (sel[3]==11){
						insertRowHargaBarang();
					}
				}

				if (event.ctrlKey && event.keyCode == 13) {
					insertRowHargaBarang();
				}
			},
			afterChange: function(chg, src) {
				countingTable(chg, src);
			},
			cells: function (row, col, prop) {
				this.renderer = tabelDetilRenderer;
			},
			afterSelection: function(r, c, r2, c2) {
				selectedCellTarifBarangMedis = $('#table_harga_barang').handsontable('getInstance').getSelected();
			},

		});

		function tabelDetilRenderer(instance, td, row, col, prop, value, cellProperties) {
			if (cellProperties.type === 'checkbox') {
				Handsontable.CheckboxCell.renderer.apply(this, arguments);
			}
			else if (cellProperties.type === 'numeric') {
				Handsontable.NumericCell.renderer.apply(this, arguments);
			}
			else if (cellProperties.type === 'autocomplete') {
				Handsontable.AutocompleteCell.renderer.apply(this, arguments);
				td.style.fontStyle = 'italic';
				td.title = 'Ketik untuk menampilkan pilihan...';
			}
			else{
				Handsontable.TextCell.renderer.apply(this, arguments);
			};


			if(prop==='BTN_DELETE_TARIF'){
				var $icon = $('<a href="javascript:void(0)" class="btn btn-block btn-warning">HAPUS</a>');
				$(td).empty().append($icon);
				$(td).css('cursor','pointer');
				$(td).addClass('clickDeleteTarif');

				$(td).css({
					textAlign:'center'
				});


			}

			if(prop==='MTRFBM_ISAKTIF'){
				$(td).css({
					textAlign:'center'
				});


			}
			if(prop==='TAMBAH_KADALUARSA'){
				var $icon = $('<i></i>');
				$icon.addClass("icon-plus ");
				$(td).empty().append($icon);
				$(td).css('cursor','pointer');
				$(td).addClass('clickAddBatch');

				$(td).css({
					textAlign:'center'
				});


			}

			<?php if (!defined('FARMASI_RESTRICT_MASTER_TARIF_OBAT') || FARMASI_RESTRICT_MASTER_TARIF_OBAT === FALSE): ?>
				
				if(row < ($('#table_harga_barang').handsontable('countRows')-1)) {
					cellProperties.readOnly = true;
				}
				else if (prop == 'MTRFBM_TGL_AWAL' && $('#table_harga_barang').handsontable('getDataAtRowProp',row,'MTRFBM_KODE')) {
					cellProperties.readOnly = true;
				}
			<?php endif ?>






}; // end of tabelDetilRenderer

var ht = $('#table_harga_barang').handsontable('getInstance');

function countingTable(chg, src){
	if (src === 'edit' || src === 'paste') {
		if (chg) {
			if(chg[0][1] == 'MTRFBM_HDASAR' || chg[0][1] == 'MTRFBM_DISKON') {

				var discount_persen = ht.getDataAtRowProp(chg[0][0],"MTRFBM_DISKON");
				var harga_dasar = ht.getDataAtRowProp(chg[0][0],"MTRFBM_HDASAR");
				var persen_ppn = ht.getDataAtRowProp(chg[0][0],"MTRFBM_PERSEN_PPN");

				var besaran_discount = harga_dasar * (discount_persen/100);
				var netto = harga_dasar - besaran_discount;
				ht.setDataAtRowProp(chg[0][0],"netto",netto, 'by_system');

				<?php // HARGA_JUAL = (HARGA_DASAR * (1+(MARGIN/100))) * (1+(PERSEN_PPN/100)) ?>
				var besaran_margin ;
				$.ajax({
					url: "<?php echo site_url('master/mst_farmasi/checkMarginUmum') ?>",
					type: 'POST',
					dataType: 'json',
					data: {
						harga_pokok: netto,
						jenis_barang: $('#jnsBarang').val(),
					},
				})
				.done(function(res) {
					var persen_margin = res.persen_margin;
					var besaran_margin = res.harga_margin;
					var harga_pokok = netto + besaran_margin;
					var besaran_ppn = harga_pokok * (persen_ppn/100);
					var harga_jual = harga_pokok + besaran_ppn;
						// ht.setDataAtCell(chg[0][0], 7, harga_pokok);
					ht.setDataAtRowProp(chg[0][0],"besaran_margin",besaran_margin, 'by_system');
					ht.setDataAtRowProp(chg[0][0],"nominal_ppn",besaran_ppn, 'by_system');
					ht.setDataAtRowProp(chg[0][0], "MTRFBM_PERSEN_PPN", persen_ppn, 'by_system');
					ht.setDataAtRowProp(chg[0][0], "MTRFBM_NOMINAL_PPN", besaran_ppn, 'by_system');
					ht.setDataAtRowProp(chg[0][0], "PERSEN_MARGIN", persen_margin, 'by_system');
					ht.setDataAtRowProp(chg[0][0], "MTRFBM_MARGIN", besaran_margin, 'by_system');
					ht.setDataAtRowProp(chg[0][0], "MTRFBM_HPP", harga_pokok, 'by_system');
					ht.setDataAtRowProp(chg[0][0], "MTRFBM_NETTO", netto, 'by_system');
					ht.setDataAtRowProp(chg[0][0], "MTRFBM_HARGA_JUAL", harga_jual, 'by_system');
					ht.setDataAtRowProp(chg[0][0], "MTRFBM_HARGA_ASET", netto, 'by_system');
					ht.setDataAtRowProp(chg[0][0], "MTRFBM_ISAKTIF", '1', 'edit');
				})
				.always(function(margin) {
					return false;
				});
			} else if (chg[0][1] == 'MTRFBM_ISAKTIF' && chg[0][3] == '1') {
				var data = [];
				for (var i = ht.countRows() - 1; i >= 0; i--) {
					if (i != chg[0][0]) {
						data.push([i,'MTRFBM_ISAKTIF','0']);
					};
				};
				ht.setDataAtRowProp(data,'by_system');
			} else if (chg[0][1] == 'MTRFBM_TGL_AWAL') {
				if (ht.countRows() > 1) {
					var lastrow = ht.getDataAtRow(ht.countRows() - 2);
					var lasttglawalarr = lastrow['MTRFBM_TGL_AWAL'].split('/');
					var lasttglawal = new Date(lasttglawalarr[2],parseInt(lasttglawalarr[1],10)-1,parseInt(lasttglawalarr[0],10));

					var data = [];
					var tglawalarr = chg[0][3].split('/');
					var tglawal = new Date(tglawalarr[2],parseInt(tglawalarr[1],10)-1,parseInt(tglawalarr[0],10));
					var dataTglAkhir = ht.getDataAtCol(ht.propToCol('MTRFBM_TGL_AKHIR'));
					if (tglawal.getTime() > lasttglawal.getTime()) {
						$.each(dataTglAkhir, function(index, val) {
							var tglakhirarr = val.split('/');
							var tglakhir = new Date(tglakhirarr[2],parseInt(tglakhirarr[1],10)-1,parseInt(tglakhirarr[0],10));
							if (index != chg[0][0] && val != '' && (tglakhir.getTime() >= tglawal.getTime())) {
								var newtglakhir = new Date(tglawalarr[2],parseInt(tglawalarr[1],10)-1,parseInt(tglawalarr[0],10)-1);
								data.push([index,'MTRFBM_TGL_AKHIR',('0'+(newtglakhir.getDate())).slice(-2)+'/'+('0'+(newtglakhir.getMonth()+1)).slice(-2)+'/'+newtglakhir.getFullYear()]);
							};
						});
						ht.setDataAtRowProp(data,'by_system');
					} else {
						var lasttglakhirarr = lastrow['MTRFBM_TGL_AKHIR'].split('/');
						var lasttglakhir = new Date(lasttglakhirarr[2],parseInt(lasttglakhirarr[1],10)-1,parseInt(lasttglakhirarr[0],10));
						var newtglawal = new Date();
							newtglawal.setTime(lasttglakhir.getTime() + (24*60*60*1000)); // add 1 day
							var index = ht.countRows() - 1;
							ht.setDataAtRowProp(index,'MTRFBM_TGL_AWAL',('0'+(newtglawal.getDate())).slice(-2)+'/'+('0'+(newtglawal.getMonth()+1)).slice(-2)+'/'+newtglawal.getFullYear(),'by_system');
							bootbox.alert('<h2>PERHATIAN!</h2><br><h3>Data yang anda inputkan tidak valid dan akan diubah oleh sistem.<br><br>Data inputan Anda: '+chg[0][3]+'<br>Diubah menjadi: '+('0'+(newtglawal.getDate())).slice(-2)+'/'+('0'+(newtglawal.getMonth()+1)).slice(-2)+'/'+newtglawal.getFullYear()+'<br><br>Alasan: Tanggal Awal baris data yang baru tidak boleh lebih kecil dari tanggal awal baris sebelumnya.</h3>');
						}

					}
				} else if (chg[0][1] == 'MTRFBM_TGL_AKHIR') {
					var currow = ht.getDataAtRow(ht.countRows() - 1);
					var tglawalarr = currow['MTRFBM_TGL_AWAL'].split('/');
					var tglawal = new Date(tglawalarr[2],parseInt(tglawalarr[1],10)-1,parseInt(tglawalarr[0],10));
					var tglakhirarr = chg[0][3].split('/');
					var tglakhir = new Date(tglakhirarr[2],parseInt(tglakhirarr[1],10)-1,parseInt(tglakhirarr[0],10));
					if (tglakhir.getTime() <= tglawal.getTime()) {
						var newtglakhir = new Date();
							newtglakhir.setTime(tglawal.getTime() + (24*60*60*1000)); // add 1 day
							var index = ht.countRows() - 1;
							ht.setDataAtRowProp(index,'MTRFBM_TGL_AKHIR',('0'+(newtglakhir.getDate())).slice(-2)+'/'+('0'+(newtglakhir.getMonth()+1)).slice(-2)+'/'+newtglakhir.getFullYear(),'by_system');
							bootbox.alert('<h2>PERHATIAN!</h2><br><h3>Data yang anda inputkan tidak valid dan akan diubah oleh sistem.<br><br>Data inputan Anda: '+chg[0][3]+'<br>Diubah menjadi: '+('0'+(newtglakhir.getDate())).slice(-2)+'/'+('0'+(newtglakhir.getMonth()+1)).slice(-2)+'/'+newtglakhir.getFullYear()+'<br><br>Alasan: Tanggal Akhir tidak boleh lebih kecil dari tanggal awal</h3>');
						}
					}

				}
			}
		}
	}
	function insertRowHargaBarang(){
		$('#table_harga_barang').handsontable('alter', 'insert_row');
		$('#table_harga_barang').handsontable('setDataAtRowProp', $('#table_harga_barang').handsontable('countRows')-1,'MTRFBM_ISAKTIF','1','edit');
	 // reNumberingTable();
	};

	function removeRowHargaBarang(){
		var sel = selectedCellTarifBarangMedis;
		if(sel[0]!==''){ 
			$('#table_harga_barang').handsontable('alter', 'remove_row',sel[0]);
		// reNumberingTable();
		}
	}

	function removeRowTarifBarang(){
		var sel = selectedCellTarifBarangMedis;
		if(sel[0]!==''){ 
			$('#table_harga_barang').handsontable('alter', 'remove_row',sel[0]);
		// reNumberingTable();
		}
	}




	function simpan_tab_harga_barang(){
		var checkKodeBarangHargaBarang = $(".kode_barang").val();

		if(checkKodeBarangHargaBarang==''){
			bootbox.alert('Maaf, anda harus menyimpan data master terlebih dahulu.');
			return false;
		}

		var r=confirm("Apa anda yakin ingin menyimpan data?");
		if (r==true){
			$(".simpanHargaBarang").prop('disabled', true);
			$.ajax({
				url: '<?php echo site_url('master/mst_farmasi/simpanHargaBarang') ?>',
				type: 'POST',
				data: {
					data_master:$('#formaddmasterbarangfarmasi').serializeObject(),
					data_harga_barang:$('#table_harga_barang').handsontable('getData')
				},
				dataType: 'json',
				success: function(response) {
					if(response.status==1){
		        	/*$(".label-success").html("Data tersimpan...");
						setTimeout(function () {
			            $(".label-success").html("");
			          }, 3000);*/
						bootbox.alert("Berhasil menyimpan data.");
						update_init_tab_harga_barang();
					}else{
		        	/*$(".label-success").html("Data gagal tersimpan...");
					setTimeout(function () {
			            $(".label-success").html("");
			          }, 3000);*/
						bootbox.alert("Gagal menyimpan data, silkan ulangi lagi.");
						update_init_tab_harga_barang();
					}
					$(".simpanHargaBarang").prop('disabled', false);
					return false;
				}
			});
		}
	}

	function load_data(){
		//var handsontable = $('#table_harga_barang').data('handsontable');
		$.ajax({
			url: "<?php echo site_url('master/mst_farmasi/loadHargaBarang') ?>",
			dataType: 'json',
			type: 'GET',
			success: function (res) {
				return res;

			}
		});
	}

	function update_init_tab_harga_barang(){
		var checkKodeBarangHargaBarang = $(".kode_barang").val();
		$.ajax({
			url: "<?php echo site_url('master/mst_farmasi/reload_tab_harga_barang') ?>/"+checkKodeBarangHargaBarang,
			dataType: 'json',
			type: 'GET',
			success: function (responeJson) {
				init_handontable_harga_barang(responeJson);
			}
		});
	}

</script>

