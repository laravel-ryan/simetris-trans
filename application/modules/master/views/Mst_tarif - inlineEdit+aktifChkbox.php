<h4>Manajemen Master Tarif</h4>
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
} if (!empty($error)) {
    ?>
    <div class="alert alert-error">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo $error; ?>
    </div>
    <?php
}
?>
<style>
.table a{
	color: #000000;
	text-decoration: none;
	font-style: normal;
}
.table a:hover{
	color: #0000FF;
	text-decoration: none;
	font-style: normal;
}
.heightKategori{
	min-height:300px !important;
}
.paddKategori{
	padding: 6px 6px 6px 6px;
}
</style>
<div class="btn-group">
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('503','ADD'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('503','EDIT'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('503','DELETE'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" method="post" id="formTarif" action="<?php echo site_url('master/mst_tarif/save'); ?>">
<div class="row-fluid">
	<div class="span6">
		<div class="control-group">
			<label class="control-label" for="inputKode">Kode Tarif</label>
			<div class="controls">
				<input type="hidden" id="aksi" name="aksi" disabled>
				<input type="text" id="inputKode" name="kode" placeholder="" disabled required><i class="icon-asterisk"></i>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputProduk">Produk</label>
			<div class="controls">
				<?php showDropdownMasterProduk() ?> <i class="icon-asterisk"></i>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputKelas">Kelas</label>
			<div class="controls">
				<?php showDropdownKelas() ?> <i class="icon-asterisk"></i>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputTgglMulai">Tanggal Mulai</label>
			<div class="controls">
				<div id="datePickerAwal" class="input-append date form_datetime">
					<input class="tanggal" type="text" id="inputTgglMulai" name="tgglMulai" placeholder="" readonly disabled>
					<span class="add-on">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
					</span>
				</div>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputTgglAkhir">Tanggal Akhir</label>
			<div class="controls">
				<div id="datePickerAkhir" class="input-append date">
					<input class="tanggal" type="text" id="inputTgglAkhir" name="tgglAkhir" placeholder="" readonly disabled>
					<span class="add-on">
						<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
					</span>
				</div>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputSuplemen">Suplemen?</label>
			<div class="controls">
				<select name="suplemen" id="inputSuplemen">
					<option value="0">Buku Tarif</option>
					<option value="1">Suplemen</option>
				</select>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputIsAktif">Aktif?</label>
			<div class="controls">
				<input type="checkbox" id="inputIsAktif" name="isAktif" onChange="setCheckValue(this)">
			</div>
		</div>
	</div>
	<div class="span6">
		<div class="control-group">
			<label class="control-label" for="inputJsRS">Jasa RS</label>
			<div class="controls">
				<input type="text" id="inputJsRS" name="jsRS" placeholder="" disabled>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputJsBHP">Jasa BHP</label>
			<div class="controls">
				<input type="text" id="inputJsBHP" name="jsBHP" placeholder="" disabled>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputJsAlat">Jasa Alat</label>
			<div class="controls">
				<input type="text" id="inputJsAlat" name="jsAlat" placeholder="" disabled>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputJsOperator">Jasa Operator</label>
			<div class="controls">
				<input type="text" id="inputJsOperator" name="jsOperator" placeholder="" disabled>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputJsAnesthesi">Jasa Anesthesi</label>
			<div class="controls">
				<input type="text" id="inputJsAnesthesi" name="jsAnesthesi" placeholder="" disabled>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputJsParamedik">Jasa Paramedik</label>
			<div class="controls">
				<input type="text" id="inputJsParamedik" name="jsParamedik" placeholder="" disabled>
			</div>
		</div>
	</div>
</div>
<div class="row-fluid">
	<div class="span12 offset5">
		<button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
		<button type="button" class="btn" id="btn-reset" disabled>Reset</button>
		<button type="button" class="btn btn-danger" id="btn-batal" disabled>Batal</button>
	</div>
</div>
</form>

<div class="row-fluid">
<div class="bs-docs-example span2 heightKategori paddKategori">
	<table id="listProduk" class="table table-striped table-bordered table-hover">
		<thead>
			<tr>
				<th>Kategori Produk</th>
			</tr>
		</thead>
		<tbody>
			<?php
			
				if (!function_exists('writeArrayTreeProduk')) {
					function writeArrayTreeProduk($mainArr, $subArr, $lvl, $parent) {
						for($i=0; $i<sizeof($subArr); $i++){
							if($subArr[$i]['parent'] == $parent){
								$tab='';
								for($j=1; $j<$lvl; $j++){
									$tab = $tab.'&nbsp;&nbsp;&nbsp;&nbsp;';
								}
								
								if($subArr[$i]['group'] == 1){
									echo '<tr id="' . $subArr[$i]['kode'] . '" class="valueProd" onClick="getTarifByProduk(' . $subArr[$i]['kode'] . ')"  style="cursor: pointer;">';
								}else{
									echo '<tr id="" class="valueProd" onClick=""  style="cursor: normal;">';
								}
								echo '<td>' . $tab . $subArr[$i]['kode'] .' '. $subArr[$i]['nama'] . '</td>';
								echo '</tr>';
								
								$childArr = getChildArray($mainArr,$subArr[$i]['kode']);
								if(sizeof($childArr) > 0){
									writeArrayTreeProduk($mainArr, $childArr, $lvl+1, $subArr[$i]['kode']);
								}
							}
						}
					}
				}

				if (!empty($kategoriProduk)) {
					while ($row = oci_fetch_array($kategoriProduk, OCI_RETURN_LOBS)){
						$dataProduk[] = array(
							'kode' => $row['MPRO_KODE'],
							'nama' => $row['MPRO_NAMA'],
							'group' => !empty($row['MPRO_ISGROUP']) ? $row['MPRO_ISGROUP'] : ' ',
							'parent' => ($row['MPRO_PARENT'] != '') ? $row['MPRO_PARENT'] : ' '
						);
					}
					
					writeArrayTreeProduk($dataProduk, $dataProduk, 1, '0');
				}
			?>
		</tbody>
	</table>
	<form id="formProduk" method="post" action="<?php echo site_url("master/mst_tarif/get_tarif_by_produk"); ?>">
		<input type="hidden" name="idProduk" id="idProduk" value="">
	</form>
</div>
<div class="bs-docs-example span10 paddKategori">
    <input class="input-medium" id="kataKunci" placeholder="Cari tarif" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
    <table id="list-data" class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Kelas</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Akhir</th>
                <th>Jasa RS</th>
                <th>Jasa BHP</th>
                <th>Jasa Alat</th>
                <th>Jasa Operator</th>
                <th>Jasa Anesthesi</th>
                <th>Jasa Paramedik</th>
                <th>Tarif</th>
                <th>User Update</th>
                <th>Waktu Update</th>
            </tr>
        </thead>
        <tbody>
            <?php
			
			if (!function_exists('writeArrayTreeTarif')) {
				function writeArrayTreeTarif($mainArr, $subArr, $lvl, $parent) {
					for($i=0; $i<sizeof($subArr); $i++){
						if(strcmp($subArr[$i]['parent'],$parent) == 0){
							if(strcmp($subArr[$i]['kode'],'x') == 0){
								$tab='';
								for($j=1; $j<$lvl; $j++){
									$tab = $tab.'&nbsp;&nbsp;&nbsp;&nbsp;';
								}
								echo '<tr id="' . $subArr[$i]['kode'] . '" class="value">';
								echo '<td colspan="13">' . $tab . $subArr[$i]['kodeProduk'] .' '. $subArr[$i]['namaProduk'] . '</td>';
								echo '</tr>';
							}else{
								echo '<tr id="' . $subArr[$i]['kode'] . '" class="value" style="cursor: pointer;">';
								echo '<td>' . $subArr[$i]['namaProduk'] . '</td>';
								
								echo '<td><a href="#" name="kelas" data-name="kelas" data-type="select" data-pk="' . $subArr[$i]['kode'] . '" data-url="'.site_url("master/mst_tarif/saveData")
									.'" data-value="' . $subArr[$i]['kodeKelas'] . '" data-original-title="kelas">' . $subArr[$i]['namaKelas'] . '</a></td>';
								echo '<td>' . '<a href="#" name="tglAwal" data-name="tglAwal" data-type="date" data-viewformat="dd-mm-yyyy" data-pk="' . $subArr[$i]['kode'] . '" data-url="'.site_url("master/mst_tarif/saveData")
									.'" data-original-title="tanggal awal">' . $subArr[$i]['tglAwal']  . '</a></td>';
								echo '<td>' . '<a href="#" name="tglAkhir" data-name="tglAkhir" data-type="date" data-viewformat="dd-mm-yyyy" data-pk="' . $subArr[$i]['kode'] . '" data-url="'.site_url("master/mst_tarif/saveData")
									.'" data-original-title="tanggal akhir">' . $subArr[$i]['tglAkhir']  . '</a></td>';
								echo '<td style="text-align:right">' . '<a href="#" name="jasaRS" data-name="jasaRS" data-type="text" data-pk="' . $subArr[$i]['kode'] . '" data-url="'.site_url("master/mst_tarif/saveData")
									.'" data-original-title="jasa RS">' . $subArr[$i]['jsRS'] . '</a></td>';
								echo '<td style="text-align:right">' . '<a href="#" name="jasaBHP" data-name="jasaBHP" data-type="text" data-pk="' . $subArr[$i]['kode'] . '" data-url="'.site_url("master/mst_tarif/saveData")
									.'" data-original-title="jasa BHP">' . $subArr[$i]['jsBHP'] . '</a></td>';
								echo '<td style="text-align:right">' . '<a href="#" name="jasaAlat" data-name="jasaAlat" data-type="text" data-pk="' . $subArr[$i]['kode'] . '" data-url="'.site_url("master/mst_tarif/saveData")
									.'" data-original-title="jasa Alat">' . $subArr[$i]['jsAlat'] . '</a></td>';
								echo '<td style="text-align:right">' . '<a href="#" name="jasaOper" data-name="jasaOper" data-type="text" data-pk="' . $subArr[$i]['kode'] . '" data-url="'.site_url("master/mst_tarif/saveData")
									.'" data-original-title="jasa Operator">' . $subArr[$i]['jsOperator'] . '</a></td>';
								echo '<td style="text-align:right">' . '<a href="#" name="jasaAnes" data-name="jasaAnes" data-type="text" data-pk="' . $subArr[$i]['kode'] . '" data-url="'.site_url("master/mst_tarif/saveData")
									.'" data-original-title="jasa Anesthesi">' . $subArr[$i]['jsAnesthesi'] . '</a></td>';
								echo '<td style="text-align:right">' . '<a href="#" name="jasaParam" data-name="jasaParam" data-type="text" data-pk="' . $subArr[$i]['kode'] . '" data-url="'.site_url("master/mst_tarif/saveData")
									.'" data-original-title="jasa Paramedik">' . $subArr[$i]['jsParamedik'] . '</a></td>';
									
								echo '<td style="text-align:right">' . $subArr[$i]['tarif'] . '</td>';
								echo '<td>' . $subArr[$i]['namaUser'] . '</td>';
								echo '<td>' . $subArr[$i]['lastUpd'] . '</td>';
								echo '</tr>';
							}
							
							$childArr = getChildArray($mainArr,$subArr[$i]['kodeProduk']);
							if(sizeof($childArr) > 0){
								writeArrayTreeTarif($mainArr, $childArr, $lvl+1, $subArr[$i]['kodeProduk']);
							}
						}
					}
				}
			}

            if (!empty($tarifProduk)) {
                while ($row = oci_fetch_array($tarifProduk, OCI_RETURN_LOBS)) {
						$dataTarif[] = array(
							'kode' => !empty($row['MT_KODE']) ? $row['MT_KODE'] : 'x',
							'kodeProduk' => !empty($row['MPRO_KODE']) ? $row['MPRO_KODE'] : ' ',
							'namaProduk' => $row['MPRO_NAMA'],
							'parent' => $row['MPRO_PARENT'],
							'kodeKelas' => !empty($row['REF_KELAS_RLKS_KODE']) ? $row['REF_KELAS_RLKS_KODE'] : ' ',
							'namaKelas' => !empty($row['RKLS_NAMA']) ? $row['RKLS_NAMA'] : ' ',
							'tglAwal' => !empty($row['MT_TGL_AWAL']) ? orclTimetoDate($row['MT_TGL_AWAL']) : ' ',
							'tglAkhir' => !empty($row['MT_TGL_AKHIR']) ? orclTimetoDate($row['MT_TGL_AKHIR']) : ' ',
							'jsRS' => !empty($row['MT_JSRS']) ? number_format($row['MT_JSRS'], 2, ',', '.') : ' ' ,
							'jsBHP' => !empty($row['MT_JSRS']) ? number_format($row['MT_JSBHP'], 2, ',', '.') : ' ' ,
							'jsAlat' => !empty($row['MT_JSRS']) ? number_format($row['MT_JSALAT'], 2, ',', '.') : ' ' ,
							'jsOperator' => !empty($row['MT_JSRS']) ? number_format($row['MT_JPOPERATOR'], 2, ',', '.') : ' ' ,
							'jsAnesthesi' => !empty($row['MT_JSRS']) ? number_format($row['MT_JPANESTHESI'], 2, ',', '.') : ' ' ,
							'jsParamedik' => !empty($row['MT_JSRS']) ? number_format($row['MT_JPPARAMEDIK'], 2, ',', '.') : ' ' ,
							'tarif' => !empty($row['MT_JSRS']) ? number_format($row['MT_TARIF'], 2, ',', '.') : ' ' ,						
							'kodeUser' => !empty($row['MT_USERUPDATE']) ? $row['MT_USERUPDATE'] : ' ',
							'namaUser' => !empty($row['MU_USERNAME']) ? $row['MU_USERNAME'] : ' ',
							'lastUpd' => !empty($row['MT_LASTUPDATE']) ? orclTimetoDate($row['MT_LASTUPDATE']) : ' '
						);
				}
					writeArrayTreeTarif($dataTarif, $dataTarif, 1, $group);
            }
			
            if (!empty($tarif)) {
                while ($row = oci_fetch_array($tarif, OCI_RETURN_LOBS)) {
					$tglAwal = orclTimetoDate($row['MT_TGL_AWAL']);
					$tglAkhir = orclTimetoDate($row['MT_TGL_AKHIR']);
                    echo '<tr id="' . $row['MT_KODE'] . '" class="value" style="cursor: pointer;">';
                    echo '<td>' . $row['MPRO_NAMA'] . '</td>';
					
					echo '<td><a href="#" name="kelas" data-name="kelas" data-type="select" data-pk="' . $row['MT_KODE'] . '" data-url="'.site_url("master/mst_tarif/saveData")
						.'" data-value="' . $row['REF_KELAS_RLKS_KODE'] . '" data-original-title="kelas">' . $row['RKLS_NAMA'] . '</a></td>';
					echo '<td>' . '<a href="#" name="tglAwal" data-name="tglAwal" data-type="date" data-viewformat="dd-mm-yyyy" data-pk="' . $row['MT_KODE'] . '" data-url="'.site_url("master/mst_tarif/saveData")
						.'" data-original-title="tanggal awal">' . $tglAwal . '</a></td>';
					echo '<td>' . '<a href="#" name="tglAkhir" data-name="tglAkhir" data-type="date" data-viewformat="dd-mm-yyyy" data-pk="' . $row['MT_KODE'] . '" data-url="'.site_url("master/mst_tarif/saveData")
						.'" data-original-title="tanggal akhir">' . $tglAkhir . '</a></td>';
					echo '<td style="text-align:right">' . '<a href="#" name="jasaRS" data-name="jasaRS" data-type="text" data-pk="' . $row['MT_KODE'] . '" data-url="'.site_url("master/mst_tarif/saveData")
						.'" data-original-title="jasa RS">' . number_format($row['MT_JSRS'], 2, ',', '.') . '</a></td>';
					echo '<td style="text-align:right">' . '<a href="#" name="jasaBHP" data-name="jasaBHP" data-type="text" data-pk="' . $row['MT_KODE'] . '" data-url="'.site_url("master/mst_tarif/saveData")
						.'" data-original-title="jasa BHP">' . number_format($row['MT_JSBHP'], 2, ',', '.') . '</a></td>';
					echo '<td style="text-align:right">' . '<a href="#" name="jasaAlat" data-name="jasaAlat" data-type="text" data-pk="' . $row['MT_KODE'] . '" data-url="'.site_url("master/mst_tarif/saveData")
						.'" data-original-title="jasa Alat">' . number_format($row['MT_JSALAT'], 2, ',', '.') . '</a></td>';
					echo '<td style="text-align:right">' . '<a href="#" name="jasaOper" data-name="jasaOper" data-type="text" data-pk="' . $row['MT_KODE'] . '" data-url="'.site_url("master/mst_tarif/saveData")
						.'" data-original-title="jasa Operator">' . number_format($row['MT_JPOPERATOR'], 2, ',', '.') . '</a></td>';
					echo '<td style="text-align:right">' . '<a href="#" name="jasaAnes" data-name="jasaAnes" data-type="text" data-pk="' . $row['MT_KODE'] . '" data-url="'.site_url("master/mst_tarif/saveData")
						.'" data-original-title="jasa Anesthesi">' . number_format($row['MT_JPANESTHESI'], 2, ',', '.') . '</a></td>';
					echo '<td style="text-align:right">' . '<a href="#" name="jasaParam" data-name="jasaParam" data-type="text" data-pk="' . $row['MT_KODE'] . '" data-url="'.site_url("master/mst_tarif/saveData")
						.'" data-original-title="jasa Paramedik">' . number_format($row['MT_JPPARAMEDIK'], 2, ',', '.') . '</a></td>';
						
                    echo '<td style="text-align:right">' . number_format($row['MT_TARIF'], 2, ',', '.') . '</td>';
                    echo '<td>' . $row['MU_USERNAME'] . '</td>';
                    echo '<td>' . orclTimetoDate($row['MT_LASTUPDATE']) . '</td>';
                    echo '</tr>';
                }
            }
            ?>
        </tbody>
    </table>
</div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
	
<?php if(checkPriviledge('503','EDIT') == ''){ ?>
	
		//AKSI EDIT INLINE
		$.fn.editable.defaults.mode = 'inline';
		
		//EDIT DATA2
		$('a[name=kelas]').editable({
			showbuttons: false,
			source: function(){
				var result;
				$.ajax
				({
					type: 'post',
					url: "<?php echo site_url('master/mst_tarif/getKelas'); ?>",
					global:false,
					async: false,
                    dataType: 'json',
					success: function(str) {
						result = str;
					}
				});		
				return result;	
			},
			display: function(value, sourceData) {
				elem = $.grep(sourceData, function(o){return o.value == value;});
				if(elem.length) {    
					$(this).text(elem[0].text);
				} else {
					$(this).empty(); 
				}
			}   
		});    
		
		$('a[name=tglAwal]').editable({
			format: 'dd-mm-yyyy', 
			showbuttons: false
		});
		$('a[name=tglAkhir]').editable({
			format: 'dd-mm-yyyy', 
			showbuttons: false
		});
		
		var tempPrevJasa = 0;
		var tempNewJasa = 0;
		var indexBaris = 0;
		
		function setJasa(obj,value){
			indexBaris = obj.parentNode.parentNode.rowIndex;
			value = value.replace('.','');
			value = value.replace(',','.');
			var num = new Number(value);
			if(value.indexOf('.') < 0){
				tempNewJasa = num.toFixed(2);
				tempNewJasa = tempNewJasa.replace('.',',');
			}else{
				tempNewJasa = value.replace('.',',');
			}
			ubahTarif(indexBaris,tempPrevJasa,tempNewJasa);
		}
		
		$('a[name=jasaRS]').editable({
			showbuttons: false,
			display: function(value) {
				setJasa(this,value);
				$(this).text(tempNewJasa);
			}
		});	
		$('a[name=jasaRS]').on('click',function(e) {
			tempPrevJasa = this.text;
		});
		
		$('a[name=jasaBHP]').editable({
			showbuttons: false,
			display: function(value) {
				setJasa(this,value);
				$(this).text(tempNewJasa);
			}
		});		
		$('a[name=jasaBHP]').on('click',function(e) {
			tempPrevJasa = this.text;
		});
		
		$('a[name=jasaAlat]').editable({
			showbuttons: false,
			display: function(value) {
				setJasa(this,value);
				$(this).text(tempNewJasa);
			}
		});	
		$('a[name=jasaAlat]').on('click',function(e) {
			tempPrevJasa = this.text;
		});
		
		$('a[name=jasaOper]').editable({
			showbuttons: false,
			display: function(value) {
				setJasa(this,value);
				$(this).text(tempNewJasa);
			}
		});	
		$('a[name=jasaOper]').on('click',function(e) {
			tempPrevJasa = this.text;
		});
		
		$('a[name=jasaAnes]').editable({
			showbuttons: false,
			display: function(value) {
				setJasa(this,value);
				$(this).text(tempNewJasa);
			}
		});	
		$('a[name=jasaAnes]').on('click',function(e) {
			tempPrevJasa = this.text;
		});
		
		$('a[name=jasaParam]').editable({
			showbuttons: false,
			display: function(value) {
				setJasa(this,value);
				$(this).text(tempNewJasa);
			}
		});	
		$('a[name=jasaParam]').on('click',function(e) {
			tempPrevJasa = this.text;
		});
		
<?php } ?>
	
        // for pagination
        var options = {
            optionsForRows : [10,20,50],
            rowsPerPage : 5,
            firstArrow : (new Image()).src="<?php echo base_url('assets/img/firstBlue.gif'); ?>",
            prevArrow : (new Image()).src="<?php echo base_url('assets/img/prevBlue.gif'); ?>",
            lastArrow : (new Image()).src="<?php echo base_url('assets/img/lastBlue.gif'); ?>",
            nextArrow : (new Image()).src="<?php echo base_url('assets/img/nextBlue.gif'); ?>",
            topNav : false
        }
        $('table#list-data').tablePagination(options);
        
		//AKSI PAGINATION KATEGORI PRODUK
        var options2 = {
            optionsForRows : [10,20,50],
            rowsPerPage : 8,
            firstArrow : '',
            prevArrow : (new Image()).src="<?php echo base_url('assets/img/prevBlue.gif'); ?>",
            lastArrow : '',
            nextArrow : (new Image()).src="<?php echo base_url('assets/img/nextBlue.gif'); ?>",
            topNav : false
        }
        //$('table#listProduk').tablePagination(options2);

        $(document).on("click", "button#btn-tambah", function() {
            // remove disabled properties
            enableForm('formTarif');
			clearForm('formTarif');
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
			$('#inputKode').prop('readonly', false);

            // set aksi
            $('#aksi').val('create');
        });

        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('formTarif');
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);
                $('#inputKode').prop('readonly', true);

                // set aksi
                $('#aksi').val('update');
            }
        });

        $(document).on("click", "button#btn-hapus", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#inputKode").val();
                confirm = confirm('anda yakin ingin menghapus data ini?');
                if(confirm == true) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id: kode},
                        url: "<?php echo site_url('master/mst_tarif/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/mst_tarif'); ?>";
                        }
                    });
                }
            }
        });

        $(document).on("click", "button#btn-reset", function() {
			clearForm('formTarif');
        });

        $(document).on("click", "button#btn-batal", function() {
			clearForm('formTarif');
			disableForm('formTarif');
            // reset aksi
            $('#aksi').val('');
        });

        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
			disableForm('formTarif');
			$("#btn-submit").prop('disabled', true);
			$("#btn-reset").prop('disabled', true);
			$("#btn-batal").prop('disabled', true);
			// set aksi
			$('#aksi').val('');
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_tarif/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id);
                    $('#inputProduk').val(str['produk']);
                    $('#inputKelas').val(str['kelas']);
                    $('#inputTgglMulai').val(str['tgglMulai']);
                    $('#inputTgglAkhir').val(str['tgglAkhir']);
                    $('#inputJsRS').val(str['jsRS']);
                    $('#inputJsBHP').val(str['jsBHP']);
                    $('#inputJsAlat').val(str['jsAlat']);
                    $('#inputJsOperator').val(str['jsOperator']);
                    $('#inputJsAnesthesi').val(str['jsAnesthesi']);
                    $('#inputJsParamedik').val(str['jsParamedik']);
                    $('#inputSuplemen').val(str['suplemen']);
					if(str['isAktif'] == '1'){
						$('#inputIsAktif').prop('checked',true);
					}else{
						$('#inputIsAktif').prop('checked',false);
					}
                }
            });
        });

        $(document).on('click', '#search', function () {
            var key = $('#kataKunci').val();
            if(!key.length) {
                alert('Kata kunci pencarian harap diisi..');
                return false
            } else {
                $.ajax({
                    url: "<?php echo site_url('master/mst_tarif/search') ?>",
                    type: 'post',
                    data: {key : key},
                    success: function(html) {
                        $(".value").empty();
                        $("#list-data").append(html);
                    }
                });
            }
        });

        $(document).on('click', '#refresh', function() {
            window.location.href = "<?php echo site_url('master/mst_tarif'); ?>";
        });

    });
