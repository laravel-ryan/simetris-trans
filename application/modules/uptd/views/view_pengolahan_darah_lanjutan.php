<?php echo init_bootstrap_table(2); ?>
<style>
   .wrapper-judul {
		background-color: #585858 !important;
	}
	h4.judul {
		display: inline-block !important;
		margin: 10px !important;
		padding: 0px !important;
		color: #FFFFFF !important;
	}

    .input-append, .input-prepend{
        margin-bottom: 0px;;
    }

    .input-append .add-on, .input-prepend .add-on {
        margin-top: 0;
    }

    .input-prepend .left-col {
        width: 150px;
        margin-bottom: 2px;
        text-align: left;
    }
    .input-prepend .checkbox {
        margin-top: 5px;
        margin-right: 7px;
        margin-left: 5px;
    }
    .input-prepend i.icon-calendar {
        margin-top: -1px;
    }
    .add-on-textarea-body {
        height: 33px;
        resize: none;
    }
    .input-prepend .add-on-textarea {
        height: 33px;
    }
    .after-fluid-area {
        margin-top: -7px;
    }
    .input-prepend .right-col {
        width: 70px;
        margin-bottom: 2px;
        text-align: left;
    }
	div.margin-bottom-reduce7 {
		margin-bottom: -7px;
	}

    .input-medium {
        width: 220px;
    }

    .no-margin {
        margin: 0 !important;
    }

    .pb-10 {
        padding-bottom: 10px;
    }
    .pt-10 {
        padding-top: 10px;
    }

    .fixed-table-container{
        background-color: #FFFFFF !important;
    }
    .modal-medium-width{
        width: 55%;;
    }
    .chb-search {
        margin-right: 8px;
    }

    .btn-form{
        padding: 3px 20px !important;
    }

    #tabelDataLabuDarah>tbody>tr>td{
        cursor: pointer !important;
    }
</style>

<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;"><?php echo $title; ?></span>
</div>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false" data-default-loading-modal="">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading-notif" class="label label-important">Sedang memproses data. Mohon tunggu.</span>
	</div>
</div>

<div class="row-fluid">
    <div class="btn-group">
        <button type="button" id="btnCari" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Cari</button>
        <button type="button" id="btnTambah" class="btn btn-primary"><i class="fa fa-lg fa-plus"></i> Tambah</button>
        <button type="button" id="btnSimpan" class="btn btn-success btn-actions" disabled><i class="fa fa-lg fa-save"></i> Simpan</button>
        <button type="button" id="btnBatal" class="btn btn-danger btn-actions" disabled><i class="fa fa-lg fa-times"></i> Batal Simpan</button>
        <button type="button" id="btnUbah" class="btn btn-warning btn-actions" disabled><i class="fa fa-lg fa-edit"></i> Ubah</button>
        <button type="button" id="btnBatalTransaksi" class="btn btn-actions" disabled><i class="fa fa-lg fa-reply"></i> Batal Transaksi</button>
        <button type="button" id="btnCetak" class="btn btn-inverse btn-actions" disabled><i class="fa fa-lg fa-print"></i> Cetak</button>
    </div>
