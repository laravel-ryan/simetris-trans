<h4>Manajemen Master Ruang Perawatan</h4>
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
    @media (min-width: 980px) {
        .modal-xl {
            left: 31%;
            /* left: 0%; */
            width: 95%;
            max-width:1300px;
            align
        }
    }
    @media (max-width:1480px) {
        .modal-xl {
            left: 25%;
            width: 95%;
        }
    }
    @media (max-width: 979px) {
        .modal-xl {
            width: 95%;
            left: 0%;
        }
    }
    .help-block{
        color:red;
    }
</style>

<!-- Bootstrap modal Ruangan -->
<div class="modal fade modal-xl" role="dialog" id="modal_form_ruangan" role="dialog">
    <div class="modal-dialog"  role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h3>Master Ruangan Form</h3>
            </div>
            <div class="modal-body form">
                <form action="#"  class="well form-horizontal" name="thisForm" method="post" id="thisForm">
                    <div class="row-fluid" >
                        <div class="span4">
                            <div class="control-group">
                                <label class="control-label" for="inputKode">Kode</label>
                                <div class="controls">
                                    <input type="hidden" id="aksi" name="aksi" disabled>
                                    <input type="text" id="inputKode" name="kode" placeholder="" disabled required>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="inputNama">Ruang Rawat</label>
                                <div class="controls">
                                    <input type="text" id="inputNama" name="nama" placeholder="" disabled required>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="plyGedung">Gedung</label>
                                <div class="controls">
                                    <?php showDropdownPlyGedung(); ?>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="lantai">Lantai</label>
                                <div class="controls">
                                    <input type="number" id="lantai" name="lantai"  min=0 style="width:50px;" disabled required>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="fungsiRuang">No. Telp</label>
                                <div class="controls">
                                    <input type="text" id="inputTelp" name="noTelp" placeholder="" disabled>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="fungsiRuang">Fungsi Ruang</label>
                                <div class="controls">
                                    <?php showDropdownFungsiRuang('name="fungsiRuang" id="fungsiRuang"'); ?> 
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="fungsiRuangJenisKamarKes">Jenis Kamar kemenkes</label>
                                <div class="controls">
                                    <?php showDropdownJnsKmrKesRuang('name="jnsKmrKesRuang" id="jnsKmrKesRuang"'); ?> 
                                </div>
                            </div>
                        </div>
                        <div class="span4">
                            <div class="control-group">
                                <label class="control-label" for="instalasi">Unit</label>
                                <div class="controls">
                                    <?php showDropdownSatker2Ruang('name="satker" id="satker"'); ?>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="instalasi">Label</label>
                                <div class="controls">
                                    <input type="text" id="inputLabel" name="inputLabel" maxlength="5" placeholder="" disabled>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="unitInstalasi">Unit Instalasi</label>
                                <div class="controls">
                                    <!-- JNS_PLY_INAP, array(JNS_PLY_PENUNJANG, JNS_PLY_HOMECARE) -->
                                    <?php showDropdownUnitInstalasiRuang('name="UnitInstalasi" id="UnitInstalasi"'); ?>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="instalasi">Instalasi</label>
                                <div class="controls">
                                    <?php showDropdownInstalasi(); ?>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="smf">SMF</label>
                                <div class="controls">
                                    <select id="smf" name="smf" disabled>
                                        <?php
                                        echo '<option value=" ">...</option>';
                                        foreach ($smf->result() as $row) {
                                            echo '<option value="' . $row->MSMF_KODE . '">' . $row->MSMF_NAMA . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="kepalaRuangan">Kepala Ruangan</label>
                                <div class="controls">
                                    <select id="kepalaRuangan" name="kepalaRuangan" disabled>
                                        <?php
                                        echo '<option value=" ">...</option>';
                                        foreach ($pegawai->result() as $row) {
                                            echo '<option value="' . $row->MPG_KODE . '">' . $row->MPG_NAMA . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="span4">	
                            <div class="control-group">
                                <label class="control-label" for="isAktif">Aktif?</label>
                                <div class="controls">
                                    <input type="hidden" name="isAktifValue" id="isAktifValue" >
                                    <input type="checkbox" name="isAktif" id="isAktif" disabled value="1"/>Ya

                                    <input type="hidden" name="isViaReservasiValue" id="isViaReservasiValue" />
                                    <input type="checkbox" name="isViaReservasi" id="isViaReservasi" disabled value="1"/>Via Reservasii
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="statRawatGab">Status Rawat Gabung</label>
                                <div class="controls">
                                    <input type="radio" id="statRawatGabYa" name="statRawatGab" value="1" disabled/>Ya
                                    <input type="radio" id="statRawatGabTidak" name="statRawatGab" value="0" disabled/>Tidak
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="isFastTrack">Fast Track</label>
                                <div class="controls">
                                    <input type="radio" name="isFastTrack" id="isFastTrack" disabled value="1" disabled/>Ya
                                    <input type="radio" name="isFastTrack" id="IsNonFastTrack" disabled value="0"disabled/>Tidak
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="isInfeksius">Infeksius</label>
                                <div class="controls">
                                    <input type="radio" name="isInfeksius" id="isInfeksius" disabled value="1" disabled/>Ya
                                    <input type="radio" name="isInfeksius" id="isNonInfeksius" disabled value="0"disabled/>Tidak
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="isTitip">Allow Titip</label>
                                <div class="controls">
                                    <input type="radio" name="isTitip" id="isTitip" disabled value="1" disabled/>Ya
                                    <input type="radio" name="isTitip" id="isNonTitip" disabled value="0"disabled/>Tidak
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="isAirbone">Airbone</label>
                                <div class="controls">
                                    <input type="radio" name="isAirbone" id="isAirbone" disabled value="1" disabled/>Ya
                                    <input type="radio" name="isAirbone" id="isNonAirbone" disabled value="0"disabled/>Tidak
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="jmlBedSk">Bed SK</label>
                                <div class="controls">
                                    <input type="number" style="width:50px;" maxlength="10" id="jmlBedSk" name="jmlBedSk" disabled>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="jmlBedSk">No SK</label>
                                <div class="controls">
                                    <input type="text" id="noSk" name="noSk" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row-fluid">
                        <div class="offset5">
                            <button type="button" class="btn btn-success"  id="btn-submit" onclick="save_ruangan()" disabled>Simpan</button>
                            <button type="reset" class="btn" id="btn-reset" disabled>Reset</button>
                            <button type="button" class="btn btn-danger" id="btn-batal" disabled>Batal</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


<!-- <div id="btnUtamaRuangan"> -->
<div class="bs-docs-example">
    <h4>Tabel Master Ruang Perawatan</h4>
    <div class="bs-docs-example">
        <div class="row-fluid">
            <form id="formFilterRuang" method="POST">
                <legend><h5>FILTER PENCARIAN</h5></legend>
                <div class="span6">
                    <table>

                        <tr>
                            <td><label for="cekSubJenisPelayanan"><input type="checkbox" id="cekSubJenisPelayanan"/> Unit Instalasi</label></td>
                            <td><select name="subJenisPelayanan" id="subJenisPelayanan"></select></td>
                        </tr>
                        <tr>
                            <td><label for="cekRuangRawat"><input type="checkbox" id="cekRuangRawat"/> Sub Unit Instalasi</label></td>
                            <td><select name="ruangRawat" id="ruangRawat"></select></td>
                        </tr>
                    </table>
                </div>
                <div class="span4">
                    <table>
                        <tr>
                            <td><label for="cekAktifDataRuang"><input type="checkbox" id="cekAktifDataRuang"/> Tampilkan Data</label></td>
                            <td><select name="ruangRawatAktif" id="ruangRawatAktif">
                                    <option value="">...</option>
                                    <option value="1">Aktif</option>
                                    <option value="0">NonAktif</option>
                                </select></td>
                        </tr>
                        <tr>
                            <td>
                                <div class="btn-group">
                                    <button type="button" id="btncariKamarSrc" class="btn btn-info" style="width:75px"><i class="icon-white icon-search"></i> Cari</button>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
            </form>
        </div>
        <br>


    </div>
    <legend><h5>DETAIL DATA</h5></legend>
    <div class="btn-group">
        <button class="btn btn-primary" type="button" id="btn-tambah" ><i class="icon-plus"></i> Tambah Baru</button>
        <button class="btn btn-success" type="button" onclick="reload_tabl_ruangan()" id="refresh"><i class="icon-refresh"></i> Refresh</button>
    </div>
    <br>
    <br>
    <!-- <div  style="float: right;">
        <div class="control-group">
            <i><input type="checkbox" name="cActive" id="cActive" value="0"> Tampilkan Data Ruang NonAktif </i>
        </div>
        <div class="control-group">
            <input type="text" id="scrRuangRawat" nama="scrRuangRawat" placeholder="cari ruang rawat">
        </div>
    </div> -->
    <table id="table" class="table table-striped table-bordered display" style="cursor: pointer;" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Ruang Rawat</th>
                <th>Gedung</th>
                <th>Lantai</th>
                <th>Fungsi Ruang</th>
                <th>Status Rawat Gabung</th>
                <th>Instalasi</th>
                <th>SMF</th>
                <th>Kepala Ruangan</th>
                <th>Aktif?</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
        <tfoot>
            <tr>
                <th>Kode</th>
                <th>Ruang Rawat</th>
                <th>Gedung</th>
                <th>Lantai</th>
                <th>Fungsi Ruang</th>
                <th>Status Rawat Gabung</th>
                <th>Instalasi</th>
                <th>SMF</th>
                <th>Kepala Ruangan</th>
                <th>Aktif?</th>
                <th>Action</th>
            </tr>
        </tfoot>
    </table>
</div>

<!-- tabel kamar -->
<div class="bs-docs-example" id='divTabelKamar' style="display:none">
    <h4>Tabel Master Ruang Kamar Perawatan</h4>
    <div class="btn-group">
        <button class="btn btn-primary" type="button" id="btn-tambah-kamar"  ><i class="icon-plus"></i> Tambah Baru</button>
        <button class="btn btn-success" type="button" id="refresh-kamar" onclick="reload_table_kamar()"><i class="icon-refresh"></i> Refresh</button>
    </div>
    <br>
    <br>
    <table id="tableKamarRawat" class="table table-striped table-bordered display" style="cursor: pointer;" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Aktif</th>
                <td>Kelas</td>
                <td>Ruang</td>
                <td>Cara Bayar</td>
                <td>Status</td>
                <td>Gender</td>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
        <tfoot>
            <tr>    
                <th>Kode</th>
                <th>Nama</th>
                <th>Aktif</th>
                <td>Kelas</td>
                <td>Ruang</td>
                <td>Cara Bayar</td>
                <td>Status</td>
                <td>Gender</td>
                <th>Action</th>
            </tr>
        </tfoot>
    </table>
</div>


<!-- tabel bed -->
<div class="bs-docs-example" id='divTabelbed'  style="display:none">
    <h4>Tabel Master Bed Perawatan</h4>
    <div class="btn-group">
        <button class="btn btn-primary" type="button" id="btn-tambah-bed"><i class="icon-plus"></i> Tambah Baru</button>
        <button class="btn btn-success" type="button" id="refresh-bed" onclick="reload_table_bed()" ><i class="icon-refresh"></i> Refresh</button>
    </div>
    <br>
    <br>
    <table id="tableBedRawat" class="table table-striped table-bordered display" style="cursor: pointer;" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Kode</th>
                <th>No Bed</th>
                <th>Aktif</th>
                <td>Kamar Rawat</td>
                <td>Kelas</td>
                <td>Ruang</td>
                <td>Status Inaktif</td>
                <td>Action</td>
            </tr>
        </thead>
        <tbody>
        </tbody>
        <tfoot>
            <tr>    
                <th>Kode</th>
                <th>No Bed</th>
                <th>Aktif</th>
                <td>Kamar Rawat</td>
                <td>Kelas</td>
                <td>Ruang</td>
                <td>Status Inaktif</td>
                <td>Action</td>
            </tr>
        </tfoot>
    </table>
</div>


<!-- modall pup up+ -->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
    </div>
</div>

<div id="modalImagePreview" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div id="imagePreview"></div>
    <div class="modal-footer">
        <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
    </div>
</div>

<!-- js ruangan start -->
<script type="text/javascript">
    var save_method_ruangan; //for save method string
    var table;

    var injnsKmrKesRuangHidden;
    var injnsKmrKesKamarHidden;

    // $.fn.dataTable.ext.search.push(
    //     function( settings, data, dataIndex ) {
    //         var min = parseInt( $('#min').val(), 10 );
    //         var max = parseInt( $('#max').val(), 10 );
    //         var age = parseFloat( data[3] ) || 0; // use data for the age column

    //         if ( ( isNaN( min ) && isNaN( max ) ) ||
    //             ( isNaN( min ) && age <= max ) ||
    //             ( min <= age   && isNaN( max ) ) ||
    //             ( min <= age   && age <= max ) )
    //         {
    //             return true;
    //         }
    //         return false;
    //     }
    // );

    var table = '';
    $(document).ready(function () {
        // JNS_PLY_INAP, array(JNS_PLY_PENUNJANG, JNS_PLY_HOMECARE)
        getSubPelayanan('<?php echo JNS_PLY_INAP; ?>');
        $('#cekSubJenisPelayanan').prop('checked', true);


        $('#kepalaRuangan').select2({width: $('#kepalaRuangan').width() + 5});
        $('#plyGedung').select2({width: $('#plyGedung').width() + 5});
        $('#satker').select2({width: $('#satker').width() + 5});
        $('#UnitInstalasi').select2({width: $('#UnitInstalasi').width() + 5});
        $('#instalasi').select2({width: $('#instalasi').width() + 5});
        $('#smf').select2({width: $('#smf').width() + 5});


        //datatables
        // table = $('#table').DataTable({ 
        //     // "processing": true, //Feature control the processing indicator.
        //     // "serverSide": true, //Feature control DataTables' server-side processing mode.
        //     "order": [], //Initial no order.

        //     // Load data for the table's content from an Ajax source
        //     "ajax": {
        //         "url": "<?php //echo site_url('master/mst_ruang/ajax_list') ?>",
        //         "type": "POST"
        //     },

        //     //Set column definition initialisation properties.
        //     "columnDefs": [
        //     { 
        //         "targets": [ -1 ], //last column
        //         "orderable": false, //set not orderable
        //     },
        //     ],

        // });
        // -----------
        table = $('#table').DataTable({
            // scrollY: true,
            // scrollX: true,
            scrollCollapse: true,
            pagingType: 'full_numbers',
            // pageLength: 20,
            // bLengthChange: false,
            bFilter: true,
            // keys: true,
            deferRender: true,
            searching: true,
            rowCallback: function (row, data, index) {
                // var page_info = table.page.info();
                // var page = page_info.page;
                // var start = page_info.start;
                // // var no = start + index + 1;
                // // $(row).find('td:eq(0)').html(no);
                // $('td', row).attr('nowrap', 'nowrap');
            }
        });

        $('#scrRuangRawat').keyup(function () {
            var min = $('#scrRuangRawat').val();
            if (table.column(1).search() !== min) {
                table
                        .column(1)
                        .search(min)
                        .draw();
            }
        });

        $("#cActive").click(function () {
            // $.fn.dataTable.ext.search.pop();
            var vActive = 'Nonaktif';
            if (document.getElementById("cActive").checked == true) {
                vActive = 'Nonaktif';
            } else {
                vActive = 'Aktif';
            }
            table
                    .column(9)
                    .search(vActive)
                    .draw();
        });

        // Event listener to the two range filtering inputs to redraw on input

        $(document).on("click", "button#btn-tambah", function () {
            toModalRuangan();

            // remove disabled properties
            clearForm('thisForm');
            enableForm('thisForm');
            $('#inputKode').prop('readonly', false);
            $("#btn-submit").prop('disabled', false);
            $("#btn-reset").prop('disabled', false);
            $("#btn-batal").prop('disabled', false);

            // set aksi
            $('#aksi').val('create');
        });

        $(document).on("click", "button#btn-batal", function () {
            clearForm('thisForm');
            disableForm('thisForm');
            $("#btn-submit").prop('disabled', true);
            $("#btn-reset").prop('disabled', true);
            $("#btn-batal").prop('disabled', true);

            $('#modal_form_ruangan').modal('hide');
        });

        $('#table tbody').on('click', 'tr', function () {
            var id = table.row(this).data();
            dataTabelAjaxKmar(id[0]);

            // console.log(id[11]);
            injnsKmrKesRuangHidden = id[11];

            $('#inKamarKodeRuangan').val(id[0]);
            $('#divTabelKamar').attr("style", "display:block");
            $('#divTabelbed').attr("style", "display:none");
        });


        $(document).on("keydown", "input,select,textarea", function (event) {
            if (event.keyCode == 13) {
                var formInput = $('#formPerusahaanIKS').find('input,select,textarea');
                var idx = formInput.index(this);
                if (idx > -1 && (idx + 1 < formInput.length)) {
                    var nextInput = formInput[idx + 1];
                    while ((nextInput.disabled || nextInput.type == "hidden") && (idx + 1 < formInput.length)) {
                        idx++;
                        nextInput = formInput[idx + 1];
                    }
                    nextInput.focus();
                }
                return false;
            }
        });


        //cek aktif
        const iaRuang = document.querySelector('#isAktif');
        iaRuang.onclick = () => {
            const result = $("#isAktif").is(':checked');
            if (result == true) {
                document.getElementById("isAktifValue").value = "1";
            } else {
                document.getElementById("isAktifValue").value = "0";
            }
        };

        //cek aktif
        const ivRuang = document.querySelector('#isViaReservasi');
        ivRuang.onclick = () => {
            const result = $("#isViaReservasi").is(':checked');
            if (result == true) {
                document.getElementById("isViaReservasiValue").value = "1";
            } else {
                document.getElementById("isViaReservasiValue").value = "0";
            }
        };



        //start rf fiture cari ruang
        $(document).on('change', '#cekSubJenisPelayanan', function () {
            if ($(this).is(':checked')) {
                $('#subJenisPelayanan').focus();
            } else {
                $('#subJenisPelayanan').val('');
            }
        });

        $(document).on('change', '#subJenisPelayanan', function () {
            if ($(this).val() !== '') {
                $('#cekSubJenisPelayanan').prop('checked', true);
                getRuangRawat($(this).val());
            } else {
                $('#cekSubJenisPelayanan, #cekRuangRawat').prop('checked', false);
                $('#ruangRawat').empty().append('<option value="">...</option>');
            }
        });

        $(document).on('change', '#cekRuangRawat', function () {
            if ($(this).is(':checked')) {
                $('#ruangRawat').focus();
            } else {
                $('#ruangRawat').val('');
            }
        });

        $(document).on('change', '#ruangRawatAktif', function () {
            if ($(this).val()) {
                $('#cekAktifDataRuang').prop('checked', true);
            } else {
                $('#cekAktifDataRuang').prop('checked', false);
            }
        });
        $(document).on('change', '#cekAktifDataRuang', function () {
            if ($(this).is(':checked')) {
                $('#ruangRawatAktif').focus();
            } else {
                $('#ruangRawatAktif').val('');
            }
        });

        $(document).on('change', '#ruangRawat', function () {
            if ($(this).val()) {
                $('#cekRuangRawat').prop('checked', true);
            } else {
                $('#cekRuangRawat').prop('checked', false);
            }
        });

        $('#btncariKamarSrc').on('click', function () {
            load_dataFilterRuang();
        });
        //end rf fiture cari ruang

    });
    //end  $(document).ready_function

    //start func fiture cari ruang
    function load_dataFilterRuang() {
        $.ajax({
            url: "<?php echo site_url('master/mst_ruang/ajax_list') ?>",
            type: 'post',
            data: $('#formFilterRuang').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $("#loading").modal('show');
                table.clear().draw();
            },
            success: function (response) {
                table.rows.add(response.data).draw();
                if (response['msg']) {
                    bootbox.alert(response['msg']);
                }
                $('#divTabelKamar').attr("style", "display:none");
            },
            complete: function () {
                $("#loading").modal('hide');
            }
        });
    }

    function getSubPelayanan(kode_pelayanan) {
        $.ajax({
            url: "<?php echo site_url('rekam_medik/lap_pasien_masuk_keluar/loadSubPoliklinik') ?>",
            data: {
                key: kode_pelayanan,
                type: ''
            },
            type: 'post',
            error: function (xhr, ajaxOptions, thrownError) {
                bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
            },
            beforeSend: function () {
                $("#subJenisPelayanan").empty();
            },
            success: function (response) {
                $("#subJenisPelayanan").append(response);
            },
            complete: function () {
            }
        });
    }
    function getRuangRawat(kode_unit) {
        $.ajax({
            url: "<?php echo site_url('rekam_medik/lap_pasien_masuk_keluar/loadRuangRawat') ?>",
            type: 'post',
            data: {
                key: kode_unit,
                type: ''
            },
            beforeSend: function () {
                $("#ruangRawat").empty();
            },
            success: function (respon) {
                $("#ruangRawat").html(respon);
            }
        });
    }


    //end func fiture cari ruang




    function toModalRuangan() {
        //clear select2 ruang
        $('#kepalaRuangan').val(null).trigger('change');
        $('#plyGedung').val(null).trigger('change');
        $('#satker').val(null).trigger('change');
        $('#UnitInstalasi').val(null).trigger('change');
        $('#instalasi').val(null).trigger('change');
        $('#smf').val(null).trigger('change');


        $('#thisForm')[0].reset(); // reset form on modals
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string
        $('#modal_form_ruangan').modal('show'); // show bootstrap modal
    }

    function editBtnRuangan(id) {
        if (id == '' || id == null) {
            alert('Pilih dahulu data yang akan diubah');
        } else {
            toModalRuangan();

            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_ruang/get_form_values'); ?>",
                data: {id: id},
                dataType: 'json',
                beforeSend: function () {
                    clearForm('thisForm');
                    enableForm('formKamarRawat');
                },
                success: function (str) {
                    $('#inputKode').val(id);
                    $('#inputNama').val(str['nama']);
                    $('#lantai').val(str['lantai']);

                    // status rawat gabungan
                    if (str['statRawatGab'] == 1) {
                        $('#statRawatGabYa').prop('checked', true);
                        $('#statRawatGabTidak').prop('checked', false);
                    } else {
                        $('#statRawatGabTidak').prop('checked', true);
                        $('#statRawatGabYa').prop('checked', false);
                    }

                    $('#isViaReservasiValue').val(str['isViaReservasi']);
                    if (str['isViaReservasi'] == 1) {
                        $('#isViaReservasi').prop('checked', true);
                    } else {
                        $('#isViaReservasi').prop('checked', false);
                    }

                    $('#plyGedung').val(str['plyGedung']);
                    $("#plyGedung").select2("val", str['plyGedung']);

                    $('#fungsiRuang').val(str['fungsiRuang']);
                    $('#instalasi').val(str['instalasi']);
                    $("#instalasi").select2("val", str['instalasi']);
                    $('#inputTelp').val(str['telp']);
                    $('#satker').val(str['satker']);
                    $("#satker").select2("val", str['satker']);

                    $('#kepalaRuangan').val(str['kepalaRuangan']);
                    $("#kepalaRuangan").select2("val", str['kepalaRuangan']);

                    $('#smf').val(str['smf']);
                    $("#smf").select2("val", str['smf']);

                    $('#jmlBedSk').val(str['jmlBedSk']);
                    $('#noSk').val(str['noSk']);

                    // isaktif
                    $('#isAktifValue').val(str['isaktif']);
                    if (str.isaktif == 1) {
                        $('#isAktif').prop('checked', true);
                    } else {
                        $('#isAktif').prop('checked', false);
                    }

                    $('#inputLabel').val(str['inputLabel']);
                    $('#UnitInstalasi').val(str['UnitInstalasi']);
                    $("#UnitInstalasi").select2("val", str['UnitInstalasi']);

                    if (str['isFastTrack'] == 1) {
                        $('#isFastTrack').prop('checked', true);
                        $('#IsNonFastTrack').prop('checked', false);
                    } else {
                        $('#isFastTrack').prop('checked', false);
                        $('#IsNonFastTrack').prop('checked', true);
                    }

                    if (str['isInfeksius'] == 1) {
                        $('#isInfeksius').prop('checked', true);
                        $('#isNonInfeksius').prop('checked', false);
                    } else {
                        $('#isInfeksius').prop('checked', false);
                        $('#isNonInfeksius').prop('checked', true);
                    }

                    if (str['isTitip'] == 1) {
                        $('#isTitip').prop('checked', true);
                        $('#isNonTitip').prop('checked', false);
                    } else {
                        $('#isTitip').prop('checked', false);
                        $('#isNonTitip').prop('checked', true);
                    }

                    if (str['isAirbone'] == 1) {
                        $('#isAirbone').prop('checked', true);
                        $('#isNonAirbone').prop('checked', false);
                    } else {
                        $('#isAirbone').prop('checked', false);
                        $('#isNonAirbone').prop('checked', true);
                    }
                    $('#jnsKmrKesRuang').val(str['jnsKmrKesRuang']);


                    $('#btn-submit, #btn-reset, #btn-batal').prop('disabled', false);
                    $('#inputKode').prop('readonly', true);
                    enableForm('thisForm');

                    // set aksi
                    $('#aksi').val('update');
                }
            });
        }
    }

    function hapusBtnRuangan(id) {
        if (id == '' || id == null) {
            alert('Pilih dahulu data yang akan dihapus');
        } else {
            if (confirm('anda yakin ingin menghapus data ini?')) {
                $.ajax
                        ({
                            type: 'post',
                            data: {id: id},
                            url: "<?php echo site_url('master/mst_ruang/del'); ?>",
                            beforeSend: function () {
                                $('#loading').modal('show');
                            },
                            success: function ()
                            {
                                // alert('data berhasil dihapus');
                                reload_tabl_ruangan();
                                $('#loading').modal('hide');
                                toastr.success("data berhasil dihapus");
                                $('#divTabelKamar').attr("style", "display:none");
                                showDropdownKamarRawatBedJS();
                            },
                            complete: function (xhr) {
                                $('#loading').modal('hide');
                            }
                        });
            }
        }
    }

    function save_ruangan() {
        $('#btn-submit').text('saving...'); //change button text
        $('#btn-submit').attr('disabled', true); //set button disable 

        // ajax adding data to database
        $.ajax({
            url: "<?php echo site_url('master/mst_ruang/ajax_save_ruangan') ?>",
            type: "POST",
            data: $('#thisForm').serialize(),
            dataType: "JSON",
            success: function (data)
            {
                if (data.status) //if success close modal and reload ajax table
                {
                    if (data.status_creat == 3) {
                        alert('Kode ruangan Sudah dipakai');
                        toastr.warning("Kode ruangan Sudah dipakai");
                        $('#btn-submit').attr('disabled', false);

                    } else {
                        reload_tabl_ruangan();
                        clearForm('thisForm');
                        disableForm('thisForm');
                        // location.reload();
                        $('#btn-submit, #btn-reset, #btn-batal').prop('disabled', true);
                        // alert('data berhasil di simpan');
                        $('#modal_form_ruangan').modal('hide');
                        showDropdownRefRuangJS();
                        showDropdownKamarRawatBedJS();

                        toastr.success("Data berhasil disimpan");
                        $('#divTabelKamar').attr("style", "display:none");
                    }
                } else
                {
                    for (var i = 0; i < data.inputerror.length; i++)
                    {
                        $('[name="' + data.inputerror[i] + '"]').parent().parent().addClass('has-error'); //select parent twice to select div form-group class and add has-error class
                        $('[name="' + data.inputerror[i] + '"]').next().text(data.error_string[i]); //select span help-block class set text error string
                    }
                    $('#btn-submit').attr('disabled', false);
                }
                $('#btn-submit').text('save'); //change button text
            },
            error: function (jqXHR, textStatus, errorThrown)
            {
                // console.log(jqXHR, textStatus, errorThrown);
                toastr.error("Error adding, kode kamar sudah terpakai");
                // alert('Error adding, kode kamar sudah terpakai');
                $('#btn-submit').text('save'); //change button text
                $('#btn-submit').attr('disabled', false); //set button enable 
            }
        });
    }

    function reload_tabl_ruangan() {
        // table.ajax.reload(null,false);
        // table.clear().draw();
        load_dataFilterRuang();
    }

    // window.onload = disableForm('thisForm');
