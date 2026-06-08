<!--part css-->
<style>
    /**********************
    * Styles for DataTable
    **********************/
    .ui-widget-header {
        font-weight: normal;
    }

    /*****END OF DATATABLE\'S STYLE***/
    h4{
        color: black;
    }
    .add-on{
        margin-top: 0px !important;
    }
    .td-title{
        width: 10%;
    }
    div.wrapper-judul{
        background-color: #333;
        color:#FFFFFF;
        margin: 0px;
        text-align: justify;
        width: 100%;
    }
    h4.judul{
        display: inline-block;
        margin: 10px;
        padding: 0px;
        color: #FFFFFF;
    }
    .center {
        text-align: center;
    }
    .input-medium{
       width: 80%;
    }
    .text-underline{
        text-decoration: line-through !important;
    }
    .col-full-border{
        border: 1px solid #cccccc;
        text-align: center;
        background-color: whitesmoke;
        font-weight: 700;
    }
    .listHasil th{
        border: 1px solid #ccc;
        text-align: center;
        background: lightblue;
        border-color: white;
    }
    .hasBorder {
        border: 1px solid #ccc;
        text-align: center;
        background: #ddd;
        border-color: white;
    }
    .headerBorder {
        border: 1px solid #ccc;
        text-align: center;
        background: lightblue;
        border-color: white;
    }
    .hasBorder-left {
        border: 1px solid #ccc;
        text-align: left;
        background: #ddd;
        border-color: white;
    }
  
    .donor-info input, .donor-info textarea {        
        width: 90%;
        border-radius: 4px;
    }
    #main-window-container{
        width:80% !important;
        
    }
    .rowReaktif {
    	background-color: tomato !important;
    }
    .full-cell {
        display: block; /* Makes span fill the td */
        width: 100%;
        height: 100%;
        padding: inherit; /* Inherits padding from td */
    }

    .full-cell.bg_lime {
        background-color: lime;
    }

    .full-cell.bg_yellow {
        background-color: yellow;
    }

    .full-cell.bg_tomato {
        background-color: tomato;
    }
    .modal-medium-width{
        width: 850px !important;
        /* must be half of the width */
        margin-left: -425px;
    }
    .input-moderate{
        width: 65%;
    }
       
</style>


<!--part loading-->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span>
    </div>
</div>

<!--part transaksi-->
<div class="row-fluid">
    <span class="blinker right"><?php echo $kodeMapping['title_menu'] ?></span>
</div>
<br>