</div>
<form id="frmPengolahanDarahLanjutan" class="form-inline">
    <div class="well">
        <div class="row-fluid">
            <h4>Data Komponen Darah</h4>
        
                <div class="span4 no-margin">
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputNoBarcode">No. Barcode</label>
                        </span>
                        <input type="text" name="inputNoBarcode" id="inputNoBarcode" class="input-medium">
                    </div>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputNoKantong">No. Kantong</label>
                        </span>
                        <input type="text" name="inputNoKantong" id="inputNoKantong" class="input-medium" disabled>
                    </div>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputGolDarah">Gol Darah & Rhesus</label>
                        </span>
                        <input type="text" name="inputGolDarah" id="inputGolDarah" class="input-medium" disabled>
                    </div>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputJenisKomponen">Jenis Komponen</label>
                        </span>
                        <input type="text" name="inputJenisKomponen" id="inputJenisKomponen" class="input-medium" disabled>
                    </div>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputVolumeDarah">Volume</label>
                        </span>
                        <input type="text" name="inputVolumeDarah" id="inputVolumeDarah" class="input-medium" disabled>
                    </div>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputDurasiAftap">Durasi Aftap</label>
                        </span>
                        <input type="text" name="inputDurasiAftap" id="inputDurasiAftap" class="input-medium" disabled>
                    </div>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputDonasiKe">Donasi Ke</label>
                        </span>
                        <input type="text" name="inputDonasiKe" id="inputDonasiKe" class="input-medium" disabled>
                    </div>
                </div>
                <div class="span4">
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputTanggalJamAftap">Tgl & Jam Aftap</label>
                        </span>
                        <input type="text" name="inputTanggalJamAftap" id="inputTanggalJamAftap" class="input-medium" disabled>
                    </div>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputTanggalJamOlah">Tgl & Jam Olah</label>
                        </span>
                        <input type="text" name="inputTanggalJamOlah" id="inputTanggalJamOlah" class="input-medium" disabled>
                    </div>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputTanggalJamRilis">Tgl & Jam Rilis</label>
                        </span>
                        <input type="text" name="inputTanggalJamRilis" id="inputTanggalJamRilis" class="input-medium" disabled>
                    </div>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputTanggalJamExpired">Tgl & Jam Expired</label>
                        </span>
                        <input type="text" name="inputTanggalJamExpired" id="inputTanggalJamExpired" class="input-medium" disabled>
                    </div>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputTanggalJamOlahLanjutan">Tgl & Jam Olah Lanjutan</label>
                        </span>
                        <input type="text" name="inputTanggalJamOlahLanjutan" id="inputTanggalJamOlahLanjutan" class="input-medium" disabled>
                    </div>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputDurasiRilis">Durasi Rilis</label>
                        </span>
                        <input type="text" name="inputDurasiRilis" id="inputDurasiRilis" class="input-medium" disabled>
                    </div>
                </div>
                <div class="span4">
                    <div class="input-prepend">
                        <h4>Hasil Skrining IMLTD</h4>
                    </div>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputSifilis">Sifilis</label>
                        </span>
                        <input type="text" name="inputSifilis" id="inputSifilis" class="input-medium" disabled>
                    </div>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputHBsAg">HBsAg</label>
                        </span>
                        <input type="text" name="inputHBsAg" id="inputHBsAg" class="input-medium" disabled>
                    </div>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputHCV">HCV</label>
                        </span>
                        <input type="text" name="inputHCV" id="inputHCV" class="input-medium" disabled>
                    </div>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputHIV">HIV</label>
                        </span>
                        <input type="text" name="inputHIV" id="inputHIV" class="input-medium" disabled>
                    </div>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputNAT">NAT</label>
                        </span>
                        <input type="text" name="inputNAT" id="inputNAT" class="input-medium" disabled>
                    </div>            
                </div>
            
            
        </div>
        <div class="row-fluid wrapper-judul">
                <div class="span3"><h4 class="judul">Jenis Pengolahan Darah Lanjutan</h4></div>
                <div class="span3">
                    <div class="row-fluid" style="padding-top: 10px;">
                        <label style="display: inline;">
                            <input type="radio" name="inputIsJenisPengolahanLanjutan" id="inputIsJenisPengolahanLanjutanYa" class="input-disabled input-chb-action" data-target="div-jenis-pengolahan-lanjutan" data-selected="yes"> Ya
                        </label>
                        <label style="display: inline; margin-left: 10px;">
                            <input type="radio" name="inputIsJenisPengolahanLanjutan" id="inputIsJenisPengolahanLanjutanTidak" class="input-disabled input-chb-action" data-target="div-jenis-pengolahan-lanjutan" data-selected="no"> Tidak
                        </label>
                    </div>
                </div>
        </div>
         <div class="row-fluid pt-10 pb-10 div-jenis-pengolahan-lanjutan">
            <div class="span3">
                <div class="row-fluid">
                <div class="span10">sdasdasd</div>
                <div class="span2"><input type="checkbox" name="option_1" value="1" /></div>
                </div>
            </div>
            <div class="span3">bb</div>
            <div class="span3">bb</div>
            <div class="span3">cc</div>
        </div>

        <div class="row-fluid wrapper-judul">
                <div class="span3"><h4 class="judul">Penambahan Additive Solution</h4></div>
                <div class="span3">
                    <div class="row-fluid" style="padding-top: 10px;">
                        <label style="display: inline;">
                            <input type="radio" name="inputIsPenambahanAdditiveSolution" id="inputIsPenambahanAdditiveSolutionYa" class="input-disabled input-chb-action" data-target="div-jenis-additive-solution" data-selected="yes"> Ya
                        </label>
                        <label style="display: inline; margin-left: 10px;">
                            <input type="radio" name="inputIsPenambahanAdditiveSolution" id="inputIsPenambahanAdditiveSolutionTidak" class="input-disabled input-chb-action" data-target="div-jenis-additive-solution" data-selected="no"> Tidak
                        </label>
                    </div>
                </div>
        </div>
        <div class="row-fluid pt-10 pb-10 div-jenis-additive-solution">
            <div class="input-prepend">
                <span class="add-on left-col">
                    <label for="inputKodeJenisAdditiveSolution">Jenis Additive Solution</label>
                </span>
                <select name="inputKodeJenisAdditiveSolution" id="inputKodeJenisAdditiveSolution" class="input-medium input-disabled">
                    <option value="">-- Pilih Jenis Additive --</option>
                </select>
            </div>
        </div>

        <div class="row-fluid wrapper-judul">
                <div class="span3"><h4 class="judul">Penggantian Kantong Darah</h4></div>
                <div class="span3">
                    <div class="row-fluid" style="padding-top: 10px;">
                        <label style="display: inline;">
                            <input type="radio" name="inputIsPenggantianKantongDarah" id="inputIsPenggantianKantongDarahYa" class="input-disabled input-chb-action" data-target="div-penggantian-kantong-darah" data-selected="yes"> Ya
                        </label>
                        <label style="display: inline; margin-left: 10px;">
                            <input type="radio" name="inputIsPenggantianKantongDarah" id="inputIsPenggantianKantongDarahTidak" class="input-disabled input-chb-action" data-target="div-penggantian-kantong-darah" data-selected="no"> Tidak
                        </label>
                    </div>
                </div>
        </div>
        <div class="row-fluid pt-10 pb-10 div-penggantian-kantong-darah">
            <div class="span4">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputKodeMerkKantongBaru">Merk kantong baru</label>
                    </span>
                    <select name="inputKodeMerkKantongBaru" id="inputKodeMerkKantongBaru" class="input-medium input-disabled">
                        <option value="">-- Pilih merk --</option>
                        <?php foreach ($kantong_labu_darah as $kld): ?>
                            <option value="<?php echo $kld->MKLD_KODE; ?>"><?php echo $kld->MKLD_NAMA_BARANG; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputNoLotKantongBaru">No lot kantong baru</label>
                    </span>
                    <select name="inputNoLotKantongBaru" id="inputNoLotKantongBaru" class="input-medium input-disabled">
                        <option value="">-- Pilih merk --</option>
                    </select>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputNoFisikKantongBaru">No fisik kantong baru</label>
                    </span>
                    <input type="text" name="inputNoFisikKantongBaru" id="inputNoFisikKantongBaru" class="input-medium input-disabled" />
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputTglJamExpiredKantongBaru">Tgl Expired kantong baru</label>
                    </span>
                    <input type="text" name="inputTglJamExpiredKantongBaru" id="inputTglJamExpiredKantongBaru" class="input-medium input-disabled" />
                </div>
            </div>
        </div>

        <div class="row-fluid wrapper-judul">
                <div class="span3"><h4 class="judul">Perubahan Jenis Komponen Darah</h4></div>
                <div class="span3">
                    <div class="row-fluid" style="padding-top: 10px;">
                        <label style="display: inline;">
                            <input type="radio" name="inputIsPerubahanJenisKompDarah" id="inputIsPerubahanJenisKompDarahYa" class="input-disabled input-chb-action" data-target="div-perubahan-jenis-komponen-darah" data-selected="yes"> Ya
                        </label>
                        <label style="display: inline; margin-left: 10px;">
                            <input type="radio" name="inputIsPerubahanJenisKompDarah" id="inputIsPerubahanJenisKompDarahTidak" class="input-disabled input-chb-action" data-target="div-perubahan-jenis-komponen-darah" data-selected="no"> Tidak
                        </label>
                    </div>
                </div>
        </div>
        <div class="row-fluid pt-10 pb-10 div-perubahan-jenis-komponen-darah">
            <div class="input-prepend">
                <span class="add-on left-col">
                    <label for="inputKodeJenisKompDarahBaru">Jenis komponen darah baru</label>
                </span>
                <select name="inputKodeJenisKompDarahBaru" id="inputKodeJenisKompDarahBaru" class="input-medium input-disabled">
                    <option value="">-- Pilih Jenis Komponen Darah Baru --</option>
                    <?php foreach ($jenis_darah as $jd): ?>
                        <option value="<?php echo $jd->RJDRH_KODE; ?>"><?php echo $jd->RJDRH_NAMA; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        
        <div class="row-fluid wrapper-judul">
                <div class="span3"><h4 class="judul">Penggabungan Produk Darah</h4></div>
                <div class="span3">
                    <div class="row-fluid" style="padding-top: 10px;">
                        <label style="display: inline;">
                            <input type="radio" name="inputIsPenggabunganProdukDarah" id="inputIsPenggabunganProdukDarahYa" class="input-disabled input-chb-action" data-target="div-penggabungan-produk-darah" data-selected="yes"> Ya
                        </label>
                        <label style="display: inline; margin-left: 10px;">
                            <input type="radio" name="inputIsPenggabunganProdukDarah" id="inputIsPenggabunganProdukDarahTidak" class="input-disabled input-chb-action" data-target="div-penggabungan-produk-darah" data-selected="no"> Tidak
                        </label>
                    </div>
                </div>
        </div>
        <div class="row-fluid pt-10 pb-10 div-penggabungan-produk-darah">
            <div id="toolbarTable">
                <button id="btnCariPenggabunganProdukDarah" type="button" class="btn btn-info" onclick="$('#modalRiwayatPenggabunganProdukDarah').modal('show');"><i class="fa fa-lg fa-search"></i> CARI DATA </button>
            </div>
            <table data-toggle="table" id="tblPenggabunganProdukDarah" data-toolbar="#toolbarTable">
                <thead>
                    <tr>
                        <th data-rowspan="2" data-field="no">No</th>
                        <th data-rowspan="2" data-field="no_barcode">No Barcode</th>
                        <th data-rowspan="2" data-field="no_kantong">No Kantong</th>
                        <th data-rowspan="2" data-field="golongan_darah">Golongan Darah</th>
                        <th data-rowspan="2" data-field="tgl_aftap">Tgl Aftap</th>
                        <th data-rowspan="2" data-field="tgl_expired">Tgl Exp</th>
                        <th data-rowspan="2" data-field="jenis_komponen_darah">Jenis</th>
                        <th data-rowspan="2" data-field="volume">Volume (ml)</th>
                        <th data-colspan="2" data-align="center">Sifilis</th>
                        <th data-colspan="2" data-align="center">HBsAg</th>
                        <th data-colspan="2" data-align="center">HCV</th>
                        <th data-colspan="2" data-align="center">HIV</th>
                        <th data-colspan="2" data-align="center">NAT</th>
                    </tr>
                    <tr>
                        <th data-field="aksi">S/CO</th>
                        <th data-field="aksi">Hasil</th>
                        <th data-field="aksi">S/CO</th>
                        <th data-field="aksi">Hasil</th>
                        <th data-field="aksi">S/CO</th>
                        <th data-field="aksi">Hasil</th>
                        <th data-field="aksi">S/CO</th>
                        <th data-field="aksi">Hasil</th>
                        <th data-field="aksi">S/CO</th>
                        <th data-field="aksi">Hasil</th>
                    </tr>
                </thead>
            </table>
        </div>

    </div>