</script>
<!-- js ruangan end -->

<!-- Fungsion js support -->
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
        removeError();
        $("input:radio").removeAttr("checked");
        var group = document.getElementById(id);
        for (var i = 0; i < group.elements.length; i++) {
            if ('submit' != group.elements[i].type && 'reset' != group.elements[i].type && 'radio' != group.elements[i].type) {
                group.elements[i].checked = false;
                group.elements[i].value = '';
                group.elements[i].selectedIndex = 0;
            }
        }
    }
</script>
<!-- End Fungsion js support -->
<!-- ================================================ -->

<!-- Bootstrap modal Kamar -->
<div class="modal fade modal-xl" role="dialog" id="modal_form_kamar" role="dialog">
    <div class="modal-dialog"  role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h3>Master Kamar Form</h3>
                <input type="hidden" id="inKamarKodeRuangan" nama="inKamarKodeRuangan">
            </div>
            <div class="modal-body form">
                <form action="#"  class="well form-horizontal" name="formKamarRawat" method="post" id="formKamarRawat" enctype="multipart/form-data">
                    <div class="row-fluid">
                        <div class="span4">
                            <div class="control-group">
                                <label class="control-label" for="inputKode">Kode</label>
                                <div class="controls">
                                    <input type="hidden" id="aksiKamar" name="aksiKamar" disabled>
                                    <input type="text" id="inputKodeKamar" name="kodeKamar" placeholder="" disabled required style="width:187px;">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="inputNamaKamar">Nama</label>
                                <div class="controls">
                                    <input type="text" id="inputNamaKamar" name="namaKamar" placeholder="" disabled required style="width:187px;">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="isAktif">Aktif</label>
                                <div class="controls" id="pakker">
                                    <input type="checkbox" value="1" name="isAktifKamar" id="isAktifKamar" disabled>
                                    <input type="hidden" name="isAktifKamarValue" id="isAktifKamarValue" disabled>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="inputRefKelas">Kelas</label>
                                <div class="controls">
