/*
 * mengcek apakah numeric dan integer
 * @param {type}
 * @returns {Boolean}
 */
function isIntegerNumeric(s) {
	var rgx = /[^0-9]/;
	if (s.search(rgx) !== -1) {
		return false;
	} else {
		return true;
	}
}
/*
 * cek lebih dari tanggal sekarang
 * @param {type} tgl
 * @returns {Boolean}
 */
function passToday(tgl) {
	var tglArr = tgl.split("-");
	var tglInput = tglArr[2] + '' + tglArr[1] + '' + tglArr[0];
	var today = getNewDate();
	var date = today.getDate();
	if (date < 10)
		date = '0' + date;
	var month = today.getMonth() + 1;
	if (month < 10)
		month = '0' + month;
	today = today.getFullYear() + '' + month + '' + date;

	return(tglInput > today);
}

/*
 * membuat titik format uang
 * @param {type} uang = string uang
 * @returns {addSeparatorTitik.uang|String}
 */
function addSeparatorTitik(uang) {
	if (uang.length > 3) {
		return addSeparatorTitik(uang.substring(0, uang.length - 3)) + '.' + uang.substring(uang.length - 3, uang.length);
	} else {
		return uang;
	}
}

/*
 * menghilangkan format titik (.) uang
 * @param {type} uang
 * @returns {@exp;uang@call;replace}
 */
function deleteSeparatorTitik(uang) {
	return uang.replace(/\./g, '');
}

/*
 * penghitung umur
 * @param {type} tgl = tanggal lahir
 * @returns {@exp;age@call;join}
 */
function calcAge(tgl) {
	if (tgl !== '') {
		var n = tgl.split('-');
		var todate = getNewDate();

		var age = [], tgl = new Date(n[2], n[1] - 1, n[0]),
				y = [todate.getFullYear(), tgl.getFullYear()],
				ydiff = y[0] - y[1],
				m = [todate.getMonth(), tgl.getMonth()],
				mdiff = m[0] - m[1],
				d = [todate.getDate(), tgl.getDate()],
				ddiff = d[0] - d[1];

		if (mdiff < 0 || (mdiff === 0 && ddiff < 0))
			--ydiff;
		if (mdiff < 0)
			mdiff += 12;
		if (ddiff < 0) {
			tgl.setMonth(m[1] + 1, 0);
			ddiff = tgl.getDate() - d[1] + d[0];
			--mdiff;
		}
		if (ydiff > 0)
			age.push(ydiff + ' th ');
		if (mdiff > 0)
			age.push(mdiff + ' bl ');
		if (ddiff > 0)
			age.push(ddiff + ' hari');
		return age.join('');

	}
}

/*
 * menambah atribut required tag input
 * @param {type} containerId = grup form
 * @param {type} notId = data not set, exp = #id1,#id2,.class1
 * @returns {undefined} */
function setRequired(containerId, notId) {
	var strNotId = '';
	if (notId !== undefined && notId !== '') {
		strNotId = strNotId + ', ' + notId;
	}
	$('input,select,textarea', '#' + containerId).not('.select2-input, [id^=s2id_]' + strNotId).each(function () {
		$(this).prop('required', true);
	});
}

/*
 * hapus atribut required tag input
 * @param {type} containerId = grup form
 * @param {type} notId = data not set, exp = #id1,#id2,.class1
 * @returns {undefined}
 */
function removeRequired(containerId, notId) {
	var strNotId = '';
	if (notId !== undefined && notId !== '') {
		strNotId = strNotId + ', ' + notId;
	}
	$('input,select,textarea', '#' + containerId).not('.select2-input, [id^=s2id_]' + strNotId).each(function () {
		$(this).prop('required', false);
	});
}

/*
 * menghapus alert validation
 * @param {type} containerId = grup form
 * @param {type} notId = data not set, exp = #id1,#id2,.class1
 * @returns {undefined}
 */
