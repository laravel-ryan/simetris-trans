<?php 
/*
	custom error message by nanda 2018/03/07
	if request is ajax and dataType is json, then error won't show. 
	Instead throw an error message, you can catch in ajax function
 */
$CI = get_instance(); 
if($CI):
	$header = $CI->input->request_headers();
	$accept = $header['Accept'];
	if ($CI->input->is_ajax_request() && strpos($accept, 'json') > -1): ?>
		<?php 
		if ($severity <= error_reporting()) {
			throw new Exception($message); 
		}
		?>
	<?php else : ?>
		<script>
			var phperror = '<h3>A PHP Error was encountered   </h3>' + 
				'<p>Severity: <?php echo $severity."   "; ?></p>' +
				'<p>Message:  <?php echo $message."   "; ?></p>' +
				'<p>Filename: <?php echo $filepath."   "; ?></p>' +
				'<p>Line Number: <?php echo $line."   "; ?></p>';
			console.error(phperror);
		</script>
	<?php endif; ?>
<?php endif; ?>