<div class="row-fluid well" style="margin-top: 15px;margin-bottom: 150px;">
    <div class="row-fluid">
        <div>
         <div class="span9">
              <legend><h4>FILTER PENCARIAN</h4></legend>
            </div>
            <div class="span3">
                <div class="btn-group right" style="margin-top: 6px; ">
                      <button type="button" id="btnShowSetDefaultVal" class="btn btn-info"><i class="icon-white icon-cog"></i>Pengaturan Nilai  <i>Default</i></button>
                     <!-- <button type="button" id="btnDownload" class="btn btn-info"><i class="icon-white icon-download"></i>Download</button> -->
                </div>
            </div>
        </div>
        <form id="formCariData" method="POST">
             <div class=" ui-corner-all ui-helper-clearfix">
            <div class="span4">
                <table>
                    <tr>
                        <td><label >No. Barcode</label></td>
                        <td><input type="text" id="inputNoBarcode" name="inputNoBarcode" class="input-large"/></td>
                    </tr>
                </table>
            </div>
             <div class="span4">
                <table>
                    <tr>
                        <td><label >No.Kantong</label></td>
                        <td><input type="text" id="inputNoKantong" name="inputNoKantong" class="input-large"/></td>
                    </tr>

                </table>
            </div>
             <div class="span4">
                <table>
                    <tr>
                        <td>
                            <div class="btn-group">
                                <button type="button" id="btnRefresh" class="btn btn-success"><i class="icon-white icon-refresh"></i>Refresh</button>
                                <button type="button" id="btnCari" class="btn btn-info"><i class="icon-white icon-search"></i>Cari</button>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
         </div>
        </form>
    </div>
    <div class="row-fluid wrapper-judul" style="margin-top: 15px;margin-bottom: 15px;">
        <h4 class="judul">DATA SELEKSI DONOR DAN AFTAP</h4>
    </div>
    <form id="formView" method="POST">
    <div class="row-fluid">
        <div class=" ui-corner-all ui-helper-clearfix">
            <div class="span4">
                <table>
                    <tr>
                        <td><label >No. Kartu Donor</label></td>
                        <td><input type="text" id="noKartuDonor" name="noKartuDonor" class="input-large show-data" readonly="" /></td>
                    </tr>
                    <tr>
                        <td><label >Nama Pendonor</label></td>
                        <td><input type="text" id="namaPendonor" name="namaPendonor" class="input-large show-data" readonly=""/></td>
                    </tr>
                    <tr>
                        <td><label >Jenis Kelamin</label></td>
                        <td><input type="text" id="jenisKelamin" name="jenisKelamin" class="input-large show-data" readonly=""/></td>
                    </tr>
                    <tr>
                        <td><label >Tgl. Lahir/Umur</label></td>
                        <td><input type="text" id="tglLahir" name="tglLahir" class="input-mini show-data" readonly=""style=" width: 31%;"/>&nbsp;/&nbsp;<input type="text" id="umur" name="umur" class="input-mini show-data" readonly=""style=" width: 31%;" /></td>
                    </tr>
                    <tr>
                        <td><label >Berat/Tinggi Badan</label></td>
                        <td><input type="text" id="bb" name="bb" class="input-mini show-data" readonly=""style=" width: 31%;"/>&nbsp;/&nbsp;<input type="text" id="tb" name="tb" class="input-mini show-data" readonly=""style=" width: 31%;"/></td>
                    </tr>
                    <tr>
                        <td><label >Status Cekal</label></td>
                        <td><input type="text" id="cekal" name="cekal" class="input-large show-data" readonly=""/></td>
                    </tr>

                </table>
            </div>
            <div class="span4">
                <table>
                    <tr>
                        <td><label >Haemoglobin</label></td>
                        <td><input type="text" id="haemoglobin" name="haemoglobin" class="input-large show-data" readonly=""/></td>
                    </tr>
                    <tr>
                        <td><label >Golongan Darah</label></td>
                        <td><input type="text" id="goldar" name="goldar" class="input-large show-data" readonly=""/></td>
                    </tr>
                    <tr>
                        <td><label >Sistole/Diastole</label></td>
                        <td><input type="text" id="sistole" name="sistole" class="input-mini show-data" readonly="" style=" width: 31%;" />&nbsp;/&nbsp;<input type="text" id="diastole" name="diastole" class="input-mini show-data" readonly="" style=" width: 31%;"/></td>
                    </tr>
                   
                    <tr>
                        <td><label >Volume Darah</label></td>
                        <td><input type="text" id="volDarah" name="volDarah" class="input-large show-data" readonly=""/></td>
                    </tr>
                    <tr>
                        <td><label >Jenis Kantong</label></td>
                        <td><input type="text" id="jenisKantong" name="jenisKantong" class="input-large show-data" readonly=""/></td>
                    </tr>
                     <tr>
                        <td><label >No Kantong</label></td>
                        <td><input type="text" id="noKantongDarah" name="noKantongDarah" class="input-large show-data" readonly=""/></td>
                    </tr>
                    <tr>
                        <td><label >Merk Kantong</label></td>
                        <td><input type="text" id="merkKantongDarah" name="merkKantongDarah" class="input-large show-data" readonly="" style=" width: 45%;" /><span id="infoAntiKoagulan" class="add-on label label-info" style="margin-left: 5px;"></span></td>
                    </tr>
                    <tr>
                        <td><label >No. Lot Kantong</label></td>
                        <td><input type="text" id="noLotKantongDarah" name="noLotKantongDarah" class="input-large show-data" readonly=""  style=" width: 45%;"/><span id="infoKadaluarsaLotKantong" class="add-on label label-warning" style="margin-left: 5px;"></span><input type="hidden" id="beratKantongDarahMerah" name="beratKantongDarahMerah" class="input-large show-data" readonly=""  /><input type="hidden" id="beratKantongTrombosit" name="beratKantongTrombosit" class="input-large show-data" readonly="" /><input type="hidden" id="beratKantongPlasma" name="beratKantongPlasma" class="input-large show-data" readonly=""/></td>
                    </tr>
                </table>
            </div>
            <div class="span4">
                <table>
                     <tr>
                        <td><label >Lokasi Donor</label></td>
                        <td><input type="text" id="lokasiDonor" name="lokasiDonor" class="input-large show-data" readonly=""/></td>
                    </tr>
                    <tr>
                        <td><label >Jenis Donor</label></td>
                        <td><input type="text" id="jenisDonor" name="jenisDonor" class="input-large show-data" readonly=""/></td>
                    </tr>
                    <tr>
                        <td><label >Peruntukan</label></td>
                        <td><input type="text" id="peruntukan" name="peruntukan" class="input-large show-data" readonly=""/></td>
                    </tr>
                    <tr>
                        <td><label >No. RM Pasien</label></td>
                        <td><input type="text" id="rmPasien" name="rmPasien" class="input-large show-data" readonly=""/></td>
                    </tr>
                    <tr>
                        <td><label >Nama Pasien</label></td>
                        <td><input type="text" id="namaPasien" name="namaPasien" class="input-large show-data" readonly=""/></td>
                    </tr>
                    <tr>
                        <td><label >Rumah Sakit</label></td>
                        <td><input type="text" id="rumahSakit" name="rumahSakit" class="input-large show-data" readonly=""/></td>
                    </tr>
                </table>
            </div>


        </div>
    </div>
      <div class="row-fluid wrapper-judul" style="margin-top: 15px;margin-bottom: 15px;">
        <h4 class="judul">DATA RIWAYAT PENDONOR</h4>
    </div>
      <div class="row-fluid">
        <div class=" ui-corner-all ui-helper-clearfix  ">
            <div class="span4">
                
                <div class="donor-info">
                    <label>Catatan Pendonor</label>
                    <textarea id="catatanPendonor" rows="3" readonly></textarea>
                </div>
            </div>
            
            <!-- Donor Actions -->
            <div class="span4">
                <div class="donor-info">
                    <button type="button" class="btn btn-info" id="btnCariRiwayatDonor" style="width: 100%;margin-bottom: 10px;">
                        <i class="icon-white icon-time"></i> Info Riwayat Pendonor
                    </button>
                    <button type="button" class="btn btn-info" id="btnCariRiwayatSkrining" style="width: 100%;margin-bottom: 10px;">
                        <i class="icon-white icon-list-alt"></i> Info Riwayat Skrining IMLTD
                    </button>
                    <!-- <button type="button" class="btn btn-info"  style="width: 100%;margin-bottom: 10px;">
                        <i class="icon-white icon-list"></i> Info Riwayat Penangguhan Donor
                    </button> -->
                </div>
            </div>
            
            <!-- Donor Status -->
            <div class="span4">
               
                <div class="donor-info">
                    <label>Kewarganegaraan</label>
                    <input type="text" id="kewarganegraan"  readonly>
                </div>
                <div class="donor-info">
                    <label>Donasi Ke</label>
                    <input type="text" id="donasiKe"  readonly>
                </div>
               
            </div>


        </div>
    </div>
     <div class="row-fluid wrapper-judul" style="margin-top: 15px;margin-bottom: 15px;">
        <h4 class="judul">DATA UJI SARING IMLTD</h4>
    </div>
    <div class="row-fluid">
        <div class="ui-corner-all ui-helper-clearfix">
            <div class="span4">
                <table  class="listHasil" style="width: 100%;">
                    <tr>
                        <td><label></label></td>
                        <td  class="headerBorder" style=" width:50px;"><label >Hasil CHLIA</label></td>
                        <td  class="headerBorder" style=" width:100px;"><label >Kesimpulan</label></td>
                    </tr>
                     <tr>
                        <td class="hasBorder-left" style=" width:30px;"><label >SIFILIS</label></td>
                        <td><input type="text" id="hasil_sifilis" name="hasil_sifilis" class="input-medium show-data custom-color" readonly=""/></td>
                        <td><input type="text" id="kes_sifilis" name="kes_sifilis" class="input-medium show-data custom-color" readonly=""/></td>
                    </tr>
                    <tr>
                        <td class="hasBorder-left" style=" width:30px;"><label >HBsAg</label></td>
                        <td><input type="text" id="hasil_hbsag" name="hasil_hbsag" class="input-medium show-data custom-color" readonly=""/></td>
                        <td><input type="text" id="kes_hbsag" name="kes_hbsag" class="input-medium show-data custom-color" readonly=""/></td>
                    </tr>
                    <tr>
                        <td class="hasBorder-left" style=" width:30px;"><label >HCV</label></td>
                        <td><input type="text" id="hasil_hcv" name="hasil_hcv" class="input-medium show-data custom-color" readonly=""/></td>
                        <td><input type="text" id="kes_hcv" name="kes_hcv" class="input-medium show-data custom-color" readonly=""/></td>
                    </tr>
                    <tr>
                        <td class="hasBorder-left" style=" width:30px;"><label >HIV</label></td>
                        <td><input type="text" id="hasil_hiv" name="hasil_hiv" class="input-medium show-data custom-color" readonly=""/></td>
                        <td><input type="text" id="kes_hiv" name="kes_hiv" class="input-medium show-data custom-color" readonly=""/></td>
                    </tr>
                </table>
            </div>
            <div class="span4">
                <table  class="listHasil" style="width: 100%;">
                     <tr>
                        <td><label></label></td>
                        <td  class="headerBorder" style=" width:50px;"><label >Hasil NAT</label></td>
                        <td  class="headerBorder" style=" width:100px;"><label >Kesimpulan</label></td>
                    </tr>
                    <tr>
                        <td class="hasBorder-left" style=" width:30px;"><label >Ultrio Elite</label></td>
                        <td><input type="text" id="hasil_ultrioelite" name="hasil_ultrioelite" class="input-medium show-data custom-color" readonly=""/></td>
                        <td><input type="text" id="kes_ultrioelite" name="kes_ultrioelite" class="input-medium show-data custom-color" readonly=""/></td>
                    </tr>
                    <tr>
                        <td class="hasBorder-left" style=" width:30px;"><label >dHIV</label></td>
                        <td><input type="text" id="hasil_dhiv" name="hasil_dhiv" class="input-medium show-data custom-color" readonly=""/></td>
                        <td><input type="text" id="kes_dhiv" name="kes_dhiv" class="input-medium show-data custom-color" readonly=""/></td>
                    </tr>
                    <tr>
                        <td class="hasBorder-left" style=" width:30px;"><label >dHBV</label></td>
                        <td><input type="text" id="hasil_dhbv" name="hasil_dhbv" class="input-medium show-data custom-color" readonly=""/></td>
                        <td><input type="text" id="kes_dhbv" name="kes_dhbv" class="input-medium show-data custom-color" readonly=""/></td>
                    </tr>
                    <tr>
                        <td class="hasBorder-left" style=" width:30px;"><label >dHCV</label></td>
                        <td><input type="text" id="hasil_dhcv" name="hasil_dhcv" class="input-medium show-data custom-color" readonly=""/></td>
                        <td><input type="text" id="kes_dhcv" name="kes_dhcv" class="input-medium show-data custom-color" readonly=""/></td>
                    </tr>

                </table>
            </div>
            <div class="span4">
                <table style="width: 100%;">
                    <tr>
                        <td  class="headerBorder" ><label >Sumber Sample Skrinning</label></td>
                    </tr>
                   <tr>
                         <td ><input type="text" id="sumberSample" name="sumberSample" class="input-large show-data" readonly=""  style="width: 90%;"/></td>
                       
                   </tr>
                    <tr style="background-color: red; display:none;" class="notif-high-skrining"><td ><strong id="title-high-skrining"></strong></td></tr>
                    <tr style="background-color: pink;display:none;" class="notif-high-skrining"><td ><span id="text-high-skrining"></span></td></tr>

                </table>
            </div>

        </div>
    </div>
     <div class="row-fluid wrapper-judul" style="margin-top: 15px;margin-bottom: 15px;">
        <h4 class="judul">DATA UJI HASIL KONFIRMASI GOLONGAN DARAH DAN UJI ANTIBODI </h4>
    </div>
    <div class="row-fluid">
        <div class=" ui-corner-all ui-helper-clearfix">
           <div class="span12">
                <table class="listHasil" style="width: 100%;">
                <thead>
                    <tr>
                        <th class="center" style=" width:100px;"><label >Anti A</label></th>
                        <th class="center" style=" width:100px;"><label >Anti B</label></th>
                        <th class="center" style=" width:100px;"><label >Anti D</label></th>
                        <th class="center" style=" width:100px;"><label >RH Ctrl</label></th>
                        <th class="center" style=" width:100px;"><label >Cell A1</label></th>
                        <th class="center" style=" width:100px;"><label >Cell B</label></th>
                        <th class="center" style=" width:100px;"><label >S1</label></th>
                        <th class="center" style=" width:100px;"><label >S2</label></th>
                        <th class="center" style=" width:100px;"><label >Goldar</label></th>
                        <th class="center" style=" width:100px;"><label >Rhesus</label></th>
                        <th class="center" style=" width:100px;"><label >Riwayat Skrining Antibodi</label></th>
                    </tr>
                </thead>
                <tbody>
                     <tr>
                        <td><input type="text" id="antiA" name="antiA" class="input-medium show-data" readonly=""/></td>
                        <td><input type="text" id="antiB" name="antiB" class="input-medium show-data" readonly=""/></td>
                        <td><input type="text" id="antiD" name="antiD" class="input-medium show-data" readonly=""/></td>
                        <td><input type="text" id="rhctrl" name="rhctrl" class="input-medium show-data" readonly=""/></td>
                        <td><input type="text" id="cella1" name="cella1" class="input-medium show-data" readonly=""/></td>
                        <td><input type="text" id="cellb" name="cellb" class="input-medium show-data" readonly=""/></td>
                        <td><input type="text" id="s1" name="s1" class="input-medium show-data" readonly=""/></td>
                        <td><input type="text" id="s2" name="s2" class="input-medium show-data" readonly=""/></td>
                        <td><input type="text" id="goldarah" name="goldarah" class="input-medium show-data  custom-color" readonly=""/></td>
                        <td><input type="text" id="darahrhesus" name="darahrhesus" class="input-medium show-data" readonly=""/></td>
                        <td><input type="text" id="riwayatSkriningAntibodi" name="riwayatSkriningAntibodi" class="input-medium show-data custom-color" readonly=""/></td>
                    </tr>
                </tbody>
                </table>
            </div>
        </div>
    </div>
    </form>
    <form id="formProductRelease" method="POST">
     <div class="row-fluid wrapper-judul" style="margin-top: 15px;margin-bottom: 15px;">
         <div class="span9">
              <h4 class="judul">DATA PENGOLAHAN KOMPONEN DARAH DAN STATUS RELEASE</h4>
            </div>
            <div class="span3">
                <div class="btn-group right" style="margin-top: 6px; ">
                    <button type="button" id="btnUbah" class="btn btn-warning" ><i class="icon-white icon-edit"></i>Ubah</button>
                    <button type="button" id="btnSimpan" class="btn btn-success" disabled="" ><i class="icon-white fa fa-floppy-o"></i>Simpan</button>
                    <button type="button" id="btnCetak" class="btn btn-info" ><i class="icon-white fa fa-print"></i>Cetak Release</button>
                    <button type="button" id="btnCetakKomponen" class="btn btn-info" ><i class="icon-white fa fa-print"></i>Cetak Komponen</button>
                </div>
            </div>
    </div>
    <div class="row-fluid">
        <div class=" ui-corner-all ui-helper-clearfix">
           <div class="span12">
                <table  class="listHasil" style="width: 100%;">
                <thead>
                    <tr>
                        <th class="center" style=" width:50px;"><label >No</label></th>
                        <th class="center" style="width: 100px;"><label >No Barcode</label></th>
                        <th class="center" style="width: 80px;"><label >No Kantong</label></th>
                        <th class="center" style="width: 120px;"><label >Tgl Jam Aftap</label></th>
                        <th class="center" style="width: 50px;"><label >Durasi</label></th>
                        <th class="center" style="width: 120px;"><label >Tgl Jam Olah</label></th>
                        <th class="center" style="width: 130px;"><label >Tgl Jam Release</label></th>
                        <th class="center" style="width: 130px;"><label >Komponen</label></th>
                        <th class="center" style="width: 80px;"><label >Berat (gr)</label></th>
                        <th class="center" style="width: 80px;"><label >Volume (ml)</label></th>
                        <th class="center" style="width: 40px;"><label >Fisik</label></th>
                        <th class="center" style="width: 120px;"><label >Status</label></th>
                        <th class="center" style="width: 60px;"><label > Fraksionasi</label></th>
                        <th class="center" style="width: 150px;"><label >Keterangan</label></th>
                        <th class="center" style=" width:50px;"><label >Cetak</label></th>
                    </tr>
                </thead>
                <tbody id="det_komponen_product_release">

                </tbody>

                </table>
            </div>
        </div>
        <hr>
          <div class=" ui-corner-all ui-helper-clearfix">
            <div class="span2">
                <table>
                    <tr>
                        <td><label >Petugas Release</label></td>
                        <td>  <select  id="petugasRelease" name="petugasRelease" >
                                <option></option>
                                <?php
                                foreach ($namapegawai->result() as $row) {
                                     echo '<option value="'.$row->kode.'">'.$row->mpg_gelar_depan;
                                    if ($row->mpg_gelar_depan != null) {
                                        echo ' ';
                                    }
                                    echo $row->mpg_nama.' '.$row->mpg_gelar_belakang.' - '.$row->mpg_nip.'</option>';
                                }
                                ?>

                            </select>
                         </td>
                    </tr>
                </table>
            </div>
            <div class="span2" style="    margin-left: 5%;">
                <table>
                    <tr>
                        <td><label >Dicek Oleh</label></td>
                        <td> <select  id="petugasPengecek" name="petugasPengecek"  >
                             <option></option>
                                <?php
                                foreach ($namapegawai->result() as $row) {
                                     echo '<option value="'.$row->kode.'">'.$row->mpg_gelar_depan;
                                    if ($row->mpg_gelar_depan != null) {
                                        echo ' ';
                                    }
                                    echo $row->mpg_nama.' '.$row->mpg_gelar_belakang.' - '.$row->mpg_nip.'</option>';
                                }
                                ?>

                            </select>
                        </td>
                    </tr>
                </table>
            </div>
            <div class="span2" style="    margin-left: 5%;">
                <table>
                    <tr>
                        <td><label >Pemastian Mutu</label></td>
                        <td> <select  id="petugasMutu" name="petugasMutu"  >
                                <option></option>
                                <?php
                                foreach ($namapegawai->result() as $row) {
                                     echo '<option value="'.$row->kode.'">'.$row->mpg_gelar_depan;
                                    if ($row->mpg_gelar_depan != null) {
                                        echo ' ';
                                    }
                                    echo $row->mpg_nama.' '.$row->mpg_gelar_belakang.' - '.$row->mpg_nip.'</option>';
                                }
                                ?>
                            </select>
                        </td>
                    </tr>
                </table>
            </div>
             <div class="span3" style="    margin-left: 5%;">
                <table>
                    <tr>
                        <td><label >Dokter Penanggung Jawab</label></td>
                        <td><?php dropdownDokterUptd('id="DokterPJ" name="DokterPJ" required style="width: 100%;"' ); ?></td>
                    </tr>
                </table>
            </div>
             <div class="span1">
                <table>
                    <tr>
                        <td colspan="2">
                            <a type="button" id="btnVerif" class="btn " style="width: 85px; text-align: inherit; white-space: nowrap;    margin-left: 20px;" ><i class="icon-white fa fa-star text-verif">Belum Terverif</i></a>
                            <input type="hidden" id="verif" name="verif" class=" show-data" readonly=""/>
                            <input type="hidden" id="dataisReaktif" name="dataisReaktif" class=" show-data" value="false" />
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</form>
</div>
<div id="mdlRiwayatDonor" class="modal hide fade modal-medium-width" tabindex="-1" role="dialog" aria-labelledby="mdlCariDonorLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlCariDonorLabel">Riwayat Donor</h3>
    </div>
    <div class="modal-body">
        <div class="row-fluid well">
            <div class="row-fluid">
                <div class="row-fluid wrapper-judul">
                    <div class="span6">
                        <h4 class="judul">HASIL PENCARIAN</h4>
                    </div>
		            
                </div>
            </div>    
            <div class="row-fluid">
                <div style="position: relative" class="ui-widget-header ui-corner-all ui-helper-clearfix">
		            <table id="tblDaftarHistoryDonor">
		                <thead></thead>
		                <tbody id="tbdDaftarHistoryDonor"></tbody>
		            </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <div >
            <button  class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
        </div>
    </div>
