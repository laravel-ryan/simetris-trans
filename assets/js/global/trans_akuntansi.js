/*
* History     :  
* - 2016-11-20 Class Added. (Ibnu Hermawan)
*/



// Check Value.
function isEmpty(value) {
    if (isNumber(value)) {
        if (value > 0) {
            return false;
        }else{
            return true;
        }
    }else{
        return (value === undefined || value === null || value.length === 0 || !value.trim());
    }
};


String.prototype.isEmpty = function() {
    if (isNumber(this)) {
        if (this > 0) {
            return false;
        }else{
            return true;
        }
    }else{
        return (this === undefined || this === null ||  this.length === 0 || !this.trim());
    }

};

/** Is Number. */
function isNumber(n) {
  return !isNaN(parseFloat(n)) && isFinite(n);
}

/** Set Currency. */
function setCurrency(rawValue) {

    rawValue = getRealNumberValue(rawValue.toString());

    var value = rawValue;

    if (!jQuery.isNumeric(rawValue)) {
    	value = 0;
    }

    if (rawValue < 0) {
    	value = 0;
    }
    
    return numeral(value).format('0,0.00');
};

/** Get Real Number Value. */
function getRealNumberValue(formattedValue){

	var value = Number(formattedValue.replace(/[^0-9\.]+/g,""));

	return parseFloat(value);
};

function getNumberOnly(pValue){
    var realVal = getRealNumberValue(pValue);
    if (realVal == '0') {
        val = '';
    }else{
        val = numeral(realVal).format('0,0');
    }
    return val;
}


/** Check Limit Range Date Criteria. */
function isValidDateRangeLimit(tglAwal,tglAkhir){
    var maxRange = 31; 
    var awalTgl = new Number(tglAwal.substring(0,2));
    var awalBln = new Number(tglAwal.substring(3,5));
    var awalThn = new Number(tglAwal.substring(6,10));
    var akhirTgl = new Number(tglAkhir.substring(0,2));
    var akhirBln = new Number(tglAkhir.substring(3,5));
    var akhirThn = new Number(tglAkhir.substring(6,10));
    var awalDate = new Date(awalThn,awalBln-1,awalTgl+maxRange);
    var akhirDate = new Date(akhirThn,akhirBln-1,akhirTgl);
    
    if (awalDate < akhirDate) {
        bootbox.alert('Range tanggal maksimal ' +maxRange+ ' hari. ');
        return false;
    }  
    return true;
};

/** Check Limit Range Date Criteria. */
function checkDateRangeLimit(tglAwal,tglAkhir,maxRange){

    var awalTgl = new Number(tglAwal.substring(0,2));
    var awalBln = new Number(tglAwal.substring(3,5));
    var awalThn = new Number(tglAwal.substring(6,10));
    var akhirTgl = new Number(tglAkhir.substring(0,2));
    var akhirBln = new Number(tglAkhir.substring(3,5));
    var akhirThn = new Number(tglAkhir.substring(6,10));
    var awalDate = new Date(awalThn,awalBln-1,awalTgl+maxRange);
    var akhirDate = new Date(akhirThn,akhirBln-1,akhirTgl);
    
    if (awalDate < akhirDate) {
        return false;
    }  
    return true;
};

/** Check date format. Tanggal Awal <= Akhir. */
function isValidDateRangeFormat(tglAwal,tglAkhir){
    var result = compareDateString(tglAwal,tglAkhir);

    if (result == 1) {
        bootbox.alert('Tanggal Akhir tidak boleh kurang dari Tanggal Awal.');
        return false;
    }else{
        return true;
    }
};

/** Compare date string. Format dd-mm-yyyy 
    return 
    -1 : Jika tglAwal lebih kecil dari tglAkhir.
     0 : Jika tglAwal sama dengan tglAkhir,
     1 : Jika tglAwal lebih besar dari tglAkhir
*/
function compareDateString(tglAwal, tglAkhir){

    var awalTgl = new Number(tglAwal.substring(0,2));
    var awalBln = new Number(tglAwal.substring(3,5));
    var awalThn = new Number(tglAwal.substring(6,10));
    var akhirTgl = new Number(tglAkhir.substring(0,2));
    var akhirBln = new Number(tglAkhir.substring(3,5));
    var akhirThn = new Number(tglAkhir.substring(6,10));
    var awalDate = new Date(awalThn,awalBln-1,awalTgl);
    var akhirDate = new Date(akhirThn,akhirBln-1,akhirTgl);

    if (awalDate > akhirDate) {
        return 1;
    }else{

        if (awalDate < akhirDate) {
            return -1;
        }else{
            return 0 ;
        }   
    }
};

function compareDateTimeString(dateTimeAwal, dateTimeAkhir){

    var dtAwal = new Date(dateTimeAwal);
    var dtAkhir = new Date(dateTimeAkhir);

    if (dtAwal.getTime() > dtAkhir.getTime()) {
    	return 1;
    };
    if (dtAwal.getTime() == dtAkhir.getTime()) {
    	return 0;
    };
    if (dtAwal.getTime() < dtAkhir.getTime()) {
    	return -1;
    };
};