function resetValidationForm(containerId, notId) {
	$("div[class*=popover]", '#' + containerId).not('.popover-inner, .popover-content').each(function () {
		$(this).remove();
	});
	var strNotId = '';
	if (notId !== undefined && notId !== '') {
		strNotId = strNotId + ', ' + notId;
	}
	$('input,select,textarea', '#' + containerId).not(".select2-input, [id^=s2id_]" + strNotId).each(function () {
		$(this).removeClass('error');
		var divError = $(this).parents("div[class*=error]").eq(0);
		divError.removeClass('error');
	});
}

/*
 *
 * @param {type} identitas
 * @returns {undefined}menghapus pesan error validasi berdasarkan identitas tag tertentu
 */
function resetErrorValidationField(identitas) {
	var parent = $(identitas).parent();
	parent.find('div[class*=popover]').not('.popover-inner, .popover-content').remove();
	$(identitas).removeClass('error');
	var divError = $(identitas).parents("div[class*=error]").eq(0);
	divError.removeClass('error');
}
/*
 * memberikan format NO RM
 * @param {type} noRm
 * @returns {rmFormater.noRm|String}
 */
function rmFormater(noRm) {
	var length = noRm.length;

	var result = '';
	for (i = length; i < 8; i++) {
		result += '0';
	}
	return result + noRm;
}
/*
 * menambah separator NO RM
 * @param {type} getRm
 * @returns {String}
 */
function setRmSeparator(getRm) {
	if (getRm.indexOf('.') === -1 && getRm.length) {
		var s1 = getRm.substring(0, 2);
		var s2 = getRm.substring(2, 4);
		var s3 = getRm.substring(4, 6);
		var s4 = getRm.substring(6, 8);
		var newVal = s1 + '.' + s2 + '.' + s3 + '.' + s4;
		return newVal;
	}
}

/*
 * enable form
 * @param {type} id = id group form
 * @returns {undefined} */
function enableForm(id, notStr) {
	var group = document.getElementById(id);
	var inputs = group.getElementsByTagName("input");
	var buttons = group.getElementsByTagName("button");
	var selects = group.getElementsByTagName("select");
	var textarea = group.getElementsByTagName("textarea");
	for (var i = 0; i < inputs.length; i++) {
		if (inputs[i].id === 'inputKetRujukanMasuk') {
			continue;
		}
		inputs[i].disabled = false;
	}
	for (var i = 0; i < buttons.length; i++) {
		buttons[i].disabled = false;
	}
	for (var i = 0; i < selects.length; i++) {
		selects[i].disabled = false;
	}
	for (var i = 0; i < textarea.length; i++) {
		textarea[i].disabled = false;
	}
	$('#' + id + ' .inputDatePicker').datetimepicker('enable');

	if (typeof notStr !== 'undefined') {
		$(notStr, '#' + id).each(function (i, val) {
			$(val).prop('disabled', true);
		});
	}
}

/*
 *
 * @param {type} id = identitas
 * @param {type} stringNot('[id=regPasienLama],[id=regPasienBaru])
 * @returns {undefined}     */
function clearFields(id, stringNot) {
	$('input,select,textarea', '#' + id).not(stringNot).each(function (i) {
		if ($(this).attr('type') === 'checkbox') {
			$(this).prop('checked', false);
		}
		if ($(this).attr('type') === 'radio') {
			var elmName = $(this).prop('name');

			$('[name="' + elmName + '"]:first').prop('checked', true);
		}
		if ($(this).attr('type') === 'text' || $(this).attr('type') === 'hidden' || ($(this).prop('tagName') && $(this).prop('tagName').toLowerCase() == 'textarea')) {
			$(this).val('');
		}
		if ($(this).prop('tagName').toLowerCase() == 'select') {
			$(this).val($(this).find('option:first').val());
		}
	});
}

