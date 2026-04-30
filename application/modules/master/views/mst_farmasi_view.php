
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/trans_farmasi.js"></script>
<style type="text/css">
	.modalCustom { width: 1024px; }
	.modalCustom { left: 50%; margin-left: -500px; }
	.stokopname { min-height: 100px !important; padding: 10px; }
	.handsontable .currentRow { background-color: #E7E8EF; }
	.warnahapus>td { background: #ED9191; }
	.title { width: 40%; }
	.tombol { width: 50px; }
	.titleDataHamil { width: 50%; }
	.rtrw { width: 25px; }
	.nr1 { width: 29px; }
	.nr2 { width: 150px; }
	.nr3 { width: 30px; }
	.nr4 { width: 20px; }
	.inputjaminan { width: 100px; }
	.tanggal { width: 60px; margin-top: 5px; }
	.jam { width: 30px; margin-top: 5px; }
	.height350 { min-height: 350px !important; }
	.height300 { min-height: 300px !important; }
	.height330 { min-height: 330px !important; }
	.height170 { min-height: 170px !important; }
	.heightMax170 { max-height: 170px !important; }
	th, .nomor { vertical-align: middle !important; text-align: center !important; }
	.nama { width: 180px; }
	.ket_batal { display: none; }
	.input-small { width: 156px !important; }
	.uppercase { text-transform: uppercase; }
	h3 { margin-left: 1px !important; }
	h4 { margin-left: 1px !important; margin-top: 16px !important; }
	.batalRegBayi { width: 379px !important; }
	tr { height: 20px !important; }
	#contenttab { margin: 10px; }
	.tablefortab { width: 70% !important; }
	.nomber { width: 30px !important; }
	.ui-widget-header { background: #ffffff !important; border: 0px !important; color: #000000 !important; }
	.ui-tabs .ui-tabs-nav li a { font-weight: normal !important; font-size: 11px; }
	.ui-state-active, .ui-widget-content .ui-state-active, .ui-widget-header .ui-state-active { color: #000000 !important; }
	.ui-state-active a, .ui-state-active a:link, .ui-state-active a:visited { color: #000000 !important; font-weight: bold !important; }
	.nav > li > a:hover, .nav > li > a:focus { background-color: #0073EA; border-color: #0073EA; }

	.ui-tabs .ui-tabs-nav li a {
		font-weight: bold !important;
		font-size: 11px;
		color: #000000;
	}
	.ui-tabs .ui-tabs-nav li.ui-tabs-active a, .ui-tabs .ui-tabs-nav li.ui-state-disabled a, .ui-tabs .ui-tabs-nav li.ui-tabs-loading a {
		cursor: text;
		background: #5bb75b;
	}
	.opsichecked {
		margin: 7px 0px 10px 10px;
	}

	.ui-tabs .ui-tabs-nav li {
		margin: 8px 0.2em 0 0;
	}
	.title{
		font-weight: bold;
	}


	.select2.narrow {
		width: 200px;
	}
	.wrap.select2-selection--single {
		height: 100%;
	}
	.select2-container .wrap.select2-selection--single .select2-selection__rendered {
		word-wrap: break-word;
		text-overflow: inherit;
		white-space: normal;
	}

</style>

<form id="formaddmasterbarangfarmasi" METHOD="POST" Action="<?php echo site_url('master/mst_farmasi/saveMasterData') ?>">
	<div class="row-fluid">
		<div class="control-aksi btn-group span6">
			<button class="btn btn-primary" type="button" id="btnAksiTambah"><i class="icon-white icon-plus"></i>&nbsp;<u>T</u>ambah Baru</button>
			<button class="btn btn-warning" type="button" id="btn-ubah"><i class="icon-edit"></i> Ubah</button>
			<button class="btn btn-danger" type="button" id="btnAksiHapus"><i class="icon-trash"></i> Hapus</button>
			<button class="btn btn-success" type="button" id="btnAksiSimpan"><i class="icon-white icon-download-alt"></i>&nbsp;<u>S</u>impan</button>
			<button class="btn btn-info" onClick="cari_master_barang()" type="button" id="btnAksiCari"><i class="icon-white icon-search"></i>&nbsp;<u>C</u>ari</button>
			<button class="btn btn-inverse" type="button" id="btnAksiCetak" disabled><i class="icon-white icon-print"></i>&nbsp;Ceta<u>k</u></button>
			<button class="btn btn-success" type="button" id="btnAksiUnduh"><i class="icon-white icon-download-alt"></i>&nbsp;<u>D</u>ownload Semua Master Barang</button>
		</div>
		<div class="subheader span6">
			<span class="blinker">FARMASI - MASTER BARANG MEDIS <?php echo isset($gudang_instalasi['SGBRGM_NAMA']) ? "( ".$gudang_instalasi['SGBRGM_NAMA']. " )":''; ?> </span>
		</div>
	</div>
	<div class="row-fluid">
		<div id="notifikasi" class="span10 alert alert-danger hide">
			<button type="button" class="close" data-hide="alert">&times;</button>
			<h4><p id="notifJudul"></p></h4>
			<p id="notifTeks"></p>
		</div>
	</div>
	
	<div id="containerformbarang" class="row-fluid">
		<div class="span4 well ">
			<div class="control-group">
				<table id="databarang">
					<tr>
						<td class="title">Penyedia</td>
						<td>
							<input type="hidden" id="flag_action" name="flag_action" value="databaru"/>
							<select id="penyedia" name="penyedia" readonly >
								<?php 
								foreach ($penyedia_barang as $key => $value) {
									echo "<option selected value='".$value['RPBRG_KODE']."'>".$value['RPBRG_NAMA']."</option>";
								}
								?>
							</select>
						</td>
					</tr>

					<tr>
						<td class="title">Kode Barang</td>
						<td><input class="nr2 kode_barang" value="<?php echo $data_barang_medis ? $data_barang_medis->MBMDS_KODE:''; ?>" type="text" readonly id="inputPelIrd1" name="kodebarang"  /> &nbsp; ID
							<input type="text" id="idbarang" value="<?php echo $data_barang_medis ? $data_barang_medis->MBMDS_ID:''; ?>"   name="idbarang" class="nr1 id_barang" readonly  /></td>
						</tr>
						<tr>
							<td class="title">Nama Barang </td>
							<td><input type="text"  id="NamaObat" value="<?php echo $data_barang_medis ? $data_barang_medis->MBMDS_NAMA_OBAT:''; ?>" name="NamaObat" class="NamaObat input-large"  /></td>
						</tr>

						<tr>
							<td class="title">Nama Dagang Barang</td>
							<td><input type="text" <?php if(!defined('FARMASI_AUTO_NAMA_DAGANG') || FARMASI_AUTO_NAMA_DAGANG === true) echo 'readonly' ?> id="NamaBarang" value="<?php echo $data_barang_medis ? $data_barang_medis->MBMDS_NAMA_DAGANG:''; ?>" name="NamaBarang" class="NamaBarang input-large"  /></td>
						</tr>
						<tr>
							<td class="title">Sediaan Barang</td>
							<td>
								<select id="sediaanbarang" name="sediaanbarang" onChange="generateNamaDagang()">
									<?php 
									echo "<option value=''></option>";
									foreach ($sediaan_barang as $key => $value) {
										if(!empty($data_barang_medis) && $data_barang_medis->REF_SEDIAAN_BR_RBSBRG_KODE==$value['RBSBRG_KODE']){
											echo "<option selected value='".$value['RBSBRG_KODE']."|".$value['RBSBRG_NAMA']."'>".$value['RBSBRG_NAMA']."</option>";
										}else{
											echo "<option value='".$value['RBSBRG_KODE']."|".$value['RBSBRG_NAMA']."'>".$value['RBSBRG_NAMA']."</option>";
										}
									}
									?>
								</select>
							</td>
						</tr>


						<tr>
							<td class="title">Kekuatan Barang</td>
							<td>
								<input type="text" onChange="generateNamaDagang()" id="kekuatanObat" style="text-align:right" value="<?php echo $data_barang_medis ? $data_barang_medis->MBMDS_KEKUATAN:''; ?>" name="kekuatanObat" class="kekuatanObat input-large"  />
							</td>
						</tr>
						<tr>
							<td class="title">Satuan Kekuatan</td>
							<td>
								<select id="satuankekuatan" name="satuankekuatan" onChange="generateNamaDagang()">
									<?php 
									echo "<option value=''></option>";
									foreach ($satuan_kekuatan as $key => $value) {
										if(!empty($data_barang_medis) && $data_barang_medis->REF_SAT_BRG_RSBRG_KODE_KUAT==$value['RSKO_KODE']){
											echo "<option selected value='".$value['RSKO_KODE']."|".$value['RSKO_NAMA']."'>".$value['RSKO_NAMA']."</option>";
										}else{
											echo "<option value='".$value['RSKO_KODE']."|".$value['RSKO_NAMA']."'>".$value['RSKO_NAMA']."</option>";
										}
									}
									?>
								</select>
							</td>
						</tr>



						<tr>
							<td class="title">Volume Barang</td>
							<td>
								<input type="text" onChange="generateNamaDagang()" id="volumeBarang" style="text-align:right" value="<?php echo $data_barang_medis ? $data_barang_medis->MBMDS_VOLUME:''; ?>" name="volumeBarang" class="volumeBarang input-large"  />
							</td>
						</tr>
						<tr>
							<td class="title">Satuan Volume</td>
							<td>
								<select id="satuanVolume" name="satuanVolume" onChange="generateNamaDagang()">
									<?php 
									echo "<option value=''></option>";
									foreach ($satuan_volume as $key => $value) {
										if(!empty($data_barang_medis) && $data_barang_medis->REF_SAT_BRG_RSBRG_KODE_VOLUME==$value['RSVO_KODE']){
											echo "<option selected value='".$value['RSVO_KODE']."|".$value['RSVO_NAMA']."'>".$value['RSVO_NAMA']."</option>";
										}else{
											echo "<option value='".$value['RSVO_KODE']."|".$value['RSVO_NAMA']."'>".$value['RSVO_NAMA']."</option>";
										}
									}
									?>
								</select>
							</td>
						</tr>


						<tr>
							<td class="title">Satuan Barang</td>
							<td>
								<select id="satuanbarang" name="satuanbarang" onChange="generateNamaDagang()">
									<?php 
									echo "<option value=''></option>";
									foreach ($satuan_barang as $key => $value) {
										if(!empty($data_barang_medis) && $data_barang_medis->REF_SATUAN_BARANG_RSBRG_KODE===$value['RSBRG_KODE']){
											echo "<option selected value='".$value['RSBRG_KODE']."|".$value['RSBRG_NAMA']."'>".$value['RSBRG_NAMA']."</option>";
										}else{
											echo "<option value='".$value['RSBRG_KODE']."|".$value['RSBRG_NAMA']."'>".$value['RSBRG_NAMA']."</option>";
										}
									}
									?>
								</select>
							</td>
						</tr>

						<tr>
							<td class="title">Jns.Barang</td>
							<td>

								<select id="jnsBarang" name="JnsBarang" >
									<?php 
									echo "<option value=''></option>";
									foreach ($jenis_barang as $key => $value) {
										if(!empty($data_barang_medis) && $data_barang_medis->REF_JNS_BM_RJBRGM_KODE==$value['RJBRGM_KODE']){
											echo "<option selected value='".$value['RJBRGM_KODE']."'>".$value['RJBRGM_NAMA']."</option>";
										}else{
											echo "<option value='".$value['RJBRGM_KODE']."'>".$value['RJBRGM_NAMA']."</option>";
										}
									}
									?>
								</select>
							</td>
						</tr>

						<tr>
							<td class="title">Kpl.Barang</td>
							<td>
								<select id="kelompokbarang" name="kelompokbarang" disabled >
									<?php 
									$valkel=!empty($data_barang_medis->REF_KEL_BRNG_MDS_RKBRGM_KODE) ? $data_barang_medis->REF_KEL_BRNG_MDS_RKBRGM_KODE:'';
									$kel= !empty($data_barang_medis->KELOMPOK_BARANG) ? $data_barang_medis->KELOMPOK_BARANG:'';
									echo "<option value='".$valkel."'>".$kel."</option>";
									/*foreach ($kpl_barang as $key => $value) {
										echo "<option value='".$value['RKBRGM_KODE']."'>".$value['RKBRGM_NAMA']."</option>";
									}*/
									?>
								</select>
							</td>
						</tr>

						<tr>
							<td class="title">Golongan Obat</td>
							<td>
								<select id="golonganobat" name="golonganobat">
									<?php 
									echo "<option value=''></option>";
									foreach ($golongan_obat as $key => $value) {
										if(isset($data_barang_medis) && isset($data_barang_medis->REF_GOLONGAN_OBAT_RGOBT_KODE) && $data_barang_medis->REF_GOLONGAN_OBAT_RGOBT_KODE==$value['RGOBT_KODE']){
											echo "<option selected value='".$value['RGOBT_KODE']."'>".$value['RGOBT_NAMA']."</option>";
										}else{
											echo "<option value='".$value['RGOBT_KODE']."'>".$value['RGOBT_NAMA']."</option>";
										}
									}
									?>
								</select>
							</td>
						</tr>

					</table>
				</div>
			</div>
			<div class="span4 well section2">
				<div class="control-group">
					<table id="databarang">
						<tr>
							<td class="title">Nama Label</td>
							<td><input type="text" id="NamaLabel" value="<?php echo $data_barang_medis ? $data_barang_medis->MBMDS_NAMA_LABEL:''; ?>" name="NamaLabel" class="NamaLabel input-large"  /></td>
						</tr>
						<tr>
							<td class="title">Nama Fornas</td>
							<td><input type="text" id="NamaObatFornas" value="<?php echo $data_barang_medis ? $data_barang_medis->MBMDS_NAMA_FORNAS:''; ?>" name="NamaObatFornas" class="NamaObatFornas input-large"  /></td>
						</tr>
						<tr>
							<td class="title">Nama E-Katalog</td>
							<td><input type="text" id="NamaEkatalog" value="<?php echo $data_barang_medis ? $data_barang_medis->MBMDS_NAMA_EKATALOG:''; ?>" name="NamaEkatalog" class="NamaEkatalog input-large"  /></td>
						</tr>

						<tr>
							<td class="title">Aturan Pakai</td>
							<td>
								<select id="aturanpakai" name="aturanpakai" >
									<?php 
									echo "<option value=''></option>";
									foreach ($aturan_pakai as $key => $value) {
										if(!empty($data_barang_medis) && $data_barang_medis->REF_ATURAN_PAKAI_RAP_KODE==$value['RAP_KODE']){
											echo "<option selected value='".$value['RAP_KODE']."'>".$value['RAP_NAMA']."</option>";
										}else{
											echo "<option value='".$value['RAP_KODE']."'>".$value['RAP_NAMA']."</option>";	
										}
										
									}
									?>
								</select>
							</td>
						</tr>

						<tr>
							<td class="title">Cara Pakai</td>
							<td>
								<select id="carapakai" name="carapakai" >
									<?php 
									echo "<option value=''></option>";
									foreach ($cara_pakai as $key => $value) {
										if(!empty($data_barang_medis) && $data_barang_medis->REF_CR_PKAI_RCP_KODE==$value['RCP_KODE']){
											echo "<option selected value='".$value['RCP_KODE']."'>".$value['RCP_NAMA']."</option>";
										}else{
											echo "<option value='".$value['RCP_KODE']."'>".$value['RCP_NAMA']."</option>";
										}

									}
									?>
								</select>
							</td>
						</tr>
						<tr>
							<td class="title">Alokasi</td>
							<td>
								<select id="alokasi" name="alokasi">
									<option value="1" <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_ALOKASI_DANA=='1'){ echo "selected"; } ?> >Pengadaan</option>
									<option value="2" <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_ALOKASI_DANA=='2'){ echo "selected"; } ?> >Bantuan</option>
								</select>
							</td>
						</tr>
						<tr style="display:none">
							<td class="title">Gol.Barang</td>
							<td>
								<select id="golbarang" name="golonganbarang" >
									<?php 
									echo "<option value=''></option>";
									foreach ($golongan_obat as $key => $value) {
										echo "<option value='".$value['RGOBT_KODE']."'>".$value['RGOBT_NAMA']."</option>";
									}
									?>
								</select>
							</td>
						</tr>

						<tr>
							<td class="title">Golongan SIMAK</td>
							<td>
								<select id="golonganobatsimak" name="golonganobatsimak">
									<option value=''></option>
									<option value='1' <?php echo !empty($data_barang_medis->MBMDS_JENIS_BRG_MEDIS_SIMAK) && $data_barang_medis->MBMDS_JENIS_BRG_MEDIS_SIMAK == '1' ? 'selected' : ''; ?>>Padat</option>
									<option value='2' <?php echo !empty($data_barang_medis->MBMDS_JENIS_BRG_MEDIS_SIMAK) && $data_barang_medis->MBMDS_JENIS_BRG_MEDIS_SIMAK == '2' ? 'selected' : ''; ?>>Cair</option>
									<option value='3' <?php echo !empty($data_barang_medis->MBMDS_JENIS_BRG_MEDIS_SIMAK) && $data_barang_medis->MBMDS_JENIS_BRG_MEDIS_SIMAK == '3' ? 'selected' : ''; ?>>Lainnya</option>
								</select>
							</td>
						</tr>




						<tr style="display:none">
							<td class="title">Konsinyasi</td>
							<td>
								<input type="radio" <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_KONSINYASI==1){ echo "checked"; } ?>  name="konsinyasi" value="1" /> Ya &nbsp; 
								<input type="radio" <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_KONSINYASI==0){ echo "checked"; } ?> name="konsinyasi" value="0" /> Tidak  
							</td>
						</tr>
						<tr style="display:none">
							<td class="title">Sts Lawan</td>
							<td>
								<input type="radio" <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_LAWAN==1){ echo "checked"; } ?>  name="stslawan" value="1" /> Ya &nbsp; 
								<input type="radio" <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_LAWAN==0){ echo "checked"; } ?> name="stslawan" value="0" /> Tidak  
							</td>
						</tr>



						<tr>
							<td class="title">Kelas Obat</td>
							<td>
								<select id="kelasobat" name="kelasobat">
									<?php 
									echo "<option value=''></option>";
									foreach ($kelas_obat as $key => $value) {
										if(!empty($data_barang_medis) && $data_barang_medis->REF_KELAS_OBAT_RKOBT_KODE==$value['RKOBT_KODE']){
											echo "<option selected value='".$value['RKOBT_KODE']."'>".$value['RKOBT_NAMA']."</option>";
										}else{
											echo "<option value='".$value['RKOBT_KODE']."'>".$value['RKOBT_NAMA']."</option>";
										}
									}
									?>
								</select>
							</td>
						</tr>

						<tr>
							<td class="title">Status Signa</td>
							<td>
								<select id="statussigna" name="statussigna">
									<option <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_SIGNA==1){ echo "checked"; } ?> value="1">Ya</option>
									<option <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_SIGNA==0){ echo "checked"; } ?> value="0">Tidak</option>
								</select>
							</td>
						</tr>

						<tr class="hide">
							<td class="title">Sub Farmakologi</td>
							<td>
								<select id="subfarmakologi" name="subfarmakologi">
									<?php 
									echo "<option value=''></option>";
									foreach ($sub_farmakologi as $key => $value) {
										if(!empty($data_barang_medis) && $data_barang_medis->RF_SUB_FRMKLG_RSFAR_KODE==$value['RSFAR_KODE']){
											echo "<option selected value='".$value['RSFAR_KODE']."'>".$value['RSFAR_NAMA']."</option>";
										}else{
											echo "<option value='".$value['RSFAR_KODE']."'>".$value['RSFAR_NAMA']."</option>";	
										}
										
									}
									?>

								</select>
							</td>
						</tr>

						
						<tr class="hide">
							<td class="title">Barcode</td>
							<td>
								<input type="text" value="<?php if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_BARCODE){ echo $data_barang_medis->MBMDS_BARCODE; } ?>" name="barcodebarang" value="" />
							</td>
						</tr>

						<tr>
							<td class="title">Sub Kelas Terapi</td>
							<td>		
								<select id="subKelasTerapi" name="subKelasTerapi" class="narrow wrap" >
									<?php 
									echo "<option value=''></option>";
									if($ref_kelas_terapi){
										foreach ($ref_kelas_terapi as $key => $value) {
											if(isset($data_barang_medis->REF_KELAS_TERAPI_RKT_KODE) && $value['RKT_KODE'] && $data_barang_medis->REF_KELAS_TERAPI_RKT_KODE==$value['RKT_KODE']){
												echo "<option selected value='".$value['RKT_KODE']."'>".$value['RKT_NAMA']."</option>";
											}else{
												echo "<option value='".$value['RKT_KODE']."'>".$value['RKT_NAMA']."</option>";
											}
										}
									}
									?>
								</select>
							</td>
						</tr>
						<tr>
							<td class="title" >Sts Narkotika</td>
							<td>
								<select name="stsnarkotika">
									<option value="0" <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_NARKOTIKA==0){ echo "selected"; } ?> >None</option>
									<option value="1" <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_NARKOTIKA==1){ echo "selected"; } ?> >Narkotika</option>
									<option value="2" <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_NARKOTIKA==2){ echo "selected"; } ?> >Obat-Obat Tertentu</option>
									<option value="3" <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_NARKOTIKA==3){ echo "selected"; } ?> >Psikotropika</option>
									<option value="4" <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_NARKOTIKA==4){ echo "selected"; } ?> >Prekursor Farmasi</option>
								</select>
							<!-- <input <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_NARKOTIKA==1){ echo "checked"; } ?>  type="radio" name="stsnarkotika" value="1" /> Ya &nbsp; 
								<input <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_NARKOTIKA==0){ echo "checked"; } ?> type="radio" name="stsnarkotika" value="0" /> Tidak   -->
							</td>
						</tr>

						<tr>
							<td class="title" title="HOT/JKN/Lainnya">Status Khusus</td>
							<td>
								<select id="MBMDS_IS_HOT" name="MBMDS_IS_HOT">
									<option value="0" <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_HOT==0){ echo "selected"; } ?> >None</option>
									<option value="1" <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_HOT==1){ echo "selected"; } ?> >Hemophilia</option>
									<option value="2" <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_HOT==2){ echo "selected"; } ?> >Onkologi</option>
									<option value="3" <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_HOT==3){ echo "selected"; } ?> >Thalasemia</option>
									<option value="4" <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_HOT==4){ echo "selected"; } ?> >Alkes JKN</option>
									<!-- <option value="5" <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_HOT==5){ echo "selected"; } ?> >Obat Kronis</option> -->
									<option value="6" <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_HOT==6){ echo "selected"; } ?> >Obat dan APD COVID</option>
									<option value="7" <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_HOT==7){ echo "selected"; } ?> >Obat TB - SO</option>
									<option value="8" <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_HOT==8){ echo "selected"; } ?> >Obat TB - RO</option>
									<option value="9" <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_HOT==9){ echo "selected"; } ?> >Bahan Berbahaya dan Beracun (B3)</option>
									<option value="10" <?php  if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_HOT==10){ echo "selected"; } ?> >Obat TB - Mandiri</option>
								</select>
							</td>
						</tr>

						<tr>
							<td class="title">Asal Unit</td>
							<td>
								<select id="MST_ASAL_PENG_BRG_FAR_MAPB_KD" name="MST_ASAL_PENG_BRG_FAR_MAPB_KD">
									<?php 
									foreach ($ref_asal_pengadaan as $key => $value) {
										if(!empty($data_barang_medis) && $data_barang_medis->MST_ASAL_PENG_BRG_FAR_MAPB_KD==$value['MAPB_KODE']){
											echo "<option selected value='".$value['MAPB_KODE']."'>".$value['MAPB_NAMA']."</option>";
										}else{
											echo "<option value='".$value['MAPB_KODE']."'>".$value['MAPB_NAMA']."</option>";	
										}
										
									}
									?>

								</select>
							</td>
						</tr>



					</table>
				</div>
			</div>
			
			
			<div class="span4 well ">
				<div class="control-group">
					<table id="databarang">
						<tr>
							<td class="title">Kelompok ABC</td>
						</tr>
						<tr>
							<td>
								<input type="radio" class="opsichecked" name="MBMDS_KEL_HITUNG_BIAYA_ABC" <?php echo $data_barang_medis->MBMDS_KEL_HITUNG_BIAYA_ABC=='A'? " checked " :'';?> value="A"> A
								<input type="radio" class="opsichecked" name="MBMDS_KEL_HITUNG_BIAYA_ABC" <?php echo $data_barang_medis->MBMDS_KEL_HITUNG_BIAYA_ABC=='B'? " checked " :'';?> value="B"> B
								<input type="radio" class="opsichecked" name="MBMDS_KEL_HITUNG_BIAYA_ABC" <?php echo $data_barang_medis->MBMDS_KEL_HITUNG_BIAYA_ABC=='C'? " checked " :'';?> value="C"> C
								<input type="radio" class="opsichecked" name="MBMDS_KEL_HITUNG_BIAYA_ABC" <?php echo $data_barang_medis->MBMDS_KEL_HITUNG_BIAYA_ABC=='0'? " checked " :'';?> value="0"> None
							</td>
						</tr>
						<tr>
							<td class="title">Kelompok VEN</td>
						</tr>
						<tr>
							<td>
								<input type="radio" class="opsichecked" name="MBMDS_KEL_DAMPAK_OBAT_VEN" <?php echo $data_barang_medis->MBMDS_KEL_DAMPAK_OBAT_VEN=='V' ? " checked ":''; ?> value="V"> V
								<input type="radio" class="opsichecked" name="MBMDS_KEL_DAMPAK_OBAT_VEN" <?php echo $data_barang_medis->MBMDS_KEL_DAMPAK_OBAT_VEN=='E' ? " checked ":''; ?> value="E"> E
								<input type="radio" class="opsichecked" name="MBMDS_KEL_DAMPAK_OBAT_VEN" <?php echo $data_barang_medis->MBMDS_KEL_DAMPAK_OBAT_VEN=='N' ? " checked ":''; ?> value="N"> N
								<input type="radio" class="opsichecked" name="MBMDS_KEL_DAMPAK_OBAT_VEN" <?php echo $data_barang_medis->MBMDS_KEL_DAMPAK_OBAT_VEN=='0' ? " checked ":''; ?> value="0"> None
							</td>
						</tr>
						<tr>
							<td class="title">Kelompok Persediaan</td>
						</tr>
						<tr>
							<td>
								<input type="radio" class="opsichecked" name="MBMDS_KEL_PERSEDIAAN_OBAT" <?php echo $data_barang_medis->MBMDS_KEL_PERSEDIAAN_OBAT=='1' ? " checked ":''; ?> value="1"> SLOW
								<input type="radio" class="opsichecked" name="MBMDS_KEL_PERSEDIAAN_OBAT" <?php echo $data_barang_medis->MBMDS_KEL_PERSEDIAAN_OBAT=='2' ? " checked ":''; ?> value="2"> FAST
								<input type="radio" class="opsichecked" name="MBMDS_KEL_PERSEDIAAN_OBAT" <?php echo $data_barang_medis->MBMDS_KEL_PERSEDIAAN_OBAT=='3' ? " checked ":''; ?> value="3"> STUCK
								<input type="radio" class="opsichecked" name="MBMDS_KEL_PERSEDIAAN_OBAT" <?php echo $data_barang_medis->MBMDS_KEL_PERSEDIAAN_OBAT=='0' ? " checked ":''; ?> value="0"> None
							</td>
						</tr>
					</table>
				</div>
				

			</div>	
			<br/><br/><br/>
			<div class="span4 well " style="margin-top: 10px;">
				<div class="control-group">
					<table id="databarang" style="display: none;">
						<tr>
							<td class="title">User Id</td>
							<td><input type="text" disabled value="<?php echo $user_id ? $user_id:"";?>" id="userid" name="userid" class="userid" /></td>
						</tr>

						<tr>
							<td class="title">Nama</td>
							<td><input type="text" disabled value="<?php echo $fullname ? $fullname:"";?>"  id="nama_petugas" name="namabarang2" class="namabarang2" /></td>
						</tr>
					</table>

					<h5>Master Barang Terakhir</h5>
					<table>
						<tr>
							<td class="title">Kode Barang</td>
							<td><input type="text" disabled  value="<?php echo $barang_terakhir['MBMDS_KODE'] ? $barang_terakhir['MBMDS_KODE']:''; ?>" id="kodebarangterakhir" name="kodebarangterakhir" class="kodebarangterakhir" /></td>
						</tr>

						<tr>
							<td class="title">Nama Barang </td>
							<td><input type="text" disabled value="<?php echo $barang_terakhir['MBMDS_NAMA_DAGANG'] ? $barang_terakhir['MBMDS_NAMA_DAGANG']:''; ?>" id="namabarangterakhir" name="namabarangterakhir" class="namabarangterakhir" /></td>
						</tr>

					</table>
					<br/>
					<h5 style="display: none;">Master Barang Lawan</h5>
					<table style="display: none;" >
						<tr>
							<td class="title">Kode Barang</td>
							<td><input type="text" disabled  id="kodebaranglawan" name="kodebaranglawan" class="kodebaranglawan" /></td>
						</tr>

						<tr>
							<td class="title">Nama Barang </td>
							<td><input type="text" disabled  id="namabaranglawan" name="namabaranglawan" class="namabaranglawan" /></td>
						</tr>
					</table>
				</div>

			</div>
		</div>

		<br/><br/><br/>
		<div class="row-fluid well" style="font-weight:bold">
			<input type="checkbox" class="opsichecked" <?php if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_BRG_JADI){ echo "checked"; }?> name="checkoption[barangjadi]" value="1"/> Barang Jadi &nbsp;
			<input type="checkbox" class="opsichecked" <?php if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_ANTIBIOTIK){ echo "checked"; }?> name="checkoption[antibiotik]" value="1"/> Antibiotik &nbsp;
			<!-- <input type="checkbox" class="opsichecked" <?php if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_BRG_JADI){ echo "checked"; }?> name="checkoption[alkes]" value="1"/> Alkes &nbsp; -->
			<input type="checkbox" class="opsichecked" <?php if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_AMHP){ echo "checked"; }?> name="checkoption[stsamhp]" value="1"/> Sts.AMHP &nbsp;
			<input type="checkbox" class="opsichecked" <?php if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_ISGENERIK){ echo "checked"; }?> name="checkoption[generik]" value="1"/> Generik &nbsp;
			<input type="checkbox" class="opsichecked" <?php if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_SITOSTATIKA){ echo "checked"; }?> name="checkoption[sitostatika]" value="1"/> Sitostatika &nbsp;
			<input type="checkbox" class="opsichecked" <?php if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_HERBAL){ echo "checked"; }?> name="checkoption[herbal]" value="1"/> Herbal &nbsp;
			<input type="checkbox" class="opsichecked" <?php if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_IS_HIGH_ALERT){ echo "checked"; }?> name="checkoption[highalert]"  value="1"/> High Alert &nbsp;
			<input type="checkbox" class="opsichecked" <?php if(!empty($data_barang_medis) && $data_barang_medis->MBMDS_ISAKTIF){ echo "checked"; }?> name="checkoption[aktif]"  value="1"/> Aktif &nbsp;	
			<input type="checkbox" class="opsichecked" <?php if(!empty($data_barang_medis)){ if($data_barang_medis->MBMDS_IS_ALLOW_STOK_MINUS){ echo "checked"; }else{ echo "unchecked"; } }else{ echo "checked"; }?> name="checkoption[allow_minus]"  value="1"/> Boleh Stok Minus &nbsp;	
			<input type="checkbox" class="opsichecked" <?php if(!empty($data_barang_medis)){ if($data_barang_medis->MBMDS_IS_OBAT_PENELITIAN){ echo "checked"; }else{ echo "unchecked"; } }else{ echo "unchecked"; }?> name="checkoption[obat_penelitian]"  value="1"/> Obat Penelitian &nbsp;	
			<input type="checkbox" class="opsichecked" <?php if(!empty($data_barang_medis)){ if($data_barang_medis->MBMDS_IS_RISK_SHARING){ echo "checked"; }else{ echo "unchecked"; } }else{ echo "unchecked"; }?> name="checkoption[mbmds_is_risk_sharing]"  value="1"/> Risk Sharing &nbsp;	
			<input type="checkbox" class="opsichecked" <?php if(!empty($data_barang_medis)){ if($data_barang_medis->MBMDS_IS_CITO){ echo "checked"; }else{ echo "unchecked"; } }else{ echo "unchecked"; }?> name="checkoption[mbmds_is_cito]"  value="1"/> Cito &nbsp;
			<input type="checkbox" class="opsichecked" <?php if(!empty($data_barang_medis)){ if($data_barang_medis->MBMDS_IS_PRIVILEDGES){ echo "checked"; }else{ echo "unchecked"; } }else{ echo "unchecked"; }?> name="checkoption[mbmds_is_priviledges]"  value="1"/> Priviledges &nbsp;	
			<br>
			<input type="checkbox" class="opsichecked" <?php if(!empty($data_barang_medis)){ if($data_barang_medis->MBMDS_IS_PRB){ echo "checked"; }else{ echo "unchecked"; } }else{ echo "unchecked"; }?> name="checkoption[mbmds_is_prb]"  value="1"/> PRB (Pelayanan Rujuk Balik) &nbsp;	
			<input type="checkbox" class="opsichecked" <?php if(!empty($data_barang_medis)){ if($data_barang_medis->MBMDS_IS_ALLOW_KIRIM){ echo "checked"; }else{ echo "unchecked"; } }else{ echo "unchecked"; }?> name="checkoption[mbmds_is_allow_kirim]"  value="1"/> Ijinkan dikirim ekspedisi &nbsp;	
			<input type="checkbox" class="opsichecked" <?php if(!empty($data_barang_medis)){ if($data_barang_medis->MBMDS_IS_OBAT_KRONIS){ echo "checked"; }else{ echo "unchecked"; } }else{ echo "unchecked"; }?> name="checkoption[mbmds_is_obat_kronis]"  value="1"/> Obat Kronis &nbsp;	
		</div>
		
	</form>
	<br/><br/>


	<div id="containerformbarang" class="row-fluid well">
		<div id="tabs" >
			<ul class="nav tabs nav-tabs">
				<li><a href="#tabs-1" class="active">PABRIK</a></li>
				<li><a href="#tabs-2">SUPPLIER</a></li>
				<li><a href="#tabs-3">STOK GUDANG</a></li>
				<!-- <li><a href="#tabs-4" data-toggle="tab">BARANG SETARA</a></li> -->
				<li><a href="#tabs-5" data-toggle="tab">FORMULARIUM</a></li>
				<li><a href="#tabs-6" data-toggle="tab">FORNAS</a></li>
				<li><a href="#tabs-17" data-toggle="tab">NON REGISTER</a></li>
				<li><a href="#tabs-16" data-toggle="tab">E-KATALOG</a></li>
				<li><a href="#tabs-7" data-toggle="tab">ISI</a></li>
				<li><a href="#tabs-8" data-toggle="tab">GENERIK</a></li>
				<li><a href="#tabs-15" data-toggle="tab">INTERAKSI OBAT</a></li>
				<li><a href="#tabs-13" data-toggle="tab">HARGA BARANG</a></li>
				<li><a href="#tabs-18" data-toggle="tab" class="tabs-18">TERAPI ANTIBIOTIK</a></li>
				<li><a href="#tabs-14" class="harga_barang_hot" data-toggle="tab">HARGA HOT/ALKES JKN</a></li>
				<li><a href="#tabs-19" data-toggle="tab" class="tabs-18">OBAT DPHO/BPJS</a></li>

			</ul>

			<div id="tabs-1">
				<p>
					<?php $this->load->view('master/mst_farmasi_tab_pabrik'); ?>
				</p>
			</div>
			<div id="tabs-2">
				<p>
					<?php $this->load->view('master/mst_farmasi_tab_supplier'); ?>
				</p>
			</div>
			<div id="tabs-3">
				<?php $this->load->view('master/mst_farmasi_tab_stok_gudang_handsontable'); ?>
			</div>
			<div id="tabs-7">
				<?php $this->load->view('master/mst_farmasi_tab_isi'); ?>
			</div>  
			<div id="tabs-8">
				<?php $this->load->view('master/mst_farmasi_tab_generik'); ?>
			</div>

			<div id="tabs-5">
				<?php $this->load->view('master/mst_farmasi_tab_formularium'); ?>
			</div>
			<div id="tabs-6">
				<?php $this->load->view('master/mst_farmasi_tab_fornas'); ?>
			</div>
			<div id="tabs-13">
				<?php $this->load->view('master/mst_farmasi_tab_harga_barang_handsontable'); ?>
			</div>
			<div id="tabs-14">
				<?php $this->load->view('master/mst_farmasi_tab_harga_barang_hot'); ?>
			</div>
			<div id="tabs-15">
				<?php $this->load->view('master/mst_farmasi_tab_interaksi_obat'); ?>
			</div>
			<div id="tabs-16">
				<?php $this->load->view('master/mst_farmasi_tab_ekatalog'); ?>
			</div>
			<div id="tabs-17">
				<?php $this->load->view('master/mst_farmasi_tab_nonregister'); ?>
			</div>
			<div id="tabs-18">
				<?php $this->load->view('master/mst_farmasi_tab_terapi_antibiotik'); ?>
			</div>

			<div id="tabs-19">
				<?php $this->load->view('master/mst_farmasi_tab_mapping_dpho'); ?>
			</div>

		</div>
		<br/><br/><br/>
	</div>
	<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
		<div class="spinner"></div>
		<div class="div-notif">
			<span id="notif" class="label label-important"></span>
		</div>
	</div>
	<?php $this->load->view('master/view_modal_pencarian_master_barang.php'); ?>

	<!-- javascript here -->
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
	<script type="text/javascript">
		function cari_master_barang(){
			$('.myModalPencarianMasterBarang').modal('show');
		//window.setTimeout($('.search_item').focus(),3000);
		}
		function clear_form_elements(ele) {

			$(ele).find(':input').each(function() {
				switch(this.type) {
				case 'password':
				case 'select-multiple':
				case 'select-one':
				case 'text':
				case 'textarea':
					$(this).val('');
					break;
				case 'checkbox':
				case 'radio':
					this.checked = false;
				}
			});

		}

	//On Click Event tab 
	$("ul.tabs li").click(function() { // function used for reload tab content with ajax, created by Ardhitya wiedha irawan
	    $("ul.tabs li").removeClass("active"); //Remove any "active" class
	    $(this).addClass("active"); //Add "active" class to selected tab
	    return false;
	});




	$(document).on("keydown", "input,select,textarea", function(event) {
		if(event.keyCode == 13){
			var formInput = $(document).find('input,select,textarea');
			var idx = formInput.index(this);
			if(idx > -1 && (idx+1 < formInput.length)){
				var nextInput = formInput[idx+1];
				while((nextInput.disabled || nextInput.type == "hidden") && (idx+1 < formInput.length)){
					idx++;
					nextInput = formInput[idx+1];
				}
				nextInput.focus();
			}
			return false;
		}
	});

	function init(){
		$.ajax({
			url: '<?php echo site_url('/master/mst_farmasi/tab_pabrik'); ?>',   
			type: 'post',
			success: function(response) {
				$('#contenttab').html(response);
				return true;
			}
		});
	}
	init();