<?php showDropdownRefKelas('name="refkelas" id="inputRefKelas"'); ?>
                                    <!-- <select name="refkelas" id="inputRefKelas">
                                    <?php
                                    // echo '<option value=" ">...</option>';
                                    // foreach ($list_refkelas->result() as $row) {
                                    //     echo '<option value="' . $row->RKLS_KODE . '">' . $row->RKLS_NAMA . '</option>';
                                    // }
                                    ?>
                                    </select> -->
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="inputRefRuang">Ruang</label>
                                <div class="controls" id="divInputRefRuang">
<?php //showDropdownRefRuang('name="refruang" id="inputRefRuang"');  ?>
                                    <select name="refruang" id="inputRefRuang">
                                        <option value=" ">...</option>

                                    </select>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="slctCaraBayar">Cara Bayar</label>
                                <div class="controls">
                                    <select name="slctCaraBayar" id="slctCaraBayar">
<?php showDropdownRefCaraBayar(); ?>
                                    </select>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="slctJenisBayar">Jenis Bayar</label>
                                <div class="controls">
                                    <select name="slctJenisBayar" id="slctJenisBayar">
                                        <option value="">...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="slctPaketJaminan">Paket Jaminan</label>
                                <div class="controls">
                                    <select name="slctPaketJaminan" id="slctPaketJaminan">
                                        <option value="">...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="inputStatusInaktif">Status Inaktif</label>
                                <div class="controls">