/*
 * id = id identitas group
 * stringNot ('[id=inputKetRujukanMasuk],[id=inputJenisPelayanan])
 */
function disableForm(id, stringNot) {
	$('input,select,textarea,button', '#' + id).not(stringNot).each(function (i) {
		$(this).prop('disabled', true);
	});
	$('#' + id + ' .inputDatePicker').datetimepicker('disable');
}

/*
 * @param {type} idForm = id form input
 * @param {type} arrFiled = array filed yang akan divalidasi
 * @returns {unresolved} = bolean true/ false
 */
function isValidFiledContent(identitasForm, arrFileds) {
	var isValidAll = true;
	var i = 0;
	while (isValidAll === true && i < arrFileds.length) {
		isValidAll = $('#' + identitasForm + ' #' + arrFileds[i] + '').valid();
		i++;
	}
	return isValidAll;
}


/*
 *
 * @param {type} idTglAwal = dd-mm-yyyy or dd/mm/yyyy
 * @param {type} idJamAwal = hh24:mi:ss
 * @param {type} idTgl = dd-mm-yyyy or dd/mm/yyyy
 * @param {type} idJam = hh24:mi:ss
 * algoritma
 bandingkan tgl ke tanggal awal
 jika > maka return true
 jika = maka
 bandingkan jam ke jam awal
 -jika >= maka return true
 -jika < maka return false (set jam ke jam_awal)
 jika < maka return false (set tgl jam ke tgl jam sekarang)
 * @returns {Boolean}
 */
