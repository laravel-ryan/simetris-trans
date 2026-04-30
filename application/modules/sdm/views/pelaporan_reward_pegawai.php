<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global_pelayanan.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script type="text/javascript">
    var link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href = "<?php echo base_url() ?>assets/css/global/global_pelayanan.css";
    $("head").append(link);
</script>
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
<style type="text/css">
    /*.add-on{margin: auto;}
/*  #content div.wrapper-title{background-color: #333;color: #FFF ;margin: 0px;text-align: justify;width: 100%;}
    #content h4.judul{display: inline-block;margin: 10px;padding: 0px;color: #FFF !important;}
    #content .text-right{text-align: right;}
    #content .text-center{text-align: center;}*/
    #modal_spj, #modal_cari_pasien{
        width: 55%;
    }
    .padding-textarea{
        margin-bottom: 5px;
    }
    #input_no_surat_spj, #input_no_surat_serah_spj{
        font-size: large;
        font-weight: bolder;
        color: black;
    }
    .proses2 {
        background-color: lightpink;
    }
    .proses3 {
        background-color: #fad39a;
    }
    .proses4 {
        background-color: lightgoldenrodyellow;
    }
    .proses5 {
        background-color: lightskyblue;
    }
    .proses6 {
        background-color: palegreen;
    }
    .btn-no-surat {
        text-shadow: none;
        background:#f4f45e;
    }
    .btn-no-surat:active,
    .btn-no-surat:hover,
    .btn-no-surat:visited {
        background: #efef19;
    }
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }
    input[type=number] {
      -moz-appearance: textfield;
    }

</style>

<h4>Pelaporan Reward</h4>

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

<!-- List Transaksi Surat Kematian -->
<div class="row-fluid">
    <span class="blinker right"><?php echo $title; ?><br><br></span>
