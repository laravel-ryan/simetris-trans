<div class="row-fluid">
  <ul id="tabs" class="nav nav-tabs" data-tabs="tabs">
    <li class="active"><a href="#mdkep" data-toggle="tab">Mst Diagnosa Keperawatan</a></li>
    <li><a href="#mnic" data-toggle="tab">Mst Nic Keperawatan</a></li>
    <li><a href="#mnoc" data-toggle="tab">Mst Noc Keperawatan</a></li>
    <li><a href="#mjhd" data-toggle="tab">Mst Jenis Hubungan Diagnosa Keperawatan</a></li>
  </ul>
</div>

<div id="my-tab-content" class="tab-content">
  <div class="tab-pane active" id="mdkep">

    <form class="well form-horizontal" id="formmdkep" enctype="multipart/form-data">
      <div class="row-fluid">
        <div class="span8">
          <div class="btn-group">
            <button class="btn btn-primary" type="button" id="mdkep_btntambah"><i class="icon-plus"></i> Tambah</button>
            <button class="btn btn-warning" type="button" id="mdkep_btnubah"><i class="icon-edit"></i> Ubah</button>
            <button class="btn btn-danger" type="button" id="mdkep_btnhapus"><i class="icon-trash"></i> Hapus</button>
          </div>
        </div>
        <div class="span4"><span class="blinker right">MASTER DIAGNOSA KEPERAWATAN</span></div>
        <div class="span5">
          <div class="control-group">
            <label class="control-label" for="mdkep_kode">Kode</label>
            <div class="controls">
              <input type="hidden" id="mdkep_aksi" name="mdkep_aksi" disabled>
              <input type="hidden" id="mdkep_kode2" name="mdkep_kode2" placeholder="">
              <input type="text" id="mdkep_kode" name="mdkep_kode" placeholder="">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="mdkep_mstdomaindiagnosa">Domain Diagnosa Kep</label>
            <div class="controls">
              <input id="mdkep_mstdomaindiagnosa" name="mdkep_mstdomaindiagnosa" style="width: 217px">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="mdkep_nama">Nama</label>
            <div class="controls">
              <input type="text" id="mdkep_nama" name="mdkep_nama">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="mdkep_aktif">Aktif?</label>
            <div class="controls">
              <input type="checkbox" id="mdkep_aktif" name="mdkep_aktif" onChange="setCheckValue(this)">
            </div>
          </div>
        </div>
        <div class="span6">
          <div class="control-group">
            <label class="control-label" for="mdkep_tglawal">Tanggal Awal</label>
            <div class="controls">
              <input type="date" id="mdkep_tglawal" name="mdkep_tglawal">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="mdkep_akhir">Tanggal Akhir</label>
            <div class="controls">
              <input type="date" id="mdkep_akhir" name="mdkep_akhir">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="mdkep_keterangan">Keterangan</label>
            <div class="controls">
              <input type="text" id="mdkep_keterangan" name="mdkep_keterangan">
            </div>
          </div>
        </div>
      </div>
      <div class="row-fluid">
        <div class="offset5">
          <button type="button" class="btn btn-success" id="mdkep_btnsubmit" disabled>Simpan</button>
          <button type="button" class="btn" id="mdkep_btnreset" disabled>Reset</button>
          <button type="button" class="btn btn-danger" id="mdkep_btnbatal" disabled>Batal</button>
        </div>
      </div>
    </form>

    <div class="bs-docs-example">
      <table id="mdkep_table" class="table table-bordered display" style="cursor: pointer;" cellspacing="0" width="100%">
        <thead>
          <tr>
            <th>Kode</th>
            <th>Domain Diagnosa Kep</th>
            <th>Nama</th>
            <th>Tanggal Awal</th>
            <th>Tanggal Akhir</th>
            <th>Keterangan</th>
            <th>Aktif?</th>
          </tr>
        </thead>
        <tbody>
        </tbody>

        <tfoot>
          <tr>
            <th>Kode</th>
            <th>Domain Diagnosa Kep</th>
            <th>Nama</th>
            <th>Tanggal Awal</th>
            <th>Tanggal Akhir</th>
            <th>Keterangan</th>
            <th>Aktif?</th>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- init -->
    <script type="text/javascript">
      var formmdkep = "formmdkep";
      var inputselect = ['mdkep_mstdomaindiagnosa'];
      var mdkep_table;

      $(document).ready(function() {
        $("#mdkep_mstdomaindiagnosa").select2({
          placeholder: "Ketik Domain Diagnosa",
          ajax: {
            url: "<?php echo site_url('master/mst_diagnosa_keperawatan/get_list_mst_domain_diag_kep') ?>",
            dataType: 'json',
            type: 'POST',
            data: function(term) {
              return {
                q: term,
              };
            },
            results: function(res) {
              return {
                results: res.data
              };
            }
          },
        });

        mdkep_table = $('#mdkep_table').DataTable({
          "processing": true,
          "ajax": {
            "url": "<?php echo site_url('master/mst_diagnosa_keperawatan/ajax_list') ?>",
            "type": "POST"
          },
        });
        disableForm(formmdkep, inputselect);
      })
    </script>

    <!-- proses save -->
    <script type="text/javascript">
      $(document).on("click", "button#mdkep_btnsubmit", function() {

        $(".icon-exclamation-sign").closest('i').remove();

        $("#mdkep_btnsubmit").prop('disabled', true);
        $("#mdkep_btnreset").prop('disabled', true);
        $("#mdkep_btnbatal").prop('disabled', true);
        $.ajax({
          url: "<?= site_url('master/mst_diagnosa_keperawatan/save') ?>",
          type: "post",
          data: new FormData(document.getElementById(formmdkep)),
          processData: false,
          contentType: false,
          cache: false,
          dataType: "json",
          success: function(result) {
            toastr.success(result.message)
            clearForm(formmdkep, inputselect);
            disableForm(formmdkep, inputselect);
            mdkep_table.ajax.reload(null, false);
          },
          error: function(result, textStatus, errorThrown) {
            if (result.status == 500) {
              toastr["error"]("Tidak dapat mengirim pesan, coba lagi beberapa saat");
            } else if (typeof result.responseJSON.error == "undefined" || result.responseJSON.error == null) {
              toastr["error"]("Tidak dapat mengirim pesan, coba lagi beberapa saat")
            } else {
              if (typeof(result.responseJSON.error) === 'object') {
                // if (Array.isArray(result.responseJSON.error)) {
                $.each(result.responseJSON.error, function(key, value) {
                  $("#" + formmdkep + " [name='" + key + "']").after('<i class="icon-exclamation-sign"></i>');
                  $("#" + formmdkep + " [name='" + key + "[]']").after('<i class="icon-exclamation-sign"></i>');
                });
                toastr["error"]("Mohon lengkapi data");
              } else {
                toastr["error"](result.responseJSON.error);
              }
            }
            $("#mdkep_btnsubmit").prop('disabled', false);
            $("#mdkep_btnreset").prop('disabled', false);
            $("#mdkep_btnbatal").prop('disabled', false);
          }
        });
      })
    </script>

    <!-- btn handle -->
    <script type="text/javascript">
      $(document).ready(function() {
        $(document).on("click", "button#mdkep_btntambah", function() {
          // remove disabled properties
          clearForm(formmdkep, inputselect);
          enableForm(formmdkep, inputselect);
          $("#mdkep_btnsubmit").prop('disabled', false);
          $("#mdkep_btnreset").prop('disabled', false);
          $("#mdkep_btnbatal").prop('disabled', false);
          // set aksi
          $('#mdkep_aksi').val('create');
        });

        $(document).on("click", "button#mdkep_btnubah", function() {
          if ($('#mdkep_kode').val() == '') {
            alert('Pilih dahulu data yang akan diubah');
          } else {
            enableForm(formmdkep, inputselect);
            $("#mdkep_btnsubmit").prop('disabled', false);
            $("#mdkep_btnreset").prop('disabled', false);
            $("#mdkep_btnbatal").prop('disabled', false);
            // $('#mdkep_kode').prop('readonly', true);

            // set aksi
            $('#mdkep_aksi').val('update');
          }
        });

        $(document).on("click", "button#mdkep_btnhapus", function() {
          if ($('#mdkep_kode').val() == '') {
            alert('Pilih dahulu data yang akan dihapus');
          } else {
            var kode = $("#mdkep_kode").val();
            confirm = confirm('anda yakin ingin menghapus data ini?');
            if (confirm == true) {
              $.ajax({
                type: 'post',
                data: {
                  id: kode
                },
                url: "<?php echo site_url('master/mst_diagnosa_keperawatan/del'); ?>",
                success: function(result) {
                  toastr.success(result.message)
                  clearForm(formmdkep, inputselect);
                  disableForm(formmdkep, inputselect);
                  mdkep_table.ajax.reload(null, false);
                }
              });
            }
          }
        });

        $(document).on("click", "button#mdkep_btnreset", function() {
          clearForm(formmdkep, inputselect);
        });

        $(document).on("click", "button#mdkep_btnbatal", function() {
          clearForm(formmdkep, inputselect);
          disableForm(formmdkep, inputselect);
          $("#mdkep_btnsubmit").prop('disabled', true);
          $("#mdkep_btnreset").prop('disabled', true);
          $("#mdkep_btnbatal").prop('disabled', true);

          // reset aksi
          $('#mdkep_aksi').val('');
        });
      });
    </script>

    <!-- column handle -->
    <script type="text/javascript">
      $(document).ready(function() {
        $('#mdkep_table tbody').on('click', 'tr', function() {
          var id = mdkep_table.row(this).data();
          $.ajax({
            type: "post",
            url: "<?php echo site_url('master/mst_diagnosa_keperawatan/get_form_values'); ?>",
            data: {
              id: id[7]
            },
            dataType: 'json',
            success: function(res) {
              var str = res.data
              $('#mdkep_kode2').val(str['mdkep_kode']);
              $('#mdkep_kode').val(str['mdkep_kode']);
              $("#mdkep_mstdomaindiagnosa").select2("data", {
                id: str['mdkep_mstdomaindiagnosa'],
                text: str['mdkep_mstdomaindiagnosa_teks']
              });
              $('#mdkep_nama').val(str['mdkep_nama']);
              $('#mdkep_tglawal').val(str['mdkep_tglawal']);
              $('#mdkep_akhir').val(str['mdkep_akhir']);
              $('#mdkep_keterangan').val(str['mdkep_keterangan']);

              if (str['mdkep_aktif'] == 1) {
                $('#mdkep_aktif').prop('checked', true);
                $('#mdkep_aktif').val(1);
              } else {
                $('#mdkep_aktif').prop('checked', false);
                $('#mdkep_aktif').val(0);
              }

              // clearForm('formProduk');
              disableForm(formmdkep, inputselect);
              $("#mdkep_btnsubmit").prop('disabled', true);
              $("#mdkep_btnreset").prop('disabled', true);
              $("#mdkep_btnbatal").prop('disabled', true);
            }
          });
        });
      })
    </script>
  </div>

  <div class="tab-pane" id="mnic">

    <form class="well form-horizontal" id="formmnic" enctype="multipart/form-data">
      <div class="row-fluid">
        <div class="span8">
          <div class="btn-group">
            <button class="btn btn-primary" type="button" id="mnic_btntambah"><i class="icon-plus"></i> Tambah</button>
            <button class="btn btn-warning" type="button" id="mnic_btnubah"><i class="icon-edit"></i> Ubah</button>
            <button class="btn btn-danger" type="button" id="mnic_btnhapus"><i class="icon-trash"></i> Hapus</button>
          </div>
        </div>
        <div class="span4"><span class="blinker right">MASTER NIC KEPERAWATAN</span></div>
        <div class="span5">
          <div class="control-group">
            <label class="control-label" for="mnic_kode">Kode</label>
            <div class="controls">
              <input type="hidden" id="mnic_aksi" name="mnic_aksi" disabled>
              <input type="hidden" id="mnic_kode2" name="mnic_kode2" placeholder="">
              <input type="text" id="mnic_kode" name="mnic_kode" placeholder="">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="mnic_mdkep_kode">Mst Diagnosa Perawat</label>
            <div class="controls">
              <select id="mnic_mdkep_kode" name="mnic_mdkep_kode[]" class="" multiple="multiple" style="width:217px !important">
                <?php
                foreach ($mnic_mdkep_kode as $v) {
                  echo "<option value=" . $v->MDKEP_KODE . ">" . $v->MDKEP_NAMA . "</option>";
                }
                ?>
              </select>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="mnic_aktif">Aktif?</label>
            <div class="controls">
              <input type="checkbox" id="mnic_aktif" name="mnic_aktif" onChange="setCheckValue(this)">
            </div>
          </div>
        </div>
        <div class="span6">
          <div class="control-group">
            <label class="control-label" for="mnic_nama">Nama</label>
            <div class="controls">
              <input type="text" id="mnic_nama" name="mnic_nama">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="mnic_parent">Parent</label>
            <div class="controls">
              <input id="mnic_parent" name="mnic_parent" style="width: 217px">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="mnic_tindakan">Tindakan</label>
            <div class="controls">
              <select id="mnic_tindakan" name="mnic_tindakan">
                <option value="">...</option>
                <option value="1">edukasi</option>
                <option value="2">kolaborasi</option>
                <option value="3">observasi</option>
                <option value="4">terapiutik</option>
              </select>
            </div>
          </div>
        </div>
      </div>
      <div class="row-fluid">
        <div class="offset5">
          <button type="button" class="btn btn-success" id="mnic_btnsubmit" disabled>Simpan</button>
          <button type="button" class="btn" id="mnic_btnreset" disabled>Reset</button>
          <button type="button" class="btn btn-danger" id="mnic_btnbatal" disabled>Batal</button>
        </div>
      </div>
    </form>

    <div class="bs-docs-example">
      <table id="mnic_table" class="table table-bordered display" style="cursor: pointer;" cellspacing="0" width="100%">
        <thead>
          <tr>
            <th>Kode</th>
            <th>Master Diagnosa Keperawatan</th>
            <th>Nama</th>
            <th>Parent</th>
            <th>Tindakan</th>
            <th>Aktif?</th>
          </tr>
        </thead>
        <tbody>
        </tbody>

        <tfoot>
          <tr>
            <th>Kode</th>
            <th>Master Diagnosa Keperawatan</th>
            <th>Nama</th>
            <th>Parent</th>
            <th>Tindakan</th>
            <th>Aktif?</th>
          </tr>
        </tfoot>
      </table>
    </div>


    <!-- init -->
    <script type="text/javascript">
      var formmnic = "formmnic";
      var mnicinputselect = ['mnic_mdkep_kode', 'mnic_parent'];
      var mnic_table;

      $(document).ready(function() {
        $("#mnic_mdkep_kode").select2();

        $("#mnic_parent").select2({
          placeholder: "Ketik Parent",
          allowClear: true,
          ajax: {
            url: "<?php echo site_url('master/mst_nic_keperawatan/get_list_parent') ?>",
            dataType: 'json',
            type: 'POST',
            data: function(term) {
              return {
                q: term,
              };
            },
            results: function(res) {
              return {
                results: res.data
              };
            }
          },
        });

        mnic_table = $('#mnic_table').DataTable({
          "processing": true,
          "ajax": {
            "url": "<?php echo site_url('master/mst_nic_keperawatan/ajax_list') ?>",
            "type": "POST"
          },
        });
        disableForm(formmnic, mnicinputselect);
      })
    </script>

    <!-- proses save -->
    <script type="text/javascript">
      $(document).on("click", "button#mnic_btnsubmit", function() {

        $(".icon-exclamation-sign").closest('i').remove();

        $("#mnic_btnsubmit").prop('disabled', true);
        $("#mnic_btnreset").prop('disabled', true);
        $("#mnic_btnbatal").prop('disabled', true);
        $.ajax({
          url: "<?= site_url('master/mst_nic_keperawatan/save') ?>",
          type: "post",
          data: new FormData(document.getElementById(formmnic)),
          processData: false,
          contentType: false,
          cache: false,
          dataType: "json",
          success: function(result) {
            toastr.success(result.message)
            clearForm(formmnic, mnicinputselect);
            disableForm(formmnic, mnicinputselect);
            mnic_table.ajax.reload(null, false);
          },
          error: function(result, textStatus, errorThrown) {
            if (result.status == 500) {
              toastr["error"]("Tidak dapat mengirim pesan, coba lagi beberapa saat");
            } else if (typeof result.responseJSON.error == "undefined" || result.responseJSON.error == null) {
              toastr["error"]("Tidak dapat mengirim pesan, coba lagi beberapa saat")
            } else {
              if (typeof(result.responseJSON.error) === 'object') {
                // if (Array.isArray(result.responseJSON.error)) {
                $.each(result.responseJSON.error, function(key, value) {
                  $("#" + formmnic + " [name='" + key + "']").after('<i class="icon-exclamation-sign"></i>');
                  $("#" + formmnic + " [name='" + key + "[]']").after('<i class="icon-exclamation-sign"></i>');
                });
                toastr["error"]("Mohon lengkapi data");
              } else {
                toastr["error"](result.responseJSON.error);
              }
            }
            $("#mnic_btnsubmit").prop('disabled', false);
            $("#mnic_btnreset").prop('disabled', false);
            $("#mnic_btnbatal").prop('disabled', false);
          }
        });
      })
    </script>

    <!-- btn handle -->
    <script type="text/javascript">
      $(document).ready(function() {
        $(document).on("click", "button#mnic_btntambah", function() {
          // remove disabled properties
          clearForm(formmnic, mnicinputselect);
          // $('#mnic_mdkep_kode').val(null).trigger('change');
          enableForm(formmnic, mnicinputselect);
          $("#mnic_btnsubmit").prop('disabled', false);
          $("#mnic_btnreset").prop('disabled', false);
          $("#mnic_btnbatal").prop('disabled', false);
          // set aksi
          $('#mnic_aksi').val('create');
        });

        $(document).on("click", "button#mnic_btnubah", function() {
          if ($('#mnic_kode').val() == '') {
            alert('Pilih dahulu data yang akan diubah');
          } else {
            enableForm(formmnic, mnicinputselect);
            $("#mnic_btnsubmit").prop('disabled', false);
            $("#mnic_btnreset").prop('disabled', false);
            $("#mnic_btnbatal").prop('disabled', false);
            // $('#mnic_kode').prop('readonly', true);

            // set aksi
            $('#mnic_aksi').val('update');
          }
        });

        $(document).on("click", "button#mnic_btnhapus", function() {
          if ($('#mnic_kode').val() == '') {
            alert('Pilih dahulu data yang akan dihapus');
          } else {
            var kode = $("#mnic_kode").val();
            confirm = confirm('anda yakin ingin menghapus data ini?');
            if (confirm == true) {
              $.ajax({
                type: 'post',
                data: {
                  id: kode
                },
                url: "<?php echo site_url('master/mst_nic_keperawatan/del'); ?>",
                success: function(result) {
                  toastr.success(result.message)
                  clearForm(formmnic, mnicinputselect);
                  disableForm(formmnic, mnicinputselect);
                  mnic_table.ajax.reload(null, false);
                }
              });
            }
          }
        });

        $(document).on("click", "button#mnic_btnreset", function() {
          clearForm(formmnic, mnicinputselect);
        });

        $(document).on("click", "button#mnic_btnbatal", function() {
          clearForm(formmnic, mnicinputselect);
          disableForm(formmnic, mnicinputselect);
          $("#mnic_btnsubmit").prop('disabled', true);
          $("#mnic_btnreset").prop('disabled', true);
          $("#mnic_btnbatal").prop('disabled', true);

          // reset aksi
          $('#mnic_aksi').val('');
        });
      });
    </script>

    <!-- column handle -->
    <script type="text/javascript">
      $(document).ready(function() {
        $('#mnic_table tbody').on('click', 'tr', function() {
          var id = mnic_table.row(this).data();
          $('#mnic_mdkep_kode').val(null).trigger('change');
          $.ajax({
            type: "post",
            url: "<?php echo site_url('master/mst_nic_keperawatan/get_form_values'); ?>",
            data: {
              id: id[6]
            },
            dataType: 'json',
            success: function(res) {
              var str = res.data
              $('#mnic_kode2').val(str['mnic_kode']);
              $('#mnic_kode').val(str['mnic_kode']);
              $('#mnic_mdkep_kode').select2('val', str['mnic_mdkep_kode']);
              $('#mnic_nama').val(str['mnic_nama']);
              // $('#mnic_parent').val(str['mnic_parent']);
              $("#mnic_parent").select2("data", {
                id: str['mnic_parent'],
                text: str['mnic_parent_nama']
              });
              $('#mnic_tindakan').val(str['mnic_tindakan']);

              if (str['mnic_aktif'] == 1) {
                $('#mnic_aktif').prop('checked', true);
                $('#mnic_aktif').val(1);
              } else {
                $('#mnic_aktif').prop('checked', false);
                $('#mnic_aktif').val(0);
              }

              // clearForm('formProduk');
              disableForm(formmnic, mnicinputselect);
              $("#mnic_btnsubmit").prop('disabled', true);
              $("#mnic_btnreset").prop('disabled', true);
              $("#mnic_btnbatal").prop('disabled', true);
            }
          });
        });
      })
    </script>
  </div>

  <div class="tab-pane" id="mnoc">

    <form class="well form-horizontal" id="formmnoc" enctype="multipart/form-data">
      <div class="row-fluid">
        <div class="span8">
          <div class="btn-group">
            <button class="btn btn-primary" type="button" id="mnoc_btntambah"><i class="icon-plus"></i> Tambah</button>
            <button class="btn btn-warning" type="button" id="mnoc_btnubah"><i class="icon-edit"></i> Ubah</button>
            <button class="btn btn-danger" type="button" id="mnoc_btnhapus"><i class="icon-trash"></i> Hapus</button>
          </div>
        </div>
        <div class="span4"><span class="blinker right">MASTER NOC KEPERAWATAN</span></div>
        <div class="span5">
          <div class="control-group">
            <label class="control-label" for="mnoc_kode">Kode</label>
            <div class="controls">
              <input type="hidden" id="mnoc_aksi" name="mnoc_aksi" disabled>
              <input type="hidden" id="mnoc_kode2" name="mnoc_kode2" placeholder="">
              <input type="text" id="mnoc_kode" name="mnoc_kode" placeholder="">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="mnoc_mdkep_kode">Mst Diagnosa Perawat</label>
            <div class="controls">
              <select id="mnoc_mdkep_kode" name="mnoc_mdkep_kode[]" class="" multiple="multiple" style="width:217px !important">
                <?php
                foreach ($mnic_mdkep_kode as $v) {
                  echo "<option value=" . $v->MDKEP_KODE . ">" . $v->MDKEP_NAMA . "</option>";
                }
                ?>
              </select>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="mnoc_aktif">Aktif?</label>
            <div class="controls">
              <input type="checkbox" id="mnoc_aktif" name="mnoc_aktif" onChange="setCheckValue(this)">
            </div>
          </div>
        </div>
        <div class="span6">
          <div class="control-group">
            <label class="control-label" for="mnoc_nama">Nama</label>
            <div class="controls">
              <input type="text" id="mnoc_nama" name="mnoc_nama">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="mnoc_parent">Parent</label>
            <div class="controls">
              <input id="mnoc_parent" name="mnoc_parent" style="width: 217px">
            </div>
          </div>
        </div>
      </div>
      <div class="row-fluid">
        <div class="offset5">
          <button type="button" class="btn btn-success" id="mnoc_btnsubmit" disabled>Simpan</button>
          <button type="button" class="btn" id="mnoc_btnreset" disabled>Reset</button>
          <button type="button" class="btn btn-danger" id="mnoc_btnbatal" disabled>Batal</button>
        </div>
      </div>
    </form>

    <div class="bs-docs-example">
      <table id="mnoc_table" class="table table-bordered display" style="cursor: pointer;" cellspacing="0" width="100%">
        <thead>
          <tr>
            <th>Kode</th>
            <th>Master Diagnosa Keperawatan</th>
            <th>Nama</th>
            <th>Parent</th>
            <th>Aktif?</th>
          </tr>
        </thead>
        <tbody>
        </tbody>

        <tfoot>
          <tr>
            <th>Kode</th>
            <th>Master Diagnosa Keperawatan</th>
            <th>Nama</th>
            <th>Parent</th>
            <th>Aktif?</th>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- init -->
    <script type="text/javascript">
      var formmnoc = "formmnoc";
      var mnocinputselect = ['mnoc_parent', 'mnoc_mdkep_kode'];
      var mnoc_table;

      $(document).ready(function() {
        $("#mnoc_mdkep_kode").select2();
        $("#mnoc_parent").select2({
          placeholder: "Ketik Parent",
          allowClear: true,
          ajax: {
            url: "<?php echo site_url('master/mst_noc_keperawatan/get_list_parent') ?>",
            dataType: 'json',
            type: 'POST',
            data: function(term) {
              return {
                q: term,
              };
            },
            results: function(res) {
              return {
                results: res.data
              };
            }
          },
        });

        mnoc_table = $('#mnoc_table').DataTable({
          "processing": true,
          "ajax": {
            "url": "<?php echo site_url('master/mst_noc_keperawatan/ajax_list') ?>",
            "type": "POST"
          },
        });
        disableForm(formmnoc, mnocinputselect);
      })
    </script>

    <!-- proses save -->
    <script type="text/javascript">
      $(document).on("click", "button#mnoc_btnsubmit", function() {

        $(".icon-exclamation-sign").closest('i').remove();

        $("#mnoc_btnsubmit").prop('disabled', true);
        $("#mnoc_btnreset").prop('disabled', true);
        $("#mnoc_btnbatal").prop('disabled', true);
        $.ajax({
          url: "<?= site_url('master/mst_noc_keperawatan/save') ?>",
          type: "post",
          data: new FormData(document.getElementById(formmnoc)),
          processData: false,
          contentType: false,
          cache: false,
          dataType: "json",
          success: function(result) {
            toastr.success(result.message)
            clearForm(formmnoc, mnocinputselect);
            disableForm(formmnoc, mnocinputselect);
            mnoc_table.ajax.reload(null, false);
          },
          error: function(result, textStatus, errorThrown) {
            if (result.status == 500) {
              toastr["error"]("Tidak dapat mengirim pesan, coba lagi beberapa saat");
            } else if (typeof result.responseJSON.error == "undefined" || result.responseJSON.error == null) {
              toastr["error"]("Tidak dapat mengirim pesan, coba lagi beberapa saat")
            } else {
              if (typeof(result.responseJSON.error) === 'object') {
                // if (Array.isArray(result.responseJSON.error)) {
                $.each(result.responseJSON.error, function(key, value) {
                  $("#" + formmnoc + " [name='" + key + "']").after('<i class="icon-exclamation-sign"></i>');
                  $("#" + formmnoc + " [name='" + key + "[]']").after('<i class="icon-exclamation-sign"></i>');
                });
                toastr["error"]("Mohon lengkapi data");
              } else {
                toastr["error"](result.responseJSON.error);
              }
            }
            $("#mnoc_btnsubmit").prop('disabled', false);
            $("#mnoc_btnreset").prop('disabled', false);
            $("#mnoc_btnbatal").prop('disabled', false);
          }
        });
      })
    </script>

    <!-- btn handle -->
    <script type="text/javascript">
      $(document).ready(function() {
        $(document).on("click", "button#mnoc_btntambah", function() {
          // remove disabled properties
          clearForm(formmnoc, mnocinputselect);
          enableForm(formmnoc, mnocinputselect);
          $("#mnoc_btnsubmit").prop('disabled', false);
          $("#mnoc_btnreset").prop('disabled', false);
          $("#mnoc_btnbatal").prop('disabled', false);
          // set aksi
          $('#mnoc_aksi').val('create');
        });

        $(document).on("click", "button#mnoc_btnubah", function() {
          if ($('#mnoc_kode').val() == '') {
            alert('Pilih dahulu data yang akan diubah');
          } else {
            enableForm(formmnoc, mnocinputselect);
            $("#mnoc_btnsubmit").prop('disabled', false);
            $("#mnoc_btnreset").prop('disabled', false);
            $("#mnoc_btnbatal").prop('disabled', false);
            // $('#mnoc_kode').prop('readonly', true);

            // set aksi
            $('#mnoc_aksi').val('update');
          }
        });

        $(document).on("click", "button#mnoc_btnhapus", function() {
          if ($('#mnoc_kode').val() == '') {
            alert('Pilih dahulu data yang akan dihapus');
          } else {
            var kode = $("#mnoc_kode").val();
            confirm = confirm('anda yakin ingin menghapus data ini?');
            if (confirm == true) {
              $.ajax({
                type: 'post',
                data: {
                  id: kode
                },
                url: "<?php echo site_url('master/mst_noc_keperawatan/del'); ?>",
                success: function(result) {
                  toastr.success(result.message)
                  clearForm(formmnoc, mnocinputselect);
                  disableForm(formmnoc, mnocinputselect);
                  mnoc_table.ajax.reload(null, false);
                }
              });
            }
          }
        });

        $(document).on("click", "button#mnoc_btnreset", function() {
          clearForm(formmnoc, mnocinputselect);
        });

        $(document).on("click", "button#mnoc_btnbatal", function() {
          clearForm(formmnoc, mnocinputselect);
          disableForm(formmnoc, mnocinputselect);
          $("#mnoc_btnsubmit").prop('disabled', true);
          $("#mnoc_btnreset").prop('disabled', true);
          $("#mnoc_btnbatal").prop('disabled', true);

          // reset aksi
          $('#mnoc_aksi').val('');
        });
      });
    </script>

    <!-- column handle -->
    <script type="text/javascript">
      $(document).ready(function() {
        $('#mnoc_table tbody').on('click', 'tr', function() {
          var id = mnoc_table.row(this).data();
          $.ajax({
            type: "post",
            url: "<?php echo site_url('master/mst_noc_keperawatan/get_form_values'); ?>",
            data: {
              id: id[5]
            },
            dataType: 'json',
            success: function(res) {
              var str = res.data
              $('#mnoc_kode2').val(str['mnoc_kode']);
              $('#mnoc_kode').val(str['mnoc_kode']);
              $('#mnoc_mdkep_kode').select2('val', str['mnoc_mdkep_kode']);
              $('#mnoc_nama').val(str['mnoc_nama']);
              $("#mnoc_parent").select2("data", {
                id: str['mnoc_parent'],
                text: str['mnoc_parent_nama']
              });

              if (str['mnoc_aktif'] == 1) {
                $('#mnoc_aktif').prop('checked', true);
                $('#mnoc_aktif').val(1);
              } else {
                $('#mnoc_aktif').prop('checked', false);
                $('#mnoc_aktif').val(0);
              }

              // clearForm('formProduk');
              disableForm(formmnoc, mnocinputselect);
              $("#mnoc_btnsubmit").prop('disabled', true);
              $("#mnoc_btnreset").prop('disabled', true);
              $("#mnoc_btnbatal").prop('disabled', true);
            }
          });
        });
      })
    </script>
  </div>

  <div class="tab-pane" id="mjhd">

    <form class="well form-horizontal" id="formmjhd" enctype="multipart/form-data">
      <div class="row-fluid">
        <div class="span8">
          <div class="btn-group">
            <button class="btn btn-primary" type="button" id="mjhd_btntambah"><i class="icon-plus"></i> Tambah</button>
            <button class="btn btn-warning" type="button" id="mjhd_btnubah"><i class="icon-edit"></i> Ubah</button>
            <button class="btn btn-danger" type="button" id="mjhd_btnhapus"><i class="icon-trash"></i> Hapus</button>
          </div>
        </div>
        <div class="span4"><span class="blinker right">MASTER NOC KEPERAWATAN</span></div>
        <div class="span5">
          <div class="control-group">
            <label class="control-label" for="mjhd_kode">Kode</label>
            <div class="controls">
              <input type="hidden" id="mjhd_aksi" name="mjhd_aksi" disabled>
              <input type="hidden" id="mjhd_kode2" name="mjhd_kode2" placeholder="">
              <input type="text" id="mjhd_kode" name="mjhd_kode" placeholder="">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="mjhd_mdkep_kode">Mst Diagnosa Perawat</label>
            <div class="controls">
              <select id="mjhd_mdkep_kode" name="mjhd_mdkep_kode" class="" style="width:217px !important">
                <?php
                foreach ($mnic_mdkep_kode as $v) {
                  echo "<option value=" . $v->MDKEP_KODE . ">" . $v->MDKEP_NAMA . "</option>";
                }
                ?>
              </select>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="mjhd_aktif">Aktif?</label>
            <div class="controls">
              <input type="checkbox" id="mjhd_aktif" name="mjhd_aktif" onChange="setCheckValue(this)">
            </div>
          </div>
        </div>
        <div class="span6">
          <div class="control-group">
            <label class="control-label" for="mjhd_nama">Nama</label>
            <div class="controls">
              <input type="text" id="mjhd_nama" name="mjhd_nama">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="mjhd_jenisdata">Jenis Data Dukung</label>
            <div class="controls">
              <select id="mjhd_jenisdata" name="mjhd_jenisdata">
                <option value="">...</option>
                <option value="1">Hubungan Diagnosa</option>
                <option value="2">Tanda Mayor</option>
                <option value="3">Tanda Minor</option>
                <option value="4">Faktor Risiko</option>
                <option value="5">Kondisi Klinis</option>
              </select>
              <i class="icon-asterisk"></i>
            </div>
          </div>
        </div>
      </div>
      <div class="row-fluid">
        <div class="offset5">
          <button type="button" class="btn btn-success" id="mjhd_btnsubmit" disabled>Simpan</button>
          <button type="button" class="btn" id="mjhd_btnreset" disabled>Reset</button>
          <button type="button" class="btn btn-danger" id="mjhd_btnbatal" disabled>Batal</button>
        </div>
      </div>
    </form>

    <div class="bs-docs-example">
      <table id="mjhd_table" class="table table-bordered display" style="cursor: pointer;" cellspacing="0" width="100%">
        <thead>
          <tr>
            <th>Kode</th>
            <th>Master Diagnosa Keperawatan</th>
            <th>Nama</th>
            <th>Jenis Data Dukung</th>
            <th>Aktif?</th>
          </tr>
        </thead>
        <tbody>
        </tbody>

        <tfoot>
          <tr>
            <th>Kode</th>
            <th>Master Diagnosa Keperawatan</th>
            <th>Nama</th>
            <th>Jenis Data Dukung</th>
            <th>Aktif?</th>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- init -->
    <script type="text/javascript">
      var formmjhd = "formmjhd";
      var mjhdinputselect = ['mjhd_mdkep_kode'];
      var mjhd_table;

      $(document).ready(function() {
        $("#mjhd_mdkep_kode").select2();

        mjhd_table = $('#mjhd_table').DataTable({
          "processing": true,
          "ajax": {
            "url": "<?php echo site_url('master/mst_jenis_hub_diag_perawat/ajax_list') ?>",
            "type": "POST"
          },
        });
        disableForm(formmjhd, mjhdinputselect);
      })
    </script>

    <!-- proses save -->
    <script type="text/javascript">
      $(document).on("click", "button#mjhd_btnsubmit", function() {

        $(".icon-exclamation-sign").closest('i').remove();

        $("#mjhd_btnsubmit").prop('disabled', true);
        $("#mjhd_btnreset").prop('disabled', true);
        $("#mjhd_btnbatal").prop('disabled', true);
        $.ajax({
          url: "<?= site_url('master/mst_jenis_hub_diag_perawat/save') ?>",
          type: "post",
          data: new FormData(document.getElementById(formmjhd)),
          processData: false,
          contentType: false,
          cache: false,
          dataType: "json",
          success: function(result) {
            toastr.success(result.message)
            clearForm(formmjhd, mjhdinputselect);
            disableForm(formmjhd, mjhdinputselect);
            mjhd_table.ajax.reload(null, false);
          },
          error: function(result, textStatus, errorThrown) {
            if (result.status == 500) {
              toastr["error"]("Tidak dapat mengirim pesan, coba lagi beberapa saat");
            } else if (typeof result.responseJSON.error == "undefined" || result.responseJSON.error == null) {
              toastr["error"]("Tidak dapat mengirim pesan, coba lagi beberapa saat")
            } else {
              if (typeof(result.responseJSON.error) === 'object') {
                // if (Array.isArray(result.responseJSON.error)) {
                $.each(result.responseJSON.error, function(key, value) {
                  $("#" + formmjhd + " [name='" + key + "']").after('<i class="icon-exclamation-sign"></i>');
                  $("#" + formmjhd + " [name='" + key + "[]']").after('<i class="icon-exclamation-sign"></i>');
                });
                toastr["error"]("Mohon lengkapi data");
              } else {
                toastr["error"](result.responseJSON.error);
              }
            }
            $("#mjhd_btnsubmit").prop('disabled', false);
            $("#mjhd_btnreset").prop('disabled', false);
            $("#mjhd_btnbatal").prop('disabled', false);
          }
        });
      })
    </script>

    <!-- btn handle -->
    <script type="text/javascript">
      $(document).ready(function() {
        $(document).on("click", "button#mjhd_btntambah", function() {
          // remove disabled properties
          clearForm(formmjhd, mjhdinputselect);
          enableForm(formmjhd, mjhdinputselect);
          $("#mjhd_btnsubmit").prop('disabled', false);
          $("#mjhd_btnreset").prop('disabled', false);
          $("#mjhd_btnbatal").prop('disabled', false);
          // set aksi
          $('#mjhd_aksi').val('create');
        });

        $(document).on("click", "button#mjhd_btnubah", function() {
          if ($('#mjhd_kode').val() == '') {
            alert('Pilih dahulu data yang akan diubah');
          } else {
            enableForm(formmjhd, mjhdinputselect);
            $("#mjhd_btnsubmit").prop('disabled', false);
            $("#mjhd_btnreset").prop('disabled', false);
            $("#mjhd_btnbatal").prop('disabled', false);
            // $('#mjhd_kode').prop('readonly', true);

            // set aksi
            $('#mjhd_aksi').val('update');
          }
        });

        $(document).on("click", "button#mjhd_btnhapus", function() {
          if ($('#mjhd_kode').val() == '') {
            alert('Pilih dahulu data yang akan dihapus');
          } else {
            var kode = $("#mjhd_kode").val();
            confirm = confirm('anda yakin ingin menghapus data ini?');
            if (confirm == true) {
              $.ajax({
                type: 'post',
                data: {
                  id: kode
                },
                url: "<?php echo site_url('master/mst_jenis_hub_diag_perawat/del'); ?>",
                success: function(result) {
                  toastr.success(result.message)
                  clearForm(formmjhd, mjhdinputselect);
                  disableForm(formmjhd, mjhdinputselect);
                  mjhd_table.ajax.reload(null, false);
                }
              });
            }
          }
        });

        $(document).on("click", "button#mjhd_btnreset", function() {
          clearForm(formmjhd, mjhdinputselect);
        });

        $(document).on("click", "button#mjhd_btnbatal", function() {
          clearForm(formmjhd, mjhdinputselect);
          disableForm(formmjhd, mjhdinputselect);
          $("#mjhd_btnsubmit").prop('disabled', true);
          $("#mjhd_btnreset").prop('disabled', true);
          $("#mjhd_btnbatal").prop('disabled', true);

          // reset aksi
          $('#mjhd_aksi').val('');
        });
      });
    </script>

    <!-- column handle -->
    <script type="text/javascript">
      $(document).ready(function() {
        $('#mjhd_table tbody').on('click', 'tr', function() {
          var id = mjhd_table.row(this).data();
          $.ajax({
            type: "post",
            url: "<?php echo site_url('master/mst_jenis_hub_diag_perawat/get_form_values'); ?>",
            data: {
              id: id[5]
            },
            dataType: 'json',
            success: function(res) {
              var str = res.data
              $('#mjhd_kode2').val(str['mjhd_kode']);
              $('#mjhd_kode').val(str['mjhd_kode']);
              $('#mjhd_mdkep_kode').select2('val', str['mjhd_mdkep_kode']);
              $('#mjhd_nama').val(str['mjhd_nama']);
              $('#mjhd_jenisdata').val(str['mjhd_jenisdata']);

              if (str['mjhd_aktif'] == 1) {
                $('#mjhd_aktif').prop('checked', true);
                $('#mjhd_aktif').val(1);
              } else {
                $('#mjhd_aktif').prop('checked', false);
                $('#mjhd_aktif').val(0);
              }

              // clearForm('formProduk');
              disableForm(formmjhd, mjhdinputselect);
              $("#mjhd_btnsubmit").prop('disabled', true);
              $("#mjhd_btnreset").prop('disabled', true);
              $("#mjhd_btnbatal").prop('disabled', true);
            }
          });
        });
      })
    </script>
  </div>

</div>



<!-- additional functions -->
<script type="text/javascript">
  function disableForm(id, inputselectss) {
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
    inputselectss.forEach((v) => {
      $('#' + v).select2('enable', false);
    })
  }

  function enableForm(id, inputselectss) {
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
    inputselectss.forEach((v) => {
      $('#' + v).select2('enable', true);
    })
  }

  function clearForm(id, inputselectss) {
    $("input:radio").prop("checked", false);
    var group = document.getElementById(id);
    for (var i = 0; i < group.elements.length; i++) {
      if ('submit' != group.elements[i].type && 'reset' != group.elements[i].type && 'radio' != group.elements[i].type) {
        group.elements[i].checked = false;
        group.elements[i].value = '';
        group.elements[i].selectedIndex = 0;
      }
    }
    $("#" + id + " .icon-exclamation-sign").closest('i').remove();

    inputselectss.forEach((v) => {
      $('#' + v).val('').trigger('change');
      $('#' + v).val([]).trigger('change');
      $("#" + v).select2("val", "");
    })
  }

  function setCheckValue(obj) {
    if (obj.checked) {
      obj.value = '1';
    } else {
      obj.value = '0';
    }
  }
</script>