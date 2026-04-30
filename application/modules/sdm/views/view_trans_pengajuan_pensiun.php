<link href="<?php echo base_url('assets/css/bootstrap-multiselect.css') ?>" rel="stylesheet">
<style type="text/css">
    #formCariPengajuan table tr td {
        border: none;
    }

    #formCariPengajuan .input-group {
        margin-bottom: 5px;
    }

    #formCariPengajuan .input-group .input-group-addon:first-child {
        min-width: 130px;
        text-align: left;
    }

    #formKomunikasiPegawai .input-group {
        margin-top: 5px;
    }

    #formKomunikasiPegawai .input-group .input-group-addon:first-child {
        min-width: 100px;
        text-align: left;
    }

    table.dataTable thead .sorting, 
    table.dataTable thead .sorting_asc, 
    table.dataTable thead .sorting_desc {
        background : none;
    }

    .panel-loading {
        background: transparent url('<?php echo base_url('assets/img/spinner-box.gif') ?>') center center no-repeat;
    }

    .panel-loading > * {
        opacity: 0.2;
    }

    .kodeNamaNipAddOn {
        cursor: pointer;
    }

    .col-center {
        text-align: center;
    }
    .row-upper {
        vertical-align: top;
    }
    .nowrap{
        white-space: nowrap;
    }
</style>
<style type="text/css">
    .container {
        width: 100%;
        margin: 0;
        position: relative;
    }

    .panel-heading-small{
        padding:3px 4px;
    }

    .panel-body{
        padding: 5px;
    }

    .main-section > .row {
        width: 100%;
        box-sizing: border-box;
        position: relative;
        display: block;
        margin: 2px 0 5px 0;
    }

    .main-section .blur {
        filter: blur(2px);
        -webkit-filter: blur(2px);
        -moz-filter: blur(2px);
        -o-filter: blur(2px);
        -ms-filter: blur(2px);
        pointer-events: none;
    }

    /*.checkboxCustom{
        margin-left: 20px;
        margin-top: -5px;
    }*/
    #tableDataKunjungan tbody tr.selected {
        background-color: #BBDEFB;
    }

    #tree-resume-hist .expand-all {
        margin-bottom: 35px;
    }

    .no-border-radius {
        border-radius: 0px !important
    }

    table.dataTable tbody tr.table-primary {
        background-color: #d4c4d4;
        border-color: #d9230f;
        cursor: default;
    }
    button.multiselect {
        height: 32px;
    }
</style>
<!-- modal loading -->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="loading-notif" class="label label-important">Menyimpan</span>
    </div>
</div>

<div id="modalInputSk" class="modal hide fade">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
                <h5 class="modal-title" style="font-weight: bold;">INPUT SK PENSIUN</h5>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" id="formInputSk">
                    <div class="form-group">
                        <label for="inputSkNoSk" class="col-sm-3 control-label">No. SK</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="hidden" id="hiddenSkIdPengajuan" name="hiddenSkIdPengajuan" readonly>
                            <input class="form-control" type="text" id="inputSkNoSk" name="inputSkNoSk" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="inputSkTanggalSk" class="col-sm-3 control-label">Tgl. SK</label>
                        <div class="col-sm-7">
                            <div class="input-group input-group-sm date datetimepickerDMY">
                                <span class="input-group-addon" id="inputSkTanggalSkAddOn">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                                <input class="form-control inputmaskDMY" type="text" name="inputSkTanggalSk" id="inputSkTanggalSk" value="" aria-describedby="inputSkTanggalSkAddOn" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="inputSkTanggalBerlaku" class="col-sm-3 control-label">Tgl. Berlaku Pensiun</label>
                        <div class="col-sm-7">
                            <div class="input-group input-group-sm date datetimepickerDMY">
                                <span class="input-group-addon" id="inputSkTanggalBerlakuAddOn">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                                <input class="form-control inputmaskDMY" type="text" name="inputSkTanggalBerlaku" id="inputSkTanggalBerlaku" value="" aria-describedby="inputSkTanggalBerlakuAddOn" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="selectSkPegawaiTtd" class="col-sm-3 control-label">Pegawai TTD</label>
                        <div class="col-sm-7">
                            <select class="form-control" id="selectSkPegawaiTtd" name="selectSkPegawaiTtd"></select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="inputSkNamaPengesah" class="col-sm-3 control-label">Nama Pengesah</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="text" id="inputSkNamaPengesah" name="inputSkNamaPengesah">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="inputSkFileSk" class="col-sm-3 control-label">File SK</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="hidden" id="hiddenFileSk" name="hiddenFileSk" readonly>
                            <div id="groupBtnViewEditSk" style="display:none;">
                                <button id="btnInputSkViewSkPensiun" type="button" class="btn btn-sm btn-success" onclick=""><i class="glyphicon glyphicon-eye-open"></i>&nbsp&nbspLihat</button>
                                <button id="btnInputSkEditSkPensiun" type="button" class="btn btn-sm btn-warning" onclick="showInputFileSk(this)"><i class="glyphicon glyphicon-pencil"></i>&nbsp&nbspUbah</button>
                            </div>
                            <input class="control-label" type="file" id="inputSkFileSk" name="inputSkFileSk" accept=".pdf">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-3">
                        </div>
                        <div class="col-sm-7">
                            <input type="checkbox" id="inputSkStatusFinal" name="inputSkStatusFinal" value="1">
                            <label for="inputSkStatusFinal" class="checkbox" style="display:inline">Status Final</label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" id="btnSimpanSkPensiun">Simpan</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>

<div id="modalTambahPengajuan" class="modal hide fade">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
                <h5 id="titleModalTambahPengajuan" class="modal-title" style="font-weight: bold;">TAMBAH PENGAJUAN PENSIUN</h5>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" id="formTambahPengajuan">
                    <div class="form-group">
                        <label for="inputTambahKodePegawai" class="col-sm-4 control-label">Kode Pegawai</label>
                        <div class="col-sm-7">
                            <div class="input-group input-group-sm">
                                <span class="input-group-addon kodeNamaNipAddOn" id="tambahKodePegawaiAddOn">
                                    <span class="glyphicon glyphicon-pencil"></span>
                                </span>
                                <input class="form-control" type="hidden" id="hiddenTambahIdPengajuan" name="hiddenTambahIdPengajuan" readonly>
                                <input class="form-control kodeNamaNip" type="text" id="inputTambahKodePegawai" name="inputTambahKodePegawai" readonly required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="inputTambahNamaPegawai" class="col-sm-4 control-label">Nama Pegawai</label>
                        <div class="col-sm-7">
                            <div class="input-group input-group-sm">
                                <span class="input-group-addon kodeNamaNipAddOn" id="tambahNamaPegawaiAddOn">
                                    <span class="glyphicon glyphicon-pencil"></span>
                                </span>
                                <select class="form-control kodeNamaNip" id="selectTambahNamaPegawai" name="selectTambahNamaPegawai"></select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="inputTambahNip" class="col-sm-4 control-label"><?=strtoupper(LABEL_NIP)?></label>
                        <div class="col-sm-7">
                            <div class="input-group input-group-sm">
                                <span class="input-group-addon kodeNamaNipAddOn" id="tambahNipAddOn">
                                    <span class="glyphicon glyphicon-pencil"></span>
                                </span>
                                <input class="form-control kodeNamaNip" type="text" id="inputTambahNip" name="inputTambahNip" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="inputTambahKategoriPensiun" class="col-sm-4 control-label">Kategori Pensiun</label>
                        <div class="col-sm-7">
                            <select id="selectTambahKategoriPensiun" name="selectTambahKategoriPensiun" class="form-control" required>
                                <?php echo $kategoriPensiun;?>
                            </select>
                        </div>
                    </div>
                    <div id="divKategoriPensiunMD">
                        <div class="form-group">
                            <label for="inputTambahNamaAhliWaris" class="col-sm-4 control-label">Nama Ahli Waris</label>
                            <div class="col-sm-7">
                                <input class="form-control" type="text" id="inputTambahNamaAhliWaris" name="inputTambahNamaAhliWaris" value="">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputTambahNikAhliWaris" class="col-sm-4 control-label">NIK Ahli Waris</label>
                            <div class="col-sm-7">
                                <input class="form-control" type="text" id="inputTambahNikAhliWaris" name="inputTambahNikAhliWaris" value="">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputTambahAlamatAhliWaris" class="col-sm-4 control-label">Alamat Ahli Waris</label>
                            <div class="col-sm-7">
                                <textarea class="form-control" type="text" id="inputTambahAlamatAhliWaris" name="inputTambahAlamatAhliWaris" rows="3" style="resize: vertical;" spellcheck="false"></textarea>
                                <!-- <input class="form-control" type="text" id="inputTambahAlamatAhliWaris" name="inputTambahAlamatAhliWaris" value=""> -->
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputTambahAlamatPensiunAhliWaris" class="col-sm-4 control-label">Alamat Pensiun Ahli Waris</label>
                            <div class="col-sm-7">
                                <textarea class="form-control" type="text" id="inputTambahAlamatPensiunAhliWaris" name="inputTambahAlamatPensiunAhliWaris" rows="3" style="resize: vertical;" spellcheck="false"></textarea>
                                <!-- <input class="form-control" type="text" id="inputTambahAlamatPensiunAhliWaris" name="inputTambahAlamatPensiunAhliWaris" value=""> -->
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="inputTambahTanggalPengajuan" class="col-sm-4 control-label">Tgl. Pengajuan</label>
                        <div class="col-sm-7">
                            <div class="input-group input-group-sm">
                                <span class="input-group-addon" id="inputTambahTanggalPengajuanAddOn">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                                <input class="form-control inputmaskDMY" type="text" name="inputTambahTanggalPengajuan" id="inputTambahTanggalPengajuan" value="" aria-describedby="inputTambahTanggalPengajuanAddOn" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="inputTambahPengaju" class="col-sm-4 control-label">Pengaju</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="hidden" id="hiddenKodePengaju" name="hiddenKodePengaju" value="<?php echo $detailUser['kodePegawai']; ?>" readonly>
                            <input class="form-control" type="text" id="inputTambahPengaju" name="inputTambahPengaju" value="<?php echo $detailUser['namaPegawai']; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="inputAlamatPensiun" class="col-sm-4 control-label">Alamat Pensiun</label>
                        <div class="col-sm-7">
                            <textarea class="form-control" type="text" id="inputAlamatPensiun" name="inputAlamatPensiun" rows="3" style="resize: vertical;" spellcheck="false"></textarea>
                            <!-- <input class="form-control" type="text" id="inputAlamatPensiun" name="inputAlamatPensiun"> -->
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" id="btnSimpanPengajuan">Simpan</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>