</form>

<div style="margin-bottom: 100px;">
<div id="modalRiwayatPenggabunganProdukDarah" class="modal hide fade modal-medium-width modal-center" tabindex="-1"  role="dialog" aria-labelledby="modalRiwayatPenggabunganProdukDarah" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlCariDonorLabel">Cari Data Riwayat Penggabungan</h3>
    </div>
    <div class="modal-body">
        <form method="post" id="frmCariRiwayatPenggabungan" class="form-inline" style="margin: 0;">
            <div class="row-fluid">
                <div class="span4">

                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputTglAwalAftap"><input type="checkbox" onchange="chbAct(this,'tgl-aftap')" id="chbTglAftap" name="chbTglAftap" class="chb-search"/>Tgl Aftap</label>
                        </span>
                        <div class="input-append date" data-target="chbTglAftap">
                            <input type="text" name="inputTglAwalAftap" id="inputTglAwalAftap" value="<?php echo date('d-m-Y'); ?>" class="input-medium input-date date-masked tgl-aftap" style="width:65px;">
                            <span class="add-on hidetimereaksi">
                                <i data-date-icon="icon-calendar" class="icon-calendar"></i>
                            </span>
                        </div>
                        <span class="add-on">s/d</span>
                        <div class="input-append date" data-target="chbTglAftap">
                            <input type="text" name="inputTglAkhirAftap" id="inputTglAkhirAftap" value="<?php echo date('d-m-Y'); ?>" class="input-medium input-date date-masked tgl-aftap" style="width:65px;">
                            <span class="add-on hidetimereaksi">
                                <i data-date-icon="icon-calendar" class="icon-calendar"></i>
                            </span>
                        </div>
                    </div>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputTglAwalPenggabungan"><input type="checkbox" onchange="chbAct(this,'tgl-penggabungan')" id="chbTglPenggabungan" name="chbTglPenggabungan" value="1" class="chb-search"/> Tgl Penggabungan</label>
                        </span>
                        <div class="input-append date" data-target="chbTglPenggabungan">
                            <input type="text" name="inputTglAwalPenggabungan" id="inputTglAwalPenggabungan" value="<?php echo date('d-m-Y'); ?>" class="input-medium input-date date-masked tgl-penggabungan" style="width:65px;"> s/d 
                            <span class="add-on hidetimereaksi">
                                <i data-date-icon="icon-calendar" class="icon-calendar"></i>
                            </span>
                        </div>
                        <span class="add-on">s/d</span>
                        <div class="input-append date" data-target="chbTglPenggabungan">
                            <input type="text" name="inputTglAkhirPenggabungan" id="inputTglAkhirPenggabungan" value="<?php echo date('d-m-Y'); ?>" class="input-medium input-date date-masked tgl-penggabungan" style="width:65px;">
                            <span class="add-on hidetimereaksi">
                                <i data-date-icon="icon-calendar" class="icon-calendar"></i>
                            </span>
                        </div>
                    </div>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputNoBarcodePenggabungan"><input type="checkbox" onchange="chbAct(this,'barcode-penggabungan')" id="chbNoBarcode" name="chbNoBarcode" value="1" class="chb-search"/> No. Barcode</label>
                        </span>
                        <input type="text" name="inputNoBarcodePenggabungan" id="inputNoBarcodePenggabungan" class="input-medium barcode-penggabungan">
                    </div>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputNoKantongPenggabungan"><input type="checkbox" onchange="chbAct(this,'kantong-penggabungan')" id="chbNoKantong" name="chbNoKantong" value="1" class="chb-search"/> No. Kantong</label>
                        </span>
                        <input type="text" name="inputNoKantongPenggabungan" id="inputNoKantongPenggabungan" class="input-medium kantong-penggabungan">
                    </div>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputJenisKomponenDarahPenggabungan"><input type="checkbox" onchange="chbAct(this,'jenis-komponen-penggabungan')" id="chbJenisKomp" name="chbJenisKomp" value="1" class="chb-search"/> Jenis Komponen</label>
                        </span>
                        <select name="inputJenisKomponenDarahPenggabungan" id="inputJenisKomponenDarahPenggabungan" class="input-medium jenis-komponen-penggabungan">
                            <option value="">-- Pilih Jenis Darah --</option>
                            <?php foreach ($jenis_darah as $jd): ?>
                                <option value="<?php echo $jd->RJDRH_KODE; ?>"><?php echo $jd->RJDRH_NAMA; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="input-prepend btn-group">
                        <span class="add-on left-col">&nbsp;</span>
                        <button type="button" id="btnCariRiwayatPenggabunganProdukDarah" class="btn btn-success btn-form"><i class="fa fa-search"></i> Cari Data</button>
                        <button type="button" id="btnResetCariRiwayatPenggabunganProdukDarah" class="btn btn-info btn-form"><i class="fa fa-refresh"></i> Reset</button>
                    </div>
                    
                </div>
                
            </div>
        </form>
        <div class="well">
            <div class="row-fluid wrapper-judul">
                <h4 class="judul">Jenis Pengolahan Darah Lanjutan</h4>
            </div>
            <div class="row-fluid">
                <table id="tabelRiwayatPenggabunganProdukDarah" data-toggle="table">
                    <thead>
                        <tr>
                            <th data-field="no">No</th>
                            <th data-field="no_barcode">No Barcode</th>
                            <th data-field="no_kantong">No Kantong</th>
                            <th data-field="jenis_komponen_darah">Jenis Komponen Darah</th>
                            <th data-field="tgl_aftap">Tgl penggabungan</th>
                            <th data-field="golongan_darah">Golongan Darah</th>
                            <th data-field="tgl_expired">Tgl Terima</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>

    </div>
    <div class="modal-footer">
        <button id="btnBatalCariDonor" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
    </div>