function showAlert(txt, btnLabel){
    if (isEmpty(btnLabel)) {
    btnLabel = 'OK';
    }

    bootbox.dialog(txt, {
        "label" : btnLabel,
        "class" : "btn-success",  
    });
}

function showNotification(txtMode,txtMsg){

	toastr.options = {
	  "closeButton": true,
	  "debug": false,
	  "newestOnTop": false,
	  "progressBar": false,
	  "positionClass": "toast-bottom-right",
	  "preventDuplicates": false,
	  "onclick": null,
	  "showDuration": "300",
	  "hideDuration": "1000",
	  "timeOut": "2000",
	  "extendedTimeOut": "1000",
	  "showEasing": "swing",
	  "hideEasing": "linear",
	  "showMethod": "fadeIn",
	  "hideMethod": "fadeOut"
	}


	switch(txtMode.toLowerCase()) {
	    case 'success':
	        toastr.success(txtMsg);
	        break;
	    case 'info':
	        toastr.info(txtMsg);
	        break;
	    case 'warning':
	        toastr.warning(txtMsg);
	        break;
	    case 'error':
	        toastr.error(txtMsg);
	        break;
	    default:
	        toastr.success(txtMsg);
	        break;
	}

};

function romanize(num) {
    if (!+num)
        return false;
    var digits = String(+num).split(""),
        key = ["","C","CC","CCC","CD","D","DC","DCC","DCCC","CM",
               "","X","XX","XXX","XL","L","LX","LXX","LXXX","XC",
               "","I","II","III","IV","V","VI","VII","VIII","IX"],
        roman = "",
        i = 3;
    while (i--)
        roman = (key[+digits.pop() + (i * 10)] || "") + roman;
    return Array(+digits.join("") + 1).join("M") + roman;
}


function deromanize(str) {
    var str = str.toUpperCase(),
        validator = /^M*(?:D?C{0,3}|C[MD])(?:L?X{0,3}|X[CL])(?:V?I{0,3}|I[XV])$/,
        token = /[MDLV]|C[MD]?|X[CL]?|I[XV]?/g,
        key = {M:1000,CM:900,D:500,CD:400,C:100,XC:90,L:50,XL:40,X:10,IX:9,V:5,IV:4,I:1},
        num = 0, m;
    if (!(str && validator.test(str)))
        return false;
    while (m = token.exec(str))
        num += key[m[0]];
    return num;
}


function formatNoBuktiUtang(no, maskNoBuktiUtang) {
    var result = no+'/'+maskNoBuktiUtang;
    return result;
}

function deformatNoBuktiUtang(noBuktiUtang) {
    var result = noBuktiUtang.split('/');
    return result;
}

function dateAddDays( /*String dd/mm/yyyy*/ strDate, /*Int*/ ndays){
    var today = strDate.split('-').reverse().join('/');
    var dd = new Date(today);
    dd.setDate(dd.getDate()+1); // Get Full Calender forward.
    dd.setDate(dd.getDate()+ndays);
    var dateArray =  dd.toISOString().split('T')[0].split('-').concat( dd.toISOString().split('T')[1].split(':') );
    return dateArray[2]+"-"+dateArray[1]+"-"+dateArray[0];
}


function calcFormula(formula) {
  var result = eval(formula);
  return result;
}


/* Fungsi format no RM. */
function rmFormater(noRm) {
    if (noRm.length) {
        while (noRm.indexOf('.') > -1) {
            noRm = noRm.replace('.', '');
        }

        var length = noRm.length;
        var result = '';
        for (i = length; i < 8; i++) {
            result += '0';
        }

        var newVal = result + noRm;
        var s1 = newVal.substring(0, 2);
        var s2 = newVal.substring(2, 4);
        var s3 = newVal.substring(4, 6);
        var s4 = newVal.substring(6, 8);
        newVal = s1 + '.' + s2 + '.' + s3 + '.' + s4;

        return newVal;
    }
}

/* Fungsi format noreg. */
function noregFormater(noReg) {
    if (noReg.length) {
        while (noReg.indexOf('.') > -1) {
            noReg = noReg.replace('.', '');
        }

        var length = noReg.length;
        var result = '';
        for (i = length; i < 8; i++) {
            result += '0';
        }

        var newVal = result + noReg;
        var s1 = newVal.substring(0, 2);
        var s2 = newVal.substring(2, 4);
        var s3 = newVal.substring(4, 6);
        var s4 = newVal.substring(6, 18);
        var s5 = newVal.substring(18, 21);
        newVal = s1 + '.' + s2 + '.' + s3 + '.' + s4 + '.' + s5;

        return newVal;
    }
}

/* Fungsi format desimal (xx.xxx) */
function formatNo(val) {
    var format = val + "";
    if (format.indexOf('.') < 0) {
        format = val.toFixed(2);
        format = format.replace('.', ',');
    } else {
        format = format.replace('.', ',');
    }
    format = format.replace(/(\d)(?=(\d{3})+\,)/g, "$1.");
    return format = format.substring(0, format.indexOf(','));
}