</script>

<script type="text/javascript">
		
	function ubahTarif(row,val1,val2){
        var tabelTarif = document.getElementById('list-data');
		val1 = val1.replace('.',''); //hapus pemisah 3 digit ribuan '.'
		var num1 = new Number(val1.replace(',','.')); //format desimal ',' jadi '.'
		var num2 = new Number(val2.replace(',','.'));
		var prevTarif = tabelTarif.rows[row].cells[10].textContent; //letak kolom tarif
		prevTarif = prevTarif.replace('.','') //hapus pemisah 3 digit ribuan '.'
		var num3 = new Number(prevTarif.replace(',','.')); //format desimal ',' jadi '.'
		result = num3-num1+num2;
		result = result.toFixed(2);
		tabelTarif.rows[row].cells[10].textContent = result.replace('.',','); //format desimal '.' jadi ','
	}
	
	//AKSI TR KATEGORI PRODUK
	function getTarifByProduk(id) {
		$('#idProduk').val(id);
		$('#formProduk').submit();
	}		
	
    function disableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = true;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = true;
        }
    }

    function enableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = false;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = false;
        }
    }

    function clearForm(id) {
        var group = document.getElementById(id);
		for (var i = 0; i < group.elements.length; i++){
           if ('submit' != group.elements[i].type && 'reset' != group.elements[i].type){
               group.elements[i].checked = false;
               group.elements[i].value = '';
               group.elements[i].selectedIndex = 0;
           }
       }
    }
	
	function setCheckValue(obj){
		if(obj.checked){
			obj.value = '1';
		}else{
			obj.value = '0';
		}
	}

    window.onload = disableForm('formTarif');
</script>
<script type="text/javascript">
  $(function() {
    $('#datePickerAwal').datetimepicker({
	  format: "dd-MM-yyyy",
      language: 'pt-BR'
    });
  });

  $(function() {
    $('#datePickerAkhir').datetimepicker({
	  format: "dd-MM-yyyy",
      language: 'pt-BR'
    });
  });
</script>