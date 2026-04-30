<link href="<?php echo base_url('assets/css/bootstrap-multiselect.css') ?>" rel="stylesheet">
<?php
if (empty($bootstrap3)) {

    echo '<link href="' . base_url("assets/css/bootstrap-multiselect-ext-bs2.css") . '" rel="stylesheet">';
}
?>
<style>
    .tanggal_cari {
        width:60px;
    }
    .modal-extra-width {
        left: 30%;
        width: 80%;
    }
    td > label{
        display: inline;
    }
    .table thead th {
        text-align: center;
        vertical-align: middle;
    }

    .sectionPad {
        padding-bottom: 10px;
    }

    table.fixedCol td:first-child {
        width: 125px;
    }
    .uppercase {
        text-transform: uppercase;
    }
    .handsontable .currentRow {
        background-color: #B8B8CE;
    }
    .handsontable .current {
        background-color: #B8B8CE;
    }
    .handsontable td.deletedRow {
        background:#FF6767  ;
        /*background:#98D4A3; */
    }
    body {
        padding-bottom: 40px;
    }
    .modal-extra-width {
        margin-left: -385px;
        width: 1290px;
    }
    .wrapperReadonlySection{
        /*display: none;*/
        /*height: 100%;*/
        height: 150px;
        width: 100%;
        /*right: 0;*/
        background: transparent;
        background: rgba(255, 255, 255, 0.0);
        position: absolute;
        z-index: 999;
    }
</style>

<!--BEGIN LOADING MODAL------------------------------------------------------------------------------------------------------------->
<div id="loading" class="modal active hide modal-center" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="loading-notif" class="label label-important">Menyimpan</span>
    </div>
</div>
<!--END OF LOADING MODAL------------------------------------------------------------------------------------------------------------->


<!-- Modal -->
<div id="mdlTambahShift" class="modal hide fade modal-extra-width modal-center" tabindex="-1" role="dialog" aria-labelledby="mdlTambahShiftLabel" aria-hidden="true" data-keyboard="false">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlTambahShiftLabel">Rincian Shift</h3>
    </div>
    <div class="modal-body">
        <div class="row-fluid">
            <div class="span6">
            <table>
                <tr>
                    <td style="width: 120px">Nama Pegawai</td>
                    <td><input type="text" id="inputNamaPegawaiTambahShift" readonly></td>
                </tr>
                <tr>
                    <td style="width: 80px;">Tanggal Mulai</td>
                    <td>
                        <div id="dateTanggalAwalTambahShift" class="input-append date">
                            <input class="input-small" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAwalTambahShift" id="inputTanggalAwalTambahShift" data-placement="bottom">
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                            </span>
                        </div>
                        <span style="margin: 0px 2px 0px 2px">s/d</span>
                        <div id="dateTanggalAkhirTambahShift" class="input-append date">
                            <input class="input-small" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAkhirTambahShift" id="inputTanggalAkhirTambahShift" data-placement="bottom">
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                            </span>
                        </div>
                    </td>                
                </tr>
                <tr>
                    <td>
                        <input type="checkbox" id="inputStatusRincian" name="statusRincian">&nbsp;<label for="inputStatusRincian">Rincian Group</label>
                    </td>
                    <td>
                        <!--<span id="dropdownShiftTambahRincian"></span>-->
                        <select id="selectSingleShift" name="singleShift"></select>
                    </td>
                </tr>
            </table>
            </div>
            <div class="span6">
                <h3 id="namaShiftTitle" style="margin-bottom: 4px;"></h3>
                <table id="tblInfoShift" class="table table-striped"></table>
            </div>
        </div>
        <!--        <div id="dateRincianTglAwal" class="input-append date">'
                            <input class="input-small" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="rincianTglAwal" id="inputRincianTglAwal" readonly>
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                            </span>
                        </div>-->
        <div id="contentRincianShift" style="display: none;">
            <div class="btn-group">
                <!--<button id="btnTambahRowShift" class="btn btn-primary">Tambah Rincian</button>-->
            </div>
            <div id="htContentTambahDetailShift"></div>
<!--            <table id="tblRincianShift" class="table table-bordered table-condensed">
                <thead>
                    <tr>
                        <th>Tgl. Awal</th>
                        <th>Jumlah Hari</th>
                        <th>Tgl. Akhir</th>
                        <th>Nama Shift Group</th>
                    </tr>
                </thead>
                <tbody>
                     row rincian shift
                </tbody>
            </table>-->
        </div>
    </div>
    <div class="modal-footer">
        <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Batal</button>
        <button id="btnSimpanRowShift" class="btn btn-success">Ya</button>
    </div>
</div>


<!-- Modal UBAH DETAIL-->
<div id="mdlUbahDetailShift" class="modal hide fade modal-extra-width modal-center" tabindex="-1" role="dialog" aria-labelledby="mdlUbahDetailShiftLabel" aria-hidden="true" data-keyboard="false">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlUbahDetailShiftLabel">Ubah Rincian Shift</h3>
    </div>
    <div class="modal-body">
        <table>
            <tr>
                <td style="width: 120px">Nama Pegawai</td>
                <td><input type="text" id="inputNamaPegawaiUbahDetailShift" readonly></td>
                <td style="width: 80px;"></td>
                <td style="width: 80px;">Tanggal Mulai</td>
                <td>
                    <!--<div id="dateTanggalAwalUbahDetailShift" class="input-append date">-->
                    <input class="input-small" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAwalUbahDetailShift" id="inputTanggalAwalUbahDetailShift" readonly data-placement="bottom">
                    <!--<span class="add-on">-->
                        <!--<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>-->
                    <!--</span>-->
                    </div>
                    <span style="margin: 0px 2px 0px 2px">s/d</span>
                    <!--<div id="dateTanggalAkhirUbahDetailShift" class="input-append date">-->
                    <input class="input-small" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAkhirUbahDetailShift" id="inputTanggalAkhirUbahDetailShift" readonly data-placement="bottom">
                    <!--<span class="add-on">-->
                        <!--<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>-->
                    <!--</span>-->
                    </div>
                </td>
            </tr>
        </table>
        <div id="contentUbahDetailShift">
            <div id="htContentUbahDetailShift"></div>
        </div>
    </div>
    <div class="modal-footer">
        <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Batal</button>
        <button id="btnSimpanUbahRowShift" class="btn btn-success">Ya</button>
    </div>
</div>
<!--<div id="htContentTambahDetailShift"></div>-->
<div class="btn-group">
<!--        <button class="btn btn-primary" type="button" id="btnTambah"><i class="icon-plus"></i> Tambah Baru</button>
    <button class="btn btn-warning" type="button" id="btnUbah"><i class="icon-edit"></i> Ubah</button>
    <button class="btn btn-danger" type="button" id="btnHapus"><i class="icon-trash"></i> Hapus</button>
    <button class="btn btn-success" type="submit" id="btnSimpan"><i class="icon-envelope"></i> Simpan</button>
    <button class="btn btn-info" type="button" id="btnCari" data-toggle="modal" data-target="#modalCari"><i class="icon-list"></i> Cari</button>
    <button class="btn btn-inverse" type="button" id="btnCetak"><i class="icon-white icon-print"></i> Cetak</button>-->
</div>

<span class="blinker right">SDM - TRANSAKSI SHIFT & ABSENSI</span>
<div class="row-fluid well">
    <table>
        <tr>
            <td style="padding-right: 5px;">Unit Kerja</td>
            <td>
                <?php showDropdownSatkerByUserPrivilege('id="satker" name="satker[]" multiple'); ?>
            </td>
            <td style="padding-left: 20px; padding-right: 5px">Periode Aktif Penugasan</td>
            <td>
            <?php echo dropdownBulan($attributes = 'id="selectBulanPenugasan" name="bulan" class="input-small"', date("m")); ?>
            <?php echo dropdownTahun($attributes = 'id="selectTahunPenugasan" name="tahun" class="input-small"', array('addYear' => 1), date("Y")); ?>
            </td>
            <td style="padding-left: 20px; padding-right: 5px">Nama Pegawai</td>
            <td>
                <select id="selectPegawai" name="pegawai" style="width: 200px;">
                    <option>--</option>
                </select>
            </td>
        </tr>
    </table>
</div>
<div class="row-fluid well">
    <div class="bs-docs-example">
        <ul id="absensiTabBtn" class="nav nav-tabs">
            <li class="active"><a class="btn-success" href="#" data-id="shiftGroupPegawai" data-toggle="tab">Shift Group Pegawai</a></li>
            <li><a id="tabGantiShiftPegawai" class="btn-warning" href="#" data-id="gantiShiftPegawai" data-toggle="tab">Ganti Shift Pegawai</a></li>
            <li><a id="tabAbsensi" class="btn-danger" href="#" data-id="absensi" data-toggle="tab">Ketidakhadiran Pegawai (Absensi)</a></li>
        </ul>
        <!--<div id="absensiTabContent" class="tab-content">-->
        <div class="tab-pane active" id="shiftGroupPegawai">
            <fieldset style="overflow-x: hidden">
                <legend class="btn-success" style="padding-left: 5px;">Detil Shift Pegawai</legend>
                <div class="btn-group span5" style="margin: 8px 0px -10px 0px; z-index: 1">
                    <button type="button" id="btnMdlTambahShift" class="btn btn-primary">Tambah</button>
                    <button type="button" id="btnSimpanDetailShift" class="btn btn-success" disabled>Simpan</button>
                </div>
                <div class="btn-group span6" style="margin: 0px 0px -10px 121px; z-index: 1">
                    <table class="right">
                        <tr>
                            <td style="padding-right: 5px">Periode Shift</td>
                            <td>
                                <div id="dateTanggalAwal" class="input-append date">
                                    <input class="input-small" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="periodeTanggalAwal" id="inputPeriodeTanggalAwal" data-placement="bottom">
                                    <span class="add-on">
                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                    </span>
                                </div>
                                <span style="margin: 0px 2px 0px 2px">s/d</span>
                                <div id="dateTanggalAkhir" class="input-append date">
                                    <input class="input-small" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="periodeTanggalAkhir" id="inputPeriodeTanggalAkhir" data-placement="bottom">
                                    <span class="add-on">
                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                    </span>
                                </div>
                            </td>
                            <td style="padding-left: 5px;">
                                <button type="button" id="submitFilter" class="btn btn-primary">Tampilkan</button>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="span12" style="margin-left: 0px;">
                    <div id="htContentDetailShift"></div>
                </div>
            </fieldset>
            <span class="label label-info">Catatan: Shift yang sudah dipakai untuk transaksi tidak dapat dihapus.</span>
        </div>
        <div class="tab-pane hide" id="gantiShiftPegawai">

            <fieldset style="overflow-x: hidden">
                <legend class="btn-warning" style="padding-left: 5px;">Detil Ganti Shift Pegawai</legend>
                <div class="row-fluid" style="margin-top: 12px;">
                    <div class="span5">
                        <form id="frmGantiShift" style="margin-bottom: 0px !important;">
                            <table>
                                <tbody>
                                    <tr>
                                        <td style="padding-right: 5px">Nama Pegawai</td>
                                        <td>
                                            <input type="hidden" id="hiddenAksiGantiShift" name="aksiGantiShift">
                                            <input type="hidden" id="hiddenIdTransGantiShift" name="idTransGantiShift">
                                            <input type="hidden" id="hiddenIdPegawaiGantiShift" name="idPegawaiGantiShift">
                                            <input type="text" id="namaPegawaiGantiShift" name="namaPegawaiGantiShift" readonly required>
                                        </td>
                                    </tr>
                                    <!--<tr id="wrapperTglGantiShift" class="wrapperReadonlySection" style="height: 32px;"></tr>-->
                                    <tr id="wrapperGantiShift" class="wrapperReadonlySection" style="height: 115px;"></tr>
                                    <tr>
                                        <td>Tanggal</td>
                                        <td>
                                            <div id="dateTanggalAwalGantiShift" class="input-append date">
                                                <input class="input-small" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="periodeTanggalAwalGantiShift" id="inputPeriodeTanggalAwalGantiShift" data-placement="bottom" disabled>
                                                <span class="add-on">
                                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                                </span>
                                            </div>
                                            <span style="margin: 0px 2px 0px 2px">s/d</span>
                                            <div id="dateTanggalAkhirGantiShift" class="input-append date">
                                                <input class="input-small" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="periodeTanggalAkhirGantiShift" id="inputPeriodeTanggalAkhirGantiShift" data-placement="bottom" disabled>
                                                <span class="add-on">
                                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Shift Group Sebelumnya</td>
                                        <td>
                                            <input type="text" id="inputShiftGantiShiftLama" name="shiftGantiShiftLama" readonly>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Shift Group Baru</td>
                                        <td>
                                            <!--<span id="dropdownShiftGantiShift"></span>-->
                                            <select id="selectShiftGantiShiftBaru" name="shiftGantiShiftBaru" required disabled>

                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Alasan Ganti Shift</td>
                                        <td>
                                            <textarea id="txtAlasanGantiShift" name="alasanGantiShift" style="resize: none; text-align: left" required disabled></textarea>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="btn-group span5" style="margin: 8px 0px -10px 0px; z-index: 1">
                                <button type="button" id="btnTambahGantiShift" class="btn btn-primary">Tambah</button>
                                <button type="button" id="btnUbahGantiShift" class="btn btn-warning" disabled>Ubah</button>
                                <button type="button" id="btnSimpanGantiShift" class="btn btn-success" disabled>Simpan</button>
                                <button type="button" id="btnBatalGantiShift" class="btn btn-danger" disabled>Batal</button>
                            </div>
                        </form>
                    </div>
                    <div class="span7">
                        <h3 id="namaGantiShiftTitle" style="margin-bottom: 4px;"></h3>
                        <table id="tblInfoGantiShift" class="table table-striped" style="width: 100%;"></table>
                    </div>
                </div>
                <div class="row-fluid">
                    <div class="span8">
                    </div>
                    <div class="span4" style="text-align: right;">
                        <div id="dateTanggalAwalHistoryShift" class="input-append date">
                            <input class="input-small" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="periodeTanggalAwalHistoryShift" id="inputPeriodeTanggalAwalHistoryShift" data-placement="bottom">
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                            </span>
                        </div>
                        <span style="margin: 0px 2px 0px 2px">s/d</span>
                        <div id="dateTanggalAkhirHistoryShift" class="input-append date">
                            <input class="input-small" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="periodeTanggalAkhirHistoryShift" id="inputPeriodeTanggalAkhirHistoryShift" data-placement="bottom">
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                            </span>
                        </div>
                        <button type="button" id="submitFilterHistoryShift" class="btn btn-primary">Tampilkan</button>
                    </div>
                </div>
                <div class="span12" style="margin-left: 0px;">
                    <div id="htContentGantiShift"></div>
                </div>
            </fieldset>
        </div>
        <div class="tab-pane hide" id="absensi">
            <fieldset style="overflow-x: hidden">
                <legend class="btn-danger" style="padding-left: 5px;">Detil Ketidakhadiran Pegawai</legend>
                <form id="frmAbsen" style="margin-bottom: 0px !important;">
                    <table>
                        <tbody>
                            <tr>
                                <td style="padding-right: 5px">Nama Pegawai</td>
                                <td>
                                    <input type="hidden" id="hiddenAksiAbsen" name="aksiAbsen">
                                    <input type="hidden" id="hiddenIdTransAbsen" name="idTransAbsen">
                                    <input type="hidden" id="hiddenIdPegawaiAbsen" name="idPegawaiAbsen">
                                    <input type="text" id="namaPegawaiAbsen" name="namaPegawaiAbsen" readonly required>
                                </td>
                            </tr>
                            <tr id="wrapperAbsensi" class="wrapperReadonlySection" style="height: 95px;"></tr>
                            <tr>
                                <td>Tanggal</td>
                                <td>
                                    <div id="dateTanggalAwalAbsen" class="input-append date">
                                        <input class="input-small" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="periodeTanggalAwalAbsen" id="inputPeriodeTanggalAwalAbsen" data-placement="bottom" disabled>
                                        <span class="add-on">
                                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                        </span>
                                    </div>
                                    <span style="margin: 0px 2px 0px 2px">s/d</span>
                                    <div id="dateTanggalAkhirAbsen" class="input-append date">
                                        <input class="input-small" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="periodeTanggalAkhirAbsen" id="inputPeriodeTanggalAkhirAbsen" data-placement="bottom" disabled>
                                        <span class="add-on">
                                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                        </span>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Status Absensi</td>
                                <td>
                                    <select id="selectStatusAbsen" name="statusAbsen" required disabled>
                                        <?php echo $optionStatusAbsen; ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td>Alasan Absen</td>
                                <td>
                                    <textarea id="txtAlasanAbsen" name="alasanAbsen" style="resize: none;" required disabled></textarea>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="btn-group span5" style="margin: 8px 0px -10px 0px; z-index: 1">
                        <button type="button" id="btnTambahAbsen" class="btn btn-primary">Tambah</button>
                        <button type="button" id="btnUbahAbsen" class="btn btn-warning" disabled>Ubah</button>
                        <button type="button" id="btnSimpanAbsen" class="btn btn-success" disabled>Simpan</button>
                        <button type="button" id="btnBatalAbsen" class="btn btn-danger" disabled>Batal</button>
                    </div>
                </form>
                <div class="btn-group span6" style="margin: 0px 0px -10px 121px; z-index: 1">
                    <table class="right">
                        <tr>
                            <td style="padding-right: 5px">Periode Shift</td>
                            <td>
                                <div id="dateTanggalAwalHistoryAbsen" class="input-append date">
                                    <input class="input-small" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="periodeTanggalAwalHistoryAbsen" id="inputPeriodeTanggalAwalHistoryAbsen" data-placement="bottom">
                                    <span class="add-on">
                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                    </span>
                                </div>
                                <span style="margin: 0px 2px 0px 2px">s/d</span>
                                <div id="dateTanggalAkhirHistoryAbsen" class="input-append date">
                                    <input class="input-small" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="periodeTanggalAkhirHistoryAbsen" id="inputPeriodeTanggalAkhirHistoryAbsen" data-placement="bottom">
                                    <span class="add-on">
                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                    </span>
                                </div>
                            </td>
                            <td style="padding-left: 5px;">
                                <button type="button" id="submitFilterHistoryAbsen" class="btn btn-primary">Tampilkan</button>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="span12" style="margin-left: 0px;">
                    <div id="htContentAbsen"></div>
                </div>
            </fieldset>
        </div>
        <!--</div>-->
    </div>
