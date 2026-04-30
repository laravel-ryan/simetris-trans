<style type="text/css">
    table.dataTable thead .sorting,
    table.dataTable thead .sorting_asc,
    table.dataTable thead .sorting_desc {
        background: none;
    }

    #tabelDaftarPegawai tbody tr.selected,
    #tabelRiwayatPemeriksaan tbody tr.selected {
        background-color: #BBDEFB;
    }

    th {
        text-align: center;
    }

    .center {
        text-align: center;
    }

    .td-tittle-hasil-radiologi {
        width: 150px;
    }

    .bottomBorder {
        border-bottom: 1pt solid black;
    }

    .container {
        width: 90%;
        position: relative;
    }

    /* Hide scrollbar for Chrome, Safari and Opera */
    .panel-body-no-scrollbar::-webkit-scrollbar {
        display: none;
    }

    /* Hide scrollbar for IE, Edge and Firefox */
    .panel-body-no-scrollbar {
    -ms-overflow-style: none;  /* IE and Edge */
    scrollbar-width: none;  /* Firefox */
    }

    .panel-heading-telaah{
        font-weight: bolder;
        padding-bottom: 0px;
    }

    .nav-tabs>li.active>a, .nav-tabs>li.active>a:hover, .nav-tabs>li.active>a:focus{
        /* color: #fcfcfc; */
        color: #059212;
        background-color: #F3FF90;
        border: 1px solid #F3FF90;
        border-bottom-color: transparent;
        cursor: default;
    }

    .dataTables_scrollHeadInner{
    width:100% !important;
    }
    .dataTables_scrollHeadInner table{
    width:100% !important;
    }
</style>
<!-- modal loading -->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="loading-notif" class="label label-important">Menyimpan</span>
    </div>
</div>

<!-- Main section -->
<div class="main-section">
    <div class="row">
        <div class="subheader col-md-12">
            <span class="blinker">
                <?php echo strtoupper($menu['title']) ?>
            </span>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="panel">
                <div class="panel-heading panel-heading-nav panel-heading-telaah">
                    <ul id="tab_telaah" class="nav nav-tabs">
                        <li role="presentation" class="active">
                            <a href="#tab_telaah_pegawai" aria-controls="tab_telaah_pegawai" role="tab" data-toggle="tab">Telaah Pemeriksaan</a>
                        </li>
                        <li role="presentation">
                            <a href="#tab_telaah_k3_mandiri" aria-controls="tab_telaah_k3_mandiri" role="tab" data-toggle="tab">Telaah K3 Mandiri</a>
                        </li>
                        <li role="presentation">
                            <a href="#tab_hasil_pemeriksaan_k3" aria-controls="tab_hasil_pemeriksaan_k3" role="tab" data-toggle="tab">Hasil Pemeriksaan K3</a>
                        </li>
                    </ul>
                </div>
                <div class="panel-body panel-body-no-scrollbar" id="panel-telaah" style="background-color:#F3FF90; height: 70vh; overflow:scroll; ">
                    <div class="tab-content">
                        <div role="tabpanel" class="tab-pane fade in active" id="tab_telaah_pegawai">

                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div id="panelDaftarPegawai" class="panel panel-success contain-loading-box">
                                            <div class="panel-heading panel-heading-small">
                                                DAFTAR PEGAWAI
                                            </div>
                                            <div class="panel-body">
                                                <form class="form-horizontal" method="post" id="formFilter">
                                                    <div class="col-md-5">
                                                        <div id="satker" class="input-group">
                                                            <span class="input-group-addon">Satuan Kerja</span>
                                                            <?php showDropdownSatkerByUserPrivilege('class="form-control" name="cariSatker" id="cariSatker"><option value="0"> -  SEMUA SATKER  - </option'); ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-5">
                                                        <div class="input-group">
                                                            <span class="input-group-addon">Nama Pegawai</span>
                                                            <!-- <input type="text" class="form-control" name="cariNamaPegawai" id="cariNamaPegawai"> -->
                                                            <select id="cariKodePegawai" name="cariKodePegawai" class="form-control">
                                                                <?php echo $pegawai ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="input-group">
                                                            <span class="input-group-addon">No. RM</span>
                                                            <input type="text" class="form-control" name="cariNoRm" id="cariNoRm">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 text-left">
                                                        <span style="display: inline;">
                                                            <button id="btnReset" type="button" class="btn btn-danger">Reset</button>
                                                            <button id="btnCari" type="button" class="btn btn-success">Cari</button>
                                                        </span>
                                                    </div>
                                                </form>
                                                <div style="margin-top: 81px;" class="text-info"><i class="fa fa-info-circle"></i> Klik baris pada tabel untuk melakukan telaah.</div>
                                                <table id="tabelDaftarPegawai" class="table" style="cursor: pointer;width:100%">
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div id="panelRiwayatPemeriksaan" class="panel panel-success contain-loading-box">
                                            <div class="panel-heading panel-heading-small">
                                                RIWAYAT PEMERIKSAAN
                                            </div>
                                            <div class="panel-body">
                                                <input type="hidden" id="hiddenRiwayatKodePegawai" name="hiddenRiwayatKodePegawai">
                                                <table id="tabelRiwayatPemeriksaan" class="table" style="cursor: pointer;width:100%">
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div role="tabpanel" class="tab-pane fade in" id="tab_telaah_k3_mandiri">
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div id="panelDaftarPegawaiTelaahMandiri" class="panel panel-success contain-loading-box">
                                            <div class="panel-heading panel-heading-small">
                                                DAFTAR PEGAWAI
                                            </div>
                                            <div class="panel-body">

                                            <form class="form-horizontal" method="post" id="formFilterTelaahMandiri">
                                            <div class="col-md-5">
                                                <div class="input-group">
                                                    <span class="input-group-addon">Satuan Kerja</span>
                                                    <?php showDropdownSatkerByUserPrivilege('class="form-control" name="cariSatkerTelaahMandiri" id="cariSatkerTelaahMandiri"><option value="0"> -  SEMUA SATKER  - </option'); ?>
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="input-group">
                                                    <span class="input-group-addon">Nama Pegawai</span>
                                                    <!-- <input type="text" class="form-control" name="cariNamaPegawai" id="cariNamaPegawai"> -->
                                                    <select id="cariKodePegawaiTelaahMandiri" name="cariKodePegawaiTelaahMandiri" class="form-control">
                                                        <?php echo $pegawai ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="input-group">
                                                    <span class="input-group-addon">No. RM</span>
                                                    <input type="text" class="form-control" name="cariNoRmTelaahMandiri" id="cariNoRmTelaahMandiri">
                                                </div>
                                            </div>
                                            <div class="col-md-12 text-left">
                                                <span style="display: inline;">
                                                    <button id="btnResetTelaahMandiri" type="button" class="btn btn-danger">Reset</button>
                                                    <button id="btnCariTelaahMandiri" type="button" class="btn btn-success">Cari</button>
                                                </span>
                                            </div>
                                        </form>
                                        <div style="margin-top: 81px;" class="text-info"><i class="fa fa-info-circle"></i> Klik baris pada tabel untuk melakukan telaah.</div>
                                        <table id="tabelDaftarPegawaiTelaahMandiri" class="table" style="cursor: pointer;width:100%">
                                        </table>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div id="panelRiwayatPemeriksaanTelaahMandiri" class="panel panel-success contain-loading-box">
                                            <div class="panel-heading panel-heading-small">
                                                RIWAYAT TELAAH K3 MANDIRI
                                                <button style="float: right; margin-top:-6px" type="button" class="btn btn-sm btn-primary" id="btnTambahTelaahMandiri"><i class="fa fa-plus"></i> Tambah Telaah</button>
                                            </div>
                                            <div class="panel-body">
                                                <input type="hidden" id="hiddenRiwayatKodePegawaiTelaahMandiri" name="hiddenRiwayatKodePegawaiTelaahMandiri">
                                                <table id="tabelRiwayatPemeriksaanTelaahMandiri" class="table table-bordered" style="cursor: pointer;width:100%">
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div role="tabpanel" class="tab-pane fade in" id="tab_hasil_pemeriksaan_k3">
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div id="panelDaftarPegawaiPemeriksaanK3" class="panel panel-success contain-loading-box">
                                            <div class="panel-heading panel-heading-small">
                                                DAFTAR PEGAWAI
                                            </div>
                                            <div class="panel-body">

                                            <form class="form-horizontal" method="post" id="formFilterPemeriksaanK3">
                                            <div class="col-md-5">
                                                <div class="input-group">
                                                    <span class="input-group-addon">Satuan Kerja</span>
                                                    <?php showDropdownSatkerByUserPrivilege('class="form-control" name="cariSatkerPemeriksaanK3" id="cariSatkerPemeriksaanK3"><option value="0"> -  SEMUA SATKER  - </option'); ?>
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="input-group">
                                                    <span class="input-group-addon">Nama Pegawai</span>
                                                    <!-- <input type="text" class="form-control" name="cariNamaPegawai" id="cariNamaPegawai"> -->
                                                    <select id="cariKodePegawaiPemeriksaanK3" name="cariKodePegawaiPemeriksaanK3" class="form-control">
                                                        <?php echo $pegawai ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="input-group">
                                                    <span class="input-group-addon">No. RM</span>
                                                    <input type="text" class="form-control" name="cariNoRmPemeriksaanK3" id="cariNoRmPemeriksaanK3">
                                                </div>
                                            </div>
                                            <div class="col-md-12 text-left">
                                                <span style="display: inline;">
                                                    <button id="btnResetPemeriksaanK3" type="button" class="btn btn-danger">Reset</button>
                                                    <button id="btnCariPemeriksaanK3" type="button" class="btn btn-success">Cari</button>
                                                </span>
                                            </div>
                                        </form>
                                        <div style="margin-top: 81px;" class="text-info"><i class="fa fa-info-circle"></i> Klik baris pada tabel untuk melakukan telaah.</div>
                                        <table id="tabelDaftarPegawaiPemeriksaanK3" class="table" style="cursor: pointer;width:100%">
                                        </table>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div id="panelRiwayatHasilPemeriksaanK3" class="panel panel-success contain-loading-box">
                                            <div class="panel-heading panel-heading-small">
                                                RIWAYAT HASIL PEMERIKSAAN K3
                                                <button style="float: right; margin-top:-6px" type="button" class="btn btn-sm btn-primary" id="btnTambahPemeriksaanK3"><i class="fa fa-plus"></i> Tambah Pemeriksaan</button>
                                            </div>
                                            <div class="panel-body">
                                                <input type="hidden" id="hiddenRiwayatKodePegawaiHasilK3" name="hiddenRiwayatKodePegawaiHasilK3">
                                                <table id="tabelRiwayatPemeriksaanHasilK3" class="table table-bordered" style="cursor: pointer;width:100%">
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modalUploadTelaah" class="modal hide fade">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
                <h5 class="modal-title" style="font-weight: bold;">RESUME K3</h5>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" id="formUploadTelaah">
                    <input type="hidden" id="hiddenTelaahId" name="hiddenTelaahId" value="" readonly>
                    <input type="hidden" id="hiddenTelaahRs" name="hiddenTelaahRs" value="" readonly>
                    <input type="hidden" id="hiddenTelaahIdKunjungan" name="hiddenTelaahIdKunjungan" value="" readonly>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Kesimpulan</label>
                        <div class="col-sm-7">
                            <textarea type="text" class="form-control" style="resize:vertical;" id="telaahKesimpulan" name="telaahKesimpulan" rows="3" required="required" spellcheck="false"></textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Rekomendasi</label>
                        <div class="col-sm-7">
                            <textarea type="text" class="form-control" style="resize:vertical;" id="telaahRekomendasi" name="telaahRekomendasi" rows="3" required="required" spellcheck="false"></textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">File Telaah</label>
                        <div class="col-sm-7">
                            <input class="control-label" type="file" id="telaahInputFile" name="telaahInputFile" accept=".pdf">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Nama Uploader</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="text" id="telaahNamaUploader" value="" readonly>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Tanggal Upload</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="text" id="telaahTanggalUpload" value="" readonly>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" id="btnUploadDokumen">Upload</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>
