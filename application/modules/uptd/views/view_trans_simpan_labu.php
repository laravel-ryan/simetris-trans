<style>
    .uppercase {
        text-transform: uppercase;
    }

    /* body {
        padding-bottom: 10px;
    } */

    .handsontable .currentRow {
        /*background-color: rgba(82, 168, 236, 0.8);*/
        /*background-color: rgba(203, 77, 53, 0.98);*/
        background-color: rgba(186, 74, 222, 0.88) !important;
    }

    .init-top {
        margin-top: -239px !important;
    }

    div.wrapper-judul {
        background-color: #333;
        color: #FFFFFF;
        margin: 0px;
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

    .input-small-cs {
        width: 60px;
    }

    .select-small {
        width: 170px !important;
    }

    .toggle-place-holder {
        position: absolute;
        border: 1px solid rgba(98, 148, 197, 0.63);
        height: 20px;
        width: 213px;
        background-color: rgba(185, 215, 99, 0.69);
        margin-top: -43px;
        color: black;
        text-align: center;
        font-size: 13px;
        padding-bottom: 0px;
    }

    .place-holder-text {
        margin-top: 2px;
    }

    .add-on {
        margin-top: 0px !important;
    }

    table.frm-container tr td:first-child {
        width: 120px;
    }

    .input-date {
        width: 90px;
    }

    /**********************
     * Styles for DataTable
     **********************/
    .ui-widget-header {
        font-weight: normal;
    }

    table.dataTable tr.odd td.sorting_1,
    table.dataTable tr.even td.sorting_1 {
        background-color: inherit;
    }

    table.dataTable tr {
        cursor: pointer;
    }

    table.dataTable tr.odd {
        background-color: #eeeeee;
    }

    div.header_caption {
        text-align: center;
        font-weight: bold;
        padding: 0 5px;
        height: 30px;
        line-height: 30px;
        border-width: 0 0 1px 0;
        border-style: solid;
    }

    .dataTables_length select {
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

    table.dataTable tr.selectedRow {
        background-color: #0088CC;
    }

    /*****END OF DATATABLE\'S STYLE***/

    .modal-medium-width {
        width: 850px !important;
        /* must be half of the width */
        margin-left: -425px;
    }

    .input-prepend .left-col {
        width: 120px;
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

    .input-prepend .small {
        width: 45px;
        /*margin-bottom: 2px;
        text-align: left;*/
    }

    #containerInfoJmlStokDarah input[type="text"] {
        text-align: right;
    }

    .row-spacer {
        margin-bottom: 10px;
    }

    table#tblDaftarLabuDarah tr td {
        border-bottom: 1px solid #bdbdbd;
    }
    form {
        margin: 0;
    }
</style>

<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;">UPTD - TRANSAKSI PENYIMPANAN LABU DARAH</span>
</div>

<div class="row-fluid well">
    <div class="row-fluid">
        <!-- <div class="span4">
            <legend>Form Simpan</legend>
            <form id="frmSimpanLabu" class="form-inline">
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputBarcodeKantongDarah">No. <i>Barcode</i></label>
                    </span>
                    <input id="inputBarcodeKantongDarah" type="text" name="barcodeKantongDarah" class="input-medium"
                           required>
                </div>
                <div class="input-prepend">
                    <span class="add-on left-col">
                        <label for="inputNoKantongDarah">No. Kantong</label>
                    </span>
                    <input id="inputNoKantongDarah" type="text" name="noKantongDarah" class="input-medium" readonly>
                </div>
                <button id="btnSimpan" type="button" class="btn btn-success btn-block" style="width: 74%;">
                    <i class="fa fa-lg fa-save"></i> Simpan
                </button>
            </form>
        </div> -->
        <div class="span8">
            <legend>Form Pecarian</legend>
            <form id="frmFilter" class="form-inline">
                <div class="row-fluid">
                    <div class="span7">
                        <div class="inputContainer">
                            <input type="checkbox" id="cbCariTanggalTerima" name="cbCariTanggalTerima" class="cbTanggal" value="1" checked>
                            <div class="input-prepend">
                                <span class="add-on left-col">
                                    <label for="inputTanggalAwal">Tgl. Terima</label>
                                </span>
                                <div id="dateTanggalAwal" class="input-append date">
                                    <input type="text" id="inputTanggalAwal" class="input-date date-masked" type="text" name="tanggalAwal" data-placement="bottom">
                                    <span class="add-on">
                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                    </span>
                                </div>
                                <span class="add-on left-col" style="width: 16px;">
                                    <label for="inputTanggalAkhir">s/d</label>
                                </span>
                                <div id="dateTanggalAkhir" class="input-append date">
                                    <input type="text" id="inputTanggalAkhir" class="input-date date-masked" type="text" name="tanggalAkhir" data-placement="bottom">
                                    <span class="add-on">
                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="inputContainer">
                            <input type="checkbox" id="cbCariTanggalKadaluarsa" name="cbCariTanggalKadaluarsa" class="cbTanggal" value="1">
                            <div class="input-prepend">
                                <span class="add-on left-col">
                                    <label for="inputTanggalAwalKadaluarsa">Tgl. Kadaluarsa</label>
                                </span>
                                <div id="dateTanggalAwal" class="input-append date">
                                    <input type="text" id="inputTanggalAwalKadaluarsa" class="input-date date-masked" type="text" name="tanggalAwalKadaluarsa" data-placement="bottom">
                                    <span class="add-on">
                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                    </span>
                                </div>
                                <span class="add-on left-col" style="width: 16px;">
                                    <label for="inputTanggalAkhir">s/d</label>
                                </span>
                                <div id="dateTanggalAkhir" class="input-append date">
                                    <input type="text" id="inputTanggalAkhirKadaluarsa" class="input-date date-masked" type="text" name="tanggalAkhirKadaluarsa" data-placement="bottom">
                                    <span class="add-on">
                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="inputContainer">
                            <input type="checkbox" id="cbCariBarcodeKantongDarah" name="cbCariBarcodeKantongDarah" value="1">
                            <div class="input-prepend">
                                <span class="add-on left-col">
                                    <label for="inputCariBarcodeKantongDarah"><i>Barcode</i> Kantong Darah</label>
                                </span>
                                <input id="inputCariBarcodeKantongDarah" type="text" name="barcodeKantongDarah" class="input-medium">
                            </div>
                        </div>
                        <div class="inputContainer">
                            <input type="checkbox" id="cbCariNoKantongDarah" name="cbCariNoKantongDarah">
                            <div class="input-prepend">
                                <span class="add-on left-col">
                                    <label for="inputCariNoKantongDarah">No. Kantong Darah</label>
                                </span>
                                <input id="inputCariNoKantongDarah" type="text" name="noKantongDarah" class="input-medium">
                            </div>
                        </div>
                    </div>
                    <div class="span5">
                        <div class="inputContainer">
                            <input type="checkbox" id="cbCariGolDarah" name="cbCariGolDarah" value="1">
                            <div class="input-prepend">
                                <span class="add-on left-col">
                                    <label for="selectCariGolDarah">Golongan Darah</label>
                                </span>
                                <?php showDropdownGolongandarah('name="golDarah" id="selectCariGolDarah" class="input-medium"'); ?>
                            </div>
                        </div>
                        <div class="inputContainer">
                            <input type="checkbox" id="cbCariKomponenDarah" name="cbCariKomponenDarah" value="1">
                            <div class="input-prepend">
                                <span class="add-on left-col">
                                    <label for="selectCariKomponenDarah">Komponen Darah</label>
                                </span>
                                <select id="selectCariKomponenDarah" name="komponenDarah" class="input-medium"></select>
                            </div>
                        </div>
                        <div class="inputContainer">
                            <input type="checkbox" id="cbStatusCrossMatch" name="cbStatusCrossMatch" value="1">
                            <div class="input-prepend">
                                <span class="add-on left-col">
                                    <label for="statusCrossMatch">Status CrossMatch</label>
                                </span>
                                <select id="statusCrossMatch" name="statusCrossMatch" class="input-medium">
                                    <option value="">...</option>
                                    <option value="3">Belum Crossmatch</option>
                                    <option value="4">Sudah Crossmatch</option>
                                </select>
                            </div>
                        </div>

                        <button id="btnSubmitCari" type="button" class="btn btn-info btn-block"><i class="fa fa-lg fa-search"></i> Cari</button>
                        <!-- <button id="btnCari" type="button" class="btn btn-info" style="margin-top: -2px;">
                            <i class="fa fa-lg fa-search"></i> Pencarian Lebih..
                        </button> -->
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="row-fluid well">
    <div class="row-fluid">
        <div class="row-fluid wrapper-judul">
            <div class="span3">
                <h4 class="judul">DAFTAR LABU DARAH</h4>
            </div>
            <div class="span9">
                <div class="btn-group right" style="margin-top: 6px; ">
                    <button type="button" id="btnDownload" class="btn btn-primary"><i class="fa fa-lg fa-download"></i> Download</button>
                </div>
            </div>
        </div>
    </div>
    <div class="row-fluid">
        <div style="position: relative">
            <div class="header_caption ui-widget-header ui-corner-top"></div>
            <div id="tblLoadingAnimationDaftarKunjunganDonor" class="small-spinner"
                 style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
        </div>
        <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
            <table id="tblDaftarLabuDarah">
                <thead>
                <tr>
                    <th>No.</th>
                    <th>No. Barcode</th>
                    <th>No. Kantong Darah</th>
                    <th>Golongan Darah</th>
                    <th>Jenis Darah</th>
                    <th>Tanggal Terima</th>
                    <th>Tanggal Kadaluarsa</th>
                    <th>Aksi</th>
                    <!--<th>Status</th>-->
                </tr>
                </thead>
                <tbody id="tbdDaftarLabuDarah"></tbody>
            </table>
        </div>
    </div>
</div>
<div class="row-fluid well" style="margin-bottom: 20px;">
    <div class="row-fluid wrapper-judul">
        <div class="span3">
            <h4 class="judul">INFO STOK DARAH</h4>
        </div>
        <div class="span9">
            <div class="btn-group right" style="margin-top: 6px; ">
                <button type="button" id="btnReload" class="btn btn-primary"><i class="fa fa-lg fa-refresh"></i> Muat
                    Ulang
                </button>
            </div>
        </div>
    </div>
    <div class="row-fluid" style="margin-top: 8px;">
        <form id="containerInfoJmlStokDarah" class="form-inline"></form>

    </div>
</div>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static"
     data-keyboard="false" data-default-loading-modal="">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="loading-notif" class="label label-important">Sedang memproses data. Mohon tunggu.</span>
    </div>
</div>

<!-- <?php $this->load->view('uptd/view_modal_cari_stok_kantong'); ?> -->
<?php $this->load->view('uptd/view_modal_alasan_pemusnahan'); ?>

<script type="text/javascript">
    $(document).ready(function () {
        var barcode = '';

            //                 clearFields('frmAlasanPemusnahan');
            // resetValidationForm('frmAlasanPemusnahan');
        var download = 0;
        toastr.options = {
            "closeButton": false,
            "debug": false,
            "newestOnTop": false,
            "progressBar": false,
            "positionClass": "toast-bottom-full-width",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };

        // window init
        initFormSimpanLabu();
        initInfoJmlStokDarah();
        $('.date-masked').inputmask('99-99-9999 99:99');
        $('.date-masked').val(getServerDate() + ' 00:00');
        $('.date').datetimepicker({
            language: 'pt-BR',
            pickTime: true,
            format: 'dd-MM-yyyy hh:mm',
            autoclose: true,
            endDate: new Date()
        });

        $('#inputBarcodeKantongDarah').inputmask({
            mask: "99999999x9",
            definitions: {
                'x': {
                    validator: "[A-Za-z]|[0-9]",
                    casing: "upper" //auto uppercasing 
                },
            },
            oncomplete: function (e) {
                var $this = $(this)
                ;

                $('#btnSimpan').click();
                e.preventDefault();
            }
        });

        $(document).on('keydown', '#inputBarcodeKantongDarah', function (event) {
            if (event.keyCode == 13) {
                var $this = $(this)
                    , barcodeKantongDarah = $this.val()
                ;
                event.preventDefault();
            }
        });

        function initFormSimpanLabu() {

            clearFields('frmSimpanLabu');
            resetValidationForm('frmSimpanLabu');

            $('#inputBarcodeKantongDarah').focus();

            $('#btnSimpan').prop('disabled', false);
            $('#btnBatal').prop('disabled', true);
        }


        function sha1(msg) {
            function rotate_left(n, s) {
                var t4 = (n << s) | (n >>> (32 - s));
                return t4;
            };
            function lsb_hex(val) {
                var str = "";
                var i;
                var vh;
                var vl;
                for (i = 0; i <= 6; i += 2) {
                    vh = (val >>> (i * 4 + 4)) & 0x0f;
                    vl = (val >>> (i * 4)) & 0x0f;
                    str += vh.toString(16) + vl.toString(16);
                }
                return str;
            };
            function cvt_hex(val) {
                var str = "";
                var i;
                var v;
                for (i = 7; i >= 0; i--) {
                    v = (val >>> (i * 4)) & 0x0f;
                    str += v.toString(16);
                }
                return str;
            };
            function Utf8Encode(string) {
                string = string.replace(/\r\n/g, "\n");
                var utftext = "";
                for (var n = 0; n < string.length; n++) {
                    var c = string.charCodeAt(n);
                    if (c < 128) {
                        utftext += String.fromCharCode(c);
                    }
                    else if ((c > 127) && (c < 2048)) {
                        utftext += String.fromCharCode((c >> 6) | 192);
                        utftext += String.fromCharCode((c & 63) | 128);
                    }
                    else {
                        utftext += String.fromCharCode((c >> 12) | 224);
                        utftext += String.fromCharCode(((c >> 6) & 63) | 128);
                        utftext += String.fromCharCode((c & 63) | 128);
                    }
                }
                return utftext;
            };
            var blockstart;
            var i, j;
            var W = new Array(80);
            var H0 = 0x67452301;
            var H1 = 0xEFCDAB89;
            var H2 = 0x98BADCFE;
            var H3 = 0x10325476;
            var H4 = 0xC3D2E1F0;
            var A, B, C, D, E;
            var temp;
            msg = Utf8Encode(msg);
            var msg_len = msg.length;
            var word_array = new Array();
            for (i = 0; i < msg_len - 3; i += 4) {
                j = msg.charCodeAt(i) << 24 | msg.charCodeAt(i + 1) << 16 |
                    msg.charCodeAt(i + 2) << 8 | msg.charCodeAt(i + 3);
                word_array.push(j);
            }
            switch (msg_len % 4) {
                case 0:
                    i = 0x080000000;
                    break;
                case 1:
                    i = msg.charCodeAt(msg_len - 1) << 24 | 0x0800000;
                    break;
                case 2:
                    i = msg.charCodeAt(msg_len - 2) << 24 | msg.charCodeAt(msg_len - 1) << 16 | 0x08000;
                    break;
                case 3:
                    i = msg.charCodeAt(msg_len - 3) << 24 | msg.charCodeAt(msg_len - 2) << 16 | msg.charCodeAt(msg_len - 1) << 8 | 0x80;
                    break;
            }
            word_array.push(i);
            while ((word_array.length % 16) != 14) word_array.push(0);
            word_array.push(msg_len >>> 29);
            word_array.push((msg_len << 3) & 0x0ffffffff);
            for (blockstart = 0; blockstart < word_array.length; blockstart += 16) {
                for (i = 0; i < 16; i++) W[i] = word_array[blockstart + i];
                for (i = 16; i <= 79; i++) W[i] = rotate_left(W[i - 3] ^ W[i - 8] ^ W[i - 14] ^ W[i - 16], 1);
                A = H0;
                B = H1;
                C = H2;
                D = H3;
                E = H4;
                for (i = 0; i <= 19; i++) {
                    temp = (rotate_left(A, 5) + ((B & C) | (~B & D)) + E + W[i] + 0x5A827999) & 0x0ffffffff;
                    E = D;
                    D = C;
                    C = rotate_left(B, 30);
                    B = A;
                    A = temp;
                }
                for (i = 20; i <= 39; i++) {
                    temp = (rotate_left(A, 5) + (B ^ C ^ D) + E + W[i] + 0x6ED9EBA1) & 0x0ffffffff;
                    E = D;
                    D = C;
                    C = rotate_left(B, 30);
                    B = A;
                    A = temp;
                }
                for (i = 40; i <= 59; i++) {
                    temp = (rotate_left(A, 5) + ((B & C) | (B & D) | (C & D)) + E + W[i] + 0x8F1BBCDC) & 0x0ffffffff;
                    E = D;
                    D = C;
                    C = rotate_left(B, 30);
                    B = A;
                    A = temp;
                }
                for (i = 60; i <= 79; i++) {
                    temp = (rotate_left(A, 5) + (B ^ C ^ D) + E + W[i] + 0xCA62C1D6) & 0x0ffffffff;
                    E = D;
                    D = C;
                    C = rotate_left(B, 30);
                    B = A;
                    A = temp;
                }
                H0 = (H0 + A) & 0x0ffffffff;
                H1 = (H1 + B) & 0x0ffffffff;
                H2 = (H2 + C) & 0x0ffffffff;
                H3 = (H3 + D) & 0x0ffffffff;
                H4 = (H4 + E) & 0x0ffffffff;
            }
            var temp = cvt_hex(H0) + cvt_hex(H1) + cvt_hex(H2) + cvt_hex(H3) + cvt_hex(H4);
            return temp.toLowerCase();
        }

        function initInfoJmlStokDarah() {
            $.ajax({
                url: '<?php echo site_url('uptd/trans_simpan_labu/loadInfoJmlDarahPerGolongan'); ?>',
                type: 'post',
                dataType: 'json',
                data: {},
                beforeSend: function () {
                    showLoadingNotification('Sedang memuat info stok darah. Mohon Tunggu..');
                }
            }).done(function (response) {
                var html = '';
                var dataLength = response.dataGolDarah.length;
                var tmpDataCounter = 1;
                var namaKomponen = '';
                var dataWarna = response.dataWarnaGolDarah;
                $.each(response.dataGolDarah, function (index, row) {
                    if (tmpDataCounter % 2 !== 0) {
                        html += '<div class="row-fluid row-spacer">';
                    }
                    html += '<div class="span6" style="background-color: ' + dataWarna[index] + '; padding: 10px;">';

                    var style = '';
                    if (index.toLowerCase() == 'o') {
                        style = 'style="color: #ffffff;"';
                    }

                    html += '<h5 ' + style + '>Golongan Darah ' + index + '</h5>';
                    $.each(row, function (i, val) {
                        namaKomponen = i.toUpperCase().replace(/\_/g, ' ');


                        html += '<div class="input-prepend input-append" style="margin-right: 8px;">';
                        html += '<span class="add-on left-col">';
                        html += '<label for="">' + namaKomponen + '</label>';
                        html += '</span>';
                        html += '<input type="text" name="" class="input-small" readonly value="' + val + '">';
                        html += '<span class="add-on">';
                        html += 'Kantong';
                        html += '</span>';
                        html += '</div>';
                    });
                    html += '</div>';


                    if (tmpDataCounter % 2 === 0) {
                        html += '</div>';
                    } else {
                        // in case data length is odd
                        if (tmpDataCounter === dataLength) {
                            html += '</div>';
                        }
                    }

                    tmpDataCounter++;
                });

                $('#containerInfoJmlStokDarah').html(html);

            }).fail(function () {

            }).always(function () {
                hideLoadingNotification();
            });
        }

        var tblDaftarLabuDarahInitialized = false;
        var $tblDaftarLabuDarah = $('#tblDaftarLabuDarah').DataTable({
            scrollY: "320px",
            scrollX: false,
            processing: true,
            serverSide: true,
            paging: true,
            order: [[1, "desc"]],
            dom: 'ltipr',
            ajax: {
                url: '<?php echo site_url('uptd/trans_simpan_labu/loadDataLabuDarah'); ?>',
                type: 'post',
                dataType: 'json',
                data: function (data, settings) {
        		    if (tblDaftarLabuDarahInitialized) {
                            	var frmCariStokKantong = $('#frmCariStokKantong').serializeObject()
                                , frmFilter = $('#frmFilter').serializeObject()
                                , result = $.extend({}, frmFilter, frmCariStokKantong, data);
                            	
                            	return result;
        		    }
                }
            },
            columns: [
                {data: "rowNumber", name: "no", className: 'col-right nowrap', orderable: false},
                {data: "barcodeKantongDarah", className: 'col-center nowrap'},
                {data: "noKantongDarah", className: 'col-center nowrap'},
                {data: "golonganDarahNama", className: 'col-center nowrap'},
                {data: "jenisDarahNama", className: 'nowrap'},
                {data: "tanggalTerima", className: 'col-center nowrap'},
                {data: "tanggalKadaluarsa", className: 'col-center nowrap'},
                {
                    data: null,
                    className: 'col-center',
                    render: function (data, type, row) {
                        let buttonAksi = '';
                        if (data.statusLokasiLabuDarahKode == '3') {
                            buttonAksi = '<button class="btn btn-danger pemusnahan" data="' + data.barcodeKantongDarah + '"><i class="fa fa-lg fa-times-circle"></i> Pemusnahan</button>';
                        }
                        else if (data.statusLokasiLabuDarahKode == '4') {
                            buttonAksi = '<button class="btn btn-danger batalPakai" data="' + data.barcodeKantongDarah + '"><i class="fa fa-lg fa-times-circle"></i> Batal Pakai</button>';
                        }
                        return buttonAksi;
                    },
                },
                /*,{
                 data: null,
                 name: 'statusLokasiLabuDarahTeks',
                 className: 'col-center',
                 render: function (data, type, full, meta) {
                 var addClass = '';

                 var html = '<span class="labelStatusLabuDarah label ' + addClass + '">' + data.statusLokasiLabuDarahTeks + '</span>';
                 return html;
                 }
                 }*/
            ],
            rowCallback: function (row, data, index) {
                //var no = index + 1;

                //$(row).find('td:eq(0)').html(no);
                var kodeWarnaGolonganDarah = data.kodeWarnaGolonganDarah;
                $(row).css({"background-color": kodeWarnaGolonganDarah});
                if (data.golonganDarahNama && data.golonganDarahNama.toLowerCase() == 'o') {
                    $(row).css({color: '#ffffff'});
                } else {
                    $(row).css({color: '#333333'});
                }
    	    },
    	    initComplete: function (settings, json) {
    	    	tblDaftarLabuDarahInitialized = true;
    	    }			
        });

        $('#btnDownload').on('click', function() {
            if (download == 1) {
                var frmCariStokKantong = $('#frmCariStokKantong').serializeObject();
                var frmFilter = $('#frmFilter').serializeObject();
                var params = $.extend({}, frmFilter, frmCariStokKantong);
                var urldownload = "<?php echo site_url('uptd/trans_simpan_labu/exportExcel') ?>" + "?" + $('#frmCariStokKantong').serialize();// + $('#frmFilter').serialize();
                $.fileDownload(urldownload, {
                    preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
                    failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>"
                });
                return false;
            } else {
                //toastr.error('Harap melakukan filter pencarian sebelum download.');
                var frmCariStokKantong = $('#frmCariStokKantong').serializeObject();
                var frmFilter = $('#frmFilter').serializeObject();
                var params = $.extend({}, frmFilter, frmCariStokKantong);
                var urldownload = "<?php echo site_url('uptd/trans_simpan_labu/exportExcel') ?>" + "?" + $('#frmFilter').serialize();
                $.fileDownload(urldownload, {
                    preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
                    failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>"
                });
                return false;
            }
        });

        $('#btnSimpan').on('click', function (event) {
            if ($('#frmSimpanLabu').valid()) {

                var disabled = $('#frmSimpanLabu').find(':disabled');

                // enable the element temporarily
                disabled.each(function (i, val) {
                    $(val).prop('disabled', false);
                });
                // get the complete form include the disabled element
                var form = $('#frmSimpanLabu').serializeObject();

                // reset to disabled
                disabled.each(function (i, val) {
                    $(val).prop('disabled', true);
                });

                $('#cbCariToday').prop('checked', true);
                $('#cbCariAll').prop('checked', false);
                $('#cbCariCrossmatch').prop('checked', false);

                $.ajax({
                    url: '<?php echo site_url('uptd/trans_simpan_labu/simpan'); ?>',
                    type: 'post',
                    dataType: 'json',
                    data: {
                        frmSimpanLabu: form
                        //frmFilter: $('#frmFilter').serializeObject()
                    },
                    beforeSend: function () {
                        showLoadingNotification("Sedang menyimpan. Mohon tunggu..");
                    },
                    success: function (response) {
                        $tblDaftarLabuDarah.clear().draw();
                        if (response.status) {
                            $('#inputBarcodeKantongDarah').val('');

                            initInfoJmlStokDarah();


                            $tblDaftarLabuDarah.ajax.reload(function (response) {

                                $tblDaftarLabuDarah.columns.adjust();
                                if (!response.status) {
                                    toastr.warning(response.msg);
                                }
                            });
                        }

                        if (response.data.noKantongDarah) {
                            $('#inputNoKantongDarah').val(response.data.noKantongDarah);
                        } else {
                            $('#inputNoKantongDarah').val('');
                        }

                        bootbox.alert(response.msg, function () {
                            $('#inputBarcodeKantongDarah').focus();
                        });

                    },
                    error: function () {

                        bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                    },
                    complete: function () {
                        hideLoadingNotification();
                    }
                });
            }

            event.preventDefault();
        });

        $(document).on('change', '#cbCariToday, #cbCariAll, #cbCariCrossmatch', function () {
            download = 0;
            var $this = $(this)
                , currentElmId = $this.prop('id')
            ;
            if ($this.is(':checked')) {
                if (currentElmId == 'cbCariToday') {
                    $('#cbCariAll').prop('checked', false);
                    $('#cbCariAll').next('label').find('span').removeClass('label-info');

                    $('#cbCariCrossmatch').prop('checked', false);
                    $('#cbCariCrossmatch').next('label').find('span').removeClass('label-info');
                } else if (currentElmId == 'cbCariAll') {
                    $('#cbCariToday').prop('checked', false);
                    $('#cbCariToday').next('label').find('span').removeClass('label-info');

                    $('#cbCariCrossmatch').prop('checked', false);
                    $('#cbCariCrossmatch').next('label').find('span').removeClass('label-info');
                } else if (currentElmId == 'cbCariCrossmatch') {
                    $('#cbCariAll').prop('checked', false);
                    $('#cbCariAll').next('label').find('span').removeClass('label-info');

                    $('#cbCariToday').prop('checked', false);
                    $('#cbCariToday').next('label').find('span').removeClass('label-info');
                }

                $this.next('label').find('span').addClass('label-info');

                clearFields('frmCariStokKantong', '#inputTanggalAwal, #inputTanggalAkhir');

            } else {
                $this.prop('checked', true);
            }

            showLoadingNotification();
            $tblDaftarLabuDarah.ajax.reload(function (response) {

                $tblDaftarLabuDarah.columns.adjust();
                hideLoadingNotification();
                if (!response.status) {
                    toastr.warning(response.msg);
                }
            });
        });

        $(document).on('click', '#btnCari', function () {
            $('#mdlCariStokKantong').modal('show');
        });

        $(document).on('click', '.pemusnahan', function () {
            $('#frmAlasanPemusnahan').trigger("reset");
            barcode = $(this).attr('data');
            $('#mdlAlasanPemusnahan').modal('show');
        });

        $(document).on('click', '#btnSubmitCari', function () {
            download = 1;
            showLoadingNotification();
            $tblDaftarLabuDarah.ajax.reload(function (response) {

                $tblDaftarLabuDarah.columns.adjust();
                hideLoadingNotification();
                if (!response.status) {
                    toastr.warning(response.msg);
                }

                $('#mdlCariStokKantong').modal('hide');
            });
        });

        $(document).on('click', '#btnBatal', function () {
            initFormSimpanLabu();
        });

        $(document).on('click', '#btnReload', function () {
            initInfoJmlStokDarah();
        });
        $(document).on('click', '#btnSubmitAlasan', function () {

            var xxx = $('#password').val();
            var alasan = $('#alasan_pemusnahan').val();
            var password = sha1(String(xxx));
            $.ajax({

                url: '<?php echo site_url('uptd/trans_simpan_labu/pemusnahan'); ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    id: barcode,
                    alasan: alasan,
                    password: password,
                }
                ,
                beforeSend: function () {
                    showLoadingNotification("Sedang memproses. Mohon tunggu..");
                },
                success: function (response) {
                    hideLoadingNotification();
                    $tblDaftarLabuDarah.ajax.reload(function (response) {
                        $('#mdlAlasanPemusnahan').modal('hide');

                        $tblDaftarLabuDarah.columns.adjust();
                        hideLoadingNotification();
                        if (!response.status) {
                            toastr.warning(response.msg);
                        }
                        initInfoJmlStokDarah();
                    });
                    bootbox.alert(response.msg, function () {
                    });
                },
                error: function () {
                    hideLoadingNotification();
                    bootbox.alert("Terjadi kesalahan saat menghubungi server. Silakan coba lagi.", function () {
                    });
                },
                /*complete: function () {
                    hideLoadingNotification();
                }*/
            });
        });

		var jenisDarahOptions = jsonToOptions(<?php jsonJenisDarah(TRUE); ?>);
		$('#selectCariKomponenDarah').html(jenisDarahOptions);

        $('#frmFilter').find('input, select, textarea').each(function () {
            var $this = $(this);

            if ($this.is('[type="checkbox"]')) {
                $this.on('change', function () {
                    if ($this.is(':checked')) {
                        $this.next().find('input').focus();
                    } else {
                        if($this.hasClass('cbTanggal')) {
                            $this.closest('.inputContainer').find('input:text').val(getServerDate() + ' 00:00');
                        } else {
                            $this.closest('.inputContainer').find('input:text, select').val('');
                        }
                    }
                });
            } else {
                $this.on('focus', function () {
                    $this.closest('div.inputContainer').find('[type="checkbox"]').prop('checked', true);
                });

                $this.on('keydown', function (e) {
                    if (e.keyCode == 13) {
                        $('#btnSubmitCari').click();
                    }
                });
            }
        });
    }); // end of document ready
</script>
<script type="text/css" src="<?php echo base_url() ?>assets/css/global/global-function.css"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>