<?php
$mapRefSkrinning = '';
$skrinningDarahArray = array();
foreach ($refSkrinning as $value) {
    array_push($skrinningDarahArray, $value->kode);
    $display = '';
    if ($value->tipe_metode <> '1'){ $display= 'style="display:none;"';}
    $mapRefSkrinning .= '<tr class="tipe'.$value->tipe_metode.'" '.$display.' data-metode='.$value->tipe_metode.'>';
    $mapRefSkrinning .= '<td class="td-title">' . $value->nama . '</td>';                   
    $mapRefSkrinning .= '<td> <input type="hidden" id="inputKodeRefSkrinning' . $value->kode . '" name="inputKodeRefSkrinning[' . $value->kode . ']" class="input-mini" value="' . $value->kode . '" / > <input type="hidden" name="inputKodeTransHasilKrinning[' . $value->kode . ']" id="inputKodeTransHasilKrinning' . $value->kode . '" class="input-mini"/><input type="text" id="inputNoLotReagen' . $value->kode . '" name="inputNoLotReagen[' . $value->kode . ']" class="input-mini "   placeholder="No Lot Reagen"></td>';
    $mapRefSkrinning .= '<td class="input-append date" id="dateTglExp'.$value->kode.'"><input type="text" id="inputExpDateReagen' . $value->kode . '" name="inputExpDateReagen[' . $value->kode . ']" class="input-mini inputExpDateReagen input-date date-masked"   placeholder="Exp. Date Reagen"  data-format="dd-MM-yyyy"> <span class="add-on"><i class="icon-calendar" data-date-icon="icon-calendar"> </i></span></td>';  
    $mapRefSkrinning .= '<td >&nbsp;&nbsp;<input type="text" id="inputNilaiSkrinning' . $value->kode . '" name="inputNilaiSkrinning[' . $value->kode . ']" class="input-mini hasil-skrinning" data-kode="' . $value->kode . '" data-nextinput="1">';
    $mapRefSkrinning .= '<td class="nat">&nbsp;&nbsp;<input type="text" id="inputNilaiSkrinning1' . $value->kode . '" name="inputNilaiSkrinning1[' . $value->kode . ']" class="input-mini hasil-skrinning" data-kode="' . $value->kode . '" data-nextinput="2"  placeholder="selang 1"></td>';
    $mapRefSkrinning .= '<td class="nat">&nbsp;&nbsp;<input type="text" id="inputNilaiSkrinning2' . $value->kode . '" name="inputNilaiSkrinning2[' . $value->kode . ']" class="input-mini hasil-skrinning" data-kode="' . $value->kode . '" data-nextinput="3"  placeholder="selang 2"></td>';
    $mapRefSkrinning .= '<td class="nat">&nbsp;&nbsp;<input type="text" id="inputNilaiSkrinning3' . $value->kode . '" name="inputNilaiSkrinning3[' . $value->kode . ']" class="input-mini hasil-skrinning" data-kode="' . $value->kode . '" data-nextinput="4"  placeholder="duplo tab 1"></td>';
    $mapRefSkrinning .= '<td class="nat">&nbsp;&nbsp;<input type="text" id="inputNilaiSkrinning4' . $value->kode . '" name="inputNilaiSkrinning4[' . $value->kode . ']" class="input-mini" data-kode="' . $value->kode . '"  placeholder="duplo tab 2"></td>';
    $mapRefSkrinning .= '<td><label id="lblReaktifSkrinning' . $value->kode . '0" for="radReaktifSkrinning' . $value->kode . '0" class="radio inline" ><input type="radio" id="radReaktifSkrinning' . $value->kode . '0" name="radReaktifSkrinning[' . $value->kode . ']" data-kode="' . $value->kode . '" data-metode="' .$value->tipe_metode. '" class="radReaktifSkrinning" value="0"  />Tidak Reaktif</label></td>';
    $mapRefSkrinning .= '<td><label id="lblReaktifSkrinning' . $value->kode . '1"  for="radReaktifSkrinning' . $value->kode . '1" class="radio inline"><input type="radio" id="radReaktifSkrinning' . $value->kode . '1" name="radReaktifSkrinning[' . $value->kode . ']" data-kode="' . $value->kode . '" data-metode="' .$value->tipe_metode. '" class="radReaktifSkrinning" value="1"/>Reaktif</label></td>';
    $mapRefSkrinning .= '<td class="hidden"><label id="lblReaktifSkrinning' . $value->kode . '2"  for="radReaktifSkrinning' . $value->kode . '2" class="radio inline"><input type="radio" id="radReaktifSkrinning' . $value->kode . '2" name="radReaktifSkrinning[' . $value->kode . ']" data-kode="' . $value->kode . '" class="radReaktifSkrinning" value="9" checked/>Kosong</label></td>';
    $mapRefSkrinning .= '</tr>';
}
?>

