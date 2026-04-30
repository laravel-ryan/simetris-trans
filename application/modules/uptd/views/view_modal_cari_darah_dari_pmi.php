<style>
.modal-extra-width { left: 30%; width: 80%; }
</style>

<div id="mdlCari" class="modal modal-extra-width hide fade" tabindex="-1" role="dialog" aria-labelledby="mdlCariLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="mdlCariLabel">Cari Data Penerimaan Darah PMI</h3>
    </div>
    <div class="modal-body">
        <div class="row-fluid">
            <form id="frmCari" method="POST" action="#" class="form-inline">
                <div class="inputContainer">
                    <input type="checkbox" id="cbCariBarcodeKantongDarah" name="cbCariBarcodeKantongDarah">
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputCariBarcodeKantongDarah"><i>Barcode</i> Kantong Darah</label>
                        </span>
                        <input id="inputCariBarcodeKantongDarah" type="text" name="inputCariBarcodeKantongDarah">
                    </div>
                </div>
                <div class="inputContainer">
                    <input type="checkbox" id="cbCariKodeFisik" name="cbCariKodeFisik">
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputCariKodeFisik">Kode Fisik</label>
                        </span>
                        <input id="inputCariKodeFisik" type="text" name="inputCariKodeFisik">
                    </div>
                </div>
                <div class="inputContainer">
                    <input type="checkbox" id="cbCariGolDarah" name="cbCariGolDarah">
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="selectCariGolDarah">Golongan Darah</label>
                        </span>
                        <?php showDropdownGolongandarah('name="inputCariGolDarah" id="inputCariGolDarah" required'); ?>
                    </div>
                </div>
                <div class="inputContainer">
                    <input type="checkbox" id="cbCariTanggalTerima" name="cbCariTanggalTerima">
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="inputCariTanggalTerimaAwal">Berdasarkan Tgl. Terima</label>
                        </span>
                        <div id="dateTanggalAwal" class="input-append date">
                            <input type="text" id="inputCariTanggalTerimaAwal" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="inputCariTanggalTerimaAwal" data-placement="bottom">
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                            </span>
                        </div>
                        <span class="add-on left-col" style="width: 16px;">
                            <label for="inputCariTanggalTerimaAkhir">s/d</label>
                        </span>
                        <div id="dateTanggalAkhir" class="input-append date">
                            <input type="text" id="inputCariTanggalTerimaAkhir" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="inputCariTanggalTerimaAkhir" data-placement="bottom">
                            <span class="add-on">
                                <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="inputContainer">
                    <input type="checkbox" id="cbCariKomponenDarah" name="cbCariKomponenDarah">
                    <div class="input-prepend">
                        <span class="add-on left-col">
                            <label for="selectCariKomponenDarah">Komponen Darah</label>
                        </span>
                        <?php dropdownJenisDarah('name="inputCariKomponenDarah" id="inputCariKomponenDarah" required'); ?>
                    </div>
                </div>
            </form>
        </div>
        <div class="row-fluid well">
            <div class="row-fluid">
                <div class="row-fluid wrapper-judul">
                    <div class="span6">
                        <h4 class="judul">HASIL PENCARIAN</h4>
                    </div>
                    <div class="span6">
                        <div class="btn-group right" style="margin-top: 6px; ">
                            <button type="button" id="btnSubmitPencarian" class="btn btn-success"><i class="fa fa-lg fa-search"></i> Cari</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row-fluid">
                <div style="position: relative">
                    <div class="header_caption ui-widget-header ui-corner-top"></div>
                    <div id="tblLoadingAnimationHasilPencarian" class="small-spinner" style="position: absolute; top: 50px; z-index: 2; display: none; float: next; left: 50%;"></div>
                </div>
                <div class="ui-widget-header ui-corner-all ui-helper-clearfix" id="divHasilPencarian">
                    <table id="tblHasilCari">
                        <thead>
                            <tr>
                                <th width="10">No</th>
                                <th width="50">Barcode</th>
                                <!-- <th width="50">Instansi Pengirim</th> -->
                                <th width="50">Gol.Darah</th>
                                <th width="50">Jenis Darah</th>
                                <th width="50">Jenis Kantong Darah</th>
                                <th width="50">No.Kantong Darah</th>
                                <th width="50">No.Penerimaan</th>
                                <th width="50">Tgl.Penerimaan</th>
                            </tr>
                        </thead>
                        <tbody id="tbdHasilCari"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <div id="containerBtnAksiCariStokKantong">
            <button id="btnBatalCariStokKantong" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
            <!-- <div class="btn-group">
                <button id="resetfrmCari" type="button" class="btn btn-warning"><i class="fa fa-lg fa-undo"></i> <i>Reset</i></button>
                <button id="btnSubmitCari" type="button" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Cari</button>
            </div> -->
        </div>
    </div>
