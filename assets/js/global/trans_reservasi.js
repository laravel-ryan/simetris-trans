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


function isNumber(n) {
    return !isNaN(parseFloat(n)) && isFinite(n);
};

// Set Currency.
function setCurrency(rawValue) {
    var value = rawValue;
    if (!jQuery.isNumeric(rawValue)) {
    	value = 0;
    }

    if (rawValue < 0) {
    	value = 0;
    }

    return numeral(value).format('0,0.00');
};


function getRealNumberValue(formattedValue){

	var value = Number(formattedValue.replace(/[^0-9\.]+/g,""));

	return parseFloat(value);
};


/** Copy to Clipboard. */
function copyTextToClipboard(text) {

    var textArea = document.createElement("textarea");

    // Place in top-left corner of screen regardless of scroll position.
    textArea.style.position = 'fixed';
    textArea.style.top = 0;
    textArea.style.left = 0;

    // Ensure it has a small width and height. Setting to 1px / 1em
    // doesn't work as this gives a negative w/h on some browsers.
    textArea.style.width = '2em';
    textArea.style.height = '2em';

    // We don't need padding, reducing the size if it does flash render.
    textArea.style.padding = 0;

    // Clean up any borders.
    textArea.style.border = 'none';
    textArea.style.outline = 'none';
    textArea.style.boxShadow = 'none';

    // Avoid flash of white box if rendered for any reason.
    textArea.style.background = 'transparent';


    textArea.value = text;

    document.body.appendChild(textArea);

    textArea.select();

    try {
        var successful = document.execCommand('copy');
        if (successful) {
            showNotification('success','Pesan berhasil disalin.');
        }else{
            showNotification('error','Pesan gagal disalin.');
        }

    } catch (err) {
        showNotification('error','Pesan gagal disalin.');
        console.log('Oops, unable to copy');
    }

    document.body.removeChild(textArea);
}


/** Check Limit Range Date Criteria. */
function isValidDateRangeLimit(tglAwal, tglAkhir, limit){

    if (isEmpty(tglAwal) || isEmpty(tglAkhir)) {
        bootbox.alert('Format tanggal salah. ');
        return false;
    }

    // limit = 0 -> unlimited
    if (isEmpty(limit)) {
        return true;
    }

    var awalTgl = new Number(tglAwal.substring(0,2));
    var awalBln = new Number(tglAwal.substring(3,5));
    var awalThn = new Number(tglAwal.substring(6,10));
    var akhirTgl = new Number(tglAkhir.substring(0,2));
    var akhirBln = new Number(tglAkhir.substring(3,5));
    var akhirThn = new Number(tglAkhir.substring(6,10));
    var awalDate = new Date(awalThn,awalBln-1,awalTgl+limit);
    var akhirDate = new Date(akhirThn,akhirBln-1,akhirTgl);
    
    if (awalDate < akhirDate) {
        bootbox.alert('Range tanggal maksimal ' +limit+ ' hari. ');
        return false;
    }  
    return true;
};

/** Check date format. Tanggal Awal <= Akhir. */
function isValidDateRangeFormat(tglAwal,tglAkhir){

    if (isEmpty(tglAwal) || isEmpty(tglAkhir)) {
        bootbox.alert('Format tanggal salah. ');
        return false;
    }


    var awalTgl = new Number(tglAwal.substring(0,2));
    var awalBln = new Number(tglAwal.substring(3,5));
    var awalThn = new Number(tglAwal.substring(6,10));
    var akhirTgl = new Number(tglAkhir.substring(0,2));
    var akhirBln = new Number(tglAkhir.substring(3,5));
    var akhirThn = new Number(tglAkhir.substring(6,10));
    var awalDate = new Date(awalThn,awalBln-1,awalTgl);
    var akhirDate = new Date(akhirThn,akhirBln-1,akhirTgl);
    
    if (awalDate > akhirDate) {
        bootbox.alert('Tanggal akhir tidak boleh kurang dari tanggal awal.');
        return false;
    }
    return true;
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

    // Convert ke date. Month harus -1.
    var awalDate = new Date(awalThn,awalBln-1,awalTgl);
    var akhirDate = new Date(akhirThn,akhirBln-1,akhirTgl);

    if (awalDate.getTime() > akhirDate.getTime()) {
        return 1;
    }else{

        if (awalDate.getTime() < akhirDate.getTime()) {
            return -1;
        }else{
            return 0 ;
        }   
    }
};

/** Compare date time string. 
 * InputFormat : dd-mm-yyyy hh:mm:ss 
    return 
    -1 : Jika tglAwal lebih kecil dari tglAkhir.
     0 : Jika tglAwal sama dengan tglAkhir,
     1 : Jika tglAwal lebih besar dari tglAkhir
*/
function compareDateTimeString(tglAwal, tglAkhir){
    
    var awalTgl = new Number(tglAwal.substring(0,2));
    var awalBln = new Number(tglAwal.substring(3,5));
    var awalThn = new Number(tglAwal.substring(6,10));
    var awalJam = new Number(tglAwal.substring(11,13));
    var awalMenit = new Number(tglAwal.substring(14,16));
    var awalDetik = new Number(tglAwal.substring(17,19));

    var akhirTgl = new Number(tglAkhir.substring(0,2));
    var akhirBln = new Number(tglAkhir.substring(3,5));
    var akhirThn = new Number(tglAkhir.substring(6,10));
    var akhirJam = new Number(tglAkhir.substring(11,13));
    var akhirMenit = new Number(tglAkhir.substring(14,16));
    var akhirDetik = new Number(tglAkhir.substring(17,19));
    
    // Convert ke date. Month harus -1.
    var awalDate = new Date(awalThn,awalBln-1,awalTgl, awalJam, awalMenit, awalDetik);
    var akhirDate = new Date(akhirThn,akhirBln-1,akhirTgl, akhirJam, akhirMenit, akhirDetik);   

    if (awalDate.getTime() > akhirDate.getTime()) {
        return 1;
    }else{

        if (awalDate.getTime() < akhirDate.getTime()) {
            return -1;
        }else{
            return 0 ;
        }   
    }
};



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
	  "timeOut": "3000",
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
};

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
};

