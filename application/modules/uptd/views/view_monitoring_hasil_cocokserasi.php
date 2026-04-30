<style>
    .add-on {
        margin-top: 0px !important;
    }

    div.wrapper-judul {
        background-color: #333;
        color: #FFFFFF;
        margin: 0px;
        text-align: justify;
        width: 100%;
    }

    h4.judul {
        display: inline-block;
        margin: 10px;
        padding: 0px;
        color: #FFFFFF;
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

    #divContentLaporan {
        color: #000000;
    }

    #tableLaporan .no {
        background-color: #EEE;
    }

    /* BEGIN HUGE DATATABLE*/
    table.dataTable tbody tr.selected {
        background-color: #B0BED9 !important;
    }

    table.dataTable {
        width: 100% !important;
        border-collapse: collapse;
    }

    table.dataTable thead {
        background-color: #EEE !important;
    }

    table.dataTable thead tr th {
        border-bottom: none !important;
        border-left: 1px solid #ccc !important;
        border-right: 1px solid #ccc !important;
        border-top: 1px solid #ccc !important;
    }

    table.dataTable td {
        padding: 3px 10px !important;
        border: 1px solid #CCC !important;
    }

    table.dataTable tr.odd {
        background-color: #FCFAF0;
    }

    .dataTables_wrapper .dataTables_filter {
        float: none;
        text-align: left;
        padding: 10px 0px;
    }
</style>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static"
     data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span>
    </div>
</div>
<div class="row-fluid">
    <span class="blinker right">UPTD - MONITORING UJI COCOK SERASI</span>
