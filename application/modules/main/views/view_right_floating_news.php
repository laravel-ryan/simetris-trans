<style type="text/css">
.rightbar-flyer-right-container { height: 500px; width: 300px; position: fixed; padding: 10px; box-sizing: border-box; top: auto; bottom: 0; right: -300px; overflow: visible; background: #00695C; border: 2px solid #7ea33a; border-right: none; z-index: 99; -webkit-transition: right .25s ease; -moz-transition: right .25s ease; -ms-transition: right .25s ease; -o-transition: right .25s ease; transition: right .25s ease; background-color: #fafafa; background-image: -moz-linear-gradient(right, #ffffff, #f2f2f2); background-image: -webkit-linear-gradient(right, #ffffff, #f2f2f2); background-image: -o-linear-gradient(right, #ffffff, #f2f2f2); background-image: linear-gradient(to left, #ffffff, #f2f2f2); }
.rightbar-flyer-right-container.float-show { right: 0; }
.rightbar-flyer-right-container hr { border-top: 1px solid #94ba4d; border-bottom: 1px solid #fff; }
.rightbar-flyer-right-container p i.fa.wrapper:before { content: "\f102"; }
.blink { animation-name: blinker; animation-duration: 0.7s; animation-timing-function: linear; animation-iteration-count: infinite; -webkit-animation-name: blinker; -webkit-animation-duration: 0.7s; -webkit-animation-timing-function: linear; -webkit-animation-iteration-count: infinite; }
.rightbar-flyer-right-container.float-show p i.fa.wrapper:before { content: "\f103"; }
.rightbar-flyer-right-container p { color: inherit; font: inherit; line-height: inherit; text-shadow: none; }
.rightbar-flyer-wrapper { position: absolute; left: -26px; /* top: 295px; */ color: #e5eb95; background: #7ea33a; transform: rotate(270deg); transform-origin: left top 0; -webkit-transform: rotate(270deg); -webkit-transform-origin: left top 0; -moz-transform: rotate(270deg); -moz-transform-origin: left top 0; z-index: 100; padding: 5px 15px; border-radius: 5px 5px 0 0; cursor: pointer; top: auto; bottom: 35px; }
.rightbar-flyer-wrapper a{ color:white!important; text-decoration: none; }
.rightbar-flyer-exclamation { position: absolute; left: -26px; top: 12px; z-index: 100; padding: 0px 1px; border-radius: 0; cursor: pointer; color: #ff5236; }
.rightbar-flyer-wrapper p { padding: 0; margin: 0; color: inherit; font-weight: 800; font-size: 14px; line-height: 1em; }
.rightbar-history-wrapper { position: absolute; top: 10px; bottom: 15px; width: 97%; width: calc(100% - 11px); overflow-y: auto; overflow-x: hidden; width: 285px; padding: 0; }
.rightbar-history-wrapper h1, .rightbar-history-wrapper h2, .rightbar-history-wrapper h3, .rightbar-history-wrapper h4, .rightbar-history-wrapper h5, .rightbar-history-wrapper h6 { line-height: 16px; }
#flyer-radio { top: auto; bottom: 15px; left: -2px; color: #E8F5E9; background: #388E3C; transform-origin: left bottom 0; -webkit-transform-origin: left bottom 0; -moz-transform-origin: left bottom 0; -webkit-transition: transform .25s cubic-bezier(.91, .8, .54, 1); -moz-transition: transform .25s cubic-bezier(.91, .8, .54, 1); -ms-transition: transform .25s cubic-bezier(.91, .8, .54, 1); -o-transition: transform .25s cubic-bezier(.91, .8, .54, 1); transition: transform .25s cubic-bezier(.91, .8, .54, 1); }
.rightbar-flyer-right-container.float-show #flyer-radio { transform: rotate(360deg); -webkit-transform: rotate(360deg); -moz-transform: rotate(360deg); transform-origin: left bottom 0; -webkit-transform-origin: left bottom 0; -moz-transform-origin: left bottom 0; }
.tile { width: 100px; padding: 20px; border-radius: 5px; display: flex; flex-direction: column; justify-content: center; }
.tile { z-index: 99999; height: 100px; background: #c2ce23; transition: box-shadow 0.3s ease-in-out; cursor: -webkit-grab; }
.tile:hover { box-shadow: 0 2px 7px 1px rgba(43, 59, 93, 0.29); }
.tile:active { cursor: -webkit-grabbing; box-shadow: 0 5px 15px 4px rgba(43, 59, 93, 0.29); }
.full-width { width: 100%; }
.full-height { height: 100%; }
.btn-antrian-sample { color: #009c9f; font-weight: bold; font-size: 3.5rem; }
.btn-antrian-sample:focus { color: #009c9f; }
.m-0 { margin: 0; }
.tree-float-container ol.bonsai .branch { position: relative; cursor: pointer; display: inline-block; width: 100%; padding: 5px; -webkit-transition: background-color .25s ease; -moz-transition: background-color .25s ease; -ms-transition: background-color .25s ease; -o-transition: background-color .25s ease; transition: background-color .25s ease; }
.tree-float-container ol.bonsai .branch:before, #tree-registrasi .tree-float-container ol.bonsai li.selected > .branch:before { content: ''; cursor: pointer; display: block; position: absolute; width: 1000px; height: 100%; top: 0; right: 100%; background-color: transparent; -webkit-transition: background-color .25s ease; -moz-transition: background-color .25s ease; -ms-transition: background-color .25s ease; -o-transition: background-color .25s ease; transition: background-color .25s ease; }
.tree-float-container ol.bonsai .branch.active, .tree-float-container ol.bonsai .branch:hover { background-color: rgb(232, 180, 118); }
.tree-float-container ol.bonsai .branch.active:before, .tree-float-container ol.bonsai .branch:hover:before { background-color: rgb(232, 180, 118); }
.tree-float-container ol.bonsai li { padding: 0 0 0 20px; }
.tree-float-container ol.bonsai li.has-children { margin-bottom: 0; }
.tree-float-container ol.bonsai li strong { padding: 20px 0; }
.tree-float-container ol.bonsai li.has-children > .thumb:after { font: normal normal normal 14px/1 FontAwesome; -webkit-font-smoothing: antialiased; content: "\f07b"; position: absolute; top: -3px; }
.tree-float-container ol.bonsai li.has-children.expanded > .thumb:after { content: "\f07c"; }
.tree-float-container ol.bonsai li .thumb { margin: 7px 0 0 -1.3em; z-index: 5; background: #fff; line-height: 1em; vertical-align: middle; height: 1em; border-radius: 4px; }
.tree-float-container ol.bonsai li.last-children:after { width: 20px; }
.tree-float-container ol.bonsai li.last-children .branch:after { font: normal normal normal 14px/1 FontAwesome; -webkit-font-smoothing: antialiased; content: "\f1c1"; display: block; position: absolute; height: 1px; width: 10px; top: 4px; left: -15px; z-index: 5; }
.tree-float-container ol.bonsai li.last-children[data-tipe="mp4"] .branch:after { content: "\f1c8"; }
.tree-float-container ol.bonsai li.last-children[data-tipe="doc"] .branch:after, .tree-float-container ol.bonsai li.last-children[data-tipe="docx"] .branch:after { content: "\f1c2"; }
.tree-float-container ol.bonsai li.last-children[data-tipe="xls"] .branch:after, .tree-float-container ol.bonsai li.last-children[data-tipe="xlsx"] .branch:after { content: "\f1c3"; }
.tree-float-container > ol.bonsai > li:after { border-top: none; height: 25px; width: 1px; border-left: 1px dashed #555; top: -16px; left: 8px; }
.tree-float-container > ol.bonsai > li:first-child:after { border-top: none; border-left: none; width: 0; display: none; }
.tree-float-container ol.bonsai > li.last-children .bonsai-leaf { width: 100%; display: block; }
.tree-float-container ol.bonsai > li.last-children .bonsai-leaf:after { content: ""; position: absolute; display: inline-block; top: 7px; right: 0px; width: 32px; font-size: 14px; text-align: right; margin-right: 10px; font: normal normal normal 14px/1 FontAwesome; color: #000; text-rendering: auto; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; }
.tree-float-container ol.bonsai > li.last-children[data-status="required"] .bonsai-leaf:after { content: "\f10c"; color: #c62828; }
.tree-float-container ol.bonsai > li.last-children.data-filled .bonsai-leaf:after, .tree-float-container ol.bonsai > li.last-children[data-status="filled"] .bonsai-leaf:after { content: "\f111"; color: #4CAF50; }
.tree-float-container ol.bonsai li.selected > .branch, .tree-float-container ol.bonsai li.selected > .branch:before { background-color: #FFEB3B; }
.tree-float-container ol.bonsai li:before { border: none; }
.tree-float-container ol.bonsai li:after { border: none; }
div#snars-right-container { bottom: auto; top: 0; }
div#snars-wrapper { bottom: auto; top: 250px; color: #fff2f9; background: #b71c1c; }
div#covid-right-container { bottom: auto; top: 260px; }
div#covid-wrapper { bottom: auto; top: 170px; color: #fff2f9; background: #1976D2; }
div#flyer-calendar { bottom: auto; top: 5px; color: #fff2f9; background: #1976D2; }
	</style>
	<?php
		$group_list = ($this->session->userdata('usergrouplist'))?$this->session->userdata('usergrouplist'):array();
		echo "<!--".json_encode($group_list)."-->";
		if (in_array(_GROUP_ANTRIAN_SAMPLE, $group_list) && in_array($_SERVER['REMOTE_ADDR'], explode("|", _IP_GROUP_ANTRIAN_SAMPLE))) :
	 ?>
	<div id='draggable' class='tile'>
		<div id="notifAntrianSample" class="alert alert-danger m-0" style="display:none; font-weight: bold; font-size: 0.4rem; line-height: 0.5rem;padding: 4px 7px 4px 7px;">203</div>
		<button class="btn full-width full-height btn-antrian-sample" id="btnAntrianSample" onclick="getAntrianSample()">B</button>
		<div class="alert alert-warning m-0" style="font-weight: bold; font-size: 0.5rem; text-align: center;padding: 4px 7px 4px 7px;">No. Terakhir : <span id="counterAntrianSample">B000</span></div>
	</div>
	<?php endif; ?>

	<?php if (defined('ENABLE_KALENDER_NASIONAL') && ENABLE_KALENDER_NASIONAL): ?>
	<div class="rightbar-flyer-right-container">
		<div id="flyer-calendar" class="rightbar-flyer-wrapper" title="KALENDER NASIONAL">
			<p><a href="javascript:showCalendar()" target="_self" class="link-unstyled"><i class="fa fa-calendar fa-rotate-90"></i></a></p>
		</div>
	</div>
	<div id="modalKalenderNasional" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="false" style="min-height: 400px">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					<h4 class="modal-title">KALENDER NASIONAL & <?php echo RS_NAMA_CAPS ?></h4>
				</div>
				<div class="modal-body">
					<div id="kalender-nasional"></div>
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div><!-- /.modal -->
	<?php endif ?>

	<?php if(DISPLAY_FLOATING_SNARS){?>
	<div id="snars-right-container" class="rightbar-flyer-right-container">
		<div id="snars-wrapper" class="rightbar-flyer-wrapper">
			<p><i class="fa wrapper"></i>&nbsp;&nbsp; REGULASI SNARS 1.1</p>
		</div>
		<div class="rightbar-history-wrapper">
			<div class="row-fluid">
				<div class="col-xs-12">
					<div class="input-group input-append">
						<input type="text" class="input-medium form-control rtw-input-search" id="rfnSnarsInputSearch">
						<span class="input-group-btn">
							<button type="button" class="btn btn-info rtw-btn-search" id="rfnSnarsBtnSearch">Search</button>
						</span>
					</div>
				</div>
			</div>
			<div id="tree-float-snars" class="tree-float-container">
				<?php if (!empty($floating_snars)) echo treeToHTML($floating_snars); ?>
			</div>
		</div>
	</div>
	<?php }?>
	
	<?php if(DISPLAY_FLOATING_COVID){?>
	<?php if (!empty($floating_covid)): ?>
	<div id="covid-right-container" class="rightbar-flyer-right-container" style="height: 185px;">
		<div id="covid-wrapper" class="rightbar-flyer-wrapper">
			<p><i class="fa wrapper"></i>&nbsp; INFO COVID-19</p>
		</div>
		<div class="rightbar-history-wrapper">
			<div id="tree-float-snars" class="tree-float-container">
				<?php echo treeToHTML($floating_covid); ?>
			</div>
		</div>
	</div>
	<?php endif ?>
	<?php }?>

	<div id="flyer-right-container" class="rightbar-flyer-right-container">
		<div class="rightbar-flyer-exclamation hide">
			<i class="fa fa-2x fa-exclamation-triangle blink"></i>
		</div>
		<div id="flyer-wrapper" class="rightbar-flyer-wrapper">
			<p><i class="fa wrapper"></i>&nbsp;&nbsp;<a href="" onclick="loadFloatingNewsTree('')">INFORMASI &amp; KEBIJAKAN</a></p>
		</div>
		<?php if (!empty($this->session->userdata('userid'))) : ?>
		<?php
			$group_list = ($this->session->userdata('usergrouplist'))?$this->session->userdata('usergrouplist'):array();
			if ((defined('GROUP_USER_KYC_VERIFIKATOR') && in_array(GROUP_USER_KYC_VERIFIKATOR, $group_list)) || in_array(KODE_GROUP_ADMINISTRATOR, $group_list)) :		?>
		<div class="rightbar-flyer-wrapper" style="bottom:287px;background:#388e3c;">
			<p><i class="fa wrapper"></i>&nbsp;&nbsp;<a onclick="loadKycPopUp()">KYC SATUSEHAT</a></p>
		</div>
		<?php endif; ?>
		<?php endif; ?>
		<div class="rightbar-history-wrapper">
			<div class="row-fluid">
				<div class="col-xs-12">
					<div class="input-group input-append">
						<input type="search" class="input-medium form-control rtw-input-search" id="rfnInputSearch">
						<span class="input-group-btn">
							<button type="button" class="btn btn-info rtw-btn-search" id="rfnBtnSearch">Search</button>
						</span>
					</div>
				</div>
			</div>
			<div id="tree-float-news" class="tree-float-container"></div>
		</div>
	</div>

	<div class="rightbar-flyer-right-container">
		<div id="flyer-radio" class="rightbar-flyer-wrapper <?php if(ENVIRONMENT == 'demo') echo 'hide' ?>" title="RADIO STREAMING">
			<p><a href="<?php echo URL_RADIO_STREAMING ?>" target="_blank" class="link-unstyled"><i class="fa fa-volume-up fa-rotate-90"></i></a></p>
		</div>
	</div>
	<script type="text/javascript">
		var snarsTree, beritaTree, ajLoadFloatingNewsTree, ajloadKycPopUp, ajLoadFloatingSnarsTree;
		
		$('body').on('mouseup',function(e){
			var $container = $(".rightbar-flyer-right-container");

			// if the target of the click isn't the container nor a descendant of the container
			if (!$container.is(e.target) && $container.has(e.target).length === 0) {
				$container.removeClass('float-show');
			}
		});

		var sPositions = localStorage.positions || "{}",
				positions = JSON.parse(sPositions);
		$.each(positions, function (id, pos) {
				$("#" + id).css(pos)
		})
		$("#draggable").draggable({
				containment: "body",
				scroll: false,
				stop: function (event, ui) {
						positions[this.id] = ui.position
						localStorage.positions = JSON.stringify(positions)
				}
		});

		function showCalendar() {
			<?php if (defined('ENABLE_KALENDER_NASIONAL') && ENABLE_KALENDER_NASIONAL) : ?>
			$('#modalKalenderNasional').modal('show')
			var notes = []

			var kalenderNasional = $('#kalender-nasional').dnCalendar({
				dataTitles: { defaultDate:'default', today :'Hari ini' },
				minDate: "<?php echo date('Y-01-01'); ?>",
				showNotes:true,
				notes: notes,
				monthNames: ["JANUARI","FEBRUARI","MARET","APRIL","MEI","JUNI","JULI","AGUSTUS","SEPTEMBER","OKTOBER","NOVEMBER","DESEMBER" ],
				monthNamesShort: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des' ],
				dayNames: ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'],
				dayNamesShort: ['Mgu','Sen','Sel','Rab','Kam','Jum','Sab' ],
				dayUseShortName: true,
				monthUseShortName: false,
				startWeek:'sunday',
				dayClick: function (date, view, note) {
					if (note.length > 0) {
						alert(note);
					}
				},
			});
			kalenderNasional.build();

			$.ajax({
				url: '<?php echo site_url('main/main/get_hari_libur_nasional') ?>',
				type: 'POST',
				dataType: 'json',
				data: {
					from: 'kalender',
				},
			}).done(function(res) {
				if (res.status == '1') {
					notes = res.data
				}
			}).fail(function() {
				console.log("Error load hari libur nasional");
			}).always(function() {
				kalenderNasional.update({notes: notes})
			});
			
			<?php else: ?>
			console.warn('Setting Kalender Nasional tidak aktif!')
			<?php endif ?>
		}

		function getAntrianSample() {
			$('#btnAntrianSample').prop('disabled',true);
			$.ajax({
						url: '<?php echo site_url('administrasi/antrian/next_counter_patologi_klinik') ?>',
						type: 'post',
						dataType: 'json',
						data: {type:'B'},
				})
				.done(function(result) {
				$('#notifAntrianSample').html(result.message);
				$('#notifAntrianSample').show(0).delay(3000).hide(0);
				if (typeof result.counter != 'undefined' && result.counter.num) {
					$('#counterAntrianSample').html(result.counter.jenis + jquery_leading_zero_str_pad(result.counter.num,3));
				}
				})
				.fail(function(jqXHR, textStatus) {
				$('#btnAntrianSample').prop('disabled',false);
				})
				.always(function() {
				$('#btnAntrianSample').prop('disabled',false);
				});
		};

		function jquery_leading_zero_str_pad (str, max) {
			str = str.toString();
			return str.length < max ? jquery_leading_zero_str_pad("0" + str, max) : str;
		}

		$('.floating-news-link').on('click', function(event) {
		});

		function loadFloatingSnarsTree(keyword) {
			if (ajLoadFloatingSnarsTree) {
				ajLoadFloatingSnarsTree.abort();
			}
			ajLoadFloatingSnarsTree = $.ajax({
				url: "<?php echo site_url('/main/ajax/get_floating_news_tree/') ?>",
				type: 'GET',
				dataType: 'json',
				data: {
					q: keyword,
					kode_parent: '<?php echo REF_PARENT_BERITA_SNARS ?>',
				},
				beforeSend: function () {
					// $('#panel-data-kunjungan .panel-body').addClass('panel-loading');
				}
			}).done(function (res) {
				if (res) {
					snarsTree = $('#tree-float-snars').html(simpleJsonToList(res)).find('> ol').bonsai({
						expandAll: true, // expand all items
						expand: null, // optional function to expand an item
						collapse: null, // optional function to collapse an item
						addExpandAll: false, // add a link to expand all items
						addSelectAll: false, // add a link to select all checkboxes
						selectAllExclude: null, // a filter selector or function for selectAll
						idAttribute: 'id', // which attribute of the list items to use as an id
						createInputs: false,
						checkboxes: false,
						handleDuplicateCheckboxes: false
					});
				} else {
					showToast('error', 'Terjadi kesalahan saat mengambil data deskripsi registrasi!');
				}
				// $('#panel-data-kunjungan .panel-body').removeClass('panel-loading');
			}).fail(function () {
				showToast('error', 'Error mengambil data floatnews snars!');
			}).always(function () {
				// $('#tree-float-news [data-url="/emr/form/resume"]').trigger('click');
			});
		}

		function loadFloatingNewsTree(keyword) {

			if($('#tree-float-news').html()!==''){
				return false;
			}

			if (ajLoadFloatingNewsTree) {
				ajLoadFloatingNewsTree.abort();
			}
			ajLoadFloatingNewsTree = $.ajax({
				url: "<?php echo site_url('/main/ajax/get_floating_news_tree/') ?>",
				type: 'GET',
				dataType: 'json',
				data: {
					q: keyword
				},
				beforeSend: function () {
					// $('#panel-data-kunjungan .panel-body').addClass('panel-loading');
					$('#tree-float-news').html('loading...');
				}
			}).done(function (res) {
				if (res) {
					beritaTree = $('#tree-float-news').html(simpleJsonToList(res)).find('> ol').bonsai({
						expandAll: keyword?true:false, // expand all items
						expand: null, // optional function to expand an item
						collapse: null, // optional function to collapse an item
						addExpandAll: false, // add a link to expand all items
						addSelectAll: false, // add a link to select all checkboxes
						selectAllExclude: null, // a filter selector or function for selectAll
						idAttribute: 'id', // which attribute of the list items to use as an id
						createInputs: false,
						checkboxes: false,
						handleDuplicateCheckboxes: false
					});
				} else {
					showToast('error', 'Terjadi kesalahan saat mengambil data deskripsi registrasi!');
				}
				// $('#panel-data-kunjungan .panel-body').removeClass('panel-loading');
			}).fail(function () {
				showToast('error', 'Error mengambil data floatnews!');
			}).always(function () {
				// $('#tree-float-news [data-url="/emr/form/resume"]').trigger('click');
			});
		}

		<?php if (!empty($this->session->userdata('userid'))) : ?>
		function loadKycPopUp() {
			<?php
				$fullname_pegawai = $this->session->userdata('fullname_pegawai');
				$nik_pegawai = $this->session->userdata('usernik');
				if (!empty($fullname_pegawai) && !empty($nik_pegawai)) :
			?>
			if (ajloadKycPopUp) {
				ajloadKycPopUp.abort();
			}
			$('#system-loading').modal();
			ajloadKycPopUp = $.ajax({
				url: "<?php echo site_url() ?>kyc/ajax.php",
				type: 'POST',
				dataType: 'json',
				data: {fullname:"<?php echo $fullname_pegawai ?>",nik:'<?php echo $nik_pegawai ?>'},
			}).done(function (res) {
				if (res) {
					let params = `scrollbars=no,resizable=no,status=no,location=no,toolbar=no,menubar=no,width=0,height=0,left=100,top=100`;
					window.open(res.url,"KYC",params);
				} else {
					showToast('error', 'Terjadi kesalahan saat mengambil data ke server SATUSEHAT');
				}
			}).fail(function () {
				showToast('error', 'Error mengambil data SATUSEHAT!');
			}).always(function () {
				$('#system-loading').modal('hide');
			});
			<?php
				else :
					echo "showToast('error', 'Silakan logout kemudian login ulang terlebih dahulu');";
				endif;
			?>
		}
		<?php endif; ?>

		$(document).ready(function() {
			snarsTree = $('#tree-float-snars > ol.bonsai').bonsai({
				addExpandAll: false, // add a link to expand all items
				addSelectAll: false, // add a link to select all checkboxes
				checkboxes: false,
				collapse: null, // optional function to collapse an item
				createInputs: false,
				expand: null, // optional function to expand an item
				expandAll: false, // expand all items
				handleDuplicateCheckboxes: false,
				idAttribute: 'id', // which attribute of the list items to use as an id
				selectAllExclude: null, // a filter selector or function for selectAll
			});
			var trsbonsaiSnars = $('#tree-float-snars > ol').data('bonsai');
			if (trsbonsaiSnars) {
				trsbonsaiSnars.expand($('#tree-float-snars > ol.bonsai > li'));
			}
			beritaTree = $('#tree-float-news > ol.bonsai').bonsai({
				addExpandAll: false, // add a link to expand all items
				addSelectAll: false, // add a link to select all checkboxes
				checkboxes: false,
				collapse: null, // optional function to collapse an item
				createInputs: false,
				expand: null, // optional function to expand an item
				expandAll: false, // expand all items
				handleDuplicateCheckboxes: false,
				idAttribute: 'id', // which attribute of the list items to use as an id
				selectAllExclude: null, // a filter selector or function for selectAll
			});

			$(document).off('click', '.tree-float-container .last-children');
			$(document).on('click', '.tree-float-container .last-children', function (event) {
				event.preventDefault();
				var url = $(this).data('url');
				window.open(url, '_blank');
				$.ajax({
					url: '<?php echo site_url('main/info_rs/log_news_download_by_user') ?>',
					type: 'post',
					dataType: 'json',
					data: {id:$(this).data('id')},
				});
			});
			$('#rfnBtnSearch').click(function(event) {
				event.preventDefault();
				$('#tree-float-news').html('');
				var keyword = $('#rfnInputSearch').val();
				loadFloatingNewsTree(keyword);
			});
			$('#rfnSnarsBtnSearch').click(function(event) {
				event.preventDefault();
				var keyword = $('#rfnSnarsInputSearch').val();
				loadFloatingSnarsTree(keyword);
			});
			$('.rtw-input-search').keydown(function(event) {
				if (event.keyCode == 13) {
					$(this).siblings('.input-group-btn').find('.rtw-btn-search').trigger('click');
				}
			});

			$('#flyer-wrapper').on('click', function(event) {
				event.preventDefault();
				$('#flyer-right-container').toggleClass('float-show');
			});
			$('#snars-wrapper').on('click', function(event) {
				event.preventDefault();
				$('#snars-right-container').toggleClass('float-show');
			});
			$('#covid-wrapper').on('click', function(event) {
				event.preventDefault();
				$('#covid-right-container').toggleClass('float-show');
			});
		});
	</script>