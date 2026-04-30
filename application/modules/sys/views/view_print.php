<div class="row-fluid">
	<br><br>

	<?php 
	if( isset($message) ){
		pr($message,false);
	}
	?>
	<form method="post" action="">
		<input type="text" name="ip" placeholder="IP Address" />
		<input type="text" name="text" placeholder="Text" />
		<button type="submit" name="print">PRINT</button>
	</form>
</div>