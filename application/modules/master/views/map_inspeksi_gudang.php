<style>
  .icon-invert-color {
    filter: brightness(0) invert(1);
  }

  #list-data-kat tbody .clicked {
    background-color: #99FFFF !important;
  }

  #list-data tbody .clicked {
    background-color: #99FFFF !important;
  }

  #list-data-jenis tbody .clicked {
    background-color: #99FFFF !important;
  }
  #list-data-jenis tbody .jenis_parent {
    font-weight: 900;color: #0044cc;
  }
</style>
<div class="bs-docs-example">
  <h4>Mapping Inspeksi Gudang</h4>
  <div>
    <!-- Nav tabs -->
    <ul class="nav nav-tabs" role="tablist">
        <li role="presentation" class="active">
        <a href="#master-ref" aria-controls="master-ref" role="tab" data-toggle="tab" data-id="master-ref">Master</a>
      </li>
      <li role="presentation" >
        <a href="#mapping" aria-controls="mapping" role="tab" data-toggle="tab" data-id="mapping">Mapping</a>
      </li>
     
    </ul>
    <!-- Tab panes -->
    <div class="tab-content">
        <div role="tabpanel" class="tab-pane active" id="master-ref">
        <legend style="    margin-top: 10px;">
          <h4>KATEGORI INSPEKSI GUDANG</h4>
        </legend>
        <div class="btn-group" style="margin-bottom: 10px;margin-top: 10px;">
          <button class="btn btn-primary" type="button" id="btn-tambah-kat">
            <i class="icon-plus icon-invert-color"></i> Tambah Kategori </button>
        </div>
        <table id="list-data-kat" class="table table-bordered" style="cursor: pointer;"></table>
        <br>
        <div id="panel-master-jenis" style="display: none;">
          <legend>
            <h4>DETAIL DATA JENIS INSPEKSI GUDANG - <span id="title-jenis"></span>
            </h4>
          </legend>
          <br>
          <div class="btn-group" style="margin-bottom: 10px;">
            <button class="btn btn-primary" type="button" id="btn-tambah-ref-jenis">
              <i class="icon-plus icon-invert-color"></i> Tambah Jenis </button>
          </div>
          <table id="list-data-jenis" class="table table-bordered" style="cursor: pointer;"></table>
        </div>
      </div>
      <div role="tabpanel" class="tab-pane " id="mapping">
        <div class="bs-docs-example">
          <div class="row-fluid">
            <form id="formInspeksiGudang" method="POST">
              <div class="span12">
                <table>
                  <tr>
                    <td>
                      <label>Jenis Gudang</label>
                    </td>
                    <td>
                      <div class="controls">
                        <input type="radio" name="isFarmasi" id="isFarmasi_0" class="isFarmasi" value="0" checked="checked"> Non Farmasi <input type="radio" name="isFarmasi" id="isFarmasi_1" class="isFarmasi" value="1"> Farmasi
                      </div>
                    </td>
                  </tr>
                  <tr id="">
                    <td>
                      <label>Gudang</label>
                    </td>
                    <td>
                      <select name="inputGudang" id="inputGudang" class="selectGudang" style="width:90%"></select>
                    </td>
                  </tr>
                  <tr>
                    <td class="title">Unit Pelayanan</td>
                    <td> <?php showDropdownSubPelayanan('id="inputSubPelayanan" name="subpelayanan" style="width:90%" required', '', array('3')) ?> </td>
                  </tr>
                  <tr>
                    <td class="title">Ruang Rawat/Kamar</td>
                    <td>
                      <select name="ruangRawat" id="inputRuangRawat" class="form-control" style="width:43%" required>
                        <option>...</option>
                      </select> &nbsp;/&nbsp; <select name="kamarRawat" id="inputKamarRawat" class="form-control" style="width:43%" required>
                        <option>...</option>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td>
                      <button class="btn btn-success" type="button" id="btn-filter">
                        <i class="fa fa-search icon-invert-color"></i> Cari Data </button>
                    </td>
                  </tr>
                </table>
              </div>
            </form>
          </div>
          <br>
        </div>
        <legend>
          <h5>DETAIL DATA</h5>
        </legend>
        <div class="btn-group">
          <button class="btn btn-primary" type="button" id="btn-tambah">
            <i class="icon-plus icon-invert-color"></i> Tambah Baru </button>
          <button class="btn btn-success" type="button" id="refresh">
            <i class="icon-refresh icon-invert-color"></i> Refresh </button>
        </div>
        <br>
        <br>
        <table id="list-data" class="table table-bordered" style="cursor: pointer;"></table>
      </div>

    </div>
  </div>
