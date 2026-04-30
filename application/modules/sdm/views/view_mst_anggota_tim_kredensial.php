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
    div.wrapper-judul {
        background-color: #333;
        color:#FFFFFF;
        margin: 0px;
        margin-bottom: 6px;
        text-align: justify;
        /*width: 1250px;*/
        width: 100%;
    }
    h4.judul {
        display: inline-block;
        margin: 10px;
        padding: 0px;
        color: #FFFFFF;
    }
    table.dataTable tbody th, table.dataTable tbody td {
        padding-top: 0px;
        padding-right: 6px;
        padding-bottom: 0px;
        padding-left: 6px;
        height: 22px;
        line-height: 21px;
    }
</style>

<div class="row-fluid">
    <div class="col-xs-12 subheader">
        <h3 class="panel-title"><span class="blinker">Master Tim Kredensial</span></h3>
    </div>
</div>

<ul class="nav nav-tabs nav-well" id="tabTimKredesialTAK">
    <li class="active"><a href="#masterTimTAK" data-toggle="tab" data-id="containerMasterTimTAK">Master Tim</a></li>
    <li><a href="#templateTimTAK" data-toggle="tab" data-id="containerTemplateTimTAK">Template Tim</a></li>
</ul>
<div class="tab-content" style="display: inline;">
    <div class="tab-pane active" id="masterTimTAK">
        <div class="row-fluid well">
            <div class="btn-group">
                <button class="btn btn-primary" type="button" id="btnTambahTAK" <?php // echo checkPriviledge('411', 'A');         ?> ><i class="icon-plus"></i> Tambah Baru</button>
                <button class="btn btn-warning" type="button" id="btnUbahTAK" <?php // echo checkPriviledge('411', 'E');         ?> ><i class="icon-edit"></i> Ubah</button>
                <!-- <button class="btn btn-danger" type="button" id="btnHapusTAK" <?php // echo checkPriviledge('411', 'D');         ?> ><i class="icon-trash"></i> Hapus</button> -->
            </div>
            <br><br>
            <form class="form-horizontal" method="post" id="thisForm" action="<?php echo site_url('sdm/mst_anggota_tim_kredensial/save'); ?>">
                <div class="control-group">
                    <label class="control-label">Tim Kredensial</label>
                    <div class="controls">
                        <?php dropdownTimKredensialPegawai('id="inputTimTAK" name="inputTimTAK" style="width: 400px;" disabled required', TRUE)?><i class="icon-asterisk"></i>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="inputPegawaiTAK">Nama Pegawai</label>
                    <div class="controls">
                        <input type="hidden" id="aksi" name="aksi">
                        <input type="hidden" id="inputKodeTAK" name="inputKodeTAK" placeholder="" disabled>
                        <input id="inputPegawaiTAK" name="inputPegawaiTAK" style="width: 400px;" placeholder="" disabled required><i class="icon-asterisk"></i>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="inputKetenagakerjaanTAK">Jenis Ketenagakerjaan</label>
                    <div class="controls">
                        <input type="text" id="inputKetenagakerjaanTAK" name="inputKetenagakerjaanTAK" style="width: 400px;" placeholder="" readonly="">
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="inputJabatanTAK">Jabatan</label>
                    <div class="controls">
                        <select id="inputJabatanTAK" name="inputJabatanTAK" disabled>
                            <option value="">...</option>
                            <option value="1">Ketua</option>
                            <option value="2">Sekretaris</option>
                            <option value="3">Anggota</option>
                        </select>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="inputTglAwalTAK">Tanggal Awal</label>
                    <div class="controls">
                        <div class="input-append date" id="appendTglAwalTAK">
                            <input type="text" id="inputTglAwalTAK" name="inputTglAwalTAK" class="input-date" data-format="dd-MM-yyyy" placeholder="" disabled required>
                            <span class="add-on" style="margin: 0px;"><i data-date-icon="icon-calendar"></i></span>
                        </div>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="inputTglAkhirTAK">Tanggal Akhir</label>
                    <div class="controls">
                        <div class="input-append date" id="appendTglAwalTAK">
                            <input type="text" id="inputTglAkhirTAK" name="inputTglAkhirTAK" class="input-date" data-format="dd-MM-yyyy" placeholder="" disabled required>
                            <span class="add-on" style="margin: 0px;"><i data-date-icon="icon-calendar"></i></span>
                        </div>
                    </div>
                </div>
                <div class="control-group">
                    <div class="controls">
                        <button type="submit" class="btn btn-success" id="btnSimpanTAK" disabled>Simpan</button>
                        <button type="button" class="btn btn-danger" id="btnBatalTAK" disabled>Batal</button>
                    </div>
                </div>
            </form>
            <div class="bs-docs-example">
                <table id="listData" class="table table-bordered table-striped table-hover" style="cursor: pointer; width: 100%;">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Pegawai</th>
                            <th>Jenis Ketenagakerjaan</th>
                            <th>Tim Kredensial</th>
                            <th>Jabatan</th>
                            <th>Tgl Awal</th>
                            <th>Tgl Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($data)) {
                            $i = 1;
                            foreach ($data->result() as $row) {
                                if($row->JABATAN == '1') {
                                    $jabatan = 'Ketua';
                                } else if($row->JABATAN == '2') {
                                    $jabatan = 'Sekretaris';
                                } else if($row->JABATAN == '3'){
                                    $jabatan = 'Anggota';
                                } else {
                                    $jabatan = '';
                                }
                                echo '<tr id="' . $row->KODE . '" class="value">';
                                echo '<td>' . $i . '</td>';
                                echo '<td>' . $row->NAMA_PEGAWAI . '</td>';
                                echo '<td>' . $row->NAMA_KETENAGAKERJAAN . '</td>';
                                echo '<td>' . $row->NAMA_TIM . '</td>';
                                echo '<td>' . $jabatan . '</td>';
                                echo '<td>' . $row->TGL_AWAL . '</td>';
                                echo '<td>' . $row->TGL_AKHIR . '</td>';
                                echo '</tr>';
                                $i++;
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="tab-pane" id="templateTimTAK">
        <!-- Konten Template Tim Kredensial -->
        <?php $this->load->view('sdm/view_template_tim_kredensial'); ?>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        $('.date').datetimepicker({
            language: 'pt-BR',
            autoclose: false,
            useCurrent: false,
            pickTime: false
        });
        
        $('#inputTglAwalTAK, #inputTglAkhirTAK').mask('99-99-9999');
        
        $('table#listData').dataTable();

        $('#inputPegawaiTAK').select2({
            placeholder: "Ketik Nama Pegawai atau Nomor NIP",
            minimumInputLength: 1,
            ajax: {
                url: "<?php echo site_url('sdm/mst_anggota_tim_kredensial/loadDataPegawaiKredensial'); ?>",
                dataType: 'json',
                type: 'POST',
                data: function(term, page) {
                    return {
                        kode: term
                    };
                },
                results: function(data, page) {
                    return {
                        results: data['data']
                    };
                }
            }
        });

        $(document).on("change", "#inputPegawaiTAK", function() {
            if ($('#inputPegawaiTAK').val() !== '' ) {
                var data = $('#inputPegawaiTAK').select2("data");
                $('#inputKetenagakerjaanTAK').val(data.nama_ketenagakerjaan);
            }            
        });
        
        $(document).on("click", "button#btnTambahTAK", function() {
            // remove disabled properties
            clearForm('thisForm');
            enableForm('thisForm');
            $("#btnSimpanTAK").prop('disabled', false);
            $("#btnBatalTAK").prop('disabled', false);
            $('#inputKodeTAK').prop('readonly', false);
            // set aksi
            $('#aksi').val('create');
        });
        
        $(document).on("click", "button#btnUbahTAK", function() {
            if($('#inputKodeTAK').val()=='') {
                bootbox.alert('Pilih dahulu data yang akan diubah');
            } else {
                enableForm('thisForm');
                $("#btnSimpanTAK").prop('disabled', false);
                $("#btnBatalTAK").prop('disabled', false);
                $('#inputKodeTAK').prop('readonly', true);
                // set aksi
                $('#aksi').val('update');
            }
        });
        
        $(document).on("click", "button#btnHapusTAK", function() {
            if($('#inputKodeTAK').val()=='') {
                bootbox.alert('Pilih dahulu data yang akan dihapus');
            } else {
                var kode = $("#inputKodeTAK").val();
                if (confirm('Anda yakin ingin menghapus data ini?')) {
                    $.ajax({
                        type: 'post',
                        data: {id: kode},
                        url: "<?php echo site_url('referensi/ref_jadwal_makan/del'); ?>",
                        success: function() {
                            window.location.href = "<?php echo site_url('referensi/ref_jadwal_makan'); ?>";
                        }
                    });
                }
            }
        });
        
        $(document).on("click", "button#btnBatalTAK", function() {
            getDataAnggotaTAKbyId($('#inputKodeTAK').val());
            disableForm('thisForm');
            $("#btnSimpanTAK").prop('disabled', true);
            $("#btnRefreshTAK").prop('disabled', true);
            $("#btnBatalTAK").prop('disabled', true);
        });
        
        $(document).on('click', 'tr.value',function() {
            var id = $(this).attr('id');
            disableForm('thisForm');
            getDataAnggotaTAKbyId(id);
        });

        $('a[data-toggle="tab"]').on('shown.bs.tab', function(e){
            var currentTab = $(e.target).data('id');

            if (currentTab === 'containerTemplateTimTAK') {
                _templateTim.$tableInstance.columns.adjust().draw();
                $('#divDetailTemplateTAK').addClass('hide');
                $('.currentTemplate').removeClass('currentTemplate');
            }
        });

        function getDataAnggotaTAKbyId(id) {
            $.ajax({
                type: "post",
                url: "<?php echo site_url('sdm/mst_anggota_tim_kredensial/getFormValues'); ?>",
                data: {id : id},
                dataType: 'json',
                success: function (response){
                    $('#inputKodeTAK').val(id);
                    $('#inputTimTAK').val(response['KODE_TIM']);
                    $('#inputPegawaiTAK').select2("data", {id: response.KODE_PEGAWAI, text: response.NIP_PEGAWAI + ' - ' + response.NAMA_PEGAWAI, nama_ketenagakerjaan: response.NAMA_KETENAGAKERJAAN});
                    $('#inputPegawaiTAK').change();
                    $('#inputJabatanTAK').val(response['JABATAN']);
                    $('#inputTglAwalTAK').val(response['TGL_AWAL']);
                    $('#inputTglAkhirTAK').val(response['TGL_AKHIR']);
                }
            });
        }
        
        function disableForm(id) {
            $('input,select,textarea,button', '#' + id).each(function(i) {
                $(this).prop('disabled', true);
            });
            $('#inputPegawaiTAK').select2('enable', false);
        }
        
        function enableForm(id) {
            $('input,select,textarea,button', '#' + id).each(function(i) {
                $(this).prop('disabled', false);
            });
            $('#inputPegawaiTAK').select2('enable', true);
        }
        
        function clearForm(id) {
            $('input,select,textarea', '#' + id).each(function(i) {
                $(this).val('');
            });
             $('#inputPegawaiTAK').select2("data", '');
        }
    
    });    
</script>