<?php showDropdownRefStatusInaktif('name="statusinaktifKamar" id="statusinaktifKamar"'); ?>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="fungsiRuangJenisKamarKes">Jenis Kamar kemenkes</label>
                                <div class="controls">
<?php showDropdownJnsKmrKesRuang('name="jnsKmrKesKamar" id="jnsKmrKesKamar"'); ?> 
                                </div>
                            </div>
                        </div>
                        <div class="span4">
                            <div class="control-group">
                                <label class="control-label" for="gender">Gender</label>
                                <div class="controls">
                                    <select id="inputGenderKamar" name="genderKamar">
                                        <option value="A">All</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="inputJmlBed">Jumlah Bed</label>
                                <div class="controls">
                                    <input type="number" min=0 id="inputJmlBedKamar" name="inputJmlBedKamar" disabled >
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="refKelas">Kelas Lain</label>
                                <div class="controls">
<?php showDropdownREFKelasLain(); ?>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="usia">Usia</label>
                                <div class="controls">
                                    <select id="inputUsiaKamar" name="inputUsiaKamar">
                                        <option value="A">All</option>
                                        <option value="D">Dewasa</option>
                                        <option value="A2">Anak-Anak</option>
                                    </select>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="keteranganKamar">Keteragan Kamar</label>
                                <div class="controls">
                                    <textarea type="text" id="keteranganKamar"  rows="3" maxlength="100" name="keteranganKamar" disabled></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="span4">
                            <div class="control-group">
                                <label class="control-label" for="SMF">SMF</label>
                                <div class="controls">