</div>
<!-- Modal -->
<div class="modal fade" id="formMapModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Mapping Inspeksi Gudang</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="margin-top: -15px;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body row-fluid">
        <form id="formMappingDataInspeksiGudang" method="POST">
          <div class="form-group input_for_farmasi">
            <label>Gudang</label>
            <select name="input_gudang" id="input_gudang" class="selectGudang form-control" style="width:90%"></select>
          </div>
          <div class="form-group input_for_lainnya" >
            <label>Unit Pelayanan</label> <?php showDropdownSubPelayanan('id="input_unit" name="input_unit" class="form-control" style="width:90%" required', '', array('3')) ?>
          </div>
          <div class="form-group input_for_lainnya">
            <label>Ruang Rawat/Kamar</label>
            <select name="ruang_rawat" id="input_ruang_rawat" class="form-control" style="width:43%" required>
              <option>...</option>
            </select> &nbsp;/&nbsp; <select name="input_kamar_rawat" id="input_kamar_rawat" class="form-control" style="width:43%" required>
              <option>...</option>
            </select>
          </div>
          <input type="hidden" class="form-control" id="input_kode" name="input_kode">
          <div class="form-group">
            <label>Jenis</label>
            <select name="inputJenis" id="inputJenis" style="width:90%"></select>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" id="btn-save-map">Save changes</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="formKategoriModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Kategori Inspeksi Gudang</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="margin-top: -15px;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body row-fluid">
        <form id="formKategoriInspeksiGudang" method="POST">
          <input type="hidden" class="form-control" id="kat_kode" name="kat_kode">
          <div class="form-group">
            <label>Nama</label>
            <input type="text" class="form-control" id="kat_nama" name="kat_nama">
          </div>
          <div class="form-group">
            <label>Jenis Gudang</label>
            <select type="text" class="form-control" id="kat_is_farmasi" name="kat_is_farmasi">
                <option></option>
                <option value="1">Farmasi</option>
                <option value="0">Non Farmasi/Lainnya</option>
            </select>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" id="btn-save-kat">Save changes</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="formJenisModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Jenis Inspeksi Gudang</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="margin-top: -15px;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body row-fluid">
        <form id="formJenisInspeksiGudang" method="POST">
          <input type="hidden" class="form-control" id="jenis_kode" name="jenis_kode">
          <div class="form-group">
            <label>Nama</label>
            <input type="text" class="form-control" id="jenis_nama" name="jenis_nama">
          </div>
          <div class="form-group">
            <label>Parent</label>
            <select type="text" class="form-control" id="jenis_parent" name="jenis_parent"></select>
          </div>
          <div class="form-group">
            <label>No Urut Tampil</label>
            <input type="text" class="form-control" id="jenis_urut" name="jenis_urut" >
          </div>
          <div class="form-group">
            <label>Jenis</label>
            <select type="text" class="form-control" id="jenis_jenis" name="jenis_jenis">
              <option></option>
              <option value="T">Terminal</option>
              <option value="N">Node</option>
            </select>
          </div>
          <div class="form-group">
            <label>Kategori</label>
            <select type="text" class="form-control" id="jenis_kat" name="jenis_kat"></select>
          </div>
          <div class="form-group" id="allruang">
            <label>Tampil Semua Ruang </label>
            <select type="text" class="form-control" id="jenis_is_all_ruang" name="jenis_is_all_ruang">
                <option value="0">Tidak</option>
                <option value="1">Iya</option>
            </select>
          </div>
          <div class="form-group" id="sesuai">
            <label>Kesesuaian</label>
            <select type="text" class="form-control" id="jenis_kesesuaian" name="jenis_kesesuaian">
                <option value="0">Tidak</option>
                <option value="1">Iya</option>
            </select>
          </div>
         
          <div class="form-group"  id="lengkap">
            <label>Kelengkapan</label>
            <select type="text" class="form-control" id="jenis_kelengkapan" name="jenis_kelengkapan">
                <option value="0">Tidak</option>
                <option value="1">Iya</option>
            </select>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" id="btn-save-jenis">Save changes</button>
      </div>
    </div>
  </div>
</div>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
  <div class="spinner"></div>
  <div class="div-notif">
    <span id="loading-notif" class="label label-important">Menyimpan</span>
  </div>
</div>

<script type="text/javascript">
     let $tableMapGudang = '';
     let $tableMasterKat = '';
     let $tableMasterJenis = '';
     let jenisFarmasi = null;
     let jenisNonFarmasi = null;
