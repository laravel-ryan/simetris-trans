<style>
    #inputLabel {
        width: 120px;
    }

    #controlLabel {
        margin-left: 160px;
    }

    #iconRequired {
        padding-left: 0;
        font-size: 10px;
    }

    th { font-size: 10.5px; }
    td { font-size: 9.5px; }
</style>

<h4>Manajemen Master Bank</h4>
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
    <button class="btn btn-primary" type="button" id="btn-tambah" <?php echo checkPriviledge('517','A'); ?> ><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah" <?php echo checkPriviledge('517','E'); ?> ><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus" <?php echo checkPriviledge('517','D'); ?> ><i class="icon-trash"></i> Hapus</button>
</div>

<form class="well form-horizontal" method="post" id="formBank" enctype="multipart/form-data" action="<?php echo site_url('master/mst_bank/save'); ?>">
<div class="row-fluid">
	<div class="span4">
		<div class="control-group">
			<label class="control-label" for="inputKode" id="inputLabel">Kode</label>
			<div class="controls" id="controlLabel">
				<input type="hidden" id="aksi" name="aksi" disabled>
				<input type="text" id="inputKode" name="kode" placeholder="" disabled required>
                <i class="fa fa-asterisk" id="iconRequired"></i>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputNama" id="inputLabel">Nama</label>
			<div class="controls" id="controlLabel">
				<input type="text" id="inputNama" name="nama" placeholder="" disabled />
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputSingkatan" id="inputLabel">Singkatan</label>
			<div class="controls" id="controlLabel">
				<input type="text" id="inputSingkatan" name="singkatan" placeholder="" disabled />
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputAlamat" id="inputLabel">Alamat</label>
			<div class="controls" id="controlLabel">
				<textarea type="text" id="inputAlamat" name="alamat" disabled></textarea>
			</div>
		</div>
        <div class="control-group">
            <label class="control-label" for="inputKota" id="inputLabel">Kota</label>
            <div class="controls" id="controlLabel">
                <input type="text" id="inputKota" name="kota" placeholder="" disabled />
            </div>
        </div>
        <div class="control-group">
            <label class="control-label" for="inputKodePos" id="inputLabel">Kode Pos</label>
            <div class="controls" id="controlLabel">
                <input type="text" id="inputKodePos" name="kodePos" placeholder="" disabled />
            </div>
        </div>
        <div class="control-group">
            <label class="control-label" for="isAktif" id="inputLabel">Aktif?</label>
            <div class="controls" id="controlLabel" style="padding-top: 5px;">
                <input type="checkbox" id="inputIsAktif" name="isAktif" onChange="setCheckValue(this)">
            </div>
        </div>
	</div>
	<div class="span4">
		<div class="control-group">
			<label class="control-label" for="inputTelp" id="inputLabel">No. Telepon</label>
			<div class="controls" id="controlLabel">
				<input type="text" id="inputTelp" name="telp" placeholder="" disabled />
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputFax" id="inputLabel">No. Fax</label>
			<div class="controls" id="controlLabel">
				<input type="text" id="inputFax" name="fax" placeholder="" disabled />
			</div>
		</div>
        <div class="control-group">
            <label class="control-label" for="inputKodeBridging" id="inputLabel">Kode Bridging</label>
            <div class="controls" id="controlLabel">
                <input type="text" id="inputKodeBridging" name="kodeBridging" placeholder="" disabled />
            </div>
        </div>
        <div class="control-group">
            <label class="control-label" for="inputKodeKliring" id="inputLabel">Kode Kliring</label>
            <div class="controls" id="controlLabel">
                <input type="text" id="inputKodeKliring" name="kodeKliring" placeholder="" disabled />
            </div>
        </div>
        <div class="control-group">
            <label class="control-label" for="inputKodeBios" id="inputLabel">Kode Bios</label>
            <div class="controls" id="controlLabel">
                <input type="text" id="inputKodeBios" name="kodeBios" placeholder="" disabled />
            </div>
        </div>
        <div class="control-group">
            <label class="control-label" for="inputKodeRtgs" id="inputLabel">Kode RTGS</label>
            <div class="controls" id="controlLabel">
                <input type="text" id="inputKodeRtgs" name="kodeRtgs" placeholder="" disabled />
            </div>
        </div>
        <div class="control-group">
            <label class="control-label" for="inputBridgingVa" id="inputLabel">Bridging VA?</label>
            <div class="controls" id="controlLabel" style="padding-top: 5px;">
                <input type="checkbox" id="inputBridgingVa" name="bridgingVa" onChange="setCheckValue(this)">
            </div>
        </div>
	</div>
    <div class="span4">
        <div class="control-group">
            <label class="control-label" for="inputLabelBank" id="inputLabel">Label</label>
            <div class="controls" id="controlLabel">
                <input type="text" id="inputLabelBank" name="labelBank" placeholder="" disabled />
            </div>
        </div>
        <div class="control-group">
            <label class="control-label" for="inputLogo" id="inputLabel">Logo</label>
            <div class="controls" id="controlLabel">
                <input type="hidden" id="logoHidden" name="logohidden" />
                <input type="file" id="inputLogo" name="logo" disabled/>
                <img id="imgLogo" alt="" width="107" height="98">
            </div>
        </div>
    </div>
