/*
 * @author Esa Dwi Suryanta
 */


function get_minutes_from_date($param) {
	if ($param['tanggal_awal'] !== '' && $param['jam_awal'] !== '' && $param['tanggal_akhir'] !== '' && $param['jam_akhir'] !== '') {
		var count_minutes = 0;
		var split_tanggal_awal = $param['tanggal_awal'].split('-');
		var split_tanggal_akhir = $param['tanggal_akhir'].split('-');
		var first_date = split_tanggal_awal[2] + '/' + split_tanggal_awal[1] + '/' + split_tanggal_awal[0] + ' ' + $param['jam_awal'].substr(0, 5);
		var second_date = split_tanggal_akhir[2] + '/' + split_tanggal_akhir[1] + '/' + split_tanggal_akhir[0] + ' ' + $param['jam_akhir'].substr(0, 5);
		var count_minutes = ((Math.abs(new Date(second_date) - new Date(first_date)) / 1000) / 60);
		$('#' + $param['id_durasi']).val(count_minutes);
	}
}


function clear_form($id, $exclude_id) {
	if ($id) {
		if ($exclude_id !== undefined) {
			$exclude_id = '[id=' + $exclude_id + ']';
		} else {
			$exclude_id = '';
		}
		$('input,select,textarea', '#' + $id).not($exclude_id).each(function (i) {
			if ($(this).attr('type') === 'checkbox') {
				$(this).prop('checked', false);
			}
			if ($(this).attr('type') !== 'radio' && $(this).attr('type') !== 'checkbox') {
				$(this).val('');
			}
		});
	}
}

function disable_form($id, $exclude_id) {
	if ($id) {
		if ($exclude_id !== undefined) {
			$exclude_id = '[id=' + $exclude_id + ']';
		} else {
			$exclude_id = '';
		}
		$('input,select,textarea,button', '#' + $id).not($exclude_id).each(function (i) {
			$(this).prop('disabled', true);
		});
	}
}

function enable_form($id, $exclude_id) {
	if ($id) {
		if ($exclude_id !== undefined) {
			$exclude_id = '[id=' + $exclude_id + ']';
		} else {
			$exclude_id = '';
		}
		$('input,select,textarea,button', '#' + $id).not($exclude_id).each(function (i) {
			$(this).prop('disabled', false);
		});
	}
}

function check_validation_server(date) {
	var start_date = date.substring(0, 10);
	var start_clock = date.substring(11, 19);
	var split_start_date = start_date.split('-');
	var split_start_clock = start_clock.replace(/\:/g, '');
	var format_start_date = split_start_date[2] + split_start_date[1] + split_start_date[0] + split_start_clock;
	var server_date = getServerDate().split('-');
	var server_time = getServerTime().replace(/\:/g, '');
	var format_server_date = server_date[2] + server_date[1] + server_date[0] + server_time;
	if (format_start_date > format_server_date) {
		return  false;
	} else {
		return true;
	}
}

function check_validation_date(param_start_date, param_end_date) {
	var start_date = param_start_date.substring(0, 10);
	var start_clock = param_start_date.substring(11, 19);
	var split_start_date = start_date.split('-');
	var split_start_clock = start_clock.replace(/\:/g, '');
	var format_start_date = split_start_date[2] + split_start_date[1] + split_start_date[0] + split_start_clock;
	var end_date = param_end_date.substring(0, 10);
	var end_clock = param_end_date.substring(11, 19);
	var split_end_date = end_date.split('-');
	var split_end_clock = end_clock.replace(/\:/g, '');
	var format_end_date = split_end_date[2] + split_end_date[1] + split_end_date[0] + split_end_clock;
	if (format_end_date < format_start_date) {
		return false;
	} else {
		return true;
	}
}

function reset_form($id, $exclude_id) {
	$("div[class*=popover]", '#' + $exclude_id).not('.popover-inner, .popover-content').each(function () {
		$(this).remove();
	});
	if ($exclude_id === undefined) {
		$exclude_id = '';
	}
	$('input,select,textarea', '#' + $id).not('.select2-input, [id^=s2id_]' + $exclude_id).each(function () {
		$(this).removeClass('error');
		divError = $(this).parents("div[class*=error]").eq(0);
		divError.removeClass('error');
	});
}

function remove_required(containerId, notId) {
	var strNotId = '';
	if (notId !== undefined && notId !== '') {
		strNotId = strNotId + ', ' + notId;
	}
	$('input,select,textarea', '#' + containerId).not('.select2-input, [id^=s2id_]' + strNotId).each(function () {
		$(this).prop('required', false);
	});
}

function set_norm($no_rm, $id) {
	var $norm = $no_rm.replace(/\./g, '');
	if ($norm !== '' && $id !== '') {
		if ($.isNumeric($norm) === true)
		{
			var length = $norm.length;
			var result = '';
			for (var i = length; i < 8; i++) {
				result += '0';
			}
			var newNorm = result + $norm;
			if (newNorm.indexOf('.') === -1 && newNorm.length) {
				var s1 = newNorm.substring(0, 2);
				var s2 = newNorm.substring(2, 4);
				var s3 = newNorm.substring(4, 6);
				var s4 = newNorm.substring(6, 8);
				var newVal = s1 + '.' + s2 + '.' + s3 + '.' + s4;
				$('#' + $id).val(newVal);
				return newVal;
			}
		} else
		{
			$('#' + $id).val('');
			bootbox.alert('Nomor RM harus Angka');
		}

	} else {
		console.log('not valid parameter');
	}
}

function open_modal(selector) {
	$('#' + selector).modal('show');
}

function close_modal(selector) {
	$('#' + selector).modal('hide');
}

// Funtion to unset array with index like php unset( some  array )
// How to use : 
// var arr = ['one','two','three'];
// unset_array(arr, 'two');
// will return ['one','three']
function unset_array(arr) {
	var what, a = arguments, L = a.length, ax;
	while (L > 1 && arr.length) {
		what = a[--L];
		while ((ax = arr.indexOf(what)) !== -1) {
			arr.splice(ax, 1);
		}
	}
	return arr;
}

function print_laser(DocumentContainer) {
	var WindowObject = window.open("", "PrintWindow", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
	WindowObject.document.writeln('<style> .divHeight{min-height:240px !important;} th{height:15px!important;} td {font-size: 10px!important;}.nomor{vertical-align: middle !important; text-align: center !important;} .judul{vertical-align: middle !important; text-align: center !important;font-weight: bold!important;} .currency{text-align: right !important;} <\/style>');
	WindowObject.document.writeln('<style> .border-header {font-weight: bold; text-align: center; border-style: solid; border-width: thin 0px thin 0px; } <\/style>');
	WindowObject.document.writeln('<style> .border-atas-bawah {border-style: solid; border-width: thin 0px thin 0px; } <\/style>');
	WindowObject.document.writeln('<style> .border-atas {border-style: solid; border-width: thin 0px 0px 0px; } <\/style>');
	WindowObject.document.writeln('<style> .border-bawah {border-style: solid; border-width: 0px 0px thin 0px; } <\/style>');
	WindowObject.document.writeln('<style> .tebal {font-weight: bold; } <\/style>');
	WindowObject.document.writeln(DocumentContainer.innerHTML);
	WindowObject.document.close();
	WindowObject.focus();
	WindowObject.print();
	WindowObject.close();
}

function showSpinner() {
	$("ul#tabContentLink li.active .fa-spinner").removeClass("hide");
}
function hideSpinner() {
	$("ul#tabContentLink li.active .fa-spinner").addClass("hide");
}