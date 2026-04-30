<div class="row-fluid">
  <ul id="tabs" class="nav nav-tabs" data-tabs="tabs">
    <li class="active"><a href="#rkkb" data-toggle="tab">Jenis Rencana Tindakan</a></li>
    <li><a href="#strt" data-toggle="tab">Jadwal Rencana Tindakan By Kuota Tindakan</a></li>
    <li><a href="#qwer" data-toggle="tab">Jadwal Rencana Tindakan By Kuota Per Hari</a></li>
    <li><a href="#mamt" data-toggle="tab">Jadwal Rencana Tindakan By Kuota Alat</a></li>
  </ul>
</div>

<div id="my-tab-content" class="tab-content">
  <div class="tab-pane active" id="rkkb">

    <form class="well form-horizontal" id="formrkkb" enctype="multipart/form-data">
      <div class="row-fluid">
        <div class="span8">
          <div class="btn-group">
            <button class="btn btn-primary" type="button" id="rkkb_btntambah"><i class="icon-plus"></i> Tambah</button>
            <button class="btn btn-warning" type="button" id="rkkb_btnubah"><i class="icon-edit"></i> Ubah</button>
            <button class="btn btn-danger" type="button" id="rkkb_btnhapus"><i class="icon-trash"></i> Hapus</button>
          </div>
        </div>
        <div class="span4"><span class="blinker right">JENIS RENCANA TINDAKAN</span></div>
        <div class="span6">
          <div class="control-group">
            <label class="control-label" for="rkkb_kode">Kode</label>
            <div class="controls">
              <input type="hidden" id="rkkb_aksi" name="rkkb_aksi" disabled>
              <input type="hidden" id="rkkb_kode" name="rkkb_kode" disabled>
              <input type="text" id="rkkb_kode_v" name="rkkb_kode_v" placeholder="">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="rkkb_nama">Nama</label>
            <div class="controls">
              <input type="text" id="rkkb_nama" name="rkkb_nama">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="rkkb_instalasi">Instalasi</label>
            <div class="controls">
              <input id="rkkb_instalasi" name="rkkb_instalasi" style="width: 217px !important">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="rkkb_kuota">Kuota</label>
            <div class="controls">
              <input type="number" id="rkkb_kuota" name="rkkb_kuota">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="rkkb_grup">Grup</label>
            <div class="controls">
              <input type="number" id="rkkb_grup" name="rkkb_grup">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="rkkb_kat_kode_kunj_ulang">Kategori</label>
            <div class="controls">
              <select name="rkkb_kat_kode_kunj_ulang" id="rkkb_kat_kode_kunj_ulang">
                <option value="">...</option>
                <option value="1">WO Operasi</option>
                <option value="2">WO Cathlab</option>
                <option value="3">WO Penunjang</option>
                <option value="4">Tindakan/Kontrol</option>
                <option value="5">Pelayanan Khusus</option>
              </select>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="rkkb_jenis_tind_rs">Jenis Tindakan RS</label>
            <div class="controls">
              <input id="rkkb_jenis_tind_rs" name="rkkb_jenis_tind_rs" style="width: 217px">
              <input type="hidden" id="rkkb_jenis_tind_rs_is_new" name="rkkb_jenis_tind_rs_is_new" value="0">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="rkkb_aktif">Aktif?</label>
            <div class="controls">
              <input type="checkbox" id="rkkb_aktif" name="rkkb_aktif" onChange="setCheckValue(this)">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="rkkb_default">Default?</label>
            <div class="controls">
              <input type="checkbox" id="rkkb_default" name="rkkb_default" onChange="setCheckValue(this)">
            </div>
          </div>
        </div>
        <div class="span5">
          <div class="control-group">
            <label class="control-label" for="rkkb_kd_tind_lain">Kode Tindakan Lain</label>
            <div class="controls">
              <input type="text" id="rkkb_kd_tind_lain" name="rkkb_kd_tind_lain" style="width: 217px">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="rkkb_ref_jenis_detail_instruksi">Jenis Detail Instruksi</label>
            <div class="controls">
              <input type="text" id="rkkb_ref_jenis_detail_instruksi" name="rkkb_ref_jenis_detail_instruksi" style="width: 217px">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="rkkb_ref_formasi_tindakan">Formasi Tindakan</label>
            <div class="controls">
              <input type="text" id="rkkb_ref_formasi_tindakan" name="rkkb_ref_formasi_tindakan" style="width: 217px">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="rkkb_pesan">Isi Pesan</label>
            <div class="controls">
              <textarea type="text" id="rkkb_pesan" name="rkkb_pesan"></textarea>
            </div>
          </div>
          <div class="centang-centang">
            <div class="control-group">
              <label class="control-label" for="rkkb_tracer">isTracer?</label>
              <div class="controls">
                <input type="checkbox" id="rkkb_tracer" name="rkkb_tracer" onChange="setCheckValue(this)">
              </div>
            </div>
            <div class="control-group">
              <label class="control-label" for="rkkb_is_kunj_berulang">is Input Kunj Berulang?</label>
              <div class="controls">
                <input type="checkbox" id="rkkb_is_kunj_berulang" name="rkkb_is_kunj_berulang" onChange="setCheckValue(this)">
              </div>
            </div>
            <div class="control-group">
              <label class="control-label" for="rkkb_is_ren_tind">is Rencana Tindakan?</label>
              <div class="controls">
                <input type="checkbox" id="rkkb_is_ren_tind" name="rkkb_is_ren_tind" onChange="setCheckValue(this)">
              </div>
            </div>
            <div class="control-group">
              <label class="control-label" for="rkkb_is_akses_tertentu">is Akses Tertentu?</label>
              <div class="controls">
                <input type="checkbox" id="rkkb_is_akses_tertentu" name="rkkb_is_akses_tertentu" onChange="setCheckValue(this)">
              </div>
            </div>
            <div class="control-group">
              <label class="control-label" for="rkkb_is_jenis_regio">is Jenis Regio?</label>
              <div class="controls">
                <input type="checkbox" id="rkkb_is_jenis_regio" name="rkkb_is_jenis_regio" onChange="setCheckValue(this)">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row-fluid">
        <div class="offset5">
          <button type="button" class="btn btn-success" id="rkkb_btnsubmit" disabled>Simpan</button>
          <button type="button" class="btn" id="rkkb_btnreset" disabled>Reset</button>
          <button type="button" class="btn btn-danger" id="rkkb_btnbatal" disabled>Batal</button>
        </div>
      </div>
    </form>

    <div class="bs-docs-example">
      <table id="rkkb_table" class="table table-bordered display" style="cursor: pointer;" cellspacing="0" width="100%">
        <thead>
          <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>Instalasi</th>
            <th>Kuota</th>
            <th>Grup</th>
            <th>Kategori</th>
            <th>Jenis Tindakan RS</th>
            <th>Kode Tindakan Lain</th>
            <th>Jenis Detail Instruksi</th>
            <th>Formasi Tindakan</th>
            <th>Isi Pesan</th>
            <th>Aktif?</th>
            <!-- <th>Default?</th> -->
            <!-- <th>isTracer?</th> -->
            <!-- <th>is Input Kunj Berulang?</th> -->
            <!-- <th>is Rencana Tindakan?</th> -->
            <!-- <th>is Akses Tertentu?</th> -->
            <!-- <th>is Jenis Regio?</th> -->
          </tr>
        </thead>
        <tbody>
        </tbody>

        <tfoot>
          <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>Instalasi</th>
            <th>Kuota</th>
            <th>Grup</th>
            <th>Kategori</th>
            <th>Jenis Tindakan RS</th>
            <th>Kode Tindakan Lain</th>
            <th>Jenis Detail Instruksi</th>
            <th>Formasi Tindakan</th>
            <th>Isi Pesan</th>
            <th>Aktif?</th>
            <!-- <th>Default?</th> -->
            <!-- <th>isTracer?</th> -->
            <!-- <th>is Input Kunj Berulang?</th> -->
            <!-- <th>is Rencana Tindakan?</th> -->
            <!-- <th>is Akses Tertentu?</th> -->
            <!-- <th>is Jenis Regio?</th> -->
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- init -->
    <script type="text/javascript">
      var formrkkb = "formrkkb";
      var inputselect = ['rkkb_instalasi', 'rkkb_jenis_tind_rs', 'rkkb_kd_tind_lain', 'rkkb_ref_jenis_detail_instruksi', 'rkkb_ref_formasi_tindakan'];
      var rkkb_table;
      var lastResults = [];

      $(document).ready(function() {

        $("#rkkb_instalasi").select2({
          placeholder: "Ketik Nama Instalasi",
          allowClear: true,
          ajax: {
            url: "<?php echo site_url('master/jadwal_rencana_tindakan/get_list_mst_instalasi') ?>",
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

        // https://stackoverflow.com/questions/16606092/select2-with-createsearchchoice-uses-newly-created-choice-for-keyboard-entry-eve
        $("#rkkb_jenis_tind_rs").select2({
          placeholder: "Ketik Nama Tindakan",
          multiple: true,
          ajax: {
            url: "<?php echo site_url('master/jadwal_rencana_tindakan/get_list_ref_jenis_tind_rs_terjadwal') ?>",
            dataType: 'json',
            type: 'POST',
            data: function(term) {
              return {
                q: term,
              };
            },
            results: function(res) {
              lastResults = res.data;
              return {
                results: res.data
              };
            }
          },
          createSearchChoice: function(term, data) {
            $('#rkkb_jenis_tind_rs_is_new').val('1');
            if (lastResults.some(function(r) {
                return r.text == term
              })) {
              return {
                id: term,
                text: term
              };
            } else {
              return {
                id: term,
                text: term + " (new)"
              };
            }
          },
        });

        $("#rkkb_kd_tind_lain").select2({
          placeholder: "Ketik Nama Tindakan",
          allowClear: true,
          ajax: {
            url: "<?php echo site_url('master/jadwal_rencana_tindakan/get_list_ref_jenis_tind_rs_terjadwal') ?>",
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

        $("#rkkb_ref_jenis_detail_instruksi").select2({
          placeholder: "Ketik Nama Instruksi",
          allowClear: true,
          ajax: {
            url: "<?php echo site_url('master/jadwal_rencana_tindakan/get_list_ref_jenis_detail_instruksi') ?>",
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

        $("#rkkb_ref_formasi_tindakan").select2({
          placeholder: "Ketik Nama Formasi",
          multiple: true,
          ajax: {
            url: "<?php echo site_url('master/jadwal_rencana_tindakan/get_list_ref_formasi_tindakan') ?>",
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

        rkkb_table = $('#rkkb_table').DataTable({
          "processing": true,
          "ajax": {
            "url": "<?php echo site_url('master/jadwal_rencana_tindakan/ajax_list') ?>",
            "type": "POST"
          },
        });
        disableForm(formrkkb, inputselect);
      })
    </script>

    <!-- proses save -->
    <script type="text/javascript">
      $(document).on("click", "button#rkkb_btnsubmit", function() {

        $(".icon-exclamation-sign").closest('i').remove();

        $("#rkkb_btnsubmit").prop('disabled', true);
        $("#rkkb_btnreset").prop('disabled', true);
        $("#rkkb_btnbatal").prop('disabled', true);
        $.ajax({
          url: "<?= site_url('master/jadwal_rencana_tindakan/save') ?>",
          type: "post",
          data: new FormData(document.getElementById(formrkkb)),
          processData: false,
          contentType: false,
          cache: false,
          dataType: "json",
          success: function(result) {
            toastr.success(result.message)
            clearForm(formrkkb, inputselect);
            disableForm(formrkkb, inputselect);
            rkkb_table.ajax.reload(null, false);
          },
          error: function(result, textStatus, errorThrown) {
            if (result.status == 500) {
              toastr["error"]("Tidak dapat mengirim pesan, coba lagi beberapa saat");
            } else if (typeof result.responseJSON?.error == "undefined" || result.responseJSON?.error == null) {
              toastr["error"]("Tidak dapat mengirim pesan, coba lagi beberapa saat")
            } else {
              if (typeof(result.responseJSON.error) === 'object') {
                // if (Array.isArray(result.responseJSON.error)) {
                $.each(result.responseJSON.error, function(key, value) {
                  $("#" + formrkkb + " [name='" + key + "']").after('<i class="icon-exclamation-sign"></i>');
                  $("#" + formrkkb + " [name='" + key + "[]']").after('<i class="icon-exclamation-sign"></i>');
                });
                toastr["error"]("Mohon lengkapi data");
              } else {
                toastr["error"](result.responseJSON.error);
              }
            }
            $("#rkkb_btnsubmit").prop('disabled', false);
            $("#rkkb_btnreset").prop('disabled', false);
            $("#rkkb_btnbatal").prop('disabled', false);
          }
        });
      })
    </script>

    <!-- btn handle -->
    <script type="text/javascript">
      $(document).ready(function() {
        $(document).on("click", "button#rkkb_btntambah", function() {
          // remove disabled properties
          clearForm(formrkkb, inputselect);
          enableForm(formrkkb, inputselect);
          $("#rkkb_btnsubmit").prop('disabled', false);
          $("#rkkb_btnreset").prop('disabled', false);
          $("#rkkb_btnbatal").prop('disabled', false);
          $('#rkkb_kode_v').prop('disabled', true);

          $('#rkkb_aktif').prop('checked', true);
          $('#rkkb_aktif').val(1);

          // set aksi
          $('#rkkb_aksi').val('create');
        });

        $(document).on("click", "button#rkkb_btnubah", function() {
          if ($('#rkkb_kode_v').val() == '') {
            alert('Pilih dahulu data yang akan diubah');
          } else {
            enableForm(formrkkb, inputselect);
            $("#rkkb_btnsubmit").prop('disabled', false);
            $("#rkkb_btnreset").prop('disabled', false);
            $("#rkkb_btnbatal").prop('disabled', false);
            $('#rkkb_kode_v').prop('disabled', true);

            // set aksi
            $('#rkkb_aksi').val('update');
          }
        });

        $(document).on("click", "button#rkkb_btnhapus", function() {
          if ($('#rkkb_kode').val() == '') {
            alert('Pilih dahulu data yang akan dihapus');
          } else {
            var kode = $("#rkkb_kode").val();
            rkkb_confirm = confirm('anda yakin ingin menghapus data ini?');
            if (rkkb_confirm == true) {
              $.ajax({
                type: 'post',
                data: {
                  id: kode
                },
                url: "<?php echo site_url('master/jadwal_rencana_tindakan/del'); ?>",
                success: function(result) {
                  toastr.success(result.message)
                  clearForm(formrkkb, inputselect);
                  disableForm(formrkkb, inputselect);
                  rkkb_table.ajax.reload(null, false);
                }
              });
            }
          }
        });

        $(document).on("click", "button#rkkb_btnreset", function() {
          clearForm(formrkkb, inputselect);
        });

        $(document).on("click", "button#rkkb_btnbatal", function() {
          clearForm(formrkkb, inputselect);
          disableForm(formrkkb, inputselect);
          $("#rkkb_btnsubmit").prop('disabled', true);
          $("#rkkb_btnreset").prop('disabled', true);
          $("#rkkb_btnbatal").prop('disabled', true);

          // reset aksi
          $('#rkkb_aksi').val('');
        });
      });
    </script>

    <!-- column handle -->
    <script type="text/javascript">
      $(document).ready(function() {
        $('#rkkb_table tbody').on('click', 'tr', function() {
          var id = rkkb_table.row(this).data();
          $.ajax({
            type: "post",
            url: "<?php echo site_url('master/jadwal_rencana_tindakan/get_form_values'); ?>",
            data: {
              id: id[12]
            },
            dataType: 'json',
            success: function(res) {
              var str = res.data
              $('#rkkb_kode').val(str['rkkb_kode']);
              $('#rkkb_kode_v').val(str['rkkb_kode']);
              $('#rkkb_nama').val(str['rkkb_nama']);
              $("#rkkb_instalasi").select2("data", {
                id: str['rkkb_instalasi'],
                text: str['rkkb_instalasi_teks']
              });
              $('#rkkb_kuota').val(str['rkkb_kuota']);
              $('#rkkb_grup').val(str['rkkb_grup']);
              $('#rkkb_kat_kode_kunj_ulang').val(str['rkkb_kat_kode_kunj_ulang']);
              $('#rkkb_jenis_tind_rs').select2('data', str['rkkb_jenis_tind_rs']);
              $("#rkkb_kd_tind_lain").select2("data", {
                id: str['rkkb_kd_tind_lain'],
                text: str['rkkb_kd_tind_lain_teks']
              });
              $("#rkkb_ref_jenis_detail_instruksi").select2("data", {
                id: str['rkkb_ref_jenis_detail_instruksi'],
                text: str['rkkb_ref_jenis_detail_instruksi_teks']
              });
              $('#rkkb_ref_formasi_tindakan').select2('data', str['rkkb_ref_formasi_tindakan']);
              $('#rkkb_pesan').val(str['rkkb_pesan']);

              if (str['rkkb_aktif'] == 1) {
                $('#rkkb_aktif').prop('checked', true);
                $('#rkkb_aktif').val(1);
              } else {
                $('#rkkb_aktif').prop('checked', false);
                $('#rkkb_aktif').val(0);
              }

              if (str['rkkb_default'] == 1) {
                $('#rkkb_default').prop('checked', true);
                $('#rkkb_default').val(1);
              } else {
                $('#rkkb_default').prop('checked', false);
                $('#rkkb_default').val(0);
              }

              if (str['rkkb_tracer'] == 1) {
                $('#rkkb_tracer').prop('checked', true);
                $('#rkkb_tracer').val(1);
              } else {
                $('#rkkb_tracer').prop('checked', false);
                $('#rkkb_tracer').val(0);
              }

              if (str['rkkb_is_kunj_berulang'] == 1) {
                $('#rkkb_is_kunj_berulang').prop('checked', true);
                $('#rkkb_is_kunj_berulang').val(1);
              } else {
                $('#rkkb_is_kunj_berulang').prop('checked', false);
                $('#rkkb_is_kunj_berulang').val(0);
              }

              if (str['rkkb_is_ren_tind'] == 1) {
                $('#rkkb_is_ren_tind').prop('checked', true);
                $('#rkkb_is_ren_tind').val(1);
              } else {
                $('#rkkb_is_ren_tind').prop('checked', false);
                $('#rkkb_is_ren_tind').val(0);
              }

              if (str['rkkb_is_akses_tertentu'] == 1) {
                $('#rkkb_is_akses_tertentu').prop('checked', true);
                $('#rkkb_is_akses_tertentu').val(1);
              } else {
                $('#rkkb_is_akses_tertentu').prop('checked', false);
                $('#rkkb_is_akses_tertentu').val(0);
              }

              if (str['rkkb_is_jenis_regio'] == 1) {
                $('#rkkb_is_jenis_regio').prop('checked', true);
                $('#rkkb_is_jenis_regio').val(1);
              } else {
                $('#rkkb_is_jenis_regio').prop('checked', false);
                $('#rkkb_is_jenis_regio').val(0);
              }

              // clearForm('formProduk');
              disableForm(formrkkb, inputselect);
              $("#rkkb_btnsubmit").prop('disabled', true);
              $("#rkkb_btnreset").prop('disabled', true);
              $("#rkkb_btnbatal").prop('disabled', true);
            }
          });
        });
      })
    </script>
  </div>

  <div class="tab-pane" id="strt">

    <form class="well form-horizontal" id="formstrt" enctype="multipart/form-data">
      <div class="row-fluid">
        <div class="span8">
          <div class="btn-group">
            <button class="btn btn-primary" type="button" id="strt_btntambah"><i class="icon-plus"></i> Tambah</button>
            <button class="btn btn-warning" type="button" id="strt_btnubah"><i class="icon-edit"></i> Ubah</button>
            <button class="btn btn-danger" type="button" id="strt_btnhapus"><i class="icon-trash"></i> Hapus</button>
          </div>
        </div>
        <div class="span4"><span class="blinker right">JADWAL RENCANA TINDAKAN BY KUOTA TINDAKAN</span></div>
        <div class="span5">
          <div class="control-group">
            <label class="control-label" for="strt_kode">Kode</label>
            <div class="controls">
              <input type="hidden" id="strt_aksi" name="strt_aksi" disabled>
              <input type="hidden" id="strt_kode" name="strt_kode" placeholder="">
              <input type="text" id="strt_kode_v" name="strt_kode_v" placeholder="">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_nama">Nama</label>
            <div class="controls">
              <input type="text" id="strt_nama" name="strt_nama">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_instalasi">Instalasi</label>
            <div class="controls">
              <input id="strt_instalasi" name="strt_instalasi" style="width: 217px !important">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_produk">Produk</label>
            <div class="controls">
              <input id="strt_produk" name="strt_produk" style="width: 217px !important">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_min_hari_pemesanan">Min Hari Pemesanan</label>
            <div class="controls">
              <input type="number" id="strt_min_hari_pemesanan" name="strt_min_hari_pemesanan">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_hari_ke_default">Hari Ke Default</label>
            <div class="controls">
              <input type="number" id="strt_hari_ke_default" name="strt_hari_ke_default">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_hari_kirim_notifikasi">Hari Kirim Notifikasi</label>
            <div class="controls">
              <input type="number" id="strt_hari_kirim_notifikasi" name="strt_hari_kirim_notifikasi">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_default_jumlah_tindakan">Default Jumlah Tindakan</label>
            <div class="controls">
              <input type="number" id="strt_default_jumlah_tindakan" name="strt_default_jumlah_tindakan">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_kuota">Kuota</label>
            <div class="controls">
              <input type="number" id="strt_kuota" name="strt_kuota">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_buffer">Buffer</label>
            <div class="controls">
              <input type="number" id="strt_buffer" name="strt_buffer">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_aktif">Aktif?</label>
            <div class="controls">
              <input type="checkbox" id="strt_aktif" name="strt_aktif" onChange="setCheckValue(this)">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_is_semua_tind_unit">is Semua Tind Unit?</label>
            <div class="controls">
              <input type="checkbox" id="strt_is_semua_tind_unit" name="strt_is_semua_tind_unit" onChange="setCheckValue(this)">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_is_allow_cito">is Allow Cito?</label>
            <div class="controls">
              <input type="checkbox" id="strt_is_allow_cito" name="strt_is_allow_cito" onChange="setCheckValue(this)">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_is_menggunakan_alat">is Menggunakan Alat?</label>
            <div class="controls">
              <input type="checkbox" id="strt_is_menggunakan_alat" name="strt_is_menggunakan_alat" onChange="setCheckValue(this)">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_is_kontrol_dokter">is Kontrol Dokter?</label>
            <div class="controls">
              <input type="checkbox" id="strt_is_kontrol_dokter" name="strt_is_kontrol_dokter" onChange="setCheckValue(this)">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_is_kirim_notifikasi">is Kirim Notifikasi?</label>
            <div class="controls">
              <input type="checkbox" id="strt_is_kirim_notifikasi" name="strt_is_kirim_notifikasi" onChange="setCheckValue(this)">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_is_ada_jadwal">is Ada Jadwal?</label>
            <div class="controls">
              <input type="checkbox" id="strt_is_ada_jadwal" name="strt_is_ada_jadwal" onChange="setCheckValue(this)">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_is_masa_transisi">is Masa Transisi?</label>
            <div class="controls">
              <input type="checkbox" id="strt_is_masa_transisi" name="strt_is_masa_transisi" onChange="setCheckValue(this)">
            </div>
          </div>
        </div>
        <div class="span6">
          <div class="control-group">
            <label class="control-label" for="strt_tglawal">Tanggal Awal</label>
            <div class="controls">
              <input type="date" id="strt_tglawal" name="strt_tglawal">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_akhir">Tanggal Akhir</label>
            <div class="controls">
              <input type="date" id="strt_akhir" name="strt_akhir">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_mins_kd_kontrol">Instalasi Kode Kontrol</label>
            <div class="controls">
              <input id="strt_mins_kd_kontrol" name="strt_mins_kd_kontrol" style="width: 217px !important">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_min_semi_cito">Min Semi Cito</label>
            <div class="controls">
              <input type="text" id="strt_min_semi_cito" name="strt_min_semi_cito">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_min_reguler">Min Reguler</label>
            <div class="controls">
              <input type="text" id="strt_min_reguler" name="strt_min_reguler">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_ref_prog_ungg_rs">Program Unggulan RS</label>
            <div class="controls">
              <input id="strt_ref_prog_ungg_rs" name="strt_ref_prog_ungg_rs" style="width: 217px !important">
              <input id="strt_ref_prog_ungg_rs_is_new" name="strt_ref_prog_ungg_rs_is_new" type="hidden" value="0">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_ref_jns_tind_rs_jdw">Jenis Tindakan RS Terjadwal</label>
            <div class="controls">
              <div class="input">
                <input id="strt_ref_jns_tind_rs_jdw" name="strt_ref_jns_tind_rs_jdw" style="width: 217px !important">
              </div>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_grup_tindakan">Grup Tindakan</label>
            <div class="controls">
              <input type="text" id="strt_grup_tindakan" name="strt_grup_tindakan" maxlength="5">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_seq_tindakan">Seq Tindakan</label>
            <div class="controls">
              <input type="number" id="strt_seq_tindakan" name="strt_seq_tindakan">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_interval">Interval</label>
            <div class="controls">
              <input type="number" id="strt_interval" name="strt_interval">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strs_jenis_penjadwalan">Jenis Penjadwalan</label>
            <div class="controls">
              <select name="strs_jenis_penjadwalan" id="strs_jenis_penjadwalan">
                <option value="">...</option>
                <option value="1">Tindakan</option>
                <option value="2">Operasi</option>
                <option value="3">Kontrol</option>
              </select>
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_status_dokter">Status Dokter</label>
            <div class="controls">
              <select name="strt_status_dokter" id="strt_status_dokter">
                <option value="">...</option>
                <option value="1">Tidak Melihat Dokter</option>
                <option value="2">Melihat Dokter Tanpa Jadwal</option>
                <option value="3">Melihat Jadwal Dokter</option>
              </select>
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_jenis_antrian">Jenis Antrian</label>
            <div class="controls">
              <select name="strt_jenis_antrian" id="strt_jenis_antrian">
                <option value="">...</option>
                <option value="1">Antrian Urut</option>
                <option value="2">Antrian Dengan Tiket</option>
              </select>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_mins_kd_default">Instalasi Kode Kontrol</label>
            <div class="controls">
              <input id="strt_mins_kd_default" name="strt_mins_kd_default" style="width: 217px !important">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_no_urut_awal">No Urut Awal</label>
            <div class="controls">
              <input type="number" id="strt_no_urut_awal" name="strt_no_urut_awal">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="strt_jml_tind_perjam">Jumlah Tindakan Per Jam</label>
            <div class="controls">
              <input type="number" id="strt_jml_tind_perjam" name="strt_jml_tind_perjam">
            </div>
          </div>
        </div>
      </div>
      <div class="row-fluid">
        <div class="offset5">
          <button type="button" class="btn btn-success" id="strt_btnsubmit" disabled>Simpan</button>
          <button type="button" class="btn" id="strt_btnreset" disabled>Reset</button>
          <button type="button" class="btn btn-danger" id="strt_btnbatal" disabled>Batal</button>
        </div>
      </div>
    </form>

    <div class="bs-docs-example">
      <table id="strt_table" class="table table-bordered display" style="cursor: pointer;" cellspacing="0" width="100%">
        <thead>
          <tr>
            <th>Kode</th>
            <th>Nama Tindakan</th>
            <th>Instalasi</th>
            <th>Tanggal Awal</th>
            <th>Tanggal Akhir</th>
            <th>Default Jumlah Tindakan</th>
            <th>Jenis Penjadwalan</th>
            <th>Status Dokter</th>
            <th>Aktif?</th>
          </tr>
        </thead>
        <tbody>
        </tbody>

        <tfoot>
          <tr>
            <th>Kode</th>
            <th>Nama Tindakan</th>
            <th>Instalasi</th>
            <th>Tanggal Awal</th>
            <th>Tanggal Akhir</th>
            <th>Default Jumlah Tindakan</th>
            <th>Jenis Penjadwalan</th>
            <th>Status Dokter</th>
            <th>Aktif?</th>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- init -->
    <script type="text/javascript">
      var formstrt = "formstrt";
      var strtinputselect = ["strt_instalasi", "strt_produk", "strt_mins_kd_kontrol", "strt_ref_prog_ungg_rs", "strt_ref_jns_tind_rs_jdw", "strt_mins_kd_default"];
      var strt_table;

      $(document).ready(function() {
        $("#strt_produk").select2({
          placeholder: "Ketik Nama Produk",
          minimumInputLength: 3,
          allowClear: true,
          ajax: {
            url: "<?php echo site_url('master/set_tindakan_rs_terjadwal/get_list_mst_produk') ?>",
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

        $("#strt_mins_kd_kontrol").select2({
          placeholder: "Ketik Nama Instalasi",
          allowClear: true,
          ajax: {
            url: "<?php echo site_url('master/set_tindakan_rs_terjadwal/get_list_mst_instalasi') ?>",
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

        $("#strt_mins_kd_default").select2({
          placeholder: "Ketik Nama Instalasi",
          allowClear: true,
          ajax: {
            url: "<?php echo site_url('master/set_tindakan_rs_terjadwal/get_list_mst_instalasi') ?>",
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

        $("#strt_ref_prog_ungg_rs").select2({
          placeholder: "Ketik Nama Program",
          allowClear: true,
          ajax: {
            url: "<?php echo site_url('master/set_tindakan_rs_terjadwal/get_list_ref_program_unggulan_rs') ?>",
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
          createSearchChoice: function(term, data) {
            $('#strt_ref_prog_ungg_rs_is_new').val('1');
            return {
              id: term,
              text: term + " (new)",
            };
          },
        });

        $("#strt_ref_jns_tind_rs_jdw").select2({
          placeholder: "Ketik Nama Tindakan",
          allowClear: true,
          ajax: {
            url: "<?php echo site_url('master/set_tindakan_rs_terjadwal/get_list_ref_jenis_tind_rs_terjadwal') ?>",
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

        $("#strt_instalasi").select2({
          placeholder: "Ketik Nama Instalasi",
          multiple: true,
          ajax: {
            url: "<?php echo site_url('master/set_tindakan_rs_terjadwal/get_list_mst_instalasi') ?>",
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

        strt_table = $('#strt_table').DataTable({
          "processing": true,
          "ajax": {
            "url": "<?php echo site_url('master/set_tindakan_rs_terjadwal/ajax_list') ?>",
            "type": "POST"
          },
        });
        disableForm(formstrt, strtinputselect);
      })
    </script>

    <!-- proses save -->
    <script type="text/javascript">
      $(document).on("click", "button#strt_btnsubmit", function() {

        $(".icon-exclamation-sign").closest('i').remove();

        $("#strt_btnsubmit").prop('disabled', true);
        $("#strt_btnreset").prop('disabled', true);
        $("#strt_btnbatal").prop('disabled', true);
        $.ajax({
          url: "<?= site_url('master/set_tindakan_rs_terjadwal/save') ?>",
          type: "post",
          data: new FormData(document.getElementById(formstrt)),
          processData: false,
          contentType: false,
          cache: false,
          dataType: "json",
          success: function(result) {
            toastr.success(result.message)
            clearForm(formstrt, strtinputselect);
            disableForm(formstrt, strtinputselect);
            strt_table.ajax.reload(null, false);
          },
          error: function(result, textStatus, errorThrown) {
            if (result.status == 500) {
              toastr["error"]("Tidak dapat mengirim pesan, coba lagi beberapa saat");
            } else if (typeof result.responseJSON?.error == "undefined" || result.responseJSON?.error == null) {
              toastr["error"]("Tidak dapat mengirim pesan, coba lagi beberapa saat")
            } else {
              if (typeof(result.responseJSON?.error) === 'object') {
                // if (Array.isArray(result.responseJSON.error)) {
                $.each(result.responseJSON?.error, function(key, value) {
                  $("#" + formstrt + " [name='" + key + "']").after('<i class="icon-exclamation-sign"></i>');
                  $("#" + formstrt + " [name='" + key + "[]']").after('<i class="icon-exclamation-sign"></i>');
                });
                toastr["error"]("Mohon lengkapi data");
              } else {
                toastr["error"](result.responseJSON.error);
              }
            }
            $("#strt_btnsubmit").prop('disabled', false);
            $("#strt_btnreset").prop('disabled', false);
            $("#strt_btnbatal").prop('disabled', false);
          }
        });
      })
    </script>

    <!-- btn handle -->
    <script type="text/javascript">
      $(document).ready(function() {
        $(document).on("click", "button#strt_btntambah", function() {
          // remove disabled properties
          clearForm(formstrt, strtinputselect);
          enableForm(formstrt, strtinputselect);
          $("#strt_btnsubmit").prop('disabled', false);
          $("#strt_btnreset").prop('disabled', false);
          $("#strt_btnbatal").prop('disabled', false);
          $("#strt_kode_v").prop('disabled', true);
          $('#strt_aktif').prop('checked', true);
          $('#strt_aktif').val(1);
          // set aksi
          $('#strt_aksi').val('create');
        });

        $(document).on("click", "button#strt_btnubah", function() {
          if ($('#strt_kode').val() == '') {
            alert('Pilih dahulu data yang akan diubah');
          } else {
            enableForm(formstrt, strtinputselect);
            $("#strt_btnsubmit").prop('disabled', false);
            $("#strt_btnreset").prop('disabled', false);
            $("#strt_btnbatal").prop('disabled', false);
            $('#strt_kode_v').prop('disabled', true);

            // $("#strt_kode").prop('disabled', true);
            // set aksi
            $('#strt_aksi').val('update');
          }
        });

        $(document).on("click", "button#strt_btnhapus", function() {
          if ($('#strt_kode').val() == '') {
            alert('Pilih dahulu data yang akan dihapus');
          } else {
            var kode = $("#strt_kode").val();
            strt_confirm = confirm('anda yakin ingin menghapus data ini?');
            if (strt_confirm == true) {
              $.ajax({
                type: 'post',
                data: {
                  id: kode
                },
                url: "<?php echo site_url('master/set_tindakan_rs_terjadwal/del'); ?>",
                success: function(result) {
                  toastr.success(result.message)
                  clearForm(formstrt, strtinputselect);
                  disableForm(formstrt, strtinputselect);
                  strt_table.ajax.reload(null, false);
                }
              });
            }
          }
        });

        $(document).on("click", "button#strt_btnreset", function() {
          clearForm(formstrt, strtinputselect);
        });

        $(document).on("click", "button#strt_btnbatal", function() {
          clearForm(formstrt, strtinputselect);
          disableForm(formstrt, strtinputselect);
          $("#strt_btnsubmit").prop('disabled', true);
          $("#strt_btnreset").prop('disabled', true);
          $("#strt_btnbatal").prop('disabled', true);

          // reset aksi
          $('#strt_aksi').val('');
        });
      });
    </script>

    <!-- column handle -->
    <script type="text/javascript">
      $(document).ready(function() {
        $('#strt_table tbody').on('click', 'tr', function() {
          var id = strt_table.row(this).data();
          $.ajax({
            type: "post",
            url: "<?php echo site_url('master/set_tindakan_rs_terjadwal/get_form_values'); ?>",
            data: {
              id: id[9]
            },
            dataType: 'json',
            success: function(res) {
              var str = res.data
              $('#strt_kode').val(str['strt_kode']);
              $('#strt_kode_v').val(str['strt_kode']);
              $('#strt_nama').val(str['strt_nama']);
              $('#strt_instalasi').select2("data", str['strt_instalasi']);
              $('#strt_produk').select2("data", str['strt_produk']);
              $('#strt_min_hari_pemesanan').val(str['strt_min_hari_pemesanan']);
              $('#strt_hari_ke_default').val(str['strt_hari_ke_default']);
              $('#strt_hari_kirim_notifikasi').val(str['strt_hari_kirim_notifikasi']);
              $('#strt_default_jumlah_tindakan').val(str['strt_default_jumlah_tindakan']);
              $('#strt_kuota').val(str['strt_kuota']);
              $('#strt_buffer').val(str['strt_buffer']);
              $('#strt_tglawal').val(str['strt_tglawal']);
              $('#strt_akhir').val(str['strt_akhir']);
              $('#strt_mins_kd_kontrol').select2("data", str['strt_mins_kd_kontrol']);
              $('#strt_min_semi_cito').val(str['strt_min_semi_cito']);
              $('#strt_min_reguler').val(str['strt_min_reguler']);
              $('#strt_ref_prog_ungg_rs').select2("data", str['strt_ref_prog_ungg_rs']);
              $('#strt_ref_jns_tind_rs_jdw').select2("data", str['strt_ref_jns_tind_rs_jdw']);
              $('#strt_grup_tindakan').val(str['strt_grup_tindakan']);
              $('#strt_seq_tindakan').val(str['strt_seq_tindakan']);
              $('#strt_interval').val(str['strt_interval']);
              $('#strs_jenis_penjadwalan').val(str['strs_jenis_penjadwalan']);
              $('#strt_status_dokter').val(str['strt_status_dokter']);
              $('#strt_jenis_antrian').val(str['strt_jenis_antrian']);
              $('#strt_mins_kd_default').select2("data", str['strt_mins_kd_default']);
              $('#strt_no_urut_awal').val(str['strt_no_urut_awal']);
              $('#strt_jml_tind_perjam').val(str['strt_jml_tind_perjam']);

              if (str['strt_aktif'] == 1) {
                $('#strt_aktif').prop('checked', true);
                $('#strt_aktif').val(1);
              } else {
                $('#strt_aktif').prop('checked', false);
                $('#strt_aktif').val(0);
              }

              if (str['strt_is_semua_tind_unit'] == 1) {
                $('#strt_is_semua_tind_unit').prop('checked', true);
                $('#strt_is_semua_tind_unit').val(1);
              } else {
                $('#strt_is_semua_tind_unit').prop('checked', false);
                $('#strt_is_semua_tind_unit').val(0);
              }

              if (str['strt_is_allow_cito'] == 1) {
                $('#strt_is_allow_cito').prop('checked', true);
                $('#strt_is_allow_cito').val(1);
              } else {
                $('#strt_is_allow_cito').prop('checked', false);
                $('#strt_is_allow_cito').val(0);
              }

              if (str['strt_is_menggunakan_alat'] == 1) {
                $('#strt_is_menggunakan_alat').prop('checked', true);
                $('#strt_is_menggunakan_alat').val(1);
              } else {
                $('#strt_is_menggunakan_alat').prop('checked', false);
                $('#strt_is_menggunakan_alat').val(0);
              }

              if (str['strt_is_kontrol_dokter'] == 1) {
                $('#strt_is_kontrol_dokter').prop('checked', true);
                $('#strt_is_kontrol_dokter').val(1);
              } else {
                $('#strt_is_kontrol_dokter').prop('checked', false);
                $('#strt_is_kontrol_dokter').val(0);
              }

              if (str['strt_is_kirim_notifikasi'] == 1) {
                $('#strt_is_kirim_notifikasi').prop('checked', true);
                $('#strt_is_kirim_notifikasi').val(1);
              } else {
                $('#strt_is_kirim_notifikasi').prop('checked', false);
                $('#strt_is_kirim_notifikasi').val(0);
              }

              if (str['strt_is_ada_jadwal'] == 1) {
                $('#strt_is_ada_jadwal').prop('checked', true);
                $('#strt_is_ada_jadwal').val(1);
              } else {
                $('#strt_is_ada_jadwal').prop('checked', false);
                $('#strt_is_ada_jadwal').val(0);
              }

              if (str['strt_is_masa_transisi'] == 1) {
                $('#strt_is_masa_transisi').prop('checked', true);
                $('#strt_is_masa_transisi').val(1);
              } else {
                $('#strt_is_masa_transisi').prop('checked', false);
                $('#strt_is_masa_transisi').val(0);
              }

              // clearForm('formProduk');
              disableForm(formstrt, strtinputselect);
              $("#strt_btnsubmit").prop('disabled', true);
              $("#strt_btnreset").prop('disabled', true);
              $("#strt_btnbatal").prop('disabled', true);
            }
          });
        });
      })
    </script>
  </div>

  <div class="tab-pane" id="qwer">

    <form class="well form-horizontal" id="formqwer" enctype="multipart/form-data">
      <div class="row-fluid">
        <div class="span8">
          <div class="btn-group">
            <button class="btn btn-primary" type="button" id="qwer_btntambah"><i class="icon-plus"></i> Tambah</button>
            <button class="btn btn-warning" type="button" id="qwer_btnubah"><i class="icon-edit"></i> Ubah</button>
            <button class="btn btn-danger" type="button" id="qwer_btnhapus"><i class="icon-trash"></i> Hapus</button>
          </div>
        </div>
        <div class="span4"><span class="blinker right">Jadwal Rencana Tindakan By Kuota Per Hari</span></div>
        <div class="span5">
          <div class="control-group">
            <label class="control-label" for="qwer_kode">Kode</label>
            <div class="controls">
              <input type="hidden" id="qwer_aksi" name="qwer_aksi" disabled>
              <input type="hidden" id="qwer_kode" name="qwer_kode" placeholder="">
              <input type="text" id="qwer_kode_v" name="qwer_kode_v" placeholder="">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="qwer_tind_rs">Tindakan RS Terjadwal</label>
            <div class="controls">
              <input id="qwer_tind_rs" name="qwer_tind_rs" style="width: 217px">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="qwer_nama_hari">Nama Hari</label>
            <div class="controls">
              <input id="qwer_nama_hari" name="qwer_nama_hari" style="width: 217px">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="qwer_aktif">Aktif?</label>
            <div class="controls">
              <input type="checkbox" id="qwer_aktif" name="qwer_aktif" onChange="setCheckValue(this)">
            </div>
          </div>
        </div>
        <div class="span6">
          <div class="control-group">
            <label class="control-label" for="qwer_kuota">Kuota</label>
            <div class="controls">
              <input type="text" id="qwer_kuota" name="qwer_kuota">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="qwer_status_setting">Status Setting</label>
            <div class="controls">
              <select name="qwer_status_setting" id="qwer_status_setting">
                <option value="">...</option>
                <option value="1">Hanya berlaku hari tersebut</option>
                <option value="2">Perubahan/Penambahan hari atau kuota</option>
              </select>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="qwer_no_urut">No Urut Awal</label>
            <div class="controls">
              <input type="number" id="qwer_no_urut" name="qwer_no_urut">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="qwer_jum_tind_perjam">Jumlah Tind Per Jam</label>
            <div class="controls">
              <input type="number" id="qwer_jum_tind_perjam" name="qwer_jum_tind_perjam">
            </div>
          </div>
        </div>
      </div>
      <div class="row-fluid">
        <div class="offset5">
          <button type="button" class="btn btn-success" id="qwer_btnsubmit" disabled>Simpan</button>
          <button type="button" class="btn" id="qwer_btnreset" disabled>Reset</button>
          <button type="button" class="btn btn-danger" id="qwer_btnbatal" disabled>Batal</button>
        </div>
      </div>
    </form>

    <div class="bs-docs-example">
      <table id="qwer_table" class="table table-bordered display" style="cursor: pointer;" cellspacing="0" width="100%">
        <thead>
          <tr>
            <th>Kode</th>
            <th>Tindakan RS</th>
            <th>Hari</th>
            <th>Kuota</th>
            <th>Status Setting</th>
            <th>No Urut</th>
            <th>Jumlah Tind Per Jam</th>
            <th>Aktif?</th>
          </tr>
        </thead>
        <tbody>
        </tbody>

        <tfoot>
          <tr>
            <th>Kode</th>
            <th>Tindakan RS</th>
            <th>Hari</th>
            <th>Kuota</th>
            <th>Status Setting</th>
            <th>No Urut</th>
            <th>Jumlah Tind Per Jam</th>
            <th>Aktif?</th>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- init -->
    <script type="text/javascript">
      var formqwer = "formqwer";
      var qwerinputselect = ['qwer_tind_rs', 'qwer_nama_hari'];
      var qwer_table;

      $(document).ready(function() {
        $("#qwer_tind_rs").select2({
          placeholder: "Ketik Tindakan RS",
          ajax: {
            url: "<?php echo site_url('master/set_tind_rs_terjadwal_hari/get_list_set_tindakan_rs_terjadwal') ?>",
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

        $("#qwer_nama_hari").select2({
          placeholder: "Ketik Hari",
          ajax: {
            url: "<?php echo site_url('master/set_tind_rs_terjadwal_hari/get_list_reff_hari') ?>",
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

        qwer_table = $('#qwer_table').DataTable({
          "processing": true,
          "ajax": {
            "url": "<?php echo site_url('master/set_tind_rs_terjadwal_hari/ajax_list') ?>",
            "type": "POST"
          },
        });
        disableForm(formqwer, qwerinputselect);
      })
    </script>

    <!-- proses save -->
    <script type="text/javascript">
      $(document).on("click", "button#qwer_btnsubmit", function() {

        $(".icon-exclamation-sign").closest('i').remove();

        $("#qwer_btnsubmit").prop('disabled', true);
        $("#qwer_btnreset").prop('disabled', true);
        $("#qwer_btnbatal").prop('disabled', true);
        $.ajax({
          url: "<?= site_url('master/set_tind_rs_terjadwal_hari/save') ?>",
          type: "post",
          data: new FormData(document.getElementById(formqwer)),
          processData: false,
          contentType: false,
          cache: false,
          dataType: "json",
          success: function(result) {
            toastr.success(result.message)
            clearForm(formqwer, qwerinputselect);
            disableForm(formqwer, qwerinputselect);
            qwer_table.ajax.reload(null, false);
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
                  $("#" + formqwer + " [name='" + key + "']").after('<i class="icon-exclamation-sign"></i>');
                  $("#" + formqwer + " [name='" + key + "[]']").after('<i class="icon-exclamation-sign"></i>');
                });
                toastr["error"]("Mohon lengkapi data");
              } else {
                toastr["error"](result.responseJSON.error);
              }
            }
            $("#qwer_btnsubmit").prop('disabled', false);
            $("#qwer_btnreset").prop('disabled', false);
            $("#qwer_btnbatal").prop('disabled', false);
          }
        });
      })
    </script>

    <!-- btn handle -->
    <script type="text/javascript">
      $(document).ready(function() {
        $(document).on("click", "button#qwer_btntambah", function() {
          // remove disabled properties
          clearForm(formqwer, qwerinputselect);
          // $('#qwer_mdkep_kode').val(null).trigger('change');
          enableForm(formqwer, qwerinputselect);
          $("#qwer_btnsubmit").prop('disabled', false);
          $("#qwer_btnreset").prop('disabled', false);
          $("#qwer_btnbatal").prop('disabled', false);
          $('#qwer_kode_v').prop('disabled', true);

          $('#qwer_aktif').prop('checked', true);
          $('#qwer_aktif').val(1);
          // set aksi
          $('#qwer_aksi').val('create');
        });

        $(document).on("click", "button#qwer_btnubah", function() {
          if ($('#qwer_kode').val() == '') {
            alert('Pilih dahulu data yang akan diubah');
          } else {
            enableForm(formqwer, qwerinputselect);
            $("#qwer_btnsubmit").prop('disabled', false);
            $("#qwer_btnreset").prop('disabled', false);
            $("#qwer_btnbatal").prop('disabled', false);
            $('#qwer_kode_v').prop('disabled', true);

            // set aksi
            $('#qwer_aksi').val('update');
          }
        });

        $(document).on("click", "button#qwer_btnhapus", function() {
          if ($('#qwer_kode').val() == '') {
            alert('Pilih dahulu data yang akan dihapus');
          } else {
            var kode = $("#qwer_kode").val();
            qwer_confirm = confirm('anda yakin ingin menghapus data ini?');
            if (qwer_confirm == true) {
              $.ajax({
                type: 'post',
                data: {
                  id: kode
                },
                url: "<?php echo site_url('master/set_tind_rs_terjadwal_hari/del'); ?>",
                success: function(result) {
                  toastr.success(result.message)
                  clearForm(formqwer, qwerinputselect);
                  disableForm(formqwer, qwerinputselect);
                  qwer_table.ajax.reload(null, false);
                }
              });
            }
          }
        });

        $(document).on("click", "button#qwer_btnreset", function() {
          clearForm(formqwer, qwerinputselect);
        });

        $(document).on("click", "button#qwer_btnbatal", function() {
          clearForm(formqwer, qwerinputselect);
          disableForm(formqwer, qwerinputselect);
          $("#qwer_btnsubmit").prop('disabled', true);
          $("#qwer_btnreset").prop('disabled', true);
          $("#qwer_btnbatal").prop('disabled', true);

          // reset aksi
          $('#qwer_aksi').val('');
        });
      });
    </script>

    <!-- column handle -->
    <script type="text/javascript">
      $(document).ready(function() {
        $('#qwer_table tbody').on('click', 'tr', function() {
          var id = qwer_table.row(this).data();
          $('#qwer_mdkep_kode').val(null).trigger('change');
          $.ajax({
            type: "post",
            url: "<?php echo site_url('master/set_tind_rs_terjadwal_hari/get_form_values'); ?>",
            data: {
              id: id[8]
            },
            dataType: 'json',
            success: function(res) {
              var str = res.data
              $('#qwer_kode_v').val(str['qwer_kode']);
              $('#qwer_kode').val(str['qwer_kode']);
              $('#qwer_nama_hari').select2('data', str['qwer_nama_hari']);
              $('#qwer_tind_rs').select2('data', str['qwer_tind_rs']);
              $('#qwer_kuota').val(str['qwer_kuota']);
              $('#qwer_status_setting').val(str['qwer_status_setting']);
              $('#qwer_no_urut').val(str['qwer_no_urut']);
              $('#qwer_jum_tind_perjam').val(str['qwer_jum_tind_perjam']);

              if (str['qwer_aktif'] == 1) {
                $('#qwer_aktif').prop('checked', true);
                $('#qwer_aktif').val(1);
              } else {
                $('#qwer_aktif').prop('checked', false);
                $('#qwer_aktif').val(0);
              }

              // clearForm('formProduk');
              disableForm(formqwer, qwerinputselect);
              $("#qwer_btnsubmit").prop('disabled', true);
              $("#qwer_btnreset").prop('disabled', true);
              $("#qwer_btnbatal").prop('disabled', true);
            }
          });
        });
      })
    </script>
  </div>

  <div class="tab-pane" id="mamt">

    <form class="well form-horizontal" id="formmamt" enctype="multipart/form-data">
      <div class="row-fluid">
        <div class="span8">
          <div class="btn-group">
            <button class="btn btn-primary" type="button" id="mamt_btntambah"><i class="icon-plus"></i> Tambah</button>
            <button class="btn btn-warning" type="button" id="mamt_btnubah"><i class="icon-edit"></i> Ubah</button>
            <button class="btn btn-danger" type="button" id="mamt_btnhapus"><i class="icon-trash"></i> Hapus</button>
          </div>
        </div>
        <div class="span4"><span class="blinker right">JADWAL RENCANA TINDAKAN BY KUOTA ALAT</span></div>
        <div class="span5">
          <div class="control-group">
            <label class="control-label" for="mamt_kode">Kode</label>
            <div class="controls">
              <input type="hidden" id="mamt_aksi" name="mamt_aksi" disabled>
              <input type="hidden" id="mamt_kode" name="mamt_kode" placeholder="">
              <input type="text" id="mamt_kode_v" name="mamt_kode_v" placeholder="">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="mamt_strst_kode">Nama Tindakan</label>
            <div class="controls">
              <input id="mamt_strst_kode" name="mamt_strst_kode" style="width: 217px">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="mamt_mamtrs_kode">Nama Alat</label>
            <div class="controls">
              <input id="mamt_mamtrs_kode" name="mamt_mamtrs_kode" style="width: 217px">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="mamt_aktif">Aktif?</label>
            <div class="controls">
              <input type="checkbox" id="mamt_aktif" name="mamt_aktif" onChange="setCheckValue(this)">
            </div>
          </div>
        </div>
        <div class="span6">
          <div class="control-group">
            <label class="control-label" for="mamt_tglawal">Tanggal Awal</label>
            <div class="controls">
              <input type="date" id="mamt_tglawal" name="mamt_tglawal">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="mamt_tglakhir">Tanggal Akhir</label>
            <div class="controls">
              <input type="date" id="mamt_tglakhir" name="mamt_tglakhir">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="mamt_buffer">Buffer</label>
            <div class="controls">
              <input type="number" id="mamt_buffer" name="mamt_buffer">
              <i class="icon-asterisk"></i>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="mamt_kuota">Kuota</label>
            <div class="controls">
              <input type="number" id="mamt_kuota" name="mamt_kuota">
            </div>
          </div>
        </div>
      </div>
      <div class="row-fluid">
        <div class="offset5">
          <button type="button" class="btn btn-success" id="mamt_btnsubmit" disabled>Simpan</button>
          <button type="button" class="btn" id="mamt_btnreset" disabled>Reset</button>
          <button type="button" class="btn btn-danger" id="mamt_btnbatal" disabled>Batal</button>
        </div>
      </div>
    </form>

    <div class="bs-docs-example">
      <table id="mamt_table" class="table table-bordered display" style="cursor: pointer;" cellspacing="0" width="100%">
        <thead>
          <tr>
            <th>Kode</th>
            <th>Nama Tindakan</th>
            <th>Nama Alat</th>
            <th>Tanggal Awal</th>
            <th>Tanggal Akhir</th>
            <th>Buffer</th>
            <th>Kuota</th>
            <th>Aktif?</th>
          </tr>
        </thead>
        <tbody>
        </tbody>

        <tfoot>
          <tr>
            <th>Kode</th>
            <th>Nama Tindakan</th>
            <th>Nama Alat</th>
            <th>Tanggal Awal</th>
            <th>Tanggal Akhir</th>
            <th>Buffer</th>
            <th>Kuota</th>
            <th>Aktif?</th>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- init -->
    <script type="text/javascript">
      var formmamt = "formmamt";
      var mamtinputselect = ['mamt_strst_kode', 'mamt_mamtrs_kode'];
      var mamt_table;

      $(document).ready(function() {
        $("#mamt_strst_kode").select2({
          placeholder: "Ketik Nama Tindakan",
          allowClear: true,
          ajax: {
            url: "<?php echo site_url('master/map_alat_medis_tind_rs_jdwl/get_list_set_tindakan_rs_terjadwal') ?>",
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

        $("#mamt_mamtrs_kode").select2({
          placeholder: "Ketik Nama Alat",
          allowClear: true,
          ajax: {
            url: "<?php echo site_url('master/map_alat_medis_tind_rs_jdwl/get_list_mst_alat_medis_tind_rs') ?>",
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

        mamt_table = $('#mamt_table').DataTable({
          "processing": true,
          "ajax": {
            "url": "<?php echo site_url('master/map_alat_medis_tind_rs_jdwl/ajax_list') ?>",
            "type": "POST"
          },
        });
        disableForm(formmamt, mamtinputselect);
      })
    </script>

    <!-- proses save -->
    <script type="text/javascript">
      $(document).on("click", "button#mamt_btnsubmit", function() {

        $(".icon-exclamation-sign").closest('i').remove();

        $("#mamt_btnsubmit").prop('disabled', true);
        $("#mamt_btnreset").prop('disabled', true);
        $("#mamt_btnbatal").prop('disabled', true);
        $.ajax({
          url: "<?= site_url('master/map_alat_medis_tind_rs_jdwl/save') ?>",
          type: "post",
          data: new FormData(document.getElementById(formmamt)),
          processData: false,
          contentType: false,
          cache: false,
          dataType: "json",
          success: function(result) {
            toastr.success(result.message)
            clearForm(formmamt, mamtinputselect);
            disableForm(formmamt, mamtinputselect);
            mamt_table.ajax.reload(null, false);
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
                  $("#" + formmamt + " [name='" + key + "']").after('<i class="icon-exclamation-sign"></i>');
                  $("#" + formmamt + " [name='" + key + "[]']").after('<i class="icon-exclamation-sign"></i>');
                });
                toastr["error"]("Mohon lengkapi data");
              } else {
                toastr["error"](result.responseJSON.error);
              }
            }
            $("#mamt_btnsubmit").prop('disabled', false);
            $("#mamt_btnreset").prop('disabled', false);
            $("#mamt_btnbatal").prop('disabled', false);
          }
        });
      })
    </script>

    <!-- btn handle -->
    <script type="text/javascript">
      $(document).ready(function() {
        $(document).on("click", "button#mamt_btntambah", function() {
          // remove disabled properties
          clearForm(formmamt, mamtinputselect);
          enableForm(formmamt, mamtinputselect);
          $("#mamt_btnsubmit").prop('disabled', false);
          $("#mamt_btnreset").prop('disabled', false);
          $("#mamt_btnbatal").prop('disabled', false);
          $('#mamt_kode_v').prop('disabled', true);

          $('#mamt_aktif').prop('checked', true);
          $('#mamt_aktif').val(1);

          // set aksi
          $('#mamt_aksi').val('create');
        });

        $(document).on("click", "button#mamt_btnubah", function() {
          if ($('#mamt_kode').val() == '') {
            alert('Pilih dahulu data yang akan diubah');
          } else {
            enableForm(formmamt, mamtinputselect);
            $("#mamt_btnsubmit").prop('disabled', false);
            $("#mamt_btnreset").prop('disabled', false);
            $("#mamt_btnbatal").prop('disabled', false);
            $('#mamt_kode_v').prop('disabled', true);

            // set aksi
            $('#mamt_aksi').val('update');
          }
        });

        $(document).on("click", "button#mamt_btnhapus", function() {
          if ($('#mamt_kode').val() == '') {
            alert('Pilih dahulu data yang akan dihapus');
          } else {
            var kode = $("#mamt_kode").val();
            confirm = confirm('anda yakin ingin menghapus data ini?');
            if (confirm == true) {
              $.ajax({
                type: 'post',
                data: {
                  id: kode
                },
                url: "<?php echo site_url('master/map_alat_medis_tind_rs_jdwl/del'); ?>",
                success: function(result) {
                  toastr.success(result.message)
                  clearForm(formmamt, mamtinputselect);
                  disableForm(formmamt, mamtinputselect);
                  mamt_table.ajax.reload(null, false);
                }
              });
            }
          }
        });

        $(document).on("click", "button#mamt_btnreset", function() {
          clearForm(formmamt, mamtinputselect);
        });

        $(document).on("click", "button#mamt_btnbatal", function() {
          clearForm(formmamt, mamtinputselect);
          disableForm(formmamt, mamtinputselect);
          $("#mamt_btnsubmit").prop('disabled', true);
          $("#mamt_btnreset").prop('disabled', true);
          $("#mamt_btnbatal").prop('disabled', true);

          // reset aksi
          $('#mamt_aksi').val('');
        });
      });
    </script>

    <!-- column handle -->
    <script type="text/javascript">
      $(document).ready(function() {
        $('#mamt_table tbody').on('click', 'tr', function() {
          var id = mamt_table.row(this).data();
          $.ajax({
            type: "post",
            url: "<?php echo site_url('master/map_alat_medis_tind_rs_jdwl/get_form_values'); ?>",
            data: {
              id: id[8]
            },
            dataType: 'json',
            success: function(res) {
              var str = res.data
              $('#mamt_kode').val(str['mamt_kode']);
              $('#mamt_kode_v').val(str['mamt_kode']);
              $('#mamt_strst_kode').select2('data', str['mamt_strst_kode']);
              $('#mamt_mamtrs_kode').select2('data', str['mamt_mamtrs_kode']);
              $('#mamt_tglawal').val(str['mamt_tglawal']);
              $('#mamt_tglakhir').val(str['mamt_tglakhir']);
              $('#mamt_buffer').val(str['mamt_buffer']);
              $('#mamt_kuota').val(str['mamt_kuota']);

              if (str['mamt_aktif'] == 1) {
                $('#mamt_aktif').prop('checked', true);
                $('#mamt_aktif').val(1);
              } else {
                $('#mamt_aktif').prop('checked', false);
                $('#mamt_aktif').val(0);
              }

              // clearForm('formProduk');
              disableForm(formmamt, mamtinputselect);
              $("#mamt_btnsubmit").prop('disabled', true);
              $("#mamt_btnreset").prop('disabled', true);
              $("#mamt_btnbatal").prop('disabled', true);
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