</script>

<script type="text/javascript">
    $(document).ready(function(){
        $tableMapGudang = $('#list-data').DataTable({
            scrollY: false,
            scrollX: false,
            pagingType: 'full_numbers',
            autoWidth: true,
            pageLength: 10,
            fixedHeader: {
              header: true
            },
            searching: true,
            columns: [
              {data: null, name: 'NO',title: 'No'},
              {data: 'MINS_NAMA', name: 'MINS_NAMA',title: 'Unit'},
              {data: 'MKRWT_NAMA', name: 'MKRWT_NAMA',title: 'Kamar'},  
              {data: 'SGBRGM_NAMA', name: 'SGBRGM_NAMA',title: 'Gudang'},  
              {data: 'RJIGF_NAMA', name: 'RJIGF_NAMA',title: 'Jenis'},    
              {data: 'ISAKTIF', name: 'ISAKTIF',title: 'Aktif'},    
              {data: 'ISFARMASI', name: 'ISFARMASI',title: 'Jenis Gudang'},
              {
                data: null,
                name: 'AKSI',
                title: 'Aksi',
                className: 'td-aksi',
                render: function (data, type, full, meta) {
                  var aksi = '';
                  aksi += '<div class="btn-group">';                     
                  aksi += '<a  class="btn btn-sm btn-primary btnEdit"> <i class="nav-icon fas fa-pen"></i> Edit</a>'; 
                  // aksi += '<a  class="btn btn-sm btn-danger btnDelete" > <i class="nav-icon fas fa-trash"></i> Hapus</a>';                  
                  aksi += '</div>';
                  return aksi;
                }
              }               
            ],
            createdRow: function(row, data, dataIndex) {
                $(row).attr('id', 'row_' + data.MIGF_ID); 
            },
            rowCallback: function (row, data, index) {
              var page_info = $tableMapGudang.page.info();
              var start = page_info.start;
              var no = start + index + 1;
              $(row).find('td:eq(0)').html(no);
            }
        });
        $tableMasterKat = $('#list-data-kat').DataTable({
            scrollY: false,
            scrollX: false,
            pagingType: 'full_numbers',
            autoWidth: true,
            pageLength: 10,
            fixedHeader: {
              header: true
            },
            columns: [
              {data: null, name: 'NO',title: 'No'},
              {data: 'RKIGF_NAMA', name: 'RKIGF_NAMA',title: 'Nama'},
              {data: 'RKIGF_KODE', name: 'RKIGF_KODE',title: 'Kode'},  
              {data: 'FARMASI', name: 'FARMASI',title: 'Farmasi'},
 
              {
                data: null,
                name: 'AKSI',
                title: 'Aksi',
                className: 'td-aksi',
                render: function (data, type, full, meta) {
                  var aksi = '';
                  aksi += '<div class="btn-group">';                     
                  aksi += '<a  class="btn btn-sm btn-primary btnEditKat"> <i class="nav-icon fas fa-pen"></i> Edit</a>'; 
                  // aksi += '<a  class="btn btn-sm btn-danger btnDelete" > <i class="nav-icon fas fa-trash"></i> Hapus</a>';                  
                  aksi += '</div>';
                  return aksi;
                }
              }               
            ],
            createdRow: function(row, data, dataIndex) {
                $(row).attr('id', 'rowkat_' + data.RKIGF_KODE); 
            },
            rowCallback: function (row, data, index) {
              var page_info = $tableMasterKat.page.info();
              var start = page_info.start;
              var no = start + index + 1;
              $(row).find('td:eq(0)').html(no);
            }
        });
        $tableMasterJenis = $('#list-data-jenis').DataTable({
            scrollY: false,
            scrollX: false,
            pagingType: 'full_numbers',
            autoWidth: true,
            pageLength: 10,
            fixedHeader: {
              header: true
            },
            columns: [
              {data: null, name: 'NO',title: 'No'},
              {
                data: null,
                name: 'AKSI',
                title: 'Nama Jenis',
                className: '',
                render: function (data, type, full, meta) {
                    let parent = '';
                    let nourut = '';
                    var aksi = '';
                    if(data.NAMA_PARENT){
                         parent = '<span class="label label-warning">'+data.NAMA_PARENT+'</span>  >> ';
                    }
                    if(data.RJIGF_URUTAN_TAMPIL){
                         nourut = '<span class="badge">'+data.RJIGF_URUTAN_TAMPIL+'</span>';
                    }
                    var aksi = parent+''+data.RJIGF_NAMA+' '+nourut ; 
                    return aksi;
                }
              },
              {data: 'CEK_KESESUAIAN', name: 'CEK_KESESUAIAN',title: 'Cek Kesesuaian'},
              {data: 'CEK_KELENGKAPAN', name: 'CEK_KELENGKAPAN',title: 'Cek Kelengkapan'},
              {data: 'JENIS_STATUS', name: 'JENIS_STATUS',title: 'Jenis'},  
              {data: 'RJIGF_KODE', name: 'RJIGF_KODE',title: 'Kode'},

              {
                data: null,
                name: 'AKSI',
                title: 'Aksi',
                className: 'td-aksi',
                render: function (data, type, full, meta) {
                  var aksi = '';
                  aksi += '<div class="btn-group">';                     
                  aksi += '<a  class="btn btn-sm btn-primary btnEditJenis"> <i class="nav-icon fas fa-pen"></i> Edit</a>'; 
                  // aksi += '<a  class="btn btn-sm btn-danger btnDelete" > <i class="nav-icon fas fa-trash"></i> Hapus</a>';                  
                  aksi += '</div>';
                  return aksi;
                }
              }               
            ],
            createdRow: function(row, data, dataIndex) {
                $(row).attr('id', 'rowjen_' + data.RJIGF_KODE); 
                if(data.RJIGF_PARENT == null ){
                    $(row).attr('class', 'jenis_parent'); 
                }
            },
            rowCallback: function (row, data, index) {
              var page_info = $tableMasterJenis.page.info();
              var start = page_info.start;
              var no = start + index + 1;
              $(row).find('td:eq(0)').html(no);
            }
        });
        GetOption()
        GetData()
        GetDataMaster()
        //default condiotion on startup
        $('#inputGudang').attr('disabled', 'disabled')
        $('#inputUnit').removeAttr('disabled')
        $('#inputKamar').removeAttr('disabled')   
        $('#panel-master-jenis').hide()
        //end
        $tableMapGudang.columns(6).search('Lainnya').draw();
        
        $('#btn-filter').click(function() { 
            let prom = filterData()
            prom.done(function(resp) {
                $tableMapGudang.clear();
                $tableMapGudang.rows.add(resp['data']).draw();
            })              
        });
    
        $('#btn-save-map').click(function() { 
            sendData()
        });
        $('#btn-save-kat').click(function() { 
            saveKatInspeksi()
        });
        $('#btn-save-jenis').click(function() { 
            saveJenisInspeksi()
        });
        
        $(document).on('click', '.btnEdit', function () {
            var $tr = $(this).closest('tr');
            var data = $tableMapGudang.row($tr).data();
            setForm(data);
            $('#btn-submit').removeAttr('disabled')
            $('#formMapModal').modal('show');
            $('#list-data tbody tr').removeClass('clicked'); 
            $('#row_' + data.MIGF_ID).addClass('clicked');
        });
        $(document).on('click', '.btnEditKat', function () {
            var $tr = $(this).closest('tr');
            var data = $tableMasterKat.row($tr).data();
            setFormKategori(data)
            $('#list-data-kat tbody tr').removeClass('clicked');
            $('#rowkat_' + data.RKIGF_KODE).addClass('clicked');
        });
        $(document).on('click', '.btnEditJenis', function () {
            var $tr = $(this).closest('tr');
            var data = $tableMasterJenis.row($tr).data();
            $('#list-data-jenis tbody tr').removeClass('clicked');
            $('#rowjen_' + data.RJIGF_KODE).addClass('clicked');
            setFormJenis(data)
        });
        $(document).on('click', '#btn-tambah', function () {
            $('#input_kode').val('');
            $('#formMapModal').modal('show');
            setFormLikeFillter()
        });
      
        $(document).on('click', '#btn-tambah-kat', function () {
            $('#kat_kode, #kat_nama, #kat_is_farmasi').val('');
            $('#formKategoriModal').modal('show');
        });
        $(document).on('click', '#btn-tambah-ref-jenis', function () {
            let row_index = $('#list-data-kat tr.clicked').index();
            $('#jenis_urut,#jenis_nama,#jenis_jenis,#jenis_parent,#jenis_kode').val('');
            var data = $tableMasterKat.row(row_index).data();
            $('#jenis_kat').val(data.RKIGF_KODE)
            if(data.RKIGF_IS_FARMASI=='1'){
                $('#jenis_kesesuaian').val('');
                $('#jenis_kelengkapan').val('');
                $('#sesuai,#lengkap').show()
            }else{
                $('#jenis_kesesuaian').val('0');
                $('#jenis_kelengkapan').val('0');
                $('#sesuai,#lengkap').hide()
            }
            $('#formJenisModal').modal('show');
        });
        
       
        $(document).on('change', '.isFarmasi', function () {
            let is_farmasi = $("input[name='isFarmasi']:checked").val();
             if(is_farmasi === '1'){
                $('#inputSubPelayanan').val('')
                $('#inputRuangRawat').val('')
                $('#inputKamarRawat').val('')
                $('#inputGudang').val('')
                $('#inputGudang').removeAttr('disabled')
                $('#inputSubPelayanan').attr('disabled', 'disabled')
                $('#inputKamarRawat').attr('disabled', 'disabled')
                $('#inputRuangRawat').attr('disabled', 'disabled')
                let promise = GetData();
                promise.done(function(resp) {
                    $tableMapGudang.clear();
                    $tableMapGudang.rows.add(resp['data']).draw();
                    $tableMapGudang.columns(6).search('Farmasi').draw();
                })
                $('#inputJenis').empty().html(jenisFarmasi)

            }else{
                $('#inputGudang').val('')
                $('#inputRuangRawat').val('')
                $('#inputKamarRawat').val('')
                $('#inputGudang').attr('disabled', 'disabled')
                $('#inputSubPelayanan').removeAttr('disabled')
                $('#inputKamarRawat').removeAttr('disabled')
                $('#inputRuangRawat').removeAttr('disabled')
                let promise = GetData();
                promise.done(function(resp) {
                    $tableMapGudang.clear();
                    $tableMapGudang.rows.add(resp['data']).draw();
                    $tableMapGudang.columns(6).search('Lainnya').draw();
                })
                $('#inputJenis').empty().html(jenisNonFarmasi)
            }
        });
        $(document).on('click', '#refresh', function () {
            resetForm()
            GetData()
        });
        $('a[data-toggle="tab"]').on('shown.bs.tab', function(e){
            var currentTab = $(e.target).data('id');
            if (currentTab === 'master-ref') {
                 $tableMasterKat.columns.adjust().draw();
                 $tableMasterJenis.columns.adjust().draw();
            }else{
                 $tableMapGudang.columns.adjust().draw();
            }
       
        });
        //table on click action
        $('#list-data').on('click', 'tbody td', function (e) {
            var $tr = $(this).closest('tr');
            var data = $tableMapGudang.row($tr).data();
            $tableMapGudang.data($tr).draw();
            $('#formMapModal').modal('show');
            setForm(data)
            $('#list-data tbody tr').removeClass('clicked');
            $('#row_' + data.MIGF_ID).addClass('clicked');
         
        });
        $('#list-data-kat').on('click', 'tbody td', function (e) {
            var $tr = $(this).closest('tr');
            var data = $tableMasterKat.row($tr).data();
            $('#panel-master-jenis').show()
            $('#title-jenis').empty().html(data.RKIGF_NAMA)
            GetDataMasterJenis(data.RKIGF_KODE,data.RKIGF_IS_FARMASI)
            $('#list-data-kat tbody tr').removeClass('clicked');
            $('#rowkat_' + data.RKIGF_KODE).addClass('clicked');
         
        });
        $('#list-data-jenis').on('click', 'tbody td', function (e) {
            var $tr = $(this).closest('tr');
            var data = $tableMasterJenis.row($tr).data();
            $('#list-data-jenis tbody tr').removeClass('clicked');
            $('#rowjen_' + data.RJIGF_KODE).addClass('clicked');
            setFormJenis(data)
         
        });
        
         /** Event Handling. */ 
        /** On Click get ruang by Sub-Pelayanan. */
        $(document).on('change', '#inputSubPelayanan', function() {
            val = $(this).val();
            getRuangBySubPelayanan(val,'',$('#inputRuangRawat'));
        });

        /** On Click get kamar by Ruang Rawat. */
        $(document).on('change', '#inputRuangRawat', function() {
            val = $(this).val();
            getKamarByRuang($('#inputRuangRawat').val(),'',$('#inputKamarRawat'));
        }); 
         /** On Click get ruang by Sub-Pelayanan. */
        $(document).on('change', '#input_unit', function() {
            val = $(this).val();
            getRuangBySubPelayanan(val,'',$('#input_ruang_rawat'));
        });

        /** On Click get kamar by Ruang Rawat. */
        $(document).on('change', '#input_ruang_rawat', function() {
            val = $(this).val();
            getKamarByRuang($('#input_ruang_rawat').val(),'',$('#input_kamar_rawat'));
        });

    })
