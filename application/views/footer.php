
	</div>
	<div>
		<div id="myModalSessionTimeout" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true" data-backdrop="static" data-keyboard="false">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header bg-primary">
						<h4 id="labelStokObat">Masukkan password anda untuk melanjutkan aktifitas.</h4>
					</div>
					<div class="modal-body">
						<form id="formLoginModal" class="form-horizontal">
							<div class="control-group form-group">
								<label class="control-label col-sm-4">Username</label>
								<div class="controls col-sm-8" style="margin-bottom: 1em">
									<span class="uneditable-input form-control"><?php echo $this->session->userdata('username') ?></span>
								</div>
								<label class="control-label col-sm-4" for="inputRePassword">Password</label>
								<div class="controls col-sm-8">
									<input type="hidden" name="reuserid" value="<?php echo $this->session->userdata('userid') ?>">
									<input type="password" id="inputRePassword" placeholder="Password" name="repassword" class="form-control">
								</div>
							</div>
						</form>
					</div>
					<div class="modal-footer">
						<button id="btnRelogin" type="button" class="btn btn-primary">Login</button>
						<button id="btnRelogout" type="button" class="btn btn-danger">Logout</button>
					</div>
				</div>
			</div>
		</div>
		<div class="md-modal md-effect-10" id="popupNotif">
			<div class="md-content">
				<h3 id="popupNotifJudul">PENGUMUMAN</h3>
				<div id="popupNotifIsi">
				</div>
				<div><button class="md-close">TUTUP</button></div>
			</div>
		</div>


		<div class="md-modal md-effect-10" id="popupConfirm">
			<div class="md-content">
				<h3 id="popupConfirmJudul">KONFIRMASI</h3>
				<div id="popupConfirmIsi">
				</div>
				<div><button id="popupConfirmOK">OK</button><button class="md-close">CANCEL</button></div>
			</div>
		</div>


		<div class="md-modal md-effect-10" id="popUpDenganAudio">
			<div class="md-content">
				<h3 id="popUpDenganAudioJudul">WARNING</h3>
				<div id="popUpDenganAudioIsi">
				</div>
				<div><button id="popUpDenganAudioIsiOK">Lihat</button><button class="md-close" id="popUpDenganAudioIsiTUtup">Tutup</button></div>
			</div>
			<audio id="audioNotifKritis">
				<source src="<?php echo base_url('assets/sound/ringing.ogg'); ?>" type="audio/mpeg" />
				<source src="<?php echo base_url('assets/sound/ringing.mp3'); ?>" type="audio/mpeg" />
			</audio>
		</div>

		<div class="md-overlay"></div>

	</div>

	<div id="system-loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false"><div class="spinner"></div><div class="div-notif"><span id="loading-notif" class="label label-important label-system-loading"></span></div></div>


<audio loop id="audioKring">
	<source src="<?php echo base_url(); ?>assets/sound/alarm_warning.mp3" type="audio/mp3" />