<div id="modalViewDiagnosa" class="modal hide fade">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
                <h5 class="modal-title" style="font-weight: bold;">DIAGNOSA</h5>
            </div>
            <div class="modal-body">
                <ul class="nav nav-tabs">
                    <li class="active">
                        <a href="#tabDiagnosaDokter" data-toggle="tab" aria-controls="home" aria-expanded="true">Diagnosa Dokter</a>
                    </li>
                    <li class="">
                        <a href="#tabDiagnosaRm" data-toggle="tab" aria-controls="profile" aria-expanded="false">Diagnosa Rekam Medik</a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane active" id="tabDiagnosaDokter">
                        <table id="tabelDiagnosa" class="table" style="cursor: pointer;width:100%">
                        </table>
                    </div>
                    <div class="tab-pane" id="tabDiagnosaRm">
                        <table id="tabelDiagnosaRm" class="table" style="cursor: pointer;width:100%">
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<div id="modalViewLab" class="modal hide fade">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
                <h5 class="modal-title" style="font-weight: bold;">HASIL LAB</h5>
            </div>
            <div class="modal-body">
                <table id="tabelKunjunganLab" class="table" style="cursor: pointer;width:100%">
                </table>
                <div id="divHasilLab"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<div id="modalViewRadiologi" class="modal hide fade">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
                <h5 class="modal-title" style="font-weight: bold;">HASIL RADIOLOGI</h5>
            </div>
            <div class="modal-body">
                <table id="tabelKunjunganRadiologi" class="table" style="cursor: pointer;width:100%">
                </table>
                <div id="divHasilRadiologi"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<div id="modalViewTindakan" class="modal hide fade">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
                <h5 class="modal-title" style="font-weight: bold;">TINDAKAN</h5>
            </div>
            <div class="modal-body">
                <table id="tabelTindakan" class="table" style="cursor: pointer;width:100%">
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>


<div id="modalHasilPemeriksaanK3" class="modal hide fade">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
                <h5 class="modal-title" style="font-weight: bold;">HASIL PEMERIKSAAN K3</h5>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" id="formHasilPemeriksaanK3">
                    <input type="hidden" id="idHasilPemeriksaanK3" name="idHasilPemeriksaanK3" value="" readonly>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Tanggal Pemeriksaan</label>
                        <div class="col-sm-7">
                            <div class="input-group date" id="datetimepickerHasilPemeriksaan">
                                <input class="form-control" type="text" id="tglHasilPemeriksaan" name="tglHasilPemeriksaan" required>
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Input Text Fields -->
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Sistol</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="text" id="THPK_SISTOLE" name="THPK_SISTOLE">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Diastol</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="text" id="THPK_DIASTOLE" name="THPK_DIASTOLE">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Berat Badan</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="text" id="THPK_BB" name="THPK_BB">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Tinggi Badan</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="text" id="THPK_TB" name="THPK_TB">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Lingkar Pinggang</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="text" id="THPK_LINGKAR_PINGGANG" name="THPK_LINGKAR_PINGGANG">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Gula Darah Sewaktu</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="text" id="THPK_GDS" name="THPK_GDS">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Kolesterol</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="text" id="THPK_KOLESTEROL" name="THPK_KOLESTEROL">
                        </div>
                    </div>

                    <!-- Textarea for Kesimpulan and Rekomendasi -->
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Kesimpulan</label>
                        <div class="col-sm-7">
                            <textarea class="form-control" style="resize:vertical;" id="THPK_KESIMPULAN" name="THPK_KESIMPULAN" rows="3" required="required" spellcheck="false"></textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Rekomendasi</label>
                        <div class="col-sm-7">
                            <textarea class="form-control" style="resize:vertical;" id="THPK_REKOMENDASI" name="THPK_REKOMENDASI" rows="3" required="required" spellcheck="false"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" id="btnSimpanHasilPemeriksaanK3">Simpan</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>