</script>
<script type="text/javascript">
    /** Fungsi get Poliklinik by Pelayanan. */
    function getPoliklinikByPelayanan(val, setVal, fieldChange) {
        $.ajax({
            url: '<?php echo site_url('registrasi/lap_reservasi_rawat_jalan/getPoliklinikByPelayanan'); ?>',
            type: 'post',
            data: {id: val, selected: setVal},
            beforeSend: function(){
                $('#loading').modal('show');
            },
            success: function(select) {
                fieldChange.empty();
                fieldChange.append(select);
                fieldChange.val(setVal);      
            },
            complete: function(){
                $('#loading').modal('hide');
            }
        });
    }

    /** Fungsi get ruang by sub pelayanan. */
    function getRuangBySubPelayanan(val, setVal, fieldChange) {
        $.ajax({
            url: '<?php echo site_url('registrasi/reservasi/getRuangRawatByParent'); ?>',
            type: 'post',
            data: {id: val, selected: setVal},
            beforeSend: function(){
                $('#loading').modal('show');
            },
            success: function(select) {
                fieldChange.empty();
                fieldChange.append(select);
                fieldChange.val(setVal);      
            },
            complete: function(){
                $('#loading').modal('hide');
            }
        });
    }

    /** Fungsi get Kelas by Ruang. */
    function getKelasByRuang(val, setVal, fieldChange) {
        $.ajax({
            url: '<?php echo site_url('registrasi/reservasi/showDropdownKelasByRuang'); ?>',
            type: 'post',
            data: {id: val, selected: setVal},
            beforeSend: function(){
                $('#loading').modal('show');
            },
            success: function(select) {
               fieldChange.empty();
               fieldChange.append(select);
               fieldChange.val(setVal);                     
            },
            complete: function(){
                $('#loading').modal('hide');
            }
        });
    }

    /** Fungsi get Kamar by Ruang. */
    function getKamarByRuang(val, setVal, fieldChange) {
        $.ajax({
            url: '<?php echo site_url('registrasi/reservasi/showDropdownKamarByRuang'); ?>',
            type: 'post',
            data: {key: val},
            beforeSend: function(){
                $('#loading').modal('show');
            },
            success: function(select) {
               fieldChange.empty();
               fieldChange.append(select);
               fieldChange.val(setVal);                     
            },
            complete: function(){
                $('#loading').modal('hide');
            }
        });
    }