<div id="modalUploadDokumen" class="modal hide fade">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
                <h5 class="modal-title" style="font-weight: bold;">UPLOAD BERKAS PENGAJUAN PENSIUN</h5>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" id="formUploadDokumen">
                    <input type="hidden" id="hiddenDtdpIdUpload" name="hiddenDtdpIdUpload" value="" readonly>
                    <input type="hidden" id="hiddenTppenIdUpload" name="hiddenTppenIdUpload" value="" readonly>
                    <input type="hidden" id="hiddenIsSimetrisUpload" name="hiddenIsSimetrisUpload" value="" readonly>
                    <input type="hidden" id="hiddenJenisFileUpload" name="hiddenJenisFileUpload" value="" readonly>
                    <input type="hidden" id="hiddenKodePegawaiUpload" name="hiddenKodePegawaiUpload" value="" readonly>
                    <input type="hidden" id="hiddenKodeDokumenUpload" name="hiddenKodeDokumenUpload" value="" readonly>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Nama Dokumen</label>
                        <div class="col-sm-7">
                            <label id="labelUploadKategoriDokumen" class="control-label" style="text-align: left;"></label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="inputUploadFileDokumen" class="col-sm-3 control-label">File Dokumen</label>
                        <div class="col-sm-7">
                            <div class="col-sm-4">
                                <input type="radio" id="radioUploadDokumenFile" class="control-label" name="radioUploadDokumen" value="file" checked>
                                <label for="radioUploadDokumenFile" class="control-label">Upload</label>
                            </div>
                            <div class="col-sm-4">
                                <input type="radio" id="radioUploadDokumenSimetris" class="control-label" name="radioUploadDokumen" value="simetris">
                                <label for="radioUploadDokumenSimetris" class="control-label">Simetris</label>
                            </div>
                            <div class="col-sm-4">
                                <input type="radio" id="radioUploadDokumenSimetrisAll" class="control-label" name="radioUploadDokumen" value="simetrisAll">
                                <label for="radioUploadDokumenSimetrisAll" class="control-label">Semua Dokumen</label>
                            </div>
                        </div>
                        <div id="divUploadDokumenFile" class="col-sm-7 col-sm-offset-3" style="display:block;">
                            <input class="control-label" type="file" id="inputUploadFileDokumen" name="inputUploadFileDokumen" accept=".pdf, .jpg, .jpeg, .gif, .png">
                        </div>
                        <div id="divUploadDokumenSimetris" class="col-sm-7 col-sm-offset-3" style="display:none;">
                            <table id="tblListDokumenSimetris" class="table" style="cursor: pointer; width: 100%;">
                                <thead>
                                    <tr>
                                        <th id="uploadDokumenSimetrisKol1"></th>
                                        <th id="uploadDokumenSimetrisKol2"></th>
                                        <th id="uploadDokumenSimetrisKol3">FILE</th>
                                        <th id="uploadDokumenSimetrisKol4">PILIH</th>
                                    </tr>
                                </thead>
                                <tbody id="tbdListDokumenSimetris">
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Nama Uploader</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="text" value="<?php echo $detailUser['namaPegawai']; ?>" readonly>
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

<div id="modalUploadDokumenPendukung" class="modal hide fade">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
                <h5 class="modal-title" style="font-weight: bold;">UPLOAD DOKUMEN PENDUKUNG</h5>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" id="formUploadDokumenPendukung">
                    <input type="hidden" id="hiddenDtdpIdUploadPendukung" name="hiddenDtdpIdUploadPendukung" value="" readonly>
                    <input type="hidden" id="hiddenTppenIdUploadPendukung" name="hiddenTppenIdUploadPendukung" value="" readonly>
                    <input type="hidden" id="hiddenKodeDokumenUploadPendukung" name="hiddenKodeDokumenUploadPendukung" value="" readonly>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Nama Dokumen</label>
                        <div class="col-sm-7">
                            <label id="labelUploadKategoriDokumenPendukung" class="control-label" style="text-align: left;"></label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="inputUploadFileDokumenPendukung" class="col-sm-3 control-label">File Dokumen</label>
                        <div class="col-sm-7">
                            <input class="control-label" type="file" id="inputUploadFileDokumenPendukung" name="inputUploadFileDokumenPendukung" accept=".pdf, .jpg, .jpeg, .gif, .png">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Nama Uploader</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="text" value="<?php echo $detailUser['namaPegawai']; ?>" readonly>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" id="btnUploadDokumenPendukung">Upload</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>

<div id="modalBatalPengajuan" class="modal hide fade">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
                <h5 class="modal-title" style="font-weight: bold;">PEMBATALAN PENGAJUAN PENSIUN</h5>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" id="formBatalPengjuan">
                    <input type="hidden" id="hiddenTppenIdBatalPengajuan" name="hiddenTppenIdBatalPengajuan" value="" readonly>
                    <div class="form-group">
                        <label for="inputNamaPegawaiBatalPengajuan" class="col-sm-3 control-label">Nama Pegawai</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="text" id="inputNamaPegawaiBatalPengajuan" readonly>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="inputNipBatalPengajuan" class="col-sm-3 control-label">Nama Pegawai</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="text" id="inputNipBatalPengajuan" readonly>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="inputTanggalPengajuanBatalPengajuan" class="col-sm-3 control-label">Tanggal Pengajuan</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="text" id="inputTanggalPengajuanBatalPengajuan" readonly>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Status Pengajuan</label>
                        <div class="col-sm-7" id="spanStatusPengajuanBatalPengajuan" style="vertical-align: middle;">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Berkas Pengajuan</label>
                        <div class="col-sm-7" id="spanBerkasBatalPengajuan" style="vertical-align: middle;">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="inputAlasanBatalPengajuan" class="col-sm-3 control-label">Alasan Pembatalan</label>
                        <div class="col-sm-7">
                            <textarea class="form-control" type="text" id="inputAlasanBatalPengajuan" name="inputAlasanBatalPengajuan" rows="3" style="resize: vertical;" spellcheck="false"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" id="btnSimpanBatalPengajuan">Proses Batal Pengajuan</button>
            </div>
        </div>
    </div>
</div>