</div>
<div class="row-fluid well content-datatable">
    <div class="row-fluid">
        <h5>FILTER PENCARIAN</h5>
        <form id="form_cari_pasien" method="POST">
            <div class="span6">
                <table>
                    <tr>
                        <td>Tahun</td>
                        <td>
                            <select id="cariTahunPenghargaan" name="cariTahunPenghargaan">
                                <?php
                                    $data = array('start' => 2014);
                                    echo show_drop_down_tahun2($data);
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>Nama Pegawai</td>
                        <td>
                            <select name="cariKodePegawai" id="cariKodePegawai">
                                <?php
                                    echo '<option value="" selected>Semua</option>';
                                    if (!empty($pegawai)) {
                                        foreach ($pegawai as $row) {
                                            echo '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
                                        }
                                    }
                                ?>
                            </select>
                        </td>
                    </tr> 
                    <tr>
                        <td>Kategori Penghargaan</td>
                        <td>
                            <select name="cariKategoriPenghargaan" id="cariKategoriPenghargaan">
                                <?php
                                    echo '<option value="" selected>Semua</option>';
                                    if (!empty($kategori)) {
                                        foreach ($kategori as $row) {
                                            echo '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
                                        }
                                    }
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>Jenis Penghargaan</td>
                        <td>
                            <select name="cariJenisPenghargaan" id="cariJenisPenghargaan" disabled="">
                                <?php
                                    echo '<option value="" selected>Semua</option>';
                                    if (!empty($jenis)) {
                                        foreach ($jenis as $row) {
                                            echo '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
                                        }
                                    }
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>
                            <div class="btn-group right">
                                <button type="button" id="btn_refresh_cp" class="btn btn-success"><i class="icon-white icon-refresh"></i>Refresh</button>
                                <button type="button" id="btn_cari_cp" class="btn btn-info"><i class="icon-white icon-search"></i>Tampilkan</button>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
        </form>
    </div>
    <br>
    <div class="row-fluid wrapper-judul">
        <h4 class="judul">PELAPORAN REWARD</h4>
    </div>
    <div class="bs-docs-example">
        <table id="table_lap_reward" class="">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Dokumen</th>
                    <th>Nama</th>
                    <th>NIP</th>
                    <th>Jabatan</th>
                    <th>Kategori</th>
                    <th>Jenis</th>
                    <th>Rencana Tindak Lanjut</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody id="body_lap_reward"></tbody>
        </table>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        var $tbl_lap_reward = '';

        //load_data_penghargaan();

        $('#cariKodePegawai').select2({
            width: $('#cariKategoriPenghargaan').width() + 10
        });
        $('#cariKodePegawai').select2('val', '');

        $(document).on("change", "#cariKategoriPenghargaan", function() {
            var val = $('#cariKategoriPenghargaan').val();
            if (val.length) {
               $.ajax({
                   url: "<?php echo site_url('sdm/pelaporan_reward_pegawai/load_jenis_penghargaan') ?>",
                   type: 'POST',
                   data: {key: val, type: ''},
                   beforeSend: function () {
                       $("#cariJenisPenghargaan").val('');
                       $("#cariJenisPenghargaan").empty();
                   },
                   success: function (html) {
                       $("#cariJenisPenghargaan").append(html);
                   }
                });
            }
            kategori = $('#cariKategoriPenghargaan').val();
            if (kategori !== '') {
                $('#cariJenisPenghargaan').prop('disabled', false);
                $('#cariJenisPenghargaan').val('');
            } else {
                $('#cariJenisPenghargaan').val('');
                $('#cariJenisPenghargaan').prop('disabled', true);
            }

        });

        $tbl_lap_reward = $('#table_lap_reward').DataTable({
            scrollY: true,
            scrollX: true,
            scrollCollapse: true,
            pagingType: 'full_numbers',
            pageLength: 20,
            bLengthChange: false,
            bFilter: true,
            columns: [
                {data: null, name: 'NO'},
                {
                    data: null,
                    name: 'aksi',
                    className: 'dt-body-center',
                    render: function (data, type, full, meta) {
                        var aksi = '';
                        aksi += '<button type="button" class="btn_file_reward btn btn-primary"><i class="icon-white icon-file"></i></button>';
                        return aksi;
                    }
                },
                {data: 'NAMA', name: 'NAMA'},
                {data: 'NIP', name: 'NIP'},
                {data: 'JABATAN', name: 'JABATAN'},
                {data: 'KATEGORI', name: 'KATEGORI'},
                {data: 'JENIS', name: 'JENIS'},
                {data: 'TINDAK_LANJUT', name: 'TINDAK_LANJUT'},
                {data: 'KETERANGAN', name: 'KETERANGAN'},
                {data: 'KODE_TRANSAKSI', name: 'KODE_TRANSAKSI', visible: false}
            ], rowCallback: function (row, data, index) {
                var page_info = $tbl_lap_reward.page.info();
                var start = page_info.start;
                var no = start + index + 1;
                $(row).find('td:eq(0)').html(no);
                $('td', row).attr('nowrap', 'nowrap');
            }
        });
        
        load_data_penghargaan();

        $(document).on('click', '#btn_refresh_cp', function () {
            clear_form('form_cari_pasien');
            $('#cariKodePegawai').select2('val', '');
            load_data_penghargaan();
        });

        $(document).on('click', '#btn_cari_cp', function () {
            load_data_penghargaan();
        });

        function load_data_penghargaan() {
            $.ajax({
                url: "<?php echo site_url('sdm/pelaporan_reward_pegawai/load_data_penghargaan') ?>",
                data: $('#form_cari_pasien').serializeObject(),
                type: 'post',
                dataType: 'json',
                error: function (xhr, ajaxOptions, thrownError) {
                    bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
                },
                beforeSend: function () {
                    $('#loading').modal('show');
                    $tbl_lap_reward.clear().draw();
                },
                success: function (response) {
                    $tbl_lap_reward.rows.add(response['data']).draw();
                    if (response['msg']) {
                        bootbox.alert(response['msg']);
                    }
                },
                complete: function () {
                    $('#loading').modal('hide');
                }
            });
        }

        $(document).on('click', '.btn_file_reward', function() {
            var row = $(this).closest('tr');
            var data = $tbl_lap_reward.row(row).data();
            var params = 'TPENGP_ID='+ data.KODE_TRANSAKSI;

            window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFilePenghargaanPegawai'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
        })

        // $(document).on('click', 'tr',function() {
        //     var id = $(this).attr('id');
        //     //disableForm('formPelaporanReward');
        //     $("#btn-submit").prop('disabled', true);
        //     $("#btn-reset").prop('disabled', true);
        //     $("#btn-batal").prop('disabled', true);
        //     // set aksi
        //     $('#aksi').val('');

        //     $.ajax({
        //         type: "post",
        //         url: "<?php echo site_url('sdm/pelaporan_reward_pegawai/get_form_values'); ?>",
        //         data: {id : id},
        //         dataType: 'json',
        //         success: function (str){
        //             console.log(str);
        //             $('#kodeTransPenghargaan').val(id);
        //             $('#inputKodePegawai').select2('val', str['kodePegawai']);
        //             $('#inputJenisPenghargaan').val(str['jenisPenghargaan']);
        //             $('#inputNoSK').val(str['noSK']);
        //             $('#inputTglSK').val(str['tglSK']);
        //             $('#inputKeterangan').val(str['keterangan']);
        //             $('#inputTindakLanjut').val(str['tindakLanjut']);
        //         }
        //     });
        // });

        $(document).on("keydown", "input,select,textarea", function(event) {
            if(event.keyCode === 13){
                var formInput = $('#formPelaporanReward').find('input,select,textarea');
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

        $('#cariKodePegawai').select2('val', '');
    }

    function setCheckValue(obj){
        if(obj.checked){
            obj.value = '1';
        }else{
            obj.value = '0';
        }
    }

    // window.onload = disableForm('formPelaporanReward');
</script>


