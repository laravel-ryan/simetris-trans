<link href="<?php echo base_url() ?>assets/css/font-awesome-5.10.1.min.css" rel="stylesheet">
<style>
    .container{
        width: 100%;
        height: 100%;
    }
    .sidebar{
        height:100%;
        position: fixed;
    }
    .queue{
        border: 2px solid #000000;
        /* background-color: #000000; */

    }
    table{
        font-weight: bold;

    }
    .table th, .table td{
        border-top: 1px solid #88B04B;
        cursor: pointer;
    }
    h5{
        font-size: 14px;
    }
    #header_menu{
        background-color: #88B04B;
        color: #FFFFFF;
        font-size: 18px;
        border: 1px solid #000000;
        text-align: center;
    }

    .title_queue{
        color: rgb(243, 156, 18);
    }
    .enrolled-patients{
        /* background-color: #dd4b39; */
        font-weight: bold;
        font-size: 30px;
        color: #FFFFFF;
        /* height: 85px; */
        /* border: 1px solid #000; */
    }
    .enrolled-patients-loading-time{
        background-color: #dd4b39;
        font-weight: bold;
        font-size: 12px;
        color: #FFFFFF;
        height: 50px;
        border: 1px solid #000;
    }
    .underserved-patients{
        background-color: #88B04B;
        font-weight: bold;
        font-size: 60px;
        color: #FFFFFF;
        /* height: 100px; */
        border: 1px solid #000;
    }
    .underserved-patients_bar{
        height: 20px;
    }
    #content-status img {
        -webkit-filter : hue-rotate(509deg);
        filter : hue-rotate(509deg);
    }
    .number_pasien{
        /* margin-top: 25px; */
        padding-right: 10px;
    }
    .number_pasien_jam{
        /* margin-top: 10px; */
        padding-right: 10px;
    }

    .div_center_text_title{
        /* min-height: 30px;
        display: inline-flex;
        align-items: center; */

        line-height: 30px;
        border: 1px solid #000;
        display: inline-block;
        vertical-align: middle;
        background-color:white;
        font-weight: bold;
    }
    .div_center_text_conten{
        line-height: 50px;
        border: 1px solid #000;
        display: inline-block;
        vertical-align: middle;
        background-color:white;
    }
    .div_center_text_conten_v2{
        line-height: 35px;
        /* border: 1px solid #000; */
        display: inline-block;
        vertical-align: middle;
        background-color:white;
    }

    #jamDigital {
        font-family: 'Verdana', serif;
        font-size: 4vw;
        text-align: right;
        font-weight: bold;
        position: fixed;
        top: 40px;
        width: 100%;
        opacity: 0.8;
        right: 150px;
    }

    .div_span2{
        background-color: #556e9f;
        border: 1px solid #556e9f;
    }
    .div_span2_border{
        border: 1px solid #556e9f;
    }
</style>
<br>

<div id="dmeModalAmbilBangsal" class="modal fade bs-example-modal-md" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header btn-info">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel">Pilih Unit</h4>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" role="form" id="vmb_form">
                    <div class="form-group">
                        <label class="control-label col-sm-3" for="dmeOpsiRuang">Unit: </label>
                        <div class="input-group col-sm-6">
                            <select class="form-control" name="dmeOpsiRuang" id="dmeOpsiRuang">
                                <option value="">-- Unit --</option>
                                <?php foreach ($opsi_ruang as $row): ?>
                                    <option value="<?php echo $row->MINS_KODE ?>"><?php echo $row->MINS_NAMA ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" id="dmeBtnPilih" class="btn btn-success">Pilih</button>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid" style="margin-top: 20px;">
    <div style="display: flex; padding-right: 50px; padding-left: 30px; margin-bottom: 20px; align-items: center; float: right;">
        <button id="dmeBtnGantiRuang" class="btn btn-large btn-info"><i class="fa fa-edit"></i>&nbsp;Pilih Ruang</button>
    </div>
    <div id="dmeDataMonitoring"></div>
</div>


<!-- start contoh raw -->
<div class="container-fluid" id="data_monitoring">

</div>


<div class="modalContainer">
    <div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
        <div class="spinner"></div>
        <div class="div-notif">
            <span id="loading-notif" class="label label-important">Mengupdate data ...</span>
        </div>
    </div>
