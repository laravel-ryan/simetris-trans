<style>
        .tanggal_cari{
                width:60px;
        }
        .modal-extra-width{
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
        .htCore th {
                font-weight: bold;
                vertical-align: middle;
        }
        body {
                padding-bottom: 40px;
        }
        dl {
                margin-top: 0px;
                width:100%;
        }
        dt {
                float:left;
                width:10%; 
                margin: 2px;
                font-weight: normal;
        }
        dd {
                float:left;
                width:80%;
                margin: 2px;
        }
</style>

<form id="frmPreviewLaporan">
        <div class="btn-group">
        </div>

        <span class="blinker right">SDM - INFORMASI KETERLAMBATAN</span>
        <div class="row-fluid well">
                <table>
                        <tr>
                                <td style="width: 55px;">Unit Kerja</td>
                                <td>
                                        <?php showDropdownSatkerByUserPrivilege('name="satker" id="satker" style="width: 350px;"'); ?>
                                </td>
                                <td style="padding-left: 10px; padding-right: 5px">Tanggal</td>
                                <td colspan="2">
                                        <div id="dateTanggal" class="input-append date">
                                                <input class="input-small" style="top:5px" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggal" id="inputTanggal" data-placement="bottom" readonly>
                                                <span class="add-on">
                                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                                </span>
                                        </div>
                                </td>
                                <td style="padding-left: 10px;">
                                        <div class="btn-group">
                                                <div class="input-prepend">
                                                        <span class="add-on">Interval Refresh</span>
                                                </div>
                                                <select name="autoRefresh" id="inputAutoRefresh" style="width:86px;">
                                                        <option value="60000">1 Menit</option>
                                                        <option value="300000">5 Menit</option>
                                                        <option value="600000">10 Menit</option>
                                                </select>
                                        </div>
                                        <div class="btn-group">
                                                <button type="button" id="btnOk" class="btn btn-primary"><i class="icon-refresh icon-white"></i>Ya</button>
                                                <button type="button" id="btnDisableAutoRefresh" class="btn btn-danger" disabled><i class="icon-ban-circle icon-white"></i>Nonaktifkan <i>Auto Refresh</i></button>
                                        </div>
                                </td>
                        </tr>
                </table> 
        </div>
        <div class="row-fluid well">
                <fieldset>
                        <!--<legend>Laporan Ringkas Kehadiran Karyawan/Pegawai</legend>-->

                        <div class="span12" style="margin-left: 0px;">
                                <div id="htContent"></div>
                        </div>
                </fieldset>
                <h5 style="text-decoration: underline; margin-top: 10px;">>> Informasi Statistik Daftar Keterlambatan: </h5>
                <dl>
                        <dt><b>Unit Kerja</b></dt>
                        <dd>:&nbsp;<b><span id="statSatker"></span></b></dd>
                        <dt><b>Total Pegawai</b></dt>
                        <dd>:&nbsp;<b><span id="statTotalPegawai"></span></b></dd>
                        <dt>Sudah Absen</dt>
                        <dd>:&nbsp;<span id="statSudahAbsen"></span></dd>
                        <dt>Belum Absen</dt>
                        <dd>:&nbsp;<span id="statBelumAbsen"></span></dd>
                        <dt>Ijin/Cuti</dt>
                        <dd>:&nbsp;<span id="statIjinCuti"></span></dd>
                        <dt>Libur</dt>
                        <dd>:&nbsp;<span id="statLibur"></span></dd>
                        <dt>Terlambat</dt>
                        <dd>:&nbsp;<span id="statTerlambat"></span></dd>
                </dl>
        </div>
</form>

<!--BEGIN LOADING MODAL------------------------------------------------------------------------------------------------------------->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
        <div class="spinner"></div>
        <div class="div-notif">
                <span id="loading-notif" class="label label-important">Loading...</span>
        </div>
</div>
<!--END OF LOADING MODAL------------------------------------------------------------------------------------------------------------->

<script type="text/javascript">
        $(document).ready(function () {
                /***************************************************************************
                 * GLOBAL VAR
                 ***************************************************************************/
                var $htContent = $('#htContent'),
                                $htInstance = $htContent.handsontable('getInstance'),
                                $inputTanggal = $('#inputTanggal'),
                                dataDaftarHadir = [],
                                interval = null,
                                _gAjaxRequest = null
                                ;

                var date_validator_regexp = /^\d{2}\/\d{2}\/\d{4}$/,
                                time_validator_regexp = /^\d{2}\:\d{2}$/
                                ;

                $('#inputTanggal').val(getServerDate());

                $('.date').datetimepicker({
                        format: 'dd-MM-yyyy',
                        pickTime: false,
                        endDate: currentDate(getServerDate()),
                        autoclose: true
                });

                function currentDate(strDate) {
                        splitDate = strDate.split('-');
                        d = splitDate[0];
                        m = splitDate[1];
                        y = splitDate[2];

                        dNumber = parseInt(d);
                        mNumber = parseInt(m) - 1;


                        return new Date(y, mNumber, dNumber, 23, 59, 59);
                }

                // INIT
                $('#satker').select2();
                initTable();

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

                $(document).on('click', '#btnOk', function () {
                        $('#btnDisableAutoRefresh').prop('disabled', false);

                        loadDaftarHadir();

                        clearInterval(interval);
                        interval = setInterval(function () {
                                loadDaftarHadir();
                        }, $('#inputAutoRefresh').val());
                });

                $(document).on('change', '#inputAutoRefresh', function () {
                        $('#btnDisableAutoRefresh').prop('disabled', false);

                        loadDaftarHadir();

                        clearInterval(interval);
                        interval = setInterval(function () {
                                loadDaftarHadir();
                        }, $('#inputAutoRefresh').val());
                });

                $(document).on('click', '#btnDisableAutoRefresh', function () {
                        clearInterval(interval);
                        $('#btnDisableAutoRefresh').prop('disabled', true);
                });

                function loadDaftarHadir() {
                        if(_gAjaxRequest) {
                                _gAjaxRequest.abort();
                        }
                        _gAjaxRequest = $.ajax({
                                url: "<?php echo site_url('sdm/info_keterlambatan/loadDaftarHadir'); ?>",
                                type: 'post',
                                dataType: 'json',
                                data: {
                                        tanggal: $inputTanggal.val(),
                                        msuKode: $('#satker').val()
                                },
                                beforeSend: function () {
                                        showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
                                },
                                success: function (response) {
                                        //console.log(response);

                                        $htInstance.selectCell(0, 0);
                                        $htInstance.loadData(response.dataDaftarHadir);

                                        $('#statSatker').html($('#satker :selected').text());
                                        $('#statTotalPegawai').html(response.totalPegawai);
                                        $('#statBelumAbsen').html(response.jumlahBelumAbsen);
                                        $('#statSudahAbsen').html(response.jumlahSudahAbsen);
                                        $('#statIjinCuti').html(response.jumlahIjinCuti);
                                        $('#statLibur').html(response.jumlahLibur);
                                        $('#statTerlambat').html(response.jumlahTerlambat);
                                },
                                error: function (jqXHR) {

                                },
                                complete: function (jqXHR) {
                                        hideLoadingNotification();
                                }
                        });
                }

                /***********************************************************************
                 * HT SECTION
                 **********************************************************************/
                function initTable() {
                        $htContent.handsontable({
                                data: dataDaftarHadir,
                                readOnly: true,
                                startRows: 1,
                                height: 350,
                                currentRowClassName: 'currentRow',
                                scrollH: 'auto',
                                scrollV: 'auto',
                                stretchH: 'all',
                                rowHeaders: true,
                                minRows: 1,
                                multiSelect: true,
                                copyRowsLimit: 5000,
                                fillHandle: false,
                                removeRowPlugin: true,
                                enterMoves: {row: 0, col: 1},
                                enterBeginsEditing: false,
                                dataSchema: {
                                        nip: null,
                                        nama: null,
                                        jamKerjaMulai: null,
                                        jamHadirDatang: null,
                                        datangTerlambat: null,
                                        keterangan: null
                                },
                                colWidths: [90, 150, 80, 80, 80, 80, 80, 80],
                                colHeaders: [
                                        '<?=strtoupper(LABEL_NIP)?> PEGAWAI',
                                        'NAMA PEGAWAI',
                                        'JAM SHIFT MULAI',
                                        'JAM DATANG',
                                        'TERLAMBAT',
                                        'KETERANGAN',
                                ],
                                afterGetColHeader: function (col, TH) {
                                        /*if(col == 2 || col == 3) {
                                         TH.colSpan = 2;
                                         var second_tr = '<tr><th>MULAI</th><th>SELESAI</th><th>DATANG</th><th>PULANG</th></tr>';
                                         $('#htContent table.htCore thead tr:eq(1)').remove();
                                         $('#htContent table.htCore thead').append(second_tr);
                                         $('#htContent table.htCore thead tr:eq(0) th:eq(0)').prop('rowSpan', 2);
                                         } else {
                                         TH.rowSpan = 2;
                                         }*/
                                },
                                columns: [
                                        {
                                                data: 'nip',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'nama',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'jamKerjaMulai',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'jamHadirDatang',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'datangTerlambat',
                                                type: 'text',
                                                readOnly: true
                                        },
                                        {
                                                data: 'keterangan',
                                                type: 'text',
                                                readOnly: true
                                        },
                                ]
                        });
                        $htInstance = $htContent.handsontable('getInstance');
                }
        }); // end of document ready
</script>