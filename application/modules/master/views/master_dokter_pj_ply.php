<style type="text/css">
.margin-button{
	margin-bottom: 10px;
}
.buttonSimpan{
	margin-right: 20px;
}
.judul{
	margin-bottom: 10px;
}
.tableScroll{
	overflow-x: scroll;
	max-height: 500px;
	display: inline-block;
}
</style>

<div class="row-fluid">
	<div id="content">
		<ul id="tabs" class="nav nav-tabs" data-tabs="tabs">
			<li class="active"><a href="#red" data-toggle="tab">Dokter PJ Pelayanan</a></li>
			<li><a href="#orange" data-toggle="tab">Dokter PJ Sub Pelayanan</a></li>
		</ul>
		<div id="my-tab-content" class="tab-content">
			<div class="tab-pane active" id="red">
				<div class="span8 well">
					<h4 class="judul">Master Dokter Penanggungjawab Per Pelayanan</h4>	
					<form id="dokterPelayanan" method="post">
						<button type="submit" id="simpanPelayanan" class="btn btn-success buttonSimpan">Simpan</button>
						<div class="btn-group">			
							<button type="button" id="ubahForm" class="btn btn-warning">Ubah</button>
							<button type="button" id="batalForm" class="btn btn-danger">Batal</button>
						</div>
						<table class="table table-hover table-bordered">
							<thead>
								<tr>
									<td style="width: 15px;">No</td>
									<td style="min-width: 150px;">Pelayanan</td>
									<td style="width: 150px;">Penanggungjawab</td>
									<td>Master Dokter</td>
								</tr>
							</thead>
							<input type="hidden" id="pel_aksi" name="aksi_pelayanan" required="" value="insert">
							<tbody id="dokterPelayanantbody"></tbody>
						</table>			
					</form>
				</div>
			</div>
			<div class="tab-pane" id="orange">
				<div class="span11 well">
					<h4 class="judul">Master Dokter Penanggungjawab per Sub Layanan</h4>
					<form id="dokterSubpelayanan">
						<button id="simpanSubPelayanan" type="submit" class="btn btn-success buttonSimpan">Simpan</button>
						<div class="btn-group">
							<button type="button" id="tambahSubDokter" class="btn btn-primary">Tambah</button>
							<button type="button" id="ubahSubDokter" class="btn btn-warning">Ubah</button>
							<button type="button" id="batalSubDokter" class="btn btn-danger">Batal</button>
						</div>
						<table id="tabelSubPelayanan" class="table table-hover table-bordered tableScroll">
							<thead>
								<tr>
									<th>No</th>
									<th>Pelayanan</th>
									<th>Sub Pelayanan</th>
									<th>Penanggungjawab</th>
									<th>Master Dokter</th>
								</tr>
							</thead>
							<input type="hidden" id="da_aksi" required="" name="aksi" value="insert">
							<tbody id="tabelPerPoli"></tbody>
						</table>			
					</form>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">


$("#ubahSubDokter").on('click', function(){
	$("#da_aksi").val('update');
	$("#tabelPerPoli select").prop('disabled', false);
});

$("#ubahForm").on('click', function(){	
	$("#pel_aksi").val('update');
	$("#dokterPelayanantbody select").prop("disabled", false);	
	$('#simpanPelayanan').attr('disabled', false);
	$('#batalForm').attr('disabled', false);
	$('#ubahForm').attr('disabled', true);
});

function enableFormPelayananDokter(){
	$('#dokterPelayanan select').prop('disabled', false);	
}

function enableFormSubPelayananDokter(){
	$('#dokterSubpelayanan select').prop('disabled', false);	
}

$(".masterDok").on('change', function(){
	var id = $(this).attr('id');
	var idSplit = id.split('-');
	var getID = idSplit[1];

	var nilai = $(this).val();
	$.ajax({
		type: 'POST',
		url: '<?php echo site_url("master/mst_dokter_pj_ply/getNamaDokter") ?>',
		data: {keys: nilai},
		success: function(response){			
			$("#namaDokter-"+getID).val(response);
		}
	});

});


//insert dokter pelayanan
$("#dokterPelayanan").submit( function(event){	
	$("#pel_aksi").val('insert');
	$("#dokterPelayanantbody select").prop("disabled", false);
	$.ajax({ 
		type: 'POST',
		url: "<?php echo site_url('master/mst_dokter_pj_ply/aksiDokterPelayanan') ?>",
		data: $('#dokterPelayanan').serialize(),
		success: function(response) {
			if (response === '1') {
				alert('Data berhasil disimpan');
				getDataPelayanan();		
				$('#batalForm').attr('disabled', true);
				$('#simpanPelayanan').attr('disabled', true);
				$('#ubahForm').attr('disabled', false);
			} else if (response === '0') {
				alert('Data gagal disimpan');
			} 
		}
	});
	event.preventDefault();	
});

