<div class="row-fluid">
  <div class="span8">
    <div class="btn-group">
      <button class="btn btn-primary" type="button" id="btn-tambah"><i class="icon-plus"></i> Tambah</button>
      <button class="btn btn-warning" type="button" id="btn-ubah"><i class="icon-edit"></i> Ubah</button>
      <button class="btn btn-danger" type="button" id="btn-hapus"><i class="icon-trash"></i> Hapus</button>
    </div>
  </div>
  <div class="span4"><span class="blinker right">SETTING ISODOSE REGISTRASI PASIEN KHUSUS</span></div>
</div>

<form class="well form-horizontal" id="formUtama" enctype="multipart/form-data">
  <div class="row-fluid">
    <div class="span6">
      <div class="control-group">
        <label class="control-label" for="inputKode">Kode</label>
        <div class="controls">
          <input type="hidden" id="aksi" name="aksi" disabled>
          <input type="text" id="inputKode" name="kode" placeholder="">
          <i class="icon-asterisk"></i>
        </div>
      </div>
      <div class="control-group">
        <label class="control-label" for="input_nama">Nama</label>
        <div class="controls">
          <input type="text" name="input_nama" id="input_nama">
          <i class="icon-asterisk"></i>
        </div>
      </div>
      <div class="control-group">
        <label class="control-label" for="input_kodeapp">Kode APP</label>
        <div class="controls">
          <input type="text" name="input_kodeapp" id="input_kodeapp">
        </div>
      </div>
      <div class="control-group">
        <label class="control-label" for="input_mst_produk">Master Produk</label>
        <div class="controls">
          <input name="input_mst_produk" id="input_mst_produk" style="width: 217px">
          <i class="icon-asterisk"></i>
        </div>
      </div>
      <div class="control-group">
        <label class="control-label" for="input_mst_icd9">Master ICD9</label>
        <div class="controls">
          <input name="input_mst_icd9" id="input_mst_icd9" style="width: 217px">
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
        <label class="control-label" for="input_jenis_tindakan_rs">Jenis Tindakan RS</label>
        <div class="controls">
          <input name="input_jenis_tindakan_rs" id="input_jenis_tindakan_rs" style="width: 217px">
        </div>
      </div>
      <div class="control-group">
        <label class="control-label" for="input_ref_regio_berulang">Reff Regio Kunjungan Berulang</label>
        <div class="controls">
          <input name="input_ref_regio_berulang" id="input_ref_regio_berulang" style="width: 217px">
        </div>
      </div>
      <div class="control-group">
        <label class="control-label" for="input_is_ambil_diag_lama_utama">Ambil Diagnosa Lama Utama</label>
        <div class="controls">
          <input type="checkbox" id="input_is_ambil_diag_lama_utama" name="input_is_ambil_diag_lama_utama" onChange="setCheckValue(this)">
        </div>
      </div>
      <div class="control-group">
        <label class="control-label" for="input_nama_diag_lama">Nama Diagnosa Lama</label>
        <div class="controls">
          <input type="text" name="input_nama_diag_lama" id="input_nama_diag_lama">
        </div>
      </div>
      <div class="control-group">
        <label class="control-label" for="input_is_ambil_diag_lama_lain">Ambil Diagnosa Lama Lain</label>
        <div class="controls">
          <input type="checkbox" id="input_is_ambil_diag_lama_lain" name="input_is_ambil_diag_lama_lain" onChange="setCheckValue(this)">
        </div>
      </div>
    </div>
  </div>
  <div class="row-fluid">
    <div class="offset5">
      <button type="button" class="btn btn-success" id="btn-submit" disabled>Simpan</button>
      <button type="button" class="btn" id="btn-reset" disabled>Reset</button>
      <button type="button" class="btn btn-danger" id="btn-batal" disabled>Batal</button>
    </div>
  </div>
</form>