<?php showDropdownMultiSMF('name="inputMultiSMFKamar[]" id="inputMultiSMFKamar" multiple="multiple" style="width:200px; height:75px;"'); ?>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="fungsiRuang">Fungsi Ruangan</label>
                                <div class="controls">
<?php showDropdownFungsiRuang('name="fungsiRuangkamar" id="fungsiRuangkamar"'); ?>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="isInfeksiusKamar">Infeksius</label>
                                <div class="controls">
                                    <input type="radio" name="isInfeksiusKamar" id="isInfeksiusKamar" disabled value="1" disabled/>Ya
                                    <input type="radio" name="isInfeksiusKamar" id="isNonInfeksiusKamar" disabled value="0"disabled/>Tidak
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="isAirboneKamar">Airbone</label>
                                <div class="controls">
                                    <input type="radio" name="isAirboneKamar" id="isAirboneKamar" disabled value="1" disabled/>Ya
                                    <input type="radio" name="isAirboneKamar" id="isNonAirboneKamar" disabled value="0"disabled/>Tidak
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="isTekananNegatifKamar">Tekanan Negatif</label>
                                <div class="controls">
                                    <input type="radio" name="isTekananNegatifKamar" id="isTekananNegatifKamar" disabled value="1" disabled/>Ya
                                    <input type="radio" name="isTekananNegatifKamar" id="isNonTekananNegatifKmar" disabled value="0"disabled/>Tidak
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="isVentilitatorKamar">Ada Ventilitator</label>
                                <div class="controls">
                                    <input type="radio" name="isVentilitatorKamar" id="isVentilitatorKamar" disabled value="1" disabled/>Ya
                                    <input type="radio" name="isVentilitatorKamar" id="isNonVentilitatorKamar" disabled value="0"disabled/>Tidak
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="fasilitasKamar">Fasilitas Kamar</label>
                                <div class="controls">
                                    <textarea type="text" rows="3" maxlength="100"  name="fasilitasKamar" id="fasilitasKamar" disabled></textarea>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="GambarKamar">Foto kamar</label>
                                <div class="controls">
                                    <input type="hidden" id="kamarGambarHidden" name="kamarGambarHidden" placeholder="data image hidden">
                                    <!-- <input type="file" name="kamarGambar" id="kamarGambar" accept="image/png,image/gif,image/jpeg,image/jpg" disabled > -->
                                    <input type="file" name="kamarGambar" id="kamarGambar" disabled >
                                    <img id="imgKamarGambar" width="500" height="333">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row-fluid">
                        <div class="offset5">
                            <button type="submit"  id="btn-submit-kamar" class="btn btn-success" disabled>Simpan</button>
                            <!-- <button type="button"  id="btn-submit-kamar"   onclick="save_kamar()" class="btn btn-success" disabled>Simpan</button> -->
                            <button type="reset" class="btn" id="btn-reset-kamar" onclick="empitySelectBayarkerja()" disabled>Reset</button>
                            <button type="button" class="btn btn-danger" id="btn-batal-kamar" disabled>Batal</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


