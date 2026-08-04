<!--part css-->
<style>
    /**********************
    * Styles for DataTable
    **********************/
    .ui-widget-header {
        font-weight: normal;
    }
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
    .modal-large{
        width: 80%;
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
    #tableListPenerimaanLabuDarah tr {
        background-color: #fff;
    }
    #tableListPenerimaanLabuDarah tr.checked {
        background-color: #9bdfed !important; 
    }
    #listHasil th{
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
    .reactive{background-color: #DE9090!important;}
    #tableListPenerimaanLabuDarah td{ cursor: pointer; }
    #tableListKonfirm td{ cursor: pointer; }
    #btnCetak { cursor: pointer; }
    
    .input-prepend .left-col {
        width: 120px;
        margin-bottom: 2px;
        text-align: left;
    }
</style>


<!--part loading-->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
    </div>
</div>
<!--part cari skrinning-->
<div id="modalCari" class=" modal hide fade modal-center modal-large" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-header btn-info">
        <button class="close " type="button" data-dismiss="modal" aria-hidden="true"><i class="icon-remove icon-white"></i></button>
        <h4 id="myModalLabel"  style="color: white;">PENCARIAN BARCODE</h4>
    </div>
    <div class="modal-body">
        <div class="row-fluid well">
            <form id="formListSkrinning" method="POST">
            <div class="span6">
                <table>
                    <tr>
                        <td><label><input type="checkbox" id="cbxListTglSkrinning" />&nbsp;Tanggal</label></td>
                        <td>
                            <div class="input-append date tgl">
                                <input type="text" id="inputListTglAwal" name="inputListTglAwal" class="input-mini" data-format="dd-MM-yyyy"/>
                                <span class="add-on"><i data-date-icon="icon-calendar" class="icon-calendar"></i></span>
                            </div> &nbsp;s/d
                            <div class="input-append date tgl">
                                <input type="text" id="inputListTglAkhir" name="inputListTglAkhir" class="input-mini" data-format="dd-MM-yyyy"/>
                                <span class="add-on"><i data-date-icon="icon-calendar" class="icon-calendar"></i></span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="cbxListNoKantongDonor"><input type="checkbox" id="cbxListNoKantongDonor" />&nbsp;No. Barcode</label></td>
                        <td><input type="text" id="inputListNoBarcode" name="inputListNoBarcode" class="input-large"/></td>
                    </tr>
                    <tr>
                        <td><label for="cbxListNoKartuDonor"><input type="checkbox" id="cbxListNoKartuDonor" />&nbsp;No.Kartu Donor</label></td>
                        <td><input type="text" id="inputListNoKartuDonor" name="inputListNoKartuDonor" class="input-large"/></td>
                    </tr>
                </table>
            </div>
            <div class="span6">
                <table>
                    <tr>
                        <td><label for="cbxListNamaDonor"><input type="checkbox" id="cbxListNamaDonor" />&nbsp;Nama Donor</label></td>
                        <td><input type="text" id="inputListNamaDonor" name="inputListNamaDonor" class="input-large"/></td>
                    </tr>
                    <tr>
                        <td><label for="cbxListAlamatDonor"><input type="checkbox" id="cbxListAlamatDonor" />&nbsp;Alamat</label></td>
                        <td><input type="text" id="inputListAlamatDonor" name="inputListAlamatDonor" class="input-large"/></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>
                            <div class="btn-group">
                                <button type="button" id="btnListRefresh" class="btn btn-success"><i class="icon-white icon-refresh"></i>Reresh</button>
                                <button type="button" id="btnListCari" class="btn btn-info"><i class="icon-white icon-search"></i>Cari</button>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
        </form>
        </div>
        <div class="row-fluid">
        <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
            <table id="tableListPenerimaanLabuDarah" class="table table-hover" >
                <thead>
                    <tr>
                        <th>No.</th>                        
                        <th>No. Barcode</th>
                        <th>No. Kantong</th>
                        <th>Nama Pendonor</th>
                        <th>Tanggal Penerimaan</th>     
                        <th>Komponen</th>                     
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
    </div>
    <div class="modal-footer">
        <button id="btnMasukkanData" class="btn btn-primary" ><i class="icon-white icon-plus"></i>Masukkan Data</button>
        <button class="btn" data-dismiss="modal" aria-hidden="true"><i class=" icon-remove"></i>Tutup</button>
    </div>
</div>
<!--part cari list konfirm-->
<div id="modalCariList" class=" modal hide fade modal-center modal-large" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-header btn-info">
        <button class="close " type="button" data-dismiss="modal" aria-hidden="true"><i class="icon-remove icon-white"></i></button>
        <h4 id="myModalLabel"  style="color: white;">PENCARIAN DATA KONFIRM GOLDAR DAN SKRINNING ANTIBODI DONOR</h4>
    </div>
    <div class="modal-body">
        <div class="row-fluid">
            <form id="formListKonfirm" method="POST" class="form-inline">
            <!-- <div class="span6">
                <table>
                    <tr>
                        <td><label ><input type="checkbox" id="cbxListTglPeriksa" />&nbsp;Tgl Pemeriksaan</label></td>
                        <td>
                            <div class="input-append date tgl">
                                <input type="text" id="inputTglAwalPeriksa" name="inputTglAwalPeriksa" class="input-mini" data-format="dd-MM-yyyy"/>
                                <span class="add-on"><i data-date-icon="icon-calendar" class="icon-calendar"></i></span>
                            </div> &nbsp;s/d
                            <div class="input-append date tgl">
                                <input type="text" id="inputTglAkhirPeriksa" name="inputTglAkhirPeriksa" class="input-mini" data-format="dd-MM-yyyy"/>
                                <span class="add-on"><i data-date-icon="icon-calendar" class="icon-calendar"></i></span>
                            </div>
                        </td>
                    </tr>
                  
               
                </table>
            </div>
            <div class="span4">
                <table>
                  <tr>
                        <td><label ><input type="checkbox" id="cbxNoRegister" />&nbsp;No. Register</label></td>
                        <td><input type="text" id="noRegister" name="noRegister" class="input-large"/></td>
                    </tr>
                    
                </table>
            </div>
             <div class="span2">
                <table>
                 
                    <tr>
                        <td></td>
                        <td>
                            <div class="btn-group">
                                <button type="button" id="btnRefreshListKonfirm" class="btn btn-success"><i class="icon-white icon-refresh"></i>Reresh</button>
                                <button type="button" id="btnCariListKonfirm" class="btn btn-info"><i class="icon-white icon-search"></i>Cari</button>
                            </div>
                        </td>
                    </tr>
                </table>
            </div> -->

                <div class="inputContainer">
                    <input type="checkbox" id="cbxListTglPeriksa">
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputTglAwalPeriksa">Tgl Pemeriksaan</label>
                        </span>
                        <div class="input-append date tgl">
                            <input type="text" id="inputTglAwalPeriksa" name="inputTglAwalPeriksa" class="input-mini" data-format="dd-MM-yyyy">
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                            </span>
                        </div>
                    </div>
                    <span>s/d</span>
                    <div class="input-append date tgl" style="margin-top: -1px;">
                        <input type="text" id="inputTglAkhirPeriksa" name="inputTglAkhirPeriksa" class="input-mini" data-format="dd-MM-yyyy"/>
                        <span class="add-on">
                            <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                        </span>
                    </div>
                </div>

                <div class="inputContainer">
                    <input type="checkbox" id="cbxNoRegister">
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="noRegister">No. Register</label>
                        </span>
                        <input type="text" id="noRegister" name="noRegister">
                    </div>
                </div>
                <div class="inputContainer">
                    <input type="checkbox" id="cbxNoBarcodeCari">
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="noBarcodeCari">No. Barcode Kantong</label>
                        </span>
                        <input id="noBarcodeCari" type="text" name="noBarcodeCari">
                    </div>
                </div>
                <div class="inputContainer">                        
                    <div class="btn-group" style="margin-left: 16px;">
                        <button type="button" id="btnRefreshListKonfirm" class="btn btn-success"><i class="icon-white icon-refresh"></i>Reresh</button>
                        <button type="button" id="btnCariListKonfirm" class="btn btn-info"><i class="icon-white icon-search"></i>Cari</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="row-fluid well">
            <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
                <table id="tableListKonfirm" class="table table-hover" >
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>No. Register</th>
                            <th>Tgl&Jam Pemeriksaan</th> 
                            <th>Diperiksa</th>
                            <th>Dicek</th> 
                            <th>Final</th>
                            <th>Jumlah Item</th> 
                            <th>Keterangan</th>                        
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button class="btn" data-dismiss="modal" aria-hidden="true"><i class=" icon-remove"></i>Tutup</button>
    </div>
</div>
<!-- Part modal batal transakasi -->
<div id="modalBatalTransaksi" class="modal hide fade modal-center " tabindex="-1" role="dialog" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlPencarianLabel"><span id="judulWo">Form Batal Transaksi</span></h3>
    </div>
    <div class="modal-body">
        <div class="row-fluid well">
            <form id="frmBatalTransaksi" method="POST" action="#">
                <select id="refBatalTransaksi" name="refBatalTransaksi" style="width: 98%">
                    <?php
                        foreach ($refAlasanBatal->result() as $row) {
                            echo '<option value="'.$row->rals_kode.'">'.$row->rals_nama.'</option>';
                        }
                    ?>                    
                </select>
                <input type="hidden" name="inputHiddenIdTransaksi" id="inputHiddenIdTransaksi" value="">
                <textarea id="inputAlasanBatalTransaksi" name="inputAlasanBatalTransaksi" rows="4" style="width: 98%" placeholder="Masukkan alasan batal"></textarea>
            </form>
        </div>
    </div>
    <div class="modal-footer">
        <button id="btnSimpanBatalTransaksi" class="btn btn-success"><i class="fa fa-save"></i>  Simpan</button>
        <button id="btnCloseTransaksi" class="btn btn-danger" data-dismiss="modal" aria-hidden="true"><i class="fa fa-times"></i> Tutup</button>
    </div>
</div>
<!--part default nilai-->
<div id="modalDefaultNilai" class=" modal hide fade modal-center" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-header btn-info">
        <button class="close " type="button" data-dismiss="modal" aria-hidden="true"><i class="icon-remove icon-white"></i></button>
        <h4 id="myModalLabel" style="color: white;">Pengaturan Nilai <i>Default</i></h4>
    </div>
    <div class="modal-body">
        <div class="row-fluid">
          <form id="frmSetDefaultVal" method="POST" action="#" class="form-inline">
            <table style="width: 100%;">
                <tbody>
                    <tr>
                        <td><label >Default Alat</label></td>
                        <td>
                             <select id="inputDefaultAlatKonfDarah" name="inputDefaultAlatKonfDarah"  style="width: 210px;">
                                <?php
                                if($dropdown_alat_uptd != false):
                                foreach ($dropdown_alat_uptd->result() as $row) {
                                    echo '<option value="'.$row->kode.'">'.$row->nama.'</option>';
                                }
                                endif;
                                ?>
                            </select>
                        </td>
                     
                    </tr>
                    <tr>
                        <td><label >No Lot Reagensia</label></td>
                        <td>
                            <div class="input-append ">
                                <input id="reagensiaDefaultKonfDarah" type="text" name="reagensiaDefaultKonfDarah" class="input-large" placeholder="No Lot" style="width: 200px;">
                            </div> 
                            
                        </td>
                        
                    </tr>
                    <tr>
                        <td><label >Tgl Exp Reagensia</label></td>
                        <td>
           
                             <div class="input-append date tgl-normal">
                                <input type="text" id="inputTanggalReagensiaKonfDarah" class="input-date date-masked input-large" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalReagensiaKonfDarah" data-placement="bottom" placeholder="Exp Date" style="width: 175px;">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </td>
                        
                    </tr>
                    <tr>
                        <td><label>Diperiksa Oleh</label></td>
                        <td >
                            <select  id="selectDiperiksaOlehPtgsKonfDarah" name="selectDiperiksaOlehPtgsKonfDarah" class="input-large">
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
                          <td><label>Dicek Oleh</label></td>
                        <td >
                             <select  id="selectDiCekOlehPtgsKonfDarah" name="selectDiCekOlehPtgsKonfDarah"  class="input-large">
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
                          
                </tbody>
            </table>
        </form>
        </div>
    </div>
    <div class="modal-footer">
         <button id="btnSimpanSetDefaultVal" class="btn btn-success"><i class="fa fa-lg fa-save"></i> Simpan</button>
        <button class="btn" data-dismiss="modal" aria-hidden="true"><i class=" icon-remove"></i>Tutup</button>
    </div>
</div>


<!--part transaksi-->
<div class="row-fluid">
    <span class="blinker right"><?php echo $kodeMapping['title_menu'] ?></span>
</div>
<br>
<div class="row-fluid">
    <div class="btn-group">
        <button type="button" id="btnModalCariList" class="btn btn-info"><i class="icon-white icon-search"></i>Cari</button>
        <button type="button" id="btnTambah" class="btn btn-primary"><i class="icon-white icon-plus"></i>Tambah</button>
        <button type="button" id="btnSimpan" class="btn btn-success" disabled=""><i class="icon-white fa fa-floppy-o"></i>Simpan</button>
        <button type="button" id="btnBatalSimpan" class="btn btn-warning" disabled=""><i class="icon-white icon-remove"></i>Batal Simpan</button>
        <button type="button" id="btnUbah" class="btn btn-warning"  disabled=""><i class="icon-white icon-edit"></i>Ubah</button>
        <button type="button" id="btnBatal" class="btn btn-danger" disabled=""><i class="icon-white icon-remove"></i>Batal Transaksi</button>
        <button type="button" id="btnCetak" class="btn btn-primary"  disabled="" data-toggle="tooltip" data-placement="bottom" title="Untuk mencetak, data harus sudah final, finalisasi datamu"><i class="icon-white icon-print"></i>Cetak</button>
        <button type="button" id="btnShowSetDefaultVal" class="btn btn-info"><i class="icon-white icon-cog"></i>Pengaturan Nilai  <i>Default</i></button>
    </div>
</div>

<div class="row-fluid well" style="margin-top: 15px;margin-bottom: 15px;width: 120%;    margin-left: -10%;">
     <form id="formKonfirmDarah" method="POST">
    <div class="row-fluid">
             <div class=" ui-corner-all ui-helper-clearfix">
            <div class="span6">
                <table>
   
                    <tr>
                        <td><label >Tanggal & Jam Pemeriksaan</label></td>
                        <td>
                            <input type="hidden" name="kodeTransKonfirmDarah" id="kodeTransKonfirmDarah" class="input-large"/>
                            <div id="datePeriksa" class="input-append date">
                                <input type="text" id="inputDatetimePeriksa" name="inputDatetimePeriksa" class="input-large" data-format="dd-MM-yyyy hh:ii" readonly=""  style="width: 273px;"/>
                                <span class="add-on"><i data-date-icon="icon-calendar" class="icon-calendar"></i></span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><label >No. Registrasi Pemeriksaan</label></td>
                        <td><input type="text" id="inputNoRegister" name="inputNoRegister" class="input-medium" readonly=""  style="width: 300px;"/></td>
                    </tr>
                    <tr>
                        <td><label>Diperiksa Oleh</label></td>
                        <td >
                            <select  id="diperiksaOlehPtgs" name="diperiksaOlehPtgs" class="input-medium">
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
                          <td><label>Dicek Oleh</label></td>
                        <td >
                             <select  id="diCekOlehPtgs" name="diCekOlehPtgs"  class="input-medium">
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
                        <td><label >Nama Alat</label></td>
                        <td>
                             <select id="inputAlat" name="inputAlat"  class="input-medium" >
                                <?php
                                if($dropdown_alat_uptd != false):
                                foreach ($dropdown_alat_uptd->result() as $row) {
                                    echo '<option value="'.$row->kode.'">'.$row->nama.'</option>';
                                }
                                endif;
                                ?>
                            </select>

                        </td>
                    </tr>
                    <tr>
                        <td><label >No. Lot Reagensia</label></td>
                        <td><input type="text" id="inputNoLot" name="inputNoLot" class="input-medium" style="width: 300px;"/></td>
                    </tr>
                    <tr>
                        <td><label >Tgl. Exp. Reagensia</label></td>
                        <td>  <div class="input-append date tgl-normal">
                                <input type="text" id="inputExpReagensia" class="input-date date-masked input-large" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="inputExpReagensia" data-placement="bottom" placeholder="Exp Date"  style="width: 273px;">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                          
                        </td>
                    </tr>
                    <tr>
                        <td><strong >Data sudah final?</strong></td>
                        <td><input type="checkbox" id="cbxDataFinal" name="cbxDataFinal" class="input-medium" value="1" />&nbsp; iya</td>
                    </tr>
                </table>
            </div>
            
                  
               
         </div>
    </div>
    <div class="row-fluid wrapper-judul" style="margin-top: 15px;margin-bottom: 15px;">
         <div class="span9">
              <h4 class="judul">DATA KONFIRMASI GOLONGAN DARAH & SKRINNING ANTIBODI DONOR</h4>
            </div>
            <div class="span3">
                <div class="btn-group right" style="margin-top: 6px; ">
                    <button type="button" id="btnModalCari" class="btn btn-info" disabled><i class="icon-white icon-search"></i>Cari Barcode</button>
                    <button type="button" id="btnAddForm" class="btn btn-primary" disabled><i class="icon-white icon-plus"></i>Tambah</button>
                    <button type="button" id="btnRemoveForm" class="btn btn-warning" disabled><i class="icon-white icon-minus"></i> Hapus</button>
                </div>
            </div>
        
    </div>
    <div class="row-fluid">
        <div class=" ui-corner-all ui-helper-clearfix">
           <div class="span12">
                <table  id="listHasil">
                <thead style="width: 100%;">
                    <tr>
                    <th class="center" style=" width:50px;"><label >No</label></th>
                    <th class="center" style="width: 120px;"><label >No Barcode</label></th>
                    <th class="center" style="width: 120px;"><label >No Kantong</label></th>
                    <th class="center" style="width: 120px;"><label >Riwayat Skrining Antibodi</label></th>
                    <th class="center" style="width: 80px;"><label >Anti A</label></th>
                    <th class="center" style="width: 80px;"><label >Anti B</label></th>
                    <th class="center" style="width: 80px;"><label >Anti D</label></th>
                    <th class="center" style="width: 80px;"><label >RH CTRL</label></th>
                    <th class="center" style="width: 80px;"><label >Cell A1</label></th>
                    <th class="center" style="width: 80px;"><label >Cell B</label></th>
                    <th class="center" style="width: 80px;"><label >S1</label></th>
                    <th class="center" style="width: 80px;"><label >S2</label></th>
                    <th class="center" style="width: 80px;"><label >S3</label></th>
                    <th class="center" style="width: 80px;"><label >Anti C</label></th>
                    <th class="center" style="width: 80px;"><label >Anti c</label></th>
                    <th class="center" style="width: 80px;"><label >Anti E</label></th>
                    <th class="center" style="width: 80px;"><label >Anti e</label></th>
                    <th class="center" style="width: 80px;"><label >Anti K</label></th>
                    <th class="center" style="width: 120px;"><label >Kesimpulan Gol.Darah</label></th>
                    <th class="center" style="width: 120px;"><label >Kesimpulan Rhesus</label></th>
                    <th class="center" style="width: 120px;"><label >Kesimpulan Skrining Antibodi</label></th>
                    <th class="center" style=" width:50px;"><label >Aksi</label></th>
                    </tr>
                    
                </thead>   
                <tbody id="fieldForm">
                </tbody>
                   
                </table>
            </div>

        </div>
    </div>
    </form>
</div>



<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global_pelayanan.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>
<script>
// Declaration
    var optionKomponen = '<option value="">...</option><?php if($refUjiGoldar){foreach ($refUjiGoldar->result() as $row) {echo '<option value="'.$row->id.'">'.$row->text.'</option>';}}?>';
    var optionkesimpulan = '<option value="">...</option><option value="1">Positif</option><option value="0">Negatif</option>';
    var optiondarah = ''+jsonToOptions(<?php echo jsonGolonganDarah(TRUE); ?>, "")+'';
    //default value
    var defaultReagensia = '<?php echo $this->session->userdata('defaultReagensiaKonfDarah'); ?>';
    var defaultTanggalReagensia = '<?php echo $this->session->userdata('defaultTanggalReagensiaKonfDarah'); ?>';
    var defaultAlat = '<?php echo $this->session->userdata('defaultAlatKonfDarah'); ?>';
    var defaultDiperiksaOleh = '<?php echo $this->session->userdata('defaultDiperiksaOlehKonfDarah'); ?>';
    var defaultDicekOleh = '<?php echo $this->session->userdata('defaultDicekOlehKonfDarah'); ?>'; 
    var formCount=0; 
    var $tableListPenerimaanLabuDarah = ''; var $tableListKonfirm = ''; var arrayMasukkanData = new Array();
  
// Onload Function
   $(document).ready(function () {
        $('.tgl-normal').datetimepicker({
            language: 'en',
            autoclose: true,
            format: 'dd-MM-yyyy',
            pickTime: false,
            autoclose: true
        });
        $('.tgl ').datetimepicker({
            language: 'en',
            autoclose: true,
            format: 'dd-MM-yyyy',
            endDate: new Date(),
            pickTime: false,
            autoclose: true
        });
        $('#datePeriksa').datetimepicker({
            language: 'en',
            autoclose: true,
            format: 'dd-MM-yyyy hh:mm:ss',
            endDate: new Date(),
            pickTime: true,
            autoclose: true
        });
       
        default_session_setting();
        default_form_autofill_by_session();
        formBuilder();
        $('#cbxListTglSkrinning,#cbxListTglPeriksa').prop('checked', true);
        $tableListPenerimaanLabuDarah = $('#tableListPenerimaanLabuDarah').DataTable({
            scrollY: false,
            scrollX: false,
            paging: true,
            pagingType: 'full_numbers',
            pageLength: 15,
            columns: [               
                {data: null, name: 'NO',className: "checkbox-control" },
                {data: 'kode_labu', name: 'kode_labu'},
                {data: 'kode_fisik', name: 'kode_fisik'},
                {data: 'nama_pendonor', name: 'nama_pendonor'},
                {data: 'tgl_penerimaan', name: 'tgl_penerimaan'},
                {data: 'jenis_darah', name: 'jenis_darah'},
            ],
            rowCallback: function (row, data, index) {
                var page_info = $tableListPenerimaanLabuDarah.page.info();
                var start = page_info.start;
                var no = start + index + 1;
                $(row).find('td:eq(0)').html(no);
            }
        });
        $tableListKonfirm = $('#tableListKonfirm').DataTable({
            scrollY: false,
            scrollX: false,
            paging: false,
            // pagingType: 'full_numbers',
            // pageLength: 20,
            columns: [
                {data: null, name: 'no'},
                {data: 'no_pemeriksaan', name: 'no_pemeriksaan'},
                {data: 'tgl_pemeriksaan', name: 'tgl_pemeriksaan'},
                {data: 'nama_pegawai_periksa', name: 'nama_pegawai_periksa'},
                {data: 'nama_pegawai_cek', name: 'nama_pegawai_cek'},
                {data: 'final', name: 'final'},
                {data: 'jml_item', name: 'jml_item'},
                {data: 'rals_nama', name: 'rals_nama'},
            ],
            rowCallback: function (row, data, index) {
                var page_info = $tableListKonfirm.page.info();
                var start = page_info.start;
                var no = start + index + 1;
                $(row).find('td:eq(0)').html(no);
            }
        });

   });
// Action Function

    $(document).on('click', '#btnShowSetDefaultVal', function () {
        $('#modalDefaultNilai').modal('show');
    });
    $(document).on('click', '#btnAddForm', function () {
        formBuilder();
        $('#btnRemoveForm').prop('disabled', false); 
    });
    $(document).on('click', '#btnTambah', function () {
        $('#btnTambah,#btnUbah').prop('disabled', true); 
        $('#btnAddForm, #btnSimpan,#btnBatalSimpan, #btnModalCari').prop('disabled', false); 
        clear_form_default();
        var serverDateTime = getServerDate()+' '+getServerTime();
        $('#inputDatetimePeriksa').val(serverDateTime);
        generateIdTransaktion();
    });
    $(document).on('click', '#btnBatalSimpan', function () {
        clear_form_default();
        $('#btnTambah').prop('disabled', false); 
        $('#btnAddForm, #btnSimpan,#btnBatalSimpan,#btnBatal,#btnRemoveForm, #btnModalCari').prop('disabled', true); 
    });
    $(document).on('click', '#btnBatal', function () {
        $('#btnTambah').prop('disabled', false); 
        $('#btnAddForm,#btnRemoveForm,#btnSimpan,#btnBatal, #btnModalCari').prop('disabled', true); 
        $('#inputHiddenIdTransaksi').val($('#inputNoRegister').val());
        $('#modalBatalTransaksi').modal('show');
    });
    $(document).on('click', '#btnUbah', function () {
        $('#btnUbah,#btnRemoveForm,#btnTambah').prop('disabled', true);
        $('#btnAddForm,#btnSimpan,#btnBatal,#btnBatalSimpan, #btnModalCari').prop('disabled', false); 
    });
    $(document).on('click', '#btnSimpan', function () {
        $('#btnRemoveForm,#btnAddForm,#btnSimpan,#btnBatal,#btnBatalSimpan, #btnModalCari').prop('disabled', true); 
        $('#btnTambah, #btnUbah').prop('disabled', false); 
        save_data();
    });
    $(document).on('click', '#btnModalCari', function () {
        if ($('#cbxListTglSkrinning').is(':checked')) {
            if (! $('#inputListTglAwal').val()){
                $('#inputListTglAwal, #inputListTglAkhir').val(getServerDate());
            }
        } else {
            $('#inputListTglAwal, #inputListTglAkhir').val('');
        }
        $('#modalCari').modal('show');
    });
    $(document).on('click', '#btnModalCariList', function () {
        if ($('#cbxListTglPeriksa').is(':checked')) {
            if (! $('#inputTglAwalPeriksa').val()){
                 $('#inputTglAwalPeriksa,#inputTglAkhirPeriksa').val(getServerDate());
            }
        } else {
            $('#inputTglAwalPeriksa, #inputTglAkhirPeriksa').val('');
        }
       
        $('#modalCariList').modal('show');
    });
    $(document).on('click', '#btnCetak', function () {
        getExcelFile();
    });
    $(document).on('click', '#btnListCari', function(){
        loadPenerimaanLabuDarah(true);
    });
    $(document).on('click', '#btnCariListKonfirm', function(){
        load_hasil_konfirm(true);
    });
   
    $('#tableListPenerimaanLabuDarah').on('click','td.checkbox-control , td', function () {
        var row = $(this).closest('tr');
        var data = $tableListPenerimaanLabuDarah.row(row).data();
        $(this).parent().toggleClass('checked');
        kode_labu = "'"+data.kode_labu+"'";
        if ($(this).parent().is( ".checked" )) {
            arrayMasukkanData.push(kode_labu);
        } else {
           arrayRemoveByValue(arrayMasukkanData, kode_labu);
        }
    });
    $(document).on('click','#btnMasukkanData',function(){
      //send data to check validity
        batchValidationDetailDataSkrining(arrayMasukkanData);
        //close 
        $('#modalCari').modal('hide');    
    });
    $(document).on('click', '#tableListKonfirm tr', function () {
        var row = $(this).closest('tr');
        var data = $tableListKonfirm.row(row).data();
        console.log(data)
        var id = data.id;
        if (id) {
            autofill_form(data);
            $('#modalCariList').modal('hide');
        } else {
            bootbox.alert('Data tidak valid, silahkan refresh modal');
        }
        if (data.is_final === "1"){
             $('#btnUbah').prop('disabled', true);
        }else{
             $('#btnUbah').prop('disabled', false);
        }
        $('#btnRemoveForm,#btnAddForm,#btnSimpan,#btnBatal,#btnBatalSimpan').prop('disabled', true); 
        $('#btnTambah').prop('disabled', false); 
    });
    $(document).on('click', '#btnRemoveForm', function () {
        if (formCount>1){
            removeform(formCount);
            formCount--;
        }else{
            $('#btnRemoveForm').prop('disabled', true);
        }
    });
    $(document).on('click', '#btnSimpanSetDefaultVal', function () {
        $.ajax({
            url: '<?php echo site_url('uptd/trans_konfirmasi_darah/setDefaultVal'); ?>',
            type: 'post',
            data: $('#frmSetDefaultVal').serializeObject(),
            success: function (response) {
                window.location = '<?php echo site_url('uptd/trans_konfirmasi_darah') ?>';
            }
        });
    });
    $(document).on('click', '#btnSimpanBatalTransaksi', function () {
        batalTransaksi();
    });
    
    $(document).on('change', '#cbxListTglSkrinning', function () {
        if ($(this).is(':checked')) {
            $('#inputListTglAwal, #inputListTglAkhir').val(getServerDate());
        } else {
            $('#inputListTglAwal, #inputListTglAkhir').val('');
        }
    });
    $(document).on('change', '#cbxListNoKantongDonor', function () {
        if ($(this).is(':checked')) {
            $('#inputListNoKantongDonor').focus();
        } else {
            $('#inputListNoKantongDonor').val('');
        }
    });

    $(document).on('change', '#cbxListNoKartuDonor', function () {
        if ($(this).is(':checked')) {
            $('#inputListNoKartuDonor').focus();
        } else {
            $('#inputListNoKartuDonor').val('');
        }
    });

    $(document).on('change', '#cbxListNamaDonor', function () {
        if ($(this).is(':checked')) {
            $('#inputListNamaDonor').focus();
        } else {
            $('#inputListNamaDonor').val('');
        }
    });

    $(document).on('change', '#cbxListAlamatDonor', function () {
        if ($(this).is(':checked')) {
            $('#inputListAlamatDonor').focus();
        } else {
            $('#inputListAlamatDonor').val('');
        }
    });
    $(document).on('change', '#cbxNoRegister', function () {
        if ($(this).is(':checked')) {
            $('#noRegister').focus();
        } else {
            $('#noRegister').val('');
        }
    });
    $(document).on('change', '#cbxListNoKantongDonor', function () {
        if ($(this).is(':checked')) {
            $('#inputListNoBarcode').focus();
        } else {
            $('#inputListNoBarcode').val('');
        }
    });
    $(document).on('change', '#cbxListTglPeriksa', function () {
       if ($(this).is(':checked')) {
            $('#inputTglAwalPeriksa, #inputTglAkhirPeriksa').val(getServerDate());
        } else {
            $('#inputTglAwalPeriksa, #inputTglAkhirPeriksa').val('');
        }
    });
    $(document).on('change', '#cbxNoRegister', function () {
        if ($(this).is(':checked')) {
            $('#noRegister').focus();
        } else {
            $('#noRegister').val('');
        }
    });
    $(document).on('change', '#cbxNoBarcodeCari', function () {
        if ($(this).is(':checked')) {
            $('#noBarcodeCari').focus();
        } else {
            $('#noBarcodeCari').val('');
        }
    });
    $(document).on('focus', '#noRegister', function () {
        $('#cbxNoRegister').prop('checked', true);
    });
    $(document).on('focus', '#noBarcodeCari', function () {
        $('#cbxNoBarcodeCari').prop('checked', true);
    });
    $(document).on('focus', '#inputListNamaDonor', function () {
        $('#cbxListNamaDonor').prop('checked', true);
    });
    $(document).on('focus', '#inputListAlamatDonor', function () {
        $('#cbxListAlamatDonor').prop('checked', true);
    });
    $(document).on('focus', '#inputListNoKartuDonor', function () {
        $('#cbxListNoKartuDonor').prop('checked', true);
    });
    $(document).on('focus', '#inputListNoBarcode', function () {
        $('#cbxListNoKantongDonor').prop('checked', true);
    });
    $(document).on('click','#btnRefreshListKonfirm',function(){
         $tableListKonfirm.clear().draw();
    });
    $(document).on('click','#btnListRefresh',function(){
         $tableListPenerimaanLabuDarah.clear().draw();
    });
    
  
// Data Function
    function save_data(){
        var data = $('#formKonfirmDarah').serialize();
        $.ajax({
            url: "<?php echo site_url('uptd/trans_konfirmasi_darah/save_data') ?>",
            type: 'post',
            data: data,
            dataType: 'json',
            beforeSend: function () {
                $("#loading").modal('show');
            },
            success: function (response) {
                if (response['msg']) {
                    bootbox.alert(response['msg']);
                }
                if (response['id']){
                    $('#kodeTransKonfirmDarah').val(response['id']);
                    var isFinal = $('#cbxDataFinal').is(':checked') ? "1" : "0";
                    load_det_konfirm_darah($('#inputNoRegister').val(), isFinal);
                }
            },
            complete: function () {
                $("#loading").modal('hide');
                 if ($('#cbxDataFinal').is(':checked')){
                    $('#cbxDataFinal').prop('checked',true);
                    $('#btnCetak').prop('disabled', false); 
                }else{
                    $('#cbxDataFinal').prop('checked',false);
                    $('#btnCetak').prop('disabled', true); 
                }
            }
        });
    }
    function batalTransaksi(){
        var data = $('#frmBatalTransaksi').serialize();
        $.ajax({
            url: "<?php echo site_url('uptd/trans_konfirmasi_darah/batal_transaksi') ?>",
            type: 'post',
            data: data,
            dataType: 'json',
            beforeSend: function () {
                $("#loading").modal('show');
            },
            success: function (response) {
                if (response['sukses']) {
                    $('#modalBatalTransaksi').modal('hide');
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
    function load_det_konfirm_darah(id, is_final = "0"){
        $.ajax({
            url: "<?php echo site_url('uptd/trans_konfirmasi_darah/loadDetKonfirmDarah') ?>",
            type: 'post',
            data: {
                inputNoRegister: id,
            },
            dataType: 'json',
            success: function (response) {
                if (response['valid']=== true) {
                    var countKey = parseInt(response['data'].length)-1;
                    formCount =0;
                    for (var i = 0; i <= countKey; i++) {
                        formBuilder();
                        loadSkriningDataBuilder(response['data'][i], i+1, is_final);
                    }
                }
                // if (response['msg']) {
                //     bootbox.alert(response['msg']);
                // }
            }
        });
    }

    function  load_hasil_konfirm(enable_alert) {
        $.ajax({
            url: "<?php echo site_url('uptd/trans_konfirmasi_darah/loadKonfirmDarahAntibodi') ?>",
            type: 'post',
            data: $('#formListKonfirm').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $("#loading").modal('show');
                $tableListKonfirm.clear().draw();
            },
            success: function (response) {
                $tableListKonfirm.rows.add(response['data']).draw();
                if (response['data'].length) {
                    $.each(response['data'], function (index, value) {
                        idx = parseInt(index)+1;
                        if(value.TKDA_IS_BATAL=== '1'){
                        // #tableListKonfirm > tbody > tr.odd
                            $("#tableListKonfirm > tbody > tr:nth-child("+idx+")" ).prop('class', 'reactive');
                           
                        }
                    }); 
                }   
                if (enable_alert !== false) {
                    if (response['msg']) {
                        bootbox.alert(response['msg']);
                    }
                }
            },
            complete: function () {
                $("#loading").modal('hide');
            }
        });
    }
    function  loadPenerimaanLabuDarah(enable_alert) {
        var data = $('#formListSkrinning').serialize();
        $.ajax({
            url: "<?php echo site_url('uptd/trans_konfirmasi_darah/loadPenerimaanLabuDarah') ?>",
            type: 'post',
            data: data,
            dataType: 'json',
            beforeSend: function () {
                $("#loading").modal('show');
                $tableListPenerimaanLabuDarah.clear().draw();
            },
            success: function (response) {
                $tableListPenerimaanLabuDarah.rows.add(response['data']).draw();
                if (enable_alert !== false) {
                    if (response['msg']) {
                        bootbox.alert(response['msg']);
                    }
                }
            },
            complete: function () {
                $("#loading").modal('hide');
            }
        });
    }
    function  batchValidationDetailDataSkrining(batchbarcode) {
        $.ajax({
            url: "<?php echo site_url('uptd/trans_konfirmasi_darah/getPartialSkriningDarah') ?>",
            type: 'post',
            data: { kumpulanBarcode:batchbarcode.toString()},
            dataType: 'json',
          
            beforeSend: function () {
                $("#loading").modal('show');
            },
            success: function (response) {
                  if (response['valid']=== true){
                     $.each(response['data'], function (index, value) {
                          var firstfiled = $('#noBarcode1').val();
                        if (formCount === 1 && !(firstfiled) ){
                            $('#noBarcode'+formCount+'').val(value.kode_labu);
                            $('#noKantong'+formCount+'').val(value.kode_fisik);
                            $('#riwayatSkrining'+formCount+'').val(value.riwayat_skrining);      
                         }else{
                            formBuilder();
                            $('#noBarcode'+formCount+'').val(value.kode_labu);
                            $('#noKantong'+formCount+'').val(value.kode_fisik);
                            $('#riwayatSkrining'+formCount+'').val(value.riwayat_skrining);
                           
                         }
                     });
                    $tableListPenerimaanLabuDarah.clear().draw();
                    arrayMasukkanData = [];
              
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
    function  getPartialSkriningDarah(barcode,fieldID) {
        $.ajax({
            url: "<?php echo site_url('uptd/trans_konfirmasi_darah/getPartialSkriningDarah') ?>",
            type: 'post',
            data: {noBarcode:barcode},
            dataType: 'json',
            beforeSend: function () {
                $("#loading").modal('show');
            },
            success: function (response) {
                if (response['valid']=== true){
                    if (response['data'][0]['is_exist'] === '1'){
                        bootbox.alert('Barcode sudah pernah dikonfirmasi, gunakan data lainnya');
                        $('#noKantong'+fieldID+'').val('');
                        $('#riwayatSkrining'+fieldID+'').val('');
                        $('#noBarcode'+fieldID+'').val('');
                    }else{
                        $('#noKantong'+fieldID+'').val(response['data'][0]['kode_fisik']);
                        $('#riwayatSkrining'+fieldID+'').val(response['data'][0]['riwayat_skrining']);
                     
                    }
                }else{
                    $('#noKantong'+fieldID+'').val('');
                    $('#riwayatSkrining'+fieldID+'').val('');
                    $('#noBarcode'+fieldID+'').val('');
                    $("#loading").modal('hide');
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
    function generateIdTransaktion(){
        $.ajax({
            url: "<?php echo site_url('uptd/trans_konfirmasi_darah/generateTransactionID') ?>",
            type: 'post',
            dataType: 'json',
            success: function (response) {
                if (response['valid']=== true){
                    $('#inputNoRegister').val(response['data']);
                }
            }
        });
    }

// Other Function
    function getDetailDataSkrining(fieldID){
        var word = $('#noBarcode'+fieldID+'').val();
        if(word.length>9){
           var cleanBarcode = word.trim().replace(/[^0-9]+/g, "");
           getPartialSkriningDarah(cleanBarcode, fieldID);
           $('#noBarcode'+fieldID+'').val(cleanBarcode);
        } 
    }
    function arrayRemoveByValue(arr, value) {     
        for( var i = 0; i < arr.length; i++){                                    
            if ( arr[i] === value) { 
                arr.splice(i, 1); 
                i--; 
            }
        }
    }
   
    function getExcelFile(){
        var url = "<?php echo site_url('uptd/trans_konfirmasi_darah/load_data_excel') ?>" + "?inputNoRegister=" +$('#inputNoRegister').val();
        $.fileDownload(url, {
            preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
            failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>"
        });
        return false;
    }
    function clear_form_default(){
        $('#formKonfirmDarah :input').prop('disabled', false);
        clear_form('formKonfirmDarah');
        default_form_autofill_by_session();
        formCount =0;
        formBuilder();
    }
    function default_session_setting(){
        if (defaultReagensia) {$('#reagensiaDefaultKonfDarah').val(defaultReagensia);}
        if (defaultTanggalReagensia) {$('#inputTanggalReagensiaKonfDarah').val(defaultTanggalReagensia);}
        if (defaultAlat) {$('#inputDefaultAlatKonfDarah').val(defaultAlat).trigger('change');}
        if (defaultDiperiksaOleh) {$('#selectDiperiksaOlehPtgsKonfDarah').val(defaultDiperiksaOleh).trigger('change');}
        if (defaultDicekOleh) {$('#selectDiCekOlehPtgsKonfDarah').val(defaultDicekOleh).trigger('change');}
        if (!(defaultReagensia)&&!(defaultTanggalReagensia)&&!(defaultAlat)&& !(defaultDiperiksaOleh)&&!(defaultDicekOleh)){
            $('#modalDefaultNilai').modal('show');
        }
    }
    function default_form_autofill_by_session(){
        if (defaultReagensia && checkInputDefaultIsNull('inputNoLot')) {$('#inputNoLot').val(defaultReagensia);}
        if (defaultTanggalReagensia && checkInputDefaultIsNull('inputExpReagensia')) {$('#inputExpReagensia').val(defaultTanggalReagensia);}
        if (defaultAlat  && checkInputDefaultIsNull('inputAlat')) {$('#inputAlat').val(defaultAlat).trigger('change');}
        if (defaultDiperiksaOleh && checkInputDefaultIsNull('diperiksaOlehPtgs')) {$('#diperiksaOlehPtgs').val(defaultDiperiksaOleh).trigger('change');}
        if (defaultDicekOleh && checkInputDefaultIsNull('diCekOlehPtgs')) {$('#diCekOlehPtgs').val(defaultDicekOleh).trigger('change');}
    }
    function checkInputDefaultIsNull(kode){
        var isSet = $('#'+kode+'').val();
        if(isSet==='' || isSet===null){return true;}
        return false;
    }
    function autofill_form(data){
        $('#kodeTransKonfirmDarah').val(parseInt(data.id));
        $('#inputNoRegister').val(data.no_pemeriksaan);
        $('#inputDatetimePeriksa').val(data.tgl_pemeriksaan);
        $('#inputNoLot').val(data.no_lot_reagent);
        $('#inputExpReagensia').val(data.tgl_exp_reagent);
        $('#inputAlat').val(data.kode_alat).trigger('change');
        $('#diperiksaOlehPtgs').val(data.pegawai_periksa).trigger('change');
        $('#diCekOlehPtgs').val(data.pegawai_cek).trigger('change');
        if (data.is_final === "1"){
            $('#cbxDataFinal').prop('checked',true);
            $('#btnCetak').prop('disabled', false); 
            $('#formKonfirmDarah :input').prop('disabled', true);
             load_det_konfirm_darah(data.no_pemeriksaan, "1");
        }else{
            $('#cbxDataFinal').prop('checked',false);
            $('#btnCetak').prop('disabled', true); 
            $('#formKonfirmDarah :input').prop('disabled', false);
             load_det_konfirm_darah(data.no_pemeriksaan, "0");
        }
    }
    function loadSkriningDataBuilder(data = new Array(), id, is_final = "0"){
        if (data){   
            $('#noBarcode'+id+'').val(data.kode_labu);    
            $('#noKodeTransaksi'+id+'').val(data.id);  
            $('#noKantong'+id+'').val(data.kode_fisik);    
            $('#riwayatSkrining'+id+'').val(data.riwayat_skrining);     
            $('#antia'+id+'').val(data.antia);    
            $('#antib'+id+'').val(data.antib);     
            $('#antid'+id+'').val(data.antid);    
            $('#rhctrl'+id+'').val(data.rhctrl);     
            $('#cella1'+id+'').val(data.cella1);    
            $('#cellb'+id+'').val(data.cellb);     
            $('#s1'+id+'').val(data.s1);    
            $('#s2'+id+'').val(data.s2);
            $('#s3'+id+'').val(data.s3);
            $('#antic'+id+'').val(data.antic);
            $('#anti_c'+id+'').val(data.anti_c);
            $('#antie'+id+'').val(data.antie);
            $('#anti_e'+id+'').val(data.anti_e);
            $('#antik'+id+'').val(data.antik);        
            $('#goldar'+id+'').val(data.kesimpulan_ref_goldar);    
            $('#rhesus'+id+'').val(data.kesimpulan_rhesus);     
            $('#antibodi'+id+'').val(data.kesimpulan_antibodi);
            $('#isBatal'+id+'').val(data.is_batal);
            
            if (is_final == "1" || is_final === true){
                 $('#field'+id).find('input, select, textarea, button').prop('disabled', true);
                 $('#removeField'+id).prop('disabled', true);
            }

        }
    }

    function formBuilder(){
        formCount++;
        var newfield = '';
        newfield += '<tr id="field'+formCount+'" class="center" ><td class="hasBorder" >'+formCount+'</td>';
        newfield += '<td><input type="hidden" id="indexItem'+formCount+'" name="indexItem['+formCount+']" class="input-medium " value="'+formCount+'"/><input type="text" id="noBarcode'+formCount+'" name="noBarcode['+formCount+']" class="input-medium " oninput="getDetailDataSkrining('+formCount+')"/>';
        newfield += '<input type="hidden" id="noKodeTransaksi'+formCount+'" name="noKodeTransaksi['+formCount+']" class="input-medium "/><input type="hidden" id="isBatal'+formCount+'" name="isBatal['+formCount+']" class="input-medium " value="0"/></td>';
        newfield += '<td><input type="text" id="noKantong'+formCount+'" name="noKantong['+formCount+']" class="input-medium " readonly/></td>';
        newfield += '<td><input type="text" id="riwayatSkrining'+formCount+'" name="riwayatSkrining['+formCount+']" class="input-medium " readonly/></td>';
        newfield += '<td>'+selectBuilder('antia['+formCount+']','antia'+formCount+'', 'input-mini', optionKomponen )+'</td>';
        newfield += '<td>'+selectBuilder('antib['+formCount+']','antib'+formCount+'', 'input-mini', optionKomponen )+'</td>';
        newfield += '<td>'+selectBuilder('antid['+formCount+']','antid'+formCount+'', 'input-mini', optionKomponen )+'</td>';
        newfield += '<td>'+selectBuilder('rhctrl['+formCount+']','rhctrl'+formCount+'', 'input-mini', optionKomponen )+'</td>';
        newfield += '<td>'+selectBuilder('cella1['+formCount+']','cella1'+formCount+'', 'input-mini', optionKomponen )+'</td>';
        newfield += '<td>'+selectBuilder('cellb['+formCount+']','cellb'+formCount+'', 'input-mini', optionKomponen )+'</td>';
        newfield += '<td>'+selectBuilder('s1['+formCount+']','s1'+formCount+'', 'input-mini', optionKomponen )+'</td>';
        newfield += '<td>'+selectBuilder('s2['+formCount+']','s2'+formCount+'',  'input-mini', optionKomponen )+'</td>';
        newfield += '<td>'+selectBuilder('s3['+formCount+']','s3'+formCount+'',  'input-mini', optionKomponen )+'</td>';
        newfield += '<td>'+selectBuilder('antic['+formCount+']','antic'+formCount+'',  'input-mini', optionKomponen )+'</td>';
        newfield += '<td>'+selectBuilder('anti-c['+formCount+']','anti_c'+formCount+'',  'input-mini', optionKomponen )+'</td>';
        newfield += '<td>'+selectBuilder('antie['+formCount+']','antie'+formCount+'',  'input-mini', optionKomponen )+'</td>';
        newfield += '<td>'+selectBuilder('anti-e['+formCount+']','anti_e'+formCount+'',  'input-mini', optionKomponen )+'</td>';
        newfield += '<td>'+selectBuilder('antik['+formCount+']','antik'+formCount+'',  'input-mini', optionKomponen )+'</td>';
        newfield += '<td>'+selectBuilder('goldar['+formCount+']','goldar'+formCount+'', 'input-medium', optiondarah )+'</td>';
        newfield += '<td>'+selectBuilder('rhesus['+formCount+']', 'rhesus'+formCount+'','input-medium', optionkesimpulan )+'</td>';
        newfield += '<td>'+selectBuilder('antibodi['+formCount+']','antibodi'+formCount+'',  'input-medium', optionkesimpulan )+'</td>';  
        newfield += '<td><button type="button" id="removeField'+formCount+'" name="removeField['+formCount+']" class="btn btn-danger" onclick="removeform('+formCount+')" ><i style="color:white;" class="icon-white icon-trash"></i></button></td> ';
        newfield += '</tr>';  
      
        if (formCount===1){
            $('#fieldForm').html(newfield);
        }else{
            var index = formCount-1;
            $('#field'+index+'').after(newfield);
        }
     
    }
    function removeform(id){
        var index = id-1;
        var trxID = $('#noKodeTransaksi'+id+'').val();
        // if (trxID){
            $('#isBatal'+id+'').val(1);
            $('#field'+id+'').hide();
        // }else{
        //     $('#field'+id+'').remove();
        // }
      
    }
    function selectBuilder(name, id, classes, option){
        return '<select class="'+classes+'" name="'+name+'" id="'+id+'" >'+option+'</select>';
    } 

</script>