//insert dokter sub pelayanan
$("#dokterSubpelayanan").submit( function(event){	
	$("#da_aksi").val('insert');
	$("#tabelPerPoli select").prop("disabled", false);
	$.ajax({ 
		type: 'POST',
		url: "<?php echo site_url('master/mst_dokter_pj_ply/aksiDokterSubPelayanan') ?>",
		data: $('#dokterSubpelayanan').serialize(),
		success: function(response) {
			if (response === '1') {
				alert('Data berhasil disimpan');
				getDataSubPelayanan();
				//get_data_diagnosa_akhir($("#da_kunj_id").val());
			} else if (response === '0') {
				alert('Data gagal disimpan');
			} 
		}
	});
	event.preventDefault();	
});

$("#batalSubDokter").on('click', function(){
	getDataSubPelayanan();
})

function getDataDokterPelayanan(){	
	$.ajax({
		url: "<?php echo site_url('master/mst_dokter_pj_ply/getDataDokterPelayanan') ?>",
		type: 'post',
		data: {aksi: 'get'},
		dataType: 'json',
		error: function(xhr, status) {
		},
		success: function(str) {
		}
	});
}

// get data per pelayanan
function getDataPelayanan(){	
	$("#pel_aksi").val('get');
	$.ajax({
		url: "<?php echo site_url('master/mst_dokter_pj_ply/aksiDokterPelayanan') ?>",
		type: 'post',
		data: {aksi_pelayanan: 'get'},
		dataType: 'json',
		error: function(xhr, status) {
		},
		success: function(str) {			
			if (str !== null){
				$("#dokterPelayanantbody").html('');				
				addRowPelayanan(str);					
			}
		}		
	});	
}

//get data dokter per sub pelayanan
function getDataSubPelayanan(){	
	$("#da_aksi").val('get');
	$.ajax({
		url: "<?php echo site_url('master/mst_dokter_pj_ply/aksiDokterSubPelayanan') ?>",
		type: 'post',
		data: {aksi: 'get'},
		dataType: 'json',
		error: function(xhr, status) {
		},
		success: function(str) {
			if (str !== null){
				$("#tabelPerPoli").html('');
				rowCount = 0;			
				$.each(str, function(i, item){
					rowCount = rowCount + 1;					
					$("#tabelPerPoli").append(addRowDokter(rowCount));									
					$("#id_pj_ply-"+rowCount).val(item.id_pj_ply);
					$("#kelasPelayanan-" + rowCount).val(item.jnsPel);
					$.ajax({
						url: "<?php echo site_url('emr/emr_index/loadPoliklinik') ?>",
						type: 'post',
						async: false,
						data: {
							key: item.jnsPel,
							type: ''
						},
						success: function(respon) {
							$("#jenisSubpelayanan-" + rowCount).html(respon);
							$("#jenisSubpelayanan-" + rowCount).val(item.jnsSubPel);							               
						}
					});								
					$("#penanggungjwb-" + rowCount).val(item.pgJwb);
					$("#masterDokter-" + rowCount).val(item.masterDokter);
					$("#namaDokterSub-" + rowCount).val(item.namaDokterSub);
					$("#tabelPerPoli select").prop("disabled", true);
				});						
			}
		}		
	});
}

function addRowPelayanan(str){
	$.ajax({
		url: "<?php echo site_url('master/mst_dokter_pj_ply/loadPelayanan') ?>",	
		type: 'POST',	
		data: null,
		success: function(response){
			$("#dokterPelayanantbody").html(response);
			if (str != null) {
				counter = 0;			
				$.each(str, function(i, item){
					counter = counter + 1;						
					$("#id_pelayanan-" + counter).val(item.id_pelayanan);
					$("#pjPelayanan-" + counter).val(item.pgJwb); //penanggungjawab
					$("#dataDokterPel-" + counter).val(item.masterDokter); //masterDokter
					$("#namaDokterPel-" + counter).val(item.namaDokterPel); //Nama Dokter (hidden)
					$("#dokterPelayanantbody select").prop("disabled", true);
				});			
			};	
		}
	});
}