function formatNoBuktiUtang(no, maskNoBuktiUtang) {
    var result = no+'/'+maskNoBuktiUtang;
    return result;
};

function deformatNoBuktiUtang(noBuktiUtang) {
    var result = noBuktiUtang.split('/');
    return result;
};

function dateAddDays( /*String dd/mm/yyyy*/ strDate, /*Int*/ ndays){
    var today = strDate.split('-').reverse().join('/');
    var dd = new Date(today);
    dd.setDate(dd.getDate()+1); // Get Full Calender forward.
    dd.setDate(dd.getDate()+ndays);
    var dateArray =  dd.toISOString().split('T')[0].split('-').concat( dd.toISOString().split('T')[1].split(':') );
    return dateArray[2]+"-"+dateArray[1]+"-"+dateArray[0];
};

// SEPARATOR MENGGUNAKAN DASH (-)
function calcAge(tgl) {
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
};

function getTglLahir(umur) {
    var now = new Date();
    var date;
    var month;
    now.setYear(now.getFullYear() - umur);

    checkDate = now.getDate();
    if (checkDate < 10) {
        date = '0' + now.getDate();
    } else {
        date = now.getDate();
    }

    checkMonth = (now.getMonth() + 1);
    if (checkMonth < 10) {
        month = '0' + (now.getMonth() + 1);
    } else {
        month = (now.getMonth() + 1);
    }

    return date + '-' + month + '-' + now.getFullYear();
};

// date format: dd-mm-yyyy
function currentDate() {
    today = new Date();
    dd = today.getDate();
    mm = today.getMonth() + 1;

    yyyy = today.getFullYear();

    if (dd < 10) {
        dd = '0' + dd
    }
    if (mm < 10) {
        mm = '0' + mm
    }

    return today = dd + '-' + mm + '-' + yyyy;
};

String.prototype.isValidDate = function() {
    dateExp = new RegExp("^([0-9]{2})-([0-9]{2})-([0-9]{4})$");
    matches = dateExp.exec(this);
    if (!matches) return false;

    date = new Date(matches[3], (matches[2] - 1), matches[1]);

    return (date.getDate() == matches[1]) && ((date.getMonth() == (matches[2] - 1)) && (date.getFullYear() == matches[3]));
};

function passToday(tgl) {
    tglArr = tgl.split("-");
    tglInput = tglArr[2] + tglArr[1] + tglArr[0];
    today = new Date();
    date = today.getDate();
    if (date < 10)
        date = '0' + date.toString();
    month = today.getMonth() + 1;
    if (month < 10)
        month = '0' + month.toString();
    currentDate = today.getFullYear() + month.toString() + date.toString();

    return(tglInput > currentDate);
};

function rmFormater(noRm) {
    noRm = noRm.trim();
    length = noRm.length;
    result = '';
    for (i = length; i < 8; i++) {
        result += '0';
    }

    return result + noRm;
};

function setRmSeparator(getRm) {
    if (getRm !== undefined) {
        if (getRm.indexOf('.') == -1 && getRm.length) {
            s1 = getRm.substring(0, 2);
            s2 = getRm.substring(2, 4);
            s3 = getRm.substring(4, 6);
            s4 = getRm.substring(6, 8);

            newVal = s1 + '.' + s2 + '.' + s3 + '.' + s4;
            return newVal;
        }
    }
};


function findDuplicateArray(paramsArray) {
    var object = {};
    var result = [];

    paramsArray.forEach(function (item) {
        if(!object[item])
            object[item] = 0;
            object[item] += 1;
    })

    for (var prop in object) {
        if(object[prop] >= 2) {
            result.push(prop);
        }
    }

    return result;

};

// Reverse from YYYY-DD-MM to MM-DD-YYYY
function reverseDateString(tgl){
    var tglReverse = tgl.split(" ");
    tglReverse = tglReverse[0];
    tglReverse = tglReverse.split("-");
    tglReverse = tglReverse.reverse();
    tglReverse = tglReverse.join("-");
    return tglReverse;
}


// Params String DD-MM-YYYYY
function daysBetweenDate(paramDateBig, paramsDateSmall){

    var dateStringSmall = paramsDateSmall.split('-').reverse().join('/');
    var dateStringBig = paramDateBig.split('-').reverse().join('/');

    var dateSmall = new Date(dateStringSmall);
    var dateBig = new Date(dateStringBig);

    var one_day=1000*60*60*24;

      // Convert both dates to milliseconds
      var date1_ms = dateSmall.getTime();
      var date2_ms = dateBig.getTime();

      // Calculate the difference in milliseconds
      var difference_ms = date2_ms - date1_ms;
        
      // Convert back to days and return
      return Math.round(difference_ms/one_day); 
}