</script>
<script type="text/javascript">

    function resetForm(){
        $('#inputUnit,#input_gudang,#input_unit,#input_ruang_rawat, #input_kamar_rawat,#input_kode,#inputJenis').val('');
        $('#kode').val('');
        $('#inputKamar').val('');
        $('#inputGudang').val('');

        $('#item-list').empty();
        $('#btn-submit').attr('disabled', 'disabled')
        $('#btn-tambah-jenis').attr('disabled', 'disabled')
    }
    function setFormLikeFillter(){
        if($("input[name='isFarmasi']:checked").val()=='1'){
            $('.input_for_lainnya').hide()
            $('.input_for_farmasi').show()
            $('#input_ruang_rawat').val('')
            $('#input_kamar_rawat').val('')
            $('#input_unit').val('')
            $('#input_gudang').val($('#inputGudang').val());
            $('#inputJenis').empty().html(jenisFarmasi)
        }else{
            $('#input_unit').val($('#inputSubPelayanan').val());
            $('.input_for_farmasi').hide()
            $('.input_for_lainnya').show()
            getRuangBySubPelayanan($('#inputSubPelayanan').val(),$('#inputRuangRawat').val(),$('#input_ruang_rawat'));
            getKamarByRuang($('#inputRuangRawat').val(),$('#inputKamarRawat').val(),$('#input_kamar_rawat'));
            $('#inputJenis').empty().html(jenisNonFarmasi)
           
        }
    }
    function setForm(data){
        if(data.MST_UNIT_INSTALASI_MINS_KODE){
            $('#input_unit').val(data.MST_UNIT_INSTALASI_MINS_KODE);
            $('.input_for_farmasi').hide()
            $('.input_for_lainnya').show()
        }else{
            $('#input_unit').val('');
            $('.input_for_lainnya').hide()
            $('.input_for_farmasi').show()
            $('#input_ruang_rawat').val('')
            $('#input_kamar_rawat').val('')
        }
        $('#kode').val(data.MIGF_ID);
        if(data.MST_KAMAR_RAWAT_MKRWT_KODE){
            let kodekamar = data.MST_KAMAR_RAWAT_MKRWT_KODE;
            let kodeRuang = kodekamar.substring(0, 6);

            getRuangBySubPelayanan(data.MST_UNIT_INSTALASI_MINS_KODE,kodeRuang,$('#input_ruang_rawat'));
            getKamarByRuang(kodeRuang,kodekamar,$('#input_kamar_rawat'));
        }else{
            $('#input_unit').val('');
            $('#input_ruang_rawat').val('');
            $('#input_kamar_rawat').val('');
        }
        $('#input_gudang').val(data.SET_GUDANG_BM_SGBRGM_KODE);
       
        $('#inputJenis').val(data.REF_JNS_INSP_GUD_FAR_RJIGF_KD);
        $('#input_kode').val(data.MIGF_ID);
    }
    function setFormKategori(data){
        $('#kat_nama').val(data.RKIGF_NAMA);
        $('#kat_is_farmasi').val(data.RKIGF_IS_FARMASI);
        $('#kat_kode').val(data.RKIGF_KODE);
        $('#formKategoriModal').modal('show');
    }
    function setFormJenis(data){
        let row_index = $('#list-data-kat tr.clicked').index();
        var dataKat = $tableMasterKat.row(row_index).data();
        if(dataKat.RKIGF_IS_FARMASI=='1'){
            $('#jenis_kesesuaian').val('');
            $('#jenis_kelengkapan').val('');
            $('#allruang').hide();
            $('#jenis_is_all_ruang').val('0');
            $('#sesuai,#lengkap').show()
        }else{
            $('#jenis_kesesuaian').val('0');
            $('#jenis_kelengkapan').val('0');
            $('#sesuai,#lengkap').hide();
            $('#allruang').show();
            $('#jenis_is_all_ruang').val('1');
        }
        $('#jenis_is_all_ruang').val(data.RJIGF_IS_ALL_RUANGAN);
        $('#jenis_nama').val(data.RJIGF_NAMA);
        $('#jenis_parent').val(data.RJIGF_PARENT);
        $('#jenis_urut').val(data.RJIGF_URUTAN_TAMPIL)
        $('#jenis_jenis').val(data.RJIGF_JENIS);
        $('#jenis_kat').val(data.REF_KAT_INSP_GUD_FAR_RKIGF_KD);
        $('#jenis_kesesuaian').val(data.RJIGF_IS_CEK_KESESUAIAN);
        $('#jenis_kelengkapan').val(data.RJIGF_IS_CEK_KELENGKAPAN);
        $('#jenis_kode').val(data.RJIGF_KODE);
        $('#formJenisModal').modal('show');

    }
    function GetOption(){
        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: "<?php echo site_url('master/map_inspeksi_gudang/get_options') ?>",
            data: {
            },success: function(response) {                
                selectBuilder(response.data.gudang, null, 'SGBRGM_KODE', 'SGBRGM_NAMA', false, 'selectGudang')
                selectBuilder(response.data.unit, 'inputUnit', 'MINS_KODE', 'MINS_NAMA')
                selectBuilder(response.data.kamar, 'inputKamar', 'MKRWT_KODE', 'MKRWT_NAMA')
                selectBuilder(response.data.jenis, 'inputJenis', 'RJIGF_KODE', 'RJIGF_NAMA')
                jenisFarmasi = selectBuilder(response.data.jenis_farmasi, 'inputJenis', 'RJIGF_KODE', 'RJIGF_NAMA', true)
                jenisNonFarmasi = selectBuilder(response.data.jenis, 'inputJenis', 'RJIGF_KODE', 'RJIGF_NAMA', true)

            }, error: function(xhr, status, error) {               
                console.error('Error:', error);
            }

        });
    }
    function GetData(){
       
        return $.ajax({
            type: 'GET',
            dataType: 'json',
            url: "<?php echo site_url('master/map_inspeksi_gudang/get_data_map_gudang') ?>",
            data: {
            },success: function(response) {
                $tableMapGudang.clear();
                $tableMapGudang.rows.add(response['data']).draw();
            }, error: function(xhr, status, error) {               
                console.error('Error:', error);
            }

        });
    }
    function filterData(){
        return $.ajax({
            type: 'POST',
            dataType: 'json',
            url: "<?php echo site_url('master/map_inspeksi_gudang/get_map_inspeksi_gudang') ?>",
            data: sanitizeData($('#formInspeksiGudang').serialize()),
        });
    }
    function sanitizeData(data){
        let pairs = data.split('&');
        let cleanedPairs = pairs.map(pair => {
            let [key, value] = pair.split('=');
            if (value === '...') {
                value = ''; 
            }
            return `${key}=${value}`;
        });
        return cleanedPairs.join('&');
    }
    function sendData(){
         $.ajax({
            type: 'POST',
            dataType: 'json',
            url: "<?php echo site_url('master/map_inspeksi_gudang/save') ?>",
            data: sanitizeData($('#formMappingDataInspeksiGudang').serialize()),
            success: function(response) {
                let prom = filterData()
                prom.done(function(resp) {
                    $tableMapGudang.clear();
                    $tableMapGudang.rows.add(resp['data']).draw();
                })
               $('#formMapModal').modal('hide');
            }, error: function(xhr, status, error) {
               
                console.error('Error:', error);
            }

        });
    }
    function saveKatInspeksi(){
         $.ajax({
            type: 'POST',
            dataType: 'json',
            url: "<?php echo site_url('master/map_inspeksi_gudang/saveKatInspeksi') ?>",
            data: $('#formKategoriInspeksiGudang').serialize(),
            success: function(response) {
                GetDataMaster()
                $('#formKategoriModal').modal('hide');
                
            }, error: function(xhr, status, error) {               
                console.error('Error:', error);
                $('#formKategoriModal').modal('hide');
            }

        });
    }
    function saveJenisInspeksi(){
         $.ajax({
            type: 'POST',
            dataType: 'json',
            url: "<?php echo site_url('master/map_inspeksi_gudang/saveJenisInspeksi') ?>",
            data: $('#formJenisInspeksiGudang').serialize(),
            success: function(response) {
                $('#formJenisModal').modal('hide');
                let row_id = $('#list-data-kat tr.clicked').attr('id');
                let row_index = $('#list-data-kat tr.clicked').index();
                var data = $tableMasterKat.row(row_index).data();
                let id = row_id.replace('rowkat_', '');
                GetDataMasterJenis(id, data.RKIGF_IS_FARMASI)
                
            }, error: function(xhr, status, error) {               
                console.error('Error:', error);
                $('#formJenisModal').modal('hide');
            }

        });
    }
    function selectBuilder(data, idPointer = null, kode = '',name = '', returnValue = false, classPointer = null){
        if (data) {
            text = '<option value="">...</option>'
            $.each(data, function(key, value) {
                text += '<option value="' + value[kode] + '"  >' + value[name] + '</option>';
            });
            if(returnValue){
                return text;
            }else if(idPointer){
                $('#' + idPointer + '').empty().html(text);
            }else if(classPointer){
                $('.' + classPointer + '').empty().html(text);
            }
            
        }
    }
    function GetDataMaster(){
        $tableMasterKat.clear();
        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: "<?php echo site_url('master/map_inspeksi_gudang/get_data_master_inspeksi') ?>",
            data: {

            },success: function(response) {
                $tableMasterKat.rows.add(response['data']['kat']).draw();
                selectBuilder(response.data.kat, 'jenis_kat', 'RKIGF_KODE', 'RKIGF_NAMA')
            }, error: function(xhr, status, error) {
                console.error('Error:', error);
            }

        });
    }
    function GetDataMasterJenis(idKategori = null, jenis = null){
        $tableMasterJenis.clear().draw();
        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: "<?php echo site_url('master/map_inspeksi_gudang/get_data_master_jenis_inspeksi') ?>",
            data: { kode: idKategori, jenis:jenis},
            success: function(response) {   
              if(response['data'] && response['status']=='1'){
                let jenis_data = response['data']['jenis'];
                let parent = jenis_data.filter(dt => dt.RJIGF_JENIS == 'T');
                selectBuilder(parent, 'jenis_parent', 'RJIGF_KODE', 'RJIGF_NAMA')
                if(response['data']){
                    $tableMasterJenis.rows.add(response['data']['jenis']).draw();
                }else{
                    $tableMasterJenis.clear().draw();
                }

                if(jenis =='1'){
                    jenisFarmasi = selectBuilder(response['data']['jenis_by_farmasi'], 'inputJenis', 'RJIGF_KODE', 'RJIGF_NAMA', true)
                }else{
                    jenisNonFarmasi = selectBuilder(response['data']['jenis_by_farmasi'], 'inputJenis', 'RJIGF_KODE', 'RJIGF_NAMA', true) 
                }
               
                if($("input[name='isFarmasi']:checked").val()=='1'){
                    $('#inputJenis').empty().html(jenisFarmasi)
                }else{
                    $('#inputJenis').empty().html(jenisNonFarmasi)
                   
                }
              }  
                
            }, error: function(xhr, status, error) {               
                console.error('Error:', error);
            }

        });
    }

</script>