</div> <!--END OF MODAL-->

<div id="modalCariLabuDarah" class="modal hide fade modal-medium-width modal-center" tabindex="-1"  role="dialog" aria-labelledby="modalRiwayatPenggabunganProdukDarah" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlCariDonorLabel">Cari Data Labu Darah</h3>
    </div>
    <div class="modal-body">
        <form method="post" id="frmCariLabuDarah" class="form-inline" style="margin: 0;">
            <div class="row-fluid">
                <div class="span4">

                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputSearchTglAwalAftap"><input type="checkbox" onchange="chbAct(this,'search-tgl-aftap')" id="cbCariTglAftap" name="cbCariTglAftap" class="chb-search"/>Tgl Aftap</label>
                        </span>
                        <div class="input-append date" data-target="cbCariTglAftap">
                            <input type="text" name="tglAwalAftap" id="tglAwalAftap" value="<?php echo date('d-m-Y'); ?>" class="input-medium input-date date-masked search-tgl-aftap" style="width:65px;">
                            <span class="add-on hidetimereaksi">
                                <i data-date-icon="icon-calendar" class="icon-calendar"></i>
                            </span>
                        </div>
                        <span class="add-on">s/d</span>
                        <div class="input-append date" data-target="cbCariTglAftap">
                            <input type="text" name="tglAkhirAftap" id="tglAkhirAftap" value="<?php echo date('d-m-Y'); ?>" class="input-medium input-date date-masked search-tgl-aftap" style="width:65px;">
                            <span class="add-on hidetimereaksi">
                                <i data-date-icon="icon-calendar" class="icon-calendar"></i>
                            </span>
                        </div>
                    </div>
                    
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="barcodeKantongDarah"><input type="checkbox" onchange="chbAct(this,'search-nobarcode')" id="cbCariBarcodeKantongDarah" name="cbCariBarcodeKantongDarah" value="1" class="chb-search"/> No. Barcode</label>
                        </span>
                        <input type="text" name="barcodeKantongDarah" id="barcodeKantongDarah" class="input-medium search-nobarcode">
                    </div>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="noKantongDarah"><input type="checkbox" onchange="chbAct(this,'search-nokantong')" id="cbCariNoKantongDarah" name="cbCariNoKantongDarah" value="1" class="chb-search"/> No. Kantong</label>
                        </span>
                        <input type="text" name="noKantongDarah" id="noKantongDarah" class="input-medium search-nokantong">
                    </div>
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="jenisDarahKode"><input type="checkbox" onchange="chbAct(this,'search-jns-darah')" id="chbSearchJenisKomp" name="cbCariJenisDarahKode" value="1" class="chb-search"/> Jenis Komponen</label>
                        </span>
                        <select name="jenisDarahKode" id="jenisDarahKode" class="input-medium search-jns-darah">
                            <option value="">-- Pilih Jenis Darah --</option>
                            <?php foreach ($jenis_darah as $jd): ?>
                                <option value="<?php echo $jd->RJDRH_KODE; ?>"><?php echo $jd->RJDRH_NAMA; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="input-prepend btn-group">
                        <span class="add-on left-col">&nbsp;</span>
                        <button type="button" id="btnCariDataLabuDarah" class="btn btn-success btn-form"><i class="fa fa-search"></i> Cari Data</button>
                        <button type="button" id="btnResetDataLabuDarah" class="btn btn-info btn-form"><i class="fa fa-refresh"></i> Reset</button>
                    </div>
                    
                </div>
                
            </div>
        </form>
        <div class="well">
            <div class="row-fluid wrapper-judul">
                <h4 class="judul">Pencarian Data</h4>
            </div>
            <div class="row-fluid">
                <table id="tabelDataLabuDarah" data-toggle="table" data-height="350">
                    <thead>
                        <tr>
                            <th data-field="no" data-formatter="formatterNo" data-align="center">No</th>
                            <th data-field="barcodeKantongDarah" data-align="center">No Barcode</th>
                            <th data-field="noKantongDarah" data-align="center">No Kantong</th>
                            <th data-field="jenisDarahNama" data-align="left">Jenis Komponen Darah</th>
                            <th data-field="tanggalOlahDarah" data-align="center">Tgl pengolahan</th>
                            <th data-field="golonganDarahNama" data-align="center">Golongan Darah</th>
                            <th data-field="tanggalTerima" data-align="center">Tgl Terima</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>

    </div>
    <div class="modal-footer">
        <button id="btnBatalCariLabu" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
    </div>
