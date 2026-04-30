<style>
#main-window-container{
    width: 85%;
}
</style>
<div class="row-fluid">
    <div class="col-xs-12 subheader">
        <h3 class="panel-title"><span class="blinker"><?php echo $title ?> - <?php echo $title_sub ?></span></h3>
    </div>
</div>

<div class="row-fluid">
    <ul class="nav nav-tabs nav-well">
        <li <?php echo ($current_tab == 'template_jenis')? 'class="active"' : ''; ?>>
            <a class="segment-tab" href="<?php echo site_url('master/input_kompetensi?tab=template_jenis'); ?>">JENIS KOMPETENSI</a>
        </li>
        <li <?php echo ($current_tab == 'template_kewenangan')? 'class="active"' : ''; ?>>
            <a class="segment-tab" href="<?php echo site_url('master/input_kompetensi?tab=template_kewenangan'); ?>">KEWENANGAN KOMPETENSI</a>
        </li>
        <li <?php echo ($current_tab == 'template_mapping')? 'class="active"' : ''; ?>>
            <a class="segment-tab" href="<?php echo site_url('master/input_kompetensi?tab=template_mapping'); ?>">MAP KEWENANGAN KOMPETENSI</a>
        </li>
    </ul>
</div>
<div class="row-fluid">
    <?php echo $tab_content; ?>
</div>