function validLebihBesarSamaDenganWaktuAwal(idTglAwal, idJamAwal, idTglAkhir, idJamAkhir, autoSet, stringLabelWaktuAwal, stringLabelWaktuAkhir) {
	if (stringLabelWaktuAwal === '') {
		stringLabelWaktuAwal = 'Awal';
	}
	if (stringLabelWaktuAkhir === '') {
		stringLabelWaktuAkhir = 'Akhir';
	}

	var identitasTglAwal = '#' + idTglAwal;
	if (idTglAwal.substr(0, 1) === '#' || idTglAwal.substr(0, 1) === '.') {
		identitasTglAwal = idTglAwal;
	}
	var identitasJamAwal = '#' + idJamAwal;
	if (idJamAwal.substr(0, 1) === '#' || idJamAwal.substr(0, 1) === '.') {
		identitasJamAwal = idJamAwal;
	}
	var identitasTglAkhir = '#' + idTglAkhir;
	if (idTglAkhir.substr(0, 1) === '#' || idTglAkhir.substr(0, 1) === '.') {
		identitasTglAkhir = idTglAkhir;
	}
	var identitasJamAkhir = '#' + idJamAkhir;
	if (idJamAkhir.substr(0, 1) === '#' || idJamAkhir.substr(0, 1) === '.') {
		identitasJamAkhir = idJamAkhir;
	}

	var tglAwal = $(identitasTglAwal).val();
	var jamAwal = $(identitasJamAwal).val();
	var tglAkhir = $(identitasTglAkhir).val();
	var jamAkhir = $(identitasJamAkhir).val();

	var arrTglAwal = tglAwal.split(/-|\//);
	var numberJamAwal = jamAwal.replace(/\:/g, '');
	var numberTglAwal = arrTglAwal[2] + arrTglAwal[1] + arrTglAwal[0];

	var arrTglAkhir = tglAkhir.split(/-|\//);
	var numberJamAkhir = jamAkhir.replace(/\:/g, '');
	var numberTglAkhir = arrTglAkhir[2] + arrTglAkhir[1] + arrTglAkhir[0];
	//bandingkan tgl akhir ke tanggal awal
	if (parseInt(numberTglAkhir) > parseInt(numberTglAwal)) {//jika > maka return true
		return true;
	} else if (parseInt(numberTglAkhir) === parseInt(numberTglAwal)) {//jika = maka
		//bandingkan jam ke jam awal
		if (parseInt(numberJamAkhir) >= parseInt(numberJamAwal)) {//jika >= maka return true
			return true;
		} else {//jika < maka return false (set jam ke jam_awal)
			bootbox.alert('Jam ' + stringLabelWaktuAkhir + ' harus lebih besar atau sama dengan Jam ' + stringLabelWaktuAwal);
			if (autoSet === true) {//jika auto set
				$(identitasJamAkhir).val(jamAwal);
			}
			$(identitasJamAkhir).focus();
			return false;
		}
	} else {//jika < maka return false (set tgl dan jam sekarang)
		bootbox.alert('Tanggal dan jam ' + stringLabelWaktuAkhir + ' harus lebih besar atau sama dengan tanggal dan jam ' + stringLabelWaktuAwal);
		if (autoSet === true) {//jika auto set
			$(identitasTglAkhir).val(getServerDate());
			$(identitasJamAkhir).val(getServerTime());
		}
		$(identitasTglAkhir).focus();
		return false;
	}
}

/*
 *
 * @param {type} idTglAwal = dd-mm-yyyy
 * @param {type} idJamAwal = hh24:mi:ss
 * @param {type} idTgl = dd-mm-yyyy
 * @param {type} idJam = hh24:mi:ss
 * algoritma
 bandingkan tgl ke tanggal awal
 jika > maka return true
 jika = maka
 bandingkan jam ke jam awal
 -jika > maka return true
 -jika <= maka return false (set jam ke jam_awal+ menitPlus)
 jika < maka return false (set tgl jam ke tgl jam_awal+ menitPlus)
 * @returns {Boolean}
 */
function validLebihBesarWaktuAwal(idTglAwal, idJamAwal, idTglAkhir, idJamAkhir, menitPlus, autoSet, stringLabelWaktuAwal, stringLabelWaktuAkhir) {
	if (stringLabelWaktuAwal === '') {
		stringLabelWaktuAwal = 'Awal';
	}
	if (stringLabelWaktuAkhir === '') {
		stringLabelWaktuAkhir = 'Akhir';
	}
	var identitasTglAwal = '#' + idTglAwal;
	if (idTglAwal.substr(0, 1) === '#' || idTglAwal.substr(0, 1) === '.') {
		identitasTglAwal = idTglAwal;
	}
	var identitasJamAwal = '#' + idJamAwal;
	if (idJamAwal.substr(0, 1) === '#' || idJamAwal.substr(0, 1) === '.') {
		identitasJamAwal = idJamAwal;
	}
	var identitasTglAkhir = '#' + idTglAkhir;
	if (idTglAkhir.substr(0, 1) === '#' || idTglAkhir.substr(0, 1) === '.') {
		identitasTglAkhir = idTglAkhir;
	}
	var identitasJamAkhir = '#' + idJamAkhir;
	if (idJamAkhir.substr(0, 1) === '#' || idJamAkhir.substr(0, 1) === '.') {
		identitasJamAkhir = idJamAkhir;
	}

	var tglAwal = $(identitasTglAwal).val();
	var jamAwal = $(identitasJamAwal).val();
	var tglAkhir = $(identitasTglAkhir).val();
	var jamAkhir = $(identitasJamAkhir).val();

	var arrTglAwal = tglAwal.split('-');
	var numberJamAwal = jamAwal.replace(/\:/g, '');
	var numberTglAwal = arrTglAwal[2] + arrTglAwal[1] + arrTglAwal[0];

	var arrTglAkhir = tglAkhir.split('-');
	var numberJamAkhir = jamAkhir.replace(/\:/g, '');
	var numberTglAkhir = arrTglAkhir[2] + arrTglAkhir[1] + arrTglAkhir[0];
	//bandingkan tgl akhir ke tanggal awal
	if (parseInt(numberTglAkhir) > parseInt(numberTglAwal)) {//jika > maka return true
		return true;
	} else if (parseInt(numberTglAkhir) === parseInt(numberTglAwal)) {//jika = maka
		//bandingkan jam ke jam awal
		if (parseInt(numberJamAkhir) > parseInt(numberJamAwal)) {//jika > maka return true
			return true;
		} else {//jika <= maka return false (set jam ke jam_awal+ menitPlus)
			bootbox.alert('Jam harus lebih besar Jam ' + stringLabelWaktuAwal);
			if (autoSet === true) {//jika auto set
				var waktuBaru = addMenitFromWaktu(identitasTglAwal, identitasJamAwal, menitPlus);
				$(identitasJamAkhir).val(waktuBaru.substring(11, 19));
			}
			$(identitasJamAkhir).focus();
			return false;
		}
	} else {//jika < maka return false (set tgl jam ke tgl jam_awal+ menitPlus)
		bootbox.alert('Tanggal dan jam ' + stringLabelWaktuAkhir + ' harus lebih besar janggal dan jam' + stringLabelWaktuAwal);
		if (autoSet === true) {//jika auto set
			var waktuBaru = addMenitFromWaktu(identitasTglAwal, identitasJamAwal, menitPlus);
			$(identitasTglAkhir).val(waktuBaru.substring(0, 10));
			$(identitasJamAkhir).val(waktuBaru.substring(11, 19));
		}
		$(identitasTglAkhir).focus();
		return false;
	}
}
/*
 * menambah 1 menit dari waktu awal
 * @param {type} idTgl = dd-mm-yyyy
 * @param {type} idJam = hh24:mi:ss
 * @param {type} menitPlus
 * @returns {String} = waktu = dd-mm-yyyy hh24:mi:ss
 * returnType status pengembalian
 */
function addMenitFromWaktu(idTgl, idJam, menitPlus, returnType) {
	var identitasTgl = '#' + idTgl;
	if (idTgl.substr(0, 1) === '#' || idTgl.substr(0, 1) === '.') {
		identitasTgl = idTgl;
	}
	var identitasJam = '#' + idJam;
	if (idJam.substr(0, 1) === '#' || idJam.substr(0, 1) === '.') {
		identitasJam = idJam;
	}

	var tgl = $(identitasTgl).val();
	var jam = $(identitasJam).val();
	var newTgl = parseInt(tgl.substring(0, 2));
	var newBln = parseInt(tgl.substring(3, 5)) - 1;
	var newThn = parseInt(tgl.substring(6, 10));
	var newJam = parseInt(jam.substring(0, 2));
	var newMenit = parseInt(parseInt(jam.substring(3, 5)) + menitPlus);
	var newDetik = parseInt(jam.substring(6, 8));
	var dateTemp = new Date(newThn, newBln, newTgl, newJam, newMenit, newDetik, 0);
	var tahunTemp = dateTemp.getFullYear();
	var bulanTemp = dateTemp.getMonth() + 1;
	if (bulanTemp < 10) {
		bulanTemp = '0' + bulanTemp;
	}
	var tanggalTemp = dateTemp.getDate();
	if (tanggalTemp < 10) {
		tanggalTemp = '0' + tanggalTemp;
	}
	var jamTemp = dateTemp.getHours();
	if (jamTemp < 10) {
		jamTemp = '0' + jamTemp;
	}
	var menitTemp = dateTemp.getMinutes();
	if (menitTemp < 10) {
		menitTemp = '0' + menitTemp;
	}
	var detikTemp = dateTemp.getSeconds();
	if (detikTemp < 10) {
		detikTemp = '0' + detikTemp;
	}
	/*
	 * returnType 1 dd-mm-yyyy hh24:mi:ss
	 * returnType 2 dd-mm-yyyy
	 * returnType 3 hh24:mi:ss
	 * default returnType = 1
	 */
	if (returnType === 1) {
		return '' + tanggalTemp + '-' + bulanTemp + '-' + tahunTemp + ' ' + jamTemp + ':' + menitTemp + ':' + detikTemp;
	} else if (returnType === 2) {
		return '' + tanggalTemp + '-' + bulanTemp + '-' + tahunTemp;
	} else if (returnType === 3) {
		return '' + jamTemp + ':' + menitTemp + ':' + detikTemp;
	} else {
		return '' + tanggalTemp + '-' + bulanTemp + '-' + tahunTemp + ' ' + jamTemp + ':' + menitTemp + ':' + detikTemp;
	}

}

/*
 *
 * @param {type} idTglAwal = dd-mm-yyyy
 * @param {type} idJamAwal = hh24:mi:ss
 * @param {type} autoSet =boolean atuto matis set tanggal dan jam
 * algoritma
 bandingkan ke tanggal sekarang
 - jika > maka return false (set tgl dan jam = tgl_sekarang dan jam sekarang)
 - jika <= maka
 bandingkan jam ke jam sekarang
 -jika > return false ( set jam = jam sekarang)
 -jika <= return true;
 * @returns {Boolean}
 */
function validLebihKecilSamaDenganWaktuSekarang(idTglAwal, idJamAwal, autoSet, stringLabelWaktu) {
	if (stringLabelWaktu === '') {
		stringLabelWaktu = '';
	}
	var identitasTgl = '#' + idTglAwal;
	if (idTglAwal.substr(0, 1) === '#' || idTglAwal.substr(0, 1) === '.') {
		identitasTgl = idTglAwal;
	}
	var identitasJam = '#' + idJamAwal;
	if (idJamAwal.substr(0, 1) === '#' || idJamAwal.substr(0, 1) === '.') {
		identitasJam = idJamAwal;
	}

	var tglAwal = $(identitasTgl).val();
	var jamAwal = $(identitasJam).val();
	var tglAkhir = getServerDate();//waktu sekaranag
	var jamAkhir = getServerTime();//waktu sekaranag

	var arrTglAwal = tglAwal.split('-');
	var numberJamAwal = jamAwal.replace(/\:/g, '');
	var numberTglAwal = arrTglAwal[2] + arrTglAwal[1] + arrTglAwal[0];

	var arrTglAkhir = tglAkhir.split('-');
	var numberJamAkhir = jamAkhir.replace(/\:/g, '');
	var numberTglAkhir = arrTglAkhir[2] + arrTglAkhir[1] + arrTglAkhir[0];
	//bandingkan ke tanggal sekarang
	if (parseInt(numberTglAwal) < parseInt(numberTglAkhir)) {
		return true;
	} else if (parseInt(numberTglAwal) > parseInt(numberTglAkhir)) {//jika > maka return false (set tgl dan jam = tgl_sekarang dan jam sekarang)
		bootbox.alert('Tanggal dan Jam ' + stringLabelWaktu + ' tidak boleh lebih besar dari tanggal dan jam sekarang');
		if (autoSet === true) {//jika auto set
			$(identitasTgl).val(getServerDate());
			$(identitasJam).val(getServerTime());
		}
		$(identitasTgl).focus();
		return false;
	} else {//jika <= maka
		//bandingkan jam ke jam sekarang
		if (parseInt(numberJamAwal) > parseInt(numberJamAkhir)) {//jika > return false ( set jam = jam sekarang)
			bootbox.alert('Jam ' + stringLabelWaktu + ' tidak boleh lebih besar dari jam sekarang');
			if (autoSet === true) {//jika auto set
				$(identitasJam).val(getServerTime());
			}
			$(identitasJam).focus();
			return false;
		} else {
			return true;
		}
	}
}

/*
 * mengembalikan new Date() dengan kondisi server saat ini
 *
 */
function getNewDate() {
	var tglServer = getServerDate();
	var newTgl = parseInt(tglServer.substring(0, 2));
	var newBln = parseInt(tglServer.substring(3, 5)) - 1;
	var newThn = parseInt(tglServer.substring(6, 10));
	var jamServer = getServerTime();
	var newJam = parseInt(jamServer.substring(0, 2));
	var newMenit = parseInt(parseInt(jamServer.substring(3, 5)));
	var newDetik = parseInt(jamServer.substring(6, 8));
	return new Date(newThn, newBln, newTgl, newJam, newMenit, newDetik, 0);
}

/*
 * validasi time hh:mm:ss
 * @param {type} time
 * @returns {Boolean}
 */
function validTimeHMS(time) {
	if (!/^\d{2}:\d{2}:\d{2}$/.test(time)) {
		return false;
	}
	var parts = time.split(':');
	if (parts[0] > 23 || parts[1] > 59 || parts[2] > 59) {
		return false;
	} else {
		return true;
	}
}

/*
 * validasi time hh:mm
 * @param {type} time
 * @returns {Boolean}
 */
function validTimeHM(time) {
	if (!/^\d{2}:\d{2}$/.test(time)) {
		return false;
	}
	var parts = time.split(':');
	if (parts[0] > 23 || parts[1] > 59) {
		return false;
	} else {
		return true;
	}
}

/*
 *
 * @param {type} date
 * @returns {Boolean}validasi format tanggal dd-mm-yyyy
 */
function valiDateDDMMYYYY(date) {
	if (!/^\d{2}-\d{2}-\d{4}$/.test(date)) {
		return false;
	} else {
		var tgl = date.split('-');
		if (tgl[0] > 31 || tgl[1] > 12) {
			return false;
		} else {
			return true;
		}
	}
}

/*
 * date reverse
 */
function dateReverse(strDate) {
	var d = strDate.substring(0, 2);
	var m = strDate.substring(3, 5);
	var y = strDate.substring(6, 10);

	return '' + y + '-' + m + '-' + d + '';
}

/*
 * mengcek apakah format uang dengan koma adalah titik
 * @param {type}
 * @returns {Boolean}
 */
function isUang(s) {
	var rgx = /[^0-9\.]/;
	if (s.search(rgx) !== -1) {
		return false;
	} else {
		return true;
	}
}
/*
 * Mengkonversi json ke elemen option (html)
 *
 * @param {Object} json format
 * @param {String} (optional) set nilai option default
 * @param {Object} (optional) set nama key untuk value option dan text. Default: id & text
 */
if (typeof window.jsonToOptions !== 'function') {
	function jsonToOptions(objData, selectedVal, params) {
		var opt = '';
		
		var keyId = 'id';
		var keyText = 'text';
		if(typeof params !== 'undefined') {
		    if(typeof params.keyValueDef !== 'undefined') {
			keyId = params.keyValueDef.id;
			keyText = params.keyValueDef.text;
			
		    }
		    if(typeof params.emptyFirstOption !== 'undefined' && params.emptyFirstOption) {
			var firstOptionText = '...';
			if(typeof params.firstOptionText !== 'undefined') {
			    firstOptionText = params.firstOptionText;
			}
			opt += '<option value="">' + firstOptionText + '</option>';
		    }
		}
		
		if (typeof objData !== 'undefined') {

			$.each(objData, function (key, val) {
				var selected = '';
				if (typeof selectedVal != 'undefined') {
					if (selectedVal && val.id == selectedVal) {
						selected = 'selected';
					}
				}

				var strData = '';
				if(typeof val.data !== 'undefined') {
					$.each(val.data, function (dataKey, dataVal) {
						strData += ' data-' + dataKey + '=' + dataVal + '';
					});
				}

				opt += '<option value="' + val[keyId] + '" ' + strData + ' ' + selected + '>' + val[keyText] + '</option>';
			});
		}
		return opt;
	}
}

if (typeof window.showLoadingNotification !== 'function') {
	function showLoadingNotification(msg) {
		if (msg == '' || msg == undefined) {
			msg = 'Loading...';
		}

		$('#loading-notif').text(msg);
		$('#loading').modal('show');
	}
}

if (typeof window.hideLoadingNotification !== 'function') {
	function hideLoadingNotification() {
		$('#loading').modal('hide');
	}
}

$.fn.serializeObjectDisabledElement = function () {
	var disabled = this.find(':disabled');

	// enable the element temporarily
	disabled.each(function (i, val) {
		$(val).prop('disabled', false);
	});
	// get the complete form include the disabled element
	var form = this.serializeObject();

	// reset to disabled
	disabled.each(function (i, val) {
		$(val).prop('disabled', true);
	});

	return form;
};

function dateDiff(first, second) {
	f = first.split('-');
	firstDate = new Date(f[2], f[1] - 1, f[0]);

	s = second.split('-');
	secDate = new Date(s[2], s[1] - 1, s[0]);

	return (secDate - firstDate) / (1000 * 60 * 60 * 24);
}

/*
 * menambah hari dari tanggal dan jam
 * @param {type} dateStr = dd-mm-yyyy OR dd-mm-yyyy hh24:mi:ss
 * @param {type} numOfDays
 * @returns {String} = dd-mm-yyyy OR dd-mm-yyyy hh24:mi:ss
 * returnType status pengembalian
 */
function addDays(dateStr, numOfDays, returnType) {
	if (typeof numOfDays === 'undefined') {
		numOfDays = 0;
	}
	var splitDateTime = dateStr.split(' ');

	var date = splitDateTime[0];
	var time = '';
	if (splitDateTime.length > 1) {
		time = splitDateTime[1];
	}

	var splitDate = date.split('-');
	var year = splitDate[2];
	var month = parseInt(splitDate[1]) - 1;
	var day = splitDate[0];

	var splitTime = '';
	var hour = 0;
	var minute = 0;
	var second = 0;

	if (time.length) {
		splitTime = time.split(':');
		hour = splitTime[0];
		minute = splitTime[1];
		second = splitTime[2];
	}

	var daysOperation = parseInt(day) + parseInt(numOfDays);
	var dateTemp = new Date(year, month, daysOperation, hour, minute, second, 0);

	var tmpYear = dateTemp.getFullYear();
	var tmpMonth = parseInt(dateTemp.getMonth()) + 1;
	if (tmpMonth < 10) {
		tmpMonth = '0' + tmpMonth;
	}
	var tmpDay = dateTemp.getDate();
	if (tmpDay < 10) {
		tmpDay = '0' + tmpDay;
	}

	var tmpHour = dateTemp.getHours();
	if (tmpHour < 10) {
		tmpHour = '0' + tmpHour;
	}
	var tmpMinute = dateTemp.getMinutes();
	if (tmpMinute < 10) {
		tmpMinute = '0' + tmpMinute;
	}
	var tmpSecond = dateTemp.getSeconds();
	if (tmpSecond < 10) {
		tmpSecond = '0' + tmpSecond;
	}
	/*
	 * returnType full dd-mm-yyyy hh24:mi:ss
	 * returnType date dd-mm-yyyy
	 * returnType time hh24:mi:ss
	 * default returnType = full
	 */
	if (returnType == 'getFull') {
		return '' + tmpDay + '-' + tmpMonth + '-' + tmpYear + ' ' + tmpHour + ':' + tmpMinute + ':' + tmpSecond;
	} else if (returnType === 'getDate') {
		return '' + tmpDay + '-' + tmpMonth + '-' + tmpYear;
	} else if (returnType === 'getTime') {
		return '' + tmpHour + ':' + tmpMinute + ':' + tmpSecond;
	} else {
		return '' + tmpDay + '-' + tmpMonth + '-' + tmpYear + ' ' + tmpHour + ':' + tmpMinute + ':' + tmpSecond;
	}

}