<div class="bs-docs-example">
  <table id="table" class="table table-bordered display" style="cursor: pointer;" cellspacing="0" width="100%">
    <thead>
      <tr>
        <th>Kode</th>
        <th>Nama</th>
        <th>Kode APP</th>
        <th>Master Produk</th>
        <th>Master ICD9</th>
        <th>Jenis Tindakan RS</th>
        <th>Reff Regio Kunj Berulang</th>
        <th>Ambil Diagnosa Lama</th>
        <th>Nama Diagnosa lama</th>
        <th>Ambil Diagnosa Lain</th>
        <th>Aktif?</th>
      </tr>
    </thead>
    <tbody>
    </tbody>

    <tfoot>
      <tr>
        <th>Kode</th>
        <th>Nama</th>
        <th>Kode APP</th>
        <th>Master Produk</th>
        <th>Master ICD9</th>
        <th>Jenis Tindakan RS</th>
        <th>Reff Regio Kunj Berulang</th>
        <th>Ambil Diagnosa Lama</th>
        <th>Nama Diagnosa lama</th>
        <th>Ambil Diagnosa Lain</th>
        <th>Aktif?</th>
      </tr>
    </tfoot>
  </table>
</div>

<!-- init -->
<script type="text/javascript">
  var id_form = "formUtama";
  var inputselect = ["input_mst_produk", "input_mst_icd9", "input_ref_regio_berulang", "input_jenis_tindakan_rs"];
  var table;

  $(document).ready(function() {
    $("#input_mst_produk").select2({
      placeholder: "Pilih produk",
      minimumInputLength: 1,
      ajax: {
        url: "<?php echo site_url('referensi/ref_isodose_teknik_tps_radio/get_list_mst_produk') ?>",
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

    $("#input_mst_icd9").select2({
      placeholder: "Pilih icd9",
      minimumInputLength: 1,
      ajax: {
        url: "<?php echo site_url('referensi/ref_isodose_teknik_tps_radio/get_list_mst_icd9') ?>",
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

    $("#input_ref_regio_berulang").select2({
      placeholder: "Pilih ref regio berulang",
      ajax: {
        url: "<?php echo site_url('referensi/ref_isodose_teknik_tps_radio/get_list_ref_regio_berulang') ?>",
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

    $("#input_jenis_tindakan_rs").select2({
      placeholder: "Pilih ref jenis tindakan rs",
      minimumInputLength: 1,
      ajax: {
        url: "<?php echo site_url('referensi/ref_isodose_teknik_tps_radio/get_list_ref_jenis_tindakan_rs') ?>",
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

    table = $('#table').DataTable({
      "processing": true,
      "ajax": {
        "url": "<?php echo site_url('referensi/ref_isodose_teknik_tps_radio/ajax_list') ?>",
        "type": "POST"
      },
    });
    disableForm(id_form);
  })
</script>

<!-- proses save -->
<script type="text/javascript">
  $(document).on("click", "button#btn-submit", function() {

    $(".icon-exclamation-sign").closest('i').remove();

    $("#btn-submit").prop('disabled', true);
    $("#btn-reset").prop('disabled', true);
    $("#btn-batal").prop('disabled', true);
    $.ajax({
      url: "<?= site_url('referensi/ref_isodose_teknik_tps_radio/save') ?>",
      type: "post",
      data: new FormData(document.getElementById(id_form)),
      processData: false,
      contentType: false,
      cache: false,
      dataType: "json",
      success: function(result) {
        toastr.success(result.message)
        clearForm(id_form);
        disableForm(id_form);
        table.ajax.reload(null, false);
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
              $("#" + id_form + " [name='" + key + "']").after('<i class="icon-exclamation-sign"></i>');
              $("#" + id_form + " [name='" + key + "[]']").after('<i class="icon-exclamation-sign"></i>');
            });
            toastr["error"]("Mohon lengkapi data");
          } else {
            toastr["error"](result.responseJSON.error);
          }
        }
        $("#btn-submit").prop('disabled', false);
        $("#btn-reset").prop('disabled', false);
        $("#btn-batal").prop('disabled', false);
      }
    });
  })
</script>

<!-- btn handle -->
<script type="text/javascript">
  $(document).ready(function() {
    $(document).on("click", "button#btn-tambah", function() {
      // remove disabled properties
      clearForm(id_form);
      enableForm(id_form);
      $("#btn-submit").prop('disabled', false);
      $("#btn-reset").prop('disabled', false);
      $("#btn-batal").prop('disabled', false);
      $('#inputKode').prop('readonly', true);

      // set aksi
      $('#aksi').val('create');
    });

    $(document).on("click", "button#btn-ubah", function() {
      if ($('#inputKode').val() == '') {
        alert('Pilih dahulu data yang akan diubah');
      } else {
        enableForm(id_form);
        $("#btn-submit").prop('disabled', false);
        $("#btn-reset").prop('disabled', false);
        $("#btn-batal").prop('disabled', false);
        $('#inputKode').prop('readonly', true);

        // set aksi
        $('#aksi').val('update');
      }
    });

    $(document).on("click", "button#btn-hapus", function() {
      if ($('#inputKode').val() == '') {
        alert('Pilih dahulu data yang akan dihapus');
      } else {
        var kode = $("#inputKode").val();
        if (confirm('anda yakin ingin menghapus data ini?')) {
          $.ajax({
            type: 'post',
            data: {
              id: kode
            },
            url: "<?php echo site_url('referensi/ref_isodose_teknik_tps_radio/del'); ?>",
            success: function(result) {
              toastr.success(result.message)
              clearForm(id_form);
              disableForm(id_form);
              table.ajax.reload(null, false);
            }
          });
        }
      }
    });

    $(document).on("click", "button#btn-reset", function() {
      clearForm(id_form);
    });

    $(document).on("click", "button#btn-batal", function() {
      clearForm(id_form);
      disableForm(id_form);
      $("#btn-submit").prop('disabled', true);
      $("#btn-reset").prop('disabled', true);
      $("#btn-batal").prop('disabled', true);

      // reset aksi
      $('#aksi').val('');
    });
  });
</script>

<!-- column handle -->
<script type="text/javascript">
  $(document).ready(function() {
    $('#table tbody').on('click', 'tr', function() {
      var id = table.row(this).data();
      $.ajax({
        type: "post",
        url: "<?php echo site_url('referensi/ref_isodose_teknik_tps_radio/get_form_values'); ?>",
        data: {
          id: id[11]
        },
        dataType: 'json',
        success: function(res) {
          var str = res.data
          $('#inputKode').val(str['kode']);
          $('#input_nama').val(str['nama']);
          $('#input_kodeapp').val(str['kodeApp']);
          $("#input_mst_produk").select2("data", {
              id: str['mstProduk'],
              text: str['namamstProduk']
          });
          $("#input_mst_icd9").select2("data", {
              id: str['mstICD9'],
              text: str['namamstICD9']
          });
          $("#input_jenis_tindakan_rs").select2("data", {
              id: str['jenisTindakanRS'],
              text: str['namajenisTindakanRS']
          });
          $("#input_ref_regio_berulang").select2("data", {
              id: str['refRegioBerulang'],
              text: str['namarefRegioBerulang']
          });
          $('#input_nama_diag_lama').val(str['namaDiagLama']);

          if (str['isAktif'] == 1) {
            $('#inputIsAktif').prop('checked', true);
            $('#inputIsAktif').val(1);
          } else {
            $('#inputIsAktif').val(0);
            $('#inputIsAktif').prop('checked', false);
          }

          if (str['isAmbilDiagLamaUtama'] == 1) {
            $('#input_is_ambil_diag_lama_utama').prop('checked', true);
            $('#input_is_ambil_diag_lama_utama').val(1);
          } else {
            $('#input_is_ambil_diag_lama_utama').val(0);
            $('#input_is_ambil_diag_lama_utama').prop('checked', false);
          }

          if (str['isAmbilDiagLamaLain'] == 1) {
            $('#input_is_ambil_diag_lama_lain').prop('checked', true);
            $('#input_is_ambil_diag_lama_lain').val(1);
          } else {
            $('#input_is_ambil_diag_lama_lain').val(0);
            $('#input_is_ambil_diag_lama_lain').prop('checked', false);
          }

          disableForm(id_form);
          $("#btn-submit").prop('disabled', true);
          $("#btn-reset").prop('disabled', true);
          $("#btn-batal").prop('disabled', true);
        }
      });
    });
  })
</script>

<!-- additional functions -->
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
    inputselect.forEach((v) => {
      $('#' + v).select2('enable', false);
    })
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
    inputselect.forEach((v) => {
      $('#' + v).select2('enable', true);
    })
  }

  function clearForm(id) {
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

    inputselect.forEach((v) => {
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