<!-- // js kamar rawat start -->
<script type="text/javascript">

    window.onload = disableForm('formKamarRawat');
    var save_method_kamar; //for save method string
    var tableKamarRawat;


    $(document).ready(function () {
        showDropdownRefRuangJS();

        $('#inputRefKelas').select2({width: $('#inputRefKelas').width() + 5});
        $('#inputRefRuang').select2({width: $('#inputRefRuang').width() + 5});


        $(document).on("click", "button#btn-tambah-kamar", function () {
            toModalKamar();

            // remove disabled properties
            empitySelectBayarkerja();
            clearForm('formKamarRawat');
            enableForm('formKamarRawat');

            $('#inputKodeKamar').prop('readonly', false);
            $("#btn-submit-kamar").prop('disabled', false);
            $("#btn-reset-kamar").prop('disabled', false);
            $("#btn-batal-kamar").prop('disabled', false);

            $("#imgKamarGambar").attr("src", "");
            document.getElementById("slctJenisBayar").value = "";

            var inR = document.getElementById("inKamarKodeRuangan").value;
            $('#inputRefRuang').val(inR);
            $("#inputRefRuang").select2("val", inR);

            $('#jnsKmrKesKamar').val(injnsKmrKesRuangHidden);

            // set aksi
            save_method_kamar = 'add';
            $('#aksiKamar').val('create');
        });

        $(document).on("click", "button#btn-batal-kamar", function () {
            default_form_kamar();
            empitySelectBayarkerja();
            clearForm('formKamarRawat');
            disableForm('formKamarRawat');
            $("#btn-submit-kamar").prop('disabled', true);
            $("#btn-reset-kamar").prop('disabled', true);
            $("#btn-batal-kamar").prop('disabled', true);

            $('#modal_form_kamar').modal('hide');
        });

        $('#tableKamarRawat tbody').on('click', 'tr', function () {
            $('#divTabelbed').attr("style", "display:block");

            var id = tableKamarRawat.row(this).data();
            dataTabelAjaxBed(id[0]);

            injnsKmrKesKamarHidden = id[9];
            $('#inBedKodeKamar').val(id[0]);
        });

        //cek aktif
        const cb = document.querySelector('#isAktifKamar');
        cb.onclick = () => {
            const result = $("#isAktifKamar").is(':checked');
            if (result == true) {
                document.getElementById("isAktifKamarValue").value = "1";
            } else {
                document.getElementById("isAktifKamarValue").value = "0";
            }
        };

        $(document).on('change', '#slctCaraBayar', function () {
            var kode_cara_bayar = $(this).val();
            load_data_jenis_bayar(kode_cara_bayar);
        });

        $(document).on('change', '#slctJenisBayar', function () {
            var kode_jenis_bayar = $(this).val();
            load_data_paket_jaminan(kode_jenis_bayar);
        });

        $('#formKamarRawat').submit(function (e) {

            $('#loading').modal('show');
            $('#btn-submit-kamar').text('saving...'); //change button text
            $('#btn-submit-kamar').attr('disabled', true); //set button disable 

            // return new Promise(function(resolve, reject) {
            // ajax adding data to database
            e.preventDefault();
            $.ajax({
                url: "<?php echo site_url('master/mst_ruang/ajax_save_kamar') ?>",
                type: "post",
                data: new FormData(this),
                dataType: "JSON",
                processData: false,
                contentType: false,
                cache: false,
                async: false,
                beforeSend: function () {
                    $('#loading').modal('show');
                },

                success: function (data)
                {
                    $('#loading').modal('hide');
                    if (data.status) //if success close modal and reload ajax table
                    {
                        if (data.status_creat == 3) {
                            alert('Kode kamar Sudah dipakai');
                            toastr.warning("Kode kamar Sudah dipakai");
                            $('#btn-submit-kamar').attr('disabled', false);

                        } else {
                            reload_table_kamar();
                            clearForm('formKamarRawat');
                            empitySelectBayarkerja();
                            // location.reload();
                            // alert('data berhasil di simpan');
                            toastr.success("File berhasil disimpan");

                            $('#btn-submit-kamar, #btn-reset-kamar, #btn-batal-kamar').prop('disabled', true);
                            $('#modal_form_kamar').modal('hide');
                            toastr.success("data berhasil disimpan");
                            $('#divTabelbed').attr("style", "display:none");
                            showDropdownRefRuangJS();
                            showDropdownKamarRawatBedJS();
                        }
                    } else {
                        for (var i = 0; i < data.inputerror.length; i++)
                        {
                            $('[name="' + data.inputerror[i] + '"]').parent().parent().addClass('has-error'); //select parent twice to select div form-group class and add has-error class
                            $('[name="' + data.inputerror[i] + '"]').next().text(data.error_string[i]); //select span help-block class set text error string
                        }
                    }
                    $('#btn-submit-kamar').text('save'); //change button text                
                },
                complete: function (xhr) {
                    $('#loading').modal('hide');
                },
                error: function (jqXHR, textStatus, errorThrown)
                {
                    // console.log(jqXHR, textStatus, errorThrown);
                    toastr.error("Error adding / update data");
                    // alert('Error adding / update data');
                    $('#loading').modal('hide');
                    $('#btn-submit-kamar').text('save'); //change button text
                    $('#btn-submit-kamar').attr('disabled', false); //set button enable 
                }
            });
        });

    });

    function showDropdownRefRuangJS() {
        $.ajax({
            url: "<?php echo site_url('master/mst_ruang/getShowDropdownRefRuangJS'); ?>",
            method: "POST",
            async: true,
            dataType: 'json',
            success: function (data) {
                var html = '';
                var i;
                $('select[name="refruang"]').empty();
                for (i = 0; i < data.length; i++) {
                    html += '<option value=' + data[i].MSR_KODE + '>' + data[i].MSR_NAMA + '</option>';
                }
                $('#inputRefRuang').html(html);
            }
        });
        return false;
    }


    function toModalKamar() {
        $('#inputRefKelas').val(null).trigger('change');
        $('#inputRefRuang').val(null).trigger('change');

        $('#formKamarRawat')[0].reset(); // reset form on modals
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string
        $('#modal_form_kamar').modal('show'); // show bootstrap modal
    }

    function editBtnKamar(id) {
        if (id == '' || id == null) {
            alert('Pilih dahulu data yang akan diubah');
        } else {
            toModalKamar();
            $.ajax({
                type: "post",
                url: "<?php echo site_url('master/mst_ruang/get_form_values_kamar'); ?>",
                data: {id: id},
                dataType: 'json',
                beforeSend: function () {
                    clearForm('formKamarRawat');
                },
                success: function (str) {
                    default_form_kamar();

                    $('#inputKodeKamar').val(id);
                    $('#inputNamaKamar').val(str['namaKamar']);
                    $('#isAktifKamarValue').val(str['isAktifKamar']);
                    if (parseInt(str.isAktifKamar) === 1) {
                        $('#isAktifKamar').prop('checked', true);
                    }
                    $('#inputRefKelas').val(str['refkelas']);
                    $("#inputRefKelas").select2("val", str['refkelas']);

                    $('#inputRefRuang').val(str['refruang']);
                    $("#inputRefRuang").select2("val", str['refruang']);

                    $('#statusinaktifKamar').val(str['statusinaktifKamar']);
                    $('#inputGenderKamar').val(str['genderKamar']);
                    $('#inputJmlBedKamar').val(str['inputJmlBedKamar']);

                    $('#inputREFKelasLain').val(str['inputREFKelasLain']);
                    $('#inputUsiaKamar').val(str['inputUsiaKamar']);
                    $('#keteranganKamar').val(str['keteranganKamar']);

                    $('#inputMultiSMFKamar').val(str['inputMultiSMFKamar']);
                    $('#fungsiRuangkamar').val(str['fungsiRuangkamar']);

                    if (str['isInfeksiusKamar'] == 1) {
                        $('#isInfeksiusKamar').prop('checked', true);
                        $('#isNonInfeksiusKamar').prop('checked', false);
                    } else {
                        $('#isInfeksiusKamar').prop('checked', false);
                        $('#isNonInfeksiusKamar').prop('checked', true);
                    }
                    if (str['isAirboneKamar'] == 1) {
                        $('#isAirboneKamar').prop('checked', true);
                        $('#isNonAirboneKamar').prop('checked', false);
                    } else {
                        $('#isAirboneKamar').prop('checked', false);
                        $('#isNonAirboneKamar').prop('checked', true);
                    }
                    if (str['isTekananNegatifKamar'] == 1) {
                        $('#isTekananNegatifKamar').prop('checked', true);
                        $('#isNonTekananNegatifKmar').prop('checked', false);
                    } else {
                        $('#isTekananNegatifKamar').prop('checked', false);
                        $('#isNonTekananNegatifKmar').prop('checked', true);
                    }
                    if (str['isVentilitatorKamar'] == 1) {
                        $('#isVentilitatorKamar').prop('checked', true);
                        $('#isNonVentilitatorKamar').prop('checked', false);
                    } else {
                        $('#isVentilitatorKamar').prop('checked', false);
                        $('#isNonVentilitatorKamar').prop('checked', true);
                    }

                    $('#fasilitasKamar').val(str['fasilitasKamar']);
                    $('#kamarGambarHidden').val(str['imgKamarGambar']);
                    if (str['imgKamarGambar'] == null || str['imgKamarGambar'] == '') {
                        // document.getElementById("imgKamarGambar").src = '';
                        $("#imgKamarGambar").attr("src", "");
                    } else {
                        $("#imgKamarGambar").attr("src", "<?php echo base_url('index.php/master/mst_ruang/show_file/'); ?>" + str['imgKamarGambar']);
                        // document.getElementById("imgKamarGambar").src = '<?php //echo base_url('index.php/master/mst_ruang/show_file');  ?>/'+str['imgKamarGambar'];
                    }

                    $('#jnsKmrKesKamar').val(str['jnsKmrKesKamar']);


                    $('#slctCaraBayar').val(str['slctCaraBayar']);
                    load_data_jenis_bayar(str['slctCaraBayar'], str['slctJenisBayar'], str['slctPaketJaminan']);

                    // $('#btn-ubah-kamar, #btn-hapus-kamar').prop('disabled', false);
                    $('#btn-submit-kamar, #btn-reset-kamar, #btn-batal-kamar').prop('disabled', false);
                    $('#inputKodeKamar').prop('readonly', true);
                    enableForm('formKamarRawat');

                    // set aksi
                    $('#aksiKamar').val('update');

                },
                error: function (jqXHR, textStatus, errorThrown)
                {
                    toastr.error("Error get data from ajax");
                    // alert('Error get data from ajax');
                }
            });

        }
    }

    function hapusBtnKamar(id) {
        if (id == '' || id == null) {
            alert('Pilih dahulu data yang akan dihapus');
        } else {
            if (confirm('anda yakin ingin menghapus data ini?')) {
                $.ajax
                        ({
                            type: 'post',
                            data: {id: id},
                            dataType: 'json',
                            url: "<?php echo site_url('master/mst_ruang/del_kamar'); ?>",
                            beforeSend: function () {
                                $('#loading').modal('show');
                            },
                            success: function (data)
                            {
                                if (data.status.status == 1 || data.status == 1) {
                                    // alert('data berhasil dihapus');
                                    reload_table_kamar();
                                    default_form_kamar();
                                    clearForm('formKamarRawat');
                                    empitySelectBayarkerja();
                                    showDropdownKamarRawatBedJS()
                                    toastr.success("Data berhasil di hapus");
                                    $('#divTabelbed').attr("style", "display:none");
                                } else {
                                    alert(data.status.exc + "\n" + data.status.msg);
                                }
                                $('#loading').modal('hide');
                            },
                            complete: function (xhr) {
                                $('#loading').modal('hide');
                            },
                            error: function (jqXHR, textStatus, errorThrown)
                            {
                                $('#loading').modal('hide');
                                // console.log(jqXHR, textStatus, errorThrown)
                                toastr.error("Error get data from ajax");
                                alert('Error get data from ajax');
                            }
                        });
            }
        }
    }

    function save_kamar2() {
        $('#loading').modal('show');
    }

    function save_kamar()
    {
        $('#btn-submit-kamar').text('saving...'); //change button text
        $('#btn-submit-kamar').attr('disabled', true); //set button disable 

        // ajax adding data to database
        $.ajax({
            url: "<?php echo site_url('master/mst_ruang/ajax_save_kamar') ?>",
            type: "POST",
            data: $('#formKamarRawat').serialize(),
            dataType: "JSON",
            success: function (data)
            {
                if (data.status) //if success close modal and reload ajax table
                {
                    if (data.status_creat == 3) {
                        alert('Kode kamar Sudah dipakai');
                        toastr.warning("Kode kamar Sudah dipakai");
                        $('#btn-submit-kamar').attr('disabled', false);

                    } else {
                        reload_table_kamar();
                        clearForm('formKamarRawat');
                        empitySelectBayarkerja();
                        // alert('data berhasil di simpan');
                        toastr.success("Data berhasil di simpan");
                        $('#btn-submit-kamar, #btn-reset-kamar, #btn-batal-kamar').prop('disabled', true);
                        $('#modal_form_kamar').modal('hide');
                        showDropdownKamarRawatBedJS();
                        $('#divTabelbed').attr("style", "display:none");
                    }
                } else
                {
                    for (var i = 0; i < data.inputerror.length; i++)
                    {
                        $('[name="' + data.inputerror[i] + '"]').parent().parent().addClass('has-error'); //select parent twice to select div form-group class and add has-error class
                        $('[name="' + data.inputerror[i] + '"]').next().text(data.error_string[i]); //select span help-block class set text error string
                    }
                }
                $('#btn-submit-kamar').text('save'); //change button text                
            },
            error: function (jqXHR, textStatus, errorThrown)
            {
                // console.log(jqXHR, textStatus, errorThrown);
                toastr.error("Error adding / update data");
                // alert('Error adding / update data');
                $('#btn-submit-kamar').text('save'); //change button text
                $('#btn-submit-kamar').attr('disabled', false); //set button enable 
            }
        });
    }

    function dataTabelAjaxKmar(id) {
        tableKamarRawat = $('#tableKamarRawat').DataTable({
            "destroy": true,
            "processing": true,
            "serverSide": true,
            "order": [],

            "ajax": {
                "url": "<?php echo site_url('master/mst_ruang/ajax_list_kamar') ?>",
                "data": {id: id},
                "type": "POST"
            },

            "columnDefs": [
                {
                    "targets": [-1],
                    "orderable": false,
                },
            ],
        });
    }

    function load_data_jenis_bayar(kode_cara_bayar, kode_jenis_bayar, kode_paket_jaminan) {
        $('#slctJenisBayar, #slctPaketJaminan').empty();
        if (kode_cara_bayar) {
            $.ajax({
                type: 'POST',
                url: "<?php echo site_url('master/mst_ruang/loadDataRefCaraBayar') ?>",
                data: {
                    kode_parent: kode_cara_bayar
                },
                dataType: 'json',
                error: function (xhr, ajaxOptions, thrownError) {
                    bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
                },
                beforeSend: function () {

                },
                success: function (response) {
                    var data = '';
                    var count_data = response['data'].length;
                    if (count_data > 1 || count_data === 0) {
                        data += '<option value="">...</option>';
                    }
                    if (count_data > 0) {
                        $.each(response['data'], function (index, value) {
                            data += '<option value="' + value.KODE_CARA_BAYAR + '">' + value.NAMA_CARA_BAYAR + '</option>';
                        });
                    }
                    $('#slctJenisBayar').append(data);
                    if (typeof kode_jenis_bayar !== 'undefined' && kode_jenis_bayar !== '') {
                        $('#slctJenisBayar').val(kode_jenis_bayar);
                        load_data_paket_jaminan(kode_jenis_bayar, kode_paket_jaminan);
                    } else if (count_data === 1) {
                        $('#slctJenisBayar').change();
                    } else {
                        $('#slctPaketJaminan').append('<option value="">...</option>');
                    }
                },
                complete: function () {
                }
            });
        } else {
            $('#slctJenisBayar, #slctPaketJaminan').append('<option value="">...</option>');
        }
    }

    function load_data_paket_jaminan(kode_jenis_bayar, kode_paket_jaminan) {
        $('#slctPaketJaminan').empty();
        if (kode_jenis_bayar) {
            $.ajax({
                type: 'POST',
                url: "<?php echo site_url('master/mst_ruang/loadDataRefCaraBayar') ?>",
                data: {
                    kode_parent: kode_jenis_bayar
                },
                dataType: 'json',
                error: function (xhr, ajaxOptions, thrownError) {
                    bootbox.alert('Kesalahan belum teridentifikasi, silahkan refresh halaman');
                },
                beforeSend: function () {

                },
                success: function (response) {
                    var data = '';
                    var count_data = response['data'].length;
                    if (count_data > 1 || count_data === 0) {
                        data += '<option value="">...</option>';
                    }
                    if (count_data > 0) {
                        $.each(response['data'], function (index, value) {
                            data += '<option value="' + value.KODE_CARA_BAYAR + '">' + value.NAMA_CARA_BAYAR + '</option>';
                        });
                    }
                    $('#slctPaketJaminan').append(data);
                    if (typeof kode_paket_jaminan !== 'undefined' && kode_paket_jaminan !== '') {
                        $('#slctPaketJaminan').val(kode_paket_jaminan);
                    }
                },
                complete: function () {
                }
            });
        } else {
            $('#slctPaketJaminan').append('<option value="">...</option>');
        }
    }

    function disable_form(id, exclude_id) {
        if (id) {
            if (exclude_id !== undefined) {
                exclude_id = '[id=' + exclude_id + ']';
            } else {
                exclude_id = '';
            }
            $('input,select,textarea,button', '#' + id).not(exclude_id).each(function (i) {
                $(this).prop('disabled', true);
            });
        }
    }

    function reload_table_kamar() {
        tableKamarRawat.ajax.reload(null, false);
    }

    function disable_form(id, exclude_id) {
        if (id) {
            if (exclude_id !== undefined) {
                exclude_id = '[id=' + exclude_id + ']';
            } else {
                exclude_id = '';
            }
            $('input,select,textarea,button', '#' + id).not(exclude_id).each(function (i) {
                $(this).prop('disabled', true);
            });
        }
    }

    function enable_form(id, exclude_id) {
        if (id) {
            if (exclude_id !== undefined) {
                exclude_id = '[id=' + exclude_id + ']';
            } else {
                exclude_id = '';
            }
            $('input,select,textarea,button', '#' + id).not(exclude_id).each(function (i) {
                $(this).prop('disabled', false);
            });
        }
    }

    function empitySelectBayarkerja() {
        $("#slctPaketJaminan").empty();
        // $("#slctPaketJaminan").empty();
    }

    function default_form_kamar() {
        clearForm('formKamarRawat');
        disableForm('formKamarRawat');
        $("#btn-submit-kamar").prop('disabled', true);
        $("#btn-reset-kamar").prop('disabled', true);
        $("#btn-batal-kamar").prop('disabled', true);
    }