/* Fungsi konversi string ke number */
function toNumber(val) {
    var valueTmp = val.replace(/\./g, '');
    valueTmp = valueTmp.replace(',', '.');
    return new Number(valueTmp);
}


/* Fungsi mengosongkan form */
function clearField(id) {
    var group = document.getElementById(id);
    var inputs = group.querySelectorAll("input[type=text]");
    var check = group.querySelectorAll("input[type=checkbox]");
    var selects = group.getElementsByTagName("select");
    var textareas = group.getElementsByTagName("textarea");
    for (var i = 0; i < inputs.length; i++) {
        if (inputs[i].id === 'inputNoRm') {
            continue;
        }
        inputs[i].value = '';
    }
    for (var i = 0; i < selects.length; i++) {
        // selects[i].value = '';
        selects[i].options[0].selected = true;
    }
    for (var i = 0; i < textareas.length; i++) {
        textareas[i].value = '';
    }
    for (var i = 0; i < check.length; i++) {
        check[i].checked = false;
    }
}


/* Reset Validation Field. */
function resetErrorValidationField(identitas) {
    var parent = $(identitas).parent();
    parent.find('div[class*=popover]').not('.popover-inner, .popover-content').remove();
    $(identitas).removeClass('error');
    var divError = $(identitas).parents("div[class*=error]").eq(0);
    divError.removeClass('error');
}


/* Date String to Time. */
String.prototype.dateStrToTime = function () {
    var $this = this, splitDmy = $this.split('-');

    var getTime = new Date().getTime();
    if (splitDmy.length > 1) {
            getTime = new Date(splitDmy[2], splitDmy[1], splitDmy[0]).getTime();
    }

    return getTime;
};

/* Hitung umur. */
function hitungUmur(tgl) {
    if (tgl != '') {
        var n = tgl.split('-');
        todate = new Date();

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
        age.push(ydiff + ' th ');
        age.push(mdiff + ' bl ');
        age.push(ddiff + ' hari');
        return age.join('');

    }
}

/* Manipulate Object. */ 
function getObjects(obj, key, val, compare) {
    var objects = [];
    for (var i in obj) {
        if (!obj.hasOwnProperty(i))
            continue;
        if (compare == 'like') {
            if (typeof obj[i] == 'object') {
                objects = objects.concat(getObjects(obj[i], key, val, compare));
            } else if (i == key && obj[key].indexOf(val) > -1) {
                objects.push(obj);
            }
        } else if (compare == 'not') {
            if (typeof obj[i] == 'object') {
                objects = objects.concat(getObjects(obj[i], key, val, compare));
            } else if ((i == key && obj[key] !== val) || (i == key && !obj[key])) {
                objects.push(obj);
            }
        } else {
            if (typeof obj[i] == 'object') {
                objects = objects.concat(getObjects(obj[i], key, val, compare));
            } else if (i == key && obj[key] == val) {
                objects.push(obj);
            }
        }
    }
    return objects;
}

/* Is Unique array. */ 
function unique(array) {
    return $.grep(array, function (el, index) {
        return index == $.inArray(el, array);
    });
}

/*
------------------------
 Utility BUKTI UTANG  
------------------------
*/


/* Get partial date from string fulldate. */
function getPartialDate( /*String dd/mm/yyyy*/ strDate, /*D or M or Y*/ mode){
    var theDate = strDate.split('-').reverse().join('/');
    var dd = new Date(theDate);

    if (mode == 'Y') {
        return dd.getFullYear();
    }

    if (mode == 'M') {
        return dd.getMonth()+1;
    }

    return '00';
    
}


function activateFieldDate(propDate, active){
    if (active) {
        $(propDate).prop('disabled', false);
        $(propDate).val(getServerDate());
        $(propDate).css('pointer-events', 'auto');
    }else{
        $(propDate).val('');
        $(propDate).prop('disabled', true);
        $(propDate).css('pointer-events', 'none');
    }
}

function activateFieldDateTime(propDate, value, active){
    if (active) {
        $(propDate).prop('readOnly', false);
        $(propDate).css('pointer-events', 'auto');
        if (isEmpty(value)) {
            $(propDate).val(getServerDate());
        }else{
            $(propDate).val(value);
        }
    }else{
        $(propDate).prop('readOnly', true);
        $(propDate).css('pointer-events', 'none');
        $(propDate).val('');
    }
}

// params DD-MM-YYYY, return n day/s
function getIntervalDays(pTglAwal, pTglAkhir){
    let strTglAwal = pTglAwal.split('-').reverse().join('-');
    let strTglAkhir = pTglAkhir.split('-').reverse().join('-');

    let diff = Math.abs(new Date(strTglAkhir) - new Date(strTglAwal));
    diff = Math.round((diff/1000)/60/60/24);
    return diff;
}