<!--part css-->
<style>
    /**********************
    * Styles for DataTable
    **********************/
    .ui-widget-header {
        font-weight: normal;
    }
    table.dataTable tr.odd td.sorting_1,
    table.dataTable tr.even td.sorting_1{
        background-color: inherit;
    }
    table.dataTable tr {
        cursor: pointer; 
    }
    table.dataTable tr.odd {
        background-color: #eeeeee; 
    }
    .dataTables_length select{
        width: 49px;
    }
    .dataTables_wrapper th {
        background-color: #f6f6f6;
        text-align: center;    
    }
    .dataTable thead th {
        vertical-align: middle;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current, .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        color: #333333 !important;
        border: 1px solid #cacaca;
        background-color: white;
    }
    table.dataTable td.col-center {
        text-align: center;
    }
    table.dataTable td.col-right {
        text-align: right;
    }
    table.dataTable tbody tr.selected{
        background-color: #B0BED9 !important;
    }
    /*****END OF DATATABLE\'S STYLE***/
    h4{
        color: black;
        text-decoration: underline;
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
    #modalCariSkrinning, #modalHistSkrinning{
        width: 70%;
    }
    table.dataTable tbody tr.rowReaktif {
        background-color: #DE9090;
    }
    .is-aktif-hist{
        background-color: #5fbf7f !important;
        font-weight: bold !important;
    }
    .is-non-aktif-hist{
        background-color: #bbb5b5 !important;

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
    #main-window-container{
        width: 80% !important;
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
<div id="modalCariSkrinning" class=" modal hide fade modal-center" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-header btn-info">
        <button class="close " type="button" data-dismiss="modal" aria-hidden="true"><i class="icon-remove icon-white"></i></button>
        <h4 id="myModalLabel">PENCARIAN DONOR</h4>
    </div>
    <div class="modal-body">
        <div class="row-fluid well">
            <form id="formCariSkrinning" method="POST">
                <table>
                    <tr>
                        <td><label for="cbxCariTglDonor"><input type="checkbox" id="cbxCariTglDonor" />&nbsp;Tgl. Donor</label></td>
                        <td>
                            <div id="dateCariTglAwalDonor" class="input-append date">
                                <input type="text" id="inputCariTglAwalDonor" name="inputCariTglAwalDonor" class="input-mini" data-format="dd-MM-yyyy"/>
                                <span class="add-on"><i data-date-icon="icon-calendar" class="icon-calendar"></i></span>
                            </div> s/d
                            <div id="dateCariTglAkhirDonor" class="input-append date">
                                <input type="text" id="inputCariTglAkhirDonor" name="inputCariTglAkhirDonor" class="input-mini" data-format="dd-MM-yyyy"/>
                                <span class="add-on"><i data-date-icon="icon-calendar" class="icon-calendar"></i></span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="cbxCariNoKantongDonor"><input type="checkbox" id="cbxCariNoKantongDonor" />&nbsp;No. Barcode</label></td>
                        <td><input type="text" id="inputCariNoKantongDonor" name="inputCariNoKantongDonor" class="input-large"/></td>
                    </tr>
                    <tr>
                        <td><label for="cbxCariNoFisikKantong"><input type="checkbox" id="cbxCariNoFisikKantong" />&nbsp;No. Kantong</label></td>
                        <td><input type="text" id="inputCariNoFisikKantong" name="inputCariNoFisikKantong" class="input-large"/></td>
                    </tr>
                    <tr>
                        <td><label for="cbxCariNoKartuDonor"><input type="checkbox" id="cbxCariNoKartuDonor" />&nbsp;No.Kartu Donor</label></td>
                        <td><input type="text" id="inputCariNoKartuDonor" name="inputCariNoKartuDonor" class="input-large"/></td>
                    </tr>
                    <tr>
                        <td><label for="cbxCariNamaDonor"><input type="checkbox" id="cbxCariNamaDonor" />&nbsp;Nama Donor</label></td>
                        <td><input type="text" id="inputCariNamaDonor" name="inputCariNamaDonor" class="input-large"/></td>
                    </tr>
                    <tr>
                        <td><label for="cbxCariAlamatDonor"><input type="checkbox" id="cbxCariAlamatDonor" />&nbsp;Alamat</label></td>
                        <td><input type="text" id="inputCariAlamatDonor" name="inputCariAlamatDonor" class="input-large"/></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>
                            <div class="btn-group">
                                <button type="button" id="btnCariRefresh" class="btn btn-success"><i class="icon-white icon-refresh"></i>Reresh</button>
                                <button type="submit" id="btnCari" class="btn btn-info"><i class="icon-white icon-search"></i>Cari</button>
                            </div>
                        </td>
                    </tr>
                </table>
            </form>
        </div>
        <div class="row-fluid" style="margin-top: 15px;">
            <table id="tableCariSkrinning" class="table" >
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>No. Barcode</th>
                        <th>No. Kantong</th>
                        <th>Tgl. Registrasi</th>
                        <th>Tgl. Penerimaan</th>
                        <th>No. Kartu</th>
                        <th>Nama Pendonor</th>  
                        <th>Golongan Darah</th> 
                        <th>Tanggal Lahir</th>
                        <th>Alamat</th>
                        <th>No. Telp</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    <div class="modal-footer">
        <button class="btn" data-dismiss="modal" aria-hidden="true"><i class="icon-white icon-remove"></i>Tutup</button>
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
            <table>
                <tbody>
                    <tr>
                        <td colspan="2"><h4> METODE CHLIA</h4></td>
                        <td colspan="2"><h4>METODE NAT</h4></td>
                    </tr>
                    <tr>
                        <td><label >SIFILIS</label></td>
                        <td>
                            <div class="input-append ">
                                <input id="inputReagensiaSIFILISDefault" type="text" name="reagensiaSIFILISDefault" class="input-mini" placeholder="No Lot">
                            </div> &nbsp; 
                             <div id="dateTanggalReagensiaDefault" class="input-append date">
                                <input type="text" id="inputTanggalReagensiaSIFILISDefault" class="input-date date-masked input-mini" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalReagensiaSIFILISDefault" data-placement="bottom" placeholder="Exp Date">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </td>
                        
                         <td><label >Ultrio Elite</label></td>
                        <td>
                            <div class="input-append ">
                                <input id="inputReagensiaUltrioEliteDefault" type="text" name="reagensiaUltrioEliteDefault" class="input-mini" placeholder="No Lot">
                            </div> &nbsp; 
                             <div id="dateTanggalReagensiaDefault" class="input-append date">
                                <input type="text" id="inputTanggalReagensiaUltrioEliteDefault" class="input-date date-masked input-mini" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalReagensiaUltrioEliteDefault" data-placement="bottom" placeholder="Exp Date">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </td>
                    </tr>
                        
                    <tr>
                         <td><label >HBsAg</label></td>
                        <td>
                            <div class="input-append ">
                                <input id="inputReagensiaHBsAgDefault" type="text" name="reagensiaHBsAgDefault" class="input-mini" placeholder="No Lot">
                            </div> &nbsp; 
                             <div id="dateTanggalReagensiaDefault" class="input-append date">
                                <input type="text" id="inputTanggalReagensiaHBsAgDefault" class="input-date date-masked input-mini" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalReagensiaHBsAgDefault" data-placement="bottom" placeholder="Exp Date">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </td>
                         <td><label >dHIV</label></td>
                        <td>
                            <div class="input-append ">
                                <input id="inputReagensiadHIVDefault" type="text" name="reagensiadHIVDefault" class="input-mini" placeholder="No Lot">
                            </div> &nbsp; 
                             <div id="dateTanggalReagensiaDefault" class="input-append date">
                                <input type="text" id="inputTanggalReagensiadHIVDefault" class="input-date date-masked input-mini" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalReagensiadHIVDefault" data-placement="bottom" placeholder="Exp Date">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </td>
                    </tr>
                        
                    <tr>
                        <td><label >HCV</label></td>
                        <td>
                            <div class="input-append ">
                                <input id="inputReagensiaHCVDefault" type="text" name="reagensiaHCVDefault" class="input-mini" placeholder="No Lot">
                            </div> &nbsp; 
                             <div id="dateTanggalReagensiaDefault" class="input-append date">
                                <input type="text" id="inputTanggalReagensiaHCVDefault" class="input-date date-masked input-mini" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalReagensiaHCVDefault" data-placement="bottom" placeholder="Exp Date">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </td>
                         <td><label >dHBV</label></td>
                        <td>
                            <div class="input-append ">
                                <input id="inputReagensiadHBVDefault" type="text" name="reagensiadHBVDefault" class="input-mini" placeholder="No Lot">
                            </div> &nbsp; 
                             <div id="dateTanggalReagensiaDefault" class="input-append date">
                                <input type="text" id="inputTanggalReagensiadHBVDefault" class="input-date date-masked input-mini" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalReagensiadHBVDefault" data-placement="bottom" placeholder="Exp Date">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </td>
                    </tr>
                        
                    <tr>
                        <td><label >HIV</label></td>
                        <td>
                            <div class="input-append ">
                                <input id="inputReagensiaHIVDefault" type="text" name="reagensiaHIVDefault" class="input-mini" placeholder="No Lot">
                            </div> &nbsp; 
                             <div id="dateTanggalReagensiaDefault" class="input-append date">
                                <input type="text" id="inputTanggalReagensiaHIVDefault" class="input-date date-masked input-mini" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalReagensiaHIVDefault" data-placement="bottom" placeholder="Exp Date">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </td>

                        <td><label >dHCV</label></td>
                        <td>
                            <div class="input-append ">
                                <input id="inputReagensiadHCVDefault" type="text" name="reagensiadHCVDefault" class="input-mini" placeholder="No Lot">
                            </div> &nbsp; 
                             <div id="dateTanggalReagensiaDefault" class="input-append date">
                                <input type="text" id="inputTanggalReagensiadHCVDefault" class="input-date date-masked input-mini" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalReagensiadHCVDefault" data-placement="bottom" placeholder="Exp Date">
                                <span class="add-on">
                                    <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                </span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4"><h4 >PETUGAS</h4></td>
                    </tr>  
                    <tr>
                        <td><label>Diperiksa Oleh</label></td>
                        <td colspan="3">
                            <select  id="selectDiperiksaOlehPtgs" name="selectDiperiksaOlehPtgs" style="width: 100%;">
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
                        <td colspan="3">
                             <select  id="selectDiCekOlehPtgs" name="selectDiCekOlehPtgs"  style="width: 100%;">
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

<!--part history skrinning-->
<div id="modalHistSkrinning" class=" modal hide fade modal-center" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-header btn-info">
        <button class="close " type="button" data-dismiss="modal" aria-hidden="true"><i class="icon-remove icon-white"></i></button>
        <h4 id="myModalLabel">HISTORY SKRINING</h4>
    </div>
    <div class="modal-body">
        <div class="row-fluid">
            <table id="tableHistSkrinning" class="table" >
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Tanggal Skrinning</th>
                        <th>Status</th>
                        <th>Nilai</th>
                        <th>User ID</th>
                        <th>Tgl. Ubah</th>

                    </tr>
                </thead>
            </table>
            <br><br>
            <div class="alert alert-error"><strong>Catatan:</strong> List warna hijau merupakan hasil <strong> skrining terakhir</strong>.</div>
        </div>
    </div>
    <div class="modal-footer">
        <button class="btn" data-dismiss="modal" aria-hidden="true"><i class="icon-white icon-remove"></i>Tutup</button>
    </div>
</div>


<!--part transaksi-->
<div class="row-fluid">
    <span class="blinker right"><?php echo $kodeMapping['title_menu'] ?></span>
</div>
<br>
<div class="row-fluid">
    <div class="btn-group">
        <button type="button" id="btnModalCari" class="btn btn-info"><i class="icon-white icon-search"></i>Cari</button>
        <button type="button" id="btnTambah" class="btn btn-primary"><i class="icon-white icon-plus"></i>Tambah</button>
        <button type="button" id="btnUbah" class="btn btn-warning" disabled=""><i class="icon-white icon-edit"></i>Ubah</button>
        <button type="button" id="btnSimpan" class="btn btn-success" disabled=""><i class="icon-white fa fa-floppy-o"></i>Simpan</button>
        <button type="button" id="btnBatal" class="btn btn-danger" disabled=""><i class="icon-white icon-remove"></i>Batal</button>
        <button type="button" id="btnShowSetDefaultVal" class="btn btn-info"><i class="icon-white icon-cog"></i>Pengaturan Nilai  <i>Default</i></button>
        <!-- <button type="button" id="btnDownload" class="btn btn-info"><i class="icon-white icon-download"></i>Download</button> -->
    </div>
</div>
<div class="row-fluid well">
    <form id="formSkrinning" method="POST">
        <div class="span3">
            <legend><h4>DATA PENDONOR</h4></legend>
            <table>
                <tr>
                    <td>No. Barcode</td>
                    <td>
                        <input type="text" id="inputNoKantong" name="inputNoKantong" class="input-large" readonly=""/>&nbsp;
                        <input type="hidden" id="inputTglMedCheck" name="inputTglMedCheck" class="input-large" readonly=""/>
                        <input type="hidden" name="hiddenNoKartuPendonor" id="hiddenNoKartuPendonor" />
                    </td>
                </tr>
                <tr>
                    <td>Nama Pendonor</td>
                    <td><input type="text" id="inputNamaDonor" name="inputNamaDonor" class="input-large" readonly=""/></td>
                </tr>
                <tr>
                    <td>No. Kartu Donor</td>
                    <td><input type="text" id="inputNoKartuDonor" name="inputNoKartuDonor" class="input-large" readonly=""/></td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td><input type="text" id="inputJenisKelamin" name="inputJenisKelamin" class="input-large" readonly=""/></td>
                </tr>
                <tr>
                    <td>Berat Badan/Gol. Darah</td>
                    <td>
                        <input type="text" id="inputBeratBadan" name="inputBeratBadan" class="input-small" readonly=""/>&nbsp;&nbsp;/&nbsp;&nbsp;
                        <input type="text" id="inputGoldar" name="inputGoldar" class="input-small" readonly=""/>
                    </td>
                </tr>
                <tr>
                    <td>Tgl .Lahir/Umur</td>
                    <td>
                        <input type="text" id="inputTglLahir" name="inputTglLahir" class="input-small" readonly=""/>&nbsp;&nbsp;/&nbsp;&nbsp;
                        <input type="text" id="inputUmur" name="inputUmur" class="input-small" readonly=""/>
                    </td>
                </tr>
                <tr>
                    <td>Alamat Rumah</td>
                    <td><textarea id="txtAlamatRumah" name="txtAlamatRumah" readonly=""></textarea></td>
                </tr>
                <tr>
                    <td>Rt/Rw</td>
                    <td>
                        <input type="text" id="inputRt" name="inputRt" class="input-small" readonly=""/>&nbsp;&nbsp;/&nbsp;&nbsp;
                        <input type="text" id="inputRw" name="inputRw" class="input-small" readonly=""/>
                    </td>
                </tr>
                <tr>
                    <td>Donor <i>Apheresis</i>?</td>
                    <td>
                        <input type="checkbox" id="cbApheresis" name="cbApheresis" readonly onclick="return false;"/>&nbsp;
                    </td>
                </tr>
                 
            </table>
        </div>
        <div class="span9">
            <legend><h4>HASIL SKRINING</h4></legend>
           
            <table id="tableHasilSkrinning">
                <thead>
                    <tr>
                        <td>Tgl. Skrining</td>
                        <td colspan="4">
                            <input type="hidden" id="hiddenTglSkrinningChlia">
                            <input type="hidden" id="hiddenJamSkrinningChlia">
                            <input type="hidden" id="hiddenTglSkrinningNat">
                            <input type="hidden" id="hiddenJamSkrinningNat">
                            <div id="dateTglSkrinning" class="input-append date">
                                <input type="text" id="inputTglSkrinning" name="inputTglSkrinning" class="input-mini" data-format="dd-MM-yyyy" required="" disabled=""/>
                                <span class="add-on"><i data-date-icon="icon-calendar" class="icon-calendar"></i></span>
                            </div> &nbsp; - &nbsp;
                            <div id="clockJamSkrinning" class="input-append date">
                                <input type="text" id="inputJamSkrinning" name="inputJamSkrinning" class="input-mini" data-format="hh:mm:ss" required="" disabled=""/>
                                <span class="add-on"><i data-date-icon="icon-time" class="icon-time"></i></span>
                            </div>
                        </td>
                    </tr>
                     <tr>
                        <td>Metode</td>
                        <td  colspan="4">
                          
                           <label id="lblmetodeCHLIA" for="radMetodeSkrinning" class="radio inline" style="color:blue;"><input type="radio" id="metodeCHLIA" name="metodeSkrinning" data-metode="CHLIA" class="radMetodeSkrinning" value="1" checked disabled />CHLIA</label>
                            <label id="lblmetodeNAT" for="radMetodeSkrinning" class="radio inline"  >
                            <input type="radio" id="metodeNAT" name="metodeSkrinning" data-metode="NAT" class="radMetodeSkrinning" value="2" disabled  />NAT</label>
                            <input type="hidden" id="metodeSkrinningDarah" name="metodeSkrinningDarah" class="input-mini" />
                       
                        </td>
                    </tr>
                    <tr>
                        <td>Nama Alat</td>
                        <td  colspan="4">
                            <select id="slctAlatUPTD" name="slctAlatUPTD" readonly disabled>
                                <?php
                                foreach ($dropdown_alat_uptd->result() as $row) {
                                     echo '<option value="'.$row->kode.'">'.$row->nama;
                                    
                                    echo '</option>';
                                }
                                ?>
                            </select>
                            <input type="hidden" id="alatUPTD" name="alatUPTD" class="input-mini" />
                        </td>
                    </tr>
                     <tr>
                        <td></td>
                        <td class="col-full-border" >No. Lot Reagen</td>
                        <td class="col-full-border">Exp. Date Reagen</td>
                        <td class="col-full-border">Hasil Skrinning</td>
                        <td class="col-full-border nat">Selang I</td>
                        <td class="col-full-border nat">Selang II</td>
                        <td class="col-full-border nat">Tabung I</td>
                        <td class="col-full-border nat">Tabung II</td>
                        <td colspan="2"  class="col-full-border">Kesimpulan</td>
                    </tr>

                </thead>
                <tbody>
                    <?php echo $mapRefSkrinning; ?>
                </tbody>
            </table>
            <table style="100%">
                <tr>
                    <td class="td-title" style="width: 30%;">Status Cekal</td>
                    <td class="td-title"  style="width: 70%;">
                        <input type="checkbox" id="radStatusCekal" name="radStatusCekal" disabled=""/>
                    </td>
                </tr>
                <tr>
                    <input type="hidden" name="hiddenIsCekalPermanen" id="hiddenIsCekalPermanen" value="" />
                    <input type="hidden" name="hiddenLamaCekal" id="hiddenLamaCekal" value="" />
                    <input type="hidden" id="txtAlasanCekal" name="txtAlasanCekal" />
                    <td class="td-title">Alasan Cekal</td>
                    <td class="td-title">
                        <select id="slctAlasanCekal" name="slctAlasanCekal" disabled>
                            <option value="">...</option>
                            <?php foreach($listAlasanCekal['non_permanen']->result() as $alasanCekal): ?>
                                <option
                                    value="<?php echo $alasanCekal->RACDD_KODE; ?>"
                                    data-ispermanent="<?php echo $alasanCekal->RACDD_IS_CEKAL_PERMANEN; ?>"
                                    data-lamacekal="<?php echo $alasanCekal->RACDD_LAMA_CEKAL; ?>">
                                    <?php echo $alasanCekal->RACDD_NAMA; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Diperiksa Oleh</td>
                    <td>
                        <select  id="selectDiperiksaOleh" name="selectDiperiksaOleh"  disabled="">
                            <option></option>
                            <?php
                            foreach ($namapegawai->result() as $row) {
                                 echo '<option value="'.$row->kode.'">'.$row->mpg_gelar_depan;
                                if ($row->mpg_gelar_depan != NULL) {
                                    echo ' ';
                                }
                                echo $row->mpg_nama.' '.$row->mpg_gelar_belakang.' - '.$row->mpg_nip.'</option>';
                            }
                            ?>

                        </select>
                    </td>
                </tr>
                <tr>
                    <td class="td-title">Status Skrining</td>
                    <td class="td-title">
                        <select id="slctStatusSkrining" name="slctStatusSkrining" disabled="">
                            <?php
                            $statusSteril = mapStatusSteril();
                            if ($statusSteril) {
                                foreach ($statusSteril as $value) {
                                    echo '<option value="' . $value['KODE'] . '">' . $value['NAMA'] . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </td>
                    <!-- <td>Dicek Oleh</td>
                    <td>
                         <select  id="selectDiCekOleh" name="selectDiCekOleh"  disabled="">
                            <option></option>
                           <?php
                            foreach ($namapegawai->result() as $row) {
                                echo '<option value="'.$row->KODE.'">'.$row->MPG_GELAR_DEPAN;
                                if ($row->MPG_GELAR_DEPAN != NULL) {
                                    echo ' ';
                                }
                                echo $row->MPG_NAMA.' '.$row->MPG_GELAR_BELAKANG.' - '.$row->MPG_NIP.'</option>';
                            }
                            ?>
                            
                        </select> 
                    </td> -->
                </tr>
            </table>
        </div>
    </form>
</div>
<div class="row-fluid well" style="margin-top: 15px;margin-bottom: 15px;">
    <div class="row-fluid">
        <legend><h4>FILTER PENCARIAN</h4></legend>
        <form id="formListSkrinning" method="POST">
            <div class="span4">
                <table>
                    <tr>
                        <td><label for="cbxListTglSkrinning"><input type="checkbox" id="cbxListTglSkrinning" />&nbsp;Tgl. Skrining</label></td>
                        <td>
                            <div id="dateListTglAwalSkrinning" class="input-append date">
                                <input type="text" id="inputListTglAwalSkrinning" name="inputListTglAwalSkrinning" class="input-mini" data-format="dd-MM-yyyy"/>
                                <span class="add-on"><i data-date-icon="icon-calendar" class="icon-calendar"></i></span>
                            </div> &nbsp;s/d
                            <div id="dateListTglAkhirSkrinning" class="input-append date">
                                <input type="text" id="inputListTglAkhirSkrinning" name="inputListTglAkhirSkrinning" class="input-mini" data-format="dd-MM-yyyy"/>
                                <span class="add-on"><i data-date-icon="icon-calendar" class="icon-calendar"></i></span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="cbxListNoKantongDonor"><input type="checkbox" id="cbxListNoKantongDonor" />&nbsp;No. Barcode</label></td>
                        <td><input type="text" id="inputListNoKantongDonor" name="inputListNoKantongDonor" class="input-large"/></td>
                    </tr>
                    <tr>
                        <td><label for="cbxListNoKartuDonor"><input type="checkbox" id="cbxListNoKartuDonor" />&nbsp;No.Kartu Donor</label></td>
                        <td><input type="text" id="inputListNoKartuDonor" name="inputListNoKartuDonor" class="input-large"/></td>
                    </tr>
                </table>
            </div>
            <div class="span4">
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
                                <button type="submit" id="btnListCari" class="btn btn-info"><i class="icon-white icon-search"></i>Cari</button>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
        </form>
    </div>
    <div class="row-fluid wrapper-judul" style="margin-top: 15px;margin-bottom: 15px;">
        <h4 class="judul">LIST <?php echo $kodeMapping['title_menu'] ?></h4>
    </div>
    <div class="row-fluid">
        <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
            <table id="tableListSkrinning" class="table" >
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>No. Barcode</th>
                        <th>Nama Pendonor</th>
                        <th>Tanggal Lahir</th>
                        <th>Tanggal Penerimaan</th>
                        <th>Tanggal Skrinning</th>
                        <?php
                        foreach ($refSkrinning as $value) {
                            echo '<th>Status ' . $value->nama . '</th>';
                        }
                        ?>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>



<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global_pelayanan.js"></script>
<script>

    var $tableCariSkrinning = '';
    var $tableHistSkrinning = '';
    var $tableListSkrinning = '';
    let currentDatahasilSkrinning = null;
    //tipe 1
    var defaultReagensiaHCV = '<?php echo $this->session->userdata('defaultReagensiaHCV'); ?>';
    var defaultTanggalReagensiaHCV = '<?php echo $this->session->userdata('defaultTanggalReagensiaHCV'); ?>';
    var defaultReagensiaHBsAG = '<?php echo $this->session->userdata('defaultReagensiaHBsAG'); ?>';
    var defaultTanggalReagensiaHBsAG = '<?php echo $this->session->userdata('defaultTanggalReagensiaHBsAG'); ?>';
    var defaultReagensiaHIV = '<?php echo $this->session->userdata('defaultReagensiaHIV'); ?>';
    var defaultTanggalReagensiaHIV = '<?php echo $this->session->userdata('defaultTanggalReagensiaHIV'); ?>';
    var defaultReagensiaSIFILIS = '<?php echo $this->session->userdata('defaultReagensiaSIFILIS'); ?>';
    var defaultTanggalReagensiaSIFILIS = '<?php echo $this->session->userdata('defaultTanggalReagensiaSIFILIS'); ?>';
    //tipe 2
    var defaultReagensiaUltrioElite = '<?php echo $this->session->userdata('defaultReagensiaUltrioElite'); ?>';
    var defaultTanggalReagensiaUltrioElite = '<?php echo $this->session->userdata('defaultTanggalReagensiaUltrioElite'); ?>';
    var defaultReagensiadHIV = '<?php echo $this->session->userdata('defaultReagensiadHIV'); ?>';
    var defaultTanggalReagensiadHIV = '<?php echo $this->session->userdata('defaultTanggalReagensiadHIV'); ?>';
    var defaultReagensiadHBV = '<?php echo $this->session->userdata('defaultReagensiadHBV'); ?>';
    var defaultTanggalReagensiadHBV = '<?php echo $this->session->userdata('defaultTanggalReagensiadHBV'); ?>';
    var defaultReagensiadHCV = '<?php echo $this->session->userdata('defaultReagensiadHCV'); ?>';
    var defaultTanggalReagensiadHCV = '<?php echo $this->session->userdata('defaultTanggalReagensiadHCV'); ?>';
    //others
    var defaultDiperiksaOleh = '<?php echo $this->session->userdata('defaultDiperiksaOleh'); ?>';
    var defaultDicekOleh = '<?php echo $this->session->userdata('defaultDicekOleh'); ?>'; 
    let defaultOptAlat = '<?php
        if($dropdown_alat_uptd->num_rows() > 0) {

            foreach ($dropdown_alat_uptd->result() as $row) {
                echo '<option value="'.$row->kode.'">'.$row->nama;
                
                echo '</option>';
            }
        }
        ?>';
    var metodeSkrinning = {1:'CHLIA', 2:'NAT'};
    
    $(document).ready(function () {
        default_session_setting();
        default_form_autofill_by_session();
        checkMetode();
        $tableCariSkrinning = $('#tableCariSkrinning').DataTable({
            scrollY: false,
            scrollX: false,
            pagingType: 'full_numbers',
            pageLength: 10,
            columns: [
                {data: null, name: 'no'},
                {data: 'kode_labu', name: 'kode_labu'},
                {data: 'kode_fisik', name: 'kode_fisik'},
                {data: 'tgl_registrasi', name: 'tgl_registrasi'},
                {data: 'tgl_penerimaan', name: 'tgl_penerimaan'},
                {data: 'no_kartu', name: 'no_kartu'},
                {data: 'nama_pendonor', name: 'nama_pendonor'},
                {data: 'nama_goldar', name: 'nama_goldar'},
                {data: 'tgl_lahir', name: 'tgl_lahir'},
                {data: 'alamat_lengkap', name: 'alamat_lengkap'},
                {data: 'no_telp', name: 'no_telp'}
            ],
            rowCallback: function (row, data, index) {
                var page_info = $tableCariSkrinning.page.info();
                var start = page_info.start;
                var no = start + index + 1;
                $(row).find('td:eq(0)').html(no);
            }
        });

        $tableListSkrinning = $('#tableListSkrinning').DataTable({
            scrollY: false,
            scrollX: false,
            paging: true,
            pagingType: 'full_numbers',
            pageLength: 20,
            columns: [
                {data: null, name: 'no'},
                {data: 'kode_labu', name: 'kode_labu'},
                {data: 'nama_pendonor', name: 'nama_pendonor'},
                {data: 'tgl_lahir', name: 'tgl_lahir'},
                {data: 'tgl_penerimaan', name: 'tgl_penerimaan'},
                {data: 'tgl_skrinning', name: 'tgl_skrinning'},        
                {data: 'status_sifilis', name: 'status_sifilis'},                       
                {data: 'status_hbsag', name: 'status_hbsag'},
                {data: 'status_hcv', name: 'status_hcv'},
                {data: 'status_hiv', name: 'status_hiv'},
                {data: 'status_ultrioelite', name: 'status_ultrioelite'},
                {data: 'status_dhiv', name: 'status_dhiv'},
                {data: 'status_dhbv', name: 'status_dhbv'},
                {data: 'status_dhcv', name: 'status_dhcv'},
                {
                    data: null,
                    name: 'AKSI',
                    className: 'td-aksi',
                    render: function (data, type, full, meta) {
                        var aksi = '';
                        aksi += '<div class="btn-group">';
                        if (parseInt(data.is_reaktif) === 1) {
                            aksi += '<button type="button" class="btn btn-warning btnSterilUlang"><i class="icon-white fa fa-recycle"></i>Skrining Ulang</button>';
                        } else {
                            aksi += '<button type="button" class="btn btn-warning btnSterilUlang" disabled><i class="icon-white fa fa-recycle"></i>Skrining Ulang</button>';
                        }
                        if (parseInt(data.is_ulang) === 1) {
                            aksi += '<button type="button" class="btn btn-info btnHistSkrinning"><i class="icon-white fa fa-history"></i>History</button>';
                        } else {
                            aksi += '<button type="button" class="btn btn-info btnHistSkrinning" disabled><i class="icon-white fa fa-history"></i>History</button>';
                        }
                        aksi += '</div>';
                        return aksi;
                    }
                },
                {data: 'is_reaktif', name: 'is_reaktif', visible: false},
                {data: 'no_urut', name: 'no_urut', visible: false},
                {data: 'is_ulang', name: 'is_ulang', visible: false}
            ],
            rowCallback: function (row, data, index) {
                var page_info = $tableListSkrinning.page.info();
                var start = page_info.start;
                var no = start + index + 1;
                $(row).find('td:eq(0)').html(no);
            }
        });
        $(document).on('click', '#btnTambah', function () {
            currentDatahasilSkrinning = null;
            $(this).prop('disabled', true);
            $('#btnUbah').prop('disabled', true);
            $('#btnSimpan, #btnBatal').prop('disabled', false);
            clear_form('formSkrinning');
            enable_form('formSkrinning', 'slctStatusSkrining');
            $('#inputNoKantong').prop('readonly', false);
            $('#inputNoKantong').focus();
            $('#inputTglSkrinning').val(getServerDate());
            $('#inputJamSkrinning').val(getServerTime());
            $('#tableHasilSkrinning tbody').empty().append('<?php echo $mapRefSkrinning; ?>');
            $('#radStatusCekal').prop('disabled', false);
            $('#slctStatusSkrining').val('1');
            $('.radMetodeSkrinning').prop('disabled', false);
            $('#slctAlatUPTD').prop('disabled', false);
            $('#slctAlatUPTD').val($('#slctAlatUPTD option:first').val()).trigger('change');
            $('#selectDiperiksaOleh').prop('disabled', false);
            default_form_autofill_by_session();
            $('#dateTglExp01,#dateTglExp02,#dateTglExp03,#dateTglExp04,#dateTglExp05,#dateTglExp06,#dateTglExp07,#dateTglExp08').datetimepicker({
                language: 'pt-BR',
                autoclose: true,
                format: 'dd-MM-yyyy',
                pickTime: false,
                autoclose: true
            });
             checkMetode();
             $('#slctAlatUPTD').html(defaultOptAlat);
             $('#slctAlatUPTD').val($('#slctAlatUPTD option:first').val()).trigger('change');
             $('#inputIsCekalPermanen').prop('disabled',true);


        });
        $tableHistSkrinning = $('#tableHistSkrinning').DataTable({
            scrollY: false,
            scrollX: false,
            scrollCollapse: false,
            pagingType: 'full_numbers',
            pageLength: 20,
            bLengthChange: false,
            ordering: false,
            searching: false,
            columns: [
                {data: 'nama_aktif_ref_skrining', name: 'nama_aktif_ref_skrining', classname: ''},
                {data: 'tgl_skrining', name: 'tgl_skrining'},
                {data: 'nama_hasil', name: 'nama_hasil'},
                {data: 'nilai', name: 'nilai'},
                {data: 'user_id', name: 'user_id'},
                {data: 'tgl_update', name: 'tgl_update'}
            ],
            rowCallback: function (row, data, index) {
                if (parseInt(data.IS_AKTIF_SKRINING) === 0) {
                    $(row).find('td:eq(0)').addClass('text-underline');
                }
            }
        });

        $('#dateTglSkrinning, #dateListTglAwalSkrinning, #dateListTglAkhirSkrinning, #dateCariTglAwalDonor, #dateCariTglAkhirDonor').datetimepicker({
            language: 'pt-BR',
            autoclose: true,
            endDate: new Date(),
            pickTime: false
        });
        $('#dateTglExp01,#dateTglExp02,#dateTglExp03,#dateTglExp04,#dateTglExp05,#dateTglExp06,#dateTglExp07,#dateTglExp08, #dateTanggalReagensiaDefault').datetimepicker({
            language: 'pt-BR',
            autoclose: true,
            format: 'dd-MM-yyyy',
            pickTime: false,
            autoclose: true
        });

        $('#clockJamSkrinning').datetimepicker({
            language: 'pt-BR',
            autoclose: true,
            endDate: new Date(),
            pickDate: false
        });

        $('#inputListTglAwalSkrinning, #inputListTglAkhirSkrinning').val(getServerDate());

        $('#cbxListTglSkrinning').prop('checked', true);

        $('#formCariSkrinning').validate({
            submitHandler: function (form) {
                load_cari_data();
                return  false;
            }

        });

        $('#formSkrinning').validate({
            submitHandler: function (form) {


                let metodeSelected = $('.radMetodeSkrinning:checked').val();
                let checkedReaktif = $('.radReaktifSkrinning[value="1"]:checked');

                var listNamaMetode = []
                for(i=0;i<checkedReaktif.length;i++){
                    let metode = $(checkedReaktif[i]).data('metode');
                    listNamaMetode[i] = metodeSkrinning[metode];
                }


                let namaMetode = listNamaMetode.join(', ');

                if(checkedReaktif.length > 0 && $('#radStatusCekal').is(':checked') == false){
                    let msg = 'Terdapat hasil reaktif pada metode <b style="color:red;">'+namaMetode+'</b>, dan Status Cekal masih dalam keadaan unchecklist. Apakah akan tetap melanjutkan proses skrining?';
                    bootbox.confirm(msg,function(result){
                        if(result==true){
                            save_data();
                        }
                    })
                }else{
                    save_data();
                }
                return  false;
            }

        });

        $('#formListSkrinning').validate({
            submitHandler: function (form) {
                load_hasil_skrinning(true);
                return  false;
            }

        });

    });
    $(document).on('click', '#btnSimpanSetDefaultVal', function () {
        $.ajax({
            url: '<?php echo site_url('uptd/trans_hasil_skrinning/setDefaultVal'); ?>',
            type: 'post',
            data: $('#frmSetDefaultVal').serializeObject(),
            success: function (response) {
                window.location = '<?php echo site_url('uptd/trans_hasil_skrinning') ?>';
            }
        });
    });

    $(document).on('focus', '#inputTglSkrinning, #inputListTglAwalSkrinning, #inputListTglAkhirSkrinning, #inputCariTglAwalDonor, #inputCariTglAkhirDonor,#inputExpDateReagen01,#inputExpDateReagen02,#inputExpDateReagen03,#inputExpDateReagen04,#inputExpDateReagen05,#inputExpDateReagen06,#inputExpDateReagen07,#inputExpDateReagen08', function () {
        $(this).mask("99-99-9999");
    });

    $(document).on('focus', '#inputJamSkrinning', function () {
        $(this).mask("99:99:99");
    });



    $(document).on('click', '#btnBatal', function () {
        var noKantong = $('#inputNoKantong').val();
        if (noKantong) {
            load_data_pendonor(noKantong, '1');
        } else {
            $('#btnTambah').prop('disabled', false);
            $('#btnUbah, #btnSimpan, #btnBatal').prop('disabled', true);
            clear_form('formSkrinning');
            disable_form('formSkrinning');
            $('#tableHasilSkrinning tbody').empty().append('<?php echo $mapRefSkrinning; ?>');
        }
         checkMetode();
    });

    $(document).on('click', '#btnUbah', function () {
        var is_reaktif = false;
        var status_skrinning = parseInt($('#slctStatusSkrining').val());
        $('#slctAlatUPTD').prop('disabled', false);
        $('#selectDiperiksaOleh').prop('disabled', false);
        $('#btnTambah, #btnUbah').prop('disabled', true);
        $('#btnSimpan, #btnBatal,#slctStatusSkrining').prop('disabled', false);
        enable_form('formSkrinning', 'slctStatusSkrining');
        clearFormForUpdate();
        // if (is_reaktif) {
        //     $('#radStatusCekal, #txtAlasanCekal').prop('disabled', false);
        // } else {
        //     $('#radStatusCekal, #txtAlasanCekal').prop('disabled', true);
        // }
        default_form_autofill_by_session();
       
    });

    $(document).on('click', '#btnSimpan', function () {
        $('#formSkrinning').submit();
    });

    $(document).on('change', '#inputTglSkrinning, #inputJamSkrinning', function () {
        validasi_tgl_skrinning();
    });

    $(document).on('hide', '#dateTglSkrinning, #clockJamSkrinning', function () {
        validasi_tgl_skrinning();
    });
    $(document).on('change', '.hasil-skrinning', function () {
        //open next input (set readonly false)
        var hasil = parseInt($(this).val());
        var kode = $(this).data('kode');
        var nextInput = $(this).data('nextinput');
        if (hasil !== null && hasil !== ''){
            $('#inputNilaiSkrinning'+nextInput+''+kode+'').prop('readonly', false);
        }
    });
    function default_session_setting(){
        //tipe 1
        if (defaultReagensiaHCV) {$('#inputReagensiaHCVDefault').val(defaultReagensiaHCV);}
        if (defaultTanggalReagensiaHCV) {$('#inputTanggalReagensiaHCVDefault').val(defaultTanggalReagensiaHCV);}
        if (defaultReagensiaHBsAG) {$('#inputReagensiaHBsAgDefault').val(defaultReagensiaHBsAG);}
        if (defaultTanggalReagensiaHBsAG) {$('#inputTanggalReagensiaHBsAgDefault').val(defaultTanggalReagensiaHBsAG);}
        if (defaultReagensiaHIV) {$('#inputReagensiaHIVDefault').val(defaultReagensiaHIV);}
        if (defaultTanggalReagensiaHIV) {$('#inputTanggalReagensiaHIVDefault').val(defaultTanggalReagensiaHIV);}
        if (defaultReagensiaSIFILIS) {$('#inputReagensiaSIFILISDefault').val(defaultReagensiaSIFILIS);}
        if (defaultTanggalReagensiaSIFILIS) {$('#inputTanggalReagensiaSIFILISDefault').val(defaultTanggalReagensiaSIFILIS);}
        //tipe 2
        if (defaultReagensiaUltrioElite) {$('#inputReagensiaUltrioEliteDefault').val(defaultReagensiaUltrioElite);}
        if (defaultTanggalReagensiaUltrioElite) {$('#inputTanggalReagensiaUltrioEliteDefault').val(defaultTanggalReagensiaUltrioElite);}
        if (defaultReagensiadHIV) {$('#inputReagensiadHIVDefault').val(defaultReagensiadHIV);}
        if (defaultTanggalReagensiadHIV) {$('#inputTanggalReagensiadHIVDefault').val(defaultTanggalReagensiadHIV);}
        if (defaultReagensiadHBV) {$('#inputReagensiadHBVDefault').val(defaultReagensiadHBV);}
        if (defaultTanggalReagensiadHBV) {$('#inputTanggalReagensiadHBVDefault').val(defaultTanggalReagensiadHBV);}
        if (defaultReagensiadHCV) {$('#inputReagensiadHCVDefault').val(defaultReagensiadHCV);}
        if (defaultTanggalReagensiadHCV) {$('#inputTanggalReagensiadHCVDefault').val(defaultTanggalReagensiadHCV);}
        //others
        if (defaultDiperiksaOleh) {$('#selectDiperiksaOlehPtgs').val(defaultDiperiksaOleh);}
        if (defaultDicekOleh) {$('#selectDiCekOlehPtgs').val(defaultDicekOleh);}
        if (!(defaultReagensiaSIFILIS)&&!(defaultReagensiaHIV)&&!(defaultReagensiaHCV)&&!(defaultReagensiaHBsAG)&&!(defaultTanggalReagensiaSIFILIS)&&!(defaultTanggalReagensiaHIV)&&!(defaultTanggalReagensiaHCV)&&!(defaultTanggalReagensiaHBsAG)&& !(defaultDiperiksaOleh)&&!(defaultDicekOleh)){
            $('#modalDefaultNilai').modal('show');
        }
    }
    function default_form_autofill_by_session(){
        if (defaultReagensiaHCV && checkInputDefaultIsNull('inputNoLotReagen01')) {$('#inputNoLotReagen01').val(defaultReagensiaHCV);}
        if (defaultTanggalReagensiaHCV && checkInputDefaultIsNull('inputExpDateReagen01')) {$('#inputExpDateReagen01').val(defaultTanggalReagensiaHCV);}
        if (defaultReagensiaHBsAG  && checkInputDefaultIsNull('inputNoLotReagen02')) {$('#inputNoLotReagen02').val(defaultReagensiaHBsAG);}
        if (defaultTanggalReagensiaHBsAG  && checkInputDefaultIsNull('inputExpDateReagen02')) {$('#inputExpDateReagen02').val(defaultTanggalReagensiaHBsAG);}
        if (defaultReagensiaHIV  && checkInputDefaultIsNull('inputNoLotReagen03')) {$('#inputNoLotReagen03').val(defaultReagensiaHIV);}
        if (defaultTanggalReagensiaHIV  && checkInputDefaultIsNull('inputExpDateReagen03')) { $('#inputExpDateReagen03').val(defaultTanggalReagensiaHIV);}
        if (defaultReagensiaSIFILIS  && checkInputDefaultIsNull('inputNoLotReagen04')) {$('#inputNoLotReagen04').val(defaultReagensiaSIFILIS);}
        if (defaultTanggalReagensiaSIFILIS  && checkInputDefaultIsNull('inputExpDateReagen04')) {$('#inputExpDateReagen04').val(defaultTanggalReagensiaSIFILIS);}
        
        if (defaultReagensiaUltrioElite && checkInputDefaultIsNull('inputNoLotReagen05') ) {$('#inputNoLotReagen05').val(defaultReagensiaUltrioElite);}
        if (defaultTanggalReagensiaUltrioElite  && checkInputDefaultIsNull('inputExpDateReagen05')) {$('#inputExpDateReagen05').val(defaultTanggalReagensiaUltrioElite);}
        if (defaultReagensiadHIV  && checkInputDefaultIsNull('inputNoLotReagen06')) {$('#inputNoLotReagen06').val(defaultReagensiadHIV);}
        if (defaultTanggalReagensiadHIV  && checkInputDefaultIsNull('inputExpDateReagen06')) {$('#inputExpDateReagen06').val(defaultTanggalReagensiadHIV);}
        if (defaultReagensiadHBV  && checkInputDefaultIsNull('inputNoLotReagen07')) {$('#inputNoLotReagen07').val(defaultReagensiadHBV);}
        if (defaultTanggalReagensiadHBV  && checkInputDefaultIsNull('inputExpDateReagen07')) {$('#inputExpDateReagen07').val(defaultTanggalReagensiadHBV);}
        if (defaultReagensiadHCV  && checkInputDefaultIsNull('inputNoLotReagen08')) {$('#inputNoLotReagen08').val(defaultReagensiadHCV);}
        if (defaultTanggalReagensiadHCV  && checkInputDefaultIsNull('inputExpDateReagen08')) {$('#inputExpDateReagen08').val(defaultTanggalReagensiadHCV);}

        if (defaultDiperiksaOleh && checkInputDefaultIsNull('selectDiperiksaOleh')) {
            $('#selectDiperiksaOleh').val(defaultDiperiksaOleh);
        }
        if (defaultDicekOleh && checkInputDefaultIsNull('selectDiCekOleh')) {
            $('#selectDiCekOleh').val(defaultDicekOleh);
        }
    }
    function checkInputDefaultIsNull(kode){
        var isSet = $('#'+kode+'').val();
        if(isSet==='' || isSet===null){return true;}
        return false;
    }
    function validasi_tgl_skrinning() {
        var tgl_med_check = $('#inputTglMedCheck').val();
        var tgl_skrinning = $('#inputTglSkrinning').val() + ' ' + $('#inputJamSkrinning').val();
        if (check_validation_date(tgl_med_check, tgl_skrinning) === false) {
            var split_tgl_med_check = tgl_med_check.split(' ');
            $('#inputTglSkrinning').val(split_tgl_med_check[0]);
            $('#inputJamSkrinning').val(split_tgl_med_check[1]);
            bootbox.alert('Tanggal skrinning harus lebih besar dari tanggal pemeriksaan awal');
        } else if (check_validation_server(tgl_skrinning) === false) {
            $('#inputTglSkrinning').val(getServerDate());
            $('#inputJamSkrinning').val(getServerTime());
            bootbox.alert('Tanggal skrinning tidak boleh lebih besar dari tanggal server');
        }
    }

    $(document).on('change', '.radMetodeSkrinning', function () {
        checkMetode();
    });
    $(document).on('change', '#slctAlatUPTD', function () {
        $('#alatUPTD').val($(this).val());
    });
    function checkMetode(def = 0){
        var value = parseInt($('input[name="metodeSkrinning"]:checked').val());
        if (def !== 0){
            var value = parseInt(def);
        }    
        $('#metodeSkrinningDarah').val(value);    
        //value metode 1 CLIA, 2 NAT
        if (value === 1) { 
            $('#lblmetodeCHLIA').css('color', 'blue');
            $('#lblmetodeNAT').css('color', 'black');
            $('#metodeNAT').prop("checked", false);
            $('#metodeCHLIA').prop("checked", true);
            $('.nat').show();
            $('.tipe1').show();
            $('.tipe2').hide();
            // $('#slctAlatUPTD').val('01').trigger('change');
            // $('#alatUPTD').val('01');
            $('#inputTglSkrinning').val($('#hiddenTglSkrinningChlia').val());
            $('#inputJamSkrinning').val($('#hiddenJamSkrinningChlia').val());
        } else {
            $('#lblmetodeNAT').css('color', 'blue');
            $('#lblmetodeCHLIA').css('color', 'black');
            $('#metodeNAT').prop("checked", true);
            $('#metodeCHLIA').prop("checked", false);
            $('.nat').hide();
            $('.tipe2').show();
            $('.tipe1').hide();
            // $('#slctAlatUPTD').val('02').trigger('change');
            // $('#alatUPTD').val('02');
            $('#inputTglSkrinning').val($('#hiddenTglSkrinningNat').val());
            $('#inputJamSkrinning').val($('#hiddenJamSkrinningNat').val());
        }
        if(currentDatahasilSkrinning){
            let metodeSkrining = currentDatahasilSkrinning.filter(obj => parseInt(obj.TIPE_METODE) === value);
            if(metodeSkrining){
                if(metodeSkrining[0]['RAU_KODE']){
                     $('#slctAlatUPTD').val(metodeSkrining[0]['RAU_KODE']).trigger('change');
                     $('#alatUPTD').val(metodeSkrining[0]['RAU_KODE']);
                }
               
                
            }  
        }

    }
    function checkNoRef(){
        var array = <?php echo '["' . implode('", "', $skrinningDarahArray) . '"]';?>;
        for (var counter=0; counter < array.length; counter++){
            $('#inputKodeRefSkrinning'+array[counter]+'').val(array[counter]);
        }
    }
    function clearKesimpulan(){
        $('.radReaktifSkrinning').each(function (i) {
            var kode = $(this).data('kode');
            $('#lblReaktifSkrinning' + kode + '0').css('color', 'black');
            $('#lblReaktifSkrinning' + kode + '1').css('color', 'black');
            $('#radReaktifSkrinning' + kode + '2').attr('checked', true);
            $('#radReaktifSkrinning' + kode + '1').attr('checked', false);
            $('#radReaktifSkrinning' + kode + '0').attr('checked', false);
        });
    }
    function clearFormForUpdate(){
        // slctAlatUPTD tidak di-disable agar bisa diubah saat Tambah/Ubah
        $('.radReaktifSkrinning').each(function (i) {
            var kode = $(this).data('kode');
            if (parseInt($(this).val()) === 1 && $(this).is(':checked') === true){
                checkKesimpulanReactive(kode, 1, true);
            }else if(parseInt($(this).val()) === 0 && $(this).is(':checked') === true) {
                checkKesimpulanReactive(kode, 0);
            }else{
                checkKesimpulanReactive(kode, 9); //kosong
            }
        });
    }
    function checkKesimpulanReactive(kode, isReaktif, update = false){
        // $('.radMetodeSkrinning').prop('disabled', true);
        if (isReaktif === 1) {
            $('#lblReaktifSkrinning' + kode + '1').css('color', 'red');
            $('#lblReaktifSkrinning' + kode + '0').css('color', 'black');
            $('#radReaktifSkrinning' + kode + '1').attr( 'checked');
            $('input[name="radReaktifSkrinning[' + kode + ']"]').prop('disabled', false);
            $('input[name="inputNilaiSkrinning1[' + kode + ']"]').prop('disabled', false);
            $('input[name="inputNilaiSkrinning2[' + kode + ']"]').prop('disabled', false);
            $('input[name="inputNilaiSkrinning3[' + kode + ']"]').prop('disabled', false);
            $('input[name="inputNilaiSkrinning4[' + kode + ']"]').prop('disabled', false);
            $('input[name="inputNilaiSkrinning[' + kode + ']"]').prop('disabled', false);
            $('#inputNilaiSkrinning' + kode).prop('readonly', false);
            $('#inputNilaiSkrinning1' + kode).prop('readonly', false);
            $('#inputNilaiSkrinning2' + kode).prop('readonly', false);
            $('#inputNilaiSkrinning3' + kode).prop('readonly', false);
            $('#inputNilaiSkrinning4' + kode).prop('readonly', false);
            $('#inputNilaiSkrinning' + kode).focus();
            if (!update){
                if ($('#radStatusCekal').is(':checked') === false) {
                    $('#radStatusCekal').prop('disabled', false);
                    $('#radStatusCekal').prop('checked', true);
                    $('#slctAlasanCekal').prop('disabled', false);
                    //$('#txtAlasanCekal').prop('readonly', false);
                    //$('#txtAlasanCekal').prop('disabled', false);
                }
            }
        } else if (isReaktif === 0) {
            $('#lblReaktifSkrinning' + kode + '1').css('color', 'black');
            $('#lblReaktifSkrinning' + kode + '0').css('color', 'green');
            $('#radReaktifSkrinning' + kode + '0').attr( 'checked');
            $('#inputNilaiSkrinning' + kode).prop('readonly', false);         
            if ($('#radStatusCekal').is(':checked') === true) {
                var find = false;
                $('.radReaktifSkrinning').each(function (i) {
                    if ($(this).is(':checked') && parseInt($(this).val()) === 1) {
                        find = true;
                        return false;
                    }
                });
                if (find === false) {
                    $('#radStatusCekal').prop('disabled', true);
                    $('#radStatusCekal').prop('checked', false);
                    $('#slctAlasanCekal').prop('disabled',true);
                    //$('#txtAlasanCekal').prop('readonly', true);
                    //$('#txtAlasanCekal').prop('disabled', true);
                }
            }
        }else{
            $('#radReaktifSkrinning' + kode + '2').attr( 'checked');
        }
    }

    $(document).on('change', '.radReaktifSkrinning', function () {
        var isReaktif = parseInt($(this).val());
        var kode = $(this).data('kode');
        checkKesimpulanReactive(kode, isReaktif); 
    });

    $(document).on('change', '#radStatusCekal', function () {
        if ($(this).is(':checked')) {
            //$('#txtAlasanCekal').prop('readonly', false);
            $('#slctAlasanCekal').prop('disabled',false);
        } else {
            //$('#txtAlasanCekal').prop('readonly', true)
            $('#slctAlasanCekal').prop('disabled',true);
            $('#slctAlasanCekal').val('');
            $('#txtAlasanCekal').val('');
        }
    });
    $(document).on('change', '#inputNoKantong', function () {
        var noKantong = $(this).val();
        load_data_pendonor(noKantong, '1', 'new');
    });
    function validasi_kesimpulan(){
        var metode = parseInt($('#metodeSkrinningDarah').val());
        if (metode === 1){
            var hcv = getNum(parseInt($('input[name="radReaktifSkrinning[01]"]:checked').val()));
            var hbsag = getNum(parseInt($('input[name="radReaktifSkrinning[02]"]:checked').val()));
            var hiv = getNum(parseInt($('input[name="radReaktifSkrinning[03]"]:checked').val()));
            var sifilis = getNum(parseInt($('input[name="radReaktifSkrinning[04]"]:checked').val()));
            count = hcv + hbsag + hiv +sifilis;
            if (count > 4){
                bootbox.alert('harap lengkapi kesimpulan reaktif/tidak reaktif');
                return false;
            }
            return true;
        }else{            
            var UltrioElite = getNum(parseInt($('input[name="radReaktifSkrinning[05]"]:checked').val()));
            var dhiv = getNum(parseInt($('input[name="radReaktifSkrinning[06]"]:checked').val()));
            var dhbv = getNum(parseInt($('input[name="radReaktifSkrinning[07]"]:checked').val()));
            var dhcv = getNum(parseInt($('input[name="radReaktifSkrinning[08]"]:checked').val()));
            count = UltrioElite + dhiv + dhcv +dhbv;
              console.log(count);
            if (count === 36){
                bootbox.alert('harap lengkapi kesimpulan reaktif/tidak reaktif');
                return false;
            }
            return true;
        }
    }

    function getNum(val) {
       if (isNaN(val)) {
         return 9;
       }
       return val;
    }
    function save_data() {
        var data = $('#formSkrinning').serialize() + "&slctStatusSkrining=" + $('#slctStatusSkrining').val();
        var validate = validasi_kesimpulan();
        if (validate){

        $.ajax({
            url: "<?php echo site_url('uptd/trans_hasil_skrinning/save_data') ?>",
            type: 'post',
            data: data,
            dataType: 'json',
            beforeSend: function () {
                $("#loading").modal('show');
            },
            success: function (response) {
                if (response['sukses']) {
                    clear_form('formSkrinning');
                    disable_form('formSkrinning');
                    $('#tableHasilSkrinning tbody').empty().append('<?php echo $mapRefSkrinning; ?>');
                    $('#btnTambah').prop('disabled', false);
                    $('#btnUbah, #btnSimpan, #btnBatal').prop('disabled', true);
                    currentDatahasilSkrinning = null;
                    load_hasil_skrinning(true);
                }
                if (response['msg']) {
                    bootbox.alert(response['msg']);
                }
            },
             error: function (jqXHR, textStatus, errorThrown) {
                // Handle error response
                if (jqXHR.status === 412) {
                    console.error("Precondition Failed: ", jqXHR.responseText);
                    bootbox.alert("Session Anda Habis, Silahkan login ulang untuk melanjutkan");
                }
            },
            complete: function () {
                $("#loading").modal('hide');
            }
        });
        }
    }
    function load_data_pendonor(noKantong, statusSkrinning, aksi = 'edit') {
        $.ajax({
            url: "<?php echo site_url('uptd/trans_hasil_skrinning/load_data_pendonor') ?>",
            type: 'post',
            data: {
                noKantong: noKantong
            },
            dataType: 'json',
            beforeSend: function () {
                $("#loading").modal('show');
                $('#btnTambah').prop('disabled', false);
                $('#btnUbah, #btnSimpan, #btnBatal').prop('disabled', true);
                clear_form('formSkrinning');
            },
            success: function (response) {
                $.each(response['data'], function (index, value) {
                   $('#hiddenNoKartuPendonor').val(value.no_kartu);
                    $('#inputNoKantong').val(value.kode_labu);
                    $('#inputTglMedCheck').val(value.tgl_med_check);
                    $('#inputNamaDonor').val(value.nama_pendonor);
                    $('#inputNoKartuDonor').val(value.no_kartu);
                    $('#inputJenisKelamin').val(value.jenis_kelamin);
                    $('#inputBeratBadan').val(value.berat_badan);
                    $('#inputTglLahir').val(value.tgl_lahir);
                    $('#inputUmur').val(value.umur);
                    $('#txtAlamatRumah').val(value.alamat_lengkap);
                    $('#inputRt').val(value.rt);
                    $('#inputRw').val(value.rw);
                    if (parseInt(value.is_apheresis) === 1) {
                        $('#cbApheresis').prop('checked', true);
                    }
                     $('#inputGoldar').val(value.nama_goldar);
                    $('#slctStatusSkrining').val(statusSkrinning);

                    $('#inputIsCekalPermanen').prop('checked','');
                    $('#inputAlasanCekalPermanen').val('');
                    $('#inputHiddenAlasanCekalPermanen').val('');

                    // n_n
                    // 29/11/2024
                    // Add confirm info status pencekalan
                    // if(value.STATUS_CEKAL_PERMANEN == 1){
                    //     let msg = 'Terdapat penolakan donor permanen sejak tanggal kunjungan terakhir ('+value.TGL_TERKAHIR_SKRINING+')<br><br> <em style="color:red;">'+value.ALASAN_CEKAL_PERMANEN+'</em>. <br><br>Apakah akan tetap melanjutkan proses skrining?';
                    //     bootbox.confirm(msg,function(result){
                    //         if(result==false){
                    //             $('#btnTambah').click();
                    //             $('#btnBatal').click();
                    //         }
                    //     })
                    // }
                    // n_n

                });
                if (response['msg']) {
                    bootbox.alert(response['msg']);
                }
            },
             error: function (jqXHR, textStatus, errorThrown) {
                // Handle error response
                if (jqXHR.status === 412) {
                    console.error("Precondition Failed: ", jqXHR.responseText);
                    bootbox.alert("Session Anda Habis, Silahkan login ulang untuk melanjutkan");
                }
            },
            complete: function () {
                $("#loading").modal('hide');
                load_hasil_skrinning_item(noKantong, statusSkrinning, aksi);
            }
        });
    }

    function load_hasil_skrinning_item(noKantong, statusSkrinning, aksi) {
        $.ajax({
            url: "<?php echo site_url('uptd/trans_hasil_skrinning/load_hasil_skrinning_item') ?>",
            type: 'post',
            data: {
                noKantong: noKantong
            },
            dataType: 'json',
            beforeSend: function () {
                $("#loading").modal('show');
                $('#inputTglSkrinning').val(getServerDate());
                $('#inputJamSkrinning').val(getServerTime());
                $('#radStatusCekal').prop('checked', false);
                //$('#txtAlasanCekal').prop('readOnly', true);
                $('#slctAlasanCekal').prop('disabled',true);
            },
            success: function (response) {
                if (response['data'].length) {
                    currentDatahasilSkrinning = response['data'];
                    var pencekalan = response['pencekalan'];
                    var no_urut = 0;
                    var tipe_metode = 0;
                    $.each(response['data'], function (index, value) {
                        var kode = value.KODE_REF_SKRINNING;
                        // var tanggal = (value.TGL_SKRINNING).split(' ');
                        
                        let tanggal_chlia = '';
                        if(value.TGL_SKRINING_CHLIA) {
                            tanggal_chlia = (value.TGL_SKRINING_CHLIA).split(' ');
                            $('#hiddenTglSkrinningChlia').val(tanggal_chlia[0]);
                            $('#hiddenJamSkrinningChlia').val(tanggal_chlia[1]);

                        }

                        let tanggal_nat = '';
                        if(value.TGL_SKRINING_NAT) {
                            tanggal_nat = (value.TGL_SKRINING_NAT).split(' ');
                            $('#hiddenTglSkrinningNat').val(tanggal_nat[0]);
                            $('#hiddenJamSkrinningNat').val(tanggal_nat[1]);
                        }

                        if ($('#metodeCHLIA').prop('checked')) {
                            $('#inputTglSkrinning').val(tanggal_chlia?? tanggal_chlia[0]);
                            $('#inputJamSkrinning').val(tanggal_chlia?? tanggal_chlia[1]);
                        } else if ($('#metodeNAT').prop('checked')) {
                            $('#inputTglSkrinning').val(tanggal_nat?? tanggal_nat[0]);
                            $('#inputJamSkrinning').val(tanggal_nat?? tanggal_nat[1]);
                        }

                        if (value.NILAI === null) {
                            value.NILAI = '';
                        } else {
                            value.NILAI = parseFloat(value.NILAI);
                        }
                        if (value.NILAI1 === null) {
                            value.NILAI1 = '';
                        } else {
                            value.NILAI1 = parseFloat(value.NILAI1);
                        }
                        if (value.NILAI2 === null) {
                            value.NILAI2 = '';
                        } else {
                            value.NILAI2 = parseFloat(value.NILAI2);
                        }
                        if (value.NILAI3 === null) {
                            value.NILAI3 = '';
                        } else {
                            value.NILAI3 = parseFloat(value.NILAI3);
                        }
                        if (value.NILAI4 === null) {
                            value.NILAI4 = '';
                        } else {
                            value.NILAI3 = parseFloat(value.NILAI3);
                        }
                        if (value.NO_LOT_REAGENT === null) {
                            value.NO_LOT_REAGENT = '';
                        } else {
                            value.NO_LOT_REAGENT = value.NO_LOT_REAGENT;
                        }
                        if (value.ED_REAGENT === null) {
                            value.ED_REAGENT = '';
                        } else {
                            var tanggalExpDateReagen = (value.ED_REAGENT).split(' ');
                            value.ED_REAGENT =tanggalExpDateReagen[0];
                        }


                        // if (parseInt(value.NO_URUT) > no_urut) {
                        //     no_urut = parseInt(value.NO_URUT);
                        //     $('#inputTglSkrinning').val(tanggal[0]);
                        //     $('#inputJamSkrinning').val(tanggal[1]);
                        // }
                        if (parseInt(value.IS_CEKAL) === 1) {
                            $('#radStatusCekal').prop('checked', true);
                            //$('#txtAlasanCekal').prop('readOnly', false);
                            //$('#txtAlasanCekal').val(value.ALASAN_CEKAL);
                            if(pencekalan) {
                                $('#slctAlasanCekal').val(pencekalan.KODE_CEKAL);
                                $('#hiddenIsCekalPermanen').val(pencekalan.IS_CEKAL_PERMANEN);
                                $('#hiddenLamaCekal').val(pencekalan.LAMA_CEKAL);
                                $('#txtAlasanCekal').val(pencekalan.ALASAN_CEKAL);
                            }
                        }else{
                            $('#slctAlasanCekal').val('');
                            $('#hiddenIsCekalPermanen').val('');
                            $('#hiddenLamaCekal').val('');
                            $('#txtAlasanCekal').val('');
                        }

                        let dataAlat = response['dataAlat'];
                        let elmAlat = '';
                        $.each(dataAlat, function(i, val) {
                            elmAlat += '<option value="' + val.KODE + '">' + val.NAMA + '</option>';
                        });
                        $('#slctAlatUPTD').html(elmAlat);

                        if (value.RAU_KODE === null) {
                            $('#slctAlatUPTD').val('').trigger('change');
                        } else {
                           $('#slctAlatUPTD').val(value.RAU_KODE).trigger('change');
                           $('#alatUPTD').val(value.RAU_KODE);
                        }
                        if (value.KODE_PEGAWAI_PERIKSA === null) {
                            $('#selectDiperiksaOleh').val('').trigger('change');
                        } else {
                           $('#selectDiperiksaOleh').val(value.KODE_PEGAWAI_PERIKSA).trigger('change');
                        }
                        if (value.KODE_PEGAWAI_CEK === null) {
                            $('#selectDiCekOleh').val('').trigger('change');
                        } else {
                           $('#selectDiCekOleh').val(value.KODE_PEGAWAI_CEK).trigger('change');
                        }
                        $('#inputKodeRefSkrinning' + kode + '').val(kode);
                        tipe_metode = value.TIPE_METODE;
                        $('#metodeSkrinningDarah').val(tipe_metode);
                        if (value.KODE_TRANSAKSI !== null){ $('#inputKodeTransHasilKrinning' + kode + '').val(value.KODE_TRANSAKSI);}
                        if (value.NO_LOT_REAGENT !== null){ $('#inputNoLotReagen' + kode + '').val(value.NO_LOT_REAGENT); }
                        if (value.ED_REAGENT !== null){ $('#inputExpDateReagen' + kode + '').val(value.ED_REAGENT); }
                        if (value.NILAI !== null){ $('#inputNilaiSkrinning' + kode + '').val(value.NILAI); }
                        if (value.NILAI1 !== null){ $('#inputNilaiSkrinning1' + kode + '').val(value.NILAI1); } 
                        if (value.NILAI2 !== null){ $('#inputNilaiSkrinning2' + kode + '').val(value.NILAI2); }  
                        if (value.NILAI3 !== null){ $('#inputNilaiSkrinning3' + kode + '').val(value.NILAI3); }  
                        if (value.NILAI4 !== null){ $('#inputNilaiSkrinning4' + kode + '').val(value.NILAI4); }
                        if (parseInt(value.HASIL) === 1) {
                            $('#radReaktifSkrinning' + kode + '0').prop('checked', false);
                            $('#radReaktifSkrinning' + kode + '1').prop('checked', true);
                        } else if (parseInt(value.HASIL) === 0) {
                            $('#radReaktifSkrinning' + kode + '0').prop('checked', true);
                            $('#radReaktifSkrinning' + kode + '1').prop('checked', false);
                        }else {
                            $('#radReaktifSkrinning' + kode + '0').prop('checked', false);
                            $('#radReaktifSkrinning' + kode + '1').prop('checked', false);
                            $('#radReaktifSkrinning' + kode + '2').prop('checked', true);
                        }

                    });
                    if (parseInt(statusSkrinning) === 2) {
                        enable_form('formSkrinning', 'slctStatusSkrining');
                        $('#btnTambah, #btnUbah').prop('disabled', true);
                        $('#btnSimpan, #btnBatal,#slctStatusSkrining').prop('disabled', false);
                        $('#slctAlatUPTD').prop('disabled', false);
                        $('#selectDiperiksaOleh').prop('disabled', false);
                        clearFormForUpdate();
                    } else {
                        $('#btnUbah').prop('disabled', false);
                        disable_form('formSkrinning');
                    }
                } else {
                    $('#tableHasilSkrinning tbody').empty().append('<?php echo $mapRefSkrinning; ?>');
                    $('#btnSimpan,#slctStatusSkrining').prop('disabled', false);
                    enable_form('formSkrinning', 'slctStatusSkrining');
                    $('#slctAlatUPTD').prop('disabled', false);
                    $('#selectDiperiksaOleh').prop('disabled', false);
                    $('#radStatusCekal').prop('disabled', false);
                    if (aksi === "new"){
                        default_form_autofill_by_session();
                        $('.radMetodeSkrinning').prop('disabled',false);
                    }
                }
                $('.radMetodeSkrinning').prop('disabled',false);
                checkMetode(tipe_metode);
                checkNoRef();
                $('#dateTglExp01,#dateTglExp02,#dateTglExp03,#dateTglExp04,#dateTglExp05,#dateTglExp06,#dateTglExp07,#dateTglExp08').datetimepicker({
                    language: 'pt-BR',
                    autoclose: true,
                    format: 'dd-MM-yyyy',
                    pickTime: false,
                    autoclose: true
                });
                
                if(!response.valid) {
                    $('#btnTambah').prop('disabled', false);
                    $('#btnUbah, #btnSimpan, #btnBatal').prop('disabled', true);
                    clear_form('formSkrinning', 'inputNoKantong');
                    disable_form('formSkrinning', 'inputNoKantong');
                    $('#tableHasilSkrinning tbody').empty().append('<?php echo $mapRefSkrinning; ?>');
                    bootbox.alert(response.msg);
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                // Handle error response
                if (jqXHR.status === 412) {
                    console.error("Precondition Failed: ", jqXHR.responseText);
                    bootbox.alert("Session Anda Habis, Silahkan login ulang untuk melanjutkan");
                }
            },
            complete: function () {
                $("#loading").modal('hide');
            }
        });
    }

    $(document).on('click', '#btnListRefresh', function () {
        clear_form('formListSkrinning');
        $('#cbxListTglSkrinning').prop('checked', true);
        $('#inputListTglAwalSkrinning, #inputListTglAkhirSkrinning').val(getServerDate());
        $tableListSkrinning.clear().draw();
    });

    $(document).on('change', '#cbxListTglSkrinning', function () {
        if ($(this).is(':checked')) {
            $('#inputListTglAwalSkrinning, #inputListTglAkhirSkrinning').val(getServerDate());
        } else {
            $('#inputListTglAwalSkrinning, #inputListTglAkhirSkrinning').val('');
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

    $(document).on('focus', '#inputListNoKantongDonor', function () {
        $('#cbxListNoKantongDonor').prop('checked', true);
    });

    $(document).on('focus', '#inputListNoKartuDonor', function () {
        $('#cbxListNoKartuDonor').prop('checked', true);
    });

    $(document).on('focus', '#inputListNamaDonor', function () {
        $('#cbxListNamaDonor').prop('checked', true);
    });

    $(document).on('focus', '#inputListAlamatDonor', function () {
        $('#cbxListAlamatDonor').prop('checked', true);
    });

    $(document).on('blur', '#inputListNoKantongDonor', function () {
        if ($(this).val() === '') {
            $('#cbxListNoKantongDonor').prop('checked', false);
        }
    });

    $(document).on('blur', '#inputListNoKartuDonor', function () {
        if ($(this).val() === '') {
            $('#cbxListNoKartuDonor').prop('checked', false);
        }
    });

    $(document).on('blur', '#inputListNamaDonor', function () {
        if ($(this).val() === '') {
            $('#cbxListNamaDonor').prop('checked', false);
        }
    });

    $(document).on('blur', '#inputListAlamatDonor', function () {
        if ($(this).val() === '') {
            $('#cbxListAlamatDonor').prop('checked', false);
        }
    });

    $(document).on('change', '#inputListNoKantongDonor, #inputListNoKartuDonor, #inputListNamaDonor, #inputListAlamatDonor', function () {
        var noKantong = $('#inputListNoKantongDonor').val();
        var noKartu = $('#inputListNoKartuDonor').val();
        var namaDonor = $('#inputListNamaDonor').val();
        var alamatDonor = $('#inputListAlamatDonor').val();
        if (noKantong !== '' || noKartu !== '' || namaDonor !== '' || alamatDonor !== '') {
            $('#cbxListTglSkrinning').prop('checked', false);
        } else {
            $('#cbxListTglSkrinning').prop('checked', true);
        }
        $('#cbxListTglSkrinning').change();
    });

    function  load_hasil_skrinning(enable_alert) {
        $.ajax({
            url: "<?php echo site_url('uptd/trans_hasil_skrinning/load_hasil_skrinning') ?>",
            type: 'post',
            data: $('#formListSkrinning').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $("#loading").modal('show');
                $tableListSkrinning.clear().draw();
            },
            success: function (response) {
                $tableListSkrinning.rows.add(response['data']).draw();
                if (enable_alert !== false) {
                    if (response['msg']) {
                        bootbox.alert(response['msg']);
                    }
                }
            },
             error: function (jqXHR, textStatus, errorThrown) {
                // Handle error response
                if (jqXHR.status === 412) {
                    console.error("Precondition Failed: ", jqXHR.responseText);
                    bootbox.alert("Session Anda Habis, Silahkan login ulang untuk melanjutkan");
                }
            },
            complete: function () {
                $("#loading").modal('hide');
            }
        });
    }

    $(document).on('click', '#tableListSkrinning td:not(.td-aksi)', function () {
        var row = $(this).closest('tr');
        var data = $tableListSkrinning.row(row).data();
        var kode_labu = data.KODE_LABU;
        if (kode_labu) {
            clearKesimpulan();
            load_data_pendonor(kode_labu, '1');
        } else {
            bootbox.alert('Data tidak valid, silahkan refresh halaman');
        }
    });

    $(document).on('click', '.btnSterilUlang', function () {
        var row = $(this).closest('tr');
        var data = $tableListSkrinning.row(row).data();
        var kode_labu = data.KODE_LABU;
        if (kode_labu) {
            clearKesimpulan();
            $('#slctStatusSkrining').val('2').trigger('change');
            $('#slctStatusSkrining').prop('disabled',false);
            load_data_pendonor(kode_labu, '2');
        } else {
            bootbox.alert('Data tidak valid, silahkan refresh halaman');
        }
    });

    $(document).on('shown', '#modalHistSkrinning', function () {
        $tableHistSkrinning.columns.adjust();
    });

    $(document).on('hide', '#modalHistSkrinning', function () {
        $tableHistSkrinning.clear().draw();
    });

    $(document).on('click', '.btnHistSkrinning', function () {
        $('#modalHistSkrinning').modal('show');
        var row = $(this).closest('tr');
        var data = $tableListSkrinning.row(row).data();
        var kode_labu = data.KODE_LABU;
        $.ajax({
            url: "<?php echo site_url('uptd/trans_hasil_skrinning/load_hist_hasil_skrinning_item') ?>",
            type: 'post',
            data: {
                kode_labu: kode_labu
            },
            dataType: 'json',
            beforeSend: function () {
                $("#loading").modal('show');
            },
            success: function (response) {
                $tableHistSkrinning.rows.add(response['data']).draw();
                if (response['msg']) {
                    bootbox.alert(response['msg']);
                }
            },
             error: function (jqXHR, textStatus, errorThrown) {
                // Handle error response
                if (jqXHR.status === 412) {
                    console.error("Precondition Failed: ", jqXHR.responseText);
                    bootbox.alert("Session Anda Habis, Silahkan login ulang untuk melanjutkan");
                }
            },
            complete: function () {
                $("#loading").modal('hide');
            }
        });
    });

    $('#tableListSkrinning').on('click', 'tr', function () {
        if ($(this).hasClass('selected')) {
            clearKesimpulan();
            $(this).removeClass('selected');
        } else {
            clearKesimpulan();
            $tableListSkrinning.$('tr.selected').removeClass('selected');
            $(this).addClass('selected');
        }
    });

    $(document).on('click', '#btnModalCari', function () {
        $('#modalCariSkrinning').modal('show');
    });

    $(document).on('shown', '#modalCariSkrinning', function () {
        clear_form('formCariSkrinning');
        $tableCariSkrinning.clear().draw();
        $tableCariSkrinning.columns.adjust();
        $('#cbxCariTglDonor').prop('checked', true);
        $('#inputCariTglAwalDonor, #inputCariTglAkhirDonor').val(getServerDate());
    });
    $(document).on('click', '#btnShowSetDefaultVal', function () {
        $('#modalDefaultNilai').modal('show');
    });

    $(document).on('change', '#cbxCariTglDonor', function () {
        if ($(this).is(':checked')) {
            $('#inputCariTglAwalDonor, #inputCariTglAkhirDonor').val(getServerDate());
        } else {
            $('#inputCariTglAwalDonor, #inputCariTglAkhirDonor').val('');
        }
    });

    $(document).on('change', '#cbxCariNoKantongDonor', function () {
        if ($(this).is(':checked')) {
            $('#inputCariNoKantongDonor').focus();
        } else {
            $('#inputCariNoKantongDonor').val('');
        }
    });

    $(document).on('change', '#cbxCariNoFisikKantong', function () {
        if ($(this).is(':checked')) {
            $('#inputCariNoFisikKantong').focus();
        } else {
            $('#inputCariNoFisikKantong').val('');
        }
    });

    $(document).on('change', '#cbxCariNoKartuDonor', function () {
        if ($(this).is(':checked')) {
            $('#inputCariNoKartuDonor').focus();
        } else {
            $('#inputCariNoKartuDonor').val('');
        }
    });

    $(document).on('change', '#cbxCariNamaDonor', function () {
        if ($(this).is(':checked')) {
            $('#inputCariNamaDonor').focus();
        } else {
            $('#inputCariNamaDonor').val('');
        }
    });

    $(document).on('change', '#cbxCariAlamatDonor', function () {
        if ($(this).is(':checked')) {
            $('#inputCariAlamatDonor').focus();
        } else {
            $('#inputCariAlamatDonor').val('');
        }
    });

    $(document).on('focus', '#inputCariTglAwalDonor, #inputCariTglAkhirDonor', function () {
        $('#cbxCariTglDonor').prop('checked', true);
    });

    $(document).on('focus', '#inputCariNoKantongDonor', function () {
        $('#cbxCariNoKantongDonor').prop('checked', true);
    });

    $(document).on('focus', '#inputCariNoFisikKantong', function () {
        $('#cbxCariNoFisikKantong').prop('checked', true);
    });

    $(document).on('focus', '#inputCariNoKartuDonor', function () {
        $('#cbxCariNoKartuDonor').prop('checked', true);
    });

    $(document).on('focus', '#inputCariNamaDonor', function () {
        $('#cbxCariNamaDonor').prop('checked', true);
    });

    $(document).on('focus', '#inputCariAlamatDonor', function () {
        $('#cbxCariAlamatDonor').prop('checked', true);
    });

    $(document).on('blur', '#inputCariTglAwalDonor, #inputCariTglAkhirDonor', function () {
        if ($(this).val() === '') {
            $('#cbxCariTglDonor').prop('checked', false);
        }
    });

    $(document).on('blur', '#inputCariNoKantongDonor', function () {
        if ($(this).val() === '') {
            $('#cbxCariNoKantongDonor').prop('checked', false);
        }
    });

    $(document).on('blur', '#inputCariNoFisikKantong', function () {
        if ($(this).val() === '') {
            $('#cbxCariNoFisikKantong').prop('checked', false);
        }
    });

    $(document).on('blur', '#inputCariNoKartuDonor', function () {
        if ($(this).val() === '') {
            $('#cbxCariNoKartuDonor').prop('checked', false);
        }

    });

    $(document).on('blur', '#inputCariNamaDonor', function () {
        if ($(this).val() === '') {
            $('#cbxCariNamaDonor').prop('checked', false);
        }
    });

    $(document).on('blur', '#inputCariAlamatDonor', function () {
        if ($(this).val() === '') {
            $('#cbxCariAlamatDonor').prop('checked', false);
        }
    });

    $(document).on('change', '#inputCariNoKantongDonor, #inputCariNoKartuDonor, #inputCariNamaDonor, #inputCariAlamatDonor', function () {
        if ($(this).val()) {
            $('#cbxCariTglDonor').prop('checked', false);
        } else {
            $('#cbxCariTglDonor').prop('checked', true);
        }
        $('#cbxCariTglDonor').change();
    });

    $(document).on('click', '#btnCariRefresh', function () {
        clear_form('formCariSkrinning');
        $tableCariSkrinning.clear().draw();
    });

    function  load_cari_data() {
        $.ajax({
            url: "<?php echo site_url('uptd/trans_hasil_skrinning/load_cari_data') ?>",
            type: 'post',
            data: $('#formCariSkrinning').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $("#loading").modal('show');
                $tableCariSkrinning.clear().draw();
            },
            success: function (response) {
                $tableCariSkrinning.rows.add(response['data']).draw();
                if (response['msg']) {
                    bootbox.alert(response['msg']);
                }
            },
             error: function (jqXHR, textStatus, errorThrown) {
                // Handle error response
                if (jqXHR.status === 412) {
                    console.error("Precondition Failed: ", jqXHR.responseText);
                    bootbox.alert("Session Anda Habis, Silahkan login ulang untuk melanjutkan");
                }
            },
            complete: function () {
                $("#loading").modal('hide');
            }
        });
    }

    $(document).on('click', '#tableCariSkrinning tr', function () {
        var row = $(this).closest('tr');
        var data = $tableCariSkrinning.row(row).data();
        var kode_labu = data.kode_labu;
        if (kode_labu) {
            $('#modalCariSkrinning').modal('hide');
            load_data_pendonor(kode_labu, '1', 'new');
        } else {
            bootbox.alert('Data tidak valid, silahkan refresh halaman');
        }
    });


    $(document).on('change', '.inputNilaiSkrinning', function () {
        var nilai = ($(this).val()).replace(',', '.');
        var split_nilai = nilai.split('.');
        if (split_nilai[0] > 100000 || (split_nilai[0] == 100000 && typeof split_nilai[1] !== 'undefined')) {
            $(this).val('');
            bootbox.alert('Data tidak valid, imt tidak boleh lebih dari 100.000');
        } else {
            if (typeof split_nilai[1] !== 'undefined') {
                $(this).val(parseFloat(nilai).toFixed(2));
            } else {
                $(this).val(nilai);
            }
        }
    });

    // n_n
    // 28/11/2024
    // Get info pencekalan pendonor
    $(document).on("change","#slctAlasanCekal",function(){
        let data = $('#slctAlasanCekal option:selected').data();
        let alasanCekal = $('#slctAlasanCekal option:selected').text();

        console.log(data);

        $('#hiddenIsCekalPermanen').val(data.ispermanent);
        $('#hiddenLamaCekal').val(data.lamacekal);
        $('#txtAlasanCekal').val(alasanCekal);
    })

    $(document).on("change","#inputIsCekalPermanen",function(){
        if( $(this).is(':checked') ){
            $('#inputAlasanCekalPermanen').prop('disabled', false)
        }else{
            $('#inputAlasanCekalPermanen').prop('disabled', true)
        }
    })

    $(document).on("change","#inputAlasanCekalPermanen",function(){
        let text = $('#inputAlasanCekalPermanen option:selected').text();
        $('#inputHiddenAlasanCekalPermanen').val(text);
    })

    


</script>