</div>
<br>
<div id="divContentLaporan" class="span12 well">
    <div class="bs-docs-example">
        <div class="row-fluid">
            <form id="formCari" method="POST">
                <legend><h4>FILTER PENCARIAN</h4></legend>
                <div class="span5">
                    <table>
                        <tr>
                            <td><label for="cbxBarcode"><input type="checkbox" id="cbxBarcode"/>&nbsp;No.
                                    Barcode</label></td>
                            <td><input type="text" id="barcode" name="barcode" class="input-large"/></td>
                        </tr>
                        <tr>
                            <td><label for="cbxFisik"><input type="checkbox" id="cbxFisik"/>&nbsp;No. Fisik</label></td>
                            <td><input type="text" id="fisik" name="fisik" class="input-large"/></td>
                        </tr>
                        <tr>
                            <td><label for="cbxGoldar"><input type="checkbox" id="cbxGoldar"/>&nbsp;Golongan
                                    Darah</label></td>
                            <td>
                                <select name="goldar" id="goldar" class="dropDown">
                                    <option value="">...</option>
                                    <option value="1">A</option>
                                    <option value="2">B</option>
                                    <option value="3">AB</option>
                                    <option value="4">O</option>
                                    <option value="5">TIDAK TAHU</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td></td>
                        </tr>
                    </table>
                </div>
                <div class="span5">
                    <table>
                        <tr>
                        <tr>
                            <td><label for="cbxStatus"><input type="checkbox" id="cbxStatus"/>&nbsp;Status</td>
                            <td>
                                <select name="status" id="status" class="dropDown">
                                    <option value="1">Sudah Crosmatch</option>
                                    <option value="2">Sudah Terdistribusi</option>
                                    <option value="3">Batal Crosmatch</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="cbxTglPengolahan"><input type="checkbox" id="cbxTglPengolahan"/>&nbsp;Tgl.
                                    Permintaan Darah</label></td>
                            <td>
                                <div id="awal" class="input-append date">
                                    <input type="text" id="awal" name="awal" class="input-mini"
                                           data-format="dd-MM-yyyy"/>
                                    <span class="add-on"><i data-date-icon="icon-calendar"></i></span>
                                </div> &nbsp;s/d
                                <div id="akhir" class="input-append date">
                                    <input type="text" id="akhir" name="akhir" class="input-mini"
                                           data-format="dd-MM-yyyy"/>
                                    <span class="add-on"><i data-date-icon="icon-calendar"></i></span>
                                </div>
                            </td>
                        </tr>
                        </tr>
                        <tr>
                            <td>
                                <div class="btn-group">
                                    <button type="button" id="btnRefresh" class="btn btn-success"><i
                                                class="icon-white icon-refresh"></i>Refresh
                                    </button>
                                    <button type="submit" id="btnCari" class="btn btn-info"><i
                                                class="icon-white icon-search"></i>Cari
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
            </form>
        </div>
        <div class="row-fluid">
            <form id="frmSimpanOlahDarah">
                <div style="position: relative">
                    <div class="header_caption ui-widget-header ui-corner-top"></div>
                    <div id="tblLoadingAnimationDaftarKunjunganDonor" class="small-spinner"
                         style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
                </div>
                <div class="ui-widget-header ui-corner-all ui-helper-clearfix">
                    <table id="tableLaporan">
                        <thead>
                        <tr>
                            <th>No.</th>
                            <th>No. <i>Barcode</i></th>
                            <th>No. Kantong Fisk</th>
                            <th>Tanggal Uji Tranfusi</th>
                            <th>No RM Pasien</th>
                            <th>Nama Pasien</th>
                            <th>Komponen</th>
                            <th>Tanggal ED</th>
                            <th>Golongan Darah</th>
                            <th>Rhesus</th>
                            <th>Uji</th>
                            <th>Hasil</th>
                            <th>Petugas</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody id="tableLaporan"></tbody>
                    </table>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $this->load->view('uptd/view_modal_release_stock'); ?>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global_pelayanan.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script>

    var $tableLaporan = '';

    $(document).ready(function () {

        $tableLaporan = $('#tableLaporan').DataTable({
            scrollY: true,
            scrollX: true,
            scrollCollapse: true,
            pagingType: 'full_numbers',
            pageLength: 15,
            bLengthChange: false,
            bFilter: true,
            columns: [
                {data: null, name: 'NO'},
                {data: 'barcode', name: 'barcode'},
                {data: 'fisik', name: 'fisik'},
                {data: 'tanggal', name: 'tanggal'},
                {data: 'nomr', name: 'nomr'},
                {data: 'nama', name: 'nama'},
                {data: 'produk', name: 'produk'},
                {data: 'ed', name: 'ed'},
                {data: 'goldar', name: 'goldar'},
                {data: 'rhesus', name: 'rhesus'},
                {data: 'uji', name: 'uji'},
                {data: 'hasil', name: 'hasil'},
                {data: 'petugas', name: 'petugas'},
                {
                    data: null,
                    className: 'col-center',
                    render: function (data, type, row) {
                        if (data.barcode) {
                            buttonAksi = '<button class="btn btn-danger" id="release" data="' + data.barcode + '"><i class="fa fa-lg fa-times-circle"></i>Release Stock</button>';
                        }
                        return buttonAksi;
                    },
                },
            ],
            rowCallback: function (row, data, index) {
                var page_info = $tableLaporan.page.info();
                var start = page_info.start;
                var no = start + index + 1;
                $(row).find('td:eq(0)').html(no);
                $('td', row).attr('nowrap', 'nowrap');
            }
        });

        $('#awal, #akhir').datetimepicker({
            language: 'pt-BR',
            autoclose: true,
            pickTime: false
        });

        $('#cbxTglPengolahan').prop('checked', true);

        $('#awal, #akhir').val(getServerDate());

        $('#formCari').validate({
            submitHandler: function (form) {
                load_data();
                return false;
            }

        });

        $(document).on('focus', '#awal, #akhir', function () {
            $(this).mask("99-99-9999");
        });

        $(document).on('change', '#cbxTglPengolahan', function () {
            if ($(this).is(':checked')) {
                $('#awal, #akhir').val(getServerDate());
            } else {
                $('#awal, #akhir').val('');
            }
        });
        $('#formCari').validate({
            submitHandler: function (form) {
                load_data();
                return false;
            }

        });

    });

    function load_data() {
        $.ajax({
            url: "<?php echo site_url('uptd/monitoring_hasil_cocokserasi/loadData') ?>",
            type: 'post',
            data: $('#formCari').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $("#loading").modal('show');
                $tableLaporan.clear().draw();
            },
            success: function (response) {
                $tableLaporan.rows.add(response['data']).draw();
                if (response['msg']) {
                    bootbox.alert(response['msg']);
                }
            },
            complete: function () {
                $("#loading").modal('hide');
            }
        });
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

    $(document).on('focus', '#awal, #akhir', function () {
        $(this).mask("99-99-9999");
    });

    $(document).on('click', '#release', function (e) {
        $('#frmRelease').trigger("reset");
        barcode = $(this).attr('data');
        getTempat(barcode);
        $('#mdlRelease').modal('show');
        e.preventDefault();
    });

    $(document).on('change', '#cbxTglPengolahan', function () {
        if ($(this).is(':checked')) {
            $('#awal, #akhir').val(getServerDate());
        } else {
            $('#awal, #akhir').val('');
        }
    });

    $(document).on('change', '#cbxBarcode', function () {
        if ($(this).is(':checked')) {
            $('#barcode').focus();
        } else {
            $('#barcode').val('');
        }
    });

    function getTempat(barcode) {
        var val = barcode;
        if (val.length) {
            $.ajax({
                url: "<?php echo site_url('uptd/monitoring_hasil_cocokserasi/loadTempat') ?>",
                type: 'post',
                data: {
                    key: val,
                    type: ''
                },
                success: function (respon) {
                    $("#tempat").html(respon);
                }
            });
        } else {
            $("#tempat").html('<option value="">...</option>');
        }
    }

    $(document).on('change', '#cbxGoldar', function () {
        if ($(this).is(':checked')) {
            $('#goldar').focus();
        } else {
            $('#goldar').val('');
        }
    });

    $(document).on('change', '#cbxFisik', function () {
        if ($(this).is(':checked')) {
            $('#fisik').focus();
        } else {
            $('#fisik').val('');
        }
    });

    $(document).on('change', '#cbxStatus', function () {
        if ($(this).is(':checked')) {
            $('#status').focus();
        } else {
            $('#status').val('');
        }
    });


    $(document).on('focus', '#barcode', function () {
        $('#cbxBarcode').prop('checked', true);
    });

    $(document).on('focus', '#goldar', function () {
        $('#cbxGoldar').prop('checked', true);
    });

    $(document).on('focus', '#fisik', function () {
        $('#cbxFisik').prop('checked', true);
    });

    $(document).on('blur', '#status', function () {
        if ($(this).val() === '') {
            $('#cbxStatus').prop('checked', false);
        }
    });

    $(document).on('click', '#btnRefresh', function () {
        clear_form('formCari');
        $('#cbxTglPengolahan').prop('checked', true);
        $('#awal, #akhir').val(getServerDate());
        $tableLaporan.clear().draw();
    });


    $('#tableLaporan tbody').on('click', 'tr', function () {
        if ($(this).hasClass('selected')) {
            $(this).removeClass('selected');
        } else {
            $tableLaporan.$('tr.selected').removeClass('selected');
            $(this).addClass('selected');
        }
    });

    $(document).on('click', '#btnSubmit', function () {

        var xxx = $('#password').val();
        var alasan = $('#alasan').val();
        var tempat = $('#tempat').val();
        var password = sha1(String(xxx));
        $.ajax({

            url: '<?php echo site_url('uptd/monitoring_hasil_cocokserasi/simpan'); ?>',
            type: 'post',
            dataType: 'json',
            data: {
                id: barcode,
                alasan: alasan,
                password: password,
                tempat: tempat,
            }
            ,
            beforeSend: function () {
                $("#loading").modal('show');
            },
            success: function (response) {
                $("#loading").modal('hide');

                    $tableLaporan.columns.adjust();
                                        $('#mdlRelease').modal('hide');
/*                $tableLaporan.ajax.reload(function () {
                    console.log(response); 
                    $('#mdlRelease').modal('hide');

                    $tableLaporan.columns.adjust();
                    $("#loading").modal('hide');
                    if (!response.status) {
                        toastr.warning(response.msg);
                    }
                });*/
                if (response['msg']) {
                    bootbox.alert(response['msg']);
                }
            },
            error: function () {
                $("#loading").modal('hide');
            },
        });
    });
</script>