<div id="modalVerifDokumen" class="modal hide fade">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
                <h5 class="modal-title" style="font-weight: bold;">VERIFIKASI DOKUMEN</h5>
            </div>
            <div class="modal-body">
                <table id ="tblInfoDokumen" style="margin-top: 5px;">
                    <tbody id="tbdInfoDokumen">
                        <tr>
                            <td class="row-upper nowrap" style="width:30%;">NAMA DOKUMEN</td>
                            <td class="col-center row-upper nowrap" style="width:5%;">:</td>
                            <td style="width:65%;"></td>
                        </tr>
                        <tr>
                            <td class="row-upper nowrap">TANGGAL UPLOAD</td>
                            <td class="col-center row-upper nowrap">:</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td class="row-upper nowrap">USER UPLOAD</td>
                            <td class="col-center row-upper nowrap">:</td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <input type="hidden" id="hiddenDtdpId">
                <button type="button" class="btn btn-success btnVerifDokumen" verif="Valid">Valid</button>
                <button type="button" class="btn btn-danger btnVerifDokumen" verif="Tidak Valid">Tidak Valid</button>
            </div>
        </div>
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
            <div id="panel_pensiun" class="panel panel-success contain-loading-box">
                <div class="panel-body">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-12">
                                <div id="panelPencarianPengajuan" class="panel panel-success contain-loading-box">
                                    <div class="panel-heading panel-heading-small">
                                        <strong>PENGAJUAN PENSIUN</strong>
                                    </div>
                                    <div class="panel-body" id="tabelFilter" style="">
                                        <form class="form-horizontal" method="post" id="formCariPengajuan">
                                            <input type="hidden" name="idPengajuanPensiun" id="idPengajuanPensiun">
                                            <div class="col-md-4">
                                                <div id="satker" class="input-group">
                                                    <span class="input-group-addon">Satuan Kerja</span>
                                                    <?php showDropdownSatkerByUserPrivilege('name="selectCariSatuanKerja[]" id="selectCariSatuanKerja" style="width: 280px; height: 22px;" multiple'); ?>
                                                    <i id="satkerSpinner" class="fa fa-lg fa-spinner fa-spin" style="position: absolute; margin-top: 5px;"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="input-group">
                                                    <span class="input-group-addon">Nama Pegawai</span>
                                                    <input type="text" class="form-control" name="inputCariNamaPegawai" id="inputCariNamaPegawai">
                                                </div>
                                            </div>
                                            <!-- <div class="col-md-4">
                                                <div class="input-group">
                                                    <span class="input-group-addon">Pengaju Pensiun</span>
                                                    <input type="text" class="form-control" name="inputCariNamaPengaju" id="inputCariNamaPengaju">
                                                </div>
                                            </div> -->
                                            <div class="col-md-4">
                                                <div class="input-group">
                                                    <span class="input-group-addon">Kategori Pensiun</span>
                                                    <select id="selectCariKategoriPensiun" name="selectCariKategoriPensiun" class="form-control">
                                                        <?php echo $kategoriPensiun;?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="input-group">
                                                    <span class="input-group-addon">Tanggal Pengajuan</span>
                                                    <div class="input-group no-border-radius date datetimepickerDMY" style="margin: 0px;">
                                                        <input class="form-control no-border-radius inputmaskDMY" style="margin: 0px;" type="text" name="inputCariTanggalPengajuanAwal" id="inputCariTanggalPengajuanAwal" value="" readonly>
                                                        <span class="input-group-addon no-border-radius" style="padding: 8px 6px;">
                                                            <span class="glyphicon glyphicon-calendar"></span>
                                                        </span>
                                                    </div>
                                                    <span class="input-group-addon">sd</span>
                                                    <div class="input-group no-border-radius date datetimepickerDMY" style="margin:0px;">
                                                        <input class="form-control no-border-radius inputmaskDMY" style="margin: 0px;" type="text" name="inputCariTanggalPengajuanAkhir" id="inputCariTanggalPengajuanAkhir" value="" readonly>
                                                        <span class="input-group-addon" style="padding: 8px 6px;">
                                                            <span class="glyphicon glyphicon-calendar"></span>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="input-group">
                                                    <span class="input-group-addon">Bulan Pensiun</span>
                                                    <div class="input-group date no-border-radius datetimepickerMY" style="margin: 0px;">
                                                        <input class="form-control no-border-radius inputmaskMY" style="margin: 0px;" type="text" name="inputCariBulanPensiun" id="inputCariBulanPensiun" value="" readonly>
                                                        <span class="input-group-addon" style="padding: 8px 6px;">
                                                            <span class="glyphicon glyphicon-calendar"></span>
                                                        </span>
                                                    </div>
                                                </div>                                  
                                            </div>
                                            <div class="col-md-4">
                                                <div class="input-group">
                                                    <span class="input-group-addon">Status Pengajuan</span>
                                                    <select id="selectCariStatusPengajuan" name="selectCariStatusPengajuan" class="form-control">
                                                        <option value="">- pilih status pengajuan -</option>
                                                        <option value="1">Proses Pengajuan</option>
                                                        <option value="2">Verifikasi Pengajuan</option>
                                                        <option value="3">Final (Keluar SK)</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-12 text-left">
                                                <span style="display: inline;">
                                                    <button id="btnResetPengajuan" type="button" class="btn btn-danger">Reset</button>
                                                    <button id="btnCariPengajuan" type="button" class="btn btn-success">Cari</button>
                                                </span>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="panel-body" id="tabelPengajuan">
                                        <hr>
                                        <button type="button" class="btn btn-info pull-right" id="btnTambahPengajuan">Tambah</button>
                                        <table id="tblListPengajuanPensiun" class="table" style="cursor: pointer;width:100%">
                                            <thead>
                                                <tr>
                                                    <th>NO.</th>
                                                    <th>NAMA PEGAWAI</th>
                                                    <th><?=strtoupper(LABEL_NIP)?></th>
                                                    <th>TGL. PENGAJUAN</th>
                                                    <th>STATUS</th>
                                                    <th>BERKAS</th>
                                                    <th>NO. SK</th>
                                                    <th>TGL. SK</th>
                                                    <th>TGL. PENSIUN</th>
                                                    <th>FILE SK</th>
                                                    <th>AKSI</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tbdListPengajuanPensiun"></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div id="panelInformasiPegawai" class="panel panel-success contain-loading-box">
                                    <div class="panel-heading panel-heading-small">
                                        <strong>INFORMASI PEGAWAI</strong>
                                    </div>
                                    <div class="panel-body" style="">
                                        <table id ="tblInfoPegawai" style="margin-top: 5px;">
                                            <tbody id="tbdInfoPegawai">
                                                <tr>
                                                    <td rowspan="15" style="width:200px; vertical-align: top;">
                                                        <div style="padding: 0px 5px;  display: inline-block; position: relative;">
                                                            <div style="height: 230px; width: 175px; margin: auto; background: #CACACA; overflow-y: hidden;">
                                                                <img id="imgFoto" src="<?php echo site_url('sdm/ubah_data_pegawai/loadFotoPegawaiByKodePegawai')?>" alt="" width="100%" height="auto">
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr><td><strong>NAMA</strong></td></tr>
                                                <tr><td><p>-</p></td></tr>
                                                <tr><td><strong><?=strtoupper(LABEL_NIP)?> / KODE PEGAWAI</strong></td></tr>
                                                <tr><td><p>- / -</p></td></tr>
                                                <tr><td><strong>SATUAN KERJA</strong></td></tr>
                                                <tr><td><p>-</p></td></tr>
                                                <tr><td><strong>TEMPAT & TANGGAL LAHIR</strong></td></tr>
                                                <tr><td><p>-</p></td></tr>
                                                <tr><td><strong>JENIS KELAMIN</strong></td></tr>
                                                <tr><td><p>-</p></td></tr>
                                                <tr><td><strong>STATUS / GOLONGAN</strong></td></tr>
                                                <tr><td><p>- / -</p></td></tr>
                                                <tr><td><strong>NO. HP</strong></td></tr>
                                                <tr><td><p>-</p></td></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div id="panelListDokumen" class="panel panel-success contain-loading-box">
                                    <div class="panel-heading panel-heading-small">
                                        <strong>BERKAS PENGAJUAN PENSIUN</strong>
                                    </div>
                                    <ul class="nav nav-tabs">
                                        <li class="active"><a data-toggle="tab" href="#tabKelengkapanDokumen">Kelengkapan Dokumen</a></li>
                                        <li><a data-toggle="tab" href="#tabKomunikasiPegawai">Komunikasi Pegawai</a></li>
                                    </ul>
                                    <div class="tab-content">
                                        <div id="tabKelengkapanDokumen" class="tab-pane fade in active">
                                            <div class="panel-body" id="tabelDokumen" style="height: 430px">
                                                <button type="button" class="btn btn-info pull-right" id="btnDownloadAllDokumenVerif">Download</button>
                                                <button type="button" class="btn btn-success pull-right" id="btnSelesaiDokumenPengajuan">Selesai</button>
                                                <button type="button" class="btn btn-danger pull-right" id="btnKirimPesanTidakValid">Kirim Pesan</button>
                                                <h4><span id="spanInfoLengkapDokumen" class="label label-warning">Dokumen Belum Lengkap</span></h4>
                                                <input type="hidden" id="hiddenTppenIdDokumen">
                                                <table id="tblListDokumenPengajuan" class="table" style="cursor: pointer; width: 100%;">
                                                    <thead>
                                                        <tr>
                                                            <th>NO.</th>
                                                            <th>NAMA DOKUMEN</th>
                                                            <th>FILE</th>
                                                            <th>FILE SDM</th>
                                                            <th>TANGGAL UPLOAD</th>
                                                            <th>STATUS VERIF</th>
                                                            <th>AKSI</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="tbdListDokumenPengajuan"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div id="tabKomunikasiPegawai" class="tab-pane fade">
                                            <div class="panel-body" id="tabelKomunikasi" style="height: 430px">
                                                <form class="form" method="post" id="formKomunikasiPegawai">
                                                    <div class="col-md-6">
                                                        <div class="input-group">
                                                            <span class="input-group-addon">No. HP</span>
                                                            <input type="text" class="form-control" name="inputNoHp" id="inputNoHp" readonly>
                                                        </div>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">Pesan</span>
                                                            <textarea class="form-control" name="inputPesan" id="inputPesan" rows="16" spellcheck="false" style="resize: vertical;" spellcheck="false"></textarea>
                                                        </div>
                                                        <div class="input-group pull-right">
                                                            <button id="btnKirimPesan" type="button" class="btn btn-info">Kirim</button>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <table id="tblRiwayatPesan" style="width: 100%;">
                                                            <thead>
                                                                <tr style="height: 35px;">
                                                                    <th width="100px"><center>WAKTU</center></th>
                                                                    <th><center>PESAN</center></th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td colspan="2">
                                                                        <div class="scrollit" style="overflow: auto; height: 375px;">
                                                                            <table id="tbdRiwayatPesan" class="table">
                                                                            <tr>
                                                                                <td colspan="2"><center>Belum ada pesan yang dikirim.</center></td>
                                                                            </tr>
                                                                            </table>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </form>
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
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script type="text/javascript">
    var tblListDokumenPengajuan;
    var tblListPengajuanPensiun;

    $(document).ready(function() {
        // piranti nggo testing
        $('#inputCariTanggalPengajuanAwal').val("<?php echo date('d-m-Y') ?>");
        $('#inputCariTanggalPengajuanAkhir').val("<?php echo date('d-m-Y') ?>");

        // all
        initTanggal();

        // tab Pencarian
        iniSatker();

        $('#btnResetPengajuan').on('click', function() {
            $('#selectCariSatuanKerja').val('');
            // $('#select2-selectCariSatuanKerja-container').html('<span class="select2-selection__placeholder">- pilih satuan kerja -</span>');
            $('#selectCariSatuanKerja').multiselect('refresh');
            $('#inputCariNamaPegawai').val('');
            $('#inputCariNamaPengaju').val('');
            $('#inputCariTanggalPengajuanAwal').val('<?php echo date("d-m-Y")?>');
            $('#inputCariTanggalPengajuanAkhir').val('<?php echo date("d-m-Y")?>');
            $('#inputCariBulanPensiun').val('');
            $('#selectCariStatusPengajuan').val('');
        })

        $('#btnCariPengajuan').on('click', function() {
            tblListPengajuanPensiun.ajax.reload(function (response) {
                if (!response.status) {
                    toastr.warning(response.msg);
                }
            });
            tblListPengajuanPensiun.columns.adjust();
        })

        // tab Pegajuan
        tblListPengajuanPensiun = $('#tblListPengajuanPensiun').DataTable({
            scrollY: "320px",
            scrollX: true,
            paging: false,
            dom: 'ft',
            searching: false,
            ajax: {
                url: '<?php echo site_url('sdm/trans_pengajuan_pensiun/cariPengajuanPensiun'); ?>',
                type: 'post',
                dataType: 'json',
                data: function (data, settings) {
                    var parameter = $('#formCariPengajuan').serializeObject();
                    var result = $.extend({}, parameter, data);
                    return result;
                },
                beforeSend: function() {
                    showSpinner('tabelPengajuan');
                }
            },
            columns: [
                {data: null, name: "NO", className:'col-center nowrap', orderable: false, width:20},
                {data: "namaPegawaiPensiun", className: 'nowrap', width:225},
                {data: "nipPegawaiPensiun", className: 'col-center nowrap', orderable: false, width:75},
                {data: "tglPengajuan", className: 'col-center nowrap', width:75},
                {
                    data: null,
                    className: 'col-center nowrap',
                    width:50,
                    render: function(data, type, full, meta) {
                        if (data.isBatal == '0') {
                            if (data.kodeStatusAju == '1') {
                                return '<span class="label label-default">Pengajuan</span>';
                            } else if (data.kodeStatusAju == '2') {
                                return '<span class="label label-success">Verif</span>';
                            } else if (data.kodeStatusAju == '3') {
                                return '<span class="label label-info">Final</span>';
                            }
                        } else {
                            return '<span class="label label-danger">Batal</span>';
                        }
                    }
                },
                {
                    data: null,
                    className: 'col-center nowrap',
                    width: 75,
                    render: function(data, type, full, meta) {
                        var html = '';
                        if (data.isLengkapBerkas == '0') {
                            return '<span class="label label-default">Belum Lengkap</span>';
                        } else if (data.isLengkapBerkas == '1') {
                            return '<span class="label label-info">Lengkap</span>';
                        }
                        return html;
                    }
                },
                {data: "noSkPensiun", className: 'col-center', width: 125},
                {data: "tglSkPensiun", className: 'col-center nowrap', width:25},
                {data: "tglBerlakuPensiun", className: 'col-center nowrap', width:25},
                {
                    data: null,
                    className: 'col-center nowrap',
                    width: 25,
                    render: function(data, type, full, meta) {
                        var html = '';
                        if (data.fileSk) {
                            html += '<button type="button" class="btn btn-xs btn-success btnViewSkPensiun" onclick="viewSkPensiun(' + data.idPengajuan + ')"><i class="glyphicon glyphicon-eye-open"></i>&nbsp&nbspLihat</button>';
                        }
                        return html;
                    }
                },
                {
                    data: null,
                    className: 'col-center nowrap',
                    width: 125,
                    render: function(data, type, full, meta) {
                        if (data.isBatal == '0') {
                            var html = '';
                            html += '<button type="button" class="btn btn-xs btn-warning btnUbahPengajuan" onclick="ubahPengajuan(' + data.idPengajuan + ', ' + data.kodeStatusAju + ')">Ubah</button>';
                            html += '<button type="button" class="btn btn-xs btn-success btnVerifPengajuan" onclick="verifPengajuan(' + data.idPengajuan + ', \'' + data.namaPegawaiPensiun + '\', ' + data.kodeStatusAju + ', \'' + data.nipPegawaiPensiun + '\')">Verif</button>';
                            html += '<button type="button" class="btn btn-xs btn-info btnInputSkPengajuan" onclick="inputSk(' + data.idPengajuan + ', ' + data.kodeStatusAju + ')">Input SK</button>';
                            html += '<button type="button" class="btn btn-xs btn-danger btnBatalPengajuan" onclick="batalPengajuan(' + data.idPengajuan + ', \'' + data.namaPegawaiPensiun + '\', ' + data.nipPegawaiPensiun + ', \'' + data.tglPengajuan + '\', ' + data.kodeStatusAju + ', ' + data.isLengkapBerkas +')">Batal</button>';
                            return html;
                        } else {
                            return '';
                        }
                    }
                }
            ],
            rowCallback: function (row, data, index) {
                var page_info = tblListPengajuanPensiun.page.info();
                var start = page_info.start;
                var no = start + index + 1;
                $(row).find('td:eq(0)').html(no);
            },
            initComplete: function (settings, json) {
                removeSpinner('tabelPengajuan');
            },
            drawCallback: function () {
                removeSpinner('tabelPengajuan');
            }
        })

        $('#tblListPengajuanPensiun tbody').on('click', 'tr', function() {
            if ($(this).hasClass('selected')) {
            } else {
                tblListPengajuanPensiun.$('tr.selected').removeClass('selected');
                $(this).addClass('selected');
                var rowData = tblListPengajuanPensiun.row(this).data();
                loadInfoPegawai(rowData.idPengajuan);
                loadRiwayatPesan(rowData.idPengajuan);
                $('#hiddenTppenIdDokumen').val(rowData.idPengajuan);
                reloadPanelListDokumen();
                if (rowData.isLengkapBerkas == '1') {
                    $('#spanInfoLengkapDokumen').removeClass('btn-warning');
                    $('#spanInfoLengkapDokumen').addClass('btn-success');
                    $('#spanInfoLengkapDokumen').html('Dokumen Sudah Lengkap');
                } else {
                    $('#spanInfoLengkapDokumen').removeClass('btn-success');
                    $('#spanInfoLengkapDokumen').addClass('btn-warning');
                    $('#spanInfoLengkapDokumen').html('Dokumen Belum Lengkap');
                }
            }
        })

        $('#btnTambahPengajuan').on('click', function() {
            $('#modalTambahPengajuan').modal('show');
            $('#titleModalTambahPengajuan').html('TAMBAH PENGAJUAN PENSIUN');
            $('#hiddenTambahIdPengajuan').val('');
            $('#inputTambahKodePegawai').val('');
            $('#selectTambahNamaPegawai').val('');
            $('#select2-selectTambahNamaPegawai-container').html('<span class="select2-selection__placeholder">- cari nama pegawai -</span>');
            $('#inputTambahNip').val('');
            $('#selectTambahKategoriPensiun').val('').trigger('change');
            $('#inputTambahNamaAhliWaris').val('');
            $('#inputTambahNikAhliWaris').val('');
            $('#inputTambahAlamatAhliWaris').val('');
            $('#inputTambahAlamatPensiunAhliWaris').val('');
            $('#inputTambahTanggalPengajuan').val("<?php echo date('d-m-Y'); ?>");
            $('#inputTambahPengaju').val("<?php echo $detailUser['namaPegawai']; ?>");
            window.setTimeout(function() {
                $('#selectTambahNamaPegawai').select2('open');
            }, 500);
        })

        $('#selectTambahKategoriPensiun').on('change', function() {
            if ($(this).val() === '4') {
                $('#divKategoriPensiunMD').show();
            } else {
                $('#divKategoriPensiunMD').hide();
            }
        })

        $('#modalTambahPengajuan').on('shown', function() {
        })

        $('.kodeNamaNipAddOn').on('click', function() {
            $('.kodeNamaNip').val('');  
            $('input.kodeNamaNip').prop('readonly', true);
            $('select.kodeNamaNip').prop('disabled', true);
            $(this).closest('.input-group').find('input.kodeNamaNip').prop('readonly', false);
            $(this).closest('.input-group').find('select.kodeNamaNip').prop('disabled', false);
            $(this).closest('.input-group').find('.kodeNamaNip').focus();
            $(this).closest('.input-group').find('#selectTambahNamaPegawai').select2('open');
            $(this).closest('.input-group').find('#selectTambahNamaPegawai').val('');
            $('#select2-selectTambahNamaPegawai-container').html('<span class="select2-selection__placeholder">- cari nama pegawai -</span>');
        })

        $('#selectTambahNamaPegawai').select2({
            placeholder: "- cari nama pegawai -",
            minimumInputLength: 3,
            ajax: {
                url: '<?php echo site_url("sdm/trans_pengajuan_pensiun/loadNamaPegawai") ?>',
                dataType: 'json',
                type: 'POST',
                data: function (params) {
                    return {key:params.term}
                }
            },
            theme: "bootstrap",
            width: '100%'
        })

        $('#selectTambahNamaPegawai').on('change', function() {
            var param = {kodePegawai : $('#selectTambahNamaPegawai').val()};
            loadKodeNamaNip(param);
        })

        $('#inputTambahKodePegawai').on('change', function() {
            var param = {kodePegawai : $('#inputTambahKodePegawai').val()};
            loadKodeNamaNip(param);
        })

        $('#inputTambahNip').on('change', function() {
            var param = {nip : $('#inputTambahNip').val()};
            loadKodeNamaNip(param);
        })

        $('#btnSimpanPengajuan').on('click', function() {
            if ($('#formTambahPengajuan').valid()) {
                var data = $('#formTambahPengajuan').serializeObject();
                $.ajax({
                    url: '<?php echo site_url("sdm/trans_pengajuan_pensiun/simpanPengajuan") ?>',
                    dataType: 'json',
                    type: 'POST',
                    data: data,
                    beforeSend: function (xhr) {
                        showSpinner('tabelPengajuan');
                    },
                    success: function (response) {
                        if (response.status) {
                            $('#modalTambahPengajuan').modal('hide');
                            toastr.success(response.msg);
                        } else {
                            toastr.warning(response.msg);
                        }
                        tblListPengajuanPensiun.ajax.reload();
                        tblListPengajuanPensiun.columns.adjust();
                    },
                    error: function (xhr) {
                    },
                    complete: function (jqXHR) {
                        removeSpinner('tabelPengajuan');
                    }
                });
            }
        })

        $('#btnSimpanBatalPengajuan').on('click', function() {
            var tppenId = $('#hiddenTppenIdBatalPengajuan').val();
            var alasanBatal = $('#inputAlasanBatalPengajuan').val();
            bootbox.confirm({
                message: 'Apakah Anda yakin melakukan pembataan pengajuan pensiun<br>an. ' + $('#inputNamaPegawaiBatalPengajuan').val() + ' / ' + $('#inputNipBatalPengajuan').val() + '?',
                buttons: {
                    confirm: {label: 'Yes', className: 'btn-success'},
                    cancel: {label: 'No', className: 'btn-danger'}
                },
                callback: function (konfirmBatal) {
                    if(konfirmBatal) {
                        $.ajax({
                            url: '<?php echo site_url("sdm/trans_pengajuan_pensiun/batalPengajuanPensiun") ?>',
                            dataType: 'json',
                            type: 'POST',
                            data: {tppenId:tppenId, alasanBatal:alasanBatal},
                            beforeSend: function (xhr) {
                                showSpinner('tabelPengajuan');
                            },
                            success: function (response) {
                                if (response.status) {
                                    toastr.success(response.msg);
                                } else {
                                    toastr.warning(response.msg);
                                }
                                tblListPengajuanPensiun.ajax.reload();
                                tblListPengajuanPensiun.columns.adjust();
                                reloadPanelListDokumen();
                                loadRiwayatPesan(tppenId);
                            },
                            error: function (xhr) {
                            },
                            complete: function (jqXHR) {
                                removeSpinner('tabelPengajuan');
                                $('#modalBatalPengajuan').modal('hide');
                            }
                        });
                    }            
                }
            });
        })

        // bagian SK
        $('#selectSkPegawaiTtd').select2({
            placeholder: "- cari nama pegawai -",
            minimumInputLength: 3,
            ajax: {
                url: '<?php echo site_url("sdm/trans_pengajuan_pensiun/loadNamaPegawai") ?>',
                dataType: 'json',
                type: 'POST',
                data: function (params) {
                    return {key:params.term, gelar:'ya'}
                }
            },
            theme: "bootstrap",
            width: '100%'
        })

        $('#btnSimpanSkPensiun').on('click', function() {
            if ($('#formInputSk').valid()) {
                bootbox.confirm({
                    message: function() {
                        if ($('#inputSkStatusFinal').prop('checked') == true) {
                            return 'Apakah Anda yakin mengubah status pengajuan pensiun menjadi Final?<br>Pengajuan pensiun dengan status Final tidak dapat diubah.';
                        } else {
                            return 'Apakah Anda yakin data ang dimasukkan sudah benar?';
                        }
                    },
                    buttons: {
                        confirm: {label: 'Yes', className: 'btn-success'},
                        cancel: {label: 'No', className: 'btn-danger'}
                    },
                    callback: function (konfirmFinal) {
                        if(konfirmFinal) {
                            // var data = $('#formInputSk').serializeObject();
                            var data = new FormData($('#formInputSk')[0]);
                            $.ajax({
                                url: '<?php echo site_url("sdm/trans_pengajuan_pensiun/simpanDetailSk") ?>',
                                dataType: 'json',
                                type: 'POST',
                                enctype: 'multipart/form-data',
                                processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
                                contentType: false,
                                cache: false,
                                data: data,
                                beforeSend: function (xhr) {
                                    showSpinner('tabelPengajuan');
                                },
                                success: function (response) {
                                    if (response.status) {
                                        $('#modalInputSk').modal('hide');
                                        toastr.success(response.msg);
                                    } else {
                                        toastr.warning(response.msg);
                                    }
                                    tblListPengajuanPensiun.ajax.reload();
                                    tblListPengajuanPensiun.columns.adjust();
                                },
                                error: function (xhr) {
                                },
                                complete: function (jqXHR) {
                                    removeSpinner('tabelPengajuan');
                                }
                            });
                        }            
                    }
                });
            }
        })

        // tab Dokumen
        tblListDokumenPengajuan = $('#tblListDokumenPengajuan').DataTable({
            scrollY: "320px",
            scrollX: true,
            paging: false,
            dom: 'ft',
            searching: false,
            autoWidth: false,
            ajax: {
                url: '<?php echo site_url('sdm/trans_pengajuan_pensiun/loadDokumen'); ?>',
                type: 'post',
                dataType: 'json',
                data: function (data, settings) {
                    var parameter = {tppenId:$('#hiddenTppenIdDokumen').val()};
                    var result = $.extend({}, parameter, data);
                    return result;
                },
                beforeSend: function() {
                    showSpinner('tabelDokumen');
                }
            },
            columns: [
                {data: null, name: "NO", className:'col-center nowrap', orderable: false},
                {data: "kategoriDokumen", className: ''},
                {
                    data: null,
                    className: 'col-center nowrap',
                    render: function(data, type, full, meta) {
                        var html = '';
                        if (data.dtdpId) {
                            html += '<button type="button" class="btn btn-sm btn-success btnLihatDokumen" title="Lihat Dokumen" onclick="viewDokumen(' + data.dtdpId + ')"><i class="fa fa-lg fa-eye"></i></button>';
                            if (data.isBatalPengajuan == '1') {
                                html += '<button type="button" class="btn btn-sm" onclick="uploadEditDokumen(' + $('#hiddenTppenIdDokumen').val() + ', ' + data.kodeDokumen + ', ' + data.dtdpId + ', \'' + data.kategoriDokumen + '\', \'' + data.isCariSimetris + '\', \'' + data.jenisFileUpload + '\', ' + data.kodePegawai + ')" title="Ubah Dokumen" disabled><i class="fa fa-lg fa-pencil"></i></button>';
                            } else {
                                html += '<button type="button" class="btn btn-sm btn-warning" onclick="uploadEditDokumen(' + $('#hiddenTppenIdDokumen').val() + ', ' + data.kodeDokumen + ', ' + data.dtdpId + ', \'' + data.kategoriDokumen + '\', \'' + data.isCariSimetris + '\', \'' + data.jenisFileUpload + '\', ' + data.kodePegawai + ')" title="Ubah Dokumen"><i class="fa fa-lg fa-pencil"></i></button>';
                            }
                        } else {
                            if (data.isBatalPengajuan == '1') {
                                html += '<button type="button" class="btn btn-sm" title="Upload Dokumen" onclick="uploadDokumen(' + $('#hiddenTppenIdDokumen').val() + ', ' + data.kodeDokumen + ', \'' + data.kategoriDokumen + '\', \'' + data.isCariSimetris + '\', \'' + data.jenisFileUpload + '\', ' + data.kodePegawai +')" disabled><i class="fa fa-lg fa-upload"></i></button>';
                            } else {
                                html += '<button type="button" class="btn btn-sm btn-info" title="Upload Dokumen" onclick="uploadDokumen(' + $('#hiddenTppenIdDokumen').val() + ', ' + data.kodeDokumen + ', \'' + data.kategoriDokumen + '\', \'' + data.isCariSimetris + '\', \'' + data.jenisFileUpload + '\', ' + data.kodePegawai +')"><i class="fa fa-lg fa-upload"></i></button>';
                            }
                        }
                        return html;
                    }
                },
                {
                    data: null,
                    className: 'col-center nowrap',
                    render: function(data, type, full, meta) {
                        var html = '';
                        if (data.dibuatSdm == '1') {
                            if (data.dtdpIdSdm) {
                                html += '<button type="button" class="btn btn-sm btn-success btnLihatDokumen" title="Lihat Dokumen" onclick="viewDokumen(' + data.dtdpIdSdm + ')"><i class="fa fa-lg fa-eye"></i></button>';
                                if (data.isBatalPengajuan == '1') {
                                    html += '<button type="button" class="btn btn-sm" title="Upload Dokumen Pendukung" onclick="uploadEditDokumenPendukung(' + $('#hiddenTppenIdDokumen').val() + ', ' + data.kodeDokumen + ', ' + data.dtdpIdSdm + ', \'' + data.kategoriDokumen + '\')" disabled><i class="fa fa-lg fa-pencil"></i></button>';
                                } else {
                                    html += '<button type="button" class="btn btn-sm btn-warning" title="Upload Dokumen Pendukung" onclick="uploadEditDokumenPendukung(' + $('#hiddenTppenIdDokumen').val() + ', ' + data.kodeDokumen + ', ' + data.dtdpIdSdm + ', \'' + data.kategoriDokumen + '\')"><i class="fa fa-lg fa-pencil"></i></button>';
                                }
                            } else {
                                if (data.isBatalPengajuan == '1') {
                                    html += '<button type="button" class="btn btn-sm" title="Upload Dokumen Pendukung" onclick="uploadDokumenPendukung(' + $('#hiddenTppenIdDokumen').val() + ', ' + data.kodeDokumen + ', \'' + data.kategoriDokumen + '\')" disabled><i class="fa fa-lg fa-upload"></i></button>';
                                } else {
                                    html += '<button type="button" class="btn btn-sm btn-info" title="Upload Dokumen Pendukung" onclick="uploadDokumenPendukung(' + $('#hiddenTppenIdDokumen').val() + ', ' + data.kodeDokumen + ', \'' + data.kategoriDokumen + '\')"><i class="fa fa-lg fa-upload"></i></button>';
                                }
                            }
                        } else {
                        }
                        return html;
                    }
                },
                {data: "tanggalUpload", className: 'col-center nowrap', orderable: false, width:100},
                {
                    data: null,
                    className: 'col-center nowrap',
                    render: function(data, type, full, meta) {
                        var html = '';
                        if (data.dtdpId) {
                            if (data.statusVerif == 'Valid') {
                                html = '<span class="label label-success">Valid</span>';
                            } else if (data.statusVerif == 'Tidak Valid') {
                                html = '<span class="label label-danger">Tidak Valid</span>';
                            } else if (data.statusVerif == 'Belum Verif') {
                                html = '<span class="label label-default">Belum Verif</span>';
                            }
                        }
                        return html;
                    }
                },
                {
                    data: null,
                    className: 'col-center nowrap',
                    render: function(data, type, full, meta) {
                        var html = '';
                        if (data.dtdpId) {
                            if (data.isBatalPengajuan == '1'){
                                html += '<button type="button" class="btn btn-sm" onclick="verifDokumen(' + data.dtdpId + ', \'' + data.kategoriDokumen + '\', \'' + data.tanggalUpload + '\', \'' + data.namaUploader +'\')" title="Verif Dokumen" disabled><i class="fa fa-lg fa-check"></i></button>';
                            } else {
                                html += '<button type="button" class="btn btn-sm btn-success" onclick="verifDokumen(' + data.dtdpId + ', \'' + data.kategoriDokumen + '\', \'' + data.tanggalUpload + '\', \'' + data.namaUploader +'\')" title="Verif Dokumen"><i class="fa fa-lg fa-check"></i></button>';
                            }
                        }
                        return html;
                    }
                }
            ],
            rowCallback: function (row, data, index) {
                var page_info = tblListDokumenPengajuan.page.info();
                var start = page_info.start;
                var no = start + index + 1;
                $(row).find('td:eq(0)').html(no);
            },
            initComplete: function (settings, json) {
                removeSpinner('tabelDokumen');
            },
            drawCallback: function () {
                removeSpinner('tabelDokumen');
            }
        })

        $('.btnVerifDokumen').on('click', function() {
            var verif = $(this).attr('verif');
            $.ajax({
                url: '<?php echo site_url("sdm/trans_pengajuan_pensiun/verifDokumen") ?>',
                dataType: 'json',
                type: 'POST',
                data: {dtdpId:$('#hiddenDtdpId').val(), verif:verif},
                beforeSend: function (xhr) {
                    showSpinner('tabelDokumen');
                },
                success: function (response) {
                    if (response.status) {
                        toastr.success(response.msg);
                    } else {
                        toastr.warning(response.msg);
                    }
                },
                error: function (xhr) {
                },
                complete: function (jqXHR) {
                    removeSpinner('tabelDokumen');
                    $('#modalVerifDokumen').modal('hide');
                    reloadPanelListDokumen();
                }
            });
        })

        $('#btnSelesaiDokumenPengajuan').on('click', function() {
            bootbox.confirm({
                message: 'Apakah Anda yakin berkas pengajuan pensiun sudah lengkap?',
                buttons: {
                    confirm: {label: 'Yes', className: 'btn-success'},
                    cancel: {label: 'No', className: 'btn-danger'}
                },
                callback: function (konfirmSelesai) {
                    if(konfirmSelesai) {
                        $.ajax({
                            url: '<?php echo site_url("sdm/trans_pengajuan_pensiun/lengkapDokumen") ?>',
                            dataType: 'json',
                            type: 'POST',
                            data: {tppenId:$('#hiddenTppenIdDokumen').val()},
                            beforeSend: function (xhr) {
                                showSpinner('tabelDokumen');
                            },
                            success: function (response) {
                                if (response.status) {
                                    toastr.success(response.msg);
                                    $('#spanInfoLengkapDokumen').removeClass('btn-warning');
                                    $('#spanInfoLengkapDokumen').addClass('btn-success');
                                    $('#spanInfoLengkapDokumen').html('Dokumen Sudah Lengkap');
                                } else {
                                    toastr.warning(response.msg);
                                }
                            },
                            error: function (xhr) {
                            },
                            complete: function (jqXHR) {
                                removeSpinner('tabelDokumen');
                                reloadPanelListDokumen();
                                tblListPengajuanPensiun.ajax.reload();
                                tblListPengajuanPensiun.columns.adjust();
                            }
                        });
                    }            
                }
            });
        })

        $('#btnDownloadAllDokumenVerif').on('click', function() {
            $.ajax({
                url: '<?php echo site_url("sdm/trans_pengajuan_pensiun/cekDownloadAllDokumenVerif") ?>',
                dataType: 'json',
                type: 'POST',
                data: {tppenId:$('#hiddenTppenIdDokumen').val()},
                beforeSend: function (xhr) {
                    showSpinner('tabelDokumen');
                },
                success: function (response) {
                    if(response.status) {
                        var urldownload = "<?php echo site_url('sdm/trans_pengajuan_pensiun/downloadAllDokumenVerif') ?>";
                        $.fileDownload(urldownload, {
                            preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
                            failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
                            httpMethod: "POST",
                            data: {tppenId:$('#hiddenTppenIdDokumen').val()}
                        });
                    } else {
                        bootbox.alert({
                            message: response.msg,
                            buttons: {
                                ok: {label: 'Ok', className: 'btn-info'}                    
                            }
                        });
                    }
                },
                error: function (xhr) {
                },
                complete: function (jqXHR) {
                    removeSpinner('tabelDokumen');
                }
            });
        })

        $('input[type=radio][name=radioUploadDokumen]').on('change', function() {
            if (this.value == 'file') {
                $('#divUploadDokumenFile').css('display','block');
                $('#divUploadDokumenSimetris').css('display','none');
            } else if (this.value == 'simetris') {
                $('#divUploadDokumenFile').css('display','none');
                $('#divUploadDokumenSimetris').css('display','block');
                if ($('#hiddenIsSimetrisUpload').val() == '1') {
                    if ($('#hiddenJenisFileUpload').val() == '04' || $('#hiddenJenisFileUpload').val() == '05' || $('#hiddenJenisFileUpload').val() == '07' || $('#hiddenJenisFileUpload').val() == '38' || $('#hiddenJenisFileUpload').val() == '31' || $('#hiddenJenisFileUpload').val() == '01') {
                        listSimetrisDokumenLain($('#hiddenKodePegawaiUpload').val(), $('#hiddenJenisFileUpload').val());
                    } else if ($('#hiddenJenisFileUpload').val() == 'skKenaikan') {
                        listSimetrisSkKenaikan($('#hiddenKodePegawaiUpload').val());
                    } else if ($('#hiddenJenisFileUpload').val() == 'skKgb') {
                        listSimetrisSkKgb($('#hiddenKodePegawaiUpload').val());
                    } else if ($('#hiddenJenisFileUpload').val() == 'penilaian') {
                        listSimetrisPenilaian($('#hiddenKodePegawaiUpload').val());
                    } else if ($('#hiddenJenisFileUpload').val() == 'aktaKelahiran') {
                        listSimetrisAktaKelahiran($('#hiddenKodePegawaiUpload').val());
                    }
                }
            } else if (this.value == 'simetrisAll') {
                $('#divUploadDokumenFile').css('display','none');
                $('#divUploadDokumenSimetris').css('display','block');
                if ($('#hiddenIsSimetrisUpload').val() == '1') {
                    listSimetrisDokumenLain($('#hiddenKodePegawaiUpload').val());
                }
            }
        });

        $('#btnUploadDokumen').on('click', function() {
            uploadFileDokumen(new FormData($('#formUploadDokumen')[0]));
        })

        $('#btnUploadDokumenPendukung').on('click', function() {
            uploadFileDokumenPendukung(new FormData($('#formUploadDokumenPendukung')[0]));
        });

        $('#btnKirimPesan').on('click', function() {
            bootbox.confirm({
                message: 'Apakah Anda yakin akan mengirim pesan Whatsapp? Pastikan nomor terdaftar Whatsapp.',
                buttons: {
                    confirm: {label: 'Yes', className: 'btn-success'},
                    cancel: {label: 'No', className: 'btn-danger'}
                },
                callback: function (konfirmSelesai) {
                    if(konfirmSelesai) {
                        $.ajax({
                            url: '<?php echo site_url("sdm/trans_pengajuan_pensiun/kirimPesan") ?>',
                            dataType: 'json',
                            type: 'POST',
                            data: {tppenId:$('#hiddenTppenIdDokumen').val(), pesan:$('#inputPesan').val()},
                            beforeSend: function (xhr) {
                                showSpinner('tabelKomunikasi');
                            },
                            success: function (response) {
                                $('#inputPesan').val('');
                                loadRiwayatPesan($('#hiddenTppenIdDokumen').val());
                                if (response.status) {
                                    toastr.success(response.msg);
                                } else {
                                    toastr.warning(response.msg);
                                }
                            },
                            error: function (xhr) {
                            },
                            complete: function (jqXHR) {
                                removeSpinner('tabelKomunikasi');
                            }
                        });
                    }            
                }
            });
        });

        $('#btnKirimPesanTidakValid').on('click', function() {
            var pesan2 = '';
            var jumlah = 0;
            $.each(tblListDokumenPengajuan.data() , function(index, dokumen) {
                if (dokumen.kodeStatusVerif == '2') {
                    jumlah += 1;
                    pesan2 += '\n\n' + jumlah + '. ' + dokumen.kategoriDokumen;
                }
            });
            if (jumlah > 0) {
                bootbox.confirm({
                    message: 'Apakah Anda yakin akan mengirim pesan Whatsapp berisi informasi dokumen yang <b>Tidak Valid</b>.',
                    buttons: {
                        confirm: {label: 'Yes', className: 'btn-success'},
                        cancel: {label: 'No', className: 'btn-danger'}
                    },
                    callback: function (konfirmKirim) {
                        if (konfirmKirim) {
                            $('.nav-tabs a[href="#tabKomunikasiPegawai"]').tab('show');
                            var pesan1 = 'Terdapat ' + jumlah + ' dokumen Pengajuan Pensiun yang tidak valid. Mohon untuk melakukan upload ulang / hubungi Bagian SDM.';
                            $('#inputPesan').val(pesan1 + pesan2);
                        }
                    }
                });
            } else {
                bootbox.alert('Tidak terdapat dokumen yang <b>Tidak Valid</b>.');
                $('#inputPesan').val('');
            }
        });
    })

    function listSimetrisDokumenLain(kodePegawai, key) {
        $('#uploadDokumenSimetrisKol1').html('TANGGAL UPLOAD');
        $('#uploadDokumenSimetrisKol2').html('JENIS FILE');
        $.ajax({
            url: '<?php echo site_url("sdm/trans_penugasan_pegawai/loadDataHistoryUploadDokumenByJenis") ?>',
            dataType: 'json',
            type: 'POST',
            data: {kodePegawai:kodePegawai, key:key},
            beforeSend: function (xhr) {
                showSpinner('modalUploadDokumen');
            },
            success: function (response) {
                if (response.dataHistoryUploadDokumen[0]) {
                    var html = '';
                    for (var i=0; i<response.dataHistoryUploadDokumen.length; i++) {
                        html += '<tr>';
                        html += '<td>' + response.dataHistoryUploadDokumen[i].tgl_upload + '</td>';
                        html += '<td>' + response.dataHistoryUploadDokumen[i].jenis_file + '</td>';
                        html += '<td><button type="button" class="btn btn-xs btn-success" title="Lihat Dokumen" onclick="viewSimetrisDokumenLain(' + kodePegawai + ', ' + response.dataHistoryUploadDokumen[i].id + ')"><i class="fa fa-lg fa-eye"></i></button></td>';
                        html += '<td><input type="radio" name="idDokumen" value="' + response.dataHistoryUploadDokumen[i].id + '"></td>';
                        html += '</tr>';
                    }
                    $('#tbdListDokumenSimetris').html(html);
                } else {
                    $('#tbdListDokumenSimetris').html('');
                    toastr.warning('Dokumen tidak ditemukan.');
                }
            },
            error: function (xhr) {
            },
            complete: function (jqXHR) {
                removeSpinner('modalUploadDokumen');
            }
        });
    }

    function viewSimetrisDokumenLain(kodePegawai, idDokumen) {
        params = 'idTransUploadDokumen=' + idDokumen + '&mpg_kode=' + kodePegawai;
        window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/viewUploadDokumen'); ?>?' + params , "Preview", "width=600 height=800,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
    }

    function listSimetrisSkKenaikan(kodePegawai) {
        $('#uploadDokumenSimetrisKol1').html('NO. SK');
        $('#uploadDokumenSimetrisKol2').html('TMT');
        $.ajax({
            url: '<?php echo site_url("sdm/trans_penugasan_pegawai/loadDataHistoryGolonganPegawai") ?>',
            dataType: 'json',
            type: 'POST',
            data: {kodePegawai:kodePegawai},
            beforeSend: function (xhr) {
                showSpinner('modalUploadDokumen');
            },
            success: function (response) {
                if (response.dataHistoryGolonganPegawai[0]) {
                    var html = '';
                    for (var i=0; i<response.dataHistoryGolonganPegawai.length; i++) {
                        html += '<tr>';
                        html += '<td>' + response.dataHistoryGolonganPegawai[i].NO_SK + '</td>';
                        html += '<td>' + response.dataHistoryGolonganPegawai[i].TGL_TMT + '</td>';
                        html += '<td><button type="button" class="btn btn-xs btn-success" title="Lihat Dokumen" onclick="viewSimetrisSkKenaikan(' + response.dataHistoryGolonganPegawai[i].ID + ')"><i class="fa fa-lg fa-eye"></i></button></td>';
                        html += '<td><input type="radio" name="idDokumen" value="' + response.dataHistoryGolonganPegawai[i].ID + '"></td>';
                        html += '</tr>';
                    }
                    $('#tbdListDokumenSimetris').html(html);
                } else {
                    $('#tbdListDokumenSimetris').html('');
                    toastr.warning('Dokumen tidak ditemukan.');
                }
            },
            error: function (xhr) {
            },
            complete: function (jqXHR) {
                removeSpinner('modalUploadDokumen');
            }
        });
    }

    function viewSimetrisSkKenaikan(idDokumen) {
        params = 'idTrans=' + idDokumen;
        window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileSKKenaikanPangkat'); ?>?' + params , "Preview", "width=600 height=800,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
    }

    function listSimetrisSkKgb(kodePegawai) {
        $('#uploadDokumenSimetrisKol1').html('NO. SK');
        $('#uploadDokumenSimetrisKol2').html('TGL. SK');
        $.ajax({
            url: '<?php echo site_url("sdm/trans_penugasan_pegawai/loadDataKGB") ?>',
            dataType: 'json',
            type: 'POST',
            data: {kodePegawai:kodePegawai},
            beforeSend: function (xhr) {
                showSpinner('modalUploadDokumen');
            },
            success: function (response) {
                if (response.dataHistoryKGB[0]) {
                    var html = '';
                    for (var i=0; i<response.dataHistoryKGB.length; i++) {
                        html += '<tr>';
                        html += '<td>' + response.dataHistoryKGB[i].NO_SK + '</td>';
                        html += '<td>' + response.dataHistoryKGB[i].TGL_SK + '</td>';
                        html += '<td><button type="button" class="btn btn-xs btn-success" title="Lihat Dokumen" onclick="viewSimetrisSkKgb(' + response.dataHistoryKGB[i].id + ')"><i class="fa fa-lg fa-eye"></i></button></td>';
                        html += '<td><input type="radio" name="idDokumen" value="' + response.dataHistoryKGB[i].id + '"></td>';
                        html += '</tr>';
                    }
                    $('#tbdListDokumenSimetris').html(html);
                } else {
                    $('#tbdListDokumenSimetris').html('');
                    toastr.warning('Dokumen tidak ditemukan.');
                }
            },
            error: function (xhr) {
            },
            complete: function (jqXHR) {
                removeSpinner('modalUploadDokumen');
            }
        });
    }

    function viewSimetrisSkKgb(idDokumen) {
        params = 'transId=' + idDokumen;
        window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileKGB'); ?>?' + params , "Preview", "width=600 height=800,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
    }

    function listSimetrisPenilaian(kodePegawai) {
        $('#uploadDokumenSimetrisKol1').html('JENIS');
        $('#uploadDokumenSimetrisKol2').html('INTERVAL');
        $.ajax({
            url: '<?php echo site_url("sdm/trans_penugasan_pegawai/loadDataHistoryPenilaianKinerja") ?>',
            dataType: 'json',
            type: 'POST',
            data: {kodePegawai:kodePegawai},
            beforeSend: function (xhr) {
                showSpinner('modalUploadDokumen');
            },
            success: function (response) {
                if (response.data[0]) {
                    var html = '';
                    for (var i=0; i<response.data.length; i++) {
                        html += '<tr>';
                        html += '<td>' + response.data[i].jenis_penilaian_kinerja_text + '</td>';
                        html += '<td>' + response.data[i].interval_waktu_penilaian_kinerja_text + '</td>';
                        html += '<td><button type="button" class="btn btn-xs btn-success" title="Lihat Dokumen" onclick="viewSimetrisPenilaian(' + response.data[i].id + ')"><i class="fa fa-lg fa-eye"></i></button></td>';
                        html += '<td><input type="radio" name="idDokumen" value="' + response.data[i].id + '"></td>';
                        html += '</tr>';
                    }
                    $('#tbdListDokumenSimetris').html(html);
                } else {
                    $('#tbdListDokumenSimetris').html('');
                    toastr.warning('Dokumen tidak ditemukan.');
                }
            },
            error: function (xhr) {
            },
            complete: function (jqXHR) {
                removeSpinner('modalUploadDokumen');
            }
        });
    }

    function viewSimetrisPenilaian(idDokumen) {
        params = 'TPKP_ID=' + idDokumen;
        window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFilePenilaianKinerjaPegawai'); ?>?' + params , "Preview", "width=600 height=800,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
    }

    function listSimetrisAktaKelahiran(kodePegawai) {
        $('#uploadDokumenSimetrisKol1').html('NAMA');
        $('#uploadDokumenSimetrisKol2').html('HUBUNGAN');
        $.ajax({
            url: '<?php echo site_url("sdm/trans_penugasan_pegawai/loadDataHistoryDataKeluargaPegawai") ?>',
            dataType: 'json',
            type: 'POST',
            data: {kodePegawai:kodePegawai},
            beforeSend: function (xhr) {
                showSpinner('modalUploadDokumen');
            },
            success: function (response) {
                if (response.dataKeluargaPegawai[0]) {
                    var html = '';
                    for (var i=0; i<response.dataKeluargaPegawai.length; i++) {
                        html += '<tr>';
                        html += '<td>' + response.dataKeluargaPegawai[i].MKP_NAMA + '</td>';
                        html += '<td>' + response.dataKeluargaPegawai[i].RHK_NAMA + '</td>';
                        html += '<td><button type="button" class="btn btn-xs btn-success" title="Lihat Dokumen" onclick="viewSimetrisAktaKelahiran(' + response.dataKeluargaPegawai[i].MKP_KODE + ')"><i class="fa fa-lg fa-eye"></i></button></td>';
                        html += '<td><input type="radio" name="idDokumen" value="' + response.dataKeluargaPegawai[i].MKP_KODE + '"></td>';
                        html += '</tr>';
                    }
                    $('#tbdListDokumenSimetris').html(html);
                } else {
                    $('#tbdListDokumenSimetris').html('');
                    toastr.warning('Dokumen tidak ditemukan.');
                }
            },
            error: function (xhr) {
            },
            complete: function (jqXHR) {
                removeSpinner('modalUploadDokumen');
            }
        });
    }

    function viewSimetrisAktaKelahiran(idDokumen) {
        params = 'MKP_KODE=' + idDokumen;
        window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileAktaLahirDakepeg'); ?>?' + params , "Preview", "width=600 height=800,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
    }

    function uploadDokumen(tppenId, kodeDokumen, kategoriDokumen, isCariSimetris, jenisFileUpload, kodePegawai) {
        $('#modalUploadDokumen').modal('show');
        $('#hiddenDtdpIdUpload').val('');
        $('#hiddenTppenIdUpload').val(tppenId);
        $('#hiddenKodeDokumenUpload').val(kodeDokumen);
        $('#labelUploadKategoriDokumen').html('<strong>' + kategoriDokumen + '</strong>');
        $('#inputUploadFileDokumen').val('');
        $('#hiddenIsSimetrisUpload').val(isCariSimetris);
        $('#hiddenJenisFileUpload').val(jenisFileUpload);
        $('#hiddenKodePegawaiUpload').val(kodePegawai);
        $('#radioUploadDokumenFile').prop('checked', true);
        if (isCariSimetris == '1') {
            $('#radioUploadDokumenSimetris').prop('disabled', false);
            $('#radioUploadDokumenSimetrisAll').prop('disabled', false);
        } else {
            $('#radioUploadDokumenSimetris').prop('disabled', true);
            $('#radioUploadDokumenSimetrisAll').prop('disabled', true);
        }
        $('#divUploadDokumenFile').css('display','block');
        $('#divUploadDokumenSimetris').css('display','none');
    }

    function uploadDokumenPendukung(tppenId, kodeDokumen, kategoriDokumen) {
        $('#modalUploadDokumenPendukung').modal('show');
        $('#hiddenDtdpIdUploadPendukung').val('');
        $('#hiddenTppenIdUploadPendukung').val(tppenId);
        $('#hiddenKodeDokumenUploadPendukung').val(kodeDokumen);
        $('#labelUploadKategoriDokumenPendukung').html(kategoriDokumen);
    }

    function uploadEditDokumen(tppenId, kodeDokumen, dtdpId, kategoriDokumen, isCariSimetris, jenisFileUpload, kodePegawai) {
        $('#modalUploadDokumen').modal('show');
        $('#hiddenDtdpIdUpload').val(dtdpId);
        $('#hiddenTppenIdUpload').val(tppenId);
        $('#hiddenKodeDokumenUpload').val(kodeDokumen);
        $('#labelUploadKategoriDokumen').html('<strong>' + kategoriDokumen + '</strong>');
        $('#inputUploadFileDokumen').val('');
        $('#hiddenIsSimetrisUpload').val(isCariSimetris);
        $('#hiddenJenisFileUpload').val(jenisFileUpload);
        $('#hiddenKodePegawaiUpload').val(kodePegawai);
        $('#radioUploadDokumenFile').prop('checked', true);
        if (isCariSimetris == '1') {
            $('#radioUploadDokumenSimetris').prop('disabled', false);
            $('#radioUploadDokumenSimetrisAll').prop('disabled', false);
        } else {
            $('#radioUploadDokumenSimetris').prop('disabled', true);
            $('#radioUploadDokumenSimetrisAll').prop('disabled', true);
        }
        $('#divUploadDokumenFile').css('display','block');
        $('#divUploadDokumenSimetris').css('display','none');
    }

    function uploadEditDokumenPendukung(tppenId, kodeDokumen, dtdpId, kategoriDokumen) {
        $('#modalUploadDokumenPendukung').modal('show');
        $('#hiddenDtdpIdUploadPendukung').val(dtdpId);
        $('#hiddenTppenIdUploadPendukung').val(tppenId);
        $('#hiddenKodeDokumenUploadPendukung').val(kodeDokumen);
        $('#labelUploadKategoriDokumenPendukung').html(kategoriDokumen);
        $('#inputUploadFileDokumenPendukung').val('');
    }

    function uploadFileDokumen(dataUploadDokumen) {
        $.ajax({
            url: '<?php echo site_url('sdm/trans_pengajuan_pensiun/uploadDokumen'); ?>',
            type: 'post',
            dataType: 'json',
            enctype: 'multipart/form-data',
            processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
            contentType: false,
            cache: false,
            data: dataUploadDokumen,
            beforeSend: function () {
                showSpinner('tabelDokumen');
            },
            success: function (response) {
                if (response.status) {
                    toastr.success(response.msg);
                } else {
                    toastr.warning(response.msg);
                }
            },
            error: function () {
            },
            complete: function () {
                removeSpinner('tabelDokumen');
                $('#modalUploadDokumen').modal('hide');
                reloadPanelListDokumen();
            }
        });
    }

    function uploadFileDokumenPendukung(dataUploadDokumen) {
        $.ajax({
            url: '<?php echo site_url('sdm/trans_pengajuan_pensiun/uploadDokumenPendukung'); ?>',
            type: 'post',
            dataType: 'json',
            enctype: 'multipart/form-data',
            processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
            contentType: false,
            cache: false,
            data: dataUploadDokumen,
            beforeSend: function () {
                showSpinner('tabelDokumen');
            },
            success: function (response) {
                if (response.status) {
                    toastr.success(response.msg);
                } else {
                    toastr.warning(response.msg);
                }
            },
            error: function () {
            },
            complete: function () {
                removeSpinner('tabelDokumen');
                $('#modalUploadDokumenPendukung').modal('hide');
                reloadPanelListDokumen();
            }
        });
    }

    function viewDokumen(dtdpId) {
        params = 'dtdpId=' + dtdpId;
        window.open('<?php echo site_url('sdm/trans_pengajuan_pensiun/viewUploadDokumen'); ?>?' + params , "Preview", "width=600 height=800,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
    }

    function viewSkPensiun(tppenId) {
        params = 'tppenId=' + tppenId;
        window.open('<?php echo site_url('sdm/trans_pengajuan_pensiun/viewUploadSk'); ?>?' + params , "Preview", "width=600 height=800,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
    }

    function verifDokumen(dtdpId, kategoriDokumen, tanggalUpload, namaUploader) {
        if (dtdpId) {
            $('#hiddenDtdpId').val(dtdpId);
            $('#modalVerifDokumen').modal('show');
            var html = '';
            html += '<tr>'
            html += '<td class="row-upper nowrap" style="width:30%;">NAMA DOKUMEN</td>';
            html += '<td class="col-center row-upper nowrap" style="width:5%;">:</td>';
            html += '<td style="width:65%;">' + kategoriDokumen + '</td>';
            html += '</tr>';
            html += '<tr>';
            html += '<td class="row-upper nowrap">TANGGAL UPLOAD</td>';
            html += '<td class="col-center row-upper nowrap">:</td>';
            html += '<td>' + tanggalUpload + '</td>';
            html += '</tr>';
            html += '<tr>';
            html += '<td class="row-upper nowrap">USER UPLOAD</td>';
            html += '<td class="col-center row-upper nowrap">:</td>';
            html += '<td>' + namaUploader + '</td>';
            html += '</tr>';
            $('#tbdInfoDokumen').html(html);
        } else {
            bootbox.alert({
                message: 'Dokumen belum ada.',
                buttons: {
                    ok: {label: 'Ok', className: 'btn-info'}                    
                }
            });
        }
    }

    function reloadPanelListDokumen() {
        $('.nav-tabs a[href="#tabKelengkapanDokumen"]').tab('show');
        tblListDokumenPengajuan.ajax.reload();
        tblListDokumenPengajuan.columns.adjust();
    }

    function verifPengajuan(tppenId, nama, kodeStatusAju, nip) {
        if (kodeStatusAju == '1') {
            bootbox.confirm({
                message: 'Apakah Anda yakin melakukan verifikasi pengajuan pensiun<br>an. ' + nama + ' / ' + nip + '?',
                buttons: {
                    confirm: {label: 'Yes', className: 'btn-success'},
                    cancel: {label: 'No', className: 'btn-danger'}
                },
                callback: function (konfirmVerif) {
                    if(konfirmVerif) {
                        $.ajax({
                            url: '<?php echo site_url("sdm/trans_pengajuan_pensiun/verifPengajuanPensiun") ?>',
                            dataType: 'json',
                            type: 'POST',
                            data: {tppenId:tppenId},
                            beforeSend: function (xhr) {
                                showSpinner('tabelPengajuan');
                            },
                            success: function (response) {
                                if (response.status) {
                                    toastr.success(response.msg);
                                } else {
                                    toastr.warning(response.msg);
                                }
                                tblListPengajuanPensiun.ajax.reload();
                                tblListPengajuanPensiun.columns.adjust();
                            },
                            error: function (xhr) {
                            },
                            complete: function (jqXHR) {
                                removeSpinner('tabelPengajuan');
                            }
                        });
                    }            
                }
            });
        } else if (kodeStatusAju == '2' || kodeStatusAju == '3') {
            bootbox.alert({
                message: 'Pengajuan sudah diverifikasi atau sudah final.',
                buttons: {
                    ok: {label: 'Ok', className: 'btn-info'}                    
                }
            });
        }
    }

    function ubahPengajuan(tppenId, kodeStatusAju) {
        if (kodeStatusAju == '1' || kodeStatusAju == '2') {
            $.ajax({
                url: '<?php echo site_url("sdm/trans_pengajuan_pensiun/cariPengajuanPensiun") ?>',
                dataType: 'json',
                type: 'POST',
                data: {tppenId:tppenId},
                beforeSend: function (xhr) {
                },
                success: function (response) {
                    $('#modalTambahPengajuan').modal('show');
                    $('#titleModalTambahPengajuan').html('UBAH PENGAJUAN PENSIUN');
                    $('#hiddenTambahIdPengajuan').val(tppenId);
                    $('#inputTambahKodePegawai').val(response.data.kodePegawaiPensiun);
                    $('#selectTambahNamaPegawai').val(response.data.kodePegawaiPensiun);
                    $('#select2-selectTambahNamaPegawai-container').html(response.data.namaPegawaiPensiun);
                    $('#inputTambahNip').val(response.data.nipPegawaiPensiun);
                    $('#selectTambahKategoriPensiun').val(response.data.kodeKategoriPensiun).trigger('change');
                    $('#inputTambahNamaAhliWaris').val(response.data.namaAhliWaris);
                    $('#inputTambahNikAhliWaris').val(response.data.nikAhliWaris);
                    $('#inputTambahAlamatAhliWaris').val(response.data.alamatAhliWaris);
                    $('#inputTambahAlamatPensiunAhliWaris').val(response.data.alamatPensiunAhliWaris);
                    $('#inputTambahTanggalPengajuan').val(response.data.tglPengajuan);
                    $('#inputTambahPengaju').val(response.data.namaPegawaiAju);
                    $('#inputAlamatPensiun').val(response.data.alamatPensiun);
                },
                error: function (xhr) {
                },
                complete: function (jqXHR) {
                }
            });
        } else if (kodeStatusAju == '3') {
            bootbox.alert({
                message: 'Pengajuan sudah final.',
                buttons: {
                    ok: {label: 'Ok', className: 'btn-info'}                    
                }
            });
        }
    }

    function inputSk(tppenId, kodeStatusAju) {
        if (kodeStatusAju == '1' || kodeStatusAju == '2') {
            $.ajax({
                url: '<?php echo site_url("sdm/trans_pengajuan_pensiun/cariPengajuanPensiun") ?>',
                dataType: 'json',
                type: 'POST',
                data: {tppenId:tppenId},
                beforeSend: function (xhr) {
                },
                success: function (response) {
                    $('#modalInputSk').modal('show');
                    $('#hiddenSkIdPengajuan').val(tppenId);
                    $('#hiddenFileSk').val(response.data.fileSk);

                    if (response.status) {
                        $('#inputSkNoSk').val(response.data.noSkPensiun);
                        $('#inputSkTanggalSk').val(response.data.tglSkPensiun);
                        $('#inputSkTanggalBerlaku').val(response.data.tglBerlakuPensiun);
                        $('#selectSkPegawaiTtd').val(response.data.kodePegawaiTtd);
                        $('#select2-selectSkPegawaiTtd-container').html(response.data.namaPengawaiTtdGelar);
                        $('#inputSkNamaPengesah').val(response.data.namaPengesah);
                        if (response.data.kodeStatusAju == '3') {
                            $('#inputSkStatusFinal').prop('checked', true);
                        } else {
                            $('#inputSkStatusFinal').prop('checked', false);
                        }
                        if (response.data.fileSk) {
                            $('#groupBtnViewEditSk').css('display','block');
                            $('#btnInputSkViewSkPensiun').attr('onclick','viewSkPensiun(' + tppenId + ')');
                            $('#inputSkFileSk').css('display','none');
                        } else {
                            $('#groupBtnViewEditSk').css('display','none');
                            $('#btnInputSkViewSkPensiun').attr('onclick','');
                            $('#inputSkFileSk').css('display','block');
                        }
                    } else {
                        $('#inputSkNoSk').val('');
                        $('#inputSkTanggalSk').val('');
                        $('#inputSkTanggalBerlaku').val('');
                        $('#selectSkPegawaiTtd').val('');
                        $('#select2-selectSkPegawaiTtd-container').html('<span class="select2-selection__placeholder">- cari nama pegawai -</span>');
                        $('#inputSkNamaPengesah').val('');
                        $('#inputSkStatusFinal').prop('checked', false);
                    }
                },
                error: function (xhr) {
                },
                complete: function (jqXHR) {
                }
            });
        } else if (kodeStatusAju == '3') {
            bootbox.alert({
                message: 'Pengajuan sudah final.',
                buttons: {
                    ok: {label: 'Ok', className: 'btn-info'}                    
                }
            });
        }
    }

    function batalPengajuan(tppenId, namaPegawaiPensiun, nipPegawaiPensiun, tglPengajuan, kodeStatusAju, isLengkapBerkas) {
        if (kodeStatusAju != '3') {
            $('#modalBatalPengajuan').modal('show');
            $('#hiddenTppenIdBatalPengajuan').val(tppenId);
            $('#inputNamaPegawaiBatalPengajuan').val(namaPegawaiPensiun);
            $('#inputNipBatalPengajuan').val(nipPegawaiPensiun);
            $('#inputTanggalPengajuanBatalPengajuan').val(tglPengajuan);
            if (kodeStatusAju == '1') {
                htmlStatus = '<span class="label label-default">Pengajuan</span>';
            } else if (kodeStatusAju == '2') {
                htmlStatus = '<span class="label label-success">Verif</span>';
            } else if (kodeStatusAju == '3') {
                htmlStatus = '<span class="label label-info">Final</span>';
            }
            $('#spanStatusPengajuanBatalPengajuan').html(htmlStatus);
            if (isLengkapBerkas == '0') {
                htmlBerkas = '<span class="label label-default">Belum Lengkap</span>';
            } else if (isLengkapBerkas == '1') {
                htmlBerkas = '<span class="label label-info">Lengkap</span>';
            }
            $('#spanBerkasBatalPengajuan').html(htmlBerkas);
            $('#inputAlasanBatalPengajuan').val('');
        } else {
            bootbox.alert({
                message: 'Pengajuan sudah Final. Tidak dapat dilakukan pembatalan.',
                buttons: {
                    ok: {label: 'Ok', className: 'btn-info'}                    
                }
            });
        }
    }

    function showInputFileSk(btnEditSk) {
        $(btnEditSk).parent().parent().find('#inputSkFileSk').css('display','block');
    }

    function iniSatker() {
        /*$('#selectCariSatuanKerja').select2({
            placeholder: "- pilih satuan kerja -",
            minimumInputLength: 0,
            ajax: {
                url: '<?php echo site_url("sdm/trans_pengajuan_pensiun/loadSatuanKerja") ?>',
                dataType: 'json',
                type: 'POST',
                data: function (params) {
                    return {key:params.term}
                }
            },
            theme: "bootstrap",
            width: '100%'
        });*/
        $selectUnitKerja = $('#selectCariSatuanKerja');
        $('#selectCariSatuanKerja').multiselect({
            includeSelectAllOption: true,
            enableFiltering: true,
            enableHTML: true,
            includeResetOption: true,
            includeResetDivider: true,
            enableCaseInsensitiveFiltering: true,
            maxHeight: 200,
            buttonClass: 'btn',
            buttonWidth: '280px',
            buttonText: function (options, select) {
                if (options.length === 0) {
                    return '-- Silakan pilih --';
                }
                else {
                    var labels = [];
                    options.each(function () {
                        if ($(this).attr('label') !== undefined) {
                            labels.push($(this).attr('label').trim());
                        }
                        else {
                            labels.push($(this).text().trim());
                        }
                    });
                    return labels.join(', ') + '';
                }
            },
            templates: {
                filter: '<li class="multiselect-item filter"><div class="input-group"><span class="input-group-addon"><i class="fa fa-lg fa-search"></i></span><input class="form-control multiselect-search" type="text"></div></li>',
                filterClearBtn: '<span class="input-group-btn"><button class="btn btn-default multiselect-clear-filter" type="button"><i class="fa fa-lg fa-times-circle"></i></button></span>',
                resetButton: '<li class="multiselect-reset text-center"><div class="input-group"><a class="btn btn-danger" style="width: 100%;"></a></div></li>'
            },
            onChange: function (element, checked) {
                if (element) {
                    var currentMsuKode = element.val();
                    if (checked) {
                        var arrChkElm = [];
                        var arrChkVal = [];
                        $('ul.multiselect-container input[type="checkbox"]').each(function (i, val) {
                            var regex = new RegExp('^' + currentMsuKode + '.*'); // LIKE VAR%
                            var $currentVal = $(val);
                            if ($currentVal.val().match(regex)) {
                                arrChkElm.push($currentVal);
                                arrChkVal.push($(val).val());
                            }
                        });
                        $selectUnitKerja.multiselect('select', arrChkVal);
                    }
                }
            },
            onInitialized: function(select, container) {
                $('#satkerSpinner').hide();
            }
        });
    }

    function initTanggal() {
        $('.inputmaskDMY').inputmask({mask: 'd-m-y'});
        $('.datetimepickerDMY').datetimepicker({
            format: 'DD-MM-YYYY',
            language: 'en-EN',
            keepOpen: false,
            pickTime: false,
            endDate: new Date()
        });
        $('.inputmaskMY').inputmask({mask: 'm-y'});
        $('.datetimepickerMY').datetimepicker({
            format: 'MM-YYYY',
            language: 'en-EN',
            keepOpen: false,
            pickTime: false,
            viewMode: "months", 
            minViewMode: "months",
            endDate: new Date()
        });
    }

    function loadKodeNamaNip(param) {
        $.ajax({
            url: '<?php echo site_url("sdm/trans_pengajuan_pensiun/loadKodeNamaNip") ?>',
            dataType: 'json',
            type: 'POST',
            data: param,
            beforeSend: function (xhr) {
            },
            success: function (response) {
                if (response) {
                    $('#inputTambahKodePegawai').val(response.data.kodePegawai);
                    $('#inputTambahNip').val(response.data.nip);
                    $('#selectTambahNamaPegawai').val(response.data.kodePegawai);
                    if (response.data.namaPegawai) {
                        $('#select2-selectTambahNamaPegawai-container').html(response.data.namaPegawai);
                    } else {
                        $('#select2-selectTambahNamaPegawai-container').html('<span class="select2-selection__placeholder">- cari nama pegawai -</span>');
                    }
                    if(!response.status) {
                        toastr.warning(response.msg);
                    }
                }
            },
            error: function (xhr) {
            },
            complete: function (jqXHR) {
            }
        });
    }

    function loadInfoPegawai(tppenId) {
        $.ajax({
            url: '<?php echo site_url("sdm/trans_pengajuan_pensiun/loadInfoPegawai") ?>',
            dataType: 'json',
            type: 'POST',
            data: {tppenId:tppenId},
            beforeSend: function (xhr) {
                showSpinner('panelInformasiPegawai');
            },
            success: function (response) {
                if (response.status) {
                    var urlFoto = '<?php echo site_url("sdm/trans_penugasan_pegawai/load_image_by_kode_pegawai/foto/")?>' + response.data.kodePegawai;
                    var html = '<tr><td rowspan="15" style="width:200px; vertical-align:top;"><div style="padding: 0px 5px;  display: inline-block; position: relative;"><div style="height: 230px; width: 175px; margin: auto; background: #CACACA; overflow-y: hidden;"><img id="imgFoto" src="' + urlFoto + '" alt="" width="100%" height="auto"></div></div></td></tr>';
                    html += '';
                    html += '<tr><td><strong>NAMA</strong></td></tr>';
                    html += '<tr><td><p>' + response.data.namaPegawai + '</p></td></tr>';
                    html += '<tr><td><strong><?=strtoupper(LABEL_NIP)?> / KODE PEGAWAI</strong></td></tr>';
                    html += '<tr><td><p>' + response.data.nip + ' / ' + response.data.kodePegawai +'</p></td></tr>';
                    html += '<tr><td><strong>SATUAN KERJA</strong></td></tr>';
                    html += '<tr><td><p>' + response.data.satker + '</p></td></tr>';
                    html += '<tr><td><strong>TEMPAT & TANGGAL LAHIR</strong></td></tr>';
                    html += '<tr><td><p>' + response.data.tempatLahir + ', ' + response.data.tanggalLahir +'</p></td></tr>';
                    html += '<tr><td><strong>JENIS KELAMIN</strong></td></tr>';
                    html += '<tr><td><p>' + response.data.jenisKelamin + '</p></td></tr>';
                    html += '<tr><td><strong>STATUS / GOLONGAN</strong></td></tr>';
                    html += '<tr><td><p>' + response.data.status + ' / ' + response.data.golongan +'</p></td></tr>';
                    html += '<tr><td><strong>NO. HP</strong></td></tr>';
                    html += '<tr><td><p>' + response.data.noHp + '</p></td></tr>';
                    $('#tbdInfoPegawai').html(html);
                    $('#inputNoHp').val(response.data.noHp);
                } else {
                    $('#inputNoHp').val('');
                }
                removeSpinner('panelInformasiPegawai');
            },
            error: function (xhr) {
            },
            complete: function (jqXHR) {
                removeSpinner('panelInformasiPegawai');
            }
        });
    }

    function loadRiwayatPesan(tppenId) {
        $.ajax({
            url: '<?php echo site_url("sdm/trans_pengajuan_pensiun/loadRiwayatPesan") ?>',
            dataType: 'json',
            type: 'POST',
            data: {tppenId:tppenId},
            beforeSend: function (xhr) {
                showSpinner('tabelKomunikasi');
            },
            success: function (response) {
                $('#tbdRiwayatPesan').html('');
                if (response.status) {
                    var html = '';
                    $.each(response.data , function(index, pesan) {
                        html += '<tr>';
                        html += '<td width="100px">' + pesan.tglRencanaKirim + '<br>' + pesan.jamRencanaKirim +'</td>';
                        html += '<td style="white-space: pre-wrap;">' + pesan.pesan + '</td>';
                        html += '</tr>';
                    });
                    $('#tbdRiwayatPesan').html(html);
                } else {
                    $('#tbdRiwayatPesan').html('<tr><td colspan="2"><center>Belum ada pesan yang dikirim.</center></td></tr>');
                }
                if (response.isBatalPengajuan  == '1') {
                    $('#inputPesan').prop('disabled', true);
                    $('#btnKirimPesan').prop('disabled', true);
                    $('#btnKirimPesan').removeClass('btn-info');
                } else {
                    $('#inputPesan').prop('disabled', false);
                    $('#btnKirimPesan').prop('disabled', false);
                    $('#btnKirimPesan').addClass('btn-info');
                }
                removeSpinner('tabelKomunikasi');
            },
            error: function (xhr) {
            },
            complete: function (jqXHR) {
                removeSpinner('tabelKomunikasi');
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