</div> <!--END OF MODAL-->

<script>
var inputDisabled = $('.input-disabled');
inputDisabled.each(function() {
    $(this).attr('disabled', 'disabled');
});

$(document).ready(function(){
    $('.date-masked').inputmask('d-m-y');
    $('.date').datetimepicker({
        format: 'dd-MM-yyyy',
        pickTime: false,
        autoclose: true,
    }).on('changeDate', function(ev){
        let idtarget = $(ev.target).data('target');
        let input = $(ev.target).find('input');
        let isCheceked = $('#' + idtarget).is(':checked');
        if ( !isCheceked) {
            $('#' + idtarget).prop('checked', true);
        } 
    });

    $('.input-medium').on("focus", function(e) {
        autoCheckedChb(e) ;
    });

    $('.input-medium').on("change", function(e) {
        autoCheckedChb(e) ;
    });
})

$(document).on("change", "#inputKodeMerkKantongBaru", function() {
    let kodeKantong = $(this).val();
    if (kodeKantong) {
        $.ajax({
            url: "<?php echo site_url('uptd/pengolahan_darah_lanjutan/get_lot_kantong_darah'); ?>",
            type: "POST",
            data: {kodeKantong: kodeKantong},
            dataType: "json",
            success: function(data) {
                let options = '<option value="">-- Pilih No Lot --</option>';
                $.each(data, function(index, item) {
                    options += `<option value="${item.DMKLD_KODE}">${item.DMKLD_NO_LOT}</option>`;
                });
                $('#inputNoLotKantongBaru').html(options);
            }
        });
    } else {
        $('#inputNoLotKantongBaru').html('<option value="">-- Pilih No Lot --</option>');
    }
});