</script>

<script type="text/javascript">
	let harusIsiFornasTerlebihDahulu = 0;


	function validasiSimpanBarang(){
		$.ajax({
			url: '<?php echo site_url('master/mst_farmasi/validasiSimpanBarang') ?>',
			type: 'POST',
			data: {
				data_master:$('#formaddmasterbarangfarmasi').serializeObject(),
				data_pabrik:$('#frominputpabrik').serializeObject()
			},
			dataType: 'json',
			success: function(response) {
				$("#loading").modal('hide');

				return false;
			}
		});
	}

	$("#btnAksiSimpan").click(function(){
		if($("#NamaObat").val()==""){
			bootbox.alert("Nama Obat harus diisi.");
			$("#NamaObat").select();
			return false;
		}
		if($("#NamaBarang").val()==""){
			bootbox.alert("Nama Barang harus diisi.");
			$("#NamaBarang").select();
			return false;
		}
		
		if($("#jnsBarang").val()==""){
			bootbox.alert("Jenis Barang harus diisi.");
			$("#jnsBarang").select();
			return false;
		}

		if($("#subKelasTerapi").val()=="" && $("#jnsBarang").val()!="AT"){
			bootbox.alert("Sub kelas terapi harus diisi.");
			$("#jnsBarang").select();
			return false;
		}

		if($("#namapabrik").val()==""){
			bootbox.alert("Data pabrik harus diisi.");
			$("#jnsBarang").select();
			return false;
		}
		
		

		if(harusIsiFornasTerlebihDahulu==0 && $("#jnsBarang").val()==="OB" && ($('#master_mst_farmasi_tab_fornas').handsontable('getData')=="" || $('#master_mst_farmasi_tab_fornas').handsontable('getData')==undefined)){

			bootbox.dialog(
				'Apakah obat ini termasuk obat fornas? Jika Iya, silakan lengkapi data pada tab fornas.',
				[
				{
					"label" : "Ya",
					"class" : "btn-success",
					"callback": function(e) {
						harusIsiFornasTerlebihDahulu=1;
						$("#ui-id-5").click();
					}
				},
				{
					"label" : "Tidak",
					"class" : "btn-danger",
					"callback": function(e) {
						harusIsiFornasTerlebihDahulu= 2;
						$("#btnAksiSimpan").click();
					}
				}
				],
				{
					headerClass:'btn-info',
					headerTitle:'Konfirmasi Obat Fornas',
				}
				);

			return false;
		}


		if($("#kelompokbarang").val()==""){
			bootbox.alert("Kelompok Barang harus diisi.");
			$("#kelompokbarang").select();
			return false;
		}
		if($("#golonganobat").val()==""){
			bootbox.alert("Golongan Obat harus diisi.");
			$("#golonganobat").select();
			return false;
		}

		if($(".namagenerik").select2("val")==""){
			//alert("Maaf, Untuk melanjutkan proses penyimpanan Anda harus mengisi nama generik obat pada tab generik.");
			bootbox.dialog(
				'Maaf, Untuk melanjutkan proses penyimpanan Anda harus mengisi nama generik obat pada tab generik.',
				[
				{
					"label" : "Ya",
					"class" : "btn-success",
					"callback": function(e) {
						$("#ui-id-9").click();
					}
				}
				],
				{
					headerClass:'btn-info',
					headerTitle:'Konfirmasi Obat Generik',
				}
				);

			return false;	
		}

		bootbox.dialog(
			'Apa anda yakin ingin menyimpan data?',
			[
			
			{
				"label" : "Tidak",
				"class" : "btn-danger",
				"callback": function(e) {
					
				}
			},
			{
				"label" : "Ya",
				"class" : "btn-success",
				"callback": function(e) {
					$.ajax({
						url: '<?php echo site_url('master/mst_farmasi/simpanMasterBarang') ?>',
						type: 'POST',
						data: {
							data_master:$('#formaddmasterbarangfarmasi').serializeObject(),
							data_pabrik:$('#frominputpabrik').serializeObject()
						},
						dataType: 'json',
						success: function(response) {
							$("#loading").modal('hide');

							if(response.no_transaksi && response.id_transaksi){
								$('.kode_barang').val(response.no_transaksi);
								$('.id_barang').val(response.id_transaksi);
								if(callActionSimpanNamaGenerik){
									actionSimpanNamaGenerik();
								}

								if(callActionSimpanFornas){
									actionSimpanFornas();
								}

								bootbox.alert("Data berhasil tersimpan!");
								load_barang_terakhir();
							}else{
								bootbox.alert("Gagal menyimpan data, silakan ulangi lagi!");

							}
							return false;
						}
					});
				}
			}
			],
			{
				headerClass:'btn-success',
				headerTitle:'Konfirmasi Proses',
			}
			);

		
	


		return false;
	});

	$(document).on('click', '#btnAksiUnduh', function(){		
		var urldownload = "<?php echo site_url('master/mst_farmasi/downloadExcel/print/1') ?>";
		$.fileDownload(urldownload, {
			preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
			failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
			httpMethod: "POST",
			data: $('#formaddmasterbarangfarmasi').serialize()
		});
		return false;		
	});

	$("#btnAksiHapus").click(function(){
		if($('.kode_barang').val()==''){
			bootbox.alert("Tidak ada data yang bisa dihapus.");
			return false;
		}

		bootbox.confirm("Apakah Anda yakin menghapus data ini ?", function(hapus_pasien){
			if (hapus_pasien==true){ 
				$("#loading").modal('show');
				$.ajax({
					url: '<?php echo site_url('master/mst_farmasi/hapusMasterBarang') ?>',
					type: 'POST',
					data: {
						data_master:$('#formaddmasterbarangfarmasi').serializeObject(),
						data_pabrik:$('#frominputpabrik').serializeObject()
					},
					success: function(response) {
						$("#loading").modal('hide');
						bootbox.alert(response);
						return false;
					}
				});
			}
		});
		

		return false;
	});

	function load_kode_barang(){
		$.ajax({
			url: "<?php echo site_url('master/mst_farmasi/generateKodeBarang') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				data_master:$('#formaddmasterbarangfarmasi').serializeObject()
			},
		})
		.done(function(response) {
			console.table(response);

		})
		.always(function(response) {
		//alert(response);
		});


	}

	function load_barang_terakhir(){
		$.ajax({
			url: "<?php echo site_url('master/mst_farmasi/get_barang_terakhir/json') ?>",
			type: 'GET',
			dataType: 'json',
		})
		.done(function(response) {
			if(response.MBMDS_KODE){
				$('#kodebarangterakhir').val(response.MBMDS_KODE);
			}
			if(response.MBMDS_NAMA_DAGANG){
				$('#namabarangterakhir').val(response.MBMDS_NAMA_DAGANG);
			}

		})
		.always(function(response) {
		//alert(response);
		});


	}

	$(document).ready(function() { 
		var rownumber =0;

		function initvar(){
			rownumber = 1;
		}
		$('#btnAksiTambah').on('click', function(evt) {
			window.location.href='<?php echo site_url('/master/mst_farmasi'); ?>';
		});

		$(document).on('click', '#btnTambah', function() {
			tambahDetilResep();
		});


		$(function() {
			$( "#tabs" ).tabs({ active: 0 });
		});

		function tambahDetilResep() {

			rownumber = 1 + $('#detilInput tr').length;
			var sampelrow = $('tbody#emptyDetilInput').html().replace(/blanko/gi, rownumber);
			$('tbody#detilInput').append(sampelrow);

			$("#supplierselect_"+rownumber).select2({
				width:'100%'
			}); 

			var stringel = "#supplierselect_"+rownumber;

			$("#supplierselect_"+rownumber).on("change", function(e) { 
				var idsupplier = $("#supplierselect_1").val();
				var active = $(stringel+" option:selected ").data('active');
				var identitas = $(stringel+" option:selected ").data('identitas');
				$("#supplieraktif_"+identitas).attr('checked','checked');
			});


		};


		initvar();

		$(document).on('click', '#btnTambah_akses_cara_bayar', function() {
			tambahAksesCaraBayar();
		});

		function tambahAksesCaraBayar() {

			rownumber = 1 + $('#detilInputAksesCaraBayar tr').length;
			var sampelrow = $('tbody#hiddenAksesCaraBayar').html().replace(/blanko/gi, rownumber);
			$('tbody#detilInputAksesCaraBayar').append(sampelrow);

			$("#supplierselect_"+rownumber).select2({
				width:'100%'
			}); 
			$(".selectaksescarabayar").on("change", function(e) { 
				var idcarabayar = $(this).val();
				var active = $(this).find('option:selected').data('active');
				var identitas = $(this).find('option:selected').data('identitas');
				var datak = 1;

				$("#td_aksesJenisBayar_"+identitas).html('loading');
				var url_load = '<?php echo site_url("master/mst_farmasi/loadJenisCaraBayarByParent"); ?>/'+idcarabayar +'/'+identitas ;
				$("#td_aksesJenisBayar_"+identitas).load(url_load);



			});



		};

		function loadJenisJaminan(sel,identitas){
			var idcarabayar = sel.options[sel.selectedIndex].value; 
			$("#td_aksesJenisJaminan_"+identitas).html("loading...");
			var url_load = '<?php echo site_url("master/mst_farmasi/loadJenisJaminan"); ?>/'+idcarabayar+'/'+identitas ;
			$("#td_aksesJenisJaminan_"+identitas).load(url_load);
			$("#hidden_input_jenis_cara_bayar_"+identitas).value= sel.options[sel.selectedIndex].innerHTML;
		}
		function sethiddenpaket(sel,identitas){
			$("#hidden_input_paket_jaminan_"+identitas).val(sel.options[sel.selectedIndex].innerHTML);	
		}

		var rownumber_append_stok_barang = 0;

		$(document).on('click', '#btn-tambah-stok-gudang', function() {
			append_stok_barang();
		});


		$(document).on('click', '#btnHapus_stok_barang', function() {
			if ($('#data_input_stok_barang tr').length > 0) {
				$('tbody#data_input_stok_barang tr:last').remove(); 

			};
		});

		function append_stok_barang() {
			rownumber_append_stok_barang = 1 + $('#data_input_stok_barang tr').length;
			var sampelrow = $('tbody#tamplate_append_stok_barang').html().replace(/blanko/gi, rownumber_append_stok_barang);
			$('tbody#data_input_stok_barang').append(sampelrow);

		};




		$(function () {
			$('#jnsBarang').change(function() {
				ambil_kelompok_barang();
			});
		});

		$(function () {
			$('#MBMDS_IS_HOT').change(function() {
				checkishot();
			});
		});
		checkishot();
		ambil_kelompok_barang();

		<?php if(defined('FARMASI_AUTO_NAMA_DAGANG') && FARMASI_AUTO_NAMA_DAGANG === false) : ?>
			$('#NamaBarang').select2({
				initSelection: function(element, callback) {
					return $.ajax({
						type: "POST",
						url: "<?php echo site_url('master/mst_farmasi/get_nama_barang') ?>",
						dataType: 'json',
						data: {
							nama_barang: (element.val())
						}
					}).done(function(data) {
						callback(data[0]);
					});
				},
				placeholder: 'Ketik Nama Barang',
				minimumInputLength: 3,
				createSearchChoice: function(term, data) {
					return {id:term, text:term};
				},
				ajax: {
					url: "<?php echo site_url('master/mst_farmasi/get_nama_barang') ?>",
					dataType: 'json',
					data: function(term, page) {
						return {
							q: term
						};
					},
					results: function(data, page) {
						return {
							results: data
						};
					}
				}
			});
		<?php endif ?>

		$('#NamaObat').select2({
			initSelection: function(element, callback) {
				return $.ajax({
					type: "POST",
					url: "<?php echo site_url('master/mst_farmasi/get_nama_obat') ?>",
					dataType: 'json',
					data: {
						nama_barang: (element.val())
					}
				}).done(function(data) {
				//callback(data[0]);
				});
			},
			placeholder: 'Ketik Nama Barang',
			minimumInputLength: 3,
			createSearchChoice: function(term, data) {
				return {id:term, text:term};
			},
			ajax: {
				url: "<?php echo site_url('master/mst_farmasi/get_nama_obat') ?>",
				dataType: 'json',
				data: function(term, page) {
					return {
						q: term
					};
				},
				results: function(data, page) {
					return {
						results: data
					};
				}
			}

		}).on('change', function() {
			generateNamaDagang();
		});
		<?php if($data_barang_medis){ ?>
			setTimeout(function(){ 
				
				$("#NamaObat").select2("data", { id: "<?php echo $data_barang_medis ? addslashes($data_barang_medis->MBMDS_NAMA_OBAT):''; ?>" , text: "<?php echo $data_barang_medis ? addslashes($data_barang_medis->MBMDS_NAMA_OBAT):''; ?>" });
			},1500);
		<?php }?>

		setTimeout(function(){
			<?php 
			if(!empty($_GET['tab'])=='harga'){
				echo "$('[href=\"#tabs-13\"]').click();";
				echo "$('.msgPenerimaan').removeClass('hide');";
			}
			?>
		},1000);

		$("#subKelasTerapi").select2({placeholder: 'Pilih Sub Kelas Terapi', width: '220px', containerCssClass: "wrap"});

	});