</div> <!--END OF MODAL-->
<div id="mdlRiwayatSkriningDonor" class="modal hide fade modal-medium-width" tabindex="-1" role="dialog" aria-labelledby="mdlCariSkriningLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static" style="width: 70%; margin-left: -35%;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlCariSkriningLabel">Riwayat Skrinning Donor</h3>
    </div>
    <div class="modal-body">
        <div class="row-fluid well">
            <div class="row-fluid">
                <div class="row-fluid wrapper-judul">
                    <div class="span6">
                        <h4 class="judul">HASIL PENCARIAN</h4>
                    </div>
                   
                </div>
            </div>    
            <div class="row-fluid">
                <div style="position: relative" class="ui-widget-header ui-corner-all ui-helper-clearfix">
                    <table id="tblDaftarHistorySkriningDonor">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Tgl. Aftap</th>
                                <th>Tgl. Aftap Sort</th>
                                <th>Tgl. Skrining</th>
                                <th>Tgl. Skrining Sort</th>
                                <th>No. Barcode</th>
                                <th>No. Kantong</th>
                                <th>HbsAg</th>
                                <th>HCV</th>
                                <th>HIV</th>
                                <th>Sifilis</th>
                                <th>Ultrio</th>
                            </tr>
                        </thead>
                        <tbody id="tbdDaftarHistorySkriningDonor"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <div>
            <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
        </div>
    </div>
</div>
<!--part default nilai-->
<div id="modalDefaultNilai" class=" modal hide fade modal-center" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-header btn-info">
        <!-- <button class="close " type="button" data-dismiss="modal" aria-hidden="true"><i class="icon-remove icon-white"></i></button> -->
        <h4 id="myModalLabel" style="color: white;">Pengaturan Nilai <i>Default</i></h4>
    </div>
    <div class="modal-body">
        <div class="row-fluid">
          <form id="frmSetDefaultVal" method="POST" action="#" class="form-inline">
            <table>
                <tbody>    
                    <tr>
                        <td colspan="4"><h4 >PETUGAS</h4></td>
                    </tr>  
                    <tr>
                        <td width="28%"><label >Petugas Release</label></td>
                        <td>  <select  id="defaultptgsRelease" name="defaultptgsRelease" style="width: 100%;">
                                <option></option>
                                <?php
                                foreach ($namapegawai->result() as $row) {
                                     echo '<option value="'.$row->kode.'">'.$row->mpg_gelar_depan;
                                    if ($row->mpg_gelar_depan != null) {
                                        echo ' ';
                                    }
                                    echo $row->mpg_nama.' '.$row->mpg_gelar_belakang.' - '.$row->mpg_nip.'</option>';
                                }
                                ?>

                            </select>
                         </td>
                    </tr>
                    <tr>
                        <td><label >Dicek Oleh</label></td>
                        <td> <select  id="defaultptgsPengecek" name="defaultptgsPengecek"  style="width: 100%;">
                             <option></option>
                                <?php
                                foreach ($namapegawai->result() as $row) {
                                     echo '<option value="'.$row->kode.'">'.$row->mpg_gelar_depan;
                                    if ($row->mpg_gelar_depan != null) {
                                        echo ' ';
                                    }
                                    echo $row->mpg_nama.' '.$row->mpg_gelar_belakang.' - '.$row->mpg_nip.'</option>';
                                }
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td><label >Pemastian Mutu</label></td>
                        <td> <select  id="defaultptgsMutu" name="defaultptgsMutu" style="width: 100%;" >
                                <option></option>
                             <?php
                                foreach ($namapegawai->result() as $row) {
                                     echo '<option value="'.$row->kode.'">'.$row->mpg_gelar_depan;
                                    if ($row->mpg_gelar_depan != null) {
                                        echo ' ';
                                    }
                                    echo $row->mpg_nama.' '.$row->mpg_gelar_belakang.' - '.$row->mpg_nip.'</option>';
                                }
                                ?>
                            </select>
                        </td>
                    </tr>
                     <tr>
                        <td><label >Dokter Penanggung Jawab</label></td>
                        <td><?php dropdownDokterUptd('id="defaultDokterUptd" name="defaultDokterUptd" required style="width: 100%;"' ); ?>
                        </td>
                    </tr>                                           
                </tbody>
            </table>
        </form>
        </div>
    </div>
    <div class="modal-footer">
         <button id="btnSimpanSetDefaultVal" class="btn btn-success"><i class="fa fa-lg fa-save"></i> Simpan</button>
        <!-- <button class="btn" data-dismiss="modal" aria-hidden="true"><i class=" icon-remove"></i>Tutup</button> -->
    </div>