</script>


<!-- Bootstrap modal bed -->
<div class="modal fade modal-xl" role="dialog" id="modal_form_bed" role="dialog">
    <div class="modal-dialog"  role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h3>Master Kasur Rawat Form</h3>
                <input type="hidden" id="inBedKodeKamar" nama="inBedKodeKamar">
            </div>
            <div class="modal-body form">
                <form action="#"  class="well form-horizontal" name="formBedRawat" method="post" id="formBedRawat">
                    <div class="row-fluid">
                        <div class="span6">
                            <div class="control-group">
                                <label class="control-label" for="inputKodeBed">Kode</label>
                                <div class="controls">
                                    <input type="hidden" id="aksiBed" name="aksiBed" disabled>
                                    <input type="text" id="inputKodeBed" name="kodeBed" placeholder="" disabled required>
                                    <i class="icon-asterisk"></i>
                                    <span class="help-block"></span>                             
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="noBed">No Bed</label>
                                <div class="controls">
                                    <input type="text" id="inputNoBed" name="noBed" placeholder="" disabled required>
                                    <i class="icon-asterisk"></i>
                                    <span class="help-block"></span>                           
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="isAktif">Aktif</label>
                                <div class="controls">
                                    <input type="hidden" name="isAktifBedValue" id="inputIsAktifBedValue" disabled>
                                    <input type="checkbox" name="isAktifBed" id="inputIsAktifBed" disabled>
                                </div>
                            </div>


                        </div>
                        <div class="span6">
                            <div class="control-group">
                                <label class="control-label" for="inputKamarRawat">Kamar Rawat</label>
                                <div class="controls">
<?php //showDropdownKamarRawatBed('name="kamarrawatBed" id="inputKamarRawatBed"');  ?>
                                    <select name="kamarrawatBed" id="inputKamarRawatBed">
                                        <option value=" ">...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="fungsiRuangJenisKamarKesBed">Jenis Kamar kemenkes</label>
                                <div class="controls">
<?php showDropdownJnsKmrKesRuang('name="jnsKmrKesBed" id="jnsKmrKesBed"'); ?> 
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="inputStatusInaktif">Status Inaktif</label>
                                <div class="controls">