function autoCheckedChb(e) {
    let chb = $(e.target).parent().find('input.chb-search')
    let isChecked = $(chb).is(':checked');
    if( !isChecked) {
        $(chb).prop('checked', true);
    }

}

$(document).on("click", "#btnCari", function() {
    $('#modalCariLabuDarah').modal('show');
});

$(document).on("click","#btnCariDataLabuDarah", function(){
    var frmCariLabuDarah = $('#frmCariLabuDarah').serialize();
    $.ajax({
        url: "<?php echo site_url('uptd/trans_olah_darah/cariDataKantongDarah'); ?>",
        type: "POST",
        data: frmCariLabuDarah,
        dataType: "json",
        beforeSend: function() {
            $('#loading').modal('show');
        },
        success: function(response) {
            $('#loading').modal('hide');
            if ( response.status == true ) {
                $('#tabelDataLabuDarah').bootstrapTable('load', response.data);
            } else {
                bootbox.alert('Data tidak ditemukan.');
            }
        },
        error: function() {
            $('#loading').modal('hide');
            bootbox.alert('Terjadi kesalahan saat mengambil data.');
        }
    });
});

$(document).on("click","#btnResetCariRiwayatPenggabunganProdukDarah", function() {
   resetForm('#frmCariRiwayatPenggabungan');
});
$(document).on("click","#btnResetDataLabuDarah", function() {
   resetForm('#frmCariLabuDarah');
});