<div id="modalTelaahMandiri" class="modal hide fade">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
                <h5 class="modal-title" style="font-weight: bold;">TELAAH K3 MANDIRI</h5>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" id="formUploadTelaahMandiri">
                    <input type="hidden" id="idTelaahMandiri" name="idTelaahMandiri" value="" readonly>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Kesimpulan</label>
                        <div class="col-sm-7">
                            <textarea type="text" class="form-control" style="resize:vertical;" id="kesimpulanTelaahMandiri" name="kesimpulanTelaahMandiri" rows="3" required="required" spellcheck="false"></textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Rekomendasi</label>
                        <div class="col-sm-7">
                            <textarea type="text" class="form-control" style="resize:vertical;" id="rekomendasiTelaahMandiri" name="rekomendasiTelaahMandiri" rows="3" required="required" spellcheck="false"></textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">File Telaah</label>
                        <div class="col-sm-7">
                            <input class="control-label" type="file" id="fileTelaahMandiri" name="fileTelaahMandiri" accept=".pdf">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Nama Pembuat Telaah</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="text" id="namaPembuatTelaahMandiri" value="" readonly>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Tanggal Telaah</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="text" id="tglTelaahMandiri" value="" readonly>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" id="btnSimpanTelaahMandiri">Simpan</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    var tabelPegawai;
    var tabelRiwayatPemeriksaan;
    var tabelRiwayatPemeriksaanTelaahMandiri;
    var tabelRiwayatPemeriksaanHasilK3;
    var tabelDiagnosa;
    var tabelDiagnosaRm;
    var tabelTindakan;
    var tabelKunjunganLab;
    var tabelKunjunganRadiologi;
    var tabelDaftarPegawaiTelaahMandiri;
    var tabelDaftarPegawaiPemeriksaanK3;
    var namaPegawai = '<?php echo $detailUser['namaPegawai']; ?>';

    $(document).ready(function() {
        $('#datetimepickerHasilPemeriksaan').datetimepicker({
            format: 'DD-MM-YYYY',
            icons: {
                time: 'fa fa-clock',
                date: 'fa fa-calendar',
                up: 'fa fa-chevron-up',
                down: 'fa fa-chevron-down',
                previous: 'fa fa-chevron-left',
                next: 'fa fa-chevron-right',
                today: 'fa fa-screenshot',
                clear: 'fa fa-trash',
                close: 'fa fa-remove'
            }
        });

        $('#cariSatker').select2({
            theme: "bootstrap",
            width: '100%'
        });

        $('#cariKodePegawai').select2({
            theme: "bootstrap",
            width: '100%'
        });

        $('#cariSatkerTelaahMandiri').select2({
            theme: "bootstrap",
            width: '100%'
        });

        $('#cariKodePegawaiTelaahMandiri').select2({
            theme: "bootstrap",
            width: '100%'
        });

        $('#cariSatkerPemeriksaanK3').select2({
            theme: "bootstrap",
            width: '100%'
        });

        $('#cariKodePegawaiPemeriksaanK3').select2({
            theme: "bootstrap",
            width: '100%'
        });

        $(document).on('change', '#cariSatker', function() {
            let select_name = 'cariSatker';
            cariPegawai($(this).val(), select_name);
        });

        $(document).on('change', '#cariKodePegawai', function() {
            var norm = $('option:selected', this).attr('norm');
            $('#cariNoRm').val(norm);
        });

        $(document).on('change', '#cariSatkerTelaahMandiri', function() {
            let select_name = 'cariSatkerTelaahMandiri';
            cariPegawai($(this).val(), select_name);
        });

        $(document).on('change', '#cariKodePegawaiTelaahMandiri', function() {
            var norm = $('option:selected', this).attr('norm');
            $('#cariNoRm').val(norm);
        });


        $(document).on('change', '#cariSatkerPemeriksaanK3', function() {
            let select_name = 'cariSatkerPemeriksaanK3';
            cariPegawai($(this).val(), select_name);
        });

        $(document).on('change', '#cariKodePegawaiPemeriksaanK3', function() {
            var norm = $('option:selected', this).attr('norm');
            $('#cariNoRm').val(norm);
        });

        tabelPegawai = $('#tabelDaftarPegawai').DataTable({
            scrollY: '360px',
            scrollX: true,
            pagingType: 'full_numbers',
            pageLength: 10,
            bLengthChange: false,
            bFilter: true,
            keys: true,
            deferRender: true,
            searching: false,
            dom: '<"top"f>tp',
            autowidth: false,
            columnDefs: [{
                targets: [4],
                orderData: [5]
            }],
            columns: [{
                    data: null,
                    name: 'NO',
                    title: 'NO.',
                    class: 'center',
                    sorting: false,
                    width: '5%'
                },
                // {data: 'namaSatker', name: 'namaSatker', title: 'SATUAN KERJA'},
                {
                    data: 'kodePegawai',
                    name: 'kodePegawai',
                    title: 'KODE',
                    class: 'center',
                    sorting: false,
                    width: '10%'
                },
                {
                    data: 'namaPegawai',
                    name: 'namaPegawai',
                    title: 'NAMA PEGAWAI'
                },
                {
                    data: 'norm',
                    name: 'norm',
                    title: 'NO. RM',
                    class: 'center',
                    sorting: false,
                    width: '10%'
                },
                {
                    data: 'tglKunjungan',
                    name: 'tglKunjungan',
                    title: 'TANGGAL',
                    class: 'center',
                    width: '10%'
                },
                {
                    data: 'tglKunjunganSort',
                    name: 'tglKunjunganSort',
                    title: '',
                    visible: false
                },
                {
                    data: 'poli',
                    name: 'poli',
                    title: 'POLI'
                },
                {
                    data: 'rs',
                    name: 'rs',
                    title: 'RS',
                    class: 'center',
                    width: '5%'
                }
            ],
            rowCallback: function(row, data, index) {
                var page_info = tabelPegawai.page.info();
                var page = page_info.page;
                var start = page_info.start;
                var no = start + index + 1;
                $(row).find('td:eq(0)').html(no);
                $('td', row).attr('nowrap', 'nowrap');
            }
        });

        tabelRiwayatPemeriksaan = $('#tabelRiwayatPemeriksaan').DataTable({
            scrollY: '360px',
            scrollX: true,
            pagingType: 'full_numbers',
            pageLength: 10,
            bLengthChange: false,
            bFilter: true,
            keys: true,
            deferRender: true,
            searching: false,
            dom: '<"top"f>tp',
            autowidth: false,
            columnDefs: [{
                targets: [2],
                orderData: [3]
            }],
            columns: [{
                    data: null,
                    name: 'NO',
                    title: 'NO.',
                    class: 'center',
                    sorting: false,
                    width: '5%'
                },
                {
                    data: 'NORM',
                    name: 'NORM',
                    title: 'NO. RM',
                    class: 'center',
                    sorting: false,
                    width: '8%'
                },
                {
                    data: 'NOREG',
                    name: 'NOREG',
                    title: 'NO. REG',
                    class: 'center',
                    sorting: false,
                    width: '20%'
                },
                {
                    data: 'TGL_KUNJUNGAN',
                    name: 'TGL_KUNJUNGAN',
                    title: 'TANGGAL',
                    class: 'center',
                    width: '15%'
                },
                {
                    data: 'TGL_KUNJUNGAN_SORT',
                    name: 'TGL_KUNJUNGAN_SORT',
                    title: '',
                    visible: false
                },
                {
                    data: 'POLI',
                    name: 'poli',
                    title: 'POLI'
                },
                {
                    data: 'RS',
                    name: 'RS',
                    title: 'RS',
                    class: 'center',
                    width: '5%'
                },
                {
                    data: null,
                    title: 'LIHAT',
                    width: '30%',
                    className: 'center nowrap',
                    render: function(data, type, full, meta) {
                        var html = '';
                        if (data.RS == 'LUAR') {
                            html += '<button type="button" class="btn btn-sm btn-success btnViewHasilLuar" title="Lihat Hasil Pemeriksaan" onclick="viewHasilLuar(\'' + data.ID_KUNJUNGAN + '\')"><i class="fa fa-lg fa-eye"></i></button>';
                        } else if (data.RS == 'RS') {
                            if (data.IS_DIAGNOSA == '1') {
                                html += '<h5 style="display:inline"><span class="label label-default" onclick="viewDiagnosa(\'' + data.ID_KUNJUNGAN + '\')">Diagnosa</span></h5>&nbsp;';
                            }
                            if (data.IS_LAB == '1') {
                                html += '<h5 style="display:inline"><span class="label label-success" onclick="viewLab(\'' + data.ID_KUNJUNGAN + '\')">Lab</span></h5>&nbsp;';
                            }
                            if (data.IS_RADIOLOGI == '1') {
                                html += '<h5 style="display:inline"><span class="label label-info" onclick="viewRadiologi(\'' + data.ID_KUNJUNGAN + '\')">Radiologi</span></h5>&nbsp;';
                            }
                            if (data.IS_TINDAKAN == '1') {
                                html += '<h5 style="display:inline"><span class="label label-warning" onclick="viewTindakan(\'' + data.ID_KUNJUNGAN + '\')">Tindakan</span></h5>&nbsp;';
                            }
                        }
                        return html;
                    }
                },
                {
                    data: null,
                    title: 'RESUME K3',
                    width: '10%',
                    className: 'center nowrap',
                    render: function(data, type, full, meta) {
                        var html = '';
                        if (data.ID_TELAAH) {
                            if (data.TELAAH_FILE) {
                                html += '<button type="button" class="btn btn-sm btn-success btnViewTelaah" title="Lihat Telaah" onclick="viewTelaah(\'' + data.ID_TELAAH + '\')"><i class="fa fa-lg fa-eye"></i></button>';
                            }
                            html += '<button type="button" class="btn btn-sm btn-warning" title="Edit Telaah" onclick="uploadTelaah(\'' + data.ID_TELAAH + '\', \'' + data.RS + '\', \'' + data.ID_KUNJUNGAN + '\', \'' + data.TANGGAL_TELAAH + '\', \'' + data.NAMA_TELAAH + '\', \'' + data.TELAAH_KESIMPULAN + '\', \'' + data.TELAAH_REKOMENDASI + '\')"><i class="fa fa-lg fa-pencil"></i></button>';
                        } else {
                            html += '<button type="button" class="btn btn-sm btn-info" title="Upload Telaah" onclick="uploadTelaah(\'' + data.ID_TELAAH + '\', \'' + data.RS + '\', \'' + data.ID_KUNJUNGAN + '\', \'' + data.TANGGAL_TELAAH + '\', \'' + data.NAMA_TELAAH + '\', \'' + data.TELAAH_KESIMPULAN + '\', \'' + data.TELAAH_REKOMENDASI + '\')"><i class="fa fa-lg fa-upload"></i></button>';
                        }
                        return html;
                    }
                }
            ],
            rowCallback: function(row, data, index) {
                var page_info = tabelRiwayatPemeriksaan.page.info();
                var page = page_info.page;
                var start = page_info.start;
                var no = start + index + 1;
                $(row).find('td:eq(0)').html(no);
                $('td', row).attr('nowrap', 'nowrap');
            }
        });

        tabelDaftarPegawaiTelaahMandiri = $('#tabelDaftarPegawaiTelaahMandiri').DataTable({
            scrollY: '360px',
            scrollX: true,
            pagingType: 'full_numbers',
            pageLength: 10,
            bLengthChange: false,
            bFilter: true,
            keys: true,
            deferRender: true,
            searching: false,
            dom: '<"top"f>tp',
            autowidth: false,
            columns: [{
                    data: null,
                    name: 'NO',
                    title: 'NO.',
                    class: 'center',
                    sorting: false,
                    width: '5%'
                },
                // {data: 'namaSatker', name: 'namaSatker', title: 'SATUAN KERJA'},
                {
                    data: 'kodePegawai',
                    name: 'kodePegawai',
                    title: 'KODE',
                    class: 'center',
                    sorting: false,
                    width: '10%'
                },
                {
                    data: 'namaPegawai',
                    name: 'namaPegawai',
                    title: 'NAMA PEGAWAI'
                },
                {
                    data: 'norm',
                    name: 'norm',
                    title: 'NO. RM',
                    class: 'center',
                    sorting: false,
                    width: '10%'
                }
            ],
            rowCallback: function(row, data, index) {
                var page_info = tabelDaftarPegawaiTelaahMandiri.page.info();
                var page = page_info.page;
                var start = page_info.start;
                var no = start + index + 1;
                $(row).find('td:eq(0)').html(no);
                $('td', row).attr('nowrap', 'nowrap');
            }
        });

        tabelRiwayatPemeriksaanTelaahMandiri = $('#tabelRiwayatPemeriksaanTelaahMandiri').DataTable({
            scrollY: '360px',
            scrollX: true,
            pagingType: 'full_numbers',
            pageLength: 10,
            bLengthChange: false,
            bFilter: true,
            keys: true,
            deferRender: true,
            searching: false,
            dom: '<"top"f>tp',
            autowidth: false,
            columns: [{
                    data: null,
                    name: 'NO',
                    title: 'NO.',
                    class: 'center',
                    sorting: false
                },
                // {data: 'namaSatker', name: 'namaSatker', title: 'SATUAN KERJA'},
                {
                    data: 'TGL_TELAAH',
                    name: 'TGL_TELAAH',
                    title: 'TGL TELAAH',
                    class: 'center',
                    sorting: false
                },
                {
                    data: 'KESIMPULAN',
                    name: 'KESIMPULAN',
                    title: 'KESIMPULAN',
                    sorting: false
                },
                {
                    data: 'REKOMENDASI',
                    name: 'REKOMENDASI',
                    title: 'REKOMENDASI',
                    sorting: false
                },
                {
                    data: null,
                    title: 'FILE',
                    className: 'center nowrap',
                    render: function(data, type, full, meta) {
                        let html = '';

                        html += '<button type="button" class="btn btn-sm btn-success btnViewTelaahMandiri" title="Lihat File" onclick="viewTelaahMandiri(\'' + data.ID + '\')"><i class="fa fa-lg fa-eye"></i></button>';

                        return html;
                    }
                },
                {
                    data: null,
                    title: 'AKSI',
                    className: 'center nowrap',
                    render: function(data, type, full, meta) {
                        let html = '';

                        html += '<button type="button" class="btn btn-sm btn-warning btnUbahTelaahMandiri" title="Ubah Telaah Mandiri" onclick="ubahTelaahMandiri(\'' + data.ID + '\')"><i class="fa fa-lg fa-pencil-square-o"></i></button>';

                        return html;
                    }
                }
            ],
            rowCallback: function(row, data, index) {
                var page_info = tabelPegawai.page.info();
                var page = page_info.page;
                var start = page_info.start;
                var no = start + index + 1;
                $(row).find('td:eq(0)').html(no);
                $('td', row).attr('nowrap', 'nowrap');
            }
        });

        tabelDaftarPegawaiPemeriksaanK3 = $('#tabelDaftarPegawaiPemeriksaanK3').DataTable({
            scrollY: '360px',
            scrollX: true,
            pagingType: 'full_numbers',
            pageLength: 10,
            bLengthChange: false,
            bFilter: true,
            keys: true,
            deferRender: true,
            searching: false,
            dom: '<"top"f>tp',
            autowidth: false,
            columns: [{
                    data: null,
                    name: 'NO',
                    title: 'NO.',
                    class: 'center',
                    sorting: false,
                    width: '5%'
                },
                // {data: 'namaSatker', name: 'namaSatker', title: 'SATUAN KERJA'},
                {
                    data: 'kodePegawai',
                    name: 'kodePegawai',
                    title: 'KODE',
                    class: 'center',
                    sorting: false,
                    width: '10%'
                },
                {
                    data: 'namaPegawai',
                    name: 'namaPegawai',
                    title: 'NAMA PEGAWAI'
                },
                {
                    data: 'norm',
                    name: 'norm',
                    title: 'NO. RM',
                    class: 'center',
                    sorting: false,
                    width: '10%'
                }
            ],
            rowCallback: function(row, data, index) {
                var page_info = tabelDaftarPegawaiPemeriksaanK3.page.info();
                var page = page_info.page;
                var start = page_info.start;
                var no = start + index + 1;
                $(row).find('td:eq(0)').html(no);
                $('td', row).attr('nowrap', 'nowrap');
            }
        });

        tabelRiwayatPemeriksaanHasilK3 = $('#tabelRiwayatPemeriksaanHasilK3').DataTable({
            scrollY: '360px',
            scrollX: true,
            pagingType: 'full_numbers',
            pageLength: 10,
            bLengthChange: false,
            bFilter: true,
            keys: true,
            deferRender: true,
            searching: false,
            dom: '<"top"f>tp',
            autowidth: false,
            columns: [
                {
                    data: null,
                    name: 'NO',
                    title: 'NO.',
                    class: 'center',
                    sorting: false
                },
                {
                    data: 'THPK_TGL_PERIKSA',
                    name: 'THPK_TGL_PERIKSA',
                    title: 'TGL PERIKSA',
                    class: 'center',
                    sorting: false
                },
                {
                    data: 'THPK_SISTOLE',
                    name: 'THPK_SISTOLE',
                    title: 'SISTOLE',
                    class: 'center',
                    sorting: false
                },
                {
                    data: 'THPK_DIASTOLE',
                    name: 'THPK_DIASTOLE',
                    title: 'DIASTOLE',
                    class: 'center',
                    sorting: false
                },
                {
                    data: 'THPK_BB',
                    name: 'THPK_BB',
                    title: 'BERAT BADAN',
                    class: 'center',
                    sorting: false
                },
                {
                    data: 'THPK_TB',
                    name: 'THPK_TB',
                    title: 'TINGGI BADAN',
                    class: 'center',
                    sorting: false
                },
                {
                    data: 'THPK_LINGKAR_PINGGANG',
                    name: 'THPK_LINGKAR_PINGGANG',
                    title: 'LINGKAR PINGGANG',
                    class: 'center',
                    sorting: false
                },
                {
                    data: 'THPK_GDS',
                    name: 'THPK_GDS',
                    title: 'GULA DARAH SEWAKTU',
                    class: 'center',
                    sorting: false
                },
                {
                    data: 'THPK_KOLESTEROL',
                    name: 'THPK_KOLESTEROL',
                    title: 'KOLESTEROL',
                    class: 'center',
                    sorting: false
                },
                {
                    data: 'THPK_KESIMPULAN',
                    name: 'THPK_KESIMPULAN',
                    title: 'KESIMPULAN',
                    class: 'center',
                    sorting: false
                },
                {
                    data: 'THPK_REKOMENDASI',
                    name: 'THPK_REKOMENDASI',
                    title: 'REKOMENDASI',
                    class: 'center',
                    sorting: false
                },

                {
                    data: null,
                    title: 'AKSI',
                    className: 'center nowrap',
                    render: function(data, type, full, meta) {
                        let html = '';

                        html += '<button type="button" class="btn btn-sm btn-warning btnUbahTelaahMandiri" title="Ubah Telaah Mandiri" onclick="ubahHasilPemeriksaanK3(\'' + data.THPK_ID + '\')"><i class="fa fa-lg fa-pencil-square-o"></i></button>';

                        return html;
                    }
                }
            ],
            rowCallback: function(row, data, index) {
                var page_info = tabelRiwayatPemeriksaanHasilK3.page.info(); // Ganti tabelPegawai dengan tabelRiwayatPemeriksaanHasilK3
                var page = page_info.page; // Halaman saat ini
                var start = page_info.start; // Indeks awal dari halaman saat ini
                var no = start + index + 1; // Hitung nomor urut
                $(row).find('td:eq(0)').html(no); // Set nomor urut ke kolom pertama
                $('td', row).attr('nowrap', 'nowrap'); // Tambahkan atribut nowrap
            }
        });

        $(document).on('click', '#btnReset', function() {
            $('#cariSatker').val('0').trigger('change');
            $('#cariNamaPegawai').val('');
            $('#cariNoRm').val('');
        });

        $(document).on('click', '#btnResetPemeriksaanK3', function() {
            $('#cariSatkerPemeriksaanK3').val('0').trigger('change');
            $('#cariNamaPegawai').val('');
            $('#cariNoRmPemeriksaanK3').val('');
        });

        $(document).on('click', '#btnCari', function() {
            let tab_name = 'telaah_pemeriksaan';
            loadPegawai(tab_name);
        });

        $(document).on('keypress', '#cariNamaPegawai', function(e) {
            if (e.keyCode === 13) {
                let tab_name = 'telaah_pemeriksaan';
                loadPegawai(tab_name);
            }
        });

        $(document).on('keypress', '#cariNoRm', function(e) {
            if (e.keyCode === 13) {
                let tab_name = 'telaah_pemeriksaan';
                loadPegawai(tab_name);
            }
        });
        

        $(document).on('click', '#tabelDaftarPegawai tr', function() {
            $('#tabelDaftarPegawai tr').removeClass('selected');
            $(this).addClass('selected');
            var rowData = tabelPegawai.row(this).data();
            $('#hiddenRiwayatKodePegawai').val(rowData.kodePegawai);
            loadRiwayatPemeriksaan();
        });

        $(document).on('click', '#btnCariTelaahMandiri', function() {
            let tab_name = 'telaah_mandiri';
            loadPegawai(tab_name);
        });

        $(document).on('keypress', '#cariNamaPegawaiTelaahMandiri', function(e) {
            if (e.keyCode === 13) {
                let tab_name = 'telaah_mandiri';
                loadPegawai(tab_name);
            }
        });

        $(document).on('keypress', '#cariNoRmTelaahMandiri', function(e) {
            if (e.keyCode === 13) {
                let tab_name = 'telaah_mandiri';
                loadPegawai(tab_name);
            }
        });

        $(document).on('click', '#btnCariPemeriksaanK3', function() {
            let tab_name = 'hasil_pemeriksaan_k3';
            loadPegawai(tab_name);
        });

        $(document).on('keypress', '#cariKodePegawaiPemeriksaanK3', function(e) {
            if (e.keyCode === 13) {
                let tab_name = 'hasil_pemeriksaan_k3';
                loadPegawai(tab_name);
            }
        });

        $(document).on('keypress', '#cariNoRmPemeriksaanK3', function(e) {
            if (e.keyCode === 13) {
                let tab_name = 'hasil_pemeriksaan_k3';
                loadPegawai(tab_name);
            }
        });

        $(document).on('click', '#tabelDaftarPegawaiTelaahMandiri tr', function() {
            $('#tabelDaftarPegawaiTelaahMandiri tr').removeClass('selected');
            $(this).addClass('selected');
            var rowData = tabelDaftarPegawaiTelaahMandiri.row(this).data();
            $('#hiddenRiwayatKodePegawaiTelaahMandiri').val(rowData.kodePegawai);
            loadRiwayatPemeriksaanTelaahMandiri();
        });


        $(document).on('click', '#tabelDaftarPegawaiPemeriksaanK3 tr', function() {
            $('#tabelDaftarPegawaiPemeriksaanK3 tr').removeClass('selected');
            $(this).addClass('selected');
            var rowData = tabelDaftarPegawaiPemeriksaanK3.row(this).data();
            $('#hiddenRiwayatKodePegawaiHasilK3').val(rowData.kodePegawai);
            loadRiwayatHasilPemeriksaanK3();
        });

        $(document).on('click', '#tabelRiwayatPemeriksaan tr', function() {
            $('#tabelRiwayatPemeriksaan tr').removeClass('selected');
            $(this).addClass('selected');
        });

        $(document).on('click', '#tabelRiwayatPemeriksaanHasilK3 tr', function() {
            $('#tabelRiwayatPemeriksaanHasilK3 tr').removeClass('selected');
            $(this).addClass('selected');
        });

        $(document).on('click', '#btnUploadDokumen', function() {
            simpanTelaah();
        });

        $(document).on('click', '#btnSimpanTelaahMandiri', function() {
            simpanTelaahMandiri();
        });


        $(document).on('click', '#btnSimpanHasilPemeriksaanK3', function() {
            simpanHasilPemeriksaanK3();
        });

        tabelDiagnosa = $('#tabelDiagnosa').DataTable({
            scrollY: '360px',
            scrollX: true,
            pagingType: 'full_numbers',
            pageLength: 10,
            bLengthChange: false,
            bFilter: true,
            keys: true,
            deferRender: true,
            searching: false,
            dom: '<"top"f>tp',
            autowidth: false,
            columnDefs: [],
            sorting: false,
            columns: [{
                    data: null,
                    name: 'NO',
                    title: 'NO.',
                    class: 'center',
                    sorting: false,
                    width: '5%'
                },
                {
                    data: 'NAMA_JENIS_DIAGNOSA_DKT',
                    name: 'NAMA_JENIS_DIAGNOSA_DKT',
                    title: 'JENIS DIAGNOSA',
                    sorting: false
                },
                {
                    data: 'KODE_JENIS_DIAGNOSA_DKT',
                    name: 'KODE_JENIS_DIAGNOSA_DKT',
                    title: 'KODE',
                    visible: false,
                    sorting: false
                },
                {
                    data: 'KET_DIAG',
                    name: 'KET_DIAG',
                    title: 'KETERANGAN',
                    sorting: false
                },
                {
                    data: 'NAMA_ICD10',
                    name: 'NAMA_ICD10',
                    title: 'NAMA ICD10',
                    sorting: false
                },
                {
                    data: 'KODE_ICD10',
                    name: 'KODE_ICD10',
                    title: 'KODE',
                    class: 'center',
                    sorting: false
                },
                {
                    data: null,
                    title: 'BATAL',
                    className: 'center nowrap',
                    sorting: false,
                    width: '5%',
                    render: function(data, type, full, meta) {
                        var html = '';
                        if (data.IS_BATAL == '1') {
                            html += '<span class="label label-danger">Batal</span>';
                        }
                        return html;
                    }
                },
            ],
            rowCallback: function(row, data, index) {
                var page_info = tabelDiagnosa.page.info();
                var page = page_info.page;
                var start = page_info.start;
                var no = start + index + 1;
                $(row).find('td:eq(0)').html(no);
                $('td', row).attr('nowrap', 'nowrap');
            }
        });

        tabelDiagnosaRm = $('#tabelDiagnosaRm').DataTable({
            scrollY: '360px',
            scrollX: true,
            pagingType: 'full_numbers',
            pageLength: 10,
            bLengthChange: false,
            bFilter: true,
            keys: true,
            deferRender: true,
            searching: false,
            dom: '<"top"f>tp',
            autowidth: false,
            columnDefs: [],
            sorting: false,
            columns: [{
                    data: null,
                    name: 'NO',
                    title: 'NO.',
                    class: 'center',
                    sorting: false,
                    width: '5%'
                },
                {
                    data: 'NAMA_JENIS_DIAGNOSA',
                    name: 'NAMA_JENIS_DIAGNOSA',
                    title: 'JENIS DIAGNOSA',
                    sorting: false
                },
                {
                    data: 'KODE_JENIS_DIAGNOSA',
                    name: 'KODE_JENIS_DIAGNOSA',
                    title: 'KODE',
                    visible: false,
                    sorting: false
                },
                {
                    data: 'KET_DIAG',
                    name: 'KET_DIAG',
                    title: 'KETERANGAN',
                    sorting: false
                },
                {
                    data: 'NAMA_ICD10',
                    name: 'NAMA_ICD10',
                    title: 'NAMA ICD10',
                    sorting: false
                },
                {
                    data: 'KODE_ICD10',
                    name: 'KODE_ICD10',
                    title: 'KODE',
                    class: 'center',
                    sorting: false
                },
                {
                    data: null,
                    title: 'BATAL',
                    className: 'center nowrap',
                    sorting: false,
                    width: '5%',
                    render: function(data, type, full, meta) {
                        var html = '';
                        if (data.IS_BATAL == '1') {
                            html += '<span class="label label-danger">Batal</span>';
                        }
                        return html;
                    }
                },
            ],
            rowCallback: function(row, data, index) {
                var page_info = tabelDiagnosaRm.page.info();
                var page = page_info.page;
                var start = page_info.start;
                var no = start + index + 1;
                $(row).find('td:eq(0)').html(no);
                $('td', row).attr('nowrap', 'nowrap');
            }
        });

        tabelTindakan = $('#tabelTindakan').DataTable({
            scrollY: '360px',
            scrollX: true,
            pagingType: 'full_numbers',
            pageLength: 10,
            bLengthChange: false,
            bFilter: true,
            keys: true,
            deferRender: true,
            searching: false,
            dom: '<"top"f>tp',
            autowidth: false,
            columnDefs: [],
            sorting: false,
            columns: [{
                    data: 'NO_URUT',
                    name: 'NO_URUT',
                    title: 'NO.',
                    class: 'center',
                    sorting: false,
                    width: '5%'
                },
                {
                    data: null,
                    title: 'WAKTU',
                    width: '10%',
                    className: 'center nowrap',
                    sorting: false,
                    render: function(data, type, full, meta) {
                        var html = '';
                        if (data.TGL_PELAYANAN) {
                            html += data.TGL_PELAYANAN + ' ';
                        }
                        if (data.JAM_PELAYANAN) {
                            html += data.JAM_PELAYANAN;
                        }
                        return html;
                    }
                },
                {
                    data: 'NAMA_UNIT_INSTALASI',
                    name: 'NAMA_UNIT_INSTALASI',
                    title: 'INSTALASI',
                    sorting: false,
                    width: '10%'
                },
                {
                    data: 'NAMA_PRODUK',
                    name: 'NAMA_PRODUK',
                    title: 'TINDAKAN',
                    sorting: false
                },
                {
                    data: 'PELAKSANA_TEXT',
                    name: 'PELAKSANA_TEXT',
                    title: 'PELAKSANA',
                    sorting: false
                },
            ],
            rowCallback: function(row, data, index) {
                $('td', row).attr('nowrap', 'nowrap');
            }
        });

        $(document).on('shown.bs.tab', 'a[data-toggle="tab"]', function(e) {
            var target = $(e.target).attr('href');
            if (target === '#tab_telaah_k3_mandiri') {
                tabelDaftarPegawaiTelaahMandiri.columns.adjust();
                tabelRiwayatPemeriksaanTelaahMandiri.columns.adjust();
            }
            
            if (target === '#tab_hasil_pemeriksaan_k3') {
                tabelDaftarPegawaiPemeriksaanK3.columns.adjust();
                tabelRiwayatPemeriksaanHasilK3.columns.adjust();
            }

        });

        tabelKunjunganLab = $('#tabelKunjunganLab').DataTable({
            scrollY: '160px',
            scrollX: true,
            pagingType: false,
            pageLength: 10,
            bLengthChange: false,
            bFilter: true,
            keys: true,
            deferRender: true,
            searching: false,
            dom: 'ft',
            autowidth: false,
            columnDefs: [],
            columns: [{
                    data: null,
                    name: 'NO',
                    title: 'NO.',
                    class: 'center',
                    sorting: false,
                    width: '5%'
                },
                {
                    data: 'TKPAS_ID',
                    name: 'TKPAS_ID',
                    title: '',
                    class: 'center',
                    sorting: false,
                    visile: false
                },
                {
                    data: 'NOREG',
                    name: 'NOREG',
                    title: 'NO. REGISTRASI',
                    class: 'center',
                    sorting: false,
                    width: '30%'
                },
                {
                    data: 'TGL',
                    name: 'TGL',
                    title: 'TANGGAL',
                    class: 'center',
                    sorting: false,
                    width: '30%'
                },
                {
                    data: 'NAMA_UNIT',
                    name: 'NAMA_UNIT',
                    title: 'NAMA UNIT',
                    class: 'center',
                    sorting: false
                },
            ],
            rowCallback: function(row, data, index) {
                var page_info = tabelKunjunganLab.page.info();
                var page = page_info.page;
                var start = page_info.start;
                var no = start + index + 1;
                $(row).find('td:eq(0)').html(no);
                $('td', row).attr('nowrap', 'nowrap');
            }
        });

        tabelKunjunganRadiologi = $('#tabelKunjunganRadiologi').DataTable({
            scrollY: '160px',
            scrollX: true,
            pagingType: false,
            pageLength: 10,
            bLengthChange: false,
            bFilter: true,
            keys: true,
            deferRender: true,
            searching: false,
            dom: 'ft',
            autowidth: false,
            columnDefs: [],
            columns: [{
                    data: null,
                    name: 'NO',
                    title: 'NO.',
                    class: 'center',
                    sorting: false,
                    width: '5%'
                },
                {
                    data: 'TKPAS_ID',
                    name: 'TKPAS_ID',
                    title: '',
                    class: 'center',
                    sorting: false,
                    visile: false
                },
                {
                    data: 'NOREG',
                    name: 'NOREG',
                    title: 'NO. REGISTRASI',
                    class: 'center',
                    sorting: false,
                    width: '30%'
                },
                {
                    data: 'TGL',
                    name: 'TGL',
                    title: 'TANGGAL',
                    class: 'center',
                    sorting: false,
                    width: '30%'
                },
                {
                    data: 'NAMA_UNIT',
                    name: 'NAMA_UNIT',
                    title: 'NAMA UNIT',
                    class: 'center',
                    sorting: false
                },
            ],
            rowCallback: function(row, data, index) {
                var page_info = tabelKunjunganRadiologi.page.info();
                var page = page_info.page;
                var start = page_info.start;
                var no = start + index + 1;
                $(row).find('td:eq(0)').html(no);
                $('td', row).attr('nowrap', 'nowrap');
            }
        });

        $(document).on('click', '#tabelKunjunganLab tr', function() {
            $('#tabelKunjunganLab tr').removeClass('selected');
            $(this).addClass('selected');
            var rowData = tabelKunjunganLab.row(this).data();
            viewHasilLab(rowData.TKPAS_ID);
        });

        $(document).on('click', '#tabelKunjunganRadiologi tr', function() {
            $('#tabelKunjunganRadiologi tr').removeClass('selected');
            $(this).addClass('selected');
            var rowData = tabelKunjunganRadiologi.row(this).data();
            viewHasilRadiologi(rowData.TKPAS_ID);
        });

        $(document).on('click', '#btnTambahTelaahMandiri', function() {
            if($('#hiddenRiwayatKodePegawaiTelaahMandiri').val() != ''){
                clearForm('formUploadTelaahMandiri');
                $('#modalTelaahMandiri').modal('show');
                $('#namaPembuatTelaahMandiri').val(namaPegawai);
                $('#tglTelaahMandiri').val(getServerDate()+' '+getServerTime());
            }
            else{
                bootbox.alert('Pilih Pegawai Terlebih Dahulu.');
            }
        });

        $(document).on('click', '#btnTambahPemeriksaanK3', function() {
            if($('#hiddenRiwayatKodePegawaiHasilK3').val() != ''){
                clearForm('formHasilPemeriksaanK3');
                $('#modalHasilPemeriksaanK3').modal('show');
                $('#tglHasilPemeriksaan').val(getServerDate());
            }
            else{
                bootbox.alert('Pilih Pegawai Terlebih Dahulu.');
            }
        });
    });

    function ubahHasilPemeriksaanK3(id) {
        var kodePegawai = $('#hiddenRiwayatKodePegawaiHasilK3').val();
        $.ajax({
            url: "<?php echo site_url('sdm/trans_input_telaah_pemeriksaan_pegawai/loadRiwayatHasilPemeriksaanK3ById') ?>",
            type: 'post',
            data: {
                id: id,
                kodePegawai:kodePegawai
            },
            dataType: 'json',
            beforeSend: function() {
                showLoadingNotification();
            },
            success: function(response) {
                if (response.status) {
                    clearForm('formHasilPemeriksaanK3');
                    $('#idHasilPemeriksaanK3').val(response.data.THPK_ID);
                    $('#tglHasilPemeriksaan').val(response.data.THPK_TGL_PERIKSA);
                    $('#THPK_SISTOLE').val(response.data.THPK_SISTOLE);
                    $('#THPK_DIASTOLE').val(response.data.THPK_DIASTOLE);
                    $('#THPK_BB').val(response.data.THPK_BB);
                    $('#THPK_TB').val(response.data.THPK_TB);
                    $('#THPK_LINGKAR_PINGGANG').val(response.data.THPK_LINGKAR_PINGGANG);
                    $('#THPK_GDS').val(response.data.THPK_GDS);
                    $('#THPK_KOLESTEROL').val(response.data.THPK_KOLESTEROL);
                    $('#THPK_KESIMPULAN').val(response.data.THPK_KESIMPULAN);
                    $('#THPK_REKOMENDASI').val(response.data.THPK_REKOMENDASI);
                    $('#modalHasilPemeriksaanK3').modal('show');

                } else {
                    if (response.msg) {
                        bootbox.alert(response.msg);
                    }
                    else{
                        bootbox.alert('Data tidak ditemukan');
                    }
                }
            },
            complete: function() {
                hideLoadingNotification();
            }
        });
    }


    function ubahTelaahMandiri(id) {
        var kodePegawai = $('#hiddenRiwayatKodePegawaiTelaahMandiri').val();
        $.ajax({
            url: "<?php echo site_url('sdm/trans_input_telaah_pemeriksaan_pegawai/loadRiwayatPemeriksaanTelaahMandiriById') ?>",
            type: 'post',
            data: {
                id: id,
                kodePegawai:kodePegawai
            },
            dataType: 'json',
            beforeSend: function() {
                showLoadingNotification();
            },
            success: function(response) {
                if (response.status) {
                    clearForm('formUploadTelaahMandiri');
                    $('#idTelaahMandiri').val(response.data.ID);
                    $('#kesimpulanTelaahMandiri').val(response.data.KESIMPULAN);
                    $('#rekomendasiTelaahMandiri').val(response.data.REKOMENDASI);
                    $('#namaPembuatTelaahMandiri').val(namaPegawai);
                    $('#tglTelaahMandiri').val(getServerDate()+' '+getServerTime());
                    $('#modalTelaahMandiri').modal('show');

                } else {
                    if (response.msg) {
                        bootbox.alert(response.msg);
                    }
                    else{
                        bootbox.alert('Data tidak ditemukan');
                    }
                }
            },
            complete: function() {
                hideLoadingNotification();
            }
        });
    }

    if (typeof window.clearForm !== 'function') {
            function clearForm(container, notSelector) {
                    $('#' + container).find('input:text, input:hidden, select, textarea').not(notSelector).each(function (i, val) {
                            var $this = $(this);
                            if ($this.prop('tagName').toLowerCase() == 'select') {
                                    $this.val($(this).find('option').eq(0).val());
                                    $this.val($(this).find('option').eq(0).val()).trigger('change.select2');
                            } else {
                                if ($this.attr('type') === 'checkbox') {
                                    $this.prop('checked', false);
                                } else if ($this.attr('type') === 'radio') {
                                    var elmName = $this.prop('name');

                                    $('[name="' + elmName + '"]:first').prop('checked', true);
                                }
                                if ($this.attr('type') !== 'radio' && $this.attr('type') !== 'checkbox') {
                                    $this.val('');
                                }
                            }
                    });
            }
    }

    function cariPegawai(idSatker, select_name) {
        $.ajax({
            url: "<?php echo site_url('sdm/trans_input_telaah_pemeriksaan_pegawai/get_pegawai') ?>",
            type: 'post',
            data: {
                satker: idSatker
            },
            dataType: 'json',
            beforeSend: function() {
                showLoadingNotification();
                if(select_name == 'cariSatker'){
                    $('#cariKodePegawai').html('');
                    $('#cariNoRm').val('');
                }
                else if(select_name == 'cariSatkerPemeriksaanK3'){
                    $('#cariKodePegawaiPemeriksaanK3').html('');
                    $('#cariNoRmPemeriksaanK3').val('');
                }
                else{
                    $('#cariKodePegawaiTelaahMandiri').html('');
                    $('#cariNoRmTelaahMandiri').val('');
                }
            },
            success: function(response) {
                if(select_name == 'cariSatker'){
                    $('#cariKodePegawai').html(response);
                    $('#cariKodePegawai').select2({
                        theme: "bootstrap",
                        width: '100%'
                    });
                }
                else if(select_name == 'cariSatkerPemeriksaanK3'){
                    $('#cariKodePegawaiPemeriksaanK3').html(response);
                    $('#cariKodePegawaiPemeriksaanK3').select2({
                        theme: "bootstrap",
                        width: '100%'
                    });
                }

                else{
                    $('#cariKodePegawaiTelaahMandiri').html(response);
                    $('#cariKodePegawaiTelaahMandiri').select2({
                        theme: "bootstrap",
                        width: '100%'
                    });
                }
            },
            complete: function() {
                hideLoadingNotification();
            }
        });
    }

    function loadPegawai(tab_name) {
        let data_filter = '';
        if(tab_name == 'telaah_pemeriksaan'){
            data_filter = $('#formFilter').serializeObject();
        }
        else if(tab_name == 'hasil_pemeriksaan_k3'){
            data_filter = {
                "cariSatker" : $('#cariSatkerPemeriksaanK3').val(),
                "cariKodePegawai" : $('#cariKodePegawaiPemeriksaanK3').val(),
                "cariNoRm" : $('#cariNoRmPemeriksaanK3').val()
            }
        }
        else{
            data_filter = {
                "cariSatker" : $('#cariSatkerTelaahMandiri').val(),
                "cariKodePegawai" : $('#cariKodePegawaiTelaahMandiri').val(),
                "cariNoRm" : $('#cariNoRmTelaahMandiri').val()
            }
        }

        $.ajax({
            url: "<?php echo site_url('sdm/trans_input_telaah_pemeriksaan_pegawai/cari_pegawai') ?>",
            type: 'post',
            data: data_filter,
            dataType: 'json',
            beforeSend: function() {
                showLoadingNotification();
                if(tab_name == 'telaah_pemeriksaan'){
                    tabelPegawai.clear().draw();
                    tabelRiwayatPemeriksaan.clear().draw();
                }
                else if(tab_name == 'hasil_pemeriksaan_k3'){
                    tabelDaftarPegawaiPemeriksaanK3.clear().draw();
                    tabelRiwayatPemeriksaanHasilK3.clear().draw();
                }
                else{
                    tabelDaftarPegawaiTelaahMandiri.clear().draw();
                }
            },
            success: function(response) {
                if (response.status) {
                    if(tab_name == 'telaah_pemeriksaan'){
                        tabelPegawai.rows.add(response.data).draw();
                        tabelPegawai.columns.adjust();
                    }
                    if(tab_name == 'hasil_pemeriksaan_k3'){
                        tabelDaftarPegawaiPemeriksaanK3.rows.add(response.data).draw();
                        tabelDaftarPegawaiPemeriksaanK3.columns.adjust();
                    }
                    else{
                        tabelDaftarPegawaiTelaahMandiri.rows.add(response.data).draw();
                        tabelDaftarPegawaiTelaahMandiri.columns.adjust();
                    }
                } else {
                    if (response.msg) {
                        bootbox.alert(response.msg);
                    }
                }
            },
            complete: function() {
                hideLoadingNotification();
            }
        });
    }

    function loadRiwayatPemeriksaan() {
        var kodePegawai = $('#hiddenRiwayatKodePegawai').val();
        $.ajax({
            url: "<?php echo site_url('sdm/trans_input_telaah_pemeriksaan_pegawai/load_riwayat_pemeriksaan') ?>",
            type: 'post',
            data: {
                kodePegawai: kodePegawai
            },
            dataType: 'json',
            beforeSend: function() {
                showLoadingNotification();
                tabelRiwayatPemeriksaan.clear().draw();
            },
            success: function(response) {
                if (response.status) {
                    tabelRiwayatPemeriksaan.rows.add(response.data).draw();
                    tabelRiwayatPemeriksaan.columns.adjust();
                } else {
                    if (response.msg) {
                        bootbox.alert(response.msg);
                    }
                }
            },
            complete: function() {
                hideLoadingNotification();
            }
        });
    }

    function loadRiwayatPemeriksaanTelaahMandiri() {
        var kodePegawai = $('#hiddenRiwayatKodePegawaiTelaahMandiri').val();
        $.ajax({
            url: "<?php echo site_url('sdm/trans_input_telaah_pemeriksaan_pegawai/loadRiwayatPemeriksaanTelaahMandiri') ?>",
            type: 'post',
            data: {
                kodePegawai: kodePegawai
            },
            dataType: 'json',
            beforeSend: function() {
                showLoadingNotification();
                tabelRiwayatPemeriksaanTelaahMandiri.clear().draw();
            },
            success: function(response) {
                if (response.status) {
                    tabelRiwayatPemeriksaanTelaahMandiri.rows.add(response.data).draw();
                    tabelRiwayatPemeriksaanTelaahMandiri.columns.adjust();
                    $("#panel-telaah").animate({
                        // scrollTop: $("#tabelRiwayatPemeriksaanTelaahMandiri").offset().top
                        scrollTop: $("#tabelRiwayatPemeriksaanTelaahMandiri").offset().top
                    }, 2000);
                } else {
                    if (response.msg) {
                        bootbox.alert(response.msg);
                    }
                }
            },
            complete: function() {
                hideLoadingNotification();
            }
        });
    }

    function loadRiwayatHasilPemeriksaanK3() {
        var kodePegawai = $('#hiddenRiwayatKodePegawaiHasilK3').val();
        $.ajax({
            url: "<?php echo site_url('sdm/trans_input_telaah_pemeriksaan_pegawai/loadRiwayatHasilPemeriksaanK3') ?>",
            type: 'post',
            data: {
                kodePegawai: kodePegawai
            },
            dataType: 'json',
            beforeSend: function() {
                showLoadingNotification();
                tabelRiwayatPemeriksaanHasilK3.clear().draw();
            },
            success: function(response) {
                if (response.status) {
                    tabelRiwayatPemeriksaanHasilK3.rows.add(response.data).draw();
                    tabelRiwayatPemeriksaanHasilK3.columns.adjust();
                    $("#panel-telaah").animate({
                        // scrollTop: $("#tabelRiwayatPemeriksaanHasilK3").offset().top
                        scrollTop: $("#tabelRiwayatPemeriksaanHasilK3").offset().top
                    }, 2000);
                } else {
                    if (response.msg) {
                        bootbox.alert(response.msg);
                    }
                }
            },
            complete: function() {
                hideLoadingNotification();
            }
        });
    }

    function viewTelaah(idTelaah) {
        params = 'id=' + idTelaah;
        window.open('<?php echo site_url('sdm/trans_input_telaah_pemeriksaan_pegawai/view_telaah'); ?>?' + params, "Preview", "width=600 height=800,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
    }

    function viewTelaahMandiri(idTelaah) {
        params = 'id=' + idTelaah;
        window.open('<?php echo site_url('sdm/trans_input_telaah_pemeriksaan_pegawai/view_telaah_mandiri'); ?>?' + params, "Preview", "width=600 height=800,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
    }

    function viewHasilLuar(idPemeriksaan) {
        params = 'id=' + idPemeriksaan;
        window.open('<?php echo site_url('sdm/trans_input_telaah_pemeriksaan_pegawai/view_hasil_luar'); ?>?' + params, "Preview", "width=600 height=800,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
    }

    function viewDiagnosa(idPemeriksaan) {
        $('#modalViewDiagnosa').modal('show');
        $.ajax({
            url: "<?php echo site_url('emr/form/load_diagnosa_dokter') ?>",
            type: 'post',
            data: {
                kode_kunjungan: idPemeriksaan
            },
            dataType: 'json',
            beforeSend: function() {
                showLoadingNotification();
                tabelDiagnosa.clear().draw();
                tabelDiagnosaRm.clear().draw();
            },
            success: function(response) {
                if (response.data) {
                    tabelDiagnosa.rows.add(response.data).draw();
                    tabelDiagnosa.order([2, 'asc']).draw();
                    tabelDiagnosaRm.rows.add(response.data).draw();
                    tabelDiagnosaRm.order([2, 'asc']).draw();
                    $('.nav-tabs a[href="#tabDiagnosaDokter"]').tab('show');
                    tabelDiagnosa.columns.adjust();
                    tabelDiagnosaRm.columns.adjust();
                } else {
                    if (response.msg) {
                        bootbox.alert(response.msg);
                    }
                }
            },
            complete: function() {
                hideLoadingNotification();
            }
        });
    }

    function viewLab(idPemeriksaan) {
        $('#modalViewLab').modal('show');
        $('#divHasilLab').hide();
        $.ajax({
            url: "<?php echo site_url('sdm/trans_input_telaah_pemeriksaan_pegawai/get_kunjungan_lab') ?>",
            type: 'post',
            data: {
                id: idPemeriksaan
            },
            dataType: 'json',
            beforeSend: function() {
                showLoadingNotification();
                tabelKunjunganLab.clear().draw();
            },
            success: function(response) {
                if (response.status) {
                    tabelKunjunganLab.rows.add(response.data).draw();
                    tabelKunjunganLab.columns.adjust();
                }
            },
            complete: function() {
                hideLoadingNotification();
            }
        });
    }

    function viewHasilLab(idKunjungan) {
        $.ajax({
            url: "<?php echo site_url('emr/form/hasil_lab') ?>",
            type: 'post',
            data: {
                'pasien[tkpas_id]': idKunjungan
            },
            dataType: 'html',
            beforeSend: function() {
                showLoadingNotification();
                $('#divHasilLab').html('');
            },
            success: function(response) {
                $('#divHasilLab').show();
                $('#divHasilLab').html(response);
            },
            complete: function() {
                hideLoadingNotification();
            }
        });
    }

    function viewRadiologi(idPemeriksaan) {
        $('#modalViewRadiologi').modal('show');
        $('#divHasilRadiologi').html('');
        $.ajax({
            url: "<?php echo site_url('sdm/trans_input_telaah_pemeriksaan_pegawai/get_kunjungan_radiologi') ?>",
            type: 'post',
            data: {
                id: idPemeriksaan
            },
            dataType: 'json',
            beforeSend: function() {
                showLoadingNotification();
                tabelKunjunganRadiologi.clear().draw();
            },
            success: function(response) {
                if (response.status) {
                    tabelKunjunganRadiologi.rows.add(response.data).draw();
                    tabelKunjunganRadiologi.columns.adjust();
                }
            },
            complete: function() {
                hideLoadingNotification();
            }
        });
    }

    function viewHasilRadiologi(idKunjungan) {
        $.ajax({
            url: "<?php echo site_url('emr/form/hasil_radiologi') ?>",
            type: 'post',
            data: {
                'pasien[tkpas_id]': idKunjungan,
                'pasien[hide_photo]': '1'
            },
            dataType: 'html',
            beforeSend: function() {
                showLoadingNotification();
                $('#divHasilRadiologi').html('');
            },
            success: function(response) {
                $('#divHasilRadiologi').html(response);
                $('#tabHasilRadiologi .listTindakanRadiologi:first').click();
            },
            complete: function() {
                hideLoadingNotification();
            }
        });
    }

    function viewTindakan(idPemeriksaan) {
        $('#modalViewTindakan').modal('show');
        $.ajax({
            url: "<?php echo site_url('sdm/trans_input_telaah_pemeriksaan_pegawai/get_tindakan') ?>",
            type: 'post',
            data: {
                id: idPemeriksaan
            },
            dataType: 'json',
            beforeSend: function() {
                showLoadingNotification();
                tabelTindakan.clear().draw();
            },
            success: function(response) {
                if (response.data) {
                    tabelTindakan.rows.add(response.data).draw();
                    tabelTindakan.columns.adjust();
                } else {
                    if (response.msg) {
                        bootbox.alert(response.msg);
                    }
                }
            },
            complete: function() {
                hideLoadingNotification();
            }
        });
    }

    function uploadTelaah(idTelaah, rs, idKunjungan, tanggalTelaah, namaTelaah, kesimpulan, rekomendasi) {
        if (idTelaah != 'null') {
            $('#hiddenTelaahId').val(idTelaah);
            if (tanggalTelaah != 'null') {
                $('#telaahTanggalUpload').val(tanggalTelaah);
            } else {
                $('#telaahTanggalUpload').val('');
            }
            if (namaTelaah != 'null') {
                $('#telaahNamaUploader').val(namaTelaah);
            } else {
                $('#telaahNamaUploader').val('');
            }
        } else {
            $('#hiddenTelaahId').val('');
            $('#telaahTanggalUpload').val("<?php echo date('d-m-Y H:i'); ?>");
            $('#telaahNamaUploader').val("<?php echo $detailUser['namaPegawai']; ?>");
        }
        if (rs != 'null') {
            $('#hiddenTelaahRs').val(rs);
        } else {
            $('#hiddenTelaahRs').val('');
        }
        if (idKunjungan != 'null') {
            $('#hiddenTelaahIdKunjungan').val(idKunjungan);
        } else {
            $('#hiddenTelaahIdKunjungan').val('');
        }
        $('#telaahInputFile').val('');
        if (kesimpulan != 'null') {
            $('#telaahKesimpulan').val(kesimpulan);
        } else {
            $('#telaahKesimpulan').val('');
        }
        if (rekomendasi != 'null') {
            $('#telaahRekomendasi').val(rekomendasi);
        } else {
            $('#telaahRekomendasi').val('');
        }
        $('#modalUploadTelaah').modal('show');
    }

    function simpanTelaah() {
        var data = new FormData($('#formUploadTelaah')[0]);
        $.ajax({
            url: '<?php echo site_url("sdm/trans_input_telaah_pemeriksaan_pegawai/simpan_telaah") ?>',
            dataType: 'json',
            type: 'POST',
            enctype: 'multipart/form-data',
            processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
            contentType: false,
            cache: false,
            data: data,
            beforeSend: function(xhr) {
                showLoadingNotification();
            },
            success: function(response) {
                if (response.status) {
                    $('#modalUploadTelaah').modal('hide');
                    loadRiwayatPemeriksaan();
                }
                bootbox.alert(response.msg);
            },
            error: function(xhr) {},
            complete: function(jqXHR) {
                hideLoadingNotification();
            }
        });
    }

    function simpanTelaahMandiri() {
        var data = new FormData($('#formUploadTelaahMandiri')[0]);
        let kodePegawai = $('#hiddenRiwayatKodePegawaiTelaahMandiri').val();
        data.append('kodePegawai', kodePegawai);

        $.ajax({
            url: '<?php echo site_url("sdm/trans_input_telaah_pemeriksaan_pegawai/simpan_telaah_mandiri") ?>',
            dataType: 'json',
            type: 'POST',
            enctype: 'multipart/form-data',
            processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
            contentType: false,
            cache: false,
            data: data,
            beforeSend: function(xhr) {
                showLoadingNotification();
            },
            success: function(response) {
                if (response.status) {
                    $('#modalTelaahMandiri').modal('hide');
                    loadRiwayatPemeriksaanTelaahMandiri();
                }
                bootbox.alert(response.msg);
            },
            error: function(xhr) {},
            complete: function(jqXHR) {
                hideLoadingNotification();
            }
        });
    }

    function simpanHasilPemeriksaanK3() {
        var data = new FormData($('#formHasilPemeriksaanK3')[0]);
        let kodePegawai = $('#hiddenRiwayatKodePegawaiHasilK3').val();
        data.append('kodePegawai', kodePegawai);

        $.ajax({
            url: '<?php echo site_url("sdm/trans_input_telaah_pemeriksaan_pegawai/simpan_hasil_pemeriksaan_k3") ?>',
            dataType: 'json',
            type: 'POST',
            enctype: 'multipart/form-data',
            processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
            contentType: false,
            cache: false,
            data: data,
            beforeSend: function(xhr) {
                showLoadingNotification();
            },
            success: function(response) {
                if (response.status) {
                    $('#modalHasilPemeriksaanK3').modal('hide');
                    loadRiwayatHasilPemeriksaanK3();
                }
                bootbox.alert(response.msg);
            },
            error: function(xhr) {},
            complete: function(jqXHR) {
                hideLoadingNotification();
            }
        });
    }

    // loading
    function showLoadingNotification(msg) {
        if (msg == '' || msg == undefined) {
            msg = 'Loading...';
        }
        $('#loading-notif').text(msg);
        $('#loading').modal('show');
    }

    function hideLoadingNotification() {
        $('#loading').modal('hide');
    }

    function showSpinner(idTag) {
        $('#' + idTag).addClass('panel-loading');
    }

    function removeSpinner(idTag) {
        $('#' + idTag).removeClass('panel-loading');
    }
</script>
<?php
$this->load->view('view_general');