</div>

<script type="text/javascript">
    let gTmpSelectedPegawai = '';
    $(document).ready(function () {
        /***************************************************************************
         * GLOBAL VAR
         ***************************************************************************/
        var $selectUnitKerja = $('#satker'),
                $selectPegawai = $('#selectPegawai'),
                dataDetailShift = [],
                dataGantiShift = [],
                dataAbsen = [],
                $htContentDetailShift = $("#htContentDetailShift"),
                $htContentTambahDetailShift = $("#htContentTambahDetailShift"),
                $htContentUbahDetailShift = $("#htContentUbahDetailShift"),
                $htContentGantiShift = $("#htContentGantiShift"),
                $htContentAbsen = $("#htContentAbsen"),
                //dataDropdownShift = $.parseJSON('<?php echo $dataDropdownShift; ?>'),
                dataDropdownPegawai = $.parseJSON('<?php echo $dataDropdownPegawai; ?>'),
                dataDropdownShiftByUnit = [],
                dataDropdownPegawaiByUnit = [],
                dataNamaShift = [],
                $htInstanceDetailShift = $htContentDetailShift.handsontable('getInstance'),
                $htInstanceTambahDetailShift = $htContentTambahDetailShift.handsontable('getInstance'),
                $htInstanceUbahDetailShift = $htContentUbahDetailShift.handsontable('getInstance'),
                $htInstanceGantiShift = $htContentGantiShift.handsontable('getInstance'),
                $htInstanceAbsen = $htContentAbsen.handsontable('getInstance'),
                dataAvailableShiftGroup = [],
                // selected row in detail shift table
                selectedDetailRow = '';
                // date_validator_regexp = /^\d{2}\/\d{2}\/\d{4}$/;
                date_validator_regexp = /^\d{2}\-\d{2}\-\d{4}$/;
                alwaysEnableRsaCuti = false;
                
                ;

        // GENERATE SHIFT BY UNIT CODE
//                $.each(dataDropdownShift, function (i, val) {
//                        kodeUnit = $selectUnitKerja.val();
//                        genShiftByUnit(kodeUnit);
//                });
//
        // GENERATE PEGAWAI BY UNIT CODE
        $.each(dataDropdownPegawai, function (i, val) {
            kodeUnit = $selectUnitKerja.val();
            genPegawaiByUnit(kodeUnit);
        });

        String.prototype.isValidDate = function () {
            dateExp = new RegExp("^([0-9]{2})-([0-9]{2})-([0-9]{4})$");
            matches = dateExp.exec(this);
            if (!matches)
                return false;

            date = new Date(matches[3], (matches[2] - 1), matches[1]);

            return (date.getDate() == matches[1]) && ((date.getMonth() == (matches[2] - 1)) && (date.getFullYear() == matches[3]));
        }

        function dateFormat(inputFormat) {
            function pad(s) {
                return (s < 10) ? '0' + s : s;
            }
            var d = new Date(inputFormat);
            return [pad(d.getDate()), pad(d.getMonth() + 1), d.getFullYear()].join('-');
        }

        function dateDiff(first, second) {
            f = first.split('-')
            firstDate = new Date(f[2], f[1] - 1, f[0]);

            s = second.split('-')
            secDate = new Date(s[2], s[1] - 1, s[0]);

            return (secDate - firstDate) / (1000 * 60 * 60 * 24);
        }


        function initRincianShift() {
            var msuKode = $('#satker').val(),
                    tglAwal = $('#inputTanggalAwalTambahShift').val(),
                    tglAkhir = $('#inputTanggalAkhirTambahShift').val()
                    ;

            $.ajax({
                url: '<?php echo site_url('sdm/trans_status_shift_absensi/loadShiftByPeriod') ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    msuKode: msuKode,
                    tglAwal: tglAwal,
                    tglAkhir: tglAkhir
                },
                success: function (response) {

                    initTableTambahDetailShift();
                    $("#selectSingleShift").empty();
                    $("#selectSingleShift").html(optionsShift(response.dataDropdownShift, {emptyFirstOpt: true}));

                    // set global var
                    dataDropdownShiftByUnit = response.dataDropdownShift;

                    // reset dataNamaShift
                    dataNamaShift = [];
                    $.each(dataDropdownShiftByUnit, function (i, v) {
                        // GENERATE SHIFT BY UNIT CODE
                        dataNamaShift.push(v.shiftText);
                    });

                    var dataRincian = new Array(),
                            diff = dateDiff(tglAwal, tglAkhir)
                            ;

                    for (i = 0; i <= diff; i++) {
                        if (i == 0) {
                            sDate = tglAwal;
                        } else {
                            sDate = nextDay;
                        }
                        dataRincian.push(
                                {tglAwal: sDate, jumlahHari: 1, tglAkhir: nextDayShift(sDate, 1)});

                        nextDay = nextDayShift(sDate, 2);
                    }
                    $htInstanceTambahDetailShift.loadData(dataRincian);
                }
            });
        }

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

        function getPegawaiByUnit() {
            var idUnit = $selectUnitKerja.val();
            if (idUnit != '') {

                var bulan = $('#selectBulanPenugasan').val();
                var tahun = $('#selectTahunPenugasan').val();

                $.ajax({
                    url: "<?php echo site_url('sdm/trans_status_shift_absensi/getPegawaiByUnit'); ?>",
                    type: "post",
                    dataType: 'json',
                    data: {
                        idUnit: idUnit,
                        bulan: bulan,
                        tahun: tahun
                    },
                    success: function (response) {
                        $selectPegawai.empty();
                        $selectPegawai.html(optionsPegawai(response.dataPegawai));
                        if(gTmpSelectedPegawai) {
                            $selectPegawai.val(gTmpSelectedPegawai);
                        }


                        var firstSelectedPegawai = $selectPegawai.find('option:first');

                        $('#namaPegawaiGantiShift').val(firstSelectedPegawai.text());
                        $('#namaPegawaiAbsen').val(firstSelectedPegawai.text());

                        initTableTambahDetailShift();
                        initTableUbahDetailShift();


                        var tglAwal = $('#inputTanggalAwalTambahShift').val(),
                                tglAkhir = $('#inputTanggalAkhirTambahShift').val()
                                ;
                        $.ajax({
                            url: '<?php echo site_url('sdm/trans_status_shift_absensi/loadShiftByPeriod') ?>',
                            type: 'post',
                            dataType: 'json',
                            data: {
                                msuKode: idUnit,
                                tglAwal: tglAwal,
                                tglAkhir: tglAkhir
                            },
                            success: function (response) {

                                $("#selectSingleShift").empty();
                                $("#selectSingleShift").html(optionsShift(response.dataDropdownShift));
                                $("#selectShiftGantiShiftBaru").empty();
                                $("#selectShiftGantiShiftBaru").html(optionsShift(response.dataDropdownShift));

                                // set global var
                                dataDropdownShiftByUnit = response.dataDropdownShift;

                                // reset dataNamaShift
                                dataNamaShift = [];
                                $.each(dataDropdownShiftByUnit, function (i, v) {
                                    // GENERATE SHIFT BY UNIT CODE
                                    dataNamaShift.push(v.shiftText);
                                });
                            }
                        });

                        onChangePegawaiGetStatusAbsen();
                    },
                    error: function (jqXHR) {
                        console.log('status: ' + jqXHR.statusText);
                    }
                });
            }
        }

//                function genShiftByUnit(kodeUnit) {
//                        if (kodeUnit != '00') {
//                                dataNamaShift = new Array(); // empty GLOBAL VAR
//                                output = new Array();
//                                regex = new RegExp('^' + kodeUnit + '.*'); // LIKE VAR%
//                                $.each(dataDropdownShift, function (i, v) {
//                                        currentKodeUnit = v.unitKode;
//                                        if (currentKodeUnit.match(regex) || currentKodeUnit == '00') {
//                                                output.push(v);
//
//                                                // GENERATE SHIFT BY UNIT CODE
//                                                dataNamaShift.push(v.shiftText);
//                                        }
//                                });
//                                dataDropdownShiftByUnit = output;
//                        } else {
//                                dataDropdownShiftByUnit = dataDropdownShift;
//
//
//                                $.each(dataDropdownShiftByUnit, function (i, v) {
//                                        // GENERATE SHIFT BY UNIT CODE
//                                        dataNamaShift.push(v.shiftText);
//                                });
//                        }
//                }

        function genPegawaiByUnit(kodeUnit) {
            if (kodeUnit != '00') {
                output = new Array();
                regex = new RegExp('^' + kodeUnit + '.*'); // LIKE VAR%
                $.each(dataDropdownPegawai, function (i, v) {
                    currentKodeUnit = v.unitKode;
                    if (currentKodeUnit.match(regex) || currentKodeUnit == '00') {
                        output.push(v);
                    }
                });
                dataDropdownPegawaiByUnit = output;
            } else {
                dataDropdownPegawaiByUnit = dataDropdownPegawai;
            }
        }
        /***********************************************************************
         *  START ACTION
         **********************************************************************/
        $("#inputPeriodeTanggalAwal, #inputPeriodeTanggalAkhir, #inputTanggalAwalTambahShift, #inputTanggalAkhirTambahShift, #inputPeriodeTanggalAwalGantiShift, #inputPeriodeTanggalAkhirGantiShift, #inputPeriodeTanggalAwalAbsen, #inputPeriodeTanggalAkhirAbsen, #inputPeriodeTanggalAwalHistoryShift, #inputPeriodeTanggalAkhirHistoryShift, #inputPeriodeTanggalAwalHistoryAbsen, #inputPeriodeTanggalAkhirHistoryAbsen").val(getServerDate());

        $('.date').datetimepicker({
            format: 'dd-MM-yyyy',
            pickTime: false,
            //endDate: new Date(),
            autoclose: true
        });

        $('#inputPeriodeTanggalAwal, #inputPeriodeTanggalAkhir, #inputTanggalAwalTambahShift, #inputTanggalAkhirTambahShift, #inputPeriodeTanggalAwalGantiShift, #inputPeriodeTanggalAkhirGantiShift, #inputPeriodeTanggalAwalAbsen, #inputPeriodeTanggalAkhirAbsen, #inputPeriodeTanggalAwalHistoryShift, #inputPeriodeTanggalAkhirHistoryShift, #inputPeriodeTanggalAwalHistoryAbsen, #inputPeriodeTanggalAkhirHistoryAbsen').inputmask("d-m-y", {"oncomplete": function (event) {
                $input = $(this);
                if (!$input.val().isValidDate()) {
                    bootbox.alert("Tanggal tidak valid.", function () {
                        if ($input.prop('id') == 'inputPeriodeTanggalAwal') {
                            $('#inputPeriodeTanggalAwal').focus();
                        }
                        if ($input.prop('id') == 'inputPeriodeTanggalAkhir') {
                            $('#inputPeriodeTanggalAkhir').focus();
                        }
                        if ($input.prop('id') == 'inputTanggalAwalTambahShift') {
                            $('#inputTanggalAwalTambahShift').focus();
                        }
                        if ($input.prop('id') == 'inputTanggalAkhirTambahShift') {
                            $('#inputTanggalAkhirTambahShift').focus();
                        }
                        if ($input.prop('id') == 'inputTanggalAwalGantiShift') {
                            $('#inputTanggalAwalGantiShift').focus();
                        }
                        if ($input.prop('id') == 'inputTanggalAkhirGantiShift') {
                            $('#inputTanggalAkhirGantiShift').focus();
                        }
                        if ($input.prop('id') == 'inputPeriodeTanggalAwalAbsen') {
                            $('#inputPeriodeTanggalAwalAbsen').focus();
                        }
                        if ($input.prop('id') == 'inputPeriodeTanggalAkhirAbsen') {
                            $('#inputPeriodeTanggalAkhirAbsen').focus();
                        }
                        if ($input.prop('id') == ', inputPeriodeTanggalAwalHistoryShift') {
                            $('#inputPeriodeTanggalAwalHistoryShift').focus();
                        }
                        if ($input.prop('id') == ', inputPeriodeTanggalAkhirHistoryShift') {
                            $('#inputPeriodeTanggalAkhirHistoryShift').focus();
                        }
                        if ($input.prop('id') == ', inputPeriodeTanggalAwalHistoryAbsen') {
                            $('#inputPeriodeTanggalAwalHistoryAbsen').focus();
                        }
                        if ($input.prop('id') == ', inputPeriodeTanggalAkhirHistoryAbsen') {
                            $('#inputPeriodeTanggalAkhirHistoryAbsen').focus();
                        }
                    });
                }
                event.preventDefault();
            }
        });

        $('#dateTanggalAwalTambahShift').on('changeDate', function () {
            var msuKode = $('#satker').val(),
                    tglAwal = $('#inputTanggalAwalTambahShift').val(),
                    tglAkhir = $('#inputTanggalAkhirTambahShift').val()
                    ;
            if (passToDate(tglAwal, tglAkhir)) {
                if ($htInstanceTambahDetailShift != undefined) {
                    $htInstanceTambahDetailShift.loadData([]);
                }

                bootbox.alert('Tanggal awal tidak boleh melebihi tanggal akhir', function (event) {
                    $('#inputTanggalAwalTambahShift').focus();
                });
            } else {
                initRincianShift();
            }
        });

        $('#dateTanggalAkhirTambahShift').on('changeDate', function () {
            var msuKode = $('#satker').val(),
                    tglAwal = $('#inputTanggalAwalTambahShift').val(),
                    tglAkhir = $('#inputTanggalAkhirTambahShift').val()
                    ;
            if (lessToDate(tglAkhir, tglAwal)) {
                if ($htInstanceTambahDetailShift != undefined) {
                    $htInstanceTambahDetailShift.loadData([]);
                }

                bootbox.alert('Tanggal akhir harus lebih besar dari tanggal awal', function (event) {
                    $('#inputTanggalAkhirTambahShift').focus();
                });
            } else {
                initRincianShift();
            }
        });

        //$selectPegawai.html(optionsPegawai(dataDropdownPegawaiByUnit));

        $('#satker').multiselect({
            includeSelectAllOption: false,
            enableFiltering: true,
            enableCaseInsensitiveFiltering: true,
            maxHeight: 200,
            buttonClass: 'btn',
            buttonWidth: '350px',
            buttonText: function (options, select) {

                if (options.length === 0) {
                    return '-- Silakan pilih --';
                } else {
                    var labels = [];
                    options.each(function () {
                        if ($(this).attr('label') !== undefined) {
                            labels.push($(this).attr('label').trim());
                        } else {
                            labels.push($(this).text().trim());
                        }
                    });
                    return labels.join(', ') + '';
                }
            },
            templates: {
                filter: '<li class="multiselect-item filter"><div class="input-group"><span class="input-group-addon"><i class="fa fa-lg fa-search"></i></span><input class="form-control multiselect-search" type="text"></div></li>',
                filterClearBtn: '<span class="input-group-btn"><button class="btn btn-default multiselect-clear-filter" type="button"><i class="fa fa-lg fa-times-circle"></i></button></span>',
            },
            onChange: function (element, checked) {
                if (element) {
                    var currentMsuKode = element.val();
                    if (checked) {
                        var arrChkElm = []
                                , arrChkVal = []
                                ;
                        $('ul.multiselect-container input[type="checkbox"]').each(function (i, val) {
                            var regex = new RegExp('^' + currentMsuKode + '.*'); // LIKE VAR%
                            var $currentVal = $(val)
                                    ;
                            if ($currentVal.val().match(regex)) {
                                arrChkElm.push($currentVal);
                                arrChkVal.push($(val).val());
                            }
                        });
                        $('#satker').multiselect('select', arrChkVal);
                        getPegawaiByUnit();
                    }
                }
            }
        });

        // rincian shift init
        initRincianShift();

        initTableDetailShift();
        initTableGantiShift();
        initTableAbsen();


        // end of action section

        $selectPegawai.change(function () {
            var idPegawai = $selectPegawai.val();

            if (idPegawai != '') {

                gTmpSelectedPegawai = idPegawai;
                var namaPegawai = $('#selectPegawai option:selected').text();
                $('#namaPegawaiGantiShift').val(namaPegawai);
                $('#hiddenIdPegawaiGantiShift').val(idPegawai);
                $('#namaPegawaiAbsen').val(namaPegawai);
                $('#hiddenIdPegawaiAbsen').val(idPegawai);
                $('#selectStatusAbsen').val('');

                initTableDetailShift();
                initTableGantiShift();
                initTableAbsen();
                
                onChangePegawaiGetStatusAbsen();

                // var tglAwal = $("#inputPeriodeTanggalAwal").val();
                // var tglAkhir = $("#inputPeriodeTanggalAkhir").val();
                // $.ajax({
                //     url: "<?php //echo site_url('sdm/trans_status_shift_absensi/loadDataShiftAbsensiByParams'); ?>",
                //     type: "post",
                //     data: {
                //         idPegawai: idPegawai,
                //         tglAwal : tglAwal,
                //         tglAkhir : tglAkhir
                //     },
                //     dataType: 'json',
                //     success: function(response) {
                //         /***********************************************************
                //          *  TAB DETAIL SHIFT PEGAWAI
                //          **********************************************************/
                //         dataDetailShift = response['dataDetailShift'];
                //         $htInstanceDetailShift.loadData(dataDetailShift);
                //
                //         /***********************************************************
                //          *  TAB GANTI SHIFT PEGAWAI
                //          **********************************************************/
                //         dataGantiShift = response['dataGantiShift'];
                //         if($htInstanceGantiShift == undefined) {
                //             initTableGantiShift();
                //         } else {
                //             $htInstanceGantiShift.loadData(dataGantiShift);
                //         }
                //
                //         /***********************************************************
                //          *  TAB ABSENSI PEGAWAI
                //          **********************************************************/
                //         dataAbsen = response['dataAbsen'];
                //
                //         if($htInstanceAbsen == undefined) {
                //             initTableAbsen();
                //         } else {
                //             console.log('init not executed. load data absen');
                //             $htInstanceAbsen.loadData(dataAbsen);
                //         }
                //     },
                //     error: function(jqXHR) {
                //         console.log("status: "+jqXHR.statusText);
                //         bootbox.alert("Load data belum berhasil. Mohon ulangi kembali.");
                //     }
                // });
            }
        });


        function optionsPegawai(optionsData) {
            //options = $.parseJSON('<?php //echo $dataDropdownShift;?>')
            html = '';
            $.each(optionsData, function (i, v) {
                html += '<option value="' + v.pegawaiKode + '" data-is-pegawai-outsource="' + v.isPegawaiOutsource + '">' + v.pegawaiText + '</option>';
            });

            return html;
        }

        function optionsShift(optionsData, params) {
            //options = $.parseJSON('<?php //echo $dataDropdownShift;?>')
            html = '';
            if(typeof params !== 'undefined' && typeof params.emptyFirstOpt !== 'undefined' && params.emptyFirstOpt == true) {
                html += '<option value="">...</option>';
            }

            $.each(optionsData, function (i, v) {
                html += '<option value="' + v.shiftKode + '">' + v.shiftText + '</option>';
            });

            return html;
        }

        let gCurrentKodeShift = null;
        let initTblInfoShiftComplete = false;
        let $tblInfoShift = $('#tblInfoShift').DataTable({
            scrollY: "200px",
            //scrollX: true,
            //scrollCollapse: true,
            paging: false,
            dom: 't',
            ordering: false,
            ajax: {
                url: '<?php echo site_url('sdm/trans_status_shift_absensi/loadInfoShift'); ?>',
                type: 'post',
                data: function (data, settings) {
                    // to prevent to be executed on document ready
                    if (initTblInfoShiftComplete) {
                    var frm = {kodeShift: gCurrentKodeShift}
                        ,result = $.extend({}, frm, data);
                    ;
                    return result;
                    }
                }
            },
            columns: [
                {data: null, title: "No", className: 'dt-center nowrap'},
                {data: "NAMA_HARI", title: "HARI", className: 'dt-center nowrap'},
                {data: "NAMA_TIPE_SHIFT", title: "TIPE SHIFT", className: 'dt-center nowrap'},
                {data: "JAM_MULAI", title: "JAM MULAI", className: 'dt-center nowrap'},
                {data: "JAM_SELESAI", title: "JAM SELESAI", className: 'dt-center nowrap'},
            ],
            rowCallback: function (row, data, index) {
                var no = index + 1;
                $(row).find('td:eq(0)').html(no);
            },
            initComplete: function (settings, json) {
                initTblInfoShiftComplete = true;
            }
        }); // end of DataTable

        let gCurrentKodeGantiShift = null;
        let initTblInfoGantiShiftComplete = false;
        let $tblInfoGantiShift = $('#tblInfoGantiShift').DataTable({
            scrollY: "200px",
            //scrollX: true,
            //scrollCollapse: true,
            paging: false,
            dom: 't',
            ordering: false,
            ajax: {
                url: '<?php echo site_url('sdm/trans_status_shift_absensi/loadInfoShift'); ?>',
                type: 'post',
                data: function (data, settings) {
                    // to prevent to be executed on document ready
                    if (initTblInfoGantiShiftComplete) {
                    var frm = {kodeShift: gCurrentKodeGantiShift}
                        ,result = $.extend({}, frm, data);
                    ;
                    return result;
                    }
                }
            },
            columns: [
                {data: null, title: "No", className: 'dt-center nowrap'},
                {data: "NAMA_HARI", title: "HARI", className: 'dt-center nowrap'},
                {data: "NAMA_TIPE_SHIFT", title: "TIPE SHIFT", className: 'dt-center nowrap'},
                {data: "JAM_MULAI", title: "JAM MULAI", className: 'dt-center nowrap'},
                {data: "JAM_SELESAI", title: "JAM SELESAI", className: 'dt-center nowrap'},
            ],
            rowCallback: function (row, data, index) {
                var no = index + 1;
                $(row).find('td:eq(0)').html(no);
            },
            initComplete: function (settings, json) {
                initTblInfoGantiShiftComplete = true;
            }
        }); // end of DataTable

        $(document).on('change', '#selectSingleShift', function() {
            let $this = $(this);
            let currentSelectedText = $this.find('option:selected').text();

            //set gCurrentKodeShift
            gCurrentKodeShift = $this.val();
            $('#namaShiftTitle').text(currentSelectedText);
            if($this.val()) {
                $tblInfoShift.ajax.reload(function(response) {

                    if(!response.status) {
                        bootbox.alert(response.msg);
                    }
                });
            }
        });

        $(document).on('change', '#selectShiftGantiShiftBaru', function() {
            let $this = $(this);
            let currentSelectedText = $this.find('option:selected').text();

            //set gCurrentKodeGantiShift
            gCurrentKodeGantiShift = $this.val();
            $('#namaGantiShiftTitle').text(currentSelectedText);
            if($this.val()) {
                $tblInfoGantiShift.ajax.reload(function(response) {

                    if(!response.status) {
                        bootbox.alert(response.msg);
                    }
                });
            }
        });

        $(document).on('click', '#submitFilter', function (event) {
            idPegawai = $selectPegawai.val();

            tglAwal = $("#inputPeriodeTanggalAwal").val();
            tglAkhir = $("#inputPeriodeTanggalAkhir").val();

            if (idPegawai != '') {
                $.ajax({
                    url: "<?php echo site_url('sdm/trans_status_shift_absensi/loadDataStatusShift'); ?>",
                    type: "post",
                    data: {
                        idPegawai: idPegawai,
                        tglAwal: tglAwal,
                        tglAkhir: tglAkhir
                    },
                    beforeSend: function () {
                        showLoadingNotification('Sedang memproses data. Mohon tunggu.');
                    },
                    dataType: 'json',
                    success: function (response) {
                        /***********************************************************
                         *  TAB DETAIL SHIFT PEGAWAI
                         **********************************************************/
                        dataDetailShift = response['dataDetailShift'];
                        if (dataDetailShift.length == 0) {
                            bootbox.alert("Tidak ada data untuk ditampilkan.");
                            $('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
                        }
                        $htInstanceDetailShift.destroy();
                        initTableDetailShift();
                        $htInstanceDetailShift.render();
                    },
                    error: function (jqXHR) {
                        console.log("status: " + jqXHR.statusText);
                        bootbox.alert("Load data belum berhasil. Mohon ulangi kembali.");
                    },
                    complete: function () {
                        hideLoadingNotification();
                    }
                });
            }
        });

        $(document).on('click', '#btnMdlTambahShift', function (event) {
            idPegawai = $selectPegawai.val();
            if (idPegawai) {
                $("#mdlTambahShift").modal('show');
                namaPegawai = $("#selectPegawai option:selected").text();

                $("#inputNamaPegawaiTambahShift").val(namaPegawai);
                $('#btnSimpanDetailShift').prop('disabled', false)
            } else {
                bootbox.alert('Belum ada pegawai yang dipilih.', function (event) {
                    $selectPegawai.focus();
                });
            }
        });

        $(document).on('hidden', '#mdlTambahShift', function (event) {
            $selectSingleShift = $("#selectSingleShift");

            $("#inputStatusRincian").prop('checked', false);
            $("#inputStatusRincian").prop('disabled', false);
            $("#contentRincianShift").hide();

            firstOption = $("#selectSingleShift option:first").val();
            $selectSingleShift.prop('disabled', false);
            $selectSingleShift.val(firstOption);

            $("#inputTanggalAwalTambahShift, #inputTanggalAkhirTambahShift").val(getServerDate());
            if ($htInstanceTambahDetailShift != undefined) {
                $htInstanceTambahDetailShift.loadData([]);
            }

            // reset gCurrentKodeShift
            gCurrentKodeShift = null;
            $tblInfoShift.clear().draw();
        });

        $(document).on('shown', '#mdlTambahShift', function(event) {
            initRincianShift();
            $tblInfoShift.columns.adjust();
        });

        $("#inputStatusRincian").on('click', function () {
            isChecked = $(this).is(":checked");

            if (isChecked) {
                $("#contentRincianShift").show();
                $('#selectSingleShift').prop('disabled', true);


                date = new Date(), y = date.getFullYear(), m = date.getMonth();
                first = new Date(y, m, 1);
                last = new Date(y, m + 1, 0);

                $('#inputTanggalAwalTambahShift').val(dateFormat(first));
                $('#inputTanggalAkhirTambahShift').val(dateFormat(last));

                initRincianShift();
            } else {
                $("#contentRincianShift").hide();
                $('#selectSingleShift').prop('disabled', false);

                $('#inputTanggalAwalTambahShift').val(getServerDate());
                $('#inputTanggalAkhirTambahShift').val(getServerDate());
            }
        });

        $(document).on('click', '#btnTambahRowShift', function (event) {
            rows = $htInstanceTambahDetailShift.countRows();

            if (rows > 0) {
                tglAwal = $htInstanceTambahDetailShift.getDataAtRowProp(rows - 1, 'tglAkhir');
                tglAkhir = $('#inputTanggalAkhirTambahShift').val();
                if (lessOrEqualToDate(tglAwal, tglAkhir)) {
                    bootbox.alert('Tanggal akhir tidak boleh melebihi batas periode yang ditentukan');
                    return false;
                }
            } else {
                tglAwal = $('#inputTanggalAwalTambahShift').val();
            }
            $htInstanceTambahDetailShift.alter('insert_row');
            arrPropTglAwal = [rows - 1, 'tglAwal', tglAwal];
            arrPropJumlahHari = [rows - 1, 'jumlahHari', 1];
            arrPropTglAkhir = [rows - 1, 'tglAkhir', nextDayShift(tglAwal, 1)];
            $htInstanceTambahDetailShift.setDataAtRowProp([arrPropTglAwal, arrPropTglAkhir]);
            $htInstanceTambahDetailShift.selectCell(rows - 1, 0);
        });

        $(document).on('click', '#btnSimpanRowShift', function (event) {
            namaPegawai = $("#selectPegawai option:selected").text();
            isChecked = $("#inputStatusRincian").is(":checked");
            tglAwal = $('#inputTanggalAwalTambahShift').val();
            tglAkhir = $('#inputTanggalAkhirTambahShift').val();

            if (isChecked) {
                dataTambahDetailShift = $htInstanceTambahDetailShift.getData();
            } else {
                dataTambahDetailShift = [{
                        tglAwal: $('#inputTanggalAwalTambahShift').val(),
                        tglAkhir: $('#inputTanggalAkhirTambahShift').val(),
                        shiftKode: $('#selectSingleShift').val(),
                        shiftText: $('#selectSingleShift option:selected').text()
                    }];
            }

            $.ajax({
                url: '<?php echo site_url('sdm/trans_status_shift_absensi/saveTambahDetail') ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    tglAwal: tglAwal,
                    tglAkhir: tglAkhir,
                    kodePegawai: $('#selectPegawai').val(),
                    namaPegawai: $('#selectPegawai option:selected').text(),
                    dataTambahDetailShift: dataTambahDetailShift
                },
                beforeSend: function () {
                    showLoadingNotification('Sedang mengecek <i>overlap shift</i>. Mohon tunggu..');
                },
                success: function (response) {
                    if (response['overlapState'] == false) {
                        // jika tidak mengambil cuti
                        if (!response.dataCuti.statusAmbilCuti) {
                            $('#inputPeriodeTanggalAwal').val(tglAwal);
                            $('#inputPeriodeTanggalAkhir').val(tglAkhir);
                            $htInstanceDetailShift.loadData(response['dataDetailShift']);
                            $('#mdlTambahShift').modal('hide');

                        } else {
                            var tanggalAwalCuti = response.dataCuti.tanggalAwalCuti;
                            var tanggalAkhirCuti = response.dataCuti.tanggalAkhirCuti;

                            bootbox.alert('Tanggal ' + tanggalAwalCuti + ' s.d. ' + tanggalAkhirCuti + ' sudah dipesan untuk tansaksi cuti. Shift tidak dapat dimasukkan pada tanggal tersebut.');
                            $('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
                        }
                    } else {
                        bootbox.alert('Terdapat tanggal shift yang beririsan');
                        $('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
                    }
                },
                error: function (jqXHR) {
                    console.log(jqXHR.statusText);
                },
                complete: function (jqXHR) {
                    hideLoadingNotification();
                }
            });
        });

        $(document).on('click', '#btnSimpanUbahRowShift', function (event) {
            // GET DATA FROM UBAH DETAIL SHIFT TABLE
            namaPegawai = $('#inputNamaPegawaiUbahDetailShift').val();
            tempDataUbahDetailShift = $htInstanceUbahDetailShift.getData();
            newRowStart = selectedDetailRow[0];
            dataUbahCounter = 0;

            $.each(tempDataUbahDetailShift, function (i, val) {
                if (dataUbahCounter == 0) {
                    rowIndex = newRowStart;
                } else {
                    $htInstanceDetailShift.alter('insert_row', ++rowIndex);
                }

                arrPropUpdatedRow = [rowIndex, 'updatedRow', true];
                arrPropNewRow = [rowIndex, 'newRow', false];
                arrPropNewRow = [rowIndex, 'deletedRow', false];
                arrPropNamaPegawai = [rowIndex, 'namaPegawai', namaPegawai];
                arrPropShiftKode = [rowIndex, 'shiftKode', val.shiftKode];
                arrPropShiftText = [rowIndex, 'shiftText', val.shiftText];
                arrPropTglAwal = [rowIndex, 'tglAwal', val.tglAwal];
                arrPropTglAkhir = [rowIndex, 'tglAkhir', val.tglAkhir];
                $htInstanceDetailShift.setDataAtRowProp([arrPropUpdatedRow, arrPropNewRow, arrPropNamaPegawai, arrPropShiftKode, arrPropShiftText, arrPropTglAwal, arrPropTglAkhir]);
                dataUbahCounter++;
            });
            $('#btnSimpanDetailShift').prop('disabled', false);
            $('#mdlUbahDetailShift').modal('hide');
        });

        /***********************************************************************
         * SAVE DETAIL SHIFT
         ***********************************************************************/
        $(document).on('click', '#btnSimpanDetailShift', function (event) {
            $.ajax({
                url: '<?php echo site_url('sdm/trans_status_shift_absensi/simpanDetailShift'); ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    tglAwal: $("#inputPeriodeTanggalAwal").val(),
                    tglAkhir: $("#inputPeriodeTanggalAkhir").val(),
                    idPegawai: $selectPegawai.val(),
                    dataDetailShift: $htInstanceDetailShift.getData()
                },
                beforeSend: function () {
                    showLoadingNotification('Sedang memproses. Mohon tunggu.');
                },
                success: function (response) {
                    if (response['statusSimpan'] == '1') {
                        dataDetailShift = response['dataDetailShift'];
                        $htInstanceDetailShift.destroy();
                        initTableDetailShift();

                        $('#btnSimpanDetailShift').prop('disabled', true);
                    }
                    bootbox.alert(response.msg);
                },
                error: function (jqXHR) {
                    bootbox.alert("Proses simpan data belum berhasil. Mohon ulangi kembali.");
                },
                complete: function () {
                    hideLoadingNotification();
                }
            });
        });

        function nextDayShift(paramTanggal, value) {
            var tanggalDay = getTomorrow(paramTanggal, (value - 1));
            var bulanDay = "" + (tanggalDay.getMonth() + 1);
            var tglDay = "" + tanggalDay.getDate();

            if (tglDay.length == 1) {
                var tanggal1 = '0' + tglDay;
            } else {
                var tanggal1 = tglDay;
            }
            if (bulanDay.length == 1) {
                var bulan1 = '0' + bulanDay;
            } else {
                var bulan1 = bulanDay;
            }
            var nextDay = tanggal1 + '-' + bulan1 + '-' + tanggalDay.getFullYear();
            return nextDay;
        }

        function getTomorrow(d, offset) {
            var t = d.split("-"); /* splits dd-mm-year */
            var d = new Date(t[2], parseInt(t[1]) - 1, parseInt(t[0]) + parseInt(offset));
            return d;
        }

        function passToDate(tgl, tglLimit) {
            tglArr = tgl.split("-");
            tglLimitArr = tglLimit.split("-");
            tglInput = tglArr[2] + tglArr[1] + tglArr[0];
            limitDate = tglLimitArr[2] + tglLimitArr[1] + tglLimitArr[0];

            return(tglInput > limitDate);
        }

        function passOrEqualToDate(tgl, tglLimit) {
            tglArr = tgl.split("-");
            tglLimitArr = tglLimit.split("-");
            tglInput = tglArr[2] + tglArr[1] + tglArr[0];
            limitDate = tglLimitArr[2] + tglLimitArr[1] + tglLimitArr[0];

            return(tglInput >= limitDate);
        }

        function lessToDate(tgl, tglLimit) {
            tglArr = tgl.split("-");
            tglLimitArr = tglLimit.split("-");
            tglInput = tglArr[2] + tglArr[1] + tglArr[0];
            limitDate = tglLimitArr[2] + tglLimitArr[1] + tglLimitArr[0];

            return(tglInput < limitDate);
        }

        function lessOrEqualToDate(tgl, tglLimit) {
            tglArr = tgl.split("-");
            tglLimitArr = tglLimit.split("-");
            tglInput = tglArr[2] + tglArr[1] + tglArr[0];
            limitDate = tglLimitArr[2] + tglLimitArr[1] + tglLimitArr[0];

            return(tglInput <= limitDate);
        }


        // HANDS ON TABLE INIT
        function initTableTambahDetailShift() {
            $htContentTambahDetailShift.handsontable({
                data: [],
                height: 400,
                startRows: 1,
                currentRowClassName: 'currentRow',
                scrollH: 'auto',
                scrollV: 'auto',
                stretchH: 'all',
                rowHeaders: true,
                multiSelect: false,
                fillHandle: false,
                removeRowPlugin: true,
                enterMoves: {row: 0, col: 1},
                enterBeginsEditing: false,
                dataSchema: {
                    jumlahHari: null,
                    shiftKode: null,
                    shiftText: null,
                    tglAwal: null,
                    tglAkhir: null,
                    aksi: '',
                    newRow: false,
                    deletedRow: false,
                    updatedRow: false
                },
                colHeaders: [
                    '<b>TGL. AWAL</b>',
                    '<b>JUMLAH HARI</b>',
                    '<b>TGL. AKHIR</b>',
                    '<b>NAMA SHIFT GROUP</b>',
                            //'<b>HAPUS</b>'
                ],
                columns: [
                    {
                        data: 'tglAwal',
                        type: 'date',
                        dateFormat: 'dd-mm-yy',
                        validator: date_validator_regexp,
                        allowInvalid: false,
                        readOnly: true
                    },
                    {
                        data: 'jumlahHari',
                        type: 'text'
                    },
                    {
                        data: 'tglAkhir',
                        type: 'date',
                        dateFormat: 'dd-mm-yy',
                        validator: date_validator_regexp,
                        allowInvalid: false,
                        readOnly: true
                    },
                    {
                        data: 'shiftText',
                        type: 'autocomplete',
                        strict: true,
                        source: dataNamaShift
                    }
                    /*{
                     data: 'aksi'
                     },*/
                ],
                cells: function (row, col, prop) {
                    this.renderer = tabelRenderTambahDetailShift
                },
                beforeKeyDown: function (event) {
                    beforeKeyDownTambahDetailShift(event);
                },
                beforeChange: function (chg, src) {
                    beforeChangeTambahDetailShift(chg, src);
                },
                afterChange: function (chg, src) {
                    afterChangeTambahDetailShift(chg, src);
                },
                onSelection: function (chg, src) {
                    // onSelectDetailShift(chg, src);
                },
                afterSelectionEnd: function (row, col, row2, col2) {
                    onSelectDetailShift(row, col, row2, col2);
                },
                afterLoadData: function (row, col, prop, cellProperties) {
                    //tabelTindakanAffterLoadData(row, col, prop, cellProperties);
                }
            });
            $htInstanceTambahDetailShift = $htContentTambahDetailShift.handsontable('getInstance');
        }

        function tabelRenderTambahDetailShift(instance, td, row, col, prop, value, cellProperties) {
            if (cellProperties.type === 'checkbox') {
                Handsontable.CheckboxCell.renderer.apply(this, arguments);
            } else if (cellProperties.type === 'numeric') {
                Handsontable.NumericCell.renderer.apply(this, arguments);
            } else if (cellProperties.type === 'autocomplete') {
                Handsontable.AutocompleteCell.renderer.apply(this, arguments);
                td.title = 'Ketik untuk menampilkan pilihan...';
            } else if (cellProperties.type === 'date') {
                Handsontable.AutocompleteCell.renderer.apply(this, arguments);
            } else {
                Handsontable.TextCell.renderer.apply(this, arguments);
            }
            ;

            if (prop == 'aksi') {
                var $icon = $('<i></i>');
                $icon.addClass("icon-white icon-trash");
                $(td).empty().append($icon);
                $(td).css('cursor', 'pointer');
                $(td).addClass('btn-danger');
                $(td).css({
                    textAlign: 'center'
                });

                if (cellProperties.readOnly == false) {
                    $(td).on('click', function (event) {
                        var terSelect = $htContentTambahDetailShift.handsontable('getSelected');
                        $htContentTambahDetailShift.handsontable('deselectCell');
                        if (terSelect && cellProperties.readOnly == false) {
                            bootbox.confirm("Yakin akan menghapus?", function (option) {
                                if (option == true) {

                                    $htInstanceTambahDetailShift.alter('remove_row');
                                }
                            });
                        }

                    });
                }
            }
            ;
            //            currentRow = row
            //            isDeleted = instance.getDataAtRowProp(currentRow, 'deletedRow')
            //            if(isDeleted) {
            //                $(td).addClass('deletedRow');
            //            }
        }

        function beforeKeyDownTambahDetailShift(event) {

            let sel = $htInstanceTambahDetailShift.getSelected();
            if (event.keyCode == 13) {
                //event.stopImmediatePropagation();
                let prop = $htInstanceTambahDetailShift.colToProp(sel[1]);
                if (prop == 'jumlahHari') {
                    let colDataTglAwal = $htInstanceTambahDetailShift.getDataAtRowProp(sel[0], 'tglAwal');
                    let colDataJumlahHari = $htInstanceTambahDetailShift.getDataAtRowProp(sel[0], prop);
                    let tglLimit = $('#inputTanggalAkhirTambahShift').val();

                    let tglAkhir = nextDayShift(colDataTglAwal, colDataJumlahHari);
                    let rows = $htInstanceTambahDetailShift.countRows();

                    if (colDataTglAwal != null && colDataJumlahHari != null) {
                        if (lessOrEqualToDate(tglAkhir, tglLimit) && colDataJumlahHari != 0) {
                            $.ajax({
                                url: '<?php echo site_url('sdm/trans_status_shift_absensi/genShiftTable'); ?>',
                                type: 'post',
                                data: {
                                    dataTambahDetailShift: $htInstanceTambahDetailShift.getData(),
                                    currentEditedRowIndex: sel[0],
                                    tglAwal: colDataTglAwal,
                                    jumlahHari: colDataJumlahHari,
                                    rangeTglAkhir: tglLimit
                                },
                                dataType: 'json',
                                success: function (response) {
                                    $htInstanceTambahDetailShift.loadData(response);
                                },
                                error: function (jqXHR) {
                                    console.log(jqXHR.statusText);
                                },
                                complete: function (jqXHR) {
                                    // ok
                                }
                            });
                        } else {
                            $htInstanceTambahDetailShift.setDataAtRowProp(sel[0], 'jumlahHari', '', 'manual');
                            bootbox.alert('Tanggal baru tidak boleh melebihi tanggal akhir shift terkait.', function (event) {
                                $htInstanceTambahDetailShift.selectCell(sel[0], sel[1]);
                            });
                            return false;
                        }
                    }
                }
                event.stopImmediatePropagation();
            }

            if (event.ctrlKey && event.keyCode == 13) {
                sel = $htInstanceTambahDetailShift.getSelected();
                //                $htInstance.alter('insert_row');
                //                $htContent.handsontable({readOnly: false});
                //
                //                $htInstance.selectCell(sel[0]+1,sel[1]-1);
                $('#btnTambahRowShift').click();
                return false;
            }

        }

        function beforeChangeTambahDetailShift(chg, src) {
            if (src === 'edit' || src === 'paste') {
                if (chg) {
                    if (chg[0][1] === 'tglAwal') {
                        //chg[0][0] = baris
                        //chg[0][1] = nama colom
                        //chg[0][2] = value sebelum
                        //chg[0][3] = value sekarang
                        currentValue = chg[0][3];
                        rangeTglAwal = $("#inputTanggalAwalTambahShift").val();
                        rangeTglAkhir = $("#inputTanggalAkhirTambahShift").val();

                        // tanggal harus >= tgl awal dan <= tgl akhir
                        if (passToDate(currentValue, rangeTglAkhir) || lessToDate(currentValue, rangeTglAwal)) {

                            $htInstanceTambahDetailShift.setDataAtRowProp(chg[0][0], 'tglAwal', rangeTglAwal, 'manual');
                            bootbox.alert("Pastikan tanggal berada dalam range yang telah ditentukan");
                        }
                    }
                    ;

                    if (chg[0][1] === 'tglAkhir') {
                        //chg[0][0] = baris
                        //chg[0][1] = nama colom
                        //chg[0][2] = value sebelum
                        //chg[0][3] = value sekarang
                        currentValue = chg[0][3];
                        rangeTglAwal = $("#inputTanggalAwalTambahShift").val();
                        rangeTglAkhir = $("#inputTanggalAkhirTambahShift").val();

                        // tanggal harus >= tgl awal dan <= tgl akhir
                        if (passToDate(currentValue, rangeTglAkhir) || lessToDate(currentValue, rangeTglAwal)) {

                            $htInstanceTambahDetailShift.setDataAtRowProp(chg[0][0], 'tglAkhir', rangeTglAkhir, 'manual');
                            bootbox.alert("Pastikan tanggal berada dalam range yang telah ditentukan");
                        }
                    }
                    ;

                    if (chg[0][1] === 'shiftText') {
                        //chg[0][0] = baris
                        //chg[0][1] = nama colom
                        //chg[0][2] = value sebelum
                        //chg[0][3] = value sekarang
                        optionText = chg[0][3];
                        pilihKode = '';
                        match = false;
                        $.each(dataDropdownShiftByUnit, function () {
                            if (this.shiftText === optionText) {
                                match = true;
                                pilihKode = this.shiftKode;

                                return false;
                            }
                        });
                        if (match === false) {
                            // JIKA TIDAK KETEMU KOSONGKAN TEXT
                            $htInstanceTambahDetailShift.setDataAtRowProp(chg[0][0], 'shiftText', '', 'manual');
                        } else {
                            // JIKA KETEMU SET KODE VALUE
                            $htInstanceTambahDetailShift.setDataAtRowProp(chg[0][0], 'shiftKode', pilihKode);

                            //set gCurrentKodeShift
                            gCurrentKodeShift = pilihKode;
                            $('#namaShiftTitle').text(optionText);

                            $tblInfoShift.ajax.reload(function(response) {

                                if(!response.status) {
                                    bootbox.alert(response.msg);
                                }
                            });
                        }
                    }
                    ;
                }
                ;
            }
            ;
        }

        function afterChangeTambahDetailShift(chg, src) {
            if (src === 'edit') {
                if (chg) {

                    // fix bad value on checkbox delete/backspace
                    $cellmeta = $htInstanceTambahDetailShift.getCellMeta(chg[0][0], $htInstanceTambahDetailShift.propToCol(chg[0][1]));
                    if (typeof $cellmeta.checkedTemplate !== 'undefined') {
                        if (chg[0][3] == '') {
                            $htInstanceTambahDetailShift.setDataAtRowProp(chg[0][0], chg[0][1], $cellmeta.uncheckedTemplate, 'manual');
                        }
                        ;
                    }
                    ;
                }
                ;
            }
            ;
        }

        function onSelectDetailShift(row, col, row2, col2) {
            var prop = $htInstanceTambahDetailShift.colToProp(col);

            if (prop == 'shiftText') {

                // STRICT: multiSelect must be turned OFF (set to FALSE)            

                //set gCurrentKodeShift
                gCurrentKodeShift = $htInstanceTambahDetailShift.getDataAtRowProp(row, 'shiftKode');

                let currentSelectedText = $htInstanceTambahDetailShift.getDataAtRowProp(row, 'shiftText');
                $('#namaShiftTitle').text(currentSelectedText);
                if(gCurrentKodeShift) {
                    $tblInfoShift.ajax.reload(function(response) {

                        if(!response.status) {
                            bootbox.alert(response.msg);
                        }
                    });
                }
            }
        }

        // HANDS ON TABLE INIT
        function initTableUbahDetailShift() {
            $htContentUbahDetailShift.handsontable({
                data: [],
                height: 400,
                startRows: 1,
                currentRowClassName: 'currentRow',
                scrollH: 'auto',
                scrollV: 'auto',
                stretchH: 'all',
                rowHeaders: true,
                multiSelect: false,
                fillHandle: false,
                removeRowPlugin: true,
                enterMoves: {row: 0, col: 1},
                enterBeginsEditing: false,
                dataSchema: {
                    jumlahHari: null,
                    shiftKode: null,
                    shiftText: null,
                    tglAwal: null,
                    tglAkhir: null,
                    aksi: '',
                    newRow: false,
                    deletedRow: false
                },
                colHeaders: [
                    '<b>TGL. AWAL</b>',
                    '<b>JUMLAH HARI</b>',
                    '<b>TGL. AKHIR</b>',
                    '<b>NAMA SHIFT GROUP</b>',
                            //'<b>HAPUS</b>'
                ],
                columns: [
                    {
                        data: 'tglAwal',
                        type: 'date',
                        dateFormat: 'dd-mm-yy',
                        validator: date_validator_regexp,
                        allowInvalid: false,
                        readOnly: true
                    },
                    {
                        data: 'jumlahHari',
                        type: 'text'
                    },
                    {
                        data: 'tglAkhir',
                        type: 'date',
                        dateFormat: 'dd-mm-yy',
                        validator: date_validator_regexp,
                        allowInvalid: false,
                        readOnly: true
                    },
                    {
                        data: 'shiftText',
                        type: 'autocomplete',
                        strict: true,
                        source: dataNamaShift
                    },
                            /*{
                             data: 'aksi'
                             },*/
                ],
                cells: function (row, col, prop) {
                    this.renderer = tabelRenderUbahDetailShift
                },
                beforeKeyDown: function (event) {
                    beforeKeyDownUbahDetailShift(event);
                },
                afterChange: function (chg, src) {
                    afterChangeUbahDetailShift(chg, src);
                },
                onSelection: function (chg, src) {
                    //                tabelTindakanOnSelec(chg, src);
                },
                afterLoadData: function (row, col, prop, cellProperties) {
                    //tabelTindakanAffterLoadData(row, col, prop, cellProperties);
                }
            });
            $htInstanceUbahDetailShift = $htContentUbahDetailShift.handsontable('getInstance');
        }

        function tabelRenderUbahDetailShift(instance, td, row, col, prop, value, cellProperties) {
            if (cellProperties.type === 'checkbox') {
                Handsontable.CheckboxCell.renderer.apply(this, arguments);
            } else if (cellProperties.type === 'numeric') {
                Handsontable.NumericCell.renderer.apply(this, arguments);
            } else if (cellProperties.type === 'autocomplete') {
                Handsontable.AutocompleteCell.renderer.apply(this, arguments);
                td.title = 'Ketik untuk menampilkan pilihan...';
            } else if (cellProperties.type === 'date') {
                Handsontable.AutocompleteCell.renderer.apply(this, arguments);
            } else {
                Handsontable.TextCell.renderer.apply(this, arguments);
            }
            ;

            if (prop == 'aksi') {
                var $icon = $('<i></i>');
                $icon.addClass("icon-white icon-trash");
                $(td).empty().append($icon);
                $(td).css('cursor', 'pointer');
                $(td).addClass('btn-danger');
                $(td).css({
                    textAlign: 'center'
                });

                if (cellProperties.readOnly == false) {
                    $(td).on('click', function (event) {
                        var terSelect = $htContentUbahDetailShift.handsontable('getSelected');
                        $htContentUbahDetailShift.handsontable('deselectCell');
                        if (terSelect && cellProperties.readOnly == false) {
                            bootbox.confirm("Yakin akan menghapus?", function (option) {
                                if (option == true) {

                                    $htInstanceUbahDetailShift.alter('remove_row');
                                }
                            });
                        }

                    });
                }
            }
            ;
            //            currentRow = row
            //            isDeleted = instance.getDataAtRowProp(currentRow, 'deletedRow')
            //            if(isDeleted) {
            //                $(td).addClass('deletedRow');
            //            }
        }

        function beforeKeyDownUbahDetailShift(event) {

            sel = $htInstanceUbahDetailShift.getSelected();
            if (event.keyCode == 13) {
                //event.stopImmediatePropagation();
                prop = $htInstanceUbahDetailShift.colToProp(sel[1]);
                if (prop == 'jumlahHari') {
                    colDataTglAwal = $htInstanceUbahDetailShift.getDataAtRowProp(sel[0], 'tglAwal');
                    colDataJumlahHari = $htInstanceUbahDetailShift.getDataAtRowProp(sel[0], prop);
                    tglLimit = $('#inputTanggalAkhirUbahDetailShift').val();

                    tglAkhir = nextDayShift(colDataTglAwal, colDataJumlahHari);
                    rows = $htInstanceUbahDetailShift.countRows();

                    if (colDataTglAwal != null && colDataJumlahHari != null) {
                        if (lessOrEqualToDate(tglAkhir, tglLimit)) {
                            $.ajax({
                                url: '<?php echo site_url('sdm/trans_status_shift_absensi/genShiftTable'); ?>',
                                type: 'post',
                                data: {
                                    dataTambahDetailShift: $htInstanceUbahDetailShift.getData(),
                                    currentEditedRowIndex: sel[0],
                                    tglAwal: colDataTglAwal,
                                    jumlahHari: colDataJumlahHari,
                                    rangeTglAkhir: tglLimit
                                },
                                dataType: 'json',
                                success: function (response) {
                                    $htInstanceUbahDetailShift.loadData(response);
                                },
                                error: function (jqXHR) {
                                    console.log(jqXHR.statusText);
                                },
                                complete: function (jqXHR) {
                                    // ok
                                }
                            });
                        } else {
                            $htInstanceUbahDetailShift.setDataAtRowProp(sel[0], 'jumlahHari', '', 'manual');
                            bootbox.alert('Tanggal baru tidak boleh melebihi tanggal akhir shift terkait.', function (event) {
                                $htInstanceUbahDetailShift.selectCell(sel[0], sel[1] - 1);
                            });
                            return false;
                        }
                    }
                }
                event.stopImmediatePropagation();
            }

        }

        function afterChangeUbahDetailShift(chg, src) {
            if (src === 'edit') {
                if (chg) {
                    if (chg[0][1] === 'tglAwal') {
                        //chg[0][0] = baris
                        //chg[0][1] = nama colom
                        //chg[0][2] = value sebelum
                        //chg[0][3] = value sekarang
                        currentValue = chg[0][3];
                        rangeTglAwal = $("#inputTanggalAwalUbahDetailShift").val();
                        rangeTglAkhir = $("#inputTanggalAkhirUbahDetailShift").val();

                        // tanggal harus >= tgl awal dan <= tgl akhir
                        if (passToDate(currentValue, rangeTglAkhir) || lessToDate(currentValue, rangeTglAwal)) {

                            $htInstanceUbahDetailShift.setDataAtRowProp(chg[0][0], 'tglAwal', rangeTglAwal, 'manual');
                            bootbox.alert("Pastikan tanggal berada dalam range yang telah ditentukan");
                        }
                    }
                    ;

                    if (chg[0][1] === 'tglAkhir') {
                        //chg[0][0] = baris
                        //chg[0][1] = nama colom
                        //chg[0][2] = value sebelum
                        //chg[0][3] = value sekarang
                        currentValue = chg[0][3];
                        rangeTglAwal = $("#inputTanggalAwalUbahDetailShift").val();
                        rangeTglAkhir = $("#inputTanggalAkhirUbahDetailShift").val();

                        // tanggal harus >= tgl awal dan <= tgl akhir
                        if (passToDate(currentValue, rangeTglAkhir) || lessToDate(currentValue, rangeTglAwal)) {

                            $htInstanceUbahDetailShift.setDataAtRowProp(chg[0][0], 'tglAkhir', rangeTglAkhir, 'manual');
                            bootbox.alert("Pastikan tanggal berada dalam range yang telah ditentukan");
                        }
                    }
                    ;

                    if (chg[0][1] === 'shiftText') {
                        //chg[0][0] = baris
                        //chg[0][1] = nama colom
                        //chg[0][2] = value sebelum
                        //chg[0][3] = value sekarang
                        optionText = chg[0][3];
                        pilihKode = '';
                        match = false;
                        $.each(dataDropdownShiftByUnit, function () {
                            if (this.shiftText === optionText) {
                                match = true;
                                pilihKode = this.shiftKode;
                            }
                        });
                        if (match === false) {
                            // JIKA TIDAK KETEMU KOSONGKAN TEXT
                            $htInstanceUbahDetailShift.setDataAtRowProp(chg[0][0], 'shiftText', '', 'manual');
                        } else {
                            // JIKA KETEMU SET KODE VALUE
                            $htInstanceUbahDetailShift.setDataAtRowProp(chg[0][0], 'shiftKode', pilihKode);
                        }
                    }
                    ;

                    // fix bad value on checkbox delete/backspace
                    $cellmeta = $htInstanceUbahDetailShift.getCellMeta(chg[0][0], $htInstanceUbahDetailShift.propToCol(chg[0][1]));
                    if (typeof $cellmeta.checkedTemplate !== 'undefined') {
                        if (chg[0][3] == '') {
                            $htInstanceUbahDetailShift.setDataAtRowProp(chg[0][0], chg[0][1], $cellmeta.uncheckedTemplate, 'manual');
                        }
                        ;
                    }
                    ;
                }
                ;
            }
            ;
        }

        function initTableDetailShift() {
            $htContentDetailShift.handsontable({
                data: dataDetailShift,
                height: 300,
                startRows: 1,
                currentRowClassName: 'currentRow',
                scrollH: 'auto',
                scrollV: 'auto',
                stretchH: 'all',
                rowHeaders: true,
                multiSelect: false,
                fillHandle: false,
                removeRowPlugin: true,
                enterMoves: {row: 0, col: 1},
                enterBeginsEditing: false,
                dataSchema: {
                    idTrans: null,
                    kodePegawai: null,
                    namaPegawai: null,
                    shiftKode: null,
                    shiftText: null,
                    tglAwal: null,
                    tglAkhir: null,
                    aksi: '',
                    newRow: false,
                    deletedRow: false,
                    allowDelete: false
                },
                colHeaders: [
                    '<b>NAMA PEGAWAI</b>',
                    '<b>NAMA SHIFT GROUP</b>',
                    '<b>TGL. AWAL</b>',
                    '<b>TGL. AKHIR</b>',
                    '<b>HAPUS</b>'
                ],
                columns: [
                    {
                        data: 'namaPegawai',
                        type: 'text'
                    },
                    {
                        data: 'shiftText',
                        type: 'text'
                    },
                    {
                        data: 'tglAwal',
                        type: 'text'
                    },
                    {
                        data: 'tglAkhir',
                        type: 'text'
                    },
                    {
                        data: 'aksi',
                        type: 'text'
                    }
                ],
                cells: function (row, col, prop) {
                    this.renderer = tabelRenderDetailShift
                },
                beforeKeyDown: function (event) {
                    //beforeKeyDown(event);
                },
                afterChange: function (chg, src) {
                    afterChangeDetailShift(chg, src);
                },
                onSelection: function (chg, src) {
                    //                tabelTindakanOnSelec(chg, src);
                },
                afterLoadData: function (row, col, prop, cellProperties) {
                    //tabelTindakanAffterLoadData(row, col, prop, cellProperties);
                }
            });
            $htInstanceDetailShift = $htContentDetailShift.handsontable('getInstance');
        }

        function tabelRenderDetailShift(instance, td, row, col, prop, value, cellProperties) {
            if (cellProperties.type === 'checkbox') {
                Handsontable.CheckboxCell.renderer.apply(this, arguments);
            } else if (cellProperties.type === 'numeric') {
                Handsontable.NumericCell.renderer.apply(this, arguments);
            } else if (cellProperties.type === 'autocomplete') {
                Handsontable.AutocompleteCell.renderer.apply(this, arguments);
                td.title = 'Ketik untuk menampilkan pilihan...';
            } else {
                Handsontable.TextCell.renderer.apply(this, arguments);
            }
            ;

            if (prop != 'aksi') {
                cellProperties.readOnly = true;


                $(td).on('dblclick', function (event) {
                    selectedDetailRow = $htContentDetailShift.handsontable('getSelected');

                    $('#mdlUbahDetailShift').modal('show');
                    $('#mdlUbahDetailShift').on('shown', function () {

                        if ($htInstanceUbahDetailShift == undefined) {
                            initTableUbahDetailShift();
                        } else {
                            $htInstanceUbahDetailShift.loadData([]);
                        }
                        $htInstanceUbahDetailShift.alter('insert_row');
                        rows = $htInstanceUbahDetailShift.countRows();

                        // GET DATA FROM DETAIL SHIFT
                        namaPegawai = $htInstanceDetailShift.getDataAtRowProp(selectedDetailRow[0], 'namaPegawai');
                        shiftKode = $htInstanceDetailShift.getDataAtRowProp(selectedDetailRow[0], 'shiftKode');
                        shiftText = $htInstanceDetailShift.getDataAtRowProp(selectedDetailRow[0], 'shiftText');
                        tglAwal = $htInstanceDetailShift.getDataAtRowProp(selectedDetailRow[0], 'tglAwal');
                        tglAkhir = $htInstanceDetailShift.getDataAtRowProp(selectedDetailRow[0], 'tglAkhir');

                        jumlahHari = dateDiff(tglAwal, tglAkhir);


                        arrPropNewRow = [rows - 1, 'newRow', false];
                        arrPropDeletedRow = [rows - 1, 'deletedRow', false];
                        arrPropJumlahHari = [rows - 1, 'jumlahHari', parseInt(jumlahHari + 1)];
                        arrPropShiftKode = [rows - 1, 'shiftKode', shiftKode];
                        arrPropShiftText = [rows - 1, 'shiftText', shiftText];
                        arrPropTglAwal = [rows - 1, 'tglAwal', tglAwal];
                        arrPropTglAkhir = [rows - 1, 'tglAkhir', tglAkhir];


                        $htInstanceUbahDetailShift.setDataAtRowProp([arrPropNewRow, arrPropDeletedRow, arrPropShiftKode, arrPropShiftText, arrPropTglAwal, arrPropTglAkhir, arrPropJumlahHari]);
                        $('#inputNamaPegawaiUbahDetailShift').val(namaPegawai);
                        $('#inputTanggalAwalUbahDetailShift').val(tglAwal);
                        $('#inputTanggalAkhirUbahDetailShift').val(tglAkhir);
                    });
                    event.stopImmediatePropagation();
                });
            }

            var allowDelete = $htInstanceDetailShift.getDataAtRowProp(row, 'allowDelete');

            if (prop == 'aksi') {
                var $icon = $('<i></i>');
                $icon.addClass("icon-white icon-trash");
                $(td).empty().append($icon);
                $(td).css({
                    textAlign: 'center'
                });


                if (allowDelete) {
                    $(td).css('cursor', 'pointer');
                    $(td).addClass('btn-danger');

                    if (cellProperties.readOnly == false) {

                        $(td).on('click', function (event) {
                            var terSelect = $htContentDetailShift.handsontable('getSelected');
                            $htContentDetailShift.handsontable('deselectCell');
                            if (terSelect && cellProperties.readOnly == false) {
                                bootbox.confirm("Yakin akan menghapus?", function (option) {
                                    if (option == true) {
                                        idTrans = $htInstanceDetailShift.getDataAtRowProp(terSelect[0], 'idTrans');
                                        if (idTrans != '') {
                                            $.ajax({
                                                url: '<?php echo site_url('sdm/trans_status_shift_absensi/removeDetailShiftRow') ?>',
                                                type: 'post',
                                                data: {idTrans: idTrans},
                                                dataType: 'json',
                                                success: function (response) {
                                                    if(response.status) {
                                                        $htInstanceDetailShift.alter('remove_row', terSelect[0]);

                                                    }

                                                    bootbox.alert(response.msg);
                                                },
                                                error: function (jqXHR) {
                                                }

                                            });
                                        }
                                    }
                                });
                            }

                        });
                    }
                }
            }
            ;
            //            currentRow = row
            //            isDeleted = instance.getDataAtRowProp(currentRow, 'deletedRow')
            //            if(isDeleted) {
            //                $(td).addClass('deletedRow');
            //            }
        }

        function afterChangeDetailShift(chg, src) {
            if (src === 'edit') {
                if (chg) {
                    // fix bad value on checkbox delete/backspace
                    $cellmeta = $htInstanceDetailShift.getCellMeta(chg[0][0], $htInstanceDetailShift.propToCol(chg[0][1]));
                    if (typeof $cellmeta.checkedTemplate !== 'undefined') {
                        if (chg[0][3] == '') {
                            $htInstanceDetailShift.setDataAtRowProp(chg[0][0], chg[0][1], $cellmeta.uncheckedTemplate, 'manual');
                        }
                        ;
                    }
                    ;
                }
                ;
            }
            ;
        }

        /***********************************************************************
         * TAB GANTI SHIFT
         **********************************************************************/

        function initTableGantiShift() {
            $htContentGantiShift.handsontable({
                readOnly: true,
                data: dataGantiShift,
                height: 300,
                startRows: 1,
                currentRowClassName: 'currentRow',
                scrollH: 'auto',
                scrollV: 'auto',
                stretchH: 'all',
                rowHeaders: true,
                multiSelect: false,
                fillHandle: false,
                removeRowPlugin: true,
                enterMoves: {row: 0, col: 1},
                enterBeginsEditing: false,
                width: function () {
                    return $htContentGantiShift.width();
                },
                dataSchema: {
                    idTrans: null,
                    tglAwal: null,
                    tglAkhir: null,
                    shiftTextLama: null,
                    shiftKodeBaru: null,
                    shiftTextBaru: null,
                    keterangan: null,
                    userid: null,
                    aksi: '',
                    newRow: false,
                    deletedRow: false
                },
                colHeaders: [
                    '<b>TGL. AWAL</b>',
                    '<b>TGL. AKHIR</b>',
                    '<b>NAMA SHIFTGROUP SEBELUMNYA</b>',
                    '<b>NAMA SHIFTGROUP GANTI</b>',
                    '<b>ALASAN GANTI</b>',
                    '<b>USER ID</b>',
                    '<b>HAPUS</b>',
                ],
                columns: [
                    {
                        data: 'tglAwal',
                        type: 'text'
                    },
                    {
                        data: 'tglAkhir',
                        type: 'text'
                    },
                    {
                        data: 'shiftTextLama',
                        type: 'text'
                    },
                    {
                        data: 'shiftTextBaru',
                        type: 'text'
                    },
                    {
                        data: 'keterangan',
                        type: 'text'
                    },
                    {
                        data: 'userid',
                        type: 'text'
                    },
                    {
                        data: 'aksi',
                        type: 'text'
                    },
                ],
                cells: function (row, col, prop) {
                    this.renderer = tabelRenderGantiShift
                },
                beforeKeyDown: function (event) {
                    //beforeKeyDown(event);
                },
                afterChange: function (chg, src) {
                    //afterChangeGantiShift(chg, src);
                },
                onSelection: function (chg, src) {
                    //                tabelTindakanOnSelec(chg, src);
                },
                afterLoadData: function (row, col, prop, cellProperties) {
                    //tabelTindakanAffterLoadData(row, col, prop, cellProperties);
                }
            });
            $htInstanceGantiShift = $htContentGantiShift.handsontable('getInstance');
        }

        function tabelRenderGantiShift(instance, td, row, col, prop, value, cellProperties) {
            if (cellProperties.type === 'checkbox') {
                Handsontable.CheckboxCell.renderer.apply(this, arguments);
            } else if (cellProperties.type === 'numeric') {
                Handsontable.NumericCell.renderer.apply(this, arguments);
            } else if (cellProperties.type === 'autocomplete') {
                Handsontable.AutocompleteCell.renderer.apply(this, arguments);
                td.title = 'Ketik untuk menampilkan pilihan...';
            } else {
                Handsontable.TextCell.renderer.apply(this, arguments);
            }
            ;

            if (prop == 'aksi') {
                var $icon = $('<i></i>');
                $icon.addClass("icon-white icon-trash");
                $(td).empty().append($icon);
                $(td).css('cursor', 'pointer');
                $(td).addClass('btn-danger');
                $(td).css({
                    textAlign: 'center'
                });

                //                if (cellProperties.readOnly == false) {
                $(td).on('click', function (event) {
                    var terSelect = $htContentGantiShift.handsontable('getSelected');
                    $htContentGantiShift.handsontable('deselectCell');
                    //                        if (terSelect && cellProperties.readOnly == false) {
                    if (terSelect) {
                        bootbox.confirm("Yakin akan menghapus?", function (option) {
                            if (option == true) {
                                idTrans = $htInstanceGantiShift.getDataAtRowProp(terSelect[0], 'idTrans');
                                if (idTrans != '') {
                                    $.ajax({
                                        url: '<?php echo site_url('sdm/trans_status_shift_absensi/removeGantiShiftRow') ?>',
                                        type: 'post',
                                        data: {idTrans: idTrans},
                                        dataType: 'json',
                                        success: function (response) {
                                        },
                                        error: function (jqXHR) {
                                        }

                                    });
                                }
                                $htInstanceGantiShift.alter('remove_row', terSelect[0]);
                            }
                        });
                    }

                });
                //                }
            }
            ;

            if (prop != 'aksi') {
                $(td).on('click', function (event) {
                    selected = $htInstanceGantiShift.getSelected();

                    idTrans = $htInstanceGantiShift.getDataAtRowProp(selected[0], 'idTrans');
                    tglAwal = $htInstanceGantiShift.getDataAtRowProp(selected[0], 'tglAwal');
                    tglAkhir = $htInstanceGantiShift.getDataAtRowProp(selected[0], 'tglAkhir');
                    shiftTextLama = $htInstanceGantiShift.getDataAtRowProp(selected[0], 'shiftTextLama');
                    shiftKodeBaru = $htInstanceGantiShift.getDataAtRowProp(selected[0], 'shiftKodeBaru');
                    keterangan = $htInstanceGantiShift.getDataAtRowProp(selected[0], 'keterangan');

                    $('#hiddenIdTransGantiShift').val(idTrans);
                    $('#inputPeriodeTanggalAwalGantiShift').val(tglAwal);
                    $('#inputPeriodeTanggalAkhirGantiShift').val(tglAkhir);
                    $('#inputShiftGantiShiftLama').val(shiftTextLama);
                    $('#selectShiftGantiShiftBaru').val(shiftKodeBaru);
                    $('#selectShiftGantiShiftBaru').data('tmpSelectedShift', shiftKodeBaru);
                    $('#txtAlasanGantiShift').val(keterangan);

                    $('#btnUbahGantiShift').prop('disabled', false);

                    $('#wrapperGantiShift').show();
                    disableForm('frmGantiShift');
                    event.stopImmediatePropagation();


                });
            }

        }

        $('#absensiTabBtn li').on('click', function (event) {
            if (!$(this).hasClass('disabled')) {
                $('.tab-pane').hide();
                $('#' + $(this).children('a:first').data('id')).show();
            } else {
                return false;
            }
        });

        $(document).on('click', '#btnTambahGantiShift', function (event) {
            enableForm('frmGantiShift');
            clearForm('frmGantiShift', '#namaPegawaiGantiShift, #inputPeriodeTanggalAwalGantiShift, #inputPeriodeTanggalAkhirGantiShift');
            $('#hiddenAksiGantiShift').val('create');
            $('#hiddenIdPegawaiGantiShift').val($selectPegawai.val());
            $('#namaPegawaiGantiShift').val($('#selectPegawai option:selected').text());

            $('#wrapperGantiShift').hide();
            $('#btnUbahGantiShift').prop('disabled', true);
            $('#btnSimpanGantiShift').prop('disabled', false);
            $('#btnBatalGantiShift').prop('disabled', false);
            $('#selectShiftGantiShiftBaru').data('tmpSelectedShift', '');
            $tblInfoGantiShift.clear().draw();

            gCurrentKodeGantiShift = $('#selectShiftGantiShiftBaru').val();
            let currentSelectedText = $('#selectShiftGantiShiftBaru option:selected').text();
            $('#namaGantiShiftTitle').text(currentSelectedText);
            if(gCurrentKodeGantiShift) {
                $tblInfoGantiShift.ajax.reload();
            }            
        });

        $(document).on('click', '#btnUbahGantiShift', function (event) {
            enableForm('frmGantiShift');
            $('#hiddenAksiGantiShift').val('update');

            $('#wrapperGantiShift').hide();
            $('#btnSimpanGantiShift').prop('disabled', false);
            $('#btnBatalGantiShift').prop('disabled', false);
        });

        $(document).on('click', '#btnBatalGantiShift', function (event) {
            disableForm('frmGantiShift');
            clearForm('frmGantiShift', '#namaPegawaiGantiShift');
            $('#hiddenAksiGantiShift').val('create');
            $('#inputPeriodeTanggalAwalGantiShift, #inputPeriodeTanggalAkhirGantiShift').val(getServerDate())

            $('#wrapperGantiShift').show();
            $('#btnUbahGantiShift').prop('disabled', true);
            $('#btnSimpanGantiShift').prop('disabled', true);
            $('#btnBatalGantiShift').prop('disabled', true);
            $('#selectShiftGantiShiftBaru').data('tmpSelectedShift', '');
            $tblInfoGantiShift.clear().draw();
        });

        $('#dateTanggalAwalGantiShift, #dateTanggalAkhirGantiShift').on('changeDate', function (event) {
            var idPegawai = $selectPegawai.val()
                    , tglAwal = $('#inputPeriodeTanggalAwalGantiShift').val()
                    , tglAkhir = $('#inputPeriodeTanggalAkhirGantiShift').val()
                    , msuKode = $('#satker').val()
                    ;

            if (idPegawai != '') {
                ajaxGetAvailableShiftGroup(idPegawai, tglAwal, tglAkhir);
                $.ajax({
                    url: '<?php echo site_url('sdm/trans_status_shift_absensi/loadShiftByPeriod') ?>',
                    type: 'post',
                    dataType: 'json',
                    data: {
                        msuKode: msuKode,
                        tglAwal: tglAwal,
                        tglAkhir: tglAkhir
                    },
                    success: function (response) {


                        $("#selectShiftGantiShiftBaru").empty();
                        $("#selectShiftGantiShiftBaru").html(optionsShift(response.dataDropdownShift, {emptyFirstOpt: true}));

                        var lastSelected = $('#selectShiftGantiShiftBaru').data('tmpSelectedShift');
                        $('#selectShiftGantiShiftBaru').val(lastSelected);
                        // set global var
                        dataDropdownShiftByUnit = response.dataDropdownShift;

                        // reset dataNamaShift
                        dataNamaShift = [];
                        $.each(dataDropdownShiftByUnit, function (i, v) {
                            // GENERATE SHIFT BY UNIT CODE
                            dataNamaShift.push(v.shiftText);
                        });
                    }
                });
            } else {
                bootbox.alert('Belum ada pegawai yang dipilih.', function (event) {
                    $selectPegawai.focus();
                });
            }
        });

        function ajaxGetAvailableShiftGroup(idPegawai, tglAwal, tglAkhir) {
            $.ajax({
                url: '<?php echo site_url('sdm/trans_status_shift_absensi/getAvailableShiftGroup'); ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    idPegawai: idPegawai,
                    tglAwal: tglAwal,
                    tglAkhir: tglAkhir
                },
                success: function (response) {
                    $('#inputShiftGantiShiftLama').val(response['defaultShiftText']);
                },
                error: function (jqXHR) {
                    bootbox.alert('Proses load data shift belum berhasil. Mohon ulangi kembali');
                }
            });
        }

        $(document).on('click', '#submitFilterHistoryShift', function (event) {
            idPegawai = $selectPegawai.val();
            tglAwal = $('#inputPeriodeTanggalAwalHistoryShift').val();
            tglAkhir = $('#inputPeriodeTanggalAkhirHistoryShift').val();
            if (idPegawai != '') {
                ajaxHistoryShift(idPegawai, tglAwal, tglAkhir);
            } else {
                bootbox.alert('Belum ada pegawai yang dipilih.', function (event) {
                    $selectPegawai.focus();
                });
            }
        });

        function ajaxHistoryShift(idPegawai, tglAwal, tglAkhir) {
            $.ajax({
                url: '<?php echo site_url('sdm/trans_status_shift_absensi/getHistoryShift'); ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    idPegawai: idPegawai,
                    tglAwal: tglAwal,
                    tglAkhir: tglAkhir
                },
                beforeSend: function () {
                    showLoadingNotification('Sedang memuat data. Mohon tunggu.');
                },
                success: function (response) {
                    if (response.historyShift.length == 0) {

                        bootbox.alert("Tidak ada data untuk ditampilkan.");
                        $('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
                    }

                    $htInstanceGantiShift.loadData(response.historyShift);
                },
                error: function (jqXHR) {
                    bootbox.alert('Proses load data shift belum berhasil. Mohon ulangi kembali');
                },
                complete: function () {
                    hideLoadingNotification();
                }
            });
        }

        $(document).on('click', '#btnSimpanGantiShift', function (event) {
            if ($('#frmGantiShift').valid()) {
                $.ajax({
                    url: '<?php echo site_url('sdm/trans_status_shift_absensi/simpanGantiShift'); ?>',
                    type: 'post',
                    dataType: 'json',
                    data: $('#frmGantiShift').serialize(),
                    beforeSend: function () {
                        showLoadingNotification('Sedang memproses. Mohon tunggu.');
                    },
                    success: function (response) {
                        if (response.status == '1') {
                            $htInstanceGantiShift.loadData(response['dataGantiShift']);

                            disableForm('frmGantiShift');
                            $('#inputShiftGantiShiftLama').val('');
                            $('#txtAlasanGantiShift').val('');
                            bootbox.alert('Data ganti shift berhasil disimpan.');

                            //$('#wrapperTglGantiShift').hide();
                            $('#wrapperGantiShift').show();
                            $('#btnUbahGantiShift').prop('disabled', true);
                            $('#btnSimpanGantiShift').prop('disabled', true);
                        } else {
                            if (response.overlapState == '1') {
                                bootbox.alert('Terdapat tanggal yang beririsan. Data ganti shift tidak disimpan. ');
                            } else {
                                if (response.dataCuti.statusAmbilCuti) {
                                    var tanggalAwalCuti = response.dataCuti.tanggalAwalCuti;
                                    var tanggalAkhirCuti = response.dataCuti.tanggalAkhirCuti;

                                    bootbox.alert('Tanggal ' + tanggalAwalCuti + ' s.d. ' + tanggalAkhirCuti + ' sudah dipesan untuk tansaksi cuti. Ganti shift tidak dapat dimasukkan pada tanggal tersebut.');
                                    $('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
                                } else {
                                    bootbox.alert('Data ganti shift belum disimpan. Mohon ulangi kembali.');
                                }
                            }
                        }
                    },
                    error: function (jqXHR) {
                        bootbox.alert('Data ganti shift belum disimpan. Mohon ulangi kembali.');
                    },
                    complete: function () {
                        hideLoadingNotification();
                    }
                });
            }
        });

        /***********************************************************************
         * TAB ABSENSI
         **********************************************************************/

        function initTableAbsen() {
            $htContentAbsen.handsontable({
                readOnly: true,
                data: dataAbsen,
                height: 300,
                startRows: 1,
                currentRowClassName: 'currentRow',
                scrollH: 'auto',
                scrollV: 'auto',
                stretchH: 'all',
                rowHeaders: true,
                multiSelect: false,
                fillHandle: false,
                removeRowPlugin: true,
                enterMoves: {row: 0, col: 1},
                enterBeginsEditing: false,
                width: function () {
                    return $htContentAbsen.width();
                },
                dataSchema: {
                    idTrans: null,
                    tglAwal: null,
                    tglAkhir: null,
                    statusAbsensiKode: null,
                    statusAbsensiText: null,
                    statusAbsensiIsCuti: null,
                    keterangan: null,
                    userid: null,
                    aksi: '',
                    newRow: false,
                    deletedRow: false
                },
                colHeaders: [
                    '<b>TGL. AWAL</b>',
                    '<b>TGL. AKHIR</b>',
                    '<b>STATUS ABSENSI</b>',
                    '<b>ALASAN ABSEN</b>',
                    '<b>USER ID</b>',
                    '<b>HAPUS</b>'
                ],
                columns: [
                    {
                        data: 'tglAwal',
                        type: 'text'
                    },
                    {
                        data: 'tglAkhir',
                        type: 'text'
                    },
                    {
                        data: 'statusAbsensiText',
                        type: 'text'
                    },
                    {
                        data: 'keterangan',
                        type: 'text'
                    },
                    {
                        data: 'userid',
                        type: 'text'
                    },
                    {
                        data: 'aksi',
                        type: 'text'
                    }
                ],
                cells: function (row, col, prop) {
                    this.renderer = tabelRenderAbsen
                },
                beforeKeyDown: function (event) {
                    //beforeKeyDown(event);
                },
                afterChange: function (chg, src) {
                    //afterChangeAbsen(chg, src);
                },
                onSelection: function (chg, src) {
                    //                tabelTindakanOnSelec(chg, src);
                },
                afterLoadData: function (row, col, prop, cellProperties) {
                    //tabelTindakanAffterLoadData(row, col, prop, cellProperties);
                }
            });
            $htInstanceAbsen = $htContentAbsen.handsontable('getInstance');
        }

        function tabelRenderAbsen(instance, td, row, col, prop, value, cellProperties) {
            if (cellProperties.type === 'checkbox') {
                Handsontable.CheckboxCell.renderer.apply(this, arguments);
            } else if (cellProperties.type === 'numeric') {
                Handsontable.NumericCell.renderer.apply(this, arguments);
            } else if (cellProperties.type === 'autocomplete') {
                Handsontable.AutocompleteCell.renderer.apply(this, arguments);
                td.title = 'Ketik untuk menampilkan pilihan...';
            } else {
                Handsontable.TextCell.renderer.apply(this, arguments);
            }
            ;

            if (prop == 'aksi') {
                var $icon = $('<i></i>');
                $icon.addClass("icon-white icon-trash");
                $(td).empty().append($icon);
                $(td).css({
                    textAlign: 'center'
                });
                var selectedRow = $htInstanceAbsen.getDataAtRow(row);

                if ((selectedRow.statusAbsensiIsCuti != '1' || selectedRow.isPegawaiOutsource == '1' || alwaysEnableRsaCuti == true) && selectedRow.isAbsenSuratTugas != '1') {
                    $(td).css('cursor', 'pointer');
                    $(td).addClass('btn-danger');
                    //                if (cellProperties.readOnly == false) {
                    $(td).on('click', function (event) {
                        var terSelect = $htContentAbsen.handsontable('getSelected');
                        $htContentAbsen.handsontable('deselectCell');
                        //                        if (terSelect && cellProperties.readOnly == false) {
                        if (terSelect) {
                            bootbox.confirm("Yakin akan menghapus?", function (option) {
                                if (option == true) {
                                    idTrans = $htInstanceAbsen.getDataAtRowProp(terSelect[0], 'idTrans');
                                    if (idTrans != '') {
                                        $.ajax({
                                            url: '<?php echo site_url('sdm/trans_status_shift_absensi/removeAbsenRow') ?>',
                                            type: 'post',
                                            data: {idTrans: idTrans},
                                            dataType: 'json',
                                            success: function (response) {
                                            },
                                            error: function (jqXHR) {
                                            }

                                        });
                                    }
                                    $htInstanceAbsen.alter('remove_row', terSelect[0]);
                                }
                            });
                        }

                    });
                    //                }
                }
            }
            ;

            if (prop != 'aksi') {
                $(td).on('click', function (event) {
                    disableForm('frmAbsen');
                    selected = $htInstanceAbsen.getSelected();

                    idTrans = $htInstanceAbsen.getDataAtRowProp(selected[0], 'idTrans');
                    tglAwal = $htInstanceAbsen.getDataAtRowProp(selected[0], 'tglAwal');
                    tglAkhir = $htInstanceAbsen.getDataAtRowProp(selected[0], 'tglAkhir');
                    statusAbsensiKode = $htInstanceAbsen.getDataAtRowProp(selected[0], 'statusAbsensiKode');
                    statusAbsensiIsCuti = $htInstanceAbsen.getDataAtRowProp(selected[0], 'statusAbsensiIsCuti');
                    keterangan = $htInstanceAbsen.getDataAtRowProp(selected[0], 'keterangan');

                    $('#hiddenIdTransAbsen').val(idTrans);
                    $('#inputPeriodeTanggalAwalAbsen').val(tglAwal);
                    $('#inputPeriodeTanggalAkhirAbsen').val(tglAkhir);
                    $('#selectStatusAbsen').val(statusAbsensiKode);
                    $('#txtAlasanAbsen').val(keterangan);

                    if (statusAbsensiIsCuti == '1') {
                        if(!alwaysEnableRsaCuti) {
                            $('#btnUbahAbsen').prop('disabled', true);
                        }
                    } else {
                        $('#btnUbahAbsen').prop('disabled', false);
                    }
                    $('#wrapperAbsensi').show();
                    event.stopImmediatePropagation();
                });
            }
        }

        $(document).on('click', '#btnTambahAbsen', function (event) {
            idPegawai = $selectPegawai.val();

            if (idPegawai != '') {
                clearForm('frmAbsen', '#inputPeriodeTanggalAwalAbsen, #inputPeriodeTanggalAwalAbsen');
                enableForm('frmAbsen');
                $('#hiddenAksiAbsen').val('create');
                $('#hiddenIdPegawaiAbsen').val($selectPegawai.val());
                $('#namaPegawaiAbsen').val($('#selectPegawai option:selected').text());
                $('#inputPeriodeTanggalAwalAbsen, #inputPeriodeTanggalAkhirAbsen').val(getServerDate());

                $('#wrapperAbsensi').hide();
                $('#btnUbahAbsen').prop('disabled', true);
                $('#btnSimpanAbsen').prop('disabled', false);
                $('#btnBatalAbsen').prop('disabled', false);
            } else {
                bootbox.alert('Belum ada pegawai yang dipilih.', function (event) {
                    $selectPegawai.focus();
                });
            }
        });

        $(document).on('click', '#btnUbahAbsen', function (event) {
            idPegawai = $selectPegawai.val();

            if (idPegawai != '') {
                enableForm('frmAbsen');
                $('#hiddenAksiAbsen').val('update');

                $('#wrapperAbsensi').hide();
                $('#btnSimpanAbsen').prop('disabled', false);
                $('#btnBatalAbsen').prop('disabled', false);
            } else {
                bootbox.alert('Belum ada pegawai yang dipilih.', function (event) {
                    $selectPegawai.focus();
                });
            }
        });

        $(document).on('click', '#btnBatalAbsen', function (event) {
            clearForm('frmAbsen', '#namaPegawaiAbsen');
            disableForm('frmAbsen');

            $('#hiddenAksiAbsen').val('create');
            $('#inputPeriodeTanggalAwalAbsen, #inputPeriodeTanggalAkhirAbsen').val(getServerDate())
            $('#selectStatusAbsen').val($('#selectStatusAbsen option:first').val());

            $('#wrapperAbsensi').show();
            $('#btnUbahAbsen').prop('disabled', true);
            $('#btnSimpanAbsen').prop('disabled', true);
            $('#btnBatalAbsen').prop('disabled', true);
        });

        $(document).on('click', '#submitFilterHistoryAbsen', function (event) {
            idPegawai = $selectPegawai.val();
            tglAwal = $('#inputPeriodeTanggalAwalHistoryAbsen').val();
            tglAkhir = $('#inputPeriodeTanggalAkhirHistoryAbsen').val();
            if (idPegawai != '') {
                ajaxHistoryAbsen(idPegawai, tglAwal, tglAkhir);
            } else {
                bootbox.alert('Belum ada pegawai yang dipilih.', function (event) {
                    $selectPegawai.focus();
                });
            }
        });

        function ajaxHistoryAbsen(idPegawai, tglAwal, tglAkhir) {
            $.ajax({
                url: '<?php echo site_url('sdm/trans_status_shift_absensi/loadDataAbsen') ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    idPegawai: idPegawai,
                    periodeTanggalAwalAbsen: tglAwal,
                    periodeTanggalAkhirAbsen: tglAkhir
                },
                beforeSend: function () {
                    showLoadingNotification('Sedang memuat data. Mohon tunggu');
                },
                success: function (response) {
                    dataAbsen = response['dataAbsen'];

                    if (dataAbsen.length == 0) {

                        bootbox.alert("Tidak ada data untuk ditampilkan.");
                        $('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
                    }

                    $htInstanceAbsen.loadData(response['dataAbsen']);
                },
                error: function (jqXHR) {
                    bootbox.alert('Data history belum berhasil dimuat. Mohon muat ulangi kembali.');
                },
                complete: function (jqXHR) {
                    hideLoadingNotification();
                }
            });
        }

        $(document).on('click', '#btnSimpanAbsen', function (event) {
            if ($('#frmAbsen').valid()) {
                $.ajax({
                    url: '<?php echo site_url('sdm/trans_status_shift_absensi/simpanDataAbsen'); ?>',
                    type: 'post',
                    dataType: 'json',
                    data: $('#frmAbsen').serialize(),
                    beforeSend: function () {
                        showLoadingNotification('Sedang memproses. Mohon tunggu.');
                    },
                    success: function (response) {
                        if (response.status == '1') {
                            $htInstanceAbsen.loadData(response['dataAbsen']);
                            clearForm('frmAbsen', '#namaPegawaiAbsen');
                            disableForm('frmAbsen');

                            $('#wrapperAbsensi').show();
                            $('#btnUbahAbsen').prop('disabled', true);
                            $('#btnSimpanAbsen').prop('disabled', true);
                        }
                        bootbox.alert(response.msg);
                    },
                    error: function (jqXHR) {
                        bootbox.alert('Data absen belum disimpan. Mohon ulangi kembali.');
                    },
                    complete: function () {
                        hideLoadingNotification();
                    }
                });
            }
        });
        
        function onChangePegawaiGetStatusAbsen() {
            
            // status absen dengan jenis cuti = 1 hanya bisa digunakan oleh pegawai outsource
            if ($selectPegawai.find('option:selected').data('isPegawaiOutsource') == '1') {
                $('#selectStatusAbsen option').each(function (i, elm) {
                    if ($(elm).data('isCuti') == '1') {
                        $(elm).prop('disabled', false).css({display: 'inherit'});
                    }
                });
            } else {
                $('#selectStatusAbsen option').each(function (i, elm) {
                    if ($(elm).data('isCuti') == '1') {
                        if(!alwaysEnableRsaCuti) {
                            $(elm).prop('disabled', true).css({display: 'none'});
                        }
                    }
                });
            }

        }        

        function enableForm(container) {
            $('#' + container).find('input, select, textarea').each(function (i, val) {
                $(this).prop('disabled', false);
            });
        }

        function disableForm(container) {
            $('#' + container).find('input, select, textarea').each(function (i, val) {
                $(this).prop('disabled', true);
            });
        }

        function clearForm(container, notSelector) {
            $('#' + container).find('input:text, select, textarea').not(notSelector).each(function (i, val) {
                $this = $(this);
                if ($this.prop('tagName').toLowerCase() == 'select') {
                    $this.val($(this).find('option').eq(0).val());
                } else if ($this.prop('tagName').toLowerCase() == 'input' || $this.prop('tagName').toLowerCase() == 'textarea') {
                    $this.val('');
                }
            })
        }

        $('.bootbox[aria-hidden="false"]').find('a[data-handler="0"]').on('click', function () {
            var $this = $(this);

            $this.closest('.bootbox div.manual-header').remove();
        });

        $(document).on('change', '#selectBulanPenugasan, #selectTahunPenugasan', function (event) {
            getPegawaiByUnit();
        });

        $('a[data-toggle="tab"]').on('shown', function (e) {
            if($(e.target).prop('id') == 'tabGantiShiftPegawai') {
                $tblInfoGantiShift.columns.adjust();
            }
        })

    }); // end of document ready
</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<?php $this->load->view('sdm/view_general'); ?>