</div>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global_pelayanan.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script>
    window.$tblDaftarRiwayatDonor = $('#tblDaftarHistoryDonor').DataTable({
        scrollY: "400px",
        scrollX: false,
        searching: true, 
        paging: false,
        dom: 'ft',
        ajax: {
            url: '<?php echo site_url('uptd/trans_reg_donor/load_data_history_pendonor_by_id'); ?>',
            type: 'post',
            data: function () { 
                return { noKartuDonor: $('#noKartuDonor').val() };
            }
        },
        columns: [
            {data: null, name: "no", title: "No."},
            {data: "tglRegKunjungan", className: 'col-center', title: "Tgl. Kunjungan", orderData: 2},
            {data: "sortTglRegKunjungan", visible: false},
            {data: "jenisDonorTeks", className: 'col-center', title: "Jenis Donor"},
            {data: "namaPasien", className: 'col-center', title: "Nama Pasien"},
            {data: "barcodeKantongDarah", className: 'col-center', title: "Barcode Kantong"},
            {data: "noKantongDarah", className: 'col-center', title: "No. Kantong Darah"},
            {data: "tglTerimaDarah", className: 'col-center', title: "Tgl. Terima Darah", orderData: 8},
            {data: "sortTglTerimaDarah", visible: false}
            // {data: "hasilSkrining", className: 'col-center', title: "HCV | HBsAg | HIV | SIFILIS"},
        ],
        rowCallback: function (row, data, index) {
            var no = index + 1;

            $(row).find('td:eq(0)').html(no);
            
            // jika ketemu "1" di dalam string, tambahkan kelas penanda reaktif pada baris terkait
            if(data.hasilSkriningStatus && data.hasilSkriningStatus.match(/1/g)) {
                $(row).addClass('rowReaktif');
            }
        }
    });
    $(document).on('click', '#btnCariRiwayatDonor', function () {
        $('#mdlRiwayatDonor').modal('show');
        $tblDaftarRiwayatDonor.ajax.reload(function () {
            $tblDaftarRiwayatDonor.columns.adjust();
        });
    });
 	function coloring_callback(value) {
        let value_float = parseFloat(value);
        if (isNaN(value_float)) {
            return ''; // No class for non-numeric values like "-"
        }
        
        let class_name = '';
        if (value_float < 0.5) {
            class_name = 'bg_lime';
        } else if (value_float >= 0.5 && value_float <= 0.8) {
            class_name = 'bg_yellow';
        } else if (value_float > 0.8) {
            class_name = 'bg_tomato';
        }
        return class_name;
    }
   window.$tabel_laporan = $('#tblDaftarHistorySkriningDonor').DataTable({
        scrollY: '400px',
        scrollX: true,
        lengthMenu: [100, 250, 500],
        pagingType: 'full_numbers',
        dom: 'frt<"bottom"il<"right"p>>',
        searching: true, 
        ajax: {
            url: "<?php echo site_url('uptd/laporan_hasil_uji_saring_imltd/load_laporan'); ?>",
            type: 'POST',
            data: function () { 
                return { no_kartu: $('#noKartuDonor').val() };
            }
        },
        orderable: true,
        info: true,
        columnDefs: [
            { targets: [1], orderData: [2] }, // Tgl. Aftap ordered by Tgl. Aftap Sort
            { targets: [3], orderData: [4] }  // Tgl. Skrining ordered by Tgl. Skrining Sort
        ],
        columns: [
            { 
                data: null, 
                name: 'no', 
                className: 'col-center nowrap', 
                orderable: false,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            { data: 'tgl_aftap', className: 'col-center nowrap' },
            { data: 'tgl_aftap_sort', className: 'col-center nowrap', visible: false },
            { data: 'tgl_skrining', className: 'col-center nowrap' },
            { data: 'tgl_skrining_sort', className: 'col-center nowrap', visible: false },
            { data: 'no_barcode', className: 'col-center nowrap' },
            { data: 'no_kantong', className: 'col-center nowrap' },
          { 
                data: 'hbsag_skrining', 
                className: 'col-center nowrap', 
                orderable: false,
                render: function(data, type, row) {
                    return '<span class="full-cell ' + coloring_callback(data) + '">' + data + '</span>';
                }
            },
            { 
                data: 'hcv_skrining', 
                className: 'col-center nowrap', 
                orderable: false,
                render: function(data, type, row) {
                    return '<span class="full-cell ' + coloring_callback(data) + '">' + data + '</span>';
                }
            },
            { 
                data: 'hiv_skrining', 
                className: 'col-center nowrap', 
                orderable: false,
                render: function(data, type, row) {
                    return '<span class="full-cell ' + coloring_callback(data) + '">' + data + '</span>';
                }
            },
            { 
                data: 'sifilis_skrining', 
                className: 'col-center nowrap', 
                orderable: false,
                render: function(data, type, row) {
                    return '<span class="full-cell ' + coloring_callback(data) + '">' + data + '</span>';
                }
            },
            { 
                data: 'utrio_skrining', 
                className: 'col-center nowrap', 
                orderable: false,
                render: function(data, type, row) {
                    return '<span class="full-cell ' + coloring_callback(data) + '">' + data + '</span>';
                }
            }
        ]
    });

    $(document).on('click', '#btnCariRiwayatSkrining', function() {
        $('#mdlRiwayatSkriningDonor').modal('show'); 
        $tabel_laporan.ajax.reload(function () {
            $tabel_laporan.columns.adjust().draw();
        });
    });

    $('#mdlRiwayatSkriningDonor').on('shown', function() {
        $tabel_laporan.columns.adjust().draw();
    });
</script>
<script>
// Declaration
    var formCount=0; var cekal = false; var reaktif = false; var blmSkrining = false; var skrinningAntibodi = false; var warningWaktuOlahTCFFP = false; var warningWaktuOlahTCFFPData = [];
    var option = '<option value="">...</option><option value="1">RELEASED</option><option value="2">HOLD</option><option value="3">REJECTED</option>';
    var optionKetRelease = '<?php
                                echo '<option value="">...</option>';
                                foreach ($ketRelease->result() as $row) {
                                    echo '<option value="'.$row->kode.'">'.$row->nama.'</option>';
                                }
                            ?>';
    var arrayMasukkanData = new Array();
//Session Declaration
    var defaultptgsRelease = '<?php echo $this->session->userdata('defaultptgsRelease'); ?>';
    var defaultptgsPengecek = '<?php echo $this->session->userdata('defaultptgsPengecek'); ?>'; 
    var defaultptgsMutu = '<?php echo $this->session->userdata('defaultptgsMutu'); ?>'; 
    var defaultDokterUptd = '<?php echo $this->session->userdata('defaultDokterUptd'); ?>'; 
// Onload Function
    $(document).ready(function () {
        default_session_setting();
        default_form_autofill_by_session();
        $('#dataisReaktif').val(reaktif);
        var emptyVariables = [];
        if (defaultptgsRelease === null || defaultptgsRelease === '') {
            emptyVariables.push('defaultptgsRelease');
        }
        if (defaultptgsPengecek === null || defaultptgsPengecek === '') {
            emptyVariables.push('defaultptgsPengecek');
        }
        if (defaultptgsMutu === null || defaultptgsMutu === '') {
            emptyVariables.push('defaultptgsMutu');
        }
        if (defaultDokterUptd === null || defaultDokterUptd === '') {
            emptyVariables.push('defaultDokterUptd');
        }
        if (emptyVariables.length > 0) {
            $('#modalDefaultNilai').modal('show');
        }
    });
// Action Function

    $(document).on('click', '#btnUbah', function () {
        var exist = $('#noBarcode1').val();
        if(exist){           
            $('#btnSimpan').prop('disabled', false);
            $('#btnUbah').prop('disabled', true);
            if (formCount>0){
                for (var i = 0; i <= formCount; i++) {
                    var index = i+1;
                    $('#vol'+index+',#ket'+index+',#berat'+index+'').prop('readonly', false);
                    $('#slctstatus'+index+'').prop('disabled', false);

                    var statusRelease = $('#slctstatus'+index+'').val();
                    if (statusRelease == 2 || statusRelease == 3) {
                        $('#slctket'+index+'').prop('disabled', false);
                    }
                }

            }          
            
        }else{
            bootbox.alert('Data Pengolahan Komponen Darah & Status Release kosong');
        }
       
    });
    $(document).on('click', '#btnCari', function () {
        $('.custom-color').removeAttr( 'style' );
        $("#inputNoKantong").val($.trim($("#inputNoKantong").val()));
        $("#inputNoBarcode").val($.trim($("#inputNoBarcode").val()));
        skrinningAntibodi = false;
        warningWaktuOlahTCFFP = false;
        warningWaktuOlahTCFFPData = [];
        $('.notif-high-skrining').hide();
        $('#title-high-skrining,#text-high-skrining').empty();
        $('#infoAntiKoagulan,#infoKadaluarsaLotKantong').empty();
        $('#goldar').css('background-color', '');
        $('#kewarganegraan,#donasiKe').val('');
        loadCariData();
    });
    $( "#inputNoKantong, #inputNoBarcode" ).keypress(function(event ) {
         if ( event.which == 13 ) {
            event.preventDefault();
            $('.custom-color').removeAttr( 'style' );
            $("#inputNoKantong").val($.trim($("#inputNoKantong").val()));
            $("#inputNoBarcode").val($.trim($("#inputNoBarcode").val()));
            skrinningAntibodi = false;
            warningWaktuOlahTCFFP = false;
            warningWaktuOlahTCFFPData = [];
            loadCariData();
        }       
    });
    $(document).on('click', '#btnSimpan', function(){
        var exist = $('#noBarcode1').val();
        if(exist){
            $('#dataisReaktif').val(reaktif);
            saveData();
            $('#btnSimpan').prop('disabled', true);
            $('#btnUbah').prop('disabled', false);
            if (formCount>0){
                for (var i = 0; i <= formCount; i++) {
                    var index = i+1;
                    $('#vol'+index+',#ket'+index+'').prop('readonly', true);
                    $('#slctstatus'+index+'').prop('disabled', true);

                    var statusRelease = $('#slctstatus'+index+'').val();
                    if (statusRelease == '2' || statusRelease == '3') {
                        $('#slctket'+index+'').prop('disabled', false);
                    }
                }

            }
        }else{
            bootbox.alert('Data Pengolahan Komponen Darah & Status Release kosong');
        }
    });
    $(document).on('click', '#btnShowSetDefaultVal', function () {
        $('#modalDefaultNilai').modal('show');
    });
    $(document).on('click', '#btnRefresh', function(){
       $('.custom-color').removeAttr( 'style' );
        clear_form('formProductRelease');
        clear_form('formView');
        clear_form('formCariData');
        formCount=0;
        formBuilder();
        $('#infoAntiKoagulan,#infoKadaluarsaLotKantong').empty();
        $('.notif-high-skrining').hide();
        $('#title-high-skrining,#text-high-skrining').empty();
        $('#goldar').css('background-color', '');
        $('#kewarganegraan,#donasiKe').val('');
    });
    $(document).on('click', '#btnCetak', function () {
        var exist = $('#noBarcode1').val();
        if(exist){
            if (arrayMasukkanData.length>0){
                if(arrayMasukkanData[0] !== ""){
                   let sifilis = parseFloat($('#hasil_sifilis').val()) || 0;
                    let hbsag = parseFloat($('#hasil_hbsag').val()) || 0;
                    let hcv = parseFloat($('#hasil_hcv').val()) || 0;
                    let hiv = parseFloat($('#hasil_hiv').val()) || 0;
                    let ultrio = parseFloat($('#hasil_ultrioelite').val()) || 0;
                    let dhiv = parseFloat($('#hasil_dhiv').val()) || 0;
                    let dhbv = parseFloat($('#hasil_dhbv').val()) || 0;
                    let dhcv = parseFloat($('#hasil_dhcv').val()) || 0;
                    let batas_min = parseFloat(<?php echo BATAS_MIN_UJI_IMLTD ?>);

                    let messages = '';
                    let recheckGoldar = false;
                    // check goldar konfirmasi antibodi darah
                    if($('#goldarah').val() && $('#darahrhesus').val()){
                        let pendonorGoldar = $('#goldar').val()
                        const getBloodType = (data) =>data.split('(')[0];
                        const getRhesusType = (data) =>data.split('(')[1].replace(')', '');
                        const convertRhesus = (rhesus) => rhesus === '+' ? 'POSITIF' : 'NEGATIF';
                        if(getBloodType(pendonorGoldar) !== $('#goldarah').val() || convertRhesus(getRhesusType(pendonorGoldar)) !==  $('#darahrhesus').val()){
                            recheckGoldar = true;
                        }                      
                    }
                    if (sifilis >= batas_min || hbsag >= batas_min || hcv >= batas_min || hiv >= batas_min || 
                        ultrio >= batas_min || dhiv >= batas_min || dhcv >= batas_min || dhbv >= batas_min) {
                        messages += '<li> ditemukan hasil uji saring IMLTD >= ' + batas_min +'</li>';
                    } 
                    if (reaktif) {
                        messages += '<li>Ditemukan hasil reaktif pada skrining IMLTD</li>';
                    }
                    if (skrinningAntibodi) {
                        messages += '<li>Ditemukan hasil positif pada Riwayat Skrining Antibodi</li>';
                    }
                    if (warningWaktuOlahTCFFP) {
                        const checkValuesExist = () => arrayMasukkanData.some(value => $.inArray(value, warningWaktuOlahTCFFPData) !== -1);
                        if (checkValuesExist()) {
                            messages += '<li>Ditemukan komponen TC/FFP diolah lebih dari 8 jam sejak pengambilan darah (aftap)</li>';
                        }
                    }
                    if (recheckGoldar) {
                        messages += '<li>Ditemukan golongan darah pada seleksi donor dan aftap berbeda dengan hasil konfirmasi golongan darah</li>';
                    }

                    if (messages) {
                        let title = '<b>Label Product Release tidak dapat dicetak karena</b>:';
                        let combine = `${title}<br><ul>${messages}</ul>`;
                        bootbox.alert(combine);
                    }else {
                        cetaklabel(arrayMasukkanData);
                    }
                   
                   
                }else{
                    bootbox.alert('Data item yang terpilih kosong');
                }
            }else{
               bootbox.alert('Item terpilih kosong, mohon checklist item yang mau dicetak');
            }
         }else{
            bootbox.alert('Data Pengolahan Komponen Darah & Status Release kosong');
        }
    });    
   $(document).on('click', '#btnCetakKomponen', function () {
        var exist = $('#noBarcode1').val();
        if (exist) {
            if (arrayMasukkanData.length > 0) {
                if (arrayMasukkanData[0] !== "") {
                    let sifilis = parseFloat($('#hasil_sifilis').val()) || 0;
                    let hbsag = parseFloat($('#hasil_hbsag').val()) || 0;
                    let hcv = parseFloat($('#hasil_hcv').val()) || 0;
                    let hiv = parseFloat($('#hasil_hiv').val()) || 0;
                    let ultrio = parseFloat($('#hasil_ultrioelite').val()) || 0;
                    let dhiv = parseFloat($('#hasil_dhiv').val()) || 0;
                    let dhbv = parseFloat($('#hasil_dhbv').val()) || 0;
                    let dhcv = parseFloat($('#hasil_dhcv').val()) || 0;
                    let batas_min = parseFloat(<?php echo BATAS_MIN_UJI_IMLTD ?>);

                    let messages = '';
                    let recheckGoldar = false;
                    // check goldar konfirmasi antibodi darah
                    if($('#goldarah').val() && $('#darahrhesus').val()){
                        let pendonorGoldar = $('#goldar').val()
                        const getBloodType = (data) =>data.split('(')[0];
                        const getRhesusType = (data) =>data.split('(')[1].replace(')', '');
                        const convertRhesus = (rhesus) => rhesus === '+' ? 'POSITIF' : 'NEGATIF';
                        if(getBloodType(pendonorGoldar) !== $('#goldarah').val() || convertRhesus(getRhesusType(pendonorGoldar)) !==  $('#darahrhesus').val()){
                            recheckGoldar = true;
                        }                      
                    }
                    if (sifilis >= batas_min || hbsag >= batas_min || hcv >= batas_min || hiv >= batas_min || 
                        ultrio >= batas_min || dhiv >= batas_min || dhcv >= batas_min || dhbv >= batas_min) {
                        messages += '<li> ditemukan hasil uji saring IMLTD >= ' + batas_min +'</li>';
                    } 
                    if (reaktif) {
                        messages += '<li>Ditemukan hasil reaktif pada skrining IMLTD</li>';
                    }
                    if (skrinningAntibodi) {
                        messages += '<li>Ditemukan hasil positif pada Riwayat Skrining Antibodi</li>';
                    }
                    if (warningWaktuOlahTCFFP) {
                        const checkValuesExist = () => arrayMasukkanData.some(value => $.inArray(value, warningWaktuOlahTCFFPData) !== -1);
                        if (checkValuesExist()) {
                            messages += '<li>Ditemukan komponen TC/FFP diolah lebih dari 8 jam sejak pengambilan darah (aftap)</li>';
                        }
                    }
                    if (recheckGoldar) {
                        messages += '<li>Ditemukan golongan darah pada seleksi donor dan aftap berbeda dengan hasil konfirmasi golongan darah</li>';
                    }

                    if (messages) {
                        let title = '<b>Label Komponen tidak dapat dicetak karena</b>:';
                        let combine = `${title}<br><ul>${messages}</ul>`;
                        bootbox.alert(combine);
                    }else {
                        cetaklabelKomponen(arrayMasukkanData);
                    }
                } else {
                    bootbox.alert('Data item yang terpilih kosong');
                }
            } else {
                bootbox.alert('Item terpilih kosong, mohon checklist item yang mau dicetak');
            }
        } else {
            bootbox.alert('Data Pengolahan Komponen Darah & Status Release kosong');
        }
    });
    $(document).on('change', '.print', function () {
        var index = $(this).data( "index" );
        kode_labu = ""+$('#noBarcode'+index+'').val()+"";
        $('#cetak'+index+'').toggleClass('checked');
        if ($('#cetak'+index+'').is( ".checked" )) {
            arrayMasukkanData.push(kode_labu);
        } else {
           arrayRemoveByValue(arrayMasukkanData, kode_labu);
        }
    });
    $(document).on('change', '.converterVolume', function () {
        var index = $(this).data( "index" );
        let beratJenis = parseFloat($('#beratJenis'+index+'').val());
        let beratKantong = parseFloat($('#beratKantong'+index+'').val());
        let jenisKompberatKantong = $('#jenisKompberatKantong'+index+'').val();
        let defaultBeratKantong  = null;
        if(defaultBeratKantong == null){
            if(jenisKompberatKantong == '1'){
                defaultBeratKantong = $('#beratKantongDarahMerah').val();
            }else if(jenisKompberatKantong == '2'){
                defaultBeratKantong = $('#beratKantongTrombosit').val();
            }else if(jenisKompberatKantong == '3'){
                defaultBeratKantong = $('#beratKantongPlasma').val();
            }
            // cek apakah ada pergantian kantong spesifik
            if(beratKantong){
                defaultBeratKantong = beratKantong;
            }
        }
        // check jika ada default value
        if(defaultBeratKantong){
             converterVolume(index,  parseInt(defaultBeratKantong), beratJenis);   
        }else{
            bootbox.alert('Mohon maaf fungsi ini memerlukan data dafault berat kantong komponen');
            $('#berat' + index).val('');
        }
        
    });
    $(document).on('change', '.converterBeratTotal', function () {
        var index = $(this).data("index");
        let beratJenis = parseFloat($('#beratJenis'+index+'').val());
        let beratKantong = parseFloat($('#beratKantong'+index+'').val());
        let jenisKompberatKantong = $('#jenisKompberatKantong'+index+'').val();
        let defaultBeratKantong  = null;
        if(defaultBeratKantong = null){
            if(jenisKompberatKantong == '1'){
                defaultBeratKantong = $('#beratKantongDarahMerah').val();
            }else if(jenisKompberatKantong == '2'){
                defaultBeratKantong = $('#beratKantongTrombosit').val();
            }else if(jenisKompberatKantong == '3'){
                defaultBeratKantong = $('#beratKantongPlasma').val();
            }
            // cek apakah ada pergantian kantong spesifik
            if(beratKantong){
                defaultBeratKantong = beratKantong;
            }
        }
        // check jika ada default value
        if(defaultBeratKantong){
             converterBeratTotal(index,  parseInt(defaultBeratKantong), beratJenis);   
        }else{
            bootbox.alert('Mohon maaf fungsi ini memerlukan data dafault berat kantong komponen');
            $('#vol' + index).val('');
        }
    
    });
    $(document).on('click', '#btnVerif', function(){
        var data = $('#verif').val();
        isVerif(data, true);
    });
    $(document).on('change', '.check-status', function (event) {     
        var id = $(this).attr("id");
        var values = $('#'+id+'').val();
        newCount = id.replace('slctstatus', '');
        $('#status'+newCount+'').val(values);
        if (values == 2 || values == 3) {
            if($('#'+id+'').prop('disabled') == false) {
                $('#slctket'+newCount+'').prop('disabled', false);
            }            
        } else {
            $('#ket'+newCount+'').val('');
            $('#slctket'+newCount+'').val('');
            $('#slctket'+newCount+'').prop('disabled', true);
        }
        setDisableCetak(values,newCount);
    });
    $(document).on('change', '.ketRelease', function (event) {     
        var id = $(this).attr("id");
        var values = $('#'+id+'').val();
        newCount = id.replace('slctket', '');
        $('#ket'+newCount+'').val(values);
    });
    $(document).on('click', '#btnSimpanSetDefaultVal', function () {
        $.ajax({
            url: '<?php echo site_url('uptd/trans_product_release/setDefaultVal'); ?>',
            type: 'post',
            data: $('#frmSetDefaultVal').serializeObject(),
            success: function (response) {
                window.location = '<?php echo site_url('uptd/trans_product_release') ?>';
            }
        });
    });
// Data Function
    function saveData(){
        var data = $('#formProductRelease').serializeArray();
        $.ajax({
            url: "<?php echo site_url('uptd/trans_product_release/save_data') ?>",
            type: 'post',
            data: $.param(data),
            dataType: 'json',
            beforeSend: function () {
                $("#loading").modal('show');
            },
            success: function (response) {
                if (response['msg']) {
                    bootbox.alert(response['msg']);
                }
            },
            complete: function () {
                $("#loading").modal('hide');
            }
        });
    }
    function loadCariData() {
        $.ajax({
            url: "<?php echo site_url('uptd/trans_product_release/load_cari_data') ?>",
            type: 'post',
            data: $('#formCariData').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $("#loading").modal('show');
                // $tableCariSkrinning.clear().draw();
            },
            success: function (response) {
                $('.show-data').val('');
                formCount =0;
                arrayMasukkanData = [];

                if(response['valid'] == false){
                    bootbox.alert("Data tidak ditemukan, pastikan No. Kantong Darah atau No. Barcode benar dan sesuai");
                    return false;
                }


                $("#loading").modal('hide');
                
                if(!response['data']['skrinning']){
                    if(response['data']['pendonor']){
                         if(response['data']['pendonor'][0].STATUS_PENERIMAAN === '1'){
                             bootbox.alert('Transaksi product release tidak dapat dilanjutkan karena darah belum skrining IMLTD');
                             reaktif = false;
                            $('#dataisReaktif').val(reaktif);
                         }else{
                            
                            set_data(response);
                         }
                    }
                }else{
                    const dataskrinning =response['data']['skrinning'];
                    const valuesToCheck = ["HBSAg", "HCV", "HIV", "SIFILIS"];
                    const allExist = valuesToCheck.every(value => 
                        dataskrinning.some(item => item.NAMA_REF_SKRINNING.toUpperCase() === value.toUpperCase())
                    );
                    if (!allExist) {
                        const missing = valuesToCheck.filter(value => 
                            !dataskrinning.some(item => item.NAMA_REF_SKRINNING.toUpperCase() === value.toUpperCase())
                        );
                        bootbox.alert("Transaksi Product Release tidak dapat dilanjutkan karena Pemeriksaan IMLTD belum lengkap 4 parameter (Missing values: " + missing.join(", ") + ")");
                    }else{
                         set_data(response);
                    }
                   
                }
              
                if (response['msg']) {
                    bootbox.alert(response['msg']);
                }
            },
            complete: function () {
                $("#loading").modal('hide');
            }
        });
    }

