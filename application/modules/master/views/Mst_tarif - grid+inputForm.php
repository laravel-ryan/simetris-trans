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
<div class="btn-group">
    <button class="btn btn-primary" type="button" id="btn-tambah"><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btn-ubah"><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btn-hapus"><i class="icon-trash"></i> Hapus</button>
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
			<label class="control-label" for="inputTarif">Tarif</label>
			<div class="controls">
				<input type="text" id="inputTarif" name="tarif" placeholder="" disabled>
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

<div class="bs-docs-example">
    <input class="input-medium" id="kataKunci" placeholder="Cari tarif" type="text" name="key">
    <button type="submit" id="search" class="btn" style="margin-top: -10px;">Cari</button>
    <button type="submit" id="refresh" class="btn" style="margin-top: -10px;">Refresh</button>
    <table id="list-data" class="table table-bordered table-striped table-hover" style="cursor: pointer;">
        <thead>
            <tr>
                <th>Kode Tarif</th>
                <th>Produk</th>
                <th>Kelas</th>
                <th>Tarif</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Akhir</th>
                <th>Jasa RS</th>
                <th>Jasa BHP</th>
                <th>Jasa Alat</th>
                <th>Jasa Operator</th>
                <th>Jasa Anesthesi</th>
                <th>Jasa Paramedik</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($tarif)) {
                while ($row = oci_fetch_array($tarif, OCI_RETURN_LOBS)) {
					$tglAwal = dateIndonesia(substr($row['MT_TGL_AWAL'],0,9));
					$tglAkhir = dateIndonesia(substr($row['MT_TGL_AKHIR'],0,9));
                    echo '<tr id="' . $row['MT_KODE'] . '" class="value">';
                    echo '<td>' . $row['MT_KODE'] . '</td>';
                    echo '<td>' . $row['MPRO_NAMA'] . '</td>';
                    echo '<td>' . $row['RKLS_NAMA'] . '</td>';
                    echo '<td style="text-align:right">' . number_format($row['MT_TARIF'], 2, ',', '.') . '</td>';
                    echo '<td>' . $tglAwal . '</td>';
                    echo '<td>' . $tglAkhir . '</td>';
                    echo '<td style="text-align:right">' . number_format($row['MT_JSRS'], 2, ',', '.') . '</td>';
                    echo '<td style="text-align:right">' . number_format($row['MT_JSBHP'], 2, ',', '.') . '</td>';
                    echo '<td style="text-align:right">' . number_format($row['MT_JSALAT'], 2, ',', '.') . '</td>';
                    echo '<td style="text-align:right">' . number_format($row['MT_JPOPERATOR'], 2, ',', '.') . '</td>';
                    echo '<td style="text-align:right">' . number_format($row['MT_JPANESTHESI'], 2, ',', '.') . '</td>';
                    echo '<td style="text-align:right">' . number_format($row['MT_JPPARAMEDIK'], 2, ',', '.') . '</td>';
                    echo '</tr>';
                }
            }
            ?>
        </tbody>
    </table>
</div>
<script type="text/javascript">
    $(document).ready(function() {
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
                    $('#inputTarif').val(str['tarif']);
                    $('#inputTgglMulai').val(str['tgglMulai']);
                    $('#inputTgglAkhir').val(str['tgglAkhir']);
                    $('#inputJsRS').val(str['jsRS']);
                    $('#inputJsBHP').val(str['jsBHP']);
                    $('#inputJsAlat').val(str['jsAlat']);
                    $('#inputJsOperator').val(str['jsOperator']);
                    $('#inputJsAnesthesi').val(str['jsAnesthesi']);
                    $('#inputJsParamedik').val(str['jsParamedik']);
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

		$(document).on("keydown", "input,select,textarea", function(event) {
			if(event.keyCode == 13){
				var formInput = $('#formTarif').find('input,select,textarea');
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