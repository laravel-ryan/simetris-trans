
<style>
    .select2{
        width: 216px;
    }
</style>
<h4>Manajemen Set Printer Auto</h4>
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
<div class="btn-group">
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('375','A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('375','E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('375','D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" method="post" id="thisForm" action="<?php echo site_url('referensi/set_printer_auto/save'); ?>">
    <div class="row-fluid">
        <div class="span5">
            <fieldset>    
            <div class="control-group">
                <label class="control-label" for="inputIp">IP User</label>
                <div class="controls">
                    <input type="hidden" id="aksi" name="aksi"/>
        			<input type="hidden" name="inputKode" id="inputKode"/>
                    <input type="text" id="inputIp" name="ip" placeholder="" disabled required><i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="ipprinter">IP Printer</label>
                    <div class="controls">
                        <select id="ipprinter" class="select2 input" name="ipprinter" placeholder="" disabled>
                            <?php
                                echo '<option value="">...</option>';

                            foreach ($kode_printer as $row)
                                
                                echo '<option value="' . $row->RPRINT_IPADDR . '">' . $row->RPRINT_IPADDR . '</option>';
                            ?>
                        </select>
                    </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="kodeprinter">Nama  Printer</label>
        			<div class="controls">
        				<select id="kodeprinter" name="kodeprinter" placeholder="" disabled>
        					
        				</select>
        			</div>
            </div>
            <div class="control-group">
                <label class="control-label" for="kodedok">Nama Dokumen</label>
                    <div class="controls">
                        <select id="kodedok" name="kodedok" placeholder="" disabled>
                            <?php
                                echo '<option value="">...</option>';
                            foreach ($kode_dokumen as $row)
                                echo '<option value="' . $row->RCDOK_KODE . '">' . $row->RCDOK_NAMA . '</option>';
                            ?>
                        </select>
                    </div>
            </div>
             <div class="control-group">
                <label class="control-label" for="gender">Jenis Kelamin</label>
                <div class="controls">
                    <select id="gender" name="gender" disabled required>
                        <option value="A">Semua Jenis Kelamin</option>
                        <option value="L">Laki-Laki</option>
                        <option value="P">Perempuan</option>
                    </select><i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="usia">Kategori Usia</label>
                <div class="controls">
                    <select id="usia" name="usia" disabled required>
                        <option value="A">Semua Kategori Usia</option>
                        <option value="B">Bayi</option>
                        <option value="D">Dewasa</option>
                    </select><i class="icon-asterisk"></i>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="isAuto">Is Auto</label>
                <div class="controls">
                    <input type="radio" name="isAuto" id="isAuto" disabled value="1"/>Ya
                    <input type="radio" name="isAuto" id="isNonAuto" disabled value="0"/>Tidak
                </div>
            </div>
        </div>
        <div class="span5"> 	
            <div class="control-group" id="dropdownInstalasi">
                <label class="control-label" for="inputDeskripsi">Instalasi Exclude</label>
                <!-- <input type="hidden" name="KodeEx" id="KodeEx"/> -->
                <div class="controls">
                    <?php showDropdownInstalasi('id="instalasiExclude" name="KodeEx[]" style="width:350px; height:140px;" multiple="multiple"'); ?> 
                    <br /><b>*</b> tekan tombol <i><b>Ctrl</b></i> untuk memilih lebih dari satu     
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="isAktif">Aktif</label>
                <div class="controls">
                    <input type="radio" name="isAktif" id="isAktif" disabled value="1"/>Ya
                    <input type="radio" name="isAktif" id="isNonAktif" disabled value="0"/>Tidak
                </div>
            </div>
        </div>
    </div>
<div class="row-fluid">
    <div class="offset2">
        <div class="control-group">
            <div class="controls">
                <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
                <button type="reset" class="btn" id="btn-reset" disabled>Reset</button>
                <button type="button" class="btn btn-danger" id="btn-batal" disabled>Batal</button>
            </div>
        </div>
    </div>
</div>
</form>
<div class="bs-docs-example">
    <!-- <input class="input-medium" id="kataKunci" placeholder="Cari printer auto" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button> -->
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>No</th>
                <th>IP User</th>
                <th>IP Printer</th>
                <th>Nama Printer</th>
                <th>Nama Dokumen</th>
                <th>Jenis Kelamin</th>
                <th>Kelompok Usia</th>
                <th>Is Auto</th>
                <th>Exclude Unit</th>
                <th>Aktif?</th>
            </tr>
        </thead>
        <tbody>
            
            <?php
            if (!empty($printer_auto)) {
				foreach ($printer_auto as $row) {
                    if (isset($row->SPRINTA_MINS_KODE_EX)){
                        $mins_kode=explode('|', $row->SPRINTA_MINS_KODE_EX);
                        $i=0;
                        $ex_unit='';
                        for ($i=0; $i < count($mins_kode); $i++) {   
                        	if(!empty($mins_kode[$i])){
                        		if ($ex_unit=='')
	                            {
	                                $nama_instalasi= CariNamaInstalasiByKode($mins_kode[$i]);
	                                $ex_unit=$nama_instalasi;
	                            } else {
	                                $nama_instalasi= CariNamaInstalasiByKode($mins_kode[$i]);
	                                $ex_unit=$ex_unit . ', ' . $nama_instalasi;
	                            } 
                        	}                                                       
                        }            
                    }else{
                        $ex_unit='Tidak ada';
                    }
                    if($row->SPRINTA_GENDER=='L'){
                        $gender='Laki-laki';
                    }elseif($row->SPRINTA_GENDER=='P'){
                        $gender='Perempuan';
                    }else{
                        $gender='Semua Jenis Kelamin';
                    }
                    if($row->SPRINTA_USIA=='B'){
                        $katusia='Bayi';
                    }elseif($row->SPRINTA_USIA=='D'){
                        $katusia='Dewasa';
                    }else{
                        $katusia='Semua Umur';
                    }
                    if ($row->SPRINTA_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
                    if ($row->SPRINTA_IS_AUTO == 0) {
                        $isauto = 'Tidak Auto';
                    } else {
                        $isauto = 'Auto';
                    }
                    echo '<tr id="' . $row->SPRINTA_ID . '" class="value">';
                    echo '<td>' . $row->SPRINTA_ID . '</td>';
                    echo '<td>' . $row->SPRINTA_IPUSER . '</td>';
                    echo '<td>' . $row->RPRINT_IPADDR .  '</td>';
					echo '<td>' . $row->RPRINT_NAMA .  '</td>';
                    echo '<td>' . $row->RCDOK_NAMA .  '</td>';
					echo '<td>' . $gender . '</td>';
					echo '<td>' . $katusia . '</td>';
                    echo '<td>' . $isauto . '</td>';
                    echo '<td>' . $ex_unit .  '</td>';
                    echo '<td>' . $isaktif . '</td>';
                    echo '</tr>';
                }
            }
            ?>
        </tbody>
    </table>
</div>
<script type="text/javascript">
     $(document).on('change','#ipprinter', function() {
        var key = $('#ipprinter').val();
        $.ajax({
            url: "<?php echo site_url('referensi/set_printer_auto/filterByIp') ?>",
            type: 'post',
            data: {key : key},
            success: function(html) {
                $("#kodeprinter").html(html);      
            }
        });
    })
    $(document).ready(function() {
        // for pagination
        // var options = {
        //     optionsForRows : [10,20,50,100],
        //     rowsPerPage : 50,
        //     firstArrow : (new Image()).src="<?php echo base_url('assets/img/firstBlue.gif'); ?>",
        //     prevArrow : (new Image()).src="<?php echo base_url('assets/img/prevBlue.gif'); ?>",
        //     lastArrow : (new Image()).src="<?php echo base_url('assets/img/lastBlue.gif'); ?>",
        //     nextArrow : (new Image()).src="<?php echo base_url('assets/img/nextBlue.gif'); ?>",
        //     topNav : false
        // }
        // $('table#list-data').tablePagination(options);

        $('.select2').select2();

        $('#list-data').dataTable({
            "aLengthMenu": [[5, 10, 25, 50], [5, 10, 25, 50]],
            "aoColumns": [{ sWidth: '20px' },null,null,null,null,null,null,null,null,null],
            "sDom": "<'row-fluid'<'span6'l><'span6'f>r>t<'row-fluid'<'span6'i><'span6'p>>",
            "sPaginationType": "full_numbers",
            "iDisplayLength": 10,
            "sWrapper": "dataTables_wrapper form-inline",
            // "fnDrawCallback": function() {
            //     $("table tr").click(function (e) {
            //         var id = $(this).attr("id");
            //         $.ajax({
            //             type: "POST",
            //             url: "<?php echo site_url('administrasi/mst/getuser'); ?>",
            //             data: "id="+ id,
            //             success: function(data){
            //                 var json = $.parseJSON(data);
            //                 disableForm('formUser');
            //                 $("#inputUsername").val(json.MU_USERNAME);
            //                 $("#inputNamaLengkap").val(json.MU_NAMALENGKAP);
            //                 $("#inputGrup").val(json.MST_GROUP_MG_ID);
            //                 $("#satker").val(json.MST_UNIT_MSU_KODE);
            //                 $("#inputEmail").val(json.MU_EMAIL);
            //                 $("#idUser").val(json.MU_USERID);
            //                 $('#idPegawai').select2("val", json.MST_PEG_MPG_KODE);
            //                 if(json.MU_ISAKTIF == 1){
            //                     $("#inputIsAktif").prop("checked", true);
            //                 }else{
            //                     $("#inputIsAktif").prop("checked", false);
            //                 }
            //             }
            //         });
            //     });
            // }
        });

        
        $(document).on("click", "button#btn-tambah", function() {
            // remove disabled properties
            clearForm('thisForm');
            enableForm('thisForm');
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
            
            // set aksi
            $('#aksi').val('create');
        });
        
        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('thisForm');
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);
                
                // set aksi
                $('#aksi').val('update');
            }
        });
        
        $(document).on("click", "button#btn-hapus", function() {
            if($('#inputKode').val()=='') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#inputKode").val();
                if(confirm('anda yakin ingin menghapus data ini?')) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id: kode},
                        url: "<?php echo site_url('referensi/set_printer_auto/del'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('referensi/set_printer_auto'); ?>";
                        }
                    });
                }
            }
        });
        
        $(document).on("click", "button#btn-batal", function() {
            clearForm('thisForm');
            disableForm('thisForm');
            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);
        });
        
        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
            $.ajax({
                type: "post",
                url: "<?php echo site_url('referensi/set_printer_auto/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
					 $('#inputKode').val(id);
                     $('#inputIp').val(str['ip']);
					 $('#kodedok').val(str['kodedokumen']);
                     $('#ipprinter').select2('val',str['ipprinter']);
                     var key = str['ipprinter'];
                     var nama = str['kodeprinter'];
                        $.ajax({
                            url: "<?php echo site_url('referensi/set_printer_auto/filterByIpKode') ?>",
                            type: 'post',
                            data: {key : key, nama : nama},
                            success: function(html) {
                                $("#kodeprinter").html(html);      
                            }
                        });
					 $('#gender').val(str['gender']);
					 $('#usia').val(str['usia']);
                     if (str['instex']=== null) {
                        $('#instalasiExclude').val('');
                     }else{
                        var mins_kode=str['instex'].split('|');
                        var i=0;
                        for (i=0; i < mins_kode.length ; i++) {
                            $('#instalasiExclude option[value="'+ mins_kode[i] +'"]').prop("selected", true);
                        }  
                    }          
                    // isaktif
                    if(str.isauto == 1) {
                        $('#isAuto').prop('checked', true);
                    }
                    else {
                        $('#isNonAuto').prop('checked', true);
                    }
                    if(str.isaktif == 1) {
                        $('#isAktif').prop('checked', true);
                    }
                    else {
                        $('#isNonAktif').prop('checked', true);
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
                    url: "<?php echo site_url('referensi/set_printer_auto/search') ?>",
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
            window.location.href = "<?php echo site_url('referensi/set_printer_auto'); ?>"; 
        });

		$(document).on("keydown", "input,select,textarea", function(event) {
			if(event.keyCode == 13){
				var formInput = $('#thisForm').find('input,select,textarea');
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
		
	});
</script>

<script type="text/javascript">
    function loopSelected()
    {
      var txtSelectedValuesObj = "";
      var selectedArray = new Array();
      var selObj = document.getElementById('instalasiExclude');
      var i;
      var count = 0;
      for (i=0; i<selObj.options.length; i++) {
        if (selObj.options[i].selected) {
          selectedArray[count] = selObj.options[i].value;
          count++;
        }
      }
      txtSelectedValuesObj = selectedArray;
      $('#KodeEx').val(txtSelectedValuesObj);
    }

    function disableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        var textareas = group.getElementsByTagName("textarea");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = true;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = true;
        }
        for (var i = 0; i < textareas.length; i++) {
            textareas[i].disabled = true;
        }
        var elmSelect2 = $("div[id^=s2id]");
        if (elmSelect2.length) {
            elmSelect2.each(function() {
                $(this).select2('enable',false);
            });
        }
    }

    function enableForm(id) {
        var group = document.getElementById(id);
        var inputs = group.getElementsByTagName("input");
        var selects = group.getElementsByTagName("select");
        var textareas = group.getElementsByTagName("textarea");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].disabled = false;
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].disabled = false;
        }
        for (var i = 0; i < textareas.length; i++) {
            textareas[i].disabled = false;
        }
        var elmSelect2 = $("div[id^=s2id]");
        if (elmSelect2.length) {
            elmSelect2.each(function() {
                $(this).select2('enable',true);
            });
        }
    }
        
    function clearForm(id) {
        var group = document.getElementById(id);
        var inputs = group.querySelectorAll("input[type=text]");
        var selects = group.getElementsByTagName("select");
        var textareas = group.getElementsByTagName("textarea");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].value = '';
        }
        for (var i = 0; i < selects.length; i++) {
            selects[i].value = '';
        }
        for (var i = 0; i < textareas.length; i++) {
            textareas[i].value = '';
        }
    }

    window.onload = disableForm('thisForm');
</script>