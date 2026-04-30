<!--part css-->
<style>
#visimisi ol li,
#visimisi p {
	margin-bottom: 10px;
	font-size: 1.2em;
}
#visimisi h1 {
	margin-bottom: 25px;
}
#visimisi hr {
	margin-top: 30px;
	margin-bottom: 30px;
}
</style>

<!--part title-->
<div class="row-fluid">
    <span class="blinker right"></span>
</div>
<br>
<!--part main -->
<div class="row-fluid well" id="visimisi">
<h1 class="h1 text-center">Visi <?php echo RS_NAMA ?></h1>
<p class="text-center"><?php echo RS_VISI ?></p>
<hr>
<h1 class="h1 text-center">Misi <?php echo RS_NAMA ?></h1>
<ol>
	<?php foreach(RS_MISI as $misi) : ?>
	<li><?php echo $misi ?></li>
	<?php endforeach ?>
</ol>
</div>