</audio>


	<!-- Footer
	================================================== -->
	<?php if (false): //disable utisupport due to https ?>
	<div id="icon-chat"></div>
	<?php endif ?>
	
	<footer class="footer">
		
		<div class="row-fluid">
			<div class="left"><?php echo strtoupper(APP_NAME) ?>&trade;&nbsp;&copy;&nbsp;<b><?php echo APP_AUTHOR ?></b> <?php echo RS_NAMA ?></div> 
			<div class="scroller">
				<marquee style="width:100%" behavior="scroll" direction="left" id="container-marquee">
				</marquee>
					<?php
					if(!empty($news_data)){
						/*jika ada data baru, maka update local storage*/
						echo "<script>";
						echo "localStorage.setItem('running_news', JSON.stringify(".$news_data."));";
						echo "</script>";
					}
					?>
					<script>
					const dataNews = localStorage.getItem('running_news');
				
					
					if(dataNews){
						const running_news = JSON.parse(dataNews);
						$("#container-marquee").html(running_news.data);
					}
					</script>
					
			</div>
			<?php $username = $this->session->userdata('username') ?: 'Operator Billing'; ?>
			<div class="right ontop"><?php echo APP_NAME_LONG ?> <a href="<?php echo RS_WEBSITE ?>"><?php echo RS_NAMA_CAPS ?></a> &copy; <?php echo START_YEAR ?> | <span style="color: red;"><strong><?php echo $_SERVER['REMOTE_ADDR']; ?></strong> (<?php echo $username ?>)</span> <?php if(!empty($this->config->config["sess_time_to_alert"])) : ?>| 

				<?php if (ENVIRONMENT != 'development'): ?>
				<a href="javascript:void(0);" id="btnLock" class="btn-link" data-toogle="tooltip" data-original-title="sisa session"><strong><i class="fa fa-lock"></i></strong></a><?php endif; ?>
				<span class="info-session-remain"></span>
				<?php if (ENVIRONMENT == 'development'): ?>
					<a href="javascript:void(0);" id="btnLock" class="btn-link toggle-debug-bar" data-toogle="tooltip" data-original-title="sisa session"><strong><i class="fa fa-lock"></i> PHP VERSION <?php echo phpversion(); ?></strong></a>
				<?php endif; ?>
				<?php endif; ?>
				
			</div>
		</div>
		<?php if (defined('DB_ACTIVE_GROUP') && DB_ACTIVE_GROUP == 'standby'): ?>
		<div id="footerwm">READONLY MODE</div>
		<?php elseif (ENVIRONMENT == 'development' || ENVIRONMENT == 'testing'): ?>
		<div id="footerwm">DEVELOPMENT / TEST MODE</div>
		<?php endif ?>
		
		<style>
			.debug-bar {
				bottom: 0;
				left: 0;
				width: 100%;
				background-color: #333;
				color: #fff;
				text-align: center;
				padding: 5px;
				font-size: 12px;
				display: none;;
				height: 300px;
				max-height: 300px;;
			}
		</style>
		<?php if (ENVIRONMENT == 'development'): ?>
		<div class="debug-bar">
			<div style="height: 100%; max-height: 290px; overflow-y: auto; overflow-x: hidden;">
				<div class="debug-content">-hello--</div>
			</div>
		</div>
		<?php endif ?>

	</footer>


		<script>



		var opened = 0;

		$(function() {
			$('.toggle-debug-bar').click(function() {
				if (opened == 0) {
					$('.debug-bar').show();

					$.get("<?php echo base_url('main/ajax/debug_query'); ?>", function(response) {
						if(response.status == true){
							var debug = '';
							$.each(response.data, function(key, value) {
								debug += '<pre>' + value + '</pre><hr>';
							});
							$('.debug-content').html(debug);
						}
					},"json");

					opened = 1;
				} else {
					$('.debug-bar').hide();
					opened = 0;
				}
			});

		});
		</script>

	<!-- Le javascript
	================================================== -->
	<!-- Placed at the end of the document so the pages load faster -->
	
	
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/modernizr-2.8.3.min.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/widgets.js"></script>
	<!-- <script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-editable.min.js"></script> -->
	<!-- <script type="text/javascript" src="<?php echo base_url() ?>assets/js/select2.js"></script> -->
	
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-transition.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-alert.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-modal.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-dropdown.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-scrollspy.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-tab.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-button.js"></script>
	<!-- <script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-carousel.js"></script> -->
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-typeahead.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-affix.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/nagging-menu.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jqBootstrapValidation.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.tablePagination.0.5.min.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.dataTables.min.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/dataTables.fixedColumns.min.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/dataTables.extensions.select.js"></script>	
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/dataTables.keyTable.min.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/dataTables.pagination.input.js"></script>
  <script src="<?php echo base_url() ?>assets/js/datatable/dataTables.buttons-1.6.1.min.js"></script>
  <script src="<?php echo base_url() ?>assets/js/datatable/buttons.flash-1.6.1.min.js"></script>
  <script src="<?php echo base_url() ?>assets/js/datatable/jszip-3.10.1.min.js"></script>
  <script src="<?php echo base_url() ?>assets/js/datatable/pdfmake-0.1.53.min.js"></script>
  <script src="<?php echo base_url() ?>assets/js/datatable/vfs_fonts-0.1.53.js"></script>
  <!-- Commented out due to console error: can't access property "createElementNS" - doesn't affect functionality -->
  <!-- <script src="<?php echo base_url() ?>assets/js/datatable/buttons.html5-1.6.1.min.js"></script> -->
  <script src="<?php echo base_url() ?>assets/js/datatable/buttons.print-1.6.1.min.js"></script>

	<?php
		if (!empty($bootstrap3) && $bootstrap3) {
			echo '<script type="text/javascript" src="'.base_url().'assets/js/moment.js"></script>';
			echo '<script type="text/javascript" src="'.base_url().'assets/js/select2-403.full.min.js"></script>';
			echo '<script type="text/javascript" src="'.base_url().'assets/js/bootstrap3-datetimepicker.js"></script>';
			echo '<script type="text/javascript" src="'.base_url().'assets/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>';
			echo '<script type="text/javascript" src="'.base_url().'assets/js/bootbox.v4.min.js"></script>';
			echo '<script type="text/javascript" src="'.base_url().'assets/js/dataTables.bootstrap.min.js"></script>';
			echo '<script type="text/javascript" src="'.base_url().'assets/js/bootstrap-3.2.0-carousel.js"></script>';
			echo '<script type="text/javascript" src="'.base_url().'assets/js/bootstrap-3.2.0-transition.js"></script>';
			echo '<script type="text/javascript" src="'.base_url().'assets/js/bootstrap-3.2.0-collapse.js"></script>';
			echo '<script type="text/javascript" src="'.base_url().'assets/js/datatable/dataTables.rowsGroup.js"></script>';
		} else {
			echo '<script type="text/javascript" src="'.base_url().'assets/js/select2.js"></script>';
			echo '<script type="text/javascript" src="'.base_url().'assets/js/bootstrap-collapse.js"></script>';
			echo '<script type="text/javascript" src="'.base_url().'assets/js/bootstrap-datetimepicker.min.js"></script>';
			echo '<script type="text/javascript" src="'.base_url().'assets/js/bootbox.min.js"></script>';
			echo '<script type="text/javascript" src="'.base_url().'assets/js/datatable/dataTables.rowsGroup.js"></script>';
		}
	?>	
	<script>
		$(function() { $.support.transition = false; })
	</script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-modalmanager.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.maskedinput.min.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.serialize-object.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.validate.min.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.validate.bootstrap.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.autoSuggest.minified.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/numeral.js"></script>
	
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.numeric.js"></script>
	
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.masking.min.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.handsontable.full.js?d=170103b"></script>
	

	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/tree_multiselect.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-tooltip.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-popover.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/vscroller.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jqClock.js"></script>

	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.fixheadertable.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.floatThead.min.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.inputmask.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.inputmask.date.extensions.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.inputmask.numeric.extensions.js"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.ml-keyboard.min.js"></script>
	<script type="text/javascript" src="<?php echo base_url('assets/js/toastr.min.js') ?>"></script>
	<script type="text/javascript" src="<?php echo base_url('assets/js/jquery-qubit.min.js') ?>"></script>
	<script type="text/javascript" src="<?php echo base_url('assets/js/classie.js') ?>"></script>
	<script type="text/javascript" src="<?php echo base_url('assets/js/TweenMax.min.js') ?>"></script>
	<script type="text/javascript" src="<?php echo base_url('assets/js/global/custom-popup.js') ?>?v=1.2.1"></script>
	<link rel="stylesheet" href="<?php echo base_url('assets/css/jquery.bonsai.css') ?>">
	<script type="text/javascript" src="<?php echo base_url('assets/js/jquery.json-list.js') ?>"></script>
	<script type="text/javascript" src="<?php echo base_url('assets/js/jquery.bonsai.js') ?>"></script>
	<script type="text/javascript" src="<?php echo base_url('assets/js/Sortable.js') ?>"></script>
	<script type="text/javascript" src="<?php echo base_url('assets/plugins/dnCalendar/js/dncalendar.min.js') ?>"></script>

	<script type="text/javascript" src="<?php echo base_url('assets/js/global/ui.js?d=190704a') ?>"></script>
		
	<script type="text/javascript">
	var audioKring = document.getElementById('audioKring');


	var supportToastr =  toastr;
	var options = {
		positionClass : "toast-top-right",
		closeButton : true,
		debug : false,
		newestOnTop : true,
		progressBar : false,
		preventDuplicates : false,
		onclick : null,
		timeOut: 0, 
		extendedTimeOut: 0, 
		showEasing: "swing", 
		hideEasing: "linear", 
		showMethod: "fadeIn", 
		hideMethod: "fadeOut", 
		tapToDismiss: true,
		onHidden: function () {
			audioKring.pause();
		},
		onShown: function () {
			audioKring.play();
		},
	}

	var jqValidateReq = <?php echo !empty($jqValidateReq) ? (int)$jqValidateReq : 0;?>;
	if( jqValidateReq == true) {
		$(function () { $("input,select,textarea").not("[type=submit]").jqBootstrapValidation(); } );
	}
	$.support.transition = false;
	
	<?php // BOF lockscreen by Nanda ?>
	<?php if (ENVIRONMENT != 'development'): ?>
	<?php if(!empty($isSessionAlive) && $this->session->userdata('islock') == 'true') : ?>
	showLockScreen();
	<?php endif; ?>
	var isSessionAlive = <?php echo !empty($isSessionAlive) ? $isSessionAlive : 0; ?>;
	var lastActivity;
	var alertTime  = <?= !empty($this->config->config["sess_time_to_alert"]) ? $this->config->config["sess_time_to_alert"] : 86400 ?>;
	var remainingTime = alertTime;
	var interval;

	localStorage.setItem('lockTimer', alertTime);

	window.addEventListener('beforeunload', function (e) {
		sessionStorage.tabId = window.tabId;
		return null;
	});

	window.addEventListener('load', function (e) {
		if (sessionStorage.tabId) {
			window.tabId = sessionStorage.tabId;
			sessionStorage.removeItem('tabId');
		} else {
			window.tabId = Math.floor(Math.random() * 1000000);
		}
		let activeTabs = localStorage.getObject('activeTabs') || [];
		activeTabs.push(window.tabId);
		activeTabs = activeTabs.filter(function(item, i, tabs) {
			return i == tabs.indexOf(item);
		});
		localStorage.setObject('activeTabs', activeTabs);
		return null;
	});

	function runInterval() {
		if (interval) {
			clearInterval(interval);
		}
		interval = setInterval(function() {
			var $el = $('#btnLock');
			if(localStorage.getItem('lockTimer') <= 0) {
				$el.prop('title', 'session habis').tooltip('fixTitle');
				clearInterval(interval);
				showLockScreen();
				return;
			}
			var minutes = Math.floor( Math.round(localStorage.getItem('lockTimer')) / 60 );
			if (minutes < 10) minutes = "0" + minutes;
			var seconds = Math.round(localStorage.getItem('lockTimer')) % 60;
			if (seconds < 10) seconds = "0" + seconds; 
			var teks = 'sisa session '+minutes + ':' + seconds;
			$el.prop('title', teks).tooltip('fixTitle');
			<?php if (ENVIRONMENT != 'production'): ?>
			$('.info-session-remain').text(minutes + ':' + seconds);
			<?php endif ?>
			// remainingTime--;
			let numOfTabs = (localStorage.getObject('activeTabs') || []).length;
			let reducer = numOfTabs > 0 ? 1/numOfTabs : 1;
			localStorage.setItem('lockTimer', localStorage.getItem('lockTimer')-reducer);
		}, 1000);
	};

	if (isSessionAlive > 0) {
		runInterval();
		$('#btnLock').on('click', function() {
			event.preventDefault();
			showLockScreen();
		});
		$('#inputRePassword').on('keydown', function(event) {
			if (event.keyCode == 13 && $('#myModalSessionTimeout').is(':visible')) {
				$('#btnRelogin').trigger('click');
			};
		});
	};
	$('#btnRelogin').on('click', function() {
		$.ajax({
			url: "<?php echo site_url('main/main/relogin') ?>",
			type: 'POST',
			dataType: 'json',
			data: $('#formLoginModal').serializeObject(),
		})
		.done(function(res) {
			if (res === true) {
				localStorage.setItem('lockTimer', alertTime);
				runInterval();
				$('#inputRePassword').val('');
				$('#myModalSessionTimeout').modal('hide');
				$.ajax({
					url: "<?php echo site_url('main/main/setlock') ?>",
					type: 'POST',
					data: {
						is_lock: false,
					},
				});
			}
			else{
				alert('Password tidak cocok.');
				$('#inputRePassword').focus();
			};
		});
	});
	$('#btnRelogout').on('click', function() {
		window.location = "<?php echo site_url('main/main/logout');?>";
	});

	$('#myModalSessionTimeout').on('shown', function () {
		$('#inputRePassword').focus();
		window.addEventListener('beforeunload', function(e) {
			window.location = "<?php echo site_url('main/main/logout');?>";
		});
		$(document).on('keypress', function(event) {
			if (event.keyCode == 9) {
				event.preventDefault();
			};
		});
	});

	function showLockScreen() {
		localStorage.setItem('lockTimer', 0);
		$('#myModalSessionTimeout').modal('show');
		$('#inputRePassword').focus();
		$.ajax({
			url: "<?php echo site_url('main/main/setlock') ?>",
			type: 'POST',
			data: {
				is_lock: true,
			},
		});
		$(document).on('keypress', function(event) {
			if (event.keyCode == 13) {
				event.preventDefault();
			};
		});
	};
	$(document).ready(function() {
		<?php if (!empty($sess_unlock_on_ajax)): ?>
		$(document).ajaxComplete(function() {
			localStorage.setItem('lockTimer', alertTime);
		});
		<?php endif ?>
		$(document).on('click', 'button, ol.bonsai li', function(event) {
			localStorage.setItem('lockTimer', alertTime);
		});
		$(document).on('change', 'input, textarea', function(event) {
			localStorage.setItem('lockTimer', alertTime);
		});
	});
	<?php endif ?>
	<?php // EOF lockscreen by Nanda ?>

	servertime = parseFloat( $("input#servertime").val() ) * 1000;
	$("#clock").clock({"format":"24","langSet":"simrs","timestamp":servertime});
	$(document).ready(function() {
		$(document).tooltip({selector:"[data-toggle=tooltip]", container: 'body'});
		if (typeof toastr != 'undefined') {
			toastr.options.positionClass = "toast-bottom-right";
		}
		if (typeof phperror !== 'undefined') { console.warn($(phperror).text());};
		<?php if (false) : //disabled utisupport ?>
		$(document).on('click', 'html', function(event) {
			$('iframe.mibew-chat-frame').hide();
		});
		$(document).on('click', 'iframe.mibew-chat-frame,#icon-chat', function(event) {
			// event.preventDefault();
			event.stopPropagation();
		});
		$(document).on('click', '#icon-chat', function(event) {
			if ($('iframe.mibew-chat-frame').attr('src')) {
				$('iframe.mibew-chat-frame').show();
			} else {
				$('#mibew-agent-button').trigger('click');
				$('iframe.mibew-chat-frame').show();
			}
		});
		<?php endif; ?>
		
		// Search Modul
		$(document).on('click', '#btnMainMenuSearchModul', function(event) {
			$('#containerMainMenuSearchModul').removeClass('hide');
			$('#keywordMainMenuSearchModul').focus().select2('open');
		});
		<?php $is_admin = $this->session->userdata('isadmin'); if (defined('FITUR_SEARCH_APP') && (FITUR_SEARCH_APP == 'ALL' || (FITUR_SEARCH_APP == 'ADMIN_ONLY' && $is_admin))) : ?>
			<?php if (!empty($bootstrap3) && $bootstrap3) : ?>
				$('#keywordMainMenuSearchModul').select2({
					ajax: {
						url: '<?php echo site_url("/main/ajax/s2_modul") ?>',
						data: function(params) {
							var query = {
								search: params.term,
								type: 'module',
								formatted: true,
							}
							return query;
						},
						dataType: 'json',
					},
					theme: "bootstrap",
					placeholder: "Ketik untuk cari modul",
					escapeMarkup: function(markup) {
						return markup;
					}
				}).on('select2:select', function (e) {
					var data = e.params.data;
					if (typeof data.url !== 'undefined') {
						window.location.href = data.url;
					}
				}).on('select2:close', function(e) {
					$('#containerMainMenuSearchModul').addClass('hide');
				}); 
			<?php else : ?>
				$('#keywordMainMenuSearchModul').select2({
					minimumInputLength: 2,
					width: 300,
					ajax: { 
						url: '<?php echo site_url("/main/ajax/s2_modul") ?>',
						dataType: 'json',
						quietMillis: 250,
						data: function (term, page) {
							return {
								search: term,
								formatted: true,
							};
						},
						results: function (data, page) { 
							return { results: data.results };
						},
						cache: true
					},
					placeholder: "Ketik untuk cari modul",
					escapeMarkup: function(markup) {
						return markup;
					}
				}).on('change', function(e) {
					var data = e.added;
					if (typeof data.url !== 'undefined') {
						window.location.href = data.url;
					}
				}).on('select2-close', function(e) {
					$('#containerMainMenuSearchModul').addClass('hide');
				}); 
			<?php endif ?>
		<?php endif ?>
		$( document ).ajaxComplete(function( event, xhr, settings ) {
			if (xhr.status === 412) {
				/* if(confirm('Session ada sudah habis, login ulang?')){
					window.location.href = window.location.href;
				} */
			}
		});
	});

	<?php 
	// push notification after login

	//Jangan tunda pekerjaanmu sampai besok, sementara kau bisa mengerjakannya hari ini. - Benjamin Franklin
	$username = $this->session->userdata('username');
	$groupid = $this->session->userdata('usergroupid');
	if ($username && $groupid): ?>
	var webSocket = null;
	var messages = document.getElementById("messages");
	var $notif_container = $('#topNotif');
	var $notif_judul = $('#judulTopNotif');
	var $notif_isi = $('#teksTopNotif');

	function openSocket(){
		<?php if (ENVIRONMENT != 'development' && !empty(WEBSOCKET_SERVER) ) : ?>
		<?php if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO'])) $_SERVER['REQUEST_SCHEME'] = $_SERVER['HTTP_X_FORWARDED_PROTO']; ?>
			<?php if ($_SERVER['REQUEST_SCHEME'] == 'http' || ($_SERVER['REQUEST_SCHEME'] == 'https' && ALLOW_HTTPS_OPEN_WEB_SOCKET==TRUE) ) : ?>
					if(webSocket !== null && webSocket.readyState !== WebSocket.CLOSED){
						return;
					}
					if (webSocket) {
						webSocket.close(3001);
					} else {
						// Create a new instance of the websocket
						webSocket = new WebSocket("<?php echo WEBSOCKET_SERVER ?>/<?php echo $username ?>/<?php echo $groupid ?>/push-info","push-info");

						webSocket.onopen = function(event){
							console.log("Websocket connection opened");
							if(event.data === undefined)
								return;
							writeResponse(event.data);
						};

						webSocket.onmessage = function(event){
							writeResponse(event.data);
						};

						webSocket.onclose = function(event){
							if (event.code == 3001) {
								console.log('Websocket connection closed');
							} else {
								console.log('Websocket connection error');
							}
							webSocket = null;
						};
					}
			<?php endif ?>
		<?php else : ?>
			console.log('Websocket connection disabled on DEVELOPMENT');
		<?php endif ?>
	}

	function closeSocket(){
		webSocket.close();
	}

	function writeResponse(response){
		if (response != 0 && response.length > 0) {
			response = $.parseJSON(response);
			if (response.groupid == 0 || response.groupid == <?php echo $groupid ?>) {
				showMdPopupNotif(response.judul,response.isi,response.warna);
			} else if (typeof response.method !== 'undefined' && response.method == 'sso_logout') {
				if (typeof response.username !== 'undefined' && response.username == '<?php echo $username ?>') {
					var isi = '<i class="fa fa-2x fa-frown-o"></i><br><br>Halaman ini akan dimuat ulang (reload) secara otomatis, <br>karena user <i>'+response.username+'</i> telah logout pada '+response.time+' ('+response.ip+').<br><br>Silahkan login ulang.';
					var url = '';
					if (typeof response.url !== 'undefined') {
						url = response.url
					}
					showMdPopupNotif('ANDA TER-LOGOUT',isi,'198,40,40', function() { 
						// if (url) {
						// 	window.location.href = url
						// } else {
							window.location.reload()
						// }
					});
				}
			} else if (typeof response.method !== 'undefined' && response.method == 'single_active_login' && response.method == 'single_active_login' && response.ip_login!='<?php echo $_SERVER['REMOTE_ADDR']; ?>') {
				if (typeof response.username !== 'undefined' && response.username == '<?php echo $username ?>') {
					showMdPopupNotif(response.judul,response.isi,'198,40,40', function() { 
						window.location.reload()
					});
				}
			} else if (typeof response.method !== 'undefined' && response.method == 'hasil_lab') {
				var list_ip = [];
				var arraySod = [];
				var arrayIsiLab = [];
				var arrayNoRm = [];

				if(typeof response.list_ip !== 'undefined'){
					list_ip = response.list_ip.split("|");
				}
				if (typeof list_ip == 'object' && list_ip.indexOf('<?php echo $_SERVER['REMOTE_ADDR']; ?>') >= 0) {
					var path = window.location.href;
					var url_monitoring = '';

					if(typeof response.sod !== 'undefined' && response.sod){
						sod = response.sod
						url_monitoring = "<?php echo site_url('pelayanan_penunjang/monitoring_hasil_lis') ?>"+"?sod="+response.sod;
					}
					var url_emr = '';
					if(typeof response.no_reg !== 'undefined' && response.no_reg){
						url_emr = "<?php echo site_url('emr/form') ?>"+"?noreg="+response.no_reg;
					}
					var url_action = url_monitoring;
					if(path.includes("emr")){
						url_action = url_emr;
					}

					if(localStorage["sod"]!=undefined && localStorage["isiLab"]!=undefined && localStorage["noRm"]!=undefined){
						var arraySod = JSON.parse(localStorage["sod"]); 
						var arrayIsiLab = JSON.parse(localStorage["isiLab"]); 
						var arrayNoRm = JSON.parse(localStorage["noRm"]); 
						var index = arraySod.includes(response.sod);

						if(arraySod.length>0 && arrayIsiLab.length>0 && arrayNoRm.length>0){
							if(index==false){
								supportToastr.info('','<div>'+response.isi+'</div><div><button type="button" id="okBtnNotifLab" class="btn btn-primary" onclick=redirectPelayananPenunjang('+response.sod+') >Lihat</button><button type="button" id="okBtnNotifLab" onclick=clearNotif('+response.sod+') class="btn btn-warning">Stop</button></div>',options);
								arraySod[arraySod.length]=response.sod;
								arrayIsiLab[arrayIsiLab.length]=response.isi;
								arrayNoRm[arrayNoRm.length]=response.no_rm;
							}
						}
						else{
							arraySod[0] = response.sod;
							arrayIsiLab[0] = response.isi;
							arrayNoRm[0] = response.no_rm;
							supportToastr.info('','<div>'+response.isi+'</div><div><button type="button" id="okBtnNotifLab" class="btn btn-primary" onclick=redirectPelayananPenunjang('+response.sod+') >Lihat</button><button type="button" id="okBtnNotifLab" onclick=clearNotif('+response.sod+') class="btn btn-warning">Stop</button></div>',options);
						}
					}
					else{						
						arraySod[0] = response.sod;
						arrayIsiLab[0] = response.isi;
						arrayNoRm[0] = response.no_rm;
						supportToastr.info('','<div>'+response.isi+'</div><div><button type="button" id="okBtnNotifLab" class="btn btn-primary" onclick=redirectPelayananPenunjang('+response.sod+') >Lihat</button><button type="button" id="okBtnNotifLab" onclick=clearNotif('+response.sod+') class="btn btn-warning">Stop</button></div>',options);
					}

					localStorage["sod"] = JSON.stringify(arraySod);
					localStorage["isiLab"] = JSON.stringify(arrayIsiLab);
					localStorage["noRm"] = JSON.stringify(arrayNoRm);
				}
			} else if (typeof response.method !== 'undefined' && response.method == 'scan_simetris') {
				var qrcode = '';
				if(typeof response.qrcode !== 'undefined' && response.qrcode){
					qrcode = response.qrcode;
					var target = $(`.tagQrCodeScanSimetris[value=${qrcode}]`);
					var isThere = target.length > 0;
					if(isThere)
						target.click();
				}
			} else if (typeof response.method !== 'undefined' && response.method == 'wo_penunjang') {
				if (typeof loadDataNotifWoPenunjangCito !== "undefined") {
					loadDataNotifWoPenunjangCito(response);
				}
			}
			openSocket();
		}
	}

	function showModalResiden() {
		$('#pdsmfKodeSMF').val('<?php echo $this->session->userdata('kode_smf') ?>');
		$('#pdsmfNamaResiden').val('<?php echo addslashes(htmlentities($this->session->userdata('fullname_pegawai'))) ?>');
		$('#modalPilihDokterSMF').modal('show');
	}

	$(document).ready(function() {

		<?php if ($_SERVER['REQUEST_SCHEME'] != 'https' || ALLOW_HTTPS_OPEN_WEB_SOCKET==TRUE) : ?>
		openSocket();
		<?php endif ?>
		if(localStorage['sod']!=undefined && localStorage["isiLab"]!=undefined){
			showNotifLab(localStorage["sod"], localStorage["isiLab"], localStorage["noRm"]);
		}

		<?php if ($this->session->userdata('isresiden') == 1 && empty($this->session->userdata('kode_dpjp_residen'))) : ?>
			showModalResiden();
		<?php endif ?>
		<?php
			// if (($totalDaysPasswordChanged == '-1' || $totalDaysPasswordChanged > 90)) {
			// 	if (!isset($_GET['np'])) {
			// 		$notif_change_password = 'bootbox.dialog("Password Anda sudah melebihi masa kadaluarsa. Silakan perbarui password Anda melalui tombol di bawah ini!",[
			// 				{
			// 					"label" : "Perbarui Password",
			// 					"class" : "btn-primary",
			// 					"callback": function(e){
			// 						window.location.href = "'.site_url('administrasi/profil').'?np=1&r='.$_SERVER['REQUEST_URI'].'"
			// 					}   
			// 				}
			// 			]);';
			// 		$notif_change_password_bs3 = 'bootbox.dialog(
			// 				{
			// 					"message" : "Password Anda sudah melebihi masa kadaluarsa '.round($totalDaysPasswordChanged).'. Silakan perbarui password Anda melalui tombol di bawah ini!",
			// 					buttons : {
			// 						okBtn : {
			// 							"label" : "Perbarui Password",
			// 							"className" : "btn btn-primary",
			// 							"callback": function(e){
			// 								window.location.href = "'.site_url('administrasi/profil').'?np=1&r='.$_SERVER['REQUEST_URI'].'"
			// 							}
			// 						}
			// 					}
			// 				}
			// 			);';
			// 		if (!empty($bootstrap3) && $bootstrap3) {
			// 			echo $notif_change_password_bs3;
			// 		} else {
			// 			echo $notif_change_password;
			// 		}
			// 	}
			// }
		?>
	});

	<?php endif ?>
	
	</script>

	<?php
	# Script for annoying notification :D
	if( function_exists('popUpNotification') )
	{
		popUpNotification();
	}

	# Script for annoying notification :D
	if( function_exists('popUpAllNotification') )
	{
		popUpAllNotification();
	}

	if( function_exists('popUpSisrute') )
	{
		popUpSisrute();
	}

	if( function_exists('popupPasienRujukIrnaBelumVerifikasi') )
	{
		popupPasienRujukIrnaBelumVerifikasi();
	}
	
	?>

	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/application.js?t=<?php echo uniqid(); ?>"></script>
	<script type="text/javascript" src="<?php echo base_url() ?>assets/js/moment.js"></script>

	<?php
		# Nofifikasi Reservasi Rawat Inap Dari IGD 
		//$this->load->view('registrasi/view_notifikasi_reservasi_rawat_inap');
		// $this->load->view('registrasi/modal/modal_notif_samping');

		# Notifikasi Reservasi dari IGD untuk Admisi folloup pasien yg rujuk ke IRNA
		//$this->load->view('master/view_notif_pasien_rujuk_irna_belum_verif');

	?>
	<script type="text/javascript">
	<?php if(defined('ENABLE_SERVICE_WORKER') && ENABLE_SERVICE_WORKER === TRUE) : ?>
		if ('serviceWorker' in navigator) {
			console.log('CLIENT: service worker registration in progress.');
			navigator.serviceWorker.register('/sw-simrs.js').then(function() {
				console.log('CLIENT: service worker registration complete.');
			}, function() {
				console.log('CLIENT: service worker registration failure.');
			});
		} else {
			console.log('CLIENT: service worker is not supported.');
		}
	 <?php endif; ?>

	 function confirmLogout() {
	 	var parameters = {
				judul: 'KONFIRMASI',
				isi: "Proses logout akan membuat user <em><?php echo $this->session->userdata['username'] ?? ''; ?></em> keluar dari sistem di semua browser dan komputer.<br><br>Apakah Anda yakin akan melanjutkan proses?",
				warna: 'gery',
				button:'OK'
		};
		showMdPopupConfirm(parameters, function(){
			showSystemLoading("Sistem sedang melakukan logout, harap tunggu sejenak...")
			$.ajax({
	 				url: "<?php echo site_url('main/logout_ajax') ?>",
	 				type: 'POST',
	 				dataType: 'json',
	 			})
	 			.done(function(results) {
	 				if(results.success){
	 					var data = {
							method: 'sso_logout',
							username: results.username,
							time: results.waktu,
							url:results.redirect,
							ip:'<?php echo $_SERVER['REMOTE_ADDR'] ?>',
						}
						try{
							webSocket.send(JSON.stringify(data));
						}catch{
							console.log('Failed sending message to webSocket');
						}

						hideSystemLoading();
						document.location.href = results.redirect || "<?php echo site_url('main/login') ?>";
	 				}
	 			});

		});

	}

	var ajNotif;
	function getGlobalNotification(last_date) {
		$('#container-header-notif .badge').text('')
		gShowLoading({id: 'container-header-notif .notif-list', message: 'Wait'})
		if (ajNotif) {
			ajNotif.abort()
		}
		ajNotif = $.ajax({
			url: '<?php echo site_url('main/ajax/get_notification') ?>',
			type: 'POST',
			dataType: 'json',
			data: {
				// limit_days: '10',
				last_date: last_date,
				<?php if ($this->session->userdata('kode_dokter')): ?>
				include: ['berkas_emr','pulang_h-1','esign_ulang','siap_esign'],
				<?php else: ?>
				include: ['all_user'],
				<?php endif ?>
			},
		}).done(function(res) {
			if (res['status'] == 1) {
				var $container = $('#container-header-notif .notif-list')
				var list = ''
				var cnt = Object.keys(res.data).length || 0
				if (cnt > 0) {
					$.each(res.data, function(index, val) {
						list += '<a href="'+val.url+'" class="list-group-item with-icon" data-noreg="'+val.no_reg+'" data-norm="'+val.no_rm+'" style="color: '+val.color+'; border-left: 4px solid '+val.color+';">'
						list += '<i class="fa '+val.icon+' list-group-item-icon"></i>'
						list += '<h5 class="list-group-item-heading">'+val.title+'</h5>'
						list += '<p class="list-group-item-text"> '+val.nama_pasien+' ('+val.tgl_reg+')</p>'
						if (val.keterangan != '' && val.keterangan != null) {
							list += '<p class="list-group-item-text"><em>Ket: '+val.keterangan+'</em></p>'
						}
						list += '</a>'
					});
				} else {
					list += '<a href="javascript:void(0)" class="list-group-item">Tidak ada notifikasi</a>'
				}
				// list += '<a href="javascript:void(0)" class="list-group-item load-more">Load More</a>'
				$container.html(list)
				if (cnt < 10) {
					$('#container-header-notif .badge').text(cnt)
				} else {
					$('#container-header-notif .badge').text('9+')
				}
			}
		}).fail(function() {
			console.log("error");
		}).always(function() {
			gHideLoading({id: 'container-header-notif .notif-list'})
		});
	}
	$(document).ready(function($) {
		$('#container-header-notif .bell').on('click', function(event) {
			event.preventDefault();
			// if (!$('#container-header-notif .notif-list').hasClass('opened')) {
			// 	getGlobalNotification()
			// }
			$('#container-header-notif .notif-list').toggleClass('opened');
		});
		// click outside menu will hide the menu
		$(document).click(function(event) { 
			var $target = $(event.target);
			if(!$target.closest('#container-header-notif').length && $('#container-header-notif .notif-list').hasClass('opened')) {
				$('#container-header-notif .notif-list').removeClass('opened');
			}
		});
		getGlobalNotification()
	});

	function redirectPelayananPenunjang(sod){
		var url_action2 = ''
		url_action2 = "<?php echo site_url('pelayanan_penunjang/monitoring_hasil_lis')?>?sod="+sod;
		if (url_action2) {
			// hapusListLocalStorage(sod);
			window.location = url_action2;
		}
	}

	function clearNotif(sod){
		let list = localStorage["sod"];
		let arrayList = JSON.parse(list);

		let noRm = localStorage["noRm"];
		let arrayNoRm = JSON.parse(noRm);

		var index = arrayList.indexOf(sod.toString());

		var no_rmx = arrayNoRm[index];

		if (sod!=undefined) {
			var newData = {};
			newData.sod = sod;
			newData.no_rm = no_rmx;
			$.ajax({
				type: 'POST',
				url: "<?php echo site_url('pelayanan_penunjang/pelayanan_penunjang/batal_order_notif_hasil'); ?>",
				data: newData,
				dataType: 'json',
				beforeSend: function () {
				},
				error: function (xhr, status) {
				},
				success: function (res) {
				}
			});
			hapusListLocalStorage(sod);
		}
	}

	function hapusListLocalStorage(sod){
		let list = localStorage["sod"];
		let arrayList = JSON.parse(list);

		let isiPesan = localStorage["isiLab"];
		let arrayIsiPesan = JSON.parse(isiPesan);

		let noRm = localStorage["noRm"];
		let arrayNoRm = JSON.parse(noRm);

		var index = arrayList.indexOf(sod.toString());

		if (index > -1) {
			arrayList.splice(index, 1);
			arrayIsiPesan.splice(index, 1);
			arrayNoRm.splice(index, 1);
		}
		localStorage["sod"] = JSON.stringify(arrayList);
		localStorage["isiLab"] = JSON.stringify(arrayIsiPesan);
		localStorage["noRm"] = JSON.stringify(arrayNoRm);
	}
	</script>
	</div>


</body></html>