</div>
<div class="row-fluid">
    <div class="control-group">
        <div class="offset4">
            <div class="controls">
                <button type="submit" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
                <button type="button" class="btn" id="btn-reset" disabled>Reset</button>
                <button type="button" class="btn btn-danger" id="btn-batal" disabled>Batal</button>
            </div>
        </div>
    </div>
</div>
</form>

<div class="bs-docs-example">
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
    </table>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        // for pagination
        var table = $('table#list-data').DataTable({
            responsive: true,
            rowId: 'MBA_KODE',
            data: <?php echo $bank ?>,
            columns: [
                {name: 'MBA_KODE', data: 'MBA_KODE', title: 'NO', visible: true},
                {name: 'MBA_NAMA', data: 'MBA_NAMA', title: 'Nama ', visible: true},
                {name: 'MBA_SINGKATAN', data: 'MBA_SINGKATAN', title: 'Singkatan', visible: true},
                {name: 'MBA_ALAMAT', data: 'MBA_ALAMAT', title: 'Alamat', visible: true},
                {name: 'MBA_KOTA', data: 'MBA_KOTA', title: 'Kota', visible: true},
                {name: 'MBA_KODEPOS', data: 'MBA_KODEPOS', title: 'Kode Pos', visible: true},
                {name: 'MBA_TELP', data: 'MBA_TELP', title: 'No Telp', visible: true},
                {name: 'MBA_FAX', data: 'MBA_FAX', title: 'Fax', visible: true},
                {name: 'MBA_KODE_BRIDGING', data: 'MBA_KODE_BRIDGING', title: 'Kode Bridging', visible: true},
                {name: 'MBA_KODE_KLIRING', data: 'MBA_KODE_KLIRING', title: 'Kode Kliring', visible: true},
                {name: 'MBA_KODE_RTGS', data: 'MBA_KODE_RTGS', title: 'Kode Rtgs', visible: true},
                {name: 'MBA_KODE_BIOS', data: 'MBA_KODE_BIOS', title: 'Kode Bios', visible: true},
                {name: 'MBA_LABEL', data: 'MBA_LABEL', title: 'Label', visible: true},
                {name: 'MBA_LOGO', data: 'MBA_LOGO', title: 'Logo', visible: true,
                    render: function ( data, type, row, meta ) {
                        if (data) {
                            return '<button class="readOnly btn-warning dokIjazah current" style="cursor: pointer; text-align: center;"><i class="fa fa-lg fa-file-text-o"></i> Logo</button>'
                        } else {
                            return 'no data';

                        }
                    }
                },
                {name: 'MBA_ISAKTIF', data: 'MBA_ISAKTIF', title: 'Aktif', className: 'dt-center',
                    render: function (data, type, full, meta) {
                        var html = '';
                        if (data === '1') {
                            html += '<span class="label label-success">Aktif</span>';
                        } else {
                            html += '<span class="label label-important">Nonaktif</span>';
                        }
                        return html;
                    }
                },
                {name: 'MBA_IS_BRIDGING_VA', data: 'MBA_IS_BRIDGING_VA', title: 'Bridging VA', className: 'dt-center',
                    render: function (data, type, full, meta) {
                        var html = '';
                        if (data === '1') {
                            html += '<span class="label label-success">Aktif</span>';
                        } else {
                            html += '<span class="label label-important">Nonaktif</span>';
                        }
                        return html;
                    }
                }
            ],
            columnDefs: [{ orderable: false, targets: [2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12] }]
        });

        $(document).on("click", "button#btn-tambah", function() {
            // remove disabled properties
            enableForm('formBank');
			clearForm('formBank');
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);
			$('#inputKode').prop('readonly', false);
            
            // set aksi
            $('#aksi').val('create');
        });
        
        $(document).on("click", "button#btn-ubah", function() {
            if($('#inputKode').val()==='') {
                alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('formBank');
                $("#btn-submit").prop('disabled', false);
                $("#btn-reset").prop('disabled', false);
                $("#btn-batal").prop('disabled', false);
                $('#inputKode').prop('readonly', true);
                
                // set aksi
                $('#aksi').val('update');
            }
        });
        
        $(document).on("click", "button#btn-hapus", function() {
            if($('#inputKode').val()==='') {
                alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#inputKode").val();
                var linkFile = $("#logoHidden").val();
                confirm = confirm('anda yakin ingin menghapus data ini?');
                if(confirm === true) {
                    $.ajax
                    ({
                        type: 'post',
                        data: {id: kode, linkFile},
                        url: "<?php echo site_url('master/mst_bank/delete'); ?>",
                        success: function()
                        {
                            window.location.href = "<?php echo site_url('master/mst_bank'); ?>";
                        }
                    });
                }
            }
        });
        
        $(document).on("click", "button#btn-reset", function() {
			clearForm('formBank');
        });
        
        $(document).on("click", "button#btn-batal", function() {
			clearForm('formBank');
			disableForm('formBank');
			$("#btn-submit").prop('disabled', true);
			$("#btn-reset").prop('disabled', true);
			$("#btn-batal").prop('disabled', true);
            // reset aksi
            $('#aksi').val('');
        });
		
        table.on('click', 'tr', function() {
            var id = $(this).attr('id');
			disableForm('formBank');
			$("#btn-submit").prop('disabled', true);
			$("#btn-reset").prop('disabled', true);
			$("#btn-batal").prop('disabled', true);
			// set aksi
			$('#aksi').val('');
			
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_bank/get_form_values'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (str){
                    $('#inputKode').val(id);
                    if(str['isAktif'] === '1'){
						$('#inputIsAktif').prop('checked',true);
					}else{
						$('#inputIsAktif').prop('checked',false);
					}
                    if(str['bridgingVa'] === '1') {
                        $('#inputBridgingVa').prop('checked', true);
                    } else {
                        $('#inputBridgingVa').prop('checked', false);
                    }
                    $('#inputNama').val(str['nama']);
                    $('#inputSingkatan').val(str['singkatan']);
                    $('#inputAlamat').val(str['alamat']);
                    $('#inputKota').val(str['kota']);
                    $('#inputKodePos').val(str['kodePos']);
                    $('#inputTelp').val(str['telp']);
                    $('#inputFax').val(str['fax']);
                    $('#inputKodeBridging').val(str['kodeBridging']);
                    $('#inputKodeKliring').val(str['kodeKliring']);
                    $('#inputKodeRtgs').val(str['kodeRtgs']);
                    $('#inputLabelBank').val(str['labelBank']);
                    $('#inputKodeBios').val(str['kodeBios']);
                    $('#logoHidden').val(str['logo']);
                    if (str['logo'] == null || str['logo'] === '') {
                        $('#imgLogo').attr("src", "");
                    } else {
                        $('#imgLogo').attr("src", "<?php echo site_url('master/mst_bank/preview_logo'); ?>?MBA_KODE=" + id );
                    }
					
                }
            });
        });

        table.on( 'click', 'button', function () {
            var data = table.row($(this).closest('tr')).id();
            var params = 'MBA_KODE=' + data;
            window.open('<?php echo site_url('master/mst_bank/preview_logo'); ?>?' + params ,
                "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
        } );
        
        $(document).on('click', '#search', function () {
            var key = $('#kataKunci').val();
            if(!key.length) {
                alert('Kata kunci pencarian harap diisi..');
                return false
            } else {
                $.ajax({
                    url: "<?php echo site_url('master/mst_bank/search') ?>",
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
            window.location.href = "<?php echo site_url('master/mst_bank'); ?>"; 
        });
			
		$(document).on("keydown", "input,select,textarea", function(event) {
			if(event.keyCode === 13){
				var formInput = $('#formBank').find('input,select,textarea');
				var idx = formInput.index(this);
				if(idx > -1 && (idx+1 < formInput.length)){
					var nextInput = formInput[idx+1];
					while((nextInput.disabled || nextInput.type === "hidden") && (idx+1 < formInput.length)){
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
    }
        
    function clearForm(id) {
        var group = document.getElementById(id);
		for (var i = 0; i < group.elements.length; i++){
           if ('submit' !== group.elements[i].type && 'reset' !== group.elements[i].type && 'radio' !== group.elements[i].type){
               group.elements[i].checked = false;
               group.elements[i].value = '';
               group.elements[i].selectedIndex = 0;
           }
       }

        $('#imgLogo').attr('src', 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==');
    }
	
	function setCheckValue(obj){
		if(obj.checked){
			obj.value = '1';
		}else{
			obj.value = '0';
		}
	}

    window.onload = disableForm('formBank');
</script>