$(document).on("click", "#btnCariRiwayatPenggabunganProdukDarah", function() {
    var frmCariRiwayatPenggabungan = $('#frmCariRiwayatPenggabungan').serialize();
    $.ajax({
        url: "<?php echo site_url('uptd/pengolahan_darah_lanjutan/search_riwayat_penggabungan'); ?>",
        type: "POST",
        data: frmCariRiwayatPenggabungan,
        dataType: "json",
        beforeSend: function() {
            $('#loading').modal('show');
        },
        success: function(data) {
            $('#loading').modal('hide');
            if (data.length > 0) {
                $('#tabelRiwayatPenggabunganProdukDarah').bootstrapTable('load', data);
            } else {
                bootbox.alert('Data tidak ditemukan.');
            }
        },
        error: function() {
            $('#loading').modal('hide');
            bootbox.alert('Terjadi kesalahan saat mengambil data.');
        }
    });
});

$(document).on("change",".input-chb-action", function() {
    let chbData = $(this).data();
    let status = chbData.selected;
    let target = chbData.target;
    if (status === 'yes') {
        $('.' + target).find('.input-disabled').each(function() {
            $(this).val('').prop('disabled', false);
        });
    } else {
        $('.' + target).find('.input-disabled').each(function() {
            $(this).val('').prop('disabled', true);
        });
    }
});