function checkishot(){
	if($('#MBMDS_IS_HOT').val()>0){
		$(".harga_barang_hot").css({display:"block"});
	}else{
		$(".harga_barang_hot").css({display:"none"});
	}
}
function ambil_kelompok_barang(){
	var jenis_barang = $('#jnsBarang').val();
	if(jenis_barang==''){
		return false;
	}
	$.ajax({
		url: '<?php echo site_url('master/mst_farmasi/load_kelompok_barang') ?>',
		type: 'post',
		data: {jenis_barang:jenis_barang},
		dataType: 'json',
		success: function(response) {

			$('#kelompokbarang').html('');
			$('#kelompokbarang').attr('disabled', false);
			var numberOfMngrName = 0;

			for(var i=0;i<response.length;i++){

				$('#kelompokbarang').append($("<option/>", {
					value: response[i].RKBRGM_KODE,
					text: response[i].RKBRGM_NAMA
				}));   
			}

			selectionDataKelompok();

		    //$("#kelompokbarang").val($("#periode_stok_opname option:last").val());

		}
	});
	return false;
}

function selectionDataKelompok(){
	<?php
	$valkel=$data_barang_medis && $data_barang_medis->REF_KEL_BRNG_MDS_RKBRGM_KODE ? $data_barang_medis->REF_KEL_BRNG_MDS_RKBRGM_KODE:'';
	$kel=$data_barang_medis && $data_barang_medis->KELOMPOK_BARANG ? $data_barang_medis->KELOMPOK_BARANG:'';
	?>
	$("#kelompokbarang").find("option:contains('<?php echo $kel; ?>')").each(function(){
		if($(this).text() == '<?php echo $kel; ?>'){
			$(this).attr("selected","selected");
		}
	});
}