// Other Function
    function set_data(response){
        setDataSkrinning(response['data']['skrinning']);
        setNotifHistorySkrinning(response['data']['history_skrinning_check'])
        setkesSampleSkrining(response['data']['kesSampleSkrining']);
        setDataKonfirmDarahAntibodi(response['data']['konfirmDarahAntibodi']);
        setDataRiwayatSkriningAntibodi(response['data']['riwayatSkriningAntibodi']);
        setDataKirimKomponenProductRelease(response['data']['detProductRelease'],response['data']['pendonor'] );
        setDataDonorAftap(response['data']['pendonor']);
        $('#noKantongDarah').val(response['data']['noKantongDarah']);
        default_form_autofill_by_session();
        $('#dataisReaktif').val(reaktif);
    }
    function default_session_setting(){    
        if (defaultptgsRelease) {$('#defaultptgsRelease').val(defaultptgsRelease);}
        if (defaultptgsPengecek) {$('#defaultptgsPengecek').val(defaultptgsPengecek);}
        if (defaultptgsMutu) {$('#defaultptgsMutu').val(defaultptgsMutu);}
        if (defaultDokterUptd) {$('#defaultDokterUptd').val(defaultDokterUptd);}
        if (!(defaultptgsRelease)&&!(defaultptgsPengecek)&&!(defaultptgsMutu)){
            $('#modalDefaultNilai').modal('show');
        }
    }
    function default_form_autofill_by_session(){
        if (defaultptgsRelease && checkInputDefaultIsNull('petugasRelease')) {
            $('#petugasRelease').val(defaultptgsRelease);
        }
        if (defaultptgsPengecek && checkInputDefaultIsNull('petugasPengecek')) {
            $('#petugasPengecek').val(defaultptgsPengecek);
        }
        if (defaultptgsMutu && checkInputDefaultIsNull('petugasMutu')) {
            $('#petugasMutu').val(defaultptgsMutu);
        }
        if (defaultDokterUptd && checkInputDefaultIsNull('DokterPJ')) {
            $('#DokterPJ').val(defaultDokterUptd);
        }
    }
    function checkInputDefaultIsNull(kode){
        var isSet = $('#'+kode+'').val();
        if(isSet==='' || isSet===null){return true;}
        return false;
    }
     function arrayRemoveByValue(arr, value) {
        for( var i = 0; i < arr.length; i++){
            if ( arr[i] === value) {
                arr.splice(i, 1);
                i--;
            }
        }
    }
    function setDataSkrinning(data){
        if(data){
            reaktif = false;    
            blmSkrining = false;
            cekal = false;
            $.each(data, function (index, value) {
                var str = value.NAMA_REF_SKRINNING;
                var metode = str.toLowerCase().replace(/\s/g, '');
                if (value.NILAI){
                    $('#hasil_'+metode+'').val(parseFloat(value.NILAI).toFixed(2));
                    colorForNilai = coloring('nilai', parseFloat(value.NILAI).toFixed(2));
                    if (colorForNilai){
                        $('#hasil_'+metode+'').css("background-color", colorForNilai);
                    }
                    
                }

                $('#kes_'+metode+'').val(setReactiveStatus(value.HASIL, value.IS_CEKAL));
                colorForKes = coloring('kesimpulan', setReactiveStatus(value.HASIL, value.IS_CEKAL));
                if (colorForKes){
                    $('#kes_'+metode+'').css("background-color", colorForKes);
                }
            });
        }else{
            reaktif = false;      
            blmSkrining = true;
            cekal = false;
        }

    }
    function setNotifHistorySkrinning(data){
        if(data){
            $('.notif-high-skrining').show();
            $('#title-high-skrining').html('Info High Skrining IMLTD');
            $('#text-high-skrining').html(data);
        }else{
            $('.notif-high-skrining').hide();
            $('#title-high-skrining,#text-high-skrining').empty();
        }
    }
    function coloring(type, value){
        if(type === 'nilai'){
            if(value >= 0.0 && value <= 0.49){
                return '#6cff6c';
            }else if(value >= 0.5 && value <= 0.79){
                return '#f2ff6c';
            }else if(value >= 0.8){
                return '#ff8585';
            }else{
                return null;
            }
        }else if (type === 'kesimpulan'){
            if (value === 'TIDAK REAKTIF'){
                return '#6cff6c';
            }else if(value === 'REAKTIF'){
                return '#ff8585';
            }else{
                return null;
            }
        }else if (type === 'goldar'){
            if (value === 'O'){
                return '#6cccff';
            }else if(value === 'A'){
                return '#f2ff6c';
            }else if(value === 'B'){
                return '#ff8585';
            }else if(value === 'AB'){
                return '#ffffff';
            }else{
                return null;
            }
        }else if(type === 'skriningantibodi'){
            if (value === 'NEGATIF'){
                skrinningAntibodi = false;
                return '#6cff6c';
            }else if(value === 'POSITIF'){
                skrinningAntibodi = true;
                return '#ff8585';
            }else{
                return null;
            }
        }else{
            return null;
        }
    }
    function isVerif(isVerif, click){
        if (click){
            if (isVerif){
                if(isVerif === '1'){
                     $('#btnVerif').removeClass( "btn-info" );
                     $('#verif').val('0');
                    $('.text-verif').html('Belum Terverifikasi');
                 }else{
                     $('#btnVerif').addClass( "btn-info" );
                     $('#verif').val('1');
                     $('.text-verif').html('Terverifikasi');
                 }
            }else{
                $('#btnVerif').addClass( "btn-info" );
                $('#verif').val('1');
                $('.text-verif').html('Terverifikasi');
            }
        }else{
            if(isVerif === '1'){
                 $('#btnVerif').addClass( "btn-info" );
                 $('.text-verif').html('Terverifikasi');
             }else{
                 $('#btnVerif').removeClass( "btn-info" );
                 $('.text-verif').html('Belum Terverifikasi');
             }
        }
      
    }
    function setDataDonorAftap(data){

        if (data){
            dt = data[0];

            $('#noKartuDonor').val(dt.NO_KARTU);
            $('#namaPendonor').val(dt.NAMA_PENDONOR);
            $('#jenisKelamin').val(dt.JENIS_KELAMIN);
            $('#tglLahir').val(dt.TGL_LAHIR);
            $('#umur').val(dt.UMUR);
            $('#bb').val(dt.BERAT_BADAN);
            $('#tb').val(dt.TINGGI_BADAN);
            $('#goldar').val(dt.GOLONGAN_DARAH);
            if (dt.GOLONGAN_DARAH) {
                const getBloodType = (data) => data.split('(')[0];
                colorForGoldar = coloring('goldar', getBloodType(dt.GOLONGAN_DARAH));
                if (colorForGoldar) {
                    $('#goldar').css("background-color", colorForGoldar);
                }
            }
            
          
            $('#sistole').val(dt.SISTOLE);
            $('#diastole').val(dt.DIASTOLE);
            if(dt.VOLUME_LAIN){
                let labelApheresis = '';

                if(dt.IS_APHERESIS == '1'){
                    labelApheresis = ' ml (apheresis)';
                }

                $('#volDarah').val(dt.VOLUME_LAIN + labelApheresis);

            }else if(dt.NAMA_VOLUME) {
                $('#volDarah').val(dt.NAMA_VOLUME);
            }
                 
            $('#jenisKantong').val(dt.JENIS_KANTONG); 
            $('#haemoglobin').val(dt.HB);
            $('#namaPasien').val(dt.NAMA_PASIEN);
            $('#rumahSakit').val(dt.NAMA_RS);
            $('#rmPasien').val(dt.NORM);
            $('#jenisDonor').val(dt.JENIS_DONOR);
            $('#peruntukan').val(dt.IS_LUAR_RS);
            if (dt.LOKASI_DONOR_DARAH){
                $('#lokasiDonor').val(dt.LOKASI_DONOR_DARAH);
            }else{
                $('#lokasiDonor').val(dt.LOKASI_DONOR);
            }
            
            if(blmSkrining){
               $('#cekal').val("BELUM DISKRINING");
            }else if (cekal && reaktif){
               $('#cekal').val("DICEKAL");
            }else if( (cekal == false) && reaktif){
               $('#cekal').val("REAKTIF (status cekal blm diaktifkan)");
            }
            else{
               $('#cekal').val("LOLOS SKRINING");
            }
            if(dt.CATATAN_PENDONOR){
                $('#catatanPendonor').val(dt.CATATAN_PENDONOR);
            }else{
                $('#catatanPendonor').val("");
            }
            if(dt.STATUS_WNI == '0'){
                $('#kewarganegraan').val('Warga Negara Indonesia');
            }else if(dt.STATUS_WNI == '1'){
                 $('#kewarganegraan').val('Warga Negara Asing');
            }else{
                 $('#kewarganegraan').val('');
            }
            if(dt.DONASI_KE){
                $('#donasiKe').val(dt.DONASI_KE);
            }else{ 
                $('#donasiKe').val("");
            }
            $('#merkKantongDarah').val(dt.MERK_KANTONG); 
            $('#infoAntiKoagulan').empty();
            if(dt.NAMA_ANTIKOAGULAN){
                $('#infoAntiKoagulan').text(dt.NAMA_ANTIKOAGULAN); 
            }
            $('#noLotKantongDarah').val(dt.NO_LOT_KANTONG);
            $('#infoKadaluarsaLotKantong').empty();
            if(dt.TGL_ED_KANTONG){
                 $('#infoKadaluarsaLotKantong').text('ED:'+dt.TGL_ED_KANTONG); 
            }
            if(dt.BERAT_KANTONG_DRH_MERAH){
                $('#beratKantongDarahMerah').val(dt.BERAT_KANTONG_DRH_MERAH);
            }else{
                $('#beratKantongDarahMerah').val('');
            }
            if(dt.BERAT_KANTONG_TROMBOSIT){
                $('#beratKantongTrombosit').val(dt.BERAT_KANTONG_TROMBOSIT);
            }else{
                $('#beratKantongTrombosit').val('');
            }
            if(dt.BERAT_KANTONG_PLASMA){
                $('#beratKantongPlasma').val(dt.BERAT_KANTONG_PLASMA);
            }else{
                $('#beratKantongPlasma').val('');
            }
           

        }
    }
    function setkesSampleSkrining(data){
        if (data){
             dt = data[0];
            $('#sumberSample').val(dt.KESIMPULAN);
        }
    }
    function setDataRiwayatSkriningAntibodi(data){
        if (data){
            dt = data[0];
            $('#riwayatSkriningAntibodi').val(dt.RIWAYAT_SKRINING);          
            colorFoSkriningAntibodi = coloring('skriningantibodi', dt.RIWAYAT_SKRINING);
            if (colorFoSkriningAntibodi){
                $('#riwayatSkriningAntibodi').css("background-color", colorFoSkriningAntibodi);
            }
        }
    }
    function setDataKonfirmDarahAntibodi(data){
        if (data){
            dt = data[0];
            $('#antiA').val(dt.ANTIA_TEXT);
            $('#antiB').val(dt.ANTIB_TEXT);
            $('#antiD').val(dt.ANTID_TEXT);
            $('#rhctrl').val(dt.RHCTRL_TEXT);
            $('#cella1').val(dt.CELLA1_TEXT);
            $('#cellb').val(dt.CELLB_TEXT);
            $('#s1').val(dt.S1_TEXT);
            $('#s2').val(dt.S2_TEXT);
            $('#goldarah').val(dt.KES_GOLDAR);
            $('#darahrhesus').val(dt.KES_RHESUS);
            colorForGoldar = coloring('goldar', dt.KES_GOLDAR);
            if (colorForGoldar){
                $('#goldarah').css("background-color", colorForGoldar);
            }
        }
    }
    function setDataKirimKomponenProductRelease(data, donor){
        let dtdonor = donor[0];
           if(dtdonor.BERAT_KANTONG_DRH_MERAH){
                $('#beratKantongDarahMerah').val(dtdonor.BERAT_KANTONG_DRH_MERAH);
            }else{
                $('#beratKantongDarahMerah').val('');
            }
            if(dtdonor.BERAT_KANTONG_TROMBOSIT){
                $('#beratKantongTrombosit').val(dtdonor.BERAT_KANTONG_TROMBOSIT);
            }else{
                $('#beratKantongTrombosit').val('');
            }
            if(dtdonor.BERAT_KANTONG_PLASMA){
                $('#beratKantongPlasma').val(dtdonor.BERAT_KANTONG_PLASMA);
            }else{
                $('#beratKantongPlasma').val('');
            }
        
        if (data){
            $.each(data, function (index, value) {
                formBuilder();
                i = index+1;
                $('#field'+i+'').val(i);
                $('#beratJenis'+i+'').val(value.BERAT_JENIS_DARAH);
                $('#beratKantong'+i+'').val(value.BERAT_KANTONG);
                $('#idTransaksi'+i+'').val(value.DTKLDU_ID);
                $('#noBarcode'+i+'').val(value.DTKLDU_KODE_LABU);
                $('#noKantong'+i+'').val(value.TPLD_KODE_FISIK);
                $('#tglAftap'+i+'').val(value.TGL_PENERIMAAN);
                if (value.TPLD_DURASI_AFTAP){
                   $('#durasiAftap'+i+'').val(value.TPLD_DURASI_AFTAP+' mnt');
                } 
                if(value.KODE_JENIS_DARAH == '2' || value.KODE_JENIS_DARAH == '3'){ //cek TC /FFP < 8 JAM
                    let tglAftap = moment(value.TGL_PENERIMAAN, 'DD-MM-YYYY HH:mm');
                    let tglOlah = moment(value.TGL_OLAH_DARAH, 'DD-MM-YYYY HH:mm');
                    let diffHours = Math.abs(tglOlah.diff(tglAftap, 'hours')); //
                    if (diffHours > 8){
                       $('#tglAftap'+i+'').css('border', '2px solid red');
                       $('#tglOlah'+i+'').css('border', '2px solid red');
                       warningWaktuOlahTCFFP = true;    
                       warningWaktuOlahTCFFPData.push(value.DTKLDU_KODE_LABU);
                    }else{
                        $('#tglAftap'+i+'').css('border', '');
                        $('#tglOlah'+i+'').css('border', '');
                    }
                } 
                     
                $('#tglOlah'+i+'').val(value.TGL_OLAH_DARAH);
                $('#tglRelease'+i+'').val(value.TGL_RELEASE);
                $('#kompDarah'+i+'').val(value.RJDRH_NAMA);
                $('#vol'+i+'').val(value.DTKLDU_VOLUME_VERIF);                
                if(value.JENIS_KOMP_BERAT_KANTONG){
                    $('#jenisKompberatKantong'+i+'').val(value.JENIS_KOMP_BERAT_KANTONG);
                    let beratJenis = parseFloat(value.BERAT_JENIS_DARAH);
                    let beratKantong = parseFloat( value.BERAT_KANTONG);
                    let jenisKompberatKantong = value.JENIS_KOMP_BERAT_KANTONG;
                    let defaultBeratKantong  = null;
                    if(defaultBeratKantong == null){
                        if(jenisKompberatKantong == '1'){
                            defaultBeratKantong = dtdonor.BERAT_KANTONG_DRH_MERAH;
                        }else if(jenisKompberatKantong == '2'){
                            defaultBeratKantong = dtdonor.BERAT_KANTONG_TROMBOSIT;
                        }else if(jenisKompberatKantong == '3'){
                            defaultBeratKantong = dtdonor.BERAT_KANTONG_PLASMA;
                        }
                        // cek apakah ada pergantian kantong spesifik
                        if(beratKantong){
                            defaultBeratKantong = beratKantong;
                        }
                    }
                    // check jika ada default value
                    if(defaultBeratKantong){
                        if(value.DTKLDU_VOLUME_VERIF){                            
                            converterBeratTotal(i, parseInt(defaultBeratKantong), beratJenis);   
                        }
                    }
                }
                (value.DTKLDU_IS_PERIKSA_FISIK === "1") ? $('#periksaFisik'+i+'').prop('checked',true) : $('#periksaFisik'+i+'').prop('checked',false);
                $('#ket'+i+'').val(value.DTKLDU_KET_RELEASE);
                if (value.REF_ALASAN_RALS_KODE_RELEASE){
                    $('#slctket'+i+'').val(value.REF_ALASAN_RALS_KODE_RELEASE).trigger('change');
                }
                if (value.DTKLDU_JENIS_RELEASE){
                    $('#slctstatus'+i+'').val(value.DTKLDU_JENIS_RELEASE).trigger('change');
                    $('#status'+i+'').val(value.DTKLDU_JENIS_RELEASE);
                    setDisableCetak(value.DTKLDU_JENIS_RELEASE,i);
                }
                if (i==1){

                    $('#petugasRelease').val(value.DTKLDU_USER_RELEASE).trigger('change');
                    $('#petugasPengecek').val(value.DTKLDU_USER_CEK).trigger('change');
                    $('#petugasMutu').val(value.DTKLDU_USER_MUTU).trigger('change');
                    if(value.DTKLDU_USER_DOKTER){
                        $('#DokterPJ').val(value.DTKLDU_USER_DOKTER).trigger('change');
                    }else{
                        $('#DokterPJ').val('').trigger('change');
                    }
                   
                    $('#verif').val(value.DTKLDU_ISVERIF).trigger('change');
                    isVerif(value.DTKLDU_ISVERIF, false);
                }
                if(value.KODE_JENIS_DARAH === '3' || value.KODE_JENIS_DARAH ==='G'){
                    $('#forFractionation'+i+'').prop("disabled", false);
                }else{
                    $('#forFractionation'+i+'').prop("disabled", true);
                }
                (value.IS_FOR_FRACTIONATION === "1") ? $('#forFractionation'+i+'').prop('checked',true) : $('#forFractionation'+i+'').prop('checked',false);

            });
        }else{
           formCount = 0;
            formBuilder();
            $('#petugasRelease').val('').trigger('change');
            $('#petugasPengecek').val('').trigger('change');
            $('#petugasMutu').val('').trigger('change');
            $('#verif').val('').trigger('change');
            isVerif(0, false);
        }
    }
    function setReactiveStatus(isReaktif,isCekal){
        if(isCekal === '1'){cekal = true;}
        if(isReaktif==='0'){
            return 'TIDAK REAKTIF';
        }else{ 
            reaktif = true;         
            return 'REAKTIF';
        }
    }
    function setDisableCetak(data,id){
        if(data === '3'){ 
            $('#cetak'+id+'').prop('disabled', true);
        }else{
            $('#cetak'+id+'').prop('disabled', false);
        }
        
    }

    function selectBuilder(name, id, classes, option){
        return '<select class="'+classes+'" name="'+name+'" id="'+id+'" disabled="">'+option+'</select>';
    }
    function formBuilder(){
        formCount++;
        var newfield = '';
        newfield += '<tr id="field'+formCount+'" class="center" ><td class="hasBorder" >'+formCount+'</td>';
        newfield += '<td class="center"><input type="hidden" id="indexItem'+formCount+'" name="indexItem['+formCount+']" class="input-medium " value="'+formCount+'"/><input type="hidden" id="idTransaksi'+formCount+'" name="idTransaksi['+formCount+']" class="input-medium show-data" /><input type="text" id="noBarcode'+formCount+'" name="noBarcode['+formCount+']" class="input-medium show-data" readonly=""/><input type="hidden" id="beratJenis'+formCount+'" name="beratJenis['+formCount+']" class="input-medium show-data" readonly=""/> <input type="hidden" id="beratKantong'+formCount+'" name="beratKantong['+formCount+']" class="input-medium show-data" readonly=""/> <input type="hidden" id="jenisKompberatKantong'+formCount+'" name="jenisKompberatKantong['+formCount+']" class="input-medium show-data" readonly=""/>  </td>';
        newfield += '<td class="center"><input type="text" id="noKantong'+formCount+'" name="noKantong['+formCount+']" class="input-medium show-data" readonly=""/></td>';
        newfield += '<td class="center"><input type="text" id="tglAftap'+formCount+'" name="tglAftap['+formCount+']" class="input-moderate show-data" readonly=""/></td>';
        newfield += '<td class="center"><input type="text" id="durasiAftap'+formCount+'" name="durasiAftap['+formCount+']" class="input-medium show-data" readonly=""/></td>';
        newfield += '<td class="center"><input type="text" id="tglOlah'+formCount+'" name="tglOlah['+formCount+']" class="input-moderate show-data" readonly=""/></td>';
        newfield += '<td class="center"><input type="text" id="tglRelease'+formCount+'" name="tglRelease['+formCount+']" class="input-moderate show-data" readonly=""/></td>';
        newfield += '<td class="center"><input type="text" id="kompDarah'+formCount+'" name="kompDarah['+formCount+']" class="input-medium show-data" readonly=""/></td>';
        newfield += '<td class="center"><input type="number" id="berat'+formCount+'" name="berat['+formCount+']" class="input-medium show-data converterVolume" readonly=""  data-index="'+formCount+'"/></td>';
        newfield += '<td class="center"><input type="number" id="vol'+formCount+'" name="vol['+formCount+']" class="input-medium show-data converterBeratTotal" readonly=""  data-index="'+formCount+'"/></td>';
        newfield += '<td class="center"><input type="checkbox" id="periksaFisik'+formCount+'" name="periksaFisik['+formCount+']" class="input-mini show-data" /></td>';

        newfield += '<td class="center">'+selectBuilder('slctstatus['+formCount+']','slctstatus'+formCount+'',  'input-moderate show-data check-status', option )+'';
        newfield += '<td class="center"><input type="checkbox" id="forFractionation'+formCount+'" name="forFractionation['+formCount+']" class="input-mini show-data" /></td>';

        newfield += '<input type="hidden" name="status['+formCount+']" id="status'+formCount+'" class="input-mini" value=""></td>';
        newfield += '<td class="center">'+selectBuilder('slctket['+formCount+']','slctket'+formCount+'',  'input-medium show-data ketRelease', optionKetRelease )+'';
        newfield += '<input type="hidden" name="ket['+formCount+']" id="ket'+formCount+'" class="input-mini" value=""></td>';
        // newfield += '<td class="center"><input type="text" id="ket'+formCount+'" name="ket['+formCount+']" class="input-medium show-data" readonly=""/></td>';
        newfield += '<td class="center"><input type="checkbox" id="cetak'+formCount+'" name="cetak['+formCount+']" class="input-mini show-data print" data-index="'+formCount+'"/></td></tr>';
        if (formCount===1){
            $('#det_komponen_product_release').html(newfield);
        }else{
            var index = formCount-1;
            $('#field'+index+'').after(newfield);
        }
    }
   
    function cetaklabelKomponen(data){
        if(data){
             $.ajax({
                url: "<?php echo site_url('uptd/cetak_ulang_barcode_komponen/cetakLabelKecil'); ?>",
                type: 'post',
                dataType: 'json',
                data: {
                    arrBarcodeKantongDarah: data
                },
                beforeSend: function () {
                    $("#loading").modal('show');
                },
                success: function (response) {
                    if (response.status) {
                        bootbox.alert(response.msg);
                    } else {
                        bootbox.alert(response.msg);
                    }
                },
                error: function () {
                    bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan silakan hubungi administrator.");
                },
                complete: function () {
                    $("#loading").modal('hide');
                }
            });
        }
    }
    function cetaklabel(data){
        if(data){
            $.ajax({
                url: "<?php echo site_url('uptd/trans_product_release/cetakLabel'); ?>",
                type: 'post',
                dataType: 'json',
                data: {
                    arrBarcodeKantongDarah: data
                },
                beforeSend: function () {
                    $("#loading").modal('show');
                },
                success: function (response) {
                    if (response.status) {
                        bootbox.alert(response.msg);
                    } else {
                        bootbox.alert(response.msg);
                    }
                },
                error: function () {
                    bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan silakan hubungi administrator.");
                },
                complete: function () {
                    $("#loading").modal('hide');
                }
            });
        }
    }
    function getExcelFile(data){
        var url = "<?php echo site_url('uptd/trans_product_release/load_data_excel') ?>";
        $.fileDownload(url, {
            preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
            failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>",


            httpMethod: "POST",
            data: {kumpulanBarcode:data.toString()}
        });
        return false;
    }
    function converterVolume(index, BeratKantong, BeratJenis) {
        let beratTotal = parseInt($('#berat' + index).val());
        if(beratTotal < BeratKantong){
            bootbox.alert('Berat total tidak boleh kurang dari berat kosong kantong '+BeratKantong+' gr');
            $('#berat' + index).val('');
            return false;
        }
        if(beratTotal == BeratKantong){
            bootbox.alert('Anda yakin dari berat total komponen = berat kosong kantong '+BeratKantong+' gr ?');
            $('#berat' + index).val('');
            return false;
        }
        if(BeratKantong&& !isNaN(beratTotal)){       
            // console.log('beratTotal '+ beratTotal+' - BeratKantong'+BeratKantong+ ' ='+(beratTotal-BeratKantong))
            // console.log('bagi '+ (beratTotal-BeratKantong)/BeratJenis)
            let volume = Math.round((beratTotal - BeratKantong) / BeratJenis);
            $('#vol' + index).val(volume);
           
        }else{
            bootbox.alert('Fungsi ini digunakan untuk data yang dilengkapi jenis kantong');
            $('#berat' + index).val('');
        }
    }

    function converterBeratTotal(index, BeratKantong, BeratJenis) {
        let volume = parseInt($('#vol' + index).val());
        if (BeratKantong && !isNaN(volume)) {
            let beratTotal = Math.round((volume * BeratJenis) + BeratKantong);
            $('#berat' + index).val(beratTotal);
        } else {
            bootbox.alert('Mohon lengkapi data berat kantong komponen atau jenis kantong.');
            $('#vol' + index).val('');
        }
    }
</script>