<?php showDropdownRefStatusInaktif('name="statusinaktifBed" id="inputStatusInaktifBed"'); ?>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="row-fluid">
                        <div class="control-group">
                            <br>
                            <div class="controls">
                                <button type="button" class="btn btn-success" id="btn-submit-bed" onclick="save_bed()" disabled>Simpan</button>
                                <button type="reset" class="btn" id="btn-reset-bed" disabled>Reset</button>
                                <button type="reset" class="btn btn-danger" id="btn-batal-bed" disabled>Batal</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


<script type="text/javascript">

    function dataTabelAjaxBed(id) {
        tableBedRawat = $('#tableBedRawat').DataTable({
            "destroy": true,
            "processing": true,
            "serverSide": true,
            "order": [],

            "ajax": {
                "url": "<?php echo site_url('master/mst_ruang/ajax_list_Bed') ?>",
                "data": {id: id},
                "type": "POST"
            },

            "columnDefs": [
                {
                    "targets": [-1],
                    "orderable": false,
                },
            ],
        });
    }

    function reload_table_bed() {
        tableBedRawat.ajax.reload(null, false);
    }

    window.onload = disableForm('formBedRawat');
    var save_method_bed; //for save method string
    var tableBedRawat;

    $(document).ready(function () {
        showDropdownKamarRawatBedJS();
        $('#inputKamarRawatBed').select2({width: $('#inputKamarRawatBed').width() + 5});


        $(document).on("click", "button#btn-tambah-bed", function () {
            toModalBed();
            // remove disabled properties
            clearForm('formBedRawat');
            enableForm('formBedRawat');

            $('#inputKodeBed').prop('readonly', false);
            $("#btn-submit-bed").prop('disabled', false);
            $("#btn-reset-bed").prop('disabled', false);
            $("#btn-batal-bed").prop('disabled', false);

            var xidBed = document.getElementById("inBedKodeKamar").value;
            $('#inputKamarRawatBed').val(xidBed);
            $("#inputKamarRawatBed").select2("val", xidBed);

            $('#jnsKmrKesBed').val(injnsKmrKesKamarHidden);
            // set aksi
            save_method_bed = 'add';
            $('#aksiBed').val('create');
        });

        // $('#plyGedung').select2({
        //     width: $('#plyGedung').width() + 5
        // });

        $(document).on("click", "button#btn-batal-bed", function () {
            // default_form_kamar();
            clearForm('formBedRawat');
            disableForm('formBedRawat');
            $("#btn-submit-bed").prop('disabled', true);
            $("#btn-reset-bed").prop('disabled', true);
            $("#btn-batal-bed").prop('disabled', true);

            $('#modal_form_bed').modal('hide');
        });

        $(document).on("click", "button#btn-reset-bed", function () {
            clearForm('formBedRawat');
        });

        //cek aktif
        const cb = document.querySelector('#inputIsAktifBed');
        cb.onclick = () => {
            const result = $("#inputIsAktifBed").is(':checked');
            if (result == true) {
                document.getElementById("inputIsAktifBedValue").value = "1";
            } else {
                document.getElementById("inputIsAktifBedValue").value = "0";
            }
        };

        // $('#inputKamarRawatBed').select2({
        //     width: $('#inputKamarRawatBed').width() + 5
        // });


        // end redyFunction
    });

    function showDropdownKamarRawatBedJS() {
        $.ajax({
            url: "<?php echo site_url('master/mst_ruang/getShowDropdownKamarRawatBedJS'); ?>",
            method: "POST",
            async: true,
            dataType: 'json',
            success: function (data) {
                var html = '';
                var i;
                $('select[name="kamarrawatBed"]').empty();
                for (i = 0; i < data.length; i++) {
                    html += '<option value=' + data[i].MKRWT_KODE + '>' + data[i].NAMA + '</option>';
                }
                $('#inputKamarRawatBed').html(html);
            }
        });
        return false;
    }

    function editBtnBed(id) {

        toModalBed();
        $.ajax({
            type: "post",
            url: "<?php echo site_url('master/mst_ruang/get_form_values_bed'); ?>",
            data: {id: id},
            dataType: 'json',
            beforeSend: function () {
                clearForm('formBedRawat');
            },
            success: function (str) {
                // default_form_kamar();
                $('#inputKodeBed').val(id);
                $('#inputNoBed').val(str['noBed']);
                $('#inputIsAktifBedValue').val(str['isAktifBed']);
                if (parseInt(str.isAktifBed) === 1) {
                    $('#inputIsAktifBed').prop('checked', true);
                }
                $('#inputKamarRawatBed').val(str['kamarrawatBed']);
                $("#inputKamarRawatBed").select2("val", str['kamarrawatBed']);
                $('#inputStatusInaktifBed').val(str['statusinaktifBed']);
                $('#jnsKmrKesBed').val(str['jnsKmrKesBed']);

                $('#btn-submit-bed, #btn-reset-bed, #btn-batal-bed').prop('disabled', false);
                $('#inputKodeBed').prop('readonly', true);
                enableForm('formBedRawat');
            },
            error: function (jqXHR, textStatus, errorThrown)
            {
                // alert('Error get data from ajax');
                toastr.error("Error get data from ajax");
            }
        });


    }

    function hapusBtnBed(id) {
        if (confirm('anda yakin ingin menghapus data ini?')) {
            $.ajax
                    ({
                        type: 'post',
                        data: {id: id},
                        url: "<?php echo site_url('master/mst_ruang/del_bed'); ?>",
                        beforeSend: function () {
                            $('#loading').modal('show');
                        },
                        success: function (data)
                        {
                            // alert('data berhasil dihapus');
                            toastr.success("data berhasil dihapus");
                            disableForm('formBedRawat')
                            clearForm('formBedRawat');
                            reload_table_bed();
                        },
                        complete: function (xhr) {
                            $('#loading').modal('hide');
                        },
                        error: function (jqXHR, textStatus, errorThrown)
                        {
                            toastr.error("Error delete data");
                            // alert('Error delete data');
                        }
                    });
        }

    }

    function toModalBed() {
        $('#inputKamarRawatBed').val(null).trigger('change');

        $('#formBedRawat')[0].reset(); // reset form on modals
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string
        $('#modal_form_bed').modal('show'); // show bootstrap modal
    }

    function save_bed()
    {
        $('#btn-submit-bed').text('saving...'); //change button text
        $('#btn-submit-bed').attr('disabled', true); //set button disable 

        // ajax adding data to database
        $.ajax({
            url: "<?php echo site_url('master/mst_ruang/ajax_save_bed') ?>",
            type: "POST",
            data: $('#formBedRawat').serialize(),
            dataType: "JSON",
            success: function (data)
            {
                if (data.status) //if success close modal and reload ajax table
                {
                    if (data.status_creat == 3) {
                        toastr.warning("Kode Bed Sudah dipakai" + data.status_creat);
                        alert('Kode Bed Sudah dipakai' + data.status_creat);
                        $('#btn-submit-bed').attr('disabled', false);

                    } else {
                        reload_table_bed();
                        clearForm('formBedRawat');
                        disableForm('formBedRawat');
                        $('#btn-submit-bed, #btn-reset-bed, #btn-batal-bed').prop('disabled', true);
                        // alert('data berhasil di simpan');
                        toastr.success("data berhasil simpan");

                        $('#modal_form_bed').modal('hide');
                    }
                } else
                {
                    for (var i = 0; i < data.inputerror.length; i++)
                    {
                        $('[name="' + data.inputerror[i] + '"]').parent().parent().addClass('has-error'); //select parent twice to select div form-group class and add has-error class
                        $('[name="' + data.inputerror[i] + '"]').next().next().text(data.error_string[i]); //select span help-block class set text error string
                    }
                    $('#btn-submit-bed').attr('disabled', false);
                }
                $('#btn-submit-bed').text('save'); //change button text
                // $('#loading').hide();

            },
            error: function (jqXHR, textStatus, errorThrown)
            {
                // console.log(jqXHR, textStatus, errorThrown);
                // alert('Error adding, kode kamar sudah terpakai');
                toastr.error("Error adding, kode kamar sudah terpakai");
                $('#btn-submit-bed').text('save'); //change button text
                $('#btn-submit-bed').attr('disabled', false); //set button enable 
                // $('#loading').hide();
            }
        });
    }
    function removeError() {
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string
    }

</script>