</div>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.countdown360.js"></script> 
<script>
    var unitx = <?php echo $unitInstalasi !== '' ? json_encode($unitInstalasi) : 'null'; ?>;
    var row_interval = 3000; // per seribu detik
    var reload_interval = 20000; // per seribu detik
    var reload_interval_at_end = 4000; // per seribu detik
    var reload_page_interval = 600000; // per seribu detik
    var enable_auto_reload = false;
    var servertime = <?php echo time(); ?>;
    var maxpage = 1;
    var maskHeight = $(document).height();
    var maskWidth = $('#header-table').width();
    var ydiff = rnum = 0;

    var date = '<?php echo date("d-m-Y"); ?>';
    var hg = 0;
    var xhr_data;
    $(document).ready(function () {
        $("#jamDigital").clock({"calendar": "false", "format": "24", "langSet": "simrs", "timestamp": (servertime * 1000)});

        // setTimeout(scrollSmoothToBottom(0), 1000);
        // load_data(unitx);
        setInterval(function () {
            load_data(unitx)
        }, 300000);

        console.log(unitx);
        if (unitx === null) {
            $('#dmeModalAmbilBangsal').modal('show');
        } else {
            load_data(unitx);
        }

        $(document).on('shown', '#dmeModalAmbilBangsal', function () {
            // $('#dmeOpsiRuang').select2({});
        });

        $(document).on('click', '#dmeBtnGantiRuang', function (event) {
            $('#dmeModalAmbilBangsal').modal('show');

            event.preventDefault();
        });

        $(document).on('click', '#dmeBtnPilih', function (event) {
            unitx = $('#dmeOpsiRuang').val();
            selectedNamaRuang = $('#dmeOpsiRuang :selected').text();

            if (unitx !== '') {
                replaceUrl(unitx);
            }

            event.preventDefault();
        });


    });

    function replaceUrl(ruang) {
        history.replaceState([], "", '<?php echo site_url('main/dashboard/monitoring_pasien_ugd') ?>/' + ruang.toString());
        window.location.reload();
    }

    function scrollSmoothToBottom(id) {
        hg = id + 100;
        var scrollingElement = (document.scrollingElement || document.body)
        $(scrollingElement).animate({
            scrollTop: hg
        }, 500);

        if ((window.pageYOffset + $('body').outerHeight()) < $('#content-status').height()) {
            setTimeout(function () {
                scrollSmoothToBottom(window.pageYOffset);
            }, row_interval);
        } else {
            setTimeout(function () {
                scrollSmoothToBottom(0);
            }, row_interval);
        }
    }

    function load_data(unit) {
        if (xhr_data) {
            xhr_data.abort();
        }

        xhr_data = $.ajax({
            url: "<?php echo site_url('main/dashboard/load_monitoring_pasien_ugd'); ?>",
            method: "POST",
            data: {unit: unit},
            dataType: 'json',
            beforeSend: function () {

            }
        })
        .done(function (data) {
            var html = '';
            if (data.valid) {
                count_pasien = data.data.length;
                $.each(data.data, function (index, value) {
                    var conten_keputusan_color = '';
                    var conten_keputusan_color_black = '';
                    var conten_keputusan_color_font = '';
                    var conten_keputusan_waktu = '';

                    var conten_layanan_color = '';
                    var conten_layanan_color_black = '';
                    var conten_layanan_color_font = '';
                    var conten_layanan_waktu = '';

                    var ico = '';
                    if (value.JAM2 < 3) {
                        // hijau
                        conten_layanan_color = 'progress-success';
                    } else if (value.JAM2 >= 3 && value.JAM2 < 4) {
                        // kuning
                        conten_layanan_color = 'progress-warning';
                        // conten_layanan_color_font = 'color:white;'
                    } else if (value.JAM2 >= 4 && value.JAM2 < 6) {
                        // ?merah
                        conten_layanan_color = 'progress-danger';
                    } else {
                        //hitam
                        conten_layanan_color_black = 'background-color: black;';
                    }

                    if (value.JAM_SPPR <= 1) {
                        // hijau
                        conten_keputusan_color = 'progress-success';
                    } else if (value.JAM_SPPR > 1 && value.JAM_SPPR <= 2) {
                        // kuning
                        conten_keputusan_color = 'progress-warning';
                        // conten_keputusan_color_font = 'color:white;';
                    } else if (value.JAM_SPPR > 2 && value.JAM_SPPR <= 3) {
                        conten_keputusan_color = 'progress-danger';
                    } else {
                        conten_keputusan_color_black = 'background-color: black;';
                    }

                    if (value.MPAS_GENDER == 'P') {
                        ico = 'Patient_Female_icon-icons.com_75052.ico';
                    } else {
                        ico = 'Patient_Male_icon-icons.com_75053.ico';
                    }

                    if ((index + 1) === 1) {
                        html += '<div id="content-status4" class="row-fluid" style="float: left; margin: 0 auto; display: inline-block; text-align: center;  margin: 0 auto 10px;" >';
                    }
                    var str = value.MPAS_NAMA.toUpperCase();
                    var stringArray = str.split(/(\s+)/);
                    var nma_inisial = '';
                    $.each(stringArray, function (index2, value2) {
                        if (typeof value2 != 'undefined' && value2) {
                            if (value2 != ' ') {
                                nma_inisial += value2.substr(0, 1);
                            }
                        }
                    });

                    var add_info_size = 45;
                    var add_info_html = '';
                    var add_info_html1 = '';
                    var add_info_html_inbar = '';
                    if (typeof value.TRSV_NOMR != 'undefined' && value.TRSV_NOMR) {

                    }
                    if (typeof value.TSKR_ID != 'undefined' && value.TSKR_ID) {

                    }
                    if (typeof value.TRSV_NOMR != 'undefined' && value.TRSV_NOMR) {
                        conten_layanan_waktu += '<i class="fa fa-file-text" style="font-size: 15px; color:white;" aria-hidden="true"></i> ';
                    }
                    if (typeof value.TRSV_IS_VERIF != 'undefined' && value.TRSV_IS_VERIF) {
                        if(value.TRSV_IS_VERIF == 1){
                            conten_layanan_waktu = '<i class="fa fa-bed" style="font-size: 15px; color:white;" aria-hidden="true"></i> ';
                        }
                    }
                    if (typeof value.JAM_DIFF != 'undefined' && value.JAM_DIFF) {
                        if (value.JAM_DIFF != 0) {
                            conten_layanan_waktu += value.JAM_DIFF + 'Jam ';
                        }
                    }
                    if (typeof value.MENIT_DIFF != 'undefined' && value.MENIT_DIFF) {
                        conten_layanan_waktu += value.MENIT_DIFF + 'Menit ';
                    }


                    if (typeof value.TSKR_ID != 'undefined' && value.TSKR_ID) {
                        if (value.TSKR_IS_VERIF == '1') {
                            conten_keputusan_waktu += '<i class="fa fa-star" style="font-size: 15px;" aria-hidden="true"></i> ';
                        }else{
                            conten_keputusan_waktu += '<i class="fa fa-moon-o" style="font-size: 15px;" aria-hidden="true"></i> ';
                        }
                    }
                    if (typeof value.JAM_SPPR2 != 'undefined' && value.JAM_SPPR2) {
                        if (value.JAM_SPPR2 != 0) {
                            conten_keputusan_waktu += value.JAM_SPPR2 + 'Jam ';
                        }
                    }
                    if (typeof value.MENIT_SPPR2 != 'undefined' && value.MENIT_SPPR2) {
                        conten_keputusan_waktu += value.MENIT_SPPR2 + 'Menit ';
                    }



                    html += '<div class="span2 queue div_span2">';
                    html += '	<div class="row-fluid div_span2_border">';
                    html += '		<div class="span6 div_center_text_title div_span2_border" >Keputusan</div>';
                    html += '		<div class="span6 div_center_text_title div_span2_border">Total Layanan</div>';
                    html += '	</div>';
                    html += '	<div class="row-fluid">';
                    html += '		<div class="span6 div_span2_border">';
                    html += '			<div class="progress ' + conten_keputusan_color + ' progress-striped active" style="height: 50px;">';
                    html += '				<div class="bar div_center_text_conten_v2" style="width: 100%; ' + conten_keputusan_color_black + '">';
                    html += '					<p style="margin-top: 7px; ' + conten_keputusan_color_font + '">' + conten_keputusan_waktu + '</p>';
                    html += '				</div>';
                    html += '			</div>';
                    html += '		</div>';
                    html += '		<div class="span6 div_span2_border">';
                    html += '			<div class="progress ' + conten_layanan_color + ' progress-striped active" style="height: 50px; ">';
                    html += '				<div class="bar div_center_text_conten_v2" style="width: 100%; ' + conten_layanan_color_black + '">';
                    html += '					<p style="margin-top: 7px; ' + conten_layanan_color_font + '">' + conten_layanan_waktu + '</p>';
                    html += '				</div>';
                    html += '			</div>';
                    html += '		</div>';
                    html += '	</div>';
                    html += '	<div class="row-fluid underserved-patients_bar " style="margin-top: 2px; margin-bottom:7px">';
                    html += '		<div class="span4"><img width="80%;" src="<?php echo base_url() ?>/assets/img/' + ico + '"></div>';
                    html += '		<div class="span8 enrolled-patients">';
                    html += '			<div><h4 class="text-left" style="margin-bottom:10px;line-height: 1.1;">' + nma_inisial + ' / ' + value.TKPAS_NOMR + '</h4></div>';
                    html += '			<div class="number_pasien text-right"><h5>' + value.TKPAS_TGL_REG + '</h5></div>';
                    html += '			<div class="number_pasien_jam text-right"><h5>' + value.TKPAS_TGL_REG_JAM2 + '</h5></div>';
                    html += '		</div>';
                    html += '		<div class="span12 enrolled-patients" style="min-height:1px">';
                    html += '			<div><h4 >' + value.MSMF_NAMA + '</h4></div>';
                    html += '		</div>';
                    html += '	</div>';
                    html += '</div>';

                    if ((((index + 1) % 6) === 0) && ((index + 1) !== 1)) {
                        html += '</div><div id="content-status4" class="row-fluid" style="float: left; margin: 0 auto; display: inline-block; text-align: center;  margin: 0 auto 10px;" >';
                    } else if (index === count_pasien) {
                        html += '</div>';
                    }
                });
                $('#data_monitoring').html(html);
            }

            if (data.date != date) {
                location.reload();
            }
        })
        .fail(function (reason) {
            toastr.warning('Mohon maaf terjadi kesalahan, refresh halaman atau hubungi Administator');
        })
        .always(function () {
        });
    }

</script>	