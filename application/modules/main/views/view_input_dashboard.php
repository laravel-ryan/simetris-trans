<style>
.segment-tab {cursor: pointer; background-color: #DDDDDD; color: #000;}
.active-segment-tab {cursor: pointer; background-color: #29abe0 !important; color: #fff !important;}
.panel-loading { background: transparent url('<?php echo base_url('assets/img/spinner-box.gif') ?>') center center no-repeat; }
.panel-loading > * { opacity: 0.2; }
#template-body { min-height: 200px; }
</style>
<?php
/**
 * Created 06/04/2021
 * taufik ardiansyah
 * 30/03/2023 : mulia menambah tab komplain
 * 30/03/2023 : mulia menambah tab PKPT
 * 30/03/2023 : mulia menambah tab Manajemen Resiko (unit nantinya akan diubah menjadi hanya bisa input sesuai unit login nya)
 * 07/06/2023 : mulia menambah tab Manajemen Resiko RS (global RS, tidak menggunakan unit)
 * 25/10/2023 : mulia menambah fungsi hapus pada tab komplain. desain sesuai arahan pak amir yaitu tombol hapus di form edit.
 * tujuannya pak amir biar yg mau hapus harus baca dulu
 */
?>

<div class="row full-width">
    <div class="col-xs-12 subheader">
        <h3 class="panel-title"><span class="blinker"><?php echo $title ?></span></h3>
    </div>
</div>
<div class="container">
    <ul class="nav nav-tabs">
        <?php
            $parkir = false;
        ?>
        <?php foreach($hak_akses as $akses){ ?>
            <?php if($akses['TAB'] == 'parkir' && ($akses['AKSES_INPUT'] == '1' || $akses['AKSES_VERIF'] == '1')){ ?>
                <li><a class="segment-tab" id="parkir">PARKIR</a></li>
            <?php } ?>
            <?php if($akses['TAB'] == 'laundry' && ($akses['AKSES_INPUT'] == '1' || $akses['AKSES_VERIF'] == '1')){ ?>
                <li><a class="segment-tab" id="laundry">LAUNDRY</a></li>
            <?php } ?>
            <?php if($akses['TAB'] == 'fotocopy' && ($akses['AKSES_INPUT'] == '1' || $akses['AKSES_VERIF'] == '1')){ ?>
                <li><a class="segment-tab" id="fotocopy">FOTOCOPY</a></li>
            <?php } ?>
            <?php if($akses['TAB'] == 'ruang_tunggu' && ($akses['AKSES_INPUT'] == '1' || $akses['AKSES_VERIF'] == '1')){ ?>
                <li><a class="segment-tab" id="ruang_tunggu">RUANG TUNGGU</a></li>
            <?php } ?>
            <?php if($akses['TAB'] == 'penghuni_ruang_tunggu' && ($akses['AKSES_INPUT'] == '1' || $akses['AKSES_VERIF'] == '1')){ ?>
                <li><a class="segment-tab" id="penghuni_ruang_tunggu">PENGHUNI PASIEN</a></li>
            <?php } ?>
            <?php if($akses['TAB'] == 'limbah' && ($akses['AKSES_INPUT'] == '1' || $akses['AKSES_VERIF'] == '1')){ ?>
                <li><a class="segment-tab" id="limbah">LIMBAH</a></li>
            <?php } ?>
            <?php if($akses['TAB'] == 'air' && ($akses['AKSES_INPUT'] == '1' || $akses['AKSES_VERIF'] == '1')){ ?>
                <li><a class="segment-tab" id="air">AIR BERSIH</a></li>
            <?php } ?>
            <?php if($akses['TAB'] == 'tirto' && ($akses['AKSES_INPUT'] == '1' || $akses['AKSES_VERIF'] == '1')){ ?>
                <li><a class="segment-tab" id="tirto">TIRTO</a></li>
            <?php } ?>
            <?php if($akses['TAB'] == 'kunjungan_eksternal' && ($akses['AKSES_INPUT'] == '1' || $akses['AKSES_VERIF'] == '1')){ ?>
                <li><a class="segment-tab" id="kunjungan_eksternal">KUNJUNGAN EKSTERNAL</a></li>
            <?php } ?>
            <?php 
            if($akses['TAB'] == 'komplain' && ($akses['AKSES_INPUT'] == '1' || $akses['AKSES_VERIF'] == '1')){?>
                <li><a class="segment-tab" id="komplain">KOMPLAIN</a></li>
            <?php } ?>
            <?php 
            if($akses['TAB'] == 'pkpt' && ($akses['AKSES_INPUT'] == '1' || $akses['AKSES_VERIF'] == '1')){?>
                <li><a class="segment-tab" id="pkpt">PKPT</a></li>
            <?php } ?>
            <?php 
            if($akses['TAB'] == 'manajemen_resiko' && ($akses['AKSES_INPUT'] == '1' || $akses['AKSES_VERIF'] == '1')){?>
                <li><a class="segment-tab" id="manajemen_resiko">MANAJEMEN RISIKO</a></li>
            <?php } ?>
            <?php 
            if($akses['TAB'] == 'manajemen_resiko_rs' && ($akses['AKSES_INPUT'] == '1' || $akses['AKSES_VERIF'] == '1')){?>
                <li><a class="segment-tab" id="manajemen_resiko_rs">MANAJEMEN RISIKO RS</a></li>
            <?php } ?>
            <?php 
            if($akses['TAB'] == 'hasil_survey_pelanggan' && ($akses['AKSES_INPUT'] == '1' || $akses['AKSES_VERIF'] == '1')){?>
                <li><a class="segment-tab" id="hasil_survey_pelanggan">HASIL SURVEY PELANGGAN</a></li>
            <?php 
            }
            ?>
        <?php } ?>
    </ul>
</div>
<div class="panel panel-data panel-info">
    <div class="panel-heading">
        <!-- <h3 class="panel-title"><span class="blinker">TEMPLATE</span></h3> -->
    </div>
    <div id="template-body" class="panel-body">
    </div>
</div>


<script type="text/javascript">

var load_template;

$(document).ready(function(){

});

function get_template(url, parameters) {
    if (load_template) {
        load_template.abort();
    }
    load_template = $.ajax({
        url: '<?php echo rtrim(site_url(), '/') ?>' + url,
        type: 'POST',
        dataType: 'html',
        data: {
            params: parameters
        },
        beforeSend: function () {
            $('#template-body').addClass('panel-loading').html('');
        }
    }).done(function (res) {
        $('#template-body').html(res);
    }).fail(function (request, textStatus, errorThrown) {
        if (request.statusText != 'abort') {
            showToast('error', 'Terjadi error saat mengambil template');
        }
    }).always(function () {
        $('#template-body').removeClass('panel-loading');
    });
}

function clearForm(container, notSelector) {
    $('#' + container).find('input, hidden, select, textarea').not(notSelector).each(function (i, val) {
        $this = $(this);
        var is_select2 = $this.hasClass('select2-hidden-accessible');
        if ($this.prop('tagName').toLowerCase() == 'select') {
            if(is_select2){
                $this.val('').trigger('change');
            }
            else{
                $this.val($(this).find('option').eq(0).val());
            }
        } else if ($this.prop('tagName').toLowerCase() == 'input') {
            if ($this.prop('type').toLowerCase() == 'text' || $this.prop('type').toLowerCase() == 'file' || $this.prop('type').toLowerCase() == 'hidden'  || $this.prop('type').toLowerCase() == 'number') {
                $this.val('');
            }
        }
        else{
            $this.val('');
        }
    });
}

$("#parkir").on("click", function(e){
    $(this).removeClass('segment-tab').addClass('active-segment-tab');
    $(this).parent().siblings().children().removeClass('active-segment-tab').addClass('segment-tab');
	var template_url = "/main/input_dashboard/template_parkir";
	var parameters = true;
	get_template(template_url, parameters);
});

$("#laundry").on("click", function(e){
    $(this).removeClass('segment-tab').addClass('active-segment-tab');
    $(this).parent().siblings().children().removeClass('active-segment-tab').addClass('segment-tab');
	var template_url = "/main/input_dashboard/template_laundry";
	var parameters = true;
	get_template(template_url, parameters);
});

$("#fotocopy").on("click", function(e){
    $(this).removeClass('segment-tab').addClass('active-segment-tab');
    $(this).parent().siblings().children().removeClass('active-segment-tab').addClass('segment-tab');
	var template_url = "/main/input_dashboard/template_fotocopy";
	var parameters = true;
	get_template(template_url, parameters);
});

$("#ruang_tunggu").on("click", function(e){
    $(this).removeClass('segment-tab').addClass('active-segment-tab');
    $(this).parent().siblings().children().removeClass('active-segment-tab').addClass('segment-tab');
	var template_url = "/main/input_dashboard/template_ruang_tunggu";
	var parameters = true;
	get_template(template_url, parameters);
});

$("#penghuni_ruang_tunggu").on("click", function(e){
    $(this).removeClass('segment-tab').addClass('active-segment-tab');
    $(this).parent().siblings().children().removeClass('active-segment-tab').addClass('segment-tab');
	var template_url = "/main/input_dashboard/template_penghuni_ruang_tunggu";
	var parameters = true;
	get_template(template_url, parameters);
});

$("#limbah").on("click", function(e){
    $(this).removeClass('segment-tab').addClass('active-segment-tab');
    $(this).parent().siblings().children().removeClass('active-segment-tab').addClass('segment-tab');
	var template_url = "/main/input_dashboard/template_limbah";
	var parameters = true;
	get_template(template_url, parameters);
});

$("#air").on("click", function(e){
    $(this).removeClass('segment-tab').addClass('active-segment-tab');
    $(this).parent().siblings().children().removeClass('active-segment-tab').addClass('segment-tab');
	var template_url = "/main/input_dashboard/template_air";
	var parameters = true;
	get_template(template_url, parameters);
});

$("#tirto").on("click", function(e){
    $(this).removeClass('segment-tab').addClass('active-segment-tab');
    $(this).parent().siblings().children().removeClass('active-segment-tab').addClass('segment-tab');
	var template_url = "/main/input_dashboard/template_tirto";
	var parameters = true;
	get_template(template_url, parameters);
});

$("#kunjungan_eksternal").on("click", function(e){
    $(this).removeClass('segment-tab').addClass('active-segment-tab');
    $(this).parent().siblings().children().removeClass('active-segment-tab').addClass('segment-tab');
	var template_url = "/main/input_dashboard/template_kunjungan_eksternal";
	var parameters = true;
	get_template(template_url, parameters);
});

$("#komplain").on("click", function(e){
    $(this).removeClass('segment-tab').addClass('active-segment-tab');
    $(this).parent().siblings().children().removeClass('active-segment-tab').addClass('segment-tab');
	var template_url = "/main/input_dashboard/template_komplain";
	var parameters = true;
	get_template(template_url, parameters);
});

$("#pkpt").on("click", function(e){
    $(this).removeClass('segment-tab').addClass('active-segment-tab');
    $(this).parent().siblings().children().removeClass('active-segment-tab').addClass('segment-tab');
	var template_url = "/main/input_dashboard/template_pkpt";
	var parameters = true;
	get_template(template_url, parameters);
});
$("#manajemen_resiko").on("click", function(e){
    $(this).removeClass('segment-tab').addClass('active-segment-tab');
    $(this).parent().siblings().children().removeClass('active-segment-tab').addClass('segment-tab');
	var template_url = "/main/input_dashboard/template_manajemen_resiko";
	var parameters = true;
	get_template(template_url, parameters);
});
$("#manajemen_resiko_rs").on("click", function(e){
    $(this).removeClass('segment-tab').addClass('active-segment-tab');
    $(this).parent().siblings().children().removeClass('active-segment-tab').addClass('segment-tab');
	var template_url = "/main/input_dashboard/template_manajemen_resiko_rs";
	var parameters = true;
	get_template(template_url, parameters);
});
$("#hasil_survey_pelanggan").on("click", function(e){
    $(this).removeClass('segment-tab').addClass('active-segment-tab');
    $(this).parent().siblings().children().removeClass('active-segment-tab').addClass('segment-tab');
	var template_url = "/main/input_dashboard/template_hasil_survey_pelanggan";
	var parameters = true;
	get_template(template_url, parameters);
});

</script>