</div> <!--END OF MODAL-->

<script type="text/javascript">

    $(document).ready(function () {
    
        /** By.RWB */
        var $tblHasilCari;

        $(document).ready(function () {
            // set to global variable
            $tblHasilCari = $('#tblHasilCari').DataTable({
                scrollY: "200px",
                scrollX: false,
                paging: false,
                bFilter: true,
                dom: 't',
                ajax: {
                    url: '<?php echo site_url('uptd/trans_simpan_pmi/loadDataTerimaDarah'); ?>',
                    type: 'post',
                    data: function () {
                        return $('#frmCari').serializeObject();
                    }
                },
                columns: [
                    {data: null, name: "no"},
                    {data: "BARCODEKANTONGDARAH"},
                    {data: "GOLONGANDARAHRHESUS"},
                    {data: "JENISDARAHNAMA"},
                    {data: "JENISKANTONGDARAHNAMA"},
                    {data: "NOKANTONGDARAH"},
                    {data: "NOPENERIMAAN"},
                    {data: "TGLPENERIMAAN"},
                    {data: "KODEFISIK", "visible": false},
                    {data: "IDPENERIMAANDARAHLUARRS", "visible": false},
                    {data: "IDLABUDARAH", "visible": false},
                    {data: "GOLONGANDARAHKODE", "visible": false},
                    {data: "JENISDARAHKODE", "visible": false},
                    {data: "TGLPERIKSA", "visible": false},
                    {data: "TGLAFTAP", "visible": false},
                    {data: "TGLED", "visible": false},
                    {data: "JENISWAKTU", "visible": false},
                    {data: "MASAED", "visible": false},
                    {data: "JENISKANTONGDARAHKODE", "visible": false},
                    {data: "ISBATALPENERIMAAN", "visible": false},
                    {data: "NOPERMINTAAN", "visible": false},
                    {data: "TGLPERMINTAAN", "visible": false},
                    {data: "NAMAINSTANSI", "visible": false},
                    {data: "NORM", "visible": false},
                    {data: "NAMAPENYERAH", "visible": false},
                    {data: "NAMAPENERIMA", "visible": false},
                ],
                rowCallback: function (row, data, index) {
                    var no = index + 1;
                    $(row).find('td:eq(0)').html(no);
                }
            });
        });

        $(document).on('click', '#btnSubmitPencarian', function () {
            $('#tblLoadingAnimationHasilPencarian').show();
            $tblHasilCari.ajax.reload(function (response) {
                if (!response.status) {
                    toastr.error(response.msg);
                }

                $('#tblLoadingAnimationHasilPencarian').hide();
            });
        });

        $(document).on('click', '#tblHasilCari tr', function () {
            var $tr = $(this);
            var data = $tblHasilCari.row($tr).data();

            if (data && typeof data.IDLABUDARAH !== 'undefined') {

                clearFields('frmCari');
                $('#idPenerimaanDarahLuarRs').val(data.IDPENERIMAANDARAHLUARRS);
                $('#tglPermintaan').val(data.TGLPERMINTAAN);
                $('#SuratPenerimaan').val(data.NOPENERIMAAN);
                $('#inputCariNoRm').val(data.NORM);
                $('#tglPenerimaan').val(data.TGLPENERIMAAN);
                $('#pengirim').val(data.NAMAINSTANSI);
                $('#penyerah').val(data.NAMAPENYERAH);
                // $('#penerima').val(data.NAMAPENERIMA);
                if (data.PEGAWAIPENERIMAKODE != null) {
                    $('#idPenerima').select2("data", {id: data.PEGAWAIPENERIMAKODE,text: data.NAMAPEGAWAIPENERIMA});
                };

                // $('#btnTambahTransPmi').prop('disabled', true);
                $('#btnUbahTransPmi').prop('disabled', false);
                $('#btnSimpanTransPmi').prop('disabled', true);
                $('#mdlCari').modal('hide');
                loadDataKantongDarah(data.IDPENERIMAANDARAHLUARRS);

                $('#kodeMerkKantong').val(data.KODEMERKKANTONG);
                let optLoadNoLotKantong = {
                    kodeDetailKantong: data.KODEDETAILKANTONG
                };
                loadNoLotKantong(data.KODEMERKKANTONG, optLoadNoLotKantong);
            }

        });

        $(document).on('shown', '#mdlCari', function () {
            clearFields('frmCari');
            $tblHasilCari.clear().draw();
            $tblHasilCari.columns.adjust();

            $('#cbCariBarcodeKantongDarah').prop('checked', true);
            $('#inputCariBarcodeKantongDarah').focus();
            $('#cbCariTanggalTerima').prop("checked",false);
            $('#cbCariGolDarah').prop("checked",false);
            $('#cbCariKomponenDarah').prop("checked",false);
        });

        $(document).on('hidden', '#mdlCari', function () {
            clearFields('frmCari');
            $tblHasilCari.clear().draw();
        });

        $('#frmCari').find('input, select, textarea').each(function () {
            var $this = $(this);

            if ($this.is('[type="checkbox"]')) {
                $this.on('change', function () {
                    if ($this.is(':checked')) {
                        $this.next().find('input').focus();
                    } else {
                        $this.next().find('input').val('');
                    }
                });
            } else {
                $this.on('focus', function () {
                    $this.closest('div.inputContainer').find('[type="checkbox"]').prop('checked', true);
                });

                $this.on('keydown', function (e) {
                    if (e.keyCode == 13) {
                        $('#btnSubmitPencarian').click();
                    }
                });
            }
        });

        $(document).on('click', '#cbCariTanggalTerima', function () {
            if ($(this).prop("checked") === false) {
                $('#inputCariTanggalTerimaAwal').val('');
                $('#inputCariTanggalTerimaAkhir').val('');
            }
        });

        $(document).on('click', '#cbCariBarcodeKantongDarah', function () {
            if ($(this).prop("checked") === false) {
                $('#inputCariBarcodeKantongDarah').val('');
            }
        });

        $(document).on('click', '#cbCariKodeFisik', function () {
            if ($(this).prop("checked") === false) {
                $('#inputCariKodeFisik').val('');
            }
        });

        $(document).on('click', '#cbCariGolDarah', function () {
            if ($(this).prop("checked") === false) {
                $('#inputCariGolDarah').val('');
            }
        });

        $(document).on('click', '#cbCariKomponenDarah', function () {
            if ($(this).prop("checked") === false) {
                $('#inputCariKomponenDarah').val('');
            }
        });

        function loadNoLotKantong(kodeMerkKantong, opt) {
            $('#infoAntiKoagulan').text('');
            $('#infoKadaluarsaLotKantong').text('');


            if(typeof kodeMerkKantong === 'undefined' || kodeMerkKantong == '' || kodeMerkKantong == null) {
                return;
            }

            let $kodeMerkKantong = $('#kodeMerkKantong');
            let selectedMerkKantong = $kodeMerkKantong.val();
            let dataMerkKantong = $kodeMerkKantong.find('option[value="' + selectedMerkKantong + '"]').data();
            let namaAntikoagulan = '';

            if(dataMerkKantong) {
                if (dataMerkKantong.namaAntikoagulan) {
                    namaAntikoagulan = dataMerkKantong.namaAntikoagulan;
                }
            }
            $('#infoAntiKoagulan').text(namaAntikoagulan);


            $.ajax({
                url: '<?php echo site_url('uptd/trans_aftap/getNoLotKantong') ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    kodeMerkKantong: kodeMerkKantong
                },
                beforeSend: function () {
                    showLoadingNotification("Sedang memuat data. Mohon tunggu..");
                },
                success: function (response) {
                    if (response.status) {
                        let options = '<option value="">...</option>';
                        if(response.data.length > 0) {
                            response.data.forEach(function(item) {
                                let dataAttr = '';
                                let tglKadaluarsaLotKantong = item.tglKadaluarsaLotKantong?? '';

                                dataAttr += `data-kadaluarsa="${tglKadaluarsaLotKantong}"`;

                                options += `<option value="${item.kodeDetailKantong}" ${dataAttr}>${item.noLotKantong}</option>`;
                            });
                            $('#kodeDetailKantong').html(options);
                        }

                        if (typeof opt.kodeDetailKantong !== 'undefined') {
                            $('#kodeDetailKantong').val(opt.kodeDetailKantong);

                        }

                        let $elmKodeDetailKantong = $('#kodeDetailKantong').find('option:selected');
                        let tglKadaluarsaLotKantong = $elmKodeDetailKantong.data('kadaluarsa');

                        if(tglKadaluarsaLotKantong) {
                            $('#infoKadaluarsaLotKantong').text('ED: ' + tglKadaluarsaLotKantong);
                        }

                    } else {
                        $('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
                        bootbox.alert(response.msg);
                    }
                },
                error: function () {
                    bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
                },
                complete: function () {
                    hideLoadingNotification();

                }
            });
        }

        $(document).on('change', '#kodeMerkKantong', function () {
            let val = $(this).val();
            loadNoLotKantong(val, {});
        });

        $(document).on('change', '#kodeDetailKantong', function () {
            let $elmKodeDetailKantong = $(this).find('option:selected');
            let tglKadaluarsaLotKantong = $elmKodeDetailKantong.data('kadaluarsa');
            $('#infoKadaluarsaLotKantong').text('ED: ' + tglKadaluarsaLotKantong);
        });


    }); // end of document ready
</script>