function addRowDokter(counter){	
	var strRow = '<tr id="rowPerPoli'+counter+'">';
	strRow += '<td>'+counter+'</td>';;
	strRow += '<input type="hidden" class="input-small" name="id_pj_ply[' + counter + ']" id="id_pj_ply-' + counter + '" value=""/>';		
	strRow += '<td><select name="jnsPel['+counter+']" id="kelasPelayanan-'+counter+'" class="kelasPelayanan"><?php if (empty($exclude)) {$exclude = array('');
	} echo showDropdownJenisPelayananVersiOption('', $exclude);
	?></select></td>';
	strRow += '<td><select name="jnsSubPel['+counter+']" id="jenisSubpelayanan-'+counter+'"></select></td>';
	strRow += '<td><select name="pgJwb['+counter+']" id="penanggungjwb-'+counter+'"><?php showDropDownDPJP(); ?></select>';
	strRow += '<td><select name="masterDokter['+counter+']" id="masterDokter-'+counter+'" class="masterDokterSub" ><?php showMasterDokter(); ?></select></td>';
	strRow += '<input type="hidden" name="namaDokterSub['+counter+']" id="namaDokterSub-'+counter+'" class="namaDokterSub"></td>';				
	strRow += '</tr>';
	return strRow;
}

$(document).ready(function(){
	$('#simpanPelayanan').attr('disabled', true);
	$('#batalForm').attr('disabled', true);	

	getDataSubPelayanan();
	getDataPelayanan();
	addRowPelayanan(null);		
	$('#tabs').tab();
});

var options = {
	optionsForRows: [10,15,20,25,30,50],
	rowsPerPage: 5,
	firstArrow: (new Image()).src = "<?php echo base_url('assets/img/firstBlue.gif'); ?>",
	prevArrow: (new Image()).src = "<?php echo base_url('assets/img/prevBlue.gif'); ?>",
	lastArrow: (new Image()).src = "<?php echo base_url('assets/img/lastBlue.gif'); ?>",
	nextArrow: (new Image()).src = "<?php echo base_url('assets/img/nextBlue.gif'); ?>",
	topNav: false
};

$('#tambahSubDokter').on('click', function(){
	var trLenght = $('#tabelPerPoli tr').length + 1;	
	$('#tabelPerPoli').append(addRowDokter(trLenght));	
	// $("table#tabelSubPelayanan").tablePagination(options);		
});

$(document).on('change','.masterDokterSub', function(){
	getID = $(this).attr('id');
	splitID = getID.split('-');
	numberID = splitID[1];

	getValue = $(this).val();		
	$.ajax({
		type: 'POST',
		url: '<?php echo site_url("master/mst_dokter_pj_ply/getNamaDokter") ?>',
		data: {keys: getValue},
		success: function(response){				
			$("#namaDokterSub-"+numberID).val(response);
		}
	});	
});

$(document).on('change', '.namaDokterPelayanan', function(){
	getID = $(this).attr('id');
	splitID = getID.split('-');
	pelayananID = splitID[1];

	getNilai = $(this).val();
	$.ajax({
		type: 'POST',
		url: '<?php echo site_url("master/mst_dokter_pj_ply/getNamaDokter") ?>',
		data: {keys: getNilai},
		success: function(response){
			$("#namaDokterPel-"+pelayananID).val(response);
		}
	});
});

$(document).on('change',".kelasPelayanan", function() {
	var x = $(this).attr('id');	
	var y = x.split('-');
	var rowId = y[1];
	var da = $('#kelasPelayanan-'+rowId).val();	

	var nilai = da;
	
	if (nilai.length) {
		$.ajax({
			url: "<?php echo site_url('emr/emr_index/loadPoliklinik') ?>",
			type: 'post',
			async: false,
			data: {
				key: nilai,
				type: ''
			},
			success: function(respon) {
				$("#jenisSubpelayanan-"+rowId).html(respon);
	                //$("#kode_sub_poliklinik").html('<option value="">...</option>');
	            }
	        });
	} else {
		$("#jenisSubpelayanan-"+rowId).html('<option value="">...</option>');
	        //$("#kode_sub_poliklinik").html('<option value="">...</option>');
	    }    
	});

function validate(){
	var AnswerInput = document.getElementsByName('jnsPelayanan[]');
	for (i=0; i<AnswerInput.length; i++)
	{
		if (AnswerInput[i].value == "")
		{
			alert('Complete all the fields');		 
			return false;
		}
	}
}

$(document).on('click', '#batalForm', function(){
	if(confirm("Yakin akan membatalkan perubahan?")){
		getDataPelayanan();
		$('#ubahForm').attr('disabled', false);
		$('#simpanPelayanan').attr('disabled', true);
		$('#batalForm').attr('disabled', true);
	}
});

</script>