function generateNamaDagang(){
	var namaobat = $("#NamaObat").val();
	var sediaan  = $("#sediaanbarang option:selected").text();
	$("#kekuatanObat").val($("#kekuatanObat").val().replace(",","."));
	var kekuatan = $("#kekuatanObat").val().replace(",",".");
	var satuankekuatan = $("#satuankekuatan option:selected").text();
	var volumeBarang = $("#volumeBarang").val();
	var satuanVolume = $("#satuanVolume option:selected").text();
	
	if(volumeBarang){
		volumeBarang = ", "+volumeBarang;
	}

	
	var namaDagang =  namaobat + " " + sediaan +" " + kekuatan +" " + satuankekuatan +" " + volumeBarang +" " + satuanVolume ;
	
	<?php if(!defined('FARMASI_AUTO_NAMA_DAGANG') || FARMASI_AUTO_NAMA_DAGANG === true) : ?>
		$("#NamaBarang").val(namaDagang);
	<?php endif ?>

	$('p#notifTeks').text('Anda melakukan perubahan data.Sebelum meninggalkan halaman ini, jangan lupa melakukan penyimpanan dengan menekan tombol simpan di atas.');
	$('p#notifJudul').text('Peringatan');
	$('#notifikasi').fadeIn('500');
	//window.setTimeout("$('#notifikasi').fadeOut('500')",3000);
	

}
</script>