$('#tabelDataLabuDarah').on('click-row.bs.table', function (e, row, $element) {
    setEnableForm();
    resetForm('#frmCariLabuDarah');
    setData(row, null)

     $('#modalCariLabuDarah').modal('hide');
});

function chbAct(obj, className) {
    var firstInput = $('.' + className)[0];
    if( $(obj).is(':checked')) {
         $(firstInput).focus();
    } else {
         $(firstInput).blur().val('');;
    }
}

function formatterNo(value, row, index) {
    return index + 1;
}

function resetForm(frmId){
    $(frmId)[0].reset();
}

function setDefaultForm(){
    $('.input-disabled').each(function() {
        $(this).val('').prop('disabled', true);
    });
}

function setEnableForm(){
    $('.input-disabled').each(function() {
        $(this).val('').prop('disabled', false);
    });
}

function setSpecificFormIn(chbObj) {
   let chbData = $(this).data();
    console.log(chbData);
    // $('.' + divId).find('.input-disabled').each(function() {
    //     $(this).val('').prop('disabled', false);
    // });
}

function setData(dataLabuDarah, dataPengolahanDarahLanjutan) {
    $('#inputNoBarcode').val(dataLabuDarah.barcodeKantongDarah);
    $('#inputNoKantong').val(dataLabuDarah.noKantongDarah);
    $('#inputGolDarah').val(dataLabuDarah.golonganDarahNama);
    $('#inputJenisKomponen').val(dataLabuDarah.jenisDarahNama);
    $('#inputVolumeDarah').val(dataLabuDarah.volumeLabuDarah);
    $('#inputDurasiAftap').val(dataLabuDarah.durasiAftap);
    //$('#inputDonasiKe').val(dataLabuDarah.);
    $('#inputTanggalJamAftap').val(dataLabuDarah.tanggalJamAftapDropping);
    $('#inputTanggalJamOlah').val(dataLabuDarah.tanggalJamOlahDarah);
    //$('#inputTanggalJamRilis').val(dataLabuDarah.);
    $('#inputTanggalJamExpired').val(dataLabuDarah.tanggalKadaluarsa);
    //$('#inputTanggalJamOlahLanjutan').val(dataLabuDarah.);
    // $('#inputDurasiRilis').val(dataLabuDarah.);
    // $('#inputSifilis').val(dataLabuDarah.);
    // $('#inputHBsAg').val(dataLabuDarah.);
    // $('#inputHCV').val(dataLabuDarah.);
    // $('#inputHIV').val(dataLabuDarah.);
    // $('#inputNAT').val(dataLabuDarah.);


    // inputIsJenisPengolahanLanjutanYa
    // inputIsJenisPengolahanLanjutanTidak
    // inputIsPenambahanAdditiveSolutionYa
    // inputIsPenambahanAdditiveSolutionTidak
    // inputKodeJenisAdditiveSolution
    // inputIsPenggantianKantongDarahYa
    // inputIsPenggantianKantongDarahTidak
    // inputKodeMerkKantongBaru
    // inputNoLotKantongBaru
    // inputNoFisikKantongBaru
    // inputTglJamExpiredKantongBaru
    // inputIsPerubahanJenisKompDarahYa
    // inputIsPerubahanJenisKompDarahTidak
    // inputKodeJenisKompDarahBaru
    // inputIsPenggabunganProdukDarahYa
    // inputIsPenggabunganProdukDarahTidak
